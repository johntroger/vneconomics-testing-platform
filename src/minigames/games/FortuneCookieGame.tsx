import React from 'react';
import { GridPickEngine } from '../engines/GridPickEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const FortuneCookieGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <GridPickEngine
      students={students}
      muted={muted}
      title={tx({
        vi: 'Bẻ Bánh quy May mắn — Rút mảnh giấy bí mật',
        en: 'Fortune Cookie — Crack open a secret fortune slip',
        zh: '幸运饼干 — 掰开饼干抽取神秘纸条',
      })}
      itemEmoji="🥠"
      openedEmoji="📜"
      cardGradient="from-orange-400 to-amber-600"
      bgImage="/assets/minigames/fortune-cookie/bg.jpg"
      itemSprite="/assets/minigames/fortune-cookie/closed.png"
      openedSprite="/assets/minigames/fortune-cookie/opened.png"
      smashEffect={true}
      onPickStudent={onPickStudent}
    />
  );
};

export default FortuneCookieGame;
