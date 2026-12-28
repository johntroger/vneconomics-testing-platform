import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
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
import {
  extractCourseCredits,
  countCatalogFacets,
  filterAndSortCatalog,
  hasExplicitCatalogCategory,
  normalizeCatalogSearchText,
  resolveCatalogCategory,
  LMS_CATALOG_CATEGORIES,
  type LmsCatalogFilterState,
} from '../src/utils/lmsCatalogFilter.ts';
import type { LmsCatalogCourse, LmsItem, LmsProgressRecord } from '../src/types/lms.ts';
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
import {
  buildEcommerceDemoSeed,
  ECOM_COURSE_ID,
  ECOM_JOIN_CODE,
} from '../src/data/ecommerceLmsSeed.ts';
import {
  BLOCKCHAIN_COURSE_ID,
  BLOCKCHAIN_JOIN_CODE,
  buildBlockchainDemoSeed,
} from '../src/data/blockchainLmsSeed.ts';
import {
  buildEnglishDigitalEconomicsDemoSeed,
  ENGDIG_COURSE_ID,
  ENGDIG_JOIN_CODE,
} from '../src/data/englishDigitalEconomicsLmsSeed.ts';
import {
  buildDatabasesEconomicsDemoSeed,
  DBECON_COURSE_ID,
  DBECON_JOIN_CODE,
} from '../src/data/databasesEconomicsLmsSeed.ts';
import {
  buildIntroDigitalEconomicsDemoSeed,
  DIGEC_COURSE_ID,
  DIGEC_JOIN_CODE,
} from '../src/data/introDigitalEconomicsLmsSeed.ts';
import {
  buildMultimediaCommDemoSeed,
  MMED_COURSE_ID,
  MMED_JOIN_CODE,
} from '../src/data/multimediaCommLmsSeed.ts';
import {
  buildProfessionalEtiquetteDemoSeed,
  PROF_COURSE_ID,
  PROF_JOIN_CODE,
} from '../src/data/professionalEtiquetteLmsSeed.ts';
import {
  buildProjectManagementDemoSeed,
  PROJ_COURSE_ID,
  PROJ_JOIN_CODE,
} from '../src/data/projectManagementLmsSeed.ts';
import {
  buildCrmDemoSeed,
  CRM_COURSE_ID,
  CRM_JOIN_CODE,
} from '../src/data/crmLmsSeed.ts';
import {
  buildExportImportDemoSeed,
  EXIM_COURSE_ID,
  EXIM_JOIN_CODE,
} from '../src/data/exportImportLmsSeed.ts';
import {
  buildCustomerCareDemoSeed,
  CARE_COURSE_ID,
  CARE_JOIN_CODE,
} from '../src/data/customerCareLmsSeed.ts';
import {
  buildPublicRelationsDemoSeed,
  PR_COURSE_ID,
  PR_JOIN_CODE,
} from '../src/data/publicRelationsLmsSeed.ts';
import {
  buildServicesMarketingDemoSeed,
  SVMK_COURSE_ID,
  SVMK_JOIN_CODE,
} from '../src/data/servicesMarketingLmsSeed.ts';
import {
  buildInternationalMarketingDemoSeed,
  IMKT_COURSE_ID,
  IMKT_JOIN_CODE,
} from '../src/data/internationalMarketingLmsSeed.ts';
import {
  buildProductManagementDemoSeed,
  PROD_COURSE_ID,
  PROD_JOIN_CODE,
} from '../src/data/productManagementLmsSeed.ts';
import {
  buildRiskManagementDemoSeed,
  RISK_COURSE_ID,
  RISK_JOIN_CODE,
} from '../src/data/riskManagementLmsSeed.ts';
import {
  buildInternationalBusinessLawDemoSeed,
  IBLAW_COURSE_ID,
  IBLAW_JOIN_CODE,
} from '../src/data/internationalBusinessLawLmsSeed.ts';
import {
  buildOperationsQualityDemoSeed,
  OPSQ_COURSE_ID,
  OPSQ_JOIN_CODE,
} from '../src/data/operationsQualityLmsSeed.ts';
import {
  buildIntegratedMarketingCommDemoSeed,
  IMC_COURSE_ID,
  IMC_JOIN_CODE,
} from '../src/data/integratedMarketingCommLmsSeed.ts';
import {
  buildEventManagementDemoSeed,
  EVT_COURSE_ID,
  EVT_JOIN_CODE,
} from '../src/data/eventManagementLmsSeed.ts';
import {
  buildBrandManagementDemoSeed,
  BRD_COURSE_ID,
  BRD_JOIN_CODE,
} from '../src/data/brandManagementLmsSeed.ts';
import {
  buildEnglishLevel1DemoSeed,
  ENA_COURSE_ID,
  ENA_JOIN_CODE,
} from '../src/data/englishLevel1LmsSeed.ts';
import {
  buildEnglishLevel2DemoSeed,
  ENB_COURSE_ID,
  ENB_JOIN_CODE,
} from '../src/data/englishLevel2LmsSeed.ts';
import {
  buildEnglishLevel3DemoSeed,
  ENC_COURSE_ID,
  ENC_JOIN_CODE,
} from '../src/data/englishLevel3LmsSeed.ts';
import {
  buildEnglishLevel4DemoSeed,
  ENE_COURSE_ID,
  ENE_JOIN_CODE,
} from '../src/data/englishLevel4LmsSeed.ts';
import {
  buildEnglishLevel5DemoSeed,
  ENF_COURSE_ID,
  ENF_JOIN_CODE,
} from '../src/data/englishLevel5LmsSeed.ts';
import {
  buildEnglishLevel6DemoSeed,
  ENH_COURSE_ID,
  ENH_JOIN_CODE,
} from '../src/data/englishLevel6LmsSeed.ts';
import {
  buildHoChiMinhIdeologyDemoSeed,
  HCM_COURSE_ID,
  HCM_JOIN_CODE,
} from '../src/data/hoChiMinhIdeologyLmsSeed.ts';
import {
  buildScientificSocialismDemoSeed,
  CNS_COURSE_ID,
  CNS_JOIN_CODE,
} from '../src/data/scientificSocialismLmsSeed.ts';
import {
  buildProbabilityStatisticsDemoSeed,
  PST_COURSE_ID,
  PST_JOIN_CODE,
} from '../src/data/probabilityStatisticsLmsSeed.ts';
import {
  buildBigDataAnalyticsDemoSeed,
  BDA_COURSE_ID,
  BDA_JOIN_CODE,
} from '../src/data/bigDataAnalyticsLmsSeed.ts';
import {
  buildDigitalTransformationDemoSeed,
  CDS_COURSE_ID,
  CDS_JOIN_CODE,
} from '../src/data/digitalTransformationLmsSeed.ts';
import {
  buildAiInBusinessDemoSeed,
  AIB_COURSE_ID,
  AIB_JOIN_CODE,
} from '../src/data/aiInBusinessLmsSeed.ts';
import {
  buildPoliticalEconomyDemoSeed,
  PEC_COURSE_ID,
  PEC_JOIN_CODE,
} from '../src/data/politicalEconomyLmsSeed.ts';
import {
  buildDigitalStrategyDemoSeed,
  SDE_COURSE_ID,
  SDE_JOIN_CODE,
} from '../src/data/digitalStrategyLmsSeed.ts';
import {
  buildAccountingPrinciplesDemoSeed,
  ACC_COURSE_ID,
  ACC_JOIN_CODE,
} from '../src/data/accountingPrinciplesLmsSeed.ts';
import {
  buildPartyHistoryDemoSeed,
  CPH_COURSE_ID,
  CPH_JOIN_CODE,
} from '../src/data/partyHistoryLmsSeed.ts';
import {
  buildFinancialTechnologyDemoSeed,
  FTC_COURSE_ID,
  FTC_JOIN_CODE,
} from '../src/data/financialTechnologyLmsSeed.ts';
import {
  buildGeneralLawDemoSeed,
  GLW_COURSE_ID,
  GLW_JOIN_CODE,
} from '../src/data/generalLawLmsSeed.ts';
import {
  buildMultichannelSalesDemoSeed,
  MCS_COURSE_ID,
  MCS_JOIN_CODE,
} from '../src/data/multichannelSalesLmsSeed.ts';
import {
  buildBusinessIntelligenceDemoSeed,
  BIN_COURSE_ID,
  BIN_JOIN_CODE,
} from '../src/data/businessIntelligenceLmsSeed.ts';
import {
  buildManagementInfoSystemsDemoSeed,
  MIS_COURSE_ID,
  MIS_JOIN_CODE,
} from '../src/data/managementInfoSystemsLmsSeed.ts';
import {
  buildEcommerceSecurityDemoSeed,
  SEC_COURSE_ID,
  SEC_JOIN_CODE,
} from '../src/data/ecommerceSecurityLmsSeed.ts';
import {
  buildLeadershipDemoSeed,
  LEAD_COURSE_ID,
  LEAD_JOIN_CODE,
} from '../src/data/leadershipLmsSeed.ts';
import {
  buildDigitalEconomicsProjectDemoSeed,
  DEPJ_COURSE_ID,
  DEPJ_JOIN_CODE,
} from '../src/data/digitalEconomicsProjectLmsSeed.ts';
import {
  buildOrganizationalBehaviorDemoSeed,
  OBEH_COURSE_ID,
  OBEH_JOIN_CODE,
} from '../src/data/organizationalBehaviorLmsSeed.ts';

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

