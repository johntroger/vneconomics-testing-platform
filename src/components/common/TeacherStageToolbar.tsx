import React, { useEffect, useRef, useState } from 'react';
import {
  Eraser,
  Mic,
  MicOff,
  Pause,
  PenTool,
  Play,
  RotateCcw,
  Timer,
  Trash2,
  Undo2,
  Volume2,
  Wrench,
  X,
} from 'lucide-react';
import {
  classifyNoiseLevel,
  formatCountdownMmSs,
} from '../../utils/homeworkPolicy';

type ActiveToolTab = 'TIMER' | 'NOISE' | 'DRAW';

interface StrokePath {
  color: string;
  width: number;
  points: Array<{ x: number; y: number }>;
}

const TIMER_PRESETS = [
  { label: '1p', seconds: 60 },
  { label: '3p', seconds: 180 },
  { label: '5p', seconds: 300 },
  { label: '10p', seconds: 600 },
];

const PEN_COLORS = [
  { label: 'Đỏ', value: '#e11d48' },
  { label: 'Xanh dương', value: '#2563eb' },
  { label: 'Vàng', value: '#d97706' },
  { label: 'Xanh lá', value: '#059669' },
  { label: 'Đen', value: '#0f172a' },
];

function playBeepChime() {
  try {
    const AudioCtx =
      window.AudioContext ||
      (window as unknown as { webkitAudioContext?: typeof AudioContext }).webkitAudioContext;
    if (!AudioCtx) return;
    const ctx = new AudioCtx();
    const now = ctx.currentTime;
    [523.25, 659.25, 783.99].forEach((freq, idx) => {
      const osc = ctx.createOscillator();
      const gain = ctx.createGain();
      osc.type = 'sine';
      osc.frequency.setValueAtTime(freq, now + idx * 0.14);
      gain.gain.setValueAtTime(0.001, now + idx * 0.14);
      gain.gain.exponentialRampToValueAtTime(0.22, now + idx * 0.14 + 0.03);
      gain.gain.exponentialRampToValueAtTime(0.001, now + idx * 0.14 + 0.35);
      osc.connect(gain);
      gain.connect(ctx.destination);
      osc.start(now + idx * 0.14);
      osc.stop(now + idx * 0.14 + 0.38);
    });
    window.setTimeout(() => {
      void ctx.close().catch(() => {});
    }, 1200);
  } catch {
    // Ignore autoplay restriction errors
  }
}

