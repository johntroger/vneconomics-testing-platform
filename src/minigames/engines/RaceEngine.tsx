import React, { Suspense, lazy, useEffect, useMemo, useRef, useState } from 'react';
import { Flag, RefreshCw, Zap } from 'lucide-react';
import { GameAvatarBadge } from '../../components/game/GameAvatarBadge';
import { useTranslation } from '../../i18n';
import { playRaceStartHorn, playTickSound, unlockGameAudio } from '../../utils/gameAudio';
import { cryptoShuffle } from '../rosterStorage';
import { PACE_META, useMinigameStageSettings } from '../stageContext';
import type { RosterStudent } from '../types';
import { RacerSvgIcon, getLaneHexColor } from './RacerSvgIcon';

const RaceEngine3D = lazy(() =>
  import('./RaceEngine3D').then((m) => ({ default: m.RaceEngine3D })),
);

export interface RaceEngineProps {
  students: RosterStudent[];
  muted: boolean;
  racerEmoji: string;
  title: string;
  trackBgClass: string;
  laneBgClass?: string;
  trailEmoji?: string;
  bgImage?: string;
  racerSprite?: string;
  onPickStudent: (student: RosterStudent) => void;
}

interface RacerState {
  student: RosterStudent;
  progress: number;
  speed: number;
  boosting: boolean;
  finishedOrder: number;
}

