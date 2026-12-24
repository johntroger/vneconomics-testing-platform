/**
 * Nối ví EVM (MetaMask, Rabby, OKX...) để giảng viên tạo hợp đồng, cấp và thu hồi NFT.
 * Chỉ cho phép hai mạng thử nghiệm trong NFT_NETWORKS. Khóa bí mật luôn nằm trong ví của giảng viên.
 */
import { tx } from '../i18n/i18nService.ts';
import { NFT_BATCH_SIZE, NFT_METADATA_BASE, type MintableCredential, type NftNetworkMeta } from '../utils/lmsRewards.ts';

interface Eip1193Provider {
  request: (args: { method: string; params?: unknown[] }) => Promise<unknown>;
}
type Hex = `0x${string}`;
interface Receipt {
  status: string;
  contractAddress: string | null;
}

const provider = (): Eip1193Provider | undefined => (window as unknown as { ethereum?: Eip1193Provider }).ethereum;
export const hasEvmWallet = (): boolean => typeof window !== 'undefined' && Boolean(provider());

function requireProvider(): Eip1193Provider {
  const eth = provider();
  if (!eth) {
    throw new Error(
      tx({
        vi: 'Trình duyệt này chưa có ví. Hãy cài MetaMask trên máy tính rồi tải lại trang.',
        en: 'No wallet found in this browser. Install MetaMask on a computer, then reload the page.',
        zh: '此浏览器没有钱包。请在电脑上安装 MetaMask 后刷新页面。',
      }),
    );
  }
  return eth;
}

/** Kiểm tra địa chỉ dán vào, kể cả mã kiểm lỗi (checksum) nằm trong chữ hoa chữ thường. */
export async function isValidWalletInput(address: string): Promise<boolean> {
  const { isAddress, zeroAddress } = await import('viem');
  return isAddress(address) && address !== zeroAddress;
}

export async function connectWallet(): Promise<string> {
  const accounts = (await requireProvider().request({ method: 'eth_requestAccounts' })) as string[];
  if (!accounts?.[0]) throw new Error(tx({ vi: 'Ví chưa cho phép đọc địa chỉ.', en: 'The wallet did not share an address.', zh: '钱包未授权读取地址。' }));
  return accounts[0].toLowerCase();
}

async function switchNetwork(net: NftNetworkMeta): Promise<void> {
  const eth = requireProvider();
  const chainId = `0x${net.chainId.toString(16)}`;
  try {
    await eth.request({ method: 'wallet_switchEthereumChain', params: [{ chainId }] });
  } catch (err) {
    const e = err as { code?: number; data?: { originalError?: { code?: number } } };
    if (e?.code !== 4902 && e?.data?.originalError?.code !== 4902) throw err;
    await eth.request({
      method: 'wallet_addEthereumChain',
      params: [{ chainId, chainName: net.name, nativeCurrency: { name: 'ETH', symbol: 'ETH', decimals: 18 }, rpcUrls: [net.rpcUrl], blockExplorerUrls: [net.explorer] }],
    });
  }
  if (Number(await eth.request({ method: 'eth_chainId' })) !== net.chainId) {
    throw new Error(tx({ vi: `Ví chưa chuyển sang ${net.name}.`, en: `The wallet did not switch to ${net.name}.`, zh: `钱包未切换到 ${net.name}。` }));
  }
}

async function send(net: NftNetworkMeta, from: string, data: Hex, to?: string): Promise<string> {
  const params = { from, data, chainId: `0x${net.chainId.toString(16)}`, ...(to ? { to } : {}) };
  return String(await requireProvider().request({ method: 'eth_sendTransaction', params: [params] })).toLowerCase();
}

/** Chờ giao dịch vào khối, tối đa khoảng 4 phút. null nghĩa là mạng vẫn chưa xử lý. */
export async function waitForReceipt(hash: string, tries = 60, delayMs = 4000): Promise<Receipt | null> {
  for (let i = 0; i < tries; i++) {
    try {
      const r = (await requireProvider().request({ method: 'eth_getTransactionReceipt', params: [hash] })) as Receipt | null;
      if (r) return r;
    } catch {
      // Nút của ví bận: lượt sau hỏi lại
    }
    await new Promise((done) => window.setTimeout(done, delayMs));
  }
  return null;
}

