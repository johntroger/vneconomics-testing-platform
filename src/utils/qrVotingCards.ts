import QRCode from 'qrcode';
import { getLanguage, tx } from '../i18n/i18nService.ts';

export type QrCardChoice = 'A' | 'B' | 'C' | 'D';

export interface Point2D {
  x: number;
  y: number;
}

export interface DetectedQrCard {
  cardNumber: number;
  choice: QrCardChoice;
  rawData: string;
  center: Point2D;
  corners: [Point2D, Point2D, Point2D, Point2D];
}

export type JsQrScannerFn = (
  data: Uint8ClampedArray,
  width: number,
  height: number,
  options?: { inversionAttempts?: 'dontInvert' | 'onlyInvert' | 'attemptBoth' | 'invertFirst' },
) => {
  data: string;
  location: {
    topLeftCorner: Point2D;
    topRightCorner: Point2D;
    bottomRightCorner: Point2D;
    bottomLeftCorner: Point2D;
  };
} | null;

const QR_CARD_PREFIX = 'VNEQ:';

/**
 * Formats a compact QR payload for classroom voting cards (e.g. "VNEQ:01").
 */
export function formatQrVotingCardPayload(cardNumber: number): string {
  const safeNum = Math.max(1, Math.min(999, Math.round(cardNumber)));
  return `${QR_CARD_PREFIX}${String(safeNum).padStart(2, '0')}`;
}

/**
 * Parses a QR payload from a Plickers-style classroom card.
 */
export function parseQrVotingCardPayload(raw: string): number | null {
  const trimmed = String(raw ?? '').trim().toUpperCase();
  if (!trimmed.startsWith(QR_CARD_PREFIX)) return null;
  const numPart = trimmed.slice(QR_CARD_PREFIX.length);
  if (!/^\d{1,3}$/.test(numPart)) return null;
  const n = Number.parseInt(numPart, 10);
  return n >= 1 && n <= 999 ? n : null;
}

/**
 * Determines which edge (A, B, C, D) is held upright at the TOP of the card
 * based on the QR code's topLeftCorner -> topRightCorner vector.
 *
 * Card layout:
 * - Top edge = A (upright: angle in [-45°, +45°))
 * - Right edge = B (student rotates 90° CCW to put B on top: angle in [-135°, -45°))
 * - Bottom edge = C (student rotates 180° to put C on top: |angle| >= 135°)
 * - Left edge = D (student rotates 90° CW to put D on top: angle in [+45°, +135°))
 */
export function resolveQrCardChoiceFromCorners(
  topLeft: Point2D,
  topRight: Point2D,
): QrCardChoice {
  const dx = topRight.x - topLeft.x;
  const dy = topRight.y - topLeft.y;
  const deg = (Math.atan2(dy, dx) * 180) / Math.PI;

  if (deg >= -45 && deg < 45) return 'A';
  if (deg >= -135 && deg < -45) return 'B';
  if (deg >= 45 && deg < 135) return 'D';
  return 'C';
}

function maskOutPolygonBoundingBox(
  buf: Uint8ClampedArray,
  width: number,
  height: number,
  pts: Point2D[],
  padding = 8,
): void {
  let minX = width;
  let minY = height;
  let maxX = 0;
  let maxY = 0;
  for (const p of pts) {
    if (p.x < minX) minX = p.x;
    if (p.y < minY) minY = p.y;
    if (p.x > maxX) maxX = p.x;
    if (p.y > maxY) maxY = p.y;
  }
  const x0 = Math.max(0, Math.floor(minX - padding));
  const y0 = Math.max(0, Math.floor(minY - padding));
  const x1 = Math.min(width - 1, Math.ceil(maxX + padding));
  const y1 = Math.min(height - 1, Math.ceil(maxY + padding));

  for (let y = y0; y <= y1; y += 1) {
    const rowOff = y * width * 4;
    for (let x = x0; x <= x1; x += 1) {
      const i = rowOff + x * 4;
      buf[i] = 255;
      buf[i + 1] = 255;
      buf[i + 2] = 255;
      buf[i + 3] = 255;
    }
  }
}

/**
 * Detects multiple 4-way rotated QR voting cards in a single camera frame
 * by iteratively masking found QRs and optionally scanning 2x2 sub-tiles.
 */
