import React from 'react';
import { GridPickEngine } from '../engines/GridPickEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const TreasureChestGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <GridPickEngine
      students={students}
      muted={muted}
      title={tx({
        vi: 'Mở Rương Kho báu — Rương nào chứa tên bạn?',
        en: 'Treasure Chest — Which chest holds your name?',
        zh: '开启宝箱 — 哪个宝箱藏着你的名字？',
      })}
      itemEmoji="🧰"
      openedEmoji="💎"
      cardGradient="from-yellow-500 to-amber-700"
      bgImage="/assets/minigames/treasure-chest/bg.jpg"
      itemSprite="/assets/minigames/treasure-chest/closed.png"
      openedSprite="/assets/minigames/treasure-chest/opened.png"
      onPickStudent={onPickStudent}
    />
  );
};

export default TreasureChestGame;
