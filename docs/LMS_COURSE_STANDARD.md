# Hồ Sơ Biên Tập & Chuẩn Thiết Kế Khóa Học VNEconomics LMS (v2.1 — Deep OER & Rich Academic Formatting)

> Bộ chuẩn này kết hợp mô hình **ACCEES-LMS (Moodle 5.3 LTS + Competency-Based Education)**, cấu trúc **Đề cương học phần đại học Việt Nam** (Tín chỉ, CLO, Rubric, trọng số 20–20–60 hoặc 30–40–30), **4 lớp Học liệu Mở quốc tế (OER — giấy phép CC-BY / công khai hợp pháp)** và **Chuẩn Trình bày Học thuật Rich Markdown + KaTeX** để mọi khóa học biên tập từ đề cương đều đẹp như giáo trình số quốc tế và đủ chiều sâu cho sinh viên tự học 100%.

---

## 1. Quy ước Định danh & URL Khóa học
- **Đường dẫn cố định:** `/lms/<JOIN_CODE>` (ví dụ: `/lms/MACRO1`, `/lms/MICRO1`, `/lms/STAT01`).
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
   - Quản trị, Tài chính, Marketing, Thống kê, Công nghệ: *OpenStax* (*Introductory Business Statistics 2e*...), *LibreTexts*, *Open Textbook Library*, *Saylor Academy*.
   - Dùng để biên soạn lại bài giảng tiếng Việt chuyên sâu kèm **Ví dụ tính toán có lời giải từng bước (Worked Examples)**, **Góc nhìn Việt Nam & Kinh tế số**, **Lỗi hay gặp khi đi thi**, và **Link đọc mở rộng bản gốc gắn trực tiếp trong bài** (không sao chép sách thương mại có bản quyền).
2. **Video YouTube học thuật nhúng trực tiếp vào từng chương:**
   - Chọn lọc và xác minh link còn sống (`oEmbed 200 OK` + khớp đúng nội dung chương) từ các kênh chuẩn đại học (*Marginal Revolution University*, *Crash Course*, *Khan Academy*, *Jacob Clifford*, *StatQuest*, *MIT OCW*...) và gắn vào `externalUrl` của từng bài `ARTICLE` / `VIDEO`.
3. **Kho dữ liệu & Tình huống thực tế (`resourcePortals`):**
   - Gắn 5–8 cổng dữ liệu/giáo trình mở theo danh mục (*Số liệu VN*, *Tiền tệ*, *Quốc tế*, *Giáo trình OER*) để sinh viên dùng số liệu thật (GSO, SBV, World Bank, IMF, FRED, VCC...) khi làm Bài tập.
4. **Ngân hàng ôn luyện dày dặn & Phòng thi tính giờ:**
   - **Flashcards:** Tối thiểu 6 thẻ/chương ở **tất cả các chương**.
   - **Practice Quiz:** Tối thiểu 6–8 câu/chương (phân bổ 3 mức *Nhận biết → Thông hiểu → Tính toán/Vận dụng*) chạy trong **phòng thi tập trung toàn màn hình có đếm ngược (`timeLimitMinutes`)**; Đề tổng hợp cuối kỳ tối thiểu 12–15 câu bao phủ toàn bộ CLOs.

---

## 3. Chuẩn Trình bày & Định dạng Nội dung Bài giảng (Rich Academic Formatting — v2.1)

Trình hiển thị `LmsRichContent` trên cổng `/lms` hỗ trợ **Rich Markdown + Callout Boxes + Bảng so sánh + Link đọc thêm an toàn + KaTeX**. Khi biên tập nội dung `contentText` cho `ARTICLE`, `VIDEO`, `ASSIGNMENT`, `DOCUMENT` và `H5P`, **bắt buộc áp dụng hệ thống định dạng chuẩn dưới đây** để tránh khối chữ thuần đơn điệu:

### 3.1. Bảng cú pháp chuẩn được hỗ trợ

