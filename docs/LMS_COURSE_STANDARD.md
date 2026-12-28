# Hồ Sơ Biên Tập & Chuẩn Thiết Kế Khóa Học VNEconomics LMS (v2.2)

> Bộ chuẩn này kết hợp mô hình **ACCEES-LMS (Moodle 5.3 LTS + Competency-Based Education)**, cấu trúc **Đề cương học phần đại học Việt Nam** (Tín chỉ, CLO, Rubric, trọng số 20–20–60 hoặc 30–40–30), **4 lớp Học liệu Mở quốc tế (OER — giấy phép CC-BY / công khai hợp pháp)** và **Chuẩn Trình bày Học thuật Rich Markdown + KaTeX** để mọi khóa học biên tập từ đề cương đều đẹp như giáo trình số quốc tế và đủ chiều sâu cho sinh viên tự học 100%.

> **Thay đổi so với v2.1**
> 1. Độ sâu tối thiểu của bài giảng (Mục 5.1)
> 2. Ma trận CLO và mức nhận thức cho từng câu hỏi (Mục 5.2)
> 3. Quy định dùng AI và liêm chính học thuật (Mục 6)
> 4. Kiểm tra trước và sau khi đăng (Mục 8)
> 5. Bảo trì và nâng cấp khóa đã đăng (Mục 9)
> 6. Mọi khóa phải đủ ba ngôn ngữ Việt, Anh, Trung trước khi đăng (Mục 3.4, bổ sung 24/12/2026)
>
> **Cách chia bài giảng:** mỗi chương gồm 2–3 bài ngắn (Mục 5.1). Cả 10 khóa hiện có đã theo cách này từ 24/12/2026.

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

## 3. Chuẩn Trình bày & Định dạng Nội dung Bài giảng (Rich Academic Formatting)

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
| **Khối mã lập trình** | ` ```solidity ` ở dòng riêng, các dòng mã, rồi ` ``` ` ở dòng riêng | Hiển thị mã nhiều dòng, giữ nguyên khoảng trắng. Mã phải chạy thử được và giống hệt nhau ở cả ba ngôn ngữ |
| **Đường kẻ phân tách** | `---` | Tách phần lý thuyết và phần nguồn đọc thêm cuối bài |

### 3.2. Quy tắc Bắt buộc về Link Đọc Thêm gắn trong Bài giảng
1. **Chỉ dùng nguồn uy tín & mở (OER / Cơ quan thống kê / Đại học / Tài liệu công khai):** OpenStax, CORE Econ, MIT OCW, Khan Academy, World Bank, IMF, FRED, GSO, SBV, VCC...
2. **Xác minh thực tế trước khi lưu (theo `.agents/rules/lms-link-verification.md`):** Mọi link `[Tên nguồn](https://...)` gắn trong `contentText` đều phải được kiểm tra HTTP `200 OK` còn sống, không trả 404/5xx.
3. **Anchor text rõ nghĩa:** Không viết `[bấm vào đây](...)` hoặc dán URL trần dài ngoằng; hãy viết tên nguồn cụ thể (VD: `[OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e)`).
4. **An toàn XSS:** Trình hiển thị chỉ cho phép `https://`, `http://`, `mailto:` và tự động mở tab mới (`target="_blank" rel="noopener noreferrer"`).

### 3.3. Khuôn mẫu Chuẩn cho 1 Bài giảng (`ARTICLE`)

> Khuôn mẫu dưới đây minh họa **cách trình bày**, đã rút gọn. Độ dài và số ví dụ thực tế theo Mục 5.1.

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

### 3.4. Bắt buộc đủ ba ngôn ngữ (Việt – Anh – Trung)

**Khóa mới chưa đủ ba ngôn ngữ thì chưa được đăng.** `npm test` chạy trước mỗi lần đăng và sẽ chặn khóa còn thiếu bản dịch.

