import test from 'node:test';
import assert from 'node:assert/strict';
import {
  buildLmsCertificateCode,
  buildLmsDeadlinesIcs,
  classifyStudentRisk,
  computeClassProgressStats,
  computeCourseBadges,
  computeWeightedCourseGrade,
  convertQuestionsToFlashcards,
  convertQuestionsToPracticeSnapshot,
  formatFileSize,
  getDeadlineStatus,
  getUpcomingDeadlines,
  isItemLockedByPrerequisite,
  parseDocumentPreviewUrl,
  parseH5pEmbedUrl,
  parseVideoEmbedUrl,
} from '../src/utils/lmsHelpers.ts';
import type { Question } from '../src/types/exam.ts';
import type { LmsItem, LmsProgressRecord } from '../src/types/lms.ts';
import {
  buildMacroEconomicsDemoSeed,
  MACRO_COURSE_ID,
  MACRO_JOIN_CODE,
} from '../src/data/macroEconomicsLmsSeed.ts';
import {
  buildMicroEconomicsDemoSeed,
  MICRO_COURSE_ID,
  MICRO_JOIN_CODE,
} from '../src/data/microEconomicsLmsSeed.ts';
import {
  buildBusinessStatsDemoSeed,
  STAT_COURSE_ID,
  STAT_JOIN_CODE,
} from '../src/data/businessStatsLmsSeed.ts';
import {
  buildResearchMethodsDemoSeed,
  RESEARCH_COURSE_ID,
  RESEARCH_JOIN_CODE,
} from '../src/data/researchMethodsLmsSeed.ts';
import {
  buildCriticalThinkingDemoSeed,
  CRITICAL_COURSE_ID,
  CRITICAL_JOIN_CODE,
} from '../src/data/criticalThinkingLmsSeed.ts';
import {
  buildMarketingPrinciplesDemoSeed,
  MKTPRIN_COURSE_ID,
  MKTPRIN_JOIN_CODE,
} from '../src/data/marketingPrinciplesLmsSeed.ts';
import {
  buildInternationalEconomicsDemoSeed,
  INTECON_COURSE_ID,
  INTECON_JOIN_CODE,
} from '../src/data/internationalEconomicsLmsSeed.ts';
import {
  buildDigitalMarketingDemoSeed,
  DIGMKT_COURSE_ID,
  DIGMKT_JOIN_CODE,
} from '../src/data/digitalMarketingLmsSeed.ts';

test('parseVideoEmbedUrl handles YouTube, youtu.be, shorts, Vimeo, Google Drive, and invalid URLs', () => {
  assert.deepEqual(
    parseVideoEmbedUrl('https://www.youtube.com/watch?v=dQw4w9WgXcQ'),
    { provider: 'YOUTUBE', embedUrl: 'https://www.youtube.com/embed/dQw4w9WgXcQ?rel=0' },
  );
  assert.deepEqual(
    parseVideoEmbedUrl('https://youtu.be/abc12345XYZ'),
    { provider: 'YOUTUBE', embedUrl: 'https://www.youtube.com/embed/abc12345XYZ?rel=0' },
  );
  assert.deepEqual(
    parseVideoEmbedUrl('https://www.youtube.com/shorts/short999AA'),
    { provider: 'YOUTUBE', embedUrl: 'https://www.youtube.com/embed/short999AA?rel=0' },
  );
  assert.deepEqual(
    parseVideoEmbedUrl('https://vimeo.com/123456789'),
    { provider: 'VIMEO', embedUrl: 'https://player.vimeo.com/video/123456789' },
  );
  assert.deepEqual(
    parseVideoEmbedUrl('https://drive.google.com/file/d/1AbCdEf_12345/view?usp=sharing'),
    { provider: 'GOOGLE_DRIVE', embedUrl: 'https://drive.google.com/file/d/1AbCdEf_12345/preview' },
  );
  assert.deepEqual(parseVideoEmbedUrl('https://example.com/video'), {
    provider: 'UNKNOWN',
    embedUrl: '',
  });
});

test('parseDocumentPreviewUrl selects the correct inline preview strategy', () => {
  assert.deepEqual(
    parseDocumentPreviewUrl('/uploads/lms/202612/abc.pdf', '', 'application/pdf'),
    { strategy: 'PDF_EMBED', url: '/uploads/lms/202612/abc.pdf' },
  );
  assert.deepEqual(
    parseDocumentPreviewUrl('/uploads/lms/202612/slide.png', '', 'image/png'),
    { strategy: 'IMAGE', url: '/uploads/lms/202612/slide.png' },
  );
  assert.deepEqual(
    parseDocumentPreviewUrl('', 'https://drive.google.com/file/d/xyz987/view'),
    { strategy: 'GOOGLE_DRIVE_EMBED', url: 'https://drive.google.com/file/d/xyz987/preview' },
  );
  assert.deepEqual(
    parseDocumentPreviewUrl('/uploads/lms/202612/notes.pptx', ''),
    { strategy: 'OFFICE_DOWNLOAD', url: '/uploads/lms/202612/notes.pptx' },
  );
  assert.deepEqual(parseDocumentPreviewUrl('', 'https://example.com/doc'), {
    strategy: 'EXTERNAL_LINK',
    url: 'https://example.com/doc',
  });
});

const SAMPLE_QUESTIONS: Question[] = [
  {
    id: 'q1',
    courseId: 'c1',
    chapterCategory: 'Ch1',
    difficulty: 'EASY',
    type: 'SINGLE_CHOICE',
    content: 'What is scarcity?',
    options: [
      { id: 'a', text: 'Limited resources vs unlimited wants' },
      { id: 'b', text: 'Unlimited resources' },
    ],
    correctOptionIds: ['a'],
    explanation: 'Resources are always finite.',
    points: 1,
  },
  {
    id: 'q2',
    courseId: 'c1',
    chapterCategory: 'Ch1',
    difficulty: 'MEDIUM',
    type: 'FILL_IN_BLANK',
    content: 'Equilibrium occurs when supply ___ demand.',
    sampleAnswer: 'equals',
    points: 1,
  },
  {
    id: 'q3',
    courseId: 'c1',
    chapterCategory: 'Ch2',
    difficulty: 'HARD',
    type: 'ESSAY',
    content: 'Discuss externalities.',
    sampleAnswer: 'Market failure caused by spillover effects.',
    points: 2,
  },
];

