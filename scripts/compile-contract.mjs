/**
 * Biên dịch contracts/VNELmsCredential.sol thành src/data/vneLmsCredentialContract.ts.
 * Chỉ cần chạy lại khi sửa hợp đồng:
 *   npm install --no-save solc@0.8.31 && node scripts/compile-contract.mjs
 */
import { createHash } from 'node:crypto';
import { readFileSync, writeFileSync } from 'node:fs';
import { createRequire } from 'node:module';

const root = new URL('../', import.meta.url);
const require = createRequire(process.env.SOLC_FROM || import.meta.url);
const solc = require('solc');
const source = readFileSync(new URL('contracts/VNELmsCredential.sol', root), 'utf8').replace(/\r\n/g, '\n');
const out = JSON.parse(
  solc.compile(
    JSON.stringify({
      language: 'Solidity',
      sources: { 'VNELmsCredential.sol': { content: source } },
      settings: {
        optimizer: { enabled: true, runs: 200 },
        evmVersion: 'paris',
        outputSelection: { '*': { '*': ['abi', 'evm.bytecode.object'] } },
      },
    }),
  ),
);
for (const e of out.errors ?? []) console.error(e.formattedMessage);
if ((out.errors ?? []).some((e) => e.severity === 'error')) process.exit(1);
const c = out.contracts['VNELmsCredential.sol'].VNELmsCredential;
writeFileSync(
  new URL('src/data/vneLmsCredentialContract.ts', root),
  `// Tệp do scripts/compile-contract.mjs sinh ra, không sửa tay.
// solc ${solc.version()}, optimizer 200, evmVersion paris.
export const VNE_LMS_CREDENTIAL_SOURCE_SHA256 = '${createHash('sha256').update(source).digest('hex')}';

export const VNE_LMS_CREDENTIAL_ABI = ${JSON.stringify(c.abi)} as const;

export const VNE_LMS_CREDENTIAL_BYTECODE =
  '0x${c.evm.bytecode.object}' as const;
`,
);
console.log(`OK: ${c.evm.bytecode.object.length / 2} byte`);
