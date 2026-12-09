import React, { useCallback, useEffect, useMemo, useState } from 'react';
import {
  AlertTriangle,
  Award,
  CheckCircle2,
  Copy,
  Download,
  ExternalLink,
  Plus,
  RefreshCw,
  Save,
  Search,
  Settings2,
  Trash2,
} from 'lucide-react';
import { apiRequestDetailed } from '../../services/apiClient';
import { fetchAttendanceClasses } from '../../services/attendanceApi';
import type { AttendanceClass } from '../../types/attendance';
import {
  DEFAULT_GRADEBOOK_CONFIG,
  computeStudentGradeRow,
  computeTotalWeight,
  type GradeRoundingStep,
  type GradebookConfig,
  type GradebookExamColumn,
  type GradebookRosterStudent,
  type StudentAttendanceAgg,
  type StudentPointsAgg,
} from '../../utils/gradebookEngine';
import { InfoHint } from '../common/InfoHint';

interface AvailableExamMeta {
  id: string;
  courseId: string;
  title: string;
  roomPin: string;
  status: string;
  createdAt: string;
}

interface GradebookPayload {
  classInfo: {
    id: string;
    courseId: string | null;
    classCode: string;
    title: string;
    semester: string;
    credits: number;
    instructorName: string;
    roster: GradebookRosterStudent[];
  };
  config: GradebookConfig;
  totalSessions: number;
  attendanceByStudent: Record<string, StudentAttendanceAgg>;
  pointsByStudent: Record<string, StudentPointsAgg>;
  availableExams: AvailableExamMeta[];
  examScoresByExamId: Record<string, Record<string, number>>;
}

interface UnifiedGradebookPanelProps {
  onToast: (msg: string) => void;
}

