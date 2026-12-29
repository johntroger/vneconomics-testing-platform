#!/usr/bin/env node
/**
 * Build-Time Internal Link Catalog & Sitemap Synchronizer
 *
 * Automatically discovers:
 *   1. All Open LMS Courses from `src/data/*LmsSeed.ts` + trilingual packs in `src/data/lmsI18n/*.json`
 *   2. All Classroom Minigames from `src/minigames/registry.ts` + `src/minigames/minigameI18n.ts`
 *   3. Core public routes
 *
 * Outputs:
 *   - `src/data/internalLinkSnapshot.ts` (lightweight metadata snapshot, zero heavy seed imports in SPA bundles)
 *   - Updates `public/sitemap.xml` with all public routes, minigames, and open LMS courses
 */

import fs from 'node:fs';
import path from 'node:path';
import { pathToFileURL } from 'node:url';
import { lmsTextKey } from '../src/utils/lmsLocalize.ts';
import {
  extractCourseCredits,
  resolveCatalogCategory,
} from '../src/utils/lmsCatalogFilter.ts';
import {
  getLocalizedMinigameDescription,
  getLocalizedMinigameName,
} from '../src/minigames/minigameI18n.ts';
import { setLanguage } from '../src/i18n/i18nService.ts';

const ROOT = process.cwd();
const DATA_DIR = path.join(ROOT, 'src', 'data');
const I18N_DIR = path.join(DATA_DIR, 'lmsI18n');
const REGISTRY_PATH = path.join(ROOT, 'src', 'minigames', 'registry.ts');
const MINIGAME_I18N_PATH = path.join(ROOT, 'src', 'minigames', 'minigameI18n.ts');
const SNAPSHOT_OUT = path.join(DATA_DIR, 'internalLinkSnapshot.ts');
const SITEMAP_PATH = path.join(ROOT, 'public', 'sitemap.xml');
const SITE_ORIGIN = 'https://staging-store.vneconomics.com';

const CORE_PUBLIC_ROUTES = [
  { path: '/', changefreq: 'weekly', priority: '1.0' },
  { path: '/lms', changefreq: 'weekly', priority: '0.9' },
  { path: '/minigame', changefreq: 'weekly', priority: '0.9' },
  { path: '/huong-dan', changefreq: 'monthly', priority: '0.8' },
  { path: '/kahoot', changefreq: 'weekly', priority: '0.8' },
  { path: '/play', changefreq: 'weekly', priority: '0.8' },
  { path: '/attend', changefreq: 'weekly', priority: '0.8' },
  { path: '/poll', changefreq: 'weekly', priority: '0.8' },
  { path: '/vote', changefreq: 'weekly', priority: '0.7' },
  { path: '/peer', changefreq: 'weekly', priority: '0.8' },
  { path: '/cham-thuyet-trinh', changefreq: 'weekly', priority: '0.8' },
  { path: '/thao-luan-nhom', changefreq: 'weekly', priority: '0.8' },
  { path: '/tra-cuu', changefreq: 'weekly', priority: '0.7' },
  { path: '/verify', changefreq: 'monthly', priority: '0.7' },
  { path: '/founder', changefreq: 'monthly', priority: '0.8' },
];

function readJsonSafe(filePath) {
  try {
    return JSON.parse(fs.readFileSync(filePath, 'utf8'));
  } catch {
    return null;
  }
}

function detectCourseSequence(joinCode) {
  const code = joinCode.toUpperCase();
  const engMatch = code.match(/^ENGL0([1-6])$/);
  if (engMatch) {
    return { sequenceGroup: 'ENGLISH_LEVEL', sequenceOrder: Number(engMatch[1]) };
  }
  if (code === 'MICRO1') return { sequenceGroup: 'CORE_ECONOMICS', sequenceOrder: 1 };
  if (code === 'MACRO1') return { sequenceGroup: 'CORE_ECONOMICS', sequenceOrder: 2 };
  if (code === 'INTE01') return { sequenceGroup: 'CORE_ECONOMICS', sequenceOrder: 3 };
  if (code === 'XSTK01') return { sequenceGroup: 'STATS_DATA', sequenceOrder: 1 };
  if (code === 'STAT01') return { sequenceGroup: 'STATS_DATA', sequenceOrder: 2 };
  if (code === 'BIGD01') return { sequenceGroup: 'STATS_DATA', sequenceOrder: 3 };
  if (code === 'MRKT01') return { sequenceGroup: 'MARKETING_TRACK', sequenceOrder: 1 };
  if (code === 'DIGM01') return { sequenceGroup: 'MARKETING_TRACK', sequenceOrder: 2 };
  if (code === 'IMCM01') return { sequenceGroup: 'MARKETING_TRACK', sequenceOrder: 3 };
  return {};
}

