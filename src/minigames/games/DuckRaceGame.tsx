import React from 'react';
import { RaceEngine } from '../engines/RaceEngine';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const DuckRaceGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  return (
    <RaceEngine
      students={students}
      muted={muted}
      racerEmoji="🦆"
      title={tx({
        vi: 'Đường đua Vịt — Ai về đích trước (hoặc chót) sẽ lên bảng!',
        en: 'Duck Race — First (or last) to finish steps up to the board!',
        zh: '小鸭竞速 — 最先（或最后）到达终点者上台作答！',
      })}
      trackBgClass="bg-gradient-to-b from-sky-900/70 to-cyan-950/80"
      trailEmoji="💦"
      bgImage="/assets/minigames/duck-race/bg.jpg"
      racerSprite="/assets/minigames/duck-race/racer.png"
      onPickStudent={onPickStudent}
    />
  );
};

export default DuckRaceGame;
