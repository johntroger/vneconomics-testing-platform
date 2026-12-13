import React, { useEffect, useRef, useState } from 'react';
import { Eraser, Paintbrush, RotateCcw, Trash2 } from 'lucide-react';
import { useTranslation } from '../../i18n';

interface SketchPadCanvasProps {
  onChangeDataUrl: (dataUrl: string | null) => void;
}

const PEN_COLOR_HEXES = ['#1e293b', '#2563eb', '#e11d48', '#059669', '#d97706', '#7c3aed'] as const;

export const SketchPadCanvas: React.FC<SketchPadCanvasProps> = ({ onChangeDataUrl }) => {
  const { tx } = useTranslation();
  const penColors = [
    { hex: PEN_COLOR_HEXES[0], label: tx({ vi: 'Đen mực', en: 'Ink Black', zh: '墨黑' }) },
    { hex: PEN_COLOR_HEXES[1], label: tx({ vi: 'Xanh dương', en: 'Blue', zh: '蓝色' }) },
    { hex: PEN_COLOR_HEXES[2], label: tx({ vi: 'Đỏ nhấn', en: 'Crimson', zh: '强调红' }) },
    { hex: PEN_COLOR_HEXES[3], label: tx({ vi: 'Xanh lá', en: 'Green', zh: '绿色' }) },
    { hex: PEN_COLOR_HEXES[4], label: tx({ vi: 'Cam hổ phách', en: 'Amber', zh: '琥珀橙' }) },
    { hex: PEN_COLOR_HEXES[5], label: tx({ vi: 'Tím', en: 'Purple', zh: '紫色' }) },
  ];
  const canvasRef = useRef<HTMLCanvasElement | null>(null);
  const drawingRef = useRef(false);
  const lastPtRef = useRef<{ x: number; y: number } | null>(null);
  const historyRef = useRef<ImageData[]>([]);
  const hasStrokesRef = useRef(false);

  const [penColor, setPenColor] = useState('#1e293b');
  const [penSize, setPenSize] = useState(3);
  const [isEraser, setIsEraser] = useState(false);

  const fillWhiteBackground = (ctx: CanvasRenderingContext2D, w: number, h: number) => {
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, w, h);
  };

  useEffect(() => {
    const canvas = canvasRef.current;
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;
    fillWhiteBackground(ctx, canvas.width, canvas.height);
    historyRef.current = [ctx.getImageData(0, 0, canvas.width, canvas.height)];
  }, []);

  const emitSnapshot = () => {
    const canvas = canvasRef.current;
    if (!canvas || !hasStrokesRef.current) {
      onChangeDataUrl(null);
      return;
    }
    let url = canvas.toDataURL('image/webp', 0.85);
    if (!url.startsWith('data:image/webp')) {
      url = canvas.toDataURL('image/png');
    }
    onChangeDataUrl(url);
  };

  const resolveCanvasCoords = (e: React.PointerEvent<HTMLCanvasElement>) => {
    const canvas = canvasRef.current!;
    const rect = canvas.getBoundingClientRect();
    const scaleX = canvas.width / Math.max(1, rect.width);
    const scaleY = canvas.height / Math.max(1, rect.height);
    return {
      x: (e.clientX - rect.left) * scaleX,
      y: (e.clientY - rect.top) * scaleY,
    };
  };

  const handlePointerDown = (e: React.PointerEvent<HTMLCanvasElement>) => {
    const canvas = canvasRef.current;
    if (!canvas) return;
    canvas.setPointerCapture(e.pointerId);
    const ctx = canvas.getContext('2d');
    if (!ctx) return;
    if (historyRef.current.length < 15) {
      historyRef.current.push(ctx.getImageData(0, 0, canvas.width, canvas.height));
    } else {
      historyRef.current.shift();
      historyRef.current.push(ctx.getImageData(0, 0, canvas.width, canvas.height));
    }
    drawingRef.current = true;
    hasStrokesRef.current = true;
    const pt = resolveCanvasCoords(e);
    lastPtRef.current = pt;

    ctx.beginPath();
    ctx.arc(pt.x, pt.y, (isEraser ? penSize * 3 : penSize) / 2, 0, Math.PI * 2);
    ctx.fillStyle = isEraser ? '#ffffff' : penColor;
    ctx.fill();
  };

  const handlePointerMove = (e: React.PointerEvent<HTMLCanvasElement>) => {
    if (!drawingRef.current) return;
    const canvas = canvasRef.current;
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (!ctx || !lastPtRef.current) return;

    const pt = resolveCanvasCoords(e);
    ctx.beginPath();
    ctx.moveTo(lastPtRef.current.x, lastPtRef.current.y);
    ctx.lineTo(pt.x, pt.y);
    ctx.strokeStyle = isEraser ? '#ffffff' : penColor;
    ctx.lineWidth = isEraser ? penSize * 4 : penSize;
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';
    ctx.stroke();
    lastPtRef.current = pt;
  };

  const handlePointerUp = () => {
    if (!drawingRef.current) return;
    drawingRef.current = false;
    lastPtRef.current = null;
    emitSnapshot();
  };

  const handleUndo = () => {
    const canvas = canvasRef.current;
    if (!canvas || historyRef.current.length <= 1) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;
    const prev = historyRef.current.pop();
    if (prev) {
      ctx.putImageData(prev, 0, 0);
      emitSnapshot();
    }
  };

  const handleClear = () => {
    const canvas = canvasRef.current;
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;
    fillWhiteBackground(ctx, canvas.width, canvas.height);
    hasStrokesRef.current = false;
    historyRef.current = [ctx.getImageData(0, 0, canvas.width, canvas.height)];
    onChangeDataUrl(null);
  };

  return (
    <div className="rounded-2xl border border-slate-200 bg-slate-50 p-3 space-y-2.5">
      <div className="flex flex-wrap items-center justify-between gap-2">
        <div className="flex items-center gap-1.5">
          {penColors.map((c) => (
            <button
              key={c.hex}
              type="button"
              onClick={() => {
                setPenColor(c.hex);
                setIsEraser(false);
              }}
              title={c.label}
              className={`w-6 h-6 rounded-full border-2 transition ${
                !isEraser && penColor === c.hex ? 'scale-110 ring-2 ring-brand-500 border-white' : 'border-white shadow-xs'
              }`}
              style={{ backgroundColor: c.hex }}
            />
          ))}
          <button
            type="button"
            onClick={() => setIsEraser((v) => !v)}
            className={`h-7 px-2 rounded-lg text-[11px] font-bold flex items-center gap-1 border ${
              isEraser
                ? 'bg-amber-100 border-amber-300 text-amber-900'
                : 'bg-white border-slate-200 text-ink-600 hover:bg-slate-100'
            }`}
          >
            {isEraser ? <Eraser className="w-3.5 h-3.5" /> : <Paintbrush className="w-3.5 h-3.5" />}
            {isEraser
              ? tx({ vi: 'Đang tẩy', en: 'Erasing', zh: '橡皮中' })
              : tx({ vi: 'Tẩy', en: 'Eraser', zh: '橡皮擦' })}
          </button>
        </div>

        <div className="flex items-center gap-1.5">
          <select
            value={penSize}
            onChange={(e) => setPenSize(Number(e.target.value))}
            aria-label={tx({ vi: 'Độ dày nét vẽ', en: 'Stroke width', zh: '画笔粗细' })}
            className="h-7 px-2 rounded-lg border border-slate-200 bg-white text-[11px] font-semibold text-ink-700"
          >
            <option value={2}>{tx({ vi: 'Nét mảnh', en: 'Thin', zh: '细线' })}</option>
            <option value={3}>{tx({ vi: 'Nét vừa', en: 'Medium', zh: '中等' })}</option>
            <option value={6}>{tx({ vi: 'Nét đậm', en: 'Thick', zh: '粗线' })}</option>
          </select>
          <button
            type="button"
            onClick={handleUndo}
            title={tx({ vi: 'Hoàn tác nét vừa vẽ', en: 'Undo last stroke', zh: '撤销上一笔' })}
            className="h-7 px-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 text-ink-700 text-[11px] font-bold flex items-center gap-1"
          >
            <RotateCcw className="w-3 h-3" /> {tx({ vi: 'Hoàn tác', en: 'Undo', zh: '撤销' })}
          </button>
          <button
            type="button"
            onClick={handleClear}
            title={tx({ vi: 'Xóa trắng bảng vẽ', en: 'Clear canvas', zh: '清空画板' })}
            className="h-7 px-2 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-[11px] font-bold flex items-center gap-1"
          >
            <Trash2 className="w-3 h-3" /> {tx({ vi: 'Xóa', en: 'Clear', zh: '清空' })}
          </button>
        </div>
      </div>

      <div className="rounded-xl overflow-hidden border border-slate-300 bg-white shadow-inner">
        <canvas
          ref={canvasRef}
          width={640}
          height={340}
          onPointerDown={handlePointerDown}
          onPointerMove={handlePointerMove}
          onPointerUp={handlePointerUp}
          onPointerCancel={handlePointerUp}
          className="w-full h-auto aspect-[64/34] cursor-crosshair touch-none block"
        />
      </div>
      <p className="text-[11px] text-ink-500">
        {tx({
          vi: 'Vẽ nhanh đồ thị cung – cầu, sơ đồ luồng hoặc ghi chú viết tay bằng chuột / màn hình cảm ứng.',
          en: 'Quickly sketch supply–demand curves, flowcharts, or handwritten notes using mouse or touch.',
          zh: '使用鼠标或触屏快速绘制供需曲线、流程图或手写笔记。',
        })}
      </p>
    </div>
  );
};
