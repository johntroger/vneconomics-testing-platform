import React, { useMemo, useState } from 'react';
import {
  CheckCircle2,
  RotateCcw,
  Sparkles,
  Trophy,
  XCircle,
} from 'lucide-react';
import { MathText } from '../common/MathText';
import { useTranslation } from '../../i18n';
import type { LmsPracticeQuestion, LmsProgressPayload } from '../../types/lms';

interface LmsPracticeQuizPlayerProps {
  questions: LmsPracticeQuestion[];
  passPercent?: number;
  initialWrongIds?: string[];
  bestScore?: number | null;
  onFinishAttempt: (result: {
    score: number;
    maxScore: number;
    passed: boolean;
    payload: LmsProgressPayload;
  }) => void;
}

function gradeQuestion(
  q: LmsPracticeQuestion,
  selectedIds: string[],
  tfAnswers: Record<string, boolean>,
  textAnswer: string,
): boolean {
  if (q.type === 'SINGLE_CHOICE' || q.type === 'MULTI_CHOICE') {
    const correct = new Set(q.correctOptionIds || []);
    if (correct.size === 0 || selectedIds.length !== correct.size) return false;
    return selectedIds.every((id) => correct.has(id));
  }
  if (q.type === 'TRUE_FALSE') {
    const items = q.trueFalseItems || [];
    if (items.length === 0) return false;
    return items.every((tf) => tfAnswers[tf.id] === tf.isTrue);
  }
  if (q.type === 'FILL_IN_BLANK') {
    const expected = (q.sampleAnswer || '').trim().toLowerCase();
    const given = textAnswer.trim().toLowerCase();
    return Boolean(expected && given && given === expected);
  }
  return false;
}

