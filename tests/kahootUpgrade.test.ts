import test from 'node:test';
import assert from 'node:assert/strict';
import {
  buildGameQuestionsSnapshot,
  convertSnapshotsToCourseQuestions,
  selectQuestionsForExam,
} from '../src/utils/gameSnapshotBuilder.ts';
import { parseKahootSmartText } from '../src/utils/kahootQuestionParser.ts';
import type { Exam, Question } from '../src/types/exam.ts';

test('parseKahootSmartText parses Word/ChatGPT blocks with *A, multi-choice, True/False, Fill-in-Blank [x2] and explanations', () => {
  const sample = `
Câu 1: Khi cung tăng trong khi cầu không đổi, giá cân bằng thay đổi thế nào?
*A. Giá cân bằng giảm, sản lượng cân bằng tăng
B. Giá cân bằng tăng, sản lượng cân bằng giảm
C. Cả giá và lượng đều giảm
D. Không thay đổi
Giải thích: Đường cung dịch phải làm Pe giảm và Qe tăng.

Câu 2: Những công cụ nào thuộc chính sách tiền tệ của NHTW?
A. Lãi suất chiết khấu
B. Thuế thu nhập cá nhân
C. Tỷ lệ dự trữ bắt buộc
D. Nghiệp vụ thị trường mở
Đáp án: A, C, D

Câu 3: Chi phí chìm (Sunk Cost) cần được tính vào quyết định kinh tế hiện tại.
Đáp án: Sai

Câu 4: Độ co giãn của cầu theo giá tại điểm doanh thu cực đại có độ lớn bằng ___ [x2]
Đáp án: 1 | một
Giải thích: Khi |Ed| = 1 (co giãn đơn vị), tổng doanh thu TR đạt cực đại.
`;

  const { questions, warnings } = parseKahootSmartText(sample, 20);
  assert.equal(warnings.length, 0);
  assert.equal(questions.length, 4);

  assert.equal(questions[0].type, 'SINGLE_CHOICE');
  assert.equal(questions[0].correctOptionIds?.length, 1);
  assert.equal(questions[0].options?.[0].id, questions[0].correctOptionIds?.[0]);
  assert.match(questions[0].explanation ?? '', /Pe giảm/);

  assert.equal(questions[1].type, 'MULTI_CHOICE');
  assert.equal(questions[1].correctOptionIds?.length, 3);

  assert.equal(questions[2].type, 'TRUE_FALSE');
  assert.equal(questions[2].trueFalseItems?.[0].answer, false);

  assert.equal(questions[3].type, 'FILL_IN_BLANK');
  assert.equal(questions[3].isDoublePoints, true);
  assert.deepEqual(questions[3].acceptedAnswers, ['1', 'một']);
});

test('parseKahootSmartText parses TSV rows pasted straight from Excel', () => {
  const tsv = [
    '1_DAP_AN\tGDP danh nghĩa tính theo giá nào?\tGiá hiện hành\tGiá cố định\tGiá nhập khẩu\tGiá bán buôn\tA\t25\tx2\tGDP danh nghĩa dùng giá năm hiện hành.',
    'DIEN_TU\tLạm phát do chi phí đẩy tiếng Anh là ___\t\t\t\t\tcost-push | cost push\t20\t\t',
  ].join('\n');

  const { questions } = parseKahootSmartText(tsv, 20);
  assert.equal(questions.length, 2);
  assert.equal(questions[0].type, 'SINGLE_CHOICE');
  assert.equal(questions[0].timeLimitSec, 25);
  assert.equal(questions[0].isDoublePoints, true);
  assert.equal(questions[1].type, 'FILL_IN_BLANK');
  assert.deepEqual(questions[1].acceptedAnswers, ['cost-push', 'cost push']);
});

test('buildGameQuestionsSnapshot supports FILL_IN_BLANK and short ESSAY without dropping them', () => {
  const bankQuestions: Question[] = [
    {
      id: 'q_blank_1',
      courseId: 'c1',
      chapterCategory: 'Chương 1',
      difficulty: 'EASY',
      type: 'FILL_IN_BLANK',
      content: 'Điểm giao cung cầu gọi là điểm ___.',
      blankSlots: [
        { id: 'b1', index: 0, acceptedAnswers: ['cân bằng', 'can bang'], caseSensitive: false },
      ],
      points: 1,
    },
    {
      id: 'q_essay_sample_only',
      courseId: 'c1',
      chapterCategory: 'Chương 1',
      difficulty: 'MEDIUM',
      type: 'ESSAY',
      content: 'Viết tắt của Tổng sản phẩm quốc nội là gì?',
      sampleAnswer: 'GDP | Gross Domestic Product',
      gradingRubric: [],
      points: 1,
    },
  ];

  const snap = buildGameQuestionsSnapshot(bankQuestions, {
    flattenTrueFalse: true,
    defaultTimeSec: 20,
    doubleFinalQuestion: true,
  });

  assert.equal(snap.length, 2);
  assert.equal(snap[0].type, 'FILL_IN_BLANK');
  assert.deepEqual(snap[0].acceptedAnswers, ['cân bằng', 'can bang']);
  assert.equal(snap[1].type, 'ESSAY');
  assert.deepEqual(snap[1].acceptedAnswers, ['GDP', 'Gross Domestic Product']);
  assert.equal(snap[1].isDoublePoints, true);

  const roundtrip = convertSnapshotsToCourseQuestions(snap, 'c2', 'Kahoot Ôn Tập');
  assert.equal(roundtrip.length, 2);
  assert.equal(roundtrip[0].courseId, 'c2');
  assert.equal(roundtrip[0].type, 'FILL_IN_BLANK');
});

test('selectQuestionsForExam respects chapterMatrix quotas and pinnedQuestionIds', () => {
  const pool: Question[] = Array.from({ length: 10 }, (_, idx) => ({
    id: `q_${idx + 1}`,
    courseId: 'c1',
    chapterCategory: idx < 5 ? 'Chương 1' : 'Chương 2',
    difficulty: 'MEDIUM',
    type: 'SINGLE_CHOICE',
    content: `Câu hỏi ${idx + 1}`,
    options: [
      { id: 'a', text: 'A' },
      { id: 'b', text: 'B' },
    ],
    correctOptionIds: ['a'],
    points: 1,
  }));

  const exam: Exam = {
    id: 'ex1',
    courseId: 'c1',
    title: 'Giữa kỳ',
    roomPin: '123456',
    unlockPin: '8888',
    instructorEmail: 'gv@test.vn',
    durationMinutes: 30,
    chapterMatrix: [
      { chapterCategory: 'Chương 1', questionCount: 2 },
      { chapterCategory: 'Chương 2', questionCount: 1 },
    ],
    pinnedQuestionIds: ['q_1'],
    shuffleQuestions: true,
    shuffleMode: 'BY_CHAPTER',
    shuffleOptions: true,
    maxLeaveCount: 3,
    maxAwaySeconds: 25,
    gracePeriodMs: 2000,
    oneWayMode: false,
    canvasAntiOcr: false,
    emailDeliveryMode: 'IMMEDIATE',
    rosterWhitelist: [],
    requiresWhitelist: false,
    status: 'OPEN',
    reportSentStatus: 'PENDING',
    createdAt: new Date().toISOString(),
  };

  const selected = selectQuestionsForExam(exam, pool);
  // 1 pinned + 2 from Ch1 + 1 from Ch2 = 4 questions (instead of dumping all 10!)
  assert.equal(selected.length, 4);
  assert.equal(selected[0].id, 'q_1');
});
