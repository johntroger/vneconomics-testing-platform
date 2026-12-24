# Quy tắc Bắt buộc Kiểm tra Link Tồn tại trước khi Đính kèm vào Khóa học LMS

Bất cứ khi nào tạo mới hoặc cập nhật khóa học, tài liệu, cổng dữ liệu (`resourcePortals`), link đọc thêm gắn trong bài giảng (`[Tên nguồn](https://...)` trong `contentText`) hoặc video YouTube (`externalUrl`) trên hệ thống LMS:

1. **Tuyệt đối không gắn link chưa kiểm chứng thực tế:** Không được copy mù URL từ kết quả tìm kiếm hoặc đoán đường dẫn con (ví dụ `/text/00-contents.html`) mà chưa chạy kiểm tra HTTP thực tế.
2. **Kiểm tra HTTP cho mọi link tài liệu & cổng dữ liệu:**
   - Chạy lệnh kiểm tra thực tế (`fetch` theo chuyển hướng `redirect: 'follow'`) và xác nhận mã trạng thái **`200 OK`** (không chấp nhận `404`, `410`, `5xx`).
   - Nếu trang chính phủ / tổ chức quốc tế trả `403` do WAF chặn bot nhưng vẫn mở bình thường trên trình duyệt, cần ghi nhận rõ hoặc ưu tiên URL công khai trả `200 OK`.
3. **Kiểm tra YouTube oEmbed + đối chiếu đúng tiêu đề chương:**
   - Mọi link YouTube (`youtube.com/watch?v=...`) bắt buộc phải kiểm tra qua endpoint chính thức `https://www.youtube.com/oembed?url=<URL>&format=json` trả về **`200 OK`**.
   - Bắt buộc đối chiếu trường `title` trả về từ oEmbed với tên chương để đảm bảo **không bị gắn nhầm hoặc tráo video giữa các chương**.
4. **Cơ chế tự đồng bộ khi sửa link lỗi:**
   - Khi sửa link trong các file seed (`src/data/*LmsSeed.ts`), bắt buộc đồng bộ lại PHP seeder tương ứng (`api/lms_seed_*.php`) và đảm bảo logic idempotent tự cập nhật các bản ghi cũ trên MySQL Plesk & Demo `localStorage`.
