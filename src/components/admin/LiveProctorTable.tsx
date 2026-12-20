import React, { useEffect, useMemo, useRef, useState } from 'react';
import {
  AlertOctagon,
  CheckCircle2,
  Clock,
  Download,
  FileSpreadsheet,
  FileText,
  Mail,
  MapPin,
  MonitorSmartphone,
  Play,
  Plus,
  Printer,
  Radio,
  RefreshCw,
  RotateCcw,
  Search,
  ShieldAlert,
  StopCircle,
  Trash2,
  Upload,
  Users,
  XCircle,
} from 'lucide-react';
import { useTranslation } from '../../i18n';
import type { Exam, ExamAttempt, StudentRosterEntry } from '../../types/exam';
import { exportExamGradebookXlsx } from '../../utils/csvExport';
import { computeChapterMastery } from '../../utils/dynamicQuestionEngine';
import { InfoHint } from '../common/InfoHint';
import { PaginationBar, paginateSlice } from '../common/PaginationBar';
import { GameAvatarBadge } from '../game/GameAvatarBadge';
import { resolveAttemptAvatarId } from '../../utils/examWaitingRoom';
import {
  downloadStudentRosterTemplateXlsx,
  parseStudentRosterXlsx,
} from '../../utils/studentRosterXlsx';

interface LiveProctorTableProps {
  exam: Exam;
  attempts: ExamAttempt[];
  onProctorDecision: (
    attemptId: string,
    decision: 'ACCEPT_KEEP' | 'ACCEPT_COMPENSATE' | 'REJECT',
    extraSeconds?: number,
  ) => void;
  onResetDevice: (attemptId: string) => void;
  onAddBonusTime: (attemptId: string, extraSeconds: number) => void;
  onCloseExamAndSweep: (examId: string) => void;
  onOpenEssayReview: (attemptId: string) => void;
  onResendEmail: (attemptId: string, editedEmail?: string) => void;
  onUpdateRoster?: (examId: string, entries: StudentRosterEntry[]) => void;
  onChangeExamStatus?: (nextStatus: 'WAITING' | 'OPEN') => void;
}

