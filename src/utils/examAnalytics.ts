import type { BloomLevel, Exam, ExamAttempt, Question } from '../types/exam';
import type { ItemAnalysisRow } from './dynamicQuestionEngine';
import { tx } from '../i18n/i18nService.ts';

export interface ScoreBucket {
  label: string;
  count: number;
  percent: number;
  barColor: string;
}

export interface GradeTier {
  label: string;
  range: string;
  count: number;
  percent: number;
  bgClass: string;
  strokeColor: string;
}

export interface TimeOnTaskBucket {
  label: string;
  subLabel: string;
  count: number;
  avgScore: number;
}

export interface TimeScorePoint {
  studentCode: string;
  studentName: string;
  minutes: number;
  score: number;
  integrityScore: number;
}

export interface IntegrityTier {
  label: string;
  count: number;
  avgScore: number;
  barColor: string;
  badgeClass: string;
}

export interface ExamAnalyticsSummary {
  submittedCount: number;
  rosterTotal: number | null;
  mean: number;
  median: number;
  stdDev: number;
  min: number;
  max: number;
  passCount: number;
  passRate: number;
  scoreBuckets: ScoreBucket[];
  gradeTiers: GradeTier[];
  timeBuckets: TimeOnTaskBucket[];
  timeScatter: TimeScorePoint[];
  integrityTiers: IntegrityTier[];
}

