import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import {
  Award,
  BarChart3,
  Calendar,
  Download,
  Edit3,
  Gamepad2,
  History,
  Lock,
  MinusCircle,
  Plus,
  PlusCircle,
  RefreshCw,
  Search,
  Sparkles,
  Trash2,
  Trophy,
  Upload,
  Users,
  X,
} from 'lucide-react';
import { InfoHint } from '../common/InfoHint';
import { getTodayVnDateKey } from '../../services/apiClient';
import {
  deleteClassPointEntry,
  deleteFixedClass,
  exportClassPointsXlsx,
  fetchClassPointsSummary,
  getDefaultAcademicStartYear,
  getDefaultSemesterCode,
  listFixedClasses,
  parseFixedRosterText,
  recordClassPoints,
  resolvePeriodRange,
  saveFixedClass,
} from '../../services/classPointsApi';
import {
  parseRosterFromExcelFile,
  readPointCriteria,
} from '../../minigames/rosterStorage';
import type { AttendanceRosterStudent } from '../../types/attendance';
import type {
  ClassPointsSummaryResponse,
  FixedClassSummary,
  PointLedgerType,
  SemesterCode,
  StatsPeriodMode,
  StudentPointSummary,
} from '../../types/classPoints';
import { useTranslation } from '../../i18n';

interface ClassPointsTabPanelProps {
  isOfficial: boolean;
  instructorName?: string;
  onRequireOfficialLogin: () => void;
  onPlayMinigameWithClass?: (classItem: FixedClassSummary) => void;
}

const PERIOD_TABS: Array<{
  id: StatsPeriodMode;
  label: { vi: string; en: string; zh: string };
}> = [
  { id: 'ALL', label: { vi: 'Tất cả', en: 'All', zh: '全部' } },
  { id: 'DAY', label: { vi: 'Ngày', en: 'Day', zh: '日' } },
  { id: 'WEEK', label: { vi: 'Tuần', en: 'Week', zh: '周' } },
  { id: 'MONTH', label: { vi: 'Tháng', en: 'Month', zh: '月' } },
  { id: 'SEMESTER', label: { vi: 'Học kỳ', en: 'Semester', zh: '学期' } },
  { id: 'ACADEMIC_YEAR', label: { vi: 'Năm học', en: 'Academic Year', zh: '学年' } },
  { id: 'YEAR', label: { vi: 'Năm', en: 'Year', zh: '年' } },
  { id: 'CUSTOM', label: { vi: 'Tùy chọn', en: 'Custom', zh: '自定义' } },
];

function formatPts(n: number): string {
  const rounded = Math.round(n * 100) / 100;
  return Number.isInteger(rounded) ? String(rounded) : rounded.toFixed(1).replace(/\.0$/, '');
}

