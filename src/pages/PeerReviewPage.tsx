import React, { useEffect, useMemo, useState } from 'react';
import { Link, useSearchParams } from 'react-router-dom';
import {
  CheckCircle2,
  GraduationCap,
  Home,
  MessageSquare,
  Presentation,
  Send,
  Users,
} from 'lucide-react';
import { apiRequestDetailed } from '../services/apiClient';
import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { useTranslation } from '../i18n';
import type { PeerCriterion, PeerGroup } from '../utils/peerReviewEngine';

interface PublicPeerSession {
  id: string;
  title: string;
  roomPin: string;
  rubric: PeerCriterion[];
  groups: PeerGroup[];
  activeGroupId: string;
  status: 'OPEN' | 'CLOSED';
}

function getDeviceToken(): string {
  const key = 'vne_peer_device_token';
  let tok = localStorage.getItem(key);
  if (!tok) {
    tok = `peer_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 8)}`;
    localStorage.setItem(key, tok);
  }
  return tok;
}

export const PeerReviewPage: React.FC = () => {
  const [searchParams] = useSearchParams();
  const { tx } = useTranslation();
  const [pinInput, setPinInput] = useState(
    (searchParams.get('pin') ?? '').trim().toUpperCase(),
  );
  const [session, setSession] = useState<PublicPeerSession | null>(null);
  const [questionsFeed, setQuestionsFeed] = useState<
    Array<{ id: string; groupId: string; voterName: string; questionText: string }>
  >([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');

  const [voterCode, setVoterCode] = useState('');
  const [voterName, setVoterName] = useState('');
  const [mode, setMode] = useState<'CLASS_VOTE' | 'INTERNAL_CONTRIB'>('CLASS_VOTE');

  // Class vote state
  const [targetGroupId, setTargetGroupId] = useState('');
  const [scores, setScores] = useState<Record<string, number>>({});
  const [questionText, setQuestionText] = useState('');
  const [submitting, setSubmitting] = useState(false);
  const [successMsg, setSuccessMsg] = useState('');

  // Internal contribution state
  const [myGroupId, setMyGroupId] = useState('');
  const [allocations, setAllocations] = useState<Record<string, number>>({});
  const [contribNote, setContribNote] = useState('');

  const joinRoom = async (pin: string) => {
    const clean = pin.trim().toUpperCase();
    if (!clean) {
      setError(
        tx({
          vi: 'Vui lòng nhập mã PIN phòng thuyết trình.',
          en: 'Please enter the presentation room PIN.',
          zh: '请输入演讲互评房间 PIN 码。',
        }),
      );
      return;
    }
    setLoading(true);
    setError('');
    const res = await apiRequestDetailed<{
      ok: boolean;
      session: PublicPeerSession;
      questions?: Array<{ id: string; groupId: string; voterName: string; questionText: string }>;
    }>(`/api/peer_review.php?action=join_by_pin&pin=${encodeURIComponent(clean)}`);
    setLoading(false);

    if (res.ok && res.data?.session) {
      const s = res.data.session;
      setSession(s);
      setQuestionsFeed(res.data.questions ?? []);
      const defaultGrp = s.activeGroupId || s.groups[0]?.id || '';
      setTargetGroupId(defaultGrp);
      setMyGroupId(s.groups[0]?.id || '');
      const initScores: Record<string, number> = {};
      s.rubric.forEach((c) => {
        initScores[c.id] = Number((c.maxPoints * 0.8).toFixed(2));
      });
      setScores(initScores);
    } else {
      setError(
        res.error ??
          tx({
            vi: 'Không tìm thấy phòng thuyết trình.',
            en: 'Presentation room not found.',
            zh: '未找到该互评房间。',
          }),
      );
    }
  };

  useEffect(() => {
    const initialPin = searchParams.get('pin');
    if (initialPin) {
      void joinRoom(initialPin);
    }
  }, [searchParams]);

  const myGroup = useMemo(
    () => session?.groups.find((g) => g.id === myGroupId) ?? null,
    [myGroupId, session],
  );

  useEffect(() => {
    if (!myGroup || myGroup.members.length === 0) {
      setAllocations({});
      return;
    }
    const equal = Math.floor(100 / myGroup.members.length);
    const next: Record<string, number> = {};
    myGroup.members.forEach((m, idx) => {
      next[m.studentCode] =
        idx === myGroup.members.length - 1
          ? 100 - equal * (myGroup.members.length - 1)
          : equal;
    });
    setAllocations(next);
  }, [myGroup]);

  const contribSum = useMemo(
    () => Object.values(allocations).reduce((s, v) => s + (Number(v) || 0), 0),
    [allocations],
  );

  const handleSubmitVote = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!session || !targetGroupId) return;
    if (!voterCode.trim()) {
      setError(
        tx({
          vi: 'Vui lòng nhập MSSV của bạn.',
          en: 'Please enter your Student ID.',
          zh: '请输入您的学号。',
        }),
      );
      return;
    }
    setSubmitting(true);
    setError('');
    setSuccessMsg('');
    const res = await apiRequestDetailed<{ ok: boolean }>(
      '/api/peer_review.php?action=submit_peer_vote',
      {
        method: 'POST',
        body: JSON.stringify({
          sessionId: session.id,
          groupId: targetGroupId,
          voterCode: voterCode.trim().toUpperCase(),
          voterName: voterName.trim(),
          deviceToken: getDeviceToken(),
          scores,
          questionText: questionText.trim(),
        }),
      },
    );
    setSubmitting(false);
    if (res.ok) {
      setSuccessMsg(
        tx({
          vi: 'Đã gửi điểm chấm & câu hỏi phản biện thành công!',
          en: 'Scores & feedback question submitted successfully!',
          zh: '评分与提问已成功提交！',
        }),
      );
      setQuestionText('');
    } else {
      setError(
        res.error ??
          tx({
            vi: 'Không thể gửi đánh giá.',
            en: 'Unable to submit evaluation.',
            zh: '无法提交评价。',
          }),
      );
    }
  };

  const handleSubmitContrib = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!session || !myGroupId) return;
    if (!voterCode.trim()) {
      setError(
        tx({
          vi: 'Vui lòng nhập MSSV của bạn.',
          en: 'Please enter your Student ID.',
          zh: '请输入您的学号。',
        }),
      );
      return;
    }
    if (Math.abs(contribSum - 100) > 0.5) {
      setError(
        tx({
          vi: 'Tổng tỷ lệ % đóng góp của các thành viên phải bằng 100%.',
          en: 'Total member contribution percentage must equal 100%.',
          zh: '小组成员贡献百分比总和必须等于 100%。',
        }),
      );
      return;
    }
    setSubmitting(true);
    setError('');
    setSuccessMsg('');
    const res = await apiRequestDetailed<{ ok: boolean }>(
      '/api/peer_review.php?action=submit_contribution',
      {
        method: 'POST',
        body: JSON.stringify({
          sessionId: session.id,
          groupId: myGroupId,
          raterCode: voterCode.trim().toUpperCase(),
          allocations,
          note: contribNote.trim(),
        }),
      },
    );
    setSubmitting(false);
    if (res.ok) {
      setSuccessMsg(
        tx({
          vi: 'Đã ghi nhận đánh giá tỷ lệ đóng góp nội bộ nhóm!',
          en: 'Internal team contribution rating saved!',
          zh: '小组内部贡献度评价已记录！',
        }),
      );
    } else {
      setError(
        res.error ??
          tx({
            vi: 'Không thể lưu đánh giá đóng góp.',
            en: 'Unable to save contribution rating.',
            zh: '无法保存贡献度评价。',
          }),
      );
    }
  };

  return (
    <div className="min-h-screen bg-surface-100 text-ink-900">
      <header className="bg-white border-b border-slate-200 px-4 py-3">
        <div className="max-w-2xl mx-auto flex items-center justify-between gap-3">
          <Link to="/" className="flex items-center gap-2 font-extrabold text-sm text-ink-900 min-w-0">
            <span className="w-8 h-8 rounded-xl bg-indigo-600 text-white flex items-center justify-center shrink-0">
              <GraduationCap className="w-4 h-4" />
            </span>
            <span className="truncate">
              {tx({
                vi: 'Chấm Thuyết Trình & Peer Review',
                en: 'Presentation & Peer Review',
                zh: '演讲评分与同伴互评',
              })}
            </span>
          </Link>
          <div className="flex items-center gap-2 shrink-0">
            <LanguageSwitcher variant="compact" />
            <Link
              to="/"
              className="text-xs font-bold text-ink-600 hover:text-ink-900 inline-flex items-center gap-1"
            >
              <Home className="w-3.5 h-3.5" />{' '}
              <span className="hidden sm:inline">
                {tx({ vi: 'Trang chủ', en: 'Home', zh: '首页' })}
              </span>
            </Link>
          </div>
        </div>
      </header>

      <main className="max-w-2xl mx-auto px-4 py-6 space-y-4">
        {!session ? (
          <div className="bg-white rounded-2xl border border-slate-200 shadow-card p-6 space-y-4">
            <div className="text-center space-y-1">
              <Presentation className="w-10 h-10 text-indigo-600 mx-auto" />
              <h1 className="text-lg font-extrabold text-ink-900">
                {tx({
                  vi: 'Vào Phòng Chấm Thuyết Trình',
                  en: 'Join Presentation Review Room',
                  zh: '进入演讲评分房间',
                })}
              </h1>
              <p className="text-xs text-ink-600">
                {tx({
                  vi: 'Nhập mã PIN 6 ký tự trên màn hình giảng viên để chấm điểm hoặc đánh giá nhóm.',
                  en: 'Enter the 6-character PIN on your instructor’s screen to grade or evaluate teams.',
                  zh: '输入教师屏幕上的 6 位 PIN 码即可参与评分或小组互评。',
                })}
              </p>
            </div>
            <div className="flex gap-2">
              <input
                value={pinInput}
                onChange={(e) => setPinInput(e.target.value.toUpperCase())}
                placeholder={tx({ vi: 'VD: AB12CD', en: 'e.g. AB12CD', zh: '例如：AB12CD' })}
                maxLength={8}
                className="flex-1 h-11 px-4 rounded-xl border border-slate-300 font-mono text-base font-bold uppercase tracking-widest text-center"
              />
              <button
                type="button"
                disabled={loading}
                onClick={() => void joinRoom(pinInput)}
                className="h-11 px-5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold"
              >
                {loading
                  ? tx({ vi: 'Đang vào...', en: 'Joining...', zh: '正在进入...' })
                  : tx({ vi: 'Vào phòng', en: 'Join Room', zh: '进入房间' })}
              </button>
            </div>
            {error && <p className="text-xs font-semibold text-rose-600 text-center">{error}</p>}
          </div>
        ) : (
          <div className="space-y-4">
            <div className="bg-white rounded-2xl border border-slate-200 p-4 space-y-3">
              <div className="flex flex-wrap items-center justify-between gap-2">
                <div>
                  <span className="text-[11px] font-mono font-bold px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700">
                    PIN: {session.roomPin}
                  </span>
                  <h1 className="text-base font-extrabold text-ink-900 mt-1">
                    {session.title}
                  </h1>
                </div>
                <span
                  className={`text-[11px] font-bold px-2.5 py-1 rounded-full ${
                    session.status === 'OPEN'
                      ? 'bg-emerald-50 text-emerald-700'
                      : 'bg-rose-50 text-rose-700'
                  }`}
                >
                  {session.status === 'OPEN'
                    ? tx({ vi: 'Đang mở chấm', en: 'Open', zh: '评分开放中' })
                    : tx({ vi: 'Đã đóng', en: 'Closed', zh: '已关闭' })}
                </span>
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                <input
                  value={voterCode}
                  onChange={(e) => setVoterCode(e.target.value.toUpperCase())}
                  placeholder={tx({
                    vi: 'MSSV của bạn (bắt buộc)',
                    en: 'Your Student ID (required)',
                    zh: '您的学号（必填）',
                  })}
                  className="h-9 px-3 rounded-xl border border-slate-300 font-mono font-bold uppercase"
                />
                <input
                  value={voterName}
                  onChange={(e) => setVoterName(e.target.value)}
                  placeholder={tx({
                    vi: 'Họ và tên (tùy chọn)',
                    en: 'Full name (optional)',
                    zh: '姓名（选填）',
                  })}
                  className="h-9 px-3 rounded-xl border border-slate-300"
                />
              </div>

              <div className="grid grid-cols-2 gap-1.5 bg-slate-100 p-1 rounded-xl text-xs">
                <button
                  type="button"
                  onClick={() => {
                    setMode('CLASS_VOTE');
                    setSuccessMsg('');
                    setError('');
                  }}
                  className={`py-2 rounded-lg font-bold transition ${
                    mode === 'CLASS_VOTE'
                      ? 'bg-white text-indigo-700 shadow-xs'
                      : 'text-ink-600'
                  }`}
                >
                  {tx({
                    vi: 'Chấm nhóm thuyết trình',
                    en: 'Grade Presenting Team',
                    zh: '评价展示小组',
                  })}
                </button>
                <button
                  type="button"
                  onClick={() => {
                    setMode('INTERNAL_CONTRIB');
                    setSuccessMsg('');
                    setError('');
                  }}
                  className={`py-2 rounded-lg font-bold transition ${
                    mode === 'INTERNAL_CONTRIB'
                      ? 'bg-white text-indigo-700 shadow-xs'
                      : 'text-ink-600'
                  }`}
                >
                  {tx({
                    vi: 'Đánh giá % nội bộ nhóm',
                    en: 'Internal Team Split (%)',
                    zh: '组内贡献度互评 (%)',
                  })}
                </button>
              </div>
            </div>

            {error && (
              <div className="rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-xs font-semibold text-rose-700">
                {error}
              </div>
            )}
            {successMsg && (
              <div className="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800 flex items-center gap-2">
                <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0" />
                {successMsg}
              </div>
            )}

            {mode === 'CLASS_VOTE' ? (
              <form
                onSubmit={handleSubmitVote}
                className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-4 text-xs"
              >
                <div>
                  <label className="block font-bold text-ink-800 mb-1">
                    {tx({
                      vi: 'Chọn nhóm đang chấm điểm',
                      en: 'Select presenting group',
                      zh: '选择被评分小组',
                    })}
                  </label>
                  <select
                    value={targetGroupId}
                    onChange={(e) => setTargetGroupId(e.target.value)}
                    className="w-full h-10 px-3 rounded-xl border border-slate-300 bg-white font-bold"
                  >
                    {session.groups.map((g) => (
                      <option key={g.id} value={g.id}>
                        {g.name} — {g.topic}
                        {g.id === session.activeGroupId
                          ? tx({ vi: ' (Đang trình bày)', en: ' (Presenting)', zh: '（正在展示）' })
                          : ''}
                      </option>
                    ))}
                  </select>
                </div>

                <div className="space-y-3">
                  {session.rubric.map((crit) => {
                    const val = scores[crit.id] ?? 0;
                    const activeLevel = crit.levels?.find(
                      (lvl) =>
                        Math.abs(val - Number(((crit.maxPoints * lvl.percent) / 100).toFixed(2))) < 0.05,
                    );
                    return (
                      <div
                        key={crit.id}
                        className="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2"
                      >
                        <div className="flex items-center justify-between font-bold">
                          <span>
                            {crit.label}
                            {crit.weightPct ? (
                              <span className="text-ink-500 font-semibold"> ({crit.weightPct}%)</span>
                            ) : null}
                          </span>
                          <span className="font-mono text-indigo-700">
                            {val} / {crit.maxPoints}
                            {tx({ vi: 'đ', en: ' pts', zh: ' 分' })}
                          </span>
                        </div>
                        {crit.levels && crit.levels.length > 0 && (
                          <>
                            <div className="grid grid-cols-2 sm:grid-cols-4 gap-1.5">
                              {crit.levels.map((lvl) => {
                                const targetScore = Number(
                                  ((crit.maxPoints * lvl.percent) / 100).toFixed(2),
                                );
                                const isSel = Math.abs(val - targetScore) < 0.05;
                                return (
                                  <button
                                    key={lvl.label}
                                    type="button"
                                    onClick={() =>
                                      setScores((prev) => ({ ...prev, [crit.id]: targetScore }))
                                    }
                                    className={`px-2 py-1.5 rounded-lg border text-xs font-bold transition ${
                                      isSel
                                        ? 'bg-indigo-600 text-white border-indigo-700'
                                        : 'bg-white text-ink-700 border-slate-200 hover:border-indigo-300'
                                    }`}
                                  >
                                    {lvl.label} ({lvl.percent}%)
                                  </button>
                                );
                              })}
                            </div>
                            {activeLevel && (
                              <p className="text-[11px] text-ink-600 bg-white border border-slate-200 rounded-lg px-2.5 py-1.5">
                                {activeLevel.description}
                              </p>
                            )}
                          </>
                        )}
                        <input
                          type="range"
                          min={0}
                          max={crit.maxPoints}
                          step={0.05}
                          value={val}
                          onChange={(e) =>
                            setScores((prev) => ({
                              ...prev,
                              [crit.id]: Number(e.target.value),
                            }))
                          }
                          className="w-full"
                        />
                      </div>
                    );
                  })}
                </div>

                <div>
                  <label className="block font-bold text-ink-800 mb-1 flex items-center gap-1.5">
                    <MessageSquare className="w-3.5 h-3.5 text-amber-600" />
                    {tx({
                      vi: 'Câu hỏi phản biện gửi lên màn hình (tùy chọn)',
                      en: 'Discussion question for the presenting group (optional)',
                      zh: '发送至屏幕的提问或点评（选填）',
                    })}
                  </label>
                  <textarea
                    rows={2}
                    value={questionText}
                    onChange={(e) => setQuestionText(e.target.value)}
                    placeholder={tx({
                      vi: 'Đặt 1 câu hỏi phản biện cho nhóm trình bày...',
                      en: 'Ask the presenting group a question...',
                      zh: '向展示小组提一个问题...',
                    })}
                    className="w-full p-2.5 rounded-xl border border-slate-300"
                  />
                </div>

                <button
                  type="submit"
                  disabled={submitting || session.status === 'CLOSED'}
                  className="w-full h-11 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold inline-flex items-center justify-center gap-1.5 disabled:opacity-50"
                >
                  <Send className="w-4 h-4" />
                  {submitting
                    ? tx({ vi: 'Đang gửi...', en: 'Submitting...', zh: '正在提交...' })
                    : tx({
                        vi: 'Gửi điểm chấm & Phản biện',
                        en: 'Submit Score & Question',
                        zh: '提交评分与提问',
                      })}
                </button>
              </form>
            ) : (
              <form
                onSubmit={handleSubmitContrib}
                className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-4 text-xs"
              >
                <div>
                  <label className="block font-bold text-ink-800 mb-1 flex items-center gap-1.5">
                    <Users className="w-4 h-4 text-indigo-600" />
                    {tx({
                      vi: 'Chọn nhóm của bạn',
                      en: 'Select your group',
                      zh: '选择您的小组',
                    })}
                  </label>
                  <select
                    value={myGroupId}
                    onChange={(e) => setMyGroupId(e.target.value)}
                    className="w-full h-10 px-3 rounded-xl border border-slate-300 bg-white font-bold"
                  >
                    {session.groups.map((g) => (
                      <option key={g.id} value={g.id}>
                        {g.name} ({g.members.length}{' '}
                        {tx({ vi: 'thành viên', en: 'members', zh: '名成员' })})
                      </option>
                    ))}
                  </select>
                </div>

                {!myGroup || myGroup.members.length === 0 ? (
                  <p className="text-ink-500 py-3">
                    {tx({
                      vi: 'Giảng viên chưa nhập danh sách thành viên cho nhóm này.',
                      en: 'The instructor has not added members to this group yet.',
                      zh: '教师尚未录入本小组成员名单。',
                    })}
                  </p>
                ) : (
                  <div className="space-y-2.5">
                    <div className="flex items-center justify-between font-bold">
                      <span>
                        {tx({
                          vi: 'Chia tỷ lệ % đóng góp (Tổng phải bằng 100%)',
                          en: 'Allocate contribution % (Must total 100%)',
                          zh: '分配成员贡献比例（总和须为 100%）',
                        })}
                      </span>
                      <span
                        className={`font-mono ${
                          Math.abs(contribSum - 100) <= 0.5
                            ? 'text-emerald-700'
                            : 'text-rose-600'
                        }`}
                      >
                        {tx({ vi: 'Tổng:', en: 'Total:', zh: '总计：' })} {contribSum}%
                      </span>
                    </div>
                    {myGroup.members.map((m) => (
                      <div
                        key={m.studentCode}
                        className="flex items-center justify-between gap-3 p-2.5 rounded-xl bg-slate-50 border border-slate-200"
                      >
                        <div>
                          <div className="font-bold text-ink-900">{m.studentName}</div>
                          <div className="font-mono text-[11px] text-ink-500">{m.studentCode}</div>
                        </div>
                        <div className="flex items-center gap-1.5">
                          <input
                            type="number"
                            min={0}
                            max={100}
                            value={allocations[m.studentCode] ?? 0}
                            onChange={(e) =>
                              setAllocations((prev) => ({
                                ...prev,
                                [m.studentCode]: Math.max(
                                  0,
                                  Math.min(100, Number(e.target.value) || 0),
                                ),
                              }))
                            }
                            className="w-20 h-9 px-2 rounded-lg border border-slate-300 bg-white font-mono font-bold text-right"
                          />
                          <span className="font-bold text-ink-600">%</span>
                        </div>
                      </div>
                    ))}
                    <input
                      value={contribNote}
                      onChange={(e) => setContribNote(e.target.value)}
                      placeholder={tx({
                        vi: 'Ghi chú ẩn danh gửi giảng viên (tùy chọn)...',
                        en: 'Anonymous note to instructor (optional)...',
                        zh: '匿名发送给教师的备注（选填）...',
                      })}
                      className="w-full h-9 px-3 rounded-xl border border-slate-300"
                    />
                    <button
                      type="submit"
                      disabled={submitting || session.status === 'CLOSED'}
                      className="w-full h-11 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold inline-flex items-center justify-center gap-1.5 disabled:opacity-50"
                    >
                      <Send className="w-4 h-4" />
                      {submitting
                        ? tx({ vi: 'Đang gửi...', en: 'Submitting...', zh: '正在提交...' })
                        : tx({
                            vi: 'Gửi đánh giá đóng góp nội bộ',
                            en: 'Submit Internal Rating',
                            zh: '提交组内贡献评价',
                          })}
                    </button>
                  </div>
                )}
              </form>
            )}

            {questionsFeed.length > 0 && (
              <div className="bg-white rounded-2xl border border-slate-200 p-4 space-y-2 text-xs">
                <h3 className="font-bold text-ink-800">
                  {tx({
                    vi: 'Câu hỏi phản biện gần đây',
                    en: 'Recent Discussion Questions',
                    zh: '近期提问记录',
                  })}
                </h3>
                <div className="space-y-1.5 max-h-40 overflow-y-auto">
                  {questionsFeed.slice(0, 10).map((q) => (
                    <div key={q.id} className="p-2 rounded-lg bg-slate-50 border border-slate-200">
                      <span className="font-bold">{q.voterName}:</span> {q.questionText}
                    </div>
                  ))}
                </div>
              </div>
            )}
          </div>
        )}
      </main>
    </div>
  );
};
