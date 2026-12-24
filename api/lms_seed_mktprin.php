<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Nguyên lý Marketing (077275)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/marketingPrinciplesLmsSeed.ts (10 modules, 42 published items).
 */

function ensureMarketingPrinciplesFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_mktprin_077275';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['mkt_i09_art2']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'MKTPRIN_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_mktprin_077275",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "077275",
    "title": "Nguyên lý Marketing (077275) — Khóa học Mở Miễn phí",
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 077275 • 3 Tín chỉ • 9 Chương). Hệ thống hóa nền tảng Marketing hiện đại theo Kotler & Armstrong: Giá trị khách hàng & PESTEL, Hành vi B2C & B2B, STP, Chiến lược 4Ps (Sản phẩm, Định giá có công thức KaTeX, Phân phối, IMC) và Digital Marketing. Tích hợp 9 video YouTube, 54 Flashcards, 84 câu Quiz tính giờ và 2 dự án Rubric.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "MRKT01",
    "coverTheme": "emerald-forest",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "45 giờ lý thuyết + 105 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1): Giải thích được các thuật ngữ, khái niệm liên quan đến Marketing, vai trò, chức năng và tầm quan trọng của sản phẩm, giá, phân phối, xúc tiến trong hoạt động kinh doanh.",
        "CLO2 (K2, K3): Phân tích được những xu hướng tác động chính yếu của môi trường vĩ mô (PESTEL) và vi mô trên thị trường hiện nay.",
        "CLO3 (K4): Xác định được các bước: nghiên cứu marketing, quy trình ra quyết định mua của người tiêu dùng, phân khúc thị trường, lựa chọn thị trường mục tiêu, định vị sản phẩm (STP).",
        "CLO4 (S1): Phối hợp các kỹ năng giao tiếp, làm việc nhóm, tư duy, sáng tạo, năng lực phát hiện và giải quyết những vấn đề trong công tác Marketing.",
        "CLO5 (S3): Nỗ lực để ứng dụng các công cụ số hóa khi nghiên cứu thị trường, nhu cầu cũng như sự hài lòng của khách hàng.",
        "CLO6 (A2): Rèn luyện trách nhiệm xã hội, thái độ tích cực và tinh thần trách nhiệm, ý thức tự học và chủ động trong nghiên cứu của người làm công tác marketing."
      ],
      "gradingWeights": {
        "quizPercent": 60,
        "assignmentPercent": 20,
        "completionPercent": 20
      },
      "certificateEnabled": true,
      "certificateMinCompletion": 80,
      "certificateMinScore10": 4,
      "weeklySchedule": [
        {
          "week": "Tuần 1 (20g)",
          "topic": "Chương 1: Marketing và Giá trị Khách hàng",
          "activity": "Video 4Ps + Quy trình Marketing, CRM, PESTEL & Vi mô + Flashcards + Quiz C1"
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Hành vi Mua hàng Người tiêu dùng (B2C)",
          "activity": "Video B2C + 4 nhóm yếu tố, Quy trình mua 5 bước & Đạo đức + Flashcards + Quiz C2"
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Hành vi Mua hàng Doanh nghiệp (B2B)",
          "activity": "Video B2B + Buying Center, Quy trình 8 bước & e-Procurement + Flashcards + Quiz C3"
        },
        {
          "week": "Tuần 4 (25g)",
          "topic": "Chương 4: Phân khúc – Thị trường Mục tiêu – Định vị (STP)",
          "activity": "Video STP + Tiêu chí phân khúc, Bản đồ nhận thức & Khác biệt hóa + Flashcards + Quiz C4"
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Sản phẩm, Dịch vụ và Giá trị Cung cấp",
          "activity": "Video PLC + 3 cấp độ SP, Danh mục rộng/dài/sâu, Thương hiệu & Bao bì + Flashcards + Quiz C5"
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 6: Định giá Sản phẩm và Dịch vụ",
          "activity": "Video Định giá + Công thức Hòa vốn/Cộng chi phí, Hớt váng vs Thâm nhập + Flashcards + Quiz C6"
        },
        {
          "week": "Tuần 7 (15g)",
          "topic": "Chương 7: Kênh Phân phối: Chuyển giao Giá trị",
          "activity": "Video Place + Cấp độ kênh 0–3, Xung đột kênh & Đa kênh (Omnichannel) + Flashcards + Quiz C7"
        },
        {
          "week": "Tuần 8 (15g)",
          "topic": "Chương 8: Truyền thông Marketing Tích hợp (IMC)",
          "activity": "Video IMC + 5 công cụ IMC, Đẩy/Kéo + Bài tập Nhóm (10%) + Quiz C8"
        },
        {
          "week": "Tuần 9 (15g)",
          "topic": "Chương 9: Digital Marketing & Tổng hợp",
          "activity": "Video Digital + Chỉ số CPM/CTR/CPC/CR/ROI + Quiz C9 + Thuyết trình (20%) + Đề Cuối kỳ (15 câu)"
        }
      ],
      "capstoneScenario": {
        "title": "Dự án Chiến lược Marketing Mix (STP + 4Ps + Digital) cho Thương hiệu Việt",
        "description": "Xuyên suốt 9 tuần học, nhóm sinh viên chọn một sản phẩm/thương hiệu thực tế tại Việt Nam (đồ uống, thời trang bền vững, mỹ phẩm thiên nhiên, dịch vụ giáo dục hoặc SaaS nội địa) để phân tích môi trường PESTEL & vi mô, khảo sát hành vi khách hàng mục tiêu, thiết kế chiến lược STP và đề xuất trọn bộ kế hoạch 4Ps kết hợp Digital Marketing.",
        "deliverables": [
          "Báo cáo phân tích Môi trường (PESTEL/Vi mô), Hành vi khách hàng & Chiến lược STP (Bài tập Làm việc nhóm — Rubric 3 tiêu chí)",
          "Slide Thuyết trình kế hoạch Marketing Mix 4Ps + IMC + Digital Marketing (Rubric Thuyết trình 9 tiêu chí — 20%)",
          "Đề thi Trắc nghiệm Tổng hợp Cuối kỳ 15 câu bao phủ toàn bộ 9 Chương (60%)"
        ]
      },
      "resourcePortals": [
        {
          "name": "OpenStax Principles of Marketing (CC-BY 4.0)",
          "url": "https://openstax.org/details/books/principles-marketing",
          "category": "Giáo trình OER"
        },
        {
          "name": "Open Textbook Library — Principles of Marketing (UMN)",
          "url": "https://open.umn.edu/opentextbooks/textbooks/principles-of-marketing",
          "category": "Giáo trình OER"
        },
        {
          "name": "LibreTexts Business — Marketing Bookshelf",
          "url": "https://biz.libretexts.org/Bookshelves/Marketing",
          "category": "Thư viện Mở"
        },
        {
          "name": "HubSpot Academy (Inbound & Marketing Strategy)",
          "url": "https://academy.hubspot.com/",
          "category": "Học viện Mở"
        },
        {
          "name": "Think with Google (Consumer Insights)",
          "url": "https://business.google.com/en-all/think/",
          "category": "Nghiên cứu Thị trường"
        },
        {
          "name": "Google Trends (Xu hướng Tiêu dùng)",
          "url": "https://trends.google.com/trends/",
          "category": "Công cụ Dữ liệu"
        }
      ]
    },
    "createdAt": "2026-04-01T00:00:00.000Z",
    "updatedAt": "2026-04-01T00:00:00.000Z"
  },
  "modules": [
    {
      "id": "mkt_m00",
      "classId": "public_lms_mktprin_077275",
      "title": "Tổng quan & Định hướng học tập (077275)",
      "description": "Lộ trình 9 tuần (150 giờ), giáo trình Mở OpenStax & UMN Principles of Marketing và quy chế đánh giá 20–20–60.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z"
    },
    {
      "id": "mkt_m01",
      "classId": "public_lms_mktprin_077275",
      "title": "Chương 1: Marketing và Giá trị Khách hàng",
      "description": "Tuần 1 • 20 giờ • CLO1, CLO2, CLO6 • Khái niệm, Quy trình Marketing, CRM, 4Ps, Môi trường PESTEL & Vi mô",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z"
    },
    {
      "id": "mkt_m02",
      "classId": "public_lms_mktprin_077275",
      "title": "Chương 2: Hành vi Mua hàng Người tiêu dùng (B2C)",
      "description": "Tuần 2 • 15 giờ • CLO2, CLO3, CLO5, CLO6 • 4 nhóm yếu tố ảnh hưởng, Quy trình mua 5 bước & Tiêu dùng có đạo đức",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z"
    },
    {
      "id": "mkt_m03",
      "classId": "public_lms_mktprin_077275",
      "title": "Chương 3: Hành vi Mua hàng — Khách hàng Doanh nghiệp (B2B)",
      "description": "Tuần 3 • 15 giờ • CLO3, CLO4, CLO6 • Đặc điểm B2B, 3 tình huống mua, Buying Center, Quy trình 8 bước & CRM B2B",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z"
    },
    {
      "id": "mkt_m04",
      "classId": "public_lms_mktprin_077275",
      "title": "Chương 4: Phân khúc – Lựa chọn Thị trường Mục tiêu – Định vị (STP)",
      "description": "Tuần 4 • 25 giờ • CLO3, CLO4, CLO5, CLO6 • Phân khúc B2C/B2B, Targeting, Bản đồ nhận thức & Khác biệt hóa",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z"
    },
    {
      "id": "mkt_m05",
      "classId": "public_lms_mktprin_077275",
      "title": "Chương 5: Sản phẩm, Dịch vụ và Giá trị Cung cấp",
      "description": "Tuần 5 • 15 giờ • CLO1, CLO4, CLO6 • 3 cấp độ SP, Danh mục rộng/dài/sâu, Vòng đời PLC, Thương hiệu & Bao bì bền vững",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z"
    },
    {
      "id": "mkt_m06",
      "classId": "public_lms_mktprin_077275",
      "title": "Chương 6: Định giá Sản phẩm và Dịch vụ",
      "description": "Tuần 6 • 15 giờ • CLO1, CLO4, CLO6 • Chi phí/Giá trị/Cạnh tranh, Hớt váng vs Thâm nhập, Hòa vốn & Đạo đức định giá",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z"
    },
    {
      "id": "mkt_m07",
      "classId": "public_lms_mktprin_077275",
      "title": "Chương 7: Kênh Phân phối: Chuyển giao Giá trị",
      "description": "Tuần 7 • 15 giờ • CLO1, CLO4, CLO6 • Cấp độ kênh 0–3, Thiết kế/Quản trị kênh, Xung đột kênh & Đa kênh",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z"
    },
    {
      "id": "mkt_m08",
      "classId": "public_lms_mktprin_077275",
      "title": "Chương 8: Truyền thông Marketing Tích hợp (IMC)",
      "description": "Tuần 8 • 15 giờ • CLO1, CLO4, CLO6 • 5 công cụ IMC, Kế hoạch 7 bước, Chiến lược Đẩy/Kéo & Bài tập Làm việc nhóm",
      "sortOrder": 8,
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z"
    },
    {
      "id": "mkt_m09",
      "classId": "public_lms_mktprin_077275",
      "title": "Chương 9: Digital Marketing & Đánh giá Tổng hợp",
      "description": "Tuần 9 • 15 giờ • CLO1–CLO6 • Công cụ số, Chỉ số CPM/CTR/CPC/CR/ROI, Thuyết trình (20%) & Đề Cuối kỳ (60%)",
      "sortOrder": 9,
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i00_guide",
      "moduleId": "mkt_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn Lộ trình 9 tuần & Quy chế Đánh giá 20–20–60 (Đề cương 077275)",
      "summary": "Tóm tắt mục tiêu 6 CLOs, tài liệu tham khảo Kotler & Armstrong và phương pháp tự học 150 giờ.",
      "contentText": "> *\"Marketing không phải là nghệ thuật tìm ra những cách khéo léo để bán thứ bạn đã làm ra. Marketing là nghệ thuật tạo ra giá trị khách hàng đích thực.\"* — **Philip Kotler**\n\n## 1. Cấu trúc Khóa học Nguyên lý Marketing (077275)\n\nKhóa học **Nguyên lý Marketing** (3 Tín chỉ • **150 giờ**: 45 giờ lý thuyết + 105 giờ tự học) cung cấp nền tảng tư duy chiến lược và hệ thống công cụ thực thi Marketing hiện đại theo chuẩn giáo trình **Bùi Văn Thời & cs. (2025)**, **Gary Armstrong & Philip Kotler (2023)** và hệ thống tài nguyên mở [OpenStax Principles of Marketing](https://openstax.org/details/books/principles-marketing).\n\n| Giai đoạn | Chương học | Trọng tâm năng lực (CLOs) | Sản phẩm đầu ra |\n| :--- | :--- | :--- | :--- |\n| **Nền tảng & Môi trường** | Chương 1 | Hiểu bản chất giá trị khách hàng, CRM, 4Ps, PESTEL & Vi mô (CLO1, CLO2) | Phân tích môi trường ngành |\n| **Thấu hiểu Thị trường** | Chương 2 – Chương 3 | Phân tích hành vi mua B2C (5 bước) và B2B (Buying Center & 8 bước) (CLO3, CLO5) | Chân dung khách hàng mục tiêu |\n| **Chiến lược Cốt lõi** | Chương 4 | Thực thi **STP** (Phân khúc – Mục tiêu – Định vị) & Bản đồ nhận thức (CLO3, CLO4) | Tuyên ngôn định vị thương hiệu |\n| **Thực thi 4Ps & Số hóa** | Chương 5 – Chương 9 | Thiết kế Sản phẩm (PLC), Định giá (KaTeX), Kênh phân phối, IMC & Digital (CLO1–CLO6) | Kế hoạch Marketing Mix hoàn chỉnh |\n\n## 2. Quy chế Đánh giá (Thang điểm 10 • Đạt từ 4.0)\n\n* **Quá trình (20%):** Chuyên cần & tiến độ hoàn thành bài học (**10%**) + Bài tập Làm việc nhóm tại Chương 8 (**10%**, chấm theo Rubric 3 tiêu chí).\n* **Giữa kỳ (20%):** Thuyết trình nhóm dự án Marketing Mix tại Chương 9 (chấm theo **Rubric 9 tiêu chí** từ Phụ lục 2 Đề cương).\n* **Cuối kỳ (60%):** Thi Trắc nghiệm Tổng hợp bao phủ 9 Chương (bài luyện đề 12 câu tính giờ 20 phút).\n\n> [!TIP] Mẹo đạt điểm A môn Nguyên lý Marketing\n> Hãy liên kết 9 chương thành một chuỗi nhân quả duy nhất: **Thấu hiểu môi trường & khách hàng (C1–C3)** → **Chọn đúng phân khúc & định vị (C4: STP)** → **Triển khai đồng bộ 4Ps & Digital (C5–C9)**. Tránh học rời rạc từng định nghĩa!",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://openstax.org/details/books/principles-marketing",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i00_openstax",
      "moduleId": "mkt_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình Mở Quốc tế: OpenStax Principles of Marketing (CC-BY 4.0)",
      "summary": "Giáo trình đại học miễn phí của Đại học Rice (Hoa Kỳ), bao phủ đầy đủ 4Ps, hành vi tiêu dùng, B2B, STP, thương hiệu, định giá, phân phối và Digital Marketing.",
      "contentText": "Đọc trực tiếp giáo trình mở [OpenStax Principles of Marketing](https://openstax.org/details/books/principles-marketing) (CC-BY 4.0) để đối chiếu song song với 9 chương của học phần Nguyên lý Marketing 077275.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://open.umn.edu/opentextbooks/textbooks/principles-of-marketing",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i00_umn",
      "moduleId": "mkt_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình Mở UMN: Principles of Marketing (Open Textbook Library)",
      "summary": "Tài liệu tham khảo chuẩn học thuật được thẩm định bởi giảng viên đại học Hoa Kỳ với nhiều tình huống doanh nghiệp thực tế.",
      "contentText": "Truy cập [Principles of Marketing — Open Textbook Library (UMN)](https://open.umn.edu/opentextbooks/textbooks/principles-of-marketing) và kho tài nguyên mở [LibreTexts Business Marketing](https://biz.libretexts.org/Bookshelves/Marketing).",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=1g8fq7uUhgM",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i01_art",
      "moduleId": "mkt_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Marketing là tạo ra giá trị, không chỉ là quảng cáo",
      "summary": "Hiểu nhu cầu, giá trị cảm nhận, quy trình 5 bước, CRM, các quan điểm marketing và 4P.",
      "contentText": "> Câu hỏi của bài: **quán trà sữa A chạy quảng cáo rầm rộ, quán B không quảng cáo mà khách vẫn xếp hàng. Quán nào làm marketing tốt hơn?**\n\nHọc xong bài này, bạn giải thích được marketing theo góc nhìn giá trị, tính được giá trị vòng đời khách hàng đơn giản và phân biệt năm quan điểm marketing *(CLO1)*.\n\n## 1. Marketing là gì?\n\n**Marketing** là quá trình doanh nghiệp tạo ra giá trị cho khách hàng, xây dựng quan hệ với họ và nhận lại giá trị dưới dạng doanh thu, lợi nhuận và lòng trung thành. Quảng cáo chỉ là một phần nhỏ của quá trình đó. Quyết định món nào có trong thực đơn, giá bao nhiêu, mở quán ở đâu đều là marketing.\n\nBa khái niệm cần phân biệt:\n\n| Khái niệm | Nghĩa | Ví dụ |\n| :--- | :--- | :--- |\n| Nhu cầu tự nhiên | Cảm giác thiếu hụt cơ bản | Khát nước |\n| Mong muốn | Cách cụ thể để thỏa mãn, do văn hóa và cá tính định hình | Muốn trà đào thay vì nước lọc |\n| Nhu cầu có khả năng thanh toán | Mong muốn kèm sức mua | Có 40 nghìn đồng và sẵn lòng trả |\n\nNgười làm marketing không tạo ra cơn khát. Họ ảnh hưởng đến **mong muốn** và giúp mong muốn trở thành **quyết định mua**.\n\n## 2. Giá trị cảm nhận\n\nKhách không mua sản phẩm tốt nhất, họ mua sản phẩm **đáng** nhất trong mắt họ:\n\n$$\\text{Giá trị cảm nhận} = \\text{Tổng lợi ích} - \\text{Tổng chi phí}$$\n\nLợi ích gồm công dụng, dịch vụ, cảm xúc, hình ảnh. Chi phí gồm tiền, thời gian, công sức và nỗi lo mua nhầm. Vì vậy có hai cách tăng giá trị: tăng lợi ích hoặc **giảm chi phí không phải bằng tiền**. Cho đổi trả dễ dàng làm khách bớt lo, dù giá không đổi.\n\n## 3. Quy trình marketing năm bước\n\n1. Hiểu thị trường và nhu cầu khách hàng.\n2. Thiết kế chiến lược hướng đến khách hàng (chọn ai, phục vụ thế nào).\n3. Xây dựng chương trình marketing hỗn hợp 4P.\n4. Xây dựng quan hệ và sự hài lòng.\n5. Nhận lại giá trị từ khách hàng.\n\nBốn bước đầu **tạo** giá trị, bước cuối mới **thu** giá trị. Nhiều cửa hàng nhảy thẳng tới bước 5 bằng khuyến mãi rồi thắc mắc vì sao khách không quay lại.\n\n## 4. Quản lý quan hệ khách hàng\n\n**CRM** là việc xây dựng và duy trì quan hệ có lợi với khách hàng bằng cách mang lại giá trị và sự hài lòng vượt trội. Lý do kinh tế nằm ở **giá trị vòng đời khách hàng** (CLV):\n\n$$CLV \\approx \\text{lợi nhuận gộp mỗi đơn} \\times \\text{số đơn mỗi năm} \\times \\text{số năm gắn bó}$$\n\n> [!EXAMPLE] Ví dụ 1: Giữ khách hay tìm khách mới?\n> Quán trà lời gộp 18 nghìn đồng mỗi ly. Khách quen mua 4 ly mỗi tháng và gắn bó khoảng 2 năm.\n> **Giá trị vòng đời:** $18 \\times 4 \\times 12 \\times 2 = 1\\,728$ nghìn đồng.\n> **Khách chỉ mua một lần:** 18 nghìn đồng.\n> **Tình huống:** quán làm sai một ly, khách phàn nàn. Làm lại tốn 15 nghìn đồng tiền nguyên liệu.\n> **Quyết định:** nên làm lại ngay. Tiết kiệm 15 nghìn có thể mất nguồn lợi 1,7 triệu đồng.\n> **Lưu ý:** công thức này đơn giản hóa, chưa tính chi phí phục vụ và giá trị tiền theo thời gian.\n\n## 5. Năm quan điểm marketing qua thời gian\n\n- **Sản xuất:** khách thích hàng rẻ, dễ mua. Tập trung vào năng suất.\n- **Sản phẩm:** khách thích hàng tốt nhất. Dễ mắc bệnh **thiển cận marketing**, chỉ nhìn sản phẩm mà quên nhu cầu.\n- **Bán hàng:** khách chỉ mua khi được thúc đẩy. Phù hợp ngắn hạn.\n- **Marketing:** bắt đầu từ nhu cầu khách, làm tốt hơn đối thủ.\n- **Marketing xã hội:** cân bằng lợi nhuận, khách hàng và lợi ích lâu dài của xã hội.\n\n## 6. Marketing hỗn hợp 4P\n\n**Sản phẩm, giá, phân phối, xúc tiến** là bốn công cụ doanh nghiệp kiểm soát được. Nhìn từ phía khách, chúng tương ứng với **giải pháp, chi phí, sự thuận tiện và giao tiếp** (4C). Bốn chữ P phải khớp nhau: nước hoa cao cấp không thể bán ở vỉa hè với khuyến mãi mua một tặng ba.\n\nTrở lại câu hỏi đầu bài: quán B có thể đang làm marketing tốt hơn, nhờ món ngon, vị trí đúng và khách tự giới thiệu cho nhau.\n\n## Tự kiểm tra trước khi sang bài sau\n\nMột hãng làm bút chì tốt nhất thế giới nhưng doanh số giảm vì học sinh chuyển sang máy tính bảng. Hãng đang mắc sai lầm nào?\n\n*Đáp án: thiển cận marketing. Khách cần ghi chép và học tập, không cần bản thân cây bút chì.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i01_art2",
      "moduleId": "mkt_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Đọc môi trường và giữ đạo đức nghề",
      "summary": "Phân tích môi trường vi mô, vĩ mô PESTEL và áp dụng nguyên tắc đạo đức marketing.",
      "contentText": "> Câu hỏi của bài: **một luật thuế mới vừa thông qua. Làm sao biết nó là mối nguy hay cơ hội cho thương hiệu của bạn?**\n\nHọc xong bài này, bạn lập được bảng phân tích môi trường có xếp hạng ưu tiên và nhận ra được hành vi marketing thiếu đạo đức *(CLO2, CLO6)*.\n\n## 1. Vì sao phải phân tích môi trường?\n\nDoanh nghiệp không điều khiển được luật, thu nhập của người dân hay công nghệ mới. Nhưng doanh nghiệp nhận ra sớm thì có thời gian chuẩn bị. Phân tích môi trường giúp trả lời hai câu hỏi: điều gì đang thay đổi, và thay đổi đó ảnh hưởng đến chữ P nào.\n\n## 2. Môi trường vi mô\n\nGồm các lực lượng ở gần, tác động trực tiếp:\n\n- **Nội bộ doanh nghiệp:** tài chính, sản xuất, nhân sự.\n- **Nhà cung cấp:** giá và chất lượng nguyên liệu.\n- **Trung gian marketing:** đại lý, đơn vị vận chuyển, sàn thương mại điện tử.\n- **Đối thủ cạnh tranh.**\n- **Công chúng:** báo chí, cộng đồng, cơ quan quản lý, các hội nhóm.\n- **Khách hàng.**\n\n## 3. Môi trường vĩ mô theo PESTEL\n\n| Yếu tố | Câu hỏi cần trả lời |\n| :--- | :--- |\n| Chính trị | Chính sách, thuế, hiệp định thương mại đang đổi theo hướng nào? |\n| Kinh tế | Thu nhập, lạm phát, lãi suất ảnh hưởng đến sức mua ra sao? |\n| Xã hội | Cơ cấu tuổi, lối sống, thói quen thay đổi thế nào? |\n| Công nghệ | Công nghệ nào làm sản phẩm hoặc kênh bán lỗi thời? |\n| Môi trường tự nhiên | Nguyên liệu, rác thải, khí hậu tạo áp lực gì? |\n| Pháp lý | Quảng cáo, dữ liệu, an toàn sản phẩm bị ràng buộc thế nào? |\n\nSai lầm phổ biến là liệt kê sáu chữ cái rồi dừng lại. Một phân tích hữu ích phải đi tiếp: **ảnh hưởng gì, mạnh đến đâu, khi nào xảy ra, ta làm gì**.\n\n> [!EXAMPLE] Ví dụ 1: Từ danh sách thành thứ tự ưu tiên\n> Một chuỗi trà trái cây chấm mỗi yếu tố theo mức tác động (1 đến 5) và khả năng xảy ra (1 đến 5).\n> **Khách trẻ chuộng ít đường:** $5 \\times 5 = 25$.\n> **Giá trái cây tăng theo mùa:** $3 \\times 4 = 12$.\n> **Quy định hạn chế ly nhựa:** $4 \\times 3 = 12$.\n> **Ứng dụng đặt món mới xuất hiện:** $2 \\times 3 = 6$.\n> **Hành động:** ưu tiên số 1 là thêm mức đường 30% và ghi rõ lượng đường. Ly giấy thử nghiệm ở hai cửa hàng.\n> **Lưu ý:** điểm số là đánh giá của nhóm, nên ghi lý do kèm theo để người khác phản biện được.\n\n> [!TIP] Góc nhìn Việt Nam: thuế với đồ uống có đường\n> Theo Luật Thuế tiêu thụ đặc biệt số 66/2025/QH15, nước giải khát có hàm lượng đường trên 5g/100ml chịu thuế suất 8% từ ngày 01/01/2027 và 10% từ năm 2028.\n> Cùng một thay đổi pháp lý, hãng nước ngọt truyền thống gặp thách thức về giá, còn hãng có sẵn dòng ít đường có cơ hội. Nó tác động cùng lúc đến sản phẩm (giảm đường), giá (cộng thuế) và truyền thông (nhãn ít đường).\n> Nguồn: [LuatVietnam, điểm mới của Luật Thuế tiêu thụ đặc biệt](https://luatvietnam.vn/thue-phi-le-phi/diem-moi-cua-luat-thue-tieu-thu-dac-biet-565-98391-article.html).\n\n## 4. Đạo đức trong marketing\n\nMarketing có sức ảnh hưởng nên đi kèm trách nhiệm. Bốn nguyên tắc cốt lõi:\n\n- **Trung thực:** không nói sai, không giấu thông tin quan trọng.\n- **Công bằng:** không lợi dụng người yếu thế như trẻ em, người bệnh.\n- **Tôn trọng quyền riêng tư** của khách hàng.\n- **Trách nhiệm** với xã hội và môi trường.\n\n> [!EXAMPLE] Ví dụ 2: Kiểm tra một câu quảng cáo\n> Bản nháp: \"Ly sinh học 100% thân thiện môi trường, đẹp da ngay sau 3 ngày\".\n> **\"100% thân thiện môi trường\":** không có bằng chứng và gần như không thể đúng tuyệt đối. Đây là dạng **tẩy xanh**.\n> **\"Đẹp da ngay sau 3 ngày\":** tuyên bố công dụng sức khỏe không có căn cứ.\n> **Bản sửa:** \"Ly làm từ giấy có chứng nhận nguồn gốc. Trà có 30% đường so với công thức cũ.\"\n> **Phép thử nhanh:** nếu khách hỏi \"bằng chứng đâu?\", bạn có đưa ra được trong một phút không?\n\nMột phép thử khác cho mọi quyết định: nếu cách làm này lên báo với đầy đủ chi tiết, công ty có thấy ngại không?\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Xếp đối thủ cạnh tranh vào môi trường vĩ mô.** Đối thủ thuộc vi mô.\n> **Nhầm chữ E.** PESTEL có hai chữ E: kinh tế và môi trường tự nhiên.\n> **Cho rằng marketing tạo ra nhu cầu tự nhiên.** Marketing chỉ ảnh hưởng đến mong muốn và nhu cầu có khả năng thanh toán.\n\n## Tự kiểm tra cuối chương\n\nSố hộ một người ở thành phố tăng. Đây là yếu tố nào trong PESTEL và gợi ý gì cho một hãng thực phẩm?\n\n*Đáp án: yếu tố xã hội. Gợi ý khẩu phần nhỏ, dễ chế biến, giao nhanh.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Marketing](https://openstax.org/details/books/principles-marketing), phần marketing, giá trị khách hàng và môi trường marketing.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i01_fc",
      "moduleId": "mkt_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Khái niệm, 4Ps, CRM & PESTEL (6 thẻ)",
      "summary": "Ôn nhanh 6 thuật ngữ nền tảng nhất của Chương 1.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mkt_fc1_1",
            "front": "Phân biệt Needs – Wants – Demands",
            "back": "Needs: nhu cầu thiếu hụt tự nhiên; Wants: mong muốn cụ thể theo văn hóa/cá tính; Demands: mong muốn đi kèm khả năng thanh toán."
          },
          {
            "id": "mkt_fc1_2",
            "front": "Thiển cận Marketing (Marketing Myopia) là gì?",
            "back": "Sai lầm khi doanh nghiệp chỉ chú tâm vào sản phẩm mình làm ra mà quên mất nhu cầu và trải nghiệm cốt lõi của khách hàng."
          },
          {
            "id": "mkt_fc1_3",
            "front": "CRM (Customer Relationship Management)",
            "back": "Quá trình xây dựng và duy trì mối quan hệ khách hàng sinh lời bằng cách cung cấp giá trị vượt trội và sự hài lòng cao."
          },
          {
            "id": "mkt_fc1_4",
            "front": "Marketing Xã hội (Societal Marketing)",
            "back": "Quan điểm cân bằng 3 mục tiêu: Lợi nhuận doanh nghiệp, Sự thỏa mãn của khách hàng và Phúc lợi dài hạn của xã hội."
          },
          {
            "id": "mkt_fc1_5",
            "front": "Mô hình 4Ps tương ứng với 4Cs nào?",
            "back": "Product ↔ Customer Solution; Price ↔ Customer Cost; Place ↔ Convenience; Promotion ↔ Communication."
          },
          {
            "id": "mkt_fc1_6",
            "front": "6 yếu tố trong mô hình PESTEL",
            "back": "Political (Chính trị), Economic (Kinh tế), Social (Xã hội), Technological (Công nghệ), Environmental (Môi trường), Legal (Pháp lý)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i01_quiz",
      "moduleId": "mkt_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Marketing, 4Ps & Môi trường (8 câu • 14 phút)",
      "summary": "Kiểm tra hiểu biết về giá trị khách hàng, quan điểm quản trị Marketing và PESTEL.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "mkt_q1_1",
            "type": "SINGLE_CHOICE",
            "content": "Khi một sinh viên cảm thấy đói (Need), thích ăn phở bò (Want) và có 50.000đ trong ví để mua ngay, trạng thái này trong Marketing gọi là gì?",
            "options": [
              {
                "id": "d",
                "text": "Tài sản khách hàng (Customer Equity)"
              },
              {
                "id": "b",
                "text": "Nhu cầu tự nhiên (Need)"
              },
              {
                "id": "a",
                "text": "Nhu cầu có khả năng thanh toán (Demand)"
              },
              {
                "id": "c",
                "text": "Giá trị cảm nhận (Perceived Value)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Demand = Want + Khả năng thanh toán (sức mua).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mkt_q1_2",
            "type": "SINGLE_CHOICE",
            "content": "Quan điểm quản trị nào nhấn mạnh việc cân bằng đồng thời Lợi nhuận doanh nghiệp, Thỏa mãn khách hàng và Phúc lợi xã hội?",
            "options": [
              {
                "id": "b",
                "text": "Quan điểm Bán hàng (Selling Concept)"
              },
              {
                "id": "c",
                "text": "Quan điểm Marketing Xã hội (Societal Marketing Concept)"
              },
              {
                "id": "d",
                "text": "Quan điểm Sản phẩm (Product Concept)"
              },
              {
                "id": "a",
                "text": "Quan điểm Sản xuất (Production Concept)"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Societal Marketing cân bằng 3 cực lợi ích dài hạn: doanh nghiệp – khách hàng – xã hội.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mkt_q1_3",
            "type": "SINGLE_CHOICE",
            "content": "Trong 6 lực lượng của Môi trường Vi mô, yếu tố nào KHÔNG thuộc môi trường vi mô?",
            "options": [
              {
                "id": "c",
                "text": "Tỷ lệ lạm phát và lãi suất ngân hàng trung ương"
              },
              {
                "id": "b",
                "text": "Trung gian Marketing (Marketing Intermediaries)"
              },
              {
                "id": "d",
                "text": "Đối thủ cạnh tranh (Competitors)"
              },
              {
                "id": "a",
                "text": "Nhà cung cấp (Suppliers)"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lạm phát và lãi suất thuộc yếu tố Kinh tế (Economic) trong Môi trường Vĩ mô (PESTEL).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mkt_q1_4",
            "type": "SINGLE_CHOICE",
            "content": "Lỗi \"Thiển cận Marketing\" (Marketing Myopia) thường xảy ra nhất ở quan điểm quản trị nào?",
            "options": [
              {
                "id": "b",
                "text": "Quan điểm Marketing Xã hội"
              },
              {
                "id": "c",
                "text": "Quan điểm Quản trị quan hệ khách hàng (CRM)"
              },
              {
                "id": "d",
                "text": "Quan điểm Marketing dựa trên giá trị"
              },
              {
                "id": "a",
                "text": "Quan điểm Sản phẩm (quá say mê cải tiến tính năng mà quên nhu cầu khách hàng)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Product Concept dễ khiến doanh nghiệp yêu sản phẩm của mình hơn là giải quyết vấn đề của khách hàng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mkt_q1_5",
            "type": "SINGLE_CHOICE",
            "content": "Trong mô hình 4Cs (góc nhìn khách hàng), yếu tố \"Place\" (Phân phối) tương ứng với chữ C nào?",
            "options": [
              {
                "id": "c",
                "text": "Convenience (Sự thuận tiện)"
              },
              {
                "id": "a",
                "text": "Customer Solution"
              },
              {
                "id": "b",
                "text": "Customer Cost"
              },
              {
                "id": "d",
                "text": "Communication (Truyền thông)"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Place (nơi bán/kênh phân phối) được khách hàng cảm nhận dưới góc độ Convenience (sự thuận tiện khi mua).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mkt_q1_6",
            "type": "SINGLE_CHOICE",
            "content": "Việc cơ quan nhà nước ban hành Nghị định bảo vệ dữ liệu cá nhân (ảnh hưởng đến cách doanh nghiệp thu thập thông tin khách hàng) thuộc chữ cái nào trong PESTEL?",
            "options": [
              {
                "id": "a",
                "text": "S — Social"
              },
              {
                "id": "d",
                "text": "E — Economic"
              },
              {
                "id": "b",
                "text": "E — Environmental"
              },
              {
                "id": "c",
                "text": "L — Legal (Pháp lý)"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Quy định pháp luật và nghị định bảo vệ dữ liệu thuộc nhóm Pháp lý (Legal) trong PESTEL.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mkt_q1_7",
            "type": "SINGLE_CHOICE",
            "content": "Một phòng gym lời gộp 200 nghìn đồng mỗi hội viên mỗi tháng, hội viên gắn bó trung bình 15 tháng. Chi phí tối đa để có một hội viên mới mà vẫn không lỗ là khoảng:",
            "options": [
              {
                "id": "b",
                "text": "200 nghìn đồng"
              },
              {
                "id": "c",
                "text": "2,4 triệu đồng"
              },
              {
                "id": "a",
                "text": "3 triệu đồng"
              },
              {
                "id": "d",
                "text": "15 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giá trị vòng đời là 200 nghìn × 15 = 3 triệu đồng. Chi phí tìm khách phải thấp hơn mức này. 2,4 triệu là do chỉ tính 12 tháng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mkt_q1_8",
            "type": "SINGLE_CHOICE",
            "content": "Đối thủ ghi \"không chất bảo quản\". Sản phẩm của bạn có dùng chất bảo quản trong mức cho phép. Cách truyền thông phù hợp là:",
            "options": [
              {
                "id": "b",
                "text": "Cũng ghi \"không chất bảo quản\" để không thua"
              },
              {
                "id": "a",
                "text": "Ghi đúng thành phần, nêu mức dùng nằm trong giới hạn cho phép và nhấn vào ưu điểm thật khác"
              },
              {
                "id": "c",
                "text": "Ghi \"tự nhiên 100%\" vì khách khó kiểm chứng"
              },
              {
                "id": "d",
                "text": "Không ghi thành phần trên nhãn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nói đúng sự thật bảo vệ cả khách hàng lẫn thương hiệu. Ba cách còn lại sai sự thật hoặc giấu thông tin mà pháp luật yêu cầu ghi.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=AjZrhWVTM3U",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i02_art",
      "moduleId": "mkt_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Điều gì đứng sau một lần bấm \"mua ngay\"?",
      "summary": "Phân tích bốn nhóm yếu tố văn hóa, xã hội, cá nhân, tâm lý ảnh hưởng đến người tiêu dùng.",
      "contentText": "> Câu hỏi của bài: **hai người bạn cùng tuổi, cùng lương, cùng cần giày. Vì sao một người chọn hàng hiệu, người kia chọn đôi giá rẻ?**\n\nHọc xong bài này, bạn phân tích được hành vi mua của một nhóm khách hàng cụ thể bằng bốn nhóm yếu tố *(CLO3)*.\n\n## 1. Thị trường tiêu dùng\n\n**Thị trường tiêu dùng** (*B2C*) gồm các cá nhân, hộ gia đình mua hàng để dùng cho chính mình. Marketing đưa ra kích thích, ta quan sát được kết quả là mua hay không mua. Phần ở giữa, tức điều diễn ra trong đầu khách, là phần phải tìm hiểu.\n\n## 2. Bốn nhóm yếu tố\n\n### Văn hóa\n\n**Nền văn hóa** là giá trị và thói quen học được từ nhỏ. **Nhánh văn hóa** gồm nhóm vùng miền, tôn giáo, thế hệ. **Tầng lớp xã hội** hình thành từ nghề nghiệp, học vấn, thu nhập. Văn hóa giải thích vì sao quà Tết phải có màu đỏ, và vì sao vị ngọt bán tốt ở nơi này nhưng không ở nơi khác.\n\n### Xã hội\n\n**Nhóm tham khảo** là những người ta lấy làm chuẩn: bạn bè, đồng nghiệp, người nổi tiếng. **Gia đình** là đơn vị mua quan trọng, và người dùng chưa chắc là người mua: trẻ em đòi sữa, mẹ chọn hãng, bố trả tiền. **Vai trò và địa vị** cũng ảnh hưởng đến thứ ta chọn để thể hiện.\n\n### Cá nhân\n\nTuổi, giai đoạn sống, nghề nghiệp, thu nhập, lối sống, cá tính. Một sinh viên và một người vừa có con nhỏ có cùng thu nhập nhưng giỏ hàng khác hẳn.\n\n### Tâm lý\n\n- **Động cơ:** nhu cầu đủ mạnh để hành động. Tháp Maslow xếp từ sinh lý, an toàn, xã hội, được tôn trọng đến tự thể hiện. Đây là khung gợi ý, không phải thứ tự bắt buộc với mọi người.\n- **Nhận thức:** người ta chỉ chú ý một phần nhỏ quảng cáo, hiểu theo ý mình và nhớ có chọn lọc.\n- **Học hỏi:** trải nghiệm tốt làm tăng khả năng mua lại.\n- **Niềm tin và thái độ:** hình thành lâu và khó đổi.\n\n> [!EXAMPLE] Ví dụ 1: Giải thích hai đôi giày\n> **An** chọn đôi 3 triệu đồng: chơi bóng rổ, bạn cùng đội đều dùng hãng đó (xã hội), coi giày là cách thể hiện mình (tâm lý).\n> **Bình** chọn đôi 400 nghìn đồng: đi làm bằng xe máy, giày nhanh hỏng (cá nhân), nhà có thói quen mua đồ bền, giá phải chăng (văn hóa gia đình), từng mua hàng hiệu bị giả (học hỏi).\n> **Hàm ý:** dùng tuổi và thu nhập để đoán hành vi là chưa đủ. Thông điệp cho An nên nói về hiệu năng và cộng đồng. Thông điệp cho Bình nên nói về độ bền và cam kết hàng thật.\n\n> [!TIP] Góc nhìn Việt Nam: nhóm tham khảo nằm trong điện thoại\n> Theo DataReportal (báo cáo Digital 2027, tháng 10/2026), Việt Nam có 89,1 triệu người dùng internet, tương đương 87,1% dân số, và quảng cáo trên Facebook có thể tiếp cận 77,6 triệu tài khoản, YouTube 63,9 triệu.\n> Đánh giá của người lạ, người sáng tạo nội dung và hội nhóm nay đóng vai trò mà trước đây chỉ có hàng xóm, bạn bè. Lưu ý: số tài khoản không bằng số người, vì một người có thể có nhiều tài khoản.\n> Nguồn: [DataReportal, Digital 2027 Vietnam](https://datareportal.com/reports/digital-2027-vietnam).\n\n## 3. Bốn loại hành vi mua\n\n| | Thương hiệu khác biệt nhiều | Thương hiệu khác biệt ít |\n| :--- | :--- | :--- |\n| **Tham gia cao** | Mua phức tạp: laptop, xe | Mua giảm bất hòa: nệm, bảo hiểm |\n| **Tham gia thấp** | Mua tìm sự đa dạng: bánh kẹo | Mua theo thói quen: muối, đường |\n\nMỗi loại cần cách làm khác nhau. Với mua phức tạp, hãy cung cấp thông tin so sánh. Với mua theo thói quen, hãy có mặt đúng chỗ trên kệ và dễ nhận ra.\n\n## 4. Công cụ số để hiểu khách hàng\n\nBạn không cần ngân sách lớn để bắt đầu:\n\n- **Google Trends** cho biết mức quan tâm tương đối theo thời gian và khu vực.\n- **Đánh giá trên sàn** cho biết khách khen, chê bằng chính lời của họ.\n- **Khảo sát trực tuyến** cho câu trả lời có cấu trúc. Nhớ xin đồng ý và chỉ hỏi điều cần thiết.\n\n## Tự kiểm tra trước khi sang bài sau\n\nKhách mua bảo hiểm sức khỏe: cân nhắc rất lâu nhưng thấy các gói na ná nhau. Đây là loại hành vi mua nào, và sau khi bán cần làm gì?\n\n*Đáp án: mua giảm bất hòa. Sau khi bán, nên liên hệ hướng dẫn quyền lợi để khách yên tâm rằng mình chọn đúng.*",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i02_art2",
      "moduleId": "mkt_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Năm bước mua hàng và người tiêu dùng có đạo đức",
      "summary": "Vẽ hành trình mua năm bước, chọn hành động marketing cho từng bước, hiểu tiêu dùng có đạo đức.",
      "contentText": "> Câu hỏi của bài: **khách bỏ hàng vào giỏ rồi biến mất. Họ đang kẹt ở bước nào?**\n\nHọc xong bài này, bạn chẩn đoán được khách hàng dừng ở đâu trong hành trình mua và đề xuất cách xử lý *(CLO3, CLO4, CLO6)*.\n\n## 1. Năm bước ra quyết định\n\n1. **Nhận ra nhu cầu:** có khoảng cách giữa hiện tại và mong muốn.\n2. **Tìm thông tin:** từ kinh nghiệm bản thân, người quen, quảng cáo, đánh giá trực tuyến.\n3. **Đánh giá các lựa chọn:** so theo các tiêu chí riêng.\n4. **Quyết định mua:** có thể đổi ý vì ý kiến người khác hoặc tình huống bất ngờ như phí vận chuyển.\n5. **Hành vi sau mua:** so sánh kỳ vọng $E$ với trải nghiệm thực $P$.\n\nKết quả của bước 5:\n\n- $P < E$: không hài lòng.\n- $P = E$: hài lòng.\n- $P > E$: vượt mong đợi, dễ quay lại và giới thiệu.\n\nVì vậy hứa quá mức trong quảng cáo rất nguy hiểm: nó đẩy $E$ lên và làm khách thất vọng ngay cả khi sản phẩm khá tốt.\n\n**Bất hòa sau mua** là cảm giác băn khoăn \"mình chọn đúng chưa\". Nó mạnh nhất với món đắt tiền, khó đổi trả.\n\nKhông phải lần mua nào cũng đủ năm bước. Mua chai nước, khách có thể đi thẳng từ bước 1 đến bước 4.\n\n## 2. Mô hình cho điểm khi so sánh\n\n> [!EXAMPLE] Ví dụ 1: Vì sao khách không chọn sản phẩm điểm cao nhất về pin?\n> Minh chọn laptop, chấm từ 1 đến 10. Trọng số: giá 0,4; pin 0,2; trọng lượng 0,4.\n> **Máy X** (giá 6, pin 9, nhẹ 6): $0{,}4 \\times 6 + 0{,}2 \\times 9 + 0{,}4 \\times 6 = 6{,}6$.\n> **Máy Y** (giá 8, pin 6, nhẹ 7): $3{,}2 + 1{,}2 + 2{,}8 = 7{,}2$.\n> **Kết quả:** Minh chọn Y, dù pin kém hơn nhiều.\n> **Nếu bạn bán máy X, có ba hướng:** cải thiện tiêu chí khách coi trọng (nhẹ hơn), làm khách coi trọng pin hơn (\"học cả ngày không cần sạc\"), hoặc đưa thêm tiêu chí mới mà mình mạnh (bảo hành tận nơi).\n\n## 3. Chẩn đoán điểm rơi\n\n> [!EXAMPLE] Ví dụ 2: Cửa hàng giày trực tuyến mất khách ở đâu?\n> Trong một tháng: 10.000 lượt xem sản phẩm, 800 lượt thêm vào giỏ, 200 đơn hoàn tất, 60 đơn có phàn nàn về kích cỡ.\n> **Xem đến thêm giỏ:** 8%. **Thêm giỏ đến mua:** 25%. **Tỷ lệ phàn nàn:** 30% số đơn.\n> **Đọc kết quả:** ba phần tư người đã chọn hàng bỏ đi ở bước 4. Kiểm tra phí vận chuyển hiện muộn, bắt đăng ký tài khoản, thiếu cách thanh toán quen dùng.\n> **Bước 5 cũng có vấn đề:** bảng cỡ giày sai làm $P < E$. Sửa bảng cỡ rẻ hơn nhiều so với tìm khách mới.\n> **Lưu ý:** số liệu cho biết khách rơi **ở đâu**, chưa cho biết **vì sao**. Muốn biết lý do, hãy hỏi trực tiếp 10 khách đã bỏ giỏ.\n\n| Bước | Hành động marketing phù hợp |\n| :--- | :--- |\n| Nhận ra nhu cầu | Nội dung nêu vấn đề, nhắc theo mùa |\n| Tìm thông tin | Bài hướng dẫn, đánh giá thật, dễ tìm trên công cụ tìm kiếm |\n| Đánh giá | Bảng so sánh trung thực, dùng thử |\n| Quyết định | Hiện đủ phí, thanh toán nhanh, đổi trả rõ |\n| Sau mua | Hướng dẫn sử dụng, hỏi thăm, xử lý khiếu nại |\n\n## 4. Tiêu dùng có đạo đức\n\n**Người tiêu dùng có đạo đức** cân nhắc tác động đến môi trường, người lao động, động vật khi mua. Tuy nhiên có **khoảng cách giữa ý định và hành động**: nhiều người nói sẵn lòng trả thêm cho hàng xanh nhưng khi mua vẫn chọn rẻ hơn. Doanh nghiệp giúp thu hẹp khoảng cách bằng cách làm cho lựa chọn tốt trở nên dễ, rẻ và đáng tin.\n\nPhía người mua cũng có trách nhiệm: không trả hàng sau khi đã dùng, không viết đánh giá sai để ép hoàn tiền, không mua hàng giả.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Dừng quy trình ở bước mua.** Hành vi sau mua là bước thứ năm.\n> **Nhầm mua phức tạp với mua giảm bất hòa.** Cả hai tham gia cao, khác nhau ở mức khác biệt giữa các thương hiệu.\n> **Nhầm mua theo thói quen với trung thành.** Mua muối cùng một hãng có thể chỉ vì tiện tay.\n\n## Tự kiểm tra cuối chương\n\nKhách mua máy ảnh 20 triệu đồng rồi liên tục tìm đọc bài khen chiếc máy đó. Hiện tượng này là gì, cửa hàng nên làm gì?\n\n*Đáp án: khách đang tự giảm bất hòa sau mua. Cửa hàng nên gửi hướng dẫn chụp ảnh, nhắc chính sách bảo hành.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Marketing](https://openstax.org/details/books/principles-marketing), phần hành vi người tiêu dùng.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i02_fc",
      "moduleId": "mkt_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Hành vi Người tiêu dùng B2C (6 thẻ)",
      "summary": "Ôn nhanh 4 nhóm yếu tố, quy trình 5 bước và 4 loại hành vi mua.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mkt_fc2_1",
            "front": "4 nhóm yếu tố ảnh hưởng hành vi mua B2C",
            "back": "Văn hóa (Cultural), Xã hội (Social), Cá nhân (Personal), Tâm lý (Psychological)."
          },
          {
            "id": "mkt_fc2_2",
            "front": "5 bước trong quy trình ra quyết định mua B2C",
            "back": "1. Nhận diện nhu cầu → 2. Tìm kiếm thông tin → 3. Đánh giá phương án → 4. Quyết định mua → 5. Hành vi sau mua."
          },
          {
            "id": "mkt_fc2_3",
            "front": "Bất hòa nhận thức sau mua (Cognitive Dissonance)",
            "back": "Cảm giác băn khoăn, hối tiếc sau khi mua một sản phẩm giá trị cao do lo ngại bỏ lỡ ưu điểm của phương án khác."
          },
          {
            "id": "mkt_fc2_4",
            "front": "Hành vi mua tìm kiếm sự đa dạng (Variety-Seeking)",
            "back": "Mức độ tham gia thấp nhưng khác biệt giữa các thương hiệu lớn (ví dụ: đổi vị trà sữa, bánh snack vì muốn thử mới)."
          },
          {
            "id": "mkt_fc2_5",
            "front": "Nguồn thông tin nào có độ tin cậy cao nhất với người mua?",
            "back": "Nguồn thông tin Cá nhân (gia đình, bạn bè, người quen đã sử dụng thực tế)."
          },
          {
            "id": "mkt_fc2_6",
            "front": "Tháp nhu cầu Maslow gồm 5 bậc nào?",
            "back": "Sinh lý → An toàn → Xã hội (thuộc về) → Được tôn trọng → Tự khẳng định bản thân."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i02_quiz",
      "moduleId": "mkt_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Hành vi Người tiêu dùng (7 câu • 12 phút)",
      "summary": "Đánh giá kiến thức về động cơ, quy trình mua 5 bước và loại hành vi mua.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "mkt_q2_1",
            "type": "SINGLE_CHOICE",
            "content": "Một khách hàng mua muối ăn hàng ngày ở siêu thị mà hầu như không cân nhắc thương hiệu. Đây là loại hành vi mua nào?",
            "options": [
              {
                "id": "a",
                "text": "Hành vi mua phức tạp (Complex)"
              },
              {
                "id": "d",
                "text": "Hành vi mua tìm kiếm sự đa dạng"
              },
              {
                "id": "c",
                "text": "Hành vi mua giảm thiểu bất hòa"
              },
              {
                "id": "b",
                "text": "Hành vi mua theo thói quen (Habitual)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Sản phẩm giá rẻ, mua thường xuyên, ít khác biệt giữa các hãng thuộc Hành vi mua theo thói quen (Habitual).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mkt_q2_2",
            "type": "SINGLE_CHOICE",
            "content": "Để giảm thiểu \"Bất hòa nhận thức sau mua\" (Cognitive Dissonance) cho khách hàng mua ô tô, doanh nghiệp nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Ngừng liên lạc ngay sau khi giao xe để tiết kiệm chi phí"
              },
              {
                "id": "b",
                "text": "Gửi email chúc mừng, hướng dẫn sử dụng, chính sách bảo hành rõ ràng và chăm sóc hậu mãi"
              },
              {
                "id": "c",
                "text": "Tăng giá phụ kiện ngay lập tức"
              },
              {
                "id": "d",
                "text": "Ẩn toàn bộ đánh giá của khách hàng cũ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Truyền thông trấn an và dịch vụ hậu mãi giúp củng cố niềm tin rằng khách hàng đã chọn đúng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mkt_q2_3",
            "type": "SINGLE_CHOICE",
            "content": "Yếu tố \"Nhóm tham khảo\" (Reference Groups — như bạn bè, cộng đồng mạng, KOLs) thuộc nhóm yếu tố ảnh hưởng nào?",
            "options": [
              {
                "id": "a",
                "text": "Yếu tố Tâm lý"
              },
              {
                "id": "b",
                "text": "Yếu tố Cá nhân"
              },
              {
                "id": "c",
                "text": "Yếu tố Xã hội (Social)"
              },
              {
                "id": "d",
                "text": "Yếu tố Pháp lý"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nhóm tham khảo, gia đình, vai trò và địa vị nằm trong nhóm yếu tố Xã hội.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mkt_q2_4",
            "type": "SINGLE_CHOICE",
            "content": "Bước thứ 3 trong quy trình ra quyết định mua hàng của người tiêu dùng là gì?",
            "options": [
              {
                "id": "b",
                "text": "Đánh giá các phương án thay thế (Evaluation of Alternatives)"
              },
              {
                "id": "c",
                "text": "Hành vi sau mua"
              },
              {
                "id": "a",
                "text": "Tìm kiếm thông tin"
              },
              {
                "id": "d",
                "text": "Nhận diện nhu cầu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Thứ tự chuẩn: 1. Nhận diện nhu cầu → 2. Tìm kiếm thông tin → 3. Đánh giá phương án → 4. Quyết định mua → 5. Hành vi sau mua.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mkt_q2_5",
            "type": "SINGLE_CHOICE",
            "content": "Khi hiệu suất thực tế của sản phẩm ($P$) vượt xa kỳ vọng ban đầu của khách hàng ($E$), trạng thái tâm lý xảy ra là gì?",
            "options": [
              {
                "id": "b",
                "text": "Thích thú / Vượt mong đợi (Customer Delight)"
              },
              {
                "id": "a",
                "text": "Bất hòa nhận thức"
              },
              {
                "id": "d",
                "text": "Từ chối mua lại"
              },
              {
                "id": "c",
                "text": "Trung lập"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "P > E tạo ra Customer Delight — động lực mạnh nhất tạo lòng trung thành và truyền miệng tích cực.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mkt_q2_6",
            "type": "SINGLE_CHOICE",
            "content": "Người tiêu dùng mua một loại bánh quy mới chỉ vì muốn đổi vị dù loại cũ vẫn ngon. Đây là hành vi nào?",
            "options": [
              {
                "id": "d",
                "text": "Mua theo chỉ định tổ chức"
              },
              {
                "id": "c",
                "text": "Mua giảm thiểu bất hòa"
              },
              {
                "id": "b",
                "text": "Mua phức tạp"
              },
              {
                "id": "a",
                "text": "Mua tìm kiếm sự đa dạng (Variety-Seeking)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đổi thương hiệu không vì không hài lòng mà vì muốn trải nghiệm sự mới mẻ là Variety-Seeking.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mkt_q2_7",
            "type": "SINGLE_CHOICE",
            "content": "Cửa hàng trực tuyến có 5.000 lượt xem, 500 lượt thêm vào giỏ, 50 đơn hoàn tất. Nên kiểm tra khâu nào trước?",
            "options": [
              {
                "id": "d",
                "text": "Không cần sửa vì đã có đơn hàng"
              },
              {
                "id": "c",
                "text": "Khâu bảo hành sau bán"
              },
              {
                "id": "a",
                "text": "Khâu thanh toán, vì 90% người đã thêm vào giỏ không hoàn tất"
              },
              {
                "id": "b",
                "text": "Khâu quảng cáo, vì lượt xem quá ít"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Từ giỏ hàng đến đơn chỉ đạt 10%. Người thêm vào giỏ đã quan tâm, nên sửa phí, cách thanh toán, bước đăng ký thường hiệu quả hơn tìm thêm lượt xem.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=peiwGrQMsz8",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i03_art",
      "moduleId": "mkt_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Bán cho doanh nghiệp khác bán cho cá nhân thế nào?",
      "summary": "Phân biệt B2B với B2C, ba tình huống mua và các vai trò trong trung tâm mua hàng.",
      "contentText": "> Câu hỏi của bài: **người dùng phần mềm rất thích sản phẩm của bạn, vì sao hợp đồng vẫn không được ký?**\n\nHọc xong bài này, bạn phân tích được đặc điểm thị trường B2B và lập được sơ đồ những người tham gia quyết định mua *(CLO1, CLO3)*.\n\n## 1. Thị trường doanh nghiệp\n\n**Thị trường B2B** gồm các tổ chức mua hàng để sản xuất, bán lại hoặc vận hành. Có bốn nhóm người mua: nhà sản xuất, nhà bán lại, cơ quan nhà nước và tổ chức phi lợi nhuận như bệnh viện, trường học.\n\n| Tiêu chí | B2C | B2B |\n| :--- | :--- | :--- |\n| Số khách hàng | Rất nhiều | Ít |\n| Giá trị mỗi đơn | Nhỏ | Lớn |\n| Người quyết định | Một người hoặc gia đình | Nhiều người, nhiều phòng ban |\n| Thời gian mua | Phút đến tuần | Tuần đến năm |\n| Lý do chính | Cả cảm xúc lẫn lý trí | Hiệu quả, rủi ro, chi phí tổng thể |\n\nNgười mua B2B vẫn là con người. Nỗi sợ \"chọn sai thì mình chịu trách nhiệm\" ảnh hưởng rất lớn đến quyết định của họ.\n\n## 2. Cầu phái sinh\n\nNhu cầu của doanh nghiệp bắt nguồn từ nhu cầu của người tiêu dùng cuối. Người dân mua ít nhà thì công ty xây dựng mua ít xi măng, và nhà máy xi măng mua ít than. Biến động thường **khuếch đại** khi đi ngược lên chuỗi.\n\n> [!EXAMPLE] Ví dụ 1: Vì sao cầu máy móc biến động mạnh hơn cầu sản phẩm?\n> Xưởng may có 100 máy, mỗi máy làm 1.000 áo mỗi năm. Mỗi năm thay 10 máy cũ.\n> **Năm bình thường:** cầu 100.000 áo, mua 10 máy.\n> **Cầu áo tăng 10%, lên 110.000:** cần 110 máy, mua $10 + 10 = 20$ máy. Cầu máy tăng 100%.\n> **Cầu áo giảm 10%, còn 90.000:** chỉ cần 90 máy, không mua máy nào. Cầu máy giảm 100%.\n> **Bài học:** công ty bán máy may phải theo dõi thị trường quần áo, không chỉ theo dõi khách hàng trực tiếp của mình.\n\n## 3. Ba tình huống mua\n\n- **Mua lặp lại nguyên trạng:** đặt lại như cũ. Nhà cung cấp hiện tại nên giữ mọi thứ trơn tru.\n- **Mua lặp lại có điều chỉnh:** đổi thông số, giá, điều kiện. Đây là cơ hội của nhà cung cấp mới.\n- **Mua mới:** lần đầu mua, rủi ro cao, nhiều người tham gia, cần nhiều thông tin nhất.\n\n## 4. Trung tâm mua hàng\n\n**Trung tâm mua hàng** là tất cả những người tham gia vào quyết định, không phải một phòng ban cố định:\n\n| Vai trò | Quan tâm đến | Bạn nên đưa gì? |\n| :--- | :--- | :--- |\n| Người sử dụng | Dễ dùng, đỡ việc | Buổi dùng thử |\n| Người ảnh hưởng | Thông số, bảo mật | Tài liệu kỹ thuật |\n| Người mua | Giá, điều khoản | Báo giá rõ, so sánh chi phí |\n| Người quyết định | Kết quả, rủi ro | Bản tóm tắt một trang, khách hàng tương tự |\n| Người gác cổng | Lọc thông tin | Yêu cầu ngắn gọn, đúng hẹn |\n\n> [!EXAMPLE] Ví dụ 2: Hợp đồng phần mềm chấm công bị treo\n> Bạn chào phần mềm cho công ty 300 nhân viên. Phòng nhân sự rất thích, nhưng hai tháng chưa ký.\n> **Lập bản đồ:** nhân sự là người sử dụng. Trưởng phòng công nghệ là người ảnh hưởng, lo về an toàn dữ liệu. Kế toán trưởng là người mua. Giám đốc là người quyết định.\n> **Phát hiện:** bạn mới chỉ nói chuyện với nhân sự. Phòng công nghệ chưa nhận được tài liệu bảo mật nào.\n> **Việc cần làm:** gửi tài liệu bảo mật, hẹn buổi kỹ thuật, nhờ nhân sự tính số giờ tiết kiệm để đưa cho giám đốc.\n> **Con số cho giám đốc:** tiết kiệm 40 giờ mỗi tháng, mỗi giờ 80 nghìn đồng là 3,2 triệu đồng, so với phí 2,5 triệu đồng.\n\n## 5. Cơ hội của thị trường B2B\n\nÍt khách nhưng mỗi khách lớn, quan hệ bền, chi phí chuyển đổi cao nên khách khó rời đi. Bù lại, mất một khách lớn có thể mất phần lớn doanh thu. Vì vậy nên tránh để một khách hàng chiếm quá nhiều doanh thu.\n\n> [!TIP] Góc nhìn Việt Nam: mỗi doanh nghiệp mới là một khách hàng B2B tiềm năng\n> Theo Cục Thống kê, năm 2025 cả nước có 297,5 nghìn doanh nghiệp thành lập mới và quay trở lại hoạt động, trong khi 227,2 nghìn doanh nghiệp rút lui khỏi thị trường.\n> Với công ty bán phần mềm kế toán, chữ ký số hay dịch vụ thiết kế, đây là dòng khách mới liên tục. Con số rút lui nhắc ta một điều khác: phải đánh giá khả năng thanh toán trước khi cho khách nợ.\n> Nguồn: [Cục Thống kê, báo cáo năm 2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).\n\n## Tự kiểm tra trước khi sang bài sau\n\nTrường đại học đang dùng dịch vụ in ấn của một công ty, nay muốn thêm yêu cầu giấy tái chế và giao trong ngày. Đây là tình huống mua nào?\n\n*Đáp án: mua lặp lại có điều chỉnh. Nhà cung cấp mới có cơ hội chen vào.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i03_art2",
      "moduleId": "mkt_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Tám giai đoạn mua hàng và chăm sóc khách doanh nghiệp",
      "summary": "Đi qua quy trình mua B2B, tiếp cận khách trên kênh số, CRM và đạo đức mua sắm.",
      "contentText": "> Câu hỏi của bài: **khi khách doanh nghiệp gửi yêu cầu báo giá, có phải cuộc đua mới bắt đầu?**\n\nHọc xong bài này, bạn chọn được hoạt động marketing cho từng giai đoạn mua B2B và xử lý được tình huống đạo đức thường gặp *(CLO3, CLO5, CLO6)*.\n\n## 1. Điều gì ảnh hưởng đến người mua doanh nghiệp?\n\n- **Bên ngoài:** kinh tế, công nghệ, luật pháp, cạnh tranh.\n- **Bên trong tổ chức:** mục tiêu, quy trình, ngân sách.\n- **Quan hệ giữa các cá nhân:** ai có quyền, ai có uy tín, ai mâu thuẫn với ai.\n- **Cá nhân:** tuổi, kinh nghiệm, mức độ ngại rủi ro.\n- **Điều kiện, tình huống:** gấp hay không, mùa vụ, sự cố.\n\n## 2. Tám giai đoạn mua hàng\n\n1. Nhận ra vấn đề.\n2. Mô tả nhu cầu chung.\n3. Xác định thông số kỹ thuật.\n4. Tìm nhà cung cấp.\n5. Yêu cầu chào hàng.\n6. Chọn nhà cung cấp.\n7. Lập đơn đặt hàng chi tiết.\n8. Đánh giá kết quả.\n\nMua mới đi qua cả tám. Mua lặp lại nguyên trạng thường chỉ còn bước 7 và 8.\n\nNhà cung cấp giỏi có mặt từ **giai đoạn 1 đến 3**, khi tiêu chí còn đang hình thành. Đến giai đoạn 5, người viết ra tiêu chí thường đã có sẵn một nhà cung cấp trong đầu. Vậy câu trả lời cho câu hỏi đầu bài là: cuộc đua đã bắt đầu từ lâu.\n\n> [!EXAMPLE] Ví dụ 1: Chấm điểm nhà cung cấp\n> Công ty chọn đơn vị vận chuyển. Trọng số: đúng hẹn 50%, giá 30%, xử lý sự cố 20%. Thang 10.\n> **Đơn vị A** (7, 9, 6): $3{,}5 + 2{,}7 + 1{,}2 = 7{,}4$.\n> **Đơn vị B** (9, 6, 8): $4{,}5 + 1{,}8 + 1{,}6 = 7{,}9$.\n> **Kết quả:** chọn B dù giá cao hơn.\n> **Nếu bạn là A:** giảm giá thêm chỉ nâng tối đa 0,3 điểm. Cải thiện tỷ lệ đúng hẹn từ 7 lên 9 nâng 1 điểm. Hãy sửa điều khách coi trọng nhất.\n\n## 3. Tiếp cận khách doanh nghiệp trên kênh số\n\n- **Nội dung chuyên môn:** bài hướng dẫn, báo cáo ngành, bảng tính mẫu.\n- **LinkedIn, hội thảo trực tuyến:** tiếp cận người ảnh hưởng và người quyết định.\n- **Tìm kiếm:** người mua B2B thường tự tìm hiểu trước khi gọi điện.\n- **Câu chuyện khách hàng:** một ví dụ tương tự về quy mô và ngành thuyết phục hơn mười lời khen.\n\n**Mua sắm điện tử** giúp doanh nghiệp đặt hàng, đấu thầu trực tuyến, giảm giấy tờ và minh bạch hơn. Với nhà cung cấp, nó đòi hỏi dữ liệu sản phẩm chuẩn và phản hồi nhanh.\n\n## 4. CRM trong B2B\n\nCRM ghi lại mọi lần tiếp xúc, để cả công ty cùng biết khách đang ở giai đoạn nào.\n\n> [!EXAMPLE] Ví dụ 2: Dự báo doanh thu từ danh sách cơ hội\n> Một công ty phần mềm có ba cơ hội trong quý. Mới liên hệ: 200 triệu đồng, xác suất 10%. Đã gửi báo giá: 150 triệu, 40%. Đang đàm phán: 100 triệu, 80%.\n> **Doanh thu kỳ vọng:** $200 \\times 0{,}1 + 150 \\times 0{,}4 + 100 \\times 0{,}8 = 20 + 60 + 80 = 160$ triệu đồng.\n> **Đọc kết quả:** tổng giá trị là 450 triệu, nhưng kế hoạch chi tiêu nên dựa vào khoảng 160 triệu.\n> **Điều kiện:** xác suất phải lấy từ kết quả các quý trước. Tự cho 80% vì \"khách có vẻ thích\" là tự lừa mình.\n\n## 5. Đạo đức trong marketing B2B\n\nHợp đồng lớn và quan hệ cá nhân gần gũi tạo ra rủi ro riêng:\n\n- **Hoa hồng ngầm, hối lộ** cho người mua. Vi phạm pháp luật, có thể bị xử lý hình sự.\n- **Xung đột lợi ích:** người mua có cổ phần ở nhà cung cấp mà không khai báo.\n- **Hứa quá khả năng** để có hợp đồng.\n- **Tiết lộ giá của đối thủ** đã được gửi trong hồ sơ kín.\n\nQuà tặng có thể chấp nhận hay không tùy vào quy định của hai bên, giá trị và thời điểm. Nguyên tắc an toàn: công khai, giá trị nhỏ, không gắn với quyết định mua.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm người mua với người quyết định.** Phòng thu mua đàm phán, nhưng người duyệt ngân sách có thể là giám đốc.\n> **Cho rằng B2B chỉ dựa vào lý trí.** Uy tín và nỗi sợ rủi ro cá nhân rất quan trọng.\n> **Bỏ quên giai đoạn 8.** Đánh giá sau mua quyết định hợp đồng năm sau.\n\n## Tự kiểm tra cuối chương\n\nMột khách hàng doanh nghiệp đang ở bước xác định thông số kỹ thuật. Nên gửi gì: mã giảm giá, tài liệu so sánh kỹ thuật, hay hợp đồng mẫu?\n\n*Đáp án: tài liệu so sánh kỹ thuật và mời trao đổi với chuyên gia. Giá và hợp đồng thuộc các bước sau.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Marketing](https://openstax.org/details/books/principles-marketing), phần thị trường doanh nghiệp và hành vi mua.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i03_fc",
      "moduleId": "mkt_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Hành vi Mua hàng B2B (6 thẻ)",
      "summary": "Ôn nhanh cầu phái sinh, 3 tình huống mua và 5 vai trò Buying Center.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mkt_fc3_1",
            "front": "Cầu phái sinh (Derived Demand) trong B2B là gì?",
            "back": "Nhu cầu mua nguyên vật liệu/máy móc của doanh nghiệp bắt nguồn từ nhu cầu tiêu dùng cuối cùng (B2C) đối với thành phẩm."
          },
          {
            "id": "mkt_fc3_2",
            "front": "3 tình huống mua hàng B2B",
            "back": "Mua lặp lại thẳng (Straight Rebuy), Mua lặp lại có điều chỉnh (Modified Rebuy), Mua mới (New Task)."
          },
          {
            "id": "mkt_fc3_3",
            "front": "Người gác cổng (Gatekeeper) trong Buying Center",
            "back": "Người kiểm soát luồng thông tin và quyền tiếp cận giữa nhà cung cấp với các thành viên khác trong trung tâm mua sắm."
          },
          {
            "id": "mkt_fc3_4",
            "front": "Người ảnh hưởng (Influencer) trong Buying Center",
            "back": "Thường là kỹ sư, chuyên gia kỹ thuật giúp định hình thông số sản phẩm và tiêu chí đánh giá nhà cung cấp."
          },
          {
            "id": "mkt_fc3_5",
            "front": "RFP / RFQ trong quy trình mua B2B là gì?",
            "back": "Request for Proposal (Yêu cầu đề xuất giải pháp) / Request for Quotation (Yêu cầu báo giá) gửi đến các nhà cung cấp tiềm năng."
          },
          {
            "id": "mkt_fc3_6",
            "front": "Lợi ích chính của Mua sắm điện tử (e-Procurement)",
            "back": "Giảm chi phí giao dịch, rút ngắn thời gian đặt hàng, tăng tính minh bạch và tự động hóa các đơn Straight Rebuy."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i03_quiz",
      "moduleId": "mkt_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Hành vi Mua hàng B2B (8 câu • 14 phút)",
      "summary": "Kiểm tra kiến thức về đặc điểm B2B, Buying Center và quy trình 8 bước.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "mkt_q3_1",
            "type": "SINGLE_CHOICE",
            "content": "Nhu cầu mua thép của hãng sản xuất ô tô tăng lên do người dân mua nhiều xe hơn. Đặc điểm này của thị trường B2B gọi là gì?",
            "options": [
              {
                "id": "c",
                "text": "Cầu ngẫu nhiên"
              },
              {
                "id": "a",
                "text": "Cầu phái sinh (Derived Demand)"
              },
              {
                "id": "b",
                "text": "Cầu co giãn hoàn toàn"
              },
              {
                "id": "d",
                "text": "Cầu cảm tính"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cầu B2B bắt nguồn (phái sinh) từ nhu cầu của người tiêu dùng cuối cùng đối với sản phẩm đầu ra.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mkt_q3_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong Trung tâm Mua sắm (Buying Center), kỹ sư IT lập danh sách yêu cầu cấu hình máy chủ đóng vai trò nào?",
            "options": [
              {
                "id": "d",
                "text": "Khách hàng cá nhân"
              },
              {
                "id": "a",
                "text": "Người gác cổng (Gatekeeper)"
              },
              {
                "id": "c",
                "text": "Người mua hàng (Buyer)"
              },
              {
                "id": "b",
                "text": "Người ảnh hưởng (Influencer)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chuyên gia kỹ thuật xây dựng thông số tiêu chuẩn đóng vai trò Influencer.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mkt_q3_3",
            "type": "SINGLE_CHOICE",
            "content": "Một nhà máy đặt mua lại đúng loại mực in công nghiệp từ nhà cung cấp quen thuộc với giá và điều khoản không đổi. Đây là tình huống nào?",
            "options": [
              {
                "id": "c",
                "text": "Mua lặp lại thẳng (Straight Rebuy)"
              },
              {
                "id": "d",
                "text": "Đấu thầu quốc tế"
              },
              {
                "id": "b",
                "text": "Mua lặp lại có điều chỉnh (Modified Rebuy)"
              },
              {
                "id": "a",
                "text": "Mua mới (New Task)"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đặt lại thường xuyên không thay đổi thông số hay điều khoản là Straight Rebuy.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mkt_q3_4",
            "type": "SINGLE_CHOICE",
            "content": "Bước cuối cùng (Bước 8) trong quy trình mua hàng doanh nghiệp B2B là gì?",
            "options": [
              {
                "id": "d",
                "text": "Tìm kiếm nhà cung cấp"
              },
              {
                "id": "a",
                "text": "Yêu cầu chào giá (RFP)"
              },
              {
                "id": "c",
                "text": "Đánh giá hiệu suất nhà cung cấp (Performance Review)"
              },
              {
                "id": "b",
                "text": "Ký kết đơn đặt hàng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Sau khi giao nhận, doanh nghiệp đánh giá hiệu suất nhà cung cấp để quyết định tiếp tục, điều chỉnh hay chấm dứt hợp tác.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mkt_q3_5",
            "type": "SINGLE_CHOICE",
            "content": "Tình huống mua B2B nào đòi hỏi đội ngũ Marketing cung cấp nhiều thông tin tư vấn, demo và bằng chứng tin cậy nhất?",
            "options": [
              {
                "id": "c",
                "text": "Mua văn phòng phẩm định kỳ"
              },
              {
                "id": "a",
                "text": "Mua mới (New Task)"
              },
              {
                "id": "d",
                "text": "Đặt hàng tự động qua API"
              },
              {
                "id": "b",
                "text": "Mua lặp lại thẳng (Straight Rebuy)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "New Task có mức độ rủi ro và chi phí cao nhất nên người mua cần nhiều thông tin tư vấn chuyên sâu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mkt_q3_6",
            "type": "SINGLE_CHOICE",
            "content": "Trợ lý giám đốc lọc email chào hàng và quyết định nhà cung cấp nào được hẹn gặp Giám đốc đóng vai trò gì trong Buying Center?",
            "options": [
              {
                "id": "c",
                "text": "Người sử dụng (User)"
              },
              {
                "id": "b",
                "text": "Người gác cổng (Gatekeeper)"
              },
              {
                "id": "d",
                "text": "Nhà đầu tư"
              },
              {
                "id": "a",
                "text": "Người quyết định (Decider)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Gatekeeper kiểm soát thông tin và lịch hẹn tiếp cận người ra quyết định.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mkt_q3_7",
            "type": "SINGLE_CHOICE",
            "content": "Nhân viên sử dụng rất thích phần mềm của bạn nhưng trưởng phòng công nghệ lo rò rỉ dữ liệu, hợp đồng bị dừng. Việc nên làm trước là:",
            "options": [
              {
                "id": "c",
                "text": "Tổ chức thêm buổi dùng thử cho nhân viên"
              },
              {
                "id": "d",
                "text": "Gửi quà cho trợ lý giám đốc"
              },
              {
                "id": "a",
                "text": "Cung cấp tài liệu bảo mật và hẹn buổi trao đổi kỹ thuật với trưởng phòng công nghệ"
              },
              {
                "id": "b",
                "text": "Giảm giá 20% cho phòng kế toán"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Rào cản nằm ở người ảnh hưởng và vấn đề là bảo mật. Các cách còn lại hoặc sai người, hoặc sai vấn đề, hoặc có rủi ro đạo đức.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mkt_q3_8",
            "type": "SINGLE_CHOICE",
            "content": "Người phụ trách mua hàng của khách gợi ý bạn \"bồi dưỡng riêng\" 3% giá trị hợp đồng. Cách xử lý đúng là:",
            "options": [
              {
                "id": "d",
                "text": "Cộng 3% vào giá bán rồi chuyển lại"
              },
              {
                "id": "c",
                "text": "Đưa tiền mặt để không để lại dấu vết"
              },
              {
                "id": "b",
                "text": "Đồng ý vì đây là thông lệ"
              },
              {
                "id": "a",
                "text": "Từ chối, báo cáo cấp trên và ghi nhận theo quy định công ty"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hoa hồng ngầm là hành vi trái pháp luật và gây thiệt hại cho cả hai công ty. Cộng vào giá chỉ là cách che giấu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=iGOw39GWDaI",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i04_art",
      "moduleId": "mkt_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Chia thị trường để phục vụ tốt hơn",
      "summary": "Nghiên cứu marketing, tiêu chí phân khúc và cách đánh giá một phân khúc.",
      "contentText": "> Câu hỏi của bài: **\"khách hàng của tôi là tất cả mọi người\" nghe rất tham vọng. Vì sao đó thường là một kế hoạch tồi?**\n\nHọc xong bài này, bạn thực hiện được các bước nghiên cứu cơ bản, phân khúc thị trường và chấm điểm phân khúc *(CLO3, CLO5)*.\n\n## 1. Bắt đầu từ nghiên cứu marketing\n\nTrước khi chia thị trường, cần dữ liệu. Nghiên cứu marketing có năm bước: xác định vấn đề, lập kế hoạch, thu thập dữ liệu, phân tích, báo cáo và ra quyết định.\n\n- **Dữ liệu thứ cấp:** có sẵn, như số liệu của Cục Thống kê, Google Trends, báo cáo ngành. Rẻ và nhanh, nên tìm trước.\n- **Dữ liệu sơ cấp:** tự thu thập qua phỏng vấn, khảo sát, quan sát, thử nghiệm.\n\nBước đầu tiên quan trọng nhất. \"Vì sao doanh số giảm?\" quá rộng. \"Vì sao khách mua lần đầu không quay lại trong 60 ngày?\" thì nghiên cứu được.\n\n## 2. Phân khúc thị trường\n\n**Phân khúc** là chia thị trường thành các nhóm có nhu cầu hoặc hành vi giống nhau, để mỗi nhóm được phục vụ bằng cách phù hợp.\n\n| Cơ sở | Biến số | Ví dụ với cà phê |\n| :--- | :--- | :--- |\n| Địa lý | Vùng, đô thị, khí hậu | Khu văn phòng, khu dân cư |\n| Nhân khẩu | Tuổi, thu nhập, nghề | Sinh viên, nhân viên văn phòng |\n| Tâm lý | Lối sống, giá trị | Yêu thiên nhiên, thích trải nghiệm |\n| Hành vi | Lợi ích tìm kiếm, tần suất, dịp mua | Cần tỉnh táo, cần chỗ ngồi làm việc |\n\nNhóm **hành vi**, nhất là lợi ích tìm kiếm, thường gần với quyết định mua nhất. Nhóm nhân khẩu dễ đo nhất. Thực tế nên kết hợp: dùng hành vi để hiểu, dùng nhân khẩu để tìm ra họ ở đâu.\n\n**Thị trường doanh nghiệp** phân theo ngành, quy mô, cách mua, mức độ gấp. **Thị trường quốc tế** phân theo vị trí, kinh tế, pháp luật, văn hóa, hoặc tìm nhóm khách giống nhau xuyên quốc gia, như người chơi game.\n\n## 3. Một phân khúc tốt cần gì?\n\nNăm yêu cầu: **đo lường được, tiếp cận được, đủ lớn, khác biệt được và khả thi**. Phân khúc \"người dễ tính\" không đạt, vì không đo và không tìm được họ ở đâu.\n\n> [!EXAMPLE] Ví dụ 1: Phân khúc theo lợi ích từ khảo sát\n> Quán cà phê gần trường khảo sát 200 khách, hỏi lý do chính đến quán.\n> **Chỗ ngồi học, ổ điện, wifi:** 90 người, đến 4 lần/tháng, mỗi lần chi 35 nghìn đồng.\n> **Mua mang đi nhanh:** 70 người, 12 lần/tháng, 28 nghìn đồng.\n> **Gặp bạn bè, chụp ảnh:** 40 người, 2 lần/tháng, 60 nghìn đồng.\n> **Doanh thu mỗi tháng:** nhóm 1 là $90 \\times 4 \\times 35 = 12\\,600$; nhóm 2 là $70 \\times 12 \\times 28 = 23\\,520$; nhóm 3 là $40 \\times 2 \\times 60 = 4\\,800$ nghìn đồng.\n> **Phát hiện:** nhóm đông nhất không phải nhóm đem lại nhiều tiền nhất. Nhóm mua mang đi còn không chiếm chỗ.\n> **Lưu ý:** khảo sát tại quán bỏ sót người chưa từng đến. Muốn hiểu họ, phải hỏi ở nơi khác.\n\n## 4. Đánh giá phân khúc\n\nBa câu hỏi: quy mô và tốc độ tăng ra sao, cạnh tranh có gay gắt không, có hợp với năng lực và mục tiêu của ta không?\n\n> [!EXAMPLE] Ví dụ 2: Ước lượng quy mô một phân khúc\n> Bạn muốn bán hộp cơm lành mạnh cho nhân viên văn phòng ở một quận.\n> **Số nhân viên văn phòng:** 60.000 (từ dữ liệu quận).\n> **Thường mua cơm trưa ngoài:** 50%, còn 30.000.\n> **Quan tâm ăn lành mạnh, sẵn lòng trả 60 nghìn đồng:** 15% theo khảo sát, còn 4.500.\n> **Mua 2 lần mỗi tuần, 50 tuần:** $4\\,500 \\times 2 \\times 50 \\times 60 = 27\\,000\\,000$ nghìn đồng, tức 27 tỷ đồng mỗi năm.\n> **Nếu đạt 5% thị phần:** 1,35 tỷ đồng mỗi năm. Đủ nuôi một bếp nhỏ, không đủ cho một chuỗi.\n> **Kiểm tra độ nhạy:** nếu tỷ lệ sẵn lòng chỉ là 8%, thị trường giảm gần một nửa. Đây là giả định phải kiểm chứng trước.\n\n> [!TIP] Góc nhìn Việt Nam: chênh lệch thu nhập và phân khúc giá\n> Theo Khảo sát mức sống dân cư 2025, thu nhập bình quân là 6,0 triệu đồng mỗi người mỗi tháng. Nhóm 20% thu nhập cao nhất đạt 11,8 triệu, gấp 5,6 lần nhóm thấp nhất (2,1 triệu). Thành thị là 7,4 triệu, nông thôn 5,2 triệu.\n> Một mức giá chung cho cả nước vì vậy khó phù hợp. Nhiều hãng dùng gói nhỏ cho nông thôn và phiên bản cao cấp cho đô thị lớn.\n> Nguồn: [Cục Thống kê, thông cáo kết quả khảo sát mức sống dân cư 2025](https://www.nso.gov.vn/wp-content/uploads/2026/07/Thong-cao-bao-chi-ksms2025.pdf).\n\n## Tự kiểm tra trước khi sang bài sau\n\nỨng dụng học tiếng Anh chia người dùng thành \"luyện thi\", \"đi làm\", \"du lịch\". Đây là cơ sở phân khúc nào?\n\n*Đáp án: hành vi, theo lợi ích tìm kiếm.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i04_art2",
      "moduleId": "mkt_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Chọn ai và đứng ở đâu trong tâm trí họ",
      "summary": "Lựa chọn thị trường mục tiêu, vẽ bản đồ nhận thức và viết tuyên bố định vị.",
      "contentText": "> Câu hỏi của bài: **nhắc đến \"xe an toàn\" bạn nghĩ đến hãng nào? Vì sao hãng đó chiếm được chỗ ấy trong đầu bạn?**\n\nHọc xong bài này, bạn chọn được chiến lược thị trường mục tiêu, vẽ được bản đồ nhận thức và viết được tuyên bố định vị có bằng chứng *(CLO3, CLO4, CLO6)*.\n\n## 1. Bốn chiến lược chọn thị trường mục tiêu\n\n| Chiến lược | Cách làm | Phù hợp với |\n| :--- | :--- | :--- |\n| Không phân biệt | Một chương trình cho tất cả | Hàng đồng nhất, quy mô lớn |\n| Phân biệt | Mỗi phân khúc một chương trình | Doanh nghiệp nhiều nguồn lực |\n| Tập trung | Dồn sức vào một phân khúc nhỏ | Doanh nghiệp nhỏ, mới |\n| Vi mô | Theo từng địa phương, cá nhân | Có dữ liệu và công nghệ |\n\nTập trung giúp hiểu khách sâu và tránh đối đầu với hãng lớn. Đổi lại, rủi ro cao nếu phân khúc thu hẹp.\n\n> [!EXAMPLE] Ví dụ 1: Chọn phân khúc bằng bảng điểm\n> Thương hiệu mỹ phẩm mới có vốn 500 triệu đồng, chấm ba phân khúc theo quy mô (30%), mức cạnh tranh (30%, điểm cao là ít cạnh tranh) và độ phù hợp (40%).\n> **Trang điểm đại trà** (9, 2, 4): $2{,}7 + 0{,}6 + 1{,}6 = 4{,}9$.\n> **Chăm sóc da nhạy cảm** (6, 6, 9): $1{,}8 + 1{,}8 + 3{,}6 = 7{,}2$.\n> **Mỹ phẩm cho nam** (5, 7, 5): $1{,}5 + 2{,}1 + 2{,}0 = 5{,}6$.\n> **Quyết định:** chọn da nhạy cảm. Thị trường lớn nhất không phải lựa chọn tốt nhất với vốn 500 triệu.\n\n## 2. Đạo đức khi chọn mục tiêu\n\nNhắm mục tiêu trở thành có hại khi khai thác điểm yếu: quảng cáo đồ ăn nhiều đường cho trẻ nhỏ, cho vay lãi cao với người đang túng quẫn, bán \"thuốc thần kỳ\" cho người bệnh nặng. Câu hỏi cần đặt ra không chỉ là \"nhóm này có mua không\" mà là \"sản phẩm có tốt cho họ không\".\n\n## 3. Định vị và bản đồ nhận thức\n\n**Định vị** là làm cho sản phẩm chiếm một chỗ rõ ràng, khác biệt và đáng muốn trong tâm trí khách hàng mục tiêu. Định vị nằm trong đầu khách, không nằm trong bản kế hoạch.\n\n**Bản đồ nhận thức** đặt các thương hiệu trên hai trục mà khách coi trọng.\n\n> [!EXAMPLE] Ví dụ 2: Tìm khoảng trống cho quán ăn trưa\n> Khảo sát 50 nhân viên văn phòng, chấm các quán theo tốc độ (1 đến 10) và mức lành mạnh (1 đến 10).\n> **Cơm bình dân:** (8, 4). **Gà rán:** (9, 2). **Nhà hàng chay:** (4, 9). **Salad cao cấp:** (6, 9), giá 120 nghìn đồng.\n> **Khoảng trống:** nhanh từ 8 trở lên, lành mạnh từ 7 trở lên, giá dưới 70 nghìn đồng.\n> **Câu hỏi bắt buộc:** khoảng trống vì chưa ai làm, hay vì không ai muốn, hoặc không thể làm có lời? Thử bán 100 suất trong hai tuần trước khi mở quán.\n> **Tuyên bố định vị:** \"Với nhân viên văn phòng có 45 phút nghỉ trưa, Bếp Xanh là suất cơm lành mạnh giao trong 15 phút, vì bếp đặt ngay trong khu văn phòng và thực đơn do chuyên gia dinh dưỡng duyệt.\"\n\nCông thức: với **[khách mục tiêu]**, **[thương hiệu]** là **[loại sản phẩm]** đem lại **[lợi ích khác biệt]**, vì **[bằng chứng]**. Thiếu phần bằng chứng thì chỉ là khẩu hiệu.\n\n## 4. Chọn điểm khác biệt\n\nKhác biệt có thể đến từ sản phẩm, dịch vụ, kênh, con người hoặc hình ảnh. Một điểm khác biệt đáng dùng cần: quan trọng với khách, đối thủ khó bắt chước, dễ truyền đạt, khách trả được và công ty có lời.\n\nSau đó mọi chữ P phải nói cùng một điều. Định vị \"tươi mỗi ngày\" mà bán hàng giảm giá cuối ngày của hôm trước thì khách tin việc họ thấy, không tin lời quảng cáo.\n\n**Ba lỗi định vị:** mờ nhạt (không ai nhớ khác gì), quá hẹp (khách tưởng chỉ bán một món), mâu thuẫn (vừa rẻ nhất vừa sang nhất).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Đảo thứ tự STP.** Phân khúc trước, chọn mục tiêu sau, cuối cùng mới định vị.\n> **Viết định vị theo điều công ty muốn nói.** Phải theo điều khách coi trọng.\n> **Chọn hai trục giống nhau.** Giá và chất lượng thường đi cùng nhau nên các thương hiệu nằm trên một đường chéo, không thấy khoảng trống.\n\n## Tự kiểm tra cuối chương\n\nSửa tuyên bố sau: \"Chúng tôi là thương hiệu cà phê chất lượng hàng đầu cho mọi người.\"\n\n*Gợi ý đáp án: thiếu khách mục tiêu, thiếu khác biệt, thiếu bằng chứng. Ví dụ: \"Với người làm việc tại nhà, Hạt Sớm là cà phê rang trong 48 giờ trước khi giao, vì xưởng chỉ rang theo đơn đặt trước.\"*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Marketing](https://openstax.org/details/books/principles-marketing), phần phân khúc, chọn mục tiêu và định vị.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i04_fc",
      "moduleId": "mkt_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Chiến lược STP (6 thẻ)",
      "summary": "Ôn nhanh 4 cơ sở phân khúc, tiêu chuẩn MASDA, 4 chiến lược Targeting và Định vị.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mkt_fc4_1",
            "front": "STP là viết tắt của 3 bước nào?",
            "back": "Segmentation (Phân khúc thị trường) → Targeting (Lựa chọn thị trường mục tiêu) → Positioning (Định vị thương hiệu)."
          },
          {
            "id": "mkt_fc4_2",
            "front": "4 cơ sở phân khúc thị trường B2C",
            "back": "Địa lý (Geographic), Nhân khẩu học (Demographic), Tâm lý học (Psychographic), Hành vi (Behavioral)."
          },
          {
            "id": "mkt_fc4_3",
            "front": "5 tiêu chuẩn của một phân khúc hiệu quả (MASDA)",
            "back": "Measurable (Đo được), Accessible (Tiếp cận được), Substantial (Đủ lớn), Differentiable (Khác biệt), Actionable (Khả thi)."
          },
          {
            "id": "mkt_fc4_4",
            "front": "Marketing Tập trung (Concentrated / Niche) phù hợp với ai?",
            "back": "Doanh nghiệp nhỏ/Startup có nguồn lực hạn chế, muốn chiếm thị phần cao trong một phân khúc ngách thay vì đối đầu đại trà."
          },
          {
            "id": "mkt_fc4_5",
            "front": "Bản đồ nhận thức (Perceptual Map) dùng để làm gì?",
            "back": "Trực quan hóa nhận thức của khách hàng về thương hiệu so với đối thủ theo 2 trục thuộc tính quan trọng (như Giá & Chất lượng)."
          },
          {
            "id": "mkt_fc4_6",
            "front": "Định vị (Positioning) thực chất diễn ra ở đâu?",
            "back": "Trong tâm trí của khách hàng mục tiêu (không chỉ nằm trên bao bì hay sản phẩm vật lý)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i04_quiz",
      "moduleId": "mkt_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Chiến lược STP (8 câu • 14 phút)",
      "summary": "Kiểm tra năng lực phân khúc, chọn thị trường mục tiêu và định vị.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "mkt_q4_1",
            "type": "SINGLE_CHOICE",
            "content": "Một hãng kem đánh răng chia khách hàng theo nhóm \"muốn trắng răng\", \"giảm ê buốt\" và \"ngừa sâu răng\". Đây là phân khúc theo cơ sở nào?",
            "options": [
              {
                "id": "c",
                "text": "Phân khúc Hành vi (theo lợi ích tìm kiếm — Benefits Sought)"
              },
              {
                "id": "b",
                "text": "Phân khúc Nhân khẩu học"
              },
              {
                "id": "a",
                "text": "Phân khúc Địa lý"
              },
              {
                "id": "d",
                "text": "Phân khúc Thu nhập"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lợi ích tìm kiếm (Benefits Sought) là biến số quan trọng bậc nhất trong phân khúc Hành vi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mkt_q4_2",
            "type": "SINGLE_CHOICE",
            "content": "Một startup sản xuất giày chạy bộ chuyên dụng chỉ phục vụ duy nhất nhóm vận động viên chạy địa hình (trail running) tại Việt Nam. Chiến lược Targeting này là gì?",
            "options": [
              {
                "id": "c",
                "text": "Marketing Phân biệt toàn diện"
              },
              {
                "id": "a",
                "text": "Marketing Không phân biệt (Mass Marketing)"
              },
              {
                "id": "b",
                "text": "Marketing Tập trung (Concentrated / Niche Marketing)"
              },
              {
                "id": "d",
                "text": "Phân phối đại trà"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tập trung toàn bộ nguồn lực vào một phân khúc ngách chuyên biệt là Concentrated (Niche) Marketing.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mkt_q4_3",
            "type": "SINGLE_CHOICE",
            "content": "Trong 5 tiêu chuẩn phân khúc hiệu quả (MASDA), tiêu chuẩn \"Substantial\" có nghĩa là gì?",
            "options": [
              {
                "id": "c",
                "text": "Phân khúc phải nằm trong cùng một thành phố"
              },
              {
                "id": "a",
                "text": "Phân khúc phải đủ lớn và đủ sức mua để mang lại lợi nhuận"
              },
              {
                "id": "b",
                "text": "Phân khúc phải có cùng độ tuổi"
              },
              {
                "id": "d",
                "text": "Phân khúc không có đối thủ cạnh tranh"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Substantial đảm bảo phân khúc đủ quy mô và sinh lời xứng đáng với chi phí thiết kế chương trình Marketing riêng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mkt_q4_4",
            "type": "SINGLE_CHOICE",
            "content": "Công cụ trực quan hóa vị trí các thương hiệu trên 2 trục thuộc tính (ví dụ: Giá cả vs Đẳng cấp) trong mắt người tiêu dùng gọi là gì?",
            "options": [
              {
                "id": "b",
                "text": "Bản đồ nhận thức (Perceptual Positioning Map)"
              },
              {
                "id": "d",
                "text": "Biểu đồ vòng đời sản phẩm"
              },
              {
                "id": "c",
                "text": "Ma trận PESTEL"
              },
              {
                "id": "a",
                "text": "Sơ đồ Gantt"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Perceptual Map giúp doanh nghiệp nhìn rõ đối thủ đang đứng đâu và tìm khoảng trống định vị.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mkt_q4_5",
            "type": "SINGLE_CHOICE",
            "content": "Unilever tung ra nhiều nhãn dầu gội khác nhau (Clear trị gàu, Sunsilk mềm mượt, Dove phục hồi hư tổn, Lifebuoy gia đình) cho từng phân khúc riêng. Đây là chiến lược nào?",
            "options": [
              {
                "id": "d",
                "text": "Marketing B2B"
              },
              {
                "id": "a",
                "text": "Marketing Không phân biệt"
              },
              {
                "id": "c",
                "text": "Marketing Tập trung 1 phân khúc"
              },
              {
                "id": "b",
                "text": "Marketing Phân biệt (Differentiated Marketing)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phục vụ đồng thời nhiều phân khúc với các sản phẩm và thông điệp thiết kế riêng là Differentiated Marketing.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mkt_q4_6",
            "type": "SINGLE_CHOICE",
            "content": "Yếu tố \"Lối sống tối giản, yêu thích thể thao và ăn chay\" thuộc cơ sở phân khúc nào?",
            "options": [
              {
                "id": "c",
                "text": "Nhân khẩu học (Demographic)"
              },
              {
                "id": "d",
                "text": "Tần suất mua"
              },
              {
                "id": "b",
                "text": "Tâm lý học (Psychographic)"
              },
              {
                "id": "a",
                "text": "Địa lý (Geographic)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Lối sống (Lifestyle), giá trị sống và tính cách thuộc phân khúc Tâm lý học (Psychographic).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mkt_q4_7",
            "type": "SINGLE_CHOICE",
            "content": "Một phân khúc có 20.000 người, 30% quan tâm sản phẩm, mỗi người mua 4 lần mỗi năm, mỗi lần 150 nghìn đồng. Quy mô thị trường mỗi năm là:",
            "options": [
              {
                "id": "a",
                "text": "3,6 tỷ đồng"
              },
              {
                "id": "b",
                "text": "12 tỷ đồng"
              },
              {
                "id": "c",
                "text": "900 triệu đồng"
              },
              {
                "id": "d",
                "text": "36 tỷ đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "20.000 × 30% = 6.000 người; 6.000 × 4 × 150 nghìn = 3,6 tỷ đồng. 12 tỷ là do quên nhân 30%, 900 triệu là do quên số lần mua.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mkt_q4_8",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bạn tìm thấy khoảng trống \"rất rẻ và rất sang\" trên bản đồ nhận thức. Bước tiếp theo hợp lý nhất là:",
            "options": [
              {
                "id": "d",
                "text": "Tăng ngân sách quảng cáo để lấp khoảng trống"
              },
              {
                "id": "c",
                "text": "Vẽ lại bản đồ cho đến khi có đối thủ ở đó"
              },
              {
                "id": "b",
                "text": "Chọn ngay vì chưa có đối thủ"
              },
              {
                "id": "a",
                "text": "Kiểm tra xem có nhu cầu thật và có thể làm có lời hay không trước khi chọn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khoảng trống có thể tồn tại vì hai thuộc tính mâu thuẫn hoặc không ai làm được có lời. Cần thử nghiệm nhỏ để kiểm chứng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=N7qRVSt8Eeg",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i05_art",
      "moduleId": "mkt_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Khách mua gì khi mua một sản phẩm?",
      "summary": "Phân tích ba cấp độ sản phẩm, đặc trưng dịch vụ, danh mục và vòng đời sản phẩm.",
      "contentText": "> Câu hỏi của bài: **hai hãng bán máy lạnh giống nhau, giá bằng nhau. Vì sao một hãng bán gấp ba lần?**\n\nHọc xong bài này, bạn thiết kế được sản phẩm theo ba cấp độ, đọc được danh mục sản phẩm và chọn chiến lược theo vòng đời *(CLO1, CLO4)*.\n\n## 1. Sản phẩm, dịch vụ và trải nghiệm\n\n**Sản phẩm** là bất cứ thứ gì có thể đưa ra thị trường để thỏa mãn nhu cầu, gồm cả hàng hóa, dịch vụ, sự kiện, địa điểm, ý tưởng. **Dịch vụ** có bốn đặc trưng:\n\n| Đặc trưng | Khó khăn | Cách xử lý |\n| :--- | :--- | :--- |\n| Vô hình | Khách không thử trước được | Ảnh thật, đánh giá, chứng nhận |\n| Không tách rời | Người phục vụ là một phần sản phẩm | Tuyển và huấn luyện kỹ |\n| Không đồng nhất | Chất lượng mỗi lần mỗi khác | Quy trình chuẩn |\n| Không lưu trữ được | Ghế trống hôm nay mất luôn | Giá theo giờ, đặt trước |\n\n**Trải nghiệm** là toàn bộ cảm nhận của khách qua mọi lần tiếp xúc, từ lúc tìm trên mạng đến lúc bảo hành.\n\n## 2. Ba cấp độ của sản phẩm\n\n- **Giá trị cốt lõi:** vấn đề được giải quyết. Người mua máy lạnh mua giấc ngủ ngon.\n- **Sản phẩm cụ thể:** tính năng, thiết kế, chất lượng, thương hiệu, bao bì.\n- **Sản phẩm bổ sung:** lắp đặt, bảo hành, trả góp, tư vấn.\n\nTrở lại câu hỏi đầu bài: khi hai cấp đầu giống nhau, cấp thứ ba quyết định. Hãng lắp đặt trong ngày và bảo hành tận nhà sẽ thắng.\n\n**Phân loại hàng tiêu dùng:** hàng tiện lợi (mua thường xuyên, ít cân nhắc), hàng mua có lựa chọn (so sánh kỹ), hàng đặc biệt (sẵn sàng đi xa để có), hàng thụ động (ít khi nghĩ tới, như bảo hiểm). Hàng mua để sản xuất, vận hành là **hàng công nghiệp**.\n\n## 3. Danh mục sản phẩm\n\n- **Chiều rộng:** số dòng sản phẩm.\n- **Chiều dài:** tổng số mặt hàng.\n- **Chiều sâu:** số phiên bản của mỗi mặt hàng.\n- **Tính đồng nhất:** các dòng liên quan chặt chẽ đến mức nào.\n\n> [!EXAMPLE] Ví dụ 1: Đếm và cắt bớt danh mục\n> Tiệm bánh có 3 dòng: bánh mì (5 loại), bánh ngọt (12 loại), đồ uống (8 loại). Chiều rộng là 3, chiều dài là 25.\n> **Doanh thu tháng:** bánh mì 90 triệu, bánh ngọt 60 triệu, đồ uống 50 triệu đồng.\n> **Bình quân mỗi loại:** bánh mì 18 triệu, bánh ngọt 5 triệu, đồ uống 6,25 triệu.\n> **Soi kỹ bánh ngọt:** 4 loại đem lại 48 triệu, 8 loại còn lại chỉ 12 triệu và hay phải bỏ cuối ngày.\n> **Quyết định:** bỏ 5 loại bán chậm nhất, giữ 3 loại vì khách hay mua kèm. Danh mục ngắn hơn, lãng phí ít hơn.\n> **Lưu ý:** trước khi bỏ, hãy kiểm tra món đó có kéo theo món khác hay không.\n\nKéo dài dòng sản phẩm lên cao cấp hoặc xuống bình dân có thể mở rộng khách, nhưng có rủi ro **tự cạnh tranh** với sản phẩm cũ hoặc làm mờ hình ảnh.\n\n## 4. Vòng đời sản phẩm\n\n| Giai đoạn | Doanh số | Lợi nhuận | Trọng tâm |\n| :--- | :--- | :--- | :--- |\n| Giới thiệu | Thấp | Âm | Giúp khách biết và dùng thử |\n| Tăng trưởng | Tăng nhanh | Tăng | Mở rộng kênh, cải tiến, tạo sự ưa thích |\n| Bão hòa | Đỉnh, chững lại | Cao rồi giảm | Giữ khách, tìm cách dùng mới |\n| Suy thoái | Giảm | Giảm | Duy trì, thu hoạch hoặc loại bỏ |\n\n> [!EXAMPLE] Ví dụ 2: Đoán giai đoạn từ số liệu\n> Doanh số một mẫu tai nghe trong 6 quý (nghìn chiếc): 5, 9, 18, 24, 25, 24.\n> **Tốc độ tăng:** 80%, 100%, 33%, 4%, −4%.\n> **Nhận định:** đang ở giai đoạn bão hòa.\n> **Hành động:** ra màu mới, bán kèm hộp sạc, giảm chi quảng cáo tạo nhận biết và chuyển sang giữ khách.\n> **Cẩn thận:** giảm một quý có thể do mùa vụ. So với cùng kỳ năm trước và số liệu toàn ngành trước khi kết luận suy thoái. Nhiều sản phẩm bị \"khai tử\" oan vì công ty ngừng đầu tư quá sớm.\n\n## Tự kiểm tra trước khi sang bài sau\n\nPhòng khách sạn trống tối nay không thể bán vào ngày mai. Đặc trưng nào của dịch vụ, và khách sạn có thể làm gì?\n\n*Đáp án: không lưu trữ được. Khách sạn có thể giảm giá đặt phòng giờ chót hoặc bán gói ngày thường.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i05_art2",
      "moduleId": "mkt_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Thương hiệu, bao bì và lời hứa với khách",
      "summary": "Xây dựng, phát triển và đo lường thương hiệu; dùng bao bì có trách nhiệm.",
      "contentText": "> Câu hỏi của bài: **bỏ logo đi, khách có còn nhận ra và chọn bạn không?**\n\nHọc xong bài này, bạn chọn được cách phát triển thương hiệu, đo được sức khỏe thương hiệu và đánh giá bao bì về hiệu quả lẫn đạo đức *(CLO1, CLO6)*.\n\n## 1. Thương hiệu là gì?\n\n**Nhãn hiệu** là tên, biểu tượng được đăng ký và luật bảo vệ. **Thương hiệu** rộng hơn: là tất cả những gì khách nghĩ và cảm thấy khi nghe tên bạn. Logo có thể thiết kế trong một tuần, thương hiệu cần nhiều năm giữ lời hứa.\n\n**Tài sản thương hiệu** là phần giá trị tăng thêm nhờ tên gọi. Cách kiểm tra đơn giản: cùng một sản phẩm, khách trả thêm bao nhiêu khi có tên bạn trên đó?\n\nBốn bước xây dựng: xác định định vị, chọn tên (dễ nhớ, dễ đọc, đăng ký được), quyết định ai sở hữu, phát triển theo thời gian.\n\n**Các loại hình sở hữu:** thương hiệu nhà sản xuất, thương hiệu riêng của nhà bán lẻ, thương hiệu cấp phép, đồng thương hiệu.\n\n## 2. Bốn hướng phát triển thương hiệu\n\n| | Loại sản phẩm cũ | Loại sản phẩm mới |\n| :--- | :--- | :--- |\n| **Tên cũ** | Mở rộng dòng: thêm vị, thêm cỡ | Mở rộng thương hiệu |\n| **Tên mới** | Đa thương hiệu | Thương hiệu mới |\n\nMở rộng thương hiệu tận dụng được uy tín sẵn có, nhưng nếu sản phẩm mới tệ, tên cũ bị ảnh hưởng theo.\n\n> [!TIP] Góc nhìn Việt Nam: Vinamilk mở rộng dòng sản phẩm\n> Theo Tạp chí Công Thương, năm 2025 Vinamilk đạt doanh thu 63.724 tỷ đồng, tăng 3,1%, và ra mắt hoặc làm mới khoảng 100 sản phẩm. Doanh thu xuất khẩu đạt 7.105 tỷ đồng, tăng 25,4%.\n> Đây là cách một thương hiệu lớn ở thị trường trưởng thành tìm tăng trưởng: làm mới dòng sản phẩm trong nước và mở rộng ra thị trường khác. Số liệu này chưa cho biết sản phẩm mới đóng góp bao nhiêu phần trăm, nên đừng kết luận quá mức.\n> Nguồn: [Tạp chí Công Thương](https://tapchicongthuong.vn/vinamilk-tiep-tuc-vuot-dinh-doanh-thu-cua-quy-truoc--voi-hon-17-nghin-ty-dong-427724.htm).\n\n## 3. Lòng trung thành và cách đo\n\nMức độ trung thành đi từ **chuyển đổi dễ dàng**, **mua theo thói quen**, **hài lòng**, **yêu thích**, đến **gắn bó và giới thiệu**.\n\nCác chỉ số thường dùng: mức nhận biết (tự nhớ ra hoặc nhận ra khi được nhắc), tỷ lệ mua lại, thị phần và **chỉ số sẵn lòng giới thiệu** (NPS):\n\n$$NPS = \\%\\text{ người cho 9–10 điểm} - \\%\\text{ người cho 0–6 điểm}$$\n\n> [!EXAMPLE] Ví dụ 1: Tính NPS và đọc kết quả\n> Hỏi 200 khách \"Bạn sẵn lòng giới thiệu chúng tôi đến mức nào, từ 0 đến 10?\". Có 90 người cho 9–10 điểm, 70 người cho 7–8, 40 người cho 0–6.\n> **Tính:** $45\\% - 20\\% = 25$.\n> **Quý trước là 35.** Điểm giảm 10.\n> **Việc cần làm:** đọc lý do của 40 người chấm thấp. Nếu 25 người nhắc đến giao hàng trễ, vấn đề nằm ở vận chuyển, không nằm ở sản phẩm.\n> **Giới hạn:** NPS nói về ý định. Nên xem cùng tỷ lệ mua lại thật.\n\n## 4. Bao bì và nhãn mác\n\nBao bì bảo vệ sản phẩm, giúp nhận diện, cung cấp thông tin và thúc đẩy mua ngay tại kệ. Khi bán trực tuyến, bao bì còn phải chịu được vận chuyển và tạo cảm xúc khi mở hộp. Ảnh thu nhỏ trên điện thoại chính là \"kệ hàng\" mới, nên chữ quá nhỏ coi như không có.\n\n**Vấn đề môi trường:** rác nhựa, nhiều lớp thừa. Hướng xử lý là giảm lớp bọc, dùng lại, tái chế, chọn vật liệu có nguồn gốc rõ ràng.\n\n> [!EXAMPLE] Ví dụ 2: Đổi bao bì có đáng không?\n> Cửa hàng gửi 5.000 đơn mỗi tháng. Hộp cũ và túi xốp tốn 6.000 đồng mỗi đơn. Hộp giấy vừa khít tốn 7.200 đồng, nhưng giảm tỷ lệ vỡ từ 3% xuống 1% và giảm 800 đồng phí vận chuyển nhờ nhỏ hơn. Mỗi đơn vỡ tốn 150.000 đồng.\n> **Chi phí hộp tăng:** $1\\,200 \\times 5\\,000 = 6$ triệu đồng.\n> **Tiết kiệm vận chuyển:** $800 \\times 5\\,000 = 4$ triệu đồng.\n> **Tiết kiệm hàng vỡ:** $2\\% \\times 5\\,000 \\times 150\\,000 = 15$ triệu đồng.\n> **Kết quả:** lợi 13 triệu đồng mỗi tháng và ít rác hơn. Thân thiện môi trường không phải lúc nào cũng tốn thêm tiền.\n\n**Đạo đức trong bao bì:** ghi đủ thành phần, xuất xứ, hạn dùng; không dùng hình ảnh gây hiểu nhầm. **Giảm lượng nhưng giữ nguyên giá và kích thước gói** mà không báo rõ khiến khách cảm thấy bị lừa. Hộp to mà bên trong chủ yếu là không khí cũng vậy.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm chiều rộng với chiều sâu.** Thêm **dòng** là rộng, thêm **phiên bản** là sâu.\n> **Nhầm mở rộng dòng với mở rộng thương hiệu.** Thêm vị sữa mới là mở rộng dòng. Hãng sữa bán ngũ cốc bằng tên cũ là mở rộng thương hiệu.\n> **Tính người chấm 7–8 điểm vào NPS.** Họ là nhóm trung lập, không cộng cũng không trừ, nhưng vẫn nằm trong tổng.\n\n## Tự kiểm tra cuối chương\n\nKhảo sát 100 khách: 50 người cho 9–10, 30 người cho 7–8, 20 người cho 0–6. NPS là bao nhiêu?\n\n*Đáp án: 50 − 20 = 30.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Marketing](https://openstax.org/details/books/principles-marketing), phần sản phẩm, dịch vụ và thương hiệu.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i05_fc",
      "moduleId": "mkt_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Sản phẩm, Dịch vụ & PLC (6 thẻ)",
      "summary": "Ôn nhanh 3 cấp độ sản phẩm, danh mục, 4 đặc trưng dịch vụ và PLC.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mkt_fc5_1",
            "front": "3 cấp độ của một sản phẩm",
            "back": "1. Giá trị cốt lõi (Core Value) → 2. Sản phẩm hiện thực (Actual Product) → 3. Sản phẩm gia tăng (Augmented Product)."
          },
          {
            "id": "mkt_fc5_2",
            "front": "Phân biệt Bề rộng (Width) và Độ sâu (Depth) danh mục sản phẩm",
            "back": "Width: số dòng sản phẩm khác nhau; Depth: số phiên bản/hương vị/kích cỡ của mỗi sản phẩm trong một dòng."
          },
          {
            "id": "mkt_fc5_3",
            "front": "4 giai đoạn của Vòng đời Sản phẩm (PLC)",
            "back": "Giới thiệu (Introduction) → Tăng trưởng (Growth) → Bão hòa (Maturity) → Suy thoái (Decline)."
          },
          {
            "id": "mkt_fc5_4",
            "front": "4 đặc trưng của Dịch vụ (IHIP)",
            "back": "Vô hình (Intangibility), Không tách rời (Inseparability), Không đồng nhất (Variability), Không lưu trữ được (Perishability)."
          },
          {
            "id": "mkt_fc5_5",
            "front": "Chiến lược Thu hoạch (Harvesting) ở giai đoạn Suy thoái",
            "back": "Cắt giảm mạnh chi phí R&D và quảng cáo để tận thu tối đa dòng tiền còn lại từ tệp khách hàng trung thành trước khi rút lui."
          },
          {
            "id": "mkt_fc5_6",
            "front": "Tài sản thương hiệu (Brand Equity) là gì?",
            "back": "Hiệu ứng khác biệt tích cực mà sự hiểu biết về tên thương hiệu tạo ra đối với phản ứng của khách hàng (sẵn sàng mua lại, trả giá cao hơn)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i05_quiz",
      "moduleId": "mkt_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Sản phẩm, Dịch vụ & PLC (8 câu • 14 phút)",
      "summary": "Kiểm tra hiểu biết về 3 cấp độ sản phẩm, danh mục, dịch vụ và vòng đời sản phẩm.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "mkt_q5_1",
            "type": "SINGLE_CHOICE",
            "content": "Chính sách bảo hành 24 tháng, giao hàng miễn phí và tổng đài hỗ trợ 24/7 khi mua máy lạnh thuộc cấp độ sản phẩm nào?",
            "options": [
              {
                "id": "b",
                "text": "Sản phẩm hiện thực (Actual Product)"
              },
              {
                "id": "c",
                "text": "Sản phẩm gia tăng (Augmented Product)"
              },
              {
                "id": "a",
                "text": "Giá trị cốt lõi (Core Value)"
              },
              {
                "id": "d",
                "text": "Sản phẩm công nghiệp"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Bảo hành, lắp đặt, giao hàng và hậu mãi thuộc cấp độ Sản phẩm gia tăng (Augmented Product).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mkt_q5_2",
            "type": "SINGLE_CHOICE",
            "content": "Một chiếc ghế trống trên chuyến bay sau khi máy bay cất cánh không thể đem cất kho để bán vào ngày hôm sau. Đây là đặc trưng nào của dịch vụ?",
            "options": [
              {
                "id": "d",
                "text": "Tính hữu hình"
              },
              {
                "id": "a",
                "text": "Tính vô hình (Intangibility)"
              },
              {
                "id": "b",
                "text": "Tính không lưu trữ được (Perishability)"
              },
              {
                "id": "c",
                "text": "Tính đồng nhất"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Dịch vụ không thể sản xuất trước và lưu kho (Perishability).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mkt_q5_3",
            "type": "SINGLE_CHOICE",
            "content": "Giai đoạn nào trong Vòng đời Sản phẩm (PLC) thường có lợi nhuận âm hoặc rất thấp do chi phí tung sản phẩm và truyền thông ban đầu lớn?",
            "options": [
              {
                "id": "c",
                "text": "Bão hòa (Maturity)"
              },
              {
                "id": "d",
                "text": "Thu hoạch"
              },
              {
                "id": "b",
                "text": "Tăng trưởng (Growth)"
              },
              {
                "id": "a",
                "text": "Giới thiệu (Introduction)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ở giai đoạn Giới thiệu, doanh số còn thấp trong khi chi phí R&D, thiết lập kênh và quảng bá rất cao.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mkt_q5_4",
            "type": "SINGLE_CHOICE",
            "content": "Khi một hãng sữa bổ sung thêm hương vị Matcha và dung tích 110ml cho dòng sữa tươi hiện có, hãng đang tăng chiều nào của danh mục sản phẩm?",
            "options": [
              {
                "id": "b",
                "text": "Độ sâu (Depth)"
              },
              {
                "id": "c",
                "text": "Tính đồng nhất (Consistency)"
              },
              {
                "id": "a",
                "text": "Bề rộng (Width)"
              },
              {
                "id": "d",
                "text": "Cấp độ kênh phân phối"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Thêm biến thể (hương vị, kích cỡ) trong cùng một dòng sản phẩm là tăng Độ sâu (Depth).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mkt_q5_5",
            "type": "SINGLE_CHOICE",
            "content": "Ở giai đoạn Bão hòa (Maturity) của PLC, doanh nghiệp thường ưu tiên chiến lược nào để kéo dài vòng đời sản phẩm?",
            "options": [
              {
                "id": "a",
                "text": "Loại bỏ ngay lập tức"
              },
              {
                "id": "b",
                "text": "Cải tiến thị trường, cải tiến sản phẩm hoặc điều chỉnh Marketing Mix"
              },
              {
                "id": "c",
                "text": "Ngừng hoàn toàn mọi hoạt động phân phối"
              },
              {
                "id": "d",
                "text": "Tăng giá gấp đôi mà không thay đổi gì"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ở giai đoạn Bão hòa, cần đổi mới sản phẩm, tìm phân khúc mới hoặc tối ưu 4Ps để duy trì thị phần và lợi nhuận.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mkt_q5_6",
            "type": "SINGLE_CHOICE",
            "content": "Bao bì sản phẩm thường được gọi là \"người bán hàng thầm lặng\" (silent salesman) vì lý do chính nào?",
            "options": [
              {
                "id": "d",
                "text": "Thay thế hoàn toàn hoạt động quảng cáo trực tuyến"
              },
              {
                "id": "b",
                "text": "Giúp doanh nghiệp không cần nhân viên thu ngân"
              },
              {
                "id": "a",
                "text": "Thu hút ánh nhìn trên kệ, truyền tải thông tin thương hiệu và thúc đẩy quyết định mua ngay tại điểm bán"
              },
              {
                "id": "c",
                "text": "Làm giảm hoàn toàn chi phí vận chuyển về 0"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bao bì vừa bảo vệ sản phẩm vừa tạo điểm nhấn nhận diện và thuyết phục người mua ngay tại quầy kệ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mkt_q5_7",
            "type": "SINGLE_CHOICE",
            "content": "Doanh số một sản phẩm qua 5 quý là 10, 22, 40, 43, 42 (nghìn chiếc), toàn ngành cũng chững lại. Hướng đi phù hợp nhất là:",
            "options": [
              {
                "id": "a",
                "text": "Cải tiến sản phẩm, tìm cách dùng mới và giữ khách cũ"
              },
              {
                "id": "d",
                "text": "Mở nhanh thêm thật nhiều kênh như ở giai đoạn tăng trưởng"
              },
              {
                "id": "c",
                "text": "Ngừng sản xuất ngay"
              },
              {
                "id": "b",
                "text": "Tăng mạnh quảng cáo giới thiệu sản phẩm lần đầu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Doanh số chững lại quanh đỉnh là dấu hiệu bão hòa. Trọng tâm là kéo dài vòng đời, chưa phải loại bỏ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mkt_q5_8",
            "type": "SINGLE_CHOICE",
            "content": "Chi phí tăng, công ty muốn giảm gói bánh từ 200g xuống 170g, giữ nguyên giá. Cách làm có trách nhiệm nhất là:",
            "options": [
              {
                "id": "c",
                "text": "Bơm thêm không khí vào gói"
              },
              {
                "id": "a",
                "text": "Ghi rõ khối lượng mới ở vị trí dễ thấy và thông báo thay đổi"
              },
              {
                "id": "b",
                "text": "Giữ nguyên kích thước gói để khách không nhận ra"
              },
              {
                "id": "d",
                "text": "Chỉ thay đổi ở vùng nông thôn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Doanh nghiệp được quyền điều chỉnh, nhưng phải minh bạch. Che giấu làm mất niềm tin và có thể vi phạm quy định về ghi nhãn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=2oacAgATx2M",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i06_art",
      "moduleId": "mkt_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Đặt giá bằng con số, không bằng cảm giác",
      "summary": "Xác định giá sàn, giá trần, tính giá theo chi phí, giá trị và điểm hòa vốn.",
      "contentText": "> Câu hỏi của bài: **bạn làm nến thơm thủ công. Bán 80, 150 hay 300 nghìn đồng, và dựa vào đâu?**\n\nHọc xong bài này, bạn tính được giá theo ba phương pháp, điểm hòa vốn và lượng bán cần có khi giảm giá *(CLO1, CLO4)*.\n\n## 1. Giá trong marketing\n\n**Giá** là số tiền khách trả để có lợi ích từ sản phẩm. Đây là chữ P duy nhất trực tiếp tạo **doanh thu**, ba chữ còn lại tạo chi phí. Giá cũng là chữ P đổi nhanh nhất, và gửi tín hiệu về chất lượng.\n\nGiá hợp lý nằm giữa hai mốc:\n\n- **Giá sàn:** chi phí. Thấp hơn thì lỗ.\n- **Giá trần:** giá trị khách cảm nhận. Cao hơn thì không ai mua.\n\nTrong khoảng đó, vị trí cụ thể phụ thuộc vào đối thủ, mục tiêu của công ty, độ co giãn của cầu, và luật pháp.\n\n## 2. Ba phương pháp\n\n**Theo chi phí.** Có hai cách tính, rất dễ nhầm:\n\n$$P = C \\times (1 + m) \\qquad P = \\frac{C}{1 - r}$$\n\n$m$ là tỷ lệ lãi **trên giá vốn**, $r$ là tỷ lệ lãi **trên giá bán**.\n\n**Theo giá trị.** Hỏi trước khách thấy đáng bao nhiêu, rồi thiết kế sản phẩm với chi phí phù hợp.\n\n**Theo cạnh tranh.** Đặt cao, bằng hay thấp hơn đối thủ, kèm lý do.\n\n> [!EXAMPLE] Ví dụ 1: Định giá nến thơm\n> Chi phí mỗi hũ nến là 60 nghìn đồng, chưa tính công thiết kế.\n> **Lãi 50% trên giá vốn:** $60 \\times 1{,}5 = 90$ nghìn đồng.\n> **Lãi 50% trên giá bán:** $60/(1 - 0{,}5) = 120$ nghìn đồng.\n> **Đối thủ:** nến công nghiệp 70 nghìn, nến thủ công có tiếng 250 nghìn.\n> **Giá trị:** khảo sát 40 khách mua quà tặng, đa số thấy 160 đến 180 nghìn là hợp lý nếu có hộp và thiệp.\n> **Quyết định:** bán 169 nghìn đồng, thêm hộp và thiệp tốn 15 nghìn. Lãi gộp $169 - 75 = 94$ nghìn, tức 55,6% giá bán.\n> **Bài học:** nếu chỉ dùng chi phí, bạn đã bán 90 nghìn và bỏ lỡ phần giá trị khách sẵn lòng trả.\n\n## 3. Điểm hòa vốn\n\n$$Q_{BE} = \\frac{FC}{P - VC}$$\n\n$P - VC$ là **số dư đảm phí** mỗi sản phẩm, phần góp vào bù chi phí cố định. Muốn đạt lợi nhuận mục tiêu, cộng nó vào tử số.\n\n> [!EXAMPLE] Ví dụ 2: Giảm giá 10% thì phải bán thêm bao nhiêu?\n> Nến bán 169 nghìn, biến phí 75 nghìn, chi phí cố định 14,1 triệu đồng mỗi tháng.\n> **Hòa vốn:** $14\\,100/(169 - 75) = 150$ hũ.\n> **Muốn lãi 9,4 triệu:** $(14\\,100 + 9\\,400)/94 = 250$ hũ.\n> **Giảm giá 10%:** giá còn 152,1, số dư đảm phí còn 77,1 nghìn đồng.\n> **Để giữ lợi nhuận 9,4 triệu:** $23\\,500/77{,}1 \\approx 305$ hũ, tức bán thêm 22%.\n> **Câu hỏi cần trả lời:** giảm 10% có thật sự làm lượng bán tăng hơn 22% không? Nếu không chắc, hãy thử trong hai tuần với một nhóm sản phẩm.\n\n## 4. Quy trình xây dựng chính sách giá\n\n1. Xác định mục tiêu: tồn tại, lợi nhuận, thị phần hay hình ảnh cao cấp.\n2. Ước lượng cầu và độ co giãn.\n3. Tính chi phí.\n4. Phân tích giá và sản phẩm của đối thủ.\n5. Chọn phương pháp.\n6. Chốt giá, thử nghiệm và điều chỉnh.\n\n> [!TIP] Góc nhìn Việt Nam: người mua trực tuyến trả bao nhiêu?\n> Theo Metric, năm 2025 trên bốn sàn thương mại điện tử lớn, sản phẩm dưới 100 nghìn đồng chiếm 22,6% doanh số và nhóm 100 đến 200 nghìn đồng chiếm 25,3%.\n> Hũ nến 169 nghìn đồng nằm trong khoảng giá đông người mua nhất, nhưng cũng đông người bán. Mức 210 nghìn đồng sẽ rơi sang nhóm khác, cần lý do thuyết phục hơn.\n> Nguồn: [Metric trên Brands Vietnam, 01/2026](https://www.brandsvietnam.com/congdong/topic/thi-truong-tmdt-viet-nam-nam-2025-nhung-chuyen-dich-dang-chu).\n\n## Tự kiểm tra trước khi sang bài sau\n\nChi phí cố định 20 triệu đồng, giá bán 250 nghìn, biến phí 150 nghìn. Cần bán bao nhiêu để hòa vốn và để lãi 10 triệu?\n\n*Đáp án: hòa vốn 200 sản phẩm; để lãi 10 triệu cần 300 sản phẩm.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i06_art2",
      "moduleId": "mkt_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Chiến lược giá và ranh giới đạo đức",
      "summary": "Chọn chiến lược giá cho sản phẩm mới, điều chỉnh giá sản phẩm hiện có và nhận ra giá gian dối.",
      "contentText": "> Câu hỏi của bài: **ra mắt sản phẩm mới, nên bán đắt trước rồi giảm dần, hay bán rẻ ngay từ đầu?**\n\nHọc xong bài này, bạn chọn được chiến lược giá phù hợp với tình huống và phân biệt được khuyến mãi thật với khuyến mãi ảo *(CLO1, CLO4, CLO6)*.\n\n## 1. Giá cho sản phẩm mới\n\n| | Hớt váng | Thâm nhập |\n| :--- | :--- | :--- |\n| Giá ban đầu | Cao, giảm dần | Thấp ngay |\n| Mục tiêu | Lợi nhuận mỗi sản phẩm | Thị phần nhanh |\n| Hợp khi | Sản phẩm mới lạ, khó bắt chước, có nhóm khách ít nhạy cảm giá | Khách nhạy cảm giá, chi phí giảm mạnh theo quy mô |\n| Rủi ro | Thu hút đối thủ | Khó tăng giá về sau, chịu lỗ lâu |\n\n> [!EXAMPLE] Ví dụ 1: So sánh hai chiến lược\n> Tai nghe mới, biến phí 300 nghìn đồng, chi phí cố định 2 tỷ đồng cho hai năm.\n> **Hớt váng:** năm 1 bán 4.000 chiếc giá 900 nghìn, năm 2 bán 8.000 chiếc giá 600 nghìn.\n> **Lợi nhuận:** $4\\,000 \\times 600 + 8\\,000 \\times 300 - 2\\,000\\,000 = 2\\,800\\,000$ nghìn đồng, tức 2,8 tỷ.\n> **Thâm nhập:** hai năm bán 20.000 chiếc giá 500 nghìn.\n> **Lợi nhuận:** $20\\,000 \\times 200 - 2\\,000\\,000 = 2\\,000\\,000$ nghìn đồng, tức 2 tỷ.\n> **Trên giấy, hớt váng thắng.** Nhưng nếu đối thủ sao chép sau 6 tháng, năm 2 chỉ bán được 3.000 chiếc, lợi nhuận còn 1,3 tỷ. Câu hỏi quyết định là: lợi thế của ta giữ được bao lâu?\n\n## 2. Giá cho danh mục sản phẩm\n\n- **Theo dòng:** ba mức tốt, tốt hơn, tốt nhất.\n- **Sản phẩm bổ trợ bắt buộc:** máy in rẻ, mực in đắt.\n- **Theo gói:** mua cả bộ rẻ hơn mua lẻ.\n- **Sản phẩm tùy chọn:** giá gốc thấp, thêm tính năng tính tiền riêng.\n\n## 3. Điều chỉnh giá\n\n- **Giá tâm lý:** 199 nghìn thay vì 200 nghìn. Giá tròn lại hợp với hàng cao cấp.\n- **Chiết khấu:** theo số lượng, thanh toán sớm, mùa.\n- **Theo phân khúc:** vé sinh viên, giá giờ thấp điểm.\n- **Khuyến mãi:** giảm tạm thời để kích thích mua.\n- **Giá động:** thay đổi theo cung cầu từng thời điểm, như vé máy bay, xe công nghệ.\n- **Theo vùng địa lý:** cộng hoặc hỗ trợ phí vận chuyển.\n\nKhuyến mãi quá thường xuyên dạy khách chờ giảm giá. Khi đó giá niêm yết chỉ còn là trang trí.\n\n> [!EXAMPLE] Ví dụ 2: Thiết kế gói mà không lỗ\n> Quán bán cà phê 35 nghìn (biến phí 12) và bánh 30 nghìn (biến phí 14).\n> **Mua lẻ cả hai:** 65 nghìn, lãi gộp 39 nghìn.\n> **Gói 55 nghìn:** lãi gộp $55 - 26 = 29$ nghìn đồng.\n> **Mỗi ngày trước khi có gói:** 100 khách chỉ mua cà phê (lãi 23 nghìn), 20 khách mua cả hai (lãi 39 nghìn), tổng 3.080 nghìn.\n> **Sau khi có gói:** 20 khách cũ chuyển sang gói, thêm 40 khách từ nhóm chỉ mua cà phê. Tổng $60 \\times 29 + 60 \\times 23 = 3\\,120$ nghìn.\n> **Kết quả:** lợi thêm 40 nghìn mỗi ngày, gần như hòa. Nếu chỉ 30 khách chuyển sang gói, tổng là $50 \\times 29 + 70 \\times 23 = 3\\,060$, tức thiệt 20 nghìn.\n> **Bài học:** gói giảm giá cũng làm mất lãi từ khách vốn đã mua đủ giá. Phải tính cả hai chiều.\n\n## 4. Đổi giá và phản ứng\n\nTrước khi **tăng giá**, hãy giải thích lý do, tăng từng phần, hoặc thêm giá trị. Trước khi **giảm giá**, hãy nghĩ: đối thủ có giảm theo không? Cuộc chiến giá thường không có người thắng, ngoài khách hàng trong ngắn hạn.\n\nKhi đối thủ giảm giá, có bốn lựa chọn: giữ giá và nhấn vào giá trị, tăng chất lượng, giảm theo, hoặc ra một dòng giá thấp riêng.\n\n## 5. Đạo đức và pháp luật về giá\n\n- **Thỏa thuận ấn định giá** với đối thủ: bị cấm.\n- **Khuyến mãi ảo:** nâng giá gốc rồi giảm. Khách mất niềm tin, cơ quan quản lý có thể xử phạt.\n- **Phí ẩn:** chỉ hiện ở bước thanh toán cuối.\n- **Lợi dụng khan hiếm** như thiên tai, dịch bệnh để tăng giá hàng thiết yếu.\n- **Phân biệt giá bí mật** dựa trên dữ liệu cá nhân mà khách không biết.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm lãi trên giá vốn với lãi trên giá bán.** Lãi 50% trên giá vốn chỉ là 33,3% trên giá bán.\n> **Dùng tổng chi phí thay cho biến phí** khi tính điểm hòa vốn.\n> **Chọn thâm nhập vì \"rẻ thì bán được nhiều\".** Chỉ hợp khi khách nhạy cảm giá và chi phí giảm theo quy mô.\n\n## Tự kiểm tra cuối chương\n\nMột ứng dụng thiết kế có ba gói: 99, 199 và 219 nghìn đồng. Gói 199 có ít tính năng hơn hẳn gói 219. Vì sao nên có gói 199?\n\n*Đáp án: gói 199 làm gói 219 trông rất hời, khuyến khích chọn gói cao nhất. Cách này hợp lệ nếu thông tin từng gói được trình bày rõ ràng.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Marketing](https://openstax.org/details/books/principles-marketing), phần định giá.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i06_fc",
      "moduleId": "mkt_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Chiến lược Định giá (6 thẻ)",
      "summary": "Ôn nhanh công thức hòa vốn, hớt váng vs thâm nhập và các chiến thuật giá.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mkt_fc6_1",
            "front": "Giá sàn và Giá trần trong định giá được xác định bởi yếu tố nào?",
            "back": "Giá sàn = Chi phí sản phẩm (dưới mức này bị lỗ); Giá trần = Giá trị cảm nhận của khách hàng (trên mức này không ai mua)."
          },
          {
            "id": "mkt_fc6_2",
            "front": "Công thức Sản lượng Hòa vốn (Break-Even Volume)",
            "back": "Q_BE = FC / (P - VC), trong đó FC = Định phí, P = Giá bán, VC = Biến phí đơn vị."
          },
          {
            "id": "mkt_fc6_3",
            "front": "Định giá Hớt váng (Market-Skimming Pricing)",
            "back": "Đặt giá ban đầu cao cho sản phẩm mới đột phá để thu lợi nhuận tối đa từ nhóm chấp nhận giá cao, sau đó giảm dần."
          },
          {
            "id": "mkt_fc6_4",
            "front": "Định giá Thâm nhập (Market-Penetration Pricing)",
            "back": "Đặt giá khởi điểm thấp để thu hút lượng lớn khách hàng nhanh chóng, chiếm thị phần và tận dụng lợi thế kinh tế theo quy mô."
          },
          {
            "id": "mkt_fc6_5",
            "front": "Định giá sản phẩm bổ trợ (Captive-Product Pricing)",
            "back": "Đặt giá thấp cho sản phẩm chính (máy in, máy chơi game) và thu biên lợi nhuận cao từ sản phẩm đi kèm bắt buộc (mực in, đĩa game)."
          },
          {
            "id": "mkt_fc6_6",
            "front": "Định giá tâm lý lẻ (Odd Pricing)",
            "back": "Đặt giá kết thúc bằng số 9 (ví dụ 199.000đ thay vì 200.000đ) để tạo cảm giác mức giá thấp hơn thực tế."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i06_quiz",
      "moduleId": "mkt_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Định giá Sản phẩm & Dịch vụ (8 câu • 14 phút)",
      "summary": "Bài tập tính hòa vốn và nhận diện các chiến lược định giá.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "mkt_q6_1",
            "type": "SINGLE_CHOICE",
            "content": "Một doanh nghiệp có định phí FC = 100 triệu đồng, biến phí VC = 60.000đ/sp, giá bán P = 110.000đ/sp. Sản lượng hòa vốn là bao nhiêu sản phẩm?",
            "options": [
              {
                "id": "a",
                "text": "1.000 sản phẩm"
              },
              {
                "id": "c",
                "text": "2.500 sản phẩm"
              },
              {
                "id": "d",
                "text": "1.500 sản phẩm"
              },
              {
                "id": "b",
                "text": "2.000 sản phẩm"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Q_BE = 100.000.000 / (110.000 - 60.000) = 100.000.000 / 50.000 = 2.000 sản phẩm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mkt_q6_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong 4Ps, yếu tố nào là yếu tố DUY NHẤT trực tiếp mang lại doanh thu cho doanh nghiệp?",
            "options": [
              {
                "id": "c",
                "text": "Place"
              },
              {
                "id": "b",
                "text": "Price"
              },
              {
                "id": "d",
                "text": "Promotion"
              },
              {
                "id": "a",
                "text": "Product"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Price trực tiếp tạo doanh thu; Product, Place và Promotion đại diện cho các khoản đầu tư/chi phí.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mkt_q6_3",
            "type": "SINGLE_CHOICE",
            "content": "Một hãng công nghệ bán máy pha cà phê viên nén với giá rất rẻ nhưng bán viên nén cà phê độc quyền với biên lợi nhuận cao. Đây là chiến lược nào?",
            "options": [
              {
                "id": "c",
                "text": "Định giá theo khu vực địa lý"
              },
              {
                "id": "d",
                "text": "Bán phá giá hủy diệt"
              },
              {
                "id": "a",
                "text": "Định giá hớt váng"
              },
              {
                "id": "b",
                "text": "Định giá sản phẩm bổ trợ (Captive-Product Pricing)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Viên nén là sản phẩm bắt buộc đi kèm với máy — ví dụ kinh điển của Captive-Product Pricing.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mkt_q6_4",
            "type": "SINGLE_CHOICE",
            "content": "Chiến lược định giá Thâm nhập (Market-Penetration Pricing) phù hợp NHẤT trong điều kiện nào?",
            "options": [
              {
                "id": "a",
                "text": "Thị trường rất nhạy cảm về giá và chi phí đơn vị giảm mạnh khi sản lượng tăng"
              },
              {
                "id": "c",
                "text": "Doanh nghiệp không thể mở rộng công suất sản xuất"
              },
              {
                "id": "d",
                "text": "Khách hàng hoàn toàn không quan tâm đến giá bán"
              },
              {
                "id": "b",
                "text": "Sản phẩm là hàng xa xỉ độc bản chỉ bán cho 1% người giàu nhất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giá thấp thu hút khối lượng lớn khi thị trường nhạy cảm giá và tạo lợi thế quy mô để giữ biên lợi nhuận.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mkt_q6_5",
            "type": "SINGLE_CHOICE",
            "content": "Các chuỗi rạp chiếu phim bán Combo \"Bắp + Nước + Vé\" rẻ hơn so với mua lẻ từng món là ứng dụng của chiến thuật nào?",
            "options": [
              {
                "id": "c",
                "text": "Định giá thông đồng"
              },
              {
                "id": "b",
                "text": "Định giá hớt váng"
              },
              {
                "id": "a",
                "text": "Định giá gói sản phẩm (Product Bundle Pricing)"
              },
              {
                "id": "d",
                "text": "Định giá chiết khấu tiền mặt"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Gộp nhiều sản phẩm thành một gói với mức giá hấp dẫn hơn mua lẻ là Product Bundle Pricing.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mkt_q6_6",
            "type": "SINGLE_CHOICE",
            "content": "Hành vi 3 doanh nghiệp dẫn đầu thị trường bí mật thỏa thuận cùng nâng giá bán lên một mức chung gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Định giá theo giá trị"
              },
              {
                "id": "c",
                "text": "Định giá tâm lý"
              },
              {
                "id": "d",
                "text": "Định giá khuyến mãi"
              },
              {
                "id": "b",
                "text": "Thông đồng ấn định giá (Price Fixing — vi phạm luật cạnh tranh)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Price Fixing là hành vi thỏa thuận hạn chế cạnh tranh bị nghiêm cấm theo pháp luật.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mkt_q6_7",
            "type": "SINGLE_CHOICE",
            "content": "Sản phẩm giá 200 nghìn đồng, biến phí 120 nghìn, đang bán 1.000 chiếc. Giảm giá còn 180 nghìn thì cần bán bao nhiêu để giữ nguyên tổng lãi gộp?",
            "options": [
              {
                "id": "c",
                "text": "1.250 chiếc"
              },
              {
                "id": "d",
                "text": "2.000 chiếc"
              },
              {
                "id": "a",
                "text": "Khoảng 1.334 chiếc"
              },
              {
                "id": "b",
                "text": "1.100 chiếc"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lãi gộp cũ = 80 × 1.000 = 80.000 nghìn. Lãi mỗi chiếc mới là 60 nghìn, cần 80.000/60 ≈ 1.334 chiếc, tức tăng một phần ba.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mkt_q6_8",
            "type": "SINGLE_CHOICE",
            "content": "Trước ngày mua sắm lớn, quản lý đề nghị nâng giá niêm yết từ 300 lên 500 nghìn rồi ghi \"giảm 40%\". Bạn nên:",
            "options": [
              {
                "id": "a",
                "text": "Từ chối và đề xuất giảm thật từ mức giá 300 nghìn đã bán trước đó"
              },
              {
                "id": "d",
                "text": "Nâng lên 400 nghìn cho bớt lộ"
              },
              {
                "id": "b",
                "text": "Làm theo vì giá cuối cùng vẫn là 300 nghìn"
              },
              {
                "id": "c",
                "text": "Làm theo nhưng ghi chú chữ nhỏ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giá gốc giả khiến khách hiểu sai mức ưu đãi. Đây là khuyến mãi gian dối, không phụ thuộc vào giá cuối cùng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=DVaYT7zU7rE",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i07_art",
      "moduleId": "mkt_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Đưa hàng đến tay khách bằng con đường nào?",
      "summary": "Hiểu vai trò trung gian, các cấp kênh và ba mức độ bao phủ thị trường.",
      "contentText": "> Câu hỏi của bài: **bỏ trung gian thì giá sẽ rẻ hơn. Có thật vậy không?**\n\nHọc xong bài này, bạn so sánh được các loại kênh bằng số liệu và chọn được mức độ bao phủ phù hợp *(CLO1, CLO4)*.\n\n## 1. Kênh phân phối và vai trò của trung gian\n\n**Kênh phân phối** là tập hợp các tổ chức cùng đưa sản phẩm từ nhà sản xuất đến người dùng. Trung gian không chỉ \"ăn chênh lệch\". Họ:\n\n- Gom hàng, chia nhỏ, giữ hàng gần khách.\n- Vận chuyển, trưng bày, tư vấn, đổi trả.\n- Cho nợ, chịu rủi ro tồn kho.\n- Thu thập thông tin từ khách.\n\nBỏ trung gian thì các việc trên **không mất đi**, chỉ chuyển sang nhà sản xuất hoặc khách hàng làm.\n\nTrung gian còn giảm số lần giao dịch. Bốn nhà sản xuất bán cho mười cửa hàng cần 40 quan hệ trực tiếp. Qua một nhà phân phối chỉ cần $4 + 10 = 14$.\n\n## 2. Các cấp của kênh\n\n- **Cấp 0 (trực tiếp):** nhà sản xuất đến người tiêu dùng, qua website, cửa hàng riêng, livestream.\n- **Cấp 1:** qua nhà bán lẻ.\n- **Cấp 2:** qua nhà bán buôn và nhà bán lẻ.\n- **Cấp 3:** thêm đại lý hoặc môi giới.\n\nKênh càng dài, độ phủ càng rộng nhưng càng khó kiểm soát giá, hình ảnh và khó nghe trực tiếp ý kiến khách.\n\n> [!EXAMPLE] Ví dụ 1: Bán trực tiếp hay qua sàn, qua cửa hàng?\n> Một thương hiệu mật ong bán lẻ giá 200 nghìn đồng, giá vốn 80 nghìn mỗi chai.\n> **Website riêng:** phí thanh toán và giao hàng 30 nghìn, quảng cáo bình quân 45 nghìn mỗi đơn. Lãi $200 - 80 - 75 = 45$ nghìn.\n> **Sàn thương mại điện tử:** tổng phí giả định 18% là 36 nghìn, quảng cáo trong sàn 20 nghìn. Lãi 64 nghìn.\n> **Cửa hàng đặc sản:** bán sỉ 130 nghìn, giao hàng 5 nghìn. Lãi 45 nghìn, không tốn quảng cáo.\n> **Đọc kết quả:** bán trực tiếp không tự động lãi nhiều hơn, vì phải tự trả tiền tìm khách.\n> **Yếu tố ngoài con số:** website cho dữ liệu khách để bán lại lần sau. Nếu khách mua lần hai không cần quảng cáo, lãi là 90 nghìn đồng.\n\n## 3. Hệ thống marketing dọc\n\nTrong kênh truyền thống, mỗi thành viên lo cho riêng mình. **Hệ thống marketing dọc** phối hợp cả kênh như một khối:\n\n- **Sở hữu chung:** một công ty nắm cả sản xuất và bán lẻ.\n- **Theo hợp đồng:** điển hình là nhượng quyền.\n- **Được quản lý:** thành viên mạnh nhất dẫn dắt.\n\n## 4. Mức độ bao phủ\n\n| Mức độ | Số điểm bán | Phù hợp với |\n| :--- | :--- | :--- |\n| Rộng rãi | Càng nhiều càng tốt | Nước uống, mì gói |\n| Chọn lọc | Một số nơi đạt chuẩn | Điện tử, mỹ phẩm |\n| Độc quyền | Rất ít, có vùng riêng | Xe sang, đồng hồ cao cấp |\n\n## 5. Chọn kênh dựa vào đâu?\n\n- **Khách hàng:** họ ở đâu, mua lượng nhỏ hay lớn, cần nhanh không.\n- **Sản phẩm:** dễ hỏng, cồng kềnh, cần tư vấn thì nên kênh ngắn.\n- **Doanh nghiệp:** vốn, kinh nghiệm, mức độ muốn kiểm soát.\n- **Trung gian và đối thủ** hiện có.\n- **Môi trường:** luật, hạ tầng giao hàng.\n\n> [!EXAMPLE] Ví dụ 2: Số điểm bán không phải mục tiêu cuối cùng\n> Hãng sữa chua chọn giữa 500 tạp hóa và 60 cửa hàng tiện lợi.\n> **Tạp hóa:** mỗi nơi bán 20 hộp mỗi tuần, tỷ lệ hỏng 12% vì tủ lạnh yếu. Bán được 10.000 hộp, hỏng khoảng 1.200.\n> **Cửa hàng tiện lợi:** mỗi nơi 130 hộp, hỏng 3%. Bán được 7.800 hộp, hỏng khoảng 230.\n> **Lãi 3 nghìn mỗi hộp bán, lỗ 6 nghìn mỗi hộp hỏng, giao hàng 15 nghìn mỗi điểm mỗi tuần.**\n> **Tạp hóa:** $30\\,000 - 7\\,200 - 7\\,500 = 15\\,300$ nghìn đồng.\n> **Cửa hàng tiện lợi:** $23\\,400 - 1\\,380 - 900 = 21\\,120$ nghìn đồng.\n> **Kết luận:** ít điểm bán hơn nhưng lãi cao hơn. Độ phủ chỉ có ích khi mỗi điểm bán hoạt động tốt.\n\n## Tự kiểm tra trước khi sang bài sau\n\nCó 6 nhà sản xuất và 20 cửa hàng. Một nhà phân phối giúp giảm bao nhiêu quan hệ giao dịch?\n\n*Đáp án: từ 6 × 20 = 120 xuống 6 + 20 = 26, giảm 94.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i07_art2",
      "moduleId": "mkt_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Quản trị kênh, xung đột và bán hàng hợp nhất",
      "summary": "Thiết kế kênh, xử lý xung đột, vận hành omnichannel và giữ công bằng với đối tác.",
      "contentText": "> Câu hỏi của bài: **hãng bán trên sàn rẻ hơn giá đại lý nhập. Đại lý nổi giận. Ai đúng, ai sai?**\n\nHọc xong bài này, bạn thiết kế được kênh theo bốn bước, giải quyết được xung đột và phân biệt đa kênh với hợp kênh *(CLO2, CLO4, CLO5, CLO6)*.\n\n## 1. Thiết kế kênh qua bốn bước\n\n1. **Tìm hiểu khách cần gì** ở kênh: gần, nhanh, nhiều lựa chọn, có tư vấn.\n2. **Đặt mục tiêu kênh:** mức dịch vụ với chi phí chấp nhận được.\n3. **Nêu các phương án:** loại trung gian, số lượng, trách nhiệm mỗi bên.\n4. **Đánh giá** theo kinh tế, khả năng kiểm soát, khả năng thích ứng.\n\n## 2. Quản trị thành viên kênh\n\nChọn đúng đối tác, hỗ trợ và động viên (đào tạo, chiết khấu, trưng bày), rồi đánh giá định kỳ theo doanh số, tồn kho, cách phục vụ khách.\n\n## 3. Xung đột kênh\n\n- **Xung đột ngang:** giữa các thành viên **cùng cấp**, ví dụ hai đại lý cạnh tranh giá trong một khu vực.\n- **Xung đột dọc:** giữa **các cấp khác nhau**, ví dụ hãng bán trực tiếp cạnh tranh với đại lý.\n\nMột ít xung đột là bình thường, thậm chí giúp mọi người cố gắng. Vấn đề nảy sinh khi luật chơi không rõ.\n\n> [!EXAMPLE] Ví dụ 1: Gỡ xung đột giữa gian hàng chính hãng và đại lý\n> Hãng máy lọc không khí bán cho đại lý giá 2,4 triệu, giá niêm yết 3 triệu. Trong ngày hội mua sắm, gian hàng của hãng trên sàn bán 2,3 triệu đồng.\n> **Hậu quả:** đại lý không thể bán, một số mua hàng trên sàn để bán lại, một số ngừng trưng bày.\n> **Nguyên nhân:** hãng dùng kênh trực tiếp để cạnh tranh với chính đối tác của mình.\n> **Phương án 1:** đặt mức giá khuyến mãi tối thiểu cho mọi kênh do hãng tự bán.\n> **Phương án 2:** làm mã sản phẩm riêng cho kênh trực tuyến, khác màu hoặc phụ kiện.\n> **Phương án 3:** đơn trực tuyến giao cho đại lý gần nhất xử lý và hưởng phí.\n> **Cách làm:** báo lịch khuyến mãi cho đại lý trước 30 ngày. Phần lớn sự tức giận đến từ bất ngờ.\n> **Lưu ý pháp lý:** hãng cần hỏi ý kiến pháp lý trước khi ép đại lý bán một mức giá cố định, vì có thể vi phạm luật cạnh tranh.\n\n## 4. Đa kênh và hợp kênh\n\n- **Đa kênh** (*multichannel*): có mặt ở nhiều nơi, mỗi nơi hoạt động riêng.\n- **Hợp kênh** (*omnichannel*): các kênh dùng chung dữ liệu. Khách xem trên điện thoại, thử ở cửa hàng, đặt mua trên ứng dụng, trả hàng ở nơi khác mà không phải kể lại từ đầu.\n\nĐiều kiện tối thiểu là **một danh sách tồn kho** và **một hồ sơ khách hàng** dùng chung.\n\n> [!EXAMPLE] Ví dụ 2: Đừng tính công cho kênh cuối cùng\n> Chuỗi giày thấy website chỉ chiếm 10% doanh thu nên định cắt ngân sách website.\n> **Khảo sát 400 khách mua tại cửa hàng:** 240 người đã xem website trước, chủ yếu để kiểm tra cỡ và tồn kho.\n> **Tỷ lệ:** 60% khách cửa hàng có dùng website.\n> **Kết luận:** website đang hỗ trợ phần lớn doanh thu. Cắt website có thể làm doanh thu cửa hàng giảm.\n> **Bài học:** đo từng kênh riêng lẻ trong thế giới hợp kênh dễ dẫn đến quyết định sai.\n\n> [!TIP] Góc nhìn Việt Nam: quyền lực nằm ở vài nền tảng\n> Theo Metric, năm 2025 Shopee chiếm 56,04% và TikTok Shop chiếm 41,31% doanh số của bốn sàn lớn. Năm 2024, tỷ lệ này là 64% và 29%.\n> Chỉ sau một năm, cán cân đã đổi rất nhiều. Người bán phụ thuộc hoàn toàn vào một sàn sẽ chịu rủi ro lớn khi sàn đổi phí hoặc thuật toán. Nên có ít nhất một kênh mà bạn tự giữ được dữ liệu khách, với sự đồng ý của họ.\n> Nguồn: [Metric trên Brands Vietnam, 01/2026](https://www.brandsvietnam.com/congdong/topic/thi-truong-tmdt-viet-nam-nam-2025-nhung-chuyen-dich-dang-chu).\n\n## 5. Đạo đức trong kênh phân phối\n\n- Không ép đại lý ôm hàng quá khả năng bán để làm đẹp doanh số.\n- Không bán hàng cận hạn, hàng lỗi cho vùng ít thông tin.\n- Không dùng dữ liệu bán hàng của đại lý để cạnh tranh ngược lại với họ.\n- Kiểm soát hàng giả, hàng không rõ nguồn gốc.\n- Quan tâm đến điều kiện làm việc của người giao hàng.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm xung đột ngang với dọc.** Cùng cấp là ngang, khác cấp là dọc.\n> **Gọi việc bán ở nhiều nơi là omnichannel.** Phải có dữ liệu và trải nghiệm liên thông.\n> **Đếm số cấp kênh gồm cả nhà sản xuất.** Chỉ đếm số cấp **trung gian**.\n\n## Tự kiểm tra cuối chương\n\nKhách mua trên ứng dụng nhưng cửa hàng không nhận đổi vì \"không cùng hệ thống\". Doanh nghiệp đang ở mức đa kênh hay hợp kênh?\n\n*Đáp án: đa kênh. Dữ liệu đơn hàng chưa dùng chung nên trải nghiệm bị đứt đoạn.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Marketing](https://openstax.org/details/books/principles-marketing), phần kênh phân phối và bán lẻ.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i07_fc",
      "moduleId": "mkt_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 7: Kênh Phân phối (6 thẻ)",
      "summary": "Ôn nhanh cấp độ kênh 0–3, 3 cường độ phân phối, xung đột kênh và Omnichannel.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mkt_fc7_1",
            "front": "Kênh phân phối cấp 0 (Direct / D2C) là gì?",
            "back": "Nhà sản xuất bán hàng trực tiếp đến người tiêu dùng cuối cùng mà không qua bất kỳ trung gian nào (cửa hàng hãng, website D2C)."
          },
          {
            "id": "mkt_fc7_2",
            "front": "Phân phối Rộng rãi (Intensive Distribution)",
            "back": "Đưa sản phẩm vào tối đa các điểm bán lẻ có thể — phù hợp cho hàng tiện lợi, FMCG."
          },
          {
            "id": "mkt_fc7_3",
            "front": "Phân phối Độc quyền (Exclusive Distribution)",
            "back": "Trao quyền phân phối độc nhất cho rất ít đại lý trong từng khu vực để bảo vệ hình ảnh thương hiệu cao cấp và kiểm soát dịch vụ."
          },
          {
            "id": "mkt_fc7_4",
            "front": "Phân biệt Xung đột kênh Ngang và Dọc",
            "back": "Ngang: giữa các trung gian cùng cấp (2 đại lý phá giá nhau); Dọc: giữa các cấp khác nhau (nhà sản xuất cạnh tranh trực tiếp với đại lý)."
          },
          {
            "id": "mkt_fc7_5",
            "front": "Nhượng quyền thương mại (Franchise) thuộc loại VMS nào?",
            "back": "Hệ thống Marketing Dọc theo Hợp đồng (Contractual VMS)."
          },
          {
            "id": "mkt_fc7_6",
            "front": "Omnichannel (Đa kênh hợp nhất) khác Multichannel ở điểm nào?",
            "back": "Multichannel chỉ hiện diện ở nhiều kênh rời rạc; Omnichannel đồng bộ dữ liệu, tồn kho và trải nghiệm khách hàng xuyên suốt mọi kênh."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i07_quiz",
      "moduleId": "mkt_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 7: Kênh Phân phối (7 câu • 12 phút)",
      "summary": "Kiểm tra kiến thức về cấp độ kênh, cường độ phân phối và quản trị xung đột.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "mkt_q7_1",
            "type": "SINGLE_CHOICE",
            "content": "Kênh phân phối theo sơ đồ: Nhà sản xuất → Nhà bán buôn → Nhà bán lẻ → Người tiêu dùng là kênh cấp mấy?",
            "options": [
              {
                "id": "d",
                "text": "Kênh cấp 3"
              },
              {
                "id": "c",
                "text": "Kênh cấp 2"
              },
              {
                "id": "b",
                "text": "Kênh cấp 1"
              },
              {
                "id": "a",
                "text": "Kênh cấp 0"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Số cấp kênh bằng số tầng trung gian giữa nhà sản xuất và người tiêu dùng cuối (2 trung gian = kênh cấp 2).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mkt_q7_2",
            "type": "SINGLE_CHOICE",
            "content": "Một hãng nước giải khát muốn sản phẩm xuất hiện ở mọi siêu thị, cửa hàng tiện lợi, tạp hóa và quán ăn. Đây là chiến lược nào?",
            "options": [
              {
                "id": "c",
                "text": "Phân phối Rộng rãi (Intensive)"
              },
              {
                "id": "a",
                "text": "Phân phối Độc quyền (Exclusive)"
              },
              {
                "id": "b",
                "text": "Phân phối Chọn lọc (Selective)"
              },
              {
                "id": "d",
                "text": "Phân phối B2B trực tiếp"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hàng tiêu dùng nhanh (FMCG) cần độ phủ tối đa bằng chiến lược Intensive Distribution.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mkt_q7_3",
            "type": "SINGLE_CHOICE",
            "content": "Khi nhà sản xuất mở gian hàng online bán giá thấp hơn giá nhập của các đại lý truyền thống khiến đại lý phản đối, đây là loại xung đột nào?",
            "options": [
              {
                "id": "d",
                "text": "Xung đột thương hiệu quốc tế"
              },
              {
                "id": "c",
                "text": "Xung đột nội bộ phòng kế toán"
              },
              {
                "id": "a",
                "text": "Xung đột kênh ngang (Horizontal Conflict)"
              },
              {
                "id": "b",
                "text": "Xung đột kênh dọc (Vertical Conflict)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Xung đột giữa nhà sản xuất và đại lý (hai cấp khác nhau trong kênh) là Vertical Conflict.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mkt_q7_4",
            "type": "SINGLE_CHOICE",
            "content": "Hãng đồng hồ xa xỉ chỉ cấp phép bán hàng cho duy nhất 1 showroom đạt chuẩn tại Hà Nội và 1 showroom tại TP.HCM. Đây là chiến lược nào?",
            "options": [
              {
                "id": "d",
                "text": "Phân phối đại trà"
              },
              {
                "id": "a",
                "text": "Phân phối Rộng rãi"
              },
              {
                "id": "b",
                "text": "Phân phối Độc quyền (Exclusive Distribution)"
              },
              {
                "id": "c",
                "text": "Phân phối tự do"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giới hạn số lượng điểm bán rất ít nhằm bảo vệ đẳng cấp thương hiệu là Exclusive Distribution.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mkt_q7_5",
            "type": "SINGLE_CHOICE",
            "content": "Mô hình khách hàng đặt mua trên ứng dụng di động, nhận hàng tại cửa hàng gần nhà (BOPIS) và tích điểm chung toàn hệ thống thể hiện xu hướng nào?",
            "options": [
              {
                "id": "b",
                "text": "Phân phối đơn kênh truyền thống"
              },
              {
                "id": "a",
                "text": "Phân phối Đa kênh Hợp nhất (Omnichannel)"
              },
              {
                "id": "d",
                "text": "Kênh cấp 3"
              },
              {
                "id": "c",
                "text": "Xung đột kênh ngang"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Omnichannel đồng bộ hóa trải nghiệm và dữ liệu khách hàng liền mạch giữa kênh trực tuyến và cửa hàng vật lý.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mkt_q7_6",
            "type": "SINGLE_CHOICE",
            "content": "Có 4 nhà sản xuất và 4 khách hàng. Nếu không dùng trung gian cần 16 giao dịch trực tiếp; nếu qua 1 nhà phân phối trung gian chỉ cần bao nhiêu giao dịch?",
            "options": [
              {
                "id": "a",
                "text": "4 giao dịch"
              },
              {
                "id": "c",
                "text": "12 giao dịch"
              },
              {
                "id": "d",
                "text": "16 giao dịch"
              },
              {
                "id": "b",
                "text": "8 giao dịch (4 + 4)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Trung gian chuyển phép nhân (M × N = 16) thành phép cộng (M + N = 8), tối ưu hiệu quả kinh tế của kênh.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mkt_q7_7",
            "type": "SINGLE_CHOICE",
            "content": "Kênh A: giá bán 300 nghìn, phí sàn 20%, quảng cáo 40 nghìn mỗi đơn. Kênh B: bán sỉ 210 nghìn, không quảng cáo. Giá vốn 120 nghìn. Kênh nào lãi hơn trên mỗi sản phẩm?",
            "options": [
              {
                "id": "a",
                "text": "Kênh B, lãi 90 nghìn so với 80 nghìn"
              },
              {
                "id": "c",
                "text": "Kênh A, lãi 120 nghìn so với 90 nghìn"
              },
              {
                "id": "d",
                "text": "Hai kênh bằng nhau"
              },
              {
                "id": "b",
                "text": "Kênh A, lãi 180 nghìn so với 90 nghìn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kênh A: 300 − 60 − 40 − 120 = 80 nghìn. Kênh B: 210 − 120 = 90 nghìn. 120 nghìn là do quên chi phí quảng cáo.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=iU721kQ3CaE",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i08_art",
      "moduleId": "mkt_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.1: Nhiều kênh, một thông điệp",
      "summary": "Chọn công cụ xúc tiến, chiến lược đẩy hoặc kéo và hiểu quá trình truyền thông.",
      "contentText": "> Câu hỏi của bài: **quảng cáo nói \"cao cấp\", nhân viên nói \"rẻ nhất khu này\", trang mạng thì đăng ảnh chế. Khách tin ai?**\n\nHọc xong bài này, bạn giải thích được truyền thông tích hợp, chọn được công cụ cho từng mục tiêu và phân biệt chiến lược đẩy với kéo *(CLO1, CLO4)*.\n\n## 1. Truyền thông marketing tích hợp\n\n**IMC** là phối hợp mọi kênh để khách nhận được một thông điệp rõ ràng, nhất quán. Khách không phân biệt phòng quảng cáo với phòng bán hàng. Với họ, tất cả đều là thương hiệu của bạn.\n\nTích hợp không có nghĩa là chép một nội dung lên mọi nơi. **Ý chính giống nhau, cách thể hiện phù hợp với từng kênh.**\n\n## 2. Năm công cụ\n\n| Công cụ | Mạnh ở | Yếu ở |\n| :--- | :--- | :--- |\n| Quảng cáo | Phủ rộng, kiểm soát nội dung | Tốn kém, ít tin cậy |\n| Khuyến mãi | Thúc đẩy mua ngay | Hiệu quả ngắn, dễ thành thói quen |\n| Quan hệ công chúng | Đáng tin | Khó kiểm soát |\n| Bán hàng cá nhân | Thuyết phục, trả lời ngay | Chi phí cao mỗi lần tiếp xúc |\n| Marketing trực tiếp và số | Cá nhân hóa, đo được | Dễ bị coi là làm phiền |\n\nQuảng cáo cho **lý do** mua. Khuyến mãi cho **động lực** mua **ngay**.\n\n## 3. Quá trình truyền thông\n\nNgười gửi **mã hóa** ý tưởng thành thông điệp, gửi qua **kênh**, người nhận **giải mã** theo hiểu biết của họ rồi **phản hồi**. Ở giữa luôn có **nhiễu**: quảng cáo của hãng khác, tâm trạng, tiếng ồn.\n\nLỗi hay xảy ra ở khâu giải mã. Người viết hiểu ý mình, người đọc hiểu ý khác. Cách phòng tốt nhất là đưa bản nháp cho năm người trong nhóm khách mục tiêu đọc và hỏi: \"Bạn hiểu câu này nói gì?\"\n\n> [!EXAMPLE] Ví dụ 1: Thông điệp bị hiểu sai\n> Phòng khám nha khoa đăng: \"Niềng răng 0 đồng\".\n> **Người gửi muốn nói:** trả góp 0% lãi, chưa phải trả tiền tháng đầu.\n> **Người nhận hiểu:** niềng miễn phí.\n> **Hậu quả:** nhiều người nhắn tin rồi thất vọng, nhân viên mất thời gian, trang bị chấm một sao.\n> **Bản sửa:** \"Niềng răng trả góp không lãi, từ 1,5 triệu đồng mỗi tháng.\"\n> **Kết quả thường thấy:** ít tin nhắn hơn nhưng nhiều người phù hợp hơn. Đừng đo thành công chỉ bằng số tin nhắn.\n\n## 4. Mô hình AIDA\n\n**Chú ý, quan tâm, mong muốn, hành động.** Mỗi giai đoạn cần nội dung khác nhau. Yêu cầu khách mua ngay khi họ chưa biết bạn là ai thường lãng phí tiền.\n\nAIDA là khung gợi ý, khách thật có thể nhảy cóc hoặc quay lại. Sau khi mua, họ còn có thể chia sẻ, tạo ra vòng mới.\n\n## 5. Đẩy và kéo\n\n- **Đẩy:** thúc đẩy trung gian nhập và giới thiệu hàng, bằng chiết khấu, thưởng doanh số, đội bán hàng.\n- **Kéo:** quảng cáo đến người tiêu dùng để họ tự tìm hỏi.\n\n> [!EXAMPLE] Ví dụ 2: Nên đẩy hay kéo?\n> **Nước tăng lực mới vào kênh tạp hóa:** cần cả hai. Quảng cáo để khách hỏi, chiết khấu để tạp hóa chịu nhập. Chỉ kéo mà kệ trống thì khách mua hãng khác. Chỉ đẩy mà không ai hỏi thì hàng nằm yên.\n> **Máy nén khí công nghiệp:** chủ yếu là đẩy và bán hàng cá nhân, vì khách ít và cần tư vấn.\n> **Khóa học trực tuyến bán thẳng:** chủ yếu là kéo, vì không có trung gian.\n> **Quy tắc:** kênh càng dài càng cần đẩy, thương hiệu càng nổi tiếng thì kéo càng hiệu quả.\n\n## Tự kiểm tra trước khi sang bài sau\n\nNgân hàng tài trợ giải chạy bộ, được nhiều báo đưa tin. Đây là công cụ nào, và ưu điểm chính là gì?\n\n*Đáp án: quan hệ công chúng. Ưu điểm là đáng tin hơn vì tin do bên thứ ba đưa.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i08_art2",
      "moduleId": "mkt_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.2: Lập kế hoạch truyền thông từ mục tiêu đến đo lường",
      "summary": "Đi qua bảy bước lập kế hoạch, tính ngân sách theo nhiệm vụ và giữ đạo đức truyền thông.",
      "contentText": "> Câu hỏi của bài: **sếp đưa 50 triệu đồng và bảo \"làm cho nổi tiếng\". Bạn hỏi lại câu gì?**\n\nHọc xong bài này, bạn lập được kế hoạch truyền thông ngắn gọn có mục tiêu đo được và ngân sách có căn cứ *(CLO4, CLO5, CLO6)*.\n\n## 1. Bảy bước lập kế hoạch\n\n1. **Xác định công chúng mục tiêu.**\n2. **Đặt mục tiêu:** nhận biết, hiểu, thích, dùng thử hay mua lại.\n3. **Thiết kế thông điệp:** nói gì, nói thế nào.\n4. **Chọn kênh.**\n5. **Tính ngân sách.**\n6. **Phối hợp công cụ và lịch.**\n7. **Đo lường, điều chỉnh.**\n\nMục tiêu tốt có con số và thời hạn. \"Tăng nhận biết\" chưa phải mục tiêu. \"Tăng tỷ lệ sinh viên trong quận biết đến quán từ 15% lên 30% trong 3 tháng\" mới là mục tiêu.\n\n## 2. Thiết kế thông điệp\n\n- **Lý trí:** tính năng, giá, hiệu quả.\n- **Cảm xúc:** niềm vui, tự hào, nỗi lo.\n- **Đạo đức:** điều đúng nên làm.\n\nMột thông điệp chỉ nên mang **một** ý chính, một bằng chứng và một lời mời hành động.\n\n## 3. Bốn cách tính ngân sách\n\n| Cách | Ưu điểm | Nhược điểm |\n| :--- | :--- | :--- |\n| Theo khả năng | Đơn giản | Không gắn với mục tiêu |\n| Theo % doanh số | Dễ kiểm soát | Doanh số giảm lại cắt truyền thông |\n| Ngang đối thủ | Tham khảo ngành | Đối thủ có mục tiêu khác |\n| Theo mục tiêu và nhiệm vụ | Có căn cứ | Cần nhiều dữ liệu |\n\n> [!EXAMPLE] Ví dụ 1: Tính ngân sách theo nhiệm vụ\n> Trung tâm ngoại ngữ cần 60 học viên mới trong tháng 8. Học phí 3 triệu đồng, lãi gộp 40% là 1,2 triệu.\n> **Đi ngược từ mục tiêu:** cứ 4 người học thử thì 1 người đăng ký, cần 240 lượt học thử.\n> **Cứ 100 lượt vào trang thì 6 người đăng ký học thử:** cần 4.000 lượt truy cập.\n> **Chi phí mỗi lượt truy cập 5 nghìn đồng:** 20 triệu. Thêm nội dung 6 triệu, tờ rơi tại trường 4 triệu. Tổng 30 triệu đồng.\n> **Kiểm tra:** chi phí mỗi học viên là 500 nghìn đồng, thấp hơn lãi gộp 1,2 triệu. Kế hoạch có lời.\n> **Rủi ro:** nếu tỷ lệ đăng ký học thử chỉ là 3%, chi phí truy cập gấp đôi. Nên chạy thử tuần đầu với 3 triệu đồng.\n\nVậy câu cần hỏi lại sếp là: \"Nổi tiếng với ai, để họ làm gì, đến khi nào?\"\n\n## 4. Phối hợp và đo lường\n\n> [!EXAMPLE] Ví dụ 2: Lịch phối hợp ba tuần khai trương\n> **Tuần 1, chú ý:** video ngắn giới thiệu món đặc trưng, thư mời người viết ẩm thực trong khu vực.\n> **Tuần 2, quan tâm và mong muốn:** đánh giá thật của khách dùng thử, bản đồ chỉ đường, thực đơn.\n> **Tuần 3, hành động:** ưu đãi khai trương ba ngày, nhân viên được dặn hỏi \"anh chị biết quán qua đâu?\".\n> **Đo lường:** lượt tiếp cận tuần 1, lượt lưu bài và tìm đường tuần 2, số hóa đơn và nguồn biết đến tuần 3.\n> **Điều quan trọng:** đo theo mục tiêu của từng tuần. Chê video tuần 1 vì \"chưa ra đơn\" là dùng sai thước.\n\n> [!TIP] Góc nhìn Việt Nam: chọn kênh theo số liệu, không theo cảm tính\n> Theo DataReportal (báo cáo Digital 2026, tháng 10/2025), quảng cáo trên Facebook có thể tiếp cận 79,0 triệu tài khoản tại Việt Nam, TikTok 76,1 triệu tài khoản từ 18 tuổi trở lên, YouTube 62,1 triệu, còn Instagram chỉ 11,7 triệu.\n> Nhưng con số lớn hơn không tự động là kênh tốt hơn. Nếu khách của bạn là nhóm thích thời trang ở đô thị lớn, 11,7 triệu tài khoản Instagram có thể đúng người hơn. Hãy bắt đầu từ công chúng mục tiêu, rồi mới chọn kênh.\n> Nguồn: [DataReportal, Digital 2026 Vietnam](https://datareportal.com/reports/digital-2026-vietnam).\n\n## 5. Đạo đức trong truyền thông\n\n- **Không nói sai, không thổi phồng**, nhất là với thực phẩm, mỹ phẩm, sức khỏe, tài chính.\n- **Người có ảnh hưởng phải nói rõ** khi được trả tiền và không giới thiệu thứ mình chưa kiểm chứng.\n- **Không dụ bằng món rẻ rồi báo hết** để bán món đắt.\n- **Không gây sợ hãi quá mức** hoặc chê bai ngoại hình.\n- **Không nhắm vào trẻ em** bằng cách khiến các em ép cha mẹ mua.\n\nKhi sai, hãy xin lỗi rõ ràng, nói cách khắc phục và làm thật. Xóa bình luận thường làm khủng hoảng lớn hơn.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Coi IMC là dùng thật nhiều kênh.** Trọng tâm là **nhất quán**.\n> **Chọn kênh trước khi xác định công chúng.** Kênh là bước 4.\n> **Đảo AIDA.** Thứ tự là chú ý, quan tâm, mong muốn, hành động.\n\n## Tự kiểm tra cuối chương\n\nCần 30 khách mới. Tỷ lệ mua là 5% số lượt truy cập, mỗi lượt tốn 4 nghìn đồng. Ngân sách truy cập là bao nhiêu, chi phí mỗi khách mới là bao nhiêu?\n\n*Đáp án: cần 600 lượt, tốn 2,4 triệu đồng, tức 80 nghìn đồng mỗi khách.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Marketing](https://openstax.org/details/books/principles-marketing), phần truyền thông marketing tích hợp.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i08_fc",
      "moduleId": "mkt_m08",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 8: Truyền thông Marketing Tích hợp IMC (6 thẻ)",
      "summary": "Ôn nhanh 5 công cụ IMC, AIDA, ngân sách và Push vs Pull.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mkt_fc8_1",
            "front": "5 công cụ chính trong Xúc tiến Hỗn hợp (IMC)",
            "back": "Quảng cáo (Advertising), Khuyến mãi (Sales Promotion), PR, Bán hàng cá nhân (Personal Selling), Marketing trực tiếp & số."
          },
          {
            "id": "mkt_fc8_2",
            "front": "Mô hình AIDA gồm 4 giai đoạn nào?",
            "back": "Attention (Chú ý) → Interest (Quan tâm) → Desire (Mong muốn) → Action (Hành động mua)."
          },
          {
            "id": "mkt_fc8_3",
            "front": "Khác biệt cốt lõi giữa Quảng cáo và Khuyến mãi?",
            "back": "Quảng cáo đưa ra LÝ DO để mua (xây dựng thương hiệu dài hạn); Khuyến mãi đưa ra ĐỘNG LỰC để mua NGAY (tăng doanh số ngắn hạn)."
          },
          {
            "id": "mkt_fc8_4",
            "front": "Chiến lược Đẩy (Push) vs Kéo (Pull)",
            "back": "Push: tập trung đẩy hàng qua trung gian (chiết khấu, bán hàng cá nhân); Pull: quảng cáo trực tiếp đến người tiêu dùng để họ chủ động hỏi mua."
          },
          {
            "id": "mkt_fc8_5",
            "front": "Phương pháp lập ngân sách IMC khoa học nhất là gì?",
            "back": "Phương pháp theo Mục tiêu và Nhiệm vụ (Objective-and-Task Method) — gắn chi phí trực tiếp với mục tiêu cần đạt."
          },
          {
            "id": "mkt_fc8_6",
            "front": "Ưu thế nổi bật nhất của Quan hệ Công chúng (PR) so với Quảng cáo",
            "back": "Độ tin cậy (Credibility) cao hơn trong mắt công chúng vì thông tin thường xuất hiện dưới dạng tin tức/bài viết khách quan."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i08_quiz",
      "moduleId": "mkt_m08",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 8: Truyền thông Marketing Tích hợp (8 câu • 14 phút)",
      "summary": "Kiểm tra kiến thức về 5 công cụ IMC, chiến lược Push/Pull và hoạch định ngân sách.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "mkt_q8_1",
            "type": "SINGLE_CHOICE",
            "content": "Công cụ IMC nào đặc biệt hiệu quả trong việc kích thích hành vi mua NGAY LẬP TỨC trong ngắn hạn?",
            "options": [
              {
                "id": "c",
                "text": "Xây dựng bộ nhận diện thương hiệu"
              },
              {
                "id": "a",
                "text": "Khuyến mãi (Sales Promotion — voucher, giảm giá, tặng kèm)"
              },
              {
                "id": "d",
                "text": "Báo cáo phát triển bền vững"
              },
              {
                "id": "b",
                "text": "Quan hệ công chúng (PR)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sales Promotion cung cấp động lực ngắn hạn để thúc đẩy chuyển đổi tức thì.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "mkt_q8_2",
            "type": "SINGLE_CHOICE",
            "content": "Một hãng sữa chạy TVC và TikTok mạnh mẽ nhắm thẳng vào các bà mẹ bỉm sữa để họ ra siêu thị hỏi mua thương hiệu của hãng. Đây là chiến lược nào?",
            "options": [
              {
                "id": "d",
                "text": "Chiến lược Thu hoạch"
              },
              {
                "id": "c",
                "text": "Chiến lược Hớt váng"
              },
              {
                "id": "b",
                "text": "Chiến lược Kéo (Pull Strategy)"
              },
              {
                "id": "a",
                "text": "Chiến lược Đẩy (Push Strategy)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tạo sức hút trực tiếp từ người tiêu dùng cuối để kéo hàng qua hệ thống bán lẻ là Pull Strategy.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "mkt_q8_3",
            "type": "SINGLE_CHOICE",
            "content": "Trong 4 phương pháp xác định ngân sách truyền thông, phương pháp nào được đánh giá là logic và khoa học nhất?",
            "options": [
              {
                "id": "c",
                "text": "Ngang bằng đối thủ cạnh tranh"
              },
              {
                "id": "a",
                "text": "Theo khả năng chi trả (Affordable)"
              },
              {
                "id": "d",
                "text": "Theo mục tiêu và nhiệm vụ (Objective-and-Task)"
              },
              {
                "id": "b",
                "text": "Theo tỷ lệ % doanh số"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Objective-and-Task xác định rõ mục tiêu truyền thông, liệt kê nhiệm vụ cần làm rồi ước tính chi phí tương ứng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "mkt_q8_4",
            "type": "SINGLE_CHOICE",
            "content": "Công cụ IMC nào phát huy hiệu quả CAO NHẤT khi bán các hệ thống máy móc công nghiệp B2B giá trị lớn cần đàm phán sâu?",
            "options": [
              {
                "id": "b",
                "text": "Tờ rơi đại trà"
              },
              {
                "id": "a",
                "text": "Bán hàng cá nhân (Personal Selling)"
              },
              {
                "id": "d",
                "text": "Billboard ngoài trời"
              },
              {
                "id": "c",
                "text": "Voucher giảm 10.000đ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Personal Selling cho phép tương tác trực tiếp, tư vấn kỹ thuật chuyên sâu và xây dựng niềm tin dài hạn với Buying Center.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "mkt_q8_5",
            "type": "SINGLE_CHOICE",
            "content": "Mục tiêu cốt lõi của chữ \"I\" (Integrated — Tích hợp) trong IMC là gì?",
            "options": [
              {
                "id": "b",
                "text": "Đảm bảo mọi điểm chạm truyền thông phát đi thông điệp thống nhất, bổ trợ lẫn nhau về thương hiệu"
              },
              {
                "id": "c",
                "text": "Loại bỏ hoàn toàn quảng cáo truyền thống"
              },
              {
                "id": "d",
                "text": "Tăng số lượng nhân viên bán hàng gấp đôi"
              },
              {
                "id": "a",
                "text": "Chỉ dùng duy nhất một kênh truyền thông để tiết kiệm tiền"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "IMC phối hợp các công cụ để khách hàng nhận được thông điệp nhất quán xuyên suốt mọi điểm chạm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "mkt_q8_6",
            "type": "SINGLE_CHOICE",
            "content": "Trong mô hình AIDA, giai đoạn đứng ngay sau \"Attention\" (Thu hút sự chú ý) là gì?",
            "options": [
              {
                "id": "c",
                "text": "Desire (Khơi gợi mong muốn)"
              },
              {
                "id": "d",
                "text": "Loyalty (Trung thành)"
              },
              {
                "id": "a",
                "text": "Action (Hành động)"
              },
              {
                "id": "b",
                "text": "Interest (Tạo sự quan tâm/thích thú)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Trình tự chuẩn: Attention → Interest → Desire → Action.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "mkt_q8_7",
            "type": "SINGLE_CHOICE",
            "content": "Cần 50 đơn hàng. Cứ 100 lượt truy cập có 2 đơn, mỗi lượt truy cập tốn 3 nghìn đồng, lãi gộp mỗi đơn 120 nghìn. Nhận xét nào đúng?",
            "options": [
              {
                "id": "b",
                "text": "Cần 7,5 triệu đồng và có lời vì được 50 đơn"
              },
              {
                "id": "d",
                "text": "Cần 3 triệu đồng, chi phí mỗi đơn 60 nghìn"
              },
              {
                "id": "a",
                "text": "Cần 7,5 triệu đồng, chi phí mỗi đơn 150 nghìn nên lỗ, phải cải thiện tỷ lệ mua hoặc giá mỗi lượt"
              },
              {
                "id": "c",
                "text": "Cần 300 nghìn đồng và có lời"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "50 đơn cần 2.500 lượt, tốn 7,5 triệu, tức 150 nghìn mỗi đơn, cao hơn lãi gộp 120 nghìn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "mkt_q8_8",
            "type": "SINGLE_CHOICE",
            "content": "Một người có ảnh hưởng nhận tiền giới thiệu kem dưỡng da mà chưa dùng thử, và không muốn ghi đây là quảng cáo. Thương hiệu nên:",
            "options": [
              {
                "id": "d",
                "text": "Viết sẵn lời khen để đăng cho nhanh"
              },
              {
                "id": "b",
                "text": "Đồng ý vì trách nhiệm thuộc về người đăng"
              },
              {
                "id": "c",
                "text": "Chỉ ghi chú \"hợp tác\" ở cuối phần bình luận"
              },
              {
                "id": "a",
                "text": "Yêu cầu dùng thử thật và ghi rõ nội dung được tài trợ, nếu không thì không hợp tác"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Che giấu quan hệ tài trợ và khen sản phẩm chưa dùng đánh lừa người xem. Thương hiệu cũng chịu trách nhiệm về nội dung mình thuê.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i08_assign",
      "moduleId": "mkt_m08",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Làm việc nhóm: Phân tích PESTEL, Hành vi Khách hàng & Chiến lược STP (10%)",
      "summary": "Nộp báo cáo nhóm phân tích bối cảnh thị trường và thiết kế STP cho một thương hiệu thực tế tại Việt Nam (Rubric 3 tiêu chí).",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung và lập luận phải do bạn viết. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu Bài tập Làm việc nhóm (Trọng số 10% Quá trình • Đóng góp CLO2, CLO3, CLO4, CLO6)\n\nNhóm (4–6 sinh viên) chọn một thương hiệu đang kinh doanh tại Việt Nam và nộp báo cáo gồm 3 phần:\n1. **Phân tích Môi trường Marketing:** Đánh giá tác động của ít nhất 3 yếu tố **PESTEL** và 3 lực lượng **Vi mô** đến ngành hàng (có số liệu dẫn chứng).\n2. **Phân tích Hành vi Khách hàng:** Xác định chân dung khách hàng mục tiêu (B2C hoặc B2B) và mô tả hành trình ra quyết định mua.\n3. **Chiến lược STP:** Phân khúc thị trường, chọn thị trường mục tiêu, vẽ **Bản đồ nhận thức (Perceptual Map)** và viết **Tuyên ngôn định vị** chuẩn cấu trúc.\n\n*Đính kèm link Google Docs / Canva / PDF công khai kèm bảng phân công tỷ lệ đóng góp của từng thành viên.*",
      "config": {
        "maxPoints": 10,
        "submissionHint": "Dán link Google Docs / Canva / Google Drive (chế độ Ai có đường dẫn đều xem được)...",
        "rubric": [
          {
            "criterion": "Ý thức tổ chức & Kỷ luật nhóm (Phân công, họp nhóm, đúng hạn)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Tham gia đầy đủ các buổi thảo luận, có biên bản phân công rõ ràng và hoàn thành đúng tiến độ."
          },
          {
            "criterion": "Chất lượng học thuật & Tư duy phân tích (PESTEL, Hành vi & STP)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Vận dụng chính xác mô hình PESTEL, hành vi mua và STP; lập luận logic, có dẫn chứng dữ liệu thực tế."
          },
          {
            "criterion": "Tinh thần hợp tác, Sáng tạo & Đóng góp giải quyết vấn đề",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Đề xuất góc nhìn định vị khác biệt, phối hợp nhịp nhàng và phản biện xây dựng trong nhóm."
          }
        ]
      },
      "estimatedMinutes": 45,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=BZLUEKnMfIY",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i09_art",
      "moduleId": "mkt_m09",
      "itemType": "ARTICLE",
      "title": "Bài 9.1: Digital marketing và bộ công cụ cơ bản",
      "summary": "So sánh marketing truyền thống với số, hiểu vai trò từng công cụ và chọn bộ kênh phù hợp.",
      "contentText": "> Câu hỏi của bài: **cửa hàng nhỏ chỉ có 5 triệu đồng mỗi tháng. Làm website, chạy quảng cáo hay quay video?**\n\nHọc xong bài này, bạn phân biệt được kênh sở hữu, kênh trả tiền, kênh lan tỏa và chọn được bộ công cụ cho một doanh nghiệp nhỏ *(CLO1, CLO5)*.\n\n## 1. Digital marketing là gì?\n\n**Digital marketing** là dùng công cụ và kênh số để tạo giá trị, tiếp cận và giữ khách hàng. Nguyên lý không đổi: vẫn phải hiểu khách, chọn phân khúc, định vị. Cái mới là tốc độ, khả năng đo và tương tác hai chiều.\n\n| | Truyền thống | Số |\n| :--- | :--- | :--- |\n| Hướng thông tin | Một chiều | Hai chiều |\n| Nhắm mục tiêu | Theo khu vực, chương trình | Theo hành vi, mối quan tâm |\n| Đo lường | Chậm, ước lượng | Nhanh, chi tiết |\n| Điều chỉnh | Khó sau khi phát | Bất cứ lúc nào |\n\nHai cách bổ sung cho nhau. Biển hiệu đẹp ngay cổng trường vẫn rất hiệu quả với quán ăn sinh viên. Và \"đo được\" không có nghĩa là \"đo đúng\", như Bài 9.2 sẽ cho thấy.\n\n## 2. Ba loại kênh\n\n- **Kênh sở hữu:** website, danh sách email, cửa hàng. Bạn kiểm soát.\n- **Kênh trả tiền:** quảng cáo tìm kiếm, mạng xã hội. Có ngay, hết tiền là dừng.\n- **Kênh lan tỏa:** đánh giá, chia sẻ, báo chí. Đáng tin nhất, khó điều khiển nhất.\n\nTrang mạng xã hội nằm ở giữa: bạn đăng được nhưng nền tảng quyết định ai thấy. Vì vậy đừng xây cả doanh nghiệp trên \"đất thuê\".\n\n## 3. Các công cụ phổ biến\n\n- **Website:** nơi tập trung thông tin và bán hàng.\n- **SEO:** giúp trang xuất hiện tự nhiên khi khách tìm. Chậm, bền.\n- **Quảng cáo tìm kiếm:** bắt được người đang có nhu cầu.\n- **Quảng cáo mạng xã hội:** gợi nhu cầu cho người chưa tìm.\n- **Nội dung:** bài viết, video hữu ích.\n- **Email, tin nhắn:** giữ khách cũ, chi phí thấp, cần sự đồng ý.\n- **Tiếp thị liên kết:** trả hoa hồng khi có đơn.\n\n| Khách đang ở | Công cụ hợp |\n| :--- | :--- |\n| Chưa biết mình cần | Video ngắn, quảng cáo mạng xã hội |\n| Đang tìm hiểu | SEO, bài hướng dẫn, đánh giá |\n| Sẵn sàng mua | Quảng cáo tìm kiếm, sàn, trang sản phẩm rõ ràng |\n| Đã mua | Email, nhóm khách hàng, chương trình thành viên |\n\n> [!EXAMPLE] Ví dụ 1: Kế hoạch 5 triệu đồng cho tiệm sửa điện thoại\n> **Phân tích khách:** khi điện thoại hỏng, người ta tìm \"sửa điện thoại gần đây\" và cần ngay.\n> **Ưu tiên 1, miễn phí:** hồ sơ doanh nghiệp trên Google có giờ mở cửa, ảnh thật, xin khách hài lòng để lại đánh giá.\n> **Ưu tiên 2, 3 triệu đồng:** quảng cáo tìm kiếm trong bán kính 5 km, chỉ chạy giờ mở cửa.\n> **Ưu tiên 3, 1 triệu đồng:** một trang web đơn giản có bảng giá.\n> **Ưu tiên 4, 1 triệu đồng:** hai video ngắn mỗi tháng về mẹo giữ pin.\n> **Vì sao không dồn vào video lan truyền:** người xem ở tỉnh khác không mang điện thoại đến tiệm được.\n\n> [!EXAMPLE] Ví dụ 2: Cũng 5 triệu đồng, nhưng là tiệm bánh sinh nhật\n> **Phân tích khách:** chọn bằng mắt, đặt trước vài ngày, hay hỏi bạn bè.\n> **Ưu tiên 1:** ảnh và video bánh thật trên mạng xã hội, đăng đều.\n> **Ưu tiên 2, 3 triệu đồng:** quảng cáo đến phụ huynh trong quận.\n> **Ưu tiên 3:** nhắn tin nhắc khách cũ trước sinh nhật năm sau 10 ngày, với người đã đồng ý nhận tin.\n> **So sánh:** cùng ngân sách, hai bộ công cụ khác hẳn. Công cụ đi theo hành vi khách hàng, không đi theo trào lưu.\n\n## Tự kiểm tra trước khi sang bài sau\n\nDanh sách 2.000 email khách đã mua thuộc loại kênh nào? Vì sao đáng giá hơn 2.000 lượt theo dõi?\n\n*Đáp án: kênh sở hữu. Doanh nghiệp liên hệ trực tiếp được mà không phụ thuộc thuật toán, và những người này đã từng mua.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i09_art2",
      "moduleId": "mkt_m09",
      "itemType": "ARTICLE",
      "title": "Bài 9.2: Đọc chỉ số để ra quyết định, và tôn trọng dữ liệu của khách",
      "summary": "Tính CTR, CPC, CPM, CR, CPA, ROAS, ROI và áp dụng nguyên tắc bảo vệ dữ liệu cá nhân.",
      "contentText": "> Câu hỏi của bài: **quảng cáo A có tỷ lệ nhấp cao gấp đôi quảng cáo B. Vì sao vẫn nên tắt A?**\n\nHọc xong bài này, bạn tính được các chỉ số chính, chọn được quảng cáo có lời và biết giới hạn khi dùng dữ liệu khách hàng *(CLO1, CLO5, CLO6)*.\n\n## 1. Chuỗi chỉ số\n\n$$CTR = \\frac{\\text{Lượt nhấp}}{\\text{Lượt hiển thị}} \\qquad CPC = \\frac{\\text{Chi phí}}{\\text{Lượt nhấp}} \\qquad CPM = \\frac{\\text{Chi phí}}{\\text{Lượt hiển thị}} \\times 1\\,000$$\n\n$$CR = \\frac{\\text{Số đơn}}{\\text{Lượt nhấp}} \\qquad CPA = \\frac{\\text{Chi phí}}{\\text{Số đơn}} \\qquad ROAS = \\frac{\\text{Doanh thu}}{\\text{Chi phí quảng cáo}}$$\n\n$$ROI = \\frac{\\text{Lợi nhuận gộp} - \\text{Chi phí marketing}}{\\text{Chi phí marketing}} \\times 100\\%$$\n\n**ROAS** dùng doanh thu, **ROI** dùng lợi nhuận. ROAS bằng 3 nghe hay nhưng vẫn có thể lỗ nếu lãi gộp chỉ 25%.\n\n> [!EXAMPLE] Ví dụ 1: Quảng cáo nào nên giữ?\n> Mỗi quảng cáo chi 5 triệu đồng. Lãi gộp 100 nghìn đồng mỗi đơn.\n> **A:** 100.000 hiển thị, 4.000 nhấp, 40 đơn. **B:** 100.000 hiển thị, 2.000 nhấp, 80 đơn.\n> **CTR:** A 4%, B 2%. **CPC:** A 1.250 đồng, B 2.500 đồng. A có vẻ tốt hơn.\n> **CR:** A 1%, B 4%. **CPA:** A 125 nghìn, B 62,5 nghìn đồng.\n> **ROI:** A là $(4 - 5)/5 = -20\\%$. B là $(8 - 5)/5 = +60\\%$.\n> **Giải thích:** A có tiêu đề giật gân, nhiều người tò mò nhưng không có nhu cầu.\n> **Quyết định:** tắt A, giữ B. Chỉ số càng gần tiền càng đáng tin.\n\n## 2. Bốn cái bẫy khi đọc số\n\n- **Mẫu quá nhỏ:** 3 đơn so với 2 đơn không nói lên điều gì.\n- **Tính công cho lần nhấp cuối:** khách xem video tuần trước, hôm nay tìm tên thương hiệu rồi mua. Quảng cáo tìm kiếm nhận hết công.\n- **Số đẹp nhưng vô ích:** lượt thích không trả được tiền thuê nhà.\n- **Quên chi phí khác:** hoàn hàng, phí sàn, công sản xuất nội dung.\n\n> [!EXAMPLE] Ví dụ 2: Tìm điểm nghẽn trước khi tăng tiền\n> Cửa hàng chi 10 triệu đồng: 200.000 hiển thị, 4.000 nhấp, 40 đơn, mỗi đơn lãi gộp 180 nghìn.\n> **ROI hiện tại:** $(7{,}2 - 10)/10 = -28\\%$.\n> **Nếu tăng ngân sách gấp đôi:** lỗ cũng gấp đôi.\n> **Nếu sửa trang sản phẩm để CR từ 1% lên 2%:** 80 đơn, lãi gộp 14,4 triệu, ROI là $+44\\%$.\n> **Nếu giảm CPC từ 2.500 xuống 2.000 đồng:** được 5.000 nhấp, 50 đơn, lãi 9 triệu, vẫn lỗ 10%.\n> **Kết luận:** sửa trang trước, tăng tiền sau.\n\n**Thử nghiệm A/B:** đổi **một** yếu tố, chia người xem ngẫu nhiên, chạy đủ lâu rồi mới kết luận.\n\n## 3. Đạo đức và pháp luật về dữ liệu\n\n> [!TIP] Góc nhìn Việt Nam: Luật Bảo vệ dữ liệu cá nhân\n> Luật số 91/2025/QH15 có hiệu lực từ ngày 01/01/2026. Theo luật, sự đồng ý của chủ thể dữ liệu phải tự nguyện, rõ ràng cho từng mục đích, và **im lặng không được coi là đồng ý**. Luật cũng cấm mua, bán dữ liệu cá nhân, trừ trường hợp luật có quy định khác.\n> Với người làm marketing: ô đồng ý không được đánh dấu sẵn, và mua \"danh sách 10.000 số điện thoại khách tiềm năng\" là việc không được làm.\n> Nguồn: [Thư viện Pháp luật, Luật 91/2025/QH15](https://thuvienphapluat.vn/van-ban/Bo-may-hanh-chinh/Luat-Bao-ve-du-lieu-ca-nhan-2025-so-91-2025-QH15-625628.aspx).\n\nNăm nguyên tắc thực hành:\n\n- Chỉ thu thập điều **cần dùng**.\n- Nói rõ dùng để làm gì, cho phép rút lại đồng ý dễ như khi đồng ý.\n- Giữ an toàn, xóa khi không còn cần.\n- Không dùng **thiết kế đánh lừa**: nút hủy giấu kín, đồng hồ đếm ngược giả.\n- Không mua đánh giá, lượt theo dõi hay nhấp chuột ảo.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm mẫu số của CTR và CR.** CTR chia cho lượt **hiển thị**, CR chia cho lượt **nhấp** hoặc truy cập.\n> **Quên nhân 1.000 khi tính CPM.**\n> **Lấy doanh thu tính ROI.** Phải dùng lợi nhuận gộp.\n\n## Tự kiểm tra cuối chương\n\nChi 6 triệu đồng, có 3.000 lượt nhấp, 60 đơn, mỗi đơn doanh thu 400 nghìn, lãi gộp 150 nghìn. Tính CPA, ROAS, ROI.\n\n*Đáp án: CPA = 100 nghìn đồng; ROAS = 24/6 = 4; ROI = (9 − 6)/6 = 50%.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Marketing](https://openstax.org/details/books/principles-marketing), phần marketing số và mạng xã hội.\n- [Google Trends](https://trends.google.com/trends/), công cụ xem mức độ quan tâm theo thời gian.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i09_fc",
      "moduleId": "mkt_m09",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 9: Digital Marketing & Chỉ số KPI (6 thẻ)",
      "summary": "Ôn nhanh SEO, PPC, Affiliate và các công thức CPM, CTR, CPC, CR, ROI.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mkt_fc9_1",
            "front": "CTR (Click-Through Rate) đo lường điều gì?",
            "back": "Tỷ lệ phần trăm người nhấp vào quảng cáo/liên kết trên tổng số lượt hiển thị: CTR = (Clicks / Impressions) × 100%."
          },
          {
            "id": "mkt_fc9_2",
            "front": "CPM (Cost Per Mille) là gì?",
            "back": "Chi phí doanh nghiệp phải trả cho mỗi 1.000 lượt hiển thị quảng cáo — thường dùng cho mục tiêu tăng nhận biết thương hiệu."
          },
          {
            "id": "mkt_fc9_3",
            "front": "CR (Conversion Rate — Tỷ lệ chuyển đổi)",
            "back": "Tỷ lệ khách truy cập thực hiện hành động mục tiêu (mua hàng, điền form, đăng ký) trên tổng số lượt truy cập."
          },
          {
            "id": "mkt_fc9_4",
            "front": "SEO khác PPC (Paid Search) ở điểm nào?",
            "back": "SEO tối ưu lưu lượng tự nhiên (miễn phí mỗi click, bền vững dài hạn); PPC trả phí theo từng lượt nhấp (lên top nhanh ngay lập tức)."
          },
          {
            "id": "mkt_fc9_5",
            "front": "Affiliate Marketing (Tiếp thị liên kết) hoạt động ra sao?",
            "back": "Đối tác (KOC/Publisher) quảng bá sản phẩm qua link theo dõi và chỉ nhận hoa hồng khi phát sinh đơn hàng hoặc hành động chuyển đổi thực tế."
          },
          {
            "id": "mkt_fc9_6",
            "front": "Công thức ROI Marketing",
            "back": "ROI = [(Lợi nhuận gộp từ chiến dịch - Chi phí Marketing) / Chi phí Marketing] × 100%."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i09_quiz",
      "moduleId": "mkt_m09",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 9: Digital marketing và chỉ số đo lường (7 câu • 12 phút)",
      "summary": "Kiểm tra cách chọn công cụ, tính chỉ số và nguyên tắc dữ liệu.",
      "contentText": "",
      "config": {
        "questions": [
          {
            "id": "mkt_q9_1",
            "type": "SINGLE_CHOICE",
            "content": "CPM cho biết điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Chi phí cho 1.000 lượt hiển thị"
              },
              {
                "id": "c",
                "text": "Chi phí cho mỗi đơn hàng"
              },
              {
                "id": "d",
                "text": "Tỷ lệ nhấp trên lượt hiển thị"
              },
              {
                "id": "b",
                "text": "Chi phí cho mỗi lượt nhấp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "CPM = chi phí / lượt hiển thị × 1.000. Chi phí mỗi lượt nhấp là CPC, chi phí mỗi đơn là CPA.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "mkt_q9_2",
            "type": "SINGLE_CHOICE",
            "content": "Danh sách email khách hàng đã đồng ý nhận tin là loại kênh nào?",
            "options": [
              {
                "id": "c",
                "text": "Kênh lan tỏa"
              },
              {
                "id": "a",
                "text": "Kênh sở hữu"
              },
              {
                "id": "b",
                "text": "Kênh trả tiền"
              },
              {
                "id": "d",
                "text": "Kênh trung gian bán buôn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Doanh nghiệp tự kiểm soát danh sách này và liên hệ trực tiếp, không phụ thuộc vào thuật toán hay ngân sách quảng cáo.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "mkt_q9_3",
            "type": "SINGLE_CHOICE",
            "content": "Quảng cáo chi 4 triệu đồng, có 2.000 lượt nhấp và 50 đơn, mỗi đơn lãi gộp 100 nghìn đồng. ROI là:",
            "options": [
              {
                "id": "b",
                "text": "125%"
              },
              {
                "id": "c",
                "text": "−20%"
              },
              {
                "id": "a",
                "text": "25%"
              },
              {
                "id": "d",
                "text": "2,5%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lãi gộp là 5 triệu, ROI = (5 − 4)/4 = 25%. 2,5% là tỷ lệ chuyển đổi, 125% là do quên trừ chi phí.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "mkt_q9_4",
            "type": "SINGLE_CHOICE",
            "content": "Quảng cáo có CTR cao nhưng tỷ lệ chuyển đổi rất thấp. Việc nên kiểm tra trước là:",
            "options": [
              {
                "id": "d",
                "text": "Tắt website và chỉ dùng mạng xã hội"
              },
              {
                "id": "c",
                "text": "Đổi màu logo"
              },
              {
                "id": "b",
                "text": "Tăng ngân sách để có thêm lượt nhấp"
              },
              {
                "id": "a",
                "text": "Nội dung quảng cáo có hứa đúng với trang đích và đúng khách mục tiêu không"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nhiều người nhấp nhưng không mua thường do lời hứa không khớp với trang đích hoặc thu hút sai người. Tăng tiền chỉ làm lỗ nhiều hơn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "mkt_q9_5",
            "type": "SINGLE_CHOICE",
            "content": "Một cửa hàng có doanh thu từ quảng cáo gấp 3 lần chi phí quảng cáo nhưng vẫn lỗ. Lý do hợp lý nhất là:",
            "options": [
              {
                "id": "a",
                "text": "Biên lãi gộp thấp hơn một phần ba doanh thu"
              },
              {
                "id": "c",
                "text": "Lượt hiển thị quá nhiều"
              },
              {
                "id": "b",
                "text": "Chỉ số ROAS luôn sai"
              },
              {
                "id": "d",
                "text": "Tỷ lệ nhấp lớn hơn tỷ lệ chuyển đổi"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "ROAS bằng 3 nghĩa là chi quảng cáo chiếm 33,3% doanh thu. Nếu lãi gộp dưới mức đó thì chưa đủ bù chi phí quảng cáo.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "mkt_q9_6",
            "type": "SINGLE_CHOICE",
            "content": "Theo Luật Bảo vệ dữ liệu cá nhân của Việt Nam, sự im lặng của khách hàng được hiểu là:",
            "options": [
              {
                "id": "d",
                "text": "Đồng ý nếu đã mua hàng"
              },
              {
                "id": "a",
                "text": "Không phải là sự đồng ý"
              },
              {
                "id": "c",
                "text": "Đồng ý trong 30 ngày"
              },
              {
                "id": "b",
                "text": "Đồng ý cho mọi mục đích"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sự đồng ý phải tự nguyện, rõ ràng cho từng mục đích. Im lặng hoặc ô đánh dấu sẵn không phải là đồng ý.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "mkt_q9_7",
            "type": "SINGLE_CHOICE",
            "content": "Một đối tác chào bán danh sách 20.000 số điện thoại \"khách tiềm năng\" giá rẻ. Quyết định đúng là:",
            "options": [
              {
                "id": "b",
                "text": "Mua và chỉ gửi mỗi người một tin"
              },
              {
                "id": "d",
                "text": "Nhờ công ty khác mua hộ"
              },
              {
                "id": "a",
                "text": "Từ chối, xây danh sách riêng từ những người tự đăng ký"
              },
              {
                "id": "c",
                "text": "Mua nhưng xóa tên, giữ số điện thoại"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mua bán dữ liệu cá nhân bị luật cấm. Danh sách người tự đăng ký cũng hiệu quả hơn vì họ thật sự quan tâm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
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
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i09_assign",
      "moduleId": "mkt_m09",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Thuyết trình Giữa kỳ: Kế hoạch Marketing Mix 4Ps & Digital (20%)",
      "summary": "Trình bày trọn bộ kế hoạch 4Ps + IMC + Digital Marketing (chấm theo đúng Rubric 9 tiêu chí Phụ lục 2 Đề cương 077275).",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung và lập luận phải do bạn viết. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu Thuyết trình Giữa kỳ (Trọng số 20% • Đóng góp CLO1, CLO4, CLO5, CLO6)\n\nTiếp nối phần phân tích Môi trường & STP ở Chương 8, nhóm hoàn thiện và thuyết trình **Kế hoạch Marketing Mix 4Ps + Digital Marketing** cho thương hiệu đã chọn:\n1. **Product:** 3 cấp độ sản phẩm, chiến lược thương hiệu/bao bì và định hướng theo giai đoạn PLC.\n2. **Price:** Phương pháp định giá, chiến lược giá (hớt váng/thâm nhập/tâm lý) và tính **Điểm hòa vốn** minh họa.\n3. **Place:** Thiết kế kênh phân phối (cấp độ, cường độ) và giải pháp Omnichannel.\n4. **Promotion & Digital:** Phối hợp công cụ IMC + kênh Digital kèm mục tiêu KPI (CPM, CTR, CR, ROI).\n\n*Nộp link Slide trình chiếu (Canva/Google Slides/PowerPoint) kèm video thuyết trình (nếu học trực tuyến).*",
      "config": {
        "maxPoints": 10,
        "submissionHint": "Dán link Slide Canva / Google Slides / PowerPoint (chế độ công khai xem)...",
        "rubric": [
          {
            "criterion": "1. Cấu trúc bài thuyết trình rõ ràng, mạch lạc",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Bố cục mở đầu – thân bài (STP & 4Ps) – kết luận hợp lý, chuyển ý mượt mà."
          },
          {
            "criterion": "2. Độ chính xác và chiều sâu kiến thức chuyên môn",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Vận dụng chuẩn xác lý thuyết 4Ps, IMC, Digital Marketing; có công thức định giá/KPI và dữ liệu kiểm chứng."
          },
          {
            "criterion": "3. Hình thức & Thiết kế Slide trực quan, thẩm mỹ",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Slide gọn chữ, biểu đồ/hình ảnh rõ nét, thống nhất nhận diện, không lỗi chính tả."
          },
          {
            "criterion": "4. Phong thái, giọng nói & giao tiếp phi ngôn ngữ",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Tự tin, phát âm rõ, duy trì giao tiếp mắt, không đọc nguyên văn từ slide."
          },
          {
            "criterion": "5. Khả năng tương tác và thu hút người nghe",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Biết đặt câu hỏi mở, dẫn ví dụ thực tiễn hấp dẫn và khuấy động lớp học."
          },
          {
            "criterion": "6. Quản lý thời gian thuyết trình đúng quy định",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Phân bổ thời lượng hợp lý giữa các phần, kết thúc đúng khung giờ cho phép."
          },
          {
            "criterion": "7. Kỹ năng trả lời câu hỏi & phản biện (Q&A)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Lắng nghe cầu thị, trả lời trọng tâm, bảo vệ luận điểm bằng lý thuyết và dẫn chứng."
          },
          {
            "criterion": "8. Sự phối hợp đồng đều giữa các thành viên nhóm",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Chuyển giao lượt nói tự nhiên, mọi thành viên nắm rõ toàn bộ nội dung dự án."
          },
          {
            "criterion": "9. Tính sáng tạo, thực tiễn và trách nhiệm xã hội",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đề xuất ý tưởng Marketing khả thi, mới mẻ và tuân thủ đạo đức Marketing."
          }
        ]
      },
      "estimatedMinutes": 60,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_mktprin_077275",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-04-01T00:00:00.000Z",
      "updatedAt": "2026-04-01T00:00:00.000Z",
      "id": "mkt_i09_final",
      "moduleId": "mkt_m09",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (15 câu bao phủ 9 Chương • 20 phút • 60%)",
      "summary": "Bài thi thử tính giờ tổng hợp kiến thức cốt lõi từ Chương 1 đến Chương 9 theo chuẩn đánh giá Cuối kỳ 077275.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "mkt_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "[C1] Trong quy trình Marketing 5 bước của Kotler, 4 bước đầu nhằm tạo ra giá trị cho khách hàng, còn bước thứ 5 nhằm mục tiêu gì?",
            "options": [
              {
                "id": "b",
                "text": "Cắt giảm toàn bộ chi phí nghiên cứu thị trường"
              },
              {
                "id": "a",
                "text": "Thu lại giá trị từ khách hàng để tạo lợi nhuận và tài sản khách hàng"
              },
              {
                "id": "d",
                "text": "Thay đổi tên thương hiệu mỗi năm"
              },
              {
                "id": "c",
                "text": "Mở rộng nhà máy sản xuất hàng loạt"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bước 5 là \"Capture value from customers in return\" — thu lợi nhuận và customer equity từ mối quan hệ bền vững.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mkt_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "[C1] Việc người tiêu dùng Việt Nam ngày càng ưa chuộng sản phẩm ít đường, bao bì tái chế thuộc yếu tố nào trong mô hình PESTEL?",
            "options": [
              {
                "id": "a",
                "text": "Political & Legal"
              },
              {
                "id": "d",
                "text": "Thuộc môi trường vi mô nhà cung cấp"
              },
              {
                "id": "c",
                "text": "Chỉ thuộc yếu tố Công nghệ"
              },
              {
                "id": "b",
                "text": "Social (Xã hội) & Environmental (Môi trường)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Xu hướng lối sống sức khỏe thuộc Social và bảo vệ môi trường thuộc Environmental.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mkt_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "[C2] Một người mua căn hộ chung cư đầu tiên dành 6 tháng tìm hiểu pháp lý, so sánh 10 dự án và hỏi ý kiến người thân. Đây là hành vi mua nào?",
            "options": [
              {
                "id": "c",
                "text": "Mua phức tạp (Complex Buying Behavior)"
              },
              {
                "id": "a",
                "text": "Mua theo thói quen (Habitual)"
              },
              {
                "id": "d",
                "text": "Mua lặp lại thẳng"
              },
              {
                "id": "b",
                "text": "Mua tìm kiếm sự đa dạng (Variety-Seeking)"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mức độ tham gia rất cao + khác biệt lớn giữa các thương hiệu/dự án là Complex Buying Behavior.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mkt_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "[C3] Điểm khác biệt cốt lõi của cầu thị trường B2B so với B2C là gì?",
            "options": [
              {
                "id": "b",
                "text": "Khách hàng B2B luôn mua theo cảm tính cá nhân"
              },
              {
                "id": "a",
                "text": "Cầu B2B là cầu phái sinh, ít khách hàng hơn nhưng quy mô đơn hàng lớn và mua theo Buying Center"
              },
              {
                "id": "d",
                "text": "Thị trường B2B có số lượng người mua nhiều hơn dân số cả nước"
              },
              {
                "id": "c",
                "text": "Thị trường B2B không cần hợp đồng và thông số kỹ thuật"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "B2B đặc trưng bởi cầu phái sinh (derived demand), ít khách hàng nhưng giá trị lớn và quyết định tập thể.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mkt_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "[C4] Thứ tự đúng của mô hình chiến lược Marketing cốt lõi STP là gì?",
            "options": [
              {
                "id": "a",
                "text": "Định vị → Phân khúc → Chọn thị trường mục tiêu"
              },
              {
                "id": "c",
                "text": "Chọn mục tiêu → Định vị → Phân khúc"
              },
              {
                "id": "d",
                "text": "Quảng cáo → Bán hàng → Phân khúc"
              },
              {
                "id": "b",
                "text": "Phân khúc (Segmentation) → Chọn thị trường mục tiêu (Targeting) → Định vị (Positioning)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Luôn chia thị trường (S) → chọn phân khúc hấp dẫn nhất (T) → khắc họa hình ảnh khác biệt trong tâm trí phân khúc đó (P).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mkt_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "[C5] Trong 4 giai đoạn của Vòng đời Sản phẩm (PLC), cạnh tranh về giá thường trở nên gay gắt nhất ở giai đoạn nào?",
            "options": [
              {
                "id": "b",
                "text": "Bão hòa (Maturity)"
              },
              {
                "id": "c",
                "text": "Nghiên cứu ý tưởng"
              },
              {
                "id": "a",
                "text": "Giới thiệu (Introduction)"
              },
              {
                "id": "d",
                "text": "Trước khi tung ra thị trường"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Khi thị trường bão hòa, tăng trưởng chậm lại, các đối thủ giành giật thị phần dẫn tới cạnh tranh giá và khuyến mãi gay gắt.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mkt_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "[C6] Một cửa hàng bánh có định phí FC = 30.000.000đ/tháng, biến phí VC = 25.000đ/hộp, giá bán P = 75.000đ/hộp. Cần bán tối thiểu bao nhiêu hộp để hòa vốn?",
            "options": [
              {
                "id": "a",
                "text": "400 hộp"
              },
              {
                "id": "b",
                "text": "500 hộp"
              },
              {
                "id": "c",
                "text": "600 hộp"
              },
              {
                "id": "d",
                "text": "1.200 hộp"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Q_BE = 30.000.000 / (75.000 - 25.000) = 30.000.000 / 50.000 = 600 hộp.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mkt_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "[C6] Hãng công nghệ tung mẫu tai nghe chống ồn đột phá với mức giá rất cao để phục vụ nhóm khách hàng tiên phong, rồi mới giảm giá dần. Đây là chiến lược nào?",
            "options": [
              {
                "id": "c",
                "text": "Định giá theo gói"
              },
              {
                "id": "b",
                "text": "Định giá Hớt váng (Market-Skimming)"
              },
              {
                "id": "a",
                "text": "Định giá Thâm nhập (Penetration)"
              },
              {
                "id": "d",
                "text": "Định giá hòa vốn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đặt giá cao ban đầu để \"hớt\" phần lợi nhuận cao từ nhóm ít nhạy cảm giá là Market-Skimming.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mkt_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "[C7] Một thương hiệu mỹ phẩm thiên nhiên bán trực tiếp 100% qua Website và cửa hàng riêng của hãng không qua đại lý. Đây là kênh phân phối cấp mấy?",
            "options": [
              {
                "id": "b",
                "text": "Kênh cấp 1"
              },
              {
                "id": "c",
                "text": "Kênh cấp 2"
              },
              {
                "id": "d",
                "text": "Kênh cấp 3"
              },
              {
                "id": "a",
                "text": "Kênh cấp 0 (Trực tiếp — D2C)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Không có trung gian thương mại giữa nhà sản xuất và người tiêu dùng là kênh cấp 0 (Direct/D2C).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mkt_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "[C8] Hoạt động tài trợ học bổng cho sinh viên và tổ chức họp báo công bố dự án trồng rừng thuộc công cụ nào trong IMC?",
            "options": [
              {
                "id": "b",
                "text": "Quan hệ Công chúng (PR)"
              },
              {
                "id": "c",
                "text": "Bán hàng cá nhân"
              },
              {
                "id": "d",
                "text": "Định giá tâm lý"
              },
              {
                "id": "a",
                "text": "Khuyến mãi (Sales Promotion)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "CSR, tài trợ cộng đồng và họp báo xây dựng thiện cảm công chúng là hoạt động cốt lõi của PR.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "mkt_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "[C9] Một chiến dịch quảng cáo đạt 100.000 lượt hiển thị (Impressions) và 2.500 lượt nhấp (Clicks). Tỷ lệ nhấp (CTR) là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "0,25%"
              },
              {
                "id": "c",
                "text": "4,0%"
              },
              {
                "id": "b",
                "text": "2,5%"
              },
              {
                "id": "d",
                "text": "25%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "CTR = (2.500 / 100.000) × 100% = 2,5%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "mkt_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "[C9] Chiến dịch Digital chi 20 triệu đồng, mang lại lợi nhuận gộp 50 triệu đồng. Chỉ số ROI Marketing của chiến dịch là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "100%"
              },
              {
                "id": "c",
                "text": "250%"
              },
              {
                "id": "b",
                "text": "150%"
              },
              {
                "id": "d",
                "text": "60%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "ROI = [(50 - 20) / 20] × 100% = (30 / 20) × 100% = 150%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "mkt_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "[C1] Lãi suất tăng, nhiều khách hoãn mua xe máy trả góp. Cửa hàng xe nên xếp thay đổi này vào đâu và phản ứng thế nào?",
            "options": [
              {
                "id": "b",
                "text": "Yếu tố công nghệ; làm ứng dụng mới"
              },
              {
                "id": "a",
                "text": "Yếu tố kinh tế trong môi trường vĩ mô; đẩy mạnh dòng xe giá thấp và dịch vụ bảo dưỡng"
              },
              {
                "id": "d",
                "text": "Yếu tố xã hội; đổi màu xe"
              },
              {
                "id": "c",
                "text": "Môi trường vi mô; thay nhà cung cấp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lãi suất là yếu tố kinh tế vĩ mô, tác động đến sức mua. Phản ứng hợp lý là điều chỉnh danh mục sản phẩm và nguồn thu theo sức mua mới.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mkt_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "[C7] Hai đại lý cùng thành phố liên tục hạ giá để giành khách của nhau. Nhà sản xuất nên làm gì trước?",
            "options": [
              {
                "id": "b",
                "text": "Mở cửa hàng riêng cạnh hai đại lý"
              },
              {
                "id": "c",
                "text": "Ngừng sản xuất"
              },
              {
                "id": "d",
                "text": "Giữ im lặng vì đây là xung đột dọc"
              },
              {
                "id": "a",
                "text": "Xem lại cách chia khu vực, chính sách hỗ trợ và quy tắc khuyến mãi chung vì đây là xung đột ngang"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hai đại lý cùng cấp nên là xung đột ngang. Nguyên nhân thường là khu vực chồng lấn và luật chơi không rõ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mkt_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "[C8] Dòng chữ \"Đối tác tài trợ nội dung\" đặt đầu video của một người có ảnh hưởng nhằm mục đích gì?",
            "options": [
              {
                "id": "a",
                "text": "Giúp người xem biết đây là nội dung được trả tiền để tự đánh giá"
              },
              {
                "id": "d",
                "text": "Chuyển hết trách nhiệm sang người xem"
              },
              {
                "id": "b",
                "text": "Tăng điểm thuật toán"
              },
              {
                "id": "c",
                "text": "Thay cho giấy phép quảng cáo"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Minh bạch quan hệ tài trợ là yêu cầu đạo đức cơ bản. Nó không miễn trách nhiệm về tính đúng đắn của nội dung.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 5
    }
  ],
  "announcements": [
    {
      "id": "mkt_ann_01",
      "classId": "public_lms_mktprin_077275",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Nguyên lý Marketing (077275)",
      "content": "Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.2 (3 Tín chỉ • 9 Chương • Đề cương 077275), tích hợp 9 video YouTube học thuật, giáo trình Mở OpenStax & UMN, 54 Flashcards, 84 câu Quiz tính giờ và 2 bài tập Rubric thực chiến. Chúc bạn học tập hiệu quả!",
      "isPinned": true,
      "createdAt": "2026-04-01T00:00:00.000Z"
    }
  ]
}
MKTPRIN_SEED_JSON;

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
