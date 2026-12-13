import React from 'react';
import { AimTargetEngine } from '../engines/AimTargetEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const DartboardGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <AimTargetEngine
      students={students}
      muted={muted}
      title={tx({
        vi: 'Phóng Phi tiêu — Bia đang xoay, bấm PHÓNG đúng thời điểm bạn muốn!',
        en: 'Dartboard Throw — The wheel is spinning, click THROW right on cue!',
        zh: '飞镖投掷 — 靶盘转动中，抓准时机点击投掷！',
      })}
      projectileEmoji="🎯"
      actionLabel={tx({ vi: 'PHÓNG PHI TIÊU!', en: 'THROW DART!', zh: '投掷飞镖！' })}
      bgImage="/assets/minigames/dartboard/bg.jpg"
      projectileSprite="/assets/minigames/dartboard/projectile.png"
      onPickStudent={onPickStudent}
    />
  );
};

export default DartboardGame;