export function detectMultipleQrCardsInImageData(
  data: Uint8ClampedArray,
  width: number,
  height: number,
  scanFn: JsQrScannerFn,
  maxPasses = 45,
): DetectedQrCard[] {
  const scratch = new Uint8ClampedArray(data);
  const foundMap = new Map<number, DetectedQrCard>();

  const runLoopOnRegion = (
    buf: Uint8ClampedArray,
    w: number,
    h: number,
    offsetX: number,
    offsetY: number,
    limit: number,
  ) => {
    for (let pass = 0; pass < limit; pass += 1) {
      const res = scanFn(buf, w, h, { inversionAttempts: 'dontInvert' });
      if (!res) break;

      const corners: [Point2D, Point2D, Point2D, Point2D] = [
        res.location.topLeftCorner,
        res.location.topRightCorner,
        res.location.bottomRightCorner,
        res.location.bottomLeftCorner,
      ];

      // Always mask so we don't stall on non-VNEQ QR codes
      maskOutPolygonBoundingBox(buf, w, h, corners, 8);

      const cardNum = parseQrVotingCardPayload(res.data);
      if (cardNum === null) continue;

      const choice = resolveQrCardChoiceFromCorners(
        res.location.topLeftCorner,
        res.location.topRightCorner,
      );

      const globalCorners: [Point2D, Point2D, Point2D, Point2D] = [
        { x: corners[0].x + offsetX, y: corners[0].y + offsetY },
        { x: corners[1].x + offsetX, y: corners[1].y + offsetY },
        { x: corners[2].x + offsetX, y: corners[2].y + offsetY },
        { x: corners[3].x + offsetX, y: corners[3].y + offsetY },
      ];

      const center: Point2D = {
        x: (globalCorners[0].x + globalCorners[1].x + globalCorners[2].x + globalCorners[3].x) / 4,
        y: (globalCorners[0].y + globalCorners[1].y + globalCorners[2].y + globalCorners[3].y) / 4,
      };

      foundMap.set(cardNum, {
        cardNumber: cardNum,
        choice,
        rawData: res.data,
        center,
        corners: globalCorners,
      });

      // Also mask on full scratch buffer if scanning a tile
      if (offsetX > 0 || offsetY > 0) {
        maskOutPolygonBoundingBox(scratch, width, height, globalCorners, 8);
      }
    }
  };

  // Pass 1: full frame
  runLoopOnRegion(scratch, width, height, 0, 0, maxPasses);

  // Pass 2: 2x2 overlapping tiles to catch smaller distant cards in large classrooms
  if (width >= 640 && height >= 480) {
    const tileW = Math.ceil(width * 0.56);
    const tileH = Math.ceil(height * 0.56);
    const origins: Array<[number, number]> = [
      [0, 0],
      [width - tileW, 0],
      [0, height - tileH],
      [width - tileW, height - tileH],
    ];
    for (const [ox, oy] of origins) {
      const tileBuf = new Uint8ClampedArray(tileW * tileH * 4);
      for (let y = 0; y < tileH; y += 1) {
        const srcStart = ((oy + y) * width + ox) * 4;
        const dstStart = y * tileW * 4;
        tileBuf.set(scratch.subarray(srcStart, srcStart + tileW * 4), dstStart);
      }
      runLoopOnRegion(tileBuf, tileW, tileH, ox, oy, 15);
    }
  }

  return Array.from(foundMap.values()).sort((a, b) => a.cardNumber - b.cardNumber);
}

