import React from 'react';
import { RaceEngine } from '../engines/RaceEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const HorseRaceGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <RaceEngine
      students={students}
      muted={muted}
      racerEmoji="🐎"
      title={tx({
        vi: 'Đua Ngựa Thảo nguyên — Phi nước đại về đích!',
        en: 'Prairie Horse Derby — Gallop full speed to the finish!',
        zh: '草原赛马 — 策马奔腾冲向终点！',
      })}
      trackBgClass="bg-gradient-to-b from-emerald-900/85 to-lime-950/90"
      trailEmoji="💨"
      bgImage="/assets/minigames/horse-race/bg.jpg"
      racerSprite="/assets/minigames/horse-race/racer.png"
      onPickStudent={onPickStudent}
    />
  );
};

export default HorseRaceGame;
