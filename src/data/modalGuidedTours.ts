import { tx } from '../i18n/i18nService.ts';
import type { GuidedTourStep } from '../utils/guidedTour';

export const MODAL_TOUR_IDS = {
  AI_AUTHORING: 'modal_ai_authoring',
  EXCEL_BANK: 'modal_excel_bank',
  QUESTION_EDITOR: 'modal_question_editor',
  PAPER_EXPORT: 'modal_paper_export',
  CREATE_EXAM: 'modal_create_exam',
  ATTEND_CLASS: 'modal_attend_class',
  ATTEND_SESSION: 'modal_attend_session',
  PEER_CREATE: 'modal_peer_create',
  DISCUSSION_CREATE: 'modal_discussion_create',
  LMS_CLASS_MODAL: 'modal_lms_class',
  LMS_ITEM_MODAL: 'modal_lms_item',
} as const;

interface LocalizedText {
  vi: string;
  en: string;
  zh: string;
}

interface LocalizedModalStepSpec {
  selector?: string;
  title: LocalizedText;
  description: LocalizedText;
  side?: GuidedTourStep['side'];
  align?: GuidedTourStep['align'];
}

/**
 * Evaluates tx(...) lazily via property getters whenever a tour reads
 * step.title / step.description, so switching languages updates modal tours
 * immediately without reloading the page or changing caller signatures.
 */
function createDynamicStep(spec: LocalizedModalStepSpec): GuidedTourStep {
  return {
    selector: spec.selector,
    side: spec.side,
    align: spec.align,
    get title() {
      return tx(spec.title);
    },
    get description() {
      return tx(spec.description);
    },
  };
}

export const AI_AUTHORING_MODAL_STEPS: GuidedTourStep[] = [
  createDynamicStep({
    selector: '[data-tour="ai-modal-apikey"]',
    title: {
      vi: 'Bước 1 (Làm 1 lần): Dán Gemini API Key cá nhân',
      en: 'Step 1 (Once): Paste Your Personal Gemini API Key',
      zh: '第 1 步（仅需一次）：粘贴个人 Gemini API Key',
    },
    description: {
      vi: 'Thầy/cô lấy mã khóa miễn phí từ <b>aistudio.google.com</b> rồi dán vào ô này. Khóa chỉ lưu riêng trên máy tính của thầy/cô nên rất an toàn.',
      en: 'Get a free key from <b>aistudio.google.com</b> and paste it here. The key is stored only on your own computer, keeping it private and secure.',
      zh: '前往 <b>aistudio.google.com</b> 获取免费密钥并粘贴到此处。密钥仅保存在您本地电脑中，安全可靠。',
    },
    side: 'bottom',
  }),
  createDynamicStep({
    selector: '[data-tour="ai-modal-tabs"]',
    title: {
      vi: 'Bước 2: Chọn chế độ AI cần dùng',
      en: 'Step 2: Choose AI Generation Mode',
      zh: '第 2 步：选择所需的 AI 模式',
    },
    description: {
      vi: '• <b>1. Sinh câu hỏi từ Giáo trình / Slide:</b> Tạo hàng loạt câu Trắc nghiệm / Đúng-Sai / Điền khuyết.<br/>• <b>2. Tự sinh Rubric Tự luận:</b> Tạo nhanh bảng tiêu chí chấm ý chính cho câu Tự luận ngắn.',
      en: '• <b>1. Generate Questions from Textbook / Slides:</b> Batch-create Multiple Choice / True-False / Fill-in-the-Blank items.<br/>• <b>2. Auto-Generate Essay Rubric:</b> Quickly build key-point grading criteria for short essay questions.',
      zh: '• <b>1. 根据讲义 / 幻灯片生成题目：</b>批量生成单选题 / 判断题 / 填空题。<br/>• <b>2. 自动生成简答题 Rubric：</b>快速生成短文题得分要点评分标准。',
    },
    side: 'bottom',
  }),
  createDynamicStep({
    selector: '[data-tour="ai-modal-config"]',
    title: {
      vi: 'Bước 3: Chọn Chương, Số câu và Loại câu hỏi',
      en: 'Step 3: Choose Chapter, Question Count & Type',
      zh: '第 3 步：选择章节、题数与题型',
    },
    description: {
      vi: 'Nhập tên Chương muốn lưu câu hỏi vào, chọn số lượng câu cần AI tạo (3, 5, 8 hoặc 10 câu) và chọn dạng câu (Trắc nghiệm 4 chọn 1, Đúng/Sai, Điền khuyết hoặc Hỗn hợp).',
      en: 'Enter the target Chapter name, choose how many questions to generate (3, 5, 8, or 10), and select the format (4-option MCQ, True/False, Fill-in-the-Blank, or Mixed).',
      zh: '输入要保存的目标章节名称，选择 AI 生成题数（3、5、8 或 10 题），并选择题型（四选一单选、判断、填空或混合题型）。',
    },
    side: 'bottom',
  }),
  createDynamicStep({
    selector: '[data-tour="ai-modal-source"]',
    title: {
      vi: 'Bước 4: Dán đoạn Giáo trình / Đề cương / Slide vào đây',
      en: 'Step 4: Paste Textbook / Syllabus / Slide Excerpt Here',
      zh: '第 4 步：在此粘贴教材 / 大纲 / 幻灯片内容',
    },
    description: {
      vi: 'Copy một đoạn bài giảng hoặc ghi rõ chủ đề (ví dụ: <i>"Quy luật cung cầu và điểm cân bằng thị trường"</i>) dán vào khung lớn này để AI bám sát nội dung thầy/cô dạy.',
      en: 'Copy a lecture excerpt or enter a clear topic (e.g., <i>"Law of Supply and Demand and Market Equilibrium"</i>) into this box so the AI stays aligned with what you teach.',
      zh: '复制一段课堂讲义或写明主题（例如：<i>“供求规律与市场均衡点”</i>）粘贴到此大框中，AI 将紧扣您的教学内容出题。',
    },
    side: 'top',
  }),
  createDynamicStep({
    selector: '[data-tour="ai-modal-generate"]',
    title: {
      vi: 'Bước 5: Bấm "Sinh câu hỏi" → Xem trước → Bấm Lưu vào Ngân hàng',
      en: 'Step 5: Click "Generate Questions" → Preview → Save to Bank',
      zh: '第 5 步：点击“生成题目” → 预览 → 保存至题库',
    },
    description: {
      vi: 'Bấm nút tím này rồi đợi khoảng 5–10 giây. Các câu hỏi AI tạo sẽ hiện ngay bên dưới để thầy/cô rà soát trước khi bấm nút <b>Lưu vào Ngân hàng</b>!',
      en: 'Click this purple button and wait 5–10 seconds. Generated questions appear right below so you can review them before clicking <b>Save to Question Bank</b>!',
      zh: '点击此紫色按钮并等待约 5–10 秒，AI 生成的题目会立即显示在下方，确认无误后再点击<b>保存至题库</b>！',
    },
    side: 'top',
  }),
];

