import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import jsQR from 'jsqr';
import {
  Camera,
  CheckCircle2,
  FileCheck2,
  Save,
  Sparkles,
  StopCircle,
  Upload,
  X,
} from 'lucide-react';
import type { Exam, Question } from '../../types/exam';
import {
  generatePaperExamVariants,
  type PaperExamVariant,
} from '../../utils/paperExamDocxExporter';
import {
  applyHomography,
  findFourCornerFiducials,
  gradeOmrSheetFromGrayscale,
  parseOmrQrMetadata,
  rgbaToGrayscale,
  type OmrScanResult,
} from '../../utils/omrVisionEngine';
import { apiRequestDetailed } from '../../services/apiClient';
import { useTranslation } from '../../i18n';

interface OmrSheetScannerModalProps {
  open: boolean;
  onClose: () => void;
  exam: Exam;
  questions: Question[];
  onSavedSuccess?: (summary: string) => void;
}

export const OmrSheetScannerModal: React.FC<OmrSheetScannerModalProps> = ({
  open,
  onClose,
  exam,
  questions,
  onSavedSuccess,
}) => {
  const { tx } = useTranslation();
  const [variants, setVariants] = useState<PaperExamVariant[]>([]);
  const [selectedCode, setSelectedCode] = useState<string>('101');
  const [paperSize, setPaperSize] = useState<'A4' | 'A5'>('A4');
  const [cameraActive, setCameraActive] = useState(false);
  const [statusMsg, setStatusMsg] = useState<string | null>(null);
  const [errorMsg, setErrorMsg] = useState<string | null>(null);
  const [scanResult, setScanResult] = useState<OmrScanResult | null>(null);
  const [studentCodeInput, setStudentCodeInput] = useState<string>('');
  const [studentNameInput, setStudentNameInput] = useState<string>('');
  const [classNameInput, setClassNameInput] = useState<string>('');
  const [saving, setSaving] = useState(false);

  const videoRef = useRef<HTMLVideoElement | null>(null);
  const previewCanvasRef = useRef<HTMLCanvasElement | null>(null);
  const streamRef = useRef<MediaStream | null>(null);
  const mountedRef = useRef(true);
  useEffect(() => {
    mountedRef.current = true;
    return () => {
      mountedRef.current = false;
    };
  }, []);

  useEffect(() => {
    if (!open) return;
    const generated = generatePaperExamVariants(exam, questions, {
      codeCount: 4,
      startingCode: 101,
      layoutMode: 'STANDARD',
    });
    setVariants(generated);
    if (generated[0]) setSelectedCode(generated[0].code);
  }, [open, exam, questions]);

  const stopCamera = useCallback(() => {
    if (streamRef.current) {
      streamRef.current.getTracks().forEach((t) => t.stop());
      streamRef.current = null;
    }
    setCameraActive(false);
  }, []);

  useEffect(() => {
    if (!open) stopCamera();
    return () => stopCamera();
  }, [open, stopCamera]);

  const activeVariant = useMemo(
    () => variants.find((v) => v.code === selectedCode) ?? variants[0],
    [variants, selectedCode],
  );

  const runOmrPipelineOnCanvas = useCallback(
    (canvas: HTMLCanvasElement) => {
      setErrorMsg(null);
      setStatusMsg(null);
      const ctx = canvas.getContext('2d', { willReadFrequently: true });
      if (!ctx) return;

      const w = canvas.width;
      const h = canvas.height;
      const imgData = ctx.getImageData(0, 0, w, h);

      // 1. Optional QR metadata check at top-right / full image
      const qrHit = jsQR(imgData.data, w, h, { inversionAttempts: 'dontInvert' });
      const qrMeta = qrHit ? parseOmrQrMetadata(qrHit.data) : null;
      const effectiveSize = qrMeta?.size ?? paperSize;
      const effectiveMcq = qrMeta?.mcq ?? Math.max(20, activeVariant?.part1Count ?? 40);

      // 2. Find 4 corner black fiducial squares
      const gray = rgbaToGrayscale(imgData.data, w, h);
      const corners = findFourCornerFiducials(gray, w, h);
      if (!corners) {
        setErrorMsg(
          tx({
            vi: 'Chưa nhận đủ 4 ô vuông đen ở 4 góc phiếu OMR. Vui lòng chụp thẳng góc, đủ sáng và thấy rõ cả 4 góc phiếu.',
            en: 'Could not detect all 4 black corner squares on the OMR sheet. Please hold the camera straight, use good lighting, and keep all 4 corners visible.',
            zh: '未完整识别答题卡四角的黑色定位方块。请正对拍摄、保持充足光线并确保四角完整入镜。',
          }),
        );
        return;
      }

      // 3. Grade OMR bubbles
      const graded = gradeOmrSheetFromGrayscale({
        gray,
        width: w,
        height: h,
        corners,
        size: effectiveSize,
        maxMcq: effectiveMcq,
        variants,
        preferredExamCode: selectedCode,
      });
      if (!graded) {
        setErrorMsg(
          tx({
            vi: 'Không thể tính ma trận phối cảnh 4 góc. Vui lòng chụp lại rõ nét hơn.',
            en: 'Could not compute the 4-corner perspective matrix. Please take a sharper photo.',
            zh: '无法计算四角透视变换矩阵，请重新拍摄更清晰的照片。',
          }),
        );
        return;
      }

      // 4. Draw AR overlay onto previewCanvasRef
      const preview = previewCanvasRef.current;
      if (preview) {
        preview.width = w;
        preview.height = h;
        const pCtx = preview.getContext('2d');
        if (pCtx) {
          pCtx.drawImage(canvas, 0, 0, w, h);
          // Draw 4 corner crosshairs
          pCtx.strokeStyle = '#06B6D4';
          pCtx.lineWidth = Math.max(3, Math.round(w * 0.004));
          for (const c of corners) {
            pCtx.strokeRect(c.x - 16, c.y - 16, 32, 32);
          }

          // Draw AR circles for each graded question
          const ringR = Math.max(8, Math.round(w * 0.009));
          for (const item of graded.gradedItems) {
            if (item.selectedCenter) {
              const pt = applyHomography(
                graded.homography,
                item.selectedCenter.x,
                item.selectedCenter.y,
              );
              pCtx.beginPath();
              pCtx.arc(pt.x, pt.y, ringR, 0, Math.PI * 2);
              pCtx.strokeStyle = item.isCorrect ? '#10B981' : '#EF4444';
              pCtx.lineWidth = 3.5;
              pCtx.stroke();
            }
            if (!item.isCorrect && item.correctCenter) {
              const pt = applyHomography(
                graded.homography,
                item.correctCenter.x,
                item.correctCenter.y,
              );
              pCtx.beginPath();
              pCtx.arc(pt.x, pt.y, ringR, 0, Math.PI * 2);
              pCtx.strokeStyle = '#F59E0B';
              pCtx.lineWidth = 3.5;
              pCtx.stroke();
            }
          }
        }
      }

      setScanResult(graded);
      setStudentCodeInput(graded.studentCode);
      setStatusMsg(
        tx({
          vi: `Đã chấm xong phiếu SBD ${graded.studentCode} (Mã đề ${graded.examCode}): ${graded.correctCount}/${graded.totalQuestions} câu đúng (${graded.score10}/10 điểm).`,
          en: `Graded sheet for ID ${graded.studentCode} (Code ${graded.examCode}): ${graded.correctCount}/${graded.totalQuestions} correct (${graded.score10}/10 pts).`,
          zh: `已完成考号 ${graded.studentCode}（试卷代码 ${graded.examCode}）的阅卷：答对 ${graded.correctCount}/${graded.totalQuestions} 题（${graded.score10}/10 分）。`,
        }),
      );
    },
    [activeVariant?.part1Count, paperSize, selectedCode, tx, variants],
  );

  const startCamera = async () => {
    setErrorMsg(null);
    try {
      const stream = await navigator.mediaDevices.getUserMedia({
        video: {
          facingMode: 'environment',
          width: { ideal: 1600 },
          height: { ideal: 1200 },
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
    } catch (err) {
      setErrorMsg(
        err instanceof Error
          ? tx({
              vi: `Không mở được camera: ${err.message}. Hãy dùng nút "Chụp / Tải Ảnh Phiếu OMR".`,
              en: `Could not open camera: ${err.message}. Please use the "Capture / Upload Sheet" button.`,
              zh: `无法打开摄像头：${err.message}。请使用“拍照 / 上传答题卡”按钮。`,
            })
          : tx({
              vi: 'Không có quyền camera.',
              en: 'Camera permission denied.',
              zh: '未获得摄像头权限。',
            }),
      );
    }
  };

  const captureFromVideo = () => {
    const video = videoRef.current;
    if (!video || video.readyState < 2) return;
    const canvas = document.createElement('canvas');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
    stopCamera();
    runOmrPipelineOnCanvas(canvas);
  };

  const handleUploadImage = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    e.target.value = '';
    if (!file) return;
    stopCamera();
    const url = URL.createObjectURL(file);
    try {
      const img = await new Promise<HTMLImageElement>((resolve, reject) => {
        const i = new Image();
        i.onload = () => resolve(i);
        i.onerror = reject;
        i.src = url;
      });
      const maxDim = 1800;
      const scale = Math.min(1, maxDim / Math.max(img.width, img.height));
      const canvas = document.createElement('canvas');
      canvas.width = Math.round(img.width * scale);
      canvas.height = Math.round(img.height * scale);
      const ctx = canvas.getContext('2d');
      if (!ctx) return;
      ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
      runOmrPipelineOnCanvas(canvas);
    } finally {
      URL.revokeObjectURL(url);
    }
  };

  const handleSaveToAttempts = async () => {
    if (!scanResult || saving) return;
    const sbd = studentCodeInput.trim() || scanResult.studentCode;
    if (!sbd) {
      setErrorMsg(
        tx({
          vi: 'Vui lòng nhập Số báo danh / MSSV trước khi lưu.',
          en: 'Please enter a Student ID / Candidate Number before saving.',
          zh: '保存前请先输入考号 / 学号。',
        }),
      );
      return;
    }
    setSaving(true);
    setErrorMsg(null);
    const part1Items = activeVariant?.items.filter((k) => k.part === 1) ?? [];
    const items = scanResult.gradedItems.map((it) => {
      const keyEntry = part1Items[it.questionNumber - 1];
      return {
        questionNumber: it.questionNumber,
        questionId: keyEntry?.question.id || `omr_q_${it.questionNumber}`,
        chapterCategory: keyEntry?.question.chapterCategory || '',
        selectedLetter: it.selectedLetter ?? '',
        correctLetter: it.correctLetter ?? '',
        isCorrect: it.isCorrect,
      };
    });

    const res = await apiRequestDetailed<{
      ok: boolean;
      attemptId?: string;
      scale10Score?: number;
      error?: string;
    }>('/api/attempts.php?action=import_omr_attempt', {
      method: 'POST',
      body: JSON.stringify({
        examId: exam.id,
        studentCode: sbd,
        studentName: studentNameInput.trim(),
        className: classNameInput.trim(),
        examCode: scanResult.examCode || selectedCode,
        items,
      }),
    });
    setSaving(false);

    if (!res.ok) {
      setErrorMsg(
        res.error ||
          tx({
            vi: 'Không lưu được bài OMR vào cơ sở dữ liệu.',
            en: 'Failed to save OMR attempt to the database.',
            zh: '无法将 OMR 答题记录保存到数据库。',
          }),
      );
      return;
    }
    const msg = tx({
      vi: `Đã lưu bài OMR của ${sbd} (${scanResult.score10}/10đ) vào Bảng điểm & Phân tích câu hỏi!`,
      en: `Saved OMR attempt for ${sbd} (${scanResult.score10}/10 pts) to Gradebook & Item Analysis!`,
      zh: `已将 ${sbd} 的 OMR 成绩（${scanResult.score10}/10 分）保存至成绩册与试题分析！`,
    });
    setStatusMsg(msg);
    onSavedSuccess?.(msg);
  };

  if (!open) return null;

  return (
    <div className="fixed inset-0 z-50 bg-slate-950/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5">
      <div className="bg-white text-slate-900 rounded-3xl shadow-2xl w-full max-w-6xl max-h-[92vh] flex flex-col overflow-hidden border border-slate-200">
        <div className="px-5 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
          <div>
            <div className="flex items-center gap-2">
              <span className="px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-700 text-[11px] font-extrabold uppercase">
                {tx({
                  vi: 'Web OMR Camera Grading',
                  en: 'Web OMR Camera Grading',
                  zh: 'Web OMR 拍照阅卷',
                })}
              </span>
              <h2 className="text-base sm:text-lg font-black">
                {tx({
                  vi: 'Chấm Phiếu Tô Trắc Nghiệm Giấy (AR)',
                  en: 'Paper Bubble Sheet AR Grader (OMR)',
                  zh: '纸质选择题答题卡 AR 阅卷 (OMR)',
                })}
              </h2>
            </div>
            <p className="text-xs text-slate-500 mt-0.5">
              {tx({ vi: 'Đề thi:', en: 'Exam:', zh: '试卷：' })}{' '}
              <strong className="text-slate-800">{exam.title}</strong>{' '}
              {tx({
                vi: '— Khớp 4 ô định vị góc từ phiếu Đợt 2.',
                en: '— Matches the 4 corner fiducial squares on the printed OMR sheet.',
                zh: '— 匹配答题卡四角黑色定位方块。',
              })}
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

        <div className="flex-1 overflow-y-auto p-5 grid grid-cols-1 lg:grid-cols-12 gap-5">
          {/* Left: Camera / AR Preview */}
          <div className="lg:col-span-7 space-y-3">
            <div className="flex flex-wrap items-center gap-2">
              <select
                value={selectedCode}
                onChange={(e) => setSelectedCode(e.target.value)}
                className="h-9 px-3 rounded-xl border border-slate-300 text-xs font-bold"
              >
                {variants.map((v) => (
                  <option key={v.code} value={v.code}>
                    {tx({
                      vi: `Mã đề ${v.code} (${v.part1Count} câu)`,
                      en: `Code ${v.code} (${v.part1Count} Qs)`,
                      zh: `试卷代码 ${v.code}（${v.part1Count} 题）`,
                    })}
                  </option>
                ))}
              </select>
              <select
                value={paperSize}
                onChange={(e) => setPaperSize(e.target.value as 'A4' | 'A5')}
                className="h-9 px-3 rounded-xl border border-slate-300 text-xs font-bold"
              >
                <option value="A4">{tx({ vi: 'Khổ A4', en: 'A4 Size', zh: 'A4 纸张' })}</option>
                <option value="A5">{tx({ vi: 'Khổ A5', en: 'A5 Size', zh: 'A5 纸张' })}</option>
              </select>
              <button
                type="button"
                onClick={() => void startCamera()}
                className="h-9 px-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold flex items-center gap-1.5"
              >
                <Camera className="w-3.5 h-3.5" />{' '}
                {tx({ vi: 'Mở Camera', en: 'Open Camera', zh: '开启摄像头' })}
              </button>
              <label className="h-9 px-3 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center gap-1.5 cursor-pointer">
                <Upload className="w-3.5 h-3.5" />{' '}
                {tx({
                  vi: 'Chụp / Tải Ảnh Phiếu',
                  en: 'Capture / Upload Sheet',
                  zh: '拍照 / 上传答题卡',
                })}
                <input
                  type="file"
                  accept="image/*"
                  capture="environment"
                  onChange={(e) => void handleUploadImage(e)}
                  className="hidden"
                />
              </label>
            </div>

            <div className="relative rounded-2xl overflow-hidden bg-slate-900 min-h-[340px] flex items-center justify-center border border-slate-800">
              <video
                ref={videoRef}
                playsInline
                muted
                className={`w-full max-h-[520px] object-contain ${cameraActive ? 'block' : 'hidden'}`}
              />
              <canvas
                ref={previewCanvasRef}
                className={`w-full max-h-[520px] object-contain ${!cameraActive && scanResult ? 'block' : 'hidden'}`}
              />
              {!cameraActive && !scanResult && (
                <div className="text-center p-8 text-slate-300 space-y-2">
                  <Sparkles className="w-9 h-9 text-indigo-400 mx-auto" />
                  <p className="text-sm font-bold">
                    {tx({
                      vi: 'Chụp hoặc tải ảnh Phiếu OMR có 4 ô vuông đen ở 4 góc để hệ thống tự căn chỉnh & chấm điểm AR.',
                      en: 'Capture or upload an OMR sheet photo with the 4 black corner squares for automatic alignment & AR grading.',
                      zh: '拍摄或上传带有四角黑色定位块的 OMR 答题卡照片，系统将自动校正并进行 AR 阅卷。',
                    })}
                  </p>
                  <p className="text-xs text-slate-400">
                    {tx({
                      vi: 'Xanh lá = Tô đúng • Đỏ = Tô sai • Vòng vàng = Đáp án đúng của mã đề',
                      en: 'Green = Correct • Red = Wrong • Yellow ring = Correct answer key',
                      zh: '绿圈 = 填涂正确 • 红圈 = 填涂错误 • 黄圈 = 本卷正确答案',
                    })}
                  </p>
                </div>
              )}
            </div>

            {cameraActive && (
              <div className="flex items-center justify-between gap-2">
                <button
                  type="button"
                  onClick={captureFromVideo}
                  className="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold flex items-center gap-1.5"
                >
                  <FileCheck2 className="w-4 h-4" />{' '}
                  {tx({
                    vi: 'Chụp & Chấm Ngay',
                    en: 'Capture & Grade Now',
                    zh: '立即拍照阅卷',
                  })}
                </button>
                <button
                  type="button"
                  onClick={stopCamera}
                  className="px-3 py-2 rounded-xl bg-rose-100 text-rose-700 text-xs font-bold flex items-center gap-1.5"
                >
                  <StopCircle className="w-4 h-4" />{' '}
                  {tx({ vi: 'Đóng Camera', en: 'Close Camera', zh: '关闭摄像头' })}
                </button>
              </div>
            )}

            {errorMsg && (
              <div className="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                {errorMsg}
              </div>
            )}
            {statusMsg && (
              <div className="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2">
                <CheckCircle2 className="w-4 h-4 shrink-0" />
                {statusMsg}
              </div>
            )}
          </div>

          {/* Right: Graded Summary & Save to ExamAttempts */}
          <div className="lg:col-span-5 space-y-4">
            {scanResult ? (
              <>
                <div className="p-4 rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-700 text-white flex items-center justify-between">
                  <div>
                    <div className="text-xs uppercase font-bold text-indigo-100">
                      {tx({
                        vi: 'Điểm OMR quy đổi hệ 10',
                        en: 'OMR Score (10-pt Scale)',
                        zh: 'OMR 换算成绩（10 分制）',
                      })}
                    </div>
                    <div className="text-3xl font-black mt-0.5">
                      {scanResult.score10}{' '}
                      <span className="text-base font-bold text-indigo-200">/ 10</span>
                    </div>
                    <div className="text-xs text-indigo-100 mt-1">
                      {tx({
                        vi: `Đúng ${scanResult.correctCount}/${scanResult.totalQuestions} câu • Mã đề ${scanResult.examCode}`,
                        en: `${scanResult.correctCount}/${scanResult.totalQuestions} correct • Code ${scanResult.examCode}`,
                        zh: `答对 ${scanResult.correctCount}/${scanResult.totalQuestions} 题 • 试卷代码 ${scanResult.examCode}`,
                      })}
                    </div>
                  </div>
                  {scanResult.ambiguousQuestions.length > 0 && (
                    <span className="px-2.5 py-1 rounded-xl bg-amber-400 text-slate-950 text-[11px] font-black">
                      {tx({
                        vi: `${scanResult.ambiguousQuestions.length} câu tô đúp`,
                        en: `${scanResult.ambiguousQuestions.length} double-marked`,
                        zh: `${scanResult.ambiguousQuestions.length} 题多涂`,
                      })}
                    </span>
                  )}
                </div>

                <div className="grid grid-cols-2 gap-2.5">
                  <label className="block space-y-1">
                    <span className="text-[11px] font-bold text-slate-600">
                      {tx({ vi: 'SBD / MSSV', en: 'Student ID', zh: '考号 / 学号' })}
                    </span>
                    <input
                      value={studentCodeInput}
                      onChange={(e) => setStudentCodeInput(e.target.value)}
                      className="w-full h-9 px-3 rounded-xl border border-slate-300 text-xs font-bold font-mono"
                    />
                  </label>
                  <label className="block space-y-1">
                    <span className="text-[11px] font-bold text-slate-600">
                      {tx({ vi: 'Lớp', en: 'Class', zh: '班级' })}
                    </span>
                    <input
                      value={classNameInput}
                      onChange={(e) => setClassNameInput(e.target.value)}
                      placeholder={tx({ vi: 'VD: K65-KT', en: 'e.g. K65-KT', zh: '例如：K65-KT' })}
                      className="w-full h-9 px-3 rounded-xl border border-slate-300 text-xs font-bold"
                    />
                  </label>
                  <label className="col-span-2 block space-y-1">
                    <span className="text-[11px] font-bold text-slate-600">
                      {tx({
                        vi: 'Họ tên thí sinh (tùy chọn)',
                        en: 'Candidate Name (optional)',
                        zh: '考生姓名（可选）',
                      })}
                    </span>
                    <input
                      value={studentNameInput}
                      onChange={(e) => setStudentNameInput(e.target.value)}
                      placeholder={tx({
                        vi: 'Để trống sẽ tự lưu theo SBD',
                        en: 'Leave blank to save by Student ID',
                        zh: '留空则自动按学号保存',
                      })}
                      className="w-full h-9 px-3 rounded-xl border border-slate-300 text-xs font-semibold"
                    />
                  </label>
                </div>

                <div className="max-h-56 overflow-y-auto rounded-2xl border border-slate-200 divide-y divide-slate-100 text-xs">
                  {scanResult.gradedItems.map((it) => (
                    <div
                      key={it.questionNumber}
                      className="px-3 py-1.5 flex items-center justify-between"
                    >
                      <span className="font-bold text-slate-700">
                        {tx({
                          vi: `Câu ${String(it.questionNumber).padStart(2, '0')}`,
                          en: `Q${String(it.questionNumber).padStart(2, '0')}`,
                          zh: `第 ${String(it.questionNumber).padStart(2, '0')} 题`,
                        })}
                      </span>
                      <span className="font-mono">
                        {tx({ vi: 'Tô:', en: 'Mark:', zh: '填涂：' })}{' '}
                        <strong>
                          {it.selectedLetter ?? tx({ vi: 'Trống', en: 'Blank', zh: '未涂' })}
                        </strong>{' '}
                        • {tx({ vi: 'Đáp án:', en: 'Key:', zh: '答案：' })}{' '}
                        <strong>{it.correctLetter ?? '—'}</strong>
                      </span>
                      <span
                        className={`px-2 py-0.5 rounded-full text-[10px] font-extrabold ${
                          it.isCorrect
                            ? 'bg-emerald-100 text-emerald-700'
                            : 'bg-rose-100 text-rose-700'
                        }`}
                      >
                        {it.isCorrect
                          ? tx({ vi: 'Đúng', en: 'Correct', zh: '正确' })
                          : it.isAmbiguous
                            ? tx({ vi: 'Tô đúp', en: 'Double', zh: '多涂' })
                            : tx({ vi: 'Sai', en: 'Wrong', zh: '错误' })}
                      </span>
                    </div>
                  ))}
                </div>

                <button
                  type="button"
                  disabled={saving}
                  onClick={() => void handleSaveToAttempts()}
                  className="w-full py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 disabled:opacity-40 text-white font-extrabold text-sm flex items-center justify-center gap-2 shadow-lg"
                >
                  <Save className="w-4 h-4" />
                  {saving
                    ? tx({
                        vi: 'Đang lưu vào hệ thống...',
                        en: 'Saving to database...',
                        zh: '正在保存到系统...',
                      })
                    : tx({
                        vi: 'Lưu vào Bảng Điểm & Phân Tích (p, D)',
                        en: 'Save to Gradebook & Item Analysis (p, D)',
                        zh: '保存至成绩册与试题分析 (p, D)',
                      })}
                </button>
              </>
            ) : (
              <div className="p-6 rounded-2xl bg-slate-50 border border-dashed border-slate-300 text-center text-xs text-slate-500 space-y-2">
                <p className="font-bold text-slate-700">
                  {tx({
                    vi: 'Chưa có dữ liệu phiếu nào được chấm',
                    en: 'No sheet graded yet',
                    zh: '尚无已阅卷的答题卡数据',
                  })}
                </p>
                <p>
                  {tx({
                    vi: 'Bấm Mở Camera hoặc Chụp / Tải Ảnh Phiếu ở khung bên trái để bắt đầu chấm OMR.',
                    en: 'Click Open Camera or Capture / Upload Sheet on the left to start OMR grading.',
                    zh: '点击左侧“开启摄像头”或“拍照 / 上传答题卡”即可开始 OMR 阅卷。',
                  })}
                </p>
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  );
};
