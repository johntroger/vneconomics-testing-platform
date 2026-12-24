import { tx } from '../i18n/i18nService.ts';
import type { Question } from '../types/exam.ts';
import type {
  LmsBadge,
  LmsClass,
  LmsClassProgressStats,
  LmsEnrollmentSummary,
  LmsFlashcard,
  LmsItem,
  LmsPracticeQuestion,
  LmsProgressRecord,
  LmsSyllabus,
} from '../types/lms.ts';

export type VideoEmbedResult =
  | { provider: 'YOUTUBE' | 'VIMEO' | 'GOOGLE_DRIVE'; embedUrl: string }
  | { provider: 'UNKNOWN'; embedUrl: '' };

/**
 * Parse YouTube, Vimeo, or Google Drive video URLs into safe iframe embed URLs.
 */
export function parseVideoEmbedUrl(rawUrl: string): VideoEmbedResult {
  const url = (rawUrl || '').trim();
  if (!url) {
    return { provider: 'UNKNOWN', embedUrl: '' };
  }

  // YouTube: watch?v=, youtu.be/, embed/, shorts/
  const ytMatch = url.match(
    /(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{6,15})/i,
  );
  if (ytMatch && ytMatch[1]) {
    return {
      provider: 'YOUTUBE',
      embedUrl: `https://www.youtube.com/embed/${ytMatch[1]}?rel=0`,
    };
  }

  // Vimeo
  const vimeoMatch = url.match(/vimeo\.com\/(?:video\/)?(\d{5,15})/i);
  if (vimeoMatch && vimeoMatch[1]) {
    return {
      provider: 'VIMEO',
      embedUrl: `https://player.vimeo.com/video/${vimeoMatch[1]}`,
    };
  }

  // Google Drive file preview
  const driveMatch = url.match(/drive\.google\.com\/file\/d\/([A-Za-z0-9_-]+)/i);
  if (driveMatch && driveMatch[1]) {
    return {
      provider: 'GOOGLE_DRIVE',
      embedUrl: `https://drive.google.com/file/d/${driveMatch[1]}/preview`,
    };
  }

  return { provider: 'UNKNOWN', embedUrl: '' };
}

export interface H5pEmbedResult {
  embedUrl: string;
  isValid: boolean;
  provider: 'H5P_ORG' | 'H5P_COM' | 'CUSTOM_HTTPS' | 'INVALID';
}

/**
 * Safely parse an H5P URL or raw <iframe src="..."></iframe> embed snippet
 * (supports h5p.org/h5p/embed/<id>, h5p.org/node/<id>, h5p.com, Moodle/Lumi/WordPress H5P embeds).
 */
export function parseH5pEmbedUrl(rawInput: string): H5pEmbedResult {
  const input = (rawInput || '').trim();
  if (!input) {
    return { embedUrl: '', isValid: false, provider: 'INVALID' };
  }

  let candidate = input;
  // Extract src attribute if user pasted a full <iframe>...</iframe> snippet
  const iframeSrcMatch = input.match(/<iframe[^>]*\bsrc\s*=\s*["']([^"']+)["']/i);
  if (iframeSrcMatch && iframeSrcMatch[1]) {
    candidate = iframeSrcMatch[1].trim();
  }

  // Only allow safe http/https URLs (block javascript:, data:, etc.)
  if (!/^https?:\/\//i.test(candidate)) {
    return { embedUrl: '', isValid: false, provider: 'INVALID' };
  }

  // Normalize h5p.org/node/<id> -> https://h5p.org/h5p/embed/<id>
  const h5pNodeMatch = candidate.match(/^https?:\/\/(?:www\.)?h5p\.org\/node\/(\d+)/i);
  if (h5pNodeMatch && h5pNodeMatch[1]) {
    return {
      embedUrl: `https://h5p.org/h5p/embed/${h5pNodeMatch[1]}`,
      isValid: true,
      provider: 'H5P_ORG',
    };
  }

  if (/^https?:\/\/(?:www\.)?h5p\.org\//i.test(candidate)) {
    return { embedUrl: candidate, isValid: true, provider: 'H5P_ORG' };
  }

  if (/^https?:\/\/[a-z0-9-]+\.h5p\.com\//i.test(candidate)) {
    return { embedUrl: candidate, isValid: true, provider: 'H5P_COM' };
  }

  return { embedUrl: candidate, isValid: true, provider: 'CUSTOM_HTTPS' };
}

