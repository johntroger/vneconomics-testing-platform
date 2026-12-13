import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { ConfettiBurst } from '../../components/game/ConfettiBurst';
import {
  playCatchSound,
  playWheelTick,
  playWinnerFanfare,
  startLobbyMusic,
  stopBackgroundMusic,
  unlockGameAudio,
} from '../../utils/gameAudio';
import { cryptoShuffle } from '../rosterStorage';
import { useMinigameStageSettings, type PaceMode } from '../stageContext';
import type { MinigameProps, RosterStudent } from '../types';
import { useTranslation } from '../../i18n';

const LOGICAL_W = 1280;
const LOGICAL_H = 620;

const DANCE_MS_BY_PACE: Record<PaceMode, number> = {
  TURBO: 2600,
  FAST: 6800,
  NORMAL: 11500,
  EPIC: 17500,
};

const ASSET_PATHS = {
  // Reuse crisp schoolyard, red chair & student dance/sit/sad sprites from gianh-ghe
  bgYard: '/assets/minigames/gianh-ghe/bg-schoolyard.jpg',
  chairRed: '/assets/minigames/gianh-ghe/chair-red.png',
  boyDance: '/assets/minigames/gianh-ghe/hs-nam-dance.png',
  girlDance: '/assets/minigames/gianh-ghe/hs-nu-dance.png',
  boySit: '/assets/minigames/gianh-ghe/hs-nam-sit.png',
  girlSit: '/assets/minigames/gianh-ghe/hs-nu-sit.png',
  boySad: '/assets/minigames/gianh-ghe/hs-nam-sad.png',
  girlSad: '/assets/minigames/gianh-ghe/hs-nu-sad.png',
  // Exclusive Last Chair sprites
  chuTuMc: '/assets/minigames/chiec-ghe-cuoi/chu-tu-mc.png',
  boyDive: '/assets/minigames/chiec-ghe-cuoi/hs-nam-dive.png',
  girlDive: '/assets/minigames/chiec-ghe-cuoi/hs-nu-dive.png',
  guardChair: '/assets/minigames/chiec-ghe-cuoi/guard-chair.png',
  blackCat: '/assets/minigames/chiec-ghe-cuoi/black-cat.png',
} as const;

type AssetKey = keyof typeof ASSET_PATHS;
type LoadedAssets = Record<AssetKey, HTMLImageElement>;

type GamePhase =
  | 'IDLE'
  | 'DANCING'
  | 'FAKE_STOP'
  | 'CUTSCENE_BUTTON'
  | 'CUTSCENE_DUEL'
  | 'SPOTLIGHT'
  | 'TWIST_GUARD'
  | 'REVEAL';

type TwistOutcome = 'NONE' | 'GUARD' | 'CAT';
type GroupSizeOption = 'ALL' | 6 | 10 | 16;

interface ChairPos {
  x: number;
  y: number;
}

interface Dancer {
  student: RosterStudent;
  shortName: string;
  isGirl: boolean;
  trackT: number;
  x: number;
  y: number;
  facingLeft: boolean;
  bobPhase: number;
  isLoser: boolean;
  isDuelWinner: boolean;
  chairIdx: number;
  seated: boolean;
}

const FEMALE_TOKENS = new Set([
  'thị', 'ngọc', 'lan', 'linh', 'vy', 'nhi', 'thảo', 'trúc', 'hà', 'hân',
  'quỳnh', 'ngân', 'yến', 'mai', 'duyên', 'châu', 'trang', 'hương', 'phương',
  'hoa', 'thu', 'thủy', 'nga', 'nhung', 'my', 'chi', 'tiên',
  'trinh', 'oanh', 'ly', 'huyền', 'hiền', 'vân', 'nguyệt', 'bích', 'diễm',
  'tuyết', 'như', 'uyên', 'tâm', 'hạnh', 'đào', 'nhã', 'khuê', 'thư',
]);

const MALE_TOKENS = new Set([
  'văn', 'bảo', 'duy', 'huy', 'kiệt', 'long', 'nam', 'phong', 'sơn', 'tuấn',
  'vinh', 'hùng', 'hưng', 'hiếu', 'khang', 'khôi', 'mạnh', 'đức', 'hoàng',
  'quốc', 'tùng', 'đạt', 'trung', 'dũng', 'khoa', 'phúc', 'quân', 'thịnh',
  'tiến', 'tài', 'cường', 'nhật', 'lâm', 'nghĩa', 'trí', 'thành', 'hải',
  'quang', 'toàn', 'sang', 'phát', 'bình', 'thắng', 'công', 'tân', 'trọng',
  'tấn', 'khải', 'triết', 'vũ', 'lộc', 'nhân', 'anh',
]);

function guessIsGirl(student: RosterStudent, index: number): boolean {
  const g = (student.gender || '').toLowerCase().trim();
  if (g === 'nữ' || g === 'nu' || g === 'female' || g === 'f') return true;
  if (g === 'nam' || g === 'male' || g === 'm') return false;
  const tokens = student.name.toLowerCase().trim().split(/\s+/);
  if (tokens.includes('thị')) return true;
  if (tokens.includes('văn')) return false;
  const given = tokens[tokens.length - 1];
  if (FEMALE_TOKENS.has(given)) return true;
  if (MALE_TOKENS.has(given)) return false;
  for (const t of tokens) {
    if (FEMALE_TOKENS.has(t)) return true;
    if (MALE_TOKENS.has(t)) return false;
  }
  return index % 2 === 1;
}

function getShortName(fullName: string): string {
  const parts = fullName.trim().split(/\s+/);
  return parts[parts.length - 1] || fullName.trim();
}

function drawRoundedRect(
  ctx: CanvasRenderingContext2D,
  x: number,
  y: number,
  w: number,
  h: number,
  r: number,
): void {
  ctx.beginPath();
  ctx.moveTo(x + r, y);
  ctx.lineTo(x + w - r, y);
  ctx.quadraticCurveTo(x + w, y, x + w, y + r);
  ctx.lineTo(x + w, y + h - r);
  ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
  ctx.lineTo(x + r, y + h);
  ctx.quadraticCurveTo(x, y + h, x, y + h - r);
  ctx.lineTo(x, y + r);
  ctx.quadraticCurveTo(x, y, x + r, y);
  ctx.closePath();
}

function playRecordScratch(muted: boolean): void {
  if (muted) return;
  try {
    const AudioCtx =
      window.AudioContext ||
      (window as unknown as { webkitAudioContext: typeof AudioContext }).webkitAudioContext;
    if (!AudioCtx) return;
    const ctx = new AudioCtx();
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    osc.type = 'sawtooth';
    osc.frequency.setValueAtTime(520, ctx.currentTime);
    osc.frequency.exponentialRampToValueAtTime(110, ctx.currentTime + 0.18);
    gain.gain.setValueAtTime(0.2, ctx.currentTime);
    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.2);
    osc.connect(gain);
    gain.connect(ctx.destination);
    osc.start();
    osc.stop(ctx.currentTime + 0.22);
    osc.onended = () => ctx.close().catch(() => {});
  } catch {
    // Ignore audio error
  }
}

function layoutChairs(studentCount: number, pickCount: number): ChairPos[] {
  const chairCount = Math.max(0, studentCount - Math.max(1, pickCount));
  if (chairCount === 0) return [];
  const useTwoRows = chairCount > 10;
  const chairs: ChairPos[] = [];
  const leftX = 215;
  const rightX = 945;
  const spanX = rightX - leftX;

  if (!useTwoRows) {
    for (let i = 0; i < chairCount; i++) {
      const t = chairCount === 1 ? 0.5 : i / (chairCount - 1);
      const effSpan = Math.min(spanX, Math.max(190, (chairCount - 1) * 76));
      const startX = (leftX + rightX) / 2 - effSpan / 2;
      chairs.push({ x: startX + t * effSpan, y: 470 });
    }
  } else {
    const topCount = Math.ceil(chairCount / 2);
    const botCount = chairCount - topCount;
    for (let i = 0; i < topCount; i++) {
      const t = topCount === 1 ? 0.5 : i / (topCount - 1);
      chairs.push({ x: leftX + t * spanX, y: 438 });
    }
    for (let i = 0; i < botCount; i++) {
      const t = botCount === 1 ? 0.5 : i / (botCount - 1);
      const inset = 18;
      chairs.push({ x: leftX + inset + t * (spanX - inset * 2), y: 500 });
    }
  }
  return chairs;
}

