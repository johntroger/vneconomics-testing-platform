import assert from 'node:assert/strict';
import test from 'node:test';
import {
  DEFAULT_GRADEBOOK_CONFIG,
  computeStudentGradeRow,
  computeTotalWeight,
  normalizeDobInput,
  roundGrade,
  type GradebookConfig,
} from '../src/utils/gradebookEngine.ts';

test('gradebookEngine rounds scores cleanly for 0.1, 0.25, and 0.5 steps', () => {
  assert.equal(roundGrade(8.34, 0.1), 8.3);
  assert.equal(roundGrade(8.36, 0.1), 8.4);
  assert.equal(roundGrade(8.38, 0.25), 8.5);
  assert.equal(roundGrade(8.12, 0.25), 8.0);
  assert.equal(roundGrade(8.26, 0.5), 8.5);
  assert.equal(roundGrade(8.24, 0.5), 8.0);
  assert.equal(roundGrade(12, 0.5), 10);
});

test('gradebookEngine detects >20% absence CAM_THI and computes weighted grade with additive bonus', () => {
  const config: GradebookConfig = {
    ...DEFAULT_GRADEBOOK_CONFIG,
    attendanceWeight: 10,
    bonusMode: 'ADD_TO_PROCESS',
    bonusConversionDivisor: 10,
    bonusMaxScore: 1.5,
    deductPerUnexcused: 2,
    deductPerExcused: 1,
    deductPerLate: 0.5,
    banAbsencePercent: 20,
    countExcusedInBan: true,
    roundingStep: 0.1,
    examColumns: [
      { id: 'col_mid', examId: 'ex1', label: 'Giữa kỳ', weight: 30 },
      { id: 'col_fin', examId: 'ex2', label: 'Cuối kỳ', weight: 60 },
    ],
  };

  assert.equal(computeTotalWeight(config), 100);

  // Student A: 10 sessions, 0 absences, 10 net class points (+1.0 bonus), 8.0 midterm, 8.5 final
  // Weighted base = (10*10 + 8.0*30 + 8.5*60) / 100 = (100 + 240 + 510) / 100 = 8.5
  // + 1.0 bonus = 9.5 -> Xuất sắc
  const rowA = computeStudentGradeRow(
    { studentCode: 'sv01', fullName: 'Nguyễn Văn A', className: 'K65' },
    { present: 10, late: 0, excused: 0, unexcused: 0 },
    10,
    { rewardPoints: 12, penaltyPoints: 2, netPoints: 10 },
    { ex1: { SV01: 8.0 }, ex2: { SV01: 8.5 } },
    config,
  );
  assert.equal(rowA.isBanned, false);
  assert.equal(rowA.attendanceScore, 10);
  assert.equal(rowA.bonusScore, 1);
  assert.equal(rowA.finalScore, 9.5);
  assert.equal(rowA.classification, 'Xuất sắc');

  // Student B: 10 sessions, 3 unexcused absences = 30% (>20%) -> CAM_THI
  const rowB = computeStudentGradeRow(
    { studentCode: 'SV02', fullName: 'Trần Thị B', className: 'K65' },
    { present: 7, late: 0, excused: 0, unexcused: 3 },
    10,
    { rewardPoints: 0, penaltyPoints: 0, netPoints: 0 },
    { ex1: { SV02: 9.0 }, ex2: { SV02: 9.0 } },
    config,
  );
  assert.equal(rowB.absentPercent, 30);
  assert.equal(rowB.isBanned, true);
  assert.equal(rowB.attendanceScore, 4);
  assert.equal(rowB.classification, 'Cấm thi');
});

test('normalizeDobInput normalizes DD/MM/YYYY and YYYY-MM-DD consistently', () => {
  assert.equal(normalizeDobInput('5/9/2004'), '2004-09-05');
  assert.equal(normalizeDobInput('05-09-2004'), '2004-09-05');
  assert.equal(normalizeDobInput('2004/9/5'), '2004-09-05');
  assert.equal(normalizeDobInput('sv@vneconomics.edu.vn'), 'sv@vneconomics.edu.vn');
});
