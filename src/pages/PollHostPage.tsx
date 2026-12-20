import React, { Suspense, lazy, useCallback, useEffect, useMemo, useRef, useState } from 'react';

const TeacherStageToolbar = lazy(() =>
  import('../components/common/TeacherStageToolbar').then((m) => ({
    default: m.TeacherStageToolbar,
  })),
);
const QrVotingScannerModal = lazy(() =>
  import('../components/camera/QrVotingScannerModal').then((m) => ({
    default: m.QrVotingScannerModal,
  })),
);
import { Link, useParams } from 'react-router-dom';
import QRCode from 'qrcode';
import {
  ArrowLeft,
  Camera,
  Check,
  ChevronLeft,
  ChevronRight,
  Copy,
  Download,
  Eye,
  EyeOff,
  Lock,
  Maximize2,
  Minimize2,
  Palette,
  QrCode,
  RotateCcw,
  Unlock,
  Users,
  Volume2,
  VolumeX,
  X,
} from 'lucide-react';
import {
  fetchPollHostView,
  submitPollVote,
  subscribeLocalPollUpdates,
  subscribePollRealtime,
  updatePollState,
} from '../services/pollApi';
import type {
  OpenEndedLayout,
  PollChartType,
  PollLiveSnapshot,
  PollReaction,
} from '../types/poll';
import { getLocalizedPollThemeName, getPollTheme, POLL_THEME_LIST } from '../data/pollThemes';
import { PollResultChart } from '../components/poll/PollResultChart';
import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { useTranslation } from '../i18n';
import { getStoredAdminToken } from '../services/apiClient';

function playSoftPopChime(): void {
  try {
    const AudioCtx = window.AudioContext || (window as unknown as { webkitAudioContext: typeof AudioContext }).webkitAudioContext;
    if (!AudioCtx) return;
    const ctx = new AudioCtx();
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    osc.type = 'sine';
    osc.frequency.setValueAtTime(520, ctx.currentTime);
    osc.frequency.exponentialRampToValueAtTime(880, ctx.currentTime + 0.08);
    gain.gain.setValueAtTime(0.06, ctx.currentTime);
    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.14);
    osc.connect(gain);
    gain.connect(ctx.destination);
    osc.start();
    osc.stop(ctx.currentTime + 0.15);
    window.setTimeout(() => {
      ctx.close().catch(() => {});
    }, 250);
  } catch {
    // Ignore audio blocked errors
  }
}

