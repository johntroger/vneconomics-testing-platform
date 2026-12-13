import React, { useEffect, useRef, useState } from 'react';
import { Sparkles } from 'lucide-react';
import { playRevealSound, playWheelTick, unlockGameAudio } from '../../utils/gameAudio';
import { GameStageBackdrop } from '../engines/GameStageBackdrop';
import { cryptoRandomInt } from '../rosterStorage';
import { scalePaceMs, useMinigameStageSettings } from '../stageContext';
import type { MinigameProps, RosterStudent } from '../types';
import { useTranslation } from '../../i18n';

export const SlotMachineGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  const { paceMode } = useMinigameStageSettings();
  const [reelCount, setReelCount] = useState<1 | 2 | 3>(1);
  const [spinning, setSpinning] = useState(false);
  const [reels, setReels] = useState<string[]>(['?', '?', '?']);
  const [locked, setLocked] = useState<boolean[]>([false, false, false]);
  const timersRef = useRef<number[]>([]);
  const timeoutsRef = useRef<number[]>([]);

  useEffect(() => {
    return () => {
      timersRef.current.forEach((t) => window.clearInterval(t));
      timeoutsRef.current.forEach((t) => window.clearTimeout(t));
    };
  }, []);

  const handlePull = () => {
    if (spinning || students.length === 0) return;
    void unlockGameAudio();
    timersRef.current.forEach((t) => window.clearInterval(t));
    timersRef.current = [];
    timeoutsRef.current.forEach((t) => window.clearTimeout(t));
    timeoutsRef.current = [];

    setSpinning(true);
    setLocked([false, false, false]);

    const winners: RosterStudent[] = [];
    const pool = [...students];
    for (let i = 0; i < reelCount; i++) {
      const idx = cryptoRandomInt(pool.length);
      winners.push(pool[idx]);
      if (pool.length > 1) pool.splice(idx, 1);
    }

    const intervals: number[] = [];
    for (let r = 0; r < reelCount; r++) {
      const iv = window.setInterval(() => {
        setReels((prev) => {
          const next = [...prev];
          next[r] = students[cryptoRandomInt(students.length)].name;
          return next;
        });
        if (r === 0 && !muted) playWheelTick();
      }, 90);
      intervals.push(iv);
      timersRef.current.push(iv);

      const tid = window.setTimeout(() => {
        window.clearInterval(iv);
        setReels((prev) => {
          const next = [...prev];
          next[r] = winners[r].name;
          return next;
        });
        setLocked((prev) => {
          const next = [...prev];
          next[r] = true;
          return next;
        });
        if (!muted) playRevealSound();

        if (r === reelCount - 1) {
          setSpinning(false);
          onPickStudent(winners[0]);
        }
      }, scalePaceMs(4200 + r * 2400, paceMode));
      timeoutsRef.current.push(tid);
    }
  };

  return (
    <GameStageBackdrop bgImage="/assets/minigames/slot-machine/bg.jpg">
      <div className="flex-1 flex flex-col items-center justify-center gap-5">
        <div className="text-center space-y-2 flex flex-col items-center">
          <img
            src="/assets/minigames/slot-machine/emblem.png"
            alt=""
            className="w-20 h-20 object-contain drop-shadow-[0_10px_20px_rgba(251,191,36,0.55)] select-none pointer-events-none"
          />
          <p className="text-sm font-extrabold text-white drop-shadow">
            {tx({
              vi: 'Máy Xèng Quay số — Gọi cùng lúc 1, 2 hoặc 3 học sinh!',
              en: 'Lucky Slot Machine — Spin to pick 1, 2, or 3 students at once!',
              zh: '幸运老虎机 — 一次同时抽取 1、2 或 3 位学生！',
            })}
          </p>
          <div className="inline-flex rounded-xl bg-slate-950/60 border border-white/20 p-1 text-xs font-bold">
            {([1, 2, 3] as const).map((cnt) => (
              <button
                key={cnt}
                type="button"
                disabled={spinning}
                onClick={() => setReelCount(cnt)}
                className={`px-3.5 py-1.5 rounded-lg transition ${
                  reelCount === cnt ? 'bg-amber-400 text-slate-950' : 'text-white/80 hover:text-white'
                }`}
              >
                {tx({
                  vi: `Gọi ${cnt} người`,
                  en: `Pick ${cnt}`,
                  zh: `抽 ${cnt} 人`,
                })}
              </button>
            ))}
          </div>
        </div>

        <div className="bg-slate-950/65 backdrop-blur-md border-4 border-amber-400 rounded-3xl p-6 shadow-[0_20px_55px_rgba(0,0,0,0.65)] flex flex-wrap items-center justify-center gap-4">
          {Array.from({ length: reelCount }).map((_, idx) => (
            <div
              key={idx}
              className={`w-56 h-32 rounded-2xl bg-slate-950/90 border-2 flex items-center justify-center p-4 text-center shadow-inner transition ${
                locked[idx] ? 'border-emerald-400 ring-2 ring-emerald-400/50' : 'border-amber-300/30'
              }`}
            >
              <span className="font-black text-xl text-white leading-snug">{reels[idx]}</span>
            </div>
          ))}
        </div>

        <button
          type="button"
          disabled={spinning || students.length === 0}
          onClick={handlePull}
          className="px-10 py-4 rounded-2xl bg-gradient-to-r from-amber-400 to-red-500 hover:from-amber-300 hover:to-red-400 text-slate-950 font-black text-xl flex items-center gap-2 shadow-xl disabled:opacity-40"
        >
          <Sparkles className="w-6 h-6" />
          {spinning
            ? tx({ vi: 'Đang quay xèng...', en: 'Spinning reels...', zh: '滚轮转动中...' })
            : tx({ vi: 'KÉO CẦN GẠT!', en: 'PULL LEVER!', zh: '拉动拉杆！' })}
        </button>
      </div>
    </GameStageBackdrop>
  );
};

export default SlotMachineGame;