function escapeHtml(text: string): string {
  return text
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

/**
 * Generates an A4 print-ready HTML sheet of 4-way rotated QR voting cards
 * (default 45 or 60 cards, 2 cards per A4 page for crisp 5m+ camera scanning).
 */
export async function generatePrintableQrCardsHtml(params: {
  count?: number;
  cardsPerPage?: 2 | 4;
  rosterNames?: string[];
  title?: string;
}): Promise<string> {
  const count = Math.max(1, Math.min(120, Math.round(params.count ?? 45)));
  const cardsPerPage = params.cardsPerPage ?? 2;
  const roster = params.rosterNames ?? [];
  const title =
    params.title?.trim() ||
    tx({
      vi: 'BỘ THẺ QR TƯƠNG TÁC LỚP HỌC (A / B / C / D)',
      en: 'CLASSROOM INTERACTIVE QR VOTING CARDS (A / B / C / D)',
      zh: '课堂互动二维码答题卡 (A / B / C / D)',
    });

  const cardsHtml: string[] = [];
  for (let i = 1; i <= count; i += 1) {
    const payload = formatQrVotingCardPayload(i);
    const qrDataUrl = await QRCode.toDataURL(payload, {
      width: cardsPerPage === 2 ? 420 : 280,
      margin: 2,
      errorCorrectionLevel: 'M',
      color: { dark: '#000000', light: '#FFFFFF' },
    });
    const studentLabel = roster[i - 1]?.trim() ? ` — ${escapeHtml(roster[i - 1].trim())}` : '';
    const cardCode = `#${String(i).padStart(2, '0')}`;

    cardsHtml.push(`
      <div class="card">
        <div class="edge edge-top">
          <span class="choice">A</span>
          <span class="num">${cardCode}${studentLabel}</span>
        </div>
        <div class="edge edge-right">
          <span class="choice">B</span>
          <span class="num">${cardCode}</span>
        </div>
        <div class="edge edge-bottom">
          <span class="choice">C</span>
          <span class="num">${cardCode}</span>
        </div>
        <div class="edge edge-left">
          <span class="choice">D</span>
          <span class="num">${cardCode}</span>
        </div>
        <div class="qr-wrap">
          <img src="${qrDataUrl}" alt="${payload}" />
        </div>
      </div>
    `);
  }

  const pages: string[] = [];
  for (let i = 0; i < cardsHtml.length; i += cardsPerPage) {
    pages.push(`
      <section class="page ${cardsPerPage === 4 ? 'grid-4' : 'grid-2'}">
        ${cardsHtml.slice(i, i + cardsPerPage).join('\n')}
      </section>
    `);
  }

  const htmlLang = getLanguage();
  const toolbarSummary = tx({
    vi: `${count} thẻ (${cardsPerPage} thẻ/trang A4). Giữ cạnh đáp án (A/B/C/D) hướng lên trên khi giơ thẻ.`,
    en: `${count} cards (${cardsPerPage} cards/A4 page). Hold the chosen answer edge (A/B/C/D) pointing UP when raising your card.`,
    zh: `共 ${count} 张卡（每张 A4 纸 ${cardsPerPage} 张）。举卡时请将所选答案字母 (A/B/C/D) 朝上。`,
  });
  const printBtnLabel = tx({
    vi: 'In / Lưu PDF ngay',
    en: 'Print / Save PDF Now',
    zh: '立即打印 / 保存 PDF',
  });

  return `<!DOCTYPE html>
<html lang="${htmlLang}">
<head>
<meta charset="utf-8" />
<title>${escapeHtml(title)}</title>
<style>
  @page { size: A4 portrait; margin: 10mm; }
  * { box-sizing: border-box; }
  body { margin: 0; font-family: Arial, Helvetica, sans-serif; background: #f8fafc; color: #0f172a; }
  .toolbar { position: sticky; top: 0; z-index: 10; background: #0f172a; color: #fff; padding: 12px 20px; display: flex; align-items: center; justify-content: space-between; gap: 12px; }
  .toolbar button { background: #10b981; color: #fff; border: 0; border-radius: 8px; padding: 8px 16px; font-weight: 700; cursor: pointer; font-size: 14px; }
  .page { width: 190mm; height: 276mm; margin: 8mm auto; background: #fff; display: grid; gap: 8mm; page-break-after: always; padding: 4mm; }
  .page.grid-2 { grid-template-columns: 1fr; grid-template-rows: 1fr 1fr; }
  .page.grid-4 { grid-template-columns: 1fr 1fr; grid-template-rows: 1fr 1fr; }
  .card { position: relative; border: 2px dashed #94a3b8; border-radius: 10px; display: flex; align-items: center; justify-content: center; overflow: hidden; background: #fff; }
  .qr-wrap { width: 64%; height: 64%; display: flex; align-items: center; justify-content: center; }
  .qr-wrap img { max-width: 100%; max-height: 100%; image-rendering: pixelated; }
  .edge { position: absolute; display: flex; align-items: center; justify-content: center; gap: 10px; font-weight: 900; color: #0f172a; user-select: none; }
  .edge .choice { font-size: 26px; width: 34px; height: 34px; border: 2px solid #0f172a; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; }
  .edge .num { font-size: 13px; font-weight: 700; color: #475569; }
  .edge-top { top: 8px; left: 0; right: 0; }
  .edge-bottom { bottom: 8px; left: 0; right: 0; transform: rotate(180deg); }
  .edge-right { right: -38px; top: 50%; transform: translateY(-50%) rotate(90deg); width: 140px; }
  .edge-left { left: -38px; top: 50%; transform: translateY(-50%) rotate(-90deg); width: 140px; }
  @media print {
    body { background: #fff; }
    .toolbar { display: none; }
    .page { margin: 0; padding: 0; width: 100%; height: 274mm; }
  }
</style>
</head>
<body>
  <div class="toolbar">
    <div>
      <strong>${escapeHtml(title)}</strong> — ${toolbarSummary}
    </div>
    <button onclick="window.print()">${escapeHtml(printBtnLabel)}</button>
  </div>
  ${pages.join('\n')}
</body>
</html>`;
}
