# Chuẩn Chung Thiết Kế Khóa Học Chuyên Sâu VNEconomics LMS (v2.0 — Deep OER)

> Bộ chuẩn này kết hợp mô hình **ACCEES-LMS (Moodle 5.3 LTS + Competency-Based Education)**, cấu trúc **Đề cương học phần đại học Việt Nam** (Tín chỉ, CLO, Rubric, trọng số 20–20–60 hoặc 30–40–30) và **4 lớp Học liệu Mở quốc tế (OER — Open Educational Resources, giấy phép CC-BY / công khai hợp pháp)** để mọi khóa học tự dựng từ đề cương đều đủ chiều sâu cho sinh viên tự học 100%.

---

## 1. Quy ước Định danh & URL Khóa học
- **Đường dẫn cố định:** `/lms/<JOIN_CODE>` (ví dụ: `/lms/MACRO1`, `/lms/MICRO1`, `/lms/FIN201`).
- **Mã lớp (`joinCode`):** 6 ký tự in hoa, ngắn gọn, gợi nhớ môn học, dùng chung cho URL, mã QR chiếu lớp và ghi danh trực tiếp.
- **Giảng viên mặc định cho các khóa học mở:**
  - Tên hiển thị: **`Ban biên tập VNEconomics`**
  - Đơn vị: **`Hệ thống Học tập Mở VNEconomics`**
  - Email liên hệ: **`info.vneconomics@gmail.com`**
- **Chế độ mở (`enrollmentMode`):**
  - `OPEN_CATALOG`: Khóa học mở miễn phí, tự động hiện trên trang `/lms` kèm nút **“Ghi danh miễn phí →”** 1 chạm.
  - `OPEN_CODE`: Lớp ôn tập theo lớp học phần, sinh viên vào bằng mã 6 ký tự hoặc link `/lms/<JOIN_CODE>`.
  - `APPROVAL`: Lớp kín cần giảng viên duyệt.

---

## 2. Nguyên tắc Làm Dày Nội Dung bằng 4 Lớp Nguồn Mở Uy Tín (OER)

Khi nhận một file Đề cương học phần mới (`.docx` hoặc `.pdf`), hệ thống **không chỉ tóm tắt lại mục lục** mà bắt buộc đối chiếu và bổ sung chiều sâu từ 4 lớp nguồn mở hợp pháp:

1. **Giáo trình Đại học Mở (OER Textbooks — CC-BY 4.0):**
   - Kinh tế học: *OpenStax Principles of Macroeconomics / Microeconomics 3e* (Rice University), *CORE Econ — The Economy 2.0*, *MIT OpenCourseWare (14.01 / 14.02)*.
   - Quản trị, Tài chính, Marketing, Thống kê, Công nghệ: *OpenStax*, *LibreTexts*, *Open Textbook Library*, *Saylor Academy*.
   - Dùng để biên soạn lại bài giảng tiếng Việt chuyên sâu kèm **Ví dụ tính toán có lời giải từng bước (Worked Examples)**, **Góc nhìn Việt Nam & Kinh tế số**, **Lỗi hay gặp khi đi thi**, và **Link đọc mở rộng bản gốc** (không sao chép sách thương mại có bản quyền).
2. **Video YouTube học thuật nhúng trực tiếp vào từng chương:**
   - Chọn lọc và xác minh link còn sống từ các kênh chuẩn đại học (*Marginal Revolution University*, *Crash Course*, *Khan Academy*, *MIT OCW* hoặc kênh giảng dạy đại học uy tín tại Việt Nam) và gắn vào `externalUrl` của từng bài `ARTICLE` / `VIDEO`.
3. **Kho dữ liệu & Tình huống thực tế (`resourcePortals`):**
   - Gắn 5–8 cổng dữ liệu/giáo trình mở theo danh mục (*Số liệu VN*, *Tiền tệ*, *Quốc tế*, *Giáo trình OER*) để sinh viên dùng số liệu thật (GSO, SBV, World Bank, IMF, FRED...) khi làm Bài tập.
4. **Ngân hàng ôn luyện dày dặn & Phòng thi tính giờ:**
   - **Flashcards:** Tối thiểu 6 thẻ/chương ở **tất cả các chương**.
   - **Practice Quiz:** Tối thiểu 6–8 câu/chương (phân bổ 3 mức *Nhận biết → Thông hiểu → Tính toán/Vận dụng*) chạy trong **phòng thi tập trung toàn màn hình có đếm ngược (`timeLimitMinutes`)**; Đề tổng hợp cuối kỳ tối thiểu 12–15 câu bao phủ toàn bộ CLOs.

---

## 3. Cấu trúc Khối Tổng quan (`Syllabus` + `TOPIC 0: Tổng quan & Định hướng`)

