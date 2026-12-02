import type { PaperExamVariant } from './paperExamDocxExporter.ts';
import type { Point2D } from './qrVotingCards.ts';

export interface OmrQrMetadata {
  v: number;
  examId: string;
  codes: string[];
  mcq: number;
  size: 'A4' | 'A5';
}

export interface OmrCanonicalLayout {
  width: number;
  height: number;
  scale: number;
  fiducials: [Point2D, Point2D, Point2D, Point2D]; // TL, TR, BL, BR centers
  sbdColumns: Array<Array<{ digit: number; cx: number; cy: number; r: number }>>;
  examCodeColumns: Array<Array<{ digit: number; cx: number; cy: number; r: number }>>;
  questions: Array<{
    questionNumber: number;
    bubbles: Array<{ letter: 'A' | 'B' | 'C' | 'D'; cx: number; cy: number; r: number }>;
  }>;
}

export interface OmrGradedItem {
  questionNumber: number;
  selectedLetter: 'A' | 'B' | 'C' | 'D' | null;
  isAmbiguous: boolean;
  correctLetter: 'A' | 'B' | 'C' | 'D' | null;
  isCorrect: boolean;
  selectedCenter?: Point2D;
  correctCenter?: Point2D;
  darknessScores: Record<'A' | 'B' | 'C' | 'D', number>;
}

export interface OmrScanResult {
  studentCode: string;
  examCode: string;
  totalQuestions: number;
  correctCount: number;
  score10: number;
  ambiguousQuestions: number[];
  gradedItems: OmrGradedItem[];
  homography: number[]; // 9 elements mapping canonical -> image
  canonicalWidth: number;
  canonicalHeight: number;
}

/**
 * Parses the metadata QR embedded at the top-right of Batch 2 OMR sheets.
 */
export function parseOmrQrMetadata(raw: string): OmrQrMetadata | null {
  try {
    const parsed = JSON.parse(raw) as Partial<OmrQrMetadata>;
    if (!parsed || typeof parsed.examId !== 'string' || !Array.isArray(parsed.codes)) {
      return null;
    }
    return {
      v: Number(parsed.v ?? 1),
      examId: parsed.examId,
      codes: parsed.codes.map(String),
      mcq: Math.max(10, Math.min(60, Number(parsed.mcq ?? 40))),
      size: parsed.size === 'A5' ? 'A5' : 'A4',
    };
  } catch {
    return null;
  }
}

/**
 * Returns the exact canonical coordinates matching `renderOmrSheetPngDataUrl`
 * in `paperExamDocxExporter.ts`.
 */