- **Bản gốc là tiếng Việt**, soạn trong tệp seed. Bản tiếng Anh và tiếng Trung giản thể đặt trong `src/data/lmsI18n/<JOIN_CODE>.en.json` và `<JOIN_CODE>.zh.json`; tên khóa và phần giới thiệu đặt trong `catalog.en.json` và `catalog.zh.json`.
- **Phải dịch toàn bộ phần người học nhìn thấy:** tên và mô tả khóa, đề cương (CLO, lịch tuần, dự án xuyên suốt, tên cổng dữ liệu), chương, bài giảng, flashcard, câu hỏi, phương án, lời giải, đáp án câu điền từ, đề bài tập, rubric và thông báo.
- **Không trộn ngôn ngữ:** bản Anh không có dấu tiếng Việt hoặc chữ Hán; bản Trung không có dấu tiếng Việt, được giữ thuật ngữ tiếng Anh.
- **Giữ nguyên** số liệu, công thức, link, định dạng Markdown, thứ tự phương án và mã học liệu. Chỉ đổi cách viết số theo ngôn ngữ (tiếng Việt `1.500,5`, tiếng Anh và tiếng Trung `1,500.5`).
- **Thuật ngữ thống nhất trong cả khóa**, theo cách dùng của giáo trình chuẩn ở mỗi ngôn ngữ.
- **Lời giải không gọi phương án bằng chữ cái** ("Đáp án B…"). Hãy nêu nội dung phương án, vì chữ cái dễ sai khi đổi thứ tự.
- **Sửa một câu tiếng Việt thì sửa cả hai bản dịch trong cùng lần đăng.**
- Nên có người giỏi mỗi ngôn ngữ đọc duyệt; ghi kết quả vào `docs/courses/<JOIN_CODE>.md`. Thiếu bước này không chặn việc đăng.

Cách tạo khóa cho từng câu dịch: xem `.agents/rules/trilingual-i18n-sync.md`, mục 3.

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

| Thứ tự | Loại hoạt động (`itemType`) | Vai trò sư phạm | Tiêu chuẩn |
| :---: | :--- | :--- | :--- |
| 1 | `ARTICLE` (+ nhúng YouTube) | **Bài giảng chuyên sâu + Video** | Nhúng 1 video YouTube học thuật đã xác minh + trình bày **Rich Markdown** (`##`, `**bold**`, `*italic*`, `> trích dẫn`, `> [!EXAMPLE]`, `> [!TIP]`, `> [!WARNING]`) + công thức KaTeX + **link đọc thêm OER đã kiểm tra 200 OK**; độ sâu theo **Mục 5.1** |
| 2 | `DOCUMENT` *(tùy chọn)* | **Tài liệu & Kho dữ liệu** | Chỉ gắn link ngoài (OpenStax, CORE Econ, GSO, IMF, Drive...) — không upload file trực tiếp |
| 3 | `FLASHCARDS` | **Ghi nhớ chủ động** | **6–8 thẻ/chương** ở tất cả các chương (khái niệm, công thức, bẫy trắc nghiệm) |
| 4 | `PRACTICE_QUIZ` | **Kiểm tra nhanh tính giờ** | **6–8 câu/chương** (3 mức nhận thức, ghi CLO và mức độ theo **Mục 5.2**) mở sang **phòng thi toàn màn hình có đếm ngược (`timeLimitMinutes`)**, gắn cờ xem lại, tự nộp khi hết giờ & lưu Sổ câu sai |
| 5 | `ASSIGNMENT` *(các mốc đánh giá)* | **Bài tập vận dụng Rubric** | Gắn vào *Dự án xuyên suốt*, nộp link (Google Docs/Canva/Drive), bắt buộc có mảng `rubric` (tổng 100%) hiển thị trước khi nộp và ghi rõ **mức dùng AI** (Mục 6) |
| 6 | `H5P` *(tùy chọn nâng cao)* | **Tương tác đa phương tiện** | Nhúng link `h5p.org` miễn phí hoặc upload gói `.h5p` lên Cloudflare R2 (tài khoản Premium) |

### 5.1. Độ sâu tối thiểu của bài giảng

| Tiêu chí | Mức tối thiểu cho mỗi chương |
| :--- | :--- |
| Độ dài phần bài giảng | **1.500–2.000 từ** (đếm theo khoảng trắng, không tính flashcard và quiz) |
| Ví dụ giải từng bước (`[!EXAMPLE]`) | **2 ví dụ**; chương có công thức thì cả hai phải có số liệu và lời giải |
| Góc nhìn Việt Nam (`[!TIP]`) | **1 hộp**, nêu tên doanh nghiệp, chính sách hoặc số liệu cụ thể, kèm nguồn và năm |
| Lỗi hay gặp khi đi thi (`[!WARNING]`) | **1 hộp**, giải thích vì sao sai |
| Bao phủ đề cương | Mọi mục nhỏ của chương trong đề cương đều có phần giải thích, không chỉ nhắc tên |