export const RaceEngine: React.FC<RaceEngineProps> = ({
  students,
  muted,
  racerEmoji,
  title,
  trackBgClass,
  laneBgClass = 'bg-white/10 border-white/15',
  trailEmoji = '💨',
  bgImage,
  racerSprite,
  onPickStudent,
}) => {
  const { tx } = useTranslation();
  const { paceMode, render3D } = useMinigameStageSettings();
  const [sampleSeed, setSampleSeed] = useState(0);
  const [pickMode, setPickMode] = useState<'FIRST' | 'LAST'>('FIRST');
  const [webglFailed, setWebglFailed] = useState(false);
  const [imgFailed, setImgFailed] = useState<Record<string, boolean>>({});
  const [countdownText, setCountdownText] = useState<string | null>(null);
  const [commentary, setCommentary] = useState<string>(() =>
    tx({
      vi: 'Sẵn sàng tại vạch xuất phát!',
      en: 'Ready at the starting line!',
      zh: '起跑线准备就绪！',
    }),
  );
  const [racing, setRacing] = useState(false);
  const [racers, setRacers] = useState<RacerState[]>([]);
  const racingRef = useRef(false);
  const rafRef = useRef<number>(0);
  const timeoutsRef = useRef<number[]>([]);

  const use3D = render3D && !webglFailed;

  const laneStudents = useMemo(() => {
    return students.length <= 14 ? students : cryptoShuffle(students).slice(0, 14);
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [students, sampleSeed]);

  useEffect(() => {
    setRacers(
      laneStudents.map((s) => ({
        student: s,
        progress: 0,
        speed: 0,
        boosting: false,
        finishedOrder: 0,
      })),
    );
    setCommentary(
      tx({
        vi: 'Sẵn sàng tại vạch xuất phát!',
        en: 'Ready at the starting line!',
        zh: '起跑线准备就绪！',
      }),
    );
    return () => {
      if (rafRef.current) cancelAnimationFrame(rafRef.current);
      timeoutsRef.current.forEach((t) => window.clearTimeout(t));
      timeoutsRef.current = [];
      racingRef.current = false;
    };
  }, [laneStudents, tx]);

  const startRace = () => {
    if (racingRef.current || laneStudents.length === 0) return;
    void unlockGameAudio();
    if (laneStudents.length === 1) {
      onPickStudent(laneStudents[0]);
      return;
    }

    racingRef.current = true;
    setRacing(true);

    // 3 - 2 - 1 - GO! (snappy 1.2s countdown)
    timeoutsRef.current.forEach((t) => window.clearTimeout(t));
    timeoutsRef.current = [];
    const seq = ['3', '2', '1', tx({ vi: 'XUẤT PHÁT!', en: 'GO!', zh: '出发！' })];
    seq.forEach((label, idx) => {
      const tid = window.setTimeout(() => {
        setCountdownText(label);
        if (!muted) {
          if (idx < 3) playTickSound(idx === 2);
          else playRaceStartHorn();
        }
      }, idx * 400);
      timeoutsRef.current.push(tid);
    });

    const startTid = window.setTimeout(() => {
      setCountdownText(null);
      const mult = PACE_META[paceMode].raceSpeedMult;
      const state: RacerState[] = laneStudents.map((s) => ({
        student: s,
        progress: 0,
        speed: (0.2 + Math.random() * 0.2) * mult,
        boosting: false,
        finishedOrder: 0,
      }));

      let finishCounter = 0;
      let frameCount = 0;
      let lastLeaderId = '';

      const step = () => {
        frameCount++;
        let allFinished = true;
        let firstWinner: RosterStudent | null = null;
        let lastWinner: RosterStudent | null = null;
        const maxProg = Math.max(...state.map((x) => x.progress));
        const photoFinishSlow = paceMode === 'EPIC' && maxProg >= 88 ? 0.58 : 1;

        for (const r of state) {
          if (r.progress >= 100) continue;
          allFinished = false;

          // Dynamic overtakes & comeback drama in final 30%
          if (frameCount % 26 === 0) {
            const roll = Math.random();
            const isBehind = r.progress < 75 && roll > 0.7;
            r.boosting = roll > 0.76 || isBehind;
            r.speed = r.boosting
              ? (0.55 + Math.random() * 0.35) * mult
              : (0.1 + Math.random() * 0.26) * mult;
          }

          r.progress = Math.min(100, r.progress + r.speed * photoFinishSlow);
          if (r.progress >= 100 && r.finishedOrder === 0) {
            finishCounter++;
            r.finishedOrder = finishCounter;
            if (finishCounter === 1) firstWinner = r.student;
            if (finishCounter === state.length) lastWinner = r.student;
          }
        }

        // Update live commentary when leader changes
        if (frameCount % 15 === 0) {
          const sorted = [...state].sort((a, b) => b.progress - a.progress);
          const leader = sorted[0];
          if (leader && leader.student.id !== lastLeaderId && leader.progress > 10) {
            lastLeaderId = leader.student.id;
            setCommentary(
              leader.boosting
                ? tx({
                    vi: `🔥 ${leader.student.name} vừa bật Nitro vượt lên dẫn đầu!`,
                    en: `🔥 ${leader.student.name} triggered Nitro to take the lead!`,
                    zh: `🔥 ${leader.student.name} 开启氮气加速冲到第一！`,
                  })
                : tx({
                    vi: `🏁 ${leader.student.name} đang tạm dẫn đầu đường đua!`,
                    en: `🏁 ${leader.student.name} is leading the race!`,
                    zh: `🏁 ${leader.student.name} 暂时领先赛道！`,
                  }),
            );
          }
        }

        setRacers([...state]);

        if (pickMode === 'FIRST' && firstWinner) {
          racingRef.current = false;
          setRacing(false);
          onPickStudent(firstWinner);
          return;
        }

        if (allFinished || (pickMode === 'LAST' && lastWinner)) {
          racingRef.current = false;
          setRacing(false);
          const chosen =
            pickMode === 'FIRST'
              ? state.find((x) => x.finishedOrder === 1)?.student
              : lastWinner ?? state[state.length - 1]?.student;
          if (chosen) onPickStudent(chosen);
          return;
        }

        rafRef.current = requestAnimationFrame(step);
      };

      rafRef.current = requestAnimationFrame(step);
    }, 1650);
    timeoutsRef.current.push(startTid);
  };

  // Compute live ranks
  const rankMap = useMemo(() => {
    const sorted = [...racers].sort((a, b) => b.progress - a.progress);
    const map = new Map<string, number>();
    sorted.forEach((r, idx) => {
      if (r.progress > 2) map.set(r.student.id, idx + 1);
    });
    return map;
  }, [racers]);

  return (
    <div className="flex-1 flex flex-col gap-3.5 p-4 max-w-6xl w-full mx-auto relative">
      {/* Controls */}
      <div className="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3">
        <div>
          <h2 className="font-black text-base sm:text-lg flex items-center gap-2.5">
            <RacerSvgIcon emoji={racerEmoji} accentColor="#f59e0b" className="w-9 h-6 shrink-0" />
            <span>{title}</span>
          </h2>
          <p className="text-xs text-amber-300 font-bold mt-0.5">{commentary}</p>
        </div>

        <div className="flex flex-wrap items-center gap-2">
          <span className="px-2.5 py-1.5 rounded-xl bg-black/25 text-xs font-black text-amber-300">
            {tx({ vi: 'Nhịp độ:', en: 'Pace:', zh: '节奏：' })} {PACE_META[paceMode].shortLabel}
          </span>

          <div className="flex rounded-xl bg-black/25 p-1 text-xs font-bold">
            <button
              type="button"
              disabled={racing}
              onClick={() => setPickMode('FIRST')}
              className={`px-3 py-1.5 rounded-lg transition ${
                pickMode === 'FIRST' ? 'bg-amber-400 text-slate-950' : 'opacity-80'
              }`}
            >
              {tx({ vi: 'Về Nhất lên bảng', en: '1st Place Wins', zh: '第一名上台' })}
            </button>
            <button
              type="button"
              disabled={racing}
              onClick={() => setPickMode('LAST')}
              className={`px-3 py-1.5 rounded-lg transition ${
                pickMode === 'LAST' ? 'bg-rose-500 text-white' : 'opacity-80'
              }`}
            >
              {tx({ vi: 'Về Chót lên bảng', en: 'Last Place Goes Up', zh: '最后一名上台' })}
            </button>
          </div>

          {students.length > 14 && (
            <button
              type="button"
              disabled={racing}
              onClick={() => setSampleSeed((s) => s + 1)}
              className="px-3 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-xs font-bold flex items-center gap-1 disabled:opacity-40"
            >
              <RefreshCw className="w-3.5 h-3.5" />{' '}
              {tx({ vi: 'Đổi lượt người', en: 'Shuffle Racers', zh: '更换参赛名单' })}
            </button>
          )}

          <button
            type="button"
            disabled={racing || laneStudents.length === 0}
            onClick={startRace}
            className="px-6 py-2.5 rounded-xl bg-gradient-to-r from-amber-400 to-orange-500 hover:from-amber-300 hover:to-orange-400 text-slate-950 font-black text-sm flex items-center gap-2 shadow-lg disabled:opacity-40"
          >
            <Flag className="w-4 h-4" />
            {racing
              ? tx({ vi: 'Đang đua...', en: 'Racing...', zh: '比赛中...' })
              : tx({ vi: 'XUẤT PHÁT!', en: 'START RACE!', zh: '开始比赛！' })}
          </button>
        </div>
      </div>

      {/* Race Track */}
      <div
        className={`flex-1 rounded-3xl border border-white/20 p-4 relative overflow-hidden flex flex-col justify-center gap-2 shadow-2xl ${trackBgClass}`}
      >
        {/* Illustrated 3D Track Panorama Background */}
        {bgImage && !imgFailed.bg && !use3D && (
          <>
            <img
              src={bgImage}
              alt=""
              aria-hidden="true"
              onError={() => setImgFailed((p) => ({ ...p, bg: true }))}
              className="absolute inset-0 w-full h-full object-cover pointer-events-none select-none"
            />
            <div className="absolute inset-0 bg-gradient-to-r from-slate-950/65 via-slate-950/30 to-slate-950/45 pointer-events-none" />
          </>
        )}

        {/* 3 - 2 - 1 Countdown Overlay */}
        {countdownText && (
          <div className="absolute inset-0 z-30 bg-slate-950/60 backdrop-blur-sm flex items-center justify-center">
            <div
              key={countdownText}
              className="text-7xl sm:text-8xl font-black text-amber-400 drop-shadow-[0_6px_25px_rgba(251,191,36,0.7)] animate-countdown-pop"
            >
              {countdownText}
            </div>
          </div>
        )}

        {/* 2D Finish Line */}
        {!use3D && (
          <div
            className="absolute top-0 bottom-0 right-10 w-3.5 opacity-85 pointer-events-none"
            style={{
              backgroundImage:
                'repeating-linear-gradient(0deg, #fff 0px, #fff 10px, #0f172a 10px, #0f172a 20px)',
            }}
          />
        )}

        {racers.length === 0 ? (
          <div className="text-center py-12 font-bold opacity-75">
            {tx({
              vi: 'Chưa có sinh viên khả dụng trong danh sách.',
              en: 'No available students in roster.',
              zh: '名单中暂无可选学生。',
            })}
          </div>
        ) : use3D ? (
          <div className="relative">
            <Suspense
              fallback={
                <div className="h-[360px] sm:h-[430px] lg:h-[470px] flex items-center justify-center font-bold opacity-75">
                  {tx({
                    vi: 'Đang dựng đường đua 3D...',
                    en: 'Building 3D race track...',
                    zh: '正在加载 3D 赛道...',
                  })}
                </div>
              }
            >
              <RaceEngine3D
                racers={racers}
                racerEmoji={racerEmoji}
                racing={racing}
                onWebGLError={() => setWebglFailed(true)}
              />
            </Suspense>

            {/* Live Top-3 Broadcast HUD */}
            {racing && (
              <div className="absolute top-3 left-3 z-20 bg-slate-950/80 backdrop-blur-md border border-white/15 rounded-2xl p-2.5 space-y-1 min-w-[180px]">
                <div className="text-[10px] font-black uppercase tracking-wider text-amber-300">
                  🏆 {tx({ vi: 'Bảng xếp hạng trực tiếp', en: 'Live Leaderboard', zh: '实时排行榜' })}
                </div>
                {[...racers]
                  .sort((a, b) => b.progress - a.progress)
                  .slice(0, 3)
                  .map((r, idx) => (
                    <div key={r.student.id} className="flex items-center justify-between gap-2 text-xs font-bold">
                      <span className="truncate max-w-[130px]">
                        {idx === 0 ? '🥇' : idx === 1 ? '🥈' : '🥉'} {r.student.name}
                      </span>
                      <span className="text-amber-300 tabular-nums">{Math.round(r.progress)}%</span>
                    </div>
                  ))}
              </div>
            )}
          </div>
        ) : (
          racers.map((r, laneIdx) => {
            const rank = rankMap.get(r.student.id);
            const laneHex = getLaneHexColor(laneIdx);
            const hasSprite = Boolean(racerSprite && !imgFailed.racer);
            const hasBg = Boolean(bgImage && !imgFailed.bg);
            return (
              <div
                key={r.student.id}
                className={`relative z-10 h-13 sm:h-14 rounded-2xl border px-3 flex items-center overflow-hidden ${
                  hasBg
                    ? 'bg-slate-950/40 backdrop-blur-[2px] border-white/20 text-white'
                    : laneBgClass
                } ${
                  rank === 1 ? 'ring-2 ring-amber-400/80 bg-amber-500/15' : ''
                }`}
              >
                <div className="w-40 sm:w-48 truncate text-xs font-bold z-10 pr-2 flex items-center gap-1.5 drop-shadow">
                  <span
                    className="w-5 h-5 rounded-md text-[10px] font-black text-white flex items-center justify-center shrink-0 shadow"
                    style={{ backgroundColor: laneHex }}
                  >
                    {laneIdx + 1}
                  </span>
                  {rank && rank <= 3 && (
                    <span
                      className={`px-1.5 py-0.5 rounded text-[10px] font-black shrink-0 ${
                        rank === 1
                          ? 'bg-amber-400 text-slate-950'
                          : rank === 2
                            ? 'bg-slate-200 text-slate-900'
                            : 'bg-orange-500 text-white'
                      }`}
                    >
                      #{rank}
                    </span>
                  )}
                  <span className="truncate">{r.student.name}</span>
                </div>

                <div className="flex-1 relative h-full flex items-center mr-10">
                  {/* Colored speed trail */}
                  <div
                    className="absolute left-0 h-2.5 rounded-full opacity-60 transition-none"
                    style={{
                      width: `${r.progress}%`,
                      background: `linear-gradient(90deg, transparent, ${laneHex})`,
                    }}
                  />
                  <div
                    className="absolute flex items-center gap-1.5 transition-none"
                    style={{ left: `calc(${r.progress}% - 38px)` }}
                  >
                    {r.boosting && (
                      <span className="text-[10px] font-black text-amber-300 flex items-center animate-pulse bg-black/60 px-1.5 py-0.5 rounded-full border border-amber-400/40">
                        <Zap className="w-3 h-3" /> {trailEmoji}
                      </span>
                    )}
                    <GameAvatarBadge avatarId={r.student.avatarId} streak={r.boosting ? 2 : 0} size="sm" />
                    {hasSprite ? (
                      <img
                        src={racerSprite}
                        alt=""
                        onError={() => setImgFailed((p) => ({ ...p, racer: true }))}
                        className={`w-13 h-11 sm:w-15 sm:h-12 object-contain shrink-0 select-none pointer-events-none transition-transform duration-150 ${
                          r.boosting
                            ? 'scale-115 -rotate-3 drop-shadow-[0_0_12px_rgba(251,191,36,0.9)]'
                            : racing
                              ? 'drop-shadow-[0_6px_10px_rgba(0,0,0,0.6)] animate-bounce'
                              : 'drop-shadow-[0_4px_8px_rgba(0,0,0,0.5)]'
                        }`}
                        style={
                          racing && !r.boosting
                            ? { animationDuration: `${0.55 + (laneIdx % 4) * 0.12}s` }
                            : undefined
                        }
                      />
                    ) : (
                      <RacerSvgIcon
                        emoji={racerEmoji}
                        accentColor={laneHex}
                        boosting={r.boosting}
                        className="w-12 h-7 shrink-0"
                      />
                    )}
                  </div>
                </div>
              </div>
            );
          })
        )}
      </div>
    </div>
  );
};
