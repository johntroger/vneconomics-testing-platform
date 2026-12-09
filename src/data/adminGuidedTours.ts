import { ADMIN_TAB_REGISTRY, type AdminTabId } from './adminGuideRegistry';
import type { GuidedTourStep } from '../utils/guidedTour';

export const ADMIN_OVERVIEW_TOUR_ID = 'admin_overview';

/**
 * Tour tổng quan Cổng Giảng viên (chạy 1 lần đầu hoặc khi giảng viên chọn xem lại).
 */
export function buildAdminOverviewTourSteps(): GuidedTourStep[] {
  return [
    {
      title: 'Chào mừng đến Cổng Giảng viên 👋',
      description:
        'Chỉ mất khoảng 30 giây để nắm nhanh các nút quan trọng nhất trên màn hình này. Bạn có thể bấm <b>Tiếp theo</b> để xem từng nút, hoặc bấm <b>Bỏ qua</b> bất kỳ lúc nào.',
    },
    {
      selector: '[data-tour="admin-course-select"]',
      title: '1. Bộ lọc Học phần (Môn học)',
      description:
        'Chọn môn học bạn đang giảng dạy tại đây. Toàn bộ Ngân hàng câu hỏi, Đề thi và Ca thi bên dưới sẽ tự động lọc theo môn học này.',
      side: 'bottom',
      align: 'start',
    },
    {
      selector: '[data-tour="admin-exam-select"]',
      title: '2. Bộ lọc Đề thi đang làm việc',
      description:
        'Chuyển nhanh giữa các Đề thi / Mã PIN của học phần. Đề đang chọn ở đây sẽ được dùng ngay ở tab <b>Giám sát Live</b> và <b>Thống kê</b>.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="admin-nav-tabs"]',
      title: '3. Thanh 11 Tab nghiệp vụ khép kín',
      description:
        '• <b>Tab 1 → 5</b>: Quy trình thi cử (Học phần → Ngân hàng câu hỏi → Tạo đề → Coi thi Live → Thống kê &amp; Xuất điểm).<br/>• <b>Tab 7 → 11</b>: Tương tác lớp học (Live Game, Điểm danh QR+GPS, Sổ điểm, Chấm thuyết trình, Thảo luận nhóm).',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="admin-tab-BANK"]',
      title: 'Bắt đầu nhanh: Ngân hàng câu hỏi',
      description:
        'Nơi nạp câu hỏi cực nhanh bằng <b>Trợ lý AI</b>, <b>Import Excel</b> hoặc soạn trực tiếp. Mỗi học phần chỉ cần nhập 1 lần để tái sử dụng nhiều học kỳ.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="admin-tab-EXAMS"]',
      title: 'Tạo Đề thi & Xuất Đề Giấy',
      description:
        'Chia ma trận câu hỏi theo từng Chương, cấu hình thời gian/chống gian lận, hoặc xuất đề giấy (.docx) kèm phiếu tô OMR.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="admin-tab-LIVE"]',
      title: 'Mở Ca thi & Giám sát Live',
      description:
        'Chiếu Mã PIN &amp; QR lên máy chiếu cho sinh viên vào phòng thi, bật Phòng chờ điểm danh và theo dõi bài làm theo thời gian thực.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="admin-tour-trigger"]',
      title: 'Xem lại hướng dẫn từng nút bất cứ lúc nào',
      description:
        'Bấm nút <b>Tour</b> này ở bất kỳ Tab nào để hệ thống chỉ dẫn chi tiết tác dụng từng nút bấm trên đúng Tab bạn đang mở. Hoặc bấm <b>Hướng dẫn</b> bên cạnh để xem sổ tay đầy đủ.',
      side: 'bottom',
      align: 'end',
    },
  ];
}

/**
 * Tour chi tiết các nút trên đúng Tab đang mở.
 * Các bước có selector chưa hiển thị trên màn hình sẽ tự động được bỏ qua an toàn.
 */
