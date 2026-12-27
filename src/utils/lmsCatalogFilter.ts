import type { LmsCatalogCourse } from '../types/lms.ts';

export type LmsCatalogCategoryId =
  | 'ECONOMICS'
  | 'MARKETING'
  | 'MANAGEMENT_LAW'
  | 'DIGITAL_TECH'
  | 'SKILLS_RESEARCH';

export type LmsCatalogEnrollFilter = 'ALL' | 'ENROLLED' | 'NOT_ENROLLED';
export type LmsCatalogSortOption = 'NEWEST' | 'NAME' | 'ITEMS' | 'RATING' | 'COURSE_CODE';

export interface LmsCatalogCategoryMeta {
  id: LmsCatalogCategoryId;
  label: { vi: string; en: string; zh: string };
  shortLabel: { vi: string; en: string; zh: string };
  dotClass: string;
  badgeClass: string;
}

export const LMS_CATALOG_CATEGORIES: LmsCatalogCategoryMeta[] = [
  {
    id: 'ECONOMICS',
    label: {
      vi: 'Kinh tế học & Định lượng',
      en: 'Economics & Quantitative',
      zh: '经济学与定量分析',
    },
    shortLabel: {
      vi: 'Kinh tế & Định lượng',
      en: 'Economics',
      zh: '经济学',
    },
    dotClass: 'bg-indigo-500',
    badgeClass: 'bg-indigo-50 text-indigo-700 border-indigo-200',
  },
  {
    id: 'MARKETING',
    label: {
      vi: 'Marketing & Truyền thông',
      en: 'Marketing & Communications',
      zh: '市场营销与传播',
    },
    shortLabel: {
      vi: 'Marketing & PR',
      en: 'Marketing',
      zh: '市场营销',
    },
    dotClass: 'bg-rose-500',
    badgeClass: 'bg-rose-50 text-rose-700 border-rose-200',
  },
  {
    id: 'MANAGEMENT_LAW',
    label: {
      vi: 'Quản trị, Ngoại thương & Luật',
      en: 'Management, Trade & Law',
      zh: '管理、外贸与商法',
    },
    shortLabel: {
      vi: 'Quản trị & Luật',
      en: 'Management & Law',
      zh: '管理与商法',
    },
    dotClass: 'bg-amber-500',
    badgeClass: 'bg-amber-50 text-amber-800 border-amber-200',
  },
  {
    id: 'DIGITAL_TECH',
    label: {
      vi: 'Kinh tế số & Công nghệ',
      en: 'Digital Economy & Tech',
      zh: '数字经济与技术',
    },
    shortLabel: {
      vi: 'Kinh tế số & CNTT',
      en: 'Digital & Tech',
      zh: '数字经济',
    },
    dotClass: 'bg-cyan-500',
    badgeClass: 'bg-cyan-50 text-cyan-800 border-cyan-200',
  },
  {
    id: 'SKILLS_RESEARCH',
    label: {
      vi: 'Nghiên cứu & Kỹ năng nghề',
      en: 'Research & Professional Skills',
      zh: '研究方法与职业技能',
    },
    shortLabel: {
      vi: 'Nghiên cứu & Kỹ năng',
      en: 'Research & Skills',
      zh: '研究与技能',
    },
    dotClass: 'bg-violet-500',
    badgeClass: 'bg-violet-50 text-violet-700 border-violet-200',
  },
];

const JOIN_CODE_CATEGORY_MAP: Record<string, LmsCatalogCategoryId> = {
  // Economics & Quantitative
  MICRO1: 'ECONOMICS',
  MACRO1: 'ECONOMICS',
  INTE01: 'ECONOMICS',
  STAT01: 'ECONOMICS',
  // Marketing & Communications
  MRKT01: 'MARKETING',
  DIGM01: 'MARKETING',
  PRMG01: 'MARKETING',
  SVMK01: 'MARKETING',
  IMKT01: 'MARKETING',
  CRMM01: 'MARKETING',
  CARE01: 'MARKETING',
  IMCM01: 'MARKETING',
  EVNT01: 'MARKETING',
  BRND01: 'MARKETING',
  // Management, Trade & Law
  PROJ01: 'MANAGEMENT_LAW',
  PROD01: 'MANAGEMENT_LAW',
  RISK01: 'MANAGEMENT_LAW',
  EXIM01: 'MANAGEMENT_LAW',
  IBLW01: 'MANAGEMENT_LAW',
  OPSM01: 'MANAGEMENT_LAW',
  // Digital Economy & Tech
  ECOM01: 'DIGITAL_TECH',
  BLOC01: 'DIGITAL_TECH',
  DIGE01: 'DIGITAL_TECH',
  DBEC01: 'DIGITAL_TECH',
  MMED01: 'DIGITAL_TECH',
  ENGD01: 'DIGITAL_TECH',
  // Research & Professional Skills
  RESM01: 'SKILLS_RESEARCH',
  CRIT01: 'SKILLS_RESEARCH',
  PROF01: 'SKILLS_RESEARCH',
  ENGL01: 'SKILLS_RESEARCH',
  ENGL02: 'SKILLS_RESEARCH',
  ENGL03: 'SKILLS_RESEARCH',
  ENGL04: 'SKILLS_RESEARCH',
  ENGL05: 'SKILLS_RESEARCH',
  ENGL06: 'SKILLS_RESEARCH',
  HCMI01: 'SKILLS_RESEARCH',
  CNXH01: 'SKILLS_RESEARCH',
  XSTK01: 'ECONOMICS',
  BIGD01: 'DIGITAL_TECH',
  CDSO01: 'DIGITAL_TECH',
  AIBU01: 'DIGITAL_TECH',
  KTCT01: 'SKILLS_RESEARCH',
  QTCL01: 'MANAGEMENT_LAW',
  NLKT01: 'ECONOMICS',
  LSDG01: 'SKILLS_RESEARCH',
  FINT01: 'DIGITAL_TECH',
  PLDC01: 'MANAGEMENT_LAW',
  MCSM01: 'MARKETING',
  BINT01: 'DIGITAL_TECH',
};

