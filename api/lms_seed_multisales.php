<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Bán hàng đa phương tiện (077424)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/multichannelSalesLmsSeed.ts (8 modules, 53 published items).
 */

function ensureMultichannelSalesFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_multisales_077424';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['mcs_i07_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'MCS_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_multisales_077424",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "077424",
    "title": "Bán hàng đa phương tiện (077424) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 077424 (3 tín chỉ, 7 tuần). Gồm 32 bài giảng ngắn, 32 video, 57 flashcard, 80 câu trắc nghiệm và 3 bài tập. Bạn theo Vị Vườn, một tiệm trái cây sấy hư cấu bán ở cửa hàng, Shopee, TikTok Shop, Zalo và website: hiểu khách, chọn kênh, viết nội dung, tính lãi từng đơn, chăm khách, quản lý đội bán hàng, luật và thuế, rồi lập kế hoạch mùa Tết. Mỗi bài mở bằng một câu hỏi đời thường, có phép tính làm lại được và nguồn kèm ngày.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "MCSM01",
    "coverTheme": "ocean-indigo",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "30 giờ lý thuyết + 30 giờ thực hành + 90 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K4): Vận dụng kiến thức của Quản trị bán hàng đa phương tiện vào các hoạt động Marketing và Bán hàng của doanh nghiệp.",
        "CLO2 (S1): Phân tích các hoạt động Quản trị bán hàng đa phương tiện.",
        "CLO3 (S3): Vận dụng kỹ năng làm việc nhóm và thuyết trình để lựa chọn các công cụ Quản trị bán hàng đa phương tiện một cách hợp lý, và sử dụng được một cách cơ bản những công cụ này trong thực tế.",
        "CLO4 (S4): Ứng dụng các kỹ năng tư duy, sáng tạo, năng lực phát hiện và giải quyết những vấn đề trong hoạt động Quản trị bán hàng đa phương tiện.",
        "CLO5 (A2): Hình thành ý thức tự học tập và chủ động trong nghiên cứu để thích nghi với sự thay đổi của công nghệ của lĩnh vực theo thời gian."
      ],
      "gradingWeights": {
        "quizPercent": 20,
        "assignmentPercent": 60,
        "completionPercent": 20
      },
      "certificateEnabled": true,
      "certificateMinCompletion": 80,
      "certificateMinScore10": 4,
      "weeklySchedule": [
        {
          "week": "Tuần 1 (15g)",
          "topic": "Chương 1: Bán hàng, sản phẩm và chân dung khách",
          "activity": "Trên lớp. Bài 1.1 đến 1.5, flashcard, quiz. Lập nhóm và chọn doanh nghiệp cho Bài tập 1."
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Đối thủ, thị trường và hành trình khách hàng",
          "activity": "Trên lớp. Bài 2.1 đến 2.5, flashcard, quiz. Khảo sát khách và so sánh đối thủ cho Bài tập 1."
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Lựa chọn và kết hợp kênh bán",
          "activity": "Trên lớp. Bài 3.1 đến 3.5, flashcard, quiz. Thảo luận và nộp Bài tập 1 (20%)."
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Lập kế hoạch và triển khai bán hàng",
          "activity": "Trên lớp. Bài 4.1 đến 4.6, flashcard, quiz. Tính lãi góp hai kênh cho Bài tập 2."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Quản trị quan hệ khách hàng",
          "activity": "Trên lớp. Bài 5.1 đến 5.4, flashcard, quiz. Tập thuyết trình Bài tập 2."
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 6: Đội ngũ, vận hành, luật và thuế",
          "activity": "Trên lớp. Bài 6.1 đến 6.4, flashcard, quiz. Thuyết trình Bài tập 2 (30%)."
        },
        {
          "week": "Tuần 7 (60g)",
          "topic": "Chương 7: Thực hành: từ quan sát đến kế hoạch mùa bán",
          "activity": "Trên lớp. Bài 7.1 đến 7.3, flashcard, quiz. Quan sát thực tế, nộp tiểu luận (50%) và làm đề tổng hợp."
        }
      ],
      "capstoneScenario": {
        "title": "Từ một cửa hàng quanh ta đến kế hoạch 90 ngày có lãi",
        "description": "Cả khóa, nhóm bạn đi theo một doanh nghiệp nhỏ có thật: hiểu khách và chọn kênh, tính lãi từng đơn và trình bày kế hoạch cho một dịp bán hàng, rồi quan sát ba kênh và viết tiểu luận kèm kế hoạch 90 ngày.",
        "deliverables": [
          "Hồ sơ \"Khách nào, kênh nào?\" (Tuần 3)",
          "Thuyết trình nhóm kèm bảng lãi góp (Tuần 6)",
          "Tiểu luận nhóm 2.500 đến 3.500 từ (Tuần 7)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Điểm mới của Luật Thương mại điện tử, Báo Công Thương",
          "url": "https://congthuong.vn/luat-thuong-mai-dien-tu-hieu-luc-tu-1-7-nhung-diem-moi-can-luu-y-463636.html",
          "category": "Luật và chính sách"
        },
        {
          "name": "Thuế bán hàng online 2026, NKK",
          "url": "https://nkk.com.vn/vi/quy-dinh-thue-ban-hang-online-2026",
          "category": "Luật và chính sách"
        },
        {
          "name": "Dùng số điện thoại khách để quảng cáo, Báo Văn Hóa",
          "url": "https://baovanhoa.vn/dung-so-dien-thoai-khach-hang-de-quang-cao-co-the-vi-pham-phap-luat-doanh-nghiep-can-luu-y-gi.html",
          "category": "Luật và chính sách"
        },
        {
          "name": "Báo cáo ngành thương mại điện tử tháng 9/2026, SHS",
          "url": "https://s3-storage.shs.com.vn/shs-website/Bao_cao_nganh_TMDT_thang_9_2026_5678be1e06.pdf",
          "category": "Số liệu ngành"
        },
        {
          "name": "Tỷ lệ bỏ giỏ hàng, Baymard (tiếng Anh)",
          "url": "https://baymard.com/blog/cart-abandonment-rate",
          "category": "Số liệu ngành"
        },
        {
          "name": "Google Trends, xem xu hướng tìm kiếm",
          "url": "https://trends.google.com/",
          "category": "Học liệu mở"
        },
        {
          "name": "Công cụ tính phí sàn, Dinhdai.tech",
          "url": "https://dinhdai.tech/calculator",
          "category": "Học liệu mở"
        }
      ]
    },
    "createdAt": "2026-12-27T12:00:00Z",
    "updatedAt": "2026-12-27T12:00:00Z"
  },
  "modules": [
    {
      "id": "mcs_m00",
      "classId": "public_lms_multisales_077424",
      "title": "Tổng quan & Định hướng học tập (077424)",
      "description": "Lộ trình 7 tuần (150 giờ), giáo trình, bộ số liệu luyện tập và cách đánh giá.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "mcs_m01",
      "classId": "public_lms_multisales_077424",
      "title": "Chương 1: Bán hàng, sản phẩm và chân dung khách",
      "description": "Tuần 1 • CLO1 đến CLO5 • Bán hàng là gì, phiếu sản phẩm, từ khóa, chân dung khách và mô hình bán",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "mcs_m02",
      "classId": "public_lms_multisales_077424",
      "title": "Chương 2: Đối thủ, thị trường và hành trình khách hàng",
      "description": "Tuần 2 • CLO1 đến CLO5 • Phân tích đối thủ, kênh của họ, thị trường, khảo sát và hành trình khách",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "mcs_m03",
      "classId": "public_lms_multisales_077424",
      "title": "Chương 3: Lựa chọn và kết hợp kênh bán",
      "description": "Tuần 3 • CLO1 đến CLO5 • Bảng điểm kênh, website, phát trực tiếp, phí sàn, hợp kênh và Bài tập 1",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "mcs_m04",
      "classId": "public_lms_multisales_077424",
      "title": "Chương 4: Lập kế hoạch và triển khai bán hàng",
      "description": "Tuần 4 • CLO1 đến CLO5 • Kế hoạch, nội dung, tư vấn, công cụ và AI, lãi từng đơn, đo lường",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "mcs_m05",
      "classId": "public_lms_multisales_077424",
      "title": "Chương 5: Quản trị quan hệ khách hàng",
      "description": "Tuần 5 • CLO1 đến CLO5 • Chăm sóc, khiếu nại, phần mềm CRM, dữ liệu cá nhân và giá trị khách",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "mcs_m06",
      "classId": "public_lms_multisales_077424",
      "title": "Chương 6: Đội ngũ, vận hành, luật và thuế",
      "description": "Tuần 6 • CLO1 đến CLO5 • KPI và hoa hồng, dự báo, tồn kho, luật, thuế và Bài tập 2",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "mcs_m07",
      "classId": "public_lms_multisales_077424",
      "title": "Chương 7: Thực hành: từ quan sát đến kế hoạch mùa bán",
      "description": "Tuần 7 • CLO1 đến CLO5 • Quan sát ba kênh, kế hoạch mùa Tết, nhìn lại, tiểu luận và đề tổng hợp",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i00_guide",
      "moduleId": "mcs_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 7 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 077424, cách học mỗi bài và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn **chọn được kênh bán bằng bảng điểm thay vì cảm tính**, tính được mỗi đơn lãi bao nhiêu ở từng kênh, viết được nội dung và câu trả lời khách, lập được kế hoạch bán hàng cho một dịp lễ, chăm khách đúng luật và đọc số để biết tuần này nên sửa việc gì.\n\nKhóa học bám theo đề cương **Bán hàng đa phương tiện (077424)** của ngành Kinh tế số, 3 tín chỉ, **150 giờ**: 30 giờ lý thuyết, 30 giờ thực hành và 90 giờ tự học, trong 7 tuần. Đề cương không yêu cầu môn học trước.\n\n**Tên gọi:** đề cương dùng \"bán hàng đa phương tiện\" và tên tiếng Anh \"Multichannel sales\". Trong khóa này, cụm từ đó nghĩa là **bán hàng đa kênh**: cửa hàng, website, mạng xã hội và sàn thương mại điện tử.\n\n**Tài liệu theo đề cương:**\n\n- Trần Thị Thập (2018), *Quản trị kinh doanh bán lẻ trực tuyến*, NXB Thông tin và Truyền thông.\n- Castleberry và Tanner (2022), *Selling: Building Partnerships*, McGraw-Hill, dùng cho Chương 1, 4 và 5.\n- Jobber, Lancaster và Le Meunier-FitzHugh (2019), *Selling and Sales Management*, Pearson, dùng cho Chương 6.\n- Ba sách kỹ năng về bán trên sàn Việt Nam, Shopee và Amazon (2021 đến 2023). Giao diện và phí trong sách có thể đã đổi.\n\nBài giảng, ví dụ và câu hỏi ở đây do ban biên tập **tự soạn** từ nguồn công khai, có ghi nguồn ở từng bài, không chép từ sách. Khi có khác biệt, hãy theo giáo trình và giảng viên của bạn.\n\n**Phần được thêm so với đề cương:** lãi góp mỗi đơn và giá tối thiểu, phát trực tiếp và tiếp thị liên kết, công cụ có tên và giá, AI trong bán hàng, KPI và hoa hồng, dự báo, tồn kho và hàng hoàn, luật và thuế, cùng bộ số liệu Vị Vườn để thực hành. Luật và phí sàn được kiểm tra đến ngày 27 tháng 12 năm 2026 và còn thay đổi, nên hãy tra lại trước khi dùng.\n\n## 2. Học mỗi bài thế nào?\n\n1. **Trả lời câu hỏi đầu bài** trong một phút, trước khi xem gì khác.\n2. **Xem video**, ghi một điều mới và một điều muốn kiểm tra. Video do các kênh bên ngoài thực hiện, nhiều video bằng tiếng Anh và có thể cũ hơn bài học.\n3. **Đọc bài và tự tính lại** mọi ví dụ bằng máy tính hoặc bảng tính trước khi xem đáp án.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n\n**Lịch 7 tuần:** mỗi tuần một chương. Tuần 7 nặng nhất, 60 giờ thực hành và viết tiểu luận; nếu học tại trường, phần này có thể trải ra nhiều tuần. Hồ sơ nhóm nộp ở tuần 3, thuyết trình ở tuần 6, tiểu luận ở tuần 7.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Làm việc nhóm | 20% | Bài tập 1 |\n| Thuyết trình nhóm | 30% | Bài tập 2 |\n| Tiểu luận cuối kỳ (nhóm) | 50% | Bài tập 3 |\n\nĐiểm tổng kết **trên hệ thống** gồm ba phần: bài tập 60%, quiz 20% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Đề cương yêu cầu dự **ít nhất 80%** số buổi và đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn nguyên tắc khi thực hành\n\n- **Không cần tiền thật.** Mọi bài tập đều làm được bằng số liệu cho sẵn, bản dùng thử hoặc bảng tính.\n- **Che dữ liệu cá nhân** của khách, nhân viên và người được phỏng vấn trong mọi bài nộp.\n- **Không tạo đánh giá giả, đơn giả**, kể cả để \"thử cho biết\".\n- **Mỗi số cần nguồn và ngày.** Phí sàn và luật đổi nhanh; số không có ngày là số không dùng được.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i00_tools",
      "moduleId": "mcs_m00",
      "itemType": "ARTICLE",
      "title": "Hồ sơ Vị Vườn, bộ số luyện tập và bảng công thức",
      "summary": "Số liệu tình huống, bảng 12 dòng cho bốn tuần bán hàng, sáu công thức và mẫu ghi đơn.",
      "externalUrl": "",
      "contentText": "Chép các bảng dưới đây vào bảng tính. Chúng được dùng cho cả bảy chương và ba bài tập. **Vị Vườn** là cửa hàng hư cấu bán trái cây sấy tại TP. Hồ Chí Minh, do chị Vy làm chủ, anh Quang phụ trách bán hàng; mọi con số của cửa hàng được đặt ra để luyện tập.\n\n## 1. Hồ sơ Vị Vườn\n\n| Mục | Số liệu | Dùng ở |\n| :--- | ---: | :---: |\n| Doanh thu mỗi tháng (triệu đồng) | 400 | 1.1 |\n| Trong đó cửa hàng | 160 | 1.1 |\n| Trong đó Shopee | 100 | 1.1 |\n| Trong đó TikTok Shop | 80 | 1.1 |\n| Trong đó Zalo và Facebook | 40 | 1.1 |\n| Trong đó website | 20 | 1.1 |\n| Giá gói 200 gam (đồng) | 89.000 | 1.2 |\n| Giá vốn gói 200 gam (đồng) | 42.000 | 4.5 |\n| Đóng gói đơn 1 gói / 2 gói (đồng) | 4.000 / 6.000 | 4.5 |\n| Giá hộp quà Tết (đồng) | 249.000 | 4.5 |\n| Chỉ tiêu mùa Tết 5 tuần (triệu đồng) | 900 | 4.1 |\n\n## 2. Bộ số luyện tập: 4 tuần, 3 kênh\n\nChi tiếp thị gồm quảng cáo và hoa hồng giới thiệu. Hãy tự thêm cột tỷ lệ chuyển đổi, AOV và ROAS.\n\n| Tuần | Kênh | Lượt truy cập | Đơn | Doanh thu (nghìn đồng) | Chi tiếp thị (nghìn đồng) |\n| :---: | :--- | ---: | ---: | ---: | ---: |\n| 1 | Shopee | 12.000 | 360 | 68.400 | 8.550 |\n| 1 | TikTok Shop | 20.000 | 300 | 51.000 | 10.200 |\n| 1 | Website | 2.500 | 50 | 12.000 | 3.000 |\n| 2 | Shopee | 11.000 | 341 | 63.085 | 7.900 |\n| 2 | TikTok Shop | 17.500 | 245 | 39.200 | 9.800 |\n| 2 | Website | 2.600 | 47 | 10.810 | 3.100 |\n| 3 | Shopee | 9.500 | 285 | 54.150 | 7.200 |\n| 3 | TikTok Shop | 16.000 | 240 | 33.600 | 9.600 |\n| 3 | Website | 2.400 | 36 | 7.920 | 2.900 |\n| 4 | Shopee | 8.200 | 238 | 45.220 | 6.100 |\n| 4 | TikTok Shop | 15.000 | 210 | 27.300 | 9.000 |\n| 4 | Website | 1.900 | 25 | 5.250 | 2.400 |\n\n**Gợi ý tự kiểm tra:** ROAS bốn tuần của TikTok Shop là 151.100 / 38.600 = 3,9, chỉ nhỉnh hơn mức hòa vốn 3,8 ở Bài 4.6. Tuần 4 là 27.300 / 9.000 = 3,0, tức đã dưới hòa vốn. Bạn sẽ khuyên chị Vy làm gì?\n\n## 3. Bảng công thức\n\n| Tên | Công thức | Bài |\n| :--- | :--- | :---: |\n| Lượt truy cập cần có | Doanh thu / AOV / (1 - tỷ lệ hủy) / tỷ lệ chuyển đổi | 4.1 |\n| Lãi góp mỗi đơn | Giá bán - giá vốn - đóng gói - phí - thuế - tiếp thị của đơn đó | 4.5 |\n| Giá bán tối thiểu | (Giá vốn + đóng gói + phí mỗi đơn) / (1 - tỷ lệ phí - tỷ lệ lãi) | 4.5 |\n| ROAS hòa vốn | 1 / tỷ lệ lãi góp trước quảng cáo | 4.6 |\n| CLV | AOV × số lần mua mỗi năm × tỷ lệ lãi × số năm | 5.4 |\n| Điểm đặt hàng lại | Bán mỗi ngày × số ngày chờ + tồn kho an toàn | 6.3 |\n\n## 4. Mẫu ghi đơn hai tuần\n\n| Ngày | Kênh | Món | Số tiền | Trạng thái | Lý do hủy hoặc hoàn |\n| :--- | :--- | :--- | ---: | :--- | :--- |\n| | | | | | |\n| | | | | | |\n| | | | | | |\n\nKhông ghi tên và số điện thoại khách trong bảng dùng để nộp bài.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i00_luat",
      "moduleId": "mcs_m00",
      "itemType": "DOCUMENT",
      "title": "Bài đọc: Điểm mới của Luật Thương mại điện tử",
      "summary": "Bài của Báo Công Thương, dùng cho Chương 3, 6 và Bài tập 3.",
      "externalUrl": "https://congthuong.vn/luat-thuong-mai-dien-tu-hieu-luc-tu-1-7-nhung-diem-moi-can-luu-y-463636.html",
      "contentText": "Trang [Điểm mới của Luật Thương mại điện tử](https://congthuong.vn/luat-thuong-mai-dien-tu-hieu-luc-tu-1-7-nhung-diem-moi-can-luu-y-463636.html) tóm tắt những thay đổi từ ngày 1 tháng 7 năm 2026. Khi đọc, hãy tìm việc của ba nhóm: người bán, nền tảng và người phát trực tiếp. Sau đó so với bảng ở Bài 6.4.",
      "config": {},
      "estimatedMinutes": 12,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i01_what",
      "moduleId": "mcs_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Một gói xoài sấy, năm nơi bán",
      "summary": "Bán hàng đa phương tiện là gì, vì sao phải bán nhiều kênh và người quản trị làm những việc nào.",
      "externalUrl": "https://www.youtube.com/watch?v=AGzDtY22D8U",
      "contentText": "> Câu hỏi của bài: **Một cửa hàng đang bán tốt trên một sàn. Vì sao chủ cửa hàng vẫn nên mở thêm kênh, và khi nào thì không nên?**\n\nHọc xong bài này, bạn giải thích bán hàng đa phương tiện bằng lời của mình và đọc được cơ cấu doanh thu theo kênh *(CLO1, CLO2)*.\n\n**Bán hàng đa phương tiện** là bán cùng một nhóm sản phẩm qua nhiều kênh: cửa hàng, website, mạng xã hội, sàn thương mại điện tử, điện thoại, người bán lại. Đề cương dùng chữ \"đa phương tiện\" cho cụm tiếng Anh multichannel, nên trong khóa này hai chữ **đa phương tiện** và **đa kênh** có cùng nghĩa.\n\n## 1. Gặp cửa hàng Vị Vườn\n\n**Vị Vườn** là cơ sở trái cây sấy hư cấu ở TP. Hồ Chí Minh, đi cùng bạn suốt khóa. Chị Vy là chủ, anh Quang phụ trách bán hàng. Sản phẩm chính là gói xoài sấy 200 gam giá 89.000 đồng; dịp Tết có thêm hộp quà 249.000 đồng. Một tháng bình thường, cửa hàng thu 400 triệu đồng:\n\n| Kênh | Doanh thu (triệu đồng) | Tỷ trọng |\n| :--- | ---: | ---: |\n| Cửa hàng | 160 | 40% |\n| Shopee | 100 | 25% |\n| TikTok Shop | 80 | 20% |\n| Zalo và Facebook | 40 | 10% |\n| Website riêng | 20 | 5% |\n\n## 2. Ba lý do để bán nhiều kênh\n\n- **Khách ở nhiều nơi.** Người mua ăn vặt cho mình lướt mạng buổi tối; phòng nhân sự mua quà Tết thì muốn báo giá và hóa đơn.\n- **Giảm phụ thuộc.** Hai sàn mang về 45% doanh thu của Vị Vườn. Một lần khóa gian hàng hoặc tăng phí là ảnh hưởng gần nửa cửa hàng.\n- **Mỗi kênh làm một việc.** Sàn đem khách mới, cửa hàng cho nếm thử, Zalo giữ khách quen.\n\nCái giá phải trả cũng có thật: thêm kho phải khớp, thêm hộp thư phải trả lời, thêm loại phí phải tính. Nếu kênh hiện tại còn giao trễ và trả lời chậm thì mở thêm kênh chỉ nhân lỗi lên.\n\n> [!EXAMPLE] Ví dụ 1: Nếu một sàn ngừng bán ba tuần\n> **Tình huống:** gian hàng Shopee bị tạm khóa 21 ngày. Bình thường kênh này thu 100 triệu đồng trong 30 ngày.\n>\n> **Mức mất tối đa:** 100 × 21 / 30 = 70 triệu đồng. Nếu 30% khách quen tìm sang kênh khác thì còn mất 70 × 70% = 49 triệu đồng.\n>\n> **Rút ra:** kênh thứ hai có giá trị như một khoản bảo hiểm, nhưng chỉ khi khách biết kênh đó tồn tại.\n\n## 3. Người quản trị bán hàng làm gì?\n\nCông việc đi theo một vòng, và cũng là thứ tự của khóa học: **hiểu** sản phẩm và khách (Chương 1), **nghiên cứu** thị trường (Chương 2), **chọn kênh** (Chương 3), **lập kế hoạch và triển khai** (Chương 4), **giữ khách** (Chương 5), **dẫn dắt con người và vận hành** (Chương 6), rồi **làm thật và rút kinh nghiệm** (Chương 7).\n\n> [!EXAMPLE] Ví dụ 2: Cùng doanh thu, khác vấn đề\n> Cửa hàng A thu 400 triệu, trong đó 90% từ một sàn. Cửa hàng B thu 400 triệu chia đều bốn kênh nhưng mỗi ngày hủy 8 đơn vì hết hàng.\n>\n> **Rút ra:** A cần thêm kênh; B cần đồng bộ tồn kho trước. Tổng doanh thu không cho biết điều đó, nên lúc nào cũng phải tách số theo kênh.\n\n> [!TIP] Bắt đầu với hai kênh, không phải năm\n> Người mới nên chọn một kênh đem khách mới và một kênh giữ khách quen. Khi cả hai cùng giao đúng hẹn trong một tháng, hãy nghĩ tới kênh thứ ba.\n\n> Nguồn: tổng hợp của ban biên tập; số liệu Vị Vườn là hư cấu.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i01_product",
      "moduleId": "mcs_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Khách mua xoài sấy hay mua một món quà?",
      "summary": "Lập phiếu sản phẩm, đổi tính năng thành lợi ích và tìm sản phẩm thay thế.",
      "externalUrl": "https://www.youtube.com/watch?v=xVYauVeichE",
      "contentText": "> Câu hỏi của bài: **Đối thủ lớn nhất của một gói xoài sấy là gói xoài sấy khác, hay là ly trà sữa?**\n\nHọc xong bài này, bạn viết được phiếu sản phẩm một trang và nêu ba sản phẩm thay thế theo từng dịp mua *(CLO1, CLO2)*.\n\n## 1. Phiếu sản phẩm một trang\n\nNgười bán ở kênh nào cũng dùng chung một phiếu. Nhờ vậy khách không nghe ba câu trả lời khác nhau về hạn dùng.\n\n| Mục | Gói xoài sấy 200 gam |\n| :--- | :--- |\n| Thành phần | Xoài, đường; ghi đúng như nhãn |\n| Hạn dùng, bảo quản | 9 tháng; nơi khô, tránh nắng |\n| Giá bán, giá vốn | 89.000 đồng; 42.000 đồng |\n| Người dùng, dịp dùng | Ăn vặt, đi du lịch, biếu tặng |\n| Chứng cứ | Phiếu kiểm nghiệm, bản tự công bố, ảnh thật |\n| Không được nói | \"Chữa bệnh\", \"giảm cân\", \"sạch tuyệt đối\" |\n\n## 2. Từ tính năng đến lợi ích\n\nKhung **FAB** gồm ba bước: tính năng (feature), ưu điểm (advantage), lợi ích (benefit). Cứ hỏi \"thì sao?\" cho đến khi câu trả lời là điều khách quan tâm.\n\n> [!EXAMPLE] Ví dụ 1: Một chiếc túi có khóa kéo\n> **Tính năng:** túi có khóa kéo.\n>\n> **Ưu điểm:** mở ra đóng lại được, miếng xoài không bị ỉu.\n>\n> **Lợi ích:** bạn để một gói trong ngăn bàn, ăn dần cả tuần mà không vương ra túi xách.\n>\n> **Rút ra:** trên sàn hãy viết cả ba; khi tư vấn trực tiếp, nói lợi ích trước.\n\n## 3. Sản phẩm thay thế\n\n**Sản phẩm thay thế** đáp ứng cùng một nhu cầu bằng cách khác. Nó thay đổi theo dịp mua, nên hãy hỏi: \"Nếu không có hàng của mình, khách sẽ làm gì?\"\n\n| Dịp mua | Thay thế gần | Thay thế xa | Điều khách so sánh |\n| :--- | :--- | :--- | :--- |\n| Ăn vặt buổi chiều | Mít sấy, chuối sấy | Trà sữa, trái cây tươi | Giá, tiện, ngon ngay |\n| Quà Tết cho đối tác | Hộp hạt, hộp bánh | Phiếu quà tặng | Hình thức, hóa đơn, giao đúng ngày |\n| Quà mang về quê hay ra nước ngoài | Đặc sản khác | Mua tại sân bay | Nhẹ, để được lâu |\n\n> [!EXAMPLE] Ví dụ 2: Hai giá, hai đối thủ\n> Khi ăn vặt, khách so gói 89.000 đồng với ly trà sữa 45.000 đồng và thấy đắt. Khi làm quà, khách so hộp 249.000 đồng với hộp hạt 350.000 đồng và thấy rẻ.\n>\n> **Rút ra:** đắt hay rẻ tùy vào món khách đặt cạnh. Vị Vườn làm thêm gói nhỏ 80 gam cho dịp ăn vặt thay vì giảm giá gói lớn.\n\n> [!WARNING] Lời nói vượt quá chứng cứ\n> \"Không đường\" khi nhãn ghi có đường, hoặc \"tốt cho người tiểu đường\" khi không có hồ sơ, là thông tin sai lệch. Người bán, người phát trực tiếp và cả người làm tiếp thị liên kết đều có thể chịu trách nhiệm (xem Bài 6.4).\n\n> Nguồn: tổng hợp của ban biên tập; số liệu Vị Vườn là hư cấu.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i01_keywords",
      "moduleId": "mcs_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Khách gõ gì vào ô tìm kiếm?",
      "summary": "Tìm từ khóa mô tả sản phẩm, chấm điểm từ khóa và viết tên sản phẩm.",
      "externalUrl": "https://www.youtube.com/watch?v=HFpZ8nMtAyI",
      "contentText": "> Câu hỏi của bài: **Từ khóa có nhiều người tìm nhất có phải là từ khóa tốt nhất cho một cửa hàng nhỏ?**\n\nHọc xong bài này, bạn lập một bảng từ khóa, chọn từ khóa đáng làm và viết tên sản phẩm mà người lẫn máy đều hiểu *(CLO2, CLO3)*.\n\n**Từ khóa** là chữ khách dùng khi tìm món họ cần. Nó thường khác chữ người bán hay dùng: xưởng gọi \"xoài sấy dẻo loại một\", khách gõ \"xoài sấy dẻo ít đường\". Hãy viết bằng chữ của khách.\n\n## 1. Bốn nơi lấy từ khóa\n\n1. **Ô tìm kiếm của sàn và Google:** gõ chữ đầu, ghi lại các gợi ý hiện ra.\n2. **Đánh giá và câu hỏi của khách:** xem họ gọi sản phẩm bằng chữ gì.\n3. **Google Trends:** so hai cách gọi và xem từ nào tăng theo mùa.\n4. **Công cụ của kênh:** trung tâm người bán, Google Keyword Planner, Google Search Console.\n\n## 2. Ba nhóm từ khóa\n\n| Nhóm | Ví dụ | Khách đang ở đâu |\n| :--- | :--- | :--- |\n| Chung | xoài sấy | Mới xem qua |\n| Cụ thể | xoài sấy dẻo ít đường 200g | Gần mua |\n| Theo dịp | quà tết trái cây sấy | Có hạn chót phải mua |\n\n> [!EXAMPLE] Ví dụ 1: Chấm điểm ba từ khóa\n> Bảng luyện tập (số hư cấu): \"xoài sấy\" có 9.000 lượt tìm một tháng và 45.000 sản phẩm; \"xoài sấy dẻo ít đường\" có 1.200 lượt và 1.500 sản phẩm; \"quà tết trái cây sấy\" có 3.000 lượt và 5.000 sản phẩm.\n>\n> **Chia lượt tìm cho số sản phẩm:** 0,2; 0,8; 0,6.\n>\n> **Rút ra:** cửa hàng nhỏ dùng từ thứ hai cho gói xoài và từ thứ ba cho hộp quà. Từ chung vẫn có mặt trong tên, nhưng đừng dồn tiền quảng cáo vào đó.\n\n## 3. Viết tên và mô tả\n\nCông thức dễ nhớ: **loại hàng + đặc điểm khách tìm + quy cách + thương hiệu**. Ví dụ: \"Xoài sấy dẻo ít đường, túi 200g khóa kéo, Vị Vườn\". Hai dòng đầu của phần mô tả trả lời ba câu: đây là gì, dành cho ai, vì sao đáng mua. Thành phần và hạn dùng đặt ngay sau đó.\n\n> [!EXAMPLE] Ví dụ 2: Sửa một cái tên\n> **Trước:** \"HOT HOT!!! Siêu phẩm xoài VIP rẻ nhất, xoài xoài sấy xoài dẻo\".\n>\n> **Sau:** \"Xoài sấy dẻo ít đường Vị Vườn, túi khóa kéo 200g, làm quà\".\n>\n> **Vì sao:** bỏ lời khoe không chứng minh được (\"rẻ nhất\"), bỏ lặp từ, thêm quy cách và dịp dùng.\n\n> [!TIP] Dùng AI để mở rộng, dùng số để chọn\n> Bạn có thể nhờ AI liệt kê 30 cách gọi một sản phẩm. Sau đó gõ từng cách vào ô tìm kiếm thật, bỏ những cách không ai dùng. AI không biết lượt tìm của tháng này.\n\n> Nguồn: [Google Trends (công cụ)](https://trends.google.com/); bảng từ khóa là số hư cấu để luyện tập.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i01_persona",
      "moduleId": "mcs_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.4: Vẽ chân dung người mua, không vẽ người trong mơ",
      "summary": "Lập chân dung khách hàng từ dữ liệu, tách người mua, người dùng và người trả tiền.",
      "externalUrl": "https://www.youtube.com/watch?v=1qxJ8U3ffCA",
      "contentText": "> Câu hỏi của bài: **\"Khách của tôi là nữ, 18 đến 45 tuổi, thích ăn ngon.\" Câu này giúp gì cho người viết quảng cáo?**\n\nHọc xong bài này, bạn viết một chân dung khách hàng dựa trên dữ liệu và biết chân dung đó dẫn tới quyết định nào *(CLO2, CLO4)*.\n\nCâu ở đầu bài gần như vô ích: nó đúng với hàng triệu người và không gợi ý phải viết gì. **Chân dung khách hàng** (persona) là bản mô tả một nhóm khách điển hình, gồm việc họ cần làm, nơi họ tìm, điều khiến họ do dự và lý do họ mua lại.\n\n## 1. Lấy dữ liệu ở đâu?\n\n- **Đơn hàng cũ:** món nào, mấy gói, giờ nào, mua lại sau bao lâu.\n- **Tin nhắn:** ba câu hỏi được hỏi nhiều nhất trước khi mua.\n- **Nói chuyện với 5 đến 8 khách:** hỏi về lần mua gần nhất, đừng hỏi \"chị có thích không\".\n\n## 2. Ba chân dung của Vị Vườn\n\n| | Người ăn vặt văn phòng | Người mua quà Tết cho công ty | Khách phương xa |\n| :--- | :--- | :--- | :--- |\n| Việc cần làm | Có món nhấm nháp lúc 3 giờ chiều | 80 phần quà đẹp, đúng ngày, có hóa đơn | Quà nhẹ, để được lâu |\n| Tìm ở đâu | TikTok, Shopee | Google, người quen giới thiệu, Zalo | Google Maps, cửa hàng |\n| Do dự vì | Sợ quá ngọt, phí giao cao | Sợ giao trễ, hàng không đều | Không biết chỗ nào thật |\n| Đơn điển hình | 2 gói, 178.000 đồng | 80 hộp, khoảng 20 triệu đồng | 4 gói, 356.000 đồng |\n\nChú ý cột giữa: **người mua** là nhân viên hành chính, **người duyệt tiền** là giám đốc, **người dùng** là khách của công ty. Ba người quan tâm ba điều khác nhau, nên một tờ báo giá phải trả lời cả ba.\n\n> [!EXAMPLE] Ví dụ 1: Từ chân dung đến quyết định\n> **Dữ liệu:** trong 200 tin nhắn trước khi mua, 70 tin hỏi \"có ngọt lắm không\", 48 tin hỏi phí giao.\n>\n> **Tính:** 70 / 200 = 35%; 48 / 200 = 24%.\n>\n> **Quyết định:** ảnh thứ hai của sản phẩm trở thành thang độ ngọt; dòng đầu mô tả ghi mức mua được miễn phí giao. Hai việc này trả lời trước 59% số tin nhắn.\n\n> [!EXAMPLE] Ví dụ 2: Khi chân dung sai\n> Vị Vườn từng tin khách Zalo là \"mẹ bỉm sữa\". Xem lại đơn, 60% đơn Zalo là khách cũ của cửa hàng đặt lại, giao về văn phòng.\n>\n> **Rút ra:** ngừng quảng cáo theo chân dung tưởng tượng, đổi sang tin nhắc mua lại cho người đã đồng ý nhận tin.\n\n> [!WARNING] Chân dung không phải là khuôn đóng người\n> Đừng suy ra sở thích từ giới tính hay quê quán, và đừng ghi thông tin nhạy cảm như sức khỏe, tôn giáo vào hồ sơ khách. Chân dung mô tả **việc cần làm và hoàn cảnh mua**. Xem lại nó ba tháng một lần.\n\n> Nguồn: tổng hợp của ban biên tập; số liệu Vị Vườn là hư cấu.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i01_model",
      "moduleId": "mcs_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.5: Tự làm, nhập về hay bán giúp?",
      "summary": "So sánh các mô hình bán hàng và chọn mô hình hợp với vốn, sức và rủi ro.",
      "externalUrl": "https://www.youtube.com/watch?v=gl4Iy-Ag5XE",
      "contentText": "> Câu hỏi của bài: **Một sinh viên có 10 triệu đồng muốn bán hàng online. Bạn ấy nên nhập hàng, làm người bán lại không giữ kho, hay làm tiếp thị liên kết?**\n\nHọc xong bài này, bạn so sánh sáu mô hình bán hàng theo vốn, lợi nhuận, quyền kiểm soát và rủi ro *(CLO1, CLO3, CLO4)*.\n\n## 1. Sáu mô hình thường gặp\n\n| Mô hình | Vốn | Ai chịu rủi ro tồn kho | Kiểm soát chất lượng, dữ liệu |\n| :--- | :--- | :--- | :--- |\n| Tự sản xuất, bán thẳng (D2C) | Cao | Mình | Cao |\n| Nhập sỉ, bán lẻ | Vừa | Mình | Vừa |\n| Ký gửi | Thấp | Chủ hàng | Vừa |\n| Bán hộ, nhà cung cấp giao (dropshipping) | Thấp | Nhà cung cấp | Thấp |\n| Tiếp thị liên kết | Rất thấp | Người bán | Thấp |\n| Bán sỉ cho đại lý, siêu thị (B2B) | Cao | Thỏa thuận | Vừa |\n\nVị Vườn đang dùng ba mô hình cùng lúc: tự làm và bán thẳng, bán sỉ cho vài cửa hàng quà, và trả hoa hồng cho người làm tiếp thị liên kết. Đa kênh thường đi cùng **đa mô hình**, nên giá phải có trật tự: giá bán lẻ không được thấp hơn giá mà đại lý phải bán.\n\n> [!EXAMPLE] Ví dụ 1: Bán sỉ có phải lúc nào cũng lãi ít hơn?\n> **Bán sỉ:** giá 62.000 đồng một gói, giá vốn 42.000, đóng thùng 1.000. Còn lại 19.000 đồng mỗi gói.\n>\n> **Bán lẻ một gói trên sàn:** giá 89.000 đồng nhưng sau giá vốn, đóng gói, phí sàn, thuế và quảng cáo còn 15.525 đồng (cách tính ở Bài 4.5).\n>\n> **Rút ra:** giá bán cao chưa chắc lãi cao. Bù lại, bán lẻ cho Vị Vườn dữ liệu khách và cơ hội bán lần hai.\n\n## 2. Bốn câu hỏi để chọn\n\n1. **Mất tối đa bao nhiêu** mà vẫn ngủ ngon?\n2. **Mỗi tuần có mấy giờ** cho việc trả lời khách và đóng gói?\n3. **Có gì khác biệt** để khách mua của mình mà không mua của người khác?\n4. **Khi hàng lỗi, ai xử lý** và trong bao lâu?\n\n> [!EXAMPLE] Ví dụ 2: Sinh viên có 10 triệu đồng\n> **Phương án nhập hàng:** 100 gói giá sỉ 62.000 đồng là 6,2 triệu, bán 85.000 đồng ở ký túc xá và chợ phiên. Bán hết thì lãi gộp 2,3 triệu; bán được 60 gói thì thu 5,1 triệu, còn giữ 40 gói.\n>\n> **Phương án liên kết:** không mất vốn; với hoa hồng 10%, muốn có 2,3 triệu phải đem về 23 triệu doanh thu.\n>\n> **Rút ra:** hợp lý là thử liên kết một tháng để biết khách thích gì, rồi mới nhập ít hàng.\n\n> [!WARNING] Ba dấu hiệu nên tránh xa\n> Bắt mua một lượng hàng lớn trước khi được bán; bắt đặt cọc hay đóng phí đào tạo; thu nhập chủ yếu đến từ việc rủ thêm người. Đó không phải là bán hàng.\n\n> Nguồn: [CareerLink, nhân viên kinh doanh thương mại điện tử, 2026](https://www.careerlink.vn/cam-nang-viec-lam/tu-van-nghe-nghiep/nhan-vien-kinh-doanh-thuong-mai-dien-tu); số liệu Vị Vườn là hư cấu.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Một cửa hàng thu 240 triệu đồng một tháng, trong đó 180 triệu từ một sàn. Tính tỷ trọng của sàn đó và nêu một việc nên làm.\n2. Viết lợi ích (theo khung FAB) cho tính năng \"gói nhỏ 80 gam\" với người ăn vặt văn phòng.\n3. Từ khóa A có 600 lượt tìm và 400 sản phẩm; từ khóa B có 8.000 lượt tìm và 20.000 sản phẩm. Cửa hàng mới nên thử từ nào trước?\n\n> [!NOTE] Đáp án\n> Câu 1: 180 / 240 = 75%; nên mở một kênh giữ khách quen để giảm phụ thuộc. Câu 2: ăn hết trong một lần nghỉ, không lo để dở, giá mỗi lần mua nhẹ hơn. Câu 3: A có tỷ lệ 1,5, B có 0,4, nên thử A trước rồi kiểm tra xem người tìm A có đúng là khách của mình không.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i01_fc",
      "moduleId": "mcs_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Khởi đầu bán đa kênh (8 thẻ)",
      "summary": "Đa kênh, FAB, thay thế, từ khóa, chân dung và mô hình bán hàng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mcs_fc01_1",
            "front": "Bán hàng đa phương tiện (đa kênh)",
            "back": "Bán cùng nhóm sản phẩm qua nhiều kênh: cửa hàng, website, mạng xã hội, sàn, người bán lại"
          },
          {
            "id": "mcs_fc01_2",
            "front": "Khung FAB",
            "back": "Tính năng, ưu điểm, lợi ích"
          },
          {
            "id": "mcs_fc01_3",
            "front": "Sản phẩm thay thế",
            "back": "Món khác đáp ứng cùng nhu cầu; thay đổi theo dịp mua"
          },
          {
            "id": "mcs_fc01_4",
            "front": "Từ khóa cụ thể",
            "back": "Ít người tìm hơn nhưng khách gần mua hơn và ít cạnh tranh hơn"
          },
          {
            "id": "mcs_fc01_5",
            "front": "Công thức tên sản phẩm",
            "back": "Loại hàng + đặc điểm khách tìm + quy cách + thương hiệu"
          },
          {
            "id": "mcs_fc01_6",
            "front": "Chân dung khách hàng (persona)",
            "back": "Mô tả nhóm khách điển hình: việc cần làm, nơi tìm, điều do dự, lý do mua lại"
          },
          {
            "id": "mcs_fc01_7",
            "front": "Bán hộ không giữ kho (dropshipping)",
            "back": "Nhà cung cấp giữ hàng và giao; người bán ít vốn nhưng ít kiểm soát chất lượng"
          },
          {
            "id": "mcs_fc01_8",
            "front": "D2C",
            "back": "Tự sản xuất và bán thẳng cho người dùng"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i01_quiz",
      "moduleId": "mcs_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Khởi đầu bán đa kênh (8 câu • 13 phút)",
      "summary": "Kiểm tra khái niệm, FAB, từ khóa, chân dung và mô hình bán hàng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 13,
        "questions": [
          {
            "id": "mcs_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong khóa này, \"bán hàng đa phương tiện\" có nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Quảng cáo bằng video và hình ảnh"
              },
              {
                "id": "b",
                "text": "Bán nhiều loại sản phẩm ở một cửa hàng"
              },
              {
                "id": "c",
                "text": "Bán cùng nhóm sản phẩm qua nhiều kênh"
              },
              {
                "id": "d",
                "text": "Bán hàng cho nhiều nước"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đề cương dùng chữ này cho cụm multichannel: nhiều kênh bán cho cùng nhóm sản phẩm.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mcs_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong khung FAB, \"bạn ăn dần cả tuần mà không vương ra túi xách\" là phần nào?",
            "options": [
              {
                "id": "a",
                "text": "Lợi ích"
              },
              {
                "id": "b",
                "text": "Tính năng"
              },
              {
                "id": "c",
                "text": "Ưu điểm"
              },
              {
                "id": "d",
                "text": "Giá"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lợi ích là điều khách nhận được trong đời sống của họ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mcs_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Khách mua hộp trái cây sấy làm quà cho đối tác. Sản phẩm thay thế gần nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Ly trà sữa"
              },
              {
                "id": "b",
                "text": "Hộp hạt hoặc hộp bánh cùng tầm giá"
              },
              {
                "id": "c",
                "text": "Một ký xoài tươi"
              },
              {
                "id": "d",
                "text": "Gói xoài sấy 80 gam"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Cùng dịp biếu tặng, khách so hình thức, hóa đơn và ngày giao của các hộp quà.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mcs_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao cửa hàng nhỏ thường chọn từ khóa cụ thể?",
            "options": [
              {
                "id": "a",
                "text": "Vì có nhiều người tìm nhất"
              },
              {
                "id": "b",
                "text": "Vì sàn bắt buộc"
              },
              {
                "id": "c",
                "text": "Vì không cần mô tả sản phẩm nữa"
              },
              {
                "id": "d",
                "text": "Vì người tìm gần mua hơn và ít cạnh tranh hơn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Lượt tìm ít hơn, nhưng tỷ lệ lượt tìm trên số sản phẩm và khả năng mua thường tốt hơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mcs_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là chân dung khách hàng dùng được?",
            "options": [
              {
                "id": "a",
                "text": "Nữ, 18 đến 45 tuổi, thích ăn ngon"
              },
              {
                "id": "b",
                "text": "Tất cả những ai có điện thoại"
              },
              {
                "id": "c",
                "text": "Người giàu, dễ tính"
              },
              {
                "id": "d",
                "text": "Nhân viên hành chính cần 80 phần quà trước Tết, sợ giao trễ, cần hóa đơn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nó nêu việc cần làm, hạn chót và điều gây do dự, nên dẫn thẳng tới nội dung báo giá.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mcs_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Mô hình nào để người bán ít kiểm soát chất lượng nhất nhưng gần như không cần vốn hàng?",
            "options": [
              {
                "id": "a",
                "text": "Tự sản xuất, bán thẳng"
              },
              {
                "id": "b",
                "text": "Nhập sỉ, bán lẻ"
              },
              {
                "id": "c",
                "text": "Bán hộ, nhà cung cấp giao"
              },
              {
                "id": "d",
                "text": "Mở cửa hàng riêng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hàng nằm ở nhà cung cấp, người bán thường không thấy món hàng trước khi khách nhận.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mcs_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Shopee chiếm 90 triệu trong 300 triệu đồng doanh thu tháng. Kênh này ngừng 10 ngày (tháng 30 ngày) và không khách nào chuyển kênh. Mất bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "30 triệu đồng"
              },
              {
                "id": "b",
                "text": "100 triệu đồng"
              },
              {
                "id": "c",
                "text": "90 triệu đồng"
              },
              {
                "id": "d",
                "text": "9 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "90 × 10 / 30 = 30 triệu; các kênh khác vẫn bán bình thường.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mcs_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Từ khóa X: 2.000 lượt tìm, 8.000 sản phẩm. Từ khóa Y: 900 lượt tìm, 1.000 sản phẩm. So tỷ lệ lượt tìm trên sản phẩm, câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "X tốt hơn vì 0,9"
              },
              {
                "id": "b",
                "text": "Y tốt hơn: 0,9 so với 0,25"
              },
              {
                "id": "c",
                "text": "Hai từ bằng nhau"
              },
              {
                "id": "d",
                "text": "X tốt hơn vì nhiều lượt tìm hơn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "X: 2.000 / 8.000 = 0,25. Y: 900 / 1.000 = 0,9. Y còn chỗ hơn cho người mới, nếu đúng khách của mình.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 13,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i02_rivals",
      "moduleId": "mcs_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Đi chợ xem đối thủ, có ghi chép",
      "summary": "Tìm đối thủ trực tiếp, gián tiếp, lập bảng so sánh và rút ra khoảng trống.",
      "externalUrl": "https://www.youtube.com/watch?v=uwuFzDjkHZE",
      "contentText": "> Câu hỏi của bài: **Biết đối thủ bán rẻ hơn 5.000 đồng thì mình nên làm gì tiếp theo?**\n\nHọc xong bài này, bạn lập bảng đối thủ từ thông tin công khai và rút ra một khoảng trống có thể khai thác *(CLO2, CLO4)*.\n\n## 1. Ba vòng đối thủ\n\n- **Trực tiếp:** bán cùng loại hàng cho cùng nhóm khách. Hãy chọn 5 gian hàng xoài sấy xuất hiện đầu khi tìm từ khóa của bạn.\n- **Gián tiếp:** hàng khác, cùng nhu cầu; bạn đã liệt kê ở Bài 1.2.\n- **Tương lai:** nhà cung cấp hoặc chuỗi lớn có thể tự mở gian hàng.\n\n## 2. Bảng so sánh tám cột\n\nGhi ngày xem, vì giá trên sàn đổi từng giờ. Bảng dưới là số hư cấu để luyện tập.\n\n| Gian hàng | Giá 200g | Phí giao | Đã bán/tháng | Sao | Trả lời chat | Điểm mạnh | Khách chê |\n| :--- | ---: | ---: | ---: | :---: | :---: | :--- | :--- |\n| A | 84.000 | 0 | 1.900 | 4,8 | 3 phút | Giao nhanh | Quá ngọt |\n| B | 79.000 | 18.000 | 1.200 | 4,6 | 2 giờ | Rẻ | Miếng nhỏ, túi rách |\n| C | 115.000 | 0 | 600 | 4,9 | 10 phút | Hộp đẹp | Giá cao |\n| Vị Vườn | 89.000 | 15.000 | 560 | 4,8 | 40 phút | Ít đường | Trả lời chậm |\n\n> [!EXAMPLE] Ví dụ 1: So đúng giá khách phải trả\n> **Một gói, tính cả phí giao:** A: 84.000; B: 79.000 + 18.000 = 97.000; Vị Vườn: 89.000 + 15.000 = 104.000 đồng.\n>\n> **Rút ra:** Vị Vườn không thua vì giá gói xoài mà vì phí giao và tốc độ trả lời. Giảm giá 5.000 đồng sẽ không chữa được hai việc này; bán combo 2 gói miễn phí giao thì có.\n\n## 3. Đọc đánh giá để tìm khoảng trống\n\nĐọc 30 đánh giá 1 đến 3 sao của ba gian hàng đầu, xếp vào các nhóm: vị, bao bì, giao hàng, tư vấn. Nhóm nào lặp lại nhiều nhất ở đối thủ mà bạn làm tốt được thì đó là khoảng trống.\n\n> [!EXAMPLE] Ví dụ 2: Ba mươi đánh giá thấp\n> **Kết quả đếm:** vị quá ngọt 12, bao bì rách 9, giao trễ 6, tư vấn sai 3. Tổng 30.\n>\n> **Tỷ lệ:** 40%, 30%, 20%, 10%.\n>\n> **Rút ra:** \"ít đường\" và \"túi dày\" là hai lời hứa đáng đặt ở ảnh đầu tiên, vì 70% lời chê của đối thủ nằm ở đó.\n\n> [!WARNING] Tìm hiểu đối thủ có giới hạn\n> Được: xem trang công khai, mua thử một gói, đọc đánh giá. Không được: đặt đơn ảo để phá, viết đánh giá giả, chép ảnh và bài của họ, dùng công cụ quét số điện thoại khách. Những việc sau vừa trái quy tắc của sàn vừa có thể trái luật.\n\n> Nguồn: tổng hợp của ban biên tập; bảng đối thủ là số hư cấu.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i02_channels",
      "moduleId": "mcs_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Khách của mình đang ở kênh nào?",
      "summary": "Bản đồ kênh bán ở Việt Nam và cách tìm website, nhóm, trang liên quan đến sản phẩm.",
      "externalUrl": "https://www.youtube.com/watch?v=0MXc9fh5MfU",
      "contentText": "> Câu hỏi của bài: **Shopee và TikTok Shop chiếm gần hết doanh số trên sàn. Vậy có cần nhìn tới kênh nào khác không?**\n\nHọc xong bài này, bạn đọc số liệu thị phần mà không nhầm nguồn và lập danh sách 20 điểm khách có mặt *(CLO2, CLO3)*.\n\n## 1. Các sàn đang ở đâu?\n\nNửa đầu năm 2026, YouNet ECI ước tính tổng giá trị hàng bán trên bốn sàn:\n\n| Sàn | Nghìn tỷ đồng | Tỷ trọng | So với cùng kỳ |\n| :--- | ---: | ---: | ---: |\n| Shopee | 144,3 | 54,5% | +15% |\n| TikTok Shop | 115,0 | 43,4% | +27% |\n| Lazada | 4,4 | 1,7% | -23% |\n| Tiki | 1,1 | 0,4% | +33% |\n\nMột nguồn khác, Metric, dùng cách đo khác và cho biết quý 3 năm 2026 khoảng cách thị phần giữa hai sàn đầu chỉ còn **1,7 điểm phần trăm**, trong khi một năm trước là 14,3 điểm. Hai nguồn đều cho thấy TikTok Shop đuổi rất nhanh, nhưng **không được cộng hay nối số của nguồn này với nguồn kia**.\n\n> [!EXAMPLE] Ví dụ 1: Ngành hàng nói khác tổng thể\n> Theo Metric, quý 3 năm 2026 TikTok Shop dẫn đầu thời trang nam với 68,1% doanh số, còn Shopee dẫn đầu điện thoại, máy tính bảng với 72,1%. Nhóm bách hóa, thực phẩm thì hai sàn gần ngang nhau.\n>\n> **Rút ra:** hãy tra thị phần của ngành mình, đừng dùng thị phần chung để chọn sàn.\n\n## 2. Kênh ngoài sàn\n\nKhảo sát của VECOM công bố năm 2026 cho thấy 87% người mua trực tuyến dùng sàn và 96% thường đặt bằng điện thoại. Nhưng lý do lớn nhất để không mua online là **mua ở cửa hàng tiện hơn**. Đừng bỏ quên:\n\n- **Tìm kiếm và bản đồ:** Google, Google Maps, nơi người mua quà và khách du lịch bắt đầu.\n- **Cộng đồng:** nhóm Facebook, Zalo của tòa nhà, hội phụ huynh, hội đồng hương.\n- **Bán qua người khác:** quán cà phê, cửa hàng quà, siêu thị mini, khách sạn nhỏ.\n\n## 3. Tìm 20 điểm liên quan trong một buổi chiều\n\n1. Gõ từ khóa kèm chữ **\"review\"**, **\"mua ở đâu\"**, **\"quà tặng công ty\"** trên Google; ghi 10 trang đầu là bán hàng, báo hay diễn đàn.\n2. Trên mạng xã hội, tìm nhóm có bài mới trong 7 ngày và cho phép đăng bán.\n3. Trên Google Maps, tìm cửa hàng quà trong bán kính 3 km và đọc đánh giá.\n4. Chấm mỗi điểm từ 1 đến 5 theo ba câu: đúng khách không, còn hoạt động không, có cho bán không.\n\n> [!EXAMPLE] Ví dụ 2: Chấm điểm ba nhóm\n> Nhóm \"Dân văn phòng quận 1\": khách 5, hoạt động 4, cho bán 2, tổng 11. Nhóm \"Chợ đêm online\": 2, 5, 5, tổng 12. Nhóm \"Hội quà tặng doanh nghiệp\": 5, 3, 5, tổng 13.\n>\n> **Rút ra:** nhóm thứ ba đáng làm trước mùa Tết. Nhóm thứ hai đông nhưng sai khách, nên điểm tổng gần nhau vẫn phải nhìn cột \"đúng khách\".\n\n> [!TIP] Xin phép trước khi đăng\n> Nhắn quản trị viên, giới thiệu ngắn và hỏi quy định. Một bài được phép ở nhóm đúng khách hơn mười bài bị xóa.\n\n> Nguồn: [SHS, báo cáo ngành thương mại điện tử, tháng 9 năm 2026](https://s3-storage.shs.com.vn/shs-website/Bao_cao_nganh_TMDT_thang_9_2026_5678be1e06.pdf); [Người Quan Sát, số liệu Metric quý 3 năm 2026](https://nguoiquansat.vn/hon-56-000-gian-hang-hut-khoi-cuoc-choi-thuong-mai-dien-tu-chi-sau-3-thang-324893.html); [Đại biểu Nhân dân, khảo sát của VECOM 2026](https://daibieunhandan.vn/90-nguoi-tieu-dung-viet-mua-sam-truc-tuyen-10418563.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i02_market",
      "moduleId": "mcs_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Thị trường lớn bao nhiêu, và đang đổi ra sao?",
      "summary": "Đọc số liệu ngành, tách tăng trưởng, ước lượng dung lượng và chỉ số mùa vụ.",
      "externalUrl": "https://www.youtube.com/watch?v=Vn-E34rWHmc",
      "contentText": "> Câu hỏi của bài: **Doanh số trên sàn tăng 44%, vậy vì sao trong một quý lại có thêm 56.000 gian hàng không còn bán được đơn nào?**\n\nHọc xong bài này, bạn tách tăng trưởng thành phần do số lượng và phần do giá, rồi ước lượng dung lượng cho cửa hàng của mình *(CLO2, CLO4)*.\n\n## 1. Đọc con số 442.000 tỷ\n\nTheo Metric, chín tháng đầu năm 2026 người Việt mua khoảng **442.000 tỷ đồng** hàng trên bốn sàn, tăng **44,47%** so với cùng kỳ. Số sản phẩm bán ra là 3,28 tỷ, chỉ tăng **12,46%**.\n\n> [!EXAMPLE] Ví dụ 1: Tăng do bán nhiều hơn hay do giá cao hơn?\n> **Công thức:** doanh số = số lượng × giá trung bình, nên 1,4447 = 1,1246 × hệ số giá.\n>\n> **Hệ số giá:** 1,4447 / 1,1246 = 1,285, tức giá trung bình mỗi sản phẩm tăng khoảng 28,5%.\n>\n> **Giá trung bình:** 442.000 / 3,28 = khoảng 134.800 đồng một sản phẩm.\n>\n> **Rút ra:** phần lớn tăng trưởng đến từ món hàng đắt hơn, không phải từ nhiều món hơn. Cửa hàng chỉ biết giảm giá đang đi ngược dòng.\n\nCũng nguồn này, quý 3 năm 2026 có khoảng 470.300 gian hàng phát sinh đơn, **giảm 56.209** so với quý trước. Gian hàng chính hãng chỉ chiếm 3,54% số gian hàng nhưng đem về 36,8% doanh số trên hai sàn lớn. Nhóm bách hóa, thực phẩm tăng 80,6%. Nói gọn: chiếc bánh to hơn, số người được chia ít hơn, và khách trả thêm cho nơi họ tin.\n\n## 2. Ước lượng dung lượng từ dưới lên\n\nCon số cả nước không trả lời câu \"tôi bán được bao nhiêu\". Hãy đi từ khách: **số hộ × tỷ lệ mua × số lần mua mỗi năm × giá trị mỗi lần**.\n\n> [!EXAMPLE] Ví dụ 2: Dung lượng trái cây sấy trong vùng giao nhanh\n> **Giả định:** 500.000 hộ, 20% có mua, 3 lần một năm, 150.000 đồng mỗi lần.\n>\n> **Dung lượng:** 500.000 × 20% × 3 × 150.000 = 45.000 triệu đồng một năm.\n>\n> **Phần với tới được:** nếu giành 4% thì được 1.800 triệu, tức 150 triệu mỗi tháng.\n>\n> **Rút ra:** hãy ghi rõ từng giả định và làm lại với tỷ lệ mua 10% và 30%. Nếu kết luận đổi hẳn, đó chính là con số cần đi khảo sát.\n\n## 3. Biến động: mùa vụ và cú sốc\n\n**Chỉ số mùa vụ** = doanh thu của tháng / doanh thu trung bình tháng. Vị Vườn trung bình 400 triệu; tháng trước Tết được 640 triệu, nên chỉ số là 1,6. Tháng sau Tết 240 triệu, chỉ số 0,6. Nhờ vậy, chị Vy không vui quá sớm khi doanh thu tăng trước Tết và không hoảng khi giảm sau đó.\n\nNgoài mùa vụ còn có cú sốc: sàn tăng phí, luật mới, tin xấu về một ngành hàng. Báo cáo của SHS ghi nhận doanh số thực phẩm chức năng giảm 22% sau các vụ hàng giả lớn năm 2025. Mỗi quý hãy viết ba cú sốc có thể xảy ra và việc sẽ làm nếu nó đến.\n\n> [!WARNING] Ba lỗi khi trích số liệu ngành\n> Không ghi thời gian; trộn số của hai nơi đo khác nhau; dùng số dự báo như số đã xảy ra. Mỗi con số cần đủ bốn thứ: **ai đo, đo cái gì, kỳ nào, công bố ngày nào**.\n\n> Nguồn: [Người Quan Sát, số liệu Metric quý 3 năm 2026](https://nguoiquansat.vn/hon-56-000-gian-hang-hut-khoi-cuoc-choi-thuong-mai-dien-tu-chi-sau-3-thang-324893.html); [Việt Báo, người tiêu dùng chi nhiều hơn cho mỗi đơn hàng, 2026](https://vietbao.vn/thuong-mai-dien-tu-doi-nhip-nguoi-tieu-dung-chi-nhieu-hon-cho-moi-don-hang-613864.html); [SHS, báo cáo ngành thương mại điện tử, tháng 9 năm 2026](https://s3-storage.shs.com.vn/shs-website/Bao_cao_nganh_TMDT_thang_9_2026_5678be1e06.pdf)",
      "config": {},
      "estimatedMinutes": 34,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i02_survey",
      "moduleId": "mcs_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.4: Hỏi 100 người hay hỏi đúng người?",
      "summary": "Thiết kế khảo sát trực tuyến: mục tiêu, câu hỏi, cỡ mẫu, sai lệch và cách đọc kết quả.",
      "externalUrl": "https://www.youtube.com/watch?v=TGxbvP4bmdM",
      "contentText": "> Câu hỏi của bài: **Bạn gửi biểu mẫu cho 300 bạn bè, 95% nói \"sẽ mua\". Vì sao mở bán lại chỉ được 6 đơn?**\n\nHọc xong bài này, bạn viết được bảng hỏi dưới 10 câu, tính cỡ mẫu và chỉ ra ít nhất hai sai lệch *(CLO2, CLO3)*.\n\n## 1. Bắt đầu từ quyết định, không từ câu hỏi\n\nViết trước câu này: \"Nếu kết quả là A tôi sẽ làm X, nếu là B tôi sẽ làm Y.\" Không viết được thì chưa cần khảo sát. Ví dụ của Vị Vườn: \"Nếu trên 40% người mua quà cần hóa đơn công ty, ta mở kênh bán cho doanh nghiệp; nếu dưới 15%, ta chỉ làm hộp quà cho cá nhân.\"\n\n## 2. Sửa câu hỏi hỏng\n\n| Câu hỏng | Lỗi | Câu sửa |\n| :--- | :--- | :--- |\n| Bạn có thích xoài sấy ngon của chúng tôi không? | Dẫn dắt | Lần gần nhất bạn mua trái cây sấy là khi nào? |\n| Bạn thấy giá và giao hàng thế nào? | Hỏi hai việc | Tách thành hai câu, mỗi câu thang 1 đến 5 |\n| Bạn có sẵn sàng mua hộp quà 249.000 đồng? | Hỏi giả định | Tết vừa rồi bạn chi bao nhiêu cho mỗi phần quà? |\n| Thu nhập của bạn là bao nhiêu? | Nhạy cảm, không cần | Bỏ, hoặc hỏi khoảng chi cho quà |\n\n## 3. Bao nhiêu người là đủ?\n\nKhi ước lượng một tỷ lệ với độ tin cậy 95%, công thức hay dùng là **n = 1,96² × 0,25 / e²**, trong đó e là sai số chấp nhận.\n\n> [!EXAMPLE] Ví dụ 1: Cỡ mẫu và số lời mời\n> **Sai số 5%:** n = 1,96² × 0,25 / 0,05² = 384,2, lấy 385 người.\n>\n> **Sai số 10%:** 96,04, lấy 97 người.\n>\n> **Số lời mời:** nếu 8% người nhận trả lời thì cần 385 / 0,08 = khoảng 4.813 lời mời.\n>\n> **Rút ra:** bài tập nhóm có thể dùng 97 phiếu và nói thẳng sai số là 10%. Công thức này giả định chọn ngẫu nhiên; gửi cho bạn bè thì không ngẫu nhiên, dù có 1.000 phiếu.\n\n**Sai lệch hay gặp:** chỉ hỏi người quen (chọn mẫu tiện lợi); chỉ người rất hài lòng hoặc rất giận mới trả lời; người ta trả lời cho đẹp lòng người hỏi. Cách giảm: hỏi hành vi đã xảy ra, cho trả lời ẩn danh, mời từ nhiều nguồn.\n\n> [!EXAMPLE] Ví dụ 2: Vì sao 95% \"sẽ mua\" chỉ thành 6 đơn\n> **Tính:** 300 × 95% = 285 người nói sẽ mua; 6 / 285 = khoảng 2,1% thật sự mua.\n>\n> **Cách hỏi tốt hơn:** mở nhận đặt trước với tiền cọc nhỏ, hoặc đo số người bấm nút \"đặt mua\" ở trang thử. Tiền và cú bấm thật thà hơn lời khen.\n\n> [!TIP] Ba dòng phải có ở đầu biểu mẫu\n> Khảo sát để làm gì và ai thực hiện; mất bao nhiêu phút; dữ liệu được giữ thế nào, khi nào xóa. Chỉ xin số điện thoại khi thật cần và để ô đồng ý riêng, **không đánh dấu sẵn**.\n\n> Nguồn: [Báo Văn Hóa, dùng số điện thoại khách hàng để quảng cáo, 2026](https://baovanhoa.vn/dung-so-dien-thoai-khach-hang-de-quang-cao-co-the-vi-pham-phap-luat-doanh-nghiep-can-luu-y-gi.html); công thức cỡ mẫu là kiến thức thống kê phổ thông.",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i02_journey",
      "moduleId": "mcs_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.5: Bảy điểm chạm trước một cú bấm \"đặt hàng\"",
      "summary": "Lý thuyết hành vi mua sắm trực tuyến và bản đồ hành trình khách hàng.",
      "externalUrl": "https://www.youtube.com/watch?v=Iwhicy9aPUw",
      "contentText": "> Câu hỏi của bài: **Khách bỏ món vào giỏ rồi biến mất. Họ đổi ý, hay có điều gì đó chặn họ lại?**\n\nHọc xong bài này, bạn dùng ba lý thuyết để giải thích hành vi và vẽ bản đồ hành trình có số liệu rơi rụng *(CLO1, CLO2, CLO4)*.\n\n## 1. Ba lý thuyết, ba câu hỏi\n\n| Lý thuyết | Ý chính | Câu hỏi cho người bán |\n| :--- | :--- | :--- |\n| TAM (Davis, 1989): chấp nhận công nghệ | Người ta dùng khi thấy **hữu ích** và **dễ dùng** | Đặt hàng mất mấy bước? |\n| TPB (Ajzen, 1991): hành vi có kế hoạch | Ý định đến từ **thái độ**, **người xung quanh** và **khả năng làm được** | Có đánh giá của người giống họ không? |\n| Rủi ro cảm nhận (Bauer, 1960) | Khách sợ mất **tiền**, **thời gian**, **thông tin** hay **thể diện** | Mình xóa nỗi sợ nào trước? |\n\nSố liệu trong nước khớp với lý thuyết thứ ba. Một khảo sát 1.200 người ở năm thành phố, làm trong năm 2025, cho thấy các lý do chính khiến người ta bỏ ý định mua online: hàng không đúng mô tả (**65%**), phí giao cao (45%), khiếu nại hoàn tiền rắc rối (41%).\n\n## 2. Quyết định mua có năm bước\n\nMô hình quen thuộc gồm: **nhận ra nhu cầu, tìm thông tin, so sánh, mua, sau khi mua**. Trên mạng xã hội, các bước này có thể xảy ra trong 40 giây của một video, hoặc kéo dài ba tuần với người mua quà cho công ty. Vì thế mỗi chân dung cần một bản đồ riêng.\n\n| Bước | Khách làm gì | Điểm chạm | Điều dễ hỏng |\n| :--- | :--- | :--- | :--- |\n| Nhu cầu | Nhận việc lo 80 phần quà | Đồng nghiệp, bài viết | Không ai nhắc tới mình |\n| Tìm | Gõ \"quà tết công ty\" | Google, website | Trang không có giá sỉ |\n| So sánh | Xin ba báo giá | Zalo, điện thoại | Trả lời sau một ngày |\n| Mua | Trình sếp, chuyển khoản | Báo giá, hợp đồng | Thiếu thông tin hóa đơn |\n| Sau mua | Nhận hàng, phát quà | Người giao, tin nhắn | Thiếu 2 hộp, không ai nghe máy |\n\n## 3. Đo chỗ khách rơi\n\n> [!EXAMPLE] Ví dụ 1: Phễu trên website Vị Vườn trong một tháng\n> 4.000 lượt vào trang; 1.200 xem sản phẩm; 240 cho vào giỏ; 80 đặt hàng.\n>\n> **Tỷ lệ từng bước:** 30%; 20%; 33,3%. Cả phễu: 80 / 4.000 = 2%.\n>\n> **Tỷ lệ bỏ giỏ:** 1 - 80 / 240 = 66,7%. Viện Baymard tổng hợp 50 nghiên cứu cho mức trung bình 70,22%, nên con số này không lạ.\n>\n> **Rút ra:** hỏi 10 người bỏ giỏ trước khi sửa nút. Ở Mỹ, lý do hàng đầu là phí phát sinh quá cao (40%), và người bán có thể chữa bằng cách hiện phí giao sớm.\n\n> [!EXAMPLE] Ví dụ 2: Sửa bước nào trước?\n> Phương án 1 đưa tỷ lệ vào giỏ từ 20% lên 25%. Phương án 2 đưa tỷ lệ đặt hàng từ 33,3% lên 40%.\n>\n> **Tính:** phương án 1: 1.200 × 25% × 33,3% = 100 đơn. Phương án 2: 1.200 × 20% × 40% = 96 đơn.\n>\n> **Rút ra:** hai kết quả gần nhau, nên chọn việc rẻ và nhanh hơn: hiện phí giao ở trang sản phẩm có thể giúp cả hai bước.\n\n> [!WARNING] Đừng lừa khách qua bước cuối\n> Đồng hồ đếm ngược giả, \"chỉ còn 1 sản phẩm\" khi kho đầy, phí hiện ra ở phút chót: những chiêu này tăng đơn hôm nay và tăng trả hàng, đánh giá xấu ngày mai.\n\n> Nguồn: [Quản lý nhà nước, thương mại điện tử và người tiêu dùng Việt Nam, 2026](https://www.quanlynhanuoc.vn/2026/03/17/thuong-mai-dien-tu-va-nguoi-tieu-dung-viet-nam-niem-tin-va-xu-huong/); [Viện Baymard, tỷ lệ bỏ giỏ hàng, 2026 (tiếng Anh)](https://baymard.com/blog/cart-abandonment-rate); ba lý thuyết được tóm tắt từ kiến thức giáo khoa.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Doanh số một ngành tăng 30%, số sản phẩm bán ra tăng 4%. Giá trung bình tăng bao nhiêu phần trăm?\n2. Phễu của một shop: 5.000 lượt xem, 500 vào giỏ, 125 đặt hàng. Tính tỷ lệ bỏ giỏ và tỷ lệ chuyển đổi cả phễu.\n3. Sửa câu hỏi khảo sát: \"Bạn có đồng ý rằng bao bì mới đẹp và tiện hơn không?\"\n\n> [!NOTE] Đáp án\n> Câu 1: 1,30 / 1,04 = 1,25, giá trung bình tăng 25%. Câu 2: bỏ giỏ 75%; chuyển đổi 125 / 5.000 = 2,5%. Câu 3: câu cũ vừa dẫn dắt vừa hỏi hai việc. Sửa thành hai câu, thang 1 đến 5: \"Bao bì mới trông thế nào?\" và \"Mở và đóng túi mới dễ hay khó?\"",
      "config": {},
      "estimatedMinutes": 34,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i02_fc",
      "moduleId": "mcs_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Nghiên cứu thị trường (9 thẻ)",
      "summary": "Đối thủ, dung lượng, mùa vụ, khảo sát, hành vi và phễu.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mcs_fc02_1",
            "front": "Đối thủ gián tiếp",
            "back": "Bán hàng khác nhưng đáp ứng cùng nhu cầu"
          },
          {
            "id": "mcs_fc02_2",
            "front": "Tách tăng trưởng doanh số",
            "back": "Hệ số doanh số = hệ số số lượng × hệ số giá"
          },
          {
            "id": "mcs_fc02_3",
            "front": "Dung lượng từ dưới lên",
            "back": "Số hộ × tỷ lệ mua × số lần mua × giá trị mỗi lần"
          },
          {
            "id": "mcs_fc02_4",
            "front": "Chỉ số mùa vụ",
            "back": "Doanh thu của tháng / doanh thu trung bình tháng"
          },
          {
            "id": "mcs_fc02_5",
            "front": "Cỡ mẫu với sai số 5%, độ tin cậy 95%",
            "back": "385 người, nếu chọn ngẫu nhiên"
          },
          {
            "id": "mcs_fc02_6",
            "front": "Chọn mẫu tiện lợi",
            "back": "Hỏi người dễ gặp; không đại diện cho thị trường"
          },
          {
            "id": "mcs_fc02_7",
            "front": "TAM",
            "back": "Người ta dùng khi thấy hữu ích và dễ dùng"
          },
          {
            "id": "mcs_fc02_8",
            "front": "Rủi ro cảm nhận",
            "back": "Nỗi sợ mất tiền, thời gian, thông tin hoặc thể diện khi mua"
          },
          {
            "id": "mcs_fc02_9",
            "front": "Tỷ lệ bỏ giỏ",
            "back": "1 - số đơn hoàn tất / số giỏ hàng"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i02_quiz",
      "moduleId": "mcs_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Nghiên cứu thị trường (9 câu • 15 phút)",
      "summary": "Kiểm tra đối thủ, dung lượng, khảo sát, hành vi và phễu.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "mcs_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Theo TAM, hai yếu tố nào khiến người ta chấp nhận một công nghệ?",
            "options": [
              {
                "id": "a",
                "text": "Rẻ và mới"
              },
              {
                "id": "b",
                "text": "Đẹp và nổi tiếng"
              },
              {
                "id": "c",
                "text": "Hữu ích và dễ dùng"
              },
              {
                "id": "d",
                "text": "Nhanh và bí mật"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Davis (1989) nêu sự hữu ích cảm nhận và sự dễ dùng cảm nhận.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mcs_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Chỉ số mùa vụ 1,6 của tháng trước Tết có nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Doanh thu bằng 1,6 lần tháng trung bình"
              },
              {
                "id": "b",
                "text": "Doanh thu tăng 1,6% so với tháng trước"
              },
              {
                "id": "c",
                "text": "Bán được 1,6 triệu gói"
              },
              {
                "id": "d",
                "text": "Lợi nhuận bằng 1,6 lần chi phí"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chỉ số so tháng đó với mức trung bình của các tháng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mcs_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Metric và YouNet ECI đưa ra hai con số khác nhau cho cùng kỳ. Nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Lấy trung bình cộng của hai số"
              },
              {
                "id": "b",
                "text": "Dùng một nguồn cho cả bảng và ghi rõ cách đo"
              },
              {
                "id": "c",
                "text": "Chọn số lớn hơn cho đẹp"
              },
              {
                "id": "d",
                "text": "Cộng hai số lại"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hai nơi đo khác phạm vi và phương pháp, nên trộn lẫn sẽ ra kết luận sai.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mcs_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu hỏi khảo sát nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Bạn có thích sản phẩm tuyệt vời của chúng tôi không?"
              },
              {
                "id": "b",
                "text": "Bạn thấy giá và vị thế nào?"
              },
              {
                "id": "c",
                "text": "Bạn sẽ mua mỗi tuần chứ?"
              },
              {
                "id": "d",
                "text": "Trong 30 ngày qua bạn mua trái cây sấy mấy lần?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Câu này hỏi hành vi đã xảy ra, một việc, trong khoảng thời gian rõ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mcs_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nên xem lại bản đồ kênh ba tháng một lần?",
            "options": [
              {
                "id": "a",
                "text": "Vì sàn bắt buộc"
              },
              {
                "id": "b",
                "text": "Vì từ khóa luôn hết hạn sau ba tháng"
              },
              {
                "id": "c",
                "text": "Vì khách không bao giờ mua lại"
              },
              {
                "id": "d",
                "text": "Vì thị phần, phí và thói quen khách đổi rất nhanh"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Trong một năm, khoảng cách giữa hai sàn đầu giảm từ 14,3 còn 1,7 điểm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mcs_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Doanh số tăng 20%, số lượng bán tăng 25%. Giá trung bình thay đổi thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Tăng 5%"
              },
              {
                "id": "b",
                "text": "Giảm 5%"
              },
              {
                "id": "c",
                "text": "Giảm 4%"
              },
              {
                "id": "d",
                "text": "Tăng 45%"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "1,20 / 1,25 = 0,96, tức giảm 4%. Không lấy 20 trừ 25.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mcs_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Vùng có 100.000 hộ, 10% mua, 4 lần một năm, mỗi lần 200.000 đồng. Dung lượng mỗi năm là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "8.000 triệu đồng"
              },
              {
                "id": "b",
                "text": "800 triệu đồng"
              },
              {
                "id": "c",
                "text": "2.000 triệu đồng"
              },
              {
                "id": "d",
                "text": "80.000 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "100.000 × 10% × 4 × 200.000 = 8.000 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mcs_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Phễu: 2.000 lượt xem, 400 vào giỏ, 100 đơn. Nếu tỷ lệ từ giỏ sang đơn tăng lên 35%, số đơn là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "135 đơn"
              },
              {
                "id": "b",
                "text": "140 đơn"
              },
              {
                "id": "c",
                "text": "700 đơn"
              },
              {
                "id": "d",
                "text": "35 đơn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "400 × 35% = 140 đơn, thêm 40 đơn mà không cần thêm lượt xem.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mcs_q02_9",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát cần 97 phiếu, tỷ lệ trả lời dự kiến 20%. Cần gửi ít nhất bao nhiêu lời mời?",
            "options": [
              {
                "id": "a",
                "text": "194"
              },
              {
                "id": "b",
                "text": "117"
              },
              {
                "id": "c",
                "text": "485"
              },
              {
                "id": "d",
                "text": "1.940"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "97 / 0,20 = 485 lời mời.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i03_choose",
      "moduleId": "mcs_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Chấm điểm kênh thay vì chạy theo phong trào",
      "summary": "Quy trình sáu bước để chọn, thử và dừng một kênh bán.",
      "externalUrl": "https://www.youtube.com/watch?v=FPEEXUD0Ax4",
      "contentText": "> Câu hỏi của bài: **Ai cũng bảo phải lên TikTok. Làm sao biết kênh đó có hợp với cửa hàng của mình?**\n\nHọc xong bài này, bạn chấm điểm kênh theo tiêu chí có trọng số và đặt trước điều kiện dừng *(CLO3, CLO4)*.\n\n## 1. Sáu bước chọn kênh\n\n1. **Viết việc cần làm** của kênh mới: đem khách mới, tăng lãi, hay giữ khách quen?\n2. **Liệt kê** 3 đến 5 kênh từ bản đồ ở Bài 2.2.\n3. **Chọn tiêu chí và trọng số** trước khi chấm.\n4. **Chấm điểm** từ 1 đến 5, ghi bằng chứng cho mỗi điểm.\n5. **Thử nhỏ** 30 ngày với ngân sách cố định.\n6. **Quyết định:** mở rộng, sửa hoặc dừng theo mốc đã đặt.\n\n> [!EXAMPLE] Ví dụ 1: Bảng điểm của Vị Vườn\n> Trọng số: đúng khách 30%, lãi trên mỗi đơn 25%, công sức vận hành 20%, giữ được dữ liệu khách 15%, ra kết quả nhanh 10%.\n>\n> **Shopee** (4, 3, 4, 2, 5): **3,55**\n>\n> **TikTok Shop** (5, 2, 3, 2, 4): **3,30**\n>\n> **Website riêng** (3, 4, 2, 5, 2): **3,25**\n>\n> **Zalo và Facebook** (4, 4, 3, 4, 3): **3,70**\n>\n> **Rút ra:** điểm gần nhau thì không có kênh \"thắng\". Vị Vườn giữ hai sàn để có khách mới và đầu tư thêm giờ trực cho Zalo, kênh đang bị trả lời chậm.\n\n## 2. Đổi trọng số thì kết quả đổi\n\nBảng điểm không thay bạn quyết định; nó buộc bạn nói rõ mình coi trọng điều gì. Nếu một cửa hàng khác đặt \"ra kết quả nhanh\" 25% và \"giữ dữ liệu\" 0%, Shopee sẽ vượt lên. Hãy thử hai bộ trọng số. Kênh nào đứng đầu ở cả hai thì chọn được ngay.\n\n## 3. Thử 30 ngày và mốc dừng\n\n> [!EXAMPLE] Ví dụ 2: Thử quầy cuối tuần tại một tòa nhà văn phòng\n> **Ngân sách:** 4 buổi × 900.000 đồng = 3,6 triệu đồng gồm thuê chỗ và người đứng quầy.\n>\n> **Mốc hòa vốn:** mỗi gói còn 43.000 đồng sau giá vốn và bao bì, nên cần 3.600.000 / 43.000 = khoảng 84 gói, tức 21 gói mỗi buổi.\n>\n> **Mốc dừng:** hai buổi đầu dưới 12 gói mỗi buổi thì dừng, hoặc đổi địa điểm.\n>\n> **Rút ra:** viết mốc dừng trước khi thử, vì lúc đã bỏ tiền ra người ta rất dễ tự nhủ \"thêm một tuần nữa thôi\".\n\n> [!WARNING] Mở kênh khi kho chưa khớp\n> Thêm một kênh mà chưa có cách trừ kho chung thì sớm muộn cũng bán một gói cho hai người. Trước khi mở, hãy trả lời: ai cập nhật tồn kho, bao lâu một lần, và khi lệch thì tin số nào?\n\n> Nguồn: tổng hợp của ban biên tập; số liệu Vị Vườn là hư cấu.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i03_website",
      "moduleId": "mcs_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Có sàn rồi, cần website riêng làm gì?",
      "summary": "Vai trò của website, trang sản phẩm, thanh toán, thủ tục thông báo và phép tính hòa vốn.",
      "externalUrl": "https://www.youtube.com/watch?v=fRsIQ6G7tlw",
      "contentText": "> Câu hỏi của bài: **Website của Vị Vườn chỉ mang về 5% doanh thu. Nên đóng hay nên giữ?**\n\nHọc xong bài này, bạn nêu ba việc chỉ website làm được, kiểm tra trang thanh toán và tính số đơn hòa vốn *(CLO1, CLO3)*.\n\n## 1. Website là nhà mình, sàn là nhà thuê\n\n| | Website riêng | Sàn |\n| :--- | :--- | :--- |\n| Khách từ đâu tới | Tự kéo về: tìm kiếm, quảng cáo, khách quen | Có sẵn người đang mua |\n| Dữ liệu khách | Giữ được, nếu khách đồng ý | Bị che hoặc giới hạn |\n| Phí mỗi đơn | Phí thanh toán, giao hàng, quảng cáo | Phí cố định, giao dịch, chương trình |\n| Quy tắc | Mình đặt, trong khuôn khổ luật | Sàn đặt và có thể đổi |\n\nBa việc website làm tốt hơn: **bán cho doanh nghiệp** (báo giá, hóa đơn), **trả lời câu hỏi dài** (bảo quản, giao tỉnh, chứng nhận) và **giữ khách quen**. Với Vị Vườn, 5% doanh thu ấy còn kéo theo đơn quà công ty chốt qua Zalo, nên hỏi \"đóng hay giữ\" thì phải tính cả phần đó.\n\n## 2. Trang sản phẩm và thanh toán\n\nMột trang sản phẩm đủ dùng có: ảnh thật, giá đã gồm thuế, phí giao, ngày nhận dự kiến, thành phần, hạn dùng, đánh giá, cách đổi trả, tên và địa chỉ người bán. Trang thanh toán thì càng ít ô càng tốt.\n\n> [!EXAMPLE] Ví dụ 1: Danh sách kiểm tra từ lý do bỏ giỏ\n> Theo Viện Baymard, người mua ở Mỹ bỏ giỏ vì: phí phát sinh cao 40%, giao chậm 20%, không tin trang với thông tin thẻ 19%, bị bắt tạo tài khoản 18%.\n>\n> **Đổi thành bốn việc:** hiện phí giao ngay ở trang sản phẩm; ghi ngày nhận; dùng cổng thanh toán quen thuộc và cho trả khi nhận hàng; cho mua không cần tài khoản.\n>\n> **Lưu ý:** số liệu này là của Mỹ. Ở Việt Nam hãy kiểm chứng lại bằng 10 cuộc gọi cho khách bỏ giỏ đã đồng ý nhận liên hệ.\n\n## 3. Thủ tục từ ngày 1 tháng 7 năm 2026\n\nLuật Thương mại điện tử 2025 và Nghị định 248/2026 yêu cầu website hoặc ứng dụng **có chức năng đặt hàng trực tuyến** phải thông báo với Ủy ban nhân dân cấp tỉnh trước khi hoạt động, nộp trực tuyến, và cơ quan trả lời trong 3 ngày làm việc. Trang đã thông báo trước ngày đó được chạy tiếp đến ngày 30 tháng 6 năm 2027 trong lúc cập nhật hồ sơ. Trang chỉ giới thiệu, không cho đặt hàng, thuộc nhóm nghĩa vụ nhẹ hơn; hãy đọc văn bản gốc trước khi kết luận.\n\n> [!EXAMPLE] Ví dụ 2: Bao nhiêu đơn thì website đáng tiền?\n> **Chi phí cố định:** tên miền, máy chủ, bảo trì: 800.000 đồng mỗi tháng.\n>\n> **Lãi thêm mỗi đơn 2 gói so với Shopee:** 42.740 - 36.050 = 6.690 đồng (số từ Bài 4.5).\n>\n> **Hòa vốn:** 800.000 / 6.690 = khoảng 120 đơn mỗi tháng. Hiện website mới có 80 đơn.\n>\n> **Rút ra:** chỉ xét đơn lẻ thì website đang thiếu 40 đơn; một đơn quà công ty mỗi quý là đủ bù. Nên giữ, và làm trang \"quà doanh nghiệp\" trước.\n\n> [!TIP] Bắt đầu bằng một trang tốt\n> Một trang quà doanh nghiệp có giá theo số lượng, ảnh hộp thật, hạn chốt đơn trước Tết và nút gọi Zalo thường có ích hơn 40 trang sản phẩm chép từ sàn.\n\n> Nguồn: [Báo Công Thương, Luật Thương mại điện tử có hiệu lực từ 1/7, 2026](https://congthuong.vn/luat-thuong-mai-dien-tu-hieu-luc-tu-1-7-nhung-diem-moi-can-luu-y-463636.html); [VNEN, người bán và phát trực tiếp theo luật mới, 2026](https://vnen.vn/bai-viet/luat-thuong-mai-dien-tu-2025-nguoi-ban-livestream); [Viện Baymard, tỷ lệ bỏ giỏ hàng, 2026 (tiếng Anh)](https://baymard.com/blog/cart-abandonment-rate)",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i03_social",
      "moduleId": "mcs_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Bán trên mạng xã hội và phát trực tiếp",
      "summary": "Vai trò từng mạng, kịch bản 60 phút, chỉ số của một buổi phát và trách nhiệm trước ống kính.",
      "externalUrl": "https://www.youtube.com/watch?v=DwR3bRCkHFg",
      "contentText": "> Câu hỏi của bài: **Buổi phát trực tiếp có 1.500 người xem mà chỉ bán 45 đơn. Đó là thất bại hay bình thường?**\n\nHọc xong bài này, bạn phân vai cho từng mạng xã hội, viết kịch bản phát trực tiếp và tính hiệu quả mỗi giờ *(CLO1, CLO3, CLO4)*.\n\n## 1. Mỗi mạng một vai\n\n| Mạng | Người ta vào để | Vai trong bán hàng | Nội dung hợp |\n| :--- | :--- | :--- | :--- |\n| TikTok | Giải trí, khám phá | Tạo nhu cầu, bán ngay trong video | Cảnh làm hàng, thử vị |\n| Facebook | Theo dõi bạn bè, nhóm | Nuôi cộng đồng, chạy quảng cáo | Chuyện vườn, câu hỏi, ảnh khách |\n| Zalo | Nói chuyện với người quen | Tư vấn, nhắc mua lại | Báo giá, tin đã được đồng ý |\n| YouTube | Tìm hiểu kỹ | Tạo lòng tin | Quy trình, trả lời thắc mắc |\n\nĐừng đăng y hệt một bài lên bốn nơi. Hãy giữ một ý, đổi cách kể: 25 giây hình ảnh cho TikTok, một câu hỏi cho nhóm Facebook, một báo giá gọn cho Zalo.\n\n## 2. Kịch bản 60 phút\n\n1. **Phút 0 đến 5:** chào, nói hôm nay có gì, ưu đãi kết thúc lúc nào.\n2. **Phút 5 đến 20:** món chính; mở túi, bẻ miếng xoài, đọc nhãn trước ống kính.\n3. **Phút 20 đến 30:** trả lời câu hỏi, đọc tên người hỏi.\n4. **Phút 30 đến 50:** lặp lại vòng \"giới thiệu, chứng minh, mời đặt\" với món thứ hai, vì người xem mới vào liên tục.\n5. **Phút 50 đến 60:** nhắc cách đổi trả, hẹn buổi sau, cảm ơn.\n\n> [!EXAMPLE] Ví dụ 1: Đọc kết quả một buổi hai giờ\n> **Phễu:** 1.500 người xem; 300 người bấm vào sản phẩm (20%); 45 đơn (15% số người bấm); cả buổi là 45 / 1.500 = 3%.\n>\n> **Doanh thu:** 45 × 178.000 = 8.010.000 đồng, tức 4.005.000 đồng mỗi giờ.\n>\n> **Phần còn lại:** trước chi phí tiếp thị, mỗi đơn còn 46.730 đồng (Bài 4.5), nên 45 đơn còn 2.102.850. Trả người dẫn 600.000 thì còn 1.502.850 đồng.\n>\n> **Rút ra:** buổi này có lãi. Muốn tốt hơn, hãy sửa khâu từ xem sang bấm trước: chỉ 1 trong 5 người chạm vào sản phẩm.\n\n## 3. Trước ống kính cũng có luật\n\nTừ ngày 1 tháng 7 năm 2026, Luật Thương mại điện tử có các điều riêng về phát trực tiếp. Người bán phải đưa cho người dẫn giấy tờ về kinh doanh và chất lượng hàng **trước buổi phát**. Người dẫn không được nói sai về công dụng, xuất xứ, giá, khuyến mại, bảo hành, và phải từ chối nếu người bán không đưa giấy tờ. Nền tảng xác thực người dẫn và lưu hình ảnh, âm thanh ít nhất một năm.\n\n> [!EXAMPLE] Ví dụ 2: Sửa ba câu nói trên sóng\n> **\"Ăn cái này giảm mỡ máu nha chị.\"** Đổi thành: \"Xoài có chất xơ; thành phần đầy đủ ghi trên nhãn này ạ.\"\n>\n> **\"Giá này rẻ nhất Việt Nam.\"** Đổi thành: \"Giá trong buổi này là 79.000 đồng, ngày mai về 89.000.\"\n>\n> **\"Hết 3 phút là khóa giá.\"** Chỉ nói khi thật sự khóa. Nếu mười phút sau vẫn bán giá đó thì là nói dối.\n\n> [!TIP] Hai người thì đỡ hơn một\n> Một người nói, một người trả lời bình luận, ghim sản phẩm và ghi lại câu hỏi. Câu hỏi lặp lại ba lần trong một buổi nên thành video ngắn của ngày hôm sau.\n\n> Nguồn: [VNEN, người bán và phát trực tiếp theo luật mới, 2026](https://vnen.vn/bai-viet/luat-thuong-mai-dien-tu-2025-nguoi-ban-livestream); [ACCESSTRADE, Luật Thương mại điện tử và người làm tiếp thị liên kết, 2026](https://accesstrade.vn/tu-ngay-01-7-2026/)",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i03_marketplace",
      "moduleId": "mcs_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.4: Phí sàn, và những thứ cửa hàng cũng phải trả",
      "summary": "Cách sàn vận hành, các loại phí cuối năm 2026 và so sánh với bán truyền thống.",
      "externalUrl": "https://www.youtube.com/watch?v=oEyMgu7h7_Y",
      "contentText": "> Câu hỏi của bài: **Sàn thu gần 20% mỗi đơn. Vậy mở cửa hàng có rẻ hơn không?**\n\nHọc xong bài này, bạn đọc bảng phí, tính tiền thực nhận của một đơn và so sánh công bằng với cửa hàng *(CLO1, CLO2, CLO3)*.\n\n## 1. Năm loại phí thường gặp\n\nCác mức dưới đây lấy từ hai bảng tổng hợp ngày 25 tháng 11 và 23 tháng 12 năm 2026, dành cho gian hàng thường. Phí đổi vài lần mỗi năm và khác nhau theo ngành hàng, nên **luôn mở trung tâm người bán để lấy số của ngày hôm nay**.\n\n| Loại phí | Shopee | TikTok Shop |\n| :--- | :--- | :--- |\n| Phí cố định / hoa hồng sàn | Tùy ngành, khoảng 1,5% đến 18%; thực phẩm khô khoảng 10% | Các nguồn ghi khác nhau: khoảng 14%, hoặc theo ngành; nhóm tạp hóa 15,5% |\n| Phí giao dịch | 6% | 6% |\n| Phí mỗi đơn | 3.000 đồng | 3.000 đồng |\n| Chương trình tự chọn | Mã giảm giá, miễn phí giao: thêm vài % | Mã giảm giá khoảng 5% |\n| Hoa hồng người giới thiệu | Người bán đặt | Người bán đặt |\n\nSàn còn **khấu trừ thuế** 1,5% (1% thuế giá trị gia tăng, 0,5% thuế thu nhập cá nhân) với hộ và cá nhân bán hàng hóa. Từ ngày 1 tháng 1 năm 2027, thuế giá trị gia tăng trên phí sàn trở lại 10% thay vì 8%, nên phí giao dịch nhích lên khoảng 6,11%.\n\n> [!EXAMPLE] Ví dụ 1: Một đơn 2 gói, 178.000 đồng, trên Shopee\n> **Phí:** cố định 10% = 17.800; giao dịch 6% = 10.680; mỗi đơn 3.000; thuế 1,5% = 2.670. Cộng 34.150 đồng, bằng 19,2% giá trị đơn.\n>\n> **Tiền về tài khoản:** 178.000 - 34.150 = 143.850 đồng. Trừ giá vốn 84.000 và đóng gói 6.000 còn 53.850 đồng.\n>\n> **Rút ra:** đơn 1 gói chịu trọn 3.000 đồng phí cố định và một lần đóng gói, nên bán combo 2 gói lợi hơn bán lẻ 1 gói.\n\n## 2. So với cửa hàng: cố định hay biến đổi?\n\n| | Sàn | Cửa hàng |\n| :--- | :--- | :--- |\n| Chi phí chính | **Biến đổi**: không bán thì gần như không mất phí | **Cố định**: thuê nhà, người, điện dù có khách hay không |\n| Phạm vi | Cả nước, 24 giờ | Quanh vùng, theo giờ mở cửa |\n| Khách cảm nhận | Ảnh, đánh giá | Nếm, cầm, hỏi trực tiếp |\n| Cạnh tranh | Đứng cạnh hàng trăm gian hàng | Vài cửa hàng gần đó |\n\n> [!EXAMPLE] Ví dụ 2: Cửa hàng hòa vốn ở đâu?\n> **Dữ liệu:** thuê nhà, nhân viên và điện là 45 triệu đồng mỗi tháng. Một đơn 178.000 đồng tại quầy còn 178.000 - 84.000 - 6.000 - 1.780 (phí quẹt thẻ 1%) = 86.220 đồng.\n>\n> **Hòa vốn:** 45.000.000 / 86.220 = khoảng 522 đơn, tức gần 17 đơn mỗi ngày.\n>\n> **Rút ra:** dưới 17 đơn mỗi ngày thì sàn rẻ hơn; vượt xa mức đó thì cửa hàng lãi hơn trên mỗi đơn. Câu \"sàn đắt\" chỉ đúng khi đã có lượng khách đủ lớn.\n\n> [!WARNING] Ba thứ làm gian hàng mất tiền âm thầm\n> Đăng ký chương trình rồi quên tắt; để hoa hồng giới thiệu 20% cho món chỉ lãi 15%; không đối chiếu tiền sàn trả về với danh sách đơn. Hãy đối soát mỗi tuần.\n\n> Nguồn: [ContaMedia, so sánh phí Shopee và TikTok Shop, 11/2026](https://contamedia.vn/nen-ban-tren-tiktok-shop-hay-shopee/); [Dinhdai.tech, bảng phí sàn cập nhật 12/2026](https://dinhdai.tech/calculator); [Luật Taga, thuế cho người bán hàng online, 2026](https://luattaga.vn/blog/thue-cho-nguoi-ban-hang-online-san-khau-tru-thay)",
      "config": {},
      "estimatedMinutes": 34,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i03_omni",
      "moduleId": "mcs_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.5: Nhiều kênh hay một trải nghiệm?",
      "summary": "Phân biệt multichannel, cross-channel, omnichannel và chọn mức nối kênh vừa sức.",
      "externalUrl": "https://www.youtube.com/watch?v=zpIpej8cVVQ",
      "contentText": "> Câu hỏi của bài: **Khách mua trên website, muốn đổi tại cửa hàng, nhân viên trả lời: \"Bên đó khác bên này chị ơi.\" Cửa hàng đang ở mức nào?**\n\nHọc xong bài này, bạn phân biệt đa kênh và hợp kênh, rồi chọn hai mối nối đáng làm trước *(CLO1, CLO2, CLO4)*.\n\n## 1. Ba mức nối kênh\n\n| | Đa kênh (multichannel) | Liên kênh (cross-channel) | Hợp kênh (omnichannel) |\n| :--- | :--- | :--- | :--- |\n| Trung tâm | Kênh | Vài điểm nối | Khách |\n| Tồn kho | Mỗi kênh một sổ | Đồng bộ vài lần mỗi ngày | Một kho chung, gần như tức thời |\n| Hồ sơ khách | Rời nhau | Nối bằng số điện thoại | Một hồ sơ duy nhất |\n| Khách thấy | Như nhiều cửa hàng khác nhau | Đôi lúc liền mạch | Như một cửa hàng |\n\nCửa hàng trong câu hỏi đầu bài đang ở mức đa kênh: có nhiều kênh nhưng các kênh không biết nhau. Điều đó **không xấu** nếu cửa hàng còn nhỏ; nó chỉ xấu khi mình hứa hợp kênh mà làm đa kênh.\n\n## 2. Hợp kênh có đáng không?\n\n> [!EXAMPLE] Ví dụ 1: Nghiên cứu 46.000 khách của một nhà bán lẻ Mỹ\n> **Kết quả:** 73% dùng nhiều kênh trong hành trình mua. So với khách một kênh, họ chi thêm trung bình 4% mỗi lần tại cửa hàng và 10% khi mua trực tuyến; trong sáu tháng sau đó, số lần quay lại cửa hàng cao hơn 23%.\n>\n> **Giới hạn:** dữ liệu từ 2015 đến 2016, ở Mỹ, và chính tác giả nói đây là **tương quan**, chưa chứng minh nhân quả. Có thể khách trung thành vốn đã thích dùng nhiều kênh.\n>\n> **Rút ra:** kết quả này gợi ý nên thử, không bảo đảm rằng nối kênh sẽ tăng doanh thu của bạn đúng 10%.\n\n## 3. O2O và những mối nối nhỏ\n\n**O2O** (online to offline) là đưa khách từ trực tuyến tới cửa hàng hoặc ngược lại. Cửa hàng nhỏ không cần hệ thống đắt tiền; hãy bắt đầu bằng những mối nối rẻ:\n\n- **Đặt trên mạng, nhận tại cửa hàng:** khách đỡ phí giao, cửa hàng có cơ hội mời nếm món mới.\n- **Mã QR ở quầy** dẫn tới Zalo của cửa hàng để đặt lại, thay cho danh thiếp.\n- **Một chính sách đổi trả** cho mọi kênh, in ở quầy và ghi trên website.\n\n> [!EXAMPLE] Ví dụ 2: Chọn mối nối nào trước?\n> **Đổi trả một nơi:** tốn 2 buổi huấn luyện, giải quyết 15 lượt phàn nàn mỗi tháng.\n>\n> **Kho chung tức thời:** tốn phần mềm 550.000 đồng mỗi tháng, tránh 24 đơn hủy vì hết hàng, mỗi đơn mất 53.850 đồng: 24 × 53.850 = 1.292.400 đồng.\n>\n> **Ứng dụng riêng:** tốn hàng chục triệu, khách không ai xin.\n>\n> **Rút ra:** làm hai việc đầu trong tháng này; ứng dụng riêng để sau.\n\n> [!TIP] Bài thử năm phút\n> Hãy đóng vai khách: hỏi giá trên Zalo, đặt trên website, gọi điện đổi giờ nhận, rồi tới cửa hàng. Đếm số lần bạn phải kể lại câu chuyện từ đầu. Mỗi lần kể lại là một mối nối còn thiếu.\n\n> Nguồn: [BARE International, trích nghiên cứu trên Harvard Business Review, 2017 (tiếng Anh)](https://www.bareinternational.com/bare-shares-study-shows-omnichannel-retailing-works/); số liệu Vị Vườn là hư cấu.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Hai kênh A và B được chấm theo ba tiêu chí với trọng số 50%, 30%, 20%. A: 4, 2, 5. B: 3, 5, 3. Kênh nào cao hơn?\n2. Một đơn 200.000 đồng trên sàn chịu phí cố định 14%, giao dịch 6%, 3.000 đồng mỗi đơn, thuế 1,5%. Tiền về tài khoản là bao nhiêu?\n3. Nêu một mối nối O2O rẻ cho một tiệm bánh nhỏ và cách đo xem nó có ích không.\n\n> [!NOTE] Đáp án\n> Câu 1: cả hai đều 3,6 điểm. Khi hòa, hãy thử đổi trọng số hoặc thử nhỏ cả hai kênh, đừng cố chọn bằng cảm tính. Câu 2: phí theo phần trăm là 21,5%, tức 43.000 đồng; cộng 3.000 đồng; còn 154.000 đồng. Câu 3: ví dụ đặt bánh qua Zalo, nhận tại quầy sau 17 giờ; đo số đơn nhận tại quầy và tỷ lệ người mua thêm món khác.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i03_fc",
      "moduleId": "mcs_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Các kênh bán (8 thẻ)",
      "summary": "Chọn kênh, website, phát trực tiếp, phí sàn và hợp kênh.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mcs_fc03_1",
            "front": "Bảng điểm có trọng số",
            "back": "Tổng của điểm × trọng số; đặt trọng số trước khi chấm"
          },
          {
            "id": "mcs_fc03_2",
            "front": "Mốc dừng",
            "back": "Kết quả tối thiểu, viết trước khi thử; không đạt thì dừng hoặc sửa"
          },
          {
            "id": "mcs_fc03_3",
            "front": "Website có đặt hàng trực tuyến cần làm gì từ 1/7/2026?",
            "back": "Thông báo với UBND cấp tỉnh trước khi hoạt động"
          },
          {
            "id": "mcs_fc03_4",
            "front": "Tỷ lệ chuyển đổi của buổi phát trực tiếp",
            "back": "Số đơn / số người xem"
          },
          {
            "id": "mcs_fc03_5",
            "front": "Chi phí biến đổi",
            "back": "Chỉ phát sinh khi có đơn, ví dụ phí sàn"
          },
          {
            "id": "mcs_fc03_6",
            "front": "Chi phí cố định",
            "back": "Phải trả dù có bán hay không, ví dụ tiền thuê nhà"
          },
          {
            "id": "mcs_fc03_7",
            "front": "Hợp kênh (omnichannel)",
            "back": "Khách ở trung tâm: một kho, một hồ sơ, một chính sách"
          },
          {
            "id": "mcs_fc03_8",
            "front": "O2O",
            "back": "Đưa khách từ trực tuyến tới cửa hàng hoặc ngược lại"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i03_quiz",
      "moduleId": "mcs_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Các kênh bán (9 câu • 15 phút)",
      "summary": "Kiểm tra chọn kênh, website, phát trực tiếp, phí sàn và hợp kênh.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "mcs_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Dấu hiệu nào cho thấy một cửa hàng đang hợp kênh (omnichannel)?",
            "options": [
              {
                "id": "a",
                "text": "Khách mua trên website, đổi được ngay tại cửa hàng"
              },
              {
                "id": "b",
                "text": "Có tài khoản trên bốn mạng xã hội"
              },
              {
                "id": "c",
                "text": "Bán giá khác nhau ở mỗi nơi"
              },
              {
                "id": "d",
                "text": "Có nhiều nhân viên trực tuyến"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hợp kênh lấy khách làm trung tâm: kho, hồ sơ và chính sách dùng chung.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mcs_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Phí sàn tính theo phần trăm mỗi đơn là loại chi phí nào?",
            "options": [
              {
                "id": "a",
                "text": "Cố định"
              },
              {
                "id": "b",
                "text": "Một lần"
              },
              {
                "id": "c",
                "text": "Khấu hao"
              },
              {
                "id": "d",
                "text": "Biến đổi"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Không có đơn thì không phát sinh khoản phí này.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mcs_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nên đặt trọng số trước khi chấm điểm các kênh?",
            "options": [
              {
                "id": "a",
                "text": "Để tổng điểm luôn bằng 5"
              },
              {
                "id": "b",
                "text": "Để không chỉnh trọng số cho hợp với kênh mình đã thích sẵn"
              },
              {
                "id": "c",
                "text": "Để mọi kênh có điểm bằng nhau"
              },
              {
                "id": "d",
                "text": "Vì phần mềm yêu cầu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đặt trước giúp bảng điểm phản ánh mục tiêu, không phản ánh sở thích.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mcs_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Theo Luật Thương mại điện tử, trước buổi phát trực tiếp người bán phải làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Trả trước toàn bộ hoa hồng"
              },
              {
                "id": "b",
                "text": "Xin giấy phép cho từng buổi"
              },
              {
                "id": "c",
                "text": "Đưa cho người dẫn giấy tờ kinh doanh và chất lượng hàng"
              },
              {
                "id": "d",
                "text": "Đặt cọc cho người xem"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Người dẫn phải từ chối nếu không nhận được giấy tờ này.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mcs_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Một nghiên cứu thấy khách nhiều kênh chi nhiều hơn 10% khi mua trực tuyến. Kết luận nào cẩn thận nhất?",
            "options": [
              {
                "id": "a",
                "text": "Mở thêm kênh chắc chắn tăng doanh thu 10%"
              },
              {
                "id": "b",
                "text": "Khách một kênh không đáng phục vụ"
              },
              {
                "id": "c",
                "text": "Nghiên cứu này vô dụng"
              },
              {
                "id": "d",
                "text": "Hai việc đi cùng nhau, nên cần thử trước khi kết luận nguyên nhân"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tương quan chưa phải nhân quả; khách trung thành có thể vốn dùng nhiều kênh.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mcs_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Đơn 300.000 đồng: phí cố định 10%, giao dịch 6%, 3.000 đồng mỗi đơn, thuế 1,5%. Tổng khấu trừ là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "55.500 đồng"
              },
              {
                "id": "b",
                "text": "52.500 đồng"
              },
              {
                "id": "c",
                "text": "48.000 đồng"
              },
              {
                "id": "d",
                "text": "61.500 đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "300.000 × 17,5% = 52.500; cộng 3.000 thành 55.500 đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mcs_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Buổi phát có 2.000 người xem, 10% bấm vào sản phẩm, 20% số người bấm đặt hàng. Có bao nhiêu đơn?",
            "options": [
              {
                "id": "a",
                "text": "200 đơn"
              },
              {
                "id": "b",
                "text": "40 đơn"
              },
              {
                "id": "c",
                "text": "400 đơn"
              },
              {
                "id": "d",
                "text": "600 đơn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "2.000 × 10% × 20% = 40 đơn. Hai tỷ lệ phải nhân, không cộng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mcs_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Quầy bán thử tốn 2.400.000 đồng. Mỗi gói còn 40.000 đồng sau giá vốn và bao bì. Cần bán bao nhiêu gói để hòa vốn?",
            "options": [
              {
                "id": "a",
                "text": "24 gói"
              },
              {
                "id": "b",
                "text": "96 gói"
              },
              {
                "id": "c",
                "text": "60 gói"
              },
              {
                "id": "d",
                "text": "600 gói"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "2.400.000 / 40.000 = 60 gói.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mcs_q03_9",
            "type": "SINGLE_CHOICE",
            "content": "Trọng số: đúng khách 60%, lãi 40%. Kênh A chấm 3 và 5; kênh B chấm 4 và 3. Kênh nào cao hơn?",
            "options": [
              {
                "id": "a",
                "text": "Kênh A, 3,8 so với 3,6"
              },
              {
                "id": "b",
                "text": "Kênh B, 4,0 so với 3,0"
              },
              {
                "id": "c",
                "text": "Hai kênh bằng nhau"
              },
              {
                "id": "d",
                "text": "Kênh B, 3,6 so với 3,8"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "A: 3 × 0,6 + 5 × 0,4 = 3,8. B: 4 × 0,6 + 3 × 0,4 = 3,6.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i03_profile",
      "moduleId": "mcs_m03",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, nhóm: Khách nào, kênh nào?",
      "summary": "Tuần 1 đến 3: hồ sơ một doanh nghiệp thật và thảo luận 15 phút, chấm theo rubric làm việc nhóm của đề cương.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để gợi ý câu hỏi khảo sát, nhóm câu trả lời theo chủ đề và kiểm tra chính tả. Người trả lời, giá bán, ảnh chụp và nhận định phải là thật và do nhóm tự làm. Cuối bài ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 5 người, tuần 1 đến tuần 3. Chọn **một doanh nghiệp nhỏ có thật** đang bán trên ít nhất hai kênh và lập hồ sơ **\"Khách nào, kênh nào?\"** *(CLO1, CLO2, CLO3, CLO5)*:\n\n1. **Phiếu sản phẩm một trang** cho một món chủ lực theo mẫu ở Bài 1.2, kèm năm từ khóa khách hay gõ.\n2. **Một chân dung khách** dựa trên ít nhất 10 câu trả lời thật (phỏng vấn hoặc khảo sát ngắn). Không ghi tên thật, số điện thoại.\n3. **Bảng so sánh ba đối thủ** với giá, phí giao, lời hứa và điểm bị chê, có ngày xem.\n4. **Bảng chấm điểm kênh** theo năm tiêu chí ở Bài 3.1, thử với hai bộ trọng số.\n5. **Thảo luận 15 phút trước lớp:** nhóm bảo vệ kênh được chọn; nhóm khác đặt ít nhất hai câu hỏi.\n\n**Sản phẩm:** hồ sơ 4 đến 6 trang, bảng phân công, danh sách câu hỏi đã nhận và câu trả lời. Học một mình thì làm mục 1 đến 4 và tự viết hai câu phản biện cho lựa chọn của mình.\n\n> [!TIP] Chọn doanh nghiệp bạn gặp được người chủ\n> Quán ăn gần trường, shop của người quen hay hợp tác xã ở quê thường cho nhiều hiểu biết thật hơn một thương hiệu lớn chỉ đọc được trên báo. Hồ sơ này dùng tiếp cho Bài tập 2 và 3.\n\n> [!WARNING] Xin phép trước khi dùng số liệu của người khác\n> Nói rõ bài dùng để học. Nếu chủ shop không muốn nêu tên hoặc doanh thu, hãy đổi tên và ghi khoảng, ví dụ \"50 đến 80 triệu đồng một tháng\".",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Thái độ tham gia (CLO5)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Tích cực, đúng giờ, phân công rõ, tự tìm dữ liệu thật."
          },
          {
            "criterion": "Kỹ năng thảo luận (CLO3)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Trình bày rõ, lắng nghe, hỏi và trả lời bằng dẫn chứng; ai cũng được nói."
          },
          {
            "criterion": "Chất lượng đóng góp ý kiến (CLO1, CLO2)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Phiếu sản phẩm đúng, chân dung từ ít nhất 10 câu trả lời, ba đối thủ có ngày xem, bảng điểm kênh với hai bộ trọng số."
          }
        ]
      },
      "estimatedMinutes": 240,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i04_plan",
      "moduleId": "mcs_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Từ con số 900 triệu đến việc của ngày mai",
      "summary": "Đặt chỉ tiêu, chia theo kênh, tính ngược phễu và viết kế hoạch bán hàng một trang.",
      "externalUrl": "https://www.youtube.com/watch?v=_GdAmozPFY8",
      "contentText": "> Câu hỏi của bài: **Chị Vy nói: \"Mùa Tết này phải được 900 triệu.\" Câu đó đã là một kế hoạch chưa?**\n\nHọc xong bài này, bạn chia chỉ tiêu theo kênh, tính ngược ra số lượt truy cập cần có và viết kế hoạch một trang *(CLO1, CLO3, CLO4)*.\n\nChưa. Đó mới là **chỉ tiêu**. Một kế hoạch trả lời thêm: bán cho ai, qua kênh nào, cần làm gì mỗi tuần, tốn bao nhiêu và khi nào phải đổi hướng.\n\n## 1. Kiểm tra chỉ tiêu có thực tế không\n\nMùa Tết của Vị Vườn dài 5 tuần, từ 29 tháng 12 năm 2026 đến 1 tháng 2 năm 2027. Bình thường 35 ngày thu khoảng 400 × 35 / 30 = 467 triệu đồng, nên 900 triệu gấp 1,93 lần. Chỉ số mùa vụ năm trước là 1,6, tức 747 triệu. Phần chênh 153 triệu phải đến từ một việc **mới**: đơn quà công ty.\n\n| Kênh | Chỉ tiêu (triệu đồng) | Việc chính |\n| :--- | ---: | :--- |\n| Cửa hàng | 300 | Bàn nếm thử, hộp quà bày sẵn |\n| Shopee | 220 | Combo, mã giảm giá có tính lãi |\n| TikTok Shop | 200 | Ba buổi phát trực tiếp mỗi tuần |\n| Quà công ty và Zalo | 135 | Báo giá trong ngày |\n| Website | 45 | Trang quà doanh nghiệp |\n| **Cộng** | **900** | |\n\n## 2. Tính ngược phễu\n\n> [!EXAMPLE] Ví dụ 1: Website cần bao nhiêu lượt truy cập?\n> **Đơn giao thành công:** 45.000.000 / 250.000 đồng mỗi đơn = 180 đơn.\n>\n> **Đơn đặt:** 10% đơn bị hủy hoặc hoàn, nên cần 180 / 0,9 = 200 đơn.\n>\n> **Lượt truy cập:** tỷ lệ chuyển đổi 2%, nên cần 200 / 0,02 = 10.000 lượt, khoảng 286 lượt mỗi ngày.\n>\n> **Rút ra:** hiện website có 4.000 lượt một tháng, nên thiếu quá nửa. Hoặc tăng lượt truy cập, hoặc nâng tỷ lệ, hoặc hạ chỉ tiêu. \"Cố gắng lên\" không phải một phương án.\n\n## 3. Kế hoạch một trang\n\n1. **Mục tiêu:** một con số chính, hai con số phụ (lãi, tỷ lệ hủy).\n2. **Khách và lời hứa:** chân dung nào, một câu vì sao họ nên mua.\n3. **Kênh và chỉ tiêu:** bảng như trên.\n4. **Lịch theo tuần:** ai làm gì, xong ngày nào.\n5. **Tiền:** ngân sách và điểm hòa vốn.\n6. **Mốc kiểm tra:** ngày nào xem số, thấp hơn mức nào thì đổi.\n\n> [!EXAMPLE] Ví dụ 2: Từ mục tiêu mờ đến mục tiêu đo được\n> **Mờ:** \"Đẩy mạnh Zalo dịp Tết.\"\n>\n> **Rõ:** \"Từ 29/12 đến 1/2, anh Quang gửi 60 báo giá quà công ty, trả lời trong ngày, chốt 15 đơn, thu 100 triệu đồng.\"\n>\n> **Rút ra:** câu thứ hai có người làm, hạn chót, số việc và số tiền. Thiếu một trong bốn thứ đó thì cuối kỳ không ai biết là đạt hay chưa.\n\n> [!TIP] Lập ba kịch bản\n> Viết cả mức thấp (70%), mức vừa (100%) và mức cao (120%). Hàng tươi và bao bì đặt theo mức vừa, nhân sự tạm thời thuê theo mức thấp rồi gọi thêm.\n\n> Nguồn: tổng hợp của ban biên tập; số liệu Vị Vườn là hư cấu.",
      "config": {},
      "estimatedMinutes": 34,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i04_content",
      "moduleId": "mcs_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Một ý, bốn kênh, không lời hứa suông",
      "summary": "Kế hoạch nội dung, khung AIDA, đổi định dạng theo kênh và thử A/B.",
      "externalUrl": "https://www.youtube.com/watch?v=WcfP1ZBs6vI",
      "contentText": "> Câu hỏi của bài: **Vì sao một bài viết dài, đủ thông tin lại bán kém hơn một video 25 giây quay ở vườn xoài?**\n\nHọc xong bài này, bạn lập lịch nội dung một tuần, viết một bài theo AIDA và đọc kết quả thử A/B *(CLO1, CLO3, CLO4)*.\n\n## 1. Nội dung theo bước mua\n\n| Khách đang ở bước | Nội dung giúp được | Thước đo |\n| :--- | :--- | :--- |\n| Chưa có nhu cầu | Cảnh thu hoạch, mẹo bày khay Tết | Lượt xem, lượt lưu |\n| Đang tìm | \"Chọn xoài sấy không quá ngọt\" | Lượt bấm |\n| So sánh | Bảng quy cách, ảnh khách gửi | Vào giỏ, tin nhắn |\n| Đã mua | Cách bảo quản, món mới | Mua lại |\n\nMột lỗi phổ biến là chỉ đăng nội dung cho bước \"mua ngay\". Hãy thử tỷ lệ 4-4-2 trong 10 bài: 4 bài hữu ích hoặc giải trí, 4 bài chứng minh, 2 bài mời mua. Đây là gợi ý để bắt đầu, không phải quy luật.\n\n## 2. Khung AIDA và bằng chứng\n\n> [!EXAMPLE] Ví dụ 1: Bài cho hộp quà Tết\n> **Chú ý (Attention):** \"80 phần quà, còn 12 ngày. Bạn đang lo khâu nào?\"\n>\n> **Quan tâm (Interest):** \"Vị Vườn đóng hộp, in thiệp và giao từng địa chỉ.\"\n>\n> **Mong muốn (Desire):** ảnh hộp thật, 249.000 đồng một hộp, có hóa đơn, mẫu thử gửi trong ngày.\n>\n> **Hành động (Action):** \"Nhắn số lượng và ngày cần, nhận báo giá trước 17 giờ hôm nay.\"\n>\n> **Rút ra:** mỗi dòng xóa một nỗi lo của người mua quà. Không có chữ \"tuyệt vời\", \"đẳng cấp\".\n\n## 3. Thử A/B: mỗi lần đổi một thứ\n\n> [!EXAMPLE] Ví dụ 2: Hai ảnh bìa\n> **Kết quả:** ảnh A (hộp trên nền trắng): 1.000 lượt hiển thị, 30 lượt bấm. Ảnh B (tay bẻ miếng xoài): 1.000 lượt hiển thị, 45 lượt bấm.\n>\n> **Tỷ lệ bấm (CTR):** 3,0% so với 4,5%, tức B hơn 1,5 lần.\n>\n> **Cẩn thận:** với chỉ 30 và 45 lượt bấm, chênh lệch này vẫn có thể do may rủi. Chạy tiếp đến khoảng 3.000 lượt hiển thị mỗi ảnh rồi mới chốt, và xem cả số đơn.\n\n> [!WARNING] Nội dung do AI viết vẫn là lời của bạn\n> AI có thể bịa chứng nhận, công dụng hoặc lời khen của khách. Trước khi đăng, đối chiếu từng con số với phiếu sản phẩm; không dùng ảnh AI làm ảnh hàng thật; không tạo đánh giá giả. Bài được tài trợ hoặc có hoa hồng phải nói rõ là quảng cáo.\n\n> Nguồn: tổng hợp của ban biên tập; số liệu Vị Vườn là hư cấu.",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i04_process",
      "moduleId": "mcs_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Khi khách nhắn \"Để mình suy nghĩ thêm\"",
      "summary": "Quy trình bán bảy bước, trả lời tin nhắn, xử lý lời từ chối và chốt đơn tử tế.",
      "externalUrl": "https://www.youtube.com/watch?v=cB1nLNBNTfg",
      "contentText": "> Câu hỏi của bài: **Khách nói \"đắt quá\". Bạn giảm giá ngay, im lặng, hay hỏi thêm một câu?**\n\nHọc xong bài này, bạn dẫn một cuộc tư vấn qua bảy bước và trả lời bốn lời từ chối hay gặp mà không ép khách *(CLO1, CLO3, CLO4)*.\n\n## 1. Bảy bước, dùng cho cả quầy và tin nhắn\n\n1. **Chuẩn bị:** phiếu sản phẩm, tồn kho, giá hôm nay.\n2. **Tìm khách:** từ kênh, từ khách cũ giới thiệu.\n3. **Mở lời:** chào, trả lời đúng câu khách vừa hỏi.\n4. **Tìm nhu cầu:** một câu hỏi mở: \"Bạn mua để ăn hay để biếu ạ?\"\n5. **Đề xuất:** tối đa hai lựa chọn, kèm lý do.\n6. **Gỡ do dự và chốt:** nói rõ tổng tiền, ngày nhận, cách đổi.\n7. **Theo dõi:** báo mã vận đơn, hỏi thăm sau 3 ngày.\n\n## 2. Tốc độ trả lời\n\n> [!EXAMPLE] Ví dụ 1: Bốn trăm cuộc trò chuyện\n> **Trả lời trong 5 phút:** 250 cuộc, 75 đơn, tức 30%.\n>\n> **Trả lời muộn hơn:** 150 cuộc, 25 đơn, tức 16,7%.\n>\n> **Rút ra:** trả lời nhanh đi cùng tỷ lệ chốt cao hơn. Nhưng tin nhắn ban đêm vừa bị trả lời muộn vừa ít quyết tâm mua, nên chưa thể nói toàn bộ khác biệt là do tốc độ. Hãy thử trực thêm một ca tối trong hai tuần rồi so lại.\n\nNghiên cứu gốc về tốc độ được trích nhiều nhất (Harvard Business Review, 2011) thấy các công ty liên hệ trong một giờ đầu có khả năng đánh giá được khách tiềm năng gần **7 lần** cao hơn so với chậm thêm một giờ. Dữ liệu đó là khách để lại thông tin trên web ở Mỹ, đã hơn mười lăm năm tuổi; hãy dùng nó làm lý do để thử, không phải làm con số để hứa.\n\n## 3. Bốn lời từ chối\n\nDùng bốn nhịp **nghe, công nhận, hỏi, trả lời**. Đừng bỏ nhịp hỏi, vì \"đắt quá\" có thể nghĩa là đắt so với hàng khác, đắt so với ngân sách, hoặc chỉ là câu xã giao.\n\n| Khách nói | Câu hỏi thêm | Hướng trả lời |\n| :--- | :--- | :--- |\n| \"Đắt quá.\" | \"Mình đang so với loại nào ạ?\" | Tính giá mỗi 100 gam, giới thiệu gói nhỏ |\n| \"Để mình suy nghĩ thêm.\" | \"Bạn còn phân vân vị hay ngày giao ạ?\" | Gửi đúng thông tin còn thiếu, hẹn một mốc |\n| \"Có chắc là ít đường không?\" | \"Bạn mua cho ai dùng ạ?\" | Ảnh nhãn thành phần; người có bệnh nên hỏi bác sĩ |\n| \"Shop kia rẻ hơn.\" | \"Giá đó đã gồm phí giao chưa ạ?\" | So tổng tiền, không chê đối thủ |\n\n> [!EXAMPLE] Ví dụ 2: Một đoạn chat trọn vẹn\n> **Khách:** \"89 nghìn một túi à, đắt quá.\"\n>\n> **Quang:** \"Dạ, nghe qua thì hơi cao ạ. Mình mua để ăn hay để biếu ạ?\"\n>\n> **Khách:** \"Ăn ở văn phòng thôi.\"\n>\n> **Quang:** \"Vậy có gói 80 gam giá 39.000 đồng để thử vị trước. Hợp thì lần sau lấy túi lớn, tính ra rẻ hơn mỗi 100 gam. Mình muốn nhận chiều nay hay sáng mai ạ?\"\n>\n> **Vì sao được:** không giảm giá, không cãi, đổi sang món hợp dịp dùng. Giá mỗi 100 gam: 48.750 đồng so với 44.500 đồng, nên lời nói là thật.\n\n> [!WARNING] Chốt đơn không phải là dồn ép\n> Gọi năm lần một ngày, dọa hết hàng, hỏi xoáy làm khách xấu hổ: có thể được một đơn và mất một người. Khách đã nói không thì cảm ơn, hỏi họ có muốn nhận tin khi có món mới không, rồi dừng.\n\n> Nguồn: [Vendasta, thời gian phản hồi khách tiềm năng, 2026 (tiếng Anh)](https://vendasta.com/blog/lead-response-time); số liệu Vị Vườn là hư cấu.",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i04_tools",
      "moduleId": "mcs_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.4: Chọn công cụ theo chỗ đang đau",
      "summary": "Bản đồ công cụ bán hàng, giá tham khảo cuối 2026, phép tính đáng tiền và vai trò của AI.",
      "externalUrl": "https://www.youtube.com/watch?v=mCouRw7XBCo",
      "contentText": "> Câu hỏi của bài: **Cửa hàng 30 đơn mỗi ngày có cần phần mềm quản lý đa kênh không?**\n\nHọc xong bài này, bạn ghép công cụ với công việc và tính xem một phần mềm có đáng tiền không *(CLO1, CLO3)*.\n\n## 1. Bản đồ công cụ\n\n| Việc | Loại công cụ | Ví dụ tại Việt Nam |\n| :--- | :--- | :--- |\n| Bán tại quầy | POS, máy in hóa đơn, QR | KiotViet, Sapo POS, MISA eShop |\n| Gộp đơn, đồng bộ kho | Phần mềm đa kênh | Sapo, Haravan, Nhanh.vn, BigSeller |\n| Gộp tin nhắn, bình luận | Hộp thư chung | Pancake |\n| Làm website | Nền tảng web | WooCommerce, Haravan, Sapo |\n| Khảo sát, theo dõi việc | Biểu mẫu, bảng tính | Google Forms, Google Sheets, Trello |\n| Viết, dịch, tóm tắt | Trợ lý AI | Chọn công cụ được nhà trường hoặc công ty cho phép |\n\nGiá tham khảo do một nhà cung cấp tổng hợp ngày 26 tháng 11 năm 2026: Sapo từ 249.000 đồng mỗi tháng, Haravan từ 300.000, KiotViet từ 330.000, Nhanh.vn khoảng 550.000 (gói hai năm), BigSeller có bản miễn phí. Bài tổng hợp do chính một bên bán phần mềm viết, nên hãy vào trang của từng hãng để kiểm tra và luôn dùng bản thử 7 đến 14 ngày trước khi trả tiền.\n\n> [!EXAMPLE] Ví dụ 1: Phần mềm 550.000 đồng có đáng không?\n> **Thời gian tiết kiệm:** mỗi đơn từ 6 phút còn 2 phút. 30 đơn × 4 phút = 120 phút, tức 2 giờ mỗi ngày, 60 giờ mỗi tháng.\n>\n> **Quy ra tiền:** 60 giờ × 30.000 đồng = 1.800.000 đồng; trừ phí 550.000 còn lợi 1.250.000 đồng, chưa kể đơn không bị hủy.\n>\n> **Rút ra:** đáng, nếu 60 giờ đó được dùng cho việc khác như trả lời khách. Cửa hàng 5 đơn mỗi ngày chỉ tiết kiệm 10 giờ, tức 300.000 đồng, nên bảng tính là đủ.\n\n## 2. Bốn câu hỏi trước khi mua\n\n- Nó chữa **chỗ đau nào** đo được: đơn hủy, giờ làm, tin nhắn trễ?\n- Có nối với **mọi kênh** mình đang bán không, và cập nhật bao lâu một lần?\n- **Xuất dữ liệu** ra được không khi muốn đổi nhà cung cấp?\n- Ai được **xem dữ liệu khách**, và quyền đó tắt đi thế nào khi nhân viên nghỉ?\n\n## 3. AI làm tốt gì, chưa làm tốt gì?\n\n> [!EXAMPLE] Ví dụ 2: Giao việc cho AI có kiểm tra\n> **Giao được:** nháp 10 câu trả lời mẫu từ phiếu sản phẩm; nhóm 200 đánh giá theo chủ đề; dịch mô tả sang tiếng Anh, tiếng Trung.\n>\n> **Phải có người:** khiếu nại, hoàn tiền, câu hỏi về sức khỏe, báo giá cho công ty.\n>\n> **Không bao giờ:** dán tên, số điện thoại, địa chỉ khách vào công cụ AI công cộng.\n\n> [!TIP] Bắt đầu bằng bảng tính\n> Hãy chạy hai tuần với một bảng: ngày, kênh, mã đơn, món, số tiền, trạng thái, lý do hủy. Sau hai tuần bạn sẽ biết mình cần phần mềm để làm gì, và không mua theo lời quảng cáo.\n\n> Nguồn: [Sapo, các phần mềm bán hàng đa kênh, 26/11/2026](https://www.sapo.vn/blog/phan-mem-quan-ly-ban-hang-da-kenh-tot-nhat); [BigSeller, danh sách phần mềm quản lý bán hàng, 2026](https://www.bigseller.com/blog/articleDetails/4595/top-phan-mem-quan-ly-ban-hang-da-kenh.htm)",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i04_pricing",
      "moduleId": "mcs_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.5: Đơn nào có lãi, đơn nào chỉ có vui?",
      "summary": "Lãi mỗi đơn theo kênh, giá tối thiểu, khuyến mại và số đơn phải bán thêm.",
      "externalUrl": "https://www.youtube.com/watch?v=MHnnD4lRyQM",
      "contentText": "> Câu hỏi của bài: **Giảm giá 10% thì phải bán thêm bao nhiêu phần trăm số đơn để lãi bằng lúc chưa giảm?**\n\nHọc xong bài này, bạn tính lãi góp mỗi đơn cho từng kênh, giá bán tối thiểu và mức hòa vốn của một chương trình giảm giá *(CLO1, CLO2, CLO4)*.\n\n## 1. Lãi góp mỗi đơn\n\n**Lãi góp** là số tiền còn lại sau mọi chi phí phát sinh vì chính đơn đó. Nó dùng để trả tiền thuê nhà, lương và tạo lợi nhuận. Đề cương không có phần này, nhưng thiếu nó thì mọi kế hoạch bán hàng đều có thể \"càng bán càng lỗ\".\n\n> [!EXAMPLE] Ví dụ 1: Cùng một đơn 178.000 đồng, ba kênh\n> **Shopee:** giá vốn và đóng gói 90.000; phí và thuế 34.150; quảng cáo 10% là 17.800. Còn **36.050 đồng** (20,3%).\n>\n> **TikTok Shop:** giá vốn và đóng gói 90.000; hoa hồng 14%, giao dịch 6%, 3.000 mỗi đơn, thuế 1,5%, cộng 41.270; người giới thiệu 10% là 17.800. Còn **28.930 đồng** (16,3%).\n>\n> **Website:** giá vốn và đóng gói 90.000; thanh toán 2% là 3.560; hỗ trợ giao 15.000; quảng cáo 15% là 26.700. Còn **42.740 đồng** (24,0%).\n>\n> **Rút ra:** đừng nhìn riêng phí sàn. Website không mất phí sàn nhưng quảng cáo và phí giao ăn gần hết phần lợi đó.\n\n## 2. Giá tối thiểu\n\n**Giá bán = (giá vốn + đóng gói + phí mỗi đơn) / (1 - tổng tỷ lệ phí - tỷ lệ lãi mong muốn).** Vì phí tính trên giá bán, bạn phải chia, không được cộng thêm.\n\n> [!EXAMPLE] Ví dụ 2: Gói lẻ trên Shopee\n> **Dữ liệu:** giá vốn 42.000, đóng gói 4.000, phí 3.000, cộng 49.000 đồng. Phí, thuế và quảng cáo 27,5%; muốn lãi 10%.\n>\n> **Giá tối thiểu:** 49.000 / (1 - 0,275 - 0,10) = 78.400 đồng.\n>\n> **Rút ra:** giá 89.000 đồng đang để lại 15.525 đồng (17,4%). Giá trong buổi phát trực tiếp là 79.000 đồng, vẫn trên mức tối thiểu; xuống 75.000 thì không còn đạt mục tiêu.\n\n## 3. Khuyến mại: tính trước khi vui\n\n> [!EXAMPLE] Ví dụ 3: Giảm 10% hộp quà 249.000 đồng\n> **Trước khi giảm:** 249.000 - 127.000 (giá vốn, đóng gói) - 46.575 (phí 17,5% và 3.000) = 75.425 đồng.\n>\n> **Sau khi giảm:** 224.100 - 127.000 - 42.218 = 54.882 đồng.\n>\n> **Số đơn phải bán:** 75.425 / 54.882 = 1,374, tức thêm khoảng 37%.\n>\n> **Rút ra:** giảm giá 10% làm lãi mỗi đơn giảm 27%. Nếu không tin sẽ bán thêm được 37%, hãy thử tặng thiệp viết tay trị giá 3.000 đồng.\n\n> [!WARNING] Bốn khoản hay bị quên\n> Hàng hoàn; phí rút tiền và đối soát; công trả lời, đóng gói; thuế. Nếu 5% đơn bị hoàn và mỗi đơn hoàn tốn 45.000 đồng thì mỗi đơn bán ra gánh thêm 2.250 đồng.\n\n> Nguồn: [OpenDB, cách tính lợi nhuận thật trên sàn, 12/2026](https://opendb.vn/cach-tinh-loi-nhuan-that-shopee-tiktok-shop/); [Dinhdai.tech, bảng phí sàn cập nhật 12/2026](https://dinhdai.tech/calculator); giá vốn và tỷ lệ quảng cáo của Vị Vườn là hư cấu.",
      "config": {},
      "estimatedMinutes": 36,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i04_measure",
      "moduleId": "mcs_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.6: Bảy con số nhìn vào sáng thứ Hai",
      "summary": "Chỉ số bán hàng theo kênh, ROAS hòa vốn và cách đọc số để ra quyết định.",
      "externalUrl": "https://www.youtube.com/watch?v=PSRkSvrMTLs",
      "contentText": "> Câu hỏi của bài: **ROAS của kênh này là 5, kênh kia là 4. Có phải kênh 5 luôn tốt hơn?**\n\nHọc xong bài này, bạn lập bảng số hằng tuần, tính ROAS hòa vốn và chọn đúng một việc cần sửa *(CLO2, CLO4, CLO5)*.\n\n## 1. Bảy con số\n\n| Chỉ số | Cách tính | Trả lời câu |\n| :--- | :--- | :--- |\n| Lượt truy cập | Đếm theo kênh | Có ai ghé không? |\n| Tỷ lệ chuyển đổi | Đơn / lượt truy cập | Ghé rồi có mua không? |\n| Giá trị đơn trung bình (AOV) | Doanh thu / số đơn | Mỗi lần mua bao nhiêu? |\n| ROAS | Doanh thu từ quảng cáo / chi quảng cáo | Quảng cáo kéo về bao nhiêu? |\n| Tỷ lệ hủy, hoàn | Đơn hủy, hoàn / đơn đặt | Lời hứa có thật không? |\n| Lãi góp | Bài 4.5 | Có đáng làm tiếp không? |\n| Tỷ lệ mua lại | Bài 5.4 | Khách có quay lại không? |\n\n> [!EXAMPLE] Ví dụ 1: Bảng tuần 1 của mùa Tết\n> **Shopee:** 12.000 lượt, 360 đơn (3,0%), AOV 190.000, doanh thu 68,4 triệu, tiếp thị 8,55 triệu, ROAS 8,0.\n>\n> **TikTok Shop:** 20.000 lượt, 300 đơn (1,5%), AOV 170.000, doanh thu 51,0 triệu, tiếp thị 10,2 triệu, ROAS 5,0.\n>\n> **Website:** 2.500 lượt, 50 đơn (2,0%), AOV 240.000, doanh thu 12,0 triệu, tiếp thị 3,0 triệu, ROAS 4,0.\n>\n> **Cộng ba kênh:** 710 đơn, 131,4 triệu đồng, tiếp thị 21,75 triệu, ROAS chung khoảng 6,0.\n\n## 2. ROAS hòa vốn\n\nROAS chỉ có nghĩa khi so với **ROAS hòa vốn = 1 / tỷ lệ lãi góp trước quảng cáo**.\n\n> [!EXAMPLE] Ví dụ 2: Ba kênh, ba mức hòa vốn\n> **Tỷ lệ lãi góp trước tiếp thị:** Shopee 53.850 / 178.000 = 30,3%; TikTok Shop 46.730 / 178.000 = 26,3%; website 69.440 / 178.000 = 39,0%.\n>\n> **ROAS hòa vốn:** 3,3; 3,8; 2,6.\n>\n> **Phần dư:** TikTok Shop có ROAS 5,0, gấp 1,3 lần mức hòa vốn; website có ROAS 4,0, gấp 1,6 lần.\n>\n> **Rút ra:** kênh ROAS 4 đang lời hơn trên mỗi đồng quảng cáo so với kênh ROAS 5. Câu trả lời cho câu hỏi đầu bài là \"không\".\n\n## 3. Từ con số đến một việc\n\nMỗi sáng thứ Hai, viết ba dòng: **điều gì khác kế hoạch nhất, vì sao mình nghĩ vậy, tuần này sửa đúng một việc nào**. Đổi năm thứ cùng lúc thì cuối tuần không biết thứ nào có tác dụng.\n\n> [!TIP] Cẩn thận khi hai kênh cùng nhận công\n> Khách xem video TikTok, tìm Google rồi mua trên website. Cả ba nơi có thể cùng báo \"của tôi\". Hãy hỏi khách mới một câu: \"Bạn biết đến shop từ đâu?\" và so với báo cáo.\n\n> Nguồn: tổng hợp của ban biên tập; số liệu Vị Vườn là hư cấu.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chỉ tiêu kênh là 60 triệu đồng, AOV 200.000 đồng, 4% đơn bị hủy, tỷ lệ chuyển đổi 2,5%. Cần bao nhiêu lượt truy cập?\n2. Một món có giá vốn, đóng gói và phí mỗi đơn cộng lại 60.000 đồng; phí theo phần trăm 25%; muốn lãi 15%. Tính giá bán tối thiểu.\n3. Viết câu trả lời cho khách nói: \"Shop kia bán có 79 nghìn.\"\n\n> [!NOTE] Đáp án\n> Câu 1: 300 đơn giao được; 300 / 0,96 = 312,5 đơn đặt; 312,5 / 0,025 = 12.500 lượt. Câu 2: 60.000 / (1 - 0,25 - 0,15) = 100.000 đồng. Câu 3: ví dụ: \"Dạ, giá đó đã gồm phí giao chưa ạ? Bên em lấy 2 túi thì miễn phí giao, túi khóa kéo và ít đường hơn. Mình muốn xem ảnh nhãn thành phần không ạ?\"",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i04_fc",
      "moduleId": "mcs_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Kế hoạch và triển khai (9 thẻ)",
      "summary": "Chỉ tiêu, nội dung, tư vấn, công cụ, giá và chỉ số.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mcs_fc04_1",
            "front": "Tính ngược phễu",
            "back": "Doanh thu / AOV / (1 - tỷ lệ hủy) / tỷ lệ chuyển đổi = lượt truy cập"
          },
          {
            "id": "mcs_fc04_2",
            "front": "AIDA",
            "back": "Chú ý, quan tâm, mong muốn, hành động"
          },
          {
            "id": "mcs_fc04_3",
            "front": "Bốn nhịp xử lý từ chối",
            "back": "Nghe, công nhận, hỏi, trả lời"
          },
          {
            "id": "mcs_fc04_4",
            "front": "Lãi góp mỗi đơn",
            "back": "Tiền còn lại sau mọi chi phí phát sinh vì đơn đó"
          },
          {
            "id": "mcs_fc04_5",
            "front": "Giá bán tối thiểu",
            "back": "(Giá vốn + đóng gói + phí mỗi đơn) / (1 - tỷ lệ phí - tỷ lệ lãi)"
          },
          {
            "id": "mcs_fc04_6",
            "front": "Tỷ lệ chuyển đổi",
            "back": "Số đơn / số lượt truy cập"
          },
          {
            "id": "mcs_fc04_7",
            "front": "AOV",
            "back": "Doanh thu / số đơn"
          },
          {
            "id": "mcs_fc04_8",
            "front": "ROAS hòa vốn",
            "back": "1 / tỷ lệ lãi góp trước quảng cáo"
          },
          {
            "id": "mcs_fc04_9",
            "front": "Thử A/B",
            "back": "So hai bản chỉ khác nhau một thứ, đủ lượt mới kết luận"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i04_quiz",
      "moduleId": "mcs_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Kế hoạch và triển khai (9 câu • 16 phút)",
      "summary": "Kiểm tra chỉ tiêu, nội dung, tư vấn, giá, khuyến mại và chỉ số.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 16,
        "questions": [
          {
            "id": "mcs_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "AOV là gì?",
            "options": [
              {
                "id": "a",
                "text": "Số đơn trung bình mỗi ngày"
              },
              {
                "id": "b",
                "text": "Chi phí để có một khách mới"
              },
              {
                "id": "c",
                "text": "Tỷ lệ khách mua lại"
              },
              {
                "id": "d",
                "text": "Giá trị trung bình của một đơn hàng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "AOV = doanh thu / số đơn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mcs_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong bốn nhịp xử lý lời từ chối, việc nào phải làm trước khi đưa câu trả lời?",
            "options": [
              {
                "id": "a",
                "text": "Giảm giá ngay"
              },
              {
                "id": "b",
                "text": "Hỏi thêm để hiểu lý do thật"
              },
              {
                "id": "c",
                "text": "Gọi quản lý"
              },
              {
                "id": "d",
                "text": "Nói về đối thủ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Cùng câu \"đắt quá\" có thể có ba lý do khác nhau.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mcs_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là mục tiêu đo được?",
            "options": [
              {
                "id": "a",
                "text": "Bán thật nhiều dịp Tết"
              },
              {
                "id": "b",
                "text": "Làm khách hài lòng hơn"
              },
              {
                "id": "c",
                "text": "Từ 5/1 đến 20/1, Quang chốt 10 đơn quà, thu 80 triệu đồng"
              },
              {
                "id": "d",
                "text": "Đẩy mạnh Zalo"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Có người làm, thời hạn, số việc và số tiền.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mcs_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Kênh A có ROAS 5 và ROAS hòa vốn 5,5. Kênh B có ROAS 3,5 và ROAS hòa vốn 2,5. Nhận xét nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "A đang lỗ, B đang lãi trên quảng cáo"
              },
              {
                "id": "b",
                "text": "A tốt hơn vì ROAS cao hơn"
              },
              {
                "id": "c",
                "text": "Cả hai đều lỗ"
              },
              {
                "id": "d",
                "text": "Cả hai đều hòa vốn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "So ROAS với mức hòa vốn của chính kênh đó: 5 < 5,5, còn 3,5 > 2,5.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mcs_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Dùng AI viết mô tả sản phẩm, việc nào bắt buộc người bán phải tự làm?",
            "options": [
              {
                "id": "a",
                "text": "Thêm nhiều tính từ khen"
              },
              {
                "id": "b",
                "text": "Bỏ phần thành phần"
              },
              {
                "id": "c",
                "text": "Đăng ngay để kịp xu hướng"
              },
              {
                "id": "d",
                "text": "Đối chiếu từng con số và công dụng với phiếu sản phẩm"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Người bán chịu trách nhiệm về nội dung, dù ai hay công cụ nào viết.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mcs_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Cần 90 đơn giao thành công, 10% đơn bị hủy, tỷ lệ chuyển đổi 2%. Cần bao nhiêu lượt truy cập?",
            "options": [
              {
                "id": "a",
                "text": "4.500"
              },
              {
                "id": "b",
                "text": "5.000"
              },
              {
                "id": "c",
                "text": "4.950"
              },
              {
                "id": "d",
                "text": "1.800"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "90 / 0,9 = 100 đơn đặt; 100 / 0,02 = 5.000 lượt.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mcs_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Giá vốn, đóng gói và phí mỗi đơn cộng lại 70.000 đồng. Phí theo phần trăm 20%, muốn lãi 10%. Giá bán tối thiểu là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "100.000 đồng"
              },
              {
                "id": "b",
                "text": "91.000 đồng"
              },
              {
                "id": "c",
                "text": "84.000 đồng"
              },
              {
                "id": "d",
                "text": "77.000 đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "70.000 / (1 - 0,2 - 0,1) = 100.000 đồng. Cộng 30% vào 70.000 được 91.000 là sai, vì phí tính trên giá bán.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mcs_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Lãi góp mỗi đơn là 60.000 đồng, sau khi giảm giá còn 40.000 đồng. Phải bán thêm bao nhiêu phần trăm số đơn để lãi như cũ?",
            "options": [
              {
                "id": "a",
                "text": "20%"
              },
              {
                "id": "b",
                "text": "33%"
              },
              {
                "id": "c",
                "text": "50%"
              },
              {
                "id": "d",
                "text": "67%"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "60.000 / 40.000 = 1,5, tức thêm 50%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mcs_q04_9",
            "type": "SINGLE_CHOICE",
            "content": "Phần mềm giá 400.000 đồng mỗi tháng giúp tiết kiệm 3 phút cho mỗi đơn. Cửa hàng có 20 đơn mỗi ngày, làm 30 ngày, giá mỗi giờ công 30.000 đồng. Lợi ròng mỗi tháng là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "900.000 đồng"
              },
              {
                "id": "b",
                "text": "1.400.000 đồng"
              },
              {
                "id": "c",
                "text": "0 đồng"
              },
              {
                "id": "d",
                "text": "500.000 đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "20 × 3 × 30 / 60 = 30 giờ; 30 × 30.000 = 900.000; trừ 400.000 còn 500.000 đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 16,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i05_care",
      "moduleId": "mcs_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Chăm khách ở quầy và trong hộp thư",
      "summary": "Chăm sóc khách hàng trực tiếp và trực tuyến, điểm giống, điểm khác và cách nối hai nơi.",
      "externalUrl": "https://www.youtube.com/watch?v=FB2UYHYzR2c",
      "contentText": "> Câu hỏi của bài: **Cùng một lời xin lỗi, vì sao nói ở quầy thì khách cười, viết trong tin nhắn thì khách giận thêm?**\n\nHọc xong bài này, bạn thiết kế cách chăm sóc phù hợp cho từng nơi khách tìm đến và viết tin nhắn chăm sóc sau mua *(CLO1, CLO4)*.\n\n## 1. Hai nơi, một tiêu chuẩn\n\n**Quản trị quan hệ khách hàng (CRM)** trước hết là một cách làm: nhớ khách là ai, đã mua gì, cần gì, rồi dùng điều đó để phục vụ tốt hơn. Phần mềm chỉ giúp nhớ hộ.\n\n| | Tại cửa hàng | Trực tuyến |\n| :--- | :--- | :--- |\n| Khách nhận ra bạn qua | Ánh mắt, giọng nói, thử hàng | Câu chữ, tốc độ, ảnh chụp |\n| Dễ sai ở | Chờ lâu, quên khách quen | Câu mẫu lạnh, trả lời trễ |\n| Bằng chứng để lại | Ít, dễ quên | Đầy đủ, ai cũng chụp lại được |\n| Việc nên làm | Ghi một dòng sau mỗi khách đặc biệt | Đọc lại lịch sử trước khi trả lời |\n\nTiêu chuẩn chung của Vị Vườn chỉ có bốn điều: trả lời đúng câu hỏi, nói rõ bước tiếp theo, hẹn mốc thời gian, giữ lời.\n\n> [!EXAMPLE] Ví dụ 1: Sửa một câu mẫu lạnh\n> **Trước:** \"Shop xin ghi nhận ý kiến của quý khách. Mong quý khách thông cảm.\"\n>\n> **Sau:** \"Chào chị Mai, túi xoài bị rách như ảnh là lỗi khâu đóng gói của bên em. Em gửi túi mới hôm nay, chị nhận trước thứ Năm, không cần trả túi cũ. Mã vận đơn em nhắn trước 17 giờ.\"\n>\n> **Rút ra:** gọi tên, nhận lỗi đúng chỗ, nói việc sẽ làm, hẹn mốc. Không có câu nào xin khách thông cảm.\n\n## 2. Ba tin nhắn sau khi mua\n\n1. **Ngày giao:** mã vận đơn và cách bảo quản.\n2. **Ba ngày sau khi nhận:** hỏi một câu mở, không xin 5 sao.\n3. **Khoảng ngày thứ 25:** nhắc mua lại, chỉ gửi cho khách đã đồng ý nhận tin.\n\n> [!EXAMPLE] Ví dụ 2: Khách online bước vào cửa hàng\n> **Tình huống:** chị Mai mua ba lần trên Shopee, hôm nay ghé quầy và hỏi: \"Có vị nào ít ngọt hơn không?\"\n>\n> **Cách nối:** nhân viên hỏi chị có muốn lưu tên và sở thích không. Chị đồng ý, tick vào phiếu. Lần sau, dù nhắn Zalo hay đến quầy, chị được gợi ý vị ít đường trước.\n>\n> **Lưu ý:** sàn thường che số điện thoại người mua, nên không thể và không nên lén đối chiếu. Hãy xin phép.\n\n> [!TIP] Mỗi ngày gọi một khách\n> Không bán gì, chỉ hỏi: \"Lần mua vừa rồi có chỗ nào bất tiện không?\" Sau một tháng bạn có 30 câu trả lời thật, thường có ích hơn một bảng khảo sát dài.\n\n> Nguồn: tổng hợp của ban biên tập; số liệu Vị Vườn là hư cấu.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i05_complaint",
      "moduleId": "mcs_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Một đánh giá một sao lúc 22 giờ",
      "summary": "Quy trình chăm sóc, xử lý khiếu nại sáu bước và cách tính tiền của việc giữ khách.",
      "externalUrl": "https://www.youtube.com/watch?v=jpHaxt_4klo",
      "contentText": "> Câu hỏi của bài: **Khách viết: \"Xoài cứng như đá, shop lừa đảo.\" Trả lời công khai hay nhắn riêng?**\n\nHọc xong bài này, bạn xử lý một khiếu nại qua sáu bước, viết câu trả lời công khai và quyết định mức đền bù có tính toán *(CLO1, CLO2, CLO4)*.\n\n## 1. Quy trình chăm sóc\n\nQuy trình cơ bản đi thành vòng: **tiếp nhận, phân loại, giải quyết, xác nhận với khách, ghi lại nguyên nhân, sửa gốc**. Nhiều nơi dừng ở bước ba; vì thế cùng một lỗi lặp lại mãi.\n\n| Mức | Ví dụ | Ai xử lý | Hạn phản hồi |\n| :--- | :--- | :--- | :--- |\n| Khẩn | Dị ứng, nghi hỏng, vật lạ | Chị Vy | 15 phút |\n| Cao | Giao sai trước ngày cần quà | Anh Quang | 1 giờ |\n| Thường | Bao bì móp, giao chậm một ngày | Người trực | Trong ngày |\n\nVới nhóm \"khẩn\": khuyên khách ngừng dùng, đi khám nếu có triệu chứng, giữ mẫu và số lô; tạm ngừng bán lô đó cho đến khi kiểm tra xong.\n\n## 2. Sáu bước với một khiếu nại\n\n**Nghe hết, xin lỗi về trải nghiệm, hỏi cho rõ, đưa hai lựa chọn, làm đúng hẹn, hỏi lại.** Xin lỗi về trải nghiệm không có nghĩa là nhận mọi cáo buộc.\n\n> [!EXAMPLE] Ví dụ 1: Trả lời công khai\n> **Câu trả lời:** \"Chào bạn, rất tiếc vì túi xoài không như mong đợi. Xoài sấy dẻo có thể cứng khi để dưới 20°C; bạn để ở nhiệt độ phòng 30 phút giúp mình nhé. Nếu vẫn cứng, mình đổi túi khác hoặc hoàn tiền, bạn chọn. Mình đã nhắn riêng để xin ảnh số lô.\"\n>\n> **Viết cho ai:** cho người viết đánh giá, và cho hàng trăm người sẽ đọc sau.\n>\n> **Không làm:** đăng địa chỉ của khách, dọa kiện, hay đổi quà lấy việc xóa đánh giá.\n\n> [!EXAMPLE] Ví dụ 2: Đổi túi mới có \"lỗ\" không?\n> **Chi phí:** giá vốn 42.000 + giao hàng 25.000 = 67.000 đồng.\n>\n> **Giá trị nếu giữ được khách:** một khách quen mua thêm 3 lần, mỗi lần để lại 36.050 đồng, là 108.150 đồng.\n>\n> **Rút ra:** đáng, nếu xác suất giữ được khách từ 67.000 / 108.150 = 62% trở lên, chưa tính người đọc đánh giá. Nhưng nếu 1 trong 10 đơn phải đổi thì việc cần làm là sửa khâu đóng gói, không phải xin lỗi giỏi hơn.\n\n> [!WARNING] Khách hàng không phải lúc nào cũng đúng\n> Khách luôn đáng được tôn trọng, nhưng nhân viên cũng vậy. Khi khách chửi bới, đe dọa hoặc quấy rối, nhân viên được dừng cuộc trò chuyện và chuyển cho quản lý. Hãy viết điều đó thành quy định.\n\n> Nguồn: [Tạp chí Công Thương, trách nhiệm của người kinh doanh trong giao dịch từ xa](https://tapchicongthuong.vn/trach-nhiem-cua-to-chuc--ca-nhan-kinh-doanh-trong-giao-dich-tu-xa-theo-luat-bao-ve-quyen-loi-nguoi-tieu-dung-nam-2023-116876.htm); số liệu Vị Vườn là hư cấu.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i05_crm",
      "moduleId": "mcs_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Phần mềm nhớ giúp, bạn phải biết quên",
      "summary": "Phần mềm CRM, phân nhóm khách theo RFM và quy định bảo vệ dữ liệu cá nhân.",
      "externalUrl": "https://www.youtube.com/watch?v=gi3_g18VHg4",
      "contentText": "> Câu hỏi của bài: **Bạn có 5.000 số điện thoại khách cũ. Gửi tin khuyến mãi Tết cho tất cả được không?**\n\nHọc xong bài này, bạn lập hồ sơ khách vừa đủ, chia nhóm bằng RFM và kiểm tra một lần gửi tin có đúng luật không *(CLO1, CLO2, CLO3)*.\n\n## 1. CRM lưu gì?\n\nBa loại chức năng thường gặp: **vận hành** (hồ sơ, nhắc việc, hộp thư chung), **phân tích** (nhóm khách, báo cáo) và **phối hợp** (mọi người thấy cùng một lịch sử). Tại Việt Nam, nhiều phần mềm bán hàng như KiotViet, Sapo, Haravan có sẵn phần khách hàng; CloudGO là ví dụ chuyên về CRM. Cửa hàng nhỏ có thể bắt đầu bằng bảng tính có mật khẩu.\n\n| Nên lưu | Không cần lưu |\n| :--- | :--- |\n| Tên gọi, kênh liên lạc khách chọn | Số giấy tờ tùy thân |\n| Món đã mua, ngày, số tiền | Chuyện gia đình, tôn giáo |\n| Sở thích khách tự nói ra | Ghi chú chê bai khách |\n| Bằng chứng đồng ý: ngày, mục đích | Dữ liệu của người đã yêu cầu xóa |\n\n## 2. Chia nhóm bằng RFM\n\n**RFM** chấm mỗi khách theo ba câu: mua gần đây chưa (Recency), mua mấy lần (Frequency), chi bao nhiêu (Monetary).\n\n> [!EXAMPLE] Ví dụ 1: Bốn khách, bốn cách chăm\n> **Mai (10 ngày, 6 lần, 1,8 triệu đồng):** khách thân. Mời nếm vị mới trước, đừng giảm giá.\n>\n> **Hùng (120 ngày, 5 lần, 1,5 triệu đồng):** đang rời đi. Hỏi thăm lý do trước khi gửi mã.\n>\n> **Lan (5 ngày, 1 lần, 89.000 đồng):** khách mới. Hướng dẫn bảo quản, mời lần hai trong 30 ngày.\n>\n> **Nam (300 ngày, 1 lần, 79.000 đồng):** mua một lần theo khuyến mãi. Không tốn thêm tiền; gửi một tin mùa Tết nếu đã đồng ý.\n>\n> **Rút ra:** cùng một mã giảm 10% gửi cho cả bốn người là tặng tiền cho Mai và làm phiền Nam.\n\n## 3. Dữ liệu cá nhân: xin phép trước, dừng khi được yêu cầu\n\nTheo Luật Bảo vệ dữ liệu cá nhân (Luật 91/2025), dùng dữ liệu để quảng cáo cần **sự đồng ý** rõ ràng, chứng minh được; ô tick sẵn hay sự im lặng **không** tính là đồng ý, và khách phải có cách từ chối. Nghị định 330/2026, hiệu lực từ 19 tháng 8 năm 2026, giới hạn mỗi số điện thoại trong 24 giờ tối đa 3 tin nhắn quảng cáo hoặc 1 cuộc gọi; tin nhắn gửi từ 7 đến 22 giờ, cuộc gọi từ 8 đến 17 giờ.\n\n> [!EXAMPLE] Ví dụ 2: Kiểm tra danh sách 5.000 số\n> **Có phiếu đồng ý nhận tin:** 1.900 số. Được gửi, đúng giờ, có cách từ chối.\n>\n> **Chỉ từng mua hàng:** 2.600 số. Chưa đủ căn cứ để quảng cáo; xin phép khi họ ghé quầy hoặc tự nhắn đến.\n>\n> **Đã yêu cầu dừng:** 500 số. Không gửi.\n>\n> **Rút ra:** danh sách dùng được là 38%, không phải 100%. Mức phạt với tổ chức dùng dữ liệu để quảng cáo khi chưa có đồng ý được báo chí nêu là 30 đến 50 triệu đồng, cao hơn nhiều so với tiền lãi của một đợt tin nhắn.\n\n> [!WARNING] Danh sách khách không phải tài sản riêng của nhân viên\n> Không mua danh sách số điện thoại, không gửi file khách qua nhóm chat, không dán vào công cụ AI công cộng. Khi nhân viên nghỉ, khóa tài khoản trong ngày.\n\n> Nguồn: [Báo Văn Hóa, dùng số điện thoại khách để quảng cáo, 18/11/2026](https://baovanhoa.vn/dung-so-dien-thoai-khach-hang-de-quang-cao-co-the-vi-pham-phap-luat-doanh-nghiep-can-luu-y-gi.html); [BigSeller, danh sách phần mềm quản lý bán hàng, 2026](https://www.bigseller.com/blog/articleDetails/4595/top-phan-mem-quan-ly-ban-hang-da-kenh.htm)",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i05_crmmeasure",
      "moduleId": "mcs_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.4: Khách hài lòng, nhưng họ có quay lại không?",
      "summary": "CSAT, NPS, tỷ lệ mua lại, giá trị vòng đời khách và cách dùng chúng cùng nhau.",
      "externalUrl": "https://www.youtube.com/watch?v=apnqMx_Y10U",
      "contentText": "> Câu hỏi của bài: **80% khách chấm hài lòng, nhưng chỉ 30% mua lại. Con số nào nói thật?**\n\nHọc xong bài này, bạn tính bốn chỉ số quan hệ khách hàng và rút ra một việc cần làm *(CLO2, CLO4)*.\n\n## 1. Hỏi khách và nhìn hành vi\n\n| Chỉ số | Cách tính | Nói lên |\n| :--- | :--- | :--- |\n| CSAT | Người chấm 4 hoặc 5 / tổng người trả lời | Lần này có ổn không |\n| NPS | % chấm 9 đến 10 trừ % chấm 0 đến 6 | Có sẵn lòng giới thiệu không |\n| Tỷ lệ mua lại | Khách mua từ 2 lần / tổng khách | Thật sự có quay lại không |\n| CLV | AOV × số lần mua mỗi năm × tỷ lệ lãi × số năm | Một khách đáng giá bao nhiêu |\n\n> [!EXAMPLE] Ví dụ 1: Bốn con số quý IV của Vị Vườn\n> **CSAT:** 230 người trả lời, 184 người chấm 4 hoặc 5: 184 / 230 = 80%.\n>\n> **NPS:** 200 người: 110 người chấm 9 đến 10 (55%), 60 người chấm 7 đến 8, 30 người chấm 0 đến 6 (15%). NPS = 55 - 15 = 40.\n>\n> **Tỷ lệ mua lại:** 900 khách, 270 người mua từ hai lần: 30%.\n>\n> **Rút ra:** người hài lòng mà không quay lại thường vì quên, vì chỉ mua làm quà, hoặc vì chưa ăn hết. Người không hài lòng lại ít khi trả lời khảo sát. Tin hành vi trước, dùng điểm số để hỏi \"vì sao\".\n\n## 2. Giá trị vòng đời và tiền tìm khách\n\n> [!EXAMPLE] Ví dụ 2: Được phép chi bao nhiêu cho một khách mới?\n> **Giá trị vòng đời (CLV) của khách quen:** 190.000 × 3,2 lần × 30% × 2 năm = 364.800 đồng.\n>\n> **Tiền tìm khách mới (CAC):** 60.000 đồng, nên CLV gấp khoảng 6,1 lần.\n>\n> **Nhưng:** chỉ 30% khách trở thành khách quen. Người mua một lần để lại 190.000 × 30% = 57.000 đồng, thấp hơn 60.000. Tính chung: 0,3 × 364.800 + 0,7 × 57.000 = 149.340 đồng, chỉ gấp 2,5 lần.\n>\n> **Rút ra:** đừng lấy khách tốt nhất làm khách trung bình. Việc đáng làm nhất là kéo khách từ lần một sang lần hai.\n\n> [!TIP] Một câu hỏi, đúng lúc\n> Hỏi trong ba ngày sau khi khách nhận hàng, một câu điểm và một câu mở \"Điều gì khiến bạn chấm như vậy?\". Đọc hết câu mở mỗi tuần; chúng thường chỉ ra việc cần sửa nhanh hơn biểu đồ.\n\n> Nguồn: tổng hợp của ban biên tập; số liệu Vị Vườn là hư cấu.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. 150 người trả lời: 90 người chấm 9 đến 10, 36 người chấm 7 đến 8, 24 người chấm 0 đến 6. Tính NPS.\n2. AOV 200.000 đồng, mua 4 lần mỗi năm, tỷ lệ lãi 25%, ở lại 1,5 năm. Tính CLV.\n3. Viết câu trả lời công khai cho đánh giá: \"Giao trễ hai ngày, hỏi thì không ai trả lời.\"\n\n> [!NOTE] Đáp án\n> Câu 1: (90 - 24) / 150 = 44. Câu 2: 200.000 × 4 × 25% × 1,5 = 300.000 đồng. Câu 3: ví dụ: \"Chào bạn, đơn của bạn trễ hai ngày và tin nhắn không được trả lời, cả hai đều là lỗi của bên mình. Mình đã nhắn riêng với hai lựa chọn: hoàn phí giao hoặc tặng một gói 80 gam. Từ tuần này bên mình có người trực đến 21 giờ.\" Chỉ viết câu cuối nếu đó là sự thật.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i05_fc",
      "moduleId": "mcs_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Quản trị quan hệ khách hàng (8 thẻ)",
      "summary": "Chăm sóc, khiếu nại, RFM, dữ liệu cá nhân và chỉ số.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mcs_fc05_1",
            "front": "CRM",
            "back": "Cách nhớ và dùng hiểu biết về khách để phục vụ tốt hơn; phần mềm chỉ hỗ trợ"
          },
          {
            "id": "mcs_fc05_2",
            "front": "Sáu bước xử lý khiếu nại",
            "back": "Nghe hết, xin lỗi về trải nghiệm, hỏi rõ, đưa hai lựa chọn, làm đúng hẹn, hỏi lại"
          },
          {
            "id": "mcs_fc05_3",
            "front": "RFM",
            "back": "Mua gần đây chưa, mua mấy lần, chi bao nhiêu"
          },
          {
            "id": "mcs_fc05_4",
            "front": "Đồng ý hợp lệ",
            "back": "Rõ ràng, chứng minh được, không tick sẵn, rút lại được"
          },
          {
            "id": "mcs_fc05_5",
            "front": "CSAT",
            "back": "Tỷ lệ người chấm 4 hoặc 5 trên 5"
          },
          {
            "id": "mcs_fc05_6",
            "front": "NPS",
            "back": "% người chấm 9 đến 10 trừ % người chấm 0 đến 6"
          },
          {
            "id": "mcs_fc05_7",
            "front": "CLV",
            "back": "AOV × số lần mua mỗi năm × tỷ lệ lãi × số năm"
          },
          {
            "id": "mcs_fc05_8",
            "front": "CAC",
            "back": "Chi phí để có một khách mới"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i05_quiz",
      "moduleId": "mcs_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Quản trị quan hệ khách hàng (8 câu • 13 phút)",
      "summary": "Kiểm tra chăm sóc, khiếu nại, RFM, dữ liệu cá nhân và chỉ số.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 13,
        "questions": [
          {
            "id": "mcs_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Ba chữ RFM hỏi điều gì về khách?",
            "options": [
              {
                "id": "a",
                "text": "Thu nhập, giới tính, tuổi"
              },
              {
                "id": "b",
                "text": "Mua gần đây chưa, mấy lần, bao nhiêu tiền"
              },
              {
                "id": "c",
                "text": "Khu vực, nghề, sở thích"
              },
              {
                "id": "d",
                "text": "Kênh, quảng cáo, giá"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Recency, Frequency, Monetary: ba thông tin có sẵn trong lịch sử mua.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mcs_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Chỉ số nào đo việc khách sẵn lòng giới thiệu?",
            "options": [
              {
                "id": "a",
                "text": "NPS"
              },
              {
                "id": "b",
                "text": "CSAT"
              },
              {
                "id": "c",
                "text": "CAC"
              },
              {
                "id": "d",
                "text": "AOV"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "NPS hỏi khả năng giới thiệu trên thang 0 đến 10.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mcs_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào xử lý khiếu nại tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "\"Mong quý khách thông cảm.\""
              },
              {
                "id": "b",
                "text": "\"Bên em đóng gói kỹ lắm, chắc do shipper.\""
              },
              {
                "id": "c",
                "text": "\"Túi rách là lỗi của bên em, em gửi túi mới hôm nay, chị nhận trước thứ Năm.\""
              },
              {
                "id": "d",
                "text": "\"Chị xóa đánh giá thì em tặng quà.\""
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nhận lỗi đúng chỗ, nói việc sẽ làm và hẹn mốc thời gian.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mcs_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Khách từng mua hàng nhưng chưa đồng ý nhận quảng cáo. Shop nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Gửi tin vì họ đã là khách"
              },
              {
                "id": "b",
                "text": "Gửi một tin; im lặng là đồng ý"
              },
              {
                "id": "c",
                "text": "Nhờ shop khác gửi giúp"
              },
              {
                "id": "d",
                "text": "Không gửi quảng cáo; xin phép khi họ ghé hoặc tự liên hệ"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đồng ý phải rõ ràng và chứng minh được; im lặng hay việc từng mua không thay được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mcs_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Khách từng mua 5 lần nhưng 4 tháng nay không quay lại. Việc nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Xóa khỏi danh sách"
              },
              {
                "id": "b",
                "text": "Hỏi thăm lý do trước khi đề nghị ưu đãi"
              },
              {
                "id": "c",
                "text": "Gửi mã giảm 50% ngay"
              },
              {
                "id": "d",
                "text": "Gọi mỗi ngày"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Khách quen đang rời đi thường có lý do cụ thể; biết lý do rồi mới chọn cách giữ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mcs_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "200 người trả lời: 100 người chấm 9 đến 10, 50 người chấm 7 đến 8, 50 người chấm 0 đến 6. NPS bằng bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "50"
              },
              {
                "id": "b",
                "text": "75"
              },
              {
                "id": "c",
                "text": "25"
              },
              {
                "id": "d",
                "text": "0"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "50% - 25% = 25. Người chấm 7 đến 8 không cộng cũng không trừ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mcs_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "AOV 150.000 đồng, 4 lần mỗi năm, tỷ lệ lãi 30%, ở lại 2 năm. CLV bằng bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "360.000 đồng"
              },
              {
                "id": "b",
                "text": "1.200.000 đồng"
              },
              {
                "id": "c",
                "text": "180.000 đồng"
              },
              {
                "id": "d",
                "text": "45.000 đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "150.000 × 4 × 30% × 2 = 360.000 đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mcs_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "20% khách trở thành khách quen (CLV 400.000 đồng), 80% mua một lần (lãi 50.000 đồng). Trung bình một khách mới đáng giá bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "225.000 đồng"
              },
              {
                "id": "b",
                "text": "400.000 đồng"
              },
              {
                "id": "c",
                "text": "80.000 đồng"
              },
              {
                "id": "d",
                "text": "120.000 đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "0,2 × 400.000 + 0,8 × 50.000 = 80.000 + 40.000 = 120.000 đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 13,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i06_team",
      "moduleId": "mcs_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Thưởng cái gì, bạn sẽ nhận được cái đó",
      "summary": "Tổ chức đội bán hàng nhiều kênh, KPI có trọng số và cách tính hoa hồng.",
      "externalUrl": "https://www.youtube.com/watch?v=f7t6qCxs46I",
      "contentText": "> Câu hỏi của bài: **Nhân viên quầy khuyên khách \"mua ở đây đi, đừng mua trên app\". Lỗi của họ hay của bảng lương?**\n\nHọc xong bài này, bạn chia việc cho một đội nhỏ, lập bảng KPI có trọng số và tính lương thưởng *(CLO1, CLO2, CLO3)*.\n\nĐề cương đặt mục tiêu \"xây dựng và quản lý đội ngũ bán hàng\" nhưng chưa có bài nào dạy việc đó. Chương này bổ sung bốn phần: con người, dự báo và kèm cặp, hàng hóa và vận hành, luật và thuế.\n\n## 1. Ai làm gì?\n\n| Vai trò | Việc chính | KPI phù hợp |\n| :--- | :--- | :--- |\n| Bán tại quầy | Tư vấn, mời nếm, lưu sở thích khách | Doanh thu, số món mỗi đơn |\n| Trực chat | Trả lời, chốt đơn, gỡ khiếu nại | Tỷ lệ chốt, thời gian trả lời |\n| Vận hành sàn | Gian hàng, mã giảm giá, quảng cáo | Lãi góp, tỷ lệ hủy |\n| Dẫn phát trực tiếp | Kịch bản, giới thiệu món | Đơn mỗi giờ sau hoàn |\n| Kho và đóng gói | Kiểm đếm, đóng, bàn giao | Đóng đúng, giao đúng hạn |\n\nCửa hàng nhỏ thường một người giữ hai vai. Điều cần tránh là **một việc không có ai chịu trách nhiệm**, hoặc hai người cùng chịu.\n\n## 2. KPI có trọng số\n\nChọn 5 đến 7 chỉ số trở xuống; tổng trọng số bằng 100%. Mỗi chỉ số cần có nguồn dữ liệu, và người bị chấm phải ảnh hưởng được đến nó.\n\n> [!EXAMPLE] Ví dụ 1: Bảng điểm tháng của anh Quang\n> **Doanh thu (40%):** đạt 125%, tính tối đa 120%: 40% × 120 = 48.\n>\n> **Trả lời trong 5 phút (20%):** 20% × 90 = 18.\n>\n> **Tỷ lệ hủy trong mức cho phép (20%):** 20% × 100 = 20.\n>\n> **CSAT (20%):** 20% × 95 = 19.\n>\n> **Tổng:** 105 điểm. Trần 120% giữ cho doanh thu không che hết ba việc còn lại.\n\n## 3. Lương và hoa hồng\n\n> [!EXAMPLE] Ví dụ 2: Hoa hồng hai bậc\n> **Quy định:** lương cứng 7 triệu đồng; 1,5% cho doanh thu đến chỉ tiêu 120 triệu; 2,5% cho phần vượt.\n>\n> **Thực đạt 150 triệu:** 120 × 1,5% = 1,8 triệu; 30 × 2,5% = 0,75 triệu; tổng thu nhập 7 + 1,8 + 0,75 = 9,55 triệu đồng.\n>\n> **Rút ra:** hoa hồng tính trên doanh thu khiến người bán thích giảm giá. Hãy trả trên đơn đã giao thành công, và trừ phần giảm giá vượt mức.\n\nVới xung đột \"quầy hay app\": hãy ghi nhận cho cả hai. Khách được quầy tư vấn rồi mua online bằng mã của cửa hàng thì quầy vẫn có điểm. Lương cứng của người làm đủ giờ phải bằng hoặc cao hơn lương tối thiểu vùng; kiểm tra mức đang áp dụng tại nơi bạn thuê.\n\n> [!WARNING] Phạt tiền nhân viên\n> Trừ lương để phạt là việc bị cấm trong quan hệ lao động ở Việt Nam. Hãy thưởng khi đạt thay vì phạt khi trượt, và viết công thức ra giấy trước đầu tháng.\n\n> Nguồn: [MISA AMIS, KPI cho nhân viên kinh doanh, 2026](https://amis.misa.vn/46094/kpi-cho-nhan-vien-kinh-doanh/); số liệu Vị Vườn là hư cấu.",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i06_pipeline",
      "moduleId": "mcs_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: \"Chắc chốt được\" là bao nhiêu phần trăm?",
      "summary": "Dự báo đơn quà công ty bằng phễu có xác suất và kèm nhân viên theo khung GROW.",
      "externalUrl": "https://www.youtube.com/watch?v=ppT3u0UAZ3M",
      "contentText": "> Câu hỏi của bài: **Anh Quang nói bốn công ty \"gần như chắc chắn\" mua 210 triệu đồng quà. Chị Vy nên đặt bao nhiêu hộp?**\n\nHọc xong bài này, bạn dự báo doanh thu theo xác suất, tính độ phủ và dẫn một buổi kèm 15 phút *(CLO2, CLO3, CLO4)*.\n\n## 1. Phễu có xác suất\n\nGán xác suất theo **việc khách đã làm**, không theo cảm giác của người bán.\n\n| Khách đã làm | Xác suất |\n| :--- | ---: |\n| Hỏi giá qua tin nhắn | 10% |\n| Nhận mẫu và báo giá | 25% |\n| Cho biết ngân sách, ngày cần, người duyệt | 50% |\n| Đồng ý giá, đang làm hợp đồng | 80% |\n\nBảng trên là ví dụ. Mỗi cửa hàng nên thay bằng tỷ lệ thật của mình sau vài mùa.\n\n> [!EXAMPLE] Ví dụ 1: Bốn đơn quà đang mở\n> **Ngân hàng (60 triệu, 80%):** 48 triệu đồng.\n>\n> **Công ty phần mềm (40 triệu, 50%):** 20 triệu đồng.\n>\n> **Nhà máy (80 triệu, 25%):** 20 triệu đồng.\n>\n> **Phòng khám (30 triệu, 10%):** 3 triệu đồng.\n>\n> **Rút ra:** tổng giá trị 210 triệu, nhưng dự báo chỉ 91 triệu, thiếu 9 triệu so với chỉ tiêu 100 triệu. Độ phủ 210 / 100 = 2,1 lần. Cần thêm một khách ở mức 25% trị giá 36 triệu, hoặc giúp nhà máy tiến một bước.\n\nHãy so lại dự báo với kết quả sau mỗi mùa. Người luôn dự báo cao hơn thực tế 30% không nói dối; họ cần bảng xác suất tốt hơn.\n\n## 2. Kèm nhân viên bằng GROW\n\n**Goal** (muốn đạt gì), **Reality** (đang ở đâu), **Options** (có những cách nào), **Will** (sẽ làm gì, bao giờ). Người kèm hỏi nhiều hơn nói.\n\n> [!EXAMPLE] Ví dụ 2: Mười lăm phút với bạn trực chat\n> **Goal:** \"Tháng này em muốn tỷ lệ chốt là bao nhiêu?\" \"Từ 17% lên 22%.\"\n>\n> **Reality:** \"Mình cùng đọc năm cuộc chat bị mất nhé. Em thấy điểm chung gì?\" \"Em gửi giá xong thì dừng.\"\n>\n> **Options:** \"Có thể làm gì khác?\" \"Hỏi mua để ăn hay để biếu, rồi gợi ý hai món.\"\n>\n> **Will:** \"Vậy từ mai em thử với mọi khách trong một tuần, thứ Sáu mình xem lại.\"\n>\n> **Rút ra:** một kỹ năng, một tuần, một ngày xem lại. Không có câu nào là \"em phải cố gắng hơn\".\n\n> [!TIP] Họp bán hàng 10 phút\n> Mỗi sáng, mỗi người trả lời ba câu: hôm qua được gì, hôm nay làm gì, đang vướng gì. Đứng họp, không mở máy tính, giải quyết vướng mắc sau cuộc họp.\n\n> Nguồn: [MISA AMIS, KPI cho nhân viên kinh doanh, 2026](https://amis.misa.vn/46094/kpi-cho-nhan-vien-kinh-doanh/); khung GROW được trình bày theo hiểu biết phổ biến trong ngành; số liệu là hư cấu.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i06_operations",
      "moduleId": "mcs_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Bán được mà không có hàng giao",
      "summary": "Điểm đặt hàng lại, tồn kho dùng chung, thực hiện đơn và hàng hoàn.",
      "externalUrl": "https://www.youtube.com/watch?v=Lfw5ZM6JizM",
      "contentText": "> Câu hỏi của bài: **Kho còn 200 gói xoài, mỗi ngày bán 24 gói. Đã đến lúc đặt hàng chưa?**\n\nHọc xong bài này, bạn tính điểm đặt hàng lại, chia kho cho nhiều kênh và giảm chi phí hàng hoàn *(CLO1, CLO2, CLO4)*.\n\n## 1. Điểm đặt hàng lại\n\n**Điểm đặt hàng lại = lượng bán mỗi ngày × số ngày chờ hàng + tồn kho an toàn.** Tồn kho an toàn phòng hai điều xấu cùng xảy ra: bán chạy hơn và hàng về trễ hơn.\n\n> [!EXAMPLE] Ví dụ 1: Gói xoài sấy 200 gam\n> **Bình thường:** 24 gói mỗi ngày × 5 ngày chờ = 120 gói.\n>\n> **Xấu nhất từng gặp:** 36 gói × 7 ngày = 252 gói. Tồn kho an toàn = 252 - 120 = 132 gói.\n>\n> **Điểm đặt hàng lại:** 120 + 132 = 252 gói.\n>\n> **Rút ra:** kho còn 200 gói nghĩa là đã trễ. Đặt ngay hôm nay, và nếu nhà cung cấp giao đúng 5 ngày thì còn 80 gói khi hàng về.\n\nVới hàng mùa vụ như hộp quà, hãy tính một lần cho cả mùa. Dự báo 1.200 hộp, cộng 10% dự phòng, trừ 300 hộp đang có: đặt 1.020 hộp. Vì sau Tết hộp quà khó bán, hãy chia hai đợt đặt và in thiệp rời thay vì in chữ Tết lên hộp.\n\n## 2. Một kho, nhiều kênh\n\n| Cách làm | Được | Mất |\n| :--- | :--- | :--- |\n| Chia cứng cho từng kênh | Không bán vượt | Kênh này hết, kênh kia ế |\n| Dùng chung, giữ lại một phần | Bán được nhiều hơn | Cần phần mềm đồng bộ |\n\nVị Vườn có 500 hộp quà, giữ lại 10% (50 hộp) không đưa lên bất kỳ kênh nào. Phần đệm này đỡ cho lúc phần mềm cập nhật chậm vài phút trong buổi phát trực tiếp.\n\n## 3. Từ đơn đặt đến tay khách, và chiều ngược lại\n\n1. **Xác nhận:** soát địa chỉ, ngày cần, ghi chú.\n2. **Lấy hàng và đóng:** quét mã, chụp ảnh hoặc quay video gói hàng.\n3. **Bàn giao:** ký số lượng với đơn vị vận chuyển.\n4. **Theo dõi:** báo khách khi trễ, trước khi khách hỏi.\n5. **Nhận hàng hoàn:** kiểm tra, phân loại bán lại hay hủy, ghi lý do.\n\n> [!EXAMPLE] Ví dụ 2: Giảm hàng hoàn thay vì giảm giá\n> **Hiện tại:** 5% đơn bị hoàn, mỗi đơn hoàn tốn 45.000 đồng. Với 1.000 đơn: 50 × 45.000 = 2.250.000 đồng.\n>\n> **Sau khi sửa ảnh và mô tả độ dẻo:** còn 3%: 30 × 45.000 = 1.350.000 đồng.\n>\n> **Rút ra:** tiết kiệm 900.000 đồng mỗi 1.000 đơn mà không cần thêm khách. Lý do hoàn là dữ liệu bán hàng quý, đừng chỉ ghi \"khách đổi ý\".\n\n> [!TIP] Xuất trước hàng hết hạn trước\n> Với thực phẩm, sắp lô gần hết hạn ra ngoài và ghi hạn dùng thật to trên thùng. Mỗi tuần kiểm đếm một phần năm số mã hàng thay vì chờ cuối năm đếm tất cả.\n\n> Nguồn: tổng hợp của ban biên tập; số liệu Vị Vườn là hư cấu.",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i06_law",
      "moduleId": "mcs_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.4: Luật và thuế người bán phải biết năm 2026",
      "summary": "Luật Thương mại điện tử 2025, quyền người mua, an toàn thực phẩm và thuế khi bán nhiều kênh.",
      "externalUrl": "https://www.youtube.com/watch?v=Ap49eTCUlgI",
      "contentText": "> Câu hỏi của bài: **Một bạn sinh viên bán bánh qua Facebook, doanh thu 700 triệu đồng một năm. Bạn ấy có phải nộp thuế và báo gì với cơ quan nào không?**\n\nHọc xong bài này, bạn lập danh sách việc phải làm về pháp lý cho một cửa hàng nhiều kênh và ước tính thuế ở mức cơ bản *(CLO1, CLO2, CLO5)*.\n\nNội dung dưới đây tóm tắt từ báo chí và trang của các hãng luật, đọc vào cuối tháng 12 năm 2026. Đây là kiến thức học tập, **không** thay cho ý kiến luật sư hoặc cơ quan thuế.\n\n## 1. Luật Thương mại điện tử\n\nLuật 122/2025 và Nghị định 248/2026 áp dụng từ ngày 1 tháng 7 năm 2026.\n\n| Bạn là | Việc chính phải làm |\n| :--- | :--- |\n| Người bán trên sàn | Cung cấp danh tính và thông tin hàng đúng, có giấy phép nếu mặt hàng cần, thu hồi hàng lỗi |\n| Người có website đặt hàng | Thông báo với Ủy ban nhân dân cấp tỉnh; công bố chính sách giao hàng, đổi trả, bảo mật |\n| Người bán thuê phát trực tiếp | Đưa giấy tờ của hàng cho người dẫn và nền tảng trước buổi phát |\n| Người dẫn phát trực tiếp | Xác thực danh tính, nói đúng tài liệu, không quảng cáo sai |\n| Người tiếp thị liên kết | Khai danh tính, từ chối hàng cấm, gỡ liên kết khi được yêu cầu |\n\n> [!EXAMPLE] Ví dụ 1: Soát một câu quảng cáo\n> **Câu gốc:** \"Xoài sấy không đường, trị tiểu đường, số 1 Việt Nam.\"\n>\n> **Ba lỗi:** nhãn ghi có đường; thực phẩm không được quảng cáo như thuốc; \"số 1\" không có tài liệu chứng minh.\n>\n> **Câu sửa:** \"Xoài sấy dẻo ít đường: 12 g đường thêm vào trong 100 g. Xem bảng thành phần ở ảnh 3.\"\n\n## 2. Quyền người mua và thực phẩm\n\n- **Bán từ xa** (tin nhắn, website, sàn): theo Luật Bảo vệ quyền lợi người tiêu dùng 2023, phải cho biết người bán là ai, hàng gì, tổng chi phí gồm phí giao, cách trả tiền và đổi trả, nơi khiếu nại.\n- **Thực phẩm đóng gói:** theo Nghị định 15/2018, nhiều sản phẩm được tự công bố, kèm phiếu kiểm nghiệm trong vòng 12 tháng; đổi tên, xuất xứ hoặc thành phần thì công bố lại.\n\n## 3. Thuế khi bán nhiều kênh\n\nTừ ngày 1 tháng 1 năm 2026, ngưỡng doanh thu không chịu thuế của hộ, cá nhân kinh doanh được các nguồn chúng tôi đọc nêu là **1 tỷ đồng một năm**, cộng **mọi kênh** lại.\n\n| Doanh thu cả năm | Thuế giá trị gia tăng (hàng hóa) | Thuế thu nhập cá nhân |\n| :--- | :--- | :--- |\n| Đến 1 tỷ đồng | 0 | 0 |\n| Trên 1 đến 3 tỷ đồng | 1% | Chọn: 0,5% phần vượt 1 tỷ, hoặc 15% trên lãi |\n| Trên 3 tỷ đồng | 1% | Tính trên lãi, phải có sổ sách |\n\n> [!EXAMPLE] Ví dụ 2: Hai người bán\n> **Bạn sinh viên, 700 triệu đồng, trong đó sàn đã khấu trừ:** nếu toàn bộ bán qua sàn có đặt hàng và thanh toán, sàn đã giữ 1,5%, tức 10,5 triệu đồng. Doanh thu dưới ngưỡng nên có thể làm thủ tục bù trừ hoặc hoàn. Nếu bán qua Facebook và nhận chuyển khoản thì không có ai khấu trừ hộ; bạn tự thông báo doanh thu với cơ quan thuế.\n>\n> **Một shop 2 tỷ đồng:** thuế giá trị gia tăng 1% là 20 triệu; thuế thu nhập theo cách 0,5% trên phần vượt 1 tỷ là 5 triệu; tổng 25 triệu đồng, trừ đi phần sàn đã khấu trừ.\n>\n> **Vị Vườn:** 4,8 tỷ đồng, trên 3 tỷ, nên tính thuế thu nhập trên lãi và cần sổ sách, hóa đơn điện tử đầy đủ. Đây là lúc nên thuê dịch vụ kế toán.\n\n> [!WARNING] Luật đang đổi nhanh\n> Trước khi mở shop, đọc lại quy định đang có hiệu lực tại cổng thông tin của cơ quan thuế và Bộ Công Thương. Đừng dùng tài khoản của người khác để chia nhỏ doanh thu; đó là hành vi trốn thuế, không phải mẹo.\n\n> Nguồn: [Báo Công Thương, điểm mới của Luật Thương mại điện tử](https://congthuong.vn/luat-thuong-mai-dien-tu-hieu-luc-tu-1-7-nhung-diem-moi-can-luu-y-463636.html); [Luật Taga, thuế khi sàn khấu trừ thay](https://luattaga.vn/blog/thue-cho-nguoi-ban-hang-online-san-khau-tru-thay); [NKK, thuế bán hàng online 2026](https://nkk.com.vn/vi/quy-dinh-thue-ban-hang-online-2026); [VNEN, tự công bố sản phẩm thực phẩm 2026](https://vnen.vn/bai-viet/tu-cong-bo-san-pham-thuc-pham-2026-nghi-dinh-15-2018)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Mỗi ngày bán 15 hộp, chờ hàng 4 ngày; lúc xấu nhất bán 20 hộp mỗi ngày và chờ 6 ngày. Tính tồn kho an toàn và điểm đặt hàng lại.\n2. Lương cứng 6 triệu đồng, chỉ tiêu 100 triệu, hoa hồng 2% đến chỉ tiêu và 3% cho phần vượt. Đạt 130 triệu thì thu nhập bao nhiêu?\n3. Một shop bán hàng hóa có doanh thu cả năm 1,6 tỷ đồng và chọn cách tính 0,5%. Ước tính tổng thuế.\n\n> [!NOTE] Đáp án\n> Câu 1: tồn kho an toàn 120 - 60 = 60 hộp; điểm đặt hàng lại 60 + 60 = 120 hộp. Câu 2: 6 + 2 + 0,9 = 8,9 triệu đồng. Câu 3: 16 triệu thuế giá trị gia tăng cộng 0,5% × 600 triệu = 3 triệu, tổng 19 triệu đồng, trước khi trừ phần sàn đã giữ.",
      "config": {},
      "estimatedMinutes": 34,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i06_fc",
      "moduleId": "mcs_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Đội ngũ, vận hành và pháp lý (8 thẻ)",
      "summary": "KPI, dự báo, kèm cặp, tồn kho, luật và thuế.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mcs_fc06_1",
            "front": "Điểm KPI",
            "back": "Tổng của trọng số × mức hoàn thành"
          },
          {
            "id": "mcs_fc06_2",
            "front": "Phễu có xác suất",
            "back": "Tổng của giá trị từng đơn × xác suất chốt"
          },
          {
            "id": "mcs_fc06_3",
            "front": "Độ phủ phễu",
            "back": "Tổng giá trị đơn đang mở / chỉ tiêu"
          },
          {
            "id": "mcs_fc06_4",
            "front": "GROW",
            "back": "Mục tiêu, hiện trạng, lựa chọn, cam kết"
          },
          {
            "id": "mcs_fc06_5",
            "front": "Điểm đặt hàng lại",
            "back": "Bán mỗi ngày × số ngày chờ + tồn kho an toàn"
          },
          {
            "id": "mcs_fc06_6",
            "front": "Tồn kho an toàn",
            "back": "Phần phòng khi bán nhanh hơn và hàng về trễ hơn"
          },
          {
            "id": "mcs_fc06_7",
            "front": "Ngưỡng thuế 2026 của hộ kinh doanh",
            "back": "1 tỷ đồng doanh thu mỗi năm, cộng mọi kênh"
          },
          {
            "id": "mcs_fc06_8",
            "front": "Khấu trừ của sàn với hàng hóa",
            "back": "1,5% doanh thu: 1% giá trị gia tăng và 0,5% thu nhập"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i06_quiz",
      "moduleId": "mcs_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Đội ngũ, vận hành và pháp lý (9 câu • 15 phút)",
      "summary": "Kiểm tra KPI, hoa hồng, dự báo, tồn kho, luật và thuế.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "mcs_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong khung GROW, chữ R hỏi điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Phần thưởng là gì"
              },
              {
                "id": "b",
                "text": "Hiện đang ở đâu"
              },
              {
                "id": "c",
                "text": "Ai chịu trách nhiệm"
              },
              {
                "id": "d",
                "text": "Rủi ro nào lớn nhất"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "R là Reality, tức hiện trạng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mcs_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Luật Thương mại điện tử 122/2025 có hiệu lực từ khi nào?",
            "options": [
              {
                "id": "a",
                "text": "1/7/2026"
              },
              {
                "id": "b",
                "text": "1/1/2024"
              },
              {
                "id": "c",
                "text": "1/1/2028"
              },
              {
                "id": "d",
                "text": "1/7/2020"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Luật được hướng dẫn bởi Nghị định 248/2026.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mcs_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nên trả hoa hồng trên đơn đã giao thành công?",
            "options": [
              {
                "id": "a",
                "text": "Để trả ít hơn cho nhân viên"
              },
              {
                "id": "b",
                "text": "Vì luật bắt buộc"
              },
              {
                "id": "c",
                "text": "Để nhân viên không ép chốt những đơn rồi bị hủy"
              },
              {
                "id": "d",
                "text": "Để bỏ được KPI"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thưởng trên đơn đặt khuyến khích chốt bằng mọi giá, kể cả đơn sẽ hoàn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mcs_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Khách quầy được tư vấn xong thì mua trên app. Cách thưởng nào giảm xung đột kênh?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ tính cho app"
              },
              {
                "id": "b",
                "text": "Phạt quầy vì mất khách"
              },
              {
                "id": "c",
                "text": "Cấm khách mua trên app"
              },
              {
                "id": "d",
                "text": "Ghi điểm cho quầy qua mã của cửa hàng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khi cả hai nơi được ghi nhận, nhân viên quầy không còn lý do cản khách.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mcs_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Câu quảng cáo nào phù hợp cho xoài sấy có thêm đường?",
            "options": [
              {
                "id": "a",
                "text": "\"Hoàn toàn không đường\""
              },
              {
                "id": "b",
                "text": "\"Ít đường, xem bảng thành phần ở ảnh 3\""
              },
              {
                "id": "c",
                "text": "\"Chữa tiểu đường\""
              },
              {
                "id": "d",
                "text": "\"Tốt nhất thế giới\""
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu này khớp với nhãn và cho khách tự kiểm tra.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mcs_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Đơn 100 triệu đồng xác suất 60%, đơn 50 triệu xác suất 20%, đơn 40 triệu xác suất 50%. Dự báo là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "190 triệu đồng"
              },
              {
                "id": "b",
                "text": "130 triệu đồng"
              },
              {
                "id": "c",
                "text": "90 triệu đồng"
              },
              {
                "id": "d",
                "text": "60 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "60 + 10 + 20 = 90 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mcs_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Mỗi ngày bán 30 gói, chờ hàng 4 ngày, tồn kho an toàn 50 gói. Điểm đặt hàng lại là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "170 gói"
              },
              {
                "id": "b",
                "text": "120 gói"
              },
              {
                "id": "c",
                "text": "200 gói"
              },
              {
                "id": "d",
                "text": "84 gói"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "30 × 4 + 50 = 170 gói.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mcs_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Lương cứng 7 triệu đồng, hoa hồng 1,5% đến chỉ tiêu 100 triệu, 2,5% cho phần vượt. Bán được 140 triệu thì thu nhập là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "8,5 triệu đồng"
              },
              {
                "id": "b",
                "text": "9,1 triệu đồng"
              },
              {
                "id": "c",
                "text": "10,5 triệu đồng"
              },
              {
                "id": "d",
                "text": "9,5 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "7 + 1,5 + 40 × 2,5% = 7 + 1,5 + 1 = 9,5 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mcs_q06_9",
            "type": "SINGLE_CHOICE",
            "content": "Hộ bán hàng hóa có doanh thu 1,4 tỷ đồng một năm, chọn cách 0,5% trên phần vượt 1 tỷ, thuế giá trị gia tăng 1%. Tổng thuế ước tính là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "21 triệu đồng"
              },
              {
                "id": "b",
                "text": "16 triệu đồng"
              },
              {
                "id": "c",
                "text": "6 triệu đồng"
              },
              {
                "id": "d",
                "text": "14 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "1.400 × 1% = 14 triệu; 400 × 0,5% = 2 triệu; tổng 16 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i06_present",
      "moduleId": "mcs_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, nhóm: Một dịp bán hàng, một kế hoạch có lãi",
      "summary": "Tuần 4 đến 6: chỉ tiêu, lãi góp mỗi đơn, trình diễn công cụ và thuyết trình 12 phút.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-0 (không dùng AI khi trình bày và trả lời câu hỏi).** Khi chuẩn bị, nhóm được dùng AI để gợi ý cấu trúc và kiểm tra chính tả, nhưng số liệu, phép tính và lựa chọn phải do nhóm tự làm. Trang chiếu cuối ghi rõ AI đã giúp việc gì.\n\n## Yêu cầu\n\nVẫn nhóm cũ và doanh nghiệp cũ, chuẩn bị từ tuần 4, trình bày ở tuần 6. Đề tài **Một dịp bán hàng, một kế hoạch có lãi** *(CLO1, CLO2, CLO3, CLO4)*:\n\n1. **Chỉ tiêu theo kênh** cho một dịp cụ thể, có phép tính ngược phễu cho ít nhất một kênh (Bài 4.1).\n2. **Lãi góp mỗi đơn** ở ít nhất hai kênh, dùng phí đang áp dụng và ghi ngày tra (Bài 4.5).\n3. **Trình diễn một công cụ** trong 2 phút: bảng tính, bản dùng thử của phần mềm bán hàng, hoặc trang quản lý gian hàng, dùng dữ liệu giả.\n4. **Một mẩu nội dung và một đoạn chat** xử lý lời từ chối, do nhóm viết và diễn.\n5. **Mốc dừng:** ngày nào xem số, thấp hơn mức nào thì đổi hướng.\n6. **Trình bày 12 phút, hỏi đáp 8 phút.** Mọi thành viên đều nói và đều trả lời được câu hỏi về cả bài.\n\n**Sản phẩm:** 10 đến 12 trang chiếu, bảng tính lãi góp, bảng phân công. Số trang và thời lượng là gợi ý của khóa mở; nếu học tại trường, hãy theo yêu cầu của giảng viên. Học một mình thì quay video 8 phút.\n\n> [!TIP] Đưa con số khó nghe lên trước\n> Nếu một kênh đang lỗ, hãy nói ở phút đầu tiên. Người nghe tin nhóm dám nhìn thẳng vào số, và phần còn lại của bài là cách sửa.\n\n> [!WARNING] Không làm lộ dữ liệu khi trình diễn\n> Không mở tài khoản thật của chủ shop trên màn hình lớn, không hiện tên và số điện thoại khách, không đăng quảng cáo hay đặt đơn thật chỉ để minh họa.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Hình thức trang chiếu (CLO3)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Ít chữ, bảng và biểu đồ dễ đọc, thống nhất, không lỗi chính tả."
          },
          {
            "criterion": "Nội dung (CLO1, CLO2, CLO4)",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Số liệu có ngày, nhận định riêng, phép tính đúng, kế hoạch làm được và có mốc dừng."
          },
          {
            "criterion": "Công cụ hỗ trợ (CLO3)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Trình diễn một công cụ chạy được với dữ liệu giả, giải thích vì sao chọn."
          },
          {
            "criterion": "Kỹ năng trình bày và trả lời (CLO3)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Nói rõ, nhìn người nghe, mọi thành viên đều nói và trả lời đúng trọng tâm."
          },
          {
            "criterion": "Thời gian (CLO5)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đúng 12 phút, chênh lệch không quá 1 phút."
          }
        ]
      },
      "estimatedMinutes": 300,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i07_observe",
      "moduleId": "mcs_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Đi mua hàng như một người lạ",
      "summary": "Thực hành quan sát một doanh nghiệp tại cửa hàng, trên mạng xã hội và trên sàn.",
      "externalUrl": "https://www.youtube.com/watch?v=P6QBsrJKH9g",
      "contentText": "> Câu hỏi của bài: **Cùng một thương hiệu, cùng một món, vì sao ba nơi báo ba giá và trả lời ba kiểu?**\n\nHọc xong bài này, bạn thu thập bằng chứng tại ba kênh của một doanh nghiệp thật và chỉ ra hai điểm đứt *(CLO2, CLO3, CLO5)*.\n\n## 1. Chuẩn bị\n\nChọn một doanh nghiệp có đủ ba kênh: cửa hàng, mạng xã hội và gian hàng trên sàn. Nhóm 4 đến 5 người chia vai: người mua tại quầy, người nhắn tin, người đặt thử giỏ hàng trên sàn, người ghi chép. Mọi người dùng **cùng một món** và **cùng một câu hỏi** để so sánh được.\n\n> [!WARNING] Quan sát có đạo đức\n> Không ghi âm, quay mặt nhân viên khi chưa xin phép. Không đặt đơn rồi bỏ. Hỏi ngắn, đúng lúc vắng khách, và nếu được hỏi thì nói thật mình là sinh viên. Trong báo cáo, gọi \"nhân viên A\", không ghi tên thật.\n\n## 2. Phiếu quan sát\n\n| Điều cần ghi | Cửa hàng | Mạng xã hội | Sàn |\n| :--- | :--- | :--- | :--- |\n| Giá và phí thêm | | | |\n| Thời gian chờ được trả lời | | | |\n| Câu trả lời cho cùng một câu hỏi | | | |\n| Thông tin người bán, đổi trả | | | |\n| Gợi ý sang kênh khác | | | |\n| Điều làm bạn muốn mua | | | |\n| Điều làm bạn muốn bỏ đi | | | |\n\n> [!EXAMPLE] Ví dụ 1: Phiếu điền thử với Vị Vườn\n> **Giá gói 200 gam:** cả ba nơi 89.000 đồng; trong buổi phát trực tiếp là 79.000.\n>\n> **Chờ trả lời:** quầy 1 phút, Zalo 4 phút, chat trên sàn 3 giờ.\n>\n> **Câu hỏi \"Có đổi vị được không?\":** quầy nói được trong 3 ngày; sàn trả lời \"theo chính sách sàn\"; Zalo nói không.\n>\n> **Rút ra:** điểm đứt không phải giá mà là **chính sách đổi hàng**. Việc sửa: một câu trả lời chung, viết vào bộ câu mẫu của cả ba kênh.\n\n## 3. Từ quan sát đến nhận định\n\nViết hai cột tách biệt: **điều đã thấy** và **điều mình đoán**. \"Nhân viên trả lời sau 3 giờ\" là quan sát. \"Shop thiếu người\" là phỏng đoán, cần hỏi lại hoặc quan sát thêm vào giờ khác. Mỗi kênh nên thử ít nhất hai lần, một lần giờ cao điểm và một lần giờ vắng.\n\n**Sản phẩm nộp:** phiếu quan sát, ba ảnh chụp màn hình đã che tên người khác, hai điểm đứt và một đề xuất sửa trong 200 từ. Phần này dùng lại cho Bài tập 3.\n\n> [!TIP] Nếu không đến được cửa hàng\n> Gọi điện hỏi giờ mở cửa và cách đổi hàng, xem ảnh khách chụp trên bản đồ, rồi ghi rõ trong báo cáo rằng bạn không quan sát trực tiếp.\n\n> Nguồn: phiếu quan sát do ban biên tập soạn; số liệu Vị Vườn là hư cấu.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i07_tetplan",
      "moduleId": "mcs_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Lập kế hoạch bán hàng mùa Tết",
      "summary": "Thực hành: ghép chỉ tiêu, lịch, hàng, người, tiền và mốc dừng thành một kế hoạch.",
      "externalUrl": "https://www.youtube.com/watch?v=HWlPkHAa87k",
      "contentText": "> Câu hỏi của bài: **Mùng 1 Tết là ngày 6 tháng 2 năm 2027. Ngày cuối cùng nên nhận đơn giao đi tỉnh là ngày nào?**\n\nHọc xong bài này, bạn viết kế hoạch bán hàng cho một dịp lễ, có lịch lùi, bảng lãi lỗ và mốc dừng *(CLO1, CLO3, CLO4)*.\n\n## 1. Đọc mùa vụ trước khi viết\n\nTết Đinh Mùi: giao thừa là 5 tháng 2 năm 2027, mùng 1 là thứ Bảy 6 tháng 2. Một bài báo tháng 12 năm 2026 (nội dung có tài trợ của Shopee) dẫn NielsenIQ rằng 94% người tiêu dùng thành thị tìm hiểu mua sắm Tết qua kênh trực tuyến và truyền thông, 75% dự định mua qua thương mại điện tử. Số liệu do bên có lợi ích tài trợ nên chỉ dùng làm gợi ý; lịch sử bán của chính bạn đáng tin hơn.\n\n## 2. Lịch lùi từ ngày Tết\n\n| Mốc | Việc | Người lo |\n| :--- | :--- | :--- |\n| Trước 29/12 | Chốt giá, ảnh, hộp, đợt đặt hàng 1 | Vy |\n| 29/12 - 11/1 | Quà công ty: báo giá, gửi mẫu; phát trực tiếp giới thiệu vị | Quang |\n| 11/1 | **Mốc kiểm tra**: hết ngày 14, xem doanh thu và tồn kho | Vy, Quang |\n| 12/1 - 25/1 | Cao điểm combo; đợt đặt hàng 2 | Cả đội |\n| 26/1 - 1/2 | Chỉ nhận đơn kịp giao; ngày 1/2 là hạn gửi đi tỉnh | Kho |\n| 2/2 - 5/2 | Bán tại quầy, giao nội thành; dọn hàng mùa vụ | Cửa hàng |\n\nNgày 1 tháng 2 cách mùng 1 năm ngày. Hãy hỏi lịch nghỉ Tết của đơn vị vận chuyển trước khi hứa với khách, và ghi hạn đó ngay trên trang sản phẩm.\n\n## 3. Bảng lãi lỗ và mốc dừng\n\n> [!EXAMPLE] Ví dụ 1: Mùa Tết của Vị Vườn trên một trang\n> **Lãi góp:** 900 triệu × 28% = 252 triệu đồng (36% trước tiếp thị, trừ 8% tiếp thị).\n>\n> **Chi phí cố định của mùa:** nhân sự thời vụ 36, quầy bên ngoài 24, chụp ảnh 12, thuê nhà và lương 75, cộng 147 triệu đồng.\n>\n> **Lãi:** 252 - 147 = 105 triệu đồng.\n>\n> **Hòa vốn:** 147 / 0,28 = 525 triệu đồng, tức 58% chỉ tiêu.\n>\n> **Mốc dừng:** hết ngày 11 tháng 1 mà dưới 270 triệu đồng (30% chỉ tiêu) thì hủy đợt đặt hộp thứ hai, bớt quầy bên ngoài và dồn sức cho khách cũ.\n\n> [!TIP] Viết mốc dừng khi còn bình tĩnh\n> Giữa mùa, ai cũng tin tuần sau sẽ khá hơn. Con số viết từ trước giúp cả nhóm đổi hướng mà không phải tranh cãi ai đúng ai sai.\n\n## 4. Việc của nhóm bạn\n\nChọn một doanh nghiệp (có thể là doanh nghiệp ở Bài 7.1) và một dịp: 8/3, 30/4, khai giảng, Trung thu, 20/11 hoặc Tết. Nộp kế hoạch hai trang gồm sáu mục ở Bài 4.1, một lịch lùi, một bảng lãi lỗ và một mốc dừng. Số nào là giả định thì đánh dấu và nêu vì sao chọn số đó.\n\n> Nguồn: [Thư Viện Pháp Luật, lịch Tết Đinh Mùi 2027](https://thuvienphapluat.vn/phap-luat/tet-nguyen-dan-2027-tet-am-lich-2027-la-ngay-nao-duong-lich-lich-nghi-tet-dinh-mui-2027-moi-nhat-305968.html); [Thanh Niên, mùa mua sắm Tết 2027, 24/12/2026 (nội dung tài trợ)](https://thanhnien.vn/mua-mua-sam-tet-2027-khoi-dong-som-tren-thuong-mai-dien-tu-1852612241625251.htm); số liệu Vị Vườn là hư cấu.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i07_review",
      "moduleId": "mcs_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.3: Mùa bán đã qua, bài học ở lại",
      "summary": "Thực hành: so kế hoạch với thực tế, tìm nguyên nhân và viết báo cáo một trang.",
      "externalUrl": "https://www.youtube.com/watch?v=xCkdHpBPgCU",
      "contentText": "> Câu hỏi của bài: **Đạt 94% chỉ tiêu là thành công hay thất bại?**\n\nHọc xong bài này, bạn phân tích chênh lệch theo kênh, tách nguyên nhân và viết ba quyết định cho mùa sau *(CLO2, CLO4, CLO5)*.\n\nSố liệu dưới đây là **kết quả giả định** của mùa Tết ở Vị Vườn, soạn sẵn để luyện tập.\n\n## 1. Kế hoạch và thực tế\n\n| Kênh | Kế hoạch (triệu đồng) | Thực tế | Mức đạt |\n| :--- | ---: | ---: | ---: |\n| Cửa hàng | 300 | 315 | 105% |\n| Shopee | 220 | 231 | 105% |\n| TikTok Shop | 200 | 150 | 75% |\n| Quà công ty và Zalo | 135 | 114 | 84% |\n| Website | 45 | 36 | 80% |\n| **Cộng** | **900** | **846** | **94%** |\n\n> [!EXAMPLE] Ví dụ 1: Lãi thật của mùa Tết\n> **Tiếp thị:** kế hoạch 72 triệu (8%), thực chi 84,6 triệu (10% của 846).\n>\n> **Lãi góp:** (36% - 10%) × 846 = 219,96, khoảng 220 triệu đồng.\n>\n> **Lãi:** 220 - 147 = 73 triệu, so với kế hoạch 105 triệu, tức chỉ đạt 70%.\n>\n> **Rút ra:** doanh thu hụt 6% nhưng lãi hụt 30%. Câu trả lời cho câu hỏi đầu bài: có lãi, vượt xa hòa vốn, nhưng chi tiếp thị đã vượt tay.\n\n## 2. Hỏi \"vì sao\" đến khi có việc để làm\n\n> [!EXAMPLE] Ví dụ 2: TikTok Shop hụt 50 triệu đồng\n> **Tách số:** kế hoạch 1.000 đơn × 200.000 đồng; thực tế 1.000 đơn × 150.000 đồng. Số đơn đủ, **giá trị mỗi đơn** thiếu.\n>\n> **Vì sao đơn nhỏ?** người xem mua một gói giá 79.000 đồng thay vì combo.\n>\n> **Vì sao không mua combo?** combo chỉ được giới thiệu ở phút 50, khi phần lớn người xem đã rời đi.\n>\n> **Việc cho mùa sau:** đưa combo lên phút 10 và phút 35; chỉ giảm giá khi mua từ hai gói.\n\nĐừng dừng ở \"thị trường khó\" hay \"nhân viên chưa cố gắng\". Hai câu đó không cho ai việc gì để làm.\n\n## 3. Báo cáo một trang\n\n1. **Kết quả:** ba con số so với kế hoạch (doanh thu, lãi, tỷ lệ hủy).\n2. **Điều làm tốt, sẽ lặp lại:** tối đa ba điều, kèm bằng chứng.\n3. **Điều chưa tốt, sẽ sửa:** tối đa ba điều, kèm nguyên nhân gốc.\n4. **Quyết định:** ai làm gì, trước ngày nào.\n5. **Điều chưa biết:** một câu hỏi cần thử ở mùa sau.\n\n> [!TIP] Họp nhìn lại trong bảy ngày\n> Sau Tết một tháng, không ai nhớ vì sao đơn ngày 20 tháng 1 bị trễ. Hãy ghi nhật ký ba dòng mỗi ngày trong mùa bán và họp ngay tuần đầu làm việc lại.\n\n> [!WARNING] Một mùa không chứng minh được nguyên nhân\n> Shopee vượt 5% có thể do ảnh mới, do sàn chạy chương trình riêng, hoặc do đối thủ hết hàng. Viết \"có thể do\" và nghĩ cách thử, thay vì viết \"nhờ ảnh mới\".\n\n> Nguồn: bảng kết quả do ban biên tập soạn cho luyện tập; số liệu Vị Vườn là hư cấu.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Một mùa bán có kế hoạch 400 triệu đồng, thực tế 360 triệu; lãi góp sau tiếp thị 25%; chi phí cố định 60 triệu. Tính mức đạt, lãi và điểm hòa vốn.\n2. Kế hoạch 500 đơn × 200.000 đồng, thực tế 400 đơn × 225.000 đồng. Doanh thu hụt vì số đơn hay vì giá trị đơn?\n3. Sửa câu báo cáo \"Tháng này bán kém do nhân viên thiếu cố gắng\" thành một câu có việc để làm.\n\n> [!NOTE] Đáp án\n> Câu 1: đạt 90%; lãi 360 × 25% - 60 = 30 triệu đồng; hòa vốn 60 / 0,25 = 240 triệu đồng. Câu 2: kế hoạch 100 triệu, thực tế 90 triệu; giá trị đơn tăng, số đơn giảm 20%, nên vấn đề nằm ở số đơn. Câu 3: ví dụ: \"Tin nhắn sau 20 giờ chờ trung bình 9 giờ mới được trả lời; từ tuần sau có ca trực tối đến 22 giờ, xem lại tỷ lệ chốt sau hai tuần.\"",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i07_fc",
      "moduleId": "mcs_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 7: Thực hành tổng hợp (7 thẻ)",
      "summary": "Quan sát kênh, kế hoạch mùa vụ và nhìn lại.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mcs_fc07_1",
            "front": "Khách hàng bí mật",
            "back": "Đi mua như khách bình thường để ghi lại trải nghiệm thật, không gây phiền"
          },
          {
            "id": "mcs_fc07_2",
            "front": "Quan sát và phỏng đoán",
            "back": "Điều đã thấy và ghi được; điều mình suy ra và cần kiểm tra"
          },
          {
            "id": "mcs_fc07_3",
            "front": "Lịch lùi",
            "back": "Xếp việc từ ngày cuối cùng ngược về hôm nay"
          },
          {
            "id": "mcs_fc07_4",
            "front": "Mốc dừng",
            "back": "Con số viết từ trước, thấp hơn thì đổi hướng"
          },
          {
            "id": "mcs_fc07_5",
            "front": "Hòa vốn của một mùa bán",
            "back": "Chi phí cố định của mùa / tỷ lệ lãi góp sau tiếp thị"
          },
          {
            "id": "mcs_fc07_6",
            "front": "Tách chênh lệch doanh thu",
            "back": "Xem do số đơn hay do giá trị mỗi đơn"
          },
          {
            "id": "mcs_fc07_7",
            "front": "Nguyên nhân gốc",
            "back": "Điều mà sửa nó thì lỗi không lặp lại"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i07_quiz",
      "moduleId": "mcs_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 7: Thực hành tổng hợp (8 câu • 13 phút)",
      "summary": "Kiểm tra quan sát, lập kế hoạch mùa vụ và phân tích kết quả.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 13,
        "questions": [
          {
            "id": "mcs_q07_1",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là quan sát chứ không phải phỏng đoán?",
            "options": [
              {
                "id": "a",
                "text": "Shop thiếu nhân viên"
              },
              {
                "id": "b",
                "text": "Khách không thích bao bì"
              },
              {
                "id": "c",
                "text": "Tin nhắn được trả lời sau 3 giờ"
              },
              {
                "id": "d",
                "text": "Nhân viên không quan tâm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thời gian trả lời đo được; ba câu còn lại là cách giải thích cần kiểm tra.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mcs_q07_2",
            "type": "SINGLE_CHOICE",
            "content": "Mốc dừng nên được viết khi nào?",
            "options": [
              {
                "id": "a",
                "text": "Trước khi mùa bán bắt đầu"
              },
              {
                "id": "b",
                "text": "Khi đã lỗ"
              },
              {
                "id": "c",
                "text": "Sau khi mùa bán kết thúc"
              },
              {
                "id": "d",
                "text": "Khi đối thủ dừng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Viết trước thì quyết định dựa trên con số, không dựa trên cảm xúc giữa mùa.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mcs_q07_3",
            "type": "SINGLE_CHOICE",
            "content": "Khi đóng vai khách để quan sát, việc nào không nên làm?",
            "options": [
              {
                "id": "a",
                "text": "Dùng cùng một câu hỏi cho ba kênh"
              },
              {
                "id": "b",
                "text": "Quay mặt nhân viên khi chưa xin phép"
              },
              {
                "id": "c",
                "text": "Ghi giờ hỏi và giờ được trả lời"
              },
              {
                "id": "d",
                "text": "Thử vào hai khung giờ khác nhau"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hình ảnh là dữ liệu cá nhân; cần xin phép trước.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mcs_q07_4",
            "type": "SINGLE_CHOICE",
            "content": "Số đơn đạt đúng kế hoạch nhưng doanh thu chỉ đạt 75%. Nguyên nhân nằm ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "Lượt truy cập giảm"
              },
              {
                "id": "b",
                "text": "Tỷ lệ chuyển đổi giảm"
              },
              {
                "id": "c",
                "text": "Chi phí cố định tăng"
              },
              {
                "id": "d",
                "text": "Giá trị mỗi đơn thấp hơn dự tính"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Doanh thu = số đơn × giá trị đơn. Số đơn đủ thì phần thiếu nằm ở giá trị đơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mcs_q07_5",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào trong báo cáo nhìn lại giúp mùa sau tốt hơn?",
            "options": [
              {
                "id": "a",
                "text": "\"Mọi người cần cố gắng hơn.\""
              },
              {
                "id": "b",
                "text": "\"Thị trường năm nay khó.\""
              },
              {
                "id": "c",
                "text": "\"Nhờ ảnh mới nên bán chạy.\""
              },
              {
                "id": "d",
                "text": "\"Từ 15/12, Quang kiểm tra lịch nghỉ của đơn vị vận chuyển.\""
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Có người làm, việc cụ thể và thời điểm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mcs_q07_6",
            "type": "SINGLE_CHOICE",
            "content": "Chi phí cố định của mùa bán là 84 triệu đồng, lãi góp sau tiếp thị 30%. Doanh thu hòa vốn là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "25,2 triệu đồng"
              },
              {
                "id": "b",
                "text": "120 triệu đồng"
              },
              {
                "id": "c",
                "text": "280 triệu đồng"
              },
              {
                "id": "d",
                "text": "252 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "84 / 0,3 = 280 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mcs_q07_7",
            "type": "SINGLE_CHOICE",
            "content": "Doanh thu kế hoạch 500 triệu đồng, lãi góp 28%, chi phí cố định 90 triệu. Lãi dự kiến là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "50 triệu đồng"
              },
              {
                "id": "b",
                "text": "140 triệu đồng"
              },
              {
                "id": "c",
                "text": "410 triệu đồng"
              },
              {
                "id": "d",
                "text": "115 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "500 × 28% = 140; 140 - 90 = 50 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mcs_q07_8",
            "type": "SINGLE_CHOICE",
            "content": "Doanh thu thực tế 800 triệu đồng, lãi góp trước tiếp thị 35%, chi tiếp thị 80 triệu, chi phí cố định 150 triệu. Lãi là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "130 triệu đồng"
              },
              {
                "id": "b",
                "text": "50 triệu đồng"
              },
              {
                "id": "c",
                "text": "200 triệu đồng"
              },
              {
                "id": "d",
                "text": "280 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "800 × 35% = 280; 280 - 80 - 150 = 50 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          }
        ]
      },
      "estimatedMinutes": 13,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i07_essay",
      "moduleId": "mcs_m07",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 3, nhóm: Tiểu luận và kế hoạch 90 ngày",
      "summary": "Tuần 7: tiểu luận 2.500 đến 3.500 từ về bán hàng đa kênh của một doanh nghiệp, kèm kế hoạch cải thiện 90 ngày.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để hỏi lại khái niệm, gợi ý dàn ý và kiểm tra chính tả. Lập luận, số liệu, quan sát và câu chữ của bài phải là của nhóm. Cuối bài ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nBài nhóm cuối kỳ, làm trong tuần 7. Viết tiểu luận **2.500 đến 3.500 từ**: **Hoạt động bán hàng đa phương tiện của một doanh nghiệp và kế hoạch cải thiện trong 90 ngày** *(CLO1, CLO2, CLO3, CLO4, CLO5)*.\n\n**Bố cục gợi ý:**\n\n1. **Mở đầu (10%):** doanh nghiệp nào, vấn đề gì, vì sao đáng giải quyết lúc này.\n2. **Cơ sở (10%):** hai đến ba khái niệm thật sự dùng ở phần sau.\n3. **Hiện trạng (30%):** phiếu quan sát ba kênh ở Bài 7.1, hành trình khách, lãi góp mỗi đơn, hai điểm đứt.\n4. **Kế hoạch 90 ngày (35%):** chỉ tiêu, lịch, người phụ trách, ngân sách, chăm sóc khách, bảng lãi lỗ và mốc dừng.\n5. **Kết luận và điều đã học (15%):** trả lời vấn đề ở phần mở đầu, nêu giới hạn, mỗi người viết 80 từ về điều sẽ tự học tiếp.\n\n**Nguồn:** ít nhất sáu nguồn theo APA 7, gồm một văn bản hoặc bài viết về quy định đang áp dụng và một nguồn số liệu có ngày. Ít nhất một phép tính phải do nhóm tự làm, trình bày để người khác tính lại được.\n\n**Đóng góp cá nhân:** kèm bảng ghi mỗi người viết phần nào, bao nhiêu giờ, cả nhóm cùng ký. Đề cương chấm chung cho nhóm; bảng này giúp giảng viên điều chỉnh khi đóng góp quá chênh lệch.\n\n> [!TIP] Viết bảng số trước, viết chữ sau\n> Làm xong bảng lãi góp, lịch và bảng lãi lỗ rồi mới viết. Khi ba bảng khớp nhau, phần chữ gần như chỉ là giải thích.\n\n> [!WARNING] Tiểu luận chép mô tả công ty\n> Ba trang lịch sử hình thành và tầm nhìn sứ mệnh chép từ website không trả lời câu hỏi nào. Giữ phần giới thiệu dưới 150 từ và dành chỗ cho điều nhóm tự quan sát.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Cấu trúc (CLO5)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đủ năm phần, cân đối, chuyển ý rõ."
          },
          {
            "criterion": "Nội dung các phần (CLO1, CLO2)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Quan sát thật ở ba kênh, lãi góp mỗi đơn, kế hoạch có chỉ tiêu, lịch, ngân sách và mốc dừng."
          },
          {
            "criterion": "Lập luận (CLO2, CLO4)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Tách quan sát với phỏng đoán, mỗi nhận định có bằng chứng, xét phương án khác."
          },
          {
            "criterion": "Kết luận (CLO4, CLO5)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Trả lời đúng vấn đề đã nêu, nói rõ giới hạn, mỗi người có kế hoạch tự học."
          },
          {
            "criterion": "Hình thức và trích dẫn (CLO3)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Sạch lỗi, ít nhất sáu nguồn theo APA 7, ghi rõ phần có AI hỗ trợ và bảng đóng góp."
          }
        ]
      },
      "estimatedMinutes": 600,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_multisales_077424",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mcs_i07_final_quiz",
      "moduleId": "mcs_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Bán hàng đa phương tiện (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi nộp tiểu luận.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "mcs_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Bán hàng khác tiếp thị chủ yếu ở điểm nào?",
            "options": [
              {
                "id": "a",
                "text": "Bán hàng chỉ diễn ra tại quầy"
              },
              {
                "id": "b",
                "text": "Tiếp thị không cần đo lường"
              },
              {
                "id": "c",
                "text": "Bán hàng giúp một khách cụ thể ra quyết định mua"
              },
              {
                "id": "d",
                "text": "Tiếp thị chỉ là quảng cáo"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tiếp thị tạo và làm rõ nhu cầu của thị trường; bán hàng đưa từng khách đến quyết định.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mcs_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Omnichannel khác multichannel ở điểm nào?",
            "options": [
              {
                "id": "a",
                "text": "Các kênh chia sẻ dữ liệu và trải nghiệm liền mạch"
              },
              {
                "id": "b",
                "text": "Có nhiều kênh hơn"
              },
              {
                "id": "c",
                "text": "Chỉ bán trực tuyến"
              },
              {
                "id": "d",
                "text": "Không có cửa hàng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nhiều kênh đứng riêng là multichannel; nối chúng thành một trải nghiệm mới là omnichannel.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mcs_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Trong khung AIDA, chữ D là gì?",
            "options": [
              {
                "id": "a",
                "text": "Dữ liệu"
              },
              {
                "id": "b",
                "text": "Mong muốn (Desire)"
              },
              {
                "id": "c",
                "text": "Giảm giá"
              },
              {
                "id": "d",
                "text": "Giao hàng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "AIDA gồm chú ý, quan tâm, mong muốn, hành động.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mcs_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Khi một quy định về thương mại điện tử có thể đã thay đổi, việc nên làm đầu tiên là gì?",
            "options": [
              {
                "id": "a",
                "text": "Hỏi AI rồi dùng ngay"
              },
              {
                "id": "b",
                "text": "Theo cách đối thủ làm"
              },
              {
                "id": "c",
                "text": "Giữ cách làm cũ"
              },
              {
                "id": "d",
                "text": "Tra văn bản và ngày hiệu lực ở nguồn chính thức"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nguồn chính thức và ngày hiệu lực cho biết quy định nào đang áp dụng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mcs_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Sáu bước xử lý khiếu nại bắt đầu bằng việc gì?",
            "options": [
              {
                "id": "a",
                "text": "Đề nghị hoàn tiền"
              },
              {
                "id": "b",
                "text": "Tìm người có lỗi"
              },
              {
                "id": "c",
                "text": "Xin khách xóa đánh giá"
              },
              {
                "id": "d",
                "text": "Nghe hết điều khách nói"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chưa nghe hết thì dễ giải quyết sai vấn đề.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mcs_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Khách hỏi \"túi này để làm quà được không?\". Câu trả lời nào bám nhu cầu nhất?",
            "options": [
              {
                "id": "a",
                "text": "\"Túi này nặng 200 gam ạ.\""
              },
              {
                "id": "b",
                "text": "\"Hàng bên em tốt nhất.\""
              },
              {
                "id": "c",
                "text": "\"Bạn tặng ai, khi nào cần? Bên mình có hộp quà kèm thiệp.\""
              },
              {
                "id": "d",
                "text": "\"Mua hai túi được giảm giá.\""
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hỏi người nhận và ngày cần rồi mới đề xuất; ba câu còn lại nói về hàng hoặc giá.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mcs_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Kênh A bán được nhiều nhất nhưng mỗi đơn lỗ 5.000 đồng. Việc nào nên làm trước?",
            "options": [
              {
                "id": "a",
                "text": "Xem lại giá, phí và quảng cáo của từng đơn"
              },
              {
                "id": "b",
                "text": "Tăng quảng cáo để bù bằng số lượng"
              },
              {
                "id": "c",
                "text": "Thưởng thêm cho người bán kênh A"
              },
              {
                "id": "d",
                "text": "Bỏ các kênh còn lại"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mỗi đơn đã lỗ thì bán thêm chỉ làm lỗ lớn hơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mcs_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bạn có 25 đơn mỗi ngày trên một sàn. Công cụ nào hợp lý để bắt đầu?",
            "options": [
              {
                "id": "a",
                "text": "Hệ thống ERP lớn"
              },
              {
                "id": "b",
                "text": "Trang quản lý của sàn kèm một bảng tính theo dõi"
              },
              {
                "id": "c",
                "text": "Tự viết phần mềm"
              },
              {
                "id": "d",
                "text": "Không ghi chép gì"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Một kênh thì chưa cần đồng bộ; bảng tính giúp hiểu nhu cầu trước khi mua phần mềm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mcs_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Hai tuần liền, đơn trễ tăng gấp đôi vào thứ Hai. Bước nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Phạt nhân viên kho"
              },
              {
                "id": "b",
                "text": "Ngừng nhận đơn thứ Hai"
              },
              {
                "id": "c",
                "text": "Kiểm tra lượng đơn dồn từ cuối tuần và lịch người đóng gói"
              },
              {
                "id": "d",
                "text": "Đổi đơn vị vận chuyển ngay"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lỗi lặp lại theo ngày gợi ý nguyên nhân ở quy trình; hãy kiểm tra trước khi phạt hay thay đổi lớn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mcs_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Báo cáo ghi \"ảnh mới giúp doanh thu tăng 20%\", nhưng cùng tuần đó shop cũng giảm giá. Nhận xét nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Ảnh chắc chắn là nguyên nhân"
              },
              {
                "id": "b",
                "text": "Giảm giá chắc chắn là nguyên nhân"
              },
              {
                "id": "c",
                "text": "Doanh thu không hề tăng"
              },
              {
                "id": "d",
                "text": "Chưa tách được hai tác động, cần thử riêng từng thứ"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hai thay đổi xảy ra cùng lúc; chỉ thử A/B từng yếu tố mới cho câu trả lời.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mcs_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Bạn dùng AI viết nháp mô tả hộp quà. AI ghi \"đạt chứng nhận hữu cơ\" dù bạn không có giấy. Bạn làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Xóa câu đó và soát lại mọi khẳng định khác"
              },
              {
                "id": "b",
                "text": "Giữ lại vì nghe hấp dẫn"
              },
              {
                "id": "c",
                "text": "Đổi thành \"gần như hữu cơ\""
              },
              {
                "id": "d",
                "text": "Thêm \"theo AI\""
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khẳng định không có tài liệu là thông tin sai lệch, dù do công cụ nào viết.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mcs_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Shop muốn gửi tin khuyến mãi qua Zalo cho khách cũ. Điều kiện nào cần có trước tiên?",
            "options": [
              {
                "id": "a",
                "text": "Danh sách càng dài càng tốt"
              },
              {
                "id": "b",
                "text": "Sự đồng ý rõ ràng của khách và cách từ chối"
              },
              {
                "id": "c",
                "text": "Mã giảm giá lớn"
              },
              {
                "id": "d",
                "text": "Người gửi là quản lý"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Luật Bảo vệ dữ liệu cá nhân yêu cầu đồng ý chứng minh được khi dùng dữ liệu để quảng cáo.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mcs_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Đơn 200.000 đồng; giá vốn 95.000; đóng gói 5.000; phí theo phần trăm 18%; phí cố định 3.000. Lãi góp là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "64.000 đồng"
              },
              {
                "id": "b",
                "text": "61.000 đồng"
              },
              {
                "id": "c",
                "text": "97.000 đồng"
              },
              {
                "id": "d",
                "text": "100.000 đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "200.000 - 100.000 - 36.000 - 3.000 = 61.000 đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mcs_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Chỉ tiêu 50 triệu đồng, AOV 250.000 đồng, không có đơn hủy, tỷ lệ chuyển đổi 4%. Cần bao nhiêu lượt truy cập?",
            "options": [
              {
                "id": "a",
                "text": "200"
              },
              {
                "id": "b",
                "text": "8.000"
              },
              {
                "id": "c",
                "text": "5.000"
              },
              {
                "id": "d",
                "text": "2.000"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "50.000.000 / 250.000 = 200 đơn; 200 / 0,04 = 5.000 lượt.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mcs_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Tỷ lệ lãi góp trước quảng cáo là 25%. ROAS hòa vốn là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "2,5"
              },
              {
                "id": "b",
                "text": "25"
              },
              {
                "id": "c",
                "text": "0,4"
              },
              {
                "id": "d",
                "text": "4"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "1 / 0,25 = 4. Mỗi đồng quảng cáo phải mang về ít nhất 4 đồng doanh thu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mcs_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Mỗi ngày bán 40 hộp, chờ hàng 3 ngày; xấu nhất là 60 hộp mỗi ngày trong 4 ngày. Điểm đặt hàng lại để đủ hàng cả khi xấu nhất là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "240 hộp"
              },
              {
                "id": "b",
                "text": "120 hộp"
              },
              {
                "id": "c",
                "text": "160 hộp"
              },
              {
                "id": "d",
                "text": "360 hộp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "60 × 4 = 240 hộp, trong đó tồn kho an toàn là 240 - 120 = 120 hộp.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mcs_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm chấm kênh theo hai tiêu chí: đúng khách (60%) và lãi mỗi đơn (40%). Shopee được 4 và 3, website được 3 và 5. Kênh nào cao hơn?",
            "options": [
              {
                "id": "a",
                "text": "Website, 3,8 so với 3,6"
              },
              {
                "id": "b",
                "text": "Shopee, 3,6 so với 3,4"
              },
              {
                "id": "c",
                "text": "Bằng nhau, 3,5"
              },
              {
                "id": "d",
                "text": "Shopee, 7 so với 8"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Shopee: 4 × 0,6 + 3 × 0,4 = 3,6. Website: 3 × 0,6 + 5 × 0,4 = 3,8.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mcs_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Giảm giá làm lãi góp mỗi đơn từ 50.000 xuống 40.000 đồng. Trước đây bán 200 đơn. Cần bao nhiêu đơn để tổng lãi góp không giảm?",
            "options": [
              {
                "id": "a",
                "text": "220 đơn"
              },
              {
                "id": "b",
                "text": "250 đơn"
              },
              {
                "id": "c",
                "text": "240 đơn"
              },
              {
                "id": "d",
                "text": "160 đơn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "200 × 50.000 = 10.000.000; chia 40.000 được 250 đơn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mcs_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Một nhóm có ba đơn quà: 80 triệu đồng (50%), 60 triệu (25%), 20 triệu (80%). Dự báo doanh thu là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "160 triệu đồng"
              },
              {
                "id": "b",
                "text": "80 triệu đồng"
              },
              {
                "id": "c",
                "text": "71 triệu đồng"
              },
              {
                "id": "d",
                "text": "100 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "40 + 15 + 16 = 71 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mcs_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Shop chọn cách tính 0,5% trên phần vượt 1 tỷ đồng và thuế giá trị gia tăng 1%. Doanh thu hàng hóa cả năm 1,2 tỷ đồng. Tổng thuế ước tính là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "18 triệu đồng"
              },
              {
                "id": "b",
                "text": "12 triệu đồng"
              },
              {
                "id": "c",
                "text": "1 triệu đồng"
              },
              {
                "id": "d",
                "text": "13 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "1.200 × 1% = 12 triệu; 200 × 0,5% = 1 triệu; tổng 13 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 6
    }
  ],
  "announcements": [
    {
      "id": "mcs_ann_welcome",
      "classId": "public_lms_multisales_077424",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Bán hàng đa phương tiện (077424)!",
      "content": "Khóa học có 7 chương trong 7 tuần, bám theo đề cương 077424. Hãy đọc bài hướng dẫn học, chép bộ số liệu vào bảng tính, rồi vào Chương 1 để gặp Vị Vườn. Mọi bài tập đều không cần tiền thật. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-27T12:00:00Z"
    }
  ]
}
MCS_SEED_JSON;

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
