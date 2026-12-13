import React from 'react';
import { GridPickEngine } from '../engines/GridPickEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const MysteryBoxGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <GridPickEngine
      students={students}
      muted={muted}
      title={tx({
        vi: 'Hộp quà Bí ẩn — Chọn 1 hộp quà để mở tên',
        en: 'Mystery Gift Box — Pick 1 gift box to reveal a name',
        zh: '神秘盲盒 — 挑选 1 个礼盒揭晓名字',
      })}
      itemEmoji="🎁"
      openedEmoji="✨"
      cardGradient="from-pink-500 to-rose-600"
      bgImage="/assets/minigames/mystery-box/bg.jpg"
      itemSprite="/assets/minigames/mystery-box/closed.png"
      openedSprite="/assets/minigames/mystery-box/opened.png"
      onPickStudent={onPickStudent}
    />
  );
};

export default MysteryBoxGame;
