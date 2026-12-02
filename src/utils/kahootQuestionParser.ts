import type { GameQuestionSnapshot } from '../types/game.ts';
import { buildGameQuestionsSnapshot } from './gameSnapshotBuilder.ts';

export const KAHOOT_EXCEL_HEADERS = [
  'Loại câu (1_DAP_AN / NHIEU_DAP_AN / DUNG_SAI / DIEN_TU / SO)',
  'Nội dung câu hỏi *',
  'Đáp án A',
  'Đáp án B',
  'Đáp án C',
  'Đáp án D',
  'Đáp án đúng * (VD: A | A,C | DUNG | 12.5 | cân bằng)',
  'Thời gian (giây)',
  'Nhân đôi điểm (x2)',
  'Giải thích đáp án (hiện sau khi hết giờ)',
] as const;

function makeId(prefix: string, idx: number): string {
  return `${prefix}_${Date.now().toString(36)}_${idx}_${Math.random().toString(36).slice(2, 5)}`;
}

function stripAccentsUpper(s: string): string {
  return s
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .replace(/đ/g, 'd')
    .replace(/Đ/g, 'D')
    .trim()
    .toUpperCase();
}

function parseTrueFalseToken(raw: string): boolean | null {
  const t = stripAccentsUpper(raw);
  if (['DUNG', 'TRUE', 'T', 'D', 'CO', 'YES', '1'].includes(t)) return true;
  if (['SAI', 'FALSE', 'F', 'S', 'KHONG', 'NO', '0'].includes(t)) return false;
  return null;
}

/**
 * Parses either:
 * 1) Tab-separated rows copied straight from Excel/Google Sheets
 * 2) Free-form Word / ChatGPT / PDF blocks:
 *    Câu 1: Nội dung...
 *    *A. Phương án đúng
 *    B. Phương án B
 *    C. Phương án C
 *    D. Phương án D
 *    Đáp án: A
 *    Giải thích: ...
 */
