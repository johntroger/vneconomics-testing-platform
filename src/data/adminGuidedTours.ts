import { ADMIN_TAB_REGISTRY, type AdminTabId } from './adminGuideRegistry';
import { tx } from '../i18n';
import type { GuidedTourStep } from '../utils/guidedTour';

export const ADMIN_OVERVIEW_TOUR_ID = 'admin_overview';

/**
 * Tour tổng quan Cổng Giảng viên — viết theo phong cách cầm tay chỉ việc
 * dành riêng cho giảng viên mới làm quen với hệ thống.
 */
export function buildAdminOverviewTourSteps(): GuidedTourStep[] {
  return [
    {
      title: tx({
        vi: 'Chào mừng thầy/cô đến Cổng Giảng viên 👋',
        en: 'Welcome to the Instructor Portal 👋',
        zh: '欢迎来到教师后台 👋',
      }),
      description: tx({
        vi: 'Hệ thống sẽ lần lượt làm nổi bật từng khu vực quan trọng và giải thích cụ thể tác dụng của từng nút.<br/><br/>• Bấm <b>Tiếp theo →</b> để sang bước kế tiếp.<br/>• Bấm <b>← Trước</b> nếu muốn xem lại.<br/>• Bấm <b>Bỏ qua</b> (hoặc phím ESC) bất cứ lúc nào nếu thầy/cô đã quen thao tác.<div class="vne-tour-tip"><b>Gợi ý:</b> Quy trình tổ chức thi trọn gói gồm 5 bước: <b>1. Học phần → 2. Ngân hàng câu hỏi → 3. Tạo Đề thi → 4. Giám sát Live → 5. Thống kê &amp; Xuất Excel</b>.</div>',
        en: 'This tour highlights each key workspace area and explains what each button does.<br/><br/>• Click <b>Next →</b> to move forward.<br/>• Click <b>← Previous</b> to review.<br/>• Click <b>Skip</b> (or press ESC) anytime once you are familiar.<div class="vne-tour-tip"><b>Tip:</b> The complete exam workflow follows 5 steps: <b>1. Courses → 2. Question Bank → 3. Exams → 4. Live Proctor → 5. Analytics &amp; Excel Export</b>.</div>',
        zh: '本引导将依次高亮重点操作区域并说明各按钮作用。<br/><br/>• 点击 <b>下一步 →</b> 继续。<br/>• 点击 <b>← 上一步</b> 返回查看。<br/>• 熟悉后可随时点击 <b>跳过</b>（或按 ESC）退出。<div class="vne-tour-tip"><b>提示：</b>完整组考流程包含 5 步：<b>1. 课程 → 2. 题库 → 3. 试卷 → 4. 实时监考 → 5. 统计与导出 Excel</b>。</div>',
      }),
    },
    {
      selector: '[data-tour="admin-course-select"]',
      title: tx({
        vi: '1. Ô chọn Học phần (Môn học đang làm việc)',
        en: '1. Course Selector (Active Subject)',
        zh: '1. 选择当前课程',
      }),
      description: tx({
        vi: 'Nếu thầy/cô dạy nhiều môn (ví dụ: Kinh tế Vi mô, Kinh tế Vĩ mô...), hãy bấm vào ô này để chọn đúng môn muốn thao tác.<br/><br/>Toàn bộ Ngân hàng câu hỏi, Đề thi và Ca thi bên dưới sẽ tự động lọc theo đúng môn học thầy/cô chọn ở đây.',
        en: 'If you teach multiple subjects (e.g., Microeconomics, Macroeconomics), use this dropdown to choose the active course.<br/><br/>Your Question Bank, Exams, and Live Shifts filter automatically by this selection.',
        zh: '如果您教授多门课程（如微观经济学、宏观经济学等），请在此选择目标课程。<br/><br/>下方的题库、试卷和考场场次都会自动按所选课程筛选。',
      }),
      side: 'bottom',
      align: 'start',
    },
    {
      selector: '[data-tour="admin-exam-select"]',
      title: tx({
        vi: '2. Ô chọn Đề thi & Mã PIN hiện tại',
        en: '2. Active Exam & Room PIN Selector',
        zh: '2. 当前试卷与考场 PIN 码选择框',
      }),
      description: tx({
        vi: 'Mỗi môn học có thể có nhiều đề (Giữa kỳ, Cuối kỳ, Kiểm tra 15 phút...). Thầy/cô chọn đúng Đề thi cần mở phòng hoặc xem điểm tại đây.<div class="vne-tour-tip"><b>Mẹo:</b> Con số 6 chữ số ghi chữ <code>PIN</code> chính là mã phòng để sinh viên nhập vào điện thoại khi thi.</div>',
        en: 'A course can contain multiple exams (Midterm, Final, Pop Quiz...). Select the exam you want to host or grade here.<div class="vne-tour-tip"><b>Tip:</b> The 6-digit <code>PIN</code> number is the Room Code students enter on their phones.</div>',
        zh: '每门课程可包含多套试卷（期中、期末、随堂测验等），请在此选择要开考或阅卷的试卷。<div class="vne-tour-tip"><b>技巧：</b>标有 <code>PIN</code> 的 6 位数字即学生在手机端输入加入考场的房间码。</div>',
      }),
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="admin-nav-tabs"]',
      title: tx({
        vi: '3. Thanh 11 Tab chức năng (sắp xếp đúng thứ tự làm việc)',
        en: '3. All 11 Workspace Tabs (Workflow Order)',
        zh: '3. 11 个功能标签页（按工作流程排序）',
      }),
      description: tx({
        vi: '• <b>Tab 1 → 6 (Khảo thí &amp; Chấm điểm):</b> Học phần → Ngân hàng câu hỏi → Tạo Đề thi → Coi thi Live → Thống kê &amp; Xuất Excel → Nhật ký Email.<br/>• <b>Tab 7 → 11 (Tương tác lớp học):</b> Live Game/Minigame/Poll → Điểm danh QR → Sổ điểm tổng hợp → Chấm thuyết trình → Thảo luận nhóm.',
        en: '• <b>Tabs 1 → 6 (Testing &amp; Grading):</b> Courses → Question Bank → Exams → Live Proctor → Analytics &amp; Export → Email Logs.<br/>• <b>Tabs 7 → 11 (Class Engagement):</b> Live Game/Minigame/Poll → QR Attendance → Master Gradebook → Presentations → Group Discussions.',
        zh: '• <b>Tab 1 → 6（考试与评分）：</b>课程 → 题库 → 试卷 → 实时监考 → 统计与导出 Excel → 邮件日志。<br/>• <b>Tab 7 → 11（课堂互动）：</b>实时游戏/小游戏/投票 → 二维码考勤 → 综合成绩册 → 小组汇报评分 → 小组讨论板。',
      }),
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="admin-tab-COURSES"]',
      title: tx({
        vi: 'Bước 1 (Làm 1 lần đầu kỳ): 1. Học phần',
        en: 'Step 1 (Once per Semester): 1. Courses',
        zh: '第 1 步（每学期初创建一次）：1. 课程',
      }),
      description: tx({
        vi: 'Tạo tên môn học tại đây (ví dụ: <code>ECO101 — Kinh tế Vi mô</code>). Tạo 1 lần và dùng lại cho nhiều học kỳ sau.',
        en: 'Create your subject here (e.g., <code>ECO101 — Microeconomics</code>). Set it up once and reuse across semesters.',
        zh: '在此创建课程名称（例如：<code>ECO101 — 微观经济学</code>），一次配置可跨学期复用。',
      }),
      side: 'bottom',
      align: 'start',
    },
    {
      selector: '[data-tour="admin-tab-BANK"]',
      title: tx({
        vi: 'Bước 2: 2. Ngân hàng câu hỏi',
        en: 'Step 2: 2. Question Bank',
        zh: '第 2 步：2. 题库',
      }),
      description: tx({
        vi: 'Nhập câu hỏi cho môn học bằng <b>Trợ lý AI</b>, <b>Import Excel</b> hoặc gõ tay từng câu, phân loại theo từng Chương.',
        en: 'Populate course questions via the <b>AI Assistant</b>, <b>Excel Import</b>, or manual authoring organized by Chapter.',
        zh: '通过 <b>AI 助手</b>、<b>Excel 导入</b>或逐题手动录入试题，并按章节分类管理。',
      }),
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="admin-tab-EXAMS"]',
      title: tx({
        vi: 'Bước 3: 3. Tạo Đề thi',
        en: 'Step 3: 3. Create Exam',
        zh: '第 3 步：3. 创建试卷',
      }),
      description: tx({
        vi: 'Chia số câu rút từ mỗi Chương, chọn chế độ chống gian lận 1-chạm, lưu cấu hình hoặc xuất ra <b>Đề Giấy (.docx)</b>.',
        en: 'Configure chapter draw quotas, apply 1-click anti-cheat presets, save room rules, or export <b>Paper Exams (.docx)</b>.',
        zh: '设置各章节抽题比例，一键开启防作弊模式，保存考场配置或导出<b>纸质试卷 (.docx)</b>。',
      }),
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="admin-tab-LIVE"]',
      title: tx({
        vi: 'Bước 4 (Dùng trên lớp): 4. Giám sát Live',
        en: 'Step 4 (In Class): 4. Live Proctor',
        zh: '第 4 步（课堂使用）：4. 实时监考',
      }),
      description: tx({
        vi: 'Chiếu <b>Mã PIN &amp; QR</b> phóng to lên màn chiếu, bật Phòng chờ điểm danh, phát đề đồng loạt và theo dõi thí sinh làm bài trực tiếp.',
        en: 'Project the fullscreen <b>PIN &amp; QR</b> code, run the Waiting Room check-in, launch the exam together, and monitor live progress.',
        zh: '全屏投影放大 <b>PIN 码与二维码</b>，开启候考室点名、统一发卷并实时监控考生作答。',
      }),
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="admin-tab-ANALYTICS_ESSAY"]',
      title: tx({
        vi: 'Bước 5 (Sau buổi thi): 5. Thống kê & Tự luận',
        en: 'Step 5 (After Exam): 5. Analytics & Essays',
        zh: '第 5 步（考后分析）：5. 统计与主观题批改',
      }),
      description: tx({
        vi: 'Xem biểu đồ phổ điểm, rà soát câu hỏi hay sai, chấm tự luận và bấm <b>Xuất Excel (.xlsx)</b> để lưu điểm.',
        en: 'Inspect score distributions, review missed items, grade short essays, and click <b>Export Excel (.xlsx)</b>.',
        zh: '查看成绩分布图表、分析错题情况、批改简答题，并点击<b>导出 Excel (.xlsx)</b>。',
      }),
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="system-load-guard"]',
      title: tx({
        vi: 'Thanh Bảo vệ Tải Hệ thống (Tự động khóa tạm khi quá đông)',
        en: 'System Load Guard (Auto-throttle under heavy traffic)',
        zh: '系统负载保护条（高并发时自动限流）',
      }),
      description: tx({
        vi: 'Khi hệ thống gần đạt ngưỡng chịu tải tối đa, thanh này sẽ tự động báo mức tải (%) và tạm khóa các thao tác tạo mới nặng (như Import Excel, tạo thêm đề/game/bảng thảo luận mới) kèm đồng hồ đếm ngược vài chục giây để hệ thống hạ tải.<div class="vne-tour-tip"><b>An toàn tuyệt đối:</b> Sinh viên đang làm bài thi, nộp bài và màn hình Giám sát Live <b>không bao giờ bị khóa</b>.</div>',
        en: 'When server traffic approaches peak capacity, this banner displays the load (%) and temporarily pauses heavy creation actions (Excel imports, new exams/games/boards) with a brief cooldown.<div class="vne-tour-tip"><b>Always safe:</b> Active student exams, submissions, and Live Proctoring are <b>never locked</b>.</div>',
        zh: '当并发接近服务器上限时，该横幅会提示负载百分比并暂时限制高开销新建操作（如批量导入、创建新考试/游戏），倒计时后自动恢复。<div class="vne-tour-tip"><b>绝对安全：</b>正在作答中的考试、交卷与实时监考画面<b>绝不会被锁定</b>。</div>',
      }),
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="admin-lang-switcher"]',
      title: tx({
        vi: 'Chuyển đổi 3 ngôn ngữ (Việt / Anh / Trung)',
        en: 'Switch 3 Languages (VI / EN / ZH)',
        zh: '切换 3 种语言（越语 / 英语 / 简体中文）',
      }),
      description: tx({
        vi: 'Bấm <b>🇻🇳 VI</b>, <b>🌐 EN</b> hoặc <b>🇨🇳 中文</b> để đổi ngôn ngữ giao diện Cổng Giảng viên tức thì mà không tải lại trang. Đề thi và câu hỏi do thầy/cô soạn vẫn giữ nguyên.',
        en: 'Click <b>🇻🇳 VI</b>, <b>🌐 EN</b>, or <b>🇨🇳 ZH</b> to switch the Instructor Portal language immediately without reloading. Your authored courses and questions stay unchanged.',
        zh: '点击 <b>🇻🇳 VI</b>、<b>🌐 EN</b> 或 <b>🇨🇳 中文</b> 可即时切换教师端界面语言，无需刷新页面；您编写的课程与试题内容保持不变。',
      }),
      side: 'bottom',
      align: 'end',
    },
    {
      selector: '[data-tour="admin-tour-trigger"]',
      title: tx({
        vi: 'Nút Tour — Mở quy trình hoàn chỉnh của từng Tab bất cứ lúc nào!',
        en: 'Tour Menu — Open Any Tab Walkthrough Anytime!',
        zh: '引导菜单 — 随时打开各标签页完整操作教程！',
      }),
      description: tx({
        vi: 'Thầy/cô bấm vào nút <b>Tour</b> này rồi bấm vào tên bất kỳ Tab nào để xổ danh sách từng bước từ đầu đến cuối của Tab đó. Muốn học bước nào chỉ cần bấm thẳng vào bước đó!',
        en: 'Click this <b>Tour</b> button and choose any tab to view its end-to-end steps and jump straight to any control you want to learn.',
        zh: '点击此 <b>引导</b> 按钮并选择任意标签页，即可按顺序浏览完整操作流程或直接跳转到对应功能按钮。',
      }),
      side: 'bottom',
      align: 'end',
    },
  ];
}

