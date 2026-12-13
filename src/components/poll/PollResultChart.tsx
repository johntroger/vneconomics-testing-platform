import React, { useEffect, useMemo, useRef, useState } from 'react';
import { Crosshair, Eye, EyeOff, Pin, Sparkles, Trophy } from 'lucide-react';
import {
  POLL_COLORS,
  type PollAggregation,
  type PollQuestion,
} from '../../types/poll';
import {
  getPollTheme,
  type PollThemeConfig,
} from '../../data/pollThemes';
import { useTranslation } from '../../i18n';

interface PollResultChartProps {
  question: PollQuestion;
  questionIndex?: number;
  aggregation: PollAggregation;
  totalVotes: number;
  hideResults?: boolean;
  isHost?: boolean;
  compact?: boolean;
  theme?: PollThemeConfig;
  onToggleHideItem?: (key: string) => void;
  onTogglePinItem?: (key: string) => void;
}

function useAnimatedNumber(target: number, durationMs = 450): number {
  const [display, setDisplay] = useState(target);
  const prevRef = useRef(target);

  useEffect(() => {
    const startVal = prevRef.current;
    const diff = target - startVal;
    if (Math.abs(diff) < 0.01) {
      setDisplay(target);
      prevRef.current = target;
      return;
    }
    let raf = 0;
    const startTime = performance.now();
    const tick = (now: number) => {
      const t = Math.min(1, (now - startTime) / durationMs);
      const eased = 1 - Math.pow(1 - t, 3);
      const next = startVal + diff * eased;
      setDisplay(next);
      if (t < 1) {
        raf = requestAnimationFrame(tick);
      } else {
        prevRef.current = target;
      }
    };
    raf = requestAnimationFrame(tick);
    return () => cancelAnimationFrame(raf);
  }, [target, durationMs]);

  return display;
}

const AnimatedInt: React.FC<{ value: number }> = ({ value }) => {
  const v = useAnimatedNumber(value);
  return <>{Math.round(v)}</>;
};

interface PlacedWord {
  word: string;
  norm: string;
  count: number;
  hidden?: boolean;
  x: number;
  y: number;
  fontSize: number;
  color: string;
}

function buildSpiralWordLayout(
  words: PollAggregation['wordCounts'],
  palette: string[],
  compact: boolean,
): { width: number; height: number; items: PlacedWord[] } {
  const width = compact ? 380 : 720;
  const height = compact ? 200 : 340;
  const cx = width / 2;
  const cy = height / 2;

  if (words.length === 0) return { width, height, items: [] };

  const maxCount = Math.max(1, ...words.map((w) => w.count));
  const minCount = Math.min(...words.map((w) => w.count));
  const minSize = compact ? 13 : 17;
  const maxSize = compact ? 28 : 52;

  const placedBoxes: Array<{ x1: number; y1: number; x2: number; y2: number }> = [];
  const items: PlacedWord[] = [];

  words.slice(0, compact ? 24 : 50).forEach((item, idx) => {
    const ratio =
      maxCount === minCount ? 0.65 : (item.count - minCount) / (maxCount - minCount);
    const fontSize = Math.round(minSize + ratio * (maxSize - minSize));
    const estW = Math.max(32, item.word.length * fontSize * 0.58 + (item.count > 1 ? 16 : 6));
    const estH = fontSize * 1.18;

    let chosenX = cx;
    let chosenY = cy;
    let placed = false;

    for (let step = 0; step < 320; step += 1) {
      const angle = step * 0.35;
      const radius = 4 * Math.sqrt(step);
      const px = cx + Math.cos(angle) * radius * 1.45;
      const py = cy + Math.sin(angle) * radius * 0.85;

      const x1 = px - estW / 2;
      const x2 = px + estW / 2;
      const y1 = py - estH / 2;
      const y2 = py + estH / 2;

      if (x1 < 6 || x2 > width - 6 || y1 < 6 || y2 > height - 6) continue;

      const collides = placedBoxes.some(
        (b) => !(x2 + 6 < b.x1 || x1 - 6 > b.x2 || y2 + 4 < b.y1 || y1 - 4 > b.y2),
      );
      if (!collides) {
        placedBoxes.push({ x1, y1, x2, y2 });
        chosenX = px;
        chosenY = py;
        placed = true;
        break;
      }
    }

    if (placed) {
      items.push({
        word: item.word,
        norm: item.norm,
        count: item.count,
        hidden: item.hidden,
        x: chosenX,
        y: chosenY,
        fontSize,
        color: palette[idx % palette.length],
      });
    }
  });

  return { width, height, items };
}

