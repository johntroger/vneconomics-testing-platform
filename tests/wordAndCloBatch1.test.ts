import test from 'node:test';
import assert from 'node:assert/strict';
import { parseSmartQuestionText } from '../src/utils/wordQuestionParser.ts';
import { computeCloBloomAttainment } from '../src/utils/examAnalytics.ts';
import type { Exam, ExamAttempt, Question } from '../src/types/exam.ts';

test('parseSmartQuestionText parses SINGLE_CHOICE with CLO, Bloom, LaTeX, and Explanation', () => {
  const input = `
Chương 2: Cung - Cầu
Câu 1: [CLO1] [Vận dụng] Cho hàm cầu $Q_d = 100 - 2P$. Khi $P = 20$, lượng cầu bằng bao nhiêu?
A. 40
*B. 60
C. 80
D. 100
Lời giải: Thay $P = 20$ vào hàm cầu ta có $Q_d = 100 - 2(20) = 60$.
  `;
  const rows = parseSmartQuestionText(input, { courseId: 'c1' });
  assert.equal(rows.length, 1);
  assert.equal(rows[0].status, 'VALID');
  const q = rows[0].question!;
  assert.equal(q.type, 'SINGLE_CHOICE');
  assert.equal(q.chapterCategory, 'Chương 2: Cung - Cầu');
  assert.equal(q.cloCode, 'CLO1');
  assert.equal(q.bloomLevel, 'APPLY');
  assert.equal(q.difficulty, 'MEDIUM');
  assert.deepEqual(q.correctOptionIds, ['opt_2']);
  assert.match(q.explanation ?? '', /100 - 2\(20\) = 60/);
});

test('parseSmartQuestionText parses MULTI_CHOICE, TRUE_FALSE, and FILL_IN_BLANK', () => {
  const input = `
Câu 1: [CLO2] Chọn các yếu tố làm dịch chuyển đường cầu?
A. Giá của chính hàng hóa đó
B. Thu nhập người tiêu dùng
C. Thị hiếu
D. Chi phí sản xuất
Đáp án: B, C

Câu 2: [Nhận biết] Xét tính đúng sai của các mệnh đề sau:
a) Giá tăng làm lượng cầu giảm (Đúng)
b) Hàng hóa thứ cấp có hệ số co giãn theo thu nhập dương (Sai)
c) Đường cung dốc lên về bên phải (Đúng)
d) Giá sàn nằm dưới giá cân bằng (Sai)

Câu 3: Điểm cân bằng là nơi lượng cung ___ lượng cầu.
Đáp án: bằng | cân bằng với
  `;
  const rows = parseSmartQuestionText(input, { courseId: 'c1' });
  assert.equal(rows.length, 3);
  assert.equal(rows[0].question?.type, 'MULTI_CHOICE');
  assert.deepEqual(rows[0].question?.correctOptionIds, ['opt_2', 'opt_3']);

  assert.equal(rows[1].question?.type, 'TRUE_FALSE');
  assert.equal(rows[1].question?.bloomLevel, 'REMEMBER');
  assert.deepEqual(
    rows[1].question?.trueFalseItems?.map((i) => i.answer),
    [true, false, true, false],
  );

  assert.equal(rows[2].question?.type, 'FILL_IN_BLANK');
  assert.deepEqual(rows[2].question?.blankSlots?.[0].acceptedAnswers, ['bằng', 'cân bằng với']);
});

test('computeCloBloomAttainment aggregates CLO and Bloom attainment percentages', () => {
  const exam = { id: 'ex1', courseId: 'c1' } as Exam;
  const questions: Question[] = [
    {
      id: 'q1',
      courseId: 'c1',
      chapterCategory: 'C1',
      difficulty: 'EASY',
      type: 'SINGLE_CHOICE',
      content: 'Q1',
      cloCode: 'CLO1',
      bloomLevel: 'REMEMBER',
      points: 1,
    },
    {
      id: 'q2',
      courseId: 'c1',
      chapterCategory: 'C1',
      difficulty: 'HARD',
      type: 'SINGLE_CHOICE',
      content: 'Q2',
      cloCode: 'CLO2',
      bloomLevel: 'ANALYZE',
      points: 2,
    },
  ];
  const attempts: ExamAttempt[] = [
    {
      id: 'att1',
      examId: 'ex1',
      status: 'SUBMITTED',
      answers: {
        q1: { questionId: 'q1', earnedPoints: 1, maxPoints: 1 },
        q2: { questionId: 'q2', earnedPoints: 1, maxPoints: 2 },
      },
    } as unknown as ExamAttempt,
  ];

  const res = computeCloBloomAttainment(exam, attempts, questions);
  assert.equal(res.cloRows.find((r) => r.key === 'CLO1')?.attainmentPercent, 100);
  assert.equal(res.cloRows.find((r) => r.key === 'CLO2')?.attainmentPercent, 50);
  assert.equal(res.bloomRows.find((r) => r.key === 'REMEMBER')?.attainmentPercent, 100);
  assert.equal(res.bloomRows.find((r) => r.key === 'ANALYZE')?.attainmentPercent, 50);
});
