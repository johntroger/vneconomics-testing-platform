import React from 'react';
import { WheelEngine } from '../engines/WheelEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const WheelGame: React.FC<MinigameProps> = ({
  students,
  muted,
  onPickStudent,
}) => {
  const { tx } = useTranslation();
  return (
    <WheelEngine
      students={students}
      muted={muted}
      title={tx({
        vi: 'Vòng quay Kỳ diệu — Bấm QUAY NGAY để chọn sinh viên lên bảng',
        en: 'Wonder Wheel — Click SPIN NOW to pick a student',
        zh: '奇迹幸运转盘 — 点击立即旋转抽取学生',
      })}
      centerEmoji="🎯"
      bgImage="/assets/minigames/wheel/bg.jpg"
      centerSprite="/assets/minigames/wheel/center.png"
      onPickStudent={onPickStudent}
    />
  );
};

export default WheelGame;
