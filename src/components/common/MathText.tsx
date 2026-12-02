import React, { useMemo } from 'react';
import katex from 'katex';
import 'katex/dist/katex.min.css';

interface MathTextProps {
  text: string;
  className?: string;
}

type Segment =
  | { kind: 'text'; value: string }
  | { kind: 'math'; value: string; display: boolean };

/**
 * Tách văn bản thuần và biểu thức LaTeX ($...$ hoặc $$...$$).
 * Tránh bắt nhầm ký hiệu tiền tệ đơn lẻ như "$100" hoặc "$ 50".
 */
export function splitMathSegments(input: string): Segment[] {
  if (!input || !input.includes('$')) {
    return [{ kind: 'text', value: input }];
  }

  const segments: Segment[] = [];
  // Match $$...$$ (display) hoặc $...$ (inline, không bắt đầu bằng khoảng trắng, không chứa xuống dòng)
  const regex = /\$\$([\s\S]+?)\$\$|\$(?!\s)([^\n$]+?)(?<!\s)\$/g;
  let lastIndex = 0;
  let match: RegExpExecArray | null;

  while ((match = regex.exec(input)) !== null) {
    const full = match[0];
    const displayExpr = match[1];
    const inlineExpr = match[2];

    // Bỏ qua nếu là số tiền thuần túy kiểu $100$ hoặc không giống biểu thức toán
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

export const MathText: React.FC<MathTextProps> = ({ text, className = '' }) => {
  const segments = useMemo(() => splitMathSegments(text), [text]);

  if (segments.length === 1 && segments[0].kind === 'text') {
    return <span className={className}>{text}</span>;
  }

  return (
    <span className={className}>
      {segments.map((seg, idx) => {
        if (seg.kind === 'text') {
          return <React.Fragment key={idx}>{seg.value}</React.Fragment>;
        }
        const html = katex.renderToString(seg.value, {
          displayMode: seg.display,
          throwOnError: false,
          strict: false,
        });
        return (
          <span
            key={idx}
            className={seg.display ? 'block my-2 overflow-x-auto text-center' : 'inline-block align-middle mx-0.5'}
            dangerouslySetInnerHTML={{ __html: html }}
          />
        );
      })}
    </span>
  );
};