export function getOmrCanonicalLayout(
  size: 'A4' | 'A5',
  maxMcq: number,
): OmrCanonicalLayout {
  const isA5 = size === 'A5';
  const width = isA5 ? 1166 : 1654;
  const height = isA5 ? 1654 : 2339;
  const scale = isA5 ? 0.72 : 1;

  const padX = Math.round(width * 0.045);
  const padY = Math.round(height * 0.035);
  const marker = Math.round(width * 0.03);
  const halfM = marker / 2;

  const fiducials: [Point2D, Point2D, Point2D, Point2D] = [
    { x: padX + halfM, y: padY + halfM },
    { x: width - padX - marker + halfM, y: padY + halfM },
    { x: padX + halfM, y: height - padY - marker + halfM },
    { x: width - padX - marker + halfM, y: height - padY - marker + halfM },
  ];

  const innerLeft = padX + marker + 34;
  const innerRight = width - (padX + marker + 34);
  const innerTop = padY + marker + 34;

  const gridTop = innerTop + Math.round(175 * scale);
  const bubbleR = Math.round(11 * scale);
  const colStep = Math.round(30 * scale);
  const rowStep = Math.round(28 * scale);

  const buildDigitGrid = (startX: number, cols: number) => {
    const out: Array<Array<{ digit: number; cx: number; cy: number; r: number }>> = [];
    for (let c = 0; c < cols; c += 1) {
      const colDigits: Array<{ digit: number; cx: number; cy: number; r: number }> = [];
      const cx = startX + c * colStep + (colStep - 6) / 2;
      for (let d = 0; d <= 9; d += 1) {
        const cy = gridTop + Math.round(46 * scale) + d * rowStep;
        colDigits.push({ digit: d, cx, cy, r: bubbleR });
      }
      out.push(colDigits);
    }
    return out;
  };

  const sbdColumns = buildDigitGrid(innerLeft + 10, 8);
  const examCodeColumns = buildDigitGrid(innerLeft + Math.round(320 * scale), 3);

  const ansTop = gridTop + Math.round(355 * scale);
  const totalMcqSlots = Math.min(60, Math.max(20, Math.ceil(maxMcq / 10) * 10));
  const numCols = 3;
  const rowsPerCol = Math.ceil(totalMcqSlots / numCols);
  const blockWidth = Math.floor((innerRight - innerLeft - 40) / numCols);
  const ansRowStep = Math.round(44 * scale);
  const letters: Array<'A' | 'B' | 'C' | 'D'> = ['A', 'B', 'C', 'D'];

  const questions: OmrCanonicalLayout['questions'] = [];
  for (let col = 0; col < numCols; col += 1) {
    const bx = innerLeft + col * (blockWidth + 20);
    for (let r = 0; r < rowsPerCol; r += 1) {
      const qNum = col * rowsPerCol + r + 1;
      if (qNum > totalMcqSlots) break;
      const cy = ansTop + 26 + r * ansRowStep;
      const bubbles = letters.map((letter, li) => ({
        letter,
        cx: bx + Math.round(76 * scale) + li * Math.round(54 * scale),
        cy,
        r: bubbleR + 1,
      }));
      questions.push({ questionNumber: qNum, bubbles });
    }
  }

  questions.sort((a, b) => a.questionNumber - b.questionNumber);

  return {
    width,
    height,
    scale,
    fiducials,
    sbdColumns,
    examCodeColumns,
    questions,
  };
}

/**
 * Solves an 8x8 linear system to compute the projective homography mapping
 * canonical (x, y) -> observed image (u, v).
 */
export function computeHomography(
  srcPts: [Point2D, Point2D, Point2D, Point2D],
  dstPts: [Point2D, Point2D, Point2D, Point2D],
): number[] | null {
  const A: number[][] = [];
  const b: number[] = [];

  for (let i = 0; i < 4; i += 1) {
    const { x, y } = srcPts[i];
    const { x: u, y: v } = dstPts[i];
    A.push([x, y, 1, 0, 0, 0, -u * x, -u * y]);
    b.push(u);
    A.push([0, 0, 0, x, y, 1, -v * x, -v * y]);
    b.push(v);
  }

  const n = 8;
  for (let col = 0; col < n; col += 1) {
    let maxRow = col;
    let maxVal = Math.abs(A[col][col]);
    for (let row = col + 1; row < n; row += 1) {
      const val = Math.abs(A[row][col]);
      if (val > maxVal) {
        maxVal = val;
        maxRow = row;
      }
    }
    if (maxVal < 1e-9) return null;

    if (maxRow !== col) {
      [A[col], A[maxRow]] = [A[maxRow], A[col]];
      [b[col], b[maxRow]] = [b[maxRow], b[col]];
    }

    const pivot = A[col][col];
    for (let j = col; j < n; j += 1) A[col][j] /= pivot;
    b[col] /= pivot;

    for (let row = 0; row < n; row += 1) {
      if (row === col) continue;
      const factor = A[row][col];
      if (factor === 0) continue;
      for (let j = col; j < n; j += 1) {
        A[row][j] -= factor * A[col][j];
      }
      b[row] -= factor * b[col];
    }
  }

  return [b[0], b[1], b[2], b[3], b[4], b[5], b[6], b[7], 1];
}