export function computeExamAnalytics(
  exam: Exam,
  attempts: ExamAttempt[],
): ExamAnalyticsSummary {
  const graded = attempts.filter(
    (a) =>
      a.examId === exam.id &&
      (a.status === 'SUBMITTED' || a.status === 'AUTO_SUBMITTED'),
  );
  const rosterTotal =
    exam.rosterEntries && exam.rosterEntries.length > 0
      ? exam.rosterEntries.length
      : null;

  const scores = graded.map((a) => a.scale10Score).sort((a, b) => a - b);
  const n = scores.length;

  const mean = n > 0 ? scores.reduce((s, v) => s + v, 0) / n : 0;
  const median =
    n === 0
      ? 0
      : n % 2 === 1
        ? scores[(n - 1) / 2]
        : (scores[n / 2 - 1] + scores[n / 2]) / 2;
  const variance =
    n > 0 ? scores.reduce((s, v) => s + (v - mean) ** 2, 0) / n : 0;
  const stdDev = Math.sqrt(variance);
  const min = n > 0 ? scores[0] : 0;
  const max = n > 0 ? scores[n - 1] : 0;
  const passCount = scores.filter((s) => s >= 5).length;
  const passRate = n > 0 ? (passCount / n) * 100 : 0;

  const bucketDefs = [
    { label: '< 4.0', match: (s: number) => s < 4, barColor: '#ef4444' },
    { label: '4.0–4.9', match: (s: number) => s >= 4 && s < 5, barColor: '#f97316' },
    { label: '5.0–5.9', match: (s: number) => s >= 5 && s < 6, barColor: '#eab308' },
    { label: '6.0–6.9', match: (s: number) => s >= 6 && s < 7, barColor: '#3b82f6' },
    { label: '7.0–7.9', match: (s: number) => s >= 7 && s < 8, barColor: '#2563eb' },
    { label: '8.0–8.9', match: (s: number) => s >= 8 && s < 9, barColor: '#10b981' },
    { label: '9.0–10', match: (s: number) => s >= 9, barColor: '#059669' },
  ];

  const scoreBuckets: ScoreBucket[] = bucketDefs.map((b) => {
    const count = scores.filter(b.match).length;
    return {
      label: b.label,
      count,
      percent: n > 0 ? Math.round((count / n) * 1000) / 10 : 0,
      barColor: b.barColor,
    };
  });

  const tierDefs = [
    {
      label: 'Giỏi / Xuất sắc',
      range: '8.0 – 10',
      match: (s: number) => s >= 8,
      bgClass: 'bg-emerald-500',
      strokeColor: '#10b981',
    },
    {
      label: 'Khá',
      range: '7.0 – 7.9',
      match: (s: number) => s >= 7 && s < 8,
      bgClass: 'bg-blue-500',
      strokeColor: '#3b82f6',
    },
    {
      label: 'Trung bình',
      range: '5.0 – 6.9',
      match: (s: number) => s >= 5 && s < 7,
      bgClass: 'bg-amber-500',
      strokeColor: '#f59e0b',
    },
    {
      label: 'Chưa đạt',
      range: '< 5.0',
      match: (s: number) => s < 5,
      bgClass: 'bg-rose-500',
      strokeColor: '#ef4444',
    },
  ];

  const gradeTiers: GradeTier[] = tierDefs.map((t) => {
    const count = scores.filter(t.match).length;
    return {
      label: t.label,
      range: t.range,
      count,
      percent: n > 0 ? Math.round((count / n) * 1000) / 10 : 0,
      bgClass: t.bgClass,
      strokeColor: t.strokeColor,
    };
  });

  const durationMin = Math.max(1, exam.durationMinutes);
  const timeScatter: TimeScorePoint[] = graded.map((a) => {
    const startMs = new Date(a.startedAt).getTime();
    const endMs = a.submittedAt ? new Date(a.submittedAt).getTime() : startMs;
    const mins = Math.max(
      0.5,
      Math.min(durationMin * 1.2, Math.round(((endMs - startMs) / 60000) * 10) / 10),
    );
    return {
      studentCode: a.studentCode,
      studentName: a.studentName,
      minutes: Number.isFinite(mins) ? mins : durationMin * 0.5,
      score: a.scale10Score,
      integrityScore: a.integrityScore,
    };
  });

  const timeBucketDefs = [
    { label: 'Rất nhanh', subLabel: '< 30% giờ', match: (r: number) => r < 0.3 },
    { label: 'Nhanh', subLabel: '30–60% giờ', match: (r: number) => r >= 0.3 && r < 0.6 },
    { label: 'Tiêu chuẩn', subLabel: '60–90% giờ', match: (r: number) => r >= 0.6 && r < 0.9 },
    { label: 'Sát giờ', subLabel: '≥ 90% giờ', match: (r: number) => r >= 0.9 },
  ];

  const timeBuckets: TimeOnTaskBucket[] = timeBucketDefs.map((tb) => {
    const items = timeScatter.filter((pt) => tb.match(pt.minutes / durationMin));
    const avg =
      items.length > 0
        ? Math.round((items.reduce((s, p) => s + p.score, 0) / items.length) * 100) / 100
        : 0;
    return {
      label: tb.label,
      subLabel: tb.subLabel,
      count: items.length,
      avgScore: avg,
    };
  });

  const integrityDefs = [
    {
      label: 'An toàn (≥ 85%)',
      match: (a: ExamAttempt) => !a.aiFlag && a.integrityScore >= 85,
      barColor: '#10b981',
      badgeClass: 'bg-emerald-50 text-emerald-700 border-emerald-200',
    },
    {
      label: 'Cần lưu ý (60–84%)',
      match: (a: ExamAttempt) => !a.aiFlag && a.integrityScore >= 60 && a.integrityScore < 85,
      barColor: '#f59e0b',
      badgeClass: 'bg-amber-50 text-amber-800 border-amber-200',
    },
    {
      label: 'Nghi vấn cao (< 60% / Cờ AI)',
      match: (a: ExamAttempt) => a.aiFlag || a.integrityScore < 60,
      barColor: '#ef4444',
      badgeClass: 'bg-rose-50 text-rose-700 border-rose-200',
    },
  ];

  const integrityTiers: IntegrityTier[] = integrityDefs.map((it) => {
    const items = graded.filter(it.match);
    const avg =
      items.length > 0
        ? Math.round(
            (items.reduce((s, a) => s + a.scale10Score, 0) / items.length) * 100,
          ) / 100
        : 0;
    return {
      label: it.label,
      count: items.length,
      avgScore: avg,
      barColor: it.barColor,
      badgeClass: it.badgeClass,
    };
  });

  return {
    submittedCount: n,
    rosterTotal,
    mean: Math.round(mean * 100) / 100,
    median: Math.round(median * 100) / 100,
    stdDev: Math.round(stdDev * 100) / 100,
    min: Math.round(min * 100) / 100,
    max: Math.round(max * 100) / 100,
    passCount,
    passRate: Math.round(passRate * 10) / 10,
    scoreBuckets,
    gradeTiers,
    timeBuckets,
    timeScatter,
    integrityTiers,
  };
}

