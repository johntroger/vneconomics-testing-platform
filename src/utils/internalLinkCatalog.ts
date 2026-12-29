import {
  INTERNAL_LINK_SNAPSHOT_COURSES,
  INTERNAL_LINK_SNAPSHOT_MINIGAMES,
} from '../data/internalLinkSnapshot.ts';
import type { LmsCatalogCourse } from '../types/lms.ts';
import {
  extractCourseCredits,
  resolveCatalogCategory,
} from './lmsCatalogFilter.ts';
import {
  buildBalancedInternalLinkGraph,
  buildEntityLexicon,
  buildLexiconTrie,
  canonicalizeInternalPath,
  extractShortEntityName,
  type BalancedLinkGraph,
  type InternalLinkNode,
  type LexiconTrie,
  type LinkLang,
  type StrategicConcept,
} from './internalLinkEngine.ts';

/**
 * Core public hubs & standalone classroom tools (all canonical paths in sitemap.xml).
 * Strict trilingual purity: no Vietnamese diacritics in `en`/`zh`, no CJK in `en`.
 */
export const CORE_PLATFORM_NODES: InternalLinkNode[] = [
  {
    path: '/',
    silo: 'HUB',
    group: 'PLATFORM_HUB',
    title: {
      vi: 'VNEconomics Testing Platform — Trang chủ',
      en: 'VNEconomics Testing Platform — Home',
      zh: 'VNEconomics 教学与考试平台 — 首页',
    },
    shortTitle: {
      vi: 'VNEconomics Testing Platform',
      en: 'VNEconomics Testing Platform',
      zh: 'VNEconomics 教学平台',
    },
    description: {
      vi: 'Cổng thi trắc nghiệm chống gian lận, lớp học tương tác, điểm danh QR, Minigame gọi tên và 54+ Khóa học Mở LMS miễn phí.',
      en: 'Anti-cheat online exam portal, interactive classroom tools, QR attendance, classroom minigames, and 54+ free open LMS courses.',
      zh: '防作弊在线考试门户、互动课堂工具、扫码考勤、课堂小游戏与 54+ 门免费开放 LMS 课程。',
    },
    tags: ['platform', 'exam', 'classroom', 'lms', 'minigame', 'hub'],
    quality: 1.0,
  },
  {
    path: '/lms',
    silo: 'HUB',
    group: 'LMS_HUB',
    title: {
      vi: 'Cổng LMS & Thư viện Khóa học Mở Miễn phí',
      en: 'LMS Portal & Free Open Course Library',
      zh: 'LMS 学习门户与免费开放课程库',
    },
    shortTitle: {
      vi: 'Cổng LMS Mở',
      en: 'Open LMS Portal',
      zh: '开放 LMS 门户',
    },
    description: {
      vi: 'Thư viện 54+ khóa học mở 3 ngôn ngữ Kinh tế, Marketing, Quản trị, Công nghệ số, Ngoại ngữ kèm Quiz, Flashcards và Chứng chỉ NFT.',
      en: 'Trilingual library of 54+ free open courses in Economics, Marketing, Management, Digital Tech, and Languages with Quizzes, Flashcards, and NFT Certificates.',
      zh: '涵盖经济、营销、管理、数字技术与外语的 54+ 门三语免费开放课程库，内置测验、闪卡与 NFT 证书。',
    },
    tags: ['lms', 'courses', 'flashcards', 'quiz', 'certificate', 'nft', 'economics', 'marketing'],
    quality: 1.0,
  },
  {
    path: '/minigame',
    silo: 'HUB',
    group: 'MINIGAME_HUB',
    title: {
      vi: 'Kho Minigame Gọi tên, Chia nhóm & Game Việt',
      en: 'Classroom Minigame Hub: Name Pickers & Team Games',
      zh: '课堂点名、分组与特色小游戏中心',
    },
    shortTitle: {
      vi: 'Kho Minigame Lớp học',
      en: 'Classroom Minigame Hub',
      zh: '课堂小游戏中心',
    },
    description: {
      vi: '54+ minigame 60fps gọi tên ngẫu nhiên, đua tốc độ, vòng quay, chia nhóm, Game Việt học đường và Camera AI chiếu máy chiếu.',
      en: '54+ 60fps classroom minigames for random name picking, speed races, prize wheels, team drafting, campus themes, and AI camera interaction.',
      zh: '54+ 款 60fps 课堂小游戏，支持随机点名、竞速赛、大转盘、随机分组、校园主题与 AI 摄像头互动。',
    },
    tags: ['minigame', 'classroom', 'wheel', 'race', 'team', 'camera-ai', 'vietnam'],
    quality: 1.0,
  },
  {
    path: '/huong-dan',
    silo: 'HUB',
    group: 'DOCS_HUB',
    title: {
      vi: 'Cẩm nang Hướng dẫn Giảng viên',
      en: 'Instructor Handbook & User Guide',
      zh: '教师操作指南与使用手册',
    },
    shortTitle: {
      vi: 'Cẩm nang Giảng viên',
      en: 'Instructor Handbook',
      zh: '教师操作指南',
    },
    description: {
      vi: 'Hướng dẫn từng bước cả 12 Tab Cổng Giảng viên, quy trình tạo đề thi, chấm OMR, LMS, Live Game và bộ câu hỏi FAQ.',
      en: 'Step-by-step guide covering all 12 Instructor Portal tabs, exam authoring, OMR camera grading, LMS setup, Live Games, and FAQs.',
      zh: '分步详解教师后台全部 12 个功能模块、试卷生成、OMR 拍照阅卷、LMS 课程与常见问题。',
    },
    tags: ['guide', 'handbook', 'instructor', 'exam', 'lms', 'omr', 'faq'],
    quality: 0.95,
  },
  {
    path: '/kahoot',
    silo: 'TOOL',
    group: 'INTERACTIVE_CLASS',
    title: {
      vi: 'Kahoot Live Studio — Thi đua Trắc nghiệm Trực tiếp',
      en: 'Kahoot Live Studio — Real-Time Classroom Quiz Arena',
      zh: 'Kahoot 实时答题竞技工作室',
    },
    shortTitle: {
      vi: 'Kahoot Live Studio',
      en: 'Kahoot Live Studio',
      zh: 'Kahoot 实时答题',
    },
    description: {
      vi: 'Tạo và chiếu phòng thi đua trắc nghiệm thời gian thực với bảng xếp hạng trực tiếp, mã PIN 6 số và nhập câu hỏi nhanh từ Word/Excel.',
      en: 'Host real-time classroom quiz competitions with live leaderboards, 6-digit PIN join codes, and fast Word/Excel question import.',
      zh: '创建并投屏实时课堂答题竞赛，支持实时排行榜、6 位 PIN 码加入与 Word/Excel 快速导题。',
    },
    tags: ['kahoot', 'quiz', 'live-game', 'classroom', 'minigame', 'interactive'],
    quality: 0.9,
  },
  {
    path: '/play',
    silo: 'TOOL',
    group: 'INTERACTIVE_CLASS',
    title: {
      vi: 'Tham gia Phòng Game Live (Nhập Mã PIN)',
      en: 'Join Live Classroom Game (Enter PIN)',
      zh: '加入课堂实时答题游戏（输入 PIN 码）',
    },
    shortTitle: {
      vi: 'Cổng Tham gia Game Live',
      en: 'Live Game Join Portal',
      zh: '实时游戏加入入口',
    },
    description: {
      vi: 'Cổng dành cho sinh viên nhập Mã PIN 6 số hoặc quét QR để vào phòng thi đua Kahoot Live trực tiếp trên điện thoại.',
      en: 'Student entry portal to enter a 6-digit PIN or scan a QR code and join live classroom quiz games on mobile.',
      zh: '学生输入 6 位 PIN 码或扫码即可用手机加入课堂实时答题竞赛的专属入口。',
    },
    tags: ['kahoot', 'live-game', 'pin', 'student', 'quiz', 'interactive'],
    quality: 0.8,
  },
  {
    path: '/attend',
    silo: 'TOOL',
    group: 'CLASSROOM_OPS',
    title: {
      vi: 'Điểm danh QR & GPS Lớp học',
      en: 'QR & GPS Classroom Attendance Check-In',
      zh: '二维码与 GPS 课堂考勤签到',
    },
    shortTitle: {
      vi: 'Điểm danh QR Lớp học',
      en: 'QR Attendance Check-In',
      zh: '扫码课堂考勤',
    },
    description: {
      vi: 'Sinh viên quét mã QR động và xác thực khoảng cách GPS chống điểm danh hộ, tự động đồng bộ vào Sổ điểm lớp.',
      en: 'Students scan rotating QR codes with GPS proximity verification to prevent proxy attendance, synced automatically to the gradebook.',
      zh: '学生扫描动态二维码并结合 GPS 距离校验防止代签，考勤记录自动同步至成绩册。',
    },
    tags: ['attendance', 'qr', 'gps', 'classroom', 'gradebook', 'student'],
    quality: 0.85,
  },
  {
    path: '/poll',
    silo: 'TOOL',
    group: 'INTERACTIVE_CLASS',
    title: {
      vi: 'Quick Poll Studio — Khảo sát & Word Cloud Trực tiếp',
      en: 'Quick Poll Studio — Live Classroom Polls & Word Clouds',
      zh: 'Quick Poll 实时投票与词云工作室',
    },
    shortTitle: {
      vi: 'Quick Poll Studio',
      en: 'Quick Poll Studio',
      zh: 'Quick Poll 实时投票',
    },
    description: {
      vi: 'Tạo slide khảo sát nhanh kiểu Mentimeter, biểu đồ cột, Word Cloud, thang đo Likert và thẻ quét QR Voting không cần điện thoại.',
      en: 'Create Mentimeter-style live polls, bar charts, word clouds, Likert scales, and paper QR voting card scans.',
      zh: '创建类 Mentimeter 实时投票幻灯片、柱状图、词云、量表评分与免手机纸质 QR 卡片扫描投票。',
    },
    tags: ['poll', 'wordcloud', 'survey', 'interactive', 'classroom', 'qr'],
    quality: 0.9,
  },
  {
    path: '/vote',
    silo: 'TOOL',
    group: 'INTERACTIVE_CLASS',
    title: {
      vi: 'Bình chọn Trực tiếp (Nhập Mã PIN Poll)',
      en: 'Live Poll Voting (Enter Poll PIN)',
      zh: '实时课堂投票入口（输入投票 PIN 码）',
    },
    shortTitle: {
      vi: 'Cổng Bình chọn Trực tiếp',
      en: 'Live Poll Voting',
      zh: '实时投票入口',
    },
    description: {
      vi: 'Sinh viên nhập Mã PIN để gửi phiếu bình chọn, từ khóa Word Cloud và phản hồi ẩn danh lên màn hình máy chiếu giảng viên.',
      en: 'Students enter a PIN to submit votes, word-cloud keywords, and anonymous responses straight to the classroom projector.',
      zh: '学生输入 PIN 码即可提交投票、词云关键词与匿名反馈，实时呈现在课堂大屏上。',
    },
    tags: ['poll', 'vote', 'wordcloud', 'student', 'interactive', 'classroom'],
    quality: 0.8,
  },
  {
    path: '/peer',
    silo: 'TOOL',
    group: 'ASSESSMENT_TOOLS',
    title: {
      vi: 'Đánh giá Đồng đẳng Sinh viên (Peer Review)',
      en: 'Student Peer Review & Group Evaluation',
      zh: '学生同伴互评与小组评分',
    },
    shortTitle: {
      vi: 'Đánh giá Đồng đẳng',
      en: 'Peer Review Portal',
      zh: '学生同伴互评',
    },
    description: {
      vi: 'Sinh viên chấm điểm thuyết trình nhóm theo Rubric chuẩn, tính trung vị cắt ngọn chống thiên vị và phân bổ điểm thành viên.',
      en: 'Students score group presentations using structured rubrics with trimmed-median anti-bias calculation and fair member weighting.',
      zh: '学生依据标准量规为小组展示评分，采用截尾中位数防偏差算法并公平分配小组成员得分。',
    },
    tags: ['peer-review', 'rubric', 'presentation', 'assessment', 'classroom', 'student'],
    quality: 0.85,
  },
  {
    path: '/cham-thuyet-trinh',
    silo: 'TOOL',
    group: 'ASSESSMENT_TOOLS',
    title: {
      vi: 'Chấm Thuyết Trình Nhóm (Rubric 4 Tiêu chí)',
      en: 'Group Presentation Grading (4-Level Rubric)',
      zh: '小组展示量规评分工具',
    },
    shortTitle: {
      vi: 'Chấm Thuyết Trình Nhóm',
      en: 'Presentation Grading',
      zh: '小组展示评分',
    },
    description: {
      vi: 'Bảng chấm thuyết trình nhóm chuẩn Rubric 4 mức kết hợp 70% điểm giảng viên và 30% trung vị đánh giá đồng đẳng của cả lớp.',
      en: 'Structured 4-level presentation rubric combining 70% instructor score with 30% class peer-review trimmed median.',
      zh: '四级量规小组展示评分系统，结合 70% 教师评分与 30% 全班同伴互评截尾中位数。',
    },
    tags: ['presentation', 'rubric', 'peer-review', 'assessment', 'gradebook', 'instructor'],
    quality: 0.88,
  },
  {
    path: '/thao-luan-nhom',
    silo: 'TOOL',
    group: 'INTERACTIVE_CLASS',
    title: {
      vi: 'Bảng Thảo Luận Nhóm (VNE Padlet Studio)',
      en: 'Group Discussion Board (VNE Padlet Studio)',
      zh: '小组讨论协作白板（VNE Padlet Studio）',
    },
    shortTitle: {
      vi: 'Bảng Thảo Luận Nhóm',
      en: 'Group Discussion Board',
      zh: '小组讨论协作白板',
    },
    description: {
      vi: 'Bảng thảo luận trực quan 4 bố cục kiểu Padlet (Cột nhóm, Tường gạch, Dòng tin, Canvas 2D), vẽ Sketch, đính kèm media và chấm điểm.',
      en: 'Visual Padlet-style discussion board with 4 layouts (Shelf, Wall, Stream, 2D Canvas), freehand sketchpad, media embeds, and grading.',
      zh: '类 Padlet 四种布局协作讨论板（分组栏、砖墙、信息流、2D 画布），支持手绘草图、多媒体嵌入与评分。',
    },
    tags: ['discussion', 'padlet', 'collaboration', 'classroom', 'interactive', 'rubric'],
    quality: 0.9,
  },
  {
    path: '/tra-cuu',
    silo: 'TOOL',
    group: 'CLASSROOM_OPS',
    title: {
      vi: 'Cổng Tra Cứu Học Tập & Hộ chiếu Sinh viên',
      en: 'Student Learning Passport & Grade Lookup',
      zh: '学生学习护照与平时成绩查询',
    },
    shortTitle: {
      vi: 'Tra Cứu Học Tập Sinh viên',
      en: 'Student Grade Lookup',
      zh: '学生成绩查询',
    },
    description: {
      vi: 'Sinh viên nhập MSSV để tra cứu điểm chuyên cần, điểm cộng Minigame, kết quả thi và cảnh báo điều kiện dự thi.',
      en: 'Students enter their student ID to check attendance, minigame bonus points, exam scores, and exam eligibility alerts.',
      zh: '学生输入学号即可查询考勤记录、课堂小游戏加分、考试成绩与考勤预警状态。',
    },
    tags: ['passport', 'gradebook', 'attendance', 'student', 'exam', 'lookup'],
    quality: 0.85,
  },
  {
    path: '/verify',
    silo: 'TOOL',
    group: 'LMS_HUB',
    title: {
      vi: 'Xác thực Chứng chỉ & Huy hiệu NFT LMS',
      en: 'LMS Certificate & NFT Badge Verification',
      zh: 'LMS 课程证书与 NFT 徽章验证',
    },
    shortTitle: {
      vi: 'Xác thực Chứng chỉ NFT',
      en: 'Certificate Verification',
      zh: '证书与 NFT 验证',
    },
    description: {
      vi: 'Tra cứu công khai tính xác thực của chứng chỉ hoàn thành khóa học LMS và huy hiệu NFT bằng mã chứng chỉ hoặc quét QR.',
      en: 'Publicly verify LMS course completion certificates and on-chain NFT badges using a credential code or QR scan.',
      zh: '通过证书编号或扫描二维码公开核验 LMS 结业证书与链上 NFT 徽章真伪。',
    },
    tags: ['verify', 'certificate', 'nft', 'blockchain', 'lms', 'credential'],
    quality: 0.88,
  },
  {
    path: '/founder',
    silo: 'HUB',
    group: 'PLATFORM_HUB',
    title: {
      vi: 'Giới thiệu Hệ sinh thái & Nhà sáng lập VNEconomics',
      en: 'About VNEconomics Ecosystem & Founder',
      zh: '关于 VNEconomics 生态与创始人',
    },
    shortTitle: {
      vi: 'Nhà sáng lập VNEconomics',
      en: 'VNEconomics Founder',
      zh: 'VNEconomics 创始人',
    },
    description: {
      vi: 'Sứ mệnh giáo dục mở, đội ngũ phát triển và kiến trúc công nghệ của hệ sinh thái học tập – kiểm tra VNEconomics.',
      en: 'Open education mission, development story, and platform architecture behind the VNEconomics learning and testing ecosystem.',
      zh: '了解 VNEconomics 开放教育使命、团队理念以及在线学习与测评平台的技术架构。',
    },
    tags: ['founder', 'about', 'platform', 'lms', 'open-education', 'hub'],
    quality: 0.85,
  },
];

