import React, { useEffect, useMemo, useState } from 'react';
import { Link, useSearchParams } from 'react-router-dom';
import {
  AlertTriangle,
  ArrowLeft,
  Award,
  BookOpen,
  Calendar,
  CheckCircle2,
  GraduationCap,
  Search,
  ShieldCheck,
  Sparkles,
} from 'lucide-react';
import { apiRequestDetailed } from '../services/apiClient';
import {
  DEFAULT_GRADEBOOK_CONFIG,
  computeStudentGradeRow,
  type GradebookConfig,
} from '../utils/gradebookEngine';

interface PassportResponse {
  classInfo: {
    id: string;
    classCode: string;
    title: string;
    semester: string;
    credits: number;
    instructorName: string;
  };
  student: {
    studentCode: string;
    fullName: string;
    className: string;
  };
  config: GradebookConfig;
  attendance: {
    totalSessions: number;
    present: number;
    late: number;
    excused: number;
    unexcused: number;
    sessions: Array<{
      sessionId: string;
      title: string;
      sessionDate: string;
      status: string;
      checkedInAt: string | null;
    }>;
  };
  points: {
    rewardPoints: number;
    penaltyPoints: number;
    netPoints: number;
    entries: Array<{
      id: string;
      sourceType: string;
      sourceTitle: string;
      pointType: string;
      deltaPoints: number;
      reason: string;
      occurredDate: string;
    }>;
  };
  examScoresByExamId: Record<
    string,
    { examId: string; examTitle: string; score: number; submittedAt: string }
  >;
  chapterMastery: Array<{ label: string; correct: number; total: number; masteryPercent: number }>;
  cloMastery: Array<{ label: string; correct: number; total: number; masteryPercent: number }>;
}

const ATTENDANCE_LABELS: Record<string, { label: string; cls: string }> = {
  PRESENT: { label: 'Có mặt', cls: 'bg-emerald-50 text-emerald-700' },
  LATE: { label: 'Đi muộn', cls: 'bg-amber-50 text-amber-700' },
  ABSENT_EXCUSED: { label: 'Vắng CP', cls: 'bg-sky-50 text-sky-700' },
  ABSENT_UNEXCUSED: { label: 'Vắng KP', cls: 'bg-rose-50 text-rose-700' },
};

