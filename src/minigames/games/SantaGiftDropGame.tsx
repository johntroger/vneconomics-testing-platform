import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { Gift, Music, RotateCcw, Sparkles, Volume2, VolumeX } from 'lucide-react';
import { playBalloonPop, playWinnerFanfare, unlockGameAudio } from '../../utils/gameAudio';
import { cryptoShuffle } from '../rosterStorage';
import { scalePaceMs, useMinigameStageSettings } from '../stageContext';
import type { MinigameProps, RosterStudent } from '../types';
import { useTranslation } from '../../i18n';

const CANVAS_W = 1280;
const CANVAS_H = 720;

const ASSET_URLS = {
  bg: '/assets/minigames/ong-gia-noel/bg.jpg',
  sleigh: '/assets/minigames/ong-gia-noel/santa-sleigh.png',
  houseRed: '/assets/minigames/ong-gia-noel/house-red.png',
  houseBlue: '/assets/minigames/ong-gia-noel/house-blue.png',
  housePink: '/assets/minigames/ong-gia-noel/house-pink.png',
  tree: '/assets/minigames/ong-gia-noel/tree.png',
  gift: '/assets/minigames/ong-gia-noel/gift.png',
} as const;

type AssetKey = keyof typeof ASSET_URLS;

interface Snowflake {
  x: number;
  y: number;
  r: number;
  vy: number;
  vx: number;
  alpha: number;
  phase: number;
}

interface SparkleParticle {
  x: number;
  y: number;
  vx: number;
  vy: number;
  size: number;
  life: number;
  maxLife: number;
  color: string;
}

interface FallingGift {
  id: number;
  x: number;
  y: number;
  targetX: number;
  targetY: number;
  startX: number;
  startY: number;
  progress: number;
  duration: number;
  rot: number;
  isVip: boolean;
  houseIdx: number;
  landed: boolean;
}

interface HouseSlot {
  student: RosterStudent;
  x: number;
  y: number;
  w: number;
  h: number;
  chimneyX: number;
  chimneyY: number;
  variant: 'houseRed' | 'houseBlue' | 'housePink';
  bounce: number;
  glow: number;
  won: boolean;
}

type Phase = 'IDLE' | 'DELIVERING' | 'REVEAL';

/**
 * Self-contained Web Audio synthesizer for "Jingle Bells" (glockenspiel melody + warm bass + sleigh bells)
 */
class JingleBellsSynth {
  private ctx: AudioContext | null = null;
  private masterGain: GainNode | null = null;
  private timer: number | null = null;
  private stepIdx = 0;
  private playing = false;
  private volume = 0.55;

  // Classic Jingle Bells Chorus: [midiNote (0 = rest), beats]
  private readonly melody: Array<[number, number, number]> = [
    // "Jingle bells, jingle bells, jingle all the way"
    [76, 1, 48], [76, 1, 0], [76, 2, 55],
    [76, 1, 48], [76, 1, 0], [76, 2, 55],
    [76, 1, 48], [79, 1, 0], [72, 1.5, 52], [74, 0.5, 0],
    [76, 4, 48],
    // "Oh what fun it is to ride in a one-horse open sleigh!"
    [77, 1, 53], [77, 1, 0], [77, 1.5, 57], [77, 0.5, 0],
    [77, 1, 48], [76, 1, 0], [76, 1, 55], [76, 0.5, 0], [76, 0.5, 0],
    [76, 1, 50], [74, 1, 0], [74, 1, 55], [76, 1, 0],
    [74, 2, 55], [79, 2, 55],
    // Repeat chorus ending with resolution
    [76, 1, 48], [76, 1, 0], [76, 2, 55],
    [76, 1, 48], [76, 1, 0], [76, 2, 55],
    [76, 1, 48], [79, 1, 0], [72, 1.5, 52], [74, 0.5, 0],
    [76, 4, 48],
    [77, 1, 53], [77, 1, 0], [77, 1.5, 57], [77, 0.5, 0],
    [77, 1, 48], [76, 1, 0], [76, 1, 55], [76, 0.5, 0], [76, 0.5, 0],
    [79, 1, 55], [79, 1, 0], [77, 1, 55], [74, 1, 0],
    [72, 4, 48],
  ];

  private midiToFreq(m: number): number {
    return 440 * Math.pow(2, (m - 69) / 12);
  }

  public setVolume(v: number): void {
    this.volume = Math.max(0, Math.min(1, v));
    if (this.masterGain && this.ctx) {
      this.masterGain.gain.setTargetAtTime(this.volume * 0.45, this.ctx.currentTime, 0.04);
    }
  }