export type DocumentPreviewStrategy =
  | 'PDF_EMBED'
  | 'IMAGE'
  | 'GOOGLE_DRIVE_EMBED'
  | 'OFFICE_DOWNLOAD'
  | 'EXTERNAL_LINK';

export function parseDocumentPreviewUrl(
  fileUrl: string,
  externalUrl: string,
  mime = '',
): { strategy: DocumentPreviewStrategy; url: string } {
  const target = (fileUrl || externalUrl || '').trim();
  if (!target) {
    return { strategy: 'EXTERNAL_LINK', url: '' };
  }

  const driveMatch = target.match(/drive\.google\.com\/file\/d\/([A-Za-z0-9_-]+)/i);
  if (driveMatch && driveMatch[1]) {
    return {
      strategy: 'GOOGLE_DRIVE_EMBED',
      url: `https://drive.google.com/file/d/${driveMatch[1]}/preview`,
    };
  }

  const lowerUrl = target.split('?')[0].toLowerCase();
  const lowerMime = (mime || '').toLowerCase();

  if (lowerMime.includes('pdf') || lowerUrl.endsWith('.pdf')) {
    return { strategy: 'PDF_EMBED', url: target };
  }

  if (
    lowerMime.startsWith('image/') ||
    /\.(png|jpe?g|webp|gif|svg)$/i.test(lowerUrl)
  ) {
    return { strategy: 'IMAGE', url: target };
  }

  if (/\.(docx?|pptx?|xlsx?|csv|zip)$/i.test(lowerUrl)) {
    return { strategy: 'OFFICE_DOWNLOAD', url: target };
  }

  return { strategy: 'EXTERNAL_LINK', url: target };
}

function deterministicShuffle<T>(items: T[], seed?: number): T[] {
  const arr = [...items];
  if (arr.length <= 1) return arr;
  let state = seed ?? Math.floor(Math.random() * 1_000_000_000);
  const rand = () => {
    state = (state * 1664525 + 1013904223) >>> 0;
    return state / 0xffffffff;
  };
  for (let i = arr.length - 1; i > 0; i--) {
    const j = Math.floor(rand() * (i + 1));
    [arr[i], arr[j]] = [arr[j], arr[i]];
  }
  return arr;
}

/**
 * Convert Tab 2 Question Bank items into self-contained LMS practice quiz snapshots.
 */
export function convertQuestionsToPracticeSnapshot(
  questions: Question[],
  count: number,
  shuffle = true,
  seed?: number,
): LmsPracticeQuestion[] {
  const supported = questions.filter((q) =>
    q.type === 'SINGLE_CHOICE' ||
    q.type === 'MULTI_CHOICE' ||
    q.type === 'TRUE_FALSE' ||
    q.type === 'FILL_IN_BLANK',
  );
  const pool = shuffle ? deterministicShuffle(supported, seed) : supported;
  const limit = count > 0 ? Math.min(count, pool.length) : pool.length;

  return pool.slice(0, limit).map((q) => ({
    id: q.id,
    type: q.type as LmsPracticeQuestion['type'],
    chapterCategory: q.chapterCategory,
    difficulty: q.difficulty,
    content: q.content,
    imageUrl: q.imageUrl || undefined,
    options: (q.options || []).map((o) => ({ id: o.id, text: o.text })),
    correctOptionIds: q.correctOptionIds ? [...q.correctOptionIds] : [],
    trueFalseItems: q.trueFalseItems
      ? q.trueFalseItems.map((tf) => ({
          id: tf.id,
          statement: tf.statement,
          isTrue: Boolean(tf.answer),
        }))
      : undefined,
    sampleAnswer: q.sampleAnswer || q.blankSlots?.[0]?.acceptedAnswers?.[0] || '',
    explanation: q.explanation || '',
  }));
}

