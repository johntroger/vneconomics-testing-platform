import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import {
  ADMIN_TAB_REGISTRY,
  GUIDE_RELEASE_NOTES,
  INSTRUCTOR_FAQ_ITEMS,
  PRE_EXAM_CHECKLIST,
  STANDALONE_TOOLS,
} from '../src/data/adminGuideRegistry.ts';
import {
  getLocalizedAdminTabSpec,
  getLocalizedGuideReleaseNotes,
  getLocalizedInstructorFaq,
  getLocalizedPreExamChecklist,
  getLocalizedStandaloneTools,
} from '../src/data/instructorGuideI18n.ts';
import { setLanguage } from '../src/i18n/i18nService.ts';

test('Mọi tab trong AdminDashboardPage.tsx đều có hướng dẫn tương ứng trong ADMIN_TAB_REGISTRY', () => {
  const adminSource = readFileSync('src/pages/AdminDashboardPage.tsx', 'utf8');
  const matches = Array.from(adminSource.matchAll(/activeTab === '([A-Z_]+)'/g)).map((m) => m[1]);
  const usedTabIds = Array.from(new Set(matches));
  assert.ok(usedTabIds.length >= 7, 'Phát hiện ít hơn 7 tab trong AdminDashboardPage.tsx');

  const registeredIds = new Set(ADMIN_TAB_REGISTRY.map((item) => item.id));
  for (const tabId of usedTabIds) {
    assert.ok(
      registeredIds.has(tabId as (typeof ADMIN_TAB_REGISTRY)[number]['id']),
      `Tab "${tabId}" có trong AdminDashboardPage.tsx nhưng chưa được khai báo hướng dẫn trong ADMIN_TAB_REGISTRY`,
    );
  }
});

test('Mỗi mục hướng dẫn trong ADMIN_TAB_REGISTRY đều đầy đủ thao tác và ví dụ minh họa', () => {
  const anchors = new Set<string>();
  ADMIN_TAB_REGISTRY.forEach((item, index) => {
    assert.equal(item.stepNumber, index + 1);
    assert.ok(!anchors.has(item.guideAnchor), `Trùng guideAnchor: ${item.guideAnchor}`);
    anchors.add(item.guideAnchor);
    assert.ok(item.summary.trim().length > 20, `${item.id} thiếu summary`);
    assert.ok(item.actions.length >= 2, `${item.id} cần ít nhất 2 bước thao tác`);
    assert.ok(item.exampleLines.length >= 1, `${item.id} cần ít nhất 1 dòng ví dụ minh họa`);
  });
});

test('Checklist, FAQ và Nhật ký cập nhật không bị rỗng', () => {
  assert.ok(PRE_EXAM_CHECKLIST.length >= 3);
  assert.ok(INSTRUCTOR_FAQ_ITEMS.length >= 4);
  assert.ok(GUIDE_RELEASE_NOTES.length >= 1);
});

const VI_DIACRITIC_RE = /[àáạảãâầấậẩẫăằắặẳẵèéẹẻẽêềếệểễìíịỉĩòóọỏõôồốộổỗơờớợởỡùúụủũưừứựửữỳýỵỷỹđÀÁẠẢÃÂẦẤẬẨẪĂẰẮẶẲẴÈÉẸẺẼÊỀẾỆỂỄÌÍỊỈĨÒÓỌỎÕÔỒỐỘỔỖƠỜỚỢỞỠÙÚỤỦŨƯỪỨỰỬỮỲÝỴỶỸĐ]/;
const CJK_RE = /[\u4e00-\u9fff]/;

test('Toàn bộ nội dung Cẩm nang Giảng viên khớp 100% ở cả 3 ngôn ngữ (vi/en/zh) và không dính dấu tiếng Việt', () => {
  try {
    for (const lang of ['en', 'zh'] as const) {
      setLanguage(lang);

      const notes = getLocalizedGuideReleaseNotes(GUIDE_RELEASE_NOTES);
      assert.equal(notes.length, GUIDE_RELEASE_NOTES.length);
      notes.forEach((n, i) => {
        assert.notEqual(n.title, GUIDE_RELEASE_NOTES[i].title, `Release note #${i} chưa dịch sang ${lang}`);
        assert.ok(!VI_DIACRITIC_RE.test(n.title), `Release note #${i} (${lang}) còn dấu tiếng Việt: ${n.title}`);
        if (lang === 'en') assert.ok(!CJK_RE.test(n.title));
        n.highlights.forEach((h, hi) => {
          assert.notEqual(h, GUIDE_RELEASE_NOTES[i].highlights[hi], `Release note #${i} highlight #${hi} chưa dịch sang ${lang}`);
          assert.ok(!VI_DIACRITIC_RE.test(h), `Release note #${i} highlight #${hi} (${lang}) còn dấu tiếng Việt`);
          if (lang === 'en') assert.ok(!CJK_RE.test(h));
        });
      });

      ADMIN_TAB_REGISTRY.forEach((base) => {
        const loc = getLocalizedAdminTabSpec(base);
        const fields = [loc.title, loc.frequency, loc.summary, loc.exampleTitle, ...loc.actions, ...loc.exampleLines];
        if (loc.tip) fields.push(loc.tip);
        if (loc.warning) fields.push(loc.warning);
        fields.forEach((val) => {
          assert.ok(!VI_DIACRITIC_RE.test(val), `Tab ${base.id} (${lang}) còn dấu tiếng Việt: ${val}`);
          if (lang === 'en') assert.ok(!CJK_RE.test(val), `Tab ${base.id} (en) có chữ CJK: ${val}`);
        });
        assert.equal(loc.actions.length, base.actions.length);
      });

      const tools = getLocalizedStandaloneTools(STANDALONE_TOOLS);
      tools.forEach((tool, i) => {
        assert.notEqual(tool.description, STANDALONE_TOOLS[i].description, `Tool ${tool.path} chưa dịch sang ${lang}`);
        [tool.name, tool.audience, tool.description].forEach((val) => {
          assert.ok(!VI_DIACRITIC_RE.test(val), `Tool ${tool.path} (${lang}) còn dấu tiếng Việt: ${val}`);
          if (lang === 'en') assert.ok(!CJK_RE.test(val));
        });
      });

      const checklist = getLocalizedPreExamChecklist(PRE_EXAM_CHECKLIST);
      checklist.forEach((item, i) => {
        assert.notEqual(item, PRE_EXAM_CHECKLIST[i], `Checklist #${i} chưa dịch sang ${lang}`);
        assert.ok(!VI_DIACRITIC_RE.test(item), `Checklist #${i} (${lang}) còn dấu tiếng Việt`);
        if (lang === 'en') assert.ok(!CJK_RE.test(item));
      });

      const faqs = getLocalizedInstructorFaq(INSTRUCTOR_FAQ_ITEMS);
      faqs.forEach((faq, i) => {
        assert.notEqual(faq.q, INSTRUCTOR_FAQ_ITEMS[i].q, `FAQ #${i} chưa dịch sang ${lang}`);
        assert.ok(!VI_DIACRITIC_RE.test(faq.q) && !VI_DIACRITIC_RE.test(faq.a), `FAQ #${i} (${lang}) còn dấu tiếng Việt`);
        if (lang === 'en') assert.ok(!CJK_RE.test(faq.q) && !CJK_RE.test(faq.a));
      });
    }
  } finally {
    setLanguage('vi');
  }
});