export const EXCEL_BANK_MODAL_STEPS: GuidedTourStep[] = [
  createDynamicStep({
    selector: '[data-tour="excel-modal-template"]',
    title: {
      vi: 'Bước 1: Tải File Excel Mẫu chuẩn về máy',
      en: 'Step 1: Download the Standard Excel Template',
      zh: '第 1 步：下载标准 Excel 模板到电脑',
    },
    description: {
      vi: 'Nếu đề chỉ có Trắc nghiệm 4 đáp án (A, B, C, D), thầy/cô không cần tích gì thêm — chỉ cần bấm nút xanh <b>Tải Mẫu 4 Đáp Án</b> để nhận file Excel 10 cột cực gọn, điền câu hỏi vào đó rồi lưu lại.',
      en: 'If your exam only uses 4-option MCQs (A, B, C, D), no extra checkboxes are needed — just click the green <b>Download 4-Option Template</b> button for a clean 10-column Excel file, fill in your questions, and save.',
      zh: '如果试卷仅包含 4 选项单选题（A、B、C、D），无需额外勾选任何设置——直接点击绿色<b>下载 4 选项模板</b>按钮即可获得简洁的 10 列 Excel 模板，填入题目并保存即可。',
    },
    side: 'bottom',
  }),
  createDynamicStep({
    selector: '[data-tour="excel-modal-source-tabs"]',
    title: {
      vi: 'Bước 2: Chọn 1 trong 3 cách đưa câu hỏi vào web',
      en: 'Step 2: Choose 1 of 3 Ways to Import Questions',
      zh: '第 2 步：选择 3 种导入题目方式之一',
    },
    description: {
      vi: '• <b>Chọn Tệp .xlsx / .csv:</b> Tải file Excel đã điền từ máy tính.<br/>• <b>Dán Từ Excel (Ctrl+V):</b> Bôi đen copy trực tiếp trong Excel rồi dán thẳng vào web, khỏi cần lưu file.<br/>• <b>Nhập Word (.docx / Văn bản):</b> Dán đề thi Word sẵn có để hệ thống tự tách câu hỏi &amp; đáp án.',
      en: '• <b>Choose .xlsx / .csv File:</b> Upload a filled Excel file from your computer.<br/>• <b>Paste from Excel (Ctrl+V):</b> Highlight and copy cells directly in Excel, then paste here without saving a file.<br/>• <b>Import Word (.docx / Text):</b> Paste an existing Word test and let the system auto-parse questions &amp; answers.',
      zh: '• <b>选择 .xlsx / .csv 文件：</b>从电脑上传已填写好的 Excel 文件。<br/>• <b>从 Excel 粘贴 (Ctrl+V)：</b>在 Excel 中框选复制后直接粘贴到网页中，无需另存文件。<br/>• <b>导入 Word (.docx / 文本)：</b>粘贴现有 Word 试卷，系统会自动拆分题干与选项。',
    },
    side: 'bottom',
  }),
  createDynamicStep({
    selector: '[data-tour="excel-modal-dropzone"]',
    title: {
      vi: 'Bước 3: Kéo thả file hoặc dán nội dung vào khung này',
      en: 'Step 3: Drop File or Paste Content Here',
      zh: '第 3 步：拖入文件或在此框内粘贴内容',
    },
    description: {
      vi: 'Bấm chọn file Excel (hoặc dán nội dung nếu đang ở thẻ Dán / Word). Hệ thống sẽ tự kiểm tra lỗi từng dòng và hiển thị bảng xem trước ngay bên dưới.',
      en: 'Select your Excel file (or paste content if using the Paste / Word tab). The system validates every row automatically and displays a preview table below.',
      zh: '点击选择 Excel 文件（或在“粘贴 / Word”标签页中直接粘贴内容）。系统会自动逐行校验并在下方显示预览表格。',
    },
    side: 'top',
  }),
  createDynamicStep({
    selector: '[data-tour="excel-modal-confirm"]',
    title: {
      vi: 'Bước 4 (Hoàn tất): Bấm nút "Nạp ... câu hỏi hợp lệ vào Kho"',
      en: 'Step 4 (Done): Click "Import ... Valid Questions to Bank"',
      zh: '第 4 步（完成）：点击“导入 ... 道有效题目到题库”',
    },
    description: {
      vi: 'Sau khi thấy số câu hợp lệ hiện lên, thầy/cô bấm nút màu xanh ở góc dưới cùng bên phải này để lưu toàn bộ câu hỏi vào Ngân hàng.<div class="vne-tour-tip"><b>An toàn:</b> Các dòng bị thiếu thông tin sẽ tự động bỏ qua và báo đỏ rõ ràng, không làm hỏng dữ liệu cũ.</div>',
      en: 'Once the valid question count appears, click this green button at the bottom right to save all items to your Question Bank.<div class="vne-tour-tip"><b>Safe by design:</b> Rows with missing data are skipped and flagged clearly in red without harming existing questions.</div>',
      zh: '看到有效题目数量显示后，点击右下角此绿色按钮即可将全部题目存入题库。<div class="vne-tour-tip"><b>安全保护：</b>缺少关键信息的行会自动跳过并以红色清晰标出，绝不会破坏已有题库数据。</div>',
    },
    side: 'top',
    align: 'end',
  }),
];

