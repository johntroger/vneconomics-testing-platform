import test from 'node:test';
import assert from 'node:assert/strict';
import {
  computeGroupScoreBreakdown,
  computeIndividualPeerScores,
  computeTrimmedMedian,
  RUBRIC_4_PRESENTATION,
} from '../src/utils/peerReviewEngine.ts';
import {
  extractJsonFromAiText,
  normalizeAiGeneratedQuestions,
  normalizeAiRubricSlots,
} from '../src/utils/aiAuthoringHelpers.ts';

test('RUBRIC_4_PRESENTATION has 5 criteria totaling 100% (10.0 pts) with 4 levels each', () => {
  assert.equal(RUBRIC_4_PRESENTATION.length, 5);
  const totalWeight = RUBRIC_4_PRESENTATION.reduce((s, c) => s + (c.weightPct ?? 0), 0);
  const totalPoints = RUBRIC_4_PRESENTATION.reduce((s, c) => s + c.maxPoints, 0);
  assert.equal(totalWeight, 100);
  assert.equal(totalPoints, 10);
  for (const c of RUBRIC_4_PRESENTATION) {
    assert.equal(c.levels?.length, 4);
    assert.deepEqual(
      c.levels?.map((l) => l.percent),
      [100, 75, 50, 0],
    );
  }
});

test('computeTrimmedMedian trims outliers when >= 5 votes', () => {
  // 10 and 0 are outliers; remaining [6, 7, 8] -> median 7
  assert.equal(computeTrimmedMedian([0, 6, 7, 8, 10], true), 7);
  // Without trimming on 4 items: [4, 6, 8, 10] -> (6+8)/2 = 7
  assert.equal(computeTrimmedMedian([10, 4, 8, 6], true), 7);
});

test('computeGroupScoreBreakdown combines 70% teacher + 30% class median', () => {
  const rubric = [
    { id: 'c1', label: 'Nội dung', maxPoints: 6 },
    { id: 'c2', label: 'Thuyết trình', maxPoints: 4 },
  ];
  const votes = [
    { id: 'v1', groupId: 'g1', voterCode: 'S1', voterName: 'A', scores: { c1: 6, c2: 4 }, createdAt: '' },
    { id: 'v2', groupId: 'g1', voterCode: 'S2', voterName: 'B', scores: { c1: 5, c2: 3 }, createdAt: '' },
    { id: 'v3', groupId: 'g1', voterCode: 'S3', voterName: 'C', scores: { c1: 5, c2: 3 }, createdAt: '' },
  ];
  const summary = computeGroupScoreBreakdown(rubric, { c1: 4, c2: 2 }, votes, 70, true);
  // c1: 4*0.7 + 5*0.3 = 2.8 + 1.5 = 4.3
  // c2: 2*0.7 + 3*0.3 = 1.4 + 0.9 = 2.3
  // combined = 6.6 / 10 -> 6.60
  assert.equal(summary.combinedTotal, 6.6);
  assert.equal(summary.scale10Score, 6.6);
});

test('computeIndividualPeerScores scales member scores fairly by peer contribution', () => {
  const members = [
    { studentCode: 'SV01', studentName: 'An' },
    { studentCode: 'SV02', studentName: 'Bình' },
  ];
  const contribs = [
    { id: 'pc1', groupId: 'g1', raterCode: 'SV01', allocations: { SV01: 60, SV02: 40 }, createdAt: '' },
    { id: 'pc2', groupId: 'g1', raterCode: 'SV02', allocations: { SV01: 60, SV02: 40 }, createdAt: '' },
  ];
  const rows = computeIndividualPeerScores(8.0, members, contribs);
  // Equal share = 50%. SV01 has 60% -> mult 1.2 -> 9.60. SV02 has 40% -> mult 0.8 -> 6.40.
  assert.equal(rows[0].finalScore10, 9.6);
  assert.equal(rows[1].finalScore10, 6.4);
});

test('AI authoring helpers extract JSON and normalize questions and rubric slots', () => {
  const raw = '```json\n[{"type":"SINGLE_CHOICE","content":"Cầu tăng khi?","cloCode":"CLO1","bloomLevel":"UNDERSTAND","options":[{"id":"a","text":"Giá giảm"},{"id":"b","text":"Thu nhập giảm"}],"correctOptionIds":["a"],"explanation":"Theo luật cầu."}]\n```';
  const parsed = extractJsonFromAiText(raw);
  const qs = normalizeAiGeneratedQuestions(parsed, 'c1', 'Chương 2');
  assert.equal(qs.length, 1);
  assert.equal(qs[0].cloCode, 'CLO1');
  assert.equal(qs[0].bloomLevel, 'UNDERSTAND');

  const slots = normalizeAiRubricSlots([
    {
      label: 'Nêu đúng tác động cung tiền',
      points: 1,
      acceptedPhrases: ['giảm cung tiền', 'thu hẹp cung tiền'],
      requiredPairs: [['cung tiền', 'giảm']],
      oppositeTerms: ['tăng cung tiền'],
    },
  ]);
  assert.equal(slots.length, 1);
  assert.equal(slots[0].points, 1);
  assert.deepEqual(slots[0].oppositeTerms, ['tăng cung tiền']);
});
