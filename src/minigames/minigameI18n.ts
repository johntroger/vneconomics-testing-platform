import { tx } from '../i18n/i18nService.ts';
import type { MinigameCategory, MinigamePlugin } from './types';

interface LocalizedEntry {
  vi: string;
  en: string;
  zh: string;
}

const CATEGORY_I18N: Record<MinigameCategory | 'ALL', LocalizedEntry> = {
  ALL: { vi: 'Tất cả', en: 'All', zh: '全部' },
  WHEEL_AIM: { vi: 'Vòng quay & Nhắm bắn', en: 'Wheels & Aiming', zh: '转盘与瞄准' },
  RACE: { vi: 'Đường đua Tốc độ', en: 'Speed Races', zh: '极速竞速' },
  MYSTERY: { vi: 'Bí ẩn & Đập phá', en: 'Mystery & Reveal', zh: '神秘盲盒与敲击' },
  PHYSICS: { vi: 'Vật lý & Sinh tồn', en: 'Physics & Survival', zh: '物理概率与淘汰' },
  TEAM_ORDER: { vi: 'Chia nhóm & Thứ tự', en: 'Teams & Order', zh: '分组与排序' },
  VIETNAM: { vi: 'Game Việt', en: 'VN Campus & Folk', zh: '越南校园与民俗游戏' },
  CAMERA_AI: { vi: 'Camera AI', en: 'AI Camera', zh: 'AI 摄像头互动' },
};

const BADGE_I18N: Record<string, LocalizedEntry> = {
  'Phổ biến': { vi: 'Phổ biến', en: 'Popular', zh: '热门' },
  'Mới': { vi: 'Mới', en: 'New', zh: '上新' },
  Hot: { vi: 'Hot', en: 'Hot', zh: '超火' },
  'Game Việt': { vi: 'Game Việt', en: 'VN Theme', zh: '越南特色' },
  'Giáng Sinh': { vi: 'Giáng Sinh', en: 'Holiday', zh: '圣诞特别版' },
  'Mới Hot': { vi: 'Mới Hot', en: 'Trending', zh: '新品爆款' },
  '3D Hot': { vi: '3D Hot', en: '3D Hot', zh: '3D 爆款' },
  'AI Camera': { vi: 'AI Camera', en: 'AI Camera', zh: 'AI 视觉' },
  'AI Cử chỉ': { vi: 'AI Cử chỉ', en: 'AI Gesture', zh: 'AI 手势识别' },
};

