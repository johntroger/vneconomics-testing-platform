import { tx } from '../i18n/i18nService.ts';

type LocalizedText = { vi: string; en: string; zh: string };

export const GA_MEASUREMENT_ID = 'G-2FQ1BPXC1L';
export const DEFAULT_PAGE_TITLE =
  'VNEconomics Testing — Hệ thống Khảo thí Trực tuyến Mobile-First';

const DEFAULT_PAGE_TITLE_I18N: LocalizedText = {
  vi: DEFAULT_PAGE_TITLE,
  en: 'VNEconomics Testing — Mobile-First Online Assessment Platform',
  zh: 'VNEconomics Testing — 移动优先在线考试平台',
};

const MINIGAME_TITLES: Record<string, LocalizedText> = {
  wheel: { vi: 'Vòng quay Kỳ diệu', en: 'Magic Wheel', zh: '幸运大转盘' },
  'neon-roulette': { vi: 'Bàn xoay Neon Casino', en: 'Neon Roulette', zh: '霓虹轮盘' },
  dartboard: { vi: 'Phóng Phi tiêu', en: 'Dartboard Challenge', zh: '飞镖挑战' },
  archery: { vi: 'Bắn Cung Vàng', en: 'Golden Archery', zh: '黄金射箭' },
  'dj-turntable': { vi: 'Đĩa than DJ', en: 'DJ Turntable', zh: 'DJ 打碟机' },
  'pirate-compass': { vi: 'La bàn Hải tặc', en: 'Pirate Compass', zh: '海盗罗盘' },
  'radar-scan': { vi: 'Radar Quét Mục tiêu', en: 'Target Radar Scan', zh: '雷达扫描' },
  'spotlight-sweep': { vi: 'Đèn Sân khấu', en: 'Stage Spotlight', zh: '舞台聚光灯' },
  'duck-race': { vi: 'Đường đua Vịt', en: 'Rubber Duck Race', zh: '小黄鸭赛跑' },
  'rocket-race': { vi: 'Đua Tên lửa Không gian', en: 'Space Rocket Race', zh: '太空火箭竞赛' },
  'f1-race': { vi: 'Đua Xe Công thức 1', en: 'Formula 1 Race', zh: 'F1 赛车' },
  'horse-race': { vi: 'Đua Ngựa Thảo nguyên', en: 'Steppe Horse Race', zh: '草原赛马' },
  'dragon-boat': { vi: 'Đua Thuyền rồng', en: 'Dragon Boat Race', zh: '赛龙舟' },
  'mountain-climb': { vi: 'Leo núi Chinh phục', en: 'Summit Climb', zh: '巅峰攀登' },
  'swim-race': { vi: 'Bơi lội Olympic', en: 'Olympic Swim Race', zh: '奥运游泳赛' },
  'frog-jump': { vi: 'Ếch Nhảy Lá sen', en: 'Lily Pad Frog Jump', zh: '青蛙跳荷叶' },
  'mystery-box': { vi: 'Hộp quà Bí ẩn', en: 'Mystery Gift Box', zh: '神秘礼盒' },
  'balloon-pop': { vi: 'Đập Bóng bay', en: 'Balloon Pop', zh: '扎气球' },
  'clay-pot': { vi: 'Đập Niêu đất', en: 'Clay Pot Smash', zh: '打泥罐' },
  'treasure-chest': { vi: 'Mở Rương Kho báu', en: 'Treasure Chest', zh: '开启宝箱' },
  'golden-egg': { vi: 'Đập Trứng Vàng', en: 'Golden Egg Smash', zh: '砸金蛋' },
  'lucky-envelope': { vi: 'Hái Lộc Lì xì', en: 'Lucky Red Envelope', zh: '抢红包' },
  'fortune-cookie': { vi: 'Bẻ Bánh quy May mắn', en: 'Fortune Cookie', zh: '幸运饼干' },
  'memory-flip': { vi: 'Lật Thẻ bài 3D', en: '3D Memory Card Flip', zh: '3D 翻牌配对' },
  'gold-miner': { vi: 'Đào Vàng Cổ điển', en: 'Classic Gold Miner', zh: '经典黄金矿工' },
  'scratch-card': { vi: 'Thẻ cào Bạc', en: 'Silver Scratch Card', zh: '银色刮刮卡' },
  plinko: { vi: 'Bảng Đinh Plinko', en: 'Plinko Pegboard', zh: '弹珠台 Plinko' },
  'gacha-capsule': { vi: 'Máy quay Bóng Gacha', en: 'Gacha Capsule Machine', zh: '扭蛋机' },
  'bamboo-sticks': { vi: 'Rút Thẻ Tre', en: 'Bamboo Fortune Sticks', zh: '抽竹签' },
  'slot-machine': { vi: 'Máy Xèng 3 Cuộn', en: '3-Reel Slot Machine', zh: '三轴老虎机' },
  'battle-royale': { vi: 'Loại trừ Sinh tồn', en: 'Battle Royale Elimination', zh: '大逃杀淘汰赛' },
  'bomb-pass': { vi: 'Chuyền Bom Hẹn giờ', en: 'Time Bomb Pass', zh: '定时炸弹传递' },
  'team-draft': { vi: 'Xếp đội Siêu tốc', en: 'Turbo Team Draft', zh: '极速分组' },
  'turn-order': { vi: 'Thứ tự Thuyết trình', en: 'Presentation Turn Order', zh: '演讲抽签顺序' },
  'pair-match': { vi: 'Ghép cặp Ngẫu nhiên', en: 'Random Pair Match', zh: '随机配对' },
  'captain-draft': { vi: 'Bầu Đội trưởng & Chia quân', en: 'Captain & Squad Draft', zh: '队长选拔与分队' },
  'cho-ruot-kiem-tra-bai': { vi: 'Chó Rượt Kiểm Tra Bài', en: 'Puppy Chase Quiz Call', zh: '小狗追逐抽查' },
  'hai-xoai-cham-muoi': { vi: 'Hái Xoài Chấm Muối Tôm', en: 'Mango Harvest Call', zh: '摘芒果挑战' },
  'rong-ran-len-may': { vi: 'Rồng Rắn Lên Mây', en: 'Dragon Snake Chase', zh: '龙蛇戏游戏' },
  'ngoi-sao-may-man': { vi: 'Ngôi Sao May Mắn', en: 'Lucky Star', zh: '幸运星' },
  'nguoi-ay-la-ai': { vi: 'Người Ấy Là Ai?', en: 'Who Is That?', zh: '猜猜他是谁' },
  'chuyen-do-vuot-song': { vi: 'Chuyến Đò Vượt Sóng', en: 'Wave Crossing Ferry', zh: '渡船过浪' },
  'nhay-du-tra-bai': { vi: 'Nhảy Dù Trả Bài', en: 'Parachute Drop Call', zh: '跳伞答题' },
  'gianh-ghe-am-nhac': { vi: 'Giành Ghế Âm Nhạc', en: 'Musical Chairs', zh: '抢椅子大作战' },
  'chiec-ghe-cuoi-cung': { vi: 'Chiếc Ghế Cuối Cùng', en: 'The Last Chair', zh: '最后一把椅子' },
  'ong-gia-noel-phat-qua': { vi: 'Ông Già Noel Phát Quà', en: 'Santa Gift Drop', zh: '圣诞老人发礼物' },
  'meo-quay-cay-thong': { vi: 'Mèo Quậy Cây Thông Noel', en: 'Christmas Tree Cat', zh: '猫咪闹圣诞树' },
  'cuoc-dua-ong-gia-noel': { vi: 'Cuộc Đua Ông Già Noel', en: 'Santa Snow Race', zh: '圣诞雪地赛跑' },
  'ufo-abduction': { vi: 'Đĩa Bay UFO Bắt Người', en: 'UFO Abduction', zh: 'UFO 飞碟点名' },
  'truyen-bong-3d': { vi: 'Truyền Bóng Nổ 3D', en: 'Balloon Pass 3D', zh: '3D 传气球' },
  'den-do-den-xanh-3d': { vi: 'Đèn Đỏ Đèn Xanh 3D', en: 'Red Light Green Light 3D', zh: '3D 红灯停绿灯行' },
  'nguoi-tuyet-ruot-bat': { vi: 'Người Tuyết Rượt Bắt', en: 'Snowman Chase', zh: '雪人追逐赛' },
  'ong-kinh-may-man': { vi: 'Ống Kính May Mắn', en: 'Lucky Camera Lens', zh: '幸运镜头' },
  'ban-tay-than-ky': { vi: 'Bàn Tay Thần Kỳ (AI)', en: 'Magic Hand (AI)', zh: '神奇AI抓手' },
};