- Mốc 1.500–2.000 từ là mức khởi điểm để thống nhất, điều chỉnh sau khi có phản hồi của sinh viên. Không kéo dài bằng cách lặp ý.
- Chương được phân nhiều giờ học hơn trong đề cương thì phải dài hơn tương ứng.

**Cách chia bài giảng:** mỗi chương có 2–3 `ARTICLE`, mỗi bài xoay quanh **một câu hỏi chính** nêu ngay dòng đầu. Bài đầu có video, các bài sau có video khi tìm được video đúng nội dung. Mức tối thiểu ở bảng trên tính cho **cả chương**.

### 5.2. Ma trận CLO và mức nhận thức

Mỗi khóa có một bảng ma trận lưu tại `docs/courses/<JOIN_CODE>.md`, mỗi câu hỏi và mỗi bài tập là một dòng:

| Mã câu / bài | Chương | CLO | Mức nhận thức |
| :--- | :---: | :---: | :--- |
| `mkt_q1_1` | 1 | CLO1 | Nhận biết |
| `mkt_q6_4` | 6 | CLO1 | Vận dụng |

*(Hai dòng trên chỉ minh họa cách ghi.)*

- Mỗi câu hỏi gắn **đúng 1 CLO chính** và **1 mức**: *Nhận biết*, *Thông hiểu* hoặc *Vận dụng*. Mức này cũng được ghi vào trường `difficulty` của câu hỏi.
- **Quiz chương:** có đủ 3 mức, trong đó ít nhất 2 câu *Vận dụng*.
- **Đề cuối kỳ:** mỗi CLO đo được bằng trắc nghiệm có ít nhất 2 câu.
- CLO về kỹ năng hoặc thái độ thường khó đo bằng trắc nghiệm. Các CLO này phải được gắn với một tiêu chí rubric cụ thể trong bài tập.
- CLO nào chưa có câu hỏi hoặc tiêu chí rubric thì khóa **chưa được đăng**.

---

## 6. Dùng AI & Liêm chính Học thuật

Mỗi `ASSIGNMENT` phải ghi rõ một trong ba mức ở đầu phần yêu cầu:

| Mức | Sinh viên được làm | Phù hợp với |
| :--- | :--- | :--- |
| **AI-0 — Không dùng AI** | Tự làm toàn bộ | Bài đo năng lực nền tảng, bài tính toán |
| **AI-1 — AI hỗ trợ** | Dùng AI để gợi ý, sửa văn phong, tìm lỗi; nội dung và lập luận do sinh viên viết | Mức mặc định cho bài tập và dự án |
| **AI-2 — AI là công cụ chính** | Dùng AI tạo sản phẩm; chấm ở cách ra đề bài cho AI, kiểm chứng và chỉnh sửa | Bài về content, quảng cáo, phân tích dữ liệu |

- **Khai báo bắt buộc với AI-1 và AI-2**, đặt cuối bài nộp: *công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì*.
- Sinh viên chịu trách nhiệm về mọi số liệu và trích dẫn trong bài. **Nguồn không tồn tại** bị xử lý như lỗi liêm chính, dù do AI tạo ra.
- Bài nộp trích dẫn theo **APA 7**.
- Không dùng kết quả của công cụ phát hiện AI làm căn cứ duy nhất để trừ điểm. Khi nghi ngờ, yêu cầu sinh viên giải thích trực tiếp hoặc nộp bản nháp.
- Nếu quy chế của trường hoặc khoa khác với mục này thì **theo quy chế của trường**.
- **Phía biên tập:** nội dung do AI hỗ trợ soạn phải được người phụ trách kiểm tra số liệu, công thức và đáp án trước khi đăng.

---

## 7. Checklist Quy Đổi Đề Cương Mới → Khóa Học Chuẩn

