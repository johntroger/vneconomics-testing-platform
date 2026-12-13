import React from 'react';
import { RaceEngine } from '../engines/RaceEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const F1RaceGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <RaceEngine
      students={students}
      muted={muted}
      racerEmoji="🏎️"
      title={tx({
        vi: 'Đua Xe Công thức 1 — Bật Nitro bứt tốc về đích!',
        en: 'Formula 1 Grand Prix — Fire the Nitro boost to the finish!',
        zh: 'F1 方程式赛车 — 开启氮气全速冲线！',
      })}
      trackBgClass="bg-gradient-to-b from-slate-800/95 to-zinc-950/95"
      trailEmoji="⚡"
      bgImage="/assets/minigames/f1-race/bg.jpg"
      racerSprite="/assets/minigames/f1-race/racer.png"
      onPickStudent={onPickStudent}
    />
  );
};

export default F1RaceGame;