// viem và mã hợp đồng chỉ tải khi giảng viên thật sự bấm nút
const load = async () => {
  const [viem, artifact] = await Promise.all([import('viem'), import('../data/vneLmsCredentialContract.ts')]);
  return { ...viem, abi: artifact.VNE_LMS_CREDENTIAL_ABI, bytecode: artifact.VNE_LMS_CREDENTIAL_BYTECODE };
};

export async function deployCredentialContract(net: NftNetworkMeta): Promise<string> {
  const from = await connectWallet();
  await switchNetwork(net);
  const { encodeDeployData, abi, bytecode } = await load();
  return send(net, from, encodeDeployData({ abi, bytecode, args: [NFT_METADATA_BASE] }));
}

async function requireIssuer(net: NftNetworkMeta, contract: string): Promise<string> {
  const from = await connectWallet();
  await switchNetwork(net);
  const { encodeFunctionData, abi } = await load();
  const data = encodeFunctionData({ abi, functionName: 'isIssuer', args: [from as Hex] });
  const allowed = await requireProvider().request({ method: 'eth_call', params: [{ to: contract, data }, 'latest'] });
  if (Number(allowed) !== 1) {
    throw new Error(
      tx({
        vi: `Ví ${from.slice(0, 8)}… không có quyền cấp trên hợp đồng này. Hãy chọn đúng ví đã tạo hợp đồng.`,
        en: `Wallet ${from.slice(0, 8)}… is not an issuer on this contract. Select the wallet that created it.`,
        zh: `钱包 ${from.slice(0, 8)}… 无权在此合约上签发，请选择创建合约的钱包。`,
      }),
    );
  }
  return from;
}

/** Gửi một giao dịch cấp tối đa NFT_BATCH_SIZE NFT; trả về mã giao dịch. */
export async function sendIssueBatch(net: NftNetworkMeta, contract: string, items: MintableCredential[]): Promise<string> {
  const batch = items.slice(0, NFT_BATCH_SIZE);
  const from = await requireIssuer(net, contract);
  const { encodeFunctionData, abi } = await load();
  const data = encodeFunctionData({
    abi,
    functionName: 'issueBatch',
    args: [batch.map((b) => b.to as Hex), batch.map((b) => `0x${b.proof}` as Hex), batch.map((b) => b.code)],
  });
  return send(net, from, data, contract);
}

export async function sendRevoke(net: NftNetworkMeta, contract: string, proof: string): Promise<string> {
  const from = await requireIssuer(net, contract);
  const { encodeFunctionData, abi } = await load();
  return send(net, from, encodeFunctionData({ abi, functionName: 'revoke', args: [`0x${proof}`] }), contract);
}

export function walletErrorText(err: unknown): string {
  const e = err as { code?: number; message?: string; shortMessage?: string };
  const raw = e?.shortMessage || e?.message || '';
  if (e?.code === 4001 || /user (rejected|denied)/i.test(raw)) {
    return tx({ vi: 'Bạn đã hủy trong ví.', en: 'Cancelled in the wallet.', zh: '你已在钱包中取消。' });
  }
  if (/insufficient funds|exceeds the balance/i.test(raw)) {
    return tx({
      vi: 'Ví chưa đủ ETH thử nghiệm để trả phí. Hãy xin miễn phí ở vòi nước rồi thử lại.',
      en: 'Not enough test ETH for the fee. Get some free from the faucet and try again.',
      zh: '测试 ETH 不足以支付手续费。请先从水龙头免费领取后重试。',
    });
  }
  return raw || tx({ vi: 'Ví không thực hiện được giao dịch.', en: 'The wallet could not complete the transaction.', zh: '钱包无法完成交易。' });
}
