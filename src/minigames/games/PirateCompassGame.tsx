import React from 'react';
import { WheelEngine } from '../engines/WheelEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const PirateCompassGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <WheelEngine
      students={students}
      muted={muted}
      title={tx({
        vi: 'La bàn Hải tặc — Xoay la bàn tìm kho báu nhân tài!',
        en: 'Pirate Compass — Spin the compass to find hidden talent!',
        zh: '海盗罗盘 — 转动罗盘寻觅课堂之星！',
      })}
      palette={['#78350f', '#b45309', '#451a03', '#d97706', '#92400e', '#ca8a04']}
      centerEmoji="🧭"
      bgImage="/assets/minigames/pirate-compass/bg.jpg"
      centerSprite="/assets/minigames/pirate-compass/center.png"
      onPickStudent={onPickStudent}
    />
  );
};

export default PirateCompassGame;
