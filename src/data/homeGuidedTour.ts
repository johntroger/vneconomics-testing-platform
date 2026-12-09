import type { GuidedTourStep } from '../utils/guidedTour';

export const HOME_PORTAL_TOUR_ID = 'home_portal';

/**
 * Tour hướng dẫn chi tiết từng nút chức năng ngay trên Trang chủ
 * (viết dễ hiểu cho cả Giảng viên mới lẫn Sinh viên).
 */
export function buildHomePortalTourSteps(): GuidedTourStep[] {
  return [
    {
      title: 'Chào mừng đến VNEconomics Testing 👋',
      description:
        'Đây là cổng vào duy nhất cho cả <b>Sinh viên</b> và <b>Giảng viên</b>. Bấm <b>Tiếp theo →</b> để xem nhanh tác dụng của từng nút, hoặc bấm <b>Bỏ qua</b> bất cứ lúc nào.<div class="vne-tour-tip"><b>Thầy/cô là Giảng viên?</b> Bấm nút màu xanh đậm <b>Giảng viên</b> ở góc trên cùng bên phải để vào khu vực tạo đề, điểm danh và quản lý lớp.</div>',
    },
    {
      selector: '[data-tour="home-exam-card"]',
      title: '1. Khung Vào phòng kiểm tra (Dành cho Sinh viên)',
      description:
        'Sinh viên <b>không cần tạo tài khoản</b>. Chỉ cần nhập <b>Mã phòng thi (6 số)</b> do giảng viên chiếu lên bảng, điền MSSV, Họ tên và Email nhận điểm rồi bấm nút xanh để vào phòng chờ.',
      side: 'right',
      align: 'start',
    },
    {
      selector: '[data-tour="home-btn-attend"]',
      title: '2. Điểm danh QR',
      description:
        'Sinh viên bấm vào đây (hoặc quét mã QR của giảng viên trên màn chiếu) để điểm danh đầu giờ học. Có xác thực vị trí GPS để chống điểm danh hộ.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-passport"]',
      title: '3. Tra cứu điểm',
      description:
        'Sinh viên chỉ cần nhập MSSV để tự xem lại toàn bộ điểm kiểm tra, số buổi đi học/vắng mặt và điểm cộng phát biểu của mình.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-kahoot"]',
      title: '4. Kahoot Live',
      description:
        'Khi giảng viên mở trò chơi thi đấu trắc nghiệm ôn tập trên lớp, sinh viên bấm vào đây và nhập mã PIN để thi đua trả lời nhanh.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-minigame"]',
      title: '5. Minigame lớp học',
      description:
        'Kho trò chơi tương tác cho giảng đường: vòng quay gọi tên ngẫu nhiên, chia nhóm nhanh và các trò chơi dân gian (Kéo co, Rồng rắn, Đua xe...).',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-poll"]',
      title: '6. Quick Poll (Khảo sát nhanh)',
      description:
        'Dùng để tạo hoặc tham gia bình chọn trực tiếp, Đám mây từ (Word Cloud) và khảo sát ý kiến cả lớp trong 30 giây.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-discussion"]',
      title: '7. Thảo luận nhóm',
      description:
        'Không gian bảng ý tưởng cộng tác (kiểu Padlet) để các nhóm đăng bài, gửi ảnh sơ đồ, vẽ tay và phản biện trực tiếp.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-admin"]',
      title: '8. Cổng Giảng viên (Khu vực quản trị)',
      description:
        'Dành riêng cho Giảng viên: tạo học phần, soạn câu hỏi AI/Excel, tạo đề thi ma trận, chiếu QR coi thi Live, điểm danh, sổ điểm và xuất Excel.<div class="vne-tour-tip"><b>Mẹo:</b> Bên trong Cổng Giảng viên cũng có sẵn nút <b>Tour</b> hướng dẫn chi tiết từng nút của tất cả 11 Tab!</div>',
      side: 'bottom',
      align: 'end',
    },
    {
      selector: '[data-tour="home-btn-guide"]',
      title: '9. Sổ tay Hướng dẫn GV',
      description:
        'Mở trang tài liệu hướng dẫn chi tiết từng bước bằng chữ và ví dụ minh họa dành cho Giảng viên.',
      side: 'bottom',
      align: 'center',
    },
    {
      selector: '[data-tour="home-btn-tour"]',
      title: '10. Nút Tour — Xem lại bất cứ lúc nào',
      description:
        'Bất cứ khi nào quên tác dụng của nút nào trên Trang chủ, chỉ cần bấm lại nút <b>Tour</b> này để hệ thống chỉ dẫn lại.',
      side: 'bottom',
      align: 'center',
    },
  ];
}
