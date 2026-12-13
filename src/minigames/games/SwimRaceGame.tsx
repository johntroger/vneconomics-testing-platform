import React from 'react';
import { RaceEngine } from '../engines/RaceEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const SwimRaceGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <RaceEngine
      students={students}
      muted={muted}
      racerEmoji="🏊"
      title={tx({
        vi: 'Bơi lội Olympic — Đường đua xanh mát!',
        en: 'Olympic Swim Sprint — Splash across the blue lanes!',
        zh: '奥运游泳赛 — 碧波泳道全速冲刺！',
      })}
      trackBgClass="bg-gradient-to-b from-cyan-800/85 to-blue-950/90"
      trailEmoji="🫧"
      bgImage="/assets/minigames/swim-race/bg.jpg"
      racerSprite="/assets/minigames/swim-race/racer.png"
      onPickStudent={onPickStudent}
    />
  );
};

export default SwimRaceGame;