export const LmsPracticeQuizPlayer: React.FC<LmsPracticeQuizPlayerProps> = ({
  questions,
  passPercent = 70,
  initialWrongIds = [],
  bestScore,
  onFinishAttempt,
}) => {
  const { tx } = useTranslation();
  const [subsetIds, setSubsetIds] = useState<string[] | null>(null);
  const [index, setIndex] = useState(0);
  const [selectedIds, setSelectedIds] = useState<string[]>([]);
  const [tfAnswers, setTfAnswers] = useState<Record<string, boolean>>({});
  const [textAnswer, setTextAnswer] = useState('');
  const [checked, setChecked] = useState(false);
  const [isCorrect, setIsCorrect] = useState(false);
  const [results, setResults] = useState<Record<string, boolean>>({});
  const [finished, setFinished] = useState(false);

  const activeQuestions = useMemo(() => {
    if (!subsetIds) return questions;
    const set = new Set(subsetIds);
    return questions.filter((q) => set.has(q.id));
  }, [questions, subsetIds]);

  const currentQ = activeQuestions[index];

  const resetForRun = (newSubset: string[] | null) => {
    setSubsetIds(newSubset);
    setIndex(0);
    setSelectedIds([]);
    setTfAnswers({});
    setTextAnswer('');
    setChecked(false);
    setIsCorrect(false);
    setResults({});
    setFinished(false);
  };

  if (questions.length === 0) {
    return (
      <div className="p-8 rounded-2xl bg-slate-50 border border-dashed border-slate-300 text-center text-xs text-ink-500">
        {tx({
          vi: 'Bài Quiz này chưa có câu hỏi nào.',
          en: 'This quiz has no questions yet.',
          zh: '该测验暂无题目。',
        })}
      </div>
    );
  }

  if (finished) {
    const total = activeQuestions.length;
    const correctCount = activeQuestions.filter((q) => results[q.id]).length;
    const pct = total > 0 ? Math.round((correctCount / total) * 100) : 0;
    const passed = pct >= passPercent;
    const wrongIds = activeQuestions.filter((q) => !results[q.id]).map((q) => q.id);

    return (
      <div className="p-6 sm:p-8 rounded-3xl bg-white border border-slate-200 shadow-sm text-center space-y-5">
        <div
          className={`w-16 h-16 rounded-2xl mx-auto flex items-center justify-center ${
            passed ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'
          }`}
        >
          <Trophy className="w-8 h-8" />
        </div>
        <div className="space-y-1">
          <h3 className="text-2xl font-extrabold text-ink-900">
            {passed
              ? tx({ vi: 'Xuất sắc! Bạn đã đạt mục tiêu 🎉', en: 'Great job! Goal Achieved 🎉', zh: '太棒了！已达成目标 🎉' })
              : tx({ vi: 'Cố lên! Hãy ôn lại các câu chưa đúng', en: 'Keep going! Review the missed questions', zh: '再接再厉！复习一下答错的题目' })}
          </h3>
          <p className="text-sm text-ink-600">
            {tx({ vi: 'Kết quả lượt này:', en: 'This attempt:', zh: '本次成绩：' })}{' '}
            <strong className="text-indigo-700">
              {correctCount}/{total} ({pct}%)
            </strong>{' '}
            • {tx({ vi: 'Mức đạt:', en: 'Pass:', zh: '及格线：' })} {passPercent}%
          </p>
        </div>

        <div className="flex flex-wrap items-center justify-center gap-3">
          {wrongIds.length > 0 && (
            <button
              type="button"
              onClick={() => resetForRun(wrongIds)}
              className="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold flex items-center gap-1.5"
            >
              <Sparkles className="w-4 h-4" />
              {tx({
                vi: `Làm lại ${wrongIds.length} câu sai`,
                en: `Retry ${wrongIds.length} Missed`,
                zh: `重做 ${wrongIds.length} 道错题`,
              })}
            </button>
          )}
          <button
            type="button"
            onClick={() => resetForRun(null)}
            className="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold flex items-center gap-1.5"
          >
            <RotateCcw className="w-4 h-4" />
            {tx({ vi: 'Làm lại toàn bộ Quiz', en: 'Retake Full Quiz', zh: '重做全部题目' })}
          </button>
        </div>
      </div>
    );
  }

  const handleCheck = () => {
    if (!currentQ) return;
    const ok = gradeQuestion(currentQ, selectedIds, tfAnswers, textAnswer);
    setIsCorrect(ok);
    setChecked(true);
    setResults((prev) => ({ ...prev, [currentQ.id]: ok }));
  };

  const handleNext = () => {
    if (!currentQ) return;
    const updatedResults = { ...results, [currentQ.id]: isCorrect };
    if (index + 1 >= activeQuestions.length) {
      setFinished(true);
      const maxScore = activeQuestions.length;
      const score = activeQuestions.filter((q) => updatedResults[q.id]).length;
      const pct = maxScore > 0 ? Math.round((score / maxScore) * 100) : 0;
      const wrongQuestionIds = activeQuestions.filter((q) => !updatedResults[q.id]).map((q) => q.id);
      onFinishAttempt({
        score,
        maxScore,
        passed: pct >= passPercent,
        payload: { wrongQuestionIds },
      });
    } else {
      setIndex((i) => i + 1);
      setSelectedIds([]);
      setTfAnswers({});
      setTextAnswer('');
      setChecked(false);
      setIsCorrect(false);
    }
  };

  const progressPct = Math.round(((index + (checked ? 1 : 0)) / activeQuestions.length) * 100);

  return (
    <div className="space-y-4">
      <div className="flex flex-wrap items-center justify-between gap-2 text-xs">
        <div className="font-bold text-ink-700">
          {tx({ vi: 'Câu', en: 'Question', zh: '第' })} {index + 1} / {activeQuestions.length}
          {subsetIds && (
            <span className="ml-2 px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[10px] font-bold">
              {tx({ vi: 'Chế độ ôn câu sai', en: 'Wrong-Answer Retry', zh: '错题重练模式' })}
            </span>
          )}
        </div>
        <div className="flex items-center gap-2">
          {bestScore !== null && bestScore !== undefined && (
            <span className="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold">
              {tx({ vi: 'Kỷ lục:', en: 'Best:', zh: '最高：' })} {bestScore}/{questions.length}
            </span>
          )}
          {!subsetIds && initialWrongIds.length > 0 && (
            <button
              type="button"
              onClick={() => resetForRun(initialWrongIds)}
              className="px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200 font-bold hover:bg-rose-100"
            >
              {tx({ vi: 'Ôn câu sai lần trước', en: 'Retry Missed', zh: '重练上次错题' })} ({initialWrongIds.length})
            </button>
          )}
        </div>
      </div>

      <div className="h-2 bg-slate-200 rounded-full overflow-hidden">
        <div
          className="h-full bg-gradient-to-r from-indigo-600 to-blue-500 transition-all duration-300"
          style={{ width: `${progressPct}%` }}
        />
      </div>

      {currentQ && (
        <div className="p-5 sm:p-6 rounded-3xl bg-white border border-slate-200 shadow-sm space-y-5">
          <div className="text-base sm:text-lg font-bold text-ink-900 leading-relaxed whitespace-pre-line">
            <MathText text={currentQ.content} />
          </div>

          {currentQ.imageUrl && (
            <img
              src={currentQ.imageUrl}
              alt="Question figure"
              className="max-h-64 rounded-2xl border border-slate-200 object-contain"
            />
          )}

          {(currentQ.type === 'SINGLE_CHOICE' || currentQ.type === 'MULTI_CHOICE') && (
            <div className="space-y-2.5">
              {(currentQ.options || []).map((opt, oi) => {
                const isSelected = selectedIds.includes(opt.id);
                const isRightOpt = (currentQ.correctOptionIds || []).includes(opt.id);
                let tone = 'border-slate-200 bg-white hover:border-indigo-400 hover:bg-indigo-50/40';
                if (checked) {
                  if (isRightOpt) tone = 'border-emerald-500 bg-emerald-50 text-emerald-900';
                  else if (isSelected && !isRightOpt) tone = 'border-rose-500 bg-rose-50 text-rose-900';
                  else tone = 'border-slate-200 bg-slate-50 opacity-70';
                } else if (isSelected) {
                  tone = 'border-indigo-600 bg-indigo-50 ring-2 ring-indigo-200';
                }
                return (
                  <button
                    key={opt.id}
                    type="button"
                    disabled={checked}
                    onClick={() => {
                      if (currentQ.type === 'SINGLE_CHOICE') {
                        setSelectedIds([opt.id]);
                      } else {
                        setSelectedIds((prev) =>
                          prev.includes(opt.id) ? prev.filter((x) => x !== opt.id) : [...prev, opt.id],
                        );
                      }
                    }}
                    className={`w-full text-left px-4 py-3 rounded-2xl border-2 transition flex items-start gap-3 text-sm font-medium ${tone}`}
                  >
                    <span className="w-6 h-6 rounded-lg bg-slate-100 text-ink-700 font-extrabold text-xs flex items-center justify-center shrink-0 mt-0.5">
                      {String.fromCharCode(65 + oi)}
                    </span>
                    <span className="flex-1">
                      <MathText text={opt.text} />
                    </span>
                  </button>
                );
              })}
            </div>
          )}

          {currentQ.type === 'TRUE_FALSE' && (
            <div className="space-y-2.5">
              {(currentQ.trueFalseItems || []).map((tf) => (
                <div
                  key={tf.id}
                  className="p-3 rounded-2xl border border-slate-200 flex flex-wrap items-center justify-between gap-2 text-sm"
                >
                  <div className="flex-1 min-w-[200px]">
                    <MathText text={tf.statement} />
                  </div>
                  <div className="flex gap-1.5">
                    {[true, false].map((val) => {
                      const active = tfAnswers[tf.id] === val;
                      return (
                        <button
                          key={String(val)}
                          type="button"
                          disabled={checked}
                          onClick={() => setTfAnswers((prev) => ({ ...prev, [tf.id]: val }))}
                          className={`px-3 py-1.5 rounded-xl text-xs font-bold border ${
                            active
                              ? 'bg-indigo-600 text-white border-indigo-600'
                              : 'bg-white text-ink-700 border-slate-300'
                          }`}
                        >
                          {val
                            ? tx({ vi: 'Đúng', en: 'True', zh: '正确' })
                            : tx({ vi: 'Sai', en: 'False', zh: '错误' })}
                        </button>
                      );
                    })}
                  </div>
                </div>
              ))}
            </div>
          )}

          {currentQ.type === 'FILL_IN_BLANK' && (
            <input
              type="text"
              disabled={checked}
              value={textAnswer}
              onChange={(e) => setTextAnswer(e.target.value)}
              placeholder={tx({ vi: 'Nhập đáp án của bạn...', en: 'Type your answer...', zh: '请输入答案...' })}
              className="w-full px-4 py-3 rounded-2xl border-2 border-slate-300 text-sm focus:outline-none focus:border-indigo-600"
            />
          )}

          {checked && (
            <div
              className={`p-4 rounded-2xl border flex items-start gap-3 ${
                isCorrect
                  ? 'bg-emerald-50 border-emerald-200 text-emerald-900'
                  : 'bg-rose-50 border-rose-200 text-rose-900'
              }`}
            >
              {isCorrect ? (
                <CheckCircle2 className="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" />
              ) : (
                <XCircle className="w-5 h-5 text-rose-600 shrink-0 mt-0.5" />
              )}
              <div className="text-xs space-y-1">
                <div className="font-extrabold text-sm">
                  {isCorrect
                    ? tx({ vi: 'Chính xác!', en: 'Correct!', zh: '回答正确！' })
                    : tx({ vi: 'Chưa chính xác', en: 'Not quite right', zh: '回答不正确' })}
                </div>
                {currentQ.type === 'FILL_IN_BLANK' && !isCorrect && currentQ.sampleAnswer && (
                  <div className="font-semibold">
                    {tx({ vi: 'Đáp án đúng:', en: 'Correct answer:', zh: '正确答案：' })} {currentQ.sampleAnswer}
                  </div>
                )}
                {currentQ.explanation && (
                  <div className="leading-relaxed">
                    <MathText text={currentQ.explanation} />
                  </div>
                )}
              </div>
            </div>
          )}

          <div className="flex justify-end">
            {!checked ? (
              <button
                type="button"
                onClick={handleCheck}
                className="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-extrabold shadow-sm"
              >
                {tx({ vi: 'Kiểm tra đáp án', en: 'Check Answer', zh: '检查答案' })}
              </button>
            ) : (
              <button
                type="button"
                onClick={handleNext}
                className="px-6 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-extrabold shadow-sm"
              >
                {index + 1 >= activeQuestions.length
                  ? tx({ vi: 'Xem kết quả tổng kết', en: 'View Summary', zh: '查看总结' })
                  : tx({ vi: 'Câu tiếp theo →', en: 'Next Question →', zh: '下一题 →' })}
              </button>
            )}
          </div>
        </div>
      )}
    </div>
  );
};
