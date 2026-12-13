import { strToU8, zipSync } from 'fflate';
import QRCode from 'qrcode';
import { tx } from '../i18n/i18nService.ts';
import type {
  AssignedQuestionSnapshot,
  Course,
  Exam,
  Question,
  QuestionOption,
  TrueFalseStatement,
} from '../types/exam';
import {
  buildAssignedQuestions,
  evaluateFormula,
  interpolateText,
} from './dynamicQuestionEngine.ts';

export type PaperLayoutMode = 'STANDARD' | 'MOET_2025';
export type OmrPaperSize = 'A4' | 'A5';

export interface PaperExamExportConfig {
  schoolName: string;
  departmentName: string;
  examTitle: string;
  courseName: string;
  semester: string;
  academicYear: string;
  durationMinutes: number;
  allowMaterials: boolean;
  codeCount: number;
  startingCode: number;
  layoutMode: PaperLayoutMode;
  includeAnswerKey: boolean;
  includeOmrSheet: boolean;
  omrPaperSize: OmrPaperSize;
}

export interface PaperQuestionItem {
  displayNumber: number;
  part: 1 | 2 | 3;
  question: Question;
  snapshot: AssignedQuestionSnapshot;
  renderedContent: string;
  orderedOptions: QuestionOption[];
  orderedTfItems: TrueFalseStatement[];
  answerKeyText: string;
  shortAnswerKey: string;
}

export interface PaperExamVariant {
  code: string;
  items: PaperQuestionItem[];
  part1Count: number;
  part2Count: number;
  part3Count: number;
}

const OPTION_LETTERS = ['A', 'B', 'C', 'D', 'E', 'F'];
const TF_LETTERS = ['a', 'b', 'c', 'd', 'e', 'f'];

const SUBSCRIPT_MAP: Record<string, string> = {
  '0': '₀',
  '1': '₁',
  '2': '₂',
  '3': '₃',
  '4': '₄',
  '5': '₅',
  '6': '₆',
  '7': '₇',
  '8': '₈',
  '9': '₉',
  a: 'ₐ',
  e: 'ₑ',
  i: 'ᵢ',
  j: 'ⱼ',
  k: 'ₖ',
  n: 'ₙ',
  o: 'ₒ',
  p: 'ₚ',
  r: 'ᵣ',
  s: 'ₛ',
  t: 'ₜ',
  u: 'ᵤ',
  v: 'ᵥ',
  x: 'ₓ',
  d: 'd',
};

const SUPERSCRIPT_MAP: Record<string, string> = {
  '0': '⁰',
  '1': '¹',
  '2': '²',
  '3': '³',
  '4': '⁴',
  '5': '⁵',
  '6': '⁶',
  '7': '⁷',
  '8': '⁸',
  '9': '⁹',
  '+': '⁺',
  '-': '⁻',
  n: 'ⁿ',
  i: 'ⁱ',
};

function toSubscript(raw: string): string {
  return raw
    .split('')
    .map((ch) => SUBSCRIPT_MAP[ch] ?? ch)
    .join('');
}

function toSuperscript(raw: string): string {
  return raw
    .split('')
    .map((ch) => SUPERSCRIPT_MAP[ch] ?? ch)
    .join('');
}

/**
 * Converts inline LaTeX ($...$ / $$...$$) to clean readable Unicode for Word.
 */
export function formatMathForWord(input: string): string {
  if (!input) return '';
  return input.replace(/\$\$([\s\S]+?)\$\$|\$([^$\n]+?)\$/g, (_m, block, inline) => {
    let expr = String(block ?? inline ?? '').trim();
    expr = expr
      .replace(/\\frac\{([^{}]+)\}\{([^{}]+)\}/g, '($1)/($2)')
      .replace(/\\sqrt\{([^{}]+)\}/g, '√($1)')
      .replace(/\\times/g, '×')
      .replace(/\\cdot/g, '·')
      .replace(/\\pm/g, '±')
      .replace(/\\le/g, '≤')
      .replace(/\\ge/g, '≥')
      .replace(/\\ne/g, '≠')
      .replace(/\\approx/g, '≈')
      .replace(/\\infty/g, '∞')
      .replace(/\\sum/g, '∑')
      .replace(/\\Delta/g, 'Δ')
      .replace(/\\alpha/g, 'α')
      .replace(/\\beta/g, 'β')
      .replace(/\\gamma/g, 'γ')
      .replace(/\\lambda/g, 'λ')
      .replace(/\\mu/g, 'μ')
      .replace(/\\sigma/g, 'σ')
      .replace(/\\pi/g, 'π')
      .replace(/\\rightarrow|\\to/g, '→')
      .replace(/\\Rightarrow/g, '⇒')
      .replace(/\\%/g, '%')
      .replace(/\\_\{([^}]+)\}|_\{([^}]+)\}|_([a-zA-Z0-9])/g, (_s, a, b, c) =>
        toSubscript(a ?? b ?? c ?? ''),
      )
      .replace(/\^\{([^}]+)\}|\^([0-9+\-ni])/g, (_s, a, b) =>
        toSuperscript(a ?? b ?? ''),
      )
      .replace(/[{}]/g, '')
      .replace(/\s+/g, ' ')
      .trim();
    return expr;
  });
}

function classifyQuestionPart(q: Question): 1 | 2 | 3 {
  if (q.type === 'SINGLE_CHOICE' || q.type === 'MULTI_CHOICE') return 1;
  if (q.type === 'TRUE_FALSE') return 2;
  return 3;
}