/** Strategic concepts per language for Layer 1 contextual auto-linking */
export const STRATEGIC_CONCEPTS_BY_LANG: Record<LinkLang, StrategicConcept[]> = {
  vi: [
    { term: 'Kinh tế Vĩ mô', href: '/lms/MACRO1', priority: 105 },
    { term: 'Kinh tế Vi mô', href: '/lms/MICRO1', priority: 105 },
    { term: 'Kinh tế Quốc tế', href: '/lms/INTE01', priority: 105 },
    { term: 'Thống kê Kinh doanh', href: '/lms/STAT01', priority: 105 },
    { term: 'Xác suất Thống kê', href: '/lms/XSTK01', priority: 105 },
    { term: 'Nguyên lý Kế toán', href: '/lms/NLKT01', priority: 105 },
    { term: 'Marketing Số', href: '/lms/DIGM01', priority: 105 },
    { term: 'Digital Marketing', href: '/lms/DIGM01', priority: 104 },
    { term: 'Nguyên lý Marketing', href: '/lms/MRKT01', priority: 105 },
    { term: 'Quản trị Thương hiệu', href: '/lms/BRND01', priority: 105 },
    { term: 'Quan hệ Công chúng', href: '/lms/PRMG01', priority: 105 },
    { term: 'Thương mại Điện tử', href: '/lms/ECOM01', priority: 105 },
    { term: 'Chuỗi khối', href: '/lms/BLOC01', priority: 102 },
    { term: 'Blockchain', href: '/lms/BLOC01', priority: 102, caseSensitive: false },
    { term: 'Kinh tế Số', href: '/lms/DIGE01', priority: 104 },
    { term: 'Chuyển đổi Số', href: '/lms/CDSO01', priority: 105 },
    { term: 'Phân tích Dữ liệu lớn', href: '/lms/BIGD01', priority: 105 },
    { term: 'Trí tuệ Nhân tạo trong Kinh doanh', href: '/lms/AIBU01', priority: 105 },
    { term: 'Công nghệ Tài chính', href: '/lms/FINT01', priority: 105 },
    { term: 'FinTech', href: '/lms/FINT01', priority: 104, caseSensitive: true },
    { term: 'Quản trị Dự án', href: '/lms/PROJ01', priority: 105 },
    { term: 'Quản trị Rủi ro', href: '/lms/RISK01', priority: 105 },
    { term: 'Quản trị Chiến lược', href: '/lms/QTCL01', priority: 105 },
    { term: 'Quản trị Quan hệ Khách hàng', href: '/lms/CRMM01', priority: 105 },
    { term: 'Tư duy Phản biện', href: '/lms/CRIT01', priority: 105 },
    { term: 'Phương pháp Nghiên cứu Khoa học', href: '/lms/RESM01', priority: 105 },
    { term: 'Hệ thống Thông tin Quản lý', href: '/lms/MISY01', priority: 105 },
    { term: 'Kinh doanh Thông minh', href: '/lms/BINT01', priority: 105 },
    { term: 'Điểm danh QR', href: '/attend', priority: 100 },
    { term: 'Chứng chỉ NFT', href: '/verify', priority: 100 },
    { term: 'Thảo luận nhóm', href: '/thao-luan-nhom', priority: 98 },
    { term: 'Đánh giá đồng đẳng', href: '/peer', priority: 100 },
    { term: 'Chấm thuyết trình', href: '/cham-thuyet-trinh', priority: 100 },
    { term: 'Quick Poll Studio', href: '/poll', priority: 102 },
    { term: 'Kahoot Live', href: '/kahoot', priority: 102 },
    { term: 'Vòng quay Kỳ diệu', href: '/minigame/wheel', priority: 100 },
    { term: 'Cổng Tra cứu Học tập', href: '/tra-cuu', priority: 100 },
  ],
  en: [
    { term: 'Macroeconomics', href: '/lms/MACRO1', priority: 105 },
    { term: 'Microeconomics', href: '/lms/MICRO1', priority: 105 },
    { term: 'International Economics', href: '/lms/INTE01', priority: 105 },
    { term: 'Business Statistics', href: '/lms/STAT01', priority: 105 },
    { term: 'Probability and Statistics', href: '/lms/XSTK01', priority: 105 },
    { term: 'Principles of Accounting', href: '/lms/NLKT01', priority: 105 },
    { term: 'Digital Marketing', href: '/lms/DIGM01', priority: 105 },
    { term: 'Principles of Marketing', href: '/lms/MRKT01', priority: 105 },
    { term: 'Brand Management', href: '/lms/BRND01', priority: 105 },
    { term: 'Public Relations', href: '/lms/PRMG01', priority: 105 },
    { term: 'E-Commerce', href: '/lms/ECOM01', priority: 105 },
    { term: 'Blockchain', href: '/lms/BLOC01', priority: 104 },
    { term: 'Digital Economy', href: '/lms/DIGE01', priority: 104 },
    { term: 'Digital Transformation', href: '/lms/CDSO01', priority: 105 },
    { term: 'Big Data Analytics', href: '/lms/BIGD01', priority: 105 },
    { term: 'Financial Technology', href: '/lms/FINT01', priority: 105 },
    { term: 'FinTech', href: '/lms/FINT01', priority: 104, caseSensitive: true },
    { term: 'Project Management', href: '/lms/PROJ01', priority: 105 },
    { term: 'Risk Management', href: '/lms/RISK01', priority: 105 },
    { term: 'Strategic Management', href: '/lms/QTCL01', priority: 105 },
    { term: 'Critical Thinking', href: '/lms/CRIT01', priority: 105 },
    { term: 'Research Methods', href: '/lms/RESM01', priority: 105 },
    { term: 'Business Intelligence', href: '/lms/BINT01', priority: 105 },
    { term: 'QR Attendance', href: '/attend', priority: 100 },
    { term: 'NFT Certificate', href: '/verify', priority: 100 },
    { term: 'Group Discussion', href: '/thao-luan-nhom', priority: 98 },
    { term: 'Peer Review', href: '/peer', priority: 100 },
    { term: 'Presentation Grading', href: '/cham-thuyet-trinh', priority: 100 },
    { term: 'Quick Poll Studio', href: '/poll', priority: 102 },
    { term: 'Kahoot Live', href: '/kahoot', priority: 102 },
    { term: 'Wonder Wheel', href: '/minigame/wheel', priority: 100 },
  ],
  zh: [
    { term: '宏观经济学', href: '/lms/MACRO1', priority: 105 },
    { term: '微观经济学', href: '/lms/MICRO1', priority: 105 },
    { term: '国际经济学', href: '/lms/INTE01', priority: 105 },
    { term: '商务统计学', href: '/lms/STAT01', priority: 105 },
    { term: '概率与数理统计', href: '/lms/XSTK01', priority: 105 },
    { term: '会计学原理', href: '/lms/NLKT01', priority: 105 },
    { term: '数字营销', href: '/lms/DIGM01', priority: 105 },
    { term: '市场营销学原理', href: '/lms/MRKT01', priority: 105 },
    { term: '品牌管理', href: '/lms/BRND01', priority: 105 },
    { term: '公共关系', href: '/lms/PRMG01', priority: 105 },
    { term: '电子商务', href: '/lms/ECOM01', priority: 105 },
    { term: '区块链', href: '/lms/BLOC01', priority: 104 },
    { term: '数字经济', href: '/lms/DIGE01', priority: 104 },
    { term: '数字化转型', href: '/lms/CDSO01', priority: 105 },
    { term: '大数据分析', href: '/lms/BIGD01', priority: 105 },
    { term: '金融科技', href: '/lms/FINT01', priority: 105 },
    { term: '项目管理', href: '/lms/PROJ01', priority: 105 },
    { term: '风险管理', href: '/lms/RISK01', priority: 105 },
    { term: '战略管理', href: '/lms/QTCL01', priority: 105 },
    { term: '批判性思维', href: '/lms/CRIT01', priority: 105 },
    { term: '科学研究方法', href: '/lms/RESM01', priority: 105 },
    { term: '商业智能', href: '/lms/BINT01', priority: 105 },
    { term: '扫码考勤', href: '/attend', priority: 100 },
    { term: 'NFT 证书', href: '/verify', priority: 100 },
    { term: '小组讨论', href: '/thao-luan-nhom', priority: 98 },
    { term: '同伴互评', href: '/peer', priority: 100 },
    { term: '小组展示评分', href: '/cham-thuyet-trinh', priority: 100 },
    { term: 'Quick Poll 实时投票', href: '/poll', priority: 102 },
    { term: 'Kahoot 实时答题', href: '/kahoot', priority: 102 },
  ],
};

