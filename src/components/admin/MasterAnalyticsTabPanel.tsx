import React, { useCallback, useEffect, useMemo, useState } from 'react';
import {
  Activity,
  AlertCircle,
  BarChart3,
  ExternalLink,
  Filter,
  Loader2,
  RefreshCw,
  ShieldCheck,
  TrendingUp,
  UserCheck,
  Users,
} from 'lucide-react';
import { apiRequestDetailed } from '../../services/apiClient';
import { useTranslation } from '../../i18n';

interface ProviderStat {
  auth_provider: string;
  n: number;
}

interface WeeklyTrendItem {
  weekStart: string;
  label: string;
  registrations: number;
  activeLogins: number;
}

interface FeatureAdoptionItem {
  key: string;
  label: string;
  category: 'Khảo thí' | 'Lớp học' | 'Tương tác';
  instructorCount: number;
  adoptionRate: number;
  totalItems: number;
  studentInteractions: number;
}

interface FunnelStep {
  step: string;
  count: number;
}

interface MasterStatsResponse {
  ok: boolean;
  generatedAt: string;
  totalInstructors: number;
  activatedInstructors: number;
  activationRate: number;
  new7d: number;
  new30d: number;
  active7d: number;
  active30d: number;
  byProvider: ProviderStat[];
  weeklyTrend: WeeklyTrendItem[];
  features: FeatureAdoptionItem[];
  funnel: FunnelStep[];
}

const PROVIDER_LABELS: Record<string, { vi: string; en: string; zh: string }> = {
  LOCAL: { vi: 'Email / Mật khẩu', en: 'Email / Password', zh: '邮箱 / 密码' },
  GOOGLE: { vi: 'Google OAuth', en: 'Google OAuth', zh: 'Google OAuth' },
  'LOCAL+GOOGLE': { vi: 'Email + Google', en: 'Email + Google', zh: '邮箱 + Google' },
};

const FEATURE_LABELS_BY_KEY: Record<string, { vi: string; en: string; zh: string }> = {
  courses: { vi: '1. Học phần', en: '1. Courses', zh: '1. 课程管理' },
  questions: { vi: '2. Ngân hàng câu hỏi', en: '2. Question Bank', zh: '2. 题库管理' },
  exams: { vi: '3. Tạo Đề thi', en: '3. Exam Authoring', zh: '3. 试卷创建' },
  exam_shifts: { vi: '4. Ca thi / Giám sát Live', en: '4. Exam Shifts / Live Proctor', zh: '4. 考场 / 实时监考' },
  attendance_classes: { vi: '5. Lớp Điểm danh QR+GPS', en: '5. QR+GPS Attendance Classes', zh: '5. QR+GPS 考勤班级' },
  attendance_sessions: { vi: '6. Phiên Điểm danh QR', en: '6. QR Check-in Sessions', zh: '6. 扫码签到场次' },
  class_point_ledger: { vi: '7. Sổ điểm cộng / Lớp', en: '7. Class Bonus Ledger', zh: '7. 课堂加分记录' },
  gradebook_configs: { vi: '8. Sổ điểm Tổng hợp', en: '8. Master Gradebook', zh: '8. 综合成绩册' },
  kahoot_quizzes: { vi: '9. Kahoot Quiz Studio', en: '9. Kahoot Quiz Studio', zh: '9. Kahoot 竞答工作室' },
  game_sessions: { vi: '10. Tổ chức Live Game', en: '10. Live Game Sessions', zh: '10. 实时互动游戏' },
  poll_sessions: { vi: '11. Quick Poll Khảo sát', en: '11. Quick Poll Surveys', zh: '11. 快速课堂投票' },
  discussion_boards: { vi: '12. Thảo luận nhóm (Padlet)', en: '12. Discussion Boards (Padlet)', zh: '12. 小组讨论墙 (Padlet)' },
  peer_sessions: { vi: '13. Chấm Thuyết trình & Peer Review', en: '13. Presentation & Peer Review', zh: '13. 演讲评分与互评' },
};

const CATEGORY_BADGE: Record<FeatureAdoptionItem['category'], string> = {
  'Khảo thí': 'bg-brand-50 text-brand-700 border-brand-200',
  'Lớp học': 'bg-emerald-50 text-emerald-700 border-emerald-200',
  'Tương tác': 'bg-violet-50 text-violet-700 border-violet-200',
};

