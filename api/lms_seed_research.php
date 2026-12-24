<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & Deep OER v2.0 Upgrader for the Open Free Course:
 * "Phương pháp Nghiên cứu Khoa học trong Kinh doanh (079772)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/researchMethodsLmsSeed.ts (8 modules, 26 published items).
 */

function ensureResearchMethodsFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_research_079772';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['res_i00_oer_book']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'RESEARCH_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_research_079772",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "079772",
    "title": "Phương pháp Nghiên cứu Khoa học trong Kinh doanh (079772) — Khóa học Mở Miễn phí",
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.1 (Đề cương 079772 • 3 Tín chỉ • 7 Chương). Tích hợp bài giảng định dạng học thuật Rich Markdown + KaTeX, 7 video YouTube học thuật (Scribbr, StatQuest, SPSS), giáo trình Mở Bhattacherjee (CC-BY), 42 Flashcards, 48 câu Quiz phòng thi tính giờ và 2 bài tập Rubric (RUB018b & RUB019b).",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "RESM01",
    "coverTheme": "sunset-amber",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "30 giờ lý thuyết + 30 giờ thực hành + 90 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1): Nhận diện vấn đề nghiên cứu, truy xuất thông tin, xác định khoảng trống và xây dựng mô hình nghiên cứu phù hợp.",
        "CLO2 (K2): Phân tích dữ liệu nghiên cứu định tính, nghiên cứu định lượng trong bối cảnh kinh doanh và kinh tế số.",
        "CLO3 (K3): Đánh giá tác động của các yếu tố nội ngoại vi đến kinh doanh số; lập đề cương, thiết kế khảo sát, thu thập và xử lý dữ liệu bằng SPSS/Excel.",
        "CLO4 (S2): Giao tiếp hiệu quả đa phương thức, hợp tác làm việc nhóm, viết báo cáo khoa học trung thực và đề xuất chiến lược kinh doanh số bền vững.",
        "CLO5 (A2): Thái độ trung thực, đảm bảo tính khách quan kết quả nghiên cứu khoa học và tôn trọng quyền tác giả trong nghiên cứu."
      ],
      "gradingWeights": {
        "quizPercent": 50,
        "assignmentPercent": 30,
        "completionPercent": 20
      },
      "certificateEnabled": true,
      "certificateMinCompletion": 80,
      "certificateMinScore10": 4,
      "weeklySchedule": [
        {
          "week": "Tuần 1 (15g)",
          "topic": "Chương 1: Phương pháp luận NCKH & Phát hiện vấn đề",
          "activity": "Video + Bài giảng + 6 Flashcards + Quiz C1"
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Cơ sở Lý thuyết & Kế hoạch Chọn mẫu",
          "activity": "Video + Bài giảng Chọn mẫu + 6 Flashcards + Quiz C2"
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Lập Đề cương & Tổng quan Tài liệu",
          "activity": "Video + Đề cương nghiên cứu + 6 Flashcards + Quiz C3 + Bài tập 1 (RUB018b)"
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Thu thập Dữ liệu & Thiết kế Bảng câu hỏi",
          "activity": "Video + Kích thước mẫu & Thang đo + 6 Flashcards + Quiz C4"
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Nhập, Xử lý Dữ liệu, Cronbach’s Alpha & EFA",
          "activity": "Video SPSS + Kiểm định thang đo + 6 Flashcards + Quiz C5"
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 6: Phân tích Hồi quy & Kiểm định Giả thiết",
          "activity": "Video StatQuest + OLS, VIF, Durbin-Watson + 6 Flashcards + Quiz C6"
        },
        {
          "week": "Tuần 7 (60g)",
          "topic": "Chương 7: Viết Báo cáo NCKH (APA 7) & Thực hành Phòng máy",
          "activity": "Video APA 7 + 6 Flashcards + Tiểu luận (RUB019b) + Đề Cuối kỳ (12 câu)"
        }
      ],
      "capstoneScenario": {
        "title": "Dự án Nghiên cứu Thực nghiệm: Hành vi Khách hàng / Hiệu quả Chuyển đổi số của Doanh nghiệp Việt Nam",
        "description": "Xuyên suốt 7 tuần học, bạn (hoặc nhóm) chọn 1 vấn đề thực tiễn trong kinh doanh số (VD: Ý định mua hàng trên TikTok Shop/Shopee, Sự hài lòng với ví điện tử, Mức độ gắn kết nhân viên Gen Z...) để thực hiện trọn vẹn quy trình: Lập Đề cương → Thiết kế bảng hỏi Likert 5 mức → Khảo sát mẫu (n ≥ 150) → Kiểm định Cronbach’s Alpha, EFA, Hồi quy tuyến tính trên SPSS/Excel → Viết Tiểu luận khoa học chuẩn APA 7.",
        "deliverables": [
          "Đề cương Nghiên cứu & Slide Thuyết trình nhóm theo Rubric RUB018b (30%)",
          "Bảng câu hỏi khảo sát, Bộ dữ liệu sạch & Kết quả chạy SPSS/Excel (C4–C6)",
          "Tiểu luận Nghiên cứu Khoa học hoàn chỉnh chuẩn APA 7 theo Rubric RUB019b (50%)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Social Science Research (Bhattacherjee, CC-BY)",
          "url": "https://digitalcommons.usf.edu/oa_textbooks/3/",
          "category": "Giáo trình OER"
        },
        {
          "name": "Open Textbook Library — Research Methods",
          "url": "https://open.umn.edu/opentextbooks/textbooks/social-science-research-principles-methods-and-practices",
          "category": "Giáo trình OER"
        },
        {
          "name": "OpenStax Business Statistics 2e",
          "url": "https://openstax.org/details/books/introductory-business-statistics-2e",
          "category": "Thống kê OER"
        },
        {
          "name": "LibreTexts Statistics & Research",
          "url": "https://stats.libretexts.org/",
          "category": "Thống kê OER"
        },
        {
          "name": "APA Style 7th Edition (Official)",
          "url": "https://apastyle.apa.org/",
          "category": "Chuẩn trích dẫn"
        },
        {
          "name": "Google Scholar",
          "url": "https://scholar.google.com/",
          "category": "Tra cứu tài liệu"
        },
        {
          "name": "Zotero (Quản lý trích dẫn miễn phí)",
          "url": "https://www.zotero.org/",
          "category": "Công cụ nghiên cứu"
        }
      ]
    },
    "createdAt": "2026-12-24T02:35:29.009Z",
    "updatedAt": "2026-12-24T02:35:29.009Z"
  },
  "modules": [
    {
      "id": "res_m00",
      "classId": "public_lms_research_079772",
      "title": "Tổng quan & Định hướng học tập (079772)",
      "description": "Lộ trình 7 tuần (150 giờ), giáo trình Mở Bhattacherjee (CC-BY), chuẩn APA 7 và quy chế đánh giá 30–20–50.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z"
    },
    {
      "id": "res_m01",
      "classId": "public_lms_research_079772",
      "title": "Chương 1: Phương pháp luận NCKH & Phát hiện Vấn đề",
      "description": "Tuần 1 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO2, CLO3",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z"
    },
    {
      "id": "res_m02",
      "classId": "public_lms_research_079772",
      "title": "Chương 2: Xây dựng Cơ sở Lý thuyết & Kế hoạch Chọn mẫu",
      "description": "Tuần 2 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO2, CLO3",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z"
    },
    {
      "id": "res_m03",
      "classId": "public_lms_research_079772",
      "title": "Chương 3: Lập Đề cương Nghiên cứu & Tổng quan Tài liệu",
      "description": "Tuần 3 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO2, CLO3 • Bài tập 1 (RUB018b)",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z"
    },
    {
      "id": "res_m04",
      "classId": "public_lms_research_079772",
      "title": "Chương 4: Thu thập Dữ liệu & Thiết kế Bảng câu hỏi",
      "description": "Tuần 4 • 15 giờ (5g lý thuyết, 10g tự học) • CLO4, CLO5",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z"
    },
    {
      "id": "res_m05",
      "classId": "public_lms_research_079772",
      "title": "Chương 5: Nhập, Xử lý Dữ liệu, Cronbach’s Alpha & EFA",
      "description": "Tuần 5 • 15 giờ (5g lý thuyết, 10g tự học) • CLO4, CLO5",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z"
    },
    {
      "id": "res_m06",
      "classId": "public_lms_research_079772",
      "title": "Chương 6: Phân tích Dữ liệu Hồi quy & Kiểm định Giả thiết",
      "description": "Tuần 6 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1–CLO5",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z"
    },
    {
      "id": "res_m07",
      "classId": "public_lms_research_079772",
      "title": "Chương 7: Viết Báo cáo NCKH (APA 7) & Thực hành Phòng máy",
      "description": "Tuần 7 • 60 giờ (30g thực hành, 30g tự học) • CLO1–CLO5 • Tiểu luận (RUB019b) & Đề Cuối kỳ",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i00_guide",
      "moduleId": "res_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn lộ trình học 7 tuần & Quy chế đánh giá 30–20–50",
      "summary": "Phương pháp tự học 150 giờ theo chuẩn Deep OER v2.1 và cấu trúc 7 chương học phần 079772.",
      "contentText": "> *\"Nghiên cứu khoa học là nghệ thuật đặt câu hỏi đúng và đi tìm câu trả lời bằng bằng chứng khách quan, có thể kiểm chứng.\"* — **Anol Bhattacherjee**\n\n## 1. Tổng quan Học phần Phương pháp NCKH trong Kinh doanh (079772)\n- **Quy mô học phần**: 3 Tín chỉ — **150 giờ** (30 giờ lý thuyết + 30 giờ thực hành phòng máy + 90 giờ tự học).\n- **Giáo trình tham khảo chính theo Đề cương**: Vũ Cao Đàm (2021), *Giáo trình Phương pháp luận nghiên cứu khoa học*; Pamela S. Schindler (2022), *Business Research Methods*; Roger Bougie & Uma Sekaran (2020); Nguyễn Đình Thọ (2014); Nguyễn Văn Tuấn (2024).\n- **Học liệu Mở quốc tế đối chiếu song song**: [Social Science Research (Bhattacherjee, CC-BY 3.0)](https://digitalcommons.usf.edu/oa_textbooks/3/), [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e) và [APA Style 7th Edition](https://apastyle.apa.org/).\n\n## 2. Vòng lặp tự học 4 bước ở mỗi chương\n- **Bước 1**: Xem **Video YouTube học thuật** nhúng sẵn đầu chương và đọc Bài giảng Rich Markdown kèm công thức KaTeX & ví dụ SPSS/Excel.\n- **Bước 2**: Ôn trọn bộ **6 Flashcards** để nhớ chính xác ngưỡng kiểm định (`Cronbach’s Alpha`, `KMO`, `VIF`, `Durbin-Watson`, `APA 7`).\n- **Bước 3**: Làm **Quiz phòng thi tính giờ** cuối chương (câu sai tự động lưu vào *Sổ câu làm sai*).\n- **Bước 4**: Thực hiện 2 bài tập dự án nghiên cứu gắn với bảng tiêu chí **RUB018b** (Thuyết trình Đề cương) và **RUB019b** (Tiểu luận cuối kỳ).\n\n> [!NOTE] Quy chế đánh giá & Chứng nhận\n> - **Điểm thành phần theo Đề cương (`QU_QC98_30-20-50`)**: Thuyết trình 30% • Làm việc nhóm / Quá trình 20% • Tiểu luận & Kiểm tra cuối kỳ 50%.\n> - **Điều kiện nhận Chứng nhận hoàn thành (PDF + QR)**: Đạt **≥ 80%** tiến độ học liệu và điểm tổng kết **≥ 4.0/10**.",
      "config": {},
      "estimatedMinutes": 6,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://digitalcommons.usf.edu/oa_textbooks/3/",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i00_oer_book",
      "moduleId": "res_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình Mở Quốc tế: Social Science Research — Anol Bhattacherjee (CC-BY 3.0)",
      "summary": "Giáo trình đại học mở chuẩn quốc tế của ĐH South Florida (Hoa Kỳ), tải miễn phí PDF và đối chiếu trọn bộ 7 chương.",
      "contentText": "Giáo trình [Social Science Research: Principles, Methods, and Practices](https://digitalcommons.usf.edu/oa_textbooks/3/) của GS. Anol Bhattacherjee (CC-BY 3.0) bao quát đầy đủ triết lý nghiên cứu, thiết kế nghiên cứu, chọn mẫu, đo lường, khảo sát, phân tích dữ liệu định lượng/định tính và đạo đức khoa học.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://apastyle.apa.org/",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i00_apa",
      "moduleId": "res_m00",
      "itemType": "DOCUMENT",
      "title": "Cẩm nang Chuẩn Trích dẫn Quốc tế: APA Style 7th Edition",
      "summary": "Trang chính thức của Hiệp hội Tâm lý học Hoa Kỳ (APA) hướng dẫn trích dẫn trong bài, danh mục tài liệu tham khảo và bảng biểu.",
      "contentText": "Tham khảo trực tiếp [APA Style 7th Edition](https://apastyle.apa.org/) kết hợp công cụ quản lý tài liệu miễn phí [Zotero](https://www.zotero.org/) để tránh lỗi trích dẫn và kiểm soát đạo văn trong tiểu luận nghiên cứu.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=PDjS20kic54",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i01_art",
      "moduleId": "res_m01",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 1: Phương pháp luận NCKH & Phát hiện Vấn đề",
      "summary": "Video nhập môn + Suy diễn/Quy nạp, Định tính/Định lượng/Hỗn hợp, Hệ nhận thức, Quy trình xây dựng & kiểm định lý thuyết, Phát hiện vấn đề nghiên cứu.",
      "contentText": "> *\"Một vấn đề nghiên cứu được phát biểu rõ ràng đã giải quyết được một nửa chặng đường.\"* — **Charles Kettering**\n\n## 1. Các trường phái & Hệ nhận thức trong Nghiên cứu Khoa học\n- **Tư duy Suy diễn (*Deductive*)**: Đi từ **Lý thuyết chung → Giả thuyết → Thu thập dữ liệu → Kiểm định lý thuyết** (đặc trưng của nghiên cứu định lượng).\n- **Tư duy Quy nạp (*Inductive*)**: Đi từ **Quan sát thực tiễn → Nhận diện quy luật → Xây dựng lý thuyết mới** (đặc trưng của nghiên cứu định tính).\n- **Hệ nhận thức (*Paradigms*)**:\n  - **Thực chứng (*Positivism*)**: Thế giới khách quan đo lường được; nhà nghiên cứu đứng độc lập, ưu tiên mô hình định lượng.\n  - **Diễn giải (*Interpretivism*)**: Thực tại xã hội mang tính chủ quan; hiểu sâu bối cảnh qua phỏng vấn, quan sát.\n  - **Thực dụng (*Pragmatism*)**: Kết hợp linh hoạt phương pháp **Hỗn hợp (*Mixed Methods*)** để giải quyết tốt nhất câu hỏi nghiên cứu.\n\n## 2. So sánh Định tính, Định lượng và Hỗn hợp\n| Tiêu chí | Định tính (*Qualitative*) | Định lượng (*Quantitative*) | Hỗn hợp (*Mixed Methods*) |\n| :--- | :--- | :--- | :--- |\n| Mục tiêu chính | Khám phá, xây dựng lý thuyết / thang đo | Kiểm định giả thuyết, đo lường tác động | Vừa khám phá sâu vừa kiểm định diện rộng |\n| Dữ liệu | Phỏng vấn sâu, thảo luận nhóm, văn bản | Bảng hỏi khảo sát, số liệu thống kê | Kết hợp cả định tính và định lượng |\n| Kích thước mẫu | Nhỏ ($n \\approx 10\\text{–}30$), chọn mẫu có mục đích | Lớn ($n \\ge 150\\text{–}300$), tính đại diện cao | 2 pha: định tính trước → định lượng sau |\n\n## 3. Quy trình Xây dựng, Kiểm định Lý thuyết & Phát hiện Vấn đề\n- **Phát hiện vấn đề từ thực tiễn**: Khoảng cách giữa *kỳ vọng* và *thực tế* tại doanh nghiệp (VD: tỷ lệ bỏ giỏ hàng TMĐT tăng 35% dù chi phí quảng cáo tăng).\n- **Phát hiện vấn đề từ lý thuyết (*Research Gap*)**: Các nghiên cứu trước cho kết quả mâu thuẫn, thiếu biến trung gian/điều tiết, hoặc chưa kiểm chứng trong bối cảnh kinh tế số Việt Nam.\n- **Tiêu chí đánh giá vấn đề nghiên cứu (FINER)**: **F**easible (*Khả thi*), **I**nteresting (*Thú vị*), **N**ovel (*Có tính mới*), **E**thical (*Đạo đức*), **R**elevant (*Thiết thực*).\n\n> [!EXAMPLE] Ví dụ chuyển hóa Hiện tượng thực tế thành Vấn đề Nghiên cứu\n> - **Hiện tượng mơ hồ**: *\"Sinh viên hay mua hàng trên TikTok Shop.\"*\n> - **Vấn đề nghiên cứu chuẩn khoa học**: *\"Các yếu tố nào (niềm tin vào KOC, rủi ro cảm nhận, tính giải trí của livestream) tác động đến ý định mua hàng ngẫu hứng của sinh viên TP.HCM trên nền tảng TikTok Shop?\"*\n> - **Quy trình hỗn hợp**: Phỏng vấn sâu 12 sinh viên để hiệu chỉnh thang đo → Khảo sát định lượng $n = 250$ để kiểm định mô hình hồi quy.\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Trong bối cảnh thương mại điện tử và tài chính số tại Việt Nam thay đổi nhanh, phương pháp **hỗn hợp nối tiếp khám phá (*Exploratory Sequential*)** (định tính điều chỉnh thang đo tiếng Việt → định lượng kiểm định trên mẫu lớn) là chuẩn mực phổ biến nhất tại các trường đại học khối Kinh tế.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Rất nhiều sinh viên nhầm **Suy diễn** là *từ cụ thể suy ra tổng quát*. Hãy nhớ ngược lại: **Suy diễn (*Deductive*)** = từ lý thuyết tổng quát xuống kiểm định dữ liệu cụ thể; **Quy nạp (*Inductive*)** = từ quan sát cụ thể quy nạp thành lý thuyết mới.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Giáo trình gốc: [Social Science Research (Bhattacherjee, CC-BY 3.0)](https://digitalcommons.usf.edu/oa_textbooks/3/) — *Chapter 1 & Chapter 2 (Science and Scientific Research; Thinking Like a Researcher)*.\n- Tra cứu bài báo nền tảng: [Google Scholar](https://scholar.google.com/).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i01_fc",
      "moduleId": "res_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Trường phái & Vấn đề Nghiên cứu (6 thẻ)",
      "summary": "Khắc sâu Suy diễn vs Quy nạp, Thực chứng vs Diễn giải, Định tính/Định lượng và tiêu chí FINER.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "res_fc01_1",
            "front": "Nghiên cứu Suy diễn (Deductive) đi theo trình tự nào?",
            "back": "Lý thuyết sẵn có → Giả thuyết nghiên cứu → Thu thập dữ liệu → Kiểm định (chấp nhận hoặc bác bỏ giả thuyết)."
          },
          {
            "id": "res_fc01_2",
            "front": "Nghiên cứu Quy nạp (Inductive) đi theo trình tự nào?",
            "back": "Quan sát thực tiễn cụ thể → Nhận diện mô thức (pattern) → Khái quát hóa xây dựng lý thuyết mới."
          },
          {
            "id": "res_fc01_3",
            "front": "Khác biệt cốt lõi giữa Thực chứng (Positivism) và Diễn giải (Interpretivism)?",
            "back": "Thực chứng coi thực tại là khách quan, đo lường bằng con số (định lượng); Diễn giải coi thực tại mang tính chủ quan, tìm hiểu chiều sâu ý nghĩa (định tính)."
          },
          {
            "id": "res_fc01_4",
            "front": "Khi nào nên dùng Nghiên cứu Hỗn hợp (Mixed Methods)?",
            "back": "Khi cần kết hợp cả khám phá định tính (hiệu chỉnh mô hình/thang đo cho bối cảnh địa phương) và kiểm định định lượng trên mẫu lớn."
          },
          {
            "id": "res_fc01_5",
            "front": "Khoảng trống nghiên cứu (Research Gap) là gì?",
            "back": "Phần kiến thức chưa được giải quyết, còn mâu thuẫn giữa các nghiên cứu trước, hoặc chưa được kiểm chứng trong bối cảnh/đối tượng mới."
          },
          {
            "id": "res_fc01_6",
            "front": "5 tiêu chí FINER đánh giá một vấn đề nghiên cứu tốt?",
            "back": "Feasible (Khả thi), Interesting (Thú vị), Novel (Mới), Ethical (Đạo đức), Relevant (Thiết thực)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i01_quiz",
      "moduleId": "res_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Phương pháp luận & Phát hiện Vấn đề (6 câu • 10 phút)",
      "summary": "Kiểm tra nhận biết và vận dụng về suy diễn/quy nạp, định tính/định lượng và xác định vấn đề nghiên cứu.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "res_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Một nghiên cứu xuất phát từ mô hình TAM (Technology Acceptance Model), đặt ra 4 giả thuyết rồi khảo sát 300 người dùng ví điện tử để kiểm định. Đây là cách tiếp cận nào?",
            "options": [
              {
                "id": "a",
                "text": "Suy diễn (Deductive)"
              },
              {
                "id": "b",
                "text": "Quy nạp (Inductive)"
              },
              {
                "id": "c",
                "text": "Dân tộc học (Ethnography)"
              },
              {
                "id": "d",
                "text": "Phân tích lịch sử"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đi từ lý thuyết sẵn có (TAM) → giả thuyết → kiểm định bằng dữ liệu định lượng là tư duy Suy diễn (Deductive)."
          },
          {
            "id": "res_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Hệ nhận thức nào nhấn mạnh tính khách quan, tách biệt nhà nghiên cứu khỏi đối tượng và ưu tiên kiểm định bằng số liệu thống kê?",
            "options": [
              {
                "id": "a",
                "text": "Diễn giải (Interpretivism)"
              },
              {
                "id": "b",
                "text": "Thực chứng (Positivism)"
              },
              {
                "id": "c",
                "text": "Kiến tạo xã hội (Constructivism)"
              },
              {
                "id": "d",
                "text": "Hiện tượng học (Phenomenology)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chủ nghĩa Thực chứng (Positivism) xem tri thức khoa học phải khách quan, đo lường được và kiểm chứng bằng dữ liệu thực nghiệm."
          },
          {
            "id": "res_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Đặc điểm nào sau đây KHÔNG thuộc về nghiên cứu định tính (Qualitative Research)?",
            "options": [
              {
                "id": "a",
                "text": "Mẫu nhỏ, chọn có mục đích"
              },
              {
                "id": "b",
                "text": "Dữ liệu dạng lời nói, văn bản, ghi chép quan sát"
              },
              {
                "id": "c",
                "text": "Kiểm định giả thuyết bằng mô hình hồi quy đa biến trên mẫu lớn"
              },
              {
                "id": "d",
                "text": "Phù hợp để khám phá hiện tượng mới và hiệu chỉnh thang đo"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Kiểm định giả thuyết bằng hồi quy đa biến trên mẫu lớn là đặc trưng của nghiên cứu định lượng."
          },
          {
            "id": "res_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Khi một nhóm sinh viên phỏng vấn sâu 10 chủ shop online để điều chỉnh câu chữ bảng hỏi, sau đó khảo sát 250 khách hàng để chạy SPSS, nhóm đang dùng quy trình nào?",
            "options": [
              {
                "id": "a",
                "text": "Thuần túy định tính"
              },
              {
                "id": "b",
                "text": "Thuần túy định lượng"
              },
              {
                "id": "c",
                "text": "Hỗn hợp (Mixed Methods: định tính bổ trợ định lượng)"
              },
              {
                "id": "d",
                "text": "Thử nghiệm ngẫu nhiên có đối chứng (RCT)"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Kết hợp định tính (hiệu chỉnh thang đo) rồi đến định lượng (kiểm định mô hình) là thiết kế hỗn hợp nối tiếp khám phá."
          },
          {
            "id": "res_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Đâu là phát biểu vấn đề nghiên cứu (Research Problem) tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Thương mại điện tử ở Việt Nam hiện nay."
              },
              {
                "id": "b",
                "text": "Tại sao người dùng thích mua sắm online?"
              },
              {
                "id": "c",
                "text": "Các yếu tố nào tác động đến ý định tiếp tục sử dụng ứng dụng giao đồ ăn của sinh viên tại TP.HCM?"
              },
              {
                "id": "d",
                "text": "Làm giàu từ bán hàng livestream trên mạng xã hội."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Vấn đề nghiên cứu tốt phải cụ thể về biến số (các yếu tố → ý định tiếp tục sử dụng), đối tượng (sinh viên), phạm vi (TP.HCM) và có thể kiểm chứng."
          },
          {
            "id": "res_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Trong tiêu chí FINER đánh giá đề tài nghiên cứu, chữ \"F\" (Feasible) đề cập đến yếu tố nào?",
            "options": [
              {
                "id": "a",
                "text": "Tính mới của mô hình lý thuyết"
              },
              {
                "id": "b",
                "text": "Tính khả thi về thời gian, ngân sách, khả năng tiếp cận dữ liệu và kỹ năng"
              },
              {
                "id": "c",
                "text": "Tính hấp dẫn của tiêu đề bài báo"
              },
              {
                "id": "d",
                "text": "Tính tuân thủ chuẩn trích dẫn APA"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Feasible (Khả thi) đánh giá xem nhà nghiên cứu có đủ nguồn lực, thời gian, mẫu dữ liệu và kỹ thuật để hoàn thành đề tài hay không."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=pTuj57uXWlk",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i02_art",
      "moduleId": "res_m02",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 2: Xây dựng Cơ sở Lý thuyết & Kế hoạch Chọn mẫu",
      "summary": "Video chọn mẫu + Dữ liệu thứ cấp/sơ cấp, Chọn mẫu xác suất & phi xác suất, Quy trình thiết kế kế hoạch điều tra chọn mẫu.",
      "contentText": "> *\"Chọn mẫu đúng giúp một mẫu vài trăm quan sát phản ánh chính xác bức tranh của hàng triệu khách hàng.\"* — **Uma Sekaran & Roger Bougie**\n\n## 1. Phân loại Dữ liệu trong Nghiên cứu Kinh doanh\n- **Dữ liệu Thứ cấp (*Secondary Data*)**: Dữ liệu đã được thu thập và công bố sẵn (báo cáo tài chính, niên giám thống kê, bài báo khoa học, báo cáo ngành). *Ưu điểm*: nhanh, chi phí thấp; *Nhược điểm*: có thể cũ hoặc không khớp hoàn toàn định nghĩa biến.\n- **Dữ liệu Sơ cấp (*Primary Data*)**: Dữ liệu nhà nghiên cứu trực tiếp thu thập cho mục tiêu đề tài (khảo sát bảng hỏi, phỏng vấn sâu, thực nghiệm, quan sát hành vi).\n\n## 2. So sánh Chọn mẫu Xác suất và Chọn mẫu Phi xác suất\n| Nhóm phương pháp | Kỹ thuật tiêu biểu | Đặc điểm & Điều kiện áp dụng |\n| :--- | :--- | :--- |\n| **Chọn mẫu Xác suất** (*Probability*) | Ngẫu nhiên đơn giản (*Simple Random*), Hệ thống (*Systematic*), Phân tầng (*Stratified*), Theo cụm (*Cluster*) | Mọi phần tử trong tổng thể có **xác suất được chọn biết trước và khác 0**; cần có **khung chọn mẫu (*Sampling Frame*)**; suy rộng tốt cho tổng thể |\n| **Chọn mẫu Phi xác suất** (*Non-probability*) | Thuận tiện (*Convenience*), Phán đoán (*Purposive*), Định mức (*Quota*), Quả cầu tuyết (*Snowball*) | Không cần khung chọn mẫu đầy đủ; nhanh, tiết kiệm; phù hợp nghiên cứu khám phá hoặc tổng thể ẩn (nhưng **hạn chế khái quát hóa thống kê**) |\n\n## 3. Quy trình 6 bước Thiết kế Kế hoạch Điều tra Chọn mẫu\n1. **Xác định Tổng thể mục tiêu (*Target Population*)**: Ai? Ở đâu? Trong thời gian nào?\n2. **Xác định Khung chọn mẫu (*Sampling Frame*)**: Danh sách các đơn vị có thể tiếp cận (VD: danh sách sinh viên đang theo học, danh sách doanh nghiệp SME).\n3. **Chọn Kỹ thuật chọn mẫu**: Xác suất hay Phi xác suất tùy mục tiêu và ngân sách.\n4. **Xác định Kích thước mẫu ($n$)**: Cân bằng giữa sai số cho phép, độ tin cậy và yêu cầu kỹ thuật phân tích (EFA/Hồi quy).\n5. **Thực thi thu thập dữ liệu**: Phân bổ khảo sát trực tiếp/trực tuyến, theo dõi tỷ lệ phản hồi (*Response Rate*).\n6. **Kiểm tra sai số chọn mẫu & sai số phi chọn mẫu**: Rà soát phiếu thiếu, câu trả lời rập khuôn (*straight-lining*).\n\n> [!EXAMPLE] Ví dụ Chọn mẫu Phân tầng (*Stratified Sampling*)\n> Một trường đại học có $N = 10{,}000$ sinh viên gồm: Khối Kinh tế ($40%$), Công nghệ ($35%$), Ngôn ngữ ($25%$). Bạn cần khảo sát mẫu $n = 400$ theo tỷ lệ:\n> - Khối Kinh tế: $400 \\times 40\\% = 160$ sinh viên.\n> - Khối Công nghệ: $400 \\times 35\\% = 140$ sinh viên.\n> - Khối Ngôn ngữ: $400 \\times 25\\% = 100$ sinh viên.\n> - Trong từng tầng, chọn ngẫu nhiên đơn giản để đảm bảo tính đại diện đồng đều.\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Khi khảo sát khách hàng TMĐT không có danh sách tổng thể chính xác, sinh viên thường kết hợp **Chọn mẫu Định mức (*Quota Sampling*)** theo độ tuổi/giới tính/khu vực (Hà Nội, TP.HCM, tỉnh khác) thay vì chỉ gửi link Google Forms thuận tiện cho bạn bè cùng lớp — giúp giảm mạnh thiên lệch mẫu (*Sampling Bias*).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Hay nhầm giữa **Chọn mẫu Phân tầng (*Stratified*)** và **Chọn mẫu Theo cụm (*Cluster*)**:\n> - **Phân tầng**: Chia tổng thể thành các nhóm đồng nhất bên trong (VD: theo thu nhập), rồi lấy mẫu ở **TẤT CẢ** các tầng.\n> - **Theo cụm**: Chia theo nhóm tự nhiên (VD: các quận/lớp học), chọn ngẫu nhiên **MỘT SỐ cụm** rồi khảo sát các phần tử trong cụm đó.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Giáo trình gốc: [Social Science Research (Bhattacherjee, CC-BY 3.0)](https://digitalcommons.usf.edu/oa_textbooks/3/) — *Chapter 8 (Sampling)*.\n- Thống kê ứng dụng: [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e) — *Chapter 1 (Sampling and Data)*.",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i02_fc",
      "moduleId": "res_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Dữ liệu & Kỹ thuật Chọn mẫu (6 thẻ)",
      "summary": "Phân biệt dữ liệu sơ cấp/thứ cấp, khung chọn mẫu và các kỹ thuật chọn mẫu xác suất/phi xác suất.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "res_fc02_1",
            "front": "Khung chọn mẫu (Sampling Frame) là gì?",
            "back": "Danh sách thực tế các phần tử thuộc tổng thể mục tiêu mà từ đó nhà nghiên cứu rút ra mẫu khảo sát (VD: danh sách nhân viên công ty)."
          },
          {
            "id": "res_fc02_2",
            "front": "Điều kiện cốt lõi của Chọn mẫu Xác suất (Probability Sampling)?",
            "back": "Mọi phần tử trong tổng thể đều có cơ hội (xác suất) được chọn vào mẫu là xác định và lớn hơn 0."
          },
          {
            "id": "res_fc02_3",
            "front": "Phân biệt Chọn mẫu Phân tầng (Stratified) và Theo cụm (Cluster)?",
            "back": "Phân tầng rút mẫu ở TẤT CẢ các tầng; Theo cụm chọn ngẫu nhiên MỘT SỐ cụm tự nhiên rồi điều tra trong các cụm được chọn."
          },
          {
            "id": "res_fc02_4",
            "front": "Chọn mẫu Quả cầu tuyết (Snowball Sampling) dùng khi nào?",
            "back": "Khi đối tượng nghiên cứu khó tiếp cận hoặc không có danh sách (VD: nhà đầu tư thiên thần, chủ doanh nghiệp khởi nghiệp lĩnh vực ngách) — nhờ người trả lời trước giới thiệu người sau."
          },
          {
            "id": "res_fc02_5",
            "front": "Chọn mẫu Hệ thống (Systematic Sampling) thực hiện thế nào?",
            "back": "Tính bước nhảy k = N/n, chọn ngẫu nhiên điểm bắt đầu từ 1 đến k, sau đó cứ cách k phần tử lấy 1 phần tử."
          },
          {
            "id": "res_fc02_6",
            "front": "Thiên lệch chọn mẫu (Sampling Bias) là gì?",
            "back": "Sai lệch hệ thống khiến mẫu không đại diện cho tổng thể mục tiêu (VD: chỉ khảo sát sinh viên năm 1 để suy luận cho toàn bộ người tiêu dùng Việt Nam)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i02_quiz",
      "moduleId": "res_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Dữ liệu & Kế hoạch Chọn mẫu (6 câu • 10 phút)",
      "summary": "Kiểm tra phân loại dữ liệu, kỹ thuật chọn mẫu xác suất/phi xác suất và bài tập chọn mẫu phân tầng.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "res_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Báo cáo tài chính đã kiểm toán của 50 doanh nghiệp niêm yết tải từ Sở Giao dịch Chứng khoán thuộc loại dữ liệu nào?",
            "options": [
              {
                "id": "a",
                "text": "Dữ liệu sơ cấp định tính"
              },
              {
                "id": "b",
                "text": "Dữ liệu thứ cấp (Secondary Data)"
              },
              {
                "id": "c",
                "text": "Dữ liệu thực nghiệm"
              },
              {
                "id": "d",
                "text": "Dữ liệu khảo sát bảng hỏi"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Dữ liệu đã được thu thập và công bố sẵn cho mục đích khác trước khi nhà nghiên cứu sử dụng là dữ liệu thứ cấp."
          },
          {
            "id": "res_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Kỹ thuật nào sau đây thuộc nhóm Chọn mẫu Xác suất (Probability Sampling)?",
            "options": [
              {
                "id": "a",
                "text": "Chọn mẫu thuận tiện (Convenience)"
              },
              {
                "id": "b",
                "text": "Chọn mẫu định mức (Quota)"
              },
              {
                "id": "c",
                "text": "Chọn mẫu phân tầng (Stratified)"
              },
              {
                "id": "d",
                "text": "Chọn mẫu quả cầu tuyết (Snowball)"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chọn mẫu phân tầng (Stratified) là kỹ thuật chọn mẫu xác suất; 3 phương án còn lại đều thuộc nhóm phi xác suất."
          },
          {
            "id": "res_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Để khảo sát $n = 200$ nhân viên từ danh sách $N = 2{,}000$ người, nhà nghiên cứu chọn ngẫu nhiên người số 7 rồi tiếp tục lấy các số 17, 27, 37... Đây là kỹ thuật nào?",
            "options": [
              {
                "id": "a",
                "text": "Ngẫu nhiên đơn giản"
              },
              {
                "id": "b",
                "text": "Chọn mẫu hệ thống (Systematic Sampling)"
              },
              {
                "id": "c",
                "text": "Chọn mẫu theo cụm"
              },
              {
                "id": "d",
                "text": "Chọn mẫu phán đoán"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bước nhảy $k = 2000/200 = 10$, chọn ngẫu nhiên điểm đầu rồi lấy đều theo chu kỳ $k$ là Chọn mẫu hệ thống."
          },
          {
            "id": "res_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Một công ty có 60% khách hàng ở TP.HCM và 40% ở Hà Nội. Khi chọn mẫu phân tầng tỷ lệ với $n = 250$, số khách hàng cần chọn ở Hà Nội là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "150"
              },
              {
                "id": "b",
                "text": "100"
              },
              {
                "id": "c",
                "text": "125"
              },
              {
                "id": "d",
                "text": "80"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Số khách hàng ở Hà Nội = $250 \\times 40\\% = 100$ người."
          },
          {
            "id": "res_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Khi muốn phỏng vấn chuyên sâu các Giám đốc Chuyển đổi số (CDO) rất khó tiếp cận bằng cách nhờ CDO này giới thiệu đồng nghiệp khác, nên dùng kỹ thuật nào?",
            "options": [
              {
                "id": "a",
                "text": "Chọn mẫu quả cầu tuyết (Snowball Sampling)"
              },
              {
                "id": "b",
                "text": "Chọn mẫu ngẫu nhiên đơn giản"
              },
              {
                "id": "c",
                "text": "Chọn mẫu hệ thống"
              },
              {
                "id": "d",
                "text": "Chọn mẫu theo cụm địa lý"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Snowball Sampling đặc biệt hiệu quả với nhóm đối tượng chuyên biệt, khó tiếp cận và có mạng lưới kết nối nhau."
          },
          {
            "id": "res_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Hạn chế lớn nhất của Chọn mẫu Thuận tiện (Convenience Sampling) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chi phí quá cao"
              },
              {
                "id": "b",
                "text": "Mất nhiều thời gian xây dựng khung chọn mẫu"
              },
              {
                "id": "c",
                "text": "Nguy cơ thiên lệch mẫu cao, khó suy rộng kết quả cho toàn bộ tổng thể"
              },
              {
                "id": "d",
                "text": "Không dùng được cho khảo sát trực tuyến"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chọn mẫu thuận tiện nhanh và rẻ nhưng dễ bị thiên lệch (chỉ phản ánh nhóm dễ tiếp cận), hạn chế khả năng khái quát hóa."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=166FXhGd9T4",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i03_art",
      "moduleId": "res_m03",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 3: Lập Đề cương Nghiên cứu & Tổng quan Tài liệu",
      "summary": "Video viết Đề cương (Scribbr) + Cấu trúc Đề cương, Cách tổng quan tài liệu tốt, Xây dựng mô hình & giả thuyết, Đảm bảo tính khoa học.",
      "contentText": "> *\"Tổng quan tài liệu không phải là danh sách tóm tắt từng bài báo rời rạc, mà là cuộc đối thoại phê phán để chứng minh chỗ đứng của nghiên cứu bạn.\"* — **John W. Creswell**\n\n## 1. Cấu trúc chuẩn của một Đề cương Nghiên cứu (*Research Proposal*)\n1. **Tên đề tài**: Ngắn gọn (12–20 từ), nêu rõ biến chính, đối tượng và phạm vi.\n2. **Tính cấp thiết & Vấn đề nghiên cứu**: Lý do thực tiễn + Khoảng trống lý thuyết (*Research Gap*).\n3. **Mục tiêu & Câu hỏi nghiên cứu**: 1 mục tiêu tổng quát + 3–4 mục tiêu cụ thể tương ứng câu hỏi nghiên cứu.\n4. **Đối tượng & Phạm vi nghiên cứu**: Không gian, thời gian, chủ thể khảo sát.\n5. **Tổng quan tài liệu & Cơ sở lý thuyết**: Khái niệm, lý thuyết nền (TRA, TPB, TAM, SERVQUAL...), tổng hợp nghiên cứu trước và **Mô hình + Giả thuyết nghiên cứu**.\n6. **Phương pháp nghiên cứu dự kiến**: Quy trình, thang đo kế thừa, kế hoạch chọn mẫu, phương pháp phân tích dữ liệu (SPSS/Excel).\n7. **Tiến độ thực hiện & Tài liệu tham khảo (APA 7)**.\n\n## 2. Quy trình 5 bước Tổng quan Tài liệu (*Literature Review*) hiệu quả\n- **Bước 1 — Tìm kiếm có hệ thống**: Dùng toán tử Boolean (`AND`, `OR`, `\"exact phrase\"`) trên [Google Scholar](https://scholar.google.com/) (ưu tiên bài báo 5 năm gần nhất từ tạp chí có bình duyệt).\n- **Bước 2 — Sàng lọc & Đánh giá nguồn**: Đọc *Abstract → Introduction → Findings*; loại bỏ nguồn blog không kiểm chứng.\n- **Bước 3 — Lập Ma trận Tổng hợp (*Synthesis Matrix*)**: Gom các bài theo **chủ đề / biến số** (Tác giả – Năm – Bối cảnh – Lý thuyết – Biến độc lập – Kết quả chính – Hạn chế).\n- **Bước 4 — Chỉ ra Khoảng trống (*Research Gap*)**: Điều gì các nghiên cứu trước chưa làm hoặc còn tranh cãi?\n- **Bước 5 — Đề xuất Mô hình & Giả thuyết ($H_1, H_2, \\dots$)**: Mỗi mũi tên trên mô hình đều phải có lập luận lý thuyết và bằng chứng thực nghiệm ủng hộ.\n\n## 3. Phân loại các loại Biến trong Mô hình Nghiên cứu\n| Loại biến | Ký hiệu / Vai trò | Ví dụ trong Kinh doanh số |\n| :--- | :--- | :--- |\n| **Biến độc lập** (*Independent — IV*) | $X_1, X_2, \\dots$ — Nguyên nhân tác động | Chất lượng thông tin, Niềm tin vào KOC, Tính hữu ích cảm nhận |\n| **Biến phụ thuộc** (*Dependent — DV*) | $Y$ — Kết quả cần giải thích | Ý định mua hàng, Sự hài lòng, Lòng trung thành khách hàng |\n| **Biến trung gian** (*Mediator — M*) | Giải thích **cơ chế** tại sao $X \\to Y$ ($X \\to M \\to Y$) | *Niềm tin* làm trung gian giữa *Đánh giá sao* và *Ý định mua* |\n| **Biến điều tiết** (*Moderator — W*) | Làm thay đổi **độ mạnh/chiều hướng** tác động $X \\to Y$ | *Kinh nghiệm mua online* điều tiết tác động của *Rủi ro cảm nhận* |\n\n> [!EXAMPLE] Ví dụ Phát biểu Giả thuyết Nghiên cứu chuẩn khoa học\n> - **Không đạt**: *\"Chất lượng dịch vụ có ảnh hưởng đến khách hàng.\"* (không rõ chiều hướng và biến phụ thuộc mơ hồ).\n> - **Chuẩn khoa học**: **\"$H_1$: Chất lượng dịch vụ giao hàng có tác động cùng chiều ($+$) đến sự hài lòng của khách hàng mua sắm trực tuyến tại TP.HCM.\"**\n\n> [!TIP] Góc nhìn Thực hành & Công cụ hỗ trợ\n> Dùng phần mềm miễn phí [Zotero](https://www.zotero.org/) ngay từ bước đọc tài liệu để tự động lưu siêu dữ liệu (DOI, tác giả, năm) và chèn trích dẫn chuẩn APA 7 vào Word chỉ bằng 1 cú nhấp chuột. Xem thêm video ngắn [How to Write a Literature Review (Scribbr)](https://www.youtube.com/watch?v=zIYC6zG265E).\n\n> [!WARNING] Lỗi hay gặp khi lập Đề cương\n> Đừng viết Tổng quan tài liệu theo kiểu *\"liệt kê tiểu sử\"* (*Nguyễn A (2020) nghiên cứu X... Trần B (2021) nghiên cứu Y...*) mà không tổng hợp, so sánh điểm giống/khác nhau để dẫn ra khoảng trống nghiên cứu của mình.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Giáo trình gốc: [Social Science Research (Bhattacherjee, CC-BY 3.0)](https://digitalcommons.usf.edu/oa_textbooks/3/) — *Chapter 3 & Chapter 4 (Theories in Scientific Research; Research Design)*.\n- Video bổ trợ: [How to Write a Literature Review: 3-Minute Guide (Scribbr)](https://www.youtube.com/watch?v=zIYC6zG265E).",
      "config": {},
      "estimatedMinutes": 22,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i03_fc",
      "moduleId": "res_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Đề cương & Tổng quan Tài liệu (6 thẻ)",
      "summary": "Nắm vững cấu trúc Đề cương, Ma trận tổng hợp và 4 loại biến (Độc lập, Phụ thuộc, Trung gian, Điều tiết).",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "res_fc03_1",
            "front": "Mục đích chính của Tổng quan tài liệu (Literature Review) là gì?",
            "back": "Hệ thống hóa tri thức đã có, phát hiện khoảng trống nghiên cứu (Research Gap), kế thừa thang đo uy tín và làm cơ sở lập luận cho mô hình/giả thuyết."
          },
          {
            "id": "res_fc03_2",
            "front": "Ma trận tổng hợp (Synthesis Matrix) giúp ích gì?",
            "back": "So sánh có hệ thống các bài báo theo biến số, lý thuyết, mẫu và kết quả, tránh lỗi tóm tắt rời rạc từng bài."
          },
          {
            "id": "res_fc03_3",
            "front": "Phân biệt Biến Trung gian (Mediator) và Biến Điều tiết (Moderator)?",
            "back": "Biến Trung gian giải thích cơ chế truyền dẫn (X → M → Y); Biến Điều tiết làm mạnh lên, yếu đi hoặc đảo chiều mối quan hệ giữa X và Y."
          },
          {
            "id": "res_fc03_4",
            "front": "Giả thuyết nghiên cứu (Hypothesis) cần thỏa mãn yêu cầu gì?",
            "back": "Phát biểu rõ mối quan hệ (cùng chiều/ngược chiều) giữa các biến cụ thể, có cơ sở lý thuyết và có thể kiểm định bằng dữ liệu thực nghiệm."
          },
          {
            "id": "res_fc03_5",
            "front": "Mô hình TAM (Davis, 1989) gồm 2 biến độc lập cốt lõi nào?",
            "back": "Tính hữu ích cảm nhận (Perceived Usefulness — PU) và Tính dễ sử dụng cảm nhận (Perceived Ease of Use — PEOU)."
          },
          {
            "id": "res_fc03_6",
            "front": "Làm thế nào đảm bảo tính khoa học cho Đề cương nghiên cứu?",
            "back": "Câu hỏi – Mục tiêu – Mô hình – Thang đo – Phương pháp phân tích phải nhất quán (alignment), trích dẫn nguồn uy tín và không đạo văn."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i03_quiz",
      "moduleId": "res_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Đề cương & Mô hình Nghiên cứu (6 câu • 10 phút)",
      "summary": "Kiểm tra cấu trúc đề cương, nhận diện biến độc lập/phụ thuộc/trung gian/điều tiết và cách tổng quan tài liệu.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "res_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong mô hình: \"Chất lượng website → Niềm tin khách hàng → Ý định mua hàng\", biến \"Niềm tin khách hàng\" đóng vai trò gì?",
            "options": [
              {
                "id": "a",
                "text": "Biến độc lập"
              },
              {
                "id": "b",
                "text": "Biến phụ thuộc"
              },
              {
                "id": "c",
                "text": "Biến trung gian (Mediator)"
              },
              {
                "id": "d",
                "text": "Biến kiểm soát"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Niềm tin khách hàng nhận tác động từ Chất lượng website và truyền dẫn tác động đó sang Ý định mua hàng → Biến trung gian."
          },
          {
            "id": "res_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Nếu tác động của \"Khuyến mãi giảm giá\" lên \"Ý định mua ngẫu hứng\" mạnh hơn ở nhóm khách hàng thu nhập thấp so với nhóm thu nhập cao, thì \"Thu nhập\" là biến gì?",
            "options": [
              {
                "id": "a",
                "text": "Biến điều tiết (Moderator)"
              },
              {
                "id": "b",
                "text": "Biến phụ thuộc"
              },
              {
                "id": "c",
                "text": "Biến trung gian"
              },
              {
                "id": "d",
                "text": "Biến nhiễu không đo được"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Biến làm thay đổi cường độ (mạnh hơn/yếu hơn) của mối quan hệ X → Y là Biến điều tiết (Moderator)."
          },
          {
            "id": "res_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Cách viết Tổng quan tài liệu (Literature Review) nào được đánh giá cao nhất về tính khoa học?",
            "options": [
              {
                "id": "a",
                "text": "Tóm tắt lần lượt từng bài báo theo thứ tự bảng chữ cái tên tác giả"
              },
              {
                "id": "b",
                "text": "Tổng hợp, so sánh theo chủ đề/biến số, chỉ ra điểm đồng thuận, mâu thuẫn và khoảng trống nghiên cứu"
              },
              {
                "id": "c",
                "text": "Chỉ trích dẫn sách giáo khoa đại cương và bài báo trên mạng xã hội"
              },
              {
                "id": "d",
                "text": "Sao chép nguyên văn phần tóm tắt (Abstract) của 10 bài báo trước"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tổng quan tài liệu tốt phải tổng hợp theo chủ đề/khái niệm và phê phán để làm nổi bật khoảng trống nghiên cứu."
          },
          {
            "id": "res_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Toán tử tìm kiếm nào trên Google Scholar giúp tìm chính xác cụm từ \"digital transformation\" đồng thời bắt buộc có từ \"SME\"?",
            "options": [
              {
                "id": "a",
                "text": "digital transformation OR SME"
              },
              {
                "id": "b",
                "text": "\"digital transformation\" AND SME"
              },
              {
                "id": "c",
                "text": "digital transformation -SME"
              },
              {
                "id": "d",
                "text": "NOT \"digital transformation\""
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Dấu ngoặc kép \"...\" tìm chính xác cụm từ và toán tử AND bắt buộc xuất hiện cả hai điều kiện."
          },
          {
            "id": "res_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Thành phần nào KHÔNG bắt buộc có trong một Đề cương nghiên cứu (Research Proposal) trước khi tiến hành khảo sát?",
            "options": [
              {
                "id": "a",
                "text": "Câu hỏi và mục tiêu nghiên cứu"
              },
              {
                "id": "b",
                "text": "Mô hình và giả thuyết nghiên cứu"
              },
              {
                "id": "c",
                "text": "Kết quả chạy hồi quy thực tế trên bộ dữ liệu đã thu thập"
              },
              {
                "id": "d",
                "text": "Kế hoạch chọn mẫu và tiến độ thực hiện"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đề cương được lập TRƯỚC khi thu thập dữ liệu, nên chưa có kết quả chạy hồi quy thực tế (phần đó thuộc Báo cáo nghiên cứu cuối cùng)."
          },
          {
            "id": "res_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Tại sao nên kế thừa thang đo đã được công bố trên các tạp chí uy tín quốc tế thay vì tự nghĩ hoàn toàn câu hỏi mới?",
            "options": [
              {
                "id": "a",
                "text": "Vì không cần xin phép hay trích dẫn nguồn"
              },
              {
                "id": "b",
                "text": "Vì thang đo đã qua kiểm định độ tin cậy và giá trị cấu trúc, giúp tăng tính khoa học và dễ so sánh kết quả"
              },
              {
                "id": "c",
                "text": "Vì luôn ngắn hơn và không cần dịch sang tiếng Việt"
              },
              {
                "id": "d",
                "text": "Vì tự động đạt Cronbach’s Alpha = 1.0"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Kế thừa (có trích dẫn và hiệu chỉnh phù hợp bối cảnh) đảm bảo giá trị nội dung và độ tin cậy cao hơn so với tự tạo từ đầu."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i03_assign",
      "moduleId": "res_m03",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Nhóm 1 (Thuyết trình 30%): Đề cương Nghiên cứu & Tổng quan Tài liệu",
      "summary": "Nộp link Slide thuyết trình + Đề cương nghiên cứu (Google Slides/Canva/Docs) chấm theo đúng Rubric RUB018b của Đề cương 079772.",
      "contentText": "## Yêu cầu Bài tập Nhóm 1 (Gắn với Dự án Xuyên suốt — 30%)\n- **Chủ đề**: Chọn 1 đề tài nghiên cứu thực nghiệm trong kinh doanh số hoặc quản trị doanh nghiệp tại Việt Nam.\n- **Nội dung bắt buộc trong Đề cương & Slide**:\n  1. Tên đề tài, Lý do chọn đề tài & Khoảng trống nghiên cứu (*Research Gap*).\n  2. Mục tiêu, Câu hỏi, Đối tượng & Phạm vi nghiên cứu.\n  3. Ma trận tổng hợp tối thiểu **8–10 bài báo khoa học** (có trích dẫn APA 7).\n  4. **Mô hình nghiên cứu đề xuất**, hệ thống giả thuyết ($H_1, H_2, \\dots$) và **Kế hoạch chọn mẫu** dự kiến.\n- **Hình thức nộp**: Dán đường dẫn công khai (chế độ *Anyone with link can view*) của Google Slides / Canva / Google Docs.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Hình thức trình bày thuyết trình (Font chữ, màu sắc, kết cấu logic, bảng biểu)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Slide sáng rõ, bố cục mạch lạc, trực quan hóa tốt mô hình nghiên cứu."
          },
          {
            "criterion": "Nội dung trình bày (Số liệu cập nhật, lập luận khoảng trống, nhận định riêng)",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Tổng quan tài liệu có chiều sâu, mô hình và giả thuyết chặt chẽ, kế hoạch nghiên cứu khả thi."
          },
          {
            "criterion": "Hỗ trợ kỹ thuật (PowerPoint/Canva, sơ đồ mô hình, minh họa đa phương tiện)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Phối hợp hiệu quả các công cụ trực quan, sơ đồ hóa quy trình nghiên cứu."
          },
          {
            "criterion": "Kỹ năng thuyết trình & Phối hợp nhóm (Rõ ràng, tương tác, trả lời câu hỏi)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Thuyết phục, phân bổ thời gian hợp lý, trả lời phản biện thấu đáo."
          },
          {
            "criterion": "Thời gian trình bày",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đảm bảo đúng thời lượng quy định, không vượt quá 3–5 phút."
          }
        ]
      },
      "estimatedMinutes": 45,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=q17s84ADGfA",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i04_art",
      "moduleId": "res_m04",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 4: Thu thập Dữ liệu & Thiết kế Bảng câu hỏi",
      "summary": "Video chọn phương pháp thu thập dữ liệu (Scribbr) + Tính kích thước mẫu (Cochran, Yamane, Hair), 4 loại thang đo, Thiết kế bảng hỏi & Đạo đức nghiên cứu.",
      "contentText": "> *\"Một bảng câu hỏi thiết kế kém sẽ tạo ra dữ liệu rác — không phần mềm thống kê nào có thể cứu vãn dữ liệu rác.\"* — **Pamela S. Schindler**\n\n## 1. Tính toán Kích thước Mẫu ($n$) chuẩn học thuật\n- **Công thức Yamane (1967)** khi **biết** quy mô tổng thể $N$ (sai số $e$, thường $e = 0.05$):\n$$n = \\frac{N}{1 + N \\cdot e^2}$$\n- **Công thức Cochran (1977)** khi **không biết** quy mô tổng thể $N$ (độ tin cậy $95\\% \\Rightarrow Z = 1.96$, $p = 0.5$, sai số $e = 0.05$):\n$$n = \\frac{Z^2 \\cdot p(1-p)}{e^2}$$\n- **Quy tắc kinh nghiệm cho EFA & Hồi quy**:\n  - **EFA (Hair et al., 2019)**: $n \\ge 5 \\times \\text{số biến quan sát}$ (và tối thiểu $n \\ge 100$).\n  - **Hồi quy đa biến (Tabachnick & Fidell, 2007)**: $n \\ge 50 + 8m$ (với $m$ là số biến độc lập).\n\n## 2. Bốn cấp độ Thang đo (*Measurement Scales*)\n| Thang đo | Bản chất | Ví dụ trong khảo sát | Phép toán thống kê phù hợp |\n| :--- | :--- | :--- | :--- |\n| **Định danh** (*Nominal*) | Phân loại, không có thứ tự | Giới tính, Nghề nghiệp, Sàn TMĐT hay dùng | Tần số, Tỷ lệ %, Mode, Chi-square |\n| **Thứ bậc** (*Ordinal*) | Có thứ tự nhưng khoảng cách không đều | Mức thu nhập theo khoảng, Xếp hạng 1–2–3 | Trung vị (*Median*), Tứ phân vị |\n| **Khoảng** (*Interval*) | Khoảng cách đều, không có số 0 tuyệt đối | Thang **Likert 5 mức** (1: Hoàn toàn không đồng ý → 5: Hoàn toàn đồng ý) | Trung bình (*Mean*), Độ lệch chuẩn, EFA, Hồi quy |\n| **Tỷ lệ** (*Ratio*) | Có số 0 tuyệt đối (so sánh gấp mấy lần) | Doanh thu (VNĐ), Số đơn hàng/tháng, Tuổi | Mọi phép thống kê tham số |\n\n## 3. Nguyên tắc Thiết kế Bảng câu hỏi & Đạo đức Điều tra\n- **Trật tự câu hỏi (*Funnel Approach*)**: Lời giới thiệu & cam kết bảo mật → Câu hỏi gạn lọc (*Screening*) → Câu hỏi tổng quát dễ trả lời → Các biến quan sát Likert chính → Thông tin nhân khẩu học (để cuối để tránh ngại ngùng).\n- **Tránh 3 lỗi đặt câu hỏi chết người**:\n  - **Câu hỏi kép (*Double-barreled*)**: *\"Ứng dụng có giao diện đẹp VÀ tốc độ nhanh không?\"* (phải tách làm 2 câu).\n  - **Câu hỏi dẫn dắt (*Leading*)**: *\"Bạn có đồng ý rằng dịch vụ tuyệt vời của hãng X rất đáng tiền không?\"*\n  - **Thuật ngữ quá hàn lâm**: Người trả lời không hiểu khái niệm chuyên ngành.\n- **Khảo sát thử (*Pilot Test*)**: Thử trên 15–30 đáp viên trước khi phát rộng rãi.\n- **Đạo đức nghiên cứu (*Research Ethics*)**: Tự nguyện tham gia (*Informed Consent*), bảo mật danh tính, không bịa đặt/chỉnh sửa dữ liệu (*Fabrication / Falsification*).\n\n> [!EXAMPLE] Ví dụ tính Kích thước Mẫu bằng công thức Cochran & Hair\n> 1. **Cochran** ($Z = 1.96, p = 0.5, e = 0.05$): $n = \\frac{1.96^2 \\times 0.5 \\times 0.5}{0.05^2} = \\frac{0.9604}{0.0025} = 384.16 \\Rightarrow$ chọn **$n = 385$** người.\n> 2. **Hair et al.** cho mô hình có $5$ nhân tố, mỗi nhân tố $4$ biến quan sát (tổng $20$ biến) + $4$ biến phụ thuộc = $24$ biến quan sát $\\Rightarrow n \\ge 5 \\times 24 = 120$ (nên thu $150\\text{–}200$ phiếu để trừ phiếu lỗi).\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Khi thu thập khảo sát online qua Google Forms, hãy chèn **1 câu kiểm tra sự tập trung (*Attention Check*)** như *\"Vui lòng chọn mức 4 – Đồng ý ở câu này để xác nhận bạn đang đọc kỹ\"* nhằm loại bỏ các phiếu trả lời bừa bãi trước khi đưa vào SPSS.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Rất nhiều sinh viên gộp 2 ý trong 1 câu hỏi Likert (lỗi *Double-barreled*) hoặc đặt câu hỏi thu nhập nhạy cảm ngay đầu bảng hỏi khiến tỷ lệ bỏ dở (*drop-out rate*) tăng vọt.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Giáo trình gốc: [Social Science Research (Bhattacherjee, CC-BY 3.0)](https://digitalcommons.usf.edu/oa_textbooks/3/) — *Chapter 6, 9 & 16 (Measurement of Constructs; Survey Research; Research Ethics)*.\n- Bổ trợ thống kê: [LibreTexts Statistics](https://stats.libretexts.org/).",
      "config": {},
      "estimatedMinutes": 22,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i04_fc",
      "moduleId": "res_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Kích thước Mẫu & Bảng câu hỏi (6 thẻ)",
      "summary": "Ghi nhớ công thức Yamane, Cochran, Hair, 4 loại thang đo và các lỗi thiết kế bảng hỏi.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "res_fc04_1",
            "front": "Công thức Cochran (1977) tính cỡ mẫu khi không biết N?",
            "back": "n = Z²·p(1-p) / e². Với độ tin cậy 95% (Z = 1.96), p = 0.5, e = 0.05 → n ≈ 385."
          },
          {
            "id": "res_fc04_2",
            "front": "Quy tắc cỡ mẫu tối thiểu cho EFA của Hair et al.?",
            "back": "Tỷ lệ tối thiểu 5 quan sát cho 1 biến đo lường (n ≥ 5 × số biến quan sát) và tối thiểu tuyệt đối n ≥ 100."
          },
          {
            "id": "res_fc04_3",
            "front": "Phân biệt thang đo Khoảng (Interval) và Tỷ lệ (Ratio)?",
            "back": "Cả hai có khoảng cách đều, nhưng thang Tỷ lệ có điểm 0 tuyệt đối (VD: doanh thu 0 đồng = không có doanh thu), còn thang Khoảng (Likert, độ C) không có điểm 0 tuyệt đối."
          },
          {
            "id": "res_fc04_4",
            "front": "Lỗi \"Double-barreled question\" (Câu hỏi kép) là gì?",
            "back": "Hỏi 2 nội dung khác nhau trong cùng 1 câu (VD: \"Giá rẻ và giao hàng nhanh?\") khiến người trả lời không biết chấm điểm ý nào."
          },
          {
            "id": "res_fc04_5",
            "front": "Tại sao nên đặt câu hỏi nhân khẩu học (Tuổi, Thu nhập) ở cuối bảng hỏi?",
            "back": "Để đáp viên cảm thấy thoải mái, không bị phòng thủ ngay từ đầu và giảm tỷ lệ bỏ dở giữa chừng."
          },
          {
            "id": "res_fc04_6",
            "front": "Nguyên tắc Informed Consent trong đạo đức nghiên cứu là gì?",
            "back": "Người tham gia được thông báo rõ mục đích khảo sát, cam kết bảo mật và hoàn toàn tự nguyện tham gia hoặc rút lui."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i04_quiz",
      "moduleId": "res_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Thu thập Dữ liệu & Thang đo (6 câu • 10 phút)",
      "summary": "Kiểm tra tính toán kích thước mẫu, phân biệt 4 thang đo, nhận diện lỗi bảng hỏi và đạo đức điều tra.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "res_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Theo công thức Yamane ($n = \\frac{N}{1 + N e^2}$), với tổng thể $N = 1{,}000$ doanh nghiệp và sai số $e = 0.05$, kích thước mẫu tối thiểu $n$ là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "200"
              },
              {
                "id": "b",
                "text": "286"
              },
              {
                "id": "c",
                "text": "385"
              },
              {
                "id": "d",
                "text": "500"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$n = \\frac{1000}{1 + 1000 \\times 0.0025} = \\frac{1000}{3.5} \\approx 285.7 \\Rightarrow 286$."
          },
          {
            "id": "res_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Biến \"Sàn TMĐT bạn sử dụng thường xuyên nhất (1: Shopee, 2: TikTok Shop, 3: Lazada)\" sử dụng loại thang đo nào?",
            "options": [
              {
                "id": "a",
                "text": "Thang đo Định danh (Nominal)"
              },
              {
                "id": "b",
                "text": "Thang đo Thứ bậc (Ordinal)"
              },
              {
                "id": "c",
                "text": "Thang đo Khoảng (Interval)"
              },
              {
                "id": "d",
                "text": "Thang đo Tỷ lệ (Ratio)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Các con số 1, 2, 3 chỉ dùng để gán nhãn phân loại, không mang ý nghĩa lớn hơn hay nhỏ hơn → Thang Định danh (Nominal)."
          },
          {
            "id": "res_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Câu hỏi khảo sát: *\"Nhân viên cửa hàng tư vấn nhiệt tình và không gian cửa hàng sạch sẽ\"* mắc lỗi thiết kế nào?",
            "options": [
              {
                "id": "a",
                "text": "Câu hỏi quá ngắn"
              },
              {
                "id": "b",
                "text": "Câu hỏi kép (Double-barreled question)"
              },
              {
                "id": "c",
                "text": "Thiếu thang đo tỷ lệ"
              },
              {
                "id": "d",
                "text": "Lỗi chọn mẫu thuận tiện"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu gộp 2 ý độc lập (\"tư vấn nhiệt tình\" và \"không gian sạch sẽ\"), cần tách thành 2 phát biểu riêng."
          },
          {
            "id": "res_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Mô hình nghiên cứu có 30 biến quan sát dùng để phân tích EFA. Theo quy tắc tối thiểu $5:1$ của Hair et al., cần tối thiểu bao nhiêu phiếu hợp lệ?",
            "options": [
              {
                "id": "a",
                "text": "60 phiếu"
              },
              {
                "id": "b",
                "text": "100 phiếu"
              },
              {
                "id": "c",
                "text": "150 phiếu"
              },
              {
                "id": "d",
                "text": "300 phiếu"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Kích thước mẫu tối thiểu $= 5 \\times 30 = 150$ quan sát."
          },
          {
            "id": "res_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Mục đích chính của bước Khảo sát thử (Pilot Test) trên 15–30 đáp viên trước khi khảo sát chính thức là gì?",
            "options": [
              {
                "id": "a",
                "text": "Thay thế hoàn toàn khảo sát chính thức để tiết kiệm chi phí"
              },
              {
                "id": "b",
                "text": "Phát hiện sớm câu hỏi khó hiểu, mơ hồ, lỗi kỹ thuật form và kiểm tra sơ bộ độ tin cậy thang đo"
              },
              {
                "id": "c",
                "text": "Tăng giá trị R-squared của mô hình hồi quy"
              },
              {
                "id": "d",
                "text": "Loại bỏ các đáp viên có ý kiến tiêu cực"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Pilot Test giúp tinh chỉnh câu chữ, luồng câu hỏi và phát hiện lỗi trước khi triển khai diện rộng."
          },
          {
            "id": "res_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Hành vi tự ý nhân bản 50 phiếu khảo sát cho đủ cỡ mẫu $n = 200$ vi phạm nguyên tắc đạo đức nghiên cứu nào?",
            "options": [
              {
                "id": "a",
                "text": "Tôn trọng quyền riêng tư"
              },
              {
                "id": "b",
                "text": "Bịa đặt dữ liệu (Data Fabrication) — vi phạm nghiêm trọng tính trung thực khoa học"
              },
              {
                "id": "c",
                "text": "Thiếu câu hỏi gạn lọc"
              },
              {
                "id": "d",
                "text": "Vi phạm định dạng APA 7"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tự tạo hoặc nhân bản dữ liệu không có thật là hành vi bịa đặt dữ liệu (Fabrication), bị nghiêm cấm tuyệt đối trong nghiên cứu khoa học."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=hZOvwaCfecM",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i05_art",
      "moduleId": "res_m05",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 5: Nhập, Xử lý Dữ liệu, Cronbach’s Alpha & EFA",
      "summary": "Video SPSS Cronbach’s Alpha & EFA + Làm sạch dữ liệu, Thống kê mô tả, Kiểm định độ tin cậy thang đo và Phân tích Nhân tố Khám phá (EFA).",
      "contentText": "> *\"Trước khi chạy hồi quy, bạn phải chứng minh thước đo của mình đáng tin cậy và thực sự đo đúng khái niệm cần đo.\"* — **Joseph F. Hair et al.**\n\n## 1. Làm sạch Dữ liệu & Phân tích Khám phá (EDA)\n- **Mã hóa dữ liệu (*Coding*)**: Quy ước số nhất quán (VD: Likert 1–5; đảo ngược điểm cho câu hỏi phủ định *Reverse-coded items* bằng công thức $X_{\\text{new}} = 6 - X_{\\text{old}}$ với thang 5 mức).\n- **Sàng lọc phiếu lỗi**: Loại bỏ phiếu thiếu nhiều dữ liệu (*Missing values*) hoặc trả lời 1 đáp án duy nhất cho toàn bảng (*Straight-lining* — độ lệch chuẩn bằng $0$).\n- **Thống kê mô tả**:\n  - Biến định tính (Giới tính, Học vấn): dùng bảng **Tần số (*Frequency*)** và **Tỷ lệ %**.\n  - Biến định lượng (Likert, Thu nhập): dùng **Trung bình (*Mean*)**, **Độ lệch chuẩn (*SD*)**, Min, Max.\n\n## 2. Kiểm định Độ tin cậy Thang đo — Cronbach’s Alpha\nCông thức chuẩn hóa của hệ số tin cậy nội tại:\n$$\\alpha = \\frac{k}{k-1}\\left(1 - \\frac{\\sum_{i=1}^{k} s_i^2}{s_T^2}\\right)$$\nTrong đó $k$ là số biến quan sát trong thang đo, $s_i^2$ là phương sai biến thứ $i$, và $s_T^2$ là phương sai tổng điểm thang đo.\n\n- **Ngưỡng đạt chuẩn trong SPSS (`Analyze → Scale → Reliability Analysis`)**:\n  - **Cronbach’s Alpha tổng $\\ge 0.70$** (tốt: $0.70\\text{–}0.95$; tối thiểu chấp nhận ở nghiên cứu khám phá mới: $\\ge 0.60$).\n  - **Tương quan biến – tổng hiệu chỉnh (*Corrected Item-Total Correlation*) $\\ge 0.30$**: Biến nào $< 0.30$ được xem là *biến rác* và cần loại bỏ rồi chạy lại.\n\n## 3. Phân tích Nhân tố Khám phá (*Exploratory Factor Analysis — EFA*)\nDùng trong SPSS (`Analyze → Dimension Reduction → Factor`) để kiểm định **giá trị hội tụ (*Convergent Validity*)** và **giá trị phân biệt (*Discriminant Validity*)** của thang đo:\n\n| Chỉ số kiểm định EFA | Ngưỡng đạt chuẩn (Hair et al., 2019) | Ý nghĩa |\n| :--- | :--- | :--- |\n| **Hệ số KMO** (*Kaiser-Meyer-Olkin*) | $0.5 \\le \\text{KMO} \\le 1.0$ (tốt khi $\\ge 0.7$) | Dữ liệu thích hợp để phân tích nhân tố |\n| **Kiểm định Bartlett** (*Sig.*) | $\\text{Sig.} < 0.05$ | Các biến quan sát có tương quan tuyến tính với nhau |\n| **Eigenvalue** | $\\ge 1.0$ | Tiêu chuẩn giữ lại nhân tố có ý nghĩa tóm tắt thông tin |\n| **Tổng phương sai trích** (*TVE*) | $\\ge 50\\%$ | Các nhân tố rút trích giải thích được $\\ge 50\\%$ biến thiên dữ liệu |\n| **Hệ số tải nhân tố** (*Factor Loading*) | $\\ge 0.50$ (với $n \\ge 100$) | Biến hội tụ tốt vào nhân tố đại diện; chênh lệch tải chéo $\\ge 0.30$ |\n\n> [!EXAMPLE] Ví dụ Đọc kết quả SPSS Cronbach’s Alpha & EFA\n> Thang đo **Niềm tin (NT)** gồm 4 biến `NT1, NT2, NT3, NT4` có kết quả SPSS:\n> - $\\alpha = 0.842$, nhưng `NT4` có *Corrected Item-Total Correlation* $= 0.215 < 0.30$ và *Cronbach’s Alpha if Item Deleted* $= 0.891$.\n> - **Quyết định**: Loại biến `NT4` và chạy lại Cronbach’s Alpha với 3 biến `NT1, NT2, NT3` $\\Rightarrow \\alpha = 0.891$ (đạt rất tốt), sau đó đưa cả 3 biến vào bước chạy EFA.\n\n> [!TIP] Góc nhìn Thực hành SPSS\n> Trong EFA cho nghiên cứu kinh doanh: nếu dùng phép trích **Principal Component Analysis** với phép xoay **Varimax** (hoặc **Principal Axis Factoring** với **Promax** khi chuẩn bị chạy CFA/SEM), hãy chạy EFA riêng cho nhóm **biến độc lập** và chạy riêng cho **biến phụ thuộc**, sau đó mới tạo biến đại diện (Mean) để chạy hồi quy.\n\n> [!WARNING] Lỗi hay gặp khi chạy SPSS\n> Rất nhiều sinh viên thấy `Cronbach’s Alpha if Item Deleted` hơi cao hơn Alpha hiện tại (VD: $0.82$ vs $0.81$) liền vội xóa biến dù *Corrected Item-Total Correlation* của biến đó vẫn đạt $0.65$! Chỉ loại biến khi tương quan biến–tổng $< 0.30$ hoặc Alpha tổng chưa đạt chuẩn.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Giáo trình gốc: [Social Science Research (Bhattacherjee, CC-BY 3.0)](https://digitalcommons.usf.edu/oa_textbooks/3/) — *Chapter 7 & Chapter 14 (Scale Reliability and Validity; Quantitative Analysis)*.\n- Bổ trợ SPSS: [Quick Guide to Exploratory Factor Analysis in SPSS](https://www.youtube.com/watch?v=Bo9t8TOw1hE&vl=en).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i05_fc",
      "moduleId": "res_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Cronbach’s Alpha & EFA (6 thẻ)",
      "summary": "Ghi nhớ các ngưỡng kiểm định bắt buộc trong SPSS: Alpha, Item-Total, KMO, Bartlett, Eigenvalue, TVE và Factor Loading.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "res_fc05_1",
            "front": "Ngưỡng chấp nhận của Cronbach’s Alpha & Corrected Item-Total Correlation?",
            "back": "Cronbach’s Alpha tổng ≥ 0.70 (khám phá mới ≥ 0.60) và hệ số tương quan biến–tổng hiệu chỉnh (Corrected Item-Total Correlation) ≥ 0.30."
          },
          {
            "id": "res_fc05_2",
            "front": "Hệ số KMO trong EFA phải nằm trong khoảng nào?",
            "back": "0.5 ≤ KMO ≤ 1.0 (càng gần 1 càng tốt; KMO < 0.5 thì dữ liệu không phù hợp chạy EFA)."
          },
          {
            "id": "res_fc05_3",
            "front": "Kiểm định Bartlett trong EFA cần giá trị Sig. bằng bao nhiêu?",
            "back": "Sig. < 0.05 (bác bỏ giả thuyết H0 rằng các biến quan sát không tương quan với nhau trong tổng thể)."
          },
          {
            "id": "res_fc05_4",
            "front": "Ngưỡng Eigenvalue và Tổng phương sai trích (TVE) trong EFA?",
            "back": "Eigenvalue ≥ 1.0 (dừng trích nhân tố) và Tổng phương sai trích (Cumulative %) ≥ 50%."
          },
          {
            "id": "res_fc05_5",
            "front": "Hệ số tải nhân tố (Factor Loading) chuẩn tối thiểu là bao nhiêu?",
            "back": "Factor Loading ≥ 0.50 (với cỡ mẫu phổ biến 100–300); nếu biến tải lên 2 nhân tố cùng lúc, chênh lệch phải ≥ 0.30."
          },
          {
            "id": "res_fc05_6",
            "front": "Xử lý câu hỏi ngược chiều (Reverse-coded item) trên thang Likert 5 mức như thế nào?",
            "back": "Quy đổi điểm bằng công thức X_mới = 6 − X_cũ (1↔5, 2↔4, 3 giữ nguyên) trước khi chạy Cronbach’s Alpha và EFA."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i05_quiz",
      "moduleId": "res_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Xử lý Dữ liệu, Cronbach’s Alpha & EFA (6 câu • 10 phút)",
      "summary": "Kiểm tra cách đọc bảng SPSS cho thống kê mô tả, Cronbach’s Alpha và Phân tích Nhân tố Khám phá (EFA).",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "res_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Khi kiểm định Cronbach’s Alpha cho 5 biến quan sát, biến `CL5` có `Corrected Item-Total Correlation = 0.18`. Cần xử lý thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Giữ nguyên vì 0.18 > 0"
              },
              {
                "id": "b",
                "text": "Loại bỏ biến CL5 vì nhỏ hơn ngưỡng 0.30 rồi chạy lại Cronbach’s Alpha"
              },
              {
                "id": "c",
                "text": "Nhân đôi điểm số của biến CL5"
              },
              {
                "id": "d",
                "text": "Đưa thẳng vào chạy hồi quy không cần chạy EFA"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Biến có tương quan biến–tổng hiệu chỉnh < 0.30 là biến không đóng góp vào độ tin cậy thang đo, cần loại bỏ và chạy lại."
          },
          {
            "id": "res_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Kết quả EFA cho `KMO = 0.845` và `Bartlett’s Test Sig. = 0.000`. Nhận định nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Dữ liệu không phù hợp để chạy EFA"
              },
              {
                "id": "b",
                "text": "Dữ liệu rất thích hợp cho phân tích EFA và các biến quan sát có tương quan có ý nghĩa thống kê"
              },
              {
                "id": "c",
                "text": "Mô hình bị đa cộng tuyến nghiêm trọng"
              },
              {
                "id": "d",
                "text": "Cần tăng cỡ mẫu lên gấp đôi ngay lập tức"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "KMO = 0.845 (nằm trong [0.5, 1], mức rất tốt) và Sig. < 0.05 chứng tỏ dữ liệu đạt điều kiện chạy EFA."
          },
          {
            "id": "res_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Trong EFA, tiêu chuẩn Tổng phương sai trích (Total Variance Explained — TVE) cần đạt tối thiểu bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "≥ 20%"
              },
              {
                "id": "b",
                "text": "≥ 30%"
              },
              {
                "id": "c",
                "text": "≥ 50%"
              },
              {
                "id": "d",
                "text": "≥ 95%"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Theo Hair et al., tổng phương sai trích cần đạt ≥ 50% để các nhân tố rút trích giải thích đủ biến thiên của dữ liệu."
          },
          {
            "id": "res_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Một câu hỏi mang nghĩa phủ định trên thang Likert 5 mức được đáp viên chọn mức `2`. Sau khi đảo ngược thang đo (*Reverse coding*), giá trị mới là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "1"
              },
              {
                "id": "b",
                "text": "3"
              },
              {
                "id": "c",
                "text": "4"
              },
              {
                "id": "d",
                "text": "5"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Công thức đảo thang 5 mức: $6 - 2 = 4$."
          },
          {
            "id": "res_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Biến quan sát `QT3` tải đồng thời lên Nhân tố 1 (`0.54`) và Nhân tố 2 (`0.51`). Vấn đề xảy ra là gì?",
            "options": [
              {
                "id": "a",
                "text": "Đạt giá trị phân biệt rất tốt"
              },
              {
                "id": "b",
                "text": "Biến bị tải chéo (Cross-loading) với chênh lệch chỉ 0.03 < 0.30, cần xem xét loại bỏ"
              },
              {
                "id": "c",
                "text": "Cần đổi sang thang đo định danh"
              },
              {
                "id": "d",
                "text": "Lỗi sai số chuẩn của hồi quy"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chênh lệch hệ số tải giữa 2 nhân tố nhỏ hơn 0.30 vi phạm giá trị phân biệt (Cross-loading), cần cân nhắc loại bỏ."
          },
          {
            "id": "res_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Phép thống kê mô tả nào phù hợp nhất để báo cáo biến \"Giới tính\" và \"Khu vực sinh sống\" của mẫu khảo sát?",
            "options": [
              {
                "id": "a",
                "text": "Trung bình (Mean) và Độ lệch chuẩn (SD)"
              },
              {
                "id": "b",
                "text": "Tần số (Frequency) và Tỷ lệ phần trăm (%)"
              },
              {
                "id": "c",
                "text": "Hệ số hồi quy Beta chuẩn hóa"
              },
              {
                "id": "d",
                "text": "Kiểm định Durbin-Watson"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Biến định danh/định tính được mô tả bằng bảng Tần số (Frequency) và Tỷ lệ %."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=nk2CQITm_eo",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i06_art",
      "moduleId": "res_m06",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 6: Phân tích Dữ liệu Hồi quy & Kiểm định Giả thiết",
      "summary": "Video StatQuest Linear Regression + Mô hình OLS, R² hiệu chỉnh, F-test, t-test, Đa cộng tuyến (VIF), Tự tương quan (Durbin-Watson), Phương sai thay đổi & Trình bày bảng.",
      "contentText": "> *\"Tất cả các mô hình đều sai, nhưng một số mô hình rất hữu ích — miễn là bạn kiểm định chặt chẽ các giả thiết của chúng.\"* — **George E. P. Box**\n\n## 1. Mô hình Hồi quy Tuyến tính Bội (*Multiple Linear Regression — OLS*)\nPhương trình hồi quy tổng thể mô tả tác động đồng thời của $k$ biến độc lập lên biến phụ thuộc $Y$:\n$$Y = \\beta_0 + \\beta_1 X_1 + \\beta_2 X_2 + \\dots + \\beta_k X_k + \\varepsilon$$\n- **Kiểm định độ phù hợp tổng thể của mô hình**:\n  - **Hệ số xác định hiệu chỉnh (*Adjusted $R^2$*)**: Cho biết tỷ lệ % biến thiên của $Y$ được giải thích bởi các biến độc lập trong mô hình (phạt khi thêm biến không hữu ích).\n  - **Kiểm định $F$ (bảng ANOVA)**: Nếu $\\text{Sig. } F < 0.05 \\Rightarrow$ mô hình hồi quy phù hợp với tập dữ liệu thực tế.\n- **Kiểm định từng giả thuyết ($t$-test)**:\n  - Nếu $\\text{Sig. } t < 0.05 \\Rightarrow$ biến $X_j$ có tác động có ý nghĩa thống kê lên $Y$ ở mức ý nghĩa $5\\%$.\n  - So sánh mức độ tác động mạnh/yếu giữa các biến độc lập bằng trị tuyệt đối **Hệ số hồi quy chuẩn hóa (*Standardized Beta* — $|\\beta^*|$)**.\n\n## 2. Kiểm định 3 Vi phạm Giả thiết Hồi quy Cổ điển\n| Vi phạm giả thiết | Công cụ kiểm định trong SPSS | Ngưỡng đạt (Không vi phạm) | Hướng khắc phục nếu vi phạm |\n| :--- | :--- | :--- | :--- |\n| **Đa cộng tuyến** (*Multicollinearity*) | Hệ số phóng đại phương sai **VIF** | $\\text{VIF} < 2$ (rất tốt) hoặc $\\text{VIF} < 5$ (Hair et al.) | Loại biến tương quan quá cao hoặc gộp biến |\n| **Tự tương quan bậc 1** (*Autocorrelation*) | Chỉ số **Durbin-Watson ($d$)** | $1.5 \\le d \\le 2.5$ (lý tưởng gần $2.0$) | Bổ sung biến trễ / dùng sai số chuẩn HAC |\n| **Phương sai sai số thay đổi** (*Heteroskedasticity*) | Đồ thị **Scatterplot** (`ZRESID` vs `ZPRED`) hoặc kiểm định **Spearman** giữa $|\\text{RES}|$ và $X_j$ | Điểm phân tán ngẫu nhiên quanh đường $0$; $\\text{Sig. Spearman} > 0.05$ | Dùng hồi quy vững (*Robust Standard Errors*) hoặc chuyển đổi logarit |\n\n## 3. Trình bày Kết quả Hồi quy Chuẩn Khoa học\n- **Dạng bảng chuẩn APA**: Gồm các cột *Biến độc lập*, *Hệ số chưa chuẩn hóa ($B$)*, *Sai số chuẩn ($SE$)*, *Hệ số chuẩn hóa ($\\beta$)*, *Giá trị $t$*, *$p$-value (Sig.)*, *VIF* và ghi chú $R^2$, Adjusted $R^2$, $F$, Durbin-Watson ở chân bảng.\n- **Dạng phương trình chuẩn hóa**: Chỉ đưa các biến có $\\text{Sig.} < 0.05$ vào phương trình kết luận để xếp hạng ưu tiên hàm ý quản trị.\n\n> [!EXAMPLE] Ví dụ Đọc & Viết phương trình Hồi quy Chuẩn hóa\n> Chạy SPSS phân tích **Ý định mua hàng ($YD$)** theo 3 nhân tố đạt kết quả:\n> - Adjusted $R^2 = 0.542$, ANOVA $\\text{Sig. } F = 0.000$, $\\text{Durbin-Watson} = 1.94$, mọi $\\text{VIF} < 1.8$.\n> - **Niềm tin ($NT$)**: $\\beta^* = 0.420$ ($\\text{Sig.} = 0.000$); **Giá trị cảm nhận ($GT$)**: $\\beta^* = 0.285$ ($\\text{Sig.} = 0.002$); **Ảnh hưởng xã hội ($XH$)**: $\\beta^* = 0.064$ ($\\text{Sig.} = 0.340 > 0.05$).\n> - **Kết luận**: Mô hình giải thích **$54.2\\%$** biến thiên của $YD$. Chấp nhận $H_1 (NT)$ và $H_2 (GT)$, bác bỏ $H_3 (XH)$. Phương trình chuẩn hóa: $$YD = 0.420 \\cdot NT + 0.285 \\cdot GT$$\n> - **Hàm ý quản trị**: Doanh nghiệp cần ưu tiên xây dựng **Niềm tin** (tác động mạnh nhất: $0.420$) trước rồi đến **Giá trị cảm nhận** ($0.285$).\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Đừng buồn nếu một giả thuyết bị bác bỏ ($\\text{Sig.} > 0.05$)! Trong nghiên cứu khoa học trung thực, một giả thuyết không có ý nghĩa thống kê vẫn mang giá trị phát hiện thực tiễn nếu bạn lý giải thấu đáo nguyên nhân từ đặc thù thị trường Việt Nam.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Hay nhầm dùng hệ số **chưa chuẩn hóa ($B$)** để so sánh biến nào tác động mạnh nhất. Khi các biến có đơn vị hoặc độ phân tán khác nhau, bắt buộc phải dùng **Hệ số chuẩn hóa (*Standardized Beta* — $|\\beta^*|$)** để xếp hạng mức độ tác động.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Giáo trình gốc: [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e) — *Chapter 12 (Linear Regression and Correlation)*.\n- Bổ trợ trực quan: [LibreTexts Statistics — Multiple Regression](https://stats.libretexts.org/).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i06_fc",
      "moduleId": "res_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Hồi quy & Kiểm định Giả thiết (6 thẻ)",
      "summary": "Khắc sâu Adjusted R², F-test, Standardized Beta, VIF, Durbin-Watson và kiểm định phương sai thay đổi.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "res_fc06_1",
            "front": "Hệ số Adjusted R² = 0.625 có ý nghĩa gì?",
            "back": "Các biến độc lập trong mô hình giải thích được 62.5% sự biến thiên của biến phụ thuộc; 37.5% còn lại do biến ngoài mô hình và sai số ngẫu nhiên."
          },
          {
            "id": "res_fc06_2",
            "front": "Dùng hệ số nào để so sánh mức độ tác động mạnh/yếu giữa các biến độc lập?",
            "back": "Trị tuyệt đối Hệ số hồi quy chuẩn hóa (Standardized Coefficients Beta — |β*|). Biến có |β*| lớn nhất tác động mạnh nhất."
          },
          {
            "id": "res_fc06_3",
            "front": "Hiện tượng Đa cộng tuyến (Multicollinearity) được phát hiện bằng chỉ số nào?",
            "back": "Hệ số phóng đại phương sai VIF (Variance Inflation Factor). Thông thường VIF < 2 (hoặc < 5) là không có đa cộng tuyến nghiêm trọng."
          },
          {
            "id": "res_fc06_4",
            "front": "Khoảng giá trị lý tưởng của Durbin-Watson để kết luận không có tự tương quan bậc 1?",
            "back": "1.5 ≤ Durbin-Watson ≤ 2.5 (càng gần 2.0 càng tốt)."
          },
          {
            "id": "res_fc06_5",
            "front": "Trong kiểm định giả thuyết (t-test) ở mức ý nghĩa 5%, khi nào chấp nhận giả thuyết?",
            "back": "Khi giá trị Sig. (p-value) < 0.05 và dấu của hệ số hồi quy (+ hoặc −) khớp với chiều hướng giả thuyết đề xuất."
          },
          {
            "id": "res_fc06_6",
            "front": "Kiểm tra Phương sai sai số thay đổi (Heteroskedasticity) trong SPSS bằng cách nào?",
            "back": "Quan sát biểu đồ Scatterplot (ZRESID theo ZPRED) phân tán ngẫu nhiên quanh đường 0, không tạo hình phễu; hoặc kiểm định tương quan Spearman giữa |phần dư| và biến độc lập có Sig. > 0.05."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i06_quiz",
      "moduleId": "res_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Phân tích Hồi quy & Giả thiết OLS (6 câu • 10 phút)",
      "summary": "Kiểm tra đọc bảng ANOVA, Coefficients, VIF, Durbin-Watson và viết phương trình hồi quy chuẩn hóa.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "res_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong bảng Model Summary của SPSS, tại sao nên báo cáo **Adjusted $R^2$** thay vì chỉ dùng $R^2$ khi chạy hồi quy đa biến?",
            "options": [
              {
                "id": "a",
                "text": "Vì Adjusted R² luôn lớn hơn R²"
              },
              {
                "id": "b",
                "text": "Vì Adjusted R² có điều chỉnh theo bậc tự do, tránh việc R² tăng giả tạo khi thêm biến không có ý nghĩa"
              },
              {
                "id": "c",
                "text": "Vì Adjusted R² thay thế cho kiểm định VIF"
              },
              {
                "id": "d",
                "text": "Vì R² không dùng được cho dữ liệu Likert"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "R² luôn tăng khi thêm biến mới dù biến đó vô nghĩa; Adjusted R² phạt việc thêm biến thừa nên phản ánh trung thực hơn độ phù hợp mô hình."
          },
          {
            "id": "res_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Kết quả hồi quy cho 3 biến đều có `Sig. < 0.01`: $X_1 (\\beta^* = 0.35)$, $X_2 (\\beta^* = -0.48)$, $X_3 (\\beta^* = 0.22)$. Biến nào có cường độ tác động mạnh nhất lên $Y$?",
            "options": [
              {
                "id": "a",
                "text": "$X_1$"
              },
              {
                "id": "b",
                "text": "$X_2$"
              },
              {
                "id": "c",
                "text": "$X_3$"
              },
              {
                "id": "d",
                "text": "Không thể so sánh vì $X_2$ mang dấu âm"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "So sánh cường độ tác động dựa vào trị tuyệt đối $|\\beta^*|$: $|-0.48| = 0.48 > 0.35 > 0.22$, nên $X_2$ tác động mạnh nhất (theo chiều ngược lại)."
          },
          {
            "id": "res_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Biến độc lập $X_4$ có `VIF = 12.6`. Điều này cảnh báo vi phạm giả thiết nào?",
            "options": [
              {
                "id": "a",
                "text": "Tự tương quan bậc 1"
              },
              {
                "id": "b",
                "text": "Đa cộng tuyến nghiêm trọng (Severe Multicollinearity)"
              },
              {
                "id": "c",
                "text": "Phân phối không chuẩn của biến phụ thuộc"
              },
              {
                "id": "d",
                "text": "Thiếu cỡ mẫu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "VIF > 10 (thậm chí > 5) cho thấy biến độc lập tương quan tuyến tính rất mạnh với các biến độc lập khác (Đa cộng tuyến)."
          },
          {
            "id": "res_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Giá trị `Durbin-Watson = 1.98` trong bảng Model Summary cho thấy điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Mô hình bị tự tương quan dương nghiêm trọng"
              },
              {
                "id": "b",
                "text": "Mô hình không vi phạm giả thiết tự tương quan bậc 1 (nằm đẹp trong khoảng 1.5–2.5)"
              },
              {
                "id": "c",
                "text": "Mô hình bị phương sai sai số thay đổi"
              },
              {
                "id": "d",
                "text": "Biến phụ thuộc giải thích được 19.8% phương sai"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Durbin-Watson gần 2.0 (trong khoảng 1.5–2.5) chứng tỏ các phần dư độc lập nhau, không có tự tương quan bậc 1."
          },
          {
            "id": "res_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Giả thuyết $H_2$ phát biểu \"Rủi ro cảm nhận tác động ngược chiều đến Ý định mua\". Kết quả SPSS cho $\\beta^* = -0.31$, `Sig. = 0.004`. Kết luận nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Bác bỏ $H_2$ vì hệ số mang dấu âm"
              },
              {
                "id": "b",
                "text": "Chấp nhận $H_2$ ở mức ý nghĩa 5% (và 1%)"
              },
              {
                "id": "c",
                "text": "Không đủ dữ kiện kết luận"
              },
              {
                "id": "d",
                "text": "Phải đổi dấu hệ số thành dương"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Sig. = 0.004 < 0.05 và dấu âm khớp đúng dự đoán \"tác động ngược chiều\" của $H_2$ → Chấp nhận $H_2$."
          },
          {
            "id": "res_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Trên biểu đồ Scatterplot giữa phần dư chuẩn hóa (`ZRESID`) và giá trị dự báo chuẩn hóa (`ZPRED`), các điểm loe rộng dần theo hình cái phễu. Đây là dấu hiệu của hiện tượng nào?",
            "options": [
              {
                "id": "a",
                "text": "Đa cộng tuyến"
              },
              {
                "id": "b",
                "text": "Phương sai sai số thay đổi (Heteroskedasticity)"
              },
              {
                "id": "c",
                "text": "Mẫu quá lớn"
              },
              {
                "id": "d",
                "text": "Cronbach’s Alpha thấp"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phần dư phình to dần theo hình phễu chứng tỏ phương sai sai số không đồng nhất (Heteroskedasticity)."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=c0e9DKDxUYU",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i07_art",
      "moduleId": "res_m07",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 7: Viết Báo cáo NCKH (Chuẩn APA 7) & Thực hành Phòng máy",
      "summary": "Video APA 7 (Scribbr) + Cấu trúc IMRaD, Viết Abstract, Trình bày bảng biểu, Trích dẫn APA 7, Kiểm soát đạo văn & Hoàn thiện tiểu luận.",
      "contentText": "> *\"Một nghiên cứu khoa học chưa thực sự hoàn thành cho đến khi kết quả của nó được viết lại rõ ràng, trung thực và có thể kiểm chứng.\"* — **Nguyễn Văn Tuấn**\n\n## 1. Cấu trúc Chuẩn Quốc tế IMRaD của Báo cáo Nghiên cứu\n- **Tóm tắt (*Abstract* — 150–250 từ)**: Tóm gọn 5 ý trong 1 đoạn mạch lạc: *Bối cảnh → Mục tiêu → Phương pháp & Cỡ mẫu → Kết quả chính (kèm con số) → Hàm ý quản trị* + 3–5 từ khóa (*Keywords*).\n- **I — Introduction (*Giới thiệu*)**: Lý do thực tiễn, khoảng trống nghiên cứu, mục tiêu & đóng góp.\n- **M — Methods (*Phương pháp nghiên cứu*)**: Cơ sở lý thuyết, mô hình/giả thuyết, thang đo, mẫu và công cụ phân tích.\n- **R — Results (*Kết quả nghiên cứu*)**: Thống kê mô tả, Cronbach’s Alpha, EFA, Hồi quy & kiểm định giả thuyết.\n- **aD — Discussion & Conclusion (*Thảo luận & Kết luận*)**: Đối chiếu với nghiên cứu trước, hàm ý quản trị gắn đúng thứ tự $\\beta^*$, hạn chế của đề tài và hướng nghiên cứu tiếp theo.\n\n## 2. Quy tắc Trích dẫn & Tài liệu Tham khảo Chuẩn APA 7\n| Tình huống trích dẫn | Trích dẫn trong bài (*In-text*) | Danh mục Tài liệu Tham khảo (*References*) |\n| :--- | :--- | :--- |\n| **1 tác giả** | `(Mankiw, 2022)` hoặc `Mankiw (2022)` | `Mankiw, N. G. (2022). *Principles of economics* (9th ed.). Cengage.` |\n| **2 tác giả** | `(Bougie & Sekaran, 2020)` | Dùng dấu `&` trong ngoặc và trong danh mục; dùng chữ `và` / `and` ngoài ngoặc |\n| **Từ 3 tác giả trở lên** | `(Hair et al., 2019)` ngay từ lần đầu | Liệt kê đến 20 tác giả trong danh mục tham khảo |\n| **Bài báo khoa học** | `(Davis, 1989)` | Có số tập (*in nghiêng*), số kỳ, số trang và đường link `https://doi.org/...` |\n\n## 3. Quy tắc Trình bày Bảng biểu & Kiểm soát Đạo văn\n- **Bảng biểu chuẩn APA 7**: Số thứ tự (`Bảng 1`), tên bảng *in nghiêng* nằm **phía trên bảng**, **chỉ dùng đường kẻ ngang** (không kẻ lưới dọc rườm rà), ghi rõ *Nguồn* và ghi chú ký hiệu (`*p < .05, **p < .01`) ở chân bảng.\n- **Kiểm soát đạo văn (*Plagiarism Check*)**:\n  - Diễn giải lại bằng văn phong của mình (*Paraphrasing*) kèm trích dẫn nguồn đầy đủ.\n  - Dùng dấu ngoặc kép `\"...\"` kèm số trang nếu trích dẫn nguyên văn.\n  - Tuyệt đối không dùng AI bịa nguồn tài liệu không tồn tại (*Fake Citations*) — mọi tài liệu trong danh mục phải có thật và khớp 1–1 với trích dẫn trong bài.\n\n> [!EXAMPLE] Checklist 5 bước Kiểm tra Cuối cùng trước khi Nộp Tiểu luận (Phòng máy)\n> 1. **Khớp mục tiêu – kết quả**: Mỗi mục tiêu ở Chương 1 đều có bằng chứng trả lời ở Chương 4 & 5.\n> 2. **Khớp bảng biểu – số liệu SPSS**: Con số trong bảng Word khớp 100% với file output SPSS đính kèm phụ lục.\n> 3. **Khớp trích dẫn 1–1**: Mọi tác giả nhắc trong bài đều có trong *Tài liệu tham khảo* (và ngược lại), xếp theo thứ tự A–Z.\n> 4. **Thống nhất định dạng**: Font Times New Roman 13pt, giãn dòng 1.5, căn đều 2 bên, đánh số trang và Mục lục tự động.\n> 5. **Tỷ lệ trùng lặp**: Rà soát đạo văn dưới ngưỡng quy định của Trường.\n\n> [!TIP] Công cụ Thực hành Phòng máy\n> Kết hợp **Zotero** ([zotero.org](https://www.zotero.org/)) + hướng dẫn [How to Write a Clear & Concise Abstract (Scribbr)](https://www.youtube.com/watch?v=lbCh94nJqIo) để hoàn thiện phần Tóm tắt và Danh mục tài liệu tham khảo chuẩn APA 7 chỉ trong vài phút.\n\n> [!WARNING] Lỗi hay gặp khi nộp Tiểu luận\n> Rất nhiều sinh viên copy thẳng bảng kết quả thô từ màn hình SPSS dán vào Word (chứa nhiều cột thừa tiếng Anh, lưới dày đặc) thay vì biên tập lại thành bảng khoa học gọn gàng chuẩn APA 7 — khiến mất điểm nặng ở tiêu chí Hình thức trình bày (`RUB019b`).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Chuẩn trích dẫn chính thức: [APA Style 7th Edition](https://apastyle.apa.org/).\n- Giáo trình gốc: [Social Science Research (Bhattacherjee, CC-BY 3.0)](https://digitalcommons.usf.edu/oa_textbooks/3/) — *Chapter 15 & Chapter 16*.\n- Video viết Tóm tắt: [How to Write a Clear & Concise Abstract (Scribbr)](https://www.youtube.com/watch?v=lbCh94nJqIo).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i07_fc",
      "moduleId": "res_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 7: Viết Báo cáo NCKH & Chuẩn APA 7 (6 thẻ)",
      "summary": "Ghi nhớ cấu trúc IMRaD, cách viết Abstract, quy tắc APA 7 cho 3+ tác giả, định dạng bảng và chống đạo văn.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "res_fc07_1",
            "front": "Cấu trúc IMRaD của một bài báo/báo cáo nghiên cứu khoa học gồm 4 phần nào?",
            "back": "Introduction (Giới thiệu), Methods (Phương pháp), Results (Kết quả), and Discussion (Thảo luận & Kết luận)."
          },
          {
            "id": "res_fc07_2",
            "front": "Theo APA 7, nguồn có từ 3 tác giả trở lên trích dẫn trong bài như thế nào?",
            "back": "Dùng \"et al.\" ngay từ lần trích dẫn ĐẦU TIÊN: (Hair et al., 2019) hoặc Hair et al. (2019)."
          },
          {
            "id": "res_fc07_3",
            "front": "Vị trí tên bảng và đường kẻ của Bảng biểu chuẩn APA 7?",
            "back": "Số bảng và tên bảng đặt PHÍA TRÊN bảng; chỉ dùng đường kẻ ngang tối giản (không kẻ đường dọc)."
          },
          {
            "id": "res_fc07_4",
            "front": "Phần Tóm tắt (Abstract) dài khoảng bao nhiêu từ và gồm những nội dung gì?",
            "back": "150–250 từ, viết thành 1 đoạn cô đọng: Bối cảnh, Mục tiêu, Phương pháp/Cỡ mẫu, Kết quả nổi bật và Hàm ý chính."
          },
          {
            "id": "res_fc07_5",
            "front": "Nguyên tắc \"khớp 1–1\" giữa bài viết và Danh mục Tài liệu tham khảo là gì?",
            "back": "Mọi tài liệu được trích dẫn trong nội dung bài đều phải xuất hiện trong Danh mục tham khảo, và ngược lại không liệt kê tài liệu không trích dẫn."
          },
          {
            "id": "res_fc07_6",
            "front": "Cách sắp xếp Danh mục Tài liệu Tham khảo chuẩn APA 7?",
            "back": "Sắp xếp theo thứ tự bảng chữ cái A–Z của họ tác giả đầu tiên, thụt lề treo (Hanging indent 0.5 inch)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i07_assign",
      "moduleId": "res_m07",
      "itemType": "ASSIGNMENT",
      "title": "Tiểu luận Cuối kỳ (50%): Báo cáo Nghiên cứu Khoa học Kinh doanh hoàn chỉnh",
      "summary": "Nộp link Báo cáo Tiểu luận chuẩn IMRaD & APA 7 kèm phụ lục SPSS/Excel (chấm theo đúng Rubric RUB019b của Đề cương 079772).",
      "contentText": "## Yêu cầu Tiểu luận Cuối kỳ (50% Tổng điểm học phần)\nHoàn thiện trọn vẹn **Báo cáo Nghiên cứu Khoa học** cho dự án đã thuyết trình ở Bài tập 1:\n- **Cấu trúc chuẩn**: Trang bìa → Tóm tắt (*Abstract*) → Mục lục → Chương 1 (Giới thiệu) → Chương 2 (Cơ sở lý thuyết & Mô hình) → Chương 3 (Phương pháp & Bảng hỏi) → Chương 4 (Kết quả phân tích SPSS/Excel: Mô tả, Cronbach’s Alpha, EFA, Hồi quy, Kiểm định giả thiết) → Chương 5 (Thảo luận & Hàm ý quản trị) → Tài liệu tham khảo (APA 7) → Phụ lục (Bảng hỏi & Output SPSS).\n- **Quy chuẩn trình bày**: Bảng biểu chuẩn APA 7 (không chụp màn hình thô từ SPSS), khớp 1–1 trích dẫn, không đạo văn.\n- **Hình thức nộp**: Dán link Google Docs / Google Drive chứa file báo cáo PDF/DOCX và bộ dữ liệu sạch.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Cấu trúc hợp lý (Cân đối các chương theo chuẩn IMRaD)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Bố cục đầy đủ, tỷ trọng hợp lý giữa lý thuyết, phương pháp và phân tích kết quả."
          },
          {
            "criterion": "Các nội dung thành phần (Đầy đủ Đề cương, Dữ liệu, Cronbach’s Alpha, EFA, Hồi quy)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Thực hiện đúng quy trình nghiên cứu định lượng/hỗn hợp, không thiếu bước kiểm định."
          },
          {
            "criterion": "Lập luận (Chặt chẽ, logic, giải thích có cơ sở khoa học)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Biện luận kết quả gắn với lý thuyết nền và đối chiếu nghiên cứu trước."
          },
          {
            "criterion": "Kết luận & Hàm ý quản trị (Phù hợp kết quả định lượng)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Hàm ý thực tiễn bám đúng thứ tự tác động β* và chỉ rõ hạn chế đề tài."
          },
          {
            "criterion": "Hình thức trình bày chuẩn mực (Font chữ, căn lề, bảng APA 7, không lỗi chính tả)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Trình bày chuyên nghiệp, trích dẫn APA 7 chuẩn xác, không lỗi đánh máy."
          }
        ]
      },
      "estimatedMinutes": 90,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_research_079772",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z",
      "id": "res_i07_final_quiz",
      "moduleId": "res_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (12 câu bao phủ 7 Chương • 20 phút)",
      "summary": "Phòng thi tính giờ tổng hợp kiến thức toàn khóa 079772 (CLO1–CLO5) từ Phương pháp luận đến SPSS và APA 7.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "res_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Quy trình nghiên cứu đi từ Lý thuyết sẵn có → Giả thuyết → Thu thập dữ liệu → Kiểm định thuộc cách tiếp cận nào?",
            "options": [
              {
                "id": "a",
                "text": "Quy nạp (Inductive)"
              },
              {
                "id": "b",
                "text": "Suy diễn (Deductive)"
              },
              {
                "id": "c",
                "text": "Diễn giải thuần túy"
              },
              {
                "id": "d",
                "text": "Nghiên cứu tình huống lịch sử"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Suy diễn (Deductive) xuất phát từ lý thuyết tổng quát để kiểm định bằng dữ liệu thực nghiệm."
          },
          {
            "id": "res_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Phương pháp chọn mẫu nào thuộc nhóm Chọn mẫu Xác suất và đảm bảo tỷ lệ đại diện của từng nhóm con trong tổng thể?",
            "options": [
              {
                "id": "a",
                "text": "Chọn mẫu thuận tiện"
              },
              {
                "id": "b",
                "text": "Chọn mẫu quả cầu tuyết"
              },
              {
                "id": "c",
                "text": "Chọn mẫu phân tầng (Stratified Sampling)"
              },
              {
                "id": "d",
                "text": "Chọn mẫu phán đoán"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chọn mẫu phân tầng chia tổng thể theo đặc trưng quan trọng rồi chọn ngẫu nhiên ở tất cả các tầng."
          },
          {
            "id": "res_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Trong mô hình \"Đào tạo số → Năng lực số nhân viên → Hiệu suất làm việc\", biến \"Năng lực số nhân viên\" là loại biến nào?",
            "options": [
              {
                "id": "a",
                "text": "Biến trung gian (Mediator)"
              },
              {
                "id": "b",
                "text": "Biến điều tiết (Moderator)"
              },
              {
                "id": "c",
                "text": "Biến kiểm soát"
              },
              {
                "id": "d",
                "text": "Biến định danh"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Năng lực số nhân viên truyền dẫn tác động từ Đào tạo số sang Hiệu suất làm việc → Biến trung gian."
          },
          {
            "id": "res_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Theo công thức Cochran ($Z = 1.96, p = 0.5, e = 0.05$), kích thước mẫu tối thiểu khi không biết quy mô tổng thể $N$ là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "150"
              },
              {
                "id": "b",
                "text": "250"
              },
              {
                "id": "c",
                "text": "385"
              },
              {
                "id": "d",
                "text": "500"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "$n = 1.96^2 \\times 0.25 / 0.05^2 = 384.16 \\Rightarrow 385$."
          },
          {
            "id": "res_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Thang đo nào có điểm 0 tuyệt đối cho phép so sánh tỷ lệ gấp bao nhiêu lần (VD: doanh thu 2 tỷ gấp đôi 1 tỷ)?",
            "options": [
              {
                "id": "a",
                "text": "Định danh (Nominal)"
              },
              {
                "id": "b",
                "text": "Thứ bậc (Ordinal)"
              },
              {
                "id": "c",
                "text": "Khoảng (Interval)"
              },
              {
                "id": "d",
                "text": "Tỷ lệ (Ratio)"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Thang đo Tỷ lệ (Ratio) có điểm 0 tuyệt đối, là cấp độ thang đo cao nhất."
          },
          {
            "id": "res_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Để thang đo đạt độ tin cậy tốt trong kiểm định Cronbach’s Alpha, hai điều kiện cơ bản là gì?",
            "options": [
              {
                "id": "a",
                "text": "Alpha ≥ 0.70 và Corrected Item-Total Correlation ≥ 0.30"
              },
              {
                "id": "b",
                "text": "Alpha < 0.50 và KMO > 0.90"
              },
              {
                "id": "c",
                "text": "Alpha ≥ 0.99 và VIF > 10"
              },
              {
                "id": "d",
                "text": "Sig. Bartlett > 0.05 và Eigenvalue < 1"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chuẩn phổ biến: Cronbach’s Alpha tổng ≥ 0.70 (khám phá ≥ 0.60) và tương quan biến–tổng hiệu chỉnh ≥ 0.30."
          },
          {
            "id": "res_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Bộ chỉ số EFA nào sau đây ĐẠT chuẩn để chuyển sang bước phân tích hồi quy?",
            "options": [
              {
                "id": "a",
                "text": "KMO = 0.42, Sig. = 0.12, TVE = 41%"
              },
              {
                "id": "b",
                "text": "KMO = 0.81, Sig. = 0.000, Eigenvalue = 1.24, TVE = 64.5%, mọi Factor Loading ≥ 0.55"
              },
              {
                "id": "c",
                "text": "KMO = 0.75, Sig. = 0.000, nhưng TVE = 38%"
              },
              {
                "id": "d",
                "text": "KMO = 0.68, Sig. = 0.25, Factor Loading = 0.32"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đáp án B thỏa mãn toàn bộ ngưỡng: KMO ∈ [0.5, 1], Sig. < 0.05, Eigenvalue ≥ 1, TVE ≥ 50% và Loading ≥ 0.50."
          },
          {
            "id": "res_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Trong hồi quy tuyến tính bội, chỉ số nào dùng để kiểm tra hiện tượng Đa cộng tuyến (Multicollinearity)?",
            "options": [
              {
                "id": "a",
                "text": "Durbin-Watson"
              },
              {
                "id": "b",
                "text": "VIF (Variance Inflation Factor)"
              },
              {
                "id": "c",
                "text": "Cronbach’s Alpha"
              },
              {
                "id": "d",
                "text": "KMO"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "VIF đo mức độ phóng đại phương sai do đa cộng tuyến (VIF < 2 hoặc < 5 là đạt)."
          },
          {
            "id": "res_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Bảng ANOVA trong hồi quy có `Sig. F = 0.000` và `Adjusted R² = 0.58`. Phát biểu nào chính xác?",
            "options": [
              {
                "id": "a",
                "text": "Mô hình hồi quy phù hợp với dữ liệu và giải thích được 58% biến thiên của biến phụ thuộc"
              },
              {
                "id": "b",
                "text": "Mô hình không có ý nghĩa thống kê vì Sig. = 0"
              },
              {
                "id": "c",
                "text": "58% số phiếu khảo sát bị lỗi"
              },
              {
                "id": "d",
                "text": "Mô hình bị tự tương quan"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sig. F < 0.05 chứng tỏ mô hình có ý nghĩa thống kê tổng thể; Adjusted R² = 0.58 tương ứng 58% phương sai được giải thích."
          },
          {
            "id": "res_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Khi trích dẫn trong bài theo chuẩn APA 7 cho bài báo của 4 tác giả (Hair, Black, Babin, & Anderson, 2019), cách viết đúng ngay từ lần đầu là gì?",
            "options": [
              {
                "id": "a",
                "text": "(Hair, Black, Babin, & Anderson, 2019)"
              },
              {
                "id": "b",
                "text": "(Hair et al., 2019)"
              },
              {
                "id": "c",
                "text": "(Hair & cộng sự, 2019, trang 1–500)"
              },
              {
                "id": "d",
                "text": "[Hair 2019]"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "APA 7 quy định tài liệu từ 3 tác giả trở lên dùng \"et al.\" ngay từ lần trích dẫn đầu tiên."
          },
          {
            "id": "res_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Khi trình bày bảng kết quả hồi quy chuẩn APA 7 trong tiểu luận, quy định nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Chụp ảnh màn hình bảng SPSS dán thẳng vào báo cáo"
              },
              {
                "id": "b",
                "text": "Đặt tên bảng phía trên bảng, chỉ dùng đường kẻ ngang tối giản và ghi chú ý nghĩa thống kê ở chân bảng"
              },
              {
                "id": "c",
                "text": "Đặt tên bảng phía dưới bảng và tô màu nền sặc sỡ mọi ô"
              },
              {
                "id": "d",
                "text": "Bỏ qua cột Sig. (p-value) cho gọn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bảng chuẩn APA 7 có số và tên bảng phía trên, chỉ dùng đường kẻ ngang sạch sẽ và ghi chú rõ ràng ở dưới bảng."
          },
          {
            "id": "res_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Hành vi nào sau đây đảm bảo đúng đạo đức nghiên cứu khoa học (CLO5)?",
            "options": [
              {
                "id": "a",
                "text": "Tự sửa điểm khảo sát để tăng Cronbach’s Alpha lên trên 0.8"
              },
              {
                "id": "b",
                "text": "Giữ bí mật danh tính đáp viên, báo cáo trung thực cả giả thuyết bị bác bỏ và trích dẫn đầy đủ nguồn tài liệu"
              },
              {
                "id": "c",
                "text": "Dùng AI tạo danh mục tài liệu tham khảo mà không kiểm tra bài báo có thật hay không"
              },
              {
                "id": "d",
                "text": "Sao chép nguyên văn phần cơ sở lý thuyết từ khóa luận cũ không ghi nguồn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đạo đức nghiên cứu yêu cầu bảo mật người tham gia, trung thực tuyệt đối với dữ liệu/kết quả và tôn trọng bản quyền trích dẫn."
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 3
    }
  ],
  "announcements": [
    {
      "id": "res_ann_welcome",
      "classId": "public_lms_research_079772",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Phương pháp NCKH trong Kinh doanh (079772)!",
      "content": "Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.1 (3 Tín chỉ • 7 Chương • Đề cương 079772), tích hợp 7 video YouTube học thuật, giáo trình Mở Bhattacherjee (CC-BY), 42 Flashcards, 48 câu Quiz tính giờ và 2 Bài tập Rubric (RUB018b & RUB019b). Hãy bắt đầu từ Tổng quan & Chương 1!",
      "isPinned": true,
      "createdAt": "2026-12-24T02:35:29.009Z"
    }
  ]
}
RESEARCH_SEED_JSON;

    $seed = json_decode($rawJson, true);
    if (!is_array($seed) || empty($seed['lmsClass'])) {
        return;
    }

    $cls = $seed['lmsClass'];
    $syllabusJson = json_encode($cls['syllabus'] ?? null, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    try {
        if (!$classExists) {
            $pdo->prepare(
                'INSERT INTO lms_classes (id, owner_id, course_id, title, description, semester, join_code, cover_theme, enrollment_mode, status, allow_qa, syllabus_json, created_at, updated_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?, ?)'
            )->execute([
                $cls['id'],
                $cls['ownerId'],
                $cls['courseId'],
                $cls['title'],
                $cls['description'],
                $cls['semester'],
                $cls['joinCode'],
                $cls['coverTheme'],
                $cls['enrollmentMode'],
                $cls['status'],
                $syllabusJson,
                $now,
                $now,
            ]);
        } else {
            $pdo->prepare(
                'UPDATE lms_classes SET title = ?, description = ?, semester = ?, syllabus_json = ?, updated_at = ? WHERE id = ?'
            )->execute([
                $cls['title'],
                $cls['description'],
                $cls['semester'],
                $syllabusJson,
                $now,
                $classId,
            ]);
        }

        $mChk = $pdo->prepare('SELECT 1 FROM lms_modules WHERE id = ? LIMIT 1');
        $mIns = $pdo->prepare(
            'INSERT INTO lms_modules (id, class_id, title, description, sort_order, is_published, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, 1, ?, ?)'
        );
        $mUpd = $pdo->prepare(
            'UPDATE lms_modules SET title = ?, description = ?, sort_order = ?, is_published = 1, updated_at = ? WHERE id = ?'
        );
        foreach (($seed['modules'] ?? []) as $m) {
            $mChk->execute([$m['id']]);
            if ($mChk->fetchColumn()) {
                $mUpd->execute([$m['title'], $m['description'], (int) $m['sortOrder'], $now, $m['id']]);
            } else {
                $mIns->execute([$m['id'], $classId, $m['title'], $m['description'], (int) $m['sortOrder'], $now, $now]);
            }
        }

        $iChk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
        $iIns = $pdo->prepare(
            "INSERT INTO lms_items (id, class_id, module_id, item_type, title, summary, content_text, file_url, file_name, file_size, file_mime, external_url, config_json, estimated_minutes, sort_order, is_published, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, '', '', 0, '', ?, ?, ?, ?, 1, ?, ?)"
        );
        $iUpd = $pdo->prepare(
            'UPDATE lms_items SET module_id = ?, item_type = ?, title = ?, summary = ?, content_text = ?, external_url = ?, config_json = ?, estimated_minutes = ?, sort_order = ?, is_published = 1, updated_at = ? WHERE id = ?'
        );
        foreach (($seed['items'] ?? []) as $it) {
            $cfgJson = json_encode($it['config'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $iChk->execute([$it['id']]);
            if ($iChk->fetchColumn()) {
                $iUpd->execute([
                    $it['moduleId'],
                    $it['itemType'],
                    $it['title'],
                    $it['summary'],
                    $it['contentText'],
                    (string) ($it['externalUrl'] ?? ''),
                    $cfgJson,
                    (int) $it['estimatedMinutes'],
                    (int) $it['sortOrder'],
                    $now,
                    $it['id'],
                ]);
            } else {
                $iIns->execute([
                    $it['id'],
                    $classId,
                    $it['moduleId'],
                    $it['itemType'],
                    $it['title'],
                    $it['summary'],
                    $it['contentText'],
                    (string) ($it['externalUrl'] ?? ''),
                    $cfgJson,
                    (int) $it['estimatedMinutes'],
                    (int) $it['sortOrder'],
                    $now,
                    $now,
                ]);
            }
        }

        $aChk = $pdo->prepare('SELECT 1 FROM lms_announcements WHERE id = ? LIMIT 1');
        $aIns = $pdo->prepare(
            'INSERT INTO lms_announcements (id, class_id, author_name, title, content, is_pinned, created_at)
             VALUES (?, ?, ?, ?, ?, 1, ?)'
        );
        $aUpd = $pdo->prepare(
            'UPDATE lms_announcements SET author_name = ?, title = ?, content = ? WHERE id = ?'
        );
        foreach (($seed['announcements'] ?? []) as $ann) {
            $aChk->execute([$ann['id']]);
            if ($aChk->fetchColumn()) {
                $aUpd->execute([$ann['authorName'], $ann['title'], $ann['content'], $ann['id']]);
            } else {
                $aIns->execute([$ann['id'], $classId, $ann['authorName'], $ann['title'], $ann['content'], $now]);
            }
        }
    } catch (Throwable) {
        // Non-fatal: do not block API requests if seed encounters a lock
    }
}
