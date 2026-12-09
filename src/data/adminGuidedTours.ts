import { ADMIN_TAB_REGISTRY, type AdminTabId } from './adminGuideRegistry';
import type { GuidedTourStep } from '../utils/guidedTour';

export const ADMIN_OVERVIEW_TOUR_ID = 'admin_overview';

/**
 * Tour tổng quan Cổng Giảng viên — viết theo phong cách cầm tay chỉ việc
 * dành riêng cho giảng viên mới làm quen với hệ thống.
 */
export function buildAdminOverviewTourSteps(): GuidedTourStep[] {
  return [
    {
      title: 'Chào mừng thầy/cô đến Cổng Giảng viên 👋',
      description:
        'Hệ thống sẽ lần lượt làm nổi bật từng khu vực quan trọng và giải thích cụ thể tác dụng của từng nút.<br/><br/>• Bấm <b>Tiếp theo →</b> để sang bước kế tiếp.<br/>• Bấm <b>← Trước</b> nếu muốn xem lại.<br/>• Bấm <b>Bỏ qua</b> (hoặc phím ESC) bất cứ lúc nào nếu thầy/cô đã quen thao tác.<div class="vne-tour-tip"><b>Gợi ý:</b> Thầy/cô chỉ cần nhớ quy trình 4 bước cơ bản để tổ chức thi: <b>1. Tạo Học phần → 2. Nhập Câu hỏi → 3. Tạo Đề thi → 4. Mở Ca thi chiếu QR cho lớp</b>.</div>',
    },
    {
      selector: '[data-tour="admin-course-select"]',
      title: '1. Ô chọn Học phần (Môn học đang làm việc)',
      description:
        'Nếu thầy/cô dạy nhiều môn (ví dụ: Kinh tế Vi mô, Kinh tế Vĩ mô...), hãy bấm vào ô này để chọn đúng môn muốn thao tác.<br/><br/>Toàn bộ Ngân hàng câu hỏi, Đề thi và Ca thi bên dưới sẽ tự động lọc theo đúng môn học thầy/cô chọn ở đây.',
      side: 'bottom',
      align: 'start',
    },
    {
      selector: '[data-tour="admin-exam-select"]',
      title: '2. Ô chọn Đề thi & Mã PIN hiện tại',
      description:
        'Mỗi môn học có thể có nhiều đề (Giữa kỳ, Cuối kỳ, Kiểm tra 15 phút...). Thầy/cô chọn đúng Đề thi cần mở phòng hoặc xem điểm tại đây.<div class="vne-tour-tip"><b>Mẹo:</b> Con số 6 chữ số ghi chữ <code>PIN</code> chính là mã phòng để sinh viên nhập vào điện thoại khi thi.</div>',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="admin-nav-tabs"]',
      title: '3. Thanh 11 Tab chức năng chính (sắp xếp theo thứ tự làm việc)',
      description:
        'Hệ thống chia thành 2 nhóm rõ ràng:<br/>• <b>Tab 1 → 6 (Khảo thí &amp; Chấm điểm):</b> Học phần → Ngân hàng câu hỏi → Tạo Đề thi → Coi thi Live → Thống kê &amp; Xuất Excel → Nhật ký Email.<br/>• <b>Tab 7 → 11 (Tương tác trên lớp):</b> Live Game/Minigame/Poll → Điểm danh QR → Sổ điểm tổng hợp → Chấm thuyết trình → Thảo luận nhóm.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="admin-tab-COURSES"]',
      title: 'Bước 1 (Làm 1 lần đầu kỳ): 1. Học phần',
      description:
        'Tạo tên môn học tại đây (ví dụ: <code>ECO101 — Kinh tế Vi mô</code>). Tạo 1 lần và dùng lại cho nhiều học kỳ sau mà không cần tạo lại.',
      side: 'bottom',
      align: 'start',
    },
    {
      selector: '[data-tour="admin-tab-BANK"]',
      title: 'Bước 2: 2. Ngân hàng câu hỏi',
      description:
        'Nơi lưu trữ toàn bộ câu hỏi của môn học. Thầy/cô có thể nhờ <b>Trợ lý AI tự soạn câu hỏi</b>, tải file <b>Excel</b> lên hàng loạt, hoặc gõ tay từng câu.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="admin-tab-EXAMS"]',
      title: 'Bước 3: 3. Tạo Đề thi',
      description:
        'Chọn số câu muốn rút từ mỗi Chương (mỗi sinh viên nhận mã đề trộn khác nhau), chọn chế độ chống gian lận 1-chạm, hoặc xuất ra <b>Đề Giấy (.docx)</b> để in.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="admin-tab-LIVE"]',
      title: 'Bước 4 (Dùng trên lớp): 4. Giám sát Live',
      description:
        'Mở ca thi cho từng lớp, bấm chiếu <b>Mã PIN &amp; QR</b> phóng to lên màn chiếu cho sinh viên quét vào thi, theo dõi tiến độ làm bài và mở khóa nếu sinh viên bị rớt mạng.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="admin-tab-ANALYTICS_ESSAY"]',
      title: 'Bước 5 (Sau buổi thi): 5. Thống kê & Tự luận',
      description:
        'Xem biểu đồ điểm cả lớp, biết câu nào sinh viên hay sai nhất, chấm điểm tự luận và bấm <b>Xuất Excel (.xlsx)</b> để lưu điểm nộp về khoa.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="admin-tab-ATTENDANCE"]',
      title: 'Điểm danh lớp học bằng QR Code (Tab 8)',
      description:
        'Chiếu mã QR + mã 4 số lên bảng để cả lớp tự điểm danh trong 1 phút (có kiểm tra GPS và chặn quét hộ), cuối kỳ xuất thẳng file Excel chuyên cần.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="admin-tour-trigger"]',
      title: 'Nút Tour — Mở hướng dẫn chi tiết từng Tab bất cứ lúc nào!',
      description:
        'Thầy/cô không cần nhớ hết ngay bây giờ! Mỗi khi cần làm việc gì (nhập Excel, tạo đề, điểm danh QR...), chỉ cần bấm vào nút <b>Tour</b> này rồi chọn đúng Tab muốn xem — hệ thống sẽ tự chuyển tới đó và chỉ rõ từng nút bấm một.',
      side: 'bottom',
      align: 'end',
    },
  ];
}

