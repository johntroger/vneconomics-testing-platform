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
} as const;

export const AI_AUTHORING_MODAL_STEPS: GuidedTourStep[] = [
  {
    selector: '[data-tour="ai-modal-apikey"]',
    title: 'Bước 1 (Làm 1 lần): Dán Gemini API Key cá nhân',
    description:
      'Thầy/cô lấy mã khóa miễn phí từ <b>aistudio.google.com</b> rồi dán vào ô này. Khóa chỉ lưu riêng trên máy tính của thầy/cô nên rất an toàn.',
    side: 'bottom',
  },
  {
    selector: '[data-tour="ai-modal-tabs"]',
    title: 'Bước 2: Chọn chế độ AI cần dùng',
    description:
      '• <b>1. Sinh câu hỏi từ Giáo trình / Slide:</b> Tạo hàng loạt câu Trắc nghiệm / Đúng-Sai / Điền khuyết.<br/>• <b>2. Tự sinh Rubric Tự luận:</b> Tạo nhanh bảng tiêu chí chấm ý chính cho câu Tự luận ngắn.',
    side: 'bottom',
  },
  {
    selector: '[data-tour="ai-modal-config"]',
    title: 'Bước 3: Chọn Chương, Số câu và Loại câu hỏi',
    description:
      'Nhập tên Chương muốn lưu câu hỏi vào, chọn số lượng câu cần AI tạo (3, 5, 8 hoặc 10 câu) và chọn dạng câu (Trắc nghiệm 4 chọn 1, Đúng/Sai, Điền khuyết hoặc Hỗn hợp).',
    side: 'bottom',
  },
  {
    selector: '[data-tour="ai-modal-source"]',
    title: 'Bước 4: Dán đoạn Giáo trình / Đề cương / Slide vào đây',
    description:
      'Copy một đoạn bài giảng hoặc ghi rõ chủ đề (ví dụ: <i>"Quy luật cung cầu và điểm cân bằng thị trường"</i>) dán vào khung lớn này để AI bám sát nội dung thầy/cô dạy.',
    side: 'top',
  },
  {
    selector: '[data-tour="ai-modal-generate"]',
    title: 'Bước 5: Bấm "Sinh câu hỏi" → Xem trước → Bấm Lưu vào Ngân hàng',
    description:
      'Bấm nút tím này rồi đợi khoảng 5–10 giây. Các câu hỏi AI tạo sẽ hiện ngay bên dưới để thầy/cô rà soát trước khi bấm nút <b>Lưu vào Ngân hàng</b>!',
    side: 'top',
  },
];

export const EXCEL_BANK_MODAL_STEPS: GuidedTourStep[] = [
  {
    selector: '[data-tour="excel-modal-template"]',
    title: 'Bước 1: Tải File Excel Mẫu chuẩn về máy',
    description:
      'Nếu đề chỉ có Trắc nghiệm 4 đáp án (A, B, C, D), thầy/cô không cần tích gì thêm — chỉ cần bấm nút xanh <b>Tải Mẫu 4 Đáp Án</b> để nhận file Excel 10 cột cực gọn, điền câu hỏi vào đó rồi lưu lại.',
    side: 'bottom',
  },
  {
    selector: '[data-tour="excel-modal-source-tabs"]',
    title: 'Bước 2: Chọn 1 trong 3 cách đưa câu hỏi vào web',
    description:
      '• <b>Chọn Tệp .xlsx / .csv:</b> Tải file Excel đã điền từ máy tính.<br/>• <b>Dán Từ Excel (Ctrl+V):</b> Bôi đen copy trực tiếp trong Excel rồi dán thẳng vào web, khỏi cần lưu file.<br/>• <b>Nhập Word (.docx / Văn bản):</b> Dán đề thi Word sẵn có để hệ thống tự tách câu hỏi &amp; đáp án.',
    side: 'bottom',
  },
  {
    selector: '[data-tour="excel-modal-dropzone"]',
    title: 'Bước 3: Kéo thả file hoặc dán nội dung vào khung này',
    description:
      'Bấm chọn file Excel (hoặc dán nội dung nếu đang ở thẻ Dán / Word). Hệ thống sẽ tự kiểm tra lỗi từng dòng và hiển thị bảng xem trước ngay bên dưới.',
    side: 'top',
  },
  {
    selector: '[data-tour="excel-modal-confirm"]',
    title: 'Bước 4 (Hoàn tất): Bấm nút "Nạp ... câu hỏi hợp lệ vào Kho"',
    description:
      'Sau khi thấy số câu hợp lệ hiện lên, thầy/cô bấm nút màu xanh ở góc dưới cùng bên phải này để lưu toàn bộ câu hỏi vào Ngân hàng.<div class="vne-tour-tip"><b>An toàn:</b> Các dòng bị thiếu thông tin sẽ tự động bỏ qua và báo đỏ rõ ràng, không làm hỏng dữ liệu cũ.</div>',
    side: 'top',
    align: 'end',
  },
];

