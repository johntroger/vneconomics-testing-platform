import type { GuidedTourStep } from '../utils/guidedTour';

export const HOME_PORTAL_TOUR_ID = 'home_portal';

/**
 * Tour hướng dẫn các nút chức năng chính ngay trên Trang chủ.
 */
export function buildHomePortalTourSteps(): GuidedTourStep[] {
  return [
    {
      title: 'Chào mừng đến VNEconomics Testing 👋',
      description:
        'Hệ thống Khảo thí &amp; Tương tác Lớp học Trực tuyến. Bấm <b>Tiếp theo</b> để xem nhanh tác dụng từng nút trên Trang chủ, hoặc bấm <b>Bỏ qua</b> bất kỳ lúc nào.',
    },
    {
      selector: '[data-tour="home-exam-card"]',
      title: 'Khung Vào phòng kiểm tra (Sinh viên)',
      description:
        'Sinh viên chỉ cần nhập <b>Mã phòng thi (6 số)</b>, MSSV, Họ tên và Email để vào làm bài ngay — không cần đăng ký tài khoản.',
      side: 'right',
      align: 'start',
    },
    {
      selector: '[data-tour="home-btn-attend"]',
      title: 'Điểm danh QR',
      description:
        'Dùng để quét mã QR hoặc nhập PIN điểm danh đầu giờ học (hỗ trợ xác thực vị trí GPS chống điểm danh hộ).',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-passport"]',
      title: 'Tra cứu điểm',
      description:
        'Sinh viên tra cứu lại điểm thi, điểm chuyên cần và điểm cộng phát biểu của mình theo MSSV.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-kahoot"]',
      title: 'Kahoot Live',
      description:
        'Nhập mã PIN để tham gia đấu trường trắc nghiệm trực tiếp trên lớp với bảng xếp hạng theo thời gian thực.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-minigame"]',
      title: 'Minigame lớp học',
      description:
        'Vòng quay gọi tên ngẫu nhiên, chia nhóm và các trò chơi tương tác (Kéo co, Rồng rắn, Đua xe...) dùng cho lớp học.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-poll"]',
      title: 'Quick Poll (Khảo sát nhanh)',
      description:
        'Tạo hoặc tham gia bình chọn trực tiếp, Word Cloud, thang điểm đánh giá ngay trong buổi học.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-discussion"]',
      title: 'Thảo luận nhóm',
      description:
        'Không gian bảng ý tưởng cộng tác (kiểu Padlet) cho các nhóm đăng bài, vẽ sơ đồ và bình chọn.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-admin"]',
      title: 'Cổng Giảng viên',
      description:
        'Khu vực dành cho Giảng viên: tạo học phần, soạn câu hỏi AI/Excel, tạo đề thi, giám sát Live, chấm điểm &amp; xuất báo cáo.',
      side: 'bottom',
      align: 'end',
    },
    {
      selector: '[data-tour="home-btn-guide"]',
      title: 'Sổ tay Hướng dẫn GV',
      description:
        'Mở tài liệu hướng dẫn chi tiết từng bước kèm ví dụ minh họa cho Giảng viên.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-tour"]',
      title: 'Xem lại hướng dẫn bất cứ lúc nào',
      description:
        'Bấm nút <b>Tour</b> này mỗi khi bạn muốn hệ thống chỉ dẫn lại tác dụng của từng nút trên Trang chủ.',
      side: 'bottom',
      align: 'center',
    },
  ];
}
