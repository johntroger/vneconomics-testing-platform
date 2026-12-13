import React, { useEffect, useRef, useState } from 'react';
import { Zap } from 'lucide-react';
import { playBalloonPop, playTickSound, unlockGameAudio } from '../../utils/gameAudio';
import { GameStageBackdrop } from '../engines/GameStageBackdrop';
import { cryptoRandomInt } from '../rosterStorage';
import { scalePaceMs, useMinigameStageSettings } from '../stageContext';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const BattleRoyaleGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  const { paceMode } = useMinigameStageSettings();
  const [eliminated, setEliminated] = useState<Record<string, boolean>>({});
  const [running, setRunning] = useState(false);
  const timerRef = useRef<number | null>(null);

  useEffect(() => {
    setEliminated({});
    setRunning(false);
    return () => {
      if (timerRef.current) window.clearTimeout(timerRef.current);
    };
  }, [students]);

  const startBattle = () => {
    if (running || students.length === 0) return;
    void unlockGameAudio();
    if (students.length === 1) {
      onPickStudent(students[0]);
      return;
    }
    setEliminated({});
    setRunning(true);

    let survivors = [...students];
    const elimMap: Record<string, boolean> = {};

    const round = () => {
      if (survivors.length <= 1) {
        setRunning(false);
        if (survivors[0]) onPickStudent(survivors[0]);
        return;
      }
      const dropCount = survivors.length > 16 ? Math.ceil(survivors.length / 4) : survivors.length > 6 ? 2 : 1;
      for (let i = 0; i < dropCount && survivors.length > 1; i++) {
        const idx = cryptoRandomInt(survivors.length);
        const victim = survivors[idx];
        elimMap[victim.id] = true;
        survivors.splice(idx, 1);
      }
      setEliminated({ ...elimMap });
      if (!muted) {
        if (survivors.length <= 3) playBalloonPop();
        else playTickSound(survivors.length <= 5);
      }
      timerRef.current = window.setTimeout(
        round,
        scalePaceMs(survivors.length <= 4 ? 1500 : 1000, paceMode),
      );
    };

    timerRef.current = window.setTimeout(round, scalePaceMs(900, paceMode));
  };

  return (
    <GameStageBackdrop bgImage="/assets/minigames/battle-royale/bg.jpg">
      <div className="bg-slate-950/55 backdrop-blur-md border border-white/20 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3 text-white">
        <div>
          <h2 className="font-black text-base sm:text-lg flex items-center gap-2">
            {tx({
              vi: '⚡ Loại trừ Sinh tồn (Battle Royale)',
              en: '⚡ Classroom Battle Royale',
              zh: '⚡ 生存淘汰赛 (Battle Royale)',
            })}
          </h2>
          <p className="text-xs text-white/80">
            {tx({
              vi: 'Tia sét loại dần từng người cho đến khi chỉ còn 1 người sống sót cuối cùng!',
              en: 'Lightning eliminates players round by round until only 1 survivor stands!',
              zh: '闪电逐轮淘汰选手，直到仅剩最后 1 位幸存者！',
            })}
          </p>
        </div>
        <button
          type="button"
          disabled={running || students.length === 0}
          onClick={startBattle}
          className="px-7 py-3 rounded-xl bg-gradient-to-r from-purple-500 to-rose-600 hover:from-purple-400 hover:to-rose-500 text-white font-black text-sm flex items-center gap-2 shadow-lg disabled:opacity-40"
        >
          <Zap className="w-4 h-4" />
          {running
            ? tx({ vi: 'Đang loại trừ...', en: 'Eliminating...', zh: '淘汰进行中...' })
            : tx({ vi: 'BẮT ĐẦU SINH TỒN!', en: 'START BATTLE!', zh: '开始大逃杀！' })}
        </button>
      </div>

      <div className="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-2.5 flex-1 content-start">
        {students.map((s) => {
          const out = Boolean(eliminated[s.id]);
          return (
            <div
              key={s.id}
              className={`px-3 py-3 rounded-2xl border font-bold text-sm text-center transition-all duration-300 backdrop-blur-sm ${
                out
                  ? 'bg-rose-950/60 border-rose-500/25 text-rose-300/45 line-through scale-90'
                  : 'bg-slate-950/50 border-white/25 text-white shadow-md'
              }`}
            >
              {out ? '💥 ' : ''}
              {s.name}
            </div>
          );
        })}
      </div>
    </GameStageBackdrop>
  );
};

export default BattleRoyaleGame;
