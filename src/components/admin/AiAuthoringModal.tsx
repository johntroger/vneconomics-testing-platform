import React, { useState } from 'react';
import {
  CheckCircle2,
  KeyRound,
  Loader2,
  PlusCircle,
  Sparkles,
  Trash2,
  Wand2,
  X,
} from 'lucide-react';
import { tx as translateInline, useTranslation } from '../../i18n';
import type { Question, RubricSlot } from '../../types/exam';
import {
  extractJsonFromAiText,
  normalizeAiGeneratedQuestions,
  normalizeAiRubricSlots,
} from '../../utils/aiAuthoringHelpers';
import { ModalTourButton } from '../common/ModalTourButton';
import {
  AI_AUTHORING_MODAL_STEPS,
  MODAL_TOUR_IDS,
} from '../../data/modalGuidedTours';

const GEMINI_KEY_STORAGE = 'vne_byok_gemini_key';

interface AiAuthoringModalProps {
  isOpen: boolean;
  courseId: string;
  existingChapters: string[];
  onClose: () => void;
  onImportQuestions: (questions: Question[]) => Promise<void>;
}

async function callGeminiFlash(apiKey: string, prompt: string): Promise<string> {
  const endpoint = `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=${encodeURIComponent(
    apiKey.trim(),
  )}`;
  const res = await fetch(endpoint, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      contents: [{ role: 'user', parts: [{ text: prompt }] }],
      generationConfig: {
        temperature: 0.35,
        responseMimeType: 'application/json',
      },
    }),
  });
  const data = (await res.json()) as {
    candidates?: Array<{ content?: { parts?: Array<{ text?: string }> } }>;
    error?: { message?: string };
  };
  if (!res.ok) {
    throw new Error(
      data.error?.message ||
        translateInline({
          vi: `Gemini API lỗi HTTP ${res.status}`,
          en: `Gemini API HTTP error ${res.status}`,
          zh: `Gemini API HTTP 错误 ${res.status}`,
        }),
    );
  }
  const text = data.candidates?.[0]?.content?.parts?.[0]?.text ?? '';
  if (!text) {
    throw new Error('Empty Gemini response.');
  }
  return text;
}