export const LiveProctorTable: React.FC<LiveProctorTableProps> = ({
  exam,
  attempts,
  onProctorDecision,
  onResetDevice,
  onAddBonusTime,
  onCloseExamAndSweep,
  onOpenEssayReview,
  onResendEmail,
  onUpdateRoster,
  onChangeExamStatus,
}) => {
  const { tx, intlLocale } = useTranslation();
  const [tickNow, setTickNow] = useState(Date.now());
  const [editingEmailId, setEditingEmailId] = useState<string | null>(null);
  const [emailDraft, setEmailDraft] = useState('');
  const [showRosterTable, setShowRosterTable] = useState(false);
  const [rosterSearch, setRosterSearch] = useState('');
  const [rosterPage, setRosterPage] = useState(1);
  const [rosterPageSize, setRosterPageSize] = useState(15);
  const [showProctorReportModal, setShowProctorReportModal] = useState(false);
  const [searchQuery, setSearchQuery] = useState('');
  const [filterMode, setFilterMode] = useState<
    'ALL' | 'IN_PROGRESS' | 'LOCKED' | 'SUBMITTED' | 'ALERTS' | 'ABSENT'
  >('ALL');
  const [classFilter, setClassFilter] = useState('ALL');
  const [sortBy, setSortBy] = useState<
    'DEFAULT' | 'CODE' | 'SCORE_DESC' | 'SCORE_ASC' | 'LEAVES_DESC'
  >('DEFAULT');
  const [page, setPage] = useState(1);
  const [pageSize, setPageSize] = useState(15);
  const [rosterNotice, setRosterNotice] = useState<{
    type: 'ok' | 'err';
    text: string;
  } | null>(null);
  const rosterFileRef = useRef<HTMLInputElement | null>(null);

  const rosterEntries = exam.rosterEntries ?? [];

  const handleRosterFileChange = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    e.target.value = '';
    if (!file) return;
    const { entries, errors } = await parseStudentRosterXlsx(file);
    if (entries.length === 0) {
      setRosterNotice({
        type: 'err',
        text:
          errors[0] ||
          tx({
            vi: 'Không đọc được danh sách sinh viên hợp lệ từ file.',
            en: 'Could not read a valid student roster from the file.',
            zh: '无法从文件中读取有效的学生名单。',
          }),
      });
      return;
    }
    onUpdateRoster?.(exam.id, entries);
    setShowRosterTable(true);
    setRosterNotice({
      type: 'ok',
      text:
        errors.length > 0
          ? tx({
              vi: `Đã import ${entries.length} sinh viên (bỏ qua ${errors.length} dòng lỗi: ${errors[0]}).`,
              en: `Imported ${entries.length} students (skipped ${errors.length} invalid rows: ${errors[0]}).`,
              zh: `已导入 ${entries.length} 名学生（跳过 ${errors.length} 条错误行：${errors[0]}）。`,
            })
          : tx({
              vi: `Đã import ${entries.length} sinh viên. Sinh viên vào phòng thi bắt buộc nhập đúng Mã SV, Họ đệm, Tên, Giới tính, Ngày sinh.`,
              en: `Imported ${entries.length} students. Students must enter exact Student ID, Last Name, First Name, Gender, and Date of Birth to join.`,
              zh: `已导入 ${entries.length} 名学生。学生入场时须准确填写学号、姓氏、名字、性别和出生日期。`,
            }),
    });
  };

  const examAttempts = useMemo(
    () => attempts.filter((a) => a.examId === exam.id),
    [attempts, exam.id],
  );
  const lockedQueue = useMemo(
    () => examAttempts.filter((a) => a.status === 'LOCKED'),
    [examAttempts],
  );
  const hasActiveAttempts = useMemo(
    () =>
      examAttempts.some(
        (a) =>
          a.status === 'IN_PROGRESS' ||
          a.status === 'LOCKED' ||
          a.status === 'PAUSED',
      ),
    [examAttempts],
  );

  useEffect(() => {
    if (!hasActiveAttempts) return;
    const id = window.setInterval(() => {
      if (typeof document === 'undefined' || !document.hidden) {
        setTickNow(Date.now());
      }
    }, 1000);
    return () => window.clearInterval(id);
  }, [hasActiveAttempts]);

  const haversineMeters = (lat1: number, lng1: number, lat2: number, lng2: number): number => {
    const R = 6371000;
    const toRad = (deg: number) => (deg * Math.PI) / 180;
    const dLat = toRad(lat2 - lat1);
    const dLng = toRad(lng2 - lng1);
    const a =
      Math.sin(dLat / 2) ** 2 +
      Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng / 2) ** 2;
    return Math.round(R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
  };

  const formatDist = (meters: number): string =>
    meters >= 1000 ? `${(meters / 1000).toFixed(2)} km` : `${meters} m`;

  const FAR_LOCATION_METERS = 200;
  const { distanceByAttemptId, farLocationAttempts } = useMemo(() => {
    const located = examAttempts.filter(
      (a) => typeof a.locationLat === 'number' && typeof a.locationLng === 'number',
    );
    let median: { lat: number; lng: number } | null = null;
    if (located.length >= 2) {
      const lats = located.map((a) => a.locationLat as number).sort((x, y) => x - y);
      const lngs = located.map((a) => a.locationLng as number).sort((x, y) => x - y);
      const mid = Math.floor(lats.length / 2);
      median = { lat: lats[mid], lng: lngs[mid] };
    }
    const distMap = new Map<string, number>();
    if (median) {
      for (const a of located) {
        distMap.set(
          a.id,
          haversineMeters(
            median.lat,
            median.lng,
            a.locationLat as number,
            a.locationLng as number,
          ),
        );
      }
    }
    const farList = examAttempts.filter(
      (a) => (distMap.get(a.id) ?? 0) > FAR_LOCATION_METERS,
    );
    return {
      distanceByAttemptId: distMap,
      farLocationAttempts: farList,
    };
  }, [examAttempts]);

  const isMultiDeviceAttempt = (a: ExamAttempt): boolean =>
    (a.loginDevices?.length ?? 0) > 1 ||
    a.violations.some(
      (v) => v.eventType === 'SECOND_DEVICE_LOGIN' || v.eventType === 'DUPLICATE_LOGIN',
    );
  const multiDeviceAttempts = useMemo(
    () => examAttempts.filter(isMultiDeviceAttempt),
    [examAttempts],
  );

  const joinedCodeSet = useMemo(
    () => new Set(examAttempts.map((a) => a.studentCode.trim().toUpperCase())),
    [examAttempts],
  );
  const absentRosterStudents = useMemo(
    () =>
      rosterEntries.filter(
        (entry) => !joinedCodeSet.has(entry.studentCode.trim().toUpperCase()),
      ),
    [rosterEntries, joinedCodeSet],
  );
  const classOptions = useMemo(
    () =>
      Array.from(
        new Set(examAttempts.map((a) => a.className.trim()).filter(Boolean)),
      ).sort((a, b) => a.localeCompare(b, intlLocale)),
    [examAttempts, intlLocale],
  );

  const normalizedSearch = searchQuery.trim().toLowerCase();
  const filteredAttemptsRaw = useMemo(
    () =>
      examAttempts.filter((a) => {
        if (filterMode === 'IN_PROGRESS' && a.status !== 'IN_PROGRESS' && a.status !== 'LOCKED') {
          return false;
        }
        if (filterMode === 'LOCKED' && a.status !== 'LOCKED') {
          return false;
        }
        if (
          filterMode === 'SUBMITTED' &&
          a.status !== 'SUBMITTED' &&
          a.status !== 'AUTO_SUBMITTED'
        ) {
          return false;
        }
        if (
          filterMode === 'ALERTS' &&
          !isMultiDeviceAttempt(a) &&
          (distanceByAttemptId.get(a.id) ?? 0) <= FAR_LOCATION_METERS &&
          !a.aiFlag
        ) {
          return false;
        }
        if (classFilter !== 'ALL' && a.className.trim() !== classFilter) {
          return false;
        }
        if (!normalizedSearch) return true;
        return (
          a.studentCode.toLowerCase().includes(normalizedSearch) ||
          a.studentName.toLowerCase().includes(normalizedSearch) ||
          a.className.toLowerCase().includes(normalizedSearch)
        );
      }),
    [examAttempts, filterMode, distanceByAttemptId, classFilter, normalizedSearch],
  );

  const filteredAttempts = useMemo(() => {
    if (sortBy === 'CODE') {
      return [...filteredAttemptsRaw].sort((a, b) =>
        a.studentCode.localeCompare(b.studentCode, intlLocale),
      );
    }
    if (sortBy === 'SCORE_DESC') {
      return [...filteredAttemptsRaw].sort((a, b) => b.scale10Score - a.scale10Score);
    }
    if (sortBy === 'SCORE_ASC') {
      return [...filteredAttemptsRaw].sort((a, b) => a.scale10Score - b.scale10Score);
    }
    if (sortBy === 'LEAVES_DESC') {
      return [...filteredAttemptsRaw].sort(
        (a, b) => b.leaveCount - a.leaveCount || b.totalAwaySeconds - a.totalAwaySeconds,
      );
    }
    return filteredAttemptsRaw;
  }, [filteredAttemptsRaw, sortBy, intlLocale]);

  const { pageItems: pagedAttempts, safePage } = paginateSlice(
    filteredAttempts,
    page,
    pageSize,
  );

  const filteredAbsentRoster = useMemo(
    () =>
      absentRosterStudents.filter((st) =>
        !normalizedSearch
          ? true
          : st.studentCode.toLowerCase().includes(normalizedSearch) ||
            `${st.lastName} ${st.firstName}`.toLowerCase().includes(normalizedSearch),
      ),
    [absentRosterStudents, normalizedSearch],
  );
  const { pageItems: pagedAbsentRoster, safePage: safeAbsentPage } = paginateSlice(
    filteredAbsentRoster,
    page,
    pageSize,
  );

  const normalizedRosterSearch = rosterSearch.trim().toLowerCase();
  const filteredRosterList = useMemo(
    () =>
      rosterEntries.filter((st) =>
        !normalizedRosterSearch
          ? true
          : st.studentCode.toLowerCase().includes(normalizedRosterSearch) ||
            `${st.lastName} ${st.firstName}`.toLowerCase().includes(normalizedRosterSearch),
      ),
    [rosterEntries, normalizedRosterSearch],
  );
  const { pageItems: pagedRosterList, safePage: safeRosterPage } = paginateSlice(
    filteredRosterList,
    rosterPage,
    rosterPageSize,
  );

  const countInProgress = examAttempts.filter((a) => a.status === 'IN_PROGRESS').length;
  const countLocked = lockedQueue.length;
  const countAiFlagged = examAttempts.filter((a) => a.aiFlag).length;
  const countSubmitted = examAttempts.filter(
    (a) => a.status === 'SUBMITTED' || a.status === 'AUTO_SUBMITTED',
  ).length;

  const getWaitSeconds = (a: ExamAttempt) => {
    if (!a.lockedAt) return a.lockedWaitSeconds;
    return (
      a.lockedWaitSeconds +
      Math.max(0, Math.round((tickNow - new Date(a.lockedAt).getTime()) / 1000))
    );
  };

  return (
    <div className="space-y-5">
      {exam.status === 'WAITING' && onChangeExamStatus && (
        <div className="bg-indigo-50 border border-indigo-200 rounded-2xl p-4 space-y-3 shadow-soft">
          <div className="flex flex-wrap items-center justify-between gap-3">
            <div className="space-y-0.5">
              <div className="flex items-center gap-2 text-sm font-extrabold text-indigo-950">
                <Radio className="w-4 h-4 text-emerald-600 animate-pulse shrink-0" />
                <span>
                  {tx({
                    vi: `Phòng chờ Điểm danh đang mở (${countInProgress} sinh viên đã có mặt, chưa phát đề)`,
                    en: `Check-in Lobby is open (${countInProgress} students checked in, questions hidden)`,
                    zh: `考前签到候考室已开启（${countInProgress} 名学生已入场，尚未发卷）`,
                  })}
                </span>
              </div>
              <p className="text-xs text-indigo-800">
                {tx({
                  vi: 'Sinh viên đang ở Phòng chờ để đối chiếu danh sách & GPS (chưa thấy câu hỏi và chưa tính giờ). Khi cả lớp đã vào đủ, bấm nút bên phải để phát đề và bắt đầu đếm giờ đồng loạt.',
                  en: 'Students are in the Lobby for roster & GPS verification (questions are hidden and timer has not started). Once everyone is ready, click the button on the right to release the exam and start all timers together.',
                  zh: '学生目前在候考室进行名单与 GPS 核验（暂不可见试题且尚未开始计时）。全班到齐后，点击右侧按钮统一发卷并同步开始计时。',
                })}
              </p>
            </div>
            <button
              type="button"
              onClick={() => onChangeExamStatus('OPEN')}
              className="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold flex items-center gap-1.5 shadow-sm transition shrink-0"
            >
              <Play className="w-4 h-4" />
              <span>
                {tx({
                  vi: 'Phát đề & Bắt đầu tính giờ đồng loạt',
                  en: 'Release Exam & Start All Timers',
                  zh: '统一发卷并同步开始计时',
                })}
              </span>
            </button>
          </div>
          {examAttempts.filter(
            (a) =>
              a.status === 'IN_PROGRESS' ||
              a.status === 'PAUSED' ||
              a.status === 'LOCKED',
          ).length > 0 && (
            <div className="flex flex-wrap gap-2 pt-2 border-t border-indigo-200/70 max-h-40 overflow-y-auto">
              {examAttempts
                .filter(
                  (a) =>
                    a.status === 'IN_PROGRESS' ||
                    a.status === 'PAUSED' ||
                    a.status === 'LOCKED',
                )
                .slice(0, 60)
                .map((a) => (
                  <div
                    key={a.id}
                    className="inline-flex items-center gap-2 px-2.5 py-1.5 rounded-xl bg-white border border-indigo-200 shadow-2xs text-xs font-bold text-indigo-950"
                  >
                    <GameAvatarBadge
                      avatarId={resolveAttemptAvatarId(a)}
                      size="sm"
                    />
                    <span className="truncate max-w-[140px]">{a.studentName}</span>
                    <span className="text-[10px] font-mono text-indigo-600">
                      {a.studentCode}
                    </span>
                  </div>
                ))}
            </div>
          )}
        </div>
      )}

      {/* Live Status Summary Cards */}
      <div className="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div className="bg-white rounded-xl border border-slate-200 p-3.5 shadow-soft">
          <div className="text-[11px] font-bold text-support-700 uppercase flex items-center gap-1">
            <span>
              {exam.status === 'WAITING'
                ? tx({ vi: 'Đang ở phòng chờ', en: 'In Lobby', zh: '候考中' })
                : tx({ vi: 'Đang làm bài', en: 'In Progress', zh: '答题中' })}
            </span>
            <InfoHint
              title={tx({
                vi: 'Thí sinh đang làm bài bình thường',
                en: 'Active Candidates',
                zh: '正常答题中的考生',
              })}
              text={tx({
                vi: 'Số lượng sinh viên đã nhập mã PIN vào phòng thi và đang làm bài trên màn hình.',
                en: 'Number of students who entered the room PIN and are currently taking the exam.',
                zh: '已输入考场 PIN 码并正在屏幕上作答的学生人数。',
              })}
            />
          </div>
          <div className="text-2xl font-mono font-extrabold text-ink-900 mt-1">
            {countInProgress}
          </div>
        </div>
        <div className="bg-white rounded-xl border border-rose-200 p-3.5 shadow-soft">
          <div className="text-[11px] font-bold text-rose-700 uppercase flex items-center gap-1">
            <span>{tx({ vi: 'Khóa chờ duyệt (LOCKED)', en: 'Locked Queue', zh: '已锁定待审批' })}</span>
            <InfoHint
              title={tx({
                vi: 'Sinh viên bị tạm khóa do rời màn hình',
                en: 'Locked Due to Screen Leaves',
                zh: '因切屏暂被锁定的学生',
              })}
              text={tx({
                vi: '• Khi sinh viên thoát khỏi màn hình thi vượt quá số lần hoặc số giây cho phép, bài thi sẽ tự khóa lại.\n• Sinh viên sẽ xuất hiện ngay ở bảng đỏ bên dưới để thầy/cô xem giải trình và quyết định cho thi tiếp hay thu bài.',
                en: '• When a student leaves the exam screen beyond allowed limits, the attempt locks automatically.\n• They appear in the red queue below so you can review their explanation and approve or collect the paper.',
                zh: '• 当学生离开考试界面的次数或时长超过允许上限时，答卷将自动锁定。\n• 被锁定的学生会显示在下方红色待批队列中，供教师查看说明并决定继续答题或强制交卷。',
              })}
            />
          </div>
          <div className="text-2xl font-mono font-extrabold text-rose-700 mt-1">
            {countLocked}
          </div>
        </div>
        <div className="bg-white rounded-xl border border-amber-200 p-3.5 shadow-soft">
          <div className="text-[11px] font-bold text-amber-700 uppercase flex items-center gap-1">
            <span>{tx({ vi: 'Cờ nghi vấn AI / Máy 2', en: 'AI / 2nd Device Flags', zh: 'AI / 多设备预警' })}</span>
            <InfoHint
              title={tx({
                vi: 'Cảnh báo dấu hiệu gian lận',
                en: 'Integrity Anomaly Alerts',
                zh: '作弊嫌疑预警',
              })}
              text={tx({
                vi: '• Đếm số bài bị hệ thống gắn cờ nghi ngờ (dính bẫy ChatGPT/AI Honeypot hoặc có dấu hiệu đăng nhập từ máy/trình duyệt thứ hai).\n• Thầy/cô bấm vào nút "Cảnh báo" ở bảng dưới để lọc nhanh các em này.',
                en: '• Counts attempts flagged for AI Honeypot triggers or multi-device/multi-browser logins.\n• Click the "Alerts" filter below to quickly inspect flagged candidates.',
                zh: '• 统计触发 AI 蜜罐陷阱或检测到多设备/多浏览器登录的答卷数量。\n• 点击下方“预警”筛选按钮即可快速排查这些考生。',
              })}
            />
          </div>
          <div className="text-2xl font-mono font-extrabold text-amber-700 mt-1">
            {countAiFlagged}
          </div>
        </div>
        <div className="bg-white rounded-xl border border-brand-200 p-3.5 shadow-soft">
          <div className="text-[11px] font-bold text-brand-700 uppercase flex items-center gap-1">
            <span>{tx({ vi: 'Đã nộp / Thu bài', en: 'Submitted / Collected', zh: '已交卷 / 已收卷' })}</span>
            <InfoHint
              title={tx({
                vi: 'Bài thi đã hoàn tất',
                en: 'Completed Submissions',
                zh: '已完成答卷',
              })}
              text={tx({
                vi: 'Bao gồm các sinh viên đã bấm Nộp bài, hết giờ tự thu hoặc bị giảng viên bấm Reject (Thu bài).',
                en: 'Includes students who clicked Submit, timed out automatically, or were collected via Reject.',
                zh: '包含主动交卷、超时自动收卷以及教师点击拒绝强制收卷的学生。',
              })}
            />
          </div>
          <div className="text-2xl font-mono font-extrabold text-brand-700 mt-1">
            {countSubmitted}
          </div>
        </div>
      </div>

      {/* Exam Control Bar */}
      <div className="bg-white rounded-xl border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-3 shadow-soft">
        <div className="flex items-center gap-2 text-xs text-ink-700 flex-wrap">
          <RefreshCw className="w-4 h-4 text-support-600 animate-spin shrink-0" />
          <span className="inline-flex items-center gap-1 flex-wrap">
            <span>{tx({ vi: 'Live Sync đang chạy • PIN phòng thi:', en: 'Live Sync Active • Room PIN:', zh: '实时同步运行中 • 考场 PIN：' })}</span>
            <strong className="font-mono text-brand-700">{exam.roomPin}</strong>
            <InfoHint
              title={tx({ vi: 'PIN phòng thi (6 số)', en: 'Room PIN (6 digits)', zh: '考场 PIN 码（6位数字）' })}
              text={tx({
                vi: '• Mã gồm 6 chữ số để thầy/cô đọc hoặc chiếu lên bảng.\n• Sinh viên mở trang web thi, nhập mã này kèm Họ tên, MSSV, Ngày sinh để vào đúng ca thi.',
                en: '• 6-digit code to announce or project on the board.\n• Students open the exam portal and enter this PIN with their Name, Student ID, and DOB to join.',
                zh: '• 6 位数字代码，供教师口头播报或投影展示。\n• 学生打开考试页面，输入此 PIN 码及姓名、学号、出生日期即可进入对应场次。',
              })}
            />
            <span>{tx({ vi: '• PIN cứu hộ:', en: '• Rescue PIN:', zh: '• 应急解锁 PIN：' })}</span>
            <strong className="font-mono">{exam.unlockPin}</strong>
            <InfoHint
              title={tx({ vi: 'PIN cứu hộ (Mở khóa tại chỗ)', en: 'Rescue PIN (On-site Unlock)', zh: '应急解锁 PIN（现场解锁）' })}
              text={tx({
                vi: '• Mã bí mật chỉ giảng viên giữ (không công khai).\n• Nếu máy giám sát mất mạng hoặc sinh viên ngồi ngay bàn đầu bị khóa màn hình (VD: lỡ chạm nhầm thông báo), thầy/cô chỉ cần nhập mã này ngay trên điện thoại/máy của em đó để mở khóa thi tiếp tức thì.',
                en: '• Secret code kept by the instructor only.\n• If the proctor device loses connection or a student is accidentally locked, enter this code directly on their screen to unlock immediately.',
                zh: '• 仅教师保管的私密代码（请勿公开）。\n• 若监考端断网或学生误触锁屏，教师可直接在学生设备上输入此代码立即解锁继续考试。',
              })}
            />
          </span>
        </div>
        <div className="flex flex-wrap items-center gap-2">
          {exam.status === 'DRAFT' && onChangeExamStatus && (
            <>
              <button
                type="button"
                onClick={() => onChangeExamStatus('WAITING')}
                className="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-sm transition"
              >
                <Radio className="w-3.5 h-3.5" />
                <span>{tx({ vi: 'Mở Phòng chờ Điểm danh', en: 'Open Check-in Lobby', zh: '开启签到候考室' })}</span>
              </button>
              <button
                type="button"
                onClick={() => onChangeExamStatus('OPEN')}
                className="px-3.5 py-2 rounded-xl bg-support-600 hover:bg-support-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-sm transition"
              >
                <Play className="w-3.5 h-3.5" />
                <span>{tx({ vi: 'Mở đề thi ngay', en: 'Open Exam Now', zh: '立即开放答题' })}</span>
              </button>
            </>
          )}
          {exam.status === 'OPEN' && onChangeExamStatus && (
            <button
              type="button"
              onClick={() => onChangeExamStatus('WAITING')}
              className="px-3.5 py-2 rounded-xl border border-indigo-200 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold flex items-center gap-1.5 transition"
              title={tx({
                vi: 'Đưa các sinh viên chưa làm bài về Phòng chờ điểm danh trước khi phát đề đồng loạt',
                en: 'Hold incoming students in the Check-in Lobby before releasing questions simultaneously',
                zh: '在统一发卷前将尚未答题的学生留在签到候考室',
              })}
            >
              <Radio className="w-3.5 h-3.5" />
              <span>{tx({ vi: 'Chuyển sang Phòng chờ (Giữ SV tại Lobby)', en: 'Switch to Lobby (Hold Students)', zh: '切换至候考室（暂留考生）' })}</span>
            </button>
          )}
          {(countInProgress + countLocked) > 0 && (
            <>
              <button
                type="button"
                onClick={() => {
                  const activeTargets = examAttempts.filter(
                    (a) => a.status === 'IN_PROGRESS' || a.status === 'LOCKED' || a.status === 'PAUSED',
                  );
                  if (
                    !window.confirm(
                      tx({
                        vi: `Cộng thêm +2 phút (120s) cho toàn bộ ${activeTargets.length} sinh viên đang thi trong ca?`,
                        en: `Add +2 minutes (120s) to all ${activeTargets.length} active students in this shift?`,
                        zh: `确定为本场所有 ${activeTargets.length} 名正在考试的学生统一加时 +2 分钟（120秒）吗？`,
                      }),
                    )
                  )
                    return;
                  for (const a of activeTargets) {
                    onAddBonusTime(a.id, 120);
                  }
                }}
                className="px-3 py-2 rounded-xl border border-brand-200 bg-brand-50 hover:bg-brand-100 text-brand-700 text-xs font-bold flex items-center gap-1 transition"
                title={tx({
                  vi: 'Cộng thêm 2 phút cho tất cả thí sinh đang làm bài (hữu ích khi rớt mạng cả lớp)',
                  en: 'Add 2 bonus minutes for all active candidates (useful for room-wide network drops)',
                  zh: '为所有答题中的考生加时 2 分钟（适合全班断网补时）',
                })}
              >
                <Clock className="w-3.5 h-3.5" />
                <span>{tx({ vi: '+2p cả ca', en: '+2m All', zh: '全员 +2分' })}</span>
              </button>
              <button
                type="button"
                onClick={() => {
                  const activeTargets = examAttempts.filter(
                    (a) => a.status === 'IN_PROGRESS' || a.status === 'LOCKED' || a.status === 'PAUSED',
                  );
                  if (
                    !window.confirm(
                      tx({
                        vi: `Cộng thêm +5 phút (300s) cho toàn bộ ${activeTargets.length} sinh viên đang thi trong ca?`,
                        en: `Add +5 minutes (300s) to all ${activeTargets.length} active students in this shift?`,
                        zh: `确定为本场所有 ${activeTargets.length} 名正在考试的学生统一加时 +5 分钟（300秒）吗？`,
                      }),
                    )
                  )
                    return;
                  for (const a of activeTargets) {
                    onAddBonusTime(a.id, 300);
                  }
                }}
                className="px-3 py-2 rounded-xl border border-brand-200 bg-brand-50 hover:bg-brand-100 text-brand-700 text-xs font-bold flex items-center gap-1 transition"
                title={tx({
                  vi: 'Cộng thêm 5 phút cho tất cả thí sinh đang làm bài',
                  en: 'Add 5 bonus minutes for all active candidates',
                  zh: '为所有答题中的考生加时 5 分钟',
                })}
              >
                <Clock className="w-3.5 h-3.5" />
                <span>{tx({ vi: '+5p cả ca', en: '+5m All', zh: '全员 +5分' })}</span>
              </button>
            </>
          )}
          <button
            type="button"
            onClick={() => setShowProctorReportModal(true)}
            className="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:border-brand-400 text-ink-800 text-xs font-bold flex items-center gap-1.5 transition"
          >
            <Printer className="w-4 h-4 text-brand-600" />
            <span>{tx({ vi: 'Biên bản Coi thi (A4)', en: 'Proctor Report (A4)', zh: '监考记录表 (A4)' })}</span>
          </button>
          <button
            type="button"
            onClick={() => {
              void exportExamGradebookXlsx(
                exam,
                attempts,
                computeChapterMastery(attempts, exam.id),
              );
            }}
            className="px-3.5 py-2 rounded-xl border border-support-300 bg-support-50 hover:bg-support-100 text-support-800 text-xs font-bold flex items-center gap-1.5 transition"
          >
            <FileSpreadsheet className="w-4 h-4" />
            <span>{tx({ vi: 'Xuất Bảng điểm (.xlsx)', en: 'Export Gradebook (.xlsx)', zh: '导出成绩单 (.xlsx)' })}</span>
          </button>
          <button
            type="button"
            disabled={exam.status === 'CLOSED'}
            onClick={() => {
              const activeCount = countInProgress + countLocked;
              const msg =
                activeCount > 0
                  ? tx({
                      vi: `Hiện còn ${activeCount} thí sinh đang làm bài/chờ duyệt. Xác nhận KẾT THÚC ca thi, thu toàn bộ bài đang làm và gửi Email tổng hợp?`,
                      en: `${activeCount} candidates are still active/locked. Confirm END shift, collect all active papers, and email the summary?`,
                      zh: `当前仍有 ${activeCount} 名考生正在答题或待批。确定结束本场考试、统一收卷并发送汇总邮件吗？`,
                    })
                  : tx({
                      vi: 'Xác nhận KẾT THÚC ca thi này và gửi bảng điểm tổng hợp về Email giảng viên?',
                      en: 'Confirm END this exam shift and email the summary gradebook to the instructor?',
                      zh: '确定结束本场考试并将汇总成绩单发送至教师邮箱吗？',
                    });
              if (!window.confirm(msg)) return;
              onCloseExamAndSweep(exam.id);
            }}
            className="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 disabled:bg-slate-300 text-white text-xs font-bold flex items-center gap-1.5 shadow-sm transition"
          >
            <StopCircle className="w-4 h-4" />
            <span>
              {exam.status === 'CLOSED'
                ? tx({
                    vi: 'Ca thi đã đóng & Gửi Email tổng hợp',
                    en: 'Shift Closed & Summary Emailed',
                    zh: '考场已关闭并已发送汇总邮件',
                  })
                : tx({
                    vi: 'Kết thúc Ca thi (Sweeper thu bài treo + Gửi Email Tổng hợp)',
                    en: 'End Shift (Sweep Active Papers + Email Summary)',
                    zh: '结束考场（自动收卷 + 发送汇总邮件）',
                  })}
            </span>
            <InfoHint
              title={tx({
                vi: 'Kết thúc Ca thi & Thu bài hàng loạt',
                en: 'End Shift & Batch Paper Sweep',
                zh: '结束考试与批量收卷',
              })}
              text={tx({
                vi: '• Đóng phòng thi không cho ai vào thêm.\n• Tự động gom toàn bộ bài sinh viên đang làm dở hoặc đang bị khóa (không mất dữ liệu đã chọn).\n• Tính điểm tổng hợp cả lớp và gửi tự động về Email giảng viên.',
                en: '• Closes the room to new entries.\n• Automatically sweeps all in-progress or locked attempts without losing saved answers.\n• Computes final scores and emails the gradebook summary to the instructor.',
                zh: '• 关闭考场，禁止新考生进入。\n• 自动收取所有进行中或已锁定的答卷（已选答案不会丢失）。\n• 汇总全班成绩并自动发送至教师邮箱。',
              })}
            />
          </button>
        </div>
      </div>

      {/* Student Roster Import & Verification Card */}
      <div className="bg-white rounded-xl border border-slate-200 p-4 space-y-3 shadow-soft">
        <div className="flex flex-wrap items-center justify-between gap-2.5">
          <div className="space-y-0.5">
            <div className="flex items-center gap-2 text-xs font-extrabold text-ink-900 flex-wrap">
              <Users className="w-4 h-4 text-brand-600" />
              <span>{tx({ vi: 'Danh sách Sinh viên Ca thi (Xác thực thông tin khi vào phòng)', en: 'Shift Student Roster (Entry Verification)', zh: '本场考生名单（入场信息核验）' })}</span>
              <InfoHint
                title={tx({
                  vi: 'Khóa phòng theo Danh sách lớp Excel',
                  en: 'Lock Exam Room by Excel Roster',
                  zh: '按 Excel 班级名单锁定考场',
                })}
                text={tx({
                  vi: '• Bấm "Tải mẫu Excel" -> điền danh sách lớp -> bấm "Import Danh sách SV".\n• Khi đã import, sinh viên phải nhập đúng Mã SV, Họ đệm, Tên, Giới tính, Ngày sinh thì hệ thống mới cho vào thi (ngăn hoàn toàn người lạ hoặc thi hộ).\n• Có sẵn mục lọc "Chưa vào thi" để thầy/cô điểm danh vắng thi tức thì.',
                  en: '• Click "Download Excel Template" -> fill in the class list -> click "Import Roster".\n• Once imported, students must enter matching Student ID, Last Name, First Name, Gender, and Date of Birth to enter (prevents impersonation).\n• Use the "Absent" filter tab to track missing students instantly.',
                  zh: '• 点击“下载 Excel 模板” -> 填写班级名单 -> 点击“导入学生名单”。\n• 导入后，学生须准确填写学号、姓氏、名字、性别与出生日期方可入场（有效防止代考或无关人员误入）。\n• 可使用“未入场”筛选标签实时点名缺考学生。',
                })}
              />
              {rosterEntries.length > 0 ? (
                <span className="px-2 py-0.5 rounded-full bg-support-50 text-support-700 border border-support-200 text-[11px] font-bold">
                  {tx({
                    vi: `${rosterEntries.length} SV • Bắt buộc khớp`,
                    en: `${rosterEntries.length} students • Strict match`,
                    zh: `${rosterEntries.length} 人 • 严格核验`,
                  })}
                </span>
              ) : (
                <span className="px-2 py-0.5 rounded-full bg-slate-100 text-ink-600 text-[11px] font-semibold">
                  {tx({
                    vi: 'Chưa import (tự do theo PIN)',
                    en: 'Not imported (open via PIN)',
                    zh: '未导入名单（凭 PIN 自由入场）',
                  })}
                </span>
              )}
            </div>
            <p className="text-[11px] text-ink-500">
              {tx({
                vi: 'Import file Excel/CSV theo đúng các cột: ',
                en: 'Import Excel/CSV matching exact columns: ',
                zh: '请按以下列顺序导入 Excel/CSV 文件：',
              })}
              <strong>
                {tx({
                  vi: 'STT | Mã sinh viên | Họ đệm | Tên | Giới tính | Ngày sinh',
                  en: 'No. | Student ID | Last/Middle Name | First Name | Gender | Date of Birth',
                  zh: '序号 | 学号 | 姓氏 | 名字 | 性别 | 出生日期',
                })}
              </strong>.{' '}
              {tx({
                vi: 'Khi đã import, sinh viên phải nhập chính xác các thông tin này mới được vào phòng thi.',
                en: 'Once imported, students must enter these exact details to enter the exam room.',
                zh: '导入后，学生必须准确输入以上信息方可进入考场。',
              })}
            </p>
          </div>
          <div className="flex flex-wrap items-center gap-2">
            <input
              ref={rosterFileRef}
              type="file"
              accept=".xlsx,.xls,.csv"
              onChange={handleRosterFileChange}
              className="hidden"
            />
            <button
              type="button"
              onClick={() => {
                void downloadStudentRosterTemplateXlsx(exam.title);
              }}
              className="h-8 px-3 rounded-lg border border-slate-200 bg-white hover:border-brand-300 text-ink-700 text-xs font-bold flex items-center gap-1.5"
            >
              <Download className="w-3.5 h-3.5" />{' '}
              {tx({ vi: 'Tải mẫu Excel', en: 'Download Template', zh: '下载 Excel 模板' })}
            </button>
            <button
              type="button"
              onClick={() => rosterFileRef.current?.click()}
              className="h-8 px-3 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold flex items-center gap-1.5"
            >
              <Upload className="w-3.5 h-3.5" />{' '}
              {tx({ vi: 'Import Danh sách SV', en: 'Import Roster', zh: '导入学生名单' })}
            </button>
            {rosterEntries.length > 0 && (
              <>
                <button
                  type="button"
                  onClick={() => setShowRosterTable((v) => !v)}
                  className="h-8 px-3 rounded-lg border border-brand-200 bg-brand-50 text-brand-700 text-xs font-bold"
                >
                  {showRosterTable
                    ? tx({ vi: 'Ẩn danh sách', en: 'Hide Roster', zh: '隐藏名单' })
                    : tx({
                        vi: `Xem danh sách (${rosterEntries.length})`,
                        en: `View Roster (${rosterEntries.length})`,
                        zh: `查看名单 (${rosterEntries.length})`,
                      })}
                </button>
                <button
                  type="button"
                  onClick={() => {
                    if (
                      !window.confirm(
                        tx({
                          vi: 'Xóa toàn bộ danh sách sinh viên của ca thi này?',
                          en: 'Remove the entire student roster for this shift?',
                          zh: '确定清空本场考试的全部学生名单吗？',
                        }),
                      )
                    )
                      return;
                    onUpdateRoster?.(exam.id, []);
                    setShowRosterTable(false);
                    setRosterNotice({
                      type: 'ok',
                      text: tx({
                        vi: 'Đã xóa danh sách sinh viên của ca thi.',
                        en: 'Cleared the student roster for this shift.',
                        zh: '已清空本场考试的学生名单。',
                      }),
                    });
                  }}
                  className="h-8 px-2.5 rounded-lg border border-rose-200 bg-rose-50 text-rose-700 text-xs font-bold flex items-center gap-1"
                >
                  <Trash2 className="w-3.5 h-3.5" /> {tx({ vi: 'Xóa', en: 'Clear', zh: '清空' })}
                </button>
              </>
            )}
          </div>
        </div>

        {rosterNotice && (
          <div
            className={`px-3 py-2 rounded-lg text-xs font-semibold ${
              rosterNotice.type === 'ok'
                ? 'bg-support-50 text-support-800 border border-support-200'
                : 'bg-rose-50 text-rose-700 border border-rose-200'
            }`}
          >
            {rosterNotice.text}
          </div>
        )}

        {showRosterTable && rosterEntries.length > 0 && (
          <div className="space-y-2.5">
            <div className="relative max-w-xs">
              <Search className="w-3.5 h-3.5 text-ink-400 absolute left-3 top-1/2 -translate-y-1/2" />
              <input
                type="text"
                value={rosterSearch}
                onChange={(e) => {
                  setRosterSearch(e.target.value);
                  setRosterPage(1);
                }}
                placeholder={tx({
                  vi: 'Tìm MSSV hoặc Họ tên trong danh sách...',
                  en: 'Search Student ID or Name in roster...',
                  zh: '在名单中搜索学号或姓名...',
                })}
                className="w-full h-8 pl-8 pr-3 rounded-lg border border-slate-200 bg-white text-xs"
              />
            </div>
            <div className="overflow-auto border border-slate-200 rounded-xl">
              <table className="w-full text-left text-xs">
                <thead className="bg-slate-50 text-[11px] font-bold text-ink-600 sticky top-0 border-b border-slate-200">
                  <tr>
                    <th className="px-3 py-2">{tx({ vi: 'STT', en: 'No.', zh: '序号' })}</th>
                    <th className="px-3 py-2">{tx({ vi: 'Mã sinh viên', en: 'Student ID', zh: '学号' })}</th>
                    <th className="px-3 py-2">{tx({ vi: 'Họ đệm', en: 'Last / Middle Name', zh: '姓氏' })}</th>
                    <th className="px-3 py-2">{tx({ vi: 'Tên', en: 'First Name', zh: '名字' })}</th>
                    <th className="px-3 py-2">{tx({ vi: 'Giới tính', en: 'Gender', zh: '性别' })}</th>
                    <th className="px-3 py-2">{tx({ vi: 'Ngày sinh', en: 'Date of Birth', zh: '出生日期' })}</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100">
                  {pagedRosterList.map((st, idx) => (
                    <tr key={st.studentCode} className="hover:bg-slate-50/70">
                      <td className="px-3 py-1.5 text-ink-500">
                        {(safeRosterPage - 1) * rosterPageSize + idx + 1}
                      </td>
                      <td className="px-3 py-1.5 font-mono font-bold text-brand-700">{st.studentCode}</td>
                      <td className="px-3 py-1.5 text-ink-800">{st.lastName}</td>
                      <td className="px-3 py-1.5 font-semibold text-ink-900">{st.firstName}</td>
                      <td className="px-3 py-1.5 text-ink-700">{st.gender}</td>
                      <td className="px-3 py-1.5 font-mono text-ink-700">{st.dob}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
            <PaginationBar
              currentPage={safeRosterPage}
              totalItems={filteredRosterList.length}
              pageSize={rosterPageSize}
              onPageChange={setRosterPage}
              onPageSizeChange={setRosterPageSize}
              pageSizeOptions={[15, 30, 50]}
              itemLabel={tx({
                vi: 'sinh viên trong danh sách',
                en: 'students in roster',
                zh: '名名单学生',
              })}
            />
          </div>
        )}
      </div>

      {/* Prominent LOCKED Instructor Approval Queue */}
      {lockedQueue.length > 0 && (
        <div className="bg-rose-50 border-2 border-rose-300 rounded-2xl p-4 space-y-3">
          <div className="flex flex-wrap items-center justify-between gap-2.5">
            <div className="flex items-center gap-2 text-rose-900 font-bold text-sm flex-wrap">
              <AlertOctagon className="w-5 h-5 text-rose-600 shrink-0" />
              <span>
                {tx({
                  vi: `Hàng đợi Phê duyệt Sinh viên Vượt ngưỡng (${lockedQueue.length} thí sinh đang chờ quyết định)`,
                  en: `Violation Approval Queue (${lockedQueue.length} locked candidates awaiting decision)`,
                  zh: `越限锁定审批队列（${lockedQueue.length} 名考生等待处理）`,
                })}
              </span>
              <InfoHint
                title={tx({
                  vi: 'Hướng dẫn xử lý 3 nút Phê duyệt',
                  en: 'How the 3 Approval Actions Work',
                  zh: '3 个审批按钮操作说明',
                })}
                text={tx({
                  vi: '• Accept (Giữ giờ): Mở khóa cho sinh viên làm bài tiếp nhưng đồng hồ vẫn trừ thời gian đã chờ.\n• Accept + Bù giờ: Mở khóa và cộng trả lại đúng số giây sinh viên vừa ngồi chờ (nên dùng nếu lỗi mạng/lỗi khách quan).\n• Reject (Thu bài): Chấm dứt bài làm ngay lập tức, thu điểm hiện có và gửi Email kết quả.',
                  en: '• Accept (Keep Clock): Unlock the student without refunding wait time.\n• Accept + Compensate: Unlock and refund the exact seconds spent waiting (recommended for network/accidental glitches).\n• Reject (Collect): End the attempt immediately, grade current answers, and send the score email.',
                  zh: '• 批准（保留计时）：解锁让学生继续答题，但等待时间仍计入消耗。\n• 批准 + 补时：解锁并返还等待期间消耗的秒数（适合网络故障或误触）。\n• 拒绝（强制收卷）：立即终止答题，按现有答案评分并发送成绩邮件。',
                })}
              />
            </div>
            {lockedQueue.length > 1 && (
              <div className="flex flex-wrap items-center gap-2">
                <button
                  type="button"
                  onClick={() => {
                    if (
                      !window.confirm(
                        tx({
                          vi: `Mở khóa toàn bộ ${lockedQueue.length} thí sinh đang bị khóa và cộng bù thời gian chờ?`,
                          en: `Unlock all ${lockedQueue.length} locked candidates and refund their wait time?`,
                          zh: `确定解锁全部 ${lockedQueue.length} 名被锁定考生并返还等待时间吗？`,
                        }),
                      )
                    )
                      return;
                    for (const a of lockedQueue) {
                      onProctorDecision(a.id, 'ACCEPT_COMPENSATE', getWaitSeconds(a));
                    }
                  }}
                  className="px-3 py-1.5 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold flex items-center gap-1 shadow-xs"
                >
                  <Clock className="w-3.5 h-3.5" />
                  <span>
                    {tx({
                      vi: `Mở khóa tất cả + Bù giờ (${lockedQueue.length})`,
                      en: `Unlock All + Compensate (${lockedQueue.length})`,
                      zh: `全部解锁 + 补时 (${lockedQueue.length})`,
                    })}
                  </span>
                </button>
                <button
                  type="button"
                  onClick={() => {
                    if (
                      !window.confirm(
                        tx({
                          vi: `Mở khóa toàn bộ ${lockedQueue.length} thí sinh đang bị khóa (không bù giờ)?`,
                          en: `Unlock all ${lockedQueue.length} locked candidates (keep clock)?`,
                          zh: `确定解锁全部 ${lockedQueue.length} 名被锁定考生（不补时）吗？`,
                        }),
                      )
                    )
                      return;
                    for (const a of lockedQueue) {
                      onProctorDecision(a.id, 'ACCEPT_KEEP');
                    }
                  }}
                  className="px-3 py-1.5 rounded-lg bg-support-600 hover:bg-support-700 text-white text-xs font-bold flex items-center gap-1 shadow-xs"
                >
                  <CheckCircle2 className="w-3.5 h-3.5" />
                  <span>
                    {tx({
                      vi: 'Mở khóa tất cả (Giữ giờ)',
                      en: 'Unlock All (Keep Clock)',
                      zh: '全部解锁（不补时）',
                    })}
                  </span>
                </button>
              </div>
            )}
          </div>

          <div className="space-y-3">
            {lockedQueue.map((a) => {
              const liveWait = getWaitSeconds(a);
              return (
                <div
                  key={a.id}
                  className="bg-white rounded-xl border border-rose-200 p-3.5 shadow-sm space-y-3"
                >
                  <div className="flex flex-wrap items-start justify-between gap-2">
                    <div>
                      <div className="text-sm font-bold text-ink-900">
                        {a.studentName}{' '}
                        <span className="font-mono text-xs text-brand-700">({a.studentCode})</span>
                      </div>
                      <p className="text-xs text-ink-600">
                        {tx({
                          vi: `Lớp ${a.className} • Rời màn hình: `,
                          en: `Class ${a.className} • Screen leaves: `,
                          zh: `班级 ${a.className} • 切屏次数：`,
                        })}
                        <strong className="text-rose-700">
                          {a.leaveCount} {tx({ vi: 'lần', en: 'times', zh: '次' })}
                        </strong>{' '}
                        ({a.totalAwaySeconds}s {tx({ vi: 'vắng mặt', en: 'away', zh: '离开' })}) •{' '}
                        {tx({ vi: 'Đang chờ:', en: 'Waiting:', zh: '等待中：' })}{' '}
                        <strong className="font-mono text-rose-700">{liveWait}s</strong>
                      </p>
                      {a.unlockRequestNote && (
                        <p className="text-xs bg-amber-50 text-amber-900 px-2.5 py-1.5 rounded-lg border border-amber-200 mt-2">
                          <strong>{tx({ vi: 'Giải trình SV:', en: 'Student Note:', zh: '考生说明：' })}</strong> "{a.unlockRequestNote}"
                        </p>
                      )}
                    </div>

                    <div className="flex flex-wrap gap-2">
                      <button
                        type="button"
                        onClick={() => onProctorDecision(a.id, 'ACCEPT_KEEP')}
                        className="px-3 py-2 rounded-lg bg-support-600 hover:bg-support-700 text-white text-xs font-bold flex items-center gap-1"
                      >
                        <CheckCircle2 className="w-3.5 h-3.5" />
                        {tx({ vi: 'Accept (Giữ giờ)', en: 'Accept (Keep Clock)', zh: '批准（保留计时）' })}
                      </button>
                      <button
                        type="button"
                        onClick={() => onProctorDecision(a.id, 'ACCEPT_COMPENSATE', liveWait)}
                        className="px-3 py-2 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold flex items-center gap-1"
                      >
                        <Clock className="w-3.5 h-3.5" />
                        {tx({
                          vi: `Accept + Bù ${liveWait}s`,
                          en: `Accept + Refund ${liveWait}s`,
                          zh: `批准 + 补时 ${liveWait}s`,
                        })}
                      </button>
                      <button
                        type="button"
                        onClick={() => onProctorDecision(a.id, 'REJECT')}
                        className="px-3 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold flex items-center gap-1"
                      >
                        <XCircle className="w-3.5 h-3.5" />
                        {tx({ vi: 'Reject (Thu bài)', en: 'Reject (Collect)', zh: '拒绝（强制收卷）' })}
                      </button>
                    </div>
                  </div>
                </div>
              );
            })}
          </div>
        </div>
      )}

      {/* Location Outlier & Multi-Device / Multi-Browser Alert Panel */}
      {(farLocationAttempts.length > 0 || multiDeviceAttempts.length > 0) && (
        <div className="bg-amber-50 border-2 border-amber-300 rounded-2xl p-4 space-y-2.5">
          <div className="flex flex-wrap items-center gap-2 text-amber-900 font-extrabold text-sm">
            <ShieldAlert className="w-5 h-5 text-amber-600 shrink-0" />
            <span>
              {tx({
                vi: 'Cảnh báo Bất thường Vị trí & Đa thiết bị / Đa trình duyệt',
                en: 'Location Outlier & Multi-Device / Multi-Browser Alerts',
                zh: '位置异常及多设备 / 多浏览器登录预警',
              })}
            </span>
            <InfoHint
              title={tx({
                vi: 'Cách hệ thống phát hiện ngồi ngoài phòng thi & thi hộ',
                en: 'How Off-Site & Proxy Test Detection Works',
                zh: '离场作答与代考检测机制',
              })}
              text={tx({
                vi: '• Bất thường Vị trí (GPS): Hệ thống lấy tọa độ trung tâm của cả lớp trong giảng đường. Sinh viên nào có vị trí xa hơn 200m so với lớp sẽ hiện thẻ đỏ (bấm vào tên để xem thẳng trên Google Maps).\n• Đa thiết bị / Đa trình duyệt: Phát hiện MSSV của 1 sinh viên được mở cùng lúc trên 2 điện thoại/máy tính hoặc 2 trình duyệt khác nhau.',
                en: '• GPS Location Outlier: Computes the median coordinates of the class in the lecture hall. Candidates over 200m away get flagged red (click to open Google Maps).\n• Multi-Device / Browser: Flags when one Student ID is opened on 2+ devices or browsers.',
                zh: '• GPS 位置异常：系统计算全班在教室的中心坐标，距离超过 200 米的考生将标红（点击姓名可在 Google Maps 查看）。\n• 多设备 / 多浏览器：检测到同一学号同时在多台设备或不同浏览器上打开考试。',
              })}
            />
          </div>
          {farLocationAttempts.length > 0 && (
            <div className="bg-white rounded-xl border border-amber-200 p-3 space-y-1.5 text-xs">
              <div className="font-bold text-rose-700 flex items-center gap-1.5">
                <MapPin className="w-4 h-4 shrink-0" />
                {tx({
                  vi: `${farLocationAttempts.length} sinh viên có vị trí xa hơn ${FAR_LOCATION_METERS}m so với trung vị lớp:`,
                  en: `${farLocationAttempts.length} students located over ${FAR_LOCATION_METERS}m from class median:`,
                  zh: `${farLocationAttempts.length} 名学生距离班级中心位置超过 ${FAR_LOCATION_METERS}m：`,
                })}
              </div>
              <div className="flex flex-wrap gap-2">
                {farLocationAttempts.map((a) => {
                  const dist = distanceByAttemptId.get(a.id) ?? 0;
                  return (
                    <a
                      key={a.id}
                      href={`https://maps.google.com/?q=${a.locationLat},${a.locationLng}`}
                      target="_blank"
                      rel="noreferrer"
                      className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 hover:bg-rose-100 font-semibold"
                    >
                      <span>{a.studentName}</span>
                      <span className="font-mono text-[11px]">({a.studentCode})</span>
                      <span className="font-mono font-bold text-rose-700">
                        • {tx({ vi: 'Cách', en: 'Dist:', zh: '相距' })} {formatDist(dist)}
                      </span>
                    </a>
                  );
                })}
              </div>
            </div>
          )}
          {multiDeviceAttempts.length > 0 && (
            <div className="bg-white rounded-xl border border-amber-200 p-3 space-y-1.5 text-xs">
              <div className="font-bold text-amber-900 flex items-center gap-1.5">
                <MonitorSmartphone className="w-4 h-4 shrink-0 text-amber-700" />
                {tx({
                  vi: `${multiDeviceAttempts.length} sinh viên đăng nhập / điền thông tin trên nhiều thiết bị hoặc trình duyệt khác nhau:`,
                  en: `${multiDeviceAttempts.length} students logged in across multiple devices or browsers:`,
                  zh: `${multiDeviceAttempts.length} 名学生在多个设备或浏览器中登录：`,
                })}
              </div>
              <div className="flex flex-wrap gap-2">
                {multiDeviceAttempts.map((a) => {
                  const labels = Array.from(
                    new Set(
                      (a.loginDevices ?? [])
                        .map((d) => d.deviceLabel)
                        .filter(Boolean),
                    ),
                  );
                  return (
                    <div
                      key={a.id}
                      className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 border border-amber-200 text-amber-900 font-semibold"
                    >
                      <span>{a.studentName}</span>
                      <span className="font-mono text-[11px]">({a.studentCode})</span>
                      <span className="text-[11px] text-rose-700 font-bold">
                        • {labels.length > 0 ? labels.join(' ↔ ') : tx({ vi: 'Nhiều thiết bị/trình duyệt', en: 'Multiple devices/browsers', zh: '多设备/多浏览器' })}
                      </span>
                    </div>
                  );
                })}
              </div>
            </div>
          )}
        </div>
      )}

      {/* Full Candidate Monitoring Table */}
      <div className="bg-white rounded-2xl border border-slate-200 shadow-card overflow-hidden">
        <div className="p-3.5 border-b border-slate-200 bg-slate-50/70 space-y-2.5">
          <div className="flex flex-wrap items-center justify-between gap-2">
            <div className="relative flex-1 min-w-[200px] max-w-xs">
              <Search className="w-3.5 h-3.5 text-ink-400 absolute left-3 top-1/2 -translate-y-1/2" />
              <input
                type="text"
                value={searchQuery}
                onChange={(e) => {
                  setSearchQuery(e.target.value);
                  setPage(1);
                }}
                placeholder={tx({
                  vi: 'Tìm theo MSSV, Họ tên hoặc Lớp...',
                  en: 'Search by Student ID, Name, or Class...',
                  zh: '按学号、姓名或班级搜索...',
                })}
                className="w-full h-8 pl-8 pr-3 rounded-lg border border-slate-200 bg-white text-xs text-ink-900 focus:outline-none focus:ring-2 focus:ring-brand-500"
              />
            </div>

            <div className="flex flex-wrap items-center gap-2 text-xs">
              {classOptions.length > 0 && filterMode !== 'ABSENT' && (
                <select
                  value={classFilter}
                  onChange={(e) => {
                    setClassFilter(e.target.value);
                    setPage(1);
                  }}
                  aria-label={tx({ vi: 'Lọc theo lớp', en: 'Filter by class', zh: '按班级筛选' })}
                  className="h-8 px-2.5 rounded-lg border border-slate-200 bg-white font-semibold text-ink-800"
                >
                  <option value="ALL">{tx({ vi: 'Tất cả lớp', en: 'All classes', zh: '全部班级' })}</option>
                  {classOptions.map((cls) => (
                    <option key={cls} value={cls}>
                      {tx({ vi: `Lớp ${cls}`, en: `Class ${cls}`, zh: `班级 ${cls}` })}
                    </option>
                  ))}
                </select>
              )}
              {filterMode !== 'ABSENT' && (
                <select
                  value={sortBy}
                  onChange={(e) => {
                    setSortBy(e.target.value as typeof sortBy);
                    setPage(1);
                  }}
                  aria-label={tx({ vi: 'Sắp xếp thí sinh', en: 'Sort candidates', zh: '考生排序' })}
                  className="h-8 px-2.5 rounded-lg border border-slate-200 bg-white font-semibold text-ink-800"
                >
                  <option value="DEFAULT">{tx({ vi: 'Sắp xếp: Mới nhất', en: 'Sort: Latest', zh: '排序：最新' })}</option>
                  <option value="CODE">{tx({ vi: 'MSSV A → Z', en: 'Student ID A → Z', zh: '学号 A → Z' })}</option>
                  <option value="SCORE_DESC">{tx({ vi: 'Điểm cao → thấp', en: 'Score: High → Low', zh: '分数：高 → 低' })}</option>
                  <option value="SCORE_ASC">{tx({ vi: 'Điểm thấp → cao', en: 'Score: Low → High', zh: '分数：低 → 高' })}</option>
                  <option value="LEAVES_DESC">{tx({ vi: 'Vi phạm nhiều → ít', en: 'Violations: High → Low', zh: '违规：多 → 少' })}</option>
                </select>
              )}
            </div>
          </div>

          <div className="flex flex-wrap items-center gap-1.5 text-[11px]">
            <button
              type="button"
              onClick={() => {
                setFilterMode('ALL');
                setPage(1);
              }}
              className={`px-2.5 py-1 rounded-lg font-bold border transition ${
                filterMode === 'ALL'
                  ? 'bg-brand-600 text-white border-brand-600'
                  : 'bg-white text-ink-700 border-slate-200 hover:border-brand-300'
              }`}
            >
              {tx({ vi: 'Tất cả', en: 'All', zh: '全部' })} ({examAttempts.length})
            </button>
            <button
              type="button"
              onClick={() => {
                setFilterMode('IN_PROGRESS');
                setPage(1);
              }}
              className={`px-2.5 py-1 rounded-lg font-bold border transition ${
                filterMode === 'IN_PROGRESS'
                  ? 'bg-emerald-600 text-white border-emerald-600'
                  : 'bg-white text-ink-700 border-slate-200 hover:border-emerald-300'
              }`}
            >
              {tx({ vi: 'Đang thi / Chờ', en: 'Active / Waiting', zh: '答题中 / 待批' })} ({countInProgress + countLocked})
            </button>
            <button
              type="button"
              onClick={() => {
                setFilterMode('LOCKED');
                setPage(1);
              }}
              className={`px-2.5 py-1 rounded-lg font-bold border transition ${
                filterMode === 'LOCKED'
                  ? 'bg-rose-600 text-white border-rose-600'
                  : 'bg-white text-rose-700 border-rose-200 hover:border-rose-400'
              }`}
            >
              {tx({ vi: 'Đang khóa', en: 'Locked', zh: '已锁定' })} ({countLocked})
            </button>
            <button
              type="button"
              onClick={() => {
                setFilterMode('SUBMITTED');
                setPage(1);
              }}
              className={`px-2.5 py-1 rounded-lg font-bold border transition ${
                filterMode === 'SUBMITTED'
                  ? 'bg-brand-700 text-white border-brand-700'
                  : 'bg-white text-ink-700 border-slate-200 hover:border-brand-300'
              }`}
            >
              {tx({ vi: 'Đã nộp', en: 'Submitted', zh: '已交卷' })} ({countSubmitted})
            </button>
            <button
              type="button"
              onClick={() => {
                setFilterMode('ALERTS');
                setPage(1);
              }}
              className={`px-2.5 py-1 rounded-lg font-bold border transition ${
                filterMode === 'ALERTS'
                  ? 'bg-amber-600 text-white border-amber-600'
                  : 'bg-white text-ink-700 border-slate-200 hover:border-amber-300'
              }`}
            >
              {tx({ vi: 'Cảnh báo', en: 'Alerts', zh: '预警' })} ({farLocationAttempts.length + multiDeviceAttempts.length})
            </button>
            {rosterEntries.length > 0 && (
              <button
                type="button"
                onClick={() => {
                  setFilterMode('ABSENT');
                  setPage(1);
                }}
                className={`px-2.5 py-1 rounded-lg font-bold border transition ${
                  filterMode === 'ABSENT'
                    ? 'bg-amber-600 text-white border-amber-600'
                    : 'bg-white text-amber-800 border-amber-200 hover:border-amber-400'
                }`}
              >
                {tx({ vi: 'Chưa vào thi', en: 'Not Joined', zh: '未入场' })} ({absentRosterStudents.length})
              </button>
            )}
          </div>
        </div>

        {filterMode === 'ABSENT' ? (
          <div className="space-y-3">
          <div className="overflow-x-auto">
            <table className="w-full text-left border-collapse text-xs">
              <thead>
                <tr className="bg-amber-50/70 border-b border-amber-200 text-amber-900 font-bold">
                  <th className="py-2.5 px-3.5">{tx({ vi: 'STT', en: 'No.', zh: '序号' })}</th>
                  <th className="py-2.5 px-3.5">{tx({ vi: 'Mã sinh viên', en: 'Student ID', zh: '学号' })}</th>
                  <th className="py-2.5 px-3.5">{tx({ vi: 'Họ đệm', en: 'Last / Middle Name', zh: '姓氏' })}</th>
                  <th className="py-2.5 px-3.5">{tx({ vi: 'Tên', en: 'First Name', zh: '名字' })}</th>
                  <th className="py-2.5 px-3.5">{tx({ vi: 'Giới tính', en: 'Gender', zh: '性别' })}</th>
                  <th className="py-2.5 px-3.5">{tx({ vi: 'Ngày sinh', en: 'Date of Birth', zh: '出生日期' })}</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-100">
                {pagedAbsentRoster.map((st, idx) => (
                    <tr key={st.studentCode} className="hover:bg-amber-50/30">
                      <td className="py-2 px-3.5 text-ink-500">
                        {(safeAbsentPage - 1) * pageSize + idx + 1}
                      </td>
                      <td className="py-2 px-3.5 font-mono font-bold text-brand-700">{st.studentCode}</td>
                      <td className="py-2 px-3.5 text-ink-800">{st.lastName}</td>
                      <td className="py-2 px-3.5 font-semibold text-ink-900">{st.firstName}</td>
                      <td className="py-2 px-3.5 text-ink-700">{st.gender}</td>
                      <td className="py-2 px-3.5 font-mono text-ink-700">{st.dob}</td>
                    </tr>
                  ))}
                {filteredAbsentRoster.length === 0 && (
                  <tr>
                    <td colSpan={6} className="py-8 text-center text-support-700 font-bold">
                      {absentRosterStudents.length === 0
                        ? tx({
                            vi: 'Tất cả sinh viên trong danh sách đã vào phòng thi!',
                            en: 'All students on the roster have joined the exam room!',
                            zh: '名单上的所有学生均已进入考场！',
                          })
                        : tx({
                            vi: 'Không tìm thấy sinh viên vắng thi nào khớp từ khóa.',
                            en: 'No absent students match your search.',
                            zh: '未找到符合搜索条件的缺考学生。',
                          })}
                    </td>
                  </tr>
                )}
              </tbody>
            </table>
          </div>
          {filteredAbsentRoster.length > 0 && (
            <div className="px-3.5 pb-3.5">
              <PaginationBar
                currentPage={safeAbsentPage}
                totalItems={filteredAbsentRoster.length}
                pageSize={pageSize}
                onPageChange={setPage}
                onPageSizeChange={setPageSize}
                pageSizeOptions={[15, 30, 50, 100]}
                itemLabel={tx({ vi: 'thí sinh vắng', en: 'absent students', zh: '名缺考学生' })}
              />
            </div>
          )}
          </div>
        ) : (
        <>
        <div className="overflow-x-auto">
          <table className="w-full text-left border-collapse text-xs">
            <thead>
              <tr className="bg-slate-50 border-b border-slate-200 text-ink-600 font-bold">
                <th className="py-3 px-3.5">{tx({ vi: 'Thí sinh', en: 'Candidate', zh: '考生' })}</th>
                <th className="py-3 px-3.5">{tx({ vi: 'Trạng thái', en: 'Status', zh: '状态' })}</th>
                <th className="py-3 px-3.5">
                  <span className="inline-flex items-center gap-1">
                    <span>{tx({ vi: 'Vị trí & Thiết bị', en: 'Location & Device', zh: '位置与设备' })}</span>
                    <InfoHint
                      title={tx({
                        vi: 'Giám sát Vị trí (GPS) & Thiết bị',
                        en: 'GPS Location & Device Monitoring',
                        zh: 'GPS 位置与设备监控',
                      })}
                      text={tx({
                        vi: '• Tọa độ GPS: Ghi nhận lúc sinh viên vào phòng thi. Nếu xa lớp > 200m sẽ hiện màu đỏ (bấm vào để mở Google Maps).\n• Thiết bị: Hiển thị loại máy/trình duyệt đang thi và báo vàng nếu phát hiện đăng nhập trên nhiều máy.',
                        en: '• GPS Coordinates: Recorded at entry. Marked red if > 200m from class median (click to open Google Maps).\n• Device: Shows active device/browser and highlights amber if multi-device logins are detected.',
                        zh: '• GPS 坐标：入场时记录。若距离班级中心超过 200m 将标红（点击可打开 Google Maps）。\n• 设备：显示当前使用的设备/浏览器；若检测到多设备登录则标黄警示。',
                      })}
                    />
                  </span>
                </th>
                <th className="py-3 px-3.5">{tx({ vi: 'Tiến độ', en: 'Progress', zh: '答题进度' })}</th>
                <th className="py-3 px-3.5">
                  <span className="inline-flex items-center gap-1">
                    <span>{tx({ vi: 'Vi phạm / Tin cậy', en: 'Leaves / Trust', zh: '违规 / 可信度' })}</span>
                    <InfoHint
                      title={tx({
                        vi: 'Số lần rời màn hình & Điểm tin cậy',
                        en: 'Screen Leaves & Integrity Score',
                        zh: '切屏次数与可信度评分',
                      })}
                      text={tx({
                        vi: '• Đếm tổng số lần và tổng số giây sinh viên chuyển sang tab khác hoặc thu nhỏ trình duyệt.\n• Điểm tin cậy (%): Mức 100% là làm bài nghiêm túc liên tục; càng rời màn hình nhiều điểm tin cậy càng giảm.',
                        en: '• Tracks total tab switches or browser minimizes and total away seconds.\n• Trust Score (%): 100% means uninterrupted focus; decreases as off-screen events accumulate.',
                        zh: '• 统计学生切换标签页或最小化浏览器的总次数与总离开秒数。\n• 可信度（%）：100% 表示全程专注作答；离屏次数越多，可信度越低。',
                      })}
                    />
                  </span>
                </th>
                <th className="py-3 px-3.5">{tx({ vi: 'Điểm (Hệ 10)', en: 'Score (10-pt)', zh: '分数（10分制）' })}</th>
                <th className="py-3 px-3.5">Email</th>
                <th className="py-3 px-3.5 text-right">
                  <span className="inline-flex items-center justify-end gap-1">
                    <span>{tx({ vi: 'Điều khiển', en: 'Actions', zh: '操作' })}</span>
                    <InfoHint
                      title={tx({
                        vi: 'Ý nghĩa 4 nút thao tác từng thí sinh',
                        en: 'Candidate Row Controls',
                        zh: '考生操作按钮说明',
                      })}
                      text={tx({
                        vi: '• Nút Tờ giấy: Mở bài Tự luận của sinh viên đó để xem & sửa điểm.\n• Nút Xoay tròn: Reset Thiết bị (bấm nút này nếu máy sinh viên hết pin/sập nguồn cần sang máy khác đăng nhập thi tiếp).\n• Nút Dấu (+): Cộng thêm +60 giây làm bài cho riêng em đó.\n• Nút Phong bì: Sửa lại địa chỉ Email nếu sinh viên gõ sai và gửi lại phiếu điểm.',
                        en: '• Document icon: Review and adjust Essay Rubric scores.\n• Refresh icon: Reset device lock so the student can resume on another device.\n• Plus icon (+): Add +60s bonus time for this student.\n• Mail icon: Correct the student email and resend their score receipt.',
                        zh: '• 文档图标：查看并复核该生的简答题评分。\n• 重置图标：重置设备绑定（如学生设备没电或关机需换机继续考试时使用）。\n• 加号图标（+）：单独为该生加时 +60 秒。\n• 邮件图标：修改学生邮箱并重发成绩单。',
                      })}
                    />
                  </span>
                </th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100">
              {filteredAttempts.length === 0 ? (
                <tr>
                  <td colSpan={8} className="py-8 text-center text-ink-500">
                    {examAttempts.length === 0
                      ? tx({
                          vi: `Chưa có sinh viên nào vào ca thi này. Hãy dùng mã PIN ${exam.roomPin} ở trang chủ để thử nghiệm.`,
                          en: `No students have joined this shift yet. Use PIN ${exam.roomPin} on the home page to test.`,
                          zh: `尚无学生进入本场考试。可使用首页 PIN 码 ${exam.roomPin} 进行测试。`,
                        })
                      : tx({
                          vi: 'Không có thí sinh nào khớp bộ lọc / từ khóa tìm kiếm.',
                          en: 'No candidates match the active filter or search query.',
                          zh: '没有符合当前筛选条件或搜索关键词的考生。',
                        })}
                  </td>
                </tr>
              ) : (
                pagedAttempts.map((a) => {
                  const answered = Object.keys(a.answers).length;
                  const statusBadge =
                    a.status === 'IN_PROGRESS'
                      ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                      : a.status === 'PAUSED'
                        ? 'bg-amber-50 text-amber-800 border-amber-200'
                        : a.status === 'LOCKED'
                          ? 'bg-rose-50 text-rose-700 border-rose-200'
                          : 'bg-brand-50 text-brand-700 border-brand-200';

                  return (
                    <tr key={a.id} className="hover:bg-slate-50/70">
                      <td className="py-3 px-3.5">
                        <div className="font-bold text-ink-900">{a.studentName}</div>
                        <div className="font-mono text-[11px] text-ink-500">
                          {a.studentCode} • {a.className}
                        </div>
                        {a.aiFlag && (
                          <span className="inline-flex items-center gap-1 mt-1 px-2 py-0.5 rounded bg-rose-100 text-rose-700 text-[10px] font-bold">
                            <ShieldAlert className="w-3 h-3" />{' '}
                            {a.aiFlagReason ?? tx({ vi: 'Cờ AI', en: 'AI Flag', zh: 'AI 预警' })}
                          </span>
                        )}
                      </td>
                      <td className="py-3 px-3.5">
                        <span
                          className={`inline-block px-2.5 py-1 rounded-full border text-[11px] font-bold ${statusBadge}`}
                        >
                          {a.status}
                        </span>
                      </td>
                      <td className="py-3 px-3.5 space-y-1">
                        {typeof a.locationLat === 'number' && typeof a.locationLng === 'number' ? (
                          (() => {
                            const dist = distanceByAttemptId.get(a.id);
                            const isFar = dist !== undefined && dist > FAR_LOCATION_METERS;
                            return (
                              <a
                                href={`https://maps.google.com/?q=${a.locationLat},${a.locationLng}`}
                                target="_blank"
                                rel="noreferrer"
                                className={`inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-bold border ${
                                  isFar
                                    ? 'bg-rose-50 text-rose-700 border-rose-200'
                                    : 'bg-support-50 text-support-700 border-support-200'
                                }`}
                              >
                                <MapPin className="w-3 h-3 shrink-0" />
                                {dist !== undefined
                                  ? isFar
                                    ? tx({
                                        vi: `Xa lớp (${formatDist(dist)})`,
                                        en: `Off-site (${formatDist(dist)})`,
                                        zh: `偏离教室 (${formatDist(dist)})`,
                                      })
                                    : tx({
                                        vi: `Cùng lớp (${formatDist(dist)})`,
                                        en: `In-room (${formatDist(dist)})`,
                                        zh: `教室内 (${formatDist(dist)})`,
                                      })
                                  : tx({ vi: 'Có GPS', en: 'GPS Ready', zh: '已定位' })}
                              </a>
                            );
                          })()
                        ) : (
                          <span className="inline-block px-2 py-0.5 rounded bg-slate-100 text-ink-500 text-[10px] font-semibold">
                            {tx({ vi: 'Chưa có GPS', en: 'No GPS', zh: '无 GPS' })}
                          </span>
                        )}
                        <div className="text-[10px] text-ink-600 flex items-center gap-1">
                          <MonitorSmartphone className="w-3 h-3 shrink-0 text-ink-400" />
                          <span>{a.deviceLabel || tx({ vi: 'Trình duyệt', en: 'Browser', zh: '浏览器' })}</span>
                        </div>
                        {isMultiDeviceAttempt(a) && (
                          <div className="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-amber-100 text-amber-900 border border-amber-300 text-[10px] font-bold">
                            {tx({
                              vi: `Đa thiết bị/trình duyệt (${Math.max(2, a.loginDevices?.length ?? 0)})`,
                              en: `Multi-device/browser (${Math.max(2, a.loginDevices?.length ?? 0)})`,
                              zh: `多设备/浏览器 (${Math.max(2, a.loginDevices?.length ?? 0)})`,
                            })}
                          </div>
                        )}
                      </td>
                      <td className="py-3 px-3.5 font-mono font-semibold text-ink-800">
                        {answered}/{a.assignedQuestions.length} {tx({ vi: 'câu', en: 'q', zh: '题' })}
                      </td>
                      <td className="py-3 px-3.5">
                        <div className="font-semibold text-ink-900">
                          {a.leaveCount} {tx({ vi: 'lần', en: 'x', zh: '次' })} ({a.totalAwaySeconds}s)
                        </div>
                        <div className="text-[11px] text-support-700 font-mono font-bold">
                          {tx({ vi: 'Tin cậy:', en: 'Trust:', zh: '可信度：' })} {a.integrityScore}%
                        </div>
                      </td>
                      <td className="py-3 px-3.5">
                        <div className="font-mono font-extrabold text-brand-700 text-sm">
                          {a.scale10Score.toFixed(2)}
                        </div>
                        <div className="text-[10px] text-ink-500">
                          {tx({
                            vi: `Gốc: ${a.totalScore}/${a.maxTotalScore} (TL: ${a.essayScore}đ)`,
                            en: `Raw: ${a.totalScore}/${a.maxTotalScore} (Essay: ${a.essayScore})`,
                            zh: `原始分: ${a.totalScore}/${a.maxTotalScore}（简答: ${a.essayScore}分）`,
                          })}
                        </div>
                      </td>
                      <td className="py-3 px-3.5">
                        {editingEmailId === a.id ? (
                          <div className="flex items-center gap-1">
                            <input
                              type="email"
                              value={emailDraft}
                              onChange={(e) => setEmailDraft(e.target.value)}
                              className="w-36 px-2 py-1 text-[11px] border rounded"
                            />
                            <button
                              type="button"
                              onClick={() => {
                                onResendEmail(a.id, emailDraft);
                                setEditingEmailId(null);
                              }}
                              className="px-2 py-1 bg-brand-600 text-white rounded text-[10px] font-bold"
                            >
                              {tx({ vi: 'Gửi', en: 'Send', zh: '发送' })}
                            </button>
                          </div>
                        ) : (
                          <div>
                            <div className="text-[11px] text-ink-700 truncate max-w-[140px]">
                              {a.studentEmail}
                            </div>
                            <span className="text-[10px] font-semibold text-support-700">
                              {a.emailSentStatus}
                            </span>
                          </div>
                        )}
                      </td>
                      <td className="py-3 px-3.5 text-right">
                        <div className="inline-flex flex-wrap justify-end gap-1.5">
                          <button
                            type="button"
                            onClick={() => onOpenEssayReview(a.id)}
                            title={tx({
                              vi: 'Rà soát tự luận Rubric',
                              en: 'Review Essay Rubric',
                              zh: '复核简答题评分',
                            })}
                            className="p-1.5 rounded-lg border border-slate-200 hover:border-brand-400 text-ink-700 hover:text-brand-700 bg-white"
                          >
                            <FileText className="w-3.5 h-3.5" />
                          </button>
                          <button
                            type="button"
                            onClick={() => onResetDevice(a.id)}
                            title={tx({
                              vi: 'Reset Thiết bị MSSV',
                              en: 'Reset Candidate Device Lock',
                              zh: '重置考生设备锁定',
                            })}
                            className="p-1.5 rounded-lg border border-slate-200 hover:border-amber-400 text-ink-700 hover:text-amber-700 bg-white"
                          >
                            <RotateCcw className="w-3.5 h-3.5" />
                          </button>
                          <button
                            type="button"
                            onClick={() => onAddBonusTime(a.id, 60)}
                            title={tx({
                              vi: 'Cộng thêm 60 giây',
                              en: 'Add +60 seconds',
                              zh: '加时 +60 秒',
                            })}
                            className="p-1.5 rounded-lg border border-slate-200 hover:border-support-400 text-ink-700 hover:text-support-700 bg-white"
                          >
                            <Plus className="w-3.5 h-3.5" />
                          </button>
                          <button
                            type="button"
                            onClick={() => {
                              setEditingEmailId(a.id);
                              setEmailDraft(a.studentEmail);
                            }}
                            title={tx({
                              vi: 'Sửa Email & Gửi lại điểm',
                              en: 'Edit Email & Resend Score',
                              zh: '修改邮箱并重发成绩',
                            })}
                            className="p-1.5 rounded-lg border border-slate-200 hover:border-brand-400 text-ink-700 hover:text-brand-700 bg-white"
                          >
                            <Mail className="w-3.5 h-3.5" />
                          </button>
                        </div>
                      </td>
                    </tr>
                  );
                })
              )}
            </tbody>
          </table>
        </div>
        {filteredAttempts.length > 0 && (
          <div className="p-3.5 border-t border-slate-200 bg-white">
            <PaginationBar
              currentPage={safePage}
              totalItems={filteredAttempts.length}
              pageSize={pageSize}
              onPageChange={setPage}
              onPageSizeChange={setPageSize}
              pageSizeOptions={[15, 30, 50, 100]}
              itemLabel={tx({ vi: 'thí sinh', en: 'candidates', zh: '名考生' })}
            />
          </div>
        )}
        </>
        )}
      </div>

      {showProctorReportModal && (() => {
        const violatedAttempts = examAttempts.filter(
          (a) => a.leaveCount > 0 || a.aiFlag || a.status === 'LOCKED',
        );
        const totalRoster = rosterEntries.length > 0 ? rosterEntries.length : examAttempts.length;
        const presentCount =
          rosterEntries.length > 0
            ? rosterEntries.length - absentRosterStudents.length
            : examAttempts.length;
        return (
          <div className="fixed inset-0 z-50 bg-ink-900/60 flex items-center justify-center p-4 overflow-y-auto">
            <style>
              {`@media print { body * { visibility: hidden !important; } #proctor-report-printable, #proctor-report-printable * { visibility: visible !important; } #proctor-report-printable { position: fixed; left: 0; top: 0; width: 100%; background: #fff; box-shadow: none !important; border: none !important; } .no-print-btn { display: none !important; } }`}
            </style>
            <div
              id="proctor-report-printable"
              className="w-full max-w-3xl bg-white rounded-2xl border border-slate-200 shadow-2xl p-6 sm:p-8 space-y-5 text-ink-900"
            >
              <div className="flex items-start justify-between gap-3 border-b border-slate-200 pb-4">
                <div>
                  <p className="text-xs font-bold uppercase tracking-wider text-ink-500">
                    {tx({
                      vi: 'Biên bản Tổng kết Coi thi & Điểm danh Ca thi',
                      en: 'Exam Proctoring & Attendance Summary Report',
                      zh: '考场监考与点名总结报告',
                    })}
                  </p>
                  <h3 className="text-lg font-extrabold text-ink-900 mt-1">
                    {exam.title}
                  </h3>
                  <p className="text-xs text-ink-600 mt-0.5">
                    {tx({ vi: 'Mã phòng thi (PIN):', en: 'Room PIN:', zh: '考场 PIN 码：' })}{' '}
                    <strong className="font-mono">{exam.roomPin}</strong> •{' '}
                    {tx({ vi: 'Thời lượng:', en: 'Duration:', zh: '时长：' })}{' '}
                    <strong>
                      {exam.durationMinutes} {tx({ vi: 'phút', en: 'mins', zh: '分钟' })}
                    </strong>{' '}
                    • {tx({ vi: 'Ngày lập:', en: 'Date:', zh: '日期：' })}{' '}
                    <strong>{new Date().toLocaleDateString(intlLocale)}</strong>
                  </p>
                </div>
                <div className="flex items-center gap-2 no-print-btn shrink-0">
                  <button
                    type="button"
                    onClick={() => window.print()}
                    className="h-9 px-3.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold flex items-center gap-1.5"
                  >
                    <Printer className="w-3.5 h-3.5" />{' '}
                    {tx({ vi: 'In Biên bản A4', en: 'Print A4 Report', zh: '打印 A4 报告' })}
                  </button>
                  <button
                    type="button"
                    onClick={() => setShowProctorReportModal(false)}
                    className="h-9 px-3 rounded-xl border border-slate-200 text-xs font-bold text-ink-700 hover:bg-slate-50"
                  >
                    {tx({ vi: 'Đóng', en: 'Close', zh: '关闭' })}
                  </button>
                </div>
              </div>

              <div className="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center text-xs">
                <div className="p-3 rounded-xl border border-slate-200 bg-slate-50">
                  <div className="text-ink-500">{tx({ vi: 'Tổng danh sách', en: 'Total Roster', zh: '应考总人数' })}</div>
                  <div className="text-xl font-mono font-extrabold text-ink-900 mt-0.5">{totalRoster}</div>
                </div>
                <div className="p-3 rounded-xl border border-slate-200 bg-slate-50">
                  <div className="text-ink-500">{tx({ vi: 'Có mặt dự thi', en: 'Present', zh: '实到人数' })}</div>
                  <div className="text-xl font-mono font-extrabold text-support-700 mt-0.5">{presentCount}</div>
                </div>
                <div className="p-3 rounded-xl border border-slate-200 bg-slate-50">
                  <div className="text-ink-500">{tx({ vi: 'Vắng thi', en: 'Absent', zh: '缺考人数' })}</div>
                  <div className="text-xl font-mono font-extrabold text-rose-700 mt-0.5">
                    {rosterEntries.length > 0 ? absentRosterStudents.length : 0}
                  </div>
                </div>
                <div className="p-3 rounded-xl border border-slate-200 bg-slate-50">
                  <div className="text-ink-500">{tx({ vi: 'Đã nộp bài', en: 'Submitted', zh: '已交卷' })}</div>
                  <div className="text-xl font-mono font-extrabold text-brand-700 mt-0.5">{countSubmitted}</div>
                </div>
              </div>

              <div className="space-y-2">
                <h4 className="text-xs font-extrabold uppercase tracking-wider text-ink-700">
                  {tx({
                    vi: `1. Danh sách Thí sinh Vắng thi (${rosterEntries.length > 0 ? absentRosterStudents.length : 0})`,
                    en: `1. Absent Candidates (${rosterEntries.length > 0 ? absentRosterStudents.length : 0})`,
                    zh: `1. 缺考考生名单 (${rosterEntries.length > 0 ? absentRosterStudents.length : 0})`,
                  })}
                </h4>
                {rosterEntries.length === 0 ? (
                  <p className="text-xs text-ink-500 italic">
                    {tx({
                      vi: 'Ca thi mở tự do theo PIN (chưa import danh sách lớp để đối chiếu vắng thi).',
                      en: 'Open shift via PIN (no class roster imported for attendance matching).',
                      zh: '本场考试为凭 PIN 自由入场（未导入班级名单进行缺考比对）。',
                    })}
                  </p>
                ) : absentRosterStudents.length === 0 ? (
                  <p className="text-xs text-support-700 font-semibold">
                    {tx({
                      vi: '✓ Đầy đủ 100% thí sinh trong danh sách đã vào thi.',
                      en: '✓ 100% of rostered candidates joined the exam.',
                      zh: '✓ 名单中 100% 考生均已入场参加考试。',
                    })}
                  </p>
                ) : (
                  <div className="overflow-x-auto border border-slate-200 rounded-xl">
                    <table className="w-full text-left text-xs">
                      <thead className="bg-slate-50 border-b border-slate-200 font-bold text-ink-600">
                        <tr>
                          <th className="px-3 py-1.5">{tx({ vi: 'STT', en: 'No.', zh: '序号' })}</th>
                          <th className="px-3 py-1.5">{tx({ vi: 'MSSV', en: 'Student ID', zh: '学号' })}</th>
                          <th className="px-3 py-1.5">{tx({ vi: 'Họ và tên', en: 'Full Name', zh: '姓名' })}</th>
                          <th className="px-3 py-1.5">{tx({ vi: 'Ngày sinh', en: 'Date of Birth', zh: '出生日期' })}</th>
                        </tr>
                      </thead>
                      <tbody className="divide-y divide-slate-100">
                        {absentRosterStudents.map((st, idx) => (
                          <tr key={st.studentCode}>
                            <td className="px-3 py-1.5">{idx + 1}</td>
                            <td className="px-3 py-1.5 font-mono font-bold">{st.studentCode}</td>
                            <td className="px-3 py-1.5">{st.lastName} {st.firstName}</td>
                            <td className="px-3 py-1.5 font-mono">{st.dob}</td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                )}
              </div>

              <div className="space-y-2">
                <h4 className="text-xs font-extrabold uppercase tracking-wider text-ink-700">
                  {tx({
                    vi: `2. Ghi nhận Vi phạm Quy chế / Cảnh báo Giám sát (${violatedAttempts.length})`,
                    en: `2. Proctoring Violations & Alerts (${violatedAttempts.length})`,
                    zh: `2. 违纪记录与监考预警 (${violatedAttempts.length})`,
                  })}
                </h4>
                {violatedAttempts.length === 0 ? (
                  <p className="text-xs text-support-700 font-semibold">
                    {tx({
                      vi: '✓ Ca thi diễn ra nghiêm túc, không ghi nhận thí sinh vi phạm rời màn hình hoặc nghi vấn thiết bị.',
                      en: '✓ Clean exam session with no screen-leave violations or device alerts recorded.',
                      zh: '✓ 本场考试秩序良好，未记录到切屏违规或多设备异常。',
                    })}
                  </p>
                ) : (
                  <div className="overflow-x-auto border border-slate-200 rounded-xl">
                    <table className="w-full text-left text-xs">
                      <thead className="bg-slate-50 border-b border-slate-200 font-bold text-ink-600">
                        <tr>
                          <th className="px-3 py-1.5">{tx({ vi: 'MSSV', en: 'Student ID', zh: '学号' })}</th>
                          <th className="px-3 py-1.5">{tx({ vi: 'Họ tên', en: 'Full Name', zh: '姓名' })}</th>
                          <th className="px-3 py-1.5 text-center">{tx({ vi: 'Rời màn hình', en: 'Leaves', zh: '切屏次数' })}</th>
                          <th className="px-3 py-1.5 text-center">{tx({ vi: 'Vắng mặt', en: 'Away Time', zh: '离开时长' })}</th>
                          <th className="px-3 py-1.5">{tx({ vi: 'Ghi chú', en: 'Notes', zh: '备注' })}</th>
                        </tr>
                      </thead>
                      <tbody className="divide-y divide-slate-100">
                        {violatedAttempts.map((a) => (
                          <tr key={a.id}>
                            <td className="px-3 py-1.5 font-mono font-bold">{a.studentCode}</td>
                            <td className="px-3 py-1.5">{a.studentName}</td>
                            <td className="px-3 py-1.5 text-center font-mono">
                              {a.leaveCount} {tx({ vi: 'lần', en: 'x', zh: '次' })}
                            </td>
                            <td className="px-3 py-1.5 text-center font-mono">{a.totalAwaySeconds}s</td>
                            <td className="px-3 py-1.5 text-[11px]">
                              {a.aiFlagReason ||
                                (a.status === 'LOCKED'
                                  ? tx({ vi: 'Đang bị khóa', en: 'Currently locked', zh: '当前被锁定' })
                                  : tx({ vi: 'Vượt ngưỡng giám sát', en: 'Exceeded monitor limit', zh: '超出监考阈值' }))}
                            </td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                )}
              </div>

              <div className="grid grid-cols-2 gap-6 pt-6 text-center text-xs">
                <div>
                  <p className="font-bold text-ink-800 uppercase">
                    {tx({
                      vi: 'Cán bộ Coi thi 1 / Giảng viên',
                      en: 'Lead Proctor / Instructor',
                      zh: '主监考员 / 任课教师',
                    })}
                  </p>
                  <p className="text-[11px] text-ink-500 mt-1">
                    {tx({
                      vi: '(Ký và ghi rõ họ tên)',
                      en: '(Signature and Full Name)',
                      zh: '（签名并写明姓名）',
                    })}
                  </p>
                  <div className="h-16" />
                </div>
                <div>
                  <p className="font-bold text-ink-800 uppercase">
                    {tx({
                      vi: 'Đại diện Khoa / Bộ môn (nếu có)',
                      en: 'Department Representative (if any)',
                      zh: '院系 / 教研室代表（如有）',
                    })}
                  </p>
                  <p className="text-[11px] text-ink-500 mt-1">
                    {tx({
                      vi: '(Ký và ghi rõ họ tên)',
                      en: '(Signature and Full Name)',
                      zh: '（签名并写明姓名）',
                    })}
                  </p>
                  <div className="h-16" />
                </div>
              </div>
            </div>
          </div>
        );
      })()}
    </div>
  );
};