function buildCourseTags(category: string, credits: number): string[] {
  const tags = ['lms', 'course', category.toLowerCase(), `credits-${credits}`];
  if (category === 'ECONOMICS') tags.push('economics', 'analytics', 'quiz');
  if (category === 'MARKETING') tags.push('marketing', 'communication', 'presentation');
  if (category === 'MANAGEMENT_LAW') tags.push('management', 'strategy', 'discussion');
  if (category === 'DIGITAL_TECH') tags.push('digital', 'tech', 'data', 'blockchain');
  if (category === 'LANGUAGES') tags.push('language', 'english', 'interactive');
  if (category === 'POLITICAL_THEORY') tags.push('theory', 'policy', 'discussion');
  if (category === 'SKILLS_RESEARCH') tags.push('research', 'skills', 'peer-review');
  return tags;
}

function buildMinigameTags(category: string, badge?: string): string[] {
  const tags = ['minigame', 'classroom', 'interactive', category.toLowerCase()];
  if (category === 'TEAM_ORDER') tags.push('team', 'discussion', 'presentation');
  if (category === 'VIETNAM') tags.push('vietnam', 'campus', 'folk');
  if (category === 'CAMERA_AI') tags.push('camera-ai', 'qr', 'digital');
  if (badge && /3D/i.test(badge)) tags.push('3d');
  if (badge && /Giáng Sinh/i.test(badge)) tags.push('holiday');
  return tags;
}

