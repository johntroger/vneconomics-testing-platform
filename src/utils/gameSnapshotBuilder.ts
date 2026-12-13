import type { Exam, Question } from '../types/exam.ts';
import { tx } from '../i18n/i18nService.ts';
import type { GameQuestionSnapshot } from '../types/game.ts';
import {
  evaluateFormula,
  generateSeedVarsForQuestion,
  interpolateText,
} from './dynamicQuestionEngine.ts';

export interface BuildGameSnapshotOptions {
  flattenTrueFalse: boolean;
  defaultTimeSec: number;
  doubleFinalQuestion: boolean;
  shuffleQuestions?: boolean;
  maxQuestions?: number;
  seedKey?: string;
}

export function getRecommendedTimeSec(type: Question['type'], tfCount = 1, fallback = 20): number {
  if (type === 'TRUE_FALSE') {
    return tfCount <= 1 ? 15 : Math.min(45, tfCount * 10);
  }
  if (type === 'MULTI_CHOICE') return Math.max(fallback, 25);
  if (type === 'FILL_IN_BLANK') return Math.max(fallback, 25);
  if (type === 'NUMERICAL') return Math.max(fallback, 35);
  if (type === 'ESSAY') return Math.max(fallback, 30);
  return fallback;
}

function deterministicShuffle<T>(arr: T[]): T[] {
  const copy = [...arr];
  for (let i = copy.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [copy[i], copy[j]] = [copy[j], copy[i]];
  }
  return copy;
}

export function selectQuestionsForExam(
  exam: Exam,
  courseQuestions: Question[],
): Question[] {
  if (courseQuestions.length === 0) return [];
  const byId = new Map(courseQuestions.map((q) => [q.id, q]));
  const picked: Question[] = [];
  const usedIds = new Set<string>();

  for (const pid of exam.pinnedQuestionIds ?? []) {
    const q = byId.get(pid);
    if (q && !usedIds.has(q.id)) {
      picked.push(q);
      usedIds.add(q.id);
    }
  }

  for (const rule of exam.chapterMatrix ?? []) {
    const totalNeeded = Math.max(
      0,
      rule.questionCount ||
        (rule.easyCount ?? 0) + (rule.mediumCount ?? 0) + (rule.hardCount ?? 0),
    );
    if (totalNeeded <= 0) continue;
    const pool = courseQuestions.filter(
      (q) => q.chapterCategory === rule.chapterCategory && !usedIds.has(q.id),
    );
    const hasDiffSplit =
      (rule.easyCount ?? 0) + (rule.mediumCount ?? 0) + (rule.hardCount ?? 0) > 0;

    if (hasDiffSplit) {
      const diffs: Array<{ level: Question['difficulty']; cnt: number }> = [
        { level: 'EASY', cnt: rule.easyCount ?? 0 },
        { level: 'MEDIUM', cnt: rule.mediumCount ?? 0 },
        { level: 'HARD', cnt: rule.hardCount ?? 0 },
      ];
      for (const d of diffs) {
        if (d.cnt <= 0) continue;
        const sub = deterministicShuffle(pool.filter((q) => q.difficulty === d.level && !usedIds.has(q.id)));
        for (const q of sub.slice(0, d.cnt)) {
          picked.push(q);
          usedIds.add(q.id);
        }
      }
    } else {
      for (const q of deterministicShuffle(pool).slice(0, totalNeeded)) {
        picked.push(q);
        usedIds.add(q.id);
      }
    }
  }

  return picked.length > 0 ? picked : courseQuestions;
}

