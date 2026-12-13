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

3. **Xác minh bắt buộc trước khi commit**:
   - Chạy `npm test` — đảm bảo bài kiểm tra AST tự động trong `tests/i18n.test.ts` vượt qua (đủ key, `en` thuần Anh, `zh` không dính dấu tiếng Việt).