test('convertQuestionsToPracticeSnapshot filters supported types and respects count', () => {
  const snapped = convertQuestionsToPracticeSnapshot(SAMPLE_QUESTIONS, 10, false);
  assert.equal(snapped.length, 2);
  assert.equal(snapped[0].id, 'q1');
  assert.deepEqual(snapped[0].correctOptionIds, ['a']);
  assert.equal(snapped[1].id, 'q2');
  assert.equal(snapped[1].sampleAnswer, 'equals');

  const capped = convertQuestionsToPracticeSnapshot(SAMPLE_QUESTIONS, 1, true, 42);
  assert.equal(capped.length, 1);
});

test('convertQuestionsToFlashcards maps answers and explanations cleanly', () => {
  const cards = convertQuestionsToFlashcards(SAMPLE_QUESTIONS);
  assert.equal(cards.length, 3);
  assert.ok(cards[0].back.includes('Limited resources vs unlimited wants'));
  assert.ok(cards[0].back.includes('Resources are always finite.'));
  assert.equal(cards[1].back, 'equals');
  assert.equal(cards[2].back, 'Market failure caused by spillover effects.');
});

test('computeClassProgressStats aggregates completion, quiz average, mastered flashcards, and wrong count', () => {
  const items: LmsItem[] = [
    {
      id: 'i1',
      classId: 'c1',
      moduleId: 'm1',
      itemType: 'ARTICLE',
      title: 'Note',
      summary: '',
      contentText: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      externalUrl: '',
      config: {},
      estimatedMinutes: 5,
      sortOrder: 0,
      isPublished: true,
      createdAt: '',
      updatedAt: '',
    },
    {
      id: 'i2',
      classId: 'c1',
      moduleId: 'm1',
      itemType: 'PRACTICE_QUIZ',
      title: 'Quiz',
      summary: '',
      contentText: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      externalUrl: '',
      config: {},
      estimatedMinutes: 10,
      sortOrder: 1,
      isPublished: true,
      createdAt: '',
      updatedAt: '',
    },
    {
      id: 'i3',
      classId: 'c1',
      moduleId: 'm1',
      itemType: 'FLASHCARDS',
      title: 'Cards',
      summary: '',
      contentText: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      externalUrl: '',
      config: {},
      estimatedMinutes: 5,
      sortOrder: 2,
      isPublished: true,
      createdAt: '',
      updatedAt: '',
    },
    {
      id: 'i4',
      classId: 'c1',
      moduleId: 'm1',
      itemType: 'DOCUMENT',
      title: 'Hidden Draft',
      summary: '',
      contentText: '',
      fileUrl: '',
      fileName: '',
      fileSize: 0,
      fileMime: '',
      externalUrl: '',
      config: {},
      estimatedMinutes: 5,
      sortOrder: 3,
      isPublished: false,
      createdAt: '',
      updatedAt: '',
    },
  ];

  const progressMap: Record<string, LmsProgressRecord> = {
    i1: {
      id: 'p1',
      classId: 'c1',
      itemId: 'i1',
      studentId: 's1',
      status: 'COMPLETED',
      score: null,
      maxScore: null,
      attemptsCount: 0,
      bestScore: null,
      payload: {},
      completedAt: '2026-12-21T00:00:00Z',
      updatedAt: '',
    },
    i2: {
      id: 'p2',
      classId: 'c1',
      itemId: 'i2',
      studentId: 's1',
      status: 'COMPLETED',
      score: 4,
      maxScore: 5,
      attemptsCount: 1,
      bestScore: 4,
      payload: { wrongQuestionIds: ['q9'] },
      completedAt: '2026-12-21T00:00:00Z',
      updatedAt: '',
    },
    i3: {
      id: 'p3',
      classId: 'c1',
      itemId: 'i3',
      studentId: 's1',
      status: 'IN_PROGRESS',
      score: null,
      maxScore: null,
      attemptsCount: 0,
      bestScore: null,
      payload: { flashcardRatings: { f1: 'MASTERED', f2: 'HARD', f3: 'MASTERED' } },
      completedAt: '',
      updatedAt: '',
    },
  };

  const stats = computeClassProgressStats(items, progressMap);
  assert.equal(stats.totalCount, 3);
  assert.equal(stats.completedCount, 2);
  assert.equal(stats.completionPercent, 67);
  assert.equal(stats.avgQuizPercent, 80);
  assert.equal(stats.masteredFlashcards, 2);
  assert.equal(stats.wrongQuestionsCount, 1);
});

test('formatFileSize formats bytes, KB, and MB cleanly', () => {
  assert.equal(formatFileSize(0), '0 B');
  assert.equal(formatFileSize(512), '512 B');
  assert.equal(formatFileSize(2048), '2.0 KB');
  assert.equal(formatFileSize(2 * 1024 * 1024), '2.00 MB');
});

