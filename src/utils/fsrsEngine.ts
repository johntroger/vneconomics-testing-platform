import type {
  FsrsCardState,
  FsrsRating,
  FsrsReviewItem,
  WeakChapterRemediation,
} from '../types/academyPro.ts';
import type { ExamAttempt, Question } from '../types/exam.ts';

/**
 * FSRS-5 (Free Spaced Repetition Scheduler — DSR Memory Model)
 * Pure deterministic TypeScript implementation using official FSRS-4.5/5 default weights.
 * Eliminates SM-2 "Ease Hell" and schedules reviews to hit a configurable Desired Retention (default 90%).
 */

const FSRS_W = [
  0.40255, 1.18385, 3.173, 15.69105, // w0..w3: initial stability S0(1..4)
  7.1949, 0.5345, 1.4604, 0.0046, // w4..w7: difficulty params
  1.54575, 0.1192, 1.01925, // w8..w10: stability recall gain
  1.9395, 0.11, 0.29605, 2.2698, // w11..w14: post-lapse stability
  0.2315, 2.9898, // w15: hard penalty, w16: easy bonus
  0.51655, 0.6621, // w17..w18: same-day review stability
] as const;

const FSRS_DECAY = -0.5;
const FSRS_FACTOR = 19 / 81; // ensures R(S, S) = 0.90 exactly
const MS_PER_DAY = 86_400_000;

function clamp(val: number, min: number, max: number): number {
  return Math.min(max, Math.max(min, val));
}

/**
 * Current Retrievability R(t, S) in [0, 1]: probability of recall after `elapsedDays` days.
 */
export function computeRetrievability(elapsedDays: number, stability: number): number {
  const s = Math.max(0.1, stability);
  const t = Math.max(0, elapsedDays);
  return Math.pow(1 + (FSRS_FACTOR * t) / s, FSRS_DECAY);
}

/**
 * Next interval in days for target `desiredRetention` (e.g., 0.90 -> interval = S).
 */
export function computeNextIntervalDays(
  stability: number,
  desiredRetention = 0.9,
): number {
  const r = clamp(desiredRetention, 0.7, 0.98);
  const raw = (stability / FSRS_FACTOR) * (Math.pow(r, 1 / FSRS_DECAY) - 1);
  return Math.max(1, Math.round(raw));
}

function initDifficulty(rating: FsrsRating): number {
  const d0 = FSRS_W[4] - Math.exp(FSRS_W[5] * (rating - 1)) + 1;
  return clamp(d0, 1, 10);
}

function nextDifficulty(d: number, rating: FsrsRating): number {
  const delta = -FSRS_W[6] * (rating - 3);
  const dNext = d + delta * ((10 - d) / 9);
  const d0Easy = initDifficulty(4);
  // Mean reversion toward initial difficulty to prevent permanent drift
  const reverted = FSRS_W[7] * d0Easy + (1 - FSRS_W[7]) * dNext;
  return clamp(reverted, 1, 10);
}

function nextRecallStability(
  d: number,
  s: number,
  r: number,
  rating: FsrsRating,
): number {
  const hardPenalty = rating === 2 ? FSRS_W[15] : 1;
  const easyBonus = rating === 4 ? FSRS_W[16] : 1;
  const gain =
    Math.exp(FSRS_W[8]) *
    (11 - d) *
    Math.pow(Math.max(0.1, s), -FSRS_W[9]) *
    (Math.exp(FSRS_W[10] * (1 - r)) - 1) *
    hardPenalty *
    easyBonus;
  return Math.max(0.1, s * (1 + gain));
}

function nextForgetStability(d: number, s: number, r: number): number {
  const nextS =
    FSRS_W[11] *
    Math.pow(d, -FSRS_W[12]) *
    (Math.pow(Math.max(0.1, s) + 1, FSRS_W[13]) - 1) *
    Math.exp(FSRS_W[14] * (1 - r));
  return clamp(nextS, 0.1, s);
}

/**
 * Advance a card's FSRS-5 memory state after a review rating (1=Again, 2=Hard, 3=Good, 4=Easy).
 */
export function reviewFsrsCard(
  prev: FsrsCardState | undefined,
  cardId: string,
  rating: FsrsRating,
  nowMs = Date.now(),
  desiredRetention = 0.9,
): { nextState: FsrsCardState; intervalDays: number; retrievability: number } {
  const nowIso = new Date(nowMs).toISOString();

  if (!prev || prev.reps === 0) {
    const s0 = Math.max(0.1, FSRS_W[rating - 1]);
    const d0 = initDifficulty(rating);
    const intervalDays = rating === 1 ? 0 : computeNextIntervalDays(s0, desiredRetention);
    const dueMs =
      rating === 1 ? nowMs + 10 * 60 * 1000 : nowMs + intervalDays * MS_PER_DAY;
    return {
      nextState: {
        cardId,
        stability: Number(s0.toFixed(3)),
        difficulty: Number(d0.toFixed(3)),
        reps: 1,
        lapses: rating === 1 ? 1 : 0,
        lastReviewAt: nowIso,
        dueAt: new Date(dueMs).toISOString(),
        lastRating: rating,
      },
      intervalDays,
      retrievability: 1,
    };
  }

  const lastMs = Date.parse(prev.lastReviewAt) || nowMs;
  const elapsedDays = Math.max(0, (nowMs - lastMs) / MS_PER_DAY);
  const r = computeRetrievability(elapsedDays, prev.stability);
  const dNext = nextDifficulty(prev.difficulty, rating);

  let sNext: number;
  if (elapsedDays < 1) {
    // Same-day review adjustment (FSRS-5 short-term stability)
    sNext = Math.max(
      0.1,
      prev.stability * Math.exp(FSRS_W[17] * (rating - 3 + FSRS_W[18])),
    );
  } else if (rating === 1) {
    sNext = nextForgetStability(dNext, prev.stability, r);
  } else {
    sNext = nextRecallStability(dNext, prev.stability, r, rating);
  }

  const intervalDays =
    rating === 1 ? 0 : computeNextIntervalDays(sNext, desiredRetention);
  const dueMs =
    rating === 1 ? nowMs + 10 * 60 * 1000 : nowMs + intervalDays * MS_PER_DAY;

  return {
    nextState: {
      cardId,
      stability: Number(sNext.toFixed(3)),
      difficulty: Number(dNext.toFixed(3)),
      reps: prev.reps + 1,
      lapses: prev.lapses + (rating === 1 ? 1 : 0),
      lastReviewAt: nowIso,
      dueAt: new Date(dueMs).toISOString(),
      lastRating: rating,
    },
    intervalDays,
    retrievability: Number(r.toFixed(4)),
  };
}

