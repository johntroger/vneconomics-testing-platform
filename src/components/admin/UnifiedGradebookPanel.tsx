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
import { useTranslation } from '../../i18n';

const GRADE_CLASSIFICATION_MAP: Record<string, { vi: string; en: string; zh: string }> = {
  'Cấm thi': { vi: 'Cấm thi', en: 'Exam Banned', zh: '禁止考试' },
  'Xuất sắc': { vi: 'Xuất sắc', en: 'Excellent', zh: '优秀' },
  'Giỏi': { vi: 'Giỏi', en: 'Very Good', zh: '良好' },
  'Khá': { vi: 'Khá', en: 'Good', zh: '中等偏上' },
  'Trung bình': { vi: 'Trung bình', en: 'Average', zh: '一般' },
  'Yếu': { vi: 'Yếu', en: 'Weak', zh: '较差' },
};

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
  const { tx } = useTranslation();

  const getLocalizedClassification = (raw: string): string => {
    const mapped = GRADE_CLASSIFICATION_MAP[raw];
    return mapped ? tx(mapped) : raw;
  };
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
      setErrorMsg(
        res.error ??
          tx({
            vi: 'Không tải được dữ liệu sổ điểm cho lớp này.',
            en: 'Failed to load gradebook data for this class.',
            zh: '无法加载该班级的成绩册数据。',
          }),
      );
      return;
    }
    setPayload(res.data);
    setConfig({ ...DEFAULT_GRADEBOOK_CONFIG, ...(res.data.config ?? {}) });
  }, [tx]);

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
      onToast(
        res.error ??
          tx({
            vi: 'Lỗi khi lưu cấu hình sổ điểm.',
            en: 'Failed to save gradebook settings.',
            zh: '保存成绩册配置时出错。',
          }),
      );
      return;
    }
    onToast(
      tx({
        vi: 'Đã lưu công thức & trọng số sổ điểm quá trình.',
        en: 'Saved coursework grading formula & weights.',
        zh: '已保存平时成绩公式与权重。',
      }),
    );
  };

  const addExamColumn = () => {
    if (!payload?.availableExams.length) {
      onToast(
        tx({
          vi: 'Chưa có đề thi nào để gắn vào sổ điểm.',
          en: 'No exams available to link to the gradebook.',
          zh: '暂无可关联到成绩册的试卷。',
        }),
      );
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
      onToast(
        tx({
          vi: 'Đã sao chép link Hộ chiếu học tập (/tra-cuu) cho sinh viên!',
          en: 'Copied Student Learning Passport link (/tra-cuu)!',
          zh: '已复制学生学习档案查询链接 (/tra-cuu)！',
        }),
      );
    } catch {
      onToast(portalUrl);
    }
  };

  const handleExportExcel = async () => {
    if (!payload || computedRows.length === 0) {
      onToast(
        tx({
          vi: 'Chưa có dữ liệu sinh viên để xuất Excel.',
          en: 'No student data available to export to Excel.',
          zh: '暂无可导出为 Excel 的学生数据。',
        }),
      );
      return;
    }
    const XLSX = await import('xlsx');
    const headerRow = [
      tx({ vi: 'STT', en: 'No.', zh: '序号' }),
      tx({ vi: 'MSSV / Mã HS', en: 'Student ID', zh: '学号' }),
      tx({ vi: 'Họ và tên', en: 'Full Name', zh: '姓名' }),
      tx({ vi: 'Lớp', en: 'Class', zh: '班级' }),
      tx({ vi: 'Số buổi Có mặt', en: 'Present Sessions', zh: '出勤次数' }),
      tx({ vi: 'Số buổi Muộn', en: 'Late Sessions', zh: '迟到次数' }),
      tx({ vi: 'Vắng CP', en: 'Excused Absences', zh: '请假次数' }),
      tx({ vi: 'Vắng KP', en: 'Unexcused Absences', zh: '旷课次数' }),
      tx({ vi: 'Tỷ lệ vắng (%)', en: 'Absence Rate (%)', zh: '缺勤率 (%)' }),
      tx({ vi: 'Điểm Chuyên cần', en: 'Attendance Score', zh: '考勤分' }),
      tx({ vi: 'Điểm cộng/trừ Game (Net)', en: 'Minigame Net Points', zh: '游戏净加减分' }),
      tx({ vi: 'Điểm cộng quy đổi', en: 'Converted Bonus', zh: '折算加分' }),
      ...config.examColumns.map((c) => `${c.label} (${c.weight}%)`),
      tx({ vi: 'Điểm Tổng kết', en: 'Final Score', zh: '总评成绩' }),
      tx({ vi: 'Xếp loại / Trạng thái', en: 'Classification / Status', zh: '等级 / 状态' }),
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
      getLocalizedClassification(r.classification),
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
    XLSX.utils.book_append_sheet(
      wb,
      ws,
      tx({ vi: 'SoDiemQuaTrinh', en: 'Gradebook', zh: 'Gradebook' }),
    );
    const safeCode = (payload.classInfo.classCode || payload.classInfo.title || 'class')
      .replace(/[^a-zA-Z0-9_-]+/g, '_')
      .slice(0, 32);
    XLSX.writeFile(
      wb,
      tx({
        vi: `SoDiem_${safeCode}.xlsx`,
        en: `Gradebook_${safeCode}.xlsx`,
        zh: `Gradebook_${safeCode}.xlsx`,
      }),
    );
    onToast(
      tx({
        vi: `Đã xuất sổ điểm ${filteredRows.length} sinh viên ra file Excel.`,
        en: `Exported gradebook for ${filteredRows.length} students to Excel.`,
        zh: `已将 ${filteredRows.length} 名学生的成绩册导出为 Excel 文件。`,
      }),
    );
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
              {tx({
                vi: 'Sổ Điểm Tổng Hợp Quá Trình & Cảnh Báo Cấm Thi',
                en: 'Unified Coursework Gradebook & Exam Ban Alerts',
                zh: '综合平时成绩册与禁考预警',
              })}
              <InfoHint
                title={tx({
                  vi: 'Cách hoạt động của Sổ Điểm Tổng Hợp',
                  en: 'How the Unified Gradebook Works',
                  zh: '综合成绩册运作说明',
                })}
                text={tx({
                  vi: '• Tự động đồng bộ dữ liệu từ 3 nguồn: Điểm danh QR (Tab 8), Điểm cộng/trừ Minigame (Tab 7) và Điểm các bài thi / thuyết trình.\n• Tự động tính điểm quá trình theo trọng số và gắn cờ CẤM THI nếu sinh viên vắng quá ngưỡng quy định.',
                  en: '• Automatically syncs data from 3 sources: QR Attendance (Tab 8), Minigame Bonus/Penalty Points (Tab 7), and Exam / Presentation scores.\n• Automatically calculates weighted coursework grades and flags EXAM BANNED if a student exceeds the absence threshold.',
                  zh: '• 自动同步 3 个来源的数据：扫码考勤（Tab 8）、小游戏加减分（Tab 7）及各场考试/展示成绩。\n• 自动按权重计算平时成绩，并在缺勤率超过阈值时标红“禁止考试”。',
                })}
              />
            </h2>
            <p className="text-xs text-ink-500">
              {tx({
                vi: 'Tự động gom Điểm danh QR + Sổ điểm cộng Minigame + Điểm các bài thi theo trọng số linh hoạt.',
                en: 'Automatically aggregates QR Attendance + Minigame Bonus Points + Exam Scores with flexible weights.',
                zh: '自动汇总扫码考勤 + 小游戏积分 + 各项考试成绩，支持灵活权重配置。',
              })}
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
            {classes.length === 0 && (
              <option value="">
                {tx({
                  vi: 'Chưa có lớp điểm danh nào',
                  en: 'No attendance classes yet',
                  zh: '暂无考勤班级',
                })}
              </option>
            )}
            {classes.map((cls) => (
              <option key={cls.id} value={cls.id}>
                {cls.classCode ? `${cls.classCode} — ` : ''}
                {cls.title} ({cls.rosterEntries.length}{' '}
                {tx({ vi: 'SV', en: 'students', zh: '人' })})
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
            {tx({ vi: 'Làm mới', en: 'Refresh', zh: '刷新' })}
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
            {tx({
              vi: 'Công thức & Trọng số',
              en: 'Formula & Weights',
              zh: '公式与权重',
            })}
          </button>

          <button
            type="button"
            data-tour="gradebook-btn-portal-link"
            onClick={handleCopyPortalLink}
            className="h-9 px-3 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 text-xs font-bold flex items-center gap-1.5 hover:bg-emerald-100"
            title={portalUrl}
          >
            <Copy className="w-3.5 h-3.5" />
            {tx({
              vi: 'Link /tra-cuu SV',
              en: 'Student /tra-cuu Link',
              zh: '学生查询链接 /tra-cuu',
            })}
            <InfoHint
              title={tx({
                vi: 'Cổng Tra Cứu Học Tập cho Sinh viên (/tra-cuu)',
                en: 'Student Learning Lookup Portal (/tra-cuu)',
                zh: '学生学习档案查询门户 (/tra-cuu)',
              })}
              text={tx({
                vi: '• Chép đường dẫn này gửi cho lớp để từng sinh viên tự nhập MSSV tra cứu điểm chuyên cần, điểm cộng Minigame, điểm thi và cảnh báo cấm thi.',
                en: '• Copy and share this link with your class so students can look up their attendance, minigame bonus points, exam scores, and exam-ban status by Student ID.',
                zh: '• 复制此链接发送给班级，学生即可输入学号自助查询考勤、小游戏加分、考试成绩与禁考预警。',
              })}
            />
          </button>

          <a
            href={portalUrl}
            target="_blank"
            rel="noreferrer"
            className="h-9 px-2.5 rounded-xl border border-slate-200 bg-white text-ink-700 text-xs font-bold flex items-center gap-1 hover:bg-slate-50"
            title={tx({
              vi: 'Mở cổng tra cứu học tập',
              en: 'Open student lookup portal',
              zh: '打开学习查询门户',
            })}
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
            {tx({
              vi: 'Xuất Excel (.xlsx)',
              en: 'Export Excel (.xlsx)',
              zh: '导出 Excel (.xlsx)',
            })}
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
                {tx({
                  vi: 'Thiết lập Công thức Sổ điểm & Ngưỡng Cấm thi',
                  en: 'Configure Gradebook Formula & Exam Ban Threshold',
                  zh: '配置成绩册公式与禁考阈值',
                })}
              </h3>
              <p className="text-[11px] text-ink-500">
                {tx({
                  vi: 'Tổng trọng số hiện tại:',
                  en: 'Current total weight:',
                  zh: '当前总权重：',
                })}{' '}
                <span
                  className={`font-extrabold ${
                    Math.abs(totalWeight - 100) < 0.01 ? 'text-emerald-700' : 'text-amber-600'
                  }`}
                >
                  {totalWeight}%
                </span>{' '}
                {tx({
                  vi: '(nên bằng 100%; hệ thống tự chia theo tổng trọng số thực tế).',
                  en: '(should total 100%; the system normalizes by actual total weight).',
                  zh: '（建议合计 100%；系统将按实际总权重自动归一化计算）。',
                })}
              </p>
            </div>
            <button
              type="button"
              onClick={() => void handleSaveConfig()}
              disabled={savingConfig}
              className="h-9 px-4 rounded-xl bg-emerald-600 text-white text-xs font-bold flex items-center gap-1.5 hover:bg-emerald-700 disabled:opacity-60"
            >
              <Save className="w-3.5 h-3.5" />
              {savingConfig
                ? tx({ vi: 'Đang lưu...', en: 'Saving...', zh: '保存中...' })
                : tx({
                    vi: 'Lưu công thức lớp này',
                    en: 'Save formula for this class',
                    zh: '保存本班公式',
                  })}
            </button>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
            {/* Block 1: Attendance */}
            <div className="rounded-xl border border-slate-200 bg-slate-50/70 p-3 space-y-2.5">
              <div className="text-xs font-extrabold text-ink-800">
                {tx({
                  vi: '1. Chuyên cần & Cấm thi',
                  en: '1. Attendance & Exam Ban',
                  zh: '1. 考勤与禁考设置',
                })}
              </div>
              <div className="grid grid-cols-2 gap-2 text-xs">
                <label className="space-y-1">
                  <span className="text-[11px] font-semibold text-ink-600">
                    {tx({
                      vi: 'Trọng số CC (%)',
                      en: 'Attendance Weight (%)',
                      zh: '考勤权重 (%)',
                    })}
                  </span>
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
                    {tx({
                      vi: 'Ngưỡng cấm thi (% vắng)',
                      en: 'Ban threshold (% absent)',
                      zh: '禁考阈值（缺勤%）',
                    })}
                    <InfoHint
                      title={tx({
                        vi: 'Quy tắc cảnh báo Cấm thi',
                        en: 'Exam Ban Alert Rule',
                        zh: '禁考预警规则',
                      })}
                      text={tx({
                        vi: '• Mặc định 20%: Nếu tỷ lệ buổi vắng vượt quá ngưỡng này, hệ thống tự động gắn nhãn đỏ CẤM THI cho sinh viên.\n• Có thể chọn có tính buổi Vắng có phép vào tỷ lệ cấm thi hay không ở ô bên dưới.',
                        en: '• Default 20%: If a student’s absence rate exceeds this threshold, the system automatically flags them as EXAM BANNED.\n• Choose below whether excused absences count toward the ban rate.',
                        zh: '• 默认 20%：若学生缺勤率超过此阈值，系统将自动标红为“禁止考试”。\n• 可在下方勾选是否将请假次数计入禁考缺勤率。',
                      })}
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
                  <span className="text-[11px] font-semibold text-ink-600">
                    {tx({
                      vi: 'Trừ / buổi Vắng KP',
                      en: 'Deduct / Unexcused',
                      zh: '每次旷课扣分',
                    })}
                  </span>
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
                  <span className="text-[11px] font-semibold text-ink-600">
                    {tx({
                      vi: 'Trừ / buổi Vắng CP',
                      en: 'Deduct / Excused',
                      zh: '每次请假扣分',
                    })}
                  </span>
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
                {tx({
                  vi: 'Tính cả buổi Vắng có phép vào tỷ lệ cấm thi',
                  en: 'Count excused absences toward exam ban rate',
                  zh: '将请假次数也计入禁考缺勤率',
                })}
              </label>
            </div>

            {/* Block 2: Bonus Points & Rounding */}
            <div className="rounded-xl border border-slate-200 bg-slate-50/70 p-3 space-y-2.5">
              <div className="text-xs font-extrabold text-ink-800">
                {tx({
                  vi: '2. Điểm cộng Game & Làm tròn',
                  en: '2. Game Bonus & Rounding',
                  zh: '2. 游戏加分与分数舍入',
                })}
              </div>
              <div className="grid grid-cols-2 gap-2 text-xs">
                <label className="space-y-1 col-span-2">
                  <span className="text-[11px] font-semibold text-ink-600 inline-flex items-center gap-1">
                    {tx({
                      vi: 'Cách tính điểm cộng Minigame',
                      en: 'Minigame Bonus Mode',
                      zh: '小游戏加分计算方式',
                    })}
                    <InfoHint
                      title={tx({
                        vi: 'Quy đổi điểm cộng từ Minigame / Kahoot',
                        en: 'Convert Minigame / Kahoot Bonus Points',
                        zh: '小游戏 / Kahoot 加分折算说明',
                      })}
                      text={tx({
                        vi: '• Cộng thẳng vào điểm tổng kết: Quy đổi điểm tích lũy trong Sổ Điểm Lớp (ví dụ 10đ Game = +1đ) và cộng trực tiếp vào điểm tổng kết, không vượt quá trần tối đa.\n• Cột điểm riêng: Tính thành 1 cột điểm thành phần độc lập theo trọng số (%).',
                        en: '• Add directly to final grade: Converts accumulated class points (e.g., 10 game pts = +1 pt) and adds directly to the final score up to the max cap.\n• Weighted column: Treated as an independent graded component with its own weight (%).',
                        zh: '• 直接加到总评成绩：将班级积分折算（如 10 游戏分 = +1 分）后直接计入总评，不超过上限。\n• 独立权重列：作为一项独立的成绩列按权重（%）参与计算。',
                      })}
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
                    <option value="ADD_TO_PROCESS">
                      {tx({
                        vi: 'Cộng thẳng vào điểm tổng kết (tối đa +X điểm)',
                        en: 'Add directly to final grade (up to +X pts)',
                        zh: '直接加到总评成绩（上限 +X 分）',
                      })}
                    </option>
                    <option value="WEIGHTED_COLUMN">
                      {tx({
                        vi: 'Tính thành 1 cột điểm riêng theo trọng số (%)',
                        en: 'Separate weighted grade component (%)',
                        zh: '作为独立成绩列按权重 (%) 计算',
                      })}
                    </option>
                  </select>
                </label>
                <label className="space-y-1">
                  <span className="text-[11px] font-semibold text-ink-600">
                    {tx({
                      vi: 'Số điểm Game = +1đ',
                      en: 'Game pts = +1 pt',
                      zh: '多少游戏分 = +1 分',
                    })}
                  </span>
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
                    <span className="text-[11px] font-semibold text-ink-600">
                      {tx({
                        vi: 'Trần cộng tối đa (đ)',
                        en: 'Max bonus cap (pts)',
                        zh: '加分上限（分）',
                      })}
                    </span>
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
                    <span className="text-[11px] font-semibold text-ink-600">
                      {tx({
                        vi: 'Trọng số cột Game (%)',
                        en: 'Game Column Weight (%)',
                        zh: '游戏列权重 (%)',
                      })}
                    </span>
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
                  <span className="text-[11px] font-semibold text-ink-600">
                    {tx({
                      vi: 'Làm tròn điểm tổng kết',
                      en: 'Final Score Rounding',
                      zh: '总评成绩舍入精度',
                    })}
                  </span>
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
                    <option value={0.1}>
                      {tx({
                        vi: '0.1 (ví dụ: 8.3)',
                        en: '0.1 (e.g. 8.3)',
                        zh: '0.1（例如：8.3）',
                      })}
                    </option>
                    <option value={0.25}>
                      {tx({
                        vi: '0.25 (ví dụ: 8.25, 8.5)',
                        en: '0.25 (e.g. 8.25, 8.5)',
                        zh: '0.25（例如：8.25, 8.5）',
                      })}
                    </option>
                    <option value={0.5}>
                      {tx({
                        vi: '0.5 (ví dụ: 8.0, 8.5)',
                        en: '0.5 (e.g. 8.0, 8.5)',
                        zh: '0.5（例如：8.0, 8.5）',
                      })}
                    </option>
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
                {tx({
                  vi: 'Cho phép SV tra cứu /tra-cuu chỉ bằng Mã lớp + MSSV (không cần Ngày sinh/Email)',
                  en: 'Allow /tra-cuu lookup with Class Code + Student ID only (no DOB/Email required)',
                  zh: '允许学生仅凭班级码 + 学号在 /tra-cuu 查询（无需出生日期/邮箱）',
                })}
              </label>
            </div>

            {/* Block 3: Linked Exam Columns */}
            <div className="rounded-xl border border-slate-200 bg-slate-50/70 p-3 space-y-2.5">
              <div className="flex items-center justify-between">
                <div className="text-xs font-extrabold text-ink-800">
                  {tx({
                    vi: '3. Cột điểm Bài thi',
                    en: '3. Exam Score Columns',
                    zh: '3. 考试成绩列',
                  })}
                </div>
                <button
                  type="button"
                  onClick={addExamColumn}
                  className="h-7 px-2.5 rounded-lg bg-indigo-600 text-white text-[11px] font-bold flex items-center gap-1 hover:bg-indigo-700"
                >
                  <Plus className="w-3 h-3" />
                  {tx({
                    vi: 'Gắn bài thi',
                    en: 'Link exam',
                    zh: '关联试卷',
                  })}
                </button>
              </div>

              {config.examColumns.length === 0 ? (
                <div className="text-[11px] text-ink-500 py-4 text-center border border-dashed border-slate-300 rounded-lg bg-white">
                  {tx({
                    vi: 'Chưa gắn bài thi nào. Bấm "+ Gắn bài thi" để kéo điểm Giữa kỳ / Cuối kỳ tự động.',
                    en: 'No exams linked yet. Click "+ Link exam" to automatically pull Midterm / Final scores.',
                    zh: '尚未关联试卷。点击“+ 关联试卷”自动同步期中 / 期末成绩。',
                  })}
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
                          placeholder={tx({
                            vi: 'Tên cột (VD: Giữa kỳ)',
                            en: 'Column label (e.g. Midterm)',
                            zh: '列名（如：期中考试）',
                          })}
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
                          title={tx({
                            vi: 'Trọng số (%)',
                            en: 'Weight (%)',
                            zh: '权重 (%)',
                          })}
                        />
                        <span className="text-[11px] font-bold text-ink-500">%</span>
                        <button
                          type="button"
                          onClick={() => removeExamColumn(col.id)}
                          className="p-1 text-rose-600 hover:bg-rose-50 rounded"
                          title={tx({
                            vi: 'Xóa cột',
                            en: 'Remove column',
                            zh: '删除列',
                          })}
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
            <div className="text-[11px] font-bold text-ink-500 uppercase">
              {tx({ vi: 'Sĩ số lớp', en: 'Class Size', zh: '班级人数' })}
            </div>
            <div className="text-xl font-extrabold text-ink-900 mt-0.5">
              {stats.total} {tx({ vi: 'SV', en: 'students', zh: '人' })}
            </div>
            <div className="text-[11px] text-ink-500">
              {tx({
                vi: `Đã điểm danh ${payload.totalSessions} buổi`,
                en: `${payload.totalSessions} sessions recorded`,
                zh: `已考勤 ${payload.totalSessions} 节`,
              })}
            </div>
          </div>
          <div className="bg-white rounded-xl border border-slate-200 p-3">
            <div className="text-[11px] font-bold text-ink-500 uppercase">
              {tx({ vi: 'Điểm TB lớp', en: 'Class Average', zh: '班级平均分' })}
            </div>
            <div className="text-xl font-extrabold text-indigo-700 mt-0.5">{stats.avg} / 10</div>
            <div className="text-[11px] text-ink-500">
              {tx({
                vi: `Làm tròn bước ${config.roundingStep}`,
                en: `Rounded to ${config.roundingStep}`,
                zh: `舍入步长 ${config.roundingStep}`,
              })}
            </div>
          </div>
          <div className="bg-white rounded-xl border border-slate-200 p-3">
            <div className="text-[11px] font-bold text-ink-500 uppercase">
              {tx({
                vi: 'Đủ điều kiện & Đạt',
                en: 'Eligible & Passed',
                zh: '合格且达标',
              })}
            </div>
            <div className="text-xl font-extrabold text-emerald-700 mt-0.5">
              {stats.passed} {tx({ vi: 'SV', en: 'students', zh: '人' })}
            </div>
            <div className="text-[11px] text-ink-500">
              {tx({
                vi: 'Tổng kết ≥ 5.0 & không cấm thi',
                en: 'Final ≥ 5.0 & not banned',
                zh: '总评 ≥ 5.0 且未禁考',
              })}
            </div>
          </div>
          <div className="bg-white rounded-xl border border-rose-200 bg-rose-50/40 p-3">
            <div className="text-[11px] font-bold text-rose-700 uppercase">
              {tx({
                vi: 'Cảnh báo Cấm thi',
                en: 'Exam Ban Alerts',
                zh: '禁考预警',
              })}
            </div>
            <div className="text-xl font-extrabold text-rose-700 mt-0.5">
              {stats.banned} {tx({ vi: 'SV', en: 'students', zh: '人' })}
            </div>
            <div className="text-[11px] text-rose-600">
              {tx({
                vi: `Vắng > ${config.banAbsencePercent}% số buổi`,
                en: `Absent > ${config.banAbsencePercent}% of sessions`,
                zh: `缺勤 > ${config.banAbsencePercent}% 课时`,
              })}
            </div>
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
                placeholder={tx({
                  vi: 'Tìm MSSV, họ tên hoặc lớp...',
                  en: 'Search student ID, name or class...',
                  zh: '搜索学号、姓名或班级...',
                })}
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
                    ? tx({
                        vi: `Tất cả (${computedRows.length})`,
                        en: `All (${computedRows.length})`,
                        zh: `全部 (${computedRows.length})`,
                      })
                    : mode === 'ELIGIBLE'
                      ? tx({
                          vi: `Đủ ĐK thi (${computedRows.length - stats.banned})`,
                          en: `Eligible (${computedRows.length - stats.banned})`,
                          zh: `允许考试 (${computedRows.length - stats.banned})`,
                        })
                      : tx({
                          vi: `Cấm thi (${stats.banned})`,
                          en: `Banned (${stats.banned})`,
                          zh: `禁止考试 (${stats.banned})`,
                        })}
                </button>
              ))}
            </div>
          </div>

          <div className="overflow-x-auto">
            <table className="w-full text-left border-collapse text-xs">
              <thead>
                <tr className="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-ink-600">
                  <th className="py-2.5 px-3">
                    {tx({ vi: 'MSSV', en: 'Student ID', zh: '学号' })}
                  </th>
                  <th className="py-2.5 px-3">
                    {tx({ vi: 'Họ và tên', en: 'Full Name', zh: '姓名' })}
                  </th>
                  <th className="py-2.5 px-3 text-center">
                    {tx({ vi: 'Vắng / Tổng', en: 'Absent / Total', zh: '缺勤 / 总数' })}
                  </th>
                  <th className="py-2.5 px-3 text-center">
                    {tx({ vi: 'Điểm CC', en: 'Attendance', zh: '考勤分' })}
                  </th>
                  <th className="py-2.5 px-3 text-center">
                    {tx({
                      vi: 'Game (Net / +Đ)',
                      en: 'Game (Net / +Pts)',
                      zh: '游戏 (净分 / +分)',
                    })}
                  </th>
                  {config.examColumns.map((col) => (
                    <th key={col.id} className="py-2.5 px-3 text-center">
                      {col.label} ({col.weight}%)
                    </th>
                  ))}
                  <th className="py-2.5 px-3 text-center">
                    {tx({ vi: 'Tổng kết', en: 'Final', zh: '总评' })}
                  </th>
                  <th className="py-2.5 px-3 text-center">
                    {tx({ vi: 'Trạng thái', en: 'Status', zh: '状态' })}
                  </th>
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-100">
                {filteredRows.length === 0 ? (
                  <tr>
                    <td
                      colSpan={7 + config.examColumns.length}
                      className="py-8 text-center text-ink-500"
                    >
                      {tx({
                        vi: 'Không có sinh viên nào khớp bộ lọc hiện tại.',
                        en: 'No students match the current filter.',
                        zh: '没有符合当前筛选条件的学生。',
                      })}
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
                            {tx({ vi: 'CẤM THI', en: 'EXAM BANNED', zh: '禁止考试' })}
                          </span>
                        ) : (
                          <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold">
                            <CheckCircle2 className="w-3 h-3" />
                            {getLocalizedClassification(row.classification)}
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