1. Trích xuất **Metadata**, **CLOs**, **Lịch trình theo tuần**, **Trọng số điểm** & **Rubric** từ Đề cương `.docx`/`.pdf`.
2. Chọn **Mã lớp 6 ký tự (`joinCode`)** duy nhất để làm URL cố định `/lms/<JOIN_CODE>`. Thêm mã này vào đúng lĩnh vực trong `JOIN_CODE_CATEGORY_MAP` (`src/utils/lmsCatalogFilter.ts`) để bộ lọc khóa mở xếp đúng nhóm; `npm test` báo lỗi nếu thiếu.
3. Tìm & xác minh **Giáo trình Mở OER** (OpenStax / CORE Econ / MIT OCW / LibreTexts) + **Video YouTube học thuật còn sống** cho từng chương. **Bắt buộc chạy kiểm tra thực tế HTTP `200 OK` cho mọi URL (bao gồm cả link inline trong bài giảng) và kiểm tra YouTube `oEmbed` (`200 OK` + khớp đúng tiêu đề chương) trước khi đính kèm.**
4. Thiết kế **Dự án xuyên suốt (`capstoneScenario`)** và **6–8 Cổng dữ liệu & OER (`resourcePortals`)**.
5. Tạo **Topic 0 (`*_m00`)** gồm Bài hướng dẫn lộ trình (định dạng Rich Markdown) + Link kho dữ liệu/giáo trình mở chính.
6. Biên soạn đầy đủ **Topic 1..N** theo **Khuôn mẫu Mục 3.3 và độ sâu Mục 5.1** (mỗi chương đều có: Bài giảng Rich Markdown với in đậm, in nghiêng, trích dẫn, hộp `[!EXAMPLE]` / `[!TIP]` / `[!WARNING]`, link đọc thêm đã xác minh + Video YouTube + 6–8 Flashcards + 6–8 câu Quiz tính giờ).
7. Thiết kế **1–2 Bài tập vận dụng (`ASSIGNMENT`)** trình bày rõ yêu cầu bằng Rich Markdown kèm mảng `rubric` cấu trúc (tổng 100%) bám sát Đề cương, ghi rõ **mức dùng AI** (Mục 6).
8. Thêm **Đề Ôn tập Tổng hợp Cuối kỳ (≥ 12–15 câu tính giờ)** ở chương cuối, viết seeder idempotent (PHP + TypeScript fallback) và unit test xác minh đạt chuẩn; hoàn thành **ma trận CLO** (Mục 5.2).
9. Dịch **toàn bộ khóa sang tiếng Anh và tiếng Trung** theo Mục 3.4.
10. Kiểm tra hiển thị thực tế trên `LmsRichContent` **bằng cả ba ngôn ngữ** (không lỗi công thức KaTeX, không lộ cú pháp thừa, mọi link bấm mở được).
11. Đi hết **Mục 8** trước và sau khi đăng.

---

## 8. Kiểm tra Trước & Sau khi Đăng

**Lý do:** ngày 24/12/2026, API LMS trên web trả lỗi 500 vì hai lỗi PHP mà bước kiểm tra tự động không phát hiện: hai tệp seeder trùng tên hàm, và `api/lms.php` gọi một hàm không tồn tại. Kiểm tra cú pháp (`php -l`) không bắt được cả hai loại lỗi này.

### 8.1. Trước khi đăng
- [ ] `npm run typecheck`, `npm test` và `npm run build` đều đạt.
- [ ] Mỗi seeder PHP có **tên hàm, `classId` và mã item kiểm tra riêng**. Khi sao chép từ khóa cũ, phải đổi đủ cả ba.
- [ ] Chạy thử `api/lms.php?action=public_catalog` với **tất cả các khóa cùng lúc** trên cơ sở dữ liệu trống: trả về `200` và đủ số khóa.
- [ ] Gọi lại lần thứ hai: số khóa, chương và học liệu **không thay đổi**.
- [ ] Số chương và học liệu của bản PHP **khớp** với bản TypeScript.
- [ ] **Bắt buộc:** mọi câu tiếng Việt của khóa có bản **tiếng Anh và tiếng Trung** trong `src/data/lmsI18n/` (`tests/lmsTrilingual.test.ts` liệt kê câu còn thiếu).
- [ ] Mọi link và video đã được kiểm tra trong vòng 7 ngày trước khi đăng.
- [ ] Một người khác với người soạn đã **làm thử toàn bộ quiz** và xác nhận đáp án.

