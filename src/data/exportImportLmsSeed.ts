import type {
  LmsAnnouncement,
  LmsClass,
  LmsItem,
  LmsModule,
} from '../types/lms.ts';

export const EXIM_COURSE_ID = 'public_lms_exim_080312';
export const EXIM_JOIN_CODE = 'EXIM01';

/**
 * Khóa học Mở Miễn phí: Quản trị xuất nhập khẩu (Export - Import Management — Mã HP: 080312)
 * Biên soạn theo Chuẩn VNEconomics LMS v2.2:
 * - Bám sát 100% Đề cương học phần 080312 (4 Tín chỉ • 200 giờ • 15 Tuần • 8 Chương lý thuyết + 6 Tuần Thực hành XNK & ECUS5/VNACCS • 5 CLOs)
 * - 16 bài giảng ngắn (2 bài/chương, >= 1.500 từ/chương) tích hợp KaTeX (FOB/CIF/CIP, Bảo hiểm hàng hải, Thuế XNK/TTĐB/GTGT, Phí L/C & Lưu container)
 * - 8 video YouTube oEmbed 200 OK + 6 cổng OER 200 OK (WTO, ICC Incoterms 2020, UMN OTL, OpenStax, US Trade.gov)
 * - 48 Flashcards + 63 câu Quiz tính giờ (8 Quiz chương + Đề Tổng hợp 15 câu) + 2 Bài tập Rubric (RUB018b 20% & Hồ sơ Thực hành XNK/ECUS5, AI-1)
 */
