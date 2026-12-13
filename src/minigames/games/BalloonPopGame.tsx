import React from 'react';
import { GridPickEngine } from '../engines/GridPickEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const BalloonPopGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <GridPickEngine
      students={students}
      muted={muted}
      title={tx({
        vi: 'Đập Bóng bay — Chạm nổ BÙM để gọi tên!',
        en: 'Balloon Pop — Tap to pop and pick a name!',
        zh: '戳气球 — 点击戳破气球抽取学生！',
      })}
      itemEmoji="🎈"
      openedEmoji="💥"
      cardGradient="from-sky-500 to-indigo-600"
      bgImage="/assets/minigames/balloon-pop/bg.jpg"
      itemSprite="/assets/minigames/balloon-pop/closed.png"
      openedSprite="/assets/minigames/balloon-pop/opened.png"
      smashEffect={true}
      floating={true}
      onPickStudent={onPickStudent}
    />
  );
};

export default BalloonPopGame;