> `tests/php_smoke.php` nạp thử cả 10 khóa, còn `tests/lms.test.ts` đối chiếu bản PHP với bản TypeScript. Thêm khóa mới thì thêm vào cả hai tệp.

### 8.2. Ngay sau khi đăng
- [ ] Mở `/api/lms.php?action=public_catalog` trên web thật: trả về `200` và có mã khóa mới.
- [ ] Mở `/lms/<JOIN_CODE>`, ghi danh bằng tài khoản thử, mở 1 bài giảng, làm 1 quiz và kiểm tra tiến độ được lưu.
- [ ] Đổi sang EN rồi ZH, mở lại bài giảng và quiz đó: không còn câu tiếng Việt.
- [ ] Mở thử 1 khóa cũ để chắc chắn không bị ảnh hưởng.
- [ ] Nếu có bước không đạt: đăng lại bản trước đó rồi mới tìm nguyên nhân.

---

## 9. Bảo trì & Nâng cấp Khóa Đã Đăng

| Việc | Khi nào | Tiêu chuẩn |
| :--- | :--- | :--- |
| Kiểm tra lại toàn bộ link và video | Trước mỗi học kỳ | Link hỏng được thay trong 7 ngày, sửa cả bản TypeScript và PHP |
| Rà số liệu Việt Nam, chính sách, giao diện công cụ | Mỗi năm một lần | Số liệu ghi rõ năm; phần lỗi thời được cập nhật |
| Đối chiếu đề cương | Khi khoa ban hành đề cương mới | CLO, trọng số và lịch tuần khớp bản mới |
| Xem câu hỏi có tỷ lệ sai bất thường và góp ý của sinh viên | Cuối mỗi học kỳ | Sửa câu mơ hồ hoặc sai đáp án |
| Nâng cấp theo chuẩn mới | Khi hồ sơ này lên phiên bản | Có danh sách khóa cần nâng cấp và thứ tự làm |

- Mỗi khóa ghi **phiên bản chuẩn đang áp dụng** và **ngày rà soát gần nhất** trong `docs/courses/<JOIN_CODE>.md`.
- Seeder hiện bỏ qua khóa đã có trên máy chủ. Khi sửa nội dung khóa đã đăng, phải **đổi điều kiện kiểm tra phiên bản trong seeder**, nếu không nội dung mới sẽ không lên web.
- Không đổi mã của học liệu đã đăng, vì tiến độ của sinh viên gắn với mã đó.

### Tình trạng 10 khóa hiện có (24/12/2026)

