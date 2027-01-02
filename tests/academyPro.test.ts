import test from 'node:test';
import assert from 'node:assert/strict';
import {
  buildInterleavedReviewDeck,
  computeNextIntervalDays,
  computeRetrievability,
  extractWeakChaptersForRemediation,
  previewFsrsIntervals,
  reviewFsrsCard,
} from '../src/utils/fsrsEngine.ts';
import {
  buildObeAccreditationDocxBytes,
  computeObeAttainment,
} from '../src/utils/obeAccreditationEngine.ts';
import {
  buildBehavioralNudgeEmail,
  clusterExitTicketResponses,
  computeStudentRiskProfile,
} from '../src/utils/earlyWarningEngine.ts';
import { computeCalibratedPeerGrades } from '../src/utils/calibratedPeerEngine.ts';
import { analyzeApa7Compliance } from '../src/utils/apa7CoachEngine.ts';
import type { ObeCourseConfig } from '../src/types/academyPro.ts';

test('FSRS-5 DSR engine computes Retrievability, grows Stability without Ease Hell, and interleaves chapters', () => {
  // R(S, S) must equal 0.90 by definition
  const rAtS = computeRetrievability(10, 10);
  assert.ok(Math.abs(rAtS - 0.9) < 0.005, `Expected R(S,S)≈0.90, got ${rAtS}`);
  assert.equal(computeNextIntervalDays(10, 0.9), 10);
  assert.ok(computeNextIntervalDays(10, 0.95) < 10);

  const t0 = Date.parse('2027-01-01T00:00:00Z');
  const first = reviewFsrsCard(undefined, 'card_1', 3, t0, 0.9);
  assert.equal(first.nextState.reps, 1);
  assert.ok(first.intervalDays >= 2);

  // Subsequent GOOD review after interval should substantially grow stability
  const t1 = t0 + first.intervalDays * 86_400_000;
  const second = reviewFsrsCard(first.nextState, 'card_1', 3, t1, 0.9);
  assert.ok(second.nextState.stability > first.nextState.stability);
  assert.ok(second.intervalDays > first.intervalDays);

  // Preview intervals must be monotonic: Again <= Hard <= Good <= Easy
  const previews = previewFsrsIntervals(second.nextState, 'card_1', t1 + 5 * 86_400_000, 0.9);
  assert.ok(previews[1] <= previews[2]);
  assert.ok(previews[2] <= previews[3]);
  assert.ok(previews[3] <= previews[4]);

  // Interleaving across chapters
  const deck = buildInterleavedReviewDeck(
    [
      { cardId: 'a1', sourceType: 'FLASHCARD', classId: 'c1', classTitle: 'Eco', itemId: 'i1', chapterCategory: 'Ch1', front: 'f1', back: 'b1' },
      { cardId: 'a2', sourceType: 'FLASHCARD', classId: 'c1', classTitle: 'Eco', itemId: 'i1', chapterCategory: 'Ch1', front: 'f2', back: 'b2' },
      { cardId: 'b1', sourceType: 'WRONG_QUESTION', classId: 'c1', classTitle: 'Eco', itemId: 'i2', chapterCategory: 'Ch2', front: 'f3', back: 'b3' },
    ],
    t1,
    10,
  );
  assert.equal(deck.length, 3);
  assert.notEqual(deck[0].chapterCategory, deck[1].chapterCategory);

  // Remediation extraction from exam attempt
  const weak = extractWeakChaptersForRemediation(
    {
      assignedQuestions: [
        { questionId: 'q1', chapterCategory: 'Ch1', maxPoints: 1 },
        { questionId: 'q2', chapterCategory: 'Ch1', maxPoints: 1 },
        { questionId: 'q3', chapterCategory: 'Ch2', maxPoints: 1 },
      ],
      answers: {
        q1: { earnedPoints: 0 },
        q2: { earnedPoints: 0 },
        q3: { earnedPoints: 1 },
      },
    } as never,
    [{ id: 'q1', chapterCategory: 'Ch1', bloomLevel: 'ANALYZE' } as never],
    60,
  );
  assert.equal(weak.length, 1);
  assert.equal(weak[0].chapter, 'Ch1');
  assert.equal(weak[0].accuracyPercent, 0);
});