export const MasterAnalyticsTabPanel: React.FC = () => {
  const { intlLocale, tx } = useTranslation();
  const [data, setData] = useState<MasterStatsResponse | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [categoryFilter, setCategoryFilter] = useState<'ALL' | FeatureAdoptionItem['category']>('ALL');

  const fetchStats = useCallback(async () => {
    setLoading(true);
    setError('');
    const res = await apiRequestDetailed<MasterStatsResponse>(
      '/api/admin_auth.php?action=stats',
      { method: 'GET' },
    );
    if (res.ok && res.data?.ok) {
      setData(res.data);
    } else {
      setError(
        res.error ||
          tx({
            vi: 'Không thể tải dữ liệu thống kê hệ thống.',
            en: 'Failed to load platform analytics data.',
            zh: '无法加载系统统计数据。',
          }),
      );
    }
    setLoading(false);
  }, [tx]);

  useEffect(() => {
    void fetchStats();
  }, [fetchStats]);

  const sortedFeatures = useMemo(() => {
    if (!data?.features) return [];
    const filtered =
      categoryFilter === 'ALL'
        ? data.features
        : data.features.filter((f) => f.category === categoryFilter);
    return [...filtered].sort(
      (a, b) => b.instructorCount - a.instructorCount || b.totalItems - a.totalItems,
    );
  }, [data, categoryFilter]);

  const maxWeeklyVal = useMemo(() => {
    if (!data?.weeklyTrend?.length) return 1;
    return Math.max(
      1,
      ...data.weeklyTrend.map((w) => Math.max(w.registrations, w.activeLogins)),
    );
  }, [data]);

  const totalStudentInteractions = useMemo(() => {
    if (!data?.features) return 0;
    return data.features.reduce((sum, f) => sum + (f.studentInteractions || 0), 0);
  }, [data]);

  const getCategoryLabel = (cat: FeatureAdoptionItem['category']): string => {
    if (cat === 'Khảo thí') return tx({ vi: 'Khảo thí', en: 'Testing', zh: '考试测评' });
    if (cat === 'Lớp học') return tx({ vi: 'Lớp học', en: 'Classroom', zh: '课堂管理' });
    return tx({ vi: 'Tương tác', en: 'Interactive', zh: '实时互动' });
  };

  const getFunnelStepLabel = (rawStep: string): string => {
    const map: Record<string, { vi: string; en: string; zh: string }> = {
      'Đăng ký tài khoản': { vi: 'Đăng ký tài khoản', en: 'Registered Accounts', zh: '注册教师账号' },
      'Tạo ít nhất 1 hoạt động': {
        vi: 'Tạo ít nhất 1 hoạt động',
        en: 'Created ≥ 1 Activity',
        zh: '创建至少 1 项教学活动',
      },
      'Tạo Học phần': { vi: 'Tạo Học phần', en: 'Created Course', zh: '创建课程' },
      'Nạp Ngân hàng câu hỏi': { vi: 'Nạp Ngân hàng câu hỏi', en: 'Populated Question Bank', zh: '导入题库' },
      'Tạo Đề thi': { vi: 'Tạo Đề thi', en: 'Authored Exam', zh: '创建试卷' },
      'Có Sinh viên thi thật': { vi: 'Có Sinh viên thi thật', en: 'Hosted Live Students', zh: '已有真实考生参测' },
    };
    return map[rawStep] ? tx(map[rawStep]) : rawStep;
  };

  if (loading && !data) {
    return (
      <div className="bg-white rounded-2xl border border-slate-200 p-10 flex flex-col items-center justify-center gap-3 text-ink-500">
        <Loader2 className="w-6 h-6 animate-spin text-brand-600" />
        <p className="text-sm font-medium">
          {tx({
            vi: 'Đang tổng hợp số liệu ẩn danh từ hệ thống...',
            en: 'Aggregating anonymized platform metrics...',
            zh: '正在汇总平台匿名统计数据...',
          })}
        </p>
      </div>
    );
  }

  if (error && !data) {
    return (
      <div className="bg-rose-50 border border-rose-200 rounded-2xl p-6 flex items-start gap-3 text-rose-800">
        <AlertCircle className="w-5 h-5 shrink-0 mt-0.5" />
        <div className="space-y-2">
          <p className="text-sm font-bold">{error}</p>
          <button
            type="button"
            onClick={() => void fetchStats()}
            className="px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-bold hover:bg-rose-700"
          >
            {tx({ vi: 'Thử lại', en: 'Retry', zh: '重试' })}
          </button>
        </div>
      </div>
    );
  }

  if (!data) return null;

  return (
    <div className="space-y-5">
      {/* Header */}
      <div className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div className="flex items-start gap-3">
          <div className="w-10 h-10 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0">
            <ShieldCheck className="w-5 h-5" />
          </div>
          <div>
            <h2 className="text-base sm:text-lg font-extrabold text-ink-900">
              {tx({
                vi: 'Thống kê Nền tảng (Master Admin)',
                en: 'Platform Analytics (Master Admin)',
                zh: '平台统计数据（超级管理员）',
              })}
            </h2>
            <p className="text-xs text-ink-500">
              {tx({
                vi: 'Số liệu tổng hợp ẩn danh từ cơ sở dữ liệu thật (loại trừ tài khoản Demo & Ẩn danh). Cập nhật lúc',
                en: 'Anonymized live database metrics (excluding Demo & Anonymous accounts). Updated',
                zh: '基于真实数据库的匿名统计（不含演示与匿名账号）。更新时间：',
              })}{' '}
              {new Date(data.generatedAt).toLocaleString(intlLocale)}.
            </p>
          </div>
        </div>

        <div className="flex items-center gap-2 shrink-0">
          <a
            href="https://analytics.google.com/"
            target="_blank"
            rel="noopener noreferrer"
            className="h-9 px-3 rounded-xl border border-slate-200 bg-white text-ink-700 text-xs font-bold flex items-center gap-1.5 hover:bg-slate-50"
          >
            <ExternalLink className="w-3.5 h-3.5 text-brand-600" />
            <span>{tx({ vi: 'Mở Google Analytics 4', en: 'Open GA4', zh: '打开 Google Analytics 4' })}</span>
          </a>
          <button
            type="button"
            onClick={() => void fetchStats()}
            disabled={loading}
            className="h-9 px-3 rounded-xl bg-brand-600 text-white text-xs font-bold flex items-center gap-1.5 hover:bg-brand-700 disabled:opacity-60"
          >
            <RefreshCw className={`w-3.5 h-3.5 ${loading ? 'animate-spin' : ''}`} />
            <span>{tx({ vi: 'Làm mới', en: 'Refresh', zh: '刷新' })}</span>
          </button>
        </div>
      </div>

      {/* KPI Cards */}
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
        <div className="bg-white rounded-2xl border border-slate-200 p-4 space-y-1.5">
          <div className="flex items-center justify-between text-ink-500">
            <span className="text-xs font-bold uppercase tracking-wider">
              {tx({ vi: 'Tổng Giảng viên', en: 'Total Instructors', zh: '教师总数' })}
            </span>
            <Users className="w-4 h-4 text-brand-600" />
          </div>
          <div className="text-2xl font-extrabold text-ink-900">{data.totalInstructors}</div>
          <p className="text-xs text-ink-500">
            {tx({
              vi: `+${data.new7d} trong 7 ngày · +${data.new30d} trong 30 ngày`,
              en: `+${data.new7d} in 7d · +${data.new30d} in 30d`,
              zh: `7天内 +${data.new7d} · 30天内 +${data.new30d}`,
            })}
          </p>
        </div>

        <div className="bg-white rounded-2xl border border-slate-200 p-4 space-y-1.5">
          <div className="flex items-center justify-between text-ink-500">
            <span className="text-xs font-bold uppercase tracking-wider">
              {tx({ vi: 'GV Đã Kích hoạt', en: 'Activated Accounts', zh: '已激活教师' })}
            </span>
            <UserCheck className="w-4 h-4 text-emerald-600" />
          </div>
          <div className="flex items-baseline gap-2">
            <span className="text-2xl font-extrabold text-ink-900">
              {data.activatedInstructors}
            </span>
            <span className="text-xs font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700">
              {data.activationRate}%
            </span>
          </div>
          <p className="text-xs text-ink-500">
            {tx({
              vi: 'Đã tạo ít nhất 1 dữ liệu thật trên hệ thống',
              en: 'Created at least 1 real record on the platform',
              zh: '已在系统内创建至少 1 项真实教学数据',
            })}
          </p>
        </div>

        <div className="bg-white rounded-2xl border border-slate-200 p-4 space-y-1.5">
          <div className="flex items-center justify-between text-ink-500">
            <span className="text-xs font-bold uppercase tracking-wider">
              {tx({ vi: 'Hoạt động gần đây', en: 'Recent Active', zh: '近期活跃' })}
            </span>
            <Activity className="w-4 h-4 text-amber-600" />
          </div>
          <div className="text-2xl font-extrabold text-ink-900">
            {data.active7d}{' '}
            <span className="text-sm font-semibold text-ink-500">/ {data.active30d}</span>
          </div>
          <p className="text-xs text-ink-500">
            {tx({
              vi: 'Đăng nhập trong 7 ngày / 30 ngày qua',
              en: 'Signed in over past 7d / 30d',
              zh: '近 7 天 / 近 30 天登录人数',
            })}
          </p>
        </div>

        <div className="bg-white rounded-2xl border border-slate-200 p-4 space-y-1.5">
          <div className="flex items-center justify-between text-ink-500">
            <span className="text-xs font-bold uppercase tracking-wider">
              {tx({ vi: 'Tương tác Sinh viên', en: 'Student Interactions', zh: '学生互动总量' })}
            </span>
            <TrendingUp className="w-4 h-4 text-violet-600" />
          </div>
          <div className="text-2xl font-extrabold text-ink-900">
            {totalStudentInteractions.toLocaleString(intlLocale)}
          </div>
          <div className="flex flex-wrap gap-1 pt-0.5">
            {data.byProvider.map((p) => (
              <span
                key={p.auth_provider}
                className="text-[11px] font-semibold px-1.5 py-0.5 rounded bg-slate-100 text-ink-600"
              >
                {PROVIDER_LABELS[p.auth_provider]
                  ? tx(PROVIDER_LABELS[p.auth_provider])
                  : p.auth_provider}
                : {p.n}
              </span>
            ))}
          </div>
        </div>
      </div>

      {/* Trend & Funnel */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-4">
        {/* Weekly Trend */}
        <div className="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-4">
          <div className="flex items-center justify-between gap-2">
            <div>
              <h3 className="text-sm font-extrabold text-ink-900 flex items-center gap-1.5">
                <BarChart3 className="w-4 h-4 text-brand-600" />
                {tx({
                  vi: 'Xu hướng 8 tuần gần nhất',
                  en: 'Last 8 Weeks Trend',
                  zh: '近 8 周增长趋势',
                })}
              </h3>
              <p className="text-xs text-ink-500">
                {tx({
                  vi: 'Số giảng viên đăng ký mới và số lượt hoạt động (đăng nhập gần nhất theo tuần)',
                  en: 'Weekly new instructor registrations vs. recent active logins',
                  zh: '每周新增教师注册人数与活跃登录人数趋势',
                })}
              </p>
            </div>
            <div className="flex items-center gap-3 text-[11px] font-semibold">
              <span className="flex items-center gap-1 text-brand-700">
                <span className="w-2.5 h-2.5 rounded-sm bg-brand-600 inline-block" />
                {tx({ vi: 'Đăng ký mới', en: 'New Signups', zh: '新注册' })}
              </span>
              <span className="flex items-center gap-1 text-emerald-700">
                <span className="w-2.5 h-2.5 rounded-sm bg-emerald-500 inline-block" />
                {tx({ vi: 'Hoạt động', en: 'Active', zh: '活跃' })}
              </span>
            </div>
          </div>

          <div className="grid grid-cols-8 gap-2 items-end h-44 pt-4 border-b border-slate-100 pb-2">
            {data.weeklyTrend.map((wk) => {
              const regH = Math.round((wk.registrations / maxWeeklyVal) * 100);
              const actH = Math.round((wk.activeLogins / maxWeeklyVal) * 100);
              return (
                <div
                  key={wk.weekStart}
                  className="flex flex-col items-center justify-end h-full gap-1.5"
                  title={tx({
                    vi: `Tuần ${wk.label}: ${wk.registrations} đăng ký, ${wk.activeLogins} hoạt động`,
                    en: `Week ${wk.label}: ${wk.registrations} signups, ${wk.activeLogins} active`,
                    zh: `第 ${wk.label} 周：${wk.registrations} 新增注册，${wk.activeLogins} 活跃`,
                  })}
                >
                  <div className="w-full flex items-end justify-center gap-1 flex-1">
                    <div
                      className="w-3 sm:w-4 rounded-t bg-brand-600 transition-all"
                      style={{ height: `${Math.max(regH, wk.registrations > 0 ? 8 : 2)}%` }}
                    />
                    <div
                      className="w-3 sm:w-4 rounded-t bg-emerald-500 transition-all"
                      style={{ height: `${Math.max(actH, wk.activeLogins > 0 ? 8 : 2)}%` }}
                    />
                  </div>
                  <div className="text-[10px] font-bold text-ink-500">{wk.label}</div>
                </div>
              );
            })}
          </div>
        </div>

        {/* Activation Funnel */}
        <div className="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-3">
          <div>
            <h3 className="text-sm font-extrabold text-ink-900">
              {tx({
                vi: 'Phễu Kích hoạt (Khảo thí)',
                en: 'Activation Funnel (Testing)',
                zh: '教师激活漏斗（测评模块）',
              })}
            </h3>
            <p className="text-xs text-ink-500">
              {tx({
                vi: 'Tỷ lệ giảng viên đi hết quy trình tạo đề và tổ chức thi thật',
                en: 'Share of instructors completing exam authoring through live hosting',
                zh: '完成出卷到正式开考全流程的教师占比',
              })}
            </p>
          </div>
          <div className="space-y-2.5">
            {data.funnel.map((step, idx) => {
              const pct =
                data.totalInstructors > 0
                  ? Math.round((step.count / data.totalInstructors) * 100)
                  : 0;
              return (
                <div key={step.step} className="space-y-1">
                  <div className="flex items-center justify-between text-xs">
                    <span className="font-semibold text-ink-700">
                      {idx + 1}. {getFunnelStepLabel(step.step)}
                    </span>
                    <span className="font-extrabold text-ink-900">
                      {step.count} {tx({ vi: 'GV', en: 'instr.', zh: '人' })} ({pct}%)
                    </span>
                  </div>
                  <div className="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                    <div
                      className="h-full rounded-full bg-brand-600 transition-all"
                      style={{ width: `${pct}%` }}
                    />
                  </div>
                </div>
              );
            })}
          </div>
        </div>
      </div>

      {/* Feature Adoption Matrix */}
      <div className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-4">
        <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div>
            <h3 className="text-sm font-extrabold text-ink-900">
              {tx({
                vi: 'Mức độ sử dụng từng Tính năng (xếp hạng theo số Giảng viên)',
                en: 'Feature Adoption Matrix (Ranked by Instructors)',
                zh: '各功能模块使用率排行（按教师使用人数）',
              })}
            </h3>
            <p className="text-xs text-ink-500">
              {tx({
                vi: 'Giúp nhận diện tính năng cốt lõi được dùng nhiều và tính năng ít người chạm tới để cải tiến UX.',
                en: 'Highlights core adopted features vs. under-discovered tools to guide UX improvements.',
                zh: '识别高频核心功能与低触达功能，持续优化教师使用体验。',
              })}
            </p>
          </div>
          <div className="flex items-center gap-1.5 flex-wrap">
            <Filter className="w-3.5 h-3.5 text-ink-400 mr-1" />
            {(['ALL', 'Khảo thí', 'Lớp học', 'Tương tác'] as const).map((cat) => (
              <button
                key={cat}
                type="button"
                onClick={() => setCategoryFilter(cat)}
                className={`px-2.5 py-1 rounded-lg text-xs font-bold border transition ${
                  categoryFilter === cat
                    ? 'bg-brand-600 text-white border-brand-600'
                    : 'bg-white text-ink-600 border-slate-200 hover:bg-slate-50'
                }`}
              >
                {cat === 'ALL' ? tx({ vi: 'Tất cả', en: 'All', zh: '全部' }) : getCategoryLabel(cat)}
              </button>
            ))}
          </div>
        </div>

        <div className="overflow-x-auto">
          <table className="w-full text-left border-collapse">
            <thead>
              <tr className="border-b border-slate-200 text-[11px] font-extrabold text-ink-500 uppercase tracking-wider">
                <th className="py-2.5 pr-3">{tx({ vi: 'Tính năng', en: 'Feature', zh: '功能模块' })}</th>
                <th className="py-2.5 px-3">{tx({ vi: 'Nhóm', en: 'Category', zh: '分组' })}</th>
                <th className="py-2.5 px-3 w-56">
                  {tx({ vi: 'Số GV sử dụng', en: 'Instructors', zh: '使用教师数' })}
                </th>
                <th className="py-2.5 px-3 text-right">
                  {tx({ vi: 'Tổng bản ghi / phiên', en: 'Records / Sessions', zh: '总记录 / 场次' })}
                </th>
                <th className="py-2.5 pl-3 text-right">
                  {tx({ vi: 'Lượt SV tham gia', en: 'Student Joins', zh: '学生参与人次' })}
                </th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100 text-xs">
              {sortedFeatures.map((f) => (
                <tr key={f.key} className="hover:bg-slate-50/70">
                  <td className="py-2.5 pr-3 font-bold text-ink-900">
                    {FEATURE_LABELS_BY_KEY[f.key] ? tx(FEATURE_LABELS_BY_KEY[f.key]) : f.label}
                  </td>
                  <td className="py-2.5 px-3">
                    <span
                      className={`inline-block px-2 py-0.5 rounded-full border text-[11px] font-bold ${CATEGORY_BADGE[f.category]}`}
                    >
                      {getCategoryLabel(f.category)}
                    </span>
                  </td>
                  <td className="py-2.5 px-3">
                    <div className="flex items-center gap-2">
                      <span className="font-extrabold text-ink-900 w-16 shrink-0">
                        {f.instructorCount} / {data.totalInstructors}
                      </span>
                      <div className="flex-1 h-2 rounded-full bg-slate-100 overflow-hidden min-w-[60px]">
                        <div
                          className="h-full rounded-full bg-brand-600"
                          style={{ width: `${Math.min(100, f.adoptionRate)}%` }}
                        />
                      </div>
                      <span className="text-[11px] font-bold text-ink-500 w-10 text-right">
                        {f.adoptionRate}%
                      </span>
                    </div>
                  </td>
                  <td className="py-2.5 px-3 text-right font-semibold text-ink-700">
                    {f.totalItems.toLocaleString(intlLocale)}
                  </td>
                  <td className="py-2.5 pl-3 text-right font-semibold text-ink-700">
                    {f.studentInteractions > 0
                      ? f.studentInteractions.toLocaleString(intlLocale)
                      : '—'}
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>

      {/* GA4 Complement Notice */}
      <div className="bg-slate-50 rounded-2xl border border-slate-200 p-4 text-xs text-ink-600 leading-relaxed">
        <span className="font-extrabold text-ink-800">
          {tx({
            vi: 'Kết hợp Google Analytics 4 (G-2FQ1BPXC1L): ',
            en: 'Google Analytics 4 Integration (G-2FQ1BPXC1L): ',
            zh: '结合 Google Analytics 4 (G-2FQ1BPXC1L)：',
          })}
        </span>
        {tx({
          vi: 'Hệ thống tự động gắn user_role (OFFICIAL / DEMO / MASTER_ADMIN) và bắn sự kiện admin_tab_view mỗi khi giảng viên chuyển tab. Với các tính năng chạy thuần trình duyệt như 53 Minigame (/minigame/:id), hãy xem trên GA4 để biết game nào được mở nhiều nhất.',
          en: 'The app automatically tracks user_role (OFFICIAL / DEMO / MASTER_ADMIN) and fires admin_tab_view on every tab switch. For browser-local tools like the 53 Minigames (/minigame/:id), check GA4 to see the most played games.',
          zh: '系统自动标记 user_role（OFFICIAL / DEMO / MASTER_ADMIN）并在切换标签时上报 admin_tab_view 事件。对于纯前端运行的 53 款小游戏 (/minigame/:id)，可在 GA4 中查看热门度排行。',
        })}
      </div>
    </div>
  );
};