type CourseSeed = ReturnType<typeof buildMacroEconomicsDemoSeed>;

/** Số liệu chốt của từng khóa: đổi nội dung thì sửa ở đây một cách có chủ ý. */
const OPEN_COURSES: Array<{
  name: string;
  build: (now?: string) => CourseSeed;
  id: string;
  joinCode: string;
  courseId: string;
  php: string;
  modules: number;
  items: number;
  articles: number;
  clos: number;
  assignments: number;
  finalQuizId: string;
  finalQuestions: number;
  weights: [quiz: number, assignment: number, completion: number];
}> = [
  {
    name: 'Kinh tế Vĩ mô', build: buildMacroEconomicsDemoSeed, id: MACRO_COURSE_ID, joinCode: MACRO_JOIN_CODE,
    courseId: '000841', php: 'macro', modules: 8, items: 35, articles: 15, clos: 5,
    assignments: 2, finalQuizId: 'pub_i07_final', finalQuestions: 15, weights: [60, 20, 20],
  },
  {
    name: 'Kinh tế Vi mô', build: buildMicroEconomicsDemoSeed, id: MICRO_COURSE_ID, joinCode: MICRO_JOIN_CODE,
    courseId: '000840', php: 'micro', modules: 10, items: 42, articles: 18, clos: 5,
    assignments: 2, finalQuizId: 'mic_i09_final', finalQuestions: 14, weights: [60, 20, 20],
  },
  {
    name: 'Thống kê Kinh doanh', build: buildBusinessStatsDemoSeed, id: STAT_COURSE_ID, joinCode: STAT_JOIN_CODE,
    courseId: '075456', php: 'stat', modules: 7, items: 33, articles: 14, clos: 5,
    assignments: 3, finalQuizId: 'stat_i06_final', finalQuestions: 16, weights: [60, 20, 20],
  },
  {
    name: 'Phương pháp Nghiên cứu', build: buildResearchMethodsDemoSeed, id: RESEARCH_COURSE_ID, joinCode: RESEARCH_JOIN_CODE,
    courseId: '077317', php: 'research', modules: 10, items: 44, articles: 20, clos: 6,
    assignments: 2, finalQuizId: 'res_i07_final_quiz', finalQuestions: 16, weights: [50, 30, 20],
  },
  {
    name: 'Tư duy Phản biện', build: buildCriticalThinkingDemoSeed, id: CRITICAL_COURSE_ID, joinCode: CRITICAL_JOIN_CODE,
    courseId: '078515', php: 'critical', modules: 6, items: 30, articles: 14, clos: 5,
    assignments: 2, finalQuizId: 'crt_i05_final_quiz', finalQuestions: 15, weights: [50, 20, 30],
  },
  {
    name: 'Kinh tế Quốc tế', build: buildInternationalEconomicsDemoSeed, id: INTECON_COURSE_ID, joinCode: INTECON_JOIN_CODE,
    courseId: '000838', php: 'intecon', modules: 5, items: 28, articles: 13, clos: 6,
    assignments: 2, finalQuizId: 'int_i04_final_quiz', finalQuestions: 16, weights: [60, 20, 20],
  },
  {
    name: 'Digital Marketing', build: buildDigitalMarketingDemoSeed, id: DIGMKT_COURSE_ID, joinCode: DIGMKT_JOIN_CODE,
    courseId: '078220', php: 'digmkt', modules: 10, items: 42, articles: 18, clos: 5,
    assignments: 2, finalQuizId: 'dig_i09_final_quiz', finalQuestions: 16, weights: [50, 20, 30],
  },
  {
    name: 'Nguyên lý Marketing', build: buildMarketingPrinciplesDemoSeed, id: MKTPRIN_COURSE_ID, joinCode: MKTPRIN_JOIN_CODE,
    courseId: '077275', php: 'mktprin', modules: 10, items: 42, articles: 18, clos: 6,
    assignments: 2, finalQuizId: 'mkt_i09_final', finalQuestions: 15, weights: [60, 20, 20],
  },
  {
    name: 'Thương mại điện tử', build: buildEcommerceDemoSeed, id: ECOM_COURSE_ID, joinCode: ECOM_JOIN_CODE,
    courseId: '075450', php: 'ecommerce', modules: 7, items: 35, articles: 17, clos: 5,
    assignments: 2, finalQuizId: 'ecm_i06_final_quiz', finalQuestions: 16, weights: [60, 20, 20],
  },
  {
    name: 'Blockchain trong kinh tế số', build: buildBlockchainDemoSeed, id: BLOCKCHAIN_COURSE_ID,
    joinCode: BLOCKCHAIN_JOIN_CODE, courseId: '079782', php: 'blockchain', modules: 7, items: 37, articles: 18, clos: 5,
    assignments: 3, finalQuizId: 'bcd_i06_final_quiz', finalQuestions: 16, weights: [30, 50, 20],
  },
  {
    name: 'Tiếng Anh ngành Kinh tế số', build: buildEnglishDigitalEconomicsDemoSeed, id: ENGDIG_COURSE_ID,
    joinCode: ENGDIG_JOIN_CODE, courseId: '079774', php: 'engdig', modules: 10, items: 42, articles: 18, clos: 5,
    assignments: 2, finalQuizId: 'eng_i09_final', finalQuestions: 15, weights: [60, 20, 20],
  },
  {
    name: 'Cơ sở dữ liệu trong kinh tế', build: buildDatabasesEconomicsDemoSeed, id: DBECON_COURSE_ID,
    joinCode: DBECON_JOIN_CODE, courseId: '079767', php: 'dbecon', modules: 7, items: 30, articles: 12, clos: 5,
    assignments: 2, finalQuizId: 'dbe_i06_final', finalQuestions: 15, weights: [50, 20, 30],
  },
  {
    name: 'Nhập môn ngành kinh tế số', build: buildIntroDigitalEconomicsDemoSeed, id: DIGEC_COURSE_ID,
    joinCode: DIGEC_JOIN_CODE, courseId: '079749', php: 'digec', modules: 7, items: 30, articles: 12, clos: 5,
    assignments: 2, finalQuizId: 'dge_i06_final', finalQuestions: 15, weights: [50, 20, 30],
  },
  {
    name: 'Giao tiếp đa phương tiện trong kinh tế số', build: buildMultimediaCommDemoSeed, id: MMED_COURSE_ID,
    joinCode: MMED_JOIN_CODE, courseId: '079765', php: 'mmed', modules: 7, items: 41, articles: 12, clos: 5,
    assignments: 2, finalQuizId: 'mmd_i06_final_quiz', finalQuestions: 15, weights: [50, 20, 30],
  },
  {
    name: 'Xây dựng hình ảnh và tác phong chuyên nghiệp', build: buildProfessionalEtiquetteDemoSeed, id: PROF_COURSE_ID,
    joinCode: PROF_JOIN_CODE, courseId: '079766', php: 'prof', modules: 7, items: 41, articles: 12, clos: 3,
    assignments: 2, finalQuizId: 'prf_i06_final_quiz', finalQuestions: 15, weights: [50, 20, 30],
  },
  {
    name: 'Quản trị dự án', build: buildProjectManagementDemoSeed, id: PROJ_COURSE_ID,
    joinCode: PROJ_JOIN_CODE, courseId: '032000', php: 'proj', modules: 10, items: 50, articles: 18, clos: 5,
    assignments: 2, finalQuizId: 'prj_i09_final_quiz', finalQuestions: 15, weights: [50, 20, 30],
  },
  {
    name: 'Quản trị quan hệ khách hàng', build: buildCrmDemoSeed, id: CRM_COURSE_ID,
    joinCode: CRM_JOIN_CODE, courseId: '079430', php: 'crm', modules: 8, items: 40, articles: 14, clos: 6,
    assignments: 2, finalQuizId: 'crm_i07_final_quiz', finalQuestions: 15, weights: [50, 20, 30],
  },
  {
    name: 'Quản trị xuất nhập khẩu', build: buildExportImportDemoSeed, id: EXIM_COURSE_ID,
    joinCode: EXIM_JOIN_CODE, courseId: '080312', php: 'exim', modules: 9, items: 45, articles: 16, clos: 5,
    assignments: 2, finalQuizId: 'exm_i08_final_quiz', finalQuestions: 15, weights: [60, 20, 20],
  },
  {
    name: 'Chăm sóc khách hàng', build: buildCustomerCareDemoSeed, id: CARE_COURSE_ID,
    joinCode: CARE_JOIN_CODE, courseId: '077277', php: 'care', modules: 5, items: 25, articles: 8, clos: 5,
    assignments: 2, finalQuizId: 'car_i04_final_quiz', finalQuestions: 15, weights: [60, 20, 20],
  },
  {
    name: 'Quan hệ công chúng', build: buildPublicRelationsDemoSeed, id: PR_COURSE_ID,
    joinCode: PR_JOIN_CODE, courseId: '075414', php: 'pr', modules: 10, items: 50, articles: 18, clos: 6,
    assignments: 2, finalQuizId: 'prm_i09_final_quiz', finalQuestions: 15, weights: [60, 20, 20],
  },
  {
    name: 'Marketing dịch vụ', build: buildServicesMarketingDemoSeed, id: SVMK_COURSE_ID,
    joinCode: SVMK_JOIN_CODE, courseId: '075090', php: 'svmk', modules: 10, items: 50, articles: 18, clos: 6,
    assignments: 2, finalQuizId: 'svm_i09_final_quiz', finalQuestions: 15, weights: [60, 20, 20],
  },
  {
    name: 'Marketing Quốc tế', build: buildInternationalMarketingDemoSeed, id: IMKT_COURSE_ID, joinCode: IMKT_JOIN_CODE,
    courseId: '079427', php: 'imkt', modules: 9, items: 45, articles: 16, clos: 6,
    assignments: 2, finalQuizId: 'imk_i08_final_quiz', finalQuestions: 15, weights: [60, 20, 20],
  },
  {
    name: 'Quản trị và Phát triển Sản phẩm', build: buildProductManagementDemoSeed, id: PROD_COURSE_ID, joinCode: PROD_JOIN_CODE,
    courseId: '077467', php: 'prod', modules: 9, items: 45, articles: 16, clos: 6,
    assignments: 2, finalQuizId: 'prd_i08_final_quiz', finalQuestions: 15, weights: [50, 30, 20],
  },
  {
    name: 'Quản trị Rủi ro', build: buildRiskManagementDemoSeed, id: RISK_COURSE_ID, joinCode: RISK_JOIN_CODE,
    courseId: '078214', php: 'risk', modules: 7, items: 35, articles: 12, clos: 5,
    assignments: 2, finalQuizId: 'rsk_i06_final_quiz', finalQuestions: 15, weights: [50, 20, 30],
  },
  {
    name: 'Luật Kinh doanh Quốc tế', build: buildInternationalBusinessLawDemoSeed, id: IBLAW_COURSE_ID, joinCode: IBLAW_JOIN_CODE,
    courseId: '077872', php: 'iblaw', modules: 6, items: 30, articles: 10, clos: 5,
    assignments: 2, finalQuizId: 'ibl_i05_final_quiz', finalQuestions: 15, weights: [60, 20, 20],
  },
  {
    name: 'Quản trị sản xuất và chất lượng', build: buildOperationsQualityDemoSeed, id: OPSQ_COURSE_ID, joinCode: OPSQ_JOIN_CODE,
    courseId: '077432', php: 'operations', modules: 10, items: 47, articles: 22, clos: 5,
    assignments: 3, finalQuizId: 'ops_i09_final_quiz', finalQuestions: 16, weights: [30, 50, 20],
  },
  {
    name: 'Truyền thông Marketing tích hợp', build: buildIntegratedMarketingCommDemoSeed, id: IMC_COURSE_ID, joinCode: IMC_JOIN_CODE,
    courseId: '077276', php: 'imc', modules: 10, items: 47, articles: 22, clos: 6,
    assignments: 3, finalQuizId: 'imc_i09_final_quiz', finalQuestions: 16, weights: [30, 50, 20],
  },
  {
    name: 'Tổ chức sự kiện', build: buildEventManagementDemoSeed, id: EVT_COURSE_ID, joinCode: EVT_JOIN_CODE,
    courseId: '075419', php: 'event', modules: 7, items: 36, articles: 18, clos: 5,
    assignments: 2, finalQuizId: 'evt_i06_final_quiz', finalQuestions: 16, weights: [30, 50, 20],
  },
  {
    name: 'Quản trị thương hiệu', build: buildBrandManagementDemoSeed, id: BRD_COURSE_ID, joinCode: BRD_JOIN_CODE,
    courseId: '075087', php: 'brand', modules: 7, items: 37, articles: 18, clos: 6,
    assignments: 3, finalQuizId: 'brd_i06_final_quiz', finalQuestions: 16, weights: [30, 50, 20],
  },
  {
    name: 'Anh văn cấp độ 1', build: buildEnglishLevel1DemoSeed, id: ENA_COURSE_ID, joinCode: ENA_JOIN_CODE,
    courseId: '078165', php: 'english1', modules: 8, items: 43, articles: 21, clos: 9,
    assignments: 3, finalQuizId: 'ena_i07_final_quiz', finalQuestions: 20, weights: [50, 30, 20],
  },
  {
    name: 'Anh văn cấp độ 2', build: buildEnglishLevel2DemoSeed, id: ENB_COURSE_ID, joinCode: ENB_JOIN_CODE,
    courseId: '078166', php: 'english2', modules: 8, items: 43, articles: 21, clos: 9,
    assignments: 3, finalQuizId: 'enb_i07_final_quiz', finalQuestions: 20, weights: [50, 30, 20],
  },
  {
    name: 'Anh văn cấp độ 3', build: buildEnglishLevel3DemoSeed, id: ENC_COURSE_ID, joinCode: ENC_JOIN_CODE,
    courseId: '078167', php: 'english3', modules: 8, items: 43, articles: 21, clos: 9,
    assignments: 3, finalQuizId: 'enc_i07_final_quiz', finalQuestions: 20, weights: [50, 30, 20],
  },
  {
    name: 'Anh văn cấp độ 4', build: buildEnglishLevel4DemoSeed, id: ENE_COURSE_ID, joinCode: ENE_JOIN_CODE,
    courseId: '078168', php: 'english4', modules: 8, items: 43, articles: 21, clos: 9,
    assignments: 3, finalQuizId: 'ene_i07_final_quiz', finalQuestions: 20, weights: [50, 30, 20],
  },
  {
    name: 'Anh văn cấp độ 5', build: buildEnglishLevel5DemoSeed, id: ENF_COURSE_ID, joinCode: ENF_JOIN_CODE,
    courseId: '078169', php: 'english5', modules: 8, items: 43, articles: 21, clos: 9,
    assignments: 3, finalQuizId: 'enf_i07_final_quiz', finalQuestions: 20, weights: [50, 30, 20],
  },
  {
    name: 'Anh văn cấp độ 6', build: buildEnglishLevel6DemoSeed, id: ENH_COURSE_ID, joinCode: ENH_JOIN_CODE,
    courseId: '078170', php: 'english6', modules: 8, items: 43, articles: 21, clos: 9,
    assignments: 3, finalQuizId: 'enh_i07_final_quiz', finalQuestions: 20, weights: [50, 30, 20],
  },
  {
    name: 'Tư tưởng Hồ Chí Minh', build: buildHoChiMinhIdeologyDemoSeed, id: HCM_COURSE_ID, joinCode: HCM_JOIN_CODE,
    courseId: '075584', php: 'hcm', modules: 7, items: 37, articles: 19, clos: 5,
    assignments: 2, finalQuizId: 'hcm_i06_final_quiz', finalQuestions: 20, weights: [50, 30, 20],
  },
  {
    name: 'Chủ nghĩa xã hội khoa học', build: buildScientificSocialismDemoSeed, id: CNS_COURSE_ID, joinCode: CNS_JOIN_CODE,
    courseId: '075582', php: 'scisoc', modules: 7, items: 37, articles: 19, clos: 5,
    assignments: 2, finalQuizId: 'cns_i06_final_quiz', finalQuestions: 20, weights: [50, 30, 20],
  },
  {
    name: 'Xác suất thống kê', build: buildProbabilityStatisticsDemoSeed, id: PST_COURSE_ID, joinCode: PST_JOIN_CODE,
    courseId: '001030', php: 'probstat', modules: 6, items: 37, articles: 20, clos: 5,
    assignments: 2, finalQuizId: 'pst_i05_final_quiz', finalQuestions: 20, weights: [60, 20, 20],
  },
  {
    name: 'Phân tích dữ liệu lớn trong kinh doanh', build: buildBigDataAnalyticsDemoSeed, id: BDA_COURSE_ID, joinCode: BDA_JOIN_CODE,
    courseId: '079781', php: 'bigdata', modules: 7, items: 42, articles: 23, clos: 4,
    assignments: 3, finalQuizId: 'bda_i06_final_quiz', finalQuestions: 20, weights: [30, 50, 20],
  },
  {
    name: 'Chuyển đổi số', build: buildDigitalTransformationDemoSeed, id: CDS_COURSE_ID, joinCode: CDS_JOIN_CODE,
    courseId: '079779', php: 'digitrans', modules: 8, items: 47, articles: 26, clos: 5,
    assignments: 3, finalQuizId: 'cds_i07_final_quiz', finalQuestions: 20, weights: [30, 50, 20],
  },
  {
    name: 'Trí tuệ nhân tạo trong kinh doanh', build: buildAiInBusinessDemoSeed, id: AIB_COURSE_ID, joinCode: AIB_JOIN_CODE,
    courseId: '079778', php: 'aibusiness', modules: 8, items: 47, articles: 26, clos: 5,
    assignments: 3, finalQuizId: 'aib_i07_final_quiz', finalQuestions: 20, weights: [30, 50, 20],
  },
  {
    name: 'Kinh tế chính trị Mác - Lênin', build: buildPoliticalEconomyDemoSeed, id: PEC_COURSE_ID, joinCode: PEC_JOIN_CODE,
    courseId: '075581', php: 'polecon', modules: 7, items: 42, articles: 24, clos: 5,
    assignments: 2, finalQuizId: 'pec_i06_final_quiz', finalQuestions: 20, weights: [50, 30, 20],
  },
  {
    name: 'Quản trị chiến lược trong môi trường số', build: buildDigitalStrategyDemoSeed, id: SDE_COURSE_ID, joinCode: SDE_JOIN_CODE,
    courseId: '079771', php: 'digstrategy', modules: 9, items: 53, articles: 30, clos: 5,
    assignments: 3, finalQuizId: 'sde_i08_final_quiz', finalQuestions: 20, weights: [30, 50, 20],
  },
  {
    name: 'Nguyên lý kế toán', build: buildAccountingPrinciplesDemoSeed, id: ACC_COURSE_ID, joinCode: ACC_JOIN_CODE,
    courseId: '076756', php: 'accounting', modules: 8, items: 48, articles: 28, clos: 5,
    assignments: 2, finalQuizId: 'acc_i07_final_quiz', finalQuestions: 20, weights: [60, 20, 20],
  },
  {
    name: 'Lịch sử Đảng Cộng sản Việt Nam', build: buildPartyHistoryDemoSeed, id: CPH_COURSE_ID, joinCode: CPH_JOIN_CODE,
    courseId: '075583', php: 'partyhistory', modules: 7, items: 45, articles: 27, clos: 5,
    assignments: 2, finalQuizId: 'cph_i06_final_quiz', finalQuestions: 20, weights: [60, 20, 20],
  },
  {
    name: 'Công nghệ tài chính (Fintech)', build: buildFinancialTechnologyDemoSeed, id: FTC_COURSE_ID, joinCode: FTC_JOIN_CODE,
    courseId: '079062', php: 'fintech', modules: 7, items: 49, articles: 30, clos: 6,
    assignments: 3, finalQuizId: 'ftc_i06_final_quiz', finalQuestions: 20, weights: [20, 60, 20],
  },
  {
    name: 'Pháp luật đại cương', build: buildGeneralLawDemoSeed, id: GLW_COURSE_ID, joinCode: GLW_JOIN_CODE,
    courseId: '070011', php: 'genlaw', modules: 7, items: 48, articles: 30, clos: 6,
    assignments: 2, finalQuizId: 'glw_i06_final_quiz', finalQuestions: 20, weights: [80, 10, 10],
  },
  {
    name: 'Bán hàng đa phương tiện', build: buildMultichannelSalesDemoSeed, id: MCS_COURSE_ID, joinCode: MCS_JOIN_CODE,
    courseId: '077424', php: 'multisales', modules: 8, items: 53, articles: 32, clos: 5,
    assignments: 3, finalQuizId: 'mcs_i07_final_quiz', finalQuestions: 20, weights: [20, 60, 20],
  },
  {
    name: 'Kinh doanh thông minh', build: buildBusinessIntelligenceDemoSeed, id: BIN_COURSE_ID, joinCode: BIN_JOIN_CODE,
    courseId: '079784', php: 'busintel', modules: 7, items: 53, articles: 34, clos: 4,
    assignments: 3, finalQuizId: 'bin_i06_final_quiz', finalQuestions: 20, weights: [20, 60, 20],
  },
  {
    name: 'Hệ thống thông tin quản lý', build: buildManagementInfoSystemsDemoSeed, id: MIS_COURSE_ID, joinCode: MIS_JOIN_CODE,
    courseId: '075399', php: 'mis', modules: 7, items: 53, articles: 34, clos: 5,
    assignments: 3, finalQuizId: 'mis_i06_final_quiz', finalQuestions: 20, weights: [20, 60, 20],
  },
  {
    name: 'An toàn và bảo mật thương mại điện tử', build: buildEcommerceSecurityDemoSeed, id: SEC_COURSE_ID, joinCode: SEC_JOIN_CODE,
    courseId: '076774', php: 'ecsec', modules: 9, items: 61, articles: 38, clos: 5,
    assignments: 3, finalQuizId: 'sec_i08_final_quiz', finalQuestions: 20, weights: [20, 60, 20],
  },
  {
    name: 'Nghệ thuật lãnh đạo', build: buildLeadershipDemoSeed, id: LEAD_COURSE_ID, joinCode: LEAD_JOIN_CODE,
    courseId: '079769', php: 'leadership', modules: 8, items: 60, articles: 39, clos: 5,
    assignments: 3, finalQuizId: 'lead_i07_final_quiz', finalQuestions: 20, weights: [20, 60, 20],
  },
  {
    name: 'Đề án ngành Kinh tế số', build: buildDigitalEconomicsProjectDemoSeed, id: DEPJ_COURSE_ID, joinCode: DEPJ_JOIN_CODE,
    courseId: '079780', php: 'deproject', modules: 7, items: 49, articles: 30, clos: 5,
    assignments: 3, finalQuizId: 'depj_i06_final_quiz', finalQuestions: 20, weights: [20, 60, 20],
  },
  {
    name: 'Hành vi tổ chức', build: buildOrganizationalBehaviorDemoSeed, id: OBEH_COURSE_ID, joinCode: OBEH_JOIN_CODE,
    courseId: '078216', php: 'orgbeh', modules: 14, items: 74, articles: 41, clos: 6,
    assignments: 3, finalQuizId: 'obeh_i13_final_quiz', finalQuestions: 20, weights: [20, 60, 20],
  },
];

