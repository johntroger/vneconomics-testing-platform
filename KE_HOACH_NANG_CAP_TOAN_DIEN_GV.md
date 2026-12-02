# KẾ HOẠCH NÂNG CẤP TOÀN DIỆN HỆ SINH THÁI DÀNH CHO GIẢNG VIÊN & GIÁO VIÊN (LỘ TRÌNH 6 ĐỢT)
## VNEconomics Testing Platform — Master Upgrade Roadmap

> **Mục tiêu tài liệu:** Chia nhỏ **10 tính năng nâng cấp lớn** thành **6 Đợt (Batches)** độc lập, vừa khít hạn mức token của từng phiên làm việc, sắp xếp theo đúng thứ tự phụ thuộc dữ liệu (từ Lõi Ngân hàng đề → Thi giấy → Sổ điểm tổng hợp → Tự luyện & Bục giảng → Thuyết trình & AI → Camera OMR/Plickers).
> **Cách vận hành tiết kiệm Token:** Ở mỗi phiên trò chuyện (hoặc sau khi dùng `/compact`), chỉ cần nhắn ngắn gọn: **`"Triển khai Đợt X theo file KE_HOACH_NANG_CAP_TOAN_DIEN_GV.md"`**. Sau khi hoàn tất kiểm thử (`typecheck`, `build`, `test`) và deploy Plesk cho đợt đó, trạng thái trong bảng tiến độ dưới đây sẽ được đánh dấu `[x]`.

---

## BẢNG THEO DÕI TIẾN ĐỘ TỔNG THỂ

| Đợt | Tên gói nâng cấp | Các tính năng bao gồm (10/10) | Ước tính quy mô | Trạng thái |
| :-: | :--- | :--- | :---: | :-: |
| **Đợt 1** | **Nâng cấp Lõi Ngân hàng Đề 2.0 & Chuẩn đầu ra** | **#5** Nhập đề Word (`.docx` / Smart Paste) + Ảnh đồ thị + Toán `KaTeX` + Giải thích; **#2** Nhãn `CLO` / `Bloom` & Báo cáo đạt chuẩn đầu ra | ~5–6 files | `[x] Hoàn thành` |
| **Đợt 2** | **Cầu nối Thi Giấy & Xuất Bản Đề In Ấn** | **#3** Trộn & Xuất đa mã đề giấy `.docx` (chuẩn ĐH & THPT 2025+) + Đáp án tổng hợp + Mẫu phiếu tô trắc nghiệm A4/A5 có mốc 4 góc | ~4–5 files | `[ ] Chờ cấp phép` |
| **Đợt 3** | **Sổ Điểm Tổng Hợp Quá Trình & Cổng Tra Cứu SV** | **#1** Sổ điểm quá trình tự động (Chuyên cần + Điểm cộng Game + Bài thi) + Cảnh báo cấm thi; **#10** Hộ chiếu học tập `/tra-cuu` cho SV/Phụ huynh | ~5–6 files | `[ ] Chờ cấp phép` |
| **Đợt 4** | **Bài Tập Tự Luyện (Homework) & Thanh Công Cụ Bục Giảng** | **#6** Chế độ Homework theo Deadline, làm nhiều lần, xem lời giải & Ôn câu hay sai; **#9** Thanh Widget màn chiếu (Timer, Đo độ ồn Micro, Bảng nháp) | ~5–6 files | `[ ] Chờ cấp phép` |
| **Đợt 5** | **Chấm Thuyết Trình Nhóm, Peer Review & Trợ Lý AI** | **#7** Chấm thuyết trình Live bằng QR + Đánh giá % đóng góp nhóm; **#8** AI Co-pilot (BYOK Gemini) sinh câu hỏi từ tài liệu & tự tạo Rubric tự luận | ~6 files | `[ ] Chờ cấp phép` |
| **Đợt 6** | **Lớp Học Không Điện Thoại — Camera QR Cards & Web OMR** | **#4a** Thẻ giấy QR xoay 4 hướng kiểu Plickers quét cả lớp 3 giây; **#4b** Chấm phiếu tô trắc nghiệm giấy bằng Camera điện thoại (`@mediapipe/tasks-vision`) | ~5–6 files | `[ ] Chờ cấp phép` |