export const QUESTION_EDITOR_MODAL_STEPS: GuidedTourStep[] = [
  createDynamicStep({
    selector: '[data-tour="qeditor-meta-row"]',
    title: {
      vi: 'Bước 1: Chọn Dạng câu hỏi, Mức độ khó & Điểm gốc',
      en: 'Step 1: Choose Question Type, Difficulty & Base Points',
      zh: '第 1 步：选择题型、难度与基础分值',
    },
    description: {
      vi: '• <b>Dạng câu hỏi:</b> Mặc định là Trắc nghiệm 1 đáp án (A/B/C/D). Có thể đổi sang Nhiều đáp án, Đúng/Sai, Điền từ (<code>___</code>), Điền số động hoặc Tự luận.<br/>• <b>Mức độ:</b> Chọn Dễ / Trung bình / Khó để máy trộn đề cân bằng cho từng sinh viên.',
      en: '• <b>Question Type:</b> Defaults to Single Choice (A/B/C/D). You can switch to Multiple Choice, True/False, Fill-in-the-Blank (<code>___</code>), Dynamic Numeric, or Essay.<br/>• <b>Difficulty:</b> Choose Easy / Medium / Hard so exams draw balanced sets for each student.',
      zh: '• <b>题型：</b>默认为单选题（A/B/C/D），可切换为多选题、判断题、填空题（<code>___</code>）、动态计算题或简答题。<br/>• <b>难度：</b>选择简单 / 中等 / 困难，便于系统为每位学生均衡抽题组卷。',
    },
    side: 'bottom',
  }),
  createDynamicStep({
    selector: '[data-tour="qeditor-chapter-row"]',
    title: {
      vi: 'Bước 2: Chọn Chương / Chuyên đề cho câu hỏi',
      en: 'Step 2: Assign Chapter / Topic',
      zh: '第 2 步：为题目指定章节 / 专题',
    },
    description: {
      vi: 'Chọn Chương có sẵn (hoặc gõ tên Chương mới) để câu hỏi được xếp gọn đúng ngăn, giúp Tab 3 rút Ma trận đề chính xác.',
      en: 'Pick an existing chapter (or type a new chapter name) so items stay organized and Tab 3’s Exam Matrix draws accurately.',
      zh: '选择已有章节（或输入新章节名称）以便归类整理，确保标签页 3 按组卷矩阵精准抽题。',
    },
    side: 'bottom',
  }),
  createDynamicStep({
    selector: '[data-tour="qeditor-body"]',
    title: {
      vi: 'Bước 3: Nhập nội dung câu hỏi & đánh dấu đáp án đúng',
      en: 'Step 3: Enter Question Prompt & Mark the Correct Answer',
      zh: '第 3 步：输入题干内容并标记正确答案',
    },
    description: {
      vi: 'Gõ đề bài vào ô Nội dung câu hỏi, điền các phương án A, B, C, D bên dưới và <b>tích chọn đáp án đúng</b> (có thể chèn công thức toán hoặc ảnh minh họa nếu cần).',
      en: 'Type the question prompt, fill in options A, B, C, D below, and <b>check the correct answer</b> (you can also insert math formulas or illustrations if needed).',
      zh: '在题干框内输入题目内容，在下方填写 A、B、C、D 选项并<b>勾选正确答案</b>（如有需要可插入数学公式或配图）。',
    },
    side: 'top',
  }),
  createDynamicStep({
    selector: '[data-tour="qeditor-submit"]',
    title: {
      vi: 'Bước 4 (Hoàn tất): Bấm "Lưu câu hỏi"',
      en: 'Step 4 (Done): Click "Save Question"',
      zh: '第 4 步（完成）：点击“保存题目”',
    },
    description: {
      vi: 'Kiểm tra lại đáp án đúng một lượt rồi bấm nút xanh <b>Lưu câu hỏi</b> ở góc dưới này để lưu vào Ngân hàng.',
      en: 'Double-check the marked answer key, then click the blue <b>Save Question</b> button in the bottom corner to add it to your Question Bank.',
      zh: '再次核对正确答案后，点击右下角蓝色<b>保存题目</b>按钮存入题库。',
    },
    side: 'top',
    align: 'end',
  }),
];