function computeAnswerForPaperItem(
  q: Question,
  snapshot: AssignedQuestionSnapshot,
  orderedOptions: QuestionOption[],
): { full: string; short: string } {
  if (q.type === 'SINGLE_CHOICE' || q.type === 'MULTI_CHOICE') {
    const correctSet = new Set(q.correctOptionIds ?? []);
    const letters = orderedOptions
      .map((opt, idx) => (correctSet.has(opt.id) ? OPTION_LETTERS[idx] ?? String(idx + 1) : null))
      .filter((x): x is string => Boolean(x));
    const joined = letters.length > 0 ? letters.join(', ') : '—';
    return { full: joined, short: joined };
  }

  if (q.type === 'TRUE_FALSE') {
    const items = q.trueFalseItems ?? [];
    if (items.length === 0) return { full: '—', short: '—' };
    const tShort = tx({ vi: 'Đ', en: 'T', zh: '对' });
    const fShort = tx({ vi: 'S', en: 'F', zh: '错' });
    const parts = items.map((item, idx) => {
      const label = TF_LETTERS[idx] ?? String(idx + 1);
      return `${label}:${item.answer ? tShort : fShort}`;
    });
    return { full: parts.join(' | '), short: parts.join(' ') };
  }

  if (q.type === 'NUMERICAL') {
    if (!q.numericalFormula) return { full: '—', short: '—' };
    const value = evaluateFormula(q.numericalFormula, snapshot.seedVars);
    const rounded = Math.round(value * 1000) / 1000;
    const unit = q.numericalUnit ? ` ${q.numericalUnit}` : '';
    const text = `${rounded}${unit}`;
    return { full: text, short: String(rounded) };
  }

  if (q.type === 'FILL_IN_BLANK') {
    const slots = [...(q.blankSlots ?? [])].sort((a, b) => a.index - b.index);
    if (slots.length === 0) return { full: '—', short: '—' };
    const text = slots
      .map((slot, idx) => `(${idx + 1}) ${slot.acceptedAnswers[0] ?? ''}`)
      .join('; ');
    return { full: text, short: slots.map((s) => s.acceptedAnswers[0] ?? '').join(' | ') };
  }

  const ptsSuffix = tx({ vi: 'đ', en: 'pt', zh: '分' });
  const essaySummary =
    q.sampleAnswer?.trim() ||
    (q.gradingRubric && q.gradingRubric.length > 0
      ? q.gradingRubric.map((r) => `${r.label} (${r.points}${ptsSuffix})`).join('; ')
      : tx({
          vi: 'Chấm theo hướng dẫn tự luận',
          en: 'Grade per essay rubric',
          zh: '按问答题评分标准批改',
        }));
  return {
    full: essaySummary.slice(0, 140),
    short: tx({ vi: 'Tự luận', en: 'Essay', zh: '问答题' }),
  };
}

/**
 * Generates deterministic shuffled exam variants (e.g. codes 101, 102, 103, 104)
 * reusing buildAssignedQuestions (chapterMatrix, pinLast, dynamicVars).
 */
export function generatePaperExamVariants(
  exam: Exam,
  allQuestions: Question[],
  config: Pick<PaperExamExportConfig, 'codeCount' | 'startingCode' | 'layoutMode'>,
): PaperExamVariant[] {
  const safeCount = Math.max(1, Math.min(12, Math.floor(config.codeCount || 4)));
  const startCode = Math.max(1, Math.floor(config.startingCode || 101));
  const questionMap = new Map(allQuestions.map((q) => [q.id, q]));
  const variants: PaperExamVariant[] = [];

  for (let i = 0; i < safeCount; i += 1) {
    const code = String(startCode + i);
    const snapshots = buildAssignedQuestions(exam, allQuestions, `PAPER_CODE_${code}`);

    const rawItems = snapshots
      .map((snap) => {
        const q = questionMap.get(snap.questionId);
        if (!q) return null;

        const optMap = new Map((q.options ?? []).map((o) => [o.id, o]));
        const orderedOptions: QuestionOption[] =
          snap.optionOrderIds && snap.optionOrderIds.length > 0
            ? snap.optionOrderIds
                .map((id) => optMap.get(id))
                .filter((o): o is QuestionOption => Boolean(o))
                .map((o) => ({ ...o, text: interpolateText(o.text, snap.seedVars) }))
            : (q.options ?? []).map((o) => ({
                ...o,
                text: interpolateText(o.text, snap.seedVars),
              }));

        const orderedTfItems = (q.trueFalseItems ?? []).map((tf) => ({
          ...tf,
          statement: interpolateText(tf.statement, snap.seedVars),
        }));

        const ans = computeAnswerForPaperItem(q, snap, orderedOptions);
        return {
          part: classifyQuestionPart(q),
          question: q,
          snapshot: snap,
          renderedContent: snap.renderedContent || interpolateText(q.content, snap.seedVars),
          orderedOptions,
          orderedTfItems,
          answerKeyText: ans.full,
          shortAnswerKey: ans.short,
        };
      })
      .filter((x): x is Omit<PaperQuestionItem, 'displayNumber'> => x !== null);

    const orderedItems =
      config.layoutMode === 'MOET_2025'
        ? [
            ...rawItems.filter((x) => x.part === 1),
            ...rawItems.filter((x) => x.part === 2),
            ...rawItems.filter((x) => x.part === 3),
          ]
        : rawItems;

    const numberedItems: PaperQuestionItem[] = orderedItems.map((item, idx) => ({
      ...item,
      displayNumber: idx + 1,
    }));

    variants.push({
      code,
      items: numberedItems,
      part1Count: numberedItems.filter((x) => x.part === 1).length,
      part2Count: numberedItems.filter((x) => x.part === 2).length,
      part3Count: numberedItems.filter((x) => x.part === 3).length,
    });
  }

  return variants;
}