---

## SƠ ĐỒ KIẾN TRÚC PHỤ THUỘC GIỮA 6 ĐỢT

```mermaid
flowchart LR
    D1["Đợt 1: Ngân hàng Đề 2.0\n(.docx Import + Ảnh + KaTeX + CLO/Bloom)"] --> D2["Đợt 2: Xuất Đa Mã Đề Giấy\n(.docx A4 + Bảng đặc tả + Phiếu OMR)"]
    D1 --> D4["Đợt 4: Homework Tự Luyện\n& Thanh Widget Bục Giảng"]
    D1 --> D5["Đợt 5: Chấm Thuyết Trình Nhóm\n& AI Co-pilot (BYOK Gemini)"]
    D3["Đợt 3: Sổ Điểm Tổng Hợp\n& Cổng Tra Cứu /tra-cuu"]
    D2 --> D6["Đợt 6: Camera Plickers QR\n& Máy Chấm Phiếu OMR"]
    D5 --> D3
```

---

## CHI TIẾT KỸ THUẬT TỪNG ĐỢT TRIỂN KHAI

### ĐỢT 1: Nâng cấp Lõi Ngân hàng Câu hỏi 2.0 & Chuẩn Đầu Ra (`CLO` / `Bloom`)
**Lý do mở màn:** Mở rộng cấu trúc bảng `questions` ngay từ đầu để toàn bộ các đợt sau (In đề giấy, Homework, AI Co-pilot) dùng chung một chuẩn dữ liệu duy nhất mà không phải sửa lại DB.

1. **Thay đổi CSDL (`api/schema.php` & `api/exams.php` — tương thích MySQL 8+ & SQLite WAL):**
   - Bổ sung các cột tùy chọn (nullable/default an toàn) vào bảng `questions`:
     - `image_url MEDIUMTEXT NULL` (hỗ trợ URL ảnh hoặc ảnh nén WebP/Base64 gọn nhẹ cho đồ thị cung-cầu, hình học).
     - `explanation TEXT NULL` (lời giải chi tiết hiển thị khi ôn tập hoặc sau khi nộp bài).
     - `clo_code VARCHAR(32) DEFAULT ''` (ví dụ: `CLO1`, `CLO2`, `CLO3`).
     - `bloom_level VARCHAR(24) DEFAULT ''` (`REMEMBER` Nhận biết, `UNDERSTAND` Thông hiểu, `APPLY` Vận dụng, `ANALYZE` Vận dụng cao).
2. **Trình nhập đề thông minh từ Word `.docx` & Văn bản tự do (`src/utils/wordQuestionParser.ts` + nâng cấp `ExcelQuestionBankModal.tsx`):**
   - Đọc trực tiếp cấu trúc XML (`word/document.xml` + ảnh trong `word/media/`) của file `.docx` ngay trên trình duyệt (không cần cài nặng server PHP) hoặc dán văn bản tự do từ Word/PDF/AI.
   - Tự động nhận diện đáp án đúng qua dấu `*A.`, gạch chân (`<u>`), in đậm (`<b>`), tô đỏ, hoặc dòng `Đáp án: A` / `Lời giải: ...` / `[CLO1 - Vận dụng]`.
3. **Render Công thức Toán (`KaTeX` nhẹ / Math Renderer) & Hình ảnh (`QuestionRenderer.tsx` & `CanvasQuestionView.tsx`):**
   - Hỗ trợ cú pháp `$...$` và `$$...$$` cho phân số, chỉ số dưới ($P_1, Q_d$), căn bậc hai, phương trình Kinh tế lượng / Toán / Lý / Hóa, đồng thời tương thích chế độ chống chụp/quét OCR.
4. **Báo cáo Chuẩn đầu ra `CLO` & Ma trận Đặc tả (`ExamAnalyticsCharts.tsx`):**
   - Tự động thống kê tỷ lệ % sinh viên đạt từng `CLO` và từng bậc `Bloom` ở Tab 5; xuất nhanh **Bảng đặc tả ma trận đề thi (.xlsx)** phục vụ kiểm định AUN-QA (Đại học) và Công văn 7991/5512 (Phổ thông).