export const QUESTION_EDITOR_MODAL_STEPS: GuidedTourStep[] = [
  {
    selector: '[data-tour="qeditor-meta-row"]',
    title: 'Bước 1: Chọn Dạng câu hỏi, Mức độ khó & Điểm gốc',
    description:
      '• <b>Dạng câu hỏi:</b> Mặc định là Trắc nghiệm 1 đáp án (A/B/C/D). Có thể đổi sang Nhiều đáp án, Đúng/Sai, Điền từ (<code>___</code>), Điền số động hoặc Tự luận.<br/>• <b>Mức độ:</b> Chọn Dễ / Trung bình / Khó để máy trộn đề cân bằng cho từng sinh viên.',
    side: 'bottom',
  },
  {
    selector: '[data-tour="qeditor-chapter-row"]',
    title: 'Bước 2: Chọn Chương / Chuyên đề cho câu hỏi',
    description:
      'Chọn Chương có sẵn (hoặc gõ tên Chương mới) để câu hỏi được xếp gọn đúng ngăn, giúp Tab 3 rút Ma trận đề chính xác.',
    side: 'bottom',
  },
  {
    selector: '[data-tour="qeditor-body"]',
    title: 'Bước 3: Nhập nội dung câu hỏi & đánh dấu đáp án đúng',
    description:
      'Gõ đề bài vào ô Nội dung câu hỏi, điền các phương án A, B, C, D bên dưới và <b>tích chọn đáp án đúng</b> (có thể chèn công thức toán hoặc ảnh minh họa nếu cần).',
    side: 'top',
  },
  {
    selector: '[data-tour="qeditor-submit"]',
    title: 'Bước 4 (Hoàn tất): Bấm "Lưu câu hỏi"',
    description:
      'Kiểm tra lại đáp án đúng một lượt rồi bấm nút xanh <b>Lưu câu hỏi</b> ở góc dưới này để lưu vào Ngân hàng.',
    side: 'top',
    align: 'end',
  },
];

export const PAPER_EXPORT_MODAL_STEPS: GuidedTourStep[] = [
  {
    selector: '[data-tour="paper-modal-config"]',
    title: 'Bước 1: Chọn số lượng Mã đề & thông tin tiêu đề',
    description:
      'Chọn số mã đề muốn trộn (ví dụ: 4 mã đề <code>101, 102, 103, 104</code>), điền tên Trường/Khoa, tên môn học và thời gian làm bài hiển thị trên đầu tờ đề giấy.',
    side: 'bottom',
  },
  {
    selector: '[data-tour="paper-modal-export"]',
    title: 'Bước 2 (Hoàn tất): Xuất file Word (.docx) kèm Đáp án & Phiếu OMR',
    description:
      'Bấm nút Xuất để tải file <code>.docx</code> đã định dạng sẵn đẹp mắt, có đầy đủ các mã đề, bảng đáp án và phiếu tô trắc nghiệm OMR để thầy/cô in ra phát cho lớp.',
    side: 'top',
    align: 'end',
  },
];

export const CREATE_EXAM_MODAL_STEPS: GuidedTourStep[] = [
  {
    selector: '[data-tour="create-exam-course"]',
    title: 'Bước 1: Kiểm tra đúng Học phần (Môn học)',
    description:
      'Đề thi mới sẽ rút câu hỏi từ Ngân hàng của Học phần được chọn tại đây.',
    side: 'bottom',
  },
  {
    selector: '[data-tour="create-exam-title"]',
    title: 'Bước 2: Đặt tên cho Đề thi mới',
    description:
      'Đặt tên dễ phân biệt, ví dụ: <code>Kiểm tra Giữa kỳ — Kinh tế Vi mô</code> hoặc <code>Bài kiểm tra 15 phút Chương 1-2</code>.',
    side: 'bottom',
  },
  {
    selector: '[data-tour="create-exam-pin"]',
    title: 'Bước 3: Mã phòng thi (6 chữ số)',
    description:
      'Hệ thống đã tạo sẵn 6 số ngẫu nhiên. Thầy/cô có thể giữ nguyên hoặc sửa thành 6 số dễ đọc cho lớp (VD: <code>202601</code>).',
    side: 'top',
  },
  {
    selector: '[data-tour="create-exam-submit"]',
    title: 'Bước 4 (Hoàn tất): Bấm "Tạo Đề thi"',
    description:
      'Bấm nút này để khởi tạo đề thi. Ngay sau đó, thầy/cô chọn số câu từng Chương ở bảng Ma trận và bấm <b>Lưu cấu hình ca thi</b> là hoàn tất!',
    side: 'top',
    align: 'end',
  },
];

