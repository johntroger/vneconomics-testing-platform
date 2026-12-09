import React, { useCallback, useEffect, useState } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';
import {
  ArrowLeft,
  ArrowRight,
  BarChart3,
  CheckCircle2,
  RefreshCw,
} from 'lucide-react';
import {
  lookupPollPin,
  pollLiveByPin,
  sendPollReaction,
  submitPollVote,
  subscribeLocalPollUpdates,
  subscribePollRealtime,
} from '../services/pollApi';
import type { PollLiveSnapshot, PollVotePayload } from '../types/poll';
import { getPollTheme } from '../data/pollThemes';
import { PollStudentCard } from '../components/poll/PollStudentCard';
import { PollResultChart } from '../components/poll/PollResultChart';

const VOTED_STORAGE_KEY = 'vne_poll_voted_slides_v1';
const REACTION_EMOJIS = ['❤️', '👍', '🔥', '👏', '🤯'];

function readVotedMap(): Record<string, boolean> {
  try {
    const raw = localStorage.getItem(VOTED_STORAGE_KEY);
    return raw ? (JSON.parse(raw) as Record<string, boolean>) : {};
  } catch {
    return {};
  }
}

function markSlideVoted(sessionId: string, qIdx: number): void {
  try {
    const map = readVotedMap();
    map[`${sessionId}:${qIdx}`] = true;
    localStorage.setItem(VOTED_STORAGE_KEY, JSON.stringify(map));
  } catch {
    // Ignore storage errors
  }
}