/**
 * Auto-generate study flashcards from Tab 2 Question Bank items.
 */
export function convertQuestionsToFlashcards(questions: Question[]): LmsFlashcard[] {
  return questions
    .filter((q) => q.content && q.content.trim().length > 0)
    .map((q, idx) => {
      let answerText = '';
      if (q.type === 'SINGLE_CHOICE' || q.type === 'MULTI_CHOICE') {
        const correctSet = new Set(q.correctOptionIds || []);
        const correctOpts = (q.options || []).filter((o) => correctSet.has(o.id));
        answerText = correctOpts.map((o) => o.text).join('; ');
      } else if (q.type === 'TRUE_FALSE' && q.trueFalseItems?.length) {
        answerText = q.trueFalseItems
          .map((tf) => `${tf.statement}: ${tf.answer ? 'True' : 'False'}`)
          .join('\n');
      } else if (q.type === 'FILL_IN_BLANK') {
        answerText =
          q.blankSlots?.map((b) => b.acceptedAnswers[0]).filter(Boolean).join(', ') ||
          q.sampleAnswer ||
          '';
      } else {
        answerText = q.sampleAnswer || '';
      }

      const explanation = (q.explanation || '').trim();
      const back = [answerText, explanation ? `(${explanation})` : '']
        .filter(Boolean)
        .join('\n\n');

      return {
        id: `fc_${q.id || idx}`,
        front: q.content.trim(),
        back: back || 'Refer to lecture notes.',
        chapterCategory: q.chapterCategory,
      };
    });
}

/**
 * Compute student progress metrics for a single LMS class.
 */
export function computeClassProgressStats(
  items: LmsItem[],
  progressMap: Record<string, LmsProgressRecord>,
): LmsClassProgressStats {
  const published = items.filter((it) => it.isPublished);
  const totalCount = published.length;
  let completedCount = 0;
  let quizPctSum = 0;
  let quizCount = 0;
  let masteredFlashcards = 0;
  const wrongIds = new Set<string>();

  for (const item of published) {
    const prog = progressMap[item.id];
    if (!prog) continue;
    if (prog.status === 'COMPLETED') {
      completedCount++;
    }
    if (
      item.itemType === 'PRACTICE_QUIZ' &&
      prog.bestScore !== null &&
      prog.maxScore !== null &&
      prog.maxScore > 0
    ) {
      quizPctSum += (prog.bestScore / prog.maxScore) * 100;
      quizCount++;
    }
    if (prog.payload?.wrongQuestionIds?.length) {
      for (const qid of prog.payload.wrongQuestionIds) {
        wrongIds.add(`${item.id}:${qid}`);
      }
    }
    if (item.itemType === 'FLASHCARDS' && prog.payload?.flashcardRatings) {
      for (const rating of Object.values(prog.payload.flashcardRatings)) {
        if (rating === 'MASTERED') masteredFlashcards++;
      }
    }
  }

  return {
    completedCount,
    totalCount,
    completionPercent: totalCount > 0 ? Math.round((completedCount / totalCount) * 100) : 0,
    avgQuizPercent: quizCount > 0 ? Math.round((quizPctSum / quizCount) * 10) / 10 : null,
    masteredFlashcards,
    wrongQuestionsCount: wrongIds.size,
  };
}

export function formatFileSize(bytes: number): string {
  if (!bytes || bytes <= 0) return '0 B';
  if (bytes < 1024) return `${bytes} B`;
  if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
  return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
}

export type DeadlineUrgency = 'NONE' | 'OVERDUE' | 'DUE_SOON' | 'UPCOMING';

