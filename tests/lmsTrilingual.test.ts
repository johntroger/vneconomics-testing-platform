import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import { pathToFileURL } from 'node:url';
import { translateServerMessage } from '../src/i18n/serverMessages.ts';
import { lmsTextKey, localizeLmsContent, type LmsTranslations } from '../src/utils/lmsLocalize.ts';
import type { LmsAnnouncement, LmsClass, LmsItem, LmsModule, LmsQaPost } from '../src/types/lms.ts';

const VN_RE = /[ăâđêôơưàảãáạằẳẵắặầẩẫấậèẻẽéẹềểễếệìỉĩíịòỏõóọồổỗốộờởỡớợùủũúụừửữứựỳỷỹýỵ]/i;
const CJK_RE = /[\u3400-\u9fff]/;
const DATA = path.resolve(process.cwd(), 'src/data');
const DICTS = path.join(DATA, 'lmsI18n');

interface Course {
  lmsClass: LmsClass;
  modules: LmsModule[];
  items: LmsItem[];
  announcements: LmsAnnouncement[];
  qaPosts?: LmsQaPost[];
}

function readDict(name: string, lang: string): LmsTranslations {
  const file = path.join(DICTS, `${name}.${lang}.json`);
  return fs.existsSync(file) ? JSON.parse(fs.readFileSync(file, 'utf8')) : {};
}

/** Nhãn phân loại câu hỏi, không hiển thị cho người học. */
const HIDDEN_FIELDS = ['difficulty', 'chapterCategory'];

/** Mọi chuỗi còn dấu tiếng Việt sau khi dịch, kèm đường dẫn và khóa băm để thêm vào src/data/lmsI18n. */
function leftovers(value: unknown, at = ''): string[] {
  if (typeof value === 'string') return VN_RE.test(value) ? [`${at} [${lmsTextKey(value)}]: ${value.slice(0, 80)}`] : [];
  if (!value || typeof value !== 'object') return [];
  return Object.entries(value).flatMap(([k, v]) => (HIDDEN_FIELDS.includes(k) ? [] : leftovers(v, `${at}.${k}`)));
}

async function loadCourses(): Promise<Course[]> {
  const out: Course[] = [];
  for (const file of fs.readdirSync(DATA).filter((f) => f.endsWith('LmsSeed.ts'))) {
    const mod = (await import(pathToFileURL(path.join(DATA, file)).href)) as Record<string, unknown>;
    const build = Object.values(mod).find((v) => typeof v === 'function') as () => Course;
    out.push(build());
  }
  return out;
}

test('every LMS course is fully translated into English and Chinese', async () => {
  const courses = await loadCourses();
  assert.ok(courses.length >= 8);
  for (const course of courses) {
    const code = course.lmsClass.joinCode;
    for (const lang of ['en', 'zh']) {
      const dict = { ...readDict('catalog', lang), ...readDict(code, lang) };
      const missing = leftovers(localizeLmsContent(course, dict));
      assert.deepEqual(missing, [], `${code} thiếu bản dịch ${lang}:\n${missing.join('\n')}`);
    }
  }
});

test('every course on the server has English and Chinese dictionaries', async () => {
  const api = path.resolve(process.cwd(), 'api');
  const seeded = (await loadCourses()).map((c) => c.lmsClass.joinCode);
  const missing: string[] = [];
  for (const file of fs.readdirSync(api).filter((f) => /^lms_seed_.*\.php$/.test(f))) {
    const code = /"joinCode":\s*"([^"]+)"/.exec(fs.readFileSync(path.join(api, file), 'utf8'))?.[1];
    assert.ok(code, `${file}: không tìm thấy joinCode`);
    if (!seeded.includes(code)) missing.push(`${file}: ${code} chưa có tệp src/data/*LmsSeed.ts`);
    for (const lang of ['en', 'zh']) {
      if (!fs.existsSync(path.join(DICTS, `${code}.${lang}.json`))) missing.push(`${code}.${lang}.json`);
    }
  }
  assert.deepEqual(missing, [], `Khóa mới phải đủ ba ngôn ngữ (LMS_COURSE_STANDARD, Mục 3.4):\n${missing.join('\n')}`);
});

test('LMS course dictionaries pair en with zh and keep each language pure', () => {
  for (const file of fs.readdirSync(DICTS).filter((f) => f.endsWith('.en.json'))) {
    const name = file.replace('.en.json', '');
    const en = readDict(name, 'en');
    const zh = readDict(name, 'zh');
    assert.deepEqual(Object.values(en).filter((s) => VN_RE.test(s) || CJK_RE.test(s)), [], `${name}.en`);
    assert.deepEqual(Object.values(zh).filter((s) => VN_RE.test(s)), [], `${name}.zh`);
    assert.ok([...Object.values(en), ...Object.values(zh)].every((s) => s.trim()), `${name} có câu dịch rỗng`);
  }
});