export const PAPER_EXPORT_MODAL_STEPS: GuidedTourStep[] = [
  createDynamicStep({
    selector: '[data-tour="paper-modal-config"]',
    title: {
      vi: 'Bước 1: Chọn số lượng Mã đề & thông tin tiêu đề',
      en: 'Step 1: Choose Variant Count & Header Info',
      zh: '第 1 步：选择试卷套数与卷头信息',
    },
    description: {
      vi: 'Chọn số mã đề muốn trộn (ví dụ: 4 mã đề <code>101, 102, 103, 104</code>), điền tên Trường/Khoa, tên môn học và thời gian làm bài hiển thị trên đầu tờ đề giấy.',
      en: 'Choose how many shuffled variants to generate (e.g., 4 codes: <code>101, 102, 103, 104</code>), and enter the School/Department, course title, and exam duration for the printed header.',
      zh: '选择需要生成的乱序试卷套数（例如 4 套：<code>101, 102, 103, 104</code>），并填写印在纸质试卷顶部的学校/院系、课程名称和考试时长。',
    },
    side: 'bottom',
  }),
  createDynamicStep({
    selector: '[data-tour="paper-modal-export"]',
    title: {
      vi: 'Bước 2 (Hoàn tất): Xuất file Word (.docx) kèm Đáp án & Phiếu OMR',
      en: 'Step 2 (Done): Export Word (.docx) with Answer Key & OMR Sheet',
      zh: '第 2 步（完成）：导出含答案与 OMR 答题卡的 Word (.docx)',
    },
    description: {
      vi: 'Bấm nút Xuất để tải file <code>.docx</code> đã định dạng sẵn đẹp mắt, có đầy đủ các mã đề, bảng đáp án và phiếu tô trắc nghiệm OMR để thầy/cô in ra phát cho lớp.',
      en: 'Click Export to download a cleanly formatted <code>.docx</code> file containing all exam variants, answer keys, and printable OMR bubble sheets ready for class.',
      zh: '点击导出即可下载排版精美的 <code>.docx</code> 文件，内含全部 AB 卷、标准答案对照表及可供打印填涂的 OMR 答题卡。',
    },
    side: 'top',
    align: 'end',
  }),
];