for (const c of OPEN_COURSES) {
  test(`Khóa ${c.name} (${c.courseId}) đạt LMS_COURSE_STANDARD v2.2`, () => {
    const seed = c.build('2026-12-24T09:30:00Z');
    assert.equal(seed.lmsClass.id, c.id);
    assert.equal(seed.lmsClass.joinCode, c.joinCode);
    assert.equal(seed.lmsClass.courseId, c.courseId);
    assert.equal(seed.lmsClass.enrollmentMode, 'OPEN_CATALOG');
    assert.equal(seed.lmsClass.status, 'PUBLISHED');
    assert.equal(seed.modules.length, c.modules);
    assert.equal(seed.items.length, c.items);
    assert.ok(seed.items.every((it) => it.isPublished));
    assert.equal(new Set(seed.items.map((it) => it.id)).size, seed.items.length);

    const syllabus = seed.lmsClass.syllabus;
    assert.equal(syllabus?.instructorName, 'Ban biên tập VNEconomics');
    assert.equal(syllabus?.contactEmail, 'info.vneconomics@gmail.com');
    assert.equal(syllabus?.learningOutcomes?.length, c.clos);
    assert.ok(syllabus?.capstoneScenario?.deliverables.length);
    assert.ok((syllabus?.resourcePortals?.length || 0) >= 6);
    assert.deepEqual(syllabus?.gradingWeights, {
      quizPercent: c.weights[0],
      assignmentPercent: c.weights[1],
      completionPercent: c.weights[2],
    });

    const chapters = seed.modules.filter((m) => !m.id.endsWith('_m00'));
    let articleCount = 0;
    for (const m of chapters) {
      const items = seed.items.filter((it) => it.moduleId === m.id);
      assert.deepEqual(
        items.map((it) => it.sortOrder).sort((a, b) => a - b),
        items.map((_, i) => i),
        `${m.id}: sortOrder phải liên tục`,
      );
      const articles = items.filter((it) => it.itemType === 'ARTICLE');
      articleCount += articles.length;
      const text = articles.map((it) => it.contentText).join('\n');
      assert.ok(articles.length >= 2, `${m.id}: cần ít nhất 2 bài giảng ngắn`);
      assert.ok(text.split(/\s+/).length >= 1500, `${m.id}: bài giảng quá ngắn`);
      assert.ok(text.split('[!EXAMPLE]').length - 1 >= 2, `${m.id}: cần 2 ví dụ`);
      assert.ok(text.includes('[!TIP]') && text.includes('[!WARNING]'), `${m.id}: thiếu TIP/WARNING`);
      assert.ok(text.includes('> Nguồn: '), `${m.id}: số liệu Việt Nam phải có nguồn`);
      assert.ok(
        items.some((it) => it.itemType === 'FLASHCARDS' && (it.config.flashcards?.length || 0) >= 6),
        `${m.id}: thiếu flashcard`,
      );
      assert.ok(
        items.some((it) => it.itemType === 'PRACTICE_QUIZ' && it.id !== c.finalQuizId),
        `${m.id}: thiếu quiz chương`,
      );
    }
    assert.equal(articleCount, c.articles);
    for (const it of seed.items) {
      if (it.itemType === 'ARTICLE' && it.externalUrl) {
        assert.equal(parseVideoEmbedUrl(it.externalUrl).provider, 'YOUTUBE', it.id);
      }
    }

    const quizzes = seed.items.filter((it) => it.itemType === 'PRACTICE_QUIZ');
    for (const quiz of quizzes) {
      const questions = quiz.config.questions || [];
      assert.ok((quiz.config.timeLimitMinutes || 0) >= 10, quiz.id);
      assert.ok(questions.length >= 6, quiz.id);
      const levels = questions.map((q) => q.difficulty);
      assert.equal(new Set(levels).size, 3, `${quiz.id}: đủ 3 mức nhận thức`);
      assert.ok(levels.filter((l) => l === 'Vận dụng').length >= 2, `${quiz.id}: ít nhất 2 câu Vận dụng`);
      for (const q of questions) {
        assert.ok(q.explanation, `${q.id}: thiếu giải thích`);
        const optionIds = (q.options || []).map((o) => o.id);
        assert.equal(new Set((q.options || []).map((o) => o.text)).size, optionIds.length, `${q.id}: trùng phương án`);
        assert.ok((q.correctOptionIds || []).every((id) => optionIds.includes(id)), `${q.id}: đáp án sai mã`);
      }
      const titleCount = quiz.title.match(/(\d+) câu/);
      if (titleCount) assert.equal(Number(titleCount[1]), questions.length, `${quiz.id}: tiêu đề sai số câu`);
    }
    const finalQuiz = seed.items.find((it) => it.id === c.finalQuizId);
    assert.equal(finalQuiz?.config.questions?.length, c.finalQuestions);
    assert.equal(finalQuiz?.config.timeLimitMinutes, 20);

    const assignments = seed.items.filter((it) => it.itemType === 'ASSIGNMENT');
    assert.equal(assignments.length, c.assignments);
    for (const a of assignments) {
      assert.match(a.contentText, /Mức dùng AI: AI-[012]/, a.id);
      assert.match(a.contentText, /CLO\d/, a.id);
      const weightSum = (a.config.rubric || []).reduce((s, r) => s + r.weightPercent, 0);
      assert.equal(weightSum, 100, a.id);
    }
  });

  test(`Khóa ${c.name}: bản trên máy chủ (api/lms_seed_${c.php}.php) khớp bản TypeScript`, () => {
    const php = readFileSync(new URL(`../api/lms_seed_${c.php}.php`, import.meta.url), 'utf8');
    const match = php.match(/<<<'(\w+)'\r?\n([\s\S]*?)\r?\n\1;/);
    assert.ok(match);
    const server = JSON.parse(match[2]);
    const seed = JSON.parse(JSON.stringify(c.build(server.lmsClass.createdAt)));
    for (const key of Object.keys(server)) {
      assert.deepEqual(server[key], seed[key as keyof CourseSeed], `${c.php}.${key}`);
    }
  });
}