const STATIC_ROUTE_TITLES: Record<string, LocalizedText> = {
  '/': DEFAULT_PAGE_TITLE_I18N,
  '/huong-dan': {
    vi: 'Hướng dẫn Giảng viên — VNEconomics Testing',
    en: 'Instructor Guide — VNEconomics Testing',
    zh: '教师指南 — VNEconomics Testing',
  },
  '/minigame': {
    vi: 'Kho 53 Minigame Lớp học 3D — VNEconomics Testing',
    en: '53 Classroom 3D Minigames Hub — VNEconomics Testing',
    zh: '53 款 3D 课堂小游戏库 — VNEconomics Testing',
  },
  '/kahoot': {
    vi: 'Kahoot Studio — Tạo & Chơi Quiz Lớp học',
    en: 'Kahoot Studio — Create & Play Classroom Quizzes',
    zh: 'Kahoot 工作室 — 创建与开启课堂测验',
  },
  '/play': {
    vi: 'Tham gia Live Game (Nhập PIN) — VNEconomics Testing',
    en: 'Join Live Game (Enter PIN) — VNEconomics Testing',
    zh: '加入实时竞赛（输入 PIN 码）— VNEconomics Testing',
  },
  '/attend': {
    vi: 'Điểm danh QR Lớp học — VNEconomics Testing',
    en: 'Classroom QR Attendance — VNEconomics Testing',
    zh: '课堂扫码考勤 — VNEconomics Testing',
  },
  '/poll': {
    vi: 'Quick Poll Studio — Khảo sát Trực tiếp',
    en: 'Quick Poll Studio — Live Classroom Polls',
    zh: 'Quick Poll 工作室 — 实时课堂投票',
  },
  '/vote': {
    vi: 'Bình chọn Quick Poll — VNEconomics Testing',
    en: 'Quick Poll Voting — VNEconomics Testing',
    zh: '参与 Quick Poll 投票 — VNEconomics Testing',
  },
  '/peer': {
    vi: 'Đánh giá Đồng đẳng (Peer Review) — VNEconomics Testing',
    en: 'Peer Review — VNEconomics Testing',
    zh: '同伴互评 — VNEconomics Testing',
  },
  '/cham-thuyet-trinh': {
    vi: 'Chấm điểm Thuyết trình Trực tiếp — VNEconomics Testing',
    en: 'Live Presentation Grading — VNEconomics Testing',
    zh: '现场汇报评分 — VNEconomics Testing',
  },
  '/thao-luan-nhom': {
    vi: 'Thảo luận Nhóm (Group Discussion) — VNEconomics Testing',
    en: 'Group Discussion — VNEconomics Testing',
    zh: '小组讨论 — VNEconomics Testing',
  },
  '/lms': {
    vi: 'LMS Ôn tập & Tài liệu Sinh viên — VNEconomics',
    en: 'Student LMS & Review Portal — VNEconomics',
    zh: 'LMS 学习与复习门户 — VNEconomics',
  },
  '/tra-cuu': {
    vi: 'Tra cứu Điểm & Hồ sơ Sinh viên — VNEconomics Testing',
    en: 'Student Score & Profile Lookup — VNEconomics Testing',
    zh: '学生成绩与档案查询 — VNEconomics Testing',
  },
  '/founder': {
    vi: 'ThS. Trần Thanh Tùng — Nhà sáng lập & Admin VNEconomics',
    en: 'M.Sc. Tran Thanh Tung — Founder & Admin of VNEconomics',
    zh: '陈青松硕士 — VNEconomics 创始人兼管理员',
  },
  '/admin': {
    vi: 'Trung tâm Quản trị Giảng viên — VNEconomics Testing',
    en: 'Instructor Admin Center — VNEconomics Testing',
    zh: '教师管理中心 — VNEconomics Testing',
  },
};

