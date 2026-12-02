import test from 'node:test';
import assert from 'node:assert/strict';
import {
  canRetakeHomework,
  classifyNoiseLevel,
  computePolicyScore,
  formatCountdownMmSs,
  isHomeworkDeadlinePassed,
} from '../src/utils/homeworkPolicy.ts';

test('computePolicyScore handles HIGHEST, LATEST, and AVERAGE policies', () => {
  const scores = [5.5, 8.75, 7.25];
  assert.equal(computePolicyScore(scores, 'HIGHEST'), 8.75);
  assert.equal(computePolicyScore(scores, 'LATEST'), 7.25);
  assert.equal(computePolicyScore(scores, 'AVERAGE'), 7.17);
  assert.equal(computePolicyScore([], 'HIGHEST'), 0);
});

test('canRetakeHomework enforces examMode, maxAttempts, and deadline', () => {
  const futureIso = new Date(Date.now() + 3600_000).toISOString();
  const pastIso = new Date(Date.now() - 3600_000).toISOString();

  assert.equal(
    canRetakeHomework(
      { examMode: 'PROCTORED', maxAttempts: 3, scheduledEndAt: futureIso, status: 'OPEN' },
      1,
    ),
    false,
  );

  assert.equal(
    canRetakeHomework(
      { examMode: 'HOMEWORK', maxAttempts: 3, scheduledEndAt: futureIso, status: 'OPEN' },
      2,
    ),
    true,
  );

  assert.equal(
    canRetakeHomework(
      { examMode: 'HOMEWORK', maxAttempts: 3, scheduledEndAt: futureIso, status: 'OPEN' },
      3,
    ),
    false,
  );

  assert.equal(
    canRetakeHomework(
      { examMode: 'HOMEWORK', maxAttempts: 0, scheduledEndAt: futureIso, status: 'OPEN' },
      12,
    ),
    true,
  );

  assert.equal(
    isHomeworkDeadlinePassed({ scheduledEndAt: pastIso, status: 'OPEN' }),
    true,
  );
  assert.equal(
    canRetakeHomework(
      { examMode: 'HOMEWORK', maxAttempts: 0, scheduledEndAt: pastIso, status: 'OPEN' },
      1,
    ),
    false,
  );
});

test('TeacherStageToolbar helpers format countdown and classify noise levels', () => {
  assert.equal(formatCountdownMmSs(0), '00:00');
  assert.equal(formatCountdownMmSs(185), '03:05');
  assert.equal(formatCountdownMmSs(-10), '00:00');

  assert.equal(classifyNoiseLevel(20, 70), 'QUIET');
  assert.equal(classifyNoiseLevel(50, 70), 'DISCUSSION');
  assert.equal(classifyNoiseLevel(75, 70), 'LOUD');
});