/**
 * Preview next intervals for all 4 buttons (Again / Hard / Good / Easy) to display on buttons.
 */
export function previewFsrsIntervals(
  prev: FsrsCardState | undefined,
  cardId: string,
  nowMs = Date.now(),
  desiredRetention = 0.9,
): Record<FsrsRating, number> {
  return {
    1: reviewFsrsCard(prev, cardId, 1, nowMs, desiredRetention).intervalDays,
    2: reviewFsrsCard(prev, cardId, 2, nowMs, desiredRetention).intervalDays,
    3: reviewFsrsCard(prev, cardId, 3, nowMs, desiredRetention).intervalDays,
    4: reviewFsrsCard(prev, cardId, 4, nowMs, desiredRetention).intervalDays,
  };
}

/**
 * Build an interleaved micro-deck (max 15 items) prioritized by lowest Retrievability R(t),
 * interleaving across chapters so learners practice discrimination instead of rote blocking.
 */
export function buildInterleavedReviewDeck(
  items: FsrsReviewItem[],
  nowMs = Date.now(),
  maxCount = 15,
): FsrsReviewItem[] {
  const scored = items
    .map((item) => {
      const dueMs = item.state?.dueAt ? Date.parse(item.state.dueAt) : 0;
      const isDue = !item.state || dueMs <= nowMs;
      const lastMs = item.state?.lastReviewAt ? Date.parse(item.state.lastReviewAt) : nowMs;
      const elapsedDays = Math.max(0, (nowMs - lastMs) / MS_PER_DAY);
      const retrievability = item.state
        ? computeRetrievability(elapsedDays, item.state.stability)
        : 0.5;
      return { item, isDue, retrievability };
    })
    .filter((entry) => entry.isDue)
    .sort((a, b) => a.retrievability - b.retrievability);

  // Group by chapter and interleave round-robin
  const buckets = new Map<string, FsrsReviewItem[]>();
  for (const { item } of scored) {
    const key = (item.chapterCategory || item.classId || 'general').trim();
    const list = buckets.get(key) ?? [];
    list.push(item);
    buckets.set(key, list);
  }

  const interleaved: FsrsReviewItem[] = [];
  const queues = Array.from(buckets.values());
  while (interleaved.length < maxCount && queues.some((q) => q.length > 0)) {
    for (const q of queues) {
      const next = q.shift();
      if (next && interleaved.length < maxCount) {
        interleaved.push(next);
      }
    }
  }
  return interleaved;
}

/**
 * Extract weak chapters (< 60% accuracy) from a submitted exam attempt for 1-click LMS remediation.
 */
export function extractWeakChaptersForRemediation(
  attempt: ExamAttempt,
  questions: Question[],
  thresholdPercent = 60,
): WeakChapterRemediation[] {
  const qMap = new Map(questions.map((q) => [q.id, q]));
  const stats = new Map<
    string,
    { correct: number; total: number; bloomCounts: Record<string, number> }
  >();

  for (const snap of attempt.assignedQuestions) {
    const q = qMap.get(snap.questionId);
    const chapter = (snap.chapterCategory || q?.chapterCategory || 'General').trim();
    const ans = attempt.answers[snap.questionId];
    const earned = ans ? ans.earnedPoints : 0;
    const isFull = snap.maxPoints > 0 && earned >= snap.maxPoints - 1e-6;

    const bucket = stats.get(chapter) ?? { correct: 0, total: 0, bloomCounts: {} };
    bucket.total += 1;
    if (isFull) {
      bucket.correct += 1;
    } else if (q?.bloomLevel) {
      bucket.bloomCounts[q.bloomLevel] = (bucket.bloomCounts[q.bloomLevel] ?? 0) + 1;
    }
    stats.set(chapter, bucket);
  }

  const weak: WeakChapterRemediation[] = [];
  for (const [chapter, s] of stats.entries()) {
    const pct = s.total > 0 ? Math.round((s.correct / s.total) * 100) : 100;
    if (pct < thresholdPercent) {
      const topBloom = Object.entries(s.bloomCounts).sort((a, b) => b[1] - a[1])[0]?.[0];
      weak.push({
        chapter,
        bloomLevel: topBloom,
        correctCount: s.correct,
        totalCount: s.total,
        accuracyPercent: pct,
      });
    }
  }
  return weak.sort((a, b) => a.accuracyPercent - b.accuracyPercent);
}