test('Moodle helpers: deadlines, prerequisite lock, and course badges work deterministically', () => {
  const now = Date.parse('2026-12-21T12:00:00Z');
  assert.equal(getDeadlineStatus('2026-12-20T10:00:00Z', now).urgency, 'OVERDUE');
  assert.equal(getDeadlineStatus('2026-12-22T10:00:00Z', now).urgency, 'DUE_SOON');
  assert.equal(getDeadlineStatus('2026-12-30T10:00:00Z', now).urgency, 'UPCOMING');
  assert.equal(getDeadlineStatus('', now).urgency, 'NONE');

  const base = {
    classId: 'c1',
    moduleId: 'm1',
    summary: '',
    contentText: '',
    fileUrl: '',
    fileName: '',
    fileSize: 0,
    fileMime: '',
    externalUrl: '',
    estimatedMinutes: 10,
    sortOrder: 0,
    isPublished: true,
    createdAt: '',
    updatedAt: '',
  };
  const items: LmsItem[] = [
    { ...base, id: 'a1', itemType: 'ARTICLE', title: 'Lesson 1', config: {} },
    {
      ...base,
      id: 'a2',
      itemType: 'ASSIGNMENT',
      title: 'Homework 1',
      config: { prerequisiteItemId: 'a1', dueDate: '2026-12-22T12:00:00Z', maxPoints: 10 },
    },
  ];
  assert.deepEqual(isItemLockedByPrerequisite(items[1], items, {}), {
    locked: true,
    requiredTitle: 'Lesson 1',
  });

  const progDone: Record<string, LmsProgressRecord> = {
    a1: {
      id: 'p1',
      classId: 'c1',
      itemId: 'a1',
      studentId: 's1',
      status: 'COMPLETED',
      score: null,
      maxScore: null,
      attemptsCount: 1,
      bestScore: null,
      payload: {},
      completedAt: '2026-12-21T00:00:00Z',
      updatedAt: '',
    },
  };
  assert.deepEqual(isItemLockedByPrerequisite(items[1], items, progDone), {
    locked: false,
    requiredTitle: 'Lesson 1',
  });

  const deadlines = getUpcomingDeadlines(items, progDone, now);
  assert.equal(deadlines.length, 1);
  assert.equal(deadlines[0].item.id, 'a2');
  assert.equal(deadlines[0].urgency, 'DUE_SOON');

  const badges = computeCourseBadges(items, progDone);
  assert.equal(badges.find((b) => b.id === 'starter')?.earned, true);
  assert.equal(badges.find((b) => b.id === 'halfway')?.earned, true);
  assert.equal(badges.find((b) => b.id === 'completer')?.earned, false);
});

test('parseH5pEmbedUrl extracts iframe src, normalizes h5p.org node links, and blocks unsafe URLs', () => {
  assert.deepEqual(
    parseH5pEmbedUrl('https://h5p.org/h5p/embed/617'),
    { embedUrl: 'https://h5p.org/h5p/embed/617', isValid: true, provider: 'H5P_ORG' },
  );
  assert.deepEqual(
    parseH5pEmbedUrl('https://h5p.org/node/617'),
    { embedUrl: 'https://h5p.org/h5p/embed/617', isValid: true, provider: 'H5P_ORG' },
  );
  assert.deepEqual(
    parseH5pEmbedUrl('<iframe src="https://demo.h5p.com/content/12345/embed" width="1090" height="615"></iframe>'),
    { embedUrl: 'https://demo.h5p.com/content/12345/embed', isValid: true, provider: 'H5P_COM' },
  );
  assert.deepEqual(
    parseH5pEmbedUrl('https://moodle.university.edu/mod/hvp/embed.php?id=99'),
    { embedUrl: 'https://moodle.university.edu/mod/hvp/embed.php?id=99', isValid: true, provider: 'CUSTOM_HTTPS' },
  );
  assert.deepEqual(
    parseH5pEmbedUrl('javascript:alert(1)'),
    { embedUrl: '', isValid: false, provider: 'INVALID' },
  );
});

test('International LMS helpers: weighted grade, certificate code, risk classification, and .ics calendar', () => {
  const base = {
    classId: 'c1',
    moduleId: 'm1',
    summary: 'Summary',
    contentText: '',
    fileUrl: '',
    fileName: '',
    fileSize: 0,
    fileMime: '',
    externalUrl: '',
    estimatedMinutes: 10,
    sortOrder: 0,
    isPublished: true,
    createdAt: '',
    updatedAt: '',
  };
  const items: LmsItem[] = [
    { ...base, id: 'q1', itemType: 'PRACTICE_QUIZ', title: 'Quiz 1', config: {} },
    {
      ...base,
      id: 'as1',
      itemType: 'ASSIGNMENT',
      title: 'Essay 1',
      config: { maxPoints: 10, dueDate: '2026-12-28T16:00:00Z' },
    },
  ];
  const progressMap: Record<string, LmsProgressRecord> = {
    q1: {
      id: 'p1',
      classId: 'c1',
      itemId: 'q1',
      studentId: 's1',
      status: 'COMPLETED',
      score: 9,
      maxScore: 10,
      attemptsCount: 1,
      bestScore: 9,
      payload: {},
      completedAt: '2026-12-21T00:00:00Z',
      updatedAt: '',
    },
    as1: {
      id: 'p2',
      classId: 'c1',
      itemId: 'as1',
      studentId: 's1',
      status: 'COMPLETED',
      score: 8,
      maxScore: 10,
      attemptsCount: 1,
      bestScore: 8,
      payload: {},
      completedAt: '2026-12-21T00:00:00Z',
      updatedAt: '',
    },
  };

  const grade = computeWeightedCourseGrade(items, progressMap, {
    gradingWeights: { quizPercent: 30, assignmentPercent: 40, completionPercent: 30 },
    certificateEnabled: true,
    certificateMinCompletion: 80,
    certificateMinScore10: 5.0,
  });
  // 90*0.3 + 80*0.4 + 100*0.3 = 27 + 32 + 30 = 89% => 8.9/10 => A
  assert.equal(grade.weightedScore10, 8.9);
  assert.equal(grade.letterGrade, 'A');
  assert.equal(grade.certificateEligible, true);

  const code1 = buildLmsCertificateCode('VNE101', 'SV001', 'stu_1');
  const code2 = buildLmsCertificateCode('VNE101', 'SV001', 'stu_1');
  assert.equal(code1, code2);
  assert.ok(code1.startsWith('VNE-VNE101-'));

  assert.equal(classifyStudentRisk({ completionPercent: 20, avgQuizPercent: null, status: 'ACTIVE' }), 'AT_RISK');
  assert.equal(classifyStudentRisk({ completionPercent: 50, avgQuizPercent: 75, status: 'ACTIVE' }), 'NEEDS_ATTENTION');
  assert.equal(classifyStudentRisk({ completionPercent: 85, avgQuizPercent: 80, status: 'ACTIVE' }), 'ON_TRACK');

  const ics = buildLmsDeadlinesIcs(
    {
      id: 'c1',
      ownerId: 'o1',
      courseId: '',
      title: 'Microeconomics',
      description: '',
      semester: '',
      joinCode: 'VNE101',
      coverTheme: 'ocean-indigo',
      enrollmentMode: 'OPEN_CODE',
      status: 'PUBLISHED',
      allowQa: true,
      createdAt: '',
      updatedAt: '',
    },
    items,
  );
  assert.ok(ics.includes('BEGIN:VCALENDAR'));
  assert.ok(ics.includes('BEGIN:VEVENT'));
  assert.ok(ics.includes('[VNE101] Essay 1'));
  assert.ok(ics.includes('END:VCALENDAR'));
});

