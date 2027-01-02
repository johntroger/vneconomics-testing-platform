import { tx } from '../i18n/i18nService.ts';

export type AdminTabId =
  | 'COURSES'
  | 'BANK'
  | 'EXAMS'
  | 'LIVE'
  | 'ANALYTICS_ESSAY'
  | 'EMAILS'
  | 'LIVE_GAME'
  | 'ATTENDANCE'
  | 'GRADEBOOK'
  | 'PEER_REVIEW'
  | 'GROUP_DISCUSSION'
  | 'LMS'
  | 'ACADEMY_PRO';

export interface AdminTabGuideSpec {
  id: AdminTabId;
  stepNumber: number;
  guideAnchor: string;
  baseLabel: string;
  title: string;
  frequency: string;
  summary: string;
  actions: string[];
  exampleTitle: string;
  exampleLines: string[];
  tip?: string;
  warning?: string;
}

export interface GuideReleaseNote {
  date: string;
  title: string;
  highlights: string[];
}

export const GUIDE_VERSION = '2026.12.27';

export const GUIDE_RELEASE_NOTES: GuideReleaseNote[] = [
  {
    date: '27/12/2026',
    title: 'Hệ sinh thái 3 ngôn ngữ (Việt – Anh – Trung), Thư viện 25 Khóa học Mở & Hồ sơ Giảng viên',
    highlights: [
      'Toàn bộ giao diện Cổng Giảng viên (/admin), Cẩm nang (/huong-dan) và Cổng học tập (/lms) hỗ trợ chuyển đổi 3 ngôn ngữ Việt – Anh – Trung mượt mà ở góc trên màn hình.',
      'Thư viện Khóa học Mở miễn phí tại /lms đã đạt 25 môn Kinh tế – Kinh doanh – Công nghệ chuẩn 3 ngôn ngữ, có bộ lọc danh mục, tìm kiếm không dấu, đánh giá sao và hiển thị số tín chỉ.',
      'Ra mắt trang Hồ sơ Giảng viên công khai (/gv/<username>) và Hồ sơ Sinh viên (/sv/<username>): giảng viên có thể chia sẻ 1 đường dẫn duy nhất hiển thị toàn bộ các lớp LMS đang giảng dạy.',
      'Nâng cấp Hướng dẫn tương tác (Spotlight Tour) trên cả 12 Tab và 9 cửa sổ popup: bấm nút "Tour" bất cứ lúc nào để xem chỉ dẫn trực tiếp từng ô ngay trên màn hình.',
    ],
  },
  {
    date: '24/12/2026',
    title: 'VNE Points, chứng chỉ và huy hiệu NFT trong LMS',
    highlights: [
      'Sinh viên tích VNE Points tại /lms: hoàn thành bài học +10, điểm danh mỗi ngày +20, nhận chứng chỉ khóa học +120, với bốn hạng thành viên.',
      'Mục "Chứng chỉ NFT" trong mỗi lớp LMS: thầy/cô duyệt sinh viên đủ điều kiện, cấp chứng chỉ và huy hiệu, rồi gửi bản NFT vào ví sinh viên trên mạng thử nghiệm (miễn phí).',
      'Trang công khai /verify/<mã> để nhà tuyển dụng hoặc bất kỳ ai kiểm tra chứng chỉ, có mã QR in sẵn trên chứng chỉ đã cấp.',
    ],
  },
  {
    date: '21/12/2026',
    title: 'Ra mắt mục 12. LMS & Cổng Ôn tập Sinh viên (/lms)',
    highlights: [
      'Bổ sung Tab 12 (LMS) trong Cổng Giảng viên: tạo lớp ôn tập bằng Mã lớp 6 ký tự + Mã QR chiếu máy chiếu, chia Chương/Module kiểu Canvas, đính kèm link tài liệu (Google Drive/OneDrive/PDF — không tải tệp trực tiếp lên máy chủ), bài học có thể nhúng video YouTube và công thức Toán KaTeX.',
      'Tích hợp Quiz luyện tập chấm điểm ngay & Flashcards lật thẻ tự động rút 1-chạm từ Ngân hàng câu hỏi Tab 2, kèm liên kết trực tiếp sang Phòng thi Tab 3.',
      'Mở cổng học tập độc lập /lms có ĐĂNG NHẬP RIÊNG cho sinh viên (Email/Mật khẩu, Google Sign-In hoặc Học thử Demo), tự lưu tiến độ, Sổ câu làm sai cá nhân và Hỏi đáp bài học trực tiếp với giảng viên.',
      'Thống kê tiến độ từng sinh viên, duyệt danh sách tham gia và xuất báo cáo Excel (.xlsx) 1-chạm.',
    ],
  },
  {
    date: '03/12/2026',
    title: 'Ra mắt Tab 11 Thảo luận nhóm kiểu Padlet & nâng cấp bộ công cụ giảng dạy',
    highlights: [
      'Ra mắt Tab 11 (Thảo luận nhóm kiểu Padlet) và cổng độc lập /thao-luan-nhom: hỗ trợ 4 bố cục (Chia Cột Nhóm, Tường Gạch, Dòng Tin, Canvas 2D nối mũi tên), vẽ tay Sketch, nén ảnh WebP, duyệt bài, ẩn danh sinh viên trên máy chiếu và đẩy điểm thưởng thẳng sang Sổ Điểm Lớp.',
      'Tab 2 tích hợp Trợ lý AI sinh câu hỏi tự động từ chủ đề/giáo trình; Tab 3 bổ sung Xuất Đề Giấy đa mã (.docx) kèm phiếu tô OMR và Chấm Phiếu OMR trực tiếp bằng Camera.',
      'Tab 7 (Live Game) trở thành Trung tâm Tương tác 4 trong 1: Kahoot Live Arena (/kahoot), Gọi tên & Chia nhóm + Game Việt (/minigame), Quick Poll Studio (/poll, /vote) và Sổ Điểm Lớp cố định.',
    ],
  },
];