export const TeacherStageToolbar: React.FC = () => {
  const [open, setOpen] = useState(false);
  const [activeTab, setActiveTab] = useState<ActiveToolTab>('TIMER');

  // --- 1. Group Discussion Timer ---
  const [durationSec, setDurationSec] = useState(180);
  const [remainingSec, setRemainingSec] = useState(180);
  const [timerRunning, setTimerRunning] = useState(false);
  const [timerFinished, setTimerFinished] = useState(false);

  useEffect(() => {
    if (!timerRunning) return;
    const id = window.setInterval(() => {
      setRemainingSec((prev) => {
        if (prev <= 1) {
          setTimerRunning(false);
          setTimerFinished(true);
          playBeepChime();
          return 0;
        }
        return prev - 1;
      });
    }, 1000);
    return () => window.clearInterval(id);
  }, [timerRunning]);

  const selectPreset = (sec: number) => {
    setTimerRunning(false);
    setTimerFinished(false);
    setDurationSec(sec);
    setRemainingSec(sec);
  };

  // --- 2. Local Microphone Noise Meter (100% client-side, zero upload) ---
  const [micActive, setMicActive] = useState(false);
  const [micError, setMicError] = useState('');
  const [noiseLevel, setNoiseLevel] = useState(0);
  const [noiseThreshold, setNoiseThreshold] = useState(70);
  const micStreamRef = useRef<MediaStream | null>(null);
  const audioCtxRef = useRef<AudioContext | null>(null);
  const rafRef = useRef<number | null>(null);

  const stopMic = () => {
    if (rafRef.current !== null) {
      cancelAnimationFrame(rafRef.current);
      rafRef.current = null;
    }
    if (micStreamRef.current) {
      micStreamRef.current.getTracks().forEach((t) => t.stop());
      micStreamRef.current = null;
    }
    if (audioCtxRef.current) {
      void audioCtxRef.current.close().catch(() => {});
      audioCtxRef.current = null;
    }
    setMicActive(false);
    setNoiseLevel(0);
  };

  const startMic = async () => {
    setMicError('');
    try {
      if (!navigator.mediaDevices?.getUserMedia) {
        setMicError('Trình duyệt không hỗ trợ đọc Micro cục bộ.');
        return;
      }
      const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
      const AudioCtx =
        window.AudioContext ||
        (window as unknown as { webkitAudioContext?: typeof AudioContext }).webkitAudioContext;
      if (!AudioCtx) {
        stream.getTracks().forEach((t) => t.stop());
        setMicError('AudioContext không khả dụng.');
        return;
      }
      const ctx = new AudioCtx();
      const source = ctx.createMediaStreamSource(stream);
      const analyser = ctx.createAnalyser();
      analyser.fftSize = 512;
      source.connect(analyser);

      micStreamRef.current = stream;
      audioCtxRef.current = ctx;
      setMicActive(true);

      const data = new Uint8Array(analyser.fftSize);
      const tick = () => {
        analyser.getByteTimeDomainData(data);
        let sumSq = 0;
        for (let i = 0; i < data.length; i += 1) {
          const norm = (data[i] - 128) / 128;
          sumSq += norm * norm;
        }
        const rms = Math.sqrt(sumSq / data.length);
        const pct = Math.min(100, Math.round(rms * 280));
        setNoiseLevel(pct);
        rafRef.current = requestAnimationFrame(tick);
      };
      rafRef.current = requestAnimationFrame(tick);
    } catch {
      setMicError('Chưa được cấp quyền Micro hoặc không tìm thấy thiết bị thu.');
      stopMic();
    }
  };

  useEffect(() => {
    return () => {
      stopMic();
    };
  }, []);

  // --- 3. Transparent Annotation Canvas ---
  const [drawEnabled, setDrawEnabled] = useState(false);
  const [penColor, setPenColor] = useState(PEN_COLORS[0].value);
  const [penWidth, setPenWidth] = useState(4);
  const [strokes, setStrokes] = useState<StrokePath[]>([]);
  const currentStrokeRef = useRef<StrokePath | null>(null);
  const canvasRef = useRef<HTMLCanvasElement | null>(null);

  const redrawCanvas = (allStrokes: StrokePath[]) => {
    const canvas = canvasRef.current;
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    for (const s of allStrokes) {
      if (s.points.length < 2) continue;
      ctx.strokeStyle = s.color;
      ctx.lineWidth = s.width;
      ctx.lineCap = 'round';
      ctx.lineJoin = 'round';
      ctx.beginPath();
      ctx.moveTo(s.points[0].x, s.points[0].y);
      for (let i = 1; i < s.points.length; i += 1) {
        ctx.lineTo(s.points[i].x, s.points[i].y);
      }
      ctx.stroke();
    }
  };

  useEffect(() => {
    const syncSize = () => {
      const canvas = canvasRef.current;
      if (!canvas) return;
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight;
      redrawCanvas(strokes);
    };
    syncSize();
    window.addEventListener('resize', syncSize);
    return () => window.removeEventListener('resize', syncSize);
  }, [strokes]);

  const handlePointerDown = (e: React.PointerEvent<HTMLCanvasElement>) => {
    if (!drawEnabled) return;
    e.currentTarget.setPointerCapture(e.pointerId);
    currentStrokeRef.current = {
      color: penColor,
      width: penWidth,
      points: [{ x: e.clientX, y: e.clientY }],
    };
  };

  const handlePointerMove = (e: React.PointerEvent<HTMLCanvasElement>) => {
    if (!drawEnabled || !currentStrokeRef.current) return;
    currentStrokeRef.current.points.push({ x: e.clientX, y: e.clientY });
    redrawCanvas([...strokes, currentStrokeRef.current]);
  };

  const handlePointerUp = () => {
    if (!currentStrokeRef.current) return;
    const finished = currentStrokeRef.current;
    currentStrokeRef.current = null;
    if (finished.points.length >= 2) {
      setStrokes((prev) => [...prev, finished]);
    }
  };

  const noiseZone = classifyNoiseLevel(noiseLevel, noiseThreshold);
  const timerPct = durationSec > 0 ? Math.round((remainingSec / durationSec) * 100) : 0;

  return (
    <>
      {/* Transparent Annotation Canvas Overlay */}
      <canvas
        ref={canvasRef}
        onPointerDown={handlePointerDown}
        onPointerMove={handlePointerMove}
        onPointerUp={handlePointerUp}
        onPointerCancel={handlePointerUp}
        className={`fixed inset-0 z-[70] touch-none ${
          drawEnabled ? 'pointer-events-auto cursor-crosshair' : 'pointer-events-none'
        }`}
      />

      {/* Floating Corner Trigger & Widget */}
      <div className="fixed bottom-4 right-4 z-[80] flex flex-col items-end gap-2 print:hidden">
        {open && (
          <div className="w-[310px] sm:w-[340px] rounded-2xl border border-slate-200 bg-white/95 backdrop-blur-md shadow-2xl p-3.5 space-y-3 text-xs">
            <div className="flex items-center justify-between gap-2 border-b border-slate-100 pb-2">
              <span className="font-extrabold text-ink-900 flex items-center gap-1.5">
                <Wrench className="w-4 h-4 text-brand-600" />
                Công cụ Bục giảng
              </span>
              <button
                type="button"
                onClick={() => setOpen(false)}
                className="w-7 h-7 rounded-lg hover:bg-slate-100 flex items-center justify-center text-ink-500"
                title="Thu gọn"
              >
                <X className="w-4 h-4" />
              </button>
            </div>

            <div className="grid grid-cols-3 gap-1 bg-slate-100 p-1 rounded-xl">
              <button
                type="button"
                onClick={() => setActiveTab('TIMER')}
                className={`py-1.5 rounded-lg font-bold text-[11px] flex items-center justify-center gap-1 transition ${
                  activeTab === 'TIMER' ? 'bg-white text-brand-700 shadow-sm' : 'text-ink-600'
                }`}
              >
                <Timer className="w-3.5 h-3.5" /> Hẹn giờ
              </button>
              <button
                type="button"
                onClick={() => setActiveTab('NOISE')}
                className={`py-1.5 rounded-lg font-bold text-[11px] flex items-center justify-center gap-1 transition ${
                  activeTab === 'NOISE' ? 'bg-white text-brand-700 shadow-sm' : 'text-ink-600'
                }`}
              >
                <Volume2 className="w-3.5 h-3.5" /> Độ ồn
              </button>
              <button
                type="button"
                onClick={() => setActiveTab('DRAW')}
                className={`py-1.5 rounded-lg font-bold text-[11px] flex items-center justify-center gap-1 transition ${
                  activeTab === 'DRAW' ? 'bg-white text-brand-700 shadow-sm' : 'text-ink-600'
                }`}
              >
                <PenTool className="w-3.5 h-3.5" /> Bảng nháp
              </button>
            </div>

            {activeTab === 'TIMER' && (
              <div className="space-y-2.5">
                <div className="rounded-xl bg-slate-900 text-white p-3 text-center space-y-2">
                  <div
                    className={`font-mono text-3xl font-extrabold tracking-tight ${
                      timerFinished
                        ? 'text-rose-400 animate-pulse'
                        : remainingSec <= 15 && timerRunning
                          ? 'text-amber-300'
                          : 'text-white'
                    }`}
                  >
                    {formatCountdownMmSs(remainingSec)}
                  </div>
                  <div className="h-1.5 w-full rounded-full bg-slate-700 overflow-hidden">
                    <div
                      className="h-full bg-emerald-400 transition-all duration-500"
                      style={{ width: `${timerPct}%` }}
                    />
                  </div>
                  {timerFinished && (
                    <p className="text-[11px] font-bold text-rose-300">
                      Hết giờ thảo luận!
                    </p>
                  )}
                </div>

                <div className="grid grid-cols-4 gap-1.5">
                  {TIMER_PRESETS.map((p) => (
                    <button
                      key={p.seconds}
                      type="button"
                      onClick={() => selectPreset(p.seconds)}
                      className={`h-8 rounded-lg border text-[11px] font-bold transition ${
                        durationSec === p.seconds
                          ? 'border-brand-500 bg-brand-50 text-brand-700'
                          : 'border-slate-200 bg-white text-ink-700 hover:bg-slate-50'
                      }`}
                    >
                      {p.label}
                    </button>
                  ))}
                </div>

                <div className="flex items-center gap-2">
                  <button
                    type="button"
                    onClick={() => {
                      if (remainingSec === 0) setRemainingSec(durationSec);
                      setTimerFinished(false);
                      setTimerRunning((prev) => !prev);
                    }}
                    className="flex-1 h-9 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold inline-flex items-center justify-center gap-1.5"
                  >
                    {timerRunning ? <Pause className="w-4 h-4" /> : <Play className="w-4 h-4" />}
                    {timerRunning ? 'Tạm dừng' : 'Bắt đầu'}
                  </button>
                  <button
                    type="button"
                    onClick={() => selectPreset(durationSec)}
                    className="h-9 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-ink-700 font-bold inline-flex items-center gap-1"
                    title="Đặt lại"
                  >
                    <RotateCcw className="w-3.5 h-3.5" />
                  </button>
                </div>
              </div>
            )}

            {activeTab === 'NOISE' && (
              <div className="space-y-2.5">
                <p className="text-[11px] text-ink-600 leading-relaxed">
                  Đo biên độ âm thanh micro <strong>100% cục bộ</strong> trên máy giảng viên (không ghi âm, không gửi mạng).
                </p>

                <div className="rounded-xl border border-slate-200 bg-slate-50 p-3 space-y-2">
                  <div className="flex items-center justify-between text-[11px] font-bold">
                    <span>Mức âm lượng lớp học</span>
                    <span
                      className={
                        noiseZone === 'LOUD'
                          ? 'text-rose-600'
                          : noiseZone === 'DISCUSSION'
                            ? 'text-amber-600'
                            : 'text-emerald-600'
                      }
                    >
                      {noiseLevel}% —{' '}
                      {noiseZone === 'LOUD'
                        ? 'Quá ồn!'
                        : noiseZone === 'DISCUSSION'
                          ? 'Đang thảo luận'
                          : 'Yên tĩnh'}
                    </span>
                  </div>
                  <div className="h-3 w-full rounded-full bg-slate-200 overflow-hidden">
                    <div
                      className={`h-full transition-all duration-100 ${
                        noiseZone === 'LOUD'
                          ? 'bg-rose-500'
                          : noiseZone === 'DISCUSSION'
                            ? 'bg-amber-400'
                            : 'bg-emerald-500'
                      }`}
                      style={{ width: `${noiseLevel}%` }}
                    />
                  </div>
                </div>

                <div className="flex items-center justify-between gap-2 text-[11px]">
                  <span className="font-semibold text-ink-700">Ngưỡng nhắc nhở: {noiseThreshold}%</span>
                  <input
                    type="range"
                    min={30}
                    max={95}
                    value={noiseThreshold}
                    onChange={(e) => setNoiseThreshold(Number(e.target.value))}
                    className="w-32"
                  />
                </div>

                {micError && <p className="text-[11px] font-semibold text-rose-600">{micError}</p>}

                <button
                  type="button"
                  onClick={micActive ? stopMic : startMic}
                  className={`w-full h-9 rounded-xl font-bold inline-flex items-center justify-center gap-1.5 text-white ${
                    micActive
                      ? 'bg-rose-600 hover:bg-rose-700'
                      : 'bg-emerald-600 hover:bg-emerald-700'
                  }`}
                >
                  {micActive ? <MicOff className="w-4 h-4" /> : <Mic className="w-4 h-4" />}
                  {micActive ? 'Tắt Micro đo độ ồn' : 'Bật Micro đo độ ồn'}
                </button>
              </div>
            )}

            {activeTab === 'DRAW' && (
              <div className="space-y-2.5">
                <button
                  type="button"
                  onClick={() => setDrawEnabled((prev) => !prev)}
                  className={`w-full h-9 rounded-xl font-bold inline-flex items-center justify-center gap-1.5 transition ${
                    drawEnabled
                      ? 'bg-rose-600 text-white'
                      : 'bg-brand-600 hover:bg-brand-700 text-white'
                  }`}
                >
                  <PenTool className="w-4 h-4" />
                  {drawEnabled ? 'Đang bật chế độ Vẽ (Bấm để tắt)' : 'Bật Bút vẽ lên màn hình'}
                </button>

                <div className="flex items-center justify-between gap-2">
                  <div className="flex items-center gap-1.5">
                    {PEN_COLORS.map((c) => (
                      <button
                        key={c.value}
                        type="button"
                        onClick={() => setPenColor(c.value)}
                        title={c.label}
                        className={`w-6 h-6 rounded-full border-2 transition ${
                          penColor === c.value ? 'border-slate-900 scale-110' : 'border-white shadow'
                        }`}
                        style={{ backgroundColor: c.value }}
                      />
                    ))}
                  </div>
                  <select
                    value={penWidth}
                    onChange={(e) => setPenWidth(Number(e.target.value))}
                    className="h-8 px-2 rounded-lg border border-slate-200 text-[11px] font-semibold"
                  >
                    <option value={2}>Mảnh (2px)</option>
                    <option value={4}>Vừa (4px)</option>
                    <option value={7}>Đậm (7px)</option>
                  </select>
                </div>

                <div className="flex items-center gap-2">
                  <button
                    type="button"
                    disabled={strokes.length === 0}
                    onClick={() => setStrokes((prev) => prev.slice(0, -1))}
                    className="flex-1 h-8 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 font-bold text-[11px] inline-flex items-center justify-center gap-1 disabled:opacity-40"
                  >
                    <Undo2 className="w-3.5 h-3.5" /> Hoàn tác
                  </button>
                  <button
                    type="button"
                    disabled={strokes.length === 0}
                    onClick={() => setStrokes([])}
                    className="flex-1 h-8 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-[11px] inline-flex items-center justify-center gap-1 disabled:opacity-40"
                  >
                    <Trash2 className="w-3.5 h-3.5" /> Xóa sạch
                  </button>
                </div>
              </div>
            )}
          </div>
        )}

        {/* Compact Floating Pill */}
        <div className="flex items-center gap-1.5">
          {drawEnabled && (
            <button
              type="button"
              onClick={() => setStrokes([])}
              className="h-10 px-3 rounded-full bg-rose-600 text-white shadow-lg text-xs font-bold inline-flex items-center gap-1.5"
              title="Xóa nhanh nét vẽ"
            >
              <Eraser className="w-3.5 h-3.5" />
              Xóa nét
            </button>
          )}
          {timerRunning && !open && (
            <button
              type="button"
              onClick={() => {
                setActiveTab('TIMER');
                setOpen(true);
              }}
              className="h-10 px-3.5 rounded-full bg-slate-900 text-white shadow-lg font-mono text-xs font-extrabold inline-flex items-center gap-1.5"
            >
              <Timer className="w-3.5 h-3.5 text-emerald-400" />
              {formatCountdownMmSs(remainingSec)}
            </button>
          )}
          <button
            type="button"
            onClick={() => setOpen((prev) => !prev)}
            className="h-10 px-3.5 rounded-full bg-slate-900 hover:bg-slate-800 text-white shadow-lg text-xs font-bold inline-flex items-center gap-1.5 transition"
            title="Thanh công cụ Bục giảng"
          >
            <Wrench className="w-3.5 h-3.5 text-amber-300" />
            <span className="hidden sm:inline">Bục giảng</span>
          </button>
        </div>
      </div>
    </>
  );
};