export function getDeadlineStatus(
  dueDate?: string,
  nowMs = Date.now(),
): { urgency: DeadlineUrgency; timestamp: number | null; formatted: string } {
  const raw = (dueDate || '').trim();
  if (!raw) return { urgency: 'NONE', timestamp: null, formatted: '' };
  const ts = Date.parse(raw);
  if (Number.isNaN(ts)) return { urgency: 'NONE', timestamp: null, formatted: '' };
  const diffMs = ts - nowMs;
  const formatted = raw.replace('T', ' ').slice(0, 16);
  if (diffMs < 0) return { urgency: 'OVERDUE', timestamp: ts, formatted };
  if (diffMs <= 48 * 3600 * 1000) return { urgency: 'DUE_SOON', timestamp: ts, formatted };
  return { urgency: 'UPCOMING', timestamp: ts, formatted };
}

/**
 * Moodle-style Restrict Access check: returns whether an item is locked until
 * its prerequisite item is marked COMPLETED.
 */
export function isItemLockedByPrerequisite(
  item: LmsItem,
  allItems: LmsItem[],
  progressMap: Record<string, LmsProgressRecord>,
): { locked: boolean; requiredTitle: string } {
  const prereqId = (item.config?.prerequisiteItemId || '').trim();
  if (!prereqId || prereqId === item.id) {
    return { locked: false, requiredTitle: '' };
  }
  const prereqItem = allItems.find((i) => i.id === prereqId);
  if (!prereqItem) {
    return { locked: false, requiredTitle: '' };
  }
  const done = progressMap[prereqId]?.status === 'COMPLETED';
  return { locked: !done, requiredTitle: prereqItem.title };
}

export function getUpcomingDeadlines(
  items: LmsItem[],
  progressMap: Record<string, LmsProgressRecord>,
  nowMs = Date.now(),
): Array<{
  item: LmsItem;
  urgency: DeadlineUrgency;
  formatted: string;
  completed: boolean;
}> {
  return items
    .filter((it) => it.isPublished && Boolean(it.config?.dueDate))
    .map((item) => {
      const st = getDeadlineStatus(item.config?.dueDate, nowMs);
      return {
        item,
        urgency: st.urgency,
        timestamp: st.timestamp ?? Number.MAX_SAFE_INTEGER,
        formatted: st.formatted,
        completed: progressMap[item.id]?.status === 'COMPLETED',
      };
    })
    .filter((entry) => entry.urgency !== 'NONE')
    .sort((a, b) => a.timestamp - b.timestamp)
    .map(({ item, urgency, formatted, completed }) => ({
      item,
      urgency,
      formatted,
      completed,
    }));
}

export function computeCourseBadges(
  items: LmsItem[],
  progressMap: Record<string, LmsProgressRecord>,
): LmsBadge[] {
  const stats = computeClassProgressStats(items, progressMap);
  const hasQuizAce = items.some((it) => {
    if (it.itemType !== 'PRACTICE_QUIZ') return false;
    const p = progressMap[it.id];
    return Boolean(p && p.bestScore !== null && p.maxScore && (p.bestScore / p.maxScore) >= 0.8);
  });
  const hasFlashcardMaster = items.some((it) => {
    if (it.itemType !== 'FLASHCARDS') return false;
    const cards = it.config?.flashcards || [];
    if (cards.length === 0) return false;
    const ratings = progressMap[it.id]?.payload?.flashcardRatings || {};
    return cards.every((c) => ratings[c.id] === 'MASTERED');
  });

  return [
    {
      id: 'starter',
      title: { vi: 'Khởi hành', en: 'First Step', zh: '迈出第一步' },
      description: {
        vi: 'Hoàn thành hoạt động đầu tiên',
        en: 'Completed your first activity',
        zh: '完成首个学习活动',
      },
      color: 'from-sky-500 to-blue-600',
      earned: stats.completedCount >= 1,
    },
    {
      id: 'quiz_ace',
      title: { vi: 'Cao thủ Quiz', en: 'Quiz Ace', zh: '测验达人' },
      description: {
        vi: 'Đạt từ 80% trở lên trong bài Quiz',
        en: 'Scored 80%+ on a practice quiz',
        zh: '在练习测验中获得 80% 及以上',
      },
      color: 'from-indigo-500 to-violet-600',
      earned: hasQuizAce,
    },
    {
      id: 'flashcard_master',
      title: { vi: 'Siêu trí nhớ', en: 'Card Master', zh: '闪卡大师' },
      description: {
        vi: 'Thuộc 100% một bộ Flashcards',
        en: 'Mastered an entire flashcard deck',
        zh: '完整掌握一整套闪卡',
      },
      color: 'from-amber-500 to-orange-500',
      earned: hasFlashcardMaster,
    },
    {
      id: 'halfway',
      title: { vi: 'Nửa chặng đường', en: 'Halfway Hero', zh: '半程冲刺' },
      description: {
        vi: 'Hoàn thành ít nhất 50% khóa học',
        en: 'Reached 50%+ course completion',
        zh: '课程完成度达到 50% 以上',
      },
      color: 'from-teal-500 to-emerald-600',
      earned: stats.totalCount > 0 && stats.completionPercent >= 50,
    },
    {
      id: 'completer',
      title: { vi: 'Chinh phục 100%', en: 'Course Finisher', zh: '全勤通关' },
      description: {
        vi: 'Hoàn thành toàn bộ khóa học',
        en: 'Completed 100% of course items',
        zh: '完成课程全部学习项目',
      },
      color: 'from-rose-500 to-pink-600',
      earned: stats.totalCount > 0 && stats.completionPercent === 100,
    },
  ];
}

