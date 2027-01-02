import React, { useEffect, useMemo, useRef, useState } from 'react';
import {
  CheckCircle2,
  Clock,
  RotateCcw,
  ShieldCheck,
  Sparkles,
} from 'lucide-react';
import { useTranslation } from '../../i18n';
import { MathText } from '../common/MathText';
import type { VideoCheckpoint, VideoCheckpointAnswer } from '../../types/academyPro';

interface Props {
  embedUrl: string;
  title: string;
  checkpoints: VideoCheckpoint[];
  preventSkipping?: boolean;
  pauseOnTabSwitch?: boolean;
  initialMaxWatchedSec?: number;
  initialAnswers?: Record<string, VideoCheckpointAnswer>;
  onCheckpointProgress?: (data: {
    maxWatchedSec: number;
    rewindBuckets: Record<string, number>;
    checkpointAnswers: Record<string, VideoCheckpointAnswer>;
  }) => void;
}

declare global {
  interface Window {
    YT?: {
      Player: new (
        el: HTMLElement | string,
        opts: Record<string, unknown>,
      ) => {
        getCurrentTime: () => number;
        seekTo: (sec: number, allowSeekAhead?: boolean) => void;
        pauseVideo: () => void;
        playVideo: () => void;
        destroy: () => void;
      };
    };
    onYouTubeIframeAPIReady?: () => void;
  }
}

function extractYouTubeVideoId(embedUrl: string): string | null {
  const m = embedUrl.match(/youtube(?:-nocookie)?\.com\/embed\/([A-Za-z0-9_-]{11})/);
  return m ? m[1] : null;
}