export function buildAdminTabTourSteps(activeTab: AdminTabId): GuidedTourStep[] {
  const spec = ADMIN_TAB_REGISTRY.find((item) => item.id === activeTab);

  switch (activeTab) {
    case 'COURSES':
      return [
        {
          selector: '[data-tour="admin-tab-COURSES"]',
          title: 'Tab 1: Quản lý Học phần',
          description:
            'Mỗi môn học chỉ cần tạo 1 lần. Ngân hàng câu hỏi và đề thi sẽ được gom gọn theo từng Học phần.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="courses-create-form"]',
          title: 'Tạo Học phần mới',
          description:
            'Nhập <b>Mã học phần</b> (VD: ECO101), <b>Tên học phần</b>, học kỳ và số tín chỉ rồi bấm Tạo để bắt đầu.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="courses-list"]',
          title: 'Danh sách Học phần của bạn',
          description:
            'Bấm chọn một học phần để làm việc, hoặc dùng các nút tắt trên từng thẻ để đi thẳng tới <b>Ngân hàng câu hỏi</b> hay <b>Tạo Đề thi</b>.',
          side: 'top',
        },
      ];

    case 'BANK':
      return [
        {
          selector: '[data-tour="bank-btn-ai"]',
          title: 'Trợ lý AI soạn câu hỏi',
          description:
            'Nhập chủ đề hoặc dán đoạn giáo trình — AI tự sinh bộ câu hỏi trắc nghiệm, điền khuyết, tự luận theo mức độ Dễ / Trung bình / Khó để bạn duyệt và lưu ngay.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-import"]',
          title: 'Import hàng loạt từ Excel',
          description:
            'Kéo thả file <code>.xlsx</code> hoặc copy-paste trực tiếp từ Excel / Google Sheets để nạp hàng trăm câu hỏi chỉ trong vài giây.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-add"]',
          title: 'Thêm câu hỏi lẻ trực tiếp',
          description:
            'Soạn nhanh từng câu hỏi trên web — hỗ trợ cả công thức toán học, câu hỏi biến số động <code>{a}</code> và tự luận chấm theo Rubric.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-chapter"]',
          title: 'Thêm Chương / Chuyên đề',
          description:
            'Tạo khung Chương mới để phân loại câu hỏi rõ ràng, giúp việc chia Ma trận đề ở Tab 3 chính xác hơn.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-tools"]',
          title: 'Tải Excel mẫu & Sao lưu',
          description:
            'Mở menu này để tải file <b>Excel mẫu</b> đúng chuẩn, xuất toàn bộ ngân hàng ra file <code>.xlsx</code> hoặc sao lưu kỹ thuật <code>.JSON</code>.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="bank-btn-livegame"]',
          title: 'Đưa câu hỏi vào Live Game',
          description:
            'Chuyển thẳng các câu hỏi đang lọc thành một phiên ôn tập tương tác (Kahoot / Minigame) ngay trên lớp.',
          side: 'bottom',
        },
      ];

    case 'EXAMS':
      return [
        {
          selector: '[data-tour="exams-btn-create"]',
          title: 'Tạo Đề thi mới',
          description:
            'Khởi tạo một đề thi mới cho học phần đang chọn kèm Mã PIN 6 số. Sau khi tạo, bạn chia số câu theo từng Chương ở bảng Ma trận bên dưới.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="exams-btn-new-shift"]',
          title: 'Mở Ca thi mới từ đề này',
          description:
            'Dạy nhiều lớp cùng 1 môn? Bấm nút này để mở Ca 1, Ca 2, Ca 3 dùng chung đề gốc nhưng có <b>Mã PIN và bảng điểm riêng</b> cho từng lớp.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="exams-btn-clone"]',
          title: 'Nhân bản đề thi',
          description:
            'Sao chép toàn bộ Ma trận chương và cài đặt bảo mật sang một đề thi độc lập mới mà không làm lẫn dữ liệu bài làm cũ.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="exams-btn-preview"]',
          title: 'Xem trước trên điện thoại (Preview Mobile)',
          description:
            'Kiểm tra giao diện đề thi thực tế sinh viên sẽ nhìn thấy trên điện thoại và thử biến số động theo MSSV trước khi mở phòng.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="exams-btn-paper"]',
          title: 'Xuất Đề Giấy đa mã (.docx)',
          description:
            'Trộn ngẫu nhiên nhiều mã đề in ra Word kèm phiếu tô trắc nghiệm OMR để tổ chức thi giấy và chấm tự động bằng Camera.',
          side: 'bottom',
        },
      ];

    case 'LIVE':
      return [
        {
          selector: '[data-tour="live-btn-projector"]',
          title: 'Chiếu Mã PIN & QR lên máy chiếu',
          description:
            'Phóng to Mã PIN 6 số và mã QR toàn màn hình để cả lớp quét điện thoại vào phòng thi trong vài giây.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="live-btn-waiting"]',
          title: 'Chế độ Phòng chờ (Giữ SV chờ phát đề)',
          description:
            'Bật chế độ này để sinh viên vào điểm danh sẵn tại Lobby nhưng chưa thấy đề, đảm bảo cả lớp bắt đầu cùng một thời điểm.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="live-btn-open"]',
          title: 'Phát đề & Mở thi đồng loạt',
          description:
            'Khi cả lớp đã vào đủ, bấm nút này để phát đề cùng lúc cho toàn bộ thí sinh trong ca thi.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="live-btn-new-shift"]',
          title: 'Tạo thêm Ca thi mới',
          description:
            'Mở thêm một ca thi mới dùng lại Đề gốc hiện tại cho lớp tiếp theo mà không ảnh hưởng dữ liệu các ca đã thi.',
          side: 'bottom',
        },
      ];

    default: {
      const actionsHtml =
        spec && spec.actions.length > 0
          ? `<ul style="margin:6px 0 0 16px;padding:0;list-style:disc;">${spec.actions
              .slice(0, 3)
              .map((line) => `<li style="margin-bottom:4px;">${line}</li>`)
              .join('')}</ul>`
          : '';
      return [
        {
          selector: `[data-tour="admin-tab-${activeTab}"]`,
          title: spec ? `${spec.baseLabel} — ${spec.title}` : 'Hướng dẫn Tab hiện tại',
          description: spec
            ? `${spec.summary}${actionsHtml}`
            : 'Bạn đang ở khu vực làm việc của tab hiện tại.',
          side: 'bottom',
        },
        {
          selector: '[data-tour="admin-main-content"]',
          title: 'Khu vực thao tác chính',
          description: spec?.tip
            ? `<b>Mẹo nhanh:</b> ${spec.tip}`
            : 'Thực hiện các thao tác của tab ngay tại đây. Nếu cần xem chi tiết kèm ví dụ minh họa, bấm nút <b>Hướng dẫn</b> ở góc trên.',
          side: 'top',
        },
      ];
    }
  }
}
