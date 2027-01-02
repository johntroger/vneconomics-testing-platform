<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Phương pháp Nghiên cứu Khoa học trong Kinh doanh (077317)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/researchMethodsLmsSeed.ts (10 modules, 44 published items).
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
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['res_i09_quiz']);
            if ($v2Chk->fetchColumn()) {
                // Lời giải cũ chỉ sai phương án: chỉ thay câu đó, giữ nguyên phần giảng viên đã sửa
                $old = 'Đáp án B thỏa mãn toàn bộ ngưỡng';
                $fixChk = $pdo->prepare('SELECT config_json FROM lms_items WHERE id = ? AND config_json LIKE ?');
                $fixChk->execute(['res_i07_final_quiz', "%$old%"]);
                $cfg = $fixChk->fetchColumn();
                if (is_string($cfg)) {
                    $pdo->prepare('UPDATE lms_items SET config_json = ?, updated_at = ? WHERE id = ?')
                        ->execute([str_replace($old, 'Bộ chỉ số này thỏa mãn toàn bộ ngưỡng', $cfg), $now, 'res_i07_final_quiz']);
                }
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
    "courseId": "077317",
    "title": "Phương pháp Nghiên cứu Khoa học trong Kinh doanh (077317) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 (Đề cương 077317 • 4 tín chỉ • 9 chương). Bài giảng ngắn có ví dụ tính toán và số liệu Việt Nam, video học thuật, flashcard, quiz tính giờ, bài thuyết trình đề cương và tiểu luận chấm theo rubric.",
    "semester": "4 Tín chỉ • 200 giờ • Miễn phí",
    "joinCode": "RESM01",
    "coverTheme": "sunset-amber",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "45 giờ lý thuyết + 30 giờ thực hành + 125 giờ tự học (Tổng 200 giờ • 4 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (Kiến thức): Xác định vấn đề nghiên cứu từ thực tiễn và lý thuyết; lược khảo lý thuyết để tìm khoảng trống và xây dựng mô hình nghiên cứu phù hợp.",
        "CLO2 (Kiến thức): Phân tích dữ liệu từ nghiên cứu định tính và định lượng (thống kê mô tả, tương quan, hồi quy).",
        "CLO3 (Kỹ năng): Lập đề cương, thực hiện kế hoạch nghiên cứu, thiết kế bảng khảo sát, thu thập và xử lý số liệu bằng phần mềm như SPSS, EViews, AMOS; tư duy phản biện, thuyết trình, làm việc nhóm.",
        "CLO4 (Kỹ năng): Hoàn thành báo cáo nghiên cứu trung thực trong trích dẫn và danh mục tài liệu; đề xuất giải pháp cho vấn đề nghiên cứu.",
        "CLO5 (Tự chủ, trách nhiệm): Trung thực, khách quan với kết quả nghiên cứu và tôn trọng quyền tác giả.",
        "CLO6 (Tự chủ, trách nhiệm): Tự trau dồi kiến thức để phát hiện yếu tố mới, tăng tính sáng tạo trong nghiên cứu."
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
          "week": "Tuần 1",
          "topic": "Chương 1: Nghiên cứu khoa học & ứng dụng thống kê",
          "activity": "3 bài giảng + Flashcards + Quiz C1"
        },
        {
          "week": "Tuần 2",
          "topic": "Chương 2: Cơ sở lý thuyết & kế hoạch chọn mẫu",
          "activity": "2 bài giảng + Flashcards + Quiz C2"
        },
        {
          "week": "Tuần 3",
          "topic": "Chương 3: Lập đề cương nghiên cứu",
          "activity": "3 bài giảng + Flashcards + Quiz C3 + Bài thuyết trình nhóm (20%)"
        },
        {
          "week": "Tuần 4",
          "topic": "Chương 4: Thiết kế điều tra & bảng câu hỏi",
          "activity": "2 bài giảng + Flashcards + Quiz C4"
        },
        {
          "week": "Tuần 5",
          "topic": "Chương 5: Nhập, xử lý dữ liệu, Cronbach’s Alpha & EFA",
          "activity": "2 bài giảng + Flashcards + Quiz C5"
        },
        {
          "week": "Tuần 6",
          "topic": "Chương 6: Hồi quy, ước lượng và kiểm định",
          "activity": "2 bài giảng + Flashcards + Quiz C6"
        },
        {
          "week": "Tuần 7",
          "topic": "Chương 7: Kiểm định vi phạm giả thiết hồi quy",
          "activity": "2 bài giảng + Flashcards + Quiz C7"
        },
        {
          "week": "Tuần 8",
          "topic": "Chương 8: Trình bày kết quả hồi quy",
          "activity": "2 bài giảng + Flashcards + Quiz C8"
        },
        {
          "week": "Tuần 9",
          "topic": "Chương 9: Viết báo cáo nghiên cứu",
          "activity": "2 bài giảng + Flashcards + Quiz C9"
        },
        {
          "week": "Tuần 10–11",
          "topic": "Thực hành: khảo sát, nhập và xử lý dữ liệu bằng SPSS",
          "activity": "Xem lại Chương 4 và 5, làm với dữ liệu của nhóm"
        },
        {
          "week": "Tuần 12–13",
          "topic": "Thực hành: phân tích và thảo luận kết quả hồi quy",
          "activity": "Xem lại Chương 6, 7, 8"
        },
        {
          "week": "Tuần 14–15",
          "topic": "Hoàn thiện và báo cáo kết quả nghiên cứu",
          "activity": "Tiểu luận (50%) + Đề ôn tập cuối kỳ"
        }
      ],
      "capstoneScenario": {
        "title": "Dự án Nghiên cứu Thực nghiệm: Hành vi Khách hàng / Hiệu quả Chuyển đổi số của Doanh nghiệp Việt Nam",
        "description": "Xuyên suốt 15 tuần học, bạn (hoặc nhóm) chọn 1 vấn đề thực tiễn trong kinh doanh số (VD: Ý định mua hàng trên TikTok Shop/Shopee, Sự hài lòng với ví điện tử, Mức độ gắn kết nhân viên Gen Z...) để thực hiện trọn vẹn quy trình: Lập Đề cương → Thiết kế bảng hỏi Likert 5 mức → Khảo sát mẫu (n ≥ 150) → Kiểm định Cronbach’s Alpha, EFA, Hồi quy tuyến tính trên SPSS/Excel → Viết Tiểu luận khoa học chuẩn APA 7.",
        "deliverables": [
          "Đề cương Nghiên cứu & Slide Thuyết trình nhóm (20%)",
          "Bảng câu hỏi khảo sát, Bộ dữ liệu sạch & Kết quả chạy SPSS/Excel (C4–C8)",
          "Tiểu luận Nghiên cứu Khoa học hoàn chỉnh chuẩn APA 7 (50%)"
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
      "title": "Tổng quan & Định hướng học tập (077317)",
      "description": "Lộ trình 15 tuần (200 giờ), giáo trình mở Bhattacherjee, chuẩn APA 7 và quy chế đánh giá 30–20–50.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z"
    },
    {
      "id": "res_m01",
      "classId": "public_lms_research_079772",
      "title": "Chương 1: Nghiên cứu khoa học & Ứng dụng thống kê trong kinh doanh",
      "description": "Tuần 1 • 20 giờ • CLO1, CLO3, CLO6",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z"
    },
    {
      "id": "res_m02",
      "classId": "public_lms_research_079772",
      "title": "Chương 2: Xây dựng cơ sở lý thuyết & Kế hoạch chọn mẫu",
      "description": "Tuần 2 • 20 giờ • CLO1, CLO3, CLO4, CLO5",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z"
    },
    {
      "id": "res_m03",
      "classId": "public_lms_research_079772",
      "title": "Chương 3: Lập đề cương nghiên cứu",
      "description": "Tuần 3 • 20 giờ • CLO1–CLO6 • Bài thuyết trình nhóm (20%)",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z"
    },
    {
      "id": "res_m04",
      "classId": "public_lms_research_079772",
      "title": "Chương 4: Thiết kế điều tra & Bảng câu hỏi",
      "description": "Tuần 4 và 10 • 30 giờ • CLO1–CLO6",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z"
    },
    {
      "id": "res_m05",
      "classId": "public_lms_research_079772",
      "title": "Chương 5: Nhập, xử lý dữ liệu, Cronbach’s Alpha & EFA",
      "description": "Tuần 5 và 11 • 30 giờ • CLO1–CLO6",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z"
    },
    {
      "id": "res_m06",
      "classId": "public_lms_research_079772",
      "title": "Chương 6: Phân tích hồi quy: Ước lượng & Kiểm định",
      "description": "Tuần 6 và 12 • 25 giờ • CLO1–CLO6",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z"
    },
    {
      "id": "res_m06b",
      "classId": "public_lms_research_079772",
      "title": "Chương 7: Kiểm định các vi phạm giả thiết hồi quy",
      "description": "Tuần 7 • 10 giờ • CLO1–CLO6",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z"
    },
    {
      "id": "res_m06c",
      "classId": "public_lms_research_079772",
      "title": "Chương 8: Trình bày & Thảo luận kết quả hồi quy",
      "description": "Tuần 8 và 13 • 20 giờ • CLO1–CLO6",
      "sortOrder": 8,
      "isPublished": true,
      "createdAt": "2026-12-24T02:35:29.009Z",
      "updatedAt": "2026-12-24T02:35:29.009Z"
    },
    {
      "id": "res_m07",
      "classId": "public_lms_research_079772",
      "title": "Chương 9: Viết báo cáo nghiên cứu (APA 7)",
      "description": "Tuần 9, 14 và 15 • 25 giờ • CLO1–CLO6 • Tiểu luận (50%)",
      "sortOrder": 9,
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
      "title": "Hướng dẫn lộ trình học 15 tuần & Quy chế đánh giá 30–20–50",
      "summary": "Cách tự học 200 giờ theo đề cương 077317 với 9 chương và phần thực hành SPSS.",
      "contentText": "> Khóa học này đi theo một dự án duy nhất: bạn đặt một câu hỏi về kinh doanh, rồi tự tìm câu trả lời bằng dữ liệu.\n\n## 1. Tổng quan học phần Phương pháp nghiên cứu khoa học trong kinh doanh (077317)\n\n- **Quy mô:** 4 tín chỉ, 200 giờ, gồm 45 giờ lý thuyết, 30 giờ thực hành và 125 giờ tự học.\n- **Giáo trình chính theo đề cương:** Bougie và Sekaran (2020); Cronk (2019) về SPSS; Đinh Phi Hổ và Võ Thị Lan (2018); Trần Tiến Khai (2014).\n- **Học liệu mở:** [Social Science Research của Bhattacherjee](https://digitalcommons.usf.edu/oa_textbooks/3/), [OpenStax Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), [APA Style](https://apastyle.apa.org/).\n\n## 2. Lộ trình\n\n| Tuần | Nội dung | Việc của dự án |\n| :--- | :--- | :--- |\n| 1–3 | Chương 1 đến 3 | Chọn vấn đề, viết đề cương, thuyết trình |\n| 4–5 | Chương 4 và 5 | Thiết kế bảng hỏi, học cách xử lý dữ liệu |\n| 6–8 | Chương 6 đến 8 | Học hồi quy và cách trình bày kết quả |\n| 9 | Chương 9 | Dàn ý báo cáo |\n| 10–13 | Thực hành | Khảo sát thật, chạy SPSS, thảo luận |\n| 14–15 | Hoàn thiện | Nộp tiểu luận, thuyết trình |\n\n## 3. Cách học mỗi chương\n\n1. Đọc các bài giảng ngắn, tự làm phần *Tự kiểm tra* trước khi xem đáp án.\n2. Lật flashcard để nhớ thuật ngữ và ngưỡng kiểm định.\n3. Làm quiz tính giờ. Câu sai được lưu vào *Sổ câu làm sai*.\n4. Áp dụng ngay vào dự án của nhóm.\n\n> [!NOTE] Quy chế đánh giá & Chứng nhận\n> **Trọng số theo đề cương:** bài tập **30%**, thuyết trình **20%**, tiểu luận cuối kỳ **50%**.\n> **Trên LMS:** quiz dùng để ôn tập. Hoàn thành từ 80% học liệu và đạt từ 4,0/10 để nhận chứng nhận.",
      "config": {},
      "estimatedMinutes": 15,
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
      "summary": "Giáo trình đại học mở chuẩn quốc tế của ĐH South Florida (Hoa Kỳ), tải miễn phí PDF và đối chiếu theo từng chương của khóa học.",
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
      "title": "Bài 1.1: Nghiên cứu khoa học là gì? Suy diễn, quy nạp và ba cách tiếp cận",
      "summary": "Phân biệt suy diễn với quy nạp, định tính, định lượng và hỗn hợp để chọn cách tiếp cận.",
      "contentText": "> Câu hỏi của bài: **giám đốc nói \"tôi biết khách thích gì, tôi làm nghề 20 năm rồi\". Vì sao vẫn cần nghiên cứu?**\n\nHọc xong bài này, bạn phân biệt được các cách tiếp cận nghiên cứu và chọn được cách phù hợp với câu hỏi của mình *(CLO1, CLO6)*.\n\n## 1. Điều gì làm cho một nghiên cứu là khoa học?\n\nKinh nghiệm rất quý, nhưng nó có ba điểm yếu: chỉ đến từ những gì một người đã gặp, dễ nhớ điều hợp ý mình, và người khác không kiểm tra được. Nghiên cứu khoa học cố khắc phục bằng bốn nguyên tắc:\n\n- **Có hệ thống:** theo quy trình được mô tả rõ.\n- **Dựa trên bằng chứng:** dữ liệu quan sát được.\n- **Lặp lại được:** người khác làm theo có thể kiểm tra.\n- **Có thể bị bác bỏ:** ta nói trước điều gì sẽ chứng tỏ mình sai.\n\nNguyên tắc thứ tư quan trọng nhất. \"Dịch vụ tốt làm khách vui theo cách không đo được\" không phải là phát biểu khoa học, vì không dữ liệu nào bác bỏ được nó.\n\n## 2. Suy diễn và quy nạp\n\n| | Suy diễn | Quy nạp |\n| :--- | :--- | :--- |\n| Bắt đầu từ | Lý thuyết | Quan sát |\n| Đường đi | Giả thuyết, dữ liệu, kiểm định | Dữ liệu, mô thức, lý thuyết |\n| Câu hỏi hay gặp | \"X có tác động đến Y không?\" | \"Điều gì đang diễn ra ở đây?\" |\n| Thường đi với | Định lượng | Định tính |\n\nTrong thực tế, nhà nghiên cứu đi qua lại giữa hai chiều. Bạn phỏng vấn để có ý tưởng, rồi khảo sát để kiểm tra.\n\n> [!EXAMPLE] Ví dụ 1: Một câu hỏi, hai đường đi\n> **Chủ đề:** vì sao sinh viên bỏ giỏ hàng trực tuyến?\n> **Đường suy diễn:** lý thuyết rủi ro cảm nhận nói người mua ngại khi thấy rủi ro. Giả thuyết: rủi ro cảm nhận càng cao, ý định hoàn tất đơn càng thấp. Khảo sát 250 người để kiểm định.\n> **Đường quy nạp:** ngồi cạnh 12 sinh viên khi họ mua hàng, ghi lại điều họ nói và làm. Phát hiện nhiều bạn dùng giỏ hàng để **so giá**, vốn không định mua.\n> **Điều thú vị:** đường quy nạp chỉ ra rằng \"bỏ giỏ hàng\" chưa chắc là vấn đề. Đường suy diễn đo được yếu tố nào mạnh hơn.\n> **Kết hợp:** dùng phát hiện định tính để thêm biến \"thói quen so giá\" vào mô hình.\n\n## 3. Hệ nhận thức\n\n**Hệ nhận thức** là niềm tin của người nghiên cứu về thực tại và cách biết về nó.\n\n- **Thực chứng:** thực tại khách quan, đo được. Ưu tiên số liệu.\n- **Diễn giải:** ý nghĩa do con người tạo ra trong bối cảnh. Ưu tiên phỏng vấn, quan sát.\n- **Thực dụng:** chọn phương pháp nào trả lời tốt nhất câu hỏi. Hợp với nghiên cứu hỗn hợp.\n\nKhông có hệ nào \"đúng\" hơn. Điều cần tránh là thiếu nhất quán, ví dụ phỏng vấn 8 người rồi kết luận bằng phần trăm.\n\n## 4. Định tính, định lượng, hỗn hợp\n\n**Định tính** trả lời \"vì sao, như thế nào\" bằng lời nói, hình ảnh, với mẫu nhỏ được chọn có chủ đích. **Định lượng** trả lời \"bao nhiêu, mạnh đến mức nào\" bằng con số trên mẫu lớn. **Hỗn hợp** kết hợp cả hai theo thiết kế rõ ràng.\n\nBa quy trình tương ứng trong đề tài kinh doanh:\n\n1. **Xây dựng lý thuyết:** quan sát, phỏng vấn, mã hóa, đề xuất mô hình.\n2. **Kiểm định lý thuyết:** mô hình, giả thuyết, khảo sát, phân tích.\n3. **Hỗn hợp:** phỏng vấn để điều chỉnh mô hình và thang đo, sau đó khảo sát.\n\n> [!EXAMPLE] Ví dụ 2: Chọn cách tiếp cận cho ba câu hỏi\n> **\"Người bán hàng lớn tuổi ở chợ trải nghiệm việc chuyển sang bán trực tuyến ra sao?\"** Hợp với định tính, vì cần hiểu trải nghiệm.\n> **\"Phí giao hàng và thời gian giao, yếu tố nào ảnh hưởng mạnh hơn đến ý định mua?\"** Hợp với định lượng.\n> **\"Yếu tố nào khiến tiểu thương ngại chuyển đổi số và mỗi yếu tố nặng đến đâu?\"** Hợp với hỗn hợp, vì vừa cần khám phá vừa cần đo.\n> **Dấu hiệu chọn sai:** bạn thích chạy SPSS nên cố đổi câu hỏi thứ nhất thành khảo sát.\n\nTrở lại vị giám đốc 20 năm kinh nghiệm: kinh nghiệm đó là **nguồn giả thuyết** tuyệt vời. Nghiên cứu giúp biết giả thuyết nào còn đúng với khách hàng hôm nay.\n\n## Tự kiểm tra trước khi sang bài sau\n\nNhóm bạn đọc lý thuyết chấp nhận công nghệ, đặt ba giả thuyết rồi khảo sát 300 người. Đây là suy diễn hay quy nạp?\n\n*Đáp án: suy diễn, vì đi từ lý thuyết đến dữ liệu.*",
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
      "id": "res_i01_art2",
      "moduleId": "res_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Từ một điều khó chịu đến một vấn đề nghiên cứu",
      "summary": "Tìm vấn đề từ thực tiễn và lý thuyết, xác định khoảng trống và đánh giá bằng FINER.",
      "contentText": "> Câu hỏi của bài: **\"Thương mại điện tử ở Việt Nam\" có phải là một đề tài không?**\n\nHọc xong bài này, bạn thu hẹp được một chủ đề thành câu hỏi nghiên cứu khả thi *(CLO1, CLO6)*.\n\n## 1. Chủ đề, vấn đề, câu hỏi\n\n- **Chủ đề:** lĩnh vực quan tâm, ví dụ thương mại điện tử.\n- **Vấn đề:** điều chưa ổn hoặc chưa biết trong chủ đề đó.\n- **Câu hỏi nghiên cứu:** câu hỏi cụ thể mà dữ liệu trả lời được.\n\n\"Thương mại điện tử ở Việt Nam\" mới là chủ đề. Hai nguồn để đi tiếp:\n\n**Từ thực tiễn:** khoảng cách giữa mong muốn và hiện tại, lời phàn nàn của khách, số liệu bất thường.\n\n**Từ lý thuyết:** kết quả trước đây mâu thuẫn nhau, bối cảnh mới chưa ai kiểm tra, cơ chế chưa được giải thích. Đây là **khoảng trống nghiên cứu**.\n\n> [!EXAMPLE] Ví dụ 1: Thu hẹp qua bốn bước\n> **Bước 1, chủ đề:** livestream bán hàng.\n> **Bước 2, điều chưa ổn:** nhiều người xem nhưng tỷ lệ trả hàng cao.\n> **Bước 3, câu hỏi thô:** vì sao người ta trả hàng mua qua livestream?\n> **Bước 4, câu hỏi nghiên cứu:** \"Áp lực thời gian và mức độ mô tả sản phẩm trong livestream ảnh hưởng thế nào đến sự hối tiếc sau mua của sinh viên tại TP.HCM?\"\n> **Kiểm tra:** có biến rõ (áp lực thời gian, mô tả, hối tiếc), có đối tượng, có phạm vi, đo được.\n\n## 2. Khoảng trống không phải là \"chưa ai làm ở trường tôi\"\n\nĐổi địa điểm mà không có lý do thì đóng góp rất nhỏ. Hãy nói **vì sao** bối cảnh mới có thể cho kết quả khác. Ví dụ, thanh toán khi nhận hàng làm giảm rủi ro cho người mua, nên tác động của niềm tin có thể yếu hơn so với các nước trả trước bằng thẻ.\n\nBốn loại khoảng trống dễ dùng cho sinh viên:\n\n| Loại | Dấu hiệu |\n| :--- | :--- |\n| Mâu thuẫn | Bài A nói có tác động, bài B nói không |\n| Bối cảnh | Điều kiện mới có thể đổi kết quả |\n| Cơ chế | Biết X tác động Y nhưng chưa rõ qua đâu |\n| Phương pháp | Trước đây chỉ hỏi ý định, chưa đo hành vi |\n\n## 3. Đánh giá bằng FINER\n\n**Khả thi, thú vị, mới, đạo đức, thiết thực.** Với sinh viên, tiêu chí **khả thi** nên xét đầu tiên: có tiếp cận được đủ người trả lời trong hai tuần không? Có dữ liệu không? Nhóm có đủ kỹ năng phân tích không?\n\n> [!EXAMPLE] Ví dụ 2: Chấm ba đề tài\n> **A, tác động của trí tuệ nhân tạo đến tăng trưởng kinh tế thế giới:** quan trọng nhưng vượt xa nguồn lực. Khả thi 1/5.\n> **B, mức độ hài lòng của sinh viên với căng tin trường:** rất khả thi, nhưng đã được làm nhiều và ít đóng góp. Mới 1/5.\n> **C, vì sao sinh viên đăng ký thử ứng dụng trả phí rồi quên hủy, và nhắc hạn có làm giảm điều đó không:** khả thi 4, mới 4, thiết thực 5.\n> **Lựa chọn:** C.\n> **Có thể cứu B:** đổi thành \"Hiển thị lượng calo có làm thay đổi món sinh viên chọn không?\". Từ đo hài lòng chung sang một câu hỏi có cơ chế.\n\n## 4. Sáng tạo trong nghiên cứu đến từ đâu?\n\nĐề cương yêu cầu bạn rèn khả năng phát hiện yếu tố mới. Ba thói quen giúp ích: ghi lại những điều khiến bạn ngạc nhiên mỗi ngày, đọc phần \"hạn chế và hướng nghiên cứu tiếp theo\" của các bài báo, và mượn khái niệm từ ngành khác. Khái niệm \"ác cảm mất mát\" từ tâm lý học đã thay đổi cả ngành marketing.\n\n## Tự kiểm tra trước khi sang bài sau\n\nVì sao \"Tại sao người trẻ thích mua sắm trực tuyến?\" chưa phải là câu hỏi nghiên cứu tốt?\n\n*Đáp án: chưa nêu biến nào, \"người trẻ\" chưa có phạm vi, và câu hỏi đã giả định sẵn rằng họ thích.*",
      "config": {},
      "estimatedMinutes": 20,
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
      "id": "res_i01_art3",
      "moduleId": "res_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Thống kê nói chuyện với nghiên cứu như thế nào?",
      "summary": "Nắm tổng thể, mẫu, quan sát, tiêu thức, thang đo và cách mã hóa biến.",
      "contentText": "> Câu hỏi của bài: **mã hóa Hà Nội là 1, TP.HCM là 2, Đà Nẵng là 3. Trung bình 1,8 có nghĩa gì?**\n\nHọc xong bài này, bạn xác định được tổng thể, mẫu, biến, thang đo và lập được bảng mã hóa cho một khảo sát *(CLO2, CLO3)*.\n\n## 1. Bốn khái niệm nền\n\n| Khái niệm | Nghĩa | Trong đề tài về căng tin |\n| :--- | :--- | :--- |\n| Tổng thể | Toàn bộ đối tượng muốn kết luận | Mọi sinh viên đang học tại trường |\n| Mẫu | Phần được khảo sát | 200 sinh viên trả lời |\n| Quan sát | Một đơn vị trong dữ liệu | Một sinh viên, một dòng |\n| Tiêu thức (biến) | Đặc điểm được ghi nhận | Giới tính, số lần ăn mỗi tuần |\n\n**Tham số** mô tả tổng thể, ví dụ $\\mu$. **Thống kê** mô tả mẫu, ví dụ $\\bar{x}$. Ta dùng thống kê để ước lượng tham số.\n\nHai nhóm công cụ:\n\n- **Thống kê mô tả:** tóm tắt dữ liệu đang có.\n- **Thống kê suy luận:** dùng mẫu để kết luận về tổng thể, kèm mức độ không chắc chắn.\n\n## 2. Bốn thang đo\n\n- **Định danh:** chỉ phân loại. Ví dụ tỉnh thành, giới tính.\n- **Thứ bậc:** có thứ tự, khoảng cách không đều. Ví dụ hạng khách hàng.\n- **Khoảng:** khoảng cách đều, số 0 là quy ước. Ví dụ nhiệt độ C.\n- **Tỷ lệ:** có số 0 thật. Ví dụ doanh thu, số đơn hàng.\n\nThang Likert xét chặt chẽ là thứ bậc. Khi cộng hoặc lấy trung bình nhiều câu hỏi cùng đo một khái niệm, giới nghiên cứu thường xử lý như thang khoảng.\n\nTrả lời câu hỏi đầu bài: trung bình 1,8 của mã thành phố **không có nghĩa gì**. Phần mềm vẫn tính, vì phần mềm không biết 1, 2, 3 chỉ là nhãn.\n\n> [!EXAMPLE] Ví dụ 1: Chọn thang đo theo mục tiêu\n> Muốn biết khách chi bao nhiêu cho cà phê.\n> **Hỏi \"Bạn có hay mua cà phê không? Có / Không\":** định danh, chỉ tính được tỷ lệ.\n> **Hỏi \"Mỗi tuần bạn chi: dưới 50 / 50–100 / trên 100 nghìn\":** thứ bậc, không tính được trung bình chính xác.\n> **Hỏi \"Tuần trước bạn chi bao nhiêu nghìn đồng cho cà phê?\":** tỷ lệ, tính được trung bình, tương quan, hồi quy.\n> **Nguyên tắc:** thu ở mức chi tiết hơn thì sau này gộp lại được. Chiều ngược lại thì không.\n> **Ngoại lệ:** thu nhập là câu nhạy cảm, hỏi theo khoảng giúp nhiều người chịu trả lời hơn.\n\n## 3. Mã hóa biến và nhập dữ liệu\n\n**Bảng mã hóa** ghi tên biến, câu hỏi, giá trị, nhãn, loại thang đo. Hãy làm **trước** khi khảo sát.\n\n> [!EXAMPLE] Ví dụ 2: Bảng mã hóa cho bốn câu hỏi\n> **gioitinh:** 1 là nam, 2 là nữ, 3 là khác. Định danh.\n> **namhoc:** 1 đến 4. Thứ bậc.\n> **solan:** số lần ăn căng tin tuần trước, nhập số. Tỷ lệ.\n> **HL1 đến HL3:** ba câu về hài lòng, 1 là hoàn toàn không đồng ý, 5 là hoàn toàn đồng ý.\n> **Giá trị thiếu:** nhập 99 và **khai báo** trong SPSS ở cột Missing.\n> **Nếu quên khai báo:** ba người trả lời 4, 5, 3 và một người bỏ trống (99) cho trung bình 27,75 thay vì 4.\n\nTrong bảng dữ liệu: mỗi dòng là một người, mỗi cột là một biến, không gộp ô, không ghi chữ vào cột số.\n\n> [!TIP] Góc nhìn Việt Nam: một mẫu rất nhỏ nói về cả nước\n> Khảo sát mức sống dân cư 2025 của Cục Thống kê thu thập trên 46.995 hộ và công bố thu nhập bình quân 6,0 triệu đồng một người một tháng.\n> Hãy tự chỉ ra: tổng thể là các hộ dân cư cả nước, mẫu là 46.995 hộ, đơn vị quan sát là hộ, tiêu thức là thu nhập, thang đo tỷ lệ. Con số 6,0 là **thống kê** dùng để ước lượng **tham số**.\n> Nguồn: [Cục Thống kê, Khảo sát mức sống dân cư 2025](https://www.nso.gov.vn/wp-content/uploads/2026/07/Thong-cao-bao-chi-ksms2025.pdf).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Đảo suy diễn và quy nạp.** Suy diễn đi từ lý thuyết đến dữ liệu.\n> **Tính trung bình cho biến định danh.** Hãy dùng tần số và tỷ lệ phần trăm.\n> **Nhầm tham số với thống kê.** Tham số của tổng thể, thống kê của mẫu.\n\n## Tự kiểm tra cuối chương\n\n\"Xếp hạng sao của cửa hàng\" và \"số đơn hàng tháng trước\" dùng thang đo gì?\n\n*Đáp án: thứ bậc và tỷ lệ.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Social Science Research, Bhattacherjee](https://digitalcommons.usf.edu/oa_textbooks/3/), chương 1 và 2.\n- [OpenStax Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), chương 1.",
      "config": {},
      "estimatedMinutes": 25,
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
      "sortOrder": 3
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
      "title": "Quiz Chương 1: Phương pháp luận & Phát hiện Vấn đề (8 câu • 14 phút)",
      "summary": "Kiểm tra nhận biết và vận dụng về suy diễn/quy nạp, định tính/định lượng và xác định vấn đề nghiên cứu.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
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
                "id": "d",
                "text": "Phân tích lịch sử"
              },
              {
                "id": "c",
                "text": "Dân tộc học (Ethnography)"
              },
              {
                "id": "b",
                "text": "Quy nạp (Inductive)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đi từ lý thuyết sẵn có (TAM) → giả thuyết → kiểm định bằng dữ liệu định lượng là tư duy Suy diễn (Deductive).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "res_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Hệ nhận thức nào nhấn mạnh tính khách quan, tách biệt nhà nghiên cứu khỏi đối tượng và ưu tiên kiểm định bằng số liệu thống kê?",
            "options": [
              {
                "id": "d",
                "text": "Hiện tượng học (Phenomenology)"
              },
              {
                "id": "c",
                "text": "Kiến tạo xã hội (Constructivism)"
              },
              {
                "id": "a",
                "text": "Diễn giải (Interpretivism)"
              },
              {
                "id": "b",
                "text": "Thực chứng (Positivism)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chủ nghĩa Thực chứng (Positivism) xem tri thức khoa học phải khách quan, đo lường được và kiểm chứng bằng dữ liệu thực nghiệm.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "res_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Đặc điểm nào sau đây KHÔNG thuộc về nghiên cứu định tính (Qualitative Research)?",
            "options": [
              {
                "id": "d",
                "text": "Phù hợp để khám phá hiện tượng mới và hiệu chỉnh thang đo"
              },
              {
                "id": "c",
                "text": "Kiểm định giả thuyết bằng mô hình hồi quy đa biến trên mẫu lớn"
              },
              {
                "id": "b",
                "text": "Dữ liệu dạng lời nói, văn bản, ghi chép quan sát"
              },
              {
                "id": "a",
                "text": "Mẫu nhỏ, chọn có mục đích"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Kiểm định giả thuyết bằng hồi quy đa biến trên mẫu lớn là đặc trưng của nghiên cứu định lượng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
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
                "id": "d",
                "text": "Thử nghiệm ngẫu nhiên có đối chứng (RCT)"
              },
              {
                "id": "c",
                "text": "Hỗn hợp (Mixed Methods: định tính bổ trợ định lượng)"
              },
              {
                "id": "b",
                "text": "Thuần túy định lượng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Kết hợp định tính (hiệu chỉnh thang đo) rồi đến định lượng (kiểm định mô hình) là thiết kế hỗn hợp nối tiếp khám phá.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "res_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Đâu là phát biểu vấn đề nghiên cứu (Research Problem) tốt nhất?",
            "options": [
              {
                "id": "d",
                "text": "Làm giàu từ bán hàng livestream trên mạng xã hội."
              },
              {
                "id": "c",
                "text": "Các yếu tố nào tác động đến ý định tiếp tục sử dụng ứng dụng giao đồ ăn của sinh viên tại TP.HCM?"
              },
              {
                "id": "a",
                "text": "Thương mại điện tử ở Việt Nam hiện nay."
              },
              {
                "id": "b",
                "text": "Tại sao người dùng thích mua sắm online?"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Vấn đề nghiên cứu tốt phải cụ thể về biến số (các yếu tố → ý định tiếp tục sử dụng), đối tượng (sinh viên), phạm vi (TP.HCM) và có thể kiểm chứng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "res_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Trong tiêu chí FINER đánh giá đề tài nghiên cứu, chữ \"F\" (Feasible) đề cập đến yếu tố nào?",
            "options": [
              {
                "id": "b",
                "text": "Tính khả thi về thời gian, ngân sách, khả năng tiếp cận dữ liệu và kỹ năng"
              },
              {
                "id": "d",
                "text": "Tính tuân thủ chuẩn trích dẫn APA"
              },
              {
                "id": "a",
                "text": "Tính mới của mô hình lý thuyết"
              },
              {
                "id": "c",
                "text": "Tính hấp dẫn của tiêu đề bài báo"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Feasible (Khả thi) đánh giá xem nhà nghiên cứu có đủ nguồn lực, thời gian, mẫu dữ liệu và kỹ thuật để hoàn thành đề tài hay không.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "res_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Các nghiên cứu ở nước ngoài cho rằng niềm tin tác động mạnh đến ý định mua trực tuyến. Lý do nào biến việc làm lại ở Việt Nam thành khoảng trống có giá trị?",
            "options": [
              {
                "id": "d",
                "text": "Các bài báo nước ngoài thường khó đọc"
              },
              {
                "id": "b",
                "text": "Chưa có sinh viên nào của trường làm đề tài này"
              },
              {
                "id": "c",
                "text": "Nhóm có nhiều bạn bè để gửi khảo sát"
              },
              {
                "id": "a",
                "text": "Thanh toán khi nhận hàng có thể làm giảm rủi ro, khiến vai trò của niềm tin thay đổi"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khoảng trống bối cảnh cần một lý do lý thuyết cho thấy kết quả có thể khác. Việc chưa ai ở trường làm chưa đủ thuyết phục.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "res_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Bộ dữ liệu có biến \"chi nhánh\" mã 1 đến 4 và biến \"doanh thu\". Phép tính nào có ý nghĩa?",
            "options": [
              {
                "id": "b",
                "text": "Trung bình của mã chi nhánh"
              },
              {
                "id": "c",
                "text": "Độ lệch chuẩn của mã chi nhánh"
              },
              {
                "id": "a",
                "text": "Doanh thu trung bình của từng chi nhánh"
              },
              {
                "id": "d",
                "text": "Tổng của mã chi nhánh và doanh thu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mã chi nhánh là thang định danh nên chỉ dùng để phân nhóm. Doanh thu là thang tỷ lệ nên tính được trung bình theo nhóm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 4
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
      "title": "Bài 2.1: Lý thuyết nền và hai nguồn dữ liệu",
      "summary": "Hiểu vai trò của lý thuyết, đánh giá dữ liệu thứ cấp và chọn cách thu dữ liệu sơ cấp.",
      "contentText": "> Câu hỏi của bài: **có số liệu miễn phí trên mạng rồi, vì sao vẫn phải đi khảo sát?**\n\nHọc xong bài này, bạn chọn được lý thuyết nền, đánh giá được độ tin cậy của dữ liệu có sẵn và chọn được cách thu dữ liệu mới *(CLO1, CLO3, CLO5)*.\n\n## 1. Lý thuyết dùng để làm gì?\n\n**Lý thuyết** là một lời giải thích có hệ thống về việc các khái niệm liên hệ với nhau **như thế nào và vì sao**. Nó giúp bạn chọn biến, dự đoán chiều tác động và giải thích kết quả.\n\n| Lý thuyết | Ý chính | Hay dùng cho |\n| :--- | :--- | :--- |\n| Hành vi dự định (TPB) | Thái độ, chuẩn chủ quan, kiểm soát hành vi dẫn đến ý định | Ý định mua, ý định khởi nghiệp |\n| Chấp nhận công nghệ (TAM) | Hữu ích và dễ dùng dẫn đến thái độ, ý định | Ứng dụng, ví điện tử |\n| Chất lượng dịch vụ (SERVQUAL) | Năm thành phần của chất lượng | Ngân hàng, khách sạn |\n| Kích thích, chủ thể, phản ứng (SOR) | Môi trường tác động cảm xúc rồi hành vi | Livestream, cửa hàng |\n\nChọn lý thuyết vì nó **khớp với câu hỏi**, không phải vì khóa trước đã dùng. Một lý thuyết tốt là đủ. Ghép bốn lý thuyết thường làm mô hình rối.\n\n## 2. Dữ liệu thứ cấp\n\nĐây là dữ liệu đã được người khác thu thập: thống kê nhà nước, báo cáo tài chính, báo cáo ngành, bài báo. Ưu điểm là nhanh, rẻ, quy mô lớn. Nhược điểm là không được thiết kế cho câu hỏi của bạn.\n\n**Năm câu hỏi trước khi dùng:** ai thu thập, để làm gì, bằng cách nào, khi nào, định nghĩa biến có khớp với mình không?\n\n> [!EXAMPLE] Ví dụ 1: Hai con số \"thị trường thương mại điện tử\"\n> **Nguồn A:** doanh số trên bốn sàn lớn, thu bằng công cụ quét dữ liệu.\n> **Nguồn B:** doanh thu bán lẻ trực tuyến gồm sàn, website, mạng xã hội, ước tính từ khảo sát.\n> **Nếu ghép A của năm 2024 với B của năm 2025** để tính tốc độ tăng, kết quả hoàn toàn sai vì hai phạm vi khác nhau.\n> **Cách đúng:** dùng cùng một nguồn cho mọi năm và ghi rõ định nghĩa.\n> **Câu trong bài:** \"Số liệu chỉ gồm bốn sàn lớn, chưa gồm bán hàng qua website và mạng xã hội.\"\n\n> [!TIP] Góc nhìn Việt Nam: đọc kỹ phạm vi của nguồn\n> Metric công bố doanh số bốn sàn lớn năm 2025 đạt 429,7 nghìn tỷ đồng. Cục Thống kê công bố tổng mức bán lẻ hàng hóa và doanh thu dịch vụ tiêu dùng cùng năm đạt 7.008,9 nghìn tỷ đồng.\n> Chia hai số được khoảng 6,1%. Chỉ nên coi đây là phép so sánh thô, vì hai nguồn có cách thu thập khác nhau và con số thứ hai gồm cả dịch vụ như ăn uống, lưu trú.\n> Nguồn: [Metric trên Brands Vietnam](https://www.brandsvietnam.com/congdong/topic/thi-truong-tmdt-viet-nam-nam-2025-nhung-chuyen-dich-dang-chu); [Cục Thống kê, báo cáo năm 2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).\n\n## 3. Dữ liệu sơ cấp\n\nBạn tự thu cho đúng câu hỏi của mình. Bốn cách chính:\n\n- **Khảo sát:** nhiều người, câu hỏi chuẩn hóa.\n- **Phỏng vấn sâu, thảo luận nhóm:** ít người, hiểu sâu.\n- **Quan sát:** thấy hành vi thật thay vì lời kể.\n- **Thực nghiệm:** thay đổi một yếu tố và so sánh các nhóm. Đây là cách mạnh nhất để nói về **nhân quả**.\n\nTrả lời câu hỏi đầu bài: số liệu có sẵn hiếm khi đo đúng khái niệm của bạn, chẳng hạn \"mức hối tiếc sau mua của sinh viên\". Ngược lại, đừng khảo sát điều mà nguồn chính thức đã công bố.\n\n> [!EXAMPLE] Ví dụ 2: Lập bảng nhu cầu dữ liệu\n> **Đề tài:** nhắc hạn có giúp sinh viên tránh quên hủy ứng dụng trả phí không?\n> **Cần quy mô vấn đề:** thứ cấp, tìm báo cáo về dịch vụ đăng ký.\n> **Cần hiểu vì sao quên:** phỏng vấn 8 đến 10 sinh viên.\n> **Cần biết mức phổ biến:** khảo sát 250 sinh viên.\n> **Cần biết nhắc hạn có tác dụng:** thực nghiệm nhỏ, một nhóm được nhắc, một nhóm không, chia ngẫu nhiên.\n> **Lợi ích của bảng:** mỗi dữ liệu gắn với một câu hỏi, không thu thừa.\n\n## Tự kiểm tra trước khi sang bài sau\n\nBạn muốn biết khách có thật sự đọc nhãn dinh dưỡng không. Nên hỏi hay quan sát?\n\n*Đáp án: quan sát, vì người ta thường nói mình đọc nhiều hơn thực tế. Có thể kết hợp hỏi sau khi quan sát để hiểu lý do.*",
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
      "id": "res_i02_art2",
      "moduleId": "res_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Chọn mẫu và kế hoạch điều tra",
      "summary": "So sánh chọn mẫu xác suất, phi xác suất và lập kế hoạch điều tra sáu bước.",
      "contentText": "> Câu hỏi của bài: **1.500 người trả lời khảo sát đăng trên trang cá nhân của bạn. Mẫu lớn vậy đã tốt chưa?**\n\nHọc xong bài này, bạn chọn được cách lấy mẫu phù hợp và viết trung thực về giới hạn của nó *(CLO3, CLO4, CLO5)*.\n\n## 1. Từ tổng thể đến mẫu\n\n- **Tổng thể mục tiêu:** ai, ở đâu, khi nào.\n- **Khung chọn mẫu:** danh sách có thể tiếp cận.\n- **Mẫu:** những người được chọn.\n- **Mẫu trả lời:** những người thực sự trả lời.\n\nMỗi bước đi xuống đều có thể tạo sai lệch. Khung thiếu người, người bận không trả lời, và những ai trả lời thường khác những ai bỏ qua.\n\n## 2. Chọn mẫu xác suất\n\nMỗi phần tử có khả năng được chọn **biết trước và khác 0**.\n\n- **Ngẫu nhiên đơn giản:** bốc thăm từ danh sách.\n- **Hệ thống:** tính bước nhảy $k = N/n$, bắt đầu ngẫu nhiên.\n- **Phân tầng:** chia nhóm theo đặc điểm quan trọng, lấy ở **mọi** nhóm.\n- **Theo cụm:** chia theo nhóm tự nhiên, chọn **một số** cụm rồi khảo sát trong đó.\n\n> [!EXAMPLE] Ví dụ 1: Phân tầng cho một trường đại học\n> Trường có 8.000 sinh viên: Kinh tế 3.600, Công nghệ 2.800, Ngôn ngữ 1.600. Cần mẫu 400.\n> **Tỷ lệ lấy mẫu:** $400/8\\,000 = 5\\%$.\n> **Kinh tế:** 180. **Công nghệ:** 140. **Ngôn ngữ:** 80. Tổng 400.\n> **Khi muốn phân tích riêng khoa Ngôn ngữ:** 80 người có thể ít. Bạn lấy 120 từ khoa này, giảm ở khoa khác, rồi **gán trọng số** khi tính kết quả chung.\n> **Nếu chọn theo cụm:** chọn ngẫu nhiên 10 lớp, khảo sát toàn bộ. Rẻ hơn, nhưng sinh viên cùng lớp giống nhau nên thường kém chính xác hơn với cùng số người.\n\n## 3. Chọn mẫu phi xác suất\n\n- **Thuận tiện:** ai dễ gặp thì hỏi.\n- **Phán đoán:** chọn người phù hợp theo hiểu biết.\n- **Định mức:** đặt chỉ tiêu theo nhóm, rồi tìm cho đủ.\n- **Quả cầu tuyết:** người này giới thiệu người kia.\n\nPhần lớn đề tài sinh viên dùng cách này vì không có danh sách tổng thể. Điều đó chấp nhận được, nếu bạn **nói rõ** và **không suy rộng quá mức**. Kết hợp định mức giúp mẫu bớt lệch.\n\nTrả lời câu hỏi đầu bài: 1.500 người chủ yếu là bạn bè và người giống bạn. Mẫu lớn làm giảm **sai số ngẫu nhiên**, không sửa được **sai lệch hệ thống**. Kết quả chỉ chính xác hơn về một câu trả lời sai.\n\n> [!EXAMPLE] Ví dụ 2: Sai lệch do người không trả lời\n> Gửi khảo sát hài lòng cho 1.000 khách, 200 người trả lời, 60% nói hài lòng.\n> **Giả sử** trong 800 người im lặng, chỉ 35% hài lòng: 280 người.\n> **Tỷ lệ thật:** $(120 + 280)/1\\,000 = 40\\%$, không phải 60%.\n> **Cách giảm:** nhắc lại lịch sự hai lần, bảng hỏi ngắn hơn, so sánh đặc điểm người trả lời với danh sách khách.\n> **Cách viết:** \"Tỷ lệ phản hồi 20%. Kết quả có thể cao hơn thực tế nếu khách không hài lòng ít trả lời hơn.\"\n\n## 4. Kế hoạch điều tra sáu bước\n\n1. Xác định tổng thể.\n2. Tìm khung chọn mẫu.\n3. Chọn cách lấy mẫu.\n4. Tính cỡ mẫu, xem Chương 4.\n5. Thu thập, theo dõi tỷ lệ phản hồi theo nhóm.\n6. Kiểm tra sai số và làm sạch.\n\n**Sai số chọn mẫu** đến từ việc chỉ khảo sát một phần. **Sai số phi chọn mẫu** đến từ câu hỏi dở, người trả lời không thật, nhập liệu sai. Loại thứ hai thường lớn hơn, và tăng cỡ mẫu không chữa được.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm phân tầng với cụm.** Phân tầng lấy ở mọi nhóm. Cụm chỉ lấy ở một số nhóm.\n> **Xếp định mức vào nhóm xác suất.** Định mức là phi xác suất vì người phỏng vấn tự chọn người.\n> **Viết \"mẫu đại diện cho người Việt\"** khi khảo sát thuận tiện qua mạng.\n\n## Tự kiểm tra cuối chương\n\nDanh sách có 1.200 khách, cần 80 người theo cách hệ thống. Bước nhảy là bao nhiêu? Nếu bắt đầu từ số 6 thì người tiếp theo là số mấy?\n\n*Đáp án: bước nhảy 15; người tiếp theo là số 21.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Social Science Research, Bhattacherjee](https://digitalcommons.usf.edu/oa_textbooks/3/), chương về lý thuyết và chọn mẫu.",
      "config": {},
      "estimatedMinutes": 25,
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
      "id": "res_i02_quiz",
      "moduleId": "res_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Dữ liệu & Kế hoạch Chọn mẫu (7 câu • 12 phút)",
      "summary": "Kiểm tra phân loại dữ liệu, kỹ thuật chọn mẫu xác suất/phi xác suất và bài tập chọn mẫu phân tầng.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "res_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Báo cáo tài chính đã kiểm toán của 50 doanh nghiệp niêm yết tải từ Sở Giao dịch Chứng khoán thuộc loại dữ liệu nào?",
            "options": [
              {
                "id": "d",
                "text": "Dữ liệu khảo sát bảng hỏi"
              },
              {
                "id": "c",
                "text": "Dữ liệu thực nghiệm"
              },
              {
                "id": "a",
                "text": "Dữ liệu sơ cấp định tính"
              },
              {
                "id": "b",
                "text": "Dữ liệu thứ cấp (Secondary Data)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Dữ liệu đã được thu thập và công bố sẵn cho mục đích khác trước khi nhà nghiên cứu sử dụng là dữ liệu thứ cấp.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "res_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Kỹ thuật nào sau đây thuộc nhóm Chọn mẫu Xác suất (Probability Sampling)?",
            "options": [
              {
                "id": "b",
                "text": "Chọn mẫu định mức (Quota)"
              },
              {
                "id": "a",
                "text": "Chọn mẫu thuận tiện (Convenience)"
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
            "explanation": "Chọn mẫu phân tầng (Stratified) là kỹ thuật chọn mẫu xác suất; 3 phương án còn lại đều thuộc nhóm phi xác suất.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "res_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Để khảo sát $n = 200$ nhân viên từ danh sách $N = 2{,}000$ người, nhà nghiên cứu chọn ngẫu nhiên người số 7 rồi tiếp tục lấy các số 17, 27, 37... Đây là kỹ thuật nào?",
            "options": [
              {
                "id": "b",
                "text": "Chọn mẫu hệ thống (Systematic Sampling)"
              },
              {
                "id": "a",
                "text": "Ngẫu nhiên đơn giản"
              },
              {
                "id": "d",
                "text": "Chọn mẫu phán đoán"
              },
              {
                "id": "c",
                "text": "Chọn mẫu theo cụm"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bước nhảy $k = 2000/200 = 10$, chọn ngẫu nhiên điểm đầu rồi lấy đều theo chu kỳ $k$ là Chọn mẫu hệ thống.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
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
            "explanation": "Số khách hàng ở Hà Nội = $250 \\times 40\\% = 100$ người.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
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
                "id": "d",
                "text": "Chọn mẫu theo cụm địa lý"
              },
              {
                "id": "c",
                "text": "Chọn mẫu hệ thống"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Snowball Sampling đặc biệt hiệu quả với nhóm đối tượng chuyên biệt, khó tiếp cận và có mạng lưới kết nối nhau.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "res_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Hạn chế lớn nhất của Chọn mẫu Thuận tiện (Convenience Sampling) là gì?",
            "options": [
              {
                "id": "b",
                "text": "Mất nhiều thời gian xây dựng khung chọn mẫu"
              },
              {
                "id": "d",
                "text": "Không dùng được cho khảo sát trực tuyến"
              },
              {
                "id": "c",
                "text": "Nguy cơ thiên lệch mẫu cao, khó suy rộng kết quả cho toàn bộ tổng thể"
              },
              {
                "id": "a",
                "text": "Chi phí quá cao"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chọn mẫu thuận tiện nhanh và rẻ nhưng dễ bị thiên lệch (chỉ phản ánh nhóm dễ tiếp cận), hạn chế khả năng khái quát hóa.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "res_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm khảo sát 500 người qua các nhóm Facebook về mua sắm. Câu nào viết đúng mức trong báo cáo?",
            "options": [
              {
                "id": "b",
                "text": "Kết quả đại diện cho người tiêu dùng Việt Nam vì mẫu trên 385"
              },
              {
                "id": "d",
                "text": "Kết quả chính xác 95%"
              },
              {
                "id": "c",
                "text": "Kết quả không có giá trị gì vì không chọn ngẫu nhiên"
              },
              {
                "id": "a",
                "text": "Kết quả phản ánh nhóm người trả lời, chủ yếu là người đã quen mua sắm trực tuyến"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mẫu thuận tiện vẫn có ích nhưng phải nêu giới hạn. Cỡ mẫu 385 chỉ có ý nghĩa đại diện khi mẫu được chọn ngẫu nhiên.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 3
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
      "title": "Bài 3.1: Đề cương và tổng quan tài liệu",
      "summary": "Nắm cấu trúc đề cương và viết tổng quan bằng ma trận tổng hợp.",
      "contentText": "> Câu hỏi của bài: **bạn đã tóm tắt kỹ 15 bài báo, vì sao giảng viên vẫn ghi \"chưa phải tổng quan\"?**\n\nHọc xong bài này, bạn dựng được khung đề cương và viết được một đoạn tổng quan có tổng hợp *(CLO1, CLO3, CLO4)*.\n\n## 1. Đề cương là bản hợp đồng\n\n**Đề cương** trả lời: nghiên cứu gì, vì sao đáng làm, làm thế nào, có làm được không. Viết kỹ đề cương tiết kiệm rất nhiều thời gian về sau, vì sửa mô hình trên giấy rẻ hơn sửa sau khi đã khảo sát.\n\n| Phần | Câu hỏi phải trả lời |\n| :--- | :--- |\n| Tên đề tài | Biến nào, đối tượng nào, ở đâu? |\n| Lý do chọn | Vì sao đáng quan tâm? |\n| Mục tiêu, câu hỏi | Muốn biết chính xác điều gì? |\n| Tổng quan | Đã biết gì, còn thiếu gì? |\n| Mô hình, giả thuyết | Dự đoán điều gì, vì sao? |\n| Phương pháp | Lấy dữ liệu và phân tích ra sao? |\n| Tiến độ | Khi nào xong từng việc? |\n| Tài liệu tham khảo | Dựa vào những nguồn nào? |\n\n**Kiểm tra tính nhất quán:** mỗi câu hỏi phải có mục tiêu, giả thuyết, câu trong bảng hỏi và phép phân tích tương ứng. Đây là điều người chấm soi kỹ nhất.\n\n> [!EXAMPLE] Ví dụ 1: Bảng soi tính nhất quán\n> **Câu hỏi 1:** mô tả sản phẩm có làm giảm hối tiếc không? **Giả thuyết:** tác động ngược chiều. **Thang đo:** MT1 đến MT4, HT1 đến HT3. **Phân tích:** hồi quy. Đủ.\n> **Câu hỏi 2:** nam và nữ có khác nhau không? **Giả thuyết:** thiếu. **Phân tích:** thiếu.\n> **Giả thuyết 3:** thu nhập tác động đến hối tiếc. **Bảng hỏi:** không có câu nào về thu nhập.\n> **Sửa:** thêm kiểm định khác biệt cho câu hỏi 2, thêm câu thu nhập hoặc bỏ giả thuyết 3.\n\n## 2. Tìm tài liệu\n\nDùng Google Scholar và thư viện điện tử của trường. Mẹo tìm:\n\n- Đặt cụm từ trong ngoặc kép: `\"purchase regret\"`.\n- Kết hợp từ khóa: `\"livestream\" \"impulse buying\" Vietnam`.\n- Mở bài tốt nhất, xem danh mục tài liệu (đi ngược) và mục \"Trích dẫn bởi\" (đi xuôi).\n\nĐánh giá nguồn: có bình duyệt không, phương pháp có rõ không, có bị rút lại không. Cẩn thận với tạp chí chỉ cần trả tiền là đăng.\n\n## 3. Ma trận tổng hợp\n\nTóm tắt lần lượt từng bài chưa phải là tổng quan. Tổng quan là **sắp xếp tri thức theo chủ đề** để thấy điểm giống, khác và thiếu.\n\n> [!EXAMPLE] Ví dụ 2: Từ danh sách đến tổng hợp\n> **Ma trận (giả định):** Bài A, mẫu người đi làm, áp lực thời gian làm tăng hối tiếc. Bài B, sinh viên, tác động yếu. Bài C, sinh viên, tác động mạnh khi không được đổi trả.\n> **Viết kiểu liệt kê:** \"A nghiên cứu... B nghiên cứu... C nghiên cứu...\"\n> **Viết kiểu tổng hợp:** \"Các nghiên cứu thống nhất rằng áp lực thời gian có liên quan đến hối tiếc (A, B, C), nhưng khác nhau về độ mạnh. Sự khác biệt có thể đến từ chính sách đổi trả, yếu tố mà A và B không xem xét.\"\n> **Khoảng trống lộ ra tự nhiên:** vai trò của chính sách đổi trả.\n\nNếu dùng AI để tìm hoặc tóm tắt bài, hãy mở từng bài gốc. AI có thể tạo ra bài báo không tồn tại, và một nguồn giả đủ làm mất uy tín cả đề cương.\n\n## Tự kiểm tra trước khi sang bài sau\n\nĐoạn tổng quan có sáu câu, câu nào cũng bắt đầu bằng tên một tác giả. Dấu hiệu gì? Sửa thế nào?\n\n*Đáp án: đang liệt kê. Hãy bắt đầu câu bằng ý chính hoặc điểm đồng thuận, đưa tên các tác giả vào ngoặc.*",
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
      "id": "res_i03_art2",
      "moduleId": "res_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Mô hình nghiên cứu và giả thuyết",
      "summary": "Phân biệt các loại biến, lập luận cho từng giả thuyết và vẽ mô hình gọn.",
      "contentText": "> Câu hỏi của bài: **mô hình có 12 mũi tên trông rất đẹp. Vì sao thường là dấu hiệu xấu?**\n\nHọc xong bài này, bạn xây được mô hình với vai trò biến đúng và viết được giả thuyết có lý lẽ *(CLO1, CLO3, CLO6)*.\n\n## 1. Bốn vai trò của biến\n\n- **Biến độc lập:** yếu tố tác động.\n- **Biến phụ thuộc:** kết quả cần giải thích.\n- **Biến trung gian:** nằm giữa, giải thích **vì sao** X dẫn đến Y.\n- **Biến điều tiết:** thay đổi **độ mạnh hoặc chiều** của quan hệ, trả lời \"khi nào, với ai\".\n\nThêm **biến kiểm soát** như tuổi, thu nhập, được đưa vào để loại bớt ảnh hưởng gây nhiễu.\n\n> [!EXAMPLE] Ví dụ 1: Trung gian hay điều tiết?\n> **Quan hệ gốc:** đánh giá sao cao làm tăng ý định mua.\n> **Trung gian:** đánh giá cao làm khách **tin** hơn, tin hơn thì muốn mua. Niềm tin là trung gian.\n> **Điều tiết:** tác động của đánh giá mạnh hơn với **người mua lần đầu**, yếu hơn với khách quen. Kinh nghiệm mua là điều tiết.\n> **Phép thử:** X có làm thay đổi biến này không? Có thì nghĩ đến trung gian. Không, nhưng biến này làm quan hệ mạnh hay yếu đi, thì nghĩ đến điều tiết.\n> **Đánh giá sao không làm bạn trở thành khách quen**, nên kinh nghiệm không thể là trung gian ở đây.\n\n## 2. Viết giả thuyết\n\nGiả thuyết tốt nêu rõ biến, chiều tác động, đối tượng và có thể bị bác bỏ. Trước mỗi giả thuyết phải có một đoạn lập luận theo ba ý: **lý thuyết nói gì**, **nghiên cứu trước tìm thấy gì**, **trong bối cảnh này vì sao vẫn đúng hoặc khác đi**.\n\n> [!EXAMPLE] Ví dụ 2: Một đoạn lập luận mẫu\n> **Lý thuyết:** khi thông tin sản phẩm rõ, kỳ vọng của người mua sát với thực tế hơn.\n> **Nghiên cứu trước:** các bài về mua sắm trực tuyến cho thấy mô tả chi tiết đi cùng với ít thất vọng hơn (dẫn nguồn thật vào đây).\n> **Bối cảnh:** trong livestream, người xem quyết định trong vài phút và ít đọc lại mô tả, nên lời nói của người bán càng quan trọng.\n> **Giả thuyết H1:** \"Mức độ mô tả sản phẩm đầy đủ trong livestream có tác động ngược chiều đến sự hối tiếc sau mua của sinh viên.\"\n> **Điều gì bác bỏ được H1?** Hệ số không có ý nghĩa thống kê hoặc mang dấu dương.\n\n## 3. Mô hình gọn là mô hình tốt\n\nMỗi mũi tên là một lời hứa: phải có lập luận, có thang đo, có đủ mẫu. Mười hai mũi tên với 200 phiếu thường dẫn đến lập luận sơ sài và bảng hỏi dài khiến người trả lời đánh bừa. Với tiểu luận nhóm, **ba đến năm giả thuyết** được lập luận kỹ là hợp lý.\n\n**Thêm yếu tố mới thế nào cho đúng?** Đề cương khuyến khích sáng tạo, nhưng sáng tạo không phải là thêm biến ngẫu nhiên. Hãy bắt đầu từ phỏng vấn hoặc điều các bài trước chưa giải thích được, rồi chứng minh yếu tố đó khác với những biến đã có.\n\n## 4. Kế thừa thang đo\n\nTìm thang đo đã kiểm định, ghi nguồn, dịch sang tiếng Việt rồi nhờ người khác dịch ngược để kiểm tra nghĩa. Sau đó phỏng vấn thử vài người xem họ có hiểu đúng không. Thay đổi gì phải ghi lại.\n\n## Tự kiểm tra trước khi sang bài sau\n\n\"Quảng cáo làm tăng nhận biết thương hiệu, nhận biết làm tăng ý định mua.\" Nhận biết là biến gì?\n\n*Đáp án: biến trung gian, vì nhận tác động từ quảng cáo rồi truyền đến ý định mua.*",
      "config": {},
      "estimatedMinutes": 25,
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
      "id": "res_i03_art3",
      "moduleId": "res_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Tóm tắt và trình bày dữ liệu trong đề cương",
      "summary": "Lập bảng tần số, phân tổ và chọn biểu đồ đúng để thể hiện vấn đề nghiên cứu.",
      "contentText": "> Câu hỏi của bài: **cùng một số liệu, vì sao biểu đồ của bạn làm người xem hiểu sai?**\n\nHọc xong bài này, bạn trình bày được dữ liệu định tính, định lượng bằng bảng và biểu đồ trung thực *(CLO2, CLO3, CLO5)*.\n\n## 1. Vì sao cần ngay từ đề cương?\n\nPhần đặt vấn đề thuyết phục hơn khi có số liệu được trình bày gọn. Kết quả khảo sát thử cũng cần tóm tắt trước khi làm chính thức.\n\n## 2. Dữ liệu định tính\n\nDùng **bảng tần số** (số lượng) và **tần suất** (tỷ lệ). Biểu đồ thanh hợp với so sánh. Biểu đồ tròn chỉ dùng khi có ít nhóm và các phần cộng lại thành 100%.\n\n> [!TIP] Góc nhìn Việt Nam: khi nào dùng biểu đồ tròn?\n> Năm 2025, cơ cấu GDP Việt Nam gồm nông, lâm, thủy sản 11,64%; công nghiệp và xây dựng 37,65%; dịch vụ 42,75%; thuế sản phẩm trừ trợ cấp 7,96%. Bốn phần cộng lại đúng 100%, nên biểu đồ tròn phù hợp.\n> Ngược lại, tỷ lệ người dùng từng mạng xã hội không cộng thành 100% vì một người dùng nhiều mạng. Khi đó phải dùng biểu đồ thanh.\n> Nguồn: [Cục Thống kê, báo cáo năm 2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).\n\n## 3. Dữ liệu định lượng và phân tổ\n\nKhi có nhiều giá trị, ta chia thành các tổ. Khoảng cách tổ đều:\n\n$$h = \\frac{x_{max} - x_{min}}{k}$$\n\ntrong đó $k$ là số tổ, thường từ 5 đến 10. Các tổ phải **không chồng lên nhau** và **không bỏ sót**.\n\n> [!EXAMPLE] Ví dụ 1: Phân tổ chi tiêu cà phê của 40 sinh viên\n> Giá trị nhỏ nhất 10, lớn nhất 110 nghìn đồng một tuần. Chọn 5 tổ.\n> **Khoảng cách tổ:** $h = (110 - 10)/5 = 20$ nghìn.\n> **Từ 10 đến dưới 30:** 8 người, 20%.\n> **Từ 30 đến dưới 50:** 14 người, 35%.\n> **Từ 50 đến dưới 70:** 10 người, 25%.\n> **Từ 70 đến dưới 90:** 5 người, 12,5%.\n> **Từ 90 đến 110:** 3 người, 7,5%.\n> **Đọc kết quả:** 55% chi dưới 50 nghìn. Phân phối lệch về bên phải, nên trung vị sẽ mô tả \"người điển hình\" tốt hơn trung bình.\n> **Lỗi cần tránh:** ghi \"10–30\" và \"30–50\", vì người chi đúng 30 thuộc cả hai tổ.\n\n## 4. Chọn biểu đồ\n\n| Mục đích | Biểu đồ |\n| :--- | :--- |\n| So sánh các nhóm | Thanh |\n| Xem phân phối | Tần số (*histogram*) |\n| Theo thời gian | Đường |\n| Quan hệ hai biến số | Phân tán |\n| So sánh phân phối nhiều nhóm | Hộp |\n\n> [!EXAMPLE] Ví dụ 2: Trục cắt cụt\n> Điểm hài lòng của hai chi nhánh là 4,1 và 4,3 trên thang 5.\n> **Biểu đồ thanh có trục từ 4,0:** thanh thứ hai cao gấp **ba** lần thanh thứ nhất, vì $0{,}3/0{,}1 = 3$.\n> **Trục từ 0:** hai thanh gần như bằng nhau, đúng với chênh lệch khoảng 5%.\n> **Quy tắc:** biểu đồ **thanh** phải bắt đầu từ 0. Biểu đồ **đường** có thể không, nhưng cần ghi rõ.\n\nMỗi biểu đồ cần tên, đơn vị, nguồn, cỡ mẫu. Tránh hiệu ứng ba chiều vì làm méo tỷ lệ. Trong lời văn, đừng đọc lại từng số. Hãy nói **điều đáng chú ý nhất**.\n\n> [!WARNING] Lỗi hay gặp khi lập đề cương\n> **Tổng quan kiểu liệt kê** từng tác giả.\n> **Nhầm trung gian với điều tiết.** Trung gian trả lời \"vì sao\", điều tiết trả lời \"khi nào\".\n> **Dùng biểu đồ tròn cho câu hỏi được chọn nhiều đáp án.**\n\n## Tự kiểm tra cuối chương\n\nKhảo sát 80 người, 28 người chọn ví điện tử. Tần suất là bao nhiêu? Nếu mỗi người được chọn nhiều phương thức thanh toán thì nên dùng biểu đồ gì?\n\n*Đáp án: 35%; dùng biểu đồ thanh vì tổng các tỷ lệ vượt 100%.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Social Science Research, Bhattacherjee](https://digitalcommons.usf.edu/oa_textbooks/3/), chương về lý thuyết và thiết kế nghiên cứu.\n- [OpenStax Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), chương 2 về trình bày dữ liệu.",
      "config": {},
      "estimatedMinutes": 20,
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
      "sortOrder": 3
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
      "title": "Quiz Chương 3: Đề cương & Mô hình Nghiên cứu (8 câu • 14 phút)",
      "summary": "Kiểm tra cấu trúc đề cương, nhận diện biến độc lập/phụ thuộc/trung gian/điều tiết và cách tổng quan tài liệu.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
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
                "id": "c",
                "text": "Biến trung gian (Mediator)"
              },
              {
                "id": "b",
                "text": "Biến phụ thuộc"
              },
              {
                "id": "d",
                "text": "Biến kiểm soát"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Niềm tin khách hàng nhận tác động từ Chất lượng website và truyền dẫn tác động đó sang Ý định mua hàng → Biến trung gian.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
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
                "id": "c",
                "text": "Biến trung gian"
              },
              {
                "id": "b",
                "text": "Biến phụ thuộc"
              },
              {
                "id": "d",
                "text": "Biến nhiễu không đo được"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Biến làm thay đổi cường độ (mạnh hơn/yếu hơn) của mối quan hệ X → Y là Biến điều tiết (Moderator).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "res_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Cách viết Tổng quan tài liệu (Literature Review) nào được đánh giá cao nhất về tính khoa học?",
            "options": [
              {
                "id": "d",
                "text": "Sao chép nguyên văn phần tóm tắt (Abstract) của 10 bài báo trước"
              },
              {
                "id": "c",
                "text": "Chỉ trích dẫn sách giáo khoa đại cương và bài báo trên mạng xã hội"
              },
              {
                "id": "b",
                "text": "Tổng hợp, so sánh theo chủ đề/biến số, chỉ ra điểm đồng thuận, mâu thuẫn và khoảng trống nghiên cứu"
              },
              {
                "id": "a",
                "text": "Tóm tắt lần lượt từng bài báo theo thứ tự bảng chữ cái tên tác giả"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tổng quan tài liệu tốt phải tổng hợp theo chủ đề/khái niệm và phê phán để làm nổi bật khoảng trống nghiên cứu.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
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
                "id": "c",
                "text": "digital transformation -SME"
              },
              {
                "id": "d",
                "text": "NOT \"digital transformation\""
              },
              {
                "id": "b",
                "text": "\"digital transformation\" AND SME"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Dấu ngoặc kép \"...\" tìm chính xác cụm từ và toán tử AND bắt buộc xuất hiện cả hai điều kiện.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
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
                "id": "c",
                "text": "Kết quả chạy hồi quy thực tế trên bộ dữ liệu đã thu thập"
              },
              {
                "id": "b",
                "text": "Mô hình và giả thuyết nghiên cứu"
              },
              {
                "id": "d",
                "text": "Kế hoạch chọn mẫu và tiến độ thực hiện"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đề cương được lập TRƯỚC khi thu thập dữ liệu, nên chưa có kết quả chạy hồi quy thực tế (phần đó thuộc Báo cáo nghiên cứu cuối cùng).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "res_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Tại sao nên kế thừa thang đo đã được công bố trên các tạp chí uy tín quốc tế thay vì tự nghĩ hoàn toàn câu hỏi mới?",
            "options": [
              {
                "id": "b",
                "text": "Vì thang đo đã qua kiểm định độ tin cậy và giá trị cấu trúc, giúp tăng tính khoa học và dễ so sánh kết quả"
              },
              {
                "id": "c",
                "text": "Vì luôn ngắn hơn và không cần dịch sang tiếng Việt"
              },
              {
                "id": "a",
                "text": "Vì không cần xin phép hay trích dẫn nguồn"
              },
              {
                "id": "d",
                "text": "Vì tự động đạt Cronbach’s Alpha = 1.0"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Kế thừa (có trích dẫn và hiệu chỉnh phù hợp bối cảnh) đảm bảo giá trị nội dung và độ tin cậy cao hơn so với tự tạo từ đầu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "res_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát cho thấy khuyến mãi làm tăng ý định mua, nhưng chỉ ở người ít trung thành với thương hiệu. Vẽ mô hình thế nào cho đúng?",
            "options": [
              {
                "id": "b",
                "text": "Lòng trung thành là biến trung gian giữa khuyến mãi và ý định mua"
              },
              {
                "id": "d",
                "text": "Khuyến mãi là biến điều tiết của lòng trung thành"
              },
              {
                "id": "a",
                "text": "Lòng trung thành là biến điều tiết quan hệ giữa khuyến mãi và ý định mua"
              },
              {
                "id": "c",
                "text": "Ý định mua là biến độc lập"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tác động thay đổi theo mức trung thành nên trung thành là biến điều tiết. Trung gian đòi hỏi khuyến mãi làm thay đổi lòng trung thành rồi mới tác động đến ý định.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "res_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Đề cương có câu hỏi \"Thu nhập có ảnh hưởng đến ý định mua không?\" nhưng bảng hỏi không có câu nào về thu nhập. Lỗi này là gì và xử lý ra sao?",
            "options": [
              {
                "id": "d",
                "text": "Lỗi trích dẫn; cần thêm tài liệu tham khảo"
              },
              {
                "id": "b",
                "text": "Không phải lỗi; có thể đoán thu nhập từ độ tuổi"
              },
              {
                "id": "c",
                "text": "Lỗi chọn mẫu; cần tăng số phiếu"
              },
              {
                "id": "a",
                "text": "Thiếu nhất quán; thêm câu thu nhập vào bảng hỏi hoặc bỏ câu hỏi nghiên cứu này"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mỗi câu hỏi nghiên cứu phải có dữ liệu để trả lời. Nên kiểm tra điều này trước khi khảo sát vì sau đó không bổ sung được.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 4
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
      "title": "Bài thuyết trình nhóm (20%): Đề cương nghiên cứu & Tổng quan tài liệu",
      "summary": "Nộp link Slide thuyết trình + Đề cương nghiên cứu (Google Slides/Canva/Docs) chấm theo rubric thuyết trình của đề cương 077317.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung và lập luận phải do bạn viết. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu bài thuyết trình nhóm (20% Tổng điểm • Đóng góp CLO1, CLO2, CLO3, CLO4, CLO5, CLO6)\n- **Chủ đề**: Chọn 1 đề tài nghiên cứu thực nghiệm trong kinh doanh số hoặc quản trị doanh nghiệp tại Việt Nam.\n- **Nội dung bắt buộc trong Đề cương & Slide**:\n  1. Tên đề tài, Lý do chọn đề tài & Khoảng trống nghiên cứu (*Research Gap*).\n  2. Mục tiêu, Câu hỏi, Đối tượng & Phạm vi nghiên cứu.\n  3. Ma trận tổng hợp tối thiểu **8–10 bài báo khoa học** (có trích dẫn APA 7).\n  4. **Mô hình nghiên cứu đề xuất**, hệ thống giả thuyết ($H_1, H_2, \\dots$) và **Kế hoạch chọn mẫu** dự kiến.\n- **Hình thức nộp**: Dán đường dẫn công khai (chế độ *Anyone with link can view*) của Google Slides / Canva / Google Docs.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Nội dung phong phú",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đầy đủ hoặc vượt yêu cầu, không thiếu nội dung quan trọng."
          },
          {
            "criterion": "Nội dung khoa học",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Chính xác; tổng quan có chiều sâu, khoảng trống, mô hình và giả thuyết chặt chẽ."
          },
          {
            "criterion": "Cấu trúc bài thuyết trình",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Bố cục bài và slide hợp lý, mạch lạc."
          },
          {
            "criterion": "Tính trực quan",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Slide dễ nhìn, sơ đồ mô hình rõ ràng."
          },
          {
            "criterion": "Kỹ năng trình bày",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Dẫn dắt vấn đề và lập luận thuyết phục."
          },
          {
            "criterion": "Tương tác cử chỉ",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Giao tiếp bằng mắt và cử chỉ tốt."
          },
          {
            "criterion": "Quản lý thời gian",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đúng thời lượng, linh hoạt theo tình huống."
          },
          {
            "criterion": "Trả lời câu hỏi",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Trả lời đầy đủ, rõ ràng, thỏa đáng."
          },
          {
            "criterion": "Phối hợp nhóm",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Các thành viên chia sẻ, hỗ trợ nhau khi trình bày và trả lời."
          }
        ]
      },
      "estimatedMinutes": 45,
      "sortOrder": 5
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
      "title": "Bài 4.1: Cỡ mẫu và cách thu thập dữ liệu",
      "summary": "Tính cỡ mẫu theo ba cách, phân biệt điều tra định tính với định lượng và chọn hình thức thu thập.",
      "contentText": "> Câu hỏi của bài: **bao nhiêu phiếu là đủ? Vì sao câu trả lời \"385\" không phải lúc nào cũng đúng?**\n\nHọc xong bài này, bạn tính được cỡ mẫu theo mục đích phân tích và chọn được cách thu thập dữ liệu *(CLO2, CLO3)*.\n\n## 1. Xác định tổng thể trước\n\nViết đủ ba ý: **ai, ở đâu, khi nào**. Ví dụ: \"Sinh viên đại học chính quy tại TP.HCM đã mua hàng qua livestream trong ba tháng gần nhất\". Câu này cũng cho bạn **câu hỏi gạn lọc** ở đầu bảng hỏi.\n\n## 2. Ba cách tính cỡ mẫu\n\n**Cách 1, ước lượng tỷ lệ, không biết quy mô tổng thể** (Cochran):\n\n$$n = \\frac{Z^2 \\, p(1-p)}{e^2}$$\n\nVới độ tin cậy 95% ($Z = 1{,}96$), $p = 0{,}5$, sai số $e = 5\\%$, ta được 384,16, làm tròn **lên** thành 385.\n\n**Cách 2, biết quy mô tổng thể** (Yamane):\n\n$$n = \\frac{N}{1 + N e^2}$$\n\n**Cách 3, theo phép phân tích:** EFA cần ít nhất 5 quan sát cho mỗi biến đo lường và từ 100 trở lên. Hồi quy nên có ít nhất $50 + 8m$, với $m$ là số biến độc lập.\n\n> [!EXAMPLE] Ví dụ 1: Một đề tài, bốn con số\n> Khoa có 2.400 sinh viên. Mô hình có 4 biến độc lập, tổng cộng 24 câu Likert.\n> **Yamane:** $2\\,400/(1 + 2\\,400 \\times 0{,}0025) = 2\\,400/7 \\approx 343$.\n> **EFA:** $24 \\times 5 = 120$.\n> **Hồi quy:** $50 + 8 \\times 4 = 82$.\n> **Nếu mục tiêu là mô tả tỷ lệ của khoa** và chọn mẫu ngẫu nhiên: cần 343.\n> **Nếu mục tiêu là kiểm định mô hình:** 120 là tối thiểu. Nên có từ 200 vì mức tối thiểu cho kết quả kém ổn định.\n> **Trừ hao:** dự kiến 15% phiếu lỗi thì thu $200/0{,}85 \\approx 236$ phiếu.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Con số 385 đi với mục đích **ước lượng tỷ lệ** và **chọn mẫu ngẫu nhiên**. Viện dẫn nó cho mẫu thuận tiện không làm mẫu đại diện hơn.\n\n## 3. Định tính và định lượng khi ra hiện trường\n\n| | Định tính | Định lượng |\n| :--- | :--- | :--- |\n| Công cụ | Dàn bài gợi mở | Bảng hỏi chuẩn hóa |\n| Số người | Đến khi thông tin bão hòa | Tính trước |\n| Người hỏi | Linh hoạt, đào sâu | Hỏi giống nhau với mọi người |\n| Sản phẩm | Chủ đề, trích lời | Bảng số, kiểm định |\n\n**Bão hòa** nghĩa là phỏng vấn thêm mà không xuất hiện ý mới.\n\n> [!EXAMPLE] Ví dụ 2: Phân tích năm câu trả lời phỏng vấn\n> **Câu hỏi:** \"Kể về lần gần nhất bạn hối tiếc sau khi mua qua livestream.\"\n> **Người 1:** \"Người bán đếm ngược, em bấm luôn.\" **Mã:** áp lực thời gian.\n> **Người 2:** \"Áo mỏng hơn em tưởng.\" **Mã:** mô tả chưa đủ.\n> **Người 3:** \"Bạn em mua nên em mua theo.\" **Mã:** ảnh hưởng xã hội.\n> **Người 4:** \"Chỉ còn 5 cái, em sợ hết.\" **Mã:** áp lực khan hiếm.\n> **Người 5:** \"Lên hình màu khác hẳn.\" **Mã:** mô tả chưa đủ.\n> **Gom thành chủ đề:** áp lực (1, 4), thông tin sản phẩm (2, 5), xã hội (3).\n> **Bước tiếp theo:** ba chủ đề trở thành ba biến độc lập trong mô hình. Không ghi \"40% khách bị áp lực\" vì mẫu định tính không dùng để tính tỷ lệ.\n\n## 4. Hình thức thu thập định lượng\n\n- **Trực tuyến:** nhanh, rẻ, nhưng bỏ sót người ít dùng mạng.\n- **Trực tiếp:** tỷ lệ trả lời cao, tốn công, người trả lời dễ nói điều \"đẹp lòng\".\n- **Điện thoại:** phải ngắn.\n- **Thực nghiệm:** chia ngẫu nhiên các nhóm.\n\n## Tự kiểm tra trước khi sang bài sau\n\nMô hình có 6 biến độc lập và 32 câu Likert. Mẫu tối thiểu theo EFA và theo hồi quy là bao nhiêu? Chọn con số nào?\n\n*Đáp án: 160 và 98. Chọn con số lớn hơn là 160, rồi cộng phần dự phòng.*",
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
      "id": "res_i04_art2",
      "moduleId": "res_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Bảng câu hỏi tốt và cuộc khảo sát tử tế",
      "summary": "Viết câu hỏi rõ ràng, sắp xếp hợp lý, khảo sát thử, kiểm tra phiếu và bảo vệ người trả lời.",
      "contentText": "> Câu hỏi của bài: **người ta trả lời hết 60 câu của bạn trong 90 giây. Bạn có gì trong tay?**\n\nHọc xong bài này, bạn thiết kế được bảng hỏi, kiểm tra được chất lượng phiếu và tuân thủ đạo đức điều tra *(CLO3, CLO5)*.\n\n## 1. Các dạng câu hỏi\n\n- **Đóng:** một lựa chọn, nhiều lựa chọn, thang Likert. Dễ phân tích.\n- **Mở:** cho người trả lời tự viết. Giàu thông tin, tốn công xử lý. Nên có tối đa một, hai câu.\n- **Gạn lọc:** loại người không thuộc đối tượng.\n- **Kiểm tra chú ý:** ví dụ \"Hãy chọn mức 4 ở câu này\".\n\nCác lựa chọn phải **đủ** và **không chồng nhau**. Thêm \"Khác\" hoặc \"Không áp dụng\" khi cần.\n\n## 2. Sáu lỗi khi viết câu hỏi\n\n> [!EXAMPLE] Ví dụ 1: Chẩn đoán và sửa sáu câu\n> **\"Nhân viên thân thiện và giao hàng nhanh\":** câu hỏi kép. Tách thành hai câu.\n> **\"Bạn có đồng ý rằng dịch vụ tuyệt vời này đáng tiền?\":** dẫn dắt. Sửa: \"Dịch vụ xứng đáng với số tiền tôi trả.\"\n> **\"Bạn có thường xuyên mua không?\":** mơ hồ. Sửa: \"Trong 30 ngày qua, bạn mua bao nhiêu lần?\"\n> **\"Giá trị cảm nhận hưởng thụ của bạn cao\":** thuật ngữ. Sửa: \"Mua sắm ở đây làm tôi thấy vui.\"\n> **\"Tôi không nghĩ là không nên mua lại\":** phủ định hai lần. Sửa: \"Tôi sẽ mua lại.\"\n> **\"Năm ngoái bạn chi bao nhiêu cho cà phê?\":** vượt trí nhớ. Sửa: \"Tuần trước bạn chi bao nhiêu?\"\n\n## 3. Trật tự câu hỏi\n\n1. Lời giới thiệu: ai làm, mục đích, thời gian, bảo mật, quyền dừng.\n2. Câu gạn lọc.\n3. Câu dễ, gần gũi.\n4. Các câu chính, gom theo khái niệm.\n5. Câu nhạy cảm và nhân khẩu học.\n6. Cảm ơn, cách liên hệ.\n\nBảng hỏi nên hoàn thành trong 5 đến 10 phút. Dài hơn thì chất lượng câu trả lời giảm rõ rệt ở phần cuối.\n\n## 4. Chọn thang đo\n\nVới Likert, 5 hoặc 7 mức đều dùng được, nhưng phải **thống nhất** cả bảng và ghi nhãn hai đầu. Mỗi khái niệm nên có từ ba câu trở lên, vì một câu không kiểm tra được độ tin cậy.\n\n## 5. Khảo sát thử và kiểm tra phiếu\n\nCho 15 đến 30 người làm thử, hỏi họ hiểu từng câu thế nào. Sau khi thu chính thức, loại phiếu theo **tiêu chí đặt trước**:\n\n- Không đạt câu gạn lọc.\n- Sai câu kiểm tra chú ý.\n- Chọn cùng một mức cho mọi câu.\n- Thời gian ngắn bất thường.\n- Trùng lặp.\n\n> [!EXAMPLE] Ví dụ 2: Làm sạch 260 phiếu\n> **Thu về:** 260 phiếu.\n> **Không đúng đối tượng:** 14. **Sai câu kiểm tra chú ý:** 17. **Trả lời một mức:** 9. **Dưới 90 giây:** 6 (sau khi đã trừ các nhóm trên).\n> **Còn lại:** $260 - 14 - 17 - 9 - 6 = 214$ phiếu, tức 82,3%.\n> **Viết trong báo cáo:** nêu đủ số thu về, số loại theo từng lý do, số dùng.\n> **Không được:** loại những phiếu \"làm hỏng kết quả\" sau khi đã chạy hồi quy.\n\nVậy 60 câu trong 90 giây cho bạn điều gì? Mỗi câu 1,5 giây, không đủ để đọc. Đó là **nhiễu**, và nên bị loại theo tiêu chí đã công bố.\n\n## 6. Đạo đức trong điều tra\n\n> [!TIP] Góc nhìn Việt Nam: khảo sát cũng là xử lý dữ liệu cá nhân\n> Luật Bảo vệ dữ liệu cá nhân số 91/2025/QH15 có hiệu lực từ 01/01/2026. Luật yêu cầu sự đồng ý tự nguyện, rõ mục đích, và im lặng không phải là đồng ý.\n> Cách an toàn nhất cho khảo sát sinh viên là **không thu** thứ không cần: bỏ họ tên, số điện thoại, tắt tính năng tự ghi email. Nếu có rút thăm quà, thu thông tin liên hệ bằng một biểu mẫu tách riêng và xóa sau khi trao quà.\n> Nguồn: [Thư viện Pháp luật, Luật 91/2025/QH15](https://thuvienphapluat.vn/van-ban/Bo-may-hanh-chinh/Luat-Bao-ve-du-lieu-ca-nhan-2025-so-91-2025-QH15-625628.aspx).\n\nBốn cam kết: tự nguyện, không gây hại, bảo mật, trung thực. Tự điền phiếu cho đủ số là **bịa đặt dữ liệu**, lỗi nặng nhất trong nghiên cứu.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Làm tròn cỡ mẫu xuống.** 384,16 phải thành 385.\n> **Nhầm lỗi câu hỏi kép với dẫn dắt.** Kép là hai ý, dẫn dắt là gài đáp án.\n> **Hỏi thu nhập ngay câu đầu tiên.** Người trả lời dễ bỏ dở.\n\n## Tự kiểm tra cuối chương\n\n\"Độ tuổi của bạn: 18–22, 22–25, trên 25.\" Có hai lỗi, đó là gì?\n\n*Đáp án: tuổi 22 nằm ở hai nhóm và thiếu nhóm dưới 18.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Social Science Research, Bhattacherjee](https://digitalcommons.usf.edu/oa_textbooks/3/), chương về khảo sát và đạo đức nghiên cứu.",
      "config": {},
      "estimatedMinutes": 25,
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
      "id": "res_i04_quiz",
      "moduleId": "res_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Thu thập Dữ liệu & Thang đo (8 câu • 14 phút)",
      "summary": "Kiểm tra tính toán kích thước mẫu, phân biệt 4 thang đo, nhận diện lỗi bảng hỏi và đạo đức điều tra.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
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
            "explanation": "$n = \\frac{1000}{1 + 1000 \\times 0.0025} = \\frac{1000}{3.5} \\approx 285.7 \\Rightarrow 286$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "res_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Biến \"Sàn TMĐT bạn sử dụng thường xuyên nhất (1: Shopee, 2: TikTok Shop, 3: Lazada)\" sử dụng loại thang đo nào?",
            "options": [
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
              },
              {
                "id": "a",
                "text": "Thang đo Định danh (Nominal)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Các con số 1, 2, 3 chỉ dùng để gán nhãn phân loại, không mang ý nghĩa lớn hơn hay nhỏ hơn → Thang Định danh (Nominal).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "res_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Câu hỏi khảo sát: *\"Nhân viên cửa hàng tư vấn nhiệt tình và không gian cửa hàng sạch sẽ\"* mắc lỗi thiết kế nào?",
            "options": [
              {
                "id": "b",
                "text": "Câu hỏi kép (Double-barreled question)"
              },
              {
                "id": "d",
                "text": "Lỗi chọn mẫu thuận tiện"
              },
              {
                "id": "c",
                "text": "Thiếu thang đo tỷ lệ"
              },
              {
                "id": "a",
                "text": "Câu hỏi quá ngắn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu gộp 2 ý độc lập (\"tư vấn nhiệt tình\" và \"không gian sạch sẽ\"), cần tách thành 2 phát biểu riêng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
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
            "explanation": "Kích thước mẫu tối thiểu $= 5 \\times 30 = 150$ quan sát.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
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
            "explanation": "Pilot Test giúp tinh chỉnh câu chữ, luồng câu hỏi và phát hiện lỗi trước khi triển khai diện rộng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "res_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Hành vi tự ý nhân bản 50 phiếu khảo sát cho đủ cỡ mẫu $n = 200$ vi phạm nguyên tắc đạo đức nghiên cứu nào?",
            "options": [
              {
                "id": "b",
                "text": "Bịa đặt dữ liệu (Data Fabrication) — vi phạm nghiêm trọng tính trung thực khoa học"
              },
              {
                "id": "a",
                "text": "Tôn trọng quyền riêng tư"
              },
              {
                "id": "d",
                "text": "Vi phạm định dạng APA 7"
              },
              {
                "id": "c",
                "text": "Thiếu câu hỏi gạn lọc"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tự tạo hoặc nhân bản dữ liệu không có thật là hành vi bịa đặt dữ liệu (Fabrication), bị nghiêm cấm tuyệt đối trong nghiên cứu khoa học.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "res_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Mô hình có 5 biến độc lập và 28 câu Likert. Nhóm dự kiến 20% phiếu lỗi. Cần thu tối thiểu bao nhiêu phiếu để đủ cho cả EFA (tỷ lệ 5:1) và hồi quy (50 + 8m)?",
            "options": [
              {
                "id": "b",
                "text": "140 phiếu"
              },
              {
                "id": "a",
                "text": "175 phiếu"
              },
              {
                "id": "c",
                "text": "113 phiếu"
              },
              {
                "id": "d",
                "text": "168 phiếu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "EFA cần 140, hồi quy cần 90, chọn 140. Trừ hao 20%: 140 / 0,8 = 175. Nếu nhân 140 với 1,2 được 168 thì sau khi loại 20% chỉ còn khoảng 134.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "res_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Sau khi chạy hồi quy, nhóm thấy nếu bỏ 12 phiếu thì giả thuyết chính có ý nghĩa thống kê. Nên làm gì?",
            "options": [
              {
                "id": "b",
                "text": "Loại 12 phiếu và không nhắc đến"
              },
              {
                "id": "c",
                "text": "Loại 12 phiếu rồi thu thêm 12 phiếu khác cho đến khi đạt"
              },
              {
                "id": "d",
                "text": "Sửa câu trả lời của 12 phiếu về mức trung bình"
              },
              {
                "id": "a",
                "text": "Giữ 12 phiếu nếu chúng không vi phạm tiêu chí loại đã đặt trước"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tiêu chí loại phiếu phải đặt trước và áp dụng cho mọi phiếu. Loại theo kết quả mong muốn là thao túng dữ liệu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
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
      "title": "Bài 5.1: Làm sạch, khám phá và mô tả dữ liệu",
      "summary": "Nhập dữ liệu vào SPSS, phát hiện lỗi, xử lý giá trị thiếu và mô tả đúng loại biến.",
      "contentText": "> Câu hỏi của bài: **vì sao người có kinh nghiệm luôn nhìn dữ liệu rất lâu trước khi chạy bất kỳ kiểm định nào?**\n\nHọc xong bài này, bạn làm sạch được một bộ dữ liệu khảo sát và chọn đúng cách mô tả cho từng biến *(CLO2, CLO3, CLO5)*.\n\n## 1. Đưa dữ liệu vào SPSS\n\nSPSS có hai cửa sổ: **Variable View** để khai báo biến và **Data View** để xem số liệu. Với mỗi biến cần khai báo: tên, nhãn, giá trị (*Values*), giá trị thiếu (*Missing*), thang đo (*Measure*).\n\nBa nguyên tắc: giữ nguyên **bản gốc**, làm việc trên bản sao, ghi lại mọi thay đổi. SPSS cho phép lưu cú pháp (*Syntax*) để chạy lại toàn bộ các bước.\n\n## 2. Khám phá dữ liệu\n\nChạy bảng tần số cho mọi biến và tìm:\n\n- **Giá trị ngoài khoảng:** số 7 trên thang 5 mức.\n- **Mâu thuẫn logic:** 19 tuổi nhưng có 15 năm kinh nghiệm.\n- **Giá trị thiếu:** rải rác hay dồn vào một câu?\n- **Giá trị ngoại lai:** quá xa phần còn lại.\n\n> [!EXAMPLE] Ví dụ 1: Bốn điều bất thường trong 214 phiếu\n> **Câu HL2 có giá trị 55:** gõ nhầm số 5. Đối chiếu phiếu gốc rồi sửa.\n> **Chi tiêu cà phê 2.000 nghìn đồng một tuần:** hỏi lại được thì hỏi. Nếu người đó mua cho cả công ty thì không thuộc đối tượng.\n> **Câu thu nhập thiếu 31 phiếu (14,5%):** thiếu có hệ thống, người ta ngại trả lời. Không tự điền trung bình. Báo cáo rõ và cân nhắc phân tích riêng.\n> **Câu TT3 thiếu 2 phiếu:** rất ít, có thể loại phiếu đó khỏi phép tính.\n> **Quy tắc:** ngoại lai là **câu hỏi**, không phải mặc nhiên là lỗi.\n\n**Câu hỏi nghịch đảo** cần đổi chiều trước khi tính: với thang 5, $x_{mới} = 6 - x_{cũ}$. Quên bước này làm độ tin cậy của thang đo tụt mạnh.\n\n## 3. Mô tả dữ liệu định tính\n\nDùng tần số, tỷ lệ và bảng chéo. Khi so sánh các nhóm khác cỡ, phải so **tỷ lệ**, không so số lượng.\n\n## 4. Mô tả dữ liệu định lượng\n\n| Khía cạnh | Chỉ số |\n| :--- | :--- |\n| Trung tâm | Trung bình, trung vị, mode |\n| Phân tán | Khoảng biến thiên, độ lệch chuẩn, hệ số biến thiên |\n| Hình dạng | Độ lệch, độ nhọn, biểu đồ tần số |\n\n**Hệ số biến thiên** $CV = s/\\bar{x}$ giúp so sánh độ phân tán của các biến khác đơn vị.\n\n> [!EXAMPLE] Ví dụ 2: Trung bình giống nhau, câu chuyện khác nhau\n> **Câu A** (100 người): 100 người chọn mức 3. Trung bình 3,0, độ lệch chuẩn 0.\n> **Câu B** (100 người): 50 người chọn 1, 50 người chọn 5. Trung bình 3,0, độ lệch chuẩn khoảng 2,0.\n> **Nếu chỉ báo cáo trung bình:** cả hai đều \"trung lập\".\n> **Thực tế:** câu B cho thấy khách chia thành hai phe đối lập. Đây là phát hiện quan trọng nhất của cuộc khảo sát.\n> **Bước tiếp theo:** xem hai phe khác nhau ở điểm nào, ví dụ khách mới và khách cũ.\n\n> [!TIP] Góc nhìn Việt Nam: trung bình che đi khoảng cách\n> Năm 2025, thu nhập bình quân là 6,0 triệu đồng một người một tháng. Nhóm 20% thu nhập cao nhất đạt 11,8 triệu, nhóm thấp nhất 2,1 triệu.\n> Nếu bài của bạn chỉ dùng con số 6,0 để kết luận về sức mua, bạn đã bỏ qua phần quan trọng nhất. Hãy luôn báo cáo độ phân tán hoặc chia nhóm bên cạnh trung bình.\n> Nguồn: [Cục Thống kê, Khảo sát mức sống dân cư 2025](https://www.nso.gov.vn/wp-content/uploads/2026/07/Thong-cao-bao-chi-ksms2025.pdf).\n\nVậy vì sao nên nhìn dữ liệu thật lâu? Vì phần mềm chạy được trên cả dữ liệu sai và vẫn in ra bảng rất đẹp.\n\n## Tự kiểm tra trước khi sang bài sau\n\nThang 5 mức, câu nghịch đảo \"Tôi thấy phí tiền\" có người chọn 2. Giá trị sau khi đảo là bao nhiêu?\n\n*Đáp án: 4.*",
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
      "id": "res_i05_art2",
      "moduleId": "res_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Thang đo có đáng tin không? Cronbach’s Alpha và EFA",
      "summary": "Hiểu độ tin cậy, giá trị thang đo, đọc bảng Cronbach's Alpha và kết quả EFA.",
      "contentText": "> Câu hỏi của bài: **chiếc cân lúc nào cũng nặng thêm đúng 2 kg. Nó đáng tin cậy hay không?**\n\nHọc xong bài này, bạn kiểm định được độ tin cậy của thang đo, đọc được kết quả EFA và ra quyết định giữ hay bỏ biến có lý lẽ *(CLO2, CLO3)*.\n\n## 1. Tin cậy và giá trị\n\n- **Độ tin cậy:** đo nhiều lần có cho kết quả nhất quán không?\n- **Giá trị:** có đo đúng thứ cần đo không?\n\nChiếc cân ở đầu bài rất **tin cậy** nhưng **không có giá trị**, vì nó nhất quán một cách sai lầm. Tin cậy là điều kiện cần, chưa đủ.\n\nGiá trị gồm **giá trị nội dung** (câu hỏi bao quát khái niệm), **hội tụ** (các câu cùng khái niệm đi với nhau) và **phân biệt** (khác khái niệm thì tách nhau).\n\n## 2. Cronbach’s Alpha\n\n$$\\alpha = \\frac{k}{k-1}\\left(1 - \\frac{\\sum s_i^2}{s_T^2}\\right)$$\n\n$k$ là số câu, $s_i^2$ là phương sai từng câu, $s_T^2$ là phương sai của tổng điểm.\n\n> [!EXAMPLE] Ví dụ 1: Tính tay để hiểu\n> Thang đo hài lòng có 3 câu, phương sai 0,8; 0,9; 1,0. Phương sai của tổng điểm là 6,0.\n> **Tổng phương sai từng câu:** 2,7.\n> **Alpha:** $\\dfrac{3}{2} \\times \\left(1 - \\dfrac{2{,}7}{6{,}0}\\right) = 1{,}5 \\times 0{,}55 = 0{,}825$.\n> **Trực giác:** nếu ba câu không liên quan nhau, phương sai của tổng chỉ bằng 2,7 và alpha bằng 0. Phương sai tổng lớn hơn nhiều vì các câu **cùng lên cùng xuống**.\n\n**Đọc trong SPSS** (*Analyze, Scale, Reliability Analysis*):\n\n- Alpha từ **0,7** trở lên là đạt, từ 0,6 có thể chấp nhận với nghiên cứu khám phá.\n- **Tương quan biến tổng hiệu chỉnh** nên từ **0,3** trở lên.\n- Alpha trên 0,95 có thể là dấu hiệu các câu hỏi gần như lặp lại nhau.\n\n**Đừng xóa biến chỉ vì alpha tăng thêm 0,01.** Trước khi bỏ, hãy đọc lại nội dung. Nếu câu đó đo một khía cạnh quan trọng, bỏ đi làm giảm giá trị nội dung. Alpha tính **riêng cho từng khái niệm**, không gộp cả bảng hỏi.\n\n## 3. Phân tích nhân tố khám phá\n\n**EFA** tìm xem các câu hỏi tự gom thành bao nhiêu nhóm và có đúng như thiết kế không.\n\n| Chỉ số | Ngưỡng thường dùng | Ý nghĩa |\n| :--- | :--- | :--- |\n| KMO | Từ 0,5, tốt khi trên 0,7 | Dữ liệu có hợp để làm EFA |\n| Bartlett | Sig. dưới 0,05 | Các biến có tương quan |\n| Eigenvalue | Từ 1 | Số nhân tố giữ lại |\n| Tổng phương sai trích | Từ 50% | Nhân tố giữ được bao nhiêu thông tin |\n| Hệ số tải | Từ 0,5 | Câu thuộc về nhân tố nào |\n\n**Phép xoay:** *Varimax* giả định các nhân tố không tương quan. *Promax* cho phép tương quan, thường hợp với khái niệm hành vi hơn. Ngưỡng là hướng dẫn, không phải định luật. Khi trích dẫn, hãy ghi nguồn của ngưỡng bạn dùng.\n\n> [!EXAMPLE] Ví dụ 2: Ra quyết định từ ma trận xoay\n> **Dữ liệu:** 214 phiếu, KMO 0,83, Bartlett Sig. dưới 0,001, 3 nhân tố, phương sai trích 64%.\n> **AL1, AL2, AL3** tải lên nhân tố 1: 0,78; 0,81; 0,74. Tốt.\n> **MT1, MT2, MT3** tải lên nhân tố 2: 0,80; 0,76; 0,72. Tốt.\n> **MT4** tải lên nhân tố 1 là 0,48 và nhân tố 2 là 0,51: **tải chéo**, chênh chỉ 0,03.\n> **Đọc lại MT4:** \"Người bán nói quá nhanh nên tôi không nắm được sản phẩm.\" Câu này vừa nói về mô tả, vừa nói về áp lực.\n> **Quyết định:** bỏ MT4 vì lý do **nội dung** và số liệu cùng chỉ về một hướng. Chạy lại EFA và Alpha.\n> **Mỗi lần chỉ bỏ một biến,** vì kết quả của các biến khác thay đổi theo.\n\nSau EFA, tạo **biến đại diện** bằng trung bình các câu trong từng nhân tố để dùng cho hồi quy. Khi mô hình phức tạp hơn, người ta dùng phân tích nhân tố khẳng định (CFA) và mô hình cấu trúc (SEM) bằng phần mềm như AMOS.\n\n> [!WARNING] Lỗi hay gặp khi chạy SPSS\n> **Chạy Alpha chung cho mọi câu trong bảng hỏi.** Phải chạy riêng từng khái niệm.\n> **Quên đảo câu nghịch.** Tương quan biến tổng âm là dấu hiệu rõ nhất.\n> **Nhầm EFA để \"chứng minh\" quan hệ nhân quả.** EFA chỉ gom nhóm câu hỏi.\n\n## Tự kiểm tra cuối chương\n\nThang đo có 4 câu, tổng phương sai từng câu là 3,6, phương sai tổng điểm là 9,0. Alpha bằng bao nhiêu, có đạt không?\n\n*Đáp án: 4/3 × (1 − 0,4) = 0,8. Đạt.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Social Science Research, Bhattacherjee](https://digitalcommons.usf.edu/oa_textbooks/3/), chương về độ tin cậy và giá trị của thang đo.\n- [LibreTexts Statistics](https://stats.libretexts.org/), phần thống kê mô tả.",
      "config": {},
      "estimatedMinutes": 30,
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
      "id": "res_i05_quiz",
      "moduleId": "res_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Xử lý Dữ liệu, Cronbach’s Alpha & EFA (8 câu • 14 phút)",
      "summary": "Kiểm tra cách đọc bảng SPSS cho thống kê mô tả, Cronbach’s Alpha và Phân tích Nhân tố Khám phá (EFA).",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "res_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Khi kiểm định Cronbach’s Alpha cho 5 biến quan sát, biến `CL5` có `Corrected Item-Total Correlation = 0.18`. Cần xử lý thế nào?",
            "options": [
              {
                "id": "d",
                "text": "Đưa thẳng vào chạy hồi quy không cần chạy EFA"
              },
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
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Biến có tương quan biến–tổng hiệu chỉnh < 0.30 là biến không đóng góp vào độ tin cậy thang đo, cần loại bỏ và chạy lại.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "res_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Kết quả EFA cho `KMO = 0.845` và `Bartlett’s Test Sig. = 0.000`. Nhận định nào đúng?",
            "options": [
              {
                "id": "c",
                "text": "Mô hình bị đa cộng tuyến nghiêm trọng"
              },
              {
                "id": "b",
                "text": "Dữ liệu rất thích hợp cho phân tích EFA và các biến quan sát có tương quan có ý nghĩa thống kê"
              },
              {
                "id": "a",
                "text": "Dữ liệu không phù hợp để chạy EFA"
              },
              {
                "id": "d",
                "text": "Cần tăng cỡ mẫu lên gấp đôi ngay lập tức"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "KMO = 0.845 (nằm trong [0.5, 1], mức rất tốt) và Sig. < 0.05 chứng tỏ dữ liệu đạt điều kiện chạy EFA.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "res_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Trong EFA, tiêu chuẩn Tổng phương sai trích (Total Variance Explained — TVE) cần đạt tối thiểu bao nhiêu?",
            "options": [
              {
                "id": "d",
                "text": "≥ 95%"
              },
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
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Theo Hair et al., tổng phương sai trích cần đạt ≥ 50% để các nhân tố rút trích giải thích đủ biến thiên của dữ liệu.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "res_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Một câu hỏi mang nghĩa phủ định trên thang Likert 5 mức được đáp viên chọn mức `2`. Sau khi đảo ngược thang đo (*Reverse coding*), giá trị mới là bao nhiêu?",
            "options": [
              {
                "id": "c",
                "text": "4"
              },
              {
                "id": "a",
                "text": "1"
              },
              {
                "id": "b",
                "text": "3"
              },
              {
                "id": "d",
                "text": "5"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Công thức đảo thang 5 mức: $6 - 2 = 4$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "res_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Biến quan sát `QT3` tải đồng thời lên Nhân tố 1 (`0.54`) và Nhân tố 2 (`0.51`). Vấn đề xảy ra là gì?",
            "options": [
              {
                "id": "d",
                "text": "Lỗi sai số chuẩn của hồi quy"
              },
              {
                "id": "c",
                "text": "Cần đổi sang thang đo định danh"
              },
              {
                "id": "b",
                "text": "Biến bị tải chéo (Cross-loading) với chênh lệch chỉ 0.03 < 0.30, cần xem xét loại bỏ"
              },
              {
                "id": "a",
                "text": "Đạt giá trị phân biệt rất tốt"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chênh lệch hệ số tải giữa 2 nhân tố nhỏ hơn 0.30 vi phạm giá trị phân biệt (Cross-loading), cần cân nhắc loại bỏ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "res_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Phép thống kê mô tả nào phù hợp nhất để báo cáo biến \"Giới tính\" và \"Khu vực sinh sống\" của mẫu khảo sát?",
            "options": [
              {
                "id": "c",
                "text": "Hệ số hồi quy Beta chuẩn hóa"
              },
              {
                "id": "b",
                "text": "Tần số (Frequency) và Tỷ lệ phần trăm (%)"
              },
              {
                "id": "d",
                "text": "Kiểm định Durbin-Watson"
              },
              {
                "id": "a",
                "text": "Trung bình (Mean) và Độ lệch chuẩn (SD)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Biến định danh/định tính được mô tả bằng bảng Tần số (Frequency) và Tỷ lệ %.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "res_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Thang đo 5 câu có Alpha 0,81. Câu NT4 có tương quan biến tổng 0,46, nếu bỏ NT4 thì Alpha là 0,82. NT4 là câu duy nhất hỏi về bảo mật thông tin. Nên làm gì?",
            "options": [
              {
                "id": "b",
                "text": "Bỏ NT4 vì Alpha tăng"
              },
              {
                "id": "c",
                "text": "Bỏ cả thang đo vì chưa đạt 0,9"
              },
              {
                "id": "a",
                "text": "Giữ NT4 vì đạt ngưỡng 0,3 và đo một khía cạnh quan trọng"
              },
              {
                "id": "d",
                "text": "Nhân đôi điểm NT4"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thang đo đã đạt. Mức tăng 0,01 không đáng để mất khía cạnh bảo mật, làm giảm giá trị nội dung.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "res_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Câu \"Tôi tin người bán\" và câu \"Tôi nghi ngờ người bán\" cùng nằm trong thang đo niềm tin. Alpha ra âm. Nguyên nhân dễ gặp nhất và cách xử lý là:",
            "options": [
              {
                "id": "b",
                "text": "Mẫu quá lớn; bỏ bớt phiếu"
              },
              {
                "id": "d",
                "text": "SPSS bị lỗi; nhập lại toàn bộ dữ liệu"
              },
              {
                "id": "c",
                "text": "Hai câu giống nhau; bỏ cả hai"
              },
              {
                "id": "a",
                "text": "Chưa đảo điểm câu \"nghi ngờ\"; đảo rồi chạy lại"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Câu mang nghĩa ngược có tương quan âm với các câu còn lại nên làm Alpha giảm mạnh. Cần đảo điểm trước khi tính.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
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
      "title": "Bài 6.1: Mô hình hồi quy và phương pháp ước lượng",
      "summary": "Hiểu ý nghĩa hệ số hồi quy, bình phương nhỏ nhất, hồi quy bội và biến giả.",
      "contentText": "> Câu hỏi của bài: **quán có nhiều nhân viên hơn thì doanh thu cao hơn. Thuê thêm người có làm doanh thu tăng không?**\n\nHọc xong bài này, bạn viết được mô hình hồi quy, ước lượng một ví dụ nhỏ bằng tay và diễn giải đúng hệ số *(CLO2, CLO3)*.\n\n## 1. Hồi quy trả lời câu hỏi gì?\n\nTrước hết là **tương quan**: hệ số $r$ từ −1 đến 1 cho biết hai biến cùng biến thiên mạnh đến đâu. **Hồi quy** đi xa hơn: khi X tăng một đơn vị thì Y thay đổi trung bình bao nhiêu, **trong khi giữ các yếu tố khác không đổi**.\n\n$$Y = \\beta_0 + \\beta_1 X_1 + \\beta_2 X_2 + \\dots + \\beta_k X_k + \\varepsilon$$\n\n- $\\beta_0$: giá trị trung bình của Y khi mọi X bằng 0. Nhiều khi không có ý nghĩa thực tế.\n- $\\beta_j$: mức thay đổi của Y khi $X_j$ tăng một đơn vị, các biến khác giữ nguyên.\n- $\\varepsilon$: mọi thứ khác tác động đến Y mà mô hình không có.\n\n## 2. Bình phương nhỏ nhất\n\nPhương pháp **OLS** chọn đường thẳng sao cho **tổng bình phương phần dư** nhỏ nhất. Với một biến độc lập:\n\n$$b_1 = \\frac{\\sum (x - \\bar{x})(y - \\bar{y})}{\\sum (x - \\bar{x})^2} \\qquad b_0 = \\bar{y} - b_1 \\bar{x}$$\n\n> [!EXAMPLE] Ví dụ 1: Ước lượng bằng tay với năm tuần\n> **Chi quảng cáo X** (triệu đồng): 2, 3, 4, 5, 6. **Doanh thu Y** (triệu đồng): 11, 13, 16, 17, 23.\n> **Trung bình:** $\\bar{x} = 4$, $\\bar{y} = 16$.\n> **Tử số:** $(-2)(-5) + (-1)(-3) + 0 + (1)(1) + (2)(7) = 28$. **Mẫu số:** $4 + 1 + 0 + 1 + 4 = 10$.\n> **Kết quả:** $b_1 = 2{,}8$ và $b_0 = 16 - 2{,}8 \\times 4 = 4{,}8$.\n> **Phương trình:** $\\hat{y} = 4{,}8 + 2{,}8x$.\n> **Đọc:** chi thêm 1 triệu đồng quảng cáo đi cùng với doanh thu cao hơn trung bình 2,8 triệu.\n> **Dự báo cho X = 4,5:** 17,4 triệu. **Không nên** dự báo cho X = 50, vì nằm rất xa dữ liệu.\n\n## 3. Vì sao cần hồi quy bội?\n\nQuán đông nhân viên thường cũng là quán **lớn** và ở **vị trí đẹp**. Nếu chỉ đưa số nhân viên vào mô hình, hệ số sẽ gánh luôn phần của diện tích và vị trí. Đây là **thiên lệch do bỏ sót biến**.\n\nTrả lời câu hỏi đầu bài: chưa kết luận được. Ngay cả khi thêm biến kiểm soát, dữ liệu khảo sát một lần chỉ cho thấy **mối liên hệ**. Có thể doanh thu cao khiến chủ quán thuê thêm người. Muốn nói nhân quả, cần lý thuyết, trình tự thời gian và lý tưởng nhất là thực nghiệm.\n\n> [!EXAMPLE] Ví dụ 2: Hệ số thay đổi khi thêm biến\n> **Mô hình 1:** doanh thu theo số nhân viên. Hệ số 12 triệu đồng mỗi người.\n> **Mô hình 2:** thêm diện tích và vị trí mặt tiền. Hệ số nhân viên còn 3 triệu.\n> **Diễn giải:** phần lớn con số 12 thực ra là của diện tích và vị trí.\n> **Hậu quả nếu tin mô hình 1:** thuê thêm người với chi phí 8 triệu mỗi tháng và lỗ.\n\n## 4. Biến giả\n\nBiến định danh không đưa thẳng vào hồi quy được. Ta tạo **biến giả** nhận giá trị 0 hoặc 1. Biến có $m$ nhóm cần $m - 1$ biến giả, nhóm bỏ ra là **nhóm gốc**.\n\n> [!TIP] Góc nhìn Việt Nam: đưa vùng lương vào mô hình\n> Từ 01/01/2026, lương tối thiểu tháng chia thành 4 vùng: vùng I 5.310.000 đồng, II 4.730.000, III 4.140.000, IV 3.700.000 đồng (Nghị định 293/2025/NĐ-CP).\n> Khi nghiên cứu lương nhân viên cửa hàng, đừng nhập vùng là 1, 2, 3, 4 như một con số, vì khoảng cách giữa các vùng không đều (580, 590 và 440 nghìn đồng). Hãy tạo ba biến giả cho vùng II, III, IV với vùng I làm gốc. Hệ số của mỗi biến là mức chênh so với vùng I.\n> Nguồn: [LuatVietnam, lương tối thiểu vùng 2026](https://luatvietnam.vn/tin-van-ban-moi/chinh-thuc-tang-luong-toi-thieu-vung-cao-nhat-350000-dong-tu-01-01-2026-186-105235-article.html).\n\n## Tự kiểm tra trước khi sang bài sau\n\nPhương trình: điểm = 5,2 + 0,3 × số giờ tự học. Sinh viên học 6 giờ được dự báo bao nhiêu điểm? Học 30 giờ thì sao?\n\n*Đáp án: 7,0 điểm. Với 30 giờ, phương trình cho 14,2, vượt thang điểm, cho thấy không được ngoại suy.*",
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
      "id": "res_i06_art2",
      "moduleId": "res_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Kiểm định hệ số và độ phù hợp của mô hình",
      "summary": "Đọc ba bảng SPSS, dùng kiểm định t, F, R bình phương và khoảng tin cậy.",
      "contentText": "> Câu hỏi của bài: **\"có ý nghĩa thống kê\" có phải là \"quan trọng\" không?**\n\nHọc xong bài này, bạn đọc được Model Summary, ANOVA, Coefficients và kết luận đúng mức về giả thuyết *(CLO2, CLO3, CLO5)*.\n\n## 1. Ba bảng của SPSS\n\nVào *Analyze, Regression, Linear*. SPSS trả về:\n\n- **Model Summary:** $R^2$, $R^2$ hiệu chỉnh.\n- **ANOVA:** kiểm định F cho cả mô hình.\n- **Coefficients:** từng hệ số, sai số chuẩn, t, Sig., Beta.\n\nThứ tự đọc: ANOVA trước (mô hình có dùng được không), Model Summary (giải thích được bao nhiêu), rồi Coefficients.\n\n## 2. Kiểm định F và R bình phương\n\n**F** kiểm định giả thuyết không: mọi hệ số góc đều bằng 0. Sig. dưới 0,05 nghĩa là có ít nhất một biến có ý nghĩa.\n\n$R^2$ là phần biến thiên của Y được mô hình giải thích. Thêm biến nào thì $R^2$ cũng không giảm, nên khi so sánh các mô hình hãy dùng $R^2$ **hiệu chỉnh**. Trong nghiên cứu hành vi, $R^2$ khoảng 0,3 đến 0,5 rất phổ biến. $R^2$ thấp không làm mô hình vô dụng, và $R^2$ cao không chứng minh nhân quả.\n\n## 3. Kiểm định t cho từng hệ số\n\n$$t = \\frac{b_j}{SE(b_j)}$$\n\nGiả thuyết không: $\\beta_j = 0$. Sig. (*p-value*) là xác suất thu được kết quả lệch ít nhất như vậy **nếu** giả thuyết không đúng. Nó **không** phải xác suất giả thuyết không đúng.\n\n> [!EXAMPLE] Ví dụ 1: Đi hết các phép kiểm định bằng tay\n> Tiếp tục năm tuần quảng cáo ở Bài 6.1: $b_1 = 2{,}8$.\n> **Tổng biến thiên:** $SST = 25 + 9 + 0 + 1 + 49 = 84$. **Phần giải thích:** $SSR = 2{,}8 \\times 28 = 78{,}4$. **Phần dư:** 5,6.\n> **R bình phương:** $78{,}4/84 \\approx 0{,}933$. **Hiệu chỉnh:** $1 - 0{,}0667 \\times 4/3 \\approx 0{,}911$.\n> **Sai số chuẩn:** $\\sqrt{(5{,}6/3)/10} \\approx 0{,}432$.\n> **Giá trị t:** $2{,}8/0{,}432 \\approx 6{,}48$. Với 3 bậc tự do, Sig. khoảng 0,007.\n> **Khoảng tin cậy 95%:** $2{,}8 \\pm 3{,}182 \\times 0{,}432$, tức từ 1,43 đến 4,17.\n> **Đọc:** tác động dương, có ý nghĩa thống kê. Nhưng khoảng tin cậy rất rộng vì chỉ có 5 quan sát.\n\n## 4. Kết luận về giả thuyết\n\nGiả thuyết được **ủng hộ** khi Sig. nhỏ hơn mức ý nghĩa **và** dấu đúng với dự đoán. Nên viết \"dữ liệu ủng hộ H1\" thay vì \"chứng minh H1 đúng\". Khi Sig. lớn hơn 0,05, ta \"chưa đủ bằng chứng\", không phải \"chứng minh X không tác động\". Có thể mẫu quá nhỏ.\n\n**Báo cáo theo thứ tự nào?** Nêu mô hình có ý nghĩa hay không, giải thích được bao nhiêu, rồi đi từng giả thuyết theo đúng số thứ tự đã đặt ở chương 2. Với mỗi giả thuyết, ghi hệ số, giá trị p và một câu diễn giải bằng lời thường. Người đọc không học thống kê vẫn phải hiểu câu đó.\n\n**So sánh mức tác động** giữa các biến khác đơn vị: dùng **hệ số chuẩn hóa Beta**, so theo giá trị tuyệt đối.\n\n> [!EXAMPLE] Ví dụ 2: Có ý nghĩa thống kê nhưng nhỏ\n> Khảo sát 20.000 khách. Email nhắc hàng làm chi tiêu tăng 1.200 đồng mỗi tháng, Sig. bằng 0,001.\n> **Về thống kê:** gần như chắc chắn khác 0, vì mẫu rất lớn.\n> **Về kinh doanh:** chi phí gửi là 1.500 đồng mỗi khách mỗi tháng. Lỗ.\n> **Trường hợp ngược lại:** khảo sát 40 khách, tư vấn riêng làm chi tiêu tăng 180 nghìn đồng, Sig. bằng 0,09.\n> **Kết luận:** chưa đạt mức 5%, nhưng mức tác động đủ lớn để đáng nghiên cứu tiếp với mẫu lớn hơn.\n> **Luôn báo cáo cả hai:** mức ý nghĩa và độ lớn.\n\nTrả lời câu hỏi đầu bài: **không**. Ý nghĩa thống kê nói về khả năng kết quả do ngẫu nhiên. Tầm quan trọng nói về độ lớn và bối cảnh.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Dùng hệ số chưa chuẩn hóa để xếp hạng tác động** khi các biến khác đơn vị.\n> **Ghi Sig. = 0,000 là \"bằng 0\".** SPSS làm tròn. Hãy viết p nhỏ hơn 0,001.\n> **Bỏ qua dấu của hệ số.** Sig. nhỏ mà dấu ngược thì giả thuyết không được ủng hộ.\n\n## Tự kiểm tra cuối chương\n\nHệ số −0,24, sai số chuẩn 0,08, giả thuyết dự đoán tác động ngược chiều, mẫu 200. Tính t và kết luận ở mức 5%.\n\n*Đáp án: t = −3,0, trị tuyệt đối lớn hơn 1,97 nên có ý nghĩa; dấu âm đúng dự đoán, dữ liệu ủng hộ giả thuyết.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), chương về hồi quy và tương quan.",
      "config": {},
      "estimatedMinutes": 25,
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
      "id": "res_i06_fc",
      "moduleId": "res_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Mô hình hồi quy & Kiểm định (6 thẻ)",
      "summary": "Khắc sâu hệ số B và Beta, phương pháp OLS, biến giả, R² hiệu chỉnh và kiểm định F.",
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
            "id": "res_fc06_5",
            "front": "Trong kiểm định giả thuyết (t-test) ở mức ý nghĩa 5%, khi nào chấp nhận giả thuyết?",
            "back": "Khi giá trị Sig. (p-value) < 0.05 và dấu của hệ số hồi quy (+ hoặc −) khớp với chiều hướng giả thuyết đề xuất."
          },
          {
            "id": "res_i06_fc_4",
            "front": "Hệ số hồi quy chưa chuẩn hóa B cho biết điều gì?",
            "back": "Khi X tăng một đơn vị thì Y thay đổi trung bình bao nhiêu đơn vị, trong khi các biến khác giữ nguyên."
          },
          {
            "id": "res_i06_fc_5",
            "front": "Phương pháp OLS chọn đường hồi quy theo tiêu chí nào?",
            "back": "Tổng bình phương phần dư nhỏ nhất."
          },
          {
            "id": "res_i06_fc_6",
            "front": "Biến định danh có 4 nhóm cần bao nhiêu biến giả?",
            "back": "Ba biến giả. Nhóm không có biến giả là nhóm gốc để so sánh."
          }
        ]
      },
      "estimatedMinutes": 8,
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
      "id": "res_i06_quiz",
      "moduleId": "res_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Mô hình hồi quy: ước lượng & kiểm định (7 câu • 12 phút)",
      "summary": "Kiểm tra cách đọc bảng Model Summary, ANOVA, Coefficients và kết luận về giả thuyết.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "res_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong bảng Model Summary của SPSS, tại sao nên báo cáo Adjusted $R^2$ (R bình phương hiệu chỉnh) thay vì chỉ dùng $R^2$ khi chạy hồi quy đa biến?",
            "options": [
              {
                "id": "b",
                "text": "Vì Adjusted R² có điều chỉnh theo bậc tự do, tránh việc R² tăng giả tạo khi thêm biến không có ý nghĩa"
              },
              {
                "id": "a",
                "text": "Vì Adjusted R² luôn lớn hơn R²"
              },
              {
                "id": "d",
                "text": "Vì R² không dùng được cho dữ liệu Likert"
              },
              {
                "id": "c",
                "text": "Vì Adjusted R² thay thế cho kiểm định VIF"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "R² luôn tăng khi thêm biến mới dù biến đó vô nghĩa; Adjusted R² phạt việc thêm biến thừa nên phản ánh trung thực hơn độ phù hợp mô hình.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "res_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Kết quả hồi quy cho 3 biến đều có `Sig. < 0.01`: $X_1 (\\beta^* = 0.35)$, $X_2 (\\beta^* = -0.48)$, $X_3 (\\beta^* = 0.22)$. Biến nào có cường độ tác động mạnh nhất lên $Y$?",
            "options": [
              {
                "id": "d",
                "text": "Không thể so sánh vì $X_2$ mang dấu âm"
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
                "id": "a",
                "text": "$X_1$"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "So sánh cường độ tác động dựa vào trị tuyệt đối $|\\beta^*|$: $|-0.48| = 0.48 > 0.35 > 0.22$, nên $X_2$ tác động mạnh nhất (theo chiều ngược lại).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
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
                "id": "c",
                "text": "Không đủ dữ kiện kết luận"
              },
              {
                "id": "b",
                "text": "Chấp nhận $H_2$ ở mức ý nghĩa 5% (và 1%)"
              },
              {
                "id": "d",
                "text": "Phải đổi dấu hệ số thành dương"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Sig. = 0.004 < 0.05 và dấu âm khớp đúng dự đoán \"tác động ngược chiều\" của $H_2$ → Chấp nhận $H_2$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "res_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Kiểm định F trong bảng ANOVA dùng để kiểm tra điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Có ít nhất một hệ số góc khác 0 hay không"
              },
              {
                "id": "b",
                "text": "Từng hệ số có bằng nhau hay không"
              },
              {
                "id": "d",
                "text": "Mẫu có ngẫu nhiên hay không"
              },
              {
                "id": "c",
                "text": "Thang đo có tin cậy hay không"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giả thuyết không của kiểm định F là mọi hệ số góc bằng 0. Từng hệ số được xem xét bằng kiểm định t.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "res_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Phương trình ước lượng: doanh thu = 20 + 3,5 × quảng cáo − 1,2 × số đối thủ gần (triệu đồng). Một quán chi 8 triệu quảng cáo và có 5 đối thủ. Doanh thu dự báo là bao nhiêu?",
            "options": [
              {
                "id": "b",
                "text": "54 triệu đồng"
              },
              {
                "id": "c",
                "text": "48 triệu đồng"
              },
              {
                "id": "d",
                "text": "22 triệu đồng"
              },
              {
                "id": "a",
                "text": "42 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "20 + 3,5 × 8 − 1,2 × 5 = 20 + 28 − 6 = 42 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "res_q06_9",
            "type": "SINGLE_CHOICE",
            "content": "Giả thuyết chính có Sig. = 0,21 với mẫu 90 người. Cách viết kết luận nào trung thực và chính xác?",
            "options": [
              {
                "id": "a",
                "text": "Dữ liệu chưa đủ bằng chứng ủng hộ giả thuyết; mẫu nhỏ có thể là một lý do"
              },
              {
                "id": "d",
                "text": "Bỏ giả thuyết này khỏi báo cáo"
              },
              {
                "id": "b",
                "text": "Đã chứng minh hai biến không liên quan"
              },
              {
                "id": "c",
                "text": "Giả thuyết gần đúng vì 0,21 khá nhỏ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Không bác bỏ giả thuyết không khác với chứng minh nó đúng. Giả thuyết không được ủng hộ vẫn phải báo cáo.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "res_q06_10",
            "type": "SINGLE_CHOICE",
            "content": "Biến X có hệ số 0,5, sai số chuẩn 0,4 trong mẫu 150 người. Kết luận ở mức 5% là:",
            "options": [
              {
                "id": "d",
                "text": "t = 0,9 nên chưa có ý nghĩa thống kê"
              },
              {
                "id": "a",
                "text": "t = 1,25 nên chưa có ý nghĩa thống kê"
              },
              {
                "id": "b",
                "text": "t = 0,2 nên có ý nghĩa thống kê"
              },
              {
                "id": "c",
                "text": "t = 1,25 nên có ý nghĩa thống kê"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "t = 0,5 / 0,4 = 1,25, nhỏ hơn giá trị tới hạn khoảng 1,98, nên chưa đủ bằng chứng hệ số khác 0.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 3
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
      "id": "res_c7_art",
      "moduleId": "res_m06b",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Ba bệnh thường gặp của mô hình hồi quy",
      "summary": "Phát hiện và xử lý đa cộng tuyến, tự tương quan, phương sai thay đổi.",
      "contentText": "> Câu hỏi của bài: **mô hình có R bình phương rất cao nhưng không biến nào có ý nghĩa. Chuyện gì đang xảy ra?**\n\nHọc xong bài này, bạn kiểm tra được ba vi phạm giả thiết thường gặp và chọn được cách xử lý phù hợp *(CLO2, CLO3)*.\n\n## 1. Vì sao phải khám bệnh cho mô hình?\n\nOLS cho kết quả đáng tin khi một số giả thiết được thỏa mãn: quan hệ tuyến tính, phần dư độc lập, phương sai phần dư đồng đều, các biến độc lập không trùng thông tin quá nhiều. Khi vi phạm, phần mềm **vẫn chạy bình thường** và không báo lỗi. Bạn phải tự kiểm tra.\n\n| Vi phạm | Hậu quả chính | Công cụ phát hiện |\n| :--- | :--- | :--- |\n| Đa cộng tuyến | Hệ số không ổn định, sai số chuẩn lớn | VIF |\n| Tự tương quan | Sai số chuẩn sai, dễ kết luận nhầm | Durbin-Watson |\n| Phương sai thay đổi | Sai số chuẩn sai | Biểu đồ phần dư |\n\n## 2. Đa cộng tuyến\n\nHai biến độc lập đi sát nhau khiến mô hình không tách được công của từng biến. Giống như hai người luôn cùng nhau khiêng bàn: bạn biết bàn được nâng lên, nhưng không biết ai khỏe hơn.\n\n$$VIF_j = \\frac{1}{1 - R_j^2}$$\n\n$R_j^2$ là phần của $X_j$ được các biến độc lập khác giải thích. Ngưỡng hay dùng là VIF dưới **5**, một số tài liệu dùng 2 hoặc 10.\n\n> [!EXAMPLE] Ví dụ 1: R bình phương cao, không biến nào có ý nghĩa\n> Mô hình doanh thu theo **số nhân viên** và **tổng giờ công**. $R^2 = 0{,}88$, F có ý nghĩa, nhưng Sig. của hai biến là 0,31 và 0,27.\n> **Kiểm tra:** hai biến có tương quan 0,97, nên $R_j^2 = 0{,}941$.\n> **VIF:** $1/(1 - 0{,}941) \\approx 17$. Đa cộng tuyến nặng.\n> **Lý do:** nhiều nhân viên thì đương nhiên nhiều giờ công. Hai biến gần như là một.\n> **Xử lý:** giữ biến có ý nghĩa lý thuyết hơn, ở đây là tổng giờ công. Chạy lại: hệ số có Sig. dưới 0,001, $R^2$ còn 0,87.\n> **Không cần xử lý** nếu biến có VIF cao chỉ là biến kiểm soát, hoặc mục tiêu chỉ là dự báo.\n\n## 3. Tự tương quan\n\nPhần dư của quan sát này liên quan đến phần dư của quan sát kia. Hay gặp ở **dữ liệu thời gian**: tháng này bán tốt hơn dự báo thì tháng sau thường cũng vậy.\n\n$$d = \\frac{\\sum (e_t - e_{t-1})^2}{\\sum e_t^2}$$\n\n$d$ nằm từ 0 đến 4. Gần **2** là ổn, gần 0 là tự tương quan dương, gần 4 là âm. Khoảng 1,5 đến 2,5 thường được chấp nhận. Kiểm định chặt chẽ dùng bảng giá trị tới hạn.\n\n> [!EXAMPLE] Ví dụ 2: Tính Durbin-Watson cho sáu tháng\n> **Phần dư:** 1, 2, 1, −1, −2, −1.\n> **Hiệu liên tiếp:** 1, −1, −2, −1, 1. **Bình phương:** 1, 1, 4, 1, 1. **Tổng:** 8.\n> **Tổng bình phương phần dư:** $1 + 4 + 1 + 1 + 4 + 1 = 12$.\n> **Kết quả:** $d = 8/12 \\approx 0{,}67$, tự tương quan dương.\n> **Nhìn bằng mắt:** ba tháng đầu dương, ba tháng sau âm. Mô hình có thể đang bỏ sót yếu tố mùa vụ.\n> **Xử lý:** thêm biến mùa vụ hoặc biến trễ, dùng sai số chuẩn điều chỉnh.\n\nVới khảo sát một lần, thứ tự các dòng không có ý nghĩa thời gian. Nếu sắp lại dữ liệu, $d$ sẽ đổi. Vì vậy, báo cáo Durbin-Watson cho khảo sát cắt ngang mang ít thông tin, dù nhiều mẫu tiểu luận vẫn yêu cầu.\n\n## 4. Phương sai thay đổi\n\nĐộ phân tán của phần dư không đều. Ví dụ: người thu nhập thấp chi tiêu khá giống nhau, người thu nhập cao thì người chi nhiều, người tiết kiệm. Vẽ phần dư (ZRESID) theo giá trị dự báo (ZPRED):\n\n- Đám mây ngẫu nhiên quanh 0: ổn.\n- Hình **phễu**: phương sai thay đổi.\n- Hình **cong**: quan hệ không tuyến tính.\n\nPhương sai thay đổi **không làm lệch hệ số**, nhưng làm sai số chuẩn không đáng tin, nên t và Sig. cũng vậy. Xử lý bằng **sai số chuẩn vững** (*robust*) hoặc lấy logarit của biến lệch mạnh.\n\n## Tự kiểm tra trước khi sang bài sau\n\nBiến X có 64% biến thiên được các biến độc lập khác giải thích. VIF là bao nhiêu? Có đáng lo không?\n\n*Đáp án: 1/(1 − 0,64) ≈ 2,78; dưới 5 nên thường chấp nhận được.*",
      "config": {},
      "estimatedMinutes": 30,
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
      "id": "res_c7_art2",
      "moduleId": "res_m06b",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Khi dữ liệu có thời gian",
      "summary": "Phân biệt dãy số thời kỳ, thời điểm, tính mức trung bình và nhận ra bẫy của dữ liệu thời gian.",
      "contentText": "> Câu hỏi của bài: **cộng số dư tài khoản cuối 12 tháng lại có ra \"tổng tiền cả năm\" không?**\n\nHọc xong bài này, bạn phân loại được dãy số thời gian, tính đúng giá trị trung bình và biết khi nào phải cẩn thận với hồi quy *(CLO2, CLO3, CLO6)*.\n\n## 1. Hai loại dãy số\n\n**Dãy số thời gian** là các giá trị của một chỉ tiêu được sắp theo thời gian.\n\n| | Dãy thời kỳ | Dãy thời điểm |\n| :--- | :--- | :--- |\n| Ý nghĩa | Kết quả trong một **khoảng** thời gian | Trạng thái tại một **thời điểm** |\n| Cộng dồn | Có ý nghĩa | Không có ý nghĩa |\n| Ví dụ | Doanh thu tháng, số đơn mỗi tuần | Tồn kho cuối tháng, số nhân viên ngày 01/01 |\n\nTrả lời câu hỏi đầu bài: số dư là dãy **thời điểm**, cộng lại vô nghĩa. 10 triệu đồng nằm yên cả năm không trở thành 120 triệu.\n\n## 2. Giá trị trung bình\n\n**Dãy thời kỳ:** trung bình cộng thông thường.\n\n**Dãy thời điểm, khoảng cách đều:** giá trị đầu và cuối chỉ tính một nửa.\n\n$$\\bar{y} = \\frac{\\frac{y_1}{2} + y_2 + \\dots + y_{n-1} + \\frac{y_n}{2}}{n - 1}$$\n\n**Khoảng cách không đều:** lấy trung bình có trọng số là số ngày duy trì từng mức.\n\n> [!EXAMPLE] Ví dụ 1: Tồn kho trung bình quý I\n> **Tồn kho** ngày 01/01 là 200, 01/02 là 240, 01/03 là 220, 01/04 là 260 thùng.\n> **Tính:** $(100 + 240 + 220 + 130)/3 = 690/3 = 230$ thùng.\n> **Nếu cộng bốn số rồi chia bốn:** 230. Lần này trùng kết quả là do ngẫu nhiên.\n> **Thử đổi số cuối thành 320:** công thức đúng cho $(100 + 240 + 220 + 160)/3 = 240$, cách chia bốn cho 245.\n> **Vì sao tính một nửa:** ngày 01/01 chỉ đại diện cho nửa đầu tháng 1, ngày 01/04 đại diện cho nửa cuối tháng 3.\n\n## 3. Tăng, giảm theo thời gian\n\n- **Lượng tăng tuyệt đối:** $y_t - y_{t-1}$.\n- **Tốc độ tăng:** $(y_t - y_{t-1})/y_{t-1}$.\n- **Tốc độ phát triển bình quân:** trung bình **nhân**, không phải trung bình cộng.\n\n> [!EXAMPLE] Ví dụ 2: Tăng trưởng bình quân ba năm\n> Doanh thu: 100, 150, 120, 172,8 tỷ đồng.\n> **Từng năm:** tăng 50%, giảm 20%, tăng 44%.\n> **Trung bình cộng:** $(50 - 20 + 44)/3 \\approx 24{,}7\\%$.\n> **Trung bình nhân:** $\\sqrt[3]{172{,}8/100} - 1 = 1{,}2 - 1 = 20\\%$.\n> **Kiểm tra:** 100 tăng 20% ba lần: 120, 144, 172,8. Khớp.\n> **Trung bình cộng 24,7%** sẽ cho 193,9, cao hơn thực tế.\n\n> [!TIP] Góc nhìn Việt Nam: tốc độ tăng GDP theo quý\n> Năm 2025, GDP tăng 7,05% ở quý I, 8,16% quý II, 8,25% quý III, 8,46% quý IV và 8,02% cả năm. Đây là số so với **cùng kỳ năm trước**, đã loại ảnh hưởng mùa vụ.\n> Trung bình cộng bốn quý là 7,98%, không đúng bằng 8,02% của cả năm, vì các quý có quy mô khác nhau. Muốn biết số cả năm, hãy dùng số công bố, đừng tự lấy trung bình các quý.\n> Nguồn: [Cục Thống kê, báo cáo năm 2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).\n\n## 4. Bẫy hồi quy giả\n\nHai dãy cùng tăng theo thời gian gần như luôn có tương quan cao, dù chẳng liên quan. Số quán trà sữa và số người dùng ví điện tử đều tăng, và hồi quy sẽ cho $R^2$ rất đẹp. Gọi là **hồi quy giả**.\n\nBa bước phòng tránh:\n\n1. Vẽ đồ thị theo thời gian trước khi chạy.\n2. Dùng **mức thay đổi** thay cho giá trị gốc.\n3. Kiểm tra Durbin-Watson. $R^2$ cao đi cùng $d$ rất thấp là dấu hiệu cảnh báo.\n\nVới đề tài dùng dữ liệu thời gian dài, phần mềm như EViews có sẵn kiểm định tính dừng và các mô hình chuyên dụng. Đây là hướng tự học thêm cho nhóm muốn thử điều mới.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Cộng dãy thời điểm.** Tồn kho, số dư, số nhân viên không cộng dồn được.\n> **Nhầm VIF với Durbin-Watson.** VIF cho đa cộng tuyến, Durbin-Watson cho tự tương quan.\n> **Kết luận hệ số bị lệch khi phương sai thay đổi.** Hệ số không lệch, sai số chuẩn mới sai.\n\n## Tự kiểm tra cuối chương\n\nSố nhân viên ngày 01/7 là 40, 01/8 là 46, 01/9 là 44, 01/10 là 50. Số nhân viên trung bình quý III là bao nhiêu?\n\n*Đáp án: (20 + 46 + 44 + 25)/3 = 45 người.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [LibreTexts Statistics](https://stats.libretexts.org/), phần hồi quy bội và chẩn đoán phần dư.\n- [OpenStax Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), chương về hồi quy.",
      "config": {},
      "estimatedMinutes": 25,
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
      "id": "res_c7_fc",
      "moduleId": "res_m06b",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 7: Vi phạm giả thiết & Dãy số thời gian (8 thẻ)",
      "summary": "Ôn VIF, Durbin-Watson, phương sai thay đổi và dãy số thời gian.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "res_c7_fc_1",
            "front": "Đa cộng tuyến là gì?",
            "back": "Các biến độc lập tương quan mạnh với nhau, khiến mô hình khó tách tác động riêng của từng biến."
          },
          {
            "id": "res_c7_fc_2",
            "front": "Công thức và ngưỡng VIF?",
            "back": "VIF = 1 / (1 − R²j). Dưới 5 thường chấp nhận được; một số tài liệu dùng ngưỡng 2 hoặc 10."
          },
          {
            "id": "res_c7_fc_3",
            "front": "Durbin-Watson dùng để phát hiện điều gì?",
            "back": "Tự tương quan bậc 1 của phần dư. Gần 2 là ổn, gần 0 là dương, gần 4 là âm."
          },
          {
            "id": "res_c7_fc_4",
            "front": "Biểu đồ phần dư hình phễu báo hiệu điều gì?",
            "back": "Phương sai sai số thay đổi."
          },
          {
            "id": "res_c7_fc_5",
            "front": "Phương sai thay đổi làm sai điều gì?",
            "back": "Sai số chuẩn, nên t và Sig. không đáng tin. Hệ số ước lượng vẫn không bị lệch."
          },
          {
            "id": "res_c7_fc_6",
            "front": "Dãy thời kỳ khác dãy thời điểm thế nào?",
            "back": "Dãy thời kỳ đo kết quả trong một khoảng, cộng dồn được. Dãy thời điểm đo trạng thái tại một lúc, không cộng dồn được."
          },
          {
            "id": "res_c7_fc_7",
            "front": "Mức trung bình của dãy thời điểm có khoảng cách đều?",
            "back": "Lấy nửa giá trị đầu, nửa giá trị cuối, cộng các giá trị giữa rồi chia cho n − 1."
          },
          {
            "id": "res_c7_fc_8",
            "front": "Hồi quy giả là gì?",
            "back": "Hai dãy cùng có xu hướng theo thời gian cho R² cao dù không có quan hệ thật."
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
      "id": "res_c7_quiz",
      "moduleId": "res_m06b",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 7: Vi phạm giả thiết & Dãy số thời gian (7 câu • 12 phút)",
      "summary": "Kiểm tra VIF, Durbin-Watson, phương sai thay đổi và dãy số thời gian.",
      "contentText": "",
      "config": {
        "questions": [
          {
            "id": "res_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Biến độc lập $X_4$ có `VIF = 12.6`. Điều này cảnh báo vi phạm giả thiết nào?",
            "options": [
              {
                "id": "d",
                "text": "Thiếu cỡ mẫu"
              },
              {
                "id": "a",
                "text": "Tự tương quan bậc 1"
              },
              {
                "id": "c",
                "text": "Phân phối không chuẩn của biến phụ thuộc"
              },
              {
                "id": "b",
                "text": "Đa cộng tuyến nghiêm trọng (Severe Multicollinearity)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "VIF > 10 (thậm chí > 5) cho thấy biến độc lập tương quan tuyến tính rất mạnh với các biến độc lập khác (Đa cộng tuyến).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "res_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Giá trị `Durbin-Watson = 1.98` trong bảng Model Summary cho thấy điều gì?",
            "options": [
              {
                "id": "d",
                "text": "Biến phụ thuộc giải thích được 19.8% phương sai"
              },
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
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Durbin-Watson gần 2.0 (trong khoảng 1.5–2.5) chứng tỏ các phần dư độc lập nhau, không có tự tương quan bậc 1.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "res_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Trên biểu đồ Scatterplot giữa phần dư chuẩn hóa (`ZRESID`) và giá trị dự báo chuẩn hóa (`ZPRED`), các điểm loe rộng dần theo hình cái phễu. Đây là dấu hiệu của hiện tượng nào?",
            "options": [
              {
                "id": "b",
                "text": "Phương sai sai số thay đổi (Heteroskedasticity)"
              },
              {
                "id": "d",
                "text": "Cronbach’s Alpha thấp"
              },
              {
                "id": "c",
                "text": "Mẫu quá lớn"
              },
              {
                "id": "a",
                "text": "Đa cộng tuyến"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phần dư phình to dần theo hình phễu chứng tỏ phương sai sai số không đồng nhất (Heteroskedasticity).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "res_q07_1",
            "type": "SINGLE_CHOICE",
            "content": "Chỉ tiêu nào tạo thành dãy số thời điểm?",
            "options": [
              {
                "id": "d",
                "text": "Chi phí quảng cáo từng quý"
              },
              {
                "id": "b",
                "text": "Doanh thu từng tháng"
              },
              {
                "id": "c",
                "text": "Số đơn hàng từng tuần"
              },
              {
                "id": "a",
                "text": "Số hàng tồn kho vào ngày cuối mỗi tháng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tồn kho cuối tháng đo trạng thái tại một thời điểm. Ba chỉ tiêu còn lại đo kết quả trong một khoảng thời gian.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "res_q07_2",
            "type": "SINGLE_CHOICE",
            "content": "Tồn kho đầu các tháng 1, 2, 3, 4 lần lượt là 100, 120, 140, 80 sản phẩm. Tồn kho trung bình quý I là bao nhiêu?",
            "options": [
              {
                "id": "d",
                "text": "440 sản phẩm"
              },
              {
                "id": "b",
                "text": "110 sản phẩm"
              },
              {
                "id": "a",
                "text": "Khoảng 116,7 sản phẩm"
              },
              {
                "id": "c",
                "text": "Khoảng 146,7 sản phẩm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "(50 + 120 + 140 + 40) / 3 = 350 / 3 ≈ 116,7. Lấy trung bình cộng bốn số được 110 là chưa đúng với dãy thời điểm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "res_q07_3",
            "type": "SINGLE_CHOICE",
            "content": "Hồi quy số quán cà phê theo số thuê bao di động qua 15 năm cho R² = 0,96 và Durbin-Watson = 0,3. Nên làm gì?",
            "options": [
              {
                "id": "d",
                "text": "Tăng số biến độc lập để R² đạt 1"
              },
              {
                "id": "a",
                "text": "Nghi ngờ hồi quy giả, chuyển sang dùng mức thay đổi hằng năm rồi kiểm tra lại"
              },
              {
                "id": "c",
                "text": "Bỏ qua Durbin-Watson vì R² rất cao"
              },
              {
                "id": "b",
                "text": "Kết luận thuê bao di động làm tăng số quán cà phê"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hai dãy cùng tăng theo thời gian dễ tạo tương quan giả. R² cao đi cùng Durbin-Watson rất thấp là dấu hiệu cảnh báo điển hình.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "res_q07_4",
            "type": "SINGLE_CHOICE",
            "content": "Hai biến \"chi quảng cáo\" và \"số bài đăng\" có VIF bằng 14. Cả hai đều Sig. trên 0,2 dù kiểm định F có ý nghĩa. Cách xử lý hợp lý nhất:",
            "options": [
              {
                "id": "d",
                "text": "Lấy bình phương cả hai biến"
              },
              {
                "id": "b",
                "text": "Kết luận cả hai biến đều không quan trọng"
              },
              {
                "id": "c",
                "text": "Đổi mức ý nghĩa thành 30%"
              },
              {
                "id": "a",
                "text": "Xem lại lý thuyết, giữ một biến hoặc gộp hai biến thành chỉ số chung rồi chạy lại"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "F có ý nghĩa mà từng biến không có ý nghĩa, kèm VIF cao, là dấu hiệu đa cộng tuyến. Cần giảm trùng lặp thông tin.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          }
        ],
        "passPercent": 70,
        "timeLimitMinutes": 12,
        "shuffleQuestions": true
      },
      "estimatedMinutes": 15,
      "sortOrder": 3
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
      "id": "res_c8_art",
      "moduleId": "res_m06c",
      "itemType": "ARTICLE",
      "title": "Bài 8.1: Bảng và phương trình hồi quy",
      "summary": "Chọn thông tin cần báo cáo, lập bảng gọn, viết phương trình và câu diễn giải đúng.",
      "contentText": "> Câu hỏi của bài: **người đọc chỉ xem một bảng trong cả báo cáo của bạn. Bảng đó phải có gì?**\n\nHọc xong bài này, bạn trình bày được kết quả hồi quy bằng bảng và phương trình để người khác hiểu và kiểm tra được *(CLO2, CLO4)*.\n\n## 1. Bốn thông tin không thể thiếu\n\nNgười đọc cần biết: **tác động bao nhiêu** (B), **chắc chắn đến đâu** (SE hoặc khoảng tin cậy, p), **so với biến khác thế nào** (β), và **mô hình tốt đến đâu** ($R^2$, F, cỡ mẫu).\n\nDán ảnh chụp SPSS vào báo cáo có ba nhược điểm: thừa cột, khó đọc, không sửa được. Hãy lập lại bảng.\n\n> [!EXAMPLE] Ví dụ 1: Từ SPSS đến bảng gọn\n> Mẫu 220 người, biến phụ thuộc là ý định mua lại. Các con số là dữ liệu minh họa.\n> **Bảng 1.** *Kết quả hồi quy ý định mua lại*\n\n| Biến | B | SE | β | t | p | VIF |\n| :--- | ---: | ---: | ---: | ---: | ---: | ---: |\n| Hằng số | 1,12 | 0,31 | | 3,61 | < 0,001 | |\n| Niềm tin | 0,41 | 0,06 | 0,38 | 6,83 | < 0,001 | 1,42 |\n| Mô tả sản phẩm | 0,25 | 0,07 | 0,21 | 3,57 | < 0,001 | 1,36 |\n| Áp lực thời gian | −0,19 | 0,05 | −0,20 | −3,80 | < 0,001 | 1,18 |\n| Ảnh hưởng xã hội | 0,05 | 0,06 | 0,05 | 0,83 | 0,407 | 1,29 |\n\n*Ghi chú.* N = 220; R² = 0,46; R² hiệu chỉnh = 0,45; F(4, 215) = 45,8; p < 0,001.\n\n**Vì sao bảng này tốt?** Biến có tên tiếng Việt dễ hiểu thay vì \"NT_TB\". Số thập phân nhất quán. Biến không có ý nghĩa **vẫn được giữ lại**. Phần ghi chú đủ để kiểm tra lại, ví dụ $0{,}41/0{,}06 \\approx 6{,}83$.\n\n## 2. Hai dạng phương trình\n\n**Chưa chuẩn hóa**, dùng để dự báo và diễn giải theo đơn vị thật:\n\n$$\\widehat{YD} = 1{,}12 + 0{,}41\\,NT + 0{,}25\\,MT - 0{,}19\\,AL + 0{,}05\\,XH$$\n\n**Chuẩn hóa**, dùng để so sánh mức tác động, không có hằng số:\n\n$$\\widehat{YD} = 0{,}38\\,NT + 0{,}21\\,MT - 0{,}20\\,AL + 0{,}05\\,XH$$\n\nNhiều hướng dẫn chỉ đưa biến có ý nghĩa vào phương trình. Nếu bỏ một biến ra khỏi mô hình, bạn phải **chạy lại**, vì các hệ số còn lại sẽ thay đổi. Xóa một số hạng trên giấy mà giữ nguyên các hệ số khác là không chính xác.\n\n> [!EXAMPLE] Ví dụ 2: Dự báo và diễn giải\n> **Khách có** niềm tin 4, mô tả 3, áp lực 2, ảnh hưởng xã hội 3.\n> **Ý định dự báo:** $1{,}12 + 1{,}64 + 0{,}75 - 0{,}38 + 0{,}15 = 3{,}28$ trên thang 5.\n> **Câu diễn giải tốt:** \"Khi niềm tin tăng 1 điểm trên thang 5 và các yếu tố khác không đổi, ý định mua lại cao hơn trung bình 0,41 điểm.\"\n> **Câu diễn giải sai 1:** \"Niềm tin tăng 1% thì ý định tăng 0,41%.\" Đơn vị là điểm, không phải phần trăm.\n> **Câu diễn giải sai 2:** \"Niềm tin chiếm 38% ý định mua lại.\" β không phải là tỷ trọng.\n\n## 3. Biểu đồ hệ số\n\nVới bài thuyết trình, biểu đồ chấm kèm khoảng tin cậy dễ hiểu hơn bảng. Mỗi biến là một chấm, thanh ngang là khoảng tin cậy 95%. Thanh nào **cắt đường số 0** thì tác động chưa có ý nghĩa thống kê. Người xem nắm được ngay biến nào mạnh, biến nào còn mơ hồ.\n\n## 4. Trình bày kết quả kiểm tra giả thiết\n\nMột câu là đủ nếu không có vi phạm: \"VIF của các biến từ 1,18 đến 1,42; biểu đồ phần dư không cho thấy dạng phễu hay đường cong.\" Nếu có vi phạm, nêu rõ đã xử lý thế nào và kết quả thay đổi ra sao.\n\n## Tự kiểm tra trước khi sang bài sau\n\nTừ Bảng 1, biến nào tác động mạnh thứ hai? Vì sao không dùng cột B để trả lời?\n\n*Đáp án: mô tả sản phẩm, |β| là 0,21, cao hơn áp lực thời gian 0,20 một chút. Cột B phụ thuộc đơn vị và độ phân tán của từng biến.*",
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
      "id": "res_c8_art2",
      "moduleId": "res_m06c",
      "itemType": "ARTICLE",
      "title": "Bài 8.2: Thảo luận kết quả và rút ra giải pháp",
      "summary": "Đối chiếu với giả thuyết và nghiên cứu trước, giải thích kết quả bất ngờ, đề xuất có căn cứ.",
      "contentText": "> Câu hỏi của bài: **giả thuyết bạn tâm đắc nhất không được ủng hộ. Giấu đi hay kể ra?**\n\nHọc xong bài này, bạn viết được phần thảo luận nối số liệu với lý thuyết và đề xuất giải pháp vừa sức với bằng chứng *(CLO2, CLO4, CLO5, CLO6)*.\n\n## 1. Kết quả và thảo luận khác nhau\n\n- **Kết quả:** dữ liệu cho thấy điều gì.\n- **Thảo luận:** điều đó **có nghĩa gì**, vì sao, và người đọc nên làm gì.\n\nĐoạn thảo luận tốt đi qua bốn bước: nhắc lại phát hiện, so với giả thuyết và nghiên cứu trước, giải thích, nêu hàm ý.\n\n> [!EXAMPLE] Ví dụ 1: Một đoạn thảo luận bốn bước\n> **Phát hiện:** áp lực thời gian có quan hệ ngược chiều với ý định mua lại (β = −0,20; p < 0,001).\n> **So sánh:** kết quả ủng hộ H3 và phù hợp với quan điểm cho rằng quyết định vội vàng dễ dẫn đến hối tiếc (dẫn nguồn thật).\n> **Giải thích:** đồng hồ đếm ngược có thể giúp chốt đơn hôm nay, nhưng người mua nhớ cảm giác bị thúc ép.\n> **Hàm ý:** cửa hàng nên cân nhắc doanh thu ngắn hạn với việc khách quay lại.\n> **Giới hạn:** dữ liệu khảo sát một lần nên chưa khẳng định được quan hệ nhân quả.\n\n## 2. Khi giả thuyết không được ủng hộ\n\nTrả lời câu hỏi đầu bài: **kể ra**. Che giấu làm sai lệch hiểu biết chung, và kết quả bất ngờ thường là phần hay nhất. Hãy xem xét lần lượt:\n\n1. **Đo lường:** thang đo có đo đúng không?\n2. **Mẫu:** quá nhỏ hoặc mọi người trả lời giống nhau?\n3. **Bối cảnh:** có lý do nào khiến nơi này khác?\n4. **Lý thuyết:** có biến điều tiết bị bỏ sót?\n\nHai cám dỗ phải tránh: **thử nhiều mô hình rồi chỉ báo cáo mô hình đẹp**, và **viết lại giả thuyết sau khi thấy kết quả** như thể đã dự đoán từ đầu.\n\n> [!EXAMPLE] Ví dụ 2: Ảnh hưởng xã hội không có ý nghĩa\n> **Kết quả:** β = 0,05; p = 0,407. H4 không được ủng hộ.\n> **Giải thích yếu:** \"Do sinh viên trả lời không nghiêm túc.\" Không có bằng chứng.\n> **Giải thích 1:** biến phụ thuộc là ý định mua **lại**. Khi đã có trải nghiệm riêng, ý kiến người khác có thể kém quan trọng hơn.\n> **Kiểm tra được không?** Có. Tách nhóm mua một lần và nhóm mua nhiều lần rồi so sánh.\n> **Cách viết:** \"Một khả năng là... Nghiên cứu sau nên kiểm tra bằng cách so sánh khách mới và khách cũ.\"\n> **Sáng tạo nằm ở đây:** kết quả \"không đẹp\" vừa gợi ra một câu hỏi nghiên cứu mới.\n\n## 3. Từ hệ số đến giải pháp\n\nGiải pháp phải **đi ra từ kết quả**. Nếu bài không nghiên cứu về giá, đừng đề xuất giảm giá.\n\n| Kết quả | Giải pháp chung chung | Giải pháp có căn cứ |\n| :--- | :--- | :--- |\n| Niềm tin mạnh nhất | \"Cần nâng cao niềm tin\" | Hiện tên thật của người bán, chính sách đổi trả ngay trên màn hình livestream |\n| Mô tả có tác động | \"Cải thiện mô tả\" | Đọc số đo, chất liệu, cho xem dưới ánh sáng thường |\n| Áp lực tác động ngược | \"Giảm áp lực\" | Thay đếm ngược bằng quyền giữ giá trong 24 giờ |\n\nKhi xếp ưu tiên, đừng chỉ nhìn β. Hãy xem thêm **điểm trung bình hiện tại**. Một yếu tố tác động mạnh nhưng đã đạt 4,6/5 còn ít chỗ để cải thiện. Yếu tố tác động vừa nhưng mới đạt 2,8/5 có thể đáng làm trước.\n\n> [!TIP] Góc nhìn Việt Nam: phần trăm hay điểm phần trăm?\n> Theo Cục Thống kê, khu vực có vốn đầu tư nước ngoài chiếm 77,3% kim ngạch xuất khẩu năm 2025 và 80,7% trong 9 tháng năm 2026.\n> Tỷ trọng tăng **3,4 điểm phần trăm**. Nếu viết \"tăng 3,4%\" là sai, vì tính theo phần trăm thì mức tăng là khoảng 4,4%. Ngoài ra, một bên là cả năm, một bên là 9 tháng, nên phần thảo luận phải nêu sự khác biệt này.\n> Nguồn: Cục Thống kê, [báo cáo năm 2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/) và [báo cáo 9 tháng 2026](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/10/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iii-va-9-thang-nam-2026/).\n\n## 4. Nêu hạn chế đúng cách\n\nHạn chế tốt nêu **ảnh hưởng** của nó đến kết luận và cách khắc phục: \"Mẫu gồm chủ yếu sinh viên năm nhất, nên mức nhạy cảm với giá có thể cao hơn sinh viên nói chung. Nghiên cứu sau nên phân tầng theo năm học.\" Câu \"do hạn chế về thời gian và kiến thức\" không giúp gì cho người đọc.\n\n> [!WARNING] Lỗi hay gặp khi trình bày kết quả\n> **Bỏ biến không có ý nghĩa ra khỏi bảng.** Phải giữ và thảo luận.\n> **Diễn giải β thành phần trăm đóng góp.**\n> **Đề xuất giải pháp cho yếu tố không nghiên cứu.**\n\n## Tự kiểm tra cuối chương\n\nNiềm tin có β = 0,38, trung bình 4,5/5. Mô tả sản phẩm có β = 0,21, trung bình 2,9/5. Nên ưu tiên yếu tố nào?\n\n*Đáp án: có lý do để ưu tiên mô tả sản phẩm vì còn nhiều chỗ cải thiện, đồng thời giữ vững niềm tin. Cần nêu rõ lý lẽ này.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [APA Style, hướng dẫn bảng và hình](https://apastyle.apa.org/style-grammar-guidelines/tables-figures).\n- [Social Science Research, Bhattacherjee](https://digitalcommons.usf.edu/oa_textbooks/3/), chương về phân tích định lượng.",
      "config": {},
      "estimatedMinutes": 25,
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
      "id": "res_c8_fc",
      "moduleId": "res_m06c",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 8: Trình bày & Thảo luận kết quả (6 thẻ)",
      "summary": "Ôn cách lập bảng, viết phương trình và thảo luận kết quả.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "res_c8_fc_1",
            "front": "Bảng hồi quy cần có những cột nào?",
            "back": "B, SE, β, t, p (thường kèm VIF) và ghi chú N, R², R² hiệu chỉnh, F."
          },
          {
            "id": "res_c8_fc_2",
            "front": "Khi nào dùng phương trình chưa chuẩn hóa?",
            "back": "Khi dự báo hoặc diễn giải theo đơn vị thật của biến."
          },
          {
            "id": "res_c8_fc_3",
            "front": "Khi nào dùng hệ số chuẩn hóa β?",
            "back": "Khi so sánh mức tác động giữa các biến khác đơn vị, xét theo giá trị tuyệt đối."
          },
          {
            "id": "res_c8_fc_4",
            "front": "Khoảng tin cậy 95% của hệ số chứa số 0 nghĩa là gì?",
            "back": "Hệ số chưa có ý nghĩa thống kê ở mức 5%."
          },
          {
            "id": "res_c8_fc_5",
            "front": "Bốn bước của một đoạn thảo luận?",
            "back": "Nhắc phát hiện, so với giả thuyết và nghiên cứu trước, giải thích, nêu hàm ý."
          },
          {
            "id": "res_c8_fc_6",
            "front": "Vì sao phải báo cáo giả thuyết không được ủng hộ?",
            "back": "Vì trung thực, tránh làm sai lệch hiểu biết chung và thường gợi ra câu hỏi nghiên cứu mới."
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
      "id": "res_c8_quiz",
      "moduleId": "res_m06c",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 8: Trình bày & Thảo luận kết quả hồi quy (6 câu • 10 phút)",
      "summary": "Kiểm tra cách đọc bảng, viết phương trình, thảo luận và đề xuất.",
      "contentText": "",
      "config": {
        "questions": [
          {
            "id": "res_q08_1",
            "type": "SINGLE_CHOICE",
            "content": "Thông tin nào KHÔNG cần có trong bảng kết quả hồi quy?",
            "options": [
              {
                "id": "b",
                "text": "Hệ số B và sai số chuẩn"
              },
              {
                "id": "a",
                "text": "Tên người nhập dữ liệu"
              },
              {
                "id": "c",
                "text": "Giá trị p"
              },
              {
                "id": "d",
                "text": "Cỡ mẫu và R²"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bảng cần đủ thông tin để người đọc hiểu mức tác động, độ chắc chắn và chất lượng mô hình. Người nhập dữ liệu không thuộc bảng này.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "res_q08_2",
            "type": "SINGLE_CHOICE",
            "content": "B của niềm tin là 0,41, cả hai biến đo bằng thang 5 điểm. Câu diễn giải nào đúng?",
            "options": [
              {
                "id": "c",
                "text": "Niềm tin tăng 1% thì ý định tăng 0,41%"
              },
              {
                "id": "b",
                "text": "Niềm tin giải thích 41% ý định"
              },
              {
                "id": "a",
                "text": "Niềm tin tăng 1 điểm thì ý định tăng trung bình 0,41 điểm, các yếu tố khác không đổi"
              },
              {
                "id": "d",
                "text": "41% khách hàng có niềm tin"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "B là mức thay đổi theo đơn vị của biến khi giữ các yếu tố khác không đổi. Phần biến thiên được giải thích là R².",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "res_q08_3",
            "type": "SINGLE_CHOICE",
            "content": "Khoảng tin cậy 95% của ba hệ số là: X1 từ 0,10 đến 0,42; X2 từ −0,05 đến 0,31; X3 từ −0,38 đến −0,12. Hệ số nào có ý nghĩa thống kê ở mức 5%?",
            "options": [
              {
                "id": "a",
                "text": "X1 và X3"
              },
              {
                "id": "b",
                "text": "Chỉ X1"
              },
              {
                "id": "d",
                "text": "Cả ba"
              },
              {
                "id": "c",
                "text": "X1 và X2"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khoảng của X1 và X3 không chứa 0. Khoảng của X2 chứa 0 nên chưa đủ bằng chứng. X3 có ý nghĩa dù mang dấu âm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "res_q08_4",
            "type": "SINGLE_CHOICE",
            "content": "Kết quả cho thấy tốc độ giao hàng tác động mạnh đến hài lòng, giá không có trong mô hình. Đề xuất nào có căn cứ nhất?",
            "options": [
              {
                "id": "b",
                "text": "Giảm giá 20% toàn bộ sản phẩm"
              },
              {
                "id": "c",
                "text": "Nâng cao chất lượng mọi mặt của dịch vụ"
              },
              {
                "id": "d",
                "text": "Thay đổi logo thương hiệu"
              },
              {
                "id": "a",
                "text": "Rút ngắn thời gian đóng gói và báo trước khung giờ giao"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giải pháp phải đi ra từ yếu tố đã nghiên cứu và đủ cụ thể để làm được. Giá và logo không nằm trong mô hình.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "res_q08_5",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm thử 9 mô hình, chỉ một mô hình cho mọi biến có ý nghĩa. Cách báo cáo trung thực là:",
            "options": [
              {
                "id": "c",
                "text": "Viết lại giả thuyết cho khớp với mô hình đẹp nhất"
              },
              {
                "id": "b",
                "text": "Chỉ trình bày mô hình đẹp nhất"
              },
              {
                "id": "a",
                "text": "Trình bày mô hình theo giả thuyết ban đầu và nói rõ các mô hình khác đã thử"
              },
              {
                "id": "d",
                "text": "Ghi rằng nhóm chỉ chạy một mô hình"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thử nhiều lần thì thế nào cũng có kết quả \"đẹp\" do ngẫu nhiên. Người đọc cần biết để đánh giá đúng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "res_q08_6",
            "type": "SINGLE_CHOICE",
            "content": "Một yếu tố được kỳ vọng nhưng không có ý nghĩa thống kê. Cách xử lý nào thể hiện tư duy sáng tạo trong nghiên cứu?",
            "options": [
              {
                "id": "a",
                "text": "Đưa ra lời giải thích có thể kiểm tra và đề xuất câu hỏi nghiên cứu mới"
              },
              {
                "id": "c",
                "text": "Kết luận lý thuyết đã sai hoàn toàn"
              },
              {
                "id": "b",
                "text": "Xóa yếu tố đó khỏi mọi phần của báo cáo"
              },
              {
                "id": "d",
                "text": "Đổi thang điểm cho đến khi có ý nghĩa"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kết quả bất ngờ là nguồn ý tưởng tốt nếu được giải thích bằng giả thuyết mới có thể kiểm chứng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          }
        ],
        "passPercent": 70,
        "timeLimitMinutes": 10,
        "shuffleQuestions": true
      },
      "estimatedMinutes": 15,
      "sortOrder": 3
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
      "title": "Bài 9.1: Cấu trúc báo cáo và cách viết từng phần",
      "summary": "Phân biệt các loại báo cáo, viết theo IMRaD, viết câu và đoạn rõ ràng, soạn tóm tắt.",
      "contentText": "> Câu hỏi của bài: **giám đốc có 3 phút, giảng viên có 30 phút. Có nên đưa cho họ cùng một bản báo cáo?**\n\nHọc xong bài này, bạn chọn được cấu trúc phù hợp với người đọc và viết được phần tóm tắt đủ ý *(CLO4)*.\n\n## 1. Các loại báo cáo\n\n| Loại | Người đọc | Trọng tâm |\n| :--- | :--- | :--- |\n| Báo cáo học thuật | Giảng viên, nhà nghiên cứu | Lý thuyết, phương pháp, độ chặt chẽ |\n| Báo cáo quản trị | Lãnh đạo | Kết luận, giải pháp, chi phí |\n| Bài báo khoa học | Cộng đồng chuyên môn | Đóng góp mới, ngắn gọn |\n| Slide | Người nghe | Một ý mỗi trang |\n\nTrả lời câu hỏi đầu bài: không. Cùng một nghiên cứu, bản cho giám đốc bắt đầu bằng **kết luận**, bản cho giảng viên bắt đầu bằng **câu hỏi và khoảng trống**.\n\n## 2. Khung IMRaD\n\n- **Giới thiệu:** vì sao đáng nghiên cứu, còn thiếu gì, bài này làm gì.\n- **Phương pháp:** đủ chi tiết để người khác lặp lại.\n- **Kết quả:** dữ liệu cho thấy gì, chưa bàn luận.\n- **Thảo luận:** ý nghĩa, so sánh, hàm ý, hạn chế.\n\nTiểu luận của học phần dùng 5 chương: giới thiệu; cơ sở lý thuyết và mô hình; phương pháp; kết quả; thảo luận và kết luận. Bản chất vẫn là IMRaD.\n\n**Thứ tự viết nên khác thứ tự đọc.** Hãy viết phương pháp trước, rồi kết quả, thảo luận, giới thiệu và **tóm tắt sau cùng**.\n\n> [!EXAMPLE] Ví dụ 1: Bản tóm tắt đủ năm ý\n> **Bối cảnh:** \"Bán hàng qua livestream tăng nhanh, nhưng ít nghiên cứu xem xét điều gì khiến khách quay lại.\"\n> **Mục tiêu:** \"Nghiên cứu xem xét ảnh hưởng của bốn yếu tố đến ý định mua lại của sinh viên.\"\n> **Phương pháp:** \"Dữ liệu khảo sát 220 sinh viên tại TP.HCM, chọn mẫu thuận tiện, được phân tích bằng hồi quy bội.\"\n> **Kết quả:** \"Niềm tin có quan hệ mạnh nhất (β = 0,38), tiếp theo là mô tả sản phẩm (0,21) và áp lực thời gian (−0,20). Ảnh hưởng xã hội chưa có ý nghĩa thống kê.\"\n> **Hàm ý:** \"Người bán nên cung cấp thông tin rõ và hạn chế đếm ngược.\"\n> **Tổng cộng** khoảng 100 từ. Có số liệu, có giới hạn mẫu, không có câu thừa kiểu \"đề tài rất cấp thiết\".\n\n## 3. Viết câu và đoạn\n\n- Một đoạn, một ý. Câu đầu nêu ý chính.\n- Câu nên dưới 30 từ.\n- Động từ rõ: \"Nhóm khảo sát 220 sinh viên\" thay cho \"Việc khảo sát đã được tiến hành thực hiện\".\n- Một khái niệm, một tên gọi. Đừng lúc viết \"niềm tin\", lúc viết \"sự tín nhiệm\".\n- Mức chắc chắn khớp với phương pháp: \"có liên quan\" thay cho \"gây ra\" khi dữ liệu là khảo sát một lần.\n\n> [!EXAMPLE] Ví dụ 2: Sửa một đoạn văn\n> **Bản đầu:** \"Có thể thấy rằng qua việc phân tích số liệu thì niềm tin là một yếu tố vô cùng quan trọng và nó đã chứng minh được là gây ra sự tăng lên rất lớn của ý định mua lại.\"\n> **Lỗi:** 40 từ, \"vô cùng\", \"rất lớn\" không có số, \"chứng minh\", \"gây ra\" vượt bằng chứng.\n> **Bản sửa:** \"Niềm tin có quan hệ cùng chiều mạnh nhất với ý định mua lại (β = 0,38; p < 0,001).\"\n> **Kết quả:** 16 từ, chính xác hơn và kiểm tra được.\n\n## 4. Kiểm tra tính nhất quán\n\nĐọc riêng phần mở đầu và phần kết luận. Mỗi câu hỏi nghiên cứu có được trả lời không? Con số trong tóm tắt, bảng và kết luận có giống nhau không? Đây là lỗi hay gặp nhất khi nhóm chia nhau viết từng phần.\n\n## Tự kiểm tra trước khi sang bài sau\n\nCâu \"Kết quả này phù hợp với nghiên cứu trước và gợi ý rằng...\" nên nằm ở phần nào?\n\n*Đáp án: thảo luận, vì đã so sánh và diễn giải.*",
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
      "id": "res_i07_art2",
      "moduleId": "res_m07",
      "itemType": "ARTICLE",
      "title": "Bài 9.2: Trích dẫn, bảng biểu và liêm chính",
      "summary": "Trích dẫn theo APA 7, trình bày bảng đúng chuẩn, tránh đạo văn và hoàn thiện tiểu luận.",
      "contentText": "> Câu hỏi của bài: **bạn viết lại một đoạn bằng từ của mình rồi. Có cần ghi nguồn nữa không?**\n\nHọc xong bài này, bạn trích dẫn đúng APA 7, trình bày được bảng chuẩn và kiểm tra được liêm chính của bài trước khi nộp *(CLO4, CLO5)*.\n\n## 1. Trích dẫn trong bài\n\n| Tình huống | Trong ngoặc | Trong câu |\n| :--- | :--- | :--- |\n| Một tác giả | (Davis, 1989) | Davis (1989) |\n| Hai tác giả | (Bougie & Sekaran, 2020) | Bougie và Sekaran (2020) |\n| Từ ba tác giả | (Hair et al., 2019) | Hair và cộng sự (2019) |\n| Tổ chức | (Cục Thống kê, 2026) | Cục Thống kê (2026) |\n| Trích nguyên văn | (Davis, 1989, p. 320) | thêm số trang |\n\nTrả lời câu hỏi đầu bài: **có**. Diễn đạt lại vẫn là dùng **ý tưởng** của người khác. Chỉ kiến thức phổ thông như \"TP.HCM là thành phố đông dân\" mới không cần nguồn.\n\n## 2. Danh mục tham khảo\n\nXếp theo bảng chữ cái, thụt dòng từ dòng thứ hai. Nguyên tắc **khớp một, một**: nguồn nào có trong bài thì có trong danh mục, và ngược lại.\n\n> [!EXAMPLE] Ví dụ 1: Ba loại nguồn thường gặp\n> **Bài báo:** Davis, F. D. (1989). Perceived usefulness, perceived ease of use, and user acceptance of information technology. *MIS Quarterly, 13*(3), 319–340.\n> **Sách:** Bougie, R., & Sekaran, U. (2020). *Research methods for business: A skill-building approach* (8th ed.). John Wiley & Sons.\n> **Tên người Việt:** nhiều trường ghi đầy đủ họ tên, ví dụ \"Trần Tiến Khai. (2014). *Phương pháp nghiên cứu kinh tế: Kiến thức cơ bản*. NXB Lao động – Xã hội.\"\n> **Trong danh mục, \"et al.\" không thay cho danh sách tác giả.** Nguồn có từ hai đến 20 tác giả thì ghi đủ.\n> **Kiểm tra quy định của khoa** về tên người Việt và dùng thống nhất cả bài.\n\n> [!TIP] Góc nhìn Việt Nam: trích số liệu của cơ quan thống kê\n> Khi dùng số liệu tăng trưởng 8,02% của năm 2025, hãy dẫn thẳng báo cáo gốc: Cục Thống kê. (2026). *Báo cáo tình hình kinh tế – xã hội quý IV và năm 2025*, kèm đường dẫn.\n> Đừng trích một trang tin đăng lại. Trang tin có thể làm tròn hoặc bỏ mất chú thích. Ngoài ra, số liệu có thể được cập nhật về sau, nên với nội dung hay thay đổi, hãy ghi thêm ngày truy cập.\n> Nguồn: [Cục Thống kê, báo cáo năm 2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).\n\n## 3. Bảng và hình\n\n- Số bảng và tên bảng nằm **phía trên**. Theo APA 7, tên hình cũng nằm phía trên.\n- Chỉ dùng đường kẻ ngang.\n- Mọi bảng phải được **nhắc đến** trong lời văn trước khi xuất hiện.\n- Lời văn nêu điều quan trọng nhất, không đọc lại từng ô.\n\n## 4. Đạo văn và những dạng ít ngờ tới\n\n- Chép nguyên văn không ghi nguồn.\n- Thay vài từ rồi coi là diễn đạt lại.\n- Dùng lại bài của chính mình ở môn khác mà không xin phép.\n- Trích nguồn mình chưa đọc.\n- Đưa tài liệu do AI bịa ra vào danh mục.\n\n> [!EXAMPLE] Ví dụ 2: Thế nào là diễn đạt lại thật sự?\n> **Câu gốc (giả định):** \"Người tiêu dùng có xu hướng đánh giá cao tốc độ giao hàng khi mua sản phẩm thiết yếu.\"\n> **Đạo văn:** \"Khách hàng có khuynh hướng đánh giá cao tốc độ giao hàng khi mua hàng thiết yếu.\" Chỉ đổi vài từ.\n> **Diễn đạt lại tốt:** \"Với hàng cần dùng ngay, thời gian giao có thể quan trọng hơn giá (Tác giả, năm).\" Câu này chỉ đúng nếu nguồn thật sự so sánh với giá.\n> **Vậy bản chính xác:** \"Nhu cầu càng cấp thiết, người mua càng coi trọng việc nhận hàng nhanh (Tác giả, năm).\"\n> **Mẹo:** đọc xong, gấp tài liệu lại, viết bằng lời của mình, rồi mở ra đối chiếu ý.\n\nPhần mềm kiểm tra trùng lặp chỉ phát hiện chữ giống nhau. Tỷ lệ thấp không chứng minh bài trung thực, và tỷ lệ cao có thể do danh mục tài liệu.\n\n## 5. Kiểm tra trước khi nộp\n\n1. Mỗi mục tiêu có kết quả tương ứng.\n2. Số liệu trong bài khớp với tệp SPSS ở phụ lục.\n3. Trích dẫn và danh mục khớp nhau, mọi nguồn đều mở được.\n4. Phụ lục có bảng hỏi, bảng mã hóa, kết quả SPSS.\n5. Đã xóa thông tin cá nhân của người trả lời khỏi dữ liệu nộp kèm.\n6. Ghi phần đóng góp của từng thành viên và cách dùng AI.\n7. Một người chưa đọc bài đọc lại từ đầu đến cuối.\n\n> [!WARNING] Lỗi hay gặp khi nộp tiểu luận\n> **Dán ảnh chụp SPSS** thay cho bảng.\n> **Giải pháp không liên quan** đến kết quả.\n> **Số liệu ba nơi ba khác** vì mỗi bạn viết một phần từ một lần chạy khác nhau.\n\n## Tự kiểm tra cuối chương\n\nBài của ba tác giả Hair, Risher và Ringle, năm 2019. Lần đầu tiên nhắc đến trong ngoặc, viết thế nào?\n\n*Đáp án: (Hair et al., 2019). Từ ba tác giả trở lên dùng \"et al.\" ngay từ lần đầu.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [APA Style, trang chính thức](https://apastyle.apa.org/).\n- [Zotero](https://www.zotero.org/), phần mềm miễn phí quản lý trích dẫn.",
      "config": {},
      "estimatedMinutes": 25,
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
      "id": "res_i07_fc",
      "moduleId": "res_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 9: Viết báo cáo nghiên cứu & chuẩn APA 7 (6 thẻ)",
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
      "id": "res_i09_quiz",
      "moduleId": "res_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 9: Viết báo cáo nghiên cứu (6 câu • 10 phút)",
      "summary": "Kiểm tra cấu trúc báo cáo, trích dẫn APA 7, bảng biểu và liêm chính.",
      "contentText": "",
      "config": {
        "questions": [
          {
            "id": "res_q09_1",
            "type": "SINGLE_CHOICE",
            "content": "Phần nào của báo cáo nên viết sau cùng?",
            "options": [
              {
                "id": "c",
                "text": "Kết quả"
              },
              {
                "id": "a",
                "text": "Tóm tắt"
              },
              {
                "id": "b",
                "text": "Phương pháp"
              },
              {
                "id": "d",
                "text": "Cơ sở lý thuyết"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tóm tắt cần nêu kết quả và hàm ý nên chỉ viết chính xác được khi các phần khác đã hoàn thành.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "res_q09_2",
            "type": "SINGLE_CHOICE",
            "content": "Câu \"Niềm tin có quan hệ cùng chiều với ý định mua lại (β = 0,38; p < 0,001)\" thuộc phần nào?",
            "options": [
              {
                "id": "d",
                "text": "Hạn chế"
              },
              {
                "id": "a",
                "text": "Kết quả"
              },
              {
                "id": "b",
                "text": "Phương pháp"
              },
              {
                "id": "c",
                "text": "Giới thiệu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Câu này chỉ nêu điều dữ liệu cho thấy, chưa giải thích hay so sánh, nên thuộc phần kết quả.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "res_q09_3",
            "type": "SINGLE_CHOICE",
            "content": "Trường hợp nào vẫn là đạo văn?",
            "options": [
              {
                "id": "c",
                "text": "Nêu ý riêng của nhóm rút ra từ dữ liệu của nhóm"
              },
              {
                "id": "d",
                "text": "Viết rằng TP.HCM là một thành phố ở Việt Nam mà không ghi nguồn"
              },
              {
                "id": "b",
                "text": "Trích nguyên văn trong ngoặc kép kèm nguồn và số trang"
              },
              {
                "id": "a",
                "text": "Diễn đạt lại ý của tác giả khác bằng lời của mình nhưng không ghi nguồn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dùng ý tưởng của người khác phải ghi nguồn dù đã đổi cách diễn đạt. Kiến thức phổ thông và phát hiện của chính nhóm thì không cần.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "res_q09_4",
            "type": "SINGLE_CHOICE",
            "content": "Dữ liệu là khảo sát một lần, hệ số dương và có ý nghĩa. Câu kết luận nào phù hợp nhất?",
            "options": [
              {
                "id": "b",
                "text": "Chất lượng dịch vụ gây ra lòng trung thành của mọi khách hàng"
              },
              {
                "id": "d",
                "text": "Dịch vụ tốt lên thì trung thành chắc chắn tăng"
              },
              {
                "id": "a",
                "text": "Chất lượng dịch vụ có liên quan cùng chiều với lòng trung thành trong mẫu khảo sát"
              },
              {
                "id": "c",
                "text": "Nghiên cứu đã chứng minh dịch vụ quyết định trung thành"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khảo sát cắt ngang cho thấy mối liên hệ, chưa đủ để khẳng định nhân quả hoặc suy rộng cho mọi khách hàng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "res_q09_5",
            "type": "SINGLE_CHOICE",
            "content": "Công cụ AI gợi ý một bài báo rất hợp với tiểu luận. Tên tác giả có thật nhưng không tìm thấy bài đó trên trang tạp chí. Nhóm nên:",
            "options": [
              {
                "id": "a",
                "text": "Không trích bài này và tìm nguồn khác đã mở đọc được"
              },
              {
                "id": "d",
                "text": "Đổi tên tạp chí thành tạp chí khác cùng ngành"
              },
              {
                "id": "c",
                "text": "Trích và ghi \"theo AI\""
              },
              {
                "id": "b",
                "text": "Trích vì tác giả là người có thật"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "AI hay ghép tên tác giả thật với bài không tồn tại. Chỉ được trích nguồn đã xác minh.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "res_q09_6",
            "type": "SINGLE_CHOICE",
            "content": "Theo APA 7, trích dẫn một báo cáo của Cục Thống kê năm 2026 trong ngoặc được viết thế nào?",
            "options": [
              {
                "id": "a",
                "text": "(Cục Thống kê, 2026)"
              },
              {
                "id": "d",
                "text": "(Báo cáo kinh tế xã hội)"
              },
              {
                "id": "c",
                "text": "(nso.gov.vn)"
              },
              {
                "id": "b",
                "text": "[1]"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tổ chức được dùng làm tác giả, kèm năm. Đường dẫn được ghi trong danh mục tài liệu tham khảo.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          }
        ],
        "passPercent": 70,
        "timeLimitMinutes": 10,
        "shuffleQuestions": true
      },
      "estimatedMinutes": 15,
      "sortOrder": 3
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
      "summary": "Nộp link Báo cáo Tiểu luận chuẩn IMRaD & APA 7 kèm phụ lục SPSS/Excel (chấm theo rubric tiểu luận của đề cương 077317).",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung và lập luận phải do bạn viết. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu Tiểu luận Cuối kỳ (50% Tổng điểm • Đóng góp CLO1, CLO2, CLO3, CLO4, CLO5, CLO6)\nHoàn thiện trọn vẹn **Báo cáo Nghiên cứu Khoa học** cho dự án đã thuyết trình ở Chương 3:\n- **Cấu trúc chuẩn**: Trang bìa → Tóm tắt (*Abstract*) → Mục lục → Chương 1 (Giới thiệu) → Chương 2 (Cơ sở lý thuyết & Mô hình) → Chương 3 (Phương pháp & Bảng hỏi) → Chương 4 (Kết quả phân tích SPSS/Excel: Mô tả, Cronbach’s Alpha, EFA, Hồi quy, Kiểm định giả thiết) → Chương 5 (Thảo luận & Hàm ý quản trị) → Tài liệu tham khảo (APA 7) → Phụ lục (Bảng hỏi & Output SPSS).\n- **Quy chuẩn trình bày**: Bảng biểu chuẩn APA 7 (không chụp màn hình thô từ SPSS), khớp 1–1 trích dẫn, không đạo văn.\n- **Hình thức nộp**: Dán link Google Docs / Google Drive chứa file báo cáo PDF/DOCX và bộ dữ liệu sạch.",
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
      "sortOrder": 4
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
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (16 câu bao phủ 9 Chương • 20 phút)",
      "summary": "Phòng thi tính giờ tổng hợp kiến thức toàn khóa (CLO1–CLO5) từ Phương pháp luận đến SPSS và APA 7.",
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
                "id": "d",
                "text": "Nghiên cứu tình huống lịch sử"
              },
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
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Suy diễn (Deductive) xuất phát từ lý thuyết tổng quát để kiểm định bằng dữ liệu thực nghiệm.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9"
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
                "id": "c",
                "text": "Chọn mẫu phân tầng (Stratified Sampling)"
              },
              {
                "id": "b",
                "text": "Chọn mẫu quả cầu tuyết"
              },
              {
                "id": "d",
                "text": "Chọn mẫu phán đoán"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chọn mẫu phân tầng chia tổng thể theo đặc trưng quan trọng rồi chọn ngẫu nhiên ở tất cả các tầng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "res_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Trong mô hình \"Đào tạo số → Năng lực số nhân viên → Hiệu suất làm việc\", biến \"Năng lực số nhân viên\" là loại biến nào?",
            "options": [
              {
                "id": "d",
                "text": "Biến định danh"
              },
              {
                "id": "c",
                "text": "Biến kiểm soát"
              },
              {
                "id": "b",
                "text": "Biến điều tiết (Moderator)"
              },
              {
                "id": "a",
                "text": "Biến trung gian (Mediator)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Năng lực số nhân viên truyền dẫn tác động từ Đào tạo số sang Hiệu suất làm việc → Biến trung gian.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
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
                "id": "c",
                "text": "385"
              },
              {
                "id": "b",
                "text": "250"
              },
              {
                "id": "d",
                "text": "500"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "$n = 1.96^2 \\times 0.25 / 0.05^2 = 384.16 \\Rightarrow 385$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "res_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Thang đo nào có điểm 0 tuyệt đối cho phép so sánh tỷ lệ gấp bao nhiêu lần (VD: doanh thu 2 tỷ gấp đôi 1 tỷ)?",
            "options": [
              {
                "id": "b",
                "text": "Thứ bậc (Ordinal)"
              },
              {
                "id": "a",
                "text": "Định danh (Nominal)"
              },
              {
                "id": "d",
                "text": "Tỷ lệ (Ratio)"
              },
              {
                "id": "c",
                "text": "Khoảng (Interval)"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Thang đo Tỷ lệ (Ratio) có điểm 0 tuyệt đối, là cấp độ thang đo cao nhất.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "res_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Để thang đo đạt độ tin cậy tốt trong kiểm định Cronbach’s Alpha, hai điều kiện cơ bản là gì?",
            "options": [
              {
                "id": "c",
                "text": "Alpha ≥ 0.99 và VIF > 10"
              },
              {
                "id": "d",
                "text": "Sig. Bartlett > 0.05 và Eigenvalue < 1"
              },
              {
                "id": "b",
                "text": "Alpha < 0.50 và KMO > 0.90"
              },
              {
                "id": "a",
                "text": "Alpha ≥ 0.70 và Corrected Item-Total Correlation ≥ 0.30"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chuẩn phổ biến: Cronbach’s Alpha tổng ≥ 0.70 (khám phá ≥ 0.60) và tương quan biến–tổng hiệu chỉnh ≥ 0.30.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "res_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Bộ chỉ số EFA nào sau đây ĐẠT chuẩn để chuyển sang bước phân tích hồi quy?",
            "options": [
              {
                "id": "b",
                "text": "KMO = 0.81, Sig. = 0.000, Eigenvalue = 1.24, TVE = 64.5%, mọi Factor Loading ≥ 0.55"
              },
              {
                "id": "a",
                "text": "KMO = 0.42, Sig. = 0.12, TVE = 41%"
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
            "explanation": "Bộ chỉ số này thỏa mãn toàn bộ ngưỡng: KMO ∈ [0.5, 1], Sig. < 0.05, Eigenvalue ≥ 1, TVE ≥ 50% và Loading ≥ 0.50.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "res_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Trong hồi quy tuyến tính bội, chỉ số nào dùng để kiểm tra hiện tượng Đa cộng tuyến (Multicollinearity)?",
            "options": [
              {
                "id": "c",
                "text": "Cronbach’s Alpha"
              },
              {
                "id": "d",
                "text": "KMO"
              },
              {
                "id": "a",
                "text": "Durbin-Watson"
              },
              {
                "id": "b",
                "text": "VIF (Variance Inflation Factor)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "VIF đo mức độ phóng đại phương sai do đa cộng tuyến (VIF < 2 hoặc < 5 là đạt).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9"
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
                "id": "d",
                "text": "Mô hình bị tự tương quan"
              },
              {
                "id": "b",
                "text": "Mô hình không có ý nghĩa thống kê vì Sig. = 0"
              },
              {
                "id": "c",
                "text": "58% số phiếu khảo sát bị lỗi"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sig. F < 0.05 chứng tỏ mô hình có ý nghĩa thống kê tổng thể; Adjusted R² = 0.58 tương ứng 58% phương sai được giải thích.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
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
                "id": "c",
                "text": "(Hair & cộng sự, 2019, trang 1–500)"
              },
              {
                "id": "b",
                "text": "(Hair et al., 2019)"
              },
              {
                "id": "d",
                "text": "[Hair 2019]"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "APA 7 quy định tài liệu từ 3 tác giả trở lên dùng \"et al.\" ngay từ lần trích dẫn đầu tiên.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "res_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Khi trình bày bảng kết quả hồi quy chuẩn APA 7 trong tiểu luận, quy định nào đúng?",
            "options": [
              {
                "id": "c",
                "text": "Đặt tên bảng phía dưới bảng và tô màu nền sặc sỡ mọi ô"
              },
              {
                "id": "b",
                "text": "Đặt tên bảng phía trên bảng, chỉ dùng đường kẻ ngang tối giản và ghi chú ý nghĩa thống kê ở chân bảng"
              },
              {
                "id": "a",
                "text": "Chụp ảnh màn hình bảng SPSS dán thẳng vào báo cáo"
              },
              {
                "id": "d",
                "text": "Bỏ qua cột Sig. (p-value) cho gọn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bảng chuẩn APA 7 có số và tên bảng phía trên, chỉ dùng đường kẻ ngang sạch sẽ và ghi chú rõ ràng ở dưới bảng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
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
                "id": "d",
                "text": "Sao chép nguyên văn phần cơ sở lý thuyết từ khóa luận cũ không ghi nguồn"
              },
              {
                "id": "c",
                "text": "Dùng AI tạo danh mục tài liệu tham khảo mà không kiểm tra bài báo có thật hay không"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đạo đức nghiên cứu yêu cầu bảo mật người tham gia, trung thực tuyệt đối với dữ liệu/kết quả và tôn trọng bản quyền trích dẫn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "res_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Kết quả: X1 có B = 0,60, β = 0,18; X2 có B = 0,20, β = 0,35; cả hai p < 0,01. Kết luận nào đúng?",
            "options": [
              {
                "id": "c",
                "text": "Hai biến tác động như nhau vì đều có ý nghĩa"
              },
              {
                "id": "d",
                "text": "Không biến nào có ý nghĩa"
              },
              {
                "id": "b",
                "text": "X1 tác động mạnh hơn vì B lớn hơn"
              },
              {
                "id": "a",
                "text": "X2 tác động mạnh hơn khi so sánh theo hệ số chuẩn hóa"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "So sánh các biến khác đơn vị hoặc độ phân tán phải dùng β. 0,35 lớn hơn 0,18.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "res_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Đề tài \"Các yếu tố ảnh hưởng đến khách hàng\" cần sửa thế nào để nghiên cứu được?",
            "options": [
              {
                "id": "a",
                "text": "Nêu rõ yếu tố nào, kết quả nào, đối tượng và phạm vi nào"
              },
              {
                "id": "c",
                "text": "Tăng số yếu tố lên 15"
              },
              {
                "id": "b",
                "text": "Thêm chữ \"tại Việt Nam\" vào cuối"
              },
              {
                "id": "d",
                "text": "Đổi thành \"Khách hàng là thượng đế\""
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đề tài thiếu biến độc lập, biến phụ thuộc, đối tượng và phạm vi. Thêm địa điểm chưa đủ làm rõ điều cần đo.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "res_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Trưởng nhóm đề nghị điền thêm 30 phiếu \"cho đủ 200\" vì sắp đến hạn. Cách xử lý đúng là:",
            "options": [
              {
                "id": "d",
                "text": "Ghi 200 phiếu trong báo cáo nhưng chỉ dùng 170"
              },
              {
                "id": "b",
                "text": "Điền 30 phiếu nhưng chọn ngẫu nhiên các mức"
              },
              {
                "id": "a",
                "text": "Phân tích với 170 phiếu thật và nêu cỡ mẫu trong phần hạn chế"
              },
              {
                "id": "c",
                "text": "Nhân bản 30 phiếu tốt nhất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bịa đặt dữ liệu là vi phạm nghiêm trọng nhất. 170 phiếu thật vẫn đủ cho nhiều mô hình, chỉ cần trình bày trung thực.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "res_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Trong ma trận xoay EFA, một câu hỏi tải 0,55 lên nhân tố 1 và 0,50 lên nhân tố 2. Bước đi phù hợp nhất là:",
            "options": [
              {
                "id": "b",
                "text": "Bỏ cả hai nhân tố"
              },
              {
                "id": "c",
                "text": "Giữ nguyên và chuyển ngay sang hồi quy"
              },
              {
                "id": "d",
                "text": "Nhân đôi điểm của câu hỏi để tăng hệ số tải"
              },
              {
                "id": "a",
                "text": "Đọc lại nội dung câu hỏi, cân nhắc bỏ câu này rồi chạy lại"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đây là tải chéo. Quyết định cần kết hợp số liệu và nội dung, và chỉ bỏ từng biến một.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 5
    }
  ],
  "announcements": [
    {
      "id": "res_ann_welcome",
      "classId": "public_lms_research_079772",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Phương pháp NCKH trong Kinh doanh (077317)!",
      "content": "Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.2 và đề cương 077317 (4 tín chỉ, 9 chương). Hãy bắt đầu từ phần Tổng quan và Chương 1!",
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

    // Ghi trọn vẹn hoặc không ghi gì, để lần gọi sau có thể thử lại
    $ownTx = !$pdo->inTransaction();
    try {
        if ($ownTx) {
            $pdo->beginTransaction();
        }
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
                'UPDATE lms_classes SET course_id = ?, title = ?, description = ?, semester = ?, syllabus_json = ?, updated_at = ? WHERE id = ?'
            )->execute([
                $cls['courseId'],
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
        if ($ownTx) {
            $pdo->commit();
        }
    } catch (Throwable) {
        // Non-fatal: do not block API requests if seed encounters a lock
        if ($ownTx && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
    }
}