export const CREATE_EXAM_MODAL_STEPS: GuidedTourStep[] = [
  createDynamicStep({
    selector: '[data-tour="create-exam-course"]',
    title: {
      vi: 'Bước 1: Kiểm tra đúng Học phần (Môn học)',
      en: 'Step 1: Confirm the Target Course (Subject)',
      zh: '第 1 步：确认所属课程',
    },
    description: {
      vi: 'Đề thi mới sẽ rút câu hỏi từ Ngân hàng của Học phần được chọn tại đây.',
      en: 'The new exam will draw questions from the Question Bank of the course selected here.',
      zh: '新试卷将从此处所选课程的题库中抽取题目。',
    },
    side: 'bottom',
  }),
  createDynamicStep({
    selector: '[data-tour="create-exam-title"]',
    title: {
      vi: 'Bước 2: Đặt tên cho Đề thi mới',
      en: 'Step 2: Name Your New Exam',
      zh: '第 2 步：为新试卷命名',
    },
    description: {
      vi: 'Đặt tên dễ phân biệt, ví dụ: <code>Kiểm tra Giữa kỳ — Kinh tế Vi mô</code> hoặc <code>Bài kiểm tra 15 phút Chương 1-2</code>.',
      en: 'Give it a clear name, e.g., <code>Midterm Exam — Microeconomics</code> or <code>15-Min Quiz Chapters 1–2</code>.',
      zh: '填写清晰易辨的名称，例如：<code>期中考试 — 微观经济学</code> 或 <code>第 1–2 章 15 分钟随堂测验</code>。',
    },
    side: 'bottom',
  }),
  createDynamicStep({
    selector: '[data-tour="create-exam-pin"]',
    title: {
      vi: 'Bước 3: Mã phòng thi (6 chữ số)',
      en: 'Step 3: Exam Room PIN (6 Digits)',
      zh: '第 3 步：考场 PIN 码（6 位数字）',
    },
    description: {
      vi: 'Hệ thống đã tạo sẵn 6 số ngẫu nhiên. Thầy/cô có thể giữ nguyên hoặc sửa thành 6 số dễ đọc cho lớp (VD: <code>202601</code>).',
      en: 'The system pre-fills 6 random digits. Keep them or change them to an easy-to-read 6-digit code for your class (e.g., <code>202601</code>).',
      zh: '系统已随机生成 6 位数字。您可以直接保留，或改为方便班级记忆的 6 位数字（例如：<code>202601</code>）。',
    },
    side: 'top',
  }),
  createDynamicStep({
    selector: '[data-tour="create-exam-submit"]',
    title: {
      vi: 'Bước 4 (Hoàn tất): Bấm "Tạo Đề thi"',
      en: 'Step 4 (Done): Click "Create Exam"',
      zh: '第 4 步（完成）：点击“创建试卷”',
    },
    description: {
      vi: 'Bấm nút này để khởi tạo đề thi. Ngay sau đó, thầy/cô chọn số câu từng Chương ở bảng Ma trận và bấm <b>Lưu cấu hình ca thi</b> là hoàn tất!',
      en: 'Click here to initialize the exam. Next, set question counts per Chapter in the Matrix table and click <b>Save Shift Settings</b> to finish!',
      zh: '点击此按钮创建试卷。随后在组卷矩阵中设置各章节抽题数量并点击<b>保存场次配置</b>即可完成！',
    },
    side: 'top',
    align: 'end',
  }),
];

export const ATTEND_CLASS_MODAL_STEPS: GuidedTourStep[] = [
  createDynamicStep({
    selector: '[data-tour="attend-class-excel"]',
    title: {
      vi: 'Bước 1 (Nhanh nhất): Tải file Excel danh sách lớp của trường',
      en: 'Step 1 (Fastest): Upload Your University Class Roster Excel',
      zh: '第 1 步（最快）：上传学校班级名单 Excel',
    },
    description: {
      vi: 'Bấm chọn file Excel điểm danh sẵn có từ cổng đào tạo — hệ thống tự đọc danh sách MSSV, Họ tên và tự điền sẵn tên môn/học kỳ cho thầy/cô.',
      en: 'Select the roster Excel downloaded from your academic portal — the system automatically parses Student IDs, Full Names, and pre-fills the course name and term.',
      zh: '选择从教务系统导出的考勤 Excel 名单——系统会自动识别学号、姓名列表，并自动填充课程名称与学期信息。',
    },
    side: 'bottom',
  }),
  createDynamicStep({
    selector: '[data-tour="attend-class-info"]',
    title: {
      vi: 'Bước 2: Kiểm tra Tên lớp, Mã lớp & Học kỳ',
      en: 'Step 2: Verify Class Name, Code & Semester',
      zh: '第 2 步：核对班级名称、班号与学期',
    },
    description: {
      vi: 'Kiểm tra hoặc nhập tay tên lớp (ví dụ: <i>Kinh tế Vi mô — Lớp Thứ 2</i>) và học kỳ đang dạy.',
      en: 'Review or type the class name (e.g., <i>Microeconomics — Monday Section</i>) and the active semester.',
      zh: '核对或手动输入班级名称（例如：<i>微观经济学 — 周一班</i>）及当前授课学期。',
    },
    side: 'bottom',
  }),
  createDynamicStep({
    selector: '[data-tour="attend-class-save"]',
    title: {
      vi: 'Bước 3 (Hoàn tất): Bấm "Lưu Lớp điểm danh"',
      en: 'Step 3 (Done): Click "Save Attendance Class"',
      zh: '第 3 步（完成）：点击“保存考勤班级”',
    },
    description: {
      vi: 'Lưu xong lớp này, các buổi học sau thầy/cô chỉ cần bấm <b>+ Tạo Buổi Điểm Danh</b> để chiếu QR, không cần nhập lại danh sách nữa!',
      en: 'Once saved, in future classes you only need to click <b>+ New Attendance Session</b> to project the QR code — no need to re-import the roster!',
      zh: '保存该班级后，以后每堂课只需点击<b>+ 创建签到场次</b>投影二维码即可，无需重复导入学生名单！',
    },
    side: 'top',
    align: 'end',
  }),
];

