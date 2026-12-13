import React, { useEffect, useRef, useState } from 'react';
import { Flame } from 'lucide-react';
import { playBalloonPop, playTickSound, unlockGameAudio } from '../../utils/gameAudio';
import { GameStageBackdrop } from '../engines/GameStageBackdrop';
import { cryptoRandomInt } from '../rosterStorage';
import { scalePaceMs, useMinigameStageSettings } from '../stageContext';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const BombPassGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  const { paceMode } = useMinigameStageSettings();
  const [holderId, setHolderId] = useState<string | null>(null);
  const [running, setRunning] = useState(false);
  const timerRef = useRef<number | null>(null);

  useEffect(() => {
    return () => {
      if (timerRef.current) window.clearTimeout(timerRef.current);
    };
  }, []);

  const startBomb = () => {
    if (running || students.length === 0) return;
    void unlockGameAudio();
    if (students.length === 1) {
      onPickStudent(students[0]);
      return;
    }

    setRunning(true);
    const totalMs = scalePaceMs(12000 + cryptoRandomInt(4000), paceMode);
    const start = performance.now();
    let currentIdx = cryptoRandomInt(students.length);

    const hop = () => {
      const elapsed = performance.now() - start;
      const ratio = elapsed / totalMs;
      currentIdx = (currentIdx + 1 + cryptoRandomInt(Math.max(1, students.length - 1))) % students.length;
      const stu = students[currentIdx];
      setHolderId(stu.id);

      if (ratio >= 1) {
        if (!muted) playBalloonPop();
        setRunning(false);
        onPickStudent(stu);
        return;
      }

      if (!muted) playTickSound(ratio > 0.72);
      const delay = Math.max(95, 360 - ratio * 250);
      timerRef.current = window.setTimeout(hop, delay);
    };

    hop();
  };

  return (
    <GameStageBackdrop bgImage="/assets/minigames/bomb-pass/bg.jpg">
      <div className="bg-slate-950/55 backdrop-blur-md border border-white/20 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3 text-white">
        <div className="flex items-center gap-3">
          <img
            src="/assets/minigames/bomb-pass/bomb.png"
            alt=""
            className="w-11 h-11 object-contain drop-shadow-md select-none pointer-events-none"
          />
          <div>
            <h2 className="font-black text-base sm:text-lg">
              {tx({ vi: 'Chuyền Bom Hẹn giờ', en: 'Time Bomb Pass', zh: '定时炸弹传递' })}
            </h2>
            <p className="text-xs text-white/80">
              {tx({
                vi: 'Quả bom nhảy qua các tên nhanh dần — nổ trúng ai người đó lên bảng!',
                en: 'The bomb hops faster from name to name — whoever holds it when it blows steps up!',
                zh: '炸弹在名字间越跳越快 — 爆炸时落在谁手上就由谁上台！',
              })}
            </p>
          </div>
        </div>
        <button
          type="button"
          disabled={running || students.length === 0}
          onClick={startBomb}
          className="px-7 py-3 rounded-xl bg-gradient-to-r from-red-500 to-orange-600 hover:from-red-400 hover:to-orange-500 text-white font-black text-sm flex items-center gap-2 shadow-lg disabled:opacity-40"
        >
          <Flame className="w-4 h-4" />
          {running
            ? tx({ vi: 'Bom đang chạy...', en: 'Bomb ticking...', zh: '炸弹传递中...' })
            : tx({ vi: 'CHÂM NGÒI BOM!', en: 'LIGHT THE FUSE!', zh: '点燃引信！' })}
        </button>
      </div>

      <div className="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-2.5 flex-1 content-start">
        {students.map((s) => {
          const holding = holderId === s.id;
          return (
            <div
              key={s.id}
              className={`relative px-3 py-3.5 rounded-2xl border font-bold text-sm text-center transition-all duration-100 flex items-center justify-center gap-1.5 backdrop-blur-sm ${
                holding
                  ? 'bg-rose-600/95 border-amber-300 ring-4 ring-amber-400 scale-105 text-white shadow-xl'
                  : 'bg-slate-950/50 border-white/20 text-white/90'
              }`}
            >
              {holding && (
                <img
                  src="/assets/minigames/bomb-pass/bomb.png"
                  alt=""
                  className="w-7 h-7 object-contain animate-bounce shrink-0 drop-shadow"
                />
              )}
              <span className="truncate">{s.name}</span>
            </div>
          );
        })}
      </div>
    </GameStageBackdrop>
  );
};

export default BombPassGame;
