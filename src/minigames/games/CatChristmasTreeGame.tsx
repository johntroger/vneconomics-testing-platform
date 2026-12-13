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
  bg: '/assets/minigames/meo-quay-cay-thong/bg.jpg',
  tree: '/assets/minigames/meo-quay-cay-thong/tree.png',
  basket: '/assets/minigames/meo-quay-cay-thong/basket.png',
  catWhite: '/assets/minigames/meo-quay-cay-thong/cat-white.png',
  catOrange: '/assets/minigames/meo-quay-cay-thong/cat-orange.png',
  ornBauble: '/assets/minigames/meo-quay-cay-thong/orn-bauble.png',
  ornGinger: '/assets/minigames/meo-quay-cay-thong/orn-gingerbread.png',
  ornGift: '/assets/minigames/meo-quay-cay-thong/orn-gift.png',
} as const;

type AssetKey = keyof typeof ASSET_URLS;

const FUNNY_QUOTES_I18N = [
  { vi: 'Ối! Đừng làm rơi em!', en: "Whoa! Don't drop me!", zh: '哎呀！别把我摇掉啦！' },
  { vi: 'Cứu tui với mấy bạn ơi!', en: 'Help me guys!!', zh: '同学们救救我！！' },
  { vi: 'Mèo ơi tha cho em!', en: 'Kitty please spare me!', zh: '猫咪放过我吧！' },
  { vi: 'Em bám chắc lắm đó!', en: "I'm holding on tight!", zh: '我抓得很紧呢！' },
  { vi: 'Á á á rung quá trời!', en: 'Ahh shaking so hard!', zh: '啊啊啊晃得好厉害！' },
  { vi: 'Đừng khều tui mà!', en: "Don't paw at me!", zh: '别扒拉我呀！' },
];

interface OrnamentSlot {
  student: RosterStudent;
  /** Offset relative to tree pivot (bottom-center of trunk) */
  relX: number;
  relY: number;
  kind: 'ornBauble' | 'ornGinger' | 'ornGift' | 'blueBauble' | 'snowflake';
  swayPhase: number;
  state: 'HANGING' | 'FALLING' | 'IN_BASKET';
  fallProgress: number;
  startX: number;
  startY: number;
  basketSlotIdx: number;
  speechText: string;
  speechTimer: number;
}

interface LeafParticle {
  x: number;
  y: number;
  vx: number;
  vy: number;
  rot: number;
  vRot: number;
  life: number;
  maxLife: number;
  color: string;
  size: number;
}

interface ComicPopup {
  text: string;
  x: number;
  y: number;
  life: number;
  maxLife: number;
}

type Phase = 'IDLE' | 'SHAKING' | 'REVEAL';

/**
 * Web Audio synthesizer for "We Wish You a Merry Christmas" + funny cat thump/meow SFX
 */
class MerryChristmasSynth {
  private ctx: AudioContext | null = null;
  private masterGain: GainNode | null = null;
  private timer: number | null = null;
  private stepIdx = 0;
  private playing = false;
  private volume = 0.52;

  // Classic "We Wish You a Merry Christmas" in G major (3/4 waltz): [midi, beats, bassMidi]
  private readonly melody: Array<[number, number, number]> = [
    [62, 1, 0],
    [67, 1, 55], [67, 0.5, 0], [69, 0.5, 0], [67, 0.5, 0], [66, 0.5, 0],
    [64, 1, 48], [64, 1, 0], [64, 1, 0],
    [69, 1, 50], [69, 0.5, 0], [71, 0.5, 0], [69, 0.5, 0], [67, 0.5, 0],
    [66, 1, 50], [62, 1, 0], [62, 1, 0],
    [71, 1, 52], [71, 0.5, 0], [72, 0.5, 0], [71, 0.5, 0], [69, 0.5, 0],
    [67, 1, 48], [64, 1, 0], [62, 0.5, 0], [62, 0.5, 0],
    [64, 1, 50], [69, 1, 0], [66, 1, 50],
    [67, 2, 55], [62, 1, 0],
    // Good tidings we bring...
    [67, 1, 55], [67, 1, 0], [67, 1, 0],
    [66, 2, 50], [66, 1, 0],
    [67, 1, 52], [66, 1, 0], [64, 1, 0],
    [62, 2, 50], [69, 1, 0],
    [71, 1, 55], [69, 1, 0], [67, 1, 0],
    [74, 1, 50], [62, 1, 0], [62, 0.5, 0], [62, 0.5, 0],
    [64, 1, 48], [69, 1, 50], [66, 1, 50],
    [67, 3, 55],
  ];

  private ensureCtx(): AudioContext | null {
    try {
      const AudioCtx = window.AudioContext || (window as unknown as { webkitAudioContext: typeof AudioContext }).webkitAudioContext;
      if (!this.ctx) {
        this.ctx = new AudioCtx();
        this.masterGain = this.ctx.createGain();
        this.masterGain.gain.value = this.volume * 0.42;
        this.masterGain.connect(this.ctx.destination);
      }
      if (this.ctx.state === 'suspended') {
        void this.ctx.resume();
      }
      return this.ctx;
    } catch {
      return null;
    }
  }

