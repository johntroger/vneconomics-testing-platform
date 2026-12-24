import test from 'node:test';
import assert from 'node:assert/strict';
import {
  computeReviewSummary,
  deleteCourseReview,
  saveCourseReview,
} from '../src/services/lmsApi.ts';
import type { LmsCourseReview } from '../src/types/lms.ts';

test('computeReviewSummary handles empty reviews list', () => {
  const summary = computeReviewSummary([]);
  assert.equal(summary.averageRating, 0);
  assert.equal(summary.totalReviews, 0);
  assert.deepEqual(summary.distribution, { 1: 0, 2: 0, 3: 0, 4: 0, 5: 0 });
});

test('computeReviewSummary computes accurate average and star distribution', () => {
  const reviews: LmsCourseReview[] = [
    { id: 'r1', classId: 'c1', studentId: 's1', studentName: 'An', studentCode: 'SV01', rating: 5, comment: 'Rất hay', createdAt: '', updatedAt: '' },
    { id: 'r2', classId: 'c1', studentId: 's2', studentName: 'Bình', studentCode: 'SV02', rating: 5, comment: 'Dễ hiểu', createdAt: '', updatedAt: '' },
    { id: 'r3', classId: 'c1', studentId: 's3', studentName: 'Chi', studentCode: 'SV03', rating: 4, comment: 'Tốt', createdAt: '', updatedAt: '' },
    { id: 'r4', classId: 'c1', studentId: 's4', studentName: 'Dũng', studentCode: 'SV04', rating: 3, comment: 'Ổn', createdAt: '', updatedAt: '' },
  ];
  const summary = computeReviewSummary(reviews);
  assert.equal(summary.totalReviews, 4);
  assert.equal(summary.averageRating, 4.3); // (5+5+4+3)/4 = 4.25 -> 4.3
  assert.deepEqual(summary.distribution, { 1: 0, 2: 0, 3: 1, 4: 1, 5: 2 });
});

test('saveCourseReview and deleteCourseReview block unauthenticated or demo users', async () => {
  const saveRes = await saveCourseReview({ classId: 'c1', rating: 5, comment: 'Test' });
  assert.equal(saveRes.ok, false);
  if (!saveRes.ok) {
    assert.equal(saveRes.requiresLogin, true);
  }

  const delRes = await deleteCourseReview('c1');
  assert.equal(delRes.ok, false);
  if (!delRes.ok) {
    assert.equal(delRes.requiresLogin, true);
  }
});