export function getEffectiveSyllabus(syllabus?: LmsSyllabus | null): Required<LmsSyllabus> {
  const weights = syllabus?.gradingWeights;
  return {
    instructorName: syllabus?.instructorName || '',
    instructorTitle: syllabus?.instructorTitle || '',
    officeHours: syllabus?.officeHours || '',
    contactEmail: syllabus?.contactEmail || '',
    learningOutcomes: syllabus?.learningOutcomes || [],
    gradingWeights: {
      quizPercent: weights?.quizPercent ?? 30,
      assignmentPercent: weights?.assignmentPercent ?? 40,
      completionPercent: weights?.completionPercent ?? 30,
    },
    certificateEnabled: syllabus?.certificateEnabled !== false,
    certificateMinCompletion: syllabus?.certificateMinCompletion ?? 80,
    certificateMinScore10: syllabus?.certificateMinScore10 ?? 5.0,
    weeklySchedule: syllabus?.weeklySchedule || [],
    capstoneScenario: syllabus?.capstoneScenario || null,
    resourcePortals: syllabus?.resourcePortals || [],
  };
}

export interface WeightedCourseGrade {
  completionPercent: number;
  avgQuizPercent: number | null;
  avgAssignmentPercent: number | null;
  weightedScore10: number;
  letterGrade: 'A' | 'B+' | 'B' | 'C+' | 'C' | 'D' | 'F';
  certificateEligible: boolean;
}

export function score10ToLetterGrade(score10: number): WeightedCourseGrade['letterGrade'] {
  if (score10 >= 8.5) return 'A';
  if (score10 >= 8.0) return 'B+';
  if (score10 >= 7.0) return 'B';
  if (score10 >= 6.5) return 'C+';
  if (score10 >= 5.5) return 'C';
  if (score10 >= 4.0) return 'D';
  return 'F';
}

/**
 * Computes international weighted course grade (scale 10 + letter grade) and
 * certificate eligibility according to the course syllabus policy.
 */
