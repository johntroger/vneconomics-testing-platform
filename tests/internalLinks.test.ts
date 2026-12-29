import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import {
  autoLinkHtml,
  autoLinkPlainText,
  buildBalancedInternalLinkGraph,
  buildEntityLexicon,
  buildLexiconTrie,
  canonicalizeInternalPath,
  createLinkBudget,
  isTermLanguagePure,
  ROUTE_ALIASES,
  type InternalLinkNode,
} from '../src/utils/internalLinkEngine.ts';
import {
  buildSiteInternalLinkNodes,
  getSiteBalancedGraph,
  getSiteLexiconTrie,
  getStaticSiteNodes,
  STRATEGIC_CONCEPTS_BY_LANG,
} from '../src/utils/internalLinkCatalog.ts';

// ---------------------------------------------------------------------------
// Group 1: HTML AST Safety, Smart Word Boundaries, Stoplist & Link Budget
// ---------------------------------------------------------------------------

test('Layer 1: HTML AST scanner only links inside <p>/<li>/<dd> and skips headings, code, strong, URLs, domains, and stoplist', () => {
  const trie = getSiteLexiconTrie('vi');
  const html = [
    '<h2>Kinh tế Vĩ mô và Thương mại Điện tử</h2>',
    '<p><strong>Kinh tế Vĩ mô:</strong> Học viên có thể ôn tập Kinh tế Vĩ mô cùng Kinh tế Vi mô.</p>',
    '<p>Không gắn link trong URL https://staging-store.vneconomics.com/kinh-te-vi-mo hoặc tên miền blockchain.com hay cờ --blockchain.</p>',
    '<p><code>Blockchain</code> và <a href="/lms/DIGM01">Marketing Số</a> đã có sẵn, nên không gắn trùng Marketing Số nữa.</p>',
    '<ul><li>Kết hợp Điểm danh QR và Chứng chỉ NFT trong lớp học hiện đại.</li></ul>',
    '<p>Từ thông dụng như lớp, điểm, bài, nhóm không bao giờ bị bắt nhầm &amp; không cắt ngang entity.</p>',
  ].join('\n');

  const res = autoLinkHtml(html, trie, {
    selfPath: '/lms/ECOM01',
    maxLinks: 4,
    maxPerParagraph: 2,
  });

  // Headings, <strong>, <code> must stay completely untouched
  assert.ok(res.html.includes('<h2>Kinh tế Vĩ mô và Thương mại Điện tử</h2>'));
  assert.ok(res.html.includes('<strong>Kinh tế Vĩ mô:</strong>'));
  assert.ok(res.html.includes('<code>Blockchain</code>'));

  // URLs, domains, CLI flags must NOT be linked
  assert.ok(res.html.includes('https://staging-store.vneconomics.com/kinh-te-vi-mo'));
  assert.ok(res.html.includes('blockchain.com'));
  assert.ok(res.html.includes('--blockchain'));

  // Pre-existing /lms/DIGM01 must NOT be duplicated
  const digmMatches = res.html.match(/\/lms\/DIGM01/g) || [];
  assert.equal(digmMatches.length, 1);

  // Links inserted within budget and never self-link /lms/ECOM01
  assert.ok(res.linksInserted >= 2 && res.linksInserted <= 4);
  assert.ok(!res.targets.includes('/lms/ECOM01'));
  assert.ok(res.html.includes('data-internal-link="true"'));
  assert.ok(res.html.includes('&amp;'));
});

test('Layer 1: Longest-Match-First Trie prefers longer phrase and enforces First-Occurrence-Only & No Self-Link', () => {
  const trie = getSiteLexiconTrie('en');
  const budget = createLinkBudget('/lms/MACRO1', 3, 2);
  const segs = autoLinkPlainText(
    'Macroeconomics is self-linked so skipped. Study Microeconomics, Digital Marketing, and Microeconomics again.',
    trie,
    budget,
  );

  const links = segs.filter((s) => s.type === 'link');
  // Macroeconomics skipped (selfPath), Microeconomics linked once, Digital Marketing linked once
  assert.equal(links.length, 2);
  assert.deepEqual(
    links.map((l) => l.href),
    ['/lms/MICRO1', '/lms/DIGM01'],
  );
  // Verbatim text preserved
  assert.equal(links[0].label, 'Microeconomics');
  assert.equal(links[1].label, 'Digital Marketing');
});

