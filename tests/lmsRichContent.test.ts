import test from 'node:test';
import assert from 'node:assert/strict';
import {
  isSafeRichUrl,
  parseRichBlocks,
  parseRichInline,
} from '../src/utils/lmsRichContentParser.ts';

test('isSafeRichUrl allows http/https/mailto and blocks XSS schemes', () => {
  assert.equal(isSafeRichUrl('https://openstax.org/details/books/principles-microeconomics-3e'), true);
  assert.equal(isSafeRichUrl('http://example.com/doc'), true);
  assert.equal(isSafeRichUrl('mailto:info.vneconomics@gmail.com'), true);
  assert.equal(isSafeRichUrl('javascript:alert(1)'), false);
  assert.equal(isSafeRichUrl('data:text/html,<script>alert(1)</script>'), false);
  assert.equal(isSafeRichUrl('   '), false);
});

test('parseRichBlocks parses headings, callouts, blockquotes, lists, tables, hr, and legacy headings', () => {
  const md = [
    '## 1. Khái niệm cốt lõi',
    '> *"Kinh tế học là khoa học về sự lựa chọn."* — Mankiw',
    '',
    '> [!EXAMPLE] Ví dụ tính toán',
    '> Chi phí cơ hội là $30 / 15 = 2$ áo.',
    '',
    '> [!WARNING] Lỗi hay gặp khi thi',
    '> Đừng nhầm điểm bên trong PPF với điểm bất khả thi.',
    '',
    '- **Ý thứ nhất** (*First point*)',
    '• Ý thứ hai',
    '',
    '| Tiêu chí | A | B |',
    '| :--- | :--- | :--- |',
    '| Bản chất | Thực chứng | Chuẩn tắc |',
    '',
    '---',
    '1. Mục đánh số kiểu cũ:',
    '• Dòng con 1',
  ].join('\n');

  const blocks = parseRichBlocks(md);
  assert.equal(blocks[0]?.type, 'heading');
  assert.equal(blocks[0]?.type === 'heading' ? blocks[0].level : 0, 2);

  assert.equal(blocks[1]?.type, 'blockquote');

  assert.equal(blocks[2]?.type, 'callout');
  assert.equal(blocks[2]?.type === 'callout' ? blocks[2].variant : '', 'EXAMPLE');
  assert.equal(blocks[2]?.type === 'callout' ? blocks[2].title : '', 'Ví dụ tính toán');

  assert.equal(blocks[3]?.type, 'callout');
  assert.equal(blocks[3]?.type === 'callout' ? blocks[3].variant : '', 'WARNING');

  assert.equal(blocks[4]?.type, 'ul');
  assert.equal(blocks[4]?.type === 'ul' ? blocks[4].items.length : 0, 2);

  assert.equal(blocks[5]?.type, 'table');
  assert.equal(blocks[5]?.type === 'table' ? blocks[5].headers.length : 0, 3);
  assert.equal(blocks[5]?.type === 'table' ? blocks[5].rows.length : 0, 1);

  assert.equal(blocks[6]?.type, 'hr');

  assert.equal(blocks[7]?.type, 'heading');
  assert.equal(blocks[7]?.type === 'heading' ? blocks[7].text : '', '1. Mục đánh số kiểu cũ');
  assert.equal(blocks[8]?.type, 'ul');
});

test('parseRichInline preserves LaTeX formulas while parsing bold, italic, code, and safe links', () => {
  const text =
    'Công thức **$Q_d = a - bP$** (*Demand*) dùng hàm `SLOPE()` và xem [OpenStax 3e](https://openstax.org/) hoặc [XSS](javascript:alert(1)).';
  const nodes = parseRichInline(text);

  // Math segment must stay intact (underscores inside $Q_d$ must not trigger italic)
  const mathNode = nodes.find((n) => n.type === 'math');
  assert.ok(mathNode, 'Expected a math node');
  assert.equal(mathNode.value, 'Q_d = a - bP');

  const italicNode = nodes.find((n) => n.type === 'italic');
  assert.ok(italicNode, 'Expected an italic node');

  const codeNode = nodes.find((n) => n.type === 'code');
  assert.ok(codeNode && codeNode.value === 'SLOPE()');

  const linkNodes = nodes.filter((n) => n.type === 'link');
  assert.equal(linkNodes.length, 1);
  assert.equal(linkNodes[0].label, 'OpenStax 3e');
  assert.equal(linkNodes[0].href, 'https://openstax.org/');

  // Unsafe javascript: link must NOT become a link node
  const hasUnsafe = nodes.some((n) => n.type === 'link' && n.href.startsWith('javascript:'));
  assert.equal(hasUnsafe, false);
});

test('parseRichBlocks keeps fenced code blocks verbatim', () => {
  const blocks = parseRichBlocks(
    'Đoạn mở đầu\n```solidity\n// SPDX-License-Identifier: MIT\n\ncontract A {\n    uint256 x = 10 ** 18; // $a$ **b**\n}\n```\n- Ý sau khối mã',
  );
  assert.deepEqual(blocks.map((b) => b.type), ['paragraph', 'code', 'ul']);
  assert.deepEqual(blocks[1], {
    type: 'code',
    lang: 'solidity',
    code: '// SPDX-License-Identifier: MIT\n\ncontract A {\n    uint256 x = 10 ** 18; // $a$ **b**\n}',
  });
});
