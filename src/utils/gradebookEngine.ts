import { tx } from '../i18n/i18nService.ts';

export type GradeRoundingStep = 0.1 | 0.25 | 0.5;
export type BonusIntegrationMode = 'ADD_TO_PROCESS' | 'WEIGHTED_COLUMN';

export interface GradebookExamColumn {
  id: string;
  examId: string;
  label: string;
  weight: number;
}

export interface GradebookConfig {
  attendanceWeight: number;
  bonusMode: BonusIntegrationMode;
  bonusWeight: number;
  bonusConversionDivisor: number;
  bonusMaxScore: number;
  attendanceBaseScore: number;
  deductPerUnexcused: number;
  deductPerExcused: number;
  deductPerLate: number;
  banAbsencePercent: number;
  countExcusedInBan: boolean;
  roundingStep: GradeRoundingStep;
  allowCodeOnlyLookup: boolean;
  examColumns: GradebookExamColumn[];
}

export interface StudentAttendanceAgg {
  present: number;
  late: number;
  excused: number;
  unexcused: number;
}

export interface StudentPointsAgg {
  rewardPoints: number;
  penaltyPoints: number;
  netPoints: number;
  entryCount?: number;
}

export interface GradebookRosterStudent {
  studentCode: string;
  lastName?: string;
  firstName?: string;
  fullName: string;
  className?: string;
  dob?: string;
  email?: string;
}

export interface ComputedGradeRow {
  studentCode: string;
  fullName: string;
  className: string;
  present: number;
  late: number;
  excused: number;
  unexcused: number;
  absentPercent: number;
  isBanned: boolean;
  attendanceScore: number;
  netPoints: number;
  bonusScore: number;
  examScores: Record<string, number | null>;
  rawFinalScore: number;
  finalScore: number;
  classification: string;
}

export const DEFAULT_GRADEBOOK_CONFIG: GradebookConfig = {
  attendanceWeight: 10,
  bonusMode: 'ADD_TO_PROCESS',
  bonusWeight: 0,
  bonusConversionDivisor: 10,
  bonusMaxScore: 2,
  attendanceBaseScore: 10,
  deductPerUnexcused: 1.5,
  deductPerExcused: 0.5,
  deductPerLate: 0.25,
  banAbsencePercent: 20,
  countExcusedInBan: true,
  roundingStep: 0.1,
  allowCodeOnlyLookup: false,
  examColumns: [],
};

export function clampScore10(value: number): number {
  if (!Number.isFinite(value)) return 0;
  return Math.max(0, Math.min(10, value));
}

export function roundGrade(value: number, step: GradeRoundingStep): number {
  const clamped = clampScore10(value);
  if (step === 0.5) {
    return Number((Math.round(clamped * 2) / 2).toFixed(1));
  }
  if (step === 0.25) {
    return Number((Math.round(clamped * 4) / 4).toFixed(2));
  }
  return Number((Math.round(clamped * 10) / 10).toFixed(1));
}

export function normalizeDobInput(raw: string): string {
  const s = raw.trim();
  if (!s) return '';
  const isoMatch = s.match(/^(\d{4})[-/](\d{1,2})[-/](\d{1,2})$/);
  if (isoMatch) {
    return `${isoMatch[1]}-${isoMatch[2].padStart(2, '0')}-${isoMatch[3].padStart(2, '0')}`;
  }
  const vnMatch = s.match(/^(\d{1,2})[-/](\d{1,2})[-/](\d{4})$/);
  if (vnMatch) {
    return `${vnMatch[3]}-${vnMatch[2].padStart(2, '0')}-${vnMatch[1].padStart(2, '0')}`;
  }
  return s.toLowerCase();
}

export function computeTotalWeight(config: GradebookConfig): number {
  const att = Math.max(0, Number(config.attendanceWeight) || 0);
  const bonus =
    config.bonusMode === 'WEIGHTED_COLUMN' ? Math.max(0, Number(config.bonusWeight) || 0) : 0;
  const exams = (config.examColumns || []).reduce(
    (sum, col) => sum + Math.max(0, Number(col.weight) || 0),
    0,
  );
  return Number((att + bonus + exams).toFixed(2));
}