1. **Metadata Strip & Điều kiện đạt chuẩn:** Mã lớp (`#MACRO1`), Giảng viên (`Ban biên tập VNEconomics`), Số tín chỉ & Tổng giờ, Điều kiện cấp Chứng nhận PDF + QR (`≥ 80%` hoàn thành & điểm tổng kết `≥ 4.0/10`).
2. **Tuyến dự án xuyên suốt học kỳ (`capstoneScenario`):** Một kịch bản thực tế nối liền tất cả Bài tập trong học kỳ, kèm danh sách sản phẩm đầu ra cụ thể.
3. **Chuẩn đầu ra (`CLOs`), Trọng số điểm & Kho Học liệu Mở (`resourcePortals`).**
4. **Module 0 (`*_m00` — `INTRODUCTION`):**
   - `ARTICLE`: Hướng dẫn lộ trình học theo tuần, phương pháp tự học 4 bước & quy chế điểm.
   - `DOCUMENT` (Link-only): Liên kết cổng số liệu / giáo trình mở chính thức (không upload file tài liệu nặng lên máy chủ).

---

## 4. Vòng lặp Học liệu Chuẩn cho Mỗi Chương (`TOPIC 01 .. TOPIC N`)

| Thứ tự | Loại hoạt động (`itemType`) | Vai trò sư phạm | Tiêu chuẩn v2.0 |
| :---: | :--- | :--- | :--- |
| 1 | `ARTICLE` (+ nhúng YouTube) | **Bài giảng chuyên sâu + Video** | Nhúng 1 video YouTube học thuật đã xác minh + lý thuyết chuẩn KaTeX + **1 Ví dụ tính toán có lời giải từng bước** + **Góc nhìn Việt Nam/Kinh tế số** + **Lỗi hay gặp khi thi** + **Nguồn OER đọc thêm** |
| 2 | `DOCUMENT` *(tùy chọn)* | **Tài liệu & Kho dữ liệu** | Chỉ gắn link ngoài (OpenStax, CORE Econ, GSO, IMF, Drive...) — không upload file trực tiếp |
| 3 | `FLASHCARDS` | **Ghi nhớ chủ động** | **6–8 thẻ/chương** ở tất cả các chương (khái niệm, công thức, bẫy trắc nghiệm) |
| 4 | `PRACTICE_QUIZ` | **Kiểm tra nhanh tính giờ** | **6–8 câu/chương** (3 mức nhận thức) mở sang **phòng thi toàn màn hình có đếm ngược (`timeLimitMinutes`)**, gắn cờ xem lại, tự nộp khi hết giờ & lưu Sổ câu sai |
| 5 | `ASSIGNMENT` *(các mốc đánh giá)* | **Bài tập vận dụng Rubric** | Gắn vào *Dự án xuyên suốt*, nộp link (Google Docs/Canva/Drive), bắt buộc có mảng `rubric` (tổng 100%) hiển thị trước khi nộp |
| 6 | `H5P` *(tùy chọn nâng cao)* | **Tương tác đa phương tiện** | Nhúng link `h5p.org` miễn phí hoặc upload gói `.h5p` lên Cloudflare R2 (tài khoản Premium) |

---

## 5. Checklist 8 Bước Quy Đổi Đề Cương Mới → Khóa Học Chuẩn v2.0

1. Trích xuất **Metadata**, **CLOs**, **Lịch trình theo tuần**, **Trọng số điểm** & **Rubric** từ Đề cương `.docx`/`.pdf`.
2. Chọn **Mã lớp 6 ký tự (`joinCode`)** duy nhất để làm URL cố định `/lms/<JOIN_CODE>`.
3. Tìm & xác minh **Giáo trình Mở OER** (OpenStax / CORE Econ / MIT OCW / LibreTexts) + **Video YouTube học thuật còn sống** cho từng chương. **Bắt buộc chạy kiểm tra thực tế HTTP `200 OK` cho mọi URL và kiểm tra YouTube `oEmbed` (`200 OK` + khớp đúng tiêu đề chương) trước khi đính kèm.**
4. Thiết kế **Dự án xuyên suốt (`capstoneScenario`)** và **6–8 Cổng dữ liệu & OER (`resourcePortals`)**.
5. Tạo **Topic 0 (`*_m00`)** gồm Bài hướng dẫn lộ trình + Link kho dữ liệu/giáo trình mở chính.
6. Biên soạn đầy đủ **Topic 1..N** (mỗi chương đều có: Bài giảng sâu + Video YouTube + Worked Example + 6–8 Flashcards + 6–8 câu Quiz tính giờ).
7. Thiết kế **1–2 Bài tập vận dụng (`ASSIGNMENT`)** có mảng `rubric` cấu trúc (tổng 100%) bám sát Đề cương.
8. Thêm **Đề Ôn tập Tổng hợp Cuối kỳ (≥ 12–15 câu tính giờ)** ở chương cuối, viết seeder idempotent (PHP + TypeScript fallback) và unit test xác minh đạt chuẩn v2.0.
