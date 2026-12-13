import React from 'react';
import { RaceEngine } from '../engines/RaceEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const RocketRaceGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <RaceEngine
      students={students}
      muted={muted}
      racerEmoji="🚀"
      title={tx({
        vi: 'Đua Tên lửa Không gian — Phóng ra vũ trụ!',
        en: 'Space Rocket Launch — Blast off into orbit!',
        zh: '太空火箭竞速 — 点火升空冲向宇宙！',
      })}
      trackBgClass="bg-gradient-to-b from-indigo-950/90 to-slate-950/95"
      trailEmoji="🔥"
      bgImage="/assets/minigames/rocket-race/bg.jpg"
      racerSprite="/assets/minigames/rocket-race/racer.png"
      onPickStudent={onPickStudent}
    />
  );
};

export default RocketRaceGame;