  public start(vol: number): void {
    this.volume = Math.max(0, Math.min(1, vol));
    if (this.playing) {
      this.setVolume(vol);
      return;
    }
    try {
      const AudioCtx = window.AudioContext || (window as unknown as { webkitAudioContext: typeof AudioContext }).webkitAudioContext;
      if (!this.ctx) {
        this.ctx = new AudioCtx();
        this.masterGain = this.ctx.createGain();
        this.masterGain.gain.value = this.volume * 0.45;
        this.masterGain.connect(this.ctx.destination);
      }
      if (this.ctx.state === 'suspended') {
        void this.ctx.resume();
      }
      this.playing = true;
      this.stepIdx = 0;
      this.scheduleNext();
    } catch {
      // Ignore audio errors
    }
  }

  private playBellNote(freq: number, durSec: number): void {
    if (!this.ctx || !this.masterGain) return;
    const now = this.ctx.currentTime;
    const osc = this.ctx.createOscillator();
    const osc2 = this.ctx.createOscillator();
    const gain = this.ctx.createGain();

    osc.type = 'triangle';
    osc.frequency.setValueAtTime(freq, now);
    osc2.type = 'sine';
    osc2.frequency.setValueAtTime(freq * 2, now);

    const g2 = this.ctx.createGain();
    g2.gain.value = 0.18;

    gain.gain.setValueAtTime(0.001, now);
    gain.gain.linearRampToValueAtTime(0.45, now + 0.015);
    gain.gain.exponentialRampToValueAtTime(0.001, now + Math.max(0.18, durSec * 1.15));

    osc.connect(gain);
    osc2.connect(g2);
    g2.connect(gain);
    gain.connect(this.masterGain);

    osc.start(now);
    osc2.start(now);
    osc.stop(now + Math.max(0.22, durSec * 1.2));
    osc2.stop(now + Math.max(0.22, durSec * 1.2));
  }

  private playBass(freq: number, durSec: number): void {
    if (!this.ctx || !this.masterGain) return;
    const now = this.ctx.currentTime;
    const osc = this.ctx.createOscillator();
    const gain = this.ctx.createGain();
    osc.type = 'sine';
    osc.frequency.setValueAtTime(freq, now);
    gain.gain.setValueAtTime(0.001, now);
    gain.gain.linearRampToValueAtTime(0.26, now + 0.02);
    gain.gain.exponentialRampToValueAtTime(0.001, now + durSec * 1.1);
    osc.connect(gain);
    gain.connect(this.masterGain);
    osc.start(now);
    osc.stop(now + durSec * 1.15);
  }

  private playSleighJingle(): void {
    if (!this.ctx || !this.masterGain) return;
    const now = this.ctx.currentTime;
    const bufferSize = Math.floor(this.ctx.sampleRate * 0.06);
    const buffer = this.ctx.createBuffer(1, bufferSize, this.ctx.sampleRate);
    const data = buffer.getChannelData(0);
    for (let i = 0; i < bufferSize; i++) {
      data[i] = (Math.random() * 2 - 1) * Math.exp(-i / (bufferSize * 0.35));
    }
    const noise = this.ctx.createBufferSource();
    noise.buffer = buffer;

    const filter = this.ctx.createBiquadFilter();
    filter.type = 'bandpass';
    filter.frequency.value = 6800;
    filter.Q.value = 4.5;

    const gain = this.ctx.createGain();
    gain.gain.setValueAtTime(0.16, now);
    gain.gain.exponentialRampToValueAtTime(0.001, now + 0.06);

    noise.connect(filter);
    filter.connect(gain);
    gain.connect(this.masterGain);
    noise.start(now);
  }

  private scheduleNext(): void {
    if (!this.playing) return;
    const beatMs = 265; // Cheerful ~113 BPM
    const [note, beats, bass] = this.melody[this.stepIdx % this.melody.length];
    const durMs = beats * beatMs;

    if (note > 0) this.playBellNote(this.midiToFreq(note), (durMs / 1000) * 0.95);
    if (bass > 0) this.playBass(this.midiToFreq(bass), (durMs / 1000) * 1.2);
    this.playSleighJingle();

    this.stepIdx = (this.stepIdx + 1) % this.melody.length;
    this.timer = window.setTimeout(() => this.scheduleNext(), durMs);
  }

  public stop(): void {
    this.playing = false;
    if (this.timer !== null) {
      window.clearTimeout(this.timer);
      this.timer = null;
    }
  }

  public dispose(): void {
    this.stop();
    if (this.ctx) {
      void this.ctx.close().catch(() => {});
      this.ctx = null;
      this.masterGain = null;
    }
  }
}