export function buildExportImportDemoSeed(now = new Date().toISOString()): {
  lmsClass: LmsClass;
  modules: LmsModule[];
  items: LmsItem[];
  announcements: LmsAnnouncement[];
} {
  const lmsClass: LmsClass = {
  "id": "public_lms_exim_080312",
  "ownerId": "SYSTEM_VNE_OPEN",
  "courseId": "080312",
  "title": "Quản trị xuất nhập khẩu (080312) — Khóa học Mở Miễn phí",
  "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 080312 • 4 Tín chỉ • 200 giờ • 15 Tuần). Trang bị quy trình nghiệp vụ ngoại thương trọn vẹn từ nghiên cứu thị trường, Incoterms 2020, thanh toán quốc tế (T/T, D/P, D/A, L/C theo UCP 600), đàm phán 6 điều khoản trọng yếu, soạn thảo hợp đồng mua bán hàng hóa quốc tế (CISG 1980) & gia công quốc tế, tổ chức thực hiện hợp đồng, lập bộ chứng từ XNK đến thủ tục hải quan và khai báo điện tử VNACCS/VCIS – ECUS5.",
  "semester": "4 Tín chỉ • 200 giờ • Miễn phí",
  "joinCode": "EXIM01",
  "coverTheme": "slate-midnight",
  "enrollmentMode": "OPEN_CATALOG",
  "status": "PUBLISHED",
  "allowQa": true,
  "syllabus": {
    "instructorName": "Ban biên tập VNEconomics",
    "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
    "contactEmail": "info.vneconomics@gmail.com",
    "officeHours": "75 giờ có hướng dẫn (45g lý thuyết + 30g thực hành) + 125 giờ tự học (Tổng 200 giờ • 4 Tín chỉ)",
    "learningOutcomes": [
      "CLO1 (K2, K3): Xác định được các nội dung và kiến thức cơ bản để quản trị xuất nhập khẩu, bao gồm quy tắc Incoterms 2020 và các phương thức thanh toán quốc tế.",
      "CLO2 (K2, K3): Thực hiện được hoạt động đàm phán, soạn thảo và tổ chức thực hiện hợp đồng xuất nhập khẩu, đặc biệt là lập bộ chứng từ thương mại và thực hiện thủ tục hải quan điện tử.",
      "CLO3 (S1): Hoàn thiện kỹ năng làm việc cá nhân và làm việc nhóm chuyên nghiệp, phối hợp hiệu quả trong chuỗi nghiệp vụ quản trị xuất nhập khẩu.",
      "CLO4 (S1, S3): Vận dụng các kỹ năng tổng hợp, so sánh, hoạch định, phân tích, đánh giá, giải quyết vấn đề và sử dụng tiếng Anh chuyên ngành vào thực tiễn kinh doanh XNK.",
      "CLO5 (A1): Hiểu biết và tuân thủ các chuẩn mực đạo đức, sự liêm chính, tác phong chuyên nghiệp, lãnh đạo bản thân và trách nhiệm xã hội trong thương mại quốc tế."
    ],
    "gradingWeights": {
      "quizPercent": 60,
      "assignmentPercent": 20,
      "completionPercent": 20
    },
    "certificateEnabled": true,
    "certificateMinCompletion": 70,
    "certificateMinScore10": 4,
    "weeklySchedule": [
      {
        "week": "Tuần 1 (10g)",
        "topic": "Chương 1: Tổng quan về Quản trị Xuất nhập khẩu",
        "activity": "2 bài giảng + video + 6 Flashcards + Quiz C1 (6 câu)"
      },
      {
        "week": "Tuần 2 (15g)",
        "topic": "Chương 2: Các Điều kiện Thương mại Quốc tế (Incoterms 2020)",
        "activity": "2 bài giảng + video + 6 Flashcards + Quiz C2 (6 câu)"
      },
      {
        "week": "Tuần 3–4 (20g)",
        "topic": "Chương 3: Các Phương thức Thanh toán Quốc tế Chủ yếu",
        "activity": "2 bài giảng + video + 6 Flashcards + Quiz C3 (6 câu)"
      },
      {
        "week": "Tuần 5 (15g)",
        "topic": "Chương 4: Đàm phán Hợp đồng Xuất nhập khẩu",
        "activity": "2 bài giảng + video + 6 Flashcards + Quiz C4 (6 câu)"
      },
      {
        "week": "Tuần 6 (15g)",
        "topic": "Chương 5: Hợp đồng Mua bán Hàng hóa Quốc tế & Gia công Quốc tế",
        "activity": "2 bài giảng + video + 6 Flashcards + Quiz C5 (6 câu)"
      },
      {
        "week": "Tuần 7 (15g)",
        "topic": "Chương 6: Tổ chức Thực hiện Hợp đồng Xuất nhập khẩu",
        "activity": "2 bài giảng + video + 6 Flashcards + Quiz C6 (6 câu)"
      },
      {
        "week": "Tuần 8 (20g)",
        "topic": "Chương 7: Các Chứng từ Thường sử dụng trong Kinh doanh XNK",
        "activity": "2 bài giảng + video + 6 Flashcards + Quiz C7 + Thuyết trình Giữa kỳ RUB018b (20%)"
      },
      {
        "week": "Tuần 9–15 (90g)",
        "topic": "Chương 8: Thủ tục Hải quan, ECUS5/VNACCS & Chuỗi 6 Tuần Thực hành XNK",
        "activity": "2 bài giảng + video + 6 Flashcards + Quiz C8 + Hồ sơ Thực hành XNK + Đề Tổng hợp (15 câu)"
      }
    ],
    "capstoneScenario": {
      "title": "Dự án Thực hành Chuỗi Nghiệp vụ XNK Trọn gói & Khai báo Hải quan Điện tử (ECUS5/VNACCS)",
      "description": "Chuỗi thực hành 6 tuần (Tuần 10–15) mô phỏng trọn vẹn một thương vụ xuất nhập khẩu thực tế: Đàm phán 6 điều khoản chính → Soạn thảo Hợp đồng ngoại thương song ngữ → Lập bộ chứng từ thương mại (Invoice, Packing List, C/O, B/L) → Khai báo tờ khai Hải quan điện tử trên hệ thống VNACCS/VCIS (ECUS5) và tính thuế XNK.",
      "deliverables": [
        "Thuyết trình nhóm Giữa kỳ (RUB018b — 20%): Phân tích điều kiện Incoterms 2020, phương thức thanh toán L/C và rủi ro chứng từ của một lô hàng thực tế",
        "Hồ sơ Thực hành XNK & Tờ khai Hải quan Điện tử (ECUS5/VNACCS): Hợp đồng ngoại thương, Bộ chứng từ XNK hoàn chỉnh và Bảng tính thuế nhập khẩu/GTGT bằng KaTeX",
        "Đề Ôn tập Tổng hợp Cuối kỳ (15 câu • 20 phút • phủ đều 8 Chương và 5 CLOs)"
      ]
    },
    "resourcePortals": [
      {
        "name": "WTO — Tổ chức Thương mại Thế giới",
        "url": "https://www.wto.org/",
        "category": "Hiệp định & Chính sách"
      },
      {
        "name": "ICC — Incoterms® 2020 Chính thức",
        "url": "https://iccwbo.org/business-solutions/incoterms-rules/incoterms-2020/",
        "category": "Quy tắc Quốc tế"
      },
      {
        "name": "US Trade.gov — Know Your Incoterms",
        "url": "https://www.trade.gov/know-your-incoterms",
        "category": "Hướng dẫn Thực hành"
      },
      {
        "name": "International Business (UMN OTL)",
        "url": "https://open.umn.edu/opentextbooks/textbooks/international-business",
        "category": "Giáo trình OER"
      },
      {
        "name": "OpenStax — Introduction to Business",
        "url": "https://openstax.org/details/books/introduction-business",
        "category": "Giáo trình OER"
      },
      {
        "name": "OpenStax — Business Ethics",
        "url": "https://openstax.org/details/books/business-ethics",
        "category": "Đạo đức & Tuân thủ"
      }
    ]
  },
  "createdAt": now,
  "updatedAt": now
};

  const modules: LmsModule[] = [
  {
    "id": "exm_m00",
    "classId": "public_lms_exim_080312",
    "title": "Tổng quan & Định hướng học tập (080312)",
    "description": "Lộ trình 15 tuần (8 Chương lý thuyết + 6 Tuần thực hành XNK & ECUS5), chuẩn đầu ra 5 CLOs, quy chế đánh giá 20–20–60, chính sách sử dụng AI (AI-1) và kho học liệu OER quốc tế.",
    "sortOrder": 0,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_m01",
    "classId": "public_lms_exim_080312",
    "title": "Chương 1: Tổng quan về Quản trị Xuất nhập khẩu",
    "description": "Khái niệm, đặc điểm và vai trò của hoạt động XNK; chủ thể tham gia chuỗi cung ứng ngoại thương; các hình thức XNK phổ biến và nội dung quản trị XNK tại doanh nghiệp.",
    "sortOrder": 1,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_m02",
    "classId": "public_lms_exim_080312",
    "title": "Chương 2: Các Điều kiện Thương mại Quốc tế (Incoterms 2020)",
    "description": "Lịch sử, phạm vi điều chỉnh và cấu trúc 11 điều kiện Incoterms 2020 (2 nhóm theo phương thức vận tải); điểm chuyển giao rủi ro, phân bổ chi phí và công thức quy đổi giá FOB – CFR – CIF – CIP.",
    "sortOrder": 2,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_m03",
    "classId": "public_lms_exim_080312",
    "title": "Chương 3: Các Phương thức Thanh toán Quốc tế Chủ yếu",
    "description": "Tổng quan rủi ro và lựa chọn phương thức thanh toán quốc tế: Chuyển tiền (T/T), Nhờ thu (D/P, D/A theo URC 522), Ghi sổ (Open Account), CAD và Tín dụng chứng từ (L/C theo UCP 600).",
    "sortOrder": 3,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_m04",
    "classId": "public_lms_exim_080312",
    "title": "Chương 4: Đàm phán Hợp đồng Xuất nhập khẩu",
    "description": "Bản chất, nguyên tắc và quy trình 3 giai đoạn đàm phán ngoại thương; chiến lược BATNA – ZOPA; kỹ năng đàm phán 6 điều khoản trọng yếu và xử lý bế tắc liên văn hóa.",
    "sortOrder": 4,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_m05",
    "classId": "public_lms_exim_080312",
    "title": "Chương 5: Hợp đồng Mua bán Hàng hóa Quốc tế & Gia công Quốc tế",
    "description": "Khung pháp lý (CISG 1980, Luật Thương mại 2005), điều kiện hiệu lực, kết cấu chi tiết các điều khoản Hợp đồng ngoại thương và đặc thù Hợp đồng gia công quốc tế (CMT, FOB).",
    "sortOrder": 5,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_m06",
    "classId": "public_lms_exim_080312",
    "title": "Chương 6: Tổ chức Thực hiện Hợp đồng Xuất nhập khẩu",
    "description": "Quy trình chuẩn hóa thực hiện Hợp đồng Xuất khẩu và Hợp đồng Nhập khẩu từng bước: kiểm tra L/C, xin giấy phép, chuẩn bị hàng, thuê tàu/booking, mua bảo hiểm, giao hàng và xử lý khiếu nại.",
    "sortOrder": 6,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_m07",
    "classId": "public_lms_exim_080312",
    "title": "Chương 7: Các Chứng từ Thường sử dụng trong Kinh doanh XNK",
    "description": "Hệ thống chứng từ tài chính (Hối phiếu) và chứng từ thương mại (Commercial Invoice, Packing List, C/O các mẫu ưu đãi FTA, Vận đơn B/L & AWB, Chứng từ bảo hiểm, C/Q, Phytosanitary) + Bài tập Giữa kỳ RUB018b.",
    "sortOrder": 7,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_m08",
    "classId": "public_lms_exim_080312",
    "title": "Chương 8: Thủ tục Hải quan & Khai báo Hải quan Điện tử (ECUS5/VNACCS)",
    "description": "Khung pháp lý Luật Hải quan, phân loại mã HS 8 số, tính thuế XNK/TTĐB/GTGT bằng KaTeX, phân luồng Xanh–Vàng–Đỏ, quy trình khai báo trên VNACCS/VCIS & ECUS5 + Hồ sơ Thực hành & Đề Tổng hợp 15 câu.",
    "sortOrder": 8,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  }
];

  const items: LmsItem[] = [
  {
    "id": "exm_i00_guide",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m00",
    "itemType": "ARTICLE",
    "title": "Hướng dẫn lộ trình 15 tuần, Quy chế 20–20–60 & Chính sách AI-1",
    "summary": "Đề cương tổng thể học phần Quản trị xuất nhập khẩu (080312 • 4 Tín chỉ • 200 giờ), bản đồ 5 CLOs và hướng dẫn tự học.",
    "contentText": "# Chào mừng đến với khóa học Quản trị xuất nhập khẩu (080312)\n\nHọc phần **Quản trị xuất nhập khẩu (Export - Import Management — Mã HP: 080312)** thuộc khối kiến thức chuyên ngành Quản trị kinh doanh & Kinh doanh quốc tế. Khóa học được thiết kế theo chuẩn **VNEconomics LMS v2.2**, kết hợp chặt chẽ giữa **8 chương lý thuyết nền tảng (Tuần 1–9)** và **6 tuần thực hành nghiệp vụ sát thực tế doanh nghiệp (Tuần 10–15)**: từ đàm phán 6 điều khoản trọng yếu, soạn thảo hợp đồng ngoại thương song ngữ, lập bộ chứng từ xuất nhập khẩu cho đến khai báo hải quan điện tử trên phần mềm **ECUS5/VNACCS**.\n\n## 1. Cấu trúc thời lượng & Lộ trình 15 tuần (4 Tín chỉ • 200 giờ)\n\n| Giai đoạn | Tuần học | Nội dung trọng tâm | Hoạt động & Đầu ra |\n| :--- | :--- | :--- | :--- |\n| **Nền tảng & Quy tắc Quốc tế** | Tuần 1–4 | Chương 1 (Tổng quan XNK), Chương 2 (Incoterms 2020), Chương 3 (Thanh toán quốc tế) | 6 bài giảng, 3 video, 18 Flashcards, 3 Quiz chương |\n| **Đàm phán & Hợp đồng** | Tuần 5–6 | Chương 4 (Đàm phán HĐ XNK), Chương 5 (HĐ Mua bán QT & Gia công QT) | 4 bài giảng, 2 video, 12 Flashcards, 2 Quiz chương |\n| **Tổ chức thực hiện & Chứng từ** | Tuần 7–8 | Chương 6 (Thực hiện HĐ XNK), Chương 7 (Bộ chứng từ XNK) | 4 bài giảng, 2 video, 12 Flashcards, 2 Quiz + **Thuyết trình Giữa kỳ RUB018b (20%)** |\n| **Hải quan & Thực hành 6 tuần** | Tuần 9–15 | Chương 8 (Thủ tục Hải quan & ECUS5/VNACCS) + Thực hành 6 tuần tổng hợp | 2 bài giảng, 1 video, 6 Flashcards, Quiz C8 + **Hồ sơ Thực hành XNK** + **Đề Tổng hợp 15 câu** |\n\n## 2. Cơ cấu điểm đánh giá (Quy chế 20 – 20 – 60)\n\n- **Điểm Quá trình (20%):** Chuyên cần, hoàn thành bài giảng/Flashcards (RUB001 — 10%) và mức độ đóng góp làm việc nhóm thảo luận tình huống XNK (RUB011 — 10%).\n- **Điểm Giữa kỳ (20%):** Bài thuyết trình nhóm chuyên đề (RUB018b) gồm 5 tiêu chí: Hình thức trình bày (15%), Nội dung & lập luận học thuật (35%), Kỹ năng trình bày (15%), Phản biện & trả lời câu hỏi (25%), Làm việc nhóm & quản trị thời gian (10%).\n- **Điểm Cuối kỳ (60%):** Đánh giá tổng hợp lý thuyết – bài tập tình huống Incoterms, L/C, chứng từ, tính thuế hải quan và Hồ sơ thực hành XNK (Điểm đạt tối thiểu **4.0/10**).\n\n> [!IMPORTANT]\n> **Chính sách sử dụng Trí tuệ Nhân tạo (Mức dùng AI: AI-1 — Hỗ trợ nghiên cứu & định dạng có khai báo)**\n> Sinh viên được phép sử dụng công cụ AI để tra cứu thuật ngữ tiếng Anh chuyên ngành XNK, giải thích điều khoản UCP 600/Incoterms 2020 hoặc kiểm tra lỗi chính tả hợp đồng song ngữ. **Tuyệt đối không** dùng AI tạo lập chứng từ giả mạo hoặc sao chép nguyên văn bài phân tích tình huống mà không tự kiểm chứng bằng văn bản pháp lý hiện hành (Luật Hải quan, Nghị định hướng dẫn, biểu thuế XNK). Mọi bài nộp phải ghi rõ mục *Khai báo sử dụng AI*.",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {},
    "estimatedMinutes": 15,
    "sortOrder": 0,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i00_oer",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m00",
    "itemType": "DOCUMENT",
    "title": "Kho học liệu Mở OER & Cổng tra cứu Quốc tế (WTO, ICC, US Trade.gov, OpenStax)",
    "summary": "Danh mục 6 nguồn tài liệu mở chính thống đã kiểm duyệt truy cập trực tiếp phục vụ tra cứu Incoterms 2020, hiệp định WTO và giáo trình kinh doanh quốc tế.",
    "contentText": "### Danh mục học liệu mở chính thức của khóa học (đã kiểm duyệt 200 OK)\n\n1. **ICC — Official Incoterms® 2020 Rules**: [iccwbo.org/business-solutions/incoterms-rules/incoterms-2020](https://iccwbo.org/business-solutions/incoterms-rules/incoterms-2020/) — Trang chủ Phòng Thương mại Quốc tế về 11 điều kiện thương mại quốc tế hiện hành.\n2. **US International Trade Administration — Know Your Incoterms**: [trade.gov/know-your-incoterms](https://www.trade.gov/know-your-incoterms) — Hướng dẫn phân định chi phí, rủi ro và trách nhiệm thông quan cho doanh nghiệp XNK.\n3. **World Trade Organization (WTO)**: [wto.org](https://www.wto.org/) — Hệ thống hiệp định thương mại đa biên, thuế quan MFN, quy tắc xuất xứ và giải quyết tranh chấp.\n4. **International Business (University of Minnesota Open Textbook Library)**: [open.umn.edu/opentextbooks/textbooks/international-business](https://open.umn.edu/opentextbooks/textbooks/international-business) — Giáo trình mở về thương mại quốc tế, tỷ giá, thanh toán và chiến lược thâm nhập thị trường.\n5. **OpenStax — Introduction to Business**: [openstax.org/details/books/introduction-business](https://openstax.org/details/books/introduction-business) — Tài liệu nền tảng về chuỗi cung ứng toàn cầu và quản trị vận hành.\n6. **OpenStax — Business Ethics**: [openstax.org/details/books/business-ethics](https://openstax.org/details/books/business-ethics) — Chuẩn mực đạo đức kinh doanh, liêm chính hải quan và trách nhiệm xã hội (CLO5).",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "https://iccwbo.org/business-solutions/incoterms-rules/incoterms-2020/",
    "config": {},
    "estimatedMinutes": 10,
    "sortOrder": 1,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i01_a1",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m01",
    "itemType": "ARTICLE",
    "title": "Bài 1.1: Bản chất, Đặc điểm & Hệ sinh thái Chủ thể trong Hoạt động Xuất nhập khẩu",
    "summary": "Khái niệm kinh doanh XNK, 5 đặc trưng cốt lõi khác biệt với thương mại nội địa và bản đồ các chủ thể tham gia chuỗi cung ứng ngoại thương.",
    "contentText": "# Bài 1.1: Bản chất, Đặc điểm & Hệ sinh thái Chủ thể trong Hoạt động Xuất nhập khẩu\n\n## 1. Khái niệm và vai trò của hoạt động xuất nhập khẩu\n\nTrong nền kinh tế mở hiện đại, **hoạt động xuất nhập khẩu (Export - Import Operations)** là quá trình mua bán hàng hóa và dịch vụ giữa các chủ thể có trụ sở thương mại tại các quốc gia hoặc vùng lãnh thổ hải quan khác nhau, gắn liền với sự dịch chuyển hàng hóa qua biên giới quốc gia (hoặc vào/ra khu chế xuất, khu phi thuế quan) và thanh toán bằng ngoại tệ theo thông lệ quốc tế. Với Việt Nam — một trong những nền kinh tế có độ mở thương mại thuộc nhóm cao nhất thế giới (tổng kim ngạch XNK vượt mốc 700 tỷ USD và tham gia hơn 15 Hiệp định Thương mại Tự do thế hệ mới như EVFTA, CPTPP, RCEP) — năng lực **quản trị xuất nhập khẩu** là yếu tố sống còn quyết định biên lợi nhuận và năng lực cạnh tranh của doanh nghiệp.\n\nVề bản chất, **quản trị xuất nhập khẩu** là quá trình hoạch định, tổ chức, điều hành và kiểm soát toàn bộ chuỗi hoạt động từ nghiên cứu thị trường quốc tế, lựa chọn đối tác, đàm phán và ký kết hợp đồng ngoại thương, tổ chức vận tải – bảo hiểm – thanh toán quốc tế, lập bộ chứng từ thương mại đến thực hiện thủ tục hải quan và xử lý rủi ro sau thông quan.\n\n## 2. Năm đặc trưng cốt lõi phân biệt XNK với thương mại nội địa\n\nSo với giao dịch mua bán trong nước, kinh doanh xuất nhập khẩu có độ phức tạp cao hơn nhiều lần do 5 đặc trưng cấu trúc sau:\n\n1. **Chịu sự điều chỉnh đồng thời của đa hệ thống pháp luật:** Hợp đồng XNK không chỉ chịu sự chi phối của luật quốc gia người bán và người mua mà còn chịu tác động của các điều ước quốc tế (như Công ước Viên 1980 — **CISG**), hiệp định khu vực (WTO, FTA) và tập quán thương mại quốc tế (**Incoterms 2020**, **UCP 600**, **URC 522**).\n2. **Hàng hóa dịch chuyển qua biên giới hải quan và quãng đường dài:** Quá trình vận tải đa phương thức (đường biển, hàng không, đường sắt liên vận) làm phát sinh rủi ro tổn thất vật chất, chậm trễ lịch tàu (delay), kẹt cảng (port congestion) và yêu cầu nghiêm ngặt về kiểm dịch, kiểm tra chất lượng chuyên ngành.\n3. **Rủi ro tỷ giá hối đoái và kiểm soát ngoại hối:** Đồng tiền tính giá và thanh toán thường là ngoại tệ mạnh (USD, EUR, JPY, CNY). Một biến động tỷ giá chỉ 2%–3% trong chu kỳ 60–90 ngày từ lúc ký hợp đồng đến khi nhận tiền có thể xóa sạch toàn bộ lợi nhuận ròng của lô hàng nếu doanh nghiệp không có công cụ phòng ngừa (Forward, Option).\n4. **Rào cản thuế quan và phi thuế quan (Tariff & Non-Tariff Barriers):** Ngoài thuế nhập khẩu thông thường, doanh nghiệp phải đối mặt với hạn ngạch, quy tắc xuất xứ (Rules of Origin), tiêu chuẩn kỹ thuật (TBT), kiểm dịch động thực vật (SPS), cơ chế điều chỉnh biên giới carbon (CBAM của EU) và các biện pháp phòng vệ thương mại (chống bán phá giá, chống trợ cấp).\n5. **Khác biệt về ngôn ngữ, văn hóa kinh doanh và bất cân xứng thông tin:** Khoảng cách địa lý khiến việc thẩm định năng lực đối tác khó khăn hơn, đòi hỏi cơ chế trung gian bảo đảm thanh toán như ngân hàng (L/C) và đơn vị giám định độc lập (SGS, Vinacontrol, Intertek).\n\n> [!EXAMPLE]\n> **Tình huống thực tế 1.1 — Khi biến động tỷ giá và rào cản SPS bào mòn lợi nhuận xuất khẩu**\n> Một doanh nghiệp chế biến thủy sản tại Cần Thơ ký hợp đồng xuất khẩu 2 container tôm đông lạnh sang Nhật Bản trị giá 240.000 USD, giao hàng sau 60 ngày, thanh toán trả chậm 30 ngày. Nếu không dự phòng rủi ro kiểm nghiệm dư lượng kháng sinh theo tiêu chuẩn SPS của Bộ Y tế Nhật Bản và không dự trù biến động cước tàu lạnh (Reefer Container), chỉ cần một lô hàng bị giữ kiểm hóa 10 ngày tại cảng Tokyo sẽ phát sinh phí cắm điện (Plug-in/Monitoring fee) và phí lưu bãi (Demurrage) lên tới 4.500–6.000 USD, tương đương 2,5% giá trị lô hàng.\n\n## 3. Hệ sinh thái các chủ thể tham gia chuỗi nghiệp vụ XNK\n\nMột giao dịch xuất nhập khẩu tiêu chuẩn không bao giờ chỉ diễn ra giữa người bán và người mua. Nhà quản trị XNK phải điều phối nhịp nhàng **7 nhóm chủ thể** trong hệ sinh thái ngoại thương:\n\n| Nhóm chủ thể | Vai trò cốt lõi trong chuỗi XNK | Chứng từ / Đầu ra chính |\n| :--- | :--- | :--- |\n| **Người xuất khẩu (Exporter/Shipper)** | Sản xuất/thu gom hàng, ký HĐ, chuẩn bị hàng, làm thủ tục xuất khẩu, lập bộ chứng từ | Commercial Invoice, Packing List |\n| **Người nhập khẩu (Importer/Consignee)** | Đặt hàng, mở L/C hoặc chuyển tiền, thông quan nhập khẩu, nhận hàng tại cảng đích | Purchase Order, Tờ khai nhập khẩu |\n| **Hãng tàu / Hãng bay / Forwarder (Logistics)** | Đặt chỗ (Booking), đóng gói, vận chuyển quốc tế, phát hành vận đơn | Master B/L, House B/L, AWB, D/O |\n| **Ngân hàng Thương mại (Issuing / Advising Bank)** | Trung gian thanh toán, mở & thông báo L/C, kiểm tra bộ chứng từ, tài trợ thương mại | Swift MT700 (L/C), Điện chuyển tiền MT103 |\n| **Công ty Bảo hiểm Hàng hóa** | Đánh giá rủi ro hành trình, cấp đơn bảo hiểm (ICC A/B/C), bồi thường tổn thất | Insurance Policy / Certificate |\n| **Cơ quan Hải quan & Quản lý chuyên ngành** | Kiểm tra hồ sơ, mã HS, thu thuế XNK, kiểm dịch thực vật/động vật, cấp C/O | Tờ khai thông quan, Phytosanitary, C/O |\n| **Tổ chức Giám định Độc lập (Inspection)** | Kiểm tra số lượng, chất lượng, quy cách đóng gói, hun trùng trước khi xếp hàng | Certificate of Quality/Quantity, Fumigation |\n\n> [!TIP]\n> **Mẹo thực hành quản trị chuỗi chủ thể:** Khi mới tiếp quản phòng XNK, hãy lập ngay một **Bảng danh bạ chuỗi cung ứng (Trade Partner Matrix)** gồm tối thiểu 2 hãng Forwarder tuyến chính, 2 ngân hàng có phí thanh toán quốc tế cạnh tranh và 1 đơn vị giám định uy tín để luôn có phương án dự phòng khi mùa cao điểm (Peak Season) xảy ra thiếu vỏ container.\n> Nguồn: Tham khảo tổng quan thương mại toàn cầu tại [WTO](https://www.wto.org/) và giáo trình [International Business (UMN OTL)](https://open.umn.edu/opentextbooks/textbooks/international-business).",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {},
    "estimatedMinutes": 25,
    "sortOrder": 0,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i01_a2",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m01",
    "itemType": "ARTICLE",
    "title": "Bài 1.2: Các Hình thức Xuất nhập khẩu & Nội dung Cốt lõi của Quản trị XNK",
    "summary": "Phân loại các hình thức XNK (trực tiếp, ủy thác, gia công, SXXK, tạm nhập tái xuất, tại chỗ) và 4 chức năng quản trị XNK tại doanh nghiệp.",
    "contentText": "# Bài 1.2: Các Hình thức Xuất nhập khẩu & Nội dung Cốt lõi của Quản trị XNK\n\n## 1. Phân loại các hình thức kinh doanh xuất nhập khẩu phổ biến\n\nTùy vào năng lực tài chính, giấy phép kinh doanh, mạng lưới đối tác và chính sách thuế quan của từng loại hình hải quan, doanh nghiệp tại Việt Nam thường triển khai **6 hình thức xuất nhập khẩu** chủ yếu:\n\n1. **Xuất nhập khẩu trực tiếp (Direct Exporting / Importing):** Doanh nghiệp trực tiếp đứng tên ký kết hợp đồng ngoại thương với đối tác nước ngoài, tự chịu trách nhiệm giao nhận, thanh toán và thông quan. Hình thức này giúp doanh nghiệp chủ động định giá, nắm giữ tệp khách hàng quốc tế và tối đa hóa biên lợi nhuận, nhưng đòi hỏi đội ngũ nhân sự XNK chuyên môn cao.\n2. **Xuất nhập khẩu ủy thác (Entrusted / Consignment Exporting – Importing):** Doanh nghiệp chưa có kinh nghiệm, chưa đủ điều kiện giấy phép hoặc không muốn trực tiếp giao dịch ngoại tệ sẽ ký *Hợp đồng ủy thác* với một công ty thương mại trung gian (bên nhận ủy thác) để thực hiện thay toàn bộ quy trình và trả một khoản **phí ủy thác (Entrustment Fee)**, thường từ 0,5%–2% trị giá lô hàng.\n3. **Gia công quốc tế (International Processing — CMT / OEM):** Bên đặt gia công nước ngoài cung cấp toàn bộ hoặc một phần nguyên phụ liệu, thiết kế mẫu mã; bên nhận gia công tại Việt Nam sử dụng nhà xưởng, nhân công để sản xuất thành phẩm, xuất trả lại và nhận **tiền công gia công**. Nguyên liệu nhập gia công được **miễn thuế nhập khẩu và thuế GTGT**, nhưng phải làm báo cáo quyết toán định mức chặt chẽ với cơ quan hải quan.\n4. **Sản xuất xuất khẩu (Export Manufacturing — SXXK):** Doanh nghiệp tự mua nguyên liệu từ nước ngoài về sản xuất thành phẩm rồi xuất khẩu sang thị trường quốc tế. Khác với gia công, doanh nghiệp SXXK làm chủ quyền sở hữu nguyên liệu và thành phẩm, đồng thời vẫn được hưởng cơ chế miễn thuế nhập khẩu đối với nguyên liệu đưa vào sản xuất hàng xuất khẩu theo Luật Thuế XNK.\n5. **Tạm nhập – Tái xuất và Chuyển khẩu (Temporary Import for Re-export & Merchanting):** Hàng hóa được đưa từ nước ngoài vào Việt Nam, làm thủ tục tạm nhập rồi xuất sang nước thứ ba mà không qua chế biến làm thay đổi bản chất hàng hóa. Hoạt động này đòi hỏi quản trị chặt thời hạn lưu giữ tại Việt Nam (tối đa 60 ngày, được gia hạn theo quy định) và ký quỹ bảo đảm thuế.\n6. **Xuất nhập khẩu tại chỗ (On-spot Export / Import):** Hàng hóa được sản xuất tại Việt Nam và giao trực tiếp cho một doanh nghiệp khác tại Việt Nam (thường là doanh nghiệp chế xuất — EPE) theo chỉ định của thương nhân nước ngoài. Mặc dù hàng không rời khỏi lãnh thổ địa lý Việt Nam, các bên vẫn phải mở tờ khai hải quan xuất/nhập khẩu tại chỗ theo đúng quy định pháp luật.\n\n> [!EXAMPLE]\n> **Tình huống thực tế 1.2 — Lựa chọn giữa Gia công (E21/E52) và Sản xuất xuất khẩu (E31/E62)**\n> Một công ty dệt may tại Bình Dương nhận đơn hàng 50.000 áo sơ mi cho thương hiệu thời trang châu Âu. Ở năm đầu tiên thiếu vốn lưu động mua vải nhập khẩu, công ty chọn mô hình **Gia công CMT** (khách hàng cấp vải và phụ liệu, công ty chỉ thu 3,2 USD/áo tiền công). Sau 2 năm tích lũy vốn và xây dựng chuỗi cung ứng vải trong nước đáp ứng quy tắc xuất xứ EVFTA, công ty chuyển sang mô hình **SXXK (FOB)**, tự mua nguyên liệu và bán áo thành phẩm giá 14,5 USD/áo, nâng biên lợi nhuận gộp từ 12% lên 24%.\n\n## 2. Nội dung cốt lõi của quản trị xuất nhập khẩu theo chu trình PDCA\n\nĐể vận hành phòng xuất nhập khẩu bài bản và kiểm soát rủi ro xuyên suốt từ đầu vào đến đầu ra, nhà quản trị cần làm chủ 4 trụ cột quản trị sau:\n\n- **Hoạch định chiến lược XNK (Planning):** Nghiên cứu dung lượng thị trường, phân tích cơ cấu thuế suất ưu đãi FTA (EVFTA, CPTPP, RCEP), lập kế hoạch nguồn hàng, dự toán giá thành xuất khẩu theo từng điều kiện Incoterms và xây dựng ngân sách ngoại tệ.\n- **Tổ chức bộ máy và quy trình nghiệp vụ (Organizing):** Phân tách rõ chức năng giữa *Kinh doanh XNK (Sales/Purchasing)*, *Chứng từ (Docs)* và *Giao nhận hiện trường (Ops/Cus)* nhằm thiết lập cơ chế kiểm soát chéo (Four-eyes Principle), tránh để một cá nhân vừa ký giá vừa duyệt chứng từ thanh toán.\n- **Điều hành thực thi hợp đồng (Leading & Executing):** Giám sát tiến độ sản xuất (ETD), kiểm soát lịch tàu (Cut-off time, Closing time), đối chiếu bộ chứng từ trước khi xuất trình ngân hàng và phối hợp xử lý các tình huống phát sinh tại cảng.\n- **Kiểm soát tuân thủ và đánh giá hiệu quả (Controlling):** Theo dõi các chỉ số KPI cốt lõi như tỷ lệ bộ chứng từ sạch ngay lần đầu (*First-time Clean Docs Rate ≥ 95%*), tỷ lệ lô hàng thông quan đúng hạn, chi phí logistics/doanh thu xuất khẩu và tuân thủ tuyệt đối đạo đức nghề nghiệp – liêm chính hải quan (CLO5).\n\n> [!WARNING]\n> **Cảnh báo rủi ro tuân thủ pháp lý và đạo đức nghề nghiệp (CLO5):** Tuyệt đối không thực hiện hành vi **gian lận trị giá hải quan (khai hai giá / hóa đơn kép)**, khai sai mã HS để trốn thuế hoặc làm giả Giấy chứng nhận xuất xứ (C/O) nhằm lẩn tránh thuế phòng vệ thương mại. Ngoài việc bị truy thu thuế, phạt hành chính nặng và truy cứu trách nhiệm hình sự, doanh nghiệp vi phạm sẽ bị đưa vào danh sách kiểm tra luồng Đỏ toàn hệ thống và mất uy tín vĩnh viễn với đối tác quốc tế.\n\n## 3. Liên kết kiến thức sang các chương tiếp theo\n\nToàn bộ 7 chương còn lại của khóa học sẽ đi sâu vào từng mắt xích của quy trình quản trị XNK: **Incoterms 2020 (Chương 2)** giúp định giá và phân định rủi ro; **Thanh toán quốc tế (Chương 3)** bảo vệ dòng tiền; **Đàm phán & Hợp đồng (Chương 4–5)** tạo hành lang pháp lý; và **Thực hiện HĐ – Chứng từ – Hải quan điện tử (Chương 6–8)** hiện thực hóa lợi nhuận thương vụ.",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {},
    "estimatedMinutes": 25,
    "sortOrder": 1,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i01_video",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m01",
    "itemType": "VIDEO",
    "title": "Video Chương 1: International Trade 101 — Nền tảng Thương mại Quốc tế (Federal Reserve Bank of St. Louis)",
    "summary": "Video học thuật giải thích trực quan bản chất thương mại quốc tế, lợi thế so sánh, xuất nhập khẩu và tác động của chính sách thương mại.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "https://www.youtube.com/watch?v=YiZn5fpPHgY",
    "config": {},
    "estimatedMinutes": 10,
    "sortOrder": 2,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i01_flashcards",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m01",
    "itemType": "FLASHCARDS",
    "title": "Flashcards Chương 1: Thuật ngữ Nền tảng Quản trị Xuất nhập khẩu (6 thẻ)",
    "summary": "Ôn nhanh 6 khái niệm cốt lõi: XNK trực tiếp/ủy thác, SXXK vs Gia công, Rào cản SPS/TBT và Nguyên tắc kiểm soát chéo.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {
      "flashcards": [
        {
          "id": "exm_i01_flashcards_fc1",
          "front": "Sự khác biệt cốt lõi giữa Xuất nhập khẩu trực tiếp và Ủy thác XNK là gì?",
          "back": "XNK trực tiếp: doanh nghiệp tự đứng tên ký HĐ ngoại thương, giao nhận và thông quan. XNK ủy thác: thuê công ty thương mại trung gian đứng tên thực hiện thay và trả phí ủy thác (0,5%–2%).",
          "hint": "Ai là người đứng tên trên hợp đồng và tờ khai?"
        },
        {
          "id": "exm_i01_flashcards_fc2",
          "front": "Phân biệt loại hình Gia công quốc tế (CMT) và Sản xuất xuất khẩu (SXXK)?",
          "back": "Gia công (CMT): đối tác nước ngoài cấp nguyên liệu, DN chỉ nhận tiền công gia công. SXXK: DN tự mua nguyên liệu, làm chủ sở hữu thành phẩm và chủ động định giá bán xuất khẩu.",
          "hint": "Quyền sở hữu nguyên liệu và thành phẩm thuộc về ai?"
        },
        {
          "id": "exm_i01_flashcards_fc3",
          "front": "Rào cản TBT và SPS trong thương mại quốc tế là gì?",
          "back": "TBT (Technical Barriers to Trade): rào cản kỹ thuật về quy chuẩn, nhãn mác, an toàn sản phẩm. SPS (Sanitary and Phytosanitary): biện pháp kiểm dịch động thực vật và an toàn thực phẩm.",
          "hint": "Hai hiệp định phi thuế quan quan trọng của WTO."
        },
        {
          "id": "exm_i01_flashcards_fc4",
          "front": "Ba bộ phận chức năng chính trong một phòng XNK tiêu chuẩn là gì?",
          "back": "1) Kinh doanh XNK (Sales/Purchasing), 2) Chứng từ (Docs — lập/kiểm tra bộ chứng từ & thanh toán), 3) Giao nhận hiện trường (Ops/Cus — làm thủ tục cảng, hải quan, kéo container).",
          "hint": "Mô hình 3 chân kiềng giúp kiểm soát chéo rủi ro."
        },
        {
          "id": "exm_i01_flashcards_fc5",
          "front": "Xuất nhập khẩu tại chỗ (On-spot Export/Import) là gì?",
          "back": "Giao dịch hàng hóa được sản xuất và giao nhận ngay trong lãnh thổ Việt Nam (thường với doanh nghiệp chế xuất — EPE) theo chỉ định của thương nhân nước ngoài, vẫn phải mở tờ khai hải quan.",
          "hint": "Hàng không qua biên giới địa lý nhưng vẫn qua ranh giới hải quan."
        },
        {
          "id": "exm_i01_flashcards_fc6",
          "front": "Tại sao doanh nghiệp XNK không được khai hai giá (hóa đơn kép) để giảm thuế?",
          "back": "Hành vi gian lận trị giá hải quan vi phạm nghiêm trọng pháp luật và đạo đức nghề nghiệp (CLO5), dẫn đến truy thu thuế, phạt nặng, bị phân luồng Đỏ dài hạn và có thể bị truy cứu hình sự.",
          "hint": "Liên hệ chuẩn mực liêm chính hải quan."
        }
      ]
    },
    "estimatedMinutes": 10,
    "sortOrder": 3,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i01_quiz",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m01",
    "itemType": "PRACTICE_QUIZ",
    "title": "Quiz Chương 1: Tổng quan về Quản trị Xuất nhập khẩu (6 câu • 10 phút)",
    "summary": "Kiểm tra hiểu biết về đặc trưng XNK, phân loại hình thức kinh doanh ngoại thương, vai trò các chủ thể và tuân thủ đạo đức nghề nghiệp.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {
      "timeLimitMinutes": 10,
      "shuffleQuestions": true,
      "questions": [
        {
          "id": "exm_q01_1",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Chương 1",
          "content": "Đặc trưng nào sau đây làm cho kinh doanh xuất nhập khẩu có độ phức tạp pháp lý cao hơn hẳn thương mại nội địa?",
          "options": [
            {
              "id": "a",
              "text": "Chịu sự điều chỉnh đồng thời của luật quốc gia các bên, điều ước quốc tế (CISG, WTO) và tập quán thương mại quốc tế (Incoterms, UCP 600)"
            },
            {
              "id": "b",
              "text": "Chỉ chịu sự điều chỉnh duy nhất của Bộ luật Dân sự nước người bán"
            },
            {
              "id": "c",
              "text": "Không cần lập hợp đồng bằng văn bản khi giao dịch qua biên giới"
            },
            {
              "id": "d",
              "text": "Luôn thanh toán bằng đồng nội tệ của nước xuất khẩu"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Giao dịch XNK mang yếu tố nước ngoài nên đồng thời chịu sự chi phối của luật quốc gia, các điều ước quốc tế như CISG 1980 và tập quán thương mại như Incoterms 2020, UCP 600."
        },
        {
          "id": "exm_q01_2",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Chương 1",
          "content": "Trong hệ sinh thái các chủ thể tham gia chuỗi XNK, tổ chức nào chịu trách nhiệm phát hành Vận đơn (Bill of Lading) và cấp Lệnh giao hàng (D/O)?",
          "options": [
            {
              "id": "a",
              "text": "Hãng tàu hoặc Công ty giao nhận vận tải (Carrier / Forwarder)"
            },
            {
              "id": "b",
              "text": "Ngân hàng thông báo L/C (Advising Bank)"
            },
            {
              "id": "c",
              "text": "Phòng Thương mại và Công nghiệp cấp C/O"
            },
            {
              "id": "d",
              "text": "Cơ quan kiểm dịch thực vật tại cảng xuất"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Hãng tàu hoặc Forwarder (đại lý gom hàng/NVOCC) là chủ thể trực tiếp tổ chức vận chuyển quốc tế, phát hành B/L (Master B/L hoặc House B/L) và cấp Lệnh giao hàng D/O tại cảng đích."
        },
        {
          "id": "exm_q01_3",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Chương 1",
          "content": "Điểm khác biệt căn bản nhất giữa hình thức Sản xuất xuất khẩu (SXXK) và Gia công quốc tế (CMT) là gì?",
          "options": [
            {
              "id": "a",
              "text": "Ở SXXK, doanh nghiệp tự mua nguyên liệu và sở hữu thành phẩm để xuất bán; ở Gia công, đối tác nước ngoài cung cấp nguyên liệu và DN chỉ hưởng tiền công"
            },
            {
              "id": "b",
              "text": "Ở SXXK, doanh nghiệp không được miễn thuế nhập khẩu nguyên liệu đầu vào"
            },
            {
              "id": "c",
              "text": "Ở Gia công quốc tế, doanh nghiệp không cần làm báo cáo quyết toán hải quan"
            },
            {
              "id": "d",
              "text": "SXXK chỉ áp dụng cho dịch vụ phần mềm, không áp dụng cho hàng hóa hữu hình"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Cả hai loại hình đều được miễn thuế nhập khẩu nguyên liệu theo quy định, nhưng ở SXXK doanh nghiệp làm chủ quyền sở hữu nguyên liệu và thành phẩm, còn gia công chỉ thu tiền công."
        },
        {
          "id": "exm_q01_4",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Chương 1",
          "content": "Một lô hàng thanh long xuất khẩu sang thị trường EU bị yêu cầu kiểm tra dư lượng thuốc bảo vệ thực vật và chứng nhận kiểm dịch thực vật. Đây là ví dụ của loại rào cản nào?",
          "options": [
            {
              "id": "a",
              "text": "Rào cản kiểm dịch động thực vật và an toàn thực phẩm (SPS)"
            },
            {
              "id": "b",
              "text": "Thuế chống bán phá giá (Anti-dumping Duty)"
            },
            {
              "id": "c",
              "text": "Hạn ngạch thuế quan (Tariff-Rate Quota)"
            },
            {
              "id": "d",
              "text": "Cơ chế hạn chế xuất khẩu tự nguyện (VER)"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Các yêu cầu về kiểm dịch thực vật, dư lượng thuốc bảo vệ thực vật và vệ sinh an toàn thực phẩm thuộc phạm vi Hiệp định SPS (Sanitary and Phytosanitary Measures) của WTO."
        },
        {
          "id": "exm_q01_5",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Chương 1",
          "content": "Một doanh nghiệp SME lần đầu nhập khẩu 1 dây chuyền máy móc trị giá 180.000 USD từ Đức nhưng chưa có nhân sự XNK và chưa am hiểu thủ tục kiểm tra chất lượng chuyên ngành. Giải pháp tổ chức nào tối ưu nhất để giảm rủi ro cho lô đầu tiên?",
          "options": [
            {
              "id": "a",
              "text": "Ký hợp đồng Nhập khẩu ủy thác với một công ty dịch vụ XNK uy tín, đồng thời cử nhân sự đi kèm để học quy trình cho các lô sau"
            },
            {
              "id": "b",
              "text": "Tự mở tờ khai bằng cách nhờ nhà cung cấp Đức ghi giảm 50% giá trị hóa đơn để giảm rủi ro thuế"
            },
            {
              "id": "c",
              "text": "Chuyển sang hình thức Tạm nhập – Tái xuất để không phải nộp thuế nhập khẩu"
            },
            {
              "id": "d",
              "text": "Thanh toán trước 100% bằng T/T không cần hợp đồng để tiết kiệm thời gian"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Nhập khẩu ủy thác giúp doanh nghiệp mới tận dụng kinh nghiệm thông quan, kiểm tra chuyên ngành và mạng lưới logistics của đơn vị chuyên nghiệp với mức phí hợp lý, đồng thời tuân thủ đúng pháp luật."
        },
        {
          "id": "exm_q01_6",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Chương 1",
          "content": "Trong quản trị phòng XNK, tại sao cần tách bạch nhiệm vụ giữa nhân viên Kinh doanh XNK (chốt giá, chọn nhà cung cấp) và nhân viên Chứng từ/Kế toán thanh toán (kiểm tra hồ sơ, lập lệnh chuyển tiền)?",
          "options": [
            {
              "id": "a",
              "text": "Nhằm thiết lập cơ chế kiểm soát chéo (Four-eyes Principle), ngăn ngừa gian lận giá, xung đột lợi ích và sai sót chứng từ trọng yếu"
            },
            {
              "id": "b",
              "text": "Nhằm tăng tối đa số lượng nhân sự để đạt tiêu chuẩn doanh nghiệp ưu tiên"
            },
            {
              "id": "c",
              "text": "Vì pháp luật hải quan cấm nhân viên kinh doanh được xem hóa đơn thương mại"
            },
            {
              "id": "d",
              "text": "Để giảm thời gian vận chuyển đường biển từ cảng xuất đến cảng đích"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Nguyên tắc kiểm soát chéo tách bạch khâu thương lượng giá với khâu kiểm tra chứng từ và giải ngân giúp giảm thiểu sai sót nghiệp vụ cũng như phòng ngừa rủi ro đạo đức và gian lận nội bộ."
        }
      ],
      "passPercent": 50
    },
    "estimatedMinutes": 10,
    "sortOrder": 4,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i02_a1",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m02",
    "itemType": "ARTICLE",
    "title": "Bài 2.1: Cấu trúc 11 Điều kiện Incoterms 2020 & Phân định Rủi ro – Chi phí",
    "summary": "Phạm vi điều chỉnh của Incoterms 2020, phân nhóm 7 điều kiện đa phương thức và 4 điều kiện đường biển, cùng các điểm đổi mới quan trọng so với 2010.",
    "contentText": "# Bài 2.1: Cấu trúc 11 Điều kiện Incoterms 2020 & Phân định Rủi ro – Chi phí\n\n## 1. Bản chất và giới hạn phạm vi điều chỉnh của Incoterms 2020\n\n**Incoterms (International Commercial Terms)** là bộ quy tắc thương mại quốc tế do **Phòng Thương mại Quốc tế (ICC)** ban hành nhằm chuẩn hóa cách diễn giải các điều kiện giao hàng trong hợp đồng mua bán hàng hóa. Phiên bản hiện hành **Incoterms® 2020** (có hiệu lực từ 01/01/2020) trả lời dứt khoát 3 câu hỏi cốt lõi cho mỗi giao dịch ngoại thương:\n- **Nghĩa vụ (Obligations):** Ai làm gì giữa người bán và người mua (thuê tàu, mua bảo hiểm, làm thủ tục hải quan xuất/nhập khẩu)?\n- **Rủi ro (Risk):** Điểm địa lý và thời điểm chính xác nào rủi ro mất mát, hư hỏng hàng hóa chuyển từ người bán sang người mua?\n- **Chi phí (Costs):** Ai chịu từng khoản chi phí dọc hành trình vận tải từ xưởng người bán đến kho người mua?\n\n> [!WARNING]\n> **Hiểu lầm phổ biến nhất về Incoterms:** Incoterms **KHÔNG** phải là luật bắt buộc (chỉ có hiệu lực khi các bên dẫn chiếu rõ trong hợp đồng, ví dụ: *CIF Ho Chi Minh Port, Incoterms 2020*). Quan trọng hơn, Incoterms **KHÔNG điều chỉnh** thời điểm chuyển giao quyền sở hữu hàng hóa, phương thức thanh toán, hậu quả vi phạm hợp đồng hay giải quyết tranh chấp.\n\n## 2. Phân loại 11 điều kiện Incoterms 2020 theo phương thức vận tải\n\nIncoterms 2020 chia 11 điều kiện thành **2 nhóm lớn** dựa trên phương thức vận tải (chứ không chỉ chia theo 4 nhóm chữ cái E–F–C–D như thói quen cũ):\n\n### Nhóm 1: 7 điều kiện áp dụng cho MỌI phương thức vận tải (kể cả vận tải đa phương thức & container)\n| Mã | Tên đầy đủ | Điểm chuyển giao rủi ro | Nghĩa vụ Hải quan (XK / NK) | Thuê vận tải chính & Bảo hiểm |\n| :--- | :--- | :--- | :--- | :--- |\n| **EXW** | Ex Works (Giao tại xưởng) | Tại cơ sở người bán (chưa xếp lên xe) | Mua / Mua | Người mua thuê vận tải |\n| **FCA** | Free Carrier (Giao cho người chuyên chở) | Giao cho người chuyên chở tại địa điểm chỉ định | Bán / Mua | Người mua thuê vận tải |\n| **CPT** | Carriage Paid To (Cước phí trả tới) | Giao cho người chuyên chở đầu tiên | Bán / Mua | Người bán trả cước chính |\n| **CIP** | Carriage and Insurance Paid To | Giao cho người chuyên chở đầu tiên | Bán / Mua | Bán trả cước + **Bảo hiểm ICC (A)** |\n| **DAP** | Delivered at Place (Giao tại nơi đến) | Hàng sẵn sàng dỡ tại nơi đến | Bán / Mua | Người bán chịu tới nơi đến |\n| **DPU** | Delivered at Place Unloaded (Giao đã dỡ) | **Đã dỡ hàng xuống** tại nơi đến | Bán / Mua | Bán chịu tới khi dỡ xong |\n| **DDP** | Delivered Duty Paid (Giao đã nộp thuế) | Hàng sẵn sàng dỡ tại nơi đến | **Bán / Bán** | Người bán chịu tối đa (gồm thuế NK) |\n\n### Nhóm 2: 4 điều kiện CHỈ áp dụng cho vận tải đường biển và thủy nội địa\n| Mã | Tên đầy đủ | Điểm chuyển giao rủi ro | Điểm lưu ý thực tiễn |\n| :--- | :--- | :--- | :--- |\n| **FAS** | Free Alongside Ship (Giao dọc mạn tàu) | Đặt dọc mạn tàu tại cảng xếp | Thường dùng cho hàng rời, gỗ, ngũ cốc |\n| **FOB** | Free On Board (Giao lên tàu) | **Hàng đã đặt an toàn trên boong tàu** tại cảng xếp | Rất phổ biến nhưng ICC khuyến cáo dùng FCA cho hàng container |\n| **CFR** | Cost and Freight (Tiền hàng và Cước phí) | Hàng đã đặt trên boong tàu tại cảng xếp | Điểm chuyển rủi ro (cảng xếp) KHÁC điểm chuyển chi phí (cảng dỡ) |\n| **CIF** | Cost, Insurance and Freight | Hàng đã đặt trên boong tàu tại cảng xếp | Bán mua bảo hiểm mức tối thiểu **ICC (C)** |\n\n## 3. Những điểm đổi mới cốt lõi của Incoterms 2020 so với 2010\n\n1. **Đổi tên DAT thành DPU (Delivered at Place Unloaded):** Mở rộng địa điểm giao hàng đã dỡ xuống không chỉ ở bến bãi (Terminal) mà ở bất kỳ địa điểm nào có thiết bị dỡ hàng (kho, công trường). Đây là điều kiện duy nhất người bán phải chịu trách nhiệm dỡ hàng tại nơi đến.\n2. **Nâng mức bảo hiểm bắt buộc của CIP lên ICC (A):** Trong khi **CIF** vẫn giữ mức bảo hiểm tối thiểu **ICC (C)** (phù hợp hàng nguyên liệu, hàng rời), **CIP** nâng lên mức bảo hiểm mọi rủi ro **ICC (A)** (110% giá trị hợp đồng) nhằm bảo vệ tốt hơn cho hàng công nghiệp, linh kiện điện tử giá trị cao đi bằng container hoặc máy bay.\n3. **Bổ sung tùy chọn Vận đơn có ghi chú \"On-board\" cho FCA:** Cho phép người mua chỉ thị người chuyên chở phát hành Vận đơn đã xếp hàng lên tàu (*On-board Bill of Lading*) cho người bán khi giao hàng theo điều kiện FCA để đáp ứng yêu cầu thanh toán L/C ngân hàng.\n4. **Cho phép sử dụng phương tiện vận tải tự có:** Ở các điều kiện FCA, DAP, DPU, DDP, người bán hoặc người mua được phép tự vận chuyển hàng bằng đội xe của mình thay vì bắt buộc phải ký hợp đồng vận tải với bên thứ ba.\n\n> [!EXAMPLE]\n> **Tình huống thực tế 2.1 — Cạm bẫy \"Hai điểm tới hạn\" ở nhóm C (CFR/CIF/CPT/CIP)**\n> Công ty X tại TP.HCM xuất khẩu 1 container hạt điều sang cảng Rotterdam theo điều kiện **CIF Rotterdam Port, Incoterms 2020**. Trong hành trình qua Biển Đỏ, tàu gặp sự cố cháy container làm hư hỏng toàn bộ lô hàng. Người mua Hà Lan từ chối thanh toán vì cho rằng người bán phải chịu trách nhiệm cho tới cảng Rotterdam. **Phân tích:** Người mua đã nhầm lẫn giữa *điểm phân chia chi phí* (Rotterdam) và *điểm chuyển giao rủi ro* (boong tàu tại cảng Cát Lái). Khi hàng đã xếp lên tàu an toàn tại Cát Lái, rủi ro đã chuyển sang người mua; người mua vẫn phải thanh toán bộ chứng từ hợp lệ và dùng Đơn bảo hiểm do người bán mua để đòi bồi thường từ công ty bảo hiểm.\n\n> [!TIP]\n> **Mẹo ghi nhớ nhanh 11 điều kiện:** Nhóm **E** (trách nhiệm người bán thấp nhất) → Nhóm **F** (người mua trả cước chính) → Nhóm **C** (người bán trả cước chính, nhưng rủi ro chuyển ngay tại nước xuất khẩu!) → Nhóm **D** (người bán chịu cả cước và rủi ro tới tận nước nhập khẩu).\n> Nguồn: Tham khảo trực tiếp bảng phân bổ nghĩa vụ tại [ICC Incoterms 2020](https://iccwbo.org/business-solutions/incoterms-rules/incoterms-2020/) và [US Trade.gov — Know Your Incoterms](https://www.trade.gov/know-your-incoterms).",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {},
    "estimatedMinutes": 25,
    "sortOrder": 0,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i02_a2",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m02",
    "itemType": "ARTICLE",
    "title": "Bài 2.2: Nghệ thuật Lựa chọn Incoterms & Công thức Quy đổi Giá FOB – CFR – CIF – CIP",
    "summary": "Tiêu chí chọn điều kiện Incoterms có lợi cho doanh nghiệp Việt Nam và hệ thống công thức KaTeX tính phí bảo hiểm, quy đổi giá chào hàng.",
    "contentText": "# Bài 2.2: Nghệ thuật Lựa chọn Incoterms & Công thức Quy đổi Giá FOB – CFR – CIF – CIP\n\n## 1. Công thức quy đổi giá xuất khẩu giữa FOB, CFR, CIF và CIP\n\nTrong đàm phán ngoại thương, khách hàng nước ngoài thường yêu cầu chào giá theo nhiều điều kiện khác nhau (ví dụ: so sánh báo giá **FOB** với **CIF** hoặc **CIP**). Nhà quản trị XNK bắt buộc phải tính toán chính xác mức quy đổi để không bị hụt biên lợi nhuận do tính thiếu phí bảo hiểm hay phụ phí địa phương (*Local Charges*).\n\n### Công thức liên hệ giữa FOB, CFR và CIF\nGọi $F$ là cước phí vận tải chặng chính (*Ocean Freight* hoặc *Air Freight*), $I$ là phí bảo hiểm hàng hóa (*Insurance Premium*), và $R$ là tỷ lệ phí bảo hiểm (*Insurance Rate*, tính theo phần trăm). Thông thường theo tập quán quốc tế (UCP 600 & Incoterms 2020), giá trị bảo hiểm tối thiểu bằng **110% trị giá CIF/CIP** (nhằm bù đắp thêm 10% lợi nhuận kỳ vọng của người mua):\n\n$$CFR = FOB + F$$\n\n$$CIF = CFR + I = FOB + F + I$$\n\nDo phí bảo hiểm được tính trên giá trị bảo hiểm $V_{ins} = 1,1 \times CIF$, ta có phương trình:\n\n$$I = 1,1 \times CIF \times R$$\n\nThay $I$ vào phương trình $CIF = CFR + I$ và giải tìm $CIF$, ta thu được **công thức chuẩn quốc tế quy đổi từ FOB/CFR sang CIF**:\n\n$$CIF = \frac{FOB + F}{1 - 1,1 \times R} = \frac{CFR}{1 - 1,1 \times R}$$\n\nVà phí bảo hiểm phải trả cho công ty bảo hiểm là:\n\n$$I = CIF - CFR = \frac{1,1 \times CFR \times R}{1 - 1,1 \times R}$$\n\n*(Lưu ý: Nếu hợp đồng thỏa thuận tỷ lệ bảo hiểm khác 110%, ví dụ $k = 1,15$ cho 115%, ta chỉ cần thay $1,1$ bằng $k$. Công thức tương tự áp dụng cho việc quy đổi từ FCA sang CPT và CIP bằng cách thay $FOB$ bằng $FCA$ và dùng tỷ lệ phí $R$ của gói **ICC (A)**).*\n\n> [!EXAMPLE]\n> **Ví dụ tính toán có lời giải 2.2 — Chào giá CIF từ giá FOB xuất khẩu cà phê**\n> Một doanh nghiệp xuất khẩu cà phê tại Đắk Lắk tính được giá chào **FOB cảng Cát Lái** là **3.800 USD/tấn** cho lô hàng 20 tấn (tổng trị giá $FOB = 76.000\text{ USD}$). Khách hàng Đức yêu cầu chào lại theo điều kiện **CIF cảng Hamburg, Incoterms 2020**. Biết cước biển trọn gói cho container 20ft từ Cát Lái đi Hamburg là $F = 2.400\text{ USD}$ và tỷ lệ phí bảo hiểm điều kiện ICC (C) là $R = 0,25% = 0,0025$ (bảo hiểm 110% trị giá CIF).\n>\n> **Lời giải từng bước:**\n> 1. Tính tổng giá trị $CFR$:\n> $$CFR = FOB + F = 76.000 + 2.400 = 78.400\text{ USD}$$\n> 2. Áp dụng công thức tính tổng giá trị $CIF$:\n> $$CIF = \frac{78.400}{1 - 1,1 \times 0,0025} = \frac{78.400}{1 - 0,00275} = \frac{78.400}{0,99725} approx 78.616,19\text{ USD}$$\n> 3. Phí bảo hiểm doanh nghiệp phải nộp là $I = 78.616,19 - 78.400 = 216,19\text{ USD}$.\n> 4. Đơn giá chào hàng **CIF Hamburg** cho khách Đức là: $\frac{78.616,19}{20} approx mathbf{3.930,81\text{ USD/tấn}}$.\n\n## 2. Chiến lược lựa chọn Incoterms: Thoát khỏi bẫy \"Xuất FOB, Nhập CIF\"\n\nTrong nhiều năm, các doanh nghiệp Việt Nam có thói quen **xuất khẩu FOB và nhập khẩu CIF** vì ngại đàm phán với hãng tàu và công ty bảo hiểm. Tuy nhiên, chiến lược này khiến doanh nghiệp mất hoàn toàn quyền kiểm soát chuỗi logistics (không chọn được hãng tàu uy tín, thường xuyên bị đại lý Forwarder của đối tác áp phụ phí Local Charges cực cao tại cảng Việt Nam) và mất cơ hội gia tăng lợi nhuận từ giá cước sỉ.\n\n**Nguyên tắc vàng khi chọn Incoterms:**\n- **Ưu tiên \"Xuất CIF/CFR/CIP\" và \"Nhập FOB/FCA\"** khi doanh nghiệp có năng lực đàm phán cước vận tải tốt với các hãng tàu hoặc Forwarder chiến lược. Việc giành quyền thuê tàu giúp chủ động lịch giao hàng, tối ưu chi phí và bảo vệ biên lợi nhuận.\n- **Tránh dùng EXW khi xuất khẩu** nếu người mua nước ngoài không có pháp nhân tại Việt Nam để đứng tên làm thủ tục hải quan xuất khẩu; thay vào đó hãy dùng **FCA (tại kho người bán)** để người bán chủ động làm thủ tục thông quan xuất khẩu và lấy tờ khai xuất khẩu hợp lệ phục vụ hoàn thuế GTGT 0%.\n- **Tránh dùng DDP khi bán sang quốc gia có hệ thống thuế phức tạp** mà người bán không có mã số thuế nhập khẩu tại nước đến; thay vào đó hãy dừng ở **DAP** để người mua tự thông quan và nộp thuế nhập khẩu tại nước họ.\n\n> [!EXAMPLE]\n> **Tình huống thực tế 2.3 — Rủi ro thuế GTGT khi bán hàng theo điều kiện EXW**\n> Doanh nghiệp gỗ tại Đồng Nai bán 3 container nội thất theo điều kiện EXW xưởng Đồng Nai cho thương nhân Mỹ. Vì khách hàng Mỹ tự thuê đại lý làm thủ tục hải quan xuất khẩu và không cung cấp đầy đủ bộ chứng từ vận tải chứng minh hàng đã thực xuất, doanh nghiệp gỗ gặp rắc rối lớn khi cơ quan thuế kiểm tra hồ sơ **khấu trừ/hoàn thuế GTGT 0%**. Giải pháp chuẩn mực là chuyển sang **FCA xưởng Đồng Nai** để người bán trực tiếp đứng tên tờ khai xuất khẩu.",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {},
    "estimatedMinutes": 25,
    "sortOrder": 1,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i02_video",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m02",
    "itemType": "VIDEO",
    "title": "Video Chương 2: Incoterms 2020 Explained — Hướng dẫn Toàn diện 11 Điều kiện",
    "summary": "Video minh họa trực quan điểm chuyển giao rủi ro, chi phí và trách nhiệm hải quan của 11 điều kiện Incoterms 2020.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "https://www.youtube.com/watch?v=GTUTLRXcVuA",
    "config": {},
    "estimatedMinutes": 14,
    "sortOrder": 2,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i02_flashcards",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m02",
    "itemType": "FLASHCARDS",
    "title": "Flashcards Chương 2: Incoterms 2020 & Quy đổi Giá (6 thẻ)",
    "summary": "Ôn tập điểm chuyển rủi ro, sự khác biệt giữa CIF và CIP, DPU và công thức tính CIF.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {
      "flashcards": [
        {
          "id": "exm_i02_flashcards_fc1",
          "front": "4 điều kiện nào trong Incoterms 2020 CHỈ áp dụng cho vận tải đường biển và thủy nội địa?",
          "back": "FAS, FOB, CFR và CIF. Đối với hàng đóng trong container, ICC khuyến cáo nên dùng nhóm đa phương thức tương ứng là FCA, CPT và CIP.",
          "hint": "Nhớ bộ tứ đường biển kinh điển."
        },
        {
          "id": "exm_i02_flashcards_fc2",
          "front": "Sự khác biệt lớn nhất về bảo hiểm giữa CIF và CIP trong Incoterms 2020 là gì?",
          "back": "CIF yêu cầu người bán mua bảo hiểm mức tối thiểu ICC (C), còn CIP yêu cầu người bán mua bảo hiểm mức cao nhất (mọi rủi ro) ICC (A) với giá trị bảo hiểm tối thiểu 110% trị giá hợp đồng.",
          "hint": "ICC (C) so với ICC (A)."
        },
        {
          "id": "exm_i02_flashcards_fc3",
          "front": "Điều kiện nào duy nhất trong Incoterms 2020 buộc người bán phải chịu trách nhiệm dỡ hàng tại nơi đến?",
          "back": "DPU (Delivered at Place Unloaded — thay thế cho DAT của Incoterms 2010).",
          "hint": "Chữ U trong mã điều kiện là viết tắt của Unloaded."
        },
        {
          "id": "exm_i02_flashcards_fc4",
          "front": "Trong điều kiện CIF cảng Hải Phòng, rủi ro hàng hóa chuyển từ người bán sang người mua tại đâu?",
          "back": "Tại cảng xếp hàng (nước xuất khẩu), ngay khi hàng đã được đặt an toàn trên boong tàu — KHÔNG phải tại cảng Hải Phòng.",
          "hint": "Nhóm C có 2 điểm tới hạn khác nhau về rủi ro và chi phí."
        },
        {
          "id": "exm_i02_flashcards_fc5",
          "front": "Công thức chuẩn tính giá CIF từ giá CFR với tỷ lệ bảo hiểm R (mức bảo hiểm 110% CIF)?",
          "back": "CIF = CFR / (1 - 1,1 × R). Trong đó CFR = FOB + Cước vận tải chính (F).",
          "hint": "Giải từ phương trình CIF = CFR + 1,1 × CIF × R."
        },
        {
          "id": "exm_i02_flashcards_fc6",
          "front": "Tại sao doanh nghiệp xuất khẩu nên ưu tiên FCA (tại kho người bán) hơn là EXW?",
          "back": "Với FCA, người bán chịu trách nhiệm thông quan xuất khẩu nên nắm giữ đầy đủ tờ khai xuất khẩu hợp lệ phục vụ khấu trừ/hoàn thuế GTGT 0% và hỗ trợ xếp hàng lên xe của người mua.",
          "hint": "Liên quan đến nghĩa vụ thông quan xuất khẩu và hồ sơ thuế GTGT."
        }
      ]
    },
    "estimatedMinutes": 10,
    "sortOrder": 3,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i02_quiz",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m02",
    "itemType": "PRACTICE_QUIZ",
    "title": "Quiz Chương 2: Incoterms 2020 & Quy đổi Giá (6 câu • 10 phút)",
    "summary": "Kiểm tra phân nhóm Incoterms 2020, điểm chuyển rủi ro nhóm C, thay đổi về CIP/DPU và bài tập tính giá CIF.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {
      "timeLimitMinutes": 10,
      "shuffleQuestions": true,
      "questions": [
        {
          "id": "exm_q02_1",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Chương 2",
          "content": "Theo Incoterms 2020, điều kiện nào sau đây quy định nghĩa vụ tối đa cho người bán, bao gồm cả việc làm thủ tục thông quan nhập khẩu và nộp thuế nhập khẩu tại nước người mua?",
          "options": [
            {
              "id": "a",
              "text": "DDP (Delivered Duty Paid)"
            },
            {
              "id": "b",
              "text": "DAP (Delivered at Place)"
            },
            {
              "id": "c",
              "text": "DPU (Delivered at Place Unloaded)"
            },
            {
              "id": "d",
              "text": "CIP (Carriage and Insurance Paid To)"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "DDP là điều kiện duy nhất trong Incoterms 2020 buộc người bán phải thực hiện thủ tục hải quan nhập khẩu và nộp thuế nhập khẩu tại nước đến."
        },
        {
          "id": "exm_q02_2",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Chương 2",
          "content": "Điểm đổi mới quan trọng về bảo hiểm hàng hóa trong Incoterms 2020 so với Incoterms 2010 là gì?",
          "options": [
            {
              "id": "a",
              "text": "Nâng mức bảo hiểm bắt buộc của điều kiện CIP từ ICC (C) lên mức mọi rủi ro ICC (A)"
            },
            {
              "id": "b",
              "text": "Bãi bỏ hoàn toàn nghĩa vụ mua bảo hiểm trong điều kiện CIF"
            },
            {
              "id": "c",
              "text": "Bắt buộc người bán phải mua bảo hiểm cho cả điều kiện FOB và CFR"
            },
            {
              "id": "d",
              "text": "Giảm mức giá trị bảo hiểm tối thiểu từ 110% xuống 80% trị giá hợp đồng"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Incoterms 2020 giữ nguyên mức tối thiểu ICC (C) cho CIF nhưng nâng mức bảo hiểm bắt buộc của CIP lên ICC (A) để bảo vệ tốt hơn cho hàng hóa vận chuyển đa phương thức/container."
        },
        {
          "id": "exm_q02_3",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Chương 2",
          "content": "Một lô hàng linh kiện điện tử được vận chuyển bằng đường hàng không từ sân bay Tân Sơn Nhất sang sân bay Frankfurt, người bán chịu cước bay và mua bảo hiểm mọi rủi ro. Điều kiện Incoterms 2020 nào phù hợp nhất?",
          "options": [
            {
              "id": "a",
              "text": "CIP Frankfurt Airport, Incoterms 2020"
            },
            {
              "id": "b",
              "text": "CIF Frankfurt Airport, Incoterms 2020"
            },
            {
              "id": "c",
              "text": "FOB Tan Son Nhat Airport, Incoterms 2020"
            },
            {
              "id": "d",
              "text": "FAS Tan Son Nhat Airport, Incoterms 2020"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Vận tải hàng không không được dùng CIF/FOB/FAS (chỉ dành cho đường biển). CIP áp dụng cho mọi phương thức vận tải và bao gồm cước chính cùng bảo hiểm ICC (A)."
        },
        {
          "id": "exm_q02_4",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Chương 2",
          "content": "Nhận định nào sau đây là ĐÚNG về phạm vi điều chỉnh của bộ quy tắc Incoterms 2020?",
          "options": [
            {
              "id": "a",
              "text": "Incoterms chỉ điều chỉnh nghĩa vụ giao nhận, điểm chuyển rủi ro và phân bổ chi phí; không điều chỉnh chuyển giao quyền sở hữu hay phương thức thanh toán"
            },
            {
              "id": "b",
              "text": "Incoterms tự động có hiệu lực pháp lý như luật quốc gia ngay cả khi hợp đồng không nhắc tới"
            },
            {
              "id": "c",
              "text": "Incoterms quy định chi tiết mức phạt khi người bán giao hàng chậm tiến độ"
            },
            {
              "id": "d",
              "text": "Incoterms thay thế hoàn toàn Công ước Viên 1980 (CISG) về hợp đồng mua bán hàng hóa quốc tế"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Incoterms chỉ là tập quán thương mại tùy ý về giao hàng, rủi ro và chi phí; các vấn đề về quyền sở hữu, thanh toán và chế tài vi phạm phải quy định trong hợp đồng và luật áp dụng."
        },
        {
          "id": "exm_q02_5",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Chương 2",
          "content": "Lô hàng xuất khẩu có trị giá FOB là 95.000 USD, cước biển F = 5.000 USD, tỷ lệ phí bảo hiểm R = 0,4% (bảo hiểm 110% trị giá CIF). Trị giá CIF của lô hàng xấp xỉ bằng bao nhiêu?",
          "options": [
            {
              "id": "a",
              "text": "100.441,94 USD"
            },
            {
              "id": "b",
              "text": "100.400,00 USD"
            },
            {
              "id": "c",
              "text": "99.560,00 USD"
            },
            {
              "id": "d",
              "text": "101.100,00 USD"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Ta có CFR = 95.000 + 5.000 = 100.000 USD. Áp dụng công thức CIF = CFR / (1 - 1,1 × R) = 100.000 / (1 - 1,1 × 0,004) = 100.000 / 0,9956 ≈ 100.441,94 USD."
        },
        {
          "id": "exm_q02_6",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Chương 2",
          "content": "Một lô hàng nông sản xuất khẩu theo điều kiện CFR Busan Port, Incoterms 2020 bị sóng lớn đánh rơi container xuống biển sau khi tàu rời cảng Hải Phòng được 2 ngày. Bên nào phải chịu rủi ro tổn thất lô hàng này?",
          "options": [
            {
              "id": "a",
              "text": "Người mua Hàn Quốc chịu rủi ro vì rủi ro đã chuyển sang người mua ngay khi hàng đặt trên boong tàu tại cảng Hải Phòng"
            },
            {
              "id": "b",
              "text": "Người bán Việt Nam chịu rủi ro vì người bán là người trả cước biển tới cảng Busan"
            },
            {
              "id": "c",
              "text": "Hai bên chia đôi thiệt hại 50/50 theo thông lệ nhóm C"
            },
            {
              "id": "d",
              "text": "Hãng tàu chịu toàn bộ rủi ro ngay cả trong trường hợp thiên tai bất khả kháng"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Ở điều kiện CFR, người bán trả cước tàu đến cảng đích Busan nhưng điểm chuyển giao rủi ro vẫn nằm trên boong tàu tại cảng xếp Hải Phòng; người mua tự chịu rủi ro và tự mua bảo hiểm nếu muốn."
        }
      ],
      "passPercent": 50
    },
    "estimatedMinutes": 10,
    "sortOrder": 4,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i03_a1",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m03",
    "itemType": "ARTICLE",
    "title": "Bài 3.1: Thang đo Rủi ro Thanh toán Quốc tế — Chuyển tiền (T/T), Ghi sổ & Nhờ thu (D/P, D/A)",
    "summary": "Phân tích cân bằng rủi ro giữa người bán và người mua, cơ chế vận hành Chuyển tiền T/T, Ghi sổ Open Account, CAD và Nhờ thu kèm chứng từ theo URC 522.",
    "contentText": "# Bài 3.1: Thang đo Rủi ro Thanh toán Quốc tế — Chuyển tiền (T/T), Ghi sổ & Nhờ thu (D/P, D/A)\n\n## 1. Thang đo rủi ro thanh toán giữa Người xuất khẩu và Người nhập khẩu\n\nTrong thương mại quốc tế, mâu thuẫn lợi ích kinh điển luôn tồn tại: **người xuất khẩu** muốn nhận tiền trước khi giao hàng, trong khi **người nhập khẩu** muốn nhận và kiểm tra hàng trước khi trả tiền. Do đó, các phương thức thanh toán quốc tế được sắp xếp dọc theo một **Thang đo Rủi ro (Payment Risk Ladder)**:\n\n- **An toàn nhất cho Người bán (Rủi ro cao cho Người mua):** Chuyển tiền trả trước (*T/T in Advance* — 100% trước khi giao hàng).\n- **Cân bằng rủi ro (Có ngân hàng bảo lãnh độc lập):** Tín dụng chứng từ (*Letter of Credit — L/C* theo UCP 600).\n- **Mức rủi ro trung bình:** Nhờ thu kèm chứng từ (*Documentary Collection — D/P, D/A* theo URC 522) và Thanh toán đổi chứng từ (*CAD*).\n- **An toàn nhất cho Người mua (Rủi ro cao cho Người bán):** Ghi sổ (*Open Account*) hoặc Chuyển tiền trả sau (*T/T after shipment*).\n\n## 2. Phương thức Chuyển tiền (Remittance — T/T) và Ghi sổ (Open Account)\n\n### Chuyển tiền bằng điện (Telegraphic Transfer — T/T)\nĐây là phương thức đơn giản, nhanh chóng và có phí ngân hàng thấp nhất (thường chỉ 20–50 USD/lệnh điện SWIFT MT103). Người nhập khẩu yêu cầu ngân hàng phục vụ mình chuyển một số tiền nhất định cho người xuất khẩu. Trong thực tiễn Việt Nam, mô hình **T/T kết hợp (Split T/T)** cực kỳ phổ biến, chẳng hạn: **30% đặt cọc khi ký hợp đồng (Deposit)** và **70% thanh toán sau khi người bán gửi bản scan Vận đơn (Copy B/L)** trong vòng 3–5 ngày làm việc.\n\n### Ghi sổ (Open Account)\nNgười xuất khẩu giao hàng và gửi thẳng bộ chứng từ gốc cho người nhập khẩu, ghi nợ trên sổ kế toán; người nhập khẩu sẽ thanh toán định kỳ (30, 60 hoặc 90 ngày sau ngày giao hàng). Phương thức này chỉ nên áp dụng cho các đối tác chiến lược lâu năm, tập đoàn đa quốc gia có tín nhiệm cao hoặc các giao dịch giữa công ty mẹ và công ty con.\n\n## 3. Phương thức Nhờ thu (Documentary Collection — URC 522) & CAD\n\nTrong **Nhờ thu kèm chứng từ (Documentary Collection)**, chịu sự điều chỉnh của quy tắc thống nhất **URC 522** do ICC ban hành, người xuất khẩu sau khi giao hàng sẽ lập bộ chứng từ (kèm Hối phiếu) gửi qua ngân hàng của mình (*Remitting Bank*) nhờ chuyển sang ngân hàng của người mua (*Collecting Bank*) để thu hộ tiền với 2 điều kiện trao chứng từ:\n\n- **D/P (Documents against Payment — Trao chứng từ đổi thanh toán):** Ngân hàng thu hộ chỉ trao bộ chứng từ gốc (để người mua đi nhận hàng tại cảng) **sau khi người mua đã thanh toán tiền ngay**.\n- **D/A (Documents against Acceptance — Trao chứng từ đổi chấp nhận thanh toán):** Áp dụng cho bán hàng trả chậm. Ngân hàng trao bộ chứng từ gốc ngay khi người mua **ký chấp nhận lên Hối phiếu kỳ hạn** (ví dụ trả sau 60 ngày). Rủi ro của D/A cao hơn D/P rất nhiều vì người mua đã lấy được hàng nhưng có thể mất khả năng thanh toán khi hối phiếu đáo hạn.\n\n> [!WARNING]\n> **Rủi ro lớn nhất của Nhờ thu (D/P & D/A):** Theo URC 522, **ngân hàng chỉ đóng vai trò trung gian thu hộ chứng từ chứ KHÔNG cam kết trả tiền thay người mua**. Nếu hàng đã cập cảng đích mà giá thị trường giảm mạnh khiến người mua cố tình từ chối nhận chứng từ và không trả tiền, người xuất khẩu sẽ rơi vào thế bị động: phải tốn chi phí lưu bãi cực lớn, tìm khách mua mới tại nước nhập khẩu hoặc thuê tàu chở hàng quay ngược về Việt Nam.\n\n> [!EXAMPLE]\n> **Tình huống thực tế 3.1 — Kết hợp đặt cọc T/T 20% + D/P 80% để khóa rủi ro bỏ hàng**\n> Một doanh nghiệp xuất khẩu gạo tại Đồng Tháp nhận đơn hàng 10 container từ đối tác mới tại Philippines. Đối tác không muốn tốn phí mở L/C nhưng đề nghị thanh toán **D/P at sight 100%**. Để phòng ngừa rủi ro đối tác bỏ hàng khi giá gạo thế giới giảm, giám đốc XNK đã đàm phán thành công phương án: **20% T/T đặt cọc trước khi giao hàng + 80% D/P at sight**. Khoản cọc 20% đủ lớn để buộc người mua phải nhận hàng và đủ bù đắp chi phí vận tải hai chiều nếu có sự cố bất khả kháng.\n\n> [!TIP]\n> **Mẹo kiểm soát bản gốc B/L khi dùng T/T trả sau 70%:** Khi người bán gửi bản scan *Copy B/L* để đòi 70% tiền hàng còn lại, tuyệt đối không dùng *Sea Waybill* hay phát hành *Telex Release/Surrendered B/L* trước khi tiền thực sự nổi trên tài khoản ngân hàng của mình.\n> Nguồn: Tham khảo tổng quan tài trợ thương mại tại [International Business (UMN OTL)](https://open.umn.edu/opentextbooks/textbooks/international-business) và [OpenStax Introduction to Business](https://openstax.org/details/books/introduction-business).",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {},
    "estimatedMinutes": 25,
    "sortOrder": 0,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i03_a2",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m03",
    "itemType": "ARTICLE",
    "title": "Bài 3.2: Tín dụng Chứng từ (L/C theo UCP 600) — Quy trình, Phân loại & Kiểm soát Sai biệt",
    "summary": "Bản chất cam kết độc lập của L/C, quy trình 8 bước vận hành, phân loại L/C phổ biến, tính chi phí L/C bằng KaTeX và nguyên tắc tránh bất hợp lệ chứng từ.",
    "contentText": "# Bài 3.2: Tín dụng Chứng từ (L/C theo UCP 600) — Quy trình, Phân loại & Kiểm soát Sai biệt\n\n## 1. Bản chất pháp lý và nguyên tắc vàng của L/C theo UCP 600\n\n**Thư tín dụng (Letter of Credit — L/C)** là một cam kết thanh toán có điều kiện bằng văn bản do **Ngân hàng phát hành (Issuing Bank)** lập ra theo yêu cầu của người nhập khẩu (*Applicant*), cam kết sẽ trả tiền cho người xuất khẩu (*Beneficiary*) nếu người xuất khẩu xuất trình được **bộ chứng từ phù hợp (Complying Presentation)** với tất cả các điều khoản của L/C trong thời hạn quy định.\n\nToàn bộ giao dịch L/C quốc tế hiện nay tuân thủ **UCP 600** (*Uniform Customs and Practice for Documentary Credits*) và tập quán kiểm tra chứng từ chuẩn **ISBP 745/821**. Nhà quản trị XNK phải khắc cốt ghi tâm **2 nguyên tắc sống còn** của UCP 600:\n1. **Nguyên tắc Độc lập (Điều 4 UCP 600):** L/C hoàn toàn độc lập với hợp đồng mua bán cơ sở. Dù hợp đồng có tranh chấp, ngân hàng vẫn chỉ căn cứ vào điều khoản của L/C.\n2. **Nguyên tắc Giao dịch bằng chứng từ (Điều 5 UCP 600):** *Các ngân hàng chỉ làm việc trên cơ sở chứng từ, không làm việc trên cơ sở hàng hóa.* Ngân hàng không xuống cảng kiểm tra hàng; chỉ cần bộ chứng từ đúng tuyệt đối từng dấu chấm phẩy so với L/C, ngân hàng buộc phải trả tiền. Ngược lại, chỉ cần 1 lỗi sai nhỏ (Discrepancy), ngân hàng có quyền từ chối thanh toán!\n\n## 2. Quy trình vận hành L/C chuẩn và các loại L/C thường gặp\n\nMột giao dịch L/C hoàn chỉnh đi qua **8 bước khép kín**:\n1. Người bán và người mua ký hợp đồng ngoại thương quy định thanh toán bằng L/C.\n2. Người mua (*Applicant*) lập đơn đề nghị mở L/C và ký quỹ tại Ngân hàng phát hành (*Issuing Bank*).\n3. Ngân hàng phát hành phát điện SWIFT **MT700** mở L/C gửi sang Ngân hàng thông báo (*Advising Bank*) tại nước người bán.\n4. Ngân hàng thông báo xác thực L/C và chuyển cho Người xuất khẩu (*Beneficiary*) kiểm tra.\n5. Người xuất khẩu giao hàng theo đúng thời hạn (*Latest Shipment Date*) và lập bộ chứng từ.\n6. Người xuất khẩu xuất trình bộ chứng từ trong thời hạn hiệu lực (tối đa **21 ngày dương lịch** sau ngày giao hàng theo Điều 14c UCP 600, trừ khi L/C quy định khác).\n7. Ngân hàng phát hành có tối đa **5 ngày làm việc ngân hàng** để kiểm tra chứng từ: nếu hợp lệ thì thanh toán (L/C trả ngay) hoặc chấp nhận thanh toán (L/C trả chậm).\n8. Người mua thanh toán/nhận nợ với Ngân hàng phát hành để lấy bộ chứng từ gốc đi thông quan nhận hàng.\n\n**Các loại L/C phổ biến trong thực tiễn:**\n- **Irrevocable L/C (L/C không hủy ngang):** Mặc định theo UCP 600, không thể sửa đổi hay hủy bỏ nếu thiếu sự đồng ý của tất cả các bên.\n- **Confirmed L/C (L/C có xác nhận):** Một ngân hàng uy tín thứ hai (*Confirming Bank*) đứng ra bảo lãnh thanh toán bổ sung — cực kỳ cần thiết khi xuất khẩu sang các quốc gia có rủi ro chính trị hoặc ngân hàng yếu.\n- **Transferable L/C (L/C chuyển nhượng) & Back-to-Back L/C (L/C giáp lưng):** Thường dùng cho công ty thương mại trung gian (Trading Company) mua từ nhà máy rồi bán lại cho khách quốc tế.\n- **UPAS L/C (Usance Payable at Sight):** Người bán được nhận tiền ngay (*at sight*), còn người mua được trả chậm (*usance*) thông qua nguồn tài trợ lãi suất thấp của ngân hàng.\n\n## 3. Dự toán chi phí sử dụng L/C bằng công thức KaTeX\n\nSo với T/T, L/C an toàn hơn nhưng phát sinh nhiều loại phí ngân hàng. Tổng chi phí L/C phía người xuất khẩu hoặc người nhập khẩu được tính tổng hợp từ phí tỷ lệ phần trăm và các phí cố định:\n\n$$C_{LC} = V_{LC} \times (r_{issue} + r_{adv} + r_{pay}) + F_{swift} + n_{amend} \times F_{amend} + n_{disc} \times F_{disc}$$\n\nTrong đó: $V_{LC}$ là trị giá L/C; $r_{issue}, r_{adv}, r_{pay}$ lần lượt là tỷ lệ phí phát hành, thông báo và thanh toán; $F_{swift}$ là phí điện SWIFT; $n_{amend} \times F_{amend}$ là chi phí tu chỉnh L/C; và $n_{disc} \times F_{disc}$ là **phí bất hợp lệ chứng từ** (thường 70–150 USD/lần — khoản phí rất đáng tiếc nếu nhân viên chứng từ bất cẩn).\n\n> [!EXAMPLE]\n> **Ví dụ tính toán 3.2 — Dự toán tổng chi phí thanh toán L/C cho lô hàng 250.000 USD**\n> Công ty xuất khẩu dệt may nhận L/C trả ngay trị giá $V_{LC} = 250.000\text{ USD}$. Biểu phí ngân hàng phía người xuất khẩu gồm: phí thông báo $r_{adv} = 0,05%$ (tối đa 50 USD), phí kiểm tra & thanh toán bộ chứng từ $r_{pay} = 0,15%$, phí điện SWIFT $F_{swift} = 30\text{ USD}$, và do sai sót ghi thiếu số hợp đồng trên Packing List nên bị phạt 1 lỗi bất hợp lệ $F_{disc} = 100\text{ USD}$.\n>\n> **Tính toán:**\n> - Phí thông báo: $min(250.000 \times 0,05%, 50) = 50\text{ USD}$.\n> - Phí thanh toán chứng từ: $250.000 \times 0,15% = 375\text{ USD}$.\n> - Tổng chi phí L/C phía người bán:\n> $$C_{LC} = 50 + 375 + 30 + 100 = mathbf{555\text{ USD}} quad (approx 0,222%\text{ trị giá lô hàng})$$\n> Nếu nhân viên chứng từ rà soát kỹ theo checklist ISBP trước khi xuất trình, doanh nghiệp đã tiết kiệm ngay 100 USD và tránh bị chậm dòng tiền 7–10 ngày chờ người mua chấp nhận bất hợp lệ!\n\n> [!WARNING]\n> **Cảnh báo về \"Điều khoản mềm\" (Soft Clauses) trong L/C:** Khi nhận được bản nháp L/C (*Draft L/C*), người xuất khẩu phải kiểm tra ngay để loại bỏ các điều khoản đặt quyền kiểm soát vào tay người mua — ví dụ: yêu cầu *Giấy chứng nhận kiểm tra chất lượng do chính người mua ký tên*. Nếu người mua cố tình không ký, người bán sẽ không bao giờ có bộ chứng từ hợp lệ để đòi tiền ngân hàng!",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {},
    "estimatedMinutes": 25,
    "sortOrder": 1,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i03_video",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m03",
    "itemType": "VIDEO",
    "title": "Video Chương 3: Export Payment Terms Explained — T/T, Nhờ thu & Tín dụng Chứng từ L/C",
    "summary": "Video phân tích chi tiết các phương thức thanh toán quốc tế, mức độ rủi ro cho hai bên và cơ chế hoạt động của L/C.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "https://www.youtube.com/watch?v=Rzd3r98nGJI",
    "config": {},
    "estimatedMinutes": 13,
    "sortOrder": 2,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i03_flashcards",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m03",
    "itemType": "FLASHCARDS",
    "title": "Flashcards Chương 3: Thanh toán Quốc tế & UCP 600 (6 thẻ)",
    "summary": "Ghi nhớ nhanh sự khác biệt D/P vs D/A, nguyên tắc UCP 600, thời hạn kiểm tra chứng từ 5 ngày và Soft Clauses.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {
      "flashcards": [
        {
          "id": "exm_i03_flashcards_fc1",
          "front": "Phân biệt Nhờ thu D/P và Nhờ thu D/A theo URC 522?",
          "back": "D/P (Documents against Payment): ngân hàng trao chứng từ khi người mua trả tiền ngay. D/A (Documents against Acceptance): ngân hàng trao chứng từ khi người mua ký chấp nhận hối phiếu trả chậm (rủi ro cao hơn cho người bán).",
          "hint": "Payment (trả ngay) vs Acceptance (chấp nhận trả chậm)."
        },
        {
          "id": "exm_i03_flashcards_fc2",
          "front": "Hai nguyên tắc nền tảng của L/C theo Điều 4 và Điều 5 UCP 600 là gì?",
          "back": "1) Nguyên tắc Độc lập: L/C độc lập với hợp đồng mua bán. 2) Nguyên tắc Giao dịch chứng từ: Ngân hàng chỉ kiểm tra sự phù hợp trên bề mặt chứng từ, không kiểm tra hàng hóa thực tế.",
          "hint": "Độc lập với hợp đồng & chỉ làm việc với chứng từ."
        },
        {
          "id": "exm_i03_flashcards_fc3",
          "front": "Theo UCP 600, ngân hàng phát hành có tối đa bao nhiêu ngày để kiểm tra bộ chứng từ xuất trình?",
          "back": "Tối đa 5 ngày làm việc ngân hàng tiếp theo ngày xuất trình chứng từ (Điều 14b UCP 600).",
          "hint": "Con số 5 ngày làm việc ngân hàng."
        },
        {
          "id": "exm_i03_flashcards_fc4",
          "front": "Thời hạn mặc định để người xuất khẩu xuất trình chứng từ sau ngày giao hàng theo Điều 14c UCP 600 là bao lâu?",
          "back": "Tối đa 21 ngày dương lịch sau ngày giao hàng (nhưng không được trễ hơn ngày hết hạn hiệu lực của L/C), trừ khi L/C quy định thời hạn khác.",
          "hint": "Con số 21 ngày dương lịch."
        },
        {
          "id": "exm_i03_flashcards_fc5",
          "front": "L/C có xác nhận (Confirmed L/C) được sử dụng trong trường hợp nào?",
          "back": "Khi người xuất khẩu lo ngại rủi ro quốc gia hoặc năng lực tài chính của Ngân hàng phát hành, nên yêu cầu một ngân hàng uy tín thứ hai (Confirming Bank) cam kết thanh toán bổ sung.",
          "hint": "Tăng thêm một lớp bảo lãnh ngân hàng uy tín."
        },
        {
          "id": "exm_i03_flashcards_fc6",
          "front": "Điều khoản mềm (Soft Clauses) trong L/C nguy hiểm như thế nào?",
          "back": "Là các điều khoản buộc bộ chứng từ phải có chữ ký/xác nhận của chính người mua (như giấy kiểm định do người mua ký), cho phép người mua tùy ý vô hiệu hóa cam kết thanh toán của ngân hàng.",
          "hint": "Trao \"công tắc tắt L/C\" vào tay người mua."
        }
      ]
    },
    "estimatedMinutes": 10,
    "sortOrder": 3,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i03_quiz",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m03",
    "itemType": "PRACTICE_QUIZ",
    "title": "Quiz Chương 3: Phương thức Thanh toán Quốc tế (6 câu • 10 phút)",
    "summary": "Đánh giá khả năng so sánh T/T, D/P, D/A, L/C và vận dụng UCP 600 xử lý tình huống bất hợp lệ chứng từ.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {
      "timeLimitMinutes": 10,
      "shuffleQuestions": true,
      "questions": [
        {
          "id": "exm_q03_1",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Chương 3",
          "content": "Bộ quy tắc quốc tế nào của ICC điều chỉnh phương thức thanh toán Tín dụng chứng từ (L/C) hiện hành?",
          "options": [
            {
              "id": "a",
              "text": "UCP 600"
            },
            {
              "id": "b",
              "text": "URC 522"
            },
            {
              "id": "c",
              "text": "Incoterms 2020"
            },
            {
              "id": "d",
              "text": "CISG 1980"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "UCP 600 (Uniform Customs and Practice for Documentary Credits) là bộ quy tắc quốc tế điều chỉnh giao dịch L/C, trong khi URC 522 điều chỉnh phương thức Nhờ thu."
        },
        {
          "id": "exm_q03_2",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Chương 3",
          "content": "Xét trên thang đo rủi ro, phương thức thanh toán nào có mức độ rủi ro CAO NHẤT đối với người xuất khẩu?",
          "options": [
            {
              "id": "a",
              "text": "Ghi sổ (Open Account)"
            },
            {
              "id": "b",
              "text": "Chuyển tiền trả trước 100% (T/T in Advance)"
            },
            {
              "id": "c",
              "text": "Tín dụng chứng từ có xác nhận (Confirmed L/C)"
            },
            {
              "id": "d",
              "text": "Nhờ thu trả tiền đổi chứng từ (D/P at sight)"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Với Ghi sổ (Open Account), người xuất khẩu giao hàng và chứng từ trước nhưng hoàn toàn phụ thuộc vào thiện chí thanh toán sau đó của người mua mà không có ngân hàng bảo lãnh."
        },
        {
          "id": "exm_q03_3",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Chương 3",
          "content": "Theo Điều 5 UCP 600, khi người nhập khẩu khiếu nại rằng chất lượng hàng thực tế trong container không đạt chuẩn như hợp đồng, Ngân hàng phát hành L/C sẽ xử lý như thế nào nếu bộ chứng từ xuất trình hoàn toàn phù hợp với L/C?",
          "options": [
            {
              "id": "a",
              "text": "Ngân hàng vẫn phải thanh toán cho người xuất khẩu vì ngân hàng chỉ giao dịch trên cơ sở chứng từ, không liên quan đến hàng hóa thực tế"
            },
            {
              "id": "b",
              "text": "Ngân hàng lập tức phong tỏa tiền và cử cán bộ ra cảng mở container kiểm tra hàng"
            },
            {
              "id": "c",
              "text": "Ngân hàng tự động hủy bỏ L/C và trả lại tiền ký quỹ cho người mua"
            },
            {
              "id": "d",
              "text": "Ngân hàng chỉ thanh toán 50% giá trị L/C để chờ hai bên tự thương lượng"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Theo nguyên tắc độc lập và nguyên tắc giao dịch bằng chứng từ của UCP 600, ngân hàng chỉ kiểm tra tính phù hợp trên bề mặt chứng từ và buộc phải thanh toán nếu chứng từ hợp lệ."
        },
        {
          "id": "exm_q03_4",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Chương 3",
          "content": "Sự khác biệt cốt lõi về vai trò của ngân hàng giữa phương thức Nhờ thu (D/P) và Tín dụng chứng từ (L/C) là gì?",
          "options": [
            {
              "id": "a",
              "text": "Ở L/C, ngân hàng phát hành cam kết trả tiền độc lập nếu chứng từ hợp lệ; còn ở D/P, ngân hàng chỉ thu hộ chứng từ và không cam kết trả tiền thay người mua"
            },
            {
              "id": "b",
              "text": "Ở D/P, ngân hàng chịu trách nhiệm mua bảo hiểm hàng hóa cho người bán"
            },
            {
              "id": "c",
              "text": "Ở L/C, ngân hàng không thu bất kỳ loại phí nào từ người mua và người bán"
            },
            {
              "id": "d",
              "text": "Ở D/P, người mua bắt buộc phải ký quỹ 100% trước khi hàng được xếp lên tàu"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "L/C tạo ra cam kết thanh toán trực tiếp của ngân hàng phát hành, trong khi Nhờ thu (URC 522) chỉ là dịch vụ thu hộ chứng từ nên rủi ro người mua từ chối trả tiền vẫn thuộc về người bán."
        },
        {
          "id": "exm_q03_5",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Chương 3",
          "content": "Doanh nghiệp xuất khẩu Việt Nam bán lô hạt tiêu trị giá 300.000 USD sang một đối tác mới tại quốc gia đang có bất ổn ngoại hối và ngân hàng địa phương có xếp hạng tín nhiệm thấp. Giải pháp thanh toán an toàn nhất nên đề xuất là gì?",
          "options": [
            {
              "id": "a",
              "text": "Yêu cầu mở L/C không hủy ngang có xác nhận (Confirmed Irrevocable L/C) bởi một ngân hàng quốc tế hạng nhất"
            },
            {
              "id": "b",
              "text": "Chấp nhận Nhờ thu D/A trả chậm 90 ngày để hỗ trợ tài chính cho đối tác"
            },
            {
              "id": "c",
              "text": "Chấp nhận L/C không xác nhận kèm điều khoản người mua ký duyệt biên bản nghiệm thu tại cảng đích"
            },
            {
              "id": "d",
              "text": "Gửi bộ chứng từ gốc trực tiếp cho người mua theo phương thức Ghi sổ (Open Account)"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Confirmed L/C chuyển rủi ro tín dụng từ ngân hàng địa phương yếu và rủi ro quốc gia sang một ngân hàng xác nhận quốc tế uy tín, bảo vệ an toàn tối đa dòng tiền xuất khẩu."
        },
        {
          "id": "exm_q03_6",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Chương 3",
          "content": "Khi kiểm tra bản nháp L/C (Draft L/C) do đối tác gửi, nhân viên chứng từ phát hiện điều khoản: \"Inspection Certificate must be issued and signed by Applicant\". Nhân viên này cần đề xuất xử lý ra sao trước khi giao hàng?",
          "options": [
            {
              "id": "a",
              "text": "Yêu cầu tu chỉnh L/C (Amendment) thay bằng chứng thư do tổ chức giám định độc lập (như SGS, Vinacontrol) cấp trước khi giao hàng"
            },
            {
              "id": "b",
              "text": "Chấp nhận ngay vì đó là thủ tục thông thường để tăng sự tin tưởng của người mua"
            },
            {
              "id": "c",
              "text": "Cứ giao hàng trước rồi sau đó tự ký thay người mua trên giấy chứng nhận"
            },
            {
              "id": "d",
              "text": "Đề nghị ngân hàng thông báo xóa bỏ điều khoản đó mà không cần hỏi ý kiến ngân hàng phát hành"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Đây là một \"Điều khoản mềm\" (Soft Clause) cực kỳ rủi ro vì trao quyền vô hiệu hóa L/C vào tay người mua. Phải yêu cầu sửa đổi thành chứng thư giám định của bên thứ ba độc lập trước khi giao hàng."
        }
      ],
      "passPercent": 50
    },
    "estimatedMinutes": 10,
    "sortOrder": 4,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i04_a1",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m04",
    "itemType": "ARTICLE",
    "title": "Bài 4.1: Nguyên tắc, Chiến lược BATNA – ZOPA & Quy trình 3 Giai đoạn Đàm phán Ngoại thương",
    "summary": "Bản chất đàm phán XNK, thiết lập vùng thỏa thuận ZOPA và phương án thay thế tốt nhất BATNA, cùng quy trình chuẩn bị – tiến hành – kết thúc đàm phán.",
    "contentText": "# Bài 4.1: Nguyên tắc, Chiến lược BATNA – ZOPA & Quy trình 3 Giai đoạn Đàm phán Ngoại thương\n\n## 1. Bản chất và các phong cách đàm phán trong kinh doanh XNK\n\n**Đàm phán hợp đồng xuất nhập khẩu** là quá trình trao đổi, thuyết phục và nhượng bộ có tính toán giữa các đối tác thuộc những nền văn hóa và hệ thống pháp lý khác nhau nhằm đạt được thỏa thuận về giá cả, chất lượng, điều kiện giao hàng và thanh toán. Trong thương mại quốc tế hiện đại, đàm phán được chia thành hai trường phái cốt lõi:\n- **Đàm phán phân bổ (Distributive / Win–Lose):** Tập trung giành phần lợi ích lớn nhất trên một \"chiếc bánh cố định\" (thường chỉ xoay quanh đơn giá). Phù hợp với các giao dịch mua bán hàng hóa nguyên liệu đơn lẻ, ngắn hạn.\n- **Đàm phán hợp tác / tích hợp (Integrative / Win–Win):** Hai bên cùng chia sẻ thông tin về nhu cầu thực sự (*Interests* thay vì chỉ khăng khăng *Positions*) để mở rộng chiếc bánh lợi ích thông qua việc kết hợp nhiều biến số (giá bán, sản lượng cam kết dài hạn, lịch giao hàng linh hoạt, điều kiện thanh toán UPAS L/C).\n\n## 2. Khung tư duy chiến lược: BATNA, Điểm giới hạn và ZOPA\n\nTrước khi bước vào bất kỳ phiên đàm phán ngoại thương nào (trực tiếp, qua Zoom hay qua chuỗi email chào giá), đội ngũ đàm phán phải lượng hóa rõ **3 mốc chiến lược**:\n\n1. **BATNA (Best Alternative to a Negotiated Agreement — Phương án thay thế tốt nhất nếu đàm phán thất bại):** Là lựa chọn dự phòng thực tế nhất mà doanh nghiệp có trong tay nếu rời bàn đàm phán (ví dụ: một khách hàng Nhật Bản khác sẵn sàng mua cùng lô hàng với giá 3.750 USD/tấn). BATNA càng mạnh, vị thế đàm phán của bạn càng vững.\n2. **Điểm giới hạn / Giá sàn – Giá trần (Reservation Point):** Mức giá thấp nhất mà người xuất khẩu chấp nhận bán ($P_{min}^{S}$) hoặc mức giá cao nhất mà người nhập khẩu chấp nhận mua ($P_{max}^{B}$). Tuyệt đối giữ bí mật điểm giới hạn này!\n3. **ZOPA (Zone of Possible Agreement — Vùng có thể đạt thỏa thuận):** Là khoảng giao nhau giữa giá sàn của người bán và giá trần của người mua ($P_{min}^{S} le P le P_{max}^{B}$). Nếu $P_{min}^{S} > P_{max}^{B}$ thì ZOPA không tồn tại — hai bên cần chuyển sang sáng tạo giá trị mới (thay đổi quy cách bao bì, điều kiện Incoterms, kỳ hạn thanh toán) thay vì chỉ tranh cãi về đơn giá.\n\n> [!EXAMPLE]\n> **Tình huống thực tế 4.1 — Mở rộng ZOPA bằng đánh đổi đa biến số**\n> Doanh nghiệp xuất khẩu đồ gỗ tại Bình Dương đặt mục tiêu giá bán 125 USD/bộ ghế và giá sàn $P_{min}^{S} = 112\text{ USD}$ (cho đơn hàng 500 bộ). Đối tác Mỹ chỉ có ngân sách tối đa $P_{max}^{B} = 110\text{ USD}$ — tưởng chừng không có ZOPA. Thay vì bỏ cuộc, trưởng đoàn đàm phán phân tích cơ cấu chi phí cố định và đề xuất gói **đánh đổi có điều kiện (Conditional Concession)**: *\"Chúng tôi có thể giảm giá xuống 109 USD/bộ NẾU quý công ty tăng sản lượng lên 1.500 bộ giao trong 3 tháng và chấp nhận đặt cọc T/T 30%.\"* Nhờ lợi thế quy mô sản xuất (Economies of Scale), giá thành đơn vị giảm 6 USD, tạo ra vùng ZOPA mới mang lại lợi nhuận cao hơn cho cả hai bên.\n\n## 3. Quy trình 3 giai đoạn đàm phán hợp đồng xuất nhập khẩu\n\n### Giai đoạn 1: Chuẩn bị đàm phán (Chiếm 60%–70% thành công)\n- Thu thập thông tin thị trường, giá nguyên liệu thế giới, cước tàu hiện hành và thẩm định uy tín đối tác (*Due Diligence*: giấy phép đăng ký, lịch sử tranh chấp, năng lực tài chính).\n- Xây dựng kịch bản đàm phán: mục tiêu kỳ vọng (*Target*), giá sàn (*Reservation*), danh sách các điểm sẵn sàng nhượng bộ đổi lấy điều kiện tương xứng (*Trade-offs*).\n- Phân công vai trò trong đoàn đàm phán: Trưởng đoàn (ra quyết định), Chuyên viên kỹ thuật/sản xuất (chốt thông số chất lượng), Chuyên viên XNK/Pháp chế (chốt Incoterms, L/C, điều khoản bất khả kháng).\n\n### Giai đoạn 2: Tiến hành đàm phán (Opening – Bargaining – Handling Deadlock)\n- **Mở đầu:** Xây dựng thiện chí, thống nhất chương trình nghị sự (*Agenda*) và các nguyên tắc chung.\n- **Tạo neo giá (Anchoring):** Khi nắm rõ thông tin thị trường, đưa ra mức chào hàng mở đầu hợp lý kèm dẫn chứng chi phí minh bạch giúp định khung vùng thương lượng có lợi.\n- **Xử lý bế tắc (Deadlock):** Khi hai bên căng thẳng về một điều khoản, hãy tạm gác lại để giải quyết các điều khoản dễ trước, đề xuất nghỉ giải lao (Caucus) hoặc chuyển sang gói giải pháp thay thế.\n\n### Giai đoạn 3: Kết thúc & Hậu đàm phán\n- Tóm tắt bằng văn bản toàn bộ các điểm đã thống nhất (*Minutes of Meeting / Proforma Invoice*) ngay cuối buổi để tránh \"trí nhớ chọn lọc\" hoặc thay đổi ý kiến sau khi kết thúc cuộc họp.\n- Chuyển hóa ngay nội dung thống nhất sang dự thảo Hợp đồng chính thức và kiểm tra chéo bản dịch song ngữ.\n\n> [!TIP]\n> **Mẹo giao tiếp liên văn hóa trong đàm phán XNK:** Đối tác Nhật Bản và Hàn Quốc coi trọng nghi thức, sự tôn trọng thứ bậc và xây dựng lòng tin dài hạn (ra quyết định tập thể chậm nhưng thực thi rất kỷ luật); đối tác Mỹ và Đức đi thẳng vào vấn đề, ưa chuộng dữ liệu định lượng và điều khoản hợp đồng chi tiết chặt chẽ.\n> Nguồn: Tham khảo kỹ năng đàm phán liên văn hóa tại [International Business (UMN OTL)](https://open.umn.edu/opentextbooks/textbooks/international-business).",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {},
    "estimatedMinutes": 25,
    "sortOrder": 0,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i04_a2",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m04",
    "itemType": "ARTICLE",
    "title": "Bài 4.2: Thực hành Đàm phán 6 Điều khoản Trọng yếu của Hợp đồng Xuất nhập khẩu",
    "summary": "Kỹ thuật đàm phán chi tiết 6 điều khoản cốt lõi theo đề cương thực hành: Tên hàng & Chất lượng, Số lượng, Giá cả & Incoterms, Giao hàng, Thanh toán và Khiếu nại/Bất khả kháng.",
    "contentText": "# Bài 4.2: Thực hành Đàm phán 6 Điều khoản Trọng yếu của Hợp đồng Xuất nhập khẩu\n\nTheo cấu trúc thực hành của học phần **080312**, sinh viên cần làm chủ nghệ thuật đàm phán và soạn thảo **6 điều khoản trọng yếu** quyết định trực tiếp đến sự an toàn pháp lý và hiệu quả tài chính của mọi thương vụ ngoại thương.\n\n## 1. Điều khoản Tên hàng & Quy cách chất lượng (Commodity & Quality)\n- **Nguyên tắc đàm phán:** Mô tả chính xác, không mập mờ; nên gắn tên thương mại với tên khoa học (đối với nông thủy sản), mã **HS Code** tham chiếu, xuất xứ, năm thu hoạch hoặc tiêu chuẩn kỹ thuật cụ thể (TCVN, ISO, ASTM).\n- **Cơ chế kiểm soát chất lượng:** Cần chốt rõ *kiểm tra theo mẫu (By Sample)* hay *theo tiêu chuẩn (By Specification)*, và quan trọng nhất là **quyền quyết định cuối cùng (Finality Clause)** thuộc về chứng thư giám định tại cảng xếp (*Final at Loading Port* — có lợi cho người bán) hay tại cảng dỡ (*Final at Discharging Port* — có lợi cho người mua).\n\n## 2. Điều khoản Số lượng & Dung sai (Quantity & Tolerance)\n- Đối với hàng rời, nông sản, hàng dễ bay hơi hoặc hàng đóng container khó khớp tuyệt đối trọng lượng, bắt buộc phải đàm phán **Dung sai (Tolerance)**, ví dụ: *500 MT $pm 5%$ at Seller's option* (người bán có quyền chọn giao trong khoảng 475–525 tấn).\n- Phải quy định rõ đơn vị tính (MT — Metric Ton 1.000 kg khác với Short Ton 907,18 kg và Long Ton 1.016 kg) và cách xác định trọng lượng: **Gross Weight** (cả bì) hay **Net Weight** (tịnh).\n\n## 3. Điều khoản Giá cả & Incoterms 2020 (Price & Trade Terms)\n- Luôn ghi đầy đủ 4 yếu tố: **Đơn giá + Đồng tiền tính giá + Đơn vị tính + Điều kiện Incoterms 2020 kèm địa điểm cụ thể** (ví dụ: *USD 620.00/MT FOB Ho Chi Minh Port, Incoterms 2020*).\n- Nếu chu kỳ giao hàng kéo dài trên 6 tháng với mặt hàng biến động mạnh (thép, cà phê, nhựa nguyên sinh), nên đàm phán **Giá có thể điều chỉnh (Flexible Price)** theo chỉ số sàn giao dịch (như London Robusta hoặc LME) thay vì giá cố định hoàn toàn.\n\n## 4. Điều khoản Giao hàng (Shipment / Delivery)\n- Chốt rõ **Thời hạn giao hàng** (ngày cụ thể, khoảng thời gian hoặc ngày giao hàng muộn nhất *Latest Shipment Date*), **Cảng xếp/Cảng dỡ**, và 2 quyền vận hành quan trọng:\n  - **Giao hàng từng phần (Partial Shipment):** *Allowed* hay *Not Allowed*?\n  - **Chuyển tải (Transshipment):** *Allowed* hay *Not Allowed*? (Lưu ý: các tuyến vận tải biển từ Việt Nam đi châu Âu, Mỹ, châu Phi hầu hết đều phải trung chuyển tại Singapore, Hong Kong hoặc Busan nên người bán cần đàm phán **Transshipment: Allowed** để tránh vi phạm L/C).\n\n## 5. Điều khoản Thanh toán (Payment)\n- Kết hợp hài hòa giữa phương thức thanh toán (T/T, D/P, L/C), đồng tiền thanh toán, thời hạn thanh toán (*at sight* hay *30/60 days after B/L date*) và phân chia chi phí ngân hàng (thông thường: *All banking charges inside Seller's country are for Seller's account; outside Seller's country are for Buyer's account*).\n\n## 6. Điều khoản Bất khả kháng, Phạt vi phạm & Giải quyết tranh chấp (Force Majeure, Penalty & Arbitration)\n- **Bất khả kháng (Force Majeure):** Liệt kê rõ sự kiện khách quan không thể lường trước (thiên tai, chiến tranh, đình công cảng, lệnh cấm xuất nhập khẩu của chính phủ), thời hạn thông báo (thường trong vòng 7 ngày kèm xác nhận của Phòng Thương mại/VCCI) và giới hạn kéo dài trước khi cho phép hủy hợp đồng không phạt.\n- **Trọng tài thương mại (Arbitration):** Trong thương mại quốc tế, doanh nghiệp ưu tiên chọn **Trọng tài quốc tế** (như **VIAC** — Trung tâm Trọng tài Quốc tế Việt Nam, **SIAC** Singapore hoặc **ICC Arbitration**) thay vì Tòa án vì phán quyết trọng tài được công nhận và thi hành tại hơn 170 quốc gia theo **Công ước New York 1958**.\n\n> [!EXAMPLE]\n> **Tình huống thực tế 4.2 — Thiệt hại từ một dòng chữ \"Transshipment: Not Allowed\"**\n> Doanh nghiệp xuất khẩu gạo tại An Giang ký hợp đồng bán 5 container sang Ghana thanh toán bằng L/C. Khi đàm phán, nhân viên kinh doanh không để ý điều khoản *\"Transshipment: Not Allowed\"* trong L/C. Đến ngày book tàu, không có tuyến tàu chạy thẳng (Direct Vessel) từ TP.HCM đi Ghana mà bắt buộc chuyển tải tại Singapore. Doanh nghiệp buộc phải xin tu chỉnh L/C mất 9 ngày, trễ lịch tàu và chịu phí tu chỉnh + lưu kho bãi gần 1.800 USD.\n\n> [!WARNING]\n> **Cạm bẫy nhượng bộ một chiều:** Không bao giờ giảm giá bán hoặc nới lỏng điều kiện thanh toán miễn phí. Mọi sự nhượng bộ trong đàm phán XNK phải tuân thủ cấu trúc **\"Nếu... Thì...\" (If... Then...)**: nhượng bộ một điểm nhỏ về giá phải đổi lấy cam kết tăng sản lượng, rút ngắn kỳ hạn thanh toán hoặc chấp nhận dung sai giao hàng.",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {},
    "estimatedMinutes": 25,
    "sortOrder": 1,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i04_video",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m04",
    "itemType": "VIDEO",
    "title": "Video Chương 4: ZOPA & BATNA Negotiation 101 — Chiến lược Đàm phán Thương mại",
    "summary": "Video hướng dẫn cách xác định vùng thỏa thuận ZOPA, xây dựng phương án thay thế BATNA và áp dụng ví dụ đàm phán thực tế.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "https://www.youtube.com/watch?v=NALgYqzzMAM",
    "config": {},
    "estimatedMinutes": 10,
    "sortOrder": 2,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i04_flashcards",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m04",
    "itemType": "FLASHCARDS",
    "title": "Flashcards Chương 4: Đàm phán Hợp đồng Xuất nhập khẩu (6 thẻ)",
    "summary": "Ôn nhanh BATNA, ZOPA, đàm phán tích hợp, dung sai số lượng, Transshipment và Trọng tài thương mại.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {
      "flashcards": [
        {
          "id": "exm_i04_flashcards_fc1",
          "front": "BATNA trong đàm phán hợp đồng XNK là gì?",
          "back": "Best Alternative to a Negotiated Agreement — Phương án thay thế tốt nhất mà bạn có sẵn nếu cuộc đàm phán hiện tại không đạt được thỏa thuận. BATNA càng mạnh, vị thế đàm phán càng cao.",
          "hint": "Lựa chọn dự phòng giúp bạn không bị ép giá."
        },
        {
          "id": "exm_i04_flashcards_fc2",
          "front": "Vùng thỏa thuận ZOPA tồn tại khi nào?",
          "back": "Khi Giá trần của người mua lớn hơn hoặc bằng Giá sàn của người bán (P_min_Seller ≤ P_max_Buyer). Nếu không có ZOPA, hai bên cần sáng tạo giá trị bằng các biến số khác ngoài giá.",
          "hint": "Khoảng giao nhau giữa hai điểm giới hạn."
        },
        {
          "id": "exm_i04_flashcards_fc3",
          "front": "Vì sao doanh nghiệp xuất khẩu từ Việt Nam đi EU/Mỹ/châu Phi cần đàm phán \"Transshipment: Allowed\"?",
          "back": "Vì nhiều tuyến vận tải biển xa không có tàu mẹ chạy thẳng (Direct) mà phải chuyển tải (Transshipment) qua các cảng trung chuyển như Singapore, Hong Kong hoặc Busan.",
          "hint": "Tránh bị bất hợp lệ L/C do vận đơn thể hiện chuyển tải."
        },
        {
          "id": "exm_i04_flashcards_fc4",
          "front": "Sự khác biệt giữa \"Final at Loading Port\" và \"Final at Discharging Port\" trong điều khoản chất lượng?",
          "back": "Final at Loading Port: kết quả giám định tại cảng xếp có giá trị cuối cùng (có lợi cho người bán). Final at Discharging Port: kết quả giám định tại cảng dỡ có giá trị cuối cùng (có lợi cho người mua).",
          "hint": "Quyền quyết định cuối cùng về chất lượng nằm ở đầu xuất hay đầu nhập?"
        },
        {
          "id": "exm_i04_flashcards_fc5",
          "front": "Tại sao Trọng tài quốc tế (VIAC, SIAC, ICC) thường được ưu tiên hơn Tòa án quốc gia trong HĐ XNK?",
          "back": "Vì thủ tục linh hoạt, bảo mật thông tin kinh doanh, có trọng tài viên chuyên sâu ngoại thương và phán quyết được thi hành rộng rãi tại hơn 170 quốc gia theo Công ước New York 1958.",
          "hint": "Gắn với Công ước New York 1958 về công nhận phán quyết trọng tài."
        },
        {
          "id": "exm_i04_flashcards_fc6",
          "front": "Quy tắc vàng \"Nhượng bộ có điều kiện\" (Conditional Concession) là gì?",
          "back": "Không bao giờ nhượng bộ đơn phương; mọi nhượng bộ phải theo cấu trúc \"Nếu... Thì...\" (ví dụ: giảm giá 2% NẾU đối tác tăng sản lượng gấp đôi hoặc thanh toán đặt cọc cao hơn).",
          "hint": "Cấu trúc \"If... Then...\" trong thương lượng."
        }
      ]
    },
    "estimatedMinutes": 10,
    "sortOrder": 3,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i04_quiz",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m04",
    "itemType": "PRACTICE_QUIZ",
    "title": "Quiz Chương 4: Đàm phán Hợp đồng Xuất nhập khẩu (6 câu • 10 phút)",
    "summary": "Kiểm tra chiến lược BATNA – ZOPA, kỹ năng đàm phán 6 điều khoản trọng yếu và xử lý tình huống bế tắc.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {
      "timeLimitMinutes": 10,
      "shuffleQuestions": true,
      "questions": [
        {
          "id": "exm_q04_1",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Chương 4",
          "content": "Trong lý thuyết đàm phán thương mại quốc tế, thuật ngữ ZOPA (Zone of Possible Agreement) biểu thị điều gì?",
          "options": [
            {
              "id": "a",
              "text": "Khoảng giá trị giao nhau giữa giá sàn của người bán và giá trần của người mua mà tại đó hai bên có thể đạt được thỏa thuận"
            },
            {
              "id": "b",
              "text": "Mức giá chào hàng cao nhất do người bán công bố đầu phiên họp"
            },
            {
              "id": "c",
              "text": "Tỷ lệ phần trăm phí hoa hồng trả cho đại lý môi giới ngoại thương"
            },
            {
              "id": "d",
              "text": "Khu vực địa lý miễn thuế tại cảng đích của nước nhập khẩu"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "ZOPA là vùng thỏa thuận khả thi nằm giữa điểm giới hạn (Reservation Point) của người bán và người mua."
        },
        {
          "id": "exm_q04_2",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Chương 4",
          "content": "Giai đoạn nào chiếm tỷ trọng quan trọng nhất (60%–70%) quyết định sự thành bại của một cuộc đàm phán hợp đồng XNK?",
          "options": [
            {
              "id": "a",
              "text": "Giai đoạn chuẩn bị đàm phán (thu thập thông tin, thẩm định đối tác, xác định BATNA và kịch bản nhượng bộ)"
            },
            {
              "id": "b",
              "text": "Giai đoạn tiệc chiêu đãi sau khi ký kết hợp đồng"
            },
            {
              "id": "c",
              "text": "Giai đoạn gửi thông báo phạt vi phạm sau khi giao hàng"
            },
            {
              "id": "d",
              "text": "Giai đoạn khai báo tờ khai hải quan tại cảng xuất"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Chuẩn bị kỹ lưỡng về thông tin thị trường, đối tác, cơ cấu giá thành và phương án BATNA quyết định phần lớn kết quả trên bàn đàm phán."
        },
        {
          "id": "exm_q04_3",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Chương 4",
          "content": "Khi đàm phán điều khoản số lượng cho 1.000 tấn gạo xuất khẩu, việc ghi \"1,000 MT ± 5% at Seller's option\" mang lại lợi ích gì cho người xuất khẩu?",
          "options": [
            {
              "id": "a",
              "text": "Cho phép người bán chủ động giao hàng linh hoạt trong khoảng 950 đến 1.050 tấn mà không bị coi là vi phạm hợp đồng hay bất hợp lệ L/C"
            },
            {
              "id": "b",
              "text": "Cho phép người bán tự ý nâng đơn giá lên thêm 5% sau khi ký hợp đồng"
            },
            {
              "id": "c",
              "text": "Cho phép người mua được quyền trả chậm thêm 5% tổng giá trị đơn hàng"
            },
            {
              "id": "d",
              "text": "Miễn trừ hoàn toàn trách nhiệm kiểm định chất lượng gạo tại cảng xếp"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Điều khoản dung sai theo quyền lựa chọn của người bán (at Seller's option) giúp giải quyết chênh lệch tự nhiên khi đóng bao/đóng container hàng nông sản."
        },
        {
          "id": "exm_q04_4",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Chương 4",
          "content": "Tại sao khi đàm phán điều khoản giải quyết tranh chấp trong hợp đồng XNK, các doanh nghiệp thường ưu tiên lựa chọn Trọng tài thương mại quốc tế (như VIAC, SIAC) thay vì Tòa án quốc gia?",
          "options": [
            {
              "id": "a",
              "text": "Vì phán quyết trọng tài có hiệu lực chung thẩm, bảo mật kinh doanh và được công nhận thi hành tại hơn 170 quốc gia theo Công ước New York 1958"
            },
            {
              "id": "b",
              "text": "Vì trọng tài thương mại hoàn toàn miễn phí cho doanh nghiệp nhỏ và vừa"
            },
            {
              "id": "c",
              "text": "Vì tòa án quốc gia không có thẩm quyền xét xử tranh chấp thương mại"
            },
            {
              "id": "d",
              "text": "Vì trọng tài luôn xử thắng cho bên xuất khẩu hàng hóa"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Công ước New York 1958 giúp phán quyết trọng tài quốc tế dễ dàng được công nhận và cưỡng chế thi hành xuyên biên giới hơn rất nhiều so với bản án tòa án quốc gia."
        },
        {
          "id": "exm_q04_5",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Chương 4",
          "content": "Giá sàn (Reservation Point) của nhà xuất khẩu cà phê là 4.100 USD/tấn, trong khi ngân sách tối đa của nhà nhập khẩu là 4.050 USD/tấn cho lô hàng 1 container. Làm thế nào để đoàn đàm phán theo trường phái Hợp tác (Integrative) tạo ra vùng ZOPA mới?",
          "options": [
            {
              "id": "a",
              "text": "Đề xuất đánh đổi đa biến số: giảm đơn giá xuống 4.040 USD/tấn nếu đối tác cam kết mua 3 container trong quý và đặt cọc T/T 30% để giảm giá thành đơn vị và chi phí vốn"
            },
            {
              "id": "b",
              "text": "Chấp nhận bán lỗ ngay ở mức 4.050 USD/tấn cho 1 container mà không yêu cầu điều kiện gì thêm"
            },
            {
              "id": "c",
              "text": "Cắt giảm chất lượng hạt cà phê xuống loại thấp hơn mà không thông báo cho người mua"
            },
            {
              "id": "d",
              "text": "Tiếp tục giữ nguyên mức giá chào 4.300 USD/tấn và từ chối mọi cuộc trao đổi"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Đàm phán hợp tác mở rộng chiếc bánh lợi ích bằng cách đưa thêm các biến số như sản lượng cam kết dài hạn, lịch giao hàng hoặc điều kiện thanh toán để hạ chi phí đơn vị."
        },
        {
          "id": "exm_q04_6",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Chương 4",
          "content": "Một doanh nghiệp Việt Nam xuất khẩu hàng thủ công mỹ nghệ đi cảng nhỏ ở Nam Mỹ (bắt buộc phải trung chuyển qua cảng Singapore). Trong phiên đàm phán điều khoản Giao hàng, nhân viên XNK cần kiên quyết bảo vệ điểm nào?",
          "options": [
            {
              "id": "a",
              "text": "Phải ghi rõ \"Transshipment: Allowed\" (Cho phép chuyển tải) để tránh vi phạm hợp đồng và bị ngân hàng từ chối bộ chứng từ L/C"
            },
            {
              "id": "b",
              "text": "Phải ghi rõ \"Transshipment: Prohibited\" để hàng đi nhanh hơn"
            },
            {
              "id": "c",
              "text": "Chỉ ghi tên cảng đích mà không cần ghi tên cảng xếp hàng"
            },
            {
              "id": "d",
              "text": "Bỏ qua ngày giao hàng muộn nhất (Latest Shipment Date) để tùy ý giao lúc nào cũng được"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Với tuyến vận tải bắt buộc phải qua cảng trung chuyển, điều khoản cho phép chuyển tải là sống còn để vận đơn hợp lệ khi xuất trình thanh toán."
        }
      ],
      "passPercent": 50
    },
    "estimatedMinutes": 10,
    "sortOrder": 4,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i05_a1",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m05",
    "itemType": "ARTICLE",
    "title": "Bài 5.1: Khung Pháp lý (CISG 1980), Điều kiện Hiệu lực & Kết cấu Hợp đồng Ngoại thương",
    "summary": "Công ước Viên 1980 (CISG), 4 điều kiện hiệu lực của hợp đồng XNK theo pháp luật Việt Nam và cấu trúc chuẩn 3 phần của một hợp đồng mua bán hàng hóa quốc tế.",
    "contentText": "# Bài 5.1: Khung Pháp lý (CISG 1980), Điều kiện Hiệu lực & Kết cấu Hợp đồng Ngoại thương\n\n## 1. Khái niệm và khung pháp lý điều chỉnh Hợp đồng mua bán hàng hóa quốc tế\n\n**Hợp đồng mua bán hàng hóa quốc tế (International Sales Contract)** — thường gọi là Hợp đồng ngoại thương — là sự thỏa thuận giữa các bên có trụ sở thương mại tại các quốc gia hoặc vùng lãnh thổ khác nhau, theo đó bên bán có nghĩa vụ giao hàng, chuyển giao chứng từ và quyền sở hữu hàng hóa cho bên mua, còn bên mua có nghĩa vụ thanh toán và nhận hàng.\n\nTại Việt Nam, một hợp đồng XNK chịu sự điều chỉnh của hệ thống pháp lý đa tầng:\n1. **Công ước Liên Hợp Quốc về Hợp đồng mua bán hàng hóa quốc tế (CISG 1980):** Việt Nam chính thức là thành viên từ ngày 01/01/2017. Khi cả người bán và người mua đều có trụ sở thương mại tại các quốc gia thành viên CISG (hơn 95 quốc gia, bao gồm Mỹ, Trung Quốc, Nhật Bản, Hàn Quốc, Đức, Pháp, Singapore...), **CISG tự động được áp dụng** trừ khi hai bên có thỏa thuận loại trừ rõ ràng trong hợp đồng.\n2. **Luật Thương mại Việt Nam 2005 & Bộ luật Dân sự 2015:** Điều chỉnh hình thức hợp đồng (Điều 27 Luật Thương mại 2005 quy định hợp đồng mua bán hàng hóa quốc tế phải được lập bằng **văn bản hoặc hình thức khác có giá trị pháp lý tương đương** như điện báo, telex, fax, thông điệp dữ liệu/email), năng lực chủ thể và mức phạt vi phạm (tối đa **8%** giá trị phần nghĩa vụ hợp đồng bị vi phạm theo Điều 301 Luật Thương mại 2005).\n3. **Tập quán thương mại quốc tế:** Incoterms 2020, UCP 600, URC 522 khi được các bên dẫn chiếu.\n\n## 2. Bốn điều kiện bắt buộc để Hợp đồng ngoại thương có hiệu lực pháp lý\n\nMột hợp đồng XNK chỉ có hiệu lực pháp lý và được tòa án/trọng tài bảo vệ khi thỏa mãn đồng thời **4 điều kiện**:\n- **Chủ thể hợp pháp:** Người ký kết phải là người đại diện theo pháp luật của doanh nghiệp (hoặc người có *Giấy ủy quyền hợp lệ — Power of Attorney*).\n- **Đối tượng hợp pháp:** Hàng hóa không thuộc danh mục cấm xuất khẩu, cấm nhập khẩu; nếu thuộc diện quản lý chuyên ngành hoặc hạn ngạch thì phải có giấy phép hợp lệ.\n- **Nội dung và hình thức hợp pháp:** Đáp ứng yêu cầu hình thức văn bản (theo bảo lưu Điều 96 CISG của Việt Nam) và không trái đạo đức xã hội, trật tự công cộng.\n- **Nguyên tắc tự nguyện, bình đẳng:** Các bên ký kết trên cơ sở tự do ý chí, không bị lừa dối, đe dọa hay cưỡng ép.\n\n## 3. Kết cấu chuẩn 3 phần của Hợp đồng mua bán hàng hóa quốc tế\n\n| Phần hợp đồng | Nội dung cấu thành chuẩn quốc tế | Lưu ý kiểm soát rủi ro |\n| :--- | :--- | :--- |\n| **Phần 1: Mở đầu (Preamble)** | Tiêu đề (*SALES CONTRACT*), Số & ngày hợp đồng, Thông tin đầy đủ 2 bên (Tên pháp lý, địa chỉ, điện thoại, tài khoản ngân hàng, người đại diện) | Khớp tuyệt đối tên pháp lý tiếng Anh trên Giấy ĐKKD để không bị lệch trên L/C và C/O |\n| **Phần 2: Nội dung các Điều khoản (Terms & Conditions)** | 12–15 điều khoản chuẩn: Commodity, Quality, Quantity, Price & Incoterms, Packing & Marking, Shipment, Payment, Insurance, Warranty, Force Majeure, Claim & Penalty, Arbitration & Governing Law | Quy định rõ **Luật áp dụng (Governing Law)** và ngôn ngữ ưu tiên khi hợp đồng song ngữ |\n| **Phần 3: Ký kết (Signatures)** | Số bản gốc, ngày có hiệu lực, chữ ký và con dấu (nếu có) của đại diện có thẩm quyền hai bên | Kèm theo các Phụ lục (*Appendix/Annex*) về bản vẽ kỹ thuật, bảng thông số chất lượng |\n\n> [!EXAMPLE]\n> **Tình huống thực tế 5.1 — Bẫy hiệu lực chữ ký và ngôn ngữ hợp đồng song ngữ**\n> Một doanh nghiệp cơ khí tại Hà Nội ký hợp đồng nhập khẩu máy CNC trị giá 350.000 USD với đối tác Trung Quốc bằng bản song ngữ Việt – Anh. Người ký phía đối tác chỉ là *Sales Manager* không có giấy ủy quyền của Tổng Giám đốc, đồng thời hợp đồng không ghi rõ bản tiếng nào có giá trị ưu tiên khi có mâu thuẫn dịch thuật. Khi máy giao bị lỗi kỹ thuật, bên bán lập luận điều khoản bảo hành bản tiếng Anh ngắn hơn bản tiếng Việt. **Bài học:** Luôn kiểm tra thẩm quyền người ký và ghi rõ câu chuẩn: *\"In case of any discrepancy between the Vietnamese and English versions, the English version shall prevail.\"*\n\n> [!TIP]\n> **Mẹo tính mức phạt chậm giao hàng (Liquidated Damages) theo thông lệ quốc tế:** Thay vì ghi chung chung *\"phạt theo pháp luật\"*, hãy quy định định lượng rõ ràng, ví dụ phạt $0,5%$ giá trị lô hàng giao chậm cho mỗi tuần chậm trễ nhưng không vượt quá trần $P_{max} = 8%$ theo Luật Thương mại Việt Nam:\n> $$Penalty = minleft(0,005 \times w \times V_{delayed},; 0,08 \times V_{delayed}\right)$$\n> trong đó $w$ là số tuần giao hàng chậm và $V_{delayed}$ là trị giá phần hàng bị chậm.\n> Nguồn: Tham khảo tổng quan Công ước CISG tại [WTO](https://www.wto.org/) và giáo trình [International Business (UMN OTL)](https://open.umn.edu/opentextbooks/textbooks/international-business).",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {},
    "estimatedMinutes": 25,
    "sortOrder": 0,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i05_a2",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m05",
    "itemType": "ARTICLE",
    "title": "Bài 5.2: Hợp đồng Gia công Quốc tế (CMT/OEM) & Quy trình Kiểm soát Định mức – Rủi ro",
    "summary": "Bản chất pháp lý hợp đồng gia công cho thương nhân nước ngoài, cấu trúc điều khoản đặc thù (định mức, tỷ lệ hao hụt, xử lý phế liệu) và bài toán so sánh biên lợi nhuận.",
    "contentText": "# Bài 5.2: Hợp đồng Gia công Quốc tế (CMT/OEM) & Quy trình Kiểm soát Định mức – Rủi ro\n\n## 1. Bản chất và đặc thù của Hợp đồng gia công quốc tế\n\n**Hợp đồng gia công quốc tế (International Processing Contract)** là thỏa thuận theo đó bên nhận gia công (tại Việt Nam) sử dụng nguyên liệu, vật tư do bên đặt gia công (thương nhân nước ngoài) cung cấp để sản xuất sản phẩm theo yêu cầu kỹ thuật, xuất trả thành phẩm và nhận **tiền công gia công (Processing Fee)**. Đây là phương thức xuất khẩu mũi nhọn trong các ngành dệt may, da giày, lắp ráp điện tử và chế biến gỗ tại Việt Nam.\n\nTheo Nghị định quản lý ngoại thương và Luật Hải quan Việt Nam, hợp đồng gia công quốc tế có **5 điều khoản đặc thù bắt buộc** mà hợp đồng mua bán thông thường không có:\n1. **Danh mục và trị giá nguyên liệu, vật tư nhập khẩu & cung ứng tại chỗ:** Ghi rõ số lượng, quy cách, mã nguyên phụ liệu (NPL) do bên đặt gia công giao miễn phí và phần phụ liệu bên nhận gia công tự mua trong nước (nếu có).\n2. **Định mức sử dụng nguyên vật liệu và Tỷ lệ hao hụt (Consumption Norm & Wastage Rate):** Đây là điều khoản \"xương sống\" để cơ quan hải quan đối chiếu khi doanh nghiệp lập **Báo cáo quyết toán (BCQT)** cuối năm tài chính. Ví dụ: để may 1 chiếc áo khoác cần định mức thực tế $1,85\text{ m}$ vải chính và tỷ lệ hao hụt cắt may là $3%$.\n3. **Danh mục máy móc, thiết bị tạm nhập phục vụ gia công:** Ghi rõ tình trạng, trị giá và thời hạn tái xuất sau khi kết thúc hợp đồng gia công.\n4. **Đơn giá gia công và phương thức thanh toán tiền công:** Thường tách bạch tiền công gia công (*CMT — Cut, Make, Trim*) và tiền phụ liệu nội địa cung ứng thêm.\n5. **Biện pháp xử lý nguyên liệu dư thừa, phế liệu, phế phẩm sau khi thanh lý hợp đồng:** Phải ghi rõ một trong các phương án: tái xuất trả lại bên đặt gia công, chuyển tiếp sang hợp đồng gia công kế tiếp, chuyển tiêu thụ nội địa (phải kê khai nộp đầy đủ thuế nhập khẩu + GTGT), biếu tặng hoặc tiêu hủy dưới sự giám sát hải quan.\n\n## 2. Công thức kiểm soát định mức tiêu hao nguyên vật liệu & Báo cáo quyết toán\n\nTrong quản trị hợp đồng gia công, sai lệch giữa lượng nguyên phụ liệu tồn kho thực tế và tồn kho trên sổ sách hải quan sẽ dẫn đến **truy thu thuế nhập khẩu + thuế GTGT + phạt chậm nộp**. Công thức tính tổng lượng nguyên liệu được miễn thuế cho sản lượng thành phẩm thực xuất $Q_{exp}$ là:\n\n$$M_{allowed} = Q_{exp} \times d_{net} \times (1 + h)$$\n\nTrong đó: $d_{net}$ là định mức tinh trên 1 đơn vị thành phẩm và $h$ là tỷ lệ hao hụt thực tế cho phép. Chênh lệch tồn kho nguyên phụ liệu cuối kỳ $Delta M$ được kiểm soát bằng phương trình cân đối:\n\n$$Delta M = M_{open} + M_{imp} - M_{allowed} - M_{reexp} - M_{actual_stock}$$\n\nNếu $Delta M > 0$ (thiếu hụt nguyên liệu thực tế không giải trình được nguyên nhân khách quan), cơ quan hải quan sẽ ấn định thuế đối với toàn bộ phần nguyên liệu chênh lệch này.\n\n> [!EXAMPLE]\n> **Ví dụ tính toán 5.2 — Kiểm soát định mức và rủi ro truy thu thuế trong hợp đồng gia công**\n> Một xưởng may gia công tại Long An nhập khẩu miễn thuế $40.000\text{ m}$ vải (đơn giá khai báo $4,5\text{ USD/m}$, thuế suất NK $12%$, thuế GTGT $10%$) để sản xuất $20.000$ chiếc quần âu xuất trả đối tác Hàn Quốc. Định mức thực tế $d_{net} = 1,80\text{ m/chiếc}$, tỷ lệ hao hụt $h = 4%$.\n>\n> **Kiểm tra cân đối hải quan:**\n> - Lượng vải tiêu hao hợp lệ cho 20.000 sản phẩm xuất khẩu:\n> $$M_{allowed} = 20.000 \times 1,80 \times (1 + 0,04) = mathbf{37.440\text{ m}}$$\n> - Lượng vải dư thừa hợp lệ còn lại sau hợp đồng: $40.000 - 37.440 = mathbf{2.560\text{ m}}$.\n> - Nếu xưởng may tự ý bán ra thị trường nội địa $2.560\text{ m}$ vải dư này mà không khai báo chuyển đổi mục đích sử dụng với cơ quan hải quan, doanh nghiệp sẽ bị truy thu thuế trên trị giá $2.560 \times 4,5 = 11.520\text{ USD}$ cùng tiền phạt hành chính rất nặng.\n\n> [!WARNING]\n> **Cảnh báo rủi ro gia công lại (Sub-contracting) không thông báo:** Theo quy định hải quan Việt Nam, doanh nghiệp nhận gia công muốn thuê một cơ sở khác gia công lại từng công đoạn (thuê gia công lại) bắt buộc phải **thông báo cơ sở sản xuất và hợp đồng gia công lại cho Chi cục Hải quan quản lý** trước khi đưa nguyên liệu ra khỏi nhà máy. Tự ý mang nguyên liệu miễn thuế đi gia công ngoài khi chưa khai báo là hành vi vi phạm nghiêm trọng pháp luật hải quan.",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {},
    "estimatedMinutes": 25,
    "sortOrder": 1,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i05_video",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m05",
    "itemType": "VIDEO",
    "title": "Video Chương 5: Công ước Viên CISG 1980 về Hợp đồng Mua bán Hàng hóa Quốc tế (UNCITRAL)",
    "summary": "Video chính thức từ Ủy ban Luật Thương mại Quốc tế Liên Hợp Quốc (UNCITRAL) giải thích phạm vi áp dụng và giá trị pháp lý của CISG 1980.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "https://www.youtube.com/watch?v=ExkLI3t3jWU",
    "config": {},
    "estimatedMinutes": 12,
    "sortOrder": 2,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i05_flashcards",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m05",
    "itemType": "FLASHCARDS",
    "title": "Flashcards Chương 5: Hợp đồng Ngoại thương & Gia công Quốc tế (6 thẻ)",
    "summary": "Ôn tập CISG 1980, Điều 27 & 301 Luật Thương mại 2005, 4 điều kiện hiệu lực và định mức gia công.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {
      "flashcards": [
        {
          "id": "exm_i05_flashcards_fc1",
          "front": "Khi nào Công ước Viên 1980 (CISG) tự động áp dụng cho hợp đồng XNK của doanh nghiệp Việt Nam?",
          "back": "Khi cả doanh nghiệp Việt Nam và đối tác nước ngoài đều có trụ sở thương mại tại các quốc gia thành viên CISG và hai bên không thỏa thuận loại trừ CISG trong hợp đồng.",
          "hint": "Việt Nam là thành viên CISG từ 01/01/2017."
        },
        {
          "id": "exm_i05_flashcards_fc2",
          "front": "Theo Điều 27 Luật Thương mại Việt Nam 2005, hình thức bắt buộc của hợp đồng mua bán hàng hóa quốc tế là gì?",
          "back": "Phải được lập bằng văn bản hoặc các hình thức khác có giá trị pháp lý tương đương văn bản (như điện báo, telex, fax, thông điệp dữ liệu/email).",
          "hint": "Việt Nam đã bảo lưu Điều 96 CISG về hình thức văn bản."
        },
        {
          "id": "exm_i05_flashcards_fc3",
          "front": "Mức trần phạt vi phạm hợp đồng theo Điều 301 Luật Thương mại Việt Nam 2005 là bao nhiêu?",
          "back": "Không quá 8% giá trị phần nghĩa vụ hợp đồng bị vi phạm (không áp dụng cho trường hợp bồi thường thiệt hại thực tế).",
          "hint": "Con số 8% giá trị phần nghĩa vụ bị vi phạm."
        },
        {
          "id": "exm_i05_flashcards_fc4",
          "front": "Khi ký hợp đồng song ngữ Việt – Anh, điều khoản nào bắt buộc phải có để tránh tranh chấp dịch thuật?",
          "back": "Điều khoản quy định ngôn ngữ ưu tiên (Prevailing Language Clause), ví dụ: \"In case of discrepancy between Vietnamese and English versions, the English version shall prevail.\"",
          "hint": "Phải chỉ rõ bản ngôn ngữ nào có giá trị pháp lý cao nhất."
        },
        {
          "id": "exm_i05_flashcards_fc5",
          "front": "Nguyên liệu dư thừa sau khi kết thúc hợp đồng gia công quốc tế có thể xử lý bằng những cách nào?",
          "back": "Tái xuất trả bên đặt gia công, chuyển sang hợp đồng gia công tiếp theo, chuyển tiêu thụ nội địa (phải khai báo nộp đủ thuế NK & GTGT), biếu tặng hoặc tiêu hủy có giám sát hải quan.",
          "hint": "Tuyệt đối không tự ý bán nội địa khi chưa chuyển đổi mục đích sử dụng."
        },
        {
          "id": "exm_i05_flashcards_fc6",
          "front": "Báo cáo quyết toán (BCQT) trong hợp đồng gia công quốc tế dùng để làm gì?",
          "back": "Để doanh nghiệp giải trình với cơ quan hải quan sự cân đối giữa lượng nguyên phụ liệu nhập miễn thuế, lượng đã sử dụng theo định mức cho thành phẩm xuất khẩu và lượng tồn kho cuối kỳ.",
          "hint": "Nộp định kỳ hàng năm tài chính cho Chi cục Hải quan quản lý."
        }
      ]
    },
    "estimatedMinutes": 10,
    "sortOrder": 3,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i05_quiz",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m05",
    "itemType": "PRACTICE_QUIZ",
    "title": "Quiz Chương 5: Hợp đồng Mua bán & Gia công Quốc tế (6 câu • 10 phút)",
    "summary": "Kiểm tra khung pháp lý CISG 1980, hiệu lực hợp đồng, phạt vi phạm và quản trị định mức hợp đồng gia công.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {
      "timeLimitMinutes": 10,
      "shuffleQuestions": true,
      "questions": [
        {
          "id": "exm_q05_1",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Chương 5",
          "content": "Theo Điều 27 Luật Thương mại Việt Nam 2005 và bảo lưu Điều 96 CISG của Việt Nam, hợp đồng mua bán hàng hóa quốc tế phải được xác lập dưới hình thức nào?",
          "options": [
            {
              "id": "a",
              "text": "Bằng văn bản hoặc hình thức khác có giá trị pháp lý tương đương văn bản (như email, fax, thông điệp dữ liệu)"
            },
            {
              "id": "b",
              "text": "Có thể thỏa thuận hoàn toàn bằng lời nói qua điện thoại mà không cần bất kỳ xác nhận văn bản nào"
            },
            {
              "id": "c",
              "text": "Bắt buộc phải công chứng tại Bộ Ngoại giao mới có hiệu lực"
            },
            {
              "id": "d",
              "text": "Chỉ có hiệu lực khi được in trên giấy có đóng dấu đỏ của Phòng Thương mại"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Luật Thương mại Việt Nam 2005 yêu cầu hợp đồng mua bán hàng hóa quốc tế phải lập bằng văn bản hoặc hình thức tương đương văn bản như thông điệp dữ liệu."
        },
        {
          "id": "exm_q05_2",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Chương 5",
          "content": "Trong Hợp đồng gia công quốc tế, thuật ngữ CMT là viết tắt của chuỗi công đoạn nào?",
          "options": [
            {
              "id": "a",
              "text": "Cut – Make – Trim (Cắt – May – Hoàn thiện)"
            },
            {
              "id": "b",
              "text": "Cost – Marine – Tariff (Chi phí – Hàng hải – Thuế quan)"
            },
            {
              "id": "c",
              "text": "Customs – Management – Trade (Hải quan – Quản trị – Thương mại)"
            },
            {
              "id": "d",
              "text": "Contract – Money – Transport (Hợp đồng – Tiền tệ – Vận tải)"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "CMT (Cut – Make – Trim) là phương thức gia công thuần túy trong ngành dệt may/da giày, nơi bên nhận gia công chỉ thực hiện cắt, may, hoàn thiện trên nguyên liệu do khách hàng cấp."
        },
        {
          "id": "exm_q05_3",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Chương 5",
          "content": "Một doanh nghiệp Việt Nam ký hợp đồng bán hạt điều cho một doanh nghiệp tại Đức (cả Việt Nam và Đức đều là thành viên CISG 1980) và trong hợp đồng KHÔNG có điều khoản loại trừ CISG. Luật nào sẽ mặc nhiên điều chỉnh hợp đồng này?",
          "options": [
            {
              "id": "a",
              "text": "Công ước Viên 1980 về Hợp đồng mua bán hàng hóa quốc tế (CISG)"
            },
            {
              "id": "b",
              "text": "Chỉ áp dụng duy nhất Bộ luật Thương mại Đức"
            },
            {
              "id": "c",
              "text": "Quy tắc UCP 600 của Phòng Thương mại Quốc tế"
            },
            {
              "id": "d",
              "text": "Hiệp định chống bán phá giá của WTO"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Theo Điều 1(1)(a) CISG, khi các bên có trụ sở thương mại tại các quốc gia thành viên CISG và không thỏa thuận loại trừ, CISG tự động được áp dụng."
        },
        {
          "id": "exm_q05_4",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Chương 5",
          "content": "Điều khoản nào sau đây là ĐẶC THÙ BẮT BUỘC phải có trong Hợp đồng gia công quốc tế nhưng không xuất hiện trong hợp đồng mua bán hàng hóa thông thường?",
          "options": [
            {
              "id": "a",
              "text": "Định mức sử dụng nguyên vật liệu, tỷ lệ hao hụt và biện pháp xử lý nguyên liệu dư thừa/phế phẩm sau khi kết thúc hợp đồng"
            },
            {
              "id": "b",
              "text": "Tên hàng hóa và địa chỉ trụ sở của hai bên ký kết"
            },
            {
              "id": "c",
              "text": "Điều khoản bất khả kháng và giải quyết tranh chấp"
            },
            {
              "id": "d",
              "text": "Đồng tiền thanh toán và số tài khoản ngân hàng"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Do nguyên liệu gia công được miễn thuế nhập khẩu, pháp luật hải quan bắt buộc hợp đồng gia công phải quy định rõ định mức, hao hụt và phương án xử lý nguyên liệu dư thừa."
        },
        {
          "id": "exm_q05_5",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Chương 5",
          "content": "Một hợp đồng xuất khẩu trị giá 200.000 USD áp dụng Luật Thương mại Việt Nam 2005 có điều khoản phạt giao hàng chậm 0,5%/tuần. Người bán giao chậm toàn bộ lô hàng 4 tuần (không thuộc trường hợp bất khả kháng). Mức tiền phạt vi phạm hợp đồng tối đa hợp lệ cho trường hợp này là bao nhiêu?",
          "options": [
            {
              "id": "a",
              "text": "4.000 USD (tương đương 2% trị giá phần hàng giao chậm, nằm trong trần 8%)"
            },
            {
              "id": "b",
              "text": "20.000 USD (tương đương 10% trị giá hợp đồng)"
            },
            {
              "id": "c",
              "text": "16.000 USD (luôn phạt kịch trần 8% bất kể số tuần chậm)"
            },
            {
              "id": "d",
              "text": "0 USD vì Luật Thương mại Việt Nam cấm phạt chậm giao hàng"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Phạt 4 tuần × 0,5%/tuần = 2% × 200.000 USD = 4.000 USD. Mức 2% này nhỏ hơn trần tối đa 8% theo Điều 301 Luật Thương mại 2005 nên hoàn toàn hợp lệ."
        },
        {
          "id": "exm_q05_6",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Chương 5",
          "content": "Xưởng may gia công nhập miễn thuế 10.000 m vải để sản xuất 5.000 chiếc áo xuất khẩu với định mức tinh 1,8 m/áo và tỷ lệ hao hụt 5%. Sau khi xuất khẩu đủ 5.000 áo, xưởng còn dư chính xác bao nhiêu mét vải cần làm thủ tục xử lý thanh lý với cơ quan hải quan?",
          "options": [
            {
              "id": "a",
              "text": "550 m vải"
            },
            {
              "id": "b",
              "text": "1.000 m vải"
            },
            {
              "id": "c",
              "text": "100 m vải"
            },
            {
              "id": "d",
              "text": "0 m vải (đã sử dụng hết toàn bộ)"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Lượng vải tiêu hao hợp lệ = 5.000 × 1,8 × (1 + 0,05) = 9.450 m. Lượng vải dư thừa còn lại = 10.000 - 9.450 = 550 m phải xử lý đúng quy định hải quan."
        }
      ],
      "passPercent": 50
    },
    "estimatedMinutes": 10,
    "sortOrder": 4,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i06_a1",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m06",
    "itemType": "ARTICLE",
    "title": "Bài 6.1: Quy trình 8 Bước Tổ chức Thực hiện Hợp đồng Xuất khẩu & Quản trị Lịch tàu",
    "summary": "Trình tự chuẩn hóa thực hiện hợp đồng xuất khẩu từ kiểm tra L/C, chuẩn bị hàng, lấy Booking, đóng hàng, thông quan đến xuất trình bộ chứng từ đòi tiền.",
    "contentText": "# Bài 6.1: Quy trình 8 Bước Tổ chức Thực hiện Hợp đồng Xuất khẩu & Quản trị Lịch tàu\n\n## 1. Quy trình chuẩn 8 bước thực hiện Hợp đồng Xuất khẩu\n\nKý được hợp đồng ngoại thương mới chỉ là bước khởi đầu; năng lực **tổ chức thực hiện hợp đồng** mới là yếu tố quyết định doanh nghiệp có thu được tiền đúng hạn và giữ được biên lợi nhuận dự toán hay không. Một quy trình xuất khẩu chuyên nghiệp (đặc biệt với thanh toán L/C và điều kiện CIF/CFR) gồm **8 bước liên hoàn**:\n\n1. **Bước 1 — Tiếp nhận & Kiểm tra L/C (hoặc nhận đặt cọc T/T):** Ngay khi nhận điện SWIFT MT700, bộ phận Chứng từ (Docs) phải đối chiếu từng dòng với hợp đồng: tên/địa chỉ Beneficiary, trị giá, dung sai, cảng xếp/dỡ, ngày giao hàng muộn nhất (*Latest Shipment Date*), danh mục chứng từ và loại bỏ *Soft Clauses*. Nếu có sai sót, yêu cầu người mua **tu chỉnh L/C (Amendment)** ngay trước khi sản xuất hoặc đóng hàng.\n2. **Bước 2 — Xin giấy phép xuất khẩu (nếu có) & Tổ chức chuẩn bị hàng:** Kiểm tra danh mục hàng hóa thuộc diện quản lý chuyên ngành; sản xuất/thu gom hàng đúng quy cách chất lượng, đóng gói tiêu chuẩn xuất khẩu và in ký mã hiệu (*Shipping Marks*) chính xác.\n3. **Bước 3 — Đặt chỗ vận tải (Booking) với Hãng tàu / Forwarder:** Đối với điều kiện nhóm C hoặc D (CFR, CIF, CPT, CIP, DAP), người xuất khẩu chủ động đặt container. Nhân viên XNK phải theo dõi sát **3 mốc giờ cắt máng (Cut-off Times)** trên *Booking Confirmation*:\n   - **SI Cut-off (Shipping Instruction):** Hạn chót gửi chi tiết làm Vận đơn (Draft B/L).\n   - **VGM Cut-off (Verified Gross Mass):** Hạn chót khai báo tổng trọng lượng container đã xác minh theo Công ước SOLAS.\n   - **CY / Closing Time:** Hạn chót hạ container hàng tại bãi cảng và thanh lý hải quan.\n4. **Bước 4 — Kiểm tra chất lượng, Kiểm dịch & Hun trùng (nếu có):** Mời đơn vị giám định độc lập (SGS, Vinacontrol) lấy mẫu; làm kiểm dịch thực vật (*Phytosanitary*) cho nông sản hoặc hun trùng (*Fumigation*) cho kiện hàng đóng bằng pallet gỗ tiêu chuẩn ISPM 15.\n5. **Bước 5 — Mua bảo hiểm hàng hóa (với điều kiện CIF/CIP):** Phải hoàn tất ký kết và cấp đơn bảo hiểm **trước hoặc cùng ngày tàu chạy (On-board Date)** để đảm bảo hiệu lực bảo hiểm và phù hợp Điều 28 UCP 600.\n6. **Bước 6 — Đóng hàng, Khai báo Hải quan Xuất khẩu & Hạ bãi thông quan:** Lấy container rỗng tại depot, kiểm tra vỏ container kín nước/không mùi, đóng hàng, bấm kẹp chì (*Seal*), truyền tờ khai hải quan xuất khẩu trên ECUS5/VNACCS, hạ bãi và xác nhận qua khu vực giám sát hải quan.\n7. **Bước 7 — Nhận Vận đơn (B/L), Xin C/O & Hoàn thiện Bộ chứng từ:** Sau khi tàu chạy (*ATD*), gửi bộ chứng từ xin cấp Giấy chứng nhận xuất xứ (*C/O* tại VCCI hoặc Bộ Công Thương), đối chiếu chéo toàn bộ bộ chứng từ (Invoice, Packing List, B/L, C/O, Insurance) đảm bảo nhất quán 100%.\n8. **Bước 8 — Xuất trình bộ chứng từ đòi tiền & Lưu hồ sơ sau thông quan:** Xuất trình qua ngân hàng trong hạn (≤ 21 ngày sau ngày B/L), theo dõi tiền về và lưu trữ toàn bộ hồ sơ XNK tối thiểu **5 năm** theo quy định Luật Hải quan để phục vụ kiểm tra sau thông quan.\n\n## 2. Công thức tối ưu thể tích đóng hàng (CBM) và kiểm soát chi phí lưu container\n\nKhi lập kế hoạch đóng hàng lẻ (LCL) hoặc nguyên container (FCL — 20DC có thể tích hữu dụng khoảng $28\text{–}30\text{ CBM}$, 40DC khoảng $58\text{–}60\text{ CBM}$, 40HC khoảng $68\text{–}70\text{ CBM}$), nhân viên XNK tính thể tích lô hàng theo công thức:\n\n$$CBM = sum_{i=1}^{k} (L_i \times W_i \times H_i \times N_i)$$\n\nTrong đó $L_i, W_i, H_i$ là chiều dài, rộng, cao (tính bằng **mét**) của mỗi thùng carton loại $i$ và $N_i$ là số lượng thùng.\n\n> [!EXAMPLE]\n> **Ví dụ tính toán 6.1 — Lựa chọn loại container tối ưu từ thể tích CBM**\n> Một lô hàng xuất khẩu gồm $N = 800$ thùng carton đồng nhất có kích thước mỗi thùng $60\text{ cm} \times 40\text{ cm} \times 35\text{ cm}$ ($0,6 \times 0,4 \times 0,35\text{ m}$), trọng lượng cả bì $18\text{ kg/thùng}$.\n> - Thể tích tổng của lô hàng:\n> $$CBM = 0,6 \times 0,4 \times 0,35 \times 800 = mathbf{67,2\text{ CBM}}$$\n> - Tổng trọng lượng hàng: $800 \times 18 = 14.400\text{ kg} = 14,4\text{ tấn}$ (nhỏ hơn tải trọng tối đa 26–28 tấn của container 40ft).\n> - **Quyết định chọn container:** Container 40DC (tối đa ~60 CBM) không chứa hết; doanh nghiệp phải đặt **1 container 40HC (High Cube — chứa được ~68–70 CBM)** thay vì đặt 1 container 40DC + 1 container 20DC, giúp tiết kiệm hơn 1.500 USD tiền cước biển!\n\n> [!TIP]\n> **Mẹo kiểm soát lịch tàu mùa cao điểm:** Luôn đặt *Booking* sớm ít nhất **10–14 ngày** trước ngày tàu chạy dự kiến (ETD) và kiểm tra kỹ số ngày miễn lưu bãi tại cảng (*Free DEM*) cũng như miễn lưu vỏ container (*Free DET*) để không bị phát sinh phụ phí oan.\n> Nguồn: Tham khảo quy trình vận hành chuỗi cung ứng quốc tế tại [OpenStax Introduction to Business](https://openstax.org/details/books/introduction-business).",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {},
    "estimatedMinutes": 25,
    "sortOrder": 0,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i06_a2",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m06",
    "itemType": "ARTICLE",
    "title": "Bài 6.2: Quy trình Thực hiện Hợp đồng Nhập khẩu, Kiểm soát DEM/DET & Xử lý Khiếu nại",
    "summary": "Các bước thực hiện hợp đồng nhập khẩu từ mở L/C, nhận thông báo hàng đến, lấy D/O, thông quan, kiểm tra hàng đến xử lý tổn thất và khiếu nại bảo hiểm/người bán.",
    "contentText": "# Bài 6.2: Quy trình Thực hiện Hợp đồng Nhập khẩu, Kiểm soát DEM/DET & Xử lý Khiếu nại\n\n## 1. Quy trình 7 bước tổ chức thực hiện Hợp đồng Nhập khẩu\n\nỞ chiều nhập khẩu, sai sót trong khâu chuẩn bị giấy phép chuyên ngành hoặc chậm nhận chứng từ gốc sẽ khiến hàng nằm kẹt tại cảng đích, phát sinh chi phí lưu kho bãi khổng lồ. Quy trình nhập khẩu chuẩn gồm **7 bước**:\n\n1. **Bước 1 — Xin giấy phép nhập khẩu & Kiểm tra chính sách mặt hàng:** Xác định chính xác mã HS trước khi tàu chạy để biết hàng có phải xin giấy phép tự động, kiểm tra chất lượng nhà nước, công bố hợp quy hay kiểm dịch thực vật/động vật hay không.\n2. **Bước 2 — Mở L/C hoặc thanh toán đặt cọc T/T:** Thực hiện đúng hạn theo hợp đồng để người bán kịp tiến độ sản xuất.\n3. **Bước 3 — Thuê phương tiện vận tải & Mua bảo hiểm (nếu nhập theo EXW, FCA, FAS, FOB, CFR):** Chủ động chỉ định đại lý Forwarder tại nước xuất khẩu theo dõi tiến độ giao hàng và mua bảo hiểm hàng hóa trước khi tàu khởi hành.\n4. **Bước 4 — Nhận Giấy báo hàng đến (Arrival Notice — A/N) & Kiểm tra bộ chứng từ:** Khoảng 2–3 ngày trước khi tàu cập cảng (*ETA*), hãng tàu gửi *Arrival Notice*. Doanh nghiệp phải đối chiếu ngay bộ chứng từ gốc (hoặc chứng từ điện tử) do ngân hàng/người bán chuyển về. Nếu dùng L/C và phát hiện lỗi bất hợp lệ nghiêm trọng, quyết định từ chối hay chấp nhận có điều kiện trong khung 5 ngày làm việc.\n5. **Bước 5 — Thanh toán Local Charges & Lấy Lệnh giao hàng (Delivery Order — D/O):** Xuất trình Vận đơn gốc đã ký hậu hợp lệ (hoặc xác nhận *Telex Release/Surrendered B/L*) và đóng phí *Local Charges* (THC, D/O fee, CIC, cược vỏ container) cho hãng tàu/Forwarder để nhận **Lệnh giao hàng (D/O hoặc e-DO)**.\n6. **Bước 6 — Khai báo Hải quan Nhập khẩu, Nộp thuế & Thông quan lấy hàng:** Truyền tờ khai nhập khẩu trên ECUS5/VNACCS, nộp thuế nhập khẩu & GTGT, thực hiện kiểm tra chuyên ngành/kiểm hóa (nếu luồng Vàng/Đỏ), in mã vạch qua cổng cảng và kéo container về kho rút hàng, sau đó trả vỏ rỗng về depot đúng hạn để nhận lại tiền cược container.\n7. **Bước 7 — Kiểm tra hàng hóa tại kho & Xử lý khiếu nại (nếu có tổn thất):** Mở container có sự chứng kiến của lái xe/đại diện giám định nếu phát hiện kẹp chì (*Seal*) bị cắt, rách vỏ container hoặc hàng bị ẩm mốc, thiếu hụt.\n\n## 2. Quản trị chi phí lưu bãi (Demurrage) & lưu vỏ container (Detention)\n\nHai khoản phí \"ăn mòn\" lợi nhuận phổ biến nhất ở khâu nhập khẩu là **DEM (Demurrage — phí lưu container có hàng tại bãi cảng quá hạn miễn phí)** và **DET (Detention — phí lưu vỏ container ngoài cảng/tại kho doanh nghiệp quá hạn miễn phí)**.\n\n$$C_{DEM/DET} = n_{cont} \times left(sum_{d in DEM} r_{DEM}(d) + sum_{d in DET} r_{DET}(d)\right)$$\n\nLưu ý rằng biểu phí DEM/DET của hãng tàu thường tính theo **bậc thang lũy tiến** (ví dụ: ngày 1–5 sau Free Time tính 40 USD/ngày/cont 40ft, từ ngày thứ 6 trở đi tăng vọt lên 80–120 USD/ngày/cont!).\n\n> [!EXAMPLE]\n> **Tình huống thực tế 6.2 — Xử lý đúng quy trình khi container nhập khẩu bị thiếu hàng & rách bao bì**\n> Công ty nhập khẩu hạt nhựa tại Hải Phòng kéo 2 container 40ft về kho thì phát hiện 1 container có số chì (*Seal*) không khớp với Vận đơn và thiếu 45 bao nguyên liệu (trị giá 2.700 USD). Thay vì tự ý rút hết hàng rồi mới nhắn tin khiếu nại người bán, trưởng phòng XNK đã thực hiện đúng **4 bước lập hồ sơ khiếu nại có giá trị pháp lý**:\n> 1. Dừng ngay việc rút hàng, chụp ảnh/quay video nguyên trạng số container và số chì thực tế.\n> 2. Lập **Biên bản hàng đổ vỡ/thiếu hụt (COR / ROROC)** có chữ ký xác nhận của đại diện hãng tàu/cảng và mời đơn vị giám định độc lập (Vinacontrol/SGS) lập **Biên bản giám định (Survey Report)**.\n> 3. Gửi **Thư dự kháng (Letter of Reservation)** ngay lập tức cho hãng tàu và thông báo tổn thất cho công ty bảo hiểm trong thời hạn quy định.\n> 4. Gửi hồ sơ khiếu nại hoàn chỉnh kèm chứng từ gốc để được công ty bảo hiểm bồi thường 100% giá trị tổn thất.\n\n> [!WARNING]\n> **Cảnh báo mất quyền khiếu nại bảo hiểm/hãng tàu:** Nếu người nhập khẩu ký nhận hàng sạch tại cảng mà không lập biên bản ghi nhận tình trạng bất thường của container/seal ngay tại thời điểm giao nhận, hãng tàu và công ty bảo hiểm có quyền **từ chối bồi thường** vì không chứng minh được tổn thất xảy ra trong quá trình vận tải quốc tế.",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {},
    "estimatedMinutes": 25,
    "sortOrder": 1,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i06_video",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m06",
    "itemType": "VIDEO",
    "title": "Video Chương 6: Logistics Flow by Sea Shipment — Luồng Hàng hóa & Luồng Chứng từ XNK (IINO san)",
    "summary": "Video mô phỏng trực quan quy trình vận chuyển đường biển quốc tế từ kho người bán đến kho người mua song song với luồng chứng từ.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "https://www.youtube.com/watch?v=PK7c9aOb8NQ",
    "config": {},
    "estimatedMinutes": 11,
    "sortOrder": 2,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i06_flashcards",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m06",
    "itemType": "FLASHCARDS",
    "title": "Flashcards Chương 6: Tổ chức Thực hiện Hợp đồng XNK (6 thẻ)",
    "summary": "Ôn nhanh SI/VGM/CY Cut-off, Arrival Notice, D/O, DEM vs DET và hồ sơ khiếu nại tổn thất.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {
      "flashcards": [
        {
          "id": "exm_i06_flashcards_fc1",
          "front": "Ba mốc Cut-off Time quan trọng trên Booking Confirmation của hãng tàu là gì?",
          "back": "1) SI Cut-off (hạn gửi chi tiết làm B/L), 2) VGM Cut-off (hạn khai báo tổng trọng lượng container xác minh theo SOLAS), 3) CY/Closing Time (hạn hạ container tại cảng và thông quan).",
          "hint": "Trễ một trong 3 mốc này container sẽ bị rớt tàu (Roll over)."
        },
        {
          "id": "exm_i06_flashcards_fc2",
          "front": "Phân biệt phí DEM (Demurrage) và phí DET (Detention)?",
          "back": "DEM là phí lưu container có hàng tại bãi cảng vượt quá số ngày miễn phí. DET là phí lưu vỏ container ngoài cảng (tại kho DN) vượt quá số ngày miễn phí cho đến khi trả vỏ rỗng về depot.",
          "hint": "DEM = trong bãi cảng; DET = ngoài cảng (tại kho khách)."
        },
        {
          "id": "exm_i06_flashcards_fc3",
          "front": "Lệnh giao hàng (Delivery Order — D/O) có tác dụng gì trong quy trình nhập khẩu?",
          "back": "Là chứng từ do hãng tàu hoặc Forwarder phát hành cho người nhập khẩu sau khi nộp B/L gốc và đóng Local Charges, cho phép người nhập khẩu vào cảng làm thủ tục lấy container hàng ra.",
          "hint": "Chìa khóa để cảng giao container cho doanh nghiệp nhập khẩu."
        },
        {
          "id": "exm_i06_flashcards_fc4",
          "front": "Theo Điều 28 UCP 600, ngày phát hành chứng từ bảo hiểm phải thỏa mãn điều kiện thời gian nào?",
          "back": "Không được muộn hơn ngày giao hàng lên tàu (On-board Date), trừ khi trên chứng từ bảo hiểm thể hiện rõ hiệu lực bảo hiểm có giá trị muộn nhất từ ngày giao hàng.",
          "hint": "Không thể mua bảo hiểm sau khi tàu đã chạy ra khơi."
        },
        {
          "id": "exm_i06_flashcards_fc5",
          "front": "Cần làm gì ngay lập tức khi phát hiện container nhập khẩu bị cắt chì (Seal) hoặc rách vỡ?",
          "back": "Giữ nguyên hiện trạng, quay phim/chụp ảnh, lập biên bản bất thường (COR/ROROC) có xác nhận của cảng/hãng tàu, gửi Thư dự kháng và mời đơn vị giám định độc lập lập Survey Report.",
          "hint": "Tuyệt đối không tự ý rút hết hàng trước khi có biên bản xác nhận."
        },
        {
          "id": "exm_i06_flashcards_fc6",
          "front": "Thời hạn lưu trữ hồ sơ chứng từ xuất nhập khẩu theo Luật Hải quan Việt Nam là bao lâu?",
          "back": "Tối thiểu 5 năm kể từ ngày đăng ký tờ khai hải quan để phục vụ công tác kiểm tra sau thông quan.",
          "hint": "Con số 5 năm bắt buộc đối với mọi doanh nghiệp XNK."
        }
      ]
    },
    "estimatedMinutes": 10,
    "sortOrder": 3,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i06_quiz",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m06",
    "itemType": "PRACTICE_QUIZ",
    "title": "Quiz Chương 6: Tổ chức Thực hiện Hợp đồng XNK (6 câu • 10 phút)",
    "summary": "Kiểm tra quy trình thực hiện HĐ xuất khẩu, nhập khẩu, tính CBM chọn container và xử lý sự cố DEM/DET, khiếu nại.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {
      "timeLimitMinutes": 10,
      "shuffleQuestions": true,
      "questions": [
        {
          "id": "exm_q06_1",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Chương 6",
          "content": "Trong quy trình xuất khẩu đường biển, mốc thời gian VGM Cut-off trên Booking Confirmation yêu cầu doanh nghiệp phải nộp thông tin gì cho hãng tàu?",
          "options": [
            {
              "id": "a",
              "text": "Phiếu xác nhận tổng trọng lượng container đã cân (Verified Gross Mass) theo Công ước SOLAS"
            },
            {
              "id": "b",
              "text": "Giấy chứng nhận xuất xứ hàng hóa (C/O) bản gốc"
            },
            {
              "id": "c",
              "text": "Hóa đơn giá trị gia tăng nội địa của nhà cung cấp bao bì"
            },
            {
              "id": "d",
              "text": "Tờ khai quyết toán thuế thu nhập doanh nghiệp"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "VGM (Verified Gross Mass) là yêu cầu bắt buộc theo Công ước SOLAS nhằm đảm bảo an toàn xếp dỡ và cân bằng trọng tải trên tàu biển."
        },
        {
          "id": "exm_q06_2",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Chương 6",
          "content": "Trong quy trình thực hiện hợp đồng nhập khẩu, chứng từ nào do hãng tàu hoặc Forwarder cấp để người nhập khẩu xuất trình tại cảng và lấy container hàng ra ngoài?",
          "options": [
            {
              "id": "a",
              "text": "Lệnh giao hàng (Delivery Order — D/O hoặc e-DO)"
            },
            {
              "id": "b",
              "text": "Đơn đề nghị mở L/C (L/C Application)"
            },
            {
              "id": "c",
              "text": "Phiếu đóng gói hàng hóa (Packing List)"
            },
            {
              "id": "d",
              "text": "Hợp đồng bảo hiểm hàng hải (Insurance Policy)"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Sau khi nhận Arrival Notice, người nhập khẩu nộp B/L gốc (hoặc xác nhận Surrendered/Telex Release) và thanh toán Local Charges để hãng tàu phát hành Lệnh giao hàng (D/O)."
        },
        {
          "id": "exm_q06_3",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Chương 6",
          "content": "Doanh nghiệp nhập khẩu chậm thông quan khiến container nằm tại bãi cảng Cát Lái vượt quá 7 ngày miễn phí của hãng tàu. Khoản phí phát sinh cho những ngày nằm quá hạn tại bãi cảng này gọi là gì?",
          "options": [
            {
              "id": "a",
              "text": "Phí lưu bãi container (Demurrage — DEM)"
            },
            {
              "id": "b",
              "text": "Phí lưu vỏ container tại kho riêng (Detention — DET)"
            },
            {
              "id": "c",
              "text": "Phí phụ trội nhiên liệu (BAF)"
            },
            {
              "id": "d",
              "text": "Phí cân bằng vỏ container (CIC)"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "DEM (Demurrage) là phí áp dụng khi container còn nằm trong bãi cảng quá hạn miễn phí; DET (Detention) áp dụng khi container đã kéo ra ngoài cảng nhưng trả vỏ rỗng trễ hạn."
        },
        {
          "id": "exm_q06_4",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Chương 6",
          "content": "Theo quy định thực hành xuất khẩu bằng thanh toán L/C (Điều 28 UCP 600), thời điểm mua và ngày phát hành Đơn bảo hiểm (Insurance Policy) cho lô hàng CIF cần đáp ứng yêu cầu nào?",
          "options": [
            {
              "id": "a",
              "text": "Ngày phát hành không được muộn hơn ngày giao hàng lên tàu (On-board Date), trừ khi đơn bảo hiểm nêu rõ hiệu lực bắt đầu muộn nhất từ ngày giao hàng"
            },
            {
              "id": "b",
              "text": "Có thể mua bảo hiểm sau khi tàu đã chạy được 10 ngày miễn là trước khi tàu cập cảng đích"
            },
            {
              "id": "c",
              "text": "Chỉ cần mua bảo hiểm sau khi ngân hàng thanh toán xong tiền hàng"
            },
            {
              "id": "d",
              "text": "Ngày phát hành bảo hiểm phải sau ngày cấp C/O ít nhất 3 ngày"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Hàng hóa phải được bảo hiểm kể từ lúc xếp lên tàu; chứng từ bảo hiểm ghi ngày sau ngày B/L mà không có điều khoản hiệu lực hồi tố từ ngày giao hàng sẽ bị ngân hàng bắt lỗi bất hợp lệ."
        },
        {
          "id": "exm_q06_5",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Chương 6",
          "content": "Một lô hàng xuất khẩu gồm 500 thùng carton có kích thước mỗi thùng 50 cm × 40 cm × 30 cm, tổng trọng lượng 9 tấn. Tổng thể tích CBM của lô hàng là bao nhiêu và loại container nào tối ưu chi phí nhất?",
          "options": [
            {
              "id": "a",
              "text": "30 CBM — đóng vừa khít tối ưu trong 1 container 20DC (hoặc 1 container 40DC nếu cần dư không gian xếp pallet)"
            },
            {
              "id": "b",
              "text": "60 CBM — bắt buộc phải đặt 1 container 40HC"
            },
            {
              "id": "c",
              "text": "15 CBM — bắt buộc phải đặt 2 container 20DC"
            },
            {
              "id": "d",
              "text": "120 CBM — phải đặt 2 container 40DC"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Thể tích mỗi thùng = 0,5 × 0,4 × 0,3 = 0,06 CBM. Tổng thể tích 500 thùng = 500 × 0,06 = 30 CBM, phù hợp đóng 1 container 20DC (dung tích ~28–30 CBM) hoặc 40DC nếu có pallet."
        },
        {
          "id": "exm_q06_6",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Chương 6",
          "content": "Khi kéo container nhập khẩu từ cảng về kho, nhân viên giao nhận phát hiện kẹp chì (Seal) bị rách và số chì thực tế khác với số chì ghi trên Vận đơn. Hành động nào sau đây là ĐÚNG quy trình để bảo vệ quyền khiếu nại bồi thường?",
          "options": [
            {
              "id": "a",
              "text": "Giữ nguyên hiện trạng container, chụp ảnh/quay video, lập biên bản bất thường có xác nhận của bên liên quan, gửi Thư dự kháng cho hãng tàu và mời giám định độc lập (SGS/Vinacontrol)"
            },
            {
              "id": "b",
              "text": "Cắt chì rút toàn bộ hàng vào kho trước rồi tuần sau mới gửi email báo cho người bán"
            },
            {
              "id": "c",
              "text": "Tự mua một chiếc kẹp chì mới bấm lại cho đẹp hồ sơ rồi mới thông báo cho công ty bảo hiểm"
            },
            {
              "id": "d",
              "text": "Từ chối thanh toán toàn bộ thuế nhập khẩu cho cơ quan hải quan và bỏ luôn container tại kho"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Việc giữ nguyên hiện trạng, lập biên bản pháp lý ngay lập tức và có chứng thư giám định độc lập là bằng chứng bắt buộc để đòi bồi thường từ hãng tàu hoặc công ty bảo hiểm."
        }
      ],
      "passPercent": 50
    },
    "estimatedMinutes": 10,
    "sortOrder": 4,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i07_a1",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m07",
    "itemType": "ARTICLE",
    "title": "Bài 7.1: Hệ thống Chứng từ Thương mại & Tài chính (Hối phiếu, Invoice, Packing List, C/O)",
    "summary": "Chức năng pháp lý và kỹ thuật lập chuẩn xác Hối phiếu (Bill of Exchange), Hóa đơn thương mại, Phiếu đóng gói và Giấy chứng nhận xuất xứ C/O hưởng ưu đãi thuế FTA.",
    "contentText": "# Bài 7.1: Hệ thống Chứng từ Thương mại & Tài chính (Hối phiếu, Invoice, Packing List, C/O)\n\n## 1. Phân loại hệ thống chứng từ trong kinh doanh XNK\n\nTrong thương mại quốc tế, **bộ chứng từ (Shipping Documents)** không chỉ là giấy tờ đi kèm hàng hóa mà chính là **đại diện pháp lý của lô hàng và quyền đòi tiền**. Bộ chứng từ XNK được chia làm 2 nhóm lớn:\n- **Chứng từ tài chính (Financial Documents):** Chủ yếu là **Hối phiếu (Bill of Exchange / Draft)** — mệnh lệnh đòi tiền vô điều kiện do người xuất khẩu (*Drawer*) ký phát đòi người nhập khẩu hoặc ngân hàng phát hành (*Drawee*) trả một số tiền nhất định ngay khi nhìn thấy (*At sight*) hoặc vào một ngày xác định trong tương lai (*Usance Draft*).\n- **Chứng từ thương mại (Commercial & Transport Documents):** Gồm Hóa đơn thương mại (*Commercial Invoice*), Phiếu đóng gói (*Packing List*), Vận đơn (*Bill of Lading / Air Waybill*), Chứng từ bảo hiểm (*Insurance Policy*), Giấy chứng nhận xuất xứ (*C/O*), và các chứng thư chuyên ngành (*C/Q, Phytosanitary, Fumigation*).\n\n## 2. Kỹ thuật lập 3 chứng từ thương mại cốt lõi không sai sót\n\n### a) Hóa đơn thương mại (Commercial Invoice — CI)\nLà chứng từ trung tâm xác nhận giá trị giao dịch, cơ sở để tính thuế hải quan và đòi tiền thanh toán. Theo Điều 18 UCP 600, Commercial Invoice phải do chính **Người thụ hưởng (Beneficiary)** phát hành, đứng tên người trả tiền là **Người mở L/C (Applicant)**, sử dụng đúng đồng tiền của L/C, mô tả hàng hóa phải **tương ứng chính xác (Correspond)** với mô tả trong L/C và tổng số tiền không được vượt quá trị giá L/C (trừ trường hợp có dung sai cho phép). *Lưu ý:* Phân biệt **Proforma Invoice (PI — Hóa đơn chiếu lệ)** dùng để chào giá/đặt cọc trước khi giao hàng với **Commercial Invoice (CI)** lập chính thức khi giao hàng.\n\n### b) Phiếu đóng gói (Packing List — P/L)\nThể hiện chi tiết cách thức đóng gói lô hàng: số lượng kiện/thùng/pallet, trọng lượng tịnh (**Net Weight — N.W**), trọng lượng cả bì (**Gross Weight — G.W**), kích thước/thể tích (**Measurement / CBM**) và ký mã hiệu (**Shipping Marks**). Quy tắc vàng: *Tổng số lượng, tổng kiện, N.W, G.W trên Packing List phải khớp tuyệt đối từng con số với Commercial Invoice, Vận đơn (B/L) và Tờ khai hải quan.*\n\n### c) Giấy chứng nhận xuất xứ (Certificate of Origin — C/O)\nLà \"tấm hộ chiếu thuế quan\" chứng minh hàng hóa có xuất xứ từ một quốc gia/vùng lãnh thổ cụ thể nhằm hưởng **thuế suất nhập khẩu ưu đãi đặc biệt (thường giảm từ 10%–25% xuống còn 0%–5%)** theo các Hiệp định Thương mại Tự do (FTA) mà Việt Nam tham gia:\n\n| Mẫu C/O phổ biến | Hiệp định FTA tương ứng | Thị trường áp dụng chính |\n| :--- | :--- | :--- |\n| **C/O Form D** | ATIGA | Các nước ASEAN (Thái Lan, Singapore, Malaysia, Indonesia...) |\n| **C/O Form E** | ACFTA | Trung Quốc và các nước ASEAN |\n| **C/O Form AK / VK** | AKFTA / VKFTA | Hàn Quốc (VKFTA là song phương Việt Nam – Hàn Quốc) |\n| **C/O Form AJ / VJ** | AJCEP / VJEPA | Nhật Bản |\n| **C/O Form EUR.1 / Tự chứng nhận REX** | EVFTA | 27 nước Liên minh Châu Âu (EU) |\n| **C/O Form CPTPP** | CPTPP | Canada, Mexico, Úc, New Zealand, Nhật Bản, Anh... |\n| **C/O Form RCEP** | RCEP | 10 nước ASEAN + Trung Quốc, Nhật Bản, Hàn Quốc, Úc, New Zealand |\n| **C/O Form B** | Không ưu đãi (Non-preferential) | Mọi thị trường (chỉ chứng nhận xuất xứ thông thường) |\n\n> [!EXAMPLE]\n> **Tình huống thực tế 7.1 — Tiết kiệm 32.000 USD tiền thuế nhờ lập đúng C/O Form E có hóa đơn bên thứ ba**\n> Công ty X tại Việt Nam nhập khẩu lô máy móc trị giá 200.000 USD sản xuất tại Thâm Quyến (Trung Quốc), nhưng hợp đồng và hóa đơn thương mại lại do một công ty thương mại tại Singapore phát hành (*Third-party Invoicing*). Thuế suất MFN là 16%, trong khi thuế suất ưu đãi ACFTA (C/O Form E) là **0%**. Nếu nhà cung cấp quên đánh dấu tích vào ô **\"Third Party Invoicing\"** trên C/O Form E và không ghi tên công ty Singapore tại ô số 7, hải quan Việt Nam sẽ bác bỏ C/O và doanh nghiệp mất ngay **32.000 USD** tiền thuế nhập khẩu!\n\n> [!TIP]\n> **Mẹo kiểm tra bộ chứng từ bằng Quy tắc \"Tam giác khớp lệnh\":** Luôn đặt 3 chứng từ **Commercial Invoice — Packing List — Bill of Lading** cạnh nhau và dò chéo 6 trường bắt buộc: *Tên/địa chỉ Shipper–Consignee, Mô tả hàng & HS Code, Số lượng/Trọng lượng (N.W/G.W), Số Container/Seal, Cảng xếp/Cảng dỡ và Điều kiện Incoterms*.\n> Nguồn: Tham khảo quy tắc xuất xứ và chứng từ thương mại tại [WTO](https://www.wto.org/) và [US Trade.gov](https://www.trade.gov/know-your-incoterms).",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {},
    "estimatedMinutes": 25,
    "sortOrder": 0,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i07_a2",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m07",
    "itemType": "ARTICLE",
    "title": "Bài 7.2: Vận đơn Đường biển (B/L), Vận đơn Hàng không (AWB) & Chứng từ Bảo hiểm – Chuyên ngành",
    "summary": "Ba chức năng cốt lõi của Vận đơn đường biển B/L, phân biệt Original/Surrendered/Sea Waybill và Master/House B/L, so sánh AWB và các chứng thư kiểm dịch.",
    "contentText": "# Bài 7.2: Vận đơn Đường biển (B/L), Vận đơn Hàng không (AWB) & Chứng từ Bảo hiểm – Chuyên ngành\n\n## 1. Vận đơn đường biển (Ocean Bill of Lading — B/L): \"Chứng từ quyền lực nhất\"\n\nTrong toàn bộ hồ sơ xuất nhập khẩu đường biển, **Vận đơn đường biển (B/L)** giữ vị trí tối thượng bởi nó mang đồng thời **3 chức năng pháp lý** không thể thay thế:\n1. **Biên lai nhận hàng để chở (Receipt of Goods):** Xác nhận hãng tàu đã nhận đúng số lượng, tình trạng bên ngoài của hàng hóa để vận chuyển.\n2. **Bằng chứng của hợp đồng vận tải (Evidence of Contract of Carriage):** Quy định quyền và trách nhiệm giữa người gửi hàng (*Shipper*) và người chuyên chở (*Carrier*).\n3. **Chứng từ sở hữu hàng hóa (Document of Title — CHỨC NĂNG ĐẶC BIỆT NHẤT):** Ai cầm trong tay bản gốc Vận đơn hợp lệ (và được ký hậu hợp pháp nếu là B/L theo lệnh) thì người đó có quyền sở hữu và nhận hàng tại cảng đích. Nhờ chức năng này, ngân hàng mới dám tài trợ thanh toán L/C (bằng cách ghi *Consignee: To Order of Issuing Bank*).\n\n## 2. Phân loại Vận đơn đường biển cần nắm vững khi thực hành\n\n### Theo cách chuyển nhượng quyền sở hữu:\n- **Vận đơn đích danh (Straight B/L):** Ghi rõ tên, địa chỉ người nhận hàng cụ thể tại ô *Consignee*; không thể chuyển nhượng cho người thứ ba bằng ký hậu.\n- **Vận đơn theo lệnh (To Order B/L):** Ô *Consignee* ghi *\"To Order\"* hoặc *\"To Order of [Tên Ngân hàng]\"*. Có thể chuyển nhượng linh hoạt bằng cách **ký hậu (Endorsement)** ở mặt sau — đây là loại B/L bắt buộc trong hầu hết các giao dịch thanh toán L/C.\n\n### Theo phương thức giao nhận chứng từ:\n- **Original B/L (Vận đơn gốc — thường phát hành bộ 3 bản gốc 3/3):** Người nhập khẩu phải nộp ít nhất 1 bản gốc cho hãng tàu tại cảng đích mới lấy được Lệnh giao hàng (D/O). An toàn nhất cho người bán khi thanh toán D/P hoặc L/C.\n- **Surrendered B/L / Telex Release (Vận đơn điện giao hàng):** Người bán nộp lại bộ B/L gốc cho hãng tàu tại cảng xuất để hãng tàu gửi điện báo cho đại lý tại cảng đích giao hàng cho người mua mà không cần B/L gốc. Cực kỳ tiện lợi cho tuyến ngắn (Việt Nam – Trung Quốc, Thái Lan, Hàn Quốc) khi tàu đến nhanh hơn chuyển phát nhanh chứng từ, **nhưng người bán CHỈ được làm Telex Release sau khi đã nhận đủ 100% tiền hàng!**\n- **Sea Waybill (Giấy gửi hàng đường biển):** Không phải chứng từ sở hữu hàng hóa, không cần bản gốc để nhận hàng — chỉ dùng cho giao dịch nội bộ công ty mẹ – con hoặc khách hàng cực kỳ tin cậy.\n\n### Theo chủ thể phát hành:\n- **Master B/L (MBL):** Do chính **Hãng tàu (Shipping Line)** phát hành (Maersk, MSC, ONE, CMA CGM...).\n- **House B/L (HBL):** Do **Công ty giao nhận (Forwarder / NVOCC)** phát hành cho khách hàng khi gom hàng lẻ (LCL) hoặc cung cấp dịch vụ trọn gói.\n\n### Theo tình trạng ghi chú của thuyền trưởng:\n- **Clean B/L (Vận đơn hoàn hảo):** Không có bất kỳ ghi chú xấu nào về tình trạng bao bì/hàng hóa (rách, ướt, móp méo). Ngân hàng trong giao dịch L/C **CHỈ chấp nhận Clean B/L** (Điều 27 UCP 600).\n\n## 3. So sánh Vận đơn Hàng không (AWB) và các chứng từ chuyên ngành khác\n\nKhác với B/L đường biển, **Vận đơn hàng không (Air Waybill — AWB)** chỉ có **2 chức năng đầu** (biên lai nhận hàng và bằng chứng hợp đồng vận tải), **KHÔNG phải chứng từ sở hữu hàng hóa** và không thể chuyển nhượng bằng ký hậu. Lý do rất thực tế: máy bay chỉ mất vài giờ đến 1–2 ngày để tới nơi, nên hàng hóa được giao thẳng cho người nhận đích danh ghi trên AWB mà không cần chờ bộ chứng từ gốc.\n\nBên cạnh vận đơn, tùy mặt hàng, bộ hồ sơ còn cần:\n- **Chứng từ bảo hiểm (Insurance Policy / Certificate):** Ghi rõ điều kiện bảo hiểm ICC (A)/(B)/(C), số tiền bảo hiểm (≥ 110% CIF/CIP) và đại lý giải quyết khiếu nại tại cảng đích.\n- **Giấy chứng nhận kiểm dịch thực vật (Phytosanitary Certificate)** & **Chứng thư hun trùng (Fumigation Certificate):** Bắt buộc cho nông sản, thực phẩm và bao bì gỗ.\n- **Giấy chứng nhận chất lượng/số lượng (C/Q — Certificate of Quality / Quantity):** Do nhà sản xuất hoặc tổ chức giám định độc lập (SGS, Intertek, Vinacontrol) cấp.\n\n> [!EXAMPLE]\n> **Tình huống thực tế 7.2 — Rủi ro mất trắng tiền hàng vì phát hành Surrendered B/L quá sớm**\n> Một nhân viên chứng từ mới vào nghề xuất khẩu 1 container thanh long sang Thượng Hải theo phương thức **T/T 30% cọc – 70% sau khi gửi Copy B/L**. Vì thời gian tàu chạy chỉ 4 ngày, người mua hối thúc làm ngay *Surrendered B/L* để kịp rút hàng tránh hư hỏng và hứa \"ngày mai chuyển 70% còn lại\". Nhân viên đồng ý làm Telex Release khi chưa nhận tiền. Kết quả: người mua lấy hàng xong liền viện cớ quả bị thâm để ép giảm 40% tiền hàng. **Bài học xương máu:** Không bao giờ giải phóng quyền kiểm soát B/L (Telex Release) khi tiền chưa nổi trên tài khoản!\n\n> [!WARNING]\n> **Cảnh báo rủi ro \"Ký phát Vận đơn lùi ngày\" (Antedated B/L):** Khi hàng giao trễ hơn *Latest Shipment Date* của L/C, tuyệt đối **không** cấu kết với hãng tàu/Forwarder để lùi ngày trên Vận đơn (ví dụ hàng xếp ngày 03/05 nhưng ghi *On-board Date* là 30/04). Đây là hành vi **gian lận thương mại nghiêm trọng (Trade Fraud)** (vi phạm CLO5), nếu bị phát hiện ngân hàng có quyền từ chối thanh toán, công ty bảo hiểm hủy hiệu lực bồi thường và doanh nghiệp đối mặt với vụ kiện hình sự quốc tế.",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {},
    "estimatedMinutes": 25,
    "sortOrder": 1,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i07_video",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m07",
    "itemType": "VIDEO",
    "title": "Video Chương 7: Import Documents Explained — Invoice, B/L, C/O, Insurance & Packing List",
    "summary": "Video giải thích cấu trúc, chức năng và mối liên kết giữa 5 chứng từ thương mại quan trọng nhất trong một bộ hồ sơ XNK.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "https://www.youtube.com/watch?v=T8Ou1_Oo0xI",
    "config": {},
    "estimatedMinutes": 12,
    "sortOrder": 2,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i07_flashcards",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m07",
    "itemType": "FLASHCARDS",
    "title": "Flashcards Chương 7: Bộ Chứng từ Xuất nhập khẩu (6 thẻ)",
    "summary": "Ôn tập 3 chức năng của B/L, sự khác biệt B/L vs AWB, các mẫu C/O FTA và rủi ro Surrendered B/L.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {
      "flashcards": [
        {
          "id": "exm_i07_flashcards_fc1",
          "front": "Chức năng pháp lý ĐẶC BIỆT NHẤT của Vận đơn đường biển (B/L) mà Vận đơn hàng không (AWB) KHÔNG có là gì?",
          "back": "Chức năng Chứng từ sở hữu hàng hóa (Document of Title) — cho phép chuyển nhượng quyền nhận hàng bằng cách ký hậu (Endorsement) trên B/L theo lệnh.",
          "hint": "Nhờ chức năng này mà ngân hàng kiểm soát được hàng trong L/C."
        },
        {
          "id": "exm_i07_flashcards_fc2",
          "front": "Phân biệt Proforma Invoice (PI) và Commercial Invoice (CI)?",
          "back": "PI (Hóa đơn chiếu lệ) dùng trước khi giao hàng để xác nhận đặt hàng, đặt cọc hoặc mở L/C. CI (Hóa đơn thương mại) phát hành chính thức khi giao hàng để đòi tiền và làm thủ tục hải quan.",
          "hint": "PI = trước giao hàng; CI = chứng từ thanh toán & hải quan chính thức."
        },
        {
          "id": "exm_i07_flashcards_fc3",
          "front": "C/O Form D, Form E và Form EUR.1 áp dụng cho các hiệp định thương mại nào?",
          "back": "Form D: ASEAN (ATIGA); Form E: ASEAN – Trung Quốc (ACFTA); Form EUR.1 (hoặc tự chứng nhận REX): Việt Nam – Liên minh châu Âu (EVFTA).",
          "hint": "Các mẫu C/O giúp giảm thuế nhập khẩu xuống 0%–5%."
        },
        {
          "id": "exm_i07_flashcards_fc4",
          "front": "Khi nào người xuất khẩu mới được phép làm Surrendered B/L (Telex Release)?",
          "back": "CHỈ sau khi đã nhận đủ 100% tiền hàng nổi trên tài khoản ngân hàng (hoặc với đối tác nội bộ tin cậy tuyệt đối), vì khi làm Telex Release người bán mất hoàn toàn quyền kiểm soát hàng hóa.",
          "hint": "Nguyên tắc an toàn dòng tiền tối thượng."
        },
        {
          "id": "exm_i07_flashcards_fc5",
          "front": "Thế nào là Vận đơn hoàn hảo (Clean Bill of Lading) theo Điều 27 UCP 600?",
          "back": "Là vận đơn không có bất kỳ điều khoản hay ghi chú rõ ràng nào tuyên bố tình trạng khuyết tật của hàng hóa hoặc bao bì (như bao bì rách, ẩm ướt, gỉ sét).",
          "hint": "Ngân hàng chỉ thanh toán L/C cho Clean B/L."
        },
        {
          "id": "exm_i07_flashcards_fc6",
          "front": "Phân biệt Master B/L (MBL) và House B/L (HBL)?",
          "back": "MBL do chính Hãng tàu (Carrier) phát hành; HBL do Công ty giao nhận vận tải (Forwarder/NVOCC) phát hành cho chủ hàng khi gom hàng lẻ (LCL) hoặc cung cấp dịch vụ trọn gói.",
          "hint": "Ai là người đứng tên phát hành vận đơn?"
        }
      ]
    },
    "estimatedMinutes": 10,
    "sortOrder": 3,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i07_quiz",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m07",
    "itemType": "PRACTICE_QUIZ",
    "title": "Quiz Chương 7: Bộ Chứng từ trong Kinh doanh XNK (6 câu • 10 phút)",
    "summary": "Kiểm tra hiểu biết về Commercial Invoice, Packing List, C/O ưu đãi FTA, Vận đơn B/L – AWB và đạo đức chứng từ.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {
      "timeLimitMinutes": 10,
      "shuffleQuestions": true,
      "questions": [
        {
          "id": "exm_q07_1",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Chương 7",
          "content": "Chứng từ nào sau đây mang đồng thời 3 chức năng: biên lai nhận hàng, bằng chứng hợp đồng vận tải và chứng từ sở hữu hàng hóa có thể chuyển nhượng?",
          "options": [
            {
              "id": "a",
              "text": "Vận đơn đường biển theo lệnh (To Order Ocean Bill of Lading)"
            },
            {
              "id": "b",
              "text": "Vận đơn hàng không (Air Waybill — AWB)"
            },
            {
              "id": "c",
              "text": "Phiếu đóng gói hàng hóa (Packing List)"
            },
            {
              "id": "d",
              "text": "Giấy chứng nhận kiểm dịch thực vật (Phytosanitary Certificate)"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Chỉ Vận đơn đường biển (đặc biệt là To Order B/L) mới có chức năng chứng từ sở hữu hàng hóa có thể chuyển nhượng qua ký hậu; AWB và Sea Waybill không có chức năng này."
        },
        {
          "id": "exm_q07_2",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Chương 7",
          "content": "Doanh nghiệp Việt Nam xuất khẩu giày da sang Đức (Liên minh châu Âu) muốn đối tác được hưởng thuế suất nhập khẩu ưu đãi theo Hiệp định EVFTA cần sử dụng cơ chế chứng nhận xuất xứ nào?",
          "options": [
            {
              "id": "a",
              "text": "C/O Form EUR.1 (hoặc cơ chế Tự chứng nhận xuất xứ theo quy định EVFTA)"
            },
            {
              "id": "b",
              "text": "C/O Form D (ATIGA)"
            },
            {
              "id": "c",
              "text": "C/O Form E (ACFTA)"
            },
            {
              "id": "d",
              "text": "C/O Form AK (AKFTA)"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Hiệp định EVFTA giữa Việt Nam và Liên minh châu Âu sử dụng C/O mẫu EUR.1 (cho lô hàng từ Việt Nam xuất sang EU) hoặc tự chứng nhận xuất xứ đối với lô hàng nhỏ dưới 6.000 EUR."
        },
        {
          "id": "exm_q07_3",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Chương 7",
          "content": "Theo Điều 18 UCP 600, nhận định nào sau đây là ĐÚNG về Hóa đơn thương mại (Commercial Invoice) xuất trình theo L/C?",
          "options": [
            {
              "id": "a",
              "text": "Phải do chính Người thụ hưởng (Beneficiary) phát hành, thể hiện đúng đồng tiền L/C và mô tả hàng hóa tương ứng chính xác với L/C"
            },
            {
              "id": "b",
              "text": "Có thể do hãng tàu phát hành thay cho người xuất khẩu"
            },
            {
              "id": "c",
              "text": "Không cần khớp đồng tiền với L/C miễn là quy đổi theo tỷ giá thị trường"
            },
            {
              "id": "d",
              "text": "Bắt buộc phải có chữ ký xác nhận của người mua tại nước nhập khẩu"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Điều 18 UCP 600 yêu cầu Commercial Invoice do Beneficiary lập, đứng tên Applicant, cùng loại tiền tệ với L/C và mô tả hàng hóa phải tương ứng (correspond) với L/C."
        },
        {
          "id": "exm_q07_4",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Chương 7",
          "content": "Vì sao Vận đơn hàng không (Air Waybill — AWB) không được thiết kế là chứng từ sở hữu hàng hóa có thể chuyển nhượng như B/L đường biển?",
          "options": [
            {
              "id": "a",
              "text": "Vì vận chuyển hàng không rất nhanh (vài giờ đến 1–2 ngày), hàng thường tới sân bay đích trước khi chứng từ gốc kịp chuyển phát qua đường bưu điện"
            },
            {
              "id": "b",
              "text": "Vì giá trị hàng hóa vận chuyển bằng đường hàng không luôn rất nhỏ"
            },
            {
              "id": "c",
              "text": "Vì các hãng hàng không không chịu trách nhiệm bồi thường nếu làm mất hàng"
            },
            {
              "id": "d",
              "text": "Vì luật hải quan cấm vận chuyển hàng thương mại bằng đường hàng không"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Tốc độ vận tải hàng không cực nhanh khiến việc chờ chuyển phát bộ chứng từ gốc để đổi lấy hàng trở nên phi thực tế; do đó AWB giao hàng đích danh trực tiếp cho Consignee."
        },
        {
          "id": "exm_q07_5",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Chương 7",
          "content": "Một doanh nghiệp xuất khẩu nông sản bán hàng đi Trung Quốc thanh toán T/T: 30% đặt cọc, 70% sau khi gửi bản scan B/L. Do tàu chạy chỉ mất 4 ngày, người mua giục làm ngay Surrendered B/L (Telex Release) trước khi chuyển 70% tiền còn lại. Nhân viên chứng từ nên xử lý thế nào?",
          "options": [
            {
              "id": "a",
              "text": "Kiên quyết chỉ thực hiện Telex Release sau khi 70% tiền hàng còn lại đã thực sự ghi có trên tài khoản ngân hàng của doanh nghiệp"
            },
            {
              "id": "b",
              "text": "Làm ngay Telex Release để giữ mối quan hệ tốt và tin vào lời hứa chuyển tiền ngày hôm sau"
            },
            {
              "id": "c",
              "text": "Gửi thẳng cả 3 bản gốc B/L qua chuyển phát nhanh cho người mua trước khi nhận tiền"
            },
            {
              "id": "d",
              "text": "Chuyển đổi vận đơn sang Sea Waybill để người mua tự ra cảng lấy hàng nhanh hơn"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Làm Surrendered B/L trước khi nhận đủ tiền sẽ khiến người bán mất hoàn toàn quyền kiểm soát hàng hóa, đối mặt nguy cơ bị ép giá hoặc quỵt nợ."
        },
        {
          "id": "exm_q07_6",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Chương 7",
          "content": "Do nhà máy giao hàng trễ 3 ngày so với Latest Shipment Date trên L/C, một nhân viên đề xuất nhờ Forwarder phát hành Vận đơn lùi ngày (Antedated B/L) để kịp nộp ngân hàng đòi tiền. Dưới góc độ pháp lý và đạo đức nghề nghiệp (CLO5), phương án đúng là gì?",
          "options": [
            {
              "id": "a",
              "text": "Từ chối tuyệt đối hành vi lùi ngày B/L vì đó là gian lận thương mại nghiêm trọng; thay vào đó thông báo minh bạch với người mua để xin tu chỉnh gia hạn L/C"
            },
            {
              "id": "b",
              "text": "Đồng ý lùi ngày B/L miễn là người bán trả thêm phí dịch vụ cho Forwarder"
            },
            {
              "id": "c",
              "text": "Tự chỉnh sửa ngày giao hàng bằng phần mềm trên bản scan B/L để nộp ngân hàng"
            },
            {
              "id": "d",
              "text": "Giữ nguyên ngày thực tế trên B/L nhưng sửa ngày trên Commercial Invoice cho khớp L/C"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Ký phát vận đơn lùi ngày (Antedated B/L) là hành vi gian lận thương mại bị nghiêm cấm, có thể dẫn đến hủy hiệu lực bảo hiểm và truy cứu trách nhiệm pháp lý quốc tế. Phải xin tu chỉnh L/C minh bạch."
        }
      ],
      "passPercent": 50
    },
    "estimatedMinutes": 10,
    "sortOrder": 4,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i07_midterm",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m07",
    "itemType": "ASSIGNMENT",
    "title": "Bài tập Giữa kỳ (20% — RUB018b): Thuyết trình Nhóm Phân tích Thương vụ XNK Thực tế",
    "summary": "Đánh giá Giữa kỳ theo Rubric RUB018b (5 tiêu chí: 15% – 35% – 15% – 25% – 10%) áp dụng Incoterms 2020, L/C UCP 600 và kiểm soát rủi ro bộ chứng từ.",
    "contentText": "### Đề bài Thuyết trình Nhóm Giữa kỳ (Trọng số 20% • Rubric RUB018b)\n\n- **Chuẩn đầu ra đánh giá:** CLO1, CLO2, CLO3, CLO4, CLO5.\n- **Mức dùng AI: AI-1** (Được dùng AI hỗ trợ tra cứu thuật ngữ tiếng Anh chuyên ngành, cấu trúc slide và kiểm tra lỗi chính tả; sinh viên tự tính toán giá CIF/CIP, tự phân tích rủi ro chứng từ và ghi rõ mục *Khai báo sử dụng AI* ở slide cuối).\n\n#### Yêu cầu nhiệm vụ (Nhóm 4–6 sinh viên):\nChọn **01 mặt hàng xuất khẩu hoặc nhập khẩu thực tế của Việt Nam** (ví dụ: cà phê đi Đức, gạo đi Philippines, linh kiện điện tử từ Hàn Quốc, máy móc từ Trung Quốc) và xây dựng bài thuyết trình **12–15 slide** giải quyết trọn vẹn 4 nội dung:\n1. **Phân tích lựa chọn Incoterms 2020 & Quy đổi giá:** So sánh ít nhất 2 phương án (ví dụ FOB vs CIF hoặc FCA vs CIP) kèm bảng tính quy đổi giá chi tiết bằng công thức chuẩn.\n2. **Thiết kế phương thức thanh toán tối ưu:** Đề xuất cơ chế thanh toán (T/T kết hợp, D/P hoặc L/C theo UCP 600), dự toán phí ngân hàng và chỉ ra ít nhất 3 điều khoản cần kiểm soát chặt (tránh Soft Clauses).\n3. **Danh mục & Kiểm soát chéo Bộ chứng từ:** Liệt kê đầy đủ bộ chứng từ bắt buộc (kèm mẫu C/O ưu đãi FTA tương ứng) và mô phỏng 2 lỗi bất hợp lệ thường gặp cùng giải pháp phòng ngừa.\n4. **Đạo đức & Tuân thủ pháp lý (CLO5):** Nêu rõ 2 rủi ro gian lận thương mại cần tuyệt đối tránh (khai sai trị giá, lùi ngày B/L, gian lận C/O) trong thương vụ đã chọn.\n\n#### Sản phẩm nộp:\n- 01 file Slide thuyết trình (PDF/PPTX) kèm bảng phân công nhiệm vụ thành viên và mục Khai báo sử dụng AI.",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {
      "maxPoints": 10,
      "rubric": [
        {
          "criterion": "Hình thức & Bố cục trình bày (RUB018b — Tiêu chí 1)",
          "weightPercent": 15,
          "maxPoints": 1.5,
          "description": "Slide sạch đẹp, bố cục khoa học, biểu đồ/bảng tính giá Incoterms trực quan, không lỗi chính tả và trích dẫn nguồn chuẩn."
        },
        {
          "criterion": "Nội dung học thuật & Tính chính xác nghiệp vụ XNK (RUB018b — Tiêu chí 2)",
          "weightPercent": 35,
          "maxPoints": 3.5,
          "description": "Vận dụng chính xác Incoterms 2020, công thức quy đổi giá, UCP 600, bộ chứng từ, mẫu C/O FTA và chuẩn mực đạo đức CLO5."
        },
        {
          "criterion": "Kỹ năng thuyết trình & Ngôn ngữ chuyên ngành (RUB018b — Tiêu chí 3)",
          "weightPercent": 15,
          "maxPoints": 1.5,
          "description": "Trình bày tự tin, mạch lạc, sử dụng chuẩn xác thuật ngữ tiếng Anh thương mại quốc tế, tương tác tốt với người nghe."
        },
        {
          "criterion": "Phản biện & Trả lời câu hỏi tình huống (RUB018b — Tiêu chí 4)",
          "weightPercent": 25,
          "maxPoints": 2.5,
          "description": "Giải đáp thuyết phục các câu hỏi phản biện từ giảng viên và nhóm bạn về xử lý bất hợp lệ L/C, tổn thất hàng hóa và rủi ro hợp đồng."
        },
        {
          "criterion": "Phối hợp nhóm, Quản trị thời gian & Khai báo AI-1 (RUB018b — Tiêu chí 5)",
          "weightPercent": 10,
          "maxPoints": 1,
          "description": "Phân công đóng góp công bằng (CLO3), đảm bảo đúng thời lượng 10–12 phút và minh bạch phần Khai báo sử dụng AI."
        }
      ],
      "submissionHint": "Nộp link Google Drive / PDF / PPTX (chế độ công khai xem) kèm mục Khai báo sử dụng AI-1."
    },
    "estimatedMinutes": 60,
    "sortOrder": 5,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i08_a1",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m08",
    "itemType": "ARTICLE",
    "title": "Bài 8.1: Thủ tục Hải quan, Phân loại Mã HS 8 Số & Công thức Tính Thuế XNK – TTĐB – GTGT",
    "summary": "Khung pháp lý Luật Hải quan, 6 quy tắc phân loại mã HS, phương pháp xác định trị giá tính thuế và hệ thống công thức KaTeX tính đầy đủ các sắc thuế hàng nhập khẩu.",
    "contentText": "# Bài 8.1: Thủ tục Hải quan, Phân loại Mã HS 8 Số & Công thức Tính Thuế XNK – TTĐB – GTGT\n\n## 1. Khung pháp lý và 6 Quy tắc Tổng quát phân loại Mã HS\n\n**Thủ tục hải quan** là các công việc mà người khai hải quan và công chức hải quan phải thực hiện theo quy định của **Luật Hải quan 2014** và **Thông tư 38/2015/TT-BTC (sửa đổi bởi Thông tư 39/2018/TT-BTC)** đối với hàng hóa, phương tiện vận tải qua biên giới.\n\nNền tảng quan trọng nhất của khai báo hải quan là **Phân loại hàng hóa theo Mã HS (Harmonized System Code)**. Tại Việt Nam, biểu thuế XNK sử dụng **mã HS 8 chữ số** (6 số đầu thống nhất toàn cầu theo Tổ chức Hải quan Thế giới WCO; 2 số cuối chi tiết hóa theo danh mục AHTN của ASEAN). Việc áp đúng mã HS quyết định trực tiếp đến **thuế suất nhập khẩu** và **chính sách quản lý chuyên ngành** (giấy phép, kiểm dịch, kiểm tra chất lượng). Doanh nghiệp áp mã theo **6 Quy tắc Tổng quát (GRI 1–6)**, trong đó quan trọng nhất là:\n- **Quy tắc 1:** Căn cứ vào lời văn của nhóm hàng (4 số) và Chú giải phần/chương.\n- **Quy tắc 2:** Hàng chưa lắp ráp/chưa hoàn chỉnh nhưng có đặc trưng cơ bản của hàng hoàn chỉnh vẫn áp mã như hàng hoàn chỉnh; hỗn hợp vật liệu mở rộng theo nhóm vật liệu.\n- **Quy tắc 3:** Khi hàng có thể xếp vào nhiều nhóm, ưu tiên nhóm mô tả cụ thể nhất (3a) → thành phần mang lại đặc tính cơ bản (3b) → nhóm có thứ tự sau cùng (3c).\n\n## 2. Trị giá tính thuế và Hệ thống công thức tính thuế hàng nhập khẩu (KaTeX)\n\nTheo nguyên tắc WTO (Hiệp định trị giá GATT/WTO), trị giá tính thuế đối với **hàng xuất khẩu** là giá bán tại cửa khẩu xuất (**FOB / DAF**), còn đối với **hàng nhập khẩu** là giá thực tế phải trả tính đến **cửa khẩu nhập đầu tiên (tương đương giá CIF)**.\n\nGọi $V_{CIF}$ là trị giá tính thuế quy đổi ra VNĐ ($V_{CIF} = \text{Giá CIF ngoại tệ} \times \text{Tỷ giá tính thuế hải quan}$), $t_{NK}$ là thuế suất thuế nhập khẩu (MFN hoặc ưu đãi đặc biệt FTA nếu có C/O hợp lệ), $t_{TTDB}$ là thuế suất thuế Tiêu thụ đặc biệt (nếu có), và $t_{GTGT}$ là thuế suất thuế Giá trị gia tăng (thường $8%$ hoặc $10%$):\n\n1. **Thuế Nhập khẩu (Import Duty):**\n$$T_{NK} = V_{CIF} \times t_{NK}$$\n\n2. **Thuế Tiêu thụ đặc biệt (Special Consumption Tax — áp dụng cho mặt hàng chịu thuế TTĐB như ô tô, rượu bia, thuốc lá):**\n$$T_{TTDB} = (V_{CIF} + T_{NK}) \times t_{TTDB}$$\n\n3. **Thuế Giá trị gia tăng hàng nhập khẩu (Import VAT — tính chồng trên giá trị đã gồm thuế NK và TTĐB):**\n$$T_{GTGT} = (V_{CIF} + T_{NK} + T_{TTDB}) \times t_{GTGT}$$\n\n4. **Tổng số thuế phải nộp cho cơ quan Hải quan:**\n$$T_{total} = T_{NK} + T_{TTDB} + T_{GTGT}$$\n\n> [!EXAMPLE]\n> **Ví dụ tính toán có lời giải 8.1 — Tính thuế nhập khẩu & GTGT và so sánh hiệu quả của C/O Form E**\n> Doanh nghiệp nhập khẩu 1 lô linh kiện thiết bị văn phòng từ Trung Quốc có trị giá **FOB Thâm Quyến** là $50.000\text{ USD}$, cước biển $F = 1.500\text{ USD}$, phí bảo hiểm quốc tế $I = 250\text{ USD}$. Tỷ giá tính thuế hải quan là $25.000\text{ VNĐ/USD}$. Mặt hàng không chịu thuế TTĐB, thuế suất GTGT $t_{GTGT} = 10%$, thuế suất nhập khẩu MFN là $t_{NK} = 15%$, nhưng nếu có **C/O Form E** hợp lệ thì thuế suất ưu đãi ACFTA là $0%$.\n>\n> **Lời giải:**\n> - Trị giá tính thuế $V_{CIF} = (50.000 + 1.500 + 250) \times 25.000 = 51.750 \times 25.000 = mathbf{1.293.750.000\text{ VNĐ}}$.\n> - **Trường hợp 1 (Không có C/O Form E — áp thuế MFN 15%):**\n>   - Thuế NK: $T_{NK} = 1.293.750.000 \times 15% = 194.062.500\text{ VNĐ}$.\n>   - Thuế GTGT: $T_{GTGT} = (1.293.750.000 + 194.062.500) \times 10% = 148.781.250\text{ VNĐ}$.\n>   - Tổng thuế phải nộp: $T_{total}^{(1)} = mathbf{342.843.750\text{ VNĐ}}$.\n> - **Trường hợp 2 (Có C/O Form E hợp lệ — áp thuế 0%):**\n>   - Thuế NK: $T_{NK} = 0\text{ VNĐ}$.\n>   - Thuế GTGT: $T_{GTGT} = 1.293.750.000 \times 10% = 129.375.000\text{ VNĐ}$.\n>   - **Tổng tiền thuế tiết kiệm được ngay lập tức:** $342.843.750 - 129.375.000 = mathbf{213.468.750\text{ VNĐ}}$!\n\n> [!TIP]\n> **Mẹo kiểm tra trước mã HS cho hàng mới:** Nếu doanh nghiệp nhập khẩu một mặt hàng kỹ thuật mới có mô tả phức tạp, hãy nộp hồ sơ đề nghị **Xác định trước mã số (Advance Ruling)** tại Tổng cục Hải quan ít nhất 60 ngày trước khi nhập khẩu để tránh rủi ro bị bác mã HS và truy thu thuế tại cảng.\n> Nguồn: Tham khảo nguyên tắc định giá hải quan GATT/WTO tại [WTO](https://www.wto.org/) và chuẩn mực liêm chính tại [OpenStax Business Ethics](https://openstax.org/details/books/business-ethics).",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {},
    "estimatedMinutes": 25,
    "sortOrder": 0,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i08_a2",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m08",
    "itemType": "ARTICLE",
    "title": "Bài 8.2: Thực hành Khai báo Hải quan Điện tử trên VNACCS/VCIS & Phần mềm ECUS5",
    "summary": "Cơ chế phân luồng Xanh – Vàng – Đỏ trên hệ thống VNACCS/VCIS, quy trình 6 bước truyền tờ khai điện tử bằng chữ ký số trên phần mềm ECUS5 và kiểm tra sau thông quan.",
    "contentText": "# Bài 8.2: Thực hành Khai báo Hải quan Điện tử trên VNACCS/VCIS & Phần mềm ECUS5\n\n## 1. Hệ thống VNACCS/VCIS và Cơ chế Phân luồng Rủi ro (Xanh – Vàng – Đỏ)\n\nTại Việt Nam, 100% thủ tục hải quan thương mại được thực hiện qua **Hệ thống Thông quan Tự động VNACCS/VCIS** (do Chính phủ Nhật Bản tài trợ chuyển giao công nghệ). Doanh nghiệp sử dụng phần mềm đầu cuối phổ biến nhất là **ECUS5-VNACCS** kết hợp với **Chữ ký số (USB Token)** đã đăng ký trên Cổng thông tin Tổng cục Hải quan.\n\nNgay sau khi doanh nghiệp truyền tờ khai chính thức, hệ thống quản lý rủi ro của VNACCS sẽ tự động trả về **Số tờ khai (12 chữ số)** và kết quả **Phân luồng** trong vòng vài giây:\n\n| Mã luồng | Ý nghĩa & Mức độ kiểm tra | Quy trình xử lý của doanh nghiệp |\n| :--- | :--- | :--- |\n| **Luồng 1 (Xanh — Green)** | Miễn kiểm tra chi tiết hồ sơ giấy và miễn kiểm tra thực tế hàng hóa | Nộp thuế (nếu có), hệ thống tự động thông quan → In mã vạch tờ khai để qua khu vực giám sát cảng lấy/hạ hàng |\n| **Luồng 2 (Vàng — Yellow)** | Miễn kiểm tra thực tế hàng, **kiểm tra chi tiết bộ hồ sơ chứng từ** | Đính kèm bộ chứng từ scan ký số lên hệ thống **V5 (HYS)** (Invoice, P/L, B/L, C/O, giấy phép chuyên ngành) để công chức hải quan kiểm tra duyệt thông quan |\n| **Luồng 3 (Đỏ — Red)** | **Kiểm tra cả hồ sơ chứng từ VÀ kiểm tra thực tế hàng hóa (Kiểm hóa)** | Nhân viên hiện trường (Ops) đăng ký cắt chì kiểm hóa trực tiếp tại bãi cảng (kiểm tra 5%, 10% hoặc 100% lô hàng, hoặc soi chiếu container qua máy soi) |\n\n## 2. Quy trình 6 bước thực hành khai báo tờ khai điện tử trên ECUS5-VNACCS\n\nTheo nội dung thực hành Tuần 14–15 của học phần **080312**, sinh viên cần nắm chắc quy trình 6 bước thao tác trên phần mềm **ECUS5**:\n\n1. **Bước 1 — Thiết lập hệ thống & Chọn đúng Mã loại hình:**\n   - Xuất khẩu kinh doanh: **B11**; Xuất sản xuất xuất khẩu: **E62**; Xuất gia công: **E52**.\n   - Nhập khẩu kinh doanh tiêu dùng: **A11**; Nhập kinh doanh sản xuất: **A12**; Nhập nguyên liệu SXXK: **E31**; Nhập nguyên liệu gia công: **E21**.\n2. **Bước 2 — Nhập liệu Tab \"Thông tin chung\" (IDA cho nhập khẩu / EDA cho xuất khẩu):** Điền chính xác Mã Chi cục Hải quan, Tên/Mã số thuế doanh nghiệp, Tên đối tác nước ngoài, Số vận đơn (Lưu ý: với hàng biển, điền định dạng *Ngày B/L + Số B/L* theo quy định), Số lượng kiện, Trọng lượng cả bì, Mã địa điểm lưu kho chờ thông quan, Ngày tàu đến/đi.\n3. **Bước 3 — Nhập liệu Tab \"Thông tin chung 2\" (Hóa đơn & Trị giá):** Chọn điều kiện Incoterms (ví dụ FOB hoặc CIF), đồng tiền hóa đơn, phí vận tải (*Freight*) và phí bảo hiểm (*Insurance*) nếu điều kiện là FOB/EXW để phần mềm tự động phân bổ vào **Trị giá tính thuế CIF**.\n4. **Bước 4 — Nhập liệu Tab \"Danh sách hàng\" (HS Code & Thuế suất):** Khai chi tiết từng dòng hàng: Mô tả hàng hóa rõ ràng (tên hàng, quy cách, model, xuất xứ, mới 100%), Mã HS 8 số, Số lượng, Đơn vị tính, Đơn giá hóa đơn, Mã biểu thuế (ví dụ: **B01** cho MFN, **B02** cho ACFTA Form E, **B04** cho ATIGA Form D, **B25** cho EVFTA).\n5. **Bước 5 — Khai báo trước (IDA/EDA) → Kiểm tra bản nháp → Khai chính thức (IDC/EDC):** Truyền nháp (*IDA/EDA*) để hệ thống trả về bảng tính thuế dự kiến. Kiểm tra kỹ từng con số thuế, số kiện, mã HS rồi mới bấm **Khai chính thức (IDC/EDC)** để nhận kết quả phân luồng.\n6. **Bước 6 — Đính kèm chứng từ V5, Nộp thuế điện tử 24/7 & In mã vạch thông quan:** Nộp thuế qua ngân hàng phối hợp thu 24/7; khi tờ khai chuyển trạng thái **Thông quan**, in Danh sách container/mã vạch qua khu vực giám sát hải quan.\n\n> [!EXAMPLE]\n> **Tình huống thực tế 8.2 — Sửa sai kịp thời nhờ bước Khai nháp (IDA) trước khi truyền chính thức (IDC)**\n> Khi khai tờ khai nhập khẩu lô hàng 10.000 USD theo điều kiện **FOB Busan** trên ECUS5, thực tập sinh quên nhập mục **Cước biển ($F = 800\text{ USD}$)** tại Tab *Thông tin chung 2*. Nhờ quy trình kiểm soát chéo bắt buộc rà soát bản nháp **IDA** trước khi bấm truyền chính thức **IDC**, trưởng nhóm chứng từ phát hiện trị giá tính thuế bị thiếu 800 USD và bổ sung kịp thời — tránh được việc phải làm thủ tục **khai bổ sung sau thông quan (AMA)** và tránh bị xử phạt vi phạm hành chính về khai sai dẫn đến thiếu số tiền thuế phải nộp.\n\n> [!WARNING]\n> **Cảnh báo về Kiểm tra sau thông quan (Post-Clearance Audit — PCA):** Việc tờ khai được phân **Luồng Xanh** không đồng nghĩa với việc hồ sơ đã an toàn vĩnh viễn! Trong vòng **5 năm** kể từ ngày đăng ký tờ khai, Cục Kiểm tra sau thông quan có quyền kiểm tra lại toàn bộ sổ sách kế toán, chứng từ thanh toán ngân hàng, định mức gia công/SXXK và tính hợp lệ của C/O. Mọi sự trung thực và lưu trữ khoa học ngay từ đầu là lá chắn tốt nhất cho doanh nghiệp (CLO5).",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {},
    "estimatedMinutes": 25,
    "sortOrder": 1,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i08_video",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m08",
    "itemType": "VIDEO",
    "title": "Video Chương 8: How to Find HS Codes and Calculate Import Duty — Tra cứu Mã HS & Tính Thuế",
    "summary": "Video thực hành hướng dẫn cách tra cứu mã HS chính xác, hiểu cơ cấu biểu thuế nhập khẩu và tránh sai sót khi thông quan hải quan.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "https://www.youtube.com/watch?v=abVijlaJNf4",
    "config": {},
    "estimatedMinutes": 11,
    "sortOrder": 2,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i08_flashcards",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m08",
    "itemType": "FLASHCARDS",
    "title": "Flashcards Chương 8: Thủ tục Hải quan & ECUS5/VNACCS (6 thẻ)",
    "summary": "Ôn tập mã HS 8 số, công thức thuế nhập khẩu/GTGT, mã loại hình A11/B11/E21/E31 và phân luồng Xanh–Vàng–Đỏ.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {
      "flashcards": [
        {
          "id": "exm_i08_flashcards_fc1",
          "front": "Mã HS tại Việt Nam gồm bao nhiêu chữ số và cấu trúc thế nào?",
          "back": "Gồm 8 chữ số: 6 chữ số đầu thống nhất toàn cầu theo Tổ chức Hải quan Thế giới (WCO), 2 chữ số cuối chi tiết hóa theo danh mục thuế quan hài hòa ASEAN (AHTN).",
          "hint": "6 số WCO + 2 số AHTN."
        },
        {
          "id": "exm_i08_flashcards_fc2",
          "front": "Trị giá tính thuế đối với hàng nhập khẩu và hàng xuất khẩu tại Việt Nam được xác định theo điều kiện nào?",
          "back": "Hàng nhập khẩu tính theo giá tại cửa khẩu nhập đầu tiên (tương đương CIF); hàng xuất khẩu tính theo giá tại cửa khẩu xuất (tương đương FOB/DAF).",
          "hint": "Nhập = CIF; Xuất = FOB."
        },
        {
          "id": "exm_i08_flashcards_fc3",
          "front": "Công thức tính Thuế GTGT hàng nhập khẩu (có cả thuế NK và thuế TTĐB)?",
          "back": "T_GTGT = (V_CIF + T_NK + T_TTĐB) × t_GTGT. Lưu ý thuế GTGT tính chồng lên tổng trị giá CIF cộng thuế nhập khẩu và thuế TTĐB.",
          "hint": "Thuế tính chồng lên thuế."
        },
        {
          "id": "exm_i08_flashcards_fc4",
          "front": "Ý nghĩa 3 luồng kiểm tra (Xanh – Vàng – Đỏ) trên hệ thống VNACCS/VCIS?",
          "back": "Luồng Xanh (1): miễn kiểm hồ sơ & miễn kiểm hàng. Luồng Vàng (2): kiểm tra chi tiết hồ sơ chứng từ V5. Luồng Đỏ (3): kiểm tra cả hồ sơ và kiểm tra thực tế hàng hóa (kiểm hóa).",
          "hint": "Phân loại mức độ rủi ro tự động của hệ thống hải quan."
        },
        {
          "id": "exm_i08_flashcards_fc5",
          "front": "Các mã loại hình hải quan phổ biến nhất trên ECUS5 cho kinh doanh, SXXK và gia công là gì?",
          "back": "Kinh doanh: A11/A12 (Nhập) – B11 (Xuất). Sản xuất xuất khẩu (SXXK): E31 (Nhập) – E62 (Xuất). Gia công: E21 (Nhập) – E52 (Xuất).",
          "hint": "Nhóm A/B là kinh doanh; nhóm E là gia công & SXXK."
        },
        {
          "id": "exm_i08_flashcards_fc6",
          "front": "Sự khác biệt giữa nghiệp vụ IDA và IDC khi khai báo nhập khẩu trên ECUS5?",
          "back": "IDA là khai báo thông tin tờ khai nhập khẩu bước nháp (chưa phân luồng, dùng để kiểm tra số liệu và thuế dự kiến); IDC là truyền chính thức tờ khai nhập khẩu để hệ thống cấp số và phân luồng.",
          "hint": "Luôn kiểm tra kỹ bản nháp IDA trước khi bấm IDC."
        }
      ]
    },
    "estimatedMinutes": 10,
    "sortOrder": 3,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i08_quiz",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m08",
    "itemType": "PRACTICE_QUIZ",
    "title": "Quiz Chương 8: Thủ tục Hải quan & ECUS5/VNACCS (6 câu • 10 phút)",
    "summary": "Kiểm tra phân loại mã HS, công thức tính thuế XNK/TTĐB/GTGT, mã loại hình và quy trình khai báo trên ECUS5.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {
      "timeLimitMinutes": 10,
      "shuffleQuestions": true,
      "questions": [
        {
          "id": "exm_q08_1",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Chương 8",
          "content": "Trên hệ thống thông quan điện tử VNACCS/VCIS tại Việt Nam, tờ khai được phân vào Luồng 2 (Luồng Vàng) có nghĩa là doanh nghiệp phải thực hiện thủ tục nào?",
          "options": [
            {
              "id": "a",
              "text": "Xuất trình/đính kèm bộ hồ sơ chứng từ điện tử (V5) để cơ quan hải quan kiểm tra chi tiết hồ sơ, nhưng được miễn kiểm tra thực tế hàng hóa"
            },
            {
              "id": "b",
              "text": "Được miễn kiểm tra cả hồ sơ và hàng hóa, tự động thông quan ngay lập tức"
            },
            {
              "id": "c",
              "text": "Bắt buộc phải mở container kiểm tra thực tế 100% hàng hóa tại bãi cảng"
            },
            {
              "id": "d",
              "text": "Tờ khai bị hủy bỏ và phải tái xuất hàng hóa ra khỏi lãnh thổ Việt Nam"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Luồng Vàng (Mã 2) yêu cầu công chức hải quan kiểm tra chi tiết bộ hồ sơ chứng từ mà không cần kiểm tra thực tế hàng hóa (trừ khi phát hiện dấu hiệu nghi vấn chuyển luồng Đỏ)."
        },
        {
          "id": "exm_q08_2",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Chương 8",
          "content": "Khi khai báo nhập khẩu nguyên liệu để sản xuất hàng xuất khẩu (loại hình SXXK) trên phần mềm ECUS5-VNACCS, nhân viên hải quan phải chọn mã loại hình nào?",
          "options": [
            {
              "id": "a",
              "text": "E31"
            },
            {
              "id": "b",
              "text": "A11"
            },
            {
              "id": "c",
              "text": "B11"
            },
            {
              "id": "d",
              "text": "E52"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "E31 là mã loại hình nhập nguyên liệu sản xuất xuất khẩu (SXXK); A11 là nhập kinh doanh tiêu dùng, B11 là xuất kinh doanh và E52 là xuất sản phẩm gia công."
        },
        {
          "id": "exm_q08_3",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Chương 8",
          "content": "Tại sao khi nhập khẩu hàng hóa theo điều kiện FOB cảng xếp, nhân viên khai báo hải quan trên ECUS5 bắt buộc phải nhập bổ sung khoản phí Cước vận tải quốc tế (Freight) và Bảo hiểm (Insurance — nếu có) vào Tab Thông tin chung 2?",
          "options": [
            {
              "id": "a",
              "text": "Vì trị giá tính thuế hàng nhập khẩu theo quy định được xác định tại cửa khẩu nhập đầu tiên (tương đương giá CIF) chứ không phải giá FOB"
            },
            {
              "id": "b",
              "text": "Để tăng chi phí dịch vụ của phần mềm ECUS5"
            },
            {
              "id": "c",
              "text": "Vì hệ thống VNACCS chỉ cho phép nhập khẩu theo điều kiện DDP"
            },
            {
              "id": "d",
              "text": "Để giảm mức thuế giá trị gia tăng xuống còn 0%"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Pháp luật hải quan quy định trị giá tính thuế nhập khẩu là giá tính đến cửa khẩu nhập đầu tiên (CIF), nên khi hóa đơn ghi FOB phải cộng thêm cước vận tải quốc tế và bảo hiểm."
        },
        {
          "id": "exm_q08_4",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Chương 8",
          "content": "Theo 6 Quy tắc Tổng quát (GRI) phân loại mã HS, khi một sản phẩm có thể thoạt nhìn xếp vào 2 nhóm mã HS khác nhau, Quy tắc 3(a) yêu cầu ưu tiên phân loại theo tiêu chí nào trước tiên?",
          "options": [
            {
              "id": "a",
              "text": "Nhóm có mô tả cụ thể, chi tiết nhất sẽ được ưu tiên hơn nhóm có mô tả khái quát"
            },
            {
              "id": "b",
              "text": "Nhóm có mức thuế suất nhập khẩu thấp nhất"
            },
            {
              "id": "c",
              "text": "Nhóm có số thứ tự đứng đầu tiên trong Biểu thuế"
            },
            {
              "id": "d",
              "text": "Nhóm do nhà cung cấp nước ngoài tự đề xuất trên hóa đơn"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Quy tắc 3(a) quy định nhóm có mô tả cụ thể nhất (most specific description) được ưu tiên áp dụng trước các nhóm có mô tả chung chung."
        },
        {
          "id": "exm_q08_5",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Chương 8",
          "content": "Một lô hàng nhập khẩu có trị giá tính thuế CIF quy đổi là 1.000.000.000 VNĐ, chịu thuế nhập khẩu 20%, không chịu thuế TTĐB và chịu thuế GTGT 10%. Tổng số thuế (NK + GTGT) doanh nghiệp phải nộp cho cơ quan hải quan là bao nhiêu?",
          "options": [
            {
              "id": "a",
              "text": "320.000.000 VNĐ"
            },
            {
              "id": "b",
              "text": "300.000.000 VNĐ"
            },
            {
              "id": "c",
              "text": "220.000.000 VNĐ"
            },
            {
              "id": "d",
              "text": "200.000.000 VNĐ"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Thuế NK = 1.000.000.000 × 20% = 200.000.000 VNĐ. Thuế GTGT = (1.000.000.000 + 200.000.000) × 10% = 120.000.000 VNĐ. Tổng thuế = 200 + 120 = 320.000.000 VNĐ."
        },
        {
          "id": "exm_q08_6",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Chương 8",
          "content": "Một lô hàng ô tô nhập khẩu có trị giá CIF là 500 triệu VNĐ, chịu thuế suất nhập khẩu 50%, thuế TTĐB 40% và thuế GTGT 10%. Số tiền thuế Tiêu thụ đặc biệt (TTĐB) của lô hàng này bằng bao nhiêu?",
          "options": [
            {
              "id": "a",
              "text": "300 triệu VNĐ"
            },
            {
              "id": "b",
              "text": "200 triệu VNĐ"
            },
            {
              "id": "c",
              "text": "250 triệu VNĐ"
            },
            {
              "id": "d",
              "text": "420 triệu VNĐ"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Thuế NK = 500 × 50% = 250 triệu VNĐ. Thuế TTĐB = (V_CIF + T_NK) × 40% = (500 + 250) × 40% = 750 × 40% = 300 triệu VNĐ."
        }
      ],
      "passPercent": 50
    },
    "estimatedMinutes": 10,
    "sortOrder": 4,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i08_final_project",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m08",
    "itemType": "ASSIGNMENT",
    "title": "Bài tập Thực hành Cuối kỳ: Hồ sơ Nghiệp vụ XNK Trọn bộ & Tờ khai Hải quan ECUS5/VNACCS",
    "summary": "Tổng hợp chuỗi thực hành 6 tuần (Tuần 10–15): Hợp đồng ngoại thương song ngữ, Bộ chứng từ XNK hoàn chỉnh, Bảng tính thuế và Tờ khai hải quan điện tử mô phỏng.",
    "contentText": "### Đề bài Hồ sơ Thực hành Tổng hợp XNK & Khai báo Hải quan Điện tử (Tuần 10–15)\n\n- **Chuẩn đầu ra đánh giá:** CLO2, CLO3, CLO4, CLO5.\n- **Mức dùng AI: AI-1** (Được dùng AI hỗ trợ rà soát ngữ pháp tiếng Anh hợp đồng và tra cứu văn bản pháp lý; sinh viên tự lập toàn bộ số liệu đồng nhất trên bộ chứng từ, tự tính thuế và ghi rõ mục *Khai báo sử dụng AI*).\n\n#### Yêu cầu bộ hồ sơ (Nộp 01 file PDF tổng hợp):\n1. **Biên bản Đàm phán & Hợp đồng Ngoại thương song ngữ (Sales Contract):** Soạn thảo hoàn chỉnh tối thiểu 10 điều khoản chính (trong đó có 6 điều khoản trọng yếu: Commodity/Quality, Quantity & Tolerance, Price & Incoterms 2020, Shipment, Payment L/C hoặc Split T/T, Force Majeure & Arbitration).\n2. **Bộ Chứng từ Xuất nhập khẩu đồng nhất 100%:** Lập đầy đủ **Commercial Invoice**, **Packing List**, bản nháp **Bill of Lading (Draft B/L)** và **Đơn đề nghị cấp C/O ưu đãi FTA** tương ứng — đảm bảo khớp tuyệt đối theo Quy tắc Tam giác khớp lệnh.\n3. **Phiếu Khai báo Hải quan Điện tử mô phỏng (ECUS5/VNACCS) & Bảng tính thuế:** Xác định đúng **Mã loại hình**, **Mã HS 8 số**, phân bổ cước/bảo hiểm sang trị giá CIF và trình bày chi tiết công thức tính Thuế NK, Thuế TTĐB (nếu có), Thuế GTGT và so sánh số thuế tiết kiệm được khi có C/O ưu đãi.\n4. **Cam kết Tuân thủ & Khai báo AI-1:** Tóm tắt danh mục kiểm tra rủi ro sau thông quan (5 năm lưu trữ hồ sơ) và minh bạch phần sử dụng công cụ AI.",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {
      "maxPoints": 10,
      "rubric": [
        {
          "criterion": "Hợp đồng ngoại thương song ngữ & 6 điều khoản trọng yếu",
          "weightPercent": 25,
          "maxPoints": 2.5,
          "description": "Cấu trúc hợp đồng chặt chẽ theo CISG 1980 & Luật Thương mại 2005, ngôn ngữ tiếng Anh chuyên ngành chuẩn xác, không mâu thuẫn điều khoản."
        },
        {
          "criterion": "Tính nhất quán & Chuẩn mực của Bộ chứng từ XNK",
          "weightPercent": 25,
          "maxPoints": 2.5,
          "description": "Commercial Invoice, Packing List, Draft B/L và mẫu C/O khớp tuyệt đối 100% về số liệu, trọng lượng, số kiện, Incoterms và mô tả hàng hóa."
        },
        {
          "criterion": "Độ chính xác Tờ khai Hải quan ECUS5/VNACCS & Tính thuế",
          "weightPercent": 30,
          "maxPoints": 3,
          "description": "Áp đúng mã loại hình, mã HS 8 số, quy đổi đúng trị giá tính thuế CIF và tính chính xác 100% các sắc thuế NK, TTĐB (nếu có), GTGT."
        },
        {
          "criterion": "Tuân thủ đạo đức nghề nghiệp (CLO5), Trình bày & Khai báo AI-1",
          "weightPercent": 20,
          "maxPoints": 2,
          "description": "Hồ sơ sạch đẹp, có checklist kiểm soát rủi ro sau thông quan 5 năm và khai báo sử dụng AI minh bạch theo mức AI-1."
        }
      ],
      "submissionHint": "Nộp link Google Drive / PDF / PPTX (chế độ công khai xem) kèm mục Khai báo sử dụng AI-1."
    },
    "estimatedMinutes": 90,
    "sortOrder": 5,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  },
  {
    "id": "exm_i08_final_quiz",
    "classId": "public_lms_exim_080312",
    "moduleId": "exm_m08",
    "itemType": "PRACTICE_QUIZ",
    "title": "Đề Ôn tập Tổng hợp Cuối kỳ: Quản trị Xuất nhập khẩu (15 câu • 20 phút • phủ 8 Chương)",
    "summary": "Bài kiểm tra tổng hợp 15 câu hỏi chuẩn 5 CLOs bao phủ trọn vẹn 8 chương từ Incoterms 2020, L/C UCP 600, Đàm phán, CISG, Gia công, Thực hiện HĐ, Chứng từ đến Hải quan điện tử.",
    "contentText": "",
    "fileUrl": "",
    "fileName": "",
    "fileSize": 0,
    "fileMime": "",
    "externalUrl": "",
    "config": {
      "timeLimitMinutes": 20,
      "shuffleQuestions": true,
      "questions": [
        {
          "id": "exm_qf_01",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Tổng hợp 8 Chương",
          "content": "[Chương 1 — CLO1] Điểm khác biệt căn bản về quyền sở hữu hàng hóa giữa loại hình Sản xuất xuất khẩu (SXXK) và Gia công quốc tế (CMT) là gì?",
          "options": [
            {
              "id": "a",
              "text": "Ở SXXK, doanh nghiệp tự mua nguyên liệu và làm chủ sở hữu thành phẩm; ở Gia công, bên đặt gia công nước ngoài sở hữu nguyên liệu và thành phẩm"
            },
            {
              "id": "b",
              "text": "Ở Gia công, doanh nghiệp được tự do bán thành phẩm ra thị trường nội địa mà không cần nộp thuế"
            },
            {
              "id": "c",
              "text": "Ở SXXK, doanh nghiệp không phải mở tờ khai hải quan khi xuất khẩu"
            },
            {
              "id": "d",
              "text": "Cả hai loại hình đều không được miễn thuế nhập khẩu nguyên liệu đầu vào"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "SXXK giúp doanh nghiệp làm chủ quyền sở hữu nguyên liệu và thành phẩm (tự định giá xuất bán), còn Gia công CMT chỉ thực hiện dịch vụ sản xuất lấy tiền công."
        },
        {
          "id": "exm_qf_02",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Tổng hợp 8 Chương",
          "content": "[Chương 1 — CLO5] Hành vi lập hai hóa đơn thương mại với hai mức giá khác nhau (hóa đơn giá thấp hơn nộp hải quan để giảm thuế nhập khẩu) vi phạm trực tiếp chuẩn mực nào?",
          "options": [
            {
              "id": "a",
              "text": "Gian lận trị giá hải quan, vi phạm nghiêm trọng pháp luật thuế và chuẩn mực đạo đức nghề nghiệp XNK"
            },
            {
              "id": "b",
              "text": "Chỉ là kỹ thuật tối ưu dòng tiền hợp pháp trong thương mại quốc tế"
            },
            {
              "id": "c",
              "text": "Quy tắc Incoterms 2020 về đóng gói hàng hóa"
            },
            {
              "id": "d",
              "text": "Quy định về kích thước tiêu chuẩn của container 40HC"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Khai hai giá là hành vi trốn thuế và gian lận thương mại bị pháp luật nghiêm cấm, vi phạm trực tiếp chuẩn đầu ra CLO5 về sự liêm chính."
        },
        {
          "id": "exm_qf_03",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Tổng hợp 8 Chương",
          "content": "[Chương 2 — CLO1] Theo Incoterms 2020, điều kiện nào dưới đây quy định người bán phải thuê vận tải chính, mua bảo hiểm mức cao nhất ICC (A) và áp dụng được cho vận tải container đa phương thức?",
          "options": [
            {
              "id": "a",
              "text": "CIP (Carriage and Insurance Paid To)"
            },
            {
              "id": "b",
              "text": "CIF (Cost, Insurance and Freight)"
            },
            {
              "id": "c",
              "text": "FOB (Free On Board)"
            },
            {
              "id": "d",
              "text": "EXW (Ex Works)"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "CIP áp dụng cho mọi phương thức vận tải (bao gồm container, hàng không) và theo Incoterms 2020 bắt buộc người bán mua bảo hiểm mức tối đa ICC (A)."
        },
        {
          "id": "exm_qf_04",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Tổng hợp 8 Chương",
          "content": "[Chương 2 — CLO4] Doanh nghiệp xuất khẩu có giá FOB cảng Cát Lái là 194.000 USD, cước biển F = 6.000 USD, tỷ lệ phí bảo hiểm R = 0,5% (bảo hiểm 110% trị giá CIF). Trị giá CIF của lô hàng xấp xỉ bằng bao nhiêu?",
          "options": [
            {
              "id": "a",
              "text": "201.106,08 USD"
            },
            {
              "id": "b",
              "text": "201.000,00 USD"
            },
            {
              "id": "c",
              "text": "198.900,00 USD"
            },
            {
              "id": "d",
              "text": "202.200,00 USD"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "CFR = 194.000 + 6.000 = 200.000 USD. Áp dụng CIF = CFR / (1 - 1,1 × R) = 200.000 / (1 - 1,1 × 0,005) = 200.000 / 0,9945 ≈ 201.106,08 USD."
        },
        {
          "id": "exm_qf_05",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Tổng hợp 8 Chương",
          "content": "[Chương 3 — CLO1] Theo UCP 600, thời hạn tối đa để Ngân hàng phát hành L/C kiểm tra tính phù hợp của bộ chứng từ xuất trình là bao lâu?",
          "options": [
            {
              "id": "a",
              "text": "5 ngày làm việc ngân hàng tiếp theo ngày xuất trình chứng từ"
            },
            {
              "id": "b",
              "text": "21 ngày dương lịch kể từ ngày giao hàng lên tàu"
            },
            {
              "id": "c",
              "text": "30 ngày kể từ ngày tàu cập cảng đích"
            },
            {
              "id": "d",
              "text": "24 giờ kể từ lúc người bán gửi email thông báo giao hàng"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Điều 14b UCP 600 quy định mỗi ngân hàng chỉ định/phát hành có tối đa 5 ngày làm việc ngân hàng tiếp theo ngày xuất trình để xác định chứng từ có phù hợp hay không."
        },
        {
          "id": "exm_qf_06",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Tổng hợp 8 Chương",
          "content": "[Chương 3 — CLO4] Vì sao phương thức Nhờ thu D/A (Documents against Acceptance) tiềm ẩn rủi ro tài chính cho người xuất khẩu cao hơn nhiều so với D/P (Documents against Payment)?",
          "options": [
            {
              "id": "a",
              "text": "Vì ở D/A, người mua nhận được bộ chứng từ gốc để lấy hàng ngay sau khi ký chấp nhận hối phiếu kỳ hạn, dẫn đến nguy cơ mất khả năng thanh toán khi đến hạn"
            },
            {
              "id": "b",
              "text": "Vì ở D/A, ngân hàng bắt buộc người bán phải trả toàn bộ thuế nhập khẩu tại nước người mua"
            },
            {
              "id": "c",
              "text": "Vì ở D/P, ngân hàng thu hộ cam kết bảo lãnh trả tiền vô điều kiện thay người mua"
            },
            {
              "id": "d",
              "text": "Vì D/A không cho phép sử dụng Vận đơn đường biển gốc"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Ở D/A, người xuất khẩu mất quyền kiểm soát hàng hóa ngay khi người mua ký chấp nhận trả chậm mà không có bảo lãnh thanh toán của ngân hàng."
        },
        {
          "id": "exm_qf_07",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Tổng hợp 8 Chương",
          "content": "[Chương 4 — CLO4] Trong đàm phán hợp đồng XNK, khi giá sàn của người xuất khẩu cao hơn giá trần của người nhập khẩu (không tồn tại ZOPA về đơn giá), chiến lược đàm phán tích hợp (Win–Win) tối ưu là gì?",
          "options": [
            {
              "id": "a",
              "text": "Đưa thêm các biến số đánh đổi có điều kiện (như tăng sản lượng cam kết, thay đổi kỳ hạn thanh toán, điều chỉnh quy cách bao bì) để hạ giá thành và tạo vùng ZOPA mới"
            },
            {
              "id": "b",
              "text": "Tiết lộ ngay toàn bộ cấu trúc giá vốn và giá sàn của doanh nghiệp cho đối tác xem"
            },
            {
              "id": "c",
              "text": "Chấp nhận ký hợp đồng bán lỗ sâu rồi sau đó giao hàng kém chất lượng để bù lỗ"
            },
            {
              "id": "d",
              "text": "Ngừng liên lạc ngay lập tức mà không tìm hiểu nhu cầu thực sự (Interests) của đối tác"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Đàm phán hợp tác mở rộng giá trị bằng cách kết hợp nhiều điều khoản (sản lượng, thanh toán, lịch giao hàng) thay vì chỉ tranh cãi đơn chiều trên đơn giá."
        },
        {
          "id": "exm_qf_08",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Tổng hợp 8 Chương",
          "content": "[Chương 5 — CLO2] Doanh nghiệp Việt Nam ký hợp đồng xuất khẩu sang Nhật Bản (hai nước đều là thành viên CISG 1980) và không có điều khoản loại trừ CISG. Hợp đồng chọn Luật Việt Nam làm luật bổ sung cho các vấn đề CISG không điều chỉnh, trong đó mức phạt vi phạm hợp đồng tối đa theo Luật Thương mại 2005 là bao nhiêu?",
          "options": [
            {
              "id": "a",
              "text": "8% giá trị phần nghĩa vụ hợp đồng bị vi phạm"
            },
            {
              "id": "b",
              "text": "25% tổng giá trị toàn bộ hợp đồng"
            },
            {
              "id": "c",
              "text": "50% lợi nhuận ròng của bên vi phạm"
            },
            {
              "id": "d",
              "text": "Không có mức trần tối đa nào"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Điều 301 Luật Thương mại Việt Nam 2005 quy định mức phạt vi phạm hợp đồng do các bên thỏa thuận không vượt quá 8% giá trị phần nghĩa vụ hợp đồng bị vi phạm."
        },
        {
          "id": "exm_qf_09",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Tổng hợp 8 Chương",
          "content": "[Chương 5 — CLO2] Doanh nghiệp gia công nhập miễn thuế 25.000 m vải để may 10.000 chiếc áo xuất khẩu với định mức tinh 2,2 m/áo và tỷ lệ hao hụt 5%. Lượng vải tiêu hao hợp lệ được miễn thuế khi lập Báo cáo quyết toán hải quan là bao nhiêu?",
          "options": [
            {
              "id": "a",
              "text": "23.100 m vải"
            },
            {
              "id": "b",
              "text": "22.000 m vải"
            },
            {
              "id": "c",
              "text": "25.000 m vải"
            },
            {
              "id": "d",
              "text": "20.900 m vải"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Lượng vải tiêu hao hợp lệ = 10.000 × 2,2 × (1 + 0,05) = 23.100 m; phần dư 1.900 m còn lại phải xử lý thanh lý đúng quy định hải quan."
        },
        {
          "id": "exm_qf_10",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Tổng hợp 8 Chương",
          "content": "[Chương 6 — CLO2] Trong quy trình thực hiện hợp đồng xuất khẩu bằng đường biển, nếu doanh nghiệp nộp thông tin làm vận đơn trễ mốc SI Cut-off hoặc hạ bãi trễ mốc CY Closing Time thì hậu quả trực tiếp là gì?",
          "options": [
            {
              "id": "a",
              "text": "Container bị rớt tàu (Roll over sang chuyến sau), phát sinh phí lưu bãi và có nguy cơ vi phạm ngày giao hàng muộn nhất trên hợp đồng/L/C"
            },
            {
              "id": "b",
              "text": "Hãng tàu tự động giảm 50% cước biển cho doanh nghiệp"
            },
            {
              "id": "c",
              "text": "Hàng hóa tự động được nâng cấp miễn phí lên vận chuyển bằng đường hàng không"
            },
            {
              "id": "d",
              "text": "Tờ khai hải quan xuất khẩu tự động chuyển sang luồng Xanh"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Vi phạm các mốc Cut-off Time khiến hãng tàu không kịp lập manifest và xếp container lên tàu theo kế hoạch, dẫn đến rớt tàu và rủi ro vi phạm Latest Shipment Date."
        },
        {
          "id": "exm_qf_11",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Tổng hợp 8 Chương",
          "content": "[Chương 6 — CLO3] Khi nhận container hàng nhập khẩu tại cảng và phát hiện vỏ container bị thủng, hàng bên trong bị ướt nước biển, doanh nghiệp cần phối hợp lập những tài liệu nào ngay lập tức để bảo toàn quyền đòi bồi thường bảo hiểm?",
          "options": [
            {
              "id": "a",
              "text": "Biên bản tình trạng hàng hóa bất thường (COR/ROROC) có xác nhận của cảng/hãng tàu, Thư dự kháng và Biên bản giám định độc lập (Survey Report)"
            },
            {
              "id": "b",
              "text": "Chỉ cần chụp một bức ảnh sau khi đã rút toàn bộ hàng về kho và bán ra thị trường"
            },
            {
              "id": "c",
              "text": "Lập lại một Hợp đồng ngoại thương mới với giá thấp hơn"
            },
            {
              "id": "d",
              "text": "Xin cấp lại C/O mẫu mới từ nước xuất khẩu"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Hồ sơ khiếu nại bảo hiểm/hãng tàu bắt buộc phải có biên bản xác nhận tổn thất ngay tại thời điểm giao nhận (COR/ROROC), Thư dự kháng và chứng thư giám định độc lập."
        },
        {
          "id": "exm_qf_12",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Tổng hợp 8 Chương",
          "content": "[Chương 7 — CLO2] Doanh nghiệp Việt Nam nhập khẩu nguyên liệu từ Thái Lan (ASEAN) muốn hưởng thuế suất nhập khẩu ưu đãi đặc biệt 0% theo Hiệp định ATIGA cần yêu cầu nhà cung cấp xuất trình mẫu C/O nào?",
          "options": [
            {
              "id": "a",
              "text": "C/O Form D"
            },
            {
              "id": "b",
              "text": "C/O Form E"
            },
            {
              "id": "c",
              "text": "C/O Form EUR.1"
            },
            {
              "id": "d",
              "text": "C/O Form B"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "C/O Form D là mẫu chứng nhận xuất xứ ưu đãi đặc biệt áp dụng giữa các nước thành viên ASEAN theo Hiệp định Thương mại Hàng hóa ASEAN (ATIGA)."
        },
        {
          "id": "exm_qf_13",
          "type": "SINGLE_CHOICE",
          "difficulty": "Thông hiểu",
          "chapterCategory": "Tổng hợp 8 Chương",
          "content": "[Chương 7 — CLO4] Trong giao dịch thanh toán bằng L/C, tại sao ngân hàng phát hành thường yêu cầu ô Consignee trên Vận đơn đường biển (B/L) ghi là \"To Order of [Issuing Bank]\"?",
          "options": [
            {
              "id": "a",
              "text": "Để ngân hàng nắm giữ quyền sở hữu và kiểm soát hàng hóa như tài sản bảo đảm cho đến khi người nhập khẩu thanh toán hoặc nhận nợ hợp lệ"
            },
            {
              "id": "b",
              "text": "Để ngân hàng tự mang hàng hóa ra thị trường bán lẻ lấy lãi"
            },
            {
              "id": "c",
              "text": "Để miễn toàn bộ thuế nhập khẩu tại cảng đích"
            },
            {
              "id": "d",
              "text": "Vì vận đơn đường biển không cho phép ghi tên công ty nhập khẩu"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Vận đơn theo lệnh ngân hàng (To Order of Issuing Bank) giúp ngân hàng kiểm soát quyền nhận hàng tại cảng, giảm thiểu rủi ro tín dụng khi người nhập khẩu mất khả năng trả nợ."
        },
        {
          "id": "exm_qf_14",
          "type": "SINGLE_CHOICE",
          "difficulty": "Vận dụng",
          "chapterCategory": "Tổng hợp 8 Chương",
          "content": "[Chương 8 — CLO2] Một lô hàng nhập khẩu có trị giá tính thuế CIF là 2.000.000.000 VNĐ, chịu thuế suất nhập khẩu 10%, không chịu thuế TTĐB và chịu thuế GTGT 10%. Tổng số thuế (NK + GTGT) phải nộp là bao nhiêu?",
          "options": [
            {
              "id": "a",
              "text": "420.000.000 VNĐ"
            },
            {
              "id": "b",
              "text": "400.000.000 VNĐ"
            },
            {
              "id": "c",
              "text": "220.000.000 VNĐ"
            },
            {
              "id": "d",
              "text": "200.000.000 VNĐ"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Thuế NK = 2.000 × 10% = 200 triệu VNĐ. Thuế GTGT = (2.000 + 200) × 10% = 220 triệu VNĐ. Tổng thuế = 200 + 220 = 420 triệu VNĐ."
        },
        {
          "id": "exm_qf_15",
          "type": "SINGLE_CHOICE",
          "difficulty": "Nhận biết",
          "chapterCategory": "Tổng hợp 8 Chương",
          "content": "[Chương 8 — CLO5] Một lô hàng nhập khẩu đã được hệ thống VNACCS phân Luồng Xanh và thông quan hoàn tất. Doanh nghiệp cần lưu trữ toàn bộ bộ hồ sơ chứng từ XNK trong thời gian tối thiểu bao lâu để phục vụ kiểm tra sau thông quan?",
          "options": [
            {
              "id": "a",
              "text": "Tối thiểu 5 năm kể từ ngày đăng ký tờ khai hải quan"
            },
            {
              "id": "b",
              "text": "Không cần lưu trữ vì hàng luồng Xanh đã thông quan xong"
            },
            {
              "id": "c",
              "text": "Chỉ cần lưu trữ 30 ngày cho đến khi rút hết hàng khỏi container"
            },
            {
              "id": "d",
              "text": "Chỉ cần lưu trữ 6 tháng đối với hàng hóa có C/O ưu đãi"
            }
          ],
          "correctOptionIds": [
            "a"
          ],
          "explanation": "Luật Hải quan quy định doanh nghiệp phải lưu giữ hồ sơ hải quan, sổ sách, chứng từ kế toán liên quan tối thiểu 5 năm để phục vụ kiểm tra sau thông quan."
        }
      ],
      "passPercent": 40
    },
    "estimatedMinutes": 20,
    "sortOrder": 6,
    "isPublished": true,
    "createdAt": now,
    "updatedAt": now
  }
];

  const announcements: LmsAnnouncement[] = [
  {
    "id": "exm_ann_1",
    "classId": "public_lms_exim_080312",
    "authorName": "Ban biên tập VNEconomics",
    "title": "Chào mừng đến với Khóa học Mở Miễn phí: Quản trị Xuất nhập khẩu (080312)",
    "content": "Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.2 (4 Tín chỉ • 200 giờ • 15 Tuần: 8 Chương lý thuyết + 6 Tuần thực hành nghiệp vụ XNK & Khai báo Hải quan Điện tử ECUS5/VNACCS). Hãy bắt đầu từ Tổng quan & Định hướng học tập, luyện tập 48 Flashcards, chinh phục 63 câu Quiz tính giờ và hoàn thành 2 Bài tập Rubric (RUB018b 20% & Hồ sơ Thực hành XNK).",
    "isPinned": true,
    "createdAt": now
  }
];

  return { lmsClass, modules, items, announcements };
}