test('buildMacroEconomicsDemoSeed conforms to VNEconomics LMS Deep OER Course Standard v2.0 (000841)', () => {
  const seed = buildMacroEconomicsDemoSeed('2026-12-23T12:00:00Z');
  assert.equal(seed.lmsClass.id, MACRO_COURSE_ID);
  assert.equal(seed.lmsClass.joinCode, MACRO_JOIN_CODE);
  assert.equal(seed.lmsClass.enrollmentMode, 'OPEN_CATALOG');
  assert.equal(seed.lmsClass.status, 'PUBLISHED');
  assert.equal(seed.modules.length, 8);
  assert.equal(seed.modules[0].id, 'pub_m00');
  assert.equal(seed.items.length, 26);
  assert.ok(seed.items.every((it) => it.isPublished));
  assert.equal(seed.lmsClass.syllabus?.instructorName, 'Ban biên tập VNEconomics');
  assert.equal(seed.lmsClass.syllabus?.contactEmail, 'info.vneconomics@gmail.com');
  assert.equal(seed.lmsClass.syllabus?.learningOutcomes?.length, 5);
  assert.ok(seed.lmsClass.syllabus?.capstoneScenario?.deliverables.length);
  assert.ok((seed.lmsClass.syllabus?.resourcePortals?.length || 0) >= 8);
  assert.deepEqual(seed.lmsClass.syllabus?.gradingWeights, {
    quizPercent: 60,
    assignmentPercent: 20,
    completionPercent: 20,
  });

  // All 7 chapter articles have verified YouTube video embeds
  const chapterArticles = seed.items.filter(
    (it) => it.itemType === 'ARTICLE' && it.moduleId !== 'pub_m00',
  );
  assert.equal(chapterArticles.length, 7);
  for (const art of chapterArticles) {
    assert.equal(parseVideoEmbedUrl(art.externalUrl).provider, 'YOUTUBE');
  }

  // All 7 chapters have 6-card Flashcard decks (42 total)
  const decks = seed.items.filter((it) => it.itemType === 'FLASHCARDS');
  assert.equal(decks.length, 7);
  assert.ok(decks.every((d) => (d.config.flashcards?.length || 0) >= 6));

  // All 7 quizzes are timed and have >= 6 questions (12 in final exam)
  const quizzes = seed.items.filter((it) => it.itemType === 'PRACTICE_QUIZ');
  assert.equal(quizzes.length, 7);
  assert.ok(quizzes.every((q) => (q.config.timeLimitMinutes || 0) >= 10));
  assert.ok(quizzes.every((q) => (q.config.questions?.length || 0) >= 6));
  const finalQuiz = seed.items.find((it) => it.id === 'pub_i07_final');
  assert.equal(finalQuiz?.config.questions?.length, 12);
  assert.equal(finalQuiz?.config.timeLimitMinutes, 20);

  // Both assignments have 6-criteria rubric summing to 100%
  const assignments = seed.items.filter((it) => it.itemType === 'ASSIGNMENT');
  assert.equal(assignments.length, 2);
  for (const a of assignments) {
    assert.ok(a.contentText.includes('RUBRIC CHẤM ĐIỂM BÀI TẬP'));
    assert.equal(a.config.rubric?.length, 6);
    const weightSum = (a.config.rubric || []).reduce((s, r) => s + r.weightPercent, 0);
    assert.equal(weightSum, 100);
  }
});