export const DEMO_SAMPLE_ANALYTICS: ExamAnalyticsSummary = {
  submittedCount: 28,
  rosterTotal: 30,
  mean: 6.96,
  median: 7.25,
  stdDev: 1.54,
  min: 3.25,
  max: 9.5,
  passCount: 24,
  passRate: 85.7,
  scoreBuckets: [
    { label: '< 4.0', count: 2, percent: 7.1, barColor: '#ef4444' },
    { label: '4.0–4.9', count: 2, percent: 7.1, barColor: '#f97316' },
    { label: '5.0–5.9', count: 4, percent: 14.3, barColor: '#eab308' },
    { label: '6.0–6.9', count: 5, percent: 17.9, barColor: '#3b82f6' },
    { label: '7.0–7.9', count: 7, percent: 25.0, barColor: '#2563eb' },
    { label: '8.0–8.9', count: 5, percent: 17.9, barColor: '#10b981' },
    { label: '9.0–10', count: 3, percent: 10.7, barColor: '#059669' },
  ],
  gradeTiers: [
    {
      label: 'Giỏi / Xuất sắc',
      range: '8.0 – 10',
      count: 8,
      percent: 28.6,
      bgClass: 'bg-emerald-500',
      strokeColor: '#10b981',
    },
    {
      label: 'Khá',
      range: '7.0 – 7.9',
      count: 7,
      percent: 25.0,
      bgClass: 'bg-blue-500',
      strokeColor: '#3b82f6',
    },
    {
      label: 'Trung bình',
      range: '5.0 – 6.9',
      count: 9,
      percent: 32.1,
      bgClass: 'bg-amber-500',
      strokeColor: '#f59e0b',
    },
    {
      label: 'Chưa đạt',
      range: '< 5.0',
      count: 4,
      percent: 14.3,
      bgClass: 'bg-rose-500',
      strokeColor: '#ef4444',
    },
  ],
  timeBuckets: [
    { label: 'Rất nhanh', subLabel: '< 30% giờ', count: 3, avgScore: 5.17 },
    { label: 'Nhanh', subLabel: '30–60% giờ', count: 8, avgScore: 7.41 },
    { label: 'Tiêu chuẩn', subLabel: '60–90% giờ', count: 13, avgScore: 7.38 },
    { label: 'Sát giờ', subLabel: '≥ 90% giờ', count: 4, avgScore: 6.06 },
  ],
  timeScatter: [
    { studentCode: '3122101', studentName: 'Nguyễn Minh Anh', minutes: 12, score: 4.0, integrityScore: 95 },
    { studentCode: '3122102', studentName: 'Trần Gia Bảo', minutes: 24, score: 7.5, integrityScore: 100 },
    { studentCode: '3122103', studentName: 'Lê Thu Hà', minutes: 31, score: 8.75, integrityScore: 98 },
    { studentCode: '3122104', studentName: 'Phạm Quốc Huy', minutes: 38, score: 6.5, integrityScore: 76 },
    { studentCode: '3122105', studentName: 'Võ Thảo Vy', minutes: 29, score: 9.25, integrityScore: 100 },
    { studentCode: '3122106', studentName: 'Đặng Tuấn Kiệt', minutes: 15, score: 8.5, integrityScore: 48 },
    { studentCode: '3122107', studentName: 'Bùi Ngọc Linh', minutes: 42, score: 5.5, integrityScore: 92 },
  ],
  integrityTiers: [
    {
      label: 'An toàn (≥ 85%)',
      count: 21,
      avgScore: 7.21,
      barColor: '#10b981',
      badgeClass: 'bg-emerald-50 text-emerald-700 border-emerald-200',
    },
    {
      label: 'Cần lưu ý (60–84%)',
      count: 5,
      avgScore: 6.1,
      barColor: '#f59e0b',
      badgeClass: 'bg-amber-50 text-amber-800 border-amber-200',
    },
    {
      label: 'Nghi vấn cao (< 60% / Cờ AI)',
      count: 2,
      avgScore: 6.5,
      barColor: '#ef4444',
      badgeClass: 'bg-rose-50 text-rose-700 border-rose-200',
    },
  ],
};

