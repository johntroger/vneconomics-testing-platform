export const GA_MEASUREMENT_ID = 'G-2FQ1BPXC1L';
export const DEFAULT_PAGE_TITLE =
  'VNEconomics Testing — Hệ thống Khảo thí Trực tuyến Mobile-First';

const MINIGAME_TITLES: Record<string, string> = {
  wheel: 'Vòng quay Kỳ diệu',
  'neon-roulette': 'Bàn xoay Neon Casino',
  dartboard: 'Phóng Phi tiêu',
  archery: 'Bắn Cung Vàng',
  'dj-turntable': 'Đĩa than DJ',
  'pirate-compass': 'La bàn Hải tặc',
  'radar-scan': 'Radar Quét Mục tiêu',
  'spotlight-sweep': 'Đèn Sân khấu',
  'duck-race': 'Đường đua Vịt',
  'rocket-race': 'Đua Tên lửa Không gian',
  'f1-race': 'Đua Xe Công thức 1',
  'horse-race': 'Đua Ngựa Thảo nguyên',
  'dragon-boat': 'Đua Thuyền rồng',
  'mountain-climb': 'Leo núi Chinh phục',
  'swim-race': 'Bơi lội Olympic',
  'frog-jump': 'Ếch Nhảy Lá sen',
  'mystery-box': 'Hộp quà Bí ẩn',
  'balloon-pop': 'Đập Bóng bay',
  'clay-pot': 'Đập Niêu đất',
  'treasure-chest': 'Mở Rương Kho báu',
  'golden-egg': 'Đập Trứng Vàng',
  'lucky-envelope': 'Hái Lộc Lì xì',
  'fortune-cookie': 'Bẻ Bánh quy May mắn',
  'memory-flip': 'Lật Thẻ bài 3D',
  'gold-miner': 'Đào Vàng Cổ điển',
  'scratch-card': 'Thẻ cào Bạc',
  plinko: 'Bảng Đinh Plinko',
  'gacha-capsule': 'Máy quay Bóng Gacha',
  'bamboo-sticks': 'Rút Thẻ Tre',
  'slot-machine': 'Máy Xèng 3 Cuộn',
  'battle-royale': 'Loại trừ Sinh tồn',
  'bomb-pass': 'Chuyền Bom Hẹn giờ',
  'team-draft': 'Xếp đội Siêu tốc',
  'turn-order': 'Thứ tự Thuyết trình',
  'pair-match': 'Ghép cặp Ngẫu nhiên',
  'captain-draft': 'Bầu Đội trưởng & Chia quân',
  'cho-ruot-kiem-tra-bai': 'Chó Rượt Kiểm Tra Bài',
  'hai-xoai-cham-muoi': 'Hái Xoài Chấm Muối Tôm',
  'rong-ran-len-may': 'Rồng Rắn Lên Mây',
  'ngoi-sao-may-man': 'Ngôi Sao May Mắn',
  'nguoi-ay-la-ai': 'Người Ấy Là Ai?',
  'chuyen-do-vuot-song': 'Chuyến Đò Vượt Sóng',
  'nhay-du-tra-bai': 'Nhảy Dù Trả Bài',
  'gianh-ghe-am-nhac': 'Giành Ghế Âm Nhạc',
  'chiec-ghe-cuoi-cung': 'Chiếc Ghế Cuối Cùng',
  'ong-gia-noel-phat-qua': 'Ông Già Noel Phát Quà',
  'meo-quay-cay-thong': 'Mèo Quậy Cây Thông Noel',
  'cuoc-dua-ong-gia-noel': 'Cuộc Đua Ông Già Noel',
  'ufo-abduction': 'Đĩa Bay UFO Bắt Người',
  'truyen-bong-3d': 'Truyền Bóng Nổ 3D',
  'den-do-den-xanh-3d': 'Đèn Đỏ Đèn Xanh 3D',
  'ong-kinh-may-man': 'Ống Kính May Mắn',
  'ban-tay-than-ky': 'Bàn Tay Thần Kỳ (AI)',
};

