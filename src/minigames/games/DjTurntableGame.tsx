import React from 'react';
import { WheelEngine } from '../engines/WheelEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const DjTurntableGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <WheelEngine
      students={students}
      muted={muted}
      title={tx({
        vi: 'Đĩa than DJ — Xoay đĩa nhạc sôi động chọn tên!',
        en: 'DJ Turntable — Spin the vinyl deck to pick a name!',
        zh: 'DJ 打碟机 — 旋转动感黑胶唱片抽取学生！',
      })}
      palette={['#18181b', '#7c3aed', '#27272a', '#db2777', '#3f3f46', '#0284c7']}
      centerEmoji="🎧"
      bgImage="/assets/minigames/dj-turntable/bg.jpg"
      centerSprite="/assets/minigames/dj-turntable/center.png"
      onPickStudent={onPickStudent}
    />
  );
};

export default DjTurntableGame;
