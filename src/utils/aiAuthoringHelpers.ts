import { tx } from '../i18n/i18nService.ts';
import type {
  BloomLevel,
  DifficultyLevel,
  Question,
  QuestionType,
  RubricSlot,
} from '../types/exam.ts';

export function extractJsonFromAiText(rawText: string): unknown {
  const cleaned = rawText
    .replace(/^```(?:json)?\s*/i, '')
    .replace(/\s*```\s*$/i, '')
    .trim();
  try {
    return JSON.parse(cleaned);
  } catch {
    const startObj = cleaned.indexOf('{');
    const startArr = cleaned.indexOf('[');
    const start =
      startArr !== -1 && (startObj === -1 || startArr < startObj)
        ? startArr
        : startObj;
    if (start === -1) {
      throw new Error(
        tx({
          vi: 'Phản hồi AI không chứa JSON hợp lệ.',
          en: 'AI response does not contain valid JSON.',
          zh: 'AI 响应不包含有效的 JSON。',
        }),
      );
    }
    const end = cleaned[start] === '[' ? cleaned.lastIndexOf(']') : cleaned.lastIndexOf('}');
    if (end <= start) {
      throw new Error(
        tx({
          vi: 'JSON từ AI bị cắt ngang.',
          en: 'JSON returned by AI was truncated.',
          zh: 'AI 返回的 JSON 被截断。',
        }),
      );
    }
    return JSON.parse(cleaned.slice(start, end + 1));
  }
}

export function normalizeAiGeneratedQuestions(
  rawList: unknown,
  courseId: string,
  defaultChapter: string,
): Question[] {
  if (!Array.isArray(rawList)) return [];
  const validBlooms = new Set<BloomLevel>(['REMEMBER', 'UNDERSTAND', 'APPLY', 'ANALYZE']);
  const validDiffs = new Set<DifficultyLevel>(['EASY', 'MEDIUM', 'HARD']);
  const validTypes = new Set<QuestionType>([
    'SINGLE_CHOICE',
    'MULTI_CHOICE',
    'TRUE_FALSE',
    'FILL_IN_BLANK',
  ]);

  const out: Question[] = [];
  rawList.forEach((item, idx) => {
    if (!item || typeof item !== 'object') return;
    const rec = item as Record<string, unknown>;
    const content = String(rec.content ?? '').trim();
    if (!content) return;

    const rawType = String(rec.type ?? 'SINGLE_CHOICE').toUpperCase() as QuestionType;
    const type: QuestionType = validTypes.has(rawType) ? rawType : 'SINGLE_CHOICE';
    const rawBloom = String(rec.bloomLevel ?? 'UNDERSTAND').toUpperCase() as BloomLevel;
    const bloomLevel: BloomLevel = validBlooms.has(rawBloom) ? rawBloom : 'UNDERSTAND';
    const rawDiff = String(rec.difficulty ?? 'MEDIUM').toUpperCase() as DifficultyLevel;
    const difficulty: DifficultyLevel = validDiffs.has(rawDiff) ? rawDiff : 'MEDIUM';

    const qId = `q_ai_${Date.now().toString(36)}_${idx}_${Math.random().toString(36).slice(2, 5)}`;

    const q: Question = {
      id: qId,
      courseId,
      chapterCategory: String(rec.chapterCategory ?? defaultChapter).trim() || defaultChapter,
      difficulty,
      type,
      content,
      cloCode: String(rec.cloCode ?? '').trim(),
      bloomLevel,
      explanation: String(rec.explanation ?? '').trim(),
      points: Number(rec.points) > 0 ? Number(rec.points) : 1,
    };

    if (type === 'SINGLE_CHOICE' || type === 'MULTI_CHOICE') {
      const rawOpts = Array.isArray(rec.options) ? rec.options : [];
      const options = rawOpts
        .map((o, oIdx) => {
          const text =
            typeof o === 'string'
              ? o.trim()
              : String((o as Record<string, unknown>)?.text ?? '').trim();
          const id =
            typeof o === 'object' && o !== null && (o as Record<string, unknown>).id
              ? String((o as Record<string, unknown>).id)
              : `opt_${oIdx + 1}`;
          return { id, text };
        })
        .filter((o) => o.text !== '');

      if (options.length < 2) return;
      q.options = options;

      const rawCorrect = Array.isArray(rec.correctOptionIds)
        ? rec.correctOptionIds.map(String)
        : typeof rec.correctIndex === 'number' && options[rec.correctIndex]
          ? [options[rec.correctIndex].id]
          : [options[0].id];
      q.correctOptionIds = rawCorrect.filter((id) => options.some((o) => o.id === id));
      if (q.correctOptionIds.length === 0) q.correctOptionIds = [options[0].id];
    } else if (type === 'TRUE_FALSE') {
      const rawItems = Array.isArray(rec.trueFalseItems) ? rec.trueFalseItems : [];
      const tfItems = rawItems
        .map((tf, tIdx) => {
          const obj = tf as Record<string, unknown>;
          return {
            id: String(obj.id ?? `tf_${tIdx + 1}`),
            statement: String(obj.statement ?? '').trim(),
            answer: Boolean(obj.answer),
          };
        })
        .filter((tf) => tf.statement !== '');
      if (tfItems.length === 0) return;
      q.trueFalseItems = tfItems;
    } else if (type === 'FILL_IN_BLANK') {
      const rawBlanks = Array.isArray(rec.blankSlots) ? rec.blankSlots : [];
      const slots = rawBlanks
        .map((b, bIdx) => {
          const obj = b as Record<string, unknown>;
          const accepted = Array.isArray(obj.acceptedAnswers)
            ? obj.acceptedAnswers.map((s) => String(s).trim()).filter(Boolean)
            : [];
          return {
            id: String(obj.id ?? `blank_${bIdx + 1}`),
            index: bIdx + 1,
            acceptedAnswers: accepted,
          };
        })
        .filter((b) => b.acceptedAnswers.length > 0);
      if (slots.length === 0) return;
      q.blankSlots = slots;
    }

    out.push(q);
  });

  return out;
}

