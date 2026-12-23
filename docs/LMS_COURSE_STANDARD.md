# Chuẩn Chung Thiết Kế Khóa Học VNEconomics LMS (v1.0)

> Bộ chuẩn này được xây dựng dựa trên mô hình **ACCEES-LMS (Moodle 5.3 LTS + Competency-Based Education)** kết hợp cấu trúc **Đề cương học phần đại học Việt Nam** (Tín chỉ, CLO, Rubric, trọng số 20–20–60 hoặc 30–40–30). Mọi đề cương `.docx` / `.pdf` đưa vào hệ thống sau này đều được chuẩn hóa theo đúng khung này để đảm bảo đồng bộ chất lượng, dễ học và dễ bảo trì.

---

## 1. Quy ước Định danh & URL Khóa học
- **Đường dẫn cố định:** `/lms/<JOIN_CODE>` (ví dụ: `/lms/MACRO1`, `/lms/MICRO1`, `/lms/FIN201`).
- **Mã lớp (`joinCode`):** 6 ký tự in hoa, ngắn gọn, gợi nhớ môn học, dùng chung cho URL, mã QR chiếu lớp và ghi danh trực tiếp.
- **Chế độ mở (`enrollmentMode`):**
  - `OPEN_CATALOG`: Khóa học mở miễn phí, tự động hiện trên trang `/lms` kèm nút **“Ghi danh miễn phí →”** 1 chạm.
  - `OPEN_CODE`: Lớp ôn tập theo lớp học phần, sinh viên vào bằng mã 6 ký tự hoặc link `/lms/<JOIN_CODE>`.
  - `APPROVAL`: Lớp kín cần giảng viên duyệt.

---

## 2. Cấu trúc Khối Tổng quan (`Syllabus` + `TOPIC 0: Tổng quan & Định hướng`)

Mọi khóa học chuẩn bắt buộc có **3 thành phần tổng quan** hiển thị ngay trên đầu khóa học (học hỏi từ ACCEES-LMS):

1. **Metadata Strip & Điều kiện đạt chuẩn:**
   - Mã lớp (`#MACRO1`), Giảng viên mặc định của các khóa học mở (**`Ban biên tập VNEconomics`** — `Hệ thống Học tập Mở VNEconomics`, email **`info.vneconomics@gmail.com`**), Số tín chỉ & Tổng giờ (Lý thuyết + Tự học), Điều kiện cấp Chứng nhận PDF + QR (ví dụ: Hoàn thành `≥ 80%` hoạt động & Điểm tổng kết `≥ 4.0/10`).
2. **Tuyến dự án xuyên suốt học kỳ (`capstoneScenario` — học từ *"One Real Scenario"* của ACCEES-LMS):**
   - Một bối cảnh thực tế duy nhất xuyên suốt toàn bộ các bài tập trong học kỳ (ví dụ với Kinh tế Vĩ mô: *“Hồ sơ theo dõi 1 nền kinh tế thực tế: Việt Nam 2024–2026”*).
   - Liệt kê rõ 3–4 sản phẩm đầu ra cụ thể mà sinh viên sẽ tích lũy qua từng chương.
3. **Chuẩn đầu ra (`CLOs`), Trọng số điểm & Kho Dữ liệu chuẩn (`resourcePortals`):**
   - Danh sách `CLO1..CLOn` đầy đủ theo Đề cương học phần.
   - Bảng trọng số điểm (`quizPercent` / `assignmentPercent` / `completionPercent`) tổng bằng `100%`.
   - Kho liên kết dữ liệu/tài liệu uy tín gắn theo nhóm phân loại (pill chips màu theo danh mục: *Số liệu VN*, *Ngân hàng TW*, *Dữ liệu Quốc tế*, *Giáo trình mở*).
4. **Module 0 (`INTRODUCTION / Tổng quan & Định hướng học tập`):**
   - `ARTICLE`: Hướng dẫn lộ trình học theo tuần, chiến lược tự học & quy chế điểm.
   - `DOCUMENT` (Link-only): Liên kết cổng dữ liệu / giáo trình mở chính thức (không upload file nặng lên web).

---

## 3. Vòng lặp Học liệu Chuẩn cho Mỗi Chương (`TOPIC 01 .. TOPIC N`)

Mỗi chương trong đề cương được triển khai thành **1 Tile chủ đề** (có vòng tròn `%` tiến độ) chứa bộ hoạt động theo đúng thứ tự sư phạm:

