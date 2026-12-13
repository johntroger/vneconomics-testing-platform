import React from 'react';
import { RaceEngine } from '../engines/RaceEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const FrogJumpGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <RaceEngine
      students={students}
      muted={muted}
      racerEmoji="🐸"
      title={tx({
        vi: 'Ếch Nhảy Lá sen — Nhảy qua ao sen về đích!',
        en: 'Frog Lily Pad Jump — Hop across the lotus pond!',
        zh: '青蛙跳荷叶 — 跃过荷塘到达终点！',
      })}
      trackBgClass="bg-gradient-to-b from-teal-900/85 to-emerald-950/90"
      trailEmoji="🪷"
      bgImage="/assets/minigames/frog-jump/bg.jpg"
      racerSprite="/assets/minigames/frog-jump/racer.png"
      onPickStudent={onPickStudent}
    />
  );
};

export default FrogJumpGame;
