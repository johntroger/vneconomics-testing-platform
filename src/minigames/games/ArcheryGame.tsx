import React from 'react';
import { AimTargetEngine } from '../engines/AimTargetEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const ArcheryGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <AimTargetEngine
      students={students}
      muted={muted}
      title={tx({
        vi: 'Bắn Cung Vàng — Ngắm chuẩn hồng tâm và thả dây cung!',
        en: 'Golden Archery — Aim for the bullseye and release!',
        zh: '黄金射箭 — 瞄准靶心松弦发射！',
      })}
      projectileEmoji="🏹"
      actionLabel={tx({ vi: 'BẮN CUNG!', en: 'SHOOT ARROW!', zh: '射箭！' })}
      palette={['#b45309', '#047857', '#1d4ed8', '#be123c', '#6d28d9']}
      bgImage="/assets/minigames/archery/bg.jpg"
      projectileSprite="/assets/minigames/archery/projectile.png"
      onPickStudent={onPickStudent}
    />
  );
};

export default ArcheryGame;
