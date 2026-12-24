/** Phần thuần của điểm VNE và chứng chỉ NFT: hạng điểm, mạng, điều kiện đưa lên chuỗi. Không gọi mạng. */
import type { LmsBadgeId, LmsCredential, LmsCredentialCandidate, LmsNftNetwork, LmsNftSettings } from '../types/lmsRewards.ts';

/** Phải khớp LMS_POINTS_TIERS trong api/lms_points.php. */
export const LMS_TIER_THRESHOLDS = [0, 90, 200, 400] as const;
export const LMS_TIER_TITLES = [
  { vi: 'Tân binh Kinh tế số', en: 'Digital Economy Learner', zh: '数字经济新手' },
  { vi: 'Nhà Phân tích Trẻ', en: 'Junior Macro Analyst', zh: '初级宏观分析师' },
  { vi: 'Chuyên gia Tài sản số', en: 'Digital Asset Strategist', zh: '数字资产策略师' },
  { vi: 'Kiến trúc sư Kinh tế số', en: 'Digital Economy Architect', zh: '数字经济架构师' },
] as const;

/** Phần trăm đi tới hạng kế tiếp và số điểm còn thiếu; hạng cao nhất trả về 100 và 0. */
export function tierProgress(total: number, tier: number): { percent: number; missing: number } {
  const from = LMS_TIER_THRESHOLDS[tier - 1] ?? 0;
  const to = LMS_TIER_THRESHOLDS[tier];
  if (to === undefined) return { percent: 100, missing: 0 };
  return { percent: Math.max(0, Math.min(100, Math.round(((total - from) / (to - from)) * 100))), missing: Math.max(0, to - total) };
}

export const LMS_BADGE_NAMES: Record<LmsBadgeId, { vi: string; en: string; zh: string }> = {
  starter: { vi: 'Khởi hành', en: 'First Step', zh: '迈出第一步' },
  quiz_ace: { vi: 'Cao thủ Quiz', en: 'Quiz Ace', zh: '测验达人' },
  flashcard_master: { vi: 'Siêu trí nhớ', en: 'Card Master', zh: '闪卡大师' },
  halfway: { vi: 'Nửa chặng đường', en: 'Halfway Hero', zh: '半程冲刺' },
  completer: { vi: 'Chinh phục 100%', en: 'Course Finisher', zh: '全勤通关' },
};

export interface NftNetworkMeta {
  id: LmsNftNetwork;
  name: string;
  chainId: number;
  rpcUrl: string;
  explorer: string;
  faucet: string;
}
export const NFT_NETWORKS: Record<LmsNftNetwork, NftNetworkMeta> = {
  sepolia: { id: 'sepolia', name: 'Ethereum Sepolia', chainId: 11155111, rpcUrl: 'https://ethereum-sepolia-rpc.publicnode.com', explorer: 'https://sepolia.etherscan.io', faucet: 'https://cloud.google.com/application/web3/faucet/ethereum/sepolia' },
  base: { id: 'base', name: 'Base Sepolia', chainId: 84532, rpcUrl: 'https://sepolia.base.org', explorer: 'https://sepolia.basescan.org', faucet: 'https://docs.base.org/base-chain/network-information/network-faucets' },
};

/** Địa chỉ metadata ghi vào hợp đồng lúc tạo; chủ hợp đồng đổi được bằng setBaseURI khi trang đổi tên miền. */
export const NFT_METADATA_BASE = 'https://staging-store.vneconomics.com/api/lms.php?action=nft_metadata&code=';
/** Phải khớp MAX_BATCH trong hợp đồng và LMS_NFT_BATCH trong PHP. */
export const NFT_BATCH_SIZE = 50;

export const shortHex = (s: string, head = 6, tail = 4): string => (s.length > head + tail + 1 ? `${s.slice(0, head)}…${s.slice(-tail)}` : s);
export const verifyUrl = (code: string, origin: string): string => `${origin}/verify/${code}`;
export const tokenUrl = (net: NftNetworkMeta, contract: string, tokenId: string): string => `${net.explorer}/token/${contract}?a=${tokenId}`;
export const artUrl = (code: string): string => `/api/lms.php?action=nft_art&code=${encodeURIComponent(code)}`;

/** Đã có trên đúng hợp đồng đang dùng. Khi đổi hợp đồng, hồ sơ cũ trở lại trạng thái chờ đưa lên chuỗi. */
export const isOnCurrentContract = (c: LmsCredential, s: LmsNftSettings): boolean =>
  c.chainStatus === 'MINTED' && c.network === s.network && c.contract === s.contract;

export interface MintableCredential {
  code: string;
  proof: string;
  to: string;
}
/** Hồ sơ còn hiệu lực, sinh viên đã khai ví, chưa có trên hợp đồng hiện tại và không có giao dịch đang chờ. */
export function listMintable(creds: LmsCredential[], students: LmsCredentialCandidate[], settings: LmsNftSettings | null): MintableCredential[] {
  if (!settings) return [];
  const wallets = new Map(students.map((s) => [s.studentId, s.wallet]));
  return creds
    .filter((c) => c.status === 'ISSUED' && c.chainStatus !== 'PENDING' && !isOnCurrentContract(c, settings) && Boolean(wallets.get(c.studentId)))
    .map((c) => ({ code: c.code, proof: c.proof, to: wallets.get(c.studentId) as string }));
}