export function applyHomography(H: number[], x: number, y: number): Point2D {
  const denom = H[6] * x + H[7] * y + H[8];
  if (Math.abs(denom) < 1e-9) return { x: 0, y: 0 };
  return {
    x: (H[0] * x + H[1] * y + H[2]) / denom,
    y: (H[3] * x + H[4] * y + H[5]) / denom,
  };
}

/**
 * Converts RGBA ImageData buffer into 8-bit grayscale array.
 */
export function rgbaToGrayscale(data: Uint8ClampedArray, width: number, height: number): Uint8Array {
  const gray = new Uint8Array(width * height);
  for (let i = 0, p = 0; i < gray.length; i += 1, p += 4) {
    gray[i] = Math.round(0.299 * data[p] + 0.587 * data[p + 1] + 0.114 * data[p + 2]);
  }
  return gray;
}

/**
 * Finds the 4 black square fiducial markers near the corners of the OMR sheet.
 * Uses adaptive dark-pixel thresholding + connected-component bounding/area filtering.
 */
export function findFourCornerFiducials(
  gray: Uint8Array,
  width: number,
  height: number,
): [Point2D, Point2D, Point2D, Point2D] | null {
  const findInQuadrant = (
    xStart: number,
    yStart: number,
    xEnd: number,
    yEnd: number,
  ): Point2D | null => {
    const rw = xEnd - xStart;
    const rh = yEnd - yStart;
    if (rw <= 8 || rh <= 8) return null;

    // Estimate local brightness percentile to adapt to lighting
    let sum = 0;
    let count = 0;
    for (let y = yStart; y < yEnd; y += 2) {
      const rowOff = y * width;
      for (let x = xStart; x < xEnd; x += 2) {
        sum += gray[rowOff + x];
        count += 1;
      }
    }
    const mean = count > 0 ? sum / count : 180;
    const darkThreshold = Math.min(135, Math.max(55, Math.round(mean * 0.58)));

    const visited = new Uint8Array(rw * rh);
    let bestCentroid: Point2D | null = null;
    let bestScore = -1;

    const minArea = Math.max(25, Math.round((width * 0.012) * (width * 0.012)));
    const maxArea = Math.round((width * 0.065) * (width * 0.065));

    const queue = new Int32Array(rw * rh);

    for (let ly = 0; ly < rh; ly += 1) {
      const gy = yStart + ly;
      const rowOff = gy * width;
      for (let lx = 0; lx < rw; lx += 1) {
        const idx = ly * rw + lx;
        if (visited[idx]) continue;
        const gx = xStart + lx;
        if (gray[rowOff + gx] > darkThreshold) continue;

        let head = 0;
        let tail = 0;
        queue[tail++] = idx;
        visited[idx] = 1;

        let area = 0;
        let sumX = 0;
        let sumY = 0;
        let minBx = gx;
        let maxBx = gx;
        let minBy = gy;
        let maxBy = gy;

        while (head < tail) {
          const cur = queue[head++];
          const cy = Math.floor(cur / rw);
          const cx = cur - cy * rw;
          const curGx = xStart + cx;
          const curGy = yStart + cy;

          area += 1;
          sumX += curGx;
          sumY += curGy;
          if (curGx < minBx) minBx = curGx;
          if (curGx > maxBx) maxBx = curGx;
          if (curGy < minBy) minBy = curGy;
          if (curGy > maxBy) maxBy = curGy;

          const neighbors = [
            cx > 0 ? cur - 1 : -1,
            cx + 1 < rw ? cur + 1 : -1,
            cy > 0 ? cur - rw : -1,
            cy + 1 < rh ? cur + rw : -1,
          ];
          for (const nb of neighbors) {
            if (nb < 0 || visited[nb]) continue;
            const ny = Math.floor(nb / rw);
            const nx = nb - ny * rw;
            if (gray[(yStart + ny) * width + (xStart + nx)] <= darkThreshold) {
              visited[nb] = 1;
              queue[tail++] = nb;
            }
          }
        }

        if (area < minArea || area > maxArea) continue;
        const bw = maxBx - minBx + 1;
        const bh = maxBy - minBy + 1;
        const aspect = bw / Math.max(1, bh);
        const fillRatio = area / (bw * bh);

        // Fiducial markers are solid squares (aspect ~1.0, fillRatio >= 0.72)
        if (aspect < 0.65 || aspect > 1.55 || fillRatio < 0.65) continue;

        const score = area * fillRatio;
        if (score > bestScore) {
          bestScore = score;
          bestCentroid = { x: sumX / area, y: sumY / area };
        }
      }
    }

    return bestCentroid;
  };

  const qW = Math.round(width * 0.24);
  const qH = Math.round(height * 0.22);

  const tl = findInQuadrant(0, 0, qW, qH);
  const tr = findInQuadrant(width - qW, 0, width, qH);
  const bl = findInQuadrant(0, height - qH, qW, height);
  const br = findInQuadrant(width - qW, height - qH, width, height);

  if (!tl || !tr || !bl || !br) return null;
  return [tl, tr, bl, br];
}

