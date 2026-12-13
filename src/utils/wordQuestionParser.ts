import { unzipSync } from 'fflate';
import type {
  BloomLevel,
  DifficultyLevel,
  Question,
  QuestionOption,
  TrueFalseStatement,
} from '../types/exam.ts';
import { tx } from '../i18n/i18nService.ts';
import {
  shouldAutoPinLastOption,
  splitFillInBlankSegments,
} from './dynamicQuestionEngine.ts';

export interface ParsedWordQuestionRow {
  rowNumber: number;
  status: 'VALID' | 'ERROR';
  errors: string[];
  question?: Question;
}

export interface WordParseOptions {
  courseId: string;
  defaultChapter?: string;
  defaultPoints?: number;
}

function makeQuestionId(idx: number): string {
  return `q_imp_${Date.now().toString(36)}_${idx}_${Math.random().toString(36).slice(2, 6)}`;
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

function parseBloomTag(raw: string): { bloom?: BloomLevel; difficulty?: DifficultyLevel } {
  const norm = stripAccentsUpper(raw);
  if (norm.includes('NHAN BIET') || norm.includes('REMEMBER') || norm === 'B1') {
    return { bloom: 'REMEMBER', difficulty: 'EASY' };
  }
  if (norm.includes('THONG HIEU') || norm.includes('UNDERSTAND') || norm === 'B2') {
    return { bloom: 'UNDERSTAND', difficulty: 'EASY' };
  }
  if (norm.includes('VAN DUNG CAO') || norm.includes('PHAN TICH') || norm.includes('ANALYZE') || norm === 'B4') {
    return { bloom: 'ANALYZE', difficulty: 'HARD' };
  }
  if (norm.includes('VAN DUNG') || norm.includes('APPLY') || norm === 'B3') {
    return { bloom: 'APPLY', difficulty: 'MEDIUM' };
  }
  if (norm === 'DE' || norm === 'EASY') return { difficulty: 'EASY' };
  if (norm === 'KHO' || norm === 'HARD') return { difficulty: 'HARD' };
  if (norm === 'TRUNG BINH' || norm === 'TB' || norm === 'MEDIUM') return { difficulty: 'MEDIUM' };
  return {};
}

function parseTrueFalseToken(raw: string): boolean | null {
  const t = stripAccentsUpper(raw);
  if (['DUNG', 'TRUE', 'T', 'D', 'CO', 'YES', '1'].includes(t)) return true;
  if (['SAI', 'FALSE', 'F', 'S', 'KHONG', 'NO', '0'].includes(t)) return false;
  return null;
}

/**
 * Phân tích văn bản đề thi thông minh (từ Word .docx đã trích xuất hoặc dán từ Word/PDF/AI).
 * Hỗ trợ:
 * - Câu 1: ... / Question 1: ... / 1. ...
 * - Tag: [CLO1], [Vận dụng], [Chương 2: Cung - Cầu]
 * - Đáp án: *A. hoặc A. (gạch chân/đỏ/đậm từ docx) hoặc dòng "Đáp án: A" / "Đáp án: A, C"
 * - Đúng/Sai 4 ý: a) ... (Đúng) / b) ... (Sai) hoặc "Đáp án: Đ, S, Đ, S"
 * - Điền khuyết: chứa ___ và "Đáp án: từ 1 | từ 2"
 * - Lời giải: "Lời giải: ..." / "Giải thích: ..."
 * - Ảnh nhúng: [[IMG:data:image/...]]
 */
export function parseSmartQuestionText(
  rawInput: string,
  options: WordParseOptions,
  imageMap: Record<string, string> = {},
): ParsedWordQuestionRow[] {
  const defaultChapter =
    options.defaultChapter?.trim() ||
    tx({
      vi: 'Chương 1: Tổng quan',
      en: 'Chapter 1: Overview',
      zh: '第 1 章：概述',
    });
  const defaultPoints = options.defaultPoints && options.defaultPoints > 0 ? options.defaultPoints : 1;

  const trimmed = rawInput.replace(/\r\n/g, '\n').trim();
  if (!trimmed) return [];

  const lines = trimmed.split('\n');
  const blocks: string[][] = [];
  let currentBlock: string[] = [];
  let activeChapter = defaultChapter;

  const isQuestionHeader = (line: string): boolean =>
    /^(?:câu\s*(?:hỏi\s*)?\d+|question\s*\d+|q\d+|\d+\s*[.)/:-])\s+/i.test(line.trim());

  const isChapterHeading = (line: string): boolean =>
    /^(?:chương|phần|bài)\s+\d+\s*[:.-]/i.test(line.trim()) && line.trim().length <= 100;

  for (const rawLine of lines) {
    const line = rawLine.trim();
    if (!line) {
      if (currentBlock.length > 0) {
        blocks.push(currentBlock);
        currentBlock = [];
      }
      continue;
    }

    if (currentBlock.length === 0 && isChapterHeading(line)) {
      activeChapter = line;
      continue;
    }

    if (
      isQuestionHeader(line) &&
      currentBlock.length >= 2 &&
      currentBlock.some((l) =>
        /^[*+]?\s*[A-Fa-f][.):\-\s]|^[a-d][.)]\s|^(?:đáp án|answer|key|ans|lời giải|giải thích)\s*[:=]/i.test(l),
      )
    ) {
      blocks.push(currentBlock);
      currentBlock = [`__CHAPTER__:${activeChapter}`, line];
    } else {
      if (currentBlock.length === 0) {
        currentBlock.push(`__CHAPTER__:${activeChapter}`);
      }
      currentBlock.push(line);
    }
  }
  if (currentBlock.length > 0) {
    blocks.push(currentBlock);
  }

  const results: ParsedWordQuestionRow[] = [];

  blocks.forEach((rawLines, bIdx) => {
    let chapterCategory = defaultChapter;
    const bLines: string[] = [];
    for (const l of rawLines) {
      if (l.startsWith('__CHAPTER__:')) {
        chapterCategory = l.slice('__CHAPTER__:'.length).trim() || defaultChapter;
      } else {
        bLines.push(l);
      }
    }

    if (bLines.length === 0) return;

    let cloCode = '';
    let bloomLevel: BloomLevel | '' = '';
    let difficulty: DifficultyLevel = 'MEDIUM';
    let points = defaultPoints;
    let explanation = '';
    let explicitAnswer = '';
    let imageUrl: string | null = null;
    const stemLines: string[] = [];
    const parsedOptions: Array<{ label: string; text: string; starred: boolean }> = [];
    const tfStatements: Array<{ statement: string; answer: boolean | null }> = [];
    let readingExplanation = false;

    for (let i = 0; i < bLines.length; i += 1) {
      let line = bLines[i];

      // Trích xuất marker ảnh [[IMG:id]]
      const imgMatch = line.match(/\[\[IMG:([^\]]+)\]\]/);
      if (imgMatch) {
        const key = imgMatch[1].trim();
        if (imageMap[key]) {
          imageUrl = imageMap[key];
        } else if (key.startsWith('data:image/')) {
          imageUrl = key;
        }
        line = line.replace(/\[\[IMG:[^\]]+\]\]/g, '').trim();
        if (!line) continue;
      }

      // Trích xuất thẻ [CLO1], [Vận dụng], [0.5đ], [Chương ...]
      line = line.replace(/\[([^\]]{2,60})\]/g, (full, inner: string) => {
        const tag = inner.trim();
        const cloM = tag.match(/^(CLO\s*\d+(?:\.\d+)?)$/i);
        if (cloM) {
          cloCode = cloM[1].replace(/\s+/g, '').toUpperCase();
          return '';
        }
        const ptsM = tag.match(/^(\d+(?:[.,]\d+)?)\s*(?:đ|điểm|pt|pts)$/i);
        if (ptsM) {
          points = Number(ptsM[1].replace(',', '.')) || defaultPoints;
          return '';
        }
        const bloomMeta = parseBloomTag(tag);
        if (bloomMeta.bloom || bloomMeta.difficulty) {
          if (bloomMeta.bloom) bloomLevel = bloomMeta.bloom;
          if (bloomMeta.difficulty) difficulty = bloomMeta.difficulty;
          return '';
        }
        if (/^(?:chương|c\.?\d+)/i.test(tag)) {
          chapterCategory = tag;
          return '';
        }
        return full;
      }).trim();

      if (!line) continue;

      // Dòng lời giải / giải thích
      const expMatch = line.match(/^(?:lời giải|giải thích|hướng dẫn|explanation)\s*[:=]\s*(.*)$/i);
      if (expMatch) {
        readingExplanation = true;
        if (expMatch[1].trim()) {
          explanation = expMatch[1].trim();
        }
        continue;
      }

      // Dòng đáp án tường minh
      const ansMatch = line.match(/^(?:đáp án(?:\s*đúng)?|answer|key|ans|gợi ý)\s*[:=]\s*(.+)$/i);
      if (ansMatch) {
        readingExplanation = false;
        explicitAnswer = ansMatch[1].trim();
        continue;
      }

      if (readingExplanation) {
        explanation = explanation ? `${explanation}\n${line}` : line;
        continue;
      }

      // Mệnh đề Đúng/Sai dạng a) ... b) ... c) ... d) ...
      const tfMatch = line.match(/^([a-d])\)\s*(.+)$/i);
      if (tfMatch && parsedOptions.length === 0) {
        let stmtText = tfMatch[2].trim();
        let tfAns: boolean | null = null;
        const inlineTf = stmtText.match(/[([]\s*(đúng|sai|true|false|đ|s)\s*[)\]]\s*$/i);
        if (inlineTf) {
          tfAns = parseTrueFalseToken(inlineTf[1]);
          stmtText = stmtText.slice(0, inlineTf.index).trim();
        }
        tfStatements.push({ statement: stmtText, answer: tfAns });
        continue;
      }

      // Phương án A. B. C. D. (có thể kèm * hoặc + phía trước)
      const optMatch = line.match(/^([*+])?\s*([A-Fa-f])[.):\-\s]+(.+)$/);
      if (optMatch && (stemLines.length > 0 || parsedOptions.length > 0)) {
        const starred = Boolean(optMatch[1]);
        const label = optMatch[2].toUpperCase();
        const optText = optMatch[3].trim();
        parsedOptions.push({ label, text: optText, starred });
        continue;
      }

      // Xử lý nếu 2 phương án nằm cùng 1 dòng (A. ...   B. ...)
      if (
        (stemLines.length > 0 || parsedOptions.length > 0) &&
        /^[*+]?\s*A[.):]\s+.+\s{2,}[*+]?\s*B[.):]\s+/i.test(line)
      ) {
        const parts = line.split(/\s{2,}(?=[*+]?\s*[A-Fa-f][.):]\s+)/);
        let matchedAny = false;
        for (const part of parts) {
          const m = part.trim().match(/^([*+])?\s*([A-Fa-f])[.):\-\s]+(.+)$/);
          if (m) {
            parsedOptions.push({
              label: m[2].toUpperCase(),
              text: m[3].trim(),
              starred: Boolean(m[1]),
            });
            matchedAny = true;
          }
        }
        if (matchedAny) continue;
      }

      if (parsedOptions.length === 0 && tfStatements.length === 0) {
        // Làm sạch tiền tố "Câu 1:" ở dòng đầu tiên
        const cleaned =
          stemLines.length === 0
            ? line.replace(/^(?:câu\s*(?:hỏi\s*)?\d+|question\s*\d+|q\d+|\d+)\s*[.):\-/]\s*/i, '').trim()
            : line;
        if (cleaned) stemLines.push(cleaned);
      } else if (parsedOptions.length > 0) {
        parsedOptions[parsedOptions.length - 1].text += ` ${line}`;
      }
    }

    const content = stemLines.join('\n').trim();
    const rowNumber = bIdx + 1;
    const errors: string[] = [];

    if (!content) {
      errors.push(
        tx({
          vi: 'Thiếu nội dung câu hỏi.',
          en: 'Missing question content.',
          zh: '缺少题目内容。',
        }),
      );
      results.push({ rowNumber, status: 'ERROR', errors });
      return;
    }

    const qId = makeQuestionId(rowNumber);

    // 1. Dạng ĐÚNG / SAI (4 mệnh đề a, b, c, d)
    if (tfStatements.length >= 2) {
      if (explicitAnswer) {
        const tokens = explicitAnswer.split(/[,;\s|]+/).filter(Boolean);
        tokens.forEach((tok, idx) => {
          const cleanTok = tok.replace(/^[a-d][.):\-]/i, '');
          const val = parseTrueFalseToken(cleanTok);
          if (val !== null && tfStatements[idx] && tfStatements[idx].answer === null) {
            tfStatements[idx].answer = val;
          }
        });
      }
      const items: TrueFalseStatement[] = tfStatements.map((t, idx) => ({
        id: `tf_${idx + 1}`,
        statement: t.statement,
        answer: t.answer ?? true,
      }));
      const missingTf = tfStatements.some((t) => t.answer === null);
      if (missingTf && !explicitAnswer) {
        errors.push(
          tx({
            vi: 'Câu Đúng/Sai chưa chỉ rõ đáp án cho các ý a, b, c, d.',
            en: 'True/False question is missing answers for items a, b, c, d.',
            zh: '判断题未明确标注 a、b、c、d 各项的答案。',
          }),
        );
      }

      results.push({
        rowNumber,
        status: errors.length > 0 ? 'ERROR' : 'VALID',
        errors,
        question:
          errors.length === 0
            ? {
                id: qId,
                courseId: options.courseId,
                chapterCategory,
                difficulty,
                type: 'TRUE_FALSE',
                content,
                trueFalseItems: items,
                imageUrl,
                explanation: explanation || null,
                cloCode: cloCode || '',
                bloomLevel: bloomLevel || '',
                points,
              }
            : undefined,
      });
      return;
    }

    // 2. Dạng TRẮC NGHIỆM (SINGLE_CHOICE / MULTI_CHOICE)
    if (parsedOptions.length >= 2) {
      const qOptions: QuestionOption[] = parsedOptions.map((o, idx) => ({
        id: `opt_${idx + 1}`,
        text: o.text,
        pinLast: shouldAutoPinLastOption(o.text),
      }));

      const correctIds: string[] = [];
      parsedOptions.forEach((o, idx) => {
        if (o.starred) correctIds.push(`opt_${idx + 1}`);
      });

      if (correctIds.length === 0 && explicitAnswer) {
        const letterMatches = explicitAnswer.toUpperCase().match(/[A-F]/g) ?? [];
        for (const ch of letterMatches) {
          const foundIdx = parsedOptions.findIndex((o) => o.label === ch);
          if (foundIdx >= 0) {
            const id = `opt_${foundIdx + 1}`;
            if (!correctIds.includes(id)) correctIds.push(id);
          }
        }
      }

      if (correctIds.length === 0) {
        errors.push(
          tx({
            vi: 'Chưa xác định đáp án đúng (thêm * trước đáp án hoặc dòng "Đáp án: A").',
            en: 'Correct answer not specified (prefix * to option or add "Answer: A" line).',
            zh: '未指定正确答案（请在选项前加 * 或添加“答案: A”行）。',
          }),
        );
      }

      results.push({
        rowNumber,
        status: errors.length > 0 ? 'ERROR' : 'VALID',
        errors,
        question:
          errors.length === 0
            ? {
                id: qId,
                courseId: options.courseId,
                chapterCategory,
                difficulty,
                type: correctIds.length > 1 ? 'MULTI_CHOICE' : 'SINGLE_CHOICE',
                content,
                options: qOptions,
                correctOptionIds: correctIds,
                imageUrl,
                explanation: explanation || null,
                cloCode: cloCode || '',
                bloomLevel: bloomLevel || '',
                points,
              }
            : undefined,
      });
      return;
    }

    // 3. Dạng ĐIỀN KHUYẾT (___)
    const segments = splitFillInBlankSegments(content);
    if (segments.length > 1) {
      const blankCount = segments.length - 1;
      const ansParts = explicitAnswer
        ? explicitAnswer.split(';').map((s) => s.trim()).filter(Boolean)
        : [];
      if (ansParts.length === 0) {
        errors.push(
          tx({
            vi: 'Câu điền khuyết (___) thiếu dòng "Đáp án: ...".',
            en: 'Fill-in-the-blank (___) question is missing the "Answer: ..." line.',
            zh: '填空题（___）缺少“答案：...”行。',
          }),
        );
      }
      const blankSlots = Array.from({ length: blankCount }, (_, idx) => ({
        id: `blank_${idx + 1}`,
        index: idx + 1,
        acceptedAnswers: (ansParts[idx] ?? ansParts[0] ?? '')
          .split('|')
          .map((s) => s.trim())
          .filter(Boolean),
        caseSensitive: false,
      }));
      results.push({
        rowNumber,
        status: errors.length > 0 ? 'ERROR' : 'VALID',
        errors,
        question:
          errors.length === 0
            ? {
                id: qId,
                courseId: options.courseId,
                chapterCategory,
                difficulty,
                type: 'FILL_IN_BLANK',
                content,
                blankSlots,
                imageUrl,
                explanation: explanation || null,
                cloCode: cloCode || '',
                bloomLevel: bloomLevel || '',
                points,
              }
            : undefined,
      });
      return;
    }

    // 4. Dạng TỰ LUẬN NGẮN (ESSAY) nếu có gợi ý hoặc đề dài
    results.push({
      rowNumber,
      status: 'VALID',
      errors: [],
      question: {
        id: qId,
        courseId: options.courseId,
        chapterCategory,
        difficulty,
        type: 'ESSAY',
        content,
        sampleAnswer: explicitAnswer || explanation || '',
        maxChars: 500,
        gradingRubric: [],
        imageUrl,
        explanation: explanation || null,
        cloCode: cloCode || '',
        bloomLevel: bloomLevel || '',
        points,
      },
    });
  });

  return results;
}

