import type { GameQuestionSnapshot } from '../types/game.ts';
import { buildGameQuestionsSnapshot } from './gameSnapshotBuilder.ts';
import { tx } from '../i18n/i18nService.ts';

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
  if (!trimmed) {
    return {
      questions: [],
      warnings: [
        tx({
          vi: 'Chưa có nội dung văn bản để phân tích.',
          en: 'No text content provided to parse.',
          zh: '暂无可解析的文本内容。',
        }),
      ],
    };
  }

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
        warnings.push(
          tx({
            vi: `Câu #${bIdx + 1} chưa đánh dấu đáp án đúng (*A hoặc Đáp án: A), tạm chọn A.`,
            en: `Question #${bIdx + 1} has no marked correct option (*A or Answer: A); defaulted to A.`,
            zh: `第 ${bIdx + 1} 题未标记正确答案（*A 或 答案: A），已暂选 A。`,
          }),
        );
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

    warnings.push(
      tx({
        vi: `Bỏ qua đoạn #${bIdx + 1} ("${content.slice(0, 40)}...") vì thiếu các lựa chọn A/B/C/D hoặc dòng "Đáp án: ...".`,
        en: `Skipped block #${bIdx + 1} ("${content.slice(0, 40)}...") because A/B/C/D options or "Answer: ..." line was missing.`,
        zh: `已跳过第 ${bIdx + 1} 段（"${content.slice(0, 40)}..."），缺少 A/B/C/D 选项或“答案：...”行。`,
      }),
    );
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
        warnings.push(
          tx({
            vi: `Dòng #${idx + 1} thiếu đáp án đúng.`,
            en: `Row #${idx + 1} is missing the correct answer.`,
            zh: `第 ${idx + 1} 行缺少正确答案。`,
          }),
        );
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
      warnings.push(
        tx({
          vi: `Dòng #${idx + 1} ("${content.slice(0, 35)}...") cần ít nhất 2 phương án trả lời.`,
          en: `Row #${idx + 1} ("${content.slice(0, 35)}...") requires at least 2 answer options.`,
          zh: `第 ${idx + 1} 行（"${content.slice(0, 35)}..."）至少需要 2 个选项。`,
        }),
      );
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
      warnings.push(
        tx({
          vi: `Dòng #${idx + 1} chưa rõ đáp án đúng, tạm chọn A.`,
          en: `Row #${idx + 1} has unclear correct answer; defaulted to A.`,
          zh: `第 ${idx + 1} 行未明确正确答案，已暂选 A。`,
        }),
      );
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
  const localizedHeaders = [
    tx({
      vi: 'Loại câu (1_DAP_AN / NHIEU_DAP_AN / DUNG_SAI / DIEN_TU / SO)',
      en: 'Type (SINGLE / MULTI / TRUE_FALSE / BLANK / NUMBER)',
      zh: '题型（单选 / 多选 / 判断 / 填空 / 数值）',
    }),
    tx({ vi: 'Nội dung câu hỏi *', en: 'Question Content *', zh: '题目内容 *' }),
    tx({ vi: 'Đáp án A', en: 'Option A', zh: '选项 A' }),
    tx({ vi: 'Đáp án B', en: 'Option B', zh: '选项 B' }),
    tx({ vi: 'Đáp án C', en: 'Option C', zh: '选项 C' }),
    tx({ vi: 'Đáp án D', en: 'Option D', zh: '选项 D' }),
    tx({
      vi: 'Đáp án đúng * (VD: A | A,C | DUNG | 12.5 | cân bằng)',
      en: 'Correct Answer * (e.g., A | A,C | TRUE | 12.5 | equilibrium)',
      zh: '正确答案 *（如：A | A,C | TRUE | 12.5 | 均衡）',
    }),
    tx({ vi: 'Thời gian (giây)', en: 'Time Limit (sec)', zh: '时长（秒）' }),
    tx({ vi: 'Nhân đôi điểm (x2)', en: 'Double Points (x2)', zh: '双倍积分 (x2)' }),
    tx({
      vi: 'Giải thích đáp án (hiện sau khi hết giờ)',
      en: 'Explanation (shown after timer)',
      zh: '答案解析（倒计时结束后显示）',
    }),
  ];
  const sampleRows = [
    localizedHeaders,
    [
      '1_DAP_AN',
      tx({
        vi: 'Khi giá hàng hóa X tăng lên, lượng cầu hàng hóa X sẽ thay đổi như thế nào (các yếu tố khác không đổi)?',
        en: 'When the price of good X increases (ceteris paribus), what happens to the quantity demanded of good X?',
        zh: '在其他条件不变的情况下，当商品 X 的价格上升时，商品 X 的需求量如何变化？',
      }),
      tx({
        vi: 'Lượng cầu giảm dọc theo đường cầu',
        en: 'Quantity demanded decreases along the demand curve',
        zh: '沿需求曲线需求量减少',
      }),
      tx({
        vi: 'Đường cầu dịch chuyển sang trái',
        en: 'The demand curve shifts to the left',
        zh: '需求曲线向左移动',
      }),
      tx({
        vi: 'Lượng cầu tăng lên',
        en: 'Quantity demanded increases',
        zh: '需求量增加',
      }),
      tx({
        vi: 'Đường cung dịch chuyển sang phải',
        en: 'The supply curve shifts to the right',
        zh: '供给曲线向右移动',
      }),
      'A',
      20,
      '',
      tx({
        vi: 'Theo quy luật cầu, biến động giá của chính hàng hóa đó gây ra sự vận động dọc đường cầu.',
        en: 'By the law of demand, a change in a good’s own price causes movement along the demand curve.',
        zh: '根据需求定理，商品自身价格变动引起沿需求曲线的移动。',
      }),
    ],
    [
      'NHIEU_DAP_AN',
      tx({
        vi: 'Những yếu tố nào sau đây làm dịch chuyển đường cầu hàng hóa thông thường sang phải?',
        en: 'Which factors shift the demand curve for a normal good to the right?',
        zh: '以下哪些因素会使正常商品的需求曲线向右移动？',
      }),
      tx({
        vi: 'Thu nhập của người tiêu dùng tăng',
        en: 'Consumer income increases',
        zh: '消费者收入增加',
      }),
      tx({
        vi: 'Giá hàng hóa thay thế tăng',
        en: 'Price of a substitute good increases',
        zh: '替代品价格上升',
      }),
      tx({
        vi: 'Giá chính hàng hóa đó giảm',
        en: 'Own price of the good decreases',
        zh: '该商品自身价格下降',
      }),
      tx({
        vi: 'Thị hiếu người tiêu dùng ưa chuộng hơn',
        en: 'Consumer preferences shift favorably',
        zh: '消费者偏好增强',
      }),
      'A,B,D',
      25,
      '',
      tx({
        vi: 'Giá của chính hàng hóa đó chỉ gây trượt dọc đường cầu, không làm dịch chuyển đường cầu.',
        en: 'A change in the good’s own price only causes movement along the curve, not a shift.',
        zh: '商品自身价格变动仅导致沿曲线移动，而不会使需求曲线平移。',
      }),
    ],
    [
      'DUNG_SAI',
      tx({
        vi: 'Trong thị trường cạnh tranh hoàn hảo, doanh nghiệp là người chấp nhận giá (Price Taker).',
        en: 'In a perfectly competitive market, firms are price takers.',
        zh: '在完全竞争市场中，企业是价格接受者 (Price Taker)。',
      }),
      '',
      '',
      '',
      '',
      'DUNG',
      15,
      '',
      tx({
        vi: 'Do có vô số người mua và người bán nhỏ lẻ với sản phẩm đồng nhất.',
        en: 'Because there are many small buyers and sellers offering identical products.',
        zh: '因为市场中有大量小买方与小卖方且产品同质。',
      }),
    ],
    [
      'DIEN_TU',
      tx({
        vi: 'Trạng thái mà tại đó lượng cung bằng đúng lượng cầu được gọi là điểm ___ thị trường.',
        en: 'The market state where quantity supplied equals quantity demanded is called ___ .',
        zh: '供给量恰好等于需求量的市场状态称为市场 ___ 。',
      }),
      '',
      '',
      '',
      '',
      tx({
        vi: 'cân bằng | can bang',
        en: 'equilibrium | market equilibrium',
        zh: '均衡 | 市场均衡',
      }),
      25,
      '',
      tx({
        vi: 'Tại mức giá cân bằng (Pe), lượng cung bằng lượng cầu (Qs = Qd).',
        en: 'At the equilibrium price (Pe), quantity supplied equals quantity demanded (Qs = Qd).',
        zh: '在均衡价格 (Pe) 处，供给量等于需求量 (Qs = Qd)。',
      }),
    ],
    [
      'SO',
      tx({
        vi: 'Cho hàm cầu Qd = 100 - 2P và hàm cung Qs = 20 + 2P. Mức giá cân bằng P* bằng bao nhiêu?',
        en: 'Given Qd = 100 - 2P and Qs = 20 + 2P, what is the equilibrium price P*?',
        zh: '已知需求函数 Qd = 100 - 2P 和供给函数 Qs = 20 + 2P，均衡价格 P* 是多少？',
      }),
      tx({ vi: 'nghìn đồng', en: 'USD', zh: '元' }),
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
          .map((r) =>
            tx({
              vi: `Dòng ${r.rowNumber}: ${r.errors.join('; ')}`,
              en: `Row ${r.rowNumber}: ${r.errors.join('; ')}`,
              zh: `第 ${r.rowNumber} 行：${r.errors.join('；')}`,
            }),
          ),
      };
    }
  }

  const sheetName = wb.SheetNames[0];
  if (!sheetName) {
    return {
      questions: [],
      warnings: [
        tx({
          vi: 'File Excel không có trang tính nào.',
          en: 'Excel file contains no worksheets.',
          zh: 'Excel 文件中没有工作表。',
        }),
      ],
    };
  }
  const sheet = wb.Sheets[sheetName];
  const rawRows = XLSX.utils.sheet_to_json<unknown[]>(sheet, { header: 1, defval: '' });
  const strRows = rawRows.map((r) =>
    Array.isArray(r) ? r.map((cell) => String(cell ?? '').trim()) : [],
  );
  return parseKahootTabularRows(strRows, defaultTimeSec);
}
