type MathSegment =
  | { kind: 'text'; value: string }
  | { kind: 'math'; value: string; display: boolean };

function splitMathSegmentsPure(input: string): MathSegment[] {
  if (!input || !input.includes('$')) {
    return [{ kind: 'text', value: input }];
  }
  const segments: MathSegment[] = [];
  const regex = /\$\$([\s\S]+?)\$\$|\$(?!\s)([^\n$]+?)(?<!\s)\$/g;
  let lastIndex = 0;
  let match: RegExpExecArray | null;
  while ((match = regex.exec(input)) !== null) {
    const full = match[0];
    const displayExpr = match[1];
    const inlineExpr = match[2];
    if (inlineExpr !== undefined && /^\d+(?:[.,]\d+)?$/.test(inlineExpr.trim())) {
      continue;
    }
    if (match.index > lastIndex) {
      segments.push({ kind: 'text', value: input.slice(lastIndex, match.index) });
    }
    if (displayExpr !== undefined) {
      segments.push({ kind: 'math', value: displayExpr.trim(), display: true });
    } else if (inlineExpr !== undefined) {
      segments.push({ kind: 'math', value: inlineExpr.trim(), display: false });
    }
    lastIndex = match.index + full.length;
  }
  if (lastIndex < input.length) {
    segments.push({ kind: 'text', value: input.slice(lastIndex) });
  }
  return segments.length > 0 ? segments : [{ kind: 'text', value: input }];
}

export type RichCalloutVariant = 'NOTE' | 'TIP' | 'WARNING' | 'EXAMPLE' | 'QUOTE';

export type RichBlock =
  | { type: 'heading'; level: 1 | 2 | 3 | 4; text: string }
  | { type: 'callout'; variant: RichCalloutVariant; title?: string; lines: string[] }
  | { type: 'blockquote'; lines: string[] }
  | { type: 'ul'; items: string[] }
  | { type: 'ol'; items: string[] }
  | { type: 'table'; headers: string[]; rows: string[][] }
  | { type: 'hr' }
  | { type: 'code'; lang: string; code: string }
  | { type: 'paragraph'; text: string };

export type RichInlineNode =
  | { type: 'text'; value: string }
  | { type: 'math'; value: string; display: boolean }
  | { type: 'bold'; children: RichInlineNode[] }
  | { type: 'italic'; children: RichInlineNode[] }
  | { type: 'strike'; children: RichInlineNode[] }
  | { type: 'code'; value: string }
  | { type: 'link'; label: string; href: string };

/**
 * Kiểm tra URL an toàn (chỉ cho phép http://, https://, mailto:).
 * Chặn tuyệt đối javascript:, data:, vbscript: để chống XSS.
 */
export function isSafeRichUrl(rawUrl: string): boolean {
  const trimmed = rawUrl.trim();
  if (!trimmed) return false;
  return /^(https?:\/\/|mailto:)/i.test(trimmed);
}

/**
 * Tách một dòng bảng Markdown `| a | b |` thành mảng ô.
 */
function parseTableRow(line: string): string[] {
  const trimmed = line.trim().replace(/^\|/, '').replace(/\|$/, '');
  return trimmed.split('|').map((cell) => cell.trim());
}

function isTableSeparator(line: string): boolean {
  const trimmed = line.trim();
  if (!trimmed.includes('|') || !trimmed.includes('-')) return false;
  const cells = parseTableRow(trimmed);
  return cells.length > 0 && cells.every((c) => /^:?-{3,}:?$/.test(c));
}

/**
 * Phân tích văn bản bài giảng (Markdown + KaTeX + tương thích văn bản thuần cũ)
 * thành danh sách các khối (RichBlock) có cấu trúc.
 */