function escapeXml(raw: string): string {
  return raw
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&apos;');
}

interface EmbeddedMedia {
  relId: string;
  fileName: string;
  ext: 'png' | 'jpeg';
  bytes: Uint8Array;
  widthEmu: number;
  heightEmu: number;
}

function parseDataUrlBytes(dataUrl: string): { ext: 'png' | 'jpeg'; bytes: Uint8Array } | null {
  const match = dataUrl.match(/^data:image\/(png|jpeg|jpg|webp);base64,([A-Za-z0-9+/=]+)$/i);
  if (!match) return null;
  const mimeSub = match[1].toLowerCase();
  // Word supports png and jpeg reliably; webp in browser canvas can be kept or treated as png/jpeg
  const ext: 'png' | 'jpeg' = mimeSub === 'png' ? 'png' : 'jpeg';
  const b64 = match[2];
  const binStr = atob(b64);
  const bytes = new Uint8Array(binStr.length);
  for (let i = 0; i < binStr.length; i += 1) {
    bytes[i] = binStr.charCodeAt(i);
  }
  return { ext, bytes };
}

function makeParagraph(
  runsXml: string,
  options?: {
    align?: 'left' | 'center' | 'right' | 'both';
    spacingBefore?: number;
    spacingAfter?: number;
    keepNext?: boolean;
  },
): string {
  const jc = options?.align ? `<w:jc w:val="${options.align}"/>` : '';
  const sb = options?.spacingBefore ?? 0;
  const sa = options?.spacingAfter ?? 80;
  const keepNext = options?.keepNext ? '<w:keepNext/>' : '';
  return `<w:p><w:pPr>${keepNext}<w:spacing w:before="${sb}" w:after="${sa}" w:line="276" w:lineRule="auto"/>${jc}</w:pPr>${runsXml}</w:p>`;
}

function makeRun(
  text: string,
  options?: {
    bold?: boolean;
    italic?: boolean;
    underline?: boolean;
    sizeHalfPt?: number;
    colorHex?: string;
  },
): string {
  const sz = options?.sizeHalfPt ?? 24; // 12pt
  const b = options?.bold ? '<w:b/>' : '';
  const i = options?.italic ? '<w:i/>' : '';
  const u = options?.underline ? '<w:u w:val="single"/>' : '';
  const color = options?.colorHex ? `<w:color w:val="${options.colorHex}"/>` : '';
  return `<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman" w:cs="Times New Roman"/>${b}${i}${u}${color}<w:sz w:val="${sz}"/><w:szCs w:val="${sz}"/></w:rPr><w:t xml:space="preserve">${escapeXml(text)}</w:t></w:r>`;
}

function makeDrawingParagraph(media: EmbeddedMedia, docPrId: number): string {
  return `<w:p><w:pPr><w:jc w:val="center"/><w:spacing w:before="60" w:after="100"/></w:pPr><w:r><w:drawing><wp:inline distT="0" distB="0" distL="0" distR="0"><wp:extent cx="${media.widthEmu}" cy="${media.heightEmu}"/><wp:docPr id="${docPrId}" name="Picture ${docPrId}"/><wp:cNvGraphicFramePr><a:graphicFrameLocks xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" noChangeAspect="1"/></wp:cNvGraphicFramePr><a:graphic xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main"><a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/picture"><pic:pic xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture"><pic:nvPicPr><pic:cNvPr id="${docPrId}" name="${media.fileName}"/><pic:cNvPicPr/></pic:nvPicPr><pic:blipFill><a:blip r:embed="${media.relId}"/><a:stretch><a:fillRect/></a:stretch></pic:blipFill><pic:spPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="${media.widthEmu}" cy="${media.heightEmu}"/></a:xfrm><a:prstGeom prst="rect"><a:avLst/></a:prstGeom></pic:spPr></pic:pic></a:graphicData></a:graphic></wp:inline></w:drawing></w:r></w:p>`;
}

function makePageBreak(): string {
  return '<w:p><w:r><w:br w:type="page"/></w:r></w:p>';
}

function makeTable(
  rowsXml: string[],
  colWidthsDxa: number[],
  bordered = true,
): string {
  const borders = bordered
    ? `<w:tblBorders>
        <w:top w:val="single" w:sz="6" w:space="0" w:color="334155"/>
        <w:left w:val="single" w:sz="6" w:space="0" w:color="334155"/>
        <w:bottom w:val="single" w:sz="6" w:space="0" w:color="334155"/>
        <w:right w:val="single" w:sz="6" w:space="0" w:color="334155"/>
        <w:insideH w:val="single" w:sz="4" w:space="0" w:color="CBD5E1"/>
        <w:insideV w:val="single" w:sz="4" w:space="0" w:color="CBD5E1"/>
      </w:tblBorders>`
    : `<w:tblBorders>
        <w:top w:val="none"/><w:left w:val="none"/><w:bottom w:val="none"/><w:right w:val="none"/>
        <w:insideH w:val="none"/><w:insideV w:val="none"/>
      </w:tblBorders>`;

  const gridCols = colWidthsDxa.map((w) => `<w:gridCol w:w="${w}"/>`).join('');
  return `<w:tbl>
    <w:tblPr>
      <w:tblW w:w="${colWidthsDxa.reduce((a, b) => a + b, 0)}" w:type="dxa"/>
      ${borders}
      <w:tblCellMar><w:top w:w="70" w:type="dxa"/><w:left w:w="100" w:type="dxa"/><w:bottom w:w="70" w:type="dxa"/><w:right w:w="100" w:type="dxa"/></w:tblCellMar>
    </w:tblPr>
    <w:tblGrid>${gridCols}</w:tblGrid>
    ${rowsXml.join('')}
  </w:tbl>`;
}

