import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { Play, RotateCcw, Sparkles, Volume2, VolumeX } from 'lucide-react';
import { ConfettiBurst } from '../../components/game/ConfettiBurst';
import {
  playBalloonPop,
  playWheelTick,
  playWinnerFanfare,
  unlockGameAudio,
} from '../../utils/gameAudio';
import { cryptoShuffle } from '../rosterStorage';
import { useMinigameStageSettings } from '../stageContext';
import type { MinigameProps, RosterStudent } from '../types';

const CANVAS_W = 1280;
const CANVAS_H = 720;

const ASSETS = {
  bg: '/assets/minigames/nguoi-tuyet-ruot-bat/bg.jpg',
  snowmanRun: '/assets/minigames/nguoi-tuyet-ruot-bat/snowman-run.png',
  snowmanSlip: '/assets/minigames/nguoi-tuyet-ruot-bat/snowman-slip.png',
  boyRun: '/assets/minigames/nguoi-tuyet-ruot-bat/kid-boy-run.png',
  girlRun: '/assets/minigames/nguoi-tuyet-ruot-bat/kid-girl-run.png',
} as const;

type AssetKey = keyof typeof ASSETS;
type ChasePhase = 'IDLE' | 'COUNTDOWN' | 'CHASING' | 'FINISHED';
type ChaseEvent = 'NONE' | 'NEAR_MISS' | 'SLIP' | 'ICE_HOLE' | 'TAG_SLOWMO';

interface RunnerKid {
  student: RosterStudent;
  shortName: string;
  isGirl: boolean;
  x: number;
  y: number;
  baseX: number;
  baseY: number;
  bobPhase: number;
  tagged: boolean;
  tagOrder: number; // -1 if not planned to be tagged, 0..k-1 if planned
  tagFlashUntil: number;
}

interface SnowmanChaser {
  x: number;
  y: number;
  baseX: number;
  baseY: number;
  bobPhase: number;
  jumpOffsetY: number;
  slipping: boolean;
}

interface Snowflake {
  x: number;
  y: number;
  r: number;
  vx: number;
  vy: number;
}

interface StarParticle {
  x: number;
  y: number;
  vx: number;
  vy: number;
  size: number;
  color: string;
  life: number;
}

const FEMALE_NAME_HINTS = [
  'thị', 'ngọc', 'linh', 'anh', 'hương', 'trang', 'thảo', 'nhi', 'vy', 'hân',
  'quỳnh', 'trâm', 'my', 'nhung', 'châu', 'thủy', 'mai', 'trúc', 'chi', 'yến',
  'loan', 'cúc', 'thư', 'sương', 'vân', 'hoa', 'lan', 'nga', 'hà', 'hạnh', 'phương',
];

function inferIsGirl(student: RosterStudent): boolean {
  const g = (student.gender ?? '').trim().toLowerCase();
  if (g === 'nữ' || g === 'nu' || g === 'female' || g === 'f') return true;
  if (g === 'nam' || g === 'male' || g === 'm') return false;
  const words = student.name.toLowerCase().split(/\s+/);
  if (words.some((w) => FEMALE_NAME_HINTS.includes(w))) return true;
  let hash = 0;
  for (let i = 0; i < student.id.length; i++) hash = (hash * 31 + student.id.charCodeAt(i)) | 0;
  return Math.abs(hash) % 2 === 1;
}

function getShortName(fullName: string): string {
  const parts = fullName.trim().split(/\s+/);
  return parts.length <= 1 ? fullName : parts[parts.length - 1];
}

// Shared singleton AudioContext so chase BGM never creates/destroys contexts per beat (zero lag!)
let sharedSnowAudioCtx: AudioContext | null = null;
function getSnowAudioCtx(): AudioContext | null {
  try {
    if (!sharedSnowAudioCtx) {
      const AudioCtx =
        window.AudioContext ||
        (window as unknown as { webkitAudioContext: typeof AudioContext }).webkitAudioContext;
      if (AudioCtx) sharedSnowAudioCtx = new AudioCtx();
    }
    if (sharedSnowAudioCtx && sharedSnowAudioCtx.state === 'suspended') {
      void sharedSnowAudioCtx.resume().catch(() => {});
    }
    return sharedSnowAudioCtx;
  } catch {
    return null;
  }
}

// Cheerful upbeat winter chase Web Audio step
function playChaseBeat(step: number): void {
  try {
    const ctx = getSnowAudioCtx();
    if (!ctx) return;
    const notes = [523.25, 659.25, 783.99, 659.25, 587.33, 698.46, 880, 783.99];
    const freq = notes[step % notes.length];
    const now = ctx.currentTime;
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    osc.type = 'triangle';
    osc.frequency.setValueAtTime(freq, now);
    gain.gain.setValueAtTime(0.06, now);
    gain.gain.exponentialRampToValueAtTime(0.001, now + 0.14);
    osc.connect(gain);
    gain.connect(ctx.destination);
    osc.start(now);
    osc.stop(now + 0.15);
  } catch {
    // Ignore
  }
}

