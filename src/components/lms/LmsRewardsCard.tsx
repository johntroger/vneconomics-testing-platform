import React, { useState } from 'react';
import { CalendarCheck, Coins, ExternalLink, Flame, Loader2, ShieldCheck, Wallet } from 'lucide-react';
import { Link } from 'react-router-dom';
import { useLmsTranslations } from '../../hooks/useLmsTranslations';
import { useTranslation } from '../../i18n';
import { isDemoStudentSession } from '../../services/lmsApi';
import { linkBrowserWallet, studentCheckIn, studentSetWallet, type ApiResult } from '../../services/lmsRewardsApi';
import { hasEvmWallet, isValidWalletInput, walletErrorText } from '../../services/lmsNftWallet';
import type { LmsStudentRewards } from '../../types/lmsRewards';
import { localizeLmsText } from '../../utils/lmsLocalize';
import { LMS_BADGE_NAMES, LMS_TIER_TITLES, NFT_NETWORKS, artUrl, shortHex, tierProgress, tokenUrl } from '../../utils/lmsRewards';

export interface LmsRewardsCardProps {
  data: LmsStudentRewards | null;
  error: string;
  onData: (data: LmsStudentRewards) => void;
  onToast: (msg: string) => void;
}

/** Thẻ của sinh viên: điểm VNE, điểm danh, ví nhận NFT và các chứng chỉ, huy hiệu đã được cấp. */
export const LmsRewardsCard: React.FC<LmsRewardsCardProps> = ({ data, error, onData, onToast }) => {
  const { tx } = useTranslation();
  const lmsDict = useLmsTranslations();
  const demo = isDemoStudentSession();
  const [busy, setBusy] = useState('');
  const [walletInput, setWalletInput] = useState('');
  const [editWallet, setEditWallet] = useState(false);

  if (demo || error) {
    return (
      <section data-tour="lms-rewards" className="p-4 rounded-2xl bg-white border border-slate-200 text-xs text-ink-600 flex items-center gap-2">
        <Coins className="w-4 h-4 text-amber-500 shrink-0" />
        {error ||
          tx({
            vi: 'Bạn đang học thử. Hãy đăng nhập bằng tài khoản sinh viên để tích VNE Points và nhận chứng chỉ NFT.',
            en: 'You are in demo mode. Sign in with a student account to earn VNE Points and receive NFT certificates.',
            zh: '当前为体验模式。请使用学生账号登录以累积 VNE Points 并领取 NFT 证书。',
          })}
      </section>
    );
  }
  if (!data) {
    return (
      <section className="p-6 rounded-2xl bg-white border border-slate-200 flex justify-center">
        <Loader2 className="w-4 h-4 animate-spin text-ink-400" />
      </section>
    );
  }

  const { points, wallet, credentials } = data;
  const progress = tierProgress(points.total, points.tier);

  const handleCheckIn = async () => {
    setBusy('checkin');
    const r = await studentCheckIn();
    setBusy('');
    if (!r.ok) return onToast(r.error);
    onData(r.data);
    if (r.data.pointsAwarded > 0) {
      onToast(tx({ vi: `Điểm danh thành công: +${r.data.pointsAwarded} VNE Points`, en: `Checked in: +${r.data.pointsAwarded} VNE Points`, zh: `签到成功：+${r.data.pointsAwarded} VNE Points` }));
    }
  };

  const applyWallet = (r: ApiResult<LmsStudentRewards>) => {
    if (!r.ok) return onToast(r.error);
    onData(r.data);
    setEditWallet(false);
    setWalletInput('');
    onToast(r.data.wallet ? tx({ vi: 'Đã lưu ví nhận NFT.', en: 'Wallet saved.', zh: '钱包已保存。' }) : tx({ vi: 'Đã gỡ ví.', en: 'Wallet removed.', zh: '钱包已移除。' }));
  };

  const handleConnect = async () => {
    setBusy('wallet');
    try {
      applyWallet(await linkBrowserWallet());
    } catch (err) {
      onToast(walletErrorText(err));
    }
    setBusy('');
  };

  const handlePaste = async (e: React.FormEvent) => {
    e.preventDefault();
    setBusy('wallet');
    const address = walletInput.trim();
    if (await isValidWalletInput(address)) {
      applyWallet(await studentSetWallet(address));
    } else {
      onToast(tx({ vi: 'Địa chỉ ví chưa đúng. Hãy sao chép lại từ ví, bắt đầu bằng 0x.', en: 'That wallet address is not valid. Copy it again from your wallet; it starts with 0x.', zh: '钱包地址无效。请从钱包重新复制，以 0x 开头。' }));
    }
    setBusy('');
  };

  return (
    <section data-tour="lms-rewards" className="rounded-3xl bg-white border border-slate-200 shadow-xs p-5 grid grid-cols-1 lg:grid-cols-3 gap-5">
      <div className="space-y-3">
        <div className="flex items-center justify-between gap-2">
          <h2 className="text-sm font-extrabold text-ink-900 flex items-center gap-2">
            <Coins className="w-4 h-4 text-amber-500" /> VNE Points
          </h2>
          <span className="text-xs font-bold text-orange-600 flex items-center gap-1">
            <Flame className="w-3.5 h-3.5" />
            {tx({ vi: `Chuỗi ${points.streak} ngày`, en: `${points.streak}-day streak`, zh: `连续 ${points.streak} 天` })}
          </span>
        </div>
        <div className="flex items-baseline gap-2">
          <span className="text-3xl font-black text-ink-900">{points.total}</span>
          <span className="text-xs font-bold text-indigo-700">{tx(LMS_TIER_TITLES[points.tier - 1])}</span>
        </div>
        <div>
          <div className="h-2 rounded-full bg-slate-100 overflow-hidden">
            <div className="h-full bg-amber-400" style={{ width: `${progress.percent}%` }} />
          </div>
          <p className="text-[11px] text-ink-500 mt-1">
            {progress.missing > 0
              ? tx({ vi: `Còn ${progress.missing} điểm để lên hạng tiếp theo`, en: `${progress.missing} points to the next tier`, zh: `距离下一等级还差 ${progress.missing} 分` })
              : tx({ vi: 'Bạn đang ở hạng cao nhất', en: 'You are at the top tier', zh: '你已达到最高等级' })}
          </p>
        </div>
        <button
          type="button"
          onClick={() => void handleCheckIn()}
          disabled={points.checkedInToday || busy !== ''}
          className="w-full px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 text-xs font-extrabold flex items-center justify-center gap-1.5 disabled:bg-slate-100 disabled:text-ink-500"
        >
          {busy === 'checkin' ? <Loader2 className="w-3.5 h-3.5 animate-spin" /> : <CalendarCheck className="w-3.5 h-3.5" />}
          {points.checkedInToday
            ? tx({ vi: 'Hôm nay đã điểm danh', en: 'Checked in today', zh: '今日已签到' })
            : tx({ vi: 'Điểm danh hôm nay (+20)', en: 'Check in today (+20)', zh: '今日签到（+20）' })}
        </button>
        <p className="text-[11px] text-ink-500">
          {tx({
            vi: 'Hoàn thành một bài học được 10 điểm. Nhận chứng chỉ khóa học được 120 điểm.',
            en: 'Finishing a lesson earns 10 points. Receiving a course certificate earns 120.',
            zh: '完成一课得 10 分，获得课程证书得 120 分。',
          })}
        </p>
      </div>

      <div data-tour="lms-wallet" className="space-y-3 lg:border-l lg:border-slate-100 lg:pl-5">
        <h2 className="text-sm font-extrabold text-ink-900 flex items-center gap-2">
          <Wallet className="w-4 h-4 text-indigo-600" /> {tx({ vi: 'Ví nhận NFT', en: 'NFT wallet', zh: 'NFT 接收钱包' })}
        </h2>
        {wallet && !editWallet ? (
          <div className="space-y-2">
            <div className="px-3 py-2 rounded-xl bg-indigo-50 text-indigo-800 font-mono text-xs font-bold" title={wallet}>
              {shortHex(wallet, 10, 8)}
            </div>
            <div className="flex gap-3 text-xs font-bold">
              <button type="button" className="text-indigo-700 hover:underline" onClick={() => setEditWallet(true)}>
                {tx({ vi: 'Đổi ví', en: 'Change wallet', zh: '更换钱包' })}
              </button>
              <button type="button" className="text-ink-500 hover:underline" onClick={() => void studentSetWallet('').then(applyWallet)}>
                {tx({ vi: 'Gỡ ví', en: 'Remove', zh: '移除' })}
              </button>
            </div>
          </div>
        ) : (
          <div className="space-y-2">
            {hasEvmWallet() && (
              <button
                type="button"
                onClick={() => void handleConnect()}
                disabled={busy !== ''}
                className="w-full px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold disabled:opacity-60"
              >
                {tx({ vi: 'Kết nối ví trên trình duyệt', en: 'Connect browser wallet', zh: '连接浏览器钱包' })}
              </button>
            )}
            <form onSubmit={(e) => void handlePaste(e)} className="flex gap-2">
              <input
                value={walletInput}
                onChange={(e) => setWalletInput(e.target.value)}
                aria-label={tx({ vi: 'Địa chỉ ví', en: 'Wallet address', zh: '钱包地址' })}
                placeholder={tx({ vi: 'Dán địa chỉ ví 0x...', en: 'Paste wallet address 0x...', zh: '粘贴钱包地址 0x...' })}
                className="flex-1 min-w-0 px-3 py-2 rounded-xl border border-slate-300 font-mono text-xs"
              />
              <button type="submit" disabled={busy !== '' || !walletInput.trim()} className="px-3.5 py-2 rounded-xl bg-slate-900 text-white text-xs font-extrabold disabled:opacity-50">
                {tx({ vi: 'Lưu', en: 'Save', zh: '保存' })}
              </button>
            </form>
          </div>
        )}
        <p className="text-[11px] text-ink-500">
          {tx({
            vi: 'Chỉ cần địa chỉ ví. Đừng bao giờ đưa cụm từ khôi phục hay khóa bí mật cho ai. Chưa có ví thì chứng chỉ vẫn có hiệu lực trên trang xác thực.',
            en: 'Only the address is needed. Never share your recovery phrase or private key. Without a wallet, your certificate is still valid on the verification page.',
            zh: '只需钱包地址。切勿向任何人透露助记词或私钥。没有钱包，证书在验证页面上依然有效。',
          })}
        </p>
      </div>

      <div className="space-y-3 lg:border-l lg:border-slate-100 lg:pl-5">
        <h2 className="text-sm font-extrabold text-ink-900 flex items-center gap-2">
          <ShieldCheck className="w-4 h-4 text-emerald-600" /> {tx({ vi: 'Chứng chỉ và huy hiệu', en: 'Certificates and badges', zh: '证书与徽章' })}
        </h2>
        {credentials.length === 0 ? (
          <p className="text-xs text-ink-500">
            {tx({
              vi: 'Chưa có. Khi bạn đủ điều kiện, giảng viên sẽ duyệt và cấp tại đây.',
              en: 'None yet. Once you qualify, your instructor reviews and issues them here.',
              zh: '暂无。达到条件后，教师审核并在此签发。',
            })}
          </p>
        ) : (
          <>
            <ul className="space-y-2 max-h-56 overflow-y-auto">
              {credentials.map((c) => (
                <li key={c.code} className="flex items-center gap-3">
                  <img src={artUrl(c.code)} alt="" className="w-11 h-11 rounded-lg shrink-0" loading="lazy" />
                  <div className="min-w-0 flex-1">
                    <Link to={`/verify/${c.code}`} className="text-xs font-bold text-ink-900 hover:underline block truncate">
                      {c.kind === 'CERTIFICATE' || !c.badgeId ? tx({ vi: 'Chứng chỉ', en: 'Certificate', zh: '证书' }) : tx(LMS_BADGE_NAMES[c.badgeId])}: {localizeLmsText(c.courseTitle, lmsDict)}
                    </Link>
                    <span className="text-[11px] text-ink-500">
                      {c.status === 'REVOKED'
                        ? tx({ vi: 'Đã thu hồi', en: 'Revoked', zh: '已撤销' })
                        : c.chainStatus === 'MINTED'
                          ? tx({ vi: `NFT số ${c.tokenId}`, en: `NFT #${c.tokenId}`, zh: `NFT #${c.tokenId}` })
                          : c.chainStatus === 'PENDING'
                            ? tx({ vi: 'Đang đưa lên blockchain', en: 'Being minted', zh: '正在上链' })
                            : wallet
                              ? tx({ vi: 'Chờ giảng viên đưa lên blockchain', en: 'Waiting for the instructor to mint', zh: '等待教师上链' })
                              : tx({ vi: 'Lưu ví để nhận bản NFT', en: 'Save a wallet to receive the NFT', zh: '保存钱包以领取 NFT' })}
                    </span>
                  </div>
                  {c.chainStatus === 'MINTED' && c.network && (
                    <a href={tokenUrl(NFT_NETWORKS[c.network], c.contract, c.tokenId)} target="_blank" rel="noreferrer" title={NFT_NETWORKS[c.network].name} className="text-ink-400 hover:text-indigo-700">
                      <ExternalLink className="w-3.5 h-3.5" />
                    </a>
                  )}
                </li>
              ))}
            </ul>
            <p className="text-[11px] text-ink-500">
              {tx({
                vi: 'Ai có liên kết xác thực đều xem được họ tên và khóa học của bạn. Điểm số không hiển thị.',
                en: 'Anyone with the verification link can see your name and course. Scores are not shown.',
                zh: '任何持有验证链接的人都能看到你的姓名和课程，但不会显示成绩。',
              })}
            </p>
          </>
        )}
      </div>
    </section>
  );
};
