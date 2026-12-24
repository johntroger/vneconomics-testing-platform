import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { Award, Blocks, CheckCircle2, ExternalLink, Loader2, RefreshCw, ShieldAlert, Wallet } from 'lucide-react';
import { useTranslation } from '../../i18n';
import {
  fetchCredentialBoard,
  issueCredentials,
  markCredentialsSent,
  revokeCredential,
  saveNftContract,
  syncCredentials,
  type ApiResult,
} from '../../services/lmsRewardsApi';
import { deployCredentialContract, sendIssueBatch, sendRevoke, waitForReceipt, walletErrorText } from '../../services/lmsNftWallet';
import type { LmsBadgeId, LmsCredential, LmsCredentialBoard, LmsNftNetwork } from '../../types/lmsRewards';
import { LMS_BADGE_NAMES, NFT_BATCH_SIZE, NFT_NETWORKS, listMintable, shortHex, tokenUrl } from '../../utils/lmsRewards';

const keyOf = (studentId: string, badgeId: string) => `${studentId}|${badgeId}`;
const pause = (ms: number) => new Promise((done) => window.setTimeout(done, ms));

/** Mục "Chứng chỉ NFT" trong một lớp LMS: khai báo hợp đồng, duyệt cấp, đưa lên blockchain, thu hồi. */
export const LmsCredentialsTab: React.FC<{ classId: string }> = ({ classId }) => {
  const { tx } = useTranslation();
  const [board, setBoard] = useState<LmsCredentialBoard | null>(null);
  const [error, setError] = useState('');
  const [notice, setNotice] = useState('');
  const [busy, setBusy] = useState('');
  const [selected, setSelected] = useState<Set<string>>(new Set());
  const [network, setNetwork] = useState<LmsNftNetwork>('sepolia');
  const [contractInput, setContractInput] = useState('');
  const [setupOpen, setSetupOpen] = useState(false);
  const [revoking, setRevoking] = useState<{ cred: LmsCredential; reason: string; webOnly: boolean } | null>(null);

  const apply = useCallback((r: ApiResult<LmsCredentialBoard>): LmsCredentialBoard | null => {
    if (r.ok) {
      setBoard(r.data);
      return r.data;
    }
    setError(r.error);
    return null;
  }, []);

  useEffect(() => {
    setBoard(null);
    setSelected(new Set());
    setError('');
    setNotice('');
    void fetchCredentialBoard(classId).then(async (r) => {
      const b = apply(r);
      if (b?.settings && b.credentials.some((c) => c.chainStatus === 'PENDING')) apply(await syncCredentials(classId));
    });
  }, [classId, apply]);

  const issuedKeys = useMemo(
    () => new Map((board?.credentials ?? []).filter((c) => c.status === 'ISSUED').map((c) => [keyOf(c.studentId, c.badgeId), c])),
    [board],
  );
  const mintable = useMemo(() => (board ? listMintable(board.credentials, board.students, board.settings) : []), [board]);

  const run = async (name: string, job: () => Promise<void>) => {
    setBusy(name);
    setError('');
    setNotice('');
    try {
      await job();
    } catch (err) {
      setError(walletErrorText(err));
    }
    setBusy('');
  };

  if (!board) {
    return (
      <div className="p-8 bg-white rounded-2xl border border-slate-200 text-center text-xs text-ink-600">
        {error || <Loader2 className="w-4 h-4 animate-spin mx-auto" />}
      </div>
    );
  }

  const settings = board.settings;
  const net = settings ? NFT_NETWORKS[settings.network] : null;
  const notConfirmed = (hash: string) =>
    tx({
      vi: `Mạng chưa xác nhận giao dịch ${shortHex(hash)}. Hãy đợi vài phút rồi bấm "Đối chiếu blockchain".`,
      en: `Transaction ${shortHex(hash)} is not confirmed yet. Wait a few minutes, then press "Check blockchain".`,
      zh: `交易 ${shortHex(hash)} 尚未确认。请等待几分钟后点击“核对区块链”。`,
    });

  const saveContract = async (address: string, tries = 1) => {
    let r = await saveNftContract(network, address);
    // Nút mà máy chủ hỏi có thể chậm hơn ví vài giây sau khi vừa tạo hợp đồng
    for (let i = 1; !r.ok && i < tries; i++) {
      await pause(4000);
      r = await saveNftContract(network, address);
    }
    if (!r.ok) throw new Error(r.error);
    apply(await fetchCredentialBoard(classId));
    setSetupOpen(false);
    setNotice(tx({ vi: 'Hợp đồng đã sẵn sàng. Từ giờ bạn cấp được NFT.', en: 'The contract is ready. You can now issue NFTs.', zh: '合约已就绪，现在可以签发 NFT。' }));
  };

  const handleDeploy = () =>
    run('deploy', async () => {
      const hash = await deployCredentialContract(NFT_NETWORKS[network]);
      const receipt = await waitForReceipt(hash);
      if (!receipt) {
        throw new Error(
          tx({
            vi: `Mạng chưa xác nhận giao dịch ${hash}. Khi ví báo xong, hãy sao chép địa chỉ hợp đồng vào ô bên dưới rồi bấm Lưu.`,
            en: `Transaction ${hash} is not confirmed yet. When your wallet shows it is done, paste the contract address below and press Save.`,
            zh: `交易 ${hash} 尚未确认。钱包显示完成后，请将合约地址粘贴到下方并保存。`,
          }),
        );
      }
      if (receipt.status !== '0x1' || !receipt.contractAddress) {
        throw new Error(tx({ vi: 'Mạng từ chối tạo hợp đồng.', en: 'The network rejected the contract.', zh: '网络拒绝了合约部署。' }));
      }
      setContractInput(receipt.contractAddress);
      await saveContract(receipt.contractAddress, 5);
    });

  const handleIssue = () =>
    run('issue', async () => {
      const items = [...selected].map((k) => {
        const [studentId, badgeId] = k.split('|');
        return { studentId, badgeId };
      });
      const b = apply(await issueCredentials(classId, items));
      if (!b) return;
      setSelected(new Set());
      setNotice(
        tx({
          vi: `Đã cấp ${b.issued ?? 0} hồ sơ. Trang xác thực có hiệu lực ngay.`,
          en: `Issued ${b.issued ?? 0}. The verification pages are live now.`,
          zh: `已签发 ${b.issued ?? 0} 项，验证页面即刻生效。`,
        }) +
          (b.skipped
            ? ' ' + tx({ vi: `Bỏ qua ${b.skipped} mục đã cấp hoặc chưa đủ điều kiện.`, en: `Skipped ${b.skipped} already issued or not eligible.`, zh: `跳过 ${b.skipped} 项（已签发或不符合条件）。` })
            : ''),
      );
    });

  const handleMint = () =>
    run('mint', async () => {
      if (!settings || !net) return;
      const now = apply(await syncCredentials(classId));
      if (!now) return;
      const batch = listMintable(now.credentials, now.students, now.settings).slice(0, NFT_BATCH_SIZE);
      if (batch.length === 0) return;
      const hash = await sendIssueBatch(net, settings.contract, batch);
      apply(await markCredentialsSent(classId, batch.map((b) => b.code), hash));
      const receipt = await waitForReceipt(hash);
      if (!receipt) throw new Error(notConfirmed(hash));
      const codes = new Set(batch.map((b) => b.code));
      let minted = 0;
      for (let i = 0; i < 5; i++) {
        const b = apply(await syncCredentials(classId));
        minted = b?.credentials.filter((c) => codes.has(c.code) && c.chainStatus === 'MINTED').length ?? 0;
        if (minted === batch.length || receipt.status !== '0x1') break;
        await pause(4000);
      }
      if (receipt.status !== '0x1') {
        throw new Error(tx({ vi: 'Mạng từ chối giao dịch, chưa có NFT nào được cấp.', en: 'The network rejected the transaction. No NFT was issued.', zh: '网络拒绝了交易，未签发任何 NFT。' }));
      }
      if (minted < batch.length) throw new Error(notConfirmed(hash));
      setNotice(tx({ vi: `Đã đưa ${minted} NFT vào ví sinh viên.`, en: `${minted} NFTs are in the students' wallets.`, zh: `已将 ${minted} 个 NFT 发送至学生钱包。` }));
    });

  const handleSync = () =>
    run('sync', async () => {
      const b = apply(await syncCredentials(classId));
      if (b && b.chainReachable === false) {
        throw new Error(tx({ vi: 'Chưa đọc được blockchain. Hãy thử lại sau ít phút.', en: 'Could not read the blockchain. Try again in a few minutes.', zh: '暂时无法读取区块链，请几分钟后重试。' }));
      }
    });

  const handleRevoke = () =>
    run('revoke', async () => {
      if (!revoking) return;
      const { cred, reason, webOnly } = revoking;
      if (cred.chainStatus === 'MINTED' && cred.network && !webOnly) {
        const hash = await sendRevoke(NFT_NETWORKS[cred.network], cred.contract, cred.proof);
        const receipt = await waitForReceipt(hash);
        if (!receipt || receipt.status !== '0x1') throw new Error(notConfirmed(hash));
      }
      if (apply(await revokeCredential(classId, cred.code, reason))) setRevoking(null);
    });

  const toggle = (k: string) =>
    setSelected((prev) => {
      const next = new Set(prev);
      if (!next.delete(k)) next.add(k);
      return next;
    });
  const selectAll = (kind: 'CERT' | 'BADGE') =>
    setSelected((prev) => {
      const next = new Set(prev);
      for (const s of board.students) {
        const ids: string[] = kind === 'CERT' ? (s.certificateEligible ? [''] : []) : s.badges;
        ids.map((b) => keyOf(s.studentId, b)).filter((k) => !issuedKeys.has(k)).forEach((k) => next.add(k));
      }
      return next;
    });

  const chip = (studentId: string, badgeId: LmsBadgeId | '', label: string) => {
    const k = keyOf(studentId, badgeId);
    if (issuedKeys.has(k)) {
      return (
        <span key={k} className="px-2 py-1 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 text-[11px] font-bold inline-flex items-center gap-1">
          <CheckCircle2 className="w-3 h-3" /> {label}
        </span>
      );
    }
    return (
      <label key={k} className={`px-2 py-1 rounded-lg border text-[11px] font-bold inline-flex items-center gap-1.5 cursor-pointer ${selected.has(k) ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-ink-700 border-slate-300'}`}>
        <input type="checkbox" checked={selected.has(k)} onChange={() => toggle(k)} className="w-3 h-3" />
        {label}
      </label>
    );
  };

  const certLabel = tx({ vi: 'Chứng chỉ', en: 'Certificate', zh: '证书' });
  const spin = <Loader2 className="w-3.5 h-3.5 animate-spin" />;
  const btn = 'px-3.5 py-2 rounded-xl text-xs font-extrabold inline-flex items-center gap-1.5 disabled:opacity-50';

  return (
    <div data-tour="lms-nft-area" className="space-y-4">
      {(error || notice) && (
        <div role="status" className={`p-3 rounded-xl border text-xs font-semibold break-words ${error ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-emerald-50 border-emerald-200 text-emerald-800'}`}>
          {error || notice}
        </div>
      )}

      <section data-tour="lms-nft-contract" className="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200 space-y-3">
        <div className="flex flex-wrap items-center justify-between gap-3">
          <h3 className="text-sm font-extrabold text-ink-900 flex items-center gap-2">
            <Blocks className="w-4 h-4 text-indigo-600" />
            {tx({ vi: 'Hợp đồng NFT', en: 'NFT contract', zh: 'NFT 合约' })}
          </h3>
          {settings && board.canConfigure && (
            <button type="button" onClick={() => setSetupOpen((v) => !v)} className="text-xs font-bold text-indigo-700 hover:underline">
              {tx({ vi: 'Đổi hợp đồng', en: 'Change contract', zh: '更换合约' })}
            </button>
          )}
        </div>
        {settings && net ? (
          <p className="text-xs text-ink-600">
            {net.name}:{' '}
            <a href={`${net.explorer}/address/${settings.contract}`} target="_blank" rel="noreferrer" className="font-mono font-bold text-indigo-700 hover:underline">
              {shortHex(settings.contract, 10, 8)}
            </a>
            {'. '}
            {tx({ vi: 'Ví được quyền cấp:', en: 'Issuing wallet:', zh: '签发钱包：' })} <span className="font-mono">{shortHex(settings.owner)}</span>
          </p>
        ) : (
          <p className="text-xs text-ink-600">
            {board.canConfigure
              ? tx({
                  vi: 'Chưa có hợp đồng. Bạn vẫn cấp được chứng chỉ có trang xác thực; tạo hợp đồng một lần để đưa chúng lên blockchain cho mọi lớp.',
                  en: 'No contract yet. You can already issue certificates with a verification page; create the contract once to put them on the blockchain for every class.',
                  zh: '尚无合约。你已可签发带验证页面的证书；只需创建一次合约，即可为所有班级上链。',
                })
              : tx({
                  vi: 'Quản trị viên chính chưa tạo hợp đồng. Bạn vẫn cấp được chứng chỉ có trang xác thực.',
                  en: 'The main administrator has not created the contract yet. You can still issue certificates with a verification page.',
                  zh: '主管理员尚未创建合约。你仍可签发带验证页面的证书。',
                })}
          </p>
        )}
        {board.canConfigure && (!settings || setupOpen) && (
          <div className="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
            <div className="flex flex-wrap items-center gap-2">
              <select value={network} onChange={(e) => setNetwork(e.target.value as LmsNftNetwork)} aria-label={tx({ vi: 'Mạng', en: 'Network', zh: '网络' })} className="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-bold">
                {Object.values(NFT_NETWORKS).map((n) => (
                  <option key={n.id} value={n.id}>{n.name}</option>
                ))}
              </select>
              <button type="button" onClick={() => void handleDeploy()} disabled={busy !== ''} className={`${btn} bg-indigo-600 hover:bg-indigo-700 text-white`}>
                {busy === 'deploy' ? spin : <Wallet className="w-3.5 h-3.5" />}
                {tx({ vi: 'Tạo hợp đồng bằng ví của tôi', en: 'Create contract with my wallet', zh: '用我的钱包创建合约' })}
              </button>
              <a href={NFT_NETWORKS[network].faucet} target="_blank" rel="noreferrer" className="text-xs font-bold text-indigo-700 hover:underline inline-flex items-center gap-1">
                {tx({ vi: 'Xin ETH thử nghiệm miễn phí', en: 'Get free test ETH', zh: '免费领取测试 ETH' })} <ExternalLink className="w-3 h-3" />
              </a>
            </div>
            <form
              className="flex flex-wrap gap-2"
              onSubmit={(e) => {
                e.preventDefault();
                void run('save', () => saveContract(contractInput.trim()));
              }}
            >
              <input
                value={contractInput}
                onChange={(e) => setContractInput(e.target.value)}
                aria-label={tx({ vi: 'Địa chỉ hợp đồng', en: 'Contract address', zh: '合约地址' })}
                placeholder={tx({ vi: 'Hoặc dán địa chỉ hợp đồng đã tạo 0x...', en: 'Or paste an existing contract address 0x...', zh: '或粘贴已有合约地址 0x...' })}
                className="flex-1 min-w-[220px] px-3 py-2 rounded-xl border border-slate-300 font-mono text-xs"
              />
              <button type="submit" disabled={busy !== '' || !contractInput.trim()} className={`${btn} bg-slate-900 text-white`}>
                {busy === 'save' && spin}
                {tx({ vi: 'Lưu', en: 'Save', zh: '保存' })}
              </button>
            </form>
            {settings && (
              <p className="text-[11px] text-amber-800">
                {tx({
                  vi: 'Đổi hợp đồng không xóa NFT cũ. Các hồ sơ đã cấp sẽ trở lại trạng thái chờ đưa lên hợp đồng mới.',
                  en: 'Changing the contract does not delete old NFTs. Issued records will wait to be minted on the new contract.',
                  zh: '更换合约不会删除旧 NFT。已签发记录将等待在新合约上铸造。',
                })}
              </p>
            )}
          </div>
        )}
      </section>

      <section data-tour="lms-nft-issue" className="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200 space-y-3">
        <div className="flex flex-wrap items-center justify-between gap-3">
          <h3 className="text-sm font-extrabold text-ink-900 flex items-center gap-2">
            <Award className="w-4 h-4 text-amber-500" />
            {tx({ vi: 'Bước 1: Duyệt và cấp', en: 'Step 1: Review and issue', zh: '第 1 步：审核并签发' })}
          </h3>
          <div className="flex flex-wrap items-center gap-2">
            <button type="button" onClick={() => selectAll('CERT')} className={`${btn} bg-slate-100 text-ink-700`}>
              {tx({ vi: 'Chọn mọi chứng chỉ', en: 'Select all certificates', zh: '全选证书' })}
            </button>
            <button type="button" onClick={() => selectAll('BADGE')} className={`${btn} bg-slate-100 text-ink-700`}>
              {tx({ vi: 'Chọn mọi huy hiệu', en: 'Select all badges', zh: '全选徽章' })}
            </button>
            <button type="button" onClick={() => void handleIssue()} disabled={busy !== '' || selected.size === 0} className={`${btn} bg-emerald-600 hover:bg-emerald-700 text-white`}>
              {busy === 'issue' && spin}
              {tx({ vi: `Cấp ${selected.size} mục đã chọn`, en: `Issue ${selected.size} selected`, zh: `签发所选 ${selected.size} 项` })}
            </button>
          </div>
        </div>
        <p className="text-[11px] text-ink-500">
          {tx({
            vi: 'Chỉ hiện các mục sinh viên đã đủ điều kiện. Điểm quiz do trình duyệt của sinh viên gửi về, nên hãy xem lại trước khi cấp.',
            en: 'Only items the student qualifies for are shown. Quiz scores are reported by the student\'s browser, so review them before issuing.',
            zh: '仅显示学生已达标的项目。测验成绩由学生浏览器上报，请在签发前核查。',
          })}
        </p>
        {board.students.length === 0 ? (
          <p className="text-xs text-ink-500 py-4 text-center">{tx({ vi: 'Lớp chưa có sinh viên.', en: 'No students in this class yet.', zh: '班级暂无学生。' })}</p>
        ) : (
          <div className="overflow-x-auto">
            <table className="w-full text-xs">
              <thead>
                <tr className="text-left text-ink-500 border-b border-slate-200">
                  <th className="py-2 pr-3">{tx({ vi: 'Sinh viên', en: 'Student', zh: '学生' })}</th>
                  <th className="py-2 pr-3">{tx({ vi: 'Tiến độ', en: 'Progress', zh: '进度' })}</th>
                  <th className="py-2 pr-3">{tx({ vi: 'Điểm', en: 'Score', zh: '成绩' })}</th>
                  <th className="py-2 pr-3">{tx({ vi: 'Ví', en: 'Wallet', zh: '钱包' })}</th>
                  <th className="py-2">{tx({ vi: 'Đủ điều kiện nhận', en: 'Qualifies for', zh: '可获得' })}</th>
                </tr>
              </thead>
              <tbody>
                {board.students.map((s) => (
                  <tr key={s.studentId} className="border-b border-slate-100 align-top">
                    <td className="py-2.5 pr-3">
                      <div className="font-bold text-ink-900">{s.fullName}</div>
                      <div className="text-[11px] text-ink-500">{s.studentCode || s.email}</div>
                    </td>
                    <td className="py-2.5 pr-3 font-bold">{s.completionPercent}%</td>
                    <td className="py-2.5 pr-3 font-bold">{s.score10} ({s.letterGrade})</td>
                    <td className="py-2.5 pr-3 font-mono text-[11px]">
                      {s.wallet ? shortHex(s.wallet) : <span className="font-sans text-ink-400">{tx({ vi: 'Chưa có', en: 'None', zh: '无' })}</span>}
                    </td>
                    <td className="py-2.5">
                      <div className="flex flex-wrap gap-1.5">
                        {(s.certificateEligible || issuedKeys.has(keyOf(s.studentId, ''))) && chip(s.studentId, '', certLabel)}
                        {s.badges.map((b) => chip(s.studentId, b, tx(LMS_BADGE_NAMES[b])))}
                        {!s.certificateEligible && s.badges.length === 0 && !issuedKeys.has(keyOf(s.studentId, '')) && (
                          <span className="text-ink-400">{tx({ vi: 'Chưa có mục nào', en: 'Nothing yet', zh: '暂无' })}</span>
                        )}
                      </div>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </section>

      <section data-tour="lms-nft-mint" className="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200 space-y-3">
        <div className="flex flex-wrap items-center justify-between gap-3">
          <h3 className="text-sm font-extrabold text-ink-900 flex items-center gap-2">
            <Blocks className="w-4 h-4 text-indigo-600" />
            {tx({ vi: 'Bước 2: Đưa lên blockchain', en: 'Step 2: Put on the blockchain', zh: '第 2 步：上链' })}
          </h3>
          <div className="flex flex-wrap items-center gap-2">
            <button type="button" onClick={() => void handleSync()} disabled={busy !== '' || !settings} className={`${btn} bg-slate-100 text-ink-700`}>
              {busy === 'sync' ? spin : <RefreshCw className="w-3.5 h-3.5" />}
              {tx({ vi: 'Đối chiếu blockchain', en: 'Check blockchain', zh: '核对区块链' })}
            </button>
            <button type="button" onClick={() => void handleMint()} disabled={busy !== '' || mintable.length === 0} className={`${btn} bg-indigo-600 hover:bg-indigo-700 text-white`}>
              {busy === 'mint' ? spin : <Wallet className="w-3.5 h-3.5" />}
              {tx({
                vi: `Gửi ${Math.min(mintable.length, NFT_BATCH_SIZE)} NFT bằng ví của tôi`,
                en: `Send ${Math.min(mintable.length, NFT_BATCH_SIZE)} NFTs with my wallet`,
                zh: `用我的钱包发送 ${Math.min(mintable.length, NFT_BATCH_SIZE)} 个 NFT`,
              })}
            </button>
          </div>
        </div>
        <p className="text-[11px] text-ink-500">
          {tx({
            vi: `Chỉ gửi được cho sinh viên đã lưu ví. Mỗi lần gửi tối đa ${NFT_BATCH_SIZE} NFT trong một giao dịch.`,
            en: `Only students who saved a wallet can receive NFTs. Each transaction carries up to ${NFT_BATCH_SIZE}.`,
            zh: `仅能发送给已保存钱包的学生。每笔交易最多 ${NFT_BATCH_SIZE} 个。`,
          })}
        </p>
        {board.credentials.length === 0 ? (
          <p className="text-xs text-ink-500 py-4 text-center">{tx({ vi: 'Chưa cấp hồ sơ nào trong lớp này.', en: 'Nothing issued in this class yet.', zh: '本班尚未签发任何记录。' })}</p>
        ) : (
          <ul className="divide-y divide-slate-100">
            {board.credentials.map((c) => (
              <li key={c.code} className="py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs">
                <div className="min-w-0">
                  <div className="font-bold text-ink-900">
                    {c.studentName} · {c.badgeId ? tx(LMS_BADGE_NAMES[c.badgeId]) : certLabel}
                  </div>
                  <a href={`/verify/${c.code}`} target="_blank" rel="noreferrer" className="font-mono text-[11px] text-indigo-700 hover:underline">{c.code}</a>
                </div>
                <div className="flex items-center gap-3">
                  {c.status === 'REVOKED' ? (
                    <span className="font-bold text-rose-700">{tx({ vi: 'Đã thu hồi', en: 'Revoked', zh: '已撤销' })}</span>
                  ) : c.chainStatus === 'MINTED' && c.network ? (
                    <a href={tokenUrl(NFT_NETWORKS[c.network], c.contract, c.tokenId)} target="_blank" rel="noreferrer" className="font-bold text-emerald-700 hover:underline inline-flex items-center gap-1">
                      NFT #{c.tokenId} <ExternalLink className="w-3 h-3" />
                    </a>
                  ) : (
                    <span className="font-bold text-ink-500">
                      {c.chainStatus === 'PENDING' ? tx({ vi: 'Đang chờ mạng', en: 'Pending', zh: '等待确认' }) : tx({ vi: 'Chưa lên chuỗi', en: 'Not on chain', zh: '未上链' })}
                    </span>
                  )}
                  {c.status === 'ISSUED' && c.chainStatus !== 'PENDING' && (
                    <button type="button" onClick={() => setRevoking({ cred: c, reason: '', webOnly: false })} disabled={busy !== ''} className="font-bold text-rose-700 hover:underline disabled:opacity-50">
                      {tx({ vi: 'Thu hồi', en: 'Revoke', zh: '撤销' })}
                    </button>
                  )}
                </div>
                {revoking?.cred.code === c.code && (
                  <form
                    className="w-full p-3 rounded-xl bg-rose-50 border border-rose-200 space-y-2"
                    onSubmit={(e) => {
                      e.preventDefault();
                      void handleRevoke();
                    }}
                  >
                    <p className="text-rose-900 flex items-start gap-1.5">
                      <ShieldAlert className="w-4 h-4 shrink-0" />
                      {tx({
                        vi: 'Thu hồi không hoàn tác được. Trang xác thực sẽ ghi "Đã thu hồi" kèm lý do này. Sau đó bạn có thể cấp lại một hồ sơ mới.',
                        en: 'Revoking cannot be undone. The verification page will show "Revoked" with this reason. You can then issue a new one.',
                        zh: '撤销后无法恢复。验证页面将显示“已撤销”及此原因。之后可重新签发。',
                      })}
                    </p>
                    <input
                      required
                      maxLength={300}
                      value={revoking.reason}
                      onChange={(e) => setRevoking({ ...revoking, reason: e.target.value })}
                      placeholder={tx({ vi: 'Lý do, vd: sai họ tên', en: 'Reason, e.g. wrong name', zh: '原因，例如：姓名有误' })}
                      className="w-full px-3 py-2 rounded-xl border border-rose-200 bg-white"
                    />
                    {c.chainStatus === 'MINTED' && (
                      <label className="flex items-center gap-2 text-rose-900">
                        <input type="checkbox" checked={revoking.webOnly} onChange={(e) => setRevoking({ ...revoking, webOnly: e.target.checked })} />
                        {tx({
                          vi: 'Chỉ thu hồi trên trang web, giữ NFT trong ví sinh viên (dùng khi mạng thử nghiệm đã ngừng)',
                          en: 'Revoke on the website only and leave the NFT in the wallet (use when the testnet is gone)',
                          zh: '仅在网站上撤销，NFT 保留在钱包中（测试网停用时使用）',
                        })}
                      </label>
                    )}
                    <div className="flex gap-2">
                      <button type="submit" disabled={busy !== ''} className={`${btn} bg-rose-600 text-white`}>
                        {busy === 'revoke' && spin}
                        {tx({ vi: 'Xác nhận thu hồi', en: 'Confirm revoke', zh: '确认撤销' })}
                      </button>
                      <button type="button" onClick={() => setRevoking(null)} className={`${btn} bg-white text-ink-700`}>
                        {tx({ vi: 'Đóng', en: 'Close', zh: '关闭' })}
                      </button>
                    </div>
                  </form>
                )}
              </li>
            ))}
          </ul>
        )}
      </section>
    </div>
  );
};
