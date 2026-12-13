import React from 'react';
import { RaceEngine } from '../engines/RaceEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const DragonBoatGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <RaceEngine
      students={students}
      muted={muted}
      racerEmoji="🐉"
      title={tx({
        vi: 'Đua Thuyền rồng — Rẽ sóng vượt thác!',
        en: 'Dragon Boat Race — Cut through the waves!',
        zh: '赛龙舟 — 乘风破浪冲向终点！',
      })}
      trackBgClass="bg-gradient-to-b from-blue-900/85 to-rose-950/85"
      trailEmoji="🌊"
      bgImage="/assets/minigames/dragon-boat/bg.jpg"
      racerSprite="/assets/minigames/dragon-boat/racer.png"
      onPickStudent={onPickStudent}
    />
  );
};

export default DragonBoatGame;