export const DEMO_SAMPLE_ITEMS: ItemAnalysisRow[] = [
  {
    questionId: 'sample_q1',
    content: 'Câu mẫu 1: Xác định điểm cân bằng thị trường khi cung dịch chuyển sang phải...',
    chapterCategory: 'Chương 1: Cung - Cầu',
    type: 'SINGLE_CHOICE',
    attemptCount: 28,
    correctRatePercent: 78.6,
    discriminationIndex: 0.42,
    statusTag: 'Tốt',
  },
  {
    questionId: 'sample_q2',
    content: 'Câu mẫu 2: Tính hệ số co giãn của cầu theo giá tại mức giá P = 20...',
    chapterCategory: 'Chương 2: Độ co giãn',
    type: 'NUMERICAL',
    attemptCount: 28,
    correctRatePercent: 53.6,
    discriminationIndex: 0.51,
    statusTag: 'Tốt',
  },
  {
    questionId: 'sample_q3',
    content: 'Câu mẫu 3: Phân biệt chi phí biên (MC) và chi phí trung bình (ATC) trong ngắn hạn...',
    chapterCategory: 'Chương 3: Sản xuất & Chi phí',
    type: 'SINGLE_CHOICE',
    attemptCount: 28,
    correctRatePercent: 21.4,
    discriminationIndex: 0.12,
    statusTag: 'Cần rà soát',
  },
  {
    questionId: 'sample_q4',
    content: 'Câu mẫu 4: Khái niệm hàng hóa thông thường và hàng hóa thứ cấp...',
    chapterCategory: 'Chương 1: Cung - Cầu',
    type: 'TRUE_FALSE',
    attemptCount: 28,
    correctRatePercent: 92.9,
    discriminationIndex: 0.18,
    statusTag: 'Quá dễ',
  },
  {
    questionId: 'sample_q5',
    content: 'Câu mẫu 5: Giải thích ngắn tác động của giá trần đến thặng dư tiêu dùng...',
    chapterCategory: 'Chương 4: Chính sách giá',
    type: 'ESSAY',
    attemptCount: 28,
    correctRatePercent: 64.3,
    discriminationIndex: 0.36,
    statusTag: 'Tốt',
  },
];

export interface CloBloomStatRow {
  key: string;
  label: string;
  questionCount: number;
  answerCount: number;
  earnedPoints: number;
  maxPoints: number;
  attainmentPercent: number;
}

export const BLOOM_LABELS: Record<BloomLevel | 'UNSET', string> = {
  REMEMBER: '1. Nhận biết',
  UNDERSTAND: '2. Thông hiểu',
  APPLY: '3. Vận dụng',
  ANALYZE: '4. Vận dụng cao',
  UNSET: 'Chưa gắn bậc Bloom',
};