function buildHouseSlots(students: RosterStudent[]): HouseSlot[] {
  const list = students.slice(0, 48);
  const n = list.length;
  if (n === 0) return [];

  // Choose neat balanced rows between the left & right Christmas trees
  let cols = Math.min(12, n);
  if (n <= 8) cols = n;
  else if (n <= 18) cols = Math.ceil(n / 2);
  else if (n <= 33) cols = Math.ceil(n / 3);
  else cols = Math.ceil(n / 4);

  const rows = Math.ceil(n / cols);
  const leftMargin = 128;
  const rightMargin = 128;
  const usableW = CANVAS_W - leftMargin - rightMargin;
  const topY = rows <= 2 ? 385 : rows === 3 ? 338 : 310;
  const bottomY = 672;
  const usableH = bottomY - topY;

  const cellW = usableW / Math.max(1, cols);
  const cellH = usableH / Math.max(1, rows);
  const houseW = Math.min(120, Math.max(66, cellW * 0.94));
  const houseH = Math.min(110, Math.max(62, Math.min(houseW * 0.92, cellH * 0.78)));

  const variants: Array<'houseRed' | 'houseBlue' | 'housePink'> = [
    'houseRed',
    'houseBlue',
    'housePink',
  ];

  const slots: HouseSlot[] = [];
  for (let i = 0; i < n; i++) {
    const r = Math.floor(i / cols);
    const c = i % cols;
    const rowItems = r === rows - 1 ? n - r * cols : cols;
    const rowOffsetX = ((cols - rowItems) * cellW) / 2;
    const cx = leftMargin + rowOffsetX + c * cellW + cellW / 2;
    const cy = topY + r * cellH + cellH * 0.56;

    slots.push({
      student: list[i],
      x: cx,
      y: cy,
      w: houseW,
      h: houseH,
      chimneyX: cx + houseW * 0.24,
      chimneyY: cy - houseH * 0.38,
      variant: variants[(i + r) % variants.length],
      bounce: 0,
      glow: 0,
      won: false,
    });
  }
  return slots;
}

