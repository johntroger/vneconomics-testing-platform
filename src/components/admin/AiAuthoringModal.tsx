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
    throw new Error(data.error?.message || `Gemini API lỗi HTTP ${res.status}`);
  }
  const text = data.candidates?.[0]?.content?.parts?.[0]?.text ?? '';
  if (!text) {
    throw new Error('Gemini không trả về nội dung.');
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
  const [apiKey, setApiKey] = useState(
    () => (typeof window !== 'undefined' ? localStorage.getItem(GEMINI_KEY_STORAGE) ?? '' : ''),
  );
  const [tab, setTab] = useState<'QUESTIONS' | 'RUBRIC'>('QUESTIONS');
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const [successMsg, setSuccessMsg] = useState('');

  // Mode 1: Generate Questions from Slide/Text
  const [sourceText, setSourceText] = useState('');
  const [chapter, setChapter] = useState(existingChapters[0] ?? 'Chương 1');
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
      setError('Vui lòng nhập Gemini API Key cá nhân (miễn phí tại Google AI Studio).');
      return;
    }
    if (sourceText.trim().length < 30) {
      setError('Vui lòng dán ít nhất 1 đoạn nội dung bài giảng / giáo trình.');
      return;
    }

    setLoading(true);
    setError('');
    setSuccessMsg('');
    try {
      const prompt = `Bạn là giảng viên đại học chuyên soạn đề thi chuẩn Bloom & CLO bằng tiếng Việt.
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
        throw new Error('AI trả về nhưng không trích xuất được câu hỏi hợp lệ.');
      }
      setGeneratedQuestions(normalized);
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Lỗi gọi Gemini API.');
    } finally {
      setLoading(false);
    }
  };

  const handleImportGenerated = async () => {
    if (generatedQuestions.length === 0) return;
    setLoading(true);
    await onImportQuestions(generatedQuestions);
    setLoading(false);
    setSuccessMsg(`Đã nạp ${generatedQuestions.length} câu hỏi AI vào Ngân hàng!`);
    setGeneratedQuestions([]);
  };

  const handleGenerateRubric = async () => {
    if (!apiKey.trim()) {
      setError('Vui lòng nhập Gemini API Key cá nhân.');
      return;
    }
    if (!sampleAnswer.trim()) {
      setError('Vui lòng nhập đáp án mẫu của giảng viên.');
      return;
    }
    setLoading(true);
    setError('');
    setSuccessMsg('');
    try {
      const prompt = `Bạn là chuyên gia thiết kế Rubric chấm tự luận tiếng Việt tự động.
Từ câu hỏi và đáp án mẫu tổng ${essayPoints} điểm dưới đây, hãy tách thành các ý chấm (RubricSlot) có tổng điểm đúng bằng ${essayPoints}.
Trả về DUY NHẤT một JSON array gồm các object:
- id: "slot_1", "slot_2", ...
- label: tên ngắn gọn của ý chấm
- points: số điểm (tổng các slot = ${essayPoints})
- acceptedPhrases: mảng 3-6 cụm từ khóa/đồng nghĩa tiếng Việt (viết thường) thể hiện đúng ý đó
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
        throw new Error('Không trích xuất được RubricSlot từ phản hồi AI.');
      }
      setGeneratedSlots(slots);
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Lỗi gọi Gemini API.');
    } finally {
      setLoading(false);
    }
  };

  const handleSaveEssayWithRubric = async () => {
    if (generatedSlots.length === 0 || !essayPrompt.trim()) {
      setError('Vui lòng nhập nội dung câu hỏi tự luận trước khi lưu vào Ngân hàng.');
      return;
    }
    const q: Question = {
      id: `q_ai_essay_${Date.now().toString(36)}`,
      courseId,
      chapterCategory: chapter || 'Chương 1',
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
    setSuccessMsg('Đã lưu câu Tự luận kèm Rubric chi tiết vào Ngân hàng!');
    setGeneratedSlots([]);
  };

  return (
    <div className="fixed inset-0 z-[110] bg-ink-900/65 flex items-center justify-center p-3 sm:p-4">
      <div className="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-3xl max-h-[92vh] flex flex-col overflow-hidden">
        <div className="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between gap-2 bg-gradient-to-r from-indigo-50 to-purple-50">
          <h3 className="text-sm sm:text-base font-extrabold text-indigo-950 flex items-center gap-2">
            <Sparkles className="w-5 h-5 text-indigo-600" />
            Trợ Lý AI Soạn Đề &amp; Sinh Rubric (BYOK Gemini Flash)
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
                Gemini API Key cá nhân (lưu cục bộ trên trình duyệt, không gửi qua server)
              </span>
              {apiKey && (
                <button
                  type="button"
                  onClick={() => persistKey('')}
                  className="text-[11px] font-bold text-rose-600 hover:underline inline-flex items-center gap-1"
                >
                  <Trash2 className="w-3 h-3" /> Xóa khóa
                </button>
              )}
            </div>
            <input
              type="password"
              value={apiKey}
              onChange={(e) => persistKey(e.target.value)}
              placeholder="Dán AIzaSy... từ aistudio.google.com"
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
              1. Sinh câu hỏi từ Giáo trình / Slide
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
              2. Tự sinh Rubric Tự luận 1-chạm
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
                  <label className="block font-semibold mb-1">Chương</label>
                  <input
                    value={chapter}
                    onChange={(e) => setChapter(e.target.value)}
                    className="w-full h-8 px-2.5 rounded-lg border border-slate-300"
                  />
                </div>
                <div>
                  <label className="block font-semibold mb-1">Mã CLO</label>
                  <input
                    value={cloCode}
                    onChange={(e) => setCloCode(e.target.value.toUpperCase())}
                    className="w-full h-8 px-2.5 rounded-lg border border-slate-300 font-mono"
                  />
                </div>
                <div>
                  <label className="block font-semibold mb-1">Số câu</label>
                  <select
                    value={questionCount}
                    onChange={(e) => setQuestionCount(Number(e.target.value))}
                    className="w-full h-8 px-2 rounded-lg border border-slate-300 bg-white"
                  >
                    <option value={3}>3 câu</option>
                    <option value={5}>5 câu</option>
                    <option value={8}>8 câu</option>
                    <option value={10}>10 câu</option>
                  </select>
                </div>
                <div>
                  <label className="block font-semibold mb-1">Loại câu</label>
                  <select
                    value={questionType}
                    onChange={(e) =>
                      setQuestionType(e.target.value as typeof questionType)
                    }
                    className="w-full h-8 px-2 rounded-lg border border-slate-300 bg-white"
                  >
                    <option value="SINGLE_CHOICE">Trắc nghiệm 4 chọn 1</option>
                    <option value="TRUE_FALSE">Đúng / Sai</option>
                    <option value="FILL_IN_BLANK">Điền khuyết (___)</option>
                    <option value="MIXED">Hỗn hợp</option>
                  </select>
                </div>
              </div>

              <textarea
                data-tour="ai-modal-source"
                rows={5}
                value={sourceText}
                onChange={(e) => setSourceText(e.target.value)}
                placeholder="Dán nội dung giáo trình, tóm tắt chương hoặc ghi chú slide bài giảng vào đây..."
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
                {loading ? 'AI đang soạn đề...' : 'Sinh câu hỏi với Gemini Flash'}
              </button>

              {generatedQuestions.length > 0 && (
                <div className="space-y-2.5 pt-2 border-t border-slate-200">
                  <div className="flex items-center justify-between">
                    <span className="font-bold text-ink-900">
                      Xem trước {generatedQuestions.length} câu hỏi AI đã sinh:
                    </span>
                    <button
                      type="button"
                      disabled={loading}
                      onClick={() => void handleImportGenerated()}
                      className="h-9 px-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold inline-flex items-center gap-1.5"
                    >
                      <PlusCircle className="w-4 h-4" />
                      Nạp vào Ngân hàng câu hỏi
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
                            Giải thích: {q.explanation}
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
                  <label className="block font-semibold mb-1">Câu hỏi Tự luận ngắn</label>
                  <input
                    value={essayPrompt}
                    onChange={(e) => setEssayPrompt(e.target.value)}
                    placeholder="VD: Phân tích tác động của chính sách tiền tệ thắt chặt đến lạm phát..."
                    className="w-full h-9 px-3 rounded-lg border border-slate-300"
                  />
                </div>
                <div>
                  <label className="block font-semibold mb-1">Tổng điểm</label>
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
                <label className="block font-semibold mb-1">Đáp án mẫu chuẩn của Giảng viên</label>
                <textarea
                  rows={4}
                  value={sampleAnswer}
                  onChange={(e) => setSampleAnswer(e.target.value)}
                  placeholder="Dán đáp án mẫu để AI tự tách các ý chấm, từ đồng nghĩa và từ trái nghĩa..."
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
                {loading ? 'AI đang tách Rubric...' : 'Tự sinh Rubric Tự luận'}
              </button>

              {generatedSlots.length > 0 && (
                <div className="space-y-2 pt-2 border-t border-slate-200">
                  <div className="flex items-center justify-between">
                    <span className="font-bold text-ink-900">
                      Rubric đã tách ({generatedSlots.length} ý chấm):
                    </span>
                    <button
                      type="button"
                      disabled={loading}
                      onClick={() => void handleSaveEssayWithRubric()}
                      className="h-9 px-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold inline-flex items-center gap-1.5"
                    >
                      <PlusCircle className="w-4 h-4" />
                      Lưu thành câu Tự luận mới
                    </button>
                  </div>
                  <div className="space-y-2 max-h-52 overflow-y-auto">
                    {generatedSlots.map((slot) => (
                      <div
                        key={slot.id}
                        className="p-2.5 rounded-xl border border-slate-200 bg-slate-50 space-y-1 text-[11px]"
                      >
                        <div className="font-bold text-ink-900">
                          {slot.label} ({slot.points}đ)
                        </div>
                        <div>
                          <span className="font-semibold">Từ đồng nghĩa:</span>{' '}
                          {slot.acceptedPhrases.join(', ')}
                        </div>
                        {slot.oppositeTerms && slot.oppositeTerms.length > 0 && (
                          <div className="text-rose-700">
                            <span className="font-semibold">Loại trừ nếu viết:</span>{' '}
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
