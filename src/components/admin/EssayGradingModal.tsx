import React, { useState } from 'react';
import { CheckCircle2, Sparkles, X } from 'lucide-react';
import { useTranslation } from '../../i18n';
import type { ExamAttempt, Question } from '../../types/exam';
import { InfoHint } from '../common/InfoHint';

interface EssayGradingModalProps {
  isOpen: boolean;
  examId: string;
  attempt: ExamAttempt | null;
  questions: Question[];
  onClose: () => void;
  onOverrideScore: (
    attemptId: string,
    questionId: string,
    newScore: number,
    note?: string,
  ) => void;
  onEnrichRubricAndRegrade: (
    examId: string,
    questionId: string,
    slotId: string,
    newPhrase: string,
  ) => { updatedCount: number };
}

const HighlightedAnswerText: React.FC<{
  text: string;
  matched: string[];
  blocked: string[];
}> = ({ text, matched, blocked }) => {
  const { tx } = useTranslation();
  if (!text) {
    return (
      <span className="italic text-ink-400">
        {tx({
          vi: 'Sinh viên chưa nhập câu trả lời.',
          en: 'Student has not entered an answer.',
          zh: '学生尚未输入答案。',
        })}
      </span>
    );
  }

  const patterns = [
    ...blocked.map((p) => ({ phrase: p, kind: 'BLOCKED' as const })),
    ...matched.map((p) => ({ phrase: p, kind: 'MATCHED' as const })),
  ].filter((x) => x.phrase.trim().length > 0);

  if (patterns.length === 0) {
    return <span>{text}</span>;
  }

  const escaped = patterns
    .map((p) => p.phrase.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'))
    .join('|');
  const regex = new RegExp(`(${escaped})`, 'gi');
  const parts = text.split(regex);

  return (
    <span>
      {parts.map((part, idx) => {
        const lower = part.toLowerCase();
        const isBlocked = blocked.some((b) => lower === b.toLowerCase());
        const isMatched = matched.some((m) => lower === m.toLowerCase());
        if (isBlocked) {
          return (
            <mark
              key={idx}
              className="bg-rose-100 text-rose-800 px-1 rounded font-semibold"
            >
              {part}
            </mark>
          );
        }
        if (isMatched) {
          return (
            <mark
              key={idx}
              className="bg-emerald-100 text-emerald-800 px-1 rounded font-semibold"
            >
              {part}
            </mark>
          );
        }
        return <React.Fragment key={idx}>{part}</React.Fragment>;
      })}
    </span>
  );
};

export const EssayGradingModal: React.FC<EssayGradingModalProps> = ({
  isOpen,
  examId,
  attempt,
  questions,
  onClose,
  onOverrideScore,
  onEnrichRubricAndRegrade,
}) => {
  const { tx } = useTranslation();
  const [scoreInputs, setScoreInputs] = useState<Record<string, string>>({});
  const [newPhraseMap, setNewPhraseMap] = useState<Record<string, string>>({});
  const [slotSelectMap, setSlotSelectMap] = useState<Record<string, string>>({});
  const [statusBanner, setStatusBanner] = useState('');

  if (!isOpen || !attempt) return null;

  const qMap = new Map(questions.map((q) => [q.id, q]));
  const essaySnaps = attempt.assignedQuestions.filter(
    (s) => qMap.get(s.questionId)?.type === 'ESSAY',
  );

  return (
    <div className="fixed inset-0 z-[90] bg-ink-900/60 flex items-center justify-center p-2.5 sm:p-4 overflow-y-auto">
      <div className="w-full max-w-2xl bg-white rounded-2xl shadow-2xl border border-slate-200 max-h-[90dvh] flex flex-col overflow-hidden">
        <div className="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-200 flex items-center justify-between gap-2 bg-slate-50 shrink-0">
          <div className="min-w-0">
            <h2 className="text-sm sm:text-base font-extrabold text-ink-900 flex items-center gap-1.5 flex-wrap">
              <span className="truncate">
                {tx({
                  vi: `Rà soát Tự luận Rubric — ${attempt.studentName} (${attempt.studentCode})`,
                  en: `Rubric Essay Review — ${attempt.studentName} (${attempt.studentCode})`,
                  zh: `主观题评分标准复核 — ${attempt.studentName} (${attempt.studentCode})`,
                })}
              </span>
              <InfoHint
                title={tx({
                  vi: 'Cách đọc màn hình Rà soát Tự luận',
                  en: 'How to Read Essay Rubric Review',
                  zh: '如何阅读主观题评分复核界面',
                })}
                text={tx({
                  vi: '• Chữ tô màu XANH LÁ: Các cụm từ khóa đúng sinh viên đã viết khớp với đáp án Rubric.\n• Chữ tô màu ĐỎ: Từ đối lập/phủ định sai bản chất hoặc dính từ khóa bẫy AI.\n• Keystroke Telemetry: Thống kê tốc độ gõ phím và "Bước nhảy đột ngột" (dán cả đoạn văn bản dài cùng lúc) để thầy/cô nhận biết nếu sinh viên copy-paste từ ngoài vào.',
                  en: '• GREEN highlights: Key concepts written by the student matching your Rubric.\n• RED highlights: Contradictory/negated keywords or AI-honeypot trap phrases.\n• Keystroke Telemetry: Tracks typing pace and sudden text-paste jumps to help detect copy-pasted essays.',
                  zh: '• 绿色高亮：学生答案中命中评分标准关键词的部分。\n• 红色高亮：语义矛盾/否定关键词或疑似 AI 诱捕词。\n• 键入遥测：记录打字字符数、耗时与“突发粘贴跳跃次数”，辅助识别外部复制粘贴。',
                })}
              />
            </h2>
            <p className="text-xs text-ink-500">
              {tx({
                vi: 'Bôi xanh từ khóa khớp Rubric • Bôi đỏ từ phủ định / đối lập hoặc bẫy AI',
                en: 'Green = Rubric keyword match • Red = contradictory/negative or AI trap phrase',
                zh: '绿色 = 命中评分关键词 • 红色 = 否定/矛盾词或 AI 诱捕词',
              })}
            </p>
          </div>
          <button
            type="button"
            onClick={onClose}
            className="p-1.5 rounded-lg hover:bg-slate-200 text-ink-600 shrink-0"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        <div className="p-4 sm:p-5 overflow-y-auto space-y-4 text-xs pb-[max(1.25rem,env(safe-area-inset-bottom))]">
          {statusBanner && (
            <div className="p-3 rounded-xl bg-support-50 border border-support-200 text-support-800 font-semibold flex items-center gap-2">
              <CheckCircle2 className="w-4 h-4" />
              {statusBanner}
            </div>
          )}

          {essaySnaps.length === 0 ? (
            <p className="text-center text-ink-500 py-8">
              {tx({
                vi: 'Đề thi của sinh viên này không có câu hỏi Tự luận ngắn (ESSAY).',
                en: "This student's exam contains no short essay questions.",
                zh: '该学生的试卷中没有简答题 (ESSAY)。',
              })}
            </p>
          ) : (
            essaySnaps.map((snap, idx) => {
              const q = qMap.get(snap.questionId);
              if (!q) return null;
              const ans = attempt.answers[q.id];
              const rawText =
                typeof ans?.answerPayload === 'string' ? ans.answerPayload : '';
              const draftScore =
                scoreInputs[q.id] ?? String(ans?.earnedPoints ?? 0);
              const selectedSlot =
                slotSelectMap[q.id] ?? q.gradingRubric?.[0]?.id ?? '';

              return (
                <div
                  key={q.id}
                  className="border border-slate-200 rounded-xl p-4 space-y-3 bg-white shadow-soft"
                >
                  <div className="flex items-start justify-between gap-2">
                    <div>
                      <span className="text-[11px] font-bold text-brand-700">
                        {tx({
                          vi: `Câu tự luận #${idx + 1}`,
                          en: `Essay #${idx + 1}`,
                          zh: `简答题 #${idx + 1}`,
                        })}{' '}
                        • {snap.chapterCategory}
                      </span>
                      <p className="text-sm font-bold text-ink-900 mt-0.5">
                        {snap.renderedContent}
                      </p>
                    </div>
                    <span className="font-mono font-extrabold text-sm text-support-700 shrink-0">
                      {ans?.earnedPoints ?? 0}/{snap.maxPoints}
                      {tx({ vi: 'đ', en: ' pts', zh: ' 分' })}
                    </span>
                  </div>

                  {/* Highlighted Student Answer */}
                  <div className="bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm leading-relaxed text-ink-900">
                    <HighlightedAnswerText
                      text={rawText}
                      matched={ans?.matchedHighlights ?? []}
                      blocked={ans?.blockedHighlights ?? []}
                    />
                  </div>

                  {ans?.gradingFeedback && (
                    <p className="text-[11px] font-semibold text-ink-700 bg-brand-50/60 px-3 py-2 rounded-lg">
                      {ans.gradingFeedback}
                    </p>
                  )}

                  {ans?.keystrokeTelemetry && (
                    <div className="text-[11px] font-mono text-ink-500">
                      {tx({
                        vi: `Keystroke Telemetry: ${ans.keystrokeTelemetry.typedChars} ký tự trong ${(ans.keystrokeTelemetry.durationMs / 1000).toFixed(1)}s • Bước nhảy đột ngột: ${ans.keystrokeTelemetry.suddenJumps}`,
                        en: `Keystroke Telemetry: ${ans.keystrokeTelemetry.typedChars} chars in ${(ans.keystrokeTelemetry.durationMs / 1000).toFixed(1)}s • Sudden jumps: ${ans.keystrokeTelemetry.suddenJumps}`,
                        zh: `键入遥测：${(ans.keystrokeTelemetry.durationMs / 1000).toFixed(1)}s 内输入 ${ans.keystrokeTelemetry.typedChars} 字符 • 突发粘贴跳跃：${ans.keystrokeTelemetry.suddenJumps}`,
                      })}
                    </div>
                  )}

                  {/* Quick Override Score */}
                  <div className="flex flex-wrap items-center gap-2 pt-1 border-t border-slate-100">
                    <span className="font-bold text-ink-700 inline-flex items-center gap-1">
                      <span>
                        {tx({
                          vi: 'Ghi đè điểm 1 chạm:',
                          en: 'Quick score override:',
                          zh: '一键手动改分：',
                        })}
                      </span>
                      <InfoHint
                        title={tx({
                          vi: 'Chấm sửa điểm riêng cho bài này',
                          en: 'Override Score for This Answer',
                          zh: '单独修改此题得分',
                        })}
                        text={tx({
                          vi: '• Dùng khi sinh viên viết đúng ý nhưng dùng từ quá lạ, hoặc mắc lỗi trình bày mà thầy/cô muốn cộng/trừ điểm linh hoạt.\n• Chỉ cần gõ số điểm mới vào ô rồi bấm "Lưu điểm Override", tổng điểm hệ 10 của sinh viên sẽ tự tính lại ngay.',
                          en: '• Useful when phrasing differs from keywords or presentation needs manual adjustment.\n• Enter the new score and click "Save Override" — total exam score updates immediately.',
                          zh: '• 适用于学生表述新颖但意思正确，或需要酌情调整书写分时。\n• 输入新分值并点击“保存覆盖分数”，系统将立即重算总成绩。',
                        })}
                      />
                    </span>
                    <input
                      type="number"
                      step="0.25"
                      min={0}
                      max={snap.maxPoints}
                      value={draftScore}
                      onChange={(e) =>
                        setScoreInputs((prev) => ({
                          ...prev,
                          [q.id]: e.target.value,
                        }))
                      }
                      className="w-20 px-2.5 py-1.5 border rounded-lg font-mono font-bold"
                    />
                    <button
                      type="button"
                      onClick={() => {
                        onOverrideScore(attempt.id, q.id, Number(draftScore));
                        setStatusBanner(
                          tx({
                            vi: `Đã cập nhật điểm thủ công cho câu ${idx + 1}.`,
                            en: `Saved manual score override for question ${idx + 1}.`,
                            zh: `已更新第 ${idx + 1} 题人工评分。`,
                          }),
                        );
                      }}
                      className="px-3 py-1.5 rounded-lg bg-ink-900 text-white font-bold shrink-0 whitespace-nowrap"
                    >
                      {tx({ vi: 'Lưu điểm Override', en: 'Save Override', zh: '保存覆盖分数' })}
                    </button>
                  </div>

                  {/* Enrich Rubric & Regrade All Attempts */}
                  {(q.gradingRubric?.length ?? 0) > 0 && (
                    <div className="bg-brand-50/70 border border-brand-200 rounded-lg p-2.5 space-y-2">
                      <span className="font-bold text-brand-900 flex items-center gap-1.5 flex-wrap">
                        <Sparkles className="w-3.5 h-3.5 shrink-0" />
                        <span>
                          {tx({
                            vi: 'Bổ sung cách diễn đạt đúng mới vào Rubric & Chấm lại cả lớp (< 0.5s):',
                            en: 'Add New Accepted Phrasing to Rubric & Regrade Class (< 0.5s):',
                            zh: '补充正确表达至评分标准并秒级重批全班（< 0.5s）：',
                          })}
                        </span>
                        <InfoHint
                          title={tx({
                            vi: 'Dạy máy chấm thêm từ đồng nghĩa cho cả lớp',
                            en: 'Teach Auto-Grader Accepted Synonyms Class-Wide',
                            zh: '为自动批改补充同义正确表达',
                          })}
                          text={tx({
                            vi: '• Ví dụ: Trong đáp án chỉ có "cung tiền giảm", nhưng phát hiện sinh viên viết "tiền tệ thu hẹp" cũng đúng.\n• Thầy/cô chọn đúng Ý chấm bên dưới, gõ "tiền tệ thu hẹp" rồi bấm "+ Thêm & Chấm lại". Hệ thống sẽ cập nhật Rubric và tự động chấm lại TẤT CẢ bài nộp của cả lớp chưa đầy 1 giây!',
                            en: '• Example: If the rubric expects "money supply decreases" but students write "monetary contraction".\n• Select the criterion slot below, type the accepted phrase, and click "+ Add & Regrade". All submissions in this exam regrade in under 1 second!',
                            zh: '• 示例：原标准仅包含“货币供应减少”，但学生答“货币紧缩”也正确。\n• 选择下方对应得分点，输入同义短语并点击“+ 添加并重批”，全班答卷将在 1 秒内自动完成重评！',
                          })}
                        />
                      </span>
                      <div className="flex flex-col sm:flex-row sm:flex-wrap gap-2">
                        <select
                          value={selectedSlot}
                          onChange={(e) =>
                            setSlotSelectMap((prev) => ({
                              ...prev,
                              [q.id]: e.target.value,
                            }))
                          }
                          className="w-full sm:w-auto max-w-full px-2 py-1.5 rounded border bg-white text-[11px] font-semibold"
                        >
                          {q.gradingRubric?.map((sl) => (
                            <option key={sl.id} value={sl.id}>
                              {sl.label}
                            </option>
                          ))}
                        </select>
                        <input
                          value={newPhraseMap[q.id] ?? ''}
                          onChange={(e) =>
                            setNewPhraseMap((prev) => ({
                              ...prev,
                              [q.id]: e.target.value,
                            }))
                          }
                          placeholder={tx({
                            vi: 'Cụm từ mới hợp lý...',
                            en: 'New accepted phrase...',
                            zh: '输入新增正确短语...',
                          })}
                          className="flex-1 min-w-0 px-2.5 py-1.5 rounded border bg-white"
                        />
                        <button
                          type="button"
                          onClick={() => {
                            const res = onEnrichRubricAndRegrade(
                              examId,
                              q.id,
                              selectedSlot,
                              newPhraseMap[q.id] ?? '',
                            );
                            setNewPhraseMap((prev) => ({ ...prev, [q.id]: '' }));
                            setStatusBanner(
                              tx({
                                vi: `✓ Đã thêm cụm từ vào Rubric & chấm lại tự động ${res.updatedCount} bài nộp trong ca!`,
                                en: `✓ Added phrase to Rubric & automatically regraded ${res.updatedCount} submissions!`,
                                zh: `✓ 已将短语加入评分标准并自动重批 ${res.updatedCount} 份答卷！`,
                              }),
                            );
                          }}
                          className="px-3 py-1.5 rounded bg-brand-600 text-white font-bold shrink-0 whitespace-nowrap"
                        >
                          {tx({
                            vi: '+ Thêm & Chấm lại',
                            en: '+ Add & Regrade',
                            zh: '+ 添加并重批',
                          })}
                        </button>
                      </div>
                    </div>
                  )}
                </div>
              );
            })
          )}
        </div>
      </div>
    </div>
  );
};
