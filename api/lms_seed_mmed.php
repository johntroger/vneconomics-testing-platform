<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Giao tiếp đa phương tiện trong kinh tế số (079765)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/multimediaCommLmsSeed.ts (7 modules, 41 published items).
 */

function ensureMultimediaCommFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_mmed_079765';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['mmd_i06_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'MMED_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_mmed_079765",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "079765",
    "title": "Giao tiếp đa phương tiện trong kinh tế số (079765) — Khóa học Mở Miễn phí",
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 079765 • 2 Tín chỉ • 100 giờ). Trang bị nền tảng truyền thông đa phương tiện trong kinh tế số: mô hình truyền thông tích hợp, hệ thống nhận diện thương hiệu số & kể chuyện thị giác, kỹ thuật sản xuất hình ảnh – âm thanh – video – infographic/podcast, kiến trúc website & tối ưu truyền tải (UX/UI, CDN, QoS) và chiến lược truyền thông đa kênh trên mạng xã hội.",
    "semester": "2 Tín chỉ • 100 giờ • Miễn phí",
    "joinCode": "MMED01",
    "coverTheme": "rose-coral",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "30 giờ lý thuyết có hướng dẫn + 70 giờ tự học & nghiên cứu (Tổng 100 giờ • 2 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1): Vận dụng được các khái niệm, đặc trưng kỹ thuật và vai trò của truyền thông đa phương tiện trong kinh tế số.",
        "CLO2 (K2): Phân tích được nội dung truyền thông đa phương tiện (hình ảnh, âm thanh, video, web, mạng xã hội) phục vụ mục tiêu kinh doanh.",
        "CLO3 (S1): Ứng dụng giao tiếp hiệu quả, thiết kế đa phương tiện, hợp tác và tư duy sáng tạo để giải quyết bài toán truyền thông doanh nghiệp.",
        "CLO4 (S3): Phối hợp làm việc nhóm hiệu quả trong vai trò thành viên dự án hoặc trưởng nhóm truyền cảm hứng khi xây dựng chiến dịch số.",
        "CLO5 (A1): Thể hiện thái độ thích ứng công nghệ mới, linh hoạt, chủ động tôn trọng bản quyền nội dung số và đạo đức truyền thông nghề nghiệp."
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
          "topic": "Chương 1: Nhập môn Giao tiếp Đa phương tiện trong Kinh tế số",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C1 (6 câu)"
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Nền tảng Lý thuyết, Mô hình Truyền thông & Ứng dụng Multimedia",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C2 (6 câu)"
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Hệ thống Nhận diện Thương hiệu Đa phương tiện & Kể chuyện Thị giác",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C3 (6 câu)"
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Kỹ thuật Sản xuất Hình ảnh, Âm thanh (Audio), Video & Infographic/Podcast",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C4 (6 câu)"
        },
        {
          "week": "Tuần 5 (20g)",
          "topic": "Chương 5: Hệ sinh thái Website, UX/UI & Tối ưu Truyền tải Đa phương tiện",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Thuyết trình nhóm RUB018b (20%) + Quiz C5"
        },
        {
          "week": "Tuần 6 (20g)",
          "topic": "Chương 6: Chiến lược Truyền thông Đa phương tiện trên Mạng xã hội & Đo lường Kinh doanh",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Tiểu luận nhóm RUB019b (50%) + Đề Tổng hợp (15 câu)"
        }
      ],
      "capstoneScenario": {
        "title": "Dự án Chiến dịch Truyền thông Đa phương tiện Toàn diện cho một Thương hiệu Việt Nam",
        "description": "Xuyên suốt 6 tuần học, nhóm sinh viên đóng vai trò đội ngũ truyền thông nội bộ (In-house Multimedia Team) của một doanh nghiệp SME hoặc thương hiệu khởi nghiệp tại Việt Nam (F&B, thời trang bền vững, giáo dục trực tuyến, du lịch trải nghiệm hoặc SaaS). Nhóm xây dựng bộ nhận diện thương hiệu số (Brand Kit), sản xuất bộ ấn phẩm đa phương tiện (Infographic, Video ngắn 60 giây hoặc Podcast), đề xuất cấu trúc Landing Page chuẩn UX/QoS và hoàn thiện kế hoạch triển khai chiến dịch đa kênh trên Facebook, TikTok, YouTube, Google và Zalo OA.",
        "deliverables": [
          "Bài Thuyết trình Nhóm Giữa kỳ (RUB018b — 20%, 5 tiêu chí): Trình bày bộ nhận diện thương hiệu số, sản phẩm mẫu đa phương tiện và kịch bản truyền thông của nhóm",
          "Tiểu luận Nhóm Cuối kỳ (RUB019b — 50%, 5 tiêu chí): Báo cáo chiến lược truyền thông đa phương tiện tích hợp kèm lịch nội dung, KPI đo lường và cam kết bản quyền số",
          "Đề Ôn tập Tổng hợp Cuối kỳ 15 câu bao phủ toàn bộ 6 Chương & 5 CLOs"
        ]
      },
      "resourcePortals": [
        {
          "name": "Understanding Media and Culture (UMN OTL — CC-BY-NC-SA)",
          "url": "https://open.umn.edu/opentextbooks/textbooks/understanding-media-and-culture-an-introduction-to-mass-communication",
          "category": "Giáo trình OER"
        },
        {
          "name": "Business Communication for Success (UMN OTL)",
          "url": "https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success",
          "category": "Giao tiếp Kinh doanh"
        },
        {
          "name": "GCFGlobal — Beginning Graphic Design & Branding",
          "url": "https://edu.gcfglobal.org/en/beginning-graphic-design/",
          "category": "Thiết kế & Thương hiệu"
        },
        {
          "name": "MDN Web Docs — Learn Web Development",
          "url": "https://developer.mozilla.org/en-US/docs/Learn_web_development",
          "category": "Kiến trúc Website"
        },
        {
          "name": "web.dev — Learn Images & Media Performance",
          "url": "https://web.dev/learn/images",
          "category": "Tối ưu Đa phương tiện"
        },
        {
          "name": "HubSpot Academy — Content & Social Media",
          "url": "https://academy.hubspot.com/",
          "category": "Mạng xã hội & KPI"
        }
      ]
    },
    "createdAt": "2026-01-01T00:00:00.000Z",
    "updatedAt": "2026-01-01T00:00:00.000Z"
  },
  "modules": [
    {
      "id": "mmd_m00",
      "classId": "public_lms_mmed_079765",
      "title": "Tổng quan & Định hướng học tập (079765)",
      "description": "Lộ trình 6 tuần (100 giờ), cấu trúc 6 chương đã chuẩn hóa, giáo trình Mở OER và quy chế đánh giá 30–20–50.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_m01",
      "classId": "public_lms_mmed_079765",
      "title": "Chương 1: Nhập môn Giao tiếp Đa phương tiện trong Kinh tế số",
      "description": "Tuần 1 • 15 giờ • CLO1–CLO5 • Tầm quan trọng của giao tiếp đa phương tiện, so sánh kênh truyền thống và kênh số",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_m02",
      "classId": "public_lms_mmed_079765",
      "title": "Chương 2: Nền tảng Lý thuyết, Mô hình Truyền thông & Ứng dụng Multimedia",
      "description": "Tuần 2 • 15 giờ • CLO1–CLO5 • Lịch sử phát triển Multimedia, mô hình Shannon–Weaver, truyền thông Marketing tích hợp (IMC) & ứng dụng",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_m03",
      "classId": "public_lms_mmed_079765",
      "title": "Chương 3: Hệ thống Nhận diện Thương hiệu Đa phương tiện & Kể chuyện Thị giác",
      "description": "Tuần 3 • 15 giờ • CLO1–CLO5 • Brand Identity, Logo, bảng màu RGB/CMYK/HEX, Typography, ấn phẩm văn phòng và Brand Guidelines số",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_m04",
      "classId": "public_lms_mmed_079765",
      "title": "Chương 4: Kỹ thuật Sản xuất Hình ảnh, Âm thanh (Audio), Video & Infographic/Podcast",
      "description": "Tuần 4 • 15 giờ • CLO1–CLO5 • Nguyên lý số hóa, nén Lossy/Lossless, kỹ thuật xử lý ảnh – âm thanh – video, thiết kế Infographic & Podcast",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_m05",
      "classId": "public_lms_mmed_079765",
      "title": "Chương 5: Hệ sinh thái Website, UX/UI & Tối ưu Truyền tải Đa phương tiện",
      "description": "Tuần 5 • 20 giờ • CLO1–CLO5 • Kiến trúc Web tĩnh/động, Domain/Hosting, CDN, QoS, Core Web Vitals & Thuyết trình nhóm (20%)",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_m06",
      "classId": "public_lms_mmed_079765",
      "title": "Chương 6: Chiến lược Truyền thông Đa phương tiện trên Mạng xã hội & Đo lường Kinh doanh",
      "description": "Tuần 6 • 20 giờ • CLO1–CLO5 • Hệ sinh thái Facebook/Meta, Google/YouTube, Zalo OA, TikTok, KPIs, bản quyền số & Tiểu luận nhóm (50%)",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    }
  ],
  "items": [
    {
      "id": "mmd_i00_guide",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn lộ trình học 6 tuần (100 giờ) & Quy chế đánh giá 30–20–50 (079765)",
      "summary": "Chuẩn hóa cấu trúc 6 chương từ đề cương học phần 079765, ma trận 5 CLOs, 3 bộ Rubric (RUB011, RUB018b, RUB019b) và chính sách AI-1.",
      "contentText": "## Chào mừng bạn đến với khóa học Giao tiếp đa phương tiện trong kinh tế số (079765)\n\nHọc phần **Giao tiếp đa phương tiện trong kinh tế số** (*Multimedia Communication in Digital Economics*) thuộc khối kiến thức **Cơ sở ngành** (tự chọn) của ngành Kinh tế số với quy mô **2 Tín chỉ** (**100 giờ học tập**: 30 giờ lý thuyết có hướng dẫn + 70 giờ tự học/nghiên cứu trong 6 tuần). Khóa học giúp sinh viên làm chủ tư duy và kỹ năng thiết kế, sản xuất, tối ưu truyền tải và triển khai nội dung đa phương tiện (văn bản, hình ảnh, âm thanh, video, infographic, podcast, website và mạng xã hội) phục vụ mục tiêu kinh doanh.\n\n> [!TIP]\n> **Chuẩn hóa cấu trúc chương trình theo chuẩn học thuật hiện đại**\n> Khóa học giữ nguyên toàn bộ khung chuẩn đầu ra (5 CLOs), thời lượng 100 giờ và quy chế đánh giá 30–20–50 của Đề cương 079765, đồng thời hiệu đính tiêu đề Chương 2 và Chương 4 về đúng chuyên môn truyền thông đa phương tiện, bổ sung kiến thức thiết yếu về **Visual Storytelling**, **Infographic/Podcast**, **nén dữ liệu & QoS/CDN**, **UX/UI Website** và **đo lường hiệu quả đa kênh số**.\n> Nguồn: Đề cương học phần 079765 & [Understanding Media and Culture — UMN Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/understanding-media-and-culture-an-introduction-to-mass-communication).\n\n### 1. Lộ trình 6 tuần học tập\n\n| Tuần | Chương học | Giờ lý thuyết / Tự học | Sản phẩm cốt lõi |\n| :--- | :--- | :---: | :--- |\n| **Tuần 1** | Chương 1: Nhập môn Giao tiếp Đa phương tiện trong Kinh tế số | 5g / 10g | Bản đồ kênh giao tiếp doanh nghiệp |\n| **Tuần 2** | Chương 2: Nền tảng Lý thuyết, Mô hình Truyền thông & Ứng dụng Multimedia | 5g / 10g | Sơ đồ truyền thông IMC cho 1 sản phẩm |\n| **Tuần 3** | Chương 3: Hệ thống Nhận diện Thương hiệu Đa phương tiện & Kể chuyện Thị giác | 5g / 10g | Mini Brand Kit (Logo, màu HEX, Font) |\n| **Tuần 4** | Chương 4: Kỹ thuật Sản xuất Hình ảnh, Âm thanh, Video & Infographic/Podcast | 5g / 10g | Infographic hoặc kịch bản Video/Podcast 60s |\n| **Tuần 5** | Chương 5: Hệ sinh thái Website, UX/UI & Tối ưu Truyền tải Đa phương tiện | 5g / 15g | Wireframe Landing Page & Thuyết trình nhóm (20%) |\n| **Tuần 6** | Chương 6: Chiến lược Truyền thông Mạng xã hội & Đo lường Kinh doanh | 5g / 15g | Tiểu luận chiến dịch đa kênh (50%) & Đề tổng hợp |\n\n### 2. Cơ cấu đánh giá học phần (`QU_QC98_30-20-50_TL/BTL`)\n\n- **Quá trình / Làm việc nhóm (30% — RUB011):** Đánh giá thái độ tham gia (20%), kỹ năng thảo luận (40%) và chất lượng đóng góp ý kiến (40%) xuyên suốt Tuần 1–6.\n- **Giữa kỳ / Thuyết trình nhóm (20% — RUB018b):** Đánh giá 5 tiêu chí (Hình thức trình bày 15%, Nội dung 35%, Hỗ trợ kỹ thuật 15%, Kỹ năng thuyết trình 25%, Thời gian 10%).\n- **Cuối kỳ / Tiểu luận nhóm (50% — RUB019b):** Đánh giá 5 tiêu chí (Cấu trúc hợp lý 10%, Nội dung đầy đủ 40%, Lập luận 20%, Kết luận 20%, Hình thức chuẩn mực 10%) kết hợp Đề ôn tập tổng hợp 15 câu trên LMS.\n- **Điều kiện đạt môn:** Điểm tổng kết từ **4,0/10** trở lên; tham dự tối thiểu **80%** thời lượng học tập.\n\n> [!WARNING]\n> **Chính sách sử dụng AI (Mức AI-1) & Tôn trọng bản quyền nội dung số**\n> Sinh viên được phép dùng công cụ AI tạo sinh ở mức **AI-1** (gợi ý ý tưởng kịch bản, phác thảo bố cục, kiểm tra lỗi chính tả và tìm nguồn tham khảo hợp lệ), nhưng **tuyệt đối không** sao chép nguyên văn bài viết hoặc dùng hình ảnh, nhạc nền có bản quyền mà không trích dẫn giấy phép (Creative Commons / nguồn hợp pháp).",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {},
      "estimatedMinutes": 15,
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i00_oer",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình Mở OER: Understanding Media and Culture (University of Minnesota)",
      "summary": "Giáo trình mở miễn phí chuẩn đại học (CC-BY-NC-SA) về truyền thông đại chúng, hội tụ đa phương tiện, văn hóa số và đạo đức truyền thông.",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://open.umn.edu/opentextbooks/textbooks/understanding-media-and-culture-an-introduction-to-mass-communication",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i01_art1",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Tầm quan trọng và Bản chất của Giao tiếp Đa phương tiện trong Kinh tế số",
      "summary": "Khái niệm giao tiếp đa phương tiện, 5 thành phần cốt lõi, hội tụ truyền thông (Media Convergence) và vai trò tạo giá trị trong doanh nghiệp số.",
      "contentText": "## 1. Giao tiếp đa phương tiện là gì trong bối cảnh kinh tế số?\n\nTrong nền kinh tế số, người tiêu dùng tiếp xúc với hàng nghìn thông điệp thương mại mỗi ngày trên điện thoại thông minh, máy tính bảng, màn hình quảng cáo số (DOOH) và nền tảng mạng xã hội. **Giao tiếp đa phương tiện** (*Multimedia Communication*) là quá trình truyền tải thông tin, ý tưởng và giá trị thương hiệu bằng cách kết hợp đồng thời nhiều loại phương tiện số — bao gồm **văn bản** (*text*), **hình ảnh tĩnh** (*graphics/images*), **âm thanh** (*audio*), **video động** (*video*) và **yếu tố tương tác** (*interactivity*) — trong một trải nghiệm thống nhất.\n\nKhác với truyền thông đơn phương tiện truyền thống (chỉ có chữ trên báo giấy hoặc chỉ có tiếng trên đài phát thanh), giao tiếp đa phương tiện kích hoạt đồng thời cả kênh **thị giác** và **thính giác**. Theo thuyết **Mã hóa Kép** (*Dual Coding Theory*) của nhà tâm lý học Allan Paivio và **Thuyết Học tập Đa phương tiện** của Richard Mayer, não bộ con người ghi nhớ thông tin tốt hơn từ 2 đến 3 lần khi hình ảnh minh họa phù hợp đi kèm lời giải thích súc tích, thay vì chỉ đọc văn bản dày đặc.\n\n### 2. Năm thành phần cốt lõi của nội dung đa phương tiện\n\n1. **Văn bản (Text):** Xương sống định hướng thông điệp (tiêu đề, khẩu hiệu, phụ đề video, lời kêu gọi hành động CTA). Văn bản trong môi trường số cần ngắn gọn, có phân cấp thị giác rõ ràng và tối ưu cho công cụ tìm kiếm (SEO).\n2. **Đồ họa & Hình ảnh (Graphics & Images):** Ảnh chụp sản phẩm, biểu đồ dữ liệu, biểu tượng (icon) và Infographic giúp người xem nắm bắt thông điệp trong chưa đầy 1 giây.\n3. **Âm thanh (Audio):** Giọng đọc (voiceover), hiệu ứng âm thanh (SFX), nhạc nền thương hiệu (sonic branding) và Podcast tạo cảm xúc sâu sắc và đồng hành với người dùng khi họ đang di chuyển.\n4. **Video & Hoạt họa (Video & Motion Graphics):** Định dạng có tỷ lệ giữ chân và chuyển đổi cao nhất hiện nay (TikTok, YouTube Shorts, Reels, livestream bán hàng, video giải thích sản phẩm).\n5. **Tính tương tác (Interactivity):** Yếu tố tạo nên sự khác biệt căn bản của kỷ nguyên số — người nhận không còn thụ động mà có thể nhấp liên kết, xoay xem sản phẩm 360°, bình chọn trong livestream, đặt câu hỏi qua chatbot hoặc cá nhân hóa giao diện.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Chuỗi cửa hàng cà phê đặc sản ứng dụng giao tiếp đa phương tiện**\n> Thay vì chỉ đăng một bài viết dài 500 chữ giới thiệu hạt cà phê mới thu hoạch tại Cầu Đất, một thương hiệu F&B Việt Nam triển khai đồng bộ: (1) một **video ngắn 30 giây** quay cận cảnh quy trình rang xay kèm âm thanh hạt cà phê nổ lách tách (ASMR), (2) một **Infographic** tóm tắt hồ sơ hương vị (độ chua, độ đắng, hậu vị), và (3) một **mã QR tương tác** trên ly giấy dẫn khách hàng tới trang câu chuyện người nông dân. Kết quả là tỷ lệ tương tác tăng gấp 4 lần so với bài đăng thuần văn bản.\n\n### 3. Hội tụ truyền thông (Media Convergence) và vai trò kinh tế\n\n**Hội tụ truyền thông** (*Media Convergence*) là hiện tượng các loại hình truyền thông vốn tách biệt trước đây (báo chí, phát thanh, truyền hình, điện thoại, bán lẻ) hợp nhất trên cùng một hạ tầng Internet và thiết bị di động. Trong kinh tế số, giao tiếp đa phương tiện tạo ra bốn lợi thế cạnh tranh trực tiếp cho doanh nghiệp:\n\n- **Giảm chi phí giao dịch & mở rộng quy mô tức thì:** Một buổi livestream giới thiệu sản phẩm hoặc một video hướng dẫn sử dụng chuẩn hóa có thể tiếp cận hàng trăm nghìn khách hàng cùng lúc với chi phí biên gần bằng không.\n- **Tăng tốc niềm tin & rút ngắn hành trình mua hàng:** Video đánh giá thực tế, ảnh chụp cận cảnh và mô phỏng trực quan giúp xóa bỏ bất cân xứng thông tin — rào cản lớn nhất của thương mại điện tử.\n- **Cá nhân hóa dựa trên dữ liệu:** Các nền tảng số đo lường chính xác giây thứ mấy người xem rời bỏ video, khu vực nào trên trang web được nhấp nhiều nhất, từ đó liên tục tối ưu thông điệp.\n- **Xây dựng tài sản thương hiệu dài hạn:** Hệ thống hình ảnh, âm thanh và câu chuyện nhất quán giúp doanh nghiệp thoát khỏi cuộc đua giảm giá đơn thuần.\n\n> [!TIP]\n> **Nguyên tắc \"Mobile-First\" và quy tắc 3 giây đầu tiên**\n> Hơn 75% lưu lượng truy cập nội dung đa phương tiện tại Việt Nam diễn ra trên màn hình điện thoại di động. Khi thiết kế bất kỳ ấn phẩm hay video nào, hãy luôn kiểm tra khả năng đọc chữ trên màn hình nhỏ, thêm phụ đề (nhiều người xem video ở chế độ tắt tiếng) và đặt thông điệp giá trị cốt lõi ngay trong **3 giây đầu tiên**.\n> Nguồn: [Understanding Media and Culture — University of Minnesota Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/understanding-media-and-culture-an-introduction-to-mass-communication).\n\n> [!WARNING]\n> **Cạm bẫy \"Quá tải nhận thức\" (Cognitive Overload)**\n> Thêm nhiều hiệu ứng chớp nháy, chữ chạy dày đặc, nhạc nền quá to lấn át giọng nói không làm nội dung chuyên nghiệp hơn mà khiến người xem lập tức rời đi. Đa phương tiện hiệu quả là sự **phối hợp có chủ đích** giữa các yếu tố, không phải nhồi nhét tất cả vào một khung hình.",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i01_art2",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: So sánh Phương tiện Truyền thống & Hệ sinh thái Kênh Giao tiếp trong Kinh doanh",
      "summary": "Phân biệt phương tiện truyền thống (ATL/BTL) với kênh giao tiếp số, mô hình PESO (Paid–Earned–Shared–Owned) và lựa chọn kênh phù hợp mục tiêu.",
      "contentText": "## 1. Phương tiện truyền thống trong kinh doanh và sự chuyển dịch sang kênh số\n\nTrước khi Internet phổ cập, doanh nghiệp tiếp cận công chúng chủ yếu qua các **phương tiện truyền thống** (*Traditional Media*): báo in, tạp chí, truyền hình (TV), đài phát thanh (Radio), bảng quảng cáo ngoài trời (Billboard/Pano), tờ rơi, catalogue in ấn và sự kiện trực tiếp. Các kênh này vẫn giữ vai trò quan trọng trong việc tạo độ phủ đại chúng và uy tín thương hiệu ở các ngành hàng tiêu dùng nhanh (FMCG), bất động sản hay ngân hàng, nhưng bộc lộ ba hạn chế rõ rệt: **chi phí cố định cao**, **giao tiếp một chiều** (khó lắng nghe phản hồi tức thì) và **khó đo lường chính xác hiệu quả chuyển đổi**.\n\nSự bùng nổ của hạ tầng băng thông rộng, mạng 4G/5G và điện toán đám mây đã hình thành hệ sinh thái **giao tiếp đa phương tiện số** cho phép doanh nghiệp kết hợp sức mạnh phủ sóng của truyền thông truyền thống với khả năng nhắm chọn chính xác và tương tác hai chiều của truyền thông số.\n\n| Tiêu chí so sánh | Phương tiện truyền thống (Báo in, TV, Radio, Pano) | Phương tiện đa phương tiện số (Web, Social, Video, App) |\n| :--- | :--- | :--- |\n| **Chiều tương tác** | Chủ yếu một chiều (từ doanh nghiệp đến đại chúng) | Hai chiều & đa chiều (bình luận, chia sẻ, livestream, UGC) |\n| **Khả năng nhắm chọn** | Theo khu vực địa lý, khung giờ phát sóng rộng | Chi tiết theo hành vi, sở thích, nhân khẩu học, lịch sử tìm kiếm |\n| **Đo lường hiệu quả** | Ước lượng qua khảo sát mẫu (Rating, GRP) | Đo lường thời gian thực (CTR, Watch Time, CPA, ROAS) |\n| **Khả năng chỉnh sửa** | Rất khó hoặc tốn kém sau khi đã in ấn/phát sóng | Linh hoạt cập nhật, thử nghiệm A/B ngay trong chiến dịch |\n| **Chi phí khởi điểm** | Thường lớn, phù hợp ngân sách doanh nghiệp vừa và lớn | Linh hoạt từ quy mô siêu nhỏ (SME) đến tập đoàn đa quốc gia |\n\n### 2. Phân loại các phương tiện giao tiếp kinh doanh theo mô hình PESO\n\nĐể không bị rối trước hàng chục nền tảng số, nhà quản trị truyền thông hiện đại phân loại toàn bộ các kênh giao tiếp theo **mô hình PESO** (do Gini Dietrich đề xuất):\n\n- **Paid Media (Truyền thông trả phí):** Quảng cáo tìm kiếm (Google Ads), quảng cáo mạng xã hội (Meta Ads, TikTok Ads), bài PR báo điện tử, đặt bảng hiệu kỹ thuật số hoặc thuê người có sức ảnh hưởng (KOL/KOC) có trả thù lao. *Ưu điểm:* chủ động tốc độ phủ sóng; *hạn chế:* ngưng chi tiền là lượng tiếp cận giảm ngay.\n- **Earned Media (Truyền thông lan truyền tự nhiên / Báo chí):** Bài viết đánh giá tự nguyện của báo chí, lời giới thiệu truyền miệng từ khách hàng hài lòng, giải thưởng uy tín hoặc xếp hạng tìm kiếm tự nhiên (SEO) lên trang nhất. *Ưu điểm:* độ tin cậy cao nhất; *hạn chế:* không thể kiểm soát 100% nội dung.\n- **Shared Media (Truyền thông chia sẻ trên mạng xã hội):** Các kênh tương tác cộng đồng nơi thương hiệu và người dùng đồng sáng tạo nội dung (Fanpage Facebook, kênh TikTok, YouTube, LinkedIn, cộng đồng Zalo).\n- **Owned Media (Truyền thông sở hữu):** Tài sản số do doanh nghiệp toàn quyền kiểm soát dữ liệu và giao diện — gồm Website chính thức, Blog chuyên môn, ứng dụng di động, hệ thống Email Marketing và cơ sở dữ liệu khách hàng (CRM).\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Phối hợp mô hình PESO cho chiến dịch ra mắt khóa học trực tuyến**\n> Một trung tâm đào tạo kỹ năng phân tích dữ liệu tại TP.HCM xây dựng trang đích khóa học kèm bài kiểm tra năng lực miễn phí (**Owned Media**), phát chuỗi video ngắn giải đáp mẹo Excel trên TikTok và Facebook (**Shared Media**), chạy quảng cáo nhắm tới sinh viên năm cuối và nhân viên văn phòng (**Paid Media**), đồng thời mời học viên cũ chia sẻ câu chuyện tìm việc thành công trên diễn đàn nghề nghiệp (**Earned Media**). Bốn nhóm kênh cộng hưởng giúp giảm 35% chi phí tìm kiếm mỗi học viên đăng ký.\n\n### 3. Giao tiếp nội bộ và giao tiếp đối ngoại trong doanh nghiệp số\n\nBên cạnh giao tiếp hướng ra thị trường (Marketing & PR), giao tiếp đa phương tiện còn quyết định năng suất **giao tiếp nội bộ** (*Internal Communication*). Doanh nghiệp hiện đại sử dụng mạng nội bộ (Intranet), video đào tạo ngắn (Microlearning), bảng tin trực quan, cuộc họp trực tuyến kết hợp bảng trắng kỹ thuật số (Microsoft Teams, Google Workspace, Slack, Notion) để kết nối đội ngũ làm việc linh hoạt (Hybrid/Remote) xuyên biên giới.\n\n> [!TIP]\n> **Không xây nhà trên đất thuê (Build on Owned Media)**\n> Thuật toán mạng xã hội thay đổi liên tục và tài khoản có thể bị bóp tương tác bất cứ lúc nào. Doanh nghiệp khôn ngoan luôn dùng **Paid** và **Shared Media** để thu hút sự chú ý, nhưng phải dẫn dòng người dùng về **Owned Media** (Website, Email list, Zalo OA, CRM) để nuôi dưỡng mối quan hệ bền vững.\n> Nguồn: [Business Communication for Success — UMN Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).\n\n> [!WARNING]\n> **Tránh sai lầm \"Có mặt ở mọi kênh nhưng bỏ hoang\"**\n> Nhiều doanh nghiệp nhỏ mở đồng loạt 6–7 kênh mạng xã hội nhưng không đủ nhân lực sản xuất nội dung đều đặn, dẫn đến các trang bị bỏ trống nhiều tháng và làm giảm uy tín thương hiệu. Hãy chọn đúng **2–3 kênh cốt lõi** nơi khách hàng mục tiêu thực sự hiện diện và đầu tư chất lượng ổn định.",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i01_vid1",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m01",
      "itemType": "VIDEO",
      "title": "Video 1.1: Introduction to Media Literacy (Crash Course Media Literacy #1)",
      "summary": "Giới thiệu tư duy hiểu biết truyền thông (Media Literacy), vai trò của các loại hình phương tiện trong xã hội số và cách tiếp cận thông điệp một cách chủ động.",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=AD7N-1Mj-DU",
      "config": {},
      "estimatedMinutes": 11,
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i01_vid2",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m01",
      "itemType": "VIDEO",
      "title": "Video 1.2: History of Media Literacy, Part 1 (Crash Course Media Literacy #2)",
      "summary": "Hành trình tiến hóa của các phương tiện truyền thông từ chữ viết, in ấn đến phát thanh, truyền hình và kỷ nguyên số hội tụ.",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=oXf0F4GYzWQ",
      "config": {},
      "estimatedMinutes": 11,
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i01_fc",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Khái niệm Giao tiếp Đa phương tiện & Mô hình PESO (6 thẻ)",
      "summary": "Ôn nhanh 6 thuật ngữ nền tảng về Multimedia, Dual Coding, Media Convergence và PESO.",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {
        "flashcards": [
          {
            "id": "mmd_fc1_1",
            "front": "Giao tiếp đa phương tiện (Multimedia Communication)",
            "back": "Quá trình truyền đạt thông điệp kết hợp đồng thời nhiều định dạng số: văn bản, hình ảnh, âm thanh, video và tính tương tác."
          },
          {
            "id": "mmd_fc1_2",
            "front": "Hội tụ truyền thông (Media Convergence)",
            "back": "Xu hướng các phương tiện vốn tách biệt (báo in, phát thanh, truyền hình, bán lẻ) hợp nhất trên hạ tầng Internet và thiết bị di động."
          },
          {
            "id": "mmd_fc1_3",
            "front": "Thuyết Mã hóa Kép (Dual Coding Theory)",
            "back": "Não bộ ghi nhớ và hiểu thông tin tốt hơn đáng kể khi kết hợp hài hòa giữa kênh thị giác (hình ảnh) và kênh ngôn ngữ/thính giác."
          },
          {
            "id": "mmd_fc1_4",
            "front": "Owned Media (Truyền thông sở hữu)",
            "back": "Các kênh do doanh nghiệp toàn quyền kiểm soát giao diện và dữ liệu khách hàng như Website, Blog, App di động, Email và CRM."
          },
          {
            "id": "mmd_fc1_5",
            "front": "Earned Media (Truyền thông lan truyền tự nhiên)",
            "back": "Sự nhắc đến tự nguyện từ báo chí, đánh giá khách hàng, truyền miệng và thứ hạng SEO tự nhiên — có độ tin cậy cao nhất."
          },
          {
            "id": "mmd_fc1_6",
            "front": "Quá tải nhận thức (Cognitive Overload)",
            "back": "Trạng thái người xem bị rối và thoát trang do nhồi nhét quá nhiều chữ, màu sắc, hiệu ứng và âm thanh cùng lúc."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i01_quiz",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 1: Nhập môn Giao tiếp Đa phương tiện (6 câu • 10 phút)",
      "summary": "Kiểm tra mức độ nắm vững khái niệm đa phương tiện, hội tụ truyền thông và mô hình PESO (CLO1, CLO2).",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "mmd_q01_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1",
            "content": "Yếu tố nào tạo nên sự khác biệt căn bản giữa giao tiếp đa phương tiện số và truyền thông đại chúng truyền thống một chiều?",
            "options": [
              {
                "id": "a",
                "text": "Tính tương tác hai chiều và đa chiều (Interactivity)"
              },
              {
                "id": "b",
                "text": "Sử dụng phông chữ cỡ lớn trên mặt giấy in"
              },
              {
                "id": "c",
                "text": "Chỉ truyền tải âm thanh qua sóng phát thanh cố định"
              },
              {
                "id": "d",
                "text": "Không cần kết nối thiết bị điện tử"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tính tương tác cho phép người dùng nhấp liên kết, phản hồi, bình chọn, cá nhân hóa trải nghiệm và đồng sáng tạo nội dung thay vì chỉ tiếp nhận thụ động."
          },
          {
            "id": "mmd_q01_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1",
            "content": "Trong mô hình PESO, Website chính thức và hệ thống Email Marketing do doanh nghiệp tự quản lý thuộc nhóm kênh nào?",
            "options": [
              {
                "id": "a",
                "text": "Owned Media (Truyền thông sở hữu)"
              },
              {
                "id": "b",
                "text": "Paid Media (Truyền thông trả phí)"
              },
              {
                "id": "c",
                "text": "Earned Media (Truyền thông lan truyền tự nhiên)"
              },
              {
                "id": "d",
                "text": "Shared Media (Truyền thông chia sẻ)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Owned Media bao gồm các tài sản số mà doanh nghiệp toàn quyền sở hữu dữ liệu và cấu trúc như Website, Blog, App và danh sách Email."
          },
          {
            "id": "mmd_q01_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1",
            "content": "Vì sao thuyết Mã hóa Kép (Dual Coding Theory) giải thích được ưu thế của giao tiếp đa phương tiện trong kinh doanh?",
            "options": [
              {
                "id": "a",
                "text": "Kết hợp hợp lý hình ảnh và lời giải thích giúp kích hoạt đồng thời kênh thị giác và ngôn ngữ, nâng cao khả năng ghi nhớ"
              },
              {
                "id": "b",
                "text": "Người tiêu dùng không bao giờ đọc văn bản mà chỉ nghe âm thanh"
              },
              {
                "id": "c",
                "text": "Nhồi nhét càng nhiều hiệu ứng động vào một trang thì khách hàng càng dễ mua hàng"
              },
              {
                "id": "d",
                "text": "Hình ảnh tĩnh luôn thay thế hoàn toàn nhu cầu viết nội dung mô tả sản phẩm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi hình ảnh trực quan bổ trợ đúng chỗ cho văn bản hoặc lời thuyết minh, não bộ xử lý qua hai kênh song song nên hiểu nhanh và nhớ lâu hơn."
          },
          {
            "id": "mmd_q01_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1",
            "content": "Hạn chế lớn nhất của việc phụ thuộc hoàn toàn vào Paid Media (chỉ chạy quảng cáo trả phí) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Lượng tiếp cận sẽ sụt giảm ngay lập tức khi ngừng chi ngân sách quảng cáo và không tự tích lũy tài sản dữ liệu dài hạn"
              },
              {
                "id": "b",
                "text": "Không thể nhắm chọn nhóm khách hàng mục tiêu trên mạng xã hội"
              },
              {
                "id": "c",
                "text": "Không đo lường được số lượt nhấp chuột hay lượt hiển thị"
              },
              {
                "id": "d",
                "text": "Không cho phép chèn hình ảnh hoặc video vào mẫu quảng cáo"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Paid Media mang lại tốc độ phủ sóng nhanh nhưng mang tính thuê mướn ngắn hạn; cần kết hợp Owned và Earned Media để tạo tăng trưởng bền vững."
          },
          {
            "id": "mmd_q01_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1",
            "content": "Một thương hiệu mỹ phẩm thiên nhiên quy mô nhỏ muốn giới thiệu sản phẩm mới với ngân sách hạn chế. Cách phối hợp mô hình PESO nào tối ưu nhất?",
            "options": [
              {
                "id": "a",
                "text": "Xây trang đích sản phẩm chuẩn trên Website (Owned), đăng video hướng dẫn trên TikTok (Shared), chạy quảng cáo tệp hẹp (Paid) và khuyến khích khách hàng đánh giá thật (Earned)"
              },
              {
                "id": "b",
                "text": "Dồn toàn bộ ngân sách thuê một bảng quảng cáo ngoài trời cỡ lớn và không làm Website hay mạng xã hội"
              },
              {
                "id": "c",
                "text": "Mở đồng loạt 8 mạng xã hội khác nhau nhưng mỗi tháng chỉ đăng 1 bài viết thuần chữ dài 1.000 từ"
              },
              {
                "id": "d",
                "text": "Chỉ gửi tờ rơi giấy ngẫu nhiên ở ngã tư mà không gắn mã QR hay thông tin liên hệ số"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phối hợp tinh gọn cả bốn trụ cột PESO giúp tận dụng hiệu ứng cộng hưởng, giữ khách hàng trên tài sản sở hữu và kiểm soát chi phí chuyển đổi."
          },
          {
            "id": "mmd_q01_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1",
            "content": "Khi xem lại video quảng cáo sản phẩm 45 giây của nhóm, bạn thấy 5 giây đầu chỉ hiện logo xoay chậm, chữ quá nhỏ trên điện thoại và nhạc nền lấn át giọng đọc. Giải pháp sửa ưu tiên nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Đưa vấn đề khách hàng quan tâm ngay vào 3 giây đầu, thêm phụ đề cỡ lớn chuẩn di động và giảm âm lượng nhạc nền dưới giọng đọc"
              },
              {
                "id": "b",
                "text": "Tăng thêm hiệu ứng chữ bay lấp lánh và kéo dài thời lượng video lên 3 phút"
              },
              {
                "id": "c",
                "text": "Xóa hoàn toàn giọng đọc và thay bằng đoạn văn bản 300 chữ chạy liên tục"
              },
              {
                "id": "d",
                "text": "Giữ nguyên 5 giây logo xoay vì nhận diện thương hiệu quan trọng hơn việc giữ chân người xem"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trong môi trường Mobile-First, 3 giây đầu quyết định người xem có ở lại hay không; phụ đề rõ và cân bằng âm thanh giúp tránh quá tải nhận thức."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i02_art1",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Lịch sử Phát triển và Các Mô hình Truyền thông Nền tảng (Shannon–Weaver, Schramm & Berlo)",
      "summary": "Sự ra đời của đa phương tiện số, giải mã các mô hình truyền thông con người và cách kiểm soát nhiễu (Noise) trong môi trường trực tuyến.",
      "contentText": "## 1. Sự ra đời và tiến hóa của công nghệ đa phương tiện (Multimedia)\n\nKhái niệm **đa phương tiện** (*Multimedia*) không xuất hiện đột ngột cùng điện thoại thông minh mà trải qua bốn làn sóng tiến hóa rõ rệt:\n\n1. **Giai đoạn tiền kỹ thuật số (trước thập niên 1980):** Kết hợp thủ công giữa báo in, phim nhựa, băng từ và trình chiếu slide kèm âm thanh trong giáo dục hoặc quảng cáo rạp chiếu phim.\n2. **Giai đoạn máy tính cá nhân & đĩa quang (thập niên 1980–1990):** Sự ra đời của giao diện đồ họa (GUI), CD-ROM, định dạng nén JPEG/MP3 và phần mềm trình diễn cho phép lưu trữ đồng thời chữ, ảnh, âm thanh trên máy tính cá nhân.\n3. **Giai đoạn Web tương tác & Băng thông rộng (thập niên 2000):** Sự xuất hiện của Web 2.0, YouTube (2005), mạng xã hội và truyền phát trực tuyến (Streaming) biến mỗi cá nhân thành một nhà xuất bản nội dung.\n4. **Giai đoạn Di động, Đám mây & AI tạo sinh (từ 2010 đến nay):** Điện thoại thông minh, mạng 5G, thực tế tăng cường (AR/VR) và AI tạo sinh hỗ trợ sản xuất văn bản, hình ảnh, giọng đọc, video với tốc độ chưa từng có.\n\n### 2. Giải mã các mô hình truyền thông kinh điển trong bối cảnh số\n\nĐể thiết kế một thông điệp đa phương tiện thuyết phục, người làm kinh tế số cần nắm vững ba mô hình truyền thông nền tảng:\n\n- **Mô hình tuyến tính Shannon–Weaver (1949):** Gồm 6 mắt xích: *Nguồn tin (Sender) → Mã hóa (Encoding) → Kênh truyền (Channel) → Giải mã (Decoding) → Người nhận (Receiver)* và yếu tố phá vỡ là **Nhiễu (Noise)**. Trong truyền thông số, nhiễu không chỉ là lỗi kỹ thuật (mạng chậm, video mờ, link hỏng) mà còn là **nhiễu ngữ nghĩa** (dùng từ chuyên môn khó hiểu) và **nhiễu tâm lý** (người xem bị phân tâm bởi hàng chục thông báo khác).\n- **Mô hình tương tác Wilbur Schramm (1954):** Bổ sung hai yếu tố sống còn là **Phản hồi (Feedback)** và **Trường kinh nghiệm chung (Field of Experience)**. Truyền thông chỉ thành công khi người gửi và người nhận có vùng giao thoa về ngôn ngữ, văn hóa và bối cảnh sống. Nếu thương hiệu dùng tiếng lóng xa lạ với khách hàng trung niên, thông điệp sẽ thất bại dù hình ảnh rất đẹp.\n- **Mô hình SMCR của David Berlo (1960):** Nhấn mạnh chất lượng của bốn trụ cột: *Source* (kỹ năng giao tiếp, thái độ, kiến thức của thương hiệu), *Message* (cấu trúc, yếu tố hình ảnh/ngôn từ), *Channel* (các giác quan thị giác, thính giác, xúc giác) và *Receiver* (đặc điểm tâm lý, văn hóa của công chúng mục tiêu).\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Kiểm soát \"Nhiễu\" theo mô hình Shannon–Weaver trong bán hàng trực tuyến**\n> Một ngân hàng số triển khai chiến dịch giới thiệu tính năng tiết kiệm tự động cho sinh viên. Bản thiết kế đầu tiên dùng thuật ngữ *\"tối ưu hóa lãi suất kép định kỳ theo cơ chế phân bổ tài sản tự động\"* khiến tỷ lệ nhấp (CTR) chỉ đạt 0,4% (**nhiễu ngữ nghĩa**). Sau khi mã hóa lại thông điệp bằng ngôn ngữ gần gũi hơn (*\"Bỏ ống heo tự động 20.000đ mỗi ngày — cuối năm có ngay quỹ du lịch\"*) kèm ảnh động minh họa số dư tăng dần, CTR tăng lên 2,3% và lượt mở tài khoản tăng gấp 3 lần.\n\n### 3. Nguyên tắc thu hẹp khoảng cách \"Mã hóa – Giải mã\"\n\nTrong kinh tế số, người nhận có quyền **bỏ qua** (*skip*) chỉ bằng một cú lướt tay. Vì vậy, khâu mã hóa thông điệp phải đặt góc nhìn người nhận làm trung tâm: kiểm thử thông điệp trên nhóm nhỏ khách hàng thật trước khi tung chiến dịch lớn, sử dụng ẩn dụ trực quan quen thuộc và luôn mở sẵn kênh phản hồi (bình luận, khảo sát nhanh, tin nhắn trực tiếp) để kịp thời điều chỉnh khi phát hiện hiểu nhầm.\n\n> [!TIP]\n> **Kiểm tra \"Trường kinh nghiệm chung\" trước khi xuất bản**\n> Trước khi đăng bất kỳ bài truyền thông hay video nào, hãy tự hỏi 3 câu theo mô hình Schramm: *(1) Khách hàng mục tiêu có hiểu ngay toàn bộ từ ngữ và biểu tượng trong 5 giây không? (2) Bối cảnh hình ảnh có phản ánh đúng đời sống thực của họ không? (3) Họ có thể phản hồi ngay bằng cách nào?*\n> Nguồn: [Understanding Media and Culture — UMN Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/understanding-media-and-culture-an-introduction-to-mass-communication).\n\n> [!WARNING]\n> **Nhầm lẫn giữa \"Đã phát đi\" và \"Đã truyền thông thành công\"**\n> Doanh nghiệp đăng 100 bài viết hay đạt 1 triệu lượt hiển thị (Impressions) không đồng nghĩa khách hàng đã hiểu đúng hoặc tin tưởng thương hiệu. Nếu thiếu cơ chế đo lường phản hồi và kiểm tra mức độ giải mã, chiến dịch chỉ đang tạo ra tiếng ồn tốn kém.",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i02_art2",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Mô hình Truyền thông Marketing Tích hợp (IMC) & Ứng dụng Multimedia trong Kinh doanh",
      "summary": "Phễu hành trình khách hàng (AIDA & See–Think–Do–Care), Truyền thông Marketing Tích hợp (IMC) và 5 nhóm ứng dụng Multimedia nổi bật.",
      "contentText": "## 1. Truyền thông Marketing Tích hợp (IMC) trong kỷ nguyên đa kênh\n\n**Truyền thông Marketing Tích hợp** (*Integrated Marketing Communications — IMC*) là chiến lược phối hợp chặt chẽ mọi điểm chạm truyền thông (quảng cáo, quan hệ công chúng PR, khuyến mãi, tiếp thị trực tiếp, bán hàng cá nhân và nội dung số) để truyền đi một **thông điệp nhất quán, mạch lạc và lấy khách hàng làm trung tâm**. Nếu một thương hiệu quảng cáo trên YouTube theo phong cách sang trọng tối giản nhưng trang bán hàng trên sàn thương mại điện tử lại dùng banner rối rắm, chữ nhấp nháy, khách hàng sẽ mất niềm tin ngay lập tức.\n\n### 2. Bản đồ định dạng đa phương tiện theo hành trình khách hàng (AIDA & STDC)\n\nMỗi giai đoạn trong phễu hành trình khách hàng đòi hỏi một loại nội dung đa phương tiện khác nhau để dẫn dắt tự nhiên từ nhận biết đến hành động mua hàng và trung thành:\n\n| Giai đoạn (AIDA / STDC) | Mục tiêu tâm lý của khách hàng | Định dạng đa phương tiện phù hợp nhất |\n| :--- | :--- | :--- |\n| **Attention / See** (Nhận biết) | Dừng lại chú ý giữa hàng nghìn nội dung lướt qua | Video ngắn 15–30s (Reels/TikTok), hình ảnh bắt mắt, TVC/Bumper Ads, Meme có kiểm soát |\n| **Interest / Think** (Quan tâm & Cân nhắc) | Tìm hiểu sâu giải pháp, so sánh giá trị | Infographic so sánh, Podcast chuyên sâu, bài Blog/Video hướng dẫn (How-to), Webinar |\n| **Desire & Action / Do** (Mong muốn & Chuyển đổi) | Xóa bỏ nghi ngờ cuối cùng và ra quyết định mua | Video review thực tế (UGC), Demo sản phẩm 360°, Livestream ưu đãi, Landing Page rõ CTA |\n| **Retention / Care** (Chăm sóc & Trung thành) | Sử dụng hiệu quả và giới thiệu cho bạn bè | Video Onboarding hướng dẫn sử dụng, Email cá nhân hóa, Cộng đồng khách hàng thân thiết |\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Chuỗi nội dung IMC cho sản phẩm thiết bị gia dụng thông minh**\n> Một thương hiệu robot hút bụi tại Việt Nam không chạy duy nhất một mẫu quảng cáo \"Giảm giá 50%\" cho mọi đối tượng. Ở tầng **See**, họ tung video 20 giây quay cảnh robot tự né dây điện và lau sạch vết cà phê trên sàn gỗ. Ở tầng **Think**, họ cung cấp Infographic so sánh lực hút, độ ồn (dB) và chi phí thay phụ kiện so với 3 dòng máy cùng phân khúc. Ở tầng **Do**, họ tổ chức phiên livestream thử nghiệm trực tiếp trên sàn thương mại điện tử kèm voucher giới hạn. Ở tầng **Care**, khách hàng quét mã QR trên vỏ hộp để xem chuỗi video 2 phút hướng dẫn vệ sinh màng lọc định kỳ.\n\n### 3. Năm nhóm ứng dụng Multimedia chủ lực trong kinh tế số\n\n1. **Thương mại điện tử & Bán lẻ đa kênh (Omnichannel Retail):** Ảnh sản phẩm đa góc độ, video thử đồ thực tế, phòng thử ảo bằng công nghệ thực tế tăng cường (AR Try-On) và livestream thương mại (*Shoppertainment*).\n2. **Đào tạo trực tuyến & Quản trị tri thức (EdTech & E-Learning):** Bài giảng tương tác H5P, video microlearning, mô phỏng phòng thí nghiệm ảo và hệ thống LMS chuẩn quốc tế.\n3. **Truyền thông doanh nghiệp & Quan hệ nhà đầu tư (Corporate PR):** Báo cáo thường niên dạng trang web tương tác (Interactive Annual Report), đồ họa trực quan hóa số liệu tài chính và họp báo trực tuyến.\n4. **Dịch vụ tài chính, Du lịch & Bất động sản số:** Tham quan căn hộ/khách sạn bằng công nghệ 3D/VR Tour 360°, trợ lý ảo đa phương thức (hình ảnh + giọng nói) tư vấn khách hàng 24/7.\n5. **Giải trí số & Kinh tế sáng tạo (Creator Economy):** Podcast thương hiệu, phim hoạt hình ngắn, trò chơi hóa (*Gamification*) tích điểm thưởng trong ứng dụng tiêu dùng.\n\n> [!TIP]\n> **Nguyên tắc \"Một thông điệp lớn — Nhiều định dạng bản địa hóa\" (Big Idea, Native Formats)**\n> Đừng bê nguyên một video ngang 16:9 dài 3 phút từ YouTube đăng lên TikTok hay cắt ghép gượng gạo lên Facebook. Hãy giữ chung một **ý tưởng chủ đạo (Big Idea)** nhưng biên tập lại tỷ lệ khung hình, nhịp điệu và cách mở đầu phù hợp với thói quen tiêu thụ của từng nền tảng.\n> Nguồn: [HubSpot Academy — Content & IMC Strategy](https://academy.hubspot.com/).\n\n> [!WARNING]\n> **Bỏ quên tầng \"Think\" và \"Care\" trong chiến dịch IMC**\n> Rất nhiều chiến dịch chỉ dồn tiền chạy quảng cáo chốt đơn (tầng Do) mà thiếu nội dung giáo dục thị trường (Think) và chăm sóc sau bán (Care). Hậu quả là chi phí quảng cáo ngày càng đắt đỏ còn tỷ lệ khách hàng quay lại mua lần hai gần như bằng không.",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i02_vid1",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m02",
      "itemType": "VIDEO",
      "title": "Video 2.1: Influence & Persuasion (Crash Course Media Literacy #6)",
      "summary": "Cơ chế tâm lý đằng sau sự thuyết phục trong truyền thông, quảng cáo và cách thông điệp đa phương tiện tác động đến hành vi ra quyết định.",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=VXhLmkrN0-I",
      "config": {},
      "estimatedMinutes": 11,
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i02_vid2",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m02",
      "itemType": "VIDEO",
      "title": "Video 2.2: Media Skills (Crash Course Media Literacy #11)",
      "summary": "Bộ kỹ năng cốt lõi để phân tích, giải mã, đánh giá và sáng tạo thông điệp đa phương tiện hiệu quả trong kỷ nguyên thông tin.",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=Be-A-sCIMpg",
      "config": {},
      "estimatedMinutes": 11,
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i02_fc",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Mô hình Truyền thông & IMC (6 thẻ)",
      "summary": "Củng cố kiến thức về Shannon–Weaver, Schramm, Nhiễu truyền thông, IMC và phễu AIDA/STDC.",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {
        "flashcards": [
          {
            "id": "mmd_fc2_1",
            "front": "Nhiễu ngữ nghĩa (Semantic Noise)",
            "back": "Rào cản truyền thông xảy ra khi người gửi dùng thuật ngữ, tiếng lóng hoặc biểu tượng mà người nhận hiểu sai hoặc không hiểu."
          },
          {
            "id": "mmd_fc2_2",
            "front": "Trường kinh nghiệm chung (Field of Experience)",
            "back": "Khái niệm trong mô hình Wilbur Schramm: vùng giao thoa về văn hóa, ngôn ngữ và trải nghiệm giữa người gửi và người nhận giúp truyền thông hiệu quả."
          },
          {
            "id": "mmd_fc2_3",
            "front": "Truyền thông Marketing Tích hợp (IMC)",
            "back": "Sự phối hợp đồng bộ tất cả kênh truyền thông để mang đến một thông điệp thương hiệu nhất quán, liền mạch cho khách hàng."
          },
          {
            "id": "mmd_fc2_4",
            "front": "Mô hình AIDA",
            "back": "4 bước tâm lý dẫn dắt khách hàng: Attention (Chú ý) → Interest (Quan tâm) → Desire (Mong muốn) → Action (Hành động)."
          },
          {
            "id": "mmd_fc2_5",
            "front": "Shoppertainment",
            "back": "Xu hướng kết hợp giữa mua sắm trực tuyến và nội dung giải trí đa phương tiện (video ngắn, livestream tương tác) trong thương mại điện tử."
          },
          {
            "id": "mmd_fc2_6",
            "front": "UGC (User-Generated Content)",
            "back": "Nội dung do chính người dùng/khách hàng thật tạo ra (video unbox, ảnh đánh giá, nhận xét), có sức thuyết phục rất cao ở giai đoạn chốt đơn."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i02_quiz",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 2: Mô hình Truyền thông & Ứng dụng Multimedia (6 câu • 10 phút)",
      "summary": "Đánh giá khả năng phân tích mô hình Shannon–Weaver, Schramm, IMC và ứng dụng Multimedia (CLO1, CLO2).",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "mmd_q02_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2",
            "content": "Mô hình truyền thông của Wilbur Schramm bổ sung hai thành phần quan trọng nào so với mô hình tuyến tính Shannon–Weaver ban đầu?",
            "options": [
              {
                "id": "a",
                "text": "Phản hồi (Feedback) và Trường kinh nghiệm chung (Field of Experience)"
              },
              {
                "id": "b",
                "text": "Tốc độ đường truyền Internet và Độ phân giải màn hình"
              },
              {
                "id": "c",
                "text": "Chi phí quảng cáo trả phí và Tỷ lệ chuyển đổi đơn hàng"
              },
              {
                "id": "d",
                "text": "Bản quyền âm thanh và Giấy phép phát sóng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Schramm biến truyền thông từ một chiều thành vòng lặp tương tác hai chiều dựa trên phản hồi và nền tảng kinh nghiệm chung giữa hai bên."
          },
          {
            "id": "mmd_q02_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2",
            "content": "Bản chất cốt lõi của Truyền thông Marketing Tích hợp (IMC) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Phối hợp mọi kênh và điểm chạm truyền thông để truyền tải một thông điệp nhất quán, lấy khách hàng làm trung tâm"
              },
              {
                "id": "b",
                "text": "Chỉ sử dụng duy nhất một kênh truyền thông để tiết kiệm nhân sự"
              },
              {
                "id": "c",
                "text": "Thiết kế mỗi mạng xã hội một phong cách màu sắc và thông điệp hoàn toàn khác biệt"
              },
              {
                "id": "d",
                "text": "Tập trung 100% ngân sách vào giảm giá trực tiếp mà không làm nội dung"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "IMC đảm bảo khách hàng dù tiếp xúc với thương hiệu ở website, mạng xã hội hay cửa hàng đều nhận thấy bản sắc và lời hứa nhất quán."
          },
          {
            "id": "mmd_q02_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2",
            "content": "Một bài viết quảng cáo bảo hiểm cho người lao động phổ thông nhưng sử dụng dày đặc thuật ngữ tài chính tiếng Anh khiến người đọc không hiểu và thoát trang. Đây là ví dụ điển hình của loại nhiễu nào?",
            "options": [
              {
                "id": "a",
                "text": "Nhiễu ngữ nghĩa (Semantic Noise)"
              },
              {
                "id": "b",
                "text": "Nhiễu vật lý do mất điện lưới"
              },
              {
                "id": "c",
                "text": "Nhiễu phần cứng do lỗi loa thiết bị"
              },
              {
                "id": "d",
                "text": "Nhiễu mạng do đứt cáp quang biển"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nhiễu ngữ nghĩa phát sinh khi cách mã hóa ngôn từ hoặc ký hiệu vượt ra ngoài vốn từ và trường kinh nghiệm của người nhận."
          },
          {
            "id": "mmd_q02_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2",
            "content": "Trong phễu hành trình khách hàng See–Think–Do–Care, định dạng Infographic so sánh tính năng và Video hướng dẫn chuyên sâu phát huy hiệu quả cao nhất ở giai đoạn nào?",
            "options": [
              {
                "id": "a",
                "text": "Giai đoạn Think (Quan tâm và cân nhắc lựa chọn giải pháp)"
              },
              {
                "id": "b",
                "text": "Giai đoạn khách hàng chưa từng nghe đến nhu cầu sản phẩm"
              },
              {
                "id": "c",
                "text": "Giai đoạn chỉ cần nhắc thanh toán đơn hàng đã bỏ vào giỏ"
              },
              {
                "id": "d",
                "text": "Giai đoạn lưu trữ hóa đơn kế toán nội bộ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ở giai đoạn Think, khách hàng đã có nhu cầu và đang tìm kiếm dữ liệu trực quan, so sánh minh bạch để đánh giá các phương án."
          },
          {
            "id": "mmd_q02_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2",
            "content": "Một doanh nghiệp du lịch muốn tăng tỷ lệ đặt phòng resort cao cấp từ khách hàng ở xa còn e ngại thực tế không giống ảnh chụp. Ứng dụng Multimedia nào giải quyết trực diện rào cản niềm tin này nhất?",
            "options": [
              {
                "id": "a",
                "text": "Tích hợp tour tham quan thực tế ảo 3D/VR 360° ngay trên trang đặt phòng kết hợp video đánh giá thực tế của khách lưu trú (UGC)"
              },
              {
                "id": "b",
                "text": "Đăng thêm 500 chữ mô tả bằng văn bản thuần túy về diện tích phòng"
              },
              {
                "id": "c",
                "text": "Chỉ sử dụng ảnh đồ họa vẽ tay thay cho ảnh thực tế khu nghỉ dưỡng"
              },
              {
                "id": "d",
                "text": "Ẩn toàn bộ hình ảnh phòng ốc để tạo sự bí ẩn cho khách hàng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "VR 360° và video UGC cho phép khách hàng tự kiểm chứng không gian thực tế, giảm mạnh bất cân xứng thông tin trước khi đặt phòng."
          },
          {
            "id": "mmd_q02_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2",
            "content": "Một công ty sản xuất video ngang 16:9 dài 4 phút giới thiệu doanh nghiệp trên YouTube rồi đăng nguyên xi lên TikTok nhưng tỷ lệ xem hết dưới 2%. Theo nguyên tắc IMC hiện đại, nhóm cần làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Giữ nguyên thông điệp cốt lõi (Big Idea) nhưng biên tập lại thành video dọc 9:16 dài 30–45 giây, mở đầu nhanh và có phụ đề chuẩn TikTok"
              },
              {
                "id": "b",
                "text": "Tăng ngân sách quảng cáo gấp 5 lần cho đúng file video ngang 4 phút đó"
              },
              {
                "id": "c",
                "text": "Xóa kênh TikTok và khẳng định nền tảng này không phù hợp để làm truyền thông"
              },
              {
                "id": "d",
                "text": "Cắt bỏ toàn bộ âm thanh của video 4 phút để giảm dung lượng tệp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nguyên tắc Native Formats đòi hỏi thích ứng tỷ lệ khung hình, nhịp dựng và độ dài theo hành vi người dùng từng nền tảng trong khi vẫn giữ nhất quán Big Idea."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i03_art1",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Hệ thống Nhận diện Thương hiệu (Brand Identity), Logo, Màu sắc & Typography",
      "summary": "Vai trò của bộ nhận diện thương hiệu, nguyên tắc thiết kế Logo/Namecard, hệ màu số (RGB/HEX/CMYK) và nghệ thuật phân cấp chữ (Typography).",
      "contentText": "## 1. Vai trò chiến lược của Hệ thống Nhận diện Thương hiệu (Brand Identity)\n\n**Hệ thống nhận diện thương hiệu** (*Brand Identity System*) là tập hợp toàn bộ các dấu hiệu trực quan và cảm quan giúp công chúng nhận ra ngay lập tức một doanh nghiệp giữa hàng nghìn đối thủ cạnh tranh. Nếu **Thương hiệu (Brand)** là cảm nhận và niềm tin trong tâm trí khách hàng, thì **Bộ nhận diện thương hiệu** chính là \"bộ trang phục, giọng nói và ngôn ngữ hình thể\" hữu hình tạo nên cảm nhận đó.\n\nTrong kinh tế số, khách hàng gặp thương hiệu trên hàng chục kích thước màn hình khác nhau — từ biểu tượng nhỏ 16×16 pixel (Favicon) trên trình duyệt web, ảnh đại diện hình tròn trên mạng xã hội cho tới biển hiệu ngoài trời rộng hàng chục mét. Một bộ nhận diện nhất quán giúp:\n- **Tăng tốc độ ghi nhớ (Brand Recall):** Màu sắc nhất quán có thể tăng khả năng nhận diện thương hiệu lên tới 80%.\n- **Tạo ấn tượng chuyên nghiệp & tin cậy:** Khách hàng vô thức đánh giá chất lượng sản phẩm/dịch vụ thông qua độ chỉn chu của thiết kế giao diện và ấn phẩm.\n- **Tiết kiệm chi phí thiết kế dài hạn:** Nhờ có bộ quy chuẩn sẵn (Brand Guidelines), đội ngũ marketing và đối tác không phải mất thời gian đoán lại màu sắc hay phông chữ cho từng chiến dịch.\n\n### 2. Bốn trụ cột thị giác cốt lõi của Brand Identity\n\n1. **Logo & Biểu tượng (Logo System):** Bao gồm biểu tượng (*Symbol/Icon*), chữ thương hiệu (*Wordmark*) và khẩu hiệu (*Tagline*). Một logo tốt phải đảm bảo 4 tiêu chí: **Đơn giản** (dễ nhớ trong 2 giây), **Độc đáo** (không gây nhầm lẫn), **Linh hoạt tỷ lệ** (hiển thị sắc nét từ kích thước favicon đến pano ngoài trời — bắt buộc xuất ở định dạng vector như SVG/AI) và **Hoạt động tốt cả ở bản đơn sắc** (đen/trắng).\n2. **Hệ thống Màu sắc (Color Palette):** Thường chia theo quy tắc **60–30–10** (60% màu nền/chủ đạo nhẹ, 30% màu thương hiệu chính, 10% màu nhấn CTA). Người làm đa phương tiện bắt buộc phân biệt ba hệ màu kỹ thuật:\n   - **RGB & HEX (`#RRGGBB`):** Hệ màu cộng phát sáng dùng cho **màn hình số** (Website, App, Slide, Mạng xã hội).\n   - **CMYK (Cyan–Magenta–Yellow–Key/Black):** Hệ màu trừ dùng cho **in ấn vật lý** (Namecard, Catalogue, Bao bì, Poster).\n   - **Pantone (PMS):** Hệ màu pha sẵn chuẩn hóa quốc tế giúp màu in đồng nhất tuyệt đối trên mọi nhà in.\n3. **Hệ thống Chữ (Typography):** Quy định rõ phông chữ tiêu đề (*Display/Heading*), phông chữ nội dung (*Body*) và thang kích thước phân cấp (*Type Scale*). Phông chữ **Không chân (Sans-serif)** như Inter, Be Vietnam Pro, Roboto thường dễ đọc trên màn hình số hiện đại; phông chữ **Có chân (Serif)** như Merriweather, Playfair Display gợi cảm giác truyền thống, học thuật hoặc sang trọng.\n4. **Phong cách Hình ảnh & Biểu tượng (Imagery & Iconography):** Quy định tông ánh sáng ảnh chụp, góc máy, kiểu đường nét icon (nét mảnh hay mảng đặc) để toàn bộ bài đăng và trang web trông như cùng một nguồn sáng tạo.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Chuyển đổi hệ màu khi in ấn phẩm thương hiệu**\n> Một nhóm sinh viên thiết kế bộ nhận diện cho quán trà sữa sử dụng màu xanh neon rực rỡ trên hệ màu **RGB** (`#00FFCC`) trên màn hình máy tính. Khi mang đi in 1.000 tờ rơi và namecard mà không chuyển đổi sang hệ màu **CMYK** để kiểm tra trước (*Soft Proofing*), bản in thực tế bị xỉn sang màu xanh rêu nhợt nhạt. Quy trình chuẩn luôn yêu cầu quy đổi và thử bản in mẫu (Print Proof) trước khi sản xuất hàng loạt.\n\n> [!TIP]\n> **Nguyên tắc \"Tối đa 2 họ phông chữ & Tương phản WCAG\"**\n> Để thiết kế luôn tinh gọn và chuyên nghiệp, chỉ nên phối **tối đa 2 họ phông chữ** (1 cho tiêu đề, 1 cho đoạn văn) và đảm bảo độ tương phản màu chữ trên nền đạt tối thiểu **4,5:1** theo chuẩn tiếp cận web (WCAG AA) để người đọc không bị mỏi mắt trên điện thoại ngoài trời.\n> Nguồn: [GCFGlobal — Beginning Graphic Design: Branding, Color & Typography](https://edu.gcfglobal.org/en/beginning-graphic-design/).\n\n> [!WARNING]\n> **Không tự ý kéo dãn tỷ lệ logo hoặc đặt logo lên nền rối**\n> Hai lỗi phổ biến nhất phá hỏng nhận diện thương hiệu là kéo méo logo (không giữ khóa tỷ lệ khung hình) và đặt logo màu tối lên ảnh nền nhiều chi tiết. Bộ Brand Guidelines bắt buộc quy định vùng trống an toàn (*Clear Space*) quanh logo và cung cấp sẵn phiên bản logo âm bản (màu trắng) để đặt trên nền tối.",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i03_art2",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Ứng dụng Bộ Nhận diện trên Ấn phẩm Truyền thống – Số & Kể chuyện Thị giác (Visual Storytelling)",
      "summary": "Thiết kế đồng bộ từ Namecard, Bao thư, Poster, Catalogue, Quà tặng đến Brand Kit số và ứng dụng kể chuyện thị giác thuyết phục khách hàng.",
      "contentText": "## 1. Hệ sinh thái điểm chạm ứng dụng Bộ nhận diện thương hiệu\n\nMột bộ nhận diện chỉ phát huy sức mạnh khi được triển khai nhất quán trên cả **điểm chạm vật lý** lẫn **điểm chạm số**:\n\n### Nhóm 1: Ấn phẩm văn phòng & Giao dịch trực tiếp\n- **Danh thiếp (Namecard / Business Card):** Kích thước tiêu chuẩn 90×54 mm (hoặc 88×53 mm), trình bày tối giản thông tin liên hệ và tích hợp **mã QR** dẫn trực tiếp tới danh thiếp điện tử (e-Card) hoặc Website doanh nghiệp.\n- **Bao thư, Giấy tiêu đề (Letterhead) & Kẹp tài liệu (Folder):** Dùng trong gửi hợp đồng, thư mời đối tác, hồ sơ năng lực (Company Profile) — thể hiện sự chỉn chu và pháp lý minh bạch.\n- **Ấn phẩm văn phòng & Quà tặng khuyến mãi:** Sổ tay, bút bi, áo đồng phục, túi vải Canvas, bình giữ nhiệt, móc khóa — biến khách hàng và nhân viên thành \"đại sứ thương hiệu di động\".\n\n### Nhóm 2: Ấn phẩm quảng bá & Trưng bày (POSM / OOH)\n- **Poster, Brochure & Catalogue:** Truyền đạt danh mục sản phẩm/dịch vụ theo bố cục lưới (*Grid*) rõ ràng, kết hợp phiên bản Catalogue PDF tương tác có gắn liên kết đặt hàng trực tiếp.\n- **Bandrole, Standee & Pano ngoài trời:** Người đi đường chỉ có 3–5 giây lướt qua nên bố cục bắt buộc tuân thủ nguyên tắc tối giản: **1 hình ảnh đắt giá + 1 tiêu đề dưới 7 từ + 1 thông tin liên hệ/QR dễ quét**.\n\n### Nhóm 3: Điểm chạm Đa phương tiện số (Digital Brand Kit)\n- Bộ mẫu thiết kế (*Templates*) trên Canva/Figma cho ảnh bìa Facebook, ảnh đại diện, Thumbnail YouTube, khung video ngắn (Intro/Outro/Lower-third), chữ ký Email (Email Signature) và mẫu Slide thuyết trình doanh nghiệp.\n\n| Nhóm ứng dụng | Hạng mục tiêu biểu | Lưu ý kỹ thuật cốt lõi |\n| :--- | :--- | :--- |\n| **Văn phòng & Đối tác** | Namecard, Letterhead, Folder, Bao thư | Hệ màu CMYK, độ phân giải 300 DPI, chừa lề xén (Bleed 2–3 mm) |\n| **Quảng bá & Sự kiện** | Poster, Catalogue, Bandrole, Pano, Quà tặng | Phân cấp chữ lớn, kiểm tra khoảng cách đọc thực tế, chất liệu bền màu |\n| **Không gian số** | Brand Kit (Canva/Figma), Social Templates, Slide | Hệ màu RGB/HEX, chuẩn kích thước từng nền tảng, file nhẹ (WebP/SVG) |\n\n### 2. Kể chuyện Thị giác (Visual Storytelling) và Bố cục (Layout & Hierarchy)\n\n**Kể chuyện thị giác** (*Visual Storytelling*) là nghệ thuật dẫn dắt cảm xúc và nhận thức người xem thông qua chuỗi hình ảnh, màu sắc và bố cục mà không cần giải thích dài dòng. Bốn nguyên tắc bố cục kinh điển mọi nhà thiết kế truyền thông cần áp dụng:\n\n1. **Phân cấp thị giác (Visual Hierarchy):** Dùng kích thước, độ đậm và màu nhấn để điều hướng mắt người xem theo trình tự: *Tiêu đề chính → Hình ảnh trọng tâm → Nội dung phụ → Nút hành động (CTA)*.\n2. **Quy luật Cận kề & Căn gióng (Proximity & Alignment):** Nhóm các thông tin liên quan lại gần nhau và căn thẳng theo đường lưới (*Grid*) giúp bố cục gọn gàng, dễ quét mắt theo mô hình chữ **Z** (cho Poster/Banner) hoặc chữ **F** (cho bài viết/Website).\n3. **Khoảng trắng (White Space / Negative Space):** Khoảng trống không phải là vùng bị lãng phí; nó giúp mắt người xem \"thở\" và làm nổi bật chủ thể chính, tạo cảm giác cao cấp.\n4. **Sự nhất quán và Lặp lại (Repetition):** Lặp lại nhất quán kiểu góc bo, đường kẻ, màu nhấn và biểu tượng trên mọi trang slide hay ấn phẩm để khắc sâu dấu ấn thương hiệu.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Áp dụng quy tắc chữ Z và khoảng trắng cho Poster sự kiện sinh viên**\n> Thay vì nhồi nhét 15 dòng chữ kín từ mép trên xuống mép dưới, ban tổ chức ngày hội Việc làm Kinh tế số chia Poster theo lưới 12 cột: góc trên trái đặt logo trường và đối tác, trọng tâm giữa đặt tiêu đề lớn + hình ảnh minh họa sinh viên tương tác công nghệ, góc dưới phải đặt mã QR đăng ký nổi bật trên nền màu nhấn, chừa lại 35% khoảng trắng thoáng mắt. Lượt quét mã QR đăng ký từ Poster đặt tại sảnh tăng gấp 2,5 lần so với mẫu cũ.\n\n> [!TIP]\n> **Xây dựng Mini Brand Guidelines chỉ trong 1 trang (One-Page Brand Sheet)**\n> Với doanh nghiệp SME hoặc dự án sinh viên, không nhất thiết phải làm cuốn cẩm nang thương hiệu dày 100 trang. Một trang **One-Page Brand Sheet** chứa đủ: 3 phiên bản Logo, bảng mã màu HEX/CMYK, 2 phông chữ chuẩn và 3 ví dụ bố cục đúng/sai đã đủ để cả nhóm thiết kế đồng bộ 100%.\n> Nguồn: [GCFGlobal — Beginning Graphic Design: Layout & Composition](https://edu.gcfglobal.org/en/beginning-graphic-design/).\n\n> [!WARNING]\n> **Đừng quên chừa vùng tràn lề (Bleed) khi xuất file in ấn**\n> Rất nhiều ấn phẩm Namecard, Catalogue, Folder sau khi cắt xén bị hở viền trắng mất thẩm mỹ do người thiết kế không kéo nền tràn ra ngoài kích thước thành phẩm từ **2–3 mm** và không đặt chữ cách mép cắt tối thiểu **5 mm** (*Safe Margin*).",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i03_vid1",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m03",
      "itemType": "VIDEO",
      "title": "Video 3.1: Beginning Graphic Design — Branding & Identity (LearnFree)",
      "summary": "Trực quan hóa các thành phần của bộ nhận diện thương hiệu (Logo, màu sắc, kiểu chữ, hình ảnh) và cách duy trì sự nhất quán thương hiệu.",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=l-S2Y3SF3mM",
      "config": {},
      "estimatedMinutes": 7,
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i03_vid2",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m03",
      "itemType": "VIDEO",
      "title": "Video 3.2: Beginning Graphic Design — Color (LearnFree)",
      "summary": "Lý thuyết màu sắc, vòng tròn màu, cách phối màu hài hòa và tránh lỗi tương phản trong thiết kế nhận diện thương hiệu.",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=_2LLXnUdUIc",
      "config": {},
      "estimatedMinutes": 7,
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i03_fc",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Nhận diện Thương hiệu & Bố cục Thị giác (6 thẻ)",
      "summary": "Ôn nhanh hệ màu RGB/CMYK, Vector Logo, Phân cấp thị giác, Khoảng trắng và Bleed in ấn.",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {
        "flashcards": [
          {
            "id": "mmd_fc3_1",
            "front": "Hệ màu RGB & HEX",
            "back": "Hệ màu ánh sáng (Red–Green–Blue) dùng cho mọi sản phẩm hiển thị trên màn hình điện tử như Website, App, Slide và mạng xã hội."
          },
          {
            "id": "mmd_fc3_2",
            "front": "Hệ màu CMYK",
            "back": "Hệ màu mực in (Cyan–Magenta–Yellow–Black) dùng cho ấn phẩm in ấn vật lý như Namecard, Bao thư, Poster, Catalogue và bao bì."
          },
          {
            "id": "mmd_fc3_3",
            "front": "Đồ họa Vector (SVG/AI)",
            "back": "Định dạng lưu trữ hình ảnh bằng phương trình toán học, có thể phóng to hay thu nhỏ vô hạn mà không bao giờ bị vỡ hạt — chuẩn bắt buộc cho Logo."
          },
          {
            "id": "mmd_fc3_4",
            "front": "Phân cấp thị giác (Visual Hierarchy)",
            "back": "Nghệ thuật sắp xếp kích thước, màu sắc và độ đậm để dẫn dắt ánh mắt người xem từ thông tin quan trọng nhất đến chi tiết phụ."
          },
          {
            "id": "mmd_fc3_5",
            "front": "Khoảng trắng (White Space)",
            "back": "Khoảng trống có chủ đích xung quanh các phần tử thiết kế giúp bố cục thoáng đãng, dễ đọc và tăng cảm giác chuyên nghiệp, cao cấp."
          },
          {
            "id": "mmd_fc3_6",
            "front": "Vùng tràn lề in ấn (Bleed)",
            "back": "Phần màu nền hoặc hình ảnh được kéo dư ra ngoài kích thước thành phẩm 2–3 mm để tránh lộ viền trắng khi máy cắt xén ấn phẩm."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i03_quiz",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 3: Bộ Nhận diện Thương hiệu & Kể chuyện Thị giác (6 câu • 10 phút)",
      "summary": "Kiểm tra kỹ thuật thiết kế Logo, chọn hệ màu, phân cấp thị giác và quy chuẩn in ấn – số (CLO1, CLO2, CLO3).",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "mmd_q03_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3",
            "content": "Định dạng tệp nào là chuẩn bắt buộc để lưu trữ Logo gốc giúp phóng to lên bảng quảng cáo ngoài trời mà không bị vỡ hạt?",
            "options": [
              {
                "id": "a",
                "text": "Định dạng đồ họa Vector (như SVG, AI, EPS)"
              },
              {
                "id": "b",
                "text": "Ảnh chụp màn hình lưu dưới dạng ảnh nén nhỏ"
              },
              {
                "id": "c",
                "text": "Tệp văn bản thuần túy không có đồ họa"
              },
              {
                "id": "d",
                "text": "Tệp âm thanh nén chất lượng thấp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đồ họa Vector được mô tả bằng các đường cong toán học nên giữ độ sắc nét tuyệt đối ở mọi kích thước phóng đại."
          },
          {
            "id": "mmd_q03_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3",
            "content": "Khi xuất file thiết kế Namecard, Bao thư và Catalogue gửi sang nhà in offset, cần thiết lập hệ màu và độ phân giải nào?",
            "options": [
              {
                "id": "a",
                "text": "Hệ màu CMYK và độ phân giải 300 DPI kèm vùng tràn lề (Bleed)"
              },
              {
                "id": "b",
                "text": "Hệ màu RGB và độ phân giải 72 DPI không cần tràn lề"
              },
              {
                "id": "c",
                "text": "Chỉ dùng ảnh động GIF với 256 màu cơ bản"
              },
              {
                "id": "d",
                "text": "Hệ màu HEX tối ưu riêng cho trình duyệt web"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "In ấn vật lý sử dụng mực in 4 màu CMYK, yêu cầu mật độ điểm ảnh cao 300 DPI để sắc nét và chừa vùng bleed 2–3 mm tránh lộ mép trắng."
          },
          {
            "id": "mmd_q03_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3",
            "content": "Vai trò chính của Khoảng trắng (White Space) trong bố cục Poster, Slide hoặc giao diện Website là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tạo không gian nghỉ cho mắt, làm nổi bật chủ thể trọng tâm và tăng tính chuyên nghiệp của thiết kế"
              },
              {
                "id": "b",
                "text": "Là phần diện tích bị lãng phí cần điền thêm nhiều chữ cho đầy trang"
              },
              {
                "id": "c",
                "text": "Giảm dung lượng tệp PDF xuống mức tối thiểu"
              },
              {
                "id": "d",
                "text": "Chỉ dùng cho các ấn phẩm đen trắng không có màu sắc"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khoảng trắng có chủ đích giúp phân nhóm thông tin rõ ràng, tăng khả năng đọc hiểu và nâng tầm thẩm mỹ thương hiệu."
          },
          {
            "id": "mmd_q03_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3",
            "content": "Quy tắc phối màu 60–30–10 trong thiết kế hệ thống nhận diện thương hiệu số có ý nghĩa gì?",
            "options": [
              {
                "id": "a",
                "text": "60% màu nền trung tính thoáng mắt, 30% màu chủ đạo thương hiệu và 10% màu nhấn cho nút hành động hoặc điểm trọng tâm"
              },
              {
                "id": "b",
                "text": "Dùng đồng đều 60 màu khác nhau trên trang chủ để gây ấn tượng mạnh"
              },
              {
                "id": "c",
                "text": "Bắt buộc dùng 60% màu đen, 30% màu đỏ và 10% màu vàng cho mọi ngành hàng"
              },
              {
                "id": "d",
                "text": "Chỉ áp dụng cho thiết kế bảng hiệu ngoài trời, không dùng cho Website"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tỷ lệ 60–30–10 tạo sự cân bằng thị giác, giữ thương hiệu nổi bật mà không gây chói mắt hay phân tán nút hành động (CTA)."
          },
          {
            "id": "mmd_q03_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3",
            "content": "Một doanh nghiệp đặt logo màu xanh dương đậm lên nền ảnh chụp buổi tối có nhiều ánh đèn rực rỡ làm logo bị chìm hẳn. Cách xử lý chuẩn Brand Guidelines là gì?",
            "options": [
              {
                "id": "a",
                "text": "Sử dụng phiên bản logo âm bản (trắng đơn sắc) đặt trên lớp phủ tối mờ (overlay) và giữ đủ vùng trống an toàn quanh logo"
              },
              {
                "id": "b",
                "text": "Kéo dãn chiều ngang của logo gấp đôi để người xem dễ thấy hơn"
              },
              {
                "id": "c",
                "text": "Đổi màu logo sang 7 màu cầu vồng ngẫu nhiên cho nổi bật hơn nền ảnh"
              },
              {
                "id": "d",
                "text": "Ghi thêm dòng chú thích giải thích vị trí logo ở cuối bức ảnh"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Brand Guidelines luôn cung cấp bản logo âm bản đơn sắc kết hợp vùng trống an toàn và nền tương phản cao để bảo toàn tính nhận diện."
          },
          {
            "id": "mmd_q03_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3",
            "content": "Bạn thiết kế Pano quảng cáo đặt ven trục đường lớn nơi người đi xe chỉ có 3–4 giây lướt qua. Phương án bố cục nào hiệu quả nhất?",
            "options": [
              {
                "id": "a",
                "text": "Một hình ảnh sản phẩm cỡ lớn sắc nét, một tiêu đề thông điệp ngắn dưới 7 từ, logo rõ ràng và một địa chỉ website/mã QR dễ nhớ"
              },
              {
                "id": "b",
                "text": "Đưa toàn bộ lịch sử 10 năm thành lập công ty và bảng giá 25 sản phẩm lên pano"
              },
              {
                "id": "c",
                "text": "Sử dụng 5 phông chữ nghệ thuật uốn lượn khác nhau để tạo sự sáng tạo"
              },
              {
                "id": "d",
                "text": "Đặt chữ màu vàng nhạt trên nền trắng để tạo cảm giác nhẹ nhàng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quảng cáo ngoài trời đòi hỏi tối giản cực độ, tương phản cao và thông điệp đọc xong trong 3 giây theo quy luật quét mắt chữ Z."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i04_art1",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Kỹ thuật Xử lý Hình ảnh, Âm thanh (Audio) & Chuẩn Nén Dữ liệu Đa phương tiện",
      "summary": "Nguyên lý số hóa tín hiệu, phân biệt nén Lossy và Lossless, chuẩn định dạng ảnh WebP/PNG/JPEG/SVG và kỹ thuật thu – xử lý âm thanh Podcast.",
      "contentText": "## 1. Số hóa tín hiệu và Bài toán Nén dữ liệu (Compression)\n\nMọi hình ảnh, âm thanh hay thước phim ngoài đời thực đều là **tín hiệu tương tự** (*Analog*) biến thiên liên tục. Để máy tính lưu trữ và truyền tải qua Internet, chúng phải được chuyển thành **tín hiệu số** (*Digital*) gồm các chuỗi bit `0` và `1` thông qua quá trình lấy mẫu (*Sampling*) và lượng tử hóa (*Quantization*). Tuy nhiên, dữ liệu đa phương tiện thô (*Uncompressed*) có dung lượng khổng lồ: một phút video Full HD chưa nén có thể chiếm hơn 10 GB!\n\nĐó là lý do **kỹ thuật nén dữ liệu** (*Data Compression*) trở thành nền tảng sống còn của giao tiếp đa phương tiện:\n- **Nén không mất dữ liệu (Lossless Compression):** Giảm dung lượng bằng cách loại bỏ sự dư thừa toán học (ví dụ: thuật toán Run-Length Encoding, Huffman) mà khi giải nén có thể khôi phục chính xác 100% dữ liệu gốc. *Ví dụ:* PNG, FLAC, WAV nén, ZIP. Dùng cho lưu trữ bản gốc (master), logo trong suốt, ảnh chụp màn hình có chữ sắc nét.\n- **Nén có mất dữ liệu (Lossy Compression):** Loại bỏ có chọn lọc những chi tiết mà mắt và tai người khó phân biệt (dựa trên tâm lý thị giác và tâm lý thính giác — *Psychoacoustics*), giúp giảm dung lượng từ 5 đến 50 lần. *Ví dụ:* JPEG, WebP, MP3, AAC, H.264/H.265.\n\n### 2. Kỹ thuật Hình ảnh số (Digital Imaging) trong kinh doanh\n\nĐể ảnh sản phẩm vừa sắc nét vừa tải nhanh trên trang web và mạng xã hội, cần nắm vững 3 thông số: **Độ phân giải (Resolution — px)**, **Tỷ lệ khung hình (Aspect Ratio)** và **Định dạng tệp**:\n\n| Định dạng ảnh | Kiểu nén | Hỗ trợ nền trong suốt | Ứng dụng tối ưu nhất trong kinh tế số |\n| :--- | :---: | :---: | :--- |\n| **JPEG / JPG** | Lossy | Không | Ảnh chụp sản phẩm, ảnh phong cảnh, ảnh sự kiện có nhiều sắc độ màu |\n| **PNG** | Lossless | Có | Logo, biểu tượng, ảnh tách nền ghép banner, ảnh chụp giao diện có chữ |\n| **WebP / AVIF** | Lossy & Lossless | Có | Chuẩn hiện đại tối ưu cho Website: nhẹ hơn JPEG/PNG 25–35% mà vẫn sắc nét |\n| **SVG** | Vector | Có | Logo, icon, biểu đồ tương tác trên web — sắc nét ở mọi độ phóng đại |\n\n### 3. Kỹ thuật Âm thanh (Audio) & Sản xuất Podcast thương hiệu\n\nTrong giao tiếp đa phương tiện, có một quy tắc vàng của giới sản xuất: **\"Người xem có thể tha thứ cho hình ảnh hơi mờ, nhưng sẽ tắt ngay lập tức nếu âm thanh rè, vọng hoặc quá nhỏ.\"**\n\n- **Thông số kỹ thuật cốt lõi:** Tần số lấy mẫu tiêu chuẩn là **44,1 kHz** (nhạc/Podcast) hoặc **48 kHz** (âm thanh đi kèm Video); độ sâu bit **16-bit hoặc 24-bit**; tốc độ bit (*Bitrate*) khuyến nghị cho MP3/AAC là **128–192 kbps** (giọng nói) và **256–320 kbps** (âm nhạc).\n- **Quy trình thu và hậu kỳ âm thanh chuẩn:**\n  1. *Không gian thu:* Chọn phòng kín ít tiếng vang (có rèm, thảm hoặc mút tiêu âm), đặt micro cách miệng 10–15 cm kèm màng lọc âm (*Pop Filter*) để khử tiếng bật hơi `p/b`.\n  2. *Xử lý hậu kỳ cơ bản (trên Audacity, Adobe Audition hoặc CapCut):* Khử nhiễu nền (*Noise Reduction*), cân bằng dải tần (*EQ* cắt tạp âm trầm dưới 80 Hz), nén dải động (*Compressor* giúp giọng nói đều âm lượng) và chuẩn hóa độ lớn (*Loudness Normalization* ở mức `-16 LUFS` cho Podcast/Web và `-14 LUFS` cho YouTube).\n  3. *Sản xuất Podcast doanh nghiệp:* Xây dựng kịch bản 3 phần (*Hook 30 giây – Nội dung phỏng vấn/kể chuyện cốt lõi – Tóm tắt & CTA*), phân phối qua RSS feed lên Spotify, Apple Podcasts và cắt trích đoạn ngắn làm video quảng bá.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Tối ưu ảnh sản phẩm trên sàn thương mại điện tử**\n> Một cửa hàng thời trang tải lên website 20 ảnh chụp sản phẩm gốc từ máy ảnh chuyên nghiệp ở định dạng PNG, mỗi ảnh nặng 8 MB (tổng 160 MB/trang), khiến trang mất 14 giây mới tải xong trên mạng 4G và 60% khách hàng bỏ đi. Sau khi thay đổi kích thước về chiều rộng 1.200 px và chuyển sang định dạng **WebP** (chất lượng 82%), mỗi ảnh chỉ còn 110 KB — thời gian tải trang giảm xuống 1,8 giây và tỷ lệ thêm vào giỏ hàng tăng 28%.\n\n> [!TIP]\n> **Kiểm tra độ lớn âm thanh bằng chỉ số LUFS**\n> Đừng chỉnh âm lượng chỉ theo cảm tính bằng tai nghe cá nhân. Hãy đặt giọng đọc chính nổi hơn nhạc nền ít nhất **15–20 dB** và chuẩn hóa tổng thể quanh `-14 LUFS` đến `-16 LUFS` để người nghe không bị giật mình khi chuyển từ video khác sang video của bạn.\n> Nguồn: [web.dev — Learn Images & Media Optimization](https://web.dev/learn/images).\n\n> [!WARNING]\n> **Tuyệt đối tránh lỗi \"Nén chồng nhiều lần\" (Generation Loss)**\n> Mỗi lần lưu đè một file nén Lossy (như JPEG hay MP3) rồi chỉnh sửa lại, chất lượng hình ảnh và âm thanh sẽ suy giảm rõ rệt. Luôn giữ file gốc chất lượng cao (RAW/WAV/PNG) trong kho lưu trữ dự án và chỉ xuất bản nén Lossy ở bước cuối cùng trước khi đăng tải.",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i04_art2",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Kỹ thuật Sản xuất Video Số & Thiết kế Infographic Chuyên nghiệp",
      "summary": "Quy trình 3 giai đoạn sản xuất Video (Tiền kỳ – Quay dựng – Hậu kỳ), chuẩn nén H.264/MP4, tỷ lệ khung hình đa nền tảng và 5 bước thiết kế Infographic.",
      "contentText": "## 1. Kỹ thuật Video số và Quy trình Sản xuất 3 Giai đoạn\n\nVideo hiện chiếm hơn 80% lưu lượng tiêu thụ Internet toàn cầu. Một video thương mại thành công không phụ thuộc vào máy quay đắt tiền mà phụ thuộc vào **kịch bản chặt chẽ, ánh sáng sạch, âm thanh rõ và nhịp dựng cuốn hút**.\n\n### Các thông số kỹ thuật video cần nắm vững\n- **Độ phân giải (Resolution):** Full HD (`1920×1080`) là chuẩn phổ thông an toàn; 4K (`3840×2160`) giúp dễ cắt cúp khung hình khi dựng mà không mất nét.\n- **Tốc độ khung hình (Frame Rate — fps):** `24 fps` tạo cảm giác điện ảnh tự nhiên; `30 fps` là chuẩn phổ biến cho bài giảng, livestream và mạng xã hội; `60 fps` phù hợp cảnh chuyển động nhanh hoặc quay chậm (*Slow-motion*).\n- **Tỷ lệ khung hình (Aspect Ratio):** `16:9` ngang cho YouTube, Website và Slide; `9:16` dọc toàn màn hình cho TikTok, Reels và YouTube Shorts; `1:1` vuông hoặc `4:5` dọc cho bảng tin Facebook/Instagram.\n- **Định dạng & Codec xuất file:** Container **MP4** kết hợp bộ mã hóa **H.264 (AVC)** hoặc **H.265 (HEVC)** mang lại sự cân bằng tốt nhất giữa độ nét, dung lượng nhẹ và khả năng phát mượt trên mọi trình duyệt, điện thoại.\n\n### Quy trình sản xuất Video 3 giai đoạn\n1. **Tiền kỳ (Pre-production — 50% thành công):** Xác định mục tiêu & đối tượng xem, viết kịch bản 2 cột (*Cột hình ảnh/Cảnh quay — Cột lời thoại/Âm thanh*), vẽ phân cảnh nhanh (*Storyboard*) và chuẩn bị bối cảnh, ánh sáng.\n2. **Sản xuất / Ghi hình (Production):** Áp dụng **quy tắc một phần ba** (*Rule of Thirds*) khi đặt khung hình, bố trí **ánh sáng 3 điểm** cơ bản (đèn chính *Key Light*, đèn bù *Fill Light*, đèn tách nền *Back Light* — hoặc tận dụng ánh sáng cửa sổ tự nhiên chiếu xiên 45°), kết hợp đa dạng cỡ cảnh (toàn cảnh, trung cảnh, cận cảnh B-roll).\n3. **Hậu kỳ (Post-production):** Dựng cắt bỏ khoảng lặng thừa (*Jump-cut*), chèn cảnh minh họa (*B-roll*), thêm phụ đề dễ đọc, chỉnh màu đồng bộ (*Color Grading*), chèn đồ họa chữ (*Lower-third*) và xuất file chuẩn MP4 H.264.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Kịch bản Video ngắn 45 giây chuẩn công thức H-V-C**\n> Một thương hiệu ứng dụng quản lý chi tiêu cho sinh viên dựng video dọc `9:16` theo công thức **Hook – Value – CTA**:\n> - **0–3 giây (Hook):** Cảnh hóa đơn trà sữa chất chồng kèm câu hỏi trực diện: *\"Cuối tháng chỉ còn 100k mà không biết tiền đi đâu?\"*\n> - **4–35 giây (Value):** Quay màn hình điện thoại thao tác quét hóa đơn tự động trong 3 giây và biểu đồ tròn phân loại chi tiêu trực quan (kèm phụ đề lớn và nhạc nền nhịp nhanh).\n> - **36–45 giây (CTA):** Kêu gọi tải miễn phí qua liên kết gắn dưới mô tả để nhận bộ mẫu ngân sách sinh viên.\n\n### 2. Kỹ thuật Thiết kế Infographic — Biến dữ liệu phức tạp thành câu chuyện trực quan\n\n**Infographic** (Đồ họa thông tin) kết hợp dữ liệu thống kê, biểu đồ, biểu tượng minh họa và văn bản cô đọng để giúp người đọc nắm bắt toàn bộ báo cáo chỉ trong 1–2 phút. Năm bước thiết kế Infographic chuẩn học thuật và kinh doanh:\n\n1. **Xác định 1 câu hỏi trung tâm & lọc số liệu xác thực:** Không nhồi nhét toàn bộ bài báo cáo vào Infographic; chỉ giữ lại 3–5 con số đắt giá nhất có nguồn trích dẫn minh bạch.\n2. **Chọn cấu trúc bố cục phù hợp bản chất dữ liệu:** Dạng *Dòng thời gian (Timeline)* cho lịch sử phát triển; dạng *So sánh 2 cột (Comparison)* cho ưu/nhược điểm; dạng *Quy trình (Process/Flowchart)* cho hướng dẫn từng bước; dạng *Thống kê (Statistical)* cho báo cáo thị trường.\n3. **Chọn đúng loại biểu đồ:** Biểu đồ cột (*Bar/Column*) để so sánh hạng mục, biểu đồ đường (*Line*) cho xu hướng theo thời gian, biểu đồ tròn/donut (*Pie*) chỉ dùng khi tổng bằng 100% và có tối đa 5 phần.\n4. **Thiết lập phân cấp thị giác & đồng bộ màu thương hiệu:** Dùng 1 màu chủ đạo + 1 màu nhấn cho con số quan trọng nhất; giữ tỷ lệ **ít nhất 30% khoảng trắng**.\n5. **Kiểm tra độ đọc & Ghi rõ nguồn dữ liệu:** Luôn đặt dòng trích dẫn nguồn và logo thương hiệu ở chân Infographic để tăng uy tín và bảo vệ quyền sở hữu khi người đọc chia sẻ lại.\n\n> [!TIP]\n> **Cắt nhịp mỗi 3–5 giây trong video ngắn**\n> Để giữ tỷ lệ xem hết (*Retention Rate*) cao trên mạng xã hội, hãy thay đổi góc máy, phóng to nhẹ khung hình (*Punch-in*) hoặc chèn hình minh họa/B-roll sau mỗi **3–5 giây** thay vì để một góc máy tĩnh kéo dài suốt 1 phút.\n> Nguồn: [GCFGlobal — Beginning Graphic Design: Layout & Composition](https://edu.gcfglobal.org/en/beginning-graphic-design/).\n\n> [!WARNING]\n> **Tránh \"Biểu đồ đánh lừa thị giác\" (Misleading Charts) trong Infographic**\n> Cắt bỏ gốc `0` trên trục tung của biểu đồ cột để phóng đại chênh lệch nhỏ, hoặc dùng biểu đồ 3D làm méo tỷ lệ diện tích là lỗi đạo đức truyền thông nghiêm trọng. Dữ liệu trực quan phải trung thực tuyệt đối với số liệu gốc.",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i04_vid1",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m04",
      "itemType": "VIDEO",
      "title": "Video 4.1: Compression — Lossless & Lossy (Crash Course Computer Science #21)",
      "summary": "Giải thích trực quan nguyên lý nén dữ liệu không mất mát (Lossless) và có mất mát (Lossy) cho văn bản, hình ảnh JPEG, âm thanh MP3 và video.",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=OtDxDvCpPL4",
      "config": {},
      "estimatedMinutes": 12,
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i04_vid2",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m04",
      "itemType": "VIDEO",
      "title": "Video 4.2: Beginning Graphic Design — Layout & Composition (LearnFree)",
      "summary": "Năm nguyên tắc vàng về bố cục (Proximity, White Space, Alignment, Contrast, Hierarchy) áp dụng trực tiếp cho thiết kế Infographic và khung hình video.",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=a5KYlHNKQB8",
      "config": {},
      "estimatedMinutes": 6,
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i04_fc",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Kỹ thuật Ảnh, Audio, Video & Infographic (6 thẻ)",
      "summary": "Ôn tập Lossy/Lossless, WebP, LUFS, H.264/MP4, B-roll và cấu trúc Infographic.",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {
        "flashcards": [
          {
            "id": "mmd_fc4_1",
            "front": "Nén Lossless vs. Nén Lossy",
            "back": "Lossless (PNG, FLAC) giữ nguyên 100% dữ liệu gốc; Lossy (JPEG, WebP, MP3, H.264) lược bỏ chi tiết khó nhận biết để giảm dung lượng gấp nhiều lần."
          },
          {
            "id": "mmd_fc4_2",
            "front": "Định dạng ảnh WebP",
            "back": "Định dạng ảnh web hiện đại hỗ trợ cả nén Lossy/Lossless và nền trong suốt, giảm 25–35% dung lượng so với JPEG/PNG ở cùng chất lượng."
          },
          {
            "id": "mmd_fc4_3",
            "front": "Chuẩn độ lớn âm thanh LUFS",
            "back": "Đơn vị đo độ lớn âm thanh cảm nhận; mức chuẩn cho Podcast/Web là khoảng -16 LUFS và YouTube là -14 LUFS."
          },
          {
            "id": "mmd_fc4_4",
            "front": "MP4 + Codec H.264",
            "back": "Cặp định dạng đóng gói và bộ mã hóa video phổ biến nhất giúp video sắc nét, dung lượng nhẹ và tương thích hầu hết trình duyệt, điện thoại."
          },
          {
            "id": "mmd_fc4_5",
            "front": "Cảnh B-roll (Cảnh phụ minh họa)",
            "back": "Các đoạn quay cận cảnh sản phẩm, bối cảnh hoặc thao tác được lồng đè lên giọng nói chính để giữ nhịp sinh động và tăng tính thuyết phục."
          },
          {
            "id": "mmd_fc4_6",
            "front": "Quy tắc một phần ba (Rule of Thirds)",
            "back": "Chia khung hình thành lưới 3×3 và đặt chủ thể hoặc đường chân trời dọc theo các giao điểm để tạo bố cục cân đối, tự nhiên."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i04_quiz",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 4: Kỹ thuật Sản xuất Ảnh, Audio, Video & Infographic (6 câu • 10 phút)",
      "summary": "Đánh giá kiến thức nén dữ liệu, định dạng ảnh/âm thanh/video và quy tắc thiết kế Infographic (CLO1, CLO2, CLO3).",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "mmd_q04_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4",
            "content": "Định dạng ảnh nào hỗ trợ nền trong suốt (transparent background) đồng thời có dung lượng tối ưu rất tốt cho tốc độ tải trang web hiện đại?",
            "options": [
              {
                "id": "a",
                "text": "WebP"
              },
              {
                "id": "b",
                "text": "BMP chưa nén"
              },
              {
                "id": "c",
                "text": "TIFF in ấn thô"
              },
              {
                "id": "d",
                "text": "JPEG tiêu chuẩn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "WebP hỗ trợ cả nền trong suốt lẫn thuật toán nén hiệu quả hơn đáng kể so với PNG và JPEG truyền thống."
          },
          {
            "id": "mmd_q04_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4",
            "content": "Tỷ lệ khung hình (Aspect Ratio) nào là chuẩn toàn màn hình tối ưu cho video ngắn trên TikTok, Instagram Reels và YouTube Shorts?",
            "options": [
              {
                "id": "a",
                "text": "9:16 (khung hình dọc)"
              },
              {
                "id": "b",
                "text": "16:9 (khung hình ngang rộng)"
              },
              {
                "id": "c",
                "text": "21:9 (khung hình siêu rộng điện ảnh)"
              },
              {
                "id": "d",
                "text": "4:3 (khung hình tivi cổ điển)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Video dọc 9:16 chiếm trọn màn hình điện thoại khi cầm thẳng đứng, tối đa hóa diện tích hiển thị và tỷ lệ giữ chân người xem."
          },
          {
            "id": "mmd_q04_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4",
            "content": "Sự khác biệt cơ bản giữa nén Lossless (không mất dữ liệu) và nén Lossy (có mất dữ liệu) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Nén Lossless cho phép khôi phục nguyên vẹn 100% dữ liệu gốc khi giải nén, còn nén Lossy loại bỏ có chọn lọc chi tiết khó nhận biết để giảm dung lượng mạnh hơn"
              },
              {
                "id": "b",
                "text": "Nén Lossless luôn tạo ra tệp nhỏ hơn nén Lossy ít nhất 10 lần"
              },
              {
                "id": "c",
                "text": "Nén Lossy chỉ dùng cho văn bản, không dùng cho hình ảnh hay âm thanh"
              },
              {
                "id": "d",
                "text": "Nén Lossless không thể mở được trên điện thoại di động"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lossless bảo toàn toàn vẹn từng bit (phù hợp lưu bản gốc, logo), còn Lossy tận dụng giới hạn giác quan con người để đạt tỷ lệ nén rất cao cho truyền tải Internet."
          },
          {
            "id": "mmd_q04_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4",
            "content": "Trong sản xuất video giáo dục hoặc bán hàng, vì sao cần chèn các cảnh quay B-roll và giữ nhạc nền thấp hơn giọng đọc 15–20 dB?",
            "options": [
              {
                "id": "a",
                "text": "Giúp minh họa trực quan nội dung đang nói, giữ nhịp xem sinh động và đảm bảo người nghe tiếp nhận rõ từng lời thoại mà không bị mỏi tai"
              },
              {
                "id": "b",
                "text": "Để kéo dài thời lượng video lên tối thiểu 30 phút"
              },
              {
                "id": "c",
                "text": "Để che giấu hoàn toàn sản phẩm thực tế khỏi người xem"
              },
              {
                "id": "d",
                "text": "Vì các nền tảng mạng xã hội cấm đăng video không có nhạc nền"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cảnh B-roll giúp cụ thể hóa thông điệp bằng hình ảnh thực, còn tách biệt âm lượng giọng đọc và nhạc nền ngăn nhiễu thính giác."
          },
          {
            "id": "mmd_q04_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4",
            "content": "Một doanh nghiệp cần đăng 30 ảnh sản phẩm chụp bằng máy ảnh lên trang bán hàng di động nhưng dung lượng gốc mỗi ảnh lên tới 12 MB dạng PNG. Giải pháp xử lý tối ưu nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Lưu riêng bản gốc làm kho lưu trữ, thay đổi kích thước ảnh web về 1.200 px và xuất định dạng WebP chất lượng 80–85%"
              },
              {
                "id": "b",
                "text": "Đăng nguyên 30 ảnh PNG 12 MB để đảm bảo ảnh không bao giờ bị nén"
              },
              {
                "id": "c",
                "text": "Thu nhỏ ảnh xuống còn 100×100 px để dung lượng nhẹ nhất có thể"
              },
              {
                "id": "d",
                "text": "Chuyển toàn bộ 30 ảnh thành tệp âm thanh MP3 rồi nhúng lên web"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Resize đúng kích thước hiển thị và xuất WebP từ bản gốc giúp giữ độ sắc nét trên màn hình di động đồng thời giảm trên 95% dung lượng tải trang."
          },
          {
            "id": "mmd_q04_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4",
            "content": "Khi thiết kế Infographic so sánh tốc độ tăng trưởng doanh thu thương mại điện tử của 4 quý trong năm, lỗi nào sau đây cần tránh tuyệt đối để đảm bảo trung thực dữ liệu?",
            "options": [
              {
                "id": "a",
                "text": "Cắt bỏ gốc 0 trên trục tung của biểu đồ cột khiến mức tăng 5% trông như tăng gấp 3 lần và không ghi nguồn số liệu"
              },
              {
                "id": "b",
                "text": "Sử dụng biểu đồ cột đơn giản với nhãn số liệu rõ ràng trên đỉnh mỗi cột"
              },
              {
                "id": "c",
                "text": "Giữ khoảng trắng 30% và dùng 1 màu nhấn cho quý đạt doanh thu cao nhất"
              },
              {
                "id": "d",
                "text": "Ghi rõ năm khảo sát và tên cơ quan thống kê ở chân Infographic"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cắt gốc 0 trên biểu đồ cột gây bóp méo tỷ lệ trực quan (Misleading Chart), vi phạm chuẩn mực đạo đức và độ tin cậy trong truyền thông dữ liệu."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i05_art1",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Lịch sử Web, Cơ chế Hoạt động, Web Tĩnh – Web Động & Tên miền / Hosting",
      "summary": "Tiến hóa Web 1.0 đến Web 3.0, mô hình Client–Server & HTTP/HTTPS, phân biệt Web tĩnh và Web động, lựa chọn Domain và Hosting phù hợp.",
      "contentText": "## 1. Lịch sử phát triển World Wide Web và Các dịch vụ Web qua Internet\n\n**World Wide Web (WWW)** do nhà khoa học máy tính Tim Berners-Lee phát minh năm 1989 tại CERN đã biến Internet từ một mạng lưới nghiên cứu học thuật thành không gian giao tiếp đa phương tiện toàn cầu. Sự tiến hóa của Web chia làm ba giai đoạn tiêu biểu:\n\n- **Web 1.0 (Read-Only Web, thập niên 1990):** Các trang HTML tĩnh một chiều như cuốn danh bạ điện tử; người dùng chỉ đọc thông tin và ít có khả năng tương tác.\n- **Web 2.0 (Social & Interactive Web, từ 2004):** Bùng nổ mạng xã hội, nội dung do người dùng tạo (UGC), thương mại điện tử, ứng dụng web tương tác mượt mà (SPA) và điện toán đám mây.\n- **Web 3.0 (Semantic & Decentralized Web):** Hướng tới web hiểu ngữ nghĩa thông minh nhờ AI, cá nhân hóa sâu và khả năng xác thực quyền sở hữu dữ liệu phân tán.\n\nCác dịch vụ Web phổ biến qua Internet bao gồm: **Website doanh nghiệp & Cổng thông tin**, **Trang đích chuyển đổi (Landing Page)**, **Cửa hàng thương mại điện tử (E-Commerce)**, **Hệ thống học tập trực tuyến (LMS)**, **Ứng dụng phần mềm dạng dịch vụ (SaaS)** và **API kết nối dữ liệu đa nền tảng**.\n\n### 2. Cơ chế hoạt động của Web: Client – Server, DNS & HTTPS\n\nKhi người dùng gõ một địa chỉ URL (ví dụ `https://vneconomics.vn/lms`) vào trình duyệt (**Client**), bốn bước diễn ra trong tích tắc:\n1. **Phân giải tên miền (DNS Lookup):** Hệ thống DNS giống như \"danh bạ điện thoại của Internet\", dịch tên miền dễ nhớ thành địa chỉ IP thực của máy chủ lưu trữ.\n2. **Gửi yêu cầu (HTTP/HTTPS Request):** Trình duyệt gửi yêu cầu lấy trang web qua giao thức mã hóa bảo mật **HTTPS** (có chứng chỉ SSL/TLS bảo vệ dữ liệu người dùng không bị nghe lén).\n3. **Xử lý tại máy chủ (Server):** Máy chủ đọc mã nguồn, truy vấn cơ sở dữ liệu (nếu cần) và trả về gói phản hồi (**HTTP Response**) gồm HTML (khung cấu trúc), CSS (giao diện thẩm mỹ), JavaScript (tính tương tác) cùng các tài nguyên ảnh/video.\n4. **Kết xuất hiển thị (Rendering):** Trình duyệt lắp ráp mã nguồn thành giao diện đa phương tiện trực quan trên màn hình người dùng.\n\n### 3. Phân biệt Web Tĩnh (Static Web) và Web Động (Dynamic Web)\n\n| Tiêu chí | Web Tĩnh (Static Website) | Web Động (Dynamic Website) |\n| :--- | :--- | :--- |\n| **Cách tạo nội dung** | Các file HTML/CSS/JS dựng sẵn, nội dung cố định cho mọi người xem | Kết nối cơ sở dữ liệu (MySQL/PostgreSQL), nội dung thay đổi linh hoạt theo từng người dùng |\n| **Tốc độ & Bảo mật** | Rất nhanh, dễ phân phối qua CDN, ít bề mặt tấn công | Phụ thuộc tối ưu máy chủ & truy vấn CSDL; cần bảo mật tài khoản, phiên đăng nhập |\n| **Ứng dụng phù hợp** | Portfolio cá nhân, Landing Page giới thiệu sự kiện, Website giới thiệu doanh nghiệp nhỏ | Sàn TMĐT, LMS có đăng nhập & lưu điểm, cổng tin tức cập nhật liên tục, mạng xã hội |\n\n### 4. Tên miền (Domain) và Lưu trữ Web (Hosting / Cloud)\n\n- **Tên miền (Domain Name):** Địa chỉ định danh thương hiệu trên Internet (gồm tên chính + đuôi mở rộng như `.vn`, `.com.vn`, `.com`, `.edu.vn`). Nên chọn tên ngắn gọn, dễ phát âm, trùng tên thương hiệu và đăng ký bảo vệ cả đuôi `.vn` lẫn `.com`.\n- **Hosting / Cloud Server:** Không gian lưu trữ mã nguồn, hình ảnh và cơ sở dữ liệu hoạt động 24/7. Các cấp độ phổ biến gồm: **Shared Hosting** (chi phí thấp cho web nhỏ), **VPS / Cloud Server** (tài nguyên riêng, linh hoạt mở rộng cho web đông người truy cập) và **Static/Edge Hosting** (Cloudflare Pages, Vercel cho tốc độ cực nhanh).\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Lựa chọn kiến trúc Web phù hợp cho doanh nghiệp khởi nghiệp**\n> Một thương hiệu bánh thủ công mới thành lập chỉ cần giới thiệu thực đơn và nhận đơn đặt hàng qua nút nhắn tin Zalo/Messenger. Thay vì đầu tư hệ thống Web động phức tạp tốn 50 triệu đồng và phải thuê kỹ sư bảo trì, họ chọn xây dựng **Web tĩnh (Landing Page)** triển khai trên nền tảng đám mây với tên miền `.vn` — chi phí dưới 1 triệu đồng/năm, tải trang dưới 1 giây và dễ dàng nâng cấp sang sàn bán hàng động khi quy mô mở rộng.\n\n> [!TIP]\n> **Bắt buộc kích hoạt chứng chỉ bảo mật HTTPS (SSL/TLS)**\n> Trình duyệt hiện đại sẽ hiện cảnh báo đỏ *\"Không an toàn\"* với mọi website chỉ chạy HTTP, khiến khách hàng lập tức thoát trang và làm giảm thứ hạng tìm kiếm trên Google. Hiện nay chứng chỉ SSL hoàn toàn miễn phí qua Let's Encrypt hoặc Cloudflare.\n> Nguồn: [MDN Web Docs — Learn Web Development: How the Web Works](https://developer.mozilla.org/en-US/docs/Learn_web_development).\n\n> [!WARNING]\n> **Quản lý quyền sở hữu tên miền bằng email chính chủ doanh nghiệp**\n> Nhiều doanh nghiệp nhỏ giao toàn bộ việc đăng ký tên miền cho cá nhân hoặc đơn vị thiết kế ngoài đứng tên. Khi xảy ra tranh chấp hoặc quên gia hạn, doanh nghiệp có nguy cơ mất vĩnh viễn địa chỉ thương hiệu và toàn bộ uy tín SEO đã xây dựng nhiều năm.",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i05_art2",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Trải nghiệm Người dùng (UX/UI), Chất lượng Dịch vụ (QoS/CDN) & Tối ưu Website Đa phương tiện",
      "summary": "Nguyên tắc thiết kế UX/UI chuẩn Responsive, truyền tải đa phương tiện mượt mà qua CDN & Adaptive Bitrate Streaming, chỉ số Core Web Vitals và SEO.",
      "contentText": "## 1. UX/UI và Thiết kế Thích ứng (Responsive Web Design)\n\nTrong giao tiếp đa phương tiện qua Website, **UI (User Interface — Giao diện người dùng)** là lớp thẩm mỹ trực quan (màu sắc, phông chữ, nút bấm, hình ảnh), còn **UX (User Experience — Trải nghiệm người dùng)** là cảm nhận tổng thể về sự thuận tiện, mạch lạc và hiệu quả khi người dùng hoàn thành mục tiêu (tìm thông tin, đăng ký học, đặt mua hàng).\n\nMột website đa phương tiện hiện đại bắt buộc tuân thủ **Thiết kế Thích ứng (Responsive Web Design)** — giao diện tự động co giãn bố cục hợp lý trên màn hình máy tính rộng, máy tính bảng và điện thoại di động mà không buộc người dùng phải phóng to hay kéo ngang.\n\n### 2. Chất lượng Dịch vụ (QoS), Mạng phân phối nội dung (CDN) & Truyền phát Video\n\nTheo mục tiêu học phần 079765, sinh viên kinh tế số cần hiểu vai trò của **Chất lượng Dịch vụ truyền tải (QoS — Quality of Service)** đối với trải nghiệm đa phương tiện. Khi hàng nghìn người cùng truy cập website chứa nhiều ảnh độ phân giải cao và video, bốn thông số mạng quyết định trực tiếp việc nội dung có mượt mà hay không:\n- **Băng thông (Bandwidth):** Lượng dữ liệu tối đa đường truyền tải được mỗi giây.\n- **Độ trễ (Latency):** Thời gian chờ từ lúc người dùng nhấp chuột đến khi máy chủ bắt đầu phản hồi.\n- **Biến động độ trễ (Jitter) & Mất gói tin (Packet Loss):** Nguyên nhân gây giật, vỡ hình hoặc ngắt tiếng trong livestream và họp trực tuyến.\n\nĐể đảm bảo QoS ở quy mô lớn, các nền tảng hiện đại áp dụng ba giải pháp cốt lõi:\n1. **Mạng phân phối nội dung (CDN — Content Delivery Network):** Lưu bản sao ảnh, CSS, video trên hàng trăm máy chủ biên (*Edge Servers*) gần người dùng nhất (ví dụ: Cloudflare, CloudFront), rút ngắn quãng đường truyền dữ liệu từ nửa vòng Trái Đất xuống còn vài chục km.\n2. **Truyền phát thích ứng tốc độ bit (Adaptive Bitrate Streaming — HLS/DASH):** Tự động chia video thành các đoạn ngắn 2–6 giây ở nhiều độ phân giải (360p, 720p, 1080p); khi mạng 4G của người xem yếu đi, trình phát tự hạ độ phân giải thay vì đứng hình xoay vòng (*buffering*).\n3. **Tải lười (Lazy Loading):** Chỉ tải hình ảnh và video khi người dùng cuộn màn hình tới gần vị trí đó, giúp khung hình đầu tiên xuất hiện gần như tức thì.\n\n### 3. Ba chỉ số Core Web Vitals & SEO Đa phương tiện\n\nGoogle đánh giá chất lượng trải nghiệm trang web (ảnh hưởng trực tiếp tới thứ hạng SEO) thông qua bộ ba chỉ số **Core Web Vitals**:\n\n| Chỉ số Core Web Vitals | Đo lường điều gì? | Ngưỡng \"Tốt\" (Good) | Cách tối ưu đa phương tiện |\n| :--- | :--- | :---: | :--- |\n| **LCP** (*Largest Contentful Paint*) | Tốc độ hiển thị phần tử chính lớn nhất (ảnh hero, tiêu đề) | ≤ 2,5 giây | Dùng ảnh WebP đúng kích thước, bật CDN, không lazy-load ảnh đầu trang |\n| **INP** (*Interaction to Next Paint*) | Độ nhạy phản hồi khi người dùng nhấp nút hoặc nhập liệu | ≤ 200 ms | Giảm mã JavaScript nặng, tối ưu nhúng widget bên thứ ba |\n| **CLS** (*Cumulative Layout Shift*) | Mức độ xô lệch bố cục đột ngột khi trang đang tải | ≤ 0,1 | Khai báo sẵn chiều rộng/cao (`width/height`) cho mọi khung ảnh, video, banner |\n\nBên cạnh tốc độ, **SEO Đa phương tiện** đòi hỏi: đặt tên file ảnh có nghĩa (ví dụ `bo-nhan-dien-thuong-hieu.webp` thay vì `IMG_9921.jpg`), viết thuộc tính mô tả thay thế (**Alt Text**) vừa hỗ trợ người khiếm thị vừa giúp Google hiểu nội dung ảnh, và nhúng video qua nền tảng chuyên dụng (YouTube/Vimeo/Cloudflare Stream) thay vì tải file MP4 nặng trực tiếp lên hosting thường.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Cải thiện tỷ lệ chuyển đổi nhờ tối ưu Core Web Vitals & CDN**\n> Trang đích bán khóa học của một trung tâm giáo dục tại Hà Nội nhúng 3 file video MP4 gốc trực tiếp vào máy chủ Shared Hosting và không đặt kích thước cố định cho ảnh banner. Kết quả là LCP lên tới 7,2 giây và người dùng thường bấm nhầm nút vì trang bị nhảy bố cục (CLS = 0,42). Sau khi chuyển video sang nhúng YouTube tải theo nhu cầu, đổi ảnh sang WebP khai báo sẵn tỷ lệ khung hình và kích hoạt Cloudflare CDN miễn phí, LCP giảm còn 1,6 giây, CLS về 0,02 và tỷ lệ điền form tư vấn tăng 41%.\n\n> [!TIP]\n> **Kiểm tra sức khỏe Website miễn phí trong 30 giây**\n> Trước khi ra mắt bất kỳ trang web hay Landing Page nào, hãy dán URL vào công cụ miễn phí **Google PageSpeed Insights** hoặc tab **Lighthouse** trên trình duyệt Chrome để nhận báo cáo chi tiết về LCP, CLS, khả năng hiển thị trên di động và các lỗi SEO cơ bản.\n> Nguồn: [web.dev — Learn Images & Core Web Vitals](https://web.dev/learn/images).\n\n> [!WARNING]\n> **Không tải trực tiếp video dung lượng lớn lên Web Hosting thông thường**\n> Lưu file video MP4 nặng hàng trăm MB trực tiếp trên gói hosting website vừa làm cạn kiệt băng thông hàng tháng, vừa không có cơ chế Adaptive Bitrate nên người dùng 4G sẽ bị đứng hình liên tục. Luôn lưu trữ video trên hạ tầng streaming chuyên dụng (YouTube, Vimeo, Cloudflare Stream) rồi nhúng vào trang web.",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i05_vid1",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m05",
      "itemType": "VIDEO",
      "title": "Video 5.1: The Internet (Crash Course Computer Science #29)",
      "summary": "Hiểu bản chất gói tin (Packets), địa chỉ IP, DNS, TCP/UDP và nền tảng truyền tải dữ liệu đa phương tiện qua mạng Internet.",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=AEaKrq3SpW8",
      "config": {},
      "estimatedMinutes": 12,
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i05_vid2",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m05",
      "itemType": "VIDEO",
      "title": "Video 5.2: The World Wide Web (Crash Course Computer Science #30)",
      "summary": "Khám phá kiến trúc World Wide Web, siêu liên kết (Hyperlinks), giao thức HTTP, HTML và cách trình duyệt kết xuất trang web.",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=guvsH5OFizE",
      "config": {},
      "estimatedMinutes": 12,
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i05_fc",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Website, UX/UI & QoS/CDN (6 thẻ)",
      "summary": "Ôn tập DNS, Web tĩnh/động, CDN, Adaptive Bitrate Streaming, Core Web Vitals (LCP/CLS) và Alt Text.",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {
        "flashcards": [
          {
            "id": "mmd_fc5_1",
            "front": "Hệ thống DNS (Domain Name System)",
            "back": "Hệ thống phân giải tên miền dễ nhớ (vneconomics.vn) thành địa chỉ IP của máy chủ lưu trữ website."
          },
          {
            "id": "mmd_fc5_2",
            "front": "CDN (Content Delivery Network)",
            "back": "Mạng lưới máy chủ biên đặt gần người dùng giúp phân phối ảnh, CSS, video cực nhanh và giảm tải cho máy chủ gốc."
          },
          {
            "id": "mmd_fc5_3",
            "front": "Adaptive Bitrate Streaming (HLS/DASH)",
            "back": "Kỹ thuật tự động điều chỉnh độ phân giải video theo tốc độ mạng thực tế của người xem để tránh giật, đứng hình."
          },
          {
            "id": "mmd_fc5_4",
            "front": "LCP (Largest Contentful Paint)",
            "back": "Chỉ số Core Web Vitals đo thời gian hiển thị phần tử chính lớn nhất trên màn hình đầu tiên; ngưỡng tốt là từ 2,5 giây trở xuống."
          },
          {
            "id": "mmd_fc5_5",
            "front": "CLS (Cumulative Layout Shift)",
            "back": "Chỉ số đo mức độ xô lệch bố cục bất ngờ khi tải trang; khắc phục bằng cách khai báo sẵn kích thước khung ảnh/video."
          },
          {
            "id": "mmd_fc5_6",
            "front": "Alt Text (Văn bản thay thế ảnh)",
            "back": "Mô tả ngắn gắn vào thẻ hình ảnh giúp công cụ tìm kiếm (SEO) hiểu nội dung ảnh và hỗ trợ trình đọc màn hình cho người khiếm thị."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i05_assign",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Giữa kỳ (20%): Thuyết trình Nhóm — Bộ Nhận diện & Sản phẩm Đa phương tiện (RUB018b)",
      "summary": "Thuyết trình nhóm (10–12 phút) giới thiệu Brand Kit số, sản phẩm mẫu (Infographic/Video ngắn/Podcast) và bản phác thảo Landing Page cho 1 thương hiệu Việt Nam (CLO2, CLO3, CLO4).",
      "contentText": "### Yêu cầu Bài tập Thuyết trình Nhóm Giữa kỳ (Trọng số 20% • RUB018b)\n\n**Chuẩn đầu ra đánh giá:** CLO2, CLO3, CLO4.  \n**Mức dùng AI: AI-1** — Nhóm được phép dùng AI tạo sinh để gợi ý ý tưởng kịch bản, kiểm tra lỗi chính tả hoặc tạo phác thảo bố cục ban đầu; mọi sản phẩm trình bày, số liệu minh họa, bảng mã màu, kịch bản và phần vấn đáp phải do chính các thành viên trong nhóm biên tập, thiết kế và chịu trách nhiệm bản quyền.\n\n#### Nội dung bắt buộc trong gói nộp bài (Slide PDF/Link Canva + Link sản phẩm mẫu)\n1. **Chân dung thương hiệu & Bài toán truyền thông:** Giới thiệu ngắn gọn 1 doanh nghiệp SME hoặc thương hiệu khởi nghiệp tại Việt Nam, nhóm công chúng mục tiêu và mục tiêu truyền thông.\n2. **Mini Brand Guidelines (1–2 trang):** Logo (bản gốc & âm bản), bảng màu HEX/CMYK theo tỷ lệ 60–30–10, cặp phông chữ chuẩn và mẫu ứng dụng trên ấn phẩm số.\n3. **Sản phẩm đa phương tiện thực tế (chọn ít nhất 2):** (a) 01 Infographic dữ liệu chuẩn bố cục, (b) 01 Video ngắn 30–60 giây tỷ lệ 9:16 có phụ đề & cân bằng âm thanh, hoặc (c) 01 tập Podcast ngắn 2–3 phút chuẩn âm thanh.\n4. **Phác thảo cấu trúc Landing Page (Wireframe):** Bố cục chuẩn Responsive, phân cấp thông điệp rõ CTA và đề xuất tối ưu tốc độ tải trang (WebP, CDN, nhúng video).\n5. **Phân công đóng góp thành viên:** Bảng ghi rõ vai trò từng thành viên trong nhóm.\n\n#### Thang điểm đánh giá theo Rubric RUB018b (Tổng 100%)\n- **Hình thức trình bày thuyết trình (15%):** Font chữ, màu sắc sáng rõ; kết cấu logic; kết hợp hài hòa chữ, hình ảnh minh họa và bảng biểu.\n- **Nội dung trình bày (35%):** Thông tin, số liệu minh họa cập nhật; có nhận định riêng của nhóm; đề xuất kế hoạch truyền thông khả thi.\n- **Hỗ trợ kỹ thuật (15%):** Phối hợp ấn tượng các phương tiện trình chiếu (Slide, video demo, âm thanh, hình ảnh sản phẩm mẫu).\n- **Kỹ năng thuyết trình (25%):** Trình bày thuyết phục, rõ ràng, đúng trọng tâm; có tương tác với lớp; lắng nghe, trả lời câu hỏi thấu đáo và phối hợp nhóm ăn ý.\n- **Thời gian (10%):** Đảm bảo đúng khung giờ quy định (10–12 phút), không kéo dài quá giờ.",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Hình thức trình bày thuyết trình (Font, màu sắc, bố cục logic, bảng biểu/hình ảnh)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Hình thức trình bày thuyết trình (Font, màu sắc, bố cục logic, bảng biểu/hình ảnh)"
          },
          {
            "criterion": "Nội dung trình bày (Số liệu cập nhật, nhận định riêng, đề xuất kế hoạch khả thi)",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Nội dung trình bày (Số liệu cập nhật, nhận định riêng, đề xuất kế hoạch khả thi)"
          },
          {
            "criterion": "Hỗ trợ kỹ thuật (Phối hợp mượt mà Slide, video, âm thanh, ấn phẩm mẫu)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Hỗ trợ kỹ thuật (Phối hợp mượt mà Slide, video, âm thanh, ấn phẩm mẫu)"
          },
          {
            "criterion": "Kỹ năng thuyết trình (Thuyết phục, tương tác lớp, phản biện & phối hợp nhóm)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Kỹ năng thuyết trình (Thuyết phục, tương tác lớp, phản biện & phối hợp nhóm)"
          },
          {
            "criterion": "Quản lý thời gian (Trình bày đúng khung 10–12 phút quy định)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Quản lý thời gian (Trình bày đúng khung 10–12 phút quy định)"
          }
        ]
      },
      "estimatedMinutes": 60,
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i05_quiz",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 5: Website, UX/UI & Tối ưu Truyền tải (6 câu • 10 phút)",
      "summary": "Kiểm tra kiến thức Web tĩnh/động, DNS/HTTPS, CDN, Adaptive Bitrate và Core Web Vitals (CLO1, CLO2, CLO3).",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "mmd_q05_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5",
            "content": "Vai trò của hệ thống DNS (Domain Name System) trong cơ chế hoạt động của Website là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chuyển đổi tên miền dễ nhớ thành địa chỉ IP của máy chủ lưu trữ website"
              },
              {
                "id": "b",
                "text": "Nén kích thước hình ảnh PNG sang WebP tự động"
              },
              {
                "id": "c",
                "text": "Thiết kế màu sắc và phông chữ cho giao diện người dùng"
              },
              {
                "id": "d",
                "text": "Tạo mật khẩu đăng nhập cho tài khoản mạng xã hội"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "DNS đóng vai trò danh bạ định tuyến của Internet, giúp trình duyệt tìm đúng địa chỉ IP máy chủ tương ứng với tên miền người dùng nhập vào."
          },
          {
            "id": "mmd_q05_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5",
            "content": "Trong bộ ba chỉ số Core Web Vitals của Google, chỉ số LCP (Largest Contentful Paint) đo lường điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Thời gian hiển thị phần tử nội dung chính lớn nhất trên màn hình đầu tiên"
              },
              {
                "id": "b",
                "text": "Tổng số trang con có trong bản đồ website"
              },
              {
                "id": "c",
                "text": "Số lượng người dùng bình luận dưới bài viết"
              },
              {
                "id": "d",
                "text": "Chi phí gia hạn tên miền hàng năm của doanh nghiệp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "LCP phản ánh tốc độ tải nội dung trọng tâm mà người dùng nhìn thấy đầu tiên; ngưỡng tốt cần đạt từ 2,5 giây trở xuống."
          },
          {
            "id": "mmd_q05_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5",
            "content": "Mạng phân phối nội dung (CDN) cải thiện Chất lượng Dịch vụ (QoS) cho website đa phương tiện bằng cơ chế nào?",
            "options": [
              {
                "id": "a",
                "text": "Lưu bản sao tài nguyên tĩnh (ảnh, CSS, video) tại các máy chủ biên gần người dùng nhất để giảm độ trễ và giảm tải cho máy chủ gốc"
              },
              {
                "id": "b",
                "text": "Tự động xóa bớt hình ảnh trên website khi có nhiều người truy cập cùng lúc"
              },
              {
                "id": "c",
                "text": "Chặn toàn bộ người dùng sử dụng mạng di động 4G truy cập vào website"
              },
              {
                "id": "d",
                "text": "Thay thế hoàn toàn nhu cầu đăng ký tên miền doanh nghiệp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phân phối nội dung từ máy chủ biên gần vị trí địa lý của người dùng giúp rút ngắn thời gian truyền gói tin (Latency) và giữ tốc độ ổn định khi lưu lượng tăng đột biến."
          },
          {
            "id": "mmd_q05_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5",
            "content": "Kỹ thuật Adaptive Bitrate Streaming (HLS/DASH) giải quyết vấn đề gì khi phát video trên Internet?",
            "options": [
              {
                "id": "a",
                "text": "Tự động thay đổi độ phân giải video linh hoạt theo băng thông thực tế của người xem để hạn chế đứng hình"
              },
              {
                "id": "b",
                "text": "Khóa cố định mọi video ở độ phân giải 4K bất kể tốc độ mạng"
              },
              {
                "id": "c",
                "text": "Chuyển đổi video thành văn bản thuần túy để tiết kiệm dung lượng"
              },
              {
                "id": "d",
                "text": "Bắt buộc người dùng tải toàn bộ file video về máy rồi mới được xem"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Adaptive Bitrate Streaming chia video thành từng đoạn nhỏ nhiều mức chất lượng, tự động hạ hoặc nâng độ nét êm ái theo chất lượng đường truyền."
          },
          {
            "id": "mmd_q05_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5",
            "content": "Người dùng truy cập trang bán hàng bằng điện thoại thường xuyên bấm nhầm nút vì khi ảnh quảng cáo tải xong, toàn bộ nội dung bên dưới bị đẩy tụt xuống. Đây là lỗi chỉ số nào và cách khắc phục chuẩn là gì?",
            "options": [
              {
                "id": "a",
                "text": "Lỗi xô lệch bố cục (CLS cao); khắc phục bằng cách khai báo sẵn kích thước hoặc tỷ lệ khung hình (width/height) cho mọi vùng chứa ảnh và banner"
              },
              {
                "id": "b",
                "text": "Lỗi mất chứng chỉ SSL; khắc phục bằng cách đổi tên miền sang đuôi khác"
              },
              {
                "id": "c",
                "text": "Lỗi thiếu nhạc nền tự động phát; khắc phục bằng cách thêm file MP3 vào đầu trang"
              },
              {
                "id": "d",
                "text": "Lỗi không có Web động; khắc phục bằng cách cài thêm cơ sở dữ liệu lớn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khai báo sẵn không gian dành trước cho ảnh và banner giúp trình duyệt giữ nguyên vị trí các nút bấm trong khi tài nguyên đang tải, đưa CLS về gần 0."
          },
          {
            "id": "mmd_q05_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5",
            "content": "Một doanh nghiệp muốn đăng video giới thiệu nhà máy dài 5 phút (nặng 450 MB) lên trang chủ Website đang chạy trên gói Shared Hosting phổ thông. Phương án triển khai nào tối ưu nhất?",
            "options": [
              {
                "id": "a",
                "text": "Tải video lên nền tảng streaming chuyên dụng (như YouTube hoặc Cloudflare Stream) rồi nhúng trình phát nhẹ kèm ảnh bìa tải theo nhu cầu vào trang chủ"
              },
              {
                "id": "b",
                "text": "Tải thẳng file MP4 450 MB vào thư mục hosting và bật chế độ tự động phát ngay khi mở trang"
              },
              {
                "id": "c",
                "text": "Chia file 450 MB thành 10 file ZIP yêu cầu khách hàng tự tải về giải nén"
              },
              {
                "id": "d",
                "text": "Gỡ bỏ hoàn toàn video và chỉ dán đường link tải file từ ổ đĩa cá nhân"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nhúng từ hạ tầng streaming chuyên dụng vừa tránh sập hosting do hết băng thông, vừa tự động hưởng lợi từ CDN và Adaptive Bitrate."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i06_art1",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Hệ sinh thái Kinh doanh qua Mạng xã hội tại Việt Nam (Facebook, Google/YouTube, Zalo & TikTok)",
      "summary": "Đặc trưng thuật toán, định dạng nội dung chủ lực và chiến lược phối hợp 4 nền tảng trọng tâm tại thị trường Việt Nam.",
      "contentText": "## 1. Bức tranh mạng xã hội trong kinh tế số Việt Nam\n\nVới hơn 72 triệu người dùng mạng xã hội đang hoạt động (chiếm hơn 73% dân số), mạng xã hội tại Việt Nam không còn chỉ là kênh giải trí mà đã trở thành **hạ tầng giao tiếp, tìm kiếm thông tin và giao dịch thương mại** trọng yếu. Tuy nhiên, mỗi nền tảng sở hữu một cơ chế phân phối thuật toán và tâm thế người dùng riêng biệt — thành công phụ thuộc vào việc đặt **đúng định dạng đa phương tiện** lên **đúng nền tảng**.\n\n### 2. Bốn nền tảng trọng tâm và Vai trò chiến lược\n\n1. **Hệ sinh thái Facebook / Meta (Facebook, Instagram, Messenger):**\n   - *Vai trò:* Xây dựng cộng đồng (Fanpage & Group), nuôi dưỡng tương tác đa thế hệ, hội thoại chốt đơn trực tiếp qua Messenger và triển khai quảng cáo chuyển đổi nhắm chọn sâu.\n   - *Định dạng hiệu quả:* Album ảnh kể chuyện, bài viết ngắn kèm Infographic dễ chia sẻ, Reels ngắn và Livestream bán hàng kết hợp tin nhắn tự động.\n2. **Hệ sinh thái Google (Google Search, YouTube, Google Business Profile):**\n   - *Vai trò:* Đón bắt **nhu cầu chủ động** (*Intent-based*) — khi khách hàng đã có vấn đề và chủ động gõ từ khóa tìm giải pháp, đánh giá sản phẩm hoặc tìm địa chỉ cửa hàng gần nhất trên Google Maps.\n   - *Định dạng hiệu quả:* Video đánh giá chuyên sâu và hướng dẫn sử dụng dài trên YouTube (đồng thời tối ưu YouTube SEO qua tiêu đề, mô tả, chương video và Thumbnail nổi bật), bài viết chuẩn SEO trên Website và hồ sơ Google Business Profile cập nhật hình ảnh thực tế.\n3. **Hệ sinh thái Zalo (Zalo Official Account — Zalo OA, Zalo Mini App & ZNS):**\n   - *Vai trò:* Kênh **chăm sóc khách hàng và giữ chân (Retention/CRM)** mạnh nhất tại Việt Nam nhờ tỷ lệ mở tin nhắn cao vượt trội so với Email truyền thống.\n   - *Định dạng hiệu quả:* Tin nhắn thông báo giao dịch/bảo hành (ZNS), bài viết Broadcast kèm nút hành động, Mini App tích điểm thành viên và đặt lịch hẹn ngay trong Zalo không cần tải ứng dụng riêng.\n4. **Hệ sinh thái Video ngắn (TikTok & TikTok Shop):**\n   - *Vai trò:* Khám phá thương hiệu theo **đồ thị sở thích** (*Interest Graph*) — ngay cả tài khoản mới lập vẫn có cơ hội tiếp cận hàng trăm nghìn người nếu nội dung đủ hấp dẫn, tạo cầu nối trực tiếp từ giải trí sang mua hàng (*Shoppertainment*).\n   - *Định dạng hiệu quả:* Video dọc `9:16` nhịp nhanh 20–45 giây, nội dung hậu trường chân thực, hợp tác KOC/Affiliate và phiên livestream tương tác liên tục.\n\n| Nền tảng | Động lực chính của người dùng | Vai trò mạnh nhất trong phễu | Định dạng đa phương tiện chủ lực |\n| :--- | :--- | :--- | :--- |\n| **Facebook / Meta** | Kết nối bạn bè, cộng đồng, theo dõi tin tức | Nhận biết, Cộng đồng & Hội thoại chốt đơn | Reels, Album ảnh, Infographic, Livestream |\n| **Google / YouTube** | Chủ động tìm kiếm giải pháp, học hỏi, so sánh | Cân nhắc sâu (Think) & Chuyển đổi nhu cầu cao | Video dài, YouTube Shorts, Website SEO, Maps |\n| **Zalo OA / Mini App** | Liên lạc công việc, gia đình, giao dịch tin cậy | Chăm sóc khách hàng & Mua lại (Care/CRM) | ZNS, Broadcast trực quan, Zalo Mini App |\n| **TikTok** | Giải trí nhanh, khám phá xu hướng mới | Bùng nổ nhận biết (See) & Shoppertainment | Video dọc 9:16, KOC Review, Livestream giỏ hàng |\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Phối hợp chuỗi 4 nền tảng cho chuỗi phòng khám nha khoa**\n> Một hệ thống nha khoa tại TP.HCM dùng **TikTok** đăng video 30 giây bác sĩ giải đáp các câu hỏi thường gặp về niềng răng để thu hút bạn trẻ; dẫn người quan tâm sang **YouTube** và **Google Search** xem video giải thích quy trình chuẩn y khoa kèm bảng giá minh bạch; dùng **Facebook Messenger** tư vấn đặt lịch khám nhanh; sau khi khách đến khám, hệ thống tự động gửi lịch tái khám và video hướng dẫn vệ sinh răng miệng qua **Zalo OA**. Tỷ lệ khách quay lại đúng lịch tăng từ 58% lên 86%.\n\n> [!TIP]\n> **Nguyên tắc Tái sử dụng Nội dung (Content Repurposing Pyramid)**\n> Thay vì tốn sức nghĩ 30 ý tưởng rời rạc mỗi tuần, hãy sản xuất **1 nội dung trụ cột (Pillar Content)** chất lượng cao (ví dụ: 1 video YouTube dài 10 phút hoặc 1 buổi hội thảo trực tuyến), sau đó bóc tách thành 5 video ngắn cho TikTok/Reels, 2 Infographic cho Facebook, 1 bài viết chuẩn SEO trên Website và 1 bản tin tóm tắt gửi qua Zalo OA.\n> Nguồn: [HubSpot Academy — Social Media & Content Marketing Strategy](https://academy.hubspot.com/).\n\n> [!WARNING]\n> **Không vi phạm chính sách nền tảng và chạy theo \"tương tác ảo\"**\n> Mua lượt thích, bình luận ảo hoặc sử dụng tiêu đề giật gân sai sự thật (*Clickbait*) sẽ làm nhiễu tệp dữ liệu phân phối của thuật toán (AI nền tảng học sai chân dung khách hàng), dẫn đến giảm tương tác tự nhiên nghiêm trọng và có nguy cơ bị khóa tài khoản quảng cáo vĩnh viễn.",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i06_art2",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Lập Kế hoạch Nội dung Đa kênh, Đo lường KPI Kinh doanh & Đạo đức – Bản quyền Số",
      "summary": "Xây dựng Content Calendar theo trụ cột nội dung, phân biệt chỉ số phù phiếm và KPI kinh doanh (CTR, CR, CPA, ROAS), quản trị khủng hoảng và bản quyền Creative Commons.",
      "contentText": "## 1. Xây dựng Lịch Nội dung Đa kênh (Content Calendar) và Tỷ lệ Nội dung\n\nMột chiến dịch truyền thông đa phương tiện bài bản luôn vận hành theo **Lịch biên tập nội dung (Content Calendar)** chuẩn hóa ít nhất trước 2–4 tuần, gồm 6 cột cốt lõi: *Ngày giờ đăng — Kênh phân phối — Trụ cột nội dung (Content Pillar) — Định dạng (Video/Infographic/Album) — Thông điệp & CTA — Người phụ trách & Trạng thái duyệt*.\n\nĐể tránh biến kênh truyền thông thành \"tờ rơi bán hàng khô khan\", các nhà chiến lược thường áp dụng **quy tắc nội dung 40–30–20–10** (hoặc 80/20):\n- **40% Giáo dục & Giá trị (Educational):** Mẹo hữu ích, hướng dẫn sử dụng, phân tích kiến thức ngành giúp khách hàng giải quyết vấn đề thật.\n- **30% Truyền cảm hứng & Giải trí (Entertaining/Emotional):** Câu chuyện khách hàng, hậu trường đội ngũ, xu hướng tích cực gắn với giá trị thương hiệu.\n- **20% Chuyển đổi & Bán hàng (Promotional):** Giới thiệu tính năng sản phẩm, ưu đãi minh bạch, lời kêu gọi đặt hàng rõ ràng.\n- **10% Tương tác cộng đồng (Interactive/UGC):** Khảo sát ý kiến, hỏi đáp trực tiếp, vinh danh đóng góp của khách hàng.\n\n### 2. Đo lường Hiệu quả: Tránh \"Chỉ số phù phiếm\" (Vanity Metrics)\n\nMột lỗi phổ biến của người mới làm truyền thông là chỉ nhìn vào số lượt xem (*Views*) hay lượt thích (*Likes*) — gọi là **chỉ số phù phiếm** (*Vanity Metrics*) vì chúng trông đẹp mắt trên báo cáo nhưng không chứng minh được hiệu quả kinh doanh. Nhà quản trị kinh tế số gắn chặt truyền thông với **bộ KPI hành động và tài chính**:\n\n- **CTR (Click-Through Rate):** Tỷ lệ người nhấp vào liên kết trên tổng số lượt hiển thị — phản ánh sức hấp dẫn của tiêu đề, Thumbnail và nội dung mở đầu.\n- **Average Watch Time / Retention Rate:** Thời lượng xem trung bình — đo lường chất lượng giữ chân của video.\n- **Conversion Rate (CR — Tỷ lệ chuyển đổi):** Tỷ lệ người hoàn thành mục tiêu (đăng ký form, tải ứng dụng, mua hàng) trên tổng lượt truy cập.\n- **CPA / CAC (Cost Per Acquisition):** Chi phí truyền thông phải bỏ ra để có được 1 đơn hàng hoặc 1 khách hàng mới.\n- **ROAS (Return on Ad Spend):** Doanh thu tạo ra trên mỗi đồng chi phí quảng cáo (`ROAS = Doanh thu từ quảng cáo / Chi phí quảng cáo`).\n\n### 3. Bản quyền Nội dung Số (Copyright, Creative Commons) & Đạo đức Truyền thông\n\nTrong môi trường số nơi mọi bức ảnh, bản nhạc và đoạn video đều có thể tải về chỉ bằng một cú nhấp chuột, **tôn trọng bản quyền và đạo đức nghề nghiệp (CLO5)** là yêu cầu bắt buộc:\n\n- **Hệ thống giấy phép Creative Commons (CC):** Hiểu rõ các ký hiệu giấy phép mở phổ biến: `CC-BY` (được dùng tự do, bắt buộc ghi tên tác giả), `CC-BY-SA` (chia sẻ tương tự), `CC-BY-NC` (chỉ dùng phi thương mại — không dùng cho quảng cáo bán hàng), `CC0` (phạm vi công cộng, dùng tự do không cần ghi nguồn).\n- **Bản quyền âm nhạc & hình ảnh thương mại:** Sử dụng kho nhạc bản quyền hợp pháp (YouTube Audio Library, Epidemic Sound, Artlist) hoặc kho ảnh mở xác thực (Unsplash, Pexels) thay vì cắt ghép nhạc thương mại tùy tiện khiến video bị tắt tiếng hoặc khiếu nại bản quyền (*Copyright Strike*).\n- **Minh bạch tài trợ & Ứng xử khủng hoảng truyền thông:** Gắn nhãn rõ ràng nội dung quảng cáo/tài trợ (Disclosure), không phát tán tin giả hay bôi nhọ đối thủ. Khi xảy ra sự cố truyền thông, xử lý theo nguyên tắc **3C**: *Clear* (minh bạch sự thật), *Compassionate* (thể hiện thiện chí lắng nghe khách hàng) và *Corrective* (công bố hành động khắc phục cụ thể, tuyệt đối không xóa bình luận góp ý xây dựng hay đôi co cảm tính).\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Đọc vị KPI để cứu một chiến dịch quảng cáo lỗ**\n> Một cửa hàng phụ kiện công nghệ chạy hai video quảng cáo cho cùng một mẫu tai nghe với ngân sách 5 triệu đồng mỗi video. Video A đạt 200.000 lượt xem và 4.000 lượt thích nhưng chỉ bán được 5 đơn (`CPA = 1.000.000đ`, lỗ nặng). Video B chỉ đạt 45.000 lượt xem nhưng tỷ lệ xem hết 15 giây cao, nhắm đúng nỗi đau \"chống ồn khi học nhóm\" và bán được 40 đơn (`CPA = 125.000đ`, `ROAS = 4,8x`). Nhờ theo dõi KPI chuyển đổi và gắn mã đo lường UTM thay vì nhìn lượt thích, đội ngũ lập tức tắt Video A và nhân bản cấu trúc kịch bản của Video B.\n\n> [!TIP]\n> **Gắn tham số UTM cho mọi đường dẫn trong chiến dịch đa kênh**\n> Trước khi chia sẻ đường link Website lên Facebook, TikTok, YouTube hay Zalo OA, hãy gắn mã chuẩn hóa `utm_source`, `utm_medium`, `utm_campaign` để Google Analytics 4 (GA4) phân tách chính xác kênh nào và bài đăng nào thực sự mang lại doanh thu cao nhất.\n> Nguồn: [HubSpot Academy — Measuring Social Media ROI](https://academy.hubspot.com/).\n\n> [!WARNING]\n> **Cẩn trọng với giấy phép \"Phi thương mại\" (CC-BY-NC) và ảnh tạo bởi AI**\n> Tài nguyên mang nhãn `NC` (*Non-Commercial*) chỉ được dùng cho học tập, nghiên cứu phi lợi nhuận — **không được** đưa vào ấn phẩm quảng cáo hay sản phẩm bán hàng của doanh nghiệp. Ngoài ra, luôn kiểm tra kỹ điều khoản sử dụng thương mại và tránh tạo hình ảnh mô phỏng khuôn mặt người thật hoặc nhãn hiệu đã đăng ký khi sử dụng công cụ AI tạo sinh.",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i06_vid1",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m06",
      "itemType": "VIDEO",
      "title": "Video 6.1: How to Create a Content Marketing Strategy (HubSpot Marketing)",
      "summary": "Hướng dẫn từng bước xây dựng chiến lược nội dung đa kênh gắn với hành trình khách hàng, lịch biên tập và đo lường mục tiêu kinh doanh.",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=DSOfPEyeMNg",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i06_vid2",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m06",
      "itemType": "VIDEO",
      "title": "Video 6.2: 5 Social Media Trends Actually Working in 2026 (HubSpot Report)",
      "summary": "Cập nhật 5 xu hướng truyền thông mạng xã hội hiệu quả thực tế dựa trên báo cáo dữ liệu toàn cầu của HubSpot.",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=RUUAqKg1Fy8",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i06_fc",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Mạng xã hội, KPI & Bản quyền Số (6 thẻ)",
      "summary": "Ôn tập Content Repurposing, Vanity Metrics, ROAS, UTM Tracking, giấy phép Creative Commons và nguyên tắc 3C.",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {
        "flashcards": [
          {
            "id": "mmd_fc6_1",
            "front": "Content Repurposing (Tái sử dụng nội dung)",
            "back": "Chuyển hóa 1 nội dung trụ cột chất lượng cao (như video YouTube dài) thành nhiều định dạng bản địa cho TikTok, Reels, Infographic và Zalo OA."
          },
          {
            "id": "mmd_fc6_2",
            "front": "Chỉ số phù phiếm (Vanity Metrics)",
            "back": "Các con số nhìn đẹp mắt (Views, Likes) nhưng không trực tiếp phản ánh tỷ lệ chuyển đổi, doanh thu hay hiệu quả tài chính."
          },
          {
            "id": "mmd_fc6_3",
            "front": "ROAS (Return on Ad Spend)",
            "back": "Chỉ số đo lường doanh thu thu về trên mỗi đồng chi phí quảng cáo bỏ ra (ROAS = Doanh thu quảng cáo / Chi phí quảng cáo)."
          },
          {
            "id": "mmd_fc6_4",
            "front": "Tham số UTM (UTM Parameters)",
            "back": "Đoạn mã gắn sau URL (utm_source, utm_medium, utm_campaign) giúp Google Analytics đo chính xác kênh và bài đăng nào mang lại chuyển đổi."
          },
          {
            "id": "mmd_fc6_5",
            "front": "Giấy phép Creative Commons (CC-BY vs. CC-BY-NC)",
            "back": "CC-BY cho phép sử dụng rộng rãi (kể cả thương mại) miễn ghi nguồn tác giả; CC-BY-NC cấm sử dụng cho mục đích thương mại."
          },
          {
            "id": "mmd_fc6_6",
            "front": "Nguyên tắc 3C trong xử lý khủng hoảng truyền thông",
            "back": "Clear (Minh bạch sự thật), Compassionate (Thiện chí lắng nghe) và Corrective (Hành động khắc phục cụ thể, không đôi co hay xóa bình luận góp ý)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i06_assign",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m06",
      "itemType": "ASSIGNMENT",
      "title": "Tiểu luận Nhóm Cuối kỳ (50%): Kế hoạch Truyền thông Đa phương tiện Tích hợp (RUB019b)",
      "summary": "Báo cáo tiểu luận nhóm (2.500–3.500 từ + phụ lục sản phẩm) thiết kế chiến dịch truyền thông đa phương tiện tích hợp cho 1 doanh nghiệp thực tế tại Việt Nam (CLO1–CLO5).",
      "contentText": "### Yêu cầu Tiểu luận Nhóm Cuối kỳ (Trọng số 50% • RUB019b)\n\n**Chuẩn đầu ra đánh giá:** CLO1, CLO2, CLO3, CLO4, CLO5.  \n**Mức dùng AI: AI-1** — Nhóm được phép dùng AI tạo sinh ở mức hỗ trợ tra cứu khung lý thuyết, phác thảo ý tưởng lịch nội dung và kiểm tra lỗi chính tả/định dạng; toàn bộ phân tích doanh nghiệp, số liệu cập nhật, sản phẩm đa phương tiện, bảng KPI và cam kết bản quyền phải do nhóm trực tiếp biên soạn, trích dẫn nguồn minh bạch theo chuẩn APA 7 và đính kèm bảng phân công tỷ lệ đóng góp thành viên.\n\n#### Cấu trúc báo cáo Tiểu luận chuẩn (2.500–3.500 từ)\n1. **Chương 1 — Tổng quan Doanh nghiệp & Phân tích Hiện trạng Truyền thông:** Hồ sơ doanh nghiệp mục tiêu, phân tích SWOT các kênh hiện có theo mô hình PESO và xác định các điểm \"nhiễu\" truyền thông cần khắc phục.\n2. **Chương 2 — Hệ thống Nhận diện Thương hiệu Số & Thông điệp Chủ đạo (Big Idea):** Trình bày bộ Brand Kit chuẩn hóa (Logo, hệ màu HEX/CMYK, Typography), thông điệp chủ đạo theo phễu AIDA/STDC và tối thiểu 02 sản phẩm đa phương tiện hoàn chỉnh (Infographic + Video ngắn/Podcast).\n3. **Chương 3 — Kiến trúc Website / Landing Page & Tối ưu Truyền tải (UX/UI & QoS):** Thiết kế sơ đồ trang đích chuyển đổi, giải pháp tối ưu ảnh/video (WebP, CDN, nhúng streaming) và kiểm tra tiêu chuẩn Core Web Vitals.\n4. **Chương 4 — Kế hoạch Triển khai Đa kênh Mạng xã hội & Đo lường KPI:** Lịch nội dung chi tiết 4 tuần trên tối thiểu 3 nền tảng (Facebook, Google/YouTube, Zalo OA hoặc TikTok), dự trù ngân sách, hệ thống KPI (CTR, CR, CPA, ROAS), kịch bản quản trị khủng hoảng 3C và cam kết bản quyền số (Creative Commons / nguồn hợp pháp).\n5. **Kết luận & Kiến nghị:** Đánh giá tính khả thi, rủi ro triển khai và bài học ứng dụng cho doanh nghiệp SME Việt Nam.\n\n#### Thang điểm đánh giá theo Rubric RUB019b (Tổng 100%)\n- **Cấu trúc hợp lý (10%):** Bố cục cân đối, phân chương mục rõ ràng, mạch lạc giữa các phần.\n- **Nội dung đầy đủ (40%):** Có thông tin, số liệu minh họa cập nhật; có nhận định riêng của nhóm; đề xuất kế hoạch triển khai chi tiết và sát thực tế.\n- **Lập luận (20%):** Phân tích chặt chẽ, logic, gắn kết nhuần nhuyễn lý thuyết đa phương tiện với bài toán kinh doanh.\n- **Kết luận (20%):** Tổng hợp sắc nét, đề xuất phù hợp và khả thi với nguồn lực doanh nghiệp.\n- **Hình thức trình bày chuẩn mực (10%):** Format nhất quán, trình bày bảng biểu/hình ảnh rõ nét, trích dẫn đầy đủ, không lỗi chính tả.",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Cấu trúc hợp lý (Bố cục cân đối, logic giữa các chương mục)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Cấu trúc hợp lý (Bố cục cân đối, logic giữa các chương mục)"
          },
          {
            "criterion": "Nội dung đầy đủ (Số liệu cập nhật, nhận định riêng, kế hoạch hành động chi tiết)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Nội dung đầy đủ (Số liệu cập nhật, nhận định riêng, kế hoạch hành động chi tiết)"
          },
          {
            "criterion": "Lập luận (Chặt chẽ, logic, gắn kết lý thuyết truyền thông với mục tiêu kinh doanh)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Lập luận (Chặt chẽ, logic, gắn kết lý thuyết truyền thông với mục tiêu kinh doanh)"
          },
          {
            "criterion": "Kết luận (Tổng hợp trọng tâm, đề xuất phù hợp và khả thi)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Kết luận (Tổng hợp trọng tâm, đề xuất phù hợp và khả thi)"
          },
          {
            "criterion": "Hình thức trình bày chuẩn mực (Format nhất quán, không lỗi chính tả, trích dẫn chuẩn)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Hình thức trình bày chuẩn mực (Format nhất quán, không lỗi chính tả, trích dẫn chuẩn)"
          }
        ]
      },
      "estimatedMinutes": 90,
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i06_quiz",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 6: Mạng xã hội, KPI & Bản quyền Số (6 câu • 10 phút)",
      "summary": "Kiểm tra chiến lược đa nền tảng (Facebook, Google/YouTube, Zalo OA, TikTok), đo lường KPI và bản quyền Creative Commons (CLO2, CLO3, CLO5).",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "mmd_q06_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6",
            "content": "Trong hệ sinh thái số tại Việt Nam, nền tảng nào đón bắt trực tiếp nhu cầu tìm kiếm chủ động (Intent-based) của khách hàng mạnh nhất?",
            "options": [
              {
                "id": "a",
                "text": "Google Search và YouTube"
              },
              {
                "id": "b",
                "text": "Tờ rơi phát ngẫu nhiên ngoài ngã tư"
              },
              {
                "id": "c",
                "text": "Nhóm trò chuyện riêng tư không công khai"
              },
              {
                "id": "d",
                "text": "Bảng tin giấy dán trong thang máy"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Người dùng tìm kiếm trên Google và YouTube thường đã có vấn đề cụ thể và chủ động đi tìm giải pháp hoặc đánh giá sản phẩm."
          },
          {
            "id": "mmd_q06_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6",
            "content": "Chiến lược chuyển hóa 1 video YouTube dài 10 phút thành 5 video ngắn TikTok, 2 Infographic Facebook và 1 bản tin Zalo OA được gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tái sử dụng nội dung (Content Repurposing)"
              },
              {
                "id": "b",
                "text": "Nén ảnh không mất dữ liệu (Lossless)"
              },
              {
                "id": "c",
                "text": "Phân giải tên miền (DNS Lookup)"
              },
              {
                "id": "d",
                "text": "Tràn lề in ấn (Bleed)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Content Repurposing giúp tối ưu nguồn lực sáng tạo bằng cách phân rã nội dung trụ cột sang định dạng bản địa của từng kênh."
          },
          {
            "id": "mmd_q06_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6",
            "content": "Vì sao nhà quản trị kinh tế số cần gắn tham số UTM vào các liên kết chia sẻ trên Facebook, TikTok, YouTube và Zalo OA?",
            "options": [
              {
                "id": "a",
                "text": "Để Google Analytics phân tách chính xác kênh và chiến dịch nào đang mang lại lưu lượng và doanh thu chuyển đổi tốt nhất"
              },
              {
                "id": "b",
                "text": "Để tự động tăng độ phân giải video lên chuẩn 4K"
              },
              {
                "id": "c",
                "text": "Để miễn hoàn toàn chi phí chạy quảng cáo trả phí"
              },
              {
                "id": "d",
                "text": "Để khóa tính năng bình luận của khách hàng trên mạng xã hội"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tham số utm_source, utm_medium, utm_campaign giúp đo lường phân bổ nguồn chuyển đổi chính xác thay vì ước lượng cảm tính."
          },
          {
            "id": "mmd_q06_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6",
            "content": "Quy tắc phân bổ nội dung 40–30–20–10 trên mạng xã hội giúp doanh nghiệp tránh sai lầm nào?",
            "options": [
              {
                "id": "a",
                "text": "Biến kênh truyền thông thành bảng rao vặt chỉ toàn bài bán hàng gây nhàm chán khiến khách hàng hủy theo dõi"
              },
              {
                "id": "b",
                "text": "Đăng quá nhiều nội dung hướng dẫn hữu ích cho khách hàng"
              },
              {
                "id": "c",
                "text": "Sử dụng chung một bộ nhận diện thương hiệu trên các nền tảng"
              },
              {
                "id": "d",
                "text": "Lập lịch đăng bài trước từ 2 đến 4 tuần"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cân bằng giữa giáo dục, truyền cảm hứng, tương tác và bán hàng giữ cộng đồng gắn bó lâu dài trước khi kêu gọi chuyển đổi."
          },
          {
            "id": "mmd_q06_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6",
            "content": "Một cửa hàng chi 10 triệu đồng quảng cáo cho 2 nhóm nội dung: Nhóm 1 đạt 150.000 lượt xem nhưng bán được 4 đơn (doanh thu 4 triệu); Nhóm 2 đạt 30.000 lượt xem nhưng bán được 35 đơn (doanh thu 35 triệu). Quyết định tối ưu là gì?",
            "options": [
              {
                "id": "a",
                "text": "Dồn ngân sách sang Nhóm 2 (ROAS 3,5x) và phân tích kịch bản chuyển đổi của Nhóm 2 để nhân rộng thay vì giữ Nhóm 1 chỉ có lượt xem ảo"
              },
              {
                "id": "b",
                "text": "Tắt Nhóm 2 và dồn toàn bộ tiền cho Nhóm 1 vì lượt xem cao gấp 5 lần"
              },
              {
                "id": "c",
                "text": "Mua thêm lượt thích cho cả hai nhóm để cân bằng chỉ số"
              },
              {
                "id": "d",
                "text": "Ngừng theo dõi doanh thu và chỉ báo cáo tổng lượt hiển thị"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ra quyết định dựa trên ROAS và chuyển đổi thực thay vì chỉ số phù phiếm (Views/Likes) giúp tối ưu hiệu quả ngân sách truyền thông."
          },
          {
            "id": "mmd_q06_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6",
            "content": "Một doanh nghiệp muốn giảm tỷ lệ khách quên lịch bảo dưỡng sản phẩm và tăng tỷ lệ mua phụ kiện định kỳ tại Việt Nam. Kênh nào trong hệ sinh thái mạng xã hội phù hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Zalo Official Account kết hợp tin nhắn thông báo ZNS và Zalo Mini App đặt lịch nhanh"
              },
              {
                "id": "b",
                "text": "Chỉ đăng một video ngắn không gắn thông tin liên hệ lên kênh giải trí"
              },
              {
                "id": "c",
                "text": "Dán thông báo lịch bảo dưỡng lên bảng tin công cộng ngoài trời"
              },
              {
                "id": "d",
                "text": "Chờ khách hàng tự nhớ ngày mua hàng để gọi điện hỏi lại"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Zalo OA/ZNS có tỷ lệ mở tin nhắn chăm sóc và nhắc lịch rất cao tại Việt Nam, tối ưu cho giai đoạn giữ chân khách hàng (Care/CRM)."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "mmd_i06_final_quiz",
      "classId": "public_lms_mmed_079765",
      "moduleId": "mmd_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (15 câu bao phủ 6 Chương & 5 CLOs • 20 phút)",
      "summary": "Đề tổng hợp toàn khóa Giao tiếp đa phương tiện trong kinh tế số (079765) kiểm tra đủ 3 mức nhận thức và 5 CLOs.",
      "contentText": "",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "mmd_qf_01",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1",
            "content": "Năm thành phần cấu thành nội dung đa phương tiện số hiện đại bao gồm những yếu tố nào?",
            "options": [
              {
                "id": "a",
                "text": "Văn bản, Hình ảnh/Đồ họa, Âm thanh, Video/Hoạt họa và Tính tương tác"
              },
              {
                "id": "b",
                "text": "Giấy in, Mực in, Băng từ, Loa phát thanh và Tờ rơi"
              },
              {
                "id": "c",
                "text": "Tên miền, Hóa đơn giấy, Bảng hiệu gỗ, Con dấu và Hợp đồng"
              },
              {
                "id": "d",
                "text": "Email nội bộ, Bảng tính, Máy fax, Điện thoại bàn và Văn thư"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giao tiếp đa phương tiện số hợp nhất đồng thời năm thành phần: văn bản, đồ họa/hình ảnh, âm thanh, video và tính tương tác."
          },
          {
            "id": "mmd_qf_02",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2",
            "content": "Trong mô hình Shannon–Weaver, bất kỳ tác nhân nào làm sai lệch hoặc cản trở thông điệp từ nguồn phát đến người nhận được gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Nhiễu (Noise)"
              },
              {
                "id": "b",
                "text": "Kênh sở hữu (Owned Media)"
              },
              {
                "id": "c",
                "text": "Chỉ số hoàn vốn (ROAS)"
              },
              {
                "id": "d",
                "text": "Vùng tràn lề (Bleed)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nhiễu bao gồm nhiễu vật lý/kỹ thuật, nhiễu ngữ nghĩa và nhiễu tâm lý làm giảm hiệu quả giải mã thông điệp."
          },
          {
            "id": "mmd_qf_03",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3",
            "content": "Hệ màu nào được sử dụng làm tiêu chuẩn cho hiển thị trên màn hình điện tử (Website, Ứng dụng, Slide)?",
            "options": [
              {
                "id": "a",
                "text": "RGB / HEX"
              },
              {
                "id": "b",
                "text": "CMYK"
              },
              {
                "id": "c",
                "text": "Mực in lụa đơn sắc"
              },
              {
                "id": "d",
                "text": "Hệ màu giấy báo thô"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Màn hình kỹ thuật số phát sáng theo nguyên lý cộng ba kênh màu Đỏ – Lục – Lam (RGB) và biểu diễn bằng mã HEX trên web."
          },
          {
            "id": "mmd_qf_04",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4",
            "content": "Chuẩn định dạng tệp và bộ mã hóa video nào đảm bảo khả năng tương thích cao nhất trên mọi trình duyệt web và điện thoại thông minh?",
            "options": [
              {
                "id": "a",
                "text": "MP4 với codec H.264"
              },
              {
                "id": "b",
                "text": "AVI thô chưa nén dung lượng nhiều gigabyte"
              },
              {
                "id": "c",
                "text": "Tệp văn bản thuần túy không có hình ảnh"
              },
              {
                "id": "d",
                "text": "Định dạng ảnh tĩnh TIFF"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "MP4 (H.264) mang lại tỷ lệ nén tối ưu và được hỗ trợ phần cứng mặc định trên gần như 100% thiết bị hiện nay."
          },
          {
            "id": "mmd_qf_05",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5",
            "content": "Sự khác biệt cốt lõi giữa Web tĩnh (Static Web) và Web động (Dynamic Web) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Web động kết nối cơ sở dữ liệu để sinh nội dung linh hoạt theo từng người dùng, còn Web tĩnh phục vụ các tệp dựng sẵn cố định"
              },
              {
                "id": "b",
                "text": "Web tĩnh không thể hiển thị hình ảnh hay liên kết"
              },
              {
                "id": "c",
                "text": "Web động không cần dùng giao thức HTTPS để bảo mật"
              },
              {
                "id": "d",
                "text": "Web tĩnh luôn có chi phí vận hành cao hơn Web động gấp 10 lần"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Web tĩnh phù hợp trang giới thiệu nhẹ và siêu nhanh; Web động cần thiết khi có đăng nhập, giỏ hàng, cơ sở dữ liệu và cá nhân hóa."
          },
          {
            "id": "mmd_qf_06",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1",
            "content": "Vì sao chiến lược truyền thông số bền vững luôn khuyến nghị dẫn lưu lượng từ Shared/Paid Media về Owned Media?",
            "options": [
              {
                "id": "a",
                "text": "Vì doanh nghiệp toàn quyền sở hữu dữ liệu khách hàng và không bị phụ thuộc rủi ro thay đổi thuật toán mạng xã hội"
              },
              {
                "id": "b",
                "text": "Vì mạng xã hội không cho phép đăng tải video hay hình ảnh"
              },
              {
                "id": "c",
                "text": "Vì Owned Media không cần đầu tư chất lượng nội dung vẫn tự có khách hàng"
              },
              {
                "id": "d",
                "text": "Vì Paid Media bị cấm sử dụng cho doanh nghiệp quy mô vừa và nhỏ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Xây dựng tài sản trên Website, Email và CRM giúp doanh nghiệp chủ động tái tiếp cận khách hàng với chi phí thấp và bền vững."
          },
          {
            "id": "mmd_qf_07",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2",
            "content": "Sự kết hợp giữa bài viết chuyên sâu, video giải thích và chuỗi email chăm sóc sau mua trong chiến dịch IMC mang lại lợi ích gì?",
            "options": [
              {
                "id": "a",
                "text": "Dẫn dắt khách hàng liền mạch qua đủ các giai đoạn từ nhận biết, cân nhắc đến mua lại bằng một tiếng nói thương hiệu nhất quán"
              },
              {
                "id": "b",
                "text": "Giúp nhân viên marketing không cần đo lường hiệu quả chiến dịch"
              },
              {
                "id": "c",
                "text": "Loại bỏ hoàn toàn nhu cầu thiết kế nhận diện thương hiệu"
              },
              {
                "id": "d",
                "text": "Đảm bảo mọi bài đăng đều đạt hàng triệu lượt xem tự nhiên ngay ngày đầu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "IMC phối hợp đúng định dạng cho từng giai đoạn phễu giúp giảm ma sát ra quyết định và tăng giá trị vòng đời khách hàng."
          },
          {
            "id": "mmd_qf_08",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3",
            "content": "Trong thiết kế bộ nhận diện thương hiệu, vì sao không nên sử dụng quá 2 họ phông chữ trên cùng một ấn phẩm hoặc trang web?",
            "options": [
              {
                "id": "a",
                "text": "Giữ phân cấp thị giác rõ ràng, tránh cảm giác rối mắt thiếu chuyên nghiệp và tối ưu tốc độ tải trang web"
              },
              {
                "id": "b",
                "text": "Vì máy tính hiện đại chỉ cài đặt được tối đa 2 phông chữ"
              },
              {
                "id": "c",
                "text": "Vì nhà in không thể in được quá 2 phông chữ trên cùng một tờ giấy"
              },
              {
                "id": "d",
                "text": "Vì phông chữ không ảnh hưởng đến cảm xúc nhận diện thương hiệu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giới hạn 1–2 họ phông chữ giúp người xem tập trung vào thông điệp và tạo dấu ấn nhận diện nhất quán trên mọi điểm chạm."
          },
          {
            "id": "mmd_qf_09",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4",
            "content": "Ý nghĩa của việc chuẩn hóa âm thanh Podcast/Video ở ngưỡng -16 LUFS đến -14 LUFS là gì?",
            "options": [
              {
                "id": "a",
                "text": "Đảm bảo âm lượng đồng đều, dễ nghe trên nhiều thiết bị và không bị nền tảng tự động nén bóp méo tiếng"
              },
              {
                "id": "b",
                "text": "Làm giảm độ phân giải hình ảnh video xuống mức thấp nhất"
              },
              {
                "id": "c",
                "text": "Xóa hoàn toàn giọng nói con người để chỉ giữ lại nhạc nền"
              },
              {
                "id": "d",
                "text": "Chuyển đổi âm thanh nổi Stereo thành tệp văn bản tự động"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Các nền tảng như YouTube, Spotify chuẩn hóa độ lớn quanh -14 đến -16 LUFS; trộn đúng chuẩn giúp âm thanh trong trẻo và chuyên nghiệp."
          },
          {
            "id": "mmd_qf_10",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6",
            "content": "Trong thị trường Việt Nam, ưu thế nổi bật nhất của hệ sinh thái Zalo OA và ZNS so với các mạng xã hội giải trí là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tỷ lệ mở tin nhắn chăm sóc khách hàng và thông báo giao dịch rất cao, phù hợp giữ chân và tái tiếp cận khách hàng cũ (CRM)"
              },
              {
                "id": "b",
                "text": "Là nền tảng duy nhất hỗ trợ đăng tải video dài trên 1 giờ"
              },
              {
                "id": "c",
                "text": "Cho phép chạy quảng cáo mà không cần tuân thủ quy định bản quyền"
              },
              {
                "id": "d",
                "text": "Thay thế hoàn toàn công cụ tìm kiếm Google Search"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Zalo gắn liền với giao tiếp hằng ngày và công việc tại Việt Nam nên đặc biệt mạnh ở giai đoạn Care, gửi thông báo giao dịch và Mini App thành viên."
          },
          {
            "id": "mmd_qf_11",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3",
            "content": "Một thương hiệu cà phê muốn làm mới bao bì ly giấy và giao diện ứng dụng đặt hàng cùng lúc. Quyết định kỹ thuật nào sau đây là đúng chuẩn?",
            "options": [
              {
                "id": "a",
                "text": "Thiết kế Logo gốc dạng Vector, quy định mã màu riêng biệt cho bản in ly (CMYK 300 DPI + Bleed) và bản ứng dụng (RGB/HEX chuẩn tương phản WCAG)"
              },
              {
                "id": "b",
                "text": "Dùng chung một file ảnh chụp màn hình 72 DPI cho cả in ly giấy lẫn hiển thị trên ứng dụng"
              },
              {
                "id": "c",
                "text": "Thay đổi tên thương hiệu và bảng màu khác nhau hoàn toàn giữa ly giấy và ứng dụng để tạo sự mới lạ"
              },
              {
                "id": "d",
                "text": "Bỏ qua việc kiểm tra mẫu in thử vì màu trên màn hình luôn giống hệt màu mực in"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đồng bộ bản sắc nhưng tách đúng thông số kỹ thuật đầu ra (CMYK/300 DPI cho in ấn, RGB/HEX cho số) đảm bảo chất lượng hoàn hảo trên mọi bề mặt."
          },
          {
            "id": "mmd_qf_12",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5",
            "content": "Trang đích giới thiệu sản phẩm của doanh nghiệp có tỷ lệ thoát trên điện thoại lên tới 70% do mất 8 giây mới hiện ảnh đầu trang (LCP = 8s). Tổ hợp giải pháp ưu tiên nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Nén ảnh đầu trang sang WebP đúng kích thước, bật Cloudflare CDN, không lazy-load ảnh Hero và nhúng video qua nền tảng streaming thay vì host trực tiếp"
              },
              {
                "id": "b",
                "text": "Thêm nhiều hiệu ứng hoạt hình nặng ở đầu trang để khách hàng đỡ chán khi chờ tải"
              },
              {
                "id": "c",
                "text": "Yêu cầu khách hàng chuyển sang dùng máy tính bàn để truy cập trang web"
              },
              {
                "id": "d",
                "text": "Xóa toàn bộ nội dung chữ và chỉ để lại 1 ảnh PNG độ phân giải 8K"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tối ưu trực diện ảnh Hero (WebP + CDN + ưu tiên tải ngay) và tách video ra hạ tầng streaming sẽ kéo LCP xuống dưới 2,5 giây."
          },
          {
            "id": "mmd_qf_13",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6",
            "content": "Một chiến dịch quảng cáo Facebook mang về doanh thu 60 triệu đồng từ ngân sách quảng cáo 15 triệu đồng, nhưng bài đăng chỉ có 80 lượt thích. Đánh giá nào sau đây chuẩn xác nhất?",
            "options": [
              {
                "id": "a",
                "text": "Chiến dịch đạt hiệu quả kinh doanh tốt (ROAS = 4,0x); không nên đánh giá thấp chỉ vì chỉ số phù phiếm (lượt thích) không cao"
              },
              {
                "id": "b",
                "text": "Chiến dịch thất bại hoàn toàn vì dưới 1.000 lượt thích nên cần tắt ngay lập tức"
              },
              {
                "id": "c",
                "text": "Chiến dịch hòa vốn vì ROAS bằng 0,25x"
              },
              {
                "id": "d",
                "text": "Cần mua thêm 5.000 lượt thích ảo để tăng doanh thu gấp 4 lần"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "ROAS = 60 / 15 = 4,0x chứng tỏ hiệu quả tạo doanh thu tốt; lượt thích chỉ là chỉ số phù phiếm và không quyết định lợi nhuận thực tế."
          },
          {
            "id": "mmd_qf_14",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6",
            "content": "Nhóm bạn tìm thấy một bản nhạc rất hay trên mạng gắn giấy phép Creative Commons `CC-BY-NC 4.0`. Nhóm có được sử dụng bản nhạc này cho video quảng cáo bán sản phẩm của doanh nghiệp không?",
            "options": [
              {
                "id": "a",
                "text": "Không được phép vì ký hiệu NC (Non-Commercial) nghiêm cấm sử dụng cho mục đích thương mại; cần chọn nhạc CC-BY/CC0 hoặc mua bản quyền hợp lệ"
              },
              {
                "id": "b",
                "text": "Được phép sử dụng thoải mái cho mọi quảng cáo bán hàng miễn là có ghi tên tác giả"
              },
              {
                "id": "c",
                "text": "Được phép nếu cắt mỗi đoạn nhạc ngắn dưới 15 giây để né kiểm duyệt"
              },
              {
                "id": "d",
                "text": "Được phép vì mọi giấy phép Creative Commons đều miễn phí cho quảng cáo thương mại"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Điều khoản NC (Phi thương mại) chỉ cho phép dùng trong học thuật hoặc dự án phi lợi nhuận; dùng cho quảng cáo bán hàng là vi phạm bản quyền."
          },
          {
            "id": "mmd_qf_15",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6",
            "content": "Một khách hàng đăng video phản ánh giao nhầm sản phẩm lên TikTok và nhanh chóng nhận hàng nghìn bình luận chú ý. Theo nguyên tắc xử lý khủng hoảng 3C, doanh nghiệp nên hành động như thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Phản hồi công khai nhanh chóng, minh bạch nguyên nhân (Clear), chân thành xin lỗi và lắng nghe (Compassionate), đồng thời công bố phương án đổi trả – khắc phục cụ thể (Corrective)"
              },
              {
                "id": "b",
                "text": "Im lặng hoàn toàn và xóa mọi bình luận hỏi thăm trên Fanpage công ty"
              },
              {
                "id": "c",
                "text": "Tạo nhiều tài khoản ảo vào công kích ngược lại khách hàng đăng video"
              },
              {
                "id": "d",
                "text": "Đổi tên thương hiệu ngay trong đêm để né tránh sự chú ý của dư luận"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nguyên tắc 3C biến sự cố dịch vụ thành cơ hội chứng minh sự chuyên nghiệp và xây dựng niềm tin dài hạn trước công chúng số."
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    }
  ],
  "announcements": [
    {
      "id": "mmd_ann_01",
      "classId": "public_lms_mmed_079765",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Giao tiếp đa phương tiện trong kinh tế số (079765)",
      "content": "Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.2 (2 Tín chỉ • 100 giờ • 6 Chương chuẩn hóa). Bạn sẽ được tiếp cận 12 bài giảng chuyên sâu, 12 video học thuật YouTube, 6 cổng học liệu mở OER, 36 Flashcards, 51 câu Quiz tính giờ và 2 đề án thực hành theo Rubric RUB018b (20%) & RUB019b (50%). Hoàn thành từ 80% tiến độ và đạt điểm trung bình >= 4,0/10 để nhận chứng nhận hoàn thành khóa học!",
      "isPinned": true,
      "createdAt": "2026-01-01T00:00:00.000Z"
    }
  ]
}
MMED_SEED_JSON;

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