export function computeCloBloomAttainment(
  exam: Exam,
  attempts: ExamAttempt[],
  questions: Question[],
): { cloRows: CloBloomStatRow[]; bloomRows: CloBloomStatRow[] } {
  const graded = attempts.filter(
    (a) =>
      a.examId === exam.id &&
      (a.status === 'SUBMITTED' || a.status === 'AUTO_SUBMITTED'),
  );
  const qMap = new Map(questions.map((q) => [q.id, q]));

  const cloAcc = new Map<string, { qIds: Set<string>; answers: number; earned: number; max: number }>();
  const bloomAcc = new Map<string, { qIds: Set<string>; answers: number; earned: number; max: number }>();

  for (const att of graded) {
    for (const ans of Object.values(att.answers ?? {})) {
      const q = qMap.get(ans.questionId);
      const cloKey = q?.cloCode?.trim() || 'CHUA_GAN_CLO';
      const bloomKey = (q?.bloomLevel as string)?.trim() || 'UNSET';

      if (!cloAcc.has(cloKey)) {
        cloAcc.set(cloKey, { qIds: new Set(), answers: 0, earned: 0, max: 0 });
      }
      const cEntry = cloAcc.get(cloKey)!;
      cEntry.qIds.add(ans.questionId);
      cEntry.answers += 1;
      cEntry.earned += ans.earnedPoints || 0;
      cEntry.max += ans.maxPoints || 0;

      if (!bloomAcc.has(bloomKey)) {
        bloomAcc.set(bloomKey, { qIds: new Set(), answers: 0, earned: 0, max: 0 });
      }
      const bEntry = bloomAcc.get(bloomKey)!;
      bEntry.qIds.add(ans.questionId);
      bEntry.answers += 1;
      bEntry.earned += ans.earnedPoints || 0;
      bEntry.max += ans.maxPoints || 0;
    }
  }

  const cloRows: CloBloomStatRow[] = Array.from(cloAcc.entries())
    .map(([key, v]) => ({
      key,
      label: key === 'CHUA_GAN_CLO' ? 'Chưa gắn CLO' : key,
      questionCount: v.qIds.size,
      answerCount: v.answers,
      earnedPoints: Math.round(v.earned * 100) / 100,
      maxPoints: Math.round(v.max * 100) / 100,
      attainmentPercent: v.max > 0 ? Math.round((v.earned / v.max) * 1000) / 10 : 0,
    }))
    .sort((a, b) => a.key.localeCompare(b.key));

  const bloomOrder = ['REMEMBER', 'UNDERSTAND', 'APPLY', 'ANALYZE', 'UNSET'];
  const bloomRows: CloBloomStatRow[] = bloomOrder
    .filter((k) => bloomAcc.has(k))
    .map((key) => {
      const v = bloomAcc.get(key)!;
      return {
        key,
        label: BLOOM_LABELS[key as BloomLevel | 'UNSET'] ?? key,
        questionCount: v.qIds.size,
        answerCount: v.answers,
        earnedPoints: Math.round(v.earned * 100) / 100,
        maxPoints: Math.round(v.max * 100) / 100,
        attainmentPercent: v.max > 0 ? Math.round((v.earned / v.max) * 1000) / 10 : 0,
      };
    });

  return { cloRows, bloomRows };
}

