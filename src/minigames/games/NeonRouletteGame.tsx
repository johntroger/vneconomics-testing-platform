import React from 'react';
import { WheelEngine } from '../engines/WheelEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const NeonRouletteGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <WheelEngine
      students={students}
      muted={muted}
      title={tx({
        vi: 'Bàn xoay Neon Casino — Thử vận may rực rỡ!',
        en: 'Neon Roulette — Test your luck under the neon lights!',
        zh: '霓虹轮盘 — 转动炫彩轮盘试试手气！',
      })}
      palette={['#0f172a', '#e11d48', '#1e293b', '#059669', '#312e81', '#d97706']}
      centerEmoji="🎰"
      bgImage="/assets/minigames/neon-roulette/bg.jpg"
      centerSprite="/assets/minigames/neon-roulette/center.png"
      onPickStudent={onPickStudent}
    />
  );
};

export default NeonRouletteGame;