export const ATTEND_SESSION_MODAL_STEPS: GuidedTourStep[] = [
  createDynamicStep({
    selector: '[data-tour="attend-session-info"]',
    title: {
      vi: 'Bước 1: Đặt tên Buổi học & Ngày điểm danh',
      en: 'Step 1: Name the Class Session & Check Date',
      zh: '第 1 步：设置课次名称与签到日期',
    },
    description: {
      vi: 'Nhập tên buổi học (ví dụ: <i>Buổi 1</i>, <i>Buổi 5 — Chương 3</i>) và kiểm tra ngày hiện tại.',
      en: 'Enter the session label (e.g., <i>Session 1</i>, <i>Session 5 — Chapter 3</i>) and confirm today’s date.',
      zh: '输入课次名称（例如：<i>第 1 节</i>、<i>第 5 节 — 第 3 章</i>）并核对当前日期。',
    },
    side: 'bottom',
  }),
  createDynamicStep({
    selector: '[data-tour="attend-session-security"]',
    title: {
      vi: 'Bước 2: Bật chống quét hộ (Passcode 4 số & Định vị GPS)',
      en: 'Step 2: Enable Anti-Proxy Checks (4-Digit Passcode & GPS)',
      zh: '第 2 步：开启防代签保护（4 位口令与 GPS 定位）',
    },
    description: {
      vi: '• <b>Passcode 4 số:</b> Sinh viên phải ngồi trong lớp nhìn mã trên bảng mới điểm danh được.<br/>• <b>Khóa GPS:</b> Chặn sinh viên ở nhà nhờ bạn chụp mã QR gửi qua Zalo.',
      en: '• <b>4-Digit Passcode:</b> Students must be in the room to read the code off the screen.<br/>• <b>GPS Lock:</b> Prevents students at home from scanning a QR photo sent over chat.',
      zh: '• <b>4 位口令：</b>学生必须在教室内看到大屏口令才能完成签到。<br/>• <b>GPS 定位锁定：</b>防止未到课学生在家通过聊天软件转发的二维码截图代签。',
    },
    side: 'top',
  }),
  createDynamicStep({
    selector: '[data-tour="attend-session-submit"]',
    title: {
      vi: 'Bước 3 (Hoàn tất): Bấm "Mở Buổi & Chiếu QR Ngay"',
      en: 'Step 3 (Done): Click "Open Session & Project QR Now"',
      zh: '第 3 步（完成）：点击“开启场次并立即投影二维码”',
    },
    description: {
      vi: 'Bấm nút xanh này — hệ thống sẽ mở ngay màn hình phóng to <b>Mã QR tự đổi theo giây</b> lên máy chiếu để cả lớp quét điểm danh trong 1 phút!',
      en: 'Click this green button — a fullscreen <b>second-by-second rotating QR code</b> launches immediately so the whole class can check in within 1 minute!',
      zh: '点击此绿色按钮——系统会立即全屏显示<b>每秒动态刷新的二维码</b>供投影，全班 1 分钟内即可完成扫码签到！',
    },
    side: 'top',
    align: 'end',
  }),
];

export const PEER_CREATE_MODAL_STEPS: GuidedTourStep[] = [
  createDynamicStep({
    selector: '[data-tour="peer-create-info"]',
    title: {
      vi: 'Bước 1: Đặt tên Phiên thuyết trình & Chọn lớp liên kết',
      en: 'Step 1: Name the Presentation Session & Link a Class',
      zh: '第 1 步：设置汇报场次名称并关联班级',
    },
    description: {
      vi: 'Nhập tên buổi thuyết trình (VD: <i>Thuyết trình Giữa kỳ — Lớp Thứ 3</i>). Nếu liên kết với Lớp điểm danh, hệ thống sẽ tự lấy sẵn danh sách sinh viên.',
      en: 'Enter the session title (e.g., <i>Midterm Presentations — Tuesday Class</i>). Linking an attendance class automatically loads your student roster.',
      zh: '输入汇报场次名称（例如：<i>期中小组汇报 — 周二班</i>）。若关联考勤班级，系统会自动带入本班学生名单。',
    },
    side: 'bottom',
  }),
  createDynamicStep({
    selector: '[data-tour="peer-create-submit"]',
    title: {
      vi: 'Bước 2 (Hoàn tất): Bấm Tạo phiên',
      en: 'Step 2 (Done): Click Create Session',
      zh: '第 2 步（完成）：点击创建场次',
    },
    description: {
      vi: 'Tạo xong, hệ thống cấp ngay <b>Mã PIN &amp; QR</b> để cả lớp quét điện thoại vào chấm điểm chéo tại cổng <code>/peer</code>.',
      en: 'Once created, the system generates a <b>PIN &amp; QR code</b> so students can scan on their phones and submit peer evaluations at <code>/peer</code>.',
      zh: '创建成功后，系统会立即生成 <b>PIN 码与二维码</b>，全班学生手机扫码即可进入 <code>/peer</code> 入口参与互评打分。',
    },
    side: 'top',
    align: 'end',
  }),
];

