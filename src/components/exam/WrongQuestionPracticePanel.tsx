import React, { useMemo, useState } from 'react';
import { BookOpenCheck, CheckCircle2, RotateCcw, XCircle } from 'lucide-react';
import type { AssignedQuestionSnapshot, Question } from '../../types/exam';
import { useTranslation } from '../../i18n';

interface WrongQuestionPracticePanelProps {
  wrongItems: Array<{
    snap: AssignedQuestionSnapshot;
    question: Question;
  }>;
  onClose: () => void;
}

export const WrongQuestionPracticePanel: React.FC<WrongQuestionPracticePanelProps> = ({
  wrongItems,
  onClose,
}) => {
  const { t, tx } = useTranslation();
  const [selectedAnswers, setSelectedAnswers] = useState<
    Record<string, string | string[] | Record<string, boolean>>
  >({});
  const [checkedMap, setCheckedMap] = useState<Record<string, boolean>>({});

  const masteredCount = useMemo(
    () => wrongItems.filter((item) => checkedMap[item.snap.questionId] === true).length,
    [checkedMap, wrongItems],
  );

  const checkQuestion = (q: Question) => {
    const ans = selectedAnswers[q.id];
    let ok = false;
    if (q.type === 'SINGLE_CHOICE') {
      ok = typeof ans === 'string' && Boolean(q.correctOptionIds?.includes(ans));
    } else if (q.type === 'MULTI_CHOICE') {
      const picked = Array.isArray(ans) ? [...ans].sort() : [];
      const expected = [...(q.correctOptionIds ?? [])].sort();
      ok =
        picked.length === expected.length &&
        picked.every((id, idx) => id === expected[idx]);
    } else if (q.type === 'TRUE_FALSE') {
      const map = (ans && !Array.isArray(ans) && typeof ans === 'object'
        ? ans
        : {}) as Record<string, boolean>;
      const items = q.trueFalseItems ?? [];
      ok = items.length > 0 && items.every((tf) => map[tf.id] === tf.answer);
    } else if (q.type === 'FILL_IN_BLANK') {
      const vals = Array.isArray(ans) ? ans : [];
      const slots = q.blankSlots ?? [];
      ok =
        slots.length > 0 &&
        slots.every((slot, idx) => {
          const userRaw = String(vals[idx] ?? '').trim();
          return slot.acceptedAnswers.some((acc) =>
            slot.caseSensitive
              ? acc.trim() === userRaw
              : acc.trim().toLowerCase() === userRaw.toLowerCase(),
          );
        });
    } else if (q.type === 'NUMERICAL') {
      const raw = Number(String(ans ?? '').replace(',', '.'));
      const target = Number(q.numericalFormula ?? NaN);
      const tol = Number(q.tolerance ?? 0.05);
      ok = Number.isFinite(raw) && Number.isFinite(target) && Math.abs(raw - target) <= tol;
    } else {
      // ESSAY: self-check against sample answer
      ok = typeof ans === 'string' && ans.trim().length > 0;
    }

    setCheckedMap((prev) => ({ ...prev, [q.id]: ok }));
  };

  return (
    <div className="rounded-2xl border-2 border-indigo-200 bg-indigo-50/40 p-4 sm:p-5 space-y-4">
      <div className="flex flex-wrap items-center justify-between gap-2">
        <div>
          <h3 className="text-sm font-extrabold text-indigo-950 flex items-center gap-1.5">
            <BookOpenCheck className="w-4 h-4 text-indigo-600" />
            {tx({
              vi: `Luyện lại các câu làm sai (${masteredCount}/${wrongItems.length} đã đúng)`,
              en: `Practice Missed Questions (${masteredCount}/${wrongItems.length} mastered)`,
              zh: `错题重练（已掌握 ${masteredCount}/${wrongItems.length} 题）`,
            })}
          </h3>
          <p className="text-[11px] text-indigo-800/80">
            {tx({
              vi: 'Chế độ tự luyện không tính điểm — làm lại ngay để xem giải thích và ghi nhớ kiến thức.',
              en: 'Ungraded practice mode — retry now to view explanations and reinforce understanding.',
              zh: '不计分自测模式 — 立即重做并查看解析以巩固知识点。',
            })}
          </p>
        </div>
        <div className="flex items-center gap-2">
          <button
            type="button"
            onClick={() => {
              setSelectedAnswers({});
              setCheckedMap({});
            }}
            className="h-8 px-2.5 rounded-lg border border-indigo-200 bg-white text-[11px] font-bold text-indigo-700 hover:bg-indigo-50 inline-flex items-center gap-1"
          >
            <RotateCcw className="w-3.5 h-3.5" />
            {tx({ vi: 'Làm lại hết', en: 'Reset All', zh: '全部重做' })}
          </button>
          <button
            type="button"
            onClick={onClose}
            className="h-8 px-2.5 rounded-lg bg-slate-200 hover:bg-slate-300 text-[11px] font-bold text-ink-800"
          >
            {t('common.close')}
          </button>
        </div>
      </div>

      <div className="space-y-3">
        {wrongItems.map(({ snap, question: q }, idx) => {
          const checked = checkedMap[q.id];
          const val = selectedAnswers[q.id];
          return (
            <div
              key={q.id}
              className="rounded-xl border border-slate-200 bg-white p-3.5 space-y-2.5 text-xs"
            >
              <div className="flex items-center justify-between gap-2">
                <span className="font-bold text-ink-900">
                  {tx({
                    vi: `Câu ôn #${idx + 1}`,
                    en: `Review #${idx + 1}`,
                    zh: `复习题 #${idx + 1}`,
                  })}{' '}
                  • {q.chapterCategory}
                </span>
                {checked === true && (
                  <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[11px]">
                    <CheckCircle2 className="w-3.5 h-3.5" />{' '}
                    {tx({ vi: 'Chính xác!', en: 'Correct!', zh: '回答正确！' })}
                  </span>
                )}
                {checked === false && (
                  <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 font-bold text-[11px]">
                    <XCircle className="w-3.5 h-3.5" />{' '}
                    {tx({
                      vi: 'Chưa đúng, thử lại nhé',
                      en: 'Not quite, try again',
                      zh: '尚未正确，请再试一次',
                    })}
                  </span>
                )}
              </div>

              <p className="text-xs font-semibold text-ink-800 whitespace-pre-wrap">
                {snap.renderedContent || q.content}
              </p>

              {q.imageUrl && (
                <img
                  src={q.imageUrl}
                  alt={tx({ vi: 'Hình minh họa', en: 'Illustration', zh: '题目配图' })}
                  className="max-h-44 rounded border border-slate-200 bg-white object-contain"
                />
              )}

              {q.type === 'SINGLE_CHOICE' && q.options && (
                <div className="space-y-1.5">
                  {q.options.map((opt) => (
                    <label
                      key={opt.id}
                      className={`flex items-start gap-2 p-2 rounded-lg border cursor-pointer transition ${
                        val === opt.id
                          ? 'border-indigo-400 bg-indigo-50/70'
                          : 'border-slate-200 hover:bg-slate-50'
                      }`}
                    >
                      <input
                        type="radio"
                        name={`practice-${q.id}`}
                        checked={val === opt.id}
                        onChange={() =>
                          setSelectedAnswers((prev) => ({ ...prev, [q.id]: opt.id }))
                        }
                        className="mt-0.5"
                      />
                      <span>{opt.text}</span>
                    </label>
                  ))}
                </div>
              )}

              {q.type === 'MULTI_CHOICE' && q.options && (
                <div className="space-y-1.5">
                  {q.options.map((opt) => {
                    const arr = Array.isArray(val) ? val : [];
                    const isPicked = arr.includes(opt.id);
                    return (
                      <label
                        key={opt.id}
                        className={`flex items-start gap-2 p-2 rounded-lg border cursor-pointer transition ${
                          isPicked
                            ? 'border-indigo-400 bg-indigo-50/70'
                            : 'border-slate-200 hover:bg-slate-50'
                        }`}
                      >
                        <input
                          type="checkbox"
                          checked={isPicked}
                          onChange={(e) => {
                            const next = e.target.checked
                              ? [...arr, opt.id]
                              : arr.filter((id) => id !== opt.id);
                            setSelectedAnswers((prev) => ({ ...prev, [q.id]: next }));
                          }}
                          className="mt-0.5"
                        />
                        <span>{opt.text}</span>
                      </label>
                    );
                  })}
                </div>
              )}

              {q.type === 'TRUE_FALSE' && q.trueFalseItems && (
                <div className="space-y-1.5">
                  {q.trueFalseItems.map((tf, tfIdx) => {
                    const map = (val && !Array.isArray(val) && typeof val === 'object'
                      ? val
                      : {}) as Record<string, boolean>;
                    return (
                      <div
                        key={tf.id}
                        className="flex flex-wrap items-center justify-between gap-2 p-2 rounded-lg border border-slate-200"
                      >
                        <span className="flex-1 min-w-[180px]">
                          {String.fromCharCode(97 + tfIdx)}) {tf.statement}
                        </span>
                        <div className="flex items-center gap-2">
                          <button
                            type="button"
                            onClick={() =>
                              setSelectedAnswers((prev) => ({
                                ...prev,
                                [q.id]: { ...map, [tf.id]: true },
                              }))
                            }
                            className={`px-2.5 py-1 rounded text-[11px] font-bold border ${
                              map[tf.id] === true
                                ? 'bg-indigo-600 text-white border-indigo-600'
                                : 'bg-white text-ink-700 border-slate-300'
                            }`}
                          >
                            {tx({ vi: 'Đúng', en: 'True', zh: '正确' })}
                          </button>
                          <button
                            type="button"
                            onClick={() =>
                              setSelectedAnswers((prev) => ({
                                ...prev,
                                [q.id]: { ...map, [tf.id]: false },
                              }))
                            }
                            className={`px-2.5 py-1 rounded text-[11px] font-bold border ${
                              map[tf.id] === false
                                ? 'bg-indigo-600 text-white border-indigo-600'
                                : 'bg-white text-ink-700 border-slate-300'
                            }`}
                          >
                            {tx({ vi: 'Sai', en: 'False', zh: '错误' })}
                          </button>
                        </div>
                      </div>
                    );
                  })}
                </div>
              )}

              {(q.type === 'NUMERICAL' || q.type === 'ESSAY') && (
                <input
                  type="text"
                  value={typeof val === 'string' ? val : ''}
                  onChange={(e) =>
                    setSelectedAnswers((prev) => ({ ...prev, [q.id]: e.target.value }))
                  }
                  placeholder={
                    q.type === 'NUMERICAL'
                      ? tx({ vi: 'Nhập đáp số...', en: 'Enter answer...', zh: '输入数值答案...' })
                      : tx({
                          vi: 'Ghi nhanh ý trả lời để tự đối chiếu đáp án mẫu...',
                          en: 'Jot down your key points to compare with the sample answer...',
                          zh: '简述要点以便对照参考答案...',
                        })
                  }
                  className="w-full h-9 px-3 rounded-lg border border-slate-300 text-xs"
                />
              )}

              {q.type === 'FILL_IN_BLANK' && q.blankSlots && (
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
                  {q.blankSlots.map((slot, bIdx) => {
                    const arr = Array.isArray(val) ? val : [];
                    return (
                      <input
                        key={slot.id}
                        type="text"
                        value={String(arr[bIdx] ?? '')}
                        onChange={(e) => {
                          const next = [...arr];
                          next[bIdx] = e.target.value;
                          setSelectedAnswers((prev) => ({ ...prev, [q.id]: next }));
                        }}
                        placeholder={tx({
                          vi: `Ô trống #${bIdx + 1}`,
                          en: `Blank #${bIdx + 1}`,
                          zh: `空 #${bIdx + 1}`,
                        })}
                        className="h-9 px-3 rounded-lg border border-slate-300 text-xs"
                      />
                    );
                  })}
                </div>
              )}

              <div className="flex items-center justify-between gap-2 pt-1">
                <button
                  type="button"
                  onClick={() => checkQuestion(q)}
                  className="h-8 px-3 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-[11px] font-bold"
                >
                  {tx({ vi: 'Kiểm tra ngay', en: 'Check Answer', zh: '立即检查' })}
                </button>
              </div>

              {checked !== undefined && (q.explanation || q.sampleAnswer) && (
                <div className="rounded-lg bg-emerald-50 border border-emerald-200 p-2.5 text-[11px] text-emerald-950 space-y-1">
                  {q.sampleAnswer && (
                    <p>
                      <span className="font-bold">
                        {tx({ vi: 'Đáp án mẫu:', en: 'Sample answer:', zh: '参考答案：' })}
                      </span>{' '}
                      {q.sampleAnswer}
                    </p>
                  )}
                  {q.explanation && (
                    <p className="whitespace-pre-wrap">
                      <span className="font-bold">
                        {tx({ vi: 'Giải thích:', en: 'Explanation:', zh: '解析：' })}
                      </span>{' '}
                      {q.explanation}
                    </p>
                  )}
                </div>
              )}
            </div>
          );
        })}
      </div>
    </div>
  );
};
