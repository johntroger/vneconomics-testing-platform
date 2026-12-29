#!/usr/bin/env node
/**
 * Layer 3 Automated Internal Link Graph Audit & CI Gate
 *
 * Verifies 100% of URLs in `public/sitemap.xml` against the Two-Layer Hybrid Engine:
 *   1. Broken / 404 internal links === 0
 *   2. Redirect / Alias targets (301) === 0
 *   3. Self-links === 0
 *   4. Orphan pages (in-degree = 0) === 0
 *   5. Balanced in-degree distribution (minInDegree >= 2)
 *   6. Trilingual lexicon purity across vi / en / zh === 0 leaks
 */

import fs from 'node:fs';
import path from 'node:path';
import {
  getSiteBalancedGraph,
  getSiteLexiconTrie,
  getStaticSiteNodes,
  STRATEGIC_CONCEPTS_BY_LANG,
} from '../src/utils/internalLinkCatalog.ts';
import {
  buildEntityLexicon,
  canonicalizeInternalPath,
  isTermLanguagePure,
  ROUTE_ALIASES,
} from '../src/utils/internalLinkEngine.ts';

const SITEMAP_PATH = path.join(process.cwd(), 'public', 'sitemap.xml');

function extractSitemapPaths() {
  const xml = fs.readFileSync(SITEMAP_PATH, 'utf8');
  const locs = Array.from(xml.matchAll(/<loc>([^<]+)<\/loc>/g)).map((m) =>
    canonicalizeInternalPath(m[1]),
  );
  return new Set(locs);
}

function main() {
  const sitemapPaths = extractSitemapPaths();
  const nodes = getStaticSiteNodes();
  const { graph } = getSiteBalancedGraph();

  const errors = [];
  let brokenLinks = 0;
  let aliasLinks = 0;
  let selfLinks = 0;
  let purityViolations = 0;

  const aliasSet = new Set(Object.keys(ROUTE_ALIASES));

  // 1. Check every sitemap URL is represented in the graph
  for (const sp of sitemapPaths) {
    if (!graph.edges[sp]) {
      errors.push(`Sitemap URL missing from internal link graph: ${sp}`);
    }
  }

  // 2. Check all outgoing edges (primary + cross-silo)
  for (const [source, list] of Object.entries(graph.edges)) {
    const allOut = [...list, ...(graph.crossSilo[source] || [])];
    for (const rec of allOut) {
      if (rec.path === source) {
        selfLinks++;
        errors.push(`Self-link detected on ${source}`);
      }
      if (aliasSet.has(rec.path.toLowerCase())) {
        aliasLinks++;
        errors.push(`Redirect alias target ${rec.path} linked from ${source}`);
      }
      if (!sitemapPaths.has(rec.path)) {
        brokenLinks++;
        errors.push(`Broken target ${rec.path} (not in sitemap.xml) linked from ${source}`);
      }
    }
  }

  // 3. Check trilingual lexicon purity and target validity
  for (const lang of ['vi', 'en', 'zh']) {
    const lexicon = buildEntityLexicon(nodes, lang, STRATEGIC_CONCEPTS_BY_LANG[lang]);
    getSiteLexiconTrie(lang); // verify trie builds cleanly
    for (const entry of lexicon) {
      if (!isTermLanguagePure(entry.term, lang)) {
        purityViolations++;
        errors.push(`Lexicon purity violation (${lang}): "${entry.term}" -> ${entry.href}`);
      }
      if (!sitemapPaths.has(entry.href)) {
        brokenLinks++;
        errors.push(`Lexicon broken target (${lang}): "${entry.term}" -> ${entry.href}`);
      }
    }
  }

  // 4. Check zero-orphan & in-degree balance
  const orphanPages = Array.from(sitemapPaths).filter((p) => (graph.inDegree[p] || 0) === 0);
  if (orphanPages.length > 0) {
    errors.push(`Orphan pages (inDegree=0): ${orphanPages.join(', ')}`);
  }
  if (graph.stats.minInDegree < 2) {
    errors.push(`minInDegree too low: ${graph.stats.minInDegree} (expected >= 2)`);
  }

  console.log('=== VNEconomics Internal Link Graph Audit (Layer 3) ===');
  console.log(`Sitemap URLs        : ${sitemapPaths.size}`);
  console.log(`Graph Nodes         : ${graph.stats.nodeCount}`);
  console.log(`Primary Edges       : ${graph.stats.edgeCount}`);
  console.log(`Cross-Silo Bridges  : ${graph.stats.crossSiloCount}`);
  console.log(
    `In-Degree (min/med/max): ${graph.stats.minInDegree} / ${graph.stats.medianInDegree} / ${graph.stats.maxInDegree}`,
  );
  console.log(`Broken Links        : ${brokenLinks}`);
  console.log(`Alias (301) Links   : ${aliasLinks}`);
  console.log(`Self-Links          : ${selfLinks}`);
  console.log(`Orphan Pages        : ${orphanPages.length}`);
  console.log(`Purity Violations   : ${purityViolations}`);

  if (errors.length > 0) {
    console.error('\n[AUDIT FAILED]');
    for (const e of errors.slice(0, 25)) {
      console.error(`  - ${e}`);
    }
    process.exit(1);
  }

  console.log('\n[AUDIT PASSED] 0 broken, 0 alias, 0 self-links, 0 orphans, 100% trilingual purity.');
}

main();
