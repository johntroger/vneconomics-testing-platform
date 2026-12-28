import type { LmsCatalogCourse } from '../types/lms.ts';

export type LmsCatalogCategoryId =
  | 'ECONOMICS'
  | 'MARKETING'
  | 'MANAGEMENT_LAW'
  | 'DIGITAL_TECH'
  | 'LANGUAGES'
  | 'POLITICAL_THEORY'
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
      vi: 'Kinh tế, Kế toán & Thống kê',
      en: 'Economics, Accounting & Statistics',
      zh: '经济、会计与统计',
    },
    shortLabel: {
      vi: 'Kinh tế & Kế toán',
      en: 'Economics & Accounting',
      zh: '经济与会计',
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
    id: 'LANGUAGES',
    label: { vi: 'Ngoại ngữ', en: 'Languages', zh: '外语' },
    shortLabel: { vi: 'Ngoại ngữ', en: 'Languages', zh: '外语' },
    dotClass: 'bg-emerald-500',
    badgeClass: 'bg-emerald-50 text-emerald-800 border-emerald-200',
  },
  {
    id: 'POLITICAL_THEORY',
    label: { vi: 'Lý luận chính trị', en: 'Political Theory', zh: '政治理论' },
    shortLabel: { vi: 'Lý luận chính trị', en: 'Political Theory', zh: '政治理论' },
    dotClass: 'bg-red-700',
    badgeClass: 'bg-red-50 text-red-800 border-red-200',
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

/** Every open course needs an entry here; tests/lms.test.ts fails when one is missing. */
const JOIN_CODE_CATEGORY_MAP: Record<string, LmsCatalogCategoryId> = {
  // Economics, Accounting & Statistics
  MICRO1: 'ECONOMICS',
  MACRO1: 'ECONOMICS',
  INTE01: 'ECONOMICS',
  STAT01: 'ECONOMICS',
  XSTK01: 'ECONOMICS',
  NLKT01: 'ECONOMICS',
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
  MCSM01: 'MARKETING',
  // Management, Trade & Law
  PROJ01: 'MANAGEMENT_LAW',
  PROD01: 'MANAGEMENT_LAW',
  RISK01: 'MANAGEMENT_LAW',
  EXIM01: 'MANAGEMENT_LAW',
  IBLW01: 'MANAGEMENT_LAW',
  OPSM01: 'MANAGEMENT_LAW',
  QTCL01: 'MANAGEMENT_LAW',
  PLDC01: 'MANAGEMENT_LAW',
  // Digital Economy & Tech
  ECOM01: 'DIGITAL_TECH',
  BLOC01: 'DIGITAL_TECH',
  DIGE01: 'DIGITAL_TECH',
  DBEC01: 'DIGITAL_TECH',
  MMED01: 'DIGITAL_TECH',
  BIGD01: 'DIGITAL_TECH',
  CDSO01: 'DIGITAL_TECH',
  AIBU01: 'DIGITAL_TECH',
  FINT01: 'DIGITAL_TECH',
  BINT01: 'DIGITAL_TECH',
  MISY01: 'DIGITAL_TECH',
  SECU01: 'DIGITAL_TECH',
  LEAD01: 'MANAGEMENT_LAW',
  DEPJ01: 'DIGITAL_TECH',
  OBEH01: 'MANAGEMENT_LAW',
  // Languages
  ENGD01: 'LANGUAGES',
  ENGL01: 'LANGUAGES',
  ENGL02: 'LANGUAGES',
  ENGL03: 'LANGUAGES',
  ENGL04: 'LANGUAGES',
  ENGL05: 'LANGUAGES',
  ENGL06: 'LANGUAGES',
  // Political Theory
  HCMI01: 'POLITICAL_THEORY',
  CNXH01: 'POLITICAL_THEORY',
  KTCT01: 'POLITICAL_THEORY',
  LSDG01: 'POLITICAL_THEORY',
  // Research & Professional Skills
  RESM01: 'SKILLS_RESEARCH',
  CRIT01: 'SKILLS_RESEARCH',
  PROF01: 'SKILLS_RESEARCH',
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

export function hasExplicitCatalogCategory(joinCode: string): boolean {
  return joinCode.toUpperCase().trim() in JOIN_CODE_CATEGORY_MAP;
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
  if (/(tu tuong ho chi minh|ho chi minh|chu nghia xa hoi|scientific socialism|mac ?[-–] ?le ?nin|marxis|lich su dang|triet hoc|philosophy)/.test(haystack)) {
    return 'POLITICAL_THEORY';
  }
  if (/(anh van|tieng (anh|trung|nhat|han|phap)|english level|ngoai ngu)/.test(normalizeCatalogSearchText(course.title))) {
    return 'LANGUAGES';
  }
  if (/(blockchain|thuong mai dien tu|e-?commerce|co so du lieu|database|kinh te so|digital economy|da phuong tien|multimedia)/.test(haystack)) {
    return 'DIGITAL_TECH';
  }
  if (/(marketing|quan he cong chung|public relations|cham soc khach hang|customer care|crm|thuong hieu)/.test(haystack)) {
    return 'MARKETING';
  }
  if (/(kinh te vi mo|ke toan|accounting|microeconomics|macroeconomics|kinh te quoc te|thong ke|statistics|econometrics)/.test(haystack)) {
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

type CatalogFacet = 'enroll' | 'categories' | 'credits' | 'minRating';

/** Does the course pass every filter? `skip` leaves one filter group out (used for that group's counts). */
function matchesCatalogFilters(
  course: LmsCatalogCourse,
  enrolledClassIds: Set<string>,
  filters: LmsCatalogFilterState,
  skip?: CatalogFacet
): boolean {
  if (skip !== 'enroll' && filters.enroll !== 'ALL') {
    if (enrolledClassIds.has(course.id) !== (filters.enroll === 'ENROLLED')) return false;
  }
  if (skip !== 'categories' && filters.categories.length > 0) {
    if (!filters.categories.includes(resolveCatalogCategory(course))) return false;
  }
  if (skip !== 'credits' && filters.credits !== null) {
    if (extractCourseCredits(course.semester) !== filters.credits) return false;
  }
  if (skip !== 'minRating' && filters.minRating !== null) {
    if ((course.averageRating ?? 0) < filters.minRating) return false;
  }
  const query = normalizeCatalogSearchText(filters.search);
  if (query) {
    const searchable = normalizeCatalogSearchText(
      `${course.title} ${course.joinCode} ${course.courseId || ''} ${course.description || ''}`
    );
    if (!query.split(' ').every((token) => searchable.includes(token))) return false;
  }
  return true;
}

export interface LmsCatalogFacetCounts {
  enroll: Record<LmsCatalogEnrollFilter, number>;
  categories: Record<LmsCatalogCategoryId, number>;
  /** One entry per credit value in the whole catalog, ascending, so options never disappear. */
  credits: Array<{ credits: number; count: number }>;
  minRating: (min: number) => number;
}

/**
 * Number shown next to each filter option: how many courses the student gets by picking it,
 * given the search text and the filters chosen in the OTHER groups.
 */
export function countCatalogFacets(
  catalog: LmsCatalogCourse[],
  enrolledClassIds: Set<string>,
  filters: LmsCatalogFilterState
): LmsCatalogFacetCounts {
  const pool = (skip: CatalogFacet) =>
    catalog.filter((c) => matchesCatalogFilters(c, enrolledClassIds, filters, skip));

  const enrollPool = pool('enroll');
  const enrolled = enrollPool.filter((c) => enrolledClassIds.has(c.id)).length;

  const categories = Object.fromEntries(
    LMS_CATALOG_CATEGORIES.map((c) => [c.id, 0])
  ) as Record<LmsCatalogCategoryId, number>;
  for (const c of pool('categories')) categories[resolveCatalogCategory(c)] += 1;

  const credits = new Map<number, number>();
  for (const c of catalog) {
    const n = extractCourseCredits(c.semester);
    if (n !== null) credits.set(n, 0);
  }
  for (const c of pool('credits')) {
    const n = extractCourseCredits(c.semester);
    if (n !== null) credits.set(n, (credits.get(n) ?? 0) + 1);
  }

  const ratingPool = pool('minRating');

  return {
    enroll: { ALL: enrollPool.length, ENROLLED: enrolled, NOT_ENROLLED: enrollPool.length - enrolled },
    categories,
    credits: [...credits].sort((a, b) => a[0] - b[0]).map(([n, count]) => ({ credits: n, count })),
    minRating: (min) => ratingPool.filter((c) => (c.averageRating ?? 0) >= min).length,
  };
}

export function filterAndSortCatalog(
  catalog: LmsCatalogCourse[],
  enrolledClassIds: Set<string>,
  filters: LmsCatalogFilterState,
  /** Language of the titles on screen, so A–Z follows that language and not the browser's. */
  locale = 'vi'
): LmsCatalogCourse[] {
  const matched = catalog.filter((c) => matchesCatalogFilters(c, enrolledClassIds, filters));

  if (filters.sort === 'NAME') {
    return [...matched].sort((a, b) => a.title.localeCompare(b.title, locale, { numeric: true }));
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