function sampleOvalTrack(tNorm: number, chairCount: number): { x: number; y: number; facingLeft: boolean } {
  const t = ((tNorm % 1) + 1) % 1;
  const angle = t * Math.PI * 2;
  const cx = 580;
  const cy = 468;
  const rx = chairCount > 10 ? 445 : Math.min(420, Math.max(210, chairCount * 46 + 90));
  const ry = chairCount > 10 ? 114 : 92;
  const x = cx + Math.cos(angle) * rx;
  const y = cy + Math.sin(angle) * ry;
  return { x, y, facingLeft: Math.sin(angle) > 0 };
}

function createDancers(list: RosterStudent[], pickCount: number): Dancer[] {
  const n = list.length;
  const chairCount = Math.max(0, n - Math.max(1, pickCount));
  return list.map((student, i) => {
    const trackT = n === 0 ? 0 : i / n;
    const pos = sampleOvalTrack(trackT, chairCount);
    return {
      student,
      shortName: getShortName(student.name),
      isGirl: guessIsGirl(student, i),
      trackT,
      x: pos.x,
      y: pos.y,
      facingLeft: pos.facingLeft,
      bobPhase: (i * 1.43) % (Math.PI * 2),
      isLoser: false,
      isDuelWinner: false,
      chairIdx: -1,
      seated: false,
    };
  });
}