  private midiToFreq(m: number): number {
    return 440 * Math.pow(2, (m - 69) / 12);
  }

  public setVolume(v: number): void {
    this.volume = Math.max(0, Math.min(1, v));
    if (this.masterGain && this.ctx) {
      this.masterGain.gain.setTargetAtTime(this.volume * 0.42, this.ctx.currentTime, 0.04);
    }
  }

  public start(vol: number): void {
    this.volume = Math.max(0, Math.min(1, vol));
    if (this.playing) {
      this.setVolume(vol);
      return;
    }
    if (!this.ensureCtx()) return;
    this.playing = true;
    this.stepIdx = 0;
    this.scheduleNext();
  }

  public playThumpAndShake(): void {
    const ctx = this.ensureCtx();
    if (!ctx || !this.masterGain) return;
    const now = ctx.currentTime;
    // Cartoon bass thump ("BỐP!")
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    osc.type = 'sine';
    osc.frequency.setValueAtTime(160, now);
    osc.frequency.exponentialRampToValueAtTime(48, now + 0.16);
    gain.gain.setValueAtTime(0.65, now);
    gain.gain.exponentialRampToValueAtTime(0.001, now + 0.18);
    osc.connect(gain);
    gain.connect(this.masterGain);
    osc.start(now);
    osc.stop(now + 0.19);

    // Rustling pine needles
    const len = Math.floor(ctx.sampleRate * 0.24);
    const buf = ctx.createBuffer(1, len, ctx.sampleRate);
    const ch = buf.getChannelData(0);
    for (let i = 0; i < len; i++) {
      ch[i] = (Math.random() * 2 - 1) * Math.exp(-i / (len * 0.45));
    }
    const src = ctx.createBufferSource();
    src.buffer = buf;
    const filt = ctx.createBiquadFilter();
    filt.type = 'bandpass';
    filt.frequency.value = 2600;
    const ng = ctx.createGain();
    ng.gain.setValueAtTime(0.28, now + 0.02);
    ng.gain.exponentialRampToValueAtTime(0.001, now + 0.26);
    src.connect(filt);
    filt.connect(ng);
    ng.connect(this.masterGain);
    src.start(now + 0.02);
  }

  public playCuteMeow(): void {
    const ctx = this.ensureCtx();
    if (!ctx || !this.masterGain) return;
    const now = ctx.currentTime;
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    osc.type = 'triangle';
    osc.frequency.setValueAtTime(580, now);
    osc.frequency.exponentialRampToValueAtTime(860, now + 0.09);
    osc.frequency.exponentialRampToValueAtTime(510, now + 0.24);
    gain.gain.setValueAtTime(0.001, now);
    gain.gain.linearRampToValueAtTime(0.32, now + 0.04);
    gain.gain.exponentialRampToValueAtTime(0.001, now + 0.25);
    osc.connect(gain);
    gain.connect(this.masterGain);
    osc.start(now);
    osc.stop(now + 0.26);
  }

  private playNote(freq: number, durSec: number): void {
    if (!this.ctx || !this.masterGain) return;
    const now = this.ctx.currentTime;
    const osc = this.ctx.createOscillator();
    const gain = this.ctx.createGain();
    osc.type = 'triangle';
    osc.frequency.setValueAtTime(freq, now);
    gain.gain.setValueAtTime(0.001, now);
    gain.gain.linearRampToValueAtTime(0.4, now + 0.015);
    gain.gain.exponentialRampToValueAtTime(0.001, now + Math.max(0.18, durSec * 1.1));
    osc.connect(gain);
    gain.connect(this.masterGain);
    osc.start(now);
    osc.stop(now + Math.max(0.2, durSec * 1.15));
  }

  private playBass(freq: number, durSec: number): void {
    if (!this.ctx || !this.masterGain) return;
    const now = this.ctx.currentTime;
    const osc = this.ctx.createOscillator();
    const gain = this.ctx.createGain();
    osc.type = 'sine';
    osc.frequency.setValueAtTime(freq, now);
    gain.gain.setValueAtTime(0.001, now);
    gain.gain.linearRampToValueAtTime(0.22, now + 0.02);
    gain.gain.exponentialRampToValueAtTime(0.001, now + durSec * 1.1);
    osc.connect(gain);
    gain.connect(this.masterGain);
    osc.start(now);
    osc.stop(now + durSec * 1.15);
  }

