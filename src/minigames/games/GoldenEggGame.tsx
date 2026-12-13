import React from 'react';
import { GridPickEngine } from '../engines/GridPickEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const GoldenEggGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <GridPickEngine
      students={students}
      muted={muted}
      title={tx({
        vi: 'Đập Trứng Vàng — Chạm vỡ vỏ trứng lộ tên',
        en: 'Golden Egg Crack — Tap an egg to hatch a student name',
        zh: '砸金蛋 — 点击敲开金蛋揭晓名字',
      })}
      itemEmoji="🥚"
      openedEmoji="🐣"
      cardGradient="from-amber-400 to-yellow-600"
      bgImage="/assets/minigames/golden-egg/bg.jpg"
      itemSprite="/assets/minigames/golden-egg/closed.png"
      openedSprite="/assets/minigames/golden-egg/opened.png"
      smashEffect={true}
      onPickStudent={onPickStudent}
    />
  );
};

export default GoldenEggGame;
