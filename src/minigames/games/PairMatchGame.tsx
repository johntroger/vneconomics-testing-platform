import React, { useMemo, useState } from 'react';
import { Download, Shuffle } from 'lucide-react';
import { GameAvatarBadge } from '../../components/game/GameAvatarBadge';
import { ConfettiBurst } from '../../components/game/ConfettiBurst';
import { GameStageBackdrop } from '../engines/GameStageBackdrop';
import { playDrumroll, playWinnerFanfare, unlockGameAudio } from '../../utils/gameAudio';
import { cryptoShuffle } from '../rosterStorage';
import type { MinigameProps, RosterStudent } from '../types';
import { useTranslation } from '../../i18n';

export const PairMatchGame: React.FC<MinigameProps> = ({ allStudents, muted }) => {
  const { tx } = useTranslation();
  const present = useMemo(() => allStudents.filter((s) => !s.absent), [allStudents]);
  const [pairs, setPairs] = useState<RosterStudent[][]>([]);
  const [pairing, setPairing] = useState(false);
  const [confetti, setConfetti] = useState(false);

  const handlePair = () => {
    if (present.length < 2 || pairing) return;
    void unlockGameAudio();
    setPairing(true);
    setConfetti(false);
    if (!muted) playDrumroll(1400);

    window.setTimeout(() => {
      const shuffled = cryptoShuffle(present);
      const out: RosterStudent[][] = [];
      for (let i = 0; i < shuffled.length; i += 2) {
        if (i + 3 === shuffled.length) {
          out.push([shuffled[i], shuffled[i + 1], shuffled[i + 2]]);
          break;
        }
        out.push(shuffled.slice(i, i + 2));
      }
      setPairs(out);
      setPairing(false);
      setConfetti(true);
      if (!muted) playWinnerFanfare();
      window.setTimeout(() => setConfetti(false), 3200);
    }, 1450);
  };

  const handleExport = async () => {
    if (pairs.length === 0) return;
    const XLSX = await import('xlsx');
    const colPair = tx({ vi: 'Cặp', en: 'Pair', zh: '配对' });
    const colM1 = tx({ vi: 'Thành viên 1', en: 'Member1', zh: '成员1' });
    const colM2 = tx({ vi: 'Thành viên 2', en: 'Member2', zh: '成员2' });
    const colM3 = tx({ vi: 'Thành viên 3', en: 'Member3', zh: '成员3' });
    const rows = pairs.map((g, idx) => ({
      [colPair]: tx({ vi: `Cặp ${idx + 1}`, en: `Pair ${idx + 1}`, zh: `第 ${idx + 1} 组` }),
      [colM1]: g[0]?.name ?? '',
      [colM2]: g[1]?.name ?? '',
      [colM3]: g[2]?.name ?? '',
    }));
    const ws = XLSX.utils.json_to_sheet(rows);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(
      wb,
      ws,
      tx({ vi: 'GhepCap', en: 'PairMatch', zh: '随机配对' }),
    );
    XLSX.writeFile(
      wb,
      `${tx({ vi: 'GhepCap_NgauNhien', en: 'Random_PairMatch', zh: '随机配对结果' })}.xlsx`,
    );
  };

  return (
    <GameStageBackdrop bgImage="/assets/minigames/pair-match/bg.jpg" scrimClass="bg-slate-950/60">
      <ConfettiBurst active={confetti} />
      <div className="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3">
        <div>
          <h2 className="font-black text-base sm:text-lg flex items-center gap-2">
            {tx({
              vi: `🤝 Ghép cặp Ngẫu nhiên (${present.length} sinh viên có mặt)`,
              en: `🤝 Random Pair Match (${present.length} students present)`,
              zh: `🤝 随机两两配对（${present.length} 位到课学生）`,
            })}
          </h2>
          <p className="text-xs opacity-75">
            {tx({
              vi: 'Ghép đôi 1–1 cho thảo luận cặp hoặc chấm chéo Peer Review (tự lập nhóm 3 nếu lẻ).',
              en: 'Match 1-on-1 pairs for discussions or Peer Review (automatically forms a trio if odd).',
              zh: '适用于两人结对讨论或 Peer Review 互评（若人数为奇数将自动组成 3 人组）。',
            })}
          </p>
        </div>

        <div className="flex items-center gap-2">
          {pairs.length > 0 && (
            <button
              type="button"
              onClick={handleExport}
              className="px-4 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-black text-xs flex items-center gap-1.5"
            >
              <Download className="w-4 h-4" />{' '}
              {tx({ vi: 'Xuất Excel', en: 'Export Excel', zh: '导出 Excel' })}
            </button>
          )}
          <button
            type="button"
            disabled={pairing || present.length < 2}
            onClick={handlePair}
            className="px-6 py-2.5 rounded-xl bg-gradient-to-r from-pink-500 to-violet-600 hover:from-pink-400 hover:to-violet-500 text-white font-black text-sm flex items-center gap-2 shadow-lg disabled:opacity-40"
          >
            <Shuffle className="w-4 h-4" />
            {pairing
              ? tx({ vi: 'Đang ghép cặp...', en: 'Pairing...', zh: '正在配对...' })
              : tx({ vi: 'GHÉP CẶP NGAY!', en: 'PAIR NOW!', zh: '立即配对！' })}
          </button>
        </div>
      </div>

      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
        {pairs.map((group, idx) => (
          <div
            key={idx}
            className="rounded-2xl border border-pink-400/35 bg-gradient-to-br from-pink-500/20 to-violet-600/15 p-4 space-y-2.5 shadow-lg"
          >
            <div className="text-xs font-black uppercase tracking-wider text-pink-300">
              {tx({
                vi: `Cặp #${idx + 1}`,
                en: `Pair #${idx + 1}`,
                zh: `第 ${idx + 1} 组`,
              })}
            </div>
            {group.map((m) => (
              <div key={m.id} className="flex items-center gap-2.5 bg-black/25 rounded-xl px-3 py-2">
                <GameAvatarBadge avatarId={m.avatarId} size="sm" />
                <div className="min-w-0">
                  <div className="font-bold text-sm truncate">{m.name}</div>
                  {m.studentCode && <div className="text-[11px] opacity-75">{m.studentCode}</div>}
                </div>
              </div>
            ))}
          </div>
        ))}
      </div>
    </GameStageBackdrop>
  );
};

export default PairMatchGame;