function makeTableCell(paragraphsXml: string, widthDxa: number, shadingHex?: string): string {
  const shd = shadingHex ? `<w:shd w:val="clear" w:color="auto" w:fill="${shadingHex}"/>` : '';
  return `<w:tc><w:tcPr><w:tcW w:w="${widthDxa}" w:type="dxa"/>${shd}</w:tcPr>${paragraphsXml}</w:tc>`;
}

/**
 * Generates an A4/A5 OMR bubble sheet PNG (200 DPI) with 4 corner alignment squares
 * and an embedded QR code for future Camera OMR grading (Batch 6).
 */
export async function renderOmrSheetPngDataUrl(params: {
  exam: Exam;
  variants: PaperExamVariant[];
  config: PaperExamExportConfig;
}): Promise<string> {
  const { exam, variants, config } = params;
  const isA5 = config.omrPaperSize === 'A5';
  const width = isA5 ? 1166 : 1654;
  const height = isA5 ? 1654 : 2339;

  const canvas = document.createElement('canvas');
  canvas.width = width;
  canvas.height = height;
  const ctx = canvas.getContext('2d');
  if (!ctx) {
    throw new Error(
      tx({
        vi: 'Không thể khởi tạo Canvas 2D cho phiếu OMR.',
        en: 'Unable to initialize 2D canvas for OMR sheet.',
        zh: '无法初始化答题卡 2D 画布。',
      }),
    );
  }

  // White background
  ctx.fillStyle = '#FFFFFF';
  ctx.fillRect(0, 0, width, height);

  // 4 Corner Fiducial Markers (exact normalized coordinates for Batch 6 OMR vision)
  const padX = Math.round(width * 0.045);
  const padY = Math.round(height * 0.035);
  const marker = Math.round(width * 0.03);
  ctx.fillStyle = '#000000';
  ctx.fillRect(padX, padY, marker, marker);
  ctx.fillRect(width - padX - marker, padY, marker, marker);
  ctx.fillRect(padX, height - padY - marker, marker, marker);
  ctx.fillRect(width - padX - marker, height - padY - marker, marker, marker);

  // Outer thin frame
  ctx.strokeStyle = '#94A3B8';
  ctx.lineWidth = 2;
  ctx.strokeRect(
    padX + marker + 12,
    padY + marker + 12,
    width - 2 * (padX + marker + 12),
    height - 2 * (padY + marker + 12),
  );

  const innerLeft = padX + marker + 34;
  const innerRight = width - (padX + marker + 34);
  const innerTop = padY + marker + 34;
  const scale = isA5 ? 0.72 : 1;

  // Header text
  ctx.fillStyle = '#0F172A';
  ctx.font = `bold ${Math.round(30 * scale)}px "Times New Roman", serif`;
  ctx.fillText(
    tx({
      vi: 'PHIẾU TRẢ LỜI TRẮC NGHIỆM (OMR)',
      en: 'MULTIPLE CHOICE ANSWER SHEET (OMR)',
      zh: '选择题答题卡 (OMR)',
    }),
    innerLeft,
    innerTop + Math.round(32 * scale),
  );

  ctx.font = `${Math.round(21 * scale)}px "Times New Roman", serif`;
  ctx.fillStyle = '#334155';
  ctx.fillText(
    `${config.schoolName} — ${config.courseName}`.slice(0, 62),
    innerLeft,
    innerTop + Math.round(66 * scale),
  );
  ctx.fillText(
    tx({
      vi: `Kỳ thi: ${config.examTitle} | Thời gian: ${config.durationMinutes} phút`,
      en: `Exam: ${config.examTitle} | Duration: ${config.durationMinutes} min`,
      zh: `考试：${config.examTitle} | 时长：${config.durationMinutes} 分钟`,
    }),
    innerLeft,
    innerTop + Math.round(98 * scale),
  );
  ctx.fillText(
    tx({
      vi: 'Họ và tên thí sinh: ........................................................................  Lớp: ....................',
      en: 'Candidate Name: ...........................................................................  Class: ....................',
      zh: '考生姓名：................................................................................  班级：....................',
    }),
    innerLeft,
    innerTop + Math.round(138 * scale),
  );

  // QR Code at top-right encoding exam metadata for Batch 6 scanner
  const maxMcq = Math.max(10, ...variants.map((v) => v.part1Count), 40);
  const qrPayload = JSON.stringify({
    v: 1,
    examId: exam.id,
    codes: variants.map((v) => v.code),
    mcq: Math.min(60, maxMcq),
    size: config.omrPaperSize,
  });
  const qrDataUrl = await QRCode.toDataURL(qrPayload, {
    width: Math.round(170 * scale),
    margin: 1,
  });
  await new Promise<void>((resolve) => {
    const img = new Image();
    img.onload = () => {
      const qrSize = Math.round(150 * scale);
      ctx.drawImage(img, innerRight - qrSize, innerTop, qrSize, qrSize);
      resolve();
    };
    img.onerror = () => resolve();
    img.src = qrDataUrl;
  });

  // Top section: MSSV (8 columns) + Mã đề (3 columns)
  const gridTop = innerTop + Math.round(175 * scale);
  const bubbleR = Math.round(11 * scale);
  const colStep = Math.round(30 * scale);
  const rowStep = Math.round(28 * scale);

  const drawDigitGrid = (title: string, startX: number, cols: number) => {
    ctx.fillStyle = '#0F172A';
    ctx.font = `bold ${Math.round(18 * scale)}px sans-serif`;
    ctx.fillText(title, startX, gridTop - Math.round(14 * scale));

    ctx.strokeStyle = '#64748B';
    ctx.lineWidth = 1.5;
    ctx.strokeRect(
      startX - 8,
      gridTop - 4,
      cols * colStep + 14,
      10 * rowStep + Math.round(42 * scale),
    );

    // Top write-in boxes
    for (let c = 0; c < cols; c += 1) {
      const bx = startX + c * colStep;
      ctx.strokeRect(bx, gridTop + 4, colStep - 6, Math.round(26 * scale));
    }

    // 0-9 bubbles
    ctx.font = `${Math.round(14 * scale)}px sans-serif`;
    for (let d = 0; d <= 9; d += 1) {
      const cy = gridTop + Math.round(46 * scale) + d * rowStep;
      for (let c = 0; c < cols; c += 1) {
        const cx = startX + c * colStep + (colStep - 6) / 2;
        ctx.beginPath();
        ctx.arc(cx, cy, bubbleR, 0, Math.PI * 2);
        ctx.strokeStyle = '#1E293B';
        ctx.lineWidth = 1.6;
        ctx.stroke();
        ctx.fillStyle = '#475569';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(String(d), cx, cy + 1);
      }
    }
    ctx.textAlign = 'left';
    ctx.textBaseline = 'alphabetic';
  };

  drawDigitGrid(tx({ vi: 'SỐ BÁO DANH / MSSV', en: 'CANDIDATE / STUDENT ID', zh: '准考证号 / 学号' }), innerLeft + 10, 8);
  drawDigitGrid(tx({ vi: 'MÃ ĐỀ', en: 'EXAM CODE', zh: '试卷代码' }), innerLeft + Math.round(320 * scale), 3);

  // Instructions box on the right of Mã đề
  const noteX = innerLeft + Math.round(460 * scale);
  ctx.fillStyle = '#1E293B';
  ctx.font = `bold ${Math.round(18 * scale)}px sans-serif`;
  ctx.fillText(
    tx({
      vi: 'HƯỚNG DẪN TÔ TRẮC NGHIỆM',
      en: 'BUBBLE FILLING INSTRUCTIONS',
      zh: '涂卡作答说明',
    }),
    noteX,
    gridTop + Math.round(14 * scale),
  );
  ctx.font = `${Math.round(16 * scale)}px sans-serif`;
  ctx.fillStyle = '#475569';
  const notes = [
    tx({
      vi: '1. Tô kín đậm toàn bộ ô tròn bằng bút chì 2B hoặc mực đen.',
      en: '1. Fill each bubble completely and darkly using a 2B pencil or black pen.',
      zh: '1. 请用 2B 铅笔或黑色水笔将圆圈完全涂满涂黑。',
    }),
    tx({
      vi: '2. Không tô lem ra ngoài, không gạch chéo hay đánh dấu X.',
      en: '2. Do not smudge outside the circle, cross out, or draw X marks.',
      zh: '2. 请勿涂出圈外，不要画斜线或打叉。',
    }),
    tx({
      vi: '3. Nếu tô nhầm, tẩy thật sạch trước khi tô lại đáp án mới.',
      en: '3. Erase mistakes thoroughly before filling in a different answer.',
      zh: '3. 若需修改，请务必彻底擦拭干净后再重新填涂。',
    }),
    tx({
      vi: '4. Giữ phẳng phiếu, không làm rách/nhòe 4 ô vuông đen ở 4 góc.',
      en: '4. Keep the sheet flat; do not tear or smudge the 4 black corner markers.',
      zh: '4. 保持答题卡平整，切勿撕损或污损四角黑块定位标。',
    }),
  ];
  notes.forEach((line, idx) => {
    ctx.fillText(line, noteX, gridTop + Math.round((50 + idx * 32) * scale));
  });

  // Answer Bubbles Section (Part I: up to 60 MCQ in 3 columns x 20 rows)
  const ansTop = gridTop + Math.round(355 * scale);
  ctx.fillStyle = '#0F172A';
  ctx.font = `bold ${Math.round(20 * scale)}px sans-serif`;
  ctx.fillText(
    tx({
      vi: 'PHẦN I. TRẢ LỜI TRẮC NGHIỆM (A / B / C / D)',
      en: 'PART I. MULTIPLE CHOICE ANSWERS (A / B / C / D)',
      zh: '第一部分：选择题填涂区 (A / B / C / D)',
    }),
    innerLeft,
    ansTop - Math.round(16 * scale),
  );

  const totalMcqSlots = Math.min(60, Math.max(20, Math.ceil(maxMcq / 10) * 10));
  const numCols = 3;
  const rowsPerCol = Math.ceil(totalMcqSlots / numCols);
  const blockWidth = Math.floor((innerRight - innerLeft - 40) / numCols);
  const ansRowStep = Math.round(44 * scale);

  for (let col = 0; col < numCols; col += 1) {
    const bx = innerLeft + col * (blockWidth + 20);
    ctx.strokeStyle = '#94A3B8';
    ctx.lineWidth = 1.5;
    ctx.strokeRect(bx, ansTop, blockWidth, rowsPerCol * ansRowStep + 18);

    for (let r = 0; r < rowsPerCol; r += 1) {
      const qNum = col * rowsPerCol + r + 1;
      if (qNum > totalMcqSlots) break;
      const cy = ansTop + 26 + r * ansRowStep;

      ctx.fillStyle = '#0F172A';
      ctx.font = `bold ${Math.round(17 * scale)}px sans-serif`;
      ctx.fillText(String(qNum).padStart(2, '0'), bx + 14, cy + 5);

      const letters = ['A', 'B', 'C', 'D'];
      letters.forEach((ltr, li) => {
        const cx = bx + Math.round(76 * scale) + li * Math.round(54 * scale);
        ctx.beginPath();
        ctx.arc(cx, cy, bubbleR + 1, 0, Math.PI * 2);
        ctx.strokeStyle = '#0F172A';
        ctx.lineWidth = 1.8;
        ctx.stroke();
        ctx.fillStyle = '#334155';
        ctx.font = `${Math.round(15 * scale)}px sans-serif`;
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(ltr, cx, cy + 1);
      });
      ctx.textAlign = 'left';
      ctx.textBaseline = 'alphabetic';
    }
  }

  return canvas.toDataURL('image/png');
}