export const PollResultChart: React.FC<PollResultChartProps> = ({
  question,
  questionIndex = 0,
  aggregation,
  totalVotes,
  hideResults = false,
  isHost = false,
  compact = false,
  theme,
  onToggleHideItem,
  onTogglePinItem,
}) => {
  const { tx } = useTranslation();
  const activeTheme = theme ?? getPollTheme('nordic-daylight');
  const isDark = activeTheme.isDark;
  const palette = activeTheme.chartPalette.length ? activeTheme.chartPalette : POLL_COLORS;
  const options = question.options ?? [];

  const textMain = activeTheme.textPrimaryClass;
  const textSub = activeTheme.textSecondaryClass;
  const trackBg = isDark ? 'bg-white/10' : 'bg-slate-100';
  const cardSurface = activeTheme.innerSurfaceClass;

  const optionStats = useMemo(() => {
    const counts = aggregation.optionCounts ?? {};
    const totalSelections = options.reduce((sum, o) => sum + (counts[o.id] ?? 0), 0);
    const maxCount = Math.max(1, ...options.map((o) => counts[o.id] ?? 0));
    return {
      totalSelections,
      maxCount,
      rows: options.map((opt, idx) => {
        const count = counts[opt.id] ?? 0;
        const pct = totalSelections > 0 ? Math.round((count / totalSelections) * 100) : 0;
        const color = opt.color || palette[idx % palette.length];
        return { opt, count, pct, color, idx };
      }),
    };
  }, [options, aggregation.optionCounts, palette]);

  if (hideResults) {
    return (
      <div
        className={`flex flex-col items-center justify-center text-center rounded-2xl border-2 border-dashed ${
          isDark ? 'border-white/20 bg-white/5' : 'border-slate-200 bg-slate-50/70'
        } ${compact ? 'py-8 px-4' : 'py-16 px-6'}`}
      >
        <div
          className={`w-12 h-12 rounded-2xl flex items-center justify-center mb-3 ${
            isDark ? 'bg-white/10 text-cyan-300' : 'bg-indigo-50 text-indigo-600'
          }`}
        >
          <EyeOff className="w-6 h-6" />
        </div>
        <p className={`${compact ? 'text-sm' : 'text-lg'} font-extrabold ${textMain}`}>
          {tx({
            vi: 'Kết quả đang được tạm ẩn',
            en: 'Results are currently hidden',
            zh: '结果已暂时隐藏',
          })}
        </p>
        <p className={`${compact ? 'text-[11px]' : 'text-sm'} ${textSub} mt-1`}>
          {tx({ vi: 'Đã ghi nhận', en: 'Recorded', zh: '已收到' })}{' '}
          <span className="font-mono font-bold" style={{ color: activeTheme.accentHex }}>
            <AnimatedInt value={totalVotes} />
          </span>{' '}
          {tx({
            vi: 'lượt phản hồi — bấm Hiện kết quả để công bố.',
            en: 'responses — click Show Results to reveal.',
            zh: '条反馈 — 点击“显示结果”即可公布。',
          })}
        </p>
      </div>
    );
  }

  const questionMedia = question.imageUrl ? (
    <div className={compact ? 'mb-3' : 'mb-5'}>
      <img
        src={question.imageUrl}
        alt={question.title}
        className={`mx-auto rounded-2xl object-contain border ${
          isDark ? 'border-white/15 bg-black/20' : 'border-slate-200 bg-white'
        } ${compact ? 'max-h-28' : 'max-h-52'}`}
      />
    </div>
  ) : null;

  // 1. MULTIPLE CHOICE (4 chart modes)
  if (question.type === 'MULTIPLE_CHOICE') {
    const chartType = question.chartType ?? 'BAR';

    if (chartType === 'BAR') {
      const barMaxH = compact ? 125 : 260;
      return (
        <div className="w-full">
          {questionMedia}
          <div
            className="grid gap-3 sm:gap-5 items-end pt-6 pb-2"
            style={{
              gridTemplateColumns: `repeat(${Math.max(1, optionStats.rows.length)}, minmax(0, 1fr))`,
            }}
          >
            {optionStats.rows.map(({ opt, count, pct, color }) => {
              const heightPx =
                totalVotes === 0 || count === 0
                  ? 8
                  : Math.max(22, Math.round((count / optionStats.maxCount) * barMaxH));
              return (
                <div key={opt.id} className="flex flex-col items-center min-w-0">
                  <div className="mb-1.5 text-center">
                    <span
                      className={`font-mono font-black ${textMain} ${
                        compact ? 'text-sm' : 'text-xl sm:text-2xl'
                      }`}
                    >
                      <AnimatedInt value={count} />
                    </span>
                    <span
                      className={`block font-semibold ${textSub} ${
                        compact ? 'text-[10px]' : 'text-xs'
                      }`}
                    >
                      {pct}%
                    </span>
                  </div>
                  <div
                    className="w-full flex items-end justify-center"
                    style={{ height: `${barMaxH}px` }}
                  >
                    <div
                      className="w-full max-w-[116px] rounded-t-2xl transition-all duration-700 ease-[cubic-bezier(0.32,0.72,0,1)] relative overflow-hidden"
                      style={{
                        height: `${heightPx}px`,
                        background: `linear-gradient(180deg, ${color} 0%, ${color}CC 100%)`,
                        boxShadow: count > 0 ? `0 8px 24px -6px ${color}66` : 'none',
                        opacity: count === 0 ? 0.3 : 1,
                      }}
                    >
                      <div className="absolute inset-x-0 top-0 h-1/3 bg-gradient-to-b from-white/25 to-transparent pointer-events-none" />
                    </div>
                  </div>
                  <div
                    className="w-full h-1 rounded-full mt-0.5 mb-2"
                    style={{ backgroundColor: color }}
                  />
                  <p
                    className={`text-center font-bold ${textMain} leading-snug break-words w-full px-1 ${
                      compact ? 'text-[11px] line-clamp-2' : 'text-xs sm:text-sm'
                    }`}
                  >
                    {opt.text}
                  </p>
                </div>
              );
            })}
          </div>
        </div>
      );
    }

    if (chartType === 'HORIZONTAL_BAR') {
      return (
        <div>
          {questionMedia}
          <div className={compact ? 'space-y-2.5' : 'space-y-4'}>
            {optionStats.rows.map(({ opt, count, pct, color }) => {
              const widthPct =
                optionStats.totalSelections > 0
                  ? Math.max(count > 0 ? 6 : 0, Math.round((count / optionStats.maxCount) * 100))
                  : 0;
              return (
                <div key={opt.id} className="space-y-1.5">
                  <div className="flex items-baseline justify-between gap-3">
                    <span
                      className={`font-bold ${textMain} ${
                        compact ? 'text-xs' : 'text-sm sm:text-base'
                      }`}
                    >
                      {opt.text}
                    </span>
                    <span
                      className={`font-mono font-extrabold ${textMain} shrink-0 ${
                        compact ? 'text-xs' : 'text-sm sm:text-base'
                      }`}
                    >
                      <AnimatedInt value={count} />{' '}
                      <span className={`${textSub} font-semibold`}>({pct}%)</span>
                    </span>
                  </div>
                  <div
                    className={`w-full rounded-xl ${trackBg} overflow-hidden ${
                      compact ? 'h-6' : 'h-10'
                    }`}
                  >
                    <div
                      className="h-full rounded-xl transition-all duration-700 ease-[cubic-bezier(0.32,0.72,0,1)] relative"
                      style={{
                        width: `${widthPct}%`,
                        background: `linear-gradient(90deg, ${color}CC 0%, ${color} 100%)`,
                        boxShadow: count > 0 ? `0 0 18px -4px ${color}88` : 'none',
                      }}
                    />
                  </div>
                </div>
              );
            })}
          </div>
        </div>
      );
    }

    if (chartType === 'DONUT') {
      const size = compact ? 150 : 250;
      const strokeWidth = compact ? 26 : 40;
      const radius = (size - strokeWidth) / 2;
      const circumference = 2 * Math.PI * radius;
      let offsetAcc = 0;

      return (
        <div>
          {questionMedia}
          <div className="flex flex-col sm:flex-row items-center justify-center gap-6 sm:gap-10 py-2">
            <div className="relative shrink-0" style={{ width: size, height: size }}>
              <svg width={size} height={size} className="-rotate-90">
                <circle
                  cx={size / 2}
                  cy={size / 2}
                  r={radius}
                  fill="none"
                  stroke={isDark ? 'rgba(255,255,255,0.1)' : '#F1F5F9'}
                  strokeWidth={strokeWidth}
                />
                {optionStats.totalSelections > 0 &&
                  optionStats.rows.map(({ opt, count, color }) => {
                    if (count === 0) return null;
                    const segLen = (count / optionStats.totalSelections) * circumference;
                    const dashArray = `${segLen} ${Math.max(0, circumference - segLen)}`;
                    const dashOffset = -offsetAcc;
                    offsetAcc += segLen;
                    return (
                      <circle
                        key={opt.id}
                        cx={size / 2}
                        cy={size / 2}
                        r={radius}
                        fill="none"
                        stroke={color}
                        strokeWidth={strokeWidth}
                        strokeDasharray={dashArray}
                        strokeDashoffset={dashOffset}
                        className="transition-all duration-700 ease-[cubic-bezier(0.32,0.72,0,1)]"
                      />
                    );
                  })}
              </svg>
              <div className="absolute inset-0 flex flex-col items-center justify-center text-center pointer-events-none">
                <span
                  className={`font-mono font-black ${textMain} ${
                    compact ? 'text-xl' : 'text-3xl sm:text-4xl'
                  }`}
                >
                  <AnimatedInt value={totalVotes} />
                </span>
                <span className={`text-[11px] font-semibold uppercase tracking-wider ${textSub}`}>
                  {tx({ vi: 'Lượt chọn', en: 'Votes', zh: '票数' })}
                </span>
              </div>
            </div>

            <div className="flex-1 w-full max-w-md space-y-2">
              {optionStats.rows.map(({ opt, count, pct, color }) => (
                <div
                  key={opt.id}
                  className={`flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl border ${cardSurface}`}
                >
                  <div className="flex items-center gap-2.5 min-w-0">
                    <span
                      className="w-3.5 h-3.5 rounded-full shrink-0"
                      style={{ backgroundColor: color, boxShadow: `0 0 10px ${color}88` }}
                    />
                    <span
                      className={`font-bold ${textMain} truncate ${
                        compact ? 'text-xs' : 'text-sm'
                      }`}
                    >
                      {opt.text}
                    </span>
                  </div>
                  <span className={`font-mono font-extrabold ${textMain} text-xs sm:text-sm shrink-0`}>
                    {count} ({pct}%)
                  </span>
                </div>
              ))}
            </div>
          </div>
        </div>
      );
    }

    // DOTS
    const maxDots = compact ? 36 : 80;
    return (
      <div>
        {questionMedia}
        <div
          className="grid gap-4 items-end pt-3"
          style={{
            gridTemplateColumns: `repeat(${Math.max(1, optionStats.rows.length)}, minmax(0, 1fr))`,
          }}
        >
          {optionStats.rows.map(({ opt, count, pct, color }) => {
            const shownDots = Math.min(count, maxDots);
            const overflow = count - shownDots;
            return (
              <div
                key={opt.id}
                className={`flex flex-col items-center justify-end rounded-2xl border p-3 min-h-[155px] ${cardSurface}`}
              >
                <div className="flex flex-wrap-reverse justify-center gap-1.5 mb-3 max-w-[145px]">
                  {Array.from({ length: shownDots }).map((_, i) => (
                    <span
                      key={i}
                      className={`rounded-full transition-transform duration-300 ${
                        compact ? 'w-2.5 h-2.5' : 'w-3.5 h-3.5'
                      }`}
                      style={{
                        backgroundColor: color,
                        boxShadow: `0 0 8px ${color}66`,
                      }}
                    />
                  ))}
                  {overflow > 0 && (
                    <span
                      className={`text-[11px] font-mono font-bold px-1.5 py-0.5 rounded-full border ${cardSurface} ${textMain}`}
                    >
                      +{overflow}
                    </span>
                  )}
                  {count === 0 && (
                    <span className={`text-[11px] italic ${textSub}`}>0</span>
                  )}
                </div>
                <div
                  className={`w-full border-t pt-2 text-center ${
                    isDark ? 'border-white/10' : 'border-slate-200'
                  }`}
                >
                  <div className={`font-mono font-black ${textMain} text-sm sm:text-base`}>
                    {count}{' '}
                    <span className={`text-xs font-semibold ${textSub}`}>({pct}%)</span>
                  </div>
                  <p
                    className={`font-bold ${textMain} mt-0.5 leading-snug ${
                      compact ? 'text-[11px]' : 'text-xs sm:text-sm'
                    }`}
                  >
                    {opt.text}
                  </p>
                </div>
              </div>
            );
          })}
        </div>
      </div>
    );
  }

  // 2. WORD CLOUD (Spiral Layout)
  if (question.type === 'WORD_CLOUD') {
    const words = aggregation.wordCounts ?? [];
    if (words.length === 0) {
      return (
        <div className={`py-12 text-center text-sm ${textSub}`}>
          {questionMedia}
          <Sparkles className="w-8 h-8 mx-auto mb-2 opacity-60" />
          {tx({
            vi: 'Chờ sinh viên gửi từ khóa để tạo Đám mây từ...',
            en: 'Waiting for students to submit keywords for the Word Cloud...',
            zh: '等待学生提交关键词以生成词云……',
          })}
        </div>
      );
    }

    const spiral = buildSpiralWordLayout(words, palette, compact);

    return (
      <div>
        {questionMedia}
        <div
          className="relative w-full mx-auto select-none overflow-hidden"
          style={{ maxWidth: spiral.width, height: spiral.height }}
        >
          {spiral.items.map((item) => {
            const hideKey = `word:${questionIndex}:${item.norm}`;
            return (
              <div
                key={item.norm}
                className={`group absolute -translate-x-1/2 -translate-y-1/2 inline-flex items-center gap-1 font-black leading-none whitespace-nowrap transition-all duration-500 ease-[cubic-bezier(0.32,0.72,0,1)] ${
                  item.hidden ? 'opacity-25 line-through' : ''
                }`}
                style={{
                  left: `${(item.x / spiral.width) * 100}%`,
                  top: `${(item.y / spiral.height) * 100}%`,
                  fontSize: `${item.fontSize}px`,
                  color: item.color,
                  textShadow: isDark ? `0 4px 18px ${item.color}44` : 'none',
                }}
                title={tx({
                  vi: `${item.word}: ${item.count} lượt`,
                  en: `${item.word}: ${item.count} votes`,
                  zh: `${item.word}: ${item.count} 次`,
                })}
              >
                <span>{item.word}</span>
                {item.count > 1 && (
                  <sup className={`text-[10px] font-mono font-bold ${textSub}`}>
                    {item.count}
                  </sup>
                )}
                {isHost && onToggleHideItem && (
                  <button
                    type="button"
                    onClick={() => onToggleHideItem(hideKey)}
                    className="opacity-0 group-hover:opacity-100 transition ml-0.5 p-1 rounded-full bg-white text-ink-700 hover:text-rose-600 shadow-sm"
                    title={
                      item.hidden
                        ? tx({
                            vi: 'Hiện lại từ này',
                            en: 'Show this word again',
                            zh: '重新显示此词',
                          })
                        : tx({
                            vi: 'Ẩn từ này',
                            en: 'Hide this word',
                            zh: '隐藏此词',
                          })
                    }
                  >
                    {item.hidden ? <Eye className="w-3 h-3" /> : <EyeOff className="w-3 h-3" />}
                  </button>
                )}
              </div>
            );
          })}
        </div>
      </div>
    );
  }

  // 3. OPEN ENDED
  if (question.type === 'OPEN_ENDED') {
    const responses = aggregation.openResponses ?? [];
    if (responses.length === 0) {
      return (
        <div className={`py-12 text-center text-sm ${textSub}`}>
          {questionMedia}
          {tx({
            vi: 'Chờ sinh viên gửi ý kiến phản hồi...',
            en: 'Waiting for students to submit responses...',
            zh: '等待学生提交反馈意见……',
          })}
        </div>
      );
    }
    const isFlow = question.openEndedLayout === 'FLOW';
    return (
      <div>
        {questionMedia}
        <div
          className={
            isFlow
              ? 'space-y-2.5 max-h-[380px] overflow-y-auto pr-1'
              : `grid gap-3 ${compact ? 'grid-cols-1 sm:grid-cols-2' : 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3'}`
          }
        >
          {responses.map((resp, idx) => {
            const accent = palette[idx % palette.length];
            return (
              <div
                key={resp.id}
                className={`rounded-2xl border p-3.5 transition-all ${
                  resp.hidden
                    ? 'opacity-35 border-dashed'
                    : resp.pinned
                      ? isDark
                        ? 'bg-amber-500/15 border-amber-400/60 ring-1 ring-amber-400/40'
                        : 'bg-amber-50/90 border-amber-300 shadow-sm ring-1 ring-amber-200'
                      : cardSurface
                }`}
                style={{ borderLeftWidth: 4, borderLeftColor: resp.pinned ? '#F59E0B' : accent }}
              >
                <div className="flex items-start justify-between gap-2">
                  <p
                    className={`font-semibold ${textMain} leading-relaxed break-words ${
                      compact ? 'text-xs' : 'text-sm sm:text-base'
                    }`}
                  >
                    {resp.text}
                  </p>
                  {isHost && (
                    <div className="flex items-center gap-1 shrink-0">
                      {onTogglePinItem && (
                        <button
                          type="button"
                          onClick={() => onTogglePinItem(`resp:${resp.id}`)}
                          className={`p-1.5 rounded-lg border transition ${
                            resp.pinned
                              ? 'bg-amber-500 text-white border-amber-500'
                              : 'bg-white/80 text-ink-600 border-slate-200 hover:text-amber-600'
                          }`}
                          title={
                            resp.pinned
                              ? tx({ vi: 'Bỏ ghim', en: 'Unpin', zh: '取消置顶' })
                              : tx({ vi: 'Ghim nổi bật', en: 'Pin highlight', zh: '置顶高亮' })
                          }
                        >
                          <Pin className="w-3.5 h-3.5" />
                        </button>
                      )}
                      {onToggleHideItem && (
                        <button
                          type="button"
                          onClick={() => onToggleHideItem(`resp:${resp.id}`)}
                          className="p-1.5 rounded-lg border bg-white/80 text-ink-600 border-slate-200 hover:text-rose-600 transition"
                          title={
                            resp.hidden
                              ? tx({ vi: 'Hiện lại', en: 'Show again', zh: '重新显示' })
                              : tx({
                                  vi: 'Ẩn khỏi màn hình chiếu',
                                  en: 'Hide from stage',
                                  zh: '从投屏中隐藏',
                                })
                          }
                        >
                          {resp.hidden ? <Eye className="w-3.5 h-3.5" /> : <EyeOff className="w-3.5 h-3.5" />}
                        </button>
                      )}
                    </div>
                  )}
                </div>
              </div>
            );
          })}
        </div>
      </div>
    );
  }

  // 4. SCALES / LIKERT (with Smooth Distribution Curve SVG)
  if (question.type === 'SCALES') {
    const min = question.scaleMin ?? 1;
    const max = question.scaleMax ?? 5;
    const steps: number[] = [];
    for (let v = min; v <= max; v += 1) steps.push(v);
    const statements = question.scaleStatements ?? [];

    return (
      <div className={compact ? 'space-y-3' : 'space-y-5'}>
        {questionMedia}
        <div className={`flex items-center justify-between text-[11px] font-bold px-1 ${textSub}`}>
          <span>
            {min}: {question.scaleMinLabel || tx({ vi: 'Thấp nhất', en: 'Lowest', zh: '最低' })}
          </span>
          <span>
            {max}: {question.scaleMaxLabel || tx({ vi: 'Cao nhất', en: 'Highest', zh: '最高' })}
          </span>
        </div>
        {statements.map((st, idx) => {
          const stat = aggregation.scaleStats?.[st.id] ?? {
            avg: 0,
            count: 0,
            distribution: {},
          };
          const color = palette[idx % palette.length];
          const avgPosPct =
            stat.count > 0 && max > min
              ? Math.max(0, Math.min(100, ((stat.avg - min) / (max - min)) * 100))
              : 0;
          const maxBin = Math.max(
            1,
            ...steps.map((v) => stat.distribution[String(v)] ?? 0),
          );

          // Build smooth SVG density curve path
          const curveW = 300;
          const curveH = compact ? 28 : 42;
          const pts = steps.map((v, si) => {
            const x = steps.length > 1 ? (si / (steps.length - 1)) * curveW : curveW / 2;
            const cnt = stat.distribution[String(v)] ?? 0;
            const y = curveH - (cnt / maxBin) * (curveH - 6) - 2;
            return { x, y };
          });
          let pathD = '';
          if (pts.length > 0 && stat.count > 0) {
            pathD = `M ${pts[0].x} ${curveH} L ${pts[0].x} ${pts[0].y}`;
            for (let i = 0; i < pts.length - 1; i += 1) {
              const midX = (pts[i].x + pts[i + 1].x) / 2;
              pathD += ` C ${midX} ${pts[i].y}, ${midX} ${pts[i + 1].y}, ${pts[i + 1].x} ${pts[i + 1].y}`;
            }
            pathD += ` L ${pts[pts.length - 1].x} ${curveH} Z`;
          }

          return (
            <div
              key={st.id}
              className={`rounded-2xl border p-3.5 space-y-2.5 ${cardSurface}`}
            >
              <div className="flex items-center justify-between gap-3">
                <span
                  className={`font-bold ${textMain} ${
                    compact ? 'text-xs' : 'text-sm sm:text-base'
                  }`}
                >
                  {st.text}
                </span>
                <span
                  className="font-mono font-black px-2.5 py-1 rounded-xl text-white text-xs sm:text-sm shrink-0 shadow-xs"
                  style={{ backgroundColor: color }}
                >
                  {tx({ vi: 'TB', en: 'Avg', zh: '均分' })}: {stat.count > 0 ? stat.avg.toFixed(1) : '—'} / {max}
                </span>
              </div>

              {stat.count > 0 && (
                <svg
                  viewBox={`0 0 ${curveW} ${curveH}`}
                  preserveAspectRatio="none"
                  className="w-full"
                  style={{ height: curveH }}
                >
                  <path d={pathD} fill={color} fillOpacity={0.22} />
                </svg>
              )}

              <div className="relative pt-1">
                <div className={`h-2 rounded-full w-full relative overflow-hidden ${trackBg}`}>
                  {stat.count > 0 && (
                    <div
                      className="h-full rounded-full transition-all duration-700 ease-[cubic-bezier(0.32,0.72,0,1)]"
                      style={{ width: `${avgPosPct}%`, backgroundColor: color }}
                    />
                  )}
                </div>
                <div
                  className="grid gap-1 mt-2"
                  style={{ gridTemplateColumns: `repeat(${steps.length}, minmax(0, 1fr))` }}
                >
                  {steps.map((v) => {
                    const cnt = stat.distribution[String(v)] ?? 0;
                    const intensity = cnt > 0 ? 0.3 + (cnt / maxBin) * 0.7 : 0;
                    return (
                      <div key={v} className="flex flex-col items-center gap-0.5">
                        <div
                          className="w-7 h-7 rounded-full flex items-center justify-center font-mono text-[11px] font-bold border transition-all"
                          style={{
                            backgroundColor: cnt > 0 ? color : isDark ? 'rgba(255,255,255,0.06)' : '#FFFFFF',
                            borderColor: cnt > 0 ? color : isDark ? 'rgba(255,255,255,0.15)' : '#E2E8F0',
                            color: cnt > 0 ? '#FFFFFF' : isDark ? '#CBD5E1' : '#64748B',
                            opacity: cnt > 0 ? intensity : 0.85,
                          }}
                        >
                          {cnt > 0 ? cnt : ''}
                        </div>
                        <span className={`text-[10px] font-mono font-bold ${textSub}`}>{v}</span>
                      </div>
                    );
                  })}
                </div>
              </div>
            </div>
          );
        })}
      </div>
    );
  }

  // 5. RANKING
  if (question.type === 'RANKING') {
    const rankingRows = aggregation.rankingStats ?? [];
    const maxScore = Math.max(1, ...rankingRows.map((r) => r.score));
    return (
      <div className={compact ? 'space-y-2.5' : 'space-y-3.5'}>
        {questionMedia}
        {rankingRows.map((row, idx) => {
          const color = row.color || palette[idx % palette.length];
          const widthPct = row.score > 0 ? Math.max(8, Math.round((row.score / maxScore) * 100)) : 0;
          return (
            <div
              key={row.optionId}
              className={`rounded-2xl border p-3 space-y-1.5 ${cardSurface}`}
            >
              <div className="flex items-center justify-between gap-3">
                <div className="flex items-center gap-2.5 min-w-0">
                  <span
                    className="w-7 h-7 rounded-xl font-mono font-black text-xs text-white flex items-center justify-center shrink-0"
                    style={{ backgroundColor: idx === 0 && row.score > 0 ? '#F59E0B' : color }}
                  >
                    {idx === 0 && row.score > 0 ? (
                      <Trophy className="w-3.5 h-3.5" />
                    ) : (
                      `#${idx + 1}`
                    )}
                  </span>
                  <span
                    className={`font-bold ${textMain} truncate ${
                      compact ? 'text-xs' : 'text-sm sm:text-base'
                    }`}
                  >
                    {row.text}
                  </span>
                </div>
                <span className={`font-mono text-xs font-bold ${textSub} shrink-0`}>
                  <AnimatedInt value={row.score} /> {tx({ vi: 'điểm', en: 'pts', zh: '分' })}
                  {row.avgRank > 0 && (
                    <span className="opacity-75 font-normal">
                      {' '}
                      • {tx({ vi: 'TB', en: 'Avg', zh: '平均' })} #{row.avgRank}
                    </span>
                  )}
                </span>
              </div>
              <div className={`w-full h-3 rounded-full overflow-hidden ${trackBg}`}>
                <div
                  className="h-full rounded-full transition-all duration-700 ease-[cubic-bezier(0.32,0.72,0,1)]"
                  style={{ width: `${widthPct}%`, backgroundColor: color }}
                />
              </div>
            </div>
          );
        })}
      </div>
    );
  }

  // 6. MATRIX 2X2 (2-Axis Academic Scatter & Centroid)
  const matrixStats = aggregation.matrixStats ?? {
    points: [],
    centroid: null,
    quadrants: { tl: 0, tr: 0, bl: 0, br: 0 },
  };
  const qLabels = question.quadrantLabels ?? [
    tx({ vi: 'Góc trên trái', en: 'Top-left', zh: '左上象限' }),
    tx({ vi: 'Góc trên phải', en: 'Top-right', zh: '右上象限' }),
    tx({ vi: 'Góc dưới trái', en: 'Bottom-left', zh: '左下象限' }),
    tx({ vi: 'Góc dưới phải', en: 'Bottom-right', zh: '右下象限' }),
  ];
  const totalPts = Math.max(1, matrixStats.points.length);
  const quadPct = (n: number) =>
    matrixStats.points.length > 0 ? `${Math.round((n / totalPts) * 100)}%` : '0%';

  return (
    <div className="space-y-3">
      {questionMedia}
      <div className="flex flex-col items-center">
        <div className={`text-[11px] font-extrabold mb-1.5 ${textMain}`}>
          ▲ {question.yMaxLabel || tx({ vi: 'Cao', en: 'High', zh: '高' })} (
          {question.yAxisLabel || tx({ vi: 'Trục Y', en: 'Y Axis', zh: 'Y 轴' })})
        </div>

        <div className="w-full max-w-2xl flex items-center gap-2">
          <div
            className={`hidden sm:block text-[10px] font-bold text-right w-20 shrink-0 ${textSub}`}
          >
            {question.xMinLabel || tx({ vi: 'Thấp', en: 'Low', zh: '低' })}
          </div>

          <div
            className={`relative flex-1 aspect-[16/10] sm:aspect-[16/9] rounded-2xl border overflow-hidden ${cardSurface}`}
          >
            {/* Quadrant labels + live % */}
            <div className="absolute inset-0 grid grid-cols-2 grid-rows-2 pointer-events-none">
              <div
                className={`p-2 sm:p-3 border-r border-b flex flex-col justify-between ${
                  isDark ? 'border-white/15' : 'border-slate-300/70'
                }`}
              >
                <span className={`text-[10px] sm:text-xs font-bold ${textSub}`}>
                  {qLabels[0]}
                </span>
                <span className={`font-mono text-xs sm:text-sm font-black ${textMain}`}>
                  {quadPct(matrixStats.quadrants.tl)}
                </span>
              </div>
              <div
                className={`p-2 sm:p-3 border-b flex flex-col justify-between items-end text-right ${
                  isDark ? 'border-white/15' : 'border-slate-300/70'
                }`}
              >
                <span className={`text-[10px] sm:text-xs font-bold ${textSub}`}>
                  {qLabels[1]}
                </span>
                <span className={`font-mono text-xs sm:text-sm font-black ${textMain}`}>
                  {quadPct(matrixStats.quadrants.tr)}
                </span>
              </div>
              <div
                className={`p-2 sm:p-3 border-r flex flex-col justify-end ${
                  isDark ? 'border-white/15' : 'border-slate-300/70'
                }`}
              >
                <span className={`font-mono text-xs sm:text-sm font-black ${textMain}`}>
                  {quadPct(matrixStats.quadrants.bl)}
                </span>
                <span className={`text-[10px] sm:text-xs font-bold ${textSub}`}>
                  {qLabels[2]}
                </span>
              </div>
              <div className="p-2 sm:p-3 flex flex-col justify-end items-end text-right">
                <span className={`font-mono text-xs sm:text-sm font-black ${textMain}`}>
                  {quadPct(matrixStats.quadrants.br)}
                </span>
                <span className={`text-[10px] sm:text-xs font-bold ${textSub}`}>
                  {qLabels[3]}
                </span>
              </div>
            </div>

            {/* Individual voter dots */}
            {matrixStats.points.map((pt, idx) => (
              <div
                key={idx}
                className="absolute -translate-x-1/2 -translate-y-1/2 w-3 h-3 sm:w-3.5 sm:h-3.5 rounded-full transition-all duration-500"
                style={{
                  left: `${pt.x}%`,
                  top: `${100 - pt.y}%`,
                  backgroundColor: palette[idx % palette.length],
                  opacity: 0.85,
                  boxShadow: `0 0 10px ${palette[idx % palette.length]}88`,
                }}
              />
            ))}

            {/* Centroid crosshair */}
            {matrixStats.centroid && (
              <div
                className="absolute -translate-x-1/2 -translate-y-1/2 pointer-events-none transition-all duration-700 ease-[cubic-bezier(0.32,0.72,0,1)] flex flex-col items-center"
                style={{
                  left: `${matrixStats.centroid.x}%`,
                  top: `${100 - matrixStats.centroid.y}%`,
                }}
              >
                <div
                  className="w-7 h-7 rounded-full border-2 border-white flex items-center justify-center shadow-lg"
                  style={{ backgroundColor: activeTheme.accentHex }}
                >
                  <Crosshair className="w-4 h-4 text-white" />
                </div>
                <span className="mt-1 px-2 py-0.5 rounded-full bg-slate-900/90 text-white font-mono text-[10px] font-bold whitespace-nowrap">
                  {tx({ vi: 'TB', en: 'Avg', zh: '均值' })} ({matrixStats.centroid.x}, {matrixStats.centroid.y})
                </span>
              </div>
            )}
          </div>

          <div
            className={`hidden sm:block text-[10px] font-bold w-20 shrink-0 ${textSub}`}
          >
            {question.xMaxLabel || tx({ vi: 'Cao', en: 'High', zh: '高' })}
          </div>
        </div>

        <div className={`text-[11px] font-extrabold mt-1.5 ${textSub}`}>
          ▼ {question.yMinLabel || tx({ vi: 'Thấp', en: 'Low', zh: '低' })} •{' '}
          {question.xAxisLabel || tx({ vi: 'Trục X', en: 'X Axis', zh: 'X 轴' })}:{' '}
          <span className="sm:hidden">
            {question.xMinLabel || tx({ vi: 'Thấp', en: 'Low', zh: '低' })} →{' '}
            {question.xMaxLabel || tx({ vi: 'Cao', en: 'High', zh: '高' })}
          </span>
        </div>
      </div>
    </div>
  );
};