export const LMS_CLASS_MODAL_STEPS: GuidedTourStep[] = [
  createDynamicStep({
    selector: '[data-tour="lms-class-title"]',
    title: {
      vi: 'Bước 1: Đặt tên lớp ôn tập & Học kỳ',
      en: 'Step 1: Set Class Title & Semester',
      zh: '第 1 步：设置复习班名称与学期',
    },
    description: {
      vi: 'Nhập tên dễ nhận biết cho sinh viên (ví dụ: Ôn tập Giữa kỳ Kinh tế Vi mô). Hệ thống sẽ tự cấp Mã lớp 6 ký tự và Mã QR riêng.',
      en: 'Enter a clear title for students (for example: Microeconomics Midterm Review). The system automatically generates a unique 6-character Join Code and QR code.',
      zh: '输入便于学生识别的班级名称（如：微观经济学期中复习班），系统会自动生成 6 位专属加入码和二维码。',
    },
    side: 'bottom',
  }),
  createDynamicStep({
    selector: '[data-tour="lms-class-access"]',
    title: {
      vi: 'Bước 2: Chọn chế độ tham gia & Màu bìa',
      en: 'Step 2: Choose Enrollment Mode & Cover Theme',
      zh: '第 2 步：选择加入方式与封面主题',
    },
    description: {
      vi: 'Chọn <b>Vào ngay bằng Mã lớp</b> để cả lớp tự tham gia nhanh nhất, hoặc <b>Chờ giảng viên duyệt</b> nếu cần kiểm soát chặt sĩ số.',
      en: 'Choose <b>Open Join Code</b> for instant student entry, or <b>Instructor Approval</b> when you want to verify every learner first.',
      zh: '选择<b>凭码直接加入</b>可让学生快速进入，或选择<b>需教师审核</b>以严格控制名单。',
    },
    side: 'top',
  }),
  createDynamicStep({
    selector: '[data-tour="lms-class-submit"]',
    title: {
      vi: 'Bước 3: Lưu & Mở lớp LMS',
      en: 'Step 3: Save & Open LMS Class',
      zh: '第 3 步：保存并打开 LMS 班级',
    },
    description: {
      vi: 'Sau khi lưu, thầy/cô có thể chiếu ngay Mã QR cho lớp quét và bắt đầu tải tài liệu, thêm bài Quiz ôn tập.',
      en: 'Once saved, you can project the QR code immediately and start uploading documents or adding practice quizzes.',
      zh: '保存后即可投影二维码供全班扫码加入，并开始上传资料或添加练习测验。',
    },
    side: 'top',
    align: 'end',
  }),
];