/**
 * Computes dark-pixel fill ratio inside a warped circle on the grayscale image.
 */
export function sampleBubbleDarkness(
  gray: Uint8Array,
  width: number,
  height: number,
  H: number[],
  cx: number,
  cy: number,
  radius: number,
  darkCutoff = 148,
): number {
  const step = Math.max(1, Math.floor(radius / 4));
  const rInner = radius * 0.76; // ignore outer printed ring stroke
  const rSq = rInner * rInner;
  let darkCount = 0;
  let totalCount = 0;

  for (let dy = -rInner; dy <= rInner; dy += step) {
    for (let dx = -rInner; dx <= rInner; dx += step) {
      if (dx * dx + dy * dy > rSq) continue;
      const pt = applyHomography(H, cx + dx, cy + dy);
      const px = Math.round(pt.x);
      const py = Math.round(pt.y);
      if (px < 0 || px >= width || py < 0 || py >= height) continue;
      totalCount += 1;
      if (gray[py * width + px] < darkCutoff) {
        darkCount += 1;
      }
    }
  }

  return totalCount > 0 ? darkCount / totalCount : 0;
}

/**
 * Grades an OMR sheet from a grayscale image + known 4 fiducial corners
 * against the paper exam's variants.
 */
export function gradeOmrSheetFromGrayscale(params: {
  gray: Uint8Array;
  width: number;
  height: number;
  corners: [Point2D, Point2D, Point2D, Point2D];
  size: 'A4' | 'A5';
  maxMcq: number;
  variants: PaperExamVariant[];
  preferredExamCode?: string;
  fillThreshold?: number;
}): OmrScanResult | null {
  const {
    gray,
    width,
    height,
    corners,
    size,
    maxMcq,
    variants,
    preferredExamCode,
    fillThreshold = 0.34,
  } = params;

  const layout = getOmrCanonicalLayout(size, maxMcq);
  const H = computeHomography(layout.fiducials, corners);
  if (!H) return null;

  // Estimate adaptive dark cutoff from sheet background
  const centerPt = applyHomography(H, layout.width * 0.5, layout.height * 0.25);
  const cX = Math.max(10, Math.min(width - 10, Math.round(centerPt.x)));
  const cY = Math.max(10, Math.min(height - 10, Math.round(centerPt.y)));
  let bgSum = 0;
  let bgCnt = 0;
  for (let y = cY - 8; y <= cY + 8; y += 2) {
    for (let x = cX - 8; x <= cX + 8; x += 2) {
      bgSum += gray[y * width + x];
      bgCnt += 1;
    }
  }
  const bgMean = bgCnt > 0 ? bgSum / bgCnt : 225;
  const darkCutoff = Math.min(165, Math.max(85, Math.round(bgMean * 0.65)));

  const readDigitColumns = (
    cols: OmrCanonicalLayout['sbdColumns'],
  ): string => {
    return cols
      .map((col) => {
        let bestDigit = '0';
        let bestScore = -1;
        for (const cell of col) {
          const score = sampleBubbleDarkness(gray, width, height, H, cell.cx, cell.cy, cell.r, darkCutoff);
          if (score > bestScore) {
            bestScore = score;
            bestDigit = String(cell.digit);
          }
        }
        return bestScore >= fillThreshold * 0.8 ? bestDigit : '';
      })
      .join('');
  };

  const studentCode = readDigitColumns(layout.sbdColumns) || '00000000';
  const detectedCode = readDigitColumns(layout.examCodeColumns);
  const matchedVariant =
    variants.find((v) => v.code === (preferredExamCode || detectedCode)) ??
    variants[0];
  const examCode = matchedVariant?.code ?? (detectedCode || '101');

  const keyMap = new Map<number, 'A' | 'B' | 'C' | 'D'>();
  if (matchedVariant) {
    let part1Idx = 0;
    for (const item of matchedVariant.items) {
      if (item.part !== 1) continue;
      part1Idx += 1;
      const letter = item.answerKeyText.trim().charAt(0).toUpperCase();
      if (letter === 'A' || letter === 'B' || letter === 'C' || letter === 'D') {
        keyMap.set(part1Idx, letter);
      }
    }
  }

  const questionCount = matchedVariant?.part1Count || Math.min(maxMcq, layout.questions.length);
  const gradedItems: OmrGradedItem[] = [];
  const ambiguousQuestions: number[] = [];
  let correctCount = 0;

  for (const qSlot of layout.questions) {
    if (qSlot.questionNumber > questionCount) continue;

    const darknessScores: Record<'A' | 'B' | 'C' | 'D', number> = {
      A: 0,
      B: 0,
      C: 0,
      D: 0,
    };

    const filled: Array<'A' | 'B' | 'C' | 'D'> = [];
    for (const b of qSlot.bubbles) {
      const score = sampleBubbleDarkness(gray, width, height, H, b.cx, b.cy, b.r, darkCutoff);
      darknessScores[b.letter] = Number(score.toFixed(3));
      if (score >= fillThreshold) {
        filled.push(b.letter);
      }
    }

    let selectedLetter: 'A' | 'B' | 'C' | 'D' | null = null;
    let isAmbiguous = false;

    if (filled.length === 1) {
      selectedLetter = filled[0];
    } else if (filled.length > 1) {
      // Pick strongest if significantly darker than second, else mark ambiguous
      const sorted = [...filled].sort((a, b) => darknessScores[b] - darknessScores[a]);
      if (darknessScores[sorted[0]] - darknessScores[sorted[1]] >= 0.16) {
        selectedLetter = sorted[0];
      } else {
        isAmbiguous = true;
        ambiguousQuestions.push(qSlot.questionNumber);
      }
    }

    const correctLetter = keyMap.get(qSlot.questionNumber) ?? null;
    const isCorrect = Boolean(selectedLetter && correctLetter && selectedLetter === correctLetter);
    if (isCorrect) correctCount += 1;

    const selectedBubble = selectedLetter
      ? qSlot.bubbles.find((b) => b.letter === selectedLetter)
      : undefined;
    const correctBubble = correctLetter
      ? qSlot.bubbles.find((b) => b.letter === correctLetter)
      : undefined;

    gradedItems.push({
      questionNumber: qSlot.questionNumber,
      selectedLetter,
      isAmbiguous,
      correctLetter,
      isCorrect,
      selectedCenter: selectedBubble ? { x: selectedBubble.cx, y: selectedBubble.cy } : undefined,
      correctCenter: correctBubble ? { x: correctBubble.cx, y: correctBubble.cy } : undefined,
      darknessScores,
    });
  }

  const totalQuestions = gradedItems.length;
  const score10 = totalQuestions > 0 ? Number(((correctCount / totalQuestions) * 10).toFixed(2)) : 0;

  return {
    studentCode,
    examCode,
    totalQuestions,
    correctCount,
    score10,
    ambiguousQuestions,
    gradedItems,
    homography: H,
    canonicalWidth: layout.width,
    canonicalHeight: layout.height,
  };
}
