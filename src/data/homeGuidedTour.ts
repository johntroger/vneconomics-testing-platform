import { tx } from '../i18n';
import type { GuidedTourStep } from '../utils/guidedTour';

export const HOME_PORTAL_TOUR_ID = 'home_portal';

/**
 * Tour hướng dẫn chi tiết từng nút chức năng ngay trên Trang chủ
 * (hỗ trợ 3 ngôn ngữ Việt / Anh / Trung cho cả Giảng viên mới lẫn Sinh viên).
 */
export function buildHomePortalTourSteps(): GuidedTourStep[] {
  return [
    {
      title: tx({
        vi: 'Chào mừng đến VNEconomics Testing 👋',
        en: 'Welcome to VNEconomics Testing 👋',
        zh: '欢迎使用 VNEconomics Testing 👋',
      }),
      description: tx({
        vi: 'Đây là cổng vào duy nhất cho cả <b>Sinh viên</b> và <b>Giảng viên</b>. Bấm <b>Tiếp theo →</b> để xem nhanh tác dụng của từng nút, hoặc bấm <b>Bỏ qua</b> bất cứ lúc nào.<div class="vne-tour-tip"><b>Thầy/cô là Giảng viên?</b> Bấm nút màu xanh đậm <b>Giảng viên</b> ở góc trên cùng bên phải để vào khu vực tạo đề, điểm danh và quản lý lớp.</div>',
        en: 'This is the single portal for both <b>Students</b> and <b>Instructors</b>. Click <b>Next →</b> for a quick walkthrough of each button, or click <b>Skip</b> anytime.<div class="vne-tour-tip"><b>Are you an Instructor?</b> Click the dark teal <b>Instructor</b> button at the top-right corner to create exams, take attendance, and manage classes.</div>',
        zh: '这是<b>学生</b>和<b>教师</b>的统一入口。点击<b>下一步 →</b>快速了解各按钮功能，或随时点击<b>跳过</b>。<div class="vne-tour-tip"><b>您是教师吗？</b>点击右上角深青色的<b>教师端</b>按钮即可创建试卷、发起签到与管理班级。</div>',
      }),
    },
    {
      selector: '[data-tour="home-btn-open-courses"]',
      title: tx({
        vi: 'Khóa học Mở Miễn phí',
        en: 'Open Free Courses',
        zh: '公开免费课程',
      }),
      description: tx({
        vi: 'Truy cập nhanh kho khóa học mở miễn phí trên VNEconomics LMS: ghi danh 1 chạm không cần mã lớp, học bài giảng, Flashcard, làm Quiz ôn tập và nhận chứng nhận.',
        en: 'Browse free open courses on VNEconomics LMS with 1-click enrollment, full lessons, flashcards, practice quizzes, and completion certificates.',
        zh: '快速访问 VNEconomics LMS 免费公开课程库：无需加入码一键报名，畅学讲义、闪卡、练习测验并获取结业证书。',
      }),
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-open-data"]',
      title: tx({
        vi: 'Kho dữ liệu mở',
        en: 'Open Data Hub',
        zh: '开放数据中心',
      }),
      description: tx({
        vi: 'Mở kho dữ liệu mở phục vụ giảng dạy, thực hành và nghiên cứu khoa học tại VNResearch Dictionary.',
        en: 'Access the open dataset repository for teaching, practice, and academic research on VNResearch Dictionary.',
        zh: '访问 VNResearch Dictionary 开放数据集仓库，支持教学、实操与学术研究。',
      }),
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-lang-switcher"]',
      title: tx({
        vi: 'Chuyển đổi 3 ngôn ngữ (Việt / Anh / Trung)',
        en: 'Switch 3 Languages (VI / EN / ZH)',
        zh: '切换 3 种语言（越语 / 英语 / 简体中文）',
      }),
      description: tx({
        vi: 'Bấm trực tiếp vào <b>🇻🇳 VI</b>, <b>🌐 EN</b> hoặc <b>🇨🇳 中文</b> để đổi ngôn ngữ giao diện ngay lập tức mà không làm gián đoạn phiên thi hay tải lại trang.',
        en: 'Click <b>🇻🇳 VI</b>, <b>🌐 EN</b>, or <b>🇨🇳 ZH</b> anytime to switch the interface language instantly without reloading the page or interrupting your session.',
        zh: '随时点击 <b>🇻🇳 VI</b>、<b>🌐 EN</b> 或 <b>🇨🇳 中文</b> 即可即时切换界面语言，无需刷新页面，也不会中断当前考试或游戏。',
      }),
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-exam-card"]',
      title: tx({
        vi: '1. Khung Vào phòng kiểm tra (Dành cho Sinh viên)',
        en: '1. Enter Exam Room (For Students)',
        zh: '1. 进入考场面板（学生专用）',
      }),
      description: tx({
        vi: 'Sinh viên <b>không cần tạo tài khoản</b>. Chỉ cần nhập <b>Mã phòng thi (6 số)</b> do giảng viên chiếu lên bảng, điền MSSV, Họ tên và Email nhận điểm rồi bấm nút xanh để vào phòng chờ.',
        en: 'Students <b>do not need an account</b>. Simply enter the <b>6-digit Room Code</b> provided by your instructor, fill in your Student ID, Full Name, and Email, then click the blue button to enter the waiting room.',
        zh: '学生<b>无需注册账号</b>。只需输入教师提供的 <b>6 位考场码</b>，填写学号、姓名与接收成绩的邮箱，然后点击蓝色按钮进入候考室。',
      }),
      side: 'right',
      align: 'start',
    },
    {
      selector: '[data-tour="home-btn-attend"]',
      title: tx({
        vi: '2. Điểm danh QR',
        en: '2. QR Check-in',
        zh: '2. 扫码签到',
      }),
      description: tx({
        vi: 'Sinh viên bấm vào đây (hoặc quét mã QR của giảng viên trên màn chiếu) để điểm danh đầu giờ học. Có xác thực vị trí GPS để chống điểm danh hộ.',
        en: 'Click here (or scan the instructor’s QR code on screen) to check in at the start of class, with GPS verification to prevent proxy attendance.',
        zh: '点击此处（或扫描投影屏幕上的二维码）完成课前签到，系统支持 GPS 定位核验以防代签。',
      }),
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-kahoot"]',
      title: tx({
        vi: '4. Kahoot Live',
        en: '4. Kahoot Live',
        zh: '4. Kahoot 实时竞赛',
      }),
      description: tx({
        vi: 'Khi giảng viên mở trò chơi thi đấu trắc nghiệm ôn tập trên lớp, sinh viên bấm vào đây và nhập mã PIN để thi đua trả lời nhanh.',
        en: 'When the instructor hosts a live quiz game in class, click here and enter the PIN code to compete in real time.',
        zh: '当教师在课堂上开启知识竞赛时，点击此处并输入 PIN 码即可参与实时抢答竞赛。',
      }),
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-minigame"]',
      title: tx({
        vi: '5. Minigame lớp học',
        en: '5. Classroom Minigames',
        zh: '5. 课堂互动小游戏',
      }),
      description: tx({
        vi: 'Kho trò chơi tương tác cho giảng đường: vòng quay gọi tên ngẫu nhiên, chia nhóm nhanh và các trò chơi dân gian (Kéo co, Rồng rắn, Đua xe...).',
        en: 'Interactive classroom games: random name spinner, quick team splitter, and lively mini-competitions.',
        zh: '课堂互动游戏库：随机点名转盘、快速分组及多种趣味对抗小游戏。',
      }),
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-poll"]',
      title: tx({
        vi: '6. Quick Poll (Khảo sát nhanh)',
        en: '6. Quick Poll',
        zh: '6. 快速投票',
      }),
      description: tx({
        vi: 'Dùng để tạo hoặc tham gia bình chọn trực tiếp, Đám mây từ (Word Cloud) và khảo sát ý kiến cả lớp trong 30 giây.',
        en: 'Join or host live polls, Word Clouds, and instant classroom opinion surveys in 30 seconds.',
        zh: '在 30 秒内参与或发起实时投票、词云与课堂意见调查。',
      }),
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-discussion"]',
      title: tx({
        vi: '7. Thảo luận nhóm',
        en: '7. Group Discussion Board',
        zh: '7. 小组讨论板',
      }),
      description: tx({
        vi: 'Không gian bảng ý tưởng cộng tác (kiểu Padlet) để các nhóm đăng bài, gửi ảnh sơ đồ, vẽ tay và phản biện trực tiếp.',
        en: 'Collaborative idea board where student groups can post notes, upload diagrams, sketch, and peer-comment live.',
        zh: '协作式想法白板，各小组可发布帖文、上传图表、手绘草图并实时互评。',
      }),
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-lms"]',
      title: tx({
        vi: '8. LMS Ôn tập (Dành cho Sinh viên)',
        en: '8. LMS Study Portal (For Students)',
        zh: '8. LMS 学习门户（学生专用）',
      }),
      description: tx({
        vi: 'Cổng học liệu và ôn tập riêng biệt có <b>đăng nhập tài khoản sinh viên</b>: tải PDF/Slide, xem video bài giảng, luyện Quiz chấm điểm ngay, lật Flashcard và lưu Sổ câu làm sai.',
        en: 'Dedicated study portal with <b>student login</b>: download PDFs/slides, watch lectures, practice auto-graded quizzes, flip flashcards, and track missed questions.',
        zh: '配有<b>学生独立登录</b>的复习门户：下载课件 PDF、观看视频、完成即时批改测验、翻看记忆闪卡并追踪错题本。',
      }),
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-admin"]',
      title: tx({
        vi: '9. Cổng Giảng viên (Khu vực quản trị)',
        en: '9. Instructor Portal (Admin)',
        zh: '9. 教师管理端',
      }),
      description: tx({
        vi: 'Dành riêng cho Giảng viên: tạo học phần, soạn câu hỏi AI/Excel, tạo đề thi ma trận, chiếu QR coi thi Live, điểm danh, sổ điểm, LMS và xuất Excel.<div class="vne-tour-tip"><b>Mẹo:</b> Bên trong Cổng Giảng viên cũng có sẵn nút <b>Tour</b> hướng dẫn chi tiết từng nút của tất cả 12 Tab!</div>',
        en: 'For Instructors only: manage courses, AI/Excel question banks, matrix exams, live proctoring, QR attendance, gradebooks, LMS classes, and Excel export.<div class="vne-tour-tip"><b>Tip:</b> Inside the Instructor Portal, a dedicated <b>Tour</b> menu guides you through all 12 tabs!</div>',
        zh: '教师专用：管理课程、AI/Excel 题库、矩阵组卷、实时监考、二维码签到、成绩册、LMS 班级与导出 Excel。<div class="vne-tour-tip"><b>提示：</b>教师端内部也配有覆盖全部 12 个标签页的 <b>Tour</b> 导览！</div>',
      }),
      side: 'bottom',
      align: 'end',
    },
    {
      selector: '[data-tour="home-btn-guide"]',
      title: tx({
        vi: '10. Sổ tay Hướng dẫn GV',
        en: '10. Instructor Handbook',
        zh: '10. 教师使用手册',
      }),
      description: tx({
        vi: 'Mở trang tài liệu hướng dẫn chi tiết từng bước bằng chữ và ví dụ minh họa dành cho Giảng viên.',
        en: 'Open the step-by-step documentation and illustrated examples for Instructors.',
        zh: '打开面向教师的分步图文操作指南。',
      }),
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-tour"]',
      title: tx({
        vi: '11. Nút Tour — Xem lại bất cứ lúc nào',
        en: '11. Tour Button — Replay Anytime',
        zh: '11. 导览按钮 — 随时重看',
      }),
      description: tx({
        vi: 'Bất cứ khi nào quên tác dụng của nút nào trên Trang chủ, chỉ cần bấm lại nút <b>Tour</b> này để hệ thống chỉ dẫn lại.',
        en: 'Whenever you need a refresher on what any button on the Home page does, simply click <b>Tour</b> again.',
        zh: '随时忘记首页按钮的功能，只需再次点击此<b>导览</b>按钮即可重新查看说明。',
      }),
      side: 'bottom',
      align: 'center',
    },
  ];
}