export const UnifiedGradebookPanel: React.FC<UnifiedGradebookPanelProps> = ({ onToast }) => {
  const [classes, setClasses] = useState<AttendanceClass[]>([]);
  const [selectedClassId, setSelectedClassId] = useState<string>('');
  const [loadingClasses, setLoadingClasses] = useState(true);
  const [loadingData, setLoadingData] = useState(false);
  const [savingConfig, setSavingConfig] = useState(false);

  const [payload, setPayload] = useState<GradebookPayload | null>(null);
  const [config, setConfig] = useState<GradebookConfig>(DEFAULT_GRADEBOOK_CONFIG);
  const [showSettings, setShowSettings] = useState(true);

  const [searchQuery, setSearchQuery] = useState('');
  const [banFilter, setBanFilter] = useState<'ALL' | 'ELIGIBLE' | 'BANNED'>('ALL');
  const [errorMsg, setErrorMsg] = useState<string | null>(null);

  const loadClasses = useCallback(async () => {
    setLoadingClasses(true);
    try {
      const res = await fetchAttendanceClasses();
      const list = res.classes ?? [];
      setClasses(list);
      setSelectedClassId((prev) => {
        if (prev && list.some((c) => c.id === prev)) return prev;
        return list[0]?.id ?? '';
      });
    } finally {
      setLoadingClasses(false);
    }
  }, []);

  useEffect(() => {
    void loadClasses();
  }, [loadClasses]);

  const loadGradebook = useCallback(async (classId: string) => {
    if (!classId) {
      setPayload(null);
      return;
    }
    setLoadingData(true);
    setErrorMsg(null);
    const res = await apiRequestDetailed<GradebookPayload>(
      `/api/gradebook.php?action=get_gradebook&classId=${encodeURIComponent(classId)}`,
    );
    setLoadingData(false);
    if (!res.ok || !res.data) {
      setErrorMsg(res.error ?? 'Không tải được dữ liệu sổ điểm cho lớp này.');
      return;
    }
    setPayload(res.data);
    setConfig({ ...DEFAULT_GRADEBOOK_CONFIG, ...(res.data.config ?? {}) });
  }, []);

  useEffect(() => {
    if (selectedClassId) {
      void loadGradebook(selectedClassId);
    }
  }, [selectedClassId, loadGradebook]);

  const handleSaveConfig = async () => {
    if (!selectedClassId) return;
    setSavingConfig(true);
    const res = await apiRequestDetailed<{ ok: boolean; config: GradebookConfig }>(
      '/api/gradebook.php?action=save_config',
      {
        method: 'POST',
        body: JSON.stringify({ classId: selectedClassId, config }),
      },
    );
    setSavingConfig(false);
    if (!res.ok) {
      onToast(res.error ?? 'Lỗi khi lưu cấu hình sổ điểm.');
      return;
    }
    onToast('Đã lưu công thức & trọng số sổ điểm quá trình.');
  };

  const addExamColumn = () => {
    if (!payload?.availableExams.length) {
      onToast('Chưa có đề thi nào để gắn vào sổ điểm.');
      return;
    }
    const usedIds = new Set(config.examColumns.map((c) => c.examId));
    const candidate =
      payload.availableExams.find((e) => !usedIds.has(e.id)) ?? payload.availableExams[0];
    const nextCol: GradebookExamColumn = {
      id: `col_${Date.now().toString(36)}`,
      examId: candidate.id,
      label: candidate.title.slice(0, 28),
      weight: 30,
    };
    setConfig((prev) => ({
      ...prev,
      examColumns: [...prev.examColumns, nextCol],
    }));
  };

  const updateExamColumn = (id: string, patch: Partial<GradebookExamColumn>) => {
    setConfig((prev) => ({
      ...prev,
      examColumns: prev.examColumns.map((col) => (col.id === id ? { ...col, ...patch } : col)),
    }));
  };

  const removeExamColumn = (id: string) => {
    setConfig((prev) => ({
      ...prev,
      examColumns: prev.examColumns.filter((col) => col.id !== id),
    }));
  };

  const computedRows = useMemo(() => {
    if (!payload) return [];
    return payload.classInfo.roster.map((stu) => {
      const code = stu.studentCode.trim().toUpperCase();
      return computeStudentGradeRow(
        stu,
        payload.attendanceByStudent[code],
        payload.totalSessions,
        payload.pointsByStudent[code],
        payload.examScoresByExamId,
        config,
      );
    });
  }, [payload, config]);

  const filteredRows = useMemo(() => {
    const q = searchQuery.trim().toLowerCase();
    return computedRows.filter((r) => {
      if (banFilter === 'BANNED' && !r.isBanned) return false;
      if (banFilter === 'ELIGIBLE' && r.isBanned) return false;
      if (!q) return true;
      return (
        r.studentCode.toLowerCase().includes(q) ||
        r.fullName.toLowerCase().includes(q) ||
        r.className.toLowerCase().includes(q)
      );
    });
  }, [computedRows, searchQuery, banFilter]);

  const stats = useMemo(() => {
    const total = computedRows.length;
    const banned = computedRows.filter((r) => r.isBanned).length;
    const passed = computedRows.filter((r) => !r.isBanned && r.finalScore >= 5).length;
    const avg =
      total > 0
        ? Number((computedRows.reduce((s, r) => s + r.finalScore, 0) / total).toFixed(2))
        : 0;
    return { total, banned, passed, avg };
  }, [computedRows]);

  const totalWeight = computeTotalWeight(config);

  const portalUrl = useMemo(() => {
    const code = payload?.classInfo.classCode || selectedClassId;
    if (!code) return `${window.location.origin}/tra-cuu`;
    return `${window.location.origin}/tra-cuu?class=${encodeURIComponent(code)}`;
  }, [payload?.classInfo.classCode, selectedClassId]);

  const handleCopyPortalLink = async () => {
    try {
      await navigator.clipboard.writeText(portalUrl);
      onToast('Đã sao chép link Hộ chiếu học tập (/tra-cuu) cho sinh viên!');
    } catch {
      onToast(portalUrl);
    }
  };

  const handleExportExcel = async () => {
    if (!payload || computedRows.length === 0) {
      onToast('Chưa có dữ liệu sinh viên để xuất Excel.');
      return;
    }
    const XLSX = await import('xlsx');
    const headerRow = [
      'STT',
      'MSSV / Mã HS',
      'Họ và tên',
      'Lớp',
      'Số buổi Có mặt',
      'Số buổi Muộn',
      'Vắng CP',
      'Vắng KP',
      'Tỷ lệ vắng (%)',
      'Điểm Chuyên cần',
      'Điểm cộng/trừ Game (Net)',
      'Điểm cộng quy đổi',
      ...config.examColumns.map((c) => `${c.label} (${c.weight}%)`),
      'Điểm Tổng kết',
      'Xếp loại / Trạng thái',
    ];

    const bodyRows = filteredRows.map((r, idx) => [
      idx + 1,
      r.studentCode,
      r.fullName,
      r.className,
      r.present,
      r.late,
      r.excused,
      r.unexcused,
      r.absentPercent,
      r.attendanceScore,
      r.netPoints,
      r.bonusScore,
      ...config.examColumns.map((c) => (r.examScores[c.id] !== null ? r.examScores[c.id] : '')),
      r.finalScore,
      r.classification,
    ]);

    const ws = XLSX.utils.aoa_to_sheet([headerRow, ...bodyRows]);
    ws['!cols'] = [
      { wch: 5 },
      { wch: 14 },
      { wch: 24 },
      { wch: 12 },
      { wch: 10 },
      { wch: 10 },
      { wch: 10 },
      { wch: 10 },
      { wch: 13 },
      { wch: 14 },
      { wch: 16 },
      { wch: 14 },
      ...config.examColumns.map(() => ({ wch: 16 })),
      { wch: 14 },
      { wch: 16 },
    ];
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'SoDiemQuaTrinh');
    const safeCode = (payload.classInfo.classCode || payload.classInfo.title || 'lop')
      .replace(/[^a-zA-Z0-9_-]+/g, '_')
      .slice(0, 32);
    XLSX.writeFile(wb, `SoDiem_${safeCode}.xlsx`);
    onToast(`Đã xuất sổ điểm ${filteredRows.length} sinh viên ra file Excel.`);
  };

  return (
    <div className="space-y-4">
      {/* Top Bar */}
      <div className="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <div className="flex flex-wrap items-center gap-3">
          <div className="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center shrink-0">
            <Award className="w-5 h-5" />
          </div>
          <div>
            <h2 className="text-base font-extrabold text-ink-900 flex items-center gap-2">
              Sổ Điểm Tổng Hợp Quá Trình &amp; Cảnh Báo Cấm Thi
              <InfoHint
                title="Cách hoạt động của Sổ Điểm Tổng Hợp"
                text={
                  '• Tự động đồng bộ dữ liệu từ 3 nguồn: Điểm danh QR (Tab 8), Điểm cộng/trừ Minigame (Tab 7) và Điểm các bài thi / thuyết trình.\n• Tự động tính điểm quá trình theo trọng số và gắn cờ CẤM THI nếu sinh viên vắng quá ngưỡng quy định.'
                }
              />
            </h2>
            <p className="text-xs text-ink-500">
              Tự động gom Điểm danh QR + Sổ điểm cộng Minigame + Điểm các bài thi theo trọng số linh hoạt.
            </p>
          </div>
        </div>

        <div className="flex flex-wrap items-center gap-2">
          <select
            data-tour="gradebook-select-class"
            value={selectedClassId}
            onChange={(e) => setSelectedClassId(e.target.value)}
            disabled={loadingClasses}
            className="h-9 px-3 rounded-xl border border-slate-200 bg-slate-50 text-xs font-bold text-ink-800 max-w-xs"
          >
            {classes.length === 0 && <option value="">Chưa có lớp điểm danh nào</option>}
            {classes.map((cls) => (
              <option key={cls.id} value={cls.id}>
                {cls.classCode ? `${cls.classCode} — ` : ''}
                {cls.title} ({cls.rosterEntries.length} SV)
              </option>
            ))}
          </select>

          <button
            type="button"
            onClick={() => selectedClassId && void loadGradebook(selectedClassId)}
            disabled={!selectedClassId || loadingData}
            className="h-9 px-3 rounded-xl border border-slate-200 bg-white text-ink-700 text-xs font-bold flex items-center gap-1.5 hover:bg-slate-50"
          >
            <RefreshCw className={`w-3.5 h-3.5 ${loadingData ? 'animate-spin' : ''}`} />
            Làm mới
          </button>

          <button
            type="button"
            data-tour="gradebook-btn-settings"
            onClick={() => setShowSettings((v) => !v)}
            className={`h-9 px-3 rounded-xl border text-xs font-bold flex items-center gap-1.5 ${
              showSettings
                ? 'border-indigo-300 bg-indigo-50 text-indigo-800'
                : 'border-slate-200 bg-white text-ink-700 hover:bg-slate-50'
            }`}
          >
            <Settings2 className="w-3.5 h-3.5" />
            Công thức &amp; Trọng số
          </button>

          <button
            type="button"
            data-tour="gradebook-btn-portal-link"
            onClick={handleCopyPortalLink}
            className="h-9 px-3 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 text-xs font-bold flex items-center gap-1.5 hover:bg-emerald-100"
            title={portalUrl}
          >
            <Copy className="w-3.5 h-3.5" />
            Link /tra-cuu SV
            <InfoHint
              title="Cổng Tra Cứu Học Tập cho Sinh viên (/tra-cuu)"
              text={
                '• Chép đường dẫn này gửi cho lớp để từng sinh viên tự nhập MSSV tra cứu điểm chuyên cần, điểm cộng Minigame, điểm thi và cảnh báo cấm thi.'
              }
            />
          </button>

          <a
            href={portalUrl}
            target="_blank"
            rel="noreferrer"
            className="h-9 px-2.5 rounded-xl border border-slate-200 bg-white text-ink-700 text-xs font-bold flex items-center gap-1 hover:bg-slate-50"
            title="Mở cổng tra cứu học tập"
          >
            <ExternalLink className="w-3.5 h-3.5" />
          </a>

          <button
            type="button"
            data-tour="gradebook-btn-export-xlsx"
            onClick={() => void handleExportExcel()}
            disabled={filteredRows.length === 0}
            className="h-9 px-3.5 rounded-xl bg-indigo-600 text-white text-xs font-bold flex items-center gap-1.5 hover:bg-indigo-700 disabled:opacity-50"
          >
            <Download className="w-3.5 h-3.5" />
            Xuất Excel (.xlsx)
          </button>
        </div>
      </div>

      {errorMsg && (
        <div className="p-3 rounded-xl border border-rose-200 bg-rose-50 text-xs font-semibold text-rose-700">
          {errorMsg}
        </div>
      )}

      {/* Weight & Formula Configurator */}
      {showSettings && payload && (
        <div data-tour="gradebook-settings-panel" className="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 space-y-4">
          <div className="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
            <div>
              <h3 className="text-sm font-extrabold text-ink-900">
                Thiết lập Công thức Sổ điểm &amp; Ngưỡng Cấm thi
              </h3>
              <p className="text-[11px] text-ink-500">
                Tổng trọng số hiện tại:{' '}
                <span
                  className={`font-extrabold ${
                    Math.abs(totalWeight - 100) < 0.01 ? 'text-emerald-700' : 'text-amber-600'
                  }`}
                >
                  {totalWeight}%
                </span>{' '}
                (nên bằng 100%; hệ thống tự chia theo tổng trọng số thực tế).
              </p>
            </div>
            <button
              type="button"
              onClick={() => void handleSaveConfig()}
              disabled={savingConfig}
              className="h-9 px-4 rounded-xl bg-emerald-600 text-white text-xs font-bold flex items-center gap-1.5 hover:bg-emerald-700 disabled:opacity-60"
            >
              <Save className="w-3.5 h-3.5" />
              {savingConfig ? 'Đang lưu...' : 'Lưu công thức lớp này'}
            </button>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
            {/* Block 1: Attendance */}
            <div className="rounded-xl border border-slate-200 bg-slate-50/70 p-3 space-y-2.5">
              <div className="text-xs font-extrabold text-ink-800">1. Chuyên cần &amp; Cấm thi</div>
              <div className="grid grid-cols-2 gap-2 text-xs">
                <label className="space-y-1">
                  <span className="text-[11px] font-semibold text-ink-600">Trọng số CC (%)</span>
                  <input
                    type="number"
                    min={0}
                    max={100}
                    value={config.attendanceWeight}
                    onChange={(e) =>
                      setConfig((p) => ({ ...p, attendanceWeight: Number(e.target.value) || 0 }))
                    }
                    className="w-full h-8 px-2 rounded-lg border border-slate-200 bg-white font-bold"
                  />
                </label>
                <label className="space-y-1">
                  <span className="text-[11px] font-semibold text-ink-600 inline-flex items-center gap-1">
                    Ngưỡng cấm thi (% vắng)
                    <InfoHint
                      title="Quy tắc cảnh báo Cấm thi"
                      text={
                        '• Mặc định 20%: Nếu tỷ lệ buổi vắng vượt quá ngưỡng này, hệ thống tự động gắn nhãn đỏ CẤM THI cho sinh viên.\n• Có thể chọn có tính buổi Vắng có phép vào tỷ lệ cấm thi hay không ở ô bên dưới.'
                      }
                    />
                  </span>
                  <input
                    type="number"
                    min={1}
                    max={100}
                    value={config.banAbsencePercent}
                    onChange={(e) =>
                      setConfig((p) => ({ ...p, banAbsencePercent: Number(e.target.value) || 20 }))
                    }
                    className="w-full h-8 px-2 rounded-lg border border-slate-200 bg-white font-bold"
                  />
                </label>
                <label className="space-y-1">
                  <span className="text-[11px] font-semibold text-ink-600">Trừ / buổi Vắng KP</span>
                  <input
                    type="number"
                    step={0.25}
                    min={0}
                    value={config.deductPerUnexcused}
                    onChange={(e) =>
                      setConfig((p) => ({ ...p, deductPerUnexcused: Number(e.target.value) || 0 }))
                    }
                    className="w-full h-8 px-2 rounded-lg border border-slate-200 bg-white font-bold"
                  />
                </label>
                <label className="space-y-1">
                  <span className="text-[11px] font-semibold text-ink-600">Trừ / buổi Vắng CP</span>
                  <input
                    type="number"
                    step={0.25}
                    min={0}
                    value={config.deductPerExcused}
                    onChange={(e) =>
                      setConfig((p) => ({ ...p, deductPerExcused: Number(e.target.value) || 0 }))
                    }
                    className="w-full h-8 px-2 rounded-lg border border-slate-200 bg-white font-bold"
                  />
                </label>
              </div>
              <label className="flex items-center gap-2 text-[11px] font-semibold text-ink-700 pt-1">
                <input
                  type="checkbox"
                  checked={config.countExcusedInBan}
                  onChange={(e) =>
                    setConfig((p) => ({ ...p, countExcusedInBan: e.target.checked }))
                  }
                />
                Tính cả buổi Vắng có phép vào tỷ lệ cấm thi
              </label>
            </div>

            {/* Block 2: Bonus Points & Rounding */}
            <div className="rounded-xl border border-slate-200 bg-slate-50/70 p-3 space-y-2.5">
              <div className="text-xs font-extrabold text-ink-800">2. Điểm cộng Game &amp; Làm tròn</div>
              <div className="grid grid-cols-2 gap-2 text-xs">
                <label className="space-y-1 col-span-2">
                  <span className="text-[11px] font-semibold text-ink-600 inline-flex items-center gap-1">
                    Cách tính điểm cộng Minigame
                    <InfoHint
                      title="Quy đổi điểm cộng từ Minigame / Kahoot"
                      text={
                        '• Cộng thẳng vào điểm tổng kết: Quy đổi điểm tích lũy trong Sổ Điểm Lớp (ví dụ 10đ Game = +1đ) và cộng trực tiếp vào điểm tổng kết, không vượt quá trần tối đa.\n• Cột điểm riêng: Tính thành 1 cột điểm thành phần độc lập theo trọng số (%).'
                      }
                    />
                  </span>
                  <select
                    value={config.bonusMode}
                    onChange={(e) =>
                      setConfig((p) => ({
                        ...p,
                        bonusMode: e.target.value as GradebookConfig['bonusMode'],
                      }))
                    }
                    className="w-full h-8 px-2 rounded-lg border border-slate-200 bg-white font-bold"
                  >
                    <option value="ADD_TO_PROCESS">Cộng thẳng vào điểm tổng kết (tối đa +X điểm)</option>
                    <option value="WEIGHTED_COLUMN">Tính thành 1 cột điểm riêng theo trọng số (%)</option>
                  </select>
                </label>
                <label className="space-y-1">
                  <span className="text-[11px] font-semibold text-ink-600">Số điểm Game = +1đ</span>
                  <input
                    type="number"
                    min={1}
                    step={1}
                    value={config.bonusConversionDivisor}
                    onChange={(e) =>
                      setConfig((p) => ({
                        ...p,
                        bonusConversionDivisor: Math.max(1, Number(e.target.value) || 10),
                      }))
                    }
                    className="w-full h-8 px-2 rounded-lg border border-slate-200 bg-white font-bold"
                  />
                </label>
                {config.bonusMode === 'ADD_TO_PROCESS' ? (
                  <label className="space-y-1">
                    <span className="text-[11px] font-semibold text-ink-600">Trần cộng tối đa (đ)</span>
                    <input
                      type="number"
                      min={0}
                      max={10}
                      step={0.5}
                      value={config.bonusMaxScore}
                      onChange={(e) =>
                        setConfig((p) => ({ ...p, bonusMaxScore: Number(e.target.value) || 0 }))
                      }
                      className="w-full h-8 px-2 rounded-lg border border-slate-200 bg-white font-bold"
                    />
                  </label>
                ) : (
                  <label className="space-y-1">
                    <span className="text-[11px] font-semibold text-ink-600">Trọng số cột Game (%)</span>
                    <input
                      type="number"
                      min={0}
                      max={100}
                      value={config.bonusWeight}
                      onChange={(e) =>
                        setConfig((p) => ({ ...p, bonusWeight: Number(e.target.value) || 0 }))
                      }
                      className="w-full h-8 px-2 rounded-lg border border-slate-200 bg-white font-bold"
                    />
                  </label>
                )}
                <label className="space-y-1 col-span-2">
                  <span className="text-[11px] font-semibold text-ink-600">Làm tròn điểm tổng kết</span>
                  <select
                    value={config.roundingStep}
                    onChange={(e) =>
                      setConfig((p) => ({
                        ...p,
                        roundingStep: Number(e.target.value) as GradeRoundingStep,
                      }))
                    }
                    className="w-full h-8 px-2 rounded-lg border border-slate-200 bg-white font-bold"
                  >
                    <option value={0.1}>0.1 (ví dụ: 8.3)</option>
                    <option value={0.25}>0.25 (ví dụ: 8.25, 8.5)</option>
                    <option value={0.5}>0.5 (ví dụ: 8.0, 8.5)</option>
                  </select>
                </label>
              </div>
              <label className="flex items-center gap-2 text-[11px] font-semibold text-ink-700 pt-1">
                <input
                  type="checkbox"
                  checked={config.allowCodeOnlyLookup}
                  onChange={(e) =>
                    setConfig((p) => ({ ...p, allowCodeOnlyLookup: e.target.checked }))
                  }
                />
                Cho phép SV tra cứu /tra-cuu chỉ bằng Mã lớp + MSSV (không cần Ngày sinh/Email)
              </label>
            </div>

            {/* Block 3: Linked Exam Columns */}
            <div className="rounded-xl border border-slate-200 bg-slate-50/70 p-3 space-y-2.5">
              <div className="flex items-center justify-between">
                <div className="text-xs font-extrabold text-ink-800">3. Cột điểm Bài thi</div>
                <button
                  type="button"
                  onClick={addExamColumn}
                  className="h-7 px-2.5 rounded-lg bg-indigo-600 text-white text-[11px] font-bold flex items-center gap-1 hover:bg-indigo-700"
                >
                  <Plus className="w-3 h-3" />
                  Gắn bài thi
                </button>
              </div>

              {config.examColumns.length === 0 ? (
                <div className="text-[11px] text-ink-500 py-4 text-center border border-dashed border-slate-300 rounded-lg bg-white">
                  Chưa gắn bài thi nào. Bấm <b>&quot;+ Gắn bài thi&quot;</b> để kéo điểm Giữa kỳ / Cuối kỳ tự động.
                </div>
              ) : (
                <div className="space-y-2 max-h-44 overflow-y-auto pr-1">
                  {config.examColumns.map((col) => (
                    <div
                      key={col.id}
                      className="p-2 rounded-lg border border-slate-200 bg-white space-y-1.5"
                    >
                      <div className="flex items-center gap-1.5">
                        <input
                          type="text"
                          value={col.label}
                          onChange={(e) => updateExamColumn(col.id, { label: e.target.value })}
                          placeholder="Tên cột (VD: Giữa kỳ)"
                          className="flex-1 h-7 px-2 rounded border border-slate-200 text-xs font-bold"
                        />
                        <input
                          type="number"
                          min={0}
                          max={100}
                          value={col.weight}
                          onChange={(e) =>
                            updateExamColumn(col.id, { weight: Number(e.target.value) || 0 })
                          }
                          className="w-16 h-7 px-2 rounded border border-slate-200 text-xs font-bold text-right"
                          title="Trọng số (%)"
                        />
                        <span className="text-[11px] font-bold text-ink-500">%</span>
                        <button
                          type="button"
                          onClick={() => removeExamColumn(col.id)}
                          className="p-1 text-rose-600 hover:bg-rose-50 rounded"
                          title="Xóa cột"
                        >
                          <Trash2 className="w-3.5 h-3.5" />
                        </button>
                      </div>
                      <select
                        value={col.examId}
                        onChange={(e) => updateExamColumn(col.id, { examId: e.target.value })}
                        className="w-full h-7 px-2 rounded border border-slate-200 text-[11px] text-ink-700 bg-slate-50"
                      >
                        {payload.availableExams.map((ex) => (
                          <option key={ex.id} value={ex.id}>
                            {ex.title} {ex.roomPin ? `(PIN ${ex.roomPin})` : ''}
                          </option>
                        ))}
                      </select>
                    </div>
                  ))}
                </div>
              )}
            </div>
          </div>
        </div>
      )}

      {/* KPI Strip */}
      {payload && (
        <div className="grid grid-cols-2 lg:grid-cols-4 gap-3">
          <div className="bg-white rounded-xl border border-slate-200 p-3">
            <div className="text-[11px] font-bold text-ink-500 uppercase">Sĩ số lớp</div>
            <div className="text-xl font-extrabold text-ink-900 mt-0.5">{stats.total} SV</div>
            <div className="text-[11px] text-ink-500">Đã điểm danh {payload.totalSessions} buổi</div>
          </div>
          <div className="bg-white rounded-xl border border-slate-200 p-3">
            <div className="text-[11px] font-bold text-ink-500 uppercase">Điểm TB lớp</div>
            <div className="text-xl font-extrabold text-indigo-700 mt-0.5">{stats.avg} / 10</div>
            <div className="text-[11px] text-ink-500">Làm tròn bước {config.roundingStep}</div>
          </div>
          <div className="bg-white rounded-xl border border-slate-200 p-3">
            <div className="text-[11px] font-bold text-ink-500 uppercase">Đủ điều kiện &amp; Đạt</div>
            <div className="text-xl font-extrabold text-emerald-700 mt-0.5">{stats.passed} SV</div>
            <div className="text-[11px] text-ink-500">Tổng kết &ge; 5.0 &amp; không cấm thi</div>
          </div>
          <div className="bg-white rounded-xl border border-rose-200 bg-rose-50/40 p-3">
            <div className="text-[11px] font-bold text-rose-700 uppercase">Cảnh báo Cấm thi</div>
            <div className="text-xl font-extrabold text-rose-700 mt-0.5">{stats.banned} SV</div>
            <div className="text-[11px] text-rose-600">Vắng &gt; {config.banAbsencePercent}% số buổi</div>
          </div>
        </div>
      )}

      {/* Filter & Table */}
      {payload && (
        <div className="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
          <div className="p-3 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
            <div className="relative flex-1 min-w-[220px] max-w-sm">
              <Search className="w-3.5 h-3.5 text-ink-400 absolute left-3 top-1/2 -translate-y-1/2" />
              <input
                type="text"
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                placeholder="Tìm MSSV, họ tên hoặc lớp..."
                className="w-full h-9 pl-8 pr-3 rounded-xl border border-slate-200 text-xs bg-slate-50"
              />
            </div>

            <div className="flex items-center gap-1.5">
              {(['ALL', 'ELIGIBLE', 'BANNED'] as const).map((mode) => (
                <button
                  key={mode}
                  type="button"
                  onClick={() => setBanFilter(mode)}
                  className={`h-8 px-3 rounded-lg text-xs font-bold transition ${
                    banFilter === mode
                      ? 'bg-indigo-600 text-white'
                      : 'bg-slate-100 text-ink-600 hover:bg-slate-200'
                  }`}
                >
                  {mode === 'ALL'
                    ? `Tất cả (${computedRows.length})`
                    : mode === 'ELIGIBLE'
                      ? `Đủ ĐK thi (${computedRows.length - stats.banned})`
                      : `Cấm thi (${stats.banned})`}
                </button>
              ))}
            </div>
          </div>

          <div className="overflow-x-auto">
            <table className="w-full text-left border-collapse text-xs">
              <thead>
                <tr className="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-ink-600">
                  <th className="py-2.5 px-3">MSSV</th>
                  <th className="py-2.5 px-3">Họ và tên</th>
                  <th className="py-2.5 px-3 text-center">Vắng / Tổng</th>
                  <th className="py-2.5 px-3 text-center">Điểm CC</th>
                  <th className="py-2.5 px-3 text-center">Game (Net / +Đ)</th>
                  {config.examColumns.map((col) => (
                    <th key={col.id} className="py-2.5 px-3 text-center">
                      {col.label} ({col.weight}%)
                    </th>
                  ))}
                  <th className="py-2.5 px-3 text-center">Tổng kết</th>
                  <th className="py-2.5 px-3 text-center">Trạng thái</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-100">
                {filteredRows.length === 0 ? (
                  <tr>
                    <td
                      colSpan={7 + config.examColumns.length}
                      className="py-8 text-center text-ink-500"
                    >
                      Không có sinh viên nào khớp bộ lọc hiện tại.
                    </td>
                  </tr>
                ) : (
                  filteredRows.map((row) => (
                    <tr
                      key={row.studentCode}
                      className={row.isBanned ? 'bg-rose-50/40' : 'hover:bg-slate-50/80'}
                    >
                      <td className="py-2.5 px-3 font-mono font-bold text-ink-800">
                        {row.studentCode}
                      </td>
                      <td className="py-2.5 px-3">
                        <div className="font-bold text-ink-900">{row.fullName}</div>
                        {row.className && (
                          <div className="text-[10px] text-ink-400">{row.className}</div>
                        )}
                      </td>
                      <td className="py-2.5 px-3 text-center">
                        <span className="font-semibold">
                          {row.excused + row.unexcused}/{payload.totalSessions}
                        </span>
                        <span
                          className={`ml-1 text-[10px] font-bold ${
                            row.isBanned ? 'text-rose-700' : 'text-ink-500'
                          }`}
                        >
                          ({row.absentPercent}%)
                        </span>
                      </td>
                      <td className="py-2.5 px-3 text-center font-bold text-ink-800">
                        {row.attendanceScore}
                      </td>
                      <td className="py-2.5 px-3 text-center">
                        <span className="font-semibold text-ink-600">{row.netPoints}</span>
                        <span className="mx-1 text-ink-300">/</span>
                        <span className="font-extrabold text-emerald-700">+{row.bonusScore}</span>
                      </td>
                      {config.examColumns.map((col) => {
                        const val = row.examScores[col.id];
                        return (
                          <td key={col.id} className="py-2.5 px-3 text-center font-bold">
                            {val !== null ? (
                              <span className="text-ink-900">{val}</span>
                            ) : (
                              <span className="text-ink-300">—</span>
                            )}
                          </td>
                        );
                      })}
                      <td className="py-2.5 px-3 text-center">
                        <span className="inline-flex items-center justify-center min-w-[44px] px-2 py-0.5 rounded-lg bg-indigo-50 text-indigo-800 font-extrabold">
                          {row.finalScore}
                        </span>
                      </td>
                      <td className="py-2.5 px-3 text-center">
                        {row.isBanned ? (
                          <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-extrabold">
                            <AlertTriangle className="w-3 h-3" />
                            CẤM THI
                          </span>
                        ) : (
                          <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold">
                            <CheckCircle2 className="w-3 h-3" />
                            {row.classification}
                          </span>
                        )}
                      </td>
                    </tr>
                  ))
                )}
              </tbody>
            </table>
          </div>
        </div>
      )}
    </div>
  );
};

export default UnifiedGradebookPanel;