export const PollVotePage: React.FC = () => {
  const { pin: paramPin = '' } = useParams();
  const navigate = useNavigate();

  const [pinInput, setPinInput] = useState(paramPin.replace(/\D/g, '').slice(0, 6));
  const [snapshot, setSnapshot] = useState<PollLiveSnapshot | null>(null);
  const [loading, setLoading] = useState(false);
  const [submitting, setSubmitting] = useState(false);
  const [error, setError] = useState('');
  const [rxCooldown, setRxCooldown] = useState(false);
  const [votedSlides, setVotedSlides] = useState<Record<string, boolean>>(() =>
    readVotedMap(),
  );

  const joinByPin = useCallback(async (rawPin: string) => {
    const clean = rawPin.replace(/\D/g, '').slice(0, 6);
    if (clean.length !== 6) {
      setError('Vui lòng nhập đúng mã PIN khảo sát gồm 6 chữ số.');
      return;
    }
    setLoading(true);
    setError('');
    const res = await lookupPollPin(clean);
    setLoading(false);
    if (!res.ok || !res.snapshot) {
      setError(res.error ?? 'Không tìm thấy phòng khảo sát.');
      return;
    }
    setSnapshot(res.snapshot);
    if (res.hasVotedCurrent) {
      const key = `${res.snapshot.session.id}:${res.snapshot.session.currentQIndex}`;
      markSlideVoted(res.snapshot.session.id, res.snapshot.session.currentQIndex);
      setVotedSlides((prev) => ({ ...prev, [key]: true }));
    }
  }, []);

  useEffect(() => {
    const clean = paramPin.replace(/\D/g, '').slice(0, 6);
    if (clean.length === 6) {
      setPinInput(clean);
      void joinByPin(clean);
    }
  }, [paramPin, joinByPin]);

  const activePin = snapshot?.session.pollPin ?? '';
  const activeSessionId = snapshot?.session.id ?? '';
  useEffect(() => {
    if (!activePin) return;
    let inFlight = false;
    const sync = async () => {
      if (inFlight || (typeof document !== 'undefined' && document.hidden)) return;
      inFlight = true;
      try {
        const live = await pollLiveByPin(activePin);
        if (live) {
          setSnapshot(live);
        }
      } finally {
        inFlight = false;
      }
    };
    const timer = window.setInterval(() => {
      void sync();
    }, 1500);
    const onVisibility = () => {
      if (typeof document !== 'undefined' && !document.hidden) {
        void sync();
      }
    };
    document.addEventListener('visibilitychange', onVisibility);
    const unsub = subscribeLocalPollUpdates((sid, pin) => {
      if (sid === '*' || sid === activeSessionId || pin === activePin) {
        void sync();
      }
    });
    const unsubRealtime = subscribePollRealtime(activePin, () => {
      void sync();
    });
    return () => {
      window.clearInterval(timer);
      document.removeEventListener('visibilitychange', onVisibility);
      unsub();
      unsubRealtime();
    };
  }, [activePin, activeSessionId]);

  const handlePinSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const clean = pinInput.replace(/\D/g, '').slice(0, 6);
    if (clean.length === 6 && clean !== paramPin) {
      navigate(`/vote/${clean}`, { replace: true });
    } else {
      void joinByPin(clean);
    }
  };

  const handleVoteSubmit = async (payload: PollVotePayload) => {
    if (!snapshot) return;
    setSubmitting(true);
    setError('');
    const res = await submitPollVote({
      sessionId: snapshot.session.id,
      pollPin: snapshot.session.pollPin,
      questionIndex: snapshot.session.currentQIndex,
      payload,
    });
    setSubmitting(false);
    if (!res.ok) {
      setError(res.error ?? 'Không thể gửi bình chọn.');
      return;
    }
    if (res.snapshot) {
      setSnapshot(res.snapshot);
    }
    if (!snapshot.session.allowMultipleVotes) {
      const key = `${snapshot.session.id}:${snapshot.session.currentQIndex}`;
      markSlideVoted(snapshot.session.id, snapshot.session.currentQIndex);
      setVotedSlides((prev) => ({ ...prev, [key]: true }));
    }
  };

  const handleReact = async (emoji: string) => {
    if (!activePin || rxCooldown) return;
    setRxCooldown(true);
    window.setTimeout(() => setRxCooldown(false), 600);
    await sendPollReaction(activePin, emoji);
  };

  if (!snapshot) {
    const defaultTheme = getPollTheme('aurora-midnight');
    return (
      <div
        className={`min-h-[100dvh] flex flex-col bg-gradient-to-br ${defaultTheme.fallbackGradient}`}
        style={{
          backgroundImage: `url(${defaultTheme.backdropUrl})`,
          backgroundSize: 'cover',
          backgroundPosition: 'center',
        }}
      >
        <header className="px-4 py-3.5 bg-slate-950/75 backdrop-blur-md border-b border-white/10 flex items-center justify-between text-white">
          <Link
            to="/"
            className="text-xs font-bold text-slate-200 hover:text-white inline-flex items-center gap-1.5"
          >
            <ArrowLeft className="w-4 h-4" /> Trang chủ
          </Link>
          <span className="text-xs font-extrabold text-cyan-400 flex items-center gap-1.5">
            <BarChart3 className="w-4 h-4" /> VNE Quick Poll
          </span>
        </header>

        <main className="flex-1 flex items-center justify-center p-4">
          <div className="w-full max-w-md rounded-[2rem] p-1.5 bg-white/15 ring-1 ring-white/20 shadow-2xl">
            <div className="bg-white rounded-[calc(2rem-0.375rem)] p-6 space-y-5">
              <div className="text-center space-y-1.5">
                <div className="w-12 h-12 rounded-2xl bg-gradient-to-br from-cyan-600 to-indigo-600 text-white flex items-center justify-center mx-auto shadow-sm">
                  <BarChart3 className="w-6 h-6" />
                </div>
                <h1 className="text-xl font-black text-ink-900">Tham gia Khảo sát Live</h1>
                <p className="text-xs text-ink-500">
                  Nhập mã PIN 6 số trên màn hình chiếu của giảng viên — không cần đăng nhập.
                </p>
              </div>

              <form onSubmit={handlePinSubmit} className="space-y-3.5">
                <input
                  type="text"
                  inputMode="numeric"
                  maxLength={6}
                  value={pinInput}
                  onChange={(e) => {
                    setPinInput(e.target.value.replace(/\D/g, ''));
                    setError('');
                  }}
                  placeholder="123456"
                  className="w-full h-14 text-center rounded-2xl border-2 border-slate-300 font-mono text-2xl font-black tracking-[0.25em] text-ink-900 placeholder:text-slate-300 focus:outline-none focus:border-indigo-600"
                />

                {error && (
                  <div className="p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs font-semibold text-rose-700">
                    {error}
                  </div>
                )}

                <button
                  type="submit"
                  disabled={loading}
                  className="w-full h-12 rounded-xl bg-gradient-to-r from-cyan-600 to-indigo-600 hover:from-cyan-700 hover:to-indigo-700 disabled:opacity-60 text-white font-extrabold text-sm flex items-center justify-center gap-2 shadow-sm transition active:scale-[0.98]"
                >
                  {loading ? 'Đang kết nối...' : 'Vào phòng bình chọn'}
                  <ArrowRight className="w-4 h-4" />
                </button>
              </form>
            </div>
          </div>
        </main>
      </div>
    );
  }

  const { session, currentQuestion, aggregation, totalVotesCurrent } = snapshot;
  const theme = getPollTheme(session.themeId);
  const slideKey = `${session.id}:${session.currentQIndex}`;
  const hasVotedThisSlide = !session.allowMultipleVotes && Boolean(votedSlides[slideKey]);

  return (
    <div
      className={`min-h-[100dvh] flex flex-col bg-gradient-to-br ${theme.fallbackGradient}`}
      style={{
        backgroundImage: `url(${theme.backdropUrl})`,
        backgroundSize: 'cover',
        backgroundPosition: 'center',
      }}
    >
      <header
        className={`sticky top-0 z-10 border-b px-4 py-3 flex items-center justify-between gap-2 ${theme.headerClass}`}
      >
        <div className="min-w-0">
          <div
            className="text-[11px] font-extrabold truncate"
            style={{ color: theme.accentHex }}
          >
            {session.title}
          </div>
          <div className={`text-xs font-mono font-bold ${theme.textSecondaryClass}`}>
            PIN {session.pollPin} • Câu {session.currentQIndex + 1}/{session.totalQuestions}
          </div>
        </div>
        <button
          type="button"
          onClick={() => {
            setSnapshot(null);
            navigate('/vote', { replace: true });
          }}
          className={`text-xs font-bold px-3 py-1.5 rounded-xl border shrink-0 ${theme.pillClass}`}
        >
          Đổi phòng
        </button>
      </header>

      <main className="flex-1 w-full max-w-lg mx-auto px-4 py-5 space-y-4">
        {session.status !== 'ACTIVE' ? (
          <div className="bg-white rounded-3xl border border-slate-200 shadow-card p-6 text-center space-y-3">
            <CheckCircle2 className="w-10 h-10 text-emerald-600 mx-auto" />
            <h2 className="text-lg font-extrabold text-ink-900">Phiên khảo sát đã kết thúc</h2>
            <p className="text-xs text-ink-500">Cảm ơn bạn đã tham gia đóng góp ý kiến!</p>
          </div>
        ) : currentQuestion ? (
          <>
            <div className="rounded-[1.75rem] p-1 bg-white/20 ring-1 ring-white/20 shadow-xl">
              <div className="bg-white rounded-[calc(1.75rem-0.25rem)] p-5">
                <PollStudentCard
                  key={`${currentQuestion.id}_${session.currentQIndex}`}
                  question={currentQuestion}
                  theme={theme}
                  isLocked={session.isLocked}
                  submitted={hasVotedThisSlide}
                  submitting={submitting}
                  error={error}
                  onSubmit={handleVoteSubmit}
                />
              </div>
            </div>

            {hasVotedThisSlide && !session.hideResults && (
              <div className={`rounded-3xl border p-4 space-y-2 ${theme.surfaceClass}`}>
                <div className={`flex items-center justify-between text-xs font-bold ${theme.textSecondaryClass}`}>
                  <span>Kết quả trực tiếp ({totalVotesCurrent} phiếu)</span>
                  <RefreshCw className="w-3.5 h-3.5 animate-spin" style={{ color: theme.accentHex }} />
                </div>
                <PollResultChart
                  question={currentQuestion}
                  questionIndex={session.currentQIndex}
                  aggregation={aggregation}
                  totalVotes={totalVotesCurrent}
                  theme={theme}
                  compact
                />
              </div>
            )}
          </>
        ) : null}
      </main>

      {/* Live Reaction Bar */}
      <footer className="sticky bottom-0 z-10 pb-[max(0.75rem,env(safe-area-inset-bottom))] pt-2 px-4 flex justify-center">
        <div
          className={`inline-flex items-center gap-2 px-4 py-2 rounded-full border shadow-xl ${theme.dockClass}`}
        >
          <span className={`text-[11px] font-bold hidden sm:inline ${theme.textSecondaryClass}`}>
            Thả cảm xúc:
          </span>
          {REACTION_EMOJIS.map((emoji) => (
            <button
              key={emoji}
              type="button"
              disabled={rxCooldown}
              onClick={() => void handleReact(emoji)}
              className="w-9 h-9 rounded-full hover:bg-white/15 active:scale-125 transition flex items-center justify-center text-lg"
            >
              {emoji}
            </button>
          ))}
        </div>
      </footer>
    </div>
  );
};

export default PollVotePage;