export const LmsInteractiveVideoPlayer: React.FC<Props> = ({
  embedUrl,
  title,
  checkpoints,
  preventSkipping = true,
  pauseOnTabSwitch = true,
  initialMaxWatchedSec = 0,
  initialAnswers = {},
  onCheckpointProgress,
}) => {
  const { tx } = useTranslation();
  const ytVideoId = useMemo(() => extractYouTubeVideoId(embedUrl), [embedUrl]);
  const containerRef = useRef<HTMLDivElement | null>(null);
  const playerRef = useRef<{
    getCurrentTime: () => number;
    seekTo: (sec: number, allowSeekAhead?: boolean) => void;
    pauseVideo: () => void;
    playVideo: () => void;
    destroy: () => void;
  } | null>(null);

  const sortedCheckpoints = useMemo(
    () => [...checkpoints].sort((a, b) => a.timestampSec - b.timestampSec),
    [checkpoints],
  );

  const [answers, setAnswers] = useState<Record<string, VideoCheckpointAnswer>>(initialAnswers);
  const [activeCheckpoint, setActiveCheckpoint] = useState<VideoCheckpoint | null>(null);
  const [selectedOptId, setSelectedOptId] = useState('');
  const [feedback, setFeedback] = useState<'NONE' | 'CORRECT' | 'WRONG'>('NONE');
  const maxWatchedRef = useRef(initialMaxWatchedSec);
  const lastTimeRef = useRef(0);
  const rewindBucketsRef = useRef<Record<string, number>>({});
  const triggeredIdsRef = useRef<Set<string>>(new Set(Object.keys(initialAnswers)));

  useEffect(() => {
    if (!ytVideoId || !containerRef.current) return;

    let cancelled = false;
    let pollTimer: number | null = null;

    const mountPlayer = () => {
      if (cancelled || !containerRef.current || !window.YT?.Player) return;
      const mountEl = document.createElement('div');
      containerRef.current.innerHTML = '';
      containerRef.current.appendChild(mountEl);

      playerRef.current = new window.YT.Player(mountEl, {
        videoId: ytVideoId,
        width: '100%',
        height: '100%',
        playerVars: { rel: 0, modestbranding: 1 },
        events: {
          onReady: () => {
            pollTimer = window.setInterval(() => {
              const p = playerRef.current;
              if (!p) return;
              let cur = 0;
              try {
                cur = p.getCurrentTime();
              } catch {
                return;
              }

              // Track rewind heatmap buckets (30s intervals)
              if (cur + 3 < lastTimeRef.current) {
                const b = String(Math.floor(cur / 30));
                rewindBucketsRef.current[b] = (rewindBucketsRef.current[b] ?? 0) + 1;
              }

              // Enforce High-Water-Mark skip prevention
              if (preventSkipping && cur > maxWatchedRef.current + 3) {
                p.seekTo(maxWatchedRef.current, true);
                return;
              }
              if (cur > maxWatchedRef.current) {
                maxWatchedRef.current = cur;
              }
              lastTimeRef.current = cur;

              // Trigger due checkpoint
              for (const cp of sortedCheckpoints) {
                if (
                  !triggeredIdsRef.current.has(cp.id) &&
                  cur >= cp.timestampSec &&
                  cur <= cp.timestampSec + 3
                ) {
                  triggeredIdsRef.current.add(cp.id);
                  p.pauseVideo();
                  setSelectedOptId('');
                  setFeedback('NONE');
                  setActiveCheckpoint(cp);
                  break;
                }
              }
            }, 600);
          },
        },
      });
    };

    if (window.YT?.Player) {
      mountPlayer();
    } else {
      const prevCb = window.onYouTubeIframeAPIReady;
      window.onYouTubeIframeAPIReady = () => {
        prevCb?.();
        mountPlayer();
      };
      if (!document.querySelector('script[src*="youtube.com/iframe_api"]')) {
        const s = document.createElement('script');
        s.src = 'https://www.youtube.com/iframe_api';
        s.async = true;
        document.head.appendChild(s);
      }
    }

    const handleVisibility = () => {
      if (pauseOnTabSwitch && document.hidden) {
        try {
          playerRef.current?.pauseVideo();
        } catch {
          // ignore
        }
      }
    };
    document.addEventListener('visibilitychange', handleVisibility);

    return () => {
      cancelled = true;
      if (pollTimer !== null) window.clearInterval(pollTimer);
      document.removeEventListener('visibilitychange', handleVisibility);
      try {
        playerRef.current?.destroy();
      } catch {
        // ignore
      }
      playerRef.current = null;
    };
  }, [ytVideoId, preventSkipping, pauseOnTabSwitch, sortedCheckpoints]);

  const handleResume = () => {
    setActiveCheckpoint(null);
    setFeedback('NONE');
    try {
      playerRef.current?.playVideo();
    } catch {
      // ignore
    }
  };

  const handleCheckAnswer = () => {
    if (!activeCheckpoint?.question) {
      handleResume();
      return;
    }
    const correctIds = activeCheckpoint.question.correctOptionIds ?? [];
    const isCorrect = correctIds.includes(selectedOptId);
    setFeedback(isCorrect ? 'CORRECT' : 'WRONG');

    const prev = answers[activeCheckpoint.id];
    const nextAnswers: Record<string, VideoCheckpointAnswer> = {
      ...answers,
      [activeCheckpoint.id]: {
        checkpointId: activeCheckpoint.id,
        answeredAt: new Date().toISOString(),
        isCorrect,
        attempts: (prev?.attempts ?? 0) + 1,
        selectedPayload: [selectedOptId],
      },
    };
    setAnswers(nextAnswers);
    onCheckpointProgress?.({
      maxWatchedSec: Math.round(maxWatchedRef.current),
      rewindBuckets: { ...rewindBucketsRef.current },
      checkpointAnswers: nextAnswers,
    });
  };

  const handleRewatchSegment = () => {
    if (!activeCheckpoint) return;
    const fromSec = Math.max(0, activeCheckpoint.rewatchFromSec ?? activeCheckpoint.timestampSec - 30);
    triggeredIdsRef.current.delete(activeCheckpoint.id);
    setActiveCheckpoint(null);
    setFeedback('NONE');
    try {
      playerRef.current?.seekTo(fromSec, true);
      playerRef.current?.playVideo();
    } catch {
      // ignore
    }
  };

  if (!ytVideoId) {
    return (
      <div className="aspect-video w-full rounded-2xl overflow-hidden border border-slate-200 bg-black shadow-sm">
        <iframe
          src={embedUrl}
          title={title}
          className="w-full h-full"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
          allowFullScreen
        />
      </div>
    );
  }

  return (
    <div className="space-y-2.5">
      <div className="relative aspect-video w-full rounded-2xl overflow-hidden border border-slate-200 bg-black shadow-sm">
        <div ref={containerRef} className="w-full h-full" />

        {activeCheckpoint && (
          <div className="absolute inset-0 z-20 bg-slate-950/85 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
            <div className="w-full max-w-lg rounded-2xl bg-white p-5 space-y-3 shadow-2xl">
              <div className="flex items-center justify-between">
                <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 text-[11px] font-extrabold">
                  <Sparkles className="w-3.5 h-3.5" />
                  {activeCheckpoint.kind === 'QUESTION'
                    ? tx({ vi: 'Câu hỏi kiểm tra hiểu bài', en: 'Interactive Checkpoint Quiz', zh: '视频互动测验' })
                    : tx({ vi: 'Lưu ý từ Giảng viên', en: 'Instructor Callout', zh: '教师重点提示' })}
                </span>
                <span className="text-[11px] font-mono text-ink-500 inline-flex items-center gap-1">
                  <Clock className="w-3 h-3" />
                  {Math.floor(activeCheckpoint.timestampSec / 60)}:
                  {String(activeCheckpoint.timestampSec % 60).padStart(2, '0')}
                </span>
              </div>

              {activeCheckpoint.kind === 'QUESTION' && activeCheckpoint.question ? (
                <div className="space-y-3">
                  <div className="text-sm font-bold text-ink-900">
                    <MathText text={activeCheckpoint.question.content} />
                  </div>
                  <div className="space-y-1.5">
                    {(activeCheckpoint.question.options ?? []).map((opt) => (
                      <button
                        key={opt.id}
                        type="button"
                        onClick={() => setSelectedOptId(opt.id)}
                        className={`w-full text-left px-3 py-2 rounded-xl border text-xs font-semibold transition ${
                          selectedOptId === opt.id
                            ? 'border-brand-600 bg-brand-50 text-brand-900'
                            : 'border-slate-200 hover:bg-slate-50 text-ink-800'
                        }`}
                      >
                        <MathText text={opt.text} />
                      </button>
                    ))}
                  </div>

                  {feedback === 'CORRECT' && (
                    <div className="p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-1.5">
                      <CheckCircle2 className="w-4 h-4 shrink-0" />
                      <span>
                        {tx({ vi: 'Chính xác! Bạn có thể tiếp tục xem bài giảng.', en: 'Correct! You may continue watching.', zh: '回答正确！您可以继续观看视频。' })}
                      </span>
                    </div>
                  )}

                  {feedback === 'WRONG' && (
                    <div className="p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-2">
                      <div>
                        {tx({
                          vi: 'Chưa chính xác. Hãy xem lại đoạn giảng vừa rồi để nắm chắc kiến thức.',
                          en: 'Not quite right. Rewatch the explanation segment and try again.',
                          zh: '回答有误，建议回看刚才的讲解片段后再试一次。',
                        })}
                      </div>
                      <button
                        type="button"
                        onClick={handleRewatchSegment}
                        className="px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-bold inline-flex items-center gap-1.5"
                      >
                        <RotateCcw className="w-3.5 h-3.5" />
                        <span>
                          {tx({ vi: 'Xem lại đoạn giải thích', en: 'Rewatch Explanation Segment', zh: '回看讲解片段' })}
                        </span>
                      </button>
                    </div>
                  )}

                  <div className="flex justify-end gap-2 pt-1">
                    {feedback === 'CORRECT' ? (
                      <button
                        type="button"
                        onClick={handleResume}
                        className="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold"
                      >
                        {tx({ vi: 'Tiếp tục xem video', en: 'Continue Video', zh: '继续观看视频' })}
                      </button>
                    ) : (
                      <button
                        type="button"
                        disabled={!selectedOptId}
                        onClick={handleCheckAnswer}
                        className="px-4 py-2 rounded-xl bg-brand-600 disabled:opacity-50 text-white text-xs font-bold"
                      >
                        {tx({ vi: 'Kiểm tra đáp án', en: 'Submit Answer', zh: '提交答案' })}
                      </button>
                    )}
                  </div>
                </div>
              ) : (
                <div className="space-y-3">
                  <p className="text-sm text-ink-800 font-medium">{activeCheckpoint.noteText}</p>
                  <div className="flex justify-end">
                    <button
                      type="button"
                      onClick={handleResume}
                      className="px-4 py-2 rounded-xl bg-brand-600 text-white text-xs font-bold"
                    >
                      {tx({ vi: 'Đã hiểu — Tiếp tục xem', en: 'Got it — Resume', zh: '已了解 — 继续观看' })}
                    </button>
                  </div>
                </div>
              )}
            </div>
          </div>
        )}
      </div>

      {/* Status pill bar */}
      <div className="flex flex-wrap items-center justify-between gap-2 px-3 py-2 rounded-xl bg-indigo-50/70 border border-indigo-200 text-[11px] font-semibold text-indigo-900">
        <span className="inline-flex items-center gap-1.5">
          <ShieldCheck className="w-3.5 h-3.5 text-indigo-600" />
          {tx({
            vi: `Video Tương tác: ${sortedCheckpoints.length} điểm neo${preventSkipping ? ' · Khóa tua nhanh' : ''}`,
            en: `Interactive Video: ${sortedCheckpoints.length} checkpoints${preventSkipping ? ' · Skip prevention active' : ''}`,
            zh: `互动视频：${sortedCheckpoints.length} 个测验节点${preventSkipping ? ' · 已开启防快进' : ''}`,
          })}
        </span>
        <span>
          {Object.values(answers).filter((a) => a.isCorrect).length}/
          {sortedCheckpoints.filter((c) => c.kind === 'QUESTION').length}{' '}
          {tx({ vi: 'câu đúng', en: 'correct', zh: '题正确' })}
        </span>
      </div>
    </div>
  );
};
