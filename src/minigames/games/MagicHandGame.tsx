import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import {
  Award,
  Camera,
  CheckCircle2,
  FlipHorizontal2,
  Hand,
  HelpCircle,
  Plus,
  RotateCcw,
  Settings,
  Sparkles,
  Trash2,
  VideoOff,
  X,
  XCircle,
} from 'lucide-react';
import { FilesetResolver, HandLandmarker } from '@mediapipe/tasks-vision';
import { ConfettiBurst } from '../../components/game/ConfettiBurst';
import {
  playBalloonPop,
  playWheelTick,
  playWinnerFanfare,
  unlockGameAudio,
} from '../../utils/gameAudio';
import { cryptoShuffle } from '../rosterStorage';
import type { MinigameProps, RosterStudent } from '../types';
import { useTranslation } from '../../i18n';

const CANVAS_W = 1280;
const CANVAS_H = 720;
const QUESTIONS_STORAGE_KEY = 'vne_magic_hand_questions_v1';
const HAND_MODEL_URL =
  'https://storage.googleapis.com/mediapipe-models/hand_landmarker/hand_landmarker/float16/1/hand_landmarker.task';

const PET_KEYS = ['panda', 'frog', 'pig', 'cat', 'bear', 'chick'] as const;
type PetKey = (typeof PET_KEYS)[number];

const ASSET_URLS: Record<'bg' | PetKey, string> = {
  bg: '/assets/minigames/ban-tay-than-ky/bg.jpg',
  panda: '/assets/minigames/ban-tay-than-ky/pet-panda.png',
  frog: '/assets/minigames/ban-tay-than-ky/pet-frog.png',
  pig: '/assets/minigames/ban-tay-than-ky/pet-pig.png',
  cat: '/assets/minigames/ban-tay-than-ky/pet-cat.png',
  bear: '/assets/minigames/ban-tay-than-ky/pet-bear.png',
  chick: '/assets/minigames/ban-tay-than-ky/pet-chick.png',
};

interface QuickQuizItem {
  id: string;
  question: string;
  options: [string, string, string, string];
  correctIdx: 0 | 1 | 2 | 3;
}

const DEFAULT_QUESTIONS_I18N: Array<{
  id: string;
  question: { vi: string; en: string; zh: string };
  options: [
    { vi: string; en: string; zh: string },
    { vi: string; en: string; zh: string },
    { vi: string; en: string; zh: string },
    { vi: string; en: string; zh: string },
  ];
  correctIdx: 0 | 1 | 2 | 3;
}> = [
  {
    id: 'mh_q1',
    question: {
      vi: 'Mặt trời mọc ở hướng nào?',
      en: 'Which direction does the sun rise in?',
      zh: '太阳从哪个方向升起？',
    },
    options: [
      { vi: 'Hướng Đông', en: 'East', zh: '东方' },
      { vi: 'Hướng Tây', en: 'West', zh: '西方' },
      { vi: 'Hướng Nam', en: 'South', zh: '南方' },
      { vi: 'Hướng Bắc', en: 'North', zh: '北方' },
    ],
    correctIdx: 0,
  },
  {
    id: 'mh_q2',
    question: {
      vi: 'Một năm thường có bao nhiêu tháng có 31 ngày?',
      en: 'How many months in a year have 31 days?',
      zh: '一年中有几个月有 31 天？',
    },
    options: [
      { vi: '5 tháng', en: '5 months', zh: '5 个月' },
      { vi: '6 tháng', en: '6 months', zh: '6 个月' },
      { vi: '7 tháng', en: '7 months', zh: '7 个月' },
      { vi: '8 tháng', en: '8 months', zh: '8 个月' },
    ],
    correctIdx: 2,
  },
  {
    id: 'mh_q3',
    question: {
      vi: 'Thủ đô của Việt Nam là thành phố nào?',
      en: 'Which city is the capital of Vietnam?',
      zh: '越南的首都是哪座城市？',
    },
    options: [
      { vi: 'Đà Nẵng', en: 'Da Nang', zh: '岘港' },
      { vi: 'TP. Hồ Chí Minh', en: 'Ho Chi Minh City', zh: '胡志明市' },
      { vi: 'Huế', en: 'Hue', zh: '顺化' },
      { vi: 'Hà Nội', en: 'Hanoi', zh: '河内' },
    ],
    correctIdx: 3,
  },
];

function getDefaultQuestions(
  txFn: <T>(variants: { vi: T; en: T; zh?: T }) => T,
): QuickQuizItem[] {
  return DEFAULT_QUESTIONS_I18N.map((q) => ({
    id: q.id,
    question: txFn(q.question),
    options: [
      txFn(q.options[0]),
      txFn(q.options[1]),
      txFn(q.options[2]),
      txFn(q.options[3]),
    ],
    correctIdx: q.correctIdx,
  }));
}

function loadSavedQuestions(
  txFn: <T>(variants: { vi: T; en: T; zh?: T }) => T,
): QuickQuizItem[] {
  try {
    const raw = localStorage.getItem(QUESTIONS_STORAGE_KEY);
    if (!raw) return getDefaultQuestions(txFn);
    const parsed = JSON.parse(raw) as QuickQuizItem[];
    return Array.isArray(parsed) && parsed.length > 0 ? parsed : getDefaultQuestions(txFn);
  } catch {
    return getDefaultQuestions(txFn);
  }
}

function saveQuestions(list: QuickQuizItem[]): void {
  try {
    localStorage.setItem(QUESTIONS_STORAGE_KEY, JSON.stringify(list));
  } catch {
    // Ignore storage error
  }
}

interface PetEntity {
  student: RosterStudent;
  pet: PetKey;
  gridX: number;
  gridY: number;
  x: number;
  y: number;
  scale: number;
  bobPhase: number;
  swirlAngle: number;
  swirlRadius: number;
  isWinner: boolean;
  winnerOrder: number;
}

type StagePhase = 'IDLE' | 'SPINNING' | 'REVEALED';

const FINGER_EMOJI: Record<number, string> = {
  0: '✊',
  1: '☝️',
  2: '✌️',
  3: '🤟',
  4: '🖖',
  5: '✋',
};

/** Count extended fingers (0..5) from 21 MediaPipe hand landmarks */
function countExtendedFingers(lm: Array<{ x: number; y: number; z: number }>): number {
  if (!lm || lm.length < 21) return 0;
  let count = 0;

  // Thumb: compare distance from tip(4) to pinky MCP(17) vs IP(3) to pinky MCP(17)
  const distSq = (a: { x: number; y: number }, b: { x: number; y: number }) =>
    (a.x - b.x) * (a.x - b.x) + (a.y - b.y) * (a.y - b.y);
  if (distSq(lm[4], lm[17]) > distSq(lm[3], lm[17]) * 1.12) {
    count++;
  }

  // Index(8 vs 6), Middle(12 vs 10), Ring(16 vs 14), Pinky(20 vs 18)
  const fingerPairs: Array<[number, number]> = [
    [8, 6],
    [12, 10],
    [16, 14],
    [20, 18],
  ];
  for (const [tip, pip] of fingerPairs) {
    if (lm[tip].y < lm[pip].y - 0.025) {
      count++;
    }
  }
  return count;
}

