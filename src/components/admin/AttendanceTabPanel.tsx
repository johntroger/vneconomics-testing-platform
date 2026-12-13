import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import QRCode from 'qrcode';
import {
  AlertTriangle,
  Calendar,
  CheckCircle2,
  Clock,
  Copy,
  Download,
  Eye,
  EyeOff,
  FileSpreadsheet,
  KeyRound,
  Lock,
  MapPin,
  Plus,
  QrCode,
  RefreshCw,
  Save,
  Search,
  Smartphone,
  Trash2,
  Unlock,
  Upload,
  Users,
  X,
} from 'lucide-react';
import {
  createAttendanceSession,
  deleteAttendanceClass,
  deleteAttendanceSession,
  fetchAttendanceClasses,
  fetchAttendanceMatrix,
  fetchAttendanceSessionDetail,
  fetchAttendanceSessions,
  saveAttendanceClass,
  saveAttendanceRecordsBulk,
  toggleAttendanceSessionStatus,
} from '../../services/attendanceApi';
import type {
  AttendanceClass,
  AttendanceRecord,
  AttendanceRosterStudent,
  AttendanceSession,
  AttendanceStatus,
} from '../../types/attendance';
import {
  downloadAttendanceTemplateXlsx,
  exportAttendanceMatrixXlsx,
  exportAttendanceSessionXlsx,
  parseAttendanceRosterFile,
} from '../../utils/attendanceXlsx';
import { PaginationBar, paginateSlice } from '../common/PaginationBar';
import { InfoHint } from '../common/InfoHint';
import { ModalTourButton } from '../common/ModalTourButton';
import {
  ATTEND_CLASS_MODAL_STEPS,
  ATTEND_SESSION_MODAL_STEPS,
  MODAL_TOUR_IDS,
} from '../../data/modalGuidedTours';
import { useTranslation } from '../../i18n';

interface AttendanceTabPanelProps {
  defaultInstructorName?: string;
  onToast: (msg: string) => void;
}

const STATUS_BADGE: Record<
  AttendanceStatus,
  { label: { vi: string; en: string; zh: string }; cls: string }
> = {
  PRESENT: {
    label: { vi: 'Có mặt', en: 'Present', zh: '出勤' },
    cls: 'bg-emerald-100 text-emerald-800 border-emerald-200',
  },
  LATE: {
    label: { vi: 'Đi muộn', en: 'Late', zh: '迟到' },
    cls: 'bg-amber-100 text-amber-800 border-amber-200',
  },
  ABSENT_EXCUSED: {
    label: { vi: 'Vắng có phép', en: 'Excused', zh: '请假' },
    cls: 'bg-sky-100 text-sky-800 border-sky-200',
  },
  ABSENT_UNEXCUSED: {
    label: { vi: 'Vắng không phép', en: 'Unexcused', zh: '旷课' },
    cls: 'bg-rose-100 text-rose-800 border-rose-200',
  },
};

function randomPasscode4(): string {
  return String(Math.floor(1000 + Math.random() * 9000));
}

