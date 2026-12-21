import React, { useMemo, useState } from 'react';
import { ChevronLeft, ChevronRight, RotateCw } from 'lucide-react';
import { MathText } from '../common/MathText';
import { useTranslation } from '../../i18n';
import type { LmsFlashcard, LmsFlashcardRating } from '../../types/lms';

interface LmsFlashcardDeckProps {
  cards: LmsFlashcard[];
  initialRatings?: Record<string, LmsFlashcardRating>;
  onRatingsChange: (ratings: Record<string, LmsFlashcardRating>, masteredAll: boolean) => void;
}

export const LmsFlashcardDeck: React.FC<LmsFlashcardDeckProps> = ({
  cards,
  initialRatings = {},
  onRatingsChange,
}) => {
  const { tx } = useTranslation();
  const [ratings, setRatings] = useState<Record<string, LmsFlashcardRating>>(initialRatings);
  const [filterUnmastered, setFilterUnmastered] = useState(false);
  const [index, setIndex] = useState(0);
  const [flipped, setFlipped] = useState(false);
  const [showHint, setShowHint] = useState(false);

  const visibleCards = useMemo(() => {
    if (!filterUnmastered) return cards;
    return cards.filter((c) => ratings[c.id] !== 'MASTERED');
  }, [cards, filterUnmastered, ratings]);

  const masteredCount = useMemo(
    () => cards.filter((c) => ratings[c.id] === 'MASTERED').length,
    [cards, ratings],
  );

  const safeIndex = visibleCards.length > 0 ? Math.min(index, visibleCards.length - 1) : 0;
  const current = visibleCards[safeIndex];

  const handleRate = (rating: LmsFlashcardRating) => {
    if (!current) return;
    const next = { ...ratings, [current.id]: rating };
    setRatings(next);
    const allDone = cards.length > 0 && cards.every((c) => next[c.id] === 'MASTERED');
    onRatingsChange(next, allDone);
    setFlipped(false);
    setShowHint(false);
    if (safeIndex + 1 < visibleCards.length) {
      setIndex(safeIndex + 1);
    } else {
      setIndex(0);
    }
  };

  if (cards.length === 0) {
    return (
      <div className="p-8 rounded-2xl bg-slate-50 border border-dashed border-slate-300 text-center text-xs text-ink-500">
        {tx({ vi: 'Bộ Flashcard này chưa có thẻ nào.', en: 'No flashcards yet.', zh: '暂无闪卡。' })}
      </div>
    );
  }

  return (
    <div className="space-y-4">
      <div className="flex flex-wrap items-center justify-between gap-2 text-xs">
        <div className="font-bold text-ink-700">
          {tx({ vi: 'Đã thuộc:', en: 'Mastered:', zh: '已掌握：' })}{' '}
          <span className="text-emerald-700">
            {masteredCount}/{cards.length}
          </span>
        </div>
        <button
          type="button"
          onClick={() => {
            setFilterUnmastered((v) => !v);
            setIndex(0);
            setFlipped(false);
          }}
          className={`px-3 py-1.5 rounded-full font-bold border transition ${
            filterUnmastered
              ? 'bg-amber-500 text-white border-amber-500'
              : 'bg-white text-ink-700 border-slate-300 hover:bg-slate-50'
          }`}
        >
          {filterUnmastered
            ? tx({ vi: 'Đang lọc: Thẻ chưa thuộc', en: 'Showing: Unmastered Only', zh: '仅看未掌握卡片' })
            : tx({ vi: 'Chỉ ôn thẻ chưa thuộc', en: 'Filter Unmastered', zh: '筛选未掌握' })}
        </button>
      </div>

      <div className="h-2 bg-slate-200 rounded-full overflow-hidden">
        <div
          className="h-full bg-gradient-to-r from-amber-500 to-emerald-500 transition-all duration-300"
          style={{ width: `${Math.round((masteredCount / cards.length) * 100)}%` }}
        />
      </div>

      {!current ? (
        <div className="p-8 rounded-3xl bg-emerald-50 border border-emerald-200 text-center space-y-2">
          <div className="text-lg font-extrabold text-emerald-900">
            {tx({ vi: 'Bạn đã thuộc hết tất cả thẻ! 🎉', en: 'You mastered every card! 🎉', zh: '您已掌握全部闪卡！🎉' })}
          </div>
          <button
            type="button"
            onClick={() => setFilterUnmastered(false)}
            className="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold"
          >
            {tx({ vi: 'Xem lại toàn bộ bộ thẻ', en: 'View All Cards', zh: '查看全部卡片' })}
          </button>
        </div>
      ) : (
        <>
          <div
            role="button"
            tabIndex={0}
            onClick={() => setFlipped((f) => !f)}
            onKeyDown={(e) => {
              if (e.key === ' ' || e.key === 'Enter') {
                e.preventDefault();
                setFlipped((f) => !f);
              }
            }}
            className={`min-h-[260px] sm:min-h-[300px] p-6 sm:p-10 rounded-3xl border-2 cursor-pointer transition-all duration-200 flex flex-col items-center justify-center text-center shadow-md select-none ${
              flipped
                ? 'bg-gradient-to-br from-emerald-50 via-white to-teal-50 border-emerald-300'
                : 'bg-gradient-to-br from-amber-50 via-white to-indigo-50 border-indigo-200'
            }`}
          >
            <div className="text-[11px] font-extrabold uppercase tracking-widest mb-4 px-3 py-1 rounded-full bg-white/80 border border-slate-200 text-ink-500">
              {flipped
                ? tx({ vi: 'Mặt sau — Đáp án', en: 'Back — Answer', zh: '背面 — 答案' })
                : tx({ vi: 'Mặt trước — Câu hỏi / Khái niệm', en: 'Front — Prompt', zh: '正面 — 概念/问题' })}
            </div>
            <div className="text-lg sm:text-2xl font-bold text-ink-900 leading-relaxed whitespace-pre-line max-w-2xl">
              <MathText text={flipped ? current.back : current.front} />
            </div>
            {!flipped && current.hint && (
              <button
                type="button"
                onClick={(e) => {
                  e.stopPropagation();
                  setShowHint((h) => !h);
                }}
                className="mt-4 text-xs font-bold text-amber-700 hover:underline"
              >
                {showHint ? current.hint : tx({ vi: '💡 Hiện gợi ý', en: '💡 Show hint', zh: '💡 显示提示' })}
              </button>
            )}
            <div className="mt-6 text-[11px] font-semibold text-ink-400 inline-flex items-center gap-1.5">
              <RotateCw className="w-3.5 h-3.5" />
              {tx({ vi: 'Bấm vào thẻ (hoặc phím Space) để lật', en: 'Click card (or press Space) to flip', zh: '点击卡片（或按空格键）翻转' })}
            </div>
          </div>

          <div className="flex flex-wrap items-center justify-between gap-3">
            <div className="flex items-center gap-2">
              <button
                type="button"
                onClick={() => {
                  setIndex((i) => (i - 1 + visibleCards.length) % visibleCards.length);
                  setFlipped(false);
                }}
                className="p-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50"
              >
                <ChevronLeft className="w-4 h-4" />
              </button>
              <span className="text-xs font-bold text-ink-600 px-2">
                {safeIndex + 1} / {visibleCards.length}
              </span>
              <button
                type="button"
                onClick={() => {
                  setIndex((i) => (i + 1) % visibleCards.length);
                  setFlipped(false);
                }}
                className="p-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50"
              >
                <ChevronRight className="w-4 h-4" />
              </button>
            </div>

            <div className="flex flex-wrap items-center gap-2">
              <button
                type="button"
                onClick={() => handleRate('AGAIN')}
                className="px-4 py-2 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-800 text-xs font-extrabold"
              >
                {tx({ vi: 'Chưa thuộc', en: 'Again', zh: '未记住' })}
              </button>
              <button
                type="button"
                onClick={() => handleRate('HARD')}
                className="px-4 py-2 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-800 text-xs font-extrabold"
              >
                {tx({ vi: 'Mơ hồ', en: 'Hard', zh: '模糊' })}
              </button>
              <button
                type="button"
                onClick={() => handleRate('MASTERED')}
                className="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold"
              >
                {tx({ vi: '✓ Đã thuộc', en: '✓ Mastered', zh: '✓ 已掌握' })}
              </button>
            </div>
          </div>
        </>
      )}
    </div>
  );
};
