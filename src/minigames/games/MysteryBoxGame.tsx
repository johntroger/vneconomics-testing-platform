import React from 'react';
import { GridPickEngine } from '../engines/GridPickEngine';
import type { MinigameProps } from '../types';

export const MysteryBoxGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => (
  <GridPickEngine
    students={students}
    muted={muted}
    title="Hộp quà Bí ẩn — Chọn 1 hộp quà để mở tên"
    itemEmoji="🎁"
    openedEmoji="✨"
    cardGradient="from-pink-500 to-rose-600"
    bgImage="/assets/minigames/mystery-box/bg.jpg"
    itemSprite="/assets/minigames/mystery-box/closed.png"
    openedSprite="/assets/minigames/mystery-box/opened.png"
    onPickStudent={onPickStudent}
  />
);

export default MysteryBoxGame;