async function discoverLmsCourses() {
  const files = fs
    .readdirSync(DATA_DIR)
    .filter((f) => f.endsWith('LmsSeed.ts'))
    .sort();

  const courses = [];
  const seenCodes = new Set();

  const catalogEn = readJsonSafe(path.join(I18N_DIR, 'catalog.en.json')) || {};
  const catalogZh = readJsonSafe(path.join(I18N_DIR, 'catalog.zh.json')) || {};

  for (const file of files) {
    const absPath = path.join(DATA_DIR, file);
    const mod = await import(pathToFileURL(absPath).href);
    const builderKey = Object.keys(mod).find(
      (k) => typeof mod[k] === 'function' && /^build.+DemoSeed$/.test(k),
    );
    if (!builderKey) continue;

    const seed = mod[builderKey]('2026-12-29T00:00:00.000Z');
    const cls = seed?.lmsClass;
    if (!cls || !cls.joinCode) continue;

    const joinCode = String(cls.joinCode).toUpperCase().trim();
    if (seenCodes.has(joinCode)) continue;
    seenCodes.add(joinCode);

    const enDict = { ...catalogEn, ...(readJsonSafe(path.join(I18N_DIR, `${joinCode}.en.json`)) || {}) };
    const zhDict = { ...catalogZh, ...(readJsonSafe(path.join(I18N_DIR, `${joinCode}.zh.json`)) || {}) };

    const titleVi = String(cls.title || '').trim();
    const descVi = String(cls.description || '').trim();
    const titleEn = enDict[lmsTextKey(titleVi)] || titleVi;
    const titleZh = zhDict[lmsTextKey(titleVi)] || titleVi;
    const descEn = enDict[lmsTextKey(descVi)] || descVi;
    const descZh = zhDict[lmsTextKey(descVi)] || descVi;

    const category = resolveCatalogCategory({
      joinCode,
      title: titleVi,
      description: descVi,
    });
    const credits = extractCourseCredits(cls.semester) ?? 3;
    const seq = detectCourseSequence(joinCode);

    courses.push({
      joinCode,
      courseId: String(cls.courseId || joinCode),
      category,
      credits,
      title: { vi: titleVi, en: titleEn, zh: titleZh },
      description: { vi: descVi, en: descEn, zh: descZh },
      ...(seq.sequenceGroup ? seq : {}),
    });
  }

  courses.sort((a, b) => a.joinCode.localeCompare(b.joinCode));
  return courses;
}

function discoverMinigames() {
  const regSrc = fs.readFileSync(REGISTRY_PATH, 'utf8');

  // Parse registry entries
  const games = [];
  const blockRe =
    /\{\s*id:\s*'([^']+)'[\s\S]*?name:\s*'([^']+)'[\s\S]*?category:\s*'([^']+)'[\s\S]*?description:\s*'([^']+)'[\s\S]*?(?:badge:\s*'([^']+)'[\s\S]*?)?icon:\s*'([^']+)'/g;
  let m;
  while ((m = blockRe.exec(regSrc)) !== null) {
    const [, id, nameVi, category, descVi, badge, icon] = m;

    setLanguage('en');
    const nameEn = getLocalizedMinigameName(id, nameVi);
    const descEn = getLocalizedMinigameDescription(id, descVi);
    setLanguage('zh');
    const nameZh = getLocalizedMinigameName(id, nameVi);
    const descZh = getLocalizedMinigameDescription(id, descVi);
    setLanguage('vi');

    games.push({
      id,
      category,
      icon,
      badge: badge || undefined,
      title: { vi: nameVi, en: nameEn, zh: nameZh },
      description: { vi: descVi, en: descEn, zh: descZh },
    });
  }
  return games;
}

function writeSnapshotFile(courses, minigames) {
  const header = `/* eslint-disable */
// AUTO-GENERATED by scripts/sync-internal-links.mjs — DO NOT EDIT MANUALLY.
// Re-run \`npm run links:sync\` after adding new LMS courses or Minigames.

import type { LmsCatalogCategoryId } from '../utils/lmsCatalogFilter.ts';
import type { MinigameCategory } from '../minigames/types.ts';

export interface SnapshotCourseEntry {
  joinCode: string;
  courseId: string;
  category: LmsCatalogCategoryId;
  credits: number;
  title: { vi: string; en: string; zh: string };
  description: { vi: string; en: string; zh: string };
  sequenceGroup?: string;
  sequenceOrder?: number;
}

export interface SnapshotMinigameEntry {
  id: string;
  category: MinigameCategory;
  icon: string;
  badge?: string;
  title: { vi: string; en: string; zh: string };
  description: { vi: string; en: string; zh: string };
}

export const INTERNAL_LINK_SNAPSHOT_COURSES: SnapshotCourseEntry[] = ${JSON.stringify(courses, null, 2)};

export const INTERNAL_LINK_SNAPSHOT_MINIGAMES: SnapshotMinigameEntry[] = ${JSON.stringify(minigames, null, 2)};
`;
  fs.writeFileSync(SNAPSHOT_OUT, header, 'utf8');
}

function syncSitemapXml(courses, minigames) {
  const today = new Date().toISOString().slice(0, 10);
  const urls = [];

  for (const r of CORE_PUBLIC_ROUTES) {
    urls.push({
      loc: `${SITE_ORIGIN}${r.path}`,
      lastmod: today,
      changefreq: r.changefreq,
      priority: r.priority,
    });
  }

  for (const g of minigames) {
    urls.push({
      loc: `${SITE_ORIGIN}/minigame/${g.id}`,
      lastmod: today,
      changefreq: 'monthly',
      priority: '0.7',
    });
  }

  for (const c of courses) {
    urls.push({
      loc: `${SITE_ORIGIN}/lms/${c.joinCode}`,
      lastmod: today,
      changefreq: 'monthly',
      priority: '0.8',
    });
  }

  const xml = `<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
${urls
  .map(
    (u) => `  <url>
    <loc>${u.loc}</loc>
    <lastmod>${u.lastmod}</lastmod>
    <changefreq>${u.changefreq}</changefreq>
    <priority>${u.priority}</priority>
  </url>`,
  )
  .join('\n')}
</urlset>
`;
  fs.writeFileSync(SITEMAP_PATH, xml, 'utf8');
  return urls.length;
}

async function main() {
  const courses = await discoverLmsCourses();
  const minigames = discoverMinigames();
  writeSnapshotFile(courses, minigames);
  const totalUrls = syncSitemapXml(courses, minigames);
  console.log(
    `[sync-internal-links] Synced ${courses.length} LMS courses, ${minigames.length} minigames, ${totalUrls} sitemap URLs.`,
  );
}

main().catch((err) => {
  console.error('[sync-internal-links] Failed:', err);
  process.exit(1);
});