/**
 * Tour chi tiết từng nút bấm cho TẤT CẢ 11 Tab trong Cổng Giảng viên.
 * Các bước có phần tử chưa hiển thị sẽ tự động được bỏ qua an toàn để không bao giờ kẹt tour.
 */
export function buildAdminTabTourSteps(activeTab: AdminTabId): GuidedTourStep[] {
  const spec = ADMIN_TAB_REGISTRY.find((item) => item.id === activeTab);

  switch (activeTab) {
    case 'COURSES':
      return [
        {
          selector: '[data-tour="admin-tab-COURSES"]',
          title: 'Tab 1: Quản lý Học phần (Môn học)',
          description:
            'Đây là bước đầu tiên khi bắt đầu dùng hệ thống. Thầy/cô hãy xem mỗi Học phần giống như một <b>thư mục lớn</b> chứa toàn bộ câu hỏi và đề thi của môn đó.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="courses-create-form"]',
          title: 'Khung Thêm Học phần mới',
          description:
            '1. <b>Mã học phần:</b> Gõ ngắn gọn viết hoa, không dấu (ví dụ: <code>ECO101</code>).<br/>2. <b>Tên học phần:</b> Gõ tên đầy đủ (ví dụ: <code>Kinh tế Vi mô</code>).<br/>3. Bấm nút xanh <b>+ Tạo Học phần</b> ở cuối khung là xong.<div class="vne-tour-tip"><b>Mẹo:</b> Mỗi môn chỉ cần tạo 1 lần duy nhất rồi dùng lại cho nhiều học kỳ sau.</div>',
          side: 'right',
          align: 'start',
        },
        {
          selector: '[data-tour="courses-list"]',
          title: 'Danh sách các Học phần đã tạo',
          description:
            'Tất cả môn học của thầy/cô hiện tại đây kèm số lượng câu hỏi và đề thi hiện có.<br/><br/>• Bấm nút <b>Ngân hàng câu hỏi</b> trên thẻ môn học để chuyển ngay sang Tab 2 nhập câu hỏi.<br/>• Bấm nút <b>Đề thi</b> để sang Tab 3 tạo đề kiểm tra.',
          side: 'left',
          align: 'start',
        },
      ];

    case 'BANK':
      return [
        {
          selector: '[data-tour="admin-tab-BANK"]',
          title: 'Tab 2: Ngân hàng câu hỏi',
          description:
            'Nơi thầy/cô nhập và lưu giữ câu hỏi theo từng Chương cho môn học đang chọn. Hỗ trợ đầy đủ Trắc nghiệm, Đúng/Sai, Điền khuyết, Tính toán và Tự luận.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-ai"]',
          title: 'Cách nhanh nhất: Trợ lý AI tự soạn câu hỏi',
          description:
            'Không cần gõ tay từng câu! Bấm vào đây, nhập tên chủ đề hoặc dán đoạn giáo trình/đề cương vào — AI sẽ tự tạo sẵn bộ câu hỏi theo mức độ Dễ / Trung bình / Khó để thầy/cô xem lại, sửa nếu cần rồi lưu thẳng vào ngân hàng.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-import"]',
          title: 'Cách 2: Import hàng loạt từ Excel',
          description:
            'Nếu thầy/cô đã có sẵn câu hỏi trong file Excel hoặc Google Sheets, bấm nút này để kéo thả file <code>.xlsx</code> (hoặc copy-paste trực tiếp từng dòng bảng) — nạp 100 câu chỉ mất vài giây.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-add"]',
          title: 'Cách 3: Thêm từng câu lẻ trực tiếp trên web',
          description:
            'Dùng khi thầy/cô muốn bổ sung nhanh 1–2 câu hỏi mới, câu có công thức toán, câu điền từ vào chỗ trống (gõ <code>___</code>) hoặc câu tự luận chấm theo ý chính.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-chapter"]',
          title: 'Tạo thêm Chương / Chuyên đề mới',
          description:
            'Bấm vào đây để đặt tên các Chương (ví dụ: <i>Chương 1: Tổng quan</i>, <i>Chương 2: Cung - Cầu</i>). Phân chia Chương rõ ràng giúp sang Tab 3 rút đề cân đối kiến thức.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-tools"]',
          title: 'Tải File Excel Mẫu & Xuất sao lưu',
          description:
            'Nếu chưa biết định dạng file Excel để nạp câu hỏi, thầy/cô bấm vào đây rồi chọn <b>Chọn &amp; Tải Mẫu Excel</b> để lấy file mẫu chuẩn về máy điền vào.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-livegame"]',
          title: 'Đưa câu hỏi vào chơi Live Game trên lớp',
          description:
            'Muốn dùng chính các câu hỏi này để tổ chức trò chơi ôn tập kiểu Kahoot khuấy động lớp học? Bấm nút tím này để mở phòng chơi ngay lập tức!',
          side: 'bottom',
        },
      ];

    case 'EXAMS':
      return [
        {
          selector: '[data-tour="exams-btn-create"]',
          title: '1. Tạo Đề thi mới',
          description:
            'Bấm vào đây để đặt tên cho bài kiểm tra mới (ví dụ: <i>Kiểm tra Giữa kỳ</i>). Hệ thống tự tạo sẵn <b>Mã PIN 6 số</b> (thầy/cô có thể sửa lại số dễ nhớ như <code>202601</code>).',
          side: 'bottom',
        },
        {
          selector: '[data-tour="exams-matrix-card"]',
          title: '2. Bảng Ma trận chọn số câu theo Chương',
          description:
            'Nhập số lượng câu muốn lấy ở từng Chương (ví dụ: Chương 1 lấy 5 câu, Chương 2 lấy 5 câu).<br/><br/>Hệ thống sẽ <b>tự bốc ngẫu nhiên</b> từ Ngân hàng nên mỗi sinh viên ngồi cạnh nhau sẽ có mã đề khác nhau, chống quay cóp hiệu quả.',
          side: 'right',
          align: 'start',
        },
        {
          selector: '[data-tour="exams-presets-box"]',
          title: '3. Chọn nhanh Chế độ thi 1-chạm (Rất tiện!)',
          description:
            'Thầy/cô không cần chỉnh nhiều thông số phức tạp — chỉ cần bấm chọn 1 trong 3 gói dựng sẵn:<br/>• <b>Kiểm tra chuẩn:</b> Phù hợp kiểm tra 15p/giữa kỳ trên lớp.<br/>• <b>Thi nghiêm ngặt:</b> Khóa chặt chuyển tab, xáo trộn tối đa.<br/>• <b>Ôn tập / Luyện tập:</b> Cho làm lại nhiều lần, xem đáp án sau khi nộp.',
          side: 'left',
          align: 'start',
        },
        {
          selector: '[data-tour="exams-btn-save-config"]',
          title: '4. QUAN TRỌNG: Nút Lưu cấu hình ca thi',
          description:
            'Sau khi chỉnh xong số câu, thời gian làm bài (phút) hay mã PIN, thầy/cô hãy bấm nút xanh này để chắc chắn mọi thay đổi đã được lưu lên máy chủ.<div class="vne-tour-warn"><b>Hay quên nhất:</b> Luôn kiểm tra dòng chữ xác nhận đã đồng bộ hoặc bấm nút <b>Lưu cấu hình ca thi</b> trước khi chuyển sang Tab 4 mở phòng!</div>',
          side: 'top',
          align: 'end',
        },
        {
          selector: '[data-tour="exams-btn-preview"]',
          title: '5. Xem thử đề trên màn hình Điện thoại',
          description:
            'Trước khi cho lớp thi thật, bấm nút này để nhìn thử xem đề thi hiện lên trên điện thoại sinh viên có rõ đẹp, đúng công thức chưa.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="exams-btn-new-shift"]',
          title: '6. Dạy nhiều lớp? Mở thêm Ca thi mới',
          description:
            'Nếu thầy/cô dạy Lớp Thứ 2 và Lớp Thứ 4 cùng 1 đề gốc, bấm nút này để tạo Ca riêng — mỗi lớp có <b>Mã PIN riêng và Bảng điểm riêng</b> không bị lẫn vào nhau.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="exams-btn-clone"]',
          title: '7. Nhân bản đề thi',
          description:
            'Tạo bản sao y hệt cấu trúc Ma trận và cài đặt của đề hiện tại sang một đề mới tinh để tiết kiệm thời gian cài đặt lại từ đầu.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="exams-btn-paper"]',
          title: '8. Tổ chức thi trên giấy? Xuất Đề Giấy (.docx)',
          description:
            'Nếu phòng thi không dùng điện thoại, bấm nút này để trộn thành nhiều mã đề (101, 102, 103...) xuất ra file Word in phát giấy, kèm sẵn Phiếu tô OMR để thầy/cô dùng Camera chấm tự động.',
          side: 'bottom',
        },
      ];

    case 'LIVE':
      return [
        {
          selector: '[data-tour="admin-tab-LIVE"]',
          title: 'Tab 4: Mở phòng & Coi thi trực tiếp (Live)',
          description:
            'Màn hình thầy/cô mở ngay trên máy tính giảng đường trong buổi kiểm tra để chiếu mã vào phòng và theo dõi sinh viên làm bài.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="live-btn-projector"]',
          title: 'Bước 1 trên lớp: Bấm Chiếu Mã PIN & QR',
          description:
            'Phóng to <b>Mã PIN 6 số</b> và <b>Mã QR</b> hết màn hình máy chiếu. Sinh viên chỉ cần giơ điện thoại quét QR (hoặc gõ 6 số PIN) là vào thẳng phòng thi, không cần tạo tài khoản.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="live-btn-waiting"]',
          title: 'Bước 2 (Khuyên dùng): Chế độ Phòng chờ',
          description:
            'Bật chế độ này trước khi lớp vào: sinh viên quét QR xong sẽ ngồi chờ ở Sảnh điểm danh, <b>chưa nhìn thấy câu hỏi</b> để tránh bạn vào sớm làm trước bạn vào sau.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="live-btn-open"]',
          title: 'Bước 3: Phát đề & Mở thi đồng loạt',
          description:
            'Khi thấy sĩ số lớp đã vào đủ, thầy/cô bấm nút màu xanh lá này — màn hình toàn bộ sinh viên sẽ đồng loạt hiện đề thi và bắt đầu đếm giờ cùng 1 giây!<div class="vne-tour-tip"><b>Mẹo xử lý sự cố:</b> Nếu sinh viên lỡ thoát màn hình bị khóa bài, thầy/cô kéo xuống bảng danh sách bên dưới bấm <b>Mở khóa</b> (hoặc <b>+2p/+5p</b>) rất nhanh.</div>',
          side: 'bottom',
        },
        {
          selector: '[data-tour="live-btn-new-shift"]',
          title: 'Tạo Ca thi mới cho lớp kế tiếp',
          description:
            'Khi dạy sang lớp tiếp theo cùng môn, bấm nút này để mở một Ca thi mới tinh (PIN mới, danh sách sinh viên mới) dùng lại đúng Đề gốc đã soạn ở Tab 3.',
          side: 'bottom',
        },
      ];

    case 'ANALYTICS_ESSAY':
      return [
        {
          selector: '[data-tour="admin-tab-ANALYTICS_ESSAY"]',
          title: 'Tab 5: Thống kê điểm, Chấm tự luận & Xuất Excel',
          description:
            'Sau khi sinh viên nộp bài xong, thầy/cô vào Tab này để xem kết quả chi tiết của cả ca thi và tải bảng điểm về máy.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="analytics-chapter-card"]',
          title: 'Đánh giá lớp hiểu bài theo từng Chương',
          description:
            'Bảng này cho biết tỷ lệ làm đúng trung bình ở từng Chương:<br/>• <b>Xanh lá (≥ 70%):</b> Lớp nắm bài tốt.<br/>• <b>Vàng (50–69%):</b> Mức trung bình.<br/>• <b>Đỏ (&lt; 50%):</b> Kiến thức này lớp hay sai, thầy/cô nên giảng ôn lại trên lớp.',
          side: 'top',
        },
        {
          selector: '[data-tour="analytics-btn-export-xlsx"]',
          title: 'Xuất Sổ điểm Excel (.xlsx) — Khuyên dùng!',
          description:
            'Bấm nút xanh này để tải ngay file Excel chuẩn văn phòng về máy, chia sẵn 3 trang (Tổng hợp ca thi, Bảng điểm từng sinh viên, Thống kê theo Chương) để lưu hồ sơ hoặc nhập điểm lên cổng trường.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="analytics-btn-export-csv"]',
          title: 'Xuất file CSV gọn nhẹ',
          description:
            'Tải bảng điểm định dạng <code>.csv</code> nếu thầy/cô cần đưa dữ liệu sang các phần mềm thống kê hoặc Google Sheets.',
          side: 'bottom',
        },
      ];

    case 'EMAILS':
      return [
        {
          selector: '[data-tour="admin-tab-EMAILS"]',
          title: 'Tab 6: Nhật ký Email báo điểm tự động',
          description:
            'Khi sinh viên nộp bài, hệ thống tự gửi email phiếu điểm cho các em. Tab này lưu lại toàn bộ lịch sử để thầy/cô đối soát khi cần.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="emails-btn-test"]',
          title: 'Gửi Email thử nghiệm (Test Mailer)',
          description:
            'Trước khi thi, thầy/cô có thể bấm nút này và nhập email của mình để kiểm tra xem thư hệ thống gửi tới hộp thư có nhanh và rõ ràng không.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="emails-search-bar"]',
          title: 'Tra cứu khi sinh viên báo chưa nhận được mail',
          description:
            'Gõ tên, MSSV hoặc email của sinh viên vào ô tìm kiếm này để kiểm tra xem thư đã gửi thành công chưa, hay do sinh viên gõ sai chính tả địa chỉ email (ví dụ <code>@gmai.com</code>).',
          side: 'bottom',
        },
      ];

    case 'LIVE_GAME':
      return [
        {
          selector: '[data-tour="admin-tab-LIVE_GAME"]',
          title: 'Tab 7: Trung tâm Tương tác Lớp học (4 trong 1)',
          description:
            'Khu vực giúp giờ học sinh động hơn hẳn với 4 công cụ tương tác trực tiếp ngay trên máy chiếu — không cần cài thêm phần mềm ngoài.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="livegame-sub-kahoot"]',
          title: '1. Kahoot Live Arena (Thi đấu trắc nghiệm)',
          description:
            'Tạo trò chơi thi đua trả lời nhanh kiểu Kahoot từ chính Ngân hàng câu hỏi của thầy/cô. Có bảng xếp hạng, âm thanh vui nhộn và chế độ thi Cá nhân hoặc Theo Đội.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="livegame-sub-minigame"]',
          title: '2. Gọi tên ngẫu nhiên & Minigame lớp học',
          description:
            'Quay vòng quay gọi tên sinh viên trả lời bài, chia nhóm ngẫu nhiên, hoặc tổ chức các Game Việt (Kéo co, Rồng rắn lên mây, Đua xe...) ngay trên màn chiếu.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="livegame-sub-poll"]',
          title: '3. Quick Poll (Khảo sát nhanh kiểu Mentimeter)',
          description:
            'Tạo câu hỏi bình chọn nhanh, Đám mây từ (Word Cloud), Thang điểm đánh giá để lấy ý kiến cả lớp trong 30 giây bằng mã QR.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="livegame-sub-classpoints"]',
          title: '4. Sổ Điểm Lớp (Cộng điểm phát biểu)',
          description:
            'Lưu danh sách lớp cố định để cộng/trừ điểm phát biểu hoặc điểm thưởng từ Minigame suốt học kỳ — điểm tự động chạy thẳng sang <b>Tab 9 (Sổ điểm tổng hợp)</b>.',
          side: 'bottom',
        },
      ];

    case 'ATTENDANCE':
      return [
        {
          selector: '[data-tour="admin-tab-ATTENDANCE"]',
          title: 'Tab 8: Điểm danh QR Code chống quét hộ',
          description:
            'Thay thế việc đọc tên điểm danh thủ công tốn 10–15 phút. Cả lớp tự quét QR trong 1 phút, có kiểm tra vị trí GPS và khóa thiết bị chống điểm danh hộ.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="attend-btn-create-class"]',
          title: 'Bước 1 (Làm 1 lần đầu kỳ): Tạo Lớp & Nhập Excel SV',
          description:
            'Bấm nút xanh này để tải file Excel danh sách sinh viên của lớp lên hệ thống. Làm đúng 1 lần đầu học kỳ, các buổi sau chỉ việc bấm mở điểm danh.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="attend-select-class"]',
          title: 'Bước 2: Chọn lớp đang giảng dạy',
          description:
            'Nếu thầy/cô dạy nhiều lớp, chọn đúng lớp học tại danh sách xổ xuống này.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="attend-btn-create-session"]',
          title: 'Bước 3 (Mỗi buổi học): + Tạo Buổi Điểm Danh',
          description:
            'Bấm nút xanh lá này để tạo buổi học hôm nay và <b>chiếu Mã QR tự đổi theo giây + Mã 4 số</b> lên bảng cho sinh viên quét điện thoại.<div class="vne-tour-tip"><b>Mẹo:</b> Sau khi đóng QR, thầy/cô vẫn có thể tích tay bổ sung "Vắng có phép" hoặc "Đi muộn" cho từng em.</div>',
          side: 'bottom',
        },
        {
          selector: '[data-tour="attend-btn-edit-roster"]',
          title: 'Chỉnh sửa danh sách sinh viên của lớp',
          description:
            'Dùng khi đầu kỳ có sinh viên mới đăng ký bổ sung hoặc chuyển lớp, cần thêm/bớt tên trong danh sách.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="attend-btn-export-matrix"]',
          title: 'Cuối kỳ: Xuất bảng chuyên cần tổng hợp (.xlsx)',
          description:
            'Xuất toàn bộ các buổi điểm danh thành 1 file Excel tổng hợp rõ ràng (Có mặt, Đi muộn, Vắng CP, Vắng KP và % chuyên cần) để nộp phòng Đào tạo.',
          side: 'bottom',
        },
      ];

    case 'GRADEBOOK':
      return [
        {
          selector: '[data-tour="admin-tab-GRADEBOOK"]',
          title: 'Tab 9: Sổ Điểm Tổng Hợp & Cảnh báo cấm thi',
          description:
            'Tự động gom tất cả điểm của sinh viên về 1 bảng duy nhất: <b>Điểm chuyên cần (Tab 8) + Điểm cộng Minigame (Tab 7) + Điểm kiểm tra (Tab 4–5)</b>.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="gradebook-select-class"]',
          title: '1. Chọn Lớp cần tổng hợp điểm',
          description:
            'Chọn lớp học từ danh sách để hệ thống tự tính điểm quá trình và tự gắn cảnh báo đỏ <b>CẤM THI</b> với sinh viên vắng vượt quá quy định.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="gradebook-btn-settings"]',
          title: '2. Tùy chỉnh Công thức & Trọng số điểm',
          description:
            'Bấm vào đây để chỉnh tỷ lệ % cho từng cột điểm (ví dụ: Chuyên cần 20%, Giữa kỳ 30%, Thuyết trình 50%) và quy tắc làm tròn điểm (0.1, 0.25 hoặc 0.5).',
          side: 'bottom',
        },
        {
          selector: '[data-tour="gradebook-btn-portal-link"]',
          title: '3. Copy Link /tra-cuu gửi cho Sinh viên tự xem điểm',
          description:
            'Bấm nút này để sao chép đường dẫn gửi vào nhóm Zalo lớp. Sinh viên chỉ cần gõ MSSV là tự xem được bảng điểm và số buổi vắng của riêng mình — giảm hẳn việc nhắn tin hỏi điểm thầy/cô!',
          side: 'bottom',
        },
      ];

    case 'PEER_REVIEW':
      return [
        {
          selector: '[data-tour="admin-tab-PEER_REVIEW"]',
          title: 'Tab 10: Chấm Thuyết trình Nhóm & Đánh giá đồng đẳng',
          description:
            'Giúp buổi thuyết trình nhóm công bằng và khách quan: kết hợp <b>điểm Rubric của Giảng viên</b> + <b>điểm cả lớp chấm qua điện thoại</b> + <b>% đóng góp ẩn danh trong nội bộ nhóm</b>.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="peer-btn-create"]',
          title: 'Bước 1: Tạo phiên thuyết trình mới',
          description:
            'Bấm nút tím này để nhập tên buổi thuyết trình và danh sách các nhóm. Hệ thống sẽ tạo ngay <b>Mã PIN &amp; QR</b> để cả lớp quét điện thoại vào chấm điểm.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="peer-select-session"]',
          title: 'Bước 2: Chọn phiên đang diễn ra để chấm điểm',
          description:
            'Chọn phiên thuyết trình tại đây để chấm theo tiêu chí Rubric, xem điểm trung vị cả lớp (đã tự động lọc phiếu chấm quá cao/quá thấp) và đẩy điểm sang Sổ điểm lớp.',
          side: 'right',
        },
        {
          selector: '[data-tour="peer-btn-refresh"]',
          title: 'Cập nhật phiếu chấm trực tiếp từ lớp',
          description:
            'Bấm nút này để làm mới ngay số lượng sinh viên đã nộp phiếu đánh giá trên lớp.',
          side: 'bottom',
        },
      ];

    case 'GROUP_DISCUSSION':
      return [
        {
          selector: '[data-tour="admin-tab-GROUP_DISCUSSION"]',
          title: 'Tab 11: Thảo luận nhóm tương tác (Kiểu Padlet)',
          description:
            'Tạo bảng dán ý tưởng trực tuyến để các nhóm gửi câu trả lời, chụp ảnh sơ đồ giấy, vẽ tay và bình luận chéo ngay trên máy chiếu.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="discussion-btn-create"]',
          title: 'Bước 1: Tạo Bảng Thảo Luận Mới',
          description:
            'Bấm nút đỏ hồng này để tạo bảng thảo luận mới (có thể chọn sẵn các mẫu kịch bản lớp học như Chia nhóm, Phản biện, K–W–L...). Tạo xong hệ thống cấp ngay Mã PIN 6 số cho lớp.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="discussion-layouts"]',
          title: '4 Kiểu bố cục bảng linh hoạt',
          description:
            'Thầy/cô có thể chọn kiểu hiển thị phù hợp bài học:<br/>• <b>Chia Cột Nhóm:</b> Mỗi nhóm 1 cột riêng.<br/>• <b>Tường Gạch:</b> Hiện toàn bộ ý tưởng cả lớp.<br/>• <b>Dòng Tin:</b> Xếp theo thứ tự thời gian.<br/>• <b>Sơ đồ 2D:</b> Kéo thả thẻ và nối mũi tên tư duy.',
          side: 'top',
        },
        {
          selector: '[data-tour="discussion-join-form"]',
          title: 'Mở nhanh một bảng bằng Mã PIN',
          description:
            'Nhập Mã PIN 6 số của bảng thảo luận bất kỳ để mở nhanh vào không gian bảng (hoặc bấm link trải nghiệm bảng mẫu <code>686868</code> ngay bên dưới để xem thử).',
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
