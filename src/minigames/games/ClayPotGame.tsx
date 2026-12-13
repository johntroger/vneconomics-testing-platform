import React from 'react';
import { GridPickEngine } from '../engines/GridPickEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const ClayPotGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <GridPickEngine
      students={students}
      muted={muted}
      title={tx({
        vi: 'Đập Niêu đất — Trò chơi dân gian',
        en: 'Clay Pot Smash — Traditional folk game',
        zh: '砸陶罐 — 传统民俗游戏',
      })}
      itemEmoji="🏺"
      openedEmoji="💥"
      cardGradient="from-amber-600 to-orange-800"
      bgImage="/assets/minigames/clay-pot/bg.jpg"
      itemSprite="/assets/minigames/clay-pot/closed.png"
      openedSprite="/assets/minigames/clay-pot/opened.png"
      smashEffect={true}
      onPickStudent={onPickStudent}
    />
  );
};

export default ClayPotGame;
