<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Digital Marketing (078220)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/digitalMarketingLmsSeed.ts (10 modules, 42 published items).
 */

function ensureDigitalMarketingFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_digmkt_078220';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['dig_i09_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'DIGMKT_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_digmkt_078220",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "078220",
    "title": "Digital Marketing (078220) — Khóa học Mở Miễn phí",
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 078220 • 3 Tín chỉ • 9 Chương). Tích hợp bài giảng Rich Markdown + công thức đo lường KaTeX (CTR, CPC, CPA, ROAS, CLV), 9 video YouTube thực hành (WordPress Elementor, SEO, Content, Social, Google Ads, Mailchimp, GA4), 54 Flashcards, 81 câu Quiz tính giờ và dự án tích hợp đa kênh 30 bước.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "DIGM01",
    "coverTheme": "ocean-indigo",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "45 giờ lý thuyết + 105 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K4): Giải thích được các thuật ngữ, khái niệm liên quan đến Digital Marketing, vai trò, chức năng và tầm quan trọng của Digital Marketing trong kỷ nguyên Internet.",
        "CLO2 (S1): Xây dựng chiến lược tổng thể và kế hoạch cho từng kênh Digital Marketing trên cơ sở phân tích xu hướng môi trường vĩ mô và vi mô.",
        "CLO3 (S3): Phối hợp kỹ năng giao tiếp, làm việc nhóm, thuyết trình, tư duy sáng tạo và giải quyết vấn đề để lựa chọn công cụ Digital Marketing hợp lý.",
        "CLO4 (S4): Kết hợp các công cụ, phần mềm kỹ thuật số (WordPress, SEO, GA4, Google Ads, Facebook Ads, Mailchimp) vào các kênh phổ biến nhằm tối ưu hiệu suất.",
        "CLO5 (A2): Rèn luyện ý thức tự học, chủ động nghiên cứu, trách nhiệm xã hội và đạo đức nghề nghiệp để thích nghi với sự thay đổi của công nghệ số."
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
          "topic": "Chương 1: Tổng quan về Digital Marketing",
          "activity": "Video + Marketing 4.0/5.0, Multi-channel & Chiến lược + Flashcards + Quiz C1"
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Thiết kế Website WordPress với Elementor",
          "activity": "Video Elementor + Landing Page chuyển đổi cao + Flashcards + Quiz C2"
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Marketing bằng Công cụ Tìm kiếm (SEO)",
          "activity": "Video SEO + Crawl/Index/Rank, Từ khóa & On/Off-page + Flashcards + Quiz C3"
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Content Marketing & Ứng dụng AI",
          "activity": "Video Content + Inbound/Outbound, AIDA/PAS, Viral & AI + Flashcards + Quiz C4"
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Marketing qua Mạng Xã hội (Social Media)",
          "activity": "Video Social + Hệ sinh thái MXH & Đo lường + Flashcards + Quiz C5"
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 6: Quảng cáo Trực tuyến (Google Ads, Facebook Ads & Remarketing)",
          "activity": "Video Google Ads + CPM/CPC/CPA/ROAS & Quality Score + Flashcards + Quiz C6"
        },
        {
          "week": "Tuần 7 (20g)",
          "topic": "Chương 7: Email Marketing & Quản trị Quan hệ Khách hàng (e-CRM)",
          "activity": "Video Mailchimp + Open Rate/CTR, e-CRM & Mô hình IDIC + Flashcards + Quiz C7"
        },
        {
          "week": "Tuần 8 (20g)",
          "topic": "Chương 8: Lập Kế hoạch Digital Marketing (SOSTAC & SMART)",
          "activity": "Video Performance + Buyer Persona, KPI + Thuyết trình (20%) + Quiz C8"
        },
        {
          "week": "Tuần 9 (20g)",
          "topic": "Chương 9: Dự án Tích hợp Đa kênh (30 Bước) & GA4",
          "activity": "Video GA4 + Flashcards + Quiz C9 + Tiểu luận Dự án (50%) + Đề Cuối kỳ (16 câu)"
        }
      ],
      "capstoneScenario": {
        "title": "Dự án Thực thi Hệ sinh thái Digital Marketing Đa kênh (Checklist 30 Bước)",
        "description": "Xuyên suốt 9 chương, bạn xây dựng trọn bộ hệ sinh thái số cho một thương hiệu/dự án kinh doanh thực tế: Thiết kế Website WordPress tối thiểu 5 trang (Elementor) + 3 bài Blog chuẩn SEO (Yoast) + Gắn mã theo dõi Google Analytics 4 (GA4) + Triển khai Google Search Ads + Quản trị Fanpage Facebook (15 bài viết & chạy Ads) + Thu thập danh sách Email & gửi bản tin qua Mailchimp + Báo cáo đo lường hiệu suất.",
        "deliverables": [
          "Kế hoạch Chiến lược Digital Marketing & Slide Thuyết trình nhóm (Rubric Thuyết trình — 20%)",
          "Hệ sinh thái thực thi 30 bước: Website WordPress + SEO + GA4 + Social + Ads + Mailchimp",
          "Tiểu luận Báo cáo Kết quả Dự án Đa kênh (Rubric Tiểu luận — 50%) & Đề Cuối kỳ 16 câu"
        ]
      },
      "resourcePortals": [
        {
          "name": "eMarketing: Essential Guide (Rob Stokes — OTL)",
          "url": "https://open.umn.edu/opentextbooks/textbooks/emarketing-the-essential-guide-to-marketing-in-a-digital-world",
          "category": "Giáo trình OER"
        },
        {
          "name": "OpenStax Principles of Marketing (CC-BY 4.0)",
          "url": "https://openstax.org/details/books/principles-marketing",
          "category": "Giáo trình OER"
        },
        {
          "name": "Google Search Central — SEO Starter Guide",
          "url": "https://developers.google.com/search/docs/fundamentals/seo-starter-guide",
          "category": "Tài liệu SEO"
        },
        {
          "name": "Google Skillshop (Google Ads & GA4)",
          "url": "https://skillshop.withgoogle.com/",
          "category": "Chứng chỉ Google"
        },
        {
          "name": "HubSpot Academy (Inbound & Content)",
          "url": "https://academy.hubspot.com/",
          "category": "Học viện Mở"
        },
        {
          "name": "WordPress.org Documentation",
          "url": "https://wordpress.org/documentation/",
          "category": "Thiết kế Web"
        },
        {
          "name": "Meta Blueprint (Facebook & Instagram Ads)",
          "url": "https://www.facebook.com/business/learn",
          "category": "Social Ads"
        },
        {
          "name": "Google Trends (Nghiên cứu Xu hướng)",
          "url": "https://trends.google.com/trends/",
          "category": "Công cụ Dữ liệu"
        }
      ]
    },
    "createdAt": "2026-12-24T03:39:53.345Z",
    "updatedAt": "2026-12-24T03:39:53.345Z"
  },
  "modules": [
    {
      "id": "dig_m00",
      "classId": "public_lms_digmkt_078220",
      "title": "Tổng quan & Định hướng học tập (078220)",
      "description": "Lộ trình 9 tuần (150 giờ), giáo trình Mở eMarketing (Rob Stokes), Google SEO Guide và quy chế đánh giá 30–20–50.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z"
    },
    {
      "id": "dig_m01",
      "classId": "public_lms_digmkt_078220",
      "title": "Chương 1: Tổng quan về Digital Marketing",
      "description": "Tuần 1 • 15 giờ • CLO1, CLO5 • Marketing 4.0/5.0, Multi-channel, E-commerce & Truyền thông số",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z"
    },
    {
      "id": "dig_m02",
      "classId": "public_lms_digmkt_078220",
      "title": "Chương 2: Thiết kế Website WordPress với Elementor",
      "description": "Tuần 2 • 15 giờ • CLO1–CLO5 • Cài đặt Elementor, Landing Page chuyển đổi cao & UX/UI",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z"
    },
    {
      "id": "dig_m03",
      "classId": "public_lms_digmkt_078220",
      "title": "Chương 3: Marketing bằng Công cụ Tìm kiếm (SEO)",
      "description": "Tuần 3 • 15 giờ • CLO1–CLO5 • Crawl/Index/Rank, Từ khóa, On-page/Off-page/Technical SEO",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z"
    },
    {
      "id": "dig_m04",
      "classId": "public_lms_digmkt_078220",
      "title": "Chương 4: Content Marketing & Ứng dụng AI",
      "description": "Tuần 4 • 15 giờ • CLO1–CLO5 • Inbound vs Outbound, AIDA/PAS, Viral Content & AI",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z"
    },
    {
      "id": "dig_m05",
      "classId": "public_lms_digmkt_078220",
      "title": "Chương 5: Marketing qua Mạng Xã hội (Social Media)",
      "description": "Tuần 5 • 15 giờ • CLO1–CLO5 • Chiến lược Facebook, TikTok, Instagram & Đo lường tương tác",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z"
    },
    {
      "id": "dig_m06",
      "classId": "public_lms_digmkt_078220",
      "title": "Chương 6: Quảng cáo Trực tuyến (Google Ads, Facebook Ads & Remarketing)",
      "description": "Tuần 6 • 15 giờ • CLO1–CLO5 • GDN, Search Ads, Quality Score, Remarketing & ROAS",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z"
    },
    {
      "id": "dig_m07",
      "classId": "public_lms_digmkt_078220",
      "title": "Chương 7: Email Marketing & Quản trị Quan hệ Khách hàng (e-CRM)",
      "description": "Tuần 7 • 20 giờ • CLO1–CLO5 • Mailchimp, Open Rate/CTR, e-CRM & Mô hình IDIC",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z"
    },
    {
      "id": "dig_m08",
      "classId": "public_lms_digmkt_078220",
      "title": "Chương 8: Lập Kế hoạch Digital Marketing (SOSTAC & SMART)",
      "description": "Tuần 8 • 20 giờ • CLO1–CLO5 • Buyer Persona, Ngân sách, KPI & Bài tập Thuyết trình (20%)",
      "sortOrder": 8,
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z"
    },
    {
      "id": "dig_m09",
      "classId": "public_lms_digmkt_078220",
      "title": "Chương 9: Dự án Tích hợp Đa kênh (30 Bước) & GA4",
      "description": "Tuần 9 • 20 giờ • CLO1–CLO5 • Checklist 30 bước, GA4, Tiểu luận Cuối kỳ (50%) & Đề Tổng hợp",
      "sortOrder": 9,
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i00_guide",
      "moduleId": "dig_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn lộ trình học 9 tuần & Quy chế đánh giá 30–20–50",
      "summary": "Phương pháp tự học 150 giờ theo chuẩn v2.2 và cấu trúc 9 chương Digital Marketing 078220.",
      "contentText": "> *\"Marketing không còn là về những sản phẩm bạn làm ra, mà là về những câu chuyện bạn kể và trải nghiệm số bạn tạo dựng.\"* — **Seth Godin**\n\n## 1. Tổng quan Học phần Digital Marketing (078220 — 3 Tín chỉ)\n- **Quy mô học phần**: 3 Tín chỉ — **150 giờ** (45 giờ lý thuyết + 105 giờ tự học trong 9 tuần, 9 chương từ nền tảng đến thực thi dự án đa kênh 30 bước).\n- **Giáo trình tham khảo chính theo Đề cương**: Hà Tuấn Anh & cs. (2022), *Digital Marketing — Từ chiến lược đến thực thi*; Philip Kotler & Gary Armstrong (2024), *Principles of Marketing*; Dave Chaffey & Fiona Ellis-Chadwick (2022), *Digital Marketing*; Rob Stokes (2013), *eMarketing*.\n- **Học liệu Mở quốc tế đối chiếu song song**: [eMarketing (Rob Stokes — OTL)](https://open.umn.edu/opentextbooks/textbooks/emarketing-the-essential-guide-to-marketing-in-a-digital-world), [OpenStax Principles of Marketing](https://openstax.org/details/books/principles-marketing), [Google Search Central SEO Guide](https://developers.google.com/search/docs/fundamentals/seo-starter-guide) và [HubSpot Academy](https://academy.hubspot.com/).\n\n## 2. Vòng lặp tự học 4 bước ở mỗi chương\n- **Bước 1**: Xem **Video YouTube thực hành** nhúng sẵn đầu mỗi chương và đọc Bài giảng Rich Markdown kèm công thức tính chỉ số KaTeX.\n- **Bước 2**: Lật trọn bộ **6 Flashcards** (54 thẻ toàn khóa) để nắm vững thuật ngữ chuẩn ngành (`SEO`, `SEM`, `CTR`, `CPC`, `ROAS`, `e-CRM`, `SOSTAC`, `GA4`).\n- **Bước 3**: Làm **Quiz phòng thi tính giờ** cuối chương (câu sai tự lưu vào *Sổ câu làm sai*).\n- **Bước 4**: Thực hiện **Bài tập Thuyết trình Kế hoạch (20%)** ở Chương 8 và **Tiểu luận Dự án Đa kênh 30 Bước (50%)** ở Chương 9.\n\n> [!NOTE] Quy chế đánh giá & Chứng nhận\n> **Trọng số điểm theo Đề cương (`QU_QC98_30-20-50_TL/BTL`)**: Làm việc nhóm / Quá trình **30%** • Thuyết trình nhóm **20%** • Tiểu luận Dự án & Kiểm tra cuối kỳ **50%**.\n> **Điều kiện cấp Chứng nhận (PDF + QR)**: Hoàn thành **≥ 80%** học liệu và điểm tổng kết **≥ 4.0/10**.",
      "config": {},
      "estimatedMinutes": 6,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://open.umn.edu/opentextbooks/textbooks/emarketing-the-essential-guide-to-marketing-in-a-digital-world",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i00_stokes",
      "moduleId": "dig_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình Mở Quốc tế: eMarketing — The Essential Guide (Rob Stokes, CC-BY)",
      "summary": "Chính là giáo trình tham khảo số [4] trong Đề cương 078220 — bản mở miễn phí hợp pháp trên Open Textbook Library.",
      "contentText": "Giáo trình [eMarketing: The Essential Guide to Marketing in a Digital World](https://open.umn.edu/opentextbooks/textbooks/emarketing-the-essential-guide-to-marketing-in-a-digital-world) (Rob Stokes — CC-BY) bao quát chiến lược số, thiết kế web, SEO, Content, Social Media, Search Ads, Email Marketing và Web Analytics.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://developers.google.com/search/docs/fundamentals/seo-starter-guide",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i00_google_seo",
      "moduleId": "dig_m00",
      "itemType": "DOCUMENT",
      "title": "Tài liệu Chính thức Google: SEO Starter Guide & Skillshop",
      "summary": "Hướng dẫn chuẩn từ đội ngũ Google Search Central về cách Google thu thập dữ liệu, lập chỉ mục và xếp hạng website.",
      "contentText": "Đọc trực tiếp [Google Search Central — SEO Starter Guide](https://developers.google.com/search/docs/fundamentals/seo-starter-guide) và luyện chứng chỉ miễn phí Google Ads / GA4 tại [Google Skillshop](https://skillshop.withgoogle.com/).",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=BZLUEKnMfIY",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i01_art",
      "moduleId": "dig_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Internet đã thay đổi cách người ta mua hàng",
      "summary": "Hiểu Marketing 4.0, hành trình 5A, ZMOT và phân biệt digital marketing với e-commerce, e-business.",
      "contentText": "> Câu hỏi của bài: **khách bước vào cửa hàng và đã biết rõ giá, thông số, lời chê của sản phẩm. Người bán còn vai trò gì?**\n\nHọc xong bài này, bạn mô tả được hành trình khách hàng trên môi trường số và tìm ra điểm nghẽn bằng số liệu *(CLO1, CLO3)*.\n\n## 1. Từ Marketing 1.0 đến 4.0\n\n- **1.0:** tập trung vào sản phẩm.\n- **2.0:** tập trung vào khách hàng.\n- **3.0:** tập trung vào giá trị và con người.\n- **4.0:** kết hợp trực tuyến với trực tiếp, máy móc với con người.\n\nMarketing 4.0 không thay thế các giai đoạn trước. Một ứng dụng đẹp nhưng sản phẩm tệ vẫn thất bại.\n\n## 2. Ba thay đổi lớn do internet\n\n- **Quyền lực chuyển sang người mua.** Họ so sánh trong vài phút.\n- **Mọi người đều có thể phát thông tin.** Một video chê có thể đi xa hơn quảng cáo của hãng.\n- **Hành vi để lại dữ liệu.** Doanh nghiệp đo được nhiều hơn, và phải có trách nhiệm hơn với dữ liệu đó.\n\nĐi kèm cơ hội là thách thức: cạnh tranh không biên giới, chi phí quảng cáo tăng, khách mất tập trung, phụ thuộc vào nền tảng và rủi ro bảo mật.\n\nNgười tiêu dùng trực tuyến thường nghiên cứu trước khi mua. Google gọi khoảnh khắc đó là **ZMOT**, \"thời điểm sự thật số 0\": khách tìm kiếm, đọc đánh giá, xem video **trước khi** nhìn thấy sản phẩm thật.\n\n## 3. Hành trình 5A\n\n| Giai đoạn | Khách nghĩ gì | Việc của marketer |\n| :--- | :--- | :--- |\n| Biết (*Aware*) | \"Có thương hiệu này à\" | Xuất hiện đúng chỗ |\n| Thích (*Appeal*) | \"Trông hay đấy\" | Tạo ấn tượng khác biệt |\n| Hỏi (*Ask*) | \"Có tốt thật không?\" | Đánh giá, trả lời nhanh |\n| Hành động (*Act*) | \"Mua thôi\" | Mua dễ dàng |\n| Ủng hộ (*Advocate*) | \"Bạn nên dùng thử\" | Chăm sóc, khuyến khích chia sẻ |\n\nKotler đề xuất hai chỉ số để đọc hành trình này:\n\n$$PAR = \\frac{\\text{Số người mua}}{\\text{Số người biết}} \\qquad BAR = \\frac{\\text{Số người giới thiệu}}{\\text{Số người biết}}$$\n\n> [!EXAMPLE] Ví dụ 1: So sánh hai thương hiệu cà phê\n> Khảo sát 1.000 người. **Hãng X:** 800 người biết, 80 người mua, 16 người giới thiệu. **Hãng Y:** 300 người biết, 90 người mua, 45 người giới thiệu.\n> **PAR:** X là 10%, Y là 30%.\n> **BAR:** X là 2%, Y là 15%.\n> **Đọc kết quả:** X nổi tiếng nhưng ít người mua. Tăng quảng cáo nhận biết cho X là lãng phí, cần tìm hiểu vì sao người ta biết mà không mua.\n> **Y thì ngược lại:** sản phẩm đã được yêu thích, chỉ cần nhiều người biết hơn.\n\n## 4. Các khái niệm hay bị trộn lẫn\n\n- **E-business:** dùng công nghệ số cho toàn bộ hoạt động, từ kho đến kế toán.\n- **E-commerce:** phần mua bán trực tuyến, là một phần của e-business.\n- **Digital marketing:** dùng công cụ số để tạo giá trị, tiếp cận và giữ khách. Có thể phục vụ cả cửa hàng không bán trực tuyến.\n- **Đa kênh:** có mặt ở nhiều kênh. **Hợp kênh:** các kênh dùng chung dữ liệu, khách đi qua lại không bị đứt đoạn.\n\n> [!EXAMPLE] Ví dụ 2: Phòng khám răng có cần digital marketing không?\n> Phòng khám không thể nhổ răng qua mạng, nên không có e-commerce theo nghĩa bán hàng.\n> **Digital marketing:** hồ sơ trên Google Maps, bài viết trả lời \"nhổ răng khôn có đau không\", nhắc lịch qua tin nhắn.\n> **E-business:** hồ sơ bệnh án điện tử, đặt lịch tự động, quản lý vật tư.\n> **Kết luận:** ba khái niệm liên quan nhưng không thay thế nhau.\n\nVậy vai trò của người bán ở câu hỏi đầu bài là gì? Không còn là người **cung cấp thông tin**, mà là người **giúp khách chọn đúng** và tạo trải nghiệm mà màn hình không có.\n\n## Tự kiểm tra trước khi sang bài sau\n\n500 người biết đến thương hiệu, 200 người hỏi, 20 người mua. PAR là bao nhiêu, điểm nghẽn ở đâu?\n\n*Đáp án: PAR = 20/500 = 4%. Từ hỏi đến mua chỉ đạt 10%, nên kiểm tra tốc độ trả lời, giá, cách đặt hàng.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i01_art2",
      "moduleId": "dig_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Mô hình kinh doanh số và bản đồ kênh truyền thông",
      "summary": "Nắm mô hình kinh doanh trực tuyến, kênh POEM và tiến trình hoạch định chiến lược.",
      "contentText": "> Câu hỏi của bài: **trang mạng xã hội 100 nghìn người theo dõi bị khóa sau một đêm. Doanh nghiệp còn lại gì?**\n\nHọc xong bài này, bạn phân loại được kênh truyền thông số, đánh giá được rủi ro phụ thuộc và nắm các bước lập chiến lược *(CLO1, CLO2, CLO5)*.\n\n## 1. Các mô hình kinh doanh trực tuyến\n\n| Mô hình | Nguồn thu | Ví dụ loại hình |\n| :--- | :--- | :--- |\n| Bán lẻ trực tuyến | Chênh lệch giá | Cửa hàng web |\n| Sàn trung gian | Phí, hoa hồng, quảng cáo | Sàn thương mại điện tử |\n| Đăng ký định kỳ | Phí hằng tháng | Phần mềm, xem phim |\n| Quảng cáo | Bán chỗ quảng cáo | Báo điện tử |\n| Miễn phí kèm nâng cấp | Một phần nhỏ trả tiền | Ứng dụng học tập |\n| Tiếp thị liên kết | Hoa hồng theo đơn | Trang đánh giá sản phẩm |\n\nMô hình kinh doanh quyết định chỉ số cần theo dõi. Cửa hàng quan tâm đến đơn hàng. Dịch vụ đăng ký quan tâm đến **tỷ lệ rời bỏ**.\n\n> [!EXAMPLE] Ví dụ 1: Hai mô hình, hai cách tính giá trị khách\n> **Ứng dụng học ngoại ngữ** thu 100 nghìn đồng mỗi tháng, mỗi tháng 5% khách rời bỏ.\n> **Thời gian gắn bó trung bình:** $1/0{,}05 = 20$ tháng. Doanh thu mỗi khách khoảng 2 triệu đồng.\n> **Giảm tỷ lệ rời bỏ còn 4%:** gắn bó 25 tháng, doanh thu 2,5 triệu, tăng 25%.\n> **Cửa hàng sách trực tuyến:** khách mua trung bình 3 đơn, mỗi đơn 150 nghìn, tổng 450 nghìn đồng.\n> **Hàm ý:** ứng dụng có thể chi nhiều hơn để có một khách mới, và nên đầu tư vào việc giữ người học quay lại.\n\n## 2. Mô hình POEM\n\n- **Kênh trả tiền** (*Paid*): quảng cáo, thuê người có ảnh hưởng.\n- **Kênh sở hữu** (*Owned*): website, blog, danh sách email.\n- **Kênh lan tỏa** (*Earned*): đánh giá, chia sẻ, báo chí tự đưa tin.\n\nBa loại hỗ trợ nhau: kênh trả tiền đưa người đến kênh sở hữu, trải nghiệm tốt ở đó tạo ra kênh lan tỏa, và lời khen thật làm quảng cáo hiệu quả hơn.\n\nTrang mạng xã hội là vùng xám. Bạn quản lý nội dung, nhưng nền tảng quyết định ai nhìn thấy và có thể khóa tài khoản. Doanh nghiệp ở đầu bài còn lại những gì họ **thực sự sở hữu**: website, danh sách khách hàng đã đồng ý, và uy tín.\n\n> [!EXAMPLE] Ví dụ 2: Kiểm tra mức độ phụ thuộc\n> Một thương hiệu mỹ phẩm có doanh thu tháng 400 triệu đồng: quảng cáo mạng xã hội 260, sàn 100, website và email 40.\n> **Tỷ trọng:** 65%, 25%, 10%.\n> **Kịch bản xấu:** tài khoản quảng cáo bị khóa một tháng, mất khoảng 65% doanh thu, trong khi tiền thuê và lương vẫn phải trả.\n> **Kế hoạch 6 tháng:** đưa website và email lên 25% bằng cách mời khách đã mua đăng ký nhận hướng dẫn chăm sóc da.\n> **Không cần** bỏ kênh đang hiệu quả. Mục tiêu là không để một kênh có thể \"giết chết\" doanh nghiệp.\n\n## 3. Truyền thông số và truyền thống phối hợp thế nào?\n\nBiển quảng cáo có mã QR, sự kiện được phát trực tiếp, tờ rơi dẫn đến bản đồ. Truyền thống mạnh về phủ rộng và uy tín. Số mạnh về nhắm đúng người và đo lường. Khi đo, hãy nhớ biển quảng cáo cũng làm nhiều người **tìm kiếm tên thương hiệu** hơn, dù báo cáo chỉ ghi công cho công cụ tìm kiếm.\n\n## 4. Tiến trình hoạch định chiến lược\n\n1. Phân tích hiện trạng: thị trường, đối thủ, khách hàng, nguồn lực.\n2. Đặt mục tiêu đo được.\n3. Chọn khách hàng mục tiêu và định vị.\n4. Chọn kênh, nội dung, ngân sách.\n5. Triển khai.\n6. Đo lường và điều chỉnh.\n\nMỗi chương tiếp theo đi sâu vào một công cụ. Chương 8 ghép tất cả thành kế hoạch, Chương 9 thực hiện dự án.\n\n> [!TIP] Góc nhìn Việt Nam: thị trường đã rất đông người dùng số\n> Theo DataReportal (Digital 2027, tháng 10/2026), Việt Nam có 89,1 triệu người dùng internet, bằng 87,1% dân số, và 99,7 triệu tài khoản mạng xã hội.\n> Số tài khoản lớn hơn số người dùng internet vì một người có nhiều tài khoản. Vì vậy đừng viết \"99,7 triệu người Việt dùng mạng xã hội\". Đây là lỗi trích dẫn rất hay gặp trong bài thuyết trình.\n> Nguồn: [DataReportal, Digital 2027 Vietnam](https://datareportal.com/reports/digital-2027-vietnam).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Đảo quan hệ e-business và e-commerce.** E-commerce nằm **trong** e-business.\n> **Xếp bài đánh giá được trả tiền vào kênh lan tỏa.** Có trả tiền là kênh **trả tiền**.\n> **Nhầm 5A với AIDA.** 5A kết thúc bằng **ủng hộ**, AIDA kết thúc bằng hành động.\n\n## Tự kiểm tra cuối chương\n\nKhách tự quay video khen quán, quán xin phép rồi trả tiền để quảng cáo video đó. Video thuộc loại kênh nào?\n\n*Đáp án: ban đầu là kênh lan tỏa. Khi quán trả tiền để phân phối, phần đó là kênh trả tiền.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [eMarketing, Rob Stokes](https://open.umn.edu/opentextbooks/textbooks/emarketing-the-essential-guide-to-marketing-in-a-digital-world), giáo trình mở về marketing số.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i01_fc",
      "moduleId": "dig_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Nền tảng Digital Marketing (6 thẻ)",
      "summary": "Ghi nhớ Mô hình 5A, POEM (Paid/Owned/Earned), E-commerce vs E-business và Omni-channel.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dig_fc01_1",
            "front": "5 giai đoạn trong Hành trình khách hàng 5A của Philip Kotler?",
            "back": "Aware (Nhận biết) → Appeal (Thu hút) → Ask (Tìm hiểu) → Act (Hành động mua) → Advocate (Ủng hộ/Giới thiệu)."
          },
          {
            "id": "dig_fc01_2",
            "front": "Mô hình POEM trong truyền thông Digital Marketing gồm 3 loại kênh nào?",
            "back": "Paid Media (Trả phí: Ads), Owned Media (Sở hữu: Website, Email, Blog), Earned Media (Lan truyền: Review, PR, chia sẻ tự nhiên)."
          },
          {
            "id": "dig_fc01_3",
            "front": "Khác biệt giữa E-commerce và E-business?",
            "back": "E-commerce tập trung vào giao dịch mua bán trực tuyến; E-business rộng hơn, bao gồm cả số hóa vận hành nội bộ (CRM, ERP, nhân sự, chuỗi cung ứng)."
          },
          {
            "id": "dig_fc01_4",
            "front": "Multi-channel Marketing khác Omni-channel Marketing ở điểm nào?",
            "back": "Multi-channel bán trên nhiều kênh độc lập rời rạc; Omni-channel tích hợp đồng bộ dữ liệu và trải nghiệm liền mạch xuyên suốt mọi điểm chạm."
          },
          {
            "id": "dig_fc01_5",
            "front": "ZMOT (Zero Moment of Truth — Khoảnh khắc sự thật số 0) của Google là gì?",
            "back": "Giai đoạn người tiêu dùng chủ động tìm kiếm thông tin, so sánh giá và đọc đánh giá trực tuyến TRƯỚC khi quyết định mua hàng."
          },
          {
            "id": "dig_fc01_6",
            "front": "Tại sao doanh nghiệp không nên chỉ phụ thuộc vào Paid Media?",
            "back": "Vì chi phí quảng cáo ngày càng tăng và khi ngừng chi tiền thì lưu lượng truy cập lập tức bằng 0; cần xây Owned Media (Website, SEO, Email) để bền vững."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i01_quiz",
      "moduleId": "dig_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Tổng quan Digital Marketing (8 câu • 14 phút)",
      "summary": "Kiểm tra mô hình 5A, POEM, E-business vs E-commerce và Omni-channel.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "dig_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Website chính thức, trang Blog và danh sách Email khách hàng của doanh nghiệp thuộc nhóm kênh nào trong mô hình **POEM**?",
            "options": [
              {
                "id": "d",
                "text": "Offline Media"
              },
              {
                "id": "c",
                "text": "Earned Media"
              },
              {
                "id": "a",
                "text": "Paid Media"
              },
              {
                "id": "b",
                "text": "Owned Media (Kênh sở hữu)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Website, Blog và danh sách Email là tài sản số do doanh nghiệp sở hữu và kiểm soát trực tiếp → Owned Media.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "dig_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Một khách hàng hài lòng tự quay video review 5 sao khen sản phẩm trên TikTok mà không nhận thù lao. Đây là loại truyền thông nào?",
            "options": [
              {
                "id": "b",
                "text": "Owned Media"
              },
              {
                "id": "a",
                "text": "Paid Media"
              },
              {
                "id": "c",
                "text": "Earned Media (Truyền thông lan truyền tự nhiên)"
              },
              {
                "id": "d",
                "text": "Display Network"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đánh giá và chia sẻ tự nhiên từ khách hàng là Earned Media — có độ tin cậy cao nhất.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "dig_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Trong mô hình **5A** của Philip Kotler (Marketing 4.0), chữ **A thứ 5** đại diện cho giai đoạn nào?",
            "options": [
              {
                "id": "a",
                "text": "Attention (Chú ý)"
              },
              {
                "id": "b",
                "text": "Advocate (Ủng hộ & giới thiệu thương hiệu)"
              },
              {
                "id": "d",
                "text": "Analytics (Phân tích)"
              },
              {
                "id": "c",
                "text": "Advertising (Quảng cáo)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "5A = Aware → Appeal → Ask → Act → Advocate.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "dig_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Điểm khác biệt cốt lõi của **Omni-channel Marketing** so với **Multi-channel Marketing** là gì?",
            "options": [
              {
                "id": "b",
                "text": "Đồng bộ dữ liệu khách hàng và trải nghiệm xuyên suốt liền mạch giữa các kênh online và offline"
              },
              {
                "id": "c",
                "text": "Không cần xây dựng website"
              },
              {
                "id": "d",
                "text": "Chi phí quảng cáo luôn bằng 0"
              },
              {
                "id": "a",
                "text": "Chỉ sử dụng duy nhất 1 kênh bán hàng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Omni-channel đặt khách hàng làm trung tâm và kết nối đồng bộ mọi điểm chạm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "dig_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Trong mối quan hệ giữa **E-business** và **E-commerce**, nhận định nào đúng?",
            "options": [
              {
                "id": "d",
                "text": "E-business chỉ dùng cho các cơ quan nhà nước"
              },
              {
                "id": "b",
                "text": "E-business là một tập con của E-commerce"
              },
              {
                "id": "c",
                "text": "Hai khái niệm hoàn toàn không liên quan nhau"
              },
              {
                "id": "a",
                "text": "E-commerce là một tập con nằm trong E-business"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "E-business bao trùm toàn bộ hoạt động số hóa doanh nghiệp, trong đó E-commerce là mảng giao dịch mua bán trực tuyến.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "dig_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Khái niệm **ZMOT (Zero Moment of Truth)** mô tả hành vi nào của người tiêu dùng số?",
            "options": [
              {
                "id": "c",
                "text": "Bỏ qua mọi thông tin trên mạng và mua ngay tại cửa hàng"
              },
              {
                "id": "d",
                "text": "Chỉ mua hàng vào khung giờ 0 giờ đêm"
              },
              {
                "id": "b",
                "text": "Chủ động tìm kiếm, so sánh và đọc đánh giá trực tuyến trước khi quyết định mua"
              },
              {
                "id": "a",
                "text": "Trả hàng sau khi nhận được sản phẩm lỗi"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "ZMOT là khoảnh khắc người dùng tự nghiên cứu thông tin trực tuyến ngay sau khi nhận kích thích mua hàng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "dig_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát cho thấy 600 người biết thương hiệu, 30 người mua, 24 người giới thiệu cho bạn bè. Nên ưu tiên việc gì?",
            "options": [
              {
                "id": "c",
                "text": "Thay toàn bộ sản phẩm vì khách không hài lòng"
              },
              {
                "id": "a",
                "text": "Tìm hiểu vì sao người biết mà không mua, vì người đã mua rất hài lòng"
              },
              {
                "id": "b",
                "text": "Tăng quảng cáo nhận biết gấp đôi"
              },
              {
                "id": "d",
                "text": "Ngừng chăm sóc khách cũ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "PAR chỉ 5% nhưng 24/30 người mua đã giới thiệu, chứng tỏ sản phẩm tốt. Điểm nghẽn nằm ở khâu từ biết đến mua.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "dig_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Một shop có 85% doanh thu từ một sàn. Cách giảm rủi ro hợp lý nhất là:",
            "options": [
              {
                "id": "a",
                "text": "Xây dần website và danh sách khách đã đồng ý nhận tin, vẫn duy trì sàn"
              },
              {
                "id": "d",
                "text": "Mua danh sách số điện thoại để gọi bán hàng"
              },
              {
                "id": "b",
                "text": "Đóng gian hàng trên sàn ngay lập tức"
              },
              {
                "id": "c",
                "text": "Mở thêm năm tài khoản trên cùng sàn đó"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mục tiêu là giảm phụ thuộc từ từ bằng kênh sở hữu. Thêm tài khoản trên cùng sàn không giảm rủi ro, còn mua dữ liệu cá nhân là trái luật.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=3YG3XLmBX4A",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i02_art",
      "moduleId": "dig_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Dựng website WordPress với Elementor",
      "summary": "Hiểu cấu phần website, cài WordPress và Elementor, xây khung năm trang đúng cấu trúc.",
      "contentText": "> Câu hỏi của bài: **không biết lập trình, bạn có thể tự làm website doanh nghiệp trong một cuối tuần không?**\n\nHọc xong bài này, bạn dựng được khung website năm trang bằng WordPress và Elementor, hiển thị tốt trên điện thoại *(CLO4)*.\n\n## 1. Bốn thứ cần có\n\n| Thành phần | Vai trò | Ví như |\n| :--- | :--- | :--- |\n| Tên miền | Địa chỉ | Số nhà |\n| Hosting | Nơi lưu dữ liệu | Mảnh đất |\n| WordPress | Hệ quản trị nội dung | Khung nhà |\n| Giao diện và plugin | Hình thức, chức năng | Nội thất |\n\n**WordPress.org** là phần mềm miễn phí, bạn tự thuê hosting. **WordPress.com** là dịch vụ thuê sẵn, bản miễn phí bị giới hạn plugin. Môn học dùng bản WordPress.org, hoặc cài thử trên máy tính cá nhân.\n\nKhi đăng ký, hãy đứng tên tài khoản tên miền **bằng email của doanh nghiệp**, không dùng email của người làm thuê. Rất nhiều công ty mất website vì nhân viên nghỉ việc.\n\n## 2. Cài đặt theo thứ tự\n\n1. Cài WordPress từ trang quản lý hosting, bật **HTTPS**.\n2. Vào **Cài đặt, Đường dẫn tĩnh**, chọn dạng tên bài viết.\n3. Chọn một giao diện nhẹ.\n4. Vào **Plugin, Cài mới**, tìm **Elementor**, cài và kích hoạt.\n5. Cài thêm: plugin SEO, plugin sao lưu, plugin bảo mật. Càng ít plugin càng tốt.\n6. Tạo năm trang: Trang chủ, Giới thiệu, Sản phẩm, Blog, Liên hệ.\n\n## 3. Làm quen với Elementor\n\nElementor cho phép kéo thả. Cấu trúc gồm **vùng chứa** (*container*) và **tiện ích** (*widget*) như tiêu đề, ảnh, nút, biểu mẫu. Bản miễn phí đủ cho phần lớn bài tập. Bản **Pro** có thêm trình tạo biểu mẫu, cửa sổ bật lên, thiết kế đầu trang, chân trang và mẫu bài viết.\n\nThói quen tốt:\n\n- Đặt **màu và phông chữ toàn trang** trước khi thiết kế, tránh chỉnh từng chỗ.\n- Mỗi trang chỉ có **một** tiêu đề H1, các mục dùng H2, H3 đúng thứ bậc.\n- Xem thử ở ba cỡ: máy tính, máy tính bảng, điện thoại.\n\n> [!EXAMPLE] Ví dụ 1: Khung trang chủ cho tiệm hoa\n> **Phần 1:** câu nói rõ bán gì, cho ai: \"Hoa tươi giao trong 2 giờ tại quận 7\". Một nút \"Chọn mẫu hoa\".\n> **Phần 2:** ba nhóm sản phẩm theo dịp: sinh nhật, khai trương, chia buồn.\n> **Phần 3:** ảnh hoa thật đã giao, kèm lời nhận xét có tên khách đồng ý cho đăng.\n> **Phần 4:** cách đặt hàng trong ba bước, phí giao hàng.\n> **Phần 5:** địa chỉ, bản đồ, giờ mở cửa, số điện thoại bấm gọi được.\n> **Phép thử 5 giây:** cho người lạ xem phần 1 trong 5 giây rồi hỏi \"Trang này bán gì?\". Nếu họ không trả lời được, viết lại.\n\n## 4. Ảnh và tốc độ\n\nTrang chậm làm khách bỏ đi. Ảnh thường là nguyên nhân số một.\n\n> [!EXAMPLE] Ví dụ 2: Giảm nhẹ một trang sản phẩm\n> Trang có 12 ảnh, mỗi ảnh 2,5 MB, rộng 4.000 điểm ảnh, trong khi khung hiển thị chỉ rộng 800.\n> **Tổng dung lượng ảnh:** $12 \\times 2{,}5 = 30$ MB. Với mạng 10 Mbps cần khoảng 24 giây.\n> **Bước 1:** thu ảnh còn rộng 1.600 điểm ảnh, đủ nét cho màn hình phân giải cao.\n> **Bước 2:** chuyển sang WebP, mỗi ảnh khoảng 150 KB.\n> **Tổng mới:** 1,8 MB, khoảng 1,5 giây.\n> **Bước 3:** bật tải chậm cho ảnh ở phía dưới trang.\n> **Cách kiểm tra:** dùng công cụ PageSpeed Insights của Google.\n\nBa chỉ số Google dùng để đánh giá trải nghiệm trang là **thời gian hiện nội dung lớn nhất** (tốt khi từ 2,5 giây trở xuống), **độ trễ phản hồi** (từ 200 mili giây trở xuống) và **độ xê dịch bố cục** (từ 0,1 trở xuống).\n\n## 5. An toàn và sao lưu\n\nCập nhật WordPress, giao diện, plugin đều đặn. Dùng mật khẩu mạnh và xác thực hai lớp. Không dùng giao diện, plugin \"bẻ khóa\": chúng vi phạm bản quyền và thường chứa mã độc. Sao lưu hằng tuần và **thử khôi phục** ít nhất một lần.\n\n## Tự kiểm tra trước khi sang bài sau\n\nWebsite của bạn có hai tiêu đề H1 và ảnh bìa 6 MB. Nêu cách sửa.\n\n*Đáp án: giữ một H1 mô tả nội dung chính, đổi cái còn lại thành H2. Thu nhỏ và chuyển ảnh sang WebP.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i02_art2",
      "moduleId": "dig_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Landing page khiến khách hành động",
      "summary": "Thiết kế trang đích một mục tiêu, giảm ma sát, đo tỷ lệ chuyển đổi và thu thập dữ liệu đúng luật.",
      "contentText": "> Câu hỏi của bài: **1.000 người vào trang, chỉ 8 người đăng ký. Sửa gì trước?**\n\nHọc xong bài này, bạn thiết kế được landing page theo khung bảy phần, tính được tác động của tỷ lệ chuyển đổi và làm biểu mẫu tôn trọng quyền riêng tư *(CLO3, CLO4, CLO5)*.\n\n## 1. Landing page khác trang chủ thế nào?\n\nTrang chủ là sảnh khách sạn, có nhiều lối đi. **Landing page** là căn phòng có một cửa ra: chỉ một đối tượng, một lời hứa, **một hành động**. Vì vậy thường bỏ thanh menu và đường dẫn thừa.\n\nQuy tắc số một là **khớp thông điệp**: quảng cáo nói \"học thử miễn phí\" thì dòng đầu tiên của trang cũng phải nói \"học thử miễn phí\".\n\n## 2. Bảy phần của một landing page\n\n1. Tiêu đề nêu lợi ích chính.\n2. Câu phụ nói rõ cho ai, nhận được gì.\n3. Hình hoặc video sản phẩm thật.\n4. Ba đến năm lợi ích.\n5. Bằng chứng: nhận xét, số liệu, chứng nhận.\n6. Trả lời các lo ngại: giá, đổi trả, bảo mật.\n7. Nút hành động, lặp lại ở vài vị trí.\n\nChữ trên nút nên nói kết quả: \"Nhận lịch học thử\" tốt hơn \"Gửi\".\n\n## 3. Tỷ lệ chuyển đổi\n\n$$CR = \\frac{\\text{Số hành động hoàn tất}}{\\text{Số lượt truy cập}} \\times 100\\%$$\n\n> [!EXAMPLE] Ví dụ 1: Sửa trang hay mua thêm lượt truy cập?\n> Trung tâm trả 5.000 đồng mỗi lượt truy cập, có 2.000 lượt, 24 người đăng ký.\n> **Tỷ lệ chuyển đổi:** 1,2%. **Chi phí mỗi đăng ký:** $10\\,000/24 \\approx 417$ nghìn đồng.\n> **Cách A, mua gấp đôi lượt truy cập:** tốn 20 triệu, được 48 đăng ký, mỗi đăng ký vẫn 417 nghìn.\n> **Cách B, sửa trang để đạt 2,4%:** vẫn 10 triệu, được 48 đăng ký, mỗi đăng ký 208 nghìn.\n> **Kết luận:** sửa trang trước. Mọi đồng quảng cáo sau này đều hưởng lợi.\n\n> [!EXAMPLE] Ví dụ 2: Tìm chỗ khách bỏ cuộc trong biểu mẫu\n> Biểu mẫu 9 ô: 200 người bắt đầu điền, 24 người hoàn tất, tức 12%.\n> **Xem theo từng ô:** 60 người dừng ở \"Số căn cước\", 45 người dừng ở \"Thu nhập\".\n> **Hỏi:** thông tin này có cần cho buổi học thử không? Không.\n> **Bản mới:** họ tên, số điện thoại, khung giờ mong muốn. Ba ô.\n> **Kết quả thử nghiệm:** 200 người bắt đầu, 88 người hoàn tất, tức 44%.\n> **Lưu ý:** biểu mẫu quá ngắn có thể thu về nhiều người không nghiêm túc. Hãy đo cả số người **thật sự đến học**.\n\n## 4. Thử nghiệm A/B\n\nTạo hai phiên bản khác nhau **một** yếu tố, chia khách ngẫu nhiên, chạy cùng lúc. Nên ưu tiên thử tiêu đề, lời hứa, nút hành động, độ dài biểu mẫu. Màu nút thường ít quan trọng hơn người ta tưởng.\n\nVới lượng truy cập nhỏ, chênh lệch vài đăng ký có thể chỉ là ngẫu nhiên. Nếu chưa đủ dữ liệu, quan sát năm người thật dùng trang sẽ học được nhiều hơn.\n\n## 5. Biểu mẫu và quyền riêng tư\n\n> [!TIP] Góc nhìn Việt Nam: ô đồng ý phải làm cho đúng\n> Luật Bảo vệ dữ liệu cá nhân số 91/2025/QH15 có hiệu lực từ ngày 01/01/2026 yêu cầu sự đồng ý tự nguyện, rõ ràng theo từng mục đích. Im lặng không phải là đồng ý.\n> Trong Elementor, ô \"Tôi đồng ý nhận tin khuyến mãi\" phải **để trống mặc định** và tách khỏi ô \"Tôi đồng ý để trung tâm gọi xếp lịch học thử\". Dưới biểu mẫu nên có đường dẫn đến chính sách bảo mật.\n> Nguồn: [Thư viện Pháp luật, Luật 91/2025/QH15](https://thuvienphapluat.vn/van-ban/Bo-may-hanh-chinh/Luat-Bao-ve-du-lieu-ca-nhan-2025-so-91-2025-QH15-625628.aspx).\n\nTránh **thiết kế đánh lừa**: đồng hồ đếm ngược chạy lại từ đầu khi tải lại trang, \"chỉ còn 2 suất\" không có thật, nút từ chối viết mờ. Chúng có thể tăng đăng ký hôm nay và mất niềm tin lâu dài.\n\n> [!WARNING] Lỗi hay gặp khi làm bài\n> **Đưa quảng cáo về trang chủ.** Khách phải tự tìm thứ được hứa và phần lớn bỏ đi.\n> **Nhiều nút với nhiều mục đích.** Một trang, một hành động chính.\n> **Bịa lời nhận xét khách hàng.** Đây là gian dối, và bị trừ điểm nặng trong dự án.\n\n## Tự kiểm tra cuối chương\n\nTrang có 5.000 lượt truy cập và 150 đăng ký, chi phí 9 triệu đồng. Tính tỷ lệ chuyển đổi và chi phí mỗi đăng ký.\n\n*Đáp án: 3%; 60 nghìn đồng mỗi đăng ký.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [WordPress.org, tài liệu hướng dẫn chính thức](https://wordpress.org/documentation/).\n- [eMarketing, Rob Stokes](https://open.umn.edu/opentextbooks/textbooks/emarketing-the-essential-guide-to-marketing-in-a-digital-world), phần website và tối ưu chuyển đổi.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i02_fc",
      "moduleId": "dig_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: WordPress, Elementor & Landing Page (6 thẻ)",
      "summary": "Ghi nhớ CMS, Above the Fold, CTA, Social Proof, Mobile-First và công thức Conversion Rate.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dig_fc02_1",
            "front": "Landing Page khác Trang chủ (Homepage) ở mục tiêu cốt lõi nào?",
            "back": "Homepage giới thiệu tổng thể nhiều nhánh; Landing Page tập trung tối đa vào MỘT mục tiêu chuyển đổi duy nhất (mua hàng, đăng ký form, tải tài liệu)."
          },
          {
            "id": "dig_fc02_2",
            "front": "Khu vực \"Above the Fold\" (Hero Section) cần chứa những yếu tố nào?",
            "back": "Tiêu đề nêu rõ giá trị cốt lõi (USP), mô tả ngắn, hình ảnh/video minh họa và nút kêu gọi hành động (CTA) rõ ràng ngay không cần cuộn trang."
          },
          {
            "id": "dig_fc02_3",
            "front": "Công thức tính Tỷ lệ chuyển đổi (Conversion Rate — CR)?",
            "back": "CR = (Số lượt chuyển đổi / Tổng số lượt truy cập) × 100%."
          },
          {
            "id": "dig_fc02_4",
            "front": "Bằng chứng xã hội (Social Proof) trên Landing Page gồm những gì?",
            "back": "Đánh giá sao, phản hồi thật của khách hàng, số lượng người đã mua, logo đối tác/báo chí và chứng nhận uy tín."
          },
          {
            "id": "dig_fc02_5",
            "front": "Tại sao thiết kế Mobile-First lại bắt buộc trong Digital Marketing?",
            "back": "Hơn 70% lưu lượng truy cập đến từ điện thoại di động và Google sử dụng lập chỉ mục ưu tiên di động (Mobile-First Indexing) để xếp hạng."
          },
          {
            "id": "dig_fc02_6",
            "front": "Elementor Pro bổ sung tính năng nổi bật nào so với bản miễn phí?",
            "back": "Theme Builder (thiết kế Header/Footer toàn trang), Form Builder tích hợp Email Marketing, Popup Builder và bộ widget WooCommerce."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i02_quiz",
      "moduleId": "dig_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Website WordPress & Landing Page (7 câu • 12 phút)",
      "summary": "Kiểm tra cấu trúc Landing Page, tối ưu UX/tốc độ tải trang và tính tỷ lệ chuyển đổi (CR).",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "dig_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Một trang đích nhận $4{,}000$ lượt truy cập và thu được 120 đơn hàng. Tỷ lệ chuyển đổi (**Conversion Rate — CR**) là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "1.2%"
              },
              {
                "id": "c",
                "text": "4.0%"
              },
              {
                "id": "b",
                "text": "3.0%"
              },
              {
                "id": "d",
                "text": "33.3%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$\\text{CR} = (120 / 4000) \\times 100\\% = 3.0\\%$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "dig_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Yếu tố nào sau đây giúp **giảm ma sát và tăng tỷ lệ điền form** trên Landing Page hiệu quả nhất?",
            "options": [
              {
                "id": "c",
                "text": "Ẩn nút CTA ở tận chân trang"
              },
              {
                "id": "b",
                "text": "Chỉ hỏi 2–3 thông tin thật sự cần thiết (Tên, Email/SĐT) kèm nút CTA rõ lợi ích"
              },
              {
                "id": "a",
                "text": "Yêu cầu khách điền 15 thông tin cá nhân bắt buộc"
              },
              {
                "id": "d",
                "text": "Chèn 5 popup quảng cáo liên tiếp khi khách vừa mở trang"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Form càng ngắn gọn, rõ lợi ích thì tỷ lệ hoàn tất càng cao.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "dig_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Định dạng hình ảnh nào được khuyến nghị sử dụng trên website WordPress để vừa giữ độ sắc nét vừa giảm mạnh dung lượng giúp tải trang nhanh?",
            "options": [
              {
                "id": "b",
                "text": "WebP (hoặc AVIF)"
              },
              {
                "id": "a",
                "text": "BMP không nén"
              },
              {
                "id": "c",
                "text": "TIFF dung lượng 20MB"
              },
              {
                "id": "d",
                "text": "RAW máy ảnh"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "WebP giảm 25–35% dung lượng so với JPEG/PNG truyền thống mà vẫn giữ chất lượng hiển thị tốt.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "dig_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Nguyên tắc cốt lõi của một **Landing Page** phục vụ chiến dịch quảng cáo là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chứa thật nhiều đường link điều hướng ra ngoài website"
              },
              {
                "id": "c",
                "text": "Không cần hiển thị tốt trên điện thoại"
              },
              {
                "id": "d",
                "text": "Chỉ dùng văn bản thuần không có hình ảnh"
              },
              {
                "id": "b",
                "text": "Tập trung tối đa vào một thông điệp khớp với mẫu quảng cáo và một hành động chuyển đổi (CTA) duy nhất"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Landing Page tốt cần Message Match (khớp thông điệp quảng cáo) và 1 mục tiêu CTA tập trung.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "dig_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Mục đích chính của việc đưa **Social Proof** (nhận xét khách hàng, số lượt mua, chứng nhận) lên trang bán hàng là gì?",
            "options": [
              {
                "id": "c",
                "text": "Thay thế hoàn toàn thông tin giá bán"
              },
              {
                "id": "b",
                "text": "Xây dựng niềm tin và giảm cảm nhận rủi ro cho người mua mới"
              },
              {
                "id": "d",
                "text": "Chặn bot tìm kiếm của Google"
              },
              {
                "id": "a",
                "text": "Tăng dung lượng trang web"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Social Proof tạo bằng chứng tin cậy giúp khách hàng an tâm ra quyết định chuyển đổi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "dig_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Trong WordPress, **Elementor** đóng vai trò là gì?",
            "options": [
              {
                "id": "c",
                "text": "Dịch vụ đăng ký tên miền quốc tế"
              },
              {
                "id": "a",
                "text": "Hệ quản trị cơ sở dữ liệu MySQL"
              },
              {
                "id": "d",
                "text": "Công cụ gửi email tự động hàng loạt"
              },
              {
                "id": "b",
                "text": "Plugin thiết kế giao diện kéo–thả trực quan (Page Builder)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Elementor là plugin Page Builder phổ biến nhất giúp xây dựng bố cục trang WordPress bằng thao tác kéo–thả.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "dig_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Trang có 3.000 lượt truy cập với giá 4.000 đồng mỗi lượt, tỷ lệ chuyển đổi 1%. Nếu tăng tỷ lệ lên 1,5% thì chi phí mỗi khách đăng ký thay đổi thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Từ 400 nghìn xuống khoảng 267 nghìn đồng"
              },
              {
                "id": "b",
                "text": "Từ 400 nghìn xuống 200 nghìn đồng"
              },
              {
                "id": "c",
                "text": "Không đổi vì giá mỗi lượt không đổi"
              },
              {
                "id": "d",
                "text": "Từ 267 nghìn lên 400 nghìn đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tổng chi phí 12 triệu. Ban đầu có 30 đăng ký, mỗi đăng ký 400 nghìn. Sau đó có 45 đăng ký, mỗi đăng ký khoảng 267 nghìn đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=jF71pyWlxx4",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i03_art",
      "moduleId": "dig_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Google tìm và xếp hạng trang web như thế nào?",
      "summary": "Hiểu cơ chế tìm kiếm, ý định người dùng và cách chọn từ khóa có giá trị.",
      "contentText": "> Câu hỏi của bài: **từ khóa \"giày\" có rất nhiều người tìm. Vì sao cửa hàng nhỏ không nên theo đuổi nó?**\n\nHọc xong bài này, bạn giải thích được ba bước của công cụ tìm kiếm và chấm điểm được một danh sách từ khóa *(CLO1, CLO4)*.\n\n## 1. Ba bước của công cụ tìm kiếm\n\n1. **Thu thập** (*crawling*): robot đi theo các đường dẫn để tìm trang.\n2. **Lập chỉ mục** (*indexing*): đọc, hiểu và lưu nội dung.\n3. **Xếp hạng** (*ranking*): chọn trang phù hợp nhất cho mỗi lần tìm.\n\nKhi trang không có trên Google, hãy kiểm tra theo thứ tự đó. Trang bị chặn thu thập thì viết hay đến đâu cũng vô ích. Công cụ kiểm tra là **Google Search Console**, miễn phí.\n\n**SEO** là việc cải thiện website để công cụ tìm kiếm hiểu và người dùng hài lòng, nhờ đó có lượt truy cập **tự nhiên**. **Quảng cáo tìm kiếm** trả tiền cho mỗi lượt nhấp, hiện ngay và dừng ngay khi hết tiền. SEO mất nhiều tháng nhưng kết quả bền hơn.\n\n## 2. Ý định tìm kiếm\n\n| Ý định | Ví dụ | Nội dung phù hợp |\n| :--- | :--- | :--- |\n| Tìm thông tin | \"cách chọn giày chạy bộ\" | Bài hướng dẫn |\n| Tìm trang cụ thể | \"đăng nhập shopee\" | Trang chính thức |\n| So sánh | \"giày chạy bộ nào tốt\" | Bài đánh giá, bảng so sánh |\n| Mua | \"mua giày chạy bộ nữ size 37\" | Trang sản phẩm |\n\nCách nhanh nhất để biết ý định là **tìm thử** và xem mười kết quả đầu. Nếu toàn bài hướng dẫn, trang bán hàng của bạn khó chen vào.\n\n## 3. Chọn từ khóa\n\nBa yếu tố cần cân nhắc: **lượng tìm kiếm**, **độ cạnh tranh**, **mức liên quan đến việc bán hàng**.\n\n**Từ khóa dài** (từ ba, bốn từ trở lên) có ít người tìm hơn, nhưng ý định rõ và ít cạnh tranh hơn. \"Giày\" có thể là người tìm ảnh, tìm phim, tìm cách vẽ. \"Giày chạy bộ cho người bàn chân bẹt\" gần như chắc chắn là người muốn mua.\n\n> [!EXAMPLE] Ví dụ 1: Chọn từ khóa bằng doanh thu kỳ vọng\n> Cửa hàng ước lượng cho ba từ khóa, lãi gộp mỗi đơn là 200 nghìn đồng.\n> **\"giày thể thao\":** 40.000 lượt tìm mỗi tháng, khó vào trang đầu, giả sử được 0,1% lượt nhấp, tỷ lệ mua 0,5%. Kết quả: 40 lượt, 0,2 đơn.\n> **\"giày chạy bộ cho người mới\":** 2.000 lượt tìm, được 8% lượt nhấp, tỷ lệ mua 2%. Kết quả: 160 lượt, 3,2 đơn.\n> **\"giày chạy bộ bàn chân bẹt\":** 600 lượt tìm, được 15% lượt nhấp, tỷ lệ mua 4%. Kết quả: 90 lượt, 3,6 đơn, khoảng 720 nghìn đồng.\n> **Quyết định:** bắt đầu với từ khóa thứ ba, rồi thứ hai. Từ khóa nhiều người tìm nhất lại đem về ít tiền nhất.\n> **Lưu ý:** tỷ lệ nhấp và mua là giả định. Sau hai tháng hãy thay bằng số liệu thật.\n\n**Công cụ:** Google Keyword Planner cho lượng tìm kiếm, Google Trends cho mùa vụ, mục \"Mọi người cũng hỏi\" và phần gợi ý khi gõ cho ý tưởng, Search Console cho từ khóa bạn đã xuất hiện.\n\n> [!EXAMPLE] Ví dụ 2: Gom từ khóa thành cụm chủ đề\n> Nhóm từ: \"giày chạy bộ bàn chân bẹt\", \"chọn giày cho bàn chân bẹt\", \"bàn chân bẹt có nên chạy bộ\", \"cách kiểm tra bàn chân bẹt\".\n> **Bài chính:** hướng dẫn chọn giày cho người bàn chân bẹt.\n> **Bài phụ 1:** cách tự kiểm tra bàn chân bẹt tại nhà.\n> **Bài phụ 2:** người bàn chân bẹt chạy bộ cần lưu ý gì.\n> **Liên kết:** hai bài phụ dẫn về bài chính, bài chính dẫn đến trang sản phẩm.\n> **Tránh:** viết bốn bài gần giống nhau cho bốn từ khóa. Các bài sẽ tự cạnh tranh với nhau.\n\n> [!TIP] Góc nhìn Việt Nam: từ khóa tiếng Anh cho khách quốc tế\n> Theo Cục Thống kê, năm 2025 Việt Nam đón 21,2 triệu lượt khách quốc tế, tăng 20,4%.\n> Một homestay ở Hội An cạnh tranh từ khóa tiếng Việt rất vất vả, nhưng cụm như \"family homestay near Hoi An old town\" có thể đúng người hơn hẳn. Nếu khách của bạn nói ngôn ngữ khác, nghiên cứu từ khóa cũng phải bằng ngôn ngữ đó, không dịch máy từng từ.\n> Nguồn: [Cục Thống kê, báo cáo năm 2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).\n\n## Tự kiểm tra trước khi sang bài sau\n\nNgười tìm \"bảng giá sơn lại xe máy TP.HCM\" có ý định gì? Trang nào phù hợp?\n\n*Đáp án: ý định mua hoặc so sánh sát lúc mua. Nên đưa đến trang dịch vụ có bảng giá, địa chỉ và nút đặt lịch.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i03_art2",
      "moduleId": "dig_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Tối ưu trang, lập kế hoạch và đo lường SEO",
      "summary": "Tối ưu trên trang, ngoài trang, kỹ thuật; lập kế hoạch 90 ngày và đọc Search Console.",
      "contentText": "> Câu hỏi của bài: **trang của bạn đứng thứ 4 mà ít người nhấp hơn trang đứng thứ 7. Điều gì đang xảy ra?**\n\nHọc xong bài này, bạn tối ưu được một bài viết, lập kế hoạch SEO ngắn hạn và ra quyết định từ số liệu Search Console *(CLO2, CLO4, CLO5)*.\n\n## 1. Tối ưu trên trang\n\n- **Thẻ tiêu đề:** chứa chủ đề chính, hấp dẫn, khoảng 50 đến 60 ký tự để ít bị cắt.\n- **Mô tả:** một, hai câu nói lý do nên nhấp. Không trực tiếp quyết định thứ hạng nhưng ảnh hưởng đến lượt nhấp.\n- **Đường dẫn:** ngắn, có nghĩa, không dấu.\n- **H1, H2, H3:** cấu trúc rõ.\n- **Nội dung:** trả lời đúng câu hỏi ngay ở phần đầu.\n- **Ảnh:** đặt tên tệp và văn bản thay thế mô tả ảnh.\n- **Liên kết nội bộ:** dẫn đến bài liên quan.\n\nKhông có \"mật độ từ khóa chuẩn\". Hãy viết tự nhiên. Điểm xanh của plugin Yoast chỉ là danh sách nhắc việc, không phải thứ hạng của Google.\n\n## 2. Tối ưu kỹ thuật và ngoài trang\n\n**Kỹ thuật:** HTTPS, tốc độ, thân thiện với điện thoại, sơ đồ trang web, không có đường dẫn hỏng.\n\n**Ngoài trang:** liên kết từ website uy tín, được nhắc tên, đánh giá trên Google Maps. Cách bền vững là tạo ra thứ đáng được dẫn nguồn: số liệu tự khảo sát, công cụ tính, hướng dẫn kỹ.\n\n**E-E-A-T** là bộ tiêu chí người đánh giá chất lượng của Google dùng: trải nghiệm, chuyên môn, uy tín, đáng tin. Với chủ đề sức khỏe, tài chính, tiêu chí này đặc biệt khắt khe.\n\n> [!EXAMPLE] Ví dụ 1: Viết lại tiêu đề và mô tả\n> **Trước:** \"Bài viết về giày | Shop ABC\". Mô tả để trống.\n> **Vấn đề:** không nói được bài trả lời câu hỏi nào.\n> **Sau:** \"Chọn giày chạy bộ cho bàn chân bẹt: 5 điểm cần xem\".\n> **Mô tả mới:** \"Cách kiểm tra bàn chân tại nhà, 5 tiêu chí chọn giày và lỗi thường gặp, từ người bán đã thử trên 200 khách.\"\n> **Điều kiện:** chỉ ghi \"đã thử trên 200 khách\" nếu có thật.\n\n## 3. Đọc Search Console\n\n> [!EXAMPLE] Ví dụ 2: Ba trang, ba cách xử lý\n> **Trang 1:** 10.000 hiển thị, 100 nhấp, vị trí 4. CTR 1%.\n> **Trang 2:** 800 hiển thị, 64 nhấp, vị trí 7. CTR 8%.\n> **Trang 3:** 5.000 hiển thị, 50 nhấp, vị trí 18. CTR 1%.\n> **Trang 1:** vị trí tốt mà ít người nhấp. Viết lại tiêu đề, mô tả, kiểm tra ý định. Nếu CTR lên 5%, có thêm 400 lượt nhấp mỗi tháng.\n> **Trang 2:** tiêu đề rất tốt. Bổ sung nội dung, thêm liên kết nội bộ để lên hạng.\n> **Trang 3:** nằm ở trang hai của kết quả. Cải thiện nội dung sâu hơn trước khi lo tiêu đề.\n> **Ưu tiên:** trang 1, vì ít công sức và lợi ích lớn nhất.\n\nĐó là câu trả lời cho câu hỏi đầu bài: thứ hạng cho bạn **cơ hội**, tiêu đề và sự phù hợp biến cơ hội thành lượt nhấp. Ngoài ra, một số kết quả có sẵn câu trả lời ở đầu trang khiến người dùng không cần nhấp.\n\n## 4. Kế hoạch SEO 90 ngày\n\n| Giai đoạn | Việc chính | Chỉ số theo dõi |\n| :--- | :--- | :--- |\n| Ngày 1–15 | Kiểm tra kỹ thuật, cài Search Console, chọn 3 cụm chủ đề | Số trang được lập chỉ mục |\n| Ngày 16–60 | Viết 8 bài, liên kết nội bộ | Lượt hiển thị |\n| Ngày 61–90 | Sửa tiêu đề, cập nhật bài, xin liên kết | Lượt nhấp, số đơn |\n\nTrong ba tháng đầu, lượt hiển thị tăng trước, lượt nhấp tăng sau, đơn hàng tăng sau cùng. Đừng bỏ cuộc ở tháng thứ hai vì \"chưa có đơn\".\n\n## 5. SEO có đạo đức\n\nGoogle có chính sách chống thư rác. Các cách bị phạt gồm nhồi từ khóa, mua liên kết hàng loạt, giấu chữ cùng màu nền, sao chép nội dung, và tạo hàng nghìn trang chất lượng thấp bằng máy. Dùng trí tuệ nhân tạo **không** bị cấm, tạo nội dung vô giá trị hàng loạt để thao túng thứ hạng thì có.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nói \"SEO miễn phí\".** Không trả tiền theo lượt nhấp, nhưng tốn công và thời gian.\n> **Đảo ba bước.** Thu thập, lập chỉ mục, xếp hạng.\n> **Xếp tốc độ tải trang vào tối ưu ngoài trang.** Đó là tối ưu kỹ thuật.\n\n## Tự kiểm tra cuối chương\n\nMột trang có 6.000 lượt hiển thị, 60 lượt nhấp, vị trí trung bình 3. Tính CTR và nêu việc cần làm đầu tiên.\n\n*Đáp án: CTR là 1%, thấp so với vị trí 3. Kiểm tra tiêu đề, mô tả và xem trang có khớp ý định tìm kiếm không.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Google Search Central, hướng dẫn SEO cho người mới](https://developers.google.com/search/docs/fundamentals/seo-starter-guide).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i03_fc",
      "moduleId": "dig_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: SEO & Công cụ Tìm kiếm (6 thẻ)",
      "summary": "Khắc sâu Crawl–Index–Rank, E-E-A-T, Long-tail Keywords, On-page/Off-page/Technical SEO và Backlink.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dig_fc03_1",
            "front": "3 bước vận hành cốt lõi của công cụ tìm kiếm Google?",
            "back": "1. Crawling (Thu thập dữ liệu) → 2. Indexing (Lập chỉ mục) → 3. Ranking (Xếp hạng kết quả)."
          },
          {
            "id": "dig_fc03_2",
            "front": "Tiêu chuẩn đánh giá chất lượng nội dung E-E-A-T của Google gồm 4 yếu tố nào?",
            "back": "Experience (Trải nghiệm thực tế), Expertise (Chuyên môn), Authoritativeness (Thẩm quyền), Trustworthiness (Độ tin cậy)."
          },
          {
            "id": "dig_fc03_3",
            "front": "Ưu điểm của Từ khóa đuôi dài (Long-tail Keywords) cho website mới?",
            "back": "Ít cạnh tranh hơn từ khóa ngắn, phản ánh ý định tìm kiếm cụ thể nên dễ lên top và có tỷ lệ chuyển đổi cao."
          },
          {
            "id": "dig_fc03_4",
            "front": "Phân biệt On-page SEO và Off-page SEO?",
            "back": "On-page tối ưu các yếu tố BÊN TRONG website (Title, Heading, nội dung, Internal link); Off-page xây dựng uy tín từ BÊN NGOÀI (Backlinks chất lượng, PR)."
          },
          {
            "id": "dig_fc03_5",
            "front": "Thẻ Alt (Alternative Text) của hình ảnh có tác dụng gì trong SEO?",
            "back": "Giúp Google hiểu nội dung bức ảnh để xếp hạng trên Google Images và hỗ trợ trình đọc màn hình cho người khiếm thị."
          },
          {
            "id": "dig_fc03_6",
            "front": "File sitemap.xml giúp ích gì cho Technical SEO?",
            "back": "Cung cấp bản đồ danh sách các URL quan trọng trên website giúp Googlebot thu thập dữ liệu và lập chỉ mục đầy đủ, nhanh hơn."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i03_quiz",
      "moduleId": "dig_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Tối ưu Công cụ Tìm kiếm — SEO (8 câu • 14 phút)",
      "summary": "Kiểm tra cơ chế Google Search, ý định tìm kiếm, On-page/Off-page/Technical SEO và công cụ đo lường.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "dig_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Từ khóa tìm kiếm *\"mua giày chạy bộ nam Nike chính hãng giá tốt\"* thể hiện loại **Ý định tìm kiếm (Search Intent)** nào?",
            "options": [
              {
                "id": "d",
                "text": "Local Weather"
              },
              {
                "id": "a",
                "text": "Informational (Tìm hiểu kiến thức)"
              },
              {
                "id": "b",
                "text": "Transactional (Có ý định mua hàng ngay)"
              },
              {
                "id": "c",
                "text": "Navigational (Tìm trang đăng nhập)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Từ khóa chứa động từ \"mua\", tên sản phẩm cụ thể và \"giá tốt\" thể hiện ý định giao dịch mua ngay (Transactional).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "dig_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Hạng mục nào sau đây thuộc **Off-page SEO**?",
            "options": [
              {
                "id": "d",
                "text": "Đặt thẻ H1 duy nhất trên mỗi bài viết"
              },
              {
                "id": "a",
                "text": "Tối ưu thẻ Title và Meta Description"
              },
              {
                "id": "b",
                "text": "Xây dựng Backlink tự nhiên từ các trang báo uy tín trỏ về website"
              },
              {
                "id": "c",
                "text": "Tăng tốc độ tải trang (Core Web Vitals)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Backlink từ tên miền uy tín bên ngoài trỏ về là yếu tố cốt lõi của Off-page SEO.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "dig_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Thứ tự đúng của 3 bước hoạt động trên Google Search là gì?",
            "options": [
              {
                "id": "a",
                "text": "Ranking → Indexing → Crawling"
              },
              {
                "id": "b",
                "text": "Crawling → Indexing → Ranking"
              },
              {
                "id": "c",
                "text": "Indexing → Ranking → Crawling"
              },
              {
                "id": "d",
                "text": "Bidding → Crawling → Clicking"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Googlebot thu thập (Crawl) → lưu chỉ mục (Index) → xếp hạng khi có truy vấn (Rank).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "dig_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Công cụ miễn phí chính thức của Google giúp theo dõi trực tiếp thứ hạng từ khóa, lượt hiển thị tìm kiếm tự nhiên và phát hiện lỗi lập chỉ mục là gì?",
            "options": [
              {
                "id": "d",
                "text": "Elementor"
              },
              {
                "id": "b",
                "text": "Mailchimp"
              },
              {
                "id": "c",
                "text": "Canva"
              },
              {
                "id": "a",
                "text": "Google Search Console"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Google Search Console là công cụ bắt buộc để quản trị sức khỏe SEO và hiệu suất tìm kiếm tự nhiên.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "dig_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Hành vi nào bị xem là **SEO Mũ đen (Black-hat SEO)** dễ khiến website bị Google phạt?",
            "options": [
              {
                "id": "b",
                "text": "Nhồi nhét từ khóa vô nghĩa (Keyword Stuffing) và mua hàng loạt backlink spam"
              },
              {
                "id": "c",
                "text": "Tối ưu giao diện thân thiện với điện thoại di động"
              },
              {
                "id": "a",
                "text": "Viết bài hướng dẫn chuyên sâu trả lời đúng câu hỏi người dùng"
              },
              {
                "id": "d",
                "text": "Gửi sơ đồ trang web sitemap.xml lên Google Search Console"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nhồi nhét từ khóa và mua backlink rác vi phạm chính sách chống spam của Google.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "dig_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Điểm khác biệt cơ bản giữa **SEO** và **Google Search Ads (SEM trả phí)** là gì?",
            "options": [
              {
                "id": "a",
                "text": "SEO tạo lưu lượng truy cập tự nhiên (Organic) không trả phí cho mỗi lượt nhấp, cần thời gian tích lũy; Google Ads hiển thị ngay nhưng phải trả phí theo mỗi lượt nhấp (CPC)"
              },
              {
                "id": "c",
                "text": "Google Ads không cần nghiên cứu từ khóa"
              },
              {
                "id": "b",
                "text": "SEO luôn hiển thị trên cùng trong vòng 5 phút sau khi đăng bài"
              },
              {
                "id": "d",
                "text": "SEO chỉ hoạt động trên Facebook"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "SEO xây lưu lượng hữu cơ dài hạn (Owned); Google Ads mua vị trí hiển thị tức thì (Paid).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "dig_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Một trang có 8.000 lượt hiển thị, vị trí trung bình 3, chỉ 40 lượt nhấp. Việc nên làm trước là:",
            "options": [
              {
                "id": "b",
                "text": "Mua 1.000 liên kết từ các diễn đàn"
              },
              {
                "id": "c",
                "text": "Xóa trang vì không hiệu quả"
              },
              {
                "id": "a",
                "text": "Viết lại tiêu đề, mô tả và kiểm tra trang có khớp ý định tìm kiếm"
              },
              {
                "id": "d",
                "text": "Tăng số lần lặp từ khóa trong bài"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vị trí 3 đã tốt nhưng CTR chỉ 0,5%, vấn đề nằm ở phần hiển thị hoặc ý định. Mua liên kết và nhồi từ khóa vi phạm chính sách của Google.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "dig_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Cửa hàng nhỏ mới mở, ngân sách nội dung 6 bài. Từ khóa nào nên chọn trước?",
            "options": [
              {
                "id": "b",
                "text": "Từ khóa \"ghế\" vì nhiều người tìm nhất"
              },
              {
                "id": "d",
                "text": "Từ khóa không ai tìm để chắc chắn đứng đầu"
              },
              {
                "id": "c",
                "text": "Tên thương hiệu của đối thủ lớn nhất"
              },
              {
                "id": "a",
                "text": "Từ khóa dài, đúng sản phẩm, ít cạnh tranh, như \"ghế công thái học cho người đau lưng dưới 3 triệu\""
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Từ khóa dài có ý định rõ và ít cạnh tranh, phù hợp nguồn lực nhỏ. Từ khóa quá chung hoặc không ai tìm đều không đem lại khách.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=GEffNuHl7NI",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i04_art",
      "moduleId": "dig_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Nội dung nào cho khách ở giai đoạn nào?",
      "summary": "Phân biệt inbound với outbound, chọn định dạng theo phễu và lập quy trình nội dung.",
      "contentText": "> Câu hỏi của bài: **bài đăng nhiều lượt thích nhất tháng lại không đem về đơn hàng nào. Có phải là bài thất bại?**\n\nHọc xong bài này, bạn lập được kế hoạch nội dung theo ba tầng phễu và chọn được chỉ số đánh giá cho từng tầng *(CLO1, CLO2, CLO3)*.\n\n## 1. Content marketing là gì?\n\n**Content marketing** là tạo và phân phối nội dung có ích, liên quan và đều đặn để thu hút, giữ một nhóm khách hàng xác định, từ đó tạo ra hành động có lợi cho doanh nghiệp. Khác với quảng cáo trực tiếp, nội dung cho đi trước, nhận lại sau.\n\n- **Outbound:** chủ động đẩy thông điệp đến người chưa hỏi, như quảng cáo truyền hình, gọi điện.\n- **Inbound:** để khách tự tìm đến nhờ nội dung giải quyết vấn đề của họ.\n\nHai cách bổ sung cho nhau. Bài viết tốt vẫn cần được quảng bá trong giai đoạn đầu.\n\n## 2. Phễu nội dung ba tầng\n\n| Tầng | Khách đang nghĩ | Định dạng | Chỉ số phù hợp |\n| :--- | :--- | :--- | :--- |\n| Đầu phễu (TOFU) | \"Mình gặp vấn đề gì?\" | Video ngắn, bài mẹo, đồ họa | Người tiếp cận, thời gian xem |\n| Giữa phễu (MOFU) | \"Có những cách nào?\" | So sánh, hướng dẫn sâu, hội thảo | Lượt lưu, đăng ký nhận tin |\n| Cuối phễu (BOFU) | \"Có nên mua chỗ này?\" | Đánh giá, dùng thử, bảng giá | Đơn hàng, chi phí mỗi đơn |\n\nTrở lại câu hỏi đầu bài: nếu bài đó là nội dung đầu phễu, nhiều người mới biết đến bạn đã là thành công. Chỉ thất bại khi **cả tháng** chỉ có đầu phễu và không có gì dẫn họ đi tiếp.\n\n> [!EXAMPLE] Ví dụ 1: Bộ nội dung một tuần cho phòng tập yoga\n> **Thứ Hai, đầu phễu:** video 30 giây \"3 động tác cho người ngồi văn phòng đau vai\".\n> **Thứ Tư, giữa phễu:** bài \"Yoga, pilates hay gym: chọn gì khi đau lưng?\", cuối bài mời tải lịch tập 7 ngày.\n> **Thứ Sáu, cuối phễu:** câu chuyện của một học viên sau 8 tuần, có sự đồng ý, mời đăng ký buổi thử.\n> **Sợi dây nối:** cả ba cùng nói về đau lưng, đau vai của dân văn phòng.\n> **Lưu ý trách nhiệm:** không hứa chữa bệnh. Người đau nặng nên được khuyên đi khám.\n\n## 3. Các định dạng\n\nBài viết, video dài, video ngắn, đồ họa thông tin, sách điện tử, podcast, email, bảng tính mẫu, câu hỏi trắc nghiệm. Hãy chọn định dạng theo **thói quen của khách** và **năng lực của đội**. Đăng đều một định dạng làm tốt hơn mở năm định dạng rồi bỏ dở.\n\nMột nội dung gốc có thể dùng lại nhiều lần: bài viết dài tách thành năm video ngắn, một đồ họa và một email.\n\n## 4. Quy trình sáu bước\n\n1. Đặt mục tiêu và chọn khách hàng mục tiêu.\n2. Tìm chủ đề từ câu hỏi thật của khách.\n3. Lên lịch: chủ đề, định dạng, người làm, ngày đăng.\n4. Sản xuất và biên tập.\n5. Phân phối.\n6. Đo lường, cập nhật bài cũ.\n\nBước 5 hay bị bỏ quên. Một quy tắc thực tế: dành thời gian phân phối ít nhất bằng thời gian sản xuất.\n\n> [!EXAMPLE] Ví dụ 2: Nội dung có đáng tiền không?\n> Cửa hàng chi 9 triệu đồng cho 6 bài viết. Sau 6 tháng, các bài có 12.000 lượt xem, 360 người đăng ký nhận tin, 54 người mua, lãi gộp 250 nghìn đồng mỗi đơn.\n> **Lãi gộp:** $54 \\times 250 = 13\\,500$ nghìn đồng.\n> **ROI sau 6 tháng:** $(13{,}5 - 9)/9 = 50\\%$.\n> **So với quảng cáo:** quảng cáo dừng khi hết tiền, còn các bài này vẫn có người đọc trong tháng thứ 7.\n> **Soi từng bài:** 2 trong 6 bài đem về 41 đơn. Bốn bài còn lại viết về tin tức công ty. Bài học là viết theo câu hỏi của khách.\n\n## Tự kiểm tra trước khi sang bài sau\n\n\"Bảng so sánh ba gói bảo hiểm du lịch\" thuộc tầng nào? Nên đo bằng gì?\n\n*Đáp án: giữa phễu. Đo bằng lượt lưu, thời gian đọc, số người bấm sang trang nhận báo giá.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i04_art2",
      "moduleId": "dig_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Viết để người ta đọc, và dùng AI có trách nhiệm",
      "summary": "Áp dụng AIDA, PAS, STEPPS; làm việc với AI theo quy trình có kiểm chứng.",
      "contentText": "> Câu hỏi của bài: **AI viết xong bài trong 20 giây. Vậy người làm nội dung được trả tiền để làm gì?**\n\nHọc xong bài này, bạn viết được nội dung theo hai công thức, giải thích được vì sao nội dung lan truyền và dùng AI mà không đánh mất sự thật *(CLO3, CLO4, CLO5)*.\n\n## 1. Hai công thức viết\n\n- **AIDA:** chú ý, quan tâm, mong muốn, hành động. Hợp với trang bán hàng, quảng cáo.\n- **PAS:** vấn đề, làm rõ hệ quả, giải pháp. Hợp với email, bài giải quyết vấn đề.\n\n> [!EXAMPLE] Ví dụ 1: Cùng một sản phẩm, viết theo hai cách\n> Sản phẩm: ứng dụng ghi chép chi tiêu cho sinh viên.\n> **AIDA:** \"Tháng này bạn còn bao nhiêu tiền?\" (chú ý). \"Ghi mỗi khoản trong 5 giây, cuối tuần có biểu đồ\" (quan tâm). \"Biết mình tiêu bao nhiêu cho trà sữa\" (mong muốn). \"Tải miễn phí\" (hành động).\n> **PAS:** \"Mới ngày 20 đã hết tiền?\" (vấn đề). \"Vay bạn, trễ tiền nhà, rồi tháng sau lại thế\" (hệ quả). \"Ghi chi tiêu 5 giây mỗi lần, ứng dụng báo khi bạn sắp vượt mức\" (giải pháp).\n> **Giới hạn đạo đức:** phần hệ quả phải có thật, không dọa nạt hay làm người đọc xấu hổ.\n\nBốn nguyên tắc viết: nói về người đọc trước khi nói về mình, dùng con số cụ thể, câu ngắn, mỗi bài một lời mời hành động.\n\n## 2. Vì sao người ta chia sẻ?\n\nMô hình **STEPPS** của Jonah Berger nêu sáu yếu tố: **thể hiện bản thân** khi chia sẻ, **gợi nhớ** trong đời sống, **cảm xúc** mạnh, **dễ thấy** để bắt chước, **hữu ích**, và **câu chuyện**.\n\nKhông ai đảm bảo được nội dung sẽ lan truyền. Bạn chỉ tăng được khả năng. Và lan truyền sai lý do, như gây tranh cãi, có thể tệ hơn không ai biết.\n\n> [!TIP] Góc nhìn Việt Nam: nội dung và bán hàng nhập làm một\n> Theo Metric, thị phần doanh số của TikTok Shop trong bốn sàn lớn tăng từ 29% năm 2024 lên 41,31% năm 2025.\n> Nền tảng này bán hàng ngay trong video và livestream, nơi người xem đến để giải trí. Với người làm nội dung, điều đó có nghĩa là một video phải vừa đáng xem, vừa trả lời được câu hỏi của người sắp mua. Quảng cáo khô khan khó sống ở đây.\n> Nguồn: [Metric trên Brands Vietnam, 01/2026](https://www.brandsvietnam.com/congdong/topic/thi-truong-tmdt-viet-nam-nam-2025-nhung-chuyen-dich-dang-chu).\n\n## 3. Làm việc với AI\n\nAI giỏi: gợi ý ý tưởng, lập dàn ý, viết nhiều phiên bản tiêu đề, tóm tắt, đổi giọng văn. AI yếu: biết sự thật mới, hiểu khách của bạn, có trải nghiệm thật. AI có thể **bịa** số liệu, tên sách, câu trích dẫn một cách rất trôi chảy.\n\n**Quy trình năm bước có con người kiểm soát:**\n\n1. Con người xác định mục tiêu, khách hàng, sự thật được phép dùng.\n2. AI đề xuất dàn ý, nhiều phương án.\n3. Con người chọn, thêm ví dụ và trải nghiệm thật.\n4. Con người kiểm chứng **từng** con số, tên riêng, trích dẫn.\n5. Biên tập theo giọng thương hiệu, đọc to trước khi đăng.\n\n> [!EXAMPLE] Ví dụ 2: Từ yêu cầu mơ hồ đến yêu cầu dùng được\n> **Yêu cầu kém:** \"Viết bài về kem chống nắng.\"\n> **Yêu cầu tốt:** \"Viết dàn ý bài 600 chữ cho sinh viên da dầu, ngân sách dưới 300 nghìn đồng. Mục tiêu: hiểu cách chọn chỉ số chống nắng. Giọng thân thiện, không hứa trị mụn. Chỗ nào cần số liệu thì ghi [CẦN NGUỒN], không tự đưa số.\"\n> **AI trả về:** dàn ý 5 phần và 6 chỗ ghi [CẦN NGUỒN].\n> **Phần của bạn:** tìm nguồn cho 6 chỗ đó, thêm ảnh thử sản phẩm thật, bỏ 2 ý không chắc chắn.\n> **Vì sao hiệu quả:** bạn buộc AI chỉ ra chỗ nó không biết, thay vì để nó bịa.\n\nĐó cũng là câu trả lời cho câu hỏi đầu bài: người làm nội dung được trả tiền để **phán đoán, kiểm chứng, có trải nghiệm thật và chịu trách nhiệm**.\n\n## 4. Những điều không được làm\n\n- Tạo lời khen giả của khách, ảnh \"trước và sau\" giả.\n- Dùng AI bắt chước giọng nói, khuôn mặt của người thật khi chưa được phép.\n- Chép bài đối thủ rồi nhờ AI đảo câu.\n- Đưa dữ liệu khách hàng vào công cụ AI công cộng.\n\n> [!WARNING] Lỗi hay gặp khi làm bài\n> **Dán nguyên văn AI.** Bài chung chung, không có trải nghiệm, và người đọc nhận ra rất nhanh.\n> **Không khai báo việc dùng AI** khi bài tập yêu cầu. Hãy ghi rõ dùng ở bước nào.\n> **Nhầm giữa phễu với cuối phễu.** So sánh là giữa phễu, bảng giá và dùng thử là cuối phễu.\n\n## Tự kiểm tra cuối chương\n\nAI viết: \"Theo nghiên cứu của Đại học Harvard, 87% người dùng thích video ngắn.\" Bạn làm gì?\n\n*Đáp án: tìm nghiên cứu gốc. Nếu không tìm thấy thì bỏ câu này, không sửa thành \"theo nghiên cứu\" chung chung.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [HubSpot Academy](https://academy.hubspot.com/), khóa học miễn phí về content marketing.\n- [eMarketing, Rob Stokes](https://open.umn.edu/opentextbooks/textbooks/emarketing-the-essential-guide-to-marketing-in-a-digital-world), phần chiến lược nội dung.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i04_fc",
      "moduleId": "dig_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Content Marketing & AI (6 thẻ)",
      "summary": "Ghi nhớ Inbound/Outbound, TOFU–MOFU–BOFU, AIDA, PAS, STEPPS và quy trình viết Content với AI.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dig_fc04_1",
            "front": "Khác biệt cốt lõi giữa Inbound Marketing và Outbound Marketing?",
            "back": "Inbound thu hút khách hàng tự tìm đến bằng nội dung giá trị (SEO, Blog, Video); Outbound chủ động đẩy thông điệp quảng cáo tới khách hàng."
          },
          {
            "id": "dig_fc04_2",
            "front": "Phễu nội dung TOFU – MOFU – BOFU đại diện cho 3 tầng nào?",
            "back": "TOFU (Top — Nhận biết vấn đề), MOFU (Middle — Cân nhắc giải pháp), BOFU (Bottom — Ra quyết định mua hàng)."
          },
          {
            "id": "dig_fc04_3",
            "front": "Công thức viết Content PAS gồm 3 bước nào?",
            "back": "Problem (Nêu vấn đề/nỗi đau) → Agitate (Làm rõ mức độ cấp bách) → Solution (Giới thiệu giải pháp & CTA)."
          },
          {
            "id": "dig_fc04_4",
            "front": "Công thức viết Content AIDA gồm 4 bước nào?",
            "back": "Attention (Thu hút chú ý) → Interest (Tạo thích thú) → Desire (Khơi gợi khao khát) → Action (Kêu gọi hành động)."
          },
          {
            "id": "dig_fc04_5",
            "front": "Trong mô hình STEPPS tạo Viral Content, \"Practical Value\" là gì?",
            "back": "Giá trị hữu ích thiết thực (mẹo hay, hướng dẫn tiết kiệm thời gian/tiền bạc) khiến người xem muốn chia sẻ giúp bạn bè."
          },
          {
            "id": "dig_fc04_6",
            "front": "Nguyên tắc quan trọng nhất khi ứng dụng AI viết Content Marketing?",
            "back": "Dùng AI để gợi ý ý tưởng/dàn ý, nhưng con người phải kiểm chứng sự thật, lồng ghép trải nghiệm thực tế và giữ đúng giọng điệu thương hiệu."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i04_quiz",
      "moduleId": "dig_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Content Marketing & Ứng dụng AI (8 câu • 14 phút)",
      "summary": "Kiểm tra phân biệt Inbound/Outbound, phễu nội dung, công thức AIDA/PAS và sử dụng AI chuẩn mực.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "dig_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Bài viết *\"So sánh chi tiết 3 phần mềm kế toán phổ biến cho doanh nghiệp SME\"* phù hợp nhất với tầng nào của phễu nội dung?",
            "options": [
              {
                "id": "c",
                "text": "Hậu mãi sau bán hàng"
              },
              {
                "id": "b",
                "text": "MOFU (Cân nhắc & đánh giá giải pháp)"
              },
              {
                "id": "d",
                "text": "Thông báo nội bộ"
              },
              {
                "id": "a",
                "text": "TOFU (Nhận biết sơ khai)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nội dung so sánh chi tiết các giải pháp phục vụ khách hàng đang ở giai đoạn cân nhắc (MOFU).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "dig_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong công thức copywriting **PAS**, chữ **A (Agitate)** có mục đích gì?",
            "options": [
              {
                "id": "d",
                "text": "Chèn nhiều hashtag ngẫu nhiên"
              },
              {
                "id": "c",
                "text": "Liệt kê lịch sử thành lập công ty"
              },
              {
                "id": "a",
                "text": "Giảm giá sản phẩm ngay lập tức"
              },
              {
                "id": "b",
                "text": "Làm nổi bật hệ quả/nỗi đau nếu vấn đề không được giải quyết để tạo động lực hành động"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Agitate giúp người đọc cảm nhận rõ tính cấp bách của vấn đề trước khi đón nhận Solution.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "dig_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Hoạt động nào sau đây là ví dụ điển hình của **Inbound Marketing**?",
            "options": [
              {
                "id": "d",
                "text": "Gửi email rác hàng loạt tới danh sách mua lại"
              },
              {
                "id": "c",
                "text": "Phát tờ rơi ngoài ngã tư"
              },
              {
                "id": "b",
                "text": "Xuất bản bộ Ebook và loạt bài Blog chuẩn SEO giải đáp thắc mắc khách hàng để họ tự tìm đến"
              },
              {
                "id": "a",
                "text": "Gọi điện thoại ngẫu nhiên chào mời mua bảo hiểm (Cold calling)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Inbound thu hút khách hàng tự nguyện tìm đến thông qua nội dung hữu ích.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "dig_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Theo mô hình **STEPPS** của Jonah Berger, nội dung dễ lan truyền (*Viral*) thường kích hoạt loại cảm xúc nào mạnh nhất?",
            "options": [
              {
                "id": "a",
                "text": "Cảm xúc kích thích cao (ngạc nhiên, phấn khích, truyền cảm hứng hoặc bức xúc tích cực)"
              },
              {
                "id": "c",
                "text": "Chỉ cần dùng văn bản thuần không hình ảnh"
              },
              {
                "id": "b",
                "text": "Cảm xúc buồn ngủ, trung tính"
              },
              {
                "id": "d",
                "text": "Nội dung càng khó hiểu càng dễ viral"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Các cảm xúc có mức độ kích hoạt cao (High-arousal emotions) thúc đẩy hành vi chia sẻ mạnh nhất.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "dig_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Cách ứng dụng AI (ChatGPT/Gemini) nào sau đây đảm bảo chất lượng và đạo đức nghề nghiệp Content Marketing?",
            "options": [
              {
                "id": "d",
                "text": "Sao chép nguyên bài của đối thủ rồi nhờ AI đảo thứ tự câu"
              },
              {
                "id": "b",
                "text": "Dùng AI lên ý tưởng, dàn ý và biến thể tiêu đề; sau đó biên tập, kiểm chứng số liệu và bổ sung trải nghiệm thật"
              },
              {
                "id": "a",
                "text": "Cho AI viết tự động 100% và đăng ngay không cần đọc lại"
              },
              {
                "id": "c",
                "text": "Yêu cầu AI bịa đặt nhận xét 5 sao của khách hàng giả"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "AI là trợ lý tăng tốc, còn tính xác thực và bản sắc thương hiệu phải do con người chịu trách nhiệm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "dig_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Trong công thức **AIDA**, thành phần cuối cùng **Action** thường được thể hiện bằng yếu tố nào?",
            "options": [
              {
                "id": "d",
                "text": "Đoạn mở đầu gây tò mò"
              },
              {
                "id": "c",
                "text": "Tên tác giả"
              },
              {
                "id": "b",
                "text": "Mục lục bài viết"
              },
              {
                "id": "a",
                "text": "Lời kêu gọi hành động (Call-to-Action — CTA) cụ thể, rõ ràng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Action hướng dẫn chính xác bước tiếp theo khách hàng cần làm (VD: \"Đăng ký dùng thử ngay\").",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "dig_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Trang của bạn có rất nhiều video mẹo vặt đông người xem nhưng gần như không có đơn hàng. Bổ sung nội dung nào hợp lý nhất?",
            "options": [
              {
                "id": "d",
                "text": "Chỉ đăng bảng giá mỗi ngày"
              },
              {
                "id": "b",
                "text": "Thêm nhiều video mẹo vặt hơn nữa"
              },
              {
                "id": "a",
                "text": "Bài so sánh sản phẩm và câu chuyện khách hàng có đường dẫn đến trang mua"
              },
              {
                "id": "c",
                "text": "Xóa các video đang đông người xem"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phễu đang thiếu phần giữa và cuối. Cần nội dung giúp khách so sánh và tin tưởng, đồng thời giữ phần đầu phễu đang tốt.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "dig_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "AI viết cho bạn một bài có câu trích dẫn của chuyên gia và số liệu 73%. Trước khi đăng, bạn phải:",
            "options": [
              {
                "id": "b",
                "text": "Đăng ngay vì AI đã đọc rất nhiều tài liệu"
              },
              {
                "id": "a",
                "text": "Tìm nguồn gốc của câu trích dẫn và số liệu, bỏ đi nếu không xác minh được"
              },
              {
                "id": "c",
                "text": "Đổi 73% thành \"hơn 70%\" cho an toàn"
              },
              {
                "id": "d",
                "text": "Ghi \"nguồn: AI\" ở cuối bài"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "AI có thể tạo ra trích dẫn và số liệu không có thật. Làm tròn hoặc ghi nguồn là AI không làm thông tin trở nên đúng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=P4deG9Cn1MM",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i05_art",
      "moduleId": "dig_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Chọn sân chơi và lập kế hoạch mạng xã hội",
      "summary": "Hiểu vai trò mạng xã hội, chọn nền tảng theo khách hàng và lập lịch nội dung.",
      "contentText": "> Câu hỏi của bài: **đội marketing có hai người. Nên có mặt trên năm mạng xã hội hay một?**\n\nHọc xong bài này, bạn chọn được nền tảng có căn cứ và lập được kế hoạch mạng xã hội một tháng *(CLO1, CLO2, CLO3)*.\n\n## 1. Mạng xã hội trong marketing\n\n**Mạng xã hội** là nền tảng cho phép người dùng tạo, chia sẻ nội dung và kết nối. Trong marketing, nó có bốn vai trò: nghe khách nói, xây dựng quan hệ, tạo nhận biết và bán hàng.\n\nThuật toán chọn nội dung dựa trên dự đoán người xem có quan tâm không, chủ yếu qua thời gian xem, lượt lưu, chia sẻ, bình luận. Vì vậy số người theo dõi lớn không đảm bảo bài được nhiều người thấy.\n\n## 2. Mỗi nền tảng một tính cách\n\n| Nền tảng | Người ta đến để | Nội dung hợp |\n| :--- | :--- | :--- |\n| Facebook | Kết nối, hội nhóm | Bài thảo luận, nhóm, video |\n| TikTok | Giải trí, khám phá | Video ngắn, livestream |\n| YouTube | Học, xem sâu | Video dài, hướng dẫn |\n| Instagram | Cảm hứng hình ảnh | Ảnh, video đẹp |\n| LinkedIn | Công việc | Chuyên môn, tuyển dụng, B2B |\n| Zalo | Nhắn tin, chăm sóc | Thông báo, hỗ trợ khách |\n\n> [!TIP] Góc nhìn Việt Nam: lượng tiếp cận quảng cáo của các nền tảng\n> Theo DataReportal (Digital 2026, tháng 10/2025), tại Việt Nam quảng cáo có thể tiếp cận 79,0 triệu tài khoản trên Facebook, 76,1 triệu tài khoản từ 18 tuổi trên TikTok, 62,1 triệu trên YouTube và 11,7 triệu trên Instagram.\n> Ba con số đầu gần nhau, nên quy mô không giúp bạn chọn giữa ba nền tảng này. Câu hỏi phải là: khách của tôi đến đó làm gì, và tôi làm tốt loại nội dung nào?\n> Nguồn: [DataReportal, Digital 2026 Vietnam](https://datareportal.com/reports/digital-2026-vietnam). Đây là lượng tiếp cận quảng cáo ước tính, không phải số người dùng thật.\n\n> [!EXAMPLE] Ví dụ 1: Chọn nền tảng bằng bảng điểm\n> Xưởng gỗ nhỏ bán bàn học cho phụ huynh, đội 2 người. Chấm 1 đến 5 theo: có khách mục tiêu (trọng số 0,5), hợp năng lực (0,3), dẫn đến đơn hàng (0,2).\n> **Facebook** (5, 4, 4): $2{,}5 + 1{,}2 + 0{,}8 = 4{,}5$.\n> **TikTok** (4, 3, 4): $2{,}0 + 0{,}9 + 0{,}8 = 3{,}7$.\n> **Instagram** (2, 4, 2): $1{,}0 + 1{,}2 + 0{,}4 = 2{,}6$.\n> **LinkedIn** (1, 2, 1): $0{,}5 + 0{,}6 + 0{,}2 = 1{,}3$.\n> **Quyết định:** Facebook là chính, đăng lại video lên TikTok. Giữ chỗ tên thương hiệu ở các nền tảng khác nhưng không đăng.\n\nĐó cũng là câu trả lời cho câu hỏi đầu bài: đội hai người nên làm tốt một nền tảng chính và một nền tảng phụ dùng lại nội dung.\n\n## 3. Lập kế hoạch bảy bước\n\n1. Đánh giá hiện trạng của mình và ba đối thủ.\n2. Đặt mục tiêu đo được.\n3. Mô tả khách hàng mục tiêu.\n4. Chọn nền tảng.\n5. Xác định các **trụ cột nội dung**.\n6. Lên lịch và phân công.\n7. Đo lường, điều chỉnh.\n\nTỷ lệ hay dùng là khoảng 80% nội dung có ích hoặc thú vị, 20% bán hàng trực tiếp. Đây là điểm bắt đầu, không phải định luật. Trang bán hàng trên sàn có thể cần tỷ lệ khác.\n\n> [!EXAMPLE] Ví dụ 2: Lịch một tháng cho xưởng gỗ\n> **Mục tiêu:** 40 tin nhắn hỏi mua bàn trong tháng.\n> **Bốn trụ cột:** chọn bàn đúng chiều cao cho trẻ; hậu trường xưởng; bàn đã giao; hỏi đáp.\n> **Số lượng:** 4 bài mỗi tuần, mỗi trụ cột một bài, tổng 16 bài. Bài \"bàn đã giao\" có lời mời đặt hàng, chiếm 25%.\n> **Công việc:** thứ Ba quay một buổi cho cả tuần, thứ Tư dựng, mỗi ngày 30 phút trả lời bình luận.\n> **Nguyên tắc:** kế hoạch phải vừa sức. Bốn bài đều đặn tốt hơn mười bài tuần đầu rồi im lặng.\n\n## 4. Trả lời và quản trị cộng đồng\n\nBình luận không được trả lời là khách bị bỏ rơi trước mặt mọi người. Hãy đặt thời gian phản hồi tối đa. Với lời phàn nàn: trả lời công khai ngắn gọn, xin lỗi nếu sai, chuyển sang nhắn riêng để xử lý, rồi báo kết quả. Không xóa góp ý, chỉ ẩn nội dung xúc phạm hoặc lộ thông tin cá nhân.\n\n## Tự kiểm tra trước khi sang bài sau\n\nCông ty phần mềm kế toán cho doanh nghiệp nên ưu tiên nền tảng nào, và nội dung gì?\n\n*Đáp án: LinkedIn, kết hợp YouTube cho video hướng dẫn. Nội dung là giải thích quy định mới, ví dụ khách hàng.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i05_art2",
      "moduleId": "dig_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Đo mạng xã hội mà không bị số đẹp đánh lừa",
      "summary": "Tính tỷ lệ tương tác, tần suất, lưu lượng về web và lắng nghe mạng xã hội.",
      "contentText": "> Câu hỏi của bài: **sếp khen vì trang tăng 5.000 lượt theo dõi. Vì sao bạn nên lo?**\n\nHọc xong bài này, bạn tính đúng các chỉ số mạng xã hội, gắn chúng với mục tiêu và xử lý được một tình huống khủng hoảng nhỏ *(CLO3, CLO4, CLO5)*.\n\n## 1. Các chỉ số cơ bản\n\n- **Người tiếp cận** (*reach*): số tài khoản khác nhau đã thấy.\n- **Lượt hiển thị** (*impressions*): tổng số lần được hiện.\n- **Tần suất** bằng lượt hiển thị chia người tiếp cận.\n\n$$ER = \\frac{\\text{Thích} + \\text{Bình luận} + \\text{Chia sẻ} + \\text{Lưu}}{\\text{Người tiếp cận}} \\times 100\\%$$\n\nTỷ lệ tương tác có nhiều cách tính: chia cho người tiếp cận, hoặc cho người theo dõi. So sánh hai con số chỉ có nghĩa khi **cùng cách tính**.\n\n> [!EXAMPLE] Ví dụ 1: Bài nào tốt hơn?\n> **Bài A:** tiếp cận 20.000, thích 900, bình luận 60, chia sẻ 20, lưu 20. **Bài B:** tiếp cận 8.000, thích 200, bình luận 50, chia sẻ 90, lưu 140.\n> **Tỷ lệ tương tác:** A là $1\\,000/20\\,000 = 5\\%$. B là $480/8\\,000 = 6\\%$.\n> **Nhìn kỹ:** B có 230 lượt lưu và chia sẻ, A chỉ có 40. Lưu và chia sẻ cho thấy nội dung có ích thật sự.\n> **Đọc thêm:** A là ảnh chế, B là bảng chọn chiều cao bàn cho trẻ.\n> **Quyết định:** làm thêm nội dung kiểu B, và dùng ngân sách quảng cáo cho B.\n\n## 2. Số đẹp và số có ích\n\n| Mục tiêu | Số dễ gây ảo tưởng | Số nên theo dõi |\n| :--- | :--- | :--- |\n| Nhận biết | Tổng lượt thích trang | Người tiếp cận đúng khu vực, độ tuổi |\n| Quan tâm | Lượt xem 3 giây | Thời gian xem trung bình, lượt lưu |\n| Chuyển đổi | Lượt nhấp | Tin nhắn hợp lệ, đơn hàng |\n| Giữ khách | Số thành viên nhóm | Số người thảo luận mỗi tuần |\n\nVì sao nên lo khi có 5.000 lượt theo dõi mới? Hãy hỏi họ từ đâu đến. Nếu từ một trò quay thưởng, phần lớn không phải khách. Họ không tương tác, và thuật toán hiểu rằng nội dung của bạn kém hấp dẫn.\n\n> [!EXAMPLE] Ví dụ 2: Theo dấu từ mạng xã hội đến đơn hàng\n> Tháng này trang tiếp cận 60.000 người, 1.800 người nhấp về website, 45 người mua, lãi gộp 300 nghìn đồng mỗi đơn. Chi phí nội dung và quảng cáo là 9 triệu đồng.\n> **Tỷ lệ nhấp trên người tiếp cận:** 3%. **Tỷ lệ mua:** 2,5%.\n> **Lãi gộp:** 13,5 triệu. **ROI:** $(13{,}5 - 9)/9 = 50\\%$.\n> **Nếu tần suất đang là 7 lần mỗi người trong tuần:** cùng một nhóm người thấy quảng cáo quá nhiều. Nên đổi nội dung hoặc mở rộng đối tượng trước khi tăng tiền.\n> **Điều kiện đo được:** đường dẫn phải gắn thẻ theo dõi, sẽ học ở Chương 9.\n\n## 3. Công cụ đo\n\nMeta Business Suite, TikTok Studio, YouTube Studio cho số liệu trong nền tảng. Google Analytics cho biết khách làm gì **sau khi** về website. Hai nguồn hiếm khi khớp hoàn toàn vì cách đếm khác nhau. Hãy chọn một nguồn chính cho mỗi câu hỏi và dùng nhất quán.\n\n## 4. Lắng nghe mạng xã hội\n\n**Social listening** là theo dõi cuộc trò chuyện về thương hiệu, đối thủ và ngành, kể cả khi không ai gắn thẻ bạn. Nó giúp phát hiện sớm khủng hoảng và ý tưởng sản phẩm.\n\nKhi có sự cố, làm theo bốn bước:\n\n1. **Xác minh** sự việc trong vài giờ.\n2. **Thừa nhận** đã biết và đang xử lý.\n3. **Giải quyết** với người bị ảnh hưởng.\n4. **Thông báo** kết quả và cách phòng ngừa.\n\n## 5. Đạo đức trên mạng xã hội\n\nKhông mua lượt thích, bình luận giả. Không giả làm khách để khen mình hoặc chê đối thủ. Xin phép trước khi đăng lại ảnh khách. Ghi rõ khi hợp tác có trả tiền. Cẩn thận với nội dung có trẻ em.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm người tiếp cận với lượt hiển thị.** Một người xem ba lần: tiếp cận là 1, hiển thị là 3.\n> **Tính tần suất ngược.** Hiển thị chia tiếp cận, kết quả luôn từ 1 trở lên.\n> **So tỷ lệ tương tác của hai trang tính theo hai cách khác nhau.**\n\n## Tự kiểm tra cuối chương\n\nBài đăng có 15.000 người tiếp cận, 36.000 lượt hiển thị, 750 tương tác. Tính tần suất và tỷ lệ tương tác.\n\n*Đáp án: tần suất 2,4 lần mỗi người; tỷ lệ tương tác 5%.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Meta Blueprint](https://www.facebook.com/business/learn), khóa học miễn phí của Meta.\n- [eMarketing, Rob Stokes](https://open.umn.edu/opentextbooks/textbooks/emarketing-the-essential-guide-to-marketing-in-a-digital-world), phần mạng xã hội.",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i05_fc",
      "moduleId": "dig_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Social Media Marketing (6 thẻ)",
      "summary": "Ghi nhớ Reach vs Impressions, Frequency, Engagement Rate, Quy tắc 80/20 và Vanity Metrics.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dig_fc05_1",
            "front": "Phân biệt Reach và Impressions trên mạng xã hội?",
            "back": "Reach = số người dùng duy nhất đã thấy nội dung; Impressions = tổng số lần nội dung được hiển thị (Impressions ≥ Reach)."
          },
          {
            "id": "dig_fc05_2",
            "front": "Công thức tính Tần suất hiển thị (Frequency)?",
            "back": "Frequency = Impressions / Reach (số lần trung bình 1 người nhìn thấy bài đăng/quảng cáo)."
          },
          {
            "id": "dig_fc05_3",
            "front": "Quy tắc nội dung 80/20 trên Mạng Xã hội là gì?",
            "back": "80% nội dung cung cấp giá trị (giáo dục, giải trí, tương tác cộng đồng) và 20% nội dung quảng bá, kêu gọi bán hàng trực tiếp."
          },
          {
            "id": "dig_fc05_4",
            "front": "Nền tảng mạng xã hội nào tối ưu nhất cho Marketing B2B và tuyển dụng chuyên gia?",
            "back": "LinkedIn — tập trung nhóm khách hàng doanh nghiệp, nhà quản lý và chuyên gia ngành."
          },
          {
            "id": "dig_fc05_5",
            "front": "Chỉ số ảo (Vanity Metrics) là gì?",
            "back": "Những con số trông có vẻ lớn (lượt xem thụ động, lượt thích trang mua ảo) nhưng không phản ánh chất lượng tương tác hay hiệu quả kinh doanh thực."
          },
          {
            "id": "dig_fc05_6",
            "front": "Social Listening (Lắng nghe mạng xã hội) giúp doanh nghiệp điều gì?",
            "back": "Theo dõi thảo luận về thương hiệu, đối thủ và xu hướng ngành để phát hiện sớm khủng hoảng truyền thông và nắm bắt insight khách hàng."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i05_quiz",
      "moduleId": "dig_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Social Media Marketing (7 câu • 12 phút)",
      "summary": "Kiểm tra tính toán ER/Frequency, phân biệt Reach/Impressions, chọn nền tảng và lịch nội dung.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "dig_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Một bài đăng trên Facebook có $\\text{Reach} = 5{,}000$ người và $\\text{Impressions} = 12{,}500$ lượt. Tần suất hiển thị trung bình (**Frequency**) là bao nhiêu?",
            "options": [
              {
                "id": "b",
                "text": "2.5 lần/người"
              },
              {
                "id": "a",
                "text": "0.4"
              },
              {
                "id": "c",
                "text": "7.5 lần/người"
              },
              {
                "id": "d",
                "text": "1.25 lần/người"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$\\text{Frequency} = 12{,}500 / 5{,}000 = 2.5$ lần/người.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "dig_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Một bài viết đạt $20{,}000$ Reach và tổng cộng 600 lượt tương tác (Likes + Comments + Shares + Saves). **Engagement Rate (theo Reach)** là:",
            "options": [
              {
                "id": "a",
                "text": "0.3%"
              },
              {
                "id": "c",
                "text": "6.0%"
              },
              {
                "id": "b",
                "text": "3.0%"
              },
              {
                "id": "d",
                "text": "30.0%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$\\text{ER} = (600 / 20{,}000) \\times 100\\% = 3.0\\%$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "dig_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Một công ty phần mềm quản trị doanh nghiệp (B2B SaaS) muốn tiếp cận Giám đốc nhân sự và CEO. Nền tảng mạng xã hội nào ưu tiên hàng đầu?",
            "options": [
              {
                "id": "a",
                "text": "LinkedIn"
              },
              {
                "id": "d",
                "text": "Twitch"
              },
              {
                "id": "b",
                "text": "Pinterest"
              },
              {
                "id": "c",
                "text": "Snapchat"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "LinkedIn là mạng xã hội chuyên nghiệp hàng đầu cho nhóm khách hàng doanh nghiệp (B2B).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "dig_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Theo quy tắc **80/20** trong quản trị Fanpage, nếu đăng 10 bài mỗi tuần thì nên có khoảng bao nhiêu bài tập trung bán hàng trực tiếp?",
            "options": [
              {
                "id": "a",
                "text": "10 bài bán hàng"
              },
              {
                "id": "b",
                "text": "8 bài bán hàng, 2 bài chia sẻ giá trị"
              },
              {
                "id": "d",
                "text": "0 bài có liên quan đến sản phẩm"
              },
              {
                "id": "c",
                "text": "2 bài bán hàng, 8 bài chia sẻ giá trị/giải trí/tương tác"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Quy tắc 80/20 giữ chân người theo dõi nhờ 80% nội dung giá trị và 20% bán hàng trực tiếp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "dig_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Công cụ chính thức giúp quản trị viên theo dõi hiệu suất bài đăng, nhân khẩu học người theo dõi và khung giờ tương tác tốt nhất trên Facebook là gì?",
            "options": [
              {
                "id": "c",
                "text": "WordPress Elementor"
              },
              {
                "id": "a",
                "text": "Meta Business Suite / Facebook Insights"
              },
              {
                "id": "b",
                "text": "Yoast SEO"
              },
              {
                "id": "d",
                "text": "Google Docs"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Meta Business Suite / Facebook Insights cung cấp số liệu chi tiết về Reach, tương tác và đối tượng trang.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "dig_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Yếu tố nào quyết định lớn nhất việc người dùng dừng lại xem tiếp một video ngắn (TikTok/Reels) thay vì lướt qua?",
            "options": [
              {
                "id": "d",
                "text": "Không có phụ đề chữ"
              },
              {
                "id": "a",
                "text": "3 giây đầu tiên (Hook) đủ thu hút, rõ vấn đề hoặc tạo tò mò"
              },
              {
                "id": "b",
                "text": "Logo công ty xoay chậm trong 10 giây đầu"
              },
              {
                "id": "c",
                "text": "Độ dài video trên 30 phút"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "3 giây đầu (Hook) là điểm quyết định giữ chân người xem trên các nền tảng video ngắn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "dig_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Một khách đăng bài tố sản phẩm bị lỗi, bài có 300 bình luận. Bước đầu tiên phù hợp nhất là:",
            "options": [
              {
                "id": "c",
                "text": "Dùng tài khoản phụ vào bênh vực thương hiệu"
              },
              {
                "id": "d",
                "text": "Im lặng chờ sự việc lắng xuống"
              },
              {
                "id": "a",
                "text": "Phản hồi công khai rằng đã ghi nhận, xác minh sự việc và liên hệ khách"
              },
              {
                "id": "b",
                "text": "Xóa bài và chặn người đăng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thừa nhận sớm và xác minh giữ được niềm tin. Xóa bài hoặc dùng tài khoản giả thường làm khủng hoảng lớn hơn và là hành vi thiếu trung thực.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=c-JLDF6r1Y8",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i06_art",
      "moduleId": "dig_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Quảng cáo tìm kiếm, hiển thị và mạng xã hội",
      "summary": "Phân biệt các loại quảng cáo trực tuyến, hiểu cách đấu giá và thiết lập chiến dịch.",
      "contentText": "> Câu hỏi của bài: **trả giá cao hơn mà quảng cáo vẫn đứng dưới đối thủ. Công bằng không?**\n\nHọc xong bài này, bạn chọn được loại quảng cáo theo nhu cầu khách và giải thích được cơ chế xếp hạng *(CLO1, CLO2, CLO4)*.\n\n## 1. Quảng cáo trực tuyến khác truyền thống ở đâu?\n\nBạn trả tiền theo **hiển thị**, **lượt nhấp** hoặc **chuyển đổi**, chọn được người xem, và sửa được bất cứ lúc nào. Đổi lại, người xem dễ bỏ qua, có công cụ chặn, có lượt nhấp gian lận, và giá thay đổi theo từng giây.\n\n| Loại | Mạnh ở | Dùng khi |\n| :--- | :--- | :--- |\n| Quảng cáo tìm kiếm | Đúng lúc có nhu cầu | Khách đã biết mình cần gì |\n| Banner, mạng hiển thị | Phủ rộng, rẻ | Tăng nhận biết, tiếp thị lại |\n| Facebook, TikTok | Gợi nhu cầu | Sản phẩm mới, đẹp, dễ kể chuyện |\n| Tiếp thị lại | Nhắc người đã quan tâm | Có đủ lượng truy cập |\n\nBanner trên báo điện tử có thể mua trực tiếp theo ngày hoặc theo nghìn lượt hiển thị. Nên hỏi rõ vị trí, tỷ lệ banner thật sự được nhìn thấy.\n\n## 2. Quảng cáo tìm kiếm Google\n\nMỗi lần có người tìm, một cuộc đấu giá diễn ra. Cách hiểu đơn giản:\n\n$$\\text{Thứ hạng} \\approx \\text{Giá thầu} \\times \\text{Điểm chất lượng}$$\n\n**Điểm chất lượng** gồm tỷ lệ nhấp dự kiến, mức liên quan của quảng cáo và trải nghiệm trang đích. Thực tế Google còn xét ngữ cảnh tìm kiếm và các thành phần mở rộng, nên công thức trên chỉ để hiểu nguyên lý.\n\n> [!EXAMPLE] Ví dụ 1: Giá thấp hơn mà vẫn thắng\n> **A** đặt 8.000 đồng, điểm chất lượng 9: thứ hạng $72\\,000$.\n> **B** đặt 12.000 đồng, điểm chất lượng 5: thứ hạng $60\\,000$.\n> **A đứng trên B** dù đặt giá thấp hơn.\n> **Giá A thực trả** (theo cách hiểu đơn giản): chỉ cần vừa đủ vượt B, $60\\,000/9 \\approx 6\\,667$ đồng.\n> **Nếu B nâng điểm chất lượng lên 8:** thứ hạng $96\\,000$, vượt A mà không cần tăng giá.\n> **Bài học:** hệ thống thưởng cho quảng cáo hữu ích. Đó là lý do trả cao chưa chắc đứng đầu.\n\n**Loại khớp từ khóa:** khớp rộng (nhiều người, kém chính xác), khớp cụm từ, khớp chính xác. Người mới, ngân sách nhỏ nên bắt đầu bằng cụm từ và chính xác, kèm **từ khóa phủ định** như \"miễn phí\", \"tuyển dụng\".\n\n> [!EXAMPLE] Ví dụ 2: Cấu trúc một chiến dịch nhỏ\n> Tiệm sửa máy tính, ngân sách 150 nghìn đồng mỗi ngày.\n> **Chiến dịch:** sửa laptop, bán kính 8 km, chỉ chạy 8 giờ đến 20 giờ.\n> **Nhóm 1, màn hình:** \"thay màn hình laptop\", \"màn hình laptop bị sọc\".\n> **Nhóm 2, pin:** \"thay pin laptop\", \"laptop sạc không vào\".\n> **Mỗi nhóm một mẫu quảng cáo và một trang đích riêng**, có giá tham khảo.\n> **Từ khóa phủ định:** \"tự sửa\", \"học sửa\", \"cũ\".\n> **Vì sao chia nhóm:** người tìm \"thay pin\" cần thấy chữ \"thay pin\". Mức liên quan cao làm giá mỗi lượt nhấp giảm.\n\n## 3. Quảng cáo trên mạng xã hội\n\nMeta Ads có ba cấp: **chiến dịch** (chọn mục tiêu), **nhóm quảng cáo** (đối tượng, vị trí, ngân sách), **quảng cáo** (hình, chữ).\n\nBa loại đối tượng: theo nhân khẩu và sở thích; **đối tượng tùy chỉnh** từ người đã tương tác; **đối tượng tương tự**, do hệ thống tìm người giống khách hiện có. Nền tảng ngày càng tự tối ưu, nên **nội dung quảng cáo** và **dữ liệu chuyển đổi chính xác** quan trọng hơn việc chọn quá nhiều sở thích nhỏ.\n\nKhi mới chạy, hệ thống cần **giai đoạn học**. Sửa liên tục mỗi ngày khiến nó phải học lại từ đầu.\n\n## 4. Tiếp thị lại\n\n**Remarketing** hiện quảng cáo cho người đã ghé trang. Hiệu quả vì họ đã quan tâm. Để không làm phiền: giới hạn tần suất, loại người vừa mua, dừng sau một thời gian hợp lý. Khách cần được thông báo và có quyền từ chối theo dõi.\n\n## Tự kiểm tra trước khi sang bài sau\n\nA đặt 10.000 đồng, điểm 6. B đặt 7.000 đồng, điểm 9. Ai đứng trên?\n\n*Đáp án: B, vì 63.000 lớn hơn 60.000.*",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i06_art2",
      "moduleId": "dig_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Tính tiền trước khi bấm nút chạy quảng cáo",
      "summary": "Lập kế hoạch, tính CPA hòa vốn, đọc bộ chỉ số và quyết định tắt, giữ, tăng.",
      "contentText": "> Câu hỏi của bài: **mỗi đơn hàng được phép tốn tối đa bao nhiêu tiền quảng cáo?**\n\nHọc xong bài này, bạn lập được kế hoạch quảng cáo có mức chi phí tối đa, đọc được báo cáo và ra quyết định có căn cứ *(CLO2, CLO3, CLO4, CLO5)*.\n\n## 1. Bộ chỉ số\n\n| Chỉ số | Cách tính | Trả lời câu hỏi |\n| :--- | :--- | :--- |\n| CTR | Nhấp / hiển thị | Quảng cáo có hấp dẫn không? |\n| CPC | Chi phí / nhấp | Một lượt ghé giá bao nhiêu? |\n| CPM | Chi phí / hiển thị × 1.000 | Tiếp cận đắt hay rẻ? |\n| CR | Đơn / nhấp | Trang đích có thuyết phục không? |\n| CPA | Chi phí / đơn | Một đơn tốn bao nhiêu? |\n| ROAS | Doanh thu / chi phí quảng cáo | Một đồng đem về mấy đồng doanh thu? |\n\nLiên hệ quan trọng: $CPA = CPC/CR$. CPC 4.000 đồng, tỷ lệ chuyển đổi 2% thì mỗi đơn tốn 200.000 đồng.\n\n## 2. Điểm hòa vốn của quảng cáo\n\n**CPA tối đa** bằng lãi gộp mỗi đơn, sau khi trừ giá vốn, phí sàn, giao hàng, hoàn hàng. **ROAS hòa vốn** bằng 1 chia cho tỷ lệ lãi gộp.\n\n> [!EXAMPLE] Ví dụ 1: Tính trước khi chạy\n> Áo khoác giá 450 nghìn đồng. Giá vốn 200, phí sàn và thanh toán 45, giao hàng 25. Tỷ lệ hoàn 10%, mỗi đơn hoàn mất thêm 50 nghìn.\n> **Lãi gộp đơn thành công:** $450 - 200 - 45 - 25 = 180$ nghìn.\n> **Bình quân mỗi đơn đặt:** $0{,}9 \\times 180 - 0{,}1 \\times 50 = 157$ nghìn đồng.\n> **CPA hòa vốn:** 157 nghìn đồng.\n> **Muốn lãi 60 nghìn mỗi đơn:** CPA mục tiêu là 97 nghìn.\n> **Với tỷ lệ chuyển đổi 2,5%:** CPC tối đa là $97\\,000 \\times 0{,}025 \\approx 2\\,400$ đồng.\n> **Nếu giá thị trường là 5.000 đồng mỗi nhấp:** đừng chạy ngay. Hãy tăng tỷ lệ chuyển đổi, bán theo bộ, hoặc chọn kênh khác.\n\n> [!TIP] Góc nhìn Việt Nam: sản phẩm giá thấp khó chạy quảng cáo\n> Theo Metric, năm 2025 sản phẩm dưới 100 nghìn đồng chiếm 22,6% doanh số bốn sàn lớn, nhóm 100 đến 200 nghìn chiếm 25,3%.\n> Với món hàng 90 nghìn đồng, lãi gộp có thể chỉ 25 nghìn. Rất khó có quảng cáo nào đem về đơn hàng với giá đó. Người bán thường phải bán theo bộ, dựa vào khách mua lại, tiếp thị liên kết hoặc nội dung tự nhiên.\n> Nguồn: [Metric trên Brands Vietnam, 01/2026](https://www.brandsvietnam.com/congdong/topic/thi-truong-tmdt-viet-nam-nam-2025-nhung-chuyen-dich-dang-chu).\n\n## 3. Kế hoạch quảng cáo sáu bước\n\n1. Mục tiêu và CPA tối đa.\n2. Đối tượng và thông điệp.\n3. Kênh và ngân sách thử nghiệm.\n4. Mẫu quảng cáo: ít nhất ba ý tưởng khác nhau.\n5. Cài đo lường chuyển đổi và **thử** trước khi chạy.\n6. Lịch kiểm tra và quy tắc ra quyết định.\n\nNgân sách thử nghiệm nên đủ để có vài chục chuyển đổi mỗi phương án. Nếu không đủ tiền, giảm số phương án, đừng chia nhỏ.\n\n## 4. Đọc báo cáo\n\n> [!EXAMPLE] Ví dụ 2: Ba quảng cáo sau 7 ngày\n> CPA tối đa 157 nghìn, mỗi quảng cáo chi 3 triệu đồng.\n> **Q1:** CTR 3,2%; CPC 2.000; CR 1%; 15 đơn; CPA 200 nghìn.\n> **Q2:** CTR 1,1%; CPC 5.000; CR 5%; 30 đơn; CPA 100 nghìn.\n> **Q3:** CTR 0,4%; CPC 10.000; CR 1%; 3 đơn; CPA 1 triệu.\n> **Q3:** tắt. Cả quảng cáo lẫn khách đều không khớp.\n> **Q2:** giữ và tăng từ từ, khoảng 20% mỗi lần. Tăng gấp ba ngay thường làm CPA tăng vọt.\n> **Q1:** nhiều người nhấp, ít người mua. Kiểm tra trang đích có đúng lời hứa không, sửa rồi thử lại.\n\nHai lưu ý khi đọc: nền tảng thường tự tính công cho mình, nên tổng đơn hàng báo cáo từ các nền tảng có thể lớn hơn đơn thật. Hãy đối chiếu với số đơn trong hệ thống bán hàng. Và đừng kết luận sau một ngày.\n\n## 5. Trung thực trong quảng cáo\n\nNội dung phải đúng sự thật, so sánh phải có căn cứ, mặt hàng đặc biệt như thuốc, thực phẩm chức năng, tài chính cần giấy phép hoặc điều kiện riêng. Không dùng ảnh người nổi tiếng khi chưa được phép. Không nhắm người theo thông tin nhạy cảm như bệnh tật.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm ROAS với ROI.** ROAS dùng doanh thu, ROI dùng lợi nhuận.\n> **Kết luận quảng cáo tốt vì CTR cao.** Quảng cáo Q1 cho thấy điều ngược lại.\n> **Quên tỷ lệ hoàn hàng** khi tính CPA tối đa.\n\n## Tự kiểm tra cuối chương\n\nTỷ lệ lãi gộp là 40%. ROAS hòa vốn là bao nhiêu? Chiến dịch có ROAS 2,2 thì lời hay lỗ?\n\n*Đáp án: ROAS hòa vốn = 1/0,4 = 2,5. ROAS 2,2 thấp hơn nên đang lỗ.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Google Skillshop](https://skillshop.withgoogle.com/), khóa học miễn phí về Google Ads.\n- [Meta Blueprint](https://www.facebook.com/business/learn), khóa học miễn phí về quảng cáo Meta.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i06_fc",
      "moduleId": "dig_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Quảng cáo Trực tuyến & Chỉ số Ads (6 thẻ)",
      "summary": "Khắc sâu Ad Rank, Quality Score, Remarketing, CTR, CPC, CPM, CPA và ROAS.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dig_fc06_1",
            "front": "Thứ hạng quảng cáo (Ad Rank) trên Google Search được quyết định bởi yếu tố nào?",
            "back": "Ad Rank = Giá thầu tối đa (Max CPC) × Điểm chất lượng (Quality Score) + Tác động tiện ích mở rộng."
          },
          {
            "id": "dig_fc06_2",
            "front": "3 thành phần chính cấu thành Điểm chất lượng (Quality Score) của Google Ads?",
            "back": "1. Tỷ lệ nhấp dự kiến (Expected CTR), 2. Mức độ liên quan mẫu quảng cáo, 3. Trải nghiệm trang đích (Landing Page Experience)."
          },
          {
            "id": "dig_fc06_3",
            "front": "Remarketing (Tiếp thị lại) hoạt động như thế nào?",
            "back": "Dùng mã theo dõi (Pixel/Tag) ghi nhận khách đã ghé thăm website/bỏ giỏ hàng để hiển thị lại quảng cáo nhắc nhở nhằm tăng chuyển đổi."
          },
          {
            "id": "dig_fc06_4",
            "front": "Công thức tính CTR và CPC?",
            "back": "CTR = (Clicks / Impressions) × 100%; CPC = Tổng chi phí quảng cáo / Tổng số lượt nhấp (Clicks)."
          },
          {
            "id": "dig_fc06_5",
            "front": "ROAS = 5.0 có ý nghĩa gì?",
            "back": "Mỗi 1 đồng chi cho quảng cáo mang về 5 đồng doanh thu từ chiến dịch đó (ROAS = Doanh thu Ads / Chi phí Ads)."
          },
          {
            "id": "dig_fc06_6",
            "front": "Từ khóa phủ định (Negative Keywords) trong Google Ads dùng để làm gì?",
            "back": "Ngăn quảng cáo hiển thị ở các truy vấn không liên quan hoặc không có ý định mua (VD: \"miễn phí\", \"tuyển dụng\"), giúp tiết kiệm ngân sách."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i06_quiz",
      "moduleId": "dig_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Quảng cáo Trực tuyến & Đo lường Ads (7 câu • 12 phút)",
      "summary": "Kiểm tra tính toán CTR, CPC, CPA, ROAS, Ad Rank và chiến lược Remarketing.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "dig_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Một mẫu quảng cáo có $20{,}000$ lượt hiển thị và 500 lượt nhấp chuột. Tỷ lệ nhấp (**CTR**) là bao nhiêu?",
            "options": [
              {
                "id": "b",
                "text": "2.5%"
              },
              {
                "id": "a",
                "text": "0.25%"
              },
              {
                "id": "c",
                "text": "4.0%"
              },
              {
                "id": "d",
                "text": "25%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$\\text{CTR} = (500 / 20{,}000) \\times 100\\% = 2.5\\%$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "dig_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Chiến dịch Facebook Ads tiêu hết $8{,}000{,}000$ VNĐ và tạo ra doanh thu $32{,}000{,}000$ VNĐ. Chỉ số **ROAS** của chiến dịch là:",
            "options": [
              {
                "id": "a",
                "text": "0.25"
              },
              {
                "id": "b",
                "text": "3.0"
              },
              {
                "id": "d",
                "text": "24.0"
              },
              {
                "id": "c",
                "text": "4.0"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "$\\text{ROAS} = 32{,}000{,}000 / 8{,}000{,}000 = 4.0$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "dig_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Trên Google Search Ads, nhà quảng cáo A đặt giá thầu $10{,}000$đ với Quality Score = 9; nhà quảng cáo B đặt giá thầu $15{,}000$đ với Quality Score = 5. Ai có **Ad Rank** cao hơn?",
            "options": [
              {
                "id": "c",
                "text": "Bằng nhau"
              },
              {
                "id": "d",
                "text": "Không thể so sánh"
              },
              {
                "id": "a",
                "text": "Nhà quảng cáo A (Ad Rank = 90.000 > 75.000)"
              },
              {
                "id": "b",
                "text": "Nhà quảng cáo B vì đặt giá thầu cao hơn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ad Rank A $= 10{,}000 \\times 9 = 90{,}000 >$ Ad Rank B $= 15{,}000 \\times 5 = 75{,}000$ — Quality Score cao giúp thắng với giá rẻ hơn!",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "dig_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Khách hàng vào xem đôi giày trên website rồi rời đi, sau đó lướt báo mạng và Facebook liên tục thấy quảng cáo đúng đôi giày đó kèm mã giảm 10%. Đây là kỹ thuật nào?",
            "options": [
              {
                "id": "b",
                "text": "Remarketing / Retargeting (Tiếp thị lại)"
              },
              {
                "id": "c",
                "text": "Cold Email"
              },
              {
                "id": "a",
                "text": "SEO Off-page"
              },
              {
                "id": "d",
                "text": "Affiliate Marketing"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Theo đuổi lại khách đã ghé thăm website bằng Pixel/Tag là Remarketing.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "dig_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Chiến dịch chạy theo mô hình **CPM** tốn $4{,}000{,}000$ VNĐ để đạt $100{,}000$ lượt hiển thị. Giá **CPM** (trên 1.000 lượt hiển thị) là:",
            "options": [
              {
                "id": "a",
                "text": "40 VNĐ"
              },
              {
                "id": "b",
                "text": "4.000 VNĐ"
              },
              {
                "id": "d",
                "text": "400.000 VNĐ"
              },
              {
                "id": "c",
                "text": "40.000 VNĐ"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "$\\text{CPM} = (4{,}000{,}000 / 100{,}000) \\times 1{,}000 = 40{,}000$ VNĐ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "dig_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Điểm mạnh nhất của **Google Search Ads** so với **Facebook Ads** là gì?",
            "options": [
              {
                "id": "d",
                "text": "Không cần tạo trang đích"
              },
              {
                "id": "a",
                "text": "Đón đầu chính xác khách hàng đang có nhu cầu tìm kiếm chủ động ngay tại thời điểm phát sinh ý định mua"
              },
              {
                "id": "c",
                "text": "Hiển thị video dài 10 phút trên bảng tin"
              },
              {
                "id": "b",
                "text": "Không bao giờ mất phí quảng cáo"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Google Search Ads bắt đúng ý định tìm kiếm chủ động (Pull), còn Facebook Ads mạnh về gợi mở nhu cầu (Push).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "dig_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Sản phẩm giá 500 nghìn, lãi gộp 150 nghìn mỗi đơn. Quảng cáo có CPC 3.000 đồng và tỷ lệ chuyển đổi 1,5%. Kết luận nào đúng?",
            "options": [
              {
                "id": "b",
                "text": "Mỗi đơn tốn 45 nghìn nên đang lời"
              },
              {
                "id": "a",
                "text": "Mỗi đơn tốn 200 nghìn tiền quảng cáo nên đang lỗ"
              },
              {
                "id": "d",
                "text": "Chưa tính được vì thiếu CTR"
              },
              {
                "id": "c",
                "text": "Đang lời vì 200 nghìn nhỏ hơn giá bán 500 nghìn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "CPA = 3.000 / 0,015 = 200 nghìn, lớn hơn lãi gộp 150 nghìn. So với giá bán là sai vì chưa trừ giá vốn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=60ObrEFuECA",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i07_art",
      "moduleId": "dig_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Email marketing được chào đón, không bị vứt vào thư rác",
      "summary": "Xây danh sách đúng cách, thiết kế email, đo lường và tự động hóa.",
      "contentText": "> Câu hỏi của bài: **danh sách 50.000 email mua ngoài và danh sách 800 email tự đăng ký. Cái nào đáng giá hơn?**\n\nHọc xong bài này, bạn xây được danh sách email có sự đồng ý, viết được email tốt và đọc đúng các chỉ số *(CLO3, CLO4, CLO5)*.\n\n## 1. Các loại email\n\n- **Email chào mừng:** gửi ngay sau khi đăng ký, thường được mở nhiều nhất.\n- **Bản tin:** nội dung có ích, gửi đều.\n- **Khuyến mãi:** ưu đãi, sản phẩm mới.\n- **Giao dịch:** xác nhận đơn, giao hàng.\n- **Tự động:** theo hành vi, như nhắc giỏ hàng.\n\n## 2. Xây danh sách khách hàng\n\nHãy trao đổi công bằng: khách cho email, bạn cho thứ hữu ích như bảng tính, hướng dẫn, mã ưu đãi. Dùng **xác nhận hai lần** (*double opt-in*): người đăng ký bấm xác nhận trong email đầu tiên. Danh sách nhỏ hơn nhưng địa chỉ thật và người thật sự muốn nhận.\n\n> [!EXAMPLE] Ví dụ 1: 50.000 email mua và 800 email tự đăng ký\n> **Danh sách mua 50.000, giá 5 triệu đồng:** 40% địa chỉ hỏng, hộp thư đẩy phần lớn vào thư rác. Giả sử 0,5% của 30.000 người còn lại mở, tức 150 người, 1 đơn hàng.\n> **Hậu quả thêm:** nhiều người bấm báo thư rác, tên miền mất uy tín, email giao dịch của khách thật cũng vào thư rác.\n> **Danh sách 800 tự đăng ký:** 35% mở, 280 người, 5% số người nhận bấm, 40 người, 6 đơn hàng.\n> **Kết luận:** 800 thắng, và hợp pháp. Mua bán dữ liệu cá nhân là hành vi bị cấm.\n\n**Phân khúc danh sách** theo nguồn đăng ký, sản phẩm đã mua, mức độ hoạt động. Gửi cùng một email cho tất cả là cách nhanh nhất để bị hủy đăng ký.\n\n## 3. Viết email hiệu quả\n\n- **Tên người gửi** quen thuộc.\n- **Tiêu đề** ngắn, cụ thể, không viết hoa toàn bộ, không lừa (\"Đơn hàng của bạn có vấn đề\" khi chỉ muốn quảng cáo).\n- **Đoạn xem trước** bổ sung cho tiêu đề.\n- **Một mục đích, một nút.**\n- **Đọc tốt trên điện thoại.**\n- **Nút hủy đăng ký dễ thấy.** Khách không tìm được nút hủy sẽ bấm \"báo thư rác\", tệ hơn nhiều.\n\nCác nhà cung cấp hộp thư lớn như Gmail yêu cầu người gửi số lượng lớn xác thực tên miền, có hủy đăng ký một chạm và giữ tỷ lệ báo thư rác thấp.\n\n## 4. Đo lường\n\n$$\\text{Tỷ lệ mở} = \\frac{\\text{Email được mở}}{\\text{Email gửi thành công}} \\qquad CTR = \\frac{\\text{Người nhấp}}{\\text{Email gửi thành công}} \\qquad CTOR = \\frac{\\text{Người nhấp}}{\\text{Người mở}}$$\n\n**Tỷ lệ mở không còn đáng tin** như trước, vì một số ứng dụng thư tự tải ảnh thay người dùng, khiến email bị đếm là \"đã mở\". Hãy dựa nhiều hơn vào lượt nhấp và đơn hàng.\n\n> [!EXAMPLE] Ví dụ 2: Chẩn đoán hai chiến dịch\n> **Email 1:** gửi 2.000, mở 700, nhấp 14. **Email 2:** gửi 2.000, mở 300, nhấp 60.\n> **Email 1:** mở 35%, CTR 0,7%, nhấp trên số mở 2%. Tiêu đề gây tò mò, nội dung không giữ lời.\n> **Email 2:** mở 15%, CTR 3%, nhấp trên số mở 20%. Nội dung rất tốt, tiêu đề chưa hấp dẫn.\n> **Bước tiếp theo:** giữ nội dung email 2, thử hai tiêu đề mới với 200 người mỗi bên, rồi gửi bản tốt hơn cho phần còn lại.\n\n## 5. Tự động hóa\n\nChuỗi chào mừng ba email là điểm khởi đầu tốt: ngày 0 gửi món quà đã hứa, ngày 3 gửi nội dung hay nhất, ngày 7 mời mua lần đầu. **Nhắc giỏ hàng** nên gửi sau vài giờ, tối đa hai, ba lần, và chỉ với người đã đồng ý. Các công cụ phổ biến như Mailchimp có sẵn biểu mẫu, phân khúc, tự động hóa và báo cáo. Hãy kiểm tra giới hạn của gói miễn phí trước khi lập kế hoạch, vì điều khoản thay đổi thường xuyên.\n\n## Tự kiểm tra trước khi sang bài sau\n\nGửi thành công 5.000 email, 1.250 người mở, 150 người nhấp. Tính tỷ lệ mở, CTR và tỷ lệ nhấp trên số mở.\n\n*Đáp án: 25%, 3% và 12%.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i07_art2",
      "moduleId": "dig_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: e-CRM, giữ khách bằng dữ liệu và sự tử tế",
      "summary": "Triển khai e-CRM theo IDIC, phân khúc RFM, tính CLV và tuân thủ luật dữ liệu.",
      "contentText": "> Câu hỏi của bài: **khách mua ba lần rồi im lặng bốn tháng. Bạn gửi mã giảm giá hay hỏi thăm?**\n\nHọc xong bài này, bạn phân nhóm được khách hàng, tính được giá trị của họ và lập kế hoạch chăm sóc tôn trọng quyền riêng tư *(CLO2, CLO3, CLO5)*.\n\n## 1. Marketing mối quan hệ và e-CRM\n\n**Marketing mối quan hệ** chuyển trọng tâm từ một lần bán sang giá trị lâu dài. **e-CRM** dùng công nghệ và dữ liệu số để làm việc đó ở quy mô lớn. Lợi ích: hiểu khách, phục vụ đúng, giảm chi phí tìm khách mới, tăng mua lại.\n\nTiến trình triển khai:\n\n1. Thu hút khách đến website.\n2. Khuyến khích tương tác và để lại thông tin.\n3. Lưu trữ, chọn lọc dữ liệu.\n4. Giao tiếp trực tuyến và trực tiếp.\n5. Đo lường và cải thiện.\n\nPhần mềm không tạo ra quan hệ. Mua hệ thống CRM đắt tiền rồi để trống là lãng phí phổ biến nhất. Một bảng tính được cập nhật đều vẫn tốt hơn.\n\n## 2. Mô hình IDIC\n\n- **Nhận diện:** biết khách là ai ở mọi điểm tiếp xúc.\n- **Phân biệt:** theo giá trị và nhu cầu.\n- **Tương tác:** hỏi, lắng nghe, ghi nhớ.\n- **Cá nhân hóa:** điều chỉnh sản phẩm, thông điệp.\n\n## 3. Phân nhóm theo RFM\n\n**R** là lần mua gần nhất, **F** là số lần mua, **M** là tổng tiền chi. Chấm mỗi tiêu chí từ 1 đến 5.\n\n> [!EXAMPLE] Ví dụ 1: Bốn khách, bốn cách chăm sóc\n> **An** (R5, F5, M5): mua tuần trước, đã 12 lần. Mời thử sản phẩm mới, cảm ơn riêng. Không cần giảm giá.\n> **Bình** (R1, F5, M4): từng mua nhiều, im lặng 6 tháng. Gọi hoặc nhắn hỏi thăm lý do trước, ưu đãi sau.\n> **Chi** (R5, F1, M2): vừa mua lần đầu. Gửi hướng dẫn sử dụng, 3 tuần sau gợi ý món đi kèm.\n> **Dũng** (R1, F1, M1): mua một lần từ năm ngoái. Gửi một email cuối, không phản hồi thì ngừng.\n> **Nhóm đáng lo nhất là Bình.** Mất họ là mất doanh thu thật, và họ biết lý do mà bạn chưa biết.\n\nVậy câu trả lời cho câu hỏi đầu bài: hãy **hỏi thăm trước**. Nếu khách rời đi vì giao hàng trễ, mã giảm giá không giải quyết được gì.\n\n## 4. Giá trị vòng đời khách hàng\n\n$$CLV = \\text{Lãi gộp mỗi đơn} \\times \\text{Số đơn mỗi năm} \\times \\text{Số năm gắn bó}$$\n\nNhiều tài liệu tính bằng **doanh thu**. Khi dùng CLV để quyết định chi bao nhiêu cho quảng cáo, hãy dùng **lãi gộp**.\n\n> [!EXAMPLE] Ví dụ 2: Chương trình thành viên có đáng làm?\n> Cửa hàng thức ăn thú cưng có 1.000 khách, mỗi đơn lãi gộp 80 nghìn đồng, 6 đơn mỗi năm, gắn bó 2 năm.\n> **CLV hiện tại:** $80 \\times 6 \\times 2 = 960$ nghìn đồng.\n> **Chương trình thành viên** tốn 60 nghìn đồng mỗi khách mỗi năm, kỳ vọng tăng lên 7 đơn mỗi năm và gắn bó 2,5 năm.\n> **CLV mới:** $80 \\times 7 \\times 2{,}5 - 60 \\times 2{,}5 = 1\\,400 - 150 = 1\\,250$ nghìn đồng.\n> **Tăng thêm:** 290 nghìn mỗi khách, 290 triệu đồng cho 1.000 khách.\n> **Kiểm chứng:** thử với 200 khách trong 6 tháng, so với 200 khách tương tự không tham gia. Đừng tin kỳ vọng chưa kiểm tra.\n\n## 5. Lòng trung thành và khách trên mạng xã hội\n\nKhách đi từ **người lạ, khách mua, khách quen, người ủng hộ** đến **người giới thiệu**. Khách tự tạo hội nhóm riêng về sản phẩm là tài sản quý. Hãy hỗ trợ thông tin, đừng kiểm soát hay biến nhóm thành nơi quảng cáo.\n\n## 6. Dữ liệu khách hàng là trách nhiệm\n\n> [!TIP] Góc nhìn Việt Nam: vi phạm dữ liệu có thể rất đắt\n> Theo Luật Bảo vệ dữ liệu cá nhân số 91/2025/QH15, hành vi mua bán dữ liệu cá nhân có thể bị phạt tối đa 10 lần khoản thu có được từ vi phạm. Với phần lớn vi phạm khác, mức phạt tối đa là 3 tỷ đồng.\n> Với cửa hàng nhỏ, việc cần làm ngay là: biết mình đang giữ dữ liệu gì, ai được xem, xóa khi khách yêu cầu, và không gửi tệp khách hàng qua các nhóm chat.\n> Nguồn: [Thư viện Pháp luật, Luật 91/2025/QH15](https://thuvienphapluat.vn/van-ban/Bo-may-hanh-chinh/Luat-Bao-ve-du-lieu-ca-nhan-2025-so-91-2025-QH15-625628.aspx).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Đảo thứ tự IDIC.** Nhận diện, phân biệt, tương tác, cá nhân hóa.\n> **Hiểu R cao là lâu chưa mua.** R5 nghĩa là mua **gần đây**.\n> **Dùng CLV theo doanh thu** để đặt mức chi quảng cáo tối đa. Kết quả sẽ quá lạc quan.\n\n## Tự kiểm tra cuối chương\n\nKhách mua 5 đơn mỗi năm, lãi gộp 120 nghìn mỗi đơn, gắn bó 3 năm. CLV là bao nhiêu? Có nên chi 300 nghìn để có một khách như vậy?\n\n*Đáp án: CLV là 1,8 triệu đồng. Chi 300 nghìn là hợp lý nếu dòng tiền cho phép chờ đơn thứ ba để hòa vốn.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [HubSpot Academy](https://academy.hubspot.com/), khóa học miễn phí về email và CRM.\n- [eMarketing, Rob Stokes](https://open.umn.edu/opentextbooks/textbooks/emarketing-the-essential-guide-to-marketing-in-a-digital-world), phần email marketing và CRM.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i07_fc",
      "moduleId": "dig_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 7: Email Marketing & e-CRM (6 thẻ)",
      "summary": "Ghi nhớ Opt-in, Lead Magnet, Open Rate, Mô hình IDIC, Phân khúc RFM và CLV.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dig_fc07_1",
            "front": "4 bước trong mô hình e-CRM IDIC của Peppers & Rogers?",
            "back": "Identify (Nhận diện) → Differentiate (Phân loại) → Interact (Tương tác) → Customize (Cá nhân hóa)."
          },
          {
            "id": "dig_fc07_2",
            "front": "Lead Magnet trong Email Marketing là gì?",
            "back": "Món quà giá trị miễn phí (Ebook, voucher, mẫu biểu, khóa học mini) tặng khách để đổi lấy sự tự nguyện đăng ký nhận email (Opt-in)."
          },
          {
            "id": "dig_fc07_3",
            "front": "Yếu tố nào tác động mạnh nhất đến Tỷ lệ mở email (Open Rate)?",
            "back": "Tên người gửi đáng tin cậy, Dòng tiêu đề (Subject Line) hấp dẫn và Thời điểm gửi phù hợp."
          },
          {
            "id": "dig_fc07_4",
            "front": "Phân khúc khách hàng theo mô hình RFM dựa trên 3 tiêu chí nào?",
            "back": "Recency (Mới mua gần đây), Frequency (Tần suất mua), Monetary (Tổng giá trị chi tiêu)."
          },
          {
            "id": "dig_fc07_5",
            "front": "CLV (Customer Lifetime Value) đo lường điều gì?",
            "back": "Tổng giá trị doanh thu/lợi nhuận mà một khách hàng dự kiến mang lại cho doanh nghiệp trong suốt thời gian gắn bó."
          },
          {
            "id": "dig_fc07_6",
            "front": "Tại sao không được mua danh sách email có sẵn để gửi quảng cáo hàng loạt?",
            "back": "Vi phạm nguyên tắc xin phép (Permission-based), tỷ lệ báo cáo Spam cao làm hỏng uy tín tên miền gửi và vi phạm pháp luật bảo vệ dữ liệu."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i07_quiz",
      "moduleId": "dig_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 7: Email Marketing & e-CRM (7 câu • 12 phút)",
      "summary": "Kiểm tra tính Open Rate, CLV, quy trình Mailchimp và mô hình e-CRM IDIC.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "dig_q07_1",
            "type": "SINGLE_CHOICE",
            "content": "Một bản tin Mailchimp gửi thành công tới $4{,}000$ người đăng ký và có $1{,}000$ người mở email. Tỷ lệ mở (**Open Rate**) là bao nhiêu?",
            "options": [
              {
                "id": "b",
                "text": "25%"
              },
              {
                "id": "a",
                "text": "4%"
              },
              {
                "id": "c",
                "text": "40%"
              },
              {
                "id": "d",
                "text": "75%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$\\text{Open Rate} = (1{,}000 / 4{,}000) \\times 100\\% = 25\\%$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "dig_q07_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong mô hình **IDIC** của quản trị quan hệ khách hàng (e-CRM), bước **Differentiate** tập trung vào việc gì?",
            "options": [
              {
                "id": "d",
                "text": "Thiết kế logo mới cho doanh nghiệp"
              },
              {
                "id": "c",
                "text": "Xóa bỏ toàn bộ dữ liệu khách hàng cũ"
              },
              {
                "id": "a",
                "text": "Gửi cùng 1 thông điệp giống hệt nhau cho tất cả mọi người"
              },
              {
                "id": "b",
                "text": "Phân loại, phân khúc khách hàng theo giá trị đóng góp và nhu cầu khác nhau"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Differentiate phân tách khách hàng theo giá trị (VD: VIP vs mới) và nhu cầu để cá nhân hóa phù hợp.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "dig_q07_3",
            "type": "SINGLE_CHOICE",
            "content": "Một khách hàng trung bình chi $500{,}000$ VNĐ/đơn, mua 4 lần/năm và duy trì trong 2.5 năm. Giá trị vòng đời (**CLV**) theo doanh thu là:",
            "options": [
              {
                "id": "a",
                "text": "2.000.000 VNĐ"
              },
              {
                "id": "c",
                "text": "1.250.000 VNĐ"
              },
              {
                "id": "b",
                "text": "5.000.000 VNĐ"
              },
              {
                "id": "d",
                "text": "10.000.000 VNĐ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$\\text{CLV} = 500{,}000 \\times 4 \\times 2.5 = 5{,}000{,}000$ VNĐ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "dig_q07_4",
            "type": "SINGLE_CHOICE",
            "content": "Email tự động gửi tới khách hàng sau 2 giờ kể từ khi họ thêm sản phẩm vào giỏ nhưng chưa thanh toán gọi là loại email nào?",
            "options": [
              {
                "id": "b",
                "text": "Cold Email spam"
              },
              {
                "id": "c",
                "text": "Thông cáo báo chí"
              },
              {
                "id": "d",
                "text": "Báo cáo tài chính"
              },
              {
                "id": "a",
                "text": "Email nhắc giỏ hàng bỏ quên (Abandoned Cart Automation)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Abandoned Cart Email là chuỗi tự động hóa có tỷ lệ chuyển đổi cao nhất trong thương mại điện tử.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "dig_q07_5",
            "type": "SINGLE_CHOICE",
            "content": "Cơ chế **Double Opt-in** trong Mailchimp có tác dụng gì?",
            "options": [
              {
                "id": "d",
                "text": "Ẩn nút hủy đăng ký"
              },
              {
                "id": "b",
                "text": "Yêu cầu người đăng ký bấm xác nhận trong email gửi về để đảm bảo địa chỉ email thật và tự nguyện nhận tin"
              },
              {
                "id": "c",
                "text": "Nhân đôi phí sử dụng Mailchimp"
              },
              {
                "id": "a",
                "text": "Gửi mỗi bản tin 2 lần liên tiếp"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Double Opt-in giữ danh sách email cực kỳ sạch, tăng tỷ lệ mở và giảm mạnh tỷ lệ bị báo cáo Spam.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "dig_q07_6",
            "type": "SINGLE_CHOICE",
            "content": "Mục tiêu cao nhất của **e-CRM** trong Digital Marketing là gì?",
            "options": [
              {
                "id": "b",
                "text": "Xây dựng mối quan hệ bền vững, nâng cao lòng trung thành và tối đa hóa giá trị vòng đời khách hàng (CLV)"
              },
              {
                "id": "a",
                "text": "Tăng số lần gửi quảng cáo làm phiền khách hàng"
              },
              {
                "id": "d",
                "text": "Chỉ tập trung vào khách hàng mua 1 lần rồi bỏ đi"
              },
              {
                "id": "c",
                "text": "Thay thế hoàn toàn sản phẩm bằng email"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "e-CRM hướng đến duy trì sự hài lòng, mua lặp lại và biến khách hàng thành người ủng hộ thương hiệu.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "dig_q07_7",
            "type": "SINGLE_CHOICE",
            "content": "Khách từng mua 10 lần nhưng đã 7 tháng không quay lại. Hành động đầu tiên phù hợp nhất là:",
            "options": [
              {
                "id": "d",
                "text": "Coi như khách mới và gửi email chào mừng"
              },
              {
                "id": "c",
                "text": "Gửi mỗi ngày một mã giảm giá"
              },
              {
                "id": "a",
                "text": "Liên hệ hỏi thăm lý do rồi mới đưa ra đề nghị phù hợp"
              },
              {
                "id": "b",
                "text": "Xóa khỏi danh sách ngay"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đây là khách giá trị cao đang rời bỏ. Hiểu nguyên nhân giúp xử lý đúng, gửi dồn dập khuyến mãi dễ bị báo thư rác.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=dBVuBDTIS5Y",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i08_art",
      "moduleId": "dig_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.1: Từ phân tích thị trường đến mục tiêu SMART",
      "summary": "Dùng SOSTAC để phân tích hiện trạng, chọn khách hàng mục tiêu và tính mục tiêu bằng phễu ngược.",
      "contentText": "> Câu hỏi của bài: **\"tăng 50% doanh thu trong quý tới\" là mục tiêu hay ước mơ?**\n\nHọc xong bài này, bạn viết được phần đầu của kế hoạch: hiện trạng, chân dung khách hàng, mục tiêu có căn cứ *(CLO2, CLO3)*.\n\n## 1. Khung SOSTAC\n\n| Bước | Câu hỏi |\n| :--- | :--- |\n| Hiện trạng (*Situation*) | Ta đang ở đâu? |\n| Mục tiêu (*Objectives*) | Ta muốn đến đâu? |\n| Chiến lược (*Strategy*) | Đi bằng con đường nào? |\n| Chiến thuật (*Tactics*) | Dùng công cụ gì? |\n| Hành động (*Action*) | Ai làm gì, khi nào? |\n| Kiểm soát (*Control*) | Làm sao biết đúng hướng? |\n\nLỗi phổ biến nhất là bắt đầu từ chiến thuật: \"Làm TikTok đi!\". Khung này buộc bạn trả lời ba câu hỏi trước.\n\n## 2. Phân tích hiện trạng\n\n- **Thị trường:** quy mô, tốc độ tăng, mùa vụ.\n- **Khách hàng:** họ tìm gì, ở đâu, lo gì.\n- **Đối thủ:** ba đối thủ gần nhất, kênh nào họ mạnh, khách họ phàn nàn gì.\n- **Bản thân:** số liệu 6 đến 12 tháng, nhân sự, ngân sách.\n\nTóm lại bằng **SWOT**, nhưng mỗi ý phải có bằng chứng. \"Sản phẩm chất lượng cao\" là lời khen. \"Tỷ lệ mua lại 38%, cao hơn năm ngoái 6 điểm\" mới là điểm mạnh.\n\n> [!TIP] Góc nhìn Việt Nam: dùng số ngành để định cỡ thị trường\n> Theo Metric, năm 2025 trên bốn sàn lớn, doanh số ngành làm đẹp đạt 74.486,76 tỷ đồng, nhà cửa đời sống 56.656,21 tỷ và thời trang nữ 54.515,52 tỷ đồng.\n> Con số lớn dễ làm ta mơ mộng: \"chỉ cần 0,1% là có 74 tỷ\". Nhưng 0,1% đó đang thuộc về ai, và vì sao họ phải nhường cho bạn? Dùng số ngành để biết sân chơi, đừng dùng để đặt chỉ tiêu.\n> Nguồn: [Metric trên Brands Vietnam, 01/2026](https://www.brandsvietnam.com/congdong/topic/thi-truong-tmdt-viet-nam-nam-2025-nhung-chuyen-dich-dang-chu).\n\n## 3. Chân dung khách hàng\n\n**Buyer persona** là mô tả một khách hàng tiêu biểu, **dựa trên dữ liệu**: đơn hàng, phỏng vấn, đánh giá. Một chân dung tốt giúp bạn trả lời \"có nên đăng bài này không?\".\n\n> [!EXAMPLE] Ví dụ 1: Chân dung từ dữ liệu, không từ tưởng tượng\n> Cửa hàng bán hộp cơm giữ nhiệt phỏng vấn 12 khách và xem 300 đơn.\n> **Dữ liệu:** 68% đơn đặt từ 21 giờ đến 23 giờ; 9 trên 12 người mang cơm vì muốn tiết kiệm; nỗi lo lớn nhất là đổ canh trong túi.\n> **Chân dung:** Hương, 29 tuổi, nhân viên văn phòng, chuẩn bị cơm tối hôm trước, đi xe máy, từng bị đổ canh ướt laptop.\n> **Hàm ý:** đăng bài lúc 21 giờ, quay video lắc hộp đầy canh, tiêu đề \"Đi xe máy 10 km không đổ một giọt\".\n> **So với chân dung tưởng tượng** (\"nữ 18 đến 45, yêu nấu ăn\"): không gợi ra được hành động nào.\n\n## 4. Mục tiêu SMART và phễu ngược\n\nMục tiêu cần **cụ thể, đo được, khả thi, phù hợp, có thời hạn**. \"Khả thi\" phải kiểm tra bằng phép tính.\n\n> [!EXAMPLE] Ví dụ 2: Kiểm tra mục tiêu tăng 50% doanh thu\n> Doanh thu quý hiện tại 600 triệu đồng, đơn trung bình 300 nghìn, tức 2.000 đơn. Mục tiêu 900 triệu cần 3.000 đơn, thêm 1.000 đơn.\n> **Tỷ lệ chuyển đổi 2%:** cần thêm 50.000 lượt truy cập.\n> **Chi phí mỗi lượt 3.500 đồng:** cần 175 triệu đồng quảng cáo.\n> **Lãi gộp thêm:** $1\\,000 \\times 120 = 120$ triệu đồng. Lỗ 55 triệu.\n> **Phương án khả thi hơn:** tăng tỷ lệ chuyển đổi lên 2,4% trên 100.000 lượt truy cập sẵn có (thêm 400 đơn), nâng đơn trung bình lên 330 nghìn.\n> **Doanh thu mới:** $2\\,400 \\times 330 = 792$ triệu đồng, tăng 32%, gần như không tăng quảng cáo.\n> **Mục tiêu viết lại:** \"Tăng doanh thu website từ 600 lên 790 triệu đồng trong quý 3, bằng cách nâng tỷ lệ chuyển đổi từ 2% lên 2,4% và giá trị đơn từ 300 lên 330 nghìn đồng.\"\n\nNhư vậy \"tăng 50%\" chỉ là ước mơ cho đến khi bạn tính ngược từng bước.\n\n## Tự kiểm tra trước khi sang bài sau\n\nCần 150 đơn, tỷ lệ chuyển đổi 3%, mỗi lượt truy cập 4 nghìn đồng. Cần bao nhiêu lượt và bao nhiêu tiền?\n\n*Đáp án: 5.000 lượt, 20 triệu đồng.*",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i08_art2",
      "moduleId": "dig_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.2: Từ ý tưởng đến lịch, ngân sách và kiểm soát",
      "summary": "Sáng tạo ý tưởng lớn, phân bổ ngân sách, lập lịch triển khai và đặt quy tắc điều chỉnh.",
      "contentText": "> Câu hỏi của bài: **kế hoạch đẹp 40 trang nhưng tuần thứ hai không ai mở ra nữa. Thiếu điều gì?**\n\nHọc xong bài này, bạn hoàn thiện được kế hoạch SOSTAC có người chịu trách nhiệm, mốc thời gian và quy tắc ra quyết định *(CLO2, CLO3, CLO4, CLO5)*.\n\n## 1. Chiến lược và ý tưởng lớn\n\n**Chiến lược** trả lời: phục vụ ai, định vị thế nào, nhấn vào giai đoạn nào của hành trình. **Chiến thuật** là công cụ cụ thể. \"Tập trung vào nhân viên văn phòng mang cơm, thắng bằng chuyện không đổ canh\" là chiến lược. \"Chạy quảng cáo Facebook\" là chiến thuật.\n\n**Ý tưởng lớn** nối một sự thật về khách với lợi ích của sản phẩm, đủ rộng để làm nhiều nội dung. Phép thử: ý tưởng có sống được ở video, email, trang web và lời nói của nhân viên bán hàng không? Có đúng với thương hiệu của ta hơn là với đối thủ không?\n\n> [!EXAMPLE] Ví dụ 1: Từ sự thật đến ý tưởng\n> **Sự thật:** người mang cơm đi làm tự hào vì tiết kiệm nhưng ngại mở hộp cơm lộn xộn trước đồng nghiệp.\n> **Lợi ích:** hộp chia ngăn, kín canh.\n> **Ý tưởng lớn:** \"Bữa trưa đáng khoe\".\n> **Video ngắn:** mở hộp cơm lúc 12 giờ ở nhiều văn phòng.\n> **Bài viết:** 5 thực đơn 30 nghìn đồng một ngày.\n> **Email:** thực đơn mỗi tối Chủ nhật.\n> **Hoạt động:** khách gửi ảnh, chọn ba hộp cơm mỗi tuần, có xin phép đăng lại.\n\n## 2. Phân bổ ngân sách\n\nMột cách chia hay dùng: khoảng 70% cho kênh đã chứng minh hiệu quả, 20% mở rộng, 10% thử nghiệm. Doanh nghiệp mới chưa có gì \"đã chứng minh\" thì cần nhiều hơn cho thử nghiệm.\n\n> [!EXAMPLE] Ví dụ 2: Phân bổ 60 triệu đồng cho ba tháng\n> **Quảng cáo Facebook:** 27 triệu, CPA dự kiến 90 nghìn, 300 đơn.\n> **Quảng cáo tìm kiếm:** 12 triệu, CPA 80 nghìn, 150 đơn.\n> **Nội dung và ảnh:** 12 triệu, dùng chung cho mọi kênh.\n> **Email:** 3 triệu, dự kiến 90 đơn từ khách cũ.\n> **Thử nghiệm:** 6 triệu cho hợp tác người sáng tạo nhỏ, dự kiến 30 đơn, chưa chắc chắn.\n> **Tổng:** 570 đơn, chi phí bình quân khoảng 105 nghìn đồng.\n> **So với lãi gộp 130 nghìn mỗi đơn:** dự kiến lãi khoảng 14 triệu, chưa tính khách mua lại. Biên an toàn mỏng, nên theo dõi từng tuần.\n> **Kịch bản xấu:** nếu CPA cao hơn 25%, còn khoảng 456 đơn, lãi gộp 59,3 triệu, gần như hòa vốn.\n\n## 3. Hành động: ai, việc gì, khi nào\n\nĐây là điều kế hoạch 40 trang thường thiếu. Mỗi việc cần **một** người chịu trách nhiệm, một ngày xong và một kết quả kiểm tra được.\n\n| Tuần | Việc | Người phụ trách | Kết quả |\n| :--- | :--- | :--- | :--- |\n| 1 | Cài đo lường, thử đặt hàng | An | Thấy sự kiện mua hàng trong báo cáo |\n| 1–2 | Chụp ảnh, quay 6 video | Bình | Tệp hoàn chỉnh |\n| 2 | Sửa trang sản phẩm | An | Tải dưới 3 giây |\n| 3 | Chạy quảng cáo thử | Chi | 3 mẫu, mỗi mẫu 1 triệu |\n| 4 | Đánh giá, chọn mẫu | Cả nhóm | Biên bản quyết định |\n\nLuôn để **đo lường** và **trang đích** xong trước khi chạy quảng cáo.\n\n## 4. Kiểm soát\n\nChọn ít chỉ số nhưng gắn với mục tiêu. Đặt **quy tắc quyết định trước** khi thấy số liệu để tránh tự bào chữa:\n\n- CPA vượt 130 nghìn sau khi chi 2 triệu: tắt mẫu đó.\n- CPA dưới 80 nghìn trong 7 ngày: tăng 20% ngân sách.\n- Tỷ lệ chuyển đổi trang dưới 1,5%: dừng tăng tiền, sửa trang.\n\nHọp 30 phút mỗi tuần với ba câu hỏi: số liệu nói gì, vì sao, tuần tới đổi gì.\n\n## 5. Làm việc nhóm và trách nhiệm\n\nTrong bài tập nhóm, hãy ghi rõ ai làm phần nào ngay từ đầu. Không sửa số liệu cho đẹp khi báo cáo. Một chiến dịch không đạt nhưng được phân tích trung thực có giá trị học tập hơn một kết quả đẹp không giải thích được.\n\n> [!WARNING] Lỗi hay gặp khi làm bài\n> **Nhầm chiến lược với chiến thuật.** Tên công cụ là chiến thuật.\n> **Tám kênh với 10 triệu đồng.** Tiền chia mỏng, không kênh nào đủ dữ liệu.\n> **Mục tiêu không nối với ngân sách.** Phải tính được từ tiền ra lượt truy cập, ra đơn hàng.\n\n## Tự kiểm tra cuối chương\n\n\"Tổ chức hai buổi livestream mỗi tuần lúc 20 giờ, do Chi phụ trách\" thuộc bước nào của SOSTAC?\n\n*Đáp án: hành động, vì đã có tần suất, thời gian và người phụ trách. Việc chọn livestream làm công cụ thuộc bước chiến thuật.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [eMarketing, Rob Stokes](https://open.umn.edu/opentextbooks/textbooks/emarketing-the-essential-guide-to-marketing-in-a-digital-world), phần chiến lược marketing số.\n- [OpenStax Principles of Marketing](https://openstax.org/details/books/principles-marketing), phần lập kế hoạch marketing.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i08_fc",
      "moduleId": "dig_m08",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 8: Lập Kế hoạch Digital Marketing (6 thẻ)",
      "summary": "Ghi nhớ 6 bước SOSTAC, SMART, Buyer Persona, STP, A/B Testing và tính ngân sách phễu ngược.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dig_fc08_1",
            "front": "6 thành phần của khung lập kế hoạch SOSTAC (PR Smith)?",
            "back": "Situation (Hiện trạng), Objectives (Mục tiêu), Strategy (Chiến lược), Tactics (Chiến thuật), Action (Hành động), Control (Kiểm soát)."
          },
          {
            "id": "dig_fc08_2",
            "front": "5 tiêu chí của Mục tiêu SMART?",
            "back": "Specific (Cụ thể), Measurable (Đo lường được), Achievable (Khả thi), Relevant (Liên quan), Time-bound (Có thời hạn)."
          },
          {
            "id": "dig_fc08_3",
            "front": "Buyer Persona (Chân dung khách hàng mục tiêu) là gì?",
            "back": "Bản mô tả chi tiết khách hàng lý tưởng dựa trên dữ liệu thực về nhân khẩu học, hành vi số, nỗi đau (pain points) và động cơ mua hàng."
          },
          {
            "id": "dig_fc08_4",
            "front": "A/B Testing trong Digital Marketing là gì?",
            "back": "Thử nghiệm song song 2 phiên bản (A và B) chỉ khác nhau 1 yếu tố (tiêu đề, ảnh, nút CTA) trên cùng tập khách hàng để chọn bản có hiệu suất cao hơn."
          },
          {
            "id": "dig_fc08_5",
            "front": "Tính ngân sách theo phễu ngược (Reverse Funnel) bắt đầu từ chỉ số nào?",
            "back": "Bắt đầu từ Mục tiêu Doanh thu/Đơn hàng → chia cho CR ra số Clicks cần thiết → nhân với CPC dự kiến ra Ngân sách."
          },
          {
            "id": "dig_fc08_6",
            "front": "Phân biệt Strategy (Chiến lược) và Tactics (Chiến thuật) trong SOSTAC?",
            "back": "Strategy là định hướng tổng thể (nhắm ai, định vị gì, thông điệp lớn); Tactics là các công cụ triển khai cụ thể (SEO, Google Ads, TikTok, Email)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i08_quiz",
      "moduleId": "dig_m08",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 8: Hoạch định Kế hoạch Digital Marketing (7 câu • 12 phút)",
      "summary": "Kiểm tra khung SOSTAC, mục tiêu SMART, Buyer Persona và tính dự báo ngân sách chiến dịch.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "dig_q08_1",
            "type": "SINGLE_CHOICE",
            "content": "Mục tiêu nào sau đây đáp ứng ĐẦY ĐỦ tiêu chuẩn **SMART**?",
            "options": [
              {
                "id": "c",
                "text": "Xây dựng Fanpage đẹp và chuyên nghiệp hơn đối thủ"
              },
              {
                "id": "b",
                "text": "Tăng lượng truy cập tự nhiên (Organic Traffic) vào website thêm 30% (từ 5.000 lên 6.500 lượt/tháng) trong vòng 3 tháng tới"
              },
              {
                "id": "d",
                "text": "Chạy quảng cáo trên mọi nền tảng mạng xã hội"
              },
              {
                "id": "a",
                "text": "Tăng doanh số bán hàng online thật nhiều trong thời gian tới"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đáp án B có đủ: Cụ thể (Organic Traffic), Đo lường (+30%, 5.000→6.500), Khả thi, Phù hợp và Có thời hạn (3 tháng).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "dig_q08_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong khung lập kế hoạch **SOSTAC**, việc chọn sử dụng SEO, Google Ads, Facebook Reels và Mailchimp thuộc bước nào?",
            "options": [
              {
                "id": "c",
                "text": "Control (Kiểm soát)"
              },
              {
                "id": "a",
                "text": "Situation (Hiện trạng)"
              },
              {
                "id": "d",
                "text": "Objectives (Mục tiêu)"
              },
              {
                "id": "b",
                "text": "Tactics (Chiến thuật & công cụ triển khai)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Các kênh và công cụ chi tiết nằm ở bước Tactics (Chiến thuật).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "dig_q08_3",
            "type": "SINGLE_CHOICE",
            "content": "Doanh nghiệp đặt mục tiêu 200 khách hàng điền form đăng ký với $\\text{CR} = 4\\%$ và $\\text{CPC} = 5{,}000$ VNĐ. Cần bao nhiêu lượt nhấp và ngân sách dự kiến là bao nhiêu?",
            "options": [
              {
                "id": "b",
                "text": "800 lượt nhấp — 4.000.000 VNĐ"
              },
              {
                "id": "c",
                "text": "2.000 lượt nhấp — 10.000.000 VNĐ"
              },
              {
                "id": "a",
                "text": "5.000 lượt nhấp — 25.000.000 VNĐ"
              },
              {
                "id": "d",
                "text": "10.000 lượt nhấp — 50.000.000 VNĐ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Số nhấp $= 200 / 0.04 = 5{,}000$; Ngân sách $= 5{,}000 \\times 5{,}000 = 25{,}000{,}000$ VNĐ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "dig_q08_4",
            "type": "SINGLE_CHOICE",
            "content": "Nguyên tắc vàng khi tiến hành **A/B Testing** trên Landing Page hoặc mẫu quảng cáo là gì?",
            "options": [
              {
                "id": "b",
                "text": "Chỉ thay đổi 1 biến số duy nhất tại một thời điểm để xác định chính xác nguyên nhân tạo ra khác biệt hiệu suất"
              },
              {
                "id": "d",
                "text": "Chạy bản A vào mùa hè và bản B vào mùa đông"
              },
              {
                "id": "c",
                "text": "Chỉ thử nghiệm trên 3 người xem"
              },
              {
                "id": "a",
                "text": "Thay đổi đồng thời 10 yếu tố khác nhau giữa bản A và bản B"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "A/B Testing khoa học chỉ thay đổi 1 yếu tố trên 2 mẫu chạy song song để loại trừ nhiễu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "dig_q08_5",
            "type": "SINGLE_CHOICE",
            "content": "Chữ **C (Control)** trong khung **SOSTAC** chịu trách nhiệm về nội dung nào?",
            "options": [
              {
                "id": "b",
                "text": "Theo dõi KPI, phân tích dữ liệu đo lường (GA4, Ads) và điều chỉnh chiến dịch kịp thời"
              },
              {
                "id": "d",
                "text": "Mua tên miền website"
              },
              {
                "id": "a",
                "text": "Thiết kế logo thương hiệu"
              },
              {
                "id": "c",
                "text": "Viết nội dung bài blog đầu tiên"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Control thiết lập hệ thống đo lường, tần suất báo cáo KPI và cơ chế tối ưu liên tục.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "dig_q08_6",
            "type": "SINGLE_CHOICE",
            "content": "Xây dựng **Buyer Persona** nên dựa chủ yếu vào nguồn nào để chính xác nhất?",
            "options": [
              {
                "id": "c",
                "text": "Sao chép chân dung khách hàng của một ngành hoàn toàn khác"
              },
              {
                "id": "b",
                "text": "Dữ liệu khách hàng thực tế, khảo sát, phỏng vấn và phân tích từ GA4/Social Insights"
              },
              {
                "id": "a",
                "text": "Cảm tính chủ quan của đội ngũ marketing"
              },
              {
                "id": "d",
                "text": "Chỉ cần biết độ tuổi mà không cần biết nỗi đau (pain points)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Buyer Persona chuẩn phải được xây dựng từ dữ liệu thực và insight khách hàng thật.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "dig_q08_7",
            "type": "SINGLE_CHOICE",
            "content": "Kế hoạch 30 triệu đồng, dự kiến CPA 100 nghìn, lãi gộp mỗi đơn 130 nghìn. Nếu CPA thực tế là 150 nghìn thì kết quả là:",
            "options": [
              {
                "id": "b",
                "text": "300 đơn, lãi 9 triệu đồng"
              },
              {
                "id": "c",
                "text": "200 đơn, lãi 26 triệu đồng"
              },
              {
                "id": "a",
                "text": "200 đơn, lãi gộp 26 triệu, lỗ 4 triệu đồng"
              },
              {
                "id": "d",
                "text": "450 đơn, lãi 28,5 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "30 triệu / 150 nghìn = 200 đơn, lãi gộp 200 × 130 nghìn = 26 triệu, thấp hơn chi phí 30 triệu. Kế hoạch cần kịch bản xấu như vậy.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i08_assign",
      "moduleId": "dig_m08",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Thuyết trình Nhóm (20%): Kế hoạch Chiến dịch Digital Marketing (SOSTAC)",
      "summary": "Nộp link Slide thuyết trình Kế hoạch Digital Marketing (Google Slides / Canva) chấm theo đúng Rubric Thuyết trình của Đề cương 078220.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung và lập luận phải do bạn viết. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu Bài tập Thuyết trình Nhóm (20% Tổng điểm • Đóng góp CLO2, CLO3, CLO5)\n- **Nhiệm vụ**: Xây dựng và thuyết trình **Kế hoạch Digital Marketing 3 tháng** theo khung **SOSTAC** cho một doanh nghiệp hoặc dự án khởi nghiệp số.\n- **Nội dung bắt buộc**:\n  1. Phân tích hiện trạng (SWOT, đối thủ) & **Buyer Persona** chi tiết.\n  2. Mục tiêu **SMART** và thông điệp chủ đạo (*Big Idea*).\n  3. Chiến thuật phối hợp kênh (Website, SEO, Content, Social, Google/Facebook Ads, Email) + Bảng phân bổ ngân sách & dự báo KPI.\n- **Hình thức nộp**: Dán link Google Slides / Canva (chế độ công khai xem).",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Hình thức trình bày thuyết trình (Font chữ, màu sắc, kết cấu logic, bảng biểu)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Slide chuyên nghiệp, trực quan hóa tốt phễu chuyển đổi và ngân sách."
          },
          {
            "criterion": "Nội dung trình bày (Số liệu cập nhật, nhận định riêng, kế hoạch SOSTAC chặt chẽ)",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Mục tiêu SMART rõ ràng, chiến thuật kênh hợp lý và khả thi."
          },
          {
            "criterion": "Hỗ trợ kỹ thuật (PowerPoint/Canva, mockup quảng cáo, demo trang đích)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Phối hợp ấn tượng các mẫu trực quan minh họa chiến dịch."
          },
          {
            "criterion": "Kỹ năng thuyết trình & Tương tác (Rành mạch, trả lời phản biện, phối hợp nhóm)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Thuyết phục, phân bổ thời gian hợp lý, bảo vệ tốt bài toán KPI."
          },
          {
            "criterion": "Thời gian trình bày",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đảm bảo đúng thời lượng quy định."
          }
        ]
      },
      "estimatedMinutes": 45,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=-Y-RQtYLpHM",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i09_art",
      "moduleId": "dig_m09",
      "itemType": "ARTICLE",
      "title": "Bài 9.1: Đo lường đa kênh với GA4 và UTM",
      "summary": "Hiểu dữ liệu theo sự kiện, gắn UTM đúng cách, đọc báo cáo và hạn chế của việc ghi công.",
      "contentText": "> Câu hỏi của bài: **khách xem video trên TikTok, tìm tên bạn trên Google, rồi mua từ email. Kênh nào được ghi công?**\n\nHọc xong bài này, bạn gắn được đường dẫn theo dõi, đọc được báo cáo nguồn truy cập và giải thích được vì sao các nền tảng cho số khác nhau *(CLO3, CLO4)*.\n\n## 1. GA4 ghi nhận sự kiện\n\n**Google Analytics 4** coi mọi hành động là một **sự kiện**: xem trang, cuộn trang, nhấp, gửi biểu mẫu, mua hàng. Sự kiện quan trọng với kinh doanh được đánh dấu là **sự kiện chính** (*key event*).\n\nBốn việc cần làm sau khi cài đặt:\n\n1. Kiểm tra dữ liệu bằng báo cáo thời gian thực.\n2. Đánh dấu sự kiện chính, như gửi biểu mẫu, mua hàng.\n3. Loại lượt truy cập của chính nhóm mình.\n4. Liên kết với Google Ads và Search Console.\n\nCài mã trên WordPress có thể dùng plugin chính thức Site Kit của Google. Chỉ cài **một** cách. Cài hai lần sẽ đếm gấp đôi.\n\n## 2. Thẻ UTM\n\nUTM là phần gắn sau đường dẫn để cho biết khách đến từ đâu:\n\n- `utm_source`: nguồn, như `facebook`, `mailchimp`.\n- `utm_medium`: loại kênh, như `social`, `email`, `cpc`.\n- `utm_campaign`: tên chiến dịch.\n\n> [!EXAMPLE] Ví dụ 1: Đặt tên lộn xộn làm hỏng báo cáo\n> Ba bạn trong nhóm gắn thẻ cho cùng một chiến dịch: `Facebook`, `facebook`, `fb`.\n> **Kết quả:** báo cáo hiện ba dòng riêng, vì hệ thống phân biệt chữ hoa, chữ thường.\n> **Quy ước của nhóm:** chữ thường, không dấu, nối bằng gạch dưới. Có một bảng tính chung ghi mọi đường dẫn.\n> **Đường dẫn đúng:** `https://tiemhoa.vn/khai-truong?utm_source=facebook&utm_medium=social&utm_campaign=khai_truong_t3`\n> **Không gắn UTM cho đường dẫn nội bộ** giữa các trang của mình, vì sẽ làm mất nguồn gốc ban đầu.\n> **Không đưa thông tin cá nhân** như email, số điện thoại vào đường dẫn.\n\n## 3. Đọc báo cáo nguồn truy cập\n\n> [!EXAMPLE] Ví dụ 2: Kênh nào đáng đầu tư thêm?\n> Một tháng của cửa hàng, lãi gộp 150 nghìn đồng mỗi đơn.\n> **Mạng xã hội trả tiền:** 6.000 phiên, 60 đơn, chi 9 triệu. CPA 150 nghìn, hòa vốn.\n> **Tìm kiếm tự nhiên:** 2.500 phiên, 75 đơn, chi 3 triệu cho nội dung. CPA 40 nghìn.\n> **Email:** 800 phiên, 48 đơn, chi 0,6 triệu. CPA 12,5 nghìn.\n> **Tỷ lệ chuyển đổi:** 1%, 3% và 6%.\n> **Kết luận vội:** dồn hết tiền vào email. **Sai**, vì danh sách email chỉ có chừng đó người, và những người đó ban đầu đến từ mạng xã hội.\n> **Kết luận tốt hơn:** giữ mạng xã hội ở mức hòa vốn để có người mới, dùng nội dung mời họ đăng ký email, đầu tư thêm bài viết.\n\n## 4. Ai được ghi công?\n\n**Ghi công** (*attribution*) là cách chia công cho các điểm tiếp xúc trước khi mua. Kiểu **lần nhấp cuối** dồn hết công cho kênh cuối cùng, trong ví dụ đầu bài là email. Kiểu **dựa trên dữ liệu** chia công theo mô hình thống kê. Không có cách nào hoàn hảo.\n\nVì sao số liệu các nơi khác nhau:\n\n- Facebook tính cả người chỉ **xem** quảng cáo rồi mua sau, GA4 chủ yếu tính theo nhấp.\n- Khách từ chối cookie, đổi thiết bị.\n- Múi giờ và thời điểm ghi nhận khác nhau.\n\nCách xử lý thực tế: dùng **số đơn trong hệ thống bán hàng** làm chuẩn, dùng GA4 để so sánh các kênh với nhau, dùng số của nền tảng để tối ưu bên trong nền tảng đó.\n\n> [!TIP] Góc nhìn Việt Nam: cùng một nguồn, số liệu vẫn có thể giảm\n> DataReportal ghi nhận lượng tiếp cận quảng cáo của Facebook tại Việt Nam là 79,0 triệu tài khoản trong báo cáo tháng 10/2025, và 77,6 triệu trong báo cáo tháng 10/2026.\n> Có phải Facebook đang mất người dùng? Chưa chắc. Con số này do nền tảng ước tính, có thể thay đổi vì dọn tài khoản giả hoặc đổi cách tính. Khi một chỉ số thay đổi, câu hỏi đầu tiên luôn là: **cách đo có thay đổi không?**\n> Nguồn: DataReportal, [Digital 2026](https://datareportal.com/reports/digital-2026-vietnam) và [Digital 2027](https://datareportal.com/reports/digital-2027-vietnam).\n\n## Tự kiểm tra trước khi sang bài sau\n\nNhóm đăng đường dẫn không gắn UTM trong một tệp PDF. Lượt truy cập sẽ thường được ghi vào kênh nào?\n\n*Đáp án: truy cập trực tiếp (Direct), vì hệ thống không biết nguồn.*",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i09_art2",
      "moduleId": "dig_m09",
      "itemType": "ARTICLE",
      "title": "Bài 9.2: Chạy dự án 30 bước và viết báo cáo cuối kỳ",
      "summary": "Tổ chức dự án đa kênh theo năm giai đoạn, thu thập minh chứng và viết phần phân tích có chiều sâu.",
      "contentText": "> Câu hỏi của bài: **website của nhóm chỉ có 90 lượt truy cập và 1 đơn hàng. Có thể được điểm cao không?**\n\nHọc xong bài này, bạn tổ chức được dự án cuối kỳ, có đủ minh chứng và viết được phân tích trung thực *(CLO2, CLO3, CLO4, CLO5)*.\n\n## 1. Năm giai đoạn của dự án\n\n| Giai đoạn | Bước | Kết quả cần có |\n| :--- | :--- | :--- |\n| Website và blog | 1–2 | 5 trang, 3 bài gốc từ 300 từ |\n| Đo lường và SEO | 3–6 | GA4 chạy, từ 3 từ khóa, bài đã tối ưu |\n| Quảng cáo tìm kiếm | 7–9 | 1 chiến dịch, có liên kết GA4 |\n| Mạng xã hội | 10–21 | Trang có 15 bài, tham gia nhóm |\n| Email | 22–30 | Biểu mẫu, danh sách, bản tin, báo cáo |\n\nThứ tự này có lý do: **đo lường phải có trước lưu lượng**. Dữ liệu của tuần không cài GA4 sẽ mất vĩnh viễn.\n\n> [!EXAMPLE] Ví dụ 1: Chia việc cho nhóm bốn người trong sáu tuần\n> **Tuần 1:** cả nhóm chọn chủ đề và khách mục tiêu. An dựng website, Bình đăng ký GA4, Search Console.\n> **Tuần 2:** Chi và Dũng viết 3 bài. An tạo trang liên hệ có biểu mẫu email.\n> **Tuần 3:** Bình tối ưu SEO, chạy quảng cáo tìm kiếm nhỏ. Chi tạo trang Facebook, lên lịch 15 bài.\n> **Tuần 4 và 5:** đăng bài, tham gia ba nhóm, thu email, gửi bản tin.\n> **Tuần 6:** đọc số liệu, viết báo cáo, tập thuyết trình.\n> **Đường găng:** website trễ một tuần thì mọi việc sau đều trễ. Hãy dựng bản đơn giản trước, làm đẹp sau.\n\n**Về quảng cáo:** kiểm tra chính sách và mức chi tối thiểu trước khi chạy, đặt **giới hạn ngân sách** và ngày kết thúc. Thống nhất ai trả tiền. Nếu nhóm không thể chi tiền, hỏi giảng viên về phương án thiết lập chiến dịch mà không kích hoạt.\n\n## 2. Tham gia cộng đồng mà không làm phiền\n\nTrước khi đăng trong một nhóm: đọc quy định, trả lời vài câu hỏi của người khác, rồi mới chia sẻ bài viết của mình khi thực sự liên quan. Rải cùng một đường dẫn vào mười nhóm là thư rác, sẽ bị xóa và ảnh hưởng đến hình ảnh dự án.\n\n## 3. Minh chứng\n\n- Đường dẫn công khai và ảnh chụp có **ngày tháng**.\n- Bảng ghi UTM.\n- Tệp số liệu xuất từ GA4, Meta, công cụ email.\n- **Che thông tin cá nhân** của khách và người đăng ký trong ảnh chụp.\n- Nhật ký quyết định: ngày nào đổi gì, vì sao.\n\n## 4. Viết phần phân tích\n\nBáo cáo yếu **mô tả**: \"Bài 3 có 40 lượt thích\". Báo cáo mạnh đi qua bốn câu hỏi: **điều gì xảy ra, vì sao, bằng chứng nào, lần sau làm gì**.\n\n> [!EXAMPLE] Ví dụ 2: Phân tích một kết quả nhỏ cho ra điều lớn\n> Nhóm có 90 lượt truy cập, 12 đăng ký email, 1 đơn hàng.\n> **Theo kênh:** nhóm Facebook về cây cảnh 38 lượt, 9 đăng ký. Trang cá nhân 40 lượt, 1 đăng ký. Tìm kiếm 12 lượt, 2 đăng ký.\n> **Tỷ lệ đăng ký:** 23,7%; 2,5%; 16,7%.\n> **Diễn giải:** bạn bè vào vì ủng hộ, không có nhu cầu. Người trong nhóm cây cảnh thật sự quan tâm.\n> **Giới hạn:** mẫu rất nhỏ. Hai đăng ký từ tìm kiếm có thể là ngẫu nhiên. Nhóm nói rõ điều này trong báo cáo.\n> **Đề xuất:** viết thêm bài trả lời câu hỏi hay gặp trong nhóm, đo thêm 4 tuần, mục tiêu 100 lượt từ nguồn này.\n\nĐó là câu trả lời cho câu hỏi đầu bài: **có**. Dự án được chấm ở mức độ đầy đủ, lập luận và bài học, không phải ở doanh thu. Ngược lại, số đẹp do nhờ bạn bè nhấp hoặc mua tương tác ảo sẽ lộ ra trong dữ liệu: thời gian ở lại trang bằng 0, truy cập dồn vào vài phút.\n\n## 5. Kết luận, đạo đức và những bước tiếp theo\n\nTrước khi nộp, kiểm tra: ảnh có quyền sử dụng, nguồn được dẫn, phần nào dùng AI được khai báo, có trang chính sách bảo mật, người nhận bản tin đều đã đồng ý. Sau môn học, nếu không tiếp tục dự án, hãy **xóa dữ liệu** người đăng ký và thông báo cho họ.\n\n> [!WARNING] Lỗi hay gặp khi làm dự án\n> **Cài GA4 vào tuần cuối.** Không có dữ liệu để phân tích.\n> **Chụp màn hình thay cho phân tích.** Hình là minh chứng, lập luận mới có điểm.\n> **Kết luận chắc chắn từ mẫu nhỏ.** Hãy ghi \"gợi ý\", \"cần kiểm chứng thêm\".\n\n## Tự kiểm tra cuối chương\n\nNhóm thấy 60 lượt truy cập trong 3 phút từ cùng một thành phố, thời gian ở lại 0 giây. Nên xử lý thế nào trong báo cáo?\n\n*Đáp án: nêu rõ đây là lưu lượng bất thường, tách khỏi phân tích, và tìm nguyên nhân như robot hoặc chính nhóm thử trang.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Google Skillshop](https://skillshop.withgoogle.com/), khóa học miễn phí về Google Analytics.\n- [Google Search Central](https://developers.google.com/search/docs/fundamentals/seo-starter-guide), hướng dẫn SEO.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i09_fc",
      "moduleId": "dig_m09",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 9: Dự án Đa kênh & Google Analytics 4 (6 thẻ)",
      "summary": "Khắc sâu mô hình sự kiện GA4, Key Events, 3 tham số UTM cốt lõi, Traffic Acquisition và Engagement Rate GA4.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dig_fc09_1",
            "front": "Mô hình dữ liệu cốt lõi của Google Analytics 4 (GA4) là gì?",
            "back": "Mô hình hướng Sự kiện (Event-based) — mọi hành động từ xem trang, cuộn trang đến mua hàng đều là một Event kèm tham số."
          },
          {
            "id": "dig_fc09_2",
            "front": "3 tham số UTM cơ bản bắt buộc để phân biệt nguồn truy cập trong GA4?",
            "back": "utm_source (nguồn: facebook/mailchimp), utm_medium (kênh: social/email/cpc), utm_campaign (tên chiến dịch)."
          },
          {
            "id": "dig_fc09_3",
            "front": "Key Events (trước đây gọi là Conversions) trong GA4 dùng để làm gì?",
            "back": "Đánh dấu các sự kiện quan trọng nhất gắn với mục tiêu kinh doanh (điền form, đăng ký email, đặt hàng thành công)."
          },
          {
            "id": "dig_fc09_4",
            "front": "Báo cáo \"Traffic Acquisition\" trong GA4 cho biết điều gì?",
            "back": "Cho biết các phiên truy cập (Sessions) và chuyển đổi đến từ kênh nào (Organic Search, Paid Search, Organic Social, Email, Direct)."
          },
          {
            "id": "dig_fc09_5",
            "front": "Tại sao cần liên kết tài khoản Google Ads với Google Analytics 4?",
            "back": "Để đồng bộ dữ liệu hành vi sau nhấp chuột, nhập Key Events từ GA4 sang Google Ads tối ưu giá thầu và tạo tệp đối tượng Remarketing."
          },
          {
            "id": "dig_fc09_6",
            "front": "Trong dự án 30 bước của Đề cương 078220, Website WordPress cần tối thiểu bao nhiêu trang và bài blog?",
            "back": "Tối thiểu 5 trang (Trang chủ, Giới thiệu, Sản phẩm/Dịch vụ, Blog, Liên hệ có form Mailchimp) và ít nhất 3 bài blog gốc (≥ 300 từ/bài)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i09_quiz",
      "moduleId": "dig_m09",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 9: Đo lường đa kênh và dự án tích hợp (6 câu • 10 phút)",
      "summary": "Kiểm tra GA4, UTM, ghi công và cách phân tích dự án.",
      "contentText": "",
      "config": {
        "questions": [
          {
            "id": "dig_q09_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong ba thẻ dưới đây, thẻ nào ghi loại kênh như email, social, cpc?",
            "options": [
              {
                "id": "b",
                "text": "utm_source"
              },
              {
                "id": "c",
                "text": "utm_campaign"
              },
              {
                "id": "d",
                "text": "utm_page"
              },
              {
                "id": "a",
                "text": "utm_medium"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "utm_source ghi nguồn cụ thể như facebook, utm_medium ghi loại kênh, utm_campaign ghi tên chiến dịch. utm_page không phải thẻ chuẩn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "dig_q09_2",
            "type": "SINGLE_CHOICE",
            "content": "Facebook báo 80 đơn, hệ thống bán hàng chỉ ghi 55 đơn từ quảng cáo Facebook. Giải thích hợp lý nhất là:",
            "options": [
              {
                "id": "b",
                "text": "Hệ thống bán hàng chắc chắn bị lỗi"
              },
              {
                "id": "c",
                "text": "25 khách đã không trả tiền"
              },
              {
                "id": "a",
                "text": "Facebook tính cả người chỉ xem quảng cáo và dùng khoảng thời gian ghi công riêng"
              },
              {
                "id": "d",
                "text": "GA4 đã cộng thêm 25 đơn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mỗi nền tảng có quy tắc ghi công khác nhau. Nên lấy số đơn thật trong hệ thống bán hàng làm chuẩn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "dig_q09_3",
            "type": "SINGLE_CHOICE",
            "content": "Kênh A: 3.000 phiên, 30 đơn, chi 6 triệu. Kênh B: 1.000 phiên, 40 đơn, chi 4 triệu. Lãi gộp 150 nghìn mỗi đơn. Nhận xét nào đúng?",
            "options": [
              {
                "id": "b",
                "text": "A tốt hơn vì nhiều phiên hơn"
              },
              {
                "id": "d",
                "text": "B lỗ vì ít phiên hơn"
              },
              {
                "id": "c",
                "text": "Cả hai đều lời"
              },
              {
                "id": "a",
                "text": "A đang lỗ với CPA 200 nghìn, B đang lời với CPA 100 nghìn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "CPA của A là 6 triệu/30 = 200 nghìn, cao hơn lãi gộp 150 nghìn. CPA của B là 4 triệu/40 = 100 nghìn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "dig_q09_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nên cài và kiểm tra GA4 trước khi bắt đầu quảng bá?",
            "options": [
              {
                "id": "a",
                "text": "Dữ liệu của giai đoạn chưa cài sẽ không lấy lại được"
              },
              {
                "id": "d",
                "text": "Vì GA4 tự tạo ra khách truy cập"
              },
              {
                "id": "b",
                "text": "Vì GA4 giúp trang tải nhanh hơn"
              },
              {
                "id": "c",
                "text": "Vì Google yêu cầu trước khi cho đăng bài blog"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Công cụ đo chỉ ghi nhận từ lúc được cài. Chạy quảng cáo khi chưa đo được là chi tiền mà không học được gì.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "dig_q09_5",
            "type": "SINGLE_CHOICE",
            "content": "Email có CPA thấp nhất, nhóm muốn cắt hết ngân sách mạng xã hội để dồn cho email. Nhận xét phù hợp nhất:",
            "options": [
              {
                "id": "c",
                "text": "Nên cắt cả hai và chỉ làm SEO"
              },
              {
                "id": "a",
                "text": "Không nên, vì người đăng ký email mới thường đến từ mạng xã hội"
              },
              {
                "id": "d",
                "text": "Không nên, vì email luôn vi phạm pháp luật"
              },
              {
                "id": "b",
                "text": "Nên làm ngay vì email rẻ nhất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Các kênh hỗ trợ nhau trong hành trình khách hàng. Cắt nguồn khách mới thì danh sách email sẽ cạn dần.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "dig_q09_6",
            "type": "SINGLE_CHOICE",
            "content": "Trước ngày nộp, một thành viên đề nghị nhờ 100 bạn bè nhấp vào website để số liệu đẹp hơn. Nhóm nên:",
            "options": [
              {
                "id": "d",
                "text": "Sửa trực tiếp ảnh chụp báo cáo cho nhanh"
              },
              {
                "id": "b",
                "text": "Làm nhưng không ghi trong báo cáo"
              },
              {
                "id": "a",
                "text": "Từ chối, trình bày số liệu thật và phân tích nguyên nhân"
              },
              {
                "id": "c",
                "text": "Làm vì ai cũng làm vậy"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tạo số liệu giả là gian lận học thuật và làm mất giá trị phân tích. Kết quả khiêm tốn được giải thích tốt vẫn có thể đạt điểm cao.",
            "difficulty": "Vận dụng",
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
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i09_assign",
      "moduleId": "dig_m09",
      "itemType": "ASSIGNMENT",
      "title": "Tiểu luận Dự án Cuối kỳ (50%): Báo cáo Thực thi Hệ sinh thái Digital Marketing (30 Bước)",
      "summary": "Nộp link Báo cáo Dự án đa kênh kèm link Website, Fanpage và ảnh chụp số liệu GA4/Mailchimp/Ads (chấm theo Rubric Tiểu luận 5 tiêu chí = 100%).",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung và lập luận phải do bạn viết. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu Tiểu luận Dự án Cuối kỳ (50% Tổng điểm • Đóng góp CLO1, CLO2, CLO3, CLO4, CLO5)\nNộp báo cáo tổng kết quá trình triển khai **Hệ sinh thái Digital Marketing 30 Bước** đã thực hành:\n- **Thành phần bắt buộc**:\n  1. Link **Website WordPress** (5 trang) + 3 bài Blog chuẩn SEO (kèm ảnh chụp điểm Yoast SEO & từ khóa).\n  2. Minh chứng gắn **GA4**, thiết lập chiến dịch **Google Search Ads** và bộ link có gắn **UTM**.\n  3. Link **Fanpage Facebook** (15 bài đăng, tương tác cộng đồng & số liệu Facebook Insights).\n  4. Minh chứng thiết lập **Mailchimp** (Form đăng ký, Danh sách đối tượng, Chiến dịch Newsletter & Báo cáo Open Rate/CTR).\n  5. **Phân tích hiệu quả tổng hợp từ GA4**, bài học rút ra và đề xuất tối ưu giai đoạn tiếp theo.\n- **Hình thức nộp**: Dán link Google Docs / PDF (chế độ công khai xem).",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Cấu trúc hợp lý (Cân đối các chương chiến lược, thực thi 30 bước & đo lường)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Bố cục rõ ràng, dễ tra cứu minh chứng từng kênh."
          },
          {
            "criterion": "Các nội dung thành phần (Đầy đủ WordPress, SEO, GA4, Google Ads, Facebook, Mailchimp)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Hoàn thành trọn vẹn các hạng mục tích hợp đa kênh theo yêu cầu."
          },
          {
            "criterion": "Lập luận (Phân tích số liệu GA4/Ads/Email sắc bén, giải thích nguyên nhân logic)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Đọc đúng ý nghĩa chỉ số CTR, CPC, Open Rate, Sessions và chuyển đổi."
          },
          {
            "criterion": "Kết luận & Đề xuất tối ưu (Phù hợp với dữ liệu đo lường thực tế)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Rút ra hàm ý tối ưu ngân sách và nội dung có cơ sở dữ liệu."
          },
          {
            "criterion": "Hình thức trình bày chuẩn mực (Font chữ, bảng biểu rõ ràng, không lỗi chính tả)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Trình bày chuyên nghiệp, ảnh chụp số liệu sắc nét."
          }
        ]
      },
      "estimatedMinutes": 90,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_digmkt_078220",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:39:53.345Z",
      "updatedAt": "2026-12-24T03:39:53.345Z",
      "id": "dig_i09_final_quiz",
      "moduleId": "dig_m09",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (16 câu bao phủ 9 Chương • 20 phút)",
      "summary": "Phòng thi tính giờ tổng hợp kiến thức toàn khóa Digital Marketing 078220 (CLO1–CLO5).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "dig_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong mô hình **POEM**, việc doanh nghiệp thuê KOL review sản phẩm có trả phí thuộc loại kênh nào?",
            "options": [
              {
                "id": "a",
                "text": "Owned Media"
              },
              {
                "id": "b",
                "text": "Paid Media"
              },
              {
                "id": "d",
                "text": "Organic Search"
              },
              {
                "id": "c",
                "text": "Earned Media"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bất kỳ hoạt động truyền thông nào có trả chi phí trực tiếp (booking KOL, chạy Ads) đều là Paid Media.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "dig_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Một Landing Page có $2{,}500$ lượt truy cập và 75 khách điền form. Tỷ lệ chuyển đổi (**CR**) là:",
            "options": [
              {
                "id": "b",
                "text": "3.0%"
              },
              {
                "id": "a",
                "text": "2.0%"
              },
              {
                "id": "c",
                "text": "5.0%"
              },
              {
                "id": "d",
                "text": "7.5%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$\\text{CR} = (75 / 2{,}500) \\times 100\\% = 3.0\\%$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "dig_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Thứ tự 3 bước hoạt động của Google Search là:",
            "options": [
              {
                "id": "b",
                "text": "Ranking → Crawling → Indexing"
              },
              {
                "id": "d",
                "text": "Indexing → Crawling → Ranking"
              },
              {
                "id": "c",
                "text": "Bidding → Indexing → Clicking"
              },
              {
                "id": "a",
                "text": "Crawling → Indexing → Ranking"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Googlebot thu thập (Crawl) → lập chỉ mục (Index) → xếp hạng (Rank).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "dig_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Chữ **E** đầu tiên trong bộ tiêu chuẩn chất lượng nội dung **E-E-A-T** của Google đại diện cho yếu tố nào?",
            "options": [
              {
                "id": "c",
                "text": "Ecommerce"
              },
              {
                "id": "b",
                "text": "Email"
              },
              {
                "id": "a",
                "text": "Experience (Trải nghiệm thực tế)"
              },
              {
                "id": "d",
                "text": "Engagement"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "E-E-A-T = Experience, Expertise, Authoritativeness, Trustworthiness.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "dig_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Công thức viết Content nào đi theo trình tự **Nêu nỗi đau → Khoét sâu hệ quả → Đưa giải pháp**?",
            "options": [
              {
                "id": "b",
                "text": "PAS (Problem – Agitate – Solution)"
              },
              {
                "id": "c",
                "text": "SOSTAC"
              },
              {
                "id": "a",
                "text": "AIDA"
              },
              {
                "id": "d",
                "text": "IDIC"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "PAS = Problem – Agitate – Solution.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "dig_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Nếu 1 bài đăng trên Facebook đạt $10{,}000$ Reach và $20{,}000$ Impressions, nhận định nào đúng?",
            "options": [
              {
                "id": "c",
                "text": "Tỷ lệ tương tác là 50%"
              },
              {
                "id": "b",
                "text": "Trung bình mỗi người trong 10.000 người tiếp cận đã nhìn thấy bài đăng 2 lần (Frequency = 2.0)"
              },
              {
                "id": "d",
                "text": "Số liệu bị lỗi vì Reach phải lớn hơn Impressions"
              },
              {
                "id": "a",
                "text": "Có 20.000 người khác nhau đã xem bài đăng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$\\text{Frequency} = \\text{Impressions} / \\text{Reach} = 20{,}000 / 10{,}000 = 2.0$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "dig_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Chiến dịch Google Ads chi $5{,}000{,}000$ VNĐ, thu $1{,}000$ lượt nhấp chuột và tạo doanh thu $25{,}000{,}000$ VNĐ. Giá trị **CPC** và **ROAS** lần lượt là:",
            "options": [
              {
                "id": "c",
                "text": "CPC = 500 VNĐ và ROAS = 2.5"
              },
              {
                "id": "d",
                "text": "CPC = 5.000 VNĐ và ROAS = 20.0"
              },
              {
                "id": "b",
                "text": "CPC = 25.000 VNĐ và ROAS = 0.2"
              },
              {
                "id": "a",
                "text": "CPC = 5.000 VNĐ và ROAS = 5.0"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$\\text{CPC} = 5{,}000{,}000 / 1{,}000 = 5{,}000$ VNĐ; $\\text{ROAS} = 25{,}000{,}000 / 5{,}000{,}000 = 5.0$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "dig_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Kỹ thuật quảng cáo hiển thị lại sản phẩm cho khách hàng đã từng vào xem website nhưng chưa mua gọi là:",
            "options": [
              {
                "id": "a",
                "text": "Remarketing / Retargeting"
              },
              {
                "id": "b",
                "text": "Keyword Stuffing"
              },
              {
                "id": "c",
                "text": "Cold Calling"
              },
              {
                "id": "d",
                "text": "Double Opt-in"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Remarketing nhắm lại nhóm khách đã tương tác với website để thúc đẩy hoàn tất chuyển đổi.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "dig_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "4 bước của mô hình **e-CRM IDIC** theo đúng thứ tự là:",
            "options": [
              {
                "id": "c",
                "text": "Idea → Design → Implement → Control"
              },
              {
                "id": "b",
                "text": "Index → Display → Impress → Convert"
              },
              {
                "id": "d",
                "text": "Inbound → Direct → Instagram → Click"
              },
              {
                "id": "a",
                "text": "Identify → Differentiate → Interact → Customize"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "IDIC = Identify (Nhận diện) → Differentiate (Phân loại) → Interact (Tương tác) → Customize (Cá nhân hóa).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "dig_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Trong khung lập kế hoạch **SOSTAC**, bước **O (Objectives)** nên được viết theo nguyên tắc nào?",
            "options": [
              {
                "id": "d",
                "text": "Chỉ ghi tên các mạng xã hội"
              },
              {
                "id": "a",
                "text": "SMART (Cụ thể, Đo lường được, Khả thi, Liên quan, Có thời hạn)"
              },
              {
                "id": "c",
                "text": "Không cần mốc thời gian"
              },
              {
                "id": "b",
                "text": "Càng chung chung càng dễ đạt"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mục tiêu trong SOSTAC phải tuân thủ chuẩn SMART để có thể đo lường ở bước Control.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "dig_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Tham số **UTM** gắn vào cuối URL khi gửi bản tin Mailchimp hoặc đăng bài Facebook có tác dụng gì trong **Google Analytics 4 (GA4)**?",
            "options": [
              {
                "id": "a",
                "text": "Tăng tốc độ đường truyền mạng của khách hàng"
              },
              {
                "id": "c",
                "text": "Tự động dịch bài viết sang tiếng Anh"
              },
              {
                "id": "b",
                "text": "Giúp GA4 phân loại chính xác nguồn (source), loại kênh (medium) và tên chiến dịch (campaign) mang lại truy cập & chuyển đổi"
              },
              {
                "id": "d",
                "text": "Thay thế chứng chỉ bảo mật HTTPS"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Thẻ UTM giúp GA4 quy đổi chính xác hiệu quả của từng kênh và chiến dịch cụ thể.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "dig_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Hành vi nào thể hiện đúng **đạo đức nghề nghiệp Digital Marketing (CLO5)**?",
            "options": [
              {
                "id": "b",
                "text": "Tôn trọng quyền riêng tư dữ liệu (Opt-in), quảng cáo trung thực không thổi phồng sai sự thật và minh bạch chính sách bảo mật"
              },
              {
                "id": "c",
                "text": "Thuê bình luận đánh giá 1 sao giả để hạ uy tín đối thủ cạnh tranh"
              },
              {
                "id": "d",
                "text": "Dùng ảnh có bản quyền và sao chép nguyên bài blog của website khác"
              },
              {
                "id": "a",
                "text": "Mua danh sách 100.000 email cá nhân không xin phép để gửi spam hàng loạt"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đạo đức Digital Marketing yêu cầu tôn trọng dữ liệu cá nhân, quảng cáo trung thực và cạnh tranh lành mạnh.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "dig_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Một phòng khám nha khoa mới mở có 10 triệu đồng. Kế hoạch nào hợp lý nhất cho tháng đầu?",
            "options": [
              {
                "id": "d",
                "text": "Chỉ quay video giải trí để lan truyền"
              },
              {
                "id": "a",
                "text": "Hoàn thiện hồ sơ Google Maps, trang dịch vụ có đặt lịch, rồi chạy quảng cáo tìm kiếm trong bán kính gần"
              },
              {
                "id": "b",
                "text": "Chạy quảng cáo toàn quốc trên năm nền tảng"
              },
              {
                "id": "c",
                "text": "Mua danh sách số điện thoại trong quận"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khách nha khoa ở gần và tìm khi có nhu cầu. Tập trung vào tìm kiếm địa phương và trang đích đúng với hành vi và ngân sách.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "dig_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Trang đích đạt tỷ lệ chuyển đổi 1%, CPC 3.000 đồng, lãi gộp 200 nghìn mỗi đơn. Biện pháp nào giúp có lời?",
            "options": [
              {
                "id": "c",
                "text": "Tăng CPC để đứng đầu"
              },
              {
                "id": "b",
                "text": "Tăng gấp đôi ngân sách"
              },
              {
                "id": "d",
                "text": "Giảm CPC còn 2.500 đồng"
              },
              {
                "id": "a",
                "text": "Nâng tỷ lệ chuyển đổi lên 2%, khi đó CPA còn 150 nghìn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "CPA hiện tại là 300 nghìn. Tỷ lệ 2% cho CPA 150 nghìn, thấp hơn lãi gộp. CPC 2.500 vẫn cho CPA 250 nghìn, còn lỗ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "dig_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Bạn muốn dùng video khách hàng tự quay để chạy quảng cáo. Việc cần làm trước là:",
            "options": [
              {
                "id": "d",
                "text": "Dùng rồi xin phép nếu có người phàn nàn"
              },
              {
                "id": "c",
                "text": "Cắt tên tài khoản rồi dùng"
              },
              {
                "id": "a",
                "text": "Xin phép khách, nói rõ mục đích sử dụng và ghi nhận sự đồng ý"
              },
              {
                "id": "b",
                "text": "Dùng luôn vì video đã đăng công khai"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nội dung đăng công khai vẫn thuộc quyền của người tạo và có hình ảnh cá nhân. Cần có sự đồng ý rõ ràng cho mục đích quảng cáo.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "dig_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm hai người bán khóa học kế toán cho doanh nghiệp nhỏ, mỗi tuần chỉ làm được ba nội dung. Cách phối hợp nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Một bài hướng dẫn trên website, tách thành bài LinkedIn và một email cho người đăng ký"
              },
              {
                "id": "c",
                "text": "Mở tài khoản trên sáu nền tảng rồi đăng lại cùng một ảnh"
              },
              {
                "id": "b",
                "text": "Ba video nhảy theo xu hướng trên ba nền tảng"
              },
              {
                "id": "d",
                "text": "Chỉ đăng bảng giá ba lần mỗi tuần"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Một nội dung gốc dùng lại trên các kênh hợp với khách doanh nghiệp giúp nhóm nhỏ giữ được chất lượng và nhịp đăng đều.",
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
      "id": "dig_ann_welcome",
      "classId": "public_lms_digmkt_078220",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Digital Marketing (078220)!",
      "content": "Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.2 (3 Tín chỉ • 9 Chương • Đề cương 078220), tích hợp 9 video YouTube thực hành (WordPress Elementor, SEO, Content, Social, Google Ads, Mailchimp, GA4), giáo trình Mở Rob Stokes eMarketing & Google Search Central, 54 Flashcards, 81 câu Quiz tính giờ và Dự án đa kênh 30 bước. Hãy bắt đầu từ Tổng quan & Chương 1!",
      "isPinned": true,
      "createdAt": "2026-12-24T03:39:53.345Z"
    }
  ]
}
DIGMKT_SEED_JSON;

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