| Thành phần trình bày | Cú pháp soạn thảo | Mục đích sư phạm & Khi nào dùng |
| :--- | :--- | :--- |
| **Tiêu đề mục chính** | `## 1. Tên mục lớn` | Chia bài giảng thành các phần rõ ràng (hiển thị kèm thanh nhấn màu chàm) |
| **Tiêu đề mục nhỏ** | `### 1.1. Khái niệm` | Phân cấp ý nhỏ trong một mục lý thuyết dài |
| **In đậm khái niệm** | `**Chi phí cơ hội**` | Nhấn mạnh thuật ngữ trọng tâm, quy tắc tối ưu hóa, từ khóa ra thi |
| **In nghiêng thuật ngữ Anh / nhấn giọng** | `*Opportunity Cost*` | Ghi thuật ngữ tiếng Anh học thuật, tên sách/giáo trình, nhấn sắc thái |
| **Mã / ký hiệu ngắn** | `` `Excel =NORM.S.DIST()` `` | Ghi tên hàm Excel/SPSS/Python, mã chỉ số hoặc ký hiệu lệnh |
| **Trích dẫn kinh điển** | `> "Câu trích dẫn..." — Tác giả` | Mở đầu chương bằng định nghĩa kinh điển hoặc phát biểu học thuật nổi bật |
| **Hộp Ví dụ tính toán** | `> [!EXAMPLE] Tiêu đề ví dụ` + các dòng `> ...` | Đóng khung xanh dương cho **Worked Example có lời giải từng bước** |
| **Hộp Mẹo & Góc nhìn VN** | `> [!TIP] Góc nhìn Việt Nam & Kinh tế số` + các dòng `> ...` | Đóng khung xanh lá cho liên hệ thực tiễn Việt Nam / chuyển đổi số |
| **Hộp Cảnh báo lỗi thi** | `> [!WARNING] Lỗi hay gặp khi đi thi` + các dòng `> ...` | Đóng khung vàng cam nổi bật giúp sinh viên tránh bẫy trắc nghiệm |
| **Hộp Ghi chú học thuật** | `> [!NOTE] Ghi chú` + các dòng `> ...` | Đóng khung chàm cho lưu ý giả định mô hình hoặc phạm vi áp dụng |
| **Danh sách gạch đầu dòng / đánh số** | `- Ý 1` hoặc `1. Bước 1` | Tách ý rõ ràng; không viết đoạn văn quá 4–5 dòng liền mạch |
| **Bảng so sánh** | `\| Tiêu chí \| Mô hình A \| Mô hình B \|` | So sánh cấu trúc thị trường, chính sách, phân phối xác suất... |
| **Link đọc thêm trực tiếp trong bài** | `[OpenStax Ch. 2 — Choice in a World of Scarcity](https://...)` | Gắn link OER / dữ liệu mở trực tiếp để sinh viên bấm mở sang tab mới đọc sâu |
| **Công thức Toán (KaTeX)** | Inline `$Q_d = a - bP$` hoặc Block `$$E_d = \frac{\%\Delta Q}{\%\Delta P}$$` | Giữ nguyên vẹn ký hiệu toán học (`_`, `*`, `\frac`, `\sum`, `\sigma`...) |
| **Đường kẻ phân tách** | `---` | Tách phần lý thuyết và phần nguồn đọc thêm cuối bài |

### 3.2. Quy tắc Bắt buộc về Link Đọc Thêm gắn trong Bài giảng
1. **Chỉ dùng nguồn uy tín & mở (OER / Cơ quan thống kê / Đại học / Tài liệu công khai):** OpenStax, CORE Econ, MIT OCW, Khan Academy, World Bank, IMF, FRED, GSO, SBV, VCC...
2. **Xác minh thực tế trước khi lưu (theo `.agents/rules/lms-link-verification.md`):** Mọi link `[Tên nguồn](https://...)` gắn trong `contentText` đều phải được kiểm tra HTTP `200 OK` còn sống, không trả 404/5xx.
3. **Anchor text rõ nghĩa:** Không viết `[bấm vào đây](...)` hoặc dán URL trần dài ngoằng; hãy viết tên nguồn cụ thể (VD: `[OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e)`).
4. **An toàn XSS:** Trình hiển thị chỉ cho phép `https://`, `http://`, `mailto:` và tự động mở tab mới (`target="_blank" rel="noopener noreferrer"`).