export const ADMIN_TAB_REGISTRY: AdminTabGuideSpec[] = [
  {
    id: 'COURSES',
    stepNumber: 1,
    guideAnchor: 'buoc-1',
    baseLabel: '1. Học phần',
    title: 'Tạo tên Học phần (Môn học)',
    frequency: 'Làm 1 lần đầu học kỳ',
    summary:
      'Mỗi môn học chỉ cần tạo một lần. Ngân hàng câu hỏi và đề thi của môn đó sẽ được gom gọn vào đây để thầy/cô dùng lại cho nhiều học kỳ sau.',
    actions: [
      'Bấm vào thẻ "1. Học phần" ở hàng menu trên cùng.',
      'Bấm nút "+ Thêm Học phần mới".',
      'Nhập Mã học phần (ngắn gọn, viết hoa) và Tên học phần đầy đủ.',
      'Bấm "Lưu / Tạo học phần". Tên môn học sẽ hiện sẵn ở ô chọn Học phần phía trên màn hình.',
    ],
    exampleTitle: 'Ví dụ minh họa — Môn Kinh tế Vi mô',
    exampleLines: [
      '• Mã học phần: ECO101',
      '• Tên học phần: Kinh tế Vi mô',
      '→ Sau khi lưu, ô chọn góc trên sẽ hiện: "ECO101 — Kinh tế Vi mô".',
    ],
  },
  {
    id: 'BANK',
    stepNumber: 2,
    guideAnchor: 'buoc-2',
    baseLabel: '2. Ngân hàng câu hỏi',
    title: 'Nhập câu hỏi bằng Excel (hoặc dán bảng / gõ trực tiếp)',
    frequency: 'Làm 1 lần, tái sử dụng nhiều kỳ',
    summary:
      'Hỗ trợ 6 dạng câu hỏi: Trắc nghiệm 1 đáp án, Nhiều đáp án, Đúng/Sai, Điền khuyết (___), Tính toán số biến động ({a}) và Tự luận ngắn. Thầy/cô có thể dùng Trợ lý AI tạo câu hỏi nhanh, tải Excel mẫu để nhập hàng loạt hoặc dán trực tiếp từ Excel.',
    actions: [
      'Bấm vào thẻ "2. Ngân hàng câu hỏi" (kiểm tra phía trên đang chọn đúng môn học của mình).',
      'Bấm nút "Trợ lý AI" để nhập chủ đề/giáo trình cho AI tự sinh câu hỏi theo mức độ Dễ–TB–Khó, hoặc bấm "Import Excel" để nạp hàng loạt.',
      'Nếu nhập bằng Excel: tải file Excel mẫu (.xlsx), điền câu hỏi rồi tải lên (hoặc copy-paste trực tiếp từ Excel/Google Sheets).',
      'Kiểm tra danh sách câu hỏi vừa nạp theo từng Chương trước khi chuyển sang Tab 3 tạo đề.',
    ],
    exampleTitle: 'Ví dụ minh họa — Bảng nhập 3 câu hỏi mẫu trong Excel',
    exampleLines: [
      '• Dòng 1: Chương 1: Tổng quan | SINGLE_CHOICE | Quy luật khan hiếm là gì? | A: Nguồn lực có hạn | ... | Đáp án: A',
      '• Dòng 2: Chương 2: Cung - Cầu | SINGLE_CHOICE | Khi giá tăng, lượng cầu sẽ: | A: Giảm xuống | ... | Đáp án: A',
      '• Dòng 3 (Điền khuyết): Chương 2: Cung - Cầu | FILL_IN_BLANK | Điểm cân bằng là nơi cung ___ cầu. | Đáp án: bằng',
    ],
    tip: 'Với câu điền vào chỗ trống (FILL_IN_BLANK), thầy/cô chỉ cần gõ 3 dấu gạch dưới trở lên (___) tại vị trí muốn sinh viên tự gõ đáp án.',
  },
  {
    id: 'EXAMS',
    stepNumber: 3,
    guideAnchor: 'buoc-3',
    baseLabel: '3. Tạo Đề thi',
    title: 'Chọn Ma trận Chương, Thời gian & Bảo mật',
    frequency: 'Làm 1 lần cho mỗi bài kiểm tra',
    summary:
      'Hệ thống tự động bốc ngẫu nhiên câu hỏi từ Ngân hàng theo số lượng thầy/cô quy định cho từng Chương, giúp mỗi sinh viên có một mã đề riêng. Hỗ trợ "Nhân bản đề", "Xuất Đề Giấy (.docx)" đa mã kèm phiếu tô OMR và "Chấm Phiếu OMR (Camera)".',
    actions: [
      'Bấm vào thẻ "3. Tạo Đề thi" → bấm "Tạo Đề thi mới" (hoặc dùng "Xuất Đề Giấy (.docx)" nếu tổ chức thi trên giấy và chấm lại bằng "Chấm Phiếu OMR (Camera)").',
      'Đặt tên đề thi (ví dụ: Kiểm tra Giữa kỳ — Kinh tế Vi mô). Hệ thống tự cấp Mã PIN 6 số (thầy/cô có thể sửa lại cho dễ nhớ).',
      'Ở bảng Ma trận Chương, nhập số lượng câu cần lấy từ mỗi chương (có thể chia chi tiết số câu Dễ / Trung bình / Khó nếu muốn).',
      'Chọn nhanh 1 trong 3 gói mẫu 1-chạm ("Kiểm tra chuẩn", "Thi nghiêm ngặt", hoặc "Ôn tập / Luyện tập"), chỉnh Thời lượng & Trạng thái ĐANG MỞ. Nếu cần hẹn giờ mở/đóng tự động hoặc khóa vào thi muộn mới bấm mở "Tùy chỉnh bảo mật & trộn đề nâng cao".',
      'BẮT BUỘC: Kiểm tra dòng trạng thái đồng bộ ở cuối khung hoặc bấm nút "Lưu cấu hình ca thi" để xác nhận lưu lên máy chủ.',
    ],
    exampleTitle: 'Ví dụ minh họa — Đề kiểm tra 15 phút gồm 10 câu',
    exampleLines: [
      '• Chương 1: Tổng quan → lấy 5 câu',
      '• Chương 2: Cung - Cầu → lấy 5 câu',
      '• Thời gian làm bài: 15 phút | Số lần rời màn hình tối đa: 3 lần | Tổng giây vắng mặt tối đa: 30 giây.',
    ],
    warning:
      'Rất hay quên: Sau khi sửa số phút, mã PIN hoặc cấu hình bảo mật ở Tab 3, thầy/cô nhớ bấm nút "Lưu cấu hình ca thi" ở cuối khung thì thay đổi mới có hiệu lực!',
  },
  {
    id: 'LIVE',
    stepNumber: 4,
    guideAnchor: 'buoc-4',
    baseLabel: '4. Giám sát Live',
    title: 'Mở Ca thi lấy Mã PIN cho từng lớp & Coi thi trực tiếp',
    frequency: 'Làm mỗi buổi thi',
    summary:
      'Dạy nhiều lớp cùng một môn? Thầy/cô giữ nguyên 1 Đề thi gốc nhưng mở nhiều Ca thi riêng (Ca Thứ 2, Ca Thứ 4...). Mỗi Ca thi có Mã PIN, danh sách sinh viên (Roster) và bảng điểm riêng.',
    actions: [
      'Bấm vào thẻ "4. Giám sát Live & Duyệt".',
      'Bấm nút "+ Tạo Ca thi mới", đặt tên lớp/ca (ví dụ: Giữa kỳ — Lớp Thứ 2). Hệ thống tạo ngay Mã PIN 6 số ở trạng thái "OPEN" (Đang mở).',
      'Bấm nút "Chiếu Mã PIN & QR" để phóng to Mã PIN 6 số + Mã QR lên máy chiếu cho cả lớp quét vào phòng thi ngay (sinh viên có thể chọn xem từng câu, 10 câu/lượt hoặc tất cả câu).',
      'Theo dõi tiến độ làm bài trực tiếp. Nếu lớp bị rớt mạng hàng loạt, dùng nút "Mở khóa tất cả" hoặc "+2p / +5p cả ca". Cuối giờ bấm "Biên bản Coi thi (A4)" để in danh sách vắng thi và ký xác nhận.',
    ],
    exampleTitle: 'Ví dụ minh họa — Dạy 2 lớp dùng chung 1 đề gốc',
    exampleLines: [
      '• Sáng Thứ 2: Bấm "+ Tạo Ca thi mới" → đặt tên "Giữa kỳ — Ca Thứ 2" → nhận PIN 550123 cho lớp Thứ 2.',
      '• Chiều Thứ 4: Bấm "+ Tạo Ca thi mới" → đặt tên "Giữa kỳ — Ca Thứ 4" → nhận PIN 778456 cho lớp Thứ 4.',
      '• Nếu tạo nhầm ca thi thử: Bấm biểu tượng Thùng rác cạnh tên Ca thi để xóa — Đề thi gốc ở Tab 3 vẫn còn nguyên!',
    ],
    tip: 'Khi sinh viên dùng điện thoại bấm nút hạ bàn phím để đọc lại đề, hệ thống đã tự động bỏ qua nên không báo gian lận oan.',
  },
  {
    id: 'ANALYTICS_ESSAY',
    stepNumber: 5,
    guideAnchor: 'buoc-5',
    baseLabel: '5. Thống kê & Tự luận',
    title: 'Xem đúng/sai từng câu, Chấm tự luận & Xuất Excel',
    frequency: 'Làm sau khi kết thúc ca thi',
    summary:
      'Xem biểu đồ phổ điểm của cả lớp, kiểm tra năng lực theo từng Chương, xem ma trận Đúng/Sai từng câu của từng thí sinh, chấm lại tự luận và tải file Excel.',
    actions: [
      'Bấm vào thẻ "5. Thống kê & Tự luận".',
      'Chọn đúng Ca thi cần xem ở thanh trên cùng.',
      'Xem Biểu đồ phổ điểm, Bảng kết quả từng câu hỏi (Đúng/Sai) của từng thí sinh, và kiểm tra bảng Phân tích Chất lượng Câu hỏi (nếu câu nào báo đỏ nghi sai đáp án, bấm "Sửa & Chấm lại" để tự cập nhật điểm cho cả ca).',
      'Bấm "Xuất Excel (.xlsx)" để tải file về máy, hoặc dùng tính năng gửi kết quả ca thi về Email giảng viên.',
    ],
    exampleTitle: 'Ví dụ minh họa — Nội dung trong file Excel tải về',
    exampleLines: [
      '• Sheet Tổng hợp Ca thi: MSSV, Họ tên, Lớp, Điểm số, Thời gian nộp, Số lần vi phạm.',
      '• Sheet Chi tiết từng câu hỏi: Thống kê từng thí sinh làm đúng hay sai từng câu để giảng viên nắm năng lực của từng bạn.',
    ],
  },
  {
    id: 'EMAILS',
    stepNumber: 6,
    guideAnchor: 'buoc-6',
    baseLabel: '6. Nhật ký Email',
    title: 'Kiểm tra lịch sử gửi Email điểm & báo cáo',
    frequency: 'Kiểm tra khi cần đối soát',
    summary:
      'Theo dõi toàn bộ Email báo điểm đã gửi cho sinh viên và Email báo cáo kèm file Excel gửi cho giảng viên (trạng thái thành công, thời gian gửi, địa chỉ nhận).',
    actions: [
      'Bấm vào thẻ "6. Nhật ký Email".',
      'Kiểm tra danh sách các Email hệ thống vừa gửi sau khi sinh viên nộp bài hoặc khi giảng viên gửi báo cáo ca thi.',
      'Nếu muốn kiểm tra thử hộp thư có nhận được mail từ hệ thống không, bấm nút gửi Email thử nghiệm ngay trong màn hình này.',
    ],
    exampleTitle: 'Ví dụ minh họa — Khi sinh viên báo chưa thấy email điểm',
    exampleLines: [
      '• Thầy/cô mở Tab "6. Nhật ký Email", tìm tên hoặc email sinh viên.',
      '• Kiểm tra xem sinh viên có gõ sai chính tả email (ví dụ @gmai.com thay vì @gmail.com) hay thư đã gửi thành công và đang nằm trong mục Quảng cáo / Spam.',
    ],
  },
  {
    id: 'LIVE_GAME',
    stepNumber: 7,
    guideAnchor: 'buoc-7',
    baseLabel: '7. Live Game',
    title: 'Trung tâm Tương tác Lớp học 4 trong 1 (Kahoot, Minigame, Quick Poll & Sổ Điểm Lớp)',
    frequency: 'Dùng khi ôn tập / khuấy động lớp',
    summary:
      'Gồm 4 thẻ con chuyên biệt: (1) Kahoot Live Arena (/kahoot), (2) Gọi tên & Chia nhóm + Game Việt (/minigame), (3) Quick Poll Studio kiểu Mentimeter (/poll, /vote), và (4) Sổ Điểm Lớp cố định tích lũy xuyên suốt học kỳ.',
    actions: [
      'Thẻ 1 — Kahoot Live Arena: Soạn trực tiếp trên 4 ô màu, bấm "Dán nhanh (Word / AI)", "Nhập Excel" hoặc "Lấy từ Ngân hàng" → chọn Cá nhân/Theo Đội → bấm "Mở Phòng Kahoot" chiếu PIN & QR cho lớp vào /play.',
      'Thẻ 2 — Gọi tên & Chia nhóm (Minigame): Chọn Lớp cố định (nếu muốn tự động cộng điểm) rồi quay số, bốc thăm ngẫu nhiên, chia nhóm hoặc chơi các Game Việt (Kéo co, Rồng rắn, Đua xe...).',
      'Thẻ 3 — Quick Poll Studio: Tạo slide khảo sát (Trắc nghiệm, Word Cloud, Thang điểm, Xếp hạng, Câu hỏi mở) và chiếu Live để sinh viên quét QR tại /vote.',
      'Thẻ 4 — Sổ Điểm Lớp: Quản lý lớp cố định, cộng/trừ điểm phát biểu và tự động đồng bộ sang Tab 9 (Sổ điểm tổng hợp).',
    ],
    exampleTitle: 'Ví dụ minh họa — Ôn tập 10 phút cuối giờ môn Kinh tế Vi mô',
    exampleLines: [
      '• Thầy/cô dán nhanh 10 câu hỏi từ Word vào Kahoot Studio (hoặc lọc Chương 2 từ Ngân hàng đề) → bấm "Mở Phòng Kahoot".',
      '• Cả lớp mở điện thoại vào trang /play nhập mã PIN 6 số (có trợ giúp 50:50 & Power-up giữ chuỗi) → cuối giờ cộng điểm thưởng trực tiếp cho Top 5 vào Sổ Điểm Lớp.',
    ],
  },
  {
    id: 'ATTENDANCE',
    stepNumber: 8,
    guideAnchor: 'buoc-8',
    baseLabel: '8. Điểm danh QR',
    title: 'Điểm danh lớp học bằng QR Code, kiểm tra thiết bị & GPS',
    frequency: 'Dùng đầu mỗi buổi học trên lớp',
    summary:
      'Nhập danh sách sinh viên từ file Excel của trường, tạo buổi điểm danh chiếu mã QR (hỗ trợ QR động + Mật khẩu), tự động kiểm tra thiết bị chống quét hộ và định vị GPS, sau đó hậu kiểm vắng có phép / không phép và xuất lại file Excel.',
    actions: [
      'Bấm vào thẻ "8. Điểm danh QR" → chọn "Tạo Lớp / Nhập Excel SV" và tải lên file danh sách lớp (.xlsx).',
      'Bấm "+ Tạo Buổi Điểm Danh", đặt mật khẩu (Passcode) và bật QR động nếu cần → chiếu mã QR lên màn hình lớp.',
      'Sinh viên quét QR vào trang /attend để nhập MSSV, Passcode và cấp quyền GPS.',
      'Cuối buổi, tích chọn "Vắng có phép" / "Vắng không phép", ghi chú lý do, bấm "Lưu thay đổi" và "Xuất Excel".',
    ],
    exampleTitle: 'Ví dụ minh họa — Điểm danh lớp E-Marketing (72 sinh viên)',
    exampleLines: [
      '• Upload file Excel danh sách lớp từ cổng đào tạo → hệ thống tự điền tên môn, học kỳ và 72 sinh viên.',
      '• Mở buổi điểm danh, đọc Passcode trên lớp → cuối giờ xuất lại đúng mẫu Excel điểm danh của trường hoặc bảng tổng hợp chuyên cần cả kỳ.',
    ],
  },
  {
    id: 'GRADEBOOK',
    stepNumber: 9,
    guideAnchor: 'buoc-9',
    baseLabel: '9. Sổ điểm',
    title: 'Sổ điểm tổng hợp quá trình & Cổng tra cứu /tra-cuu',
    frequency: 'Cuối học kỳ hoặc sau mỗi cột điểm',
    summary:
      'Tự động gom Điểm danh QR, Sổ điểm cộng/trừ Minigame và điểm các bài thi thành bảng điểm quá trình theo trọng số tùy chỉnh, cảnh báo cấm thi khi vắng quá ngưỡng và xuất Excel chuẩn.',
    actions: [
      'Chọn Lớp học phần cần tổng hợp ở góc trên bên phải.',
      'Mở mục "Công thức & Trọng số" để gắn bài thi Giữa kỳ / Cuối kỳ, chỉnh trọng số chuyên cần, tỷ lệ quy đổi điểm Minigame và ngưỡng cấm thi (>20%).',
      'Bấm "Lưu công thức lớp này", lọc danh sách Đủ điều kiện / Cấm thi, hoặc bấm "Xuất Excel (.xlsx)".',
      'Chia sẻ link "/tra-cuu?class=..." để sinh viên hoặc phụ huynh tự tra cứu điểm và mức độ làm chủ CLO/Chương.',
    ],
    exampleTitle: 'Ví dụ minh họa — Sổ điểm lớp ECO101',
    exampleLines: [
      '• Trọng số: Chuyên cần 10% + Giữa kỳ 30% + Cuối kỳ 60%, cộng tối đa +2đ từ Minigame.',
      '• Sinh viên vắng quá 20% số buổi tự động hiện nhãn đỏ CẤM THI.',
    ],
  },
  {
    id: 'PEER_REVIEW',
    stepNumber: 10,
    guideAnchor: 'buoc-10',
    baseLabel: '10. Thuyết trình',
    title: 'Chấm Thuyết trình Nhóm Live & Đánh giá Đồng đẳng (/peer)',
    frequency: 'Trong buổi báo cáo nhóm trên lớp',
    summary:
      'Kết hợp điểm Rubric của Giảng viên với Trung vị điểm của cả lớp (tự động loại bỏ phiếu ngoại lai) và quy đổi ra điểm cá nhân dựa trên % đóng góp ẩn danh nội bộ nhóm.',
    actions: [
      'Bấm "Tạo phiên thuyết trình", liên kết Lớp học phần và thêm các Nhóm cùng danh sách thành viên.',
      'Chiếu mã PIN / QR trang "/peer" để sinh viên cả lớp chấm nhóm đang trình bày và gửi câu hỏi phản biện.',
      'Nhập điểm Rubric của Giảng viên, xem điểm cá nhân sau quy đổi % đóng góp và bấm "Đẩy điểm cá nhân vào Sổ điểm lớp".',
    ],
    exampleTitle: 'Ví dụ minh họa — Báo cáo đồ án Kinh tế Vi mô',
    exampleLines: [
      '• Tỷ trọng: 70% Điểm Giảng viên + 30% Trung vị Cả lớp (tự loại 10% cao/thấp bất thường).',
      '• Thành viên đóng góp 35% trong nhóm 4 người sẽ nhận hệ số thưởng công bằng so với bạn 15%.',
    ],
  },
  {
    id: 'GROUP_DISCUSSION',
    stepNumber: 11,
    guideAnchor: 'buoc-11',
    baseLabel: '11. Thảo luận nhóm',
    title: 'Bảng Thảo Luận Nhóm Tương Tác kiểu Padlet (/thao-luan-nhom)',
    frequency: 'Trong giờ thảo luận nhóm, phản biện tình huống hoặc làm bài tập nhóm',
    summary:
      'Không gian bảng ghim trực tuyến tương tự Padlet với 4 bố cục linh hoạt (Chia Cột Nhóm, Tường Gạch, Dòng Tin, Canvas 2D nối mũi tên), hỗ trợ công thức KaTeX, ảnh nén WebP, vẽ tay nhanh, thả tim, bình luận chéo, kiểm duyệt bài và đồng bộ điểm cộng sang Sổ Điểm Lớp.',
    actions: [
      'Bấm vào thẻ "11. Thảo luận nhóm" (hoặc truy cập trực tiếp "/thao-luan-nhom") và chọn 1 trong 5 mẫu kịch bản lớp học (Chia 4–8 Nhóm, Ưu–Nhược–Giải pháp, K–W–L, Tường ý tưởng, Sơ đồ 2D).',
      'Bấm "Chiếu QR & PIN" để cả lớp quét QR hoặc nhập Mã PIN 6 số tại "/thao-luan-nhom" và ghim thẻ ý kiến trực tiếp vào cột nhóm mình.',
      'Sử dụng thanh công cụ Giảng viên để bật Duyệt bài trước khi hiện, Ẩn tên sinh viên trên màn chiếu, gắn Sao / chấm Điểm trực tiếp trên thẻ xuất sắc.',
      'Cuối buổi bấm nút "Điểm & Excel" để đẩy điểm thưởng đóng góp vào Sổ Điểm Lớp (Tab 7 & Tab 9) hoặc tải báo cáo Excel (.xlsx).',
    ],
    exampleTitle: 'Ví dụ minh họa — Thảo luận tình huống Thuế Carbon trong 10 phút',
    exampleLines: [
      '• Thầy/cô chọn mẫu "Thảo luận Chia Nhóm", chiếu QR mã PIN 6 số lên màn hình lớn.',
      '• 4 nhóm đăng luận điểm kèm đồ thị cung – cầu vẽ tay; các nhóm khác bình luận phản biện và thả tim.',
      '• Thầy/cô chấm sao cho các thẻ sắc bén và bấm 1 chạm đẩy điểm cộng vào Sổ Điểm Lớp.',
    ],
  },
  {
    id: 'LMS',
    stepNumber: 12,
    guideAnchor: 'buoc-12',
    baseLabel: '12. LMS',
    title: 'Hệ thống Quản lý Học liệu & Lớp Ôn tập (LMS) — Cổng /lms',
    frequency: 'Xuyên suốt học kỳ & trước các đợt kiểm tra',
    summary:
      'Không gian LMS kết hợp ưu điểm của Canvas (Chương/Module & theo dõi tiến độ), Google Classroom (Mã lớp 6 ký tự + Thông báo) và Khan Academy (Quiz luyện tập rút từ Tab 2, Flashcards & Sổ câu làm sai). Tích hợp VNE Points, Chứng chỉ/Huy hiệu NFT (xác thực tại /verify) và Thư viện 25 Khóa học Mở 3 ngôn ngữ tại /lms.',
    actions: [
      'Bấm vào thẻ "12. LMS" → bấm "Tạo Lớp LMS / Ôn tập mới", đặt tên lớp và chọn chế độ vào lớp (Vào ngay bằng Mã lớp hoặc Chờ duyệt).',
      'Bấm "Chiếu QR & Mã lớp" để sinh viên quét mã vào /lms (có thể tự đăng ký bằng Email/Mật khẩu hoặc Google).',
      'Trong mục "Nội dung & Tài liệu", thêm Chương/Module rồi bấm "+ Thêm tài liệu / bài ôn" để đính kèm link tài liệu (Google Drive/OneDrive/PDF — không tải tệp trực tiếp lên máy chủ), soạn bài đọc KaTeX có thể nhúng video YouTube, hoặc rút Quiz & Flashcards 1-chạm từ Tab 2.',
      'Theo dõi tiến độ từng sinh viên, trả lời câu hỏi ở mục "Hỏi đáp bài học" và bấm "Xuất Excel tiến độ (.xlsx)".',
      'Mở mục "Chứng chỉ NFT" của lớp để duyệt sinh viên đủ điều kiện, bấm "Cấp", rồi bấm "Gửi NFT bằng ví của tôi" để đưa chứng chỉ vào ví sinh viên và xác thực công khai tại /verify.',
    ],
    exampleTitle: 'Ví dụ minh họa — Mở lớp ôn tập Giữa kỳ Kinh tế Vi mô',
    exampleLines: [
      '• Chương 1: Đề cương PDF + Video bài giảng 15 phút + 10 thẻ Flashcards khái niệm.',
      '• Chương 2: Quiz luyện tập 20 câu rút từ Ngân hàng Tab 2 (tự lưu Sổ câu làm sai cho từng sinh viên).',
      '• Sinh viên đăng nhập /lms, nhập Mã lớp 6 ký tự và tự ôn tập mọi lúc trên điện thoại hoặc laptop.',
    ],
    tip: 'Tài khoản Sinh viên trên /lms tách biệt hoàn toàn với tài khoản Giảng viên trên /admin nên thầy/cô có thể bấm "Xem góc SV" để kiểm tra trực tiếp mà không bị đăng xuất.',
  },
  {
    id: 'ACADEMY_PRO',
    stepNumber: 13,
    guideAnchor: 'buoc-13',
    baseLabel: '13. Học thuật Pro',
    title: 'Bộ 5 Module Học thuật Chuẩn Quốc tế (Menu xổ xuống)',
    frequency: 'Dùng xuyên suốt học kỳ & kiểm định cuối kỳ',
    summary:
      'Gom gọn 5 công cụ học thuật chuẩn quốc tế trong 1 menu xổ xuống duy nhất: (13.1) Video Tương tác Edpuzzle, (13.2) Ôn ngắt quãng FSRS-5 & Học bù sau thi, (13.3) Đo lường OBE CLO–PLO & Xuất báo cáo AUN-QA (.docx), (13.4) Exit Ticket 60s & Radar Cảnh báo Sớm, (13.5) Chấm chéo Hiệu chuẩn Grading Power & Rà chuẩn APA 7.',
    actions: [
      'Bấm vào nút "13. Học thuật Pro" ở góc phải thanh menu để mở danh sách xổ xuống 5 công cụ con.',
      'Chọn "13.1 Video Tương tác" để chèn câu hỏi Tab 2 theo mốc giây vào video LMS và bật khóa tua nhanh.',
      'Chọn "13.3 Chuẩn đầu ra OBE" để xem mức đạt CLO–PLO (Direct + Indirect) và xuất báo cáo kiểm định AUN-QA (.docx) 1-chạm.',
      'Chọn "13.4 Exit Ticket & Cảnh báo Sớm" để xem cụm điểm mơ hồ nhất từ /attend và gửi thư khích lệ học tập 1-chạm, hoặc "13.5 Chấm Chéo & APA 7" để hiệu chuẩn điểm đồng đẳng và kiểm tra trích dẫn.',
    ],
    exampleTitle: 'Ví dụ minh họa — Khép kín vòng lặp giảng dạy chuẩn AUN-QA',
    exampleLines: [
      '• Cuối buổi: Sinh viên quét QR điểm danh /attend và gửi Exit Ticket 60s.',
      '• Tự học LMS: Sinh viên xem Video Tương tác có câu hỏi chặn mốc giây và tự rà trích dẫn APA 7 trước khi nộp bài.',
      '• Cuối kỳ: Giảng viên mở mục 13.3 xuất Báo cáo Đánh giá Học phần CLO–PLO (.docx) nộp kiểm định trong 10 giây.',
    ],
    tip: 'Toàn bộ 5 module chạy bằng thuật toán chuẩn quốc tế (FSRS-5, Trimmed Median, Grading Power, APA 7 Parser) nên không phát sinh chi phí AI API.',
  },
];

