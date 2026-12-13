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
import { useTranslation } from '../../i18n';

type ActiveToolTab = 'TIMER' | 'NOISE' | 'DRAW';

interface StrokePath {
  color: string;
  width: number;
  points: Array<{ x: number; y: number }>;
}

const TIMER_PRESETS = [
  { labelVi: '1p', labelEn: '1m', labelZh: '1分', seconds: 60 },
  { labelVi: '3p', labelEn: '3m', labelZh: '3分', seconds: 180 },
  { labelVi: '5p', labelEn: '5m', labelZh: '5分', seconds: 300 },
  { labelVi: '10p', labelEn: '10m', labelZh: '10分', seconds: 600 },
];

const PEN_COLORS = [
  { labelVi: 'Đỏ', labelEn: 'Red', labelZh: '红', value: '#e11d48' },
  { labelVi: 'Xanh dương', labelEn: 'Blue', labelZh: '蓝', value: '#2563eb' },
  { labelVi: 'Vàng', labelEn: 'Amber', labelZh: '黄', value: '#d97706' },
  { labelVi: 'Xanh lá', labelEn: 'Green', labelZh: '绿', value: '#059669' },
  { labelVi: 'Đen', labelEn: 'Black', labelZh: '黑', value: '#0f172a' },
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
  const { tx } = useTranslation();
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
        setMicError(
          tx({
            vi: 'Trình duyệt không hỗ trợ đọc Micro cục bộ.',
            en: 'Your browser does not support local microphone access.',
            zh: '当前浏览器不支持本地麦克风读取。',
          }),
        );
        return;
      }
      const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
      const AudioCtx =
        window.AudioContext ||
        (window as unknown as { webkitAudioContext?: typeof AudioContext }).webkitAudioContext;
      if (!AudioCtx) {
        stream.getTracks().forEach((t) => t.stop());
        setMicError(
          tx({
            vi: 'AudioContext không khả dụng.',
            en: 'AudioContext is unavailable.',
            zh: 'AudioContext 不可用。',
          }),
        );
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
      setMicError(
        tx({
          vi: 'Chưa được cấp quyền Micro hoặc không tìm thấy thiết bị thu.',
          en: 'Microphone permission denied or no audio input found.',
          zh: '未授予麦克风权限或未检测到录音设备。',
        }),
      );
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
                {tx({ vi: 'Công cụ Bục giảng', en: 'Podium Toolkit', zh: '讲台工具箱' })}
              </span>
              <button
                type="button"
                onClick={() => setOpen(false)}
                className="w-7 h-7 rounded-lg hover:bg-slate-100 flex items-center justify-center text-ink-500"
                title={tx({ vi: 'Thu gọn', en: 'Collapse', zh: '收起' })}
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
                <Timer className="w-3.5 h-3.5" /> {tx({ vi: 'Hẹn giờ', en: 'Timer', zh: '计时器' })}
              </button>
              <button
                type="button"
                onClick={() => setActiveTab('NOISE')}
                className={`py-1.5 rounded-lg font-bold text-[11px] flex items-center justify-center gap-1 transition ${
                  activeTab === 'NOISE' ? 'bg-white text-brand-700 shadow-sm' : 'text-ink-600'
                }`}
              >
                <Volume2 className="w-3.5 h-3.5" /> {tx({ vi: 'Độ ồn', en: 'Noise', zh: '音量计' })}
              </button>
              <button
                type="button"
                onClick={() => setActiveTab('DRAW')}
                className={`py-1.5 rounded-lg font-bold text-[11px] flex items-center justify-center gap-1 transition ${
                  activeTab === 'DRAW' ? 'bg-white text-brand-700 shadow-sm' : 'text-ink-600'
                }`}
              >
                <PenTool className="w-3.5 h-3.5" /> {tx({ vi: 'Bảng nháp', en: 'Draw', zh: '白板画笔' })}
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
                      {tx({ vi: 'Hết giờ thảo luận!', en: 'Time is up!', zh: '讨论时间到！' })}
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
                      {tx({ vi: p.labelVi, en: p.labelEn, zh: p.labelZh })}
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
                    {timerRunning
                      ? tx({ vi: 'Tạm dừng', en: 'Pause', zh: '暂停' })
                      : tx({ vi: 'Bắt đầu', en: 'Start', zh: '开始' })}
                  </button>
                  <button
                    type="button"
                    onClick={() => selectPreset(durationSec)}
                    className="h-9 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-ink-700 font-bold inline-flex items-center gap-1"
                    title={tx({ vi: 'Đặt lại', en: 'Reset', zh: '重置' })}
                  >
                    <RotateCcw className="w-3.5 h-3.5" />
                  </button>
                </div>
              </div>
            )}

            {activeTab === 'NOISE' && (
              <div className="space-y-2.5">
                <p className="text-[11px] text-ink-600 leading-relaxed">
                  {tx({
                    vi: 'Đo biên độ âm thanh micro 100% cục bộ trên máy giảng viên (không ghi âm, không gửi mạng).',
                    en: 'Measures microphone volume 100% locally on your device (never recorded or uploaded).',
                    zh: '100% 在教师端本地检测麦克风音量（不录音、不上传网络）。',
                  })}
                </p>

                <div className="rounded-xl border border-slate-200 bg-slate-50 p-3 space-y-2">
                  <div className="flex items-center justify-between text-[11px] font-bold">
                    <span>
                      {tx({
                        vi: 'Mức âm lượng lớp học',
                        en: 'Classroom noise level',
                        zh: '课堂音量水平',
                      })}
                    </span>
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
                        ? tx({ vi: 'Quá ồn!', en: 'Too Loud!', zh: '太吵啦！' })
                        : noiseZone === 'DISCUSSION'
                          ? tx({ vi: 'Đang thảo luận', en: 'Discussing', zh: '积极讨论中' })
                          : tx({ vi: 'Yên tĩnh', en: 'Quiet', zh: '安静' })}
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
                  <span className="font-semibold text-ink-700">
                    {tx({
                      vi: `Ngưỡng nhắc nhở: ${noiseThreshold}%`,
                      en: `Alert threshold: ${noiseThreshold}%`,
                      zh: `提醒阈值：${noiseThreshold}%`,
                    })}
                  </span>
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
                  {micActive
                    ? tx({ vi: 'Tắt Micro đo độ ồn', en: 'Stop Noise Meter', zh: '关闭音量监测' })
                    : tx({ vi: 'Bật Micro đo độ ồn', en: 'Start Noise Meter', zh: '开启音量监测' })}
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
                  {drawEnabled
                    ? tx({
                        vi: 'Đang bật chế độ Vẽ (Bấm để tắt)',
                        en: 'Drawing Active (Click to Stop)',
                        zh: '画笔已开启（点击关闭）',
                      })
                    : tx({
                        vi: 'Bật Bút vẽ lên màn hình',
                        en: 'Enable Screen Pen',
                        zh: '开启屏幕画笔',
                      })}
                </button>

                <div className="flex items-center justify-between gap-2">
                  <div className="flex items-center gap-1.5">
                    {PEN_COLORS.map((c) => (
                      <button
                        key={c.value}
                        type="button"
                        onClick={() => setPenColor(c.value)}
                        title={tx({ vi: c.labelVi, en: c.labelEn, zh: c.labelZh })}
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
                    <option value={2}>{tx({ vi: 'Mảnh (2px)', en: 'Thin (2px)', zh: '细 (2px)' })}</option>
                    <option value={4}>{tx({ vi: 'Vừa (4px)', en: 'Medium (4px)', zh: '中 (4px)' })}</option>
                    <option value={7}>{tx({ vi: 'Đậm (7px)', en: 'Thick (7px)', zh: '粗 (7px)' })}</option>
                  </select>
                </div>

                <div className="flex items-center gap-2">
                  <button
                    type="button"
                    disabled={strokes.length === 0}
                    onClick={() => setStrokes((prev) => prev.slice(0, -1))}
                    className="flex-1 h-8 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 font-bold text-[11px] inline-flex items-center justify-center gap-1 disabled:opacity-40"
                  >
                    <Undo2 className="w-3.5 h-3.5" /> {tx({ vi: 'Hoàn tác', en: 'Undo', zh: '撤销' })}
                  </button>
                  <button
                    type="button"
                    disabled={strokes.length === 0}
                    onClick={() => setStrokes([])}
                    className="flex-1 h-8 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-[11px] inline-flex items-center justify-center gap-1 disabled:opacity-40"
                  >
                    <Trash2 className="w-3.5 h-3.5" /> {tx({ vi: 'Xóa sạch', en: 'Clear All', zh: '清空' })}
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
              title={tx({ vi: 'Xóa nhanh nét vẽ', en: 'Clear ink strokes', zh: '清除笔迹' })}
            >
              <Eraser className="w-3.5 h-3.5" />
              {tx({ vi: 'Xóa nét', en: 'Clear', zh: '清屏' })}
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
            title={tx({ vi: 'Thanh công cụ Bục giảng', en: 'Podium Toolbar', zh: '讲台工具栏' })}
          >
            <Wrench className="w-3.5 h-3.5 text-amber-300" />
            <span className="hidden sm:inline">
              {tx({ vi: 'Bục giảng', en: 'Podium', zh: '讲台工具' })}
            </span>
          </button>
        </div>
      </div>
    </>
  );
};