test('translated questions keep the graded option ids and fill-in answers', async () => {
  for (const course of await loadCourses()) {
    for (const lang of ['en', 'zh']) {
      const dict = readDict(course.lmsClass.joinCode, lang);
      const translated = localizeLmsContent(course, dict);
      course.items.forEach((item, i) => {
        item.config.questions?.forEach((q, j) => {
          const t = translated.items[i].config.questions![j];
          assert.deepEqual(t.correctOptionIds, q.correctOptionIds);
          assert.deepEqual(t.options?.map((o) => o.id), q.options?.map((o) => o.id));
          assert.equal(Boolean(t.sampleAnswer), Boolean(q.sampleAnswer));
          if (q.options) {
            assert.equal(
              new Set(t.options!.map((o) => o.text)).size,
              new Set(q.options.map((o) => o.text)).size,
              `${item.id}/${q.id} (${lang}): hai phương án bị dịch trùng nhau`,
            );
          }
        });
      });
    }
  }
});

function inString(code: string, at: number): boolean {
  return (code.slice(0, at).match(/(?<!\\)'/g) ?? []).length % 2 === 1;
}

/** Nội dung các lời gọi jsonError(...), phần thay đổi được thay bằng "X". */
function serverErrors(code: string): string[] {
  const out: string[] = [];
  for (const call of code.matchAll(/jsonError\(\s*(['"].*?),\s*\d{3}\b/g)) {
    let msg = '';
    let rest = call[1].replace(/\w+\([^()]*\)|\[['"]\w+['"]\]/g, (s, at) => (inString(call[1], at) ? s : 'X'));
    while (rest) {
      const str = /^\s*(?:'((?:[^'\\]|\\.)*)'|"((?:[^"\\]|\\.)*)")\s*\.?/.exec(rest);
      const part = str ?? /^[^'"]+?(?:\.\s*(?=['"])|$)/.exec(rest);
      if (!part) break;
      msg += str
        ? (str[1] ?? str[2].replace(/\{\$[^}]*\}|\$\w+/g, 'X')).replace(/\\(['"\\])/g, '$1')
        : 'X';
      rest = rest.slice(part[0].length);
    }
    out.push(msg);
  }
  return out;
}

test('every jsonError() message of the PHP API has English and Chinese versions', () => {
  const api = path.resolve(process.cwd(), 'api');
  const generic = translateServerMessage('Lỗi chưa được dịch', 'en');
  const missing: string[] = [];
  let checked = 0;
  for (const file of fs.readdirSync(api).filter((f) => f.endsWith('.php'))) {
    for (const msg of serverErrors(fs.readFileSync(path.join(api, file), 'utf8'))) {
      if (!VN_RE.test(msg)) continue;
      checked += 1;
      const en = translateServerMessage(msg, 'en');
      const zh = translateServerMessage(msg, 'zh');
      if (en === generic || VN_RE.test(en) || CJK_RE.test(en) || VN_RE.test(zh) || !CJK_RE.test(zh)) {
        missing.push(`${file}: ${msg}`);
      }
    }
  }
  assert.ok(checked > 300, `chỉ đọc được ${checked} thông báo`);
  assert.deepEqual(missing, [], `Thêm vào src/i18n/serverMessages.ts:\n${missing.join('\n')}`);
});

test('explanations that name an option letter point at the correct option', async () => {
  const wrong: string[] = [];
  for (const course of await loadCourses()) {
    for (const lang of ['vi', 'en', 'zh']) {
      const view =
        lang === 'vi' ? course : localizeLmsContent(course, readDict(course.lmsClass.joinCode, lang));
      for (const item of view.items) {
        for (const q of item.config.questions ?? []) {
          const m = /(?:[Pp]hương án|[Đđ]áp án|[Ll]ựa chọn|[Cc]âu|[Oo]ption|[Aa]nswer|选项|答案)\s*([A-D])(?![\p{L}\d])/u.exec(q.explanation ?? '');
          if (!m || !q.options) continue;
          const named = q.options['ABCD'.indexOf(m[1])];
          if (!named || !q.correctOptionIds?.includes(named.id)) wrong.push(`${lang} ${item.id}/${q.id}: ${m[0]}`);
        }
      }
    }
  }
  assert.deepEqual(wrong, []);
});