export function parseKahootSmartText(
  rawInput: string,
  defaultTimeSec = 20,
): { questions: GameQuestionSnapshot[]; warnings: string[] } {
  const trimmed = rawInput.replace(/\r\n/g, '\n').trim();
  if (!trimmed) return { questions: [], warnings: ['Chưa có nội dung văn bản để phân tích.'] };

  // Detect TSV pasted from Excel (at least 2 tab-separated columns on non-empty lines)
  const nonEmptyLines = trimmed.split('\n').filter((l) => l.trim().length > 0);
  const tabLines = nonEmptyLines.filter((l) => l.split('\t').length >= 3);
  if (tabLines.length >= Math.max(1, Math.ceil(nonEmptyLines.length * 0.6))) {
    const rows = nonEmptyLines.map((l) => l.split('\t').map((c) => c.trim()));
    return parseKahootTabularRows(rows, defaultTimeSec);
  }

  const warnings: string[] = [];
  const questions: GameQuestionSnapshot[] = [];

  // Split into question blocks by blank lines OR "Câu X:" / "Question X:" / "1." headers
  const lines = trimmed.split('\n');
  const blocks: string[][] = [];
  let currentBlock: string[] = [];

  const isQuestionHeader = (line: string): boolean =>
    /^(?:câu\s*\d+|question\s*\d+|q\d+|\d+\s*[.)/:-])\s+/i.test(line.trim());

  for (const rawLine of lines) {
    const line = rawLine.trim();
    if (!line) {
      if (currentBlock.length > 0) {
        blocks.push(currentBlock);
        currentBlock = [];
      }
      continue;
    }
    if (
      isQuestionHeader(line) &&
      currentBlock.length >= 2 &&
      currentBlock.some((l) => /^[*+]?\s*[A-Fa-f][.):\-\s]|^(?:đáp án|answer|ans)\s*[:=]/i.test(l))
    ) {
      blocks.push(currentBlock);
      currentBlock = [line];
    } else {
      currentBlock.push(line);
    }
  }
  if (currentBlock.length > 0) {
    blocks.push(currentBlock);
  }

  blocks.forEach((bLines, bIdx) => {
    const qParts: string[] = [];
    const parsedOptions: Array<{ letter: string; id: string; text: string; starred: boolean }> = [];
    let answerLine = '';
    let explanation = '';
    let timeSec = defaultTimeSec;
    let isDouble = false;

    for (const line of bLines) {
      const explainMatch = line.match(/^(?:giải thích|giai thich|explanation|lời giải)\s*[:=-]\s*(.+)$/i);
      if (explainMatch) {
        explanation = explainMatch[1].trim();
        continue;
      }

      const timeMatch = line.match(/^(?:thời gian|time)\s*[:=-]\s*(\d+)\s*s?/i);
      if (timeMatch) {
        timeSec = Math.max(5, Math.min(180, Number(timeMatch[1]) || defaultTimeSec));
        continue;
      }

      const ansMatch = line.match(/^(?:đáp án(?:\s*đúng)?|dap an|answer|ans|key)\s*[:=-]\s*(.+)$/i);
      if (ansMatch) {
        answerLine = ansMatch[1].trim();
        continue;
      }

      const optMatch = line.match(/^(\*|\+|\[x\])?\s*([A-Fa-f])\s*[.):\-\]]\s*(.+)$/);
      if (optMatch) {
        const starred = Boolean(optMatch[1]);
        const letter = optMatch[2].toUpperCase();
        const optText = optMatch[3].replace(/\s*(\(đúng\)|\[đúng\]|\*)$/i, (_, m) => {
          if (m) return '';
          return '';
        }).trim();
        const trailingRight = /\(đúng\)|\[đúng\]|\*$/i.test(optMatch[3].trim());
        parsedOptions.push({
          letter,
          id: `opt_${parsedOptions.length + 1}`,
          text: optText,
          starred: starred || trailingRight,
        });
        continue;
      }

      qParts.push(line);
    }

    let content = qParts
      .join('\n')
      .replace(/^(?:câu(?:\s*hỏi)?\s*\d+|question\s*\d+|q\d+|\d+)\s*[.):\-\s]+/i, '')
      .trim();

    if (!content) return;
    if (/\[x2\]|\(x2\)/i.test(content)) {
      isDouble = true;
      content = content.replace(/\s*(?:\[x2\]|\(x2\))\s*/gi, ' ').trim();
    }

    const qId = makeId('kq', bIdx + 1);

    if (parsedOptions.length >= 2) {
      const correctOptionIds: string[] = parsedOptions
        .filter((o) => o.starred)
        .map((o) => o.id);

      if (answerLine) {
        const letters = answerLine
          .toUpperCase()
          .split(/[\s,;|/]+/)
          .map((t) => t.replace(/[^A-F]/g, ''))
          .filter(Boolean);
        for (const l of letters) {
          const matched = parsedOptions.find((o) => o.letter === l);
          if (matched && !correctOptionIds.includes(matched.id)) {
            correctOptionIds.push(matched.id);
          }
        }
      }

      if (correctOptionIds.length === 0) {
        correctOptionIds.push(parsedOptions[0].id);
        warnings.push(`Câu #${bIdx + 1} chưa đánh dấu đáp án đúng (*A hoặc Đáp án: A), tạm chọn A.`);
      }

      questions.push({
        id: qId,
        sourceQuestionId: qId,
        type: correctOptionIds.length > 1 ? 'MULTI_CHOICE' : 'SINGLE_CHOICE',
        content,
        timeLimitSec: timeSec,
        isDoublePoints: isDouble,
        explanation: explanation || undefined,
        options: parsedOptions.slice(0, 6).map((o) => ({ id: o.id, text: o.text })),
        correctOptionIds,
      });
      return;
    }

    // No A/B/C/D options: check True/False, Numerical, or Fill-in-Blank / Short Answer
    const tfVal = answerLine ? parseTrueFalseToken(answerLine) : null;
    if (tfVal !== null) {
      questions.push({
        id: qId,
        sourceQuestionId: qId,
        type: 'TRUE_FALSE',
        content,
        timeLimitSec: Math.min(timeSec, 20),
        isDoublePoints: isDouble,
        explanation: explanation || undefined,
        trueFalseItems: [{ id: 'tf_1', statement: content, answer: tfVal }],
      });
      return;
    }

    const cleanNum = answerLine.replace(',', '.').trim();
    if (cleanNum !== '' && /^-?\d+(\.\d+)?$/.test(cleanNum) && !/_{3,}/.test(content)) {
      questions.push({
        id: qId,
        sourceQuestionId: qId,
        type: 'NUMERICAL',
        content,
        timeLimitSec: Math.max(timeSec, 30),
        isDoublePoints: isDouble,
        explanation: explanation || undefined,
        expectedValue: Number(cleanNum),
        tolerance: 0.01,
        numericalUnit: '',
      });
      return;
    }

    if (answerLine) {
      const accepted = answerLine
        .split(/[|;/]+/)
        .map((s) => s.trim())
        .filter(Boolean);
      questions.push({
        id: qId,
        sourceQuestionId: qId,
        type: 'FILL_IN_BLANK',
        content,
        timeLimitSec: Math.max(timeSec, 25),
        isDoublePoints: isDouble,
        explanation: explanation || undefined,
        acceptedAnswers: accepted,
        sampleAnswer: accepted[0] ?? answerLine,
      });
      return;
    }

    warnings.push(`Bỏ qua đoạn #${bIdx + 1} ("${content.slice(0, 40)}...") vì thiếu các lựa chọn A/B/C/D hoặc dòng "Đáp án: ...".`);
  });

  return { questions, warnings };
}

