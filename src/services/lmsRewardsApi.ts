import { apiRequestDetailed } from './apiClient.ts';
import { buildAdminHeaders, buildStudentHeaders } from './lmsApi.ts';
import { connectWallet } from './lmsNftWallet.ts';
import type { LmsCredentialBoard, LmsCredentialCheck, LmsNftNetwork, LmsNftSettings, LmsStudentRewards } from '../types/lmsRewards.ts';
import { tx } from '../i18n/i18nService.ts';

export type ApiResult<T> = { ok: true; data: T } | { ok: false; error: string };

async function call<T>(action: string, headers: Record<string, string>, body?: unknown, query = ''): Promise<ApiResult<T>> {
  const res = await apiRequestDetailed<T & { ok?: boolean }>(`/api/lms.php?action=${action}${query}`, {
    headers,
    ...(body === undefined ? {} : { method: 'POST', body: JSON.stringify(body) }),
  });
  if (res.ok && res.data?.ok) return { ok: true, data: res.data };
  return { ok: false, error: res.error || tx({ vi: 'Không kết nối được máy chủ.', en: 'Could not reach the server.', zh: '无法连接服务器。' }) };
}

type RewardsReply = LmsStudentRewards & { pointsAwarded: number };
export const fetchStudentRewards = () => call<RewardsReply>('student_rewards', buildStudentHeaders());
export const studentCheckIn = () => call<RewardsReply>('student_checkin', buildStudentHeaders(), {});
export const studentSetWallet = (address: string) => call<RewardsReply>('student_set_wallet', buildStudentHeaders(), { address });
/** Hỏi ví trên trình duyệt rồi lưu địa chỉ. Ném lỗi khi ví từ chối. */
export const linkBrowserWallet = async () => studentSetWallet(await connectWallet());

export const fetchCredentialBoard = (classId: string) =>
  call<LmsCredentialBoard>('nft_class', buildAdminHeaders(), undefined, `&classId=${encodeURIComponent(classId)}`);
export const issueCredentials = (classId: string, items: { studentId: string; badgeId: string }[]) =>
  call<LmsCredentialBoard>('nft_issue', buildAdminHeaders(), { classId, items });
export const markCredentialsSent = (classId: string, codes: string[], txHash: string) =>
  call<LmsCredentialBoard>('nft_mark_sent', buildAdminHeaders(), { classId, codes, txHash });
export const syncCredentials = (classId: string) => call<LmsCredentialBoard>('nft_sync', buildAdminHeaders(), { classId });
export const revokeCredential = (classId: string, code: string, reason: string) =>
  call<LmsCredentialBoard>('nft_revoke', buildAdminHeaders(), { classId, code, reason });
export const saveNftContract = (network: LmsNftNetwork, contract: string) =>
  call<{ settings: LmsNftSettings }>('nft_save_contract', buildAdminHeaders(), { network, contract });

export const verifyCredential = (code: string) =>
  call<LmsCredentialCheck>('nft_verify', {}, undefined, `&code=${encodeURIComponent(code)}`);