test('Canonical path normalizer resolves legacy aliases so engine never emits 301 links', () => {
  for (const [alias, target] of Object.entries(ROUTE_ALIASES)) {
    assert.equal(canonicalizeInternalPath(alias), target);
  }
  assert.equal(canonicalizeInternalPath('/lms/macro1/'), '/lms/MACRO1');
  assert.equal(canonicalizeInternalPath('https://staging-store.vneconomics.com/huong-dan?x=1#faq'), '/huong-dan');
});

// ---------------------------------------------------------------------------
// Group 2: Strict Trilingual Purity (vi / en / zh)
// ---------------------------------------------------------------------------

test('Layer 1 & 2: Trilingual lexicon is 100% language-pure across vi, en, and zh', () => {
  const nodes = getStaticSiteNodes();
  for (const lang of ['vi', 'en', 'zh'] as const) {
    const entries = buildEntityLexicon(nodes, lang, STRATEGIC_CONCEPTS_BY_LANG[lang]);
    assert.ok(entries.length >= 40, `Expected >= 40 lexicon entries for ${lang}, got ${entries.length}`);
    for (const e of entries) {
      assert.ok(
        isTermLanguagePure(e.term, lang),
        `Lexicon term "${e.term}" failed purity check for ${lang}`,
      );
    }
    const trie = buildLexiconTrie(entries);
    assert.equal(trie.entryCount, entries.length);
  }
});

// ---------------------------------------------------------------------------
// Group 3: Balanced Graph Invariants, Sitemap Parity & 100% Determinism
// ---------------------------------------------------------------------------

test('Layer 2 & 3: Balanced graph has 0 broken links, 0 self-links, 0 orphans, minInDegree >= 2, and is 100% deterministic', () => {
  const sitemapXml = fs.readFileSync('public/sitemap.xml', 'utf8');
  const sitemapPaths = new Set(
    Array.from(sitemapXml.matchAll(/<loc>([^<]+)<\/loc>/g)).map((m) =>
      canonicalizeInternalPath(m[1]),
    ),
  );

  const nodes = getStaticSiteNodes();
  const graphA = buildBalancedInternalLinkGraph(nodes, {
    kPerSilo: { HUB: 4, TOOL: 4, COURSE: 4, MINIGAME: 4 },
    crossSiloK: 2,
    minInDegree: 3,
    lambda: 2.1,
  });
  const graphB = buildBalancedInternalLinkGraph(nodes, {
    kPerSilo: { HUB: 4, TOOL: 4, COURSE: 4, MINIGAME: 4 },
    crossSiloK: 2,
    minInDegree: 3,
    lambda: 2.1,
  });

  // 100% deterministic across repeated runs
  assert.deepEqual(graphA, graphB);

  // Zero orphans & healthy balanced in-degree
  assert.equal(graphA.stats.orphanCount, 0);
  assert.ok(graphA.stats.minInDegree >= 2, `Expected minInDegree >= 2, got ${graphA.stats.minInDegree}`);

  // Every sitemap URL exists in graph and has incoming links
  for (const sp of sitemapPaths) {
    assert.ok(graphA.edges[sp], `Sitemap path ${sp} missing from graph`);
    assert.ok((graphA.inDegree[sp] || 0) >= 2, `Sitemap path ${sp} has low inDegree: ${graphA.inDegree[sp]}`);
  }

  // Zero self-links, zero broken targets, zero alias targets
  const aliasSet = new Set(Object.keys(ROUTE_ALIASES));
  for (const [src, recs] of Object.entries(graphA.edges)) {
    for (const r of [...recs, ...(graphA.crossSilo[src] || [])]) {
      assert.notEqual(r.path, src, `Self-link on ${src}`);
      assert.ok(!aliasSet.has(r.path.toLowerCase()), `Alias target ${r.path} on ${src}`);
      assert.ok(sitemapPaths.has(r.path), `Broken target ${r.path} not in sitemap.xml`);
    }
  }
});

// ---------------------------------------------------------------------------
// Group 4: Future Content Scalability Test (Zero Manual Config)
// ---------------------------------------------------------------------------