---

### ĐỢT 2: Cầu nối Thi Giấy — Trộn & Xuất Đa Mã Đề (`.docx`) + Phiếu Tô Trắc Nghiệm
**Mục tiêu:** Giúp giảng viên & giáo viên dùng chung 1 Ngân hàng câu hỏi cho cả thi trực tuyến lẫn kỳ thi giấy chính quy tại trường.

1. **Bộ sinh tài liệu Word `.docx` thuần Client (`src/utils/paperExamDocxExporter.ts`, nạp `React.lazy`):**
   - Cho phép nhập thông tin tiêu đề: Tên Trường / Sở GD / Khoa, Học phần, Thời gian làm bài, Kỳ thi, Số lượng mã đề cần trộn (`2, 4, 6, 8` mã đề — ví dụ `101, 102, 103, 104`).
   - Tự động bốc và đảo thứ tự câu hỏi + phương án A/B/C/D (giữ nguyên các phương án ghim cuối như *"Cả A, B, C đều đúng"* `pinLast`), nội suy số liệu riêng cho câu `NUMERICAL` nếu muốn mỗi mã đề một bộ số.
   - Hỗ trợ chuẩn trình bày 3 phần mới của Bộ GD&ĐT (Phần I: Trắc nghiệm 4 lựa chọn; Phần II: Đúng/Sai 4 ý a-b-c-d; Phần III: Trả lời ngắn/Tự luận).
2. **Xuất Bảng Đáp Án Tổng Hợp & Phiếu Trả Lời Trắc Nghiệm Chuẩn OMR:**
   - Tạo kèm trang **Đáp án chấm nhanh cho toàn bộ mã đề** dạng bảng ma trận.
   - Tạo trang **Phiếu tô trắc nghiệm A4 / A5** có sẵn 4 ô vuông định vị chuẩn ở 4 góc + mã QR định danh ca thi (thiết kế khớp sẵn tọa độ để Đợt 6 dùng Camera chấm tự động).

---

### ĐỢT 3: Sổ Điểm Tổng Hợp Quá Trình (Unified Gradebook) & Cổng Tra Cứu Học Tập
**Mục tiêu:** Khép kín vòng đời dữ liệu cả học kỳ bằng cách tự động liên kết Điểm danh + Điểm cộng/trừ + Điểm kiểm tra.

1. **Backend & Schema Sổ Điểm Tổng Hợp (`api/gradebook.php` + bảng `gradebook_configs` trong `api/schema.php`):**
   - Lưu cấu hình công thức tính điểm quá trình cho từng Lớp cố định (`attendance_classes`):
     - Quy tắc quy đổi Chuyên cần (ví dụ: mặc định `10đ`, mỗi buổi vắng không phép `-1đ` hoặc `-2đ`, vắng quá `20%` tổng số buổi → gắn cờ **`CAM_THI`**).
     - Quy tắc cộng điểm thưởng từ `class_point_ledger` (hệ số quy đổi sao/điểm cộng sang điểm quá trình).
     - Liên kết nhiều bài kiểm tra (`exam_id` / `shift_id`) kèm trọng số % từng cột (15 phút, Giữa kỳ, Tiểu luận...).
2. **Giao diện Quản trị Sổ Điểm Quá Trình (`src/components/admin/UnifiedGradebookPanel.tsx`):**
   - Bảng tổng hợp toàn cảnh theo `MSSV`: hiện rõ từng cột thành phần → Điểm quá trình làm tròn chuẩn (`0.1` hoặc `0.5`), lọc nhanh danh sách sinh viên nguy cơ cấm thi / điểm liệt, xuất 1 file Excel hoàn chỉnh cuối kỳ.
3. **Cổng Tra Cứu Học Tập Cá Nhân (`/tra-cuu` — `src/pages/StudentPassportPage.tsx`):**
   - Sinh viên hoặc Phụ huynh nhập `Mã lớp + MSSV + Ngày sinh (hoặc Email)` để xem riêng hồ sơ của mình: Lịch sử chuyên cần từng buổi, chi tiết điểm cộng/trừ phát biểu, lịch sử điểm thi và biểu đồ năng lực theo Chương/CLO (không lộ điểm người khác).

