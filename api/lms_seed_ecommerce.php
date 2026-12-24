<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Thương mại điện tử (075450)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/ecommerceLmsSeed.ts (7 modules, 35 published items).
 */

function ensureEcommerceFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_ecommerce_075450';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['ecm_i06_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'ECOM_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_ecommerce_075450",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "075450",
    "title": "Thương mại điện tử (075450) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 075450 (3 tín chỉ, 6 chương). Gồm 17 bài giảng ngắn, 7 video, 43 flashcard, 64 câu trắc nghiệm và 2 bài thực hành. Nội dung đi từ mô hình kinh doanh, hạ tầng mạng, hành vi khách hàng, marketing trực tuyến đến thanh toán, bảo mật và chính phủ điện tử, cập nhật theo Luật Thương mại điện tử 2025.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "ECOM01",
    "coverTheme": "sunset-amber",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "60 giờ có hướng dẫn + 90 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1): Vận dụng kiến thức nền tảng về thương mại điện tử để giải thích hoạt động và cấu trúc của hệ thống mạng như LAN/WAN, Intranet, Extranet và Internet trong môi trường kinh doanh trực tuyến.",
        "CLO2 (K2): Phân tích các mô hình thương mại điện tử và các thành phần tham gia giao dịch trực tuyến nhằm đánh giá tính hiệu quả trong hoạt động kinh doanh số.",
        "CLO3 (K3): Đánh giá khả năng áp dụng các hình thức PR và Marketing trực tuyến thông qua các công cụ số nhằm nâng cao hiệu quả kinh doanh trong môi trường thương mại điện tử.",
        "CLO4 (S1): Giao tiếp hiệu quả trong môi trường kinh doanh trực tuyến thông qua việc sử dụng các nền tảng và công cụ hỗ trợ truyền thông số.",
        "CLO5 (A2): Thích ứng với sự thay đổi của công nghệ số và thể hiện trách nhiệm nghề nghiệp, đạo đức trong hoạt động thương mại điện tử và môi trường kinh doanh trực tuyến."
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
          "week": "Tuần 1 (15g)",
          "topic": "Chương 1: Tổng quan thương mại điện tử",
          "activity": "3 bài giảng, video, flashcard và Quiz Chương 1. Tính điểm hòa vốn của một shop."
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Cơ sở hạ tầng của thương mại điện tử",
          "activity": "3 bài giảng, video, flashcard và Quiz Chương 2. Ước lượng băng thông, vẽ quyền truy cập."
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Khách hàng trên Internet",
          "activity": "2 bài giảng, video, flashcard và Quiz Chương 3. Đọc phễu mua hàng."
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: E-Marketing",
          "activity": "3 bài giảng, video, flashcard và Quiz Chương 4. Bắt đầu bài tập nhóm (20%)."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Thanh toán trực tuyến và an toàn",
          "activity": "3 bài giảng, 2 video, flashcard và Quiz Chương 5. Lập bảng rủi ro."
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 6: Chính phủ điện tử, học tập điện tử, C2C và P2P",
          "activity": "3 bài giảng, video, flashcard và Quiz Chương 6."
        },
        {
          "week": "Tuần 7 (60g)",
          "topic": "Thực hành ngoài lớp và tiểu luận giữa kỳ",
          "activity": "Hoàn thiện bài tập nhóm, tiểu luận và thuyết trình (20%), ôn và làm đề tổng hợp 16 câu."
        }
      ],
      "capstoneScenario": {
        "title": "Hồ sơ khởi sự một gian hàng trực tuyến",
        "description": "Xuyên suốt khóa học, bạn theo một shop nhỏ có thật hoặc ý tưởng của chính mình. Mỗi chương thêm một phần vào hồ sơ: mô hình và điểm hòa vốn, hạ tầng, chân dung khách hàng, kế hoạch marketing, thanh toán và bảo mật, cách phối hợp với nền tảng và cơ quan nhà nước.",
        "deliverables": [
          "Bảng tính hòa vốn và lựa chọn nơi bán (Chương 1, 2)",
          "Báo cáo hành vi khách hàng và ý tưởng tiếp thị số của nhóm (Chương 3, 4)",
          "Tiểu luận và slide về hệ thống thanh toán, mức độ an toàn (Chương 5, 6)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Electronic Commerce: The Strategic Perspective",
          "url": "https://open.umn.edu/opentextbooks/textbooks/123",
          "category": "Giáo trình mở"
        },
        {
          "name": "Information Systems for Business and Beyond",
          "url": "https://open.umn.edu/opentextbooks/textbooks/189",
          "category": "Giáo trình mở"
        },
        {
          "name": "OpenStax Introduction to Business 2e",
          "url": "https://openstax.org/details/books/introduction-business-2e",
          "category": "Giáo trình mở"
        },
        {
          "name": "MDN: Internet hoạt động như thế nào",
          "url": "https://developer.mozilla.org/en-US/docs/Learn_web_development/Howto/Web_mechanics/How_does_the_Internet_work",
          "category": "Hạ tầng mạng"
        },
        {
          "name": "Google Search Central: SEO Starter Guide",
          "url": "https://developers.google.com/search/docs/fundamentals/seo-starter-guide",
          "category": "Marketing trực tuyến"
        },
        {
          "name": "OWASP Top 10",
          "url": "https://owasp.org/www-project-top-ten/",
          "category": "Bảo mật"
        },
        {
          "name": "DataReportal: Digital 2027 Vietnam",
          "url": "https://datareportal.com/reports/digital-2027-vietnam",
          "category": "Số liệu"
        },
        {
          "name": "Luật Thương mại điện tử số 122/2025/QH15",
          "url": "https://thuvienphapluat.vn/van-ban/Thuong-mai/Luat-Thuong-mai-dien-tu-2025-so-122-2025-QH15-662035.aspx",
          "category": "Pháp luật"
        }
      ]
    },
    "createdAt": "2026-12-24T12:00:00Z",
    "updatedAt": "2026-12-24T12:00:00Z"
  },
  "modules": [
    {
      "id": "ecm_m00",
      "classId": "public_lms_ecommerce_075450",
      "title": "Tổng quan & Định hướng học tập (075450)",
      "description": "Lộ trình 7 tuần (150 giờ), giáo trình mở và cách đánh giá 20–20–60.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z"
    },
    {
      "id": "ecm_m01",
      "classId": "public_lms_ecommerce_075450",
      "title": "Chương 1: Tổng quan thương mại điện tử",
      "description": "Tuần 1 • 15 giờ • CLO1, CLO2, CLO5 • Khái niệm, lợi ích, điều kiện phát triển và mô hình",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z"
    },
    {
      "id": "ecm_m02",
      "classId": "public_lms_ecommerce_075450",
      "title": "Chương 2: Cơ sở hạ tầng của thương mại điện tử",
      "description": "Tuần 2 • 15 giờ • CLO1, CLO2, CLO4 • Kiến trúc mạng, băng thông, Intranet, Extranet và trình duyệt",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z"
    },
    {
      "id": "ecm_m03",
      "classId": "public_lms_ecommerce_075450",
      "title": "Chương 3: Khách hàng trên Internet",
      "description": "Tuần 3 • 15 giờ • CLO2, CLO3, CLO4 • Hành vi, đặc tính sản phẩm, quyết định mua và phễu",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z"
    },
    {
      "id": "ecm_m04",
      "classId": "public_lms_ecommerce_075450",
      "title": "Chương 4: E-Marketing",
      "description": "Tuần 4 • 15 giờ • CLO3, CLO4, CLO5 • Nghiên cứu thị trường, kênh, PR, tối ưu website và dịch vụ khách hàng",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z"
    },
    {
      "id": "ecm_m05",
      "classId": "public_lms_ecommerce_075450",
      "title": "Chương 5: Thanh toán trực tuyến và an toàn",
      "description": "Tuần 5 • 15 giờ • CLO1, CLO2, CLO5 • Các bên thanh toán, tiền điện tử, nguy cơ và giải pháp bảo mật",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z"
    },
    {
      "id": "ecm_m06",
      "classId": "public_lms_ecommerce_075450",
      "title": "Chương 6: Chính phủ điện tử, học tập điện tử, C2C và P2P",
      "description": "Tuần 6 và 7 • 75 giờ • CLO1–CLO5 • Dịch vụ công, tri thức, mạng ngang hàng, tiểu luận và đề tổng hợp",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i00_guide",
      "moduleId": "ecm_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 7 tuần và cách đánh giá 20–20–60",
      "summary": "Cách học từng chương, tài liệu theo đề cương 075450 và cách tính điểm.",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau 6 chương, bạn giải thích được hệ thống phía sau một đơn hàng trực tuyến, chọn được mô hình và kênh bán, tính được đơn hàng có lời không, và bảo vệ được khách của mình.\n\nKhóa học bám theo đề cương **Thương mại điện tử (075450)**, 3 tín chỉ, **150 giờ**: 60 giờ có hướng dẫn và 90 giờ tự học. Học phần không yêu cầu môn tiên quyết.\n\n**Tài liệu theo đề cương:**\n\n- Nguyễn Việt Khôi (2020), *Giáo trình Thương mại điện tử: Từ lý thuyết đến ứng dụng*. Đây là tài liệu chính.\n- Chaffey, Hemphill và Edmundson-Bird (2019), *Digital business and e-commerce management*.\n- Trần Thị Thập và Nguyễn Trần Hưng (2020), *Thương mại điện tử căn bản*.\n- Nguyễn Văn Hùng (chủ biên) và Phan Quan Việt (2019), *Giáo trình Thương mại điện tử*.\n- Giàng Thuận Ý (2023), *Bí quyết bán hàng hiệu quả trên sàn thương mại điện tử Việt Nam*.\n\nCác sách này in trước khi Luật Thương mại điện tử 2025 có hiệu lực. Phần pháp lý trong khóa học đã cập nhật theo luật mới.\n\n## 2. Học mỗi chương thế nào?\n\n1. **Đọc câu hỏi đầu bài** và thử trả lời trong một phút trước khi đọc tiếp.\n2. **Xem video**, đọc bài, tự làm lại các ví dụ bằng giấy hoặc bảng tính.\n3. **Lật flashcard** một lần ngay sau khi học và một lần sau hai ngày.\n4. **Làm quiz.** Dưới 70% thì đọc lời giải thích, xem lại bài rồi làm lần nữa.\n\nMỗi tuần nên dành khoảng 15 giờ cho một chương. Tuần 7 dành 60 giờ cho thực hành ngoài lớp và tiểu luận.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Thường xuyên: làm việc nhóm | 20% | Bài tập nhóm ở Chương 4 |\n| Giữa kỳ: thuyết trình | 20% | Bài thuyết trình và tiểu luận ở Chương 6 |\n| Cuối kỳ: trắc nghiệm | 60% | Quiz chương và đề tổng hợp 16 câu |\n\nĐiểm tổng kết **trên hệ thống** được tính theo ba phần: quiz 60%, bài tập 20% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Chứng nhận của khóa mở cần hoàn thành ít nhất 80% bài học và đạt từ 4,0 trên 10.\n\n## 4. Ba nguyên tắc khi thực hành\n\n- **Xin phép** trước khi phỏng vấn, chụp ảnh hoặc dùng số liệu của một shop.\n- **Che** tên, số điện thoại, địa chỉ của khách trong mọi ảnh chụp.\n- **Không tấn công thử** website của người khác, kể cả để học. Hãy quan sát những gì ai cũng thấy được.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://open.umn.edu/opentextbooks/textbooks/123",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i00_strategic",
      "moduleId": "ecm_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình mở: Electronic Commerce, The Strategic Perspective",
      "summary": "Sách mở về chiến lược thương mại điện tử: web, xúc tiến, phân phối, dịch vụ và định giá.",
      "contentText": "Sách [Electronic Commerce: The Strategic Perspective](https://open.umn.edu/opentextbooks/textbooks/123) trên Open Textbook Library, đọc miễn phí. Phần nguyên lý chiến lược vẫn hữu ích, còn ví dụ công nghệ đã cũ. Hãy đọc song song với Chương 1, 4 và 5.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://open.umn.edu/opentextbooks/textbooks/189",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i00_infosys",
      "moduleId": "ecm_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình mở: Information Systems for Business and Beyond",
      "summary": "Sách mở về phần cứng, mạng, bảo mật và quy trình kinh doanh, dùng cho Chương 2, 5 và 6.",
      "contentText": "Sách [Information Systems for Business and Beyond](https://open.umn.edu/opentextbooks/textbooks/189) trên Open Textbook Library, đọc miễn phí cho mục đích phi thương mại. Hãy đọc chương về mạng cùng Chương 2 và chương về bảo mật cùng Chương 5.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=fbBwPFoBTs4",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i01_art",
      "moduleId": "ecm_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Khi cửa hàng không còn cánh cửa",
      "summary": "Phân biệt thương mại điện tử với thương mại truyền thống, tính điểm hòa vốn và đọc đúng số liệu tăng trưởng.",
      "contentText": "> Câu hỏi của bài: **một shop không có mặt bằng bán được 300 đơn thì có lời, còn cửa hàng ngoài phố phải bán 500 đơn. Vậy ai cũng nên bỏ cửa hàng?**\n\nHọc xong bài này, bạn giải thích được thương mại điện tử khác thương mại truyền thống ở đâu, tính được điểm hòa vốn của hai cách bán và nhận ra lợi ích nào có điều kiện *(CLO1, CLO2)*.\n\n## 1. Thương mại điện tử là gì?\n\n**Thương mại điện tử (e-commerce)** là việc thực hiện một phần hoặc toàn bộ hoạt động mua bán bằng phương tiện điện tử có kết nối mạng. Một giao dịch vẫn là thương mại điện tử khi bạn đặt hàng trên điện thoại rồi trả tiền mặt lúc nhận hàng.\n\n**Kinh doanh điện tử (e-business)** rộng hơn. Nó gồm cả việc quản lý kho, nhân sự, sản xuất và quan hệ khách hàng bằng công nghệ số. Phần mềm chấm công là kinh doanh điện tử nhưng không phải thương mại điện tử, vì không có mua bán.\n\nMột giao dịch có ba phần: **sản phẩm**, **quy trình đặt mua** và **giao hàng**. Mỗi phần có thể ở dạng số hoặc vật lý.\n\n- **Thuần vật lý:** mua rau ở chợ, trả tiền mặt.\n- **Một phần điện tử:** đặt sách giấy trên web, nhận qua bưu tá.\n- **Thuần điện tử:** mua phần mềm, thanh toán qua ví, tải về máy.\n\n## 2. Khác thương mại truyền thống ở điểm nào?\n\n| Tiêu chí | Truyền thống | Điện tử |\n| :--- | :--- | :--- |\n| Gặp mặt | Hai bên thường gặp trực tiếp | Hai bên có thể không bao giờ gặp |\n| Phạm vi | Quanh địa điểm bán | Nơi nào có mạng và giao hàng được |\n| Thời gian | Giờ mở cửa | Cả ngày |\n| Người tham gia | Người mua, người bán | Thêm nền tảng, đơn vị thanh toán, giao hàng, nhà mạng |\n| Vai trò của mạng | Để trao đổi thông tin | Chính là nơi diễn ra thị trường |\n| Bằng chứng | Hóa đơn, chữ ký tay | Dữ liệu điện tử, chữ ký số |\n\nDòng thứ tư rất quan trọng. Thương mại điện tử không \"xóa bỏ trung gian\" một cách đơn giản. Nó bớt vài tầng đại lý và thêm vào nền tảng, cổng thanh toán, công ty giao hàng. Hiện tượng này gọi là **tái trung gian hóa**.\n\n## 3. Lợi ích và cái giá đi kèm\n\n- **Với người bán:** thị trường rộng hơn, ít chi phí mặt bằng, có dữ liệu về khách. Đổi lại là phí nền tảng, cạnh tranh giá gay gắt và tỷ lệ hoàn hàng.\n- **Với người mua:** nhiều lựa chọn, dễ so sánh, mua lúc nào cũng được. Đổi lại là không được cầm thử hàng, chờ giao và có nguy cơ lộ dữ liệu.\n- **Với xã hội:** thêm việc làm trong giao hàng và nội dung số, vùng xa tiếp cận được hàng hóa. Đổi lại là rác bao bì, sức ép lên cửa hàng nhỏ và yêu cầu mới về thuế.\n\n> [!EXAMPLE] Ví dụ 1: Cửa hàng ngoài phố và shop trực tuyến\n> **Cửa hàng:** chi phí cố định 40 triệu đồng mỗi tháng, lãi gộp 80 nghìn đồng mỗi đơn.\n> **Shop trực tuyến:** chi phí cố định 12 triệu đồng. Lãi gộp cũng 80 nghìn đồng, nhưng mỗi đơn mất 40 nghìn đồng cho phí sàn, giao hàng và quảng cáo. Còn lại 40 nghìn đồng.\n> **Hòa vốn cửa hàng:** 40 triệu chia 80 nghìn bằng 500 đơn.\n> **Hòa vốn trực tuyến:** 12 triệu chia 40 nghìn bằng 300 đơn.\n> **Ở mức 1.000 đơn:** cửa hàng lời 40 triệu, shop trực tuyến lời 28 triệu.\n> **Hai bên lời bằng nhau** khi bán 700 đơn, vì phần chênh chi phí cố định 28 triệu chia cho phần chênh lãi mỗi đơn 40 nghìn.\n> **Kết luận:** bán trực tuyến dễ bắt đầu hơn. Nó không tự động lời hơn khi quy mô lớn.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Điểm hòa vốn thấp giúp người ít vốn bước vào. Muốn lời khi lớn lên, họ phải giảm chi phí trên từng đơn, chẳng hạn bằng khách quay lại mua.\n\n## 4. Các giai đoạn phát triển\n\n1. **Thông tin:** doanh nghiệp có website để giới thiệu, giống tờ rơi trên mạng.\n2. **Giao dịch:** khách đặt hàng và thanh toán được.\n3. **Tích hợp:** đơn hàng nối với kho, kế toán, giao hàng.\n4. **Cá nhân hóa và xã hội:** gợi ý theo hành vi, bán qua mạng xã hội, livestream, trợ lý dùng trí tuệ nhân tạo.\n\nDoanh nghiệp không cần đi tuần tự. Một người bán mới có thể mở gian hàng trên sàn và có ngay hai giai đoạn đầu.\n\n> [!TIP] Góc nhìn Việt Nam\n> Bộ Công Thương ước tính thương mại điện tử bán lẻ Việt Nam năm 2025 đạt khoảng **31 tỷ USD**, tăng **25,5%** so với 2024. Một báo cáo khác của cùng bộ, về thị trường trong nước, nêu con số **32 tỷ USD** và gần 12% tổng mức bán lẻ hàng hóa và dịch vụ. Hai con số không nhất thiết mâu thuẫn. Chúng do hai đơn vị tính, theo phạm vi khác nhau. Khi trích số, hãy ghi kèm cơ quan, năm và phạm vi.\n> Nguồn: [Báo Đầu tư](https://baodautu.vn/quy-mo-thuong-mai-dien-tu-ban-le-uoc-dat-31-ty-usd-d482286.html), [Doanh nhân và Pháp luật](https://doanhnhan.baophapluat.vn/quy-mo-thuong-mai-dien-tu-dat-32-ty-usd-chiem-gan-12-tong-doanh-thu-ban-le-hang-hoa-va-dich-vu-toan-quoc-90315.html)\n\n**Thử tính ngược:** 31 tỷ USD là mức sau khi tăng 25,5%. Quy mô năm 2024 bằng 31 chia 1,255, tức khoảng 24,7 tỷ USD. Lỗi thường gặp là lấy 31 trừ đi 25,5% của chính nó.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i01_art2",
      "moduleId": "ecm_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Bán ra thế giới từ một căn phòng",
      "summary": "Hiểu tính toàn cầu của thương mại điện tử, tính lãi một đơn xuyên biên giới và kiểm tra sáu nhóm điều kiện phát triển.",
      "contentText": "> Câu hỏi của bài: **website nào cũng mở được từ nước ngoài. Vì sao phần lớn shop vẫn chỉ bán trong nước?**\n\nHọc xong bài này, bạn phân tích được cơ hội và rào cản khi bán xuyên biên giới, và đánh giá được một thị trường đã đủ điều kiện cho thương mại điện tử hay chưa *(CLO1, CLO2, CLO5)*.\n\n## 1. Tính toàn cầu có thật, nhưng không miễn phí\n\nMạng xóa bớt khoảng cách về **thông tin**. Nó không xóa khoảng cách về **hàng hóa, luật pháp, ngôn ngữ và niềm tin**. Một người ở Berlin xem được gian hàng ở Đà Nẵng trong một giây. Món hàng vẫn cần nhiều ngày, một tờ khai hải quan và một chính sách đổi trả.\n\nKhi bán ra nước ngoài, hãy kiểm tra năm việc:\n\n- **Giá đến tay khách:** gồm vận chuyển, thuế, phí đổi tiền.\n- **Thanh toán:** khách nước đó quen trả bằng gì?\n- **Nội dung:** dịch đúng, đúng đơn vị đo, đúng cỡ áo.\n- **Quy định:** hàng cấm, nhãn mác, tiêu chuẩn an toàn, thuế tại nước nhập.\n- **Sau bán:** ai trả tiền gửi hàng về khi khách đổi ý?\n\n> [!EXAMPLE] Ví dụ 1: Bộ nến thơm bán sang Mỹ\n> **Giá bán:** 20 USD, tính theo tỷ giá giả định 26.000 đồng là 520 nghìn đồng.\n> **Giá vốn:** 120 nghìn đồng. **Vận chuyển quốc tế:** 210 nghìn đồng.\n> **Phí sàn 15%:** 78 nghìn đồng. **Quảng cáo:** 60 nghìn đồng mỗi đơn.\n> **Lãi một đơn thành công:** 520 − 120 − 210 − 78 − 60 = 52 nghìn đồng.\n> **Đơn hoàn:** mất giá vốn, vận chuyển và quảng cáo, tổng 390 nghìn đồng, giả sử sàn trả lại phí.\n> **Nếu 5% đơn bị hoàn:** lãi kỳ vọng bằng 95% của 52 trừ 5% của 390, tức 49,4 − 19,5 = 29,9 nghìn đồng.\n> **Đọc kết quả:** năm đơn hoàn trong một trăm đơn lấy đi hơn 40% lợi nhuận. Mô tả kỹ và đóng gói chắc đáng tiền hơn giảm giá.\n\nĐây là câu trả lời cho câu hỏi đầu bài. Mở website cho cả thế giới xem thì dễ. Giao hàng, thu tiền và chịu trách nhiệm ở nơi khác mới khó.\n\n## 2. Sáu nhóm điều kiện để thương mại điện tử phát triển\n\n| Điều kiện | Câu hỏi kiểm tra | Thiếu thì sao? |\n| :--- | :--- | :--- |\n| Hạ tầng công nghệ | Mạng có phủ rộng, đủ nhanh, giá hợp lý? | Khách không vào được |\n| Thanh toán | Có cách trả tiền an toàn, phổ biến? | Phụ thuộc tiền mặt khi nhận hàng |\n| Giao hàng | Có mạng lưới, kho và giá chấp nhận được? | Phí giao cao hơn giá trị hàng |\n| Pháp lý | Hợp đồng điện tử có giá trị? Ai chịu trách nhiệm khi hàng giả? | Tranh chấp không có lối ra |\n| Nhân lực | Có người biết vận hành, dữ liệu, bảo mật? | Có công cụ mà không dùng được |\n| Niềm tin và thói quen | Người dân có tin mua từ xa? | Khách chỉ xem, không mua |\n\nCác điều kiện này **không cộng vào nhau**, chúng **kìm nhau**. Mạng nhanh gấp đôi không bù được cho việc không giao được hàng tới xã. Muốn thị trường lớn lên, hãy tìm điều kiện yếu nhất và sửa nó trước.\n\n## 3. Khung pháp lý mới từ năm 2026\n\n**Luật Thương mại điện tử số 122/2025/QH15** có hiệu lực từ ngày 01/07/2026. Nghị định 248/2026/NĐ-CP hướng dẫn luật này có hiệu lực cùng ngày và thay thế hai nghị định cũ là 52/2013 và 85/2021. Nhiều giáo trình in trước năm 2026 còn dẫn hai nghị định cũ, bạn cần kiểm tra lại khi trích.\n\nBốn điểm người học kinh doanh cần nhớ:\n\n- Nền tảng trung gian phải **xác thực danh tính người bán** trước khi cho bán. Theo quy định chuyển tiếp của nghị định, yêu cầu này áp dụng từ ngày **01/01/2027**.\n- Người livestream bán hàng cũng phải xác thực danh tính và nói đúng nội dung quảng cáo đã được xác nhận.\n- Nền tảng phải công khai tiêu chí chính khi dùng thuật toán để ưu tiên hoặc hạn chế hiển thị.\n- Nền tảng nước ngoài có tiếng Việt, dùng tên miền \".vn\" hoặc đạt **100.000 giao dịch** mỗi năm với người mua tại Việt Nam phải đăng ký.\n\nNguồn: [Tổng quan Nghị định 248/2026/NĐ-CP](https://hethongphapluat.com/nghi-dinh-248-2026-nd-cp-huong-dan-luat-thuong-mai-dien-tu.html), [LuatVietnam](https://luatvietnam.vn/tin-van-ban-moi/da-co-nghi-dinh-248-2026-nd-cp-huong-dan-thi-hanh-luat-thuong-mai-dien-tu-tu-01-7-2026-186-110111-article.html).\n\nThích ứng với thay đổi là một phần của nghề. Người làm nghề có trách nhiệm không chờ bị phạt mới đọc luật. Họ ghi lịch rà soát quy định mỗi quý, và hỏi luật sư khi gặp tình huống cụ thể.",
      "config": {},
      "estimatedMinutes": 22,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i01_art3",
      "moduleId": "ecm_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Ai bán cho ai, và ai thu tiền?",
      "summary": "Phân loại B2B, B2C, C2C, C2B, G2C, phân biệt bốn loại nền tảng theo luật và tính tỷ lệ thu của sàn.",
      "contentText": "> Câu hỏi của bài: **một sàn không có kho, không có sản phẩm nào của mình. Vậy sàn sống bằng gì?**\n\nHọc xong bài này, bạn phân loại được mô hình thương mại điện tử theo chủ thể và theo nguồn thu, rồi chọn được nơi bán hợp lý cho một sản phẩm *(CLO2)*.\n\n## 1. Phân loại theo chủ thể\n\n| Mô hình | Ai bán cho ai | Ví dụ | Đặc điểm |\n| :--- | :--- | :--- | :--- |\n| **B2B** | Doanh nghiệp cho doanh nghiệp | Chợ nguyên liệu, phần mềm kế toán | Đơn lớn, nhiều người duyệt, công nợ |\n| **B2C** | Doanh nghiệp cho người tiêu dùng | Siêu thị trực tuyến | Đơn nhỏ, nhiều khách |\n| **C2C** | Cá nhân cho cá nhân | Chợ đồ cũ | Cần cơ chế tạo niềm tin |\n| **C2B** | Cá nhân cho doanh nghiệp | Người bán ảnh, người nhận việc tự do | Cá nhân đưa ra giá hoặc năng lực |\n| **G2C, G2B** | Nhà nước với dân, với doanh nghiệp | Dịch vụ công trực tuyến | Mục tiêu là phục vụ, không phải lợi nhuận |\n\n**D2C** là một dạng của B2C: nhà sản xuất bán thẳng cho người dùng, không qua nhà bán lẻ.\n\nHãy nhìn vào **giao dịch**, đừng nhìn vào tên công ty. Cùng một sàn có thể chứa giao dịch C2C của người dọn tủ quần áo và giao dịch B2C của hãng mỹ phẩm.\n\n## 2. Bốn loại nền tảng theo luật Việt Nam\n\nLuật Thương mại điện tử 2025 chia nền tảng thành bốn loại:\n\n1. **Nền tảng kinh doanh trực tiếp:** chủ nền tảng tự bán hàng của mình. Ví dụ website của một nhà sách.\n2. **Nền tảng trung gian:** cho người khác mở tài khoản để bán. Đây là cách gọi trong luật của \"sàn\".\n3. **Mạng xã hội hoạt động thương mại điện tử:** mạng xã hội có chức năng đặt hàng, trao đổi để chốt đơn hoặc livestream bán hàng.\n4. **Nền tảng tích hợp:** cho nhiều nền tảng thương mại điện tử khác hoạt động bên trong.\n\nPhân loại này quyết định nghĩa vụ. Nền tảng bán trực tiếp có chức năng đặt hàng phải **thông báo** với cơ quan quản lý. Ba loại còn lại phải là pháp nhân và **đăng ký** trước khi hoạt động.\n\nNguồn: [Luật Thương mại điện tử số 122/2025/QH15](https://thuvienphapluat.vn/van-ban/Thuong-mai/Luat-Thuong-mai-dien-tu-2025-so-122-2025-QH15-662035.aspx).\n\n## 3. Nguồn thu: tiền đến từ đâu?\n\n- **Bán hàng:** hưởng chênh lệch giá mua và giá bán.\n- **Hoa hồng, phí giao dịch:** thu phần trăm trên mỗi đơn.\n- **Quảng cáo:** người bán trả tiền để được thấy.\n- **Đăng ký định kỳ:** thu phí hằng tháng, như phim hoặc phần mềm.\n- **Giới thiệu, liên kết:** nhận tiền khi đưa khách đến nơi khác.\n\n> [!EXAMPLE] Ví dụ 1: Tỷ lệ thu của một sàn\n> **Tổng giá trị hàng bán qua sàn (GMV):** 100 tỷ đồng trong tháng.\n> **Sàn thu:** hoa hồng 8 tỷ, phí giao dịch 5 tỷ, quảng cáo 3 tỷ. Tổng 16 tỷ đồng.\n> **Tỷ lệ thu:** 16 chia 100 bằng 16%.\n> **Ý nghĩa:** doanh thu của sàn là 16 tỷ, không phải 100 tỷ. GMV cho biết quy mô khu chợ. Doanh thu cho biết chủ chợ thu được bao nhiêu.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Sàn sống bằng việc đưa người mua gặp người bán và thu phí trên cuộc gặp đó. Nó có **hiệu ứng mạng lưới**: càng nhiều người mua thì càng nhiều người bán muốn vào, và ngược lại.\n\n> [!EXAMPLE] Ví dụ 2: Bán trên sàn hay trên website riêng?\n> **Sản phẩm:** giá bán 200 nghìn đồng, giá vốn 110 nghìn, đóng gói 6 nghìn, hỗ trợ giao hàng 12 nghìn.\n> **Trên sàn:** phí 16% là 32 nghìn. Lãi: 200 − 110 − 6 − 12 − 32 = 40 nghìn đồng.\n> **Website riêng, khách mới:** cổng thanh toán 2% là 4 nghìn, quảng cáo 45 nghìn. Lãi: 200 − 110 − 6 − 12 − 4 − 45 = 23 nghìn đồng.\n> **Website riêng, khách quay lại:** không tốn quảng cáo. Lãi: 68 nghìn đồng.\n> **Quyết định:** dùng sàn để tìm khách mới, dùng website và chăm sóc sau bán để khách quay lại. Việc mời khách sang kênh riêng phải đúng quy định của sàn.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Coi thanh toán khi nhận hàng là thương mại truyền thống.** Đặt hàng qua mạng đã là thương mại điện tử.\n> **Đồng nhất e-commerce với e-business.** E-commerce là một phần của e-business.\n> **Lấy GMV làm doanh thu của sàn.** Doanh thu của sàn là phần phí thu được.\n> **Phân loại theo tên công ty.** Hãy xét ai bán và ai mua trong giao dịch cụ thể.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Một sinh viên bán lại giáo trình cũ cho bạn học qua một chợ trực tuyến. Mô hình gì?\n2. Một sàn có GMV 250 tỷ đồng và tỷ lệ thu 14%. Doanh thu của sàn là bao nhiêu?\n3. Một xã có mạng tốt, người dân quen mua qua điện thoại, nhưng mỗi đơn mất chín ngày mới tới. Điều kiện nào cần sửa trước?\n\n*Đáp án: (1) C2C. (2) 250 nhân 14% bằng 35 tỷ đồng. (3) Giao hàng, vì đó là điều kiện yếu nhất đang kìm các điều kiện khác.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax, Introduction to Business 2e, mục 12.11 về xu hướng thương mại điện tử](https://openstax.org/books/introduction-business-2e/pages/12-11-trends-in-e-commerce).\n- [Electronic Commerce: The Strategic Perspective, Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/123).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i01_fc",
      "moduleId": "ecm_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Nền tảng thương mại điện tử (7 thẻ)",
      "summary": "Ghi nhớ khái niệm, mô hình theo chủ thể, bốn loại nền tảng và chỉ số GMV.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ecm_fc01_1",
            "front": "Thương mại điện tử khác kinh doanh điện tử thế nào?",
            "back": "Thương mại điện tử là phần mua bán qua mạng. Kinh doanh điện tử rộng hơn, gồm cả quản lý kho, nhân sự, sản xuất bằng công nghệ số."
          },
          {
            "id": "ecm_fc01_2",
            "front": "Ba phần của một giao dịch dùng để xét mức độ điện tử hóa?",
            "back": "Sản phẩm, quy trình đặt mua và giao hàng. Cả ba ở dạng số thì là thương mại điện tử thuần túy."
          },
          {
            "id": "ecm_fc01_3",
            "front": "Tái trung gian hóa là gì?",
            "back": "Bớt vài tầng đại lý cũ nhưng thêm trung gian mới như nền tảng, cổng thanh toán, công ty giao hàng."
          },
          {
            "id": "ecm_fc01_4",
            "front": "Phân biệt B2B, B2C, C2C và C2B?",
            "back": "B2B: doanh nghiệp bán cho doanh nghiệp. B2C: doanh nghiệp bán cho người tiêu dùng. C2C: cá nhân bán cho cá nhân. C2B: cá nhân cung cấp cho doanh nghiệp."
          },
          {
            "id": "ecm_fc01_5",
            "front": "Bốn loại nền tảng theo Luật Thương mại điện tử 2025?",
            "back": "Kinh doanh trực tiếp, trung gian, mạng xã hội hoạt động thương mại điện tử và tích hợp."
          },
          {
            "id": "ecm_fc01_6",
            "front": "Tỷ lệ thu (take rate) của sàn tính thế nào?",
            "back": "Doanh thu của sàn chia cho tổng giá trị hàng bán qua sàn (GMV)."
          },
          {
            "id": "ecm_fc01_7",
            "front": "Sáu nhóm điều kiện phát triển thương mại điện tử?",
            "back": "Hạ tầng công nghệ, thanh toán, giao hàng, pháp lý, nhân lực, niềm tin và thói quen tiêu dùng."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i01_quiz",
      "moduleId": "ecm_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Tổng quan thương mại điện tử (8 câu • 14 phút)",
      "summary": "Kiểm tra khái niệm, lợi ích, điều kiện phát triển và mô hình thương mại điện tử.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "ecm_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Tình huống nào là thương mại điện tử nhưng **không** thuần điện tử?",
            "options": [
              {
                "id": "a",
                "text": "Đặt giày trên ứng dụng và nhận hàng qua bưu tá"
              },
              {
                "id": "b",
                "text": "Mua trò chơi, trả bằng ví và tải về máy"
              },
              {
                "id": "c",
                "text": "Mua bánh mì ở đầu ngõ bằng tiền mặt"
              },
              {
                "id": "d",
                "text": "Dùng phần mềm chấm công nội bộ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quy trình đặt mua là điện tử, nhưng sản phẩm và giao hàng là vật lý.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "ecm_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nói thương mại điện tử tạo ra **tái trung gian hóa**?",
            "options": [
              {
                "id": "a",
                "text": "Vì mọi trung gian đều biến mất"
              },
              {
                "id": "b",
                "text": "Vì bớt tầng đại lý cũ nhưng thêm nền tảng, cổng thanh toán và giao hàng"
              },
              {
                "id": "c",
                "text": "Vì nhà nước đứng ra mua bán thay doanh nghiệp"
              },
              {
                "id": "d",
                "text": "Vì người mua phải đến kho để nhận hàng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Trung gian không mất đi mà thay đổi hình thức. Các trung gian mới làm việc thanh toán, giao hàng và kết nối.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "ecm_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Người thiết kế tự do đăng năng lực và mức giá để các công ty thuê. Đây là mô hình nào?",
            "options": [
              {
                "id": "a",
                "text": "B2C"
              },
              {
                "id": "b",
                "text": "G2B"
              },
              {
                "id": "c",
                "text": "C2B"
              },
              {
                "id": "d",
                "text": "B2B"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Cá nhân cung cấp dịch vụ cho doanh nghiệp là C2B.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "ecm_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Shop trực tuyến có chi phí cố định 18 triệu đồng mỗi tháng, lãi còn lại 45 nghìn đồng mỗi đơn. Cần bán bao nhiêu đơn để hòa vốn?",
            "options": [
              {
                "id": "a",
                "text": "250 đơn"
              },
              {
                "id": "b",
                "text": "300 đơn"
              },
              {
                "id": "c",
                "text": "810 đơn"
              },
              {
                "id": "d",
                "text": "400 đơn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "18 triệu chia 45 nghìn bằng 400 đơn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "ecm_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Một sàn có GMV 80 tỷ đồng, thu hoa hồng 5,6 tỷ, phí giao dịch 3,2 tỷ và quảng cáo 2,4 tỷ. Tỷ lệ thu là:",
            "options": [
              {
                "id": "a",
                "text": "14%"
              },
              {
                "id": "b",
                "text": "7%"
              },
              {
                "id": "c",
                "text": "11%"
              },
              {
                "id": "d",
                "text": "86%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tổng thu là 11,2 tỷ đồng. 11,2 chia 80 bằng 14%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "ecm_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Theo Luật Thương mại điện tử 2025, nền tảng cho người khác mở tài khoản để bán hàng thuộc loại nào?",
            "options": [
              {
                "id": "a",
                "text": "Nền tảng kinh doanh trực tiếp"
              },
              {
                "id": "b",
                "text": "Nền tảng trung gian"
              },
              {
                "id": "c",
                "text": "Cổng thông tin nội bộ"
              },
              {
                "id": "d",
                "text": "Nền tảng thanh toán"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nền tảng trung gian cho tổ chức, cá nhân khác đăng ký tài khoản để giới thiệu và bán hàng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "ecm_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Một vùng có mạng nhanh, ví điện tử phổ biến nhưng đơn hàng mất mười ngày mới tới. Nên hiểu tình hình thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Mạng nhanh sẽ tự bù cho giao hàng chậm"
              },
              {
                "id": "b",
                "text": "Cần thêm nhiều ví điện tử hơn"
              },
              {
                "id": "c",
                "text": "Giao hàng là điều kiện yếu nhất và đang kìm cả thị trường"
              },
              {
                "id": "d",
                "text": "Thương mại điện tử không cần giao hàng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Các điều kiện kìm lẫn nhau. Cải thiện chỗ đã mạnh không giải quyết được chỗ yếu nhất.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "ecm_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn dùng một giáo trình in năm 2020 và thấy dẫn Nghị định 52/2013 về thương mại điện tử. Cách làm có trách nhiệm là gì?",
            "options": [
              {
                "id": "a",
                "text": "Trích nguyên văn vì sách đã được xuất bản"
              },
              {
                "id": "b",
                "text": "Bỏ hẳn phần pháp lý khỏi bài"
              },
              {
                "id": "c",
                "text": "Hỏi bạn bè rồi ghi theo trí nhớ"
              },
              {
                "id": "d",
                "text": "Kiểm tra hiệu lực và dùng Luật 122/2025/QH15 cùng Nghị định 248/2026/NĐ-CP"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Quy định cũ đã được thay thế từ ngày 01/07/2026. Người làm nghề phải kiểm tra hiệu lực trước khi áp dụng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=AEaKrq3SpW8",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i02_art",
      "moduleId": "ecm_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Một cú nhấp chuột đi qua những đâu?",
      "summary": "Giải thích LAN, WAN, gói tin, địa chỉ IP, tên miền và mô hình khách chủ qua một lần mở trang sản phẩm.",
      "contentText": "> Câu hỏi của bài: **khách bấm \"Mua ngay\" và báo lỗi. Lỗi nằm ở điện thoại, ở mạng hay ở shop?**\n\nHọc xong bài này, bạn mô tả được đường đi của dữ liệu từ thiết bị của khách đến máy chủ của người bán, và khoanh vùng được chỗ hỏng *(CLO1)*.\n\n## 1. LAN, WAN và Internet\n\n- **LAN (mạng cục bộ):** nối các thiết bị trong một phạm vi nhỏ như nhà, cửa hàng, tầng văn phòng. Tổ chức tự quản lý, tốc độ cao, chi phí thấp.\n- **WAN (mạng diện rộng):** nối nhiều LAN ở xa nhau, chẳng hạn trụ sở ở Hà Nội với kho ở Bình Dương. Thường phải thuê đường truyền của nhà mạng.\n- **Internet:** mạng của các mạng, nối hàng triệu mạng trên thế giới bằng một bộ quy tắc chung. Không ai sở hữu toàn bộ.\n\nQuán cà phê có máy tính tiền, máy in hóa đơn và máy tính bảng nối cùng một bộ phát Wi-Fi: đó là LAN. Chuỗi 20 quán gửi doanh thu về trụ sở: đó là WAN. Khách xem thực đơn trên điện thoại ở nhà: đó là Internet.\n\n## 2. Dữ liệu di chuyển thế nào?\n\nKhi khách gửi một yêu cầu, dữ liệu được cắt thành nhiều **gói tin**. Mỗi gói có địa chỉ nơi gửi và nơi nhận, giống phong bì thư. Các **bộ định tuyến** đọc địa chỉ và chuyển gói đi tiếp. Các gói có thể đi nhiều đường khác nhau rồi được ghép lại ở đích.\n\nBộ quy tắc chung gọi là **TCP/IP**. **IP** lo địa chỉ và đường đi. **TCP** lo việc nhận đủ, đúng thứ tự, thiếu thì gửi lại.\n\nMáy tính làm việc với địa chỉ số. Con người nhớ tên. **DNS** là danh bạ đổi tên miền như `shopcuaban.vn` thành địa chỉ IP. DNS hỏng thì website vẫn chạy, nhưng khách không tìm thấy đường đến.\n\n## 3. Mô hình khách chủ và ba lớp của một website bán hàng\n\n**Máy khách** là trình duyệt hoặc ứng dụng gửi yêu cầu. **Máy chủ** nhận yêu cầu và trả kết quả. Một website bán hàng thường có ba lớp:\n\n| Lớp | Làm việc gì | Hỏng thì khách thấy gì |\n| :--- | :--- | :--- |\n| Giao diện | Hiển thị trang, nút bấm | Trang vỡ, nút không phản hồi |\n| Xử lý nghiệp vụ | Tính giá, kiểm mã giảm giá, tạo đơn | Báo lỗi khi bấm mua |\n| Dữ liệu | Lưu sản phẩm, tồn kho, đơn hàng | Giá sai, tồn kho sai |\n\nNgoài ba lớp này còn có dịch vụ bên ngoài: cổng thanh toán, tính phí giao hàng, gửi tin nhắn. Một dịch vụ ngoài bị nghẽn cũng làm đơn hàng đứng lại.\n\n> [!EXAMPLE] Ví dụ 1: Khoanh vùng lỗi trong mười phút\n> **Hiện tượng:** lúc 20 giờ, nhiều khách báo không mua được.\n> **Bước 1:** mở website bằng mạng di động thay vì Wi-Fi của shop. Vào được, vậy tên miền và đường mạng ổn.\n> **Bước 2:** thêm hàng vào giỏ được. Giao diện và dữ liệu đang chạy.\n> **Bước 3:** chọn thanh toán khi nhận hàng, đặt được. Chọn thanh toán thẻ, báo lỗi.\n> **Kết luận:** lỗi nằm ở kết nối với cổng thanh toán.\n> **Xử lý tạm:** ẩn lựa chọn thẻ, ghi thông báo ngắn, liên hệ nhà cung cấp cổng.\n> **Vì sao cách này tốt:** mỗi bước loại được một nhóm nguyên nhân, không phải sửa mò.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Bạn không cần biết lập trình để khoanh vùng lỗi. Bạn cần biết đường đi có những chặng nào.\n\n## 4. Các ứng dụng chính trên Internet\n\n- **Web:** kho trang liên kết với nhau, xem bằng trình duyệt. Web là **một ứng dụng chạy trên** Internet, không phải là Internet.\n- **Thư điện tử:** xác nhận đơn, hóa đơn, chăm sóc khách.\n- **Truyền tệp:** đưa ảnh, dữ liệu lên máy chủ.\n- **Gọi thoại, hình qua mạng:** tư vấn từ xa.\n- **Phát trực tiếp:** livestream bán hàng.\n- **Giao diện lập trình (API):** cho hai hệ thống tự nói chuyện với nhau, chẳng hạn sàn gửi đơn vào phần mềm kho.\n\nNgười dùng thấy web. Người kinh doanh nên chú ý đến API, vì nó quyết định đơn hàng tự chảy vào kho hay nhân viên phải gõ lại từng đơn.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i02_art2",
      "moduleId": "ecm_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Trả bao nhiêu tiền cho đường truyền là đủ?",
      "summary": "Chọn nhà cung cấp dịch vụ, tính băng thông cần có và đổi thời gian ngừng hoạt động thành tiền.",
      "contentText": "> Câu hỏi của bài: **gói máy chủ rẻ hơn 5 triệu đồng mỗi tháng nhưng hay chập chờn. Đó là tiết kiệm hay lãng phí?**\n\nHọc xong bài này, bạn ước lượng được băng thông cần cho một website và so sánh được chi phí kết nối với thiệt hại khi ngừng hoạt động *(CLO1, CLO2)*.\n\n## 1. Ai cung cấp gì?\n\n- **ISP (nhà cung cấp dịch vụ Internet):** nối bạn vào mạng, ví dụ các hãng viễn thông.\n- **Nhà cung cấp máy chủ, đám mây:** cho thuê nơi đặt website.\n- **Nhà đăng ký tên miền:** cho thuê tên theo năm. Bạn không sở hữu vĩnh viễn, quên gia hạn là có thể mất.\n- **Mạng phân phối nội dung (CDN):** lưu bản sao ảnh, video gần người xem để tải nhanh hơn.\n\nKhi chọn ISP hoặc nơi đặt máy chủ, hãy hỏi: tốc độ tải xuống **và** tải lên, mức cam kết hoạt động, thời gian hỗ trợ, cách tính khi vượt mức và cách rời đi khi muốn đổi nhà cung cấp.\n\n## 2. Băng thông và độ trễ\n\n**Băng thông** là lượng dữ liệu truyền được trong một giây, tính bằng Mbps (triệu bit mỗi giây). **Độ trễ** là thời gian chờ trước khi dữ liệu bắt đầu tới, tính bằng mili giây.\n\nHãy nghĩ đến đường cao tốc. Băng thông là số làn xe. Độ trễ là quãng đường. Thêm làn không làm quãng đường ngắn lại. Vì vậy máy chủ đặt quá xa vẫn chậm dù băng thông lớn.\n\nĐơn vị dễ nhầm: tệp tính bằng **byte (B)**, đường truyền tính bằng **bit (b)**. Một byte bằng 8 bit.\n\n> [!EXAMPLE] Ví dụ 1: Đợt khuyến mãi cần bao nhiêu băng thông?\n> **Trang sản phẩm** nặng 3 MB. **Lúc cao điểm** có 500 người mở trang trong một phút.\n> **Lượng dữ liệu:** 500 × 3 = 1.500 MB, đổi ra bit là 1.500 × 8 = 12.000 Mb.\n> **Băng thông cần:** 12.000 chia 60 giây bằng 200 Mbps.\n> **Nén ảnh để trang còn 1 MB:** cần 4.000 chia 60, khoảng 67 Mbps.\n> **Phía khách:** với mạng 20 Mbps, trang 3 MB cần ít nhất 24 chia 20 là 1,2 giây. Trang 1 MB cần 0,4 giây.\n> **Bài học:** giảm dung lượng ảnh rẻ hơn mua thêm băng thông, và khách cũng được lợi.\n\nPhép tính này là mức tối thiểu lý thuyết. Thực tế còn độ trễ, thiết bị yếu và nhiều yêu cầu nhỏ, nên hãy cộng thêm phần dự phòng.\n\n## 3. Chi phí khi hệ thống ngừng chạy\n\nNhà cung cấp thường cam kết tỷ lệ thời gian hoạt động, chẳng hạn 99,9%. Con số nghe rất đẹp. Hãy đổi nó ra phút.\n\n> [!EXAMPLE] Ví dụ 2: Đổi phần trăm thành tiền\n> **Một tháng 30 ngày** có 43.200 phút.\n> **Cam kết 99,5%:** có thể ngừng 216 phút. **Cam kết 99,9%:** có thể ngừng 43,2 phút.\n> **Shop doanh thu 3 tỷ đồng mỗi tháng:** trung bình mỗi phút thu khoảng 69,4 nghìn đồng.\n> **Doanh thu có thể mất:** 216 phút là 15 triệu đồng, 43,2 phút là 3 triệu đồng. Chênh nhau 12 triệu đồng.\n> **Nếu lãi gộp 30%:** phần lãi chênh nhau là 3,6 triệu đồng, thấp hơn 5 triệu đồng tiền máy chủ tăng thêm.\n> **Nhưng** nếu sự cố rơi vào giờ cao điểm, khi doanh thu mỗi phút gấp ba, phần lãi mất thêm là 10,8 triệu đồng. Lúc đó gói tốt đáng tiền.\n\nCâu trả lời cho câu hỏi đầu bài: tùy vào **lúc nào** hệ thống hỏng. Hãy so sánh bằng **lãi gộp mất đi**, không phải doanh thu, và xét riêng giờ cao điểm. Ngoài ra còn cái giá khó đo: khách bỏ đi và không quay lại.\n\n## 4. Các khoản chi phí kết nối thường bị quên\n\n- Gia hạn tên miền và chứng chỉ bảo mật.\n- Dung lượng lưu trữ ảnh, video tăng theo thời gian.\n- Phí vượt lưu lượng trong đợt khuyến mãi.\n- Đường truyền dự phòng cho buổi livestream lớn.\n- Công người sao lưu và thử khôi phục dữ liệu.\n\n> [!TIP] Góc nhìn Việt Nam\n> Tháng 10/2026, Việt Nam có khoảng **89,1 triệu** người dùng Internet, tương đương **87,1%** dân số. Tốc độ tải xuống trung vị đạt gần **220 Mbps** trên mạng di động và hơn **301 Mbps** trên mạng cố định. Đường truyền trung vị không còn là rào cản chính. Trang chậm thường do ảnh nặng, mã thừa hoặc máy chủ yếu. Hãy nhớ trung vị nghĩa là một nửa số lần đo thấp hơn mức này.\n> Nguồn: [DataReportal, Digital 2027 Vietnam](https://datareportal.com/reports/digital-2027-vietnam)",
      "config": {},
      "estimatedMinutes": 22,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i02_art3",
      "moduleId": "ecm_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Ba vòng cửa Internet, Intranet, Extranet",
      "summary": "Phân biệt ba loại mạng theo người được vào, thiết kế quyền truy cập và hiểu vai trò của trình duyệt web.",
      "contentText": "> Câu hỏi của bài: **nhà cung cấp cần biết tồn kho để giao thêm hàng. Gửi họ mật khẩu quản trị có được không?**\n\nHọc xong bài này, bạn phân biệt được Internet, Intranet, Extranet, thiết kế được quyền truy cập cho từng nhóm và giải thích được trình duyệt làm việc gì *(CLO1, CLO4)*.\n\n## 1. Khác nhau ở người được vào\n\nBa loại mạng này dùng **cùng một công nghệ**: TCP/IP, trang web, trình duyệt. Điểm khác nhau là **ai được phép vào**.\n\n| | Internet | Intranet | Extranet |\n| :--- | :--- | :--- | :--- |\n| Người dùng | Bất kỳ ai | Nhân viên trong tổ chức | Nhân viên và đối tác được chọn |\n| Nội dung | Thông tin công khai, bán hàng | Quy trình, bảng lương, tài liệu nội bộ | Tồn kho, đơn đặt hàng, tiến độ giao |\n| Mục đích | Tiếp cận khách | Phối hợp bên trong | Phối hợp giữa các tổ chức |\n| Ví dụ | Trang bán hàng | Cổng nhân sự | Cổng dành cho đại lý |\n\nHãy hình dung một nhà hàng. Phòng ăn là Internet, ai cũng vào được. Phòng nhân viên là Intranet. Cửa sau nơi nhà cung cấp giao rau là Extranet: họ vào được kho lạnh, không vào được quầy thu ngân.\n\n## 2. Thiết kế quyền truy cập\n\nNguyên tắc là **quyền tối thiểu**: mỗi người chỉ thấy đúng phần cần cho công việc.\n\n> [!EXAMPLE] Ví dụ 1: Cổng thông tin của một thương hiệu mỹ phẩm\n> **Nhà cung cấp chai lọ:** xem tồn kho chai lọ và lịch đặt hàng. Không xem giá bán, không xem khách hàng.\n> **Đại lý:** đặt hàng, xem công nợ của chính mình. Không xem công nợ của đại lý khác.\n> **Nhân viên chăm sóc khách:** xem đơn hàng và số điện thoại đã che bớt. Không xuất được toàn bộ danh sách.\n> **Kế toán:** xem hóa đơn, công nợ. Không sửa sản phẩm.\n> **Khi một người nghỉ việc:** khóa tài khoản trong ngày, vì mỗi người có tài khoản riêng.\n> **Lợi ích đo được:** trước đây nhân viên gửi báo cáo tồn kho 20 lần mỗi tháng, mỗi lần 30 phút. Cổng này tiết kiệm 10 giờ công mỗi tháng.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Đưa mật khẩu quản trị là mở cả nhà cho người chỉ cần vào kho. Cách đúng là tạo tài khoản riêng, giới hạn quyền, ghi nhật ký và thu hồi khi hết hợp tác.\n\nLàm việc từ xa cần thêm **VPN (mạng riêng ảo)**. VPN tạo một đường hầm được mã hóa qua Internet để nhân viên vào Intranet như đang ở văn phòng. VPN bảo vệ đường đi, không bảo vệ bạn khỏi việc tự nhập mật khẩu vào trang giả.\n\n## 3. Trình duyệt web làm gì?\n\n**Trình duyệt** gửi yêu cầu đến máy chủ, nhận mã và vẽ thành trang. Ba thành phần chính của trang là **HTML** (nội dung, cấu trúc), **CSS** (hình thức) và **JavaScript** (hành vi).\n\nBa điều người kinh doanh cần hiểu:\n\n- **HTTP và HTTPS:** HTTPS mã hóa dữ liệu trên đường truyền. Ổ khóa cho biết đường truyền được bảo vệ. Nó **không** chứng minh người bán trung thực. Trang lừa đảo cũng có thể có HTTPS.\n- **Cookie:** mẩu dữ liệu nhỏ trình duyệt lưu lại, giúp nhớ giỏ hàng, nhớ đăng nhập và cũng có thể theo dõi hành vi. Cần cho người dùng biết và lựa chọn.\n- **Tương thích:** cùng một trang có thể hiện khác nhau trên từng trình duyệt và cỡ màn hình. Hãy thử ít nhất hai trình duyệt và một điện thoại giá rẻ.\n\n## 4. Giao tiếp khi có sự cố kỹ thuật\n\nGiao tiếp chuyên nghiệp trong môi trường số cần rõ và đủ. Một tin báo lỗi tốt có năm phần: hiện tượng, thời điểm, thiết bị, các bước dẫn đến lỗi, ảnh chụp đã che dữ liệu cá nhân.\n\n- **Chưa tốt:** \"Web lỗi rồi, sửa gấp!\"\n- **Tốt:** \"Từ 20 giờ 05, khách chọn thanh toán thẻ thì hiện 'lỗi 502'. Thanh toán khi nhận hàng vẫn được. Đã thử trên hai trình duyệt. Ảnh đính kèm.\"\n\nTin thứ hai giúp kỹ thuật viên bỏ qua ba câu hỏi. Đó là thời gian doanh nghiệp tiết kiệm được.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Coi Web và Internet là một.** Web là một dịch vụ chạy trên Internet.\n> **Phân biệt Intranet và LAN sai tiêu chí.** LAN nói về phạm vi địa lý. Intranet nói về người được vào.\n> **Quên đổi byte sang bit.** Phải nhân 8.\n> **Nghĩ HTTPS nghĩa là trang đáng tin.** HTTPS chỉ bảo vệ đường truyền.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Trang nặng 2 MB, lúc cao điểm có 300 người mở trong một phút. Cần băng thông tối thiểu bao nhiêu?\n2. Một chuỗi nhà thuốc cho công ty dược xem tồn kho của riêng các thuốc họ cung cấp. Đó là loại mạng nào?\n3. Khách vào được bằng địa chỉ IP nhưng không vào được bằng tên miền. Nên nghi chặng nào?\n\n*Đáp án: (1) 300 × 2 × 8 = 4.800 Mb, chia 60 bằng 80 Mbps. (2) Extranet. (3) DNS.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [MDN, Internet hoạt động như thế nào](https://developer.mozilla.org/en-US/docs/Learn_web_development/Howto/Web_mechanics/How_does_the_Internet_work).\n- [Information Systems for Business and Beyond, Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/189).",
      "config": {},
      "estimatedMinutes": 22,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i02_fc",
      "moduleId": "ecm_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Hạ tầng của thương mại điện tử (7 thẻ)",
      "summary": "Ghi nhớ LAN, WAN, TCP/IP, DNS, băng thông, Intranet và Extranet.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ecm_fc02_1",
            "front": "LAN và WAN khác nhau ở điểm nào?",
            "back": "LAN nối thiết bị trong phạm vi nhỏ, tổ chức tự quản lý. WAN nối nhiều LAN ở xa nhau, thường thuê đường truyền."
          },
          {
            "id": "ecm_fc02_2",
            "front": "TCP và IP lo việc gì?",
            "back": "IP lo địa chỉ và đường đi của gói tin. TCP lo nhận đủ, đúng thứ tự, thiếu thì gửi lại."
          },
          {
            "id": "ecm_fc02_3",
            "front": "DNS dùng để làm gì?",
            "back": "Đổi tên miền dễ nhớ thành địa chỉ IP mà máy tính dùng."
          },
          {
            "id": "ecm_fc02_4",
            "front": "Băng thông khác độ trễ thế nào?",
            "back": "Băng thông là lượng dữ liệu truyền được mỗi giây. Độ trễ là thời gian chờ trước khi dữ liệu bắt đầu tới."
          },
          {
            "id": "ecm_fc02_5",
            "front": "Intranet và Extranet khác nhau ở điểm nào?",
            "back": "Intranet chỉ dành cho người trong tổ chức. Extranet mở thêm cho đối tác được chọn."
          },
          {
            "id": "ecm_fc02_6",
            "front": "HTTPS bảo đảm điều gì và không bảo đảm điều gì?",
            "back": "Mã hóa dữ liệu trên đường truyền. Không bảo đảm người bán trung thực."
          },
          {
            "id": "ecm_fc02_7",
            "front": "Nguyên tắc quyền tối thiểu là gì?",
            "back": "Mỗi người chỉ được cấp đúng quyền cần cho công việc, thu hồi khi không còn cần."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i02_quiz",
      "moduleId": "ecm_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Cơ sở hạ tầng của thương mại điện tử (8 câu • 14 phút)",
      "summary": "Kiểm tra kiến trúc mạng, băng thông, ba loại mạng và trình duyệt.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "ecm_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Thành phần nào đổi tên miền thành địa chỉ IP?",
            "options": [
              {
                "id": "a",
                "text": "CSS"
              },
              {
                "id": "b",
                "text": "DNS"
              },
              {
                "id": "c",
                "text": "VPN"
              },
              {
                "id": "d",
                "text": "Cookie"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "DNS là danh bạ tên miền của Internet.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "ecm_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Phát biểu nào đúng về **Web** và **Internet**?",
            "options": [
              {
                "id": "a",
                "text": "Web là tên khác của Internet"
              },
              {
                "id": "b",
                "text": "Internet là một phần của Web"
              },
              {
                "id": "c",
                "text": "Web là một dịch vụ chạy trên Internet"
              },
              {
                "id": "d",
                "text": "Web chỉ dùng trong mạng nội bộ"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Internet là hạ tầng mạng. Web, thư điện tử, gọi thoại qua mạng là các dịch vụ chạy trên đó.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "ecm_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Cổng cho đại lý được chọn đặt hàng và xem công nợ của mình là ví dụ của:",
            "options": [
              {
                "id": "a",
                "text": "Extranet"
              },
              {
                "id": "b",
                "text": "Intranet"
              },
              {
                "id": "c",
                "text": "LAN"
              },
              {
                "id": "d",
                "text": "Trang web công khai"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Extranet mở một phần hệ thống nội bộ cho đối tác được cấp quyền.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "ecm_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Trang nặng 2,5 MB. Lúc cao điểm có 240 người mở trang trong một phút. Băng thông tối thiểu theo lý thuyết là:",
            "options": [
              {
                "id": "a",
                "text": "10 Mbps"
              },
              {
                "id": "b",
                "text": "40 Mbps"
              },
              {
                "id": "c",
                "text": "600 Mbps"
              },
              {
                "id": "d",
                "text": "80 Mbps"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "240 × 2,5 = 600 MB, đổi ra 4.800 Mb. Chia 60 giây được 80 Mbps.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "ecm_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Khách mở được website, thêm giỏ hàng được, đặt thanh toán khi nhận hàng được, nhưng trả bằng thẻ thì báo lỗi. Nên kiểm tra gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Tên miền có hết hạn không"
              },
              {
                "id": "b",
                "text": "Kết nối với cổng thanh toán"
              },
              {
                "id": "c",
                "text": "Wi-Fi của khách"
              },
              {
                "id": "d",
                "text": "Ảnh sản phẩm có quá nặng không"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Các bước trước đều chạy nên tên miền, mạng, giao diện và dữ liệu ổn. Chỉ chặng thanh toán thẻ gặp lỗi.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "ecm_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Tăng gấp đôi băng thông mà trang vẫn phản hồi chậm ngay từ đầu. Nguyên nhân hợp lý nhất là:",
            "options": [
              {
                "id": "a",
                "text": "Băng thông vẫn còn quá nhỏ"
              },
              {
                "id": "b",
                "text": "Trình duyệt không hỗ trợ HTTPS"
              },
              {
                "id": "c",
                "text": "Độ trễ cao, chẳng hạn máy chủ đặt quá xa người dùng"
              },
              {
                "id": "d",
                "text": "Trang có quá ít ảnh"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Băng thông và độ trễ là hai việc khác nhau. Thêm băng thông không rút ngắn thời gian chờ ban đầu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "ecm_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Gói máy chủ A cam kết 99,5%, gói B cam kết 99,9%. Trong tháng 30 ngày, B có thể ngừng ít hơn A tối đa bao nhiêu phút?",
            "options": [
              {
                "id": "a",
                "text": "43,2 phút"
              },
              {
                "id": "b",
                "text": "216 phút"
              },
              {
                "id": "c",
                "text": "0,4 phút"
              },
              {
                "id": "d",
                "text": "172,8 phút"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "A có thể ngừng 216 phút, B là 43,2 phút. Chênh lệch là 172,8 phút.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "ecm_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Tin nhắn báo lỗi nào giúp bộ phận kỹ thuật xử lý nhanh nhất?",
            "options": [
              {
                "id": "a",
                "text": "\"Từ 9 giờ, bấm Thanh toán trên điện thoại Android thì hiện lỗi 500, máy tính vẫn được, ảnh kèm theo\""
              },
              {
                "id": "b",
                "text": "\"Web hư rồi mọi người ơi\""
              },
              {
                "id": "c",
                "text": "\"Sửa gấp giúp, khách đang chửi\""
              },
              {
                "id": "d",
                "text": "\"Hình như hôm nay mạng hơi chậm\""
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tin báo tốt nêu hiện tượng, thời điểm, thiết bị, các bước và bằng chứng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=AjZrhWVTM3U",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i03_art",
      "moduleId": "ecm_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Vì sao khách chọn shop đắt hơn?",
      "summary": "Phân tích hành vi, năm bước quyết định mua và chấm điểm lựa chọn của khách trên mạng.",
      "contentText": "> Câu hỏi của bài: **hai shop bán cùng một chiếc tai nghe. Shop đắt hơn 40 nghìn đồng lại bán chạy hơn. Khách đang mua cái gì?**\n\nHọc xong bài này, bạn phân tích được quá trình quyết định mua trực tuyến và dùng bảng chấm điểm để giải thích lựa chọn của khách *(CLO2, CLO3)*.\n\n## 1. Khách hàng trên Internet là ai?\n\nNgười **mua**, người **dùng** và người **quyết định** có thể là ba người khác nhau. Con xin mua sách, mẹ chọn shop, bố trả tiền. Với khách doanh nghiệp còn có thêm người đề xuất, người duyệt và kế toán.\n\nKhách cá nhân thường mua nhanh và chịu ảnh hưởng của cảm xúc, đánh giá, bạn bè. Khách doanh nghiệp mua lâu hơn, cần báo giá, hóa đơn, điều khoản giao hàng. Dùng cùng một trang bán hàng cho cả hai nhóm thường không hiệu quả với nhóm nào.\n\nBốn nhóm yếu tố ảnh hưởng đến hành vi:\n\n- **Cá nhân:** tuổi, thu nhập, nghề nghiệp, thời gian rảnh.\n- **Tâm lý:** nhu cầu, cảm nhận rủi ro, trải nghiệm trước đó.\n- **Xã hội:** gia đình, nhóm bạn, người có ảnh hưởng.\n- **Môi trường số:** tốc độ trang, cách hiển thị, đánh giá, thông báo.\n\n## 2. Năm bước quyết định mua\n\n| Bước | Khách làm gì trên mạng | Shop nên làm gì |\n| :--- | :--- | :--- |\n| Nhận ra nhu cầu | Thấy video, tai nghe cũ hỏng | Nội dung nói đúng vấn đề |\n| Tìm thông tin | Gõ từ khóa, hỏi nhóm, xem video | Có mặt đúng chỗ khách tìm |\n| So sánh | Mở nhiều thẻ, đọc đánh giá xấu trước | Nêu rõ thông số, chính sách |\n| Mua | Bỏ giỏ, chọn cách trả tiền | Ít bước, phí rõ từ đầu |\n| Sau mua | Kiểm hàng, đánh giá, đổi trả | Hỏi thăm, xử lý lỗi nhanh |\n\nKhách không luôn đi đủ năm bước. Mua nước rửa chén quen dùng thì gần như nhảy thẳng đến bước mua. Mua máy tính thì họ quay đi quay lại giữa tìm và so sánh.\n\nBước **sau mua** hay bị quên. Khách tự hỏi mình có mua hớ không. Đây gọi là **bất hòa sau mua**. Một tin nhắn hướng dẫn sử dụng gửi đúng lúc giúp giảm cảm giác đó và giảm hoàn hàng.\n\n## 3. Rủi ro cảm nhận: rào cản lớn nhất\n\nKhi không được cầm món hàng, khách sợ sáu điều: hàng không đúng mô tả, mất tiền, lộ dữ liệu, mất thời gian, bị người khác chê và hàng không an toàn. Mỗi nỗi sợ cần một bằng chứng khác nhau. Sợ sai cỡ thì cần bảng số đo. Sợ mất tiền thì cần chính sách hoàn tiền rõ ràng. Giảm giá không chữa được nỗi sợ hàng giả.\n\n> [!EXAMPLE] Ví dụ 1: Chấm điểm hai shop tai nghe\n> **Khách coi trọng:** giá 40%, độ tin cậy 40%, giao hàng 20%. Điểm từ 1 đến 10.\n> **Shop A:** giá 9, tin cậy 5, giao hàng 6. Tổng: 9 × 0,4 + 5 × 0,4 + 6 × 0,2 = 6,8.\n> **Shop B, đắt hơn 40 nghìn đồng:** giá 7, tin cậy 9, giao hàng 8. Tổng: 7 × 0,4 + 9 × 0,4 + 8 × 0,2 = 8,0.\n> **Khách chọn B** dù đắt hơn.\n> **Nếu A giảm giá thêm** để đạt 10 điểm giá, tổng chỉ lên 7,2. Vẫn thua.\n> **Nếu A nâng độ tin cậy** từ 5 lên 9 bằng ảnh thật, bảo hành và trả lời đánh giá, tổng lên 8,4. Thắng.\n\nĐó là câu trả lời cho câu hỏi đầu bài: khách mua món hàng **và** mua sự yên tâm. Bảng chấm điểm không nói thay khách. Trọng số phải lấy từ khảo sát hoặc phỏng vấn, không phải do shop tự nghĩ.\n\n## 4. Đọc đánh giá một cách trung thực\n\nĐánh giá giúp người sau giảm rủi ro. Vì vậy mua đánh giá giả là lừa người mua, và cũng làm hỏng dữ liệu của chính bạn. Hãy trả lời đánh giá xấu bằng ba ý: ghi nhận, giải thích ngắn, cách khắc phục. Đừng tranh cãi và đừng công khai thông tin của khách.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i03_art2",
      "moduleId": "ecm_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Từ xem đến mua, khách rơi ở đâu?",
      "summary": "Phân loại sản phẩm hợp bán trực tuyến, chọn cách tiếp cận khách và đọc phễu mua hàng.",
      "contentText": "> Câu hỏi của bài: **20.000 lượt xem, 360 đơn hàng. Nên mua thêm quảng cáo hay sửa trang thanh toán?**\n\nHọc xong bài này, bạn đánh giá được sản phẩm nào hợp bán trực tuyến, chọn được cách tiếp cận phù hợp và tìm ra điểm nghẽn trong phễu mua hàng *(CLO2, CLO3, CLO4)*.\n\n## 1. Sản phẩm nào hợp bán trên mạng?\n\nCác nhà kinh tế chia sản phẩm theo mức độ khách biết được chất lượng:\n\n- **Hàng tìm kiếm:** biết chất lượng trước khi mua nhờ thông số. Ví dụ thẻ nhớ, sách, pin.\n- **Hàng trải nghiệm:** dùng rồi mới biết. Ví dụ áo quần, mỹ phẩm, khóa học.\n- **Hàng niềm tin:** dùng rồi vẫn khó đánh giá. Ví dụ thực phẩm chức năng, dịch vụ sửa xe.\n\nHàng tìm kiếm dễ bán trực tuyến nhất, và cũng dễ bị so giá nhất. Hàng trải nghiệm cần video, bảng số đo, đổi trả. Hàng niềm tin cần chứng nhận, chuyên gia, nguồn gốc rõ ràng.\n\nBốn đặc tính khác cần xem:\n\n- **Giá trị so với khối lượng:** đồng hồ dễ gửi hơn xi măng.\n- **Độ bền khi vận chuyển:** thủy tinh, thực phẩm tươi cần đóng gói riêng.\n- **Tiêu chuẩn hóa:** hàng giống nhau ít bị trả hơn.\n- **Tần suất mua lại:** tã, cà phê giúp chia nhỏ chi phí tìm khách.\n\n> [!EXAMPLE] Ví dụ 1: Bảng số đo đáng giá bao nhiêu?\n> **Shop áo thun:** 500 đơn mỗi tháng, 12% bị trả vì sai cỡ, tức 60 đơn.\n> **Mỗi đơn trả** tốn 45 nghìn đồng giao hàng và xử lý, đồng thời mất 90 nghìn đồng lãi gộp.\n> **Thêm bảng số đo và ảnh người mẫu ghi chiều cao, cân nặng:** tỷ lệ trả còn 7%, tức 35 đơn.\n> **Giảm được:** 25 đơn. Tiết kiệm 25 × 45 nghìn = 1,125 triệu đồng và giữ được 25 × 90 nghìn = 2,25 triệu đồng lãi gộp.\n> **Tổng lợi ích:** 3,375 triệu đồng mỗi tháng, từ một việc làm trong một buổi.\n\n## 2. Các cách mua sắm trực tuyến\n\n- **Mua có chủ đích:** khách biết mình cần gì, gõ tên sản phẩm. Hãy tối ưu tìm kiếm và thông số.\n- **Dạo xem:** khách lướt mạng xã hội và mua vì thấy thích. Hãy dùng hình ảnh, video ngắn.\n- **Mua theo người dẫn:** mua trong livestream hoặc theo gợi ý. Niềm tin nằm ở người bán hàng.\n- **Mua định kỳ:** đặt lịch giao sữa, giấy. Hãy làm cho việc tạm dừng cũng dễ như đăng ký.\n\nNhiều người xem ở cửa hàng rồi mua trên mạng, hoặc làm ngược lại. Vì vậy đơn hàng tại cửa hàng có thể đến từ một bài đăng. Đừng kết luận kênh nào vô dụng chỉ vì nó không phải điểm chạm cuối cùng.\n\n## 3. Tiếp cận khách ở đâu?\n\n| Khách đang ở đâu | Cách tiếp cận | Điểm cần cẩn thận |\n| :--- | :--- | :--- |\n| Đang tìm mua | Tìm kiếm, sàn thương mại điện tử | Cạnh tranh giá |\n| Chưa biết mình cần | Video ngắn, người có ảnh hưởng | Nhiều lượt xem, ít đơn |\n| Đã biết shop | Thư điện tử, tin nhắn, nhóm khách | Phải có sự đồng ý |\n| Đã mua | Hướng dẫn sử dụng, ưu đãi mua lại | Đừng gửi quá dày |\n\nKhi nhắn cho khách, hãy xưng tên, nói lý do liên hệ, đưa một việc cần làm và cách từ chối nhận tin. Lịch sự và rõ ràng là kỹ năng nghề nghiệp, không phải phần trang trí.\n\n## 4. Đọc phễu mua hàng\n\n> [!EXAMPLE] Ví dụ 2: Tìm điểm nghẽn\n> **Số liệu tháng:** 20.000 lượt xem, 1.600 lượt thêm vào giỏ, 600 lượt bắt đầu thanh toán, 360 đơn.\n> **Xem sang giỏ:** 1.600 chia 20.000 bằng 8%.\n> **Giỏ sang thanh toán:** 600 chia 1.600 bằng 37,5%.\n> **Thanh toán sang đơn:** 360 chia 600 bằng 60%.\n> **Tỷ lệ chuyển đổi chung:** 360 chia 20.000 bằng 1,8%. **Tỷ lệ bỏ giỏ:** 1 trừ 360 chia 1.600, bằng 77,5%.\n> **Quan sát:** khách bỏ giỏ ngay khi thấy phí giao hàng ở trang giỏ.\n> **Phương án 1, hiện phí giao hàng từ trang sản phẩm:** nếu giỏ sang thanh toán lên 50%, có 800 × 60% = 480 đơn, tăng 120 đơn.\n> **Phương án 2, mua thêm quảng cáo:** muốn có thêm 120 đơn ở tỷ lệ 1,8% cần khoảng 6.670 lượt xem. Với giá 2.000 đồng mỗi lượt, tốn hơn 13 triệu đồng mỗi tháng.\n\nCâu trả lời cho câu hỏi đầu bài: sửa chỗ rò trước, rồi mới đổ thêm nước. Con số 50% là giả định cần kiểm tra bằng thử nghiệm.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo Metric, năm 2025 doanh số trên bốn sàn được theo dõi đạt **429,7 nghìn tỷ đồng**, tăng **34,75%**. Cùng lúc, số shop có đơn giảm **7,43%**, còn khoảng 601,8 nghìn shop. Shopee chiếm 56,04% doanh số, TikTok Shop chiếm 41,31%, tăng mạnh từ 29% năm trước. Thị trường lớn lên nhưng ít người bán chia nhau hơn. Kiểu mua dạo xem và mua theo người dẫn đang lấy thêm phần từ kiểu mua có chủ đích. Đây là ước tính của một công ty dữ liệu, chỉ gồm bốn sàn.\n> Nguồn: [Metric, thị trường thương mại điện tử Việt Nam 2025](https://metric.vn/resource/blog/thi-truong-tmdt-viet-nam-nam-2025-nhung-chuyen-dich-dang-chu-y)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Quên bước sau mua.** Quá trình quyết định có năm bước, không dừng ở lúc trả tiền.\n> **Nhầm hàng trải nghiệm với hàng niềm tin.** Hàng niềm tin dùng rồi vẫn khó biết chất lượng.\n> **Tính tỷ lệ bỏ giỏ trên tổng lượt xem.** Mẫu số là số lượt thêm vào giỏ.\n> **Cho rằng khách chỉ quan tâm đến giá.** Hãy xét cả rủi ro cảm nhận.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Phân loại theo ba nhóm hàng: thẻ nhớ, sữa rửa mặt, gói tư vấn dinh dưỡng.\n2. Một shop có 900 lượt thêm giỏ và 270 đơn. Tỷ lệ bỏ giỏ là bao nhiêu?\n3. Khách chấm shop C: giá 6, tin cậy 8, giao hàng 9, với trọng số 30%, 50%, 20%. Tính điểm.\n\n*Đáp án: (1) Tìm kiếm, trải nghiệm, niềm tin. (2) 1 trừ 30% bằng 70%. (3) 1,8 + 4,0 + 1,8 = 7,6.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax, Principles of Marketing, mục 3.3 về quá trình quyết định mua](https://openstax.org/books/principles-marketing/pages/3-3-the-consumer-purchasing-decision-process).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i03_fc",
      "moduleId": "ecm_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Khách hàng trên Internet (7 thẻ)",
      "summary": "Ghi nhớ quá trình quyết định mua, ba nhóm hàng, rủi ro cảm nhận và phễu mua hàng.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ecm_fc03_1",
            "front": "Năm bước của quá trình quyết định mua?",
            "back": "Nhận ra nhu cầu, tìm thông tin, so sánh lựa chọn, mua và đánh giá sau mua."
          },
          {
            "id": "ecm_fc03_2",
            "front": "Hàng tìm kiếm, hàng trải nghiệm, hàng niềm tin khác nhau thế nào?",
            "back": "Hàng tìm kiếm: biết chất lượng trước khi mua. Hàng trải nghiệm: dùng rồi mới biết. Hàng niềm tin: dùng rồi vẫn khó đánh giá."
          },
          {
            "id": "ecm_fc03_3",
            "front": "Rủi ro cảm nhận là gì?",
            "back": "Nỗi lo của khách khi không được cầm thử hàng, như sai mô tả, mất tiền, lộ dữ liệu. Mỗi nỗi lo cần một bằng chứng riêng."
          },
          {
            "id": "ecm_fc03_4",
            "front": "Tỷ lệ bỏ giỏ hàng tính thế nào?",
            "back": "Bằng 1 trừ số đơn hoàn tất chia cho số lượt thêm vào giỏ."
          },
          {
            "id": "ecm_fc03_5",
            "front": "Bất hòa sau mua là gì?",
            "back": "Cảm giác nghi ngờ quyết định của mình sau khi mua. Hướng dẫn và hỏi thăm đúng lúc giúp giảm nó."
          },
          {
            "id": "ecm_fc03_6",
            "front": "Vì sao nên sửa phễu trước khi tăng quảng cáo?",
            "back": "Vì khách mới cũng rơi ở đúng chỗ nghẽn cũ, nên tiền quảng cáo bị lãng phí theo cùng tỷ lệ."
          },
          {
            "id": "ecm_fc03_7",
            "front": "Khách doanh nghiệp mua khác khách cá nhân ở điểm nào?",
            "back": "Lâu hơn, nhiều người tham gia, cần báo giá, hóa đơn và điều khoản giao hàng."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i03_quiz",
      "moduleId": "ecm_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Khách hàng trên Internet (8 câu • 14 phút)",
      "summary": "Kiểm tra hành vi mua, đặc tính sản phẩm, cách tiếp cận và phễu mua hàng.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "ecm_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Bước cuối cùng trong quá trình quyết định mua năm bước là gì?",
            "options": [
              {
                "id": "a",
                "text": "Trả tiền"
              },
              {
                "id": "b",
                "text": "So sánh lựa chọn"
              },
              {
                "id": "c",
                "text": "Đánh giá sau mua"
              },
              {
                "id": "d",
                "text": "Tìm thông tin"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Sau khi mua, khách đánh giá trải nghiệm. Bước này ảnh hưởng đến việc mua lại và giới thiệu.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "ecm_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Sản phẩm nào là **hàng niềm tin**?",
            "options": [
              {
                "id": "a",
                "text": "Gói kiểm tra và bảo dưỡng động cơ xe"
              },
              {
                "id": "b",
                "text": "Thẻ nhớ 128 GB"
              },
              {
                "id": "c",
                "text": "Áo thun"
              },
              {
                "id": "d",
                "text": "Vở kẻ ngang"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sau khi dùng dịch vụ, khách vẫn khó biết thợ đã làm đủ và đúng hay chưa.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "ecm_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Shop có 2.400 lượt thêm vào giỏ và 600 đơn. Tỷ lệ bỏ giỏ là:",
            "options": [
              {
                "id": "a",
                "text": "25%"
              },
              {
                "id": "b",
                "text": "40%"
              },
              {
                "id": "c",
                "text": "60%"
              },
              {
                "id": "d",
                "text": "75%"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "600 chia 2.400 bằng 25% hoàn tất, nên 75% bỏ giỏ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "ecm_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Trọng số của khách: giá 50%, tin cậy 30%, giao hàng 20%. Shop X được 8, 6, 7. Shop Y được 6, 9, 9. Khách nghiêng về shop nào?",
            "options": [
              {
                "id": "a",
                "text": "Shop X, 7,2 điểm so với 7,0"
              },
              {
                "id": "b",
                "text": "Shop Y, 7,5 điểm so với 7,2"
              },
              {
                "id": "c",
                "text": "Hai shop bằng điểm"
              },
              {
                "id": "d",
                "text": "Shop X, vì giá luôn quyết định"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "X: 4 + 1,8 + 1,4 = 7,2. Y: 3 + 2,7 + 1,8 = 7,5.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "ecm_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Khách sợ mua nhầm cỡ giày. Biện pháp nào đánh đúng nỗi lo?",
            "options": [
              {
                "id": "a",
                "text": "Giảm giá thêm 10%"
              },
              {
                "id": "b",
                "text": "Tăng số bài đăng mỗi ngày"
              },
              {
                "id": "c",
                "text": "Bảng đo chân, ảnh thật và chính sách đổi cỡ"
              },
              {
                "id": "d",
                "text": "Đổi màu nút mua hàng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mỗi rủi ro cảm nhận cần đúng bằng chứng của nó. Giảm giá không làm giày vừa chân hơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "ecm_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Khách gõ đúng tên sản phẩm và so thông số. Đây là kiểu mua nào?",
            "options": [
              {
                "id": "a",
                "text": "Mua có chủ đích"
              },
              {
                "id": "b",
                "text": "Dạo xem"
              },
              {
                "id": "c",
                "text": "Mua theo người dẫn"
              },
              {
                "id": "d",
                "text": "Mua định kỳ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khách biết mình cần gì và chủ động tìm, nên thông số và tối ưu tìm kiếm rất quan trọng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "ecm_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Phễu tháng: 10.000 lượt xem, 1.000 thêm giỏ, 700 bắt đầu thanh toán, 140 đơn. Nên ưu tiên việc gì?",
            "options": [
              {
                "id": "a",
                "text": "Tăng quảng cáo để có thêm lượt xem"
              },
              {
                "id": "b",
                "text": "Chụp lại toàn bộ ảnh sản phẩm"
              },
              {
                "id": "c",
                "text": "Bỏ nút thêm vào giỏ"
              },
              {
                "id": "d",
                "text": "Rà soát trang thanh toán, vì chỉ 20% người bắt đầu thanh toán đặt xong"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Xem sang giỏ 10%, giỏ sang thanh toán 70%, thanh toán sang đơn chỉ 20%. Điểm nghẽn nằm ở trang thanh toán.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "ecm_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Khách để lại đánh giá một sao vì giao thiếu hàng. Trả lời nào phù hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Yêu cầu khách xóa đánh giá rồi mới xử lý"
              },
              {
                "id": "b",
                "text": "Xin lỗi, xác nhận sẽ gửi bù phần thiếu và mời khách nhắn riêng mã đơn"
              },
              {
                "id": "c",
                "text": "Đăng số điện thoại của khách để đối chất"
              },
              {
                "id": "d",
                "text": "Nhờ người quen viết mười đánh giá năm sao"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ghi nhận, nêu cách khắc phục và giữ kín thông tin cá nhân. Các cách còn lại vi phạm đạo đức hoặc làm mất niềm tin.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=0eKVizvYSUQ",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i04_art",
      "moduleId": "ecm_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Hỏi thị trường trước khi hỏi tiền",
      "summary": "Nghiên cứu thị trường trực tuyến, tính cỡ mẫu và chọn thị trường mục tiêu bằng tiêu chí rõ ràng.",
      "contentText": "> Câu hỏi của bài: **hai nghìn người bấm \"thích\" ý tưởng của bạn. Đó có phải bằng chứng họ sẽ mua?**\n\nHọc xong bài này, bạn thiết kế được một cuộc nghiên cứu thị trường nhỏ trên mạng và chọn được nhóm khách mục tiêu có lý do *(CLO3)*.\n\n## 1. E-marketing là gì và được lợi gì?\n\n**E-marketing (marketing trực tuyến)** là dùng Internet và công cụ số để tìm hiểu, thu hút, bán hàng và giữ khách. Nó không thay thế marketing. Sản phẩm, giá, phân phối và xúc tiến vẫn phải hợp nhau.\n\nLợi ích chính:\n\n- **Đo được:** biết bao nhiêu người xem, bấm, mua.\n- **Nhắm đúng nhóm:** theo từ khóa, sở thích, khu vực.\n- **Sửa nhanh:** thay một câu quảng cáo trong vài phút.\n- **Hai chiều:** khách trả lời, hỏi, góp ý ngay.\n\nGiới hạn cũng cần nói: phụ thuộc nền tảng, chi phí quảng cáo tăng theo cạnh tranh, dữ liệu theo dõi không đầy đủ và người dùng có quyền từ chối bị theo dõi.\n\n## 2. Bốn nguồn dữ liệu nghiên cứu trực tuyến\n\n| Nguồn | Trả lời câu hỏi gì | Hạn chế |\n| :--- | :--- | :--- |\n| Xu hướng tìm kiếm | Nhu cầu tăng hay giảm, theo mùa nào? | Là chỉ số tương đối, không phải số người |\n| Đánh giá trên sàn | Khách khen, chê điều gì? | Có thể có đánh giá giả |\n| Khảo sát trực tuyến | Khách nghĩ gì, trả bao nhiêu? | Người trả lời không đại diện cho tất cả |\n| Hành vi trên trang của bạn | Khách thật sự làm gì? | Chỉ có người đã ghé trang |\n\nHãy xếp bằng chứng theo sức nặng. Lời nói \"tôi sẽ mua\" yếu hơn việc để lại số điện thoại. Để lại số điện thoại yếu hơn việc đặt cọc. Lượt \"thích\" là bằng chứng yếu nhất, vì không tốn gì cả.\n\n> [!EXAMPLE] Ví dụ 1: Khảo sát cần bao nhiêu người?\n> **Mục tiêu:** ước lượng tỷ lệ sinh viên uống cà phê mang đi, sai số 5%, độ tin cậy 95%.\n> **Công thức:** $n = \\dfrac{z^2 \\cdot p(1-p)}{e^2}$, với z = 1,96, chưa biết p nên lấy 0,5, e = 0,05.\n> **Tính:** 3,8416 × 0,25 chia 0,0025 bằng 384,16. Làm tròn **lên** thành 385 người.\n> **Nếu chỉ có 100 người trả lời:** sai số khoảng 1,96 × 0,05 = 9,8%. Kết quả 40% nên đọc là từ khoảng 30% đến 50%.\n> **Cảnh báo:** 385 người trong một nhóm yêu cà phê vẫn cho kết quả lệch. Cỡ mẫu không chữa được việc chọn sai người.\n\nKhi khảo sát, hãy nói rõ mục đích, chỉ hỏi điều cần, không gộp hai ý vào một câu và cho biết dữ liệu được giữ bao lâu.\n\n## 3. Chọn thị trường mục tiêu\n\nQuá trình có ba bước, thường gọi là **STP**:\n\n1. **Phân khúc (Segmentation):** chia thị trường thành nhóm có nhu cầu giống nhau.\n2. **Chọn mục tiêu (Targeting):** chọn nhóm đáng phục vụ và phục vụ được.\n3. **Định vị (Positioning):** nói rõ vì sao nhóm đó nên chọn bạn.\n\nChia theo tuổi và giới tính thì dễ, nhưng chưa đủ. Trên mạng, nên chia theo **tình huống mua**: mua cho mình, mua tặng, mua gấp, mua lại. Hai người cùng 22 tuổi có thể mua cùng món hàng vì hai lý do khác hẳn nhau.\n\n> [!EXAMPLE] Ví dụ 2: Ba nhóm khách của một shop quà thủ công\n> **Nhóm A, sinh viên tặng bạn:** 5.000 người, 4% mua mỗi quý, lãi 40 nghìn đồng mỗi đơn. Lãi: 200 đơn × 40 nghìn = 8 triệu đồng.\n> **Nhóm B, người đi làm tặng sinh nhật:** 3.000 người, 5% mua, lãi 90 nghìn đồng. Lãi: 150 × 90 nghìn = 13,5 triệu đồng.\n> **Nhóm C, công ty tặng nhân viên:** 60 công ty, 5% mua, mỗi đơn 80 món, lãi 50 nghìn mỗi món. Lãi: 3 × 80 × 50 nghìn = 12 triệu đồng.\n> **Năng lực:** shop làm tối đa 200 món mỗi quý.\n> **Quyết định:** nhóm C cần 240 món nên vượt sức. Nhóm B lãi cao nhất và chỉ cần 150 món. Chọn B, dùng 50 món còn lại để thử một đơn nhỏ của nhóm C.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Lượt thích không phải nhu cầu. Nhu cầu phải đi kèm khả năng chi trả, và khả năng phục vụ của chính bạn.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i04_art2",
      "moduleId": "ecm_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Chọn kênh, làm PR và bán trong livestream",
      "summary": "So sánh phương pháp marketing trực tuyến, phân biệt PR với quảng cáo và tính lãi thật của một buổi livestream.",
      "contentText": "> Câu hỏi của bài: **một buổi livestream thu 30 triệu đồng. Vì sao shop chỉ còn hơn 2 triệu?**\n\nHọc xong bài này, bạn đánh giá được khả năng áp dụng từng hình thức PR và marketing trực tuyến cho một doanh nghiệp cụ thể, bằng số và bằng tiêu chí đạo đức *(CLO3, CLO5)*.\n\n## 1. Các phương pháp marketing trực tuyến\n\n| Phương pháp | Mạnh khi | Yếu khi |\n| :--- | :--- | :--- |\n| Tối ưu tìm kiếm (SEO) | Khách chủ động tìm, có thời gian xây dựng | Cần đơn ngay tuần này |\n| Quảng cáo tìm kiếm | Nhu cầu rõ, cần nhanh | Từ khóa quá đắt so với lãi |\n| Mạng xã hội, video ngắn | Sản phẩm đẹp, dễ trình diễn | Bán hàng kỹ thuật cho công ty |\n| Tiếp thị liên kết | Trả hoa hồng khi có đơn | Lãi gộp mỏng |\n| Người có ảnh hưởng | Cần niềm tin nhanh | Chọn sai người |\n| Thư điện tử, tin nhắn | Đã có danh sách khách đồng ý | Chưa có khách |\n| Livestream | Hàng cần xem dùng thử | Không có người dẫn tốt |\n\nKhông có kênh tốt nhất. Có kênh hợp với sản phẩm, lãi gộp và sức của đội.\n\n> [!EXAMPLE] Ví dụ 1: Chia 20 triệu đồng cho ba kênh\n> **Lãi gộp:** 160 nghìn đồng mỗi đơn.\n> **Quảng cáo tìm kiếm:** 15 triệu đồng, 100 đơn. Chi phí mỗi đơn 150 nghìn. Lãi còn 10 nghìn mỗi đơn, tổng 1 triệu đồng.\n> **Tiếp thị liên kết:** hoa hồng 40 nghìn mỗi đơn, 100 đơn, tốn 4 triệu đồng. Lãi 120 nghìn mỗi đơn, tổng 12 triệu đồng.\n> **Thư điện tử cho khách cũ:** 1 triệu đồng, 40 đơn. Chi phí mỗi đơn 25 nghìn. Lãi 135 nghìn mỗi đơn, tổng 5,4 triệu đồng.\n> **Kết luận vội:** bỏ quảng cáo tìm kiếm.\n> **Kiểm tra thêm:** 100 khách từ quảng cáo là khách mới. Nếu 30% mua lại một lần, có thêm 30 × 135 nghìn = 4,05 triệu đồng. Danh sách khách cũ cũng lớn lên nhờ họ.\n> **Quyết định:** giữ quảng cáo ở mức có lời, chuyển phần kém hiệu quả sang liên kết và đo lại sau một tháng.\n\n## 2. PR trực tuyến khác quảng cáo thế nào?\n\n**PR (quan hệ công chúng)** là xây dựng và giữ quan hệ, uy tín với các nhóm liên quan: khách, báo chí, cộng đồng, nhân viên. **Quảng cáo** là trả tiền để đăng đúng nội dung mình muốn. Với PR, người khác nói về bạn, nên đáng tin hơn và khó kiểm soát hơn.\n\nCác hình thức PR trực tuyến:\n\n- **Thông cáo và trang tin trên website:** dữ kiện, ảnh, người liên hệ rõ ràng.\n- **Quan hệ với báo điện tử, blogger:** gửi thông tin thật sự có giá trị cho độc giả của họ.\n- **Nội dung chuyên môn:** báo cáo, hướng dẫn, hội thảo trực tuyến.\n- **Hoạt động cộng đồng:** làm thật rồi mới kể.\n- **Xử lý khủng hoảng:** trả lời đúng, nhanh, một đầu mối.\n\nBài được trả tiền phải ghi rõ là quảng cáo hoặc tài trợ. Giấu điều đó là lừa người đọc, và khi bị lộ thì uy tín mất nhiều hơn số đơn thu được.\n\n**Khi có khủng hoảng**, hãy theo thứ tự: xác minh sự việc, nói điều đã biết và chưa biết, bảo vệ người bị ảnh hưởng, nêu việc đang làm, cập nhật đúng hẹn. Đừng xóa bình luận chê bai hợp lệ. Ảnh chụp màn hình đi nhanh hơn nút xóa.\n\n## 3. Livestream: doanh thu không phải lợi nhuận\n\n> [!EXAMPLE] Ví dụ 2: Hai giờ livestream\n> **Người xem:** 3.000. **Tỷ lệ mua:** 4%, tức 120 đơn. **Giá trị đơn:** 250 nghìn đồng. **Doanh thu:** 30 triệu đồng.\n> **Sau khi 10% đơn bị hoàn:** còn 108 đơn, doanh thu 27 triệu đồng.\n> **Giá vốn 55%:** 14,85 triệu đồng. **Phí sàn 14%:** 3,78 triệu đồng.\n> **Người dẫn:** 4 triệu đồng. **Mã giảm giá:** 2 triệu đồng.\n> **Còn lại:** 27 − 14,85 − 3,78 − 4 − 2 = 2,37 triệu đồng, chưa tính công chuẩn bị và phí giao hàng hoàn.\n> **Đòn bẩy lớn nhất:** giảm tỷ lệ hoàn bằng cách nói đúng số đo, chất liệu. Người dẫn hứa quá lời thì đơn cao hôm nay, đơn hoàn cao tuần sau.\n\nĐó là câu trả lời cho câu hỏi đầu bài.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo Luật Thương mại điện tử 2025, người livestream bán hàng phải cung cấp thông tin để xác thực danh tính, nói đúng nội dung quảng cáo đã được xác nhận và không được đưa thông tin sai về công dụng, chất lượng. Người bán phải đưa cho người dẫn giấy tờ chứng minh sản phẩm đủ điều kiện kinh doanh. Nền tảng phải lưu âm thanh, hình ảnh buổi livestream ít nhất **1 năm**. Vì vậy hãy chuẩn bị kịch bản kèm bằng chứng cho từng lời khẳng định.\n> Nguồn: [Luật 122/2025/QH15, Điều 22 đến Điều 24](https://thuvienphapluat.vn/van-ban/Thuong-mai/Luat-Thuong-mai-dien-tu-2025-so-122-2025-QH15-662035.aspx)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i04_art3",
      "moduleId": "ecm_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Website nhanh, câu trả lời nhanh",
      "summary": "Tối ưu website, đọc kết quả thử nghiệm A/B và tổ chức dịch vụ khách hàng trực tuyến.",
      "contentText": "> Câu hỏi của bài: **nút màu cam bán được 56 đơn, nút màu xanh bán 40 đơn. Đã đủ để đổi sang màu cam chưa?**\n\nHọc xong bài này, bạn lập được danh sách tối ưu website theo thứ tự ưu tiên, đọc đúng kết quả thử nghiệm và thiết kế được quy trình trả lời khách *(CLO3, CLO4)*.\n\n## 1. Tối ưu website bán hàng\n\nƯu tiên theo thứ tự: **vào được, hiểu được, tin được, mua được**.\n\n- **Vào được:** tải nhanh, dùng tốt trên điện thoại, có HTTPS.\n- **Hiểu được:** trong năm giây khách biết bạn bán gì, cho ai, khác gì.\n- **Tin được:** địa chỉ, chính sách đổi trả, đánh giá thật, ảnh thật.\n- **Mua được:** ít trường phải điền, phí hiện sớm, nhiều cách trả tiền.\n\nGoogle dùng ba chỉ số trải nghiệm trang, gọi là **Core Web Vitals**:\n\n| Chỉ số | Đo điều gì | Ngưỡng tốt |\n| :--- | :--- | :--- |\n| LCP | Nội dung lớn nhất hiện ra sau bao lâu | 2,5 giây trở xuống |\n| INP | Trang phản hồi thao tác nhanh đến đâu | 200 mili giây trở xuống |\n| CLS | Bố cục có bị nhảy khi tải không | 0,1 trở xuống |\n\nNguồn: [web.dev, Web Vitals](https://web.dev/articles/vitals).\n\nĐể thu hút người xem từ tìm kiếm, hãy trả lời đúng câu hỏi của khách. Mỗi trang nhắm một nhu cầu, tiêu đề rõ, ảnh có mô tả, các trang liên quan dẫn tới nhau. Một trang danh mục có 200 chữ hướng dẫn chọn cỡ hữu ích hơn một trang chép lại mô tả của nhà sản xuất.\n\n## 2. Thử nghiệm A/B: đừng vội mừng\n\nThử nghiệm A/B chia khách ngẫu nhiên thành hai nhóm, mỗi nhóm thấy một phiên bản, chỉ khác nhau **một** điểm.\n\n> [!EXAMPLE] Ví dụ 1: Cam hay xanh?\n> **Nút xanh:** 2.000 lượt xem, 40 đơn, tỷ lệ 2,0%. **Nút cam:** 2.000 lượt xem, 56 đơn, tỷ lệ 2,8%.\n> **Chênh lệch:** 0,8 điểm phần trăm, nghe như tăng 40%.\n> **Tỷ lệ gộp:** 96 chia 4.000 bằng 2,4%.\n> **Sai số chuẩn:** căn bậc hai của 0,024 × 0,976 × 2 chia 2.000, bằng khoảng 0,00484.\n> **Giá trị z:** 0,008 chia 0,00484, khoảng 1,65.\n> **Ngưỡng 95%:** 1,96. Kết quả **chưa đủ** để kết luận nút cam tốt hơn.\n> **Việc nên làm:** chạy tiếp theo số lượt xem đã định trước, đừng dừng đúng lúc thấy kết quả đẹp.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Chưa đủ bằng chứng không có nghĩa là hai nút như nhau. Nó chỉ có nghĩa là bạn chưa biết.\n\n## 3. Dịch vụ khách hàng trực tuyến\n\nKhách trên mạng không thấy nhân viên. Họ chỉ thấy **thời gian chờ** và **chất lượng câu trả lời**. Hãy chia câu hỏi theo ba tầng:\n\n1. **Tự phục vụ:** trang hỏi đáp, tra đơn hàng. Hợp với câu hỏi lặp lại.\n2. **Trợ lý tự động:** trả lời câu hỏi có mẫu, chuyển ngay cho người khi gặp khiếu nại.\n3. **Nhân viên:** đổi trả, sự cố, khách bực mình.\n\n> [!EXAMPLE] Ví dụ 2: Có nên dùng trợ lý tự động?\n> **Hiện tại:** 3.000 câu hỏi mỗi tháng, mỗi câu 8 phút, tổng 400 giờ công.\n> **Trợ lý xử lý được 45%:** 1.350 câu, tiết kiệm 180 giờ.\n> **Với 45 nghìn đồng mỗi giờ:** tiết kiệm 8,1 triệu đồng. Phí phần mềm 3 triệu đồng. Lợi ròng 5,1 triệu đồng.\n> **Phải theo dõi thêm:** tỷ lệ khách hỏi lại và mức hài lòng. Tiết kiệm mà khách bỏ đi thì vẫn lỗ.\n\n**Mẫu trả lời khách đang bực:** gọi tên, nhắc lại vấn đề bằng lời của mình, xin lỗi cụ thể, nêu việc sẽ làm và **thời hạn**. \"Chào chị Hà, đơn của chị thiếu một hộp trà. Shop xin lỗi vì đóng gói sót. Shop gửi bù trong hôm nay và nhắn mã vận đơn trước 17 giờ.\"\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Coi PR là quảng cáo không mất tiền.** PR tốn công, và bạn không kiểm soát được điều người khác nói.\n> **Kết luận từ thử nghiệm nhỏ.** Phải so chênh lệch với sai số.\n> **Nhầm phân khúc với thị trường mục tiêu.** Phân khúc là chia nhóm. Mục tiêu là nhóm được chọn.\n> **So kênh bằng doanh thu.** Hãy so bằng lãi còn lại sau chi phí.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Chiến dịch chi 12 triệu đồng, có 80 đơn, lãi gộp 180 nghìn đồng mỗi đơn. Lời hay lỗ?\n2. Báo điện tử tự viết bài khen xưởng của bạn sau khi phóng viên đến thăm. Đó là PR hay quảng cáo?\n3. Trang có LCP 4 giây, INP 150 mili giây, CLS 0,05. Chỉ số nào cần sửa?\n\n*Đáp án: (1) Lãi gộp 14,4 triệu trừ 12 triệu, còn lời 2,4 triệu đồng. (2) PR. (3) LCP.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Google Search Central, hướng dẫn SEO cho người mới](https://developers.google.com/search/docs/fundamentals/seo-starter-guide).\n- [eMarketing: The Essential Guide, Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/emarketing-the-essential-guide-to-marketing-in-a-digital-world).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i04_fc",
      "moduleId": "ecm_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: E-Marketing (7 thẻ)",
      "summary": "Ghi nhớ STP, cỡ mẫu, PR, Core Web Vitals và thử nghiệm A/B.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ecm_fc04_1",
            "front": "STP gồm những bước nào?",
            "back": "Phân khúc thị trường, chọn thị trường mục tiêu, định vị."
          },
          {
            "id": "ecm_fc04_2",
            "front": "Vì sao lượt \"thích\" là bằng chứng yếu về nhu cầu?",
            "back": "Vì bấm thích không tốn gì. Để lại số điện thoại hoặc đặt cọc là bằng chứng mạnh hơn."
          },
          {
            "id": "ecm_fc04_3",
            "front": "PR trực tuyến khác quảng cáo ở điểm nào?",
            "back": "Quảng cáo trả tiền và kiểm soát nội dung. PR dựa vào quan hệ, uy tín, người khác nói về bạn nên đáng tin hơn nhưng khó kiểm soát hơn."
          },
          {
            "id": "ecm_fc04_4",
            "front": "Ngưỡng tốt của LCP, INP và CLS?",
            "back": "LCP 2,5 giây trở xuống, INP 200 mili giây trở xuống, CLS 0,1 trở xuống."
          },
          {
            "id": "ecm_fc04_5",
            "front": "Cỡ mẫu tối thiểu cho sai số 5%, độ tin cậy 95% khi chưa biết tỷ lệ?",
            "back": "385 người, với điều kiện chọn mẫu đúng đối tượng."
          },
          {
            "id": "ecm_fc04_6",
            "front": "Thử nghiệm A/B cần tuân thủ điều gì?",
            "back": "Chia ngẫu nhiên, chỉ khác một điểm, định trước cỡ mẫu và so chênh lệch với sai số."
          },
          {
            "id": "ecm_fc04_7",
            "front": "Năm việc theo thứ tự khi gặp khủng hoảng truyền thông?",
            "back": "Xác minh, nói điều đã biết và chưa biết, bảo vệ người bị ảnh hưởng, nêu việc đang làm, cập nhật đúng hẹn."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i04_quiz",
      "moduleId": "ecm_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: E-Marketing (8 câu • 15 phút)",
      "summary": "Kiểm tra nghiên cứu thị trường, STP, phương pháp marketing, PR và tối ưu website.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "ecm_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong STP, chữ **T** là bước nào?",
            "options": [
              {
                "id": "a",
                "text": "Thử nghiệm sản phẩm"
              },
              {
                "id": "b",
                "text": "Chọn thị trường mục tiêu"
              },
              {
                "id": "c",
                "text": "Truyền thông đại chúng"
              },
              {
                "id": "d",
                "text": "Theo dõi khách hàng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "STP gồm phân khúc, chọn mục tiêu và định vị.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "ecm_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Bằng chứng nào cho thấy nhu cầu mua mạnh nhất?",
            "options": [
              {
                "id": "a",
                "text": "2.000 lượt thích bài đăng"
              },
              {
                "id": "b",
                "text": "300 bình luận \"đẹp quá\""
              },
              {
                "id": "c",
                "text": "120 người nói sẽ mua trong khảo sát"
              },
              {
                "id": "d",
                "text": "45 người đã đặt cọc"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Bằng chứng càng tốn kém với người đưa ra thì càng đáng tin.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "ecm_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Quảng cáo tốn 9 triệu đồng, có 75 đơn, lãi gộp 150 nghìn đồng mỗi đơn. Kết quả là:",
            "options": [
              {
                "id": "a",
                "text": "Lời 2,25 triệu đồng"
              },
              {
                "id": "b",
                "text": "Lỗ 2,25 triệu đồng"
              },
              {
                "id": "c",
                "text": "Lời 11,25 triệu đồng"
              },
              {
                "id": "d",
                "text": "Hòa vốn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lãi gộp 75 × 150 nghìn = 11,25 triệu. Trừ 9 triệu còn 2,25 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "ecm_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Tình huống nào là **PR** chứ không phải quảng cáo?",
            "options": [
              {
                "id": "a",
                "text": "Mua vị trí đầu trang kết quả tìm kiếm"
              },
              {
                "id": "b",
                "text": "Trả tiền cho người nổi tiếng đăng bài"
              },
              {
                "id": "c",
                "text": "Công bố báo cáo khảo sát hữu ích, báo chí tự dẫn lại"
              },
              {
                "id": "d",
                "text": "Đặt biểu ngữ trên báo điện tử"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "PR tạo uy tín qua nội dung có giá trị và người khác tự nói về bạn. Ba tình huống kia đều trả tiền để có vị trí.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "ecm_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Livestream có 200 đơn, mỗi đơn 200 nghìn đồng, 10% bị hoàn. Giá vốn 50%, phí sàn 15%, người dẫn 5 triệu, giảm giá 3 triệu. Còn lại bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "14 triệu đồng"
              },
              {
                "id": "b",
                "text": "6 triệu đồng"
              },
              {
                "id": "c",
                "text": "36 triệu đồng"
              },
              {
                "id": "d",
                "text": "4,6 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Doanh thu sau hoàn 36 triệu. Trừ 18, 5,4, 5 và 3 triệu còn 4,6 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "ecm_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Chỉ số nào cho biết bố cục trang có bị nhảy khi tải?",
            "options": [
              {
                "id": "a",
                "text": "LCP"
              },
              {
                "id": "b",
                "text": "CLS"
              },
              {
                "id": "c",
                "text": "INP"
              },
              {
                "id": "d",
                "text": "GMV"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "CLS đo mức dịch chuyển bố cục. LCP đo tốc độ hiện nội dung lớn nhất, INP đo phản hồi thao tác.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "ecm_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Thử nghiệm A/B cho z = 1,2 so với ngưỡng 1,96. Cách hiểu đúng là:",
            "options": [
              {
                "id": "a",
                "text": "Phiên bản mới chắc chắn tệ hơn"
              },
              {
                "id": "b",
                "text": "Hai phiên bản giống hệt nhau"
              },
              {
                "id": "c",
                "text": "Chưa đủ bằng chứng để nói hai phiên bản khác nhau"
              },
              {
                "id": "d",
                "text": "Phiên bản mới tốt hơn 1,2 lần"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Không đạt ngưỡng nghĩa là chưa kết luận được, không phải đã chứng minh hai bên bằng nhau.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "ecm_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Một người có ảnh hưởng đề nghị đăng bài khen sản phẩm mà không ghi là được trả tiền, \"để tự nhiên hơn\". Bạn nên:",
            "options": [
              {
                "id": "a",
                "text": "Yêu cầu ghi rõ là bài hợp tác và chỉ nói điều đã được chứng minh"
              },
              {
                "id": "b",
                "text": "Đồng ý vì sẽ có nhiều đơn hơn"
              },
              {
                "id": "c",
                "text": "Đồng ý nhưng nhờ xóa bài sau một tuần"
              },
              {
                "id": "d",
                "text": "Đề nghị người đó dùng tài khoản phụ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giấu quan hệ trả tiền là lừa người đọc. Công khai hợp tác vừa đúng đạo đức vừa bảo vệ uy tín lâu dài.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i04_assign",
      "moduleId": "ecm_m04",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Làm việc nhóm (20%): Hành vi khách hàng và ý tưởng tiếp thị số",
      "summary": "Phân tích khách hàng của một shop có thật và đề xuất ý tưởng tiếp thị, chấm theo rubric làm việc nhóm của đề cương.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung và lập luận phải do bạn viết. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu\n\nNhóm 3 đến 5 người chọn **một shop hoặc doanh nghiệp nhỏ có thật** đang bán trực tuyến. Phân tích hành vi khách hàng và đề xuất một ý tưởng tiếp thị số *(CLO1, CLO2, CLO3, CLO4, CLO5)*.\n\n**Bài nộp gồm bốn phần:**\n\n1. **Bối cảnh:** mô hình (B2C, C2C hoặc khác), nơi bán, sản phẩm thuộc nhóm tìm kiếm, trải nghiệm hay niềm tin.\n2. **Hành vi khách:** phỏng vấn ít nhất 5 người mua hoặc khảo sát ít nhất 30 người. Vẽ năm bước quyết định mua và chỉ ra một điểm nghẽn có bằng chứng.\n3. **Ý tưởng tiếp thị:** chọn một nhóm khách mục tiêu, một hoặc hai kênh, một thông điệp. Tính chi phí, số đơn cần có để hòa vốn và cách đo.\n4. **Nhật ký nhóm:** ai làm gì, bất đồng nào đã xảy ra và nhóm giải quyết thế nào.\n\n**Trước khi nộp, hãy tự kiểm tra:** đã xin phép người được phỏng vấn chưa, đã che dữ liệu cá nhân chưa, mọi con số có ghi nguồn hoặc cách tính chưa.\n\n**Cách nộp:** dán đường dẫn tài liệu (cho phép xem) và tóm tắt 200 chữ. Độ dài đề nghị 6 đến 8 trang.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Thái độ tham gia",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Mọi thành viên tham gia đủ, đúng hạn và nhận phần việc rõ ràng trong nhật ký nhóm."
          },
          {
            "criterion": "Kỹ năng thảo luận",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Trao đổi có lập luận, lắng nghe, xử lý được bất đồng và đi đến quyết định chung có lý do."
          },
          {
            "criterion": "Chất lượng đóng góp ý kiến",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Ý kiến dựa trên bằng chứng từ khách hàng, tính đúng chi phí và hòa vốn, ý tưởng khả thi và có đạo đức."
          }
        ]
      },
      "estimatedMinutes": 60,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=hWQCiO04CXk",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i05_art",
      "moduleId": "ecm_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Hai giây sau khi bấm \"Thanh toán\"",
      "summary": "Hiểu các bên tham gia thanh toán điện tử, các loại hình, lợi ích, hạn chế và chi phí thật của mỗi cách thu tiền.",
      "contentText": "> Câu hỏi của bài: **thu tiền mặt khi giao hàng không mất phí cổng thanh toán. Vậy nó có rẻ hơn không?**\n\nHọc xong bài này, bạn mô tả được các bên trong một giao dịch thanh toán điện tử và so sánh được chi phí của từng cách thu tiền *(CLO1, CLO2)*.\n\n## 1. Thanh toán điện tử là gì?\n\n**Thanh toán điện tử (e-payment)** là chuyển giá trị tiền từ người trả sang người nhận bằng phương tiện điện tử, không trao tay tiền mặt.\n\nMột giao dịch thẻ trên mạng có nhiều bên tham gia:\n\n- **Người mua** và **người bán**.\n- **Ngân hàng phát hành:** cấp thẻ hoặc tài khoản cho người mua.\n- **Ngân hàng thanh toán:** nhận tiền thay cho người bán.\n- **Cổng thanh toán:** chuyển thông tin giao dịch từ website một cách an toàn.\n- **Tổ chức chuyển mạch, tổ chức thẻ:** nối các ngân hàng với nhau, như NAPAS, Visa, Mastercard.\n\nQuá trình có ba bước dễ nhầm:\n\n1. **Cấp phép (authorization):** ngân hàng phát hành kiểm tra và giữ tiền. Mất vài giây.\n2. **Bù trừ (clearing):** các bên đối chiếu ai nợ ai bao nhiêu.\n3. **Quyết toán (settlement):** tiền thật sự về tài khoản người bán. Có thể sau một hoặc vài ngày.\n\nMàn hình báo \"thành công\" thường là xong bước một. Vì vậy người bán vẫn phải đối soát.\n\n## 2. Các loại hình thanh toán\n\n| Loại hình | Cách hoạt động | Hợp với |\n| :--- | :--- | :--- |\n| Thẻ ghi nợ, thẻ tín dụng | Trừ tài khoản hoặc dùng hạn mức vay | Đơn lớn, khách quốc tế |\n| Chuyển khoản, mã QR | Chuyển thẳng giữa hai tài khoản | Đơn trong nước, cửa hàng nhỏ |\n| Ví điện tử | Nạp tiền trước hoặc liên kết ngân hàng | Đơn nhỏ, mua thường xuyên |\n| Thẻ trả trước | Dùng trong số tiền đã nạp | Quà tặng, kiểm soát chi tiêu |\n| Mua trước trả sau | Bên thứ ba trả trước cho người bán | Đơn vừa, khách trẻ |\n\n**Thu tiền mặt khi giao hàng (COD)** không phải thanh toán điện tử, dù đơn hàng được đặt trên mạng.\n\n## 3. Lợi ích và hạn chế\n\n- **Lợi ích:** nhanh, có dấu vết để đối soát, bớt giữ tiền mặt, ít đơn bị từ chối nhận, bán được cho người ở xa.\n- **Hạn chế:** có phí, phụ thuộc mạng và hệ thống, nguy cơ lừa đảo, lộ dữ liệu, tranh chấp hoàn tiền, và một số người chưa quen dùng.\n\n> [!EXAMPLE] Ví dụ 1: COD và thanh toán trước, cách nào rẻ hơn?\n> **Shop có 1.000 đơn mỗi tháng,** mỗi đơn 300 nghìn đồng.\n> **COD:** phí thu hộ 1,5% là 4,5 nghìn mỗi đơn, tổng 4,5 triệu đồng. 8% khách không nhận, tức 80 đơn, mỗi đơn mất 40 nghìn tiền giao hai chiều, tổng 3,2 triệu đồng. Cộng lại 7,7 triệu đồng.\n> **Trả trước:** phí 2% là 6 nghìn mỗi đơn, tổng 6 triệu đồng. 2% không nhận, tức 20 đơn, tổng 0,8 triệu đồng. Cộng lại 6,8 triệu đồng.\n> **Vốn bị giữ:** mỗi ngày thu 10 triệu đồng, đơn vị giao hàng trả sau 5 ngày. Luôn có 50 triệu đồng của shop nằm ở nơi khác.\n> **Quyết định:** khuyến khích trả trước bằng ưu đãi nhỏ. Không tắt COD ngay, vì nhiều khách mới chưa đủ tin.\n\nĐó là câu trả lời cho câu hỏi đầu bài. COD trông rẻ vì chi phí của nó nằm ở chỗ khác: đơn bị từ chối, vốn bị giữ và công đếm tiền.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo Ngân hàng Nhà nước, năm 2025 giá trị thanh toán không dùng tiền mặt gấp khoảng **28 lần GDP**. Số giao dịch qua mã QR tăng khoảng **51%** so với 2024. Cuối năm 2025 có hơn **232 triệu** tài khoản thanh toán cá nhân. Con số gấp 28 lần GDP không có nghĩa người dân tiêu gấp 28 lần thu nhập cả nước. Nó cộng cả chuyển khoản giữa doanh nghiệp, giữa các ngân hàng, và một đồng có thể được chuyển nhiều lần.\n> Nguồn: [Báo Sài Gòn Giải Phóng](https://www.sggp.org.vn/gia-tri-thanh-toan-khong-dung-tien-mat-nam-2025-tang-gap-28-lan-gdp-post836575.html)",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i05_art2",
      "moduleId": "ecm_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Tiền điện tử không phải tiền mã hóa",
      "summary": "Phân biệt tiền điện tử, tài sản mã hóa và tiền số ngân hàng trung ương, và nhận ra xu hướng đổi mới thanh toán.",
      "contentText": "> Câu hỏi của bài: **số dư ví điện tử và một đồng Bitcoin đều là con số trên màn hình. Vì sao pháp luật xem chúng khác hẳn nhau?**\n\nHọc xong bài này, bạn phân biệt được ba loại \"tiền số\", hiểu cơ chế cơ bản của Bitcoin và đánh giá được một đổi mới thanh toán có giải quyết vấn đề thật hay không *(CLO1, CLO5)*.\n\n## 1. Ba khái niệm hay bị gọi chung một tên\n\n| | Tiền điện tử | Tài sản mã hóa | Tiền số ngân hàng trung ương |\n| :--- | :--- | :--- | :--- |\n| Ví dụ | Số dư ví điện tử, thẻ trả trước | Bitcoin, Ether | Dự án thử nghiệm ở nhiều nước |\n| Ai chịu trách nhiệm | Ngân hàng, tổ chức ví được cấp phép | Thường không có bên bảo đảm giá trị | Ngân hàng trung ương |\n| Giá trị | Một đồng trong ví bằng một đồng Việt Nam | Thay đổi theo thị trường | Bằng tiền pháp định |\n| Dùng để trả tiền ở Việt Nam | Được | Không phải phương tiện thanh toán hợp pháp | Tùy khi được phát hành |\n\nNghị định 52/2024/NĐ-CP quy định **tiền điện tử** là giá trị tiền Việt Nam đồng lưu trữ trên phương tiện điện tử, được cung ứng dựa trên số tiền khách đã trả trước. Nó tồn tại dưới hai dạng: ví điện tử và thẻ trả trước. Báo chí và quảng cáo hay gọi Bitcoin là \"tiền điện tử\". Trong bài viết học thuật, hãy dùng **tài sản mã hóa** hoặc **tiền mã hóa**.\n\nNguồn: [Hiệp hội Ngân hàng Việt Nam](https://vnba.org.vn/vi/vi-dien-tu-duoc-cung-ung-tien-dien-tu-14817.htm).\n\nĐó là câu trả lời cho câu hỏi đầu bài. Đằng sau số dư ví là tiền Việt Nam đồng thật và một tổ chức có nghĩa vụ trả lại. Đằng sau một đồng Bitcoin là một mạng lưới và mức giá người khác chấp nhận.\n\n## 2. Bitcoin giải quyết bài toán gì?\n\nTệp số có thể sao chép. Nếu \"tiền\" chỉ là tệp số thì một người có thể tiêu cùng một đồng hai lần. Đây là bài toán **chi tiêu hai lần**. Cách truyền thống là nhờ ngân hàng giữ sổ.\n\nNăm 2008, tài liệu của Satoshi Nakamoto đề xuất cách khác: mọi máy trong mạng cùng giữ một cuốn sổ. Giao dịch được gom thành **khối**, các khối nối với nhau thành **chuỗi khối (blockchain)**. Muốn thêm khối, máy phải giải một bài toán tốn điện, gọi là **bằng chứng công việc**. Sửa giao dịch cũ thì phải làm lại toàn bộ công việc từ đó về sau.\n\nÝ tưởng hay không đồng nghĩa với tiện dùng để mua cà phê. Hãy xét ba chức năng của tiền: phương tiện trao đổi, thước đo giá trị, nơi cất giữ giá trị. Giá biến động mạnh làm yếu chức năng thứ hai và thứ ba.\n\n> [!EXAMPLE] Ví dụ 1: Rủi ro khi giá biến động\n> **Giả định** một cửa hàng ở nước cho phép nhận tài sản mã hóa, bán món hàng giá trị tương đương 1 triệu đồng, lãi 10%, tức 100 nghìn đồng.\n> **Cửa hàng đổi sang tiền thường sau ba ngày.** Trong thời gian đó giá giảm 6%.\n> **Số tiền nhận được:** 940 nghìn đồng. Lãi còn 40 nghìn đồng, mất 60% lợi nhuận.\n> **Nếu giá giảm 12%:** nhận 880 nghìn đồng, lỗ 20 nghìn đồng.\n> **Bài học:** người bán đang gánh thêm một rủi ro không liên quan đến việc bán hàng.\n\nTại Việt Nam, Nghị quyết 05/2025/NQ-CP cho **thí điểm thị trường tài sản mã hóa trong 5 năm** từ ngày 09/09/2025. Việc chào bán, giao dịch, thanh toán trong thị trường này phải dùng đồng Việt Nam và qua tổ chức được cấp phép. Thí điểm giao dịch **không** biến tài sản mã hóa thành tiền để trả khi mua hàng. Bài học này nói về cơ chế và quy định, không phải lời khuyên đầu tư.\n\nNguồn: [LuatVietnam](https://luatvietnam.vn/linh-vuc-khac/nghi-quyet-05-ve-tai-san-so-tong-hop-6-noi-dung-dang-chu-y-883-104054-article.html).\n\n## 3. Đổi mới hệ thống thanh toán\n\n- **Mã QR dùng chung:** một mã nhận tiền từ nhiều ngân hàng và ví.\n- **QR xuyên biên giới:** khách dùng ứng dụng trong nước để trả ở nước ngoài. Việt Nam đã kết nối với Thái Lan, Lào, Campuchia, Trung Quốc và đang mở rộng thêm.\n- **Thanh toán không chạm:** thẻ, điện thoại truyền tín hiệu ở khoảng cách rất gần.\n- **Mã thay thế số thẻ (tokenization):** cửa hàng giữ một mã thay cho số thẻ thật. Mã lộ ra cũng khó dùng ở nơi khác.\n- **Giao diện mở của ngân hàng:** ứng dụng khác được kết nối khi khách đồng ý.\n\nTrước khi chạy theo một đổi mới, hãy hỏi bốn câu: Nó bỏ được bước nào cho khách? Ai chịu lỗi khi giao dịch sai? Chi phí mỗi giao dịch là bao nhiêu? Người lớn tuổi, người dùng điện thoại cũ có bị bỏ lại không?",
      "config": {},
      "estimatedMinutes": 22,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=bPVaOlJ6ln0",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i05_art3",
      "moduleId": "ecm_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Kẻ gian không cần phá cửa",
      "summary": "Nhận diện nguy cơ tấn công thương mại điện tử, tính rủi ro bằng tiền và chọn giải pháp bảo vệ phù hợp.",
      "contentText": "> Câu hỏi của bài: **shop mua tường lửa đắt tiền nhưng vẫn mất tài khoản vì một nhân viên bấm vào đường dẫn lạ. Tiền nên đặt vào đâu trước?**\n\nHọc xong bài này, bạn nhận diện được các nguy cơ chính, tính được rủi ro bằng tiền và lập được bộ biện pháp bảo vệ vừa sức cho một shop nhỏ *(CLO1, CLO2, CLO5)*.\n\n## 1. An ninh mạng bảo vệ điều gì?\n\n- **Bí mật:** chỉ người được phép mới đọc được.\n- **Toàn vẹn:** dữ liệu không bị sửa lén.\n- **Sẵn sàng:** hệ thống dùng được khi cần.\n- **Xác thực:** biết chắc người ở đầu bên kia là ai.\n- **Chống chối bỏ:** người đã xác nhận giao dịch không thể nói \"tôi không làm\".\n\nBa điều đầu tiên thường được gọi là bộ ba **CIA**, theo chữ cái đầu tiếng Anh.\n\n## 2. Các nguy cơ thường gặp\n\n| Nguy cơ | Diễn ra thế nào | Mục tiêu bị phá |\n| :--- | :--- | :--- |\n| Lừa đảo giả mạo (phishing) | Tin nhắn, trang giả để lấy mật khẩu | Bí mật, xác thực |\n| Mã độc, mã độc tống tiền | Tệp đính kèm khóa hoặc lấy cắp dữ liệu | Cả ba |\n| Từ chối dịch vụ (DDoS) | Dồn dập yêu cầu giả làm nghẽn website | Sẵn sàng |\n| Chèn mã truy vấn (SQL injection) | Gõ lệnh vào ô nhập liệu để đọc cơ sở dữ liệu | Bí mật, toàn vẹn |\n| Chiếm tài khoản | Dùng mật khẩu lộ từ trang khác | Xác thực |\n| Người trong nội bộ | Nhân viên xuất danh sách khách đem bán | Bí mật |\n| Đơn hàng, biên lai giả | Gửi ảnh chuyển khoản đã chỉnh sửa | Toàn vẹn |\n\n**Đọc địa chỉ từ phải sang trái.** Với `nganhang.vn.xacminh-ngay.com`, tên miền thật là `xacminh-ngay.com`. Chữ `nganhang.vn` ở phía trước chỉ là phần trang trí do kẻ gian đặt.\n\n## 3. Biến rủi ro thành tiền\n\n> [!EXAMPLE] Ví dụ 1: Chọn biện pháp nào trước?\n> **Rủi ro kỳ vọng mỗi năm** bằng xác suất nhân thiệt hại.\n> **Mất tài khoản quản trị:** xác suất 20%, thiệt hại 300 triệu đồng. Rủi ro: 60 triệu đồng.\n> **Xác thực hai lớp và tập huấn:** tốn 10 triệu đồng, xác suất còn 4%. Rủi ro còn 12 triệu đồng. Giảm 48 triệu, lợi ròng 38 triệu đồng.\n> **Bị từ chối dịch vụ:** xác suất 5%, thiệt hại 100 triệu đồng. Rủi ro: 5 triệu đồng.\n> **Dịch vụ chống tấn công:** tốn 20 triệu đồng, dù giảm hết rủi ro vẫn không đáng tiền ở quy mô này.\n> **Quyết định:** làm xác thực hai lớp và tập huấn trước.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Hãy đặt tiền vào nơi giảm được nhiều rủi ro nhất trên mỗi đồng chi ra. Với shop nhỏ, đó thường là **con người và tài khoản**. Xác suất là ước lượng, nên hãy thử tính lại với con số cao và thấp hơn.\n\n## 4. Các giải pháp\n\n- **HTTPS (TLS):** mã hóa đường truyền giữa khách và website.\n- **Mã hóa đối xứng:** cùng một khóa để khóa và mở, nhanh. **Mã hóa bất đối xứng:** khóa công khai để khóa, khóa riêng để mở, tiện trao khóa với người lạ. TLS dùng cả hai.\n- **Chữ ký số:** ký bằng khóa riêng, ai có khóa công khai cũng kiểm tra được. Bảo đảm xác thực, toàn vẹn và chống chối bỏ.\n- **Xác thực hai lớp:** kết hợp điều bạn biết (mật khẩu) với thứ bạn có (điện thoại) hoặc đặc điểm của bạn (vân tay).\n- **Không tự lưu số thẻ:** dùng cổng thanh toán đạt chuẩn **PCI DSS**, chuẩn bảo mật dữ liệu thẻ quốc tế.\n- **Sao lưu:** ít nhất một bản ngoại tuyến, và **thử khôi phục** định kỳ.\n- **Cập nhật phần mềm**, phân quyền tối thiểu, ghi nhật ký.\n\n> [!EXAMPLE] Ví dụ 2: Vì sao độ dài mật khẩu quan trọng?\n> **Giả định** kẻ gian thử được 10 tỷ mật khẩu mỗi giây.\n> **8 chữ thường:** 26 mũ 8, khoảng 209 tỷ khả năng. Thử hết trong khoảng 21 giây.\n> **12 ký tự gồm chữ hoa, chữ thường và số:** 62 mũ 12, khoảng 3,2 × 10²¹ khả năng. Thử hết mất khoảng 10 nghìn năm.\n> **Nhưng** mật khẩu dài mà dùng lại ở nhiều trang thì chỉ cần một trang lộ là mất hết. Hãy dùng trình quản lý mật khẩu và xác thực hai lớp.\n\n## 5. Khi sự cố xảy ra\n\nLàm theo thứ tự: **cô lập** tài khoản hoặc máy bị ảnh hưởng, **đổi** mật khẩu từ một thiết bị sạch, **lưu** bằng chứng, **báo** ngân hàng và nền tảng, **thông báo** cho người bị ảnh hưởng, rồi **sửa** nguyên nhân.\n\n**Luật Bảo vệ dữ liệu cá nhân số 91/2025/QH15** có hiệu lực từ ngày 01/01/2026. Khách có quyền được biết, đồng ý hoặc rút lại đồng ý, xem, chỉnh sửa và yêu cầu xóa dữ liệu của mình. Vì vậy hãy thu thập ít, nói rõ mục đích và xóa khi hết cần. Dữ liệu không có thì không thể bị lộ.\n\nNguồn: [LuatVietnam](https://luatvietnam.vn/dan-su/tai-toan-van-luat-bao-ve-du-lieu-ca-nhan-2025-pdf-word-568-103646-article.html).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Gọi COD là thanh toán điện tử.** COD là tiền mặt.\n> **Gọi Bitcoin là tiền điện tử theo luật Việt Nam.** Tiền điện tử là ví điện tử và thẻ trả trước.\n> **Nhầm cấp phép với quyết toán.** Báo thành công chưa có nghĩa tiền đã về.\n> **Đảo khóa trong chữ ký số.** Ký bằng khóa riêng, kiểm tra bằng khóa công khai.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Rủi ro lộ dữ liệu khách có xác suất 10%, thiệt hại 200 triệu đồng. Biện pháp tốn 6 triệu đồng giúp xác suất còn 3%. Có nên làm?\n2. Tên miền thật của `sanpham.tensan.vn.uudai-tet.net` là gì?\n3. Khách gửi ảnh chụp màn hình \"chuyển khoản thành công\". Bạn làm gì trước khi giao hàng?\n\n*Đáp án: (1) Rủi ro giảm từ 20 xuống 6 triệu, tức 14 triệu đồng, lớn hơn chi phí 6 triệu. Nên làm. (2) uudai-tet.net. (3) Kiểm tra tiền đã vào tài khoản bằng ứng dụng ngân hàng, không dựa vào ảnh.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Crash Course, bài An ninh mạng](https://thecrashcourse.com/courses/cybersecurity-crash-course-computer-science-31/).\n- [OWASP Top 10, danh sách rủi ro bảo mật ứng dụng web](https://owasp.org/www-project-top-ten/).\n- [Tài liệu gốc về Bitcoin của Satoshi Nakamoto](https://bitcoin.org/bitcoin.pdf).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i05_fc",
      "moduleId": "ecm_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Thanh toán trực tuyến và an toàn (8 thẻ)",
      "summary": "Ghi nhớ các bên thanh toán, tiền điện tử, bộ ba CIA, phishing và chữ ký số.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ecm_fc05_1",
            "front": "Ba bước của một giao dịch thẻ?",
            "back": "Cấp phép (kiểm tra và giữ tiền), bù trừ (đối chiếu), quyết toán (tiền về tài khoản người bán)."
          },
          {
            "id": "ecm_fc05_2",
            "front": "Ngân hàng phát hành và ngân hàng thanh toán khác nhau thế nào?",
            "back": "Ngân hàng phát hành cấp thẻ cho người mua. Ngân hàng thanh toán nhận tiền thay cho người bán."
          },
          {
            "id": "ecm_fc05_3",
            "front": "Tiền điện tử theo Nghị định 52/2024/NĐ-CP gồm những dạng nào?",
            "back": "Ví điện tử và thẻ trả trước, có giá trị bằng đồng Việt Nam đã trả trước."
          },
          {
            "id": "ecm_fc05_4",
            "front": "Bộ ba CIA trong an ninh mạng?",
            "back": "Bí mật, toàn vẹn, sẵn sàng."
          },
          {
            "id": "ecm_fc05_5",
            "front": "Đọc tên miền thật của một đường dẫn thế nào?",
            "back": "Đọc từ phải sang trái, lấy phần tên ngay trước đuôi tên miền. Phần phía trước chỉ là tên miền con."
          },
          {
            "id": "ecm_fc05_6",
            "front": "Chữ ký số dùng khóa nào để ký, khóa nào để kiểm tra?",
            "back": "Ký bằng khóa riêng, kiểm tra bằng khóa công khai."
          },
          {
            "id": "ecm_fc05_7",
            "front": "Rủi ro kỳ vọng tính thế nào?",
            "back": "Xác suất xảy ra nhân với thiệt hại khi xảy ra."
          },
          {
            "id": "ecm_fc05_8",
            "front": "Mã thay thế số thẻ (tokenization) có tác dụng gì?",
            "back": "Cửa hàng chỉ giữ mã thay cho số thẻ thật, nên khi lộ cũng khó dùng ở nơi khác."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i05_quiz",
      "moduleId": "ecm_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Thanh toán trực tuyến và an toàn (8 câu • 15 phút)",
      "summary": "Kiểm tra quy trình thanh toán, tiền điện tử, nguy cơ tấn công và giải pháp bảo mật.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "ecm_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Bên nào cấp thẻ hoặc tài khoản cho người mua?",
            "options": [
              {
                "id": "a",
                "text": "Cổng thanh toán"
              },
              {
                "id": "b",
                "text": "Ngân hàng thanh toán"
              },
              {
                "id": "c",
                "text": "Ngân hàng phát hành"
              },
              {
                "id": "d",
                "text": "Người bán"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ngân hàng phát hành quản lý tài khoản, thẻ của người mua và cấp phép giao dịch.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "ecm_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Màn hình báo giao dịch thẻ thành công nhưng tiền chưa về tài khoản shop. Vì sao?",
            "options": [
              {
                "id": "a",
                "text": "Giao dịch đã được cấp phép nhưng chưa quyết toán"
              },
              {
                "id": "b",
                "text": "Thẻ của khách là giả"
              },
              {
                "id": "c",
                "text": "Website không có HTTPS"
              },
              {
                "id": "d",
                "text": "Khách đã yêu cầu hoàn tiền"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cấp phép diễn ra trong vài giây. Quyết toán có thể sau một hoặc vài ngày.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "ecm_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Theo quy định Việt Nam, đâu là **tiền điện tử**?",
            "options": [
              {
                "id": "a",
                "text": "Bitcoin"
              },
              {
                "id": "b",
                "text": "Số dư trong ví điện tử được cấp phép"
              },
              {
                "id": "c",
                "text": "Điểm thưởng của trò chơi"
              },
              {
                "id": "d",
                "text": "Ether"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tiền điện tử là giá trị đồng Việt Nam trả trước, ở dạng ví điện tử hoặc thẻ trả trước.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "ecm_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Shop có 500 đơn COD, phí thu hộ 5 nghìn đồng mỗi đơn, 10% không nhận hàng, mỗi đơn đó mất 40 nghìn đồng. Tổng chi phí là:",
            "options": [
              {
                "id": "a",
                "text": "2,5 triệu đồng"
              },
              {
                "id": "b",
                "text": "2 triệu đồng"
              },
              {
                "id": "c",
                "text": "22,5 triệu đồng"
              },
              {
                "id": "d",
                "text": "4,5 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Phí thu hộ 2,5 triệu cộng 50 × 40 nghìn = 2 triệu, bằng 4,5 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "ecm_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Chữ ký số chứng minh được điều gì mà mã hóa thông thường không chứng minh được?",
            "options": [
              {
                "id": "a",
                "text": "Tệp có dung lượng nhỏ"
              },
              {
                "id": "b",
                "text": "Người nhận đã đọc tài liệu"
              },
              {
                "id": "c",
                "text": "Người ký là ai và nội dung không bị sửa"
              },
              {
                "id": "d",
                "text": "Tài liệu không có lỗi chính tả"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chỉ người giữ khóa riêng mới tạo được chữ ký. Nội dung bị sửa thì chữ ký không còn khớp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "ecm_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Rủi ro chiếm tài khoản: xác suất 25%, thiệt hại 200 triệu đồng. Biện pháp tốn 8 triệu đồng giúp xác suất còn 5%. Lợi ròng kỳ vọng mỗi năm là:",
            "options": [
              {
                "id": "a",
                "text": "32 triệu đồng"
              },
              {
                "id": "b",
                "text": "40 triệu đồng"
              },
              {
                "id": "c",
                "text": "50 triệu đồng"
              },
              {
                "id": "d",
                "text": "2 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Rủi ro giảm từ 50 xuống 10 triệu, tức 40 triệu. Trừ chi phí 8 triệu còn 32 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "ecm_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nhận tin \"Tài khoản bị khóa, xác minh tại `nganhang-abc.vn.dangnhap-24h.com`\". Nhận định nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "An toàn vì có chữ nganhang-abc.vn"
              },
              {
                "id": "b",
                "text": "An toàn nếu trang có ổ khóa HTTPS"
              },
              {
                "id": "c",
                "text": "Đáng ngờ, vì tên miền thật là dangnhap-24h.com"
              },
              {
                "id": "d",
                "text": "Nên nhập thử một mật khẩu cũ để kiểm tra"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tên miền thật nằm sát đuôi. HTTPS không chứng minh trang trung thực, và không nên nhập bất kỳ mật khẩu nào.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "ecm_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Shop muốn hỏi số căn cước của mọi khách mua áo thun \"để dành sau này dùng\". Đánh giá nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Hợp lý vì càng nhiều dữ liệu càng tốt"
              },
              {
                "id": "b",
                "text": "Không nên, vì thu thập quá mức cần thiết và không có mục đích rõ ràng"
              },
              {
                "id": "c",
                "text": "Được, miễn là lưu trong bảng tính riêng"
              },
              {
                "id": "d",
                "text": "Được, nếu tặng khách mã giảm giá"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chỉ thu thập dữ liệu cần cho mục đích đã nói rõ. Giữ dữ liệu thừa vừa trái nguyên tắc bảo vệ dữ liệu vừa tăng thiệt hại khi bị lộ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=kaU7IPlg9PA",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i06_art",
      "moduleId": "ecm_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Nhà nước cũng có \"khách hàng\"",
      "summary": "Hiểu chính phủ điện tử, các quan hệ G2C, G2B, G2G, G2E và tính lợi ích xã hội của dịch vụ công trực tuyến.",
      "contentText": "> Câu hỏi của bài: **dịch vụ công trực tuyến tốn tiền xây dựng mà không thu lợi nhuận. Vì sao gần như nước nào cũng làm?**\n\nHọc xong bài này, bạn giải thích được vì sao chính phủ điện tử là xu hướng tất yếu và đánh giá được một dịch vụ công trực tuyến bằng lợi ích xã hội *(CLO1, CLO2)*.\n\n## 1. Chính phủ điện tử là gì?\n\n**Chính phủ điện tử (e-government)** là việc cơ quan nhà nước dùng công nghệ số để cung cấp thông tin, dịch vụ và phối hợp công việc. Bốn quan hệ chính:\n\n| Quan hệ | Giữa ai với ai | Ví dụ |\n| :--- | :--- | :--- |\n| **G2C** | Nhà nước với người dân | Đăng ký khai sinh, đổi giấy phép lái xe |\n| **G2B** | Nhà nước với doanh nghiệp | Kê khai thuế, đấu thầu qua mạng |\n| **G2G** | Cơ quan với cơ quan | Chia sẻ dữ liệu dân cư |\n| **G2E** | Nhà nước với công chức | Đào tạo, quản lý công việc |\n\n**G2G** ít người thấy nhưng quyết định chất lượng. Nếu hai cơ quan không chia sẻ dữ liệu, người dân phải tự mang giấy từ nơi này sang nơi kia. Trang web đẹp lúc đó chỉ là tờ đơn giấy chuyển lên màn hình.\n\n## 2. Vì sao là xu hướng tất yếu?\n\n- **Người dân quen dịch vụ nhanh.** Đặt xe mất một phút thì họ khó chấp nhận chờ ba buổi cho một tờ giấy.\n- **Doanh nghiệp cần thủ tục rẻ.** Thời gian làm thủ tục là chi phí.\n- **Minh bạch hơn.** Hồ sơ có mốc thời gian, ít chỗ cho việc xin cho.\n- **Quản lý tốt hơn.** Dữ liệu giúp lập kế hoạch trường học, bệnh viện.\n- **Hỗ trợ thương mại điện tử.** Định danh điện tử, hóa đơn điện tử, hải quan điện tử là nền móng cho người bán.\n\nCác nước thường đi qua bốn mức: đưa thông tin lên mạng, cho tải biểu mẫu và trao đổi hai chiều, làm trọn thủ tục và nộp phí trực tuyến, rồi tới chủ động phục vụ dựa trên dữ liệu đã có. Estonia là ví dụ hay được nhắc cho mức cuối: người dân chỉ khai một thông tin **một lần**, các cơ quan tự lấy từ nhau.\n\n> [!EXAMPLE] Ví dụ 1: Một thủ tục trực tuyến đáng giá bao nhiêu?\n> **Một thủ tục** có 120.000 hồ sơ mỗi năm. Làm trực tiếp tốn 2 giờ và 30 nghìn đồng đi lại.\n> **Giá trị thời gian:** giả định 30 nghìn đồng mỗi giờ. Mỗi hồ sơ tốn 2 × 30 + 30 = 90 nghìn đồng.\n> **Có 70% hồ sơ nộp trực tuyến:** 84.000 hồ sơ. Người dân tiết kiệm 84.000 × 90 nghìn = 7,56 tỷ đồng mỗi năm.\n> **Chi phí hệ thống:** 4 tỷ đồng mỗi năm. Lợi ích ròng xã hội 3,56 tỷ đồng.\n> **Nếu chỉ 30% nộp trực tuyến:** tiết kiệm 3,24 tỷ, thấp hơn chi phí.\n> **Bài học:** xây xong hệ thống chưa phải thành công. Tỷ lệ người dùng thật mới quyết định.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Lợi ích nằm ở người dân và doanh nghiệp, nên nó không hiện trên sổ thu của cơ quan làm ra hệ thống.\n\n## 3. Khoảng cách số\n\nNgười lớn tuổi, người khuyết tật, người ở vùng xa có thể bị bỏ lại khi mọi thủ tục chuyển lên mạng. Dịch vụ tốt giữ một kênh trực tiếp, viết câu dễ hiểu, dùng được trên điện thoại rẻ tiền và có người hỗ trợ.\n\n> [!TIP] Góc nhìn Việt Nam\n> Trong khảo sát của Liên Hợp Quốc năm 2024, Chỉ số Phát triển Chính phủ điện tử (EGDI) của Việt Nam đạt **0,7709**, xếp hạng **71 trên 193** nước, tăng **15 bậc** so với năm 2022. Chiến lược chuyển đổi số quốc gia giai đoạn 2026–2030 đặt mục tiêu vào nhóm **50** nước dẫn đầu vào năm 2030. Thứ hạng là so sánh giữa các nước. Muốn biết dịch vụ có tốt lên không, hãy xem thêm điểm số, tỷ lệ hồ sơ làm trọn trên mạng và mức hài lòng.\n> Nguồn: [Cổng Thông tin điện tử Chính phủ, kết quả 2024](https://en.baochinhphu.vn/viet-nam-jumps-15-steps-in-global-e-government-development-index-111240919091220804.htm), [mục tiêu 2030 và 2045](https://en.baochinhphu.vn/viet-nam-aims-for-top-30-worldwide-in-egdi-by-2045-111260721103501595.htm)",
      "config": {},
      "estimatedMinutes": 24,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i06_art2",
      "moduleId": "ecm_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Lớp học không tường và bộ nhớ của tổ chức",
      "summary": "So sánh mô hình học tập điện tử, trường đại học ảo và dùng quản lý tri thức để vận hành thương mại điện tử.",
      "contentText": "> Câu hỏi của bài: **khóa học trực tuyến rẻ hơn lớp trực tiếp. Nếu 60% người học bỏ dở, nó còn rẻ không?**\n\nHọc xong bài này, bạn so sánh được các mô hình học tập điện tử bằng chi phí trên mỗi người hoàn thành, và thiết kế được một kho tri thức cho đội bán hàng *(CLO1, CLO2, CLO4)*.\n\n## 1. Học tập điện tử có những dạng nào?\n\n- **Đồng bộ:** thầy trò cùng lên mạng một lúc, hỏi đáp ngay.\n- **Không đồng bộ:** học bài ghi sẵn, tự chọn giờ.\n- **Kết hợp (blended):** một phần trực tiếp, một phần trực tuyến.\n- **Khóa học mở đại trà (MOOC):** rất nhiều người học, thường miễn phí hoặc phí thấp.\n\n**Trường đại học ảo** cung cấp phần lớn hoặc toàn bộ chương trình qua mạng: tuyển sinh, học liệu, lớp học, thư viện, tư vấn và thi. Nó khác với trường truyền thống có thêm vài môn trực tuyến. Điều khó nhất không phải là quay video. Đó là **bảo đảm chất lượng**: người học có thật sự làm bài không, bằng cấp có được công nhận không, và ai giúp khi người học nản.\n\n> [!EXAMPLE] Ví dụ 1: Chi phí trên mỗi người hoàn thành\n> **Khóa trực tuyến:** làm nội dung 200 triệu đồng, vận hành 150 nghìn đồng mỗi người, 40% hoàn thành.\n> **Lớp trực tiếp:** 900 nghìn đồng mỗi người, 85% hoàn thành.\n> **Hòa vốn theo người đăng ký:** 200 triệu chia cho 750 nghìn, khoảng 267 người.\n> **Với 500 người:** trực tuyến tốn 275 triệu, có 200 người xong, tức 1,375 triệu đồng mỗi người. Trực tiếp tốn 450 triệu, có 425 người xong, tức khoảng 1,059 triệu đồng mỗi người.\n> **Với 2.000 người:** trực tuyến tốn 500 triệu, có 800 người xong, tức 625 nghìn đồng mỗi người.\n> **Kết luận:** quy mô nhỏ thì lớp trực tiếp rẻ hơn trên mỗi người hoàn thành. Quy mô lớn thì trực tuyến thắng.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Hãy tính trên người **học xong**, không phải người đăng ký. Cách tăng tỷ lệ hoàn thành gồm chia bài ngắn, có hạn nộp, phản hồi nhanh và nhóm học chung.\n\n## 2. Quản lý tri thức\n\n**Dữ liệu** là con số rời rạc: 60 đơn bị trả. **Thông tin** là dữ liệu có ngữ cảnh: 60 đơn trả, phần lớn do sai cỡ. **Tri thức** là biết phải làm gì: thêm bảng số đo thì đơn trả giảm.\n\nTri thức có hai dạng:\n\n- **Tri thức hiện (explicit):** viết ra được. Quy trình, tài liệu, mẫu trả lời.\n- **Tri thức ẩn (tacit):** nằm trong kinh nghiệm. Nghe giọng khách là biết họ sắp bỏ đi.\n\nTri thức ẩn đi mất khi nhân viên nghỉ việc. **Quản lý tri thức** là việc thu lại, sắp xếp, chia sẻ và cập nhật tri thức để cả tổ chức dùng được.\n\nBốn việc lặp lại: **ghi lại** sau mỗi sự cố, **sắp xếp** theo câu hỏi của người dùng, **chia sẻ** ở nơi mọi người làm việc hằng ngày, **cập nhật** và ghi ngày, ghi người chịu trách nhiệm.\n\n> [!EXAMPLE] Ví dụ 2: Kho câu trả lời cho đội chăm sóc khách\n> **Hiện tại:** 1.200 câu hỏi mỗi tháng, 35% là câu lặp lại, tức 420 câu. Mỗi câu nhân viên mất 10 phút tìm và soạn. Tổng 70 giờ.\n> **Có kho mẫu trả lời:** còn 3 phút mỗi câu. Tổng 21 giờ.\n> **Tiết kiệm:** 49 giờ mỗi tháng. Công cập nhật kho 8 giờ. Lợi ròng 41 giờ.\n> **Lợi ích khó đo hơn:** nhân viên mới trả lời đúng từ tuần đầu, và khách nhận câu trả lời giống nhau dù hỏi ai.\n> **Rủi ro:** mẫu cũ ghi chính sách đổi trả đã hết hiệu lực. Vì vậy mỗi mẫu cần có ngày rà soát.\n\nTrong thương mại điện tử, tri thức đến từ đánh giá, câu hỏi, lý do trả hàng và kết quả thử nghiệm. Shop nào biến chúng thành thay đổi trên trang bán hàng thì lần sau không trả tiền cho cùng một lỗi.\n\n## 3. Dùng trí tuệ nhân tạo với kho tri thức\n\nTrợ lý dùng trí tuệ nhân tạo có thể tìm và tóm tắt tài liệu nội bộ rất nhanh. Ba điều cần giữ: chỉ đưa vào tài liệu đã duyệt, luôn hiện nguồn của câu trả lời, và không đưa dữ liệu cá nhân của khách vào công cụ chưa được phép dùng. Người dùng vẫn chịu trách nhiệm về câu trả lời gửi đi.",
      "config": {},
      "estimatedMinutes": 24,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i06_art3",
      "moduleId": "ecm_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Người lạ mua bán với người lạ",
      "summary": "Phân tích mô hình C2C, cơ chế tạo niềm tin và ứng dụng mạng ngang hàng P2P trong B2B, C2C.",
      "contentText": "> Câu hỏi của bài: **một chiếc điện thoại cũ tốt đáng giá 5 triệu đồng. Vì sao trên mạng chỉ bán được 4 triệu?**\n\nHọc xong bài này, bạn giải thích được vì sao thị trường C2C cần cơ chế niềm tin và đánh giá được khi nào nên dùng mạng ngang hàng *(CLO2, CLO5)*.\n\n## 1. C2C hoạt động thế nào?\n\nTrong mô hình **C2C**, cá nhân bán cho cá nhân qua một nơi trung gian. Ba dạng hay gặp:\n\n- **Rao vặt:** người bán đăng tin, hai bên tự liên hệ, tự giao.\n- **Đấu giá:** người mua trả giá, hợp với hàng hiếm, khó định giá.\n- **Sàn có bảo đảm giao dịch:** nền tảng giữ tiền, theo dõi giao hàng, xử lý khiếu nại.\n\nNgười bán không chuyên, hàng không giống nhau và người mua khó kiểm tra. Người bán biết rõ món hàng hơn người mua. Đây là **bất cân xứng thông tin**.\n\n> [!EXAMPLE] Ví dụ 1: Giá của sự nghi ngờ\n> **Điện thoại cũ tốt** đáng giá 5 triệu đồng. **Theo kinh nghiệm của người mua,** cứ 10 tin đăng thì 2 tin là hàng không dùng được, giá trị bằng 0.\n> **Giá người mua dám trả:** 80% của 5 triệu cộng 20% của 0, bằng 4 triệu đồng.\n> **Hậu quả:** người có máy tốt thấy 4 triệu là thiệt nên không bán. Tỷ lệ máy hỏng trong số còn lại tăng, giá lại giảm.\n> **Nền tảng giữ tiền** đến khi người mua kiểm tra xong, thu phí 3%. Rủi ro gần như không còn, người mua dám trả 5 triệu.\n> **Người bán nhận:** 5 triệu trừ 150 nghìn, còn 4,85 triệu đồng. Cả hai bên cùng lợi.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Phần chênh 1 triệu đồng là giá của sự nghi ngờ. Phí nền tảng là giá của niềm tin, và ở đây nó rẻ hơn nhiều.\n\nCác cơ chế tạo niềm tin khác: xác thực danh tính người bán, đánh giá hai chiều, ảnh chụp thật có ghi ngày, đổi trả, bảo hiểm giao dịch. Yêu cầu xác thực danh tính người bán theo quy định mới của Việt Nam cũng nhằm vào đúng vấn đề này.\n\n## 2. Mạng ngang hàng P2P là gì?\n\nTrong mô hình khách chủ, mọi máy hỏi một máy chủ. Trong mạng **ngang hàng (P2P)**, mỗi máy vừa nhận vừa cho, không cần máy chủ trung tâm giữ toàn bộ dữ liệu.\n\n**C2C nói về ai mua bán với ai. P2P nói về các máy kết nối thế nào.** Một chợ đồ cũ là C2C nhưng thường chạy theo mô hình khách chủ, vì có máy chủ của nền tảng ở giữa.\n\n> [!EXAMPLE] Ví dụ 2: Gửi một tệp cho 50 chi nhánh\n> **Tệp đào tạo:** 1 GB, tức khoảng 8.000 Mb. **Máy chủ** tải lên 100 Mbps.\n> **Khách chủ:** máy chủ phải gửi 50 bản, tổng 400.000 Mb. Thời gian 400.000 chia 100 bằng 4.000 giây, khoảng 67 phút.\n> **P2P:** mỗi chi nhánh vừa tải về vừa chia sẻ với tốc độ 10 Mbps. Tổng tốc độ tải lên là 100 + 50 × 10 = 600 Mbps.\n> **Thời gian lý tưởng:** 400.000 chia 600, khoảng 667 giây, tức 11 phút.\n> **Điều kiện:** các máy cùng bật và chịu chia sẻ. Càng đông người, mô hình khách chủ càng chậm, còn P2P gần như giữ được tốc độ.\n\n## 3. Ứng dụng P2P cho B2B và C2C\n\n- **B2B:** các công ty trong chuỗi cung ứng trao đổi đơn hàng, chứng từ trực tiếp giữa hệ thống của nhau. Sổ cái phân tán giúp nhiều bên cùng ghi nhận nguồn gốc hàng mà không bên nào tự sửa được.\n- **C2C:** chia sẻ tệp, gọi thoại, chuyển tài sản số trực tiếp giữa hai người.\n- **Cho vay ngang hàng:** nối người cho vay với người vay qua nền tảng. Ở đây \"ngang hàng\" nói về quan hệ tài chính hơn là về kiến trúc mạng.\n\nNghị định 94/2025/NĐ-CP cho phép **thử nghiệm có kiểm soát** cho vay ngang hàng tại Việt Nam từ ngày 01/07/2025. Tham gia thử nghiệm không có nghĩa là mọi ứng dụng cho vay trên mạng đều hợp pháp. Hãy kiểm tra tên công ty trong danh sách của Ngân hàng Nhà nước trước khi giao tiền hoặc dữ liệu.\n\nNguồn: [Báo Pháp Luật TP.HCM](https://plo.vn/thu-nghiem-hoat-dong-cho-vay-ngang-hang-trong-2-nam-co-kiem-soat-post847642.html).\n\n**Hạn chế của P2P:** khó quy trách nhiệm khi có hàng cấm hoặc vi phạm bản quyền, chất lượng không đều, nguy cơ mã độc. Tải sách, phim lậu qua mạng ngang hàng vẫn là vi phạm, dù không có máy chủ nào đứng tên.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Coi C2C và P2P là một.** C2C là chủ thể giao dịch. P2P là cách kết nối.\n> **Nghĩ chính phủ điện tử chỉ là G2C.** Còn có G2B, G2G, G2E.\n> **Nhầm tri thức ẩn với tri thức bí mật.** Tri thức ẩn là thứ khó viết ra, không phải thứ bị giấu.\n> **So sánh khóa học theo người đăng ký.** Hãy tính trên người hoàn thành.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Doanh nghiệp nộp tờ khai thuế qua mạng là quan hệ nào?\n2. Khóa trực tuyến tốn 120 triệu đồng cho 400 người, 50% hoàn thành. Chi phí trên mỗi người hoàn thành?\n3. Hai người bán xe cũ cho nhau qua một ứng dụng có máy chủ trung tâm. Đó là C2C, P2P hay cả hai?\n\n*Đáp án: (1) G2B. (2) 120 triệu chia 200 bằng 600 nghìn đồng. (3) C2C, còn kiến trúc là khách chủ.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Information Systems for Business and Beyond, bản Canada](https://ecampusontario.pressbooks.pub/informationsystemscdn/).\n- [Liên Hợp Quốc, Khảo sát Chính phủ điện tử 2026](https://desapublications.un.org/file/23141/download).\n- [TED, Anna Piperal nói về chính phủ số của Estonia](https://www.ted.com/talks/anna_piperal_what_a_digital_government_looks_like).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i06_fc",
      "moduleId": "ecm_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Chính phủ điện tử, học tập điện tử, C2C và P2P (7 thẻ)",
      "summary": "Ghi nhớ G2C, G2B, tri thức ẩn, bất cân xứng thông tin và mạng ngang hàng.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ecm_fc06_1",
            "front": "Bốn quan hệ của chính phủ điện tử?",
            "back": "G2C với người dân, G2B với doanh nghiệp, G2G giữa các cơ quan, G2E với công chức."
          },
          {
            "id": "ecm_fc06_2",
            "front": "Vì sao tỷ lệ sử dụng quyết định thành công của dịch vụ công trực tuyến?",
            "back": "Vì chi phí hệ thống gần như cố định, còn lợi ích tăng theo số hồ sơ làm trên mạng."
          },
          {
            "id": "ecm_fc06_3",
            "front": "Học đồng bộ khác học không đồng bộ thế nào?",
            "back": "Đồng bộ: thầy trò lên mạng cùng lúc. Không đồng bộ: học bài ghi sẵn vào giờ tự chọn."
          },
          {
            "id": "ecm_fc06_4",
            "front": "Tri thức hiện và tri thức ẩn khác nhau ở điểm nào?",
            "back": "Tri thức hiện viết ra được. Tri thức ẩn nằm trong kinh nghiệm, khó viết ra."
          },
          {
            "id": "ecm_fc06_5",
            "front": "Bất cân xứng thông tin gây hại gì cho chợ đồ cũ?",
            "back": "Người mua trả giá thấp vì nghi ngờ, người có hàng tốt bỏ đi, tỷ lệ hàng xấu tăng."
          },
          {
            "id": "ecm_fc06_6",
            "front": "C2C và P2P khác nhau thế nào?",
            "back": "C2C nói về ai mua bán với ai. P2P nói về các máy kết nối trực tiếp, vừa nhận vừa chia sẻ."
          },
          {
            "id": "ecm_fc06_7",
            "front": "Giữ tiền trung gian (escrow) hoạt động ra sao?",
            "back": "Nền tảng giữ tiền của người mua, chỉ chuyển cho người bán khi người mua đã nhận và kiểm tra hàng."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i06_quiz",
      "moduleId": "ecm_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Chính phủ điện tử, học tập điện tử, C2C và P2P (8 câu • 14 phút)",
      "summary": "Kiểm tra quan hệ chính phủ điện tử, chi phí học tập điện tử, tri thức, C2C và P2P.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "ecm_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Doanh nghiệp tham gia đấu thầu qua mạng là quan hệ nào?",
            "options": [
              {
                "id": "a",
                "text": "G2C"
              },
              {
                "id": "b",
                "text": "G2B"
              },
              {
                "id": "c",
                "text": "G2G"
              },
              {
                "id": "d",
                "text": "C2C"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nhà nước giao dịch với doanh nghiệp là G2B.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "ecm_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao người dân vẫn phải nộp bản sao giấy tờ dù hồ sơ đã nộp trên mạng?",
            "options": [
              {
                "id": "a",
                "text": "Vì mạng ở nhà quá chậm"
              },
              {
                "id": "b",
                "text": "Vì không có đủ máy tính"
              },
              {
                "id": "c",
                "text": "Vì người dân thích dùng giấy"
              },
              {
                "id": "d",
                "text": "Vì các cơ quan chưa chia sẻ dữ liệu với nhau (G2G)"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khi dữ liệu chưa liên thông, người dân phải tự làm việc chuyển giấy tờ giữa các cơ quan.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "ecm_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Khóa trực tuyến tốn 180 triệu đồng, 600 người đăng ký, 30% hoàn thành. Chi phí trên mỗi người hoàn thành là:",
            "options": [
              {
                "id": "a",
                "text": "1 triệu đồng"
              },
              {
                "id": "b",
                "text": "300 nghìn đồng"
              },
              {
                "id": "c",
                "text": "428 nghìn đồng"
              },
              {
                "id": "d",
                "text": "540 nghìn đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "30% của 600 là 180 người. 180 triệu chia 180 bằng 1 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "ecm_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Kinh nghiệm \"nghe giọng khách là biết sắp bỏ đi\" thuộc loại nào?",
            "options": [
              {
                "id": "a",
                "text": "Dữ liệu"
              },
              {
                "id": "b",
                "text": "Tri thức hiện"
              },
              {
                "id": "c",
                "text": "Tri thức ẩn"
              },
              {
                "id": "d",
                "text": "Thông tin công khai"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đây là kinh nghiệm khó viết ra thành quy trình.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "ecm_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Cơ chế giữ tiền trung gian giúp chợ C2C bằng cách nào?",
            "options": [
              {
                "id": "a",
                "text": "Làm cho hàng cũ thành hàng mới"
              },
              {
                "id": "b",
                "text": "Giảm rủi ro cho người mua nên họ dám trả giá đúng hơn"
              },
              {
                "id": "c",
                "text": "Loại bỏ mọi chi phí giao dịch"
              },
              {
                "id": "d",
                "text": "Cấm người bán đặt giá"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tiền chỉ chuyển khi người mua kiểm tra xong. Rủi ro giảm nên giá sẵn lòng trả tăng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "ecm_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Máy cũ tốt đáng giá 6 triệu đồng, người mua tin rằng 25% tin đăng là hàng bỏ đi, giá trị bằng 0. Giá họ dám trả là:",
            "options": [
              {
                "id": "a",
                "text": "6 triệu đồng"
              },
              {
                "id": "b",
                "text": "1,5 triệu đồng"
              },
              {
                "id": "c",
                "text": "5,75 triệu đồng"
              },
              {
                "id": "d",
                "text": "4,5 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "75% nhân 6 triệu bằng 4,5 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "ecm_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Phát biểu nào phân biệt đúng C2C và P2P?",
            "options": [
              {
                "id": "a",
                "text": "C2C dùng cho công ty, P2P dùng cho cá nhân"
              },
              {
                "id": "b",
                "text": "Hai khái niệm có cùng nghĩa"
              },
              {
                "id": "c",
                "text": "C2C nói về chủ thể mua bán, P2P nói về cách các máy kết nối"
              },
              {
                "id": "d",
                "text": "P2P luôn hợp pháp, C2C thì không"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Một chợ C2C có thể chạy trên máy chủ trung tâm, nên không phải lúc nào cũng là P2P.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "ecm_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Một ứng dụng cho vay mời bạn góp tiền, lãi 30% mỗi năm, nói \"đã được Nhà nước cho thử nghiệm\". Bạn nên:",
            "options": [
              {
                "id": "a",
                "text": "Kiểm tra tên công ty với nguồn của Ngân hàng Nhà nước trước khi làm gì tiếp"
              },
              {
                "id": "b",
                "text": "Góp thử một khoản nhỏ rồi rủ bạn bè"
              },
              {
                "id": "c",
                "text": "Tin vì ứng dụng có trên kho ứng dụng"
              },
              {
                "id": "d",
                "text": "Gửi ảnh căn cước để được tư vấn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Có quy định thử nghiệm không có nghĩa mọi ứng dụng đều được phép. Lãi rất cao là dấu hiệu cảnh báo.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i06_assign",
      "moduleId": "ecm_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài Thuyết trình và Tiểu luận giữa kỳ (20%): Hệ thống thanh toán và mức độ an toàn",
      "summary": "Vẽ sơ đồ thanh toán của một nền tảng, đánh giá rủi ro và trình bày khuyến nghị, chấm theo rubric thuyết trình của đề cương.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung và lập luận phải do bạn viết. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu\n\nNhận diện **hệ thống thanh toán điện tử** của một nền tảng hoặc website bán hàng và đánh giá mức độ an toàn. Viết tiểu luận, rồi trình bày trong 15 phút *(CLO1, CLO2, CLO3, CLO4, CLO5)*.\n\n**Tiểu luận 8 đến 10 trang gồm:**\n\n1. **Sơ đồ thanh toán:** các bên tham gia, đường đi của thông tin và của tiền, các loại hình được chấp nhận.\n2. **Đánh giá an toàn:** xét bí mật, toàn vẹn, sẵn sàng, xác thực. Chỉ quan sát phần công khai và tài khoản của chính bạn.\n3. **Bảng rủi ro:** ít nhất ba nguy cơ, mỗi nguy cơ có xác suất, thiệt hại, biện pháp và chi phí. Nêu rõ con số nào là giả định.\n4. **Truyền thông về an toàn:** viết một thông báo ngắn hướng dẫn khách tránh lừa đảo, và chọn kênh đăng phù hợp.\n5. **Khuyến nghị:** việc nào làm trước, vì sao, có gì phải tuân thủ theo luật hiện hành.\n\n**Không được** quét lỗ hổng, thử mật khẩu, gửi mã lạ vào ô nhập liệu hoặc truy cập dữ liệu của người khác.\n\n**Cách nộp:** dán đường dẫn tiểu luận và slide (cho phép xem). Nếu học một mình, hãy quay video trình bày 10 đến 15 phút và dán thêm đường dẫn.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Hình thức trình bày",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Slide rõ, ít chữ, sơ đồ thanh toán dễ đọc, trích nguồn đầy đủ."
          },
          {
            "criterion": "Nội dung trình bày",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Sơ đồ đúng các bên, đánh giá an toàn có căn cứ, bảng rủi ro tính đúng và nêu rõ giả định."
          },
          {
            "criterion": "Hỗ trợ kỹ thuật",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Dùng công cụ trình chiếu, hình minh họa phù hợp và che dữ liệu cá nhân."
          },
          {
            "criterion": "Kỹ năng thuyết trình",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Nói rõ ràng, phối hợp nhịp nhàng, trả lời được câu hỏi phản biện."
          },
          {
            "criterion": "Thời gian",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Trình bày đúng thời lượng quy định."
          }
        ]
      },
      "estimatedMinutes": 60,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_ecommerce_075450",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T12:00:00Z",
      "updatedAt": "2026-12-24T12:00:00Z",
      "id": "ecm_i06_final_quiz",
      "moduleId": "ecm_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Thương mại điện tử (16 câu • 20 phút)",
      "summary": "Ôn toàn bộ 6 chương trước kỳ thi trắc nghiệm cuối kỳ.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "ecm_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Mạng nối trụ sở ở Hà Nội với kho ở Cần Thơ của cùng một công ty là:",
            "options": [
              {
                "id": "a",
                "text": "LAN"
              },
              {
                "id": "b",
                "text": "WAN"
              },
              {
                "id": "c",
                "text": "Cookie"
              },
              {
                "id": "d",
                "text": "DNS"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "WAN nối các mạng ở cách xa nhau về địa lý.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ecm_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Giao thức nào bảo đảm các gói tin được nhận đủ và đúng thứ tự?",
            "options": [
              {
                "id": "a",
                "text": "IP"
              },
              {
                "id": "b",
                "text": "DNS"
              },
              {
                "id": "c",
                "text": "TCP"
              },
              {
                "id": "d",
                "text": "HTML"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "IP lo địa chỉ và đường đi. TCP kiểm tra đủ, đúng thứ tự và yêu cầu gửi lại phần thiếu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ecm_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Một công ty dược cần xem tồn kho của riêng các thuốc mình cung cấp cho chuỗi nhà thuốc. Giải pháp phù hợp nhất là:",
            "options": [
              {
                "id": "a",
                "text": "Mở extranet với tài khoản riêng, chỉ xem phần tồn kho liên quan"
              },
              {
                "id": "b",
                "text": "Đưa toàn bộ tồn kho lên website công khai"
              },
              {
                "id": "c",
                "text": "Gửi mật khẩu quản trị cho công ty dược"
              },
              {
                "id": "d",
                "text": "Cho công ty dược vào mạng LAN của cửa hàng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Extranet kết hợp với quyền tối thiểu cho đối tác thấy đúng phần cần, không lộ phần còn lại.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ecm_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Doanh nghiệp bán nguyên liệu cho doanh nghiệp khác qua mạng thuộc mô hình nào?",
            "options": [
              {
                "id": "a",
                "text": "B2C"
              },
              {
                "id": "b",
                "text": "C2C"
              },
              {
                "id": "c",
                "text": "G2C"
              },
              {
                "id": "d",
                "text": "B2B"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hai bên giao dịch đều là doanh nghiệp.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ecm_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Shop có chi phí cố định 15 triệu đồng mỗi tháng, lãi 60 nghìn đồng mỗi đơn. Muốn lời 9 triệu đồng thì cần bán:",
            "options": [
              {
                "id": "a",
                "text": "150 đơn"
              },
              {
                "id": "b",
                "text": "250 đơn"
              },
              {
                "id": "c",
                "text": "400 đơn"
              },
              {
                "id": "d",
                "text": "900 đơn"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tổng cần bù là 15 + 9 = 24 triệu đồng. Chia 60 nghìn bằng 400 đơn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ecm_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "GMV của sàn tăng 20% nhưng doanh thu của sàn không đổi. Giải thích hợp lý là:",
            "options": [
              {
                "id": "a",
                "text": "Tỷ lệ thu trên mỗi đồng hàng bán đã giảm"
              },
              {
                "id": "b",
                "text": "GMV và doanh thu là một"
              },
              {
                "id": "c",
                "text": "Sàn đã ngừng hoạt động"
              },
              {
                "id": "d",
                "text": "Người mua trả tiền mặt nhiều hơn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Doanh thu của sàn bằng GMV nhân tỷ lệ thu. GMV tăng mà doanh thu giữ nguyên thì tỷ lệ thu giảm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ecm_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Phễu tháng: 8.000 lượt xem, 800 thêm giỏ, 200 bắt đầu thanh toán, 160 đơn. Điểm nghẽn rõ nhất ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "Từ thanh toán sang đơn"
              },
              {
                "id": "b",
                "text": "Từ giỏ hàng sang bắt đầu thanh toán"
              },
              {
                "id": "c",
                "text": "Sau khi giao hàng"
              },
              {
                "id": "d",
                "text": "Không có điểm nghẽn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giỏ sang thanh toán chỉ 25%, trong khi thanh toán sang đơn đạt 80%. Nên xem lại trang giỏ, nhất là phí giao hàng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ecm_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Sản phẩm mới, khách chưa biết mình cần, rất dễ trình diễn bằng hình ảnh. Kênh khởi đầu hợp lý nhất là:",
            "options": [
              {
                "id": "a",
                "text": "Quảng cáo theo tên thương hiệu trên công cụ tìm kiếm"
              },
              {
                "id": "b",
                "text": "Thư điện tử cho danh sách khách cũ chưa có"
              },
              {
                "id": "c",
                "text": "Video ngắn cho thấy cách sản phẩm giải quyết vấn đề"
              },
              {
                "id": "d",
                "text": "Bảng giá đăng ở trang cuối website"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Khách chưa có nhu cầu rõ thì chưa tìm kiếm. Nội dung trình diễn giúp họ nhận ra nhu cầu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ecm_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Kênh A chi 10 triệu đồng, có 100 đơn. Kênh B chi 6 triệu đồng, có 40 đơn. Lãi gộp 130 nghìn đồng mỗi đơn. Kết luận đúng là:",
            "options": [
              {
                "id": "a",
                "text": "Cả hai kênh đều lời"
              },
              {
                "id": "b",
                "text": "Cả hai kênh đều lỗ"
              },
              {
                "id": "c",
                "text": "A lỗ, B lời"
              },
              {
                "id": "d",
                "text": "A lời 3 triệu, B lỗ 0,8 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "A: 13 − 10 = 3 triệu. B: 5,2 − 6 = −0,8 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ecm_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Khi gặp khủng hoảng truyền thông, việc đầu tiên nên làm là:",
            "options": [
              {
                "id": "a",
                "text": "Xóa mọi bình luận tiêu cực"
              },
              {
                "id": "b",
                "text": "Xác minh sự việc rồi nói rõ điều đã biết và chưa biết"
              },
              {
                "id": "c",
                "text": "Im lặng cho đến khi mọi người quên"
              },
              {
                "id": "d",
                "text": "Mua thêm bài khen để lấn át"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Thông tin đã xác minh là nền cho mọi phản hồi sau đó. Xóa bình luận hoặc mua bài khen làm mất thêm uy tín.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ecm_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Thông tin nào **không** nên có trong ảnh chụp màn hình gửi vào nhóm chung để nhờ hỗ trợ?",
            "options": [
              {
                "id": "a",
                "text": "Số điện thoại và địa chỉ của khách"
              },
              {
                "id": "b",
                "text": "Mã lỗi trên màn hình"
              },
              {
                "id": "c",
                "text": "Thời điểm xảy ra lỗi"
              },
              {
                "id": "d",
                "text": "Tên trình duyệt đang dùng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dữ liệu cá nhân của khách phải được che. Các thông tin kỹ thuật giúp xử lý lỗi nhanh hơn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ecm_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Khách nhắn: \"Ba ngày rồi chưa thấy hàng, shop lừa đảo à?\". Câu trả lời tốt nhất là:",
            "options": [
              {
                "id": "a",
                "text": "\"Anh chờ thêm đi, shop nhiều đơn lắm.\""
              },
              {
                "id": "b",
                "text": "\"Lỗi của bên giao hàng, anh gọi họ nhé.\""
              },
              {
                "id": "c",
                "text": "\"Shop xin lỗi anh vì giao chậm. Shop đang kiểm tra với bên giao hàng và báo lại anh trước 16 giờ hôm nay.\""
              },
              {
                "id": "d",
                "text": "\"Shop uy tín lâu năm, anh nói vậy là xúc phạm.\""
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Câu trả lời tốt nhận trách nhiệm, nêu việc sẽ làm và cho thời hạn cụ thể.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ecm_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao Bitcoin không phải là **tiền điện tử** theo cách hiểu của pháp luật Việt Nam?",
            "options": [
              {
                "id": "a",
                "text": "Vì Bitcoin không dùng mạng Internet"
              },
              {
                "id": "b",
                "text": "Vì Bitcoin chỉ dùng được trên máy tính"
              },
              {
                "id": "c",
                "text": "Vì Bitcoin có giá quá cao"
              },
              {
                "id": "d",
                "text": "Vì nó không phải giá trị đồng Việt Nam được trả trước tại tổ chức được phép"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tiền điện tử theo Nghị định 52/2024/NĐ-CP là ví điện tử và thẻ trả trước, bảo đảm bằng đồng Việt Nam khách đã nộp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ecm_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Bạn phát hiện bảng tính chứa số điện thoại khách đang để chế độ ai có đường dẫn cũng xem được. Việc nên làm trước là:",
            "options": [
              {
                "id": "a",
                "text": "Đợi cuối tháng rồi dọn dẹp"
              },
              {
                "id": "b",
                "text": "Khóa quyền truy cập ngay, lưu nhật ký và báo người phụ trách"
              },
              {
                "id": "c",
                "text": "Đổi tên tệp cho khó đoán"
              },
              {
                "id": "d",
                "text": "Xóa tệp và không nói với ai"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Cô lập trước, giữ bằng chứng và báo cáo để đánh giá ai bị ảnh hưởng. Giấu sự cố làm thiệt hại tăng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ecm_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Từ ngày 01/01/2027, người bán trên nền tảng trung gian tại Việt Nam cần chuẩn bị điều gì theo quy định mới?",
            "options": [
              {
                "id": "a",
                "text": "Thông tin để nền tảng xác thực danh tính"
              },
              {
                "id": "b",
                "text": "Một website riêng bằng tiếng Anh"
              },
              {
                "id": "c",
                "text": "Giấy chứng nhận không dùng mạng xã hội"
              },
              {
                "id": "d",
                "text": "Tài khoản Bitcoin"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nghị định 248/2026/NĐ-CP yêu cầu xác thực danh tính người bán, áp dụng từ ngày 01/01/2027.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ecm_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nền tảng giữ tiền trung gian làm tăng giao dịch C2C?",
            "options": [
              {
                "id": "a",
                "text": "Vì nó bỏ hết chi phí cho người bán"
              },
              {
                "id": "b",
                "text": "Vì nó biến giao dịch thành B2B"
              },
              {
                "id": "c",
                "text": "Vì nó giảm rủi ro do hai bên không có cùng thông tin"
              },
              {
                "id": "d",
                "text": "Vì nó giúp hàng cũ bền hơn"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Bất cân xứng thông tin khiến người mua nghi ngờ. Giữ tiền đến khi kiểm hàng làm giảm nỗi lo đó.",
            "difficulty": "Thông hiểu",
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
      "id": "ecm_ann_welcome",
      "classId": "public_lms_ecommerce_075450",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Thương mại điện tử (075450)!",
      "content": "Khóa học có 6 chương, bám theo đề cương 075450 và cập nhật Luật Thương mại điện tử có hiệu lực từ 01/07/2026. Hãy bắt đầu với bài hướng dẫn học 7 tuần, rồi vào Chương 1. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-24T12:00:00Z"
    }
  ]
}
ECOM_SEED_JSON;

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
