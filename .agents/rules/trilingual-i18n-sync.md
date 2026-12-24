# Quy tắc Tự động Đồng bộ Đa ngôn ngữ (Việt – Anh – Trung)

Bất cứ khi nào thêm tính năng mới, trang/tab mới, minigame mới, modal mới, thông báo/lỗi mới, hướng dẫn (Spotlight Tour) hoặc nội dung xuất file (CSV/XLSX/DOCX/PDF/In ấn):

1. **Bắt buộc tạo đủ cả 3 ngôn ngữ ngay từ đầu (`vi` | `en` | `zh`)**:
   - Không viết cứng (hardcode) chuỗi hiển thị chỉ bằng tiếng Việt.
   - **Quy tắc tinh khiết ngôn ngữ**:
     - `vi` (Tiếng Việt): Tiếng Việt (được phép xen thuật ngữ chuyên ngành tiếng Anh).
     - `en` (English): **Chỉ tiếng Anh** — tuyệt đối không có ký tự tiếng Việt có dấu hoặc chữ Hán (CJK).
     - `zh` (简体中文): Tiếng Trung giản thể (được phép xen thuật ngữ tiếng Anh) — tuyệt đối không có ký tự tiếng Việt có dấu.

2. **Quy chuẩn kỹ thuật i18n trong dự án**:
   - Component React: dùng `useTranslation()` (`const { tx, t, intlLocale } = useTranslation();`) từ `src/i18n`.
   - Module không phải React (services, utils, engines) có thể được `node --test` import trực tiếp: import `{ tx, getIntlLocale }` với đuôi `.ts` tường minh (`../i18n/i18nService.ts`).
   - Định dạng ngày/giờ/số và sắp xếp chuỗi theo `intlLocale` / `getIntlLocale()` (không viết cứng `'vi-VN'` hay `'vi'`).
   - **Không gọi `tx(...)` trong hằng số cấp module** (chỉ lưu object `{ vi, en, zh }` hoặc gọi `tx(...)` bên trong hàm/component lúc chạy).
   - Mọi bước Spotlight Tour mới (`src/data/adminGuidedTours.ts`, `modalGuidedTours.ts`, `homeGuidedTour.ts`) cũng phải có đủ 3 ngôn ngữ `vi`/`en`/`zh`.
   - Giữ nguyên các khóa/giá trị chuẩn (canonical fixtures, parser aliases, enum nội bộ) để không làm hỏng import dữ liệu hay unit test.

3. **Nội dung khóa học LMS và thông báo máy chủ**:
   - **Khóa học mới phải có đủ `vi`, `en`, `zh` trước khi đăng** (`docs/LMS_COURSE_STANDARD.md`, Mục 3.4). Không đăng khóa chỉ có tiếng Việt rồi dịch sau.
   - Bản gốc khóa học là tiếng Việt (file seed). Bản `en`/`zh` nằm ở `src/data/lmsI18n/<MÃ KHÓA>.{en,zh}.json`; tiêu đề và phần giới thiệu nằm ở `catalog.{en,zh}.json`. Khóa của mỗi dòng là `lmsTextKey(câu tiếng Việt gốc)`.
   - Thêm hoặc sửa một câu tiếng Việt thì phải thêm bản dịch `en` và `zh` với khóa mới; nếu quên, người học thấy lại câu tiếng Việt và `tests/lmsTrilingual.test.ts` báo lỗi kèm khóa cần thêm.
   - Đáp án câu điền từ (`sampleAnswer`) được dịch cùng câu hỏi vì máy chấm theo ngôn ngữ đang hiển thị.
   - Thông báo `jsonError(...)` mới trong `api/*.php` phải có dòng tương ứng trong `src/i18n/serverMessages.ts`.

4. **Xác minh bắt buộc trước khi commit**:
   - Chạy `npm test` — đảm bảo `tests/i18n.test.ts` và `tests/lmsTrilingual.test.ts` vượt qua (đủ key, `en` thuần Anh, `zh` không dính dấu tiếng Việt).
