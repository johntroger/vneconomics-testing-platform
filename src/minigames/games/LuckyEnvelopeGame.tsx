import React from 'react';
import { GridPickEngine } from '../engines/GridPickEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const LuckyEnvelopeGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <GridPickEngine
      students={students}
      muted={muted}
      title={tx({
        vi: 'Hái Lộc Lì xì — Chọn bao lì xì may mắn',
        en: 'Lucky Red Envelopes — Pick a fortune envelope',
        zh: '幸运红包 — 挑选一个幸运红包',
      })}
      itemEmoji="🧧"
      openedEmoji="🌟"
      cardGradient="from-red-500 to-rose-700"
      bgImage="/assets/minigames/lucky-envelope/bg.jpg"
      itemSprite="/assets/minigames/lucky-envelope/closed.png"
      openedSprite="/assets/minigames/lucky-envelope/opened.png"
      floating={true}
      onPickStudent={onPickStudent}
    />
  );
};

export default LuckyEnvelopeGame;
