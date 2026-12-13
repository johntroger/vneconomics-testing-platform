import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { Play, RotateCcw, Sparkles } from 'lucide-react';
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
import { useTranslation } from '../../i18n';

const CANVAS_W = 1280;
const CANVAS_H = 720;

const ASSETS = {
  bg: '/assets/minigames/ufo-abduction/bg.jpg',
  ufo: '/assets/minigames/ufo-abduction/ufo.png',
  bus: '/assets/minigames/ufo-abduction/bus.png',
  boyIdle: '/assets/minigames/cho-ruot/hs-nam-idle.png',
  boyRun: '/assets/minigames/cho-ruot/hs-nam-run.png',
  girlIdle: '/assets/minigames/cho-ruot/hs-nu-idle.png',
} as const;

type AssetKey = keyof typeof ASSETS;
type UfoPhase = 'IDLE' | 'SCANNING' | 'CAUGHT_FAKE' | 'TWIST_ROLL' | 'REVEALED';

interface WalkerEntity {
  student: RosterStudent;
  isGirl: boolean;
  x: number;
  y: number;
  baseY: number;
  vx: number;
  facingRight: boolean;
  bobPhase: number;
  liftedPx: number;
  isTarget: boolean;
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
  const lower = student.name.toLowerCase();
  const words = lower.split(/\s+/);
  if (words.some((w) => FEMALE_NAME_HINTS.includes(w))) return true;
  // Deterministic fallback
  let hash = 0;
  for (let i = 0; i < student.id.length; i++) hash = (hash * 31 + student.id.charCodeAt(i)) | 0;
  return Math.abs(hash) % 2 === 1;
}

function buildWalkers(students: RosterStudent[]): WalkerEntity[] {
  const n = Math.min(students.length, 32);
  const list = students.slice(0, n);
  return list.map((student, i) => {
    const lane = i % 2;
    const x = 130 + ((i + 0.5) / Math.max(1, n)) * (CANVAS_W - 260);
    const baseY = lane === 0 ? 505 : 558;
    const dir = i % 2 === 0 ? 1 : -1;
    return {
      student,
      isGirl: inferIsGirl(student),
      x,
      y: baseY,
      baseY,
      vx: dir * (36 + (i % 4) * 14),
      facingRight: dir > 0,
      bobPhase: Math.random() * Math.PI * 2,
      liftedPx: 0,
      isTarget: false,
    };
  });
}

// Lightweight Web Audio sci-fi UFO beam sound
function playUfoBeamSound(freqStart = 320, freqEnd = 680, duration = 0.28): void {
  try {
    const AudioCtx = window.AudioContext || (window as unknown as { webkitAudioContext: typeof AudioContext }).webkitAudioContext;
    if (!AudioCtx) return;
    const ctx = new AudioCtx();
    const osc = ctx.createOscillator();
    const lfo = ctx.createOscillator();
    const lfoGain = ctx.createGain();
    const gain = ctx.createGain();
    osc.type = 'sine';
    osc.frequency.setValueAtTime(freqStart, ctx.currentTime);
    osc.frequency.exponentialRampToValueAtTime(freqEnd, ctx.currentTime + duration);
    lfo.frequency.value = 14;
    lfoGain.gain.value = 26;
    lfo.connect(lfoGain);
    lfoGain.connect(osc.frequency);
    gain.gain.setValueAtTime(0.08, ctx.currentTime);
    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + duration);
    osc.connect(gain);
    gain.connect(ctx.destination);
    osc.start();
    lfo.start();
    osc.stop(ctx.currentTime + duration);
    lfo.stop(ctx.currentTime + duration);
    window.setTimeout(() => void ctx.close().catch(() => {}), (duration + 0.1) * 1000);
  } catch {
    // Ignore
  }
}

