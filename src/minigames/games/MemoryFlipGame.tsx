import React from 'react';
import { GridPickEngine } from '../engines/GridPickEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const MemoryFlipGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <GridPickEngine
      students={students}
      muted={muted}
      title={tx({
        vi: 'Lật Thẻ bài 3D — Chọn 1 lá bài bí ẩn',
        en: '3D Card Flip — Pick 1 mystery card',
        zh: '3D 翻牌 — 翻开一张神秘卡牌',
      })}
      itemEmoji="🃏"
      openedEmoji="🎯"
      cardGradient="from-indigo-500 to-purple-700"
      bgImage="/assets/minigames/memory-flip/bg.jpg"
      itemSprite="/assets/minigames/memory-flip/closed.png"
      openedSprite="/assets/minigames/memory-flip/opened.png"
      onPickStudent={onPickStudent}
    />
  );
};

export default MemoryFlipGame;