export const StudentPassportPage: React.FC = () => {
  const [searchParams] = useSearchParams();
  const [classCode, setClassCode] = useState(() => searchParams.get('class') ?? '');
  const [studentCode, setStudentCode] = useState('');
  const [verifyValue, setVerifyValue] = useState('');
  const [loading, setLoading] = useState(false);
  const [errorMsg, setErrorMsg] = useState<string | null>(null);
  const [result, setResult] = useState<PassportResponse | null>(null);

  useEffect(() => {
    const paramClass = searchParams.get('class');
    if (paramClass) setClassCode(paramClass);
  }, [searchParams]);

  const handleLookup = async (e: React.FormEvent) => {
    e.preventDefault();
    setErrorMsg(null);
    setLoading(true);
    const res = await apiRequestDetailed<PassportResponse>(
      '/api/gradebook.php?action=passport_lookup',
      {
        method: 'POST',
        body: JSON.stringify({
          classCode: classCode.trim(),
          studentCode: studentCode.trim(),
          verifyValue: verifyValue.trim(),
        }),
      },
    );
    setLoading(false);
    if (!res.ok || !res.data) {
      setResult(null);
      setErrorMsg(res.error ?? 'Không tra cứu được hồ sơ sinh viên.');
      return;
    }
    setResult(res.data);
  };

  const computedSummary = useMemo(() => {
    if (!result) return null;
    const cfg = { ...DEFAULT_GRADEBOOK_CONFIG, ...(result.config ?? {}) };
    const scoreMap: Record<string, Record<string, number>> = {};
    const stuCode = result.student.studentCode.trim().toUpperCase();
    for (const [eid, meta] of Object.entries(result.examScoresByExamId || {})) {
      scoreMap[eid] = { [stuCode]: meta.score };
    }
    return computeStudentGradeRow(
      {
        studentCode: stuCode,
        fullName: result.student.fullName,
        className: result.student.className,
      },
      {
        present: result.attendance.present,
        late: result.attendance.late,
        excused: result.attendance.excused,
        unexcused: result.attendance.unexcused,
      },
      result.attendance.totalSessions,
      {
        rewardPoints: result.points.rewardPoints,
        penaltyPoints: result.points.penaltyPoints,
        netPoints: result.points.netPoints,
      },
      scoreMap,
      cfg,
    );
  }, [result]);

  return (
    <div className="min-h-screen bg-slate-50 text-ink-900">
      <header className="bg-white border-b border-slate-200 sticky top-0 z-20">
        <div className="max-w-5xl mx-auto px-4 h-14 flex items-center justify-between">
          <div className="flex items-center gap-2.5">
            <div className="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center">
              <GraduationCap className="w-4 h-4" />
            </div>
            <div>
              <div className="text-sm font-extrabold text-ink-900">
                Hộ Chiếu Học Tập &amp; Tra Cứu Điểm Quá Trình
              </div>
              <div className="text-[11px] text-ink-500">
                Cổng thông tin minh bạch dành cho Sinh viên, Học sinh &amp; Phụ huynh
              </div>
            </div>
          </div>
          <Link
            to="/"
            className="h-8 px-3 rounded-lg border border-slate-200 text-xs font-bold text-ink-700 flex items-center gap-1.5 hover:bg-slate-50"
          >
            <ArrowLeft className="w-3.5 h-3.5" />
            Trang chủ
          </Link>
        </div>
      </header>

      <main className="max-w-5xl mx-auto px-4 py-6 space-y-6">
        {/* Lookup Form */}
        <form
          onSubmit={(e) => void handleLookup(e)}
          className="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-4"
        >
          <div className="flex items-center gap-2 text-xs font-bold text-indigo-700 bg-indigo-50 px-3 py-2 rounded-xl">
            <ShieldCheck className="w-4 h-4 shrink-0" />
            <span>
              Bảo mật riêng tư: Hệ thống chỉ hiển thị duy nhất hồ sơ của cá nhân có thông tin xác thực trùng khớp.
            </span>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-3">
            <label className="space-y-1">
              <span className="text-xs font-bold text-ink-700">Mã lớp học phần *</span>
              <input
                type="text"
                required
                value={classCode}
                onChange={(e) => setClassCode(e.target.value)}
                placeholder="VD: ECO101-N01"
                className="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm font-semibold"
              />
            </label>
            <label className="space-y-1">
              <span className="text-xs font-bold text-ink-700">MSSV / Mã học sinh *</span>
              <input
                type="text"
                required
                value={studentCode}
                onChange={(e) => setStudentCode(e.target.value)}
                placeholder="VD: 2026000001"
                className="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm font-semibold uppercase"
              />
            </label>
            <label className="space-y-1">
              <span className="text-xs font-bold text-ink-700">Ngày sinh hoặc Email xác thực</span>
              <input
                type="text"
                value={verifyValue}
                onChange={(e) => setVerifyValue(e.target.value)}
                placeholder="DD/MM/YYYY hoặc email"
                className="w-full h-10 px-3 rounded-xl border border-slate-200 text-sm font-semibold"
              />
            </label>
          </div>

          {errorMsg && (
            <div className="p-3 rounded-xl border border-rose-200 bg-rose-50 text-xs font-semibold text-rose-700">
              {errorMsg}
            </div>
          )}

          <div className="flex justify-end">
            <button
              type="submit"
              disabled={loading}
              className="h-10 px-5 rounded-xl bg-indigo-600 text-white text-sm font-bold flex items-center gap-2 hover:bg-indigo-700 disabled:opacity-60"
            >
              <Search className="w-4 h-4" />
              {loading ? 'Đang tra cứu...' : 'Xem Hộ chiếu học tập'}
            </button>
          </div>
        </form>

        {/* Result Passport */}
        {result && computedSummary && (
          <div className="space-y-5">
            {/* Hero Summary */}
            <div className="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
              <div>
                <div className="text-xs font-bold text-indigo-600 uppercase">
                  {result.classInfo.classCode || result.classInfo.id} — {result.classInfo.title}
                </div>
                <h1 className="text-xl font-extrabold text-ink-900 mt-1">
                  {result.student.fullName}{' '}
                  <span className="text-sm font-mono text-ink-500">
                    ({result.student.studentCode})
                  </span>
                </h1>
                <div className="text-xs text-ink-500 mt-1">
                  {result.classInfo.semester ? `Học kỳ: ${result.classInfo.semester} • ` : ''}
                  {result.classInfo.instructorName
                    ? `Giảng viên: ${result.classInfo.instructorName}`
                    : ''}
                </div>
              </div>

              <div className="flex items-center gap-4">
                <div className="text-right">
                  <div className="text-[11px] font-bold text-ink-500 uppercase">
                    Điểm quá trình tạm tính
                  </div>
                  <div className="text-3xl font-extrabold text-indigo-700">
                    {computedSummary.finalScore}
                    <span className="text-sm font-semibold text-ink-400"> / 10</span>
                  </div>
                </div>
                {computedSummary.isBanned ? (
                  <div className="px-3.5 py-2 rounded-xl bg-rose-100 text-rose-800 text-xs font-extrabold flex items-center gap-1.5">
                    <AlertTriangle className="w-4 h-4" />
                    CẢNH BÁO CẤM THI
                  </div>
                ) : (
                  <div className="px-3.5 py-2 rounded-xl bg-emerald-100 text-emerald-800 text-xs font-extrabold flex items-center gap-1.5">
                    <CheckCircle2 className="w-4 h-4" />
                    ĐỦ ĐIỀU KIỆN THI
                  </div>
                )}
              </div>
            </div>

            {/* 3 Cards: Attendance, Bonus Points, Exam Scores */}
            <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div className="bg-white rounded-2xl border border-slate-200 p-4 space-y-3">
                <div className="flex items-center gap-2 text-xs font-extrabold text-ink-800">
                  <Calendar className="w-4 h-4 text-indigo-600" />
                  Chuyên cần ({result.attendance.totalSessions} buổi)
                </div>
                <div className="grid grid-cols-2 gap-2 text-xs">
                  <div className="p-2 rounded-lg bg-emerald-50 text-emerald-800 font-bold">
                    Có mặt: {result.attendance.present}
                  </div>
                  <div className="p-2 rounded-lg bg-amber-50 text-amber-800 font-bold">
                    Đi muộn: {result.attendance.late}
                  </div>
                  <div className="p-2 rounded-lg bg-sky-50 text-sky-800 font-bold">
                    Vắng CP: {result.attendance.excused}
                  </div>
                  <div className="p-2 rounded-lg bg-rose-50 text-rose-800 font-bold">
                    Vắng KP: {result.attendance.unexcused}
                  </div>
                </div>
                <div className="text-xs text-ink-600 flex justify-between pt-1 border-t border-slate-100">
                  <span>Tỷ lệ vắng: {computedSummary.absentPercent}%</span>
                  <span className="font-extrabold text-ink-900">
                    Điểm CC: {computedSummary.attendanceScore}
                  </span>
                </div>
              </div>

              <div className="bg-white rounded-2xl border border-slate-200 p-4 space-y-3">
                <div className="flex items-center gap-2 text-xs font-extrabold text-ink-800">
                  <Sparkles className="w-4 h-4 text-amber-500" />
                  Điểm cộng Tích cực / Minigame
                </div>
                <div className="flex items-baseline justify-between">
                  <div>
                    <div className="text-2xl font-extrabold text-emerald-700">
                      +{computedSummary.bonusScore}đ
                    </div>
                    <div className="text-[11px] text-ink-500">
                      Quy đổi từ {result.points.netPoints} điểm tích lũy
                    </div>
                  </div>
                  <div className="text-right text-[11px] text-ink-500">
                    <div>Thưởng: +{result.points.rewardPoints}</div>
                    <div>Trừ: -{result.points.penaltyPoints}</div>
                  </div>
                </div>
                <div className="space-y-1 max-h-28 overflow-y-auto pt-1 border-t border-slate-100">
                  {result.points.entries.length === 0 ? (
                    <div className="text-[11px] text-ink-400">Chưa có ghi nhận điểm cộng/trừ.</div>
                  ) : (
                    result.points.entries.slice(0, 6).map((pt) => (
                      <div key={pt.id} className="flex justify-between text-[11px]">
                        <span className="truncate pr-2 text-ink-700">
                          {pt.sourceTitle || pt.reason || pt.sourceType}
                        </span>
                        <span
                          className={`font-bold shrink-0 ${
                            pt.deltaPoints >= 0 ? 'text-emerald-700' : 'text-rose-700'
                          }`}
                        >
                          {pt.deltaPoints >= 0 ? `+${pt.deltaPoints}` : pt.deltaPoints}
                        </span>
                      </div>
                    ))
                  )}
                </div>
              </div>

              <div className="bg-white rounded-2xl border border-slate-200 p-4 space-y-3">
                <div className="flex items-center gap-2 text-xs font-extrabold text-ink-800">
                  <Award className="w-4 h-4 text-indigo-600" />
                  Kết quả Bài kiểm tra / Thi
                </div>
                {Object.keys(result.examScoresByExamId || {}).length === 0 ? (
                  <div className="text-xs text-ink-400 py-4">Chưa có bài thi nào được nộp.</div>
                ) : (
                  <div className="space-y-2">
                    {Object.values(result.examScoresByExamId).map((ex) => (
                      <div
                        key={ex.examId}
                        className="p-2.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-2"
                      >
                        <div className="min-w-0">
                          <div className="text-xs font-bold text-ink-900 truncate">
                            {ex.examTitle}
                          </div>
                          {ex.submittedAt && (
                            <div className="text-[10px] text-ink-400">
                              Nộp: {ex.submittedAt.slice(0, 10)}
                            </div>
                          )}
                        </div>
                        <span className="px-2.5 py-1 rounded-lg bg-indigo-600 text-white text-xs font-extrabold shrink-0">
                          {ex.score}
                        </span>
                      </div>
                    ))}
                  </div>
                )}
              </div>
            </div>

            {/* Chapter & CLO Mastery */}
            {(result.chapterMastery.length > 0 || result.cloMastery.length > 0) && (
              <div className="bg-white rounded-2xl border border-slate-200 p-5 space-y-4">
                <div className="flex items-center gap-2 text-sm font-extrabold text-ink-900">
                  <BookOpen className="w-4 h-4 text-indigo-600" />
                  Bản đồ Mức độ Làm chủ Kiến thức (Chương &amp; Chuẩn đầu ra CLO)
                </div>

                <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
                  {result.chapterMastery.length > 0 && (
                    <div className="space-y-2.5">
                      <div className="text-xs font-bold text-ink-600 uppercase">Theo Chương</div>
                      {result.chapterMastery.map((ch) => (
                        <div key={ch.label} className="space-y-1">
                          <div className="flex justify-between text-xs">
                            <span className="font-semibold text-ink-800">{ch.label}</span>
                            <span className="font-bold text-indigo-700">
                              {ch.masteryPercent}% ({ch.correct}/{ch.total})
                            </span>
                          </div>
                          <div className="h-2 rounded-full bg-slate-100 overflow-hidden">
                            <div
                              className="h-full rounded-full bg-indigo-600"
                              style={{ width: `${Math.min(100, ch.masteryPercent)}%` }}
                            />
                          </div>
                        </div>
                      ))}
                    </div>
                  )}

                  {result.cloMastery.length > 0 && (
                    <div className="space-y-2.5">
                      <div className="text-xs font-bold text-ink-600 uppercase">
                        Theo Chuẩn đầu ra (CLO)
                      </div>
                      {result.cloMastery.map((cl) => (
                        <div key={cl.label} className="space-y-1">
                          <div className="flex justify-between text-xs">
                            <span className="font-semibold text-ink-800">{cl.label}</span>
                            <span className="font-bold text-emerald-700">
                              {cl.masteryPercent}% ({cl.correct}/{cl.total})
                            </span>
                          </div>
                          <div className="h-2 rounded-full bg-slate-100 overflow-hidden">
                            <div
                              className="h-full rounded-full bg-emerald-600"
                              style={{ width: `${Math.min(100, cl.masteryPercent)}%` }}
                            />
                          </div>
                        </div>
                      ))}
                    </div>
                  )}
                </div>
              </div>
            )}

            {/* Attendance Session History */}
            {result.attendance.sessions.length > 0 && (
              <div className="bg-white rounded-2xl border border-slate-200 p-5 space-y-3">
                <div className="text-sm font-extrabold text-ink-900">Chi tiết các buổi Điểm danh</div>
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
                  {result.attendance.sessions.map((ses) => {
                    const meta = ATTENDANCE_LABELS[ses.status] ?? {
                      label: ses.status,
                      cls: 'bg-slate-100 text-ink-700',
                    };
                    return (
                      <div
                        key={ses.sessionId}
                        className="p-3 rounded-xl border border-slate-100 bg-slate-50 flex items-center justify-between gap-2"
                      >
                        <div className="min-w-0">
                          <div className="text-xs font-bold text-ink-800 truncate">{ses.title}</div>
                          <div className="text-[11px] text-ink-400">{ses.sessionDate}</div>
                        </div>
                        <span
                          className={`px-2 py-0.5 rounded-full text-[10px] font-extrabold shrink-0 ${meta.cls}`}
                        >
                          {meta.label}
                        </span>
                      </div>
                    );
                  })}
                </div>
              </div>
            )}
          </div>
        )}
      </main>
    </div>
  );
};

export default StudentPassportPage;