test('OBE Accreditation Engine computes Direct + Indirect CLO/PLO attainment and exports valid OOXML .docx', () => {
  const config: ObeCourseConfig = {
    courseId: 'eco101',
    programName: 'Bachelor of Economics',
    academicYear: '2026-2027',
    semester: 'HK1',
    accreditationFramework: 'AUN_QA_V4',
    clos: [
      {
        code: 'CLO1',
        description: 'Apply supply-demand elasticity models',
        bloomTarget: 'APPLY',
        mappedPlos: [{ ploCode: 'PLO1', level: 'M', weight: 1 }],
        studentPassThreshold: 60,
        cohortTargetPercent: 70,
      },
      {
        code: 'CLO2',
        description: 'Evaluate fiscal policy shocks',
        bloomTarget: 'EVALUATE',
        mappedPlos: [{ ploCode: 'PLO2', level: 'R', weight: 1 }],
        studentPassThreshold: 60,
        cohortTargetPercent: 70,
      },
    ],
    indirectRatings: [{ cloCode: 'CLO1', averageLikert5: 4.2, responsesCount: 40 }],
    cqiActions: [
      {
        cloCode: 'CLO2',
        rootCause: 'Students struggled with multiplier derivation',
        plannedAction: 'Add 2 interactive video checkpoints in Week 5',
        owner: 'Dr. Tran',
        targetTerm: 'HK2 2026-2027',
        status: 'PLANNED',
      },
    ],
    updatedAt: '2027-01-01T00:00:00Z',
  };

  const questions = [
    { id: 'q1', cloCode: 'CLO1', points: 1 },
    { id: 'q2', cloCode: 'CLO2', points: 1 },
  ] as never[];

  const attempts = [
    {
      id: 'a1',
      studentCode: 'SV01',
      status: 'SUBMITTED',
      assignedQuestions: [
        { questionId: 'q1', maxPoints: 1 },
        { questionId: 'q2', maxPoints: 1 },
      ],
      answers: { q1: { earnedPoints: 1 }, q2: { earnedPoints: 0 } },
    },
    {
      id: 'a2',
      studentCode: 'SV02',
      status: 'SUBMITTED',
      assignedQuestions: [
        { questionId: 'q1', maxPoints: 1 },
        { questionId: 'q2', maxPoints: 1 },
      ],
      answers: { q1: { earnedPoints: 1 }, q2: { earnedPoints: 0 } },
    },
  ] as never[];

  const { cloResults, ploResults, overallMetCount } = computeObeAttainment(
    config,
    questions,
    attempts,
  );
  assert.equal(overallMetCount, 1);
  assert.equal(cloResults[0].targetMet, true);
  assert.equal(cloResults[0].indirectPercent, 84);
  assert.equal(cloResults[1].targetMet, false);
  assert.equal(ploResults.length, 2);

  const docxBytes = buildObeAccreditationDocxBytes({
    courseCode: 'ECO101',
    courseName: 'Microeconomics',
    config,
    cloResults,
    ploResults,
  });
  // Valid ZIP magic bytes "PK"
  assert.equal(docxBytes[0], 0x50);
  assert.equal(docxBytes[1], 0x4b);
  assert.ok(docxBytes.length > 500);
});

test('Early-Warning Engine computes Explainable Risk Score, clusters Exit Tickets, and builds nudge emails', () => {
  const highRisk = computeStudentRiskProfile({
    studentCode: '22001122',
    studentName: 'Nguyen Van A',
    studentEmail: 'a@vne.edu.vn',
    absencePercent: 25,
    consecutiveAbsences: 2,
    lmsCompletionPercent: 10,
    examScore10: 4.0,
    classMedianExam10: 7.5,
    recentUnderstandingScores: [2, 2],
  });
  assert.equal(highRisk.severity, 'CRITICAL');
  assert.ok(highRisk.riskScore >= 80);
  assert.equal(highRisk.reasons.length, 5);

  const clustered = clusterExitTicketResponses([
    { id: '1', sessionId: 's1', classId: 'c1', studentCode: 'SV1', studentName: 'A', understandingScore: 2, keyTakeaway: 'Supply', muddiestPoint: 'Elasticity formula calculation', createdAt: '' },
    { id: '2', sessionId: 's1', classId: 'c1', studentCode: 'SV2', studentName: 'B', understandingScore: 4, keyTakeaway: 'Demand', muddiestPoint: 'Elasticity midpoint slope', createdAt: '' },
  ]);
  assert.equal(clustered.averageUnderstanding, 3);
  assert.equal(clustered.clusters[0].keyword, 'elasticity');
  assert.equal(clustered.clusters[0].count, 2);

  const email = buildBehavioralNudgeEmail(highRisk, 'Microeconomics', 'https://staging-store.vneconomics.com/lms');
  assert.ok(email.subject.includes('Microeconomics'));
  assert.ok(email.bodyHtml.includes('22001122'));
});