/**
 * Builds the complete `.docx` file bytes (OOXML ZIP via fflate) for all exam codes,
 * optional combined answer key matrix, and optional OMR bubble sheet image.
 */
export function buildPaperExamDocxBytes(params: {
  variants: PaperExamVariant[];
  config: PaperExamExportConfig;
  omrPngDataUrl?: string;
}): Uint8Array {
  const { variants, config, omrPngDataUrl } = params;
  const mediaList: EmbeddedMedia[] = [];
  let nextRelIdx = 2; // rId1 is styles.xml
  let docPrCounter = 1;

  const addImage = (dataUrl: string, widthEmu: number, heightEmu: number): EmbeddedMedia | null => {
    const parsed = parseDataUrlBytes(dataUrl);
    if (!parsed) return null;
    const relId = `rId${nextRelIdx++}`;
    const fileName = `img_${mediaList.length + 1}.${parsed.ext}`;
    const media: EmbeddedMedia = {
      relId,
      fileName,
      ext: parsed.ext,
      bytes: parsed.bytes,
      widthEmu,
      heightEmu,
    };
    mediaList.push(media);
    return media;
  };

  const bodyParts: string[] = [];

  variants.forEach((variant, vIdx) => {
    if (vIdx > 0) bodyParts.push(makePageBreak());

    // Header 2-column formal Vietnamese exam table (total width ~9600 dxa)
    const leftHeader = [
      makeParagraph(makeRun(config.schoolName.toUpperCase(), { bold: true, sizeHalfPt: 22 }), {
        align: 'center',
        spacingAfter: 20,
      }),
      makeParagraph(makeRun(config.departmentName.toUpperCase(), { bold: true, underline: true, sizeHalfPt: 22 }), {
        align: 'center',
        spacingAfter: 60,
      }),
      makeParagraph(
        makeRun(
          tx({
            vi: `Đề thi có ${variant.items.length} câu`,
            en: `Exam consists of ${variant.items.length} questions`,
            zh: `本试卷共 ${variant.items.length} 题`,
          }),
          { italic: true, sizeHalfPt: 20 },
        ),
        {
          align: 'center',
          spacingAfter: 20,
        },
      ),
    ].join('');

    const rightHeader = [
      makeParagraph(makeRun(config.examTitle.toUpperCase(), { bold: true, sizeHalfPt: 24 }), {
        align: 'center',
        spacingAfter: 20,
      }),
      makeParagraph(
        makeRun(
          `${config.semester ? `${config.semester} — ` : ''}${tx({
            vi: `Năm học ${config.academicYear}`,
            en: `Academic Year ${config.academicYear}`,
            zh: `学年 ${config.academicYear}`,
          })}`,
          { bold: true, sizeHalfPt: 22 },
        ),
        { align: 'center', spacingAfter: 20 },
      ),
      makeParagraph(
        makeRun(
          tx({
            vi: `Học phần/Môn: ${config.courseName}`,
            en: `Course: ${config.courseName}`,
            zh: `课程名称：${config.courseName}`,
          }),
          { bold: true, sizeHalfPt: 22 },
        ),
        {
          align: 'center',
          spacingAfter: 20,
        },
      ),
      makeParagraph(
        makeRun(
          tx({
            vi: `Thời gian làm bài: ${config.durationMinutes} phút (${config.allowMaterials ? 'Được sử dụng tài liệu' : 'Không sử dụng tài liệu'})`,
            en: `Duration: ${config.durationMinutes} minutes (${config.allowMaterials ? 'Open-book exam' : 'Closed-book exam'})`,
            zh: `考试时长：${config.durationMinutes} 分钟（${config.allowMaterials ? '允许查阅资料' : '闭卷考试'}）`,
          }),
          { italic: true, sizeHalfPt: 20 },
        ),
        { align: 'center', spacingAfter: 40 },
      ),
      makeParagraph(
        makeRun(
          tx({
            vi: `MÃ ĐỀ THI: ${variant.code}`,
            en: `EXAM CODE: ${variant.code}`,
            zh: `试卷代码：${variant.code}`,
          }),
          { bold: true, sizeHalfPt: 26, colorHex: 'B91C1C' },
        ),
        {
          align: 'center',
          spacingAfter: 20,
        },
      ),
    ].join('');

    bodyParts.push(
      makeTable(
        [
          `<w:tr>${makeTableCell(leftHeader, 4000)}${makeTableCell(rightHeader, 5600)}</w:tr>`,
        ],
        [4000, 5600],
        true,
      ),
    );

    bodyParts.push(
      makeParagraph(
        makeRun(
          tx({
            vi: 'Họ và tên thí sinh: ........................................................................  MSSV/SBD: ............................',
            en: 'Candidate Name: ...........................................................................  Student ID: .......................',
            zh: '考生姓名：................................................................................  学号/考号：.......................',
          }),
          { sizeHalfPt: 22 },
        ),
        { spacingBefore: 120, spacingAfter: 140 },
      ),
    );

    let lastPartRendered: number | null = null;

    for (const item of variant.items) {
      if (config.layoutMode === 'MOET_2025' && item.part !== lastPartRendered) {
        lastPartRendered = item.part;
        const partHeading =
          item.part === 1
            ? tx({
                vi: 'PHẦN I. Câu trắc nghiệm nhiều phương án lựa chọn.',
                en: 'PART I. Multiple choice questions.',
                zh: '第一部分：单项选择题。',
              })
            : item.part === 2
              ? tx({
                  vi: 'PHẦN II. Câu trắc nghiệm đúng sai (Thí sinh chọn Đúng hoặc Sai ở mỗi ý a, b, c, d).',
                  en: 'PART II. True/False statements (Select True or False for items a, b, c, d).',
                  zh: '第二部分：多项判断题（请判断 a、b、c、d 各小题的正误）。',
                })
              : tx({
                  vi: 'PHẦN III. Câu hỏi trả lời ngắn / Tự luận.',
                  en: 'PART III. Short Answer / Essay questions.',
                  zh: '第三部分：简答题 / 问答题。',
                });
        bodyParts.push(
          makeParagraph(makeRun(partHeading, { bold: true, sizeHalfPt: 24, colorHex: '1E3A8A' }), {
            spacingBefore: 160,
            spacingAfter: 80,
            keepNext: true,
          }),
        );
      }

      const qTitle = tx({
        vi: `Câu ${item.displayNumber}: `,
        en: `Question ${item.displayNumber}: `,
        zh: `第 ${item.displayNumber} 题：`,
      });
      const qBody = formatMathForWord(item.renderedContent);
      bodyParts.push(
        makeParagraph(
          makeRun(qTitle, { bold: true, sizeHalfPt: 24 }) + makeRun(qBody, { sizeHalfPt: 24 }),
          { spacingBefore: 100, spacingAfter: 60 },
        ),
      );

      if (item.question.imageUrl && item.question.imageUrl.startsWith('data:image/')) {
        // 3.6 inches wide x 2.1 inches tall (~3291840 x 1920240 EMU)
        const media = addImage(item.question.imageUrl, 3291840, 1920240);
        if (media) {
          bodyParts.push(makeDrawingParagraph(media, docPrCounter++));
        }
      }

      if (item.part === 1 && item.orderedOptions.length > 0) {
        item.orderedOptions.forEach((opt, idx) => {
          const letter = OPTION_LETTERS[idx] ?? String(idx + 1);
          bodyParts.push(
            makeParagraph(
              makeRun(`    ${letter}. `, { bold: true, sizeHalfPt: 23 }) +
                makeRun(formatMathForWord(opt.text), { sizeHalfPt: 23 }),
              { spacingBefore: 20, spacingAfter: 30 },
            ),
          );
        });
      } else if (item.part === 2 && item.orderedTfItems.length > 0) {
        item.orderedTfItems.forEach((tf, idx) => {
          const letter = TF_LETTERS[idx] ?? String(idx + 1);
          bodyParts.push(
            makeParagraph(
              makeRun(`    ${letter}) `, { bold: true, sizeHalfPt: 23 }) +
                makeRun(formatMathForWord(tf.statement), { sizeHalfPt: 23 }),
              { spacingBefore: 20, spacingAfter: 30 },
            ),
          );
        });
      } else if (item.part === 3) {
        const lineCount = item.question.type === 'ESSAY' ? 4 : 1;
        for (let l = 0; l < lineCount; l += 1) {
          bodyParts.push(
            makeParagraph(
              makeRun(
                tx({
                  vi: '    Trả lời: ........................................................................................................................................',
                  en: '    Answer: ..........................................................................................................................................',
                  zh: '    作答：..............................................................................................................................................',
                }),
                { italic: true, sizeHalfPt: 22, colorHex: '64748B' },
              ),
              { spacingBefore: 30, spacingAfter: 40 },
            ),
          );
        }
      }
    }

    bodyParts.push(
      makeParagraph(
        makeRun(
          tx({
            vi: '--- HẾT ---',
            en: '--- END OF EXAM ---',
            zh: '--- 考试结束 ---',
          }),
          { bold: true, sizeHalfPt: 24 },
        ),
        {
          align: 'center',
          spacingBefore: 180,
          spacingAfter: 120,
        },
      ),
    );
  });

  // Combined Answer Key Matrix Page
  if (config.includeAnswerKey && variants.length > 0) {
    bodyParts.push(makePageBreak());
    bodyParts.push(
      makeParagraph(
        makeRun(
          tx({
            vi: 'BẢNG ĐÁP ÁN TỔNG HỢP TẤT CẢ MÃ ĐỀ',
            en: 'CONSOLIDATED ANSWER KEY FOR ALL EXAM CODES',
            zh: '全卷版本综合答案表',
          }),
          {
            bold: true,
            sizeHalfPt: 28,
            colorHex: '0F172A',
          },
        ),
        { align: 'center', spacingAfter: 80 },
      ),
    );
    bodyParts.push(
      makeParagraph(
        makeRun(`${config.examTitle} — ${config.courseName}`, { italic: true, sizeHalfPt: 22 }),
        { align: 'center', spacingAfter: 140 },
      ),
    );

    const maxQ = Math.max(...variants.map((v) => v.items.length));
    const qColW = 1100;
    const codeColW = Math.max(1100, Math.floor((9600 - qColW) / variants.length));
    const colWidths = [qColW, ...variants.map(() => codeColW)];

    const headerRow = `<w:tr>${makeTableCell(
      makeParagraph(makeRun(tx({ vi: 'Câu', en: 'Q#', zh: '题号' }), { bold: true, sizeHalfPt: 21 }), {
        align: 'center',
        spacingAfter: 0,
      }),
      qColW,
      'E2E8F0',
    )}${variants
      .map((v) =>
        makeTableCell(
          makeParagraph(
            makeRun(
              tx({ vi: `Mã ${v.code}`, en: `Code ${v.code}`, zh: `卷 ${v.code}` }),
              {
                bold: true,
                sizeHalfPt: 21,
              },
            ),
            {
              align: 'center',
              spacingAfter: 0,
            },
          ),
          codeColW,
          'E2E8F0',
        ),
      )
      .join('')}</w:tr>`;

    const dataRows: string[] = [];
    for (let qIdx = 0; qIdx < maxQ; qIdx += 1) {
      const cells = [
        makeTableCell(
          makeParagraph(makeRun(String(qIdx + 1), { bold: true, sizeHalfPt: 20 }), {
            align: 'center',
            spacingAfter: 0,
          }),
          qColW,
        ),
        ...variants.map((v) => {
          const item = v.items[qIdx];
          return makeTableCell(
            makeParagraph(makeRun(item ? item.shortAnswerKey : '—', { sizeHalfPt: 20 }), {
              align: 'center',
              spacingAfter: 0,
            }),
            codeColW,
          );
        }),
      ];
      dataRows.push(`<w:tr>${cells.join('')}</w:tr>`);
    }

    bodyParts.push(makeTable([headerRow, ...dataRows], colWidths, true));
  }

  // OMR Bubble Sheet Page (embedded high-DPI PNG)
  if (config.includeOmrSheet && omrPngDataUrl) {
    // Fit nicely on A4 page (~6.5 x 9.2 inches -> 5943600 x 8412480 EMU)
    const isA5 = config.omrPaperSize === 'A5';
    const omrW = isA5 ? 4572000 : 5943600;
    const omrH = isA5 ? 6480000 : 8412480;
    const omrMedia = addImage(omrPngDataUrl, omrW, omrH);
    if (omrMedia) {
      bodyParts.push(makePageBreak());
      bodyParts.push(makeDrawingParagraph(omrMedia, docPrCounter++));
    }
  }

  const documentXml = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"
  xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"
  xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing">
  <w:body>
    ${bodyParts.join('\n')}
    <w:sectPr>
      <w:pgSz w:w="11906" w:h="16838"/>
      <w:pgMar w:top="1008" w:right="1008" w:bottom="1008" w:left="1134" w:header="720" w:footer="720" w:gutter="0"/>
    </w:sectPr>
  </w:body>
</w:document>`;

  const stylesXml = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:style w:type="paragraph" w:default="1" w:styleId="Normal">
    <w:name w:val="Normal"/>
    <w:rPr>
      <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman" w:cs="Times New Roman"/>
      <w:sz w:val="24"/><w:szCs w:val="24"/>
    </w:rPr>
  </w:style>
</w:styles>`;

  const relsXml = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
</Relationships>`;

  const docRelsItems = [
    '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>',
    ...mediaList.map(
      (m) =>
        `<Relationship Id="${m.relId}" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="media/${m.fileName}"/>`,
    ),
  ];

  const docRelsXml = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  ${docRelsItems.join('\n  ')}
</Relationships>`;

  const hasPng = mediaList.some((m) => m.ext === 'png');
  const hasJpeg = mediaList.some((m) => m.ext === 'jpeg');
  const contentTypesXml = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/contenttypes">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  ${hasPng ? '<Default Extension="png" ContentType="image/png"/>' : ''}
  ${hasJpeg ? '<Default Extension="jpeg" ContentType="image/jpeg"/>' : ''}
  <Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
  <Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>
</Types>`;

  const zipEntries: Record<string, Uint8Array> = {
    '[Content_Types].xml': strToU8(contentTypesXml),
    '_rels/.rels': strToU8(relsXml),
    'word/_rels/document.xml.rels': strToU8(docRelsXml),
    'word/styles.xml': strToU8(stylesXml),
    'word/document.xml': strToU8(documentXml),
  };

  for (const media of mediaList) {
    zipEntries[`word/media/${media.fileName}`] = media.bytes;
  }

  return zipSync(zipEntries, { level: 6 });
}

export async function exportPaperExamDocx(params: {
  exam: Exam;
  course?: Course;
  allQuestions: Question[];
  config: PaperExamExportConfig;
}): Promise<{ variants: PaperExamVariant[]; fileName: string }> {
  const { exam, allQuestions, config } = params;
  const variants = generatePaperExamVariants(exam, allQuestions, config);
  const omrPngDataUrl = config.includeOmrSheet
    ? await renderOmrSheetPngDataUrl({ exam, variants, config })
    : undefined;

  const bytes = buildPaperExamDocxBytes({
    variants,
    config,
    omrPngDataUrl,
  });

  const safeTitle = (config.examTitle || exam.title || 'De-thi-giay')
    .replace(/[^a-zA-Z0-9\u00C0-\u024F\u1E00-\u1EFF_-]+/g, '_')
    .slice(0, 48);
  const fileName = `${safeTitle}_${variants.length}MaDe.docx`;

  const blob = new Blob([bytes.buffer as ArrayBuffer], {
    type: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
  });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = fileName;
  document.body.appendChild(a);
  a.click();
  a.remove();
  setTimeout(() => URL.revokeObjectURL(url), 4000);

  return { variants, fileName };
}