const STATIC_ROUTE_TITLES: Record<string, string> = {
  '/': DEFAULT_PAGE_TITLE,
  '/huong-dan': 'Hướng dẫn Giảng viên — VNEconomics Testing',
  '/minigame': 'Kho 53 Minigame Lớp học 3D — VNEconomics Testing',
  '/kahoot': 'Kahoot Studio — Tạo & Chơi Quiz Lớp học',
  '/play': 'Tham gia Live Game (Nhập PIN) — VNEconomics Testing',
  '/attend': 'Điểm danh QR Lớp học — VNEconomics Testing',
  '/poll': 'Quick Poll Studio — Khảo sát Trực tiếp',
  '/vote': 'Bình chọn Quick Poll — VNEconomics Testing',
  '/peer': 'Đánh giá Đồng đẳng (Peer Review) — VNEconomics Testing',
  '/cham-thuyet-trinh': 'Chấm điểm Thuyết trình Trực tiếp — VNEconomics Testing',
  '/thao-luan-nhom': 'Thảo luận Nhóm (Group Discussion) — VNEconomics Testing',
  '/tra-cuu': 'Tra cứu Điểm & Hồ sơ Sinh viên — VNEconomics Testing',
  '/founder': 'ThS. Trần Thanh Tùng — Nhà sáng lập & Admin VNEconomics',
  '/admin': 'Trung tâm Quản trị Giảng viên — VNEconomics Testing',
};

export function resolvePageTitle(rawPath: string): string {
  const pathname = (rawPath.split('?')[0] || '/').replace(/\/+$/, '') || '/';
  if (STATIC_ROUTE_TITLES[pathname]) {
    return STATIC_ROUTE_TITLES[pathname];
  }
  if (pathname.startsWith('/minigame/')) {
    const gameId = pathname.slice('/minigame/'.length).split('/')[0];
    const gameTitle = MINIGAME_TITLES[gameId];
    return gameTitle
      ? `${gameTitle} — Minigame VNEconomics`
      : 'Minigame Lớp học — VNEconomics Testing';
  }
  if (pathname.startsWith('/play/')) return 'Tham gia Live Game — VNEconomics Testing';
  if (pathname.startsWith('/attend/')) return 'Điểm danh QR — VNEconomics Testing';
  if (pathname.startsWith('/vote/')) return 'Bình chọn Quick Poll — VNEconomics Testing';
  if (pathname.startsWith('/peer/')) return 'Đánh giá Đồng đẳng — VNEconomics Testing';
  if (pathname.startsWith('/thao-luan-nhom/')) return 'Thảo luận Nhóm — VNEconomics Testing';
  if (pathname.startsWith('/game/host/')) return 'Màn hình Chiếu Live Game — VNEconomics Testing';
  if (pathname.startsWith('/game/play/')) return 'Đang chơi Live Game — VNEconomics Testing';
  if (pathname.startsWith('/poll/host/')) return 'Màn hình Chiếu Quick Poll — VNEconomics Testing';
  if (pathname.startsWith('/exam/')) {
    if (pathname.endsWith('/lobby')) return 'Phòng chờ Ca thi — VNEconomics Testing';
    if (pathname.endsWith('/take')) return 'Đang làm bài thi — VNEconomics Testing';
    if (pathname.endsWith('/result')) return 'Kết quả Bài thi — VNEconomics Testing';
  }
  return DEFAULT_PAGE_TITLE;
}

declare global {
  interface Window {
    dataLayer?: unknown[];
    gtag?: (...args: unknown[]) => void;
  }
}

/**
 * Update document.title and send a GA4 page_view event for SPA route transitions.
 */
export function trackPageView(path: string): void {
  const title = resolvePageTitle(path);
  if (typeof document !== 'undefined') {
    document.title = title;
  }
  if (typeof window === 'undefined' || typeof window.gtag !== 'function') {
    return;
  }

  window.gtag('event', 'page_view', {
    page_path: path,
    page_location: window.location.href,
    page_title: title,
    send_to: GA_MEASUREMENT_ID,
  });
}

/**
 * Send a custom GA4 event (e.g. admin tab view, feature interaction).
 * Never pass PII (emails, names) in params.
 */
export function trackEvent(
  eventName: string,
  params: Record<string, string | number | boolean> = {},
): void {
  if (typeof window === 'undefined' || typeof window.gtag !== 'function') {
    return;
  }
  window.gtag('event', eventName, {
    ...params,
    send_to: GA_MEASUREMENT_ID,
  });
}

/**
 * Tag GA4 session with anonymous role (OFFICIAL, DEMO, MASTER_ADMIN, STUDENT, GUEST).
 */
export function setAnalyticsUserRole(
  role: 'OFFICIAL' | 'DEMO' | 'MASTER_ADMIN' | 'STUDENT' | 'GUEST',
): void {
  if (typeof window === 'undefined' || typeof window.gtag !== 'function') {
    return;
  }
  window.gtag('set', 'user_properties', {
    user_role: role,
  });
}