function parseKahootTabularRows(
  rows: string[][],
  defaultTimeSec = 20,
): { questions: GameQuestionSnapshot[]; warnings: string[] } {
  const warnings: string[] = [];
  const questions: GameQuestionSnapshot[] = [];
  if (rows.length === 0) return { questions, warnings };

  const firstRowJoined = stripAccentsUpper(rows[0].join(' '));
  const hasHeader =
    firstRowJoined.includes('NOI DUNG') ||
    firstRowJoined.includes('LOAI CAU') ||
    firstRowJoined.includes('DAP AN A') ||
    firstRowJoined.includes('QUESTION');

  const dataRows = hasHeader ? rows.slice(1) : rows;

  dataRows.forEach((cols, idx) => {
    const nonEmpty = cols.filter((c) => c.trim() !== '');
    if (nonEmpty.length < 2) return;

    // Detect if col[0] is Question Type token or directly Question Content
    const c0Norm = stripAccentsUpper(cols[0] ?? '').replace(/[\s-]+/g, '_');
    const knownTypeTokens = [
      '1_DAP_AN',
      'SINGLE_CHOICE',
      'TRAC_NGHIEM_1',
      'TRAC_NGHIEM',
      'MCQ',
      'NHIEU_DAP_AN',
      'MULTI_CHOICE',
      'TRAC_NGHIEM_NHIEU',
      'DUNG_SAI',
      'TRUE_FALSE',
      'TF',
      'DIEN_TU',
      'FILL_IN_BLANK',
      'TU_LUAN_NGAN',
      'SHORT_ANSWER',
      'SO',
      'NUMERICAL',
      'TINH_TOAN',
    ];
    const hasTypeCol = knownTypeTokens.includes(c0Norm);
    const offset = hasTypeCol ? 1 : 0;

    const rawType = hasTypeCol ? c0Norm : 'AUTO';
    const content = (cols[offset] ?? '').trim();
    if (!content) return;

    const optTexts = [
      cols[offset + 1] ?? '',
      cols[offset + 2] ?? '',
      cols[offset + 3] ?? '',
      cols[offset + 4] ?? '',
    ]
      .map((s) => s.trim())
      .filter(Boolean);

    const rawAns = (cols[offset + 5] ?? '').trim();
    const rawTime = Number((cols[offset + 6] ?? '').trim());
    const timeLimitSec =
      Number.isFinite(rawTime) && rawTime >= 5 ? Math.min(180, rawTime) : defaultTimeSec;
    const rawDouble = stripAccentsUpper(cols[offset + 7] ?? '');
    const isDoublePoints = ['X2', '2', 'CO', 'YES', 'TRUE', '1'].includes(rawDouble);
    const explanation = (cols[offset + 8] ?? '').trim();
    const qId = makeId('kxl', idx + 1);

    if (rawType === 'DUNG_SAI' || rawType === 'TRUE_FALSE' || rawType === 'TF') {
      const tf = parseTrueFalseToken(rawAns || optTexts[0] || 'DUNG') ?? true;
      questions.push({
        id: qId,
        sourceQuestionId: qId,
        type: 'TRUE_FALSE',
        content,
        timeLimitSec,
        isDoublePoints,
        explanation: explanation || undefined,
        trueFalseItems: [{ id: 'tf_1', statement: content, answer: tf }],
      });
      return;
    }

    if (rawType === 'SO' || rawType === 'NUMERICAL' || rawType === 'TINH_TOAN') {
      const numVal = Number((rawAns || optTexts[0] || '0').replace(',', '.'));
      questions.push({
        id: qId,
        sourceQuestionId: qId,
        type: 'NUMERICAL',
        content,
        timeLimitSec: Math.max(timeLimitSec, 25),
        isDoublePoints,
        explanation: explanation || undefined,
        expectedValue: Number.isFinite(numVal) ? numVal : 0,
        tolerance: 0.01,
        numericalUnit: optTexts[0] && rawAns ? optTexts[0] : '',
      });
      return;
    }

    if (
      rawType === 'DIEN_TU' ||
      rawType === 'FILL_IN_BLANK' ||
      rawType === 'TU_LUAN_NGAN' ||
      rawType === 'SHORT_ANSWER' ||
      (rawType === 'AUTO' && optTexts.length < 2 && rawAns !== '')
    ) {
      const ansSource = rawAns || optTexts[0] || '';
      if (!ansSource) {
        warnings.push(`Dòng #${idx + 1} thiếu đáp án đúng.`);
        return;
      }
      const accepted = ansSource
        .split(/[|;/]+/)
        .map((s) => s.trim())
        .filter(Boolean);
      questions.push({
        id: qId,
        sourceQuestionId: qId,
        type: 'FILL_IN_BLANK',
        content,
        timeLimitSec: Math.max(timeLimitSec, 20),
        isDoublePoints,
        explanation: explanation || undefined,
        acceptedAnswers: accepted,
        sampleAnswer: accepted[0] ?? ansSource,
      });
      return;
    }

    if (optTexts.length < 2) {
      warnings.push(`Dòng #${idx + 1} ("${content.slice(0, 35)}...") cần ít nhất 2 phương án trả lời.`);
      return;
    }

    const options = optTexts.map((t, oi) => ({ id: `opt_${oi + 1}`, text: t }));
    const letters = ['A', 'B', 'C', 'D', 'E', 'F'];
    const correctOptionIds: string[] = [];

    const ansTokens = rawAns
      .split(/[,;|/\s]+/)
      .map((s) => s.trim().toUpperCase())
      .filter(Boolean);
    for (const tk of ansTokens) {
      const li = letters.indexOf(tk);
      if (li >= 0 && options[li] && !correctOptionIds.includes(options[li].id)) {
        correctOptionIds.push(options[li].id);
      }
    }
    if (correctOptionIds.length === 0 && rawAns) {
      const byText = options.find((o) => o.text.toLowerCase() === rawAns.toLowerCase());
      if (byText) correctOptionIds.push(byText.id);
    }
    if (correctOptionIds.length === 0) {
      correctOptionIds.push(options[0].id);
      warnings.push(`Dòng #${idx + 1} chưa rõ đáp án đúng, tạm chọn A.`);
    }

    const isMulti =
      rawType === 'NHIEU_DAP_AN' ||
      rawType === 'MULTI_CHOICE' ||
      rawType === 'TRAC_NGHIEM_NHIEU' ||
      correctOptionIds.length > 1;

    questions.push({
      id: qId,
      sourceQuestionId: qId,
      type: isMulti ? 'MULTI_CHOICE' : 'SINGLE_CHOICE',
      content,
      timeLimitSec,
      isDoublePoints,
      explanation: explanation || undefined,
      options,
      correctOptionIds,
    });
  });

  return { questions, warnings };
}