/**
 * Tour QUY TRÌNH HOÀN CHỈNH (End-to-End Flow) từ đầu tới cuối cho TẤT CẢ 11 Tab.
 * Đi từ thiết lập ban đầu → thao tác chi tiết trong thân trang → lưu / vận hành → hoàn tất / xuất báo cáo.
 */
export function buildAdminTabTourSteps(activeTab: AdminTabId): GuidedTourStep[] {
  const spec = ADMIN_TAB_REGISTRY.find((item) => item.id === activeTab);

  switch (activeTab) {
    case 'COURSES':
      return [
        {
          selector: '[data-tour="admin-tab-COURSES"]',
          title: 'Tổng quan Flow Tab 1: Tạo & Quản lý Học phần',
          description:
            'Quy trình hoàn chỉnh ở Tab 1 gồm 4 bước ngắn: <b>Nhập Mã HP → Nhập Tên HP → Bấm Tạo Học phần → Chọn nút đi sang Ngân hàng câu hỏi</b>. Mỗi môn chỉ làm 1 lần đầu học kỳ.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="courses-input-code"]',
          title: 'Bước 1: Nhập Mã học phần (viết tắt, không dấu)',
          description:
            'Gõ mã ngắn gọn viết hoa cho môn học, ví dụ: <code>ECO101</code>, <code>FIN202</code>, <code>MKT301</code>.<div class="vne-tour-tip"><b>Tác dụng:</b> Mã này giúp đặt tên tự động cho file Excel câu hỏi và phân biệt nhanh các môn thầy/cô dạy.</div>',
          side: 'right',
        },
        {
          selector: '[data-tour="courses-input-name"]',
          title: 'Bước 2: Nhập Tên học phần đầy đủ',
          description:
            'Gõ tên đầy đủ của môn học, ví dụ: <code>Kinh tế Vi mô 1</code>. Thầy/cô có thể sửa Học kỳ và Số tín chỉ ở các ô xung quanh nếu muốn.',
          side: 'right',
        },
        {
          selector: '[data-tour="courses-btn-submit"]',
          title: 'Bước 3: Bấm "+ Tạo Học phần" để lưu',
          description:
            'Bấm nút xanh này để tạo học phần mới. Ngay sau khi bấm, môn học sẽ xuất hiện trong danh sách bên phải và tự động được chọn ở ô <b>Học phần</b> trên cùng.',
          side: 'top',
        },
        {
          selector: '[data-tour="courses-list"]',
          title: 'Bước 4 (Hoàn tất): Chọn Học phần & chuyển sang Tab 2',
          description:
            'Trong danh sách bên này, thầy/cô thấy tất cả môn đã tạo kèm số lượng câu hỏi &amp; đề thi.<br/><br/>• Bấm nút <b>Ngân hàng câu hỏi</b> trên thẻ môn học để chuyển ngay sang <b>Tab 2</b> nạp câu hỏi.<br/>• Khi nào có đủ câu hỏi, bấm <b>Đề thi</b> để sang <b>Tab 3</b> tạo bài kiểm tra.',
          side: 'left',
          align: 'start',
        },
      ];

    case 'BANK':
      return [
        {
          selector: '[data-tour="admin-tab-BANK"]',
          title: 'Tổng quan Flow Tab 2: Xây dựng Ngân hàng Câu hỏi',
          description:
            'Quy trình hoàn chỉnh ở Tab 2: <b>Tạo Chương → Nhập câu hỏi (bằng AI / Excel / Gõ tay) → Lọc &amp; rà soát lại danh sách câu hỏi</b> trước khi sang Tab 3 tạo đề.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-chapter"]',
          title: 'Bước 1: Tạo khung các Chương (nếu chưa có)',
          description:
            'Bấm vào đây để thêm tên Chương (ví dụ: <i>Chương 1: Tổng quan</i>, <i>Chương 2: Cung - Cầu</i>). Nếu thầy/cô nhập bằng file Excel có sẵn cột Chương thì hệ thống cũng tự tạo Chương giúp.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-tools"]',
          title: 'Bước 2 (Nếu dùng Excel): Tải File Excel Mẫu chuẩn',
          description:
            'Bấm vào đây → chọn <b>Chọn &amp; Tải Mẫu Excel</b> để lấy file mẫu về máy điền câu hỏi đúng cột. Nút này cũng dùng để xuất toàn bộ ngân hàng ra Excel sao lưu.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-ai"]',
          title: 'Bước 3A (Nhanh nhất): Nhờ Trợ lý AI soạn câu hỏi',
          description:
            'Bấm vào đây, nhập chủ đề hoặc dán đoạn giáo trình/đề cương vào. AI tự tạo bộ câu hỏi theo mức độ <b>Dễ – Trung bình – Khó</b> để thầy/cô duyệt và lưu thẳng vào Ngân hàng.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-import"]',
          title: 'Bước 3B (Nạp hàng loạt): Import từ Excel / Google Sheets',
          description:
            'Kéo thả file <code>.xlsx</code> đã soạn hoặc copy-paste trực tiếp từng dòng bảng từ Excel vào — nạp 50–200 câu hỏi chỉ mất vài giây.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-add"]',
          title: 'Bước 3C (Bổ sung lẻ): Thêm từng câu hỏi trực tiếp',
          description:
            'Dùng để soạn lẻ 1–2 câu mới, câu có công thức toán học, câu điền từ (gõ <code>___</code>), câu tính toán số biến động <code>{a}</code> hoặc câu tự luận chấm Rubric.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-filter-bar"]',
          title: 'Bước 4 (Kiểm tra & Rà soát): Lọc theo Chương, Độ khó & Dạng câu',
          description:
            'Sau khi nạp câu hỏi xong, dùng thanh này để lọc xem từng Chương đã đủ số câu Dễ/TB/Khó chưa, tìm nhanh câu cần sửa hoặc xóa ở danh sách bên dưới.<div class="vne-tour-tip"><b>Hoàn tất Tab 2:</b> Khi kiểm tra thấy các Chương đã có đủ câu hỏi, thầy/cô bấm sang <b>Tab 3. Tạo Đề thi</b> để ghép thành bài kiểm tra!</div>',
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-livegame"]',
          title: 'Mẹo thêm: Dùng ngay câu hỏi đang lọc để chơi Live Game',
          description:
            'Nếu muốn dùng bộ câu hỏi đang lọc làm trò chơi ôn tập kiểu Kahoot trên lớp, bấm nút tím này để mở phòng chơi ngay lập tức.',
          side: 'bottom',
        },
      ];

    case 'EXAMS':
      return [
        {
          selector: '[data-tour="exams-btn-create"]',
          title: 'Bước 1: Tạo Đề thi mới cho Học phần',
          description:
            'Bấm nút xanh này để đặt tên bài kiểm tra (ví dụ: <i>Kiểm tra Giữa kỳ — Kinh tế Vi mô</i>). Hệ thống tự tạo sẵn 1 Mã PIN 6 số cho đề này.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="exams-matrix-card"]',
          title: 'Bước 2: Nhập số câu cần rút ở từng Chương (Ma trận đề)',
          description:
            'Gõ số lượng câu muốn lấy ở mỗi Chương (ví dụ: Chương 1 lấy 5 câu, Chương 2 lấy 5 câu). Có thể chia chi tiết số câu Dễ / Trung bình / Khó nếu muốn.<br/><br/>Hệ thống tự rút ngẫu nhiên cho từng sinh viên nên các bạn ngồi cạnh nhau sẽ có mã đề khác nhau.',
          side: 'right',
          align: 'start',
        },
        {
          selector: '[data-tour="exams-btn-save-matrix"]',
          title: 'Bước 3: Bấm "Lưu Ma trận"',
          description:
            'Sau khi điền xong số câu ở các Chương, bấm nút <b>Lưu Ma trận</b> ở cuối bảng để chốt số lượng câu hỏi của đề thi.',
          side: 'top',
          align: 'end',
        },
        {
          selector: '[data-tour="exams-presets-box"]',
          title: 'Bước 4: Chọn nhanh 1 trong 3 Chế độ thi 1-chạm',
          description:
            'Thầy/cô không cần chỉnh nhiều nút phức tạp, chỉ cần bấm chọn 1 gói mẫu:<br/>• <b>Kiểm tra chuẩn:</b> Kiểm tra 15p / Giữa kỳ trên lớp.<br/>• <b>Thi nghiêm ngặt:</b> Khóa chặt chuyển tab, xáo trộn tối đa.<br/>• <b>Ôn tập / Luyện tập:</b> Cho làm nhiều lần, hiện đáp án sau khi nộp.',
          side: 'left',
          align: 'start',
        },
        {
          selector: '[data-tour="exams-pin-duration-box"]',
          title: 'Bước 5: Kiểm tra Mã PIN 6 số phòng thi',
          description:
            'Thầy/cô có thể giữ nguyên 6 số tự sinh hoặc sửa thành 6 số thật dễ nhớ cho lớp (ví dụ: <code>202601</code>).',
          side: 'top',
        },
        {
          selector: '[data-tour="exams-duration-box"]',
          title: 'Bước 6: Đặt Thời lượng làm bài (phút)',
          description:
            'Nhập tổng số phút sinh viên được làm bài (ví dụ: <code>15</code>, <code>45</code> hoặc <code>60</code> phút). Hết giờ hệ thống tự động thu bài và lưu toàn bộ đáp án.',
          side: 'top',
        },
        {
          selector: '[data-tour="exams-status-box"]',
          title: 'Bước 7: Chọn Trạng thái phòng thi',
          description:
            '• <b>PHÒNG CHỜ (WAITING):</b> Khuyên dùng — sinh viên vào điểm danh sẵn nhưng chưa thấy đề.<br/>• <b>ĐANG MỞ (OPEN):</b> Sinh viên nhập PIN là làm bài ngay.<br/>• <b>ĐÃ ĐÓNG (CLOSED):</b> Khóa không cho vào thi nữa.',
          side: 'top',
        },
        {
          selector: '[data-tour="exams-btn-save-config"]',
          title: 'Bước 8 (BẮT BUỘC): Bấm "Lưu cấu hình ca thi"',
          description:
            'Hoàn tất cài đặt bằng cách bấm nút xanh này để đồng bộ toàn bộ cấu hình lên máy chủ.<div class="vne-tour-warn"><b>Rất hay quên:</b> Sau khi sửa số phút, mã PIN hay trạng thái phòng, thầy/cô nhớ bấm <b>Lưu cấu hình ca thi</b> rồi mới chuyển sang Tab 4 mở phòng!</div>',
          side: 'top',
          align: 'end',
        },
        {
          selector: '[data-tour="exams-btn-preview"]',
          title: 'Bước 9 (Kiểm tra trước giờ thi): Preview Mobile',
          description:
            'Bấm vào đây để xem thử giao diện đề thi thực tế trên điện thoại sinh viên xem chữ nghĩa, công thức có rõ đẹp không.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="exams-btn-new-shift"]',
          title: 'Tiện ích thêm: Mở Ca thi mới / Nhân bản / Xuất Đề Giấy',
          description:
            '• <b>Mở Ca thi mới:</b> Dạy nhiều lớp cùng 1 đề gốc nhưng mỗi lớp có PIN &amp; bảng điểm riêng.<br/>• <b>Xuất Đề Giấy (.docx):</b> Nếu thi trên giấy, trộn nhiều mã đề in ra Word kèm phiếu tô OMR chấm bằng Camera.',
          side: 'bottom',
        },
      ];

    case 'LIVE':
      return [
        {
          selector: '[data-tour="admin-tab-LIVE"]',
          title: 'Tổng quan Flow Tab 4: Tổ chức & Coi thi trực tiếp trên lớp',
          description:
            'Quy trình 5 bước ngay trên giảng đường: <b>Chọn/Tạo Ca thi → Bật Phòng chờ → Chiếu PIN &amp; QR lên bảng → Bấm Phát đề đồng loạt → Theo dõi &amp; xử lý sự cố ở Bảng giám sát</b>.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="live-btn-new-shift"]',
          title: 'Bước 1: Tạo Ca thi mới cho lớp hôm nay (nếu dạy nhiều lớp)',
          description:
            'Nếu Đề gốc dùng cho nhiều lớp (Ca Thứ 2, Ca Thứ 4...), bấm nút này đặt tên lớp để nhận <b>Mã PIN riêng và Danh sách điểm riêng</b> cho lớp hôm nay.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="live-btn-waiting"]',
          title: 'Bước 2 (Khuyên dùng): Bật Chế độ Phòng chờ',
          description:
            'Bấm nút này trước khi chiếu QR: sinh viên vào phòng sẽ dừng ở Sảnh điểm danh, <b>chưa nhìn thấy đề thi</b> cho đến khi cả lớp vào đủ.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="live-btn-projector"]',
          title: 'Bước 3: Bấm "Chiếu Mã PIN & QR" lên máy chiếu',
          description:
            'Phóng to <b>Mã PIN 6 số + Mã QR</b> toàn màn hình để cả lớp giơ điện thoại quét vào phòng thi trong vài giây — không cần tạo tài khoản.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="live-btn-open"]',
          title: 'Bước 4: Bấm "Phát đề & Mở thi đồng loạt"',
          description:
            'Khi thấy sĩ số lớp đã vào đủ, bấm nút màu xanh lá này — màn hình toàn bộ sinh viên sẽ đồng loạt hiện câu hỏi và bắt đầu đếm ngược cùng lúc!',
          side: 'bottom',
        },
        {
          selector: '[data-tour="live-proctor-table"]',
          title: 'Bước 5 (Trong & Cuối giờ thi): Bảng Giám sát Thí sinh trực tiếp',
          description:
            'Toàn bộ thao tác coi thi nằm tại bảng này:<br/>• <b>Nhập danh sách SV (Roster):</b> Khóa chỉ cho đúng sinh viên trong lớp vào thi.<br/>• <b>Xử lý sự cố:</b> Nếu sinh viên lỡ thoát màn hình bị khóa bài (báo đỏ), bấm <b>Mở khóa</b> hoặc <b>+2p / +5p</b>.<br/>• <b>Cuối giờ:</b> Bấm <b>Biên bản Coi thi (A4)</b> để in danh sách vắng/vi phạm ký xác nhận, rồi sang <b>Tab 5</b> xuất Excel điểm.',
          side: 'top',
          align: 'start',
        },
      ];

    case 'ANALYTICS_ESSAY':
      return [
        {
          selector: '[data-tour="admin-tab-ANALYTICS_ESSAY"]',
          title: 'Tổng quan Flow Tab 5: Chấm điểm, Phân tích & Xuất Excel',
          description:
            'Quy trình sau khi kết thúc ca thi: <b>Xem phổ điểm → Kiểm tra tỷ lệ hiểu bài theo Chương → Rà soát câu sai/chấm lại → Chấm bài tự luận (nếu có) → Xuất Excel (.xlsx) nộp điểm</b>.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="analytics-charts-box"]',
          title: 'Bước 1: Xem Biểu đồ phổ điểm & Tổng quan ca thi',
          description:
            'Nhìn nhanh điểm trung bình, điểm cao nhất/thấp nhất, số bài đạt và biểu đồ phân bố điểm của cả lớp ngay sau khi sinh viên nộp bài.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="analytics-chapter-card"]',
          title: 'Bước 2: Đánh giá năng lực theo Chương & Rà soát câu hỏi',
          description:
            '• <b>Màu Xanh (≥ 70%):</b> Lớp nắm vững.<br/>• <b>Màu Vàng (50–69%):</b> Mức trung bình.<br/>• <b>Màu Đỏ (&lt; 50%):</b> Lớp làm sai nhiều, nên giảng ôn lại.<div class="vne-tour-tip"><b>Tính năng cứu cánh:</b> Ở bảng Phân tích câu hỏi bên dưới, nếu phát hiện câu nào bị nhập nhầm đáp án đúng, thầy/cô bấm <b>Sửa &amp; Chấm lại</b> — hệ thống tự tính lại điểm cho cả lớp!</div>',
          side: 'top',
        },
        {
          selector: '[data-tour="analytics-student-matrix"]',
          title: 'Bước 3: Xem Ma trận Đúng/Sai từng câu của từng sinh viên',
          description:
            'Kiểm tra chi tiết từng thí sinh làm đúng câu nào, sai câu nào (dễ dàng đối chiếu khi sinh viên thắc mắc bài làm).',
          side: 'top',
        },
        {
          selector: '[data-tour="analytics-essay-card"]',
          title: 'Bước 4: Chấm bài Tự luận (nếu đề có câu tự luận)',
          description:
            'Nếu đề có câu hỏi Tự luận, danh sách bài cần chấm hiện ở đây. Thầy/cô bấm vào từng sinh viên để xem bài viết, chấm điểm theo Rubric và lưu lại — tổng điểm tự cập nhật ngay.',
          side: 'top',
        },
        {
          selector: '[data-tour="analytics-btn-export-xlsx"]',
          title: 'Bước 5 (Hoàn tất): Bấm "Xuất Excel (.xlsx)" tải sổ điểm',
          description:
            'Tải file Excel đẹp chuẩn văn phòng gồm 3 sheet (Tổng hợp ca thi, Bảng điểm từng sinh viên, Thống kê theo Chương) để lưu hồ sơ hoặc nhập điểm lên cổng trường.',
          side: 'bottom',
        },
      ];

    case 'EMAILS':
      return [
        {
          selector: '[data-tour="admin-tab-EMAILS"]',
          title: 'Tổng quan Flow Tab 6: Kiểm tra & Đối soát Email báo điểm',
          description:
            'Quy trình đối soát khi cần: <b>Gửi thư thử trước giờ thi → Tìm kiếm theo tên/email sinh viên → Kiểm tra trạng thái Đã gửi hay Lỗi</b>.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="emails-btn-test"]',
          title: 'Bước 1 (Trước buổi thi): Bấm "Test Mailer" gửi thử',
          description:
            'Nhập email của chính thầy/cô để nhận thử 1 thư mẫu từ hệ thống, đảm bảo đường truyền email đang hoạt động thông suốt trước khi mở ca thi.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="emails-search-bar"]',
          title: 'Bước 2 (Khi SV báo chưa thấy mail): Tìm kiếm & Lọc trạng thái',
          description:
            'Gõ MSSV, họ tên hoặc email của sinh viên vào ô tìm kiếm, hoặc lọc nhanh các thư bị trạng thái <b>FAILED (Lỗi gửi)</b>.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="emails-log-list"]',
          title: 'Bước 3 (Đọc kết quả & Xử lý): Danh sách Nhật ký Email',
          description:
            '• Nếu thấy ghi <b>SENT</b>: Thư đã gửi thành công — nhắc sinh viên kiểm tra mục Quảng cáo / Thư rác (Spam).<br/>• Nếu sinh viên gõ sai chính tả email (VD <code>@gmai.com</code>): Quay lại <b>Tab 4. Giám sát Live</b> bấm biểu tượng Phong bì ở dòng sinh viên đó để sửa email và gửi lại.',
          side: 'top',
        },
      ];

    case 'LIVE_GAME':
      return [
        {
          selector: '[data-tour="admin-tab-LIVE_GAME"]',
          title: 'Tổng quan Flow Tab 7: Tổ chức Trò chơi & Khảo sát trên lớp',
          description:
            'Tab 7 gồm 4 công cụ tương tác trực tiếp ngay trên máy chiếu. Thầy/cô chọn 1 trong 4 thẻ bên trên tùy hoạt động muốn làm trong tiết học:',
          side: 'bottom',
        },
        {
          selector: '[data-tour="livegame-sub-kahoot"]',
          title: 'Công cụ 1: Kahoot Live Arena (Thi đấu trắc nghiệm)',
          description:
            'Tổ chức thi trả lời nhanh kiểu Kahoot có bảng xếp hạng và nhạc nền vui nhộn (hỗ trợ thi Cá nhân hoặc Theo Đội).',
          side: 'bottom',
        },
        {
          selector: '[data-tour="livegame-quick-launch"]',
          title: 'Cách mở nhanh Kahoot 1-chạm từ Học phần / Đề thi',
          description:
            'Không cần soạn lại đề! Nếu Học phần hiện tại đã có câu hỏi ở Tab 2, thầy/cô bấm ngay nút ở khung này để mở phòng Kahoot chiếu PIN &amp; QR cho lớp vào chơi tại <code>/play</code>.',
          side: 'top',
        },
        {
          selector: '[data-tour="livegame-sub-minigame"]',
          title: 'Công cụ 2: Gọi tên ngẫu nhiên & Game Việt lớp học',
          description:
            'Bấm sang thẻ này để quay vòng quay gọi tên sinh viên, chia nhóm ngẫu nhiên hoặc chơi các trò chơi dân gian (Kéo co, Rồng rắn, Đua xe...) kết nối trực tiếp Sổ điểm cộng.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="livegame-sub-poll"]',
          title: 'Công cụ 3: Quick Poll (Khảo sát & Word Cloud trực tiếp)',
          description:
            'Bấm sang thẻ này để tạo câu hỏi bình chọn nhanh, Đám mây từ, Thang điểm đánh giá rồi chiếu QR cho cả lớp quét tham gia trong 30 giây.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="livegame-sub-classpoints"]',
          title: 'Công cụ 4: Sổ Điểm Lớp (Cộng điểm phát biểu suốt kỳ)',
          description:
            'Bấm sang thẻ này để tạo danh sách lớp cố định, cộng/trừ điểm phát biểu hoặc điểm thưởng Minigame — mọi điểm cộng sẽ tự đồng bộ sang <b>Tab 9 (Sổ điểm tổng hợp)</b>.',
          side: 'bottom',
        },
      ];

    case 'ATTENDANCE':
      return [
        {
          selector: '[data-tour="admin-tab-ATTENDANCE"]',
          title: 'Tổng quan Flow Tab 8: Quy trình Điểm danh QR trọn gói',
          description:
            'Gồm 4 bước đơn giản: <b>Nhập Excel lớp (1 lần đầu kỳ) → Tạo buổi điểm danh mỗi buổi học → Chiếu QR 1 phút &amp; Hậu kiểm vắng có phép → Xuất Excel cuối kỳ</b>.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="attend-btn-create-class"]',
          title: 'Bước 1 (Làm 1 lần đầu học kỳ): Tạo Lớp / Nhập Excel SV',
          description:
            'Bấm nút xanh này, tải file Excel danh sách sinh viên của trường lên. Hệ thống tự nhận diện cột MSSV, Họ tên và tạo sẵn danh sách lớp.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="attend-select-class"]',
          title: 'Bước 2: Chọn Lớp đang giảng dạy hôm nay',
          description:
            'Chọn đúng lớp học trong danh sách xổ xuống này. (Nếu đầu kỳ có sinh viên thêm/bớt môn, bấm nút <b>Sửa lớp / DS</b> ngay bên cạnh).',
          side: 'bottom',
        },
        {
          selector: '[data-tour="attend-btn-create-session"]',
          title: 'Bước 3 (Mỗi buổi học): Bấm "+ Tạo Buổi Điểm Danh"',
          description:
            'Nhập tên buổi (VD: <i>Buổi 3</i>), bật kiểm tra GPS (nếu muốn chống quét hộ từ xa) rồi bấm mở — hệ thống tự hiện <b>Mã QR tự đổi theo giây + Passcode 4 số</b> để chiếu lên bảng.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="attend-session-detail"]',
          title: 'Bước 4: Chiếu lại QR, Hậu kiểm Vắng có phép & Lưu',
          description:
            'Chọn một buổi học ở cột bên trái để xem chi tiết tại đây:<br/>• Bấm <b>Chiếu QR</b> nếu cần mở lại mã cho bạn đi muộn.<br/>• Tích tay chuyển trạng thái <b>Đi muộn / Vắng có phép</b> cho từng em rồi bấm <b>Lưu</b>.<br/>• Có thể bấm <b>Xuất Excel</b> cho riêng buổi học này.',
          side: 'left',
          align: 'start',
        },
        {
          selector: '[data-tour="attend-btn-export-matrix"]',
          title: 'Bước 5 (Cuối học kỳ): Xuất Tổng hợp tất cả các buổi (.xlsx)',
          description:
            'Bấm nút này để tải 1 file Excel tổng hợp toàn bộ các buổi học trong kỳ kèm tỷ lệ % chuyên cần của từng sinh viên để nộp về khoa/phòng Đào tạo.',
          side: 'bottom',
        },
      ];

    case 'GRADEBOOK':
      return [
        {
          selector: '[data-tour="admin-tab-GRADEBOOK"]',
          title: 'Tổng quan Flow Tab 9: Tổng hợp Điểm quá trình & Công bố cho SV',
          description:
            'Hệ thống tự gom điểm từ <b>Điểm danh QR (Tab 8) + Điểm cộng Minigame (Tab 7) + Điểm kiểm tra (Tab 4–5)</b>. Quy trình gồm 4 bước:',
          side: 'bottom',
        },
        {
          selector: '[data-tour="gradebook-select-class"]',
          title: 'Bước 1: Chọn Lớp cần tổng hợp điểm',
          description:
            'Chọn lớp điểm danh từ danh sách này. Bảng điểm tổng hợp và cảnh báo đỏ <b>CẤM THI</b> (nếu vắng quá quy định) sẽ tự động tính ngay bên dưới.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="gradebook-btn-settings"]',
          title: 'Bước 2: Thiết lập Công thức & Trọng số điểm',
          description:
            'Bấm vào đây để mở bảng chỉnh % trọng số từng cột (VD: Chuyên cần 20%, Giữa kỳ 30%, Thuyết trình 50%), ngưỡng % vắng bị cấm thi và quy tắc làm tròn điểm (0.1 / 0.25 / 0.5) rồi bấm <b>Lưu công thức lớp này</b>.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="gradebook-btn-portal-link"]',
          title: 'Bước 3: Copy Link /tra-cuu gửi vào nhóm lớp',
          description:
            'Bấm nút xanh lá này để chép đường dẫn gửi cho sinh viên. Mỗi em chỉ cần nhập MSSV là tự xem được số buổi vắng, điểm cộng và điểm quá trình của riêng mình — không cần hỏi riêng thầy/cô.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="gradebook-btn-export-xlsx"]',
          title: 'Bước 4 (Hoàn tất): Xuất Excel Sổ điểm tổng hợp (.xlsx)',
          description:
            'Bấm nút tím này để tải trọn bộ Sổ điểm tổng hợp của lớp về máy tính, sẵn sàng nộp hoặc nhập lên hệ thống quản lý đào tạo của trường.',
          side: 'bottom',
        },
      ];

    case 'PEER_REVIEW':
      return [
        {
          selector: '[data-tour="admin-tab-PEER_REVIEW"]',
          title: 'Tổng quan Flow Tab 10: Chấm Thuyết trình Nhóm & Đánh giá đồng đẳng',
          description:
            'Quy trình 4 bước trên giảng đường: <b>Tạo phiên thuyết trình → Chiếu Mã QR cho lớp chấm (/peer) → Giảng viên chấm Rubric &amp; Lưu → Xem điểm tổng hợp 70/30 đẩy sang Sổ điểm</b>.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="peer-btn-create"]',
          title: 'Bước 1: Bấm "Tạo phiên thuyết trình"',
          description:
            'Nhập tên buổi thuyết trình, chọn lớp và danh sách các nhóm. Hệ thống tự tạo ngay <b>Mã PIN &amp; Mã QR</b> để sinh viên cả lớp vào chấm điểm chéo.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="peer-select-session"]',
          title: 'Bước 2: Chọn phiên thuyết trình & Chiếu QR cho lớp',
          description:
            'Chọn phiên đang diễn ra tại đây. Khung ngay bên dưới sẽ hiện <b>Mã PIN &amp; QR</b> (cổng <code>/peer</code>) và tỷ lệ trọng số (mặc định 70% Giảng viên + 30% Trung vị cả lớp).',
          side: 'right',
        },
        {
          selector: '[data-tour="peer-rubric-card"]',
          title: 'Bước 3: Chấm điểm Rubric cho nhóm đang thuyết trình & Lưu',
          description:
            'Tại khung bên phải này, thầy/cô chọn từng mức điểm trên các tiêu chí Rubric (có thể bấm <b>Tùy chỉnh Rubric</b> nếu muốn sửa tiêu chí riêng), sau đó bấm <b>Lưu điểm &amp; Rubric</b>.<div class="vne-tour-tip"><b>Công bằng nội bộ nhóm:</b> Các thành viên trong nhóm tự chấm % đóng góp ẩn danh trên điện thoại → hệ thống tự quy đổi điểm cá nhân và cho phép đẩy thẳng vào Sổ điểm lớp (Tab 9).</div>',
          side: 'left',
          align: 'start',
        },
        {
          selector: '[data-tour="peer-btn-refresh"]',
          title: 'Bước 4: Bấm "Làm mới Live" cập nhật phiếu chấm từ lớp',
          description:
            'Sau khi nhóm thuyết trình xong và cả lớp vừa bấm gửi phiếu chấm trên điện thoại, bấm nút này để cập nhật ngay điểm trung vị mới nhất.',
          side: 'bottom',
        },
      ];

    case 'GROUP_DISCUSSION':
      return [
        {
          selector: '[data-tour="admin-tab-GROUP_DISCUSSION"]',
          title: 'Tổng quan Flow Tab 11: Tổ chức Thảo luận nhóm (Kiểu Padlet)',
          description:
            'Quy trình 4 bước: <b>Chọn mẫu kịch bản 1-chạm (hoặc Tạo bảng mới) → Mở bảng chiếu Mã PIN 6 số → Sinh viên gửi ý tưởng/ảnh/vẽ tay → Duyệt bài &amp; Cộng điểm thưởng</b>.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="discussion-templates-section"]',
          title: 'Bước 1 (Nhanh nhất): Chọn 1 Mẫu kịch bản lớp học 1-chạm',
          description:
            'Thầy/cô không cần tự thiết kế từ đầu — chỉ cần bấm chọn 1 trong 5 mẫu dựng sẵn (Thảo luận theo Nhóm, Phản biện 2 chiều, Bảng K–W–L, Sơ đồ nguyên nhân – hệ quả...) là có ngay bảng hoàn chỉnh!',
          side: 'top',
        },
        {
          selector: '[data-tour="discussion-btn-create"]',
          title: 'Hoặc tự tạo bảng theo ý muốn: "Tạo Bảng Thảo Luận Mới"',
          description:
            'Bấm nút đỏ hồng này nếu thầy/cô muốn tự đặt tên đề bài, chọn hình nền, số lượng nhóm và bật chế độ duyệt bài / ẩn danh sinh viên trên máy chiếu.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="discussion-layouts"]',
          title: 'Bước 2: Chọn 1 trong 4 kiểu bố cục hiển thị',
          description:
            '• <b>Chia Cột Nhóm (Shelf):</b> Mỗi nhóm 1 cột riêng dễ theo dõi.<br/>• <b>Tường Gạch (Wall):</b> Hiện toàn bộ thẻ ý tưởng cả lớp.<br/>• <b>Dòng Tin (Stream):</b> Xếp theo thứ tự thời gian.<br/>• <b>Sơ đồ 2D (Canvas):</b> Kéo thả thẻ và nối mũi tên tư duy.',
          side: 'top',
        },
        {
          selector: '[data-tour="discussion-boards-section"]',
          title: 'Bước 3 (Mở bảng & Chiếu lớp): Danh sách các Bảng đã tạo',
          description:
            'Các bảng thảo luận thầy/cô vừa tạo sẽ nằm tại đây. Bấm <b>Mở Bảng</b> để vào không gian trình chiếu, bật Mã PIN &amp; QR cho lớp quét gửi bài, chấm sao và đẩy điểm thưởng thẳng sang <b>Sổ Điểm Lớp</b>.',
          side: 'top',
        },
        {
          selector: '[data-tour="discussion-join-form"]',
          title: 'Mẹo xem thử nhanh: Mở bảng bằng Mã PIN',
          description:
            'Nếu muốn xem thử bảng thảo luận trông như thế nào trước khi dạy, thầy/cô bấm ngay dòng chữ <b>Trải nghiệm ngay Bảng mẫu Kinh tế (PIN: 686868)</b> trong khung này!',
          side: 'right',
        },
      ];

    default: {
      return [
        {
          selector: `[data-tour="admin-tab-${activeTab}"]`,
          title: spec ? `${spec.baseLabel} — ${spec.title}` : 'Hướng dẫn Tab hiện tại',
          description: spec
            ? spec.summary
            : 'Bạn đang ở khu vực làm việc của tab hiện tại.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="admin-main-content"]',
          title: 'Khu vực thao tác chính',
          description: spec?.tip
            ? `<div class="vne-tour-tip"><b>Mẹo nhanh:</b> ${spec.tip}</div>`
            : 'Thực hiện các thao tác của tab ngay tại đây.',
          side: 'top',
        },
      ];
    }
  }
}