test('buildMicroEconomicsDemoSeed conforms to VNEconomics LMS Deep OER Course Standard v2.0 (000840)', () => {
  const seed = buildMicroEconomicsDemoSeed('2026-12-23T14:00:00Z');
  assert.equal(seed.lmsClass.id, MICRO_COURSE_ID);
  assert.equal(seed.lmsClass.joinCode, MICRO_JOIN_CODE);
  assert.equal(seed.lmsClass.enrollmentMode, 'OPEN_CATALOG');
  assert.equal(seed.lmsClass.status, 'PUBLISHED');
  assert.equal(seed.modules.length, 10);
  assert.equal(seed.modules[0].id, 'mic_m00');
  assert.equal(seed.items.length, 32);
  assert.ok(seed.items.every((it) => it.isPublished));
  assert.equal(seed.lmsClass.syllabus?.instructorName, 'Ban biên tập VNEconomics');
  assert.equal(seed.lmsClass.syllabus?.contactEmail, 'info.vneconomics@gmail.com');
  assert.equal(seed.lmsClass.syllabus?.learningOutcomes?.length, 5);
  assert.ok(seed.lmsClass.syllabus?.capstoneScenario?.deliverables.length);
  assert.ok((seed.lmsClass.syllabus?.resourcePortals?.length || 0) >= 6);
  assert.deepEqual(seed.lmsClass.syllabus?.gradingWeights, {
    quizPercent: 60,
    assignmentPercent: 20,
    completionPercent: 20,
  });

  // All 9 chapter articles have verified YouTube video embeds
  const chapterArticles = seed.items.filter(
    (it) => it.itemType === 'ARTICLE' && it.moduleId !== 'mic_m00',
  );
  assert.equal(chapterArticles.length, 9);
  for (const art of chapterArticles) {
    assert.equal(parseVideoEmbedUrl(art.externalUrl).provider, 'YOUTUBE');
  }

  // All 9 chapters have 6-card Flashcard decks (54 total)
  const decks = seed.items.filter((it) => it.itemType === 'FLASHCARDS');
  assert.equal(decks.length, 9);
  assert.ok(decks.every((d) => (d.config.flashcards?.length || 0) >= 6));

  // All 9 quizzes are timed and have >= 6 questions (12 in final exam)
  const quizzes = seed.items.filter((it) => it.itemType === 'PRACTICE_QUIZ');
  assert.equal(quizzes.length, 9);
  assert.ok(quizzes.every((q) => (q.config.timeLimitMinutes || 0) >= 10));
  assert.ok(quizzes.every((q) => (q.config.questions?.length || 0) >= 6));
  const finalQuiz = seed.items.find((it) => it.id === 'mic_i09_final');
  assert.equal(finalQuiz?.config.questions?.length, 12);
  assert.equal(finalQuiz?.config.timeLimitMinutes, 20);

  // Both assignments have 6-criteria RUB002 rubric summing to 100%
  const assignments = seed.items.filter((it) => it.itemType === 'ASSIGNMENT');
  assert.equal(assignments.length, 2);
  for (const a of assignments) {
    assert.ok(a.contentText.includes('RUBRIC CHẤM ĐIỂM BÀI TẬP'));
    assert.equal(a.config.rubric?.length, 6);
    const weightSum = (a.config.rubric || []).reduce((s, r) => s + r.weightPercent, 0);
    assert.equal(weightSum, 100);
  }
});

test('buildBusinessStatsDemoSeed conforms to VNEconomics LMS Deep OER Course Standard v2.0 (075456)', () => {
  const seed = buildBusinessStatsDemoSeed('2026-12-23T14:25:00Z');
  assert.equal(seed.lmsClass.id, STAT_COURSE_ID);
  assert.equal(seed.lmsClass.joinCode, STAT_JOIN_CODE);
  assert.equal(seed.lmsClass.enrollmentMode, 'OPEN_CATALOG');
  assert.equal(seed.lmsClass.status, 'PUBLISHED');
  assert.equal(seed.modules.length, 7);
  assert.equal(seed.modules[0].id, 'stat_m00');
  assert.equal(seed.items.length, 25);
  assert.ok(seed.items.every((it) => it.isPublished));
  assert.equal(seed.lmsClass.syllabus?.instructorName, 'Ban biên tập VNEconomics');
  assert.equal(seed.lmsClass.syllabus?.contactEmail, 'info.vneconomics@gmail.com');
  assert.equal(seed.lmsClass.syllabus?.learningOutcomes?.length, 5);
  assert.ok(seed.lmsClass.syllabus?.capstoneScenario?.deliverables.length);
  assert.ok((seed.lmsClass.syllabus?.resourcePortals?.length || 0) >= 6);
  assert.deepEqual(seed.lmsClass.syllabus?.gradingWeights, {
    quizPercent: 60,
    assignmentPercent: 20,
    completionPercent: 20,
  });

  // Chapter 4 is split into 3 short lectures; every chapter opens with a YouTube video lecture
  const chapterArticles = seed.items.filter(
    (it) => it.itemType === 'ARTICLE' && it.moduleId !== 'stat_m00',
  );
  assert.equal(chapterArticles.length, 8);
  assert.equal(chapterArticles.filter((it) => it.moduleId === 'stat_m04').length, 3);
  const openingArticles = chapterArticles.filter((it) => it.sortOrder === 0);
  assert.equal(openingArticles.length, 6);
  for (const art of openingArticles) {
    assert.equal(parseVideoEmbedUrl(art.externalUrl).provider, 'YOUTUBE');
  }

  // All 6 chapters have 6-card Flashcard decks (36 total)
  const decks = seed.items.filter((it) => it.itemType === 'FLASHCARDS');
  assert.equal(decks.length, 6);
  assert.ok(decks.every((d) => (d.config.flashcards?.length || 0) >= 6));

  // All 6 quizzes are timed and have >= 6 questions (12 in final exam)
  const quizzes = seed.items.filter((it) => it.itemType === 'PRACTICE_QUIZ');
  assert.equal(quizzes.length, 6);
  assert.ok(quizzes.every((q) => (q.config.timeLimitMinutes || 0) >= 10));
  assert.ok(quizzes.every((q) => (q.config.questions?.length || 0) >= 6));
  const finalQuiz = seed.items.find((it) => it.id === 'stat_i06_final');
  assert.equal(finalQuiz?.config.questions?.length, 12);
  assert.equal(finalQuiz?.config.timeLimitMinutes, 20);

  // Both assignments have RUB002 rubric (5% + 95% = 100%)
  const assignments = seed.items.filter((it) => it.itemType === 'ASSIGNMENT');
  assert.equal(assignments.length, 2);
  for (const a of assignments) {
    assert.ok(a.contentText.includes('RUBRIC CHẤM ĐIỂM BÀI TẬP'));
    assert.equal(a.config.rubric?.length, 2);
    const weightSum = (a.config.rubric || []).reduce((s, r) => s + r.weightPercent, 0);
    assert.equal(weightSum, 100);
  }
});

