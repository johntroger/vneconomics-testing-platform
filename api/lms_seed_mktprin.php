<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & Deep OER v2.0 Upgrader for the Open Free Course:
 * "Nguyên lý Marketing (077275)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/marketingPrinciplesLmsSeed.ts (10 modules, 32 published items).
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
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['mkt_i00_openstax']);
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
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.1 (Đề cương 077275 • 3 Tín chỉ • 9 Chương). Hệ thống hóa nền tảng Marketing hiện đại theo Kotler & Armstrong: Giá trị khách hàng & PESTEL, Hành vi B2C & B2B, STP, Chiến lược 4Ps (Sản phẩm, Định giá có công thức KaTeX, Phân phối, IMC) và Digital Marketing. Tích hợp 9 video YouTube, 54 Flashcards, 60 câu Quiz tính giờ và 2 dự án Rubric.",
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
          "activity": "Video 4Ps + Quy trình Marketing, CRM, PESTEL & Vi mô + 6 Flashcards + Quiz C1"
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Hành vi Mua hàng Người tiêu dùng (B2C)",
          "activity": "Video B2C + 4 nhóm yếu tố, Quy trình mua 5 bước & Đạo đức + 6 Flashcards + Quiz C2"
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Hành vi Mua hàng Doanh nghiệp (B2B)",
          "activity": "Video B2B + Buying Center, Quy trình 8 bước & e-Procurement + 6 Flashcards + Quiz C3"
        },
        {
          "week": "Tuần 4 (25g)",
          "topic": "Chương 4: Phân khúc – Thị trường Mục tiêu – Định vị (STP)",
          "activity": "Video STP + Tiêu chí phân khúc, Bản đồ nhận thức & Khác biệt hóa + 6 Flashcards + Quiz C4"
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Sản phẩm, Dịch vụ và Giá trị Cung cấp",
          "activity": "Video PLC + 3 cấp độ SP, Danh mục rộng/dài/sâu, Thương hiệu & Bao bì + 6 Flashcards + Quiz C5"
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 6: Định giá Sản phẩm và Dịch vụ",
          "activity": "Video Định giá + Công thức Hòa vốn/Cộng chi phí, Hớt váng vs Thâm nhập + 6 Flashcards + Quiz C6"
        },
        {
          "week": "Tuần 7 (15g)",
          "topic": "Chương 7: Kênh Phân phối: Chuyển giao Giá trị",
          "activity": "Video Place + Cấp độ kênh 0–3, Xung đột kênh & Đa kênh (Omnichannel) + 6 Flashcards + Quiz C7"
        },
        {
          "week": "Tuần 8 (15g)",
          "topic": "Chương 8: Truyền thông Marketing Tích hợp (IMC)",
          "activity": "Video IMC + 5 công cụ IMC, Đẩy/Kéo + Bài tập Nhóm (10%) + Quiz C8"
        },
        {
          "week": "Tuần 9 (15g)",
          "topic": "Chương 9: Digital Marketing & Tổng hợp",
          "activity": "Video Digital + Chỉ số CPM/CTR/CPC/CR/ROI + Thuyết trình (20%) + Đề Cuối kỳ (12 câu)"
        }
      ],
      "capstoneScenario": {
        "title": "Dự án Chiến lược Marketing Mix (STP + 4Ps + Digital) cho Thương hiệu Việt",
        "description": "Xuyên suốt 9 tuần học, nhóm sinh viên chọn một sản phẩm/thương hiệu thực tế tại Việt Nam (đồ uống, thời trang bền vững, mỹ phẩm thiên nhiên, dịch vụ giáo dục hoặc SaaS nội địa) để phân tích môi trường PESTEL & vi mô, khảo sát hành vi khách hàng mục tiêu, thiết kế chiến lược STP và đề xuất trọn bộ kế hoạch 4Ps kết hợp Digital Marketing.",
        "deliverables": [
          "Báo cáo phân tích Môi trường (PESTEL/Vi mô), Hành vi khách hàng & Chiến lược STP (Bài tập Làm việc nhóm — Rubric 3 tiêu chí)",
          "Slide Thuyết trình kế hoạch Marketing Mix 4Ps + IMC + Digital Marketing (Rubric Thuyết trình 9 tiêu chí — 20%)",
          "Đề thi Trắc nghiệm Tổng hợp Cuối kỳ 12 câu bao phủ toàn bộ 9 Chương (60%)"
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
      "title": "Bài giảng Chương 1: Marketing, Giá trị Khách hàng & Môi trường PESTEL",
      "summary": "Video Professor Wolters + Bản chất Marketing, Quy trình 5 bước, CRM, 5 quan điểm quản trị, 4Ps, PESTEL & Đạo đức Marketing.",
      "contentText": "> **Video học thuật đi kèm:** *The Marketing Mix Explained: The 4 Ps of Marketing* (Professor Wolters — xem trực tiếp trong trình phát video phía trên).\n\n## 1. Bản chất của Marketing & Giá trị Khách hàng\n\nTheo **Philip Kotler & Gary Armstrong**, Marketing là quá trình doanh nghiệp **tạo ra giá trị cho khách hàng** và **xây dựng mối quan hệ bền chặt** nhằm **thu lại giá trị từ khách hàng** (doanh thu, lợi nhuận, lòng trung thành).\n\nCần phân biệt rạch ròi 3 khái niệm cốt lõi:\n* **Nhu cầu tự nhiên (Needs):** Trạng thái thiếu hụt cơ bản (ăn, mặc, an toàn, giao tiếp, khẳng định bản thân). *Marketing không tạo ra nhu cầu tự nhiên.*\n* **Mong muốn (Wants):** Hình thái cụ thể của nhu cầu được định hình bởi văn hóa và cá tính (đói là *Need*, muốn ăn phở bò hay bánh mì là *Want*).\n* **Nhu cầu có khả năng thanh toán (Demands):** Mong muốn đi kèm **sức mua** (khả năng tài chính).\n\n$$\\text{Giá trị cảm nhận (Customer-Perceived Value)} = \\frac{\\text{Tổng Lợi ích Khách hàng (Total Customer Benefits)}}{\\text{Tổng Chi phí Khách hàng (Total Customer Costs)}}$$\n\nTrong đó **Tổng chi phí** không chỉ là giá tiền, mà còn gồm chi phí thời gian, công sức tìm kiếm và chi phí tâm lý.\n\n## 2. Năm Quan điểm Quản trị Marketing & Marketing Mix (4Ps)\n\n| Quan điểm quản trị | Trọng tâm cốt lõi | Hạn chế / Rủi ro điển hình |\n| :--- | :--- | :--- |\n| **1. Sản xuất (Production)** | Tối ưu năng suất, giảm giá thành, phân phối rộng | Dễ rơi vào *\"thiển cận Marketing\"* — quên nhu cầu thực |\n| **2. Sản phẩm (Product)** | Tập trung cải tiến chất lượng & tính năng sản phẩm | Khách hàng cần **giải pháp**, không chỉ sản phẩm hoàn hảo |\n| **3. Bán hàng (Selling)** | Đẩy mạnh bán hàng, khuyến mãi để tiêu thụ tồn kho | Ngắn hạn, dễ gây khó chịu và mất niềm tin khách hàng |\n| **4. Marketing** | Thấu hiểu nhu cầu thị trường mục tiêu tốt hơn đối thủ | Cần cân bằng lợi ích khách hàng với lợi ích dài hạn |\n| **5. Marketing Xã hội (Societal)** | Cân bằng 3 cực: **Lợi nhuận DN – Thỏa mãn KH – Phúc lợi xã hội** | Chuẩn mực bền vững hiện đại (ESG & Marketing xanh) |\n\nĐể triển khai chiến lược, doanh nghiệp phối hợp **4Ps (Marketing Mix)**: **Product** (Sản phẩm), **Price** (Giá cả), **Place** (Phân phối) và **Promotion** (Xúc tiến) — tương ứng với góc nhìn khách hàng **4Cs** (*Customer solution, Customer cost, Convenience, Communication*).\n\n## 3. Phân tích Môi trường Marketing: Vi mô & Vĩ mô (PESTEL)\n\n* **Môi trường Vi mô (Microenvironment):** Gồm 6 lực lượng tác động trực tiếp đến khả năng phục vụ khách hàng: *Nội bộ doanh nghiệp, Nhà cung cấp, Trung gian Marketing, Đối thủ cạnh tranh, Công chúng (Publics)* và trung tâm là *Khách hàng*.\n* **Môi trường Vĩ mô (Macroenvironment — PESTEL):**\n  1. **P — Political (Chính trị):** Chính sách thuế, ổn định thể chế, hiệp định thương mại (EVFTA, CPTPP).\n  2. **E — Economic (Kinh tế):** Tăng trưởng GDP, lạm phát, lãi suất, thu nhập khả dụng.\n  3. **S — Social (Văn hóa – Xã hội):** Cơ cấu dân số (Gen Z, già hóa), lối sống xanh, xu hướng tiêu dùng sức khỏe.\n  4. **T — Technological (Công nghệ):** Trí tuệ nhân tạo (AI), thanh toán không tiền mặt, thương mại điện tử.\n  5. **E — Environmental (Môi trường tự nhiên):** Biến đổi khí hậu, giảm nhựa dùng một lần, kinh tế tuần hoàn.\n  6. **L — Legal (Pháp lý):** Luật Bảo vệ quyền lợi người tiêu dùng, Luật Quảng cáo, bảo vệ dữ liệu cá nhân.\n\n> [!EXAMPLE] Ví dụ thực tiễn Việt Nam — Vinamilk & Marketing Xã hội\n> Khi tái định vị thương hiệu, Vinamilk không chỉ bán sữa tươi (*Product*) mà còn đầu tư hệ thống trang trại chuẩn **Net Zero** (*Environmental/Societal Marketing*), cập nhật nhận diện trẻ trung phù hợp **Gen Z** (*Social*) và mở rộng kênh bán hàng trực tuyến (*Technological*).\n\n> [!WARNING] Cảnh báo Đạo đức Marketing (Greenwashing)\n> Tuyên bố \"thân thiện môi trường\" nhưng không có bằng chứng kiểm chứng (*tẩy xanh — Greenwashing*) vi phạm đạo đức Marketing và dễ khiến thương hiệu bị cộng đồng tẩy chay nghiêm trọng.\n\nĐọc sâu thêm tại [OpenStax — Principles of Marketing](https://openstax.org/details/books/principles-marketing) và theo dõi xu hướng tiêu dùng mới trên [Think with Google](https://business.google.com/en-all/think/).",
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
      "id": "mkt_i01_quiz",
      "moduleId": "mkt_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Marketing, 4Ps & Môi trường (6 câu • 10 phút)",
      "summary": "Kiểm tra hiểu biết về giá trị khách hàng, quan điểm quản trị Marketing và PESTEL.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "mkt_q1_1",
            "type": "SINGLE_CHOICE",
            "content": "Khi một sinh viên cảm thấy đói (Need), thích ăn phở bò (Want) và có 50.000đ trong ví để mua ngay, trạng thái này trong Marketing gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Nhu cầu có khả năng thanh toán (Demand)"
              },
              {
                "id": "b",
                "text": "Nhu cầu tự nhiên (Need)"
              },
              {
                "id": "c",
                "text": "Giá trị cảm nhận (Perceived Value)"
              },
              {
                "id": "d",
                "text": "Tài sản khách hàng (Customer Equity)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Demand = Want + Khả năng thanh toán (sức mua)."
          },
          {
            "id": "mkt_q1_2",
            "type": "SINGLE_CHOICE",
            "content": "Quan điểm quản trị nào nhấn mạnh việc cân bằng đồng thời Lợi nhuận doanh nghiệp, Thỏa mãn khách hàng và Phúc lợi xã hội?",
            "options": [
              {
                "id": "a",
                "text": "Quan điểm Sản xuất (Production Concept)"
              },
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
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Societal Marketing cân bằng 3 cực lợi ích dài hạn: doanh nghiệp – khách hàng – xã hội."
          },
          {
            "id": "mkt_q1_3",
            "type": "SINGLE_CHOICE",
            "content": "Trong 6 lực lượng của Môi trường Vi mô, yếu tố nào KHÔNG thuộc môi trường vi mô?",
            "options": [
              {
                "id": "a",
                "text": "Nhà cung cấp (Suppliers)"
              },
              {
                "id": "b",
                "text": "Trung gian Marketing (Marketing Intermediaries)"
              },
              {
                "id": "c",
                "text": "Tỷ lệ lạm phát và lãi suất ngân hàng trung ương"
              },
              {
                "id": "d",
                "text": "Đối thủ cạnh tranh (Competitors)"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lạm phát và lãi suất thuộc yếu tố Kinh tế (Economic) trong Môi trường Vĩ mô (PESTEL)."
          },
          {
            "id": "mkt_q1_4",
            "type": "SINGLE_CHOICE",
            "content": "Lỗi \"Thiển cận Marketing\" (Marketing Myopia) thường xảy ra nhất ở quan điểm quản trị nào?",
            "options": [
              {
                "id": "a",
                "text": "Quan điểm Sản phẩm (quá say mê cải tiến tính năng mà quên nhu cầu khách hàng)"
              },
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
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Product Concept dễ khiến doanh nghiệp yêu sản phẩm của mình hơn là giải quyết vấn đề của khách hàng."
          },
          {
            "id": "mkt_q1_5",
            "type": "SINGLE_CHOICE",
            "content": "Trong mô hình 4Cs (góc nhìn khách hàng), yếu tố \"Place\" (Phân phối) tương ứng với chữ C nào?",
            "options": [
              {
                "id": "a",
                "text": "Customer Solution"
              },
              {
                "id": "b",
                "text": "Customer Cost"
              },
              {
                "id": "c",
                "text": "Convenience (Sự thuận tiện)"
              },
              {
                "id": "d",
                "text": "Communication (Truyền thông)"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Place (nơi bán/kênh phân phối) được khách hàng cảm nhận dưới góc độ Convenience (sự thuận tiện khi mua)."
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
                "id": "b",
                "text": "E — Environmental"
              },
              {
                "id": "c",
                "text": "L — Legal (Pháp lý)"
              },
              {
                "id": "d",
                "text": "E — Economic"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Quy định pháp luật và nghị định bảo vệ dữ liệu thuộc nhóm Pháp lý (Legal) trong PESTEL."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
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
      "title": "Bài giảng Chương 2: Hành vi Mua hàng Người tiêu dùng (B2C)",
      "summary": "Video Business School 101 + 4 nhóm yếu tố ảnh hưởng, Quy trình ra quyết định mua 5 bước, 4 loại hành vi mua & Chủ nghĩa tiêu dùng có đạo đức.",
      "contentText": "> **Video học thuật đi kèm:** *Consumer Decision-Making Process (With Examples)* (Business School 101 — xem trực tiếp phía trên).\n\n## 1. Bốn Nhóm Yếu tố Ảnh hưởng đến Hành vi Người tiêu dùng\n\nHành vi mua của người tiêu dùng cuối cùng (**B2C**) chịu tác động đồng thời từ 4 vòng tròn từ rộng đến hẹp:\n\n| Nhóm yếu tố | Các thành phần cốt lõi | Ứng dụng thực tế cho Marketer |\n| :--- | :--- | :--- |\n| **1. Văn hóa (Cultural)** | Nền văn hóa, nhánh văn hóa (vùng miền, thế hệ), tầng lớp xã hội | Thiết kế thông điệp Tết, khẩu vị Bắc – Trung – Nam |\n| **2. Xã hội (Social)** | Nhóm tham khảo (KOLs, bạn bè), gia đình, vai trò & địa vị | Tận dụng *Social Proof*, review cộng đồng, Word-of-Mouth |\n| **3. Cá nhân (Personal)** | Tuổi & vòng đời gia đình, nghề nghiệp, hoàn cảnh kinh tế, lối sống | Phân khúc theo giai đoạn sống (sinh viên, mới cưới, có con nhỏ) |\n| **4. Tâm lý (Psychological)** | Động cơ (*Tháp Maslow*), nhận thức, học hỏi, niềm tin & thái độ | Định vị cảm xúc, giảm lo âu mua hàng, củng cố niềm tin |\n\n## 2. Quy trình Ra quyết định Mua hàng 5 Bước (B2C)\n\n1. **Nhận diện nhu cầu (Need Recognition):** Người tiêu dùng cảm nhận khoảng cách giữa trạng thái hiện tại và trạng thái mong muốn (do kích thích nội tại như đói/khát hoặc ngoại tại như quảng cáo).\n2. **Tìm kiếm thông tin (Information Search):** Qua 4 nguồn: *Cá nhân* (gia đình, bạn bè — độ tin cậy cao nhất), *Thương mại* (quảng cáo, website), *Công chúng* (báo chí, hội bảo vệ người tiêu dùng) và *Kinh nghiệm* (dùng thử).\n3. **Đánh giá các phương án (Evaluation of Alternatives):** So sánh thuộc tính (giá, độ bền, thiết kế, thương hiệu) theo trọng số cá nhân.\n4. **Quyết định mua (Purchase Decision):** Chịu tác động cản trở hoặc thúc đẩy bởi *thái độ của người khác* và *các yếu tố tình huống bất ngờ* (hết hàng, đổi giá).\n5. **Hành vi sau mua (Post-Purchase Behavior):** So sánh giữa **Kỳ vọng ($E$)** và **Hiệu suất thực nhận ($P$)**:\n   * $P < E \\Rightarrow$ **Không hài lòng** (nguy cơ xuất hiện *mâu thuẫn nhận thức sau mua — Cognitive Dissonance*).\n   * $P = E \\Rightarrow$ **Hài lòng**.\n   * $P > E \\Rightarrow$ **Thích thú / Vượt mong đợi (Delighted)** $\\Rightarrow$ trở thành khách hàng trung thành & giới thiệu thương hiệu.\n\n## 3. Bốn Loại Hành vi Mua hàng theo Mức độ Tham gia\n\n* **Mua phức tạp (Complex):** Tham gia cao + Khác biệt thương hiệu lớn (mua ô tô, laptop, căn hộ).\n* **Mua giảm thiểu bất hòa (Dissonance-Reducing):** Tham gia cao + Khác biệt thương hiệu nhỏ (mua bảo hiểm, nội thất, thảm).\n* **Mua theo thói quen (Habitual):** Tham gia thấp + Khác biệt thương hiệu nhỏ (muối, nước lọc, giấy ăn).\n* **Mua tìm kiếm sự đa dạng (Variety-Seeking):** Tham gia thấp + Khác biệt thương hiệu lớn (bánh kẹo, trà sữa, snack).\n\n> [!EXAMPLE] Ứng dụng Quy trình 5 bước khi mua Laptop sinh viên\n> Sinh viên nhận ra máy cũ chậm (*Nhận diện*) → Hỏi bạn bè & xem review YouTube (*Tìm kiếm*) → So sánh RAM, pin, trọng lượng, giá (*Đánh giá*) → Chọn mua tại cửa hàng có trả góp 0% (*Quyết định*) → Được bảo hành nhanh nên hài lòng & giới thiệu cho bạn cùng lớp (*Sau mua*).\n\n> [!WARNING] Lỗi hay gặp trong Marketing B2C\n> Nhiều doanh nghiệp chỉ dồn ngân sách chốt đơn ở Bước 4 mà bỏ quên **Bước 5 (Hành vi sau mua)** — dẫn đến khách hàng rơi vào bất hòa nhận thức, để lại đánh giá 1 sao và không bao giờ quay lại.\n\nXem thêm xu hướng tiêu dùng có đạo đức tại [Think with Google](https://business.google.com/en-all/think/) và [LibreTexts Marketing](https://biz.libretexts.org/Bookshelves/Marketing).",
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
      "id": "mkt_i02_quiz",
      "moduleId": "mkt_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Hành vi Người tiêu dùng (6 câu • 10 phút)",
      "summary": "Đánh giá kiến thức về động cơ, quy trình mua 5 bước và loại hành vi mua.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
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
                "id": "b",
                "text": "Hành vi mua theo thói quen (Habitual)"
              },
              {
                "id": "c",
                "text": "Hành vi mua giảm thiểu bất hòa"
              },
              {
                "id": "d",
                "text": "Hành vi mua tìm kiếm sự đa dạng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Sản phẩm giá rẻ, mua thường xuyên, ít khác biệt giữa các hãng thuộc Hành vi mua theo thói quen (Habitual)."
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
            "explanation": "Truyền thông trấn an và dịch vụ hậu mãi giúp củng cố niềm tin rằng khách hàng đã chọn đúng."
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
            "explanation": "Nhóm tham khảo, gia đình, vai trò và địa vị nằm trong nhóm yếu tố Xã hội."
          },
          {
            "id": "mkt_q2_4",
            "type": "SINGLE_CHOICE",
            "content": "Bước thứ 3 trong quy trình ra quyết định mua hàng của người tiêu dùng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tìm kiếm thông tin"
              },
              {
                "id": "b",
                "text": "Đánh giá các phương án thay thế (Evaluation of Alternatives)"
              },
              {
                "id": "c",
                "text": "Hành vi sau mua"
              },
              {
                "id": "d",
                "text": "Nhận diện nhu cầu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Thứ tự chuẩn: 1. Nhận diện nhu cầu → 2. Tìm kiếm thông tin → 3. Đánh giá phương án → 4. Quyết định mua → 5. Hành vi sau mua."
          },
          {
            "id": "mkt_q2_5",
            "type": "SINGLE_CHOICE",
            "content": "Khi hiệu suất thực tế của sản phẩm ($P$) vượt xa kỳ vọng ban đầu của khách hàng ($E$), trạng thái tâm lý xảy ra là gì?",
            "options": [
              {
                "id": "a",
                "text": "Bất hòa nhận thức"
              },
              {
                "id": "b",
                "text": "Thích thú / Vượt mong đợi (Customer Delight)"
              },
              {
                "id": "c",
                "text": "Trung lập"
              },
              {
                "id": "d",
                "text": "Từ chối mua lại"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "P > E tạo ra Customer Delight — động lực mạnh nhất tạo lòng trung thành và truyền miệng tích cực."
          },
          {
            "id": "mkt_q2_6",
            "type": "SINGLE_CHOICE",
            "content": "Người tiêu dùng mua một loại bánh quy mới chỉ vì muốn đổi vị dù loại cũ vẫn ngon. Đây là hành vi nào?",
            "options": [
              {
                "id": "a",
                "text": "Mua tìm kiếm sự đa dạng (Variety-Seeking)"
              },
              {
                "id": "b",
                "text": "Mua phức tạp"
              },
              {
                "id": "c",
                "text": "Mua giảm thiểu bất hòa"
              },
              {
                "id": "d",
                "text": "Mua theo chỉ định tổ chức"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đổi thương hiệu không vì không hài lòng mà vì muốn trải nghiệm sự mới mẻ là Variety-Seeking."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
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
      "title": "Bài giảng Chương 3: Hành vi Mua hàng Doanh nghiệp (B2B)",
      "summary": "Video Professor Wolters + Đặc điểm thị trường B2B, 3 tình huống mua, Buying Center, Quy trình 8 bước & Mua sắm điện tử B2B.",
      "contentText": "> **Video học thuật đi kèm:** *The B2B Buying Process Explained* (Professor Wolters — xem trực tiếp phía trên).\n\n## 1. So sánh Thị trường Doanh nghiệp (B2B) và Người tiêu dùng (B2C)\n\nThị trường **B2B (Business-to-Business)** bao gồm các tổ chức mua hàng hóa, dịch vụ để sản xuất, bán lại hoặc vận hành tổ chức.\n\n| Tiêu chí | Thị trường B2C | Thị trường B2B |\n| :--- | :--- | :--- |\n| **Quy mô & Số lượng khách hàng** | Rất đông khách hàng, đơn hàng nhỏ | Ít khách hàng hơn nhưng giá trị đơn hàng **rất lớn** |\n| **Bản chất cầu (Demand)** | Cầu trực tiếp từ người tiêu dùng | **Cầu phái sinh (Derived Demand)** — phụ thuộc vào cầu B2C; ít co giãn ngắn hạn |\n| **Người ra quyết định** | Cá nhân hoặc hộ gia đình | **Trung tâm mua sắm (Buying Center)** gồm nhiều phòng ban chuyên môn |\n| **Mối quan hệ** | Giao dịch nhanh, ít cá nhân hóa hợp đồng | Mối quan hệ dài hạn, hợp đồng chặt chẽ, đàm phán trực tiếp |\n\n## 2. Ba Tình huống Mua hàng B2B & Trung tâm Mua sắm (Buying Center)\n\n* **Mua lặp lại thẳng (Straight Rebuy):** Đặt lại đơn hàng định kỳ không thay đổi quy cách (giấy in, vật tư tiêu hao) — thường tự động hóa qua hệ thống e-Procurement.\n* **Mua lặp lại có điều chỉnh (Modified Rebuy):** Thay đổi thông số kỹ thuật, giá cả, điều khoản giao hàng hoặc xem xét nhà cung cấp mới.\n* **Mua mới (New Task):** Lần đầu mua một giải pháp phức tạp (hệ thống ERP, dây chuyền sản xuất) — rủi ro cao, đòi hỏi sự tham gia đầy đủ của **Buying Center**:\n  1. **Người sử dụng (Users):** Nhân sự trực tiếp vận hành sản phẩm.\n  2. **Người ảnh hưởng (Influencers):** Chuyên gia kỹ thuật/IT đặt ra tiêu chuẩn thông số.\n  3. **Người mua (Buyers):** Bộ phận thu mua có thẩm quyền chọn nhà cung cấp & đàm phán hợp đồng.\n  4. **Người quyết định (Deciders):** Ban giám đốc/chủ ngân sách phê duyệt cuối cùng.\n  5. **Người gác cổng (Gatekeepers):** Thư ký, trợ lý hoặc nhân viên thu mua kiểm soát luồng thông tin tiếp cận ban lãnh đạo.\n\n## 3. Quy trình Mua hàng Doanh nghiệp 8 Bước\n\n1. **Nhận diện vấn đề** → 2. **Mô tả nhu cầu chung** → 3. **Xác định thông số kỹ thuật** → 4. **Tìm kiếm nhà cung cấp** → 5. **Yêu cầu chào giá (RFP/RFQ)** → 6. **Lựa chọn nhà cung cấp** → 7. **Ký kết đơn đặt hàng** → 8. **Đánh giá hiệu suất nhà cung cấp**.\n\n> [!EXAMPLE] Minh họa Buying Center khi doanh nghiệp mua phần mềm ERP\n> Kế toán & vận hành là **Users**; Trưởng phòng IT lập bảng yêu cầu bảo mật là **Influencer**; Phòng thu mua thương thảo hợp đồng là **Buyer**; Tổng Giám đốc duyệt ngân sách là **Decider**; Trợ lý lọc hồ sơ chào thầu là **Gatekeeper**.\n\n> [!WARNING] Đạo đức trong Mua sắm B2B\n> Hoạt động mua hàng B2B có giá trị hợp đồng lớn nên rất nhạy cảm với rủi ro **lại quả (kickbacks)**, xung đột lợi ích và thiên vị nhà thầu. Doanh nghiệp hiện đại áp dụng **Mua sắm điện tử (e-Procurement)** và **CRM B2B** để minh bạch hóa quy trình đấu thầu.\n\nTham khảo thêm về B2B Marketing tại [OpenStax — Principles of Marketing](https://openstax.org/details/books/principles-marketing) và [HubSpot Academy](https://academy.hubspot.com/).",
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
      "id": "mkt_i03_quiz",
      "moduleId": "mkt_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Hành vi Mua hàng B2B (6 câu • 10 phút)",
      "summary": "Kiểm tra kiến thức về đặc điểm B2B, Buying Center và quy trình 8 bước.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "mkt_q3_1",
            "type": "SINGLE_CHOICE",
            "content": "Nhu cầu mua thép của hãng sản xuất ô tô tăng lên do người dân mua nhiều xe hơn. Đặc điểm này của thị trường B2B gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Cầu phái sinh (Derived Demand)"
              },
              {
                "id": "b",
                "text": "Cầu co giãn hoàn toàn"
              },
              {
                "id": "c",
                "text": "Cầu ngẫu nhiên"
              },
              {
                "id": "d",
                "text": "Cầu cảm tính"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cầu B2B bắt nguồn (phái sinh) từ nhu cầu của người tiêu dùng cuối cùng đối với sản phẩm đầu ra."
          },
          {
            "id": "mkt_q3_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong Trung tâm Mua sắm (Buying Center), kỹ sư IT lập danh sách yêu cầu cấu hình máy chủ đóng vai trò nào?",
            "options": [
              {
                "id": "a",
                "text": "Người gác cổng (Gatekeeper)"
              },
              {
                "id": "b",
                "text": "Người ảnh hưởng (Influencer)"
              },
              {
                "id": "c",
                "text": "Người mua hàng (Buyer)"
              },
              {
                "id": "d",
                "text": "Khách hàng cá nhân"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chuyên gia kỹ thuật xây dựng thông số tiêu chuẩn đóng vai trò Influencer."
          },
          {
            "id": "mkt_q3_3",
            "type": "SINGLE_CHOICE",
            "content": "Một nhà máy đặt mua lại đúng loại mực in công nghiệp từ nhà cung cấp quen thuộc với giá và điều khoản không đổi. Đây là tình huống nào?",
            "options": [
              {
                "id": "a",
                "text": "Mua mới (New Task)"
              },
              {
                "id": "b",
                "text": "Mua lặp lại có điều chỉnh (Modified Rebuy)"
              },
              {
                "id": "c",
                "text": "Mua lặp lại thẳng (Straight Rebuy)"
              },
              {
                "id": "d",
                "text": "Đấu thầu quốc tế"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đặt lại thường xuyên không thay đổi thông số hay điều khoản là Straight Rebuy."
          },
          {
            "id": "mkt_q3_4",
            "type": "SINGLE_CHOICE",
            "content": "Bước cuối cùng (Bước 8) trong quy trình mua hàng doanh nghiệp B2B là gì?",
            "options": [
              {
                "id": "a",
                "text": "Yêu cầu chào giá (RFP)"
              },
              {
                "id": "b",
                "text": "Ký kết đơn đặt hàng"
              },
              {
                "id": "c",
                "text": "Đánh giá hiệu suất nhà cung cấp (Performance Review)"
              },
              {
                "id": "d",
                "text": "Tìm kiếm nhà cung cấp"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Sau khi giao nhận, doanh nghiệp đánh giá hiệu suất nhà cung cấp để quyết định tiếp tục, điều chỉnh hay chấm dứt hợp tác."
          },
          {
            "id": "mkt_q3_5",
            "type": "SINGLE_CHOICE",
            "content": "Tình huống mua B2B nào đòi hỏi đội ngũ Marketing cung cấp nhiều thông tin tư vấn, demo và bằng chứng tin cậy nhất?",
            "options": [
              {
                "id": "a",
                "text": "Mua mới (New Task)"
              },
              {
                "id": "b",
                "text": "Mua lặp lại thẳng (Straight Rebuy)"
              },
              {
                "id": "c",
                "text": "Mua văn phòng phẩm định kỳ"
              },
              {
                "id": "d",
                "text": "Đặt hàng tự động qua API"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "New Task có mức độ rủi ro và chi phí cao nhất nên người mua cần nhiều thông tin tư vấn chuyên sâu."
          },
          {
            "id": "mkt_q3_6",
            "type": "SINGLE_CHOICE",
            "content": "Trợ lý giám đốc lọc email chào hàng và quyết định nhà cung cấp nào được hẹn gặp Giám đốc đóng vai trò gì trong Buying Center?",
            "options": [
              {
                "id": "a",
                "text": "Người quyết định (Decider)"
              },
              {
                "id": "b",
                "text": "Người gác cổng (Gatekeeper)"
              },
              {
                "id": "c",
                "text": "Người sử dụng (User)"
              },
              {
                "id": "d",
                "text": "Nhà đầu tư"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Gatekeeper kiểm soát thông tin và lịch hẹn tiếp cận người ra quyết định."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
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
      "title": "Bài giảng Chương 4: Chiến lược STP (Phân khúc – Mục tiêu – Định vị)",
      "summary": "Video EPM + 4 tiêu chí phân khúc thị trường, tiêu chuẩn MASDA, 4 chiến lược Targeting, Bản đồ nhận thức & Tuyên ngôn định vị.",
      "contentText": "> **Video học thuật đi kèm:** *STP Marketing (Segmentation, Targeting, Positioning)* (EPM — xem trực tiếp phía trên).\n\n## 1. Bước 1 — Phân khúc Thị trường (Market Segmentation)\n\nKhông doanh nghiệp nào có thể phục vụ *tất cả mọi người* một cách xuất sắc. **Phân khúc** là chia thị trường tổng thể thành các nhóm nhỏ có nhu cầu, đặc điểm hoặc hành vi tương đồng:\n\n1. **Địa lý (Geographic):** Quốc gia, vùng miền, thành thị/nông thôn, khí hậu.\n2. **Nhân khẩu học (Demographic):** Tuổi tác, giới tính, thu nhập, nghề nghiệp, học vấn, quy mô gia đình.\n3. **Tâm lý học (Psychographic):** Tầng lớp xã hội, lối sống (*tối giản, thể thao, xanh*), tính cách.\n4. **Hành vi (Behavioral):** Dịp sử dụng (Tết, sinh nhật), lợi ích tìm kiếm (giá rẻ, tiện lợi, đẳng cấp), tần suất dùng, mức độ trung thành.\n\nMột phân khúc hiệu quả phải đáp ứng **5 tiêu chuẩn MASDA**: **M**easurable (Đo lường được), **A**ccessible (Tiếp cận được), **S**ubstantial (Đủ lớn để sinh lời), **D**ifferentiable (Khác biệt rõ ràng), **A**ctionable (Có thể triển khai chương trình Marketing).\n\n## 2. Bước 2 — Lựa chọn Thị trường Mục tiêu (Targeting)\n\n| Chiến lược Targeting | Đặc điểm triển khai | Phù hợp khi nào? |\n| :--- | :--- | :--- |\n| **Không phân biệt (Undifferentiated / Mass)** | 1 sản phẩm & 1 thông điệp cho toàn thị trường | Sản phẩm đồng nhất, cần lợi thế quy mô lớn |\n| **Phân biệt (Differentiated)** | Nhiều dòng sản phẩm & thông điệp cho nhiều phân khúc | DN nguồn lực mạnh (Vinamilk, Unilever, Toyota) |\n| **Tập trung (Concentrated / Niche)** | Dồn toàn lực chiếm thị phần lớn ở 1–2 phân khúc ngách | **Startup / SME** nguồn lực hạn chế, tránh đối đầu trực diện |\n| **Vi mô (Micromarketing)** | Cá nhân hóa theo địa phương hoặc từng cá nhân (1-to-1) | Thời trang may đo, đề xuất AI trên TMĐT |\n\n## 3. Bước 3 — Định vị & Khác biệt hóa (Positioning & Differentiation)\n\n**Định vị** là việc thiết kế hình ảnh và giá trị cung cấp để sản phẩm chiếm một **vị trí rõ ràng, khác biệt và đáng mong đợi trong tâm trí khách hàng mục tiêu** so với đối thủ.\n\n* **Bản đồ Nhận thức (Perceptual Map):** Biểu đồ 2 trục (thường là *Giá cả* vs *Chất lượng/Phong cách*) giúp trực quan hóa vị thế thương hiệu và phát hiện **\"khoảng trống thị trường\"** chưa có đối thủ chiếm lĩnh.\n* **Cấu trúc Tuyên ngôn Định vị chuẩn (Positioning Statement):**\n  *Đối với **[Phân khúc mục tiêu & Nhu cầu]**, **[Thương hiệu]** là **[Danh mục sản phẩm]** mang lại **[Điểm khác biệt cốt lõi]** bởi vì **[Bằng chứng tin cậy]**.*\n\n> [!EXAMPLE] Ví dụ Tuyên ngôn Định vị\n> *Đối với người trẻ bận rộn tại đô thị lớn muốn ăn uống lành mạnh, **GreenBowl** là chuỗi salad giao nhanh cung cấp bữa ăn chuẩn dinh dưỡng dưới 25 phút, nhờ nguồn rau thủy canh đạt chuẩn VietGAP và bếp trung tâm đặt tại mỗi quận.*\n\n> [!WARNING] Lỗi định vị thường gặp\n> Tránh 3 lỗi kinh điển: **Định vị mờ nhạt** (khách không nhớ điểm khác biệt), **Định vị quá hẹp** (khách tưởng chỉ bán 1 món), và **Định vị mơ hồ/mâu thuẫn** (vừa tuyên bố \"siêu rẻ\" vừa tuyên bố \"xa xỉ bậc nhất\").\n\nSử dụng [Google Trends](https://trends.google.com/trends/) để kiểm chứng sức cầu từng phân khúc và đọc thêm tại [Open Textbook Library — Principles of Marketing](https://open.umn.edu/opentextbooks/textbooks/principles-of-marketing).",
      "config": {},
      "estimatedMinutes": 30,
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
      "id": "mkt_i04_quiz",
      "moduleId": "mkt_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Chiến lược STP (6 câu • 10 phút)",
      "summary": "Kiểm tra năng lực phân khúc, chọn thị trường mục tiêu và định vị.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "mkt_q4_1",
            "type": "SINGLE_CHOICE",
            "content": "Một hãng kem đánh răng chia khách hàng theo nhóm \"muốn trắng răng\", \"giảm ê buốt\" và \"ngừa sâu răng\". Đây là phân khúc theo cơ sở nào?",
            "options": [
              {
                "id": "a",
                "text": "Phân khúc Địa lý"
              },
              {
                "id": "b",
                "text": "Phân khúc Nhân khẩu học"
              },
              {
                "id": "c",
                "text": "Phân khúc Hành vi (theo lợi ích tìm kiếm — Benefits Sought)"
              },
              {
                "id": "d",
                "text": "Phân khúc Thu nhập"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lợi ích tìm kiếm (Benefits Sought) là biến số quan trọng bậc nhất trong phân khúc Hành vi."
          },
          {
            "id": "mkt_q4_2",
            "type": "SINGLE_CHOICE",
            "content": "Một startup sản xuất giày chạy bộ chuyên dụng chỉ phục vụ duy nhất nhóm vận động viên chạy địa hình (trail running) tại Việt Nam. Chiến lược Targeting này là gì?",
            "options": [
              {
                "id": "a",
                "text": "Marketing Không phân biệt (Mass Marketing)"
              },
              {
                "id": "b",
                "text": "Marketing Tập trung (Concentrated / Niche Marketing)"
              },
              {
                "id": "c",
                "text": "Marketing Phân biệt toàn diện"
              },
              {
                "id": "d",
                "text": "Phân phối đại trà"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tập trung toàn bộ nguồn lực vào một phân khúc ngách chuyên biệt là Concentrated (Niche) Marketing."
          },
          {
            "id": "mkt_q4_3",
            "type": "SINGLE_CHOICE",
            "content": "Trong 5 tiêu chuẩn phân khúc hiệu quả (MASDA), tiêu chuẩn \"Substantial\" có nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Phân khúc phải đủ lớn và đủ sức mua để mang lại lợi nhuận"
              },
              {
                "id": "b",
                "text": "Phân khúc phải có cùng độ tuổi"
              },
              {
                "id": "c",
                "text": "Phân khúc phải nằm trong cùng một thành phố"
              },
              {
                "id": "d",
                "text": "Phân khúc không có đối thủ cạnh tranh"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Substantial đảm bảo phân khúc đủ quy mô và sinh lời xứng đáng với chi phí thiết kế chương trình Marketing riêng."
          },
          {
            "id": "mkt_q4_4",
            "type": "SINGLE_CHOICE",
            "content": "Công cụ trực quan hóa vị trí các thương hiệu trên 2 trục thuộc tính (ví dụ: Giá cả vs Đẳng cấp) trong mắt người tiêu dùng gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Sơ đồ Gantt"
              },
              {
                "id": "b",
                "text": "Bản đồ nhận thức (Perceptual Positioning Map)"
              },
              {
                "id": "c",
                "text": "Ma trận PESTEL"
              },
              {
                "id": "d",
                "text": "Biểu đồ vòng đời sản phẩm"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Perceptual Map giúp doanh nghiệp nhìn rõ đối thủ đang đứng đâu và tìm khoảng trống định vị."
          },
          {
            "id": "mkt_q4_5",
            "type": "SINGLE_CHOICE",
            "content": "Unilever tung ra nhiều nhãn dầu gội khác nhau (Clear trị gàu, Sunsilk mềm mượt, Dove phục hồi hư tổn, Lifebuoy gia đình) cho từng phân khúc riêng. Đây là chiến lược nào?",
            "options": [
              {
                "id": "a",
                "text": "Marketing Không phân biệt"
              },
              {
                "id": "b",
                "text": "Marketing Phân biệt (Differentiated Marketing)"
              },
              {
                "id": "c",
                "text": "Marketing Tập trung 1 phân khúc"
              },
              {
                "id": "d",
                "text": "Marketing B2B"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phục vụ đồng thời nhiều phân khúc với các sản phẩm và thông điệp thiết kế riêng là Differentiated Marketing."
          },
          {
            "id": "mkt_q4_6",
            "type": "SINGLE_CHOICE",
            "content": "Yếu tố \"Lối sống tối giản, yêu thích thể thao và ăn chay\" thuộc cơ sở phân khúc nào?",
            "options": [
              {
                "id": "a",
                "text": "Địa lý (Geographic)"
              },
              {
                "id": "b",
                "text": "Tâm lý học (Psychographic)"
              },
              {
                "id": "c",
                "text": "Nhân khẩu học (Demographic)"
              },
              {
                "id": "d",
                "text": "Tần suất mua"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Lối sống (Lifestyle), giá trị sống và tính cách thuộc phân khúc Tâm lý học (Psychographic)."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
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
      "title": "Bài giảng Chương 5: Sản phẩm, Dịch vụ, Thương hiệu & Vòng đời (PLC)",
      "summary": "Video Simplilearn + 3 cấp độ sản phẩm, Cấu trúc danh mục (rộng/dài/sâu), 4 giai đoạn PLC, Thương hiệu & Bao bì bền vững.",
      "contentText": "> **Video học thuật đi kèm:** *Product Life Cycle 2025 | Stages Of Product Life Cycle* (Simplilearn — xem trực tiếp phía trên).\n\n## 1. Ba Cấp độ Cấu thành Sản phẩm (Three Levels of Product)\n\n1. **Giá trị khách hàng cốt lõi (Core Customer Value):** Lợi ích thực sự khách hàng mua (mua điện thoại để *kết nối & thể hiện bản thân*, mua máy khoan để *có lỗ khoan trên tường*).\n2. **Sản phẩm hiện thực (Actual Product):** Thiết kế, tính năng, chất lượng, tên thương hiệu và bao bì.\n3. **Sản phẩm gia tăng (Augmented Product):** Dịch vụ hậu mãi, bảo hành, giao hàng tận nơi, trả góp 0%, chăm sóc 24/7 — đây là nơi cạnh tranh khốc liệt nhất hiện nay.\n\n## 2. Cấu trúc Danh mục Sản phẩm (Product Mix)\n\n* **Bề rộng (Width):** Số lượng *dòng sản phẩm* khác nhau (ví dụ: Vinamilk có dòng Sữa tươi, Sữa chua, Sữa bột, Sữa hạt → bề rộng = 4+).\n* **Chiều dài (Length):** Tổng số mặt hàng (SKUs) trong tất cả các dòng.\n* **Độ sâu (Depth):** Số biến thể của từng sản phẩm trong một dòng (ví dụ: Sữa tươi có *có đường, ít đường, không đường, hương dâu, socola* với dung tích 110ml, 180ml, 1L).\n* **Tính đồng nhất (Consistency):** Mức độ liên quan chặt chẽ giữa các dòng sản phẩm về mục đích sử dụng hoặc kênh phân phối.\n\n## 3. Bốn Giai đoạn Vòng đời Sản phẩm (Product Life Cycle — PLC)\n\n| Giai đoạn PLC | Doanh số & Lợi nhuận | Chiến lược Marketing trọng tâm |\n| :--- | :--- | :--- |\n| **1. Giới thiệu (Introduction)** | Doanh số tăng chậm; lợi nhuận **âm/thấp** do chi phí R&D và truyền thông lớn | Tạo nhận biết, dùng thử; chọn giá hớt váng hoặc thâm nhập |\n| **2. Tăng trưởng (Growth)** | Doanh số tăng nhanh; lợi nhuận đạt đỉnh tăng trưởng; đối thủ mới gia nhập | Cải tiến chất lượng, mở rộng kênh phân phối, chuyển từ tạo nhận biết sang **ưu tiên thương hiệu** |\n| **3. Bão hòa (Maturity)** | Doanh số đạt đỉnh rồi chững lại; cạnh tranh giá gay gắt | Cải tiến sản phẩm/thị trường/Marketing Mix, giữ chân khách hàng trung thành |\n| **4. Suy thoái (Decline)** | Doanh số và lợi nhuận giảm mạnh do công nghệ mới hoặc thị hiếu thay đổi | **Duy trì** (chờ đối thủ rút), **Thu hoạch (Harvest)** (cắt chi phí tối đa) hoặc **Loại bỏ (Drop)** |\n\n## 4. Thương hiệu (Branding), Dịch vụ (IHIP) & Bao bì Bền vững\n\n* **Tài sản thương hiệu (Brand Equity):** Giá trị cộng thêm mà tên thương hiệu mang lại giúp khách hàng sẵn sàng trả giá cao hơn và trung thành hơn.\n* **4 Đặc trưng của Dịch vụ (IHIP):** *Vô hình (Intangibility)*, *Không tách rời (Inseparability)*, *Không đồng nhất (Variability)* và *Không lưu trữ được (Perishability)*.\n\n> [!EXAMPLE] Kéo dài Vòng đời Sản phẩm (PLC) ở giai đoạn Bão hòa\n> Coca-Cola tránh suy thoái bằng cách liên tục làm mới **Độ sâu** sản phẩm (Coca Zero, Coca vị cà phê, lon mini) và làm mới chiến dịch cảm xúc mùa Tết để giữ vững tài sản thương hiệu.\n\n> [!WARNING] Rủi ro mở rộng thương hiệu quá mức (Over-extension)\n> Gắn cùng một tên thương hiệu lên quá nhiều ngành hàng không liên quan có thể làm loãng bản sắc cốt lõi và suy giảm **Brand Equity**.\n\nTham khảo thêm chương Product & Branding tại [OpenStax Principles of Marketing](https://openstax.org/details/books/principles-marketing).",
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
      "id": "mkt_i05_quiz",
      "moduleId": "mkt_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Sản phẩm, Dịch vụ & PLC (6 câu • 10 phút)",
      "summary": "Kiểm tra hiểu biết về 3 cấp độ sản phẩm, danh mục, dịch vụ và vòng đời sản phẩm.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "mkt_q5_1",
            "type": "SINGLE_CHOICE",
            "content": "Chính sách bảo hành 24 tháng, giao hàng miễn phí và tổng đài hỗ trợ 24/7 khi mua máy lạnh thuộc cấp độ sản phẩm nào?",
            "options": [
              {
                "id": "a",
                "text": "Giá trị cốt lõi (Core Value)"
              },
              {
                "id": "b",
                "text": "Sản phẩm hiện thực (Actual Product)"
              },
              {
                "id": "c",
                "text": "Sản phẩm gia tăng (Augmented Product)"
              },
              {
                "id": "d",
                "text": "Sản phẩm công nghiệp"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Bảo hành, lắp đặt, giao hàng và hậu mãi thuộc cấp độ Sản phẩm gia tăng (Augmented Product)."
          },
          {
            "id": "mkt_q5_2",
            "type": "SINGLE_CHOICE",
            "content": "Một chiếc ghế trống trên chuyến bay sau khi máy bay cất cánh không thể đem cất kho để bán vào ngày hôm sau. Đây là đặc trưng nào của dịch vụ?",
            "options": [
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
              },
              {
                "id": "d",
                "text": "Tính hữu hình"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Dịch vụ không thể sản xuất trước và lưu kho (Perishability)."
          },
          {
            "id": "mkt_q5_3",
            "type": "SINGLE_CHOICE",
            "content": "Giai đoạn nào trong Vòng đời Sản phẩm (PLC) thường có lợi nhuận âm hoặc rất thấp do chi phí tung sản phẩm và truyền thông ban đầu lớn?",
            "options": [
              {
                "id": "a",
                "text": "Giới thiệu (Introduction)"
              },
              {
                "id": "b",
                "text": "Tăng trưởng (Growth)"
              },
              {
                "id": "c",
                "text": "Bão hòa (Maturity)"
              },
              {
                "id": "d",
                "text": "Thu hoạch"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ở giai đoạn Giới thiệu, doanh số còn thấp trong khi chi phí R&D, thiết lập kênh và quảng bá rất cao."
          },
          {
            "id": "mkt_q5_4",
            "type": "SINGLE_CHOICE",
            "content": "Khi một hãng sữa bổ sung thêm hương vị Matcha và dung tích 110ml cho dòng sữa tươi hiện có, hãng đang tăng chiều nào của danh mục sản phẩm?",
            "options": [
              {
                "id": "a",
                "text": "Bề rộng (Width)"
              },
              {
                "id": "b",
                "text": "Độ sâu (Depth)"
              },
              {
                "id": "c",
                "text": "Tính đồng nhất (Consistency)"
              },
              {
                "id": "d",
                "text": "Cấp độ kênh phân phối"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Thêm biến thể (hương vị, kích cỡ) trong cùng một dòng sản phẩm là tăng Độ sâu (Depth)."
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
            "explanation": "Ở giai đoạn Bão hòa, cần đổi mới sản phẩm, tìm phân khúc mới hoặc tối ưu 4Ps để duy trì thị phần và lợi nhuận."
          },
          {
            "id": "mkt_q5_6",
            "type": "SINGLE_CHOICE",
            "content": "Bao bì sản phẩm thường được gọi là \"người bán hàng thầm lặng\" (silent salesman) vì lý do chính nào?",
            "options": [
              {
                "id": "a",
                "text": "Thu hút ánh nhìn trên kệ, truyền tải thông tin thương hiệu và thúc đẩy quyết định mua ngay tại điểm bán"
              },
              {
                "id": "b",
                "text": "Giúp doanh nghiệp không cần nhân viên thu ngân"
              },
              {
                "id": "c",
                "text": "Làm giảm hoàn toàn chi phí vận chuyển về 0"
              },
              {
                "id": "d",
                "text": "Thay thế hoàn toàn hoạt động quảng cáo trực tuyến"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bao bì vừa bảo vệ sản phẩm vừa tạo điểm nhấn nhận diện và thuyết phục người mua ngay tại quầy kệ."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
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
      "title": "Bài giảng Chương 6: Định giá Sản phẩm & Dịch vụ (Công thức KaTeX)",
      "summary": "Video Pragmatic Leaders + 3 phương pháp định giá, Công thức Hòa vốn & Cộng chi phí KaTeX, Hớt váng vs Thâm nhập & Đạo đức định giá.",
      "contentText": "> **Video học thuật đi kèm:** *Skimming vs. Penetration Strategy: The Ultimate Pricing Guide* (Pragmatic Leaders — xem trực tiếp phía trên).\n\n## 1. Ba Phương pháp Định giá Nền tảng\n\nGiá là chữ **P duy nhất trong 4Ps trực tiếp tạo ra doanh thu** (3 chữ P còn lại tạo ra chi phí). Khoảng giá hợp lý nằm giữa **Giá sàn (Chi phí)** và **Giá trần (Giá trị cảm nhận của khách hàng)**:\n\n1. **Định giá dựa trên Giá trị Khách hàng (Value-Based Pricing):** Xuất phát từ mức giá khách hàng sẵn sàng chi trả cho giá trị nhận được, sau đó mới thiết kế chi phí mục tiêu.\n2. **Định giá dựa trên Chi phí (Cost-Based Pricing):** Cộng thêm tỷ lệ lãi mong muốn vào giá thành đơn vị.\n3. **Định giá dựa trên Cạnh tranh (Competition-Based Pricing):** Đặt giá ngang bằng, cao hơn hoặc thấp hơn đối thủ trực tiếp.\n\n## 2. Công thức Định giá Cộng chi phí & Điểm Hòa vốn (Break-Even)\n\n**a) Định giá cộng lãi theo chi phí (Cost-Plus Pricing):**\n$$P = C_{\\text{đơn vị}} \\times (1 + m) \\quad \\text{hoặc theo tỷ suất lợi nhuận trên giá bán: } P = \\frac{C_{\\text{đơn vị}}}{1 - r}$$\n\n**b) Sản lượng Hòa vốn (Break-Even Volume):**\n$$Q_{\\text{BE}} = \\frac{FC}{P - VC}$$\n\nTrong đó: $FC$ là Tổng định phí (thuê mặt bằng, khấu hao), $VC$ là Biến phí mỗi đơn vị (nguyên liệu, bao bì), $P$ là Giá bán đơn vị, và $(P - VC)$ là **Số dư đảm phí đơn vị (Contribution Margin)**.\n\n> [!EXAMPLE] Ví dụ tính Điểm Hòa vốn\n> Một xưởng rang cà phê có định phí $FC = 60.000.000\\text{đ/tháng}$, biến phí $VC = 70.000\\text{đ/gói}$, giá bán dự kiến $P = 150.000\\text{đ/gói}$.\n> * Số dư đảm phí mỗi gói: $P - VC = 150.000 - 70.000 = 80.000\\text{đ}$.\n> * Sản lượng hòa vốn: $Q_{\\text{BE}} = \\frac{60.000.000}{80.000} = \\mathbf{750\\text{ gói/tháng}}$. Bán từ gói thứ 751 trở đi xưởng bắt đầu có lãi!\n\n## 3. Định giá Sản phẩm Mới: Hớt váng vs Thâm nhập\n\n| Tiêu chí | Định giá Hớt váng (Market-Skimming) | Định giá Thâm nhập (Market-Penetration) |\n| :--- | :--- | :--- |\n| **Mức giá khởi điểm** | **Rất cao**, sau đó hạ dần theo từng lớp khách hàng | **Thấp** ngay từ đầu để chiếm nhanh thị phần lớn |\n| **Điều kiện áp dụng** | Sản phẩm đổi mới vượt trội, ít đối thủ, cầu ít co giãn theo giá | Thị trường nhạy cảm giá, lợi thế quy mô lớn, cần chặn đối thủ |\n| **Ví dụ điển hình** | iPhone dòng Pro mới ra mắt, công nghệ chip mới | Ứng dụng gọi xe, nền tảng streaming khi mới vào thị trường |\n\n## 4. Các Chiến thuật Điều chỉnh Giá & Đạo đức Định giá\n\n* **Định giá tâm lý (Psychological Pricing):** Giá lẻ **99.000đ** tạo cảm giác rẻ hơn đáng kể so với **100.000đ** (hiệu ứng chữ số bên trái); giá chẵn tròn (ví dụ: 5.000.000đ) thường dùng cho hàng xa xỉ.\n* **Định giá gói (Product Bundle Pricing):** Combo đồ ăn nhanh, gói phần mềm Office 365 giúp tăng giá trị đơn hàng.\n* **Định giá sản phẩm bổ trợ (Captive-Product Pricing):** Bán máy in hoặc tay cầm dao cạo giá rẻ, thu lợi nhuận cao từ hộp mực và lưỡi dao thay thế.\n\n> [!WARNING] Đạo đức & Pháp lý trong Định giá\n> Pháp luật cạnh tranh nghiêm cấm **Thông đồng ấn định giá (Price Fixing)** giữa các đối thủ, **Bán phá giá hủy diệt (Predatory Pricing)** để loại bỏ đối thủ nhỏ, và **Nâng giá ảo rồi giảm giá giả (Deceptive Pricing)**.",
      "config": {},
      "estimatedMinutes": 30,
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
      "id": "mkt_i06_quiz",
      "moduleId": "mkt_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Định giá Sản phẩm & Dịch vụ (6 câu • 10 phút)",
      "summary": "Bài tập tính hòa vốn và nhận diện các chiến lược định giá.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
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
                "id": "b",
                "text": "2.000 sản phẩm"
              },
              {
                "id": "c",
                "text": "2.500 sản phẩm"
              },
              {
                "id": "d",
                "text": "1.500 sản phẩm"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Q_BE = 100.000.000 / (110.000 - 60.000) = 100.000.000 / 50.000 = 2.000 sản phẩm."
          },
          {
            "id": "mkt_q6_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong 4Ps, yếu tố nào là yếu tố DUY NHẤT trực tiếp mang lại doanh thu cho doanh nghiệp?",
            "options": [
              {
                "id": "a",
                "text": "Product"
              },
              {
                "id": "b",
                "text": "Price"
              },
              {
                "id": "c",
                "text": "Place"
              },
              {
                "id": "d",
                "text": "Promotion"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Price trực tiếp tạo doanh thu; Product, Place và Promotion đại diện cho các khoản đầu tư/chi phí."
          },
          {
            "id": "mkt_q6_3",
            "type": "SINGLE_CHOICE",
            "content": "Một hãng công nghệ bán máy pha cà phê viên nén với giá rất rẻ nhưng bán viên nén cà phê độc quyền với biên lợi nhuận cao. Đây là chiến lược nào?",
            "options": [
              {
                "id": "a",
                "text": "Định giá hớt váng"
              },
              {
                "id": "b",
                "text": "Định giá sản phẩm bổ trợ (Captive-Product Pricing)"
              },
              {
                "id": "c",
                "text": "Định giá theo khu vực địa lý"
              },
              {
                "id": "d",
                "text": "Bán phá giá hủy diệt"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Viên nén là sản phẩm bắt buộc đi kèm với máy — ví dụ kinh điển của Captive-Product Pricing."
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
                "id": "b",
                "text": "Sản phẩm là hàng xa xỉ độc bản chỉ bán cho 1% người giàu nhất"
              },
              {
                "id": "c",
                "text": "Doanh nghiệp không thể mở rộng công suất sản xuất"
              },
              {
                "id": "d",
                "text": "Khách hàng hoàn toàn không quan tâm đến giá bán"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giá thấp thu hút khối lượng lớn khi thị trường nhạy cảm giá và tạo lợi thế quy mô để giữ biên lợi nhuận."
          },
          {
            "id": "mkt_q6_5",
            "type": "SINGLE_CHOICE",
            "content": "Các chuỗi rạp chiếu phim bán Combo \"Bắp + Nước + Vé\" rẻ hơn so với mua lẻ từng món là ứng dụng của chiến thuật nào?",
            "options": [
              {
                "id": "a",
                "text": "Định giá gói sản phẩm (Product Bundle Pricing)"
              },
              {
                "id": "b",
                "text": "Định giá hớt váng"
              },
              {
                "id": "c",
                "text": "Định giá thông đồng"
              },
              {
                "id": "d",
                "text": "Định giá chiết khấu tiền mặt"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Gộp nhiều sản phẩm thành một gói với mức giá hấp dẫn hơn mua lẻ là Product Bundle Pricing."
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
                "id": "b",
                "text": "Thông đồng ấn định giá (Price Fixing — vi phạm luật cạnh tranh)"
              },
              {
                "id": "c",
                "text": "Định giá tâm lý"
              },
              {
                "id": "d",
                "text": "Định giá khuyến mãi"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Price Fixing là hành vi thỏa thuận hạn chế cạnh tranh bị nghiêm cấm theo pháp luật."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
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
      "title": "Bài giảng Chương 7: Kênh Phân phối & Chuyển giao Giá trị (Place)",
      "summary": "Video Mike Clayton + Cấp độ kênh 0–3, 3 cường độ phân phối, Xung đột kênh ngang/dọc, VMS & Xu hướng Omnichannel.",
      "contentText": "> **Video học thuật đi kèm:** *Marketing Mix: Place and Distribution Channels* (Management Courses - Mike Clayton — xem trực tiếp phía trên).\n\n## 1. Vai trò & Các Cấp độ Kênh Phân phối\n\n**Kênh phân phối (Marketing Channel)** là tập hợp các tổ chức phụ thuộc lẫn nhau giúp đưa sản phẩm/dịch vụ sẵn sàng đến tay người tiêu dùng đúng nơi, đúng lúc. Trung gian giúp **giảm số lượng giao dịch tiếp xúc** (ví dụ: 3 nhà sản xuất bán cho 3 khách hàng cần $3 \\times 3 = 9$ giao dịch trực tiếp, nhưng qua 1 nhà phân phối chỉ còn $3 + 3 = 6$ giao dịch!).\n\n* **Kênh cấp 0 (Trực tiếp — D2C):** Nhà sản xuất → Người tiêu dùng (Website hãng, cửa hàng flagship, bán hàng trực tiếp).\n* **Kênh cấp 1:** Nhà sản xuất → Nhà bán lẻ (Siêu thị, Điện Máy Xanh) → Người tiêu dùng.\n* **Kênh cấp 2:** Nhà sản xuất → Nhà bán buôn (Nhà phân phối vùng) → Nhà bán lẻ (Tạp hóa) → Người tiêu dùng.\n* **Kênh cấp 3:** Nhà sản xuất → Đại lý/Môi giới → Nhà bán buôn → Nhà bán lẻ → Người tiêu dùng.\n\n## 2. Ba Chiến lược Cường độ Phân phối\n\n| Chiến lược | Mức độ phủ điểm bán | Loại sản phẩm phù hợp |\n| :--- | :--- | :--- |\n| **Phân phối Rộng rãi (Intensive)** | Phủ tối đa mọi điểm bán có thể | Hàng tiêu dùng nhanh (FMCG): nước giải khát, mì gói, kem đánh răng |\n| **Phân phối Chọn lọc (Selective)** | Chọn một số đại lý đạt chuẩn trưng bày & dịch vụ | Điện tử, thời trang trung–cao cấp, mỹ phẩm chính hãng |\n| **Phân phối Độc quyền (Exclusive)** | Chỉ 1–2 nhà phân phối duy nhất trong một khu vực địa lý | Siêu xe, đồng hồ xa xỉ (Rolex), thời trang haute couture |\n\n## 3. Quản trị Xung đột Kênh & Xu hướng Omnichannel\n\n* **Xung đột kênh ngang (Horizontal Conflict):** Xảy ra giữa các trung gian **cùng cấp** (ví dụ: hai đại lý cùng khu vực phá giá lẫn nhau).\n* **Xung đột kênh dọc (Vertical Conflict):** Xảy ra giữa các cấp **khác nhau** trong cùng kênh (ví dụ: nhà sản xuất mở gian hàng Shopee Mall bán rẻ hơn giá đại lý truyền thống).\n* **Hệ thống Marketing Dọc (VMS — Vertical Marketing System):** Nhà sản xuất, bán buôn và bán lẻ hoạt động như một hệ thống thống nhất (gồm *VMS Tập đoàn*, *VMS Hợp đồng/Nhượng quyền Franchise* như Highlands/Mixue, và *VMS Được quản lý*).\n* **Phân phối Đa kênh Hợp nhất (Omnichannel):** Kết nối liền mạch trải nghiệm giữa cửa hàng vật lý, Website, sàn TMĐT và ứng dụng di động (ví dụ: *mua online – nhận tại cửa hàng BOPIS*, tích điểm chung toàn hệ thống).\n\n> [!EXAMPLE] Mô hình Omnichannel tại Việt Nam\n> Chuỗi bán lẻ như Thế Giới Di Động hay Concung cho phép khách tra cứu tồn kho theo từng cửa hàng trên Website/App, đặt giữ hàng online và nhận ngay trong 30 phút tại chi nhánh gần nhất.\n\n> [!WARNING] Quản trị xung đột kênh khi mở bán D2C\n> Khi doanh nghiệp mở kênh bán trực tiếp trên sàn TMĐT song song với hệ thống đại lý truyền thống, cần có chính sách **giá niêm yết đồng nhất** hoặc **mã sản phẩm (SKU) riêng cho kênh online** để tránh xung đột kênh dọc.\n\nXem thêm tại [OpenStax — Principles of Marketing](https://openstax.org/details/books/principles-marketing) và [LibreTexts Marketing](https://biz.libretexts.org/Bookshelves/Marketing).",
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
      "id": "mkt_i07_quiz",
      "moduleId": "mkt_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 7: Kênh Phân phối (6 câu • 10 phút)",
      "summary": "Kiểm tra kiến thức về cấp độ kênh, cường độ phân phối và quản trị xung đột.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "mkt_q7_1",
            "type": "SINGLE_CHOICE",
            "content": "Kênh phân phối theo sơ đồ: Nhà sản xuất → Nhà bán buôn → Nhà bán lẻ → Người tiêu dùng là kênh cấp mấy?",
            "options": [
              {
                "id": "a",
                "text": "Kênh cấp 0"
              },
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
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Số cấp kênh bằng số tầng trung gian giữa nhà sản xuất và người tiêu dùng cuối (2 trung gian = kênh cấp 2)."
          },
          {
            "id": "mkt_q7_2",
            "type": "SINGLE_CHOICE",
            "content": "Một hãng nước giải khát muốn sản phẩm xuất hiện ở mọi siêu thị, cửa hàng tiện lợi, tạp hóa và quán ăn. Đây là chiến lược nào?",
            "options": [
              {
                "id": "a",
                "text": "Phân phối Độc quyền (Exclusive)"
              },
              {
                "id": "b",
                "text": "Phân phối Chọn lọc (Selective)"
              },
              {
                "id": "c",
                "text": "Phân phối Rộng rãi (Intensive)"
              },
              {
                "id": "d",
                "text": "Phân phối B2B trực tiếp"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hàng tiêu dùng nhanh (FMCG) cần độ phủ tối đa bằng chiến lược Intensive Distribution."
          },
          {
            "id": "mkt_q7_3",
            "type": "SINGLE_CHOICE",
            "content": "Khi nhà sản xuất mở gian hàng online bán giá thấp hơn giá nhập của các đại lý truyền thống khiến đại lý phản đối, đây là loại xung đột nào?",
            "options": [
              {
                "id": "a",
                "text": "Xung đột kênh ngang (Horizontal Conflict)"
              },
              {
                "id": "b",
                "text": "Xung đột kênh dọc (Vertical Conflict)"
              },
              {
                "id": "c",
                "text": "Xung đột nội bộ phòng kế toán"
              },
              {
                "id": "d",
                "text": "Xung đột thương hiệu quốc tế"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Xung đột giữa nhà sản xuất và đại lý (hai cấp khác nhau trong kênh) là Vertical Conflict."
          },
          {
            "id": "mkt_q7_4",
            "type": "SINGLE_CHOICE",
            "content": "Hãng đồng hồ xa xỉ chỉ cấp phép bán hàng cho duy nhất 1 showroom đạt chuẩn tại Hà Nội và 1 showroom tại TP.HCM. Đây là chiến lược nào?",
            "options": [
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
              },
              {
                "id": "d",
                "text": "Phân phối đại trà"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giới hạn số lượng điểm bán rất ít nhằm bảo vệ đẳng cấp thương hiệu là Exclusive Distribution."
          },
          {
            "id": "mkt_q7_5",
            "type": "SINGLE_CHOICE",
            "content": "Mô hình khách hàng đặt mua trên ứng dụng di động, nhận hàng tại cửa hàng gần nhà (BOPIS) và tích điểm chung toàn hệ thống thể hiện xu hướng nào?",
            "options": [
              {
                "id": "a",
                "text": "Phân phối Đa kênh Hợp nhất (Omnichannel)"
              },
              {
                "id": "b",
                "text": "Phân phối đơn kênh truyền thống"
              },
              {
                "id": "c",
                "text": "Xung đột kênh ngang"
              },
              {
                "id": "d",
                "text": "Kênh cấp 3"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Omnichannel đồng bộ hóa trải nghiệm và dữ liệu khách hàng liền mạch giữa kênh trực tuyến và cửa hàng vật lý."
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
                "id": "b",
                "text": "8 giao dịch (4 + 4)"
              },
              {
                "id": "c",
                "text": "12 giao dịch"
              },
              {
                "id": "d",
                "text": "16 giao dịch"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Trung gian chuyển phép nhân (M × N = 16) thành phép cộng (M + N = 8), tối ưu hiệu quả kinh tế của kênh."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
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
      "title": "Bài giảng Chương 8: Truyền thông Marketing Tích hợp (IMC)",
      "summary": "Video Dr. Manis + 5 công cụ IMC, Quy trình lập kế hoạch 7 bước, Phễu AIDA, Chiến lược Đẩy/Kéo & Đạo đức truyền thông.",
      "contentText": "> **Video học thuật đi kèm:** *What is Integrated Marketing Communications (IMC)?* (Dr. Manis — xem trực tiếp phía trên).\n\n## 1. Bản chất IMC & Năm Công cụ Xúc tiến Hỗn hợp\n\n**IMC (Integrated Marketing Communications)** là việc tích hợp và phối hợp chặt chẽ mọi kênh truyền thông để truyền tải một **thông điệp rõ ràng, nhất quán và thuyết phục** về tổ chức và sản phẩm.\n\n| Công cụ IMC | Đặc trưng cốt lõi | Ví dụ ứng dụng |\n| :--- | :--- | :--- |\n| **1. Quảng cáo (Advertising)** | Hình thức truyền thông phi cá nhân, **có trả phí**, tiếp cận đại chúng | TVC, Billboard, YouTube Ads, Facebook Ads |\n| **2. Khuyến mãi (Sales Promotion)** | Khích lệ **ngắn hạn** nhằm thúc đẩy mua ngay lập tức | Voucher giảm giá, mua 1 tặng 1, dùng thử mẫu (sampling) |\n| **3. Quan hệ Công chúng (PR)** | Xây dựng hình ảnh tốt đẹp & xử lý khủng hoảng (**độ tin cậy cao**) | Họp báo, bài PR báo chí, tài trợ cộng đồng (CSR) |\n| **4. Bán hàng Cá nhân (Personal Selling)** | Tương tác trực tiếp 1-1 giữa nhân viên bán hàng & khách hàng | Tư vấn B2B, bất động sản, bảo hiểm nhân thọ |\n| **5. Marketing Trực tiếp & Số** | Giao tiếp trực tiếp tới cá nhân cụ thể để nhận phản hồi ngay | Email Marketing, SMS/Zalo OA, Telesales, Livestream |\n\n## 2. Quy trình Lập Kế hoạch IMC (7 Bước) & Mô hình AIDA\n\n1. **Xác định công chúng mục tiêu** → 2. **Xác định mục tiêu truyền thông** (theo phễu **AIDA**: *Attention → Interest → Desire → Action*) → 3. **Thiết kế thông điệp** (Lý tính / Cảm tính / Đạo đức) → 4. **Lựa chọn kênh truyền thông** → 5. **Hoạch định ngân sách** (*Theo khả năng, Theo % doanh số, Ngang bằng cạnh tranh, hoặc Theo mục tiêu & nhiệm vụ — tối ưu nhất*) → 6. **Phối hợp công cụ IMC** → 7. **Đo lường kết quả**.\n\n## 3. Chiến lược Đẩy (Push) vs Chiến lược Kéo (Pull)\n\n* **Chiến lược Đẩy (Push Strategy):** Nhà sản xuất dùng *bán hàng cá nhân & khuyến mãi thương mại* để **đẩy** sản phẩm qua nhà bán buôn → bán lẻ → người tiêu dùng.\n* **Chiến lược Kéo (Pull Strategy):** Nhà sản xuất đổ ngân sách *quảng cáo & khuyến mãi tiêu dùng* trực tiếp tới người tiêu dùng cuối, tạo nhu cầu khiến người mua **hỏi mua tại cửa hàng**, từ đó **kéo** sản phẩm qua kênh phân phối.\n\n> [!EXAMPLE] Chiến dịch IMC đồng bộ mùa Tết\n> Một hãng bánh kẹo dùng **TVC & YouTube** kể câu chuyện đoàn viên (*Advertising*), phát **bài báo về quỹ từ thiện** (*PR*), chạy **tặng bao lì xì & giảm 15% tại siêu thị** (*Sales Promotion*) và gửi **mã ưu đãi qua Zalo OA** (*Direct/Digital*) — tất cả xoay quanh 1 thông điệp duy nhất.\n\n> [!WARNING] Đạo đức trong Truyền thông Marketing\n> Tránh tuyệt đối quảng cáo sai sự thật (*bait-and-switch*), thổi phồng công dụng thực phẩm chức năng/mỹ phẩm, sử dụng KOL/KOC quảng bá sản phẩm chưa trải nghiệm và khai thác tâm lý trẻ em thiếu chuẩn mực.",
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
      "id": "mkt_i08_quiz",
      "moduleId": "mkt_m08",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 8: Truyền thông Marketing Tích hợp (6 câu • 10 phút)",
      "summary": "Kiểm tra kiến thức về 5 công cụ IMC, chiến lược Push/Pull và hoạch định ngân sách.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "mkt_q8_1",
            "type": "SINGLE_CHOICE",
            "content": "Công cụ IMC nào đặc biệt hiệu quả trong việc kích thích hành vi mua NGAY LẬP TỨC trong ngắn hạn?",
            "options": [
              {
                "id": "a",
                "text": "Khuyến mãi (Sales Promotion — voucher, giảm giá, tặng kèm)"
              },
              {
                "id": "b",
                "text": "Quan hệ công chúng (PR)"
              },
              {
                "id": "c",
                "text": "Xây dựng bộ nhận diện thương hiệu"
              },
              {
                "id": "d",
                "text": "Báo cáo phát triển bền vững"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sales Promotion cung cấp động lực ngắn hạn để thúc đẩy chuyển đổi tức thì."
          },
          {
            "id": "mkt_q8_2",
            "type": "SINGLE_CHOICE",
            "content": "Một hãng sữa chạy TVC và TikTok mạnh mẽ nhắm thẳng vào các bà mẹ bỉm sữa để họ ra siêu thị hỏi mua thương hiệu của hãng. Đây là chiến lược nào?",
            "options": [
              {
                "id": "a",
                "text": "Chiến lược Đẩy (Push Strategy)"
              },
              {
                "id": "b",
                "text": "Chiến lược Kéo (Pull Strategy)"
              },
              {
                "id": "c",
                "text": "Chiến lược Hớt váng"
              },
              {
                "id": "d",
                "text": "Chiến lược Thu hoạch"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tạo sức hút trực tiếp từ người tiêu dùng cuối để kéo hàng qua hệ thống bán lẻ là Pull Strategy."
          },
          {
            "id": "mkt_q8_3",
            "type": "SINGLE_CHOICE",
            "content": "Trong 4 phương pháp xác định ngân sách truyền thông, phương pháp nào được đánh giá là logic và khoa học nhất?",
            "options": [
              {
                "id": "a",
                "text": "Theo khả năng chi trả (Affordable)"
              },
              {
                "id": "b",
                "text": "Theo tỷ lệ % doanh số"
              },
              {
                "id": "c",
                "text": "Ngang bằng đối thủ cạnh tranh"
              },
              {
                "id": "d",
                "text": "Theo mục tiêu và nhiệm vụ (Objective-and-Task)"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Objective-and-Task xác định rõ mục tiêu truyền thông, liệt kê nhiệm vụ cần làm rồi ước tính chi phí tương ứng."
          },
          {
            "id": "mkt_q8_4",
            "type": "SINGLE_CHOICE",
            "content": "Công cụ IMC nào phát huy hiệu quả CAO NHẤT khi bán các hệ thống máy móc công nghiệp B2B giá trị lớn cần đàm phán sâu?",
            "options": [
              {
                "id": "a",
                "text": "Bán hàng cá nhân (Personal Selling)"
              },
              {
                "id": "b",
                "text": "Tờ rơi đại trà"
              },
              {
                "id": "c",
                "text": "Voucher giảm 10.000đ"
              },
              {
                "id": "d",
                "text": "Billboard ngoài trời"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Personal Selling cho phép tương tác trực tiếp, tư vấn kỹ thuật chuyên sâu và xây dựng niềm tin dài hạn với Buying Center."
          },
          {
            "id": "mkt_q8_5",
            "type": "SINGLE_CHOICE",
            "content": "Mục tiêu cốt lõi của chữ \"I\" (Integrated — Tích hợp) trong IMC là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ dùng duy nhất một kênh truyền thông để tiết kiệm tiền"
              },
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
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "IMC phối hợp các công cụ để khách hàng nhận được thông điệp nhất quán xuyên suốt mọi điểm chạm."
          },
          {
            "id": "mkt_q8_6",
            "type": "SINGLE_CHOICE",
            "content": "Trong mô hình AIDA, giai đoạn đứng ngay sau \"Attention\" (Thu hút sự chú ý) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Action (Hành động)"
              },
              {
                "id": "b",
                "text": "Interest (Tạo sự quan tâm/thích thú)"
              },
              {
                "id": "c",
                "text": "Desire (Khơi gợi mong muốn)"
              },
              {
                "id": "d",
                "text": "Loyalty (Trung thành)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Trình tự chuẩn: Attention → Interest → Desire → Action."
          }
        ]
      },
      "estimatedMinutes": 10,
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
      "id": "mkt_i08_assign",
      "moduleId": "mkt_m08",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Làm việc nhóm: Phân tích PESTEL, Hành vi Khách hàng & Chiến lược STP (10%)",
      "summary": "Nộp báo cáo nhóm phân tích bối cảnh thị trường và thiết kế STP cho một thương hiệu thực tế tại Việt Nam (Rubric 3 tiêu chí).",
      "contentText": "## Yêu cầu Bài tập Làm việc nhóm (Trọng số 10% Quá trình)\n\nNhóm (4–6 sinh viên) chọn một thương hiệu đang kinh doanh tại Việt Nam và nộp báo cáo gồm 3 phần:\n1. **Phân tích Môi trường Marketing:** Đánh giá tác động của ít nhất 3 yếu tố **PESTEL** và 3 lực lượng **Vi mô** đến ngành hàng (có số liệu dẫn chứng).\n2. **Phân tích Hành vi Khách hàng:** Xác định chân dung khách hàng mục tiêu (B2C hoặc B2B) và mô tả hành trình ra quyết định mua.\n3. **Chiến lược STP:** Phân khúc thị trường, chọn thị trường mục tiêu, vẽ **Bản đồ nhận thức (Perceptual Map)** và viết **Tuyên ngôn định vị** chuẩn cấu trúc.\n\n*Đính kèm link Google Docs / Canva / PDF công khai kèm bảng phân công tỷ lệ đóng góp của từng thành viên.*",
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
      "sortOrder": 3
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
      "title": "Bài giảng Chương 9: Digital Marketing & Hệ thống Chỉ số Đo lường",
      "summary": "Video Simplilearn + Marketing Truyền thống vs Digital, Hệ sinh thái công cụ số & Công thức KPI KaTeX (CPM, CTR, CPC, CR, ROI).",
      "contentText": "> **Video học thuật đi kèm:** *Digital Marketing Full Course 2026* (Simplilearn — xem trực tiếp phía trên).\n\n## 1. Marketing Truyền thống vs Digital Marketing\n\n| Tiêu chí | Marketing Truyền thống | Digital Marketing |\n| :--- | :--- | :--- |\n| **Hướng tương tác** | Chủ yếu 1 chiều (TVC, báo in, billboard) | **2 chiều tức thời** (bình luận, inbox, livestream, khảo sát) |\n| **Nhắm mục tiêu** | Rộng, khó lọc chi tiết nhân khẩu/hành vi | **Siêu nhắm mục tiêu (Micro-targeting)** theo sở thích, hành vi tìm kiếm |\n| **Đo lường hiệu quả** | Khó đo chính xác từng đồng chi tiêu | **Đo lường thời gian thực** (Impressions, Click, Lead, ROAS) |\n| **Chi phí khởi điểm** | Thường cao (sản xuất TVC, thuê biển lớn) | Linh hoạt từ ngân sách nhỏ, dễ thử nghiệm A/B Testing |\n\n## 2. Hệ sinh thái Công cụ Digital Marketing Cốt lõi\n\n* **Website & SEO (Search Engine Optimization):** \"Ngôi nhà số\" của thương hiệu; tối ưu hóa công cụ tìm kiếm giúp thu hút lưu lượng tự nhiên bền vững.\n* **Content Marketing & Social Media:** Tạo nội dung hữu ích/giải trí và phân phối trên Facebook, TikTok, YouTube, Instagram, LinkedIn để xây dựng cộng đồng.\n* **Quảng cáo trả phí (PPC / Paid Ads):** Google Search Ads, Display Ads, Social Ads — trả tiền theo lượt nhấp hoặc hiển thị.\n* **Email Marketing, Marketing Automation & Mobile/Affiliate:** Nuôi dưỡng khách hàng tiềm năng tự động, tiếp thị liên kết (KOC/Affiliate) trả hoa hồng theo đơn hàng thành công.\n\n## 3. Các Công thức Đo lường Hiệu quả Digital Marketing (KaTeX)\n\n$$\\text{CTR (Tỷ lệ nhấp)} = \\frac{\\text{Số lượt nhấp (Clicks)}}{\\text{Số lượt hiển thị (Impressions)}} \\times 100\\%$$\n\n$$\\text{CPM (Chi phí trên 1.000 hiển thị)} = \\frac{\\text{Tổng chi phí quảng cáo}}{\\text{Impressions}} \\times 1.000 \\qquad ; \\qquad \\text{CPC} = \\frac{\\text{Tổng chi phí}}{\\text{Clicks}}$$\n\n$$\\text{CR (Tỷ lệ chuyển đổi)} = \\frac{\\text{Số đơn hàng / Hành động mục tiêu}}{\\text{Tổng lượt truy cập (Sessions/Clicks)}} \\times 100\\%$$\n\n$$\\text{ROI Marketing} = \\frac{\\text{Lợi nhuận gộp từ chiến dịch} - \\text{Chi phí Marketing}}{\\text{Chi phí Marketing}} \\times 100\\%$$\n\n> [!EXAMPLE] Ví dụ tính KPI chiến dịch Digital\n> Một chiến dịch chi **10.000.000đ**, đạt **200.000 lượt hiển thị**, **4.000 lượt nhấp** và **120 đơn hàng** (lợi nhuận gộp 250.000đ/đơn = 30.000.000đ):\n> * $\\text{CTR} = \\frac{4.000}{200.000} \\times 100\\% = \\mathbf{2\\%}$\n> * $\\text{CPC} = \\frac{10.000.000}{4.000} = \\mathbf{2.500\\text{đ/click}}$ và $\\text{CPM} = \\frac{10.000.000}{200.000} \\times 1.000 = \\mathbf{50.000\\text{đ}}$\n> * $\\text{CR} = \\frac{120}{4.000} \\times 100\\% = \\mathbf{3\\%}$\n> * $\\text{ROI} = \\frac{30.000.000 - 10.000.000}{10.000.000} \\times 100\\% = \\mathbf{200\\%}$\n\n> [!WARNING] Đạo đức trong Digital Marketing\n> Tuyệt đối tôn trọng quyền riêng tư dữ liệu (thu thập cookie/email phải có sự đồng ý minh bạch), không gửi thư rác (Spam), không mua tương tác ảo (fake reviews/bot clicks) và không sử dụng Dark Patterns đánh lừa người dùng.\n\nTiếp tục học chuyên sâu miễn phí trên [HubSpot Academy](https://academy.hubspot.com/) và khám phá hành vi tìm kiếm tại [Google Trends](https://trends.google.com/trends/).",
      "config": {},
      "estimatedMinutes": 30,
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
      "id": "mkt_i09_assign",
      "moduleId": "mkt_m09",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Thuyết trình Giữa kỳ: Kế hoạch Marketing Mix 4Ps & Digital (20%)",
      "summary": "Trình bày trọn bộ kế hoạch 4Ps + IMC + Digital Marketing (chấm theo đúng Rubric 9 tiêu chí Phụ lục 2 Đề cương 077275).",
      "contentText": "## Yêu cầu Thuyết trình Giữa kỳ (Trọng số 20%)\n\nTiếp nối phần phân tích Môi trường & STP ở Chương 8, nhóm hoàn thiện và thuyết trình **Kế hoạch Marketing Mix 4Ps + Digital Marketing** cho thương hiệu đã chọn:\n1. **Product:** 3 cấp độ sản phẩm, chiến lược thương hiệu/bao bì và định hướng theo giai đoạn PLC.\n2. **Price:** Phương pháp định giá, chiến lược giá (hớt váng/thâm nhập/tâm lý) và tính **Điểm hòa vốn** minh họa.\n3. **Place:** Thiết kế kênh phân phối (cấp độ, cường độ) và giải pháp Omnichannel.\n4. **Promotion & Digital:** Phối hợp công cụ IMC + kênh Digital kèm mục tiêu KPI (CPM, CTR, CR, ROI).\n\n*Nộp link Slide trình chiếu (Canva/Google Slides/PowerPoint) kèm video thuyết trình (nếu học trực tuyến).*",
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
      "id": "mkt_i09_final",
      "moduleId": "mkt_m09",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (12 câu bao phủ 9 Chương • 20 phút • 60%)",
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
                "id": "a",
                "text": "Thu lại giá trị từ khách hàng để tạo lợi nhuận và tài sản khách hàng"
              },
              {
                "id": "b",
                "text": "Cắt giảm toàn bộ chi phí nghiên cứu thị trường"
              },
              {
                "id": "c",
                "text": "Mở rộng nhà máy sản xuất hàng loạt"
              },
              {
                "id": "d",
                "text": "Thay đổi tên thương hiệu mỗi năm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bước 5 là \"Capture value from customers in return\" — thu lợi nhuận và customer equity từ mối quan hệ bền vững."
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
                "id": "b",
                "text": "Social (Xã hội) & Environmental (Môi trường)"
              },
              {
                "id": "c",
                "text": "Chỉ thuộc yếu tố Công nghệ"
              },
              {
                "id": "d",
                "text": "Thuộc môi trường vi mô nhà cung cấp"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Xu hướng lối sống sức khỏe thuộc Social và bảo vệ môi trường thuộc Environmental."
          },
          {
            "id": "mkt_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "[C2] Một người mua căn hộ chung cư đầu tiên dành 6 tháng tìm hiểu pháp lý, so sánh 10 dự án và hỏi ý kiến người thân. Đây là hành vi mua nào?",
            "options": [
              {
                "id": "a",
                "text": "Mua theo thói quen (Habitual)"
              },
              {
                "id": "b",
                "text": "Mua tìm kiếm sự đa dạng (Variety-Seeking)"
              },
              {
                "id": "c",
                "text": "Mua phức tạp (Complex Buying Behavior)"
              },
              {
                "id": "d",
                "text": "Mua lặp lại thẳng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mức độ tham gia rất cao + khác biệt lớn giữa các thương hiệu/dự án là Complex Buying Behavior."
          },
          {
            "id": "mkt_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "[C3] Điểm khác biệt cốt lõi của cầu thị trường B2B so với B2C là gì?",
            "options": [
              {
                "id": "a",
                "text": "Cầu B2B là cầu phái sinh, ít khách hàng hơn nhưng quy mô đơn hàng lớn và mua theo Buying Center"
              },
              {
                "id": "b",
                "text": "Khách hàng B2B luôn mua theo cảm tính cá nhân"
              },
              {
                "id": "c",
                "text": "Thị trường B2B không cần hợp đồng và thông số kỹ thuật"
              },
              {
                "id": "d",
                "text": "Thị trường B2B có số lượng người mua nhiều hơn dân số cả nước"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "B2B đặc trưng bởi cầu phái sinh (derived demand), ít khách hàng nhưng giá trị lớn và quyết định tập thể."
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
                "id": "b",
                "text": "Phân khúc (Segmentation) → Chọn thị trường mục tiêu (Targeting) → Định vị (Positioning)"
              },
              {
                "id": "c",
                "text": "Chọn mục tiêu → Định vị → Phân khúc"
              },
              {
                "id": "d",
                "text": "Quảng cáo → Bán hàng → Phân khúc"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Luôn chia thị trường (S) → chọn phân khúc hấp dẫn nhất (T) → khắc họa hình ảnh khác biệt trong tâm trí phân khúc đó (P)."
          },
          {
            "id": "mkt_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "[C5] Trong 4 giai đoạn của Vòng đời Sản phẩm (PLC), cạnh tranh về giá thường trở nên gay gắt nhất ở giai đoạn nào?",
            "options": [
              {
                "id": "a",
                "text": "Giới thiệu (Introduction)"
              },
              {
                "id": "b",
                "text": "Bão hòa (Maturity)"
              },
              {
                "id": "c",
                "text": "Nghiên cứu ý tưởng"
              },
              {
                "id": "d",
                "text": "Trước khi tung ra thị trường"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Khi thị trường bão hòa, tăng trưởng chậm lại, các đối thủ giành giật thị phần dẫn tới cạnh tranh giá và khuyến mãi gay gắt."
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
            "explanation": "Q_BE = 30.000.000 / (75.000 - 25.000) = 30.000.000 / 50.000 = 600 hộp."
          },
          {
            "id": "mkt_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "[C6] Hãng công nghệ tung mẫu tai nghe chống ồn đột phá với mức giá rất cao để phục vụ nhóm khách hàng tiên phong, rồi mới giảm giá dần. Đây là chiến lược nào?",
            "options": [
              {
                "id": "a",
                "text": "Định giá Thâm nhập (Penetration)"
              },
              {
                "id": "b",
                "text": "Định giá Hớt váng (Market-Skimming)"
              },
              {
                "id": "c",
                "text": "Định giá theo gói"
              },
              {
                "id": "d",
                "text": "Định giá hòa vốn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đặt giá cao ban đầu để \"hớt\" phần lợi nhuận cao từ nhóm ít nhạy cảm giá là Market-Skimming."
          },
          {
            "id": "mkt_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "[C7] Một thương hiệu mỹ phẩm thiên nhiên bán trực tiếp 100% qua Website và cửa hàng riêng của hãng không qua đại lý. Đây là kênh phân phối cấp mấy?",
            "options": [
              {
                "id": "a",
                "text": "Kênh cấp 0 (Trực tiếp — D2C)"
              },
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
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Không có trung gian thương mại giữa nhà sản xuất và người tiêu dùng là kênh cấp 0 (Direct/D2C)."
          },
          {
            "id": "mkt_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "[C8] Hoạt động tài trợ học bổng cho sinh viên và tổ chức họp báo công bố dự án trồng rừng thuộc công cụ nào trong IMC?",
            "options": [
              {
                "id": "a",
                "text": "Khuyến mãi (Sales Promotion)"
              },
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
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "CSR, tài trợ cộng đồng và họp báo xây dựng thiện cảm công chúng là hoạt động cốt lõi của PR."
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
                "id": "b",
                "text": "2,5%"
              },
              {
                "id": "c",
                "text": "4,0%"
              },
              {
                "id": "d",
                "text": "25%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "CTR = (2.500 / 100.000) × 100% = 2,5%."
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
                "id": "b",
                "text": "150%"
              },
              {
                "id": "c",
                "text": "250%"
              },
              {
                "id": "d",
                "text": "60%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "ROI = [(50 - 20) / 20] × 100% = (30 / 20) × 100% = 150%."
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 3
    }
  ],
  "announcements": [
    {
      "id": "mkt_ann_01",
      "classId": "public_lms_mktprin_077275",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Nguyên lý Marketing (077275)",
      "content": "Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.1 (3 Tín chỉ • 9 Chương • Đề cương 077275), tích hợp 9 video YouTube học thuật, giáo trình Mở OpenStax & UMN, 54 Flashcards, 60 câu Quiz tính giờ (kèm công thức định giá/hòa vốn/KPI KaTeX) và 2 bài tập Rubric thực chiến. Chúc bạn học tập hiệu quả!",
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