export async function exportCloBloomSpecXlsx(
  exam: Exam,
  attempts: ExamAttempt[],
  questions: Question[],
): Promise<void> {
  const XLSX = await import('xlsx');
  const { cloRows, bloomRows } = computeCloBloomAttainment(exam, attempts, questions);
  const courseQuestions = questions.filter((q) => q.courseId === exam.courseId);

  const cloLabelMap = {
    clo: tx({ vi: 'Chuẩn đầu ra (CLO)', en: 'Course Learning Outcome (CLO)', zh: '课程学习目标 (CLO)' }),
    qCount: tx({ vi: 'Số câu xuất hiện', en: 'Question Count', zh: '出现题数' }),
    ansCount: tx({ vi: 'Tổng lượt làm', en: 'Total Responses', zh: '总作答次数' }),
    earned: tx({ vi: 'Tổng điểm đạt', en: 'Total Points Earned', zh: '总得分' }),
    max: tx({ vi: 'Tổng điểm tối đa', en: 'Total Max Points', zh: '总满分' }),
    rate: tx({ vi: 'Tỷ lệ đạt (%)', en: 'Attainment Rate (%)', zh: '达成率 (%)' }),
    bloom: tx({ vi: 'Mức độ Bloom', en: 'Bloom Cognitive Level', zh: '布鲁姆认知层次' }),
    notice: tx({ vi: 'Thông báo', en: 'Notice', zh: '通知' }),
  };

  const localizedBloomMap: Record<BloomLevel | 'UNSET', string> = {
    REMEMBER: tx({ vi: '1. Nhận biết', en: '1. Remember', zh: '1. 记忆' }),
    UNDERSTAND: tx({ vi: '2. Thông hiểu', en: '2. Understand', zh: '2. 理解' }),
    APPLY: tx({ vi: '3. Vận dụng', en: '3. Apply', zh: '3. 应用' }),
    ANALYZE: tx({ vi: '4. Vận dụng cao', en: '4. Analyze', zh: '4. 分析应用' }),
    UNSET: tx({ vi: 'Chưa gắn bậc Bloom', en: 'Unassigned Bloom', zh: '未指定层次' }),
  };

  const cloSheetRows = cloRows.map((r) => ({
    [cloLabelMap.clo]:
      r.key === 'CHUA_GAN_CLO'
        ? tx({ vi: 'Chưa gắn CLO', en: 'Unassigned CLO', zh: '未绑定 CLO' })
        : r.label,
    [cloLabelMap.qCount]: r.questionCount,
    [cloLabelMap.ansCount]: r.answerCount,
    [cloLabelMap.earned]: r.earnedPoints,
    [cloLabelMap.max]: r.maxPoints,
    [cloLabelMap.rate]: r.attainmentPercent,
  }));

  const bloomSheetRows = bloomRows.map((r) => ({
    [cloLabelMap.bloom]: localizedBloomMap[(r.key as BloomLevel | 'UNSET')] ?? r.label,
    [cloLabelMap.qCount]: r.questionCount,
    [cloLabelMap.ansCount]: r.answerCount,
    [cloLabelMap.earned]: r.earnedPoints,
    [cloLabelMap.max]: r.maxPoints,
    [cloLabelMap.rate]: r.attainmentPercent,
  }));

  const specSheetRows = courseQuestions.map((q, idx) => ({
    STT: idx + 1,
    [tx({ vi: 'Chương / Chủ đề', en: 'Chapter / Topic', zh: '章节 / 主题' })]: q.chapterCategory,
    CLO: q.cloCode || '',
    [tx({ vi: 'Mức Bloom', en: 'Bloom Level', zh: '布鲁姆层次' })]:
      localizedBloomMap[(q.bloomLevel as BloomLevel) || 'UNSET'] ?? '',
    [tx({ vi: 'Độ khó', en: 'Difficulty', zh: '难度' })]: q.difficulty,
    [tx({ vi: 'Loại câu', en: 'Question Type', zh: '题型' })]: q.type,
    [tx({ vi: 'Điểm', en: 'Points', zh: '分值' })]: q.points,
    [tx({ vi: 'Nội dung câu hỏi', en: 'Question Content', zh: '题目内容' })]: q.content.slice(0, 120),
  }));

  const wb = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(
    wb,
    XLSX.utils.json_to_sheet(
      cloSheetRows.length
        ? cloSheetRows
        : [
            {
              [cloLabelMap.notice]: tx({
                vi: 'Chưa có dữ liệu CLO',
                en: 'No CLO data yet',
                zh: '暂无 CLO 数据',
              }),
            },
          ],
    ),
    'CLO_ATTAINMENT',
  );
  XLSX.utils.book_append_sheet(
    wb,
    XLSX.utils.json_to_sheet(
      bloomSheetRows.length
        ? bloomSheetRows
        : [
            {
              [cloLabelMap.notice]: tx({
                vi: 'Chưa có dữ liệu Bloom',
                en: 'No Bloom data yet',
                zh: '暂无布鲁姆层次数据',
              }),
            },
          ],
    ),
    'BLOOM_LEVELS',
  );
  XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(specSheetRows), 'BANG_DAC_TA_DE');

  const safeTitle = (exam.title || 'bao_cao_clo').replace(/[^a-zA-Z0-9_-]/g, '_').slice(0, 40);
  XLSX.writeFile(wb, `CLO_Bloom_${safeTitle}.xlsx`);
}
