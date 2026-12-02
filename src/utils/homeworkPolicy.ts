import type { Exam, HomeworkScorePolicy } from '../types/exam.ts';

export function computePolicyScore(
  scores: number[],
  policy: HomeworkScorePolicy = 'HIGHEST'
): number {
  if (!scores.length) return 0;
  const clean = scores.filter((s) => Number.isFinite(s));
  if (!clean.length) return 0;
  if (policy === 'LATEST') {
    return Number(clean[clean.length - 1].toFixed(2));
  }
  if (policy === 'AVERAGE') {
    const avg = clean.reduce((acc, v) => acc + v, 0) / clean.length;
    return Number(avg.toFixed(2));
  }
  return Number(Math.max(...clean).toFixed(2));
}

export function isHomeworkDeadlinePassed(
  exam: Pick<Exam, 'scheduledEndAt' | 'status'>,
  nowMs = Date.now()
): boolean {
  if (exam.status === 'CLOSED') return true;
  if (!exam.scheduledEndAt) return false;
  const endMs = new Date(exam.scheduledEndAt).getTime();
  return Number.isFinite(endMs) && nowMs > endMs;
}

export function canRetakeHomework(
  exam: Pick<Exam, 'examMode' | 'maxAttempts' | 'scheduledEndAt' | 'status'>,
  attemptsUsed: number,
  nowMs = Date.now()
): boolean {
  if ((exam.examMode ?? 'PROCTORED') !== 'HOMEWORK') return false;
  if (isHomeworkDeadlinePassed(exam, nowMs)) return false;
  const max = exam.maxAttempts ?? 1;
  if (max === 0) return true;
  return attemptsUsed < max;
}

export function formatCountdownMmSs(totalSeconds: number): string {
  const safe = Math.max(0, Math.floor(totalSeconds));
  const mins = Math.floor(safe / 60);
  const secs = safe % 60;
  return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
}

export type NoiseZone = 'QUIET' | 'DISCUSSION' | 'LOUD';

export function classifyNoiseLevel(levelPercent: number, thresholdPercent = 70): NoiseZone {
  if (levelPercent >= thresholdPercent) return 'LOUD';
  if (levelPercent >= Math.max(25, Math.round(thresholdPercent * 0.55))) return 'DISCUSSION';
  return 'QUIET';
}