export const AiAuthoringModal: React.FC<AiAuthoringModalProps> = ({
  isOpen,
  courseId,
  existingChapters,
  onClose,
  onImportQuestions,
}) => {
  const { tx } = useTranslation();
  const [apiKey, setApiKey] = useState(
    () => (typeof window !== 'undefined' ? localStorage.getItem(GEMINI_KEY_STORAGE) ?? '' : ''),
  );
  const [tab, setTab] = useState<'QUESTIONS' | 'RUBRIC'>('QUESTIONS');
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const [successMsg, setSuccessMsg] = useState('');

  // Mode 1: Generate Questions from Slide/Text
  const [sourceText, setSourceText] = useState('');
  const [chapter, setChapter] = useState(
    existingChapters[0] ?? tx({ vi: 'Chương 1', en: 'Chapter 1', zh: '第1章' }),
  );
  const [cloCode, setCloCode] = useState('CLO1');
  const [questionCount, setQuestionCount] = useState(5);
  const [questionType, setQuestionType] = useState<
    'MIXED' | 'SINGLE_CHOICE' | 'TRUE_FALSE' | 'FILL_IN_BLANK'
  >('SINGLE_CHOICE');
  const [generatedQuestions, setGeneratedQuestions] = useState<Question[]>([]);

  // Mode 2: Generate Vietnamese Essay Rubric
  const [essayPrompt, setEssayPrompt] = useState('');
  const [sampleAnswer, setSampleAnswer] = useState('');
  const [essayPoints, setEssayPoints] = useState(2);
  const [generatedSlots, setGeneratedSlots] = useState<RubricSlot[]>([]);

  if (!isOpen) return null;

  const persistKey = (val: string) => {
    setApiKey(val);
    if (val.trim()) {
      localStorage.setItem(GEMINI_KEY_STORAGE, val.trim());
    } else {
      localStorage.removeItem(GEMINI_KEY_STORAGE);
    }
  };

  const handleGenerateQuestions = async () => {
    if (!apiKey.trim()) {
      setError(
        tx({
          vi: 'Vui lòng nhập Gemini API Key cá nhân (miễn phí tại Google AI Studio).',
          en: 'Please enter your personal Gemini API Key (free from Google AI Studio).',
          zh: '请输入您的个人 Gemini API Key（可在 Google AI Studio 免费获取）。',
        }),
      );
      return;
    }
    if (sourceText.trim().length < 30) {
      setError(
        tx({
          vi: 'Vui lòng dán ít nhất 1 đoạn nội dung bài giảng / giáo trình.',
          en: 'Please paste at least one paragraph of lecture or textbook content.',
          zh: '请至少粘贴一段讲义或教材内容。',
        }),
      );
      return;
    }

    setLoading(true);
    setError('');
    setSuccessMsg('');
    try {
      const prompt = `Bạn là giảng viên đại học chuyên soạn đề thi chuẩn Bloom & CLO. Hãy tạo câu hỏi cùng ngôn ngữ với tài liệu nguồn.
Từ nội dung tài liệu sau đây, hãy sinh đúng ${questionCount} câu hỏi kiểm tra thuộc chủ đề "${chapter}", gắn mã "${cloCode}".
Loại câu hỏi yêu cầu: ${questionType === 'MIXED' ? 'Kết hợp SINGLE_CHOICE, TRUE_FALSE và FILL_IN_BLANK' : questionType}.
Trả về DUY NHẤT một JSON array gồm các object có cấu trúc:
- type: "SINGLE_CHOICE" | "TRUE_FALSE" | "FILL_IN_BLANK"
- difficulty: "EASY" | "MEDIUM" | "HARD"
- bloomLevel: "REMEMBER" | "UNDERSTAND" | "APPLY" | "ANALYZE"
- cloCode: "${cloCode}"
- content: nội dung câu hỏi (nếu là FILL_IN_BLANK thì dùng ___ cho mỗi chỗ trống)
- explanation: lời giải thích ngắn gọn (1-2 câu)
- Với SINGLE_CHOICE: options: [{id:"a", text:"..."}, {id:"b", text:"..."}, {id:"c", text:"..."}, {id:"d", text:"..."}], correctOptionIds: ["a"]
- Với TRUE_FALSE: trueFalseItems: [{id:"tf1", statement:"...", answer:true}, ...]
- Với FILL_IN_BLANK: blankSlots: [{id:"b1", index:1, acceptedAnswers:["đáp án 1", "đồng nghĩa"]}]

Nội dung tài liệu:
"""
${sourceText.slice(0, 12000)}
"""`;

      const raw = await callGeminiFlash(apiKey, prompt);
      const parsed = extractJsonFromAiText(raw);
      const normalized = normalizeAiGeneratedQuestions(parsed, courseId, chapter);
      if (normalized.length === 0) {
        throw new Error(
          tx({
            vi: 'AI trả về nhưng không trích xuất được câu hỏi hợp lệ.',
            en: 'AI responded, but no valid questions could be extracted.',
            zh: 'AI 已响应，但未能解析出有效题目。',
          }),
        );
      }
      setGeneratedQuestions(normalized);
    } catch (err) {
      setError(
        err instanceof Error
          ? err.message
          : tx({
              vi: 'Lỗi gọi Gemini API.',
              en: 'Gemini API request failed.',
              zh: 'Gemini API 调用失败。',
            }),
      );
    } finally {
      setLoading(false);
    }
  };

  const handleImportGenerated = async () => {
    if (generatedQuestions.length === 0) return;
    setLoading(true);
    await onImportQuestions(generatedQuestions);
    setLoading(false);
    setSuccessMsg(
      tx({
        vi: `Đã nạp ${generatedQuestions.length} câu hỏi AI vào Ngân hàng!`,
        en: `Imported ${generatedQuestions.length} AI questions into the Question Bank!`,
        zh: `已将 ${generatedQuestions.length} 道 AI 生成题目导入题库！`,
      }),
    );
    setGeneratedQuestions([]);
  };

  const handleGenerateRubric = async () => {
    if (!apiKey.trim()) {
      setError(
        tx({
          vi: 'Vui lòng nhập Gemini API Key cá nhân.',
          en: 'Please enter your personal Gemini API Key.',
          zh: '请输入您的个人 Gemini API Key。',
        }),
      );
      return;
    }
    if (!sampleAnswer.trim()) {
      setError(
        tx({
          vi: 'Vui lòng nhập đáp án mẫu của giảng viên.',
          en: 'Please enter the instructor model answer.',
          zh: '请输入教师标准参考答案。',
        }),
      );
      return;
    }
    setLoading(true);
    setError('');
    setSuccessMsg('');
    try {
      const prompt = `Bạn là chuyên gia thiết kế Rubric chấm tự luận tự động. Hãy giữ ngôn ngữ đồng nhất với đáp án mẫu.
Từ câu hỏi và đáp án mẫu tổng ${essayPoints} điểm dưới đây, hãy tách thành các ý chấm (RubricSlot) có tổng điểm đúng bằng ${essayPoints}.
Trả về DUY NHẤT một JSON array gồm các object:
- id: "slot_1", "slot_2", ...
- label: tên ngắn gọn của ý chấm
- points: số điểm (tổng các slot = ${essayPoints})
- acceptedPhrases: mảng 3-6 cụm từ khóa/đồng nghĩa (viết thường) thể hiện đúng ý đó
- requiredPairs: mảng các cặp từ khóa bắt buộc cùng xuất hiện, VD: [["cung tiền", "lãi suất"], ["giảm", "thu hẹp"]]
- oppositeTerms: mảng từ trái nghĩa để loại trừ trường hợp sinh viên viết ngược ý, VD: ["tăng", "mở rộng"]

Câu hỏi: ${essayPrompt || '(Tự luận ngắn)'}
Đáp án mẫu:
"""
${sampleAnswer}
"""`;

      const raw = await callGeminiFlash(apiKey, prompt);
      const parsed = extractJsonFromAiText(raw);
      const slots = normalizeAiRubricSlots(parsed);
      if (slots.length === 0) {
        throw new Error(
          tx({
            vi: 'Không trích xuất được RubricSlot từ phản hồi AI.',
            en: 'Could not extract rubric criteria from AI response.',
            zh: '无法从 AI 响应中解析出评分项。',
          }),
        );
      }
      setGeneratedSlots(slots);
    } catch (err) {
      setError(
        err instanceof Error
          ? err.message
          : tx({
              vi: 'Lỗi gọi Gemini API.',
              en: 'Gemini API request failed.',
              zh: 'Gemini API 调用失败。',
            }),
      );
    } finally {
      setLoading(false);
    }
  };

  const handleSaveEssayWithRubric = async () => {
    if (generatedSlots.length === 0 || !essayPrompt.trim()) {
      setError(
        tx({
          vi: 'Vui lòng nhập nội dung câu hỏi tự luận trước khi lưu vào Ngân hàng.',
          en: 'Please enter the essay prompt before saving to the Question Bank.',
          zh: '保存到题库前请先输入简答题题干内容。',
        }),
      );
      return;
    }
    const q: Question = {
      id: `q_ai_essay_${Date.now().toString(36)}`,
      courseId,
      chapterCategory: chapter || tx({ vi: 'Chương 1', en: 'Chapter 1', zh: '第1章' }),
      difficulty: 'MEDIUM',
      type: 'ESSAY',
      content: essayPrompt.trim(),
      sampleAnswer: sampleAnswer.trim(),
      gradingRubric: generatedSlots,
      cloCode,
      bloomLevel: 'ANALYZE',
      points: essayPoints,
    };
    setLoading(true);
    await onImportQuestions([q]);
    setLoading(false);
    setSuccessMsg(
      tx({
        vi: 'Đã lưu câu Tự luận kèm Rubric chi tiết vào Ngân hàng!',
        en: 'Saved essay question with detailed Rubric to the Question Bank!',
        zh: '已将带有详细评分标准的简答题保存至题库！',
      }),
    );
    setGeneratedSlots([]);
  };

  return (
    <div className="fixed inset-0 z-[110] bg-ink-900/65 flex items-center justify-center p-3 sm:p-4">
      <div className="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-3xl max-h-[92vh] flex flex-col overflow-hidden">
        <div className="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between gap-2 bg-gradient-to-r from-indigo-50 to-purple-50">
          <h3 className="text-sm sm:text-base font-extrabold text-indigo-950 flex items-center gap-2">
            <Sparkles className="w-5 h-5 text-indigo-600" />
            {tx({
              vi: 'Trợ Lý AI Soạn Đề & Sinh Rubric (BYOK Gemini Flash)',
              en: 'AI Question & Rubric Assistant (BYOK Gemini Flash)',
              zh: 'AI 出题与评分标准助手 (BYOK Gemini Flash)',
            })}
          </h3>
          <div className="flex items-center gap-1.5 shrink-0">
            <ModalTourButton
              tourId={MODAL_TOUR_IDS.AI_AUTHORING}
              steps={AI_AUTHORING_MODAL_STEPS}
            />
            <button
              type="button"
              onClick={onClose}
              className="w-8 h-8 rounded-lg hover:bg-white/80 flex items-center justify-center text-ink-600"
            >
              <X className="w-4 h-4" />
            </button>
          </div>
        </div>

        <div className="p-4 sm:p-5 overflow-y-auto space-y-4 text-xs">
          {/* BYOK API Key Box */}
          <div data-tour="ai-modal-apikey" className="rounded-xl border border-indigo-200 bg-indigo-50/40 p-3 space-y-2">
            <div className="flex flex-wrap items-center justify-between gap-2">
              <span className="font-bold text-indigo-950 flex items-center gap-1.5">
                <KeyRound className="w-3.5 h-3.5 text-indigo-600" />
                {tx({
                  vi: 'Gemini API Key cá nhân (lưu cục bộ trên trình duyệt, không gửi qua server)',
                  en: 'Personal Gemini API Key (stored locally in browser, never sent to our server)',
                  zh: '个人 Gemini API Key（仅保存在本地浏览器，绝不上传至本平台服务器）',
                })}
              </span>
              {apiKey && (
                <button
                  type="button"
                  onClick={() => persistKey('')}
                  className="text-[11px] font-bold text-rose-600 hover:underline inline-flex items-center gap-1"
                >
                  <Trash2 className="w-3 h-3" /> {tx({ vi: 'Xóa khóa', en: 'Clear Key', zh: '清除密钥' })}
                </button>
              )}
            </div>
            <input
              type="password"
              value={apiKey}
              onChange={(e) => persistKey(e.target.value)}
              placeholder={tx({
                vi: 'Dán AIzaSy... từ aistudio.google.com',
                en: 'Paste AIzaSy... from aistudio.google.com',
                zh: '粘贴来自 aistudio.google.com 的 AIzaSy... 密钥',
              })}
              className="w-full h-9 px-3 rounded-lg border border-indigo-200 bg-white font-mono"
            />
          </div>

          <div data-tour="ai-modal-tabs" className="grid grid-cols-2 gap-1.5 bg-slate-100 p-1 rounded-xl">
            <button
              type="button"
              onClick={() => {
                setTab('QUESTIONS');
                setError('');
                setSuccessMsg('');
              }}
              className={`py-2 rounded-lg font-bold transition ${
                tab === 'QUESTIONS' ? 'bg-white text-indigo-700 shadow-xs' : 'text-ink-600'
              }`}
            >
              {tx({
                vi: '1. Sinh câu hỏi từ Giáo trình / Slide',
                en: '1. Generate Questions from Slides / Text',
                zh: '1. 根据讲义 / 课件生成题目',
              })}
            </button>
            <button
              type="button"
              onClick={() => {
                setTab('RUBRIC');
                setError('');
                setSuccessMsg('');
              }}
              className={`py-2 rounded-lg font-bold transition ${
                tab === 'RUBRIC' ? 'bg-white text-indigo-700 shadow-xs' : 'text-ink-600'
              }`}
            >
              {tx({
                vi: '2. Tự sinh Rubric Tự luận 1-chạm',
                en: '2. Auto-Generate Essay Rubric',
                zh: '2. 一键生成主观题评分标准',
              })}
            </button>
          </div>

          {error && (
            <div className="rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-rose-700 font-semibold">
              {error}
            </div>
          )}
          {successMsg && (
            <div className="rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2 text-emerald-800 font-semibold flex items-center gap-2">
              <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0" />
              {successMsg}
            </div>
          )}

          {tab === 'QUESTIONS' ? (
            <div className="space-y-3">
              <div data-tour="ai-modal-config" className="grid grid-cols-1 sm:grid-cols-4 gap-2">
                <div>
                  <label className="block font-semibold mb-1">
                    {tx({ vi: 'Chương', en: 'Chapter', zh: '章节' })}
                  </label>
                  <input
                    value={chapter}
                    onChange={(e) => setChapter(e.target.value)}
                    className="w-full h-8 px-2.5 rounded-lg border border-slate-300"
                  />
                </div>
                <div>
                  <label className="block font-semibold mb-1">
                    {tx({ vi: 'Mã CLO', en: 'CLO Code', zh: 'CLO 编号' })}
                  </label>
                  <input
                    value={cloCode}
                    onChange={(e) => setCloCode(e.target.value.toUpperCase())}
                    className="w-full h-8 px-2.5 rounded-lg border border-slate-300 font-mono"
                  />
                </div>
                <div>
                  <label className="block font-semibold mb-1">
                    {tx({ vi: 'Số câu', en: 'Count', zh: '题数' })}
                  </label>
                  <select
                    value={questionCount}
                    onChange={(e) => setQuestionCount(Number(e.target.value))}
                    className="w-full h-8 px-2 rounded-lg border border-slate-300 bg-white"
                  >
                    <option value={3}>{tx({ vi: '3 câu', en: '3 questions', zh: '3 题' })}</option>
                    <option value={5}>{tx({ vi: '5 câu', en: '5 questions', zh: '5 题' })}</option>
                    <option value={8}>{tx({ vi: '8 câu', en: '8 questions', zh: '8 题' })}</option>
                    <option value={10}>{tx({ vi: '10 câu', en: '10 questions', zh: '10 题' })}</option>
                  </select>
                </div>
                <div>
                  <label className="block font-semibold mb-1">
                    {tx({ vi: 'Loại câu', en: 'Type', zh: '题型' })}
                  </label>
                  <select
                    value={questionType}
                    onChange={(e) =>
                      setQuestionType(e.target.value as typeof questionType)
                    }
                    className="w-full h-8 px-2 rounded-lg border border-slate-300 bg-white"
                  >
                    <option value="SINGLE_CHOICE">
                      {tx({ vi: 'Trắc nghiệm 4 chọn 1', en: 'Single Choice (4 options)', zh: '单选题（4选1）' })}
                    </option>
                    <option value="TRUE_FALSE">
                      {tx({ vi: 'Đúng / Sai', en: 'True / False', zh: '判断题' })}
                    </option>
                    <option value="FILL_IN_BLANK">
                      {tx({ vi: 'Điền khuyết (___)', en: 'Fill in Blank (___)', zh: '填空题 (___)' })}
                    </option>
                    <option value="MIXED">{tx({ vi: 'Hỗn hợp', en: 'Mixed', zh: '混合题型' })}</option>
                  </select>
                </div>
              </div>

              <textarea
                data-tour="ai-modal-source"
                rows={5}
                value={sourceText}
                onChange={(e) => setSourceText(e.target.value)}
                placeholder={tx({
                  vi: 'Dán nội dung giáo trình, tóm tắt chương hoặc ghi chú slide bài giảng vào đây...',
                  en: 'Paste textbook excerpts, chapter summaries, or lecture slide notes here...',
                  zh: '在此粘贴教材内容、章节摘要或课件讲义笔记...',
                })}
                className="w-full p-3 rounded-xl border border-slate-300"
              />

              <button
                type="button"
                data-tour="ai-modal-generate"
                disabled={loading}
                onClick={() => void handleGenerateQuestions()}
                className="h-10 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold inline-flex items-center gap-2 disabled:opacity-50"
              >
                {loading ? <Loader2 className="w-4 h-4 animate-spin" /> : <Wand2 className="w-4 h-4" />}
                {loading
                  ? tx({ vi: 'AI đang soạn đề...', en: 'AI is generating...', zh: 'AI 正在生成题目...' })
                  : tx({
                      vi: 'Sinh câu hỏi với Gemini Flash',
                      en: 'Generate Questions with Gemini Flash',
                      zh: '使用 Gemini Flash 生成题目',
                    })}
              </button>

              {generatedQuestions.length > 0 && (
                <div className="space-y-2.5 pt-2 border-t border-slate-200">
                  <div className="flex items-center justify-between">
                    <span className="font-bold text-ink-900">
                      {tx({
                        vi: `Xem trước ${generatedQuestions.length} câu hỏi AI đã sinh:`,
                        en: `Preview ${generatedQuestions.length} AI-generated questions:`,
                        zh: `预览 ${generatedQuestions.length} 道 AI 生成题目：`,
                      })}
                    </span>
                    <button
                      type="button"
                      disabled={loading}
                      onClick={() => void handleImportGenerated()}
                      className="h-9 px-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold inline-flex items-center gap-1.5"
                    >
                      <PlusCircle className="w-4 h-4" />
                      {tx({
                        vi: 'Nạp vào Ngân hàng câu hỏi',
                        en: 'Import to Question Bank',
                        zh: '导入题库',
                      })}
                    </button>
                  </div>
                  <div className="space-y-2 max-h-60 overflow-y-auto">
                    {generatedQuestions.map((q, i) => (
                      <div
                        key={q.id}
                        className="p-2.5 rounded-xl border border-slate-200 bg-slate-50 space-y-1"
                      >
                        <div className="font-bold text-ink-900">
                          {i + 1}. [{q.type} • {q.bloomLevel} • {q.cloCode}] {q.content}
                        </div>
                        {q.explanation && (
                          <div className="text-[11px] text-emerald-800">
                            {tx({ vi: 'Giải thích:', en: 'Explanation:', zh: '解析：' })} {q.explanation}
                          </div>
                        )}
                      </div>
                    ))}
                  </div>
                </div>
              )}
            </div>
          ) : (
            <div className="space-y-3">
              <div data-tour="ai-modal-config" className="grid grid-cols-1 sm:grid-cols-4 gap-2">
                <div className="sm:col-span-3">
                  <label className="block font-semibold mb-1">
                    {tx({
                      vi: 'Câu hỏi Tự luận ngắn',
                      en: 'Short Essay Prompt',
                      zh: '简答题题干',
                    })}
                  </label>
                  <input
                    value={essayPrompt}
                    onChange={(e) => setEssayPrompt(e.target.value)}
                    placeholder={tx({
                      vi: 'VD: Phân tích tác động của chính sách tiền tệ thắt chặt đến lạm phát...',
                      en: 'e.g. Analyze the impact of tight monetary policy on inflation...',
                      zh: '例如：分析紧缩性货币政策对通货膨胀的影响...',
                    })}
                    className="w-full h-9 px-3 rounded-lg border border-slate-300"
                  />
                </div>
                <div>
                  <label className="block font-semibold mb-1">
                    {tx({ vi: 'Tổng điểm', en: 'Total Points', zh: '总分' })}
                  </label>
                  <input
                    type="number"
                    min={0.5}
                    max={10}
                    step={0.5}
                    value={essayPoints}
                    onChange={(e) => setEssayPoints(Number(e.target.value) || 2)}
                    className="w-full h-9 px-2.5 rounded-lg border border-slate-300 font-mono"
                  />
                </div>
              </div>

              <div>
                <label className="block font-semibold mb-1">
                  {tx({
                    vi: 'Đáp án mẫu chuẩn của Giảng viên',
                    en: 'Instructor Reference Answer',
                    zh: '教师标准参考答案',
                  })}
                </label>
                <textarea
                  rows={4}
                  value={sampleAnswer}
                  onChange={(e) => setSampleAnswer(e.target.value)}
                  placeholder={tx({
                    vi: 'Dán đáp án mẫu để AI tự tách các ý chấm, từ đồng nghĩa và từ trái nghĩa...',
                    en: 'Paste the model answer so AI splits rubric criteria, synonyms, and opposite traps...',
                    zh: '粘贴参考答案，AI 将自动拆分评分得分点、同义表达和反义干扰词...',
                  })}
                  className="w-full p-3 rounded-xl border border-slate-300"
                />
              </div>

              <button
                type="button"
                data-tour="ai-modal-generate"
                disabled={loading}
                onClick={() => void handleGenerateRubric()}
                className="h-10 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold inline-flex items-center gap-2 disabled:opacity-50"
              >
                {loading ? <Loader2 className="w-4 h-4 animate-spin" /> : <Wand2 className="w-4 h-4" />}
                {loading
                  ? tx({ vi: 'AI đang tách Rubric...', en: 'AI building Rubric...', zh: 'AI 正在拆分评分标准...' })
                  : tx({
                      vi: 'Tự sinh Rubric Tự luận',
                      en: 'Generate Essay Rubric',
                      zh: '生成简答题评分标准',
                    })}
              </button>

              {generatedSlots.length > 0 && (
                <div className="space-y-2 pt-2 border-t border-slate-200">
                  <div className="flex items-center justify-between">
                    <span className="font-bold text-ink-900">
                      {tx({
                        vi: `Rubric đã tách (${generatedSlots.length} ý chấm):`,
                        en: `Extracted Rubric (${generatedSlots.length} criteria):`,
                        zh: `已拆分评分标准（${generatedSlots.length} 项得分点）：`,
                      })}
                    </span>
                    <button
                      type="button"
                      disabled={loading}
                      onClick={() => void handleSaveEssayWithRubric()}
                      className="h-9 px-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold inline-flex items-center gap-1.5"
                    >
                      <PlusCircle className="w-4 h-4" />
                      {tx({
                        vi: 'Lưu thành câu Tự luận mới',
                        en: 'Save as New Essay Question',
                        zh: '保存为新简答题',
                      })}
                    </button>
                  </div>
                  <div className="space-y-2 max-h-52 overflow-y-auto">
                    {generatedSlots.map((slot) => (
                      <div
                        key={slot.id}
                        className="p-2.5 rounded-xl border border-slate-200 bg-slate-50 space-y-1 text-[11px]"
                      >
                        <div className="font-bold text-ink-900">
                          {slot.label} ({slot.points}
                          {tx({ vi: 'đ', en: ' pts', zh: ' 分' })})
                        </div>
                        <div>
                          <span className="font-semibold">
                            {tx({ vi: 'Từ đồng nghĩa:', en: 'Accepted phrases:', zh: '可接受同义表达：' })}
                          </span>{' '}
                          {slot.acceptedPhrases.join(', ')}
                        </div>
                        {slot.oppositeTerms && slot.oppositeTerms.length > 0 && (
                          <div className="text-rose-700">
                            <span className="font-semibold">
                              {tx({ vi: 'Loại trừ nếu viết:', en: 'Exclude if contains:', zh: '包含反义词则排除：' })}
                            </span>{' '}
                            {slot.oppositeTerms.join(', ')}
                          </div>
                        )}
                      </div>
                    ))}
                  </div>
                </div>
              )}
            </div>
          )}
        </div>
      </div>
    </div>
  );
};