/**
 * Strip Vietnamese/Latin diacritics and lowercase for accent-insensitive search.
 * Example: "Luật Kinh doanh Quốc tế" -> "luat kinh doanh quoc te".
 */
export function normalizeCatalogSearchText(input: string): string {
  return (input || '')
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .replace(/[đĐ]/g, 'd')
    .toLowerCase()
    .replace(/\s+/g, ' ')
    .trim();
}

/**
 * Extract numeric credit count from localized semester strings:
 * VI: "3 Tín chỉ • 150 giờ • Miễn phí"
 * EN: "3 Credits • 150 hours • Free"
 * ZH: "3学分 • 150小时 • 免费"
 */
export function extractCourseCredits(semester?: string): number | null {
  if (!semester) return null;
  const match = semester.match(/(\d+)\s*(?:tín\s*chỉ|tin\s*chi|credits?|学分)/i);
  if (!match) return null;
  const n = Number(match[1]);
  return Number.isFinite(n) && n > 0 ? n : null;
}

/**
 * Resolve category for any open catalog course (explicit mapping for known codes +
 * keyword fallback for future courses).
 */
export function resolveCatalogCategory(
  course: Pick<LmsCatalogCourse, 'joinCode' | 'title' | 'description'>
): LmsCatalogCategoryId {
  const code = (course.joinCode || '').toUpperCase().trim();
  if (JOIN_CODE_CATEGORY_MAP[code]) {
    return JOIN_CODE_CATEGORY_MAP[code];
  }
  const haystack = normalizeCatalogSearchText(`${course.title} ${course.description}`);
  if (/(blockchain|thuong mai dien tu|e-?commerce|co so du lieu|database|kinh te so|digital economy|da phuong tien|multimedia)/.test(haystack)) {
    return 'DIGITAL_TECH';
  }
  if (/(marketing|quan he cong chung|public relations|cham soc khach hang|customer care|crm|thuong hieu)/.test(haystack)) {
    return 'MARKETING';
  }
  if (/(kinh te vi mo|kinh te vi mo|microeconomics|macroeconomics|kinh te quoc te|thong ke|statistics|econometrics)/.test(haystack)) {
    return 'ECONOMICS';
  }
  if (/(nghien cuu|research|tu duy phan bien|critical thinking|tac phong|etiquette|ky nang)/.test(haystack)) {
    return 'SKILLS_RESEARCH';
  }
  return 'MANAGEMENT_LAW';
}

export function getCatalogCategoryMeta(id: LmsCatalogCategoryId): LmsCatalogCategoryMeta {
  return LMS_CATALOG_CATEGORIES.find((c) => c.id === id) || LMS_CATALOG_CATEGORIES[2];
}

export interface LmsCatalogFilterState {
  search: string;
  enroll: LmsCatalogEnrollFilter;
  categories: LmsCatalogCategoryId[];
  credits: number | null;
  minRating: number | null;
  sort: LmsCatalogSortOption;
}

export function filterAndSortCatalog(
  catalog: LmsCatalogCourse[],
  enrolledClassIds: Set<string>,
  filters: LmsCatalogFilterState
): LmsCatalogCourse[] {
  const normalizedQuery = normalizeCatalogSearchText(filters.search);
  const selectedCategories = new Set(filters.categories);

  const matched = catalog.filter((course) => {
    const isEnrolled = enrolledClassIds.has(course.id);
    if (filters.enroll === 'ENROLLED' && !isEnrolled) return false;
    if (filters.enroll === 'NOT_ENROLLED' && isEnrolled) return false;

    const categoryId = resolveCatalogCategory(course);
    if (selectedCategories.size > 0 && !selectedCategories.has(categoryId)) {
      return false;
    }

    if (filters.credits !== null) {
      const courseCredits = extractCourseCredits(course.semester);
      if (courseCredits !== filters.credits) return false;
    }

    if (filters.minRating !== null) {
      const rating = course.averageRating ?? 0;
      if (rating < filters.minRating) return false;
    }

    if (normalizedQuery) {
      const searchable = normalizeCatalogSearchText(
        `${course.title} ${course.joinCode} ${course.courseId || ''} ${course.description || ''}`
      );
      const tokens = normalizedQuery.split(' ').filter(Boolean);
      if (!tokens.every((t) => searchable.includes(t))) {
        return false;
      }
    }

    return true;
  });

  if (filters.sort === 'NAME') {
    return [...matched].sort((a, b) => a.title.localeCompare(b.title));
  }
  if (filters.sort === 'ITEMS') {
    return [...matched].sort((a, b) => b.itemsCount - a.itemsCount);
  }
  if (filters.sort === 'RATING') {
    return [...matched].sort(
      (a, b) =>
        (b.averageRating ?? 0) - (a.averageRating ?? 0) ||
        (b.reviewsCount ?? 0) - (a.reviewsCount ?? 0)
    );
  }
  if (filters.sort === 'COURSE_CODE') {
    return [...matched].sort((a, b) =>
      (a.courseId || a.joinCode).localeCompare(b.courseId || b.joinCode, undefined, { numeric: true })
    );
  }
  return matched;
}