/**
 * Assemble the complete site node list, automatically merging any future dynamic
 * courses fetched from the server with the build-time snapshot.
 */
export function buildSiteInternalLinkNodes(
  dynamicCourses?: LmsCatalogCourse[],
): InternalLinkNode[] {
  const nodes: InternalLinkNode[] = [...CORE_PLATFORM_NODES];
  const seenCourseCodes = new Set<string>();

  for (const c of INTERNAL_LINK_SNAPSHOT_COURSES) {
    seenCourseCodes.add(c.joinCode.toUpperCase());
    nodes.push({
      path: `/lms/${c.joinCode.toUpperCase()}`,
      silo: 'COURSE',
      group: c.category,
      title: c.title,
      shortTitle: {
        vi: extractShortEntityName(c.title.vi),
        en: extractShortEntityName(c.title.en),
        zh: extractShortEntityName(c.title.zh),
      },
      description: c.description,
      tags: buildCourseTags(c.category, c.credits),
      quality: 0.75,
      sequenceGroup: c.sequenceGroup,
      sequenceOrder: c.sequenceOrder,
    });
  }

  // Merge any future instructor-published open courses from live API
  if (dynamicCourses && dynamicCourses.length > 0) {
    for (const dc of dynamicCourses) {
      const code = (dc.joinCode || '').toUpperCase().trim();
      if (!code || seenCourseCodes.has(code)) continue;
      seenCourseCodes.add(code);
      const cat = resolveCatalogCategory(dc);
      const credits = extractCourseCredits(dc.semester) ?? 3;
      const title = (dc.title || code).trim();
      const desc = (dc.description || '').trim();
      nodes.push({
        path: `/lms/${code}`,
        silo: 'COURSE',
        group: cat,
        title: { vi: title, en: title, zh: title },
        shortTitle: { vi: extractShortEntityName(title) },
        description: { vi: desc, en: desc, zh: desc },
        tags: buildCourseTags(cat, credits),
        quality: 0.7,
      });
    }
  }

  for (const g of INTERNAL_LINK_SNAPSHOT_MINIGAMES) {
    nodes.push({
      path: `/minigame/${g.id}`,
      silo: 'MINIGAME',
      group: g.category,
      title: g.title,
      shortTitle: g.title,
      description: g.description,
      tags: buildMinigameTags(g.category, g.badge),
      quality: g.badge ? 0.78 : 0.65,
    });
  }

  return nodes;
}