export function normalizeAiRubricSlots(rawSlots: unknown): RubricSlot[] {
  if (!Array.isArray(rawSlots)) return [];
  return rawSlots
    .map((slot, idx) => {
      if (!slot || typeof slot !== 'object') return null;
      const s = slot as Record<string, unknown>;
      const label = String(
        s.label ??
          tx({
            vi: `Ý ${idx + 1}`,
            en: `Point ${idx + 1}`,
            zh: `要点 ${idx + 1}`,
          }),
      ).trim();
      const points = Math.max(0.25, Number(s.points) || 0.5);
      const acceptedPhrases = Array.isArray(s.acceptedPhrases)
        ? s.acceptedPhrases.map((p) => String(p).trim()).filter(Boolean)
        : [];
      const requiredPairs = Array.isArray(s.requiredPairs)
        ? s.requiredPairs
            .filter(Array.isArray)
            .map((pair) => pair.map((t) => String(t).trim()).filter(Boolean))
            .filter((pair) => pair.length > 0)
        : undefined;
      const oppositeTerms = Array.isArray(s.oppositeTerms)
        ? s.oppositeTerms.map((t) => String(t).trim()).filter(Boolean)
        : undefined;

      const out: RubricSlot = {
        id: String(s.id ?? `slot_${idx + 1}`),
        label,
        points,
        acceptedPhrases: acceptedPhrases.length > 0 ? acceptedPhrases : [label.toLowerCase()],
      };
      if (requiredPairs && requiredPairs.length > 0) out.requiredPairs = requiredPairs;
      if (oppositeTerms && oppositeTerms.length > 0) out.oppositeTerms = oppositeTerms;
      return out;
    })
    .filter((x): x is RubricSlot => x !== null);
}