/**
 * Nén ảnh nhúng trong .docx sang DataURL WebP/JPEG kích thước tối đa 880px để lưu nhẹ vào DB.
 */
async function compressImageBytesToDataUrl(bytes: Uint8Array, ext: string): Promise<string | null> {
  const mime =
    ext === 'png'
      ? 'image/png'
      : ext === 'webp'
        ? 'image/webp'
        : ext === 'gif'
          ? 'image/gif'
          : 'image/jpeg';

  const blob = new Blob([bytes.buffer.slice(bytes.byteOffset, bytes.byteOffset + bytes.byteLength) as ArrayBuffer], { type: mime });
  if (typeof document === 'undefined' || typeof createImageBitmap === 'undefined') {
    return null;
  }

  try {
    const bitmap = await createImageBitmap(blob);
    const maxDim = 880;
    const scale = Math.min(1, maxDim / Math.max(bitmap.width, bitmap.height));
    const width = Math.max(1, Math.round(bitmap.width * scale));
    const height = Math.max(1, Math.round(bitmap.height * scale));
    const canvas = document.createElement('canvas');
    canvas.width = width;
    canvas.height = height;
    const ctx = canvas.getContext('2d');
    if (!ctx) return null;
    ctx.drawImage(bitmap, 0, 0, width, height);
    bitmap.close();
    const webp = canvas.toDataURL('image/webp', 0.82);
    if (webp.startsWith('data:image/webp')) return webp;
    return canvas.toDataURL('image/jpeg', 0.82);
  } catch {
    return null;
  }
}

