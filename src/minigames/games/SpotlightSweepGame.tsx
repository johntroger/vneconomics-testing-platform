import React, { useEffect, useRef, useState } from 'react';
import { Flashlight } from 'lucide-react';
import { playWheelTick, unlockGameAudio } from '../../utils/gameAudio';
import { GameStageBackdrop } from '../engines/GameStageBackdrop';
import { cryptoRandomInt } from '../rosterStorage';
import { scalePaceMs, useMinigameStageSettings } from '../stageContext';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const SpotlightSweepGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  const { paceMode } = useMinigameStageSettings();
  const [litId, setLitId] = useState<string | null>(null);
  const [sweeping, setSweeping] = useState(false);
  const timerRef = useRef<number | null>(null);

  useEffect(() => {
    return () => {
      if (timerRef.current) window.clearTimeout(timerRef.current);
    };
  }, []);

  const startSweep = () => {
    if (sweeping || students.length === 0) return;
    void unlockGameAudio();
    if (students.length === 1) {
      onPickStudent(students[0]);
      return;
    }

    setSweeping(true);
    const winner = students[cryptoRandomInt(students.length)];
    const totalHops =
      paceMode === 'EPIC' ? 44 : paceMode === 'NORMAL' ? 34 : paceMode === 'FAST' ? 22 : 12;
    let hop = 0;

    const next = () => {
      hop++;
      if (hop >= totalHops) {
        setLitId(winner.id);
        setSweeping(false);
        onPickStudent(winner);
        return;
      }
      setLitId(students[cryptoRandomInt(students.length)].id);
      if (!muted) playWheelTick();
      const baseDelay = 110 + Math.pow(hop / totalHops, 2.3) * 540;
      const delay = scalePaceMs(baseDelay, paceMode);
      timerRef.current = window.setTimeout(next, delay);
    };

    next();
  };

  return (
    <GameStageBackdrop bgImage="/assets/minigames/spotlight-sweep/bg.jpg">
      <div className="bg-slate-950/55 backdrop-blur-md border border-white/20 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3 text-white">
        <div>
          <h2 className="font-black text-base sm:text-lg flex items-center gap-2">
            {tx({
              vi: `🔦 Đèn Sân khấu Quét tên (${students.length} học sinh)`,
              en: `🔦 Stage Spotlight Sweep (${students.length} students)`,
              zh: `🔦 舞台聚光灯点名（${students.length} 位学生）`,
            })}
          </h2>
          <p className="text-xs text-white/80">
            {tx({
              vi: 'Chùm đèn rọi nhảy qua các thẻ tên trên sân khấu tối và khóa sáng 1 người!',
              en: 'Stage beam hops across name cards in the dark and locks brightly onto one!',
              zh: '聚光灯束在暗场名牌间快速跳跃并高亮锁定一人！',
            })}
          </p>
        </div>
        <button
          type="button"
          disabled={sweeping || students.length === 0}
          onClick={startSweep}
          className="px-7 py-3 rounded-xl bg-gradient-to-r from-amber-400 to-yellow-500 hover:from-amber-300 hover:to-yellow-400 text-slate-950 font-black text-sm flex items-center gap-2 shadow-lg disabled:opacity-40"
        >
          <Flashlight className="w-4 h-4" />
          {sweeping
            ? tx({ vi: 'Đèn đang rọi...', en: 'Sweeping Spotlight...', zh: '灯光扫射中...' })
            : tx({ vi: 'BẬT ĐÈN SÂN KHẤU!', en: 'TURN ON SPOTLIGHT!', zh: '开启聚光灯！' })}
        </button>
      </div>

      <div className="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-2.5 flex-1 content-start bg-slate-950/55 backdrop-blur-sm border border-white/15 rounded-3xl p-4">
        {students.map((s) => {
          const lit = litId === s.id;
          return (
            <div
              key={s.id}
              className={`px-3 py-3.5 rounded-2xl border font-bold text-xs text-center transition-all duration-100 ${
                lit
                  ? 'bg-amber-300 text-slate-950 border-white ring-4 ring-amber-400 scale-105 shadow-[0_0_35px_rgba(251,191,36,0.9)]'
                  : 'bg-slate-900/75 border-white/15 text-white/55'
              }`}
            >
              {s.name}
            </div>
          );
        })}
      </div>
    </GameStageBackdrop>
  );
};

export default SpotlightSweepGame;