export function resolvePageTitle(rawPath: string): string {
  const pathname = (rawPath.split('?')[0] || '/').replace(/\/+$/, '') || '/';
  if (STATIC_ROUTE_TITLES[pathname]) {
    return tx(STATIC_ROUTE_TITLES[pathname]);
  }
  if (pathname.startsWith('/minigame/')) {
    const gameId = pathname.slice('/minigame/'.length).split('/')[0];
    const gameTitle = MINIGAME_TITLES[gameId];
    return gameTitle
      ? `${tx(gameTitle)} — Minigame VNEconomics`
      : tx({
          vi: 'Minigame Lớp học — VNEconomics Testing',
          en: 'Classroom Minigame — VNEconomics Testing',
          zh: '课堂小游戏 — VNEconomics Testing',
        });
  }
  if (pathname.startsWith('/play/')) {
    return tx({
      vi: 'Tham gia Live Game — VNEconomics Testing',
      en: 'Join Live Game — VNEconomics Testing',
      zh: '加入实时竞赛 — VNEconomics Testing',
    });
  }
  if (pathname.startsWith('/attend/')) {
    return tx({
      vi: 'Điểm danh QR — VNEconomics Testing',
      en: 'QR Attendance — VNEconomics Testing',
      zh: '二维码考勤 — VNEconomics Testing',
    });
  }
  if (pathname.startsWith('/vote/')) {
    return tx({
      vi: 'Bình chọn Quick Poll — VNEconomics Testing',
      en: 'Quick Poll Vote — VNEconomics Testing',
      zh: 'Quick Poll 投票 — VNEconomics Testing',
    });
  }
  if (pathname.startsWith('/peer/')) {
    return tx({
      vi: 'Đánh giá Đồng đẳng — VNEconomics Testing',
      en: 'Peer Review — VNEconomics Testing',
      zh: '同伴互评 — VNEconomics Testing',
    });
  }
  if (pathname.startsWith('/thao-luan-nhom/')) {
    return tx({
      vi: 'Thảo luận Nhóm — VNEconomics Testing',
      en: 'Group Discussion — VNEconomics Testing',
      zh: '小组讨论 — VNEconomics Testing',
    });
  }
  if (pathname.startsWith('/lms/')) {
    return tx({
      vi: 'Lớp Ôn tập LMS — VNEconomics',
      en: 'LMS Review Class — VNEconomics',
      zh: 'LMS 复习班 — VNEconomics',
    });
  }
  if (pathname.startsWith('/game/host/')) {
    return tx({
      vi: 'Màn hình Chiếu Live Game — VNEconomics Testing',
      en: 'Live Game Host Screen — VNEconomics Testing',
      zh: '实时竞赛主持屏幕 — VNEconomics Testing',
    });
  }
  if (pathname.startsWith('/game/play/')) {
    return tx({
      vi: 'Đang chơi Live Game — VNEconomics Testing',
      en: 'Playing Live Game — VNEconomics Testing',
      zh: '正在进行实时竞赛 — VNEconomics Testing',
    });
  }
  if (pathname.startsWith('/poll/host/')) {
    return tx({
      vi: 'Màn hình Chiếu Quick Poll — VNEconomics Testing',
      en: 'Quick Poll Host Screen — VNEconomics Testing',
      zh: 'Quick Poll 主持屏幕 — VNEconomics Testing',
    });
  }
  if (pathname.startsWith('/exam/')) {
    if (pathname.endsWith('/lobby')) {
      return tx({
        vi: 'Phòng chờ Ca thi — VNEconomics Testing',
        en: 'Exam Waiting Lobby — VNEconomics Testing',
        zh: '考试候考室 — VNEconomics Testing',
      });
    }
    if (pathname.endsWith('/take')) {
      return tx({
        vi: 'Đang làm bài thi — VNEconomics Testing',
        en: 'Taking Exam — VNEconomics Testing',
        zh: '正在答题 — VNEconomics Testing',
      });
    }
    if (pathname.endsWith('/result')) {
      return tx({
        vi: 'Kết quả Bài thi — VNEconomics Testing',
        en: 'Exam Results — VNEconomics Testing',
        zh: '考试成绩 — VNEconomics Testing',
      });
    }
  }
  return tx(DEFAULT_PAGE_TITLE_I18N);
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