test('buildResearchMethodsDemoSeed conforms to VNEconomics LMS Deep OER Course Standard v2.1 (079772)', () => {
  const seed = buildResearchMethodsDemoSeed('2026-12-24T09:30:00Z');
  assert.equal(seed.lmsClass.id, RESEARCH_COURSE_ID);
  assert.equal(seed.lmsClass.joinCode, RESEARCH_JOIN_CODE);
  assert.equal(seed.lmsClass.enrollmentMode, 'OPEN_CATALOG');
  assert.equal(seed.lmsClass.status, 'PUBLISHED');
  assert.equal(seed.modules.length, 8);
  assert.equal(seed.modules[0].id, 'res_m00');
  assert.equal(seed.items.length, 26);
  assert.ok(seed.items.every((it) => it.isPublished));
  assert.equal(seed.lmsClass.syllabus?.instructorName, 'Ban biên tập VNEconomics');
  assert.equal(seed.lmsClass.syllabus?.contactEmail, 'info.vneconomics@gmail.com');
  assert.equal(seed.lmsClass.syllabus?.learningOutcomes?.length, 5);
  assert.ok(seed.lmsClass.syllabus?.capstoneScenario?.deliverables.length);
  assert.ok((seed.lmsClass.syllabus?.resourcePortals?.length || 0) >= 6);
  assert.deepEqual(seed.lmsClass.syllabus?.gradingWeights, {
    quizPercent: 50,
    assignmentPercent: 30,
    completionPercent: 20,
  });

  // All 7 chapter articles have verified YouTube video embeds + Rich Markdown v2.1 formatting
  const chapterArticles = seed.items.filter(
    (it) => it.itemType === 'ARTICLE' && it.moduleId !== 'res_m00',
  );
  assert.equal(chapterArticles.length, 7);
  for (const art of chapterArticles) {
    assert.equal(parseVideoEmbedUrl(art.externalUrl).provider, 'YOUTUBE');
    assert.ok(art.contentText.includes('## '));
    assert.ok(art.contentText.includes('> [!EXAMPLE]'));
    assert.ok(art.contentText.includes('> [!WARNING]'));
  }

  // All 7 chapters have 6-card Flashcard decks (42 total)
  const decks = seed.items.filter((it) => it.itemType === 'FLASHCARDS');
  assert.equal(decks.length, 7);
  assert.ok(decks.every((d) => (d.config.flashcards?.length || 0) >= 6));

  // All 7 quizzes are timed and have >= 6 questions (12 in final exam)
  const quizzes = seed.items.filter((it) => it.itemType === 'PRACTICE_QUIZ');
  assert.equal(quizzes.length, 7);
  assert.ok(quizzes.every((q) => (q.config.timeLimitMinutes || 0) >= 10));
  assert.ok(quizzes.every((q) => (q.config.questions?.length || 0) >= 6));
  const finalQuiz = seed.items.find((it) => it.id === 'res_i07_final_quiz');
  assert.equal(finalQuiz?.config.questions?.length, 12);
  assert.equal(finalQuiz?.config.timeLimitMinutes, 20);

  // Both assignments have 5-criterion Rubrics (RUB018b & RUB019b) totaling 100%
  const assignments = seed.items.filter((it) => it.itemType === 'ASSIGNMENT');
  assert.equal(assignments.length, 2);
  for (const a of assignments) {
    assert.equal(a.config.rubric?.length, 5);
    const weightSum = (a.config.rubric || []).reduce((s, r) => s + r.weightPercent, 0);
    assert.equal(weightSum, 100);
  }
});

test('buildCriticalThinkingDemoSeed conforms to VNEconomics LMS Deep OER Course Standard v2.1 (078515)', () => {
  const seed = buildCriticalThinkingDemoSeed('2026-12-24T09:45:00Z');
  assert.equal(seed.lmsClass.id, CRITICAL_COURSE_ID);
  assert.equal(seed.lmsClass.joinCode, CRITICAL_JOIN_CODE);
  assert.equal(seed.lmsClass.enrollmentMode, 'OPEN_CATALOG');
  assert.equal(seed.lmsClass.status, 'PUBLISHED');
  assert.equal(seed.modules.length, 6);
  assert.equal(seed.modules[0].id, 'crt_m00');
  assert.equal(seed.items.length, 20);
  assert.ok(seed.items.every((it) => it.isPublished));
  assert.equal(seed.lmsClass.syllabus?.instructorName, 'Ban biên tập VNEconomics');
  assert.equal(seed.lmsClass.syllabus?.contactEmail, 'info.vneconomics@gmail.com');
  assert.equal(seed.lmsClass.syllabus?.learningOutcomes?.length, 5);
  assert.ok(seed.lmsClass.syllabus?.capstoneScenario?.deliverables.length);
  assert.ok((seed.lmsClass.syllabus?.resourcePortals?.length || 0) >= 6);
  assert.deepEqual(seed.lmsClass.syllabus?.gradingWeights, {
    quizPercent: 50,
    assignmentPercent: 20,
    completionPercent: 30,
  });

  // All 5 chapter articles have verified YouTube video embeds + Rich Markdown v2.1 formatting
  const chapterArticles = seed.items.filter(
    (it) => it.itemType === 'ARTICLE' && it.moduleId !== 'crt_m00',
  );
  assert.equal(chapterArticles.length, 5);
  for (const art of chapterArticles) {
    assert.equal(parseVideoEmbedUrl(art.externalUrl).provider, 'YOUTUBE');
    assert.ok(art.contentText.includes('## '));
    assert.ok(art.contentText.includes('> [!EXAMPLE]'));
    assert.ok(art.contentText.includes('> [!WARNING]'));
  }

  // All 5 chapters have 6-card Flashcard decks (30 total)
  const decks = seed.items.filter((it) => it.itemType === 'FLASHCARDS');
  assert.equal(decks.length, 5);
  assert.ok(decks.every((d) => (d.config.flashcards?.length || 0) >= 6));

  // All 5 quizzes are timed and have >= 6 questions (12 in final exam)
  const quizzes = seed.items.filter((it) => it.itemType === 'PRACTICE_QUIZ');
  assert.equal(quizzes.length, 5);
  assert.ok(quizzes.every((q) => (q.config.timeLimitMinutes || 0) >= 10));
  assert.ok(quizzes.every((q) => (q.config.questions?.length || 0) >= 6));
  const finalQuiz = seed.items.find((it) => it.id === 'crt_i05_final_quiz');
  assert.equal(finalQuiz?.config.questions?.length, 12);
  assert.equal(finalQuiz?.config.timeLimitMinutes, 20);

  // Both assignments have 5-criterion Rubrics totaling 100%
  const assignments = seed.items.filter((it) => it.itemType === 'ASSIGNMENT');
  assert.equal(assignments.length, 2);
  for (const a of assignments) {
    assert.equal(a.config.rubric?.length, 5);
    const weightSum = (a.config.rubric || []).reduce((s, r) => s + r.weightPercent, 0);
    assert.equal(weightSum, 100);
  }
});

