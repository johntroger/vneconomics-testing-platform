import React from 'react';
import { RaceEngine } from '../engines/RaceEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const MountainClimbGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <RaceEngine
      students={students}
      muted={muted}
      racerEmoji="🧗"
      title={tx({
        vi: 'Leo núi Chinh phục — Ai chạm đỉnh cờ đầu tiên?',
        en: 'Summit Climb — Who reaches the flag first?',
        zh: '登山挑战 — 谁最先登顶夺旗？',
      })}
      trackBgClass="bg-gradient-to-b from-slate-700/90 to-stone-900/95"
      trailEmoji="🚩"
      bgImage="/assets/minigames/mountain-climb/bg.jpg"
      racerSprite="/assets/minigames/mountain-climb/racer.png"
      onPickStudent={onPickStudent}
    />
  );
};

export default MountainClimbGame;