| Thứ tự | Loại hoạt động (`itemType`) | Vai trò sư phạm | Tiêu chuẩn tối thiểu |
| :---: | :--- | :--- | :--- |
| 1 | `ARTICLE` (có thể nhúng YouTube) | **Bài giảng trọng tâm** | Tóm tắt lý thuyết súc tích, công thức toán chuẩn KaTeX (`$...$`, `$$...$$`), ví dụ thực tế Việt Nam/Kinh tế số |
| 2 | `DOCUMENT` *(tùy chọn)* | **Tài liệu & Kho dữ liệu** | Chỉ gắn link ngoài (Google Drive, GSO, IMF, World Bank, Slides) — tuyệt đối không upload file tài liệu trực tiếp |
| 3 | `FLASHCARDS` | **Ghi nhớ chủ động** | 4–6 thẻ lật mặt trước/sau ôn khái niệm, công thức hay ra thi |
| 4 | `PRACTICE_QUIZ` | **Kiểm tra nhanh tính giờ** | 4–6 câu trắc nghiệm / điền khuyết mở sang **phòng thi tập trung toàn màn hình có đếm ngược (`timeLimitMinutes`)**, bảng điều hướng câu hỏi, gắn cờ xem lại, tự nộp khi hết giờ, chấm ngay & lưu câu sai vào Sổ câu sai |
| 5 | `ASSIGNMENT` *(ở các mốc đánh giá)* | **Bài tập vận dụng Rubric** | Gắn vào *Dự án xuyên suốt*, nộp link (Google Docs/Canva/Drive), bắt buộc có **bảng `rubric` cấu trúc** hiển thị trước khi nộp |
| 6 | `H5P` *(tùy chọn nâng cao)* | **Tương tác đa phương tiện** | Nhúng link `h5p.org` miễn phí hoặc upload gói `.h5p` lên Cloudflare R2 (tài khoản Premium) |

---

## 4. Chương Kết thúc & Đánh giá Tổng hợp (Capstone)
- **Đề Ôn tập Tổng hợp Cuối kỳ (`PRACTICE_QUIZ`):** Tối thiểu 10 câu hỏi bao phủ toàn bộ các chương & CLOs, bật `shuffleQuestions: true`, phản ánh đúng trọng số thi cuối kỳ trong đề cương.
- **Chứng nhận hoàn thành (`LmsCertificateModal`):** Cấp tự động dưới dạng PDF + Mã xác thực QR khi đạt đủ 2 ngưỡng (`certificateMinCompletion` và `certificateMinScore10`).

---

## 5. Checklist 8 Bước Quy Đổi Đề Cương Mới → Khóa Học LMS

Khi người dùng cung cấp một file Đề cương học phần mới (`.docx` hoặc `.pdf`), thực hiện lần lượt:
1. Trích xuất **Metadata**: Tên học phần, Mã HP, Khoa/Ngành, Số tín chỉ, Phân bổ giờ, Giảng viên, Trọng số đánh giá, Ngưỡng đạt.
2. Trích xuất toàn bộ **Chuẩn đầu ra (`CLO1..CLOn`)** và **Lịch trình theo tuần (`weeklySchedule`)**.
3. Chọn **Mã lớp 6 ký tự (`joinCode`)** duy nhất để làm URL cố định `/lms/<JOIN_CODE>` (vd: `MICRO1`, `STAT01`).
4. Thiết kế **Dự án xuyên suốt (`capstoneScenario`)** và **4–5 Cổng dữ liệu uy tín (`resourcePortals`)** đặc thù cho môn học.
5. Tạo **Topic 0 (`Tổng quan & Định hướng`)** gồm Bài hướng dẫn lộ trình + Link kho dữ liệu chính.
6. Xây dựng đầy đủ **Topic 1..N** tương ứng từng chương của Đề cương (mỗi chương gồm Bài giảng KaTeX + Flashcards/Tài liệu + Quiz chấm ngay).
7. Thiết kế **1–2 Bài tập vận dụng (`ASSIGNMENT`)** có mảng `rubric` chi tiết (tổng trọng số `100%`) bám sát thang đánh giá của Đề cương.
8. Thêm **Đề Ôn tập Tổng hợp Cuối kỳ** (≥ 10 câu) ở chương cuối, viết seeder idempotent (PHP + TypeScript fallback) và unit test xác minh đạt chuẩn v1.0.