function getElementsByLocalName(root: Document | Element, localName: string): Element[] {
  const res: Element[] = [];
  const all = root.getElementsByTagName('*');
  for (let i = 0; i < all.length; i += 1) {
    if (all[i].localName === localName) {
      res.push(all[i]);
    }
  }
  return res;
}

/**
 * Đọc trực tiếp file Microsoft Word (.docx) hoàn toàn trên trình duyệt:
 * - Tự trích xuất nội dung văn bản, giữ xuống dòng từng đoạn
 * - Tự phát hiện đáp án đúng được gạch chân, tô màu đỏ/xanh, highlight, hoặc in đậm
 * - Tự trích xuất và nén ảnh đồ thị/minh họa nhúng trong tài liệu
 */
export async function parseDocxFileToQuestions(
  file: File,
  options: WordParseOptions,
): Promise<{ rows: ParsedWordQuestionRow[]; extractedText: string }> {
  const buf = new Uint8Array(await file.arrayBuffer());
  const archive = unzipSync(buf);

  const docEntry = archive['word/document.xml'];
  if (!docEntry) {
    throw new Error(
      tx({
        vi: 'File .docx không hợp lệ (không tìm thấy word/document.xml).',
        en: 'Invalid .docx file (word/document.xml not found).',
        zh: '无效的 .docx 文件（未找到 word/document.xml）。',
      }),
    );
  }

  const decoder = new TextDecoder('utf-8');
  const docXml = decoder.decode(docEntry);
  const parser = new DOMParser();
  const docDom = parser.parseFromString(docXml, 'application/xml');

  // Map rId -> media path -> compressed DataURL
  const relMap: Record<string, string> = {};
  const relsEntry = archive['word/_rels/document.xml.rels'];
  if (relsEntry) {
    const relsXml = decoder.decode(relsEntry);
    const relsDom = parser.parseFromString(relsXml, 'application/xml');
    const relEls = getElementsByLocalName(relsDom, 'Relationship');
    for (const rel of relEls) {
      const id = rel.getAttribute('Id') || '';
      const target = rel.getAttribute('Target') || '';
      if (id && target) {
        const cleanPath = target.startsWith('/') ? target.slice(1) : `word/${target.replace(/^\.\//, '')}`;
        relMap[id] = cleanPath;
      }
    }
  }

  const imageMap: Record<string, string> = {};
  for (const [rId, path] of Object.entries(relMap)) {
    const mediaBytes = archive[path];
    if (mediaBytes) {
      const ext = path.split('.').pop()?.toLowerCase() ?? 'png';
      const dataUrl = await compressImageBytesToDataUrl(mediaBytes, ext);
      if (dataUrl) {
        imageMap[rId] = dataUrl;
      }
    }
  }

  const paragraphs = getElementsByLocalName(docDom, 'p');
  const extractedLines: string[] = [];

  for (const p of paragraphs) {
    const runs = getElementsByLocalName(p, 'r');
    let lineText = '';
    let hasMarkedAnswerStyle = false;
    const embeddedImages: string[] = [];

    for (const r of runs) {
      // Kiểm tra ảnh trong run
      const blips = getElementsByLocalName(r, 'blip');
      for (const blip of blips) {
        const embedId =
          blip.getAttribute('r:embed') ||
          blip.getAttributeNS('http://schemas.openxmlformats.org/officeDocument/2006/relationships', 'embed');
        if (embedId && imageMap[embedId]) {
          embeddedImages.push(embedId);
        }
      }

      // Kiểm tra định dạng nhấn mạnh đáp án đúng (gạch chân, highlight, màu chữ khác đen)
      const rPr = getElementsByLocalName(r, 'rPr')[0];
      let runStyled = false;
      if (rPr) {
        const uEl = getElementsByLocalName(rPr, 'u')[0];
        const uVal = uEl?.getAttribute('w:val') || uEl?.getAttribute('val') || '';
        const hasUnderline = Boolean(uEl) && uVal !== 'none';

        const hlEl = getElementsByLocalName(rPr, 'highlight')[0];
        const hlVal = hlEl?.getAttribute('w:val') || hlEl?.getAttribute('val') || '';
        const hasHighlight = Boolean(hlEl) && hlVal !== 'none';

        const colorEl = getElementsByLocalName(rPr, 'color')[0];
        const colorVal = (colorEl?.getAttribute('w:val') || colorEl?.getAttribute('val') || '').toUpperCase();
        const hasColored =
          Boolean(colorVal) &&
          colorVal !== 'AUTO' &&
          colorVal !== '000000' &&
          colorVal !== '111111' &&
          colorVal !== '222222' &&
          colorVal !== '333333';

        if (hasUnderline || hasHighlight || hasColored) {
          runStyled = true;
        }
      }

      const texts = getElementsByLocalName(r, 't');
      let runText = '';
      for (const t of texts) {
        runText += t.textContent ?? '';
      }
      if (runStyled && runText.trim().length > 0) {
        hasMarkedAnswerStyle = true;
      }
      lineText += runText;
    }

    let finalLine = lineText.trim();
    if (
      hasMarkedAnswerStyle &&
      /^[A-Fa-f][.):]\s+/.test(finalLine) &&
      !finalLine.startsWith('*')
    ) {
      finalLine = `*${finalLine}`;
    }

    if (finalLine) {
      extractedLines.push(finalLine);
    }
    for (const rId of embeddedImages) {
      extractedLines.push(`[[IMG:${rId}]]`);
    }
  }

  const extractedText = extractedLines.join('\n');
  const rows = parseSmartQuestionText(extractedText, options, imageMap);
  return { rows, extractedText };
}
