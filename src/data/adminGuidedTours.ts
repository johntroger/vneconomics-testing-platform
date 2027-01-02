import { ADMIN_TAB_REGISTRY, type AdminTabId } from './adminGuideRegistry';
import { tx } from '../i18n/i18nService.ts';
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
          title: tx({
            vi: 'Tổng quan Flow Tab 1: Tạo & Quản lý Học phần',
            en: 'Tab 1 Flow Overview: Create & Manage Courses',
            zh: '标签页 1 流程概览：创建与管理课程',
          }),
          description: tx({
            vi: 'Quy trình hoàn chỉnh ở Tab 1 gồm 4 bước ngắn: <b>Nhập Mã HP → Nhập Tên HP → Bấm Tạo Học phần → Chọn nút đi sang Ngân hàng câu hỏi</b>. Mỗi môn chỉ làm 1 lần đầu học kỳ.',
            en: 'The complete workflow in Tab 1 has 4 quick steps: <b>Enter Course Code → Enter Course Name → Click Create Course → Jump to Question Bank</b>. You only need to do this once per subject at the start of the semester.',
            zh: '标签页 1 的完整流程仅需 4 步：<b>输入课程代码 → 输入课程名称 → 点击创建课程 → 前往题库</b>。每门课程只需在学期初设置一次。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="courses-input-code"]',
          title: tx({
            vi: 'Bước 1: Nhập Mã học phần (viết tắt, không dấu)',
            en: 'Step 1: Enter Course Code (Short, No Accents)',
            zh: '第 1 步：输入课程代码（简短字母与数字）',
          }),
          description: tx({
            vi: 'Gõ mã ngắn gọn viết hoa cho môn học, ví dụ: <code>ECO101</code>, <code>FIN202</code>, <code>MKT301</code>.<div class="vne-tour-tip"><b>Tác dụng:</b> Mã này giúp đặt tên tự động cho file Excel câu hỏi và phân biệt nhanh các môn thầy/cô dạy.</div>',
            en: 'Type a short uppercase code for your subject, e.g., <code>ECO101</code>, <code>FIN202</code>, or <code>MKT301</code>.<div class="vne-tour-tip"><b>Why it helps:</b> This code is used to auto-name exported Excel question files and quickly tell your courses apart.</div>',
            zh: '输入简短的大写课程代码，例如：<code>ECO101</code>、<code>FIN202</code>、<code>MKT301</code>。<div class="vne-tour-tip"><b>作用：</b>该代码用于自动命名导出的题库 Excel 文件，并方便您快速区分所授课程。</div>',
          }),
          side: 'right',
        },
        {
          selector: '[data-tour="courses-input-name"]',
          title: tx({
            vi: 'Bước 2: Nhập Tên học phần đầy đủ',
            en: 'Step 2: Enter Full Course Name',
            zh: '第 2 步：输入完整课程名称',
          }),
          description: tx({
            vi: 'Gõ tên đầy đủ của môn học, ví dụ: <code>Kinh tế Vi mô 1</code>. Thầy/cô có thể sửa Học kỳ và Số tín chỉ ở các ô xung quanh nếu muốn.',
            en: 'Type the full subject name, e.g., <code>Microeconomics 1</code>. You can also adjust the Semester and Credits in the nearby fields if needed.',
            zh: '输入课程的完整名称，例如：<code>微观经济学 1</code>。如需调整，也可在旁边的输入框修改学期与学分。',
          }),
          side: 'right',
        },
        {
          selector: '[data-tour="courses-btn-submit"]',
          title: tx({
            vi: 'Bước 3: Bấm "+ Tạo Học phần" để lưu',
            en: 'Step 3: Click "+ Create Course" to Save',
            zh: '第 3 步：点击“+ 创建课程”保存',
          }),
          description: tx({
            vi: 'Bấm nút xanh này để tạo học phần mới. Ngay sau khi bấm, môn học sẽ xuất hiện trong danh sách bên phải và tự động được chọn ở ô <b>Học phần</b> trên cùng.',
            en: 'Click this blue button to create the new course. Right away, it will appear in the list on the right and be automatically selected in the top <b>Course</b> dropdown.',
            zh: '点击此蓝色按钮即可创建新课程。创建后课程会立即显示在右侧列表中，并自动在顶部<b>课程</b>选择框中选中。',
          }),
          side: 'top',
        },
        {
          selector: '[data-tour="courses-list"]',
          title: tx({
            vi: 'Bước 4 (Hoàn tất): Chọn Học phần & chuyển sang Tab 2',
            en: 'Step 4 (Done): Select Course & Move to Tab 2',
            zh: '第 4 步（完成）：选择课程并前往标签页 2',
          }),
          description: tx({
            vi: 'Trong danh sách bên này, thầy/cô thấy tất cả môn đã tạo kèm số lượng câu hỏi &amp; đề thi.<br/><br/>• Bấm nút <b>Ngân hàng câu hỏi</b> trên thẻ môn học để chuyển ngay sang <b>Tab 2</b> nạp câu hỏi.<br/>• Khi nào có đủ câu hỏi, bấm <b>Đề thi</b> để sang <b>Tab 3</b> tạo bài kiểm tra.',
            en: 'In this list, you can see all created courses along with their question and exam counts.<br/><br/>• Click <b>Question Bank</b> on a course card to jump straight to <b>Tab 2</b> and add questions.<br/>• Once you have enough questions, click <b>Exams</b> to move to <b>Tab 3</b> and build a test.',
            zh: '在此列表中可查看所有已创建课程及其题目数量和试卷数量。<br/><br/>• 点击课程卡片上的<b>题库</b>按钮，即可直接进入<b>标签页 2</b>录入题目。<br/>• 题目备齐后，点击<b>试卷</b>即可进入<b>标签页 3</b>组卷。',
          }),
          side: 'left',
          align: 'start',
        },
      ];

    case 'BANK':
      return [
        {
          selector: '[data-tour="admin-tab-BANK"]',
          title: tx({
            vi: 'Tổng quan Flow Tab 2: Xây dựng Ngân hàng Câu hỏi',
            en: 'Tab 2 Flow Overview: Build the Question Bank',
            zh: '标签页 2 流程概览：建设课程题库',
          }),
          description: tx({
            vi: 'Quy trình hoàn chỉnh ở Tab 2: <b>Tạo Chương → Nhập câu hỏi (bằng AI / Excel / Gõ tay) → Lọc &amp; rà soát lại danh sách câu hỏi</b> trước khi sang Tab 3 tạo đề.',
            en: 'The complete Tab 2 workflow: <b>Create Chapters → Add Questions (via AI / Excel / Manual) → Filter &amp; Review Your Question List</b> before heading to Tab 3 to create an exam.',
            zh: '标签页 2 的完整流程：<b>创建章节 → 录入题目（AI 助手 / Excel 导入 / 手动编写）→ 筛选并核对题目列表</b>，完成后即可前往标签页 3 组卷。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-chapter"]',
          title: tx({
            vi: 'Bước 1: Tạo khung các Chương (nếu chưa có)',
            en: 'Step 1: Set Up Chapter Structure (If Needed)',
            zh: '第 1 步：创建章节框架（如尚未创建）',
          }),
          description: tx({
            vi: 'Bấm vào đây để thêm tên Chương (ví dụ: <i>Chương 1: Tổng quan</i>, <i>Chương 2: Cung - Cầu</i>). Nếu thầy/cô nhập bằng file Excel có sẵn cột Chương thì hệ thống cũng tự tạo Chương giúp.',
            en: 'Click here to add chapter names (e.g., <i>Chapter 1: Overview</i>, <i>Chapter 2: Supply &amp; Demand</i>). If your Excel file already includes a Chapter column, the system will create chapters automatically.',
            zh: '点击此处添加章节名称（例如：<i>第 1 章：概论</i>、<i>第 2 章：供求关系</i>）。如果导入的 Excel 文件中已包含章节列，系统也会自动为您创建对应章节。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-tools"]',
          title: tx({
            vi: 'Bước 2 (Nếu dùng Excel): Tải File Excel Mẫu chuẩn',
            en: 'Step 2 (For Excel): Download the Standard Excel Template',
            zh: '第 2 步（若使用 Excel）：下载标准 Excel 模板',
          }),
          description: tx({
            vi: 'Bấm vào đây → chọn <b>Chọn &amp; Tải Mẫu Excel</b> để lấy file mẫu về máy điền câu hỏi đúng cột. Nút này cũng dùng để xuất toàn bộ ngân hàng ra Excel sao lưu.',
            en: 'Click here → choose <b>Select &amp; Download Excel Template</b> to get a ready-formatted file with the right columns. You can also export your entire question bank to Excel here for backup.',
            zh: '点击此处 → 选择<b>选择并下载 Excel 模板</b>获取标准列格式文件，在本地填好题目即可。此菜单也可将整个题库导出为 Excel 备份。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-ai"]',
          title: tx({
            vi: 'Bước 3A (Nhanh nhất): Nhờ Trợ lý AI soạn câu hỏi',
            en: 'Step 3A (Fastest): Generate Questions with AI Assistant',
            zh: '第 3A 步（最快方式）：使用 AI 助手生成题目',
          }),
          description: tx({
            vi: 'Bấm vào đây, nhập chủ đề hoặc dán đoạn giáo trình/đề cương vào. AI tự tạo bộ câu hỏi theo mức độ <b>Dễ – Trung bình – Khó</b> để thầy/cô duyệt và lưu thẳng vào Ngân hàng.',
            en: 'Click here, enter a topic, or paste a syllabus/lecture excerpt. The AI generates questions across <b>Easy – Medium – Hard</b> levels for you to review and save straight to your bank.',
            zh: '点击此处，输入主题或粘贴讲义/教学大纲片段，AI 会按<b>简单 – 中等 – 困难</b>难度自动生成题目，供您审核后直接存入题库。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-import"]',
          title: tx({
            vi: 'Bước 3B (Nạp hàng loạt): Import từ Excel / Google Sheets',
            en: 'Step 3B (Bulk Import): Import from Excel / Google Sheets',
            zh: '第 3B 步（批量导入）：从 Excel / Google Sheets 导入',
          }),
          description: tx({
            vi: 'Kéo thả file <code>.xlsx</code> đã soạn hoặc copy-paste trực tiếp từng dòng bảng từ Excel vào — nạp 50–200 câu hỏi chỉ mất vài giây.',
            en: 'Drag and drop your filled <code>.xlsx</code> file or copy-paste rows directly from Excel — importing 50–200 questions takes just a few seconds.',
            zh: '拖拽填好的 <code>.xlsx</code> 文件，或直接从 Excel 复制表格行粘贴进来——导入 50–200 道题只需几秒钟。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-add"]',
          title: tx({
            vi: 'Bước 3C (Bổ sung lẻ): Thêm từng câu hỏi trực tiếp',
            en: 'Step 3C (Single Entry): Add Individual Questions Manually',
            zh: '第 3C 步（单题补充）：手动逐题添加',
          }),
          description: tx({
            vi: 'Dùng để soạn lẻ 1–2 câu mới, câu có công thức toán học, câu điền từ (gõ <code>___</code>), câu tính toán số biến động <code>{a}</code> hoặc câu tự luận chấm Rubric.',
            en: 'Use this to author 1–2 individual items, math formulas, fill-in-the-blank items (type <code>___</code>), dynamic calculation questions <code>{a}</code>, or Rubric-graded essays.',
            zh: '适合单独编写 1–2 道新题、含数学公式的题目、填空题（输入 <code>___</code>）、动态数值计算题 <code>{a}</code> 或按 Rubric 评分的简答题。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-filter-bar"]',
          title: tx({
            vi: 'Bước 4 (Kiểm tra & Rà soát): Lọc theo Chương, Độ khó & Dạng câu',
            en: 'Step 4 (Review & Verify): Filter by Chapter, Difficulty & Type',
            zh: '第 4 步（检查与核对）：按章节、难度和题型筛选',
          }),
          description: tx({
            vi: 'Sau khi nạp câu hỏi xong, dùng thanh này để lọc xem từng Chương đã đủ số câu Dễ/TB/Khó chưa, tìm nhanh câu cần sửa hoặc xóa ở danh sách bên dưới.<div class="vne-tour-tip"><b>Hoàn tất Tab 2:</b> Khi kiểm tra thấy các Chương đã có đủ câu hỏi, thầy/cô bấm sang <b>Tab 3. Tạo Đề thi</b> để ghép thành bài kiểm tra!</div>',
            en: 'After adding questions, use this bar to check if each chapter has enough Easy/Medium/Hard items, and quickly find any question below to edit or delete.<div class="vne-tour-tip"><b>Tab 2 Complete:</b> Once every chapter has enough questions, switch to <b>Tab 3. Create Exam</b> to assemble your test!</div>',
            zh: '录入题目后，使用此筛选栏检查各章节的简单/中等/困难题目数量是否充足，并快速定位下方题目进行修改或删除。<div class="vne-tour-tip"><b>完成标签页 2：</b>确认各章节题量充足后，点击进入<b>标签页 3. 创建试卷</b>开始组卷！</div>',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-livegame"]',
          title: tx({
            vi: 'Mẹo thêm: Dùng ngay câu hỏi đang lọc để chơi Live Game',
            en: 'Bonus Tip: Launch a Live Game from Filtered Questions',
            zh: '额外技巧：直接用当前筛选题目开启实时游戏',
          }),
          description: tx({
            vi: 'Nếu muốn dùng bộ câu hỏi đang lọc làm trò chơi ôn tập kiểu Kahoot trên lớp, bấm nút tím này để mở phòng chơi ngay lập tức.',
            en: 'Want to turn the currently filtered questions into a Kahoot-style review game in class? Click this purple button to open a live game room right away.',
            zh: '如果想将当前筛选出的题目直接变成课堂 Kahoot 复习竞赛，点击此紫色按钮即可立即开启游戏房间。',
          }),
          side: 'bottom',
        },
      ];

    case 'EXAMS':
      return [
        {
          selector: '[data-tour="exams-btn-create"]',
          title: tx({
            vi: 'Bước 1: Tạo Đề thi mới cho Học phần',
            en: 'Step 1: Create a New Exam for This Course',
            zh: '第 1 步：为当前课程创建新试卷',
          }),
          description: tx({
            vi: 'Bấm nút xanh này để đặt tên bài kiểm tra (ví dụ: <i>Kiểm tra Giữa kỳ — Kinh tế Vi mô</i>). Hệ thống tự tạo sẵn 1 Mã PIN 6 số cho đề này.',
            en: 'Click this blue button to name your test (e.g., <i>Midterm Exam — Microeconomics</i>). The system automatically generates a 6-digit Room PIN for it.',
            zh: '点击此蓝色按钮为考试命名（例如：<i>期中测验 — 微观经济学</i>），系统会自动为该试卷生成 1 个 6 位 PIN 码。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="exams-matrix-card"]',
          title: tx({
            vi: 'Bước 2: Nhập số câu cần rút ở từng Chương (Ma trận đề)',
            en: 'Step 2: Set Question Quotas per Chapter (Exam Matrix)',
            zh: '第 2 步：设置各章节抽题数量（组卷矩阵）',
          }),
          description: tx({
            vi: 'Gõ số lượng câu muốn lấy ở mỗi Chương (ví dụ: Chương 1 lấy 5 câu, Chương 2 lấy 5 câu). Có thể chia chi tiết số câu Dễ / Trung bình / Khó nếu muốn.<br/><br/>Hệ thống tự rút ngẫu nhiên cho từng sinh viên nên các bạn ngồi cạnh nhau sẽ có mã đề khác nhau.',
            en: 'Enter how many questions to draw from each chapter (e.g., 5 from Chapter 1, 5 from Chapter 2). You can also split counts by Easy / Medium / Hard difficulty.<br/><br/>Questions are drawn randomly for each student, so neighbors receive different test variants.',
            zh: '填写每章需要抽取的题量（例如：第 1 章抽 5 题，第 2 章抽 5 题），也可按简单 / 中等 / 困难细分题数。<br/><br/>系统会为每位学生随机抽题组卷，相邻座位学生的试卷顺序与题目均不相同。',
          }),
          side: 'right',
          align: 'start',
        },
        {
          selector: '[data-tour="exams-btn-save-matrix"]',
          title: tx({
            vi: 'Bước 3: Bấm "Lưu Ma trận"',
            en: 'Step 3: Click "Save Matrix"',
            zh: '第 3 步：点击“保存组卷矩阵”',
          }),
          description: tx({
            vi: 'Sau khi điền xong số câu ở các Chương, bấm nút <b>Lưu Ma trận</b> ở cuối bảng để chốt số lượng câu hỏi của đề thi.',
            en: 'Once you finish entering chapter counts, click <b>Save Matrix</b> at the bottom of the table to lock in the exam’s question structure.',
            zh: '填好各章节题数后，点击表格底部的<b>保存组卷矩阵</b>按钮以锁定试卷题量配置。',
          }),
          side: 'top',
          align: 'end',
        },
        {
          selector: '[data-tour="exams-presets-box"]',
          title: tx({
            vi: 'Bước 4: Chọn nhanh 1 trong 3 Chế độ thi 1-chạm',
            en: 'Step 4: Pick 1 of 3 One-Click Exam Presets',
            zh: '第 4 步：一键选择 3 种预设考试模式之一',
          }),
          description: tx({
            vi: 'Thầy/cô không cần chỉnh nhiều nút phức tạp, chỉ cần bấm chọn 1 gói mẫu:<br/>• <b>Kiểm tra chuẩn:</b> Kiểm tra 15p / Giữa kỳ trên lớp.<br/>• <b>Thi nghiêm ngặt:</b> Khóa chặt chuyển tab, xáo trộn tối đa.<br/>• <b>Ôn tập / Luyện tập:</b> Cho làm nhiều lần, hiện đáp án sau khi nộp.',
            en: 'No need to tweak complex settings—just pick one preset:<br/>• <b>Standard Quiz:</b> Ideal for 15-min quizzes or midterms.<br/>• <b>Strict Proctored:</b> Tight tab-switch lock and full randomization.<br/>• <b>Practice / Review:</b> Unlimited attempts, showing answers after submission.',
            zh: '无需逐项调整复杂参数，直接选择 1 个预设方案即可：<br/>• <b>标准测验：</b>适合课堂 15 分钟随堂测验或期中考试。<br/>• <b>严格监考：</b>严格限制切屏并最大化打乱题目与选项。<br/>• <b>练习 / 复习模式：</b>支持多次作答，交卷后显示正确答案。',
          }),
          side: 'left',
          align: 'start',
        },
        {
          selector: '[data-tour="exams-pin-duration-box"]',
          title: tx({
            vi: 'Bước 5: Kiểm tra Mã PIN 6 số phòng thi',
            en: 'Step 5: Check the 6-Digit Exam Room PIN',
            zh: '第 5 步：核对 6 位考场 PIN 码',
          }),
          description: tx({
            vi: 'Thầy/cô có thể giữ nguyên 6 số tự sinh hoặc sửa thành 6 số thật dễ nhớ cho lớp (ví dụ: <code>202601</code>).',
            en: 'Keep the auto-generated 6 digits or customize them to something easy for your class to remember (e.g., <code>202601</code>).',
            zh: '您可以保留系统随机生成的 6 位数字，或修改为方便班级记忆的数字（例如：<code>202601</code>）。',
          }),
          side: 'top',
        },
        {
          selector: '[data-tour="exams-duration-box"]',
          title: tx({
            vi: 'Bước 6: Đặt Thời lượng làm bài (phút)',
            en: 'Step 6: Set Exam Duration (Minutes)',
            zh: '第 6 步：设置考试时长（分钟）',
          }),
          description: tx({
            vi: 'Nhập tổng số phút sinh viên được làm bài (ví dụ: <code>15</code>, <code>45</code> hoặc <code>60</code> phút). Hết giờ hệ thống tự động thu bài và lưu toàn bộ đáp án.',
            en: 'Enter total minutes allowed for the exam (e.g., <code>15</code>, <code>45</code>, or <code>60</code> minutes). When time expires, the system automatically collects and saves all answers.',
            zh: '输入允许学生作答的总分钟数（例如：<code>15</code>、<code>45</code> 或 <code>60</code> 分钟）。时间到后系统会自动收卷并保存全部答案。',
          }),
          side: 'top',
        },
        {
          selector: '[data-tour="exams-status-box"]',
          title: tx({
            vi: 'Bước 7: Chọn Trạng thái phòng thi',
            en: 'Step 7: Choose Exam Room Status',
            zh: '第 7 步：选择考场状态',
          }),
          description: tx({
            vi: '• <b>PHÒNG CHỜ (WAITING):</b> Khuyên dùng — sinh viên vào điểm danh sẵn nhưng chưa thấy đề.<br/>• <b>ĐANG MỞ (OPEN):</b> Sinh viên nhập PIN là làm bài ngay.<br/>• <b>ĐÃ ĐÓNG (CLOSED):</b> Khóa không cho vào thi nữa.',
            en: '• <b>WAITING:</b> Recommended — students check into the lobby without seeing questions yet.<br/>• <b>OPEN:</b> Students enter the PIN and start immediately.<br/>• <b>CLOSED:</b> Locks the room so no new entries are allowed.',
            zh: '• <b>候考室 (WAITING)：</b>推荐使用 — 学生可先扫码签到候考，但暂时看不到试题。<br/>• <b>进行中 (OPEN)：</b>学生输入 PIN 码即可立即开始答题。<br/>• <b>已关闭 (CLOSED)：</b>锁定考场，禁止继续进入考试。',
          }),
          side: 'top',
        },
        {
          selector: '[data-tour="exams-btn-save-config"]',
          title: tx({
            vi: 'Bước 8 (BẮT BUỘC): Bấm "Lưu cấu hình ca thi"',
            en: 'Step 8 (REQUIRED): Click "Save Shift Settings"',
            zh: '第 8 步（必做）：点击“保存场次配置”',
          }),
          description: tx({
            vi: 'Hoàn tất cài đặt bằng cách bấm nút xanh này để đồng bộ toàn bộ cấu hình lên máy chủ.<div class="vne-tour-warn"><b>Rất hay quên:</b> Sau khi sửa số phút, mã PIN hay trạng thái phòng, thầy/cô nhớ bấm <b>Lưu cấu hình ca thi</b> rồi mới chuyển sang Tab 4 mở phòng!</div>',
            en: 'Finish setup by clicking this blue button to sync all settings to the server.<div class="vne-tour-warn"><b>Commonly missed:</b> After changing duration, PIN, or room status, always click <b>Save Shift Settings</b> before switching to Tab 4 to open the room!</div>',
            zh: '点击此蓝色按钮完成设置，将全部配置同步至服务器。<div class="vne-tour-warn"><b>容易遗漏：</b>修改考试时长、PIN 码或考场状态后，请务必点击<b>保存场次配置</b>，再前往标签页 4 开启考场！</div>',
          }),
          side: 'top',
          align: 'end',
        },
        {
          selector: '[data-tour="exams-btn-preview"]',
          title: tx({
            vi: 'Bước 9 (Kiểm tra trước giờ thi): Preview Mobile',
            en: 'Step 9 (Pre-Exam Check): Mobile Preview',
            zh: '第 9 步（考前检查）：移动端预览',
          }),
          description: tx({
            vi: 'Bấm vào đây để xem thử giao diện đề thi thực tế trên điện thoại sinh viên xem chữ nghĩa, công thức có rõ đẹp không.',
            en: 'Click here to preview how the exam actually looks on a student’s phone and verify that text and formulas display cleanly.',
            zh: '点击此处模拟查看学生手机端的真实答题界面，检查文字与公式显示是否清晰美观。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="exams-btn-new-shift"]',
          title: tx({
            vi: 'Tiện ích thêm: Mở Ca thi mới / Nhân bản / Xuất Đề Giấy',
            en: 'Extra Tools: New Shift / Duplicate / Export Paper Exam',
            zh: '更多工具：新建场次 / 复制试卷 / 导出纸质试卷',
          }),
          description: tx({
            vi: '• <b>Mở Ca thi mới:</b> Dạy nhiều lớp cùng 1 đề gốc nhưng mỗi lớp có PIN &amp; bảng điểm riêng.<br/>• <b>Xuất Đề Giấy (.docx):</b> Nếu thi trên giấy, trộn nhiều mã đề in ra Word kèm phiếu tô OMR chấm bằng Camera.',
            en: '• <b>Open New Shift:</b> Teach multiple classes with one master exam while keeping separate PINs &amp; grade sheets.<br/>• <b>Export Paper Exam (.docx):</b> For paper-based exams, shuffle multiple test codes into Word along with OMR answer sheets for camera grading.',
            zh: '• <b>新建场次：</b>多个班级共用同一份主试卷，但每个班级拥有独立 PIN 码与成绩表。<br/>• <b>导出纸质试卷 (.docx)：</b>如需纸笔考试，可生成多套乱序 AB 卷 Word 文件，并附带支持摄像头扫描阅卷的 OMR 答题卡。',
          }),
          side: 'bottom',
        },
      ];

    case 'LIVE':
      return [
        {
          selector: '[data-tour="admin-tab-LIVE"]',
          title: tx({
            vi: 'Tổng quan Flow Tab 4: Tổ chức & Coi thi trực tiếp trên lớp',
            en: 'Tab 4 Flow Overview: Host & Proctor Live In-Class Exams',
            zh: '标签页 4 流程概览：课堂组织与实时监考',
          }),
          description: tx({
            vi: 'Quy trình 5 bước ngay trên giảng đường: <b>Chọn/Tạo Ca thi → Bật Phòng chờ → Chiếu PIN &amp; QR lên bảng → Bấm Phát đề đồng loạt → Theo dõi &amp; xử lý sự cố ở Bảng giám sát</b>.',
            en: 'A 5-step classroom workflow: <b>Select/Create Shift → Enable Waiting Room → Project PIN &amp; QR → Launch Exam Together → Monitor &amp; Assist in the Proctor Table</b>.',
            zh: '课堂现场 5 步流程：<b>选择/新建场次 → 开启候考室 → 投影 PIN 码与二维码 → 统一发卷开考 → 在监考表中实时监控与处理异常</b>。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="live-btn-new-shift"]',
          title: tx({
            vi: 'Bước 1: Tạo Ca thi mới cho lớp hôm nay (nếu dạy nhiều lớp)',
            en: 'Step 1: Create a New Shift for Today’s Class (If Teaching Multiple Sections)',
            zh: '第 1 步：为今日班级新建场次（多班级授课时）',
          }),
          description: tx({
            vi: 'Nếu Đề gốc dùng cho nhiều lớp (Ca Thứ 2, Ca Thứ 4...), bấm nút này đặt tên lớp để nhận <b>Mã PIN riêng và Danh sách điểm riêng</b> cho lớp hôm nay.',
            en: 'If the same master exam is used across sections (e.g., Monday Class, Wednesday Class), click here to name today’s class and get a <b>dedicated PIN and separate score list</b>.',
            zh: '若同一套主试卷用于多个班级（如周一班、周三班），点击此按钮填写班级名称，即可为今日班级生成<b>专属 PIN 码与独立成绩列表</b>。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="live-btn-waiting"]',
          title: tx({
            vi: 'Bước 2 (Khuyên dùng): Bật Chế độ Phòng chờ',
            en: 'Step 2 (Recommended): Turn On Waiting Room Mode',
            zh: '第 2 步（推荐）：开启候考室模式',
          }),
          description: tx({
            vi: 'Bấm nút này trước khi chiếu QR: sinh viên vào phòng sẽ dừng ở Sảnh điểm danh, <b>chưa nhìn thấy đề thi</b> cho đến khi cả lớp vào đủ.',
            en: 'Click this before projecting the QR code: students who join will wait in the check-in lobby and <b>cannot see the questions</b> until everyone is ready.',
            zh: '投影二维码前请先点击此按钮：学生扫码进入后将停留在签到候考大厅，<b>暂时看不到试题</b>，直到全班到齐再统一开考。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="live-btn-projector"]',
          title: tx({
            vi: 'Bước 3: Bấm "Chiếu Mã PIN & QR" lên máy chiếu',
            en: 'Step 3: Click "Project PIN & QR" on Screen',
            zh: '第 3 步：点击“投影 PIN 码与二维码”',
          }),
          description: tx({
            vi: 'Phóng to <b>Mã PIN 6 số + Mã QR</b> toàn màn hình để cả lớp giơ điện thoại quét vào phòng thi trong vài giây — không cần tạo tài khoản.',
            en: 'Display the <b>6-digit PIN + QR code</b> fullscreen so students can scan with their phones and join in seconds — no account sign-up needed.',
            zh: '全屏放大显示 <b>6 位 PIN 码 + 二维码</b>，全班学生用手机扫码几秒内即可进入考场，无需注册账号。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="live-btn-open"]',
          title: tx({
            vi: 'Bước 4: Bấm "Phát đề & Mở thi đồng loạt"',
            en: 'Step 4: Click "Release Exam & Start Together"',
            zh: '第 4 步：点击“统一发卷并开始考试”',
          }),
          description: tx({
            vi: 'Khi thấy sĩ số lớp đã vào đủ, bấm nút màu xanh lá này — màn hình toàn bộ sinh viên sẽ đồng loạt hiện câu hỏi và bắt đầu đếm ngược cùng lúc!',
            en: 'Once all students are in the lobby, click this green button — questions appear on every student’s screen simultaneously and the countdown begins together!',
            zh: '确认全班人数到齐后，点击此绿色按钮——所有学生屏幕将同步显示试题并同时开始倒计时！',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="live-proctor-table"]',
          title: tx({
            vi: 'Bước 5 (Trong & Cuối giờ thi): Bảng Giám sát Thí sinh trực tiếp',
            en: 'Step 5 (During & After Exam): Live Student Proctoring Table',
            zh: '第 5 步（考中与考后）：考生实时监考表',
          }),
          description: tx({
            vi: 'Toàn bộ thao tác coi thi nằm tại bảng này:<br/>• <b>Nhập danh sách SV (Roster):</b> Khóa chỉ cho đúng sinh viên trong lớp vào thi.<br/>• <b>Xử lý sự cố:</b> Nếu sinh viên lỡ thoát màn hình bị khóa bài (báo đỏ), bấm <b>Mở khóa</b> hoặc <b>+2p / +5p</b>.<br/>• <b>Cuối giờ:</b> Bấm <b>Biên bản Coi thi (A4)</b> để in danh sách vắng/vi phạm ký xác nhận, rồi sang <b>Tab 5</b> xuất Excel điểm.',
            en: 'All live proctoring tools are right in this table:<br/>• <b>Import Class Roster:</b> Restrict entry to enrolled students only.<br/>• <b>Resolve Issues:</b> If a student accidentally leaves the screen and gets locked (shown in red), click <b>Unlock</b> or <b>+2m / +5m</b>.<br/>• <b>End of Exam:</b> Click <b>Proctoring Report (A4)</b> to print absences/violations for sign-off, then open <b>Tab 5</b> to export Excel grades.',
            zh: '全部监考操作均在此表中完成：<br/>• <b>导入班级名单 (Roster)：</b>仅限本班名单内学生进入考试。<br/>• <b>异常处理：</b>若学生误触退出导致试卷锁定（红色提示），点击<b>解锁</b>或<b>+2分钟 / +5分钟</b>。<br/>• <b>考试结束：</b>点击<b>监考记录单 (A4)</b>打印缺考与违纪名单签字确认，随后前往<b>标签页 5</b>导出 Excel 成绩。',
          }),
          side: 'top',
          align: 'start',
        },
      ];

    case 'ANALYTICS_ESSAY':
      return [
        {
          selector: '[data-tour="admin-tab-ANALYTICS_ESSAY"]',
          title: tx({
            vi: 'Tổng quan Flow Tab 5: Chấm điểm, Phân tích & Xuất Excel',
            en: 'Tab 5 Flow Overview: Grade, Analyze & Export Excel',
            zh: '标签页 5 流程概览：评分、统计分析与导出 Excel',
          }),
          description: tx({
            vi: 'Quy trình sau khi kết thúc ca thi: <b>Xem phổ điểm → Kiểm tra tỷ lệ hiểu bài theo Chương → Rà soát câu sai/chấm lại → Chấm bài tự luận (nếu có) → Xuất Excel (.xlsx) nộp điểm</b>.',
            en: 'Post-exam workflow: <b>Review Score Distribution → Check Chapter Mastery → Audit Missed Items / Regrade → Grade Essays (If Any) → Export Excel (.xlsx)</b>.',
            zh: '考后处理流程：<b>查看成绩分布 → 检查各章掌握率 → 核查错题与重评 → 批改简答题（如有）→ 导出 Excel (.xlsx) 上报成绩</b>。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="analytics-charts-box"]',
          title: tx({
            vi: 'Bước 1: Xem Biểu đồ phổ điểm & Tổng quan ca thi',
            en: 'Step 1: View Score Distribution Charts & Shift Summary',
            zh: '第 1 步：查看成绩分布图表与本场概况',
          }),
          description: tx({
            vi: 'Nhìn nhanh điểm trung bình, điểm cao nhất/thấp nhất, số bài đạt và biểu đồ phân bố điểm của cả lớp ngay sau khi sinh viên nộp bài.',
            en: 'Quickly see average, highest/lowest scores, pass counts, and the class score histogram right after students submit.',
            zh: '学生交卷后即可直观查看全班平均分、最高/最低分、及格人数及成绩分布柱状图。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="analytics-chapter-card"]',
          title: tx({
            vi: 'Bước 2: Đánh giá năng lực theo Chương & Rà soát câu hỏi',
            en: 'Step 2: Chapter Mastery & Question Audit',
            zh: '第 2 步：按章节评估掌握度并核查试题',
          }),
          description: tx({
            vi: '• <b>Màu Xanh (≥ 70%):</b> Lớp nắm vững.<br/>• <b>Màu Vàng (50–69%):</b> Mức trung bình.<br/>• <b>Màu Đỏ (&lt; 50%):</b> Lớp làm sai nhiều, nên giảng ôn lại.<div class="vne-tour-tip"><b>Tính năng cứu cánh:</b> Ở bảng Phân tích câu hỏi bên dưới, nếu phát hiện câu nào bị nhập nhầm đáp án đúng, thầy/cô bấm <b>Sửa &amp; Chấm lại</b> — hệ thống tự tính lại điểm cho cả lớp!</div>',
            en: '• <b>Green (≥ 70%):</b> Strong class mastery.<br/>• <b>Yellow (50–69%):</b> Moderate mastery.<br/>• <b>Red (&lt; 50%):</b> High error rate—worth reviewing in class.<div class="vne-tour-tip"><b>Lifesaver feature:</b> In the Question Analysis table below, if you spot an item with a mistyped answer key, click <b>Edit &amp; Regrade</b> — scores recalculate automatically for the entire class!</div>',
            zh: '• <b>绿色 (≥ 70%)：</b>班级掌握牢固。<br/>• <b>黄色 (50–69%)：</b>掌握度中等。<br/>• <b>红色 (&lt; 50%)：</b>错题率较高，建议课堂重点复盘。<div class="vne-tour-tip"><b>救场功能：</b>在下方试题分析表中，若发现某道题标准答案录入有误，点击<b>修改并重评</b>——系统会自动为全班重新核算分数！</div>',
          }),
          side: 'top',
        },
        {
          selector: '[data-tour="analytics-student-matrix"]',
          title: tx({
            vi: 'Bước 3: Xem Ma trận Đúng/Sai từng câu của từng sinh viên',
            en: 'Step 3: Inspect Per-Student Item Correctness Matrix',
            zh: '第 3 步：查看每位学生的逐题对错矩阵',
          }),
          description: tx({
            vi: 'Kiểm tra chi tiết từng thí sinh làm đúng câu nào, sai câu nào (dễ dàng đối chiếu khi sinh viên thắc mắc bài làm).',
            en: 'Check exactly which questions each student got right or wrong—handy for reviewing grades with students.',
            zh: '查看每位考生具体答对或答错了哪些题目（学生查分或申诉时便于快速核对）。',
          }),
          side: 'top',
        },
        {
          selector: '[data-tour="analytics-essay-card"]',
          title: tx({
            vi: 'Bước 4: Chấm bài Tự luận (nếu đề có câu tự luận)',
            en: 'Step 4: Grade Essay Responses (If Included)',
            zh: '第 4 步：批改简答题（若试卷包含主观题）',
          }),
          description: tx({
            vi: 'Nếu đề có câu hỏi Tự luận, danh sách bài cần chấm hiện ở đây. Thầy/cô bấm vào từng sinh viên để xem bài viết, chấm điểm theo Rubric và lưu lại — tổng điểm tự cập nhật ngay.',
            en: 'If the exam contains essay questions, pending submissions appear here. Click each student to read their response, score against the Rubric, and save — total grades update immediately.',
            zh: '若试卷含有简答题，待批改列表会显示在此处。点击每位学生即可查看作答内容、按 Rubric 打分并保存——总成绩将立即自动更新。',
          }),
          side: 'top',
        },
        {
          selector: '[data-tour="analytics-btn-export-xlsx"]',
          title: tx({
            vi: 'Bước 5 (Hoàn tất): Bấm "Xuất Excel (.xlsx)" tải sổ điểm',
            en: 'Step 5 (Done): Click "Export Excel (.xlsx)" to Download Grades',
            zh: '第 5 步（完成）：点击“导出 Excel (.xlsx)”下载成绩表',
          }),
          description: tx({
            vi: 'Tải file Excel đẹp chuẩn văn phòng gồm 3 sheet (Tổng hợp ca thi, Bảng điểm từng sinh viên, Thống kê theo Chương) để lưu hồ sơ hoặc nhập điểm lên cổng trường.',
            en: 'Download a clean 3-sheet Excel workbook (Shift Summary, Student Grade Sheet, Chapter Breakdown) ready for archiving or uploading to your university portal.',
            zh: '下载格式规范的 3 工作表 Excel 文件（场次汇总、学生成绩表、章节统计），方便归档或导入学校教务系统。',
          }),
          side: 'bottom',
        },
      ];

    case 'EMAILS':
      return [
        {
          selector: '[data-tour="admin-tab-EMAILS"]',
          title: tx({
            vi: 'Tổng quan Flow Tab 6: Kiểm tra & Đối soát Email báo điểm',
            en: 'Tab 6 Flow Overview: Verify & Reconcile Score Emails',
            zh: '标签页 6 流程概览：检查与核对成绩通知邮件',
          }),
          description: tx({
            vi: 'Quy trình đối soát khi cần: <b>Gửi thư thử trước giờ thi → Tìm kiếm theo tên/email sinh viên → Kiểm tra trạng thái Đã gửi hay Lỗi</b>.',
            en: 'Troubleshooting flow when needed: <b>Send a test email before class → Search by student name/email → Check Sent vs. Failed status</b>.',
            zh: '需要核对邮件时的处理流程：<b>考前发送测试邮件 → 按学生姓名/邮箱检索 → 查看已发送或发送失败状态</b>。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="emails-btn-test"]',
          title: tx({
            vi: 'Bước 1 (Trước buổi thi): Bấm "Test Mailer" gửi thử',
            en: 'Step 1 (Before Exam): Click "Test Mailer"',
            zh: '第 1 步（考前检查）：点击“Test Mailer”试发邮件',
          }),
          description: tx({
            vi: 'Nhập email của chính thầy/cô để nhận thử 1 thư mẫu từ hệ thống, đảm bảo đường truyền email đang hoạt động thông suốt trước khi mở ca thi.',
            en: 'Enter your own email address to receive a sample message and confirm mail delivery is working smoothly before starting the exam.',
            zh: '输入教师本人邮箱以接收 1 封系统测试邮件，确保开考前邮件发送通道畅通。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="emails-search-bar"]',
          title: tx({
            vi: 'Bước 2 (Khi SV báo chưa thấy mail): Tìm kiếm & Lọc trạng thái',
            en: 'Step 2 (When a Student Reports Missing Mail): Search & Filter Status',
            zh: '第 2 步（学生反馈未收到邮件时）：检索与筛选状态',
          }),
          description: tx({
            vi: 'Gõ MSSV, họ tên hoặc email của sinh viên vào ô tìm kiếm, hoặc lọc nhanh các thư bị trạng thái <b>FAILED (Lỗi gửi)</b>.',
            en: 'Type the student’s ID, name, or email in the search box, or filter quickly for <b>FAILED</b> deliveries.',
            zh: '在搜索框输入学生学号、姓名或邮箱，或快速筛选处于 <b>FAILED（发送失败）</b>状态的邮件。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="emails-log-list"]',
          title: tx({
            vi: 'Bước 3 (Đọc kết quả & Xử lý): Danh sách Nhật ký Email',
            en: 'Step 3 (Read Status & Fix): Email Delivery Logs',
            zh: '第 3 步（查看结果与处理）：邮件发送日志列表',
          }),
          description: tx({
            vi: '• Nếu thấy ghi <b>SENT</b>: Thư đã gửi thành công — nhắc sinh viên kiểm tra mục Quảng cáo / Thư rác (Spam).<br/>• Nếu sinh viên gõ sai chính tả email (VD <code>@gmai.com</code>): Quay lại <b>Tab 4. Giám sát Live</b> bấm biểu tượng Phong bì ở dòng sinh viên đó để sửa email và gửi lại.',
            en: '• If status is <b>SENT</b>: Delivery succeeded — ask the student to check their Promotions or Spam folder.<br/>• If the student mistyped their email (e.g., <code>@gmai.com</code>): Return to <b>Tab 4. Live Proctor</b>, click the Envelope icon on that student’s row to fix the address and resend.',
            zh: '• 若显示 <b>SENT</b>：邮件已成功发出 — 请提醒学生检查推广邮件或垃圾邮件箱 (Spam)。<br/>• 若学生误填了邮箱地址（如 <code>@gmai.com</code>）：返回<b>标签页 4. 实时监考</b>，点击该学生行上的信封图标修正邮箱并重发。',
          }),
          side: 'top',
        },
      ];

    case 'LIVE_GAME':
      return [
        {
          selector: '[data-tour="admin-tab-LIVE_GAME"]',
          title: tx({
            vi: 'Tổng quan Flow Tab 7: Tổ chức Trò chơi & Khảo sát trên lớp',
            en: 'Tab 7 Flow Overview: Host Classroom Games & Polls',
            zh: '标签页 7 流程概览：组织课堂互动游戏与问卷投票',
          }),
          description: tx({
            vi: 'Tab 7 gồm 4 công cụ tương tác trực tiếp ngay trên máy chiếu. Thầy/cô chọn 1 trong 4 thẻ bên trên tùy hoạt động muốn làm trong tiết học:',
            en: 'Tab 7 packs 4 projector-ready interactive tools. Pick one of the 4 sub-tabs above depending on your classroom activity:',
            zh: '标签页 7 内置 4 种适合大屏投影的实时互动工具。请根据课堂活动需要，选择上方对应的子标签页：',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="livegame-sub-kahoot"]',
          title: tx({
            vi: 'Công cụ 1: Kahoot Live Arena (Thi đấu trắc nghiệm)',
            en: 'Tool 1: Kahoot Live Arena (Quiz Competition)',
            zh: '工具 1：Kahoot 实时竞赛',
          }),
          description: tx({
            vi: 'Tổ chức thi trả lời nhanh kiểu Kahoot có bảng xếp hạng và nhạc nền vui nhộn (hỗ trợ thi Cá nhân hoặc Theo Đội).',
            en: 'Run fast-paced Kahoot-style trivia with a live leaderboard and upbeat background music (supports Solo or Team mode).',
            zh: '组织带实时排行榜与趣味背景音乐的 Kahoot 风格抢答竞赛（支持个人赛或团队赛）。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="livegame-quick-launch"]',
          title: tx({
            vi: 'Cách mở nhanh Kahoot 1-chạm từ Học phần / Đề thi',
            en: '1-Click Kahoot Launch from Course / Exam',
            zh: '从课程/试卷一键快速开启 Kahoot',
          }),
          description: tx({
            vi: 'Không cần soạn lại đề! Nếu Học phần hiện tại đã có câu hỏi ở Tab 2, thầy/cô bấm ngay nút ở khung này để mở phòng Kahoot chiếu PIN &amp; QR cho lớp vào chơi tại <code>/play</code>.',
            en: 'No need to rewrite questions! If your active course already has questions in Tab 2, click here to launch a Kahoot room with PIN &amp; QR for students to join at <code>/play</code>.',
            zh: '无需重新出题！只要当前课程在标签页 2 已有题目，点击此处按钮即可直接开启 Kahoot 房间并投影 PIN 码与二维码，学生访问 <code>/play</code> 即可加入。',
          }),
          side: 'top',
        },
        {
          selector: '[data-tour="livegame-sub-minigame"]',
          title: tx({
            vi: 'Công cụ 2: Gọi tên ngẫu nhiên & Game Việt lớp học',
            en: 'Tool 2: Random Picker & Classroom Minigames',
            zh: '工具 2：随机点名与课堂趣味小游戏',
          }),
          description: tx({
            vi: 'Bấm sang thẻ này để quay vòng quay gọi tên sinh viên, chia nhóm ngẫu nhiên hoặc chơi các trò chơi dân gian (Kéo co, Rồng rắn, Đua xe...) kết nối trực tiếp Sổ điểm cộng.',
            en: 'Open this sub-tab to spin a student name wheel, form random groups, or play folk/arcade minigames (Tug of War, Dragon Snake, Racing...) synced directly with Bonus Points.',
            zh: '点击此子标签页可使用随机点名转盘、随机分组，或开展课堂趣味小游戏（拔河、龙蛇接力、赛车等），得分可直接同步至课堂加分册。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="livegame-sub-poll"]',
          title: tx({
            vi: 'Công cụ 3: Quick Poll (Khảo sát & Word Cloud trực tiếp)',
            en: 'Tool 3: Quick Poll (Live Survey & Word Cloud)',
            zh: '工具 3：快速投票（实时问卷与词云）',
          }),
          description: tx({
            vi: 'Bấm sang thẻ này để tạo câu hỏi bình chọn nhanh, Đám mây từ, Thang điểm đánh giá rồi chiếu QR cho cả lớp quét tham gia trong 30 giây.',
            en: 'Open this sub-tab to create quick polls, Word Clouds, or rating scales, then project the QR code so the whole class can respond in 30 seconds.',
            zh: '点击此子标签页可快速创建选择题投票、词云或评分量表，投影二维码后全班 30 秒内即可扫码参与。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="livegame-sub-classpoints"]',
          title: tx({
            vi: 'Công cụ 4: Sổ Điểm Lớp (Cộng điểm phát biểu suốt kỳ)',
            en: 'Tool 4: Class Points Ledger (Semester Participation)',
            zh: '工具 4：课堂加分册（全学期发言与表现积分）',
          }),
          description: tx({
            vi: 'Bấm sang thẻ này để tạo danh sách lớp cố định, cộng/trừ điểm phát biểu hoặc điểm thưởng Minigame — mọi điểm cộng sẽ tự đồng bộ sang <b>Tab 9 (Sổ điểm tổng hợp)</b>.',
            en: 'Open this sub-tab to keep a persistent class roster and award/deduct participation or minigame bonus points — all points sync automatically to <b>Tab 9 (Master Gradebook)</b>.',
            zh: '点击此子标签页可维护固定班级名单，记录发言加减分或小游戏奖励分——所有加分会自动同步至<b>标签页 9（综合成绩册）</b>。',
          }),
          side: 'bottom',
        },
      ];

    case 'ATTENDANCE':
      return [
        {
          selector: '[data-tour="admin-tab-ATTENDANCE"]',
          title: tx({
            vi: 'Tổng quan Flow Tab 8: Quy trình Điểm danh QR trọn gói',
            en: 'Tab 8 Flow Overview: End-to-End QR Attendance',
            zh: '标签页 8 流程概览：一站式二维码考勤流程',
          }),
          description: tx({
            vi: 'Gồm 4 bước đơn giản: <b>Nhập Excel lớp (1 lần đầu kỳ) → Tạo buổi điểm danh mỗi buổi học → Chiếu QR 1 phút &amp; Hậu kiểm vắng có phép → Xuất Excel cuối kỳ</b>.',
            en: 'Just 4 simple steps: <b>Import Class Roster (once per term) → Start a Session Each Class → Project QR for 1 Min &amp; Adjust Excused Absences → Export End-of-Term Excel</b>.',
            zh: '仅需 4 个简单步骤：<b>导入班级 Excel 名单（学期初一次）→ 每节课创建签到场次 → 投影二维码 1 分钟并核对请假 → 期末导出 Excel 汇总</b>。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="attend-btn-create-class"]',
          title: tx({
            vi: 'Bước 1 (Làm 1 lần đầu học kỳ): Tạo Lớp / Nhập Excel SV',
            en: 'Step 1 (Once per Semester): Create Class / Import Student Excel',
            zh: '第 1 步（每学期一次）：创建班级 / 导入学生 Excel',
          }),
          description: tx({
            vi: 'Bấm nút xanh này, tải file Excel danh sách sinh viên của trường lên. Hệ thống tự nhận diện cột MSSV, Họ tên và tạo sẵn danh sách lớp.',
            en: 'Click this blue button and upload your university’s Excel class roster. The system automatically detects Student ID and Full Name columns to build your roster.',
            zh: '点击此蓝色按钮并上传学校导出的班级学生名单 Excel 文件，系统会自动识别学号与姓名列并生成班级名单。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="attend-select-class"]',
          title: tx({
            vi: 'Bước 2: Chọn Lớp đang giảng dạy hôm nay',
            en: 'Step 2: Select Today’s Class',
            zh: '第 2 步：选择今日授课班级',
          }),
          description: tx({
            vi: 'Chọn đúng lớp học trong danh sách xổ xuống này. (Nếu đầu kỳ có sinh viên thêm/bớt môn, bấm nút <b>Sửa lớp / DS</b> ngay bên cạnh).',
            en: 'Choose your active class from this dropdown. (If students add/drop during add-drop week, click <b>Edit Class / Roster</b> right next to it.)',
            zh: '从此下拉菜单中选择当前授课班级。（若学期初有学生加退选，可点击旁边的<b>编辑班级 / 名单</b>进行调整。）',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="attend-btn-create-session"]',
          title: tx({
            vi: 'Bước 3 (Mỗi buổi học): Bấm "+ Tạo Buổi Điểm Danh"',
            en: 'Step 3 (Every Class): Click "+ New Attendance Session"',
            zh: '第 3 步（每堂课）：点击“+ 创建签到场次”',
          }),
          description: tx({
            vi: 'Nhập tên buổi (VD: <i>Buổi 3</i>), bật kiểm tra GPS (nếu muốn chống quét hộ từ xa) rồi bấm mở — hệ thống tự hiện <b>Mã QR tự đổi theo giây + Passcode 4 số</b> để chiếu lên bảng.',
            en: 'Name the session (e.g., <i>Session 3</i>), optionally toggle GPS lock to prevent remote proxy check-ins, and launch — a <b>rotating QR code + 4-digit Passcode</b> appears for projection.',
            zh: '输入课次名称（例如：<i>第 3 节</i>），按需开启 GPS 定位防代签后点击开启——屏幕将显示<b>每秒动态刷新的二维码 + 4 位口令</b>供投影签到。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="attend-session-detail"]',
          title: tx({
            vi: 'Bước 4: Chiếu lại QR, Hậu kiểm Vắng có phép & Lưu',
            en: 'Step 4: Re-Project QR, Mark Excused Absences & Save',
            zh: '第 4 步：重新投影二维码、核对请假并保存',
          }),
          description: tx({
            vi: 'Chọn một buổi học ở cột bên trái để xem chi tiết tại đây:<br/>• Bấm <b>Chiếu QR</b> nếu cần mở lại mã cho bạn đi muộn.<br/>• Tích tay chuyển trạng thái <b>Đi muộn / Vắng có phép</b> cho từng em rồi bấm <b>Lưu</b>.<br/>• Có thể bấm <b>Xuất Excel</b> cho riêng buổi học này.',
            en: 'Select any session on the left to manage it here:<br/>• Click <b>Project QR</b> to reopen check-in for late arrivals.<br/>• Manually mark <b>Late / Excused</b> statuses for individual students and click <b>Save</b>.<br/>• You can also <b>Export Excel</b> for this single session.',
            zh: '在左侧选择任意课次即可在此查看详情：<br/>• 若有学生迟到，可点击<b>投影二维码</b>重新开放补签。<br/>• 可手动勾选修改学生的<b>迟到 / 请假</b>状态后点击<b>保存</b>。<br/>• 也可单独为该节课<b>导出 Excel</b>。',
          }),
          side: 'left',
          align: 'start',
        },
        {
          selector: '[data-tour="attend-btn-export-matrix"]',
          title: tx({
            vi: 'Bước 5 (Cuối học kỳ): Xuất Tổng hợp tất cả các buổi (.xlsx)',
            en: 'Step 5 (End of Term): Export Full-Term Summary (.xlsx)',
            zh: '第 5 步（学期末）：导出全学期考勤汇总 (.xlsx)',
          }),
          description: tx({
            vi: 'Bấm nút này để tải 1 file Excel tổng hợp toàn bộ các buổi học trong kỳ kèm tỷ lệ % chuyên cần của từng sinh viên để nộp về khoa/phòng Đào tạo.',
            en: 'Click here to download one consolidated Excel file covering all class sessions and each student’s attendance percentage for department submission.',
            zh: '点击此按钮可下载包含本学期全部课次及每位学生出勤百分比的汇总 Excel 文件，方便提交院系或教务处。',
          }),
          side: 'bottom',
        },
      ];

    case 'GRADEBOOK':
      return [
        {
          selector: '[data-tour="admin-tab-GRADEBOOK"]',
          title: tx({
            vi: 'Tổng quan Flow Tab 9: Tổng hợp Điểm quá trình & Công bố cho SV',
            en: 'Tab 9 Flow Overview: Consolidate & Publish Course Grades',
            zh: '标签页 9 流程概览：汇总平时成绩并向学生公布',
          }),
          description: tx({
            vi: 'Hệ thống tự gom điểm từ <b>Điểm danh QR (Tab 8) + Điểm cộng Minigame (Tab 7) + Điểm kiểm tra (Tab 4–5)</b>. Quy trình gồm 4 bước:',
            en: 'The system automatically pulls scores from <b>QR Attendance (Tab 8) + Minigame Bonus Points (Tab 7) + Exam Scores (Tabs 4–5)</b>. Follow these 4 steps:',
            zh: '系统会自动归集<b>二维码考勤（标签页 8）+ 小游戏加分（标签页 7）+ 测验成绩（标签页 4–5）</b>。操作流程分为 4 步：',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="gradebook-select-class"]',
          title: tx({
            vi: 'Bước 1: Chọn Lớp cần tổng hợp điểm',
            en: 'Step 1: Select Class to Grade',
            zh: '第 1 步：选择需要汇总成绩的班级',
          }),
          description: tx({
            vi: 'Chọn lớp điểm danh từ danh sách này. Bảng điểm tổng hợp và cảnh báo đỏ <b>CẤM THI</b> (nếu vắng quá quy định) sẽ tự động tính ngay bên dưới.',
            en: 'Pick an attendance class from this dropdown. The gradebook matrix and red <b>EXAM BARRED</b> alerts (when absences exceed the limit) calculate automatically below.',
            zh: '从此列表选择对应考勤班级，下方将自动计算综合成绩表，并对缺勤超限学生显示红色<b>取消考试资格</b>预警。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="gradebook-btn-settings"]',
          title: tx({
            vi: 'Bước 2: Thiết lập Công thức & Trọng số điểm',
            en: 'Step 2: Configure Grading Weights & Formula',
            zh: '第 2 步：设置成绩权重与计算公式',
          }),
          description: tx({
            vi: 'Bấm vào đây để mở bảng chỉnh % trọng số từng cột (VD: Chuyên cần 20%, Giữa kỳ 30%, Thuyết trình 50%), ngưỡng % vắng bị cấm thi và quy tắc làm tròn điểm (0.1 / 0.25 / 0.5) rồi bấm <b>Lưu công thức lớp này</b>.',
            en: 'Click here to adjust column weights (e.g., Attendance 20%, Midterm 30%, Presentation 50%), absence threshold for exam barring, and rounding rules (0.1 / 0.25 / 0.5), then click <b>Save Class Formula</b>.',
            zh: '点击此处调整各成绩列占比（如：考勤 20%、期中 30%、汇报 50%）、缺勤取消考试资格阈值及四舍五入规则（0.1 / 0.25 / 0.5），最后点击<b>保存本班公式</b>。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="gradebook-btn-portal-link"]',
          title: tx({
            vi: 'Bước 3: Copy Link /tra-cuu gửi vào nhóm lớp',
            en: 'Step 3: Copy /tra-cuu Link for Your Class Chat',
            zh: '第 3 步：复制 /tra-cuu 查分链接发至班级群',
          }),
          description: tx({
            vi: 'Bấm nút xanh lá này để chép đường dẫn gửi cho sinh viên. Mỗi em chỉ cần nhập MSSV là tự xem được số buổi vắng, điểm cộng và điểm quá trình của riêng mình — không cần hỏi riêng thầy/cô.',
            en: 'Click this green button to copy the student lookup link. Each student enters their Student ID to privately view their own absences, bonus points, and term grade — saving you individual DMs.',
            zh: '点击此绿色按钮复制查分链接并发送给学生。学生只需输入学号即可自助查看个人缺勤次数、加分及平时成绩，无需逐一私信询问教师。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="gradebook-btn-export-xlsx"]',
          title: tx({
            vi: 'Bước 4 (Hoàn tất): Xuất Excel Sổ điểm tổng hợp (.xlsx)',
            en: 'Step 4 (Done): Export Master Gradebook (.xlsx)',
            zh: '第 4 步（完成）：导出综合成绩册 Excel (.xlsx)',
          }),
          description: tx({
            vi: 'Bấm nút tím này để tải trọn bộ Sổ điểm tổng hợp của lớp về máy tính, sẵn sàng nộp hoặc nhập lên hệ thống quản lý đào tạo của trường.',
            en: 'Click this purple button to download the complete class gradebook to your computer, ready to submit or import into your university’s academic portal.',
            zh: '点击此紫色按钮即可将完整班级综合成绩册下载至本地，随时用于归档或导入学校教务管理系统。',
          }),
          side: 'bottom',
        },
      ];

    case 'PEER_REVIEW':
      return [
        {
          selector: '[data-tour="admin-tab-PEER_REVIEW"]',
          title: tx({
            vi: 'Tổng quan Flow Tab 10: Chấm Thuyết trình Nhóm & Đánh giá đồng đẳng',
            en: 'Tab 10 Flow Overview: Group Presentations & Peer Review',
            zh: '标签页 10 流程概览：小组汇报评分与同伴互评',
          }),
          description: tx({
            vi: 'Quy trình 4 bước trên giảng đường: <b>Tạo phiên thuyết trình → Chiếu Mã QR cho lớp chấm (/peer) → Giảng viên chấm Rubric &amp; Lưu → Xem điểm tổng hợp 70/30 đẩy sang Sổ điểm</b>.',
            en: 'A 4-step classroom flow: <b>Create Presentation Session → Project QR for Class Voting (/peer) → Score Instructor Rubric &amp; Save → Review 70/30 Combined Score &amp; Push to Gradebook</b>.',
            zh: '课堂现场 4 步流程：<b>创建汇报场次 → 投影二维码供全班互评 (/peer) → 教师按 Rubric 评分并保存 → 查看 70/30 综合得分并同步至成绩册</b>。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="peer-btn-create"]',
          title: tx({
            vi: 'Bước 1: Bấm "Tạo phiên thuyết trình"',
            en: 'Step 1: Click "Create Presentation Session"',
            zh: '第 1 步：点击“创建汇报场次”',
          }),
          description: tx({
            vi: 'Nhập tên buổi thuyết trình, chọn lớp và danh sách các nhóm. Hệ thống tự tạo ngay <b>Mã PIN &amp; Mã QR</b> để sinh viên cả lớp vào chấm điểm chéo.',
            en: 'Enter the session title, pick your class, and list the presenting groups. The system generates a <b>PIN &amp; QR code</b> immediately so peers can submit evaluations.',
            zh: '填写汇报场次名称、关联班级与各汇报小组名单，系统会立即生成 <b>PIN 码与二维码</b>供全班扫码互评。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="peer-select-session"]',
          title: tx({
            vi: 'Bước 2: Chọn phiên thuyết trình & Chiếu QR cho lớp',
            en: 'Step 2: Select Session & Project QR to the Class',
            zh: '第 2 步：选择汇报场次并投影二维码',
          }),
          description: tx({
            vi: 'Chọn phiên đang diễn ra tại đây. Khung ngay bên dưới sẽ hiện <b>Mã PIN &amp; QR</b> (cổng <code>/peer</code>) và tỷ lệ trọng số (mặc định 70% Giảng viên + 30% Trung vị cả lớp).',
            en: 'Choose the active session here. The panel below displays the <b>PIN &amp; QR</b> (at <code>/peer</code>) and score weights (default: 70% Instructor + 30% Class Median).',
            zh: '在此选择当前正在进行的汇报场次。下方卡片将显示 <b>PIN 码与二维码</b>（入口 <code>/peer</code>）以及权重比例（默认 70% 教师评分 + 30% 全班中位数）。',
          }),
          side: 'right',
        },
        {
          selector: '[data-tour="peer-rubric-card"]',
          title: tx({
            vi: 'Bước 3: Chấm điểm Rubric cho nhóm đang thuyết trình & Lưu',
            en: 'Step 3: Score the Presenting Group’s Rubric & Save',
            zh: '第 3 步：为当前汇报小组按 Rubric 评分并保存',
          }),
          description: tx({
            vi: 'Tại khung bên phải này, thầy/cô chọn từng mức điểm trên các tiêu chí Rubric (có thể bấm <b>Tùy chỉnh Rubric</b> nếu muốn sửa tiêu chí riêng), sau đó bấm <b>Lưu điểm &amp; Rubric</b>.<div class="vne-tour-tip"><b>Công bằng nội bộ nhóm:</b> Các thành viên trong nhóm tự chấm % đóng góp ẩn danh trên điện thoại → hệ thống tự quy đổi điểm cá nhân và cho phép đẩy thẳng vào Sổ điểm lớp (Tab 9).</div>',
            en: 'In this right-hand panel, select a score level for each Rubric criterion (click <b>Customize Rubric</b> to edit criteria), then click <b>Save Score &amp; Rubric</b>.<div class="vne-tour-tip"><b>Fair team grading:</b> Group members anonymously rate each other’s contribution % on their phones → the system calculates individual scores and pushes them straight to the Gradebook (Tab 9).</div>',
            zh: '在右侧面板中逐项点选 Rubric 评分等级（如需调整标准可点击<b>自定义 Rubric</b>），完成后点击<b>保存分数与 Rubric</b>。<div class="vne-tour-tip"><b>组内公平分配：</b>小组成员可在手机端匿名互评各自贡献度百分比 → 系统自动折算个人得分并支持一键推送至班级成绩册（标签页 9）。</div>',
          }),
          side: 'left',
          align: 'start',
        },
        {
          selector: '[data-tour="peer-btn-refresh"]',
          title: tx({
            vi: 'Bước 4: Bấm "Làm mới Live" cập nhật phiếu chấm từ lớp',
            en: 'Step 4: Click "Live Refresh" to Pull Class Ballots',
            zh: '第 4 步：点击“实时刷新”同步全班互评票数',
          }),
          description: tx({
            vi: 'Sau khi nhóm thuyết trình xong và cả lớp vừa bấm gửi phiếu chấm trên điện thoại, bấm nút này để cập nhật ngay điểm trung vị mới nhất.',
            en: 'Once a group finishes presenting and the class submits their phone ratings, click this button to pull the latest median score immediately.',
            zh: '小组汇报结束且全班在手机端提交互评后，点击此按钮即可立即刷新最新全班中位数得分。',
          }),
          side: 'bottom',
        },
      ];

    case 'GROUP_DISCUSSION':
      return [
        {
          selector: '[data-tour="admin-tab-GROUP_DISCUSSION"]',
          title: tx({
            vi: 'Tổng quan Flow Tab 11: Tổ chức Thảo luận nhóm (Kiểu Padlet)',
            en: 'Tab 11 Flow Overview: Group Discussion Boards (Padlet-Style)',
            zh: '标签页 11 流程概览：组织小组讨论板（类 Padlet）',
          }),
          description: tx({
            vi: 'Quy trình 4 bước: <b>Chọn mẫu kịch bản 1-chạm (hoặc Tạo bảng mới) → Mở bảng chiếu Mã PIN 6 số → Sinh viên gửi ý tưởng/ảnh/vẽ tay → Duyệt bài &amp; Cộng điểm thưởng</b>.',
            en: 'A 4-step workflow: <b>Pick a 1-Click Template (or Create a Custom Board) → Open Board &amp; Project 6-Digit PIN → Students Post Notes/Images/Sketches → Approve Posts &amp; Award Bonus Points</b>.',
            zh: '4 步流程：<b>一键选用课堂模板（或新建讨论板）→ 打开讨论板并投影 6 位 PIN 码 → 学生发送观点/图片/手绘涂鸦 → 审核内容并奖励课堂加分</b>。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="discussion-templates-section"]',
          title: tx({
            vi: 'Bước 1 (Nhanh nhất): Chọn 1 Mẫu kịch bản lớp học 1-chạm',
            en: 'Step 1 (Fastest): Pick a 1-Click Classroom Template',
            zh: '第 1 步（最快）：一键选择课堂讨论模板',
          }),
          description: tx({
            vi: 'Thầy/cô không cần tự thiết kế từ đầu — chỉ cần bấm chọn 1 trong 5 mẫu dựng sẵn (Thảo luận theo Nhóm, Phản biện 2 chiều, Bảng K–W–L, Sơ đồ nguyên nhân – hệ quả...) là có ngay bảng hoàn chỉnh!',
            en: 'No need to build from scratch — just click any of the 5 ready-made templates (Group Columns, Debate Pros/Cons, K–W–L Board, Cause &amp; Effect Map...) to spin up a complete board instantly!',
            zh: '无需从零搭建——只需点击 5 套内置模板之一（分组专栏、正反辩论、K–W–L 学习板、因果关系图等），即可立即生成完整讨论板！',
          }),
          side: 'top',
        },
        {
          selector: '[data-tour="discussion-btn-create"]',
          title: tx({
            vi: 'Hoặc tự tạo bảng theo ý muốn: "Tạo Bảng Thảo Luận Mới"',
            en: 'Or Build Your Own: "Create New Discussion Board"',
            zh: '或自由定制：“新建讨论板”',
          }),
          description: tx({
            vi: 'Bấm nút đỏ hồng này nếu thầy/cô muốn tự đặt tên đề bài, chọn hình nền, số lượng nhóm và bật chế độ duyệt bài / ẩn danh sinh viên trên máy chiếu.',
            en: 'Click this rose button to customize the prompt, wallpaper theme, number of groups, post moderation, or anonymous projector display.',
            zh: '点击此玫瑰红按钮可自定义讨论主题、背景样式、小组数量，并开启发帖审核或大屏匿名展示模式。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="discussion-layouts"]',
          title: tx({
            vi: 'Bước 2: Chọn 1 trong 4 kiểu bố cục hiển thị',
            en: 'Step 2: Choose 1 of 4 Board Layouts',
            zh: '第 2 步：选择 4 种讨论板布局之一',
          }),
          description: tx({
            vi: '• <b>Chia Cột Nhóm (Shelf):</b> Mỗi nhóm 1 cột riêng dễ theo dõi.<br/>• <b>Tường Gạch (Wall):</b> Hiện toàn bộ thẻ ý tưởng cả lớp.<br/>• <b>Dòng Tin (Stream):</b> Xếp theo thứ tự thời gian.<br/>• <b>Sơ đồ 2D (Canvas):</b> Kéo thả thẻ và nối mũi tên tư duy.',
            en: '• <b>Shelf:</b> A dedicated column per group for easy tracking.<br/>• <b>Wall:</b> A masonry grid of every idea across the class.<br/>• <b>Stream:</b> Chronological feed layout.<br/>• <b>2D Canvas:</b> Drag cards freely and connect ideas with arrows.',
            zh: '• <b>分组专栏 (Shelf)：</b>每组独立一列，清晰便于对比。<br/>• <b>砖墙视图 (Wall)：</b>瀑布流展示全班所有观点卡片。<br/>• <b>时间流 (Stream)：</b>按发布时间顺序排列。<br/>• <b>二维画布 (Canvas)：</b>自由拖拽卡片并用箭头连线梳理思路。',
          }),
          side: 'top',
        },
        {
          selector: '[data-tour="discussion-boards-section"]',
          title: tx({
            vi: 'Bước 3 (Mở bảng & Chiếu lớp): Danh sách các Bảng đã tạo',
            en: 'Step 3 (Open & Project): Your Created Boards',
            zh: '第 3 步（打开与投影）：已创建的讨论板列表',
          }),
          description: tx({
            vi: 'Các bảng thảo luận thầy/cô vừa tạo sẽ nằm tại đây. Bấm <b>Mở Bảng</b> để vào không gian trình chiếu, bật Mã PIN &amp; QR cho lớp quét gửi bài, chấm sao và đẩy điểm thưởng thẳng sang <b>Sổ Điểm Lớp</b>.',
            en: 'Your boards appear here. Click <b>Open Board</b> to enter presenter mode, show the PIN &amp; QR for class submissions, star top posts, and push bonus points straight to <b>Class Points</b>.',
            zh: '您创建的讨论板会显示在此处。点击<b>打开讨论板</b>进入大屏展示空间，开启 PIN 码与二维码供全班扫码发帖、点赞评星，并将奖励分直接同步至<b>课堂加分册</b>。',
          }),
          side: 'top',
        },
        {
          selector: '[data-tour="discussion-join-form"]',
          title: tx({
            vi: 'Mẹo xem thử nhanh: Mở bảng bằng Mã PIN',
            en: 'Quick Demo Tip: Open a Board by PIN',
            zh: '快速体验技巧：通过 PIN 码进入演示板',
          }),
          description: tx({
            vi: 'Nếu muốn xem thử bảng thảo luận trông như thế nào trước khi dạy, thầy/cô bấm ngay dòng chữ <b>Trải nghiệm ngay Bảng mẫu Kinh tế (PIN: 686868)</b> trong khung này!',
            en: 'Want to see what a live board looks like before teaching? Click <b>Try the Economics Demo Board (PIN: 686868)</b> right inside this box!',
            zh: '上课前想先预览讨论板效果？直接点击此框内的<b>立即体验经济学示范板（PIN：686868）</b>即可！',
          }),
          side: 'right',
        },
      ];

    case 'LMS':
      return [
        {
          selector: '[data-tour="admin-tab-LMS"]',
          title: tx({
            vi: 'Tổng quan Tab 12: Hệ thống LMS & Lớp Ôn tập',
            en: 'Tab 12 Overview: LMS & Review Classes',
            zh: '标签页 12 概览：LMS 与复习班',
          }),
          description: tx({
            vi: 'Quy trình 3 bước đơn giản: <b>Tạo Lớp LMS → Chiếu QR &amp; Mã lớp 6 ký tự cho sinh viên → Đăng tài liệu, rút Quiz/Flashcard từ Tab 2 &amp; theo dõi tiến độ</b>.',
            en: 'A simple 3-step flow: <b>Create LMS Class → Project 6-char Join Code &amp; QR → Upload Materials, Import Quiz/Flashcards from Tab 2 &amp; Track Progress</b>.',
            zh: '简单 3 步流程：<b>新建 LMS 班级 → 投影 6 位加入码与二维码 → 上传资料、从题库导入测验/闪卡并追踪进度</b>。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="lms-btn-create-class"]',
          title: tx({
            vi: 'Bước 1: Tạo Lớp LMS / Ôn tập mới',
            en: 'Step 1: Create a New LMS Review Class',
            zh: '第 1 步：新建 LMS 复习班',
          }),
          description: tx({
            vi: 'Bấm nút này để mở lớp mới. Hệ thống tự tạo Mã lớp 6 ký tự (và Mã QR riêng) để sinh viên đăng nhập tại <b>/lms</b> và tham gia.',
            en: 'Click here to create a class. A unique 6-character Join Code and QR code are generated automatically for students to join at <b>/lms</b>.',
            zh: '点击此按钮新建班级，系统将自动生成专属 6 位加入码和二维码，供学生前往 <b>/lms</b> 登录加入。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="lms-btn-open-student"]',
          title: tx({
            vi: 'Xem thử Cổng Học tập Sinh viên (/lms)',
            en: 'Preview the Student Portal (/lms)',
            zh: '预览学生学习门户 (/lms)',
          }),
          description: tx({
            vi: 'Bấm để mở tab mới xem giao diện dành riêng cho sinh viên (tài khoản sinh viên độc lập nên không làm mất phiên đăng nhập Giảng viên của thầy/cô).',
            en: 'Open the student-facing learning portal in a new tab (student login is isolated, so your instructor session stays active).',
            zh: '在新标签页预览学生端学习门户（学生登录与教师后台完全独立，不会退出当前登录状态）。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="lms-curriculum-area"]',
          title: tx({
            vi: 'Bước 2: Soạn Chương học, Tài liệu &amp; Quiz ôn tập',
            en: 'Step 2: Build Modules, Materials &amp; Quizzes',
            zh: '第 2 步：编排章节、资料与复习测验',
          }),
          description: tx({
            vi: 'Chia nội dung theo từng Chương/Module rõ ràng. Hỗ trợ đính kèm link tài liệu (Drive/OneDrive/PDF — không up tệp trực tiếp), bài học nhúng video YouTube &amp; công thức KaTeX, hoặc rút <b>Quiz &amp; Flashcards</b> tự động từ Ngân hàng câu hỏi Tab 2!',
            en: 'Organize materials into modules. Attach document links (Drive/OneDrive/PDF — no direct server upload), write KaTeX lessons with embedded YouTube videos, or import <b>Quizzes &amp; Flashcards</b> directly from Tab 2!',
            zh: '按章节清晰整理学习内容，支持附加资料链接（不直接上传文件）、编写可嵌入 YouTube 视频与 KaTeX 公式的课程，或从标签页 2 题库直接导入<b>测验与闪卡</b>！',
          }),
          side: 'top',
        },
        {
          selector: '[data-tour="lms-tab-CREDENTIALS"]',
          title: tx({ vi: 'Bước 3: Cấp chứng chỉ và huy hiệu NFT', en: 'Step 3: Issue NFT Certificates and Badges', zh: '第 3 步：签发 NFT 证书与徽章' }),
          description: tx({
            vi: 'Mở mục này để xem sinh viên nào đã đủ điều kiện, cấp chứng chỉ có trang xác thực và gửi bản NFT vào ví của sinh viên.',
            en: 'Open this tab to see who qualifies, issue certificates with a verification page, and send the NFT to each student wallet.',
            zh: '打开此标签可查看达标学生，签发带验证页面的证书，并将 NFT 发送至学生钱包。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="lms-nft-contract"]',
          title: tx({ vi: 'Chuẩn bị một lần: tạo hợp đồng NFT', en: 'One-Time Setup: Create the NFT Contract', zh: '一次性准备：创建 NFT 合约' }),
          description: tx({
            vi: 'Quản trị viên cài ví MetaMask, xin ETH thử nghiệm miễn phí rồi bấm <b>Tạo hợp đồng</b>. Chỉ làm một lần cho mọi lớp.',
            en: 'The administrator installs MetaMask, gets free test ETH, and clicks <b>Create contract</b>. This is done once for all classes.',
            zh: '管理员安装 MetaMask，免费领取测试 ETH，然后点击<b>创建合约</b>。所有班级只需操作一次。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="lms-nft-issue"]',
          title: tx({ vi: 'Duyệt và cấp', en: 'Review and Issue', zh: '审核并签发' }),
          description: tx({
            vi: 'Đánh dấu chứng chỉ hoặc huy hiệu cho từng sinh viên rồi bấm <b>Cấp</b>. Trang xác thực có hiệu lực ngay, kể cả khi sinh viên chưa có ví.',
            en: 'Tick certificates or badges for each student, then click <b>Issue</b>. The verification page works right away, even without a wallet.',
            zh: '为每位学生勾选证书或徽章，然后点击<b>签发</b>。即使学生没有钱包，验证页面也立即生效。',
          }),
          side: 'top',
        },
        {
          selector: '[data-tour="lms-nft-mint"]',
          title: tx({ vi: 'Gửi NFT vào ví sinh viên', en: 'Send NFTs to Student Wallets', zh: '发送 NFT 至学生钱包' }),
          description: tx({
            vi: 'Bấm <b>Gửi NFT bằng ví của tôi</b> và xác nhận trong MetaMask. Cấp nhầm thì bấm <b>Thu hồi</b> ở đúng dòng đó.',
            en: 'Click <b>Send NFTs with my wallet</b> and confirm in MetaMask. If one was issued by mistake, click <b>Revoke</b> on its row.',
            zh: '点击<b>用我的钱包发送 NFT</b> 并在 MetaMask 中确认。如签发有误，在该行点击<b>撤销</b>。',
          }),
          side: 'top',
        },
      ];

    case 'ACADEMY_PRO':
      return [
        {
          selector: '[data-tour="admin-tab-ACADEMY_PRO"]',
          title: tx({
            vi: 'Tab 13. Học thuật Pro (Menu xổ xuống 5 Module)',
            en: 'Tab 13. Academic Pro (5-Module Dropdown)',
            zh: 'Tab 13. 教学进阶（5 模块下拉菜单）',
          }),
          description: tx({
            vi: 'Bấm vào nút này bất cứ lúc nào để mở menu xổ xuống chọn nhanh 5 công cụ chuẩn quốc tế mà không làm chật thanh menu ngang.',
            en: 'Click this button anytime to open the compact dropdown menu containing all 5 international academic modules.',
            zh: '随时点击此按钮即可展开紧凑下拉菜单，快速切换 5 大国际标准教学模块。',
          }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="academy-pro-hub"]',
          title: tx({
            vi: 'Thanh chuyển nhanh 5 Module Học thuật Pro',
            en: 'Quick Switcher for All 5 Academic Pro Modules',
            zh: '5 大教学进阶模块快速切换栏',
          }),
          description: tx({
            vi: 'Chuyển nhanh giữa <b>13.1 Video Tương tác</b>, <b>13.2 FSRS-5</b>, <b>13.3 OBE AUN-QA (.docx)</b>, <b>13.4 Exit Ticket &amp; Cảnh báo sớm</b> và <b>13.5 Chấm chéo &amp; APA 7</b>.',
            en: 'Switch seamlessly between <b>13.1 Interactive Video</b>, <b>13.2 FSRS-5</b>, <b>13.3 OBE AUN-QA (.docx)</b>, <b>13.4 Exit Tickets &amp; Early-Warning</b>, and <b>13.5 Calibrated Peer &amp; APA 7</b>.',
            zh: '在 <b>13.1 互动视频</b>、<b>13.2 FSRS-5</b>、<b>13.3 OBE AUN-QA (.docx)</b>、<b>13.4 课后反馈与预警</b> 与 <b>13.5 校准互评与 APA 7</b> 之间一键切换。',
          }),
          side: 'top',
        },
      ];

    default: {
      return [
        {
          selector: `[data-tour="admin-tab-${activeTab}"]`,
          title: spec
            ? `${spec.baseLabel} — ${spec.title}`
            : tx({
                vi: 'Hướng dẫn Tab hiện tại',
                en: 'Current Tab Guide',
                zh: '当前标签页指南',
              }),
          description: spec
            ? spec.summary
            : tx({
                vi: 'Bạn đang ở khu vực làm việc của tab hiện tại.',
                en: 'You are in the workspace for the current tab.',
                zh: '您当前位于该标签页的工作区。',
              }),
          side: 'bottom',
        },
        {
          selector: '[data-tour="admin-main-content"]',
          title: tx({
            vi: 'Khu vực thao tác chính',
            en: 'Main Workspace Area',
            zh: '主操作区',
          }),
          description: spec?.tip
            ? `<div class="vne-tour-tip"><b>${tx({
                vi: 'Mẹo nhanh:',
                en: 'Quick tip:',
                zh: '小技巧：',
              })}</b> ${spec.tip}</div>`
            : tx({
                vi: 'Thực hiện các thao tác của tab ngay tại đây.',
                en: 'Perform this tab’s actions right here.',
                zh: '请在此处完成本标签页的操作。',
              }),
          side: 'top',
        },
      ];
    }
  }
}
