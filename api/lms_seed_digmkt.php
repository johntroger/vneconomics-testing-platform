<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & Deep OER v2.0 Upgrader for the Open Free Course:
 * "Digital Marketing (078220)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/digitalMarketingLmsSeed.ts (10 modules, 32 published items).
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
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['dig_i00_stokes']);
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
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.1 (Đề cương 078220 • 3 Tín chỉ • 9 Chương). Tích hợp bài giảng Rich Markdown + công thức đo lường KaTeX (CTR, CPC, CPA, ROAS, CLV), 9 video YouTube thực hành (WordPress Elementor, SEO, Content, Social, Google Ads, Mailchimp, GA4), 54 Flashcards, 60 câu Quiz tính giờ và dự án tích hợp đa kênh 30 bước.",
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
          "activity": "Video + Marketing 4.0/5.0, Multi-channel & Chiến lược + 6 Flashcards + Quiz C1"
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Thiết kế Website WordPress với Elementor",
          "activity": "Video Elementor + Landing Page chuyển đổi cao + 6 Flashcards + Quiz C2"
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Marketing bằng Công cụ Tìm kiếm (SEO)",
          "activity": "Video SEO + Crawl/Index/Rank, Từ khóa & On/Off-page + 6 Flashcards + Quiz C3"
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Content Marketing & Ứng dụng AI",
          "activity": "Video Content + Inbound/Outbound, AIDA/PAS, Viral & AI + 6 Flashcards + Quiz C4"
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Marketing qua Mạng Xã hội (Social Media)",
          "activity": "Video Social + Hệ sinh thái MXH & Đo lường + 6 Flashcards + Quiz C5"
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 6: Quảng cáo Trực tuyến (Google Ads, Facebook Ads & Remarketing)",
          "activity": "Video Google Ads + CPM/CPC/CPA/ROAS & Quality Score + 6 Flashcards + Quiz C6"
        },
        {
          "week": "Tuần 7 (20g)",
          "topic": "Chương 7: Email Marketing & Quản trị Quan hệ Khách hàng (e-CRM)",
          "activity": "Video Mailchimp + Open Rate/CTR, e-CRM & Mô hình IDIC + 6 Flashcards + Quiz C7"
        },
        {
          "week": "Tuần 8 (20g)",
          "topic": "Chương 8: Lập Kế hoạch Digital Marketing (SOSTAC & SMART)",
          "activity": "Video Performance + Buyer Persona, KPI + Thuyết trình (20%) + Quiz C8"
        },
        {
          "week": "Tuần 9 (20g)",
          "topic": "Chương 9: Dự án Tích hợp Đa kênh (30 Bước) & GA4",
          "activity": "Video GA4 + 6 Flashcards + Tiểu luận Dự án (50%) + Đề Cuối kỳ (12 câu)"
        }
      ],
      "capstoneScenario": {
        "title": "Dự án Thực thi Hệ sinh thái Digital Marketing Đa kênh (Checklist 30 Bước)",
        "description": "Xuyên suốt 9 chương, bạn xây dựng trọn bộ hệ sinh thái số cho một thương hiệu/dự án kinh doanh thực tế: Thiết kế Website WordPress tối thiểu 5 trang (Elementor) + 3 bài Blog chuẩn SEO (Yoast) + Gắn mã theo dõi Google Analytics 4 (GA4) + Triển khai Google Search Ads + Quản trị Fanpage Facebook (15 bài viết & chạy Ads) + Thu thập danh sách Email & gửi bản tin qua Mailchimp + Báo cáo đo lường hiệu suất.",
        "deliverables": [
          "Kế hoạch Chiến lược Digital Marketing & Slide Thuyết trình nhóm (Rubric Thuyết trình — 20%)",
          "Hệ sinh thái thực thi 30 bước: Website WordPress + SEO + GA4 + Social + Ads + Mailchimp",
          "Tiểu luận Báo cáo Kết quả Dự án Đa kênh (Rubric Tiểu luận — 50%) & Đề Cuối kỳ 12 câu"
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
      "summary": "Phương pháp tự học 150 giờ theo chuẩn Deep OER v2.1 và cấu trúc 9 chương Digital Marketing 078220.",
      "contentText": "> *\"Marketing không còn là về những sản phẩm bạn làm ra, mà là về những câu chuyện bạn kể và trải nghiệm số bạn tạo dựng.\"* — **Seth Godin**\n\n## 1. Tổng quan Học phần Digital Marketing (078220 — 3 Tín chỉ)\n- **Quy mô học phần**: 3 Tín chỉ — **150 giờ** (45 giờ lý thuyết + 105 giờ tự học trong 9 tuần, 9 chương từ nền tảng đến thực thi dự án đa kênh 30 bước).\n- **Giáo trình tham khảo chính theo Đề cương**: Hà Tuấn Anh & cs. (2022), *Digital Marketing — Từ chiến lược đến thực thi*; Philip Kotler & Gary Armstrong (2024), *Principles of Marketing*; Dave Chaffey & Fiona Ellis-Chadwick (2022), *Digital Marketing*; Rob Stokes (2013), *eMarketing*.\n- **Học liệu Mở quốc tế đối chiếu song song**: [eMarketing (Rob Stokes — OTL)](https://open.umn.edu/opentextbooks/textbooks/emarketing-the-essential-guide-to-marketing-in-a-digital-world), [OpenStax Principles of Marketing](https://openstax.org/details/books/principles-marketing), [Google Search Central SEO Guide](https://developers.google.com/search/docs/fundamentals/seo-starter-guide) và [HubSpot Academy](https://academy.hubspot.com/).\n\n## 2. Vòng lặp tự học 4 bước ở mỗi chương\n- **Bước 1**: Xem **Video YouTube thực hành** nhúng sẵn đầu mỗi chương và đọc Bài giảng Rich Markdown kèm công thức tính chỉ số KaTeX.\n- **Bước 2**: Lật trọn bộ **6 Flashcards** (54 thẻ toàn khóa) để nắm vững thuật ngữ chuẩn ngành (`SEO`, `SEM`, `CTR`, `CPC`, `ROAS`, `e-CRM`, `SOSTAC`, `GA4`).\n- **Bước 3**: Làm **Quiz phòng thi tính giờ** cuối chương (câu sai tự lưu vào *Sổ câu làm sai*).\n- **Bước 4**: Thực hiện **Bài tập Thuyết trình Kế hoạch (20%)** ở Chương 8 và **Tiểu luận Dự án Đa kênh 30 Bước (50%)** ở Chương 9.\n\n> [!NOTE] Quy chế đánh giá & Chứng nhận\n> - **Trọng số điểm theo Đề cương (`QU_QC98_30-20-50_TL/BTL`)**: Làm việc nhóm / Quá trình **30%** • Thuyết trình nhóm **20%** • Tiểu luận Dự án & Kiểm tra cuối kỳ **50%**.\n> - **Điều kiện cấp Chứng nhận (PDF + QR)**: Hoàn thành **≥ 80%** học liệu và điểm tổng kết **≥ 4.0/10**.",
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
      "title": "Bài giảng Chương 1: Tổng quan về Digital Marketing",
      "summary": "Video Digital Marketing Full Course + Marketing 4.0/5.0, Hành vi tiêu dùng số (5A), Multi-channel vs Omni-channel, E-commerce vs E-business & Mô hình POEM.",
      "contentText": "> *\"Trong kỷ nguyên Marketing 4.0, hành trình khách hàng không còn kết thúc ở hành động Mua (Act) mà vươn tới sự Ủng hộ thương hiệu (Advocate).\"* — **Philip Kotler**\n\n## 1. Marketing 4.0/5.0 & Hành trình Khách hàng 5A\n- **Tiến hóa Marketing**: *1.0* (Lấy sản phẩm làm trung tâm) → *2.0* (Khách hàng) → *3.0* (Giá trị nhân văn) → **4.0** (Kết hợp truyền thống & kỹ thuật số) → **5.0** (Công nghệ AI, Big Data vị nhân sinh).\n- **Mô hình 5A (Kotler)**: **Aware** (*Nhận biết*) → **Appeal** (*Thu hút*) → **Ask** (*Tìm hiểu/Hỏi*) → **Act** (*Hành động mua*) → **Advocate** (*Ủng hộ & giới thiệu*).\n- **Phân biệt E-commerce & E-business**: *E-commerce* tập trung vào giao dịch mua bán trực tuyến; *E-business* rộng hơn, bao gồm toàn bộ quy trình số hóa nội bộ (ERP, CRM, chuỗi cung ứng, nhân sự).\n\n## 2. Hệ sinh thái Truyền thông Số — Mô hình POEM (*Paid – Owned – Earned Media*)\n| Loại kênh | Bản chất | Ví dụ cụ thể | Ưu & Nhược điểm |\n| :--- | :--- | :--- | :--- |\n| **Owned Media** (*Sở hữu*) | Tài sản số doanh nghiệp kiểm soát 100% | Website, Blog, App, Danh sách Email, Fanpage | Miễn phí duy trì, bền vững nhưng cần thời gian xây dựng |\n| **Paid Media** (*Trả phí*) | Mua lượt hiển thị/nhấp chuột từ nền tảng | Google Ads, Facebook Ads, TikTok Ads, Booking KOL | Tiếp cận nhanh, nhắm mục tiêu chính xác nhưng dừng tiền là dừng hiển thị |\n| **Earned Media** (*Lan truyền*) | Khách hàng/báo chí tự chia sẻ, đánh giá | Review 5 sao, Video unboxing tự nhiên, Báo chí PR | Độ tin cậy cao nhất nhưng khó kiểm soát hoàn toàn |\n\n- **Multi-channel vs Omni-channel**: *Multi-channel* hiện diện trên nhiều kênh rời rạc; *Omni-channel* (đa kênh hợp nhất) đồng bộ dữ liệu và trải nghiệm liền mạch giữa Website, App, Mạng xã hội và Cửa hàng vật lý.\n\n> [!EXAMPLE] Phân tích Phễu 5A cho một Thương hiệu Cà phê Nội địa\n> - **Aware**: Khách thấy video ngắn trên TikTok (*Paid/Earned*) → **Appeal**: Ấn tượng thiết kế ly và câu chuyện hạt cà phê Cầu Đất → **Ask**: Tìm review trên Google Maps & TikTok → **Act**: Đặt mua qua App giao hàng hoặc Website (*Owned*) → **Advocate**: Chụp ảnh check-in story tag thương hiệu (*Earned*).\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Tại Việt Nam, người tiêu dùng Gen Z thường kết hợp **Social Commerce** (xem livestream TikTok/Facebook) với **Search** (tra cứu giá/đánh giá trên Google & Shopee) trước khi thanh toán. Doanh nghiệp SME cần kết hợp hài hòa cả 3 chân kiềng **POEM** thay vì chỉ phụ thuộc vào chạy quảng cáo Paid Media.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Rất nhiều sinh viên nhầm **Digital Marketing** chỉ là *\"chạy quảng cáo Facebook/Google\"*. Thực chất quảng cáo trả phí chỉ là **Paid Media** — một phần nhỏ bên cạnh Owned Media (Website, SEO, Email) và Earned Media (PR, cộng đồng, đánh giá).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Giáo trình gốc: [eMarketing (Rob Stokes — OTL)](https://open.umn.edu/opentextbooks/textbooks/emarketing-the-essential-guide-to-marketing-in-a-digital-world) — *Chapter 1 & 2 (Think: Strategy & Context)*.\n- Bổ trợ: [OpenStax Principles of Marketing](https://openstax.org/details/books/principles-marketing).",
      "config": {},
      "estimatedMinutes": 20,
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
      "id": "dig_i01_quiz",
      "moduleId": "dig_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Tổng quan Digital Marketing (6 câu • 10 phút)",
      "summary": "Kiểm tra mô hình 5A, POEM, E-business vs E-commerce và Omni-channel.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "dig_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Website chính thức, trang Blog và danh sách Email khách hàng của doanh nghiệp thuộc nhóm kênh nào trong mô hình **POEM**?",
            "options": [
              {
                "id": "a",
                "text": "Paid Media"
              },
              {
                "id": "b",
                "text": "Owned Media (Kênh sở hữu)"
              },
              {
                "id": "c",
                "text": "Earned Media"
              },
              {
                "id": "d",
                "text": "Offline Media"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Website, Blog và danh sách Email là tài sản số do doanh nghiệp sở hữu và kiểm soát trực tiếp → Owned Media."
          },
          {
            "id": "dig_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Một khách hàng hài lòng tự quay video review 5 sao khen sản phẩm trên TikTok mà không nhận thù lao. Đây là loại truyền thông nào?",
            "options": [
              {
                "id": "a",
                "text": "Paid Media"
              },
              {
                "id": "b",
                "text": "Owned Media"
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
            "explanation": "Đánh giá và chia sẻ tự nhiên từ khách hàng là Earned Media — có độ tin cậy cao nhất."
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
                "id": "c",
                "text": "Advertising (Quảng cáo)"
              },
              {
                "id": "d",
                "text": "Analytics (Phân tích)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "5A = Aware → Appeal → Ask → Act → Advocate."
          },
          {
            "id": "dig_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Điểm khác biệt cốt lõi của **Omni-channel Marketing** so với **Multi-channel Marketing** là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ sử dụng duy nhất 1 kênh bán hàng"
              },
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
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Omni-channel đặt khách hàng làm trung tâm và kết nối đồng bộ mọi điểm chạm."
          },
          {
            "id": "dig_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Trong mối quan hệ giữa **E-business** và **E-commerce**, nhận định nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "E-commerce là một tập con nằm trong E-business"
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
                "id": "d",
                "text": "E-business chỉ dùng cho các cơ quan nhà nước"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "E-business bao trùm toàn bộ hoạt động số hóa doanh nghiệp, trong đó E-commerce là mảng giao dịch mua bán trực tuyến."
          },
          {
            "id": "dig_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Khái niệm **ZMOT (Zero Moment of Truth)** mô tả hành vi nào của người tiêu dùng số?",
            "options": [
              {
                "id": "a",
                "text": "Trả hàng sau khi nhận được sản phẩm lỗi"
              },
              {
                "id": "b",
                "text": "Chủ động tìm kiếm, so sánh và đọc đánh giá trực tuyến trước khi quyết định mua"
              },
              {
                "id": "c",
                "text": "Bỏ qua mọi thông tin trên mạng và mua ngay tại cửa hàng"
              },
              {
                "id": "d",
                "text": "Chỉ mua hàng vào khung giờ 0 giờ đêm"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "ZMOT là khoảnh khắc người dùng tự nghiên cứu thông tin trực tuyến ngay sau khi nhận kích thích mua hàng."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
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
      "title": "Bài giảng Chương 2: Thiết kế Website WordPress với Elementor",
      "summary": "Video Elementor 15 phút + Hệ quản trị WordPress, Cấu trúc Landing Page chuyển đổi cao (Hero, USP, Social Proof, CTA) & Tối ưu UX/Mobile.",
      "contentText": "> *\"Website là ngôi nhà trung tâm của mọi chiến dịch Digital Marketing — mọi kênh SEO, Social, Ads hay Email cuối cùng đều dẫn khách về đây để chuyển đổi.\"* — **Dave Chaffey**\n\n## 1. Kiến trúc Website WordPress & Plugin Elementor\n- **WordPress CMS**: Hệ quản trị nội dung mã nguồn mở chiếm hơn $40\\%$ website toàn cầu, gồm 3 thành phần: **Tên miền (*Domain*)**, **Máy chủ lưu trữ (*Hosting*)** và **Giao diện + Plugin (*Themes & Plugins*)**.\n- **Elementor Page Builder**: Công cụ kéo–thả trực quan (*Drag-and-Drop*) dùng **Flexbox Container** giúp thiết kế trang mà không cần viết mã HTML/CSS phức tạp; phiên bản **Elementor Pro** mở rộng thêm *Theme Builder* (Header/Footer), *Form Builder* (thu thập lead), *Popup Builder* và *WooCommerce Widgets*.\n\n## 2. Cấu trúc 6 khối của một Landing Page Chuyển đổi cao (*High-Converting*)\n1. **Hero Section (*Trên màn hình đầu tiên — Above the Fold*)**: Tiêu đề chính nêu rõ giá trị cốt lõi (*USP*), phụ đề, ảnh/video minh họa và nút **Kêu gọi hành động (*CTA*)** nổi bật.\n2. **Vấn đề & Giải pháp**: Chạm đúng nỗi đau khách hàng và chỉ rõ sản phẩm giải quyết như thế nào.\n3. **Lợi ích nổi bật (*Benefits > Features*)**: Trình bày bằng icon, gạch đầu dòng dễ quét mắt (*scannable*).\n4. **Bằng chứng xã hội (*Social Proof*)**: Đánh giá khách hàng, số liệu thực tế, logo đối tác, chứng nhận.\n5. **Biểu mẫu chuyển đổi / Bảng giá (*Lead Form / Offer*)**: Càng ít trường bắt buộc tỷ lệ điền càng cao.\n6. **Câu hỏi thường gặp (*FAQ*) & CTA cuối trang**: Xử lý rào cản tâm lý trước khi bấm mua/đăng ký.\n\n## 3. Công thức Tỷ lệ Chuyển đổi (*Conversion Rate — CR*) & UX\n$$\\text{CR} = \\frac{\\text{Số lượt chuyển đổi (đơn hàng / điền form)}}{\\text{Tổng lượt truy cập (Sessions)}} \\times 100\\%$$\n- **3 nguyên tắc UX bắt buộc**: **Mobile-First** (hiển thị hoàn hảo trên điện thoại), **Tốc độ tải trang $< 3$ giây** (nén ảnh WebP, dùng cache), và **Một trang đích = Một mục tiêu CTA duy nhất**.\n\n> [!EXAMPLE] Ví dụ Tối ưu Tỷ lệ Chuyển đổi (CRO)\n> Một Landing Page nhận $5{,}000$ lượt truy cập/tháng và có $100$ khách điền form đăng ký $\\Rightarrow \\text{CR} = \\frac{100}{5{,}000} \\times 100\\% = 2.0\\%$.\n> Sau khi rút gọn form từ 8 ô xuống 3 ô và thêm đánh giá khách hàng, số lượt đăng ký tăng lên $175 \\Rightarrow \\text{CR} = 3.5\\%$ (**tăng $75\\%$ lượng khách hàng tiềm năng mà không tốn thêm đồng quảng cáo nào!**).\n\n> [!TIP] Chuẩn bị cho Dự án Chương 9\n> Theo Đề cương 078220, website WordPress dự án cần tối thiểu **5 trang**: *Trang chủ, Giới thiệu, Sản phẩm/Dịch vụ, Blog* và *Liên hệ (có form đăng ký Email Mailchimp)*. Tham khảo tài liệu chính thức tại [WordPress.org Documentation](https://wordpress.org/documentation/).\n\n> [!WARNING] Lỗi hay gặp khi thiết kế bằng Elementor\n> Cài quá nhiều plugin nặng và tải ảnh dung lượng $5\\text{ MB}$ chưa nén khiến website tải mất $8\\text{–}10$ giây — làm tỷ lệ thoát (*Bounce Rate*) tăng vọt và giảm điểm SEO lẫn điểm chất lượng Google Ads.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Tài liệu chính thức: [WordPress.org Documentation](https://wordpress.org/documentation/).\n- Giáo trình gốc: [eMarketing (Rob Stokes — OTL)](https://open.umn.edu/opentextbooks/textbooks/emarketing-the-essential-guide-to-marketing-in-a-digital-world) — *Web Development & User Experience Design*.",
      "config": {},
      "estimatedMinutes": 20,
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
      "id": "dig_i02_quiz",
      "moduleId": "dig_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Website WordPress & Landing Page (6 câu • 10 phút)",
      "summary": "Kiểm tra cấu trúc Landing Page, tối ưu UX/tốc độ tải trang và tính tỷ lệ chuyển đổi (CR).",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "dig_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Một trang đích nhận $4{,}000$ lượt truy cập và thu được $120$ đơn hàng. Tỷ lệ chuyển đổi (**Conversion Rate — CR**) là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "1.2%"
              },
              {
                "id": "b",
                "text": "3.0%"
              },
              {
                "id": "c",
                "text": "4.0%"
              },
              {
                "id": "d",
                "text": "33.3%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$\\text{CR} = (120 / 4000) \\times 100\\% = 3.0\\%$."
          },
          {
            "id": "dig_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Yếu tố nào sau đây giúp **giảm ma sát và tăng tỷ lệ điền form** trên Landing Page hiệu quả nhất?",
            "options": [
              {
                "id": "a",
                "text": "Yêu cầu khách điền 15 thông tin cá nhân bắt buộc"
              },
              {
                "id": "b",
                "text": "Chỉ hỏi 2–3 thông tin thật sự cần thiết (Tên, Email/SĐT) kèm nút CTA rõ lợi ích"
              },
              {
                "id": "c",
                "text": "Ẩn nút CTA ở tận chân trang"
              },
              {
                "id": "d",
                "text": "Chèn 5 popup quảng cáo liên tiếp khi khách vừa mở trang"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Form càng ngắn gọn, rõ lợi ích thì tỷ lệ hoàn tất càng cao."
          },
          {
            "id": "dig_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Định dạng hình ảnh nào được khuyến nghị sử dụng trên website WordPress để vừa giữ độ sắc nét vừa giảm mạnh dung lượng giúp tải trang nhanh?",
            "options": [
              {
                "id": "a",
                "text": "BMP không nén"
              },
              {
                "id": "b",
                "text": "WebP (hoặc AVIF)"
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
            "explanation": "WebP giảm 25–35% dung lượng so với JPEG/PNG truyền thống mà vẫn giữ chất lượng hiển thị tốt."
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
                "id": "b",
                "text": "Tập trung tối đa vào một thông điệp khớp với mẫu quảng cáo và một hành động chuyển đổi (CTA) duy nhất"
              },
              {
                "id": "c",
                "text": "Không cần hiển thị tốt trên điện thoại"
              },
              {
                "id": "d",
                "text": "Chỉ dùng văn bản thuần không có hình ảnh"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Landing Page tốt cần Message Match (khớp thông điệp quảng cáo) và 1 mục tiêu CTA tập trung."
          },
          {
            "id": "dig_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Mục đích chính của việc đưa **Social Proof** (nhận xét khách hàng, số lượt mua, chứng nhận) lên trang bán hàng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tăng dung lượng trang web"
              },
              {
                "id": "b",
                "text": "Xây dựng niềm tin và giảm cảm nhận rủi ro cho người mua mới"
              },
              {
                "id": "c",
                "text": "Thay thế hoàn toàn thông tin giá bán"
              },
              {
                "id": "d",
                "text": "Chặn bot tìm kiếm của Google"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Social Proof tạo bằng chứng tin cậy giúp khách hàng an tâm ra quyết định chuyển đổi."
          },
          {
            "id": "dig_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Trong WordPress, **Elementor** đóng vai trò là gì?",
            "options": [
              {
                "id": "a",
                "text": "Hệ quản trị cơ sở dữ liệu MySQL"
              },
              {
                "id": "b",
                "text": "Plugin thiết kế giao diện kéo–thả trực quan (Page Builder)"
              },
              {
                "id": "c",
                "text": "Dịch vụ đăng ký tên miền quốc tế"
              },
              {
                "id": "d",
                "text": "Công cụ gửi email tự động hàng loạt"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Elementor là plugin Page Builder phổ biến nhất giúp xây dựng bố cục trang WordPress bằng thao tác kéo–thả."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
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
      "title": "Bài giảng Chương 3: Marketing bằng Công cụ Tìm kiếm (SEO)",
      "summary": "Video SEO Full Course + Cơ chế Crawl–Index–Rank, Nghiên cứu từ khóa & Search Intent, 3 trụ cột On-page/Off-page/Technical SEO & Google Search Console.",
      "contentText": "> *\"SEO tốt nhất không phải là lừa thuật toán Google, mà là tạo ra trang web hữu ích nhất cho ý định tìm kiếm của người dùng.\"* — **Google Search Central**\n\n## 1. Cơ chế Hoạt động 3 bước của Google Search\n1. **Thu thập dữ liệu (*Crawling*)**: Robot `Googlebot` đi theo các đường link để khám phá trang mới và cập nhật.\n2. **Lập chỉ mục (*Indexing*)**: Phân tích nội dung, thẻ tiêu đề, hình ảnh và lưu vào kho dữ liệu khổng lồ của Google.\n3. **Xếp hạng (*Ranking*)**: Sắp xếp kết quả phù hợp nhất theo **Ý định tìm kiếm (*Search Intent*)** và tiêu chuẩn **E-E-A-T** (*Experience – Expertise – Authoritativeness – Trustworthiness*).\n\n## 2. Nghiên cứu Từ khóa & 3 Trụ cột SEO\n- **4 loại Ý định tìm kiếm (*Search Intent*)**: *Informational* (Tìm hiểu: *\"cách pha cà phê pour over\"*), *Navigational* (Tìm thương hiệu), *Commercial* (So sánh: *\"top laptop sinh viên 2026\"*), *Transactional* (Mua ngay: *\"mua iPhone 16 giá rẻ\"*).\n- **Từ khóa đuôi dài (*Long-tail Keywords*)**: Cụm từ 4+ từ có lượng tìm kiếm nhỏ hơn nhưng **ít cạnh tranh và tỷ lệ chuyển đổi rất cao** — lý tưởng cho website mới.\n\n| Trụ cột SEO | Hạng mục tối ưu trọng tâm | Công cụ hỗ trợ |\n| :--- | :--- | :--- |\n| **On-page SEO** | Thẻ `Title` ($\\le 60$ ký tự), `Meta Description` ($\\le 155$ ký tự), `H1/H2/H3`, URL thân thiện, Internal Link, thẻ `Alt` ảnh, nội dung chuyên sâu | Yoast SEO / Rank Math (WordPress) |\n| **Technical SEO** | Tốc độ tải trang (*Core Web Vitals*), HTTPS, thân thiện di động, `sitemap.xml`, `robots.txt`, không lỗi 404 | Google Search Console, PageSpeed Insights |\n| **Off-page SEO** | Liên kết trỏ về chất lượng (*Backlinks* từ báo chí, trang uy tín), PR thương hiệu, tín hiệu mạng xã hội | Ahrefs, Semrush, Google Search Console |\n\n> [!EXAMPLE] Tối ưu On-page chuẩn cho 1 bài Blog Dự án WordPress\n> - **Từ khóa mục tiêu (*Long-tail*)**: `cách bảo quản cà phê rang xay tại nhà`\n> - **URL chuẩn**: `/cach-bao-quan-ca-phe-rang-xay/` (ngắn gọn, không dấu, có từ khóa).\n> - **Thẻ Title**: *Cách bảo quản cà phê rang xay tại nhà giữ trọn hương thơm* (58 ký tự).\n> - **Cấu trúc Heading**: 1 thẻ `H1` duy nhất + 3–4 thẻ `H2` trả lời trực tiếp câu hỏi người tìm kiếm + liên kết nội bộ về trang sản phẩm cà phê.\n\n> [!TIP] Đo lường SEO miễn phí bằng Google Search Console\n> Theo dõi 4 chỉ số cốt lõi trong **Google Search Console**: *Tổng lượt hiển thị (Impressions)*, *Tổng lượt nhấp (Clicks)*, *CTR trung bình* và *Vị trí trung bình (Average Position)* cho từng từ khóa. Kết hợp [Google Trends](https://trends.google.com/trends/) để đón đầu từ khóa theo mùa.\n\n> [!WARNING] Lỗi hay gặp khi làm SEO (SEO Mũ đen)\n> **Nhồi nhét từ khóa (*Keyword Stuffing*)** lặp vô nghĩa hoặc **mua hàng nghìn Backlink rác** có thể khiến website bị Google phạt tụt hạng hoặc xóa khỏi chỉ mục tìm kiếm.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Hướng dẫn chính thức Google: [Google Search Central — SEO Starter Guide](https://developers.google.com/search/docs/fundamentals/seo-starter-guide).\n- Nghiên cứu xu hướng từ khóa: [Google Trends](https://trends.google.com/trends/).",
      "config": {},
      "estimatedMinutes": 22,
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
      "id": "dig_i03_quiz",
      "moduleId": "dig_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Tối ưu Công cụ Tìm kiếm — SEO (6 câu • 10 phút)",
      "summary": "Kiểm tra cơ chế Google Search, ý định tìm kiếm, On-page/Off-page/Technical SEO và công cụ đo lường.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "dig_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Từ khóa tìm kiếm *\"mua giày chạy bộ nam Nike chính hãng giá tốt\"* thể hiện loại **Ý định tìm kiếm (Search Intent)** nào?",
            "options": [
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
              },
              {
                "id": "d",
                "text": "Local Weather"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Từ khóa chứa động từ \"mua\", tên sản phẩm cụ thể và \"giá tốt\" thể hiện ý định giao dịch mua ngay (Transactional)."
          },
          {
            "id": "dig_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Hạng mục nào sau đây thuộc **Off-page SEO**?",
            "options": [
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
              },
              {
                "id": "d",
                "text": "Đặt thẻ H1 duy nhất trên mỗi bài viết"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Backlink từ tên miền uy tín bên ngoài trỏ về là yếu tố cốt lõi của Off-page SEO."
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
            "explanation": "Googlebot thu thập (Crawl) → lưu chỉ mục (Index) → xếp hạng khi có truy vấn (Rank)."
          },
          {
            "id": "dig_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Công cụ miễn phí chính thức của Google giúp theo dõi trực tiếp thứ hạng từ khóa, lượt hiển thị tìm kiếm tự nhiên và phát hiện lỗi lập chỉ mục là gì?",
            "options": [
              {
                "id": "a",
                "text": "Google Search Console"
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
                "id": "d",
                "text": "Elementor"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Google Search Console là công cụ bắt buộc để quản trị sức khỏe SEO và hiệu suất tìm kiếm tự nhiên."
          },
          {
            "id": "dig_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Hành vi nào bị xem là **SEO Mũ đen (Black-hat SEO)** dễ khiến website bị Google phạt?",
            "options": [
              {
                "id": "a",
                "text": "Viết bài hướng dẫn chuyên sâu trả lời đúng câu hỏi người dùng"
              },
              {
                "id": "b",
                "text": "Nhồi nhét từ khóa vô nghĩa (Keyword Stuffing) và mua hàng loạt backlink spam"
              },
              {
                "id": "c",
                "text": "Tối ưu giao diện thân thiện với điện thoại di động"
              },
              {
                "id": "d",
                "text": "Gửi sơ đồ trang web sitemap.xml lên Google Search Console"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nhồi nhét từ khóa và mua backlink rác vi phạm chính sách chống spam của Google."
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
                "id": "b",
                "text": "SEO luôn hiển thị trên cùng trong vòng 5 phút sau khi đăng bài"
              },
              {
                "id": "c",
                "text": "Google Ads không cần nghiên cứu từ khóa"
              },
              {
                "id": "d",
                "text": "SEO chỉ hoạt động trên Facebook"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "SEO xây lưu lượng hữu cơ dài hạn (Owned); Google Ads mua vị trí hiển thị tức thì (Paid)."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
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
      "title": "Bài giảng Chương 4: Content Marketing & Ứng dụng AI",
      "summary": "Video Content Marketing Full Course + Inbound vs Outbound, Phễu TOFU–MOFU–BOFU, Công thức viết AIDA/PAS, Viral Content (STEPPS) & Viết Content bằng AI.",
      "contentText": "> *\"Content Marketing là phương pháp tạo ra và phân phối nội dung có giá trị, liên quan và nhất quán để thu hút khách hàng mục tiêu một cách tự nhiên.\"* — **Content Marketing Institute**\n\n## 1. Inbound vs Outbound Marketing & Phễu Nội dung TOFU–MOFU–BOFU\n- **Outbound Marketing (*Đẩy*)**: Chủ động ngắt quãng người xem bằng quảng cáo banner, TVC, cold call.\n- **Inbound Marketing (*Hút*)**: Thu hút khách hàng tự tìm đến nhờ nội dung hữu ích (Blog SEO, Video hướng dẫn, Ebook, Podcast).\n- **Phễu nội dung 3 tầng**:\n  - **TOFU (*Top of Funnel — Nhận biết*)**: Blog kiến thức, Video ngắn giải trí/giáo dục, Infographic.\n  - **MOFU (*Middle — Cân nhắc*)**: So sánh sản phẩm, Case study, Webinar, Checklist miễn phí.\n  - **BOFU (*Bottom — Chuyển đổi*)**: Review chi tiết, Bảng giá, Demo dùng thử, Ưu đãi giới hạn.\n\n## 2. Hai Công thức Viết Copywriting Kinh điển & Viral Content (STEPPS)\n| Công thức | Cấu trúc từng bước | Ứng dụng tốt nhất |\n| :--- | :--- | :--- |\n| **AIDA** | **A**ttention (*Thu hút*) → **I**nterest (*Thích thú*) → **D**esire (*Khao khát*) → **A**ction (*Hành động*) | Bài bán hàng Facebook, Landing Page, Video quảng cáo |\n| **PAS** | **P**roblem (*Nêu nỗi đau*) → **A**gitate (*Khoét sâu hệ quả*) → **S**olution (*Đưa giải pháp*) | Email Marketing, bài giải quyết vấn đề, quảng cáo sản phẩm giải pháp |\n\n- **6 yếu tố Viral Content — STEPPS (Jonah Berger)**: *Social Currency* (Giá trị chia sẻ), *Triggers* (Gợi nhớ), *Emotion* (Cảm xúc mạnh), *Public* (Dễ bắt chước), *Practical Value* (Hữu ích thực tế), *Stories* (Câu chuyện cuốn hút).\n\n## 3. Viết Content bằng AI Có trách nhiệm & Hiệu quả\n- **Quy trình Human-in-the-Loop**: Dùng AI (ChatGPT, Gemini, Claude) để **nghiên cứu ý tưởng, lập dàn ý, gợi ý 10 tiêu đề A/B testing** — nhưng **con người bắt buộc biên tập giọng điệu thương hiệu (*Brand Voice*), kiểm chứng số liệu thật và thêm trải nghiệm thực tế (E-E-A-T)**.\n\n> [!EXAMPLE] Áp dụng công thức PAS viết Bài đăng Ngắn cho Ứng dụng Học Tiếng Anh\n> - **Problem**: *\"Học tiếng Anh 10 năm nhưng gặp khách hàng nước ngoài vẫn ấp úng không nói nên lời?\"*\n> - **Agitate**: *\"Mỗi lần bỏ lỡ cơ hội phỏng vấn công ty đa quốc gia vì rào cản giao tiếp là bạn đang tự đánh mất mức lương gấp đôi.\"*\n> - **Solution**: *\"Luyện phản xạ 15 phút mỗi ngày cùng gia sư AI 1–1. Đăng ký dùng thử 7 ngày miễn phí ngay hôm nay!\"*\n\n> [!TIP] Học thêm Chứng chỉ Miễn phí từ HubSpot\n> Khám phá khóa học *Content Marketing* & *Inbound Marketing* miễn phí cấp chứng chỉ quốc tế tại [HubSpot Academy](https://academy.hubspot.com/).\n\n> [!WARNING] Lỗi hay gặp khi dùng AI viết Content\n> Copy–paste nguyên văn bài AI viết chưa biên tập (đầy cụm từ sáo rỗng, thiếu số liệu thực tế và góc nhìn riêng) không chỉ làm khách hàng mất cảm tình mà còn khó xếp hạng cao trên Google vì thiếu trải nghiệm thực tế (*Experience* trong E-E-A-T).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Học viện Inbound miễn phí: [HubSpot Academy](https://academy.hubspot.com/).\n- Giáo trình gốc: [eMarketing (Rob Stokes — OTL)](https://open.umn.edu/opentextbooks/textbooks/emarketing-the-essential-guide-to-marketing-in-a-digital-world) — *Content Marketing Strategy*.",
      "config": {},
      "estimatedMinutes": 20,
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
      "id": "dig_i04_quiz",
      "moduleId": "dig_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Content Marketing & Ứng dụng AI (6 câu • 10 phút)",
      "summary": "Kiểm tra phân biệt Inbound/Outbound, phễu nội dung, công thức AIDA/PAS và sử dụng AI chuẩn mực.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "dig_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Bài viết *\"So sánh chi tiết 3 phần mềm kế toán phổ biến cho doanh nghiệp SME\"* phù hợp nhất với tầng nào của phễu nội dung?",
            "options": [
              {
                "id": "a",
                "text": "TOFU (Nhận biết sơ khai)"
              },
              {
                "id": "b",
                "text": "MOFU (Cân nhắc & đánh giá giải pháp)"
              },
              {
                "id": "c",
                "text": "Hậu mãi sau bán hàng"
              },
              {
                "id": "d",
                "text": "Thông báo nội bộ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nội dung so sánh chi tiết các giải pháp phục vụ khách hàng đang ở giai đoạn cân nhắc (MOFU)."
          },
          {
            "id": "dig_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong công thức copywriting **PAS**, chữ **A (Agitate)** có mục đích gì?",
            "options": [
              {
                "id": "a",
                "text": "Giảm giá sản phẩm ngay lập tức"
              },
              {
                "id": "b",
                "text": "Làm nổi bật hệ quả/nỗi đau nếu vấn đề không được giải quyết để tạo động lực hành động"
              },
              {
                "id": "c",
                "text": "Liệt kê lịch sử thành lập công ty"
              },
              {
                "id": "d",
                "text": "Chèn nhiều hashtag ngẫu nhiên"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Agitate giúp người đọc cảm nhận rõ tính cấp bách của vấn đề trước khi đón nhận Solution."
          },
          {
            "id": "dig_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Hoạt động nào sau đây là ví dụ điển hình của **Inbound Marketing**?",
            "options": [
              {
                "id": "a",
                "text": "Gọi điện thoại ngẫu nhiên chào mời mua bảo hiểm (Cold calling)"
              },
              {
                "id": "b",
                "text": "Xuất bản bộ Ebook và loạt bài Blog chuẩn SEO giải đáp thắc mắc khách hàng để họ tự tìm đến"
              },
              {
                "id": "c",
                "text": "Phát tờ rơi ngoài ngã tư"
              },
              {
                "id": "d",
                "text": "Gửi email rác hàng loạt tới danh sách mua lại"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Inbound thu hút khách hàng tự nguyện tìm đến thông qua nội dung hữu ích."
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
                "id": "b",
                "text": "Cảm xúc buồn ngủ, trung tính"
              },
              {
                "id": "c",
                "text": "Chỉ cần dùng văn bản thuần không hình ảnh"
              },
              {
                "id": "d",
                "text": "Nội dung càng khó hiểu càng dễ viral"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Các cảm xúc có mức độ kích hoạt cao (High-arousal emotions) thúc đẩy hành vi chia sẻ mạnh nhất."
          },
          {
            "id": "dig_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Cách ứng dụng AI (ChatGPT/Gemini) nào sau đây đảm bảo chất lượng và đạo đức nghề nghiệp Content Marketing?",
            "options": [
              {
                "id": "a",
                "text": "Cho AI viết tự động 100% và đăng ngay không cần đọc lại"
              },
              {
                "id": "b",
                "text": "Dùng AI lên ý tưởng, dàn ý và biến thể tiêu đề; sau đó biên tập, kiểm chứng số liệu và bổ sung trải nghiệm thật"
              },
              {
                "id": "c",
                "text": "Yêu cầu AI bịa đặt nhận xét 5 sao của khách hàng giả"
              },
              {
                "id": "d",
                "text": "Sao chép nguyên bài của đối thủ rồi nhờ AI đảo thứ tự câu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "AI là trợ lý tăng tốc, còn tính xác thực và bản sắc thương hiệu phải do con người chịu trách nhiệm."
          },
          {
            "id": "dig_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Trong công thức **AIDA**, thành phần cuối cùng **Action** thường được thể hiện bằng yếu tố nào?",
            "options": [
              {
                "id": "a",
                "text": "Lời kêu gọi hành động (Call-to-Action — CTA) cụ thể, rõ ràng"
              },
              {
                "id": "b",
                "text": "Mục lục bài viết"
              },
              {
                "id": "c",
                "text": "Tên tác giả"
              },
              {
                "id": "d",
                "text": "Đoạn mở đầu gây tò mò"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Action hướng dẫn chính xác bước tiếp theo khách hàng cần làm (VD: \"Đăng ký dùng thử ngay\")."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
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
      "title": "Bài giảng Chương 5: Marketing qua Mạng Xã hội (Social Media Marketing)",
      "summary": "Video Social Media Full Course + Hệ sinh thái MXH (Facebook, TikTok, Instagram, LinkedIn, YouTube), Lịch nội dung (Content Calendar) & Đo lường Engagement Rate.",
      "contentText": "> *\"Mạng xã hội không chỉ là kênh phát loa một chiều, mà là nơi thương hiệu lắng nghe, đối thoại và xây dựng cộng đồng trung thành.\"* — **Dave Chaffey**\n\n## 1. Chọn đúng Nền tảng Mạng Xã hội theo Đối tượng Mục tiêu\n| Nền tảng | Thế mạnh nổi bật | Định dạng ưu tiên |\n| :--- | :--- | :--- |\n| **Facebook** | Độ phủ rộng nhất tại VN, xây **Cộng đồng (Groups)** & chăm sóc qua Messenger | Bài viết đa phương tiện, Reels, Livestream, Groups |\n| **TikTok** | Thuật toán phân phối tự nhiên theo sở thích mạnh, bùng nổ **Shoppertainment** | Video dọc 15–60s (*Hook 3 giây đầu*), Livestream bán hàng |\n| **Instagram** | Trực quan thẩm mỹ cao (thời trang, F&B, làm đẹp, du lịch) | Reels, Carousel, Stories tương tác |\n| **LinkedIn** | Mạng lưới chuyên gia & **B2B** (tuyển dụng, phần mềm doanh nghiệp) | Bài phân tích chuyên môn, Case study, Carousel PDF |\n| **YouTube** | Công cụ tìm kiếm video lớn nhất thế giới, tuổi thọ nội dung dài | Video hướng dẫn chuyên sâu, Review, YouTube Shorts |\n\n## 2. Lập Kế hoạch Social Media & Công thức Đo lường\n- **Quy tắc phân bổ nội dung 80/20**: **$80\\%$** nội dung mang lại giá trị (giáo dục, giải trí, truyền cảm hứng, tương tác cộng đồng) và **$20\\%$** nội dung bán hàng trực tiếp.\n- **Tỷ lệ Tương tác (*Engagement Rate — ER*)**:\n$$\\text{ER (theo Reach)} = \\frac{\\text{Likes} + \\text{Comments} + \\text{Shares} + \\text{Saves}}{\\text{Reach (Người tiếp cận)}} \\times 100\\%$$\n- **Phân biệt Reach vs Impressions**: *Reach* là số **người dùng duy nhất** nhìn thấy bài đăng; *Impressions* là **tổng số lượt hiển thị** (1 người thấy 3 lần $\\Rightarrow$ Reach = 1, Impressions = 3).\n\n> [!EXAMPLE] Ví dụ tính Tỷ lệ Tương tác (ER) & Tần suất (Frequency)\n> Một bài đăng trên Fanpage đạt $\\text{Reach} = 10{,}000$ người, $\\text{Impressions} = 15{,}000$ lượt, với $320$ Likes, $45$ Comments và $35$ Shares:\n> - **Tổng tương tác** $= 320 + 45 + 35 = 400$.\n> - **Engagement Rate (theo Reach)** $= \\frac{400}{10{,}000} \\times 100\\% = 4.0\\%$.\n> - **Tần suất hiển thị (*Frequency*)** $= \\frac{15{,}000}{10{,}000} = 1.5$ lần/người.\n\n> [!TIP] Tối ưu 3 giây đầu cho Video ngắn (Reels / TikTok)\n> Trên mạng xã hội video dọc, **$3$ giây đầu tiên (*Hook*)** quyết định người xem có ở lại hay lướt qua. Hãy mở đầu bằng câu hỏi đánh trúng nỗi đau, hình ảnh đối lập hoặc kết quả gây bất ngờ thay vì intro logo kéo dài. Học thêm bài bản tại [Meta Blueprint](https://www.facebook.com/business/learn).\n\n> [!WARNING] Lỗi hay gặp khi đo lường Social Media\n> Chỉ chạy theo **Chỉ số ảo (*Vanity Metrics*)** như số lượt Like trang mà bỏ qua **lượt lưu (*Saves*), lượt chia sẻ (*Shares*), lượt nhấp về Website (*Referral Traffic*) và doanh số thực tế**.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Trung tâm đào tạo chính thức Meta: [Meta Blueprint](https://www.facebook.com/business/learn).\n- Giáo trình gốc: [eMarketing (Rob Stokes — OTL)](https://open.umn.edu/opentextbooks/textbooks/emarketing-the-essential-guide-to-marketing-in-a-digital-world) — *Social Media Marketing*.",
      "config": {},
      "estimatedMinutes": 20,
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
      "id": "dig_i05_quiz",
      "moduleId": "dig_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Social Media Marketing (6 câu • 10 phút)",
      "summary": "Kiểm tra tính toán ER/Frequency, phân biệt Reach/Impressions, chọn nền tảng và lịch nội dung.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "dig_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Một bài đăng trên Facebook có $\\text{Reach} = 5{,}000$ người và $\\text{Impressions} = 12{,}500$ lượt. Tần suất hiển thị trung bình (**Frequency**) là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "0.4"
              },
              {
                "id": "b",
                "text": "2.5 lần/người"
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
            "explanation": "$\\text{Frequency} = 12{,}500 / 5{,}000 = 2.5$ lần/người."
          },
          {
            "id": "dig_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Một bài viết đạt $20{,}000$ Reach và tổng cộng $600$ lượt tương tác (Likes + Comments + Shares + Saves). **Engagement Rate (theo Reach)** là:",
            "options": [
              {
                "id": "a",
                "text": "0.3%"
              },
              {
                "id": "b",
                "text": "3.0%"
              },
              {
                "id": "c",
                "text": "6.0%"
              },
              {
                "id": "d",
                "text": "30.0%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$\\text{ER} = (600 / 20{,}000) \\times 100\\% = 3.0\\%$."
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
                "id": "b",
                "text": "Pinterest"
              },
              {
                "id": "c",
                "text": "Snapchat"
              },
              {
                "id": "d",
                "text": "Twitch"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "LinkedIn là mạng xã hội chuyên nghiệp hàng đầu cho nhóm khách hàng doanh nghiệp (B2B)."
          },
          {
            "id": "dig_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Theo quy tắc **80/20** trong quản trị Fanpage, nếu đăng $10$ bài mỗi tuần thì nên có khoảng bao nhiêu bài tập trung bán hàng trực tiếp?",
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
                "id": "c",
                "text": "2 bài bán hàng, 8 bài chia sẻ giá trị/giải trí/tương tác"
              },
              {
                "id": "d",
                "text": "0 bài có liên quan đến sản phẩm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Quy tắc 80/20 giữ chân người theo dõi nhờ 80% nội dung giá trị và 20% bán hàng trực tiếp."
          },
          {
            "id": "dig_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Công cụ chính thức giúp quản trị viên theo dõi hiệu suất bài đăng, nhân khẩu học người theo dõi và khung giờ tương tác tốt nhất trên Facebook là gì?",
            "options": [
              {
                "id": "a",
                "text": "Meta Business Suite / Facebook Insights"
              },
              {
                "id": "b",
                "text": "Yoast SEO"
              },
              {
                "id": "c",
                "text": "WordPress Elementor"
              },
              {
                "id": "d",
                "text": "Google Docs"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Meta Business Suite / Facebook Insights cung cấp số liệu chi tiết về Reach, tương tác và đối tượng trang."
          },
          {
            "id": "dig_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Yếu tố nào quyết định lớn nhất việc người dùng dừng lại xem tiếp một video ngắn (TikTok/Reels) thay vì lướt qua?",
            "options": [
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
              },
              {
                "id": "d",
                "text": "Không có phụ đề chữ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "3 giây đầu (Hook) là điểm quyết định giữ chân người xem trên các nền tảng video ngắn."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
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
      "title": "Bài giảng Chương 6: Quảng cáo Trực tuyến (Google Ads, Facebook Ads & Remarketing)",
      "summary": "Video Google Ads Full Course + Google Search vs GDN vs Facebook Ads, Công thức Ad Rank & Quality Score, Remarketing và các chỉ số CPM, CPC, CTR, CPA, ROAS.",
      "contentText": "> *\"Quảng cáo số mạnh ở khả năng đo lường từng đồng chi phí — nhưng bạn chỉ thắng khi kết hợp đúng mục tiêu, đúng thông điệp và đúng trang đích.\"* — **Perry Marshall**\n\n## 1. Hệ sinh thái Quảng cáo Trực tuyến Chủ lực\n- **Google Search Ads (*Quảng cáo Tìm kiếm*)**: Đón đầu **nhu cầu chủ động** khi khách đang gõ từ khóa tìm mua. Thứ hạng hiển thị quyết định bởi:\n$$\\text{Ad Rank} = \\text{Giá thầu tối đa (Max CPC)} \\times \\text{Điểm chất lượng (Quality Score)}$$\nTrong đó **Quality Score (1–10)** phụ thuộc: *CTR dự kiến*, *Độ liên quan mẫu quảng cáo* và *Trải nghiệm trang đích*.\n- **Google Display Network (GDN) & Web Banner**: Phủ rộng nhận diện thương hiệu trên hàng triệu website, báo điện tử và YouTube.\n- **Facebook / Meta Ads**: Tạo **nhu cầu chủ động** nhờ nhắm mục tiêu sâu theo nhân khẩu học, sở thích, hành vi và tệp *Lookalike Audience*.\n- **Remarketing (*Tiếp thị lại*)**: Gắn mã **Meta Pixel / Google Tag** để hiển thị lại quảng cáo riêng cho người đã từng vào website hoặc bỏ quên giỏ hàng — giúp tăng tỷ lệ chuyển đổi mạnh với chi phí thấp.\n\n## 2. Bộ 5 Công thức Đo lường Hiệu quả Quảng cáo Trực tuyến\n| Chỉ số | Công thức KaTeX | Ý nghĩa quản trị |\n| :--- | :--- | :--- |\n| **CTR** (*Tỷ lệ nhấp*) | $\\text{CTR} = \\frac{\\text{Clicks}}{\\text{Impressions}} \\times 100\\%$ | Đánh giá sức hấp dẫn của mẫu quảng cáo |\n| **CPC** (*Giá mỗi nhấp*) | $\\text{CPC} = \\frac{\\text{Tổng chi phí}}{\\text{Clicks}}$ | Chi phí mang 1 khách truy cập về trang đích |\n| **CPM** (*Giá 1.000 hiển thị*) | $\\text{CPM} = \\frac{\\text{Tổng chi phí}}{\\text{Impressions}} \\times 1{,}000$ | Chi phí phủ sóng nhận diện thương hiệu |\n| **CPA** (*Giá mỗi chuyển đổi*) | $\\text{CPA} = \\frac{\\text{Tổng chi phí}}{\\text{Conversions}}$ | Chi phí để có 1 đơn hàng / 1 khách đăng ký |\n| **ROAS** (*Doanh thu trên chi phí Ads*) | $\\text{ROAS} = \\frac{\\text{Doanh thu từ Ads}}{\\text{Chi phí Ads}}$ | Mỗi 1 đồng quảng cáo mang về bao nhiêu đồng doanh thu |\n\n> [!EXAMPLE] Bài tập Tính trọn bộ CTR, CPC, CPA & ROAS\n> Một chiến dịch Google Search Ads chi **$10{,}000{,}000\\text{ VNĐ}$**, đạt $50{,}000$ lượt hiển thị, $2{,}000$ lượt nhấp chuột và mang về $50$ đơn hàng với tổng doanh thu **$45{,}000{,}000\\text{ VNĐ}$**:\n> - $\\text{CTR} = \\frac{2{,}000}{50{,}000} \\times 100\\% = 4.0\\%$.\n> - $\\text{CPC} = \\frac{10{,}000{,}000}{2{,}000} = 5{,}000\\text{ VNĐ/nhấp}$.\n> - $\\text{CPA} = \\frac{10{,}000{,}000}{50} = 200{,}000\\text{ VNĐ/đơn}$.\n> - $\\text{ROAS} = \\frac{45{,}000{,}000}{10{,}000{,}000} = 4.5\\text{x}$ (mỗi 1 đồng Ads tạo ra $4.5$ đồng doanh thu).\n\n> [!TIP] Tối ưu Google Ads bằng Từ khóa Phủ định (*Negative Keywords*)\n> Khi chạy Google Search Ads bán *\"khóa học thiết kế đồ họa\"*, hãy thêm từ khóa phủ định như `miễn phí`, `crack`, `tuyển dụng` để không đốt ngân sách vào những lượt nhấp không có ý định mua. Luyện thêm tại [Google Skillshop](https://skillshop.withgoogle.com/).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Rất nhiều sinh viên nhầm **ROAS** với **ROI**: **ROAS** chỉ lấy *Doanh thu / Chi phí quảng cáo* (chưa trừ giá vốn hàng bán và chi phí vận hành); còn **ROI** tính trên *Lợi nhuận ròng / Tổng chi phí đầu tư*.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Đào tạo chính thức Google Ads: [Google Skillshop](https://skillshop.withgoogle.com/).\n- Đào tạo chính thức Facebook Ads: [Meta Blueprint](https://www.facebook.com/business/learn).",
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
      "id": "dig_i06_quiz",
      "moduleId": "dig_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Quảng cáo Trực tuyến & Đo lường Ads (6 câu • 10 phút)",
      "summary": "Kiểm tra tính toán CTR, CPC, CPA, ROAS, Ad Rank và chiến lược Remarketing.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "dig_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Một mẫu quảng cáo có $20{,}000$ lượt hiển thị và $500$ lượt nhấp chuột. Tỷ lệ nhấp (**CTR**) là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "0.25%"
              },
              {
                "id": "b",
                "text": "2.5%"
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
            "explanation": "$\\text{CTR} = (500 / 20{,}000) \\times 100\\% = 2.5\\%$."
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
                "id": "c",
                "text": "4.0"
              },
              {
                "id": "d",
                "text": "24.0"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "$\\text{ROAS} = 32{,}000{,}000 / 8{,}000{,}000 = 4.0$."
          },
          {
            "id": "dig_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Trên Google Search Ads, nhà quảng cáo A đặt giá thầu $10{,}000$đ với Quality Score = $9$; nhà quảng cáo B đặt giá thầu $15{,}000$đ với Quality Score = $5$. Ai có **Ad Rank** cao hơn?",
            "options": [
              {
                "id": "a",
                "text": "Nhà quảng cáo A (Ad Rank = 90.000 > 75.000)"
              },
              {
                "id": "b",
                "text": "Nhà quảng cáo B vì đặt giá thầu cao hơn"
              },
              {
                "id": "c",
                "text": "Bằng nhau"
              },
              {
                "id": "d",
                "text": "Không thể so sánh"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ad Rank A $= 10{,}000 \\times 9 = 90{,}000 >$ Ad Rank B $= 15{,}000 \\times 5 = 75{,}000$ — Quality Score cao giúp thắng với giá rẻ hơn!"
          },
          {
            "id": "dig_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Khách hàng vào xem đôi giày trên website rồi rời đi, sau đó lướt báo mạng và Facebook liên tục thấy quảng cáo đúng đôi giày đó kèm mã giảm 10%. Đây là kỹ thuật nào?",
            "options": [
              {
                "id": "a",
                "text": "SEO Off-page"
              },
              {
                "id": "b",
                "text": "Remarketing / Retargeting (Tiếp thị lại)"
              },
              {
                "id": "c",
                "text": "Cold Email"
              },
              {
                "id": "d",
                "text": "Affiliate Marketing"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Theo đuổi lại khách đã ghé thăm website bằng Pixel/Tag là Remarketing."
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
                "id": "c",
                "text": "40.000 VNĐ"
              },
              {
                "id": "d",
                "text": "400.000 VNĐ"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "$\\text{CPM} = (4{,}000{,}000 / 100{,}000) \\times 1{,}000 = 40{,}000$ VNĐ."
          },
          {
            "id": "dig_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Điểm mạnh nhất của **Google Search Ads** so với **Facebook Ads** là gì?",
            "options": [
              {
                "id": "a",
                "text": "Đón đầu chính xác khách hàng đang có nhu cầu tìm kiếm chủ động ngay tại thời điểm phát sinh ý định mua"
              },
              {
                "id": "b",
                "text": "Không bao giờ mất phí quảng cáo"
              },
              {
                "id": "c",
                "text": "Hiển thị video dài 10 phút trên bảng tin"
              },
              {
                "id": "d",
                "text": "Không cần tạo trang đích"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Google Search Ads bắt đúng ý định tìm kiếm chủ động (Pull), còn Facebook Ads mạnh về gợi mở nhu cầu (Push)."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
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
      "title": "Bài giảng Chương 7: Email Marketing & Quản trị Quan hệ Khách hàng (e-CRM)",
      "summary": "Video Mailchimp Tutorial + Permission-based Email, Open Rate/CTR, Mailchimp Automation, Quản trị quan hệ khách hàng trực tuyến (e-CRM), Mô hình IDIC & Giá trị vòng đời CLV.",
      "contentText": "> *\"Chi phí để tìm một khách hàng mới cao gấp 5 lần chi phí giữ chân khách hàng hiện tại — Email Marketing và e-CRM là động cơ sinh lời bền vững nhất.\"* — **Peppers & Rogers**\n\n## 1. Email Marketing Hiệu quả & Chuẩn Xin phép (*Permission-based*)\n- **4 loại Email chính**: *Welcome Email* (Chào mừng khi vừa đăng ký), *Newsletter* (Bản tin giá trị định kỳ), *Promotional* (Khuyến mãi/ra mắt sản phẩm), và *Transactional / Automation* (Xác nhận đơn hàng, nhắc giỏ hàng bỏ quên).\n- **Xây dựng danh sách sạch (*Opt-in*)**: Tuyệt đối **không mua danh sách email trôi nổi** (dễ rơi vào Spam và vi phạm luật bảo vệ dữ liệu); hãy dùng **Lead Magnet** (Ebook, mã giảm giá, checklist miễn phí) gắn form **Mailchimp** trên website.\n- **2 chỉ số đo lường cốt lõi**:\n$$\\text{Open Rate} = \\frac{\\text{Số email được mở}}{\\text{Số email gửi thành công}} \\times 100\\% \\qquad \\text{CTR} = \\frac{\\text{Số lượt nhấp link}}{\\text{Số email gửi thành công}} \\times 100\\%$$\n\n## 2. Quản trị Quan hệ Khách hàng Trực tuyến (e-CRM) & Mô hình IDIC\n- **e-CRM (*Electronic Customer Relationship Management*)**: Ứng dụng công nghệ và dữ liệu số để cá nhân hóa tương tác, tăng sự gắn kết và tối đa hóa **Giá trị vòng đời khách hàng (*Customer Lifetime Value — CLV*)**.\n- **Mô hình 4 bước IDIC (Peppers & Rogers)**:\n  1. **I — Identify (*Nhận diện*)**: Thu thập dữ liệu định danh và hành vi khách hàng xuyên suốt các điểm chạm.\n  2. **D — Differentiate (*Phân loại*)**: Phân khúc khách hàng theo giá trị (RFM: *Recency – Frequency – Monetary*) và nhu cầu.\n  3. **I — Interact (*Tương tác*)**: Giao tiếp 2 chiều đúng lúc, đúng kênh (Email Automation, Chatbot, CSKH).\n  4. **C — Customize (*Cá nhân hóa*)**: Điều chỉnh sản phẩm, ưu đãi và nội dung riêng cho từng nhóm khách hàng.\n\n> [!EXAMPLE] Ví dụ tính Open Rate, CTR & Giá trị Vòng đời Khách hàng (CLV)\n> 1. Chiến dịch Mailchimp gửi thành công $2{,}000$ email, có $560$ người mở và $80$ người bấm vào link bài blog:\n>    - $\\text{Open Rate} = \\frac{560}{2{,}000} \\times 100\\% = 28.0\\%$ (rất tốt so với trung bình ngành $20\\%$) và $\\text{CTR} = \\frac{80}{2{,}000} \\times 100\\% = 4.0\\%$.\n> 2. Một khách hàng trung bình mua $400{,}000\\text{ VNĐ/đơn}$, mua $5$ lần/năm và gắn bó $3$ năm $\\Rightarrow \\text{CLV} = 400{,}000 \\times 5 \\times 3 = 6{,}000{,}000\\text{ VNĐ}$.\n\n> [!TIP] Thực hành Mailchimp cho Dự án Chương 9\n> Trong Mailchimp, hãy thiết lập **Double Opt-in**, cá nhân hóa tiêu đề bằng thẻ tên `*|FNAME|*`, thử nghiệm A/B 2 dòng tiêu đề (*Subject Line*) và luôn giữ nút **Unsubscribe** rõ ràng ở chân email để duy trì độ uy tín tên miền gửi (*Sender Reputation*).\n\n> [!WARNING] Lỗi hay gặp khi làm Email Marketing\n> Gửi cùng một email bán hàng khô khan cho toàn bộ danh sách mà không phân khúc (*Segmentation*) khiến tỷ lệ hủy đăng ký tăng vọt và bị Gmail đẩy thẳng vào hộp thư **Spam**.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Học viện Email & CRM miễn phí: [HubSpot Academy](https://academy.hubspot.com/).\n- Giáo trình gốc: [eMarketing (Rob Stokes — OTL)](https://open.umn.edu/opentextbooks/textbooks/emarketing-the-essential-guide-to-marketing-in-a-digital-world) — *Email Marketing & CRM*.",
      "config": {},
      "estimatedMinutes": 22,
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
      "id": "dig_i07_quiz",
      "moduleId": "dig_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 7: Email Marketing & e-CRM (6 câu • 10 phút)",
      "summary": "Kiểm tra tính Open Rate, CLV, quy trình Mailchimp và mô hình e-CRM IDIC.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "dig_q07_1",
            "type": "SINGLE_CHOICE",
            "content": "Một bản tin Mailchimp gửi thành công tới $4{,}000$ người đăng ký và có $1{,}000$ người mở email. Tỷ lệ mở (**Open Rate**) là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "4%"
              },
              {
                "id": "b",
                "text": "25%"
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
            "explanation": "$\\text{Open Rate} = (1{,}000 / 4{,}000) \\times 100\\% = 25\\%$."
          },
          {
            "id": "dig_q07_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong mô hình **IDIC** của quản trị quan hệ khách hàng (e-CRM), bước **Differentiate** tập trung vào việc gì?",
            "options": [
              {
                "id": "a",
                "text": "Gửi cùng 1 thông điệp giống hệt nhau cho tất cả mọi người"
              },
              {
                "id": "b",
                "text": "Phân loại, phân khúc khách hàng theo giá trị đóng góp và nhu cầu khác nhau"
              },
              {
                "id": "c",
                "text": "Xóa bỏ toàn bộ dữ liệu khách hàng cũ"
              },
              {
                "id": "d",
                "text": "Thiết kế logo mới cho doanh nghiệp"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Differentiate phân tách khách hàng theo giá trị (VD: VIP vs mới) và nhu cầu để cá nhân hóa phù hợp."
          },
          {
            "id": "dig_q07_3",
            "type": "SINGLE_CHOICE",
            "content": "Một khách hàng trung bình chi $500{,}000$ VNĐ/đơn, mua $4$ lần/năm và duy trì trong $2.5$ năm. Giá trị vòng đời (**CLV**) theo doanh thu là:",
            "options": [
              {
                "id": "a",
                "text": "2.000.000 VNĐ"
              },
              {
                "id": "b",
                "text": "5.000.000 VNĐ"
              },
              {
                "id": "c",
                "text": "1.250.000 VNĐ"
              },
              {
                "id": "d",
                "text": "10.000.000 VNĐ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$\\text{CLV} = 500{,}000 \\times 4 \\times 2.5 = 5{,}000{,}000$ VNĐ."
          },
          {
            "id": "dig_q07_4",
            "type": "SINGLE_CHOICE",
            "content": "Email tự động gửi tới khách hàng sau 2 giờ kể từ khi họ thêm sản phẩm vào giỏ nhưng chưa thanh toán gọi là loại email nào?",
            "options": [
              {
                "id": "a",
                "text": "Email nhắc giỏ hàng bỏ quên (Abandoned Cart Automation)"
              },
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
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Abandoned Cart Email là chuỗi tự động hóa có tỷ lệ chuyển đổi cao nhất trong thương mại điện tử."
          },
          {
            "id": "dig_q07_5",
            "type": "SINGLE_CHOICE",
            "content": "Cơ chế **Double Opt-in** trong Mailchimp có tác dụng gì?",
            "options": [
              {
                "id": "a",
                "text": "Gửi mỗi bản tin 2 lần liên tiếp"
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
                "id": "d",
                "text": "Ẩn nút hủy đăng ký"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Double Opt-in giữ danh sách email cực kỳ sạch, tăng tỷ lệ mở và giảm mạnh tỷ lệ bị báo cáo Spam."
          },
          {
            "id": "dig_q07_6",
            "type": "SINGLE_CHOICE",
            "content": "Mục tiêu cao nhất của **e-CRM** trong Digital Marketing là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tăng số lần gửi quảng cáo làm phiền khách hàng"
              },
              {
                "id": "b",
                "text": "Xây dựng mối quan hệ bền vững, nâng cao lòng trung thành và tối đa hóa giá trị vòng đời khách hàng (CLV)"
              },
              {
                "id": "c",
                "text": "Thay thế hoàn toàn sản phẩm bằng email"
              },
              {
                "id": "d",
                "text": "Chỉ tập trung vào khách hàng mua 1 lần rồi bỏ đi"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "e-CRM hướng đến duy trì sự hài lòng, mua lặp lại và biến khách hàng thành người ủng hộ thương hiệu."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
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
      "title": "Bài giảng Chương 8: Lập Kế hoạch Digital Marketing (SOSTAC & SMART)",
      "summary": "Video Performance Marketing + Khung hoạch định SOSTAC (PR Smith), Chân dung Khách hàng (Buyer Persona), Mục tiêu SMART, Phân bổ ngân sách & Hệ thống KPI.",
      "contentText": "> *\"Một chiến thuật không có chiến lược chỉ là sự ồn ào trước thất bại — khung SOSTAC giúp biến ý tưởng rời rạc thành kế hoạch đo lường được.\"* — **PR Smith**\n\n## 1. Khung Lập Kế hoạch Digital Marketing Chuẩn Quốc tế — SOSTAC\n| Bước | Câu hỏi trọng tâm | Sản phẩm đầu ra |\n| :--- | :--- | :--- |\n| **S — Situation** (*Hiện trạng*) | Ta đang ở đâu? | Phân tích SWOT, Đối thủ, Audit Website/Social hiện tại |\n| **O — Objectives** (*Mục tiêu*) | Ta muốn đến đâu? | Hệ thống mục tiêu **SMART** (tăng Traffic, Leads, Doanh thu) |\n| **S — Strategy** (*Chiến lược*) | Làm sao để đến đó? | **STP** (*Segmentation – Targeting – Positioning*), **Buyer Persona**, Big Idea |\n| **T — Tactics** (*Chiến thuật*) | Dùng công cụ cụ thể nào? | Phối hợp SEO, Content, Social, Google/Facebook Ads, Email |\n| **A — Action** (*Thực thi*) | Ai làm gì, khi nào, ngân sách bao nhiêu? | Gantt Chart tiến độ, Bảng phân bổ ngân sách, Phân công nhân sự |\n| **C — Control** (*Kiểm soát*) | Làm sao biết đang đi đúng hướng? | Dashboard KPI theo tuần/tháng trên **GA4**, Search Console, Ads Manager |\n\n## 2. Thiết lập Mục tiêu SMART & Chân dung Khách hàng (*Buyer Persona*)\n- **SMART**: **S**pecific (*Cụ thể*), **M**easurable (*Đo lường được*), **A**chievable (*Khả thi*), **R**elevant (*Phù hợp*), **T**ime-bound (*Có thời hạn*).\n- **Buyer Persona**: Hồ sơ bán hư cấu dựa trên dữ liệu thật gồm: *Nhân khẩu học, Hành vi online, Nỗi đau (Pain Points), Mục tiêu và Rào cản mua hàng*.\n- **Dự báo phễu ngược (*Reverse Funnel Math*)**: Từ mục tiêu doanh thu $\\to$ số đơn hàng cần đạt $\\to$ số lượt truy cập cần thiết $\\to$ ngân sách quảng cáo dự kiến.\n\n> [!EXAMPLE] Ví dụ Dự báo Ngân sách Chiến dịch theo Phễu ngược\n> Mục tiêu SMART: Đạt **$100$ đơn hàng** trong 30 ngày qua Google Search Ads.\n> - Tỷ lệ chuyển đổi trang đích ước tính $\\text{CR} = 2.5\\% \\Rightarrow$ Cần $\\frac{100}{0.025} = 4{,}000$ lượt nhấp chuột.\n> - Giá thầu trung bình ước tính $\\text{CPC} = 4{,}000\\text{ VNĐ} \\Rightarrow$ **Ngân sách dự kiến** $= 4{,}000 \\times 4{,}000 = 16{,}000{,}000\\text{ VNĐ}$ ($\\text{CPA mục tiêu} = 160{,}000\\text{ VNĐ/đơn}$).\n\n> [!TIP] Góc nhìn Quản trị Hiệu suất\n> Luôn dành **$10\\text{–}15\\%$ tổng ngân sách** làm quỹ thử nghiệm (*A/B Testing*) cho các nhóm đối tượng và mẫu sáng tạo mới trong 7 ngày đầu trước khi dồn ngân sách vào nhóm có CPA thấp nhất.\n\n> [!WARNING] Lỗi hay gặp khi lập Kế hoạch Digital Marketing\n> Đặt mục tiêu mơ hồ kiểu *\"Tăng độ nhận diện thương hiệu và bán thật nhiều hàng\"* (không đo được bằng số liệu và không có thời hạn) hoặc chọn dàn trải 8 kênh cùng lúc với ngân sách quá nhỏ khiến không kênh nào đạt hiệu quả.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Giáo trình gốc: [eMarketing (Rob Stokes — OTL)](https://open.umn.edu/opentextbooks/textbooks/emarketing-the-essential-guide-to-marketing-in-a-digital-world) — *Digital Marketing Strategy*.\n- Bổ trợ: [OpenStax Principles of Marketing](https://openstax.org/details/books/principles-marketing).",
      "config": {},
      "estimatedMinutes": 22,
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
      "id": "dig_i08_quiz",
      "moduleId": "dig_m08",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 8: Hoạch định Kế hoạch Digital Marketing (6 câu • 10 phút)",
      "summary": "Kiểm tra khung SOSTAC, mục tiêu SMART, Buyer Persona và tính dự báo ngân sách chiến dịch.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "dig_q08_1",
            "type": "SINGLE_CHOICE",
            "content": "Mục tiêu nào sau đây đáp ứng ĐẦY ĐỦ tiêu chuẩn **SMART**?",
            "options": [
              {
                "id": "a",
                "text": "Tăng doanh số bán hàng online thật nhiều trong thời gian tới"
              },
              {
                "id": "b",
                "text": "Tăng lượng truy cập tự nhiên (Organic Traffic) vào website thêm 30% (từ 5.000 lên 6.500 lượt/tháng) trong vòng 3 tháng tới"
              },
              {
                "id": "c",
                "text": "Xây dựng Fanpage đẹp và chuyên nghiệp hơn đối thủ"
              },
              {
                "id": "d",
                "text": "Chạy quảng cáo trên mọi nền tảng mạng xã hội"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đáp án B có đủ: Cụ thể (Organic Traffic), Đo lường (+30%, 5.000→6.500), Khả thi, Phù hợp và Có thời hạn (3 tháng)."
          },
          {
            "id": "dig_q08_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong khung lập kế hoạch **SOSTAC**, việc chọn sử dụng SEO, Google Ads, Facebook Reels và Mailchimp thuộc bước nào?",
            "options": [
              {
                "id": "a",
                "text": "Situation (Hiện trạng)"
              },
              {
                "id": "b",
                "text": "Tactics (Chiến thuật & công cụ triển khai)"
              },
              {
                "id": "c",
                "text": "Control (Kiểm soát)"
              },
              {
                "id": "d",
                "text": "Objectives (Mục tiêu)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Các kênh và công cụ chi tiết nằm ở bước Tactics (Chiến thuật)."
          },
          {
            "id": "dig_q08_3",
            "type": "SINGLE_CHOICE",
            "content": "Doanh nghiệp đặt mục tiêu $200$ khách hàng điền form đăng ký với $\\text{CR} = 4\\%$ và $\\text{CPC} = 5{,}000$ VNĐ. Cần bao nhiêu lượt nhấp và ngân sách dự kiến là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "5.000 lượt nhấp — 25.000.000 VNĐ"
              },
              {
                "id": "b",
                "text": "800 lượt nhấp — 4.000.000 VNĐ"
              },
              {
                "id": "c",
                "text": "2.000 lượt nhấp — 10.000.000 VNĐ"
              },
              {
                "id": "d",
                "text": "10.000 lượt nhấp — 50.000.000 VNĐ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Số nhấp $= 200 / 0.04 = 5{,}000$; Ngân sách $= 5{,}000 \\times 5{,}000 = 25{,}000{,}000$ VNĐ."
          },
          {
            "id": "dig_q08_4",
            "type": "SINGLE_CHOICE",
            "content": "Nguyên tắc vàng khi tiến hành **A/B Testing** trên Landing Page hoặc mẫu quảng cáo là gì?",
            "options": [
              {
                "id": "a",
                "text": "Thay đổi đồng thời 10 yếu tố khác nhau giữa bản A và bản B"
              },
              {
                "id": "b",
                "text": "Chỉ thay đổi 1 biến số duy nhất tại một thời điểm để xác định chính xác nguyên nhân tạo ra khác biệt hiệu suất"
              },
              {
                "id": "c",
                "text": "Chỉ thử nghiệm trên 3 người xem"
              },
              {
                "id": "d",
                "text": "Chạy bản A vào mùa hè và bản B vào mùa đông"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "A/B Testing khoa học chỉ thay đổi 1 yếu tố trên 2 mẫu chạy song song để loại trừ nhiễu."
          },
          {
            "id": "dig_q08_5",
            "type": "SINGLE_CHOICE",
            "content": "Chữ **C (Control)** trong khung **SOSTAC** chịu trách nhiệm về nội dung nào?",
            "options": [
              {
                "id": "a",
                "text": "Thiết kế logo thương hiệu"
              },
              {
                "id": "b",
                "text": "Theo dõi KPI, phân tích dữ liệu đo lường (GA4, Ads) và điều chỉnh chiến dịch kịp thời"
              },
              {
                "id": "c",
                "text": "Viết nội dung bài blog đầu tiên"
              },
              {
                "id": "d",
                "text": "Mua tên miền website"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Control thiết lập hệ thống đo lường, tần suất báo cáo KPI và cơ chế tối ưu liên tục."
          },
          {
            "id": "dig_q08_6",
            "type": "SINGLE_CHOICE",
            "content": "Xây dựng **Buyer Persona** nên dựa chủ yếu vào nguồn nào để chính xác nhất?",
            "options": [
              {
                "id": "a",
                "text": "Cảm tính chủ quan của đội ngũ marketing"
              },
              {
                "id": "b",
                "text": "Dữ liệu khách hàng thực tế, khảo sát, phỏng vấn và phân tích từ GA4/Social Insights"
              },
              {
                "id": "c",
                "text": "Sao chép chân dung khách hàng của một ngành hoàn toàn khác"
              },
              {
                "id": "d",
                "text": "Chỉ cần biết độ tuổi mà không cần biết nỗi đau (pain points)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Buyer Persona chuẩn phải được xây dựng từ dữ liệu thực và insight khách hàng thật."
          }
        ]
      },
      "estimatedMinutes": 10,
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
      "id": "dig_i08_assign",
      "moduleId": "dig_m08",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Thuyết trình Nhóm (20%): Kế hoạch Chiến dịch Digital Marketing (SOSTAC)",
      "summary": "Nộp link Slide thuyết trình Kế hoạch Digital Marketing (Google Slides / Canva) chấm theo đúng Rubric Thuyết trình của Đề cương 078220.",
      "contentText": "## Yêu cầu Bài tập Thuyết trình Nhóm (20% Tổng điểm)\n- **Nhiệm vụ**: Xây dựng và thuyết trình **Kế hoạch Digital Marketing 3 tháng** theo khung **SOSTAC** cho một doanh nghiệp hoặc dự án khởi nghiệp số.\n- **Nội dung bắt buộc**:\n  1. Phân tích hiện trạng (SWOT, đối thủ) & **Buyer Persona** chi tiết.\n  2. Mục tiêu **SMART** và thông điệp chủ đạo (*Big Idea*).\n  3. Chiến thuật phối hợp kênh (Website, SEO, Content, Social, Google/Facebook Ads, Email) + Bảng phân bổ ngân sách & dự báo KPI.\n- **Hình thức nộp**: Dán link Google Slides / Canva (chế độ công khai xem).",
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
      "sortOrder": 3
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
      "title": "Bài giảng Chương 9: Dự án Tích hợp Đa kênh (30 Bước) & Đo lường GA4",
      "summary": "Video Google Analytics 4 (Analytics Mania) + Hệ thống đo lường GA4 & UTM Tracking, Checklist thực thi 30 bước từ Đề cương 078220 & Tổng hợp báo cáo đa kênh.",
      "contentText": "> *\"Những gì không đo lường được thì không thể tối ưu — Google Analytics 4 và UTM biến mọi hoạt động đa kênh thành con số biết nói.\"* — **Analytics Mania**\n\n## 1. Đo lường Đa kênh với Google Analytics 4 (GA4) & Tham số UTM\n- **Mô hình dữ liệu hướng Sự kiện (*Event-based*) của GA4**: Mọi tương tác (xem trang `page_view`, cuộn trang `scroll`, bấm nút, điền form `generate_lead`, mua hàng `purchase`) đều được ghi nhận là **Events** và đánh dấu các sự kiện quan trọng thành **Key Events (*Conversions*)**.\n- **Gắn thẻ UTM (*Urchin Tracking Module*)**: Thêm tham số vào cuối URL khi chia sẻ link trên Facebook, Email Mailchimp hay Quảng cáo để GA4 biết chính xác kênh nào mang lại chuyển đổi:\n  - `utm_source` (*Nguồn*: `facebook`, `mailchimp`, `google`)\n  - `utm_medium` (*Loại kênh*: `social`, `email`, `cpc`)\n  - `utm_campaign` (*Tên chiến dịch*: `ra_mat_sp_2026`)\n\n## 2. Checklist 5 Giai đoạn Thực thi Dự án Đa kênh (30 Bước Chuẩn Đề cương 078220)\n| Giai đoạn | Hạng mục thực thi bắt buộc (theo Đề cương 078220) |\n| :--- | :--- |\n| **1. Website & Blog** (Bước 1–2) | Dựng **WordPress** tối thiểu **5 trang** (*Trang chủ, Giới thiệu, Sản phẩm/Dịch vụ, Blog, Liên hệ có form Mailchimp*) + viết ít nhất **3 bài Blog gốc** ($\\ge 300$ từ, có ảnh/video) |\n| **2. Đo lường & SEO** (Bước 3–6) | Gắn mã **Google Analytics 4 (GA4)** toàn trang + đăng ký Google Search Console + nghiên cứu **$\\ge 3$ từ khóa** + tối ưu SEO 3 bài blog bằng **Yoast SEO** |\n| **3. Quảng cáo Tìm kiếm** (Bước 7–9) | Thiết lập tài khoản **Google Ads**, liên kết với GA4 và cấu hình tối thiểu **1 chiến dịch Search Ads** theo bộ từ khóa đã chọn |\n| **4. Mạng Xã hội** (Bước 10–21) | Tạo **Fanpage Facebook** liên kết Website + chia sẻ **3 bài blog** + đăng thêm **12 bài ngắn** (tổng **15 bài**), tham gia **$\\ge 3$ nhóm cộng đồng**, chạy quảng cáo bài đăng & đo bằng **Facebook Insights + GA4** |\n| **5. Email Marketing** (Bước 22–30) | Thiết lập **Mailchimp**, tạo Audience & nhúng **Form đăng ký** lên Website + chạy chiến dịch mời đăng ký + gửi **Bản tin Newsletter** giới thiệu 3 bài blog + đọc báo cáo **Mailchimp & GA4** |\n\n> [!EXAMPLE] Ví dụ Đường dẫn Gắn thẻ UTM chuẩn cho Bản tin Mailchimp\n> `https://mybrand.vn/blog/cach-pha-ca-phe/?utm_source=mailchimp&utm_medium=email&utm_campaign=newsletter_thang12`\n> Khi khách nhấp link này vào đọc blog và đăng ký form, báo cáo *Traffic Acquisition* trên **GA4** sẽ tự động ghi nhận chuyển đổi thuộc về chiến dịch `newsletter_thang12` của kênh Email!\n\n> [!TIP] Kiểm tra Đạo đức & Bảo vệ Dữ liệu Người dùng (CLO5)\n> Khi cài đặt GA4, Meta Pixel và thu thập email khách hàng, hãy bổ sung trang **Chính sách Bảo mật (*Privacy Policy*)** minh bạch và chỉ gửi bản tin tới người đã tự nguyện đăng ký.\n\n> [!WARNING] Lỗi hay gặp khi chạy Dự án Đa kênh\n> Chia sẻ link blog lên Facebook và Mailchimp mà **quên gắn thẻ UTM** khiến GA4 gom nhầm phần lớn lượt truy cập vào mục `Direct` (*Trực tiếp*), làm đội ngũ không thể chứng minh kênh nào hoạt động hiệu quả nhất trong báo cáo cuối kỳ!\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Đào tạo GA4 miễn phí chính thức: [Google Skillshop](https://skillshop.withgoogle.com/).\n- Kiểm tra SEO & lập chỉ mục: [Google Search Central](https://developers.google.com/search/docs/fundamentals/seo-starter-guide).",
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
      "id": "dig_i09_assign",
      "moduleId": "dig_m09",
      "itemType": "ASSIGNMENT",
      "title": "Tiểu luận Dự án Cuối kỳ (50%): Báo cáo Thực thi Hệ sinh thái Digital Marketing (30 Bước)",
      "summary": "Nộp link Báo cáo Dự án đa kênh kèm link Website, Fanpage và ảnh chụp số liệu GA4/Mailchimp/Ads (chấm theo Rubric Tiểu luận 5 tiêu chí = 100%).",
      "contentText": "## Yêu cầu Tiểu luận Dự án Cuối kỳ (50% Tổng điểm)\nNộp báo cáo tổng kết quá trình triển khai **Hệ sinh thái Digital Marketing 30 Bước** đã thực hành:\n- **Thành phần bắt buộc**:\n  1. Link **Website WordPress** (5 trang) + 3 bài Blog chuẩn SEO (kèm ảnh chụp điểm Yoast SEO & từ khóa).\n  2. Minh chứng gắn **GA4**, thiết lập chiến dịch **Google Search Ads** và bộ link có gắn **UTM**.\n  3. Link **Fanpage Facebook** (15 bài đăng, tương tác cộng đồng & số liệu Facebook Insights).\n  4. Minh chứng thiết lập **Mailchimp** (Form đăng ký, Danh sách đối tượng, Chiến dịch Newsletter & Báo cáo Open Rate/CTR).\n  5. **Phân tích hiệu quả tổng hợp từ GA4**, bài học rút ra và đề xuất tối ưu giai đoạn tiếp theo.\n- **Hình thức nộp**: Dán link Google Docs / PDF (chế độ công khai xem).",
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
      "id": "dig_i09_final_quiz",
      "moduleId": "dig_m09",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (12 câu bao phủ 9 Chương • 20 phút)",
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
                "id": "c",
                "text": "Earned Media"
              },
              {
                "id": "d",
                "text": "Organic Search"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bất kỳ hoạt động truyền thông nào có trả chi phí trực tiếp (booking KOL, chạy Ads) đều là Paid Media."
          },
          {
            "id": "dig_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Một Landing Page có $2{,}500$ lượt truy cập và $75$ khách điền form. Tỷ lệ chuyển đổi (**CR**) là:",
            "options": [
              {
                "id": "a",
                "text": "2.0%"
              },
              {
                "id": "b",
                "text": "3.0%"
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
            "explanation": "$\\text{CR} = (75 / 2{,}500) \\times 100\\% = 3.0\\%$."
          },
          {
            "id": "dig_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Thứ tự 3 bước hoạt động của Google Search là:",
            "options": [
              {
                "id": "a",
                "text": "Crawling → Indexing → Ranking"
              },
              {
                "id": "b",
                "text": "Ranking → Crawling → Indexing"
              },
              {
                "id": "c",
                "text": "Bidding → Indexing → Clicking"
              },
              {
                "id": "d",
                "text": "Indexing → Crawling → Ranking"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Googlebot thu thập (Crawl) → lập chỉ mục (Index) → xếp hạng (Rank)."
          },
          {
            "id": "dig_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Chữ **E** đầu tiên trong bộ tiêu chuẩn chất lượng nội dung **E-E-A-T** của Google đại diện cho yếu tố nào?",
            "options": [
              {
                "id": "a",
                "text": "Experience (Trải nghiệm thực tế)"
              },
              {
                "id": "b",
                "text": "Email"
              },
              {
                "id": "c",
                "text": "Ecommerce"
              },
              {
                "id": "d",
                "text": "Engagement"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "E-E-A-T = Experience, Expertise, Authoritativeness, Trustworthiness."
          },
          {
            "id": "dig_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Công thức viết Content nào đi theo trình tự **Nêu nỗi đau → Khoét sâu hệ quả → Đưa giải pháp**?",
            "options": [
              {
                "id": "a",
                "text": "AIDA"
              },
              {
                "id": "b",
                "text": "PAS (Problem – Agitate – Solution)"
              },
              {
                "id": "c",
                "text": "SOSTAC"
              },
              {
                "id": "d",
                "text": "IDIC"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "PAS = Problem – Agitate – Solution."
          },
          {
            "id": "dig_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Nếu 1 bài đăng trên Facebook đạt $10{,}000$ Reach và $20{,}000$ Impressions, nhận định nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Có 20.000 người khác nhau đã xem bài đăng"
              },
              {
                "id": "b",
                "text": "Trung bình mỗi người trong 10.000 người tiếp cận đã nhìn thấy bài đăng 2 lần (Frequency = 2.0)"
              },
              {
                "id": "c",
                "text": "Tỷ lệ tương tác là 50%"
              },
              {
                "id": "d",
                "text": "Số liệu bị lỗi vì Reach phải lớn hơn Impressions"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$\\text{Frequency} = \\text{Impressions} / \\text{Reach} = 20{,}000 / 10{,}000 = 2.0$."
          },
          {
            "id": "dig_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Chiến dịch Google Ads chi $5{,}000{,}000$ VNĐ, thu $1{,}000$ lượt nhấp chuột và tạo doanh thu $25{,}000{,}000$ VNĐ. Giá trị **CPC** và **ROAS** lần lượt là:",
            "options": [
              {
                "id": "a",
                "text": "CPC = 5.000 VNĐ và ROAS = 5.0"
              },
              {
                "id": "b",
                "text": "CPC = 25.000 VNĐ và ROAS = 0.2"
              },
              {
                "id": "c",
                "text": "CPC = 500 VNĐ và ROAS = 2.5"
              },
              {
                "id": "d",
                "text": "CPC = 5.000 VNĐ và ROAS = 20.0"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$\\text{CPC} = 5{,}000{,}000 / 1{,}000 = 5{,}000$ VNĐ; $\\text{ROAS} = 25{,}000{,}000 / 5{,}000{,}000 = 5.0$."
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
            "explanation": "Remarketing nhắm lại nhóm khách đã tương tác với website để thúc đẩy hoàn tất chuyển đổi."
          },
          {
            "id": "dig_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "4 bước của mô hình **e-CRM IDIC** theo đúng thứ tự là:",
            "options": [
              {
                "id": "a",
                "text": "Identify → Differentiate → Interact → Customize"
              },
              {
                "id": "b",
                "text": "Index → Display → Impress → Convert"
              },
              {
                "id": "c",
                "text": "Idea → Design → Implement → Control"
              },
              {
                "id": "d",
                "text": "Inbound → Direct → Instagram → Click"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "IDIC = Identify (Nhận diện) → Differentiate (Phân loại) → Interact (Tương tác) → Customize (Cá nhân hóa)."
          },
          {
            "id": "dig_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Trong khung lập kế hoạch **SOSTAC**, bước **O (Objectives)** nên được viết theo nguyên tắc nào?",
            "options": [
              {
                "id": "a",
                "text": "SMART (Cụ thể, Đo lường được, Khả thi, Liên quan, Có thời hạn)"
              },
              {
                "id": "b",
                "text": "Càng chung chung càng dễ đạt"
              },
              {
                "id": "c",
                "text": "Không cần mốc thời gian"
              },
              {
                "id": "d",
                "text": "Chỉ ghi tên các mạng xã hội"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mục tiêu trong SOSTAC phải tuân thủ chuẩn SMART để có thể đo lường ở bước Control."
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
                "id": "b",
                "text": "Giúp GA4 phân loại chính xác nguồn (source), loại kênh (medium) và tên chiến dịch (campaign) mang lại truy cập & chuyển đổi"
              },
              {
                "id": "c",
                "text": "Tự động dịch bài viết sang tiếng Anh"
              },
              {
                "id": "d",
                "text": "Thay thế chứng chỉ bảo mật HTTPS"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Thẻ UTM giúp GA4 quy đổi chính xác hiệu quả của từng kênh và chiến dịch cụ thể."
          },
          {
            "id": "dig_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Hành vi nào thể hiện đúng **đạo đức nghề nghiệp Digital Marketing (CLO5)**?",
            "options": [
              {
                "id": "a",
                "text": "Mua danh sách 100.000 email cá nhân không xin phép để gửi spam hàng loạt"
              },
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
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đạo đức Digital Marketing yêu cầu tôn trọng dữ liệu cá nhân, quảng cáo trung thực và cạnh tranh lành mạnh."
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 3
    }
  ],
  "announcements": [
    {
      "id": "dig_ann_welcome",
      "classId": "public_lms_digmkt_078220",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Digital Marketing (078220)!",
      "content": "Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.1 (3 Tín chỉ • 9 Chương • Đề cương 078220), tích hợp 9 video YouTube thực hành (WordPress Elementor, SEO, Content, Social, Google Ads, Mailchimp, GA4), giáo trình Mở Rob Stokes eMarketing & Google Search Central, 54 Flashcards, 60 câu Quiz tính giờ và Dự án đa kênh 30 bước. Hãy bắt đầu từ Tổng quan & Chương 1!",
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