export const SantaGiftDropGame: React.FC<MinigameProps> = ({
  students,
  muted,
  onPickStudent,
  onPickStudents,
}) => {
  const { tx } = useTranslation();
  const { paceMode, pickCount } = useMinigameStageSettings();
  const canvasRef = useRef<HTMLCanvasElement | null>(null);
  const imagesRef = useRef<Partial<Record<AssetKey, HTMLImageElement>>>({});
  const synthRef = useRef<JingleBellsSynth | null>(null);

  const [phase, setPhase] = useState<Phase>('IDLE');
  const [statusMsg, setStatusMsg] = useState<{ vi: string; en: string; zh: string }>({
    vi: '🎄 Cả xóm nhỏ đang háo hức chờ Ông già Noel...',
    en: '🎄 The little village is eagerly waiting for Santa...',
    zh: '🎄 小村里的大家正满怀期待地等待圣诞老人……',
  });
  const [musicEnabled, setMusicEnabled] = useState(true);
  const [musicVol, setMusicVol] = useState(0.55);
  const [roundWinners, setRoundWinners] = useState<RosterStudent[]>([]);

  const phaseRef = useRef<Phase>('IDLE');
  const housesRef = useRef<HouseSlot[]>([]);
  const giftsRef = useRef<FallingGift[]>([]);
  const sparklesRef = useRef<SparkleParticle[]>([]);
  const snowRef = useRef<Snowflake[]>([]);
  const santaRef = useRef({
    x: 220,
    y: 122,
    vx: 155,
    dir: 1 as 1 | -1,
    bobPhase: 0,
  });
  const timeoutsRef = useRef<number[]>([]);
  const giftIdRef = useRef(1);

  const activeStudents = useMemo(() => students.slice(0, 48), [students]);

  // Preload all 7 Chibi 2D Christmas assets
  useEffect(() => {
    (Object.keys(ASSET_URLS) as AssetKey[]).forEach((key) => {
      const img = new Image();
      img.src = ASSET_URLS[key];
      img.onload = () => {
        imagesRef.current[key] = img;
      };
    });
  }, []);

  // Initialize snowflakes once
  useEffect(() => {
    snowRef.current = Array.from({ length: 90 }, () => ({
      x: Math.random() * CANVAS_W,
      y: Math.random() * CANVAS_H,
      r: 1.5 + Math.random() * 3.2,
      vy: 26 + Math.random() * 44,
      vx: -14 + Math.random() * 28,
      alpha: 0.45 + Math.random() * 0.55,
      phase: Math.random() * Math.PI * 2,
    }));
  }, []);

  // Rebuild village layout when roster changes
  useEffect(() => {
    housesRef.current = buildHouseSlots(activeStudents);
    giftsRef.current = [];
    setRoundWinners([]);
    if (phaseRef.current !== 'DELIVERING') {
      phaseRef.current = 'IDLE';
      setPhase('IDLE');
      setStatusMsg({
        vi: `🎄 Xóm nhỏ có ${activeStudents.length} ngôi nhà đang chờ Ông già Noel...`,
        en: `🎄 ${activeStudents.length} houses in the village are waiting for Santa...`,
        zh: `🎄 村里有 ${activeStudents.length} 座小屋正在等待圣诞老人……`,
      });
    }
  }, [activeStudents]);

  // Setup & cleanup Jingle Bells synthesizer
  useEffect(() => {
    const synth = new JingleBellsSynth();
    synthRef.current = synth;
    return () => {
      timeoutsRef.current.forEach((id) => window.clearTimeout(id));
      synth.dispose();
    };
  }, []);

  // Sync Jingle Bells playback with muted & musicEnabled
  useEffect(() => {
    const synth = synthRef.current;
    if (!synth) return;
    if (muted || !musicEnabled) {
      synth.stop();
    } else if (phase === 'DELIVERING') {
      synth.start(musicVol);
    } else {
      synth.setVolume(musicVol);
    }
  }, [muted, musicEnabled, musicVol, phase]);

  const spawnBurst = useCallback((x: number, y: number, count: number, golden: boolean) => {
    const colors = golden
      ? ['#fde047', '#fbbf24', '#fffbeb', '#f97316', '#f43f5e']
      : ['#fef08a', '#bae6fd', '#ffffff', '#f9a8d4'];
    for (let i = 0; i < count; i++) {
      const ang = Math.random() * Math.PI * 2;
      const spd = (golden ? 70 : 35) + Math.random() * (golden ? 190 : 80);
      sparklesRef.current.push({
        x,
        y,
        vx: Math.cos(ang) * spd,
        vy: Math.sin(ang) * spd - (golden ? 65 : 25),
        size: (golden ? 4 : 2.5) + Math.random() * (golden ? 5 : 3),
        life: 0,
        maxLife: 0.65 + Math.random() * 0.55,
        color: colors[i % colors.length],
      });
    }
  }, []);

  const dropGiftToHouse = useCallback((houseIdx: number, isVip: boolean) => {
    const house = housesRef.current[houseIdx];
    if (!house) return;
    const s = santaRef.current;
    // Drop from Santa's sleigh belly toward the target chimney
    const startX = Math.max(120, Math.min(CANVAS_W - 120, isVip ? house.chimneyX + (s.dir * -90) : s.x));
    const startY = s.y + 28;
    giftsRef.current.push({
      id: giftIdRef.current++,
      x: startX,
      y: startY,
      startX,
      startY,
      targetX: house.chimneyX,
      targetY: house.chimneyY,
      progress: 0,
      duration: isVip ? 0.95 : 0.72,
      rot: (Math.random() - 0.5) * 0.5,
      isVip,
      houseIdx,
      landed: false,
    });
  }, []);

  const clearTimers = () => {
    timeoutsRef.current.forEach((id) => window.clearTimeout(id));
    timeoutsRef.current = [];
  };

  const handleStart = () => {
    if (activeStudents.length === 0 || phaseRef.current === 'DELIVERING') return;
    clearTimers();
    void unlockGameAudio();

    // Reset house winner highlights
    housesRef.current.forEach((h) => {
      h.won = false;
      h.glow = 0;
      h.bounce = 0;
    });
    giftsRef.current = [];
    setRoundWinners([]);

    phaseRef.current = 'DELIVERING';
    setPhase('DELIVERING');
    setStatusMsg({
      vi: '🎅 Ông già Noel đang phát quà cho cả xóm...',
      en: '🎅 Santa is delivering gifts across the village...',
      zh: '🎅 圣诞老人正在挨家挨户派送礼物……',
    });

    if (!muted && musicEnabled) {
      synthRef.current?.start(musicVol);
    }

    const totalPick = Math.max(1, Math.min(pickCount, housesRef.current.length));
    const shuffledIndices = cryptoShuffle(housesRef.current.map((_, idx) => idx));
    const winnerIndices = shuffledIndices.slice(0, totalPick);

    const totalDuration = scalePaceMs(6200, paceMode);
    const decoyCount = Math.min(14, Math.max(3, Math.round(totalDuration / 460)));

    // Schedule playful decoy gift drops across the village
    for (let i = 0; i < decoyCount; i++) {
      const delay = Math.round(((i + 0.4) / (decoyCount + 1.5)) * (totalDuration * 0.76));
      const tid = window.setTimeout(() => {
        if (phaseRef.current !== 'DELIVERING') return;
        const randIdx = Math.floor(Math.random() * housesRef.current.length);
        dropGiftToHouse(randIdx, false);
      }, delay);
      timeoutsRef.current.push(tid);
    }

    // Schedule VIP winning gift drops near the climax
    const climaxStart = Math.round(totalDuration * 0.78);
    const vipGap = totalPick > 1 ? Math.min(480, Math.round(1400 / totalPick)) : 0;

    const warnTid = window.setTimeout(() => {
      if (phaseRef.current !== 'DELIVERING') return;
      setStatusMsg(
        totalPick > 1
          ? {
              vi: `🎁 Phát hiện ${totalPick} hộp quà SIÊU TO đang rơi xuống ống khói...`,
              en: `🎁 Spotting ${totalPick} GIANT gift boxes dropping down the chimneys...`,
              zh: `🎁 发现 ${totalPick} 个超大礼盒正顺着烟囱降落……`,
            }
          : {
              vi: '🎁 Phát hiện hộp quà SIÊU TO đang rơi xuống ống khói...',
              en: '🎁 Spotting a GIANT gift box dropping down the chimney...',
              zh: '🎁 发现一个超大礼盒正顺着烟囱降落……',
            },
      );
    }, Math.max(200, climaxStart - 350));
    timeoutsRef.current.push(warnTid);

    winnerIndices.forEach((hIdx, order) => {
      const tid = window.setTimeout(() => {
        if (phaseRef.current !== 'DELIVERING') return;
        const house = housesRef.current[hIdx];
        if (house) {
          // Swoop Santa near the winning house
          santaRef.current.x = Math.max(180, Math.min(CANVAS_W - 180, house.x - 110));
          santaRef.current.dir = 1;
          santaRef.current.vx = 185;
        }
        dropGiftToHouse(hIdx, true);
      }, climaxStart + order * vipGap);
      timeoutsRef.current.push(tid);
    });

    // Reveal winners right after final VIP gift lands
    const revealDelay = climaxStart + (winnerIndices.length - 1) * vipGap + 1150;
    const endTid = window.setTimeout(() => {
      const picked = winnerIndices
        .map((idx) => housesRef.current[idx]?.student)
        .filter((s): s is RosterStudent => Boolean(s));

      phaseRef.current = 'REVEAL';
      setPhase('REVEAL');
      setRoundWinners(picked);
      setStatusMsg(
        picked.length > 1
          ? {
              vi: `🎉 Chúc mừng ${picked.length} bạn đã nhận quà Giáng Sinh!`,
              en: `🎉 Congrats to ${picked.length} students on receiving Christmas gifts!`,
              zh: `🎉 恭喜 ${picked.length} 位同学收到圣诞礼物！`,
            }
          : {
              vi: `🎉 Chúc mừng ${picked[0]?.name ?? ''} đã nhận quà Giáng Sinh!`,
              en: `🎉 Congrats to ${picked[0]?.name ?? ''} on receiving a Christmas gift!`,
              zh: `🎉 恭喜 ${picked[0]?.name ?? ''} 收到圣诞礼物！`,
            },
      );
      if (!muted) playWinnerFanfare();
      if (picked.length > 1 && onPickStudents) {
        onPickStudents(picked);
      } else if (picked[0]) {
        onPickStudent(picked[0]);
      }
    }, revealDelay);
    timeoutsRef.current.push(endTid);
  };

  // Main 60fps Canvas animation loop
  useEffect(() => {
    const canvas = canvasRef.current;
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let rafId = 0;
    let lastTs = performance.now();

    const drawPillTag = (text: string, cx: number, cy: number, won: boolean, maxWidth: number) => {
      ctx.save();
      ctx.font = won ? '900 13px system-ui, -apple-system, sans-serif' : '800 11.5px system-ui, -apple-system, sans-serif';
      let label = text;
      const parts = text.trim().split(/\s+/);
      if (ctx.measureText(label).width > maxWidth - 10 && parts.length >= 3) {
        label = parts.slice(-2).join(' ');
      }
      while (ctx.measureText(label).width > maxWidth - 10 && label.length > 4) {
        label = `${label.slice(0, -2)}…`;
      }

      const tw = ctx.measureText(label).width;
      const pw = Math.max(54, tw + 14);
      const ph = won ? 23 : 20;
      const rx = cx - pw / 2;
      const ry = cy - ph / 2;

      ctx.beginPath();
      ctx.roundRect(rx, ry, pw, ph, 10);
      ctx.fillStyle = won ? '#fef08a' : 'rgba(255, 255, 255, 0.94)';
      ctx.shadowColor = won ? 'rgba(250, 204, 21, 0.85)' : 'rgba(15, 23, 42, 0.35)';
      ctx.shadowBlur = won ? 14 : 6;
      ctx.fill();

      ctx.lineWidth = won ? 2 : 1;
      ctx.strokeStyle = won ? '#f59e0b' : 'rgba(148, 163, 184, 0.5)';
      ctx.stroke();

      ctx.shadowBlur = 0;
      ctx.fillStyle = won ? '#7c2d12' : '#0f172a';
      ctx.textAlign = 'center';
      ctx.textBaseline = 'middle';
      ctx.fillText(label, cx, cy + 0.5);
      ctx.restore();
    };

    const render = (now: number) => {
      const dt = Math.min(0.05, (now - lastTs) / 1000);
      lastTs = now;

      // 1. Background sky & snowy ground
      const bgImg = imagesRef.current.bg;
      if (bgImg) {
        ctx.drawImage(bgImg, 0, 0, CANVAS_W, CANVAS_H);
      } else {
        const grad = ctx.createLinearGradient(0, 0, 0, CANVAS_H);
        grad.addColorStop(0, '#08142c');
        grad.addColorStop(0.55, '#13315c');
        grad.addColorStop(1, '#dbeafe');
        ctx.fillStyle = grad;
        ctx.fillRect(0, 0, CANVAS_W, CANVAS_H);
      }

      // Subtle dark vignette at top for sky readability
      const topFade = ctx.createLinearGradient(0, 0, 0, 120);
      topFade.addColorStop(0, 'rgba(7, 15, 35, 0.42)');
      topFade.addColorStop(1, 'rgba(7, 15, 35, 0)');
      ctx.fillStyle = topFade;
      ctx.fillRect(0, 0, CANVAS_W, 120);

      // 2. Side Christmas Trees
      const treeImg = imagesRef.current.tree;
      if (treeImg) {
        const treeW = 128;
        const treeH = 148;
        ctx.drawImage(treeImg, 10, 395, treeW, treeH);
        ctx.drawImage(treeImg, CANVAS_W - treeW - 10, 395, treeW, treeH);
      }

      // 3. Update & draw Santa Sleigh flying across aurora sky
      const santa = santaRef.current;
      const speedMult = phaseRef.current === 'DELIVERING' ? 1.85 : 0.72;
      santa.bobPhase += dt * (phaseRef.current === 'DELIVERING' ? 4.2 : 2.1);
      santa.x += santa.vx * santa.dir * speedMult * dt;
      if (santa.x > CANVAS_W - 165) {
        santa.x = CANVAS_W - 165;
        santa.dir = -1;
      } else if (santa.x < 165) {
        santa.x = 165;
        santa.dir = 1;
      }
      const santaY = 124 + Math.sin(santa.bobPhase) * 14;
      santa.y = santaY;

      // Golden stardust trail behind sleigh
      if (Math.random() < (phaseRef.current === 'DELIVERING' ? 0.7 : 0.35)) {
        sparklesRef.current.push({
          x: santa.x - santa.dir * 95 + (Math.random() - 0.5) * 20,
          y: santaY + 20 + (Math.random() - 0.5) * 18,
          vx: -santa.dir * (25 + Math.random() * 35),
          vy: 10 + Math.random() * 20,
          size: 2.5 + Math.random() * 3.5,
          life: 0,
          maxLife: 0.75 + Math.random() * 0.4,
          color: Math.random() < 0.65 ? '#fde047' : '#fef9c3',
        });
      }

      const sleighImg = imagesRef.current.sleigh;
      if (sleighImg) {
        const sW = 290;
        const sH = (sleighImg.height / Math.max(1, sleighImg.width)) * sW;
        ctx.save();
        ctx.translate(santa.x, santaY);
        ctx.scale(santa.dir, 1);
        ctx.rotate(Math.sin(santa.bobPhase) * 0.045);
        ctx.shadowColor = 'rgba(253, 224, 71, 0.45)';
        ctx.shadowBlur = 18;
        ctx.drawImage(sleighImg, -sW / 2, -sH / 2, sW, sH);
        ctx.restore();
      }

      // 4. Draw Village Houses + Student Name Tags
      const houses = housesRef.current;
      for (let i = 0; i < houses.length; i++) {
        const h = houses[i];
        if (h.bounce > 0) h.bounce = Math.max(0, h.bounce - dt * 3.2);
        if (h.glow > 0 && !h.won) h.glow = Math.max(0, h.glow - dt * 1.4);

        const bounceY = Math.sin(h.bounce * Math.PI) * -10;
        const drawY = h.y + bounceY;

        ctx.save();
        if (h.won || h.glow > 0) {
          const pulse = h.won ? 0.75 + 0.25 * Math.sin(now * 0.008) : h.glow;
          ctx.shadowColor = h.won ? `rgba(250, 204, 21, ${pulse})` : 'rgba(254, 240, 138, 0.75)';
          ctx.shadowBlur = h.won ? 28 : 16;
        }

        const houseImg = imagesRef.current[h.variant];
        if (houseImg) {
          const scale = h.won ? 1.12 : 1;
          const dw = h.w * scale;
          const dh = h.h * scale;
          ctx.drawImage(houseImg, h.x - dw / 2, drawY - dh / 2, dw, dh);
        } else {
          ctx.fillStyle = h.won ? '#f59e0b' : '#b91c1c';
          ctx.fillRect(h.x - h.w / 2, drawY - h.h / 2, h.w, h.h);
        }
        ctx.restore();

        // Winner floating gift crown icon on roof
        if (h.won && imagesRef.current.gift) {
          const gBob = Math.sin(now * 0.007 + i) * 4;
          ctx.save();
          ctx.shadowColor = 'rgba(251, 191, 36, 0.9)';
          ctx.shadowBlur = 16;
          ctx.drawImage(imagesRef.current.gift, h.chimneyX - 18, drawY - h.h * 0.56 + gBob, 36, 36);
          ctx.restore();
        }

        // Crisp white pill name tag right above each house roof
        drawPillTag(h.student.name, h.x, drawY - h.h * 0.52 - 9, h.won, Math.max(82, h.w * 1.08));
      }

      // 5. Update & draw Falling Gifts
      const giftImg = imagesRef.current.gift;
      for (let i = giftsRef.current.length - 1; i >= 0; i--) {
        const g = giftsRef.current[i];
        g.progress = Math.min(1, g.progress + dt / g.duration);
        const t = g.progress;
        // Parabolic drop into chimney
        g.x = g.startX + (g.targetX - g.startX) * t;
        const arc = Math.sin(t * Math.PI) * -45;
        g.y = g.startY + (g.targetY - g.startY) * (t * t) + arc;
        g.rot += dt * (g.isVip ? 3.2 : 4.5);

        if (giftImg) {
          const size = g.isVip ? 54 : 30;
          ctx.save();
          ctx.translate(g.x, g.y);
          ctx.rotate(g.rot);
          if (g.isVip) {
            ctx.shadowColor = 'rgba(250, 204, 21, 0.95)';
            ctx.shadowBlur = 24;
          }
          ctx.drawImage(giftImg, -size / 2, -size / 2, size, size);
          ctx.restore();
        }

        if (g.progress >= 1 && !g.landed) {
          g.landed = true;
          const targetHouse = housesRef.current[g.houseIdx];
          if (targetHouse) {
            targetHouse.bounce = 1;
            targetHouse.glow = 1;
            if (g.isVip) {
              targetHouse.won = true;
              if (!muted) playBalloonPop();
              spawnBurst(targetHouse.chimneyX, targetHouse.chimneyY, 34, true);
            } else {
              spawnBurst(targetHouse.chimneyX, targetHouse.chimneyY, 8, false);
            }
          }
          giftsRef.current.splice(i, 1);
        }
      }

      // 6. Sparkle Particles
      for (let i = sparklesRef.current.length - 1; i >= 0; i--) {
        const p = sparklesRef.current[i];
        p.life += dt;
        if (p.life >= p.maxLife) {
          sparklesRef.current.splice(i, 1);
          continue;
        }
        p.x += p.vx * dt;
        p.y += p.vy * dt;
        p.vy += 120 * dt;
        const alpha = 1 - p.life / p.maxLife;
        ctx.save();
        ctx.globalAlpha = alpha;
        ctx.fillStyle = p.color;
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.size * (0.4 + 0.6 * alpha), 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();
      }

      // 7. Gentle Snowfall Overlay
      for (const f of snowRef.current) {
        f.y += f.vy * dt;
        f.x += (f.vx + Math.sin(now * 0.0012 + f.phase) * 16) * dt;
        if (f.y > CANVAS_H + 8) {
          f.y = -8;
          f.x = Math.random() * CANVAS_W;
        }
        if (f.x < -8) f.x = CANVAS_W + 8;
        if (f.x > CANVAS_W + 8) f.x = -8;

        ctx.fillStyle = `rgba(255, 255, 255, ${f.alpha})`;
        ctx.beginPath();
        ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
        ctx.fill();
      }

      rafId = requestAnimationFrame(render);
    };

    rafId = requestAnimationFrame(render);
    return () => cancelAnimationFrame(rafId);
  }, [muted, spawnBurst]);

  return (
    <div className="flex-1 flex flex-col items-center justify-center gap-3 p-3 sm:p-4 max-w-6xl w-full mx-auto">
      {/* Main 16:9 Christmas Village Canvas Stage */}
      <div className="relative w-full aspect-[16/9] rounded-3xl overflow-hidden border-2 border-sky-300/35 shadow-[0_24px_65px_rgba(0,0,0,0.65)] bg-slate-950">
        <canvas
          ref={canvasRef}
          width={CANVAS_W}
          height={CANVAS_H}
          className="w-full h-full block"
        />

        {/* Top-left floating status pill (matching reference UI) */}
        <div className="absolute top-3 left-3 sm:top-4 sm:left-4 z-20 px-4 py-2 rounded-full bg-slate-950/75 backdrop-blur-md border border-white/20 text-white text-xs sm:text-sm font-extrabold shadow-lg flex items-center gap-2">
          <span className="inline-block w-2 h-2 rounded-full bg-emerald-400 animate-pulse" />
          <span>{tx(statusMsg)}</span>
        </div>

        {/* Bottom-center audio & music pill bar */}
        <div className="absolute bottom-3 left-1/2 -translate-x-1/2 z-20 px-4 py-1.5 rounded-full bg-slate-950/75 backdrop-blur-md border border-white/20 text-white flex items-center gap-3 shadow-lg">
          <button
            type="button"
            onClick={() => {
              const next = !musicEnabled;
              setMusicEnabled(next);
              if (next && !muted) {
                void unlockGameAudio();
                synthRef.current?.start(musicVol);
              } else {
                synthRef.current?.stop();
              }
            }}
            className="flex items-center gap-1.5 text-xs font-extrabold text-amber-200 hover:text-amber-100"
            title={tx({
              vi: 'Bật / Tắt nhạc nền Jingle Bells',
              en: 'Toggle Jingle Bells background music',
              zh: '开启 / 关闭 Jingle Bells 背景音乐',
            })}
          >
            {musicEnabled && !muted ? (
              <Volume2 className="w-4 h-4 text-emerald-400" />
            ) : (
              <VolumeX className="w-4 h-4 text-rose-400" />
            )}
            <Music className="w-3.5 h-3.5" />
            <span className="hidden sm:inline">Jingle Bells</span>
          </button>
          <input
            type="range"
            min={0}
            max={1}
            step={0.05}
            value={musicVol}
            onChange={(e) => setMusicVol(Number(e.target.value))}
            aria-label={tx({
              vi: 'Âm lượng nhạc Jingle Bells',
              en: 'Jingle Bells music volume',
              zh: 'Jingle Bells 音乐音量',
            })}
            className="w-24 sm:w-28 accent-emerald-400 cursor-pointer"
          />
        </div>
      </div>

      {/* Action Controls Bar below stage */}
      <div className="w-full flex flex-wrap items-center justify-between gap-3 bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl px-4 py-3">
        <div className="text-xs sm:text-sm font-bold text-white/90 flex items-center gap-2 flex-wrap">
          <Gift className="w-4 h-4 text-rose-400 shrink-0" />
          {roundWinners.length > 0 ? (
            <span>
              {tx({ vi: 'Trúng quà:', en: 'Gift Winners:', zh: '获奖名单：' })}{' '}
              <strong className="text-amber-300">
                {roundWinners.map((w) => w.name).join(' • ')}
              </strong>
            </span>
          ) : (
            <span>
              {tx({
                vi: 'Đang sẵn sàng phát quà cho',
                en: 'Ready to deliver gifts to',
                zh: '准备为',
              })}{' '}
              <strong>{activeStudents.length}</strong>{' '}
              {tx({ vi: 'ngôi nhà (chọn', en: 'houses (picking', zh: '座小屋派礼（抽取' })}{' '}
              <strong className="text-amber-300">{pickCount}</strong>{' '}
              {tx({ vi: 'bạn lên bảng)', en: 'students)', zh: '位学生）' })}
            </span>
          )}
        </div>

        <div className="flex items-center gap-2">
          {phase === 'REVEAL' && (
            <button
              type="button"
              onClick={handleStart}
              className="px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold text-xs flex items-center gap-1.5"
            >
              <RotateCcw className="w-3.5 h-3.5" />{' '}
              {tx({ vi: 'Phát lượt tiếp', en: 'Next Delivery', zh: '继续下一轮' })}
            </button>
          )}
          <button
            type="button"
            disabled={phase === 'DELIVERING' || activeStudents.length === 0}
            onClick={handleStart}
            className="px-7 py-2.5 rounded-xl bg-gradient-to-r from-rose-500 via-red-500 to-amber-500 hover:from-rose-400 hover:to-amber-400 text-white font-black text-sm sm:text-base shadow-xl shadow-rose-500/30 flex items-center gap-2 transition active:scale-95 disabled:opacity-45"
          >
            <Sparkles className="w-4 h-4" />
            {phase === 'DELIVERING'
              ? tx({
                  vi: 'Ông già Noel đang phát quà...',
                  en: 'Santa is delivering gifts...',
                  zh: '圣诞老人正在派送礼物...',
                })
              : tx({
                  vi: 'PHÁT QUÀ GIÁNG SINH!',
                  en: 'DROP CHRISTMAS GIFTS!',
                  zh: '派送圣诞礼物！',
                })}
          </button>
        </div>
      </div>
    </div>
  );
};

export default SantaGiftDropGame;