export const LastChairGame: React.FC<MinigameProps> = ({
  students,
  allStudents,
  onPickStudent,
  onPickStudents,
  muted,
}) => {
  const { tx } = useTranslation();
  const txRef = useRef(tx);
  txRef.current = tx;
  const { paceMode, pickCount } = useMinigameStageSettings();

  const [assets, setAssets] = useState<LoadedAssets | null>(null);
  const [loadError, setLoadError] = useState<{ vi: string; en: string; zh: string } | null>(null);
  const [phase, setPhase] = useState<GamePhase>('IDLE');
  const [groupSize, setGroupSize] = useState<GroupSizeOption>('ALL');
  const [enableTwist, setEnableTwist] = useState<boolean>(true);
  const [activePool, setActivePool] = useState<RosterStudent[]>(students);
  const [mcSpeechMsg, setMcSpeechMsg] = useState<{ vi: string; en: string; zh: string }>({
    vi: 'Alo alo! Chiếc ghế cuối cùng sẵn sàng!',
    en: 'Mic check! The Last Chair is ready!',
    zh: '喂喂喂！终极抢椅子挑战准备就绪！',
  });
  const mcSpeech = tx(mcSpeechMsg);
  const [losers, setLosers] = useState<RosterStudent[]>([]);
  const [twistOutcome, setTwistOutcome] = useState<TwistOutcome>('NONE');
  const [showConfetti, setShowConfetti] = useState(false);

  const canvasRef = useRef<HTMLCanvasElement | null>(null);
  const mutedRef = useRef(muted);
  mutedRef.current = muted;
  const paceRef = useRef(paceMode);
  paceRef.current = paceMode;
  const twistEnabledRef = useRef(enableTwist);
  twistEnabledRef.current = enableTwist;

  const totalCount = allStudents.length;

  const displayPool = useMemo(() => {
    const minPool = Math.max(2, pickCount + 1);
    if (groupSize === 'ALL' || students.length <= Math.max(groupSize, minPool)) return students;
    return students.slice(0, Math.max(groupSize, minPool));
  }, [students, groupSize, pickCount]);

  const effectivePick = Math.max(1, Math.min(pickCount, Math.max(1, activePool.length)));

  const simRef = useRef<{
    phase: GamePhase;
    phaseStartMs: number;
    danceElapsedMs: number;
    danceTotalMs: number;
    didFakeStop: boolean;
    twist: TwistOutcome;
    chairs: ChairPos[];
    dancers: Dancer[];
    loserDancers: Dancer[];
    loserDancer: Dancer | null;
    duelWinnerDancer: Dancer | null;
    guardX: number;
    committed: boolean;
  }>({
    phase: 'IDLE',
    phaseStartMs: 0,
    danceElapsedMs: 0,
    danceTotalMs: DANCE_MS_BY_PACE.NORMAL,
    didFakeStop: false,
    twist: 'NONE',
    chairs: [],
    dancers: [],
    loserDancers: [],
    loserDancer: null,
    duelWinnerDancer: null,
    guardX: -120,
    committed: false,
  });

  // Preload all 13 sprites
  useEffect(() => {
    let cancelled = false;
    const entries = Object.entries(ASSET_PATHS) as [AssetKey, string][];
    Promise.all(
      entries.map(
        ([key, src]) =>
          new Promise<[AssetKey, HTMLImageElement]>((resolve, reject) => {
            const img = new Image();
            img.onload = () => resolve([key, img]);
            img.onerror = () => reject(src);
            img.src = src;
          }),
      ),
    )
      .then((loaded) => {
        if (cancelled) return;
        const map = {} as LoadedAssets;
        for (const [k, img] of loaded) map[k] = img;
        setAssets(map);
      })
      .catch((src) => {
        if (!cancelled) {
          setLoadError({
            vi: typeof src === 'string' ? `Không tải được ảnh: ${src}` : 'Lỗi tải đồ họa',
            en: typeof src === 'string' ? `Failed to load image: ${src}` : 'Artwork load error',
            zh: typeof src === 'string' ? `无法加载图片：${src}` : '图像加载失败',
          });
        }
      });
    return () => {
      cancelled = true;
    };
  }, []);

  // Refresh chairs & dancers in IDLE when pool or pickCount changes
  useEffect(() => {
    if (simRef.current.phase === 'IDLE') {
      const effK = Math.max(1, Math.min(pickCount, Math.max(1, displayPool.length)));
      setActivePool(displayPool);
      simRef.current.chairs = layoutChairs(displayPool.length, effK);
      simRef.current.dancers = createDancers(displayPool, effK);
    }
  }, [displayPool, pickCount]);

  useEffect(() => {
    return () => {
      stopBackgroundMusic();
    };
  }, []);

  const enterCutsceneButton = useCallback(() => {
    const sim = simRef.current;
    if (sim.phase !== 'DANCING' && sim.phase !== 'FAKE_STOP') return;

    stopBackgroundMusic();
    playRecordScratch(mutedRef.current);

    // Seat all non-losers onto red chairs; spread K losers cleanly along center-front stage!
    const remainingChairs = sim.chairs.map((_, idx) => idx);
    const loserList = sim.dancers.filter((d) => d.isLoser);
    const spreadSpan = Math.min(720, (loserList.length - 1) * 110);
    let loserIdx = 0;

    for (const d of sim.dancers) {
      if (d.isLoser) {
        const frac = loserList.length <= 1 ? 0.5 : loserIdx / (loserList.length - 1);
        d.chairIdx = -1;
        d.seated = false;
        d.x = 580 - spreadSpan / 2 + frac * spreadSpan;
        d.y = 562;
        loserIdx++;
        continue;
      }
      const cIdx = remainingChairs.shift();
      d.chairIdx = cIdx ?? -1;
      d.seated = true;
      if (cIdx !== undefined) {
        d.x = sim.chairs[cIdx].x;
        d.y = sim.chairs[cIdx].y;
      }
    }

    sim.phase = 'CUTSCENE_BUTTON';
    sim.phaseStartMs = performance.now();
    setPhase('CUTSCENE_BUTTON');
    setMcSpeechMsg({
      vi: 'TẠCH! Tắt nhạc rồi nha!',
      en: 'CLICK! Music cut off!',
      zh: '啪！音乐突然停啦！',
    });
  }, []);

  const startRound = useCallback(() => {
    if (students.length === 0) return;
    unlockGameAudio();
    if (!mutedRef.current) startLobbyMusic();

    const minPool = Math.max(2, pickCount + 1);
    const pool =
      groupSize === 'ALL' || students.length <= Math.max(groupSize, minPool)
        ? [...students]
        : cryptoShuffle([...students]).slice(0, Math.max(groupSize, minPool));

    const effK = Math.max(1, Math.min(pickCount, pool.length));
    setActivePool(pool);

    const chairs = layoutChairs(pool.length, effK);
    const dancers = createDancers(pool, effK);

    // Fairly pick K losers and 1 duel winner
    const shuffled = cryptoShuffle([...dancers]);
    const pickedLosers = shuffled.slice(0, effK);
    const pickedDuelWinner = shuffled[effK] || shuffled[0];
    pickedLosers.forEach((d) => {
      d.isLoser = true;
    });
    if (pickedDuelWinner && !pickedDuelWinner.isLoser) {
      pickedDuelWinner.isDuelWinner = true;
    }

    // Decide Plot Twist outcome (~38% chance when Plot Twist toggle is ON & single loser for clean guard/cat gag!)
    let twist: TwistOutcome = 'NONE';
    if (twistEnabledRef.current && pool.length >= 2 && Math.random() < 0.38) {
      twist = Math.random() < 0.5 ? 'GUARD' : 'CAT';
    }

    const totalMs = DANCE_MS_BY_PACE[paceRef.current];
    const now = performance.now();

    simRef.current.chairs = chairs;
    simRef.current.dancers = dancers;
    simRef.current.loserDancers = pickedLosers;
    simRef.current.loserDancer = pickedLosers[0] || null;
    simRef.current.duelWinnerDancer = pickedDuelWinner;
    simRef.current.twist = twist;
    simRef.current.danceElapsedMs = 0;
    simRef.current.danceTotalMs = totalMs;
    simRef.current.didFakeStop = paceRef.current === 'TURBO';
    simRef.current.guardX = -120;
    simRef.current.committed = false;
    simRef.current.phase = 'DANCING';
    simRef.current.phaseStartMs = now;

    setLosers(pickedLosers.map((d) => d.student));
    setTwistOutcome(twist);
    setShowConfetti(false);
    setPhase('DANCING');
    setMcSpeechMsg({
      vi: `Alo alo! Mời ${pool.length} bạn nhảy quanh ${Math.max(0, pool.length - effK)} ghế!`,
      en: `Step right up! ${pool.length} students dancing around ${Math.max(0, pool.length - effK)} chairs!`,
      zh: `来咯来咯！请 ${pool.length} 位同学围着 ${Math.max(0, pool.length - effK)} 把椅子起舞！`,
    });
  }, [students, groupSize, pickCount]);

  const resetToIdle = useCallback(() => {
    stopBackgroundMusic();
    const effK = Math.max(1, Math.min(pickCount, Math.max(1, displayPool.length)));
    simRef.current.phase = 'IDLE';
    simRef.current.chairs = layoutChairs(displayPool.length, effK);
    simRef.current.dancers = createDancers(displayPool, effK);
    simRef.current.loserDancers = [];
    simRef.current.loserDancer = null;
    simRef.current.duelWinnerDancer = null;
    simRef.current.committed = false;
    setPhase('IDLE');
    setLosers([]);
    setTwistOutcome('NONE');
    setShowConfetti(false);
    setMcSpeechMsg({
      vi: 'Alo alo! Chiếc ghế cuối cùng sẵn sàng!',
      en: 'Mic check! The Last Chair is ready!',
      zh: '喂喂喂！终极抢椅子挑战准备就绪！',
    });
  }, [displayPool, pickCount]);

  // Main 60fps Canvas Loop (Yard + Fake-out + Anime Cutscenes + Twists!)
  useEffect(() => {
    if (!assets) return;
    const canvas = canvasRef.current;
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let rafId = 0;
    let lastTime = performance.now();

    const render = (now: number) => {
      const dt = Math.min(0.05, Math.max(0.001, (now - lastTime) / 1000));
      lastTime = now;
      const tSec = now / 1000;
      const sim = simRef.current;

      // --- 1. UPDATE STATE MACHINE ---
      if (sim.phase === 'DANCING') {
        sim.danceElapsedMs += dt * 1000;
        const progress = Math.min(1, sim.danceElapsedMs / sim.danceTotalMs);

        const speed = 0.14 + progress * 0.09;
        for (const d of sim.dancers) {
          d.trackT = (d.trackT + speed * dt) % 1;
          const pos = sampleOvalTrack(d.trackT, sim.chairs.length);
          d.x = pos.x;
          d.y = pos.y;
          d.facingLeft = pos.facingLeft;
        }

        // Trigger hilarious fake-out ("Đùa thôi, hi hi!") around 48% of dance duration
        if (!sim.didFakeStop && progress >= 0.48) {
          sim.didFakeStop = true;
          sim.phase = 'FAKE_STOP';
          sim.phaseStartMs = now;
          stopBackgroundMusic();
          playRecordScratch(mutedRef.current);
          setPhase('FAKE_STOP');
          setMcSpeechMsg({
            vi: 'Đùa thôi, hi hi! 😂 Nhảy tiếp đi!',
            en: 'Just kidding, haha! 😂 Keep dancing!',
            zh: '逗你们玩的哈哈！😂 继续跳！',
          });
        } else if (sim.danceElapsedMs >= sim.danceTotalMs) {
          enterCutsceneButton();
        }
      } else if (sim.phase === 'FAKE_STOP') {
        const fakeSec = (now - sim.phaseStartMs) / 1000;
        if (fakeSec >= 1.55) {
          sim.phase = 'DANCING';
          if (!mutedRef.current) startLobbyMusic();
          setPhase('DANCING');
          setMcSpeechMsg({
            vi: 'Không ai biết lúc nào tắt thật đâu nha! 😎',
            en: 'Nobody knows when it really stops! 😎',
            zh: '谁也不知道音乐什么时候真停哦！😎',
          });
        }
      } else if (sim.phase === 'CUTSCENE_BUTTON') {
        const btnSec = (now - sim.phaseStartMs) / 1000;
        if (btnSec >= 0.85) {
          sim.phase = 'CUTSCENE_DUEL';
          sim.phaseStartMs = now;
          setPhase('CUTSCENE_DUEL');
          if (!mutedRef.current) playCatchSound();
        }
      } else if (sim.phase === 'CUTSCENE_DUEL') {
        const duelSec = (now - sim.phaseStartMs) / 1000;
        const duelTotal = sim.twist === 'CAT' ? 3.2 : 2.6;
        if (duelSec >= duelTotal) {
          if (sim.twist === 'CAT') {
            // Twist 2: Black Cat saved everyone -> Happy End reveal!
            sim.phase = 'REVEAL';
            sim.phaseStartMs = now;
            setPhase('REVEAL');
            setShowConfetti(true);
            if (!mutedRef.current) playWinnerFanfare();
          } else {
            sim.phase = 'SPOTLIGHT';
            sim.phaseStartMs = now;
            setPhase('SPOTLIGHT');
            setMcSpeechMsg({
              vi: 'Chiếc ghế cuối cùng đã có chủ!',
              en: 'The last chair has been claimed!',
              zh: '最后一把椅子已经名花有主！',
            });
            if (!mutedRef.current) playWheelTick();
          }
        }
      } else if (sim.phase === 'SPOTLIGHT') {
        const spotSec = (now - sim.phaseStartMs) / 1000;
        if (sim.twist === 'GUARD' && spotSec >= 1.2) {
          sim.phase = 'TWIST_GUARD';
          sim.phaseStartMs = now;
          sim.guardX = -90;
          setPhase('TWIST_GUARD');
          setMcSpeechMsg({
            vi: 'Khoan đã... Bác Bảo Vệ tới kìa!! 😮',
            en: 'Hold on... Here comes the Security Guard!! 😮',
            zh: '等一下……保安大叔来啦！！😮',
          });
          if (!mutedRef.current) playCatchSound();
        } else if (sim.twist === 'NONE' && spotSec >= 1.25) {
          sim.phase = 'REVEAL';
          sim.phaseStartMs = now;
          setPhase('REVEAL');
          setShowConfetti(true);
          if (!mutedRef.current) playWinnerFanfare();
          if (!sim.committed && sim.loserDancers.length > 0) {
            sim.committed = true;
            const chosenStudents = sim.loserDancers.map((d) => d.student);
            const reason = txRef.current({
              vi: 'Chậm chân mất một nhịp trong Chiếc Ghế Cuối Cùng',
              en: 'Half a beat slow in The Last Chair',
              zh: '在《终极抢椅子》中慢了半拍',
            });
            if (onPickStudents) {
              onPickStudents(chosenStudents, reason);
            } else {
              onPickStudent(chosenStudents[0], reason);
            }
          }
        }
      } else if (sim.phase === 'TWIST_GUARD') {
        const gSec = (now - sim.phaseStartMs) / 1000;
        const targetGuardX = 460;
        sim.guardX += (targetGuardX - sim.guardX) * Math.min(1, dt * 4.5);
        if (gSec >= 2.2) {
          sim.phase = 'REVEAL';
          sim.phaseStartMs = now;
          setPhase('REVEAL');
          setShowConfetti(true);
          if (!mutedRef.current) playWinnerFanfare();
        }
      }

      // --- 2. DRAW CANVAS ---
      const dpr = window.devicePixelRatio || 1;
      if (canvas.width !== LOGICAL_W * dpr || canvas.height !== LOGICAL_H * dpr) {
        canvas.width = LOGICAL_W * dpr;
        canvas.height = LOGICAL_H * dpr;
      }
      ctx.save();
      ctx.scale(dpr, dpr);

      // ============================================================
      // ANIME CUTSCENE 1: BIG RED STOP BUTTON ("TẠCH!")
      // ============================================================
      if (sim.phase === 'CUTSCENE_BUTTON') {
        const btnSec = (now - sim.phaseStartMs) / 1000;
        const pressed = btnSec > 0.28;

        // Rotating anime sunburst yellow/orange background
        ctx.fillStyle = '#fde047';
        ctx.fillRect(0, 0, LOGICAL_W, LOGICAL_H);
        ctx.save();
        ctx.translate(LOGICAL_W / 2, LOGICAL_H / 2);
        ctx.rotate(tSec * 1.4);
        ctx.fillStyle = '#facc15';
        for (let i = 0; i < 16; i++) {
          ctx.rotate((Math.PI * 2) / 16);
          ctx.beginPath();
          ctx.moveTo(0, 0);
          ctx.lineTo(-48, -900);
          ctx.lineTo(48, -900);
          ctx.closePath();
          ctx.fill();
        }
        ctx.restore();

        // Big 3D Cartoon Red Stop Button
        const cx = LOGICAL_W / 2;
        const cy = LOGICAL_H / 2 + 30;
        const pressOffset = pressed ? 18 : 0;

        // Metal base
        ctx.fillStyle = '#475569';
        ctx.strokeStyle = '#1e293b';
        ctx.lineWidth = 6;
        ctx.beginPath();
        ctx.ellipse(cx, cy + 36, 155, 58, 0, 0, Math.PI * 2);
        ctx.fill();
        ctx.stroke();

        // Red button cylinder
        ctx.fillStyle = '#b91c1c';
        ctx.beginPath();
        ctx.ellipse(cx, cy + 16, 118, 44, 0, 0, Math.PI * 2);
        ctx.fill();
        ctx.stroke();

        ctx.fillStyle = '#ef4444';
        ctx.beginPath();
        ctx.ellipse(cx, cy - 22 + pressOffset, 114, 42, 0, 0, Math.PI * 2);
        ctx.fill();
        ctx.stroke();

        // Specular shine
        ctx.fillStyle = 'rgba(255,255,255,0.45)';
        ctx.beginPath();
        ctx.ellipse(cx - 32, cy - 32 + pressOffset, 38, 12, -0.2, 0, Math.PI * 2);
        ctx.fill();

        if (pressed) {
          // Comic impact text "TẠCH!"
          ctx.save();
          ctx.font = '900 84px system-ui, sans-serif';
          ctx.textAlign = 'center';
          ctx.fillStyle = '#dc2626';
          ctx.strokeStyle = '#ffffff';
          ctx.lineWidth = 14;
          const clickTxt = txRef.current({ vi: 'TẠCH!', en: 'CLICK!', zh: '啪！' });
          ctx.strokeText(clickTxt, cx, 145);
          ctx.fillText(clickTxt, cx, 145);
          ctx.restore();
        }

        ctx.restore();
        rafId = requestAnimationFrame(render);
        return;
      }

      // ============================================================
      // ANIME CUTSCENE 2: SLOW-MOTION DUEL FOR "CHIẾC GHẾ CUỐI CÙNG!"
      // ============================================================
      if (sim.phase === 'CUTSCENE_DUEL') {
        const duelSec = (now - sim.phaseStartMs) / 1000;
        const isCatTwist = sim.twist === 'CAT';

        // Zoomed-in courtyard floor backdrop with dramatic vignette
        ctx.drawImage(assets.bgYard, -160, -140, LOGICAL_W + 320, LOGICAL_H + 220);
        ctx.fillStyle = 'rgba(15, 23, 42, 0.42)';
        ctx.fillRect(0, 0, LOGICAL_W, LOGICAL_H);

        // Anime speed lines on left & right edges
        ctx.save();
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.35)';
        ctx.lineWidth = 3;
        for (let i = 0; i < 14; i++) {
          const ly = 110 + i * 36;
          const jitter = ((tSec * 900 + i * 73) % 180);
          ctx.beginPath();
          ctx.moveTo(0, ly);
          ctx.lineTo(140 + jitter, ly);
          ctx.moveTo(LOGICAL_W, ly);
          ctx.lineTo(LOGICAL_W - 140 - jitter, ly);
          ctx.stroke();
        }
        ctx.restore();

        // Top Dramatic Title
        ctx.save();
        ctx.font = '900 44px system-ui, sans-serif';
        ctx.textAlign = 'center';
        ctx.strokeStyle = '#451a03';
        ctx.lineWidth = 10;
        const title =
          isCatTwist && duelSec > 1.3
            ? txRef.current({
                vi: 'PLOT TWIST! MÈO MUN CHIẾM GHẾ!',
                en: 'PLOT TWIST! BLACK CAT TOOK THE CHAIR!',
                zh: '惊天反转！小黑猫抢占了椅子！',
              })
            : txRef.current({
                vi: 'CHIẾC GHẾ CUỐI CÙNG!',
                en: 'THE LAST CHAIR!',
                zh: '最后一把椅子！',
              });
        ctx.strokeText(title, LOGICAL_W / 2, 86);
        ctx.fillStyle = isCatTwist && duelSec > 1.3 ? '#facc15' : '#fef08a';
        ctx.fillText(title, LOGICAL_W / 2, 86);
        ctx.restore();

        // Glowing Golden Aura around THE LAST RED CHAIR in the dead center!
        const chairCx = LOGICAL_W / 2;
        const chairCy = 470;
        const glow = ctx.createRadialGradient(chairCx, chairCy - 110, 20, chairCx, chairCy - 110, 210);
        glow.addColorStop(0, 'rgba(254, 240, 138, 0.92)');
        glow.addColorStop(0.5, 'rgba(250, 204, 21, 0.38)');
        glow.addColorStop(1, 'rgba(250, 204, 21, 0)');
        ctx.fillStyle = glow;
        ctx.beginPath();
        ctx.arc(chairCx, chairCy - 110, 210, 0, Math.PI * 2);
        ctx.fill();

        const bigChairH = 225;
        const bigChairW = (assets.chairRed.width / assets.chairRed.height) * bigChairH;
        ctx.drawImage(assets.chairRed, chairCx - bigChairW / 2, chairCy - bigChairH, bigChairW, bigChairH);

        const loserD = sim.loserDancer;
        const winnerD = sim.duelWinnerDancer;

        if (duelSec < 1.32) {
          // PHASE A: Slow-motion dive from LEFT (loser) and RIGHT (winner) toward the center chair!
          const u = Math.min(1, duelSec / 1.32);
          const ease = 1 - Math.pow(1 - u, 2.2);

          if (loserD) {
            const spr = loserD.isGirl ? assets.girlDive : assets.boyDive;
            const sh = 148;
            const sw = (spr.width / spr.height) * sh;
            const lx = 110 + ease * 315;
            const ly = 395 + Math.sin(u * Math.PI) * -28;
            ctx.drawImage(spr, lx - sw / 2, ly - sh / 2, sw, sh);
          }
          if (winnerD && winnerD !== loserD) {
            const spr = winnerD.isGirl ? assets.girlDive : assets.boyDive;
            const sh = 148;
            const sw = (spr.width / spr.height) * sh;
            const rx = LOGICAL_W - 110 - ease * 345;
            const ry = 395 + Math.sin(u * Math.PI) * -28;
            ctx.save();
            ctx.translate(rx, ry);
            ctx.scale(-1, 1); // Diving toward the LEFT
            ctx.drawImage(spr, -sw / 2, -sh / 2, sw, sh);
            ctx.restore();
          }
        } else if (isCatTwist) {
          // PHASE B (CAT TWIST!): Smug Black Cat drops onto the red chair ("VỤT! MEOW!") & knocks both kids away!
          const postU = Math.min(1, (duelSec - 1.32) / 0.55);
          const catY = chairCy - bigChairH * 0.48 - Math.pow(1 - postU, 2) * 340;
          const catH = 152;
          const catW = (assets.blackCat.width / assets.blackCat.height) * catH;
          ctx.drawImage(assets.blackCat, chairCx - catW / 2, catY - catH / 2, catW, catH);

          // Comic "MEOW!" bubble
          ctx.save();
          ctx.font = '900 32px system-ui, sans-serif';
          ctx.textAlign = 'center';
          ctx.strokeStyle = '#ffffff';
          ctx.lineWidth = 8;
          ctx.strokeText('MEOW! 🐾', chairCx, catY - 96);
          ctx.fillStyle = '#1e293b';
          ctx.fillText('MEOW! 🐾', chairCx, catY - 96);
          ctx.restore();

          // Both kids bounced to the sides looking shocked!
          if (loserD) {
            const spr = loserD.isGirl ? assets.girlSad : assets.boySad;
            const sh = 160;
            const sw = (spr.width / spr.height) * sh;
            ctx.drawImage(spr, 260 - sw / 2, 490 - sh, sw, sh);
          }
          if (winnerD && winnerD !== loserD) {
            const spr = winnerD.isGirl ? assets.girlSad : assets.boySad;
            const sh = 160;
            const sw = (spr.width / spr.height) * sh;
            ctx.drawImage(spr, LOGICAL_W - 260 - sw / 2, 490 - sh, sw, sh);
          }
        } else {
          // PHASE B (NORMAL): Winner lands "BỐP!" on chair, Loser tumbles "BỊCH!" on the left!
          if (winnerD) {
            const spr = winnerD.isGirl ? assets.girlSit : assets.boySit;
            const sh = 215;
            const sw = (spr.width / spr.height) * sh;
            ctx.drawImage(spr, chairCx - sw / 2, chairCy - sh - 18, sw, sh);

            ctx.save();
            ctx.font = '900 44px system-ui, sans-serif';
            ctx.textAlign = 'center';
            ctx.strokeStyle = '#ffffff';
            ctx.lineWidth = 9;
            const bonkTxt = txRef.current({ vi: 'BỐP!', en: 'BONK!', zh: '咚！' });
            ctx.strokeText(bonkTxt, chairCx + 115, 250);
            ctx.fillStyle = '#ea580c';
            ctx.fillText(bonkTxt, chairCx + 115, 250);
            ctx.restore();
          }
          if (loserD) {
            const spr = loserD.isGirl ? assets.girlSad : assets.boySad;
            const sh = 175;
            const sw = (spr.width / spr.height) * sh;
            const shake = Math.sin(tSec * 28) * 3;
            ctx.drawImage(spr, 285 - sw / 2 + shake, 500 - sh, sw, sh);

            ctx.save();
            ctx.font = '900 36px system-ui, sans-serif';
            ctx.textAlign = 'center';
            ctx.strokeStyle = '#ffffff';
            ctx.lineWidth = 8;
            const thudTxt = txRef.current({ vi: 'BỊCH! ⭐', en: 'THUD! ⭐', zh: '扑通！⭐' });
            ctx.strokeText(thudTxt, 285, 310);
            ctx.fillStyle = '#dc2626';
            ctx.fillText(thudTxt, 285, 310);
            ctx.restore();
          }
        }

        // Bottom Name Corners for the 2 contenders
        if (loserD) {
          ctx.save();
          drawRoundedRect(ctx, 28, LOGICAL_H - 58, 175, 40, 12);
          ctx.fillStyle = 'rgba(255,255,255,0.95)';
          ctx.fill();
          ctx.strokeStyle = '#dc2626';
          ctx.lineWidth = 3;
          ctx.stroke();
          ctx.font = '900 18px system-ui, sans-serif';
          ctx.fillStyle = '#991b1b';
          ctx.textAlign = 'center';
          ctx.textBaseline = 'middle';
          ctx.fillText(loserD.shortName, 28 + 87.5, LOGICAL_H - 38);
          ctx.restore();
        }
        if (winnerD && winnerD !== loserD) {
          ctx.save();
          drawRoundedRect(ctx, LOGICAL_W - 203, LOGICAL_H - 58, 175, 40, 12);
          ctx.fillStyle = 'rgba(255,255,255,0.95)';
          ctx.fill();
          ctx.strokeStyle = '#16a34a';
          ctx.lineWidth = 3;
          ctx.stroke();
          ctx.font = '900 18px system-ui, sans-serif';
          ctx.fillStyle = '#14532d';
          ctx.textAlign = 'center';
          ctx.textBaseline = 'middle';
          ctx.fillText(winnerD.shortName, LOGICAL_W - 203 + 87.5, LOGICAL_H - 38);
          ctx.restore();
        }

        ctx.restore();
        rafId = requestAnimationFrame(render);
        return;
      }

      // ============================================================
      // STANDARD SCHOOLYARD VIEW (IDLE / DANCING / FAKE_STOP / SPOTLIGHT / TWIST_GUARD / REVEAL)
      // ============================================================
      ctx.drawImage(assets.bgYard, 0, 0, LOGICAL_W, LOGICAL_H);

      const studentScale = sim.dancers.length > 26 ? 0.72 : sim.dancers.length > 15 ? 0.84 : 0.98;
      const chairH = 56 * studentScale;
      const chairW = (assets.chairRed.width / assets.chairRed.height) * chairH;
      const spriteH = 86 * studentScale;

      type RenderItem = { y: number; zBias: number; draw: () => void };
      const items: RenderItem[] = [];

      // Chú Tư MC on right side
      items.push({
        y: 472,
        zBias: 0,
        draw: () => {
          const th = 148;
          const tw = (assets.chuTuMc.width / assets.chuTuMc.height) * th;
          const bob = sim.phase === 'DANCING' ? Math.abs(Math.sin(tSec * 8)) * -6 : 0;
          const tx = 1152;
          const ty = 472;

          ctx.fillStyle = 'rgba(15, 23, 42, 0.22)';
          ctx.beginPath();
          ctx.ellipse(tx, ty + 2, tw * 0.42, 8, 0, 0, Math.PI * 2);
          ctx.fill();
          ctx.drawImage(assets.chuTuMc, tx - tw / 2, ty - th + bob, tw, th);

          // Speech bubble above Chú Tư
          ctx.save();
          ctx.font = '800 13px system-ui, -apple-system, sans-serif';
          const textW = ctx.measureText(mcSpeech).width;
          const bw = Math.min(265, textW + 22);
          const bh = 32;
          const bx = Math.min(LOGICAL_W - bw - 14, tx - bw / 2);
          const by = ty - th - 42 + bob;
          drawRoundedRect(ctx, bx, by, bw, bh, 12);
          ctx.fillStyle = '#ffffff';
          ctx.fill();
          ctx.lineWidth = 2;
          ctx.strokeStyle = '#ea580c';
          ctx.stroke();
          ctx.fillStyle = '#7c2d12';
          ctx.textAlign = 'center';
          ctx.textBaseline = 'middle';
          ctx.fillText(mcSpeech, bx + bw / 2, by + bh / 2 + 0.5, bw - 14);
          ctx.restore();
        },
      });

      // Red plastic chairs
      for (const c of sim.chairs) {
        items.push({
          y: c.y,
          zBias: 0,
          draw: () => {
            ctx.fillStyle = 'rgba(15, 23, 42, 0.18)';
            ctx.beginPath();
            ctx.ellipse(c.x, c.y + 1, chairW * 0.42, 5, 0, 0, Math.PI * 2);
            ctx.fill();
            ctx.drawImage(assets.chairRed, c.x - chairW / 2, c.y - chairH, chairW, chairH);
          },
        });
      }

      // Students
      for (const d of sim.dancers) {
        if (d.isLoser && (sim.phase === 'SPOTLIGHT' || sim.phase === 'TWIST_GUARD' || (sim.phase === 'REVEAL' && sim.twist !== 'CAT'))) {
          continue;
        }
        items.push({
          y: d.y,
          zBias: d.seated ? 1 : 0.5,
          draw: () => {
            const sprite = d.seated
              ? d.isGirl
                ? assets.girlSit
                : assets.boySit
              : d.isGirl
                ? assets.girlDance
                : assets.boyDance;
            const dw = (sprite.width / sprite.height) * spriteH;
            const danceBounce =
              sim.phase === 'DANCING'
                ? Math.abs(Math.sin(tSec * 9.5 + d.bobPhase)) * -11
                : sim.phase === 'IDLE'
                  ? Math.abs(Math.sin(tSec * 3.5 + d.bobPhase)) * -4
                  : 0;
            const danceTilt = sim.phase === 'DANCING' ? Math.sin(tSec * 9.5 + d.bobPhase) * 0.1 : 0;
            const yOffset = d.seated ? -8 * studentScale : danceBounce;

            if (!d.seated) {
              ctx.fillStyle = 'rgba(15, 23, 42, 0.22)';
              ctx.beginPath();
              ctx.ellipse(d.x, d.y + 2, dw * 0.34, 5.5, 0, 0, Math.PI * 2);
              ctx.fill();
            }

            ctx.save();
            ctx.translate(d.x, d.y + yOffset);
            if (!d.seated && d.facingLeft) ctx.scale(-1, 1);
            ctx.rotate(danceTilt);
            ctx.drawImage(sprite, -dw / 2, -spriteH, dw, spriteH);
            ctx.restore();

            // Name pill
            const tagFont = sim.dancers.length > 26 ? 10 : 12;
            ctx.font = `800 ${tagFont}px system-ui, -apple-system, sans-serif`;
            const tw = ctx.measureText(d.shortName).width;
            const pw = Math.max(36, tw + 12);
            const ph = tagFont + 7;
            const px = d.x - pw / 2;
            const py = d.y - spriteH + yOffset - ph - 2;

            ctx.save();
            drawRoundedRect(ctx, px, py, pw, ph, 6);
            ctx.fillStyle = d.seated ? 'rgba(220, 252, 231, 0.94)' : 'rgba(255, 255, 255, 0.94)';
            ctx.fill();
            ctx.lineWidth = 1.5;
            ctx.strokeStyle = d.seated ? '#15803d' : '#475569';
            ctx.stroke();
            ctx.fillStyle = d.seated ? '#14532d' : '#0f172a';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(d.shortName, d.x, py + ph / 2 + 0.5);
            ctx.restore();

            // Comic "Ơ... chú Tư!" bubble on a couple of students during FAKE_STOP
            if (sim.phase === 'FAKE_STOP' && d.isLoser) {
              ctx.save();
              ctx.font = '800 13px system-ui, sans-serif';
              const txt = txRef.current({
                vi: 'Ơ... chú Tư!! 😅',
                en: 'Uh... Mr. Tu!! 😅',
                zh: '咦……四叔老师!! 😅',
              });
              const bw = ctx.measureText(txt).width + 18;
              drawRoundedRect(ctx, d.x - bw / 2, py - 32, bw, 26, 10);
              ctx.fillStyle = '#fef08a';
              ctx.fill();
              ctx.strokeStyle = '#b45309';
              ctx.lineWidth = 2;
              ctx.stroke();
              ctx.fillStyle = '#7c2d12';
              ctx.textAlign = 'center';
              ctx.textBaseline = 'middle';
              ctx.fillText(txt, d.x, py - 19);
              ctx.restore();
            }
          },
        });
      }

      items.sort((a, b) => a.y - b.y || a.zBias - b.zBias);
      for (const item of items) item.draw();

      // Spotlight / Guard Twist overlay on top of schoolyard (renders ALL K losers cleanly!)
      if (sim.phase === 'SPOTLIGHT' || sim.phase === 'TWIST_GUARD' || (sim.phase === 'REVEAL' && sim.twist !== 'CAT')) {
        const loserList = sim.loserDancers.length > 0 ? sim.loserDancers : sim.loserDancer ? [sim.loserDancer] : [];
        if (loserList.length > 0) {
          const anchorY = loserList[0].y;

          if (sim.phase === 'SPOTLIGHT' || (sim.phase === 'REVEAL' && sim.twist === 'NONE')) {
            ctx.save();
            ctx.fillStyle = 'rgba(15, 23, 42, 0.54)';
            ctx.fillRect(0, 0, LOGICAL_W, LOGICAL_H);

            for (const ld of loserList) {
              const lx = ld.x;
              const ly = ld.y;
              const beamGrad = ctx.createLinearGradient(lx, 0, lx, ly + 40);
              beamGrad.addColorStop(0, 'rgba(254, 240, 138, 0.10)');
              beamGrad.addColorStop(0.65, 'rgba(254, 240, 138, 0.30)');
              beamGrad.addColorStop(1, 'rgba(250, 204, 21, 0.44)');
              ctx.fillStyle = beamGrad;
              ctx.beginPath();
              ctx.moveTo(lx - 40, 0);
              ctx.lineTo(lx + 40, 0);
              ctx.lineTo(lx + 92, ly + 32);
              ctx.lineTo(lx - 92, ly + 32);
              ctx.closePath();
              ctx.fill();

              ctx.fillStyle = 'rgba(254, 240, 138, 0.36)';
              ctx.beginPath();
              ctx.ellipse(lx, ly + 4, 62, 18, 0, 0, Math.PI * 2);
              ctx.fill();
            }
            ctx.restore();
          }

          // If TWIST_GUARD is active, draw Security Guard jogging in with extra red chairs!
          const guardArrived = (sim.phase === 'TWIST_GUARD' && sim.guardX > 400) || (sim.phase === 'REVEAL' && sim.twist === 'GUARD');
          if (sim.phase === 'TWIST_GUARD' || (sim.phase === 'REVEAL' && sim.twist === 'GUARD')) {
            const gh = 148;
            const gw = (assets.guardChair.width / assets.guardChair.height) * gh;
            const gx = sim.guardX;
            const gy = anchorY;
            const gBob = sim.phase === 'TWIST_GUARD' && !guardArrived ? Math.abs(Math.sin(tSec * 12)) * -8 : 0;
            ctx.drawImage(assets.guardChair, gx - gw / 2, gy - gh + gBob, gw, gh);

            ctx.save();
            ctx.font = '900 14px system-ui, sans-serif';
            const gMsg = txRef.current({
              vi: 'Thiếu ghế hả con? Có luôn! 🪑',
              en: 'Short on chairs? Gotcha! 🪑',
              zh: '少了一把椅子吗？马上送到！🪑',
            });
            const bw = ctx.measureText(gMsg).width + 24;
            drawRoundedRect(ctx, gx - bw / 2, gy - gh - 40, bw, 32, 12);
            ctx.fillStyle = '#dcfce7';
            ctx.fill();
            ctx.strokeStyle = '#15803d';
            ctx.lineWidth = 2.5;
            ctx.stroke();
            ctx.fillStyle = '#14532d';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(gMsg, gx, gy - gh - 23.5);
            ctx.restore();
          }

          const bigH = loserList.length > 4 ? 92 : loserList.length > 1 ? 108 : 122;
          for (const ld of loserList) {
            const lx = ld.x;
            const ly = ld.y;
            if (guardArrived) {
              ctx.drawImage(assets.chairRed, lx - chairW / 2, ly - chairH, chairW, chairH);
              const happySpr = ld.isGirl ? assets.girlSit : assets.boySit;
              const hh = Math.min(112, bigH);
              const hw = (happySpr.width / happySpr.height) * hh;
              ctx.drawImage(happySpr, lx - hw / 2, ly - hh - 8, hw, hh);
            } else {
              const sadSpr = ld.isGirl ? assets.girlSad : assets.boySad;
              const bigW = (sadSpr.width / sadSpr.height) * bigH;
              const shiver = Math.sin(tSec * 22 + ld.bobPhase) * 2.0;
              ctx.drawImage(sadSpr, lx - bigW / 2 + shiver, ly - bigH, bigW, bigH);

              ctx.save();
              ctx.font = '900 13px system-ui, sans-serif';
              const nw = ctx.measureText(ld.shortName).width + 16;
              drawRoundedRect(ctx, lx - nw / 2, ly - bigH - 28, nw, 24, 8);
              ctx.fillStyle = '#fef08a';
              ctx.fill();
              ctx.strokeStyle = '#dc2626';
              ctx.lineWidth = 2;
              ctx.stroke();
              ctx.fillStyle = '#991b1b';
              ctx.textAlign = 'center';
              ctx.textBaseline = 'middle';
              ctx.fillText(ld.shortName, lx, ly - bigH - 15.5);
              ctx.restore();
            }
          }

          if (!guardArrived) {
            const centerX = loserList.reduce((a, b) => a + b.x, 0) / loserList.length;
            ctx.save();
            const cryText =
              loserList.length > 1
                ? txRef.current({
                    vi: `Huhu... ${loserList.length} đứa mình chậm mất một nhịp! 😭`,
                    en: `Uh-oh... all ${loserList.length} of us were a split second too late! 😭`,
                    zh: `呜呜……我们 ${loserList.length} 个慢了半拍！😭`,
                  })
                : txRef.current({
                    vi: 'Huhu... chậm mất một nhịp! 😭',
                    en: 'Uh-oh... a split second too late! 😭',
                    zh: '呜呜……慢了半拍！😭',
                  });
            ctx.font = '900 15px system-ui, sans-serif';
            const cw = ctx.measureText(cryText).width + 28;
            drawRoundedRect(ctx, centerX - cw / 2, anchorY - bigH - 68, cw, 34, 14);
            ctx.fillStyle = '#ffffff';
            ctx.fill();
            ctx.lineWidth = 2.5;
            ctx.strokeStyle = '#dc2626';
            ctx.stroke();
            ctx.fillStyle = '#7f1d1d';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(cryText, centerX, anchorY - bigH - 50.5);
            ctx.restore();
          }
        }
      }

      ctx.restore(); // End DPR scale
      rafId = requestAnimationFrame(render);
    };

    rafId = requestAnimationFrame(render);
    return () => cancelAnimationFrame(rafId);
  }, [assets, mcSpeech, onPickStudent, onPickStudents, enterCutsceneButton]);

  const isRunning = phase !== 'IDLE' && phase !== 'REVEAL';
  const chairCount = Math.max(0, activePool.length - effectivePick);

  return (
    <div className="w-full flex flex-col items-center gap-3 select-none">
      <ConfettiBurst active={showConfetti} />

      {/* Main 16:9 Stage */}
      <div className="relative w-full max-w-6xl rounded-3xl overflow-hidden shadow-2xl border-4 border-orange-500/45 bg-amber-50">
        {/* Top Floating HUD (auto-hides during fullscreen anime cutscenes so title is 100% unobstructed) */}
        {phase !== 'CUTSCENE_BUTTON' && phase !== 'CUTSCENE_DUEL' && (
          <div className="absolute top-3 left-3 right-3 z-10 flex items-center justify-between gap-2 pointer-events-none">
            <div className="flex items-center gap-2">
              <span className="px-3.5 py-1.5 rounded-full bg-white/95 border-2 border-orange-500/40 text-amber-950 font-black text-xs sm:text-sm shadow">
                {tx({
                  vi: `👥 ${activePool.length} bạn trên sân (lớp ${totalCount})`,
                  en: `👥 ${activePool.length} on court (class ${totalCount})`,
                  zh: `👥 场上 ${activePool.length} 人（全班 ${totalCount}）`,
                })}
              </span>
              <span className="px-3.5 py-1.5 rounded-full bg-red-600 text-white font-black text-xs sm:text-sm shadow">
                {tx({
                  vi: `🪑 ${chairCount} ghế đỏ`,
                  en: `🪑 ${chairCount} red chairs`,
                  zh: `🪑 ${chairCount} 把红椅子`,
                })}
              </span>
            </div>

            <span className="hidden sm:inline-block px-3.5 py-1.5 rounded-full bg-slate-900/80 border border-amber-300/40 text-amber-200 font-extrabold text-xs shadow backdrop-blur-sm">
              {enableTwist
                ? tx({
                    vi: '🎭 Plot Twist: ĐANG BẬT (Bảo Vệ / Mèo Mun)',
                    en: '🎭 Plot Twist: ON (Guard / Black Cat)',
                    zh: '🎭 剧情反转：开启（保安 / 小黑猫）',
                  })
                : tx({
                    vi: '🎯 Chế độ chuẩn: 100% gọi lên bảng',
                    en: '🎯 Standard Mode: 100% calls a student',
                    zh: '🎯 标准模式：100% 抽人上台',
                  })}
            </span>
          </div>
        )}

        {/* Canvas or Loader */}
        {loadError ? (
          <div className="w-full aspect-[1280/620] flex items-center justify-center bg-amber-50 text-rose-700 font-bold p-6">
            ⚠️ {tx(loadError)}
          </div>
        ) : !assets ? (
          <div className="w-full aspect-[1280/620] flex flex-col items-center justify-center gap-3 bg-gradient-to-b from-amber-100 to-orange-50 text-amber-950">
            <div className="w-10 h-10 rounded-full border-4 border-orange-500/30 border-t-orange-500 animate-spin" />
            <p className="font-bold text-sm">
              {tx({
                vi: 'Chú Tư đang kéo loa ra sân trường...',
                en: 'Setting up the loudspeaker in the schoolyard...',
                zh: '四叔正把大喇叭拉到操场上……',
              })}
            </p>
          </div>
        ) : (
          <canvas ref={canvasRef} className="w-full h-auto block aspect-[1280/620]" />
        )}

        {/* Reveal Overlay Card (Normal Loser(s) OR Happy End Plot Twist!) */}
        {phase === 'REVEAL' && losers.length > 0 && (
          <div className="absolute top-12 left-1/2 -translate-x-1/2 z-20 w-[92%] max-w-xl rounded-3xl bg-slate-900/95 border-4 border-amber-400 shadow-[0_20px_55px_rgba(0,0,0,0.65)] p-5 text-center backdrop-blur-md text-white">
            {twistOutcome === 'GUARD' ? (
              <>
                <div className="inline-block px-3.5 py-1 rounded-full bg-emerald-500 text-white font-black text-xs uppercase tracking-wider mb-2">
                  👮‍♂️ PLOT TWIST — HAPPY END!
                </div>
                <div className="text-xl sm:text-2xl font-black text-emerald-300 mb-1">
                  {tx({
                    vi: `Bác Bảo Vệ đã cứu ${losers.map((l) => l.name).join(', ')}!`,
                    en: `The Security Guard rescued ${losers.map((l) => l.name).join(', ')}!`,
                    zh: `保安大叔救下了 ${losers.map((l) => l.name).join(', ')}！`,
                  })}
                </div>
                <p className="text-sm font-bold text-slate-200 mb-4">
                  {tx({
                    vi: 'Bác mang thêm ghế đỏ đúng lúc! Bấm chơi lại — lần này chưa chắc có ai cứu đâu nha! 😂',
                    en: 'He brought an extra chair right in time! Play again — nobody might save you next time! 😂',
                    zh: '大叔及时多搬来一把红椅子！再来一局 — 下次可不一定有人来救哦！😂',
                  })}
                </p>
                <button
                  type="button"
                  onClick={startRound}
                  className="px-6 py-2.5 rounded-full bg-gradient-to-r from-emerald-400 to-teal-500 hover:brightness-110 text-slate-950 font-black text-sm shadow-lg transition active:scale-95"
                >
                  {tx({
                    vi: '🔄 Chơi lại lượt mới ngay!',
                    en: '🔄 Play Another Round Now!',
                    zh: '🔄 立即再来一局！',
                  })}
                </button>
              </>
            ) : twistOutcome === 'CAT' ? (
              <>
                <div className="inline-block px-3.5 py-1 rounded-full bg-violet-500 text-white font-black text-xs uppercase tracking-wider mb-2">
                  {tx({
                    vi: '🐈‍⬛ PLOT TWIST — MÈO MUN CHIẾM GHẾ!',
                    en: '🐈‍⬛ PLOT TWIST — BLACK CAT TOOK THE CHAIR!',
                    zh: '🐈‍⬛ 剧情反转 — 小黑猫占了椅子！',
                  })}
                </div>
                <div className="text-xl sm:text-2xl font-black text-amber-300 mb-1">
                  {tx({
                    vi: `Mèo Mun đã cứu ${losers.map((l) => l.name).join(', ')} thoát nạn!`,
                    en: `Black Cat saved ${losers.map((l) => l.name).join(', ')} from the spotlight!`,
                    zh: `小黑猫帮 ${losers.map((l) => l.name).join(', ')} 解围啦！`,
                  })}
                </div>
                <p className="text-sm font-bold text-slate-200 mb-4">
                  {tx({
                    vi: 'Chú Tư bó tay: “Ghế này... của mèo?!” Bấm chơi lượt mới để tìm người lên bảng nào!',
                    en: 'The host is stunned: “Wait... this chair belongs to the cat?!” Play again to pick someone!',
                    zh: '主持人彻底懵了：“这把椅子……归猫所有？！”快来再来一局找出上台同学吧！',
                  })}
                </p>
                <button
                  type="button"
                  onClick={startRound}
                  className="px-6 py-2.5 rounded-full bg-gradient-to-r from-violet-400 to-fuchsia-500 hover:brightness-110 text-white font-black text-sm shadow-lg transition active:scale-95"
                >
                  {tx({
                    vi: '🔄 Chơi lại lượt mới ngay!',
                    en: '🔄 Play Another Round Now!',
                    zh: '🔄 立即再来一局！',
                  })}
                </button>
              </>
            ) : (
              <>
                <div className="inline-block px-3.5 py-1 rounded-full bg-rose-500 text-white font-black text-xs uppercase tracking-wider mb-2">
                  {losers.length > 1
                    ? tx({
                        vi: `🪑 ${losers.length} bạn lên bảng hôm nay là...`,
                        en: `🪑 Today’s ${losers.length} contestants are...`,
                        zh: `🪑 今天上台的 ${losers.length} 位同学是……`,
                      })
                    : tx({
                        vi: '🪑 Bạn lên bảng hôm nay là...',
                        en: '🪑 Today’s selected student is...',
                        zh: '🪑 今天上台的同学是……',
                      })}
                </div>
                <div className="flex flex-wrap items-center justify-center gap-2 max-h-44 overflow-y-auto my-2">
                  {losers.map((w) => (
                    <div
                      key={w.id}
                      className="px-4 py-2 rounded-2xl bg-white/10 border border-amber-300/40"
                    >
                      <div className="text-lg sm:text-xl font-black text-amber-300">{w.name}</div>
                      {w.studentCode && (
                        <div className="text-xs font-mono font-bold text-slate-400">
                          {w.studentCode}
                        </div>
                      )}
                    </div>
                  ))}
                </div>
                <p className="text-sm font-bold text-amber-100/90 mb-4">
                  {tx({
                    vi: `${activePool.length} bạn giành ${chairCount} ghế — chậm chân mất một nhịp!`,
                    en: `${activePool.length} players for ${chairCount} chairs — missed by a split second!`,
                    zh: `${activePool.length} 人抢 ${chairCount} 把椅子 — 慢了半拍！`,
                  })}
                </p>
                <button
                  type="button"
                  onClick={resetToIdle}
                  className="px-6 py-2.5 rounded-full bg-gradient-to-r from-amber-400 to-orange-500 hover:brightness-110 text-slate-950 font-black text-sm shadow-lg transition active:scale-95"
                >
                  {tx({ vi: '🪑 Lượt tiếp theo', en: '🪑 Next Round', zh: '🪑 下一轮' })}
                </button>
              </>
            )}
          </div>
        )}
      </div>

      {/* Bottom Control Bar: Start + Manual Stop + Group Size + Plot Twist Toggle */}
      <div className="w-full max-w-5xl flex flex-wrap items-center justify-center gap-2.5 bg-slate-900/85 border border-orange-400/30 backdrop-blur-md rounded-2xl px-4 py-3 text-white shadow-xl">
        <button
          type="button"
          disabled={isRunning || !assets || students.length === 0}
          onClick={startRound}
          className="px-6 py-2.5 rounded-full bg-gradient-to-r from-orange-500 via-red-500 to-amber-500 hover:brightness-110 disabled:opacity-45 text-white font-black text-sm shadow-lg shadow-orange-500/30 transition active:scale-95"
        >
          {tx({
            vi: '🎬 Bắt đầu Chiếc Ghế Cuối Cùng!',
            en: '🎬 Start The Last Chair!',
            zh: '🎬 开始终极抢椅子！',
          })}
        </button>

        {phase === 'DANCING' && (
          <button
            type="button"
            onClick={enterCutsceneButton}
            className="px-5 py-2.5 rounded-full bg-red-600 hover:bg-red-500 text-white font-black text-sm shadow-lg transition active:scale-95"
          >
            {tx({
              vi: '🔴 Bấm TẠCH! (Giành ghế ngay)',
              en: '🔴 Cut Music! (Grab Chairs)',
              zh: '🔴 立刻停音乐（开抢）',
            })}
          </button>
        )}

        {/* Group Size Selector: Cả lớp / 6 / 10 / 16 */}
        <div className="flex items-center gap-1 bg-black/40 p-1 rounded-full border border-white/15">
          {(['ALL', 6, 10, 16] as GroupSizeOption[]).map((opt) => (
            <button
              key={String(opt)}
              type="button"
              disabled={isRunning}
              onClick={() => setGroupSize(opt)}
              className={`px-3 py-1.5 rounded-full text-xs font-black transition ${
                groupSize === opt
                  ? 'bg-amber-400 text-slate-950 shadow'
                  : 'text-slate-300 hover:text-white'
              }`}
            >
              {opt === 'ALL'
                ? tx({ vi: 'Cả lớp', en: 'Full Class', zh: '全班' })
                : tx({ vi: `${opt} bạn`, en: `${opt} players`, zh: `${opt} 人` })}
            </button>
          ))}
        </div>

        {/* Plot Twist Toggle Button right below the stage! */}
        <button
          type="button"
          disabled={isRunning}
          onClick={() => setEnableTwist((v) => !v)}
          className={`px-4 py-2 rounded-full text-xs font-black border transition ${
            enableTwist
              ? 'bg-violet-600/90 border-violet-300/60 text-white shadow-md shadow-violet-500/25'
              : 'bg-white/10 border-white/20 text-slate-300 hover:bg-white/15'
          }`}
          title={tx({
            vi: 'Bật để thỉnh thoảng xuất hiện Bác Bảo Vệ hoặc Mèo Mun bất ngờ cứu học sinh!',
            en: 'Enable surprise appearances by the Security Guard or Black Cat rescuing students!',
            zh: '开启后将随机触发保安大叔或小黑猫惊喜救场剧情！',
          })}
        >
          {enableTwist
            ? tx({ vi: '🎭 Plot Twist: BẬT', en: '🎭 Plot Twist: ON', zh: '🎭 反转：开启' })
            : tx({ vi: '🎭 Plot Twist: TẮT', en: '🎭 Plot Twist: OFF', zh: '🎭 反转：关闭' })}
        </button>
      </div>
    </div>
  );
};

export default LastChairGame;