---

### ĐỢT 4: Chế độ Bài Tập Tự Luyện (Homework) & Thanh Công Cụ Điều Hành Tiết Học
**Mục tiêu:** Mở rộng nền tảng từ "công cụ kiểm tra tại lớp" thành "trợ lý dạy & tự học hàng ngày".

1. **Chế độ Bài Tập Về Nhà Không Đồng Bộ & Sổ Tay Câu Sai (`exams` + `attempts` mở rộng):**
   - Thêm chế độ `exam_mode`: `'PROCTORED'` (Thi giám sát chuẩn hiện tại) vs `'HOMEWORK'` (Bài tập tự luyện theo hạn chót `scheduled_end_at`).
   - Cấu hình riêng cho `HOMEWORK`: tắt khóa rời màn hình/GPS nếu giảng viên cho làm tại nhà, giới hạn số lần làm lại (`max_attempts`: `1, 3, Không giới hạn`), cách tính điểm (`CAO_NHAT` / `LAN_CUOI` / `TRUNG_BINH`), ngưỡng đạt (`pass_score`), và bật hiện `explanation` ngay sau khi nộp.
   - Nút **"Luyện lại các câu làm sai"** tại trang kết quả (`ExamResultPage.tsx`) giúp sinh viên tự khắc phục lỗ hổng kiến thức.
2. **Thanh Công Cụ Bục Giảng Nổi (`src/components/common/TeacherStageToolbar.tsx`):**
   - Hộp công cụ thu gọn góc màn hình khi trình chiếu (dùng được ở cả Admin, Kahoot, Poll và Minigame):
     - **Đồng hồ thảo luận nhóm**: Hẹn nhanh `1p / 3p / 5p / 10p`, thanh tiến trình nổi + chuông báo hết giờ.
     - **Đo độ ồn lớp học (Classroom Noise Meter)**: Dùng Web Audio API đọc biên độ âm lượng micro tại máy giảng viên (100% xử lý cục bộ, không ghi âm/gửi mạng), hiển thị thanh năng lượng trực quan nhắc lớp giữ trật tự.
     - **Bảng nháp trong suốt (Quick Annotation Canvas)**: Vẽ tay công thức, mũi tên đồ thị cung-cầu đè trực tiếp lên câu hỏi đang chữa bài, xóa 1 chạm.

---

### ĐỢT 5: Chấm Thuyết Trình Nhóm Live, Đánh Giá Chéo & Trợ Lý AI (BYOK Gemini)
**Mục tiêu:** Giải quyết bài toán đánh giá làm việc nhóm bậc Đại học và tăng tốc soạn đề/Rubric gấp 10 lần bằng AI mà không phát sinh chi phí vận hành server.

1. **Hệ thống Chấm Thuyết Trình & Đánh Giá Đồng Đẳng (`api/peer_review.php` + `/peer`):**
   - **Chấm thuyết trình trực tiếp trên lớp**: Giảng viên tạo danh sách Nhóm thuyết trình + bộ tiêu chí Rubric (ví dụ: Nội dung 4đ, Slide 2đ, Thuyết trình 2đ, Phản biện 2đ). Khi một nhóm trình bày, cả lớp quét QR chấm điểm và gửi câu hỏi phản biện; hệ thống tự tổng hợp theo trọng số cài sẵn (ví dụ `70% Điểm GV + 30% Trung vị Cả lớp`, tự loại ngoại lai chống chấm cảm tính) và đẩy thẳng điểm vào Sổ Điểm Quá Trình.
   - **Đánh giá mức đóng góp nội bộ nhóm (Anti Free-rider)**: Thành viên trong cùng nhóm chấm ẩn danh tỷ lệ đóng góp (`%`) của nhau để quy đổi điểm nhóm ra điểm cá nhân công bằng.