function playSlipWhistle(): void {
  try {
    const ctx = getSnowAudioCtx();
    if (!ctx) return;
    const now = ctx.currentTime;
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    osc.type = 'sine';
    osc.frequency.setValueAtTime(880, now);
    osc.frequency.exponentialRampToValueAtTime(240, now + 0.32);
    gain.gain.setValueAtTime(0.085, now);
    gain.gain.exponentialRampToValueAtTime(0.001, now + 0.34);
    osc.connect(gain);
    gain.connect(ctx.destination);
    osc.start(now);
    osc.stop(now + 0.35);
  } catch {
    // Ignore
  }
}

function buildKids(students: RosterStudent[]): RunnerKid[] {
  const list = students.slice(0, 36);
  const n = list.length;
  const cols = Math.min(7, Math.max(3, Math.ceil(Math.sqrt(n * 1.4))));
  const totalRows = Math.max(1, Math.ceil(n / cols));
  return list.map((student, i) => {
    const col = i % cols;
    const row = Math.floor(i / cols);
    const colSpacing = Math.min(92, 540 / Math.max(1, cols));
    const bx = 650 + col * colSpacing + (row % 2) * 28;
    // Plant feet firmly on the snowy ice road (y = 578..678, well below the fence at y ~ 525!)
    const rowFrac = totalRows === 1 ? 0.5 : row / (totalRows - 1);
    const by = 578 + rowFrac * 96 + (col % 2) * 8;
    return {
      student,
      shortName: getShortName(student.name),
      isGirl: inferIsGirl(student),
      x: bx,
      y: by,
      baseX: bx,
      baseY: by,
      bobPhase: Math.random() * Math.PI * 2,
      tagged: false,
      tagOrder: -1,
      tagFlashUntil: 0,
    };
  });
}

function buildSnowmen(): SnowmanChaser[] {
  return [
    { x: 120, y: 595, baseX: 120, baseY: 595, bobPhase: 0, jumpOffsetY: 0, slipping: false },
    { x: 255, y: 668, baseX: 255, baseY: 668, bobPhase: 1.5, jumpOffsetY: 0, slipping: false },
    { x: 390, y: 630, baseX: 390, baseY: 630, bobPhase: 3.1, jumpOffsetY: 0, slipping: false }, // Lead chaser
  ];
}