test('Calibrated Peer Engine weights accurate reviewers higher, penalizes flat-line graders, and flags divergence', () => {
  const submissions = [
    { anonId: 'A1', authorId: 'u1', submissionUrl: 'https://docs.google.com/1', submittedAt: '' },
    { anonId: 'A2', authorId: 'u2', submissionUrl: 'https://docs.google.com/2', submittedAt: '' },
    { anonId: 'A3', authorId: 'u3', submissionUrl: 'https://docs.google.com/3', submittedAt: '' },
  ];
  const ballots = [
    // Instructor anchor on A1 = 8.0
    { id: 'b0', anonId: 'A1', reviewerId: 'inst', criterionScores: {}, totalScore10: 8.0, comment: 'Anchor', isInstructorAnchor: true, createdAt: '' },
    // Reviewer r_good tracks true quality accurately (8, 6, 9)
    { id: 'b1', anonId: 'A1', reviewerId: 'r_good', criterionScores: {}, totalScore10: 8.0, comment: 'Solid', createdAt: '' },
    { id: 'b2', anonId: 'A2', reviewerId: 'r_good', criterionScores: {}, totalScore10: 6.0, comment: 'Fair', createdAt: '' },
    { id: 'b3', anonId: 'A3', reviewerId: 'r_good', criterionScores: {}, totalScore10: 9.0, comment: 'Great', createdAt: '' },
    // Reviewer r_lazy gives flat 10.0 to every single submission
    { id: 'b4', anonId: 'A1', reviewerId: 'r_lazy', criterionScores: {}, totalScore10: 10.0, comment: 'ok', createdAt: '' },
    { id: 'b5', anonId: 'A2', reviewerId: 'r_lazy', criterionScores: {}, totalScore10: 10.0, comment: 'ok', createdAt: '' },
    { id: 'b6', anonId: 'A3', reviewerId: 'r_lazy', criterionScores: {}, totalScore10: 10.0, comment: 'ok', createdAt: '' },
  ];

  const { submissionResults, reviewerPowers } = computeCalibratedPeerGrades(submissions, ballots);
  const goodPower = reviewerPowers.find((r) => r.reviewerId === 'r_good');
  const lazyPower = reviewerPowers.find((r) => r.reviewerId === 'r_lazy');
  assert.ok(goodPower && lazyPower);
  assert.equal(lazyPower.isFlatlinePenalty, true);
  assert.ok(goodPower.gradingPower > lazyPower.gradingPower);

  // A2 has 6.0 vs 10.0 -> stdDev = 2.0 >= 1.8 -> must flag for Instructor Arbitration
  const subA2 = submissionResults.find((s) => s.anonId === 'A2');
  assert.ok(subA2);
  assert.equal(subA2.needsArbitration, true);
});

test('APA 7 Coach detects missing references, uncited items, ampersand misuse, 3+ authors et al., and legacy DOI', () => {
  const body = `
    Recent macro studies (Smith and Jones, 2024) confirm the trend.
    Moreover, Tran & Le (2023) argued for fiscal discipline, while (Alpha, Beta, & Gamma, 2025) extended the model.
    Also see (Ghost, 2022).
  `;
  const refs = `
    Smith, J., & Jones, K. (2024). Fiscal dynamics. Journal of Econ. doi:10.1000/xyz123
    Alpha, A., Beta, B., & Gamma, C. (2025). Extended models. https://doi.org/10.1000/abc
    Tran, T., & Le, L. (2023). Monetary rules. https://doi.org/10.1000/mon
    Unused, U. (2021). Orphan paper. https://doi.org/10.1000/orph
  `;

  const report = analyzeApa7Compliance(body, refs);
  const codes = new Set(report.diagnostics.map((d) => d.ruleCode));
  assert.ok(codes.has('MISSING_IN_REFERENCES'), 'Should detect Ghost (2022) missing');
  assert.ok(codes.has('UNCITED_REFERENCE'), 'Should detect Unused (2021) uncited');
  assert.ok(codes.has('AMPERSAND_MISUSE'), 'Should detect parenthetical "and" and narrative "&"');
  assert.ok(codes.has('ET_AL_REQUIRED'), 'Should detect 3+ authors without et al.');
  assert.ok(codes.has('LEGACY_DOI_FORMAT'), 'Should detect legacy doi:10.1000/xyz123');
  assert.ok(codes.has('UNSORTED_REFERENCES'), 'Should detect Smith before Alpha');
  assert.ok(report.readinessScore < 60);
});