export const PRE_EXAM_CHECKLIST: string[] = [
  'Đã đăng nhập đúng tài khoản Giảng viên (góc trên bên phải hiện tên/email của thầy/cô, không phải chế độ Demo).',
  'Đã bấm nút "Lưu cấu hình ca thi" ở Tab 3 sau khi chỉnh thời gian, ma trận câu hỏi và mức chống gian lận.',
  'Ca thi ở Tab 4 đang có trạng thái Đang mở (OPEN) và đã ghi lại đúng Mã PIN 6 số để đọc cho lớp.',
  'Đã dặn sinh viên mở link thi bằng Chrome (Android) hoặc Safari (iPhone), KHÔNG bấm thi trực tiếp bên trong cửa sổ chat Zalo / Messenger.',
];

export const INSTRUCTOR_FAQ_ITEMS: { q: string; a: string }[] = [
  {
    q: 'Sinh viên báo nhập đúng Mã PIN 6 số nhưng không vào được phòng thi?',
    a: 'Thầy/cô vào Tab 4 (Giám sát Live & Duyệt), kiểm tra xem Ca thi đó đang ở trạng thái OPEN (Đang mở) hay đang ở Nháp (DRAFT) / Đã đóng (CLOSED). Nếu chưa mở, bấm nút "Mở phòng thi ngay".',
  },
  {
    q: 'Sinh viên bị khóa màn hình báo đỏ giữa chừng thì xử lý thế nào?',
    a: 'Nguyên nhân do sinh viên chuyển sang ứng dụng khác (Zalo, Google...) vượt quá số lần/số giây tối đa hoặc chụp ảnh màn hình. Thầy/cô hỏi nhanh lý do tại lớp: nếu hợp lệ, bấm nút "Mở khóa" ngay cạnh tên sinh viên ở Tab 4 để các bạn làm tiếp.',
  },
  {
    q: 'Nếu tôi bấm biểu tượng thùng rác xóa hết các Ca thi cũ, Đề thi gốc có bị mất không?',
    a: 'Không. Đề thi gốc ở Tab 3 và Ngân hàng câu hỏi ở Tab 2 được lưu tách biệt hoàn toàn với Ca thi. Thầy/cô có thể xóa thoải mái các Ca thi thử nghiệm hoặc Ca thi đã cũ mà không ảnh hưởng tới Đề thi gốc.',
  },
  {
    q: 'Tôi sửa thời gian từ 15 phút lên 30 phút ở Tab 3 nhưng sinh viên vẫn thấy 15 phút?',
    a: 'Do thầy/cô chưa bấm nút "Lưu cấu hình ca thi" ở cuối phần cài đặt Tab 3. Hãy bấm lưu lại và nhắc sinh viên tải lại trang.',
  },
  {
    q: 'Sinh viên thi xong có xem được điểm luôn không?',
    a: 'Có (nếu thầy/cô bật tùy chọn cho xem điểm/đáp án ở Tab 3). Điểm sẽ hiển thị ngay trên màn hình sau khi nộp bài và hệ thống tự động gửi bản tổng hợp về Email sinh viên đã nhập.',
  },
  {
    q: 'Làm sao để sinh viên tự tra cứu điểm chuyên cần, điểm cộng Minigame và cảnh báo cấm thi?',
    a: 'Thầy/cô vào Tab 9 (Sổ điểm), chọn đúng lớp rồi bấm nút "Link /tra-cuu SV" để chép đường dẫn gửi cho lớp. Sinh viên chỉ cần nhập MSSV là xem được toàn bộ bảng điểm quá trình của mình.',
  },
  {
    q: 'Khi chấm thi giấy bằng Camera (OMR), cần lưu ý gì để nhận diện chính xác?',
    a: 'Thầy/cô sử dụng đúng mẫu Phiếu tô OMR xuất ra từ nút "Xuất Đề Giấy (.docx)" ở Tab 3 (có 4 ô vuông định vị góc), đặt phiếu trên mặt phẳng đủ sáng và canh 4 góc nằm gọn trong khung camera.',
  },
  {
    q: 'Trong Tab 12 (LMS), cách đính kèm slide/PDF và cấp Chứng chỉ NFT cho sinh viên thế nào?',
    a: 'Để đảm bảo tốc độ và dung lượng, hệ thống dùng link tài liệu (Google Drive, OneDrive, PDF trực tuyến hoặc video YouTube) thay vì tải tệp trực tiếp lên máy chủ. Khi sinh viên hoàn thành khóa học, thầy/cô vào mục "Chứng chỉ NFT" của lớp để duyệt và cấp chứng chỉ; mỗi chứng chỉ đều có mã QR để tra cứu công khai tại /verify.',
  },
  {
    q: 'Làm sao bật lại Hướng dẫn tương tác (Spotlight Tour) hoặc đổi ngôn ngữ Việt / Anh / Trung?',
    a: 'Trên thanh tiêu đề của Cổng Giảng viên (/admin) có sẵn bộ chuyển ngôn ngữ (VI / EN / 中文) và nút "Tour" cho phép xem hướng dẫn từng bước theo từng Tab. Bên trong các hộp thoại quan trọng cũng có nút "Tour" riêng để giải thích từng ô nhập liệu.',
  },
];

