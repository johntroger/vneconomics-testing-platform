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
import { useTranslation } from '../../i18n';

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
  optionLabels,
  onSubmitBatch,
}) => {
  const { tx } = useTranslation();
  const resolvedOptionLabels = useMemo(
    () =>
      optionLabels ?? [
        { key: 'A' as const, id: 'A', text: tx({ vi: 'Phương án A', en: 'Option A', zh: '选项 A' }) },
        { key: 'B' as const, id: 'B', text: tx({ vi: 'Phương án B', en: 'Option B', zh: '选项 B' }) },
        { key: 'C' as const, id: 'C', text: tx({ vi: 'Phương án C', en: 'Option C', zh: '选项 C' }) },
        { key: 'D' as const, id: 'D', text: tx({ vi: 'Phương án D', en: 'Option D', zh: '选项 D' }) },
      ],
    [optionLabels, tx],
  );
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
  const mountedRef = useRef(true);
  useEffect(() => {
    mountedRef.current = true;
    return () => {
      mountedRef.current = false;
    };
  }, []);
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
      if (!mountedRef.current) {
        stream.getTracks().forEach((t) => t.stop());
        return;
      }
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
          ? tx({
              vi: `Không mở được camera: ${err.message}. Bạn vẫn có thể tải ảnh chụp lớp học lên để quét.`,
              en: `Could not open camera: ${err.message}. You can still upload a classroom photo to scan.`,
              zh: `无法打开摄像头：${err.message}。您仍可上传教室照片进行扫描。`,
            })
          : tx({
              vi: 'Không có quyền truy cập camera.',
              en: 'Camera permission denied.',
              zh: '未获得摄像头访问权限。',
            }),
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
        setCameraError(
          tx({
            vi: 'Không tìm thấy thẻ QR hợp lệ (VNEQ:xx) trong ảnh vừa tải.',
            en: 'No valid QR cards (VNEQ:xx) found in the uploaded photo.',
            zh: '在上传的照片中未检测到有效的 QR 答题卡（VNEQ:xx）。',
          }),
        );
      } else {
        setScannedMap((prev) => {
          const next = { ...prev };
          for (const d of detected) next[d.cardNumber] = d;
          return next;
        });
        setSubmitNotice(
          tx({
            vi: `Đã nhận diện thêm ${detected.length} thẻ từ ảnh chụp.`,
            en: `Detected ${detected.length} more card(s) from the photo.`,
            zh: `已从照片中新识别出 ${detected.length} 张答题卡。`,
          }),
        );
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
        rosterNames[item.cardNumber - 1] ||
        tx({
          vi: `Thẻ #${String(item.cardNumber).padStart(2, '0')}`,
          en: `Card #${String(item.cardNumber).padStart(2, '0')}`,
          zh: `卡片 #${String(item.cardNumber).padStart(2, '0')}`,
        }),
      choice: item.choice,
    }));
    const res = await onSubmitBatch(payload);
    setSubmitting(false);
    const modeLabel =
      mode === 'POLL'
        ? tx({ vi: 'Khảo sát', en: 'Poll', zh: '课堂投票' })
        : tx({ vi: 'Live Game', en: 'Live Game', zh: '实时竞赛' });
    setSubmitNotice(
      res.ok
        ? res.message ||
            tx({
              vi: `Đã ghi nhận ${res.submittedCount} phiếu từ thẻ QR vào ${modeLabel}!`,
              en: `Recorded ${res.submittedCount} QR card votes into ${modeLabel}!`,
              zh: `已将 ${res.submittedCount} 份 QR 答题卡投票录入${modeLabel}！`,
            })
        : res.message ||
            tx({
              vi: 'Có lỗi khi gửi dữ liệu thẻ QR.',
              en: 'Error submitting QR card data.',
              zh: '提交 QR 答题卡数据时出错。',
            }),
    );
  };

  const handlePrintCards = async () => {
    setPrinting(true);
    try {
      const html = await generatePrintableQrCardsHtml({
        count: cardCount,
        cardsPerPage,
        rosterNames,
        title: tx({
          vi: `Bộ Thẻ QR Lớp Học (${cardCount} thẻ)`,
          en: `Classroom QR Card Set (${cardCount} cards)`,
          zh: `课堂 QR 答题卡套装（${cardCount} 张）`,
        }),
      });
      const win = window.open('', '_blank', 'width=960,height=760');
      if (!win) {
        setCameraError(
          tx({
            vi: 'Trình duyệt đang chặn popup. Vui lòng cho phép mở tab in thẻ.',
            en: 'Popup blocked by browser. Please allow opening the print tab.',
            zh: '浏览器拦截了弹窗，请允许打开打印标签页。',
          }),
        );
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
                {tx({
                  vi: 'Lớp không điện thoại (Plickers QR)',
                  en: 'Phone-Free Class (Plickers QR)',
                  zh: '无手机课堂 (Plickers QR)',
                })}
              </span>
              <h2 className="text-base sm:text-lg font-black text-slate-900">
                {tx({
                  vi: 'Quét Thẻ QR 4 Hướng',
                  en: '4-Way QR Card Scanner',
                  zh: '四向 QR 答题卡扫描',
                })}
              </h2>
            </div>
            <p className="text-xs text-slate-500 mt-0.5 truncate max-w-xl">
              {tx({
                vi: 'Câu hỏi hiện tại:',
                en: 'Current question:',
                zh: '当前题目：',
              })}{' '}
              <strong className="text-slate-700">{questionTitle}</strong>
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
            {tx({
              vi: `Quét Camera trực tiếp (${scannedList.length}/${cardCount})`,
              en: `Live Camera Scan (${scannedList.length}/${cardCount})`,
              zh: `实时摄像头扫描 (${scannedList.length}/${cardCount})`,
            })}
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
            {tx({
              vi: 'In Bộ Thẻ Giấy (45–60 thẻ A4)',
              en: 'Print Paper Cards (45–60 A4 cards)',
              zh: '打印纸质答题卡（45–60 张 A4）',
            })}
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
                        {tx({
                          vi: 'Bật camera và quét ngang qua lớp học. Hệ thống tự đọc hướng xoay A / B / C / D của nhiều thẻ cùng lúc.',
                          en: 'Turn on the camera and pan across the classroom. The system automatically reads A / B / C / D orientations of multiple cards at once.',
                          zh: '开启摄像头并横扫教室，系统可同时自动识别多张卡片的 A / B / C / D 朝向。',
                        })}
                      </p>
                      <div className="flex flex-wrap items-center justify-center gap-2">
                        <button
                          type="button"
                          onClick={() => void startCamera()}
                          className="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-extrabold text-xs flex items-center gap-1.5"
                        >
                          <Camera className="w-4 h-4" />{' '}
                          {tx({
                            vi: 'Bật Camera Quét Lớp',
                            en: 'Start Classroom Camera',
                            zh: '开启摄像头扫描全班',
                          })}
                        </button>
                        <label className="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs flex items-center gap-1.5 cursor-pointer border border-slate-600">
                          <Upload className="w-4 h-4" />{' '}
                          {tx({
                            vi: 'Tải Ảnh Lớp Học',
                            en: 'Upload Classroom Photo',
                            zh: '上传课堂照片',
                          })}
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
                      {tx({
                        vi: 'Đang quét liên tục (3 khung/giây)...',
                        en: 'Scanning continuously (3 fps)...',
                        zh: '正在持续扫描（3 帧/秒）...',
                      })}
                    </span>
                    <button
                      type="button"
                      onClick={stopCamera}
                      className="px-3 py-1.5 rounded-xl bg-rose-100 text-rose-700 hover:bg-rose-200 text-xs font-bold flex items-center gap-1.5"
                    >
                      <StopCircle className="w-4 h-4" />{' '}
                      {tx({
                        vi: 'Tạm dừng Camera',
                        en: 'Pause Camera',
                        zh: '暂停摄像头',
                      })}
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
                    const opt = resolvedOptionLabels[idx];
                    return (
                      <div
                        key={ltr}
                        className="p-2.5 rounded-xl bg-slate-50 border border-slate-200 text-center"
                      >
                        <div className="text-xs font-black text-slate-900">
                          {ltr}: {choiceCounts[ltr]}{' '}
                          {tx({ vi: 'phiếu', en: 'votes', zh: '票' })}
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
                    {tx({
                      vi: `Danh sách đã quét (${scannedList.length} thẻ)`,
                      en: `Scanned List (${scannedList.length} cards)`,
                      zh: `已扫描列表（${scannedList.length} 张）`,
                    })}
                  </div>
                  <button
                    type="button"
                    onClick={() => {
                      setScannedMap({});
                      setSubmitNotice(null);
                    }}
                    className="text-xs font-bold text-slate-500 hover:text-rose-600 flex items-center gap-1"
                  >
                    <RefreshCw className="w-3.5 h-3.5" />{' '}
                    {tx({ vi: 'Xóa quét lại', en: 'Clear & Rescan', zh: '清空重扫' })}
                  </button>
                </div>

                <div className="grid grid-cols-5 gap-1.5 max-h-64 overflow-y-auto p-2 rounded-2xl bg-slate-50 border border-slate-200">
                  {Array.from({ length: cardCount }, (_, idx) => idx + 1).map((num) => {
                    const hit = scannedMap[num];
                    return (
                      <div
                        key={num}
                        title={
                          rosterNames[num - 1] ||
                          tx({
                            vi: `Thẻ #${num}`,
                            en: `Card #${num}`,
                            zh: `卡片 #${num}`,
                          })
                        }
                        className={`px-2 py-1.5 rounded-lg text-center border text-xs font-bold transition ${
                          hit
                            ? 'bg-emerald-600 text-white border-emerald-700 shadow-xs'
                            : 'bg-white text-slate-400 border-slate-200'
                        }`}
                      >
                        <div>#{String(num).padStart(2, '0')}</div>
                        <div className="text-[10px] font-black">
                          {hit
                            ? tx({
                                vi: `Chọn ${hit.choice}`,
                                en: `Pick ${hit.choice}`,
                                zh: `选 ${hit.choice}`,
                              })
                            : '—'}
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
                    ? tx({
                        vi: 'Đang đẩy phiếu lên màn chiếu...',
                        en: 'Sending votes to stage...',
                        zh: '正在发送投票到大屏...',
                      })
                    : tx({
                        vi: `Xác nhận & Đẩy ${scannedList.length} phiếu lên màn chiếu`,
                        en: `Confirm & Send ${scannedList.length} Votes to Screen`,
                        zh: `确认并发送 ${scannedList.length} 份投票到大屏`,
                      })}
                </button>
              </div>
            </div>
          ) : (
            <div className="max-w-2xl mx-auto space-y-4">
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <label className="block space-y-1.5">
                  <span className="text-xs font-bold text-slate-700">
                    {tx({
                      vi: 'Số lượng thẻ cần in',
                      en: 'Number of cards to print',
                      zh: '需打印卡片数量',
                    })}
                  </span>
                  <select
                    value={cardCount}
                    onChange={(e) => setCardCount(Number(e.target.value))}
                    className="w-full h-10 px-3 rounded-xl border border-slate-300 text-sm font-bold"
                  >
                    <option value={30}>
                      {tx({
                        vi: '30 thẻ (Lớp nhỏ)',
                        en: '30 cards (Small class)',
                        zh: '30 张（小班）',
                      })}
                    </option>
                    <option value={45}>
                      {tx({
                        vi: '45 thẻ (Lớp phổ thông / ĐH)',
                        en: '45 cards (Standard / University class)',
                        zh: '45 张（标准班 / 大学课堂）',
                      })}
                    </option>
                    <option value={60}>
                      {tx({
                        vi: '60 thẻ (Giảng đường lớn)',
                        en: '60 cards (Large lecture hall)',
                        zh: '60 张（大阶梯教室）',
                      })}
                    </option>
                  </select>
                </label>

                <label className="block space-y-1.5">
                  <span className="text-xs font-bold text-slate-700">
                    {tx({
                      vi: 'Bố cục trang A4',
                      en: 'A4 Page Layout',
                      zh: 'A4 页面布局',
                    })}
                  </span>
                  <select
                    value={cardsPerPage}
                    onChange={(e) => setCardsPerPage(Number(e.target.value) as 2 | 4)}
                    className="w-full h-10 px-3 rounded-xl border border-slate-300 text-sm font-bold"
                  >
                    <option value={2}>
                      {tx({
                        vi: '2 thẻ / trang A4 (To rõ, quét xa 8–10m)',
                        en: '2 cards / A4 page (Large, 8–10m scan range)',
                        zh: '2 张 / A4 页（大图清晰，8–10 米远距可扫）',
                      })}
                    </option>
                    <option value={4}>
                      {tx({
                        vi: '4 thẻ / trang A4 (Tiết kiệm giấy)',
                        en: '4 cards / A4 page (Paper-saving)',
                        zh: '4 张 / A4 页（节省纸张）',
                      })}
                    </option>
                  </select>
                </label>
              </div>

              <label className="block space-y-1.5">
                <span className="text-xs font-bold text-slate-700">
                  {tx({
                    vi: 'Danh sách tên học sinh/sinh viên (tùy chọn — mỗi dòng 1 tên ứng với #01, #02...)',
                    en: 'Student roster names (optional — one name per line matching #01, #02...)',
                    zh: '学生名单（可选——每行一个姓名，依次对应 #01、#02...）',
                  })}
                </span>
                <textarea
                  rows={5}
                  value={rosterText}
                  onChange={(e) => setRosterText(e.target.value)}
                  placeholder={tx({
                    vi: 'Nguyễn Văn An\nTrần Thị Bình\nLê Hoàng Cường...',
                    en: 'Alex Nguyen\nJamie Tran\nChris Le...',
                    zh: '张明\n李华\n王芳...',
                  })}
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
                {printing
                  ? tx({
                      vi: 'Đang tạo bộ thẻ QR...',
                      en: 'Generating QR card set...',
                      zh: '正在生成 QR 答题卡...',
                    })
                  : tx({
                      vi: `Tạo & In Bộ ${cardCount} Thẻ QR (PDF / A4)`,
                      en: `Generate & Print ${cardCount} QR Cards (PDF / A4)`,
                      zh: `生成并打印 ${cardCount} 张 QR 答题卡 (PDF / A4)`,
                    })}
              </button>
            </div>
          )}
        </div>
      </div>
    </div>
  );
};
