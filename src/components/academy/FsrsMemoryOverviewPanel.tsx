import React, { useMemo, useState } from 'react';
import { Brain, Flame, RefreshCw, Sliders, Target } from 'lucide-react';
import { useTranslation } from '../../i18n';
import {
  computeRetrievability,
  extractWeakChaptersForRemediation,
  previewFsrsIntervals,
  reviewFsrsCard,
} from '../../utils/fsrsEngine';
import type { FsrsCardState, FsrsRating } from '../../types/academyPro';
import type { ExamAttempt, Question } from '../../types/exam';

interface Props {
  questions: Question[];
  attempts: ExamAttempt[];
}

export const FsrsMemoryOverviewPanel: React.FC<Props> = ({ questions, attempts }) => {
  const { tx } = useTranslation();
  const [desiredRetention, setDesiredRetention] = useState(0.9);
  const [simState, setSimState] = useState<FsrsCardState | undefined>(undefined);
  const [simDay, setSimDay] = useState(0);

  const nowMs = useMemo(() => Date.parse('2027-01-01T00:00:00Z') + simDay * 86_400_000, [simDay]);
  const intervals = useMemo(
    () => previewFsrsIntervals(simState, 'sim_card', nowMs, desiredRetention),
    [simState, nowMs, desiredRetention],
  );

  const handleSimRate = (rating: FsrsRating) => {
    const res = reviewFsrsCard(simState, 'sim_card', rating, nowMs, desiredRetention);
    setSimState(res.nextState);
    setSimDay((d) => d + Math.max(1, res.intervalDays));
  };

  // Aggregate weak chapters across recent submitted exam attempts
  const classWeakChapters = useMemo(() => {
    const submitted = attempts.filter(
      (a) => a.status === 'SUBMITTED' || a.status === 'AUTO_SUBMITTED',
    );
    const map = new Map<string, { weakCount: number; sumAcc: number; totalSeen: number }>();
    for (const att of submitted) {
      const weak = extractWeakChaptersForRemediation(att, questions, 60);
      for (const w of weak) {
        const cur = map.get(w.chapter) ?? { weakCount: 0, sumAcc: 0, totalSeen: 0 };
        cur.weakCount += 1;
        cur.sumAcc += w.accuracyPercent;
        cur.totalSeen += 1;
        map.set(w.chapter, cur);
      }
    }
    return Array.from(map.entries())
      .map(([chapter, s]) => ({
        chapter,
        studentsNeedingRemediation: s.weakCount,
        avgAccuracy: Math.round(s.sumAcc / Math.max(1, s.totalSeen)),
      }))
      .sort((a, b) => b.studentsNeedingRemediation - a.studentsNeedingRemediation);
  }, [attempts, questions]);

  const retentionCurvePoints = useMemo(() => {
    const s = simState?.stability ?? 3.2;
    return [0, 1, 3, 7, 14, 30].map((d) => ({
      day: d,
      pct: Math.round(computeRetrievability(d, s) * 100),
    }));
  }, [simState]);

  return (
    <div className="space-y-4">
      <div className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-4">
        <div className="flex flex-wrap items-start justify-between gap-3">
          <div>
            <div className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-violet-50 text-violet-700 text-[11px] font-bold mb-1.5">
              <Brain className="w-3.5 h-3.5" />
              <span>Anki FSRS-5 DSR Memory Model</span>
            </div>
            <h3 className="text-base font-extrabold text-ink-900">
              {tx({
                vi: '13.2 Ôn tập Ngắt quãng FSRS-5 & Cầu nối Học bù sau thi',
                en: '13.2 FSRS-5 Spaced Repetition & Post-Exam Remediation Bridge',
                zh: '13.2 FSRS-5 间隔重复记忆引擎与考后补弱联动',
              })}
            </h3>
            <p className="text-xs text-ink-600 mt-0.5">
              {tx({
                vi: 'Thay thế SM-2 cũ bằng mô hình bộ nhớ 3 tham số (Difficulty · Stability · Retrievability), giảm 25% số lượt ôn thừa và tự động kết nối từ trang Kết quả thi sang /lms.',
                en: 'Replaces legacy SM-2 with the 3-variable DSR memory model, cutting redundant reviews by ~25% and linking Exam Results directly to targeted LMS remediation.',
                zh: '以三参数 DSR 记忆模型替代旧版 SM-2，减少约 25% 无效复习，并将考试成绩页一键联动至 LMS 补弱复习。',
              })}
            </p>
          </div>
          <button
            type="button"
            onClick={() => {
              setSimState(undefined);
              setSimDay(0);
            }}
            className="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-ink-700 hover:bg-slate-50 inline-flex items-center gap-1.5"
          >
            <RefreshCw className="w-3.5 h-3.5" />
            <span>{tx({ vi: 'Đặt lại mô phỏng', en: 'Reset Simulator', zh: '重置模拟' })}</span>
          </button>
        </div>

        {/* Interactive FSRS-5 Retention Simulator */}
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-4">
          <div className="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
            <div className="flex items-center justify-between">
              <span className="text-xs font-extrabold text-ink-800 inline-flex items-center gap-1.5">
                <Sliders className="w-3.5 h-3.5 text-violet-600" />
                {tx({
                  vi: 'Mục tiêu Ghi nhớ (Desired Retention)',
                  en: 'Target Desired Retention',
                  zh: '目标记忆保留率',
                })}
              </span>
              <span className="text-sm font-black text-violet-700">
                {Math.round(desiredRetention * 100)}%
              </span>
            </div>
            <input
              type="range"
              min={0.8}
              max={0.97}
              step={0.01}
              value={desiredRetention}
              onChange={(e) => setDesiredRetention(Number(e.target.value))}
              className="w-full accent-violet-600"
            />
            <div className="grid grid-cols-3 gap-2 text-center">
              <div className="p-2 rounded-lg bg-white border border-slate-200">
                <div className="text-[10px] font-bold text-ink-500">Difficulty (D)</div>
                <div className="text-sm font-extrabold text-ink-900">
                  {simState ? simState.difficulty.toFixed(2) : '—'}
                </div>
              </div>
              <div className="p-2 rounded-lg bg-white border border-slate-200">
                <div className="text-[10px] font-bold text-ink-500">Stability (S)</div>
                <div className="text-sm font-extrabold text-emerald-700">
                  {simState ? `${simState.stability.toFixed(1)}d` : '—'}
                </div>
              </div>
              <div className="p-2 rounded-lg bg-white border border-slate-200">
                <div className="text-[10px] font-bold text-ink-500">
                  {tx({ vi: 'Lượt ôn', en: 'Reviews', zh: '复习次数' })}
                </div>
                <div className="text-sm font-extrabold text-violet-700">
                  {simState?.reps ?? 0}
                </div>
              </div>
            </div>

            <div className="grid grid-cols-4 gap-2 pt-1">
              {(
                [
                  { r: 1 as FsrsRating, label: { vi: 'Quên', en: 'Again', zh: '忘记' }, cls: 'bg-rose-50 border-rose-200 text-rose-700 hover:bg-rose-100' },
                  { r: 2 as FsrsRating, label: { vi: 'Khó', en: 'Hard', zh: '困难' }, cls: 'bg-amber-50 border-amber-200 text-amber-800 hover:bg-amber-100' },
                  { r: 3 as FsrsRating, label: { vi: 'Tốt', en: 'Good', zh: '良好' }, cls: 'bg-emerald-50 border-emerald-200 text-emerald-700 hover:bg-emerald-100' },
                  { r: 4 as FsrsRating, label: { vi: 'Rất dễ', en: 'Easy', zh: '简单' }, cls: 'bg-sky-50 border-sky-200 text-sky-700 hover:bg-sky-100' },
                ] as const
              ).map((btn) => (
                <button
                  key={btn.r}
                  type="button"
                  onClick={() => handleSimRate(btn.r)}
                  className={`p-2 rounded-xl border text-center transition ${btn.cls}`}
                >
                  <div className="text-xs font-extrabold">{tx(btn.label)}</div>
                  <div className="text-[10px] font-semibold opacity-80">
                    {intervals[btn.r] === 0 ? '10m' : `${intervals[btn.r]}d`}
                  </div>
                </button>
              ))}
            </div>
          </div>

          <div className="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5">
            <div className="text-xs font-extrabold text-ink-800 flex items-center gap-1.5">
              <Flame className="w-3.5 h-3.5 text-amber-600" />
              <span>
                {tx({
                  vi: 'Đường cong Quên lãng (Retrievability R(t))',
                  en: 'Forgetting Curve Projection (Retrievability R(t))',
                  zh: '遗忘曲线预测 (Retrievability R(t))',
                })}
              </span>
            </div>
            <div className="space-y-1.5">
              {retentionCurvePoints.map((pt) => (
                <div key={pt.day} className="flex items-center gap-2 text-[11px]">
                  <span className="w-12 font-mono font-bold text-ink-600">
                    +{pt.day}d
                  </span>
                  <div className="flex-1 h-2.5 rounded-full bg-slate-200 overflow-hidden">
                    <div
                      className={`h-full rounded-full ${
                        pt.pct >= Math.round(desiredRetention * 100)
                          ? 'bg-emerald-500'
                          : pt.pct >= 70
                            ? 'bg-amber-500'
                            : 'bg-rose-500'
                      }`}
                      style={{ width: `${pt.pct}%` }}
                    />
                  </div>
                  <span className="w-10 text-right font-bold text-ink-800">{pt.pct}%</span>
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>

      {/* Live Class Weak Chapters from Exam Attempts */}
      <div className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-3">
        <div className="text-xs font-extrabold text-ink-800 flex items-center gap-1.5">
          <Target className="w-4 h-4 text-rose-600" />
          <span>
            {tx({
              vi: 'Bản đồ Chương cần Ôn bù (tự động tổng hợp từ bài thi đã nộp)',
              en: 'Chapters Requiring Remediation (auto-aggregated from submitted exams)',
              zh: '需补弱章节分布（自动汇总自已提交试卷）',
            })}
          </span>
        </div>

        {classWeakChapters.length === 0 ? (
          <p className="text-xs text-ink-500">
            {tx({
              vi: 'Chưa phát hiện chương nào có sinh viên đạt dưới 60% trong các bài thi hiện tại.',
              en: 'No chapters below 60% accuracy detected across submitted exam attempts yet.',
              zh: '当前已提交试卷中暂无正确率低于 60% 的薄弱章节。',
            })}
          </p>
        ) : (
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            {classWeakChapters.slice(0, 9).map((ch) => (
              <div
                key={ch.chapter}
                className="p-3 rounded-xl bg-rose-50/60 border border-rose-200 space-y-1"
              >
                <div className="text-xs font-extrabold text-ink-900 truncate">{ch.chapter}</div>
                <div className="flex items-center justify-between text-[11px] font-semibold">
                  <span className="text-rose-700">
                    {ch.studentsNeedingRemediation}{' '}
                    {tx({ vi: 'lượt SV cần ôn bù', en: 'attempts need review', zh: '人次需补弱' })}
                  </span>
                  <span className="text-ink-700">
                    {tx({ vi: 'TB đúng', en: 'Avg', zh: '平均' })}: {ch.avgAccuracy}%
                  </span>
                </div>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  );
};
