import React, { useEffect, useState } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';
import { Compass, ExternalLink, Loader2, Search, ShieldAlert, ShieldCheck, ShieldX } from 'lucide-react';
import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { useLmsTranslations } from '../hooks/useLmsTranslations';
import { useTranslation } from '../i18n';
import { verifyCredential } from '../services/lmsRewardsApi';
import type { LmsChainState, LmsCredentialCheck } from '../types/lmsRewards';
import { runGuidedTour } from '../utils/guidedTour';
import { localizeLmsText } from '../utils/lmsLocalize';
import { LMS_BADGE_NAMES, NFT_NETWORKS, artUrl, shortHex, tokenUrl } from '../utils/lmsRewards';

/** Trang công khai /verify/<mã>: ai cũng kiểm tra được chứng chỉ, huy hiệu và bản NFT của nó. */
export const VerifyCredentialPage: React.FC = () => {
  const { code: routeCode = '' } = useParams<{ code?: string }>();
  const code = routeCode.trim().toUpperCase();
  const navigate = useNavigate();
  const { tx, intlLocale } = useTranslation();
  const lmsDict = useLmsTranslations();
  const [input, setInput] = useState(code);
  const [loading, setLoading] = useState(false);
  const [result, setResult] = useState<LmsCredentialCheck | null>(null);
  const [error, setError] = useState('');

  useEffect(() => {
    setInput(code);
    setResult(null);
    setError('');
    if (!code) return;
    let live = true;
    setLoading(true);
    void verifyCredential(code).then((r) => {
      if (!live) return;
      setLoading(false);
      if (r.ok) setResult(r.data);
      else setError(r.error);
    });
    return () => {
      live = false;
    };
  }, [code]);

  const c = result?.credential;
  const chain = result?.chain;
  const net = c?.network ? NFT_NETWORKS[c.network] : null;
  const revoked = c?.status === 'REVOKED' || chain?.state === 'revoked';
  const mismatch = chain?.state === 'mismatch';
  const chainText: Record<LmsChainState, string> = {
    none: tx({ vi: 'Hồ sơ này chưa được đưa lên blockchain. Xác nhận dựa trên hệ thống VNEconomics LMS.', en: 'This record is not on the blockchain yet. It is confirmed by VNEconomics LMS.', zh: '该记录尚未上链，由 VNEconomics LMS 系统确认。' }),
    pending: tx({ vi: 'Giao dịch cấp NFT đang chờ mạng xác nhận.', en: 'The NFT transaction is waiting for confirmation.', zh: 'NFT 交易正在等待网络确认。' }),
    minted: tx({ vi: 'NFT có thật trên blockchain và nội dung trang này khớp với dấu vân tay đã ghi.', en: 'The NFT exists on the blockchain and this page matches its recorded fingerprint.', zh: 'NFT 真实存在于区块链上，本页内容与链上指纹一致。' }),
    burned: tx({ vi: 'NFT đã từng được cấp, sau đó người nhận tự hủy khỏi ví.', en: 'The NFT was issued, then removed from the wallet by its holder.', zh: 'NFT 曾被签发，后由持有人自行销毁。' }),
    revoked: tx({ vi: 'NFT đã bị người cấp thu hồi trên blockchain.', en: 'The issuer revoked this NFT on the blockchain.', zh: '签发者已在区块链上撤销该 NFT。' }),
    mismatch: tx({ vi: 'Nội dung hồ sơ không khớp với blockchain. Hãy liên hệ đơn vị cấp.', en: 'The record does not match the blockchain. Contact the issuer.', zh: '记录内容与区块链不符，请联系签发单位。' }),
    unavailable: tx({ vi: 'Tạm thời chưa đọc được blockchain. Hãy tải lại sau ít phút.', en: 'The blockchain cannot be read right now. Reload in a few minutes.', zh: '暂时无法读取区块链，请几分钟后刷新。' }),
  };

  const startTour = () =>
    runGuidedTour('lms_verify_credential', [
      {
        selector: '[data-tour="verify-form"]',
        title: tx({ vi: 'Nhập mã chứng chỉ', en: 'Enter the credential code', zh: '输入证书编号' }),
        description: tx({ vi: 'Mã in trên chứng chỉ, bắt đầu bằng VNE-CERT hoặc VNE-BADGE. Quét mã QR thì không cần nhập.', en: 'The code is printed on the certificate and starts with VNE-CERT or VNE-BADGE. Scanning the QR code fills it in for you.', zh: '证书上印有编号，以 VNE-CERT 或 VNE-BADGE 开头。扫描二维码则无需输入。' }),
      },
      {
        selector: '[data-tour="verify-result"]',
        title: tx({ vi: 'Xem kết quả', en: 'Read the result', zh: '查看结果' }),
        description: tx({ vi: 'Khung này cho biết ai được cấp, khóa học nào, ngày cấp và chứng chỉ còn hiệu lực hay đã thu hồi.', en: 'This box shows who received it, for which course, when, and whether it is valid or revoked.', zh: '此处显示获得者、课程、签发日期以及证书是否有效或已撤销。' }),
      },
      {
        selector: '[data-tour="verify-chain"]',
        title: tx({ vi: 'Đối chiếu blockchain', en: 'Blockchain check', zh: '区块链核对' }),
        description: tx({ vi: 'Bấm liên kết để tự xem NFT trên trang tra cứu độc lập, không cần tin riêng trang này.', en: 'Follow the link to see the NFT on an independent explorer, so you need not rely on this page alone.', zh: '点击链接可在独立浏览器上查看 NFT，无需只依赖本页。' }),
      },
    ]);

  const Status = mismatch ? ShieldAlert : revoked ? ShieldX : ShieldCheck;
  const row = (label: string, value: React.ReactNode) => (
    <div className="flex flex-wrap justify-between gap-x-4 gap-y-0.5 py-2 border-b border-slate-100 text-sm">
      <dt className="text-ink-500">{label}</dt>
      <dd className="font-bold text-ink-900 text-right break-words min-w-0">{value}</dd>
    </div>
  );

  return (
    <div className="min-h-screen bg-slate-50">
      <header className="bg-white border-b border-slate-200 px-4 h-14 flex items-center justify-between">
        <Link to="/lms" className="font-extrabold text-sm text-ink-900">VNEconomics LMS</Link>
        <div className="flex items-center gap-2">
          <button type="button" onClick={startTour} className="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-ink-700 inline-flex items-center gap-1.5">
            <Compass className="w-3.5 h-3.5" /> Tour
          </button>
          <LanguageSwitcher />
        </div>
      </header>
      <main className="max-w-4xl mx-auto px-4 py-8 space-y-6">
        <div>
          <h1 className="text-2xl font-extrabold text-ink-900">{tx({ vi: 'Xác thực chứng chỉ và huy hiệu', en: 'Verify a certificate or badge', zh: '验证证书与徽章' })}</h1>
          <form
            data-tour="verify-form"
            className="mt-4 flex gap-2"
            onSubmit={(e) => {
              e.preventDefault();
              const next = input.trim().toUpperCase();
              if (next) navigate(`/verify/${encodeURIComponent(next)}`);
            }}
          >
            <input
              value={input}
              onChange={(e) => setInput(e.target.value)}
              aria-label={tx({ vi: 'Mã chứng chỉ', en: 'Credential code', zh: '证书编号' })}
              placeholder="VNE-CERT-XXXXXXXXXXXX"
              className="flex-1 min-w-0 px-4 py-2.5 rounded-xl border border-slate-300 bg-white font-mono text-sm uppercase"
            />
            <button type="submit" className="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold inline-flex items-center gap-1.5">
              <Search className="w-4 h-4" /> {tx({ vi: 'Kiểm tra', en: 'Check', zh: '验证' })}
            </button>
          </form>
        </div>

        {loading && <Loader2 className="w-6 h-6 animate-spin text-ink-400 mx-auto" />}
        {error && <div role="alert" className="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-sm font-semibold text-rose-800">{error}</div>}

        {c && chain && (
          <div data-tour="verify-result" className="rounded-3xl bg-white border border-slate-200 overflow-hidden grid grid-cols-1 md:grid-cols-2">
            <div className="bg-slate-900 flex items-center">
              <img src={artUrl(c.code)} alt="" className="w-full aspect-square" />
            </div>
            <div className="p-5 sm:p-6 space-y-4 min-w-0">
              <div className={`flex items-center gap-2 text-lg font-extrabold ${mismatch ? 'text-amber-700' : revoked ? 'text-rose-700' : 'text-emerald-700'}`}>
                <Status className="w-6 h-6" />
                {mismatch
                  ? tx({ vi: 'Cần kiểm tra lại', en: 'Needs checking', zh: '需要核查' })
                  : revoked
                    ? tx({ vi: 'Đã thu hồi', en: 'Revoked', zh: '已撤销' })
                    : tx({ vi: 'Còn hiệu lực', en: 'Valid', zh: '有效' })}
              </div>
              {revoked && c.revokeReason && (
                <p className="text-sm text-rose-800">{tx({ vi: 'Lý do:', en: 'Reason:', zh: '原因：' })} {c.revokeReason}</p>
              )}
              <dl>
                {row(tx({ vi: 'Người nhận', en: 'Recipient', zh: '获得者' }), c.studentName)}
                {row(tx({ vi: 'Loại', en: 'Type', zh: '类型' }), c.badgeId ? tx(LMS_BADGE_NAMES[c.badgeId]) : tx({ vi: 'Chứng chỉ hoàn thành', en: 'Certificate of completion', zh: '结业证书' }))}
                {row(tx({ vi: 'Khóa học', en: 'Course', zh: '课程' }), `${localizeLmsText(c.courseTitle, lmsDict)} (${c.joinCode})`)}
                {row(tx({ vi: 'Ngày cấp', en: 'Issued', zh: '签发日期' }), new Date(c.issuedAt).toLocaleDateString(intlLocale))}
                {c.issuerName && row(tx({ vi: 'Người cấp', en: 'Issued by', zh: '签发人' }), c.issuerName)}
                {row(tx({ vi: 'Mã', en: 'Code', zh: '编号' }), <span className="font-mono text-xs">{c.code}</span>)}
              </dl>
              <div data-tour="verify-chain" className="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-ink-700 space-y-2">
                <p>{chainText[chain.state]}</p>
                {net && chain.tokenId && chain.tokenId !== '0' && (
                  <a href={tokenUrl(net, c.contract, chain.tokenId)} target="_blank" rel="noreferrer" className="font-bold text-indigo-700 hover:underline inline-flex items-center gap-1">
                    {tx({ vi: `Xem NFT số ${chain.tokenId} trên ${net.name}`, en: `View NFT #${chain.tokenId} on ${net.name}`, zh: `在 ${net.name} 上查看 NFT #${chain.tokenId}` })}
                    <ExternalLink className="w-3 h-3" />
                  </a>
                )}
                <p className="font-mono text-[11px] text-ink-500" title={c.proof}>SHA-256: {shortHex(c.proof, 14, 10)}</p>
                {net && (
                  <p className="text-ink-500">
                    {tx({ vi: 'NFT nằm trên mạng thử nghiệm, không có giá trị tiền tệ và không chuyển nhượng được.', en: 'The NFT is on a test network. It has no monetary value and cannot be transferred.', zh: 'NFT 位于测试网络，无货币价值且不可转让。' })}
                  </p>
                )}
              </div>
            </div>
          </div>
        )}
      </main>
    </div>
  );
};
