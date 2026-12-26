<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Nhập môn ngành kinh tế số (079749)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/introDigitalEconomicsLmsSeed.ts (7 modules, 30 published items).
 */

function ensureIntroDigitalEconomicsFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_digec_079749';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['dge_i06_final']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'DIGEC_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_digec_079749",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "079749",
    "title": "Nhập môn ngành kinh tế số (079749) — Khóa học Mở Miễn phí",
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 079749 • 2 Tín chỉ • 100 giờ). Cung cấp bức tranh toàn cảnh về chương trình đào tạo ngành Kinh tế số, phương pháp học đại học hiện đại, chuyển đổi số doanh nghiệp tại Việt Nam, kỹ năng sử dụng công cụ số (Cloud, ERP, CRM, mã nguồn mở), định hướng nghề nghiệp, kỹ năng viết – thuyết trình báo cáo và đạo đức nghề nghiệp.",
    "semester": "2 Tín chỉ • 100 giờ • Miễn phí",
    "joinCode": "DIGE01",
    "coverTheme": "emerald-forest",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "45 giờ có hướng dẫn (15g lý thuyết + 30g thực hành) + 55 giờ tự học (Tổng 100 giờ • 2 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1): Mô tả được các khái niệm cơ bản, vai trò, phạm vi của Kinh tế số.",
        "CLO2 (K2): Nhận biết được hệ sinh thái của Kinh tế số trong doanh nghiệp hiện đại.",
        "CLO3 (S1): Sử dụng được các công cụ giao tiếp bằng lời nói, văn bản và đa phương tiện trong kỷ nguyên số.",
        "CLO4 (S2): Phối hợp làm việc với đội nhóm một cách hiệu quả.",
        "CLO5 (A1): Hiểu được tầm quan trọng của đạo đức nghề nghiệp và trách nhiệm xã hội trong việc thực hiện các nghiệp vụ kinh tế số."
      ],
      "gradingWeights": {
        "quizPercent": 50,
        "assignmentPercent": 20,
        "completionPercent": 30
      },
      "certificateEnabled": true,
      "certificateMinCompletion": 80,
      "certificateMinScore10": 4,
      "weeklySchedule": [
        {
          "week": "Tuần 1 (15g)",
          "topic": "Chương 1: Tổng quan ngành Kinh tế số & Phương pháp học đại học",
          "activity": "2 bài giảng + video + 6 Flashcards + Quiz C1 (6 câu)"
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Quản lý Doanh nghiệp & Chuyển đổi số hiện nay",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C2 (6 câu)"
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Kỹ năng chuyên môn & Công cụ CNTT trong doanh nghiệp số",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C3 (6 câu)"
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Định hướng nghề nghiệp ngành Kinh tế số",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C4 (6 câu)"
        },
        {
          "week": "Tuần 5 (10g)",
          "topic": "Chương 5: Viết Báo cáo Kết quả Tìm hiểu Doanh nghiệp Số hóa",
          "activity": "2 bài giảng + video + 6 Flashcards + Thuyết trình nhóm RUB018b (20%) + Quiz C5"
        },
        {
          "week": "Tuần 6–9 (30g)",
          "topic": "Chương 6: Trình bày Báo cáo, Phản biện, Giải quyết Vấn đề & Đạo đức Nghề nghiệp",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Tiểu luận cá nhân RUB019a (50%) + Đề Tổng hợp (15 câu)"
        }
      ],
      "capstoneScenario": {
        "title": "Đề án Khảo sát & Đánh giá Hoạt động Số hóa của một Doanh nghiệp Thực tế tại Việt Nam",
        "description": "Xuyên suốt 9 tuần học, sinh viên làm việc nhóm và cá nhân để chọn một doanh nghiệp đang hoạt động tại Việt Nam (bán lẻ, ngân hàng số, logistics, du lịch, F&B hoặc SaaS). Bạn tìm hiểu hệ sinh thái công cụ số doanh nghiệp đang vận hành (Cloud, ERP, CRM, TMĐT, AI), lập kế hoạch phát triển nghề nghiệp cá nhân (IDP), thuyết trình nhóm kết quả khảo sát và hoàn thiện bài tiểu luận cá nhân đề xuất giải pháp số hóa gắn với đạo đức nghề nghiệp.",
        "deliverables": [
          "Bài Thuyết trình Nhóm Giữa kỳ (RUB018b — 20%, 7 tiêu chí): Báo cáo kết quả tìm hiểu hoạt động số hóa tại một doanh nghiệp thực tế",
          "Tiểu luận Cá nhân Cuối kỳ (RUB019a — 50%, 4 tiêu chí): Phân tích mô hình kinh doanh số, đề xuất cải tiến công cụ quản trị và kế hoạch phát triển nghề nghiệp cá nhân",
          "Đề Ôn tập Tổng hợp Cuối kỳ 15 câu bao phủ toàn bộ 6 Chương & 5 CLOs"
        ]
      },
      "resourcePortals": [
        {
          "name": "OpenStax — Introduction to Business (CC-BY 4.0)",
          "url": "https://openstax.org/details/books/introduction-business",
          "category": "Giáo trình OER"
        },
        {
          "name": "OpenStax — College Success (Phương pháp học ĐH)",
          "url": "https://openstax.org/details/books/college-success",
          "category": "Kỹ năng Học tập"
        },
        {
          "name": "OpenStax — Workplace Software and Skills",
          "url": "https://openstax.org/details/books/workplace-software-skills",
          "category": "Công cụ Số"
        },
        {
          "name": "Business Communication for Success (UMN OTL)",
          "url": "https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success",
          "category": "Báo cáo & Thuyết trình"
        },
        {
          "name": "OpenStax — Business Ethics (Đạo đức Kinh doanh)",
          "url": "https://openstax.org/details/books/business-ethics",
          "category": "Đạo đức Nghề nghiệp"
        },
        {
          "name": "HubSpot Academy (Kỹ năng Kinh doanh Số)",
          "url": "https://academy.hubspot.com/",
          "category": "Học viện Mở"
        }
      ]
    },
    "createdAt": "2026-12-25T08:30:00Z",
    "updatedAt": "2026-12-25T08:30:00Z"
  },
  "modules": [
    {
      "id": "dge_m00",
      "classId": "public_lms_digec_079749",
      "title": "Tổng quan & Định hướng học tập (079749)",
      "description": "Lộ trình 9 tuần (100 giờ), giáo trình Mở OpenStax và quy chế đánh giá 30–20–50.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z"
    },
    {
      "id": "dge_m01",
      "classId": "public_lms_digec_079749",
      "title": "Chương 1: Tổng quan Chương trình Đào tạo ngành Kinh tế số & Phương pháp học Đại học",
      "description": "Tuần 1 • 15 giờ • CLO1, CLO2, CLO5 • Môi trường đại học, cấu trúc chương trình Kinh tế số và phương pháp tự học hiệu quả",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z"
    },
    {
      "id": "dge_m02",
      "classId": "public_lms_digec_079749",
      "title": "Chương 2: Quản lý Doanh nghiệp & Môi trường Kinh doanh số hiện nay",
      "description": "Tuần 2 • 15 giờ • CLO1, CLO2, CLO5 • Digital Transformation, nguồn gốc, mục tiêu và thực tiễn số hóa doanh nghiệp tại Việt Nam",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z"
    },
    {
      "id": "dge_m03",
      "classId": "public_lms_digec_079749",
      "title": "Chương 3: Kỹ năng Chuyên môn & Công cụ CNTT trong Doanh nghiệp Số hóa",
      "description": "Tuần 3 • 15 giờ • CLO1–CLO5 • Kỹ năng tra cứu thông tin, điện toán đám mây, mã nguồn mở và phần mềm quản trị ERP/CRM/BI",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z"
    },
    {
      "id": "dge_m04",
      "classId": "public_lms_digec_079749",
      "title": "Chương 4: Định hướng Nghề nghiệp ngành Kinh tế số",
      "description": "Tuần 4 • 15 giờ • CLO1–CLO3, CLO5 • Vị trí công việc, xu hướng ngành, bản đồ kỹ năng, kế hoạch IDP, CV & phỏng vấn",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z"
    },
    {
      "id": "dge_m05",
      "classId": "public_lms_digec_079749",
      "title": "Chương 5: Viết Báo cáo Kết quả Tìm hiểu Doanh nghiệp Áp dụng Số hóa",
      "description": "Tuần 5 • 10 giờ • CLO1–CLO3, CLO5 • Cấu trúc báo cáo, trình bày dữ liệu, trích dẫn APA 7 & Bài tập Thuyết trình nhóm (20%)",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z"
    },
    {
      "id": "dge_m06",
      "classId": "public_lms_digec_079749",
      "title": "Chương 6: Trình bày Báo cáo, Phản biện & Đạo đức Nghề nghiệp Kinh tế số",
      "description": "Tuần 6–9 • 30 giờ • CLO1–CLO5 • Kỹ năng thuyết trình, phản biện giải quyết vấn đề, Đạo đức số, Tiểu luận (50%) & Đề Tổng hợp",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i00_guide",
      "moduleId": "dge_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn lộ trình 9 tuần & Quy chế đánh giá 30–20–50 (Đề cương 079749)",
      "summary": "Mục tiêu 5 CLOs, cách tiếp cận ngành Kinh tế số cho sinh viên năm nhất và lộ trình hoàn thành đề án doanh nghiệp số.",
      "contentText": "> *\"Kinh tế số không chỉ là chuyện đưa công nghệ vào kinh doanh — mà là kiến tạo những chuỗi giá trị mới và cơ hội nghề nghiệp mới mà mô hình truyền thống chưa từng có.\"* — **Ban biên tập VNEconomics**\n\n## 1. Tổng quan Học phần Nhập môn ngành Kinh tế số (079749)\n\nHọc phần **Nhập môn ngành Kinh tế số** (*Introduction to Digital Economics* — **2 Tín chỉ • 100 giờ**: 15 giờ lý thuyết + 30 giờ thực hành + 55 giờ tự học trong 9 tuần) là cánh cửa đầu tiên giúp sinh viên hiểu bản chất ngành Kinh tế số, nắm vững hệ sinh thái công cụ quản trị số, định vị lộ trình nghề nghiệp 4 năm và rèn luyện kỹ năng viết – trình bày báo cáo chuyên nghiệp. Nội dung tham khảo giáo trình **Zhiyi Liu (2022)**, **Vũ Văn Hiệu & cs. (2024)** kết hợp hệ thống giáo trình mở quốc tế [OpenStax Introduction to Business](https://openstax.org/details/books/introduction-business) và [OpenStax College Success](https://openstax.org/details/books/college-success).\n\n| Giai đoạn | Chương học | Trọng tâm năng lực (CLOs) | Sản phẩm đầu ra |\n| :--- | :--- | :--- | :--- |\n| **Định hướng & Nền tảng** | Chương 1 – Chương 2 | Bản chất Kinh tế số, Chương trình đào tạo & Chuyển đổi số doanh nghiệp (CLO1, CLO2) | Bản đồ học tập & Phân tích số hóa |\n| **Công cụ & Nghề nghiệp** | Chương 3 – Chương 4 | Công cụ số (Cloud, ERP, CRM, Open Source) & Kế hoạch nghề nghiệp IDP (CLO2, CLO3, CLO4) | Hồ sơ CV & Kế hoạch phát triển cá nhân |\n| **Báo cáo & Đạo đức số** | Chương 5 – Chương 6 | Viết báo cáo, Thuyết trình phản biện & Đạo đức nghề nghiệp (CLO3, CLO4, CLO5) | Thuyết trình 20% + Tiểu luận 50% |\n\n## 2. Quy chế Đánh giá (QU_QC98_30-20-50_TL/BTL)\n\n- **Quá trình / Làm việc nhóm (30%):** Hoàn thành học liệu, Quiz chương và đánh giá làm việc nhóm theo Rubric RUB011 (5 tiêu chí).\n- **Giữa kỳ / Thuyết trình nhóm (20%):** Trình bày kết quả tìm hiểu doanh nghiệp số hóa tại Chương 5 (Rubric RUB018b — 7 tiêu chí).\n- **Cuối kỳ / Tiểu luận cá nhân (50%):** Nộp tiểu luận tổng hợp tại Chương 6 (Rubric RUB019a — 4 tiêu chí) kèm Đề Ôn tập Tổng hợp 15 câu.\n\n> [!NOTE] Điều kiện cấp Chứng nhận hoàn thành (PDF + QR)\n> Hoàn thành tối thiểu **80%** học liệu và đạt điểm tổng kết từ **4.0/10** trở lên.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://openstax.org/details/books/introduction-business",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i00_openstax",
      "moduleId": "dge_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình Mở Quốc tế: OpenStax Introduction to Business (CC-BY 4.0)",
      "summary": "Giáo trình kinh doanh hiện đại miễn phí của Đại học Rice (Hoa Kỳ) về môi trường kinh doanh, quản trị, công nghệ và đạo đức doanh nghiệp.",
      "contentText": "Đọc trực tiếp [OpenStax — Introduction to Business](https://openstax.org/details/books/introduction-business) và tài liệu đạo đức nghề nghiệp [OpenStax — Business Ethics](https://openstax.org/details/books/business-ethics).",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://openstax.org/details/books/college-success",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i00_college",
      "moduleId": "dge_m00",
      "itemType": "DOCUMENT",
      "title": "Cẩm nang Kỹ năng Đại học Mở: OpenStax College Success",
      "summary": "Hướng dẫn khoa học về quản lý thời gian, ghi chép Cornell, tư duy phản biện và lập kế hoạch nghề nghiệp cho sinh viên đại học.",
      "contentText": "Khám phá phương pháp tự học bậc đại học chuẩn quốc tế tại [OpenStax — College Success](https://openstax.org/details/books/college-success).",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=usloLbzktGk",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i01_art1",
      "moduleId": "dge_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Bản chất Ngành Kinh tế số & Kiến trúc Chương trình Đào tạo Đại học",
      "summary": "Video The Learning Studio + Định nghĩa, phạm vi 3 tầng của Kinh tế số và bản đồ 4 khối kiến thức cốt lõi của chương trình đào tạo.",
      "contentText": "> **Câu hỏi trọng tâm:** *Ngành Kinh tế số khác gì so với ngành Kinh tế học truyền thống hay Công nghệ thông tin, và sinh viên cần tích lũy những khối năng lực nào trong 4 năm đại học?*\n\n## 1. Bản chất, Vai trò & Phạm vi 3 Tầng của Kinh tế số (CLO1)\n\n**Kinh tế số (*Digital Economics*)** là ngành khoa học liên ngành giao thoa giữa **Kinh tế học – Quản trị kinh doanh** và **Công nghệ số – Khoa học dữ liệu**. Theo khung phân loại của UNCTAD và Bộ Thông tin và Truyền thông Việt Nam, phạm vi của Kinh tế số được cấu trúc thành **3 tầng đồng tâm**:\n\n| Tầng Kinh tế số | Tên tiếng Anh | Phạm vi & Ví dụ cụ thể |\n| :--- | :--- | :--- |\n| **Tầng 1 — Kinh tế số ICT (Lõi)** | *Core Digital Sector* | Sản xuất phần cứng, vi mạch, hạ tầng viễn thông 5G, dịch vụ phần mềm và điện toán đám mây |\n| **Tầng 2 — Kinh tế số Nền tảng** | *Digital Platform Economy* | Thương mại điện tử (Shopee, Tiki), kinh tế chia sẻ & gọi xe (Grab, Be), Fintech, ngân hàng số, quảng cáo số |\n| **Tầng 3 — Kinh tế số Ngành** | *Digitized Sectors* | Ứng dụng công nghệ số vào nông nghiệp thông minh, du lịch số, sản xuất 4.0, giáo dục trực tuyến và y tế từ xa |\n\n**Sự khác biệt nghề nghiệp:** Kỹ sư Công nghệ thông tin tập trung *xây dựng hệ thống phần mềm*; cử nhân Kinh tế truyền thống tập trung *phân tích thị trường và quản trị*; còn **cử nhân Kinh tế số** là **cầu nối chiến lược (*Business–Tech Translator*)** — vừa hiểu quy luật kinh tế, tài chính, marketing, vừa làm chủ dữ liệu (SQL, BI, phân tích định lượng) và công nghệ số (TMĐT, AI, Blockchain) để tối ưu mô hình kinh doanh.\n\n## 2. Môi trường Học tập & Cấu trúc Chương trình Đào tạo Ngành Kinh tế số (Mục 1.1 & 1.2)\n\nTrong môi trường đại học ứng dụng (như Khoa Quản trị Kinh doanh – Bộ môn Kinh tế số tại ĐH Nguyễn Tất Thành và các trường kinh tế hiện đại), chương trình đào tạo được thiết kế theo **chuẩn đầu ra (OBE — Outcome-Based Education)** gồm 4 tầng kiến thức kết nối chặt chẽ:\n1. **Khối Giáo dục đại cương & Khởi nghiệp đổi mới sáng tạo:** Tư duy phản biện, Toán kinh tế, Pháp luật đại cương, ngoại ngữ và năng lực số căn bản.\n2. **Khối Cơ sở ngành:** Kinh tế vi mô, Kinh tế vĩ mô, Thống kê kinh doanh, Nguyên lý Marketing, Cơ sở dữ liệu trong kinh tế và Phương pháp NCKH.\n3. **Khối Cốt lõi ngành Kinh tế số:** Thương mại điện tử, Digital Marketing, Blockchain trong kinh tế số, Tiếng Anh ngành Kinh tế số, Phân tích dữ liệu kinh doanh và Chuyển đổi số doanh nghiệp.\n4. **Thực tập tốt nghiệp & Khóa luận/Dự án ứng dụng:** Tham gia trực tiếp dự án thật tại doanh nghiệp công nghệ, sàn TMĐT hoặc định chế tài chính.\n\n> [!EXAMPLE] Ví dụ thực tế 1 — Lộ trình ghép mảnh 4 năm của một sinh viên Kinh tế số\n> Minh Thư đặt mục tiêu tốt nghiệp trở thành **Chuyên viên Phân tích Kinh doanh (Business/Data Analyst)** tại một tập đoàn bán lẻ:\n> - **Năm 1:** Học tốt Nhập môn ngành Kinh tế số, Kinh tế Vi mô/Vĩ mô và thành thạo Excel/Google Workspace.\n> - **Năm 2:** Nắm vững Thống kê kinh doanh, Cơ sở dữ liệu (SQL) và Nguyên lý Marketing.\n> - **Năm 3:** Tham gia dự án Thương mại điện tử, Digital Marketing, trực quan hóa dữ liệu trên Power BI và lấy chứng chỉ mở quốc tế (Google Analytics, HubSpot).\n> - **Năm 4:** Thực tập phân tích hành vi khách hàng và làm khóa luận dựa trên dữ liệu thực tế doanh nghiệp.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Tổng quan môi trường kinh doanh hiện đại: [OpenStax — Introduction to Business](https://openstax.org/details/books/introduction-business).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i01_art2",
      "moduleId": "dge_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Phương pháp Học tập Hiệu quả ở Bậc Đại học trong Kỷ nguyên Số",
      "summary": "Hệ thống phương pháp tự học đại học: Quản lý thời gian Eisenhower, ghi chép Cornell, học chủ động (Active Recall) và liêm chính học thuật.",
      "contentText": "> **Câu hỏi trọng tâm:** *Vì sao ở bậc đại học cứ 1 giờ trên lớp đi kèm 2 giờ tự học, và sinh viên cần áp dụng những phương pháp nào để tự học chủ động thay vì học thuộc lòng thụ động?*\n\n## 1. Khác biệt cốt lõi giữa Học Phổ thông và Học Đại học (Mục 1.3)\n\nỞ bậc phổ thông, giáo viên thường hướng dẫn từng bước và nhắc nhở sát sao. Ngược lại, trong học chế tín chỉ bậc đại học (như học phần 2 tín chỉ gồm 45 giờ có hướng dẫn và **55 giờ tự học**, hoặc học phần 3 tín chỉ gồm **90–105 giờ tự học**), sinh viên là **chủ thể tự chịu trách nhiệm** về kế hoạch đọc giáo trình trước giờ lên lớp, tra cứu tài liệu tiếng Anh và phối hợp làm dự án nhóm.\n\n## 2. Bốn Phương pháp Tự học Khoa học cho Sinh viên Kinh tế số\n\n| Phương pháp | Nguyên lý cốt lõi | Cách áp dụng ngay vào học tập |\n| :--- | :--- | :--- |\n| **1. Ma trận Eisenhower** | Phân loại công việc theo 2 trục: *Quan trọng (Important)* vs. *Khẩn cấp (Urgent)* | Ưu tiên **Quan trọng nhưng chưa khẩn cấp** (làm đề án sớm, học tiếng Anh, luyện SQL) thay vì đợi sát hạn mới chạy deadline |\n| **2. Ghi chép Cornell** | Chia trang giấy/Notion thành 3 vùng: *Cột từ khóa/Câu hỏi (trái)* – *Nội dung chính (phải)* – *Tóm tắt 3 dòng (đáy)* | Sau buổi học, che cột phải và nhìn câu hỏi bên trái để tự giảng lại bằng lời của mình |\n| **3. Chủ động gợi nhớ (*Active Recall*) & Lặp ngắt quãng** | Não ghi nhớ sâu nhất khi phải *tự lục tìm câu trả lời*, không phải khi chỉ đọc lướt tô màu highlight | Dùng bộ **Flashcards** và **Quiz tính giờ** trên LMS sau 1 ngày, 3 ngày và 7 ngày |\n| **4. Kỹ thuật Pomodoro (25/5)** | Tập trung sâu 25 phút (tắt thông báo mạng xã hội), nghỉ 5 phút; sau 4 chu kỳ nghỉ dài 20 phút | Loại bỏ thói quen làm việc đa nhiệm (*multitasking*) gây phân tán và giảm 40% hiệu suất đọc hiểu |\n\n## 3. Năng lực Làm việc Nhóm & Liêm chính Học thuật ngay từ Năm nhất\n\nTrong chương trình Kinh tế số, hơn 70% học phần có điểm đánh giá làm việc nhóm và thuyết trình. Một nhóm hiệu quả cần **3 quy tắc nền tảng**: (1) Lập *Biên bản phân công* rõ người – rõ việc – rõ hạn ngay buổi họp đầu; (2) Sử dụng không gian làm việc chung trên đám mây (Google Docs/Notion/Trello) để minh bạch tiến độ; (3) Tuyệt đối tôn trọng **liêm chính học thuật** — không sao chép (*plagiarism*), trích dẫn đúng nguồn **APA 7** và khai báo trung thực khi sử dụng công cụ AI hỗ trợ.\n\n> [!EXAMPLE] Ví dụ thực tế 2 — Thiết lập Lịch tự học 1 tuần bằng Ma trận Eisenhower & Pomodoro\n> Sinh viên Quốc Bảo đăng ký 16 tín chỉ trong học kỳ 1. Thay vì chờ đến Chủ nhật mới mở bài tập nhóm, Bảo phân bổ:\n> - **Góc phần tư II (Quan trọng – Chưa khẩn cấp):** Mỗi tối Thứ 3 & Thứ 5 dành 2 phiên Pomodoro (50 phút) đọc trước bài giảng LMS và lật Flashcards; sáng Thứ 7 dành 2 giờ học nhóm qua Google Meet cập nhật báo cáo doanh nghiệp.\n> - **Góc phần tư IV (Không quan trọng – Không khẩn cấp):** Cài giới hạn thời gian ứng dụng mạng xã hội dưới 45 phút/ngày trong khung giờ học. Kết quả: điểm GPA học kỳ 1 đạt 3.6/4.0 mà không phải thức trắng đêm trước kỳ thi.\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Trong bối cảnh thị trường lao động chuyển dịch nhanh, tinh thần **học tập suốt đời (*Lifelong Learning*)** là năng lực sống còn. Theo **Đề án nâng cao nhận thức, phổ cập kỹ năng và phát triển nguồn nhân lực chuyển đổi số quốc gia đến năm 2025, định hướng đến năm 2030** (Quyết định 146/QĐ-TTg, ban hành năm 2022), Việt Nam đặt mục tiêu đào tạo hàng trăm nghìn nhân lực số chất lượng cao thông qua các nền tảng học trực tuyến mở đại chúng (MOOCs) và mô hình đại học số.\n> Nguồn: Thủ tướng Chính phủ Việt Nam (2022), Quyết định số 146/QĐ-TTg về phát triển nguồn nhân lực chuyển đổi số quốc gia.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Rất nhiều sinh viên năm nhất nhầm **học thụ động** (đọc lại slide nhiều lần, gạch chân vàng toàn bộ trang sách) là cách học hiệu quả nhất. Các nghiên cứu khoa học nhận thức chỉ ra rằng **chủ động gợi nhớ (*Active Recall*)** và **tự giải thích bằng ví dụ thực tế** giúp ghi nhớ lâu gấp nhiều lần so với đọc lặp thụ động. Ngoài ra, đừng quên rằng trong học chế tín chỉ, nghỉ học quá **20%** số buổi sẽ bị cấm thi cuối kỳ!\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Kỹ năng quản lý thời gian, ghi chép và ôn thi đại học: [OpenStax — College Success](https://openstax.org/details/books/college-success).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i01_fc",
      "moduleId": "dge_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Nhập môn Kinh tế số & Học Đại học (6 thẻ)",
      "summary": "Ôn nhanh 3 tầng Kinh tế số, OBE, Eisenhower, Cornell và Active Recall.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dge_fc1_1",
            "front": "3 tầng cấu thành phạm vi của Kinh tế số",
            "back": "1. Kinh tế số ICT (lõi công nghệ); 2. Kinh tế số Nền tảng (TMĐT, Fintech, gọi xe); 3. Kinh tế số Ngành (ứng dụng số vào nông nghiệp, sản xuất, du lịch, y tế)."
          },
          {
            "id": "dge_fc1_2",
            "front": "Vai trò \"Business–Tech Translator\" của cử nhân Kinh tế số",
            "back": "Cầu nối giữa bài toán kinh doanh (tài chính, marketing, vận hành) và công nghệ/dữ liệu (SQL, BI, AI, TMĐT) để tạo ra giá trị mới."
          },
          {
            "id": "dge_fc1_3",
            "front": "Đào tạo theo chuẩn đầu ra (OBE) là gì?",
            "back": "Outcome-Based Education: thiết kế toàn bộ nội dung, bài tập và đánh giá xoay quanh năng lực thực tế (CLOs/PLOs) mà sinh viên làm được sau khi học."
          },
          {
            "id": "dge_fc1_4",
            "front": "Góc phần tư quan trọng nhất cần đầu tư trong Ma trận Eisenhower",
            "back": "Góc phần tư II (Quan trọng nhưng chưa khẩn cấp): lập kế hoạch học tập, làm đề án sớm, trau dồi ngoại ngữ và kỹ năng nghề nghiệp."
          },
          {
            "id": "dge_fc1_5",
            "front": "Ghi chép Cornell gồm 3 phần nào?",
            "back": "Cột trái: từ khóa & câu hỏi gợi nhớ; Cột phải: nội dung bài giảng chính; Phần đáy: tóm tắt 3–4 dòng bằng ngôn từ của chính mình."
          },
          {
            "id": "dge_fc1_6",
            "front": "Active Recall (Chủ động gợi nhớ) khác gì đọc lại thụ động?",
            "back": "Active Recall buộc não tự truy xuất kiến thức qua câu hỏi, flashcard, tự giảng lại — tạo liên kết trí nhớ bền vững hơn hẳn đọc lướt/highlight."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i01_quiz",
      "moduleId": "dge_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Tổng quan ngành Kinh tế số & Học Đại học (6 câu • 10 phút)",
      "summary": "Kiểm tra hiểu biết về 3 tầng Kinh tế số, vai trò liên ngành và phương pháp tự học đại học.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "dge_q1_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Hoạt động sản xuất vi mạch, phát triển phần mềm và hạ tầng mạng 5G thuộc tầng nào trong phạm vi 3 tầng của Kinh tế số?",
            "options": [
              {
                "id": "a",
                "text": "Tầng 1 — Kinh tế số ICT (Kinh tế số lõi)"
              },
              {
                "id": "b",
                "text": "Tầng 3 — Kinh tế số ngành nông nghiệp"
              },
              {
                "id": "c",
                "text": "Kinh tế truyền thống hoàn toàn"
              },
              {
                "id": "d",
                "text": "Kinh tế tự cung tự cấp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hạ tầng viễn thông, phần cứng và công nghiệp phần mềm tạo nên tầng lõi ICT của nền kinh tế số."
          },
          {
            "id": "dge_q1_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Kỹ thuật quản lý thời gian chia phiên tập trung sâu 25 phút xen kẽ 5 phút nghỉ ngắn được gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Kỹ thuật Pomodoro"
              },
              {
                "id": "b",
                "text": "Ghi chép Cornell"
              },
              {
                "id": "c",
                "text": "Chuẩn hóa BCNF"
              },
              {
                "id": "d",
                "text": "Hiệu ứng mạng lưới"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Pomodoro (25 phút tập trung tuyệt đối + 5 phút nghỉ) giúp chống trì hoãn và duy trì độ tập trung cao."
          },
          {
            "id": "dge_q1_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Điểm khác biệt cốt lõi tạo nên lợi thế cạnh tranh của cử nhân ngành Kinh tế số so với các ngành đơn lĩnh vực là gì?",
            "options": [
              {
                "id": "a",
                "text": "Khả năng kết nối tư duy kinh tế – quản trị kinh doanh với kỹ năng khai thác dữ liệu và công nghệ số"
              },
              {
                "id": "b",
                "text": "Chỉ học lý thuyết kinh tế cổ điển mà không sử dụng máy tính"
              },
              {
                "id": "c",
                "text": "Chỉ học lắp ráp phần cứng máy tính mà không quan tâm thị trường"
              },
              {
                "id": "d",
                "text": "Không cần kỹ năng làm việc nhóm hay giao tiếp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ngành Kinh tế số đào tạo nhân sự liên ngành (Business–Tech Translator) kết hợp nền tảng kinh doanh với phân tích dữ liệu và công nghệ số."
          },
          {
            "id": "dge_q1_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Trong phương pháp ghi chép Cornell, vùng cột hẹp bên trái trang giấy được dùng để ghi gì?",
            "options": [
              {
                "id": "a",
                "text": "Từ khóa chính và câu hỏi gợi nhớ để tự kiểm tra (Active Recall) khi ôn tập"
              },
              {
                "id": "b",
                "text": "Sao chép nguyên văn toàn bộ slide của giảng viên"
              },
              {
                "id": "c",
                "text": "Danh sách phim giải trí cuối tuần"
              },
              {
                "id": "d",
                "text": "Để trống hoàn toàn không viết gì"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cột trái chứa từ khóa/câu hỏi giúp sinh viên che phần nội dung bên phải và chủ động tự kiểm tra khả năng hiểu bài."
          },
          {
            "id": "dge_q1_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Một nông trại cà phê ở Đắk Lắk lắp cảm biến độ ẩm tự động tưới tiêu và bán trực tiếp sản phẩm qua mã QR truy xuất nguồn gốc. Hoạt động này thuộc tầng nào của Kinh tế số?",
            "options": [
              {
                "id": "a",
                "text": "Tầng 3 — Kinh tế số ngành (số hóa ngành nông nghiệp)"
              },
              {
                "id": "b",
                "text": "Tầng 1 — Sản xuất vi mạch bán dẫn"
              },
              {
                "id": "c",
                "text": "Không liên quan đến kinh tế số"
              },
              {
                "id": "d",
                "text": "Kinh tế bao cấp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ứng dụng IoT, QR và thương mại số vào sản xuất nông nghiệp là biểu hiện điển hình của Kinh tế số ngành (Tầng 3)."
          },
          {
            "id": "dge_q1_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Còn 3 tuần nữa mới đến hạn nộp tiểu luận nhưng bạn chủ động dành 1 giờ mỗi tối Thứ 3 để khảo sát doanh nghiệp và viết dàn ý. Theo Ma trận Eisenhower, việc này nằm ở góc phần tư nào?",
            "options": [
              {
                "id": "a",
                "text": "Góc phần tư II: Quan trọng nhưng chưa khẩn cấp (nên ưu tiên đầu tư)"
              },
              {
                "id": "b",
                "text": "Góc phần tư IV: Không quan trọng và không khẩn cấp"
              },
              {
                "id": "c",
                "text": "Góc phần tư III: Khẩn cấp nhưng không quan trọng"
              },
              {
                "id": "d",
                "text": "Việc nên loại bỏ hoàn toàn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đầu tư vào Góc phần tư II giúp tạo chất lượng học thuật cao và tránh áp lực cháy deadline vào phút chót."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=cxn9HQx5sQs",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i02_art1",
      "moduleId": "dge_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Khái niệm, Nguồn gốc & Mục tiêu Chuyển đổi số Doanh nghiệp",
      "summary": "Video Microlearning Daily + Phân biệt Số hóa dữ liệu – Số hóa quy trình – Chuyển đổi số, lịch sử tiến hóa ứng dụng số và 4 mục tiêu cốt lõi.",
      "contentText": "> **Câu hỏi trọng tâm:** *Chuyển đổi số (Digital Transformation) bắt nguồn từ đâu, khác gì với việc chỉ mua phần mềm tin học văn phòng, và doanh nghiệp kỳ vọng đạt được 4 mục tiêu cốt lõi nào?*\n\n## 1. Khái niệm & Vai trò của Số hóa trong Quản lý Kinh doanh (Mục 2.1)\n\n**Chuyển đổi số doanh nghiệp (*Digital Transformation*)** là quá trình tích hợp sâu rộng công nghệ số (Cloud, Big Data, AI, IoT, Mobile) vào mọi khía cạnh hoạt động quản lý nhằm **thay đổi căn bản cách doanh nghiệp vận hành và kiến tạo giá trị mới cho khách hàng**. Cần phân biệt ba bậc thang trưởng thành số:\n1. **Số hóa thông tin (*Digitization*):** Chuyển sổ sách giấy sang tệp điện tử (scan hợp đồng PDF, nhập liệu Excel).\n2. **Số hóa quy trình (*Digitalization*):** Dùng phần mềm tự động hóa quy trình sẵn có (duyệt đơn nghỉ phép trực tuyến, xuất hóa đơn điện tử, quản lý kho bằng mã vạch).\n3. **Chuyển đổi số (*Digital Transformation*):** Đổi mới toàn diện **mô hình kinh doanh**, văn hóa ra quyết định dựa trên dữ liệu (*data-driven*) và trải nghiệm khách hàng đa kênh (*omnichannel*) — tạo ra những nguồn doanh thu mà doanh nghiệp truyền thống không thể có.\n\n## 2. Nguồn gốc & Quá trình Phát triển các Ứng dụng Kinh doanh số (Mục 2.2)\n\nQuá trình số hóa quản trị doanh nghiệp trải qua **4 làn sóng công nghệ** kéo dài hơn nửa thế kỷ:\n- **Thập niên 1970–1980 (Kỷ nguyên Máy tính lớn & Văn phòng điện tử):** Tự động hóa kế toán, bảng lương và lưu trữ hồ sơ cơ bản trên máy chủ nội bộ.\n- **Thập niên 1990–2000 (Kỷ nguyên Internet & ERP/E-Commerce):** Sự bùng nổ của Web 1.0, thư điện tử, hệ thống hoạch định nguồn lực doanh nghiệp (**ERP**) và các sàn thương mại điện tử đầu tiên (Amazon, eBay, Alibaba).\n- **Thập niên 2010 (Kỷ nguyên Di động, Đám mây & Mạng xã hội — SMAC):** Điện thoại thông minh, điện toán đám mây (**Cloud/SaaS**), mạng xã hội và phân tích dữ liệu lớn (**Big Data**) làm nảy sinh kinh tế nền tảng (Uber, Airbnb, Shopee, Grab).\n- **Thập niên 2020 trở đi (Kỷ nguyên AI, IoT & Tự động hóa thông minh):** Trí tuệ nhân tạo tạo sinh (**GenAI**), phân tích dự báo thời gian thực và kinh tế số xanh (*Dual Transformation — Chuyển đổi kép số & xanh*).\n\n## 3. Bốn Mục tiêu Cốt lõi của Hoạt động Số hóa Doanh nghiệp (Mục 2.3)\n\n| Mục tiêu chiến lược | Ý nghĩa quản trị | Chỉ số đo lường tiêu biểu |\n| :--- | :--- | :--- |\n| **1. Nâng cao trải nghiệm khách hàng** | Phục vụ 24/7, cá nhân hóa gợi ý sản phẩm, mua hàng mượt mà trên mọi thiết bị | NPS, tỷ lệ giữ chân khách hàng, thời gian phản hồi |\n| **2. Tối ưu hiệu suất & Giảm chi phí** | Tự động hóa tác vụ lặp lại, giảm sai sót nhập tay, tinh gọn tồn kho và nhân lực | Chi phí trên mỗi đơn hàng, thời gian xử lý quy trình |\n| **3. Ra quyết định nhanh theo dữ liệu** | Lãnh đạo xem báo cáo thời gian thực thay vì chờ tổng hợp sổ sách cuối tháng | Độ chính xác dự báo nhu cầu, tốc độ ra quyết định |\n| **4. Đổi mới mô hình kinh doanh** | Mở rộng kênh doanh thu mới (thuê bao SaaS, dữ liệu, tài chính nhúng) | Tỷ trọng doanh thu từ kênh số & sản phẩm mới |\n\n> [!EXAMPLE] Ví dụ thực tế 1 — Từ cửa hàng truyền thống đến mô hình Kinh doanh số\n> Một chuỗi nhà thuốc truyền thống trước đây chỉ bán lẻ tại quầy và ghi sổ nhập hàng bằng tay. Sau khi chuyển đổi số:\n> - **Vận hành:** Đồng bộ tồn kho thời gian thực giữa 1.000 nhà thuốc bằng hệ thống ERP đám mây, cảnh báo tự động thuốc sắp hết hạn.\n> - **Khách hàng:** Ứng dụng di động cho phép khách chụp toa thuốc, được dược sĩ tư vấn trực tuyến và giao hàng trong 2 giờ, đồng thời nhắc lịch uống thuốc tự động. Kết quả: doanh thu trên mỗi cửa hàng tăng mạnh trong khi tỷ lệ thất thoát tồn kho giảm rõ rệt.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Quản trị doanh nghiệp & đổi mới sáng tạo: [OpenStax — Introduction to Business](https://openstax.org/details/books/introduction-business).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=PeD35QUO_Vs",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i02_art2",
      "moduleId": "dge_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Hệ sinh thái Doanh nghiệp Số & Thực tiễn Số hóa tại Việt Nam hiện nay",
      "summary": "Video Digital Maturity Group + Hệ sinh thái doanh nghiệp số (CLO2), 5 trụ cột trưởng thành số và bức tranh thực tiễn số hóa SME tại Việt Nam.",
      "contentText": "> **Câu hỏi trọng tâm:** *Hệ sinh thái Kinh tế số trong một doanh nghiệp hiện đại gồm những mảnh ghép nào, và doanh nghiệp Việt Nam (đặc biệt nhóm SME) đang đứng ở đâu trên hành trình chuyển đổi số?*\n\n## 1. Hệ sinh thái Kinh tế số trong Doanh nghiệp Hiện đại (CLO2)\n\nMột doanh nghiệp số vận hành trơn tru nhờ sự kết nối liên thông giữa **5 lớp trong hệ sinh thái số**:\n1. **Lớp Hạ tầng & Dữ liệu (*Infrastructure & Data*):** Điện toán đám mây, mạng băng rộng, cơ sở dữ liệu tập trung và lớp an toàn thông tin.\n2. **Lớp Vận hành nội bộ (*Back-Office*):** Hệ thống ERP, kế toán điện tử, hóa đơn điện tử, chữ ký số và quản trị nhân sự số (HRM).\n3. **Lớp Tương tác khách hàng (*Front-Office*):** Website/App TMĐT, mạng xã hội, hệ thống e-CRM và tổng đài đa kênh.\n4. **Lớp Thanh toán & Giao vận đối tác (*Partner Ecosystem*):** Kết nối API với ngân hàng (VietQR), ví điện tử, đơn vị vận chuyển thông minh và nhà cung cấp.\n5. **Lớp Văn hóa & Nhân lực số (*Digital Culture & Talent*):** Đội ngũ nhân sự thành thạo công cụ số, sẵn sàng thử nghiệm nhanh (*agile mindset*) và tư duy lấy khách hàng làm trung tâm.\n\n## 2. Thực tiễn Hoạt động Số hóa Doanh nghiệp ở Việt Nam hiện nay (Mục 2.4)\n\nBức tranh chuyển đổi số tại Việt Nam có sự phân hóa rõ rệt giữa khối doanh nghiệp lớn và khối doanh nghiệp nhỏ và vừa (**SME** — chiếm gần 98% tổng số doanh nghiệp cả nước):\n- **Nhóm dẫn đầu (Ngân hàng, Viễn thông, Bán lẻ lớn):** Các ngân hàng thương mại Việt Nam đạt tỷ lệ giao dịch trên kênh số lên tới 90–95%; các tập đoàn như Viettel, FPT, Vinamilk, Thế Giới Di Động đã triển khai sâu AI, điện toán đám mây và chuỗi cung ứng số hóa toàn diện.\n- **Nhóm Doanh nghiệp nhỏ và vừa (SME):** Phần lớn đã bước qua giai đoạn khởi động (dùng hóa đơn điện tử, bán hàng trên Shopee/TikTok Shop, thanh toán QR, phần mềm kế toán MISA/KiotViet), nhưng vẫn gặp **4 rào cản lớn**:\n  1. *Thiếu vốn đầu tư ban đầu* và lo ngại chi phí duy trì phần mềm.\n  2. *Thiếu nhân lực am hiểu cả nghiệp vụ lẫn công nghệ số* (chính là cơ hội nghề nghiệp rộng mở cho sinh viên ngành Kinh tế số!).\n  3. *Thói quen ngại thay đổi* của lãnh đạo và nhân viên lâu năm.\n  4. *Lo ngại rủi ro rò rỉ dữ liệu* và thiếu lộ trình ưu tiên từng bước.\n\n> [!EXAMPLE] Ví dụ thực tế 2 — Lộ trình số hóa tinh gọn cho một doanh nghiệp F&B quy mô vừa tại TP.HCM\n> Một chuỗi 5 quán cà phê gặp tình trạng thất thoát nguyên liệu và không biết khách hàng quay lại bao nhiêu lần. Thay vì chi hàng tỷ đồng mua ERP phức tạp ngay lập tức, chủ quán chọn lộ trình 3 giai đoạn:\n> - **Giai đoạn 1 (Tháng 1–2):** Dùng phần mềm POS đám mây tích hợp VietQR và tự động trừ định lượng nguyên liệu mỗi khi xuất hóa đơn.\n> - **Giai đoạn 2 (Tháng 3–4):** Gắn chương trình tích điểm thành viên trên Zalo OA để thu thập dữ liệu tần suất mua và gửi ưu đãi sinh nhật tự động.\n> - **Giai đoạn 3 (Tháng 5–6):** Xem dashboard doanh thu theo khung giờ để điều phối ca nhân viên tối ưu, giúp giảm 18% chi phí nhân sự giờ thấp điểm.\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Theo **Báo cáo thường niên Chuyển đổi số Doanh nghiệp** do Cục Phát triển Doanh nghiệp (Bộ Kế hoạch và Đầu tư) phối hợp Cơ quan Phát triển Quốc tế Hoa Kỳ (USAID) công bố (2023–2024), khoảng **48,8%** doanh nghiệp Việt Nam từng sử dụng một số giải pháp chuyển đổi số nhưng hiện dừng lại do chưa phù hợp hoặc thiếu nhân lực vận hành; chỉ khoảng **2,2%** doanh nghiệp đạt mức trưởng thành số làm chủ công nghệ phân tích dữ liệu sâu. Điều này cho thấy chuyển đổi số thành công quyết định tới **70–80% ở con người, quy trình và tư duy quản trị**, không chỉ ở việc mua phần mềm.\n> Nguồn: Cục Phát triển Doanh nghiệp — Bộ Kế hoạch và Đầu tư & USAID (2023), Báo cáo thường niên Chuyển đổi số Doanh nghiệp Việt Nam.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Rất nhiều sinh viên định nghĩa sai rằng **Chuyển đổi số = Mua thật nhiều phần mềm đắt tiền hoặc chỉ đưa bài viết lên Facebook**. Hãy nhớ: **Công nghệ chỉ là công cụ**; Chuyển đổi số thực chất là thay đổi **quy trình, mô hình kinh doanh và văn hóa dữ liệu** nhằm tạo ra giá trị vượt trội cho khách hàng và hiệu quả bền vững cho tổ chức.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Nền tảng chuyển đổi số & quản trị kinh doanh: [OpenStax — Introduction to Business](https://openstax.org/details/books/introduction-business).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i02_fc",
      "moduleId": "dge_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Quản trị & Chuyển đổi số Doanh nghiệp (6 thẻ)",
      "summary": "Ôn nhanh 3 bậc số hóa, SMAC, hệ sinh thái doanh nghiệp số và rào cản SME.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dge_fc2_1",
            "front": "Phân biệt Digitization, Digitalization và Digital Transformation",
            "back": "Digitization: số hóa tài liệu; Digitalization: số hóa quy trình vận hành; Digital Transformation: tái cấu trúc toàn diện mô hình kinh doanh, văn hóa và giá trị khách hàng."
          },
          {
            "id": "dge_fc2_2",
            "front": "4 trụ cột công nghệ SMAC của làn sóng số thập niên 2010",
            "back": "Social (Mạng xã hội), Mobile (Di động), Analytics (Phân tích dữ liệu lớn), Cloud (Điện toán đám mây)."
          },
          {
            "id": "dge_fc2_3",
            "front": "Chuyển đổi kép (Dual Transformation) là gì?",
            "back": "Kết hợp đồng thời Chuyển đổi số (ứng dụng công nghệ/dữ liệu) và Chuyển đổi xanh (phát triển bền vững, giảm phát thải carbon)."
          },
          {
            "id": "dge_fc2_4",
            "front": "Front-Office vs. Back-Office trong hệ sinh thái doanh nghiệp số",
            "back": "Front-Office: các kênh tiếp xúc khách hàng (Web, App, e-CRM, Social); Back-Office: vận hành nội bộ (ERP, kế toán, kho vận, nhân sự)."
          },
          {
            "id": "dge_fc2_5",
            "front": "Yếu tố quyết định lớn nhất sự thành công của Chuyển đổi số",
            "back": "Con người, văn hóa tổ chức, cam kết lãnh đạo và quy trình (chiếm 70–80%), chứ không chỉ là việc mua phần mềm đắt tiền."
          },
          {
            "id": "dge_fc2_6",
            "front": "4 rào cản chính khi SME Việt Nam chuyển đổi số",
            "back": "1. Hạn chế vốn đầu tư; 2. Thiếu nhân lực số; 3. Ngại thay đổi thói quen cũ; 4. Lo ngại bảo mật dữ liệu và thiếu lộ trình."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i02_quiz",
      "moduleId": "dge_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Quản lý Doanh nghiệp & Chuyển đổi số (6 câu • 10 phút)",
      "summary": "Kiểm tra khái niệm chuyển đổi số, 4 mục tiêu, hệ sinh thái số và thực tiễn Việt Nam.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "dge_q2_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Trong 3 bậc thang trưởng thành số, việc chỉ quét (scan) hợp đồng giấy thành tệp PDF lưu vào máy tính thuộc mức độ nào?",
            "options": [
              {
                "id": "a",
                "text": "Số hóa thông tin (Digitization)"
              },
              {
                "id": "b",
                "text": "Chuyển đổi số toàn diện (Digital Transformation)"
              },
              {
                "id": "c",
                "text": "Chuyển đổi kép"
              },
              {
                "id": "d",
                "text": "Kinh tế nền tảng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chuyển tài liệu vật lý sang định dạng số mà chưa đổi quy trình hay mô hình kinh doanh chỉ mới là bước Digitization."
          },
          {
            "id": "dge_q2_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Trong hệ sinh thái doanh nghiệp số, các phần mềm kế toán, quản trị kho vận và nhân sự thuộc lớp nào?",
            "options": [
              {
                "id": "a",
                "text": "Lớp Vận hành nội bộ (Back-Office)"
              },
              {
                "id": "b",
                "text": "Lớp Mạng xã hội giải trí"
              },
              {
                "id": "c",
                "text": "Lớp Khách hàng vãng lai"
              },
              {
                "id": "d",
                "text": "Lớp Quảng cáo ngoài trời"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kế toán, kho vận, sản xuất và nhân sự (ERP/HRM) thuộc khối vận hành nội bộ Back-Office."
          },
          {
            "id": "dge_q2_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Vì sao nhiều doanh nghiệp chi rất nhiều tiền mua phần mềm hiện đại nhưng dự án chuyển đổi số vẫn thất bại?",
            "options": [
              {
                "id": "a",
                "text": "Vì xem nhẹ yếu tố con người, đào tạo nhân sự, văn hóa thay đổi và chưa chuẩn hóa quy trình nghiệp vụ trước khi đưa công nghệ vào"
              },
              {
                "id": "b",
                "text": "Vì phần mềm đám mây không thể hoạt động tại Việt Nam"
              },
              {
                "id": "c",
                "text": "Vì khách hàng không thích trải nghiệm mua hàng nhanh hơn"
              },
              {
                "id": "d",
                "text": "Vì chuyển đổi số không cần sự cam kết của ban lãnh đạo"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Công nghệ chỉ phát huy giá trị khi đi cùng tư duy lãnh đạo, quy trình rõ ràng và đội ngũ nhân sự biết vận hành."
          },
          {
            "id": "dge_q2_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Mục tiêu chiến lược nào của số hóa doanh nghiệp giúp ban lãnh đạo nhìn thấy doanh thu và tồn kho ngay lập tức thay vì chờ kế toán tổng hợp sổ giấy cuối tháng?",
            "options": [
              {
                "id": "a",
                "text": "Ra quyết định nhanh dựa trên dữ liệu thời gian thực (Data-driven decision-making)"
              },
              {
                "id": "b",
                "text": "Tăng số lượng hồ sơ giấy lưu trữ"
              },
              {
                "id": "c",
                "text": "Giảm tốc độ phản hồi khách hàng"
              },
              {
                "id": "d",
                "text": "Đóng cửa hoàn toàn kênh bán hàng trực tuyến"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Số hóa dữ liệu thời gian thực giúp lãnh đạo kịp thời phát hiện biến động thị trường và ra quyết định chính xác."
          },
          {
            "id": "dge_q2_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Một doanh nghiệp nhỏ kinh doanh thời trang có ngân sách hạn chế muốn bắt đầu chuyển đổi số hiệu quả. Bước đi đầu tiên hợp lý nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chọn 1 điểm nghẽn cấp thiết nhất (như quản lý tồn kho & đơn hàng đa kênh bằng phần mềm SaaS thuê bao) để đo hiệu quả rồi mới mở rộng"
              },
              {
                "id": "b",
                "text": "Vay vốn lớn tự xây trung tâm dữ liệu riêng và mua hệ thống ERP tập đoàn đa quốc gia ngay lập tức"
              },
              {
                "id": "c",
                "text": "Đợi 10 năm nữa khi tất cả đối thủ làm xong rồi mới tìm hiểu"
              },
              {
                "id": "d",
                "text": "Sa thải toàn bộ nhân viên bán hàng trước khi có phần mềm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Với SME, triển khai từng bước (quick wins) bằng giải pháp SaaS đám mây chi phí linh hoạt giúp giảm rủi ro và nhanh thu hồi vốn."
          },
          {
            "id": "dge_q2_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Một ngân hàng cho phép mở tài khoản trực tuyến 100% qua định danh eKYC, tích hợp ví điện tử và gợi ý gói tiết kiệm cá nhân hóa bằng AI. Đây là ví dụ của cấp độ nào?",
            "options": [
              {
                "id": "a",
                "text": "Chuyển đổi số toàn diện (Digital Transformation) đổi mới trải nghiệm và mô hình cung ứng dịch vụ"
              },
              {
                "id": "b",
                "text": "Chỉ là số hóa tài liệu giấy (Digitization)"
              },
              {
                "id": "c",
                "text": "Kinh doanh truyền thống tại quầy"
              },
              {
                "id": "d",
                "text": "Lưu trữ hồ sơ ngoại tuyến"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tái thiết kế hoàn toàn hành trình khách hàng bằng eKYC và AI thay đổi bản chất cung cấp dịch vụ ngân hàng — đúng chuẩn Digital Transformation."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=wYFtvWHhSVU",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i03_art1",
      "moduleId": "dge_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Kỹ năng Tìm kiếm, Đánh giá Thông tin & Điện toán Đám mây (Cloud)",
      "summary": "Video The Learning Studio + Kỹ năng tra cứu thông tin chuẩn (Boolean, CRAAP), điện toán đám mây (IaaS/PaaS/SaaS) và phần mềm mã nguồn mở.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để tìm kiếm – kiểm chứng thông tin kinh tế chính xác giữa biển dữ liệu nhiễu trên Internet, và doanh nghiệp tận dụng Điện toán đám mây cùng Phần mềm mã nguồn mở ra sao?*\n\n## 1. Kỹ năng Tìm kiếm & Đánh giá Thông tin Số (*Digital Information Literacy*)\n\nTrong nền kinh tế số, mọi quyết định kinh doanh hay báo cáo môn học đều bắt đầu từ việc tìm đúng thông tin tin cậy. Sinh viên cần thành thạo **toán tử tìm kiếm nâng cao (*Boolean & Search Operators*)**:\n- **Dấu ngoặc kép (`\"kinh tế số Việt Nam\"`):** Tìm chính xác cụm từ nguyên văn, tránh kết quả lan man.\n- **`site:` (`site:gso.gov.vn GDP 2024` hoặc `site:*.edu.vn`):** Giới hạn tìm kiếm trong tên miền chính thức của cơ quan nhà nước, trường đại học hoặc tổ chức quốc tế.\n- **`filetype:pdf`:** Lọc thẳng các báo cáo nghiên cứu, niên giám thống kê và sách trắng dạng PDF.\n- **Loại trừ (`-quảng_cáo`):** Bỏ các kết quả không mong muốn.\n\nSau khi tìm thấy nguồn, bắt buộc kiểm định độ tin cậy bằng **Bộ tiêu chí CRAAP**:\n1. **Currency (*Tính cập nhật*):** Số liệu có mới không (nên ưu tiên trong 3–5 năm gần nhất)?\n2. **Relevance (*Tính liên quan*):** Có trả lời đúng câu hỏi nghiên cứu không?\n3. **Authority (*Độ uy tín tác giả/cơ quan*):** Do GSO, SBV, World Bank, IMF, tạp chí khoa học hay chỉ là bài đăng vô danh?\n4. **Accuracy (*Tính chính xác*):** Có trích dẫn nguồn gốc, phương pháp khảo sát rõ ràng không?\n5. **Purpose (*Mục đích*):** Cung cấp tri thức khách quan hay đang bán hàng/quảng cáo trá hình?\n\n## 2. Điện toán Đám mây (*Cloud Computing*) & Phần mềm Mã nguồn mở (*Open Source*)\n\n**Điện toán đám mây** cho phép doanh nghiệp thuê hạ tầng máy chủ, cơ sở dữ liệu và phần mềm qua Internet theo mô hình trả tiền theo nhu cầu (*pay-as-you-go*) thay vì tự mua máy chủ vật lý tốn kém:\n- **IaaS (*Infrastructure as a Service*):** Thuê máy chủ ảo, lưu trữ, mạng (AWS EC2, Google Cloud, Cloudflare R2).\n- **PaaS (*Platform as a Service*):** Thuê môi trường lập trình và triển khai ứng dụng (Firebase, Cloudflare Workers).\n- **SaaS (*Software as a Service*):** Dùng ngay phần mềm hoàn chỉnh qua trình duyệt/ứng dụng (Google Workspace, Microsoft 365, Canva, Notion, Salesforce, MISA AMIS).\n\n**Phần mềm Mã nguồn mở (*Open-Source Software*):** Phần mềm công khai mã nguồn cho phép cộng đồng tự do sử dụng, kiểm tra và tùy biến (như **Odoo Community** cho ERP, **WordPress** cho website, **PostgreSQL/MySQL** cho CSDL, **Python** cho phân tích dữ liệu, **LibreOffice** cho văn phòng) — giúp doanh nghiệp SME Việt Nam tiết kiệm hàng trăm triệu đồng phí bản quyền phần mềm mỗi năm. Tuy nhiên, khi lựa chọn phần mềm mã nguồn mở, nhà quản trị cần đánh giá kỹ **tổng chi phí sở hữu (*TCO — Total Cost of Ownership*)** bao gồm chi phí cài đặt máy chủ, đào tạo nhân sự vận hành và chi phí bảo trì cập nhật bản vá bảo mật định kỳ để tránh phụ thuộc vào một cá nhân kỹ thuật duy nhất.\n\n> [!EXAMPLE] Ví dụ thực tế 1 — Tra cứu số liệu tin cậy cho Báo cáo ngành Bán lẻ Việt Nam\n> Thay vì gõ chung chung *\"thị trường bán lẻ Việt Nam\"* rồi copy bài blog không rõ tác giả, sinh viên áp dụng tổ hợp tìm kiếm:\n> - Truy vấn 1: `site:gso.gov.vn \"tổng mức bán lẻ\" 2024` → lấy số liệu gốc chính thức từ Tổng cục Thống kê.\n> - Truy vấn 2: `site:idea.gov.vn filetype:pdf \"Sách trắng thương mại điện tử\"` → lấy báo cáo ngành từ Bộ Công Thương.\n> - Kiểm tra theo CRAAP: Cả hai đều có thẩm quyền cấp quốc gia (*Authority*), cập nhật 2024 (*Currency*) và minh bạch phương pháp (*Accuracy*).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Kỹ năng phần mềm văn phòng & đám mây: [OpenStax — Workplace Software and Skills](https://openstax.org/details/books/workplace-software-skills).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=E5gBGtne31g",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i03_art2",
      "moduleId": "dge_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Hệ sinh thái Công cụ CNTT Quản lý Doanh nghiệp (ERP, CRM, BI & Cộng tác)",
      "summary": "Video The Smart Hands + Phân biệt chức năng ERP, CRM, BI, công cụ cộng tác dự án và cách lựa chọn bộ công cụ phù hợp quy mô doanh nghiệp.",
      "contentText": "> **Câu hỏi trọng tâm:** *Các phần mềm quản trị doanh nghiệp cốt lõi như ERP, CRM, BI và công cụ cộng tác số phối hợp với nhau như thế nào trong vận hành hằng ngày?*\n\n## 1. Nhận diện 5 Nhóm Ứng dụng CNTT Cốt lõi trong Quản lý Doanh nghiệp\n\nKhi khảo sát một doanh nghiệp số hóa (phục vụ đề án Chương 5–6), sinh viên cần nhận diện chính xác vai trò từng nhóm phần mềm:\n\n| Nhóm công cụ | Tên tiêu biểu | Chức năng quản trị cốt lõi | Phòng ban dùng chính |\n| :--- | :--- | :--- | :--- |\n| **1. ERP** (*Hoạch định nguồn lực*) | SAP, Oracle NetSuite, Odoo, MISA AMIS | Kết nối xuyên suốt tài chính – kế toán, mua hàng, kho vận, sản xuất và nhân sự trên 1 CSDL chung | Ban giám đốc, Kế toán, Kho, Sản xuất |\n| **2. CRM** (*Quản trị quan hệ KH*) | Salesforce, HubSpot, Getfly, Base CRM | Lưu trữ lịch sử tương tác khách hàng, quản lý phễu bán hàng (*pipeline*), tự động hóa chăm sóc & giữ chân khách | Kinh doanh, Marketing, CSKH |\n| **3. BI & Phân tích dữ liệu** | Power BI, Looker Studio, Tableau, Excel | Kết nối nhiều nguồn dữ liệu, trực quan hóa KPI bằng biểu đồ tương tác hỗ trợ lãnh đạo ra quyết định | Phân tích dữ liệu, Lãnh đạo, Tài chính |\n| **4. Cộng tác & Quản lý dự án** | Google Workspace, MS Teams, Notion, Trello, Jira | Đồng chỉnh sửa tài liệu đám mây, phân công công việc theo bảng Kanban, họp trực tuyến | Toàn doanh nghiệp & Làm việc nhóm |\n| **5. TMĐT & Thanh toán số** | Shopify, Haravan, Sapo, KiotViet, VNPay | Quản lý gian hàng đa kênh, đồng bộ đơn từ Shopee/TikTok/Web và đối soát thanh toán tự động | Bán lẻ, Thương mại điện tử |\n\n## 2. Cách ERP và CRM Phối hợp Khép kín Chuỗi Giá trị\n\nMột sai lầm phổ biến là xem ERP và CRM là hai công cụ thay thế nhau. Thực tế, **CRM phụ trách \"mặt tiền\" (*Front-Office*)** giúp tìm kiếm khách hàng tiềm năng, chốt hợp đồng và nuôi dưỡng mối quan hệ; còn **ERP phụ trách \"hậu phương\" (*Back-Office*)** giúp sản xuất, xuất kho, giao hàng và hạch toán doanh thu – công nợ. Khi tích hợp hai hệ thống, ngay giây phút nhân viên bán hàng nhấn *Chốt đơn* trên **CRM**, lệnh xuất kho và hóa đơn tự động được tạo trong **ERP** mà không cần nhập liệu lại hai lần — giúp rút ngắn thời gian xử lý đơn hàng và loại bỏ hoàn toàn sai sót thủ công giữa các phòng ban!\n\n> [!EXAMPLE] Ví dụ thực tế 2 — Bộ công cụ số tối ưu chi phí cho một Startup Thương mại Điện tử 15 người\n> Một startup bán mỹ phẩm thiên nhiên xây dựng bộ công cụ số hoàn toàn trên nền tảng SaaS & mã nguồn mở:\n> - **Cộng tác nội bộ:** Google Workspace (Email tên miền riêng, Drive lưu trữ phân quyền) + Trello theo dõi lịch sản xuất nội dung.\n> - **Bán hàng & CSKH:** Haravan đồng bộ đơn hàng từ Website, Shopee, TikTok Shop; HubSpot CRM miễn phí quản lý danh sách khách hàng thân thiết.\n> - **Báo cáo quản trị:** Google Looker Studio kết nối tự động với Google Sheets & GA4 để chủ doanh nghiệp xem doanh thu, chi phí quảng cáo và tồn kho mỗi sáng ngay trên điện thoại.\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Nhằm hỗ trợ hàng trăm nghìn doanh nghiệp nhỏ và vừa tiếp cận công cụ quản trị hiện đại, Bộ Thông tin và Truyền thông đã triển khai **Chương trình Hỗ trợ Doanh nghiệp nhỏ và vừa Chuyển đổi số (SMEdx)** (từ năm 2021 đến nay), tập hợp hệ sinh thái các nền tảng số \"Make in Vietnam\" như phần mềm kế toán – quản trị đám mây, hóa đơn điện tử, chữ ký số và nền tảng bán hàng đa kênh với chính sách dùng thử miễn phí và ưu đãi chi phí cho SME.\n> Nguồn: Bộ Thông tin và Truyền thông Việt Nam (2024), Cổng thông tin Chương trình SMEdx (smedx.mic.gov.vn).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Sinh viên hay nhầm lẫn **ERP** với **CRM** (ví dụ: chọn CRM để quản lý dây chuyền sản xuất và hạch toán sổ cái kế toán — **SAI**!). Hãy nhớ quy tắc phân biệt nhanh: nhắc đến *khách hàng tiềm năng, phễu bán hàng, chăm sóc hậu mãi* → **CRM**; nhắc đến *tồn kho, sản xuất, mua hàng, kế toán tài chính, nhân sự* → **ERP**.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Tìm hiểu thêm về CRM & Công cụ kinh doanh số: [HubSpot Academy](https://academy.hubspot.com/).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i03_fc",
      "moduleId": "dge_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Kỹ năng Thông tin & Công cụ Số (6 thẻ)",
      "summary": "Ôn nhanh CRAAP, toán tử tìm kiếm, IaaS/PaaS/SaaS, Open Source, ERP và CRM.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dge_fc3_1",
            "front": "Bộ tiêu chí CRAAP đánh giá độ tin cậy thông tin",
            "back": "Currency (Cập nhật), Relevance (Liên quan), Authority (Thẩm quyền nguồn), Accuracy (Chính xác), Purpose (Mục đích khách quan hay quảng cáo)."
          },
          {
            "id": "dge_fc3_2",
            "front": "Tác dụng của toán tử site: và filetype: khi tìm kiếm Google",
            "back": "site: giới hạn kết quả trong 1 tên miền uy tín (VD: site:gso.gov.vn); filetype: lọc đúng định dạng tệp báo cáo (VD: filetype:pdf)."
          },
          {
            "id": "dge_fc3_3",
            "front": "Phân biệt IaaS, PaaS và SaaS trong Điện toán đám mây",
            "back": "IaaS: thuê máy chủ/lưu trữ ảo; PaaS: thuê nền tảng lập trình; SaaS: dùng ngay phần mềm hoàn chỉnh qua trình duyệt (Google Workspace, Canva, MISA)."
          },
          {
            "id": "dge_fc3_4",
            "front": "Phần mềm mã nguồn mở (Open-Source Software) mang lại lợi ích gì?",
            "back": "Công khai mã nguồn, miễn phí bản quyền cốt lõi, dễ tùy biến và có cộng đồng hỗ trợ lớn (Odoo, WordPress, PostgreSQL, Python)."
          },
          {
            "id": "dge_fc3_5",
            "front": "Phân biệt ngắn gọn ERP và CRM",
            "back": "CRM quản lý tương tác khách hàng & phễu bán hàng (Front-Office); ERP tích hợp kế toán, kho, sản xuất, mua hàng, nhân sự (Back-Office)."
          },
          {
            "id": "dge_fc3_6",
            "front": "Công cụ BI (Business Intelligence) dùng để làm gì?",
            "back": "Kết nối đa nguồn dữ liệu và trực quan hóa KPI bằng biểu đồ tương tác (Power BI, Looker Studio, Tableau) phục vụ ra quyết định nhanh."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i03_quiz",
      "moduleId": "dge_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Kỹ năng Thông tin & Công cụ CNTT (6 câu • 10 phút)",
      "summary": "Kiểm tra kỹ năng tìm kiếm/đánh giá thông tin, Cloud SaaS, Open Source và ERP/CRM/BI.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "dge_q3_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Việc doanh nghiệp sử dụng trực tiếp Google Workspace, Notion hoặc Canva trên trình duyệt theo gói thuê bao hàng tháng thuộc mô hình điện toán đám mây nào?",
            "options": [
              {
                "id": "a",
                "text": "SaaS (Software as a Service)"
              },
              {
                "id": "b",
                "text": "IaaS (Infrastructure as a Service)"
              },
              {
                "id": "c",
                "text": "Máy chủ vật lý nội bộ"
              },
              {
                "id": "d",
                "text": "Mạng LAN ngoại tuyến"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "SaaS cung cấp phần mềm ứng dụng hoàn chỉnh sẵn dùng qua trình duyệt/ứng dụng theo gói thuê bao."
          },
          {
            "id": "dge_q3_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Trong bộ tiêu chí CRAAP kiểm định độ tin cậy của nguồn thông tin, chữ cái \"A\" đầu tiên (Authority) kiểm tra yếu tố nào?",
            "options": [
              {
                "id": "a",
                "text": "Uy tín, chuyên môn và thẩm quyền của tác giả hoặc tổ chức phát hành nguồn tin"
              },
              {
                "id": "b",
                "text": "Màu sắc thiết kế đẹp mắt của trang web"
              },
              {
                "id": "c",
                "text": "Số lượng quảng cáo xuất hiện trên trang"
              },
              {
                "id": "d",
                "text": "Độ dài tiêu đề bài viết"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Authority đánh giá xem tác giả/cơ quan công bố có đủ chuyên môn và thẩm quyền tin cậy (như GSO, WB, tạp chí khoa học) hay không."
          },
          {
            "id": "dge_q3_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Hệ thống phần mềm nào đóng vai trò tích hợp đồng bộ dữ liệu giữa kế toán, quản lý tồn kho, mua hàng và sản xuất trên một cơ sở dữ liệu chung?",
            "options": [
              {
                "id": "a",
                "text": "ERP (Enterprise Resource Planning)"
              },
              {
                "id": "b",
                "text": "Phần mềm chỉnh sửa ảnh"
              },
              {
                "id": "c",
                "text": "Trình duyệt web cá nhân"
              },
              {
                "id": "d",
                "text": "Ứng dụng nghe nhạc"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "ERP là hệ thống hoạch định nguồn lực doanh nghiệp tích hợp các nghiệp vụ vận hành nội bộ (Back-Office)."
          },
          {
            "id": "dge_q3_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Lợi ích nổi bật khi doanh nghiệp nhỏ và vừa sử dụng phần mềm mã nguồn mở (Open Source như Odoo Community, WordPress, PostgreSQL) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tiết kiệm chi phí bản quyền ban đầu, minh bạch mã nguồn và linh hoạt tùy biến theo nghiệp vụ"
              },
              {
                "id": "b",
                "text": "Không bao giờ cần cập nhật bảo mật"
              },
              {
                "id": "c",
                "text": "Chỉ chạy được khi không có Internet"
              },
              {
                "id": "d",
                "text": "Tự động sinh ra khách hàng mà không cần marketing"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phần mềm mã nguồn mở giúp giảm mạnh chi phí bản quyền cố định và cho phép cộng đồng/đội IT tùy chỉnh linh hoạt."
          },
          {
            "id": "dge_q3_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Bạn cần tìm file PDF Báo cáo chỉ số thương mại điện tử chính thức từ tên miền của Hiệp hội Thương mại điện tử Việt Nam (vecom.vn). Cú pháp tìm kiếm nào chính xác và tiết kiệm thời gian nhất?",
            "options": [
              {
                "id": "a",
                "text": "site:vecom.vn filetype:pdf \"chỉ số thương mại điện tử\""
              },
              {
                "id": "b",
                "text": "thương mại điện tử là gì facebook"
              },
              {
                "id": "c",
                "text": "tải file pdf miễn phí bất kỳ"
              },
              {
                "id": "d",
                "text": "vecom chấm vn năm nào cũng được"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kết hợp site:, filetype:pdf và cụm từ trong ngoặc kép lọc trực tiếp đúng tài liệu gốc uy tín."
          },
          {
            "id": "dge_q3_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Giám đốc kinh doanh muốn có một bảng điều khiển trực quan tự động cập nhật biểu đồ doanh thu theo từng tỉnh thành và tỷ lệ hoàn đơn mỗi sáng từ nhiều tệp dữ liệu khác nhau. Nhóm công cụ nào phù hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Công cụ Business Intelligence (Power BI, Looker Studio hoặc Tableau)"
              },
              {
                "id": "b",
                "text": "Trình soạn thảo văn bản thuần Notepad"
              },
              {
                "id": "c",
                "text": "Phần mềm vẽ ảnh minh họa tĩnh"
              },
              {
                "id": "d",
                "text": "Ghi chép bằng sổ tay giấy"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Các nền tảng BI chuyên dụng để kết nối đa nguồn dữ liệu và xây dựng dashboard KPI tự động cập nhật cho lãnh đạo."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=D5gSpj3BjU0",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i04_art1",
      "moduleId": "dge_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Bản đồ Vị trí Công việc, Xu hướng Tương lai & Kỹ năng Ngành Kinh tế số",
      "summary": "Video Prof. Rahul Pandya + 6 nhóm nghề nghiệp cốt lõi của cử nhân Kinh tế số, xu hướng AI/dữ liệu tương lai và mô hình năng lực chữ T.",
      "contentText": "> **Câu hỏi trọng tâm:** *Sinh viên tốt nghiệp ngành Kinh tế số có thể đảm nhiệm những vị trí công việc cụ thể nào, và cần rèn luyện tổ hợp kỹ năng nào để không bị AI thay thế?*\n\n## 1. Các Vị trí Công việc Nổi bật trong Ngành Kinh tế số (Mục 4.1)\n\nNhờ nền tảng kết hợp giữa **kinh tế – quản trị** và **dữ liệu – công nghệ**, cử nhân Kinh tế số có biên độ lựa chọn nghề nghiệp rất rộng ở cả doanh nghiệp công nghệ, ngân hàng, thương mại điện tử lẫn cơ quan hoạch định chính sách:\n\n| Nhóm nghề nghiệp | Vị trí tiêu biểu | Nhiệm vụ chính hằng ngày | Công cụ trọng tâm |\n| :--- | :--- | :--- | :--- |\n| **1. Phân tích Dữ liệu & Kinh doanh** | *Business Analyst (BA), Data Analyst (DA), BI Analyst* | Khai thác dữ liệu khách hàng/doanh thu, viết tài liệu yêu cầu nghiệp vụ, xây dashboard hỗ trợ lãnh đạo | SQL, Excel nâng cao, Power BI, Python |\n| **2. Thương mại Điện tử & Vận hành số** | *E-Commerce Executive, Key Account Manager (KAM)* | Quản trị gian hàng đa sàn (Shopee/TikTok/Lazada), tối ưu chuyển đổi, vận hành kho & khuyến mãi | Seller Center, Haravan, Sapo, GA4 |\n| **3. Marketing Số & Tăng trưởng** | *Digital Marketer, Performance Specialist, Growth Marketer* | Triển khai SEO, Content, Google/Meta/TikTok Ads, đo lường CTR/CPA/ROAS và phễu tăng trưởng | Google Ads, Meta Business, HubSpot |\n| **4. Chuyển đổi số & Sản phẩm số** | *Digital Transformation Consultant, Product Owner (PO)* | Khảo sát quy trình doanh nghiệp, triển khai ERP/CRM, điều phối đội kỹ thuật phát triển sản phẩm | Jira, Notion, Miro, Odoo/SAP |\n| **5. Tài chính Số & Fintech** | *Fintech Operations, Digital Banking Specialist, Risk Analyst* | Vận hành sản phẩm ví điện tử, thanh toán QR, phân tích rủi ro tín dụng bằng dữ liệu số | Core Banking, SQL, Công cụ chấm điểm |\n| **6. Khởi nghiệp Số & Quản trị Dự án** | *Digital Entrepreneur, Project Coordinator* | Xây dựng mô hình kinh doanh số tinh gọn (*Lean Startup*), quản lý tiến độ và ngân sách dự án | Business Model Canvas, Trello, Asana |\n\n## 2. Xu hướng Tương lai & Bản đồ Kỹ năng Chữ T (*T-Shaped Skills*, Mục 4.2 & 4.3)\n\nSự bùng nổ của **Trí tuệ nhân tạo tạo sinh (GenAI)**, **thương mại mạng xã hội (*Social Commerce*)** và **kinh tế xanh** đang thay đổi cấu trúc việc làm: các công việc nhập liệu thuần túy giảm nhanh, trong khi nhu cầu nhân sự biết **đặt đúng câu hỏi kinh doanh, kiểm chứng kết quả AI và giao tiếp thuyết phục** tăng mạnh.\n\nSinh viên Kinh tế số nên xây dựng hồ sơ năng lực theo **Mô hình chữ T (*T-Shaped Professional*)**:\n- **Thanh ngang (Kiến thức rộng liên ngành):** Hiểu tổng quan kinh tế vi/vĩ mô, tài chính, marketing, luật số, kỹ năng giao tiếp đa phương tiện, tiếng Anh thương mại và làm việc nhóm.\n- **Trục dọc (Chiều sâu chuyên môn):** Chọn **1 mũi nhọn chuyên sâu** ngay từ năm 2–3 (ví dụ: *Phân tích dữ liệu SQL/BI*, *Vận hành TMĐT đa kênh*, hoặc *Performance Marketing*) để tạo lợi thế rõ rệt khi ứng tuyển.\n\n> [!EXAMPLE] Ví dụ thực tế 1 — So sánh Hồ sơ Sinh viên Chung chung vs. Hồ sơ Chữ T\n> - **Hồ sơ chung chung:** Ghi \"Biết tin học văn phòng, chăm chỉ, thích kinh doanh\" → rất khó qua vòng lọc hồ sơ tự động (ATS).\n> - **Hồ sơ Chữ T (Định hướng Business/Data Analyst):** Thanh ngang hiểu quy trình bán lẻ & marketing; trục dọc có **portfolio gồm 2 dự án thật** (1 CSDL quản lý bán hàng chuẩn 3NF trên MySQL + 1 dashboard Power BI phân tích 10.000 dòng đơn hàng) kèm chứng chỉ Google Analytics và tiếng Anh TOEIC 750+. Nhà tuyển dụng nhìn thấy ngay năng lực làm được việc từ tuần đầu tiên.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Hướng dẫn khám phá nghề nghiệp cho sinh viên: [OpenStax — College Success](https://openstax.org/details/books/college-success).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=QRjEN9EagnE",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i04_art2",
      "moduleId": "dge_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Lập Kế hoạch Phát triển Cá nhân (IDP), Viết CV Chuẩn ATS & Phỏng vấn STAR",
      "summary": "Video Learn and Success + Thiết kế kế hoạch IDP theo nguyên tắc SMART, tối ưu CV/LinkedIn vượt hệ thống lọc ATS và trả lời phỏng vấn theo mô hình STAR.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để xây dựng một Kế hoạch Phát triển Cá nhân (IDP) khả thi trong 4 năm đại học, viết CV gây ấn tượng trong 15 giây đầu và chinh phục nhà tuyển dụng bằng mô hình STAR?*\n\n## 1. Lập Kế hoạch Phát triển Cá nhân (*Individual Development Plan — IDP*, Mục 4.4)\n\nMột bản **IDP** chất lượng không phải là danh sách ước mơ mơ hồ (*\"muốn giỏi tiếng Anh\"*), mà phải chuyển hóa thành **mục tiêu SMART** (*Specific – Measurable – Achievable – Relevant – Time-bound*):\n1. **Đánh giá bản thân (SWOT cá nhân):** Xác định rõ *Điểm mạnh (Strengths)*, *Điểm yếu (Weaknesses)*, *Cơ hội ngành (Opportunities)* và *Thách thức (Threats)*.\n2. **Xác định mục tiêu 1–3 năm:** Ví dụ: *\"Đạt chứng chỉ tiếng Anh TOEIC 700+ và hoàn thành 2 dự án phân tích dữ liệu công khai trên GitHub/LinkedIn trước tháng 6 năm 3 để ứng tuyển vị trí Thực tập sinh Business Analyst.\"*\n3. **Lộ trình hành động theo quý & Đánh giá định kỳ:** Chia mục tiêu lớn thành các cột mốc 90 ngày, tìm người cố vấn (*mentor* — giảng viên hoặc cựu sinh viên) để góp ý điều chỉnh.\n\n## 2. Chuẩn bị Hồ sơ Ứng tuyển (CV/Portfolio) & Kỹ năng Phỏng vấn (Mục 4.5)\n\n**a) Viết CV chuẩn ATS (*Applicant Tracking System*):**\n- Nhiều doanh nghiệp lớn dùng phần mềm ATS tự động quét từ khóa kỹ năng từ bản mô tả công việc (*Job Description — JD*). Vì vậy, CV nên dùng bố cục **1 cột hoặc 2 cột gọn gàng**, phông chữ rõ ràng, xuất định dạng PDF chuẩn văn bản (tránh ảnh chèn chữ rối mắt).\n- **Công thức viết gạch đầu dòng thành tích (Action Verb + Task + Metric):** Thay vì viết *\"Tham gia CLB Marketing\"*, hãy viết *\"Quản trị Fanpage CLB sinh viên, triển khai 24 bài viết và chiến dịch sự kiện thu hút **1.200 lượt đăng ký**, tăng **35%** lượng tương tác trong 2 tháng.\"*\n- Đính kèm đường dẫn **LinkedIn** và **Portfolio số** (link slide dự án, bảng dashboard, bài báo cáo xuất sắc từ các môn học LMS!).\n\n**b) Chinh phục Phỏng vấn Hành vi bằng Mô hình STAR:**\nKhi nhà tuyển dụng hỏi *\"Hãy kể về một lần bạn giải quyết xung đột trong nhóm hoặc xử lý áp lực deadline\"*, hãy trả lời mạch lạc theo 4 bước:\n- **S — Situation (*Tình huống*):** Nêu ngắn gọn bối cảnh dự án (1–2 câu).\n- **T — Task (*Nhiệm vụ*):** Trách nhiệm cụ thể của bạn là gì?\n- **A — Action (*Hành động*):** Bạn đã làm gì cụ thể để giải quyết (phần quan trọng nhất — dùng đại từ *\"Tôi\"* thay vì chỉ nói chung *\"Nhóm em\"*)?\n- **R — Result (*Kết quả*):** Con số hoặc bài học định lượng thu được sau hành động đó.\n\n> [!EXAMPLE] Ví dụ thực tế 2 — Câu trả lời Phỏng vấn chuẩn STAR cho vị trí Thực tập sinh E-Commerce\n> **Câu hỏi:** *\"Em đã từng làm dự án nào liên quan đến thương mại điện tử chưa?\"*\n> - **S (Tình huống):** *\"Trong môn Thương mại điện tử học kỳ trước, nhóm em xây dựng kế hoạch tối ưu gian hàng cho một xưởng cà phê nhỏ có tỷ lệ chuyển đổi dưới 1%.\"*\n> - **T (Nhiệm vụ):** *\"Em phụ trách phân tích phễu hành vi khách hàng trên trang sản phẩm và viết lại mô tả chuẩn SEO.\"*\n> - **A (Hành động):** *\"Em rà soát 150 đánh giá khách hàng, bổ sung ảnh thật quy trình rang xay, thiết kế bảng so sánh 3 dòng sản phẩm và đề xuất combo dùng thử.\"*\n> - **R (Kết quả):** *\"Sau 3 tuần thử nghiệm, tỷ lệ nhấp vào giỏ hàng tăng 28% và báo cáo của nhóm đạt 9.2/10 điểm cao nhất lớp.\"*\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Theo **Báo cáo Tương lai Việc làm (Future of Jobs Report 2023–2025) của Diễn đàn Kinh tế Thế giới (WEF)** và khảo sát thị trường tuyển dụng tại Việt Nam, nhóm kỹ năng tăng trưởng nhu cầu nhanh nhất gồm **tư duy phân tích (*Analytical Thinking*)**, **tư duy sáng tạo**, **năng lực công nghệ – AI & Big Data** và **khả năng thích ứng học hỏi liên tục**. Sinh viên biết xây dựng hồ sơ dự án thực tế ngay từ năm 1–2 có tỷ lệ nhận lời mời thực tập cao gấp nhiều lần so với sinh viên chỉ nộp bảng điểm đơn thuần.\n> Nguồn: World Economic Forum (WEF, 2023), Future of Jobs Report 2023.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Hai lỗi phổ biến nhất khi viết mục tiêu IDP và CV: (1) Viết mục tiêu chung chung không có con số và thời hạn (*\"cố gắng học tốt hơn\"* — vi phạm **Measurable** và **Time-bound** của SMART); (2) Khi trả lời phỏng vấn theo mô hình STAR lại kể quá dài phần bối cảnh (*Situation*) nhưng bỏ trống phần hành động cá nhân (*Action*) và kết quả đo lường (*Result*).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Kỹ năng viết hồ sơ ứng tuyển & giao tiếp tuyển dụng: [Business Communication for Success (UMN)](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i04_fc",
      "moduleId": "dge_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Định hướng Nghề nghiệp Kinh tế số (6 thẻ)",
      "summary": "Ôn nhanh T-Shaped Skills, IDP, mục tiêu SMART, CV chuẩn ATS và mô hình STAR.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dge_fc4_1",
            "front": "Mô hình năng lực chữ T (T-Shaped Professional)",
            "back": "Thanh ngang: kiến thức rộng liên ngành & kỹ năng mềm; Trục dọc: năng lực chuyên sâu vượt trội ở 1 lĩnh vực mũi nhọn (VD: Data/SQL hoặc E-Commerce)."
          },
          {
            "id": "dge_fc4_2",
            "front": "IDP (Individual Development Plan) là gì?",
            "back": "Kế hoạch phát triển cá nhân giúp sinh viên/nhân sự xác định điểm mạnh–yếu, mục tiêu nghề nghiệp SMART và lộ trình hành động theo từng mốc thời gian."
          },
          {
            "id": "dge_fc4_3",
            "front": "5 tiêu chí của mục tiêu SMART",
            "back": "Specific (Cụ thể), Measurable (Đo lường được), Achievable (Khả thi), Relevant (Liên quan mục tiêu lớn), Time-bound (Có hạn chót rõ ràng)."
          },
          {
            "id": "dge_fc4_4",
            "front": "ATS (Applicant Tracking System) trong tuyển dụng là gì?",
            "back": "Hệ thống phần mềm tự động sàng lọc CV dựa trên từ khóa kỹ năng khớp với mô tả công việc (JD) trước khi chuyển tới nhà tuyển dụng."
          },
          {
            "id": "dge_fc4_5",
            "front": "Mô hình STAR khi trả lời phỏng vấn hành vi",
            "back": "Situation (Tình huống) → Task (Nhiệm vụ) → Action (Hành động cụ thể của bản thân) → Result (Kết quả đo lường được)."
          },
          {
            "id": "dge_fc4_6",
            "front": "Công thức viết thành tích ấn tượng trong CV",
            "back": "Động từ hành động mạnh + Công việc đã làm + Con số kết quả định lượng (VD: \"Tăng 35% lượng tương tác trong 2 tháng\")."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i04_quiz",
      "moduleId": "dge_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Định hướng Nghề nghiệp Kinh tế số (6 câu • 10 phút)",
      "summary": "Kiểm tra hiểu biết về vị trí công việc, mô hình chữ T, mục tiêu SMART, ATS và STAR.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "dge_q4_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Trong mô hình trả lời phỏng vấn hành vi \"STAR\", chữ cái \"A\" đại diện cho thành phần nào?",
            "options": [
              {
                "id": "a",
                "text": "Action (Hành động cụ thể bạn đã thực hiện để giải quyết vấn đề)"
              },
              {
                "id": "b",
                "text": "Age (Độ tuổi của ứng viên)"
              },
              {
                "id": "c",
                "text": "Advertisement (Quảng cáo)"
              },
              {
                "id": "d",
                "text": "Algorithm (Thuật toán)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "STAR gồm Situation (Tình huống), Task (Nhiệm vụ), Action (Hành động) và Result (Kết quả)."
          },
          {
            "id": "dge_q4_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Vị trí công việc nào chuyên phân tích yêu cầu nghiệp vụ kinh doanh, khai thác dữ liệu và làm cầu nối giữa các phòng ban với đội ngũ kỹ thuật phần mềm?",
            "options": [
              {
                "id": "a",
                "text": "Business Analyst (BA — Chuyên viên Phân tích Kinh doanh)"
              },
              {
                "id": "b",
                "text": "Thợ bảo trì điện lạnh"
              },
              {
                "id": "c",
                "text": "Nhân viên lễ tân hành chính thuần túy"
              },
              {
                "id": "d",
                "text": "Tài xế xe tải đường dài"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Business Analyst (BA) là một trong những vị trí nghề nghiệp cốt lõi, phù hợp nhất với nền tảng liên ngành của sinh viên Kinh tế số."
          },
          {
            "id": "dge_q4_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Trong mô hình năng lực chữ T (T-Shaped Professional), ý nghĩa của \"trục dọc\" là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chiều sâu chuyên môn vượt trội ở một lĩnh vực mũi nhọn cụ thể để tạo lợi thế cạnh tranh"
              },
              {
                "id": "b",
                "text": "Chỉ biết mỗi kỹ năng ở mức sơ sài bề mặt"
              },
              {
                "id": "c",
                "text": "Từ chối hợp tác với các phòng ban khác"
              },
              {
                "id": "d",
                "text": "Chỉ tập trung vào chiều cao của ứng viên"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trục dọc thể hiện chuyên môn sâu ở một mũi nhọn (như SQL/BI, TMĐT hoặc Performance Marketing), kết hợp thanh ngang là kiến thức rộng liên ngành."
          },
          {
            "id": "dge_q4_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Vì sao khi viết CV ứng tuyển doanh nghiệp hiện đại, ứng viên nên tránh chèn bảng biểu quá phức tạp hoặc xuất CV dưới dạng file ảnh chụp?",
            "options": [
              {
                "id": "a",
                "text": "Vì hệ thống lọc hồ sơ tự động (ATS) khó đọc được chữ nằm trong ảnh hoặc bảng lồng phức tạp, khiến CV bị loại oan"
              },
              {
                "id": "b",
                "text": "Vì nhà tuyển dụng không có máy tính để mở file PDF"
              },
              {
                "id": "c",
                "text": "Vì CV không được phép ghi kinh nghiệm dự án"
              },
              {
                "id": "d",
                "text": "Vì hệ thống ATS chỉ chấp nhận CV viết tay trên giấy"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hệ thống ATS phân tích văn bản thuần từ file PDF/DOCX để khớp từ khóa JD; thiết kế quá rườm rà dạng ảnh dễ làm mất dữ liệu khi quét."
          },
          {
            "id": "dge_q4_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Mục tiêu phát triển cá nhân nào dưới đây tuân thủ ĐẦY ĐỦ nhất 5 tiêu chí SMART?",
            "options": [
              {
                "id": "a",
                "text": "Hoàn thành khóa SQL & Power BI, xây dựng 2 dự án phân tích bán lẻ đưa lên Portfolio và đạt TOEIC 700+ trước ngày 30/6/2027 để ứng tuyển thực tập BA"
              },
              {
                "id": "b",
                "text": "Cố gắng học giỏi hơn và kiếm thật nhiều tiền trong tương lai"
              },
              {
                "id": "c",
                "text": "Muốn trở thành CEO tập đoàn công nghệ trong tuần tới"
              },
              {
                "id": "d",
                "text": "Thỉnh thoảng đọc vài bài báo về kinh tế số khi rảnh"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mục tiêu có nội dung cụ thể (SQL/Power BI, 2 dự án), đo lường được (TOEIC 700+), khả thi, gắn vị trí BA và có mốc thời gian rõ ràng (30/6/2027)."
          },
          {
            "id": "dge_q4_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Cách viết mô tả kinh nghiệm nào trong CV gây ấn tượng chuyên nghiệp nhất với nhà tuyển dụng ngành Kinh tế số?",
            "options": [
              {
                "id": "a",
                "text": "Phân tích 5.000 dòng dữ liệu đơn hàng bằng Excel/SQL, đề xuất gói combo giúp tăng giá trị đơn hàng trung bình 18% trong đồ án môn học"
              },
              {
                "id": "b",
                "text": "Có làm bài tập nhóm môn học ở trường đại học"
              },
              {
                "id": "c",
                "text": "Siêng năng, trung thực, chịu khó học hỏi và thích nghe nhạc"
              },
              {
                "id": "d",
                "text": "Biết mở máy tính và gửi email"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Áp dụng công thức Động từ hành động + Công cụ chuyên môn + Con số kết quả định lượng chứng minh rõ năng lực thực thi."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=h1Eg7hnl60o",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i05_art1",
      "moduleId": "dge_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Cấu trúc Báo cáo Kinh doanh & Quy trình Khảo sát Doanh nghiệp Số hóa",
      "summary": "Video Duarte Business English + Cấu trúc chuẩn 6 phần của báo cáo khảo sát doanh nghiệp và quy trình thu thập thông tin thực tiễn.",
      "contentText": "> **Câu hỏi trọng tâm:** *Một bản báo cáo tìm hiểu hoạt động số hóa tại doanh nghiệp cần có cấu trúc chuẩn gồm những phần nào để người đọc nắm bắt nhanh vấn đề, minh chứng và giải pháp?*\n\n## 1. Cấu trúc Nội dung Chuẩn của Báo cáo Doanh nghiệp Số hóa (Mục 5.1 & 5.2)\n\nKhác với bài văn cảm nghĩ, **Báo cáo kinh doanh (*Business Report*)** là tài liệu phân tích khách quan dựa trên bằng chứng (*evidence-based*) nhằm giúp người đọc (giảng viên hoặc ban giám đốc) hiểu rõ hiện trạng và ra quyết định. Cấu trúc chuẩn gồm **6 phần mạch lạc**:\n\n| Phần báo cáo | Tỷ trọng gợi ý | Nội dung bắt buộc phải có |\n| :--- | :---: | :--- |\n| **1. Trang bìa, Mục lục & Tóm tắt điều hành (*Executive Summary*)** | ~10% | Tóm gọn trong 150–200 từ: tên doanh nghiệp, mục tiêu khảo sát, 3 phát hiện nổi bật nhất và kiến nghị chính |\n| **2. Giới thiệu Doanh nghiệp & Bối cảnh ngành** | ~15% | Lĩnh vực kinh doanh, quy mô, mô hình doanh thu và áp lực cạnh tranh buộc phải số hóa |\n| **3. Hiện trạng Ứng dụng Công nghệ số trong Quản lý** | ~30% | Liệt kê & phân tích hệ sinh thái số đang dùng: Front-Office (Web/App/TMĐT/CRM) và Back-Office (ERP/Kế toán/Kho/BI) |\n| **4. Đánh giá Hiệu quả & Điểm nghẽn (SWOT số hóa)** | ~20% | Chỉ rõ thành quả (có số liệu/minh chứng) và 2–3 hạn chế cốt lõi còn tồn tại |\n| **5. Đề xuất Giải pháp Cải tiến & Lộ trình** | ~15% | Kiến nghị khả thi theo lộ trình ngắn hạn (3–6 tháng) và trung hạn (1 năm), gắn với chi phí và nhân sự |\n| **6. Kết luận, Tài liệu tham khảo (APA 7) & Phụ lục** | ~10% | Danh mục tài liệu trích dẫn chuẩn APA 7, bảng câu hỏi khảo sát/ảnh chụp minh chứng và mục Khai báo AI |\n\n## 2. Phương pháp Thu thập Thông tin Doanh nghiệp Hợp pháp & Tin cậy\n\nSinh viên năm nhất vẫn có thể thu thập dữ liệu chất lượng cao về hoạt động số hóa doanh nghiệp qua **hai nguồn kết hợp**:\n- **Dữ liệu thứ cấp (*Secondary Data*):** Báo cáo thường niên công khai của doanh nghiệp niêm yết (Vinamilk, FPT, MWG, PNJ...), thông cáo báo chí, website chính thức, ứng dụng di động của hãng (tự trải nghiệm quy trình đặt hàng & CSKH), và báo cáo ngành từ GSO/VECOM/Bộ Công Thương.\n- **Dữ liệu sơ cấp (*Primary Data*):** Phỏng vấn nhanh 15 phút (trực tiếp hoặc qua Zoom/Form) với quản lý cửa hàng, nhân viên vận hành hoặc khảo sát trải nghiệm 30–50 khách hàng thực tế đang dùng ứng dụng của doanh nghiệp đó. Khi thiết kế bảng hỏi khảo sát ngắn (8–12 câu), hãy dùng câu hỏi đóng theo thang đo Likert 5 mức (*Hoàn toàn không đồng ý → Hoàn toàn đồng ý*) cho phần đánh giá mức độ hài lòng, kết hợp 1–2 câu hỏi mở cuối bảng để thu nhận góc nhìn thực tế về những điểm nghẽn mà dữ liệu thứ cấp không thể hiện. Trước khi phỏng vấn doanh nghiệp, sinh viên nên gửi trước danh sách câu hỏi và cam kết bảo mật thông tin nội bộ nếu doanh nghiệp yêu cầu.\n\n> [!EXAMPLE] Ví dụ thực tế 1 — Viết đoạn Tóm tắt Điều hành (*Executive Summary*) chuẩn mực\n> **Đề tài:** Khảo sát hoạt động số hóa quản lý chuỗi bán lẻ tại Công ty Cổ phần Vàng bạc Đá quý Phú Nhuận (PNJ).\n> *\"Báo cáo này phân tích hiện trạng ứng dụng công nghệ số trong quản trị vận hành và trải nghiệm khách hàng tại PNJ giai đoạn 2022–2024. Kết quả khảo sát từ báo cáo thường niên và trải nghiệm mua sắm đa kênh cho thấy PNJ đã vận hành đồng bộ hệ thống ERP đám mây kết nối hơn 400 cửa hàng, ứng dụng AI phân tích hành vi mua và nâng tỷ trọng tương tác trực tuyến tăng trưởng hai chữ số. Tuy nhiên, chi phí đầu tư công nghệ và bài toán đồng bộ tồn kho tức thời vào mùa cao điểm (ngày Vía Thần Tài) vẫn tạo áp lực lớn. Báo cáo đề xuất 2 giải pháp tối ưu dự báo nhu cầu theo từng cụm cửa hàng và tăng cường tự động hóa chăm sóc khách hàng sau mua.\"*\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Hướng dẫn cấu trúc & văn phong báo cáo kinh doanh: [Business Communication for Success (UMN)](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i05_art2",
      "moduleId": "dge_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Kỹ thuật Trình bày Báo cáo, Trực quan hóa Dữ liệu & Trích dẫn APA 7",
      "summary": "Nguyên tắc trình bày văn bản chuyên nghiệp, chọn đúng loại biểu đồ (cột/đường/tròn), nguyên tắc Kim tự tháp Minto và trích dẫn chuẩn APA 7.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để trình bày một bản báo cáo gọn đẹp, chọn đúng loại biểu đồ minh họa số liệu và trích dẫn tài liệu chuẩn APA 7 không mắc lỗi đạo văn?*\n\n## 1. Cách thức Trình bày Báo cáo Chuyên nghiệp (Mục 5.3)\n\nMột bản báo cáo có nội dung hay nhưng trình bày cẩu thả (chữ dày đặc không phân đoạn, lệch phông chữ, không đánh số hình/bảng) sẽ mất điểm nặng về hình thức. Hãy tuân thủ **5 quy tắc trình bày chuẩn học thuật – doanh nghiệp**:\n1. **Nguyên tắc Kim tự tháp (*Minto Pyramid Principle*):** Đưa **kết luận/thông điệp chính lên đầu đoạn**, sau đó mới trình bày các luận cứ và số liệu chứng minh bên dưới — giúp người đọc nắm ý cốt lõi ngay cả khi đọc lướt.\n2. **Định dạng nhất quán:** Thống nhất 1 phông chữ dễ đọc (Times New Roman 13pt hoặc Arial/Calibri 11pt), giãn dòng 1.3–1.5, căn đều 2 biên (*Justify*), đánh số trang và dùng hệ thống đề mục phân cấp rõ ràng (1., 1.1., 1.1.1.).\n3. **Chọn đúng loại biểu đồ trực quan hóa dữ liệu:**\n   - **Biểu đồ Cột (*Bar/Column Chart*):** So sánh độ lớn giữa các nhóm/doanh nghiệp/chi nhánh.\n   - **Biểu đồ Đường (*Line Chart*):** Thể hiện xu hướng biến động theo thời gian (tháng, quý, năm).\n   - **Biểu đồ Tròn (*Pie/Donut Chart*):** Thể hiện tỷ trọng phần trăm cấu thành tổng 100% (chỉ nên dùng khi có tối đa 5–6 thành phần).\n4. **Đánh số & ghi nguồn đầy đủ cho mọi Bảng/Biểu đồ:** Tên bảng đặt **phía trên** (*Bảng 1. Doanh thu kênh số 2022–2024*), tên hình/biểu đồ đặt **phía dưới** kèm dòng *Nguồn: ...*.\n5. **Trích dẫn chuẩn APA 7 (Chống đạo văn):**\n   - **Trong bài (*In-text citation*):** *(Bộ Thông tin và Truyền thông, 2024)* hoặc *Theo Liu (2022)...*.\n   - **Cuối bài (*References*):** Sắp xếp theo thứ tự bảng chữ cái A–Z: `Tác giả. (Năm). Tên tài liệu in nghiêng. Nhà xuất bản/Cơ quan. URL`.\n\n> [!EXAMPLE] Ví dụ thực tế 2 — Chuyển đoạn văn rườm rà sang Cấu trúc Kim tự tháp kèm Trích dẫn APA 7\n> - **Cách viết dàn trải (Nên tránh):** *\"Hôm nay nhóm em tìm hiểu công ty X thấy họ bán trên Shopee, Lazada, có làm web, nhân viên cũng dùng Zalo trả lời khách, doanh thu năm ngoái tăng nhiều lắm.\"*\n> - **Cách viết chuẩn Báo cáo (Kim tự tháp + Số liệu + APA 7):** *\"Chiến lược đa kênh giúp Công ty X mở rộng doanh thu trực tuyến thêm **32%** trong năm 2024. Cụ thể, dữ liệu công bố cho thấy kênh sàn TMĐT đóng góp **58%** tổng đơn hàng online, website chiếm **27%** và kênh Zalo OA đóng góp **15%** nhờ tỷ lệ khách quay lại cao (Báo cáo Thường niên Công ty X, 2024).\"*\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Các trường đại học lớn tại Việt Nam (trong đó có Trường Đại học Nguyễn Tất Thành) đã áp dụng phần mềm **kiểm tra trùng lặp văn bản (Turnitin / DoIT)** cho tiểu luận và khóa luận tốt nghiệp, thường yêu cầu tỷ lệ trùng lặp dưới ngưỡng quy định (phổ biến ≤ 20–25%). Việc tập thói quen **diễn đạt lại bằng ngôn từ của mình (*paraphrasing*)** và **trích dẫn chuẩn APA 7** ngay từ môn Nhập môn năm nhất giúp sinh viên tránh mọi rủi ro vi phạm quy chế kiểm soát đạo văn.\n> Nguồn: Quy định về kiểm soát đạo văn trong học thuật (Đề cương học phần 079749, Mục 6, 2025).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Ba lỗi trình bày báo cáo khiến sinh viên mất điểm đáng tiếc: (1) Dùng **biểu đồ tròn** cho 12–15 hạng mục khiến các lát cắt quá nhỏ không đọc được (lẽ ra phải dùng **biểu đồ cột ngang**); (2) Chèn bảng số liệu hoặc ảnh chụp mà **không có lời bình luận/phân tích ý nghĩa** bên dưới; (3) Sao chép nguyên văn đoạn văn từ mạng hoặc từ AI mà không kiểm chứng nguồn gốc tồn tại thật.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Kỹ năng viết & trực quan hóa dữ liệu báo cáo: [OpenStax — Workplace Software and Skills](https://openstax.org/details/books/workplace-software-skills).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i05_fc",
      "moduleId": "dge_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Viết Báo cáo Doanh nghiệp Số (6 thẻ)",
      "summary": "Ôn nhanh Executive Summary, Nguyên tắc Kim tự tháp Minto, chọn biểu đồ và APA 7.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dge_fc5_1",
            "front": "Executive Summary (Tóm tắt điều hành) viết khi nào và đặt ở đâu?",
            "back": "Đặt ngay ĐẦU báo cáo để lãnh đạo đọc trước, nhưng thường được viết SAU CÙNG khi đã hoàn tất toàn bộ phân tích và kiến nghị."
          },
          {
            "id": "dge_fc5_2",
            "front": "Nguyên tắc Kim tự tháp Minto (Pyramid Principle)",
            "back": "Đưa kết luận/thông điệp chính lên đầu tiên, sau đó mới triển khai các luận cứ hỗ trợ và số liệu chi tiết bên dưới."
          },
          {
            "id": "dge_fc5_3",
            "front": "Khi nào dùng Biểu đồ Đường (Line Chart) vs. Biểu đồ Cột (Bar Chart)?",
            "back": "Biểu đồ Đường: theo dõi xu hướng biến động theo thời gian; Biểu đồ Cột: so sánh độ lớn giữa các nhóm/danh mục khác nhau."
          },
          {
            "id": "dge_fc5_4",
            "front": "Dữ liệu sơ cấp (Primary) vs. Thứ cấp (Secondary)",
            "back": "Sơ cấp: tự thu thập mới qua phỏng vấn/khảo sát/trải nghiệm; Thứ cấp: khai thác từ nguồn đã công bố (Báo cáo thường niên, GSO, VECOM)."
          },
          {
            "id": "dge_fc5_5",
            "front": "Quy tắc đặt tiêu đề Bảng và Hình trong báo cáo học thuật",
            "back": "Tên Bảng đặt PHÍA TRÊN bảng; Tên Hình/Biểu đồ đặt PHÍA DƯỚI hình, cả hai đều đánh số thứ tự và ghi rõ Nguồn."
          },
          {
            "id": "dge_fc5_6",
            "front": "Paraphrasing (Diễn giải lại) theo chuẩn APA 7 là gì?",
            "back": "Viết lại ý tưởng của tác giả khác bằng ngôn từ và cấu trúc câu của mình, đồng thời vẫn bắt buộc ghi trích dẫn (Tác giả, Năm)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i05_quiz",
      "moduleId": "dge_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Viết Báo cáo Doanh nghiệp Số (6 câu • 10 phút)",
      "summary": "Kiểm tra cấu trúc báo cáo, dữ liệu sơ/thứ cấp, trực quan hóa biểu đồ và trích dẫn APA 7.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "dge_q5_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Loại biểu đồ nào phù hợp NHẤT để thể hiện xu hướng tăng trưởng doanh thu thương mại điện tử của doanh nghiệp qua 12 tháng liên tiếp?",
            "options": [
              {
                "id": "a",
                "text": "Biểu đồ Đường (Line Chart)"
              },
              {
                "id": "b",
                "text": "Biểu đồ Tròn (Pie Chart)"
              },
              {
                "id": "c",
                "text": "Sơ đồ tổ chức nhân sự"
              },
              {
                "id": "d",
                "text": "Đoạn văn thuần không có số"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Biểu đồ đường (Line Chart) trực quan hóa tốt nhất sự thay đổi và xu hướng theo chuỗi thời gian liên tục."
          },
          {
            "id": "dge_q5_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Báo cáo thường niên công khai năm 2024 của một doanh nghiệp niêm yết và số liệu từ Tổng cục Thống kê thuộc nhóm dữ liệu nào?",
            "options": [
              {
                "id": "a",
                "text": "Dữ liệu thứ cấp (Secondary Data)"
              },
              {
                "id": "b",
                "text": "Dữ liệu sơ cấp do sinh viên tự đo đạc lần đầu"
              },
              {
                "id": "c",
                "text": "Dữ liệu mật bị cấm tham khảo"
              },
              {
                "id": "d",
                "text": "Dữ liệu hư cấu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tài liệu và số liệu đã được tổ chức khác thu thập và công bố sẵn là dữ liệu thứ cấp (Secondary Data)."
          },
          {
            "id": "dge_q5_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Theo Nguyên tắc Kim tự tháp Minto trong viết báo cáo kinh doanh, mỗi mục phân tích nên được sắp xếp theo trình tự nào?",
            "options": [
              {
                "id": "a",
                "text": "Nêu thông điệp/kết luận chính trước, sau đó trình bày các luận cứ và số liệu chi tiết chứng minh"
              },
              {
                "id": "b",
                "text": "Giấu kết luận đến dòng cuối cùng để tạo sự bất ngờ như truyện trinh thám"
              },
              {
                "id": "c",
                "text": "Chỉ liệt kê bảng số liệu mà không cần viết kết luận"
              },
              {
                "id": "d",
                "text": "Viết thành một đoạn văn duy nhất dài 3 trang không xuống dòng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nguyên tắc Kim tự tháp giúp lãnh đạo bận rộn nắm ngay kết luận cốt lõi ở đầu mục trước khi đi sâu vào bằng chứng."
          },
          {
            "id": "dge_q5_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Khi bạn đọc một báo cáo của tác giả Zhiyi Liu (2022) rồi diễn đạt lại ý chính bằng văn phong tiếng Việt của mình trong bài tiểu luận, bạn có cần ghi trích dẫn nguồn không?",
            "options": [
              {
                "id": "a",
                "text": "Có, bắt buộc ghi trích dẫn trong bài (Liu, 2022) và đưa vào Danh mục tài liệu tham khảo theo chuẩn APA 7"
              },
              {
                "id": "b",
                "text": "Không cần, vì đã dịch sang tiếng Việt rồi"
              },
              {
                "id": "c",
                "text": "Không cần, chỉ khi nào chép nguyên văn 100% mới trích dẫn"
              },
              {
                "id": "d",
                "text": "Chỉ cần ghi \"Nguồn: Internet\" là đủ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mọi ý tưởng, mô hình hoặc số liệu lấy từ tác giả khác dù đã diễn giải lại (paraphrase) vẫn bắt buộc trích dẫn đúng nguồn để tránh đạo văn."
          },
          {
            "id": "dge_q5_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Một sinh viên muốn so sánh doanh thu kênh online của 12 chi nhánh siêu thị khác nhau trong quý IV. Biểu đồ nào giúp người đọc so sánh nhanh và chính xác nhất?",
            "options": [
              {
                "id": "a",
                "text": "Biểu đồ Cột ngang (Horizontal Bar Chart) sắp xếp theo thứ tự từ cao xuống thấp"
              },
              {
                "id": "b",
                "text": "Biểu đồ Tròn chia thành 12 lát cắt có màu gần giống nhau"
              },
              {
                "id": "c",
                "text": "Biểu đồ hình vẽ trang trí 3D không có trục số"
              },
              {
                "id": "d",
                "text": "Không dùng biểu đồ và không dùng bảng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi so sánh nhiều hạng mục (12 chi nhánh), biểu đồ cột ngang sắp xếp theo thứ tự rõ ràng hơn hẳn biểu đồ tròn vốn dễ rối mắt khi vượt quá 5–6 lát cắt."
          },
          {
            "id": "dge_q5_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Khi viết phần \"Tóm tắt điều hành (Executive Summary)\" cho báo cáo khảo sát doanh nghiệp số dài 18 trang, chiến lược biên tập hiệu quả nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Viết sau khi hoàn thành toàn bộ báo cáo, cô đọng dưới 200 từ gồm mục tiêu, phát hiện chính và kiến nghị, rồi đặt ở đầu báo cáo"
              },
              {
                "id": "b",
                "text": "Viết dài 6 trang sao chép lại toàn bộ phần giới thiệu lịch sử công ty"
              },
              {
                "id": "c",
                "text": "Bỏ hẳn phần kiến nghị để người đọc tự tìm ở trang cuối"
              },
              {
                "id": "d",
                "text": "Đặt ở trang phụ lục cuối cùng sau danh mục tài liệu tham khảo"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Executive Summary được đặt ở đầu để tóm lược toàn diện mục tiêu – phát hiện – kiến nghị, do đó cần viết sau cùng để khớp chính xác 100% với nội dung báo cáo."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i05_assign",
      "moduleId": "dge_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Thuyết trình Nhóm Giữa kỳ (RUB018b — 20%): Báo cáo Doanh nghiệp Áp dụng Số hóa",
      "summary": "Thuyết trình nhóm (8–10 phút) kết quả khảo sát hoạt động số hóa trong quản lý tại một doanh nghiệp thực tế (Rubric RUB018b 7 tiêu chí theo Phụ lục 2).",
      "contentText": "> **Mức dùng AI: AI-1** — Nhóm được phép sử dụng AI để gợi ý cấu trúc slide và kiểm tra lỗi diễn đạt; toàn bộ số liệu khảo sát doanh nghiệp, ảnh minh chứng và phần trình bày – hỏi đáp Q&A phải do các thành viên tự thực hiện và ghi rõ mục **Khai báo sử dụng AI** ở slide cuối. Trích dẫn nguồn theo chuẩn **APA 7**.\n\n## Yêu cầu Thuyết trình Nhóm (Trọng số 20% — CLO3, CLO4, CLO5)\n\nNhóm (4–5 sinh viên) chọn một doanh nghiệp thực tế tại Việt Nam và thiết kế bài thuyết trình **8–10 phút (+ 3 phút Q&A)** về đề tài **\"Hoạt động Áp dụng Số hóa trong Quản lý tại Doanh nghiệp X\"**, gồm 4 phần:\n1. **Tổng quan Doanh nghiệp & Bối cảnh số hóa:** Mô hình kinh doanh và lý do cần chuyển đổi số.\n2. **Hệ sinh thái Công cụ Số đang vận hành:** Phân tích cụ thể các công cụ Front-Office (Web/App/TMĐT/CRM) và Back-Office (ERP/Kế toán/BI/Cloud).\n3. **Đánh giá Hiệu quả & Điểm nghẽn:** Nêu ít nhất 2 số liệu/minh chứng thực tế và 2 thách thức doanh nghiệp đang gặp.\n4. **Đề xuất Giải pháp Cải tiến:** Kiến nghị 2 giải pháp khả thi kèm lộ trình thực hiện.\n\n*Nộp link Slide trình chiếu (Canva / Google Slides / PowerPoint) kèm bảng phân công công việc nhóm (chế độ công khai xem).*",
      "config": {
        "maxPoints": 10,
        "submissionHint": "Dán link Slide Canva / Google Slides và biên bản phân công nhóm (chế độ công khai xem)...",
        "rubric": [
          {
            "criterion": "1. Nội dung chính xác, khoa học (RUB018b)",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Thông tin khảo sát doanh nghiệp chính xác, phân tích đúng hệ sinh thái số, có số liệu và trích dẫn APA 7."
          },
          {
            "criterion": "2. Cấu trúc bài và tính trực quan của Slide (RUB018b)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Cấu trúc mạch lạc, slide gọn chữ, trực quan với biểu đồ/hình ảnh sắc nét."
          },
          {
            "criterion": "3. Kỹ năng trình bày & Lập luận thuyết phục (RUB018b — CLO3)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Dẫn dắt vấn đề lôi cuốn, phát âm rõ, lập luận chặt chẽ, không đọc nguyên văn từ slide."
          },
          {
            "criterion": "4. Tương tác bằng mắt và cử chỉ (RUB018b — CLO3)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Tự tin, duy trì giao tiếp mắt và ngôn ngữ cơ thể tự nhiên với người nghe."
          },
          {
            "criterion": "5. Quản lý thời gian linh hoạt (RUB018b)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Làm chủ thời gian (8–10 phút) và điều chỉnh linh hoạt theo tình huống lớp học."
          },
          {
            "criterion": "6. Trả lời câu hỏi phản biện Q&A (RUB018b — CLO3)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Trả lời đầy đủ, rõ ràng, thỏa đáng các câu hỏi từ giảng viên và các nhóm khác."
          },
          {
            "criterion": "7. Sự phối hợp trong nhóm (RUB018b — CLO4, CLO5)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Nhóm phối hợp nhịp nhàng, chia sẻ trách nhiệm đồng đều khi báo cáo và trả lời Q&A."
          }
        ]
      },
      "estimatedMinutes": 60,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=VE6CC1ufgUQ",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i06_art1",
      "moduleId": "dge_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Kỹ năng Trình bày Báo cáo, Phản biện & Giải quyết Vấn đề Hiệu quả",
      "summary": "Video ACCA Pakistan + Nghệ thuật kể chuyện bằng dữ liệu (Data Storytelling), quy tắc thiết kế slide 6×6 và khung nhận xét – phản biện xây dựng.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để biến một bản báo cáo nhiều số liệu thành bài thuyết trình lôi cuốn, đồng thời biết cách nhận xét, phản biện và lựa chọn giải pháp hiệu quả trong thảo luận nhóm?*\n\n## 1. Nghệ thuật Trình bày Báo cáo & Kể chuyện bằng Dữ liệu (Mục 6.1, 7.1, 8.1, 9.1)\n\nMột bài thuyết trình kinh doanh chuyên nghiệp không phải là buổi \"đọc lại từng chữ trong bản Word\". Để chinh phục khán giả trong 8–10 phút, hãy áp dụng ba trụ cột giao tiếp đa phương tiện (CLO3):\n1. **Cấu trúc Kể chuyện (*Storytelling Arc*):** Mở đầu bằng một **câu hỏi hoặc con số gây chú ý** (*Hook — 30 giây*) → Nêu rõ **bài toán/nỗi đau của doanh nghiệp** (*Problem*) → Trình bày **phát hiện từ dữ liệu & công cụ số** (*Evidence*) → Đề xuất **giải pháp khả thi & lời kêu gọi hành động** (*Solution & Call-to-Action*).\n2. **Thiết kế Slide tối giản (*Quy tắc 1 thông điệp / 1 slide*):** Giữ tối đa 5–6 gạch đầu dòng ngắn gọn trên mỗi slide, cỡ chữ tối thiểu 20–24pt để người ngồi cuối phòng đọc rõ; ưu tiên sơ đồ quy trình, biểu đồ tô màu nhấn vào số liệu quan trọng nhất.\n3. **Làm chủ Giọng nói, Ngôn ngữ cơ thể & Thời gian:** Tốc độ nói vừa phải, dừng nghỉ 2 giây sau mỗi ý lớn để khán giả kịp tiếp thu, giao tiếp mắt đều khắp phòng và luyện tập bấm giờ (*rehearsal*) ít nhất 2 lần cùng cả nhóm trước buổi báo cáo chính thức.\n\n## 2. Kỹ năng Nhận xét, Phản biện Xây dựng & Lựa chọn Giải pháp (Mục 6.2, 7.2, 8.2, 9.2)\n\nTrong các buổi báo cáo trên lớp (Tuần 6–9), mỗi nhóm vừa là người trình bày vừa là người phản biện cho nhóm bạn. Để nhận xét mang tính học thuật và giúp tập thể chọn ra giải pháp tốt nhất:\n- **Kỹ thuật Phản hồi Bánh kẹp (*SBI / Constructive Feedback*):** Ghi nhận **điểm mạnh cụ thể** trước → Chỉ ra **1–2 điểm cần cải thiện dựa trên tiêu chí/dữ liệu** (nhận xét vào *bài làm*, không công kích cá nhân) → Đề xuất **gợi ý khắc phục cụ thể**.\n- **Ma trận Lựa chọn Giải pháp (*Impact vs. Effort Matrix*):** Khi đứng trước nhiều ý tưởng số hóa, nhóm chấm điểm từng giải pháp theo 2 trục: **Mức độ tác động (*Impact*)** và **Chi phí/Công sức triển khai (*Effort*)** → ưu tiên làm ngay nhóm **Tác động cao – Công sức thấp (*Quick Wins*)**, lên kế hoạch dài hạn cho nhóm *Dự án lớn*, và loại bỏ nhóm *Tác động thấp – Công sức cao*.\n\n> [!EXAMPLE] Ví dụ thực tế 1 — So sánh 2 cách phản biện trong buổi Trình bày Báo cáo\n> - **Phản biện cảm tính (Nên tránh):** *\"Nhóm bạn làm slide xấu quá, giải pháp AI này tốn tiền lắm chắc chắn không làm được đâu.\"*\n> - **Phản biện xây dựng (Chuẩn học thuật):** *\"Nhóm mình đánh giá cao phần phân tích quy trình tồn kho rất rõ của các bạn. Tuy nhiên, với doanh nghiệp quy mô 20 nhân sự, đề xuất tự phát triển hệ thống AI riêng có mức Effort quá cao. Theo ma trận Impact–Effort, các bạn có cân nhắc dùng tính năng dự báo có sẵn trên phần mềm SaaS như KiotViet/Odoo để làm bước Quick Win trong 3 tháng đầu không?\"*\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Nghệ thuật thuyết trình & phản biện trong tổ chức: [Business Communication for Success (UMN)](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=NJlBdiTUL-8",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i06_art2",
      "moduleId": "dge_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Đạo đức Nghề nghiệp & Trách nhiệm Xã hội trong Kinh tế số (CLO5)",
      "summary": "Video Think with Matteo Cassese + 5 nguyên tắc đạo đức nghề nghiệp trong kinh tế số, bảo vệ quyền riêng tư dữ liệu, đạo đức AI và trách nhiệm xã hội.",
      "contentText": "> **Câu hỏi trọng tâm:** *Người làm kinh tế số đối mặt với những cám dỗ đạo đức nào trong kỷ nguyên dữ liệu lớn và AI, và làm sao thực hành trách nhiệm xã hội một cách thực chất?*\n\n## 1. Năm Nguyên tắc Đạo đức Nghề nghiệp trong Kinh tế số (CLO5)\n\nCông nghệ số mang lại sức mạnh tiếp cận hàng triệu người chỉ bằng vài cú nhấp chuột, đồng nghĩa với việc **một hành vi thiếu đạo đức cũng gây hậu quả trên quy mô rất lớn**. Theo chuẩn mực của [OpenStax Business Ethics](https://openstax.org/details/books/business-ethics), người làm nghề kinh tế số phải giữ vững năm nguyên tắc:\n\n| Nguyên tắc đạo đức số | Hành vi CHUẨN MỰC cần thực hiện | Hành vi VI PHẠM cần tuyệt đối tránh |\n| :--- | :--- | :--- |\n| **1. Tôn trọng Quyền riêng tư Dữ liệu** | Thu thập dữ liệu có sự đồng ý minh bạch (*informed consent*), bảo mật nghiêm ngặt | Mua bán trái phép danh sách số điện thoại, lộ lọt thông tin khách hàng |\n| **2. Trung thực trong Truyền thông & TMĐT** | Mô tả đúng chất lượng sản phẩm, giá niêm yết minh bạch, đánh giá thật | Tạo đơn ảo (*seeding* giả), nâng giá ảo rồi giảm giá giả, thiết kế *Dark Patterns* bẫy người mua |\n| **3. Tôn trọng Sở hữu Trí tuệ & Liêm chính** | Dùng phần mềm có bản quyền/mã nguồn mở hợp lệ, trích dẫn đúng nguồn | Sao chép nội dung, dùng ảnh/nhạc không bản quyền, đạo văn hoặc bịa nguồn từ AI |\n| **4. Công bằng & Minh bạch với AI** | Kiểm chứng đầu ra của AI, rà soát thiên kiến thuật toán (*algorithmic bias*) | Tin mù quáng số liệu AI bịa đặt, dùng AI tạo tin giả (*deepfake*) bôi nhọ đối thủ |\n| **5. Trách nhiệm Xã hội & Bền vững** | Thu hẹp khoảng cách số, giảm rác thải bao bì TMĐT, hỗ trợ cộng đồng địa phương | Bóc lột lao động nền tảng, \"tẩy xanh\" (*greenwashing*) không có căn cứ |\n\n## 2. Trách nhiệm Xã hội Doanh nghiệp Số (*Digital CSR*) & Phát triển Bền vững\n\nTrong kỷ nguyên **Chuyển đổi kép (*Số & Xanh*)**, doanh nghiệp số có trách nhiệm xã hội không chỉ đo thành công bằng lợi nhuận quý, mà còn bằng ba thước đo bền vững (**ESG** — *Environmental, Social, Governance*): tối ưu hóa đóng gói tái chế trong giao hàng TMĐT, hỗ trợ tiểu thương và nông dân vùng sâu tiếp cận sàn số để tiêu thụ nông sản, và xây dựng môi trường làm việc số an toàn, tôn trọng người lao động. Với sinh viên Kinh tế số, thực hành đạo đức nghề nghiệp bắt đầu ngay trên giảng đường qua việc minh bạch đóng góp trong nhóm, tôn trọng bản quyền tài liệu học thuật và bảo vệ quyền riêng tư khi thu thập phiếu khảo sát.\n\n> [!EXAMPLE] Ví dụ thực tế 2 — Xử lý Tình huống Tiến thoái lưỡng nan về Đạo đức Dữ liệu\n> **Tình huống:** Khi đi thực tập tại một công ty TMĐT, một đồng nghiệp đề nghị mua danh sách 50.000 số điện thoại và email khách hàng rò rỉ từ đối thủ để chạy chiến dịch nhắn tin quảng cáo tăng doanh số tháng này.\n> **Phân tích & Quyết định chuẩn đạo đức (CLO5):**\n> - **Rủi ro pháp lý & uy tín:** Hành vi mua bán dữ liệu cá nhân trái phép vi phạm trực tiếp Nghị định 13/2023/NĐ-CP và khiến khách hàng báo cáo spam, làm tổn hại nghiêm trọng thương hiệu.\n> - **Giải pháp thay thế bền vững:** Từ chối phương án mua dữ liệu lậu; đề xuất xây dựng chiến dịch thu thập khách hàng tự nguyện (*opt-in lead generation*) qua nội dung hữu ích, mã ưu đãi đăng ký thành viên và chương trình giới thiệu bạn bè (*referral*).\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Hành lang pháp lý cho đạo đức và trách nhiệm xã hội trong kinh tế số tại Việt Nam ngày càng chặt chẽ. Bên cạnh **Nghị định 13/2023/NĐ-CP** về Bảo vệ dữ liệu cá nhân (2023), **Luật Bảo vệ quyền lợi người tiêu dùng (Luật số 19/2023/QH15)** có hiệu lực từ ngày **01/7/2024** đã bổ sung các quy định nghiêm ngặt về trách nhiệm của nền tảng số, người có ảnh hưởng (KOL/KOC) khi quảng bá sản phẩm và minh bạch hóa giao dịch thương mại điện tử.\n> Nguồn: Quốc hội nước CHXHCN Việt Nam (2023), Luật Bảo vệ quyền lợi người tiêu dùng số 19/2023/QH15 (hiệu lực từ 01/7/2024).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Sinh viên thường nhầm rằng **chỉ những gì bị pháp luật cấm mới là phi đạo đức**. Thực tế, **Đạo đức nghề nghiệp rộng hơn Pháp luật**: có những chiêu trò \"vùng xám\" (như thiết kế nút hủy gia hạn ẩn khó tìm — *Dark Patterns*, hoặc phóng đại đánh giá sản phẩm) có thể chưa bị phạt ngay nhưng nhanh chóng phá hủy niềm tin khách hàng và sự nghiệp lâu dài của chính người làm nghề.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Giáo trình mở về Đạo đức Kinh doanh & ESG: [OpenStax — Business Ethics](https://openstax.org/details/books/business-ethics).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i06_fc",
      "moduleId": "dge_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Thuyết trình, Phản biện & Đạo đức Số (6 thẻ)",
      "summary": "Ôn nhanh Storytelling, Impact–Effort Matrix, Dark Patterns, ESG và Luật BVQLNTD 2023.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dge_fc6_1",
            "front": "Cấu trúc Kể chuyện (Storytelling) trong thuyết trình kinh doanh",
            "back": "Hook (Mở đầu thu hút) → Problem (Bài toán doanh nghiệp) → Evidence (Dữ liệu & công cụ số) → Solution & Call-to-Action (Giải pháp khả thi)."
          },
          {
            "id": "dge_fc6_2",
            "front": "Ma trận Impact – Effort dùng để làm gì?",
            "back": "Đánh giá và xếp thứ tự ưu tiên giải pháp theo 2 trục Tác động (Impact) và Công sức/Chi phí (Effort), ưu tiên làm ngay nhóm Quick Wins (Tác động cao – Công sức thấp)."
          },
          {
            "id": "dge_fc6_3",
            "front": "Dark Patterns (Giao diện thao túng) trong kinh tế số là gì?",
            "back": "Thiết kế giao diện cố tình đánh lừa hoặc gây khó khăn cho người dùng (ẩn nút hủy gói, tự động tích thêm phí bảo hiểm) — vi phạm đạo đức nghề nghiệp."
          },
          {
            "id": "dge_fc6_4",
            "front": "Bộ 3 tiêu chí ESG trong phát triển bền vững",
            "back": "Environmental (Môi trường), Social (Trách nhiệm xã hội), Governance (Quản trị doanh nghiệp minh bạch)."
          },
          {
            "id": "dge_fc6_5",
            "front": "Informed Consent (Sự đồng ý minh bạch) trong bảo vệ dữ liệu",
            "back": "Doanh nghiệp chỉ thu thập và sử dụng dữ liệu cá nhân khi đã thông báo rõ mục đích và được khách hàng chủ động đồng ý."
          },
          {
            "id": "dge_fc6_6",
            "front": "Nguyên tắc Phản biện xây dựng (Constructive Feedback)",
            "back": "Ghi nhận điểm mạnh trước → góp ý dựa trên dữ liệu/tiêu chí (không công kích cá nhân) → đề xuất phương án cải thiện cụ thể."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i06_quiz",
      "moduleId": "dge_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Thuyết trình, Phản biện & Đạo đức Số (6 câu • 10 phút)",
      "summary": "Kiểm tra kỹ năng thuyết trình, chọn giải pháp bằng ma trận Impact–Effort và đạo đức kinh tế số.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "dge_q6_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Thuật ngữ \"Dark Patterns\" trong thiết kế ứng dụng và thương mại điện tử dùng để chỉ hành vi nào?",
            "options": [
              {
                "id": "a",
                "text": "Thiết kế giao diện cố tình gây hiểu nhầm hoặc gài bẫy người dùng (như ẩn nút hủy đăng ký, tự thêm phí ngoài ý muốn)"
              },
              {
                "id": "b",
                "text": "Chế độ giao diện nền tối (Dark Mode) giúp bảo vệ mắt ban đêm"
              },
              {
                "id": "c",
                "text": "Mã hóa dữ liệu bảo vệ khách hàng"
              },
              {
                "id": "d",
                "text": "Biểu đồ đường thể hiện doanh thu ban đêm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dark Patterns là kỹ thuật thiết kế thao túng tâm lý người dùng nhằm trục lợi ngắn hạn, đi ngược lại đạo đức kinh tế số."
          },
          {
            "id": "dge_q6_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Trong Ma trận Impact – Effort (Tác động – Công sức), nhóm giải pháp nào được gọi là \"Quick Wins\" và nên ưu tiên triển khai đầu tiên?",
            "options": [
              {
                "id": "a",
                "text": "Tác động cao – Công sức/Chi phí triển khai thấp"
              },
              {
                "id": "b",
                "text": "Tác động thấp – Công sức/Chi phí rất cao"
              },
              {
                "id": "c",
                "text": "Không có tác động gì"
              },
              {
                "id": "d",
                "text": "Tốn nhiều năm mới thấy kết quả nhỏ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quick Wins (Tác động cao – Công sức thấp) giúp doanh nghiệp tạo kết quả nhanh, củng cố niềm tin nội bộ trước khi làm các dự án lớn."
          },
          {
            "id": "dge_q6_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Nguyên tắc thiết kế slide thuyết trình chuyên nghiệp nào giúp khán giả tập trung lắng nghe thay vì mải đọc chữ trên màn hình?",
            "options": [
              {
                "id": "a",
                "text": "Mỗi slide truyền tải 1 thông điệp chính, dùng từ khóa ngắn gọn, cỡ chữ lớn và trực quan hóa bằng biểu đồ/sơ đồ"
              },
              {
                "id": "b",
                "text": "Dán nguyên văn toàn bộ 500 chữ từ file Word lên mỗi slide với cỡ chữ 10pt"
              },
              {
                "id": "c",
                "text": "Dùng 10 phông chữ và 15 hiệu ứng bay nhảy khác nhau trên cùng 1 trang"
              },
              {
                "id": "d",
                "text": "Đứng quay lưng về phía khán giả để đọc từng chữ trên máy chiếu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Slide là công cụ hỗ trợ trực quan chứ không phải tài liệu đọc thay người nói; bố cục tối giản giúp thông điệp ghi sâu hơn."
          },
          {
            "id": "dge_q6_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Trong bộ 3 tiêu chí phát triển bền vững ESG của doanh nghiệp số, chữ \"G\" (Governance) đề cập đến khía cạnh nào?",
            "options": [
              {
                "id": "a",
                "text": "Quản trị doanh nghiệp minh bạch, liêm chính, kiểm soát rủi ro và bảo mật dữ liệu"
              },
              {
                "id": "b",
                "text": "Chỉ số tăng trưởng lượt xem video giải trí"
              },
              {
                "id": "c",
                "text": "Thiết kế đồ họa trò chơi điện tử"
              },
              {
                "id": "d",
                "text": "Giảm giá sản phẩm sâu nhất thị trường"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Governance (Quản trị) đo lường tính minh bạch, đạo đức kinh doanh, tuân thủ pháp luật và bảo vệ quyền lợi các bên liên quan."
          },
          {
            "id": "dge_q6_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Một ứng dụng mua sắm tự động chia sẻ lịch sử đơn hàng và số điện thoại của người dùng cho bên thứ ba cho vay tín dụng mà không xin phép. Hành vi này vi phạm nguyên tắc nào?",
            "options": [
              {
                "id": "a",
                "text": "Vi phạm nguyên tắc Tôn trọng quyền riêng tư dữ liệu (Informed Consent) và Nghị định 13/2023/NĐ-CP"
              },
              {
                "id": "b",
                "text": "Hoàn toàn hợp pháp vì doanh nghiệp có quyền bán mọi dữ liệu khách hàng"
              },
              {
                "id": "c",
                "text": "Là hoạt động trách nhiệm xã hội tích cực (CSR)"
              },
              {
                "id": "d",
                "text": "Là một phương pháp kể chuyện bằng dữ liệu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mọi hoạt động chia sẻ dữ liệu cá nhân cho bên thứ ba đều bắt buộc có sự đồng ý rõ ràng của chủ thể dữ liệu."
          },
          {
            "id": "dge_q6_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Khi một nhóm bạn thuyết trình phần giải pháp số hóa còn thiếu số liệu ước tính chi phí, cách đặt câu hỏi phản biện nào thể hiện tinh thần học thuật xây dựng nhất?",
            "options": [
              {
                "id": "a",
                "text": "Ghi nhận phần phân tích hiện trạng tốt của nhóm, rồi hỏi: \"Nhóm bạn dự kiến ngân sách và lộ trình hoàn vốn trong 6 tháng đầu cho phần mềm đề xuất như thế nào?\""
              },
              {
                "id": "b",
                "text": "Ngắt lời giữa chừng và chê nhóm bạn không biết gì về kinh doanh"
              },
              {
                "id": "c",
                "text": "Im lặng hoàn toàn rồi chấm 0 điểm không giải thích lý do"
              },
              {
                "id": "d",
                "text": "Hỏi các câu chuyện đời tư không liên quan đến đề tài"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phản biện xây dựng luôn tôn trọng người trình bày, ghi nhận điểm mạnh và đặt câu hỏi trọng tâm vào tính khả thi của giải pháp."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i06_assign",
      "moduleId": "dge_m06",
      "itemType": "ASSIGNMENT",
      "title": "Tiểu luận Cá nhân Cuối kỳ (RUB019a — 50%): Phân tích Doanh nghiệp Số & Định hướng Nghề nghiệp",
      "summary": "Nộp bài tiểu luận cá nhân tổng hợp về hệ sinh thái kinh tế số của một doanh nghiệp thực tế kết hợp Kế hoạch Phát triển Cá nhân (IDP) và Đạo đức số (Rubric RUB019a 4 tiêu chí).",
      "contentText": "> **Mức dùng AI: AI-1** — Sinh viên được sử dụng AI để gợi ý dàn ý, kiểm tra lỗi chính tả và trau chuốt văn phong; toàn bộ nội dung phân tích doanh nghiệp, số liệu kiểm chứng, bản kế hoạch nghề nghiệp cá nhân (IDP) và lập luận đạo đức phải do chính sinh viên viết và ghi mục **Khai báo sử dụng AI** cuối bài. Mọi nguồn trích dẫn tuân thủ chuẩn **APA 7**.\n\n## Yêu cầu Tiểu luận Cá nhân Cuối kỳ (Trọng số 50% — CLO1, CLO2, CLO3, CLO4, CLO5)\n\nSinh viên hoàn thiện bài tiểu luận cá nhân (10–12 trang A4) gồm 4 nội dung trọng tâm:\n1. **Phân tích Mô hình & Hệ sinh thái Kinh tế số của 1 Doanh nghiệp thực tế (CLO1, CLO2):** Xác định doanh nghiệp thuộc tầng nào của Kinh tế số, phân tích hệ sinh thái Front-Office & Back-Office (Cloud, ERP, CRM, TMĐT, BI) kèm số liệu/minh chứng cập nhật.\n2. **Đánh giá Điểm nghẽn & Đề xuất Giải pháp Cải tiến (CLO2, CLO3):** Dùng Ma trận Impact–Effort đề xuất ít nhất 2 giải pháp số hóa khả thi kèm biểu đồ/bảng minh họa trực quan.\n3. **Kế hoạch Phát triển Nghề nghiệp Cá nhân — IDP (CLO1, CLO4):** Chọn 1 vị trí nghề nghiệp mục tiêu trong ngành Kinh tế số (BA/DA, E-Commerce, Digital Marketing, Fintech...), xây dựng bản đồ kỹ năng chữ T và mục tiêu SMART 4 năm đại học.\n4. **Cam kết Đạo đức Nghề nghiệp & Trách nhiệm Xã hội (CLO5):** Phân tích 2 rủi ro đạo đức/bảo mật dữ liệu thường gặp ở vị trí nghề nghiệp đã chọn và đề xuất nguyên tắc ứng xử chuyên nghiệp.\n\n*Nộp link tệp PDF Tiểu luận (Google Drive / OneDrive chế độ Ai có đường dẫn đều xem được).*",
      "config": {
        "maxPoints": 10,
        "submissionHint": "Dán link Google Drive / OneDrive chứa tệp PDF Tiểu luận cá nhân (chế độ công khai xem)...",
        "rubric": [
          {
            "criterion": "Cấu trúc hợp lý (RUB019a — Cân đối, mạch lạc giữa 4 phần)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Bố cục cân đối, có Executive Summary, mục lục và chuyển ý hợp lý."
          },
          {
            "criterion": "Các nội dung thành phần đầy đủ & Phân tích sâu thực tế (RUB019a — CLO1, CLO2, CLO5)",
            "weightPercent": 70,
            "maxPoints": 7,
            "description": "Đầy đủ 4 nội dung yêu cầu; phân tích sâu hệ sinh thái doanh nghiệp số, có minh chứng thực tế; thể hiện hiểu biết rõ về vị trí công việc ngành Kinh tế số và đạo đức số."
          },
          {
            "criterion": "Lập luận chặt chẽ, logic (RUB019a — CLO3, CLO4)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Lập luận theo nguyên tắc Kim tự tháp, đề xuất giải pháp và mục tiêu IDP SMART có cơ sở dữ liệu rõ ràng."
          },
          {
            "criterion": "Hình thức trình bày chuẩn mực (RUB019a — Font, căn lề, APA 7, Khai báo AI)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Định dạng nhất quán, biểu đồ ghi rõ nguồn, trích dẫn APA 7 đầy đủ, không lỗi chính tả."
          }
        ]
      },
      "estimatedMinutes": 90,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_digec_079749",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:30:00Z",
      "updatedAt": "2026-12-25T08:30:00Z",
      "id": "dge_i06_final",
      "moduleId": "dge_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (15 câu bao phủ 6 Chương • 20 phút)",
      "summary": "Bài kiểm tra tổng hợp tính giờ bao phủ toàn bộ 6 Chương và 5 CLOs của học phần Nhập môn ngành kinh tế số (079749).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "dge_qf_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "[C1] Các sàn thương mại điện tử (Shopee, Tiki), ứng dụng gọi xe và ví điện tử thuộc tầng nào trong mô hình 3 tầng Kinh tế số?",
            "options": [
              {
                "id": "a",
                "text": "Tầng 2 — Kinh tế số Nền tảng (Digital Platform Economy)"
              },
              {
                "id": "b",
                "text": "Kinh tế tự nhiên không có Internet"
              },
              {
                "id": "c",
                "text": "Chỉ thuộc nông nghiệp truyền thống"
              },
              {
                "id": "d",
                "text": "Không thuộc phạm vi Kinh tế số"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Các nền tảng số trung gian kết nối cung – cầu (TMĐT, gọi xe, Fintech) tạo nên Tầng 2 — Kinh tế số Nền tảng."
          },
          {
            "id": "dge_qf_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "[C1] Trong học chế tín chỉ đại học, phương pháp ôn tập nào giúp não ghi nhớ sâu và lâu hơn nhiều so với việc chỉ đọc lại slide thụ động?",
            "options": [
              {
                "id": "a",
                "text": "Chủ động gợi nhớ (Active Recall) kết hợp Flashcards, tự giảng lại và lặp lại ngắt quãng"
              },
              {
                "id": "b",
                "text": "Tô bút dạ quang kín 100% trang sách mà không tự kiểm tra"
              },
              {
                "id": "c",
                "text": "Học dồn 1 đêm duy nhất trước ngày thi cuối kỳ"
              },
              {
                "id": "d",
                "text": "Vừa xem phim vừa lướt qua tài liệu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Active Recall buộc não tự truy xuất thông tin, giúp củng cố trí nhớ dài hạn hiệu quả hơn hẳn đọc lướt thụ động."
          },
          {
            "id": "dge_qf_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "[C2] Sự khác biệt lớn nhất của \"Chuyển đổi số (Digital Transformation)\" so với \"Số hóa tài liệu (Digitization)\" là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chuyển đổi số thay đổi căn bản mô hình kinh doanh, quy trình và cách tạo giá trị mới cho khách hàng dựa trên công nghệ & dữ liệu"
              },
              {
                "id": "b",
                "text": "Chuyển đổi số chỉ là mua thêm máy in và máy scan tốc độ cao"
              },
              {
                "id": "c",
                "text": "Số hóa tài liệu bao hàm luôn cả đổi mới mô hình kinh doanh"
              },
              {
                "id": "d",
                "text": "Hai khái niệm hoàn toàn giống hệt nhau"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Digitization chỉ chuyển dữ liệu giấy sang số; Digital Transformation tái cấu trúc toàn diện cách tổ chức tạo và chuyển giao giá trị."
          },
          {
            "id": "dge_qf_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "[C2] Theo báo cáo chuyển đổi số doanh nghiệp tại Việt Nam (MPI & USAID), yếu tố cốt lõi nào quyết định phần lớn thành công của một dự án chuyển đổi số?",
            "options": [
              {
                "id": "a",
                "text": "Cam kết của lãnh đạo, chuẩn hóa quy trình nghiệp vụ và năng lực thích ứng của đội ngũ nhân sự"
              },
              {
                "id": "b",
                "text": "Chỉ cần mua phần mềm nước ngoài đắt tiền nhất mà không cần đào tạo nhân viên"
              },
              {
                "id": "c",
                "text": "Bỏ qua hoàn toàn nhu cầu của khách hàng"
              },
              {
                "id": "d",
                "text": "Không cần lộ trình từng bước"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Công nghệ chỉ là công cụ; 70–80% thành bại của chuyển đổi số nằm ở con người, văn hóa tổ chức và quy trình quản trị."
          },
          {
            "id": "dge_qf_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "[C3] Khi một doanh nghiệp vừa cần quản lý phễu khách hàng tiềm năng/chăm sóc hậu mãi, vừa cần quản lý tồn kho/kế toán/sản xuất, họ cần phối hợp cặp hệ thống nào?",
            "options": [
              {
                "id": "a",
                "text": "CRM (Front-Office) kết nối đồng bộ với ERP (Back-Office)"
              },
              {
                "id": "b",
                "text": "Chỉ dùng phần mềm chỉnh sửa video"
              },
              {
                "id": "c",
                "text": "Hai tệp sổ tay viết giấy tách biệt"
              },
              {
                "id": "d",
                "text": "Trình phát nhạc kết hợp máy tính bỏ túi"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "CRM quản lý mặt tiền tương tác khách hàng, ERP quản lý vận hành nội bộ; tích hợp cả hai tạo chuỗi vận hành khép kín."
          },
          {
            "id": "dge_qf_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "[C3] Một bài viết trên mạng xã hội đăng con số tăng trưởng TMĐT không ghi năm, không ghi nguồn khảo sát và kèm đường link bán khóa học làm giàu cấp tốc. Áp dụng tiêu chí CRAAP, bạn nên kết luận thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Nguồn không đáng tin cậy (thiếu Currency, Authority, Accuracy và có Purpose quảng cáo) — không dùng đưa vào báo cáo học thuật"
              },
              {
                "id": "b",
                "text": "Trích dẫn ngay vào báo cáo vì con số nghe rất ấn tượng"
              },
              {
                "id": "c",
                "text": "Đổi tên tác giả thành Tổng cục Thống kê cho uy tín"
              },
              {
                "id": "d",
                "text": "Dùng làm tài liệu tham khảo chính thức duy nhất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bộ tiêu chí CRAAP giúp loại bỏ nguồn tin thiếu thẩm quyền, thiếu năm/dẫn chứng và mang mục đích thương mại hóa."
          },
          {
            "id": "dge_qf_7",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "[C4] Bản kế hoạch giúp sinh viên xác định mục tiêu nghề nghiệp SMART và lộ trình rèn luyện kỹ năng trong 4 năm đại học được gọi tắt là gì?",
            "options": [
              {
                "id": "a",
                "text": "IDP (Individual Development Plan)"
              },
              {
                "id": "b",
                "text": "SQL"
              },
              {
                "id": "c",
                "text": "ERP"
              },
              {
                "id": "d",
                "text": "KPI"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "IDP (Kế hoạch phát triển cá nhân) định hướng rõ mục tiêu, khoảng trống kỹ năng và hành động cụ thể theo từng giai đoạn."
          },
          {
            "id": "dge_qf_8",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "[C4] Khi nhà tuyển dụng hỏi về một lần bạn xử lý tình huống thành viên nhóm không nộp bài đúng hạn, câu trả lời theo mô hình STAR cần nhấn mạnh nhất phần nào?",
            "options": [
              {
                "id": "a",
                "text": "Hành động cụ thể bạn đã làm (trao đổi lắng nghe, chia nhỏ đầu việc, hỗ trợ hoàn thiện) và Kết quả đo lường đạt được"
              },
              {
                "id": "b",
                "text": "Chỉ trích gay gắt khuyết điểm cá nhân của bạn cùng nhóm suốt 5 phút"
              },
              {
                "id": "c",
                "text": "Nói rằng bạn chưa bao giờ gặp khó khăn nào và luôn làm một mình"
              },
              {
                "id": "d",
                "text": "Chuyển sang hỏi mức lương thưởng ngay lập tức"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nhà tuyển dụng đánh giá năng lực giải quyết vấn đề và hợp tác nhóm (CLO4) chủ yếu qua phần Action và Result trong câu trả lời STAR."
          },
          {
            "id": "dge_qf_9",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "[C5] Trong báo cáo tìm hiểu doanh nghiệp số, phần \"Tóm tắt điều hành (Executive Summary)\" có vai trò chính gì?",
            "options": [
              {
                "id": "a",
                "text": "Cô đọng mục tiêu, phát hiện chính và kiến nghị nổi bật ngay đầu báo cáo để người đọc bận rộn nắm nhanh cốt lõi"
              },
              {
                "id": "b",
                "text": "Liệt kê toàn bộ bảng dữ liệu thô dài 20 trang"
              },
              {
                "id": "c",
                "text": "Thay thế hoàn toàn danh mục tài liệu tham khảo APA 7"
              },
              {
                "id": "d",
                "text": "Ghi nhật ký đi lại của nhóm sinh viên"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Executive Summary tóm lược toàn cảnh giá trị nhất của báo cáo ngay từ trang đầu."
          },
          {
            "id": "dge_qf_10",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "[C5] Bạn muốn minh họa cơ cấu doanh thu kênh online gồm 4 nguồn (Shopee 45%, TikTok Shop 30%, Website 15%, Zalo 10% — tổng 100%). Loại biểu đồ nào phù hợp và dễ đọc?",
            "options": [
              {
                "id": "a",
                "text": "Biểu đồ Tròn (Pie/Donut Chart) hoặc Biểu đồ Cột có gắn nhãn phần trăm rõ ràng"
              },
              {
                "id": "b",
                "text": "Biểu đồ Đường nối liền 4 tên sàn như chuỗi thời gian"
              },
              {
                "id": "c",
                "text": "Bản đồ địa lý thế giới"
              },
              {
                "id": "d",
                "text": "Không ghi số phần trăm trên biểu đồ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cơ cấu tỷ trọng tổng 100% gồm 4 thành phần rất phù hợp với Biểu đồ Tròn/Donut hoặc Biểu đồ Cột có nhãn số liệu."
          },
          {
            "id": "dge_qf_11",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "[C6] Khi sử dụng công cụ AI hỗ trợ ở mức AI-1 để làm tiểu luận đại học, hành động nào đảm bảo đúng liêm chính học thuật?",
            "options": [
              {
                "id": "a",
                "text": "Tự kiểm chứng mọi số liệu/nguồn trích dẫn, tự viết lập luận chính và ghi mục Khai báo sử dụng AI minh bạch cuối bài"
              },
              {
                "id": "b",
                "text": "Chép nguyên văn toàn bộ bài AI viết kèm các tài liệu tham khảo AI tự bịa ra"
              },
              {
                "id": "c",
                "text": "Giấu kín việc dùng AI dù đề bài yêu cầu khai báo"
              },
              {
                "id": "d",
                "text": "Không cần đọc lại xem bài viết có đúng thực tế hay không"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ở mức AI-1, sinh viên chịu hoàn toàn trách nhiệm về độ chính xác của số liệu, nguồn trích dẫn thật và phải khai báo AI trung thực."
          },
          {
            "id": "dge_qf_12",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "[C6] Văn bản luật nào của Việt Nam có hiệu lực từ ngày 01/7/2024 quy định chặt chẽ hơn về trách nhiệm của nền tảng số và người có ảnh hưởng (KOL/KOC) trong giao dịch điện tử?",
            "options": [
              {
                "id": "a",
                "text": "Luật Bảo vệ quyền lợi người tiêu dùng (Luật số 19/2023/QH15)"
              },
              {
                "id": "b",
                "text": "Quy tắc ghi chép Cornell"
              },
              {
                "id": "c",
                "text": "Mô hình STAR"
              },
              {
                "id": "d",
                "text": "Hệ tiên đề Armstrong"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Luật Bảo vệ quyền lợi người tiêu dùng số 19/2023/QH15 (hiệu lực 01/7/2024) tăng cường bảo vệ người tiêu dùng trên không gian mạng và giao dịch nền tảng số."
          },
          {
            "id": "dge_qf_13",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "[C6] Đâu là thái độ chuẩn mực khi làm việc nhóm (CLO4) nếu ý kiến đề xuất của bạn không được đa số thành viên lựa chọn?",
            "options": [
              {
                "id": "a",
                "text": "Tôn trọng quyết định chung dựa trên tiêu chí khách quan và tiếp tục đóng góp hết mình cho phương án nhóm đã thống nhất"
              },
              {
                "id": "b",
                "text": "Bỏ họp nhóm và ngừng làm phần việc được giao"
              },
              {
                "id": "c",
                "text": "Cố tình làm sai để chứng minh nhóm đã chọn nhầm"
              },
              {
                "id": "d",
                "text": "Công kích cá nhân trưởng nhóm trên mạng xã hội"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hợp tác nhóm chuyên nghiệp đòi hỏi thảo luận thẳng thắn trên dữ liệu và đồng lòng thực thi sau khi tập thể đã chốt phương án."
          },
          {
            "id": "dge_qf_14",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "[C6] Một nhóm trình bày báo cáo doanh nghiệp số bị lố giờ 7 phút vì dành quá nhiều thời gian kể tiểu sử người sáng lập mà bỏ sót phần giải pháp. Kinh nghiệm cần rút ra cho lần thuyết trình sau là gì?",
            "options": [
              {
                "id": "a",
                "text": "Phân bổ thời lượng theo trọng tâm nội dung, rút gọn bối cảnh xuống 1–2 phút và luyện tập bấm giờ cả nhóm trước khi báo cáo"
              },
              {
                "id": "b",
                "text": "Nói nhanh gấp ba lần để đọc hết tất cả các chữ trên 40 slide"
              },
              {
                "id": "c",
                "text": "Bỏ hẳn phần giải pháp và chỉ kể tiểu sử"
              },
              {
                "id": "d",
                "text": "Không cần chuẩn bị trước mà ứng biến hoàn toàn trên bục"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quản lý thời gian hiệu quả yêu cầu phân bổ thời lượng ưu tiên cho phân tích – giải pháp và chạy thử bấm giờ (rehearsal) trước."
          },
          {
            "id": "dge_qf_15",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "[C6] Một doanh nghiệp TMĐT công bố chiến dịch \"Giao hàng xanh\" nhưng thực tế vẫn tăng lượng túi nilon dùng một lần và không có báo cáo kiểm chứng. Đây là hành vi vi phạm đạo đức nào?",
            "options": [
              {
                "id": "a",
                "text": "Tẩy xanh (Greenwashing) — truyền thông bền vững thiếu trung thực làm xói mòn niềm tin xã hội"
              },
              {
                "id": "b",
                "text": "Chuyển đổi kép chuẩn mực"
              },
              {
                "id": "c",
                "text": "Quản trị doanh nghiệp minh bạch (ESG)"
              },
              {
                "id": "d",
                "text": "Tối ưu hóa trải nghiệm người dùng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Greenwashing là hành vi quảng bá hình ảnh thân thiện môi trường sai sự thật, vi phạm đạo đức nghề nghiệp và trách nhiệm xã hội (CLO5)."
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 5
    }
  ],
  "announcements": [
    {
      "id": "dge_ann_01",
      "classId": "public_lms_digec_079749",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Nhập môn ngành kinh tế số (079749)",
      "content": "Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.2 (2 Tín chỉ • 100 giờ • 9 Tuần • Đề cương 079749), tích hợp 12 bài giảng chuyên sâu, 10 video YouTube học thuật, 36 Flashcards, 51 câu Quiz tính giờ phân mức nhận thức và 2 bài tập Rubric (Thuyết trình RUB018b 20% & Tiểu luận cá nhân RUB019a 50%, AI-1). Chúc bạn khởi đầu vững chắc cùng ngành Kinh tế số!",
      "isPinned": true,
      "createdAt": "2026-12-25T08:30:00Z"
    }
  ]
}
DIGEC_SEED_JSON;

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