// ---------------------------------------------------------------------------
// Memoized Singletons for Instant Runtime Lookups
// ---------------------------------------------------------------------------

const trieCache = new Map<LinkLang, LexiconTrie>();
let staticNodesCache: InternalLinkNode[] | null = null;
let staticNodeMapCache: Map<string, InternalLinkNode> | null = null;
let staticGraphCache: BalancedLinkGraph | null = null;

export function getStaticSiteNodes(): InternalLinkNode[] {
  if (!staticNodesCache) {
    staticNodesCache = buildSiteInternalLinkNodes();
    staticNodeMapCache = new Map(staticNodesCache.map((n) => [n.path, n]));
  }
  return staticNodesCache;
}

export function getSiteNodeByPath(
  rawPath: string,
  extraNodes?: InternalLinkNode[],
): InternalLinkNode | undefined {
  const canon = canonicalizeInternalPath(rawPath);
  if (extraNodes) {
    const found = extraNodes.find((n) => n.path === canon);
    if (found) return found;
  }
  if (!staticNodeMapCache) getStaticSiteNodes();
  return staticNodeMapCache?.get(canon);
}

export function getSiteLexiconTrie(lang: LinkLang): LexiconTrie {
  let cached = trieCache.get(lang);
  if (!cached) {
    const nodes = getStaticSiteNodes();
    const lexicon = buildEntityLexicon(nodes, lang, STRATEGIC_CONCEPTS_BY_LANG[lang]);
    cached = buildLexiconTrie(lexicon);
    trieCache.set(lang, cached);
  }
  return cached;
}