export interface StandaloneToolLink {
  path: string;
  name: string;
  audience: string;
  description: string;
}

export const STANDALONE_TOOLS: StandaloneToolLink[] = [
  {
    path: '/kahoot',
    name: 'Kahoot Live Studio độc lập',
    audience: 'Giảng viên & Nhóm thuyết trình',
    description: 'Mở phòng thi đua Kahoot Live ngay mà không cần vào /admin hay tạo Học phần trước.',
  },
  {
    path: '/minigame',
    name: 'Minigame Gọi tên, Chia nhóm & Game Việt',
    audience: 'Giảng viên trên lớp',
    description: 'Quay số gọi tên, chia nhóm ngẫu nhiên và tổ chức các trò chơi dân gian/học đường trên máy chiếu.',
  },
  {
    path: '/poll',
    name: 'Quick Poll Studio (Mentimeter Pro)',
    audience: 'Giảng viên & Diễn giả',
    description: 'Tạo slide khảo sát, Word Cloud, thang điểm, xếp hạng và chiếu Live cho lớp quét QR tại /vote.',
  },
  {
    path: '/cham-thuyet-trinh',
    name: 'Chấm Thuyết Trình Nhóm (Rubric 4)',
    audience: 'Giảng viên & Hội đồng',
    description: 'Mở nhanh bảng chấm Rubric 4 kết hợp đánh giá đồng đẳng của sinh viên qua /peer.',
  },
  {
    path: '/thao-luan-nhom',
    name: 'Bảng Thảo Luận Nhóm (VNE Padlet Studio)',
    audience: 'Giảng viên, Nhóm trưởng & Sinh viên',
    description: 'Tạo bảng thảo luận 4 bố cục kiểu Padlet hoặc nhập Mã PIN 6 số để ghim ý kiến, vẽ sơ đồ và phản biện trực tiếp.',
  },
  {
    path: '/tra-cuu',
    name: 'Cổng Tra Cứu Học Tập Sinh Viên',
    audience: 'Sinh viên & Phụ huynh',
    description: 'Sinh viên nhập MSSV để xem điểm chuyên cần, điểm cộng Minigame, điểm thi và cảnh báo cấm thi.',
  },
  {
    path: '/lms',
    name: 'Cổng LMS & 25 Khóa học Mở Miễn phí',
    audience: 'Sinh viên & Người tự học',
    description: 'Thư viện 25 khóa học mở 3 ngôn ngữ kèm lớp ôn tập riêng, Quiz rút từ Tab 2, Flashcards, Sổ câu làm sai, VNE Points và Chứng chỉ NFT.',
  },
  {
    path: '/verify',
    name: 'Xác thực Chứng chỉ & Huy hiệu NFT',
    audience: 'Nhà tuyển dụng, Giảng viên & Sinh viên',
    description: 'Nhập mã chứng chỉ hoặc quét QR in trên chứng chỉ LMS để kiểm tra tính xác thực và thông tin cấp phát công khai.',
  },
];