export const ATTEND_CLASS_MODAL_STEPS: GuidedTourStep[] = [
  {
    selector: '[data-tour="attend-class-excel"]',
    title: 'Bước 1 (Nhanh nhất): Tải file Excel danh sách lớp của trường',
    description:
      'Bấm chọn file Excel điểm danh sẵn có từ cổng đào tạo — hệ thống tự đọc danh sách MSSV, Họ tên và tự điền sẵn tên môn/học kỳ cho thầy/cô.',
    side: 'bottom',
  },
  {
    selector: '[data-tour="attend-class-info"]',
    title: 'Bước 2: Kiểm tra Tên lớp, Mã lớp & Học kỳ',
    description:
      'Kiểm tra hoặc nhập tay tên lớp (ví dụ: <i>Kinh tế Vi mô — Lớp Thứ 2</i>) và học kỳ đang dạy.',
    side: 'bottom',
  },
  {
    selector: '[data-tour="attend-class-save"]',
    title: 'Bước 3 (Hoàn tất): Bấm "Lưu Lớp điểm danh"',
    description:
      'Lưu xong lớp này, các buổi học sau thầy/cô chỉ cần bấm <b>+ Tạo Buổi Điểm Danh</b> để chiếu QR, không cần nhập lại danh sách nữa!',
    side: 'top',
    align: 'end',
  },
];

export const ATTEND_SESSION_MODAL_STEPS: GuidedTourStep[] = [
  {
    selector: '[data-tour="attend-session-info"]',
    title: 'Bước 1: Đặt tên Buổi học & Ngày điểm danh',
    description:
      'Nhập tên buổi học (ví dụ: <i>Buổi 1</i>, <i>Buổi 5 — Chương 3</i>) và kiểm tra ngày hiện tại.',
    side: 'bottom',
  },
  {
    selector: '[data-tour="attend-session-security"]',
    title: 'Bước 2: Bật chống quét hộ (Passcode 4 số & Định vị GPS)',
    description:
      '• <b>Passcode 4 số:</b> Sinh viên phải ngồi trong lớp nhìn mã trên bảng mới điểm danh được.<br/>• <b>Khóa GPS:</b> Chặn sinh viên ở nhà nhờ bạn chụp mã QR gửi qua Zalo.',
    side: 'top',
  },
  {
    selector: '[data-tour="attend-session-submit"]',
    title: 'Bước 3 (Hoàn tất): Bấm "Mở Buổi & Chiếu QR Ngay"',
    description:
      'Bấm nút xanh này — hệ thống sẽ mở ngay màn hình phóng to <b>Mã QR tự đổi theo giây</b> lên máy chiếu để cả lớp quét điểm danh trong 1 phút!',
    side: 'top',
    align: 'end',
  },
];

export const PEER_CREATE_MODAL_STEPS: GuidedTourStep[] = [
  {
    selector: '[data-tour="peer-create-info"]',
    title: 'Bước 1: Đặt tên Phiên thuyết trình & Chọn lớp liên kết',
    description:
      'Nhập tên buổi thuyết trình (VD: <i>Thuyết trình Giữa kỳ — Lớp Thứ 3</i>). Nếu liên kết với Lớp điểm danh, hệ thống sẽ tự lấy sẵn danh sách sinh viên.',
    side: 'bottom',
  },
  {
    selector: '[data-tour="peer-create-submit"]',
    title: 'Bước 2 (Hoàn tất): Bấm Tạo phiên',
    description:
      'Tạo xong, hệ thống cấp ngay <b>Mã PIN &amp; QR</b> để cả lớp quét điện thoại vào chấm điểm chéo tại cổng <code>/peer</code>.',
    side: 'top',
    align: 'end',
  },
];

export const DISCUSSION_CREATE_MODAL_STEPS: GuidedTourStep[] = [
  {
    selector: '[data-tour="discussion-create-title"]',
    title: 'Bước 1: Đặt Tiêu đề & Đề bài thảo luận',
    description:
      'Nhập chủ đề thảo luận để sinh viên nhìn thấy ngay trên đầu bảng khi vào bằng Mã PIN.',
    side: 'bottom',
  },
  {
    selector: '[data-tour="discussion-create-layout"]',
    title: 'Bước 2: Chọn Kiểu bố cục & Chế độ lớp học',
    description:
      'Chọn Chia Cột Nhóm, Tường Gạch, Dòng Tin hoặc Sơ đồ 2D; có thể bật chế độ <b>Ẩn danh sinh viên trên máy chiếu</b> để các em mạnh dạn nêu ý kiến.',
    side: 'top',
  },
  {
    selector: '[data-tour="discussion-create-submit"]',
    title: 'Bước 3 (Hoàn tất): Bấm Tạo & Mở Bảng Thảo Luận',
    description:
      'Bấm nút này để tạo bảng và nhận ngay <b>Mã PIN 6 số + Mã QR</b> chiếu lên bảng cho cả lớp tham gia!',
    side: 'top',
    align: 'end',
  },
];