function buildPetEntities(students: RosterStudent[]): PetEntity[] {
  const list = students.slice(0, 42);
  const n = list.length;
  if (n === 0) return [];

  let cols = Math.min(9, n);
  if (n <= 8) cols = n;
  else if (n <= 18) cols = Math.ceil(n / 2);
  else if (n <= 27) cols = Math.ceil(n / 3);
  else cols = Math.ceil(n / 4);

  const rows = Math.ceil(n / cols);
  const padX = 85;
  const usableW = CANVAS_W - padX * 2;
  const topY = rows <= 2 ? 255 : rows === 3 ? 210 : 180;
  const botY = 610;
  const cellW = usableW / Math.max(1, cols);
  const cellH = (botY - topY) / Math.max(1, rows);

  return list.map((student, i) => {
    const r = Math.floor(i / cols);
    const c = i % cols;
    const rowItems = r === rows - 1 ? n - r * cols : cols;
    const rowOffset = ((cols - rowItems) * cellW) / 2;
    const gx = padX + rowOffset + c * cellW + cellW / 2;
    const gy = topY + r * cellH + cellH * 0.45;
    return {
      student,
      pet: PET_KEYS[i % PET_KEYS.length],
      gridX: gx,
      gridY: gy,
      x: gx,
      y: gy,
      scale: 1,
      bobPhase: Math.random() * Math.PI * 2,
      swirlAngle: (i / Math.max(1, n)) * Math.PI * 2,
      swirlRadius: 90 + (i % 5) * 48,
      isWinner: false,
      winnerOrder: 0,
    };
  });
}