export const SnowmanChaseGame: React.FC<MinigameProps> = ({
  students,
  muted,
  onPickStudent,
  onPickStudents,
}) => {
  const { paceMode, pickCount, secretTargetEnabled, secretTargetIds } = useMinigameStageSettings();
  const canvasRef = useRef<HTMLCanvasElement | null>(null);
  const imagesRef = useRef<Partial<Record<AssetKey, HTMLImageElement>>>({});
  const kidsRef = useRef<RunnerKid[]>([]);
  const snowmenRef = useRef<SnowmanChaser[]>(buildSnowmen());
  const snowRef = useRef<Snowflake[]>(
    Array.from({ length: 65 }, () => ({
      x: Math.random() * CANVAS_W,
      y: Math.random() * CANVAS_H,
      r: 1.5 + Math.random() * 3,
      vx: -35 - Math.random() * 40,
      vy: 28 + Math.random() * 42,
    })),
  );
  const starsRef = useRef<StarParticle[]>([]);
  const timersRef = useRef<number[]>([]);

  const [phase, setPhase] = useState<ChasePhase>('IDLE');
  const [countdownNum, setCountdownNum] = useState<number>(0);
  const [timeLeftSec, setTimeLeftSec] = useState<number>(15);
  const [statusCaption, setStatusCaption] = useState<string>(
    '☃️ Bấm Bắt đầu để cả lớp chạy trốn Người Tuyết!',
  );
  const [eventBadge, setEventBadge] = useState<string>('SẴN SÀNG');
  const [taggedStudents, setTaggedStudents] = useState<RosterStudent[]>([]);
  const [localBgmOn, setLocalBgmOn] = useState(true);
  const [confetti, setConfetti] = useState(false);

  const activeStudents = useMemo(() => students.slice(0, 36), [students]);

  const phaseRef = useRef<ChasePhase>('IDLE');
  const mutedRef = useRef(muted);
  mutedRef.current = muted;
  const bgmRef = useRef(localBgmOn);
  bgmRef.current = localBgmOn;

  const animRef = useRef({
    bgOffset: 0,
    chaseStartMs: 0,
    chaseEndMs: 0,
    eventType: 'NONE' as ChaseEvent,
    eventUntilMs: 0,
    iceHoleX: -300,
    slowMoScale: 1,
    camZoom: 1,
    camFocusX: CANVAS_W / 2,
    camFocusY: CANVAS_H / 2,
    activeTargetIdx: -1,
    beatStep: 0,
    lastBeatMs: 0,
    lastDisplayedSec: -1,
  });

  const clearTimers = useCallback(() => {
    timersRef.current.forEach((id) => window.clearTimeout(id));
    timersRef.current = [];
  }, []);

  // Preload all 5 Chibi 2D assets
  useEffect(() => {
    (Object.keys(ASSETS) as AssetKey[]).forEach((k) => {
      const img = new Image();
      img.src = ASSETS[k];
      img.onload = () => {
        imagesRef.current[k] = img;
      };
    });
  }, []);

  useEffect(() => {
    kidsRef.current = buildKids(activeStudents);
    snowmenRef.current = buildSnowmen();
    if (phaseRef.current !== 'CHASING' && phaseRef.current !== 'COUNTDOWN') {
      phaseRef.current = 'IDLE';
      setPhase('IDLE');
      setTaggedStudents([]);
    }
  }, [activeStudents]);

  useEffect(() => {
    return () => clearTimers();
  }, [clearTimers]);

  const spawnStars = (x: number, y: number) => {
    const colors = ['#fbbf24', '#fef08a', '#38bdf8', '#f43f5e', '#ffffff'];
    for (let i = 0; i < 24; i++) {
      const ang = (i / 24) * Math.PI * 2 + Math.random() * 0.25;
      const spd = 90 + Math.random() * 190;
      starsRef.current.push({
        x,
        y,
        vx: Math.cos(ang) * spd,
        vy: Math.sin(ang) * spd - 60,
        size: 5 + Math.random() * 7,
        color: colors[i % colors.length],
        life: 0.9 + Math.random() * 0.45,
      });
    }
  };

  const resetChase = useCallback(() => {
    clearTimers();
    kidsRef.current = buildKids(activeStudents);
    snowmenRef.current = buildSnowmen();
    starsRef.current = [];
    animRef.current.eventType = 'NONE';
    animRef.current.eventUntilMs = 0;
    animRef.current.iceHoleX = -300;
    animRef.current.slowMoScale = 1;
    animRef.current.camZoom = 1;
    animRef.current.camFocusX = CANVAS_W / 2;
    animRef.current.camFocusY = CANVAS_H / 2;
    animRef.current.activeTargetIdx = -1;
    animRef.current.lastDisplayedSec = -1;
    phaseRef.current = 'IDLE';
    setPhase('IDLE');
    setCountdownNum(0);
    setTaggedStudents([]);
    setEventBadge('SẴN SÀNG');
    setStatusCaption('☃️ Bấm Bắt đầu để cả lớp chạy trốn Người Tuyết!');
  }, [activeStudents, clearTimers]);

  const startChase = useCallback(() => {
    const kids = kidsRef.current;
    if (kids.length === 0 || phaseRef.current === 'COUNTDOWN' || phaseRef.current === 'CHASING') {
      return;
    }

    resetChase();
    void unlockGameAudio();

    const freshKids = kidsRef.current;
    const k = Math.max(1, Math.min(pickCount, freshKids.length));
    const durationSec = paceMode === 'TURBO' ? 7 : paceMode === 'FAST' ? 11 : paceMode === 'EPIC' ? 20 : 15;

    // Choose planned victims (respecting shared Secret Pre-Selection queue from Hub!)
    const allIndices = cryptoShuffle(freshKids.map((_, i) => i));
    let victimIndices = allIndices.slice(0, k);
    if (secretTargetEnabled && secretTargetIds.length > 0) {
      const queuedIndices = secretTargetIds
        .map((id) => freshKids.findIndex((r) => r.student.id === id))
        .filter((idx) => idx >= 0);
      if (queuedIndices.length > 0) {
        const chosen = queuedIndices.slice(0, k);
        const chosenSet = new Set(chosen);
        const fill = allIndices.filter((idx) => !chosenSet.has(idx));
        victimIndices = [...chosen, ...fill].slice(0, k);
      }
    }

    victimIndices.forEach((idx, order) => {
      if (freshKids[idx]) freshKids[idx].tagOrder = order;
    });

    // 3 - 2 - 1 Countdown
    phaseRef.current = 'COUNTDOWN';
    setPhase('COUNTDOWN');
    setCountdownNum(3);
    setTimeLeftSec(durationSec);
    setEventBadge('CHUẨN BỊ');
    setStatusCaption('Chạy nào! Người tuyết tới rồi!');
    if (!mutedRef.current) playWheelTick();

    timersRef.current.push(
      window.setTimeout(() => {
        setCountdownNum(2);
        if (!mutedRef.current) playWheelTick();
      }, 650),
    );
    timersRef.current.push(
      window.setTimeout(() => {
        setCountdownNum(1);
        if (!mutedRef.current) playWheelTick();
      }, 1300),
    );

    timersRef.current.push(
      window.setTimeout(() => {
        setCountdownNum(0);
        phaseRef.current = 'CHASING';
        setPhase('CHASING');
        const now = performance.now();
        animRef.current.chaseStartMs = now;
        animRef.current.chaseEndMs = now + durationSec * 1000;
        animRef.current.beatStep = 0;
        animRef.current.lastBeatMs = now;
        setEventBadge('ĐANG RƯỢT ĐUỔI');
        setStatusCaption('Cùng chạy về phía trước! Đừng để tụt lại cuối hàng!');

        // Schedule funny mid-chase events (Near Miss, Slip on Ice, Ice Water Hole)
        const totalMs = durationSec * 1000;
        if (durationSec >= 10) {
          // 1. Near miss lunge
          timersRef.current.push(
            window.setTimeout(() => {
              if (phaseRef.current !== 'CHASING') return;
              animRef.current.eventType = 'NEAR_MISS';
              animRef.current.eventUntilMs = performance.now() + 1400;
              setEventBadge('SÁT NÚT!');
              setStatusCaption('💨 Hụt tay rồi! Thoát hiểm sát nút!');
              if (!mutedRef.current) playWheelTick();
            }, totalMs * 0.2),
          );

          // 2. Snowman slips on ice!
          timersRef.current.push(
            window.setTimeout(() => {
              if (phaseRef.current !== 'CHASING') return;
              animRef.current.eventType = 'SLIP';
              animRef.current.eventUntilMs = performance.now() + 1500;
              snowmenRef.current[2].slipping = true;
              setEventBadge('TRƯỢT BĂNG');
              setStatusCaption('🧊 Ối! Người tuyết trượt băng ngã nhào!');
              if (!mutedRef.current) playSlipWhistle();
              timersRef.current.push(
                window.setTimeout(() => {
                  if (snowmenRef.current[2]) snowmenRef.current[2].slipping = false;
                }, 1400),
              );
            }, totalMs * 0.52),
          );

          // 3. Ice water hole jump!
          timersRef.current.push(
            window.setTimeout(() => {
              if (phaseRef.current !== 'CHASING') return;
              animRef.current.eventType = 'ICE_HOLE';
              animRef.current.eventUntilMs = performance.now() + 1800;
              animRef.current.iceHoleX = CANVAS_W + 80;
              setEventBadge('HỐ NƯỚC TUYẾT');
              setStatusCaption('🕳️ Ối! Phía trước là hố nước! Nhảy qua nào!');
              if (!mutedRef.current) playBalloonPop();
            }, totalMs * 0.68),
          );
        }

        // Schedule each victim tag evenly across the chase (with final tag near the climax!)
        const taggedSoFar: RosterStudent[] = [];
        victimIndices.forEach((vIdx, order) => {
          const frac =
            k === 1
              ? 0.86
              : 0.36 + (order / Math.max(1, k - 1)) * 0.52;
          const prepMs = Math.max(1200, Math.round(totalMs * frac) - 1100);
          const tagMs = Math.max(2000, Math.round(totalMs * frac));

          // Pull victim gently to trailing position before tag
          timersRef.current.push(
            window.setTimeout(() => {
              if (phaseRef.current !== 'CHASING') return;
              animRef.current.activeTargetIdx = vIdx;
              setEventBadge('NGƯỜI TUYẾT ÁP SÁT!');
              setStatusCaption('⚡ Áp sát rồi! Ai ở cuối hàng coi chừng!');
            }, prepMs),
          );

          // Execute dramatic Slow-Mo Tag!
          timersRef.current.push(
            window.setTimeout(() => {
              if (phaseRef.current !== 'CHASING') return;
              const victim = freshKids[vIdx];
              if (!victim) return;
              victim.tagged = true;
              victim.tagFlashUntil = performance.now() + 1400;
              taggedSoFar.push(victim.student);
              setTaggedStudents([...taggedSoFar]);

              animRef.current.eventType = 'TAG_SLOWMO';
              animRef.current.eventUntilMs = performance.now() + 1150;
              animRef.current.slowMoScale = 0.35;
              spawnStars(victim.x, victim.y - 30);
              setEventBadge('ĐÃ CHẠM!');
              setStatusCaption(`🎯 Chạm được ${victim.student.name} rồi! Mời lên bảng!`);
              if (!mutedRef.current) playBalloonPop();

              timersRef.current.push(
                window.setTimeout(() => {
                  animRef.current.slowMoScale = 1;
                }, 950),
              );
            }, tagMs),
          );
        });

        // Finish chase & open Stage Winner Modal
        timersRef.current.push(
          window.setTimeout(() => {
            phaseRef.current = 'FINISHED';
            setPhase('FINISHED');
            setTimeLeftSec(0);
            animRef.current.slowMoScale = 1;
            animRef.current.camZoom = 1;
            const finalWinners = victimIndices
              .map((idx) => freshKids[idx]?.student)
              .filter((s): s is RosterStudent => Boolean(s));
            setTaggedStudents(finalWinners);
            setEventBadge('HOÀN THÀNH');
            setStatusCaption(
              finalWinners.length > 1
                ? `🎉 Người tuyết đã chạm xong ${finalWinners.length} bạn! Mời lên bảng!`
                : `🎉 Người tuyết chạm được ${finalWinners[0]?.name ?? ''} rồi!`,
            );
            setConfetti(true);
            if (!mutedRef.current) playWinnerFanfare();

            timersRef.current.push(
              window.setTimeout(() => {
                setConfetti(false);
                if (finalWinners.length > 1 && onPickStudents) {
                  onPickStudents(finalWinners);
                } else if (finalWinners[0]) {
                  onPickStudent(finalWinners[0]);
                }
              }, 1450),
            );
          }, totalMs + 300),
        );
      }, 1950),
    );
  }, [
    onPickStudent,
    onPickStudents,
    paceMode,
    pickCount,
    resetChase,
    secretTargetEnabled,
    secretTargetIds,
  ]);

  // 60fps Canvas Loop
  useEffect(() => {
    const canvas = canvasRef.current;
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let rafId = 0;
    let lastTs = performance.now();

    const render = (now: number) => {
      const rawDt = Math.min(0.05, (now - lastTs) / 1000);
      lastTs = now;

      const curPhase = phaseRef.current;
      const st = animRef.current;
      const dt = rawDt * (curPhase === 'CHASING' ? st.slowMoScale : 1);
      const imgs = imagesRef.current;
      const kids = kidsRef.current;
      const snowmen = snowmenRef.current;

      // Upbeat chase music heartbeat
      if (curPhase === 'CHASING' && !mutedRef.current && bgmRef.current) {
        if (now - st.lastBeatMs > 235) {
          st.lastBeatMs = now;
          st.beatStep += 1;
          playChaseBeat(st.beatStep);
        }
      }

      // Countdown clock (only trigger React state update when integer second changes!)
      if (curPhase === 'CHASING') {
        const rem = Math.max(0, Math.ceil((st.chaseEndMs - now) / 1000));
        if (rem !== st.lastDisplayedSec) {
          st.lastDisplayedSec = rem;
          setTimeLeftSec(rem);
        }
      }

      // 1. Update Parallax Background Scroll
      const scrollSpeed = curPhase === 'CHASING' ? 320 : curPhase === 'IDLE' ? 28 : 45;
      st.bgOffset = (st.bgOffset + scrollSpeed * dt) % CANVAS_W;

      // 2. Update Ice Hole obstacle
      if (st.iceHoleX > -220) {
        st.iceHoleX -= scrollSpeed * 1.15 * dt;
      }

      // 3. Update Snowmen positions & jump over ice hole
      const leadSnowman = snowmen[2];
      snowmen.forEach((sm, idx) => {
        sm.bobPhase += dt * (curPhase === 'CHASING' ? 14 : 4);
        let targetX = sm.baseX;
        let targetY = sm.baseY;
        if (curPhase === 'CHASING') {
          if (idx === 2) {
            if (sm.slipping) {
              targetX = 330;
            } else if (st.eventType === 'NEAR_MISS' && now < st.eventUntilMs) {
              targetX = 560;
            } else if (st.activeTargetIdx >= 0 && kids[st.activeTargetIdx]) {
              const targetKid = kids[st.activeTargetIdx];
              targetX = Math.max(380, Math.min(610, targetKid.x - 108));
              targetY = targetKid.y;
            } else {
              targetX = 435 + Math.sin(now / 520) * 42;
            }
          } else {
            targetX = sm.baseX + Math.sin(now / 600 + idx) * 26;
          }
        }
        sm.x += (targetX - sm.x) * Math.min(1, dt * 4.5);
        sm.y += (targetY - sm.y) * Math.min(1, dt * 4.0);

        // Leap smoothly over ice hole!
        const distHole = Math.abs(sm.x - st.iceHoleX);
        if (st.iceHoleX > -150 && distHole < 120) {
          const arc = Math.cos((distHole / 120) * (Math.PI / 2));
          sm.jumpOffsetY = arc * 95;
        } else {
          sm.jumpOffsetY += (0 - sm.jumpOffsetY) * Math.min(1, dt * 10);
        }
      });

      // 4. Update Kid Runners
      kids.forEach((kid, idx) => {
        kid.bobPhase += dt * (curPhase === 'CHASING' ? 15 : 4.2);
        let tx = kid.baseX;
        let ty = kid.baseY;

        if (curPhase === 'CHASING') {
          if (kid.tagged) {
            // Tagged student joyfully floats slightly ahead & out of danger
            tx = Math.min(CANVAS_W - 110, kid.baseX + 260);
            ty = kid.baseY;
          } else if (st.activeTargetIdx === idx) {
            // Current target lags dramatically to the back of the pack on the snowy road!
            tx = 600 + Math.sin(now / 260) * 18;
            ty = 628;
          } else {
            // Everyone else sprints dynamically along the snowy road, swapping places!
            tx = kid.baseX + Math.sin(now / 650 + idx * 1.1) * 52 + 50;
            ty = Math.max(572, Math.min(684, kid.baseY + Math.cos(now / 780 + idx * 0.9) * 10));
          }
        }
        kid.x += (tx - kid.x) * Math.min(1, dt * 3.8);
        kid.y += (ty - kid.y) * Math.min(1, dt * 3.8);
      });

      // 5. Dynamic Camera Zoom when Snowman closes in (clamped to never expose background edges!)
      const shouldZoom =
        curPhase === 'CHASING' &&
        (st.eventType === 'TAG_SLOWMO' ||
          st.eventType === 'NEAR_MISS' ||
          st.activeTargetIdx >= 0) &&
        now < Math.max(st.eventUntilMs, st.chaseEndMs);
      const goalZoom = st.eventType === 'TAG_SLOWMO' && now < st.eventUntilMs ? 1.28 : shouldZoom ? 1.14 : 1.0;
      const rawFocusX = shouldZoom && leadSnowman ? leadSnowman.x + 150 : CANVAS_W / 2;
      const rawFocusY = shouldZoom && leadSnowman ? leadSnowman.y - 55 : CANVAS_H / 2;
      st.camZoom += (goalZoom - st.camZoom) * Math.min(1, rawDt * 3.5);
      const halfVisW = CANVAS_W / (2 * st.camZoom);
      const halfVisH = CANVAS_H / (2 * st.camZoom);
      const clampedGoalX = Math.max(halfVisW, Math.min(CANVAS_W - halfVisW, rawFocusX));
      const clampedGoalY = Math.max(halfVisH, Math.min(CANVAS_H - halfVisH, rawFocusY));
      st.camFocusX += (clampedGoalX - st.camFocusX) * Math.min(1, rawDt * 3.5);
      st.camFocusY += (clampedGoalY - st.camFocusY) * Math.min(1, rawDt * 3.5);

      // --- DRAW SCENE ---
      ctx.save();
      ctx.translate(CANVAS_W / 2, CANVAS_H / 2);
      ctx.scale(st.camZoom, st.camZoom);
      ctx.translate(-st.camFocusX, -st.camFocusY);

      // Seamless Parallax Winter Village Background
      if (imgs.bg) {
        const x1 = -Math.floor(st.bgOffset);
        ctx.drawImage(imgs.bg, x1, 0, CANVAS_W + 2, CANVAS_H);
        ctx.drawImage(imgs.bg, x1 + CANVAS_W, 0, CANVAS_W + 2, CANVAS_H);
      } else {
        ctx.fillStyle = '#bae6fd';
        ctx.fillRect(0, 0, CANVAS_W, CANVAS_H);
      }

      // Ice Water Hole obstacle (planted directly on the snowy ice road!)
      if (st.iceHoleX > -180 && st.iceHoleX < CANVAS_W + 180) {
        ctx.save();
        const hy = 640;
        ctx.fillStyle = '#0284c7';
        ctx.strokeStyle = '#e0f2fe';
        ctx.lineWidth = 6;
        ctx.beginPath();
        ctx.ellipse(st.iceHoleX, hy, 88, 28, 0, 0, Math.PI * 2);
        ctx.fill();
        ctx.stroke();
        ctx.fillStyle = 'rgba(125, 211, 252, 0.55)';
        ctx.beginPath();
        ctx.ellipse(st.iceHoleX - 18, hy - 5, 42, 10, 0, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();
      }

      // Combine Snowmen & Kids for proper depth Y-sorting!
      type DrawItem =
        | { kind: 'SNOWMAN'; y: number; sm: SnowmanChaser; isLead: boolean }
        | { kind: 'KID'; y: number; kid: RunnerKid };
      const drawList: DrawItem[] = [
        ...snowmen.map((sm, idx) => ({ kind: 'SNOWMAN' as const, y: sm.y, sm, isLead: idx === 2 })),
        ...kids.map((kid) => ({ kind: 'KID' as const, y: kid.y, kid })),
      ];
      drawList.sort((a, b) => a.y - b.y);

      for (const item of drawList) {
        if (item.kind === 'SNOWMAN') {
          const { sm, isLead } = item;
          const bounce = sm.slipping ? 0 : Math.abs(Math.sin(sm.bobPhase)) * (curPhase === 'CHASING' ? 14 : 4);
          const drawH = isLead ? 132 : 114;
          const sprite = sm.slipping ? imgs.snowmanSlip : imgs.snowmanRun;

          // Ground shadow
          ctx.save();
          ctx.fillStyle = 'rgba(15, 23, 42, 0.22)';
          ctx.beginPath();
          ctx.ellipse(sm.x, sm.y + 8, 38 - sm.jumpOffsetY * 0.14, 10, 0, 0, Math.PI * 2);
          ctx.fill();
          ctx.restore();

          ctx.save();
          ctx.translate(sm.x, sm.y - bounce - sm.jumpOffsetY);
          const tilt = sm.slipping ? -0.35 + Math.sin(now / 70) * 0.12 : Math.sin(sm.bobPhase) * 0.08;
          ctx.rotate(tilt);
          if (sprite) {
            const drawW = (sprite.width / Math.max(1, sprite.height)) * drawH;
            ctx.drawImage(sprite, -drawW / 2, -drawH + 12, drawW, drawH);
          }
          ctx.restore();
        } else {
          const { kid } = item;
          const bounce = Math.abs(Math.sin(kid.bobPhase)) * (curPhase === 'CHASING' ? 9 : 2);
          const drawH = kids.length > 22 ? 82 : 94;
          const sprite = kid.isGirl ? imgs.girlRun : imgs.boyRun;
          const isFlashing = now < kid.tagFlashUntil;

          // Ground shadow directly under boots
          ctx.save();
          ctx.fillStyle = isFlashing ? 'rgba(251, 191, 36, 0.55)' : 'rgba(15, 23, 42, 0.24)';
          ctx.beginPath();
          ctx.ellipse(kid.x, kid.y + 2, isFlashing ? 30 : 23, 6.5, 0, 0, Math.PI * 2);
          ctx.fill();
          ctx.restore();

          // Fast zero-lag golden halo ring when tagged (replaces expensive shadowBlur!)
          if (isFlashing) {
            ctx.save();
            ctx.fillStyle = 'rgba(253, 224, 71, 0.35)';
            ctx.beginPath();
            ctx.arc(kid.x, kid.y - drawH * 0.5, drawH * 0.58, 0, Math.PI * 2);
            ctx.fill();
            ctx.restore();
          }

          ctx.save();
          ctx.translate(kid.x, kid.y - bounce);
          const sq = 1 + Math.sin(kid.bobPhase * 2) * 0.035;
          ctx.scale(sq, 2 - sq);
          if (sprite) {
            const drawW = (sprite.width / Math.max(1, sprite.height)) * drawH;
            ctx.drawImage(sprite, -drawW / 2, -drawH + 4, drawW, drawH);
          }
          ctx.restore();

          // Name Pill above head
          ctx.save();
          const label = kid.tagged ? `⭐ ${kid.shortName}` : kid.shortName;
          ctx.font = kid.tagged
            ? '900 13px system-ui, sans-serif'
            : '800 11.5px system-ui, sans-serif';
          const tw = ctx.measureText(label).width;
          const pw = Math.max(48, tw + 14);
          const ph = 21;
          const rx = kid.x - pw / 2;
          const ry = kid.y - bounce - drawH - 12;
          ctx.fillStyle = kid.tagged ? '#fbbf24' : 'rgba(255, 255, 255, 0.94)';
          ctx.strokeStyle = kid.tagged ? '#e11d48' : 'rgba(15, 23, 42, 0.28)';
          ctx.lineWidth = kid.tagged ? 2.4 : 1.2;
          ctx.beginPath();
          ctx.roundRect(rx, ry, pw, ph, 9);
          ctx.fill();
          ctx.stroke();

          ctx.fillStyle = kid.tagged ? '#881337' : '#0f172a';
          ctx.textAlign = 'center';
          ctx.textBaseline = 'middle';
          ctx.fillText(label, kid.x, ry + ph / 2 + 0.5);
          ctx.restore();
        }
      }

      // Star Burst Particles
      for (let i = starsRef.current.length - 1; i >= 0; i--) {
        const sp = starsRef.current[i];
        sp.x += sp.vx * rawDt;
        sp.y += sp.vy * rawDt;
        sp.vy += 320 * rawDt;
        sp.life -= rawDt;
        if (sp.life <= 0) {
          starsRef.current.splice(i, 1);
          continue;
        }
        ctx.save();
        ctx.globalAlpha = Math.max(0, sp.life);
        ctx.fillStyle = sp.color;
        ctx.beginPath();
        ctx.arc(sp.x, sp.y, sp.size, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();
      }

      ctx.restore();

      // Gentle Snowflakes Overlay (screen space)
      ctx.save();
      ctx.fillStyle = 'rgba(255, 255, 255, 0.85)';
      for (const f of snowRef.current) {
        f.x += f.vx * rawDt;
        f.y += f.vy * rawDt;
        if (f.x < -10) f.x = CANVAS_W + 10;
        if (f.y > CANVAS_H + 10) {
          f.y = -10;
          f.x = Math.random() * CANVAS_W;
        }
        ctx.beginPath();
        ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
        ctx.fill();
      }
      ctx.restore();

      rafId = requestAnimationFrame(render);
    };

    rafId = requestAnimationFrame(render);
    return () => cancelAnimationFrame(rafId);
  }, []);

  return (
    <div className="flex-1 flex flex-col items-center justify-center p-2 sm:p-4 gap-3 max-w-6xl mx-auto w-full">
      <ConfettiBurst active={confetti} />

      <div className="relative w-full aspect-[16/9] rounded-3xl overflow-hidden shadow-2xl border-4 border-white/25 bg-sky-200 select-none">
        <canvas ref={canvasRef} width={CANVAS_W} height={CANVAS_H} className="w-full h-full block" />

        {/* Top-Left HUD: Countdown & Event Badge */}
        <div className="absolute top-3 left-3 z-20 flex items-center gap-2">
          <div className="px-3.5 py-1.5 rounded-2xl bg-white/95 text-slate-900 shadow-lg border border-sky-200 text-center">
            <div className="text-lg font-black tabular-nums leading-tight text-indigo-700">
              {timeLeftSec}
            </div>
            <div className="text-[9px] font-extrabold uppercase text-slate-500">Giây còn lại</div>
          </div>
          <div className="px-3 py-1.5 rounded-xl bg-indigo-950/85 backdrop-blur-md border border-sky-300/40 text-sky-200 text-[11px] font-black uppercase shadow">
            {eventBadge}
          </div>
        </div>

        {/* Top-Center Tagged Banner (just like video!) */}
        {taggedStudents.length > 0 && (
          <div className="absolute top-3 left-1/2 -translate-x-1/2 z-20 px-4 py-1.5 rounded-2xl bg-white/95 border-2 border-amber-400 text-slate-900 shadow-xl text-center max-w-[46%]">
            <div className="text-[10px] font-extrabold text-amber-600 uppercase">
              ☃️ Người tuyết đã chạm
            </div>
            <div className="text-xs sm:text-sm font-black text-indigo-950 truncate">
              {taggedStudents.map((s) => s.name).join(' · ')}
            </div>
          </div>
        )}

        {/* Top-Right: Music Toggle + Tagged List */}
        <div className="absolute top-3 right-3 z-20 flex flex-col items-end gap-1.5">
          <button
            type="button"
            onClick={() => setLocalBgmOn((v) => !v)}
            className="p-2 rounded-full bg-white/90 hover:bg-white text-slate-800 shadow border border-slate-200"
            title={localBgmOn ? 'Tắt nhạc nền rượt đuổi' : 'Bật nhạc nền rượt đuổi'}
          >
            {localBgmOn ? (
              <Volume2 className="w-4 h-4 text-indigo-600" />
            ) : (
              <VolumeX className="w-4 h-4 text-slate-400" />
            )}
          </button>

          {taggedStudents.length > 0 && (
            <div className="bg-white/92 backdrop-blur-sm border border-sky-200 rounded-xl px-2.5 py-1.5 shadow-lg text-[11px] text-slate-800 max-w-[180px]">
              <div className="text-[9px] font-black uppercase text-emerald-700 mb-0.5">
                ✅ Đã bị chạm ({taggedStudents.length}/{pickCount})
              </div>
              {taggedStudents.map((s, i) => (
                <div key={s.id} className="font-bold truncate">
                  {i + 1}. {s.name}
                </div>
              ))}
            </div>
          )}
        </div>

        {/* Center Big 3-2-1 Countdown */}
        {phase === 'COUNTDOWN' && countdownNum > 0 && (
          <div className="absolute inset-0 z-30 flex flex-col items-center justify-center bg-slate-950/30 pointer-events-none">
            <div className="text-sm sm:text-base font-black uppercase tracking-widest text-white drop-shadow mb-1">
              CHẠY NÀO! NGƯỜI TUYẾT TỚI RỒI!
            </div>
            <div className="text-7xl sm:text-9xl font-black text-amber-300 drop-shadow-[0_6px_24px_rgba(0,0,0,0.65)] animate-bounce">
              {countdownNum}
            </div>
          </div>
        )}

        {/* Bottom Narrative Caption Pill (like video!) */}
        <div className="absolute bottom-3 left-1/2 -translate-x-1/2 z-20 px-5 py-2 rounded-2xl bg-slate-950/80 backdrop-blur-md border border-white/25 text-white text-xs sm:text-sm font-extrabold shadow-xl max-w-[85%] truncate">
          {statusCaption}
        </div>

        {/* Center Start CTA in IDLE */}
        {phase === 'IDLE' && (
          <div className="absolute inset-0 z-20 flex items-center justify-center pointer-events-none">
            <button
              type="button"
              disabled={activeStudents.length === 0}
              onClick={startChase}
              className="pointer-events-auto px-8 py-3.5 rounded-2xl bg-gradient-to-r from-sky-500 via-indigo-600 to-rose-500 hover:brightness-110 text-white font-black text-base sm:text-lg shadow-2xl border-2 border-white/70 flex items-center gap-2 transition active:scale-95 disabled:opacity-40"
            >
              <Play className="w-5 h-5 fill-current" /> Bắt đầu rượt bắt!
            </button>
          </div>
        )}
      </div>

      {/* Bottom Action Bar */}
      <div className="w-full flex flex-wrap items-center justify-between gap-3 bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl px-4 py-3">
        <div className="text-xs font-bold text-white/90 flex items-center gap-2">
          <Sparkles className="w-4 h-4 text-sky-300 shrink-0" />
          <span>
            Đang có <strong>{activeStudents.length}</strong> học sinh trên sân tuyết · Chạm{' '}
            <strong>{pickCount}</strong> bạn/lượt
          </span>
        </div>

        <div className="flex items-center gap-2">
          <button
            type="button"
            disabled={activeStudents.length === 0 || phase === 'COUNTDOWN' || phase === 'CHASING'}
            onClick={startChase}
            className="px-5 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-black text-xs sm:text-sm shadow flex items-center gap-1.5 disabled:opacity-40"
          >
            <Play className="w-4 h-4 fill-current" />
            {phase === 'FINISHED' ? 'Rượt bắt lượt mới' : 'Bắt đầu ngay'}
          </button>
          {phase !== 'IDLE' && (
            <button
              type="button"
              onClick={resetChase}
              className="px-3.5 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold flex items-center gap-1"
            >
              <RotateCcw className="w-3.5 h-3.5" /> Đặt lại
            </button>
          )}
        </div>
      </div>
    </div>
  );
};

export default SnowmanChaseGame;