export async function downloadKahootExcelTemplate(): Promise<void> {
  const XLSX = await import('xlsx');
  const sampleRows = [
    [...KAHOOT_EXCEL_HEADERS],
    [
      '1_DAP_AN',
      'Khi giá hàng hóa X tăng lên, lượng cầu hàng hóa X sẽ thay đổi như thế nào (các yếu tố khác không đổi)?',
      'Lượng cầu giảm dọc theo đường cầu',
      'Đường cầu dịch chuyển sang trái',
      'Lượng cầu tăng lên',
      'Đường cung dịch chuyển sang phải',
      'A',
      20,
      '',
      'Theo quy luật cầu, biến động giá của chính hàng hóa đó gây ra sự vận động dọc đường cầu.',
    ],
    [
      'NHIEU_DAP_AN',
      'Những yếu tố nào sau đây làm dịch chuyển đường cầu hàng hóa thông thường sang phải?',
      'Thu nhập của người tiêu dùng tăng',
      'Giá hàng hóa thay thế tăng',
      'Giá chính hàng hóa đó giảm',
      'Thị hiếu người tiêu dùng ưa chuộng hơn',
      'A,B,D',
      25,
      '',
      'Giá của chính hàng hóa đó chỉ gây trượt dọc đường cầu, không làm dịch chuyển đường cầu.',
    ],
    [
      'DUNG_SAI',
      'Trong thị trường cạnh tranh hoàn hảo, doanh nghiệp là người chấp nhận giá (Price Taker).',
      '',
      '',
      '',
      '',
      'DUNG',
      15,
      '',
      'Do có vô số người mua và người bán nhỏ lẻ với sản phẩm đồng nhất.',
    ],
    [
      'DIEN_TU',
      'Trạng thái mà tại đó lượng cung bằng đúng lượng cầu được gọi là điểm ___ thị trường.',
      '',
      '',
      '',
      '',
      'cân bằng | can bang',
      25,
      '',
      'Tại mức giá cân bằng (Pe), lượng cung bằng lượng cầu (Qs = Qd).',
    ],
    [
      'SO',
      'Cho hàm cầu Qd = 100 - 2P và hàm cung Qs = 20 + 2P. Mức giá cân bằng P* bằng bao nhiêu?',
      'nghìn đồng',
      '',
      '',
      '',
      '20',
      35,
      'x2',
      '100 - 2P = 20 + 2P => 4P = 80 => P* = 20.',
    ],
  ];

  const ws = XLSX.utils.aoa_to_sheet(sampleRows);
  ws['!cols'] = [
    { wch: 18 },
    { wch: 48 },
    { wch: 26 },
    { wch: 26 },
    { wch: 26 },
    { wch: 26 },
    { wch: 22 },
    { wch: 14 },
    { wch: 14 },
    { wch: 40 },
  ];
  const wb = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(wb, ws, 'KAHOOT_QUIZ');
  XLSX.writeFile(wb, 'Mau_Cau_Hoi_Kahoot_VNEconomics.xlsx');
}