export const PollHostPage: React.FC = () => {
  const { tx } = useTranslation();
  const { sessionId = '' } = useParams();
  const [snapshot, setSnapshot] = useState<PollLiveSnapshot | null>(null);
  const [error, setError] = useState('');
  const [qrDataUrl, setQrDataUrl] = useState('');
  const [showQrModal, setShowQrModal] = useState(false);
  const [showQrCardScanner, setShowQrCardScanner] = useState(false);
  const [showThemePicker, setShowThemePicker] = useState(false);
  const [isFullscreen, setIsFullscreen] = useState(false);
  const [soundEnabled, setSoundEnabled] = useState(false);
  const [copied, setCopied] = useState(false);
  const [busy, setBusy] = useState(false);
  const [floatingRx, setFloatingRx] = useState<Array<PollReaction & { leftPct: number }>>([]);

  const prevVotesRef = useRef<number | null>(null);
  const seenRxIdsRef = useRef<Set<string>>(new Set());

  const isLoggedIn = Boolean(getStoredAdminToken());

  const refresh = useCallback(async () => {
    if (!sessionId) return;
    const res = await fetchPollHostView(sessionId);
    if (res.ok && res.data) {
      setSnapshot(res.data);
      setError('');
    } else if (res.error) {
      setError(res.error);
    }
  }, [sessionId]);

  const activePollPin = snapshot?.session.pollPin ?? '';
  useEffect(() => {
    let inFlight = false;
    const tick = async () => {
      if (inFlight || (typeof document !== 'undefined' && document.hidden)) return;
      inFlight = true;
      try {
        await refresh();
      } finally {
        inFlight = false;
      }
    };
    void tick();
    const timer = window.setInterval(() => {
      void tick();
    }, 2500);
    const onVisibility = () => {
      if (typeof document !== 'undefined' && !document.hidden) {
        void tick();
      }
    };
    document.addEventListener('visibilitychange', onVisibility);
    const unsub = subscribeLocalPollUpdates((sid) => {
      if (sid === '*' || sid === sessionId) {
        void refresh();
      }
    });
    const unsubRealtime = activePollPin
      ? subscribePollRealtime(activePollPin, () => {
          void refresh();
        })
      : () => {};
    return () => {
      window.clearInterval(timer);
      document.removeEventListener('visibilitychange', onVisibility);
      unsub();
      unsubRealtime();
    };
  }, [refresh, sessionId, activePollPin]);

  // Sound chime when new vote arrives
  const totalVotesCurrent = snapshot?.totalVotesCurrent ?? 0;
  useEffect(() => {
    if (prevVotesRef.current !== null && totalVotesCurrent > prevVotesRef.current && soundEnabled) {
      playSoftPopChime();
    }
    prevVotesRef.current = totalVotesCurrent;
  }, [totalVotesCurrent, soundEnabled]);

  // Live floating reactions
  useEffect(() => {
    const incoming = snapshot?.reactions ?? [];
    if (incoming.length === 0) return;
    const fresh: Array<PollReaction & { leftPct: number }> = [];
    for (const r of incoming) {
      if (!seenRxIdsRef.current.has(r.id)) {
        seenRxIdsRef.current.add(r.id);
        fresh.push({ ...r, leftPct: 12 + Math.random() * 76 });
      }
    }
    if (seenRxIdsRef.current.size > 200) {
      const trim = seenRxIdsRef.current.size - 200;
      let removed = 0;
      for (const oldId of seenRxIdsRef.current) {
        seenRxIdsRef.current.delete(oldId);
        removed += 1;
        if (removed >= trim) break;
      }
    }
    if (fresh.length > 0) {
      setFloatingRx((prev) => [...prev.slice(-24), ...fresh]);
      window.setTimeout(() => {
        const ids = new Set(fresh.map((f) => f.id));
        setFloatingRx((prev) => prev.filter((p) => !ids.has(p.id)));
      }, 2700);
    }
  }, [snapshot?.reactions]);

  const pollPin = snapshot?.session.pollPin ?? '';
  const voteUrl = useMemo(() => {
    if (!pollPin || typeof window === 'undefined') return '';
    return `${window.location.origin}/vote/${pollPin}`;
  }, [pollPin]);

  useEffect(() => {
    if (!voteUrl) return;
    QRCode.toDataURL(voteUrl, { width: 420, margin: 2 })
      .then((url) => setQrDataUrl(url))
      .catch(() => {});
  }, [voteUrl]);

  useEffect(() => {
    const onFsChange = () => {
      setIsFullscreen(Boolean(document.fullscreenElement));
    };
    document.addEventListener('fullscreenchange', onFsChange);
    return () => document.removeEventListener('fullscreenchange', onFsChange);
  }, []);

  const toggleFullscreen = useCallback(() => {
    if (!document.fullscreenElement) {
      document.documentElement.requestFullscreen?.().catch(() => {});
    } else {
      document.exitFullscreen?.().catch(() => {});
    }
  }, []);

  const applyUpdate = useCallback(
    async (patch: Omit<Parameters<typeof updatePollState>[0], 'sessionId'>) => {
      if (!sessionId || busy) return;
      setBusy(true);
      const res = await updatePollState({ sessionId, ...patch });
      setBusy(false);
      if (res.ok && res.snapshot) {
        setSnapshot(res.snapshot);
      }
    },
    [sessionId, busy],
  );

  // Presenter Clicker Keyboard Shortcuts
  useEffect(() => {
    const onKeyDown = (e: KeyboardEvent) => {
      if (!snapshot) return;
      const tag = (e.target as HTMLElement | null)?.tagName;
      if (tag === 'INPUT' || tag === 'TEXTAREA') return;

      if (e.key === 'ArrowRight' || e.key === 'PageDown') {
        if (snapshot.session.currentQIndex < snapshot.session.totalQuestions - 1) {
          void applyUpdate({ currentQIndex: snapshot.session.currentQIndex + 1 });
        }
      } else if (e.key === 'ArrowLeft' || e.key === 'PageUp') {
        if (snapshot.session.currentQIndex > 0) {
          void applyUpdate({ currentQIndex: snapshot.session.currentQIndex - 1 });
        }
      } else if (e.key === 'q' || e.key === 'Q') {
        setShowQrModal((v) => !v);
      } else if (e.key === 'h' || e.key === 'H') {
        void applyUpdate({ hideResults: !snapshot.session.hideResults });
      } else if (e.key === 'l' || e.key === 'L') {
        void applyUpdate({ isLocked: !snapshot.session.isLocked });
      } else if (e.key === 'f' || e.key === 'F') {
        toggleFullscreen();
      } else if (e.key === 'Escape') {
        setShowQrModal(false);
        setShowThemePicker(false);
      }
    };
    window.addEventListener('keydown', onKeyDown);
    return () => window.removeEventListener('keydown', onKeyDown);
  }, [snapshot, applyUpdate, toggleFullscreen]);

  const handleExportExcel = async () => {
    if (!snapshot || !snapshot.currentQuestion) return;
    const XLSX = await import('xlsx');
    const q = snapshot.currentQuestion;
    const agg = snapshot.aggregation;
    const rows: Array<Record<string, string | number>> = [];

    if (q.type === 'MULTIPLE_CHOICE') {
      const colOpt = tx({ vi: 'Phương án', en: 'Option', zh: '选项' });
      const colVotes = tx({ vi: 'Số lượt chọn', en: 'Votes', zh: '票数' });
      (q.options ?? []).forEach((o) => {
        rows.push({
          [colOpt]: o.text,
          [colVotes]: agg.optionCounts[o.id] ?? 0,
        });
      });
    } else if (q.type === 'WORD_CLOUD') {
      const colKw = tx({ vi: 'Từ khóa', en: 'Keyword', zh: '关键词' });
      const colCount = tx({ vi: 'Số lần xuất hiện', en: 'Occurrences', zh: '出现次数' });
      agg.wordCounts.forEach((w) => {
        rows.push({ [colKw]: w.word, [colCount]: w.count });
      });
    } else if (q.type === 'OPEN_ENDED') {
      const colNo = tx({ vi: 'STT', en: 'No.', zh: '序号' });
      const colResp = tx({ vi: 'Nội dung phản hồi', en: 'Response', zh: '反馈内容' });
      const colPin = tx({ vi: 'Ghim', en: 'Pinned', zh: '置顶' });
      const colTime = tx({ vi: 'Thời gian', en: 'Timestamp', zh: '时间' });
      const yesLabel = tx({ vi: 'Có', en: 'Yes', zh: '是' });
      const noLabel = tx({ vi: 'Không', en: 'No', zh: '否' });
      agg.openResponses.forEach((r, idx) => {
        rows.push({
          [colNo]: idx + 1,
          [colResp]: r.text,
          [colPin]: r.pinned ? yesLabel : noLabel,
          [colTime]: r.createdAt,
        });
      });
    } else if (q.type === 'SCALES') {
      const colStmt = tx({ vi: 'Phát biểu', en: 'Statement', zh: '陈述项' });
      const colAvg = tx({ vi: 'Điểm trung bình', en: 'Average Score', zh: '平均分' });
      const colCount = tx({ vi: 'Số lượt đánh giá', en: 'Ratings Count', zh: '评分人数' });
      (q.scaleStatements ?? []).forEach((st) => {
        const stat = agg.scaleStats[st.id];
        rows.push({
          [colStmt]: st.text,
          [colAvg]: stat?.avg ?? 0,
          [colCount]: stat?.count ?? 0,
        });
      });
    } else if (q.type === 'RANKING') {
      const colRank = tx({ vi: 'Hạng', en: 'Rank', zh: '排名' });
      const colOpt = tx({ vi: 'Phương án', en: 'Option', zh: '选项' });
      const colBorda = tx({ vi: 'Điểm Borda', en: 'Borda Score', zh: 'Borda 分数' });
      const colAvgRank = tx({ vi: 'Hạng trung bình', en: 'Average Rank', zh: '平均排名' });
      const colFirst = tx({ vi: 'Số lần chọn #1', en: '#1 Picks', zh: '选为第一次数' });
      agg.rankingStats.forEach((r, idx) => {
        rows.push({
          [colRank]: idx + 1,
          [colOpt]: r.text,
          [colBorda]: r.score,
          [colAvgRank]: r.avgRank,
          [colFirst]: r.firstPlaceCount,
        });
      });
    } else if (q.type === 'MATRIX_2X2') {
      const colNo = tx({ vi: 'STT', en: 'No.', zh: '序号' });
      agg.matrixStats?.points.forEach((pt, idx) => {
        rows.push({
          [colNo]: idx + 1,
          [q.xAxisLabel || tx({ vi: 'Trục X', en: 'X-Axis', zh: 'X 轴' })]: pt.x,
          [q.yAxisLabel || tx({ vi: 'Trục Y', en: 'Y-Axis', zh: 'Y 轴' })]: pt.y,
        });
      });
    }

    const ws = XLSX.utils.json_to_sheet(
      rows.length
        ? rows
        : [
            {
              [tx({ vi: 'GhiChu', en: 'Note', zh: '备注' })]: tx({
                vi: 'Chưa có lượt bầu chọn',
                en: 'No votes recorded yet',
                zh: '暂无投票记录',
              }),
            },
          ],
    );
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'QuickPoll');
    const qPrefix = tx({ vi: 'Cau', en: 'Q', zh: 'Q' });
    XLSX.writeFile(wb, `QuickPoll_${snapshot.session.pollPin}_${qPrefix}${snapshot.session.currentQIndex + 1}.xlsx`);
  };

  if (error && !snapshot) {
    return (
      <div className="min-h-screen bg-slate-950 text-white flex items-center justify-center p-6">
        <div className="max-w-md w-full rounded-2xl bg-slate-900 border border-slate-800 p-6 text-center space-y-4">
          <h1 className="text-lg font-extrabold">
            {tx({
              vi: 'Không thể mở màn hình trình chiếu',
              en: 'Unable to open presentation view',
              zh: '无法打开大屏演示页面',
            })}
          </h1>
          <p className="text-sm text-slate-300">{error}</p>
          <Link
            to={isLoggedIn ? '/admin?tab=LIVE_GAME&sub=POLL' : '/poll'}
            className="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-cyan-600 hover:bg-cyan-700 text-sm font-bold"
          >
            <ArrowLeft className="w-4 h-4" />{' '}
            {tx({ vi: 'Quay lại Quick Poll', en: 'Back to Quick Poll', zh: '返回 Quick Poll' })}
          </Link>
        </div>
      </div>
    );
  }

  if (!snapshot || !snapshot.currentQuestion) {
    return (
      <div className="min-h-screen bg-slate-950 flex items-center justify-center p-6">
        <div className="px-4 py-3 rounded-xl bg-slate-900 border border-slate-800 text-xs font-bold text-slate-200">
          {tx({
            vi: 'Đang tải phòng khảo sát...',
            en: 'Loading poll session...',
            zh: '正在加载课堂调查...',
          })}
        </div>
      </div>
    );
  }

  const { session, currentQuestion, totalVoters, aggregation } = snapshot;
  const theme = getPollTheme(session.themeId);

  return (
    <div
      className={`min-h-[100dvh] flex flex-col relative overflow-x-hidden bg-gradient-to-br ${theme.fallbackGradient}`}
      style={{
        backgroundImage: `url(${theme.backdropUrl})`,
        backgroundSize: 'cover',
        backgroundPosition: 'center',
        backgroundAttachment: 'fixed',
      }}
    >
      {/* Floating Live Reactions Overlay */}
      <div className="fixed inset-0 pointer-events-none z-40 overflow-hidden">
        {floatingRx.map((r) => (
          <div
            key={r.id}
            className="absolute bottom-20 text-3xl sm:text-4xl animate-float-up select-none"
            style={{ left: `${r.leftPct}%` }}
          >
            {r.e}
          </div>
        ))}
      </div>

      {/* Top Projector Join Bar */}
      <header
        className={`sticky top-0 z-20 border-b px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3 ${theme.headerClass}`}
      >
        <div className="flex items-center gap-3 min-w-0">
          <Link
            to={isLoggedIn ? '/admin?tab=LIVE_GAME&sub=POLL' : '/poll'}
            className={`p-2 rounded-xl border shrink-0 transition ${theme.pillClass}`}
            title={tx({ vi: 'Quay lại', en: 'Back', zh: '返回' })}
          >
            <ArrowLeft className="w-4 h-4" />
          </Link>
          <div className="min-w-0">
            <div
              className="text-[11px] font-extrabold uppercase tracking-wider truncate"
              style={{ color: theme.accentHex }}
            >
              {session.title} •{' '}
              {tx({
                vi: `Câu ${session.currentQIndex + 1}/${session.totalQuestions}`,
                en: `Q ${session.currentQIndex + 1}/${session.totalQuestions}`,
                zh: `第 ${session.currentQIndex + 1}/${session.totalQuestions} 题`,
              })}
            </div>
            <div className="text-xs sm:text-sm font-bold flex flex-wrap items-center gap-1.5">
              <span className={theme.textSecondaryClass}>
                {tx({ vi: 'Tham gia tại', en: 'Join at', zh: '加入地址' })}
              </span>
              <code className={`px-2 py-0.5 rounded-lg font-mono font-bold border ${theme.pillClass}`}>
                {typeof window !== 'undefined' ? `${window.location.host}/vote` : '/vote'}
              </code>
              <span className={theme.textSecondaryClass}>• PIN</span>
              <span className="px-2.5 py-0.5 rounded-lg bg-amber-400 text-slate-950 font-mono font-black text-sm sm:text-base tracking-widest shadow-xs">
                {session.pollPin}
              </span>
            </div>
          </div>
        </div>

        <div className="flex items-center gap-2 shrink-0">
          <LanguageSwitcher variant="dark" />
          <button
            type="button"
            onClick={() => {
              navigator.clipboard?.writeText(voteUrl).catch(() => {});
              setCopied(true);
              window.setTimeout(() => setCopied(false), 1800);
            }}
            className={`px-3 py-2 rounded-xl border text-xs font-bold flex items-center gap-1.5 transition ${theme.pillClass}`}
          >
            {copied ? <Check className="w-3.5 h-3.5 text-emerald-400" /> : <Copy className="w-3.5 h-3.5" />}
            <span className="hidden md:inline">
              {copied
                ? tx({ vi: 'Đã chép link', en: 'Copied link', zh: '已复制链接' })
                : tx({ vi: 'Copy link SV', en: 'Copy student link', zh: '复制学生链接' })}
            </span>
          </button>

          {qrDataUrl && (
            <button
              type="button"
              onClick={() => setShowQrModal(true)}
              className="px-3 py-1.5 rounded-xl bg-white text-slate-900 hover:bg-slate-100 text-xs font-extrabold flex items-center gap-2 shadow-sm"
              title={tx({ vi: 'Phím tắt: Q', en: 'Shortcut: Q', zh: '快捷键：Q' })}
            >
              <img src={qrDataUrl} alt="QR" className="w-6 h-6 rounded" />
              <span className="hidden sm:inline">
                {tx({ vi: 'QR Lớp (Q)', en: 'Class QR (Q)', zh: '课堂 QR (Q)' })}
              </span>
              <QrCode className="w-3.5 h-3.5 sm:hidden" />
            </button>
          )}

          <button
            type="button"
            onClick={() => setShowQrCardScanner(true)}
            className="px-3 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-extrabold flex items-center gap-1.5 shadow-sm"
            title={tx({
              vi: 'Quét thẻ giấy QR 4 hướng cho lớp không điện thoại',
              en: 'Scan 4-way QR paper cards for classes without phones',
              zh: '扫描四向 QR 答题卡（适用于无手机课堂）',
            })}
          >
            <Camera className="w-3.5 h-3.5" />
            <span className="hidden sm:inline">
              {tx({ vi: 'Quét Thẻ QR', en: 'Scan QR Cards', zh: '扫描答题卡' })}
            </span>
          </button>

          <div className="px-3 py-2 rounded-xl bg-slate-950/90 text-white border border-white/15 font-mono text-xs font-extrabold flex items-center gap-1.5">
            <Users className="w-3.5 h-3.5 text-cyan-400" />
            {totalVotesCurrent} {tx({ vi: 'phiếu', en: 'votes', zh: '票' })}
            <span className="text-slate-400 font-normal hidden sm:inline">
              ({totalVoters} {tx({ vi: 'SV', en: 'voters', zh: '人' })})
            </span>
          </div>

          <button
            type="button"
            onClick={() => setSoundEnabled((v) => !v)}
            className={`p-2 rounded-xl border transition ${theme.pillClass}`}
            title={
              soundEnabled
                ? tx({
                    vi: 'Tắt âm thanh khi có phiếu mới',
                    en: 'Mute chime on new vote',
                    zh: '关闭新投票提示音',
                  })
                : tx({
                    vi: 'Bật âm thanh nhẹ khi có phiếu mới',
                    en: 'Enable chime on new vote',
                    zh: '开启新投票提示音',
                  })
            }
          >
            {soundEnabled ? <Volume2 className="w-4 h-4" /> : <VolumeX className="w-4 h-4 opacity-60" />}
          </button>

          <button
            type="button"
            onClick={toggleFullscreen}
            className={`p-2 rounded-xl border transition ${theme.pillClass}`}
            title={tx({ vi: 'Toàn màn hình (F)', en: 'Fullscreen (F)', zh: '全屏 (F)' })}
          >
            {isFullscreen ? <Minimize2 className="w-4 h-4" /> : <Maximize2 className="w-4 h-4" />}
          </button>
        </div>
      </header>

      {/* Main Projector Stage */}
      <main className="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-8 py-6 sm:py-8 flex flex-col justify-between gap-5">
        <div className="space-y-2 text-center sm:text-left">
          <div className="flex flex-wrap items-center justify-between gap-2">
            <h1 className={`text-2xl sm:text-3xl lg:text-4xl font-black leading-tight drop-shadow-xs ${theme.textPrimaryClass}`}>
              {currentQuestion.title}
            </h1>
            {session.isLocked && (
              <span className="px-3 py-1 rounded-full bg-amber-400 text-slate-950 text-xs font-extrabold inline-flex items-center gap-1">
                <Lock className="w-3.5 h-3.5" />{' '}
                {tx({ vi: 'Đang khóa vote', en: 'Voting Locked', zh: '投票已锁定' })}
              </span>
            )}
          </div>
          {currentQuestion.description && (
            <p className={`text-sm sm:text-base ${theme.textSecondaryClass}`}>
              {currentQuestion.description}
            </p>
          )}
        </div>

        {/* Double-Bezel Stage Card */}
        <div className="rounded-[2rem] p-1.5 bg-white/10 ring-1 ring-white/15">
          <div
            className={`rounded-[calc(2rem-0.375rem)] border p-5 sm:p-8 flex flex-col justify-center ${theme.surfaceClass}`}
          >
            <PollResultChart
              question={currentQuestion}
              questionIndex={session.currentQIndex}
              aggregation={aggregation}
              totalVotes={totalVotesCurrent}
              hideResults={session.hideResults}
              isHost
              theme={theme}
              onToggleHideItem={(key) => void applyUpdate({ toggleHideItem: key })}
              onTogglePinItem={(key) => void applyUpdate({ togglePinItem: key })}
            />
          </div>
        </div>
      </main>

      {/* Floating Bottom Control Dock */}
      <footer className={`sticky bottom-0 z-20 border-t px-4 py-3 ${theme.dockClass}`}>
        <div className="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-2.5">
          {/* Slide Navigation */}
          <div className="flex items-center gap-1.5">
            <button
              type="button"
              disabled={session.currentQIndex <= 0 || busy}
              onClick={() => void applyUpdate({ currentQIndex: session.currentQIndex - 1 })}
              className={`px-3 py-2 rounded-xl border disabled:opacity-40 text-xs font-bold flex items-center gap-1 ${theme.pillClass}`}
            >
              <ChevronLeft className="w-4 h-4" /> {tx({ vi: 'Trước', en: 'Prev', zh: '上一题' })}
            </button>
            <span className="px-2.5 font-mono text-xs font-bold">
              {session.currentQIndex + 1} / {session.totalQuestions}
            </span>
            <button
              type="button"
              disabled={session.currentQIndex >= session.totalQuestions - 1 || busy}
              onClick={() => void applyUpdate({ currentQIndex: session.currentQIndex + 1 })}
              className={`px-3 py-2 rounded-xl border disabled:opacity-40 text-xs font-bold flex items-center gap-1 ${theme.pillClass}`}
            >
              {tx({ vi: 'Tiếp', en: 'Next', zh: '下一题' })} <ChevronRight className="w-4 h-4" />
            </button>
          </div>

          {/* Live Chart / Layout Switcher */}
          {currentQuestion.type === 'MULTIPLE_CHOICE' && (
            <div className={`flex flex-wrap items-center gap-1 p-1 rounded-xl border ${theme.pillClass}`}>
              {(
                [
                  ['BAR', tx({ vi: 'Cột đứng', en: 'Columns', zh: '柱状图' })],
                  ['HORIZONTAL_BAR', tx({ vi: 'Thanh ngang', en: 'Bars', zh: '条形图' })],
                  ['DONUT', 'Donut %'],
                  ['DOTS', tx({ vi: 'Chấm tròn', en: 'Dots', zh: '圆点图' })],
                ] as Array<[PollChartType, string]>
              ).map(([ct, lbl]) => (
                <button
                  key={ct}
                  type="button"
                  onClick={() => void applyUpdate({ chartType: ct })}
                  className={`px-2.5 py-1.5 rounded-lg text-xs font-bold transition ${
                    (currentQuestion.chartType ?? 'BAR') === ct
                      ? 'bg-indigo-600 text-white shadow-2xs'
                      : 'opacity-80 hover:opacity-100'
                  }`}
                >
                  {lbl}
                </button>
              ))}
            </div>
          )}

          {currentQuestion.type === 'OPEN_ENDED' && (
            <div className={`flex items-center gap-1 p-1 rounded-xl border ${theme.pillClass}`}>
              {(
                [
                  ['GRID', tx({ vi: 'Lưới thẻ', en: 'Card Grid', zh: '卡片网格' })],
                  ['FLOW', tx({ vi: 'Dòng chảy', en: 'Flow', zh: '滚动流' })],
                ] as Array<[OpenEndedLayout, string]>
              ).map(([lo, lbl]) => (
                <button
                  key={lo}
                  type="button"
                  onClick={() => void applyUpdate({ openEndedLayout: lo })}
                  className={`px-2.5 py-1.5 rounded-lg text-xs font-bold transition ${
                    (currentQuestion.openEndedLayout ?? 'GRID') === lo
                      ? 'bg-emerald-600 text-white shadow-2xs'
                      : 'opacity-80 hover:opacity-100'
                  }`}
                >
                  {lbl}
                </button>
              ))}
            </div>
          )}

          {/* Presenter Controls */}
          <div className="flex flex-wrap items-center gap-1.5 relative">
            <button
              type="button"
              onClick={() => setShowThemePicker((v) => !v)}
              className={`px-3 py-2 rounded-xl text-xs font-bold border flex items-center gap-1.5 ${theme.pillClass}`}
            >
              <Palette className="w-3.5 h-3.5" />{' '}
              {tx({ vi: 'Giao diện', en: 'Theme', zh: '主题' })}
            </button>

            {showThemePicker && (
              <div className="absolute bottom-14 right-0 w-72 rounded-2xl bg-white text-ink-900 border border-slate-200 shadow-2xl p-3 grid grid-cols-2 gap-2 z-50">
                {POLL_THEME_LIST.map((t) => (
                  <button
                    key={t.id}
                    type="button"
                    onClick={() => {
                      void applyUpdate({ themeId: t.id });
                      setShowThemePicker(false);
                    }}
                    className={`rounded-xl border p-1.5 text-left transition ${
                      t.id === theme.id ? 'border-indigo-600 ring-2 ring-indigo-200' : 'border-slate-200'
                    }`}
                  >
                    <div
                      className="h-8 rounded-lg bg-cover bg-center mb-1"
                      style={{
                        backgroundImage: `url(${t.backdropUrl})`,
                        backgroundColor: t.swatchColor,
                      }}
                    />
                    <div className="text-[11px] font-bold truncate">{getLocalizedPollThemeName(t)}</div>
                  </button>
                ))}
              </div>
            )}

            <button
              type="button"
              onClick={() => void applyUpdate({ hideResults: !session.hideResults })}
              className={`px-3 py-2 rounded-xl text-xs font-bold border flex items-center gap-1.5 ${
                session.hideResults
                  ? 'bg-indigo-600 text-white border-indigo-600'
                  : theme.pillClass
              }`}
              title={tx({ vi: 'Phím tắt: H', en: 'Shortcut: H', zh: '快捷键：H' })}
            >
              {session.hideResults ? <Eye className="w-3.5 h-3.5" /> : <EyeOff className="w-3.5 h-3.5" />}
              {session.hideResults
                ? tx({ vi: 'Hiện kết quả', en: 'Show Results', zh: '显示结果' })
                : tx({ vi: 'Ẩn kết quả', en: 'Hide Results', zh: '隐藏结果' })}
            </button>

            <button
              type="button"
              onClick={() => void applyUpdate({ isLocked: !session.isLocked })}
              className={`px-3 py-2 rounded-xl text-xs font-bold border flex items-center gap-1.5 ${
                session.isLocked
                  ? 'bg-amber-400 text-slate-950 border-amber-400'
                  : theme.pillClass
              }`}
              title={tx({ vi: 'Phím tắt: L', en: 'Shortcut: L', zh: '快捷键：L' })}
            >
              {session.isLocked ? <Unlock className="w-3.5 h-3.5" /> : <Lock className="w-3.5 h-3.5" />}
              {session.isLocked
                ? tx({ vi: 'Mở khóa', en: 'Unlock', zh: '解锁投票' })
                : tx({ vi: 'Khóa vote', en: 'Lock Vote', zh: '锁定投票' })}
            </button>

            <button
              type="button"
              onClick={() => {
                if (
                  window.confirm(
                    tx({
                      vi: 'Xóa toàn bộ phiếu bầu của câu hỏi hiện tại để vote lại?',
                      en: 'Clear all votes for the current question to vote again?',
                      zh: '清空当前题目的所有投票并重新投票？',
                    }),
                  )
                ) {
                  void applyUpdate({ resetCurrentVotes: true });
                }
              }}
              className={`px-3 py-2 rounded-xl text-xs font-bold border flex items-center gap-1.5 ${theme.pillClass}`}
            >
              <RotateCcw className="w-3.5 h-3.5" /> {tx({ vi: 'Làm mới', en: 'Reset', zh: '重置' })}
            </button>

            <button
              type="button"
              onClick={handleExportExcel}
              className="px-3 py-2 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white flex items-center gap-1.5 shadow-xs"
            >
              <Download className="w-3.5 h-3.5" /> Excel
            </button>
          </div>
        </div>
      </footer>

      {/* Big QR Lobby Curtain Modal */}
      {showQrModal && qrDataUrl && (
        <div
          className="fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-md flex items-center justify-center p-4"
          onClick={() => setShowQrModal(false)}
        >
          <div
            className="bg-white rounded-[2rem] p-6 sm:p-10 max-w-lg w-full text-center space-y-5 shadow-2xl relative"
            onClick={(e) => e.stopPropagation()}
          >
            <button
              type="button"
              onClick={() => setShowQrModal(false)}
              className="absolute top-4 right-4 p-2 rounded-xl hover:bg-slate-100 text-ink-500"
            >
              <X className="w-5 h-5" />
            </button>
            <div className="space-y-1">
              <span className="inline-block px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-[11px] font-extrabold uppercase tracking-wider">
                {tx({ vi: 'Mời cả lớp tham gia', en: 'Invite the Class', zh: '邀请全班参与' })}
              </span>
              <h2 className="text-xl sm:text-2xl font-black text-ink-900">
                {tx({
                  vi: 'Quét mã QR để bình chọn ngay',
                  en: 'Scan QR Code to Vote Now',
                  zh: '扫描二维码立即投票',
                })}
              </h2>
            </div>
            <img
              src={qrDataUrl}
              alt={tx({
                vi: 'QR Code tham gia khảo sát',
                en: 'Poll join QR code',
                zh: '加入课堂调查二维码',
              })}
              className="w-72 h-72 mx-auto rounded-2xl border-2 border-slate-200 p-2 bg-white shadow-sm"
            />
            <div className="space-y-1.5">
              <div className="text-xs font-semibold text-ink-500">
                {tx({ vi: 'Hoặc truy cập', en: 'Or visit', zh: '或访问' })}{' '}
                <span className="font-mono font-bold text-ink-800">{window.location.host}/vote</span>{' '}
                {tx({ vi: 'và nhập mã PIN:', en: 'and enter PIN:', zh: '并输入 PIN 码：' })}
              </div>
              <div className="text-4xl font-mono font-black tracking-[0.22em] text-indigo-700">
                {session.pollPin}
              </div>
            </div>
          </div>
        </div>
      )}

      {showQrCardScanner && currentQuestion && (
        <Suspense fallback={null}>
          <QrVotingScannerModal
            open={showQrCardScanner}
            onClose={() => setShowQrCardScanner(false)}
            mode="POLL"
            questionTitle={currentQuestion.title}
            optionLabels={(['A', 'B', 'C', 'D'] as const).map((ltr, idx) => ({
              key: ltr,
              id: currentQuestion.options?.[idx]?.id ?? ltr,
              text:
                currentQuestion.options?.[idx]?.text ??
                `${tx({ vi: 'Phương án', en: 'Option', zh: '选项' })} ${ltr}`,
            }))}
            onSubmitBatch={async (cards) => {
              const opts = currentQuestion.options ?? [];
              let submitted = 0;
              for (const c of cards) {
                const idx = ['A', 'B', 'C', 'D'].indexOf(c.choice);
                const targetOpt = opts[idx];
                if (!targetOpt) continue;
                const res = await submitPollVote({
                  sessionId: session.id,
                  pollPin: session.pollPin,
                  questionIndex: session.currentQIndex,
                  voterName: c.studentName,
                  deviceToken: `qr_card_${c.cardNumber}`,
                  payload: { optionIds: [targetOpt.id] },
                });
                if (res.ok) submitted += 1;
              }
              await refresh();
              return {
                ok: submitted > 0,
                submittedCount: submitted,
                message:
                  submitted > 0
                    ? tx({
                        vi: `Đã ghi nhận ${submitted} phiếu thẻ QR lên màn chiếu!`,
                        en: `Recorded ${submitted} QR card votes onto the screen!`,
                        zh: `已将 ${submitted} 份 QR 答题卡投票录入大屏！`,
                      })
                    : tx({
                        vi: 'Chưa ghi nhận được phiếu hợp lệ (kiểm tra lại số phương án câu hỏi hoặc trạng thái khóa vote).',
                        en: 'No valid votes recorded (check the question options count or voting lock state).',
                        zh: '尚未记录到有效投票（请检查题目选项数或投票锁定状态）。',
                      }),
              };
            }}
          />
        </Suspense>
      )}

      <Suspense fallback={null}>
        <TeacherStageToolbar />
      </Suspense>
    </div>
  );
};

export default PollHostPage;