export function computeWeightedCourseGrade(
  items: LmsItem[],
  progressMap: Record<string, LmsProgressRecord>,
  syllabus?: LmsSyllabus | null,
): WeightedCourseGrade {
  const eff = getEffectiveSyllabus(syllabus);
  const stats = computeClassProgressStats(items, progressMap);

  const published = items.filter((i) => i.isPublished);
  const assignItems = published.filter((i) => i.itemType === 'ASSIGNMENT');
  let assignSum = 0;
  let assignGradedCount = 0;
  for (const a of assignItems) {
    const p = progressMap[a.id];
    if (p && p.score !== null && (p.maxScore || a.config?.maxPoints || 10) > 0) {
      const max = p.maxScore || a.config?.maxPoints || 10;
      assignSum += (p.score / max) * 100;
      assignGradedCount++;
    }
  }
  const avgAssignmentPercent =
    assignGradedCount > 0 ? Math.round((assignSum / assignGradedCount) * 10) / 10 : null;

  const quizItems = published.filter((i) => i.itemType === 'PRACTICE_QUIZ');

  // Re-normalize active weights when a category has no items in the course
  let wQuiz = quizItems.length > 0 ? eff.gradingWeights.quizPercent : 0;
  let wAssign = assignItems.length > 0 ? eff.gradingWeights.assignmentPercent : 0;
  let wComp = eff.gradingWeights.completionPercent;
  const weightSum = wQuiz + wAssign + wComp;

  let pctTotal = 0;
  if (weightSum > 0) {
    pctTotal =
      ((stats.avgQuizPercent ?? 0) * wQuiz +
        (avgAssignmentPercent ?? 0) * wAssign +
        stats.completionPercent * wComp) /
      weightSum;
  } else {
    pctTotal = stats.completionPercent;
  }

  const weightedScore10 = Math.round((pctTotal / 10) * 10) / 10;
  const letterGrade = score10ToLetterGrade(weightedScore10);
  const certificateEligible =
    eff.certificateEnabled &&
    stats.totalCount > 0 &&
    stats.completionPercent >= eff.certificateMinCompletion &&
    weightedScore10 >= eff.certificateMinScore10;

  return {
    completionPercent: stats.completionPercent,
    avgQuizPercent: stats.avgQuizPercent,
    avgAssignmentPercent,
    weightedScore10,
    letterGrade,
    certificateEligible,
  };
}

export function buildLmsCertificateCode(joinCode: string, studentCode: string, studentId: string): string {
  const seed = `${joinCode}|${studentCode || studentId}`.toUpperCase();
  let hash = 2166136261;
  for (let i = 0; i < seed.length; i++) {
    hash ^= seed.charCodeAt(i);
    hash = Math.imul(hash, 16777619);
  }
  const tag = (hash >>> 0).toString(36).toUpperCase().padStart(6, '0').slice(0, 6);
  const cleanJoin = (joinCode || 'LMS').replace(/[^A-Z0-9]/gi, '').toUpperCase().slice(0, 6);
  return `VNE-${cleanJoin}-${tag}`;
}

export type StudentRiskLevel = 'ON_TRACK' | 'NEEDS_ATTENTION' | 'AT_RISK';

export function classifyStudentRisk(enr: Pick<LmsEnrollmentSummary, 'completionPercent' | 'avgQuizPercent' | 'status'>): StudentRiskLevel {
  if (enr.status !== 'ACTIVE') return 'ON_TRACK';
  if (enr.completionPercent < 30 || (enr.avgQuizPercent !== null && enr.avgQuizPercent < 50)) {
    return 'AT_RISK';
  }
  if (enr.completionPercent < 60 || (enr.avgQuizPercent !== null && enr.avgQuizPercent < 65)) {
    return 'NEEDS_ATTENTION';
  }
  return 'ON_TRACK';
}

function formatIcsUtc(date: Date): string {
  return date.toISOString().replace(/[-:]/g, '').replace(/\.\d{3}Z$/, 'Z');
}

function escapeIcsText(text: string): string {
  return (text || '')
    .replace(/\\/g, '\\\\')
    .replace(/\r?\n/g, '\\n')
    .replace(/,/g, '\\,')
    .replace(/;/g, '\\;');
}

/**
 * Generates an RFC 5545 iCalendar (.ics) file containing all course deadlines
 * for Google Calendar, Apple Calendar, and Outlook.
 */
