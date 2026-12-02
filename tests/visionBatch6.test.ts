import test from 'node:test';
import assert from 'node:assert/strict';
import {
  detectMultipleQrCardsInImageData,
  formatQrVotingCardPayload,
  parseQrVotingCardPayload,
  resolveQrCardChoiceFromCorners,
} from '../src/utils/qrVotingCards.ts';
import {
  applyHomography,
  computeHomography,
  findFourCornerFiducials,
  getOmrCanonicalLayout,
  gradeOmrSheetFromGrayscale,
  parseOmrQrMetadata,
} from '../src/utils/omrVisionEngine.ts';
import type { PaperExamVariant } from '../src/utils/paperExamDocxExporter.ts';

test('QR Voting Card payload formatting, parsing & 4-way orientation resolution', () => {
  assert.equal(formatQrVotingCardPayload(7), 'VNEQ:07');
  assert.equal(parseQrVotingCardPayload('vneq:07'), 7);
  assert.equal(parseQrVotingCardPayload('https://example.com'), null);

  // A: topLeft -> topRight points right (0 deg)
  assert.equal(resolveQrCardChoiceFromCorners({ x: 100, y: 100 }, { x: 200, y: 102 }), 'A');
  // B: rotated 90 deg CCW so B is at top -> vector points UP (-90 deg)
  assert.equal(resolveQrCardChoiceFromCorners({ x: 100, y: 200 }, { x: 100, y: 100 }), 'B');
  // C: rotated 180 deg -> vector points LEFT (180 deg)
  assert.equal(resolveQrCardChoiceFromCorners({ x: 200, y: 100 }, { x: 100, y: 100 }), 'C');
  // D: rotated 90 deg CW -> vector points DOWN (+90 deg)
  assert.equal(resolveQrCardChoiceFromCorners({ x: 100, y: 100 }, { x: 100, y: 200 }), 'D');
});

test('Multi-card QR detection masks found cards and returns all cards sorted', () => {
  const w = 400;
  const h = 300;
  const buf = new Uint8ClampedArray(w * h * 4).fill(255);

  const mockCards = [
    {
      data: 'VNEQ:12',
      location: {
        topLeftCorner: { x: 20, y: 20 },
        topRightCorner: { x: 80, y: 20 },
        bottomRightCorner: { x: 80, y: 80 },
        bottomLeftCorner: { x: 20, y: 80 },
      },
    },
    {
      data: 'VNEQ:03',
      location: {
        topLeftCorner: { x: 220, y: 180 },
        topRightCorner: { x: 220, y: 120 },
        bottomRightCorner: { x: 280, y: 120 },
        bottomLeftCorner: { x: 280, y: 180 },
      },
    },
  ];

  // Mark card centers dark in buffer so masking clears them
  for (const c of mockCards) {
    const cx = Math.round(
      (c.location.topLeftCorner.x + c.location.bottomRightCorner.x) / 2,
    );
    const cy = Math.round(
      (c.location.topLeftCorner.y + c.location.bottomRightCorner.y) / 2,
    );
    buf[(cy * w + cx) * 4] = 0;
  }

  const fakeScan = (data: Uint8ClampedArray, width: number) => {
    for (const c of mockCards) {
      const cx = Math.round(
        (c.location.topLeftCorner.x + c.location.bottomRightCorner.x) / 2,
      );
      const cy = Math.round(
        (c.location.topLeftCorner.y + c.location.bottomRightCorner.y) / 2,
      );
      if (data[(cy * width + cx) * 4] === 0) {
        return c;
      }
    }
    return null;
  };

  const detected = detectMultipleQrCardsInImageData(buf, w, h, fakeScan, 10);
  assert.equal(detected.length, 2);
  assert.equal(detected[0].cardNumber, 3);
  assert.equal(detected[0].choice, 'B');
  assert.equal(detected[1].cardNumber, 12);
  assert.equal(detected[1].choice, 'A');
});