  private scheduleNext(): void {
    if (!this.playing) return;
    const beatMs = 310;
    const [note, beats, bass] = this.melody[this.stepIdx % this.melody.length];
    const durMs = beats * beatMs;
    if (note > 0) this.playNote(this.midiToFreq(note), (durMs / 1000) * 0.95);
    if (bass > 0) this.playBass(this.midiToFreq(bass), (durMs / 1000) * 1.25);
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

const TREE_PIVOT_X = 645;
const TREE_PIVOT_Y = 635;
const BASKET_X = 1135;
const BASKET_Y = 585;

function shortStudentLabel(name: string): string {
  const parts = name.trim().split(/\s+/);
  if (parts.length <= 1) return name.slice(0, 10);
  const first = parts[parts.length - 1];
  const initial = parts[parts.length - 2]?.[0]?.toUpperCase() ?? '';
  return initial ? `${initial}.${first}` : first;
}

function buildOrnamentSlots(students: RosterStudent[]): OrnamentSlot[] {
  const list = students.slice(0, 42);
  const n = list.length;
  if (n === 0) return [];

  // Distribute ornaments cleanly inside the triangular pine canopy (relative to TREE_PIVOT_X, TREE_PIVOT_Y)
  // Canopy goes from relY = -435 (near top) to relY = -125 (lower skirt), widening linearly
  const rows = n <= 10 ? 3 : n <= 20 ? 4 : n <= 32 ? 5 : 6;
  const weights = Array.from({ length: rows }, (_, r) => r + 2);
  const totalW = weights.reduce((a, b) => a + b, 0);

  const rowCounts: number[] = [];
  let assigned = 0;
  for (let r = 0; r < rows; r++) {
    const cnt = r === rows - 1 ? n - assigned : Math.max(1, Math.round((n * weights[r]) / totalW));
    rowCounts.push(Math.min(cnt, n - assigned));
    assigned += rowCounts[r];
  }

  const kinds: OrnamentSlot['kind'][] = [
    'ornBauble',
    'ornGinger',
    'ornGift',
    'blueBauble',
    'snowflake',
  ];

  const slots: OrnamentSlot[] = [];
  let idx = 0;
  for (let r = 0; r < rows; r++) {
    const cnt = rowCounts[r];
    if (cnt <= 0) continue;
    const tRow = r / (rows - 1);
    const relY = -418 + tRow * 290;
    const halfSpan = 56 + tRow * 165;
    for (let c = 0; c < cnt && idx < n; c++) {
      const tCol = cnt === 1 ? 0.5 : c / (cnt - 1);
      const relX = -halfSpan + tCol * (halfSpan * 2);
      const jitterY = ((idx % 3) - 1) * 7;
      slots.push({
        student: list[idx],
        relX,
        relY: relY + jitterY,
        kind: kinds[idx % kinds.length],
        swayPhase: Math.random() * Math.PI * 2,
        state: 'HANGING',
        fallProgress: 0,
        startX: TREE_PIVOT_X + relX,
        startY: TREE_PIVOT_Y + relY + jitterY,
        basketSlotIdx: 0,
        speechText: '',
        speechTimer: 0,
      });
      idx++;
    }
  }
  return slots;
}

export const CatChristmasTreeGame: React.FC<MinigameProps> = ({
  students,
  muted,
  onPickStudent,
  onPickStudents,
}) => {
  const { tx } = useTranslation();
  const { paceMode, pickCount } = useMinigameStageSettings();
  const canvasRef = useRef<HTMLCanvasElement | null>(null);
  const imagesRef = useRef<Partial<Record<AssetKey, HTMLImageElement>>>({});
  const synthRef = useRef<MerryChristmasSynth | null>(null);

  const [phase, setPhase] = useState<Phase>('IDLE');
  const [statusMsg, setStatusMsg] = useState<{ vi: string; en: string; zh: string }>({
    vi: '🐱 Hai chú mèo đang rình cây thông Noel...',
    en: '🐱 Two mischievous cats are eyeing the Christmas tree...',
    zh: '🐱 两只小猫正盯着圣诞树准备捣蛋……',
  });
  const [caughtCount, setCaughtCount] = useState(0);
  const [targetCount, setTargetCount] = useState(pickCount);
  const [musicEnabled, setMusicEnabled] = useState(true);
  const [musicVol, setMusicVol] = useState(0.52);
  const [roundWinners, setRoundWinners] = useState<RosterStudent[]>([]);

  const phaseRef = useRef<Phase>('IDLE');
  const ornamentsRef = useRef<OrnamentSlot[]>([]);
  const leavesRef = useRef<LeafParticle[]>([]);
  const popupsRef = useRef<ComicPopup[]>([]);
  const treeShakeRef = useRef({ amp: 0, angle: 0, phase: 0 });
  const whiteCatRef = useRef({ x: 520, chargeOffset: 0, charging: false });
  const orangeCatRef = useRef({ swatting: 0 });
  const basketBounceRef = useRef(0);
  const timeoutsRef = useRef<number[]>([]);

  const activeStudents = useMemo(() => students.slice(0, 42), [students]);

  // Preload 8 Chibi 2D assets
  useEffect(() => {
    (Object.keys(ASSET_URLS) as AssetKey[]).forEach((key) => {
      const img = new Image();
      img.src = ASSET_URLS[key];
      img.onload = () => {
        imagesRef.current[key] = img;
      };
    });
  }, []);

  useEffect(() => {
    ornamentsRef.current = buildOrnamentSlots(activeStudents);
    leavesRef.current = [];
    popupsRef.current = [];
    setRoundWinners([]);
    setCaughtCount(0);
    setTargetCount(Math.max(1, Math.min(pickCount, activeStudents.length || 1)));
    if (phaseRef.current !== 'SHAKING') {
      phaseRef.current = 'IDLE';
      setPhase('IDLE');
      setStatusMsg({
        vi: `🐱 Cây thông đang treo ${activeStudents.length} bạn — bấm để Mèo quậy!`,
        en: `🐱 ${activeStudents.length} students hanging on the tree — click to unleash the cats!`,
        zh: `🐱 树上挂着 ${activeStudents.length} 位同学 — 点击让小猫摇树！`,
      });
    }
  }, [activeStudents, pickCount]);

  useEffect(() => {
    const synth = new MerryChristmasSynth();
    synthRef.current = synth;
    return () => {
      timeoutsRef.current.forEach((id) => window.clearTimeout(id));
      synth.dispose();
    };
  }, []);

  useEffect(() => {
    const synth = synthRef.current;
    if (!synth) return;
    if (muted || !musicEnabled) {
      synth.stop();
    } else if (phase === 'SHAKING') {
      synth.start(musicVol);
    } else {
      synth.setVolume(musicVol);
    }
  }, [muted, musicEnabled, musicVol, phase]);

  const spawnPineLeaves = useCallback((count: number) => {
    const colors = ['#15803d', '#166534', '#22c55e', '#fde047', '#ffffff'];
    for (let i = 0; i < count; i++) {
      leavesRef.current.push({
        x: TREE_PIVOT_X + (Math.random() - 0.5) * 320,
        y: TREE_PIVOT_Y - 160 - Math.random() * 270,
        vx: (Math.random() - 0.5) * 160,
        vy: -50 - Math.random() * 90,
        rot: Math.random() * Math.PI * 2,
        vRot: (Math.random() - 0.5) * 8,
        life: 0,
        maxLife: 1.0 + Math.random() * 0.6,
        color: colors[i % colors.length],
        size: 5 + Math.random() * 6,
      });
    }
  }, []);

  const triggerShakeHit = useCallback(
    (isOrangeCat: boolean, dropOrnamentIdx: number | null, basketIdx: number) => {
      // Animate cat charge or swat
      if (isOrangeCat) {
        orangeCatRef.current.swatting = 1;
        setStatusMsg({
          vi: '🧡 Mèo cam trên ngọn đang vơ chân khều đồ trang trí!',
          en: '🧡 The orange tabby at the top is batting ornaments off!',
          zh: '🧡 树顶的橘猫正在伸爪扒拉树上的挂饰！',
        });
        if (!muted) synthRef.current?.playCuteMeow();
      } else {
        whiteCatRef.current.charging = true;
        whiteCatRef.current.chargeOffset = 1;
        setStatusMsg({
          vi: '🐱 Mèo trắng húc gốc, lắc cây thông!',
          en: '🐱 White kitty rams the trunk, shaking the tree!',
          zh: '🐱 白猫猛撞树干，整棵树都在摇晃！',
        });
        if (!muted) synthRef.current?.playThumpAndShake();
      }

      treeShakeRef.current.amp = isOrangeCat ? 0.085 : 0.13;
      spawnPineLeaves(isOrangeCat ? 10 : 18);

      popupsRef.current.push({
        text: isOrangeCat
          ? tx({ vi: 'KHỀU!', en: 'SWAT!', zh: '扒拉！' })
          : tx({ vi: 'RUNG!', en: 'SHAKE!', zh: '晃动！' }),
        x: TREE_PIVOT_X + (isOrangeCat ? 95 : 115),
        y: TREE_PIVOT_Y - (isOrangeCat ? 395 : 355),
        life: 0,
        maxLife: 0.9,
      });

      // Make 1-2 random hanging ornaments shout funny panicked quotes
      const hanging = ornamentsRef.current.filter((o) => o.state === 'HANGING');
      if (hanging.length > 0) {
        const speaker = hanging[Math.floor(Math.random() * hanging.length)];
        speaker.speechText = tx(
          FUNNY_QUOTES_I18N[Math.floor(Math.random() * FUNNY_QUOTES_I18N.length)],
        );
        speaker.speechTimer = 1.65;
      }

      // Drop target ornament into the wicker basket!
      if (dropOrnamentIdx !== null) {
        const target = ornamentsRef.current[dropOrnamentIdx];
        if (target && target.state === 'HANGING') {
          target.state = 'FALLING';
          target.fallProgress = 0;
          target.startX = TREE_PIVOT_X + target.relX;
          target.startY = TREE_PIVOT_Y + target.relY;
          target.basketSlotIdx = basketIdx;
          target.speechText = tx({
            vi: 'Á! Rơi rồi!!',
            en: 'Whoa! Falling!!',
            zh: '哎呀！掉下去啦！！',
          });
          target.speechTimer = 0.9;
        }
      }
    },
    [muted, spawnPineLeaves, tx],
  );

  const handleStart = () => {
    if (activeStudents.length === 0 || phaseRef.current === 'SHAKING') return;
    timeoutsRef.current.forEach((id) => window.clearTimeout(id));
    timeoutsRef.current = [];
    void unlockGameAudio();

    // Reset all ornaments back onto the tree
    ornamentsRef.current = buildOrnamentSlots(activeStudents);
    setRoundWinners([]);
    setCaughtCount(0);

    const totalPick = Math.max(1, Math.min(pickCount, ornamentsRef.current.length));
    setTargetCount(totalPick);

    phaseRef.current = 'SHAKING';
    setPhase('SHAKING');
    setStatusMsg({
      vi: '🐱 Mèo trắng đang lấy đà húc gốc cây thông!',
      en: '🐱 White kitty is winding up to bump the Christmas tree!',
      zh: '🐱 白猫正在助跑冲撞圣诞树！',
    });

    if (!muted && musicEnabled) {
      synthRef.current?.start(musicVol);
    }

    const shuffled = cryptoShuffle(ornamentsRef.current.map((_, i) => i));
    const winnerIndices = shuffled.slice(0, totalPick);

    const hitInterval = scalePaceMs(1250, paceMode);
    // 2 suspense tease shakes first, then 1 drop per winner
    const teaseCount = 2;
    let timeMs = 350;

    for (let t = 0; t < teaseCount; t++) {
      const tid = window.setTimeout(() => {
        if (phaseRef.current !== 'SHAKING') return;
        triggerShakeHit(t % 2 === 1, null, 0);
      }, timeMs);
      timeoutsRef.current.push(tid);
      timeMs += hitInterval;
    }

    winnerIndices.forEach((ornIdx, order) => {
      const tid = window.setTimeout(() => {
        if (phaseRef.current !== 'SHAKING') return;
        triggerShakeHit(order % 2 === 1, ornIdx, order);
      }, timeMs);
      timeoutsRef.current.push(tid);
      timeMs += hitInterval;
    });

    const endTid = window.setTimeout(() => {
      const picked = winnerIndices
        .map((idx) => ornamentsRef.current[idx]?.student)
        .filter((s): s is RosterStudent => Boolean(s));
      phaseRef.current = 'REVEAL';
      setPhase('REVEAL');
      setRoundWinners(picked);
      setStatusMsg(
        picked.length > 1
          ? {
              vi: `🎉 Giỏ quà đã hứng đủ ${picked.length} bạn lên bảng!`,
              en: `🎉 The gift basket caught ${picked.length} students!`,
              zh: `🎉 礼物篮接住了 ${picked.length} 位同学上台！`,
            }
          : {
              vi: `🎉 Giỏ quà đã hứng trúng ${picked[0]?.name ?? ''}!`,
              en: `🎉 The gift basket caught ${picked[0]?.name ?? ''}!`,
              zh: `🎉 礼物篮正好接住了 ${picked[0]?.name ?? ''}！`,
            },
      );
      if (!muted) playWinnerFanfare();
      if (picked.length > 1 && onPickStudents) {
        onPickStudents(picked);
      } else if (picked[0]) {
        onPickStudent(picked[0]);
      }
    }, timeMs + 450);
    timeoutsRef.current.push(endTid);
  };

  // Main 60fps Canvas loop
  useEffect(() => {
    const canvas = canvasRef.current;
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let rafId = 0;
    let lastTs = performance.now();

    const drawOrnamentVisual = (
      kind: OrnamentSlot['kind'],
      x: number,
      y: number,
      size: number,
      label: string,
    ) => {
      ctx.save();
      const img =
        kind === 'ornBauble'
          ? imagesRef.current.ornBauble
          : kind === 'ornGinger'
            ? imagesRef.current.ornGinger
            : kind === 'ornGift'
              ? imagesRef.current.ornGift
              : null;

      if (img) {
        ctx.drawImage(img, x - size / 2, y - size / 2, size, size);
      } else if (kind === 'blueBauble') {
        const g = ctx.createRadialGradient(x - 4, y - 4, 2, x, y, size * 0.45);
        g.addColorStop(0, '#bae6fd');
        g.addColorStop(0.6, '#38bdf8');
        g.addColorStop(1, '#0369a1');
        ctx.fillStyle = g;
        ctx.beginPath();
        ctx.arc(x, y, size * 0.42, 0, Math.PI * 2);
        ctx.fill();
        ctx.lineWidth = 2;
        ctx.strokeStyle = '#0c4a6e';
        ctx.stroke();
      } else {
        // Sparkling white snowflake
        ctx.strokeStyle = '#e0f2fe';
        ctx.lineWidth = 2.5;
        for (let a = 0; a < 3; a++) {
          const ang = (a * Math.PI) / 3;
          ctx.beginPath();
          ctx.moveTo(x - Math.cos(ang) * size * 0.42, y - Math.sin(ang) * size * 0.42);
          ctx.lineTo(x + Math.cos(ang) * size * 0.42, y + Math.sin(ang) * size * 0.42);
          ctx.stroke();
        }
      }

      // Crisp readable mini label right under the ornament
      ctx.font = '800 10.5px system-ui, -apple-system, sans-serif';
      const tw = ctx.measureText(label).width;
      ctx.fillStyle = 'rgba(15, 23, 42, 0.78)';
      ctx.beginPath();
      ctx.roundRect(x - tw / 2 - 5, y + size * 0.42, tw + 10, 15, 6);
      ctx.fill();
      ctx.fillStyle = '#ffffff';
      ctx.textAlign = 'center';
      ctx.textBaseline = 'middle';
      ctx.fillText(label, x, y + size * 0.42 + 8);
      ctx.restore();
    };

    const render = (now: number) => {
      const dt = Math.min(0.05, (now - lastTs) / 1000);
      lastTs = now;

      // 1. Living Room Background
      const bgImg = imagesRef.current.bg;
      if (bgImg) {
        ctx.drawImage(bgImg, 0, 0, CANVAS_W, CANVAS_H);
      } else {
        ctx.fillStyle = '#f5e6cc';
        ctx.fillRect(0, 0, CANVAS_W, CANVAS_H);
      }

      // Subtle animated fireplace warm flicker glow on left
      const firePulse = 0.16 + 0.06 * Math.sin(now * 0.012);
      const fireGlow = ctx.createRadialGradient(235, 500, 10, 235, 500, 175);
      fireGlow.addColorStop(0, `rgba(251, 146, 60, ${firePulse})`);
      fireGlow.addColorStop(1, 'rgba(251, 146, 60, 0)');
      ctx.fillStyle = fireGlow;
      ctx.fillRect(40, 320, 380, 340);

      // 2. Update Tree Shake Physics
      const shake = treeShakeRef.current;
      if (shake.amp > 0.001) {
        shake.phase += dt * 34;
        shake.amp *= Math.pow(0.09, dt);
        shake.angle = Math.sin(shake.phase) * shake.amp;
      } else {
        shake.amp = 0;
        shake.angle = Math.sin(now * 0.0016) * 0.006;
      }

      // 3. Draw Christmas Tree + Orange Cat + Hanging Ornaments inside rotated tree transform
      ctx.save();
      ctx.translate(TREE_PIVOT_X, TREE_PIVOT_Y);
      ctx.rotate(shake.angle);

      const treeImg = imagesRef.current.tree;
      const treeW = 470;
      const treeH = 580;
      if (treeImg) {
        ctx.drawImage(treeImg, -treeW / 2, -treeH + 18, treeW, treeH);
      }

      // Orange Tabby Cat perched playfully near top-left of tree
      if (orangeCatRef.current.swatting > 0) {
        orangeCatRef.current.swatting = Math.max(0, orangeCatRef.current.swatting - dt * 2.4);
      }
      const orangeImg = imagesRef.current.catOrange;
      if (orangeImg) {
        const swatRot = Math.sin(orangeCatRef.current.swatting * Math.PI * 3) * 0.2;
        ctx.save();
        ctx.translate(-35, -455);
        ctx.rotate(swatRot);
        ctx.drawImage(orangeImg, -52, -52, 104, 104);
        ctx.restore();
      }

      // Hanging ornaments
      for (const orn of ornamentsRef.current) {
        if (orn.speechTimer > 0) orn.speechTimer = Math.max(0, orn.speechTimer - dt);
        if (orn.state !== 'HANGING') continue;
        const sway = Math.sin(now * 0.004 + orn.swayPhase) * (1.8 + shake.amp * 65);
        drawOrnamentVisual(
          orn.kind,
          orn.relX + sway,
          orn.relY,
          36,
          shortStudentLabel(orn.student.name),
        );

        // Funny speech bubble
        if (orn.speechTimer > 0 && orn.speechText) {
          ctx.save();
          ctx.font = '800 13px system-ui, -apple-system, sans-serif';
          const tw = ctx.measureText(orn.speechText).width;
          const bx = orn.relX - tw / 2 - 10;
          const by = orn.relY - 46;
          ctx.fillStyle = 'rgba(255, 255, 255, 0.95)';
          ctx.strokeStyle = '#78350f';
          ctx.lineWidth = 2;
          ctx.beginPath();
          ctx.roundRect(bx, by, tw + 20, 26, 12);
          ctx.fill();
          ctx.stroke();
          ctx.fillStyle = '#7c2d12';
          ctx.textAlign = 'center';
          ctx.textBaseline = 'middle';
          ctx.fillText(orn.speechText, orn.relX, by + 13);
          ctx.restore();
        }
      }
      ctx.restore();

      // 4. White Grumpy Cat at trunk base (headbutting!)
      const wc = whiteCatRef.current;
      if (wc.chargeOffset > 0) {
        wc.chargeOffset = Math.max(0, wc.chargeOffset - dt * 2.8);
      }
      const headbuttPush = Math.sin(wc.chargeOffset * Math.PI) * 62;
      const whiteImg = imagesRef.current.catWhite;
      if (whiteImg) {
        ctx.save();
        ctx.translate(wc.x + headbuttPush, 608);
        ctx.rotate(wc.chargeOffset > 0 ? 0.14 : 0);
        ctx.drawImage(whiteImg, -62, -56, 124, 112);
        ctx.restore();
      }

      // 5. Wicker Gift Basket on bottom-right + Caught ornaments peeking out
      if (basketBounceRef.current > 0) {
        basketBounceRef.current = Math.max(0, basketBounceRef.current - dt * 3.5);
      }
      const bScale = 1 + Math.sin(basketBounceRef.current * Math.PI) * 0.12;
      const basketImg = imagesRef.current.basket;

      // Draw ornaments already in the basket slightly behind front rim
      const inBasket = ornamentsRef.current.filter((o) => o.state === 'IN_BASKET');
      inBasket.forEach((orn, i) => {
        const ox = BASKET_X - 38 + (i % 4) * 25;
        const oy = BASKET_Y - 22 - Math.floor(i / 4) * 16;
        drawOrnamentVisual(orn.kind, ox, oy, 38, shortStudentLabel(orn.student.name));
      });

      if (basketImg) {
        ctx.save();
        ctx.translate(BASKET_X, BASKET_Y);
        ctx.scale(bScale, bScale);
        ctx.drawImage(basketImg, -82, -62, 164, 128);
        ctx.restore();
      }

      // 6. Falling Ornaments arcing cleanly into the Wicker Basket
      for (const orn of ornamentsRef.current) {
        if (orn.state !== 'FALLING') continue;
        orn.fallProgress = Math.min(1, orn.fallProgress + dt * 1.15);
        const t = orn.fallProgress;
        const fx = orn.startX + (BASKET_X - orn.startX) * t;
        const arc = Math.sin(t * Math.PI) * -140;
        const fy = orn.startY + (BASKET_Y - 24 - orn.startY) * t + arc;

        ctx.save();
        ctx.shadowColor = 'rgba(250, 204, 21, 0.9)';
        ctx.shadowBlur = 18;
        drawOrnamentVisual(orn.kind, fx, fy, 46, shortStudentLabel(orn.student.name));
        ctx.restore();

        if (orn.fallProgress >= 1) {
          orn.state = 'IN_BASKET';
          basketBounceRef.current = 1;
          if (!muted) playBalloonPop();
          setCaughtCount((c) => c + 1);
        }
      }

      // 7. Pine Leaves & Golden Sparkle Particles
      for (let i = leavesRef.current.length - 1; i >= 0; i--) {
        const p = leavesRef.current[i];
        p.life += dt;
        if (p.life >= p.maxLife) {
          leavesRef.current.splice(i, 1);
          continue;
        }
        p.x += p.vx * dt;
        p.y += p.vy * dt;
        p.vy += 260 * dt;
        p.rot += p.vRot * dt;
        const alpha = 1 - p.life / p.maxLife;
        ctx.save();
        ctx.globalAlpha = alpha;
        ctx.translate(p.x, p.y);
        ctx.rotate(p.rot);
        ctx.fillStyle = p.color;
        ctx.fillRect(-p.size / 2, -p.size / 4, p.size, p.size / 2);
        ctx.restore();
      }

      // 8. Comic Popups ("RUNG!", "KHỀU!")
      for (let i = popupsRef.current.length - 1; i >= 0; i--) {
        const pop = popupsRef.current[i];
        pop.life += dt;
        if (pop.life >= pop.maxLife) {
          popupsRef.current.splice(i, 1);
          continue;
        }
        const t = pop.life / pop.maxLife;
        const sc = t < 0.2 ? 0.5 + (t / 0.2) * 0.7 : 1.2 - (t - 0.2) * 0.25;
        ctx.save();
        ctx.translate(pop.x, pop.y - t * 28);
        ctx.scale(sc, sc);
        ctx.rotate(-0.08);
        ctx.globalAlpha = 1 - Math.max(0, (t - 0.6) / 0.4);
        ctx.font = '900 42px system-ui, -apple-system, sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.lineWidth = 9;
        ctx.strokeStyle = '#1e3a8a';
        ctx.strokeText(pop.text, 0, 0);
        ctx.fillStyle = '#f8fafc';
        ctx.fillText(pop.text, 0, 0);
        ctx.restore();
      }

      rafId = requestAnimationFrame(render);
    };

    rafId = requestAnimationFrame(render);
    return () => cancelAnimationFrame(rafId);
  }, [muted]);

  return (
    <div className="flex-1 flex flex-col items-center justify-center gap-3 p-3 sm:p-4 max-w-6xl w-full mx-auto">
      {/* Main 16:9 Cozy Living Room Canvas Stage */}
      <div className="relative w-full aspect-[16/9] rounded-3xl overflow-hidden border-2 border-amber-300/40 shadow-[0_24px_65px_rgba(0,0,0,0.6)] bg-amber-950">
        <canvas
          ref={canvasRef}
          width={CANVAS_W}
          height={CANVAS_H}
          className="w-full h-full block"
        />

        {/* Top-left Status & Caught Counter (matching reference UI) */}
        <div className="absolute top-3 left-3 sm:top-4 sm:left-4 z-20 flex flex-col items-start gap-2">
          <div className="px-4 py-2 rounded-full bg-slate-950/75 backdrop-blur-md border border-white/20 text-white text-xs sm:text-sm font-extrabold shadow-lg">
            {tx(statusMsg)}
          </div>
          <div className="px-3.5 py-1.5 rounded-full bg-slate-950/75 backdrop-blur-md border border-amber-300/40 text-amber-200 text-xs sm:text-sm font-black shadow-md flex items-center gap-1.5">
            <span>🎁</span>
            <span>
              {caughtCount}/{targetCount}
            </span>
          </div>
        </div>

        {/* Bottom-center music bar */}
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
              vi: 'Bật / Tắt nhạc We Wish You a Merry Christmas',
              en: 'Toggle We Wish You a Merry Christmas music',
              zh: '开启 / 关闭圣诞背景音乐',
            })}
          >
            {musicEnabled && !muted ? (
              <Volume2 className="w-4 h-4 text-emerald-400" />
            ) : (
              <VolumeX className="w-4 h-4 text-rose-400" />
            )}
            <Music className="w-3.5 h-3.5" />
            <span className="hidden sm:inline">Merry Christmas</span>
          </button>
          <input
            type="range"
            min={0}
            max={1}
            step={0.05}
            value={musicVol}
            onChange={(e) => setMusicVol(Number(e.target.value))}
            aria-label={tx({
              vi: 'Âm lượng nhạc Giáng Sinh',
              en: 'Christmas music volume',
              zh: '圣诞音乐音量',
            })}
            className="w-24 sm:w-28 accent-emerald-400 cursor-pointer"
          />
        </div>
      </div>