export function classifyGrade(finalScore: number, isBanned: boolean): string {
  if (isBanned) return tx({ vi: 'Cấm thi', en: 'Exam Barred', zh: '禁考' });
  if (finalScore >= 9.0) return tx({ vi: 'Xuất sắc', en: 'Excellent', zh: '优秀' });
  if (finalScore >= 8.0) return tx({ vi: 'Giỏi', en: 'Very Good', zh: '良好' });
  if (finalScore >= 7.0) return tx({ vi: 'Khá', en: 'Good', zh: '中等偏上' });
  if (finalScore >= 5.0) return tx({ vi: 'Trung bình', en: 'Average', zh: '及格' });
  return tx({ vi: 'Yếu', en: 'Weak', zh: '不及格' });
}

export function computeStudentGradeRow(
  student: GradebookRosterStudent,
  attendance: StudentAttendanceAgg | undefined,
  totalSessions: number,
  points: StudentPointsAgg | undefined,
  examScoresByExamId: Record<string, Record<string, number>>,
  config: GradebookConfig,
): ComputedGradeRow {
  const code = student.studentCode.trim().toUpperCase();
  const present = attendance?.present ?? 0;
  const late = attendance?.late ?? 0;
  const excused = attendance?.excused ?? 0;
  const unexcused = attendance?.unexcused ?? 0;

  const absentSessions = config.countExcusedInBan ? excused + unexcused : unexcused;
  const absentPercent =
    totalSessions > 0 ? Number(((absentSessions / totalSessions) * 100).toFixed(1)) : 0;
  const isBanned = totalSessions > 0 && absentPercent > config.banAbsencePercent;

  const rawAttendance =
    config.attendanceBaseScore -
    unexcused * config.deductPerUnexcused -
    excused * config.deductPerExcused -
    late * config.deductPerLate;
  const attendanceScore = Number(clampScore10(rawAttendance).toFixed(2));

  const netPoints = Number((points?.netPoints ?? 0).toFixed(2));
  const divisor = Math.max(0.1, Number(config.bonusConversionDivisor) || 10);
  const maxBonus = Math.max(0, Number(config.bonusMaxScore) || 0);
  const rawConvertedBonus = netPoints > 0 ? netPoints / divisor : 0;
  const bonusScore = Number(
    Math.min(config.bonusMode === 'WEIGHTED_COLUMN' ? 10 : maxBonus, rawConvertedBonus).toFixed(2),
  );

  const examScores: Record<string, number | null> = {};
  let weightedSum = attendanceScore * Math.max(0, config.attendanceWeight);
  let activeWeight = Math.max(0, config.attendanceWeight);

  if (config.bonusMode === 'WEIGHTED_COLUMN') {
    const bw = Math.max(0, config.bonusWeight);
    weightedSum += clampScore10(bonusScore) * bw;
    activeWeight += bw;
  }

  for (const col of config.examColumns || []) {
    const w = Math.max(0, Number(col.weight) || 0);
    const sc = examScoresByExamId[col.examId]?.[code];
    const scoreValue = typeof sc === 'number' && Number.isFinite(sc) ? clampScore10(sc) : null;
    examScores[col.id] = scoreValue;
    weightedSum += (scoreValue ?? 0) * w;
    activeWeight += w;
  }

  let rawTotal = activeWeight > 0 ? weightedSum / activeWeight : attendanceScore;
  if (config.bonusMode === 'ADD_TO_PROCESS') {
    rawTotal = clampScore10(rawTotal + bonusScore);
  } else {
    rawTotal = clampScore10(rawTotal);
  }

  const finalScore = roundGrade(rawTotal, config.roundingStep);
  return {
    studentCode: code,
    fullName: student.fullName,
    className: student.className ?? '',
    present,
    late,
    excused,
    unexcused,
    absentPercent,
    isBanned,
    attendanceScore,
    netPoints,
    bonusScore,
    examScores,
    rawFinalScore: Number(rawTotal.toFixed(2)),
    finalScore,
    classification: classifyGrade(finalScore, isBanned),
  };
}