test('OMR Homography + Fiducial Detection + Bubble Grading on synthetic A4 sheet', () => {
  const meta = parseOmrQrMetadata(
    JSON.stringify({ v: 1, examId: 'ex1', codes: ['101'], mcq: 20, size: 'A4' }),
  );
  assert.ok(meta);
  assert.equal(meta.examId, 'ex1');

  const layout = getOmrCanonicalLayout('A4', 20);
  const w = layout.width;
  const h = layout.height;
  const gray = new Uint8Array(w * h).fill(245);

  const fillSquare = (cx: number, cy: number, half: number) => {
    for (let y = Math.round(cy - half); y <= Math.round(cy + half); y += 1) {
      for (let x = Math.round(cx - half); x <= Math.round(cx + half); x += 1) {
        if (x >= 0 && x < w && y >= 0 && y < h) gray[y * w + x] = 10;
      }
    }
  };
  const fillCircle = (cx: number, cy: number, r: number) => {
    const rSq = r * r;
    for (let y = Math.round(cy - r); y <= Math.round(cy + r); y += 1) {
      for (let x = Math.round(cx - r); x <= Math.round(cx + r); x += 1) {
        if ((x - cx) * (x - cx) + (y - cy) * (y - cy) <= rSq && x >= 0 && x < w && y >= 0 && y < h) {
          gray[y * w + x] = 20;
        }
      }
    }
  };

  // Draw 4 corner fiducials (marker = 0.03 * w ≈ 50px -> half = 25)
  const halfMarker = Math.round(w * 0.015);
  for (const f of layout.fiducials) {
    fillSquare(f.x, f.y, halfMarker);
  }

  // Fill SBD: 20261234
  const sbdDigits = '20261234'.split('').map(Number);
  sbdDigits.forEach((d, colIdx) => {
    const cell = layout.sbdColumns[colIdx][d];
    fillCircle(cell.cx, cell.cy, cell.r);
  });

  // Fill Exam Code: 101
  [1, 0, 1].forEach((d, colIdx) => {
    const cell = layout.examCodeColumns[colIdx][d];
    fillCircle(cell.cx, cell.cy, cell.r);
  });

  // Fill 10 answers: A, B, C, D, A, B, C, D, A, B
  const chosen: Array<'A' | 'B' | 'C' | 'D'> = ['A', 'B', 'C', 'D', 'A', 'B', 'C', 'D', 'A', 'B'];
  chosen.forEach((ltr, idx) => {
    const q = layout.questions[idx];
    const b = q.bubbles.find((item) => item.letter === ltr)!;
    fillCircle(b.cx, b.cy, b.r);
  });

  const detectedCorners = findFourCornerFiducials(gray, w, h);
  assert.ok(detectedCorners, 'Should detect all 4 corner fiducial markers');

  const H = computeHomography(layout.fiducials, detectedCorners);
  assert.ok(H);
  const mappedTL = applyHomography(H, layout.fiducials[0].x, layout.fiducials[0].y);
  assert.ok(Math.abs(mappedTL.x - detectedCorners[0].x) < 0.5);

  const variant: PaperExamVariant = {
    code: '101',
    part1Count: 10,
    part2Count: 0,
    part3Count: 0,
    items: chosen.map((ltr, idx) => ({
      displayNumber: idx + 1,
      part: 1,
      question: { id: `q_${idx + 1}` } as never,
      snapshot: {} as never,
      renderedContent: '',
      orderedOptions: [],
      orderedTfItems: [],
      // Make Q10 deliberately wrong ('A' instead of 'B') -> 9/10
      answerKeyText: idx === 9 ? 'A' : ltr,
      shortAnswerKey: '',
    })),
  };

  const result = gradeOmrSheetFromGrayscale({
    gray,
    width: w,
    height: h,
    corners: detectedCorners,
    size: 'A4',
    maxMcq: 20,
    variants: [variant],
  });

  assert.ok(result);
  assert.equal(result.studentCode, '20261234');
  assert.equal(result.examCode, '101');
  assert.equal(result.correctCount, 9);
  assert.equal(result.totalQuestions, 10);
  assert.equal(result.score10, 9);
});
