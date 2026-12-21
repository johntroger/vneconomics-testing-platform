import type { Question } from '../types/exam.ts';
import type {
  LmsClass,
  LmsClassProgressStats,
  LmsEnrollmentSummary,
  LmsFlashcard,
  LmsItem,
  LmsPracticeQuestion,
  LmsProgressRecord,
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

export async function exportLmsRosterXlsx(
  cls: LmsClass,
  enrollments: LmsEnrollmentSummary[],
): Promise<void> {
  const XLSX = await import('xlsx');
  const rows = enrollments.map((e, idx) => ({
    STT: idx + 1,
    MSSV: e.studentCode || '-',
    'Họ và tên': e.fullName,
    Lớp: e.className || '-',
    Email: e.email,
    'Trạng thái':
      e.status === 'ACTIVE'
        ? 'Đang học'
        : e.status === 'PENDING'
          ? 'Chờ duyệt'
          : 'Đã gỡ',
    'Bài đã hoàn thành': `${e.completedItems}/${e.totalItems}`,
    'Tiến độ (%)': `${e.completionPercent}%`,
    'Điểm ôn tập TB (%)': e.avgQuizPercent !== null ? `${e.avgQuizPercent}%` : '-',
    'Ngày tham gia': e.enrolledAt ? e.enrolledAt.slice(0, 10) : '-',
    'Truy cập gần nhất': e.lastAccessedAt ? e.lastAccessedAt.slice(0, 16).replace('T', ' ') : '-',
  }));

  const ws = XLSX.utils.json_to_sheet(rows);
  const wb = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(wb, ws, 'TienDoLMS');
  const safeCode = (cls.joinCode || 'LMS').replace(/[^A-Za-z0-9_-]/g, '');
  XLSX.writeFile(wb, `VNE_LMS_TienDo_${safeCode}.xlsx`);
}