test('Open Catalog Filter: accent-insensitive search, multilingual credits, multi-category & sorting', () => {
  assert.equal(normalizeCatalogSearchText('Luật Kinh doanh Quốc tế'), 'luat kinh doanh quoc te');
  assert.equal(extractCourseCredits('3 Tín chỉ • 150 giờ • Miễn phí'), 3);
  assert.equal(extractCourseCredits('2 Credits • 100 hours • Free'), 2);
  assert.equal(extractCourseCredits('4学分 • 200小时 • 免费'), 4);
  assert.equal(extractCourseCredits('Miễn phí'), null);

  const catalog: LmsCatalogCourse[] = OPEN_COURSES.map((c, idx) => {
    const seed = c.build('2026-12-25T00:00:00Z');
    return {
      ...seed.lmsClass,
      modulesCount: seed.modules.length,
      itemsCount: seed.items.length,
      averageRating: idx % 2 === 0 ? 4.8 : 3.9,
      reviewsCount: idx + 1,
    };
  });

  // Every open course resolves to a valid category
  assert.equal(resolveCatalogCategory(catalog.find((c) => c.joinCode === 'IBLW01')!), 'MANAGEMENT_LAW');
  assert.equal(resolveCatalogCategory(catalog.find((c) => c.joinCode === 'MICRO1')!), 'ECONOMICS');
  assert.equal(resolveCatalogCategory(catalog.find((c) => c.joinCode === 'DIGM01')!), 'MARKETING');
  assert.equal(resolveCatalogCategory(catalog.find((c) => c.joinCode === 'BLOC01')!), 'DIGITAL_TECH');
  assert.equal(resolveCatalogCategory(catalog.find((c) => c.joinCode === 'RESM01')!), 'SKILLS_RESEARCH');

  // Accent-insensitive Vietnamese search & courseId search
  const byNoAccent = filterAndSortCatalog(catalog, new Set(), {
    search: 'luat kinh doanh quoc te',
    enroll: 'ALL',
    categories: [],
    credits: null,
    minRating: null,
    sort: 'NEWEST',
  });
  assert.equal(byNoAccent.length, 1);
  assert.equal(byNoAccent[0].joinCode, 'IBLW01');

  const byCourseId = filterAndSortCatalog(catalog, new Set(), {
    search: '077872',
    enroll: 'ALL',
    categories: [],
    credits: null,
    minRating: null,
    sort: 'NEWEST',
  });
  assert.equal(byCourseId.length, 1);
  assert.equal(byCourseId[0].joinCode, 'IBLW01');

  // Multi-category + credits + minRating + enroll combined filter
  const enrolledIds = new Set([IBLAW_COURSE_ID]);
  const combined = filterAndSortCatalog(catalog, enrolledIds, {
    search: '',
    enroll: 'ENROLLED',
    categories: ['MANAGEMENT_LAW', 'ECONOMICS'],
    credits: 3,
    minRating: 4.5,
    sort: 'COURSE_CODE',
  });
  assert.equal(combined.length, 1);
  assert.equal(combined[0].joinCode, 'IBLW01');
});