export function buildGameQuestionsSnapshot(
  questions: Question[],
  opts: BuildGameSnapshotOptions,
): GameQuestionSnapshot[] {
  const seedKey = opts.seedKey ?? `game_${Date.now()}`;
  let result: GameQuestionSnapshot[] = [];

  for (const q of questions) {
    if (
      q.type !== 'SINGLE_CHOICE' &&
      q.type !== 'MULTI_CHOICE' &&
      q.type !== 'TRUE_FALSE' &&
      q.type !== 'NUMERICAL' &&
      q.type !== 'FILL_IN_BLANK' &&
      q.type !== 'ESSAY'
    ) {
      continue;
    }

    const vars = generateSeedVarsForQuestion(q, 'LIVE_GAME_ROOM', seedKey);
    const renderedContent = interpolateText(q.content, vars);

    if (q.type === 'NUMERICAL') {
      const formula = q.numericalFormula?.trim() || '0';
      const expectedValue = Math.round(evaluateFormula(formula, vars) * 10000) / 10000;
      result.push({
        id: q.id,
        sourceQuestionId: q.id,
        type: 'NUMERICAL',
        content: renderedContent,
        timeLimitSec: getRecommendedTimeSec('NUMERICAL', 1, opts.defaultTimeSec),
        numericalUnit: q.numericalUnit ?? '',
        expectedValue,
        tolerance: q.tolerance ?? 0.01,
        explanation: q.sampleAnswer ? interpolateText(q.sampleAnswer, vars) : undefined,
      });
      continue;
    }

    if (q.type === 'FILL_IN_BLANK') {
      const slots = (q.blankSlots ?? []).map((s) => ({
        ...s,
        acceptedAnswers: (s.acceptedAnswers ?? [])
          .map((a) => interpolateText(a, vars).trim())
          .filter(Boolean),
      }));
      const flatAccepted =
        slots.length === 1
          ? slots[0].acceptedAnswers
          : slots.length > 1
            ? [slots.map((s) => s.acceptedAnswers[0] ?? '').join(', ')]
            : q.sampleAnswer
              ? q.sampleAnswer
                  .split(/[|;/]+/)
                  .map((s) => interpolateText(s, vars).trim())
                  .filter(Boolean)
              : [];
      if (slots.length === 0 && flatAccepted.length === 0) continue;

      result.push({
        id: q.id,
        sourceQuestionId: q.id,
        type: 'FILL_IN_BLANK',
        content: renderedContent,
        timeLimitSec: getRecommendedTimeSec('FILL_IN_BLANK', 1, opts.defaultTimeSec),
        blankSlots: slots.length > 0 ? slots : undefined,
        acceptedAnswers: flatAccepted,
        sampleAnswer: flatAccepted[0] ?? (q.sampleAnswer ? interpolateText(q.sampleAnswer, vars) : ''),
      });
      continue;
    }

    if (q.type === 'ESSAY') {
      const rubric = q.gradingRubric ?? [];
      const renderedSample = q.sampleAnswer ? interpolateText(q.sampleAnswer, vars).trim() : '';
      if (rubric.length === 0 && !renderedSample) continue;
      result.push({
        id: q.id,
        sourceQuestionId: q.id,
        type: 'ESSAY',
        content: renderedContent,
        timeLimitSec: Math.max(opts.defaultTimeSec, 30),
        gradingRubric: rubric.length > 0 ? rubric : undefined,
        acceptedAnswers:
          rubric.length === 0 && renderedSample
            ? renderedSample
                .split(/[|;/]+/)
                .map((s) => s.trim())
                .filter(Boolean)
            : undefined,
        sampleAnswer: renderedSample,
      });
      continue;
    }

    if (q.type === 'TRUE_FALSE') {
      const items = q.trueFalseItems ?? [];
      if (items.length === 0) continue;

      if (opts.flattenTrueFalse && items.length > 1) {
        items.forEach((item, idx) => {
          const stmt = interpolateText(item.statement, vars);
          result.push({
            id: `${q.id}_tf_${idx + 1}`,
            sourceQuestionId: q.id,
            type: 'TRUE_FALSE',
            content: `${renderedContent ? `${renderedContent}\n\n` : ''}${tx({ vi: 'Nhận định:', en: 'Statement:', zh: '判断题干：' })} ${stmt}`,
            timeLimitSec: getRecommendedTimeSec('TRUE_FALSE', 1, opts.defaultTimeSec),
            trueFalseItems: [{ id: item.id, statement: stmt, answer: item.answer }],
          });
        });
      } else {
        result.push({
          id: q.id,
          sourceQuestionId: q.id,
          type: 'TRUE_FALSE',
          content: renderedContent,
          timeLimitSec: getRecommendedTimeSec('TRUE_FALSE', items.length, opts.defaultTimeSec),
          trueFalseItems: items.map((it) => ({
            id: it.id,
            statement: interpolateText(it.statement, vars),
            answer: it.answer,
          })),
        });
      }
      continue;
    }

    const options = (q.options ?? []).slice(0, 6).map((o) => ({
      id: o.id,
      text: interpolateText(o.text, vars),
    }));
    if (options.length < 2) continue;

    result.push({
      id: q.id,
      sourceQuestionId: q.id,
      type: q.type,
      content: renderedContent,
      timeLimitSec: getRecommendedTimeSec(q.type, 1, opts.defaultTimeSec),
      options,
      correctOptionIds: [...(q.correctOptionIds ?? [])],
      explanation: q.sampleAnswer ? interpolateText(q.sampleAnswer, vars) : undefined,
    });
  }

  if (opts.shuffleQuestions && result.length > 1) {
    result = deterministicShuffle(result);
  }

  if (opts.maxQuestions && opts.maxQuestions > 0 && result.length > opts.maxQuestions) {
    result = result.slice(0, opts.maxQuestions);
  }

  if (result.length > 0) {
    result = result.map((item, idx) => ({
      ...item,
      isDoublePoints:
        Boolean(item.isDoublePoints) ||
        (opts.doubleFinalQuestion && idx === result.length - 1),
    }));
  }

  return result;
}