2. **Trợ lý AI Soạn Đề & Tự Sinh Rubric Tiếng Việt (`src/components/admin/AiAuthoringModal.tsx` — BYOK Gemini Flash):**
   - Giảng viên nhập khóa Gemini API cá nhân (lưu mã hóa cục bộ trên trình duyệt giảng viên, gọi trực tiếp hoặc qua proxy không lưu trữ, tốn `0đ` chi phí máy chủ Plesk).
   - **Tính năng 1 — AI Sinh Đề từ Giáo trình/Slide**: Dán nội dung bài giảng → sinh tự động câu hỏi trắc nghiệm / Đúng-Sai / Điền khuyết phân chia đúng mức độ `Bloom` + `CLO` + `explanation`.
   - **Tính năng 2 — AI Tạo Rubric Tự luận Tiếng Việt 1-chạm**: Từ 1 câu đáp án mẫu của giảng viên, AI tự phân tách các ý chấm (`RubricSlot`), gợi ý đầy đủ từ đồng nghĩa (`acceptedPhrases`), cặp từ khóa bắt buộc (`requiredPairs`) và từ trái nghĩa (`oppositeTerms`) tương thích hoàn hảo với `api/essay_grader.php`.

---

### ĐỢT 6: Thị Giác Máy Tính Cho Lớp Không Điện Thoại — Thẻ QR Plickers & Quét Phiếu Giấy OMR
**Mục tiêu:** Chinh phục hoàn toàn môi trường Tiểu học / THCS / THPT cấm học sinh mang điện thoại và tự động hóa chấm bài thi giấy.

1. **Thẻ QR Tương Tác Lớp Học 4 Hướng (`src/components/camera/QrVotingScannerModal.tsx` + Trình in thẻ PDF/A4):**
   - Hệ thống xuất file in bộ `45–60 thẻ mã hóa hình học độc nhất` (mỗi học sinh giữ 1 thẻ ứng với STT trong lớp, xoay cạnh `A, B, C, D` lên trên để chọn đáp án).
   - Tích hợp nút **"Quét Thẻ Giấy Camera"** ngay trong `PollHostPage` và `GameHostPage`: giáo viên giơ điện thoại/máy tính bảng hướng xuống lớp, thuật toán nhận diện đồng thời hàng chục thẻ thời gian thực, hiện dấu tích tên học sinh đã thu nhận trên màn chiếu và tổng hợp biểu đồ tức thì.
2. **Máy Chấm Phiếu Trắc Nghiệm Giấy Bằng Camera (`src/components/camera/OmrSheetScannerModal.tsx`):**
   - Tận dụng thư viện thị giác sẵn có + xử lý ảnh Canvas để căn chỉnh phối cảnh 4 góc định vị của Phiếu trả lời trắc nghiệm (từ Đợt 2), đọc mã đề + SBD + các ô tô chì.
   - Hiển thị khung AR xanh/đỏ trực tiếp trên màn hình điện thoại giáo viên (câu đúng màu xanh, câu sai hiện vị trí đáp án đúng màu vàng), bấm xác nhận để lưu thẳng vào `exam_attempts` để xuất Excel và xem phân tích chất lượng câu hỏi ($p, D$) ở Tab 5 như một bài thi online.

---

## NGUYÊN TẮC BẢO ĐẢM HIỆU NĂNG & AN TOÀN XUYÊN SUỐT 6 ĐỢT
1. **Không làm nặng trang chính (`Zero Initial Bundle Bloat`)**: Toàn bộ các module lớn mới (Word Parser/Exporter, Unified Gradebook, Student Passport, Peer Review, AI Modal, Camera OMR/QR) bắt buộc tách chunk riêng qua `React.lazy()` + `Suspense`.
2. **Tương thích kép SQLite WAL & MySQL 8+**: Mọi thay đổi trong `api/schema.php` đều đi qua cơ chế `schema_migrations` phiên bản hóa nhanh (chỉ 1 truy vấn kiểm tra duy nhất mỗi request).
3. **Quy trình nghiệm thu từng đợt**: Cuối mỗi đợt đều chạy đủ `npm run typecheck`, `npm run build`, `npm test` (bổ sung unit test cho parser/grader/gradebook mới), xóa sạch thư mục `dist/` và file tạm, sau đó commit & `git push origin main` đồng bộ tự động lên Plesk.