### 3.3. Khuôn mẫu Chuẩn cho 1 Bài giảng (`ARTICLE`) v2.1

```markdown
> *"Kinh tế học là khoa học nghiên cứu cách xã hội quản lý các nguồn lực khan hiếm."* — **N. Gregory Mankiw**

## 1. Khái niệm cốt lõi & Quy luật nền tảng
- **Chi phí cơ hội** (*Opportunity Cost*): Giá trị của phương án tốt nhất bị bỏ qua khi đưa ra một lựa chọn.
- **Nguyên lý tư duy cận biên**: Chủ thể lý trí hành động khi lợi ích biên lớn hơn hoặc bằng chi phí biên ($MB \ge MC$).

## 2. So sánh nhanh (nếu chương có phân loại)
| Tiêu chí | Kinh tế Thực chứng (*Positive*) | Kinh tế Chuẩn tắc (*Normative*) |
| :--- | :--- | :--- |
| Bản chất | Mô tả khách quan *"là gì"* | Nhận định giá trị *"nên là gì"* |
| Kiểm chứng | Kiểm chứng được bằng số liệu | Phụ thuộc quan điểm & mục tiêu chính sách |

> [!EXAMPLE] Ví dụ tính toán có lời giải (Worked Example)
> Một xưởng may trong 1 ngày chọn **A (100 áo, 0 quần)** hoặc **B (70 áo, 15 quần)**.
> - Để tăng thêm $15$ quần, xưởng hy sinh $100 - 70 = 30$ áo.
> - Chi phí cơ hội của 1 chiếc quần là: $\frac{30}{15} = 2$ chiếc áo.

> [!TIP] Góc nhìn Việt Nam & Kinh tế số
> Chuyển đổi số và ứng dụng AI giúp dịch chuyển đường PPF ra bên ngoài, nâng cao năng suất lao động trên cùng quy mô vốn và nhân lực.

> [!WARNING] Lỗi hay gặp khi đi thi
> Rất nhiều sinh viên nhầm điểm nằm **bên trong** đường PPF là *"bất khả thi"* — thực tế đó là điểm **khả thi nhưng chưa hiệu quả** (còn nguồn lực nhàn rỗi).

---

### Nguồn học liệu mở đọc thêm (OER)
- Giáo trình gốc: [OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e) — *Chapter 1 & 2*.
- Sách tương tác: [CORE Econ 2.0 — Microeconomics](https://books.core-econ.org/the-economy/microeconomics/).
```

---

## 4. Cấu trúc Khối Tổng quan (`Syllabus` + `TOPIC 0: Tổng quan & Định hướng`)

1. **Metadata Strip & Điều kiện đạt chuẩn:** Mã lớp (`#MACRO1`), Giảng viên (`Ban biên tập VNEconomics`), Số tín chỉ & Tổng giờ, Điều kiện cấp Chứng nhận PDF + QR (`≥ 80%` hoàn thành & điểm tổng kết `≥ 4.0/10`).
2. **Tuyến dự án xuyên suốt học kỳ (`capstoneScenario`):** Một kịch bản thực tế nối liền tất cả Bài tập trong học kỳ, kèm danh sách sản phẩm đầu ra cụ thể.
3. **Chuẩn đầu ra (`CLOs`), Trọng số điểm & Kho Học liệu Mở (`resourcePortals`).**
4. **Module 0 (`*_m00` — `INTRODUCTION`):**
   - `ARTICLE`: Hướng dẫn lộ trình học theo tuần, phương pháp tự học 4 bước & quy chế điểm (trình bày bằng Rich Markdown).
   - `DOCUMENT` (Link-only): Liên kết cổng số liệu / giáo trình mở chính thức (không upload file tài liệu nặng lên máy chủ).

---

## 5. Vòng lặp Học liệu Chuẩn cho Mỗi Chương (`TOPIC 01 .. TOPIC N`)