      {/* Action Controls Bar */}
      <div className="w-full flex flex-wrap items-center justify-between gap-3 bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl px-4 py-3">
        <div className="text-xs sm:text-sm font-bold text-white/90 flex items-center gap-2 flex-wrap">
          <Gift className="w-4 h-4 text-amber-400 shrink-0" />
          {roundWinners.length > 0 ? (
            <span>
              {tx({ vi: 'Rơi vào giỏ:', en: 'Caught in basket:', zh: '落入篮中：' })}{' '}
              <strong className="text-amber-300">
                {roundWinners.map((w) => w.name).join(' • ')}
              </strong>
            </span>
          ) : (
            <span>
              {tx({ vi: 'Đang treo', en: 'Hanging', zh: '圣诞树上挂着' })}{' '}
              <strong>{activeStudents.length}</strong>{' '}
              {tx({
                vi: 'bạn trên cây thông (mèo sẽ rung rơi',
                en: 'students on the tree (cats will shake down',
                zh: '位同学（小猫将摇落',
              })}{' '}
              <strong className="text-amber-300">{pickCount}</strong>{' '}
              {tx({ vi: 'bạn vào giỏ)', en: 'into the basket)', zh: '人进篮子）' })}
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
              {tx({ vi: 'Rung lượt tiếp', en: 'Shake Again', zh: '再摇一轮' })}
            </button>
          )}
          <button
            type="button"
            disabled={phase === 'SHAKING' || activeStudents.length === 0}
            onClick={handleStart}
            className="px-7 py-2.5 rounded-xl bg-gradient-to-r from-amber-500 via-orange-500 to-rose-500 hover:from-amber-400 hover:to-rose-400 text-white font-black text-sm sm:text-base shadow-xl shadow-orange-500/30 flex items-center gap-2 transition active:scale-95 disabled:opacity-45"
          >
            <Sparkles className="w-4 h-4" />
            {phase === 'SHAKING'
              ? tx({
                  vi: 'Mèo đang quậy cây thông...',
                  en: 'Cats are shaking the tree...',
                  zh: '小猫正在摇晃圣诞树...',
                })
              : tx({
                  vi: 'THẢ MÈO RUNG CÂY!',
                  en: 'UNLEASH THE CATS!',
                  zh: '放猫摇树！',
                })}
          </button>
        </div>
      </div>
    </div>
  );
};

export default CatChristmasTreeGame;
