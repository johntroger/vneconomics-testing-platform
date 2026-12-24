import React, { useEffect, useState } from 'react';
import { Coins, Compass, Loader2, Wallet, X } from 'lucide-react';
import { useTranslation } from '../../i18n';
import { isDemoStudentSession } from '../../services/lmsApi';
import { linkBrowserWallet } from '../../services/lmsRewardsApi';
import { hasEvmWallet, walletErrorText } from '../../services/lmsNftWallet';
import { runGuidedTour } from '../../utils/guidedTour';
import { shortHex } from '../../utils/lmsRewards';
import { LmsRewardsCard, type LmsRewardsCardProps } from './LmsRewardsCard';

/** Hai nút trên menu của /lms: điểm VNE và ví nhận NFT. Bấm vào mở cùng một thẻ, kể cả khi đang học bài. */
export const LmsHeaderRewards: React.FC<LmsRewardsCardProps> = (props) => {
  const { data, onData, onToast } = props;
  const { tx } = useTranslation();
  const [open, setOpen] = useState(false);
  const [linking, setLinking] = useState(false);

  useEffect(() => {
    if (!open) return;
    const onKey = (e: KeyboardEvent) => e.key === 'Escape' && setOpen(false);
    window.addEventListener('keydown', onKey);
    return () => window.removeEventListener('keydown', onKey);
  }, [open]);

  const handleWallet = async () => {
    // Có ví trên trình duyệt thì nối ngay; điện thoại hoặc máy chưa cài ví thì mở thẻ để dán địa chỉ
    if (!data || data.wallet || isDemoStudentSession() || !hasEvmWallet()) return setOpen(true);
    setLinking(true);
    try {
      const r = await linkBrowserWallet();
      if (r.ok) onData(r.data);
      onToast(r.ok ? tx({ vi: 'Đã lưu ví nhận NFT.', en: 'Wallet saved.', zh: '钱包已保存。' }) : r.error);
    } catch (err) {
      onToast(walletErrorText(err));
    }
    setLinking(false);
  };

  const title = tx({ vi: 'VNE Points và ví NFT', en: 'VNE Points and NFT wallet', zh: 'VNE Points 与 NFT 钱包' });
  const walletLabel = data?.wallet ? shortHex(data.wallet) : tx({ vi: 'Kết nối ví', en: 'Connect wallet', zh: '连接钱包' });
  const btn = 'px-2.5 py-1.5 rounded-xl border text-xs font-bold flex items-center gap-1.5 whitespace-nowrap transition';

  const startTour = () =>
    runGuidedTour('lms_rewards_modal', [
      {
        selector: '[data-tour="lms-rewards-modal"] [data-tour="lms-rewards"]',
        title: 'VNE Points',
        description: tx({
          vi: 'Xem tổng điểm, hạng và bấm <b>Điểm danh hôm nay</b> để nhận 20 điểm mỗi ngày.',
          en: 'See your total and tier, and press <b>Check in today</b> for 20 points a day.',
          zh: '查看总分与等级，每日点击<b>今日签到</b>可得 20 分。',
        }),
      },
      {
        selector: '[data-tour="lms-rewards-modal"] [data-tour="lms-wallet"]',
        title: tx({ vi: 'Ví nhận NFT', en: 'NFT wallet', zh: 'NFT 接收钱包' }),
        description: tx({
          vi: 'Kết nối ví hoặc dán địa chỉ ví để nhận chứng chỉ và huy hiệu.',
          en: 'Connect a wallet or paste its address to receive certificates and badges.',
          zh: '连接钱包或粘贴地址，以领取证书与徽章。',
        }),
      },
    ]);

  return (
    <>
      <button
        type="button"
        data-tour="lms-header-points"
        onClick={() => setOpen(true)}
        title="VNE Points"
        aria-label={data ? `${data.points.total} VNE Points` : 'VNE Points'}
        className={`${btn} border-amber-300 bg-amber-50 text-amber-900 hover:bg-amber-100`}
      >
        <Coins className="w-3.5 h-3.5 text-amber-600 shrink-0" />
        {data && <span>{data.points.total}</span>}
        <span className="hidden lg:inline">VNE Points</span>
      </button>
      <button
        type="button"
        data-tour="lms-header-wallet"
        onClick={() => void handleWallet()}
        disabled={linking}
        title={data?.wallet || walletLabel}
        aria-label={walletLabel}
        className={`${btn} ${
          data?.wallet
            ? 'border-emerald-200 bg-emerald-50 text-emerald-800 hover:bg-emerald-100'
            : 'border-indigo-600 bg-indigo-600 text-white hover:bg-indigo-700'
        }`}
      >
        {linking ? <Loader2 className="w-3.5 h-3.5 animate-spin" /> : <Wallet className="w-3.5 h-3.5 shrink-0" />}
        <span className={`hidden lg:inline ${data?.wallet ? 'font-mono' : ''}`}>{walletLabel}</span>
      </button>

      {open && (
        <div
          className="fixed inset-0 z-40 h-screen bg-slate-900/60 flex items-start justify-center p-3 sm:p-6 overflow-y-auto"
          onClick={(e) => e.target === e.currentTarget && setOpen(false)}
        >
          <div role="dialog" aria-modal="true" aria-label={title} data-tour="lms-rewards-modal" className="w-full max-w-5xl mt-10 p-4 rounded-3xl bg-slate-100 shadow-2xl space-y-3">
            <div className="flex items-center justify-between gap-3 text-ink-900">
              <h2 className="text-base font-extrabold">{title}</h2>
              <div className="flex items-center gap-2">
                <button type="button" onClick={startTour} className="px-2.5 py-1.5 rounded-xl border border-indigo-200 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 text-xs font-bold flex items-center gap-1">
                  <Compass className="w-3.5 h-3.5" /> Tour
                </button>
                <button type="button" onClick={() => setOpen(false)} aria-label={tx({ vi: 'Đóng', en: 'Close', zh: '关闭' })} className="p-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50">
                  <X className="w-4 h-4" />
                </button>
              </div>
            </div>
            <LmsRewardsCard {...props} />
          </div>
        </div>
      )}
    </>
  );
};
