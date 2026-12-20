---
trigger: always_on
---

# Quy tắc Tự động Cập nhật Hướng dẫn Tương tác (Spotlight Tour)

Đối tượng sử dụng chính của hệ thống là giảng viên không rành công nghệ. Vì vậy, bất cứ khi nào thêm tính năng mới, tab mới, trang mới hoặc nút thao tác chính mới trên giao diện:
1. **Gắn thuộc tính `data-tour="..."`** vào các nút bấm / khu vực thao tác chính của tính năng mới.
2. **Bổ sung ngay bước hướng dẫn chi tiết** vào kịch bản Spotlight Tour tương ứng:
   - Cổng Giảng viên (`/admin` và các tab con): cập nhật `src/data/adminGuidedTours.ts` (và `src/data/adminGuideRegistry.ts` nếu có tab mới để `AdminTourMenu` tự hiển thị).
   - Cửa sổ popup / modal thao tác mới: gắn `<ModalTourButton />` (`src/components/common/ModalTourButton.tsx`) ngay góc thanh tiêu đề modal và khai báo các bước hướng dẫn từng ô trong `src/data/modalGuidedTours.ts` (chỉ tự bật 1 lần cho tài khoản Demo/khách; giảng viên đã đăng ký chính thức `instructorUser?.role === 'OFFICIAL'` sẽ không tự bật tour mà bấm nút `Tour` khi cần).
   - Trang chủ (`/`): cập nhật `src/data/homeGuidedTour.ts`.
   - Trang độc lập mới (nếu có): tích hợp nút `Tour` dùng chung engine `src/utils/guidedTour.ts` (`runGuidedTour` / `runGuidedTourWhenReady`).
3. **Văn phong hướng dẫn:** Viết rõ ràng, dễ hiểu bằng tiếng Việt phổ thông (tránh thuật ngữ kỹ thuật khó hiểu), nêu cụ thể tác dụng từng nút, có ví dụ minh họa và hộp mẹo (`.vne-tour-tip`) hoặc cảnh báo hay quên (`.vne-tour-warn`) khi cần thiết.
4. **Không làm kẹt tour:** Mọi bước mới phải đảm bảo tương thích với cơ chế tự bỏ qua phần tử ẩn trong `src/utils/guidedTour.ts` và chờ panel `React.lazy` tải xong qua `runGuidedTourWhenReady`.