export function getSiteBalancedGraph(dynamicCourses?: LmsCatalogCourse[]): {
  graph: BalancedLinkGraph;
  nodeMap: Map<string, InternalLinkNode>;
} {
  const hasNewDynamic =
    dynamicCourses &&
    dynamicCourses.some((c) => {
      const code = (c.joinCode || '').toUpperCase().trim();
      return code && !getSiteNodeByPath(`/lms/${code}`);
    });

  if (!hasNewDynamic) {
    if (!staticGraphCache) {
      const nodes = getStaticSiteNodes();
      staticGraphCache = buildBalancedInternalLinkGraph(nodes, {
        kPerSilo: { HUB: 4, TOOL: 4, COURSE: 4, MINIGAME: 4 },
        crossSiloK: 2,
        minInDegree: 3,
        lambda: 2.1,
        candidateCap: 48,
        lang: 'vi',
      });
    }
    if (!staticNodeMapCache) getStaticSiteNodes();
    return { graph: staticGraphCache, nodeMap: staticNodeMapCache! };
  }

  const mergedNodes = buildSiteInternalLinkNodes(dynamicCourses);
  const graph = buildBalancedInternalLinkGraph(mergedNodes, {
    kPerSilo: { HUB: 4, TOOL: 4, COURSE: 4, MINIGAME: 4 },
    crossSiloK: 2,
    minInDegree: 3,
    lambda: 2.1,
    candidateCap: 48,
    lang: 'vi',
  });
  return {
    graph,
    nodeMap: new Map(mergedNodes.map((n) => [n.path, n])),
  };
}