test('buildInternationalEconomicsDemoSeed conforms to VNEconomics LMS Deep OER Course Standard v2.1 (000838)', () => {
  const seed = buildInternationalEconomicsDemoSeed('2026-12-24T10:30:00Z');
  assert.equal(seed.lmsClass.id, INTECON_COURSE_ID);
  assert.equal(seed.lmsClass.joinCode, INTECON_JOIN_CODE);
  assert.equal(seed.lmsClass.enrollmentMode, 'OPEN_CATALOG');
  assert.equal(seed.lmsClass.status, 'PUBLISHED');
  assert.equal(seed.modules.length, 5);
  assert.equal(seed.modules[0].id, 'int_m00');
  assert.equal(seed.items.length, 19);
  assert.ok(seed.items.every((it) => it.isPublished));
  assert.equal(seed.lmsClass.syllabus?.instructorName, 'Ban biên tập VNEconomics');
  assert.equal(seed.lmsClass.syllabus?.contactEmail, 'info.vneconomics@gmail.com');
  assert.equal(seed.lmsClass.syllabus?.learningOutcomes?.length, 6);
  assert.ok(seed.lmsClass.syllabus?.capstoneScenario?.deliverables.length);
  assert.ok((seed.lmsClass.syllabus?.resourcePortals?.length || 0) >= 6);
  assert.deepEqual(seed.lmsClass.syllabus?.gradingWeights, {
    quizPercent: 60,
    assignmentPercent: 20,
    completionPercent: 20,
  });

  // All 5 chapter articles have verified YouTube video embeds + Rich Markdown v2.1 formatting
  const chapterArticles = seed.items.filter(
    (it) => it.itemType === 'ARTICLE' && it.moduleId !== 'int_m00',
  );
  assert.equal(chapterArticles.length, 5);
  for (const art of chapterArticles) {
    assert.equal(parseVideoEmbedUrl(art.externalUrl).provider, 'YOUTUBE');
    assert.ok(art.contentText.includes('## '));
    assert.ok(art.contentText.includes('> [!EXAMPLE]'));
    assert.ok(art.contentText.includes('> [!WARNING]'));
  }

  // All 4 chapters have Flashcard decks (>= 6 cards each, 26 total)
  const decks = seed.items.filter((it) => it.itemType === 'FLASHCARDS');
  assert.equal(decks.length, 4);
  assert.ok(decks.every((d) => (d.config.flashcards?.length || 0) >= 6));

  // All 5 quizzes are timed and have >= 6 questions (12 in final exam)
  const quizzes = seed.items.filter((it) => it.itemType === 'PRACTICE_QUIZ');
  assert.equal(quizzes.length, 5);
  assert.ok(quizzes.every((q) => (q.config.timeLimitMinutes || 0) >= 10));
  assert.ok(quizzes.every((q) => (q.config.questions?.length || 0) >= 6));
  const finalQuiz = seed.items.find((it) => it.id === 'int_i04_final_quiz');
  assert.equal(finalQuiz?.config.questions?.length, 12);
  assert.equal(finalQuiz?.config.timeLimitMinutes, 20);

  // Both assignments have Rubrics (RUB018b & RUB011) totaling 100%
  const assignments = seed.items.filter((it) => it.itemType === 'ASSIGNMENT');
  assert.equal(assignments.length, 2);
  for (const a of assignments) {
    const weightSum = (a.config.rubric || []).reduce((s, r) => s + r.weightPercent, 0);
    assert.equal(weightSum, 100);
  }
});