| Khóa | Mã học phần | Số chương | Số bài giảng | Số từ mỗi chương | Số câu trắc nghiệm |
| :--- | :---: | :---: | :---: | :---: | :---: |
| `STAT01` | 075456 | 6 | 14 | 1.717–3.565 | 60 |
| `MICRO1` | 000840 | 9 | 18 | 1.636–1.864 | 68 |
| `MACRO1` | 000841 | 7 | 15 | 1.604–2.217 | 67 |
| `MRKT01` | 077275 | 9 | 18 | 1.508–1.802 | 84 |
| `DIGM01` | 078220 | 9 | 18 | 1.570–1.702 | 81 |
| `CRIT01` | 078515 | 5 | 14 | 1.729–2.527 | 53 |
| `RESM01` | 077317 | 9 | 20 | 1.530–2.381 | 81 |
| `INTE01` | 000838 | 4 | 13 | 1.586–3.983 | 55 |
| `ECOM01` | 075450 | 6 | 17 | 1.839–2.749 | 64 |
| `BLOC01` | 079782 | 6 | 18 | 2.531–2.803 | 64 |
| `ENGD01` | 079774 | 9 | 18 | 1.517–1.821 | 69 |
| `DBEC01` | 079767 | 6 | 12 | 1.501–1.731 | 51 |
| `DIGE01` | 079749 | 6 | 12 | 1.518–1.645 | 51 |
| `MMED01` | 079765 | 6 | 12 | 1.687–1.977 | 57 |
| `PROF01` | 079766 | 6 | 12 | 1.653–1.788 | 57 |
| `PROJ01` | 032000 | 9 | 18 | 1.505–2.103 | 69 |
| `CRMM01` | 079430 | 7 | 14 | 1.524–1.724 | 57 |
| `EXIM01` | 080312 | 8 | 16 | 1.799–2.291 | 63 |
| `CARE01` | 077277 | 4 | 8 | 1.872–2.255 | 39 |
| `PRMG01` | 075414 | 9 | 18 | 1.575–1.900 | 69 |
| `SVMK01` | 075090 | 9 | 18 | 1.536–1.617 | 69 |
| `IMKT01` | 079427 | 8 | 16 | 1.937–2.277 | 63 |
| `PROD01` | 077467 | 8 | 16 | 1.830–2.147 | 63 |
| `RISK01` | 078214 | 6 | 12 | 1.751–2.164 | 51 |
| `IBLW01` | 077872 | 5 | 10 | 2.066–2.545 | 45 |
| `OPSM01` | 077432 | 9 | 22 | 1.960–2.817 | 70 |
| `IMCM01` | 077276 | 8 | 22 | 1.707–2.730 | 89 |
| `EVNT01` | 075419 | 4 | 18 | 2.252–4.799 | 64 |
| `BRND01` | 075087 | 5 + thực hành | 18 | 2.543–2.730 | 64 |
| `ENGL01` | 078165 | 6 unit + dự án | 21 | 2.143–2.436 | 104 |
| `ENGL02` | 078166 | 6 unit + dự án | 21 | 2.335–2.627 | 104 |
| `ENGL03` | 078167 | 6 unit + dự án | 21 | 2.290–2.748 | 104 |
| `ENGL04` | 078168 | 6 unit + dự án | 21 | 2.367–2.748 | 104 |
| `ENGL05` | 078169 | 6 unit + dự án | 21 | 2.313–2.720 | 104 |
| `ENGL06` | 078170 | 6 unit + dự án | 21 | 2.335–2.902 | 104 |
| `HCMI01` | 075584 | 6 | 19 | 1.521–1.926 | 68 |
| `CNXH01` | 075582 | 6 | 19 | 1.690–2.252 | 68 |
| `XSTK01` | 001030 | 5 | 20 | 1.822–3.040 | 76 |
| `BIGD01` | 079781 | 6 | 23 | 1.847–2.767 | 67 |
| `CDSO01` | 079779 | 7 | 26 | 1.712–2.756 | 74 |
| `AIBU01` | 079778 | 7 | 26 | 2.070–3.208 | 76 |
| `KTCT01` | 075581 | 6 | 24 | 2.273–3.566 | 70 |
| `QTCL01` | 079771 | 8 | 30 | 2.002–3.318 | 92 |
| `NLKT01` | 076756 | 7 | 28 | 2.091–4.237 | 84 |
| `LSDG01` | 075583 | 6 | 27 | 1.962–3.286 | 68 |
| `FINT01` | 079062 | 6 | 30 | 2.325–3.169 | 68 |
| `PLDC01` | 070011 | 6 | 30 | 2.376–3.220 | 68 |
| `MCSM01` | 077424 | 7 | 32 | 1.831–3.469 | 80 |
| `BINT01` | 079784 | 6 | 34 | 3.261–3.959 | 68 |
| `MISY01` | 075399 | 6 | 34 | 3.128–3.957 | 69 |
| `SECU01` | 076774 | 8 | 38 | 2.935–4.101 | 83 |
| `LEAD01` | 079769 | 7 | 39 | 2.712–5.211 | 76 |
| `DEPJ01` | 079780 | 6 | 30 | 2.720–3.634 | 68 |
| `OBEH01` | 078216 | 13 | 41 | 1.958–2.734 | 98 |

Cả 54 khóa đã theo v2.2 và có đủ ba ngôn ngữ (bản dịch chưa có người đọc duyệt): đủ độ sâu bài giảng, câu hỏi ghi CLO và mức nhận thức, bài tập ghi mức dùng AI. Việc còn lại là một người thứ hai làm thử quiz và xác nhận đáp án (Mục 8).
