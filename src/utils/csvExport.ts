import type {
  AttemptAnswer,
  ChapterMasteryStat,
  Exam,
  ExamAttempt,
  Question,
} from '../types/exam';
import { tx } from '../i18n/i18nService.ts';

const CSV_FORMULA_TRIGGER_RE = /^[=+\-@\t\r]/;
const CSV_PLAIN_NUMBER_RE = /^[+-]?\d+(?:[.,]\d+)?$/;

function escapeCsvCell(value: string | number | boolean | undefined): string {
  let str = value === undefined || value === null ? '' : String(value);
  if (str !== '' && CSV_FORMULA_TRIGGER_RE.test(str) && !CSV_PLAIN_NUMBER_RE.test(str)) {
    str = `'${str}`;
  }
  if (/[",\n\r]/.test(str)) {
    return `"${str.replace(/"/g, '""')}"`;
  }
  return str;
}

export function formatStudentAnswerForReport(
  ans?: AttemptAnswer,
  question?: Question,
): string {
  const unanswered = tx({ vi: 'Chưa trả lời', en: 'Unanswered', zh: '未作答' });
  if (!ans) return unanswered;
  const p = ans.answerPayload;
  if (p === undefined || p === null) return unanswered;

  if (Array.isArray(p)) {
    if (p.length === 0) return unanswered;
    if (question?.type === 'MULTI_CHOICE' && question.options) {
      const labels = p
        .map((oid) => String(oid).trim())
        .filter(Boolean)
        .map((oid) => question.options?.find((o) => o.id === oid)?.text ?? oid);
      return labels.length > 0 ? labels.join(' ; ') : unanswered;
    }
    const hasNonEmpty = p.some((x) => String(x).trim() !== '');
    const blankLabel = tx({ vi: 'Ô #', en: 'Blank #', zh: '填空 #' });
    const emptyTag = tx({ vi: '(trống)', en: '(empty)', zh: '（空）' });
    return hasNonEmpty
      ? p.map((x, bi) => `${blankLabel}${bi + 1}: ${String(x).trim() || emptyTag}`).join(' | ')
      : unanswered;
  }

  const trueLabel = tx({ vi: 'Đúng', en: 'True', zh: '对' });
  const falseLabel = tx({ vi: 'Sai', en: 'False', zh: '错' });
  const notSelectedLabel = tx({ vi: 'Chưa chọn', en: 'Not selected', zh: '未选择' });

  if (typeof p === 'object') {
    const map = p as Record<string, boolean>;
    if (question?.type === 'TRUE_FALSE' && question.trueFalseItems && question.trueFalseItems.length > 0) {
      let hasAny = false;
      const parts = question.trueFalseItems.map((it, i) => {
        const letter = String.fromCharCode(97 + (i % 26));
        if (Object.prototype.hasOwnProperty.call(map, it.id)) {
          hasAny = true;
          return `${letter}) ${map[it.id] ? trueLabel : falseLabel}`;
        }
        return `${letter}) ${notSelectedLabel}`;
      });
      return hasAny ? parts.join(' · ') : unanswered;
    }
    const entries = Object.entries(map);
    return entries.length > 0
      ? entries
          .map(([, val], i) => `${String.fromCharCode(97 + (i % 26))}) ${val ? trueLabel : falseLabel}`)
          .join(' · ')
      : unanswered;
  }

  const text = String(p).trim();
  if (text === '') return unanswered;
  if (question?.type === 'SINGLE_CHOICE' && question.options) {
    return question.options.find((o) => o.id === text)?.text ?? text;
  }
  return text;
}

export function buildExamCsvContent(
  exam: Exam,
  attempts: ExamAttempt[],
  chapterStats: ChapterMasteryStat[],
  questions: Question[] = [],
): string {
  const examAttempts = attempts.filter((a) => a.examId === exam.id);
  if (exam.rosterEntries && exam.rosterEntries.length > 0) {
    const attemptByCode = new Map(
      examAttempts.map((a) => [a.studentCode.trim().toUpperCase(), a]),
    );
    const headers = [
      tx({ vi: 'STT', en: 'No.', zh: '序号' }),
      tx({ vi: 'Mã sinh viên', en: 'Student ID', zh: '学号' }),
      tx({ vi: 'Họ đệm', en: 'Last Name', zh: '姓氏' }),
      tx({ vi: 'Tên', en: 'First Name', zh: '名字' }),
      tx({ vi: 'Giới tính', en: 'Gender', zh: '性别' }),
      tx({ vi: 'Ngày sinh', en: 'Date of Birth', zh: '出生日期' }),
      tx({ vi: 'Điểm', en: 'Score', zh: '分数' }),
    ];
    const absentLabel = tx({ vi: 'Vắng', en: 'Absent', zh: '缺席' });
    const rows = exam.rosterEntries.map((entry, idx) => {
      const matched = attemptByCode.get(entry.studentCode.trim().toUpperCase());
      const scoreCell = matched ? matched.scale10Score.toFixed(2) : absentLabel;
      return [
        idx + 1,
        entry.studentCode,
        entry.lastName,
        entry.firstName,
        entry.gender,
        entry.dob,
        scoreCell,
      ];
    });
    const csvLines = [
      headers.map(escapeCsvCell).join(','),
      ...rows.map((r) => r.map(escapeCsvCell).join(',')),
    ];
    return '\uFEFF' + csvLines.join('\r\n');
  }

  const headers = [
    tx({ vi: 'MSSV', en: 'Student ID', zh: '学号' }),
    tx({ vi: 'Họ tên', en: 'Full Name', zh: '姓名' }),
    'Email',
    tx({ vi: 'Lớp', en: 'Class', zh: '班级' }),
    tx({ vi: 'Điểm Trắc nghiệm/Số', en: 'Objective / Numeric Score', zh: '客观/计算题得分' }),
    tx({ vi: 'Điểm Tự luận (Rubric/GV)', en: 'Essay Score (Rubric/Instructor)', zh: '问答题得分（量表/教师）' }),
    tx({ vi: 'Tổng điểm gốc', en: 'Raw Total Score', zh: '原始总分' }),
    tx({ vi: 'Điểm Quy đổi Hệ 10', en: 'Score (10-pt Scale)', zh: '十分制折算分' }),
    tx({ vi: 'Số lần rời màn hình', en: 'Screen Leave Count', zh: '切屏次数' }),
    tx({ vi: 'Tổng giây vắng mặt', en: 'Total Away Seconds', zh: '离屏总秒数' }),
    tx({ vi: 'Điểm Tin Cậy (%)', en: 'Integrity Score (%)', zh: '诚信度 (%)' }),
    tx({ vi: 'Cờ nghi vấn AI', en: 'AI Flag', zh: 'AI 预警' }),
    tx({ vi: 'Trạng thái Bài', en: 'Attempt Status', zh: '答卷状态' }),
    tx({ vi: 'Trạng thái Email', en: 'Email Status', zh: '邮件状态' }),
  ];

  const yesLabel = tx({ vi: 'CÓ', en: 'YES', zh: '是' });
  const noLabel = tx({ vi: 'KHÔNG', en: 'NO', zh: '否' });
  const suspectLabel = tx({ vi: 'Nghi vấn', en: 'Suspicious', zh: '疑似异常' });

  const rows = examAttempts.map((a) => [
    a.studentCode,
    a.studentName,
    a.studentEmail,
    a.className,
    a.autoScore,
    a.essayScore,
    `${a.totalScore}/${a.maxTotalScore}`,
    a.scale10Score.toFixed(2),
    a.leaveCount,
    a.totalAwaySeconds,
    `${a.integrityScore}%`,
    a.aiFlag ? `${yesLabel} (${a.aiFlagReason ?? suspectLabel})` : noLabel,
    a.status,
    a.emailSentStatus,
  ]);

  const lines = [
    headers.map(escapeCsvCell).join(','),
    ...rows.map((r) => r.map(escapeCsvCell).join(',')),
  ];

  if (chapterStats.length > 0) {
    lines.push('');
    lines.push(
      tx({
        vi: 'THỐNG KÊ NĂNG LỰC THEO CHƯƠNG,Số lượt chấm,Điểm đạt,Điểm tối đa,Tỷ lệ đúng (%)',
        en: 'CHAPTER PERFORMANCE SUMMARY,Graded Items,Points Earned,Max Points,Accuracy (%)',
        zh: '各章节能力统计,评分次数,实得分,满分,正确率 (%)',
      }),
    );
    for (const st of chapterStats) {
      lines.push(
        [
          st.chapterCategory,
          st.totalGradedQuestions,
          st.earnedPoints,
          st.maxPoints,
          `${st.masteryPercent}%`,
        ]
          .map(escapeCsvCell)
          .join(','),
      );
    }
  }

  const attemptsWithQuestions = examAttempts.filter((a) => a.assignedQuestions.length > 0);
  if (attemptsWithQuestions.length > 0) {
    const qMap = new Map(questions.map((q) => [q.id, q]));
    const correctTag = tx({ vi: 'Đúng', en: 'Correct', zh: '正确' });
    const qPrefix = tx({ vi: 'Câu', en: 'Q', zh: '第' });
    const qSuffix = tx({ vi: '', en: '', zh: '题' });
    lines.push('');
    lines.push(
      tx({
        vi: 'CHI TIẾT KẾT QUẢ TỪNG CÂU HỎI CỦA TỪNG THÍ SINH,Họ tên,Câu số,Chương,Kết quả / Bài làm sinh viên,Điểm đạt,Điểm tối đa,Nhận xét chấm',
        en: 'PER-QUESTION STUDENT BREAKDOWN,Full Name,Question,Chapter,Result / Student Answer,Points Earned,Max Points,Grading Feedback',
        zh: '逐题作答明细,姓名,题号,章节,结果 / 学生作答,实得分,满分,评分评语',
      }),
    );
    for (const a of attemptsWithQuestions) {
      a.assignedQuestions.forEach((snap, idx) => {
        const ans = a.answers[snap.questionId];
        const earned = ans?.earnedPoints ?? 0;
        const maxP = ans?.maxPoints ?? snap.maxPoints;
        const isFullCorrect = maxP > 0 && earned >= maxP - 1e-6;
        const resultLabel = isFullCorrect
          ? correctTag
          : formatStudentAnswerForReport(ans, qMap.get(snap.questionId));
        lines.push(
          [
            a.studentCode,
            a.studentName,
            `${qPrefix} ${idx + 1}${qSuffix}`,
            snap.chapterCategory,
            resultLabel,
            earned,
            maxP,
            ans?.gradingFeedback ?? '',
          ]
            .map(escapeCsvCell)
            .join(','),
        );
      });
    }
  }

  return '\uFEFF' + lines.join('\r\n');
}

export function downloadTextFile(
  filename: string,
  content: string,
  mimeType: string,
): void {
  const blob = new Blob([content], { type: mimeType });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = filename;
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  URL.revokeObjectURL(url);
}

export function exportQuestionBankJson(questions: Question[], courseCode: string): void {
  const payload = JSON.stringify(
    {
      exportedAt: new Date().toISOString(),
      courseCode,
      count: questions.length,
      questions,
    },
    null,
    2,
  );
  downloadTextFile(
    `vne_question_bank_${courseCode}_${new Date().toISOString().slice(0, 10)}.json`,
    payload,
    'application/json;charset=utf-8;',
  );
}

export async function exportExamGradebookXlsx(
  exam: Exam,
  attempts: ExamAttempt[],
  chapterStats: ChapterMasteryStat[],
  questions: Question[] = [],
): Promise<void> {
  const XLSX = await import('xlsx');
  const examAttempts = attempts.filter((a) => a.examId === exam.id);
  const wb = XLSX.utils.book_new();

  const col = {
    stt: tx({ vi: 'STT', en: 'No.', zh: '序号' }),
    studentId: tx({ vi: 'MSSV', en: 'Student ID', zh: '学号' }),
    studentCodeFull: tx({ vi: 'Mã sinh viên', en: 'Student ID', zh: '学号' }),
    lastName: tx({ vi: 'Họ đệm', en: 'Last Name', zh: '姓氏' }),
    firstName: tx({ vi: 'Tên', en: 'First Name', zh: '名字' }),
    fullName: tx({ vi: 'Họ tên', en: 'Full Name', zh: '姓名' }),
    gender: tx({ vi: 'Giới tính', en: 'Gender', zh: '性别' }),
    dob: tx({ vi: 'Ngày sinh', en: 'Date of Birth', zh: '出生日期' }),
    className: tx({ vi: 'Lớp', en: 'Class', zh: '班级' }),
    score10: tx({ vi: 'Điểm hệ 10', en: 'Score (10-pt)', zh: '十分制分' }),
    autoScore: tx({ vi: 'Điểm Trắc nghiệm', en: 'Objective Score', zh: '客观题分' }),
    essayScore: tx({ vi: 'Điểm Tự luận', en: 'Essay Score', zh: '问答题分' }),
    rawScore: tx({ vi: 'Điểm gốc', en: 'Raw Score', zh: '原始分' }),
    leaves: tx({ vi: 'Rời màn hình (lần)', en: 'Screen Leaves', zh: '切屏次数' }),
    awaySec: tx({ vi: 'Vắng mặt (giây)', en: 'Away Time (s)', zh: '离屏秒数' }),
    integrity: tx({ vi: 'Tin cậy (%)', en: 'Integrity (%)', zh: '诚信度 (%)' }),
    aiFlag: tx({ vi: 'Nghi vấn AI', en: 'AI Flag', zh: 'AI 预警' }),
    status: tx({ vi: 'Trạng thái', en: 'Status', zh: '状态' }),
    absent: tx({ vi: 'Vắng', en: 'Absent', zh: '缺席' }),
    absentStatus: tx({ vi: 'Vắng thi', en: 'Absent', zh: '缺考' }),
    yes: tx({ vi: 'CÓ', en: 'YES', zh: '是' }),
    no: tx({ vi: 'KHÔNG', en: 'NO', zh: '否' }),
  };

  if (exam.rosterEntries && exam.rosterEntries.length > 0) {
    const attemptByCode = new Map(
      examAttempts.map((a) => [a.studentCode.trim().toUpperCase(), a]),
    );
    const sheetRows = exam.rosterEntries.map((entry, idx) => {
      const m = attemptByCode.get(entry.studentCode.trim().toUpperCase());
      return {
        [col.stt]: idx + 1,
        [col.studentCodeFull]: entry.studentCode,
        [col.lastName]: entry.lastName,
        [col.firstName]: entry.firstName,
        [col.gender]: entry.gender,
        [col.dob]: entry.dob,
        [col.score10]: m ? Number(m.scale10Score.toFixed(2)) : col.absent,
        [col.autoScore]: m ? m.autoScore : '',
        [col.essayScore]: m ? m.essayScore : '',
        [col.leaves]: m ? m.leaveCount : '',
        [col.integrity]: m ? m.integrityScore : '',
        [col.status]: m ? m.status : col.absentStatus,
      };
    });
    const ws = XLSX.utils.json_to_sheet(sheetRows);
    XLSX.utils.book_append_sheet(wb, ws, 'BangDiem');
  } else {
    const sheetRows = examAttempts.map((a, idx) => ({
      [col.stt]: idx + 1,
      [col.studentId]: a.studentCode,
      [col.fullName]: a.studentName,
      Email: a.studentEmail,
      [col.className]: a.className,
      [col.autoScore]: a.autoScore,
      [col.essayScore]: a.essayScore,
      [col.rawScore]: `${a.totalScore}/${a.maxTotalScore}`,
      [col.score10]: Number(a.scale10Score.toFixed(2)),
      [col.leaves]: a.leaveCount,
      [col.awaySec]: a.totalAwaySeconds,
      [col.integrity]: a.integrityScore,
      [col.aiFlag]: a.aiFlag ? `${col.yes} (${a.aiFlagReason ?? ''})` : col.no,
      [col.status]: a.status,
    }));
    const ws = XLSX.utils.json_to_sheet(sheetRows);
    XLSX.utils.book_append_sheet(wb, ws, 'BangDiem');
  }

  if (chapterStats.length > 0) {
    const chCol = {
      chapter: tx({ vi: 'Chương / Chuyên đề', en: 'Chapter / Topic', zh: '章节 / 主题' }),
      graded: tx({ vi: 'Số lượt chấm', en: 'Graded Items', zh: '评分数' }),
      earned: tx({ vi: 'Điểm đạt', en: 'Points Earned', zh: '实得分' }),
      max: tx({ vi: 'Điểm tối đa', en: 'Max Points', zh: '满分' }),
      pct: tx({ vi: 'Tỷ lệ đúng (%)', en: 'Accuracy (%)', zh: '正确率 (%)' }),
    };
    const chRows = chapterStats.map((st) => ({
      [chCol.chapter]: st.chapterCategory,
      [chCol.graded]: st.totalGradedQuestions,
      [chCol.earned]: st.earnedPoints,
      [chCol.max]: st.maxPoints,
      [chCol.pct]: st.masteryPercent,
    }));
    const wsCh = XLSX.utils.json_to_sheet(chRows);
    XLSX.utils.book_append_sheet(wb, wsCh, 'ThongKeChuong');
  }

  const gradedAttempts = examAttempts.filter((a) => a.assignedQuestions.length > 0);
  if (gradedAttempts.length > 0) {
    const qMap = new Map(questions.map((q) => [q.id, q]));
    const uniqueQIds: string[] = [];
    const seenQ = new Set<string>();
    for (const a of gradedAttempts) {
      for (const snap of a.assignedQuestions) {
        if (!seenQ.has(snap.questionId)) {
          seenQ.add(snap.questionId);
          uniqueQIds.push(snap.questionId);
        }
      }
    }

    const rightCountLabel = tx({ vi: 'Số câu đúng', en: 'Correct Count', zh: '答对题数' });
    const wrongCountLabel = tx({ vi: 'Số câu sai / chưa đạt', en: 'Incorrect / Partial', zh: '错误/未达标题数' });
    const qPrefix = tx({ vi: 'Câu', en: 'Q', zh: '第' });
    const qSuffix = tx({ vi: '', en: '', zh: '题' });
    const correctLabel = tx({ vi: 'Đúng', en: 'Correct', zh: '正确' });

    const matrixRows = gradedAttempts.map((a) => {
      let rightCount = 0;
      let wrongCount = 0;
      for (const snap of a.assignedQuestions) {
        const ans = a.answers[snap.questionId];
        const earned = ans?.earnedPoints ?? 0;
        const maxP = ans?.maxPoints ?? snap.maxPoints;
        if (maxP > 0 && earned >= maxP - 1e-6) {
          rightCount += 1;
        } else {
          wrongCount += 1;
        }
      }
      const row: Record<string, string | number> = {
        [col.studentId]: a.studentCode,
        [col.fullName]: a.studentName,
        [col.score10]: Number(a.scale10Score.toFixed(2)),
        [rightCountLabel]: rightCount,
        [wrongCountLabel]: wrongCount,
      };
      const snapIds = new Set(a.assignedQuestions.map((s) => s.questionId));
      uniqueQIds.forEach((qid, idx) => {
        const colKey = `${qPrefix} ${idx + 1}${qSuffix}`;
        if (!snapIds.has(qid)) {
          row[colKey] = '—';
          return;
        }
        const ans = a.answers[qid];
        const earned = ans?.earnedPoints ?? 0;
        const maxP = ans?.maxPoints ?? 1;
        const isFullCorrect = maxP > 0 && earned >= maxP - 1e-6;
        row[colKey] = isFullCorrect
          ? correctLabel
          : `${formatStudentAnswerForReport(ans, qMap.get(qid))} (${earned}/${maxP})`;
      });
      return row;
    });
    const wsMatrix = XLSX.utils.json_to_sheet(matrixRows);
    XLSX.utils.book_append_sheet(wb, wsMatrix, 'MaTranDungSai');

    const detCol = {
      qNum: tx({ vi: 'Câu số', en: 'Question #', zh: '题号' }),
      chapter: tx({ vi: 'Chương', en: 'Chapter', zh: '章节' }),
      qContent: tx({ vi: 'Nội dung câu hỏi', en: 'Question Content', zh: '题目内容' }),
      result: tx({ vi: 'Kết quả / Bài làm sinh viên', en: 'Result / Student Answer', zh: '结果 / 学生作答' }),
      earned: tx({ vi: 'Điểm đạt', en: 'Points Earned', zh: '实得分' }),
      max: tx({ vi: 'Điểm tối đa', en: 'Max Points', zh: '满分' }),
      feedback: tx({ vi: 'Nhận xét chấm', en: 'Grading Feedback', zh: '评分评语' }),
    };

    const detailRows: Array<Record<string, string | number>> = [];
    for (const a of gradedAttempts) {
      a.assignedQuestions.forEach((snap, idx) => {
        const ans = a.answers[snap.questionId];
        const earned = ans?.earnedPoints ?? 0;
        const maxP = ans?.maxPoints ?? snap.maxPoints;
        const qObj = qMap.get(snap.questionId);
        const isFullCorrect = maxP > 0 && earned >= maxP - 1e-6;
        const resultLabel = isFullCorrect
          ? correctLabel
          : formatStudentAnswerForReport(ans, qObj);
        detailRows.push({
          [col.studentId]: a.studentCode,
          [col.fullName]: a.studentName,
          [col.className]: a.className,
          [detCol.qNum]: `${qPrefix} ${idx + 1}${qSuffix}`,
          [detCol.chapter]: snap.chapterCategory,
          [detCol.qContent]: qObj?.content || snap.renderedContent,
          [detCol.result]: resultLabel,
          [detCol.earned]: earned,
          [detCol.max]: maxP,
          [detCol.feedback]: ans?.gradingFeedback ?? '',
        });
      });
    }
    const wsDetail = XLSX.utils.json_to_sheet(detailRows);
    XLSX.utils.book_append_sheet(wb, wsDetail, 'ChiTietTungCau');
  }

  XLSX.writeFile(wb, `VNE_BangDiem_${exam.roomPin}.xlsx`);
}