export const UfoAbductionGame: React.FC<MinigameProps> = ({
  students,
  muted,
  onPickStudent,
  onPickStudents,
}) => {
  const { tx } = useTranslation();
  const { paceMode, pickCount, plotTwistEnabled, secretTargetEnabled, secretTargetIds } =
    useMinigameStageSettings();
  const canvasRef = useRef<HTMLCanvasElement | null>(null);
  const imagesRef = useRef<Partial<Record<AssetKey, HTMLImageElement>>>({});
  const walkersRef = useRef<WalkerEntity[]>([]);
  const timersRef = useRef<number[]>([]);

  const phaseRef = useRef<UfoPhase>('IDLE');
  const [phase, setPhase] = useState<UfoPhase>('IDLE');
  const [secondsLeft, setSecondsLeft] = useState<number>(9);
  const [pillMsg, setPillMsg] = useState<{ vi: string; en: string; zh: string }>({
    vi: '🛸 Sẵn sàng! Bấm vào sân khấu hoặc Bắt đầu',
    en: '🛸 Ready! Click the stage or press Start',
    zh: '🛸 准备就绪！点击舞台或点击开始',
  });
  const [bannerCard, setBannerCard] = useState<{
    eyebrow: { vi: string; en: string; zh: string };
    title: string;
    tone: 'NORMAL' | 'FAKE' | 'TWIST';
  } | null>(null);
  const [confetti, setConfetti] = useState(false);

  // UFO & Bus animation state
  const ufoRef = useRef({
    x: CANVAS_W * 0.5,
    y: 155,
    targetX: CANVAS_W * 0.5,
    targetY: 155,
    beamOn: false,
    beamColor: 'rgba(139, 92, 246, 0.45)',
    beamFocusIdx: -1,
    busX: -140,
  });

  const activeStudents = useMemo(() => students.slice(0, 32), [students]);

  const clearTimers = useCallback(() => {
    timersRef.current.forEach((id) => window.clearTimeout(id));
    timersRef.current = [];
  }, []);

  // Preload sprites
  useEffect(() => {
    (Object.keys(ASSETS) as AssetKey[]).forEach((k) => {
      const img = new Image();
      img.src = ASSETS[k];
      img.onload = () => {
        imagesRef.current[k] = img;
      };
    });
  }, []);

  // Rebuild walkers when roster changes
  useEffect(() => {
    walkersRef.current = buildWalkers(activeStudents);
    if (phaseRef.current !== 'SCANNING' && phaseRef.current !== 'CAUGHT_FAKE' && phaseRef.current !== 'TWIST_ROLL') {
      phaseRef.current = 'IDLE';
      setPhase('IDLE');
      setBannerCard(null);
      ufoRef.current.beamOn = false;
      ufoRef.current.beamFocusIdx = -1;
    }
  }, [activeStudents]);

  useEffect(() => {
    return () => clearTimers();
  }, [clearTimers]);

  const resetRound = useCallback(() => {
    clearTimers();
    walkersRef.current.forEach((w) => {
      w.isTarget = false;
      w.liftedPx = 0;
    });
    ufoRef.current.beamOn = false;
    ufoRef.current.beamFocusIdx = -1;
    ufoRef.current.targetX = CANVAS_W * 0.5;
    ufoRef.current.targetY = 155;
    phaseRef.current = 'IDLE';
    setPhase('IDLE');
    setBannerCard(null);
    setPillMsg({
      vi: '🛸 Sẵn sàng! Bấm vào sân khấu hoặc nút Bắt đầu',
      en: '🛸 Ready! Click the stage or Start button',
      zh: '🛸 准备就绪！点击舞台或开始按钮',
    });
  }, [clearTimers]);

  const startRound = useCallback(() => {
    const pool = walkersRef.current;
    if (pool.length === 0) return;
    if (phaseRef.current === 'SCANNING' || phaseRef.current === 'CAUGHT_FAKE' || phaseRef.current === 'TWIST_ROLL') {
      return;
    }

    clearTimers();
    void unlockGameAudio();

    pool.forEach((w) => {
      w.isTarget = false;
      w.liftedPx = 0;
    });

    const scanSec = paceMode === 'TURBO' ? 4 : paceMode === 'FAST' ? 6 : paceMode === 'EPIC' ? 12 : 8;
    setSecondsLeft(scanSec);
    setBannerCard(null);
    phaseRef.current = 'SCANNING';
    setPhase('SCANNING');
    setPillMsg({
      vi: '🛸 UFO xuất hiện! Cả lớp mau chạy né tia hút!',
      en: '🛸 UFO approaching! Dodge the tractor beam!',
      zh: '🛸 飞碟降临！全班快躲避牵引光束！',
    });
    if (!muted) playUfoBeamSound(280, 560, 0.35);

    const k = Math.max(1, Math.min(pickCount, pool.length));
    const shuffled = cryptoShuffle(pool.map((_, i) => i));
    let realIndices = shuffled.slice(0, k);
    if (secretTargetEnabled && secretTargetIds.length > 0) {
      const queuedIndices = secretTargetIds
        .map((id) => pool.findIndex((w) => w.student.id === id))
        .filter((idx) => idx >= 0);
      if (queuedIndices.length > 0) {
        const chosen = queuedIndices.slice(0, k);
        const chosenSet = new Set(chosen);
        const fill = shuffled.filter((idx) => !chosenSet.has(idx));
        realIndices = [...chosen, ...fill].slice(0, k);
      }
    }
    const realSet = new Set(realIndices);
    const realStudents = realIndices.map((idx) => pool[idx].student);

    // Pick a decoy student for Plot Twist if enabled and pool has at least 2 students
    const doTwist = plotTwistEnabled && pool.length > k;
    const fakeCandidate = shuffled.find((idx) => !realSet.has(idx));
    const fakeIdx = doTwist && fakeCandidate !== undefined ? fakeCandidate : realIndices[0];
    const fakeStudent = pool[fakeIdx].student;

    // Schedule scanning hops & countdown ticks
    const stepMs = 1000;
    for (let s = 1; s <= scanSec; s++) {
      const tid = window.setTimeout(() => {
        const rem = Math.max(0, scanSec - s);
        setSecondsLeft(rem);
        if (rem > 0) {
          // Hover over a random student and flash tractor beam briefly
          const probeIdx = Math.floor(Math.random() * pool.length);
          ufoRef.current.beamFocusIdx = probeIdx;
          ufoRef.current.beamOn = rem % 2 === 1 || rem <= 2;
          ufoRef.current.beamColor = 'rgba(56, 189, 248, 0.42)';
          if (!muted) {
            if (ufoRef.current.beamOn) playUfoBeamSound(340 + rem * 20, 620, 0.22);
            else playWheelTick();
          }
        }
      }, s * stepMs);
      timersRef.current.push(tid);
    }

    const finalizeReveal = () => {
      pool.forEach((w) => {
        w.isTarget = false;
        w.liftedPx = 0;
      });
      realIndices.forEach((idx) => {
        pool[idx].isTarget = true;
      });
      ufoRef.current.beamFocusIdx = realIndices[0];
      ufoRef.current.beamOn = true;
      ufoRef.current.beamColor = doTwist ? 'rgba(244, 63, 94, 0.52)' : 'rgba(168, 85, 247, 0.52)';
      phaseRef.current = 'REVEALED';
      setPhase('REVEALED');
      const namesLabel = realStudents.map((s) => s.name).join(' · ');
      setPillMsg(
        doTwist
          ? {
              vi: '🎭 LẬT KÈO THÀNH CÔNG!',
              en: '🎭 PLOT TWIST REVEAL!',
              zh: '🎭 反转惊喜成功！',
            }
          : {
              vi: '🛸 UFO ĐÃ CHỐT MỤC TIÊU!',
              en: '🛸 UFO LOCKED TARGET!',
              zh: '🛸 飞碟已锁定目标！',
            },
      );
      setBannerCard({
        eyebrow: doTwist
          ? {
              vi: '🎭 Lật kèo! Người được gọi thật là:',
              en: '🎭 Plot Twist! The real target is:',
              zh: '🎭 剧情反转！真正中选的是：',
            }
          : {
              vi: '🛸 UFO đã bắt được:',
              en: '🛸 Abducted by UFO:',
              zh: '🛸 飞碟成功捕获：',
            },
        title: namesLabel,
        tone: doTwist ? 'TWIST' : 'NORMAL',
      });
      setConfetti(true);
      if (!muted) playWinnerFanfare();

      const doneTid = window.setTimeout(() => {
        setConfetti(false);
        if (realStudents.length > 1 && onPickStudents) {
          onPickStudents(realStudents);
        } else if (realStudents[0]) {
          onPickStudent(realStudents[0]);
        }
      }, 1750);
      timersRef.current.push(doneTid);
    };

    // At end of countdown: either straight reveal OR hilarious Plot Twist sequence!
    const endTid = window.setTimeout(() => {
      if (!doTwist) {
        finalizeReveal();
        return;
      }

      // Phase 1 of Plot Twist: UFO catches the decoy student!
      pool[fakeIdx].isTarget = true;
      ufoRef.current.beamFocusIdx = fakeIdx;
      ufoRef.current.beamOn = true;
      ufoRef.current.beamColor = 'rgba(139, 92, 246, 0.52)';
      phaseRef.current = 'CAUGHT_FAKE';
      setPhase('CAUGHT_FAKE');
      setPillMsg({
        vi: `🛸 UFO đã bắt được ${fakeStudent.name}!`,
        en: `🛸 UFO beamed up ${fakeStudent.name}!`,
        zh: `🛸 飞碟抓走了 ${fakeStudent.name}！`,
      });
      setBannerCard({
        eyebrow: {
          vi: '🛸 UFO đã bắt được:',
          en: '🛸 Abducted by UFO:',
          zh: '🛸 飞碟已捕获：',
        },
        title: fakeStudent.name,
        tone: 'NORMAL',
      });
      if (!muted) playUfoBeamSound(420, 880, 0.4);

      // Phase 2: "Ơ... khoan đã! Không phải bạn này!" + fast name cycling
      const twistTid = window.setTimeout(() => {
        pool[fakeIdx].isTarget = false;
        pool[fakeIdx].liftedPx = 0;
        phaseRef.current = 'TWIST_ROLL';
        setPhase('TWIST_ROLL');
        setPillMsg({
          vi: '😱 Ơ… khoan đã! Nhầm người rồi!',
          en: '😱 Wait a second… Wrong person!',
          zh: '😱 哎呀……等一下！抓错人啦！',
        });
        if (!muted) playBalloonPop();

        const rollCandidates = cryptoShuffle(pool.map((w) => w.student.name)).slice(0, 5);
        rollCandidates.forEach((candName, idx) => {
          const rTid = window.setTimeout(() => {
            setBannerCard({
              eyebrow: {
                vi: '😱 Không phải bạn này! Người thật sự là…',
                en: '😱 Not this one! The real target is…',
                zh: '😱 不是这位！真正要找的是……',
              },
              title: candName,
              tone: 'FAKE',
            });
            ufoRef.current.beamFocusIdx = Math.floor(Math.random() * pool.length);
            if (!muted) playWheelTick();
          }, idx * 210);
          timersRef.current.push(rTid);
        });

        // Phase 3: Reveal the REAL winner(s)!
        const realTid = window.setTimeout(() => {
          finalizeReveal();
        }, rollCandidates.length * 210 + 180);
        timersRef.current.push(realTid);
      }, 1150);
      timersRef.current.push(twistTid);
    }, scanSec * stepMs);
    timersRef.current.push(endTid);
  }, [clearTimers, muted, onPickStudent, onPickStudents, paceMode, pickCount, plotTwistEnabled, secretTargetEnabled, secretTargetIds]);

  // Space shortcut to start
  useEffect(() => {
    const onKey = (e: KeyboardEvent) => {
      if (e.target instanceof HTMLInputElement || e.target instanceof HTMLTextAreaElement) return;
      if (e.code === 'Space') {
        e.preventDefault();
        startRound();
      }
    };
    window.addEventListener('keydown', onKey);
    return () => window.removeEventListener('keydown', onKey);
  }, [startRound]);

  // 60fps Canvas Render Loop
  useEffect(() => {
    const canvas = canvasRef.current;
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let rafId = 0;
    let lastTs = performance.now();

    const render = (now: number) => {
      const dt = Math.min(0.05, (now - lastTs) / 1000);
      lastTs = now;

      const imgs = imagesRef.current;
      const walkers = walkersRef.current;
      const ufo = ufoRef.current;
      const curPhase = phaseRef.current;

      // 1. Sunset street background
      if (imgs.bg) {
        ctx.drawImage(imgs.bg, 0, 0, CANVAS_W, CANVAS_H);
      } else {
        ctx.fillStyle = '#fda4af';
        ctx.fillRect(0, 0, CANVAS_W, CANVAS_H);
      }

      // 2. Cute yellow school bus cruising gently on bottom street
      ufo.busX += dt * (curPhase === 'SCANNING' ? 140 : 62);
      if (ufo.busX > CANVAS_W + 180) ufo.busX = -190;
      if (imgs.bus) {
        const busBob = Math.sin(now / 120) * 2.5;
        ctx.drawImage(imgs.bus, ufo.busX, 595 + busBob, 155, 106);
      }

      // 3. Update UFO position
      if (curPhase === 'IDLE') {
        ufo.targetX = CANVAS_W * 0.5 + Math.sin(now / 1100) * 260;
        ufo.targetY = 148 + Math.cos(now / 700) * 18;
      } else if (ufo.beamFocusIdx >= 0 && walkers[ufo.beamFocusIdx]) {
        const target = walkers[ufo.beamFocusIdx];
        ufo.targetX = target.x;
        ufo.targetY = 142 + Math.sin(now / 260) * 10;
      }
      const ufoLerp = Math.min(1, dt * (curPhase === 'TWIST_ROLL' ? 12 : 5.5));
      ufo.x += (ufo.targetX - ufo.x) * ufoLerp;
      ufo.y += (ufo.targetY - ufo.y) * ufoLerp;

      // 4. Tractor Beam Cone (behind lifted students & UFO)
      if (ufo.beamOn) {
        ctx.save();
        const beamTopY = ufo.y + 42;
        const beamBotY = 615;
        const grad = ctx.createLinearGradient(ufo.x, beamTopY, ufo.x, beamBotY);
        grad.addColorStop(0, 'rgba(255,255,255,0.72)');
        grad.addColorStop(0.25, ufo.beamColor);
        grad.addColorStop(1, 'rgba(56, 189, 248, 0.04)');
        ctx.fillStyle = grad;
        ctx.beginPath();
        ctx.moveTo(ufo.x - 42, beamTopY);
        ctx.lineTo(ufo.x + 42, beamTopY);
        ctx.lineTo(ufo.x + 150, beamBotY);
        ctx.lineTo(ufo.x - 150, beamBotY);
        ctx.closePath();
        ctx.fill();

        // Rising neon energy rings inside beam
        ctx.strokeStyle = 'rgba(255,255,255,0.55)';
        ctx.lineWidth = 2.5;
        for (let r = 0; r < 4; r++) {
          const prog = ((now / 750 + r * 0.25) % 1);
          const ry = beamBotY - prog * (beamBotY - beamTopY);
          const rw = 135 - prog * 92;
          ctx.globalAlpha = Math.sin(prog * Math.PI) * 0.7;
          ctx.beginPath();
          ctx.ellipse(ufo.x, ry, rw, 12, 0, 0, Math.PI * 2);
          ctx.stroke();
        }
        ctx.restore();
      }

      // 5. Update & Draw Chibi Student Walkers (sorted by Y for depth)
      const speedMult = curPhase === 'SCANNING' ? 2.4 : curPhase === 'IDLE' ? 0.75 : 0.35;
      for (const w of walkers) {
        w.bobPhase += dt * (curPhase === 'SCANNING' ? 12 : 4.5);
        if (!w.isTarget) {
          w.x += w.vx * speedMult * dt;
          if (w.x < 95) {
            w.x = 95;
            w.vx = Math.abs(w.vx);
            w.facingRight = true;
          } else if (w.x > CANVAS_W - 95) {
            w.x = CANVAS_W - 95;
            w.vx = -Math.abs(w.vx);
            w.facingRight = false;
          }
          // Smoothly drop back down if not target
          w.liftedPx += (0 - w.liftedPx) * Math.min(1, dt * 8);
        } else {
          // Abducted! Float upward smoothly toward UFO beam
          const liftGoal = 135 + Math.sin(now / 180) * 12;
          w.liftedPx += (liftGoal - w.liftedPx) * Math.min(1, dt * 5.5);
          // Pull gently toward UFO x if single target
          w.x += (ufo.x - w.x) * Math.min(1, dt * 2.2);
        }
        w.y = w.baseY - w.liftedPx;
      }

      const sorted = [...walkers].sort((a, b) => a.baseY - b.baseY);
      for (const w of sorted) {
        const sprite = w.isGirl
          ? imgs.girlIdle
          : curPhase === 'SCANNING'
            ? imgs.boyRun ?? imgs.boyIdle
            : imgs.boyIdle;
        const size = w.isTarget ? 104 : 84;
        const bob = w.isTarget ? 0 : Math.abs(Math.sin(w.bobPhase)) * (curPhase === 'SCANNING' ? 8 : 3);

        // Ground shadow
        ctx.save();
        ctx.fillStyle = w.isTarget ? 'rgba(139, 92, 246, 0.32)' : 'rgba(15, 23, 42, 0.22)';
        ctx.beginPath();
        ctx.ellipse(w.x, w.baseY + 34, w.isTarget ? 32 : 24, 7, 0, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();

        // Glow ring when beamed up
        if (w.isTarget) {
          ctx.save();
          ctx.shadowColor = '#f43f5e';
          ctx.shadowBlur = 24;
          ctx.strokeStyle = '#fde047';
          ctx.lineWidth = 3.5;
          ctx.beginPath();
          ctx.arc(w.x, w.y - bob, size * 0.56, 0, Math.PI * 2);
          ctx.stroke();
          ctx.restore();
        }

        // Character sprite
        ctx.save();
        ctx.translate(w.x, w.y - bob);
        if (!w.facingRight) ctx.scale(-1, 1);
        if (w.isTarget) ctx.rotate(Math.sin(now / 160) * 0.14);
        if (sprite) {
          ctx.drawImage(sprite, -size / 2, -size / 2, size, size);
        } else {
          ctx.fillStyle = w.isGirl ? '#f472b6' : '#38bdf8';
          ctx.beginPath();
          ctx.arc(0, 0, 26, 0, Math.PI * 2);
          ctx.fill();
        }
        ctx.restore();

        // Crisp readable name pill
        ctx.save();
        const label = w.student.name;
        ctx.font = w.isTarget
          ? '900 14px system-ui, -apple-system, sans-serif'
          : '800 11.5px system-ui, -apple-system, sans-serif';
        let display = label;
        const maxW = w.isTarget ? 180 : 112;
        while (ctx.measureText(display).width > maxW - 14 && display.length > 4) {
          display = `${display.slice(0, -2)}…`;
        }
        const tw = ctx.measureText(display).width;
        const pw = Math.max(66, tw + 16);
        const ph = w.isTarget ? 26 : 21;
        const rx = w.x - pw / 2;
        const ry = w.y - bob + size * 0.44;
        ctx.fillStyle = w.isTarget ? '#fef08a' : 'rgba(255, 255, 255, 0.94)';
        ctx.strokeStyle = w.isTarget ? '#e11d48' : 'rgba(15, 23, 42, 0.28)';
        ctx.lineWidth = w.isTarget ? 2.5 : 1.2;
        ctx.beginPath();
        ctx.roundRect(rx, ry, pw, ph, 10);
        ctx.fill();
        ctx.stroke();

        ctx.fillStyle = w.isTarget ? '#881337' : '#0f172a';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(display, w.x, ry + ph / 2 + 0.5);
        ctx.restore();
      }

      // 6. Draw UFO Saucer on top
      ctx.save();
      ctx.translate(ufo.x, ufo.y);
      const tilt = (ufo.targetX - ufo.x) * 0.0012 + Math.sin(now / 380) * 0.05;
      ctx.rotate(Math.max(-0.22, Math.min(0.22, tilt)));
      if (imgs.ufo) {
        const uw = 196;
        const uh = 160;
        ctx.shadowColor = ufo.beamOn ? 'rgba(56, 189, 248, 0.85)' : 'rgba(139, 92, 246, 0.45)';
        ctx.shadowBlur = ufo.beamOn ? 26 : 12;
        ctx.drawImage(imgs.ufo, -uw / 2, -uh / 2, uw, uh);
      } else {
        ctx.fillStyle = '#a855f7';
        ctx.beginPath();
        ctx.ellipse(0, 0, 72, 28, 0, 0, Math.PI * 2);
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

      <div
        onClick={phase === 'IDLE' ? startRound : undefined}
        className={`relative w-full aspect-[16/9] rounded-3xl overflow-hidden shadow-2xl border-4 border-white/25 bg-slate-900 select-none ${
          phase === 'IDLE' ? 'cursor-pointer' : ''
        }`}
      >
        <canvas ref={canvasRef} width={CANVAS_W} height={CANVAS_H} className="w-full h-full block" />

        {/* Top-left Countdown Badge (like reference video) */}
        <div className="absolute top-3 left-3 z-20 px-3.5 py-2 rounded-2xl bg-white/95 text-slate-900 shadow-lg border-2 border-indigo-200 flex items-center gap-2">
          <span className="text-lg">⏱️</span>
          <span className="text-xl font-black tabular-nums text-indigo-700">
            {String(secondsLeft).padStart(2, '0')}
          </span>
          <span className="text-[11px] font-bold text-slate-500">
            {tx({ vi: 'giây', en: 'sec', zh: '秒' })}
          </span>
        </div>

        {/* Top-center Status Pill */}
        <div className="absolute top-3 left-1/2 -translate-x-1/2 z-20 px-4 py-1.5 rounded-full bg-slate-950/75 backdrop-blur-md border border-white/25 text-white text-xs sm:text-sm font-extrabold shadow-lg max-w-[65%] truncate">
          {tx(pillMsg)}
        </div>

        {/* Top-right Plot Twist indicator badge */}
        {plotTwistEnabled && (
          <div className="absolute top-3 right-3 z-20 px-3 py-1.5 rounded-full bg-gradient-to-r from-fuchsia-600 to-rose-500 text-white text-[11px] font-black shadow-lg border border-white/30">
            {tx({
              vi: '🎭 Chế độ Lật kèo: BẬT',
              en: '🎭 Plot Twist Mode: ON',
              zh: '🎭 反转模式：已开启',
            })}
          </div>
        )}

        {/* Center Reveal / Plot Twist Banner Card (matches reference video style!) */}
        {bannerCard && (
          <div className="absolute top-[42%] left-1/2 -translate-x-1/2 -translate-y-1/2 z-30 w-[86%] max-w-md animate-bounce">
            <div
              className={`rounded-3xl px-6 py-4 text-center shadow-2xl border-4 ${
                bannerCard.tone === 'TWIST'
                  ? 'bg-white border-rose-500 text-rose-600'
                  : bannerCard.tone === 'FAKE'
                    ? 'bg-amber-50 border-amber-400 text-amber-900'
                    : 'bg-white border-indigo-400 text-indigo-900'
              }`}
            >
              <div className="text-xs sm:text-sm font-extrabold opacity-85 mb-1">
                {tx(bannerCard.eyebrow)}
              </div>
              <div className="text-2xl sm:text-4xl font-black leading-tight break-words">
                {bannerCard.title}
              </div>
            </div>
          </div>
        )}

        {/* Bottom-center Click-to-Start hint in IDLE */}
        {phase === 'IDLE' && (
          <div className="absolute bottom-4 left-1/2 -translate-x-1/2 z-20 px-5 py-2 rounded-full bg-slate-950/75 backdrop-blur-md border border-amber-300/60 text-amber-200 text-xs sm:text-sm font-black shadow-xl">
            {tx({
              vi: '✨ Bấm vào đây hoặc nhấn phím Space để UFO xuất hiện!',
              en: '✨ Click here or press Space to summon the UFO!',
              zh: '✨ 点击此处或按空格键召唤 UFO！',
            })}
          </div>
        )}
      </div>

      {/* Bottom Action Controls */}
      <div className="w-full flex flex-wrap items-center justify-between gap-3 bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl px-4 py-3">
        <div className="text-xs font-bold text-white/90 flex items-center gap-2">
          <Sparkles className="w-4 h-4 text-amber-300 shrink-0" />
          <span>
            {tx({ vi: 'Đang có', en: 'Currently', zh: '街上现有' })}{' '}
            <strong>{activeStudents.length}</strong>{' '}
            {tx({
              vi: 'học sinh trên phố · Chọn',
              en: 'students on the street · Picking',
              zh: '名学生 · 每次抽取',
            })}{' '}
            <strong>{pickCount}</strong>{' '}
            {tx({ vi: 'bạn/lượt', en: 'per round', zh: '人' })}
            {plotTwistEnabled
              ? tx({
                  vi: ' · 🎭 Có Lật kèo bất ngờ!',
                  en: ' · 🎭 Surprise Plot Twist enabled!',
                  zh: ' · 🎭 已开启惊喜反转！',
                })
              : ''}
          </span>
        </div>

        <div className="flex items-center gap-2">
          <button
            type="button"
            disabled={
              activeStudents.length === 0 ||
              phase === 'SCANNING' ||
              phase === 'CAUGHT_FAKE' ||
              phase === 'TWIST_ROLL'
            }
            onClick={startRound}
            className="px-5 py-2.5 rounded-xl bg-gradient-to-r from-violet-500 via-fuchsia-500 to-rose-500 hover:from-violet-400 hover:to-rose-400 text-white font-black text-xs sm:text-sm shadow-lg flex items-center gap-1.5 disabled:opacity-40 transition active:scale-95"
          >
            <Play className="w-4 h-4 fill-current" />
            {phase === 'REVEALED'
              ? tx({ vi: 'Chơi lượt mới', en: 'Play Next Round', zh: '再来一局' })
              : tx({ vi: 'Bắt đầu gọi UFO', en: 'Summon UFO Now', zh: '立即召唤 UFO' })}
          </button>

          {phase !== 'IDLE' && (
            <button
              type="button"
              onClick={resetRound}
              className="px-3.5 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold flex items-center gap-1"
            >
              <RotateCcw className="w-3.5 h-3.5" />{' '}
              {tx({ vi: 'Đặt lại', en: 'Reset', zh: '重置' })}
            </button>
          )}
        </div>
      </div>
    </div>
  );
};

export default UfoAbductionGame;
