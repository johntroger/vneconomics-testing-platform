import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import jsQR from 'jsqr';
import {
  Camera,
  CheckCircle2,
  Printer,
  RefreshCw,
  Send,
  StopCircle,
  Upload,
  Users,
  X,
} from 'lucide-react';
import {
  detectMultipleQrCardsInImageData,
  generatePrintableQrCardsHtml,
  type DetectedQrCard,
  type QrCardChoice,
} from '../../utils/qrVotingCards';

interface QrVotingScannerModalProps {
  open: boolean;
  onClose: () => void;
  mode: 'POLL' | 'GAME';
  questionTitle: string;
  optionLabels?: Array<{ key: QrCardChoice; id: string; text: string }>;
  onSubmitBatch: (
    cards: Array<{ cardNumber: number; studentName: string; choice: QrCardChoice }>,
  ) => Promise<{ ok: boolean; submittedCount: number; message?: string }>;
}

export const QrVotingScannerModal: React.FC<QrVotingScannerModalProps> = ({
  open,
  onClose,
  mode,
  questionTitle,
  optionLabels = [
    { key: 'A', id: 'A', text: 'Phương án A' },
    { key: 'B', id: 'B', text: 'Phương án B' },
    { key: 'C', id: 'C', text: 'Phương án C' },
    { key: 'D', id: 'D', text: 'Phương án D' },
  ],
  onSubmitBatch,
}) => {
  const [activeTab, setActiveTab] = useState<'SCAN' | 'PRINT'>('SCAN');
  const [cardCount, setCardCount] = useState<number>(45);
  const [cardsPerPage, setCardsPerPage] = useState<2 | 4>(2);
  const [rosterText, setRosterText] = useState<string>('');
  const [cameraActive, setCameraActive] = useState(false);
  const [cameraError, setCameraError] = useState<string | null>(null);
  const [scannedMap, setScannedMap] = useState<Record<number, DetectedQrCard>>({});
  const [submitting, setSubmitting] = useState(false);
  const [submitNotice, setSubmitNotice] = useState<string | null>(null);
  const [printing, setPrinting] = useState(false);

  const videoRef = useRef<HTMLVideoElement | null>(null);
  const overlayCanvasRef = useRef<HTMLCanvasElement | null>(null);
  const scratchCanvasRef = useRef<HTMLCanvasElement | null>(null);
  const streamRef = useRef<MediaStream | null>(null);
  const timerRef = useRef<number | null>(null);

  const rosterNames = useMemo(
    () =>
      rosterText
        .split(/\r?\n/)
        .map((s) => s.trim())
        .filter(Boolean),
    [rosterText],
  );

  const stopCamera = useCallback(() => {
    if (timerRef.current !== null) {
      window.clearInterval(timerRef.current);
      timerRef.current = null;
    }
    if (streamRef.current) {
      streamRef.current.getTracks().forEach((t) => t.stop());
      streamRef.current = null;
    }
    setCameraActive(false);
  }, []);

  useEffect(() => {
    if (!open) {
      stopCamera();
    }
    return () => {
      stopCamera();
    };
  }, [open, stopCamera]);

  const drawOverlay = useCallback((cards: DetectedQrCard[], w: number, h: number) => {
    const canvas = overlayCanvasRef.current;
    if (!canvas) return;
    if (canvas.width !== w || canvas.height !== h) {
      canvas.width = w;
      canvas.height = h;
    }
    const ctx = canvas.getContext('2d');
    if (!ctx) return;
    ctx.clearRect(0, 0, w, h);

    for (const card of cards) {
      ctx.strokeStyle = '#10B981';
      ctx.lineWidth = 4;
      ctx.beginPath();
      ctx.moveTo(card.corners[0].x, card.corners[0].y);
      ctx.lineTo(card.corners[1].x, card.corners[1].y);
      ctx.lineTo(card.corners[2].x, card.corners[2].y);
      ctx.lineTo(card.corners[3].x, card.corners[3].y);
      ctx.closePath();
      ctx.stroke();

      const label = `#${String(card.cardNumber).padStart(2, '0')}: ${card.choice}`;
      ctx.font = 'bold 18px sans-serif';
      const tw = ctx.measureText(label).width + 16;
      ctx.fillStyle = '#065F46';
      ctx.fillRect(card.center.x - tw / 2, card.center.y - 16, tw, 30);
      ctx.fillStyle = '#FFFFFF';
      ctx.textAlign = 'center';
      ctx.textBaseline = 'middle';
      ctx.fillText(label, card.center.x, card.center.y);
    }
  }, []);

  const processFrame = useCallback(() => {
    const video = videoRef.current;
    if (!video || video.readyState < 2 || !video.videoWidth || !video.videoHeight) return;
    const w = video.videoWidth;
    const h = video.videoHeight;

    if (!scratchCanvasRef.current) {
      scratchCanvasRef.current = document.createElement('canvas');
    }
    const scratch = scratchCanvasRef.current;
    if (scratch.width !== w || scratch.height !== h) {
      scratch.width = w;
      scratch.height = h;
    }
    const sCtx = scratch.getContext('2d', { willReadFrequently: true });
    if (!sCtx) return;
    sCtx.drawImage(video, 0, 0, w, h);
    const imgData = sCtx.getImageData(0, 0, w, h);
    const detected = detectMultipleQrCardsInImageData(imgData.data, w, h, jsQR, 40);
    drawOverlay(detected, w, h);

    if (detected.length > 0) {
      setScannedMap((prev) => {
        const next = { ...prev };
        for (const item of detected) {
          next[item.cardNumber] = item;
        }
        return next;
      });
    }
  }, [drawOverlay]);

  const startCamera = async () => {
    setCameraError(null);
    setSubmitNotice(null);
    try {
      const stream = await navigator.mediaDevices.getUserMedia({
        video: {
          facingMode: 'environment',
          width: { ideal: 1280 },
          height: { ideal: 720 },
        },
      });
      streamRef.current = stream;
      if (videoRef.current) {
        videoRef.current.srcObject = stream;
        await videoRef.current.play();
      }
      setCameraActive(true);
      timerRef.current = window.setInterval(processFrame, 320);
    } catch (err) {
      setCameraError(
        err instanceof Error
          ? `Không mở được camera: ${err.message}. Bạn vẫn có thể tải ảnh chụp lớp học lên để quét.`
          : 'Không có quyền truy cập camera.',
      );
    }
  };

  const handleImageUpload = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    e.target.value = '';
    if (!file) return;
    setCameraError(null);
    const url = URL.createObjectURL(file);
    try {
      const img = await new Promise<HTMLImageElement>((resolve, reject) => {
        const i = new Image();
        i.onload = () => resolve(i);
        i.onerror = reject;
        i.src = url;
      });
      const maxDim = 1600;
      const scale = Math.min(1, maxDim / Math.max(img.width, img.height));
      const w = Math.round(img.width * scale);
      const h = Math.round(img.height * scale);
      const canvas = document.createElement('canvas');
      canvas.width = w;
      canvas.height = h;
      const ctx = canvas.getContext('2d');
      if (!ctx) return;
      ctx.drawImage(img, 0, 0, w, h);
      const imgData = ctx.getImageData(0, 0, w, h);
      const detected = detectMultipleQrCardsInImageData(imgData.data, w, h, jsQR, 48);
      if (detected.length === 0) {
        setCameraError('Không tìm thấy thẻ QR hợp lệ (VNEQ:xx) trong ảnh vừa tải.');
      } else {
        setScannedMap((prev) => {
          const next = { ...prev };
          for (const d of detected) next[d.cardNumber] = d;
          return next;
        });
        setSubmitNotice(`Đã nhận diện thêm ${detected.length} thẻ từ ảnh chụp.`);
      }
    } finally {
      URL.revokeObjectURL(url);
    }
  };

  const scannedList = useMemo(
    () => Object.values(scannedMap).sort((a, b) => a.cardNumber - b.cardNumber),
    [scannedMap],
  );

  const choiceCounts = useMemo(() => {
    const counts: Record<QrCardChoice, number> = { A: 0, B: 0, C: 0, D: 0 };
    for (const c of scannedList) {
      counts[c.choice] += 1;
    }
    return counts;
  }, [scannedList]);

  const handleConfirmSubmit = async () => {
    if (scannedList.length === 0 || submitting) return;
    setSubmitting(true);
    setSubmitNotice(null);
    const payload = scannedList.map((item) => ({
      cardNumber: item.cardNumber,
      studentName:
        rosterNames[item.cardNumber - 1] || `Thẻ #${String(item.cardNumber).padStart(2, '0')}`,
      choice: item.choice,
    }));
    const res = await onSubmitBatch(payload);
    setSubmitting(false);
    setSubmitNotice(
      res.ok
        ? res.message || `Đã ghi nhận ${res.submittedCount} phiếu từ thẻ QR vào ${mode === 'POLL' ? 'Khảo sát' : 'Live Game'}!`
        : res.message || 'Có lỗi khi gửi dữ liệu thẻ QR.',
    );
  };

  const handlePrintCards = async () => {
    setPrinting(true);
    try {
      const html = await generatePrintableQrCardsHtml({
        count: cardCount,
        cardsPerPage,
        rosterNames,
        title: `Bộ Thẻ QR Lớp Học (${cardCount} thẻ)`,
      });
      const win = window.open('', '_blank', 'width=960,height=760');
      if (!win) {
        setCameraError('Trình duyệt đang chặn popup. Vui lòng cho phép mở tab in thẻ.');
        return;
      }
      win.document.open();
      win.document.write(html);
      win.document.close();
    } finally {
      setPrinting(false);
    }
  };

  if (!open) return null;

  return (
    <div className="fixed inset-0 z-50 bg-slate-950/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5">
      <div className="bg-white text-slate-900 rounded-3xl shadow-2xl w-full max-w-5xl max-h-[92vh] flex flex-col overflow-hidden border border-slate-200">
        {/* Header */}
        <div className="px-5 py-4 border-b border-slate-200 flex items-center justify-between gap-3 bg-slate-50">
          <div>
            <div className="flex items-center gap-2">
              <span className="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[11px] font-extrabold uppercase">
                Lớp không điện thoại (Plickers QR)
              </span>
              <h2 className="text-base sm:text-lg font-black text-slate-900">
                Quét Thẻ QR 4 Hướng
              </h2>
            </div>
            <p className="text-xs text-slate-500 mt-0.5 truncate max-w-xl">
              Câu hỏi hiện tại: <strong className="text-slate-700">{questionTitle}</strong>
            </p>
          </div>
          <button
            type="button"
            onClick={onClose}
            className="p-2 rounded-xl hover:bg-slate-200 text-slate-500"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        {/* Mode Tabs */}
        <div className="px-5 pt-3 border-b border-slate-200 flex items-center gap-2 bg-white">
          <button
            type="button"
            onClick={() => setActiveTab('SCAN')}
            className={`px-4 py-2 text-xs font-extrabold rounded-t-xl border-b-2 transition ${
              activeTab === 'SCAN'
                ? 'border-emerald-600 text-emerald-700 bg-emerald-50/60'
                : 'border-transparent text-slate-500 hover:text-slate-800'
            }`}
          >
            <Camera className="w-3.5 h-3.5 inline mr-1.5" />
            Quét Camera trực tiếp ({scannedList.length}/{cardCount})
          </button>
          <button
            type="button"
            onClick={() => setActiveTab('PRINT')}
            className={`px-4 py-2 text-xs font-extrabold rounded-t-xl border-b-2 transition ${
              activeTab === 'PRINT'
                ? 'border-indigo-600 text-indigo-700 bg-indigo-50/60'
                : 'border-transparent text-slate-500 hover:text-slate-800'
            }`}
          >
            <Printer className="w-3.5 h-3.5 inline mr-1.5" />
            In Bộ Thẻ Giấy (45–60 thẻ A4)
          </button>
        </div>

        {/* Content */}
        <div className="flex-1 overflow-y-auto p-5">
          {activeTab === 'SCAN' ? (
            <div className="grid grid-cols-1 lg:grid-cols-12 gap-5">
              {/* Left: Camera / Upload Viewport */}
              <div className="lg:col-span-7 space-y-3">
                <div className="relative rounded-2xl overflow-hidden bg-slate-900 aspect-video flex items-center justify-center border border-slate-800">
                  <video
                    ref={videoRef}
                    playsInline
                    muted
                    className={`w-full h-full object-cover ${cameraActive ? 'block' : 'hidden'}`}
                  />
                  <canvas
                    ref={overlayCanvasRef}
                    className="absolute inset-0 w-full h-full pointer-events-none object-cover"
                  />
                  {!cameraActive && (
                    <div className="text-center p-6 space-y-3">
                      <Camera className="w-10 h-10 text-emerald-400 mx-auto" />
                      <p className="text-sm text-slate-200 font-semibold max-w-sm">
                        Bật camera và quét ngang qua lớp học. Hệ thống tự đọc hướng xoay A / B / C / D của nhiều thẻ cùng lúc.
                      </p>
                      <div className="flex flex-wrap items-center justify-center gap-2">
                        <button
                          type="button"
                          onClick={() => void startCamera()}
                          className="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-extrabold text-xs flex items-center gap-1.5"
                        >
                          <Camera className="w-4 h-4" /> Bật Camera Quét Lớp
                        </button>
                        <label className="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs flex items-center gap-1.5 cursor-pointer border border-slate-600">
                          <Upload className="w-4 h-4" /> Tải Ảnh Lớp Học
                          <input
                            type="file"
                            accept="image/*"
                            capture="environment"
                            onChange={(e) => void handleImageUpload(e)}
                            className="hidden"
                          />
                        </label>
                      </div>
                    </div>
                  )}
                </div>

                {cameraActive && (
                  <div className="flex items-center justify-between gap-2">
                    <span className="text-xs font-bold text-emerald-700 flex items-center gap-1.5">
                      <span className="w-2 h-2 rounded-full bg-emerald-500 animate-ping" />
                      Đang quét liên tục (3 khung/giây)...
                    </span>
                    <button
                      type="button"
                      onClick={stopCamera}
                      className="px-3 py-1.5 rounded-xl bg-rose-100 text-rose-700 hover:bg-rose-200 text-xs font-bold flex items-center gap-1.5"
                    >
                      <StopCircle className="w-4 h-4" /> Tạm dừng Camera
                    </button>
                  </div>
                )}

                {cameraError && (
                  <div className="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold">
                    {cameraError}
                  </div>
                )}
                {submitNotice && (
                  <div className="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2">
                    <CheckCircle2 className="w-4 h-4 shrink-0" />
                    {submitNotice}
                  </div>
                )}

                {/* Quick Choice Distribution */}
                <div className="grid grid-cols-4 gap-2">
                  {(['A', 'B', 'C', 'D'] as QrCardChoice[]).map((ltr, idx) => {
                    const opt = optionLabels[idx];
                    return (
                      <div
                        key={ltr}
                        className="p-2.5 rounded-xl bg-slate-50 border border-slate-200 text-center"
                      >
                        <div className="text-xs font-black text-slate-900">
                          {ltr}: {choiceCounts[ltr]} phiếu
                        </div>
                        {opt && (
                          <div className="text-[11px] text-slate-500 truncate">{opt.text}</div>
                        )}
                      </div>
                    );
                  })}
                </div>
              </div>

              {/* Right: Scanned Student Checklist */}
              <div className="lg:col-span-5 flex flex-col gap-3">
                <div className="flex items-center justify-between">
                  <div className="text-xs font-extrabold text-slate-700 flex items-center gap-1.5">
                    <Users className="w-4 h-4 text-emerald-600" />
                    Danh sách đã quét ({scannedList.length} thẻ)
                  </div>
                  <button
                    type="button"
                    onClick={() => {
                      setScannedMap({});
                      setSubmitNotice(null);
                    }}
                    className="text-xs font-bold text-slate-500 hover:text-rose-600 flex items-center gap-1"
                  >
                    <RefreshCw className="w-3.5 h-3.5" /> Xóa quét lại
                  </button>
                </div>

                <div className="grid grid-cols-5 gap-1.5 max-h-64 overflow-y-auto p-2 rounded-2xl bg-slate-50 border border-slate-200">
                  {Array.from({ length: cardCount }, (_, idx) => idx + 1).map((num) => {
                    const hit = scannedMap[num];
                    return (
                      <div
                        key={num}
                        title={rosterNames[num - 1] || `Thẻ #${num}`}
                        className={`px-2 py-1.5 rounded-lg text-center border text-xs font-bold transition ${
                          hit
                            ? 'bg-emerald-600 text-white border-emerald-700 shadow-xs'
                            : 'bg-white text-slate-400 border-slate-200'
                        }`}
                      >
                        <div>#{String(num).padStart(2, '0')}</div>
                        <div className="text-[10px] font-black">
                          {hit ? `Chọn ${hit.choice}` : '—'}
                        </div>
                      </div>
                    );
                  })}
                </div>

                <button
                  type="button"
                  disabled={scannedList.length === 0 || submitting}
                  onClick={() => void handleConfirmSubmit()}
                  className="w-full py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 disabled:opacity-40 text-white font-extrabold text-sm flex items-center justify-center gap-2 shadow-lg shadow-emerald-600/20"
                >
                  <Send className="w-4 h-4" />
                  {submitting
                    ? 'Đang đẩy phiếu lên màn chiếu...'
                    : `Xác nhận & Đẩy ${scannedList.length} phiếu lên màn chiếu`}
                </button>
              </div>
            </div>
          ) : (
            <div className="max-w-2xl mx-auto space-y-4">
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <label className="block space-y-1.5">
                  <span className="text-xs font-bold text-slate-700">Số lượng thẻ cần in</span>
                  <select
                    value={cardCount}
                    onChange={(e) => setCardCount(Number(e.target.value))}
                    className="w-full h-10 px-3 rounded-xl border border-slate-300 text-sm font-bold"
                  >
                    <option value={30}>30 thẻ (Lớp nhỏ)</option>
                    <option value={45}>45 thẻ (Lớp phổ thông / ĐH)</option>
                    <option value={60}>60 thẻ (Giảng đường lớn)</option>
                  </select>
                </label>

                <label className="block space-y-1.5">
                  <span className="text-xs font-bold text-slate-700">Bố cục trang A4</span>
                  <select
                    value={cardsPerPage}
                    onChange={(e) => setCardsPerPage(Number(e.target.value) as 2 | 4)}
                    className="w-full h-10 px-3 rounded-xl border border-slate-300 text-sm font-bold"
                  >
                    <option value={2}>2 thẻ / trang A4 (To rõ, quét xa 8–10m)</option>
                    <option value={4}>4 thẻ / trang A4 (Tiết kiệm giấy)</option>
                  </select>
                </label>
              </div>

              <label className="block space-y-1.5">
                <span className="text-xs font-bold text-slate-700">
                  Danh sách tên học sinh/sinh viên (tùy chọn — mỗi dòng 1 tên ứng với #01, #02...)
                </span>
                <textarea
                  rows={5}
                  value={rosterText}
                  onChange={(e) => setRosterText(e.target.value)}
                  placeholder={'Nguyễn Văn An\nTrần Thị Bình\nLê Hoàng Cường...'}
                  className="w-full p-3 rounded-xl border border-slate-300 text-xs font-mono"
                />
              </label>

              <button
                type="button"
                disabled={printing}
                onClick={() => void handlePrintCards()}
                className="w-full py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-sm flex items-center justify-center gap-2 shadow-lg"
              >
                <Printer className="w-4 h-4" />
                {printing ? 'Đang tạo bộ thẻ QR...' : `Tạo & In Bộ ${cardCount} Thẻ QR (PDF / A4)`}
              </button>
            </div>
          )}
        </div>
      </div>
    </div>
  );
};
