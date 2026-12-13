import React, { useEffect, useState } from 'react';
import { ArrowDown, ArrowUp, CheckCircle2, Crosshair, Lock, Send } from 'lucide-react';
import { POLL_COLORS, type PollQuestion, type PollVotePayload } from '../../types/poll';
import { getPollTheme, type PollThemeConfig } from '../../data/pollThemes';
import { useTranslation } from '../../i18n';

interface PollStudentCardProps {
  question: PollQuestion;
  disabled?: boolean;
  isLocked?: boolean;
  submitted?: boolean;
  submitting?: boolean;
  compact?: boolean;
  error?: string;
  theme?: PollThemeConfig;
  onSubmit: (payload: PollVotePayload) => void | Promise<void>;
}

export const PollStudentCard: React.FC<PollStudentCardProps> = ({
  question,
  disabled = false,
  isLocked = false,
  submitted = false,
  submitting = false,
  compact = false,
  error = '',
  theme,
  onSubmit,
}) => {
  const { t, tx } = useTranslation();
  const activeTheme = theme ?? getPollTheme('nordic-daylight');
  const palette = activeTheme.chartPalette.length ? activeTheme.chartPalette : POLL_COLORS;

  const [selectedIds, setSelectedIds] = useState<string[]>([]);
  const [words, setWords] = useState<string[]>(['', '', '']);
  const [openText, setOpenText] = useState('');
  const [ratings, setRatings] = useState<Record<string, number>>({});
  const [rankedIds, setRankedIds] = useState<string[]>([]);
  const [matrixPoint, setMatrixPoint] = useState<{ x: number; y: number } | null>(null);
  const [localError, setLocalError] = useState('');

  useEffect(() => {
    setSelectedIds([]);
    const wordSlots = Math.max(1, Math.min(5, question.maxWordsPerVoter ?? 3));
    setWords(Array.from({ length: wordSlots }, () => ''));
    setOpenText('');
    setRatings({});
    setRankedIds((question.options ?? []).map((o) => o.id));
    setMatrixPoint(null);
    setLocalError('');
  }, [question.id, question.type, question.maxWordsPerVoter, question.options]);

  const toggleOption = (id: string) => {
    if (disabled || isLocked || submitted) return;
    setLocalError('');
    if (question.allowMultipleSelections) {
      setSelectedIds((prev) =>
        prev.includes(id) ? prev.filter((x) => x !== id) : [...prev, id],
      );
    } else {
      setSelectedIds([id]);
    }
  };

  const moveRankItem = (index: number, delta: -1 | 1) => {
    if (disabled || isLocked || submitted) return;
    const nextIdx = index + delta;
    if (nextIdx < 0 || nextIdx >= rankedIds.length) return;
    setRankedIds((prev) => {
      const copy = [...prev];
      const [item] = copy.splice(index, 1);
      copy.splice(nextIdx, 0, item);
      return copy;
    });
  };

  const handleMatrixClick = (e: React.MouseEvent<HTMLDivElement>) => {
    if (disabled || isLocked || submitted) return;
    const rect = e.currentTarget.getBoundingClientRect();
    const x = Math.max(0, Math.min(100, ((e.clientX - rect.left) / rect.width) * 100));
    const y = Math.max(0, Math.min(100, 100 - ((e.clientY - rect.top) / rect.height) * 100));
    setMatrixPoint({
      x: Math.round(x * 10) / 10,
      y: Math.round(y * 10) / 10,
    });
    setLocalError('');
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (disabled || isLocked || submitted || submitting) return;
    setLocalError('');

    if (question.type === 'MULTIPLE_CHOICE') {
      if (selectedIds.length === 0) {
        setLocalError(
          tx({
            vi: 'Vui lòng chọn ít nhất 1 phương án.',
            en: 'Please select at least 1 option.',
            zh: '请至少选择 1 个选项。',
          }),
        );
        return;
      }
      void onSubmit({ optionIds: selectedIds });
      return;
    }

    if (question.type === 'WORD_CLOUD') {
      const cleaned = words.map((w) => w.trim()).filter(Boolean);
      if (cleaned.length === 0) {
        setLocalError(
          tx({
            vi: 'Hãy nhập ít nhất 1 từ khóa.',
            en: 'Please enter at least 1 keyword.',
            zh: '请至少输入 1 个关键词。',
          }),
        );
        return;
      }
      void onSubmit({ words: cleaned });
      return;
    }

    if (question.type === 'OPEN_ENDED') {
      const text = openText.trim();
      if (!text) {
        setLocalError(
          tx({
            vi: 'Hãy nhập ý kiến của bạn.',
            en: 'Please enter your response.',
            zh: '请输入您的想法或回答。',
          }),
        );
        return;
      }
      void onSubmit({ text });
      return;
    }

    if (question.type === 'SCALES') {
      const stmts = question.scaleStatements ?? [];
      const missing = stmts.some((s) => ratings[s.id] === undefined);
      if (missing) {
        setLocalError(
          tx({
            vi: 'Vui lòng chọn mức đánh giá cho tất cả phát biểu.',
            en: 'Please rate all statements.',
            zh: '请为所有陈述选择评分。',
          }),
        );
        return;
      }
      void onSubmit({ ratings });
      return;
    }

    if (question.type === 'RANKING') {
      if (rankedIds.length === 0) return;
      void onSubmit({ rankedOptionIds: rankedIds });
      return;
    }

    if (question.type === 'MATRIX_2X2') {
      if (!matrixPoint) {
        setLocalError(
          tx({
            vi: 'Vui lòng chạm chọn một điểm trên ma trận 2 trục.',
            en: 'Please tap a point on the 2x2 matrix.',
            zh: '请在二维矩阵上点击选择一个位置。',
          }),
        );
        return;
      }
      void onSubmit({ matrixPoint });
    }
  };

  if (submitted) {
    return (
      <div className="py-8 px-4 text-center space-y-2.5">
        <div className="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto shadow-xs">
          <CheckCircle2 className="w-7 h-7" />
        </div>
        <h3 className={`${compact ? 'text-sm' : 'text-base'} font-extrabold text-ink-900`}>
          {tx({
            vi: 'Đã ghi nhận phản hồi!',
            en: 'Response recorded!',
            zh: '已记录您的反馈！',
          })}
        </h3>
        <p className={`${compact ? 'text-[11px]' : 'text-xs'} text-ink-500`}>
          {tx({
            vi: 'Hãy nhìn lên màn hình chiếu hoặc thả cảm xúc bên dưới trong khi chờ câu tiếp theo.',
            en: 'Watch the screen or send reactions below while waiting for the next slide.',
            zh: '请看大屏幕或发送下方表情，等待下一题。',
          })}
        </p>
      </div>
    );
  }

  const displayError = error || localError;
  const minScale = question.scaleMin ?? 1;
  const maxScale = question.scaleMax ?? 5;
  const scaleSteps: number[] = [];
  for (let v = minScale; v <= maxScale; v += 1) scaleSteps.push(v);
  const qLabels = question.quadrantLabels ?? [
    tx({ vi: 'Góc trên trái', en: 'Top Left', zh: '左上象限' }),
    tx({ vi: 'Góc trên phải', en: 'Top Right', zh: '右上象限' }),
    tx({ vi: 'Góc dưới trái', en: 'Bottom Left', zh: '左下象限' }),
    tx({ vi: 'Góc dưới phải', en: 'Bottom Right', zh: '右下象限' }),
  ];

  return (
    <form onSubmit={handleSubmit} className={compact ? 'space-y-2.5' : 'space-y-4'}>
      <div>
        <h3
          className={`font-extrabold text-ink-900 leading-snug ${
            compact ? 'text-xs' : 'text-base sm:text-lg'
          }`}
        >
          {question.title}
        </h3>
        {question.description && (
          <p className={`text-ink-500 mt-1 ${compact ? 'text-[10px]' : 'text-xs'}`}>
            {question.description}
          </p>
        )}
        {question.imageUrl && (
          <img
            src={question.imageUrl}
            alt={question.title}
            className={`mt-2 rounded-xl border border-slate-200 object-contain w-full bg-slate-50 ${
              compact ? 'max-h-20' : 'max-h-40'
            }`}
          />
        )}
      </div>

      {isLocked && (
        <div className="px-3 py-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-bold flex items-center gap-2">
          <Lock className="w-4 h-4 shrink-0" />
          {tx({
            vi: 'Giảng viên đang tạm khóa bình chọn cho câu này.',
            en: 'Voting is temporarily locked by the instructor.',
            zh: '教师已暂时锁定本题投票。',
          })}
        </div>
      )}

      {question.type === 'MULTIPLE_CHOICE' && (
        <div className="space-y-2">
          {question.allowMultipleSelections && (
            <p className="text-[11px] font-semibold text-indigo-600">
              {tx({
                vi: 'Có thể chọn nhiều đáp án',
                en: 'Multiple selections allowed',
                zh: '可多选',
              })}
            </p>
          )}
          {(question.options ?? []).map((opt, idx) => {
            const active = selectedIds.includes(opt.id);
            const color = opt.color || palette[idx % palette.length];
            return (
              <button
                key={opt.id}
                type="button"
                disabled={disabled || isLocked}
                onClick={() => toggleOption(opt.id)}
                className={`w-full text-left rounded-xl border-2 transition-all active:scale-[0.98] flex items-center gap-2.5 ${
                  compact ? 'px-2.5 py-2 text-xs' : 'px-3.5 py-3 text-sm'
                } ${
                  active
                    ? 'border-indigo-600 bg-indigo-50/90 text-indigo-950 font-bold shadow-xs'
                    : 'border-slate-200 bg-white hover:border-slate-300 text-ink-800 font-semibold'
                }`}
              >
                <span
                  className={`w-4 h-4 shrink-0 flex items-center justify-center border-2 transition-colors ${
                    question.allowMultipleSelections ? 'rounded' : 'rounded-full'
                  }`}
                  style={{
                    borderColor: active ? color : '#CBD5E1',
                    backgroundColor: active ? color : 'transparent',
                  }}
                >
                  {active && <span className="w-1.5 h-1.5 rounded-full bg-white" />}
                </span>
                <span className="flex-1 break-words">{opt.text}</span>
              </button>
            );
          })}
        </div>
      )}

      {question.type === 'WORD_CLOUD' && (
        <div className="space-y-2">
          {words.map((val, idx) => (
            <input
              key={idx}
              type="text"
              maxLength={40}
              disabled={disabled || isLocked}
              value={val}
              onChange={(e) => {
                setLocalError('');
                setWords((prev) => prev.map((w, i) => (i === idx ? e.target.value : w)));
              }}
              placeholder={tx({
                vi: `Từ khóa #${idx + 1}${idx === 0 ? ' (bắt buộc)' : ' (tùy chọn)'}`,
                en: `Keyword #${idx + 1}${idx === 0 ? ' (required)' : ' (optional)'}`,
                zh: `关键词 #${idx + 1}${idx === 0 ? '（必填）' : '（选填）'}`,
              })}
              className={`w-full rounded-xl border border-slate-300 bg-white text-ink-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 ${
                compact ? 'h-8 px-2.5 text-xs' : 'h-11 px-3.5 text-sm'
              }`}
            />
          ))}
        </div>
      )}

      {question.type === 'OPEN_ENDED' && (
        <div className="space-y-1">
          <textarea
            rows={compact ? 3 : 4}
            maxLength={280}
            disabled={disabled || isLocked}
            value={openText}
            onChange={(e) => {
              setLocalError('');
              setOpenText(e.target.value);
            }}
            placeholder={tx({
              vi: 'Nhập suy nghĩ hoặc câu hỏi của bạn...',
              en: 'Enter your thoughts or question...',
              zh: '输入您的想法或提问...',
            })}
            className={`w-full rounded-xl border border-slate-300 bg-white text-ink-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none ${
              compact ? 'p-2.5 text-xs' : 'p-3.5 text-sm'
            }`}
          />
          <div className="text-right text-[10px] font-mono text-ink-400">
            {openText.length}/280
          </div>
        </div>
      )}

      {question.type === 'SCALES' && (
        <div className="space-y-3">
          {(question.scaleStatements ?? []).map((st) => {
            const val = ratings[st.id];
            return (
              <div
                key={st.id}
                className="rounded-xl border border-slate-200 bg-slate-50/70 p-2.5 space-y-2"
              >
                <p className={`font-bold text-ink-800 ${compact ? 'text-[11px]' : 'text-xs sm:text-sm'}`}>
                  {st.text}
                </p>
                <div
                  className="grid gap-1"
                  style={{ gridTemplateColumns: `repeat(${scaleSteps.length}, minmax(0, 1fr))` }}
                >
                  {scaleSteps.map((num) => {
                    const selected = val === num;
                    return (
                      <button
                        key={num}
                        type="button"
                        disabled={disabled || isLocked}
                        onClick={() => {
                          setLocalError('');
                          setRatings((prev) => ({ ...prev, [st.id]: num }));
                        }}
                        className={`rounded-lg font-mono font-bold border transition active:scale-95 ${
                          compact ? 'h-7 text-[11px]' : 'h-10 text-sm'
                        } ${
                          selected
                            ? 'bg-indigo-600 text-white border-indigo-600 shadow-xs'
                            : 'bg-white text-ink-700 border-slate-200 hover:border-indigo-300'
                        }`}
                      >
                        {num}
                      </button>
                    );
                  })}
                </div>
                <div className="flex justify-between text-[10px] text-ink-400">
                  <span>{question.scaleMinLabel || minScale}</span>
                  <span>{question.scaleMaxLabel || maxScale}</span>
                </div>
              </div>
            );
          })}
        </div>
      )}

      {question.type === 'RANKING' && (
        <div className="space-y-2">
          <p className="text-[11px] font-semibold text-ink-500">
            {tx({
              vi: 'Bấm mũi tên để sắp xếp thứ tự ưu tiên từ #1 (cao nhất) xuống dưới:',
              en: 'Use arrows to rank options from #1 (highest) down:',
              zh: '点击箭头从 #1（最高优先级）往下排序：',
            })}
          </p>
          {rankedIds.map((oid, idx) => {
            const opt = (question.options ?? []).find((o) => o.id === oid);
            if (!opt) return null;
            return (
              <div
                key={oid}
                className={`flex items-center justify-between gap-2 rounded-xl border border-slate-200 bg-white ${
                  compact ? 'px-2.5 py-1.5 text-xs' : 'px-3 py-2.5 text-sm'
                }`}
              >
                <div className="flex items-center gap-2 min-w-0">
                  <span className="w-6 h-6 rounded-lg bg-indigo-50 text-indigo-700 font-mono font-black text-xs flex items-center justify-center shrink-0">
                    #{idx + 1}
                  </span>
                  <span className="font-semibold text-ink-800 truncate">{opt.text}</span>
                </div>
                <div className="flex items-center gap-1 shrink-0">
                  <button
                    type="button"
                    disabled={disabled || isLocked || idx === 0}
                    onClick={() => moveRankItem(idx, -1)}
                    className="p-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 disabled:opacity-30"
                    title={tx({ vi: 'Đưa lên', en: 'Move up', zh: '上移' })}
                  >
                    <ArrowUp className="w-3.5 h-3.5" />
                  </button>
                  <button
                    type="button"
                    disabled={disabled || isLocked || idx === rankedIds.length - 1}
                    onClick={() => moveRankItem(idx, 1)}
                    className="p-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 disabled:opacity-30"
                    title={tx({ vi: 'Đưa xuống', en: 'Move down', zh: '下移' })}
                  >
                    <ArrowDown className="w-3.5 h-3.5" />
                  </button>
                </div>
              </div>
            );
          })}
        </div>
      )}

      {question.type === 'MATRIX_2X2' && (
        <div className="space-y-1.5">
          <div className="text-center text-[10px] font-bold text-ink-600">
            ▲ {question.yMaxLabel || tx({ vi: 'Cao', en: 'High', zh: '高' })} (
            {question.yAxisLabel || tx({ vi: 'Trục Y', en: 'Y Axis', zh: 'Y 轴' })})
          </div>
          <div
            onClick={handleMatrixClick}
            role="button"
            tabIndex={0}
            className={`relative w-full rounded-2xl border-2 border-slate-300 bg-slate-50 overflow-hidden cursor-crosshair select-none ${
              compact ? 'aspect-[4/3]' : 'aspect-square'
            }`}
          >
            <div className="absolute inset-0 grid grid-cols-2 grid-rows-2 pointer-events-none">
              <div className="border-r border-b border-slate-300/80 p-1.5 text-[9px] font-semibold text-ink-400">
                {qLabels[0]}
              </div>
              <div className="border-b border-slate-300/80 p-1.5 text-[9px] font-semibold text-ink-400 text-right">
                {qLabels[1]}
              </div>
              <div className="border-r border-slate-300/80 p-1.5 text-[9px] font-semibold text-ink-400 flex items-end">
                {qLabels[2]}
              </div>
              <div className="p-1.5 text-[9px] font-semibold text-ink-400 flex items-end justify-end">
                {qLabels[3]}
              </div>
            </div>

            {matrixPoint && (
              <div
                className="absolute -translate-x-1/2 -translate-y-1/2 pointer-events-none"
                style={{
                  left: `${matrixPoint.x}%`,
                  top: `${100 - matrixPoint.y}%`,
                }}
              >
                <div
                  className="w-7 h-7 rounded-full border-2 border-white shadow-md flex items-center justify-center"
                  style={{ backgroundColor: activeTheme.accentHex }}
                >
                  <Crosshair className="w-4 h-4 text-white" />
                </div>
              </div>
            )}
          </div>
          <div className="flex items-center justify-between text-[10px] font-bold text-ink-500">
            <span>◀ {question.xMinLabel || tx({ vi: 'Thấp', en: 'Low', zh: '低' })}</span>
            <span>
              {matrixPoint
                ? `${tx({ vi: 'Đã chọn:', en: 'Selected:', zh: '已选：' })} (${matrixPoint.x}, ${matrixPoint.y})`
                : tx({
                    vi: 'Chạm lên ô vuông để chọn vị trí',
                    en: 'Tap inside the grid to place a point',
                    zh: '点击方框选择位置',
                  })}
            </span>
            <span>{question.xMaxLabel || tx({ vi: 'Cao', en: 'High', zh: '高' })} ▶</span>
          </div>
        </div>
      )}

      {displayError && (
        <p className="text-xs font-semibold text-rose-600">{displayError}</p>
      )}

      <button
        type="submit"
        disabled={disabled || isLocked || submitting}
        className={`w-full rounded-xl text-white font-bold flex items-center justify-center gap-2 shadow-sm transition active:scale-[0.98] disabled:opacity-50 ${
          compact ? 'h-9 text-xs' : 'h-12 text-sm'
        }`}
        style={{
          backgroundColor: activeTheme.isDark ? '#4F46E5' : activeTheme.accentHex,
        }}
      >
        <Send className={compact ? 'w-3.5 h-3.5' : 'w-4 h-4'} />
        {submitting
          ? tx({ vi: 'Đang gửi...', en: 'Submitting...', zh: '正在提交...' })
          : t('poll.submitVote')}
      </button>
    </form>
  );
};