test('buildDigitalMarketingDemoSeed conforms to VNEconomics LMS Deep OER Course Standard v2.1 (078220)', () => {
  const seed = buildDigitalMarketingDemoSeed('2026-12-24T10:40:00Z');
  assert.equal(seed.lmsClass.id, DIGMKT_COURSE_ID);
  assert.equal(seed.lmsClass.joinCode, DIGMKT_JOIN_CODE);
  assert.equal(seed.lmsClass.enrollmentMode, 'OPEN_CATALOG');
  assert.equal(seed.lmsClass.status, 'PUBLISHED');
  assert.equal(seed.modules.length, 10);
  assert.equal(seed.modules[0].id, 'dig_m00');
  assert.equal(seed.items.length, 32);
  assert.ok(seed.items.every((it) => it.isPublished));
  assert.equal(seed.lmsClass.syllabus?.instructorName, 'Ban biên tập VNEconomics');
  assert.equal(seed.lmsClass.syllabus?.contactEmail, 'info.vneconomics@gmail.com');
  assert.equal(seed.lmsClass.syllabus?.learningOutcomes?.length, 5);
  assert.ok(seed.lmsClass.syllabus?.capstoneScenario?.deliverables.length);
  assert.ok((seed.lmsClass.syllabus?.resourcePortals?.length || 0) >= 8);
  assert.deepEqual(seed.lmsClass.syllabus?.gradingWeights, {
    quizPercent: 50,
    assignmentPercent: 20,
    completionPercent: 30,
  });

  // All 9 chapter articles have verified YouTube video embeds + Rich Markdown v2.1 formatting
  const chapterArticles = seed.items.filter(
    (it) => it.itemType === 'ARTICLE' && it.moduleId !== 'dig_m00',
  );
  assert.equal(chapterArticles.length, 9);
  for (const art of chapterArticles) {
    assert.equal(parseVideoEmbedUrl(art.externalUrl).provider, 'YOUTUBE');
    assert.ok(art.contentText.includes('## '));
    assert.ok(art.contentText.includes('> [!EXAMPLE]'));
    assert.ok(art.contentText.includes('> [!WARNING]'));
  }

  // All 9 chapters have 6-card Flashcard decks (54 total)
  const decks = seed.items.filter((it) => it.itemType === 'FLASHCARDS');
  assert.equal(decks.length, 9);
  assert.ok(decks.every((d) => (d.config.flashcards?.length || 0) >= 6));

  // All 9 quizzes are timed and have >= 6 questions (12 in final exam)
  const quizzes = seed.items.filter((it) => it.itemType === 'PRACTICE_QUIZ');
  assert.equal(quizzes.length, 9);
  assert.ok(quizzes.every((q) => (q.config.timeLimitMinutes || 0) >= 10));
  assert.ok(quizzes.every((q) => (q.config.questions?.length || 0) >= 6));
  const finalQuiz = seed.items.find((it) => it.id === 'dig_i09_final_quiz');
  assert.equal(finalQuiz?.config.questions?.length, 12);
  assert.equal(finalQuiz?.config.timeLimitMinutes, 20);

  // Both assignments have 5-criterion Rubrics totaling 100%
  const assignments = seed.items.filter((it) => it.itemType === 'ASSIGNMENT');
  assert.equal(assignments.length, 2);
  for (const a of assignments) {
    assert.equal(a.config.rubric?.length, 5);
    const weightSum = (a.config.rubric || []).reduce((s, r) => s + r.weightPercent, 0);
    assert.equal(weightSum, 100);
  }
});

test('buildMarketingPrinciplesDemoSeed conforms to VNEconomics LMS Deep OER Course Standard v2.1 (077275)', () => {
  const seed = buildMarketingPrinciplesDemoSeed('2026-12-24T10:50:00Z');
  assert.equal(seed.lmsClass.id, MKTPRIN_COURSE_ID);
  assert.equal(seed.lmsClass.joinCode, MKTPRIN_JOIN_CODE);
  assert.equal(seed.lmsClass.enrollmentMode, 'OPEN_CATALOG');
  assert.equal(seed.lmsClass.status, 'PUBLISHED');
  assert.equal(seed.modules.length, 10);
  assert.equal(seed.modules[0].id, 'mkt_m00');
  assert.equal(seed.items.length, 32);
  assert.ok(seed.items.every((it) => it.isPublished));
  assert.equal(seed.lmsClass.syllabus?.instructorName, 'Ban biên tập VNEconomics');
  assert.equal(seed.lmsClass.syllabus?.contactEmail, 'info.vneconomics@gmail.com');
  assert.equal(seed.lmsClass.syllabus?.learningOutcomes?.length, 6);
  assert.ok(seed.lmsClass.syllabus?.capstoneScenario?.deliverables.length);
  assert.ok((seed.lmsClass.syllabus?.resourcePortals?.length || 0) >= 6);
  assert.deepEqual(seed.lmsClass.syllabus?.gradingWeights, {
    quizPercent: 60,
    assignmentPercent: 20,
    completionPercent: 20,
  });

  // All 9 chapter articles have verified YouTube video embeds + Rich Markdown v2.1 formatting
  const chapterArticles = seed.items.filter(
    (it) => it.itemType === 'ARTICLE' && it.moduleId !== 'mkt_m00',
  );
  assert.equal(chapterArticles.length, 9);
  for (const art of chapterArticles) {
    assert.equal(parseVideoEmbedUrl(art.externalUrl).provider, 'YOUTUBE');
    assert.ok(art.contentText.includes('## '));
    assert.ok(art.contentText.includes('> [!EXAMPLE]'));
    assert.ok(art.contentText.includes('> [!WARNING]'));
  }

  // All 9 chapters have 6-card Flashcard decks (54 total)
  const decks = seed.items.filter((it) => it.itemType === 'FLASHCARDS');
  assert.equal(decks.length, 9);
  assert.ok(decks.every((d) => (d.config.flashcards?.length || 0) >= 6));

  // All 9 quizzes are timed and have >= 6 questions (12 in final exam)
  const quizzes = seed.items.filter((it) => it.itemType === 'PRACTICE_QUIZ');
  assert.equal(quizzes.length, 9);
  assert.ok(quizzes.every((q) => (q.config.timeLimitMinutes || 0) >= 10));
  assert.ok(quizzes.every((q) => (q.config.questions?.length || 0) >= 6));
  const finalQuiz = seed.items.find((it) => it.id === 'mkt_i09_final');
  assert.equal(finalQuiz?.config.questions?.length, 12);
  assert.equal(finalQuiz?.config.timeLimitMinutes, 20);

  // Both assignments have Rubrics (3-criterion Group Work & 9-criterion Presentation) totaling 100%
  const assignments = seed.items.filter((it) => it.itemType === 'ASSIGNMENT');
  assert.equal(assignments.length, 2);
  for (const a of assignments) {
    const weightSum = (a.config.rubric || []).reduce((s, r) => s + r.weightPercent, 0);
    assert.equal(weightSum, 100);
  }
});