export const LMS_ITEM_MODAL_STEPS: GuidedTourStep[] = [
  createDynamicStep({
    selector: '[data-tour="lms-item-type"]',
    title: {
      vi: 'Bước 1: Chọn loại tài liệu / hoạt động ôn tập',
      en: 'Step 1: Choose Learning Item Type',
      zh: '第 1 步：选择学习资料或练习类型',
    },
    description: {
      vi: 'Hỗ trợ 6 loại chuẩn quốc tế: <b>Tài liệu (chỉ đính kèm link Drive/OneDrive/PDF)</b>, <b>Video bài giảng</b>, <b>Bài học có thể nhúng YouTube &amp; công thức Toán</b>, <b>Quiz ôn tập (rút từ Tab 2)</b>, <b>Flashcards lật thẻ</b> và <b>Liên kết Phòng thi</b>.',
      en: 'Supports 6 types: <b>Document (link-only: Drive/OneDrive/PDF)</b>, <b>Video Lecture</b>, <b>Lesson with optional YouTube embed &amp; Math</b>, <b>Practice Quiz (from Tab 2)</b>, <b>Flashcards</b>, and <b>Exam Room Link</b>.',
      zh: '支持 6 种类型：<b>文档资料（仅链接）</b>、<b>视频课程</b>、<b>可嵌入 YouTube 视频的公式讲义</b>、<b>练习测验（从题库导入）</b>、<b>记忆闪卡</b>及<b>考场直达链接</b>。',
    },
    side: 'bottom',
  }),
  createDynamicStep({
    selector: '[data-tour="lms-item-rich-toolbar"]',
    title: {
      vi: 'Định dạng bài giảng & Chèn link đọc thêm',
      en: 'Format Lesson & Insert Reading Links',
      zh: '排版讲义与插入扩展阅读链接',
    },
    description: {
      vi: 'Dùng thanh công cụ nhanh để <b>in đậm</b>, <i>in nghiêng</i>, tạo <b>hộp trích dẫn / hộp ví dụ</b>, gắn <b>link đọc thêm</b> và chèn công thức <b>LaTeX</b>. Khung xem trước bên dưới sẽ hiển thị đúng như sinh viên nhìn thấy.<div class="vne-tour-tip">💡 Mẹo: Luôn kiểm tra link đọc thêm mở được trước khi lưu để sinh viên không gặp trang lỗi.</div>',
      en: 'Use the quick toolbar to add <b>bold</b>, <i>italic</i>, <b>quotes / example callout boxes</b>, <b>reading links</b>, and <b>LaTeX</b> formulas with instant live preview.',
      zh: '使用快捷工具栏添加<b>粗体</b>、<i>斜体</i>、<b>引用/示例框</b>、<b>扩展阅读链接</b>和 <b>LaTeX</b> 公式，并可在下方实时预览学生端效果。',
    },
    side: 'top',
  }),
  createDynamicStep({
    selector: '[data-tour="lms-item-submit"]',
    title: {
      vi: 'Bước 2: Lưu vào Chương học',
      en: 'Step 2: Save to Module',
      zh: '第 2 步：保存到章节模块',
    },
    description: {
      vi: 'Bấm lưu để nội dung xuất hiện ngay trên cổng học tập <b>/lms</b> của sinh viên.',
      en: 'Click save to publish this item directly to the student <b>/lms</b> learning portal.',
      zh: '点击保存后，内容将立即显示在学生端 <b>/lms</b> 学习门户中。',
    },
    side: 'top',
    align: 'end',
  }),
];

export const DISCUSSION_CREATE_MODAL_STEPS: GuidedTourStep[] = [
  createDynamicStep({
    selector: '[data-tour="discussion-create-title"]',
    title: {
      vi: 'Bước 1: Đặt Tiêu đề & Đề bài thảo luận',
      en: 'Step 1: Set Discussion Title & Prompt',
      zh: '第 1 步：填写讨论标题与议题',
    },
    description: {
      vi: 'Nhập chủ đề thảo luận để sinh viên nhìn thấy ngay trên đầu bảng khi vào bằng Mã PIN.',
      en: 'Enter the discussion topic so students see the prompt at the top of the board as soon as they join with the PIN.',
      zh: '输入讨论主题，学生凭 PIN 码加入后会在讨论板顶部第一时间看到议题说明。',
    },
    side: 'bottom',
  }),
  createDynamicStep({
    selector: '[data-tour="discussion-create-layout"]',
    title: {
      vi: 'Bước 2: Chọn Kiểu bố cục & Chế độ lớp học',
      en: 'Step 2: Choose Layout Style & Classroom Settings',
      zh: '第 2 步：选择布局样式与课堂模式',
    },
    description: {
      vi: 'Chọn Chia Cột Nhóm, Tường Gạch, Dòng Tin hoặc Sơ đồ 2D; có thể bật chế độ <b>Ẩn danh sinh viên trên máy chiếu</b> để các em mạnh dạn nêu ý kiến.',
      en: 'Pick Group Shelf, Brick Wall, Timeline Stream, or 2D Canvas; you can also toggle <b>Hide Student Names on Projector</b> to encourage candid participation.',
      zh: '可选择分组专栏、砖墙视图、时间流或二维画布；也可开启<b>投影大屏匿名展示</b>，鼓励学生大胆发表观点。',
    },
    side: 'top',
  }),
  createDynamicStep({
    selector: '[data-tour="discussion-create-submit"]',
    title: {
      vi: 'Bước 3 (Hoàn tất): Bấm Tạo & Mở Bảng Thảo Luận',
      en: 'Step 3 (Done): Click Create & Open Discussion Board',
      zh: '第 3 步（完成）：点击创建并打开讨论板',
    },
    description: {
      vi: 'Bấm nút này để tạo bảng và nhận ngay <b>Mã PIN 6 số + Mã QR</b> chiếu lên bảng cho cả lớp tham gia!',
      en: 'Click here to create the board and immediately get a <b>6-digit PIN + QR code</b> to project for your whole class!',
      zh: '点击此按钮即可生成讨论板，并立即获得可投影给全班扫码参与的 <b>6 位 PIN 码 + 二维码</b>！',
    },
    side: 'top',
    align: 'end',
  }),
];