const GAME_I18N: Record<string, { name: LocalizedEntry; description: LocalizedEntry }> = {
  wheel: {
    name: { vi: 'Vòng quay Kỳ diệu', en: 'Wonder Wheel', zh: '奇迹幸运大转盘' },
    description: {
      vi: 'Vòng quay 60fps đa sắc, kim gõ Woodblock chậm dần theo quán tính.',
      en: 'Colorful 60fps prize wheel with realistic woodblock ticks and inertia.',
      zh: '60fps 多彩转盘，伴随拟真木鱼指针清脆减速惯性音效。',
    },
  },
  'neon-roulette': {
    name: { vi: 'Bàn xoay Neon Casino', en: 'Neon Roulette', zh: '霓虹轮盘' },
    description: {
      vi: 'Đĩa xoay Neon phát sáng kèm viên bi lăn ngược chiều rơi vào ô tên.',
      en: 'Glowing neon roulette disc with counter-spinning ball dropping onto a name slot.',
      zh: '发光霓虹轮盘搭配反向滚动小球，精准落入学生姓名格。',
    },
  },
  dartboard: {
    name: { vi: 'Phóng Phi tiêu', en: 'Spinning Dartboard', zh: '旋转飞镖盘' },
    description: {
      vi: 'Bia xoay liên tục, giảng viên tự bấm phóng phi tiêu đúng lúc muốn.',
      en: 'Spinning dartboard — throw a dart whenever you want to pick a student.',
      zh: '靶盘持续旋转，教师可随时点击投掷飞镖锁定人选。',
    },
  },
  archery: {
    name: { vi: 'Bắn Cung Vàng', en: 'Golden Archery', zh: '黄金射箭' },
    description: {
      vi: 'Kéo & thả dây cung nhắm vào bia trượt ngang/xoay.',
      en: 'Pull and release the bowstring to hit moving targets.',
      zh: '拉弓蓄力并释放箭矢，瞄准滑动或旋转标靶。',
    },
  },
  'dj-turntable': {
    name: { vi: 'Đĩa than DJ', en: 'DJ Turntable', zh: 'DJ 黑胶打碟台' },
    description: {
      vi: 'Đĩa nhạc xoay theo nhịp beat điện tử, cần gạt kim khóa tên.',
      en: 'Vinyl record spinning to an electronic beat with tonearm lock-on.',
      zh: '唱片随电子节拍高速旋转，唱针落下锁定点名。',
    },
  },
  'pirate-compass': {
    name: { vi: 'La bàn Hải tặc', en: 'Pirate Compass', zh: '海盗罗盘' },
    description: {
      vi: 'Kim la bàn cổ điển dao động từ trường chỉ thẳng tọa độ tên người.',
      en: 'Vintage magnetic compass needle swinging to lock onto a student bearing.',
      zh: '复古航海罗盘磁针摆动，最终指向幸运同学方位。',
    },
  },
  'radar-scan': {
    name: { vi: 'Radar Quét Mục tiêu', en: 'Target Radar Sweep', zh: '目标雷达扫描' },
    description: {
      vi: 'Quét tia xanh trên lưới toàn bộ lớp (tối ưu lớp 50–80 người).',
      en: 'Green radar sweep across the whole class grid (optimized for 50–80 students).',
      zh: '绿色雷达光束扫描全班网格（专为 50–80 人大班优化）。',
    },
  },
  'spotlight-sweep': {
    name: { vi: 'Đèn Sân khấu', en: 'Stage Spotlight', zh: '舞台追光灯' },
    description: {
      vi: 'Chùm đèn rọi nhảy qua lưới thẻ tên và khóa sáng vào 1 người.',
      en: 'Stage spotlight beam hops across name cards before locking onto one student.',
      zh: '舞台聚光灯束在姓名牌矩阵中跳跃，最终定格锁定一人。',
    },
  },
  'duck-race': {
    name: { vi: 'Đường đua Vịt', en: 'Duck Splash Race', zh: '小黄鸭竞速赛' },
    description: {
      vi: 'Vịt vàng bơi bứt tốc vượt mặt cực vui trên làn nước xanh.',
      en: 'Playful yellow ducks dashing and overtaking across blue water lanes.',
      zh: '欢快的小黄鸭在碧蓝水赛道上冲刺反超。',
    },
  },
  'rocket-race': {
    name: { vi: 'Đua Tên lửa Không gian', en: 'Space Rocket Race', zh: '太空火箭竞速' },
    description: {
      vi: 'Tên lửa phóng ngoài vũ trụ kèm hiệu ứng đuôi lửa bùng cháy.',
      en: 'Rockets blasting through deep space with fiery thruster trails.',
      zh: '火箭伴随炽热尾焰喷射在深空赛道全力加速。',
    },
  },
  'f1-race': {
    name: { vi: 'Đua Xe Công thức 1', en: 'Formula 1 Grand Prix', zh: 'F1 方程式赛车' },
    description: {
      vi: 'Xe đua F1 trên đường nhựa với hiệu ứng bứt tốc NITRO!',
      en: 'F1 race cars tearing down asphalt lanes with NITRO boosts.',
      zh: 'F1 赛车在柏油赛道上演 NITRO 氮气加速对决。',
    },
  },
  'horse-race': {
    name: { vi: 'Đua Ngựa Thảo nguyên', en: 'Prairie Horse Derby', zh: '草原赛马' },
    description: {
      vi: 'Phi nước đại trên đồng cỏ, hỗ trợ chọn Về Nhất hoặc Về Chót.',
      en: 'Galloping across green pastures; pick either First Place or Last Place.',
      zh: '骏马在草原奔腾，支持按“第一名”或“最后一名”点名。',
    },
  },
  'dragon-boat': {
    name: { vi: 'Đua Thuyền rồng', en: 'Dragon Boat Regatta', zh: '端午龙舟赛' },
    description: {
      vi: 'Chèo thuyền rồng rực rỡ trên sông kèm tiếng trống cổ vũ.',
      en: 'Vibrant dragon boats paddling downstream to cheering drumbeats.',
      zh: '绚丽龙舟随铿锵鼓点奋勇争先。',
    },
  },
  'mountain-climb': {
    name: { vi: 'Leo núi Chinh phục', en: 'Summit Climb Race', zh: '勇攀高峰' },
    description: {
      vi: 'Leo dốc đứng lên đỉnh núi cắm cờ chiến thắng.',
      en: 'Scale steep mountain slopes to plant the victory flag at the peak.',
      zh: '攀登陡峭山坡，率先登顶插下胜利旗帜。',
    },
  },
  'swim-race': {
    name: { vi: 'Bơi lội Olympic', en: 'Olympic Swim Meet', zh: '奥运游泳接力' },
    description: {
      vi: 'Đường bơi phân làn xanh mát với hiệu ứng bọt nước.',
      en: 'Refreshing lane-divided swimming pool with crisp splash effects.',
      zh: '清爽分道泳池，水花特效伴随全程冲刺。',
    },
  },
  'frog-jump': {
    name: { vi: 'Ếch Nhảy Lá sen', en: 'Frog Lily-Pad Hop', zh: '青蛙荷叶跳' },
    description: {
      vi: 'Các chú ếch xanh nhảy từng bước parabol qua ao sen về đích.',
      en: 'Green frogs hopping in parabolic arcs across lotus ponds to the finish.',
      zh: '小青蛙划出抛物线接连跃过荷塘冲向终点。',
    },
  },
  'mystery-box': {
    name: { vi: 'Hộp quà Bí ẩn', en: 'Mystery Gift Boxes', zh: '神秘盲盒' },
    description: {
      vi: 'Lưới hộp quà đánh số 1..N, mở hộp 3D lật tên người lên bảng.',
      en: 'Numbered 1..N gift grid — open a 3D box to reveal the chosen student.',
      zh: '1..N 编号礼盒矩阵，开启 3D 盲盒揭晓上台同学。',
    },
  },
  'balloon-pop': {
    name: { vi: 'Đập Bóng bay', en: 'Balloon Pop', zh: '戳气球点名' },
    description: {
      vi: 'Chùm bóng bay lơ lửng, chạm nổ "BÙM!" ra tên.',
      en: 'Floating balloons — tap to POP and reveal the lucky name inside.',
      zh: '漂浮彩色气球，点击“砰”地引爆揭晓姓名。',
    },
  },
  'clay-pot': {
    name: { vi: 'Đập Niêu đất', en: 'Folk Clay Pot Smash', zh: '民间敲瓦罐' },
    description: {
      vi: 'Trò chơi dân gian: Đập vỡ niêu đất đung đưa lộ tên sinh viên.',
      en: 'Vietnamese folk game: smash a swinging clay pot to reveal a student name.',
      zh: '越南传统民俗游戏：击碎晃动的陶罐揭晓学生姓名。',
    },
  },
  'treasure-chest': {
    name: { vi: 'Mở Rương Kho báu', en: 'Treasure Chests', zh: '开启宝藏箱' },
    description: {
      vi: 'Rương vàng khóa kín, bật nắp tỏa ánh vàng công bố người được chọn.',
      en: 'Locked golden chests — pop the lid in a golden glow to unveil the pick.',
      zh: '金锁宝箱弹开盖子，金光闪耀揭晓中选同学。',
    },
  },
  'golden-egg': {
    name: { vi: 'Đập Trứng Vàng', en: 'Golden Egg Crack', zh: '砸金蛋' },
    description: {
      vi: 'Chạm nứt vỏ trứng vàng 3D bung Avatar & Tên sinh viên.',
      en: 'Tap to crack a 3D golden egg and pop out an avatar and name.',
      zh: '敲碎 3D 金蛋外壳，弹出头像与学生姓名。',
    },
  },
  'lucky-envelope': {
    name: { vi: 'Hái Lộc Lì xì', en: 'Lucky Red Envelopes', zh: '摘幸运红包' },
    description: {
      vi: 'Phong bao lì xì đỏ may mắn đầu buổi học.',
      en: 'Festive red lucky envelopes to kick off class engagement.',
      zh: '喜庆红包装满好运，适合课堂开场互动抽选。',
    },
  },
  'fortune-cookie': {
    name: { vi: 'Bẻ Bánh quy May mắn', en: 'Fortune Cookies', zh: '幸运饼干' },
    description: {
      vi: 'Bẻ đôi bánh quy giòn rút dải giấy ghi tên sinh viên.',
      en: 'Snap open crispy fortune cookies to pull out a student name slip.',
      zh: '掰开酥脆幸运饼干，抽出写有学生姓名的纸条。',
    },
  },
  'memory-flip': {
    name: { vi: 'Lật Thẻ bài 3D', en: '3D Card Flip', zh: '3D 翻牌' },
    description: {
      vi: 'Bộ thẻ bài úp lật xoay 180 độ mượt mà.',
      en: 'Face-down card deck with silky 180-degree 3D flip animations.',
      zh: '背面朝上的牌组，流畅 180 度 3D 翻转揭晓姓名。',
    },
  },
  'gold-miner': {
    name: { vi: 'Đào Vàng Cổ điển', en: 'Classic Gold Miner', zh: '经典黄金矿工' },
    description: {
      vi: 'Thả móc câu kéo khối vàng mang tên sinh viên lên.',
      en: 'Drop the swinging claw to reel up a gold nugget bearing a student name.',
      zh: '放下摆动钩爪，拉起写有学生姓名的金块。',
    },
  },
  'scratch-card': {
    name: { vi: 'Thẻ cào Bạc', en: 'Silver Scratch Card', zh: '银色刮刮卡' },
    description: {
      vi: 'Rê chuột/tay cào lớp phủ bạc trên máy chiếu để dần hé lộ tên.',
      en: 'Scratch away the silver foil on the projector screen to gradually unveil a name.',
      zh: '用鼠标或触控刮开银色涂层，逐步揭晓学生姓名。',
    },
  },
  plinko: {
    name: { vi: 'Bảng Đinh Plinko', en: 'Plinko Pegboard', zh: 'Plinko 弹珠钉板' },
    description: {
      vi: 'Thả bóng từ đỉnh qua ma trận chốt đinh nảy zíc-zắc rơi vào ô tên.',
      en: 'Drop a ball through a zig-zag peg matrix into a bottom name bin.',
      zh: '小球从顶部落下，经钉阵多次弹跳落入底部姓名槽。',
    },
  },
  'gacha-capsule': {
    name: { vi: 'Máy quay Bóng Gacha', en: 'Gacha Capsule Machine', zh: '扭蛋机抽奖' },
    description: {
      vi: 'Quả cầu nảy vật lý trong lồng kính rơi xuống ống và bung mở tên.',
      en: 'Physics-simulated capsules bouncing in the dome before dropping open.',
      zh: '玻璃舱内扭蛋真实物理弹跳，滚落出口并弹开揭晓。',
    },
  },
  'bamboo-sticks': {
    name: { vi: 'Rút Thẻ Tre', en: 'Bamboo Fortune Sticks', zh: '摇签筒抽竹签' },
    description: {
      vi: 'Lắc ống xăm tre lách tách rơi vọt ra 1 thẻ tên.',
      en: 'Shake the bamboo cylinder until one fortune stick pops out.',
      zh: '摇动竹签筒发出清脆响声，弹出一根幸运姓名签。',
    },
  },
  'slot-machine': {
    name: { vi: 'Máy Xèng 3 Cuộn', en: 'Triple Slot Machine', zh: '三轴老虎机' },
    description: {
      vi: 'Quay 3 cuộn song song, gọi cùng lúc 1, 2 hoặc 3 sinh viên!',
      en: 'Spin 3 parallel reels to call 1, 2, or 3 students at once!',
      zh: '三轴同步滚动，支持一次同时抽取 1、2 或 3 名学生！',
    },
  },
  'battle-royale': {
    name: { vi: 'Loại trừ Sinh tồn', en: 'Survival Elimination', zh: '大逃杀淘汰赛' },
    description: {
      vi: 'Loại dần từng nhóm nhỏ mỗi giây đến người sống sót cuối cùng.',
      en: 'Eliminate waves every second down to the last student standing.',
      zh: '每秒淘汰一批，紧张角逐直至最后一位幸存者胜出。',
    },
  },
  'bomb-pass': {
    name: { vi: 'Chuyền Bom Hẹn giờ', en: 'Time-Bomb Pass', zh: '定时炸弹传递' },
    description: {
      vi: 'Bom chuyền qua các thẻ tên, hết giờ nổ trúng ai người đó lên bảng.',
      en: 'A ticking bomb hops across name cards — whoever holds it at zero goes up!',
      zh: '定时炸弹在姓名牌间飞速传递，倒计时结束炸中者上台！',
    },
  },
  'team-draft': {
    name: { vi: 'Xếp đội Siêu tốc', en: 'Instant Team Draft', zh: '极速智能分组' },
    description: {
      vi: 'Chia N nhóm nhanh, cân bằng giới tính, chọn Nhóm trưởng & xuất Excel.',
      en: 'Split into N balanced teams with gender balance, team leads & Excel export.',
      zh: '快速分成 N 组，支持男女均衡、选定组长并导出 Excel。',
    },
  },
  'turn-order': {
    name: { vi: 'Thứ tự Thuyết trình', en: 'Presentation Order', zh: '汇报出场顺序' },
    description: {
      vi: 'Xáo trộn thứ tự 1..N, lật từng lượt hoặc toàn bảng & xuất Excel.',
      en: 'Shuffle speaking order 1..N, reveal one by one or all at once & export.',
      zh: '随机打乱 1..N 出场顺序，支持逐一翻开或全表公布并导出。',
    },
  },
  'pair-match': {
    name: { vi: 'Ghép cặp Ngẫu nhiên', en: 'Random Pair Matcher', zh: '随机双人配对' },
    description: {
      vi: 'Ghép đôi 1–1 cho bài tập cặp hoặc chấm chéo Peer Review.',
      en: 'Create 1-on-1 pairs for partner exercises or Peer Review matching.',
      zh: '一对一随机配对，适合双人练习或互评分组。',
    },
  },
  'captain-draft': {
    name: { vi: 'Bầu Đội trưởng & Chia quân', en: 'Captain Pick & Draft', zh: '选队长并分队' },
    description: {
      vi: 'Chọn N Đội trưởng trước, sau đó chia quân ngẫu nhiên vào từng đội.',
      en: 'Elect N team captains first, then randomly draft members into each squad.',
      zh: '先选出 N 名队长，再随机分配队员加入各支队伍。',
    },
  },
  'cho-ruot-kiem-tra-bai': {
    name: { vi: 'Chó Rượt Kiểm Tra Bài', en: 'Campus Dog Recitation Chase', zh: '校门小狗追查背书' },
    description: {
      vi: 'Cả lớp học sinh chạy tán loạn trước cổng trường Việt Nam, chú chó rượt và chốt 1 bạn nhảy Cha Cha Cha!',
      en: 'Students dash outside a Vietnamese school gate while a playful dog chases and locks one winner dancing Cha Cha Cha!',
      zh: '全班同学在越南校门口四散奔跑，小狗追逐锁定一名幸运同学跳起恰恰舞！',
    },
  },
  'hai-xoai-cham-muoi': {
    name: { vi: 'Hái Xoài Chấm Muối Tôm', en: 'Mango Tree Harvest', zh: '摘芒果蘸虾盐' },
    description: {
      vi: 'Cây xoài cổ thụ trĩu quả mang tên cả lớp, chọc hụt kiến cắn, Anh Ba ra tay hạ xoài võ Thiếu Lâm!',
      en: 'An old mango tree laden with student-named fruit — watch for ant bites until Big Bro harvests with kung-fu!',
      zh: '百年芒果树结满写有全班姓名的芒果，小心蚂蚁咬，阿三哥施展功夫敲落果王！',
    },
  },
  'rong-ran-len-may': {
    name: { vi: 'Rồng Rắn Lên Mây', en: 'Dragon Snake Folk Game', zh: '传统舞龙蛇捉尾巴' },
    description: {
      vi: 'Đoàn rồng rắn nối đuôi uốn lượn trên sân đình, đối đáp Thầy Thuốc và chộp khúc đuôi kịch tính!',
      en: 'A winding student chain across the village courtyard chanting with the Herbalist before grabbing the tail!',
      zh: '同学们在村庭院连成长龙穿梭走位，与医官对答后惊险捕捉龙尾！',
    },
  },
  'ngoi-sao-may-man': {
    name: { vi: 'Ngôi Sao May Mắn', en: '3D Lucky Star Globe', zh: '3D 幸运星穹' },
    description: {
      vi: 'Quả cầu ngôi sao 3D xoay giữa bầu trời đêm, chọn 1–5 ngôi sao bay ra giữa màn hình rực rỡ!',
      en: 'A glowing 3D star sphere in the night sky launching 1–5 lucky stars center stage!',
      zh: '夜空中旋转的 3D 星球仪，绽放飞出 1–5 颗幸运之星！',
    },
  },
  'nguoi-ay-la-ai': {
    name: { vi: 'Người Ấy Là Ai?', en: 'Who Is That Mystery Photo?', zh: '神秘大咖是谁？' },
    description: {
      vi: 'Sân khấu rèm đỏ nhạc cao trào bật tung ảnh học sinh bí ẩn — ảnh chỉ lưu tạm trên RAM, tải lại trang tự xóa.',
      en: 'Red-curtain dramatic stage reveals a mystery student photo (kept in RAM only, auto-cleared on reload).',
      zh: '红幕舞台高燃配乐揭晓神秘学生照片（照片仅暂存内存，刷新即自动销毁）。',
    },
  },
  'chuyen-do-vuot-song': {
    name: { vi: 'Chuyến Đò Vượt Sóng', en: 'Stormy River Ferry', zh: '乘渡船破浪过河' },
    description: {
      vi: 'Cả lớp ngồi đò gỗ vượt sóng gió sấm chớp về bến trường làng — cập bến lộ diện ngay 1–5 bạn ngủ gục lên bảng!',
      en: 'The class rides a wooden ferry through lightning waves to the village dock, spotlighting 1–5 sleepyheads!',
      zh: '全班乘木船冒风雨雷电驶向乡间码头，靠岸揭晓 1–5 位打盹上台同学！',
    },
  },
  'nhay-du-tra-bai': {
    name: { vi: 'Nhảy Dù Trả Bài', en: 'Parachute Recitation Drop', zh: '高空跳伞答题' },
    description: {
      vi: 'Cả lớp bung dù lượn nhảy khỏi vách đá, né sét đánh đen thui & vịt trời — ai bay gần nhất lên bảng trả bài!',
      en: 'Parachutists leap from cliffs dodging lightning and wild ducks — closest flyer takes the spotlight!',
      zh: '全班背起降落伞跃下悬崖，躲避闪电与飞鸭，最靠近落点者上台答题！',
    },
  },
  'gianh-ghe-am-nhac': {
    name: { vi: 'Giành Ghế Âm Nhạc', en: 'Schoolyard Musical Chairs', zh: '校园抢椅子大赛' },
    description: {
      vi: 'Cả lớp nhảy vòng quanh dãy ghế nhựa đỏ ngoài sân trường — nhạc tắt đột ngột, bạn nào chậm chân không có ghế sẽ lên bảng!',
      en: 'Dance around red plastic schoolyard chairs — when the music cuts off, whoever misses a seat goes up!',
      zh: '全班绕着操场红塑料椅起舞——音乐骤停时没抢到椅子的同学上台！',
    },
  },
  'chiec-ghe-cuoi-cung': {
    name: { vi: 'Chiếc Ghế Cuối Cùng', en: 'The Last Chair Showdown', zh: '最后一把椅子终极对决' },
    description: {
      vi: 'Phiên bản hoạt hình kịch tính có Chú Tư dừng giả, cảnh cắt lao tranh chiếc ghế cuối cùng và Plot Twist Bác Bảo Vệ / Mèo Mun cứu!',
      en: 'Dramatic animated edition with fake-out pauses, dash-for-the-last-chair closeups & unexpected plot twists!',
      zh: '戏剧动画加强版：四叔假停整蛊、冲刺抢终极椅特写以及保安/黑猫神反转救援！',
    },
  },
  'ong-gia-noel-phat-qua': {
    name: { vi: 'Ông Già Noel Phát Quà', en: 'Santa Chimney Gift Drop', zh: '圣诞老人烟囱派礼' },
    description: {
      vi: 'Ông già Noel cưỡi xe tuần lộc bay qua xóm nhà tuyết cùng nhạc Jingle Bells, thả quà siêu to xuống ống khói chọn 1–N bạn lên bảng!',
      en: 'Santa flies his reindeer sleigh over snowy roofs to Jingle Bells, dropping giant gifts down chimneys to pick 1–N students!',
      zh: '圣诞老人乘驯鹿雪橇伴随铃儿响叮当掠过雪屋，向烟囱投下超大礼物抽取 1–N 名学生！',
    },
  },
  'meo-quay-cay-thong': {
    name: { vi: 'Mèo Quậy Cây Thông Noel', en: 'Mischievous Cats & Xmas Tree', zh: '调皮猫咪闹圣诞树' },
    description: {
      vi: 'Mèo trắng mặt quạu húc gốc, mèo cam khều ngọn rung rơi đồ trang trí mang tên học sinh vào giỏ quà cùng nhạc Giáng Sinh vui nhộn!',
      en: 'Grumpy white cat rams the trunk while orange cat bats ornaments bearing student names into the gift basket!',
      zh: '傲娇白猫撞树干、橘猫扒拉树梢，把挂着学生姓名的圣诞装饰晃进礼物篮！',
    },
  },
  'cuoc-dua-ong-gia-noel': {
    name: { vi: 'Cuộc Đua Ông Già Noel', en: 'Santa Snow Sprint', zh: '圣诞老人雪地竞速' },
    description: {
      vi: 'Cả lớp hóa thân thành đoàn Ông già Noel vác bao quà chạy đua tính giờ trên tuyết — người về nhất ngồi xe Tuần lộc ăn mừng!',
      en: 'Every student becomes a sack-carrying Santa racing across snow — winner celebrates aboard the reindeer sleigh!',
      zh: '全班化身背礼物袋的圣诞老人在雪地竞速冲刺，第一名乘驯鹿雪橇欢庆！',
    },
  },
  'ufo-abduction': {
    name: { vi: 'Đĩa Bay UFO Bắt Người', en: 'Neon UFO Abduction', zh: '霓虹飞碟牵引抽人' },
    description: {
      vi: 'Đĩa bay UFO neon quét tia sáng trên phố chiều hoàng hôn bắt 1–N bạn lên tàu — cực vui khi bật chế độ Lật kèo!',
      en: 'A neon UFO sweeps twilight streets beaming 1–N students aboard — hilarious with Plot Twist mode on!',
      zh: '霓虹飞碟在黄昏街头扫射光束吸入 1–N 名学生，开启“神反转”模式更欢乐！',
    },
  },
  'truyen-bong-3d': {
    name: { vi: 'Truyền Bóng Nổ 3D', en: '3D Classroom Balloon Pop', zh: '3D 教室击鼓传炸弹气球' },
    description: {
      vi: 'Lớp học 3D góc quay bám sát quả bóng căng phồng truyền tay qua từng bàn rồi BỤP! Có thiết lập riêng chỉ định sẵn kín đáo.',
      en: '3D classroom chase-cam follows an inflating balloon passed desk to desk until POP! Includes discreet preset pick.',
      zh: '3D 教室第一视角紧随不断膨胀的气球传遍课桌直到“砰”！支持教师私密预选功能。',
    },
  },
  'den-do-den-xanh-3d': {
    name: { vi: 'Đèn Đỏ Đèn Xanh 3D', en: '3D Red Light Green Light', zh: '3D 红灯停绿灯行' },
    description: {
      vi: 'Sân chơi 3D Squid Game cực vui: Búp bê quay đầu quét laser Đèn Đỏ Đèn Xanh — bạn bị loại / về chót sẽ lên bảng!',
      en: 'Playful 3D Red Light Green Light arena: the doll turns and scans lasers — caught or last-place picks go up!',
      zh: '超好玩 3D 木头人赛场：玩偶转身激光扫描“红灯停绿灯行”——被淘汰或垫底同学上台！',
    },
  },
  'ong-kinh-may-man': {
    name: { vi: 'Ống Kính May Mắn', en: 'AI Lucky Lens', zh: 'AI 幸运镜头点名' },
    description: {
      vi: 'Quét khuôn mặt trực tiếp bằng Camera AI để chọn ngẫu nhiên 1 bạn hoặc ghép cặp 2 bạn ngay trên lớp.',
      en: 'Scan classroom faces live via AI Camera to randomly spotlight 1 student or match 2 students.',
      zh: '通过 AI 摄像头实时扫描教室人脸，课堂即时随机锁定 1 名同学或两两配对。',
    },
  },
  'nguoi-tuyet-ruot-bat': {
    name: { vi: 'Người Tuyết Rượt Bắt', en: 'Snowman Chase', zh: '雪人冰场追逐' },
    description: {
      vi: '3 chú Người Tuyết Chibi đuổi bắt cả lớp trên sân băng Giáng Sinh có pha trượt băng, nhảy hố nước & Slow-Mo chạm tên cực hài!',
      en: 'Three chibi snowmen chase the class across a Christmas ice rink with ice slides, puddle jumps, and hilarious slow-mo tags!',
      zh: '三只 Q 版雪人在圣诞冰场追逐全班，带有滑冰冲刺、跳水坑与爆笑慢动作点名！',
    },
  },
  'ban-tay-than-ky': {
    name: { vi: 'Bàn Tay Thần Kỳ (AI)', en: 'Magic Hand AI Gesture', zh: 'AI 神奇手势点名' },
    description: {
      vi: 'Giơ 1–5 ngón tay trước Camera AI để gọi đúng 1–5 học sinh trên nông trại thú cưng, tích hợp sẵn bộ câu hỏi & cộng điểm Sổ Lớp!',
      en: 'Hold up 1–5 fingers before the AI Camera to summon 1–5 students on a pet farm with built-in quiz & gradebook bonus!',
      zh: '在 AI 摄像头前比出 1–5 根手指即可唤醒萌宠农场点选 1–5 名学生，内置随堂题库与班级加分！',
    },
  },
};

export function getLocalizedMinigameCategoryLabel(id: MinigameCategory | 'ALL'): string {
  const entry = CATEGORY_I18N[id];
  return entry ? tx(entry) : id;
}

export function getLocalizedMinigameBadge(badge?: string): string | undefined {
  if (!badge) return undefined;
  const entry = BADGE_I18N[badge];
  return entry ? tx(entry) : badge;
}

export function getLocalizedMinigameName(id: string, fallback: string): string {
  const entry = GAME_I18N[id]?.name;
  return entry ? tx(entry) : fallback;
}

export function getLocalizedMinigameDescription(id: string, fallback: string): string {
  const entry = GAME_I18N[id]?.description;
  return entry ? tx(entry) : fallback;
}

export function getLocalizedMinigamePlugin(plugin: MinigamePlugin): MinigamePlugin {
  return {
    ...plugin,
    name: getLocalizedMinigameName(plugin.id, plugin.name),
    description: getLocalizedMinigameDescription(plugin.id, plugin.description),
    badge: getLocalizedMinigameBadge(plugin.badge),
  };
}