export const AttendanceTabPanel: React.FC<AttendanceTabPanelProps> = ({
  defaultInstructorName = '',
  onToast,
}) => {
  const { tx, intlLocale } = useTranslation();
  const [classes, setClasses] = useState<AttendanceClass[]>([]);
  const [selectedClassId, setSelectedClassId] = useState<string>('');
  const [sessions, setSessions] = useState<AttendanceSession[]>([]);
  const [selectedSessionId, setSelectedSessionId] = useState<string>('');
  const [activeSession, setActiveSession] = useState<AttendanceSession | null>(null);
  const [records, setRecords] = useState<AttendanceRecord[]>([]);
  const [loading, setLoading] = useState(false);

  // Class modal state
  const [classModalOpen, setClassModalOpen] = useState(false);
  const [editingClassId, setEditingClassId] = useState<string>('');
  const [clsTitle, setClsTitle] = useState('');
  const [clsCode, setClsCode] = useState('');
  const [clsSemester, setClsSemester] = useState(() =>
    tx({
      vi: 'HK 1 NH 2026-2027',
      en: 'Sem 1 AY 2026-2027',
      zh: '2026-2027学年 第1学期',
    }),
  );
  const [clsCredits, setClsCredits] = useState(3);
  const [clsInstructor, setClsInstructor] = useState(defaultInstructorName);
  const [clsRoster, setClsRoster] = useState<AttendanceRosterStudent[]>([]);
  const [clsParseNotice, setClsParseNotice] = useState('');
  const rosterInputRef = useRef<HTMLInputElement | null>(null);

  // Session modal state
  const [sessionModalOpen, setSessionModalOpen] = useState(false);
  const [sesTitle, setSesTitle] = useState('');
  const [sesDate, setSesDate] = useState(() => new Date().toISOString().slice(0, 10));
  const [sesPeriods, setSesPeriods] = useState(3);
  const [sesPasscode, setSesPasscode] = useState(() => randomPasscode4());
  const [sesRotateSec, setSesRotateSec] = useState(30);
  const [sesRequireRoster, setSesRequireRoster] = useState(true);
  const [sesRequireGps, setSesRequireGps] = useState(true);
  const [sesBlockDup, setSesBlockDup] = useState(true);
  const [sesMaxDist, setSesMaxDist] = useState(200);
  const [sesLateMin, setSesLateMin] = useState(15);
  const [sesInstLat, setSesInstLat] = useState<number | null>(null);
  const [sesInstLng, setSesInstLng] = useState<number | null>(null);

  // Projector QR modal state
  const [projectorOpen, setProjectorOpen] = useState(false);
  const [showPassOnProjector, setShowPassOnProjector] = useState(true);
  const [qrDataUrl, setQrDataUrl] = useState('');
  const [copiedLink, setCopiedLink] = useState(false);

  // Table filter & edits
  const [search, setSearch] = useState('');
  const [filterStatus, setFilterStatus] = useState<
    'ALL' | AttendanceStatus | 'ALERTS'
  >('ALL');
  const [page, setPage] = useState(1);
  const [pageSize, setPageSize] = useState(20);
  const [draftEdits, setDraftEdits] = useState<
    Record<string, { attendanceStatus: AttendanceStatus; note: string }>
  >({});
  const [savingBulk, setSavingBulk] = useState(false);

  const selectedClass = useMemo(
    () => classes.find((c) => c.id === selectedClassId) ?? null,
    [classes, selectedClassId],
  );

  const loadClasses = useCallback(async () => {
    setLoading(true);
    const res = await fetchAttendanceClasses();
    setLoading(false);
    if (res.ok) {
      setClasses(res.classes);
      if (res.classes.length > 0 && !res.classes.some((c) => c.id === selectedClassId)) {
        setSelectedClassId(res.classes[0].id);
      }
    }
  }, [selectedClassId]);

  const loadSessions = useCallback(async (classId: string) => {
    if (!classId) {
      setSessions([]);
      return;
    }
    const res = await fetchAttendanceSessions(classId);
    if (res.ok) {
      setSessions(res.sessions);
      if (res.sessions.length > 0) {
        setSelectedSessionId((prev) =>
          res.sessions.some((s) => s.id === prev) ? prev : res.sessions[0].id,
        );
      } else {
        setSelectedSessionId('');
        setActiveSession(null);
        setRecords([]);
      }
    }
  }, []);

  const loadSessionDetail = useCallback(async (sessionId: string) => {
    if (!sessionId) return;
    const res = await fetchAttendanceSessionDetail(sessionId);
    if (res.ok && res.session) {
      setActiveSession(res.session);
      setRecords(res.records);
    }
  }, []);

  useEffect(() => {
    void loadClasses();
  }, [loadClasses]);

  useEffect(() => {
    if (selectedClassId) {
      void loadSessions(selectedClassId);
    }
  }, [selectedClassId, loadSessions]);

  useEffect(() => {
    if (selectedSessionId) {
      setDraftEdits({});
      void loadSessionDetail(selectedSessionId);
    }
  }, [selectedSessionId, loadSessionDetail]);

  // Poll session detail while projector is open or session is OPEN
  useEffect(() => {
    if (!selectedSessionId || (!projectorOpen && activeSession?.status !== 'OPEN')) {
      return;
    }
    let inFlight = false;
    const tick = async () => {
      if (inFlight || (typeof document !== 'undefined' && document.hidden)) return;
      inFlight = true;
      try {
        await loadSessionDetail(selectedSessionId);
      } finally {
        inFlight = false;
      }
    };
    const id = window.setInterval(() => {
      void tick();
    }, projectorOpen ? 2500 : 6000);
    const onVisibility = () => {
      if (typeof document !== 'undefined' && !document.hidden) {
        void tick();
      }
    };
    document.addEventListener('visibilitychange', onVisibility);
    return () => {
      window.clearInterval(id);
      document.removeEventListener('visibilitychange', onVisibility);
    };
  }, [selectedSessionId, projectorOpen, activeSession?.status, loadSessionDetail]);

  const checkInUrl = useMemo(() => {
    if (!activeSession) return '';
    const base = `${window.location.origin}/attend/${activeSession.checkinPin}`;
    return activeSession.qrToken ? `${base}?t=${encodeURIComponent(activeSession.qrToken)}` : base;
  }, [activeSession]);

  useEffect(() => {
    if (!projectorOpen || !checkInUrl) return;
    let cancelled = false;
    QRCode.toDataURL(checkInUrl, {
      width: 320,
      margin: 2,
      color: { dark: '#0f172a', light: '#ffffff' },
    })
      .then((url) => {
        if (!cancelled) setQrDataUrl(url);
      })
      .catch(() => {});
    return () => {
      cancelled = true;
    };
  }, [projectorOpen, checkInUrl]);

  const openCreateClassModal = () => {
    setEditingClassId('');
    setClsTitle('');
    setClsCode('');
    setClsSemester(
      tx({
        vi: 'HK 1 NH 2026-2027',
        en: 'Sem 1 AY 2026-2027',
        zh: '2026-2027学年 第1学期',
      }),
    );
    setClsCredits(3);
    setClsInstructor(defaultInstructorName);
    setClsRoster([]);
    setClsParseNotice('');
    setClassModalOpen(true);
  };

  const openEditClassModal = (cls: AttendanceClass) => {
    setEditingClassId(cls.id);
    setClsTitle(cls.title);
    setClsCode(cls.classCode);
    setClsSemester(cls.semester);
    setClsCredits(cls.credits);
    setClsInstructor(cls.instructorName);
    setClsRoster(cls.rosterEntries);
    setClsParseNotice(
      tx({
        vi: `Đang có ${cls.rosterEntries.length} sinh viên trong lớp.`,
        en: `Currently ${cls.rosterEntries.length} students in this class.`,
        zh: `当前班级共有 ${cls.rosterEntries.length} 名学生。`,
      }),
    );
    setClassModalOpen(true);
  };

  const handleUploadClassExcel = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    e.target.value = '';
    if (!file) return;
    const res = await parseAttendanceRosterFile(file);
    if (res.entries.length === 0) {
      setClsParseNotice(
        res.errors[0] ||
          tx({
            vi: 'Không đọc được danh sách sinh viên từ file.',
            en: 'Could not read the student roster from the file.',
            zh: '无法从文件中读取学生名单。',
          }),
      );
      return;
    }
    setClsRoster(res.entries);
    if (res.metadata.title && !clsTitle.trim()) setClsTitle(res.metadata.title);
    if (res.metadata.classCode && !clsCode.trim()) setClsCode(res.metadata.classCode);
    if (res.metadata.semester) setClsSemester(res.metadata.semester);
    if (res.metadata.credits) setClsCredits(res.metadata.credits);
    if (res.metadata.instructorName && !clsInstructor.trim()) {
      setClsInstructor(res.metadata.instructorName);
    }
    setClsParseNotice(
      res.errors.length > 0
        ? tx({
            vi: `Đã đọc ${res.entries.length} sinh viên (bỏ qua ${res.errors.length} dòng lỗi).`,
            en: `Loaded ${res.entries.length} students (skipped ${res.errors.length} invalid rows).`,
            zh: `已读取 ${res.entries.length} 名学生（跳过 ${res.errors.length} 行错误）。`,
          })
        : tx({
            vi: `Đã đọc thành công ${res.entries.length} sinh viên từ file Excel.`,
            en: `Successfully loaded ${res.entries.length} students from the Excel file.`,
            zh: `已成功从 Excel 文件读取 ${res.entries.length} 名学生。`,
          }),
    );
  };

  const handleSaveClass = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!clsTitle.trim()) {
      onToast(
        tx({
          vi: 'Vui lòng nhập Tên lớp học phần.',
          en: 'Please enter the course class name.',
          zh: '请输入课程班级名称。',
        }),
      );
      return;
    }
    const res = await saveAttendanceClass({
      id: editingClassId || undefined,
      title: clsTitle.trim(),
      classCode: clsCode.trim(),
      semester: clsSemester.trim(),
      credits: clsCredits,
      instructorName: clsInstructor.trim(),
      rosterEntries: clsRoster,
    });
    if (!res.ok || !res.classItem) {
      onToast(
        res.error ??
          tx({
            vi: 'Không thể lưu lớp điểm danh.',
            en: 'Could not save attendance class.',
            zh: '无法保存考勤班级。',
          }),
      );
      return;
    }
    setClassModalOpen(false);
    await loadClasses();
    setSelectedClassId(res.classItem.id);
    onToast(
      tx({
        vi: `Đã lưu lớp "${res.classItem.title}" (${res.classItem.rosterEntries.length} SV).`,
        en: `Saved class "${res.classItem.title}" (${res.classItem.rosterEntries.length} students).`,
        zh: `已保存班级“${res.classItem.title}”（${res.classItem.rosterEntries.length} 名学生）。`,
      }),
    );
  };

  const handleDeleteClass = async () => {
    if (!selectedClass) return;
    if (
      !window.confirm(
        tx({
          vi: `Xóa lớp "${selectedClass.title}" và toàn bộ các buổi điểm danh?`,
          en: `Delete class "${selectedClass.title}" and all its attendance sessions?`,
          zh: `确认删除班级“${selectedClass.title}”及其所有考勤场次吗？`,
        }),
      )
    )
      return;
    const res = await deleteAttendanceClass(selectedClass.id);
    if (res.ok) {
      onToast(
        tx({
          vi: 'Đã xóa lớp điểm danh.',
          en: 'Attendance class deleted.',
          zh: '已删除考勤班级。',
        }),
      );
      setSelectedClassId('');
      setSessions([]);
      setActiveSession(null);
      setRecords([]);
      await loadClasses();
    }
  };

  const openCreateSessionModal = () => {
    if (!selectedClass) return;
    const nextNum = sessions.length + 1;
    const todayStr = new Date().toLocaleDateString(intlLocale);
    setSesTitle(
      tx({
        vi: `Buổi ${nextNum} - ${todayStr}`,
        en: `Session ${nextNum} - ${todayStr}`,
        zh: `第 ${nextNum} 次课 - ${todayStr}`,
      }),
    );
    setSesDate(new Date().toISOString().slice(0, 10));
    setSesPeriods(3);
    setSesPasscode(randomPasscode4());
    setSesRotateSec(30);
    setSesRequireRoster(selectedClass.rosterEntries.length > 0);
    setSesRequireGps(true);
    setSesBlockDup(true);
    setSesMaxDist(200);
    setSesLateMin(15);
    setSesInstLat(null);
    setSesInstLng(null);
    setSessionModalOpen(true);
  };

  const handlePinInstructorGps = () => {
    if (!navigator.geolocation) {
      onToast(
        tx({
          vi: 'Trình duyệt không hỗ trợ GPS.',
          en: 'Your browser does not support GPS.',
          zh: '当前浏览器不支持 GPS 定位。',
        }),
      );
      return;
    }
    navigator.geolocation.getCurrentPosition(
      (pos) => {
        setSesInstLat(pos.coords.latitude);
        setSesInstLng(pos.coords.longitude);
        onToast(
          tx({
            vi: 'Đã khóa tọa độ GPS phòng học hiện tại.',
            en: 'Locked current classroom GPS coordinates.',
            zh: '已锁定当前教室 GPS 坐标。',
          }),
        );
      },
      () =>
        onToast(
          tx({
            vi: 'Không lấy được GPS máy tính — hệ thống sẽ dùng tâm Trung vị lớp tự động.',
            en: 'Could not get computer GPS — the system will automatically use the class median location.',
            zh: '无法获取电脑 GPS —— 系统将自动使用班级中位数位置中心。',
          }),
        ),
      { enableHighAccuracy: true, timeout: 8000 },
    );
  };

  const handleCreateSession = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!selectedClass) return;
    const res = await createAttendanceSession({
      classId: selectedClass.id,
      title:
        sesTitle.trim() ||
        tx({
          vi: `Buổi ${sessions.length + 1}`,
          en: `Session ${sessions.length + 1}`,
          zh: `第 ${sessions.length + 1} 次课`,
        }),
      sessionDate: sesDate,
      periodsCount: sesPeriods,
      sessionPasscode: sesPasscode.trim(),
      rotateQrSeconds: sesRotateSec,
      requireRosterMatch: sesRequireRoster,
      requireGps: sesRequireGps,
      blockDuplicateDevice: sesBlockDup,
      instructorLat: sesInstLat,
      instructorLng: sesInstLng,
      maxDistanceMeters: sesMaxDist,
      lateAfterMinutes: sesLateMin,
    });
    if (!res.ok || !res.session) {
      onToast(
        res.error ??
          tx({
            vi: 'Không thể tạo buổi điểm danh.',
            en: 'Could not create attendance session.',
            zh: '无法创建考勤场次。',
          }),
      );
      return;
    }
    setSessionModalOpen(false);
    await loadSessions(selectedClass.id);
    setSelectedSessionId(res.session.id);
    setProjectorOpen(true);
    onToast(
      tx({
        vi: `Đã mở buổi điểm danh (PIN: ${res.session.checkinPin}).`,
        en: `Opened attendance session (PIN: ${res.session.checkinPin}).`,
        zh: `已开启考勤场次（PIN：${res.session.checkinPin}）。`,
      }),
    );
  };

  const getEffectiveStatus = (r: AttendanceRecord): AttendanceStatus =>
    draftEdits[r.id]?.attendanceStatus ?? r.attendanceStatus;
  const getEffectiveNote = (r: AttendanceRecord): string =>
    draftEdits[r.id]?.note ?? r.note;

  const updateRowDraft = (
    rec: AttendanceRecord,
    patch: Partial<{ attendanceStatus: AttendanceStatus; note: string }>,
  ) => {
    setDraftEdits((prev) => ({
      ...prev,
      [rec.id]: {
        attendanceStatus: patch.attendanceStatus ?? prev[rec.id]?.attendanceStatus ?? rec.attendanceStatus,
        note: patch.note ?? prev[rec.id]?.note ?? rec.note,
      },
    }));
  };

  const dirtyCount = Object.keys(draftEdits).length;

  const handleSaveBulk = async () => {
    if (!activeSession || dirtyCount === 0) return;
    setSavingBulk(true);
    const updates = Object.entries(draftEdits).map(([id, v]) => ({
      id,
      attendanceStatus: v.attendanceStatus,
      note: v.note,
    }));
    const res = await saveAttendanceRecordsBulk(activeSession.id, updates);
    setSavingBulk(false);
    if (!res.ok) {
      onToast(
        res.error ??
          tx({
            vi: 'Lưu bảng điểm danh thất bại.',
            en: 'Failed to save attendance records.',
            zh: '保存考勤表失败。',
          }),
      );
      return;
    }
    if (res.records) setRecords(res.records);
    if (res.stats) {
      setActiveSession((prev) => (prev ? { ...prev, stats: res.stats } : prev));
    }
    setDraftEdits({});
    onToast(
      tx({
        vi: `Đã lưu ${updates.length} thay đổi điểm danh.`,
        en: `Saved ${updates.length} attendance changes.`,
        zh: `已保存 ${updates.length} 条考勤修改。`,
      }),
    );
  };

  const handleMarkUnscannedUnexcused = () => {
    const next: Record<string, { attendanceStatus: AttendanceStatus; note: string }> = { ...draftEdits };
    let count = 0;
    for (const r of records) {
      if (r.checkInSource !== 'QR_SCAN' && getEffectiveStatus(r) !== 'ABSENT_EXCUSED') {
        next[r.id] = { attendanceStatus: 'ABSENT_UNEXCUSED', note: getEffectiveNote(r) };
        count += 1;
      }
    }
    setDraftEdits(next);
    onToast(
      tx({
        vi: `Đã chuyển ${count} sinh viên chưa quét sang Vắng không phép (bấm Lưu để ghi nhận).`,
        en: `Marked ${count} unscanned students as Unexcused Absent (click Save to apply).`,
        zh: `已将 ${count} 名未扫码学生设为旷课（请点击保存以确认）。`,
      }),
    );
  };

  const handleExportMatrix = async () => {
    if (!selectedClass) return;
    const res = await fetchAttendanceMatrix(selectedClass.id);
    if (!res.ok || !res.matrix) {
      onToast(
        res.error ??
          tx({
            vi: 'Không lấy được dữ liệu tổng hợp.',
            en: 'Could not load attendance summary.',
            zh: '无法获取汇总数据。',
          }),
      );
      return;
    }
    exportAttendanceMatrixXlsx(res.matrix);
    onToast(
      tx({
        vi: 'Đã xuất file Excel tổng hợp chuyên cần toàn khóa.',
        en: 'Exported full-course attendance summary Excel file.',
        zh: '已导出全课程考勤汇总 Excel 文件。',
      }),
    );
  };

  const filteredRecords = useMemo(() => {
    const q = search.trim().toLowerCase();
    return records.filter((r) => {
      const st = getEffectiveStatus(r);
      if (filterStatus === 'ALERTS') {
        if (!r.deviceFlag && !r.locationFlag) return false;
      } else if (filterStatus !== 'ALL' && st !== filterStatus) {
        return false;
      }
      if (!q) return true;
      return (
        r.studentCode.toLowerCase().includes(q) ||
        r.studentName.toLowerCase().includes(q) ||
        r.className.toLowerCase().includes(q)
      );
    });
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [records, filterStatus, search, draftEdits]);

  const pagedRecords = useMemo(
    () => paginateSlice(filteredRecords, page, pageSize),
    [filteredRecords, page, pageSize],
  );

  const liveStats = useMemo(() => {
    let present = 0;
    let late = 0;
    let excused = 0;
    let unexcused = 0;
    let alerts = 0;
    for (const r of records) {
      const st = getEffectiveStatus(r);
      if (st === 'PRESENT') present += 1;
      else if (st === 'LATE') late += 1;
      else if (st === 'ABSENT_EXCUSED') excused += 1;
      else unexcused += 1;
      if (r.deviceFlag || r.locationFlag) alerts += 1;
    }
    return { total: records.length, present, late, excused, unexcused, alerts };
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [records, draftEdits]);

  return (
    <div className="space-y-5">
      {/* Top Card: Class selector & Create Class */}
      <div className="bg-white rounded-2xl border border-slate-200 shadow-card p-5 space-y-4">
        <div className="flex flex-wrap items-center justify-between gap-3">
          <div>
            <h2 className="text-base font-extrabold text-ink-900 flex items-center gap-2">
              <QrCode className="w-5 h-5 text-emerald-600" />
              {tx({
                vi: 'Điểm danh Lớp học bằng QR Code (Thiết bị + GPS + Excel)',
                en: 'QR Code Class Attendance (Device + GPS + Excel)',
                zh: '二维码课堂考勤（设备 + GPS + Excel）',
              })}
              <InfoHint
                title={tx({
                  vi: 'Quy trình Điểm danh QR 3 bước',
                  en: '3-Step QR Attendance Workflow',
                  zh: '三步二维码考勤流程',
                })}
                text={tx({
                  vi: '• Bước 1: Tạo Lớp & nhập danh sách sinh viên từ file Excel của trường (làm 1 lần đầu kỳ).\n• Bước 2: Mỗi buổi học bấm "+ Tạo Buổi Điểm Danh" để chiếu mã QR động + Passcode 4 số lên máy chiếu.\n• Bước 3: Hậu kiểm vắng có phép / không phép, lưu thay đổi và xuất file Excel chuẩn.',
                  en: '• Step 1: Create a Class & import the student roster from your school Excel file (once at term start).\n• Step 2: For each session, click "+ Create Session" to project the dynamic QR code + 4-digit passcode.\n• Step 3: Post-check excused / unexcused absences, save changes, and export the standard Excel file.',
                  zh: '• 第 1 步：创建班级并从学校 Excel 文件导入学生名单（学期初操作一次即可）。\n• 第 2 步：每次课点击“+ 创建考勤场次”，将动态二维码和 4 位口令投屏展示。\n• 第 3 步：核查请假/旷课状态、保存修改并导出标准 Excel 文件。',
                })}
              />
            </h2>
            <p className="text-xs text-ink-500 mt-0.5">
              {tx({
                vi: 'Nhập danh sách sinh viên 1 lần từ Excel, tạo buổi điểm danh chiếu QR, hậu kiểm vắng có phép / không phép và xuất Excel chuẩn mẫu.',
                en: 'Import your student roster once from Excel, project QR attendance sessions, post-check excused/unexcused absences, and export formatted Excel sheets.',
                zh: '从 Excel 一次导入学生名单，投屏二维码开展考勤，核查请假/旷课并导出标准 Excel 报表。',
              })}
            </p>
          </div>
          <div className="flex flex-wrap items-center gap-2">
            <button
              type="button"
              data-tour="attend-btn-create-class"
              onClick={openCreateClassModal}
              className="px-3.5 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold flex items-center gap-1.5"
            >
              <Plus className="w-4 h-4" />
              {tx({
                vi: 'Tạo Lớp / Nhập Excel SV',
                en: 'Create Class / Import Excel',
                zh: '创建班级 / 导入学生 Excel',
              })}
            </button>
          </div>
        </div>

        {loading && classes.length === 0 ? (
          <p className="text-xs text-ink-500">
            {tx({
              vi: 'Đang tải danh sách lớp điểm danh...',
              en: 'Loading attendance classes...',
              zh: '正在加载考勤班级列表...',
            })}
          </p>
        ) : classes.length === 0 ? (
          <div className="p-6 rounded-2xl bg-slate-50 border border-dashed border-slate-200 text-center space-y-2">
            <p className="text-sm font-bold text-ink-700">
              {tx({
                vi: 'Chưa có lớp điểm danh nào',
                en: 'No attendance classes yet',
                zh: '暂无考勤班级',
              })}
            </p>
            <p className="text-xs text-ink-500">
              {tx({
                vi: 'Bấm "Tạo Lớp / Nhập Excel SV" và tải lên file danh sách điểm danh của lớp để bắt đầu.',
                en: 'Click "Create Class / Import Excel" and upload your class roster file to get started.',
                zh: '点击“创建班级 / 导入学生 Excel”并上传班级考勤名单即可开始。',
              })}
            </p>
          </div>
        ) : (
          <div className="flex flex-wrap items-center gap-2.5 pt-1">
            <select
              data-tour="attend-select-class"
              value={selectedClassId}
              onChange={(e) => setSelectedClassId(e.target.value)}
              className="flex-1 min-w-[260px] h-10 px-3 rounded-xl border border-slate-300 bg-white text-xs font-bold text-ink-900"
            >
              {classes.map((c) => (
                <option key={c.id} value={c.id}>
                  {c.title} ({c.rosterEntries.length} {tx({ vi: 'SV', en: 'students', zh: '名学生' })} • {c.semester || tx({ vi: 'HK', en: 'Term', zh: '学期' })})
                </option>
              ))}
            </select>
            {selectedClass && (
              <>
                <button
                  type="button"
                  data-tour="attend-btn-edit-roster"
                  onClick={() => openEditClassModal(selectedClass)}
                  className="h-10 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-ink-700 flex items-center gap-1.5"
                >
                  <Users className="w-3.5 h-3.5" />
                  {tx({
                    vi: 'Sửa lớp / DS',
                    en: 'Edit Class / Roster',
                    zh: '编辑班级 / 名单',
                  })}{' '}
                  ({selectedClass.rosterEntries.length})
                </button>
                <button
                  type="button"
                  data-tour="attend-btn-create-session"
                  onClick={openCreateSessionModal}
                  className="h-10 px-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-1.5"
                >
                  <QrCode className="w-3.5 h-3.5" />
                  {tx({
                    vi: '+ Tạo Buổi Điểm Danh',
                    en: '+ Create Session',
                    zh: '+ 创建考勤场次',
                  })}
                  <InfoHint
                    title={tx({
                      vi: 'Mở buổi điểm danh QR chống quét hộ',
                      en: 'Anti-proxy QR attendance session',
                      zh: '防代签二维码考勤场次',
                    })}
                    text={tx({
                      vi: '• Hỗ trợ QR tự đổi mã theo giây, Passcode 4 số đọc trên lớp, khóa theo danh sách lớp và kiểm tra định vị GPS (sai số < 200m).\n• Chặn quét hộ nhiều MSSV trên cùng 1 điện thoại.',
                      en: '• Supports rotating QR codes, a 4-digit classroom passcode, roster verification, and GPS distance checking (< 200m).\n• Blocks scanning multiple student IDs on the same phone.',
                      zh: '• 支持按秒动态刷新二维码、课堂 4 位口令、班级名单校验以及 GPS 定位距离检测（误差 < 200m）。\n• 禁止同一部手机替多名学号代签。',
                    })}
                  />
                </button>
                {sessions.length > 0 && (
                  <button
                    type="button"
                    data-tour="attend-btn-export-matrix"
                    onClick={() => void handleExportMatrix()}
                    className="h-10 px-3 rounded-xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold flex items-center gap-1.5"
                  >
                    <FileSpreadsheet className="w-3.5 h-3.5" />
                    {tx({
                      vi: `Xuất Tổng hợp (${sessions.length} buổi)`,
                      en: `Export Summary (${sessions.length} sessions)`,
                      zh: `导出汇总（${sessions.length} 次）`,
                    })}
                    <InfoHint
                      title={tx({
                        vi: 'Xuất bảng chuyên cần tổng hợp cả kỳ (.xlsx)',
                        en: 'Export term attendance matrix (.xlsx)',
                        zh: '导出整学期考勤汇总表（.xlsx）',
                      })}
                      text={tx({
                        vi: '• Tổng hợp toàn bộ các buổi điểm danh của lớp thành 1 bảng ma trận (Có mặt / Đi muộn / Vắng CP / Vắng KP) kèm tỷ lệ % chuyên cần.',
                        en: '• Combines all class sessions into a single matrix (Present / Late / Excused / Unexcused) with attendance rate %.',
                        zh: '• 将班级全部考勤场次汇总为一张矩阵表（出勤 / 迟到 / 请假 / 旷课）并附出勤率 %。',
                      })}
                    />
                  </button>
                )}
                <button
                  type="button"
                  onClick={() => void handleDeleteClass()}
                  className="h-10 px-2.5 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50"
                  title={tx({
                    vi: 'Xóa lớp điểm danh',
                    en: 'Delete attendance class',
                    zh: '删除考勤班级',
                  })}
                >
                  <Trash2 className="w-4 h-4" />
                </button>
              </>
            )}
          </div>
        )}
      </div>

      {/* Sessions & Active Session Post-Check Table */}
      {selectedClass && (
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
          {/* Left: Sessions List */}
          <div className="lg:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-card p-4 space-y-3">
            <div className="flex items-center justify-between">
              <h3 className="text-sm font-extrabold text-ink-900">
                {tx({
                  vi: 'Các buổi điểm danh',
                  en: 'Attendance Sessions',
                  zh: '考勤场次',
                })}{' '}
                ({sessions.length})
              </h3>
              <button
                type="button"
                onClick={() => void loadSessions(selectedClass.id)}
                className="p-1.5 rounded-lg hover:bg-slate-100 text-ink-500"
                title={tx({ vi: 'Làm mới', en: 'Refresh', zh: '刷新' })}
              >
                <RefreshCw className="w-3.5 h-3.5" />
              </button>
            </div>
            {sessions.length === 0 ? (
              <p className="text-xs text-ink-500 py-4 text-center">
                {tx({
                  vi: 'Chưa có buổi điểm danh nào. Bấm "+ Tạo Buổi Điểm Danh" để mở QR.',
                  en: 'No attendance sessions yet. Click "+ Create Session" to open a QR code.',
                  zh: '暂无考勤场次。点击“+ 创建考勤场次”以开启二维码。',
                })}
              </p>
            ) : (
              <div className="space-y-2 max-h-[540px] overflow-y-auto pr-1">
                {sessions.map((s) => {
                  const active = s.id === selectedSessionId;
                  return (
                    <div
                      key={s.id}
                      onClick={() => setSelectedSessionId(s.id)}
                      className={`p-3 rounded-xl border cursor-pointer transition space-y-1.5 ${
                        active
                          ? 'border-brand-500 bg-brand-50/60'
                          : 'border-slate-200 hover:bg-slate-50'
                      }`}
                    >
                      <div className="flex items-start justify-between gap-2">
                        <div className="min-w-0">
                          <p className="text-xs font-extrabold text-ink-900 truncate">{s.title}</p>
                          <p className="text-[11px] text-ink-500 flex items-center gap-1.5 mt-0.5">
                            <Calendar className="w-3 h-3" />
                            <span>{s.sessionDate}</span>
                            <span>•</span>
                            <span className="font-mono font-bold text-brand-700">PIN {s.checkinPin}</span>
                            {s.sessionPasscode && (
                              <span className="font-mono text-amber-700">• Pass: {s.sessionPasscode}</span>
                            )}
                          </p>
                        </div>
                        <span
                          className={`px-2 py-0.5 rounded-full text-[10px] font-extrabold shrink-0 ${
                            s.status === 'OPEN'
                              ? 'bg-emerald-100 text-emerald-800'
                              : 'bg-slate-200 text-slate-700'
                          }`}
                        >
                          {s.status === 'OPEN'
                            ? tx({ vi: 'ĐANG MỞ', en: 'OPEN', zh: '进行中' })
                            : tx({ vi: 'ĐÃ ĐÓNG', en: 'CLOSED', zh: '已关闭' })}
                        </span>
                      </div>
                      {s.stats && (
                        <div className="flex flex-wrap gap-1.5 text-[10px] font-bold">
                          <span className="text-emerald-700">
                            {tx({ vi: 'Có mặt', en: 'Present', zh: '出勤' })}: {s.stats.present}
                          </span>
                          <span className="text-amber-700">
                            {tx({ vi: 'Muộn', en: 'Late', zh: '迟到' })}: {s.stats.late}
                          </span>
                          <span className="text-sky-700">
                            {tx({ vi: 'CP', en: 'Excused', zh: '请假' })}: {s.stats.excused}
                          </span>
                          <span className="text-rose-700">
                            {tx({ vi: 'KP', en: 'Unexcused', zh: '旷课' })}: {s.stats.unexcused}
                          </span>
                        </div>
                      )}
                    </div>
                  );
                })}
              </div>
            )}
          </div>

          {/* Right: Session Detail + Post-check Table */}
          <div data-tour="attend-session-detail" className="lg:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-card p-4 sm:p-5 space-y-4">
            {!activeSession ? (
              <div className="py-12 text-center text-xs text-ink-500">
                {tx({
                  vi: 'Chọn một buổi điểm danh bên trái để xem chi tiết, chiếu QR và hậu kiểm vắng.',
                  en: 'Select a session on the left to view details, project the QR code, and review absences.',
                  zh: '请在左侧选择一个考勤场次，以查看详情、投屏二维码及核查缺勤。',
                })}
              </div>
            ) : (
              <>
                <div className="flex flex-wrap items-start justify-between gap-3 pb-3 border-b border-slate-100">
                  <div>
                    <div className="flex flex-wrap items-center gap-2">
                      <h3 className="text-base font-extrabold text-ink-900">
                        {activeSession.title}
                      </h3>
                      <span className="px-2 py-0.5 rounded-lg bg-slate-100 font-mono text-xs font-bold text-ink-800">
                        PIN: {activeSession.checkinPin}
                      </span>
                      {activeSession.sessionPasscode && (
                        <span className="px-2 py-0.5 rounded-lg bg-amber-100 font-mono text-xs font-bold text-amber-900">
                          Pass: {activeSession.sessionPasscode}
                        </span>
                      )}
                    </div>
                    <p className="text-[11px] text-ink-500 mt-1">
                      {activeSession.requireGps
                        ? tx({
                            vi: `GPS bật (bán kính ${activeSession.maxDistanceMeters}m)`,
                            en: `GPS on (${activeSession.maxDistanceMeters}m radius)`,
                            zh: `GPS 已开启（半径 ${activeSession.maxDistanceMeters}m）`,
                          })
                        : tx({
                            vi: 'Không bắt buộc GPS',
                            en: 'GPS optional',
                            zh: '不强制 GPS',
                          })}{' '}
                      •{' '}
                      {activeSession.blockDuplicateDevice
                        ? tx({
                            vi: 'Chặn 1 máy quét nhiều SV',
                            en: 'Block multi-student on 1 device',
                            zh: '禁止同设备代签多名学生',
                          })
                        : tx({
                            vi: 'Cảnh báo trùng máy',
                            en: 'Warn duplicate device',
                            zh: '重复设备提醒',
                          })}
                      {activeSession.rotateQrSeconds > 0
                        ? tx({
                            vi: ` • QR đổi mỗi ${activeSession.rotateQrSeconds}s`,
                            en: ` • QR rotates every ${activeSession.rotateQrSeconds}s`,
                            zh: ` • 二维码每 ${activeSession.rotateQrSeconds} 秒刷新`,
                          })
                        : ''}
                    </p>
                  </div>
                  <div className="flex flex-wrap items-center gap-2">
                    <button
                      type="button"
                      onClick={() => setProjectorOpen(true)}
                      className="px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold flex items-center gap-1.5"
                    >
                      <QrCode className="w-3.5 h-3.5" />
                      {tx({ vi: 'Chiếu QR', en: 'Project QR', zh: '投屏二维码' })}
                    </button>
                    <button
                      type="button"
                      onClick={async () => {
                        const next = activeSession.status === 'OPEN' ? 'CLOSED' : 'OPEN';
                        const res = await toggleAttendanceSessionStatus(activeSession.id, next);
                        if (res.ok && res.session) {
                          setActiveSession(res.session);
                          await loadSessions(selectedClass.id);
                          onToast(
                            next === 'CLOSED'
                              ? tx({
                                  vi: 'Đã đóng quét QR.',
                                  en: 'QR check-in closed.',
                                  zh: '已关闭二维码签到。',
                                })
                              : tx({
                                  vi: 'Đã mở lại quét QR.',
                                  en: 'QR check-in reopened.',
                                  zh: '已重新开启二维码签到。',
                                }),
                          );
                        }
                      }}
                      className={`px-3 py-1.5 rounded-xl text-xs font-bold flex items-center gap-1.5 border ${
                        activeSession.status === 'OPEN'
                          ? 'border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100'
                          : 'border-emerald-300 bg-emerald-50 text-emerald-800 hover:bg-emerald-100'
                      }`}
                    >
                      {activeSession.status === 'OPEN' ? (
                        <>
                          <Lock className="w-3.5 h-3.5" />{' '}
                          {tx({ vi: 'Đóng quét QR', en: 'Close QR', zh: '关闭签到' })}
                        </>
                      ) : (
                        <>
                          <Unlock className="w-3.5 h-3.5" />{' '}
                          {tx({ vi: 'Mở lại QR', en: 'Reopen QR', zh: '重新开启' })}
                        </>
                      )}
                    </button>
                    <button
                      type="button"
                      onClick={() =>
                        exportAttendanceSessionXlsx(selectedClass, activeSession, records)
                      }
                      className="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-1.5"
                    >
                      <Download className="w-3.5 h-3.5" />
                      {tx({ vi: 'Xuất Excel', en: 'Export Excel', zh: '导出 Excel' })}
                    </button>
                    <button
                      type="button"
                      onClick={async () => {
                        if (
                          !window.confirm(
                            tx({
                              vi: `Xóa buổi "${activeSession.title}"?`,
                              en: `Delete session "${activeSession.title}"?`,
                              zh: `确认删除场次“${activeSession.title}”吗？`,
                            }),
                          )
                        )
                          return;
                        const res = await deleteAttendanceSession(activeSession.id);
                        if (res.ok) {
                          setSelectedSessionId('');
                          await loadSessions(selectedClass.id);
                          onToast(
                            tx({
                              vi: 'Đã xóa buổi điểm danh.',
                              en: 'Attendance session deleted.',
                              zh: '已删除考勤场次。',
                            }),
                          );
                        }
                      }}
                      className="p-1.5 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50"
                      title={tx({ vi: 'Xóa buổi', en: 'Delete session', zh: '删除场次' })}
                    >
                      <Trash2 className="w-3.5 h-3.5" />
                    </button>
                  </div>
                </div>

                {/* Filter Chips */}
                <div className="flex flex-wrap gap-1.5 text-xs">
                  {(
                    [
                      [
                        'ALL',
                        tx({
                          vi: `Tất cả (${liveStats.total})`,
                          en: `All (${liveStats.total})`,
                          zh: `全部 (${liveStats.total})`,
                        }),
                      ],
                      [
                        'PRESENT',
                        tx({
                          vi: `Có mặt (${liveStats.present})`,
                          en: `Present (${liveStats.present})`,
                          zh: `出勤 (${liveStats.present})`,
                        }),
                      ],
                      [
                        'LATE',
                        tx({
                          vi: `Đi muộn (${liveStats.late})`,
                          en: `Late (${liveStats.late})`,
                          zh: `迟到 (${liveStats.late})`,
                        }),
                      ],
                      [
                        'ABSENT_EXCUSED',
                        tx({
                          vi: `Vắng có phép (${liveStats.excused})`,
                          en: `Excused (${liveStats.excused})`,
                          zh: `请假 (${liveStats.excused})`,
                        }),
                      ],
                      [
                        'ABSENT_UNEXCUSED',
                        tx({
                          vi: `Vắng không phép (${liveStats.unexcused})`,
                          en: `Unexcused (${liveStats.unexcused})`,
                          zh: `旷课 (${liveStats.unexcused})`,
                        }),
                      ],
                      [
                        'ALERTS',
                        tx({
                          vi: `⚠️ Cảnh báo (${liveStats.alerts})`,
                          en: `⚠️ Alerts (${liveStats.alerts})`,
                          zh: `⚠️ 异常提醒 (${liveStats.alerts})`,
                        }),
                      ],
                    ] as const
                  ).map(([key, label]) => (
                    <button
                      key={key}
                      type="button"
                      onClick={() => {
                        setFilterStatus(key);
                        setPage(1);
                      }}
                      className={`px-2.5 py-1 rounded-full font-bold border transition ${
                        filterStatus === key
                          ? 'bg-brand-600 text-white border-brand-600'
                          : 'bg-slate-50 text-ink-700 border-slate-200 hover:bg-slate-100'
                      }`}
                    >
                      {label}
                    </button>
                  ))}
                </div>

                {/* Search & Bulk Save Bar */}
                <div className="flex flex-wrap items-center justify-between gap-2">
                  <div className="relative flex-1 min-w-[200px]">
                    <Search className="w-3.5 h-3.5 text-ink-400 absolute left-3 top-1/2 -translate-y-1/2" />
                    <input
                      value={search}
                      onChange={(e) => {
                        setSearch(e.target.value);
                        setPage(1);
                      }}
                      placeholder={tx({
                        vi: 'Tìm MSSV, Họ tên, Lớp...',
                        en: 'Search ID, Name, Class...',
                        zh: '搜索学号、姓名、班级...',
                      })}
                      className="w-full h-9 pl-8 pr-3 rounded-xl border border-slate-200 text-xs"
                    />
                  </div>
                  <div className="flex flex-wrap items-center gap-2">
                    <button
                      type="button"
                      onClick={handleMarkUnscannedUnexcused}
                      className="h-9 px-3 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-ink-700"
                    >
                      {tx({
                        vi: 'Chưa quét → Vắng KP',
                        en: 'Unscanned → Unexcused',
                        zh: '未扫码 → 设为旷课',
                      })}
                    </button>
                    <button
                      type="button"
                      disabled={dirtyCount === 0 || savingBulk}
                      onClick={() => void handleSaveBulk()}
                      className="h-9 px-3.5 rounded-xl bg-brand-600 hover:bg-brand-700 disabled:opacity-40 text-white text-xs font-bold flex items-center gap-1.5"
                    >
                      <Save className="w-3.5 h-3.5" />
                      {savingBulk
                        ? tx({ vi: 'Đang lưu...', en: 'Saving...', zh: '保存中...' })
                        : tx({
                            vi: `Lưu thay đổi (${dirtyCount})`,
                            en: `Save changes (${dirtyCount})`,
                            zh: `保存修改 (${dirtyCount})`,
                          })}
                    </button>
                  </div>
                </div>

                {/* Table */}
                <div className="overflow-x-auto border border-slate-200 rounded-xl">
                  <table className="w-full text-left border-collapse text-xs">
                    <thead>
                      <tr className="bg-slate-50 text-ink-600 border-b border-slate-200">
                        <th className="py-2.5 px-3 font-bold">
                          {tx({ vi: 'Sinh viên', en: 'Student', zh: '学生' })}
                        </th>
                        <th className="py-2.5 px-2 font-bold">
                          {tx({ vi: 'Thiết bị & GPS', en: 'Device & GPS', zh: '设备与 GPS' })}
                        </th>
                        <th className="py-2.5 px-2 font-bold">
                          {tx({
                            vi: 'Trạng thái (1 chạm)',
                            en: 'Status (1-tap)',
                            zh: '状态（一键切换）',
                          })}
                        </th>
                        <th className="py-2.5 px-3 font-bold">
                          {tx({
                            vi: 'Ghi chú / Lý do phép',
                            en: 'Note / Excuse reason',
                            zh: '备注 / 请假事由',
                          })}
                        </th>
                      </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-100">
                      {pagedRecords.pageItems.map((r) => {
                        const effStatus = getEffectiveStatus(r);
                        const effNote = getEffectiveNote(r);
                        const isDirty = Boolean(draftEdits[r.id]);
                        return (
                          <tr key={r.id} className={isDirty ? 'bg-amber-50/40' : 'hover:bg-slate-50/70'}>
                            <td className="py-2 px-3 align-top">
                              <div className="font-bold text-ink-900">{r.studentName}</div>
                              <div className="text-[11px] font-mono text-ink-500">
                                {r.studentCode}
                                {r.className ? ` • ${r.className}` : ''}
                              </div>
                            </td>
                            <td className="py-2 px-2 align-top text-[11px]">
                              {r.checkInSource === 'QR_SCAN' ? (
                                <div className="space-y-0.5">
                                  <div className="flex items-center gap-1 text-ink-700 font-semibold">
                                    <Smartphone className="w-3 h-3 text-brand-600" />
                                    <span>{r.deviceLabel || 'Mobile'}</span>
                                  </div>
                                  <div className="text-ink-500 flex items-center gap-1">
                                    <Clock className="w-3 h-3" />
                                    <span>
                                      {r.checkedInAt
                                        ? new Date(r.checkedInAt).toLocaleTimeString(intlLocale, {
                                            hour: '2-digit',
                                            minute: '2-digit',
                                          })
                                        : '—'}
                                    </span>
                                    {r.distanceMeters !== null && (
                                      <span className="inline-flex items-center gap-0.5 ml-1">
                                        <MapPin className="w-3 h-3" /> {r.distanceMeters}m
                                      </span>
                                    )}
                                  </div>
                                  {(r.deviceFlag || r.locationFlag) && (
                                    <div className="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-rose-100 text-rose-800 font-bold text-[10px]">
                                      <AlertTriangle className="w-3 h-3" />
                                      {[r.deviceFlag, r.locationFlag].filter(Boolean).join(' • ')}
                                    </div>
                                  )}
                                </div>
                              ) : (
                                <span className="text-ink-400 italic">
                                  {tx({ vi: 'Chưa quét QR', en: 'Not scanned', zh: '未扫码' })}
                                </span>
                              )}
                            </td>
                            <td className="py-2 px-2 align-top">
                              <div className="flex flex-wrap gap-1">
                                {(
                                  [
                                    ['PRESENT', tx({ vi: 'Có mặt', en: 'Present', zh: '出勤' })],
                                    ['LATE', tx({ vi: 'Muộn', en: 'Late', zh: '迟到' })],
                                    [
                                      'ABSENT_EXCUSED',
                                      tx({ vi: 'Vắng CP', en: 'Excused', zh: '请假' }),
                                    ],
                                    [
                                      'ABSENT_UNEXCUSED',
                                      tx({ vi: 'Vắng KP', en: 'Unexcused', zh: '旷课' }),
                                    ],
                                  ] as const
                                ).map(([stKey, stShort]) => {
                                  const active = effStatus === stKey;
                                  return (
                                    <button
                                      key={stKey}
                                      type="button"
                                      onClick={() =>
                                        updateRowDraft(r, { attendanceStatus: stKey })
                                      }
                                      className={`px-2 py-1 rounded-lg text-[10px] font-bold border transition ${
                                        active
                                          ? STATUS_BADGE[stKey].cls
                                          : 'bg-white text-ink-500 border-slate-200 hover:bg-slate-50'
                                      }`}
                                    >
                                      {stShort}
                                    </button>
                                  );
                                })}
                              </div>
                            </td>
                            <td className="py-2 px-3 align-top">
                              <input
                                type="text"
                                value={effNote}
                                onChange={(e) => updateRowDraft(r, { note: e.target.value })}
                                placeholder={tx({
                                  vi: 'VD: Xin nghỉ ốm...',
                                  en: 'e.g., Medical leave...',
                                  zh: '例如：病假...',
                                })}
                                className="w-full min-w-[140px] h-8 px-2.5 rounded-lg border border-slate-200 text-xs"
                              />
                            </td>
                          </tr>
                        );
                      })}
                    </tbody>
                  </table>
                </div>

                <PaginationBar
                  currentPage={pagedRecords.safePage}
                  totalItems={filteredRecords.length}
                  pageSize={pageSize}
                  onPageChange={setPage}
                  onPageSizeChange={(sz) => {
                    setPageSize(sz);
                    setPage(1);
                  }}
                  itemLabel={tx({ vi: 'sinh viên', en: 'students', zh: '名学生' })}
                />
              </>
            )}
          </div>
        </div>
      )}

      {/* Modal: Create / Edit Class + Import Excel */}
      {classModalOpen && (
        <div className="fixed inset-0 z-[105] bg-ink-900/60 flex items-center justify-center p-4">
          <div className="w-full max-w-lg bg-white rounded-2xl border border-slate-200 shadow-2xl p-5 space-y-4 max-h-[90vh] overflow-y-auto">
            <div className="flex items-center justify-between gap-2">
              <h3 className="text-base font-extrabold text-ink-900">
                {editingClassId
                  ? tx({
                      vi: 'Cập nhật Lớp điểm danh',
                      en: 'Update Attendance Class',
                      zh: '更新考勤班级',
                    })
                  : tx({
                      vi: 'Tạo Lớp điểm danh mới',
                      en: 'Create New Attendance Class',
                      zh: '创建新考勤班级',
                    })}
              </h3>
              <div className="flex items-center gap-1.5 shrink-0">
                <ModalTourButton
                  tourId={MODAL_TOUR_IDS.ATTEND_CLASS}
                  steps={ATTEND_CLASS_MODAL_STEPS}
                />
                <button
                  type="button"
                  onClick={() => setClassModalOpen(false)}
                  className="p-1 rounded-lg hover:bg-slate-100"
                >
                  <X className="w-4 h-4" />
                </button>
              </div>
            </div>

            <div data-tour="attend-class-excel" className="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 space-y-2 text-xs">
              <p className="font-bold text-emerald-900">
                {tx({
                  vi: 'Bước 1: Nhập danh sách sinh viên từ Excel (tự động điền tên môn, học kỳ)',
                  en: 'Step 1: Import student roster from Excel (auto-fills course name & term)',
                  zh: '第 1 步：从 Excel 导入学生名单（自动填充课程名与学期）',
                })}
              </p>
              <div className="flex flex-wrap gap-2">
                <input
                  ref={rosterInputRef}
                  type="file"
                  accept=".xlsx,.xls,.csv"
                  className="hidden"
                  onChange={handleUploadClassExcel}
                />
                <button
                  type="button"
                  onClick={() => rosterInputRef.current?.click()}
                  className="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold flex items-center gap-1.5"
                >
                  <Upload className="w-3.5 h-3.5" />
                  {tx({
                    vi: 'Chọn file Excel lớp (.xlsx)',
                    en: 'Choose Class Excel (.xlsx)',
                    zh: '选择班级 Excel 文件 (.xlsx)',
                  })}
                </button>
                <button
                  type="button"
                  onClick={downloadAttendanceTemplateXlsx}
                  className="px-3 py-1.5 rounded-lg border border-emerald-300 bg-white text-emerald-800 font-bold flex items-center gap-1.5"
                >
                  <Download className="w-3.5 h-3.5" />
                  {tx({
                    vi: 'Tải file mẫu',
                    en: 'Download template',
                    zh: '下载模板',
                  })}
                </button>
              </div>
              {clsParseNotice && (
                <p className="text-emerald-800 font-semibold">{clsParseNotice}</p>
              )}
            </div>

            <form onSubmit={handleSaveClass} className="space-y-3 text-xs">
              <div data-tour="attend-class-info">
                <label className="block font-bold text-ink-700 mb-1">
                  {tx({
                    vi: 'Tên lớp học phần *',
                    en: 'Course Class Name *',
                    zh: '课程班级名称 *',
                  })}
                </label>
                <input
                  type="text"
                  required
                  value={clsTitle}
                  onChange={(e) => setClsTitle(e.target.value)}
                  placeholder={tx({
                    vi: 'VD: 012307641802 - 23DLG1B - E-Marketing và TMĐT',
                    en: 'e.g., 012307641802 - 23DLG1B - E-Marketing & E-Commerce',
                    zh: '例如：012307641802 - 23DLG1B - 网络营销与电子商务',
                  })}
                  className="w-full h-10 px-3 rounded-xl border border-slate-300"
                />
              </div>
              <div className="grid grid-cols-2 gap-2.5">
                <div>
                  <label className="block font-bold text-ink-700 mb-1">
                    {tx({
                      vi: 'Mã lớp / HP',
                      en: 'Class / Course Code',
                      zh: '班级 / 课程代码',
                    })}
                  </label>
                  <input
                    type="text"
                    value={clsCode}
                    onChange={(e) => setClsCode(e.target.value)}
                    placeholder={tx({ vi: 'VD: 23DLG1B', en: 'e.g., 23DLG1B', zh: '例如：23DLG1B' })}
                    className="w-full h-10 px-3 rounded-xl border border-slate-300"
                  />
                </div>
                <div>
                  <label className="block font-bold text-ink-700 mb-1">
                    {tx({ vi: 'Học kỳ', en: 'Semester', zh: '学期' })}
                  </label>
                  <input
                    type="text"
                    value={clsSemester}
                    onChange={(e) => setClsSemester(e.target.value)}
                    className="w-full h-10 px-3 rounded-xl border border-slate-300"
                  />
                </div>
              </div>
              <div className="grid grid-cols-2 gap-2.5">
                <div>
                  <label className="block font-bold text-ink-700 mb-1">
                    {tx({ vi: 'Giảng viên', en: 'Instructor', zh: '授课教师' })}
                  </label>
                  <input
                    type="text"
                    value={clsInstructor}
                    onChange={(e) => setClsInstructor(e.target.value)}
                    className="w-full h-10 px-3 rounded-xl border border-slate-300"
                  />
                </div>
                <div>
                  <label className="block font-bold text-ink-700 mb-1">
                    {tx({ vi: 'Số tín chỉ', en: 'Credits', zh: '学分' })}
                  </label>
                  <input
                    type="number"
                    min={1}
                    max={10}
                    value={clsCredits}
                    onChange={(e) => setClsCredits(Number(e.target.value) || 3)}
                    className="w-full h-10 px-3 rounded-xl border border-slate-300"
                  />
                </div>
              </div>

              <div className="flex justify-end gap-2 pt-2">
                <button
                  type="button"
                  onClick={() => setClassModalOpen(false)}
                  className="px-4 py-2 rounded-xl border border-slate-200 font-bold text-ink-700"
                >
                  {tx({ vi: 'Hủy', en: 'Cancel', zh: '取消' })}
                </button>
                <button
                  type="submit"
                  data-tour="attend-class-save"
                  className="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold"
                >
                  {tx({
                    vi: `Lưu Lớp (${clsRoster.length} SV)`,
                    en: `Save Class (${clsRoster.length} students)`,
                    zh: `保存班级（${clsRoster.length} 名学生）`,
                  })}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* Modal: Create Session */}
      {sessionModalOpen && selectedClass && (
        <div className="fixed inset-0 z-[105] bg-ink-900/60 flex items-center justify-center p-4">
          <div className="w-full max-w-lg bg-white rounded-2xl border border-slate-200 shadow-2xl p-5 space-y-4 max-h-[90vh] overflow-y-auto">
            <div className="flex items-center justify-between gap-2">
              <h3 className="text-base font-extrabold text-ink-900">
                {tx({
                  vi: 'Tạo Buổi Điểm Danh QR Mới',
                  en: 'Create New QR Attendance Session',
                  zh: '创建新二维码考勤场次',
                })}
              </h3>
              <div className="flex items-center gap-1.5 shrink-0">
                <ModalTourButton
                  tourId={MODAL_TOUR_IDS.ATTEND_SESSION}
                  steps={ATTEND_SESSION_MODAL_STEPS}
                />
                <button
                  type="button"
                  onClick={() => setSessionModalOpen(false)}
                  className="p-1 rounded-lg hover:bg-slate-100"
                >
                  <X className="w-4 h-4" />
                </button>
              </div>
            </div>
            <form onSubmit={handleCreateSession} className="space-y-3 text-xs">
              <div data-tour="attend-session-info">
                <label className="block font-bold text-ink-700 mb-1">
                  {tx({
                    vi: 'Tên buổi điểm danh *',
                    en: 'Session Title *',
                    zh: '考勤场次名称 *',
                  })}
                </label>
                <input
                  type="text"
                  required
                  value={sesTitle}
                  onChange={(e) => setSesTitle(e.target.value)}
                  className="w-full h-10 px-3 rounded-xl border border-slate-300"
                />
              </div>
              <div className="grid grid-cols-3 gap-2.5">
                <div>
                  <label className="block font-bold text-ink-700 mb-1">
                    {tx({ vi: 'Ngày học', en: 'Session Date', zh: '上课日期' })}
                  </label>
                  <input
                    type="date"
                    value={sesDate}
                    onChange={(e) => setSesDate(e.target.value)}
                    className="w-full h-10 px-2.5 rounded-xl border border-slate-300"
                  />
                </div>
                <div>
                  <label className="block font-bold text-ink-700 mb-1">
                    {tx({ vi: 'Số tiết', en: 'Periods', zh: '节数' })}
                  </label>
                  <input
                    type="number"
                    min={1}
                    max={15}
                    value={sesPeriods}
                    onChange={(e) => setSesPeriods(Number(e.target.value) || 3)}
                    className="w-full h-10 px-3 rounded-xl border border-slate-300"
                  />
                </div>
                <div>
                  <label className="block font-bold text-ink-700 mb-1">
                    {tx({
                      vi: 'Đi muộn sau (phút)',
                      en: 'Late after (min)',
                      zh: '迟到阈值（分钟）',
                    })}
                  </label>
                  <input
                    type="number"
                    min={0}
                    max={120}
                    value={sesLateMin}
                    onChange={(e) => setSesLateMin(Number(e.target.value) || 0)}
                    className="w-full h-10 px-3 rounded-xl border border-slate-300"
                  />
                </div>
              </div>

              <div className="grid grid-cols-2 gap-2.5">
                <div>
                  <label className="block font-bold text-ink-700 mb-1 flex items-center gap-1">
                    <KeyRound className="w-3.5 h-3.5 text-brand-600" />
                    {tx({
                      vi: 'Mật khẩu buổi học (Passcode)',
                      en: 'Session Passcode',
                      zh: '课堂口令（Passcode）',
                    })}
                  </label>
                  <div className="flex gap-1.5">
                    <input
                      type="text"
                      value={sesPasscode}
                      onChange={(e) => setSesPasscode(e.target.value)}
                      placeholder={tx({
                        vi: 'Bỏ trống nếu tắt',
                        en: 'Leave blank to disable',
                        zh: '留空则关闭',
                      })}
                      className="flex-1 h-10 px-3 rounded-xl border border-slate-300 font-mono font-bold"
                    />
                    <button
                      type="button"
                      onClick={() => setSesPasscode(randomPasscode4())}
                      className="px-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 font-bold"
                      title={tx({
                        vi: 'Đổi mã khác',
                        en: 'Generate new passcode',
                        zh: '更换新口令',
                      })}
                    >
                      ↻
                    </button>
                  </div>
                </div>
                <div>
                  <label className="block font-bold text-ink-700 mb-1">
                    {tx({
                      vi: 'QR Động (chống gửi ảnh)',
                      en: 'Dynamic QR (anti-screenshot)',
                      zh: '动态二维码（防转发截图）',
                    })}
                  </label>
                  <select
                    value={sesRotateSec}
                    onChange={(e) => setSesRotateSec(Number(e.target.value))}
                    className="w-full h-10 px-2.5 rounded-xl border border-slate-300 font-bold"
                  >
                    <option value={0}>
                      {tx({
                        vi: 'QR Tĩnh (không đổi mã)',
                        en: 'Static QR (no rotation)',
                        zh: '静态二维码（不刷新）',
                      })}
                    </option>
                    <option value={20}>
                      {tx({
                        vi: 'Đổi mã mỗi 20 giây',
                        en: 'Rotate every 20s',
                        zh: '每 20 秒刷新',
                      })}
                    </option>
                    <option value={30}>
                      {tx({
                        vi: 'Đổi mã mỗi 30 giây (Khuyên dùng)',
                        en: 'Rotate every 30s (Recommended)',
                        zh: '每 30 秒刷新（推荐）',
                      })}
                    </option>
                  </select>
                </div>
              </div>

              <div className="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                <label className="flex items-center gap-2 font-semibold text-ink-800 cursor-pointer">
                  <input
                    type="checkbox"
                    checked={sesBlockDup}
                    onChange={(e) => setSesBlockDup(e.target.checked)}
                  />
                  {tx({
                    vi: 'Chặn cứng 1 điện thoại điểm danh giùm nhiều MSSV',
                    en: 'Strictly block 1 phone from checking in multiple student IDs',
                    zh: '严格禁止同一部手机替多个学号代签',
                  })}
                </label>
                <label className="flex items-center gap-2 font-semibold text-ink-800 cursor-pointer">
                  <input
                    type="checkbox"
                    checked={sesRequireGps}
                    onChange={(e) => setSesRequireGps(e.target.checked)}
                  />
                  {tx({
                    vi: `Bắt buộc bật Vị trí GPS (bán kính ${sesMaxDist}m)`,
                    en: `Require GPS Location (${sesMaxDist}m radius)`,
                    zh: `强制开启 GPS 定位（半径 ${sesMaxDist}m）`,
                  })}
                </label>
                {sesRequireGps && (
                  <div className="flex flex-wrap items-center gap-2 pl-5">
                    <span>
                      {tx({ vi: 'Bán kính (m):', en: 'Radius (m):', zh: '半径（米）：' })}
                    </span>
                    <input
                      type="number"
                      min={30}
                      max={2000}
                      value={sesMaxDist}
                      onChange={(e) => setSesMaxDist(Number(e.target.value) || 200)}
                      className="w-20 h-8 px-2 rounded-lg border border-slate-300 font-mono font-bold"
                    />
                    <button
                      type="button"
                      onClick={handlePinInstructorGps}
                      className="px-2.5 py-1 rounded-lg border border-emerald-300 bg-emerald-50 text-emerald-800 font-bold flex items-center gap-1"
                    >
                      <MapPin className="w-3 h-3" />
                      {sesInstLat
                        ? tx({
                            vi: 'Đã khóa GPS phòng học ✓',
                            en: 'Classroom GPS locked ✓',
                            zh: '已锁定教室 GPS ✓',
                          })
                        : tx({
                            vi: 'Lấy GPS phòng học hiện tại',
                            en: 'Use current classroom GPS',
                            zh: '获取当前教室 GPS',
                          })}
                    </button>
                  </div>
                )}
                <div className="space-y-1.5 pb-2 border-b border-slate-200">
                  <p className="font-extrabold text-ink-800">
                    {tx({
                      vi: 'Chế độ danh sách sinh viên:',
                      en: 'Student roster mode:',
                      zh: '学生名单模式：',
                    })}
                  </p>
                  <label
                    className={`flex items-start gap-2 p-2 rounded-lg border cursor-pointer ${
                      sesRequireRoster
                        ? 'bg-white border-brand-400'
                        : 'border-transparent hover:bg-white/60'
                    } ${selectedClass.rosterEntries.length === 0 ? 'opacity-50 cursor-not-allowed' : ''}`}
                  >
                    <input
                      type="radio"
                      name="rosterMode"
                      disabled={selectedClass.rosterEntries.length === 0}
                      checked={sesRequireRoster}
                      onChange={() => setSesRequireRoster(true)}
                      className="mt-0.5"
                    />
                    <div>
                      <span className="font-bold text-ink-900">
                        {tx({
                          vi: `Đối chiếu danh sách lớp đã nhập (${selectedClass.rosterEntries.length} SV)`,
                          en: `Match imported class roster (${selectedClass.rosterEntries.length} students)`,
                          zh: `核对已导入的班级名单（${selectedClass.rosterEntries.length} 名学生）`,
                        })}
                      </span>
                      <p className="text-[11px] text-ink-500">
                        {tx({
                          vi: 'Chỉ SV có trong file Excel lớp mới quét được; người chưa quét tự thành Vắng.',
                          en: 'Only students in the imported Excel roster can scan; unscanned students are marked Absent.',
                          zh: '仅已导入 Excel 名单中的学生可扫码签到；未扫码者自动记为缺勤。',
                        })}
                      </p>
                    </div>
                  </label>
                  <label
                    className={`flex items-start gap-2 p-2 rounded-lg border cursor-pointer ${
                      !sesRequireRoster
                        ? 'bg-white border-emerald-500'
                        : 'border-transparent hover:bg-white/60'
                    }`}
                  >
                    <input
                      type="radio"
                      name="rosterMode"
                      checked={!sesRequireRoster}
                      onChange={() => setSesRequireRoster(false)}
                      className="mt-0.5"
                    />
                    <div>
                      <span className="font-bold text-emerald-900">
                        {tx({
                          vi: 'Không cần danh sách lớp — Sinh viên tự nhập thông tin',
                          en: 'No roster required — Students enter their own info',
                          zh: '无需预设名单 —— 学生自行填写信息',
                        })}
                      </span>
                      <p className="text-[11px] text-ink-500">
                        {tx({
                          vi: 'SV quét QR tự nhập MSSV, Họ đệm, Tên, Lớp học theo mẫu Excel để GV tải về sau buổi học.',
                          en: 'Students scan the QR and enter their Student ID, Last/Middle Name, First Name, and Class for Excel export after class.',
                          zh: '学生扫码后自行填写学号、姓氏、名字和班级，课后教师可直接下载 Excel 名单。',
                        })}
                      </p>
                    </div>
                  </label>
                </div>
              </div>

              <div className="flex justify-end gap-2 pt-2">
                <button
                  type="button"
                  onClick={() => setSessionModalOpen(false)}
                  className="px-4 py-2 rounded-xl border border-slate-200 font-bold text-ink-700"
                >
                  {tx({ vi: 'Hủy', en: 'Cancel', zh: '取消' })}
                </button>
                <button
                  type="submit"
                  data-tour="attend-session-submit"
                  className="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold"
                >
                  {tx({
                    vi: 'Mở Buổi & Chiếu QR Ngay',
                    en: 'Open Session & Project QR',
                    zh: '开启场次并立即投屏二维码',
                  })}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* Projector QR Modal */}
      {projectorOpen && activeSession && selectedClass && (
        <div className="fixed inset-0 z-50 bg-slate-950/95 text-white overflow-y-auto p-4 sm:p-8 flex flex-col items-center justify-center gap-5">
          <button
            type="button"
            onClick={() => setProjectorOpen(false)}
            className="fixed top-4 right-4 z-10 h-10 px-4 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold flex items-center gap-1.5"
          >
            <X className="w-4 h-4" />{' '}
            {tx({
              vi: 'Đóng màn hình chiếu',
              en: 'Close projector view',
              zh: '关闭投屏视图',
            })}
          </button>

          <div className="max-w-4xl w-full bg-slate-900/90 border border-white/15 rounded-3xl p-6 sm:p-8 shadow-2xl flex flex-col md:flex-row items-center justify-between gap-6">
            <div className="flex-1 space-y-4 text-center md:text-left">
              <span className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 text-xs font-bold">
                {selectedClass.title}
              </span>
              <h2 className="text-xl sm:text-2xl font-extrabold text-white">
                {activeSession.title}
              </h2>
              <div className="flex flex-wrap items-center justify-center md:justify-start gap-6">
                <div>
                  <p className="text-[11px] font-bold uppercase tracking-widest text-slate-400">
                    {tx({
                      vi: 'Mã PIN Điểm danh',
                      en: 'Attendance PIN',
                      zh: '考勤 PIN 码',
                    })}
                  </p>
                  <div className="text-5xl sm:text-6xl font-mono font-black tracking-[0.15em] text-amber-300 mt-1">
                    {activeSession.checkinPin}
                  </div>
                </div>
                {activeSession.sessionPasscode && (
                  <div>
                    <div className="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-widest text-slate-400">
                      <span>
                        {tx({
                          vi: 'Mật khẩu (Passcode)',
                          en: 'Passcode',
                          zh: '课堂口令 (Passcode)',
                        })}
                      </span>
                      <button
                        type="button"
                        onClick={() => setShowPassOnProjector((v) => !v)}
                        className="p-1 rounded bg-white/10 hover:bg-white/20 text-white"
                        title={
                          showPassOnProjector
                            ? tx({
                                vi: 'Ẩn để đọc miệng',
                                en: 'Hide to read aloud',
                                zh: '隐藏以便口头播报',
                              })
                            : tx({
                                vi: 'Hiện lên màn chiếu',
                                en: 'Show on projector',
                                zh: '在投影屏幕上显示',
                              })
                        }
                      >
                        {showPassOnProjector ? (
                          <EyeOff className="w-3.5 h-3.5" />
                        ) : (
                          <Eye className="w-3.5 h-3.5" />
                        )}
                      </button>
                    </div>
                    <div className="text-3xl sm:text-4xl font-mono font-black text-emerald-300 mt-1">
                      {showPassOnProjector ? activeSession.sessionPasscode : '••••'}
                    </div>
                  </div>
                )}
              </div>

              <div className="flex flex-wrap items-center justify-center md:justify-start gap-2.5">
                <button
                  type="button"
                  onClick={() => {
                    navigator.clipboard?.writeText(checkInUrl).then(() => {
                      setCopiedLink(true);
                      window.setTimeout(() => setCopiedLink(false), 2000);
                    }).catch(() => {});
                  }}
                  className="h-10 px-4 rounded-xl bg-brand-600 hover:bg-brand-500 text-white text-xs font-bold flex items-center gap-2"
                >
                  <Copy className="w-4 h-4" />
                  {copiedLink
                    ? tx({
                        vi: 'Đã sao chép link!',
                        en: 'Link copied!',
                        zh: '已复制链接！',
                      })
                    : tx({
                        vi: 'Sao chép link điểm danh',
                        en: 'Copy check-in link',
                        zh: '复制签到链接',
                      })}
                </button>
                <span className="px-3 py-2 rounded-xl bg-emerald-500/20 text-emerald-200 border border-emerald-400/30 text-xs font-bold flex items-center gap-1.5">
                  <CheckCircle2 className="w-4 h-4" />
                  {tx({
                    vi: `Đã điểm danh: ${liveStats.present + liveStats.late} / ${liveStats.total} SV`,
                    en: `Checked in: ${liveStats.present + liveStats.late} / ${liveStats.total} students`,
                    zh: `已签到：${liveStats.present + liveStats.late} / ${liveStats.total} 名学生`,
                  })}
                </span>
              </div>
              {activeSession.rotateQrSeconds > 0 && (
                <p className="text-xs text-amber-200">
                  {tx({
                    vi: `● QR bảo mật động: tự động đổi mã mỗi ${activeSession.rotateQrSeconds} giây (không gửi ảnh chụp ra ngoài).`,
                    en: `● Dynamic secure QR: auto-rotates every ${activeSession.rotateQrSeconds} seconds (screenshots expire).`,
                    zh: `● 动态安全二维码：每 ${activeSession.rotateQrSeconds} 秒自动刷新（截图外发无效）。`,
                  })}
                </p>
              )}
            </div>

            <div className="bg-white p-4 rounded-3xl shadow-xl shrink-0 text-center">
              {qrDataUrl ? (
                <img
                  src={qrDataUrl}
                  alt={tx({
                    vi: `QR Điểm danh ${activeSession.checkinPin}`,
                    en: `Attendance QR ${activeSession.checkinPin}`,
                    zh: `考勤二维码 ${activeSession.checkinPin}`,
                  })}
                  className="w-56 h-56 sm:w-64 sm:h-64 rounded-xl"
                />
              ) : (
                <div className="w-56 h-56 flex items-center justify-center text-xs text-ink-500">
                  {tx({
                    vi: 'Đang tạo mã QR...',
                    en: 'Generating QR code...',
                    zh: '正在生成二维码...',
                  })}
                </div>
              )}
              <p className="text-[11px] font-bold text-ink-700 mt-2">
                {tx({
                  vi: 'Quét Camera điện thoại để điểm danh',
                  en: 'Scan with phone camera to check in',
                  zh: '使用手机相机扫码签到',
                })}
              </p>
            </div>
          </div>

          <div className="max-w-4xl w-full bg-slate-900/90 border border-white/15 rounded-3xl p-5 shadow-xl space-y-3">
            <h3 className="text-sm font-extrabold text-white">
              {tx({
                vi: `Sinh viên vừa điểm danh thành công (${liveStats.present + liveStats.late})`,
                en: `Recently checked-in students (${liveStats.present + liveStats.late})`,
                zh: `刚刚成功签到的学生（${liveStats.present + liveStats.late}）`,
              })}
            </h3>
            <div className="flex flex-wrap gap-2 max-h-44 overflow-y-auto">
              {records
                .filter((r) => r.checkInSource === 'QR_SCAN')
                .map((r) => (
                  <div
                    key={r.id}
                    className="px-3 py-1.5 rounded-xl bg-slate-800 border border-white/15 text-xs flex items-center gap-2"
                  >
                    <span className="font-bold text-white">{r.studentName}</span>
                    <span className="font-mono text-emerald-300">{r.studentCode}</span>
                  </div>
                ))}
            </div>
          </div>
        </div>
      )}
    </div>
  );
};