export function convertSnapshotsToCourseQuestions(
  snapshots: GameQuestionSnapshot[],
  courseId: string,
  chapterCategory = 'Kahoot Live Quiz',
): Question[] {
  return snapshots.map((sq, idx) => {
    const baseId = `q_kahoot_${Date.now().toString(36)}_${idx + 1}`;
    if (sq.type === 'SINGLE_CHOICE' || sq.type === 'MULTI_CHOICE') {
      return {
        id: baseId,
        courseId,
        chapterCategory,
        difficulty: 'MEDIUM',
        type: sq.type,
        content: sq.content,
        options: (sq.options ?? []).map((o) => ({ id: o.id, text: o.text })),
        correctOptionIds: sq.correctOptionIds ?? [sq.options?.[0]?.id ?? 'opt_1'],
        sampleAnswer: sq.explanation ?? '',
        points: sq.isDoublePoints ? 2 : 1,
      };
    }
    if (sq.type === 'TRUE_FALSE') {
      return {
        id: baseId,
        courseId,
        chapterCategory,
        difficulty: 'MEDIUM',
        type: 'TRUE_FALSE',
        content: sq.content,
        trueFalseItems:
          sq.trueFalseItems && sq.trueFalseItems.length > 0
            ? sq.trueFalseItems
            : [{ id: 'tf_1', statement: sq.content, answer: true }],
        sampleAnswer: sq.explanation ?? '',
        points: 1,
      };
    }
    if (sq.type === 'NUMERICAL') {
      return {
        id: baseId,
        courseId,
        chapterCategory,
        difficulty: 'MEDIUM',
        type: 'NUMERICAL',
        content: sq.content,
        numericalFormula: String(sq.expectedValue ?? 0),
        numericalUnit: sq.numericalUnit ?? '',
        tolerance: sq.tolerance ?? 0.01,
        sampleAnswer: sq.explanation ?? '',
        points: 1,
      };
    }
    if (sq.type === 'FILL_IN_BLANK') {
      const contentWithBlank = /_{3,}/.test(sq.content) ? sq.content : `${sq.content} ___`;
      const accepted =
        sq.acceptedAnswers && sq.acceptedAnswers.length > 0
          ? sq.acceptedAnswers
          : sq.sampleAnswer
            ? [sq.sampleAnswer]
            : [''];
      return {
        id: baseId,
        courseId,
        chapterCategory,
        difficulty: 'MEDIUM',
        type: 'FILL_IN_BLANK',
        content: contentWithBlank,
        blankSlots:
          sq.blankSlots && sq.blankSlots.length > 0
            ? sq.blankSlots
            : [{ id: 'blank_1', index: 0, acceptedAnswers: accepted, caseSensitive: false }],
        sampleAnswer: sq.sampleAnswer ?? accepted.join(' | '),
        points: 1,
      };
    }
    const accepted =
      sq.acceptedAnswers && sq.acceptedAnswers.length > 0
        ? sq.acceptedAnswers
        : sq.sampleAnswer
          ? [sq.sampleAnswer]
          : [];
    return {
      id: baseId,
      courseId,
      chapterCategory,
      difficulty: 'MEDIUM',
      type: 'ESSAY',
      content: sq.content,
      sampleAnswer: sq.sampleAnswer ?? accepted.join(' | '),
      gradingRubric:
        sq.gradingRubric && sq.gradingRubric.length > 0
          ? sq.gradingRubric
          : accepted.length > 0
            ? [
                {
                  id: 'slot_1',
                  label: tx({ vi: 'Từ khóa chính', en: 'Key terms', zh: '核心关键词' }),
                  points: 1,
                  acceptedPhrases: accepted,
                  oppositeTerms: [],
                },
              ]
            : [],
      points: 1,
    };
  });
}
