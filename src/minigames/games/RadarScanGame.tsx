import React, { useEffect, useRef, useState } from 'react';
import { Radio } from 'lucide-react';
import { playTickSound, unlockGameAudio } from '../../utils/gameAudio';
import { GameStageBackdrop } from '../engines/GameStageBackdrop';
import { cryptoRandomInt } from '../rosterStorage';
import { scalePaceMs, useMinigameStageSettings } from '../stageContext';
import type { MinigameProps } from '../types';
import { useTranslation } from '../../i18n';

export const RadarScanGame: React.FC<MinigameProps> = ({ students, muted, onPickStudent }) => {
  const { tx } = useTranslation();
  const { paceMode } = useMinigameStageSettings();
  const [lockedId, setLockedId] = useState<string | null>(null);
  const [scanning, setScanning] = useState(false);
  const timerRef = useRef<number | null>(null);

  useEffect(() => {
    return () => {
      if (timerRef.current) window.clearTimeout(timerRef.current);
    };
  }, []);

  const startScan = () => {
    if (scanning || students.length === 0) return;
    void unlockGameAudio();
    if (students.length === 1) {
      onPickStudent(students[0]);
      return;
    }

    setScanning(true);
    const winner = students[cryptoRandomInt(students.length)];
    const totalSteps =
      paceMode === 'EPIC' ? 44 : paceMode === 'NORMAL' ? 34 : paceMode === 'FAST' ? 22 : 12;
    let step = 0;

    const tick = () => {
      step++;
      if (step >= totalSteps) {
        setLockedId(winner.id);
        setScanning(false);
        onPickStudent(winner);
        return;
      }
      const preview = students[cryptoRandomInt(students.length)];
      setLockedId(preview.id);
      if (!muted) playTickSound(step > totalSteps - 6);
      const baseDelay = 120 + Math.pow(step / totalSteps, 2.2) * 520;
      const delay = scalePaceMs(baseDelay, paceMode);
      timerRef.current = window.setTimeout(tick, delay);
    };

    tick();
  };

  return (
    <GameStageBackdrop bgImage="/assets/minigames/radar-scan/bg.jpg">
      <div className="bg-emerald-950/70 backdrop-blur-md border border-emerald-400/35 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3">
        <div>
          <h2 className="font-black text-base sm:text-lg text-emerald-300 flex items-center gap-2">
            {tx({
              vi: `📡 Radar Quét Mục tiêu (${students.length} học sinh)`,
              en: `📡 Radar Target Lock (${students.length} students)`,
              zh: `📡 雷达目标扫描（${students.length} 位学生）`,
            })}
          </h2>
          <p className="text-xs text-emerald-200/80">
            {tx({
              vi: 'Tia sonar quét toàn bộ lưới lớp học và khóa mục tiêu ngẫu nhiên!',
              en: 'Sonar beam sweeps across the classroom grid and locks onto a random target!',
              zh: '声呐光束扫描全班方阵并随机锁定目标！',
            })}
          </p>
        </div>
        <button
          type="button"
          disabled={scanning || students.length === 0}
          onClick={startScan}
          className="px-7 py-3 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-black text-sm flex items-center gap-2 shadow-lg disabled:opacity-40"
        >
          <Radio className="w-4 h-4" />
          {scanning
            ? tx({ vi: 'Đang quét Radar...', en: 'Scanning Radar...', zh: '雷达扫描中...' })
            : tx({ vi: 'QUÉT MỤC TIÊU!', en: 'SCAN TARGET!', zh: '开始扫描！' })}
        </button>
      </div>

      <div className="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-2.5 flex-1 content-start bg-emerald-950/45 backdrop-blur-sm border border-emerald-500/25 rounded-3xl p-4">
        {students.map((s) => {
          const active = lockedId === s.id;
          return (
            <div
              key={s.id}
              className={`px-3 py-3 rounded-xl border font-mono font-bold text-xs text-center transition-all duration-100 ${
                active
                  ? 'bg-emerald-400 text-slate-950 border-white ring-4 ring-emerald-300 scale-105 shadow-[0_0_25px_rgba(52,211,153,0.8)]'
                  : 'bg-emerald-950/70 border-emerald-500/30 text-emerald-100/90'
              }`}
            >
              {active ? '🎯 ' : ''}
              {s.name}
            </div>
          );
        })}
      </div>
    </GameStageBackdrop>
  );
};

export default RadarScanGame;
