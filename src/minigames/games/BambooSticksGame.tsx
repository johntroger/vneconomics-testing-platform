import React, { useEffect, useRef, useState } from 'react';
import { Sparkles } from 'lucide-react';
import { playDrumroll, playWheelTick, unlockGameAudio } from '../../utils/gameAudio';
import { GameStageBackdrop } from '../engines/GameStageBackdrop';
import { cryptoRandomInt } from '../rosterStorage';
import { scalePaceMs, useMinigameStageSettings } from '../stageContext';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const BambooSticksGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  const { paceMode } = useMinigameStageSettings();
  const [shaking, setShaking] = useState(false);
  const [risenName, setRisenName] = useState<string | null>(null);
  const clackRef = useRef<number | null>(null);
  const tidsRef = useRef<number[]>([]);

  useEffect(() => {
    return () => {
      if (clackRef.current) window.clearInterval(clackRef.current);
      tidsRef.current.forEach((t) => window.clearTimeout(t));
    };
  }, []);

  const handleShake = () => {
    if (shaking || students.length === 0) return;
    void unlockGameAudio();
    if (students.length === 1) {
      onPickStudent(students[0]);
      return;
    }

    const shakeMs = scalePaceMs(5200, paceMode);
    setShaking(true);
    setRisenName(null);
    if (!muted) playDrumroll(shakeMs - 200);

    clackRef.current = window.setInterval(() => {
      if (!muted) playWheelTick();
    }, 170);

    const t1 = window.setTimeout(() => {
      if (clackRef.current) window.clearInterval(clackRef.current);
      setShaking(false);
      const winner = students[cryptoRandomInt(students.length)];
      setRisenName(winner.name);
      const t2 = window.setTimeout(() => onPickStudent(winner), 500);
      tidsRef.current.push(t2);
    }, shakeMs);
    tidsRef.current.push(t1);
  };

  return (
    <GameStageBackdrop bgImage="/assets/minigames/bamboo-sticks/bg.jpg">
      <div className="flex-1 flex flex-col items-center justify-center gap-6">
        <p className="text-sm font-extrabold text-white text-center drop-shadow">
          {tx({
            vi: 'Rút Thẻ Tre — Lắc ống xăm cổ điển để rút ra 1 thẻ tên may mắn!',
            en: 'Bamboo Fortune Sticks — Shake the bamboo cup to draw 1 lucky student!',
            zh: '抽竹签 — 摇动竹筒抽出一支幸运学生签！',
          })}
        </p>

        <div className="relative h-80 flex items-end justify-center pt-16">
          {/* Risen stick */}
          <div
            className={`absolute top-0 w-20 h-44 rounded-t-xl bg-gradient-to-b from-amber-100 to-amber-400 border-2 border-amber-700 flex items-center justify-center p-2 shadow-2xl transition-all duration-500 ${
              risenName ? 'translate-y-0 opacity-100' : 'translate-y-24 opacity-0'
            }`}
          >
            <span className="font-black text-xs text-slate-900 text-center leading-tight">
              {risenName}
            </span>
          </div>

          {/* 3D Bamboo cup sprite */}
          <div
            onClick={handleShake}
            className={`relative z-10 w-52 h-56 flex items-center justify-center cursor-pointer transition-transform hover:scale-105 ${
              shaking ? 'animate-wobble-suspense' : ''
            }`}
          >
            <img
              src="/assets/minigames/bamboo-sticks/cup.png"
              alt={tx({ vi: 'Ống thẻ tre', en: 'Bamboo sticks cup', zh: '竹签筒' })}
              className="w-full h-full object-contain drop-shadow-[0_18px_28px_rgba(0,0,0,0.65)] select-none pointer-events-none"
            />
          </div>
        </div>

        <button
          type="button"
          disabled={shaking || students.length === 0}
          onClick={handleShake}
          className="px-10 py-4 rounded-2xl bg-gradient-to-r from-lime-400 to-emerald-500 hover:from-lime-300 hover:to-emerald-400 text-slate-950 font-black text-xl flex items-center gap-2 shadow-xl disabled:opacity-40"
        >
          <Sparkles className="w-6 h-6" />
          {shaking
            ? tx({ vi: 'Đang xóc ống thẻ...', en: 'Shaking sticks...', zh: '正在摇签...' })
            : tx({ vi: 'LẮC ỐNG THẺ!', en: 'SHAKE CUP!', zh: '摇一摇抽签！' })}
        </button>
      </div>
    </GameStageBackdrop>
  );
};

export default BambooSticksGame;