export async function exportKahootDeckToExcel(
  title: string,
  questions: GameQuestionSnapshot[],
): Promise<void> {
  const XLSX = await import('xlsx');
  const letters = ['A', 'B', 'C', 'D', 'E', 'F'];
  const rows: unknown[][] = [[...KAHOOT_EXCEL_HEADERS]];

  for (const q of questions) {
    if (q.type === 'SINGLE_CHOICE' || q.type === 'MULTI_CHOICE') {
      const opts = q.options ?? [];
      const ansLetters = (q.correctOptionIds ?? [])
        .map((cid) => {
          const idx = opts.findIndex((o) => o.id === cid);
          return idx >= 0 ? letters[idx] : '';
        })
        .filter(Boolean)
        .join(',');
      rows.push([
        q.type === 'MULTI_CHOICE' ? 'NHIEU_DAP_AN' : '1_DAP_AN',
        q.content,
        opts[0]?.text ?? '',
        opts[1]?.text ?? '',
        opts[2]?.text ?? '',
        opts[3]?.text ?? '',
        ansLetters || 'A',
        q.timeLimitSec,
        q.isDoublePoints ? 'x2' : '',
        q.explanation ?? '',
      ]);
    } else if (q.type === 'TRUE_FALSE') {
      const firstAns = q.trueFalseItems?.[0]?.answer ?? true;
      rows.push([
        'DUNG_SAI',
        q.content,
        '',
        '',
        '',
        '',
        firstAns ? 'DUNG' : 'SAI',
        q.timeLimitSec,
        q.isDoublePoints ? 'x2' : '',
        q.explanation ?? '',
      ]);
    } else if (q.type === 'NUMERICAL') {
      rows.push([
        'SO',
        q.content,
        q.numericalUnit ?? '',
        '',
        '',
        '',
        String(q.expectedValue ?? 0),
        q.timeLimitSec,
        q.isDoublePoints ? 'x2' : '',
        q.explanation ?? '',
      ]);
    } else {
      const accepted = (q.acceptedAnswers ?? []).join(' | ') || q.sampleAnswer || '';
      rows.push([
        'DIEN_TU',
        q.content,
        '',
        '',
        '',
        '',
        accepted,
        q.timeLimitSec,
        q.isDoublePoints ? 'x2' : '',
        q.explanation ?? '',
      ]);
    }
  }

  const ws = XLSX.utils.aoa_to_sheet(rows);
  const wb = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(wb, ws, 'KAHOOT_QUIZ');
  const safeName = title.replace(/[^a-zA-Z0-9_\u00C0-\u024F\u1E00-\u1EFF -]/g, '').trim() || 'Kahoot_Deck';
  XLSX.writeFile(wb, `${safeName}.xlsx`);
}

