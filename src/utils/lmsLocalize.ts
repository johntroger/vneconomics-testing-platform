import type {
  LmsAnnouncement,
  LmsClass,
  LmsItem,
  LmsModule,
  LmsQaPost,
  LmsSyllabus,
} from '../types/lms.ts';

/**
 * Bản dịch nội dung khóa học: mã băm của câu tiếng Việt gốc -> câu đã dịch.
 * Khi giảng viên sửa câu gốc, mã băm đổi và học viên thấy lại câu gốc
 * thay vì một bản dịch đã cũ.
 */
export type LmsTranslations = Readonly<Record<string, string>>;

/** cyrb53: ngắn, nhanh, đủ phân biệt vài nghìn câu mỗi khóa. */
export function lmsTextKey(text: string): string {
  let h1 = 0xdeadbeef;
  let h2 = 0x41c6ce57;
  for (let i = 0; i < text.length; i++) {
    const ch = text.charCodeAt(i);
    h1 = Math.imul(h1 ^ ch, 2654435761);
    h2 = Math.imul(h2 ^ ch, 1597334677);
  }
  h1 = Math.imul(h1 ^ (h1 >>> 16), 2246822507) ^ Math.imul(h2 ^ (h2 >>> 13), 3266489909);
  h2 = Math.imul(h2 ^ (h2 >>> 16), 2246822507) ^ Math.imul(h1 ^ (h1 >>> 13), 3266489909);
  return (4294967296 * (2097151 & h2) + (h1 >>> 0)).toString(36);
}

type Tr = <T extends string | undefined>(text: T) => T;

function makeTr(dict: LmsTranslations): Tr {
  return (text) => (text ? ((dict[lmsTextKey(text)] ?? text) as typeof text) : text);
}

/** Dịch một câu lẻ, ví dụ tên khóa học trên chứng chỉ. */
export function localizeLmsText(text: string, dict: LmsTranslations | null): string {
  return dict ? makeTr(dict)(text) : text;
}

function localizeSyllabus(s: LmsSyllabus, tr: Tr): LmsSyllabus {
  return {
    ...s,
    instructorName: tr(s.instructorName),
    instructorTitle: tr(s.instructorTitle),
    officeHours: tr(s.officeHours),
    learningOutcomes: s.learningOutcomes?.map(tr),
    weeklySchedule: s.weeklySchedule?.map((w) => ({
      week: tr(w.week),
      topic: tr(w.topic),
      activity: tr(w.activity),
    })),
    capstoneScenario: s.capstoneScenario && {
      title: tr(s.capstoneScenario.title),
      description: tr(s.capstoneScenario.description),
      deliverables: s.capstoneScenario.deliverables.map(tr),
    },
    resourcePortals: s.resourcePortals?.map((p) => ({
      ...p,
      name: tr(p.name),
      category: tr(p.category),
    })),
  };
}

type LmsClassText = Pick<LmsClass, 'title' | 'description' | 'semester'> & {
  syllabus?: LmsSyllabus | null;
  instructorName?: string;
  nextItemTitle?: string;
};

/** Dùng chung cho lớp học, thẻ trong danh mục và khóa trên trang cá nhân. */
export function localizeLmsClass<T extends LmsClassText>(cls: T, dict: LmsTranslations | null): T {
  if (!dict) return cls;
  const tr = makeTr(dict);
  const out: T = {
    ...cls,
    title: tr(cls.title),
    description: tr(cls.description),
    semester: tr(cls.semester),
  };
  if (cls.syllabus) out.syllabus = localizeSyllabus(cls.syllabus, tr);
  if (cls.instructorName) out.instructorName = tr(cls.instructorName);
  if (cls.nextItemTitle) out.nextItemTitle = tr(cls.nextItemTitle);
  return out;
}

function localizeItem(item: LmsItem, tr: Tr): LmsItem {
  const { config } = item;
  return {
    ...item,
    title: tr(item.title),
    summary: tr(item.summary),
    contentText: tr(item.contentText),
    config: {
      ...config,
      submissionHint: tr(config.submissionHint),
      questions: config.questions?.map((q) => ({
        ...q,
        content: tr(q.content),
        explanation: tr(q.explanation),
        sampleAnswer: tr(q.sampleAnswer),
        options: q.options?.map((o) => ({ ...o, text: tr(o.text) })),
        trueFalseItems: q.trueFalseItems?.map((t) => ({ ...t, statement: tr(t.statement) })),
      })),
      flashcards: config.flashcards?.map((f) => ({
        ...f,
        front: tr(f.front),
        back: tr(f.back),
        hint: tr(f.hint),
      })),
      rubric: config.rubric?.map((r) => ({
        ...r,
        criterion: tr(r.criterion),
        description: tr(r.description),
      })),
    },
  };
}

export interface LmsCourseContent {
  lmsClass: LmsClass;
  modules: LmsModule[];
  items: LmsItem[];
  announcements: LmsAnnouncement[];
  qaPosts?: LmsQaPost[];
}

export function localizeLmsContent<T extends LmsCourseContent>(
  view: T,
  dict: LmsTranslations | null,
): T {
  if (!dict) return view;
  const tr = makeTr(dict);
  return {
    ...view,
    lmsClass: localizeLmsClass(view.lmsClass, dict),
    modules: view.modules.map((m) => ({
      ...m,
      title: tr(m.title),
      description: tr(m.description),
    })),
    items: view.items.map((it) => localizeItem(it, tr)),
    announcements: view.announcements.map((a) => ({
      ...a,
      authorName: tr(a.authorName),
      title: tr(a.title),
      content: tr(a.content),
    })),
    qaPosts: view.qaPosts?.map((q) => ({
      ...q,
      authorName: tr(q.authorName),
      content: tr(q.content),
    })),
  };
}