export const MagicHandGame: React.FC<MinigameProps> = ({
  students,
  muted,
  onPickStudent,
  onPickStudents,
}) => {
  const { tx } = useTranslation();
  const canvasRef = useRef<HTMLCanvasElement | null>(null);
  const videoRef = useRef<HTMLVideoElement | null>(null);
  const handOverlayRef = useRef<HTMLCanvasElement | null>(null);
  const imagesRef = useRef<Partial<Record<'bg' | PetKey, HTMLImageElement>>>({});
  const handLandmarkerRef = useRef<HandLandmarker | null>(null);
  const streamRef = useRef<MediaStream | null>(null);
  const detectRafRef = useRef<number | null>(null);
  const spinTimeoutRef = useRef<number | null>(null);

  const [phase, setPhase] = useState<StagePhase>('IDLE');
  const [statusBannerMsg, setStatusBannerMsg] = useState<{ vi: string; en: string; zh: string }>({
    vi: '✋ Bật Camera AI và giơ 1–5 ngón tay để chọn học sinh!',
    en: '✋ Enable AI Camera and hold up 1–5 fingers to pick students!',
    zh: '✋ 开启 AI 摄像头并伸出 1–5 根手指即可抽取学生！',
  });
  const [cameraActive, setCameraActive] = useState(false);
  const [cameraLoading, setCameraLoading] = useState(false);
  const [cameraError, setCameraError] = useState('');
  const [mirrored, setMirrored] = useState(true);
  const [holdSec, setHoldSec] = useState<number>(1.0);
  const [detectedFingers, setDetectedFingers] = useState<number | null>(null);
  const [holdProgress, setHoldProgress] = useState<number>(0);
  const [fistHoldProgress, setFistHoldProgress] = useState<number>(0);
  const [waitingResetHand, setWaitingResetHand] = useState(false);

  const [selectedWinners, setSelectedWinners] = useState<RosterStudent[]>([]);
  const [confetti, setConfetti] = useState(false);

  // Built-in Quick Quiz state (zero conflict with Stage Winner Modal!)
  const [questions, setQuestions] = useState<QuickQuizItem[]>(() => loadSavedQuestions(tx));
  const [activeQuizIdx, setActiveQuizIdx] = useState<number | null>(null);
  const [chosenOptIdx, setChosenOptIdx] = useState<number | null>(null);
  const [settingsOpen, setSettingsOpen] = useState(false);

  const phaseRef = useRef<StagePhase>('IDLE');
  const petsRef = useRef<PetEntity[]>([]);
  const holdRef = useRef<{
    fingers: number;
    sinceMs: number;
    fistSinceMs: number;
    cooldownUntil: number;
    needReset: boolean;
  }>({
    fingers: 0,
    sinceMs: 0,
    fistSinceMs: 0,
    cooldownUntil: 0,
    needReset: false,
  });
  const holdSecRef = useRef<number>(1.0);
  holdSecRef.current = holdSec;
  const mutedRef = useRef<boolean>(muted);
  mutedRef.current = muted;

  const activeStudents = useMemo(() => students.slice(0, 42), [students]);

  // Preload farm background & 6 chibi pet sprites
  useEffect(() => {
    (Object.keys(ASSET_URLS) as Array<'bg' | PetKey>).forEach((k) => {
      const img = new Image();
      img.src = ASSET_URLS[k];
      img.onload = () => {
        imagesRef.current[k] = img;
      };
    });
  }, []);

  // Rebuild pet grid when student list updates
  useEffect(() => {
    petsRef.current = buildPetEntities(activeStudents);
    if (phaseRef.current !== 'SPINNING') {
      phaseRef.current = 'IDLE';
      setPhase('IDLE');
      setSelectedWinners([]);
    }
  }, [activeStudents]);

  const resetToIdle = useCallback((byFist = false) => {
    if (spinTimeoutRef.current !== null) {
      window.clearTimeout(spinTimeoutRef.current);
      spinTimeoutRef.current = null;
    }
    petsRef.current.forEach((p) => {
      p.isWinner = false;
      p.winnerOrder = 0;
    });
    phaseRef.current = 'IDLE';
    setPhase('IDLE');
    setSelectedWinners([]);
    setActiveQuizIdx(null);
    setChosenOptIdx(null);
    holdRef.current.needReset = false;
    holdRef.current.fistSinceMs = 0;
    setFistHoldProgress(0);
    setWaitingResetHand(false);
    if (byFist && !mutedRef.current) {
      void unlockGameAudio();
      playWheelTick();
    }
    setStatusBannerMsg(
      byFist
        ? {
            vi: '✊ Đã tự động mở lượt mới! Giơ 1–5 ngón tay để chọn học sinh',
            en: '✊ New round ready! Hold up 1–5 fingers to pick students',
            zh: '✊ 已自动开启新一轮！伸出 1–5 根手指选择学生',
          }
        : {
            vi: '✋ Đã sẵn sàng! Giơ 1–5 ngón tay trước Camera (hoặc bấm số 1–5 bên dưới)',
            en: '✋ Ready! Show 1–5 fingers to Camera (or click numbers 1–5 below)',
            zh: '✋ 准备就绪！面对摄像头伸出 1–5 根手指（或点击下方数字 1–5）',
          },
    );
  }, []);

  const triggerPickCount = useCallback(
    (countRaw: number) => {
      const pool = petsRef.current;
      if (pool.length === 0 || phaseRef.current === 'SPINNING') return;
      void unlockGameAudio();

      const k = Math.max(1, Math.min(5, Math.min(countRaw, pool.length)));
      if (spinTimeoutRef.current !== null) window.clearTimeout(spinTimeoutRef.current);

      pool.forEach((p) => {
        p.isWinner = false;
        p.winnerOrder = 0;
      });
      setSelectedWinners([]);
      setActiveQuizIdx(null);
      setChosenOptIdx(null);

      phaseRef.current = 'SPINNING';
      setPhase('SPINNING');
      setStatusBannerMsg({
        vi: `✨ Đang chọn ngẫu nhiên ${k} bạn...`,
        en: `✨ Randomly picking ${k} student(s)...`,
        zh: `✨ 正在随机抽取 ${k} 位同学……`,
      });
      if (!muted) playWheelTick();

      const shuffled = cryptoShuffle(pool.map((_, i) => i));
      const winIndices = shuffled.slice(0, k);

      spinTimeoutRef.current = window.setTimeout(() => {
        winIndices.forEach((idx, order) => {
          const p = petsRef.current[idx];
          if (p) {
            p.isWinner = true;
            p.winnerOrder = order;
          }
        });
        const picked = winIndices
          .map((idx) => petsRef.current[idx]?.student)
          .filter((s): s is RosterStudent => Boolean(s));

        phaseRef.current = 'REVEALED';
        setPhase('REVEALED');
        setSelectedWinners(picked);
        setStatusBannerMsg(
          picked.length > 1
            ? {
                vi: `🎉 Đã chọn ${picked.length} bạn! Nắm chặt tay ✊ để chơi lượt mới, hoặc Chốt & Cộng điểm`,
                en: `🎉 Selected ${picked.length} students! Clench fist ✊ for a new round, or Commit & Award`,
                zh: `🎉 已选中 ${picked.length} 位同学！握紧拳头 ✊ 开启下一轮，或确认并加分`,
              }
            : {
                vi: `🎉 Xin chúc mừng ${picked[0]?.name ?? ''}! Nắm chặt tay ✊ để chơi lượt mới, hoặc Chốt & Cộng điểm`,
                en: `🎉 Congrats ${picked[0]?.name ?? ''}! Clench fist ✊ for a new round, or Commit & Award`,
                zh: `🎉 恭喜 ${picked[0]?.name ?? ''}！握紧拳头 ✊ 开启下一轮，或确认并加分`,
              },
        );
        setConfetti(true);
        window.setTimeout(() => setConfetti(false), 3200);
        if (!muted) playWinnerFanfare();

        // Require fist/hand-down before accepting next AI gesture
        holdRef.current.needReset = true;
        holdRef.current.cooldownUntil = performance.now() + 1400;
        setWaitingResetHand(true);
        setHoldProgress(0);
      }, 1750);
    },
    [muted],
  );

  // Commit selected winners to MinigameStageLayout (marks Called + opens PointAwardModal -> Class Ledger)
  const handleCommitAndAward = () => {
    if (selectedWinners.length === 0) return;
    if (selectedWinners.length > 1 && onPickStudents) {
      onPickStudents(selectedWinners);
    } else if (selectedWinners[0]) {
      onPickStudent(selectedWinners[0]);
    }
  };

  // Stop webcam cleanly
  const stopCamera = useCallback(() => {
    if (detectRafRef.current !== null) {
      cancelAnimationFrame(detectRafRef.current);
      detectRafRef.current = null;
    }
    if (streamRef.current) {
      streamRef.current.getTracks().forEach((t) => t.stop());
      streamRef.current = null;
    }
    if (videoRef.current) {
      videoRef.current.srcObject = null;
    }
    setCameraActive(false);
    setDetectedFingers(null);
    setHoldProgress(0);
    setFistHoldProgress(0);
  }, []);

  const cameraMountedRef = useRef(true);
  useEffect(() => {
    cameraMountedRef.current = true;
    return () => {
      cameraMountedRef.current = false;
      stopCamera();
      if (spinTimeoutRef.current !== null) window.clearTimeout(spinTimeoutRef.current);
      if (handLandmarkerRef.current) {
        try {
          handLandmarkerRef.current.close();
        } catch {
          // Ignore
        }
        handLandmarkerRef.current = null;
      }
    };
  }, [stopCamera]);

  const startCameraAI = async () => {
    setCameraLoading(true);
    setCameraError('');
    try {
      const stream = await navigator.mediaDevices.getUserMedia({
        video: { width: { ideal: 640 }, height: { ideal: 480 }, facingMode: 'user' },
        audio: false,
      });
      if (!cameraMountedRef.current) {
        stream.getTracks().forEach((t) => t.stop());
        return;
      }
      streamRef.current = stream;

      if (!handLandmarkerRef.current) {
        const vision = await FilesetResolver.forVisionTasks('/mediapipe/wasm');
        if (!cameraMountedRef.current) {
          stream.getTracks().forEach((t) => t.stop());
          streamRef.current = null;
          return;
        }
        try {
          handLandmarkerRef.current = await HandLandmarker.createFromOptions(vision, {
            baseOptions: { modelAssetPath: HAND_MODEL_URL, delegate: 'GPU' },
            runningMode: 'VIDEO',
            numHands: 1,
          });
        } catch {
          handLandmarkerRef.current = await HandLandmarker.createFromOptions(vision, {
            baseOptions: { modelAssetPath: HAND_MODEL_URL, delegate: 'CPU' },
            runningMode: 'VIDEO',
            numHands: 1,
          });
        }
        if (!cameraMountedRef.current) {
          try {
            handLandmarkerRef.current?.close();
          } catch {
            // Ignore
          }
          handLandmarkerRef.current = null;
          stream.getTracks().forEach((t) => t.stop());
          streamRef.current = null;
          return;
        }
      }

      setCameraActive(true);
      setStatusBannerMsg({
        vi: '✋ Camera AI đã bật! Giơ 1–5 ngón tay giữ 1 giây để chọn học sinh',
        en: '✋ AI Camera ON! Hold up 1–5 fingers for 1 second to pick students',
        zh: '✋ AI 摄像头已开启！伸出 1–5 根手指保持 1 秒即可点名',
      });

      // Wait a tick for <video> element to mount
      window.setTimeout(() => {
        const vid = videoRef.current;
        if (!vid || !streamRef.current) return;
        vid.srcObject = streamRef.current;
        void vid.play();

        let lastVideoTime = -1;
        const detectLoop = () => {
          const v = videoRef.current;
          const lm = handLandmarkerRef.current;
          const ov = handOverlayRef.current;
          if (!v || !lm || !streamRef.current) return;

          if (v.readyState >= 2 && v.currentTime !== lastVideoTime) {
            lastVideoTime = v.currentTime;
            const nowMs = performance.now();
            const res = lm.detectForVideo(v, nowMs);

            // Draw cute green hand dots on PiP overlay
            if (ov) {
              const octx = ov.getContext('2d');
              if (octx) {
                octx.clearRect(0, 0, ov.width, ov.height);
                const firstHand = res.landmarks?.[0];
                if (firstHand) {
                  octx.fillStyle = '#34d399';
                  for (const pt of firstHand) {
                    const px = (mirrored ? 1 - pt.x : pt.x) * ov.width;
                    const py = pt.y * ov.height;
                    octx.beginPath();
                    octx.arc(px, py, 3, 0, Math.PI * 2);
                    octx.fill();
                  }
                }
              }
            }

            const firstHand = res.landmarks?.[0];
            if (!firstHand) {
              setDetectedFingers(null);
              holdRef.current.fingers = 0;
              holdRef.current.sinceMs = 0;
              holdRef.current.fistSinceMs = 0;
              setHoldProgress(0);
              setFistHoldProgress(0);
              if (holdRef.current.needReset && nowMs > holdRef.current.cooldownUntil) {
                holdRef.current.needReset = false;
                setWaitingResetHand(false);
              }
            } else {
              const fingers = countExtendedFingers(firstHand);
              setDetectedFingers(fingers);

              if (fingers === 0) {
                // Closed fist: if currently REVEALED, hold ~0.6s to auto-start a fresh round!
                holdRef.current.fingers = 0;
                holdRef.current.sinceMs = 0;
                setHoldProgress(0);

                if (phaseRef.current === 'REVEALED' && nowMs > holdRef.current.cooldownUntil) {
                  if (holdRef.current.fistSinceMs === 0) {
                    holdRef.current.fistSinceMs = nowMs;
                    setFistHoldProgress(0.05);
                  } else {
                    const fistHeldMs = nowMs - holdRef.current.fistSinceMs;
                    const pct = Math.min(1, fistHeldMs / 600);
                    setFistHoldProgress(pct);
                    if (pct >= 1) {
                      holdRef.current.fistSinceMs = 0;
                      holdRef.current.cooldownUntil = nowMs + 700;
                      setFistHoldProgress(0);
                      resetToIdle(true);
                    }
                  }
                } else {
                  holdRef.current.fistSinceMs = 0;
                  setFistHoldProgress(0);
                  if (holdRef.current.needReset && nowMs > holdRef.current.cooldownUntil) {
                    holdRef.current.needReset = false;
                    setWaitingResetHand(false);
                  }
                }
              } else {
                holdRef.current.fistSinceMs = 0;
                setFistHoldProgress(0);

                if (
                  fingers >= 1 &&
                  fingers <= 5 &&
                  !holdRef.current.needReset &&
                  phaseRef.current !== 'SPINNING' &&
                  nowMs > holdRef.current.cooldownUntil
                ) {
                  if (holdRef.current.fingers !== fingers) {
                    holdRef.current.fingers = fingers;
                    holdRef.current.sinceMs = nowMs;
                    setHoldProgress(0);
                  } else {
                    const heldMs = nowMs - holdRef.current.sinceMs;
                    const targetMs = holdSecRef.current * 1000;
                    const pct = Math.min(1, heldMs / targetMs);
                    setHoldProgress(pct);
                    if (pct >= 1) {
                      holdRef.current.fingers = 0;
                      holdRef.current.sinceMs = 0;
                      setHoldProgress(0);
                      triggerPickCount(fingers);
                    }
                  }
                }
              }
            }
          }
          detectRafRef.current = requestAnimationFrame(detectLoop);
        };
        detectRafRef.current = requestAnimationFrame(detectLoop);
      }, 80);
    } catch (err) {
      stopCamera();
      setCameraError(
        err instanceof Error
          ? tx({
              vi: `Không thể bật Camera AI: ${err.message}`,
              en: `Cannot start AI Camera: ${err.message}`,
              zh: `无法启动 AI 摄像头：${err.message}`,
            })
          : tx({
              vi: 'Không thể truy cập Webcam. Bạn vẫn có thể bấm số 1–5 bên dưới để chơi!',
              en: 'Cannot access Webcam. You can still click numbers 1–5 below to play!',
              zh: '无法访问摄像头。您仍可点击下方数字 1–5 进行抽签！',
            }),
      );
    } finally {
      setCameraLoading(false);
    }
  };

  // Main 60fps Farm Canvas Animation Loop
  useEffect(() => {
    const canvas = canvasRef.current;
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let rafId = 0;
    let lastTs = performance.now();

    const drawPetCard = (
      pet: PetEntity,
      cx: number,
      cy: number,
      avatarSize: number,
      highlight: boolean,
    ) => {
      ctx.save();
      const img = imagesRef.current[pet.pet];
      if (highlight) {
        ctx.shadowColor = 'rgba(250, 204, 21, 0.9)';
        ctx.shadowBlur = 28;
      }
      if (img) {
        ctx.drawImage(img, cx - avatarSize / 2, cy - avatarSize / 2, avatarSize, avatarSize);
      } else {
        ctx.fillStyle = '#fde047';
        ctx.beginPath();
        ctx.arc(cx, cy, avatarSize * 0.42, 0, Math.PI * 2);
        ctx.fill();
      }
      ctx.shadowBlur = 0;

      // Dark rounded name badge right below pet face (matching reference video!)
      const label = pet.student.name;
      ctx.font = highlight
        ? '900 20px system-ui, -apple-system, sans-serif'
        : '800 11.5px system-ui, -apple-system, sans-serif';
      const maxW = highlight ? 280 : 112;
      let display = label;
      while (ctx.measureText(display).width > maxW - 14 && display.length > 4) {
        display = `${display.slice(0, -2)}…`;
      }
      const tw = ctx.measureText(display).width;
      const pw = Math.max(highlight ? 140 : 72, tw + (highlight ? 28 : 14));
      const ph = highlight ? 40 : 22;
      const rx = cx - pw / 2;
      const ry = cy + avatarSize * 0.44;

      ctx.fillStyle = highlight ? '#1e1b4b' : 'rgba(30, 41, 59, 0.88)';
      ctx.strokeStyle = highlight ? '#fbbf24' : 'rgba(255,255,255,0.28)';
      ctx.lineWidth = highlight ? 3 : 1.2;
      ctx.beginPath();
      ctx.roundRect(rx, ry, pw, ph, highlight ? 14 : 8);
      ctx.fill();
      ctx.stroke();

      ctx.fillStyle = highlight ? '#fef08a' : '#ffffff';
      ctx.textAlign = 'center';
      ctx.textBaseline = 'middle';
      ctx.fillText(display, cx, ry + ph / 2 + 0.5);
      ctx.restore();
    };

    const render = (now: number) => {
      const dt = Math.min(0.05, (now - lastTs) / 1000);
      lastTs = now;

      // 1. Farm Meadow Background
      const bgImg = imagesRef.current.bg;
      if (bgImg) {
        ctx.drawImage(bgImg, 0, 0, CANVAS_W, CANVAS_H);
      } else {
        ctx.fillStyle = '#38bdf8';
        ctx.fillRect(0, 0, CANVAS_W, CANVAS_H);
      }

      const pets = petsRef.current;
      const curPhase = phaseRef.current;
      const winCount = pets.filter((p) => p.isWinner).length;

      // 2. Update target positions per phase
      for (let i = 0; i < pets.length; i++) {
        const p = pets[i];
        p.bobPhase += dt * (curPhase === 'SPINNING' ? 9 : 2.6);

        let tx = p.gridX;
        let ty = p.gridY;
        let tScale = 1;

        if (curPhase === 'SPINNING') {
          p.swirlAngle += dt * (3.8 + (i % 3) * 0.6);
          tx = CANVAS_W / 2 + Math.cos(p.swirlAngle) * (p.swirlRadius * 1.45);
          ty = CANVAS_H / 2 + Math.sin(p.swirlAngle) * (p.swirlRadius * 0.72);
          tScale = 0.92;
        } else if (curPhase === 'REVEALED') {
          if (p.isWinner) {
            const spacing = winCount === 1 ? 0 : winCount <= 3 ? 290 : 220;
            tx = CANVAS_W / 2 + (p.winnerOrder - (winCount - 1) / 2) * spacing;
            ty = CANVAS_H * 0.48;
            tScale = winCount === 1 ? 2.15 : winCount <= 3 ? 1.55 : 1.25;
          } else {
            // Gently scatter non-winners to outer ring so winners own center stage!
            const ang = (i / Math.max(1, pets.length)) * Math.PI * 2;
            tx = CANVAS_W / 2 + Math.cos(ang) * 530;
            ty = CANVAS_H / 2 + Math.sin(ang) * 260;
            tScale = 0.56;
          }
        }

        const lerp = Math.min(1, dt * (curPhase === 'SPINNING' ? 7 : 5.5));
        p.x += (tx - p.x) * lerp;
        p.y += (ty - p.y) * lerp;
        p.scale += (tScale - p.scale) * lerp;
      }

      // 3. Draw non-winners first, then winners on top
      const baseSize = pets.length > 26 ? 68 : pets.length > 16 ? 80 : 92;
      for (const p of pets) {
        if (curPhase === 'REVEALED' && p.isWinner) continue;
        const bob = Math.sin(p.bobPhase) * 4;
        ctx.save();
        if (curPhase === 'REVEALED') ctx.globalAlpha = 0.72;
        drawPetCard(p, p.x, p.y + bob, baseSize * p.scale, false);
        ctx.restore();
      }

      if (curPhase === 'REVEALED') {
        for (const p of pets) {
          if (!p.isWinner) continue;
          const bob = Math.sin(p.bobPhase) * 6;
          drawPetCard(p, p.x, p.y + bob, baseSize * p.scale, true);
        }
      }

      rafId = requestAnimationFrame(render);
    };

    rafId = requestAnimationFrame(render);
    return () => cancelAnimationFrame(rafId);
  }, []);

  const activeQuiz = activeQuizIdx !== null ? questions[activeQuizIdx] ?? null : null;

  return (
    <div className="flex-1 flex flex-col items-center justify-center gap-3 p-3 sm:p-4 max-w-6xl w-full mx-auto">
      <ConfettiBurst active={confetti} />

      {/* Main 16:9 Pet Farm + Camera AI Stage */}
      <div className="relative w-full aspect-[16/9] rounded-3xl overflow-hidden border-2 border-emerald-300/45 shadow-[0_24px_65px_rgba(0,0,0,0.55)] bg-sky-500">
        <canvas
          ref={canvasRef}
          width={CANVAS_W}
          height={CANVAS_H}
          className="w-full h-full block"
        />

        {/* Top-left Settings Gear Button */}
        <button
          type="button"
          onClick={() => setSettingsOpen(true)}
          className="absolute top-3 left-3 z-20 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-indigo-700 shadow-lg flex items-center justify-center transition hover:rotate-45"
          title={tx({
            vi: 'Cài đặt câu hỏi & độ nhạy Camera AI',
            en: 'Quiz Questions & AI Camera Sensitivity',
            zh: '题库设置与 AI 摄像头灵敏度',
          })}
        >
          <Settings className="w-5 h-5" />
        </button>

        {/* Top-center Status Banner */}
        <div className="absolute top-3 left-1/2 -translate-x-1/2 z-20 px-5 py-2 rounded-full bg-indigo-950/80 backdrop-blur-md border border-white/25 text-white text-xs sm:text-sm font-extrabold shadow-lg max-w-[60%] truncate">
          {tx(statusBannerMsg)}
        </div>

        {/* Top-right Quick Question Pills (Câu 1, Câu 2, Câu 3...) */}
        <div className="absolute top-3 right-3 z-20 flex flex-wrap justify-end gap-1.5 max-w-[30%]">
          {questions.map((q, idx) => (
            <button
              key={q.id}
              type="button"
              onClick={() => {
                setActiveQuizIdx(idx);
                setChosenOptIdx(null);
              }}
              className={`px-3 py-1.5 rounded-full text-xs font-extrabold shadow-md border transition flex items-center gap-1 ${
                activeQuizIdx === idx
                  ? 'bg-amber-400 text-slate-950 border-amber-200'
                  : 'bg-white/90 hover:bg-white text-slate-800 border-slate-200'
              }`}
            >
              <HelpCircle className="w-3.5 h-3.5 text-indigo-600" />{' '}
              {tx({ vi: `Câu ${idx + 1}`, en: `Q${idx + 1}`, zh: `第 ${idx + 1} 题` })}
            </button>
          ))}
        </div>

        {/* Hold-to-Confirm Gesture Ring Overlay */}
        {cameraActive && detectedFingers !== null && detectedFingers >= 1 && holdProgress > 0 && phase !== 'SPINNING' && (
          <div className="absolute bottom-24 left-1/2 -translate-x-1/2 z-20 px-5 py-2.5 rounded-2xl bg-slate-950/85 backdrop-blur-md border-2 border-emerald-400 text-white shadow-2xl flex items-center gap-3">
            <span className="text-2xl">{FINGER_EMOJI[detectedFingers]}</span>
            <div className="space-y-1 min-w-[170px]">
              <div className="text-xs font-black text-emerald-300">
                {tx({
                  vi: `Giữ ${detectedFingers} ngón — Chọn ${detectedFingers} bạn!`,
                  en: `Hold ${detectedFingers} fingers — Pick ${detectedFingers}!`,
                  zh: `保持 ${detectedFingers} 根手指 — 抽取 ${detectedFingers} 人！`,
                })}
              </div>
              <div className="w-full h-2 rounded-full bg-white/20 overflow-hidden">
                <div
                  className="h-full bg-gradient-to-r from-emerald-400 to-amber-400 transition-all duration-75"
                  style={{ width: `${Math.round(holdProgress * 100)}%` }}
                />
              </div>
            </div>
          </div>
        )}

        {/* Fist Hold-to-Reset Overlay */}
        {cameraActive && phase === 'REVEALED' && fistHoldProgress > 0 && (
          <div className="absolute bottom-24 left-1/2 -translate-x-1/2 z-40 px-5 py-2.5 rounded-2xl bg-slate-950/90 backdrop-blur-md border-2 border-amber-400 text-white shadow-2xl flex items-center gap-3">
            <span className="text-2xl">✊</span>
            <div className="space-y-1 min-w-[180px]">
              <div className="text-xs font-black text-amber-300">
                {tx({
                  vi: 'Giữ nắm tay — Chơi lượt mới!',
                  en: 'Hold fist — Start new round!',
                  zh: '保持握拳 — 开启新一轮！',
                })}
              </div>
              <div className="w-full h-2 rounded-full bg-white/20 overflow-hidden">
                <div
                  className="h-full bg-gradient-to-r from-amber-400 to-rose-400 transition-all duration-75"
                  style={{ width: `${Math.round(fistHoldProgress * 100)}%` }}
                />
              </div>
            </div>
          </div>
        )}

        {/* Revealed Winners Action Pill (Zero-conflict 2-step Commit & Award!) */}
        {phase === 'REVEALED' && selectedWinners.length > 0 && !activeQuiz && (
          <div className="absolute bottom-4 left-1/2 -translate-x-1/2 z-20 flex flex-wrap items-center justify-center gap-2 bg-slate-950/80 backdrop-blur-md border border-amber-300/50 rounded-2xl px-4 py-2.5 shadow-2xl">
            <button
              type="button"
              onClick={handleCommitAndAward}
              className="px-5 py-2 rounded-xl bg-gradient-to-r from-rose-500 to-amber-500 hover:from-rose-400 hover:to-amber-400 text-white font-black text-xs sm:text-sm flex items-center gap-1.5 shadow-lg"
            >
              <Award className="w-4 h-4" />{' '}
              {tx({
                vi: `🌸 Chốt & Cộng điểm (${selectedWinners.length} bạn)`,
                en: `🌸 Commit & Award Points (${selectedWinners.length})`,
                zh: `🌸 确认并加分（${selectedWinners.length} 人）`,
              })}
            </button>
            <button
              type="button"
              onClick={() => resetToIdle(false)}
              className="px-4 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold text-xs flex items-center gap-1.5"
            >
              <RotateCcw className="w-3.5 h-3.5" />{' '}
              {tx({
                vi: 'Lượt mới (hoặc nắm tay ✊)',
                en: 'New Round (or fist ✊)',
                zh: '下一轮（或握拳 ✊）',
              })}
            </button>
          </div>
        )}

        {/* Bottom-right Picture-in-Picture Camera AI Widget */}
        <div className="absolute bottom-3 right-3 z-20 w-36 sm:w-44 aspect-[4/3] rounded-2xl overflow-hidden border-2 border-white/75 bg-slate-950/85 shadow-2xl flex flex-col items-center justify-center">
          {cameraActive ? (
            <>
              <video
                ref={videoRef}
                playsInline
                muted
                className={`w-full h-full object-cover ${mirrored ? '-scale-x-100' : ''}`}
              />
              <canvas
                ref={handOverlayRef}
                width={176}
                height={132}
                className="absolute inset-0 w-full h-full pointer-events-none"
              />
              <div className="absolute top-1.5 left-1.5 px-2 py-0.5 rounded-md bg-emerald-500/90 text-slate-950 text-[10px] font-black flex items-center gap-1">
                <span className="w-1.5 h-1.5 rounded-full bg-white animate-pulse" /> AI Tracking
              </div>
              <div className="absolute bottom-1.5 left-1.5 right-1.5 flex items-center justify-between text-[10px] font-black text-white">
                <span className="px-2 py-0.5 rounded-md bg-slate-950/75">
                  {detectedFingers === null
                    ? tx({ vi: 'Đưa tay lên', en: 'Raise hand', zh: '请举手' })
                    : phase === 'REVEALED'
                      ? tx({
                          vi: '✊ Nắm tay = Lượt mới',
                          en: '✊ Fist = New round',
                          zh: '✊ 握拳 = 下一轮',
                        })
                      : waitingResetHand
                        ? tx({
                            vi: '✊ Hạ / Nắm tay',
                            en: '✊ Lower / Fist',
                            zh: '✊ 放下 / 握拳',
                          })
                        : tx({
                            vi: `${FINGER_EMOJI[detectedFingers]} ${detectedFingers} ngón`,
                            en: `${FINGER_EMOJI[detectedFingers]} ${detectedFingers} fingers`,
                            zh: `${FINGER_EMOJI[detectedFingers]} ${detectedFingers} 根手指`,
                          })}
                </span>
                <button
                  type="button"
                  onClick={stopCamera}
                  className="p-1 rounded-md bg-rose-600/90 hover:bg-rose-500 text-white"
                  title={tx({ vi: 'Tắt Camera', en: 'Turn off Camera', zh: '关闭摄像头' })}
                >
                  <VideoOff className="w-3 h-3" />
                </button>
              </div>
            </>
          ) : (
            <button
              type="button"
              disabled={cameraLoading}
              onClick={() => void startCameraAI()}
              className="w-full h-full flex flex-col items-center justify-center gap-1.5 p-2 text-white hover:bg-white/10 transition"
            >
              <Camera className="w-6 h-6 text-emerald-400" />
              <span className="text-[11px] font-extrabold text-center leading-tight">
                {cameraLoading
                  ? tx({ vi: 'Đang tải AI...', en: 'Loading AI...', zh: '正在加载 AI...' })
                  : tx({ vi: 'Bật Camera AI', en: 'Enable AI Camera', zh: '开启 AI 摄像头' })}
              </span>
            </button>
          )}
        </div>

        {/* Built-in Quiz Overlay (does not conflict with Winner Modal!) */}
        {activeQuiz && (
          <div className="absolute inset-0 z-30 bg-slate-950/75 backdrop-blur-sm flex items-center justify-center p-4">
            <div className="bg-white text-slate-900 rounded-3xl border-4 border-amber-400 shadow-2xl w-full max-w-xl p-5 sm:p-6 space-y-4">
              <div className="flex items-start justify-between gap-3">
                <div>
                  <span className="px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-700 text-xs font-black">
                    {tx({
                      vi: `Câu hỏi #${(activeQuizIdx ?? 0) + 1}`,
                      en: `Question #${(activeQuizIdx ?? 0) + 1}`,
                      zh: `第 ${(activeQuizIdx ?? 0) + 1} 题`,
                    })}
                  </span>
                  {selectedWinners.length > 0 && (
                    <span className="ml-2 text-xs font-bold text-rose-600">
                      {tx({ vi: 'Dành cho:', en: 'For:', zh: '作答学生：' })}{' '}
                      {selectedWinners.map((w) => w.name).join(', ')}
                    </span>
                  )}
                </div>
                <button
                  type="button"
                  onClick={() => setActiveQuizIdx(null)}
                  className="p-1 rounded-xl hover:bg-slate-100 text-slate-500"
                >
                  <X className="w-5 h-5" />
                </button>
              </div>

              <h3 className="text-lg sm:text-xl font-black text-slate-900 leading-snug">
                {activeQuiz.question}
              </h3>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                {activeQuiz.options.map((opt, oIdx) => {
                  const isChosen = chosenOptIdx === oIdx;
                  const isCorrect = activeQuiz.correctIdx === oIdx;
                  const revealed = chosenOptIdx !== null;
                  let cls = 'bg-slate-50 hover:bg-indigo-50 border-slate-200 text-slate-800';
                  if (revealed && isCorrect) {
                    cls = 'bg-emerald-100 border-emerald-500 text-emerald-900 ring-2 ring-emerald-400';
                  } else if (revealed && isChosen && !isCorrect) {
                    cls = 'bg-rose-100 border-rose-500 text-rose-900';
                  }
                  return (
                    <button
                      key={oIdx}
                      type="button"
                      onClick={() => {
                        setChosenOptIdx(oIdx);
                        if (!muted) {
                          if (oIdx === activeQuiz.correctIdx) playWinnerFanfare();
                          else playBalloonPop();
                        }
                      }}
                      className={`p-3 rounded-2xl border-2 text-left text-sm font-bold flex items-center gap-2.5 transition ${cls}`}
                    >
                      <span className="w-7 h-7 rounded-lg bg-indigo-600 text-white font-black text-xs flex items-center justify-center shrink-0">
                        {String.fromCharCode(65 + oIdx)}
                      </span>
                      <span className="flex-1">{opt}</span>
                      {revealed && isCorrect && <CheckCircle2 className="w-5 h-5 text-emerald-600 shrink-0" />}
                      {revealed && isChosen && !isCorrect && <XCircle className="w-5 h-5 text-rose-600 shrink-0" />}
                    </button>
                  );
                })}
              </div>

              <div className="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-100">
                <button
                  type="button"
                  onClick={() => setActiveQuizIdx(null)}
                  className="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold"
                >
                  {tx({ vi: 'Đóng câu hỏi', en: 'Close Question', zh: '关闭题目' })}
                </button>
                {selectedWinners.length > 0 && (
                  <button
                    type="button"
                    onClick={() => {
                      setActiveQuizIdx(null);
                      handleCommitAndAward();
                    }}
                    className="px-5 py-2 rounded-xl bg-gradient-to-r from-rose-500 to-amber-500 hover:from-rose-400 hover:to-amber-400 text-white text-xs font-black flex items-center gap-1.5 shadow"
                  >
                    <Award className="w-4 h-4" />{' '}
                    {tx({
                      vi: '🌸 Chốt & Cộng điểm vào Sổ Lớp',
                      en: '🌸 Commit & Award to Class Ledger',
                      zh: '🌸 确认并记入班级积分册',
                    })}
                  </button>
                )}
              </div>
            </div>
          </div>
        )}
      </div>

      {cameraError && (
        <div className="w-full px-4 py-2 rounded-xl bg-rose-500/20 border border-rose-400/40 text-rose-100 text-xs font-bold">
          ⚠️ {cameraError}
        </div>
      )}

      {/* Bottom Manual Fallback & Gesture Guide Bar */}
      <div className="w-full flex flex-wrap items-center justify-between gap-3 bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl px-4 py-3">
        <div className="flex items-center gap-2 text-xs font-bold text-white/90">
          <Hand className="w-4 h-4 text-emerald-400 shrink-0" />
          <span>
            {tx({ vi: 'Giơ', en: 'Hold up', zh: '伸出' })}{' '}
            <strong>{tx({ vi: '1–5 ngón', en: '1–5 fingers', zh: '1–5 根手指' })}</strong> (
            {tx({ vi: `giữ ${holdSec}s`, en: `hold ${holdSec}s`, zh: `保持 ${holdSec} 秒` })})
            {tx({
              vi: ' để chọn · ',
              en: ' to pick · ',
              zh: ' 进行点名 · ',
            })}
            <strong>
              {tx({ vi: '✊ Nắm chặt tay', en: '✊ Clench fist', zh: '✊ 握紧拳头' })}
            </strong>{' '}
            {tx({ vi: 'để chơi lượt mới:', en: 'for a new round:', zh: '开启下一轮：' })}
          </span>
        </div>

        <div className="flex flex-wrap items-center gap-1.5">
          {[1, 2, 3, 4, 5].map((n) => (
            <button
              key={n}
              type="button"
              disabled={phase === 'SPINNING' || activeStudents.length === 0}
              onClick={() => triggerPickCount(n)}
              className="px-3.5 py-2 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-slate-950 font-black text-xs shadow flex items-center gap-1 disabled:opacity-40 transition active:scale-95"
            >
              <span>{FINGER_EMOJI[n]}</span>
              <span>{tx({ vi: `Chọn ${n}`, en: `Pick ${n}`, zh: `选 ${n} 人` })}</span>
            </button>
          ))}
          {cameraActive && (
            <button
              type="button"
              onClick={() => setMirrored((m) => !m)}
              className="p-2 rounded-xl bg-white/15 hover:bg-white/25 text-white"
              title={tx({ vi: 'Lật gương Camera', en: 'Mirror Camera', zh: '镜像翻转画面' })}
            >
              <FlipHorizontal2 className="w-4 h-4" />
            </button>
          )}
          <button
            type="button"
            onClick={() => resetToIdle(false)}
            className="px-3 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold flex items-center gap-1"
          >
            <Sparkles className="w-3.5 h-3.5" />{' '}
            {tx({ vi: 'Làm mới', en: 'Reset', zh: '重置' })}
          </button>
        </div>
      </div>

      {/* Settings Modal: Questions + Gesture Sensitivity */}
      {settingsOpen && (
        <div className="fixed inset-0 z-50 bg-slate-950/65 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white text-slate-900 rounded-3xl border border-slate-200 shadow-2xl w-full max-w-2xl max-h-[88vh] flex flex-col overflow-hidden">
            <div className="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
              <h3 className="text-base font-black flex items-center gap-2">
                <Settings className="w-5 h-5 text-indigo-600" />
                {tx({
                  vi: 'Cài đặt Câu hỏi & Camera AI',
                  en: 'Quiz & AI Camera Settings',
                  zh: '题目与 AI 摄像头设置',
                })}
              </h3>
              <button
                type="button"
                onClick={() => setSettingsOpen(false)}
                className="p-1.5 rounded-xl hover:bg-slate-100 text-slate-500"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            <div className="p-5 overflow-y-auto space-y-5 flex-1">
              {/* Gesture Hold Duration */}
              <div className="bg-indigo-50/70 border border-indigo-200 rounded-2xl p-3.5 flex flex-wrap items-center justify-between gap-2">
                <div>
                  <div className="text-xs font-extrabold text-indigo-950">
                    {tx({
                      vi: 'Thời gian giữ ngón tay để xác nhận (chống nhận nhầm)',
                      en: 'Finger Hold Duration (prevents accidental triggers)',
                      zh: '手势确认停留时间（防止误触发）',
                    })}
                  </div>
                  <div className="text-[11px] text-indigo-700">
                    {tx({
                      vi: 'Giữ yên số ngón tay trong khoảng này để AI kích hoạt chọn tên.',
                      en: 'Hold the finger count steady for this duration to trigger student selection.',
                      zh: '保持手势稳定达到该时长，AI 将自动触发点名。',
                    })}
                  </div>
                </div>
                <div className="flex gap-1.5">
                  {[0.7, 1.0, 1.4].map((sec) => (
                    <button
                      key={sec}
                      type="button"
                      onClick={() => setHoldSec(sec)}
                      className={`px-3 py-1.5 rounded-xl text-xs font-black ${
                        holdSec === sec
                          ? 'bg-indigo-600 text-white'
                          : 'bg-white text-indigo-700 border border-indigo-200'
                      }`}
                    >
                      {sec}s
                    </button>
                  ))}
                </div>
              </div>

              {/* Question Editor */}
              <div className="space-y-3">
                <div className="flex items-center justify-between">
                  <h4 className="text-sm font-black text-slate-900">
                    {tx({
                      vi: `Bộ Câu hỏi nhanh (${questions.length} câu)`,
                      en: `Quick Quiz Deck (${questions.length} questions)`,
                      zh: `课堂快问集（${questions.length} 题）`,
                    })}
                  </h4>
                  <button
                    type="button"
                    onClick={() => {
                      const next: QuickQuizItem[] = [
                        ...questions,
                        {
                          id: `mh_q_${Date.now().toString(36)}`,
                          question: tx({
                            vi: `Câu hỏi mới #${questions.length + 1}`,
                            en: `New Question #${questions.length + 1}`,
                            zh: `新题目 #${questions.length + 1}`,
                          }),
                          options: [
                            tx({ vi: 'Đáp án A', en: 'Option A', zh: '选项 A' }),
                            tx({ vi: 'Đáp án B', en: 'Option B', zh: '选项 B' }),
                            tx({ vi: 'Đáp án C', en: 'Option C', zh: '选项 C' }),
                            tx({ vi: 'Đáp án D', en: 'Option D', zh: '选项 D' }),
                          ],
                          correctIdx: 0,
                        },
                      ];
                      setQuestions(next);
                      saveQuestions(next);
                    }}
                    className="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold flex items-center gap-1"
                  >
                    <Plus className="w-3.5 h-3.5" />{' '}
                    {tx({ vi: 'Thêm câu hỏi', en: 'Add Question', zh: '添加题目' })}
                  </button>
                </div>

                {questions.map((q, qIdx) => (
                  <div
                    key={q.id}
                    className="p-3.5 rounded-2xl border border-slate-200 bg-slate-50 space-y-2.5"
                  >
                    <div className="flex items-center justify-between gap-2">
                      <span className="text-xs font-black text-indigo-700">
                        {tx({ vi: `Câu ${qIdx + 1}:`, en: `Question ${qIdx + 1}:`, zh: `第 ${qIdx + 1} 题：` })}
                      </span>
                      {questions.length > 1 && (
                        <button
                          type="button"
                          onClick={() => {
                            const next = questions.filter((x) => x.id !== q.id);
                            setQuestions(next);
                            saveQuestions(next);
                          }}
                          className="text-rose-500 hover:text-rose-700 p-1"
                          title={tx({ vi: 'Xóa câu hỏi', en: 'Delete question', zh: '删除题目' })}
                        >
                          <Trash2 className="w-4 h-4" />
                        </button>
                      )}
                    </div>
                    <input
                      type="text"
                      value={q.question}
                      onChange={(e) => {
                        const next = questions.map((item) =>
                          item.id === q.id ? { ...item, question: e.target.value } : item,
                        );
                        setQuestions(next);
                        saveQuestions(next);
                      }}
                      className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold"
                    />
                    <div className="grid grid-cols-2 gap-2">
                      {q.options.map((opt, oIdx) => (
                        <input
                          key={oIdx}
                          type="text"
                          value={opt}
                          onChange={(e) => {
                            const next = questions.map((item) => {
                              if (item.id !== q.id) return item;
                              const opts = [...item.options] as [string, string, string, string];
                              opts[oIdx] = e.target.value;
                              return { ...item, options: opts };
                            });
                            setQuestions(next);
                            saveQuestions(next);
                          }}
                          placeholder={`${tx({ vi: 'Đáp án', en: 'Option', zh: '选项' })} ${String.fromCharCode(65 + oIdx)}`}
                          className="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-xs"
                        />
                      ))}
                    </div>
                    <label className="flex items-center gap-2 text-xs font-bold text-slate-700">
                      <span>{tx({ vi: 'Đáp án đúng:', en: 'Correct Answer:', zh: '正确答案：' })}</span>
                      <select
                        value={q.correctIdx}
                        onChange={(e) => {
                          const next = questions.map((item) =>
                            item.id === q.id
                              ? { ...item, correctIdx: Number(e.target.value) as 0 | 1 | 2 | 3 }
                              : item,
                          );
                          setQuestions(next);
                          saveQuestions(next);
                        }}
                        className="px-2.5 py-1 rounded-lg border border-slate-200 bg-white font-black"
                      >
                        <option value={0}>A</option>
                        <option value={1}>B</option>
                        <option value={2}>C</option>
                        <option value={3}>D</option>
                      </select>
                    </label>
                  </div>
                ))}
              </div>
            </div>

            <div className="px-5 py-3 border-t border-slate-100 flex justify-end">
              <button
                type="button"
                onClick={() => setSettingsOpen(false)}
                className="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold"
              >
                {tx({
                  vi: 'Xong & Quay lại sân khấu',
                  en: 'Done & Back to Stage',
                  zh: '完成并返回舞台',
                })}
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

export default MagicHandGame;
