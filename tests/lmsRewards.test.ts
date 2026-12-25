import test from 'node:test';
import assert from 'node:assert/strict';
import { createHash } from 'node:crypto';
import { readFileSync } from 'node:fs';
import { toFunctionSelector } from 'viem';
import { VNE_LMS_CREDENTIAL_ABI, VNE_LMS_CREDENTIAL_SOURCE_SHA256 } from '../src/data/vneLmsCredentialContract.ts';
import type { LmsCredential, LmsCredentialCandidate, LmsNftSettings } from '../src/types/lmsRewards.ts';
import type { LmsItem, LmsProgressRecord } from '../src/types/lms.ts';
import { computeCourseBadges, computeWeightedCourseGrade } from '../src/utils/lmsHelpers.ts';
import { LMS_BADGE_NAMES, LMS_TIER_THRESHOLDS, NFT_BATCH_SIZE, NFT_NETWORKS, listMintable, tierProgress } from '../src/utils/lmsRewards.ts';

const php = readFileSync('api/lms_credentials.php', 'utf8');
const contract = readFileSync('contracts/VNELmsCredential.sol', 'utf8');

test('Điều kiện cấp chứng chỉ và huy hiệu: giao diện khớp bộ ca dùng chung với máy chủ PHP', () => {
  const cases = JSON.parse(readFileSync('tests/fixtures/lms_credentials_cases.json', 'utf8'));
  assert.ok(cases.length >= 5);
  for (const c of cases) {
    const map = Object.fromEntries(c.progress.map((p: LmsProgressRecord) => [p.itemId, p]));
    const g = computeWeightedCourseGrade(c.items as LmsItem[], map, c.syllabus);
    assert.deepEqual(
      {
        completionPercent: g.completionPercent,
        score10: g.weightedScore10,
        letterGrade: g.letterGrade,
        certificateEligible: g.certificateEligible,
        badges: computeCourseBadges(c.items as LmsItem[], map).filter((b) => b.earned).map((b) => b.id),
      },
      c.expected,
      c.name,
    );
  }
});

test('Tên huy hiệu, hạng điểm, mạng và cỡ lô khớp giữa TypeScript, PHP và hợp đồng', () => {
  for (const b of computeCourseBadges([], {})) {
    assert.deepEqual(LMS_BADGE_NAMES[b.id as keyof typeof LMS_BADGE_NAMES], b.title);
    assert.ok(php.includes(`'${b.id}' => '${b.title.vi}'`), b.id);
  }
  assert.ok(readFileSync('api/lms_points.php', 'utf8').includes(`LMS_POINTS_TIERS = [${LMS_TIER_THRESHOLDS.join(', ')}]`));
  for (const n of Object.values(NFT_NETWORKS)) assert.ok(php.includes(`'chainId' => ${n.chainId}`));
  assert.ok(php.includes(`LMS_NFT_BATCH = ${NFT_BATCH_SIZE};`));
  assert.ok(contract.includes(`MAX_BATCH = ${NFT_BATCH_SIZE};`));
});

test('Mã hợp đồng đã biên dịch đúng với tệp nguồn, PHP gọi đúng hàm', () => {
  assert.equal(createHash('sha256').update(contract.replace(/\r\n/g, '\n')).digest('hex'), VNE_LMS_CREDENTIAL_SOURCE_SHA256, 'Chạy lại node scripts/compile-contract.mjs');
  for (const name of ['CREDENTIAL_VERSION', 'owner', 'statusOf']) {
    const fn = VNE_LMS_CREDENTIAL_ABI.find((x) => x.type === 'function' && x.name === name);
    assert.ok(fn && fn.type === 'function' && php.includes(`'${toFunctionSelector(fn)}'`), name);
  }
});

test('Tiến độ lên hạng', () => {
  assert.deepEqual(tierProgress(45, 1), { percent: 50, missing: 45 });
  assert.deepEqual(tierProgress(300, 3), { percent: 50, missing: 100 });
  assert.deepEqual(tierProgress(900, 4), { percent: 100, missing: 0 });
});

test('Chỉ đưa lên chuỗi hồ sơ còn hiệu lực, có ví, chưa có trên hợp đồng hiện tại', () => {
  const settings: LmsNftSettings = { network: 'sepolia', contract: '0xnew', owner: '', updatedAt: '' };
  const students = [{ studentId: 'a', wallet: '0xa' }, { studentId: 'b', wallet: '' }] as LmsCredentialCandidate[];
  const cred = (code: string, o: Partial<LmsCredential> = {}) =>
    ({ code, studentId: 'a', status: 'ISSUED', chainStatus: 'NONE', network: '', contract: '', proof: 'p', ...o }) as LmsCredential;
  const list = [
    cred('ok'),
    cred('no-wallet', { studentId: 'b' }),
    cred('revoked', { status: 'REVOKED' }),
    cred('pending', { chainStatus: 'PENDING' }),
    cred('here', { chainStatus: 'MINTED', network: 'sepolia', contract: '0xnew' }),
    cred('old-contract', { chainStatus: 'MINTED', network: 'sepolia', contract: '0xold' }),
  ];
  assert.deepEqual(listMintable(list, students, settings).map((m) => m.code), ['ok', 'old-contract']);
  assert.deepEqual(listMintable(list, students, null), []);
});