test('Open Catalog Filter: every open course is placed in a subject area on purpose', () => {
  for (const c of OPEN_COURSES) {
    assert.ok(
      hasExplicitCatalogCategory(c.joinCode),
      `${c.joinCode}: thêm khóa này vào JOIN_CODE_CATEGORY_MAP trong src/utils/lmsCatalogFilter.ts`
    );
  }
  const area = (joinCode: string) => resolveCatalogCategory({ joinCode, title: '', description: '' });
  for (const code of ['KTCT01', 'CNXH01', 'HCMI01', 'LSDG01']) assert.equal(area(code), 'POLITICAL_THEORY');
  for (const code of ['ENGL01', 'ENGL06', 'ENGD01']) assert.equal(area(code), 'LANGUAGES');
  for (const code of ['RESM01', 'CRIT01', 'PROF01']) assert.equal(area(code), 'SKILLS_RESEARCH');
});

test('Open Catalog Filter: the number beside an option equals the courses shown after picking it', () => {
  const catalog: LmsCatalogCourse[] = OPEN_COURSES.map((c, idx) => {
    const seed = c.build('2026-12-25T00:00:00Z');
    return {
      ...seed.lmsClass,
      modulesCount: seed.modules.length,
      itemsCount: seed.items.length,
      averageRating: idx % 3 === 0 ? 4.8 : idx % 3 === 1 ? 4.1 : 0,
      reviewsCount: 1,
    };
  });
  const enrolled = new Set(catalog.filter((_, idx) => idx % 4 === 0).map((c) => c.id));
  const none: LmsCatalogFilterState = {
    search: '', enroll: 'ALL', categories: [], credits: null, minRating: null, sort: 'NEWEST',
  };
  const states: LmsCatalogFilterState[] = [
    none,
    { ...none, search: 'quan tri' },
    { ...none, enroll: 'ENROLLED', credits: 3 },
    { ...none, categories: ['LANGUAGES'], credits: 3, minRating: 4 },
    { ...none, search: 'khong co mon nay' },
  ];
  for (const state of states) {
    const facets = countCatalogFacets(catalog, enrolled, state);
    const shown = (patch: Partial<LmsCatalogFilterState>) =>
      filterAndSortCatalog(catalog, enrolled, { ...state, ...patch }).length;
    for (const { id } of LMS_CATALOG_CATEGORIES) {
      assert.equal(facets.categories[id], shown({ categories: [id] }), id);
    }
    for (const enroll of ['ALL', 'ENROLLED', 'NOT_ENROLLED'] as const) {
      assert.equal(facets.enroll[enroll], shown({ enroll }), enroll);
    }
    assert.deepEqual(facets.credits.map((c) => c.credits), [2, 3, 4]);
    for (const { credits, count } of facets.credits) assert.equal(count, shown({ credits }), `${credits}`);
    for (const min of [4, 4.5]) assert.equal(facets.minRating(min), shown({ minRating: min }), `${min}`);
  }
});