const ADMIN_TAB_I18N: Record<AdminTabId, { vi: string; en: string; zh: string }> = {
  COURSES: { vi: '1. Học phần', en: '1. Courses', zh: '1. 课程管理' },
  BANK: { vi: '2. Ngân hàng câu hỏi', en: '2. Question Bank', zh: '2. 题库管理' },
  EXAMS: { vi: '3. Tạo Đề thi', en: '3. Exam Builder', zh: '3. 试卷生成' },
  LIVE: { vi: '4. Giám sát Live', en: '4. Live Proctoring', zh: '4. 实时监考' },
  ANALYTICS_ESSAY: { vi: '5. Thống kê & Tự luận', en: '5. Analytics & Essays', zh: '5. 统计与批改' },
  EMAILS: { vi: '6. Nhật ký Email', en: '6. Email Logs', zh: '6. 邮件日志' },
  LIVE_GAME: { vi: '7. Live Game & Lớp học', en: '7. Live Game & Class', zh: '7. 课堂互动' },
  ATTENDANCE: { vi: '8. Điểm danh QR', en: '8. QR Attendance', zh: '8. 扫码考勤' },
  GRADEBOOK: { vi: '9. Sổ điểm', en: '9. Gradebook', zh: '9. 成绩册' },
  PEER_REVIEW: { vi: '10. Thuyết trình nhóm', en: '10. Peer Review', zh: '10. 小组互评' },
  GROUP_DISCUSSION: { vi: '11. Thảo luận nhóm', en: '11. Discussions', zh: '11. 小组讨论' },
  LMS: { vi: '12. LMS', en: '12. LMS', zh: '12. LMS 学习' },
  ACADEMY_PRO: { vi: '13. Học thuật Pro', en: '13. Academic Pro', zh: '13. 教学进阶' },
};

export function getLocalizedAdminTabLabel(tabId: AdminTabId): string {
  return tx(ADMIN_TAB_I18N[tabId]);
}