export const ClassPointsTabPanel: React.FC<ClassPointsTabPanelProps> = ({
  isOfficial,
  instructorName = '',
  onRequireOfficialLogin,
  onPlayMinigameWithClass,
}) => {
  const { tx } = useTranslation();

  const formatDateLabel = useCallback(
    (isoDate: string): string => {
      if (!isoDate) return '';
      const parts = isoDate.split('-');
      if (parts.length === 3) return `${parts[2]}/${parts[1]}/${parts[0]}`;
      if (parts.length === 2) {
        return tx({
          vi: `T${parts[1]}/${parts[0]}`,
          en: `${parts[1]}/${parts[0]}`,
          zh: `${parts[0]}年${parts[1]}月`,
        });
      }
      return isoDate;
    },
    [tx],
  );

  const todayVn = useMemo(() => getTodayVnDateKey(), []);
  const currentYear = Number(todayVn.slice(0, 4)) || new Date().getFullYear();

  const [classes, setClasses] = useState<FixedClassSummary[]>([]);
  const [selectedClassId, setSelectedClassId] = useState<string>('');
  const [loadingClasses, setLoadingClasses] = useState(false);

  // Period filter state
  const [periodMode, setPeriodMode] = useState<StatsPeriodMode>('ALL');
  const [dayDate, setDayDate] = useState<string>(todayVn);
  const [weekAnchorDate, setWeekAnchorDate] = useState<string>(todayVn);
  const [monthValue, setMonthValue] = useState<string>(todayVn.slice(0, 7));
  const [yearValue, setYearValue] = useState<number>(currentYear);
  const [academicStartYear, setAcademicStartYear] = useState<number>(() => getDefaultAcademicStartYear());
  const [semesterCode, setSemesterCode] = useState<SemesterCode>(() => getDefaultSemesterCode());
  const [customStart, setCustomStart] = useState<string>(todayVn.slice(0, 7) + '-01');
  const [customEnd, setCustomEnd] = useState<string>(todayVn);

  const [summary, setSummary] = useState<ClassPointsSummaryResponse | null>(null);
  const [loadingSummary, setLoadingSummary] = useState(false);
  const [studentSearch, setStudentSearch] = useState('');
  const [selectedStudentCode, setSelectedStudentCode] = useState<string>('');
  const [toast, setToast] = useState<{ type: 'ok' | 'err'; text: string } | null>(null);

  // Create / Edit Fixed Class Modal
  const [classModalOpen, setClassModalOpen] = useState(false);
  const [editingClassId, setEditingClassId] = useState<string>('');
  const [formTitle, setFormTitle] = useState('');
  const [formClassCode, setFormClassCode] = useState('');
  const [formSemester, setFormSemester] = useState(() =>
    tx({
      vi: `HK1 ${getDefaultAcademicStartYear()}-${getDefaultAcademicStartYear() + 1}`,
      en: `Sem 1 ${getDefaultAcademicStartYear()}-${getDefaultAcademicStartYear() + 1}`,
      zh: `${getDefaultAcademicStartYear()}-${getDefaultAcademicStartYear() + 1}学年 第1学期`,
    }),
  );
  const [formRosterText, setFormRosterText] = useState('');
  const [savingClass, setSavingClass] = useState(false);
  const excelInputRef = useRef<HTMLInputElement | null>(null);

  // Quick Manual Point Modal
  const [quickTarget, setQuickTarget] = useState<StudentPointSummary | null>(null);
  const [quickType, setQuickType] = useState<PointLedgerType>('REWARD');
  const [quickPoints, setQuickPoints] = useState<string>('1');
  const [quickReason, setQuickReason] = useState<string>(() =>
    tx({
      vi: 'Phát biểu tích cực',
      en: 'Active participation',
      zh: '积极发言',
    }),
  );
  const [quickDate, setQuickDate] = useState<string>(todayVn);
  const [savingQuickPoint, setSavingQuickPoint] = useState(false);

  const criteriaList = useMemo(() => readPointCriteria(), []);

  const showToast = useCallback((type: 'ok' | 'err', text: string) => {
    setToast({ type, text });
    window.setTimeout(() => setToast(null), 3500);
  }, []);

  const periodRange = useMemo(
    () =>
      resolvePeriodRange({
        mode: periodMode,
        dayDate,
        weekAnchorDate,
        monthValue,
        yearValue,
        academicStartYear,
        semesterCode,
        customStart,
        customEnd,
      }),
    [
      periodMode,
      dayDate,
      weekAnchorDate,
      monthValue,
      yearValue,
      academicStartYear,
      semesterCode,
      customStart,
      customEnd,
    ],
  );

  const localizedPeriodLabel = useMemo(() => {
    if (periodMode === 'ALL') {
      return tx({ vi: 'Toàn bộ thời gian', en: 'All time', zh: '全部时间' });
    }
    if (periodMode === 'DAY') {
      const dateStr = formatDateLabel(periodRange.startDate);
      return tx({ vi: `Ngày ${dateStr}`, en: `Day ${dateStr}`, zh: `日期 ${dateStr}` });
    }
    if (periodMode === 'WEEK') {
      const startStr = formatDateLabel(periodRange.startDate);
      const endStr = formatDateLabel(periodRange.endDate);
      return tx({
        vi: `Tuần ${startStr} – ${endStr}`,
        en: `Week ${startStr} – ${endStr}`,
        zh: `周 ${startStr} – ${endStr}`,
      });
    }
    if (periodMode === 'MONTH') {
      const [yStr, mStr] = (monthValue || todayVn.slice(0, 7)).split('-');
      return tx({
        vi: `Tháng ${mStr}/${yStr}`,
        en: `Month ${mStr}/${yStr}`,
        zh: `${yStr}年${mStr}月`,
      });
    }
    if (periodMode === 'YEAR') {
      return tx({
        vi: `Năm ${yearValue}`,
        en: `Year ${yearValue}`,
        zh: `${yearValue}年`,
      });
    }
    if (periodMode === 'ACADEMIC_YEAR') {
      const endY = academicStartYear + 1;
      return tx({
        vi: `Năm học ${academicStartYear}–${endY}`,
        en: `Academic Year ${academicStartYear}–${endY}`,
        zh: `${academicStartYear}–${endY}学年`,
      });
    }
    if (periodMode === 'SEMESTER') {
      const endY = academicStartYear + 1;
      if (semesterCode === 'HK1') {
        return tx({
          vi: `Học kỳ 1 (${academicStartYear}–${endY})`,
          en: `Semester 1 (${academicStartYear}–${endY})`,
          zh: `第1学期（${academicStartYear}–${endY}）`,
        });
      }
      if (semesterCode === 'HK2') {
        return tx({
          vi: `Học kỳ 2 (${academicStartYear}–${endY})`,
          en: `Semester 2 (${academicStartYear}–${endY})`,
          zh: `第2学期（${academicStartYear}–${endY}）`,
        });
      }
      return tx({
        vi: `Học kỳ Hè (${academicStartYear}–${endY})`,
        en: `Summer Term (${academicStartYear}–${endY})`,
        zh: `暑期学期（${academicStartYear}–${endY}）`,
      });
    }
    return customStart || customEnd
      ? tx({
          vi: `Từ ${customStart || '...'} đến ${customEnd || '...'}`,
          en: `From ${customStart || '...'} to ${customEnd || '...'}`,
          zh: `从 ${customStart || '...'} 至 ${customEnd || '...'}`,
        })
      : tx({ vi: 'Khoảng tùy chọn', en: 'Custom range', zh: '自定义范围' });
  }, [
    periodMode,
    periodRange.startDate,
    periodRange.endDate,
    monthValue,
    todayVn,
    yearValue,
    academicStartYear,
    semesterCode,
    customStart,
    customEnd,
    formatDateLabel,
    tx,
  ]);

  const loadClasses = useCallback(
    async (preferClassId?: string) => {
      if (!isOfficial) return;
      setLoadingClasses(true);
      const res = await listFixedClasses();
      setLoadingClasses(false);
      if (!res.ok || !res.data) {
        showToast(
          'err',
          res.error ??
            tx({
              vi: 'Không thể tải danh sách lớp.',
              en: 'Could not load class list.',
              zh: '无法加载班级列表。',
            }),
        );
        return;
      }
      setClasses(res.data);
      const nextId =
        preferClassId ||
        (res.data.some((c) => c.id === selectedClassId) ? selectedClassId : res.data[0]?.id ?? '');
      setSelectedClassId(nextId);
    },
    [isOfficial, selectedClassId, showToast, tx],
  );

  const loadSummary = useCallback(async () => {
    if (!isOfficial || !selectedClassId) {
      setSummary(null);
      return;
    }
    setLoadingSummary(true);
    const res = await fetchClassPointsSummary(
      selectedClassId,
      periodRange.startDate,
      periodRange.endDate,
    );
    setLoadingSummary(false);
    if (!res.ok || !res.data) {
      showToast(
        'err',
        res.error ??
          tx({
            vi: 'Không thể tải sổ điểm của lớp.',
            en: 'Could not load class point ledger.',
            zh: '无法加载班级积分册。',
          }),
      );
      return;
    }
    setSummary(res.data);
  }, [isOfficial, selectedClassId, periodRange.startDate, periodRange.endDate, showToast, tx]);

  useEffect(() => {
    if (isOfficial) {
      void loadClasses();
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [isOfficial]);

  useEffect(() => {
    void loadSummary();
  }, [loadSummary]);

  const activeClass = useMemo(
    () => classes.find((c) => c.id === selectedClassId) ?? summary?.classItem ?? null,
    [classes, selectedClassId, summary],
  );

  const openCreateClassModal = () => {
    setEditingClassId('');
    setFormTitle('');
    setFormClassCode('');
    setFormSemester(
      tx({
        vi: `HK1 ${getDefaultAcademicStartYear()}-${getDefaultAcademicStartYear() + 1}`,
        en: `Sem 1 ${getDefaultAcademicStartYear()}-${getDefaultAcademicStartYear() + 1}`,
        zh: `${getDefaultAcademicStartYear()}-${getDefaultAcademicStartYear() + 1}学年 第1学期`,
      }),
    );
    setFormRosterText('');
    setClassModalOpen(true);
  };

  const openEditClassModal = (cls: FixedClassSummary) => {
    setEditingClassId(cls.id);
    setFormTitle(cls.title);
    setFormClassCode(cls.classCode);
    setFormSemester(cls.semester || '');
    const lines = cls.rosterEntries.map((s) => {
      const fullName = `${s.lastName} ${s.firstName}`.trim();
      return s.studentCode ? `${s.studentCode} - ${fullName}` : fullName;
    });
    setFormRosterText(lines.join('\n'));
    setClassModalOpen(true);
  };

  const handleImportExcelToForm = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;
    try {
      const parsed = await parseRosterFromExcelFile(file);
      if (parsed.length === 0) {
        showToast(
          'err',
          tx({
            vi: 'Không đọc được danh sách học sinh từ file Excel này.',
            en: 'Could not read the student roster from this Excel file.',
            zh: '无法从此 Excel 文件中读取学生名单。',
          }),
        );
        return;
      }
      const lines = parsed.map((s, idx) => {
        const code = s.studentCode || `HS${String(idx + 1).padStart(2, '0')}`;
        return `${code} - ${s.name}`;
      });
      setFormRosterText(lines.join('\n'));
      if (!formTitle.trim()) {
        setFormTitle(file.name.replace(/\.[^.]+$/, ''));
      }
      showToast(
        'ok',
        tx({
          vi: `Đã đọc ${parsed.length} học sinh từ file Excel.`,
          en: `Loaded ${parsed.length} students from the Excel file.`,
          zh: `已从 Excel 文件读取 ${parsed.length} 名学生。`,
        }),
      );
    } catch {
      showToast(
        'err',
        tx({
          vi: 'Lỗi đọc file Excel/CSV.',
          en: 'Failed to read Excel/CSV file.',
          zh: '读取 Excel/CSV 文件出错。',
        }),
      );
    } finally {
      e.target.value = '';
    }
  };

  const parsedFormRoster: AttendanceRosterStudent[] = useMemo(
    () => parseFixedRosterText(formRosterText),
    [formRosterText],
  );

  const handleSaveClass = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!formTitle.trim()) {
      showToast(
        'err',
        tx({
          vi: 'Vui lòng nhập tên lớp cố định.',
          en: 'Please enter the fixed class name.',
          zh: '请输入固定班级名称。',
        }),
      );
      return;
    }
    if (parsedFormRoster.length === 0) {
      showToast(
        'err',
        tx({
          vi: 'Vui lòng nhập ít nhất 1 học sinh vào danh sách lớp.',
          en: 'Please enter at least 1 student in the class roster.',
          zh: '请在班级名单中至少输入 1 名学生。',
        }),
      );
      return;
    }
    setSavingClass(true);
    const res = await saveFixedClass({
      id: editingClassId || undefined,
      title: formTitle.trim(),
      classCode: formClassCode.trim() || formTitle.trim().slice(0, 16),
      semester: formSemester.trim(),
      instructorName,
      rosterEntries: parsedFormRoster,
    });
    setSavingClass(false);
    if (!res.ok || !res.data) {
      showToast(
        'err',
        res.error ??
          tx({
            vi: 'Không thể lưu lớp cố định.',
            en: 'Could not save fixed class.',
            zh: '无法保存固定班级。',
          }),
      );
      return;
    }
    setClassModalOpen(false);
    showToast(
      'ok',
      editingClassId
        ? tx({
            vi: `Đã cập nhật lớp "${res.data.title}" (${res.data.studentCount} học sinh).`,
            en: `Updated class "${res.data.title}" (${res.data.studentCount} students).`,
            zh: `已更新班级“${res.data.title}”（${res.data.studentCount} 名学生）。`,
          })
        : tx({
            vi: `Đã tạo lớp cố định "${res.data.title}" (${res.data.studentCount} học sinh).`,
            en: `Created fixed class "${res.data.title}" (${res.data.studentCount} students).`,
            zh: `已创建固定班级“${res.data.title}”（${res.data.studentCount} 名学生）。`,
          }),
    );
    await loadClasses(res.data.id);
    if (res.data.id === selectedClassId) {
      await loadSummary();
    }
  };

  const handleDeleteClass = async () => {
    if (!activeClass) return;
    if (
      !window.confirm(
        tx({
          vi: `Bạn có chắc muốn xóa lớp "${activeClass.title}" cùng toàn bộ lịch sử điểm tích lũy của lớp này?`,
          en: `Are you sure you want to delete class "${activeClass.title}" and all its cumulative point history?`,
          zh: `确定要删除班级“${activeClass.title}”及其所有累计积分记录吗？`,
        }),
      )
    ) {
      return;
    }
    const res = await deleteFixedClass(activeClass.id);
    if (!res.ok) {
      showToast(
        'err',
        res.error ??
          tx({
            vi: 'Không thể xóa lớp.',
            en: 'Could not delete class.',
            zh: '无法删除班级。',
          }),
      );
      return;
    }
    showToast(
      'ok',
      tx({
        vi: `Đã xóa lớp "${activeClass.title}".`,
        en: `Deleted class "${activeClass.title}".`,
        zh: `已删除班级“${activeClass.title}”。`,
      }),
    );
    setSelectedStudentCode('');
    await loadClasses();
  };

  const openQuickAward = (stu: StudentPointSummary, type: PointLedgerType) => {
    setQuickTarget(stu);
    setQuickType(type);
    const defaultCrit = criteriaList.find((c) => c.type === type);
    setQuickPoints(String(defaultCrit?.points ?? 1));
    setQuickReason(
      defaultCrit?.label ??
        (type === 'REWARD'
          ? tx({ vi: 'Phát biểu tích cực', en: 'Active participation', zh: '积极发言' })
          : tx({ vi: 'Cần tập trung hơn', en: 'Needs better focus', zh: '需要更专注' })),
    );
    setQuickDate(todayVn);
  };

  const handleSubmitQuickPoint = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!quickTarget || !selectedClassId) return;
    const pts = Math.round((Number(quickPoints) || 0) * 100) / 100;
    if (pts <= 0 || pts > 1000) {
      showToast(
        'err',
        tx({
          vi: 'Số điểm phải lớn hơn 0.',
          en: 'Points must be greater than 0.',
          zh: '分值必须大于 0。',
        }),
      );
      return;
    }
    setSavingQuickPoint(true);
    const res = await recordClassPoints(selectedClassId, [
      {
        studentCode: quickTarget.studentCode,
        studentName: quickTarget.studentName,
        pointType: quickType,
        points: pts,
        reason:
          quickReason.trim() ||
          (quickType === 'REWARD'
            ? tx({ vi: 'Cộng điểm trực tiếp', en: 'Direct bonus points', zh: '直接加分' })
            : tx({ vi: 'Trừ điểm trực tiếp', en: 'Direct point deduction', zh: '直接扣分' })),
        sourceType: 'MANUAL',
        sourceTitle: tx({ vi: 'Sổ Điểm Lớp', en: 'Class Point Ledger', zh: '班级积分册' }),
        occurredDate: quickDate || todayVn,
      },
    ]);
    setSavingQuickPoint(false);
    if (!res.ok) {
      showToast(
        'err',
        res.error ??
          tx({
            vi: 'Không thể lưu điểm.',
            en: 'Could not save points.',
            zh: '无法保存积分。',
          }),
      );
      return;
    }
    setQuickTarget(null);
    showToast(
      'ok',
      quickType === 'REWARD'
        ? tx({
            vi: `Đã cộng +${formatPts(pts)} điểm cho ${quickTarget.studentName}.`,
            en: `Added +${formatPts(pts)} points for ${quickTarget.studentName}.`,
            zh: `已为 ${quickTarget.studentName} 加 +${formatPts(pts)} 分。`,
          })
        : tx({
            vi: `Đã trừ -${formatPts(pts)} điểm cho ${quickTarget.studentName}.`,
            en: `Deducted -${formatPts(pts)} points for ${quickTarget.studentName}.`,
            zh: `已为 ${quickTarget.studentName} 扣 -${formatPts(pts)} 分。`,
          }),
    );
    await loadSummary();
    await loadClasses(selectedClassId);
  };

  const handleDeleteLedgerEntry = async (entryId: string) => {
    if (
      !window.confirm(
        tx({
          vi: 'Hoàn tác (xóa) dòng cộng/trừ điểm này khỏi sổ lớp?',
          en: 'Undo (delete) this point entry from the class ledger?',
          zh: '确认从班级积分册撤销（删除）这条加/扣分记录吗？',
        }),
      )
    )
      return;
    const res = await deleteClassPointEntry(entryId);
    if (!res.ok) {
      showToast(
        'err',
        res.error ??
          tx({
            vi: 'Không thể hoàn tác.',
            en: 'Could not undo entry.',
            zh: '无法撤销该记录。',
          }),
      );
      return;
    }
    showToast(
      'ok',
      tx({
        vi: 'Đã hoàn tác dòng điểm.',
        en: 'Point entry undone.',
        zh: '已撤销该积分记录。',
      }),
    );
    await loadSummary();
    await loadClasses(selectedClassId);
  };

  const filteredStudents = useMemo(() => {
    const list = summary?.students ?? [];
    const q = studentSearch.trim().toLowerCase();
    if (!q) return list;
    return list.filter(
      (s) =>
        s.studentName.toLowerCase().includes(q) || s.studentCode.toLowerCase().includes(q),
    );
  }, [summary, studentSearch]);

  const filteredEntries = useMemo(() => {
    const list = summary?.entries ?? [];
    if (!selectedStudentCode) return list;
    return list.filter((e) => e.studentCode === selectedStudentCode);
  }, [summary, selectedStudentCode]);

  const topStudent = useMemo(() => {
    const list = summary?.students ?? [];
    if (list.length === 0) return null;
    return list[0].totalEvents > 0 ? list[0] : null;
  }, [summary]);

  const maxTrendVal = useMemo(() => {
    const buckets = summary?.trend ?? [];
    return Math.max(1, ...buckets.map((b) => Math.max(b.reward, b.penalty)));
  }, [summary]);

  // Locked state for non-OFFICIAL / Demo accounts
  if (!isOfficial) {
    return (
      <div className="bg-gradient-to-br from-slate-50 via-indigo-50/50 to-amber-50/40 border border-indigo-200/80 rounded-3xl p-8 text-center max-w-2xl mx-auto space-y-4">
        <div className="w-16 h-16 rounded-2xl bg-indigo-100 text-indigo-700 mx-auto flex items-center justify-center shadow-sm">
          <Lock className="w-8 h-8" />
        </div>
        <h3 className="text-xl font-black text-ink-900">
          {tx({
            vi: 'Sổ Điểm Lớp Cố Định — Dành riêng cho Tài khoản Giáo viên chính thức',
            en: 'Fixed Class Point Ledger — Official Teacher Accounts Only',
            zh: '固定班级积分册 — 仅限正式教师账号',
          })}
        </h3>
        <p className="text-sm text-ink-600 leading-relaxed">
          {tx({
            vi: 'Tạo danh sách lớp cố định lưu trên máy chủ (liên thông cùng tab Điểm danh & 40+ Minigame), tự động tích lũy điểm cộng/trừ của học sinh xuyên suốt năm học và thống kê theo ',
            en: 'Create server-saved fixed class rosters (synced with Attendance & 40+ Minigames), automatically accumulate student bonus/penalty points across the school year, and view analytics by ',
            zh: '创建保存在服务器上的固定班级名单（与考勤及 40+ 小游戏联动），自动累计全学年学生加/扣分，并按以下维度统计：',
          })}
          <strong>
            {tx({
              vi: 'Ngày · Tuần · Tháng · Học kỳ · Năm học',
              en: 'Day · Week · Month · Semester · Academic Year',
              zh: '日 · 周 · 月 · 学期 · 学年',
            })}
          </strong>
          {tx({ vi: '.', en: '.', zh: '。' })}
        </p>
        <div className="pt-2">
          <button
            type="button"
            onClick={onRequireOfficialLogin}
            className="px-6 py-3 rounded-2xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white text-sm font-extrabold shadow-md inline-flex items-center gap-2"
          >
            <Sparkles className="w-4 h-4" />{' '}
            {tx({
              vi: 'Đăng nhập Tài khoản Chính để mở khóa',
              en: 'Sign in with Official Account to unlock',
              zh: '登录正式账号以解锁',
            })}
          </button>
        </div>
      </div>
    );
  }

  return (
    <div className="space-y-5">
      {toast && (
        <div
          className={`px-4 py-2.5 rounded-xl text-xs font-bold border flex items-center justify-between ${
            toast.type === 'ok'
              ? 'bg-emerald-50 border-emerald-200 text-emerald-800'
              : 'bg-rose-50 border-rose-200 text-rose-800'
          }`}
        >
          <span>{toast.text}</span>
          <button type="button" onClick={() => setToast(null)} className="opacity-60 hover:opacity-100">
            <X className="w-4 h-4" />
          </button>
        </div>
      )}

      {/* Top Row: Fixed Class Selector & Actions */}
      <div className="bg-slate-50 border border-slate-200 rounded-2xl p-4 space-y-3">
        <div className="flex flex-wrap items-center justify-between gap-3">
          <div>
            <h3 className="text-sm font-extrabold text-ink-900 flex items-center gap-2">
              <Trophy className="w-4 h-4 text-amber-500" />
              {tx({
                vi: 'Kho Lớp Cố Định & Sổ Điểm Tích Lũy',
                en: 'Fixed Classes & Cumulative Point Ledger',
                zh: '固定班级库与累计积分册',
              })}
              <InfoHint
                title={tx({
                  vi: 'Sổ Điểm Lớp Cố Định dùng để làm gì?',
                  en: 'What is the Fixed Class Point Ledger for?',
                  zh: '固定班级积分册有什么用途？',
                })}
                text={tx({
                  vi: '• Lưu danh sách lớp xuyên suốt cả học kỳ để cộng/trừ điểm phát biểu, thưởng Top Kahoot hoặc thưởng thắng Minigame.\n• Dữ liệu điểm cộng tại đây tự động liên kết sang Tab 9 (Sổ điểm tổng hợp) và trang tra cứu /tra-cuu.',
                  en: '• Keep a persistent class roster all semester to award/deduct participation points, Kahoot Top rewards, or Minigame prizes.\n• Point records here automatically sync to Tab 9 (Gradebook) and the /tra-cuu lookup page.',
                  zh: '• 在整个学期内保存固定班级名单，用于加/扣课堂发言分、Kahoot 排名奖励或小游戏获胜奖励。\n• 此处积分数据会自动同步至第 9 标签页（综合成绩册）及 /tra-cuu 查询页面。',
                })}
              />
            </h3>
            <p className="text-xs text-ink-500 mt-0.5">
              {tx({
                vi: 'Dùng chung danh sách lớp với Điểm danh QR và 40+ Minigame. Điểm được lưu vĩnh viễn trên máy chủ.',
                en: 'Shares rosters with QR Attendance and 40+ Minigames. Points are permanently saved on the server.',
                zh: '与二维码考勤及 40+ 小游戏共用班级名单，积分永久保存在服务器。',
              })}
            </p>
          </div>
          <div className="flex flex-wrap items-center gap-2">
            <button
              type="button"
              onClick={openCreateClassModal}
              className="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold flex items-center gap-1.5 shadow-sm"
            >
              <Plus className="w-3.5 h-3.5" />{' '}
              {tx({
                vi: 'Tạo lớp cố định mới',
                en: 'Create fixed class',
                zh: '新建固定班级',
              })}
            </button>
            {activeClass && (
              <>
                <button
                  type="button"
                  onClick={() => openEditClassModal(activeClass)}
                  className="px-3 py-2 rounded-xl bg-white border border-slate-200 hover:border-indigo-300 text-ink-700 text-xs font-bold flex items-center gap-1.5"
                >
                  <Edit3 className="w-3.5 h-3.5" />{' '}
                  {tx({ vi: 'Sửa danh sách', en: 'Edit roster', zh: '编辑名单' })}
                </button>
                {onPlayMinigameWithClass && (
                  <button
                    type="button"
                    onClick={() => onPlayMinigameWithClass(activeClass)}
                    className="px-3.5 py-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white text-xs font-extrabold flex items-center gap-1.5 shadow-sm"
                  >
                    <Gamepad2 className="w-3.5 h-3.5" />{' '}
                    {tx({
                      vi: 'Chơi Minigame tích điểm lớp này',
                      en: 'Play Minigame for this class',
                      zh: '为此班级玩小游戏赚积分',
                    })}
                  </button>
                )}
                <button
                  type="button"
                  onClick={() => void handleDeleteClass()}
                  className="p-2 rounded-xl bg-white border border-rose-200 hover:bg-rose-50 text-rose-600 text-xs font-bold"
                  title={tx({
                    vi: 'Xóa lớp cố định này',
                    en: 'Delete this fixed class',
                    zh: '删除此固定班级',
                  })}
                >
                  <Trash2 className="w-3.5 h-3.5" />
                </button>
              </>
            )}
          </div>
        </div>

        {/* Class Pill List */}
        {loadingClasses ? (
          <div className="text-xs text-ink-500 py-2">
            {tx({
              vi: 'Đang tải danh sách lớp cố định...',
              en: 'Loading fixed classes...',
              zh: '正在加载固定班级列表...',
            })}
          </div>
        ) : classes.length === 0 ? (
          <div className="bg-white border border-dashed border-indigo-300 rounded-xl p-6 text-center space-y-2">
            <Users className="w-8 h-8 text-indigo-400 mx-auto" />
            <div className="text-sm font-bold text-ink-800">
              {tx({
                vi: 'Chưa có lớp cố định nào',
                en: 'No fixed classes yet',
                zh: '暂无固定班级',
              })}
            </div>
            <p className="text-xs text-ink-500">
              {tx({ vi: 'Bấm ', en: 'Click ', zh: '点击' })}
              <strong>
                {tx({
                  vi: '"Tạo lớp cố định mới"',
                  en: '"Create fixed class"',
                  zh: '“新建固定班级”',
                })}
              </strong>
              {tx({
                vi: ' để dán tên học sinh (hoặc tải file Excel) — dùng xuyên suốt cả năm học.',
                en: ' to paste student names (or upload an Excel file) — reusable all school year.',
                zh: '粘贴学生姓名（或上传 Excel 文件）—— 全学年通用。',
              })}
            </p>
          </div>
        ) : (
          <div className="flex flex-wrap gap-2">
            {classes.map((c) => {
              const active = c.id === selectedClassId;
              return (
                <button
                  key={c.id}
                  type="button"
                  onClick={() => {
                    setSelectedClassId(c.id);
                    setSelectedStudentCode('');
                  }}
                  className={`px-3.5 py-2 rounded-xl border text-left transition flex items-center gap-2.5 ${
                    active
                      ? 'bg-indigo-600 text-white border-indigo-600 shadow-sm'
                      : 'bg-white text-ink-800 border-slate-200 hover:border-indigo-300'
                  }`}
                >
                  <div>
                    <div className="text-xs font-extrabold leading-tight">{c.title}</div>
                    <div
                      className={`text-[10px] font-semibold mt-0.5 ${
                        active ? 'text-indigo-100' : 'text-ink-500'
                      }`}
                    >
                      {c.studentCount} {tx({ vi: 'học sinh', en: 'students', zh: '名学生' })} ·{' '}
                      {c.entryCount} {tx({ vi: 'lượt điểm', en: 'entries', zh: '条记录' })}
                    </div>
                  </div>
                  <span
                    className={`px-2 py-0.5 rounded-lg text-[11px] font-black ${
                      active
                        ? 'bg-white/20 text-white'
                        : 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                    }`}
                  >
                    {c.netPoints >= 0 ? '+' : ''}
                    {formatPts(c.netPoints)}
                    {tx({ vi: 'đ', en: ' pts', zh: '分' })}
                  </span>
                </button>
              );
            })}
          </div>
        )}
      </div>

      {/* Time Filter + Analytics Body */}
      {activeClass && (
        <>
          {/* Period Filter Bar */}
          <div className="bg-white border border-slate-200 rounded-2xl p-4 space-y-3">
            <div className="flex flex-wrap items-center justify-between gap-2">
              <div className="flex flex-wrap items-center gap-1.5">
                <span className="text-xs font-extrabold text-ink-700 flex items-center gap-1 mr-1">
                  <Calendar className="w-3.5 h-3.5 text-indigo-600" />{' '}
                  {tx({ vi: 'Thống kê theo:', en: 'Filter by:', zh: '统计周期：' })}
                </span>
                {PERIOD_TABS.map((tab) => (
                  <button
                    key={tab.id}
                    type="button"
                    onClick={() => setPeriodMode(tab.id)}
                    className={`px-3 py-1.5 rounded-xl text-xs font-bold transition ${
                      periodMode === tab.id
                        ? 'bg-indigo-600 text-white shadow-xs'
                        : 'bg-slate-100 text-ink-700 hover:bg-slate-200'
                    }`}
                  >
                    {tx(tab.label)}
                  </button>
                ))}
              </div>

              <div className="flex items-center gap-2">
                <button
                  type="button"
                  onClick={() => void loadSummary()}
                  disabled={loadingSummary}
                  className="px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-ink-700 text-xs font-bold flex items-center gap-1"
                >
                  <RefreshCw className={`w-3.5 h-3.5 ${loadingSummary ? 'animate-spin' : ''}`} />
                  {tx({ vi: 'Làm mới', en: 'Refresh', zh: '刷新' })}
                </button>
                <button
                  type="button"
                  disabled={!summary}
                  onClick={() =>
                    summary &&
                    exportClassPointsXlsx(
                      summary.classItem,
                      summary.students,
                      summary.entries,
                      localizedPeriodLabel,
                      periodRange.fileSlug,
                    )
                  }
                  className="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:opacity-40 text-white text-xs font-extrabold flex items-center gap-1.5"
                >
                  <Download className="w-3.5 h-3.5" />{' '}
                  {tx({ vi: 'Xuất Excel', en: 'Export Excel', zh: '导出 Excel' })} ({localizedPeriodLabel})
                </button>
              </div>
            </div>

            {/* Contextual Period Picker */}
            <div className="flex flex-wrap items-center gap-3 pt-2 border-t border-slate-100 text-xs">
              {periodMode === 'DAY' && (
                <label className="flex items-center gap-2 font-bold text-ink-700">
                  <span>{tx({ vi: 'Chọn ngày:', en: 'Select date:', zh: '选择日期：' })}</span>
                  <input
                    type="date"
                    value={dayDate}
                    onChange={(e) => setDayDate(e.target.value)}
                    className="px-2.5 py-1.5 rounded-lg border border-slate-200 font-semibold"
                  />
                </label>
              )}

              {periodMode === 'WEEK' && (
                <label className="flex items-center gap-2 font-bold text-ink-700">
                  <span>
                    {tx({
                      vi: 'Chọn 1 ngày trong tuần (T2–CN):',
                      en: 'Pick a day in week (Mon–Sun):',
                      zh: '选择周内任一天（周一至周日）：',
                    })}
                  </span>
                  <input
                    type="date"
                    value={weekAnchorDate}
                    onChange={(e) => setWeekAnchorDate(e.target.value)}
                    className="px-2.5 py-1.5 rounded-lg border border-slate-200 font-semibold"
                  />
                </label>
              )}

              {periodMode === 'MONTH' && (
                <label className="flex items-center gap-2 font-bold text-ink-700">
                  <span>{tx({ vi: 'Chọn tháng:', en: 'Select month:', zh: '选择月份：' })}</span>
                  <input
                    type="month"
                    value={monthValue}
                    onChange={(e) => setMonthValue(e.target.value)}
                    className="px-2.5 py-1.5 rounded-lg border border-slate-200 font-semibold"
                  />
                </label>
              )}

              {periodMode === 'YEAR' && (
                <label className="flex items-center gap-2 font-bold text-ink-700">
                  <span>
                    {tx({
                      vi: 'Năm dương lịch:',
                      en: 'Calendar year:',
                      zh: '公历年份：',
                    })}
                  </span>
                  <select
                    value={yearValue}
                    onChange={(e) => setYearValue(Number(e.target.value))}
                    className="px-2.5 py-1.5 rounded-lg border border-slate-200 font-semibold bg-white"
                  >
                    {[currentYear - 2, currentYear - 1, currentYear, currentYear + 1].map((y) => (
                      <option key={y} value={y}>
                        {tx({ vi: `Năm ${y}`, en: `Year ${y}`, zh: `${y}年` })}
                      </option>
                    ))}
                  </select>
                </label>
              )}

              {(periodMode === 'SEMESTER' || periodMode === 'ACADEMIC_YEAR') && (
                <>
                  <label className="flex items-center gap-2 font-bold text-ink-700">
                    <span>{tx({ vi: 'Năm học:', en: 'Academic year:', zh: '学年：' })}</span>
                    <select
                      value={academicStartYear}
                      onChange={(e) => setAcademicStartYear(Number(e.target.value))}
                      className="px-2.5 py-1.5 rounded-lg border border-slate-200 font-semibold bg-white"
                    >
                      {[currentYear - 2, currentYear - 1, currentYear, currentYear + 1].map((y) => (
                        <option key={y} value={y}>
                          {y} – {y + 1}
                        </option>
                      ))}
                    </select>
                  </label>
                  {periodMode === 'SEMESTER' && (
                    <div className="flex items-center gap-1.5">
                      {(
                        [
                          {
                            id: 'HK1',
                            label: { vi: 'HK1 (T9–T1)', en: 'Sem 1 (Sep–Jan)', zh: '第1学期 (9–1月)' },
                          },
                          {
                            id: 'HK2',
                            label: { vi: 'HK2 (T2–T5)', en: 'Sem 2 (Feb–May)', zh: '第2学期 (2–5月)' },
                          },
                          {
                            id: 'SUMMER',
                            label: { vi: 'Hè (T6–T8)', en: 'Summer (Jun–Aug)', zh: '暑期 (6–8月)' },
                          },
                        ] as const
                      ).map((sem) => (
                        <button
                          key={sem.id}
                          type="button"
                          onClick={() => setSemesterCode(sem.id)}
                          className={`px-2.5 py-1 rounded-lg text-xs font-bold border ${
                            semesterCode === sem.id
                              ? 'bg-amber-500 text-white border-amber-500'
                              : 'bg-white text-ink-700 border-slate-200 hover:bg-slate-50'
                          }`}
                        >
                          {tx(sem.label)}
                        </button>
                      ))}
                    </div>
                  )}
                </>
              )}

              {periodMode === 'CUSTOM' && (
                <div className="flex flex-wrap items-center gap-2 font-bold text-ink-700">
                  <span>{tx({ vi: 'Từ ngày:', en: 'From:', zh: '从：' })}</span>
                  <input
                    type="date"
                    value={customStart}
                    onChange={(e) => setCustomStart(e.target.value)}
                    className="px-2.5 py-1 rounded-lg border border-slate-200 font-semibold"
                  />
                  <span>{tx({ vi: 'đến:', en: 'to:', zh: '至：' })}</span>
                  <input
                    type="date"
                    value={customEnd}
                    onChange={(e) => setCustomEnd(e.target.value)}
                    className="px-2.5 py-1 rounded-lg border border-slate-200 font-semibold"
                  />
                </div>
              )}

              <span className="ml-auto text-[11px] font-bold text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-lg">
                {tx({ vi: 'Kỳ đang xem:', en: 'Viewing period:', zh: '当前统计周期：' })}{' '}
                {localizedPeriodLabel}
                {periodRange.startDate && periodRange.endDate
                  ? ` (${formatDateLabel(periodRange.startDate)} → ${formatDateLabel(periodRange.endDate)})`
                  : ''}
              </span>
            </div>
          </div>

          {/* 4 KPI Summary Cards */}
          <div className="grid grid-cols-2 lg:grid-cols-4 gap-3">
            <div className="bg-emerald-50/70 border border-emerald-200 rounded-2xl p-4">
              <div className="text-[11px] font-bold uppercase text-emerald-700">
                {tx({
                  vi: 'Tổng điểm thưởng',
                  en: 'Total Bonus Points',
                  zh: '累计奖励分',
                })}
              </div>
              <div className="text-2xl font-black text-emerald-700 mt-1">
                +{formatPts(summary?.totals.totalReward ?? 0)}
              </div>
              <div className="text-[11px] text-emerald-600 mt-0.5">
                {summary?.totals.activeStudents ?? 0}/
                {summary?.totals.rosterCount ?? activeClass.studentCount}{' '}
                {tx({
                  vi: 'em đã có điểm',
                  en: 'students scored',
                  zh: '名学生已有积分',
                })}
              </div>
            </div>
            <div className="bg-rose-50/70 border border-rose-200 rounded-2xl p-4">
              <div className="text-[11px] font-bold uppercase text-rose-700">
                {tx({
                  vi: 'Tổng điểm trừ',
                  en: 'Total Deductions',
                  zh: '累计扣除分',
                })}
              </div>
              <div className="text-2xl font-black text-rose-700 mt-1">
                -{formatPts(summary?.totals.totalPenalty ?? 0)}
              </div>
              <div className="text-[11px] text-rose-600 mt-0.5">
                {summary?.totals.totalEvents ?? 0}{' '}
                {tx({
                  vi: 'lượt chấm điểm trong kỳ',
                  en: 'point entries in period',
                  zh: '条本期评分记录',
                })}
              </div>
            </div>
            <div className="bg-indigo-50/70 border border-indigo-200 rounded-2xl p-4">
              <div className="text-[11px] font-bold uppercase text-indigo-700">
                {tx({
                  vi: 'Tổng điểm ròng lớp',
                  en: 'Class Net Points',
                  zh: '班级净积分',
                })}
              </div>
              <div className="text-2xl font-black text-indigo-700 mt-1">
                {(summary?.totals.netTotal ?? 0) >= 0 ? '+' : ''}
                {formatPts(summary?.totals.netTotal ?? 0)}
              </div>
              <div className="text-[11px] text-indigo-600 mt-0.5">
                {tx({
                  vi: 'Điểm thưởng − Điểm trừ',
                  en: 'Bonus − Deductions',
                  zh: '奖励分 − 扣除分',
                })}
              </div>
            </div>
            <div className="bg-amber-50/70 border border-amber-200 rounded-2xl p-4">
              <div className="text-[11px] font-bold uppercase text-amber-700 flex items-center gap-1">
                <Award className="w-3.5 h-3.5" />{' '}
                {tx({
                  vi: 'Dẫn đầu kỳ này',
                  en: 'Period Leader',
                  zh: '本期榜首',
                })}
              </div>
              <div className="text-base font-black text-amber-900 mt-1 truncate">
                {topStudent
                  ? topStudent.studentName
                  : tx({
                      vi: 'Chưa có dữ liệu',
                      en: 'No data yet',
                      zh: '暂无数据',
                    })}
              </div>
              <div className="text-[11px] text-amber-700 font-bold mt-0.5">
                {topStudent
                  ? `${topStudent.netPoints >= 0 ? '+' : ''}${formatPts(topStudent.netPoints)} ${tx({ vi: 'điểm', en: 'pts', zh: '分' })} (${topStudent.totalEvents} ${tx({ vi: 'lượt', en: 'entries', zh: '次' })})`
                  : tx({
                      vi: 'Chơi Minigame hoặc cộng điểm để bắt đầu',
                      en: 'Play a Minigame or award points to begin',
                      zh: '玩小游戏或加分即可开始统计',
                    })}
              </div>
            </div>
          </div>

          {/* Trend Bar Chart */}
          {summary && summary.trend.length > 0 && (
            <div className="bg-white border border-slate-200 rounded-2xl p-4 space-y-3">
              <div className="flex items-center justify-between">
                <h4 className="text-xs font-extrabold text-ink-900 flex items-center gap-1.5">
                  <BarChart3 className="w-4 h-4 text-indigo-600" />
                  {tx({
                    vi: 'Biểu đồ xu hướng tích điểm',
                    en: 'Point Trend Chart',
                    zh: '积分趋势图',
                  })}{' '}
                  (
                  {summary.granularity === 'MONTH'
                    ? tx({ vi: 'theo Tháng', en: 'by Month', zh: '按月' })
                    : tx({ vi: 'theo Ngày', en: 'by Day', zh: '按日' })}
                  )
                </h4>
                <div className="flex items-center gap-3 text-[11px] font-bold">
                  <span className="flex items-center gap-1 text-emerald-700">
                    <span className="w-2.5 h-2.5 rounded-sm bg-emerald-500 inline-block" />{' '}
                    {tx({ vi: 'Điểm thưởng', en: 'Bonus', zh: '奖励分' })}
                  </span>
                  <span className="flex items-center gap-1 text-rose-700">
                    <span className="w-2.5 h-2.5 rounded-sm bg-rose-400 inline-block" />{' '}
                    {tx({ vi: 'Điểm trừ', en: 'Deductions', zh: '扣除分' })}
                  </span>
                </div>
              </div>
              <div className="flex items-end gap-2 h-36 overflow-x-auto pb-1 pt-4">
                {summary.trend.map((b) => {
                  const rH = Math.max(b.reward > 0 ? 8 : 0, Math.round((b.reward / maxTrendVal) * 100));
                  const pH = Math.max(b.penalty > 0 ? 8 : 0, Math.round((b.penalty / maxTrendVal) * 100));
                  return (
                    <div
                      key={b.bucket}
                      className="flex flex-col items-center min-w-[44px] flex-1 max-w-[72px] h-full justify-end group"
                      title={`${formatDateLabel(b.bucket)}: +${formatPts(b.reward)} / -${formatPts(b.penalty)} (${b.count} ${tx({ vi: 'lượt', en: 'entries', zh: '次' })})`}
                    >
                      <div className="w-full flex items-end justify-center gap-1 h-24">
                        <div
                          className="w-3.5 rounded-t-md bg-emerald-500 transition-all"
                          style={{ height: `${rH}%` }}
                        />
                        {b.penalty > 0 && (
                          <div
                            className="w-3.5 rounded-t-md bg-rose-400 transition-all"
                            style={{ height: `${pH}%` }}
                          />
                        )}
                      </div>
                      <div className="text-[10px] font-bold text-ink-500 mt-1.5 truncate max-w-full">
                        {b.bucket.length === 10
                          ? b.bucket.slice(5).split('-').reverse().join('/')
                          : formatDateLabel(b.bucket)}
                      </div>
                    </div>
                  );
                })}
              </div>
            </div>
          )}

          {/* Main 2-Column Content: Leaderboard + History Ledger */}
          <div className="grid grid-cols-1 xl:grid-cols-12 gap-4">
            {/* Leaderboard Table */}
            <div className="xl:col-span-7 bg-white border border-slate-200 rounded-2xl p-4 space-y-3">
              <div className="flex flex-wrap items-center justify-between gap-2">
                <h4 className="text-sm font-extrabold text-ink-900 flex items-center gap-1.5">
                  <Trophy className="w-4 h-4 text-amber-500" />
                  {tx({
                    vi: 'Bảng xếp hạng tích lũy',
                    en: 'Cumulative Leaderboard',
                    zh: '累计积分排行榜',
                  })}{' '}
                  ({filteredStudents.length}{' '}
                  {tx({ vi: 'học sinh', en: 'students', zh: '名学生' })})
                </h4>
                <div className="relative w-full sm:w-56">
                  <Search className="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                  <input
                    type="text"
                    value={studentSearch}
                    onChange={(e) => setStudentSearch(e.target.value)}
                    placeholder={tx({
                      vi: 'Tìm tên hoặc mã HS...',
                      en: 'Search name or student ID...',
                      zh: '搜索姓名或学号...',
                    })}
                    className="w-full pl-8 pr-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500"
                  />
                </div>
              </div>

              <div className="overflow-x-auto max-h-[460px] overflow-y-auto">
                <table className="w-full text-xs">
                  <thead className="bg-slate-50 text-ink-600 sticky top-0 z-10">
                    <tr>
                      <th className="py-2 px-2 text-center font-extrabold w-12">
                        {tx({ vi: 'Hạng', en: 'Rank', zh: '排名' })}
                      </th>
                      <th className="py-2 px-2 text-left font-extrabold">
                        {tx({ vi: 'Học sinh', en: 'Student', zh: '学生' })}
                      </th>
                      <th className="py-2 px-2 text-right font-extrabold text-emerald-700">
                        {tx({ vi: 'Thưởng', en: 'Bonus', zh: '奖励' })}
                      </th>
                      <th className="py-2 px-2 text-right font-extrabold text-rose-700">
                        {tx({ vi: 'Trừ', en: 'Penalty', zh: '扣分' })}
                      </th>
                      <th className="py-2 px-2 text-right font-extrabold text-indigo-700">
                        {tx({ vi: 'Tổng', en: 'Total', zh: '总分' })}
                      </th>
                      <th className="py-2 px-2 text-right font-extrabold">
                        {tx({ vi: 'Thao tác', en: 'Actions', zh: '操作' })}
                      </th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-slate-100">
                    {filteredStudents.map((s, idx) => {
                      const isSel = selectedStudentCode === s.studentCode;
                      const medal =
                        idx === 0 && s.netPoints > 0
                          ? '🥇'
                          : idx === 1 && s.netPoints > 0
                            ? '🥈'
                            : idx === 2 && s.netPoints > 0
                              ? '🥉'
                              : `#${idx + 1}`;
                      return (
                        <tr
                          key={s.studentCode}
                          onClick={() =>
                            setSelectedStudentCode(isSel ? '' : s.studentCode)
                          }
                          className={`cursor-pointer transition ${
                            isSel ? 'bg-indigo-50/80' : 'hover:bg-slate-50'
                          }`}
                        >
                          <td className="py-2 px-2 text-center font-black">{medal}</td>
                          <td className="py-2 px-2">
                            <div className="font-bold text-ink-900">{s.studentName}</div>
                            <div className="text-[10px] text-ink-500">
                              {s.studentCode} · {s.totalEvents}{' '}
                              {tx({ vi: 'lượt', en: 'entries', zh: '次' })}
                            </div>
                          </td>
                          <td className="py-2 px-2 text-right font-bold text-emerald-700">
                            +{formatPts(s.rewardPoints)}
                          </td>
                          <td className="py-2 px-2 text-right font-bold text-rose-600">
                            {s.penaltyPoints > 0 ? `-${formatPts(s.penaltyPoints)}` : '0'}
                          </td>
                          <td className="py-2 px-2 text-right font-black text-indigo-700">
                            {s.netPoints >= 0 ? '+' : ''}
                            {formatPts(s.netPoints)}
                          </td>
                          <td
                            className="py-2 px-2 text-right"
                            onClick={(ev) => ev.stopPropagation()}
                          >
                            <div className="inline-flex items-center gap-1">
                              <button
                                type="button"
                                onClick={() => openQuickAward(s, 'REWARD')}
                                className="p-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700"
                                title={tx({
                                  vi: 'Cộng điểm trực tiếp',
                                  en: 'Award points directly',
                                  zh: '直接加分',
                                })}
                              >
                                <PlusCircle className="w-4 h-4" />
                              </button>
                              <button
                                type="button"
                                onClick={() => openQuickAward(s, 'PENALTY')}
                                className="p-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600"
                                title={tx({
                                  vi: 'Trừ điểm trực tiếp',
                                  en: 'Deduct points directly',
                                  zh: '直接扣分',
                                })}
                              >
                                <MinusCircle className="w-4 h-4" />
                              </button>
                            </div>
                          </td>
                        </tr>
                      );
                    })}
                  </tbody>
                </table>
              </div>
            </div>

            {/* Detailed History Ledger */}
            <div className="xl:col-span-5 bg-white border border-slate-200 rounded-2xl p-4 space-y-3">
              <div className="flex items-center justify-between gap-2">
                <h4 className="text-sm font-extrabold text-ink-900 flex items-center gap-1.5">
                  <History className="w-4 h-4 text-indigo-600" />
                  {tx({
                    vi: 'Lịch sử cộng/trừ',
                    en: 'Point History',
                    zh: '加/扣分记录',
                  })}{' '}
                  ({filteredEntries.length})
                </h4>
                {selectedStudentCode && (
                  <button
                    type="button"
                    onClick={() => setSelectedStudentCode('')}
                    className="text-[11px] font-bold px-2 py-1 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100"
                  >
                    {tx({ vi: 'Đang lọc:', en: 'Filtering:', zh: '筛选：' })} {selectedStudentCode} ×
                  </button>
                )}
              </div>

              {filteredEntries.length === 0 ? (
                <div className="py-12 text-center text-xs text-ink-500">
                  {tx({
                    vi: 'Chưa có lượt cộng/trừ điểm nào trong kỳ',
                    en: 'No point entries recorded in',
                    zh: '该周期暂无加/扣分记录：',
                  })}{' '}
                  <strong>{localizedPeriodLabel}</strong>.
                </div>
              ) : (
                <div className="space-y-2 max-h-[460px] overflow-y-auto pr-1">
                  {filteredEntries.map((entry) => (
                    <div
                      key={entry.id}
                      className="p-2.5 rounded-xl border border-slate-200 bg-slate-50/60 flex items-start justify-between gap-2"
                    >
                      <div className="min-w-0">
                        <div className="flex items-center gap-1.5 flex-wrap">
                          <span
                            className={`px-2 py-0.5 rounded-md text-[11px] font-black ${
                              entry.pointType === 'REWARD'
                                ? 'bg-emerald-100 text-emerald-800'
                                : 'bg-rose-100 text-rose-800'
                            }`}
                          >
                            {entry.pointType === 'REWARD' ? '+' : '-'}
                            {formatPts(entry.deltaPoints)}
                            {tx({ vi: 'đ', en: ' pts', zh: '分' })}
                          </span>
                          <span className="text-xs font-extrabold text-ink-900 truncate">
                            {entry.studentName}
                          </span>
                          <span className="text-[10px] text-ink-500 font-semibold">
                            ({entry.studentCode})
                          </span>
                        </div>
                        <div className="text-[11px] text-ink-700 font-medium mt-1">
                          {entry.reason ||
                            tx({ vi: 'Chấm điểm', en: 'Point entry', zh: '评分记录' })}
                        </div>
                        <div className="text-[10px] text-ink-500 mt-0.5">
                          📅 {formatDateLabel(entry.occurredDate)} ·{' '}
                          {entry.sourceTitle ||
                            (entry.sourceType === 'MANUAL'
                              ? tx({
                                  vi: 'Sổ Điểm Lớp',
                                  en: 'Class Point Ledger',
                                  zh: '班级积分册',
                                })
                              : 'Minigame')}
                        </div>
                      </div>
                      <button
                        type="button"
                        onClick={() => void handleDeleteLedgerEntry(entry.id)}
                        className="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 shrink-0"
                        title={tx({
                          vi: 'Hoàn tác / Xóa dòng điểm này',
                          en: 'Undo / Delete this point entry',
                          zh: '撤销 / 删除此条记录',
                        })}
                      >
                        <Trash2 className="w-3.5 h-3.5" />
                      </button>
                    </div>
                  ))}
                </div>
              )}
            </div>
          </div>
        </>
      )}

      {/* Modal: Create / Edit Fixed Class */}
      {classModalOpen && (
        <div className="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
          <form
            onSubmit={handleSaveClass}
            className="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-xl p-6 space-y-4 max-h-[90vh] overflow-y-auto"
          >
            <div className="flex items-center justify-between">
              <h3 className="text-base font-black text-ink-900">
                {editingClassId
                  ? tx({
                      vi: '✏️ Chỉnh sửa Lớp cố định',
                      en: '✏️ Edit Fixed Class',
                      zh: '✏️ 编辑固定班级',
                    })
                  : tx({
                      vi: '➕ Tạo Lớp cố định mới',
                      en: '➕ Create New Fixed Class',
                      zh: '➕ 新建固定班级',
                    })}
              </h3>
              <button
                type="button"
                onClick={() => setClassModalOpen(false)}
                className="p-1.5 rounded-xl hover:bg-slate-100 text-slate-500"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div className="sm:col-span-2">
                <label className="block text-xs font-bold text-ink-700 mb-1">
                  {tx({
                    vi: 'Tên lớp cố định *',
                    en: 'Fixed Class Name *',
                    zh: '固定班级名称 *',
                  })}
                </label>
                <input
                  type="text"
                  required
                  value={formTitle}
                  onChange={(e) => setFormTitle(e.target.value)}
                  placeholder={tx({
                    vi: 'VD: Lớp 3A1 - Cô Lan hoặc Kinh tế Vi mô - Nhóm 02',
                    en: 'e.g., Class 3A1 - Ms. Lan or Microeconomics - Group 02',
                    zh: '例如：3A1班 - 兰老师 或 微观经济学 - 第02组',
                  })}
                  className="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500"
                />
              </div>
              <div>
                <label className="block text-xs font-bold text-ink-700 mb-1">
                  {tx({
                    vi: 'Mã lớp (ngắn)',
                    en: 'Class Code (short)',
                    zh: '班级代码（简称）',
                  })}
                </label>
                <input
                  type="text"
                  value={formClassCode}
                  onChange={(e) => setFormClassCode(e.target.value)}
                  placeholder={tx({ vi: 'VD: 3A1', en: 'e.g., 3A1', zh: '例如：3A1' })}
                  className="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500"
                />
              </div>
              <div>
                <label className="block text-xs font-bold text-ink-700 mb-1">
                  {tx({
                    vi: 'Học kỳ / Năm học',
                    en: 'Semester / Academic Year',
                    zh: '学期 / 学年',
                  })}
                </label>
                <input
                  type="text"
                  value={formSemester}
                  onChange={(e) => setFormSemester(e.target.value)}
                  placeholder={tx({
                    vi: 'VD: Năm học 2026-2027',
                    en: 'e.g., Academic Year 2026-2027',
                    zh: '例如：2026-2027学年',
                  })}
                  className="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500"
                />
              </div>
            </div>

            <div className="space-y-2">
              <div className="flex items-center justify-between gap-2">
                <label className="text-xs font-bold text-ink-700">
                  {tx({
                    vi: `Danh sách học sinh (${parsedFormRoster.length} em) *`,
                    en: `Student Roster (${parsedFormRoster.length} students) *`,
                    zh: `学生名单（${parsedFormRoster.length} 名）*`,
                  })}
                </label>
                <div>
                  <input
                    ref={excelInputRef}
                    type="file"
                    accept=".xlsx,.xls,.csv"
                    onChange={handleImportExcelToForm}
                    className="hidden"
                  />
                  <button
                    type="button"
                    onClick={() => excelInputRef.current?.click()}
                    className="px-2.5 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-[11px] font-bold inline-flex items-center gap-1"
                  >
                    <Upload className="w-3 h-3" />{' '}
                    {tx({
                      vi: 'Tải từ Excel / CSV',
                      en: 'Import Excel / CSV',
                      zh: '从 Excel / CSV 导入',
                    })}
                  </button>
                </div>
              </div>
              <textarea
                rows={8}
                value={formRosterText}
                onChange={(e) => setFormRosterText(e.target.value)}
                placeholder={tx({
                  vi: 'Dán mỗi dòng 1 học sinh (không cần MSSV cũng được — hệ thống tự cấp mã HS01, HS02... để phân biệt em trùng tên):\nNguyễn Minh Anh\nTrần Hoàng Bảo\nLê Thảo Chi',
                  en: 'Paste 1 student per line (student ID optional — the system auto-assigns HS01, HS02... to distinguish same names):\nAlice Nguyen\nBrian Tran\nChloe Le',
                  zh: '每行粘贴 1 名学生（无需学号——系统会自动分配 HS01、HS02... 以区分重名）：\n张明英\n陈黄宝\n黎草芝',
                })}
                className="w-full p-3 rounded-xl border border-slate-200 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500"
              />
              <p className="text-[11px] text-ink-500">
                {tx({
                  vi: 'Mẹo: Khi sửa danh sách giữa năm học, giữ nguyên mã (VD ',
                  en: 'Tip: When editing the roster mid-year, keep existing codes (e.g., ',
                  zh: '提示：学年中修改名单时，请保留原有编号（如 ',
                })}
                <code>HS01 - ...</code>
                {tx({
                  vi: ') để bảo toàn toàn bộ điểm đã tích lũy.',
                  en: ') to preserve all accumulated points.',
                  zh: '）以保留所有累计积分。',
                })}
              </p>
            </div>

            <div className="flex justify-end gap-2 pt-2">
              <button
                type="button"
                onClick={() => setClassModalOpen(false)}
                className="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-ink-700 text-xs font-bold"
              >
                {tx({ vi: 'Hủy', en: 'Cancel', zh: '取消' })}
              </button>
              <button
                type="submit"
                disabled={savingClass}
                className="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white text-xs font-extrabold"
              >
                {savingClass
                  ? tx({ vi: 'Đang lưu...', en: 'Saving...', zh: '保存中...' })
                  : editingClassId
                    ? tx({ vi: 'Lưu thay đổi', en: 'Save changes', zh: '保存修改' })
                    : tx({ vi: 'Tạo lớp cố định', en: 'Create fixed class', zh: '创建固定班级' })}
              </button>
            </div>
          </form>
        </div>
      )}

      {/* Modal: Quick Manual Point Award / Deduct */}
      {quickTarget && (
        <div className="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
          <form
            onSubmit={handleSubmitQuickPoint}
            className="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-md p-6 space-y-4"
          >
            <div className="flex items-center justify-between">
              <div>
                <h3 className="text-base font-black text-ink-900">
                  {quickType === 'REWARD'
                    ? tx({
                        vi: '🌸 Cộng điểm trực tiếp',
                        en: '🌸 Award Points Directly',
                        zh: '🌸 直接加分',
                      })
                    : tx({
                        vi: '⚡ Trừ điểm trực tiếp',
                        en: '⚡ Deduct Points Directly',
                        zh: '⚡ 直接扣分',
                      })}
                </h3>
                <p className="text-xs text-ink-500 font-semibold mt-0.5">
                  {quickTarget.studentName} ({quickTarget.studentCode})
                </p>
              </div>
              <button
                type="button"
                onClick={() => setQuickTarget(null)}
                className="p-1.5 rounded-xl hover:bg-slate-100 text-slate-500"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            <div className="grid grid-cols-2 gap-2 bg-slate-100 p-1 rounded-xl text-xs font-extrabold">
              <button
                type="button"
                onClick={() => setQuickType('REWARD')}
                className={`py-1.5 rounded-lg ${
                  quickType === 'REWARD' ? 'bg-emerald-600 text-white' : 'text-ink-600'
                }`}
              >
                {tx({
                  vi: '🌸 Điểm thưởng (+)',
                  en: '🌸 Bonus (+)',
                  zh: '🌸 奖励分 (+)',
                })}
              </button>
              <button
                type="button"
                onClick={() => setQuickType('PENALTY')}
                className={`py-1.5 rounded-lg ${
                  quickType === 'PENALTY' ? 'bg-rose-600 text-white' : 'text-ink-600'
                }`}
              >
                {tx({
                  vi: '⚡ Điểm trừ (-)',
                  en: '⚡ Penalty (-)',
                  zh: '⚡ 扣分 (-)',
                })}
              </button>
            </div>

            {/* Quick criterion presets */}
            <div className="flex flex-wrap gap-1.5">
              {criteriaList
                .filter((c) => c.type === quickType)
                .slice(0, 6)
                .map((c) => (
                  <button
                    key={c.id}
                    type="button"
                    onClick={() => {
                      setQuickPoints(String(c.points));
                      setQuickReason(c.label);
                    }}
                    className="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-indigo-50 text-[11px] font-bold text-ink-700"
                  >
                    {c.icon} {quickType === 'REWARD' ? '+' : '-'}
                    {c.points} · {c.label}
                  </button>
                ))}
            </div>

            <div className="grid grid-cols-2 gap-3">
              <div>
                <label className="block text-xs font-bold text-ink-700 mb-1">
                  {tx({ vi: 'Số điểm *', en: 'Points *', zh: '分值 *' })}
                </label>
                <input
                  type="number"
                  step="0.5"
                  min="0.5"
                  max="100"
                  required
                  value={quickPoints}
                  onChange={(e) => setQuickPoints(e.target.value)}
                  className="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm font-black"
                />
              </div>
              <div>
                <label className="block text-xs font-bold text-ink-700 mb-1">
                  {tx({ vi: 'Ngày ghi nhận', en: 'Date', zh: '记录日期' })}
                </label>
                <input
                  type="date"
                  value={quickDate}
                  onChange={(e) => setQuickDate(e.target.value)}
                  className="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold"
                />
              </div>
            </div>

            <div>
              <label className="block text-xs font-bold text-ink-700 mb-1">
                {tx({ vi: 'Lý do / Ghi chú', en: 'Reason / Note', zh: '原因 / 备注' })}
              </label>
              <input
                type="text"
                value={quickReason}
                onChange={(e) => setQuickReason(e.target.value)}
                placeholder={tx({
                  vi: 'VD: Phát biểu xây dựng bài...',
                  en: 'e.g., Constructive class participation...',
                  zh: '例如：积极回答问题...',
                })}
                className="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold"
              />
            </div>

            <div className="flex justify-end gap-2 pt-1">
              <button
                type="button"
                onClick={() => setQuickTarget(null)}
                className="px-4 py-2 rounded-xl bg-slate-100 text-ink-700 text-xs font-bold"
              >
                {tx({ vi: 'Hủy', en: 'Cancel', zh: '取消' })}
              </button>
              <button
                type="submit"
                disabled={savingQuickPoint}
                className={`px-5 py-2 rounded-xl text-white text-xs font-extrabold disabled:opacity-50 ${
                  quickType === 'REWARD'
                    ? 'bg-emerald-600 hover:bg-emerald-700'
                    : 'bg-rose-600 hover:bg-rose-700'
                }`}
              >
                {savingQuickPoint
                  ? tx({ vi: 'Đang lưu...', en: 'Saving...', zh: '保存中...' })
                  : tx({ vi: 'Xác nhận lưu', en: 'Confirm & Save', zh: '确认保存' })}
              </button>
            </div>
          </form>
        </div>
      )}
    </div>
  );
};