test('Future scalability: adding a brand-new niche course and minigame automatically receives outgoing AND >= 2 incoming links', () => {
  const baseNodes = getStaticSiteNodes();
  const futureNodes: InternalLinkNode[] = [
    ...baseNodes,
    {
      path: '/lms/QUAN01',
      silo: 'COURSE',
      group: 'DIGITAL_TECH',
      title: {
        vi: 'Tính toán Lượng tử trong Tài chính (QUAN01)',
        en: 'Quantum Computing in Finance (QUAN01)',
        zh: '金融量子计算 (QUAN01)',
      },
      description: {
        vi: 'Ứng dụng thuật toán lượng tử tối ưu danh mục đầu tư, mô phỏng rủi ro tài chính và mật mã học hậu lượng tử.',
        en: 'Applying quantum algorithms to portfolio optimization, financial risk simulation, and post-quantum cryptography.',
        zh: '应用量子算法进行投资组合优化、金融风险模拟与后量子密码学。',
      },
      tags: ['lms', 'course', 'digital_tech', 'quantum', 'fintech', 'risk'],
      quality: 0.7,
    },
    {
      path: '/minigame/nhay-bao-bo',
      silo: 'MINIGAME',
      group: 'VIETNAM',
      title: {
        vi: 'Nhảy Bao Bố Học Đường',
        en: 'Campus Sack Race',
        zh: '校园袋鼠跳比赛',
      },
      description: {
        vi: 'Trò chơi dân gian nhảy bao bố chọn ngẫu nhiên sinh viên lên bảng cực vui.',
        en: 'Traditional folk sack race minigame to randomly pick students in class.',
        zh: '传统民俗袋鼠跳小游戏，趣味随机抽取课堂同学。',
      },
      tags: ['minigame', 'classroom', 'vietnam', 'folk', 'race'],
      quality: 0.7,
    },
  ];

  const graph = buildBalancedInternalLinkGraph(futureNodes, {
    kPerSilo: { HUB: 4, TOOL: 4, COURSE: 4, MINIGAME: 4 },
    crossSiloK: 2,
    minInDegree: 3,
    lambda: 2.1,
  });

  // New niche course gets 4 related courses + 2 cross-silo bridges AND >= 3 incoming links from existing pages
  assert.equal(graph.edges['/lms/QUAN01'].length, 4);
  assert.equal(graph.crossSilo['/lms/QUAN01'].length, 2);
  assert.ok(graph.inDegree['/lms/QUAN01'] >= 3, `Expected >= 3 incoming links for future course, got ${graph.inDegree['/lms/QUAN01']}`);

  // New minigame gets 4 related minigames + 2 cross-silo bridges AND >= 3 incoming links
  assert.equal(graph.edges['/minigame/nhay-bao-bo'].length, 4);
  assert.equal(graph.crossSilo['/minigame/nhay-bao-bo'].length, 2);
  assert.ok(graph.inDegree['/minigame/nhay-bao-bo'] >= 3, `Expected >= 3 incoming links for future minigame, got ${graph.inDegree['/minigame/nhay-bao-bo']}`);

  // Runtime dynamic course merging via getSiteBalancedGraph also works seamlessly
  const merged = buildSiteInternalLinkNodes([
    {
      id: 'pub_future_esg',
      ownerId: 'MASTER_ADMIN',
      courseId: 'ESG101',
      title: 'Kinh tế Tuần hoàn & Báo cáo ESG (ESG101)',
      description: 'Quản trị phát triển bền vững, tín chỉ carbon và chuẩn báo cáo ESG cho doanh nghiệp Việt Nam.',
      semester: '3 Tín chỉ • Miễn phí',
      joinCode: 'ESGM01',
      coverTheme: 'emerald',
      enrollmentMode: 'OPEN_CATALOG',
      status: 'PUBLISHED',
      allowQa: true,
      createdAt: '2026-12-29T00:00:00.000Z',
      updatedAt: '2026-12-29T00:00:00.000Z',
      modulesCount: 5,
      itemsCount: 20,
      studentsCount: 0,
      enrolled: false,
    },
  ]);
  assert.ok(merged.some((n) => n.path === '/lms/ESGM01'));
  const { graph: dynGraph } = getSiteBalancedGraph([
    {
      id: 'pub_future_esg',
      ownerId: 'MASTER_ADMIN',
      courseId: 'ESG101',
      title: 'Kinh tế Tuần hoàn & Báo cáo ESG (ESG101)',
      description: 'Quản trị phát triển bền vững, tín chỉ carbon và chuẩn báo cáo ESG cho doanh nghiệp Việt Nam.',
      semester: '3 Tín chỉ • Miễn phí',
      joinCode: 'ESGM01',
      coverTheme: 'emerald',
      enrollmentMode: 'OPEN_CATALOG',
      status: 'PUBLISHED',
      allowQa: true,
      createdAt: '2026-12-29T00:00:00.000Z',
      updatedAt: '2026-12-29T00:00:00.000Z',
      modulesCount: 5,
      itemsCount: 20,
      studentsCount: 0,
      enrolled: false,
    },
  ]);
  assert.ok(dynGraph.inDegree['/lms/ESGM01'] >= 3);
  assert.equal(dynGraph.edges['/lms/ESGM01'].length, 4);
});