export function parseRichBlocks(raw: string): RichBlock[] {
  if (!raw || !raw.trim()) return [];
  const normalized = raw.replace(/\r\n?/g, '\n');
  const lines = normalized.split('\n');
  const blocks: RichBlock[] = [];

  let i = 0;
  while (i < lines.length) {
    const line = lines[i];
    const trimmed = line.trim();

    // Bỏ qua dòng trống
    if (!trimmed) {
      i++;
      continue;
    }

    // 0. Khối mã lập trình ```solidity ... ``` (giữ nguyên khoảng trắng, không phân tích Markdown bên trong)
    const fenceMatch = trimmed.match(/^```([\w+-]*)$/);
    if (fenceMatch) {
      const codeLines: string[] = [];
      i++;
      while (i < lines.length && lines[i].trim() !== '```') {
        codeLines.push(lines[i]);
        i++;
      }
      i++; // bỏ qua dòng đóng khối
      blocks.push({ type: 'code', lang: fenceMatch[1], code: codeLines.join('\n') });
      continue;
    }

    // 1. Đường kẻ ngang --- hoặc ***
    if (/^(?:---+|\*\*\*+)$/.test(trimmed)) {
      blocks.push({ type: 'hr' });
      i++;
      continue;
    }

    // 2. Tiêu đề Markdown (# .. ####)
    const headingMatch = trimmed.match(/^(#{1,4})\s+(.+)$/);
    if (headingMatch) {
      blocks.push({
        type: 'heading',
        level: headingMatch[1].length as 1 | 2 | 3 | 4,
        text: headingMatch[2].trim(),
      });
      i++;
      continue;
    }

    // 3. Blockquote / Callout (> [!TIP] ... hoặc > ...)
    if (/^>\s?/.test(trimmed)) {
      const quoteLines: string[] = [];
      while (i < lines.length && /^>\s?/.test(lines[i].trim())) {
        quoteLines.push(lines[i].trim().replace(/^>\s?/, ''));
        i++;
      }
      const firstLine = quoteLines[0] || '';
      const calloutMatch = firstLine.match(/^\[!(NOTE|TIP|WARNING|EXAMPLE|QUOTE)\]\s*(.*)$/i);
      if (calloutMatch) {
        const variant = calloutMatch[1].toUpperCase() as RichCalloutVariant;
        const customTitle = calloutMatch[2]?.trim() || undefined;
        const bodyLines = quoteLines.slice(1);
        blocks.push({
          type: 'callout',
          variant,
          title: customTitle,
          lines: bodyLines.length > 0 ? bodyLines : customTitle ? [] : [''],
        });
      } else {
        blocks.push({ type: 'blockquote', lines: quoteLines });
      }
      continue;
    }

    // 4. Bảng Markdown (dòng header có `|` và dòng kế tiếp là separator `|---|`)
    if (trimmed.includes('|') && i + 1 < lines.length && isTableSeparator(lines[i + 1])) {
      const headers = parseTableRow(trimmed);
      i += 2; // bỏ qua header và separator
      const rows: string[][] = [];
      while (i < lines.length) {
        const rowLine = lines[i].trim();
        if (!rowLine || !rowLine.includes('|')) break;
        rows.push(parseTableRow(rowLine));
        i++;
      }
      blocks.push({ type: 'table', headers, rows });
      continue;
    }

    // 5. Danh sách không thứ tự (- , * , • )
    if (/^(?:[-*•])\s+/.test(trimmed)) {
      const items: string[] = [];
      while (i < lines.length && /^(?:[-*•])\s+/.test(lines[i].trim())) {
        items.push(lines[i].trim().replace(/^(?:[-*•])\s+/, ''));
        i++;
      }
      blocks.push({ type: 'ul', items });
      continue;
    }

    // 6. Danh sách có thứ tự (1. , 2. ) hoặc đề mục đánh số kiểu giáo trình ("1. Khái niệm...:")
    if (/^\d+\.\s+/.test(trimmed)) {
      const nextNonEmpty = lines[i + 1]?.trim() || '';
      const looksLikeLegacySectionHeading =
        /^\d+\.\s+.+:\s*$/.test(trimmed) && !/^\d+\.\s+/.test(nextNonEmpty);

      if (looksLikeLegacySectionHeading) {
        blocks.push({
          type: 'heading',
          level: 3,
          text: trimmed.replace(/:\s*$/, ''),
        });
        i++;
        continue;
      }

      const items: string[] = [];
      while (i < lines.length && /^\d+\.\s+/.test(lines[i].trim())) {
        items.push(lines[i].trim().replace(/^\d+\.\s+/, ''));
        i++;
      }
      blocks.push({ type: 'ol', items });
      continue;
    }

    // 7. Đoạn văn bản thường (gom các dòng liên tiếp không phải cú pháp block khác)
    const paraLines: string[] = [];
    while (i < lines.length) {
      const cur = lines[i].trim();
      if (
        !cur ||
        /^```[\w+-]*$/.test(cur) ||
        /^(?:---+|\*\*\*+)$/.test(cur) ||
        /^#{1,4}\s+/.test(cur) ||
        /^>\s?/.test(cur) ||
        /^(?:[-*•])\s+/.test(cur) ||
        /^\d+\.\s+/.test(cur) ||
        (cur.includes('|') && i + 1 < lines.length && isTableSeparator(lines[i + 1]))
      ) {
        break;
      }
      paraLines.push(lines[i]);
      i++;
    }
    blocks.push({ type: 'paragraph', text: paraLines.join('\n') });
  }

  return blocks;
}

/**
 * Phân tích định dạng inline trên đoạn văn bản KHÔNG chứa công thức KaTeX.
 * Hỗ trợ: `code`, [label](url), URL trần https://..., **bold**, __bold__, ~~strike~~, *italic*, _italic_.
 */
function parsePlainInline(text: string, depth = 0): RichInlineNode[] {
  if (!text) return [];
  if (depth > 3) return [{ type: 'text', value: text }];

  const nodes: RichInlineNode[] = [];
  const tokenRegex =
    /`([^`\n]+)`|\[([^\]\n]+)\]\(([^)\s]+)\)|\*\*([^\n*]+(?:\*(?!\*)[^\n*]*)*)\*\*|__([^\n_]+(?:_(?!_)[^\n_]*)*)__|~~([^\n~]+)~~|\*(?!\s)([^\n*]+?)(?<!\s)\*|(?:^|(?<=[\s(\[“"']))_(?!\s)([^\n_]+?)(?<!\s)_(?=$|[\s.,;:!?)\]”"'])|(https?:\/\/[^\s<>()]+)/g;

  let lastIndex = 0;
  let match: RegExpExecArray | null;

  while ((match = tokenRegex.exec(text)) !== null) {
    if (match.index > lastIndex) {
      nodes.push({ type: 'text', value: text.slice(lastIndex, match.index) });
    }

    const [
      full,
      codeVal,
      linkLabel,
      linkHref,
      boldStar,
      boldUnder,
      strikeVal,
      italicStar,
      italicUnder,
      bareUrl,
    ] = match;

    if (codeVal !== undefined) {
      nodes.push({ type: 'code', value: codeVal });
    } else if (linkLabel !== undefined && linkHref !== undefined) {
      if (isSafeRichUrl(linkHref)) {
        nodes.push({ type: 'link', label: linkLabel.trim(), href: linkHref.trim() });
      } else {
        nodes.push({ type: 'text', value: linkLabel });
      }
    } else if (boldStar !== undefined || boldUnder !== undefined) {
      const inner = boldStar ?? boldUnder ?? '';
      nodes.push({ type: 'bold', children: parsePlainInline(inner, depth + 1) });
    } else if (strikeVal !== undefined) {
      nodes.push({ type: 'strike', children: parsePlainInline(strikeVal, depth + 1) });
    } else if (italicStar !== undefined || italicUnder !== undefined) {
      const inner = italicStar ?? italicUnder ?? '';
      nodes.push({ type: 'italic', children: parsePlainInline(inner, depth + 1) });
    } else if (bareUrl !== undefined) {
      const cleaned = bareUrl.replace(/[.,;:!?]+$/, '');
      const trailing = bareUrl.slice(cleaned.length);
      if (isSafeRichUrl(cleaned)) {
        nodes.push({ type: 'link', label: cleaned, href: cleaned });
      } else {
        nodes.push({ type: 'text', value: cleaned });
      }
      if (trailing) {
        nodes.push({ type: 'text', value: trailing });
      }
    } else {
      nodes.push({ type: 'text', value: full });
    }

    lastIndex = match.index + full.length;
  }

  if (lastIndex < text.length) {
    nodes.push({ type: 'text', value: text.slice(lastIndex) });
  }

  return nodes;
}

/**
 * Tách KaTeX ($...$ và $$...$$) trước để bảo toàn ký tự `_` và `*` trong công thức toán,
 * sau đó mới phân tích Markdown inline trên các đoạn văn bản thường.
 */
export function parseRichInline(input: string): RichInlineNode[] {
  if (!input) return [];
  const mathSegments = splitMathSegmentsPure(input);
  const result: RichInlineNode[] = [];
  for (const seg of mathSegments) {
    if (seg.kind === 'math') {
      result.push({ type: 'math', value: seg.value, display: seg.display });
    } else {
      result.push(...parsePlainInline(seg.value));
    }
  }
  return result;
}
