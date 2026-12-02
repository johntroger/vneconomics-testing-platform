import test from 'node:test';
import assert from 'node:assert/strict';
import { unzipSync, strFromU8 } from 'fflate';
import {
  buildPaperExamDocxBytes,
  formatMathForWord,
  generatePaperExamVariants,
  type PaperExamExportConfig,
} from '../src/utils/paperExamDocxExporter.ts';
import type { Exam, Question } from '../src/types/exam.ts';

const baseExam: Exam = {
  id: 'exam_paper_1',
  courseId: 'course_econ',
  title: 'Kiểm tra Kinh tế Vi mô',
  roomPin: '123456',
  durationMinutes: 45,
  isOpen: true,
  requireFullscreen: false,
  maxTabSwitches: 3,
  shuffleQuestions: true,
  shuffleOptions: true,
  shuffleMode: 'FULL_RANDOM',
  chapterMatrix: [],
  pinnedQuestionIds: [],
  allowedDomains: [],
  studentRoster: [],
  allowNotes: false,
  watermarkEnabled: false,
  createdAt: 1700000000000,
};

const sampleQuestions: Question[] = [
  {
    id: 'q1',
    courseId: 'course_econ',
    chapterCategory: 'Chương 1',
    difficulty: 'EASY',
    type: 'SINGLE_CHOICE',
    content: 'Cho hàm cầu $Q_d = 100 - 2P$. Khi $P = 10$, lượng cầu là:',
    options: [
      { id: 'o1', text: '80' },
      { id: 'o2', text: '60' },
      { id: 'o3', text: '40' },
      { id: 'o4', text: 'Cả A, B, C đều sai', pinLast: true },
    ],
    correctOptionIds: ['o1'],
    points: 1,
  },
  {
    id: 'q2',
    courseId: 'course_econ',
    chapterCategory: 'Chương 2',
    difficulty: 'MEDIUM',
    type: 'TRUE_FALSE',
    content: 'Xét các nhận định về độ co giãn của cầu theo giá:',
    trueFalseItems: [
      { id: 'tf1', statement: 'Hàng thiết yếu thường có cầu ít co giãn.', answer: true },
      { id: 'tf2', statement: 'Hàng xa xỉ có $|E_d| < 1$.', answer: false },
      { id: 'tf3', statement: 'Có càng nhiều hàng thay thế thì cầu càng co giãn.', answer: true },
      { id: 'tf4', statement: 'Trong dài hạn cầu thường ít co giãn hơn ngắn hạn.', answer: false },
    ],
    points: 1,
  },
  {
    id: 'q3',
    courseId: 'course_econ',
    chapterCategory: 'Chương 3',
    difficulty: 'HARD',
    type: 'NUMERICAL',
    content: 'Tính tổng doanh thu khi giá $P = {p}$ và sản lượng $Q = {q}$.',
    dynamicVars: [
      { name: 'p', min: 10, max: 20, step: 2 },
      { name: 'q', min: 5, max: 15, step: 5 },
    ],
    numericalFormula: '{p} * {q}',
    numericalUnit: 'USD',
    points: 2,
  },
  {
    id: 'q4',
    courseId: 'course_econ',
    chapterCategory: 'Chương 1',
    difficulty: 'EASY',
    type: 'SINGLE_CHOICE',
    content: 'Chi phí cơ hội là:',
    options: [
      { id: 'a1', text: 'Giá trị của phương án tốt nhất bị bỏ qua' },
      { id: 'a2', text: 'Chi phí kế toán' },
      { id: 'a3', text: 'Chi phí cố định' },
      { id: 'a4', text: 'Tất cả các phương án trên đều đúng', pinLast: true },
    ],
    correctOptionIds: ['a1'],
    points: 1,
  },
];

test('generatePaperExamVariants produces 4 codes, preserves pinLast, and sorts MOET 2025+ 3 parts', () => {
  const variants = generatePaperExamVariants(baseExam, sampleQuestions, {
    codeCount: 4,
    startingCode: 101,
    layoutMode: 'MOET_2025',
  });

  assert.equal(variants.length, 4);
  assert.deepEqual(
    variants.map((v) => v.code),
    ['101', '102', '103', '104'],
  );

  for (const variant of variants) {
    assert.equal(variant.items.length, 4);
    assert.equal(variant.part1Count, 2);
    assert.equal(variant.part2Count, 1);
    assert.equal(variant.part3Count, 1);

    // MOET 2025+ ordering: Part 1 -> Part 2 -> Part 3
    assert.equal(variant.items[0].part, 1);
    assert.equal(variant.items[1].part, 1);
    assert.equal(variant.items[2].part, 2);
    assert.equal(variant.items[3].part, 3);

    // pinLast option must stay at index 3 (D)
    for (const part1Item of variant.items.filter((i) => i.part === 1)) {
      assert.equal(part1Item.orderedOptions[3]?.pinLast, true);
      assert.ok(['A', 'B', 'C'].includes(part1Item.shortAnswerKey));
    }

    // Numerical answer should match p * q
    const numItem = variant.items[3];
    const p = numItem.snapshot.seedVars.p;
    const q = numItem.snapshot.seedVars.q;
    assert.equal(numItem.shortAnswerKey, String(p * q));
  }
});

test('buildPaperExamDocxBytes creates a valid OOXML .docx zip containing codes and answer key', () => {
  const variants = generatePaperExamVariants(baseExam, sampleQuestions, {
    codeCount: 2,
    startingCode: 201,
    layoutMode: 'MOET_2025',
  });

  const config: PaperExamExportConfig = {
    schoolName: 'ĐẠI HỌC KINH TẾ',
    departmentName: 'KHOA KINH TẾ HỌC',
    examTitle: 'ĐỀ THI GIỮA KỲ',
    courseName: 'KTVM01 — Kinh tế Vi mô',
    semester: 'HK1',
    academicYear: '2025 - 2026',
    durationMinutes: 45,
    allowMaterials: false,
    codeCount: 2,
    startingCode: 201,
    layoutMode: 'MOET_2025',
    includeAnswerKey: true,
    includeOmrSheet: false,
    omrPaperSize: 'A4',
  };

  const bytes = buildPaperExamDocxBytes({ variants, config });
  const unzipped = unzipSync(bytes);

  assert.ok(unzipped['[Content_Types].xml']);
  assert.ok(unzipped['_rels/.rels']);
  assert.ok(unzipped['word/_rels/document.xml.rels']);
  assert.ok(unzipped['word/styles.xml']);
  assert.ok(unzipped['word/document.xml']);

  const docXml = strFromU8(unzipped['word/document.xml']);
  assert.ok(docXml.includes('MÃ ĐỀ THI: 201'));
  assert.ok(docXml.includes('MÃ ĐỀ THI: 202'));
  assert.ok(docXml.includes('PHẦN I.'));
  assert.ok(docXml.includes('PHẦN II.'));
  assert.ok(docXml.includes('PHẦN III.'));
  assert.ok(docXml.includes('BẢNG ĐÁP ÁN TỔNG HỢP'));
});

test('formatMathForWord converts LaTeX expressions into readable Unicode', () => {
  const formatted = formatMathForWord('Hàm $Q_d = 100 - 2P_1 + \\frac{a}{b}$ và $x^2 \\ge 0$');
  assert.ok(!formatted.includes('$'));
  assert.ok(formatted.includes('Q_d') === false);
  assert.ok(formatted.includes('P₁'));
  assert.ok(formatted.includes('(a)/(b)'));
  assert.ok(formatted.includes('x² ≥ 0'));
});