| Thứ tự | Loại hoạt động (`itemType`) | Vai trò sư phạm | Tiêu chuẩn v2.1 |
| :---: | :--- | :--- | :--- |
| 1 | `ARTICLE` (+ nhúng YouTube) | **Bài giảng chuyên sâu + Video** | Nhúng 1 video YouTube học thuật đã xác minh + trình bày **Rich Markdown** (`##`, `**bold**`, `*italic*`, `> trích dẫn`, `> [!EXAMPLE]`, `> [!TIP]`, `> [!WARNING]`) + công thức KaTeX + **link đọc thêm OER đã kiểm tra 200 OK** |
| 2 | `DOCUMENT` *(tùy chọn)* | **Tài liệu & Kho dữ liệu** | Chỉ gắn link ngoài (OpenStax, CORE Econ, GSO, IMF, Drive...) — không upload file trực tiếp |
| 3 | `FLASHCARDS` | **Ghi nhớ chủ động** | **6–8 thẻ/chương** ở tất cả các chương (khái niệm, công thức, bẫy trắc nghiệm) |
| 4 | `PRACTICE_QUIZ` | **Kiểm tra nhanh tính giờ** | **6–8 câu/chương** (3 mức nhận thức) mở sang **phòng thi toàn màn hình có đếm ngược (`timeLimitMinutes`)**, gắn cờ xem lại, tự nộp khi hết giờ & lưu Sổ câu sai |
| 5 | `ASSIGNMENT` *(các mốc đánh giá)* | **Bài tập vận dụng Rubric** | Gắn vào *Dự án xuyên suốt*, nộp link (Google Docs/Canva/Drive), bắt buộc có mảng `rubric` (tổng 100%) hiển thị trước khi nộp |
| 6 | `H5P` *(tùy chọn nâng cao)* | **Tương tác đa phương tiện** | Nhúng link `h5p.org` miễn phí hoặc upload gói `.h5p` lên Cloudflare R2 (tài khoản Premium) |

---

## 6. Checklist 9 Bước Quy Đổi Đề Cương Mới → Khóa Học Chuẩn v2.1

1. Trích xuất **Metadata**, **CLOs**, **Lịch trình theo tuần**, **Trọng số điểm** & **Rubric** từ Đề cương `.docx`/`.pdf`.
2. Chọn **Mã lớp 6 ký tự (`joinCode`)** duy nhất để làm URL cố định `/lms/<JOIN_CODE>`.
3. Tìm & xác minh **Giáo trình Mở OER** (OpenStax / CORE Econ / MIT OCW / LibreTexts) + **Video YouTube học thuật còn sống** cho từng chương. **Bắt buộc chạy kiểm tra thực tế HTTP `200 OK` cho mọi URL (bao gồm cả link inline trong bài giảng) và kiểm tra YouTube `oEmbed` (`200 OK` + khớp đúng tiêu đề chương) trước khi đính kèm.**
4. Thiết kế **Dự án xuyên suốt (`capstoneScenario`)** và **6–8 Cổng dữ liệu & OER (`resourcePortals`)**.
5. Tạo **Topic 0 (`*_m00`)** gồm Bài hướng dẫn lộ trình (định dạng Rich Markdown) + Link kho dữ liệu/giáo trình mở chính.
6. Biên soạn đầy đủ **Topic 1..N** theo **Khuôn mẫu v2.1** (mỗi chương đều có: Bài giảng Rich Markdown với in đậm, in nghiêng, trích dẫn, hộp `[!EXAMPLE]` / `[!TIP]` / `[!WARNING]`, link đọc thêm đã xác minh + Video YouTube + 6–8 Flashcards + 6–8 câu Quiz tính giờ).
7. Thiết kế **1–2 Bài tập vận dụng (`ASSIGNMENT`)** trình bày rõ yêu cầu bằng Rich Markdown kèm mảng `rubric` cấu trúc (tổng 100%) bám sát Đề cương.
8. Thêm **Đề Ôn tập Tổng hợp Cuối kỳ (≥ 12–15 câu tính giờ)** ở chương cuối, viết seeder idempotent (PHP + TypeScript fallback) và unit test xác minh đạt chuẩn v2.1.
9. Kiểm tra hiển thị thực tế trên `LmsRichContent` (không lỗi công thức KaTeX, không lộ cú pháp thừa, mọi link bấm mở được).