export function buildLmsDeadlinesIcs(cls: LmsClass, items: LmsItem[]): string {
  const nowStamp = formatIcsUtc(new Date());
  const lines = [
    'BEGIN:VCALENDAR',
    'VERSION:2.0',
    'PRODID:-//VNEconomics LMS//Course Deadlines//EN',
    'CALSCALE:GREGORIAN',
    'METHOD:PUBLISH',
    `X-WR-CALNAME:${escapeIcsText(cls.title)}`,
  ];

  for (const it of items) {
    if (!it.isPublished || !it.config?.dueDate) continue;
    const ts = Date.parse(it.config.dueDate);
    if (Number.isNaN(ts)) continue;
    const endDate = new Date(ts);
    const startDate = new Date(ts - 60 * 60 * 1000);
    lines.push(
      'BEGIN:VEVENT',
      `UID:${it.id}@vneconomics.com`,
      `DTSTAMP:${nowStamp}`,
      `DTSTART:${formatIcsUtc(startDate)}`,
      `DTEND:${formatIcsUtc(endDate)}`,
      `SUMMARY:${escapeIcsText(`[${cls.joinCode}] ${it.title}`)}`,
      `DESCRIPTION:${escapeIcsText(it.summary || cls.title)}`,
      'END:VEVENT',
    );
  }

  lines.push('END:VCALENDAR');
  return lines.join('\r\n') + '\r\n';
}

export function downloadLmsDeadlinesIcs(cls: LmsClass, items: LmsItem[]): void {
  const ics = buildLmsDeadlinesIcs(cls, items);
  const blob = new Blob([ics], { type: 'text/calendar;charset=utf-8' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = `VNE_LMS_${(cls.joinCode || 'deadlines').replace(/[^A-Za-z0-9_-]/g, '')}.ics`;
  document.body.appendChild(a);
  a.click();
  a.remove();
  URL.revokeObjectURL(url);
}

export async function exportLmsRosterXlsx(
  cls: LmsClass,
  enrollments: LmsEnrollmentSummary[],
): Promise<void> {
  const XLSX = await import('xlsx');
  const rows = enrollments.map((e, idx) => ({
    [tx({ vi: 'STT', en: 'No.', zh: '序号' })]: idx + 1,
    [tx({ vi: 'MSSV', en: 'Student ID', zh: '学号' })]: e.studentCode || '-',
    [tx({ vi: 'Họ và tên', en: 'Full name', zh: '姓名' })]: e.fullName,
    [tx({ vi: 'Lớp', en: 'Class', zh: '班级' })]: e.className || '-',
    Email: e.email,
    [tx({ vi: 'Trạng thái', en: 'Status', zh: '状态' })]:
      e.status === 'ACTIVE'
        ? tx({ vi: 'Đang học', en: 'Active', zh: '学习中' })
        : e.status === 'PENDING'
          ? tx({ vi: 'Chờ duyệt', en: 'Pending', zh: '待审核' })
          : tx({ vi: 'Đã gỡ', en: 'Removed', zh: '已移除' }),
    [tx({ vi: 'Bài đã hoàn thành', en: 'Items completed', zh: '已完成课时' })]: `${e.completedItems}/${e.totalItems}`,
    [tx({ vi: 'Tiến độ (%)', en: 'Progress (%)', zh: '进度 (%)' })]: `${e.completionPercent}%`,
    [tx({ vi: 'Điểm ôn tập TB (%)', en: 'Average quiz score (%)', zh: '测验平均分 (%)' })]: e.avgQuizPercent !== null ? `${e.avgQuizPercent}%` : '-',
    [tx({ vi: 'Ngày tham gia', en: 'Joined on', zh: '加入日期' })]: e.enrolledAt ? e.enrolledAt.slice(0, 10) : '-',
    [tx({ vi: 'Truy cập gần nhất', en: 'Last visit', zh: '最近访问' })]: e.lastAccessedAt ? e.lastAccessedAt.slice(0, 16).replace('T', ' ') : '-',
  }));

  const ws = XLSX.utils.json_to_sheet(rows);
  const wb = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(wb, ws, tx({ vi: 'TienDoLMS', en: 'LMS Progress', zh: 'LMS 学习进度' }));
  const safeCode = (cls.joinCode || 'LMS').replace(/[^A-Za-z0-9_-]/g, '');
  XLSX.writeFile(wb, `VNE_LMS_${tx({ vi: 'TienDo', en: 'Progress', zh: 'Progress' })}_${safeCode}.xlsx`);
}