export async function parseKahootExcelFile(
  file: File,
  defaultTimeSec = 20,
): Promise<{ questions: GameQuestionSnapshot[]; warnings: string[] }> {
  const XLSX = await import('xlsx');
  const buf = await file.arrayBuffer();
  const wb = XLSX.read(buf, { type: 'array' });

  // If the workbook uses the VNEconomics 14-column Question Bank sheet, support it seamlessly too!
  if (wb.SheetNames.includes('CAU_HOI_NHAP')) {
    const { parseExcelFileToQuestions } = await import('./excelQuestionBank.ts');
    const bankRows = await parseExcelFileToQuestions(file, 'kahoot_import');
    const validQs = bankRows
      .filter((r) => r.status === 'VALID' && r.question)
      .map((r) => r.question!);
    if (validQs.length > 0) {
      return {
        questions: buildGameQuestionsSnapshot(validQs, {
          flattenTrueFalse: true,
          defaultTimeSec,
          doubleFinalQuestion: false,
        }),
        warnings: bankRows
          .filter((r) => r.status === 'ERROR')
          .map((r) => `Dòng ${r.rowNumber}: ${r.errors.join('; ')}`),
      };
    }
  }

  const sheetName = wb.SheetNames[0];
  if (!sheetName) {
    return { questions: [], warnings: ['File Excel không có trang tính nào.'] };
  }
  const sheet = wb.Sheets[sheetName];
  const rawRows = XLSX.utils.sheet_to_json<unknown[]>(sheet, { header: 1, defval: '' });
  const strRows = rawRows.map((r) =>
    Array.isArray(r) ? r.map((cell) => String(cell ?? '').trim()) : [],
  );
  return parseKahootTabularRows(strRows, defaultTimeSec);
}
