<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Công nghệ tài chính (Fintech) (079062)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/financialTechnologyLmsSeed.ts (7 modules, 49 published items).
 */

function ensureFinancialTechnologyFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_fintech_079062';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['ftc_i06_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'FTC_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_fintech_079062",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "079062",
    "title": "Công nghệ tài chính (Fintech) (079062) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 079062 (3 tín chỉ, 6 tuần). Gồm 30 bài giảng ngắn, 30 video, 52 flashcard, 68 câu trắc nghiệm và 3 bài tập. Bạn theo một ví điện tử hư cấu tên Ví Mây qua sáu chương: cách kiếm tiền, tài sản số, dữ liệu và học máy, luật và hộp cát, trí tuệ nhân tạo, rồi lập lộ trình từ lỗ đến hòa vốn. Mỗi bài mở bằng một câu hỏi đời thường, có phép tính làm lại được và nguồn kèm ngày.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "FINT01",
    "coverTheme": "ocean-indigo",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "45 giờ trên lớp + 105 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1): Xác định được tầm quan trọng của đổi mới công nghệ và ứng dụng công nghệ trong lĩnh vực kinh tế.",
        "CLO2 (K1): Nhận biết được xu hướng phát triển của Fintech trong tương lai và chính sách tài chính của Chính phủ trong lĩnh vực kinh tế.",
        "CLO3 (S1, S2): Giải thích được các vướng mắc, tình huống phát sinh trong hoạt động kinh doanh truyền thống và các ứng dụng của Fintech đối với nền kinh tế hiện đại.",
        "CLO4 (S3, S4): Phối hợp nhóm hiệu quả để liệt kê, giải thích vấn đề về công nghệ trong lĩnh vực kinh tế và lựa chọn giải pháp công nghệ tài chính áp dụng.",
        "CLO5 (A1): Thực hành tính kỷ luật, trách nhiệm đối với tổ chức, khách hàng và xã hội.",
        "CLO6 (A2): Xây dựng ý thức học tập suốt đời."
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
          "week": "Tuần 1 (20g)",
          "topic": "Chương 1: Tổng quan Fintech và khuôn khổ đổi mới",
          "activity": "Trên lớp. Bài 1.1 đến 1.5, flashcard, quiz. Lập nhóm và chọn vai cho Bài tập 1."
        },
        {
          "week": "Tuần 2 (20g)",
          "topic": "Chương 2: Tài sản kỹ thuật số",
          "activity": "Trên lớp. Bài 2.1 đến 2.6, flashcard, quiz. Thảo luận Bài tập 1 (10%)."
        },
        {
          "week": "Tuần 3 (25g)",
          "topic": "Chương 3: Dữ liệu lớn và ứng dụng học máy",
          "activity": "Trên lớp. Bài 3.1 đến 3.5, flashcard, quiz. Tìm vấn đề và phỏng vấn cho Bài tập 2."
        },
        {
          "week": "Tuần 4 (30g)",
          "topic": "Chương 4: Luật và quy định về Fintech",
          "activity": "Trên lớp. Bài 4.1 đến 4.5, flashcard, quiz. Vẽ dòng tiền cho Bài tập 2 và chọn đề tiểu luận."
        },
        {
          "week": "Tuần 5 (30g)",
          "topic": "Chương 5: Trí tuệ nhân tạo và ứng dụng",
          "activity": "Trên lớp. Bài 5.1 đến 5.4, flashcard, quiz. Thuyết trình Bài tập 2 (20%)."
        },
        {
          "week": "Tuần 6 (25g)",
          "topic": "Chương 6: Lộ trình xây dựng công nghệ tài chính",
          "activity": "Trên lớp. Bài 6.1 đến 6.5, flashcard, quiz. Nộp tiểu luận (60%) và làm đề tổng hợp."
        }
      ],
      "capstoneScenario": {
        "title": "Từ một vấn đề tiền bạc quanh ta đến một lộ trình có điểm dừng",
        "description": "Nhóm đóng vai để bàn cách quản lý tài sản số, rồi tìm một vấn đề tiền bạc có thật, so sánh hai giải pháp fintech và bảo vệ lựa chọn của mình. Sau đó, mỗi người viết một tiểu luận về trải nghiệm khách hàng, hộp cát hoặc AI trong ngân hàng.",
        "deliverables": [
          "Tóm tắt thảo luận theo vai (Tuần 2)",
          "Thuyết trình nhóm kèm sơ đồ dòng tiền (Tuần 5)",
          "Tiểu luận cá nhân 1.800 đến 2.500 từ (Tuần 6)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Điều kiện tham gia hộp cát, văn bản hợp nhất 2026",
          "url": "https://lawplayer.com/vn/article/vn-congbao-470950/e0011",
          "category": "Luật và chính sách"
        },
        {
          "name": "Nghị định 436/2026 về thanh toán không dùng tiền mặt",
          "url": "https://acac.vn/nghi-dinh-436-2026-nd-cp-ve-thanh-toan-khong-dung-tien-mat/",
          "category": "Luật và chính sách"
        },
        {
          "name": "Thông tư 53/2026 về AI trong ngành ngân hàng",
          "url": "https://thitruongtaichinhtiente.vn/nhnn-ban-hanh-quy-dinh-ve-an-toan-quan-ly-rui-ro-khi-ung-dung-ai-trong-nganh-ngan-hang-86130.html",
          "category": "Luật và chính sách"
        },
        {
          "name": "Đề án thanh toán không dùng tiền mặt 2026 - 2030, Thời báo Ngân hàng",
          "url": "https://thoibaonganhang.vn/thanh-toan-khong-dung-tien-mat-dong-luc-thuc-day-tai-chinh-toan-dien-quoc-gia-giai-doan-2026-2030-191232.html",
          "category": "Luật và chính sách"
        },
        {
          "name": "Doanh thu fintech toàn cầu, BCG 2026 (tiếng Anh)",
          "url": "https://www.bcg.com/press/1june2026-global-fintech-revenues-surpass-half-trillion-dollars",
          "category": "Số liệu ngành"
        },
        {
          "name": "Kết quả quý 3 năm 2026 của Nu Holdings, SEC (tiếng Anh)",
          "url": "https://www.sec.gov/Archives/edgar/data/1691493/000129281426005273/nupr3q26_6k.htm",
          "category": "Số liệu ngành"
        },
        {
          "name": "Nghiên cứu về hộp cát và gọi vốn, BIS (tiếng Anh)",
          "url": "https://www.bis.org/publ/work901.htm",
          "category": "Học liệu mở"
        },
        {
          "name": "Khóa Blockchain and Money, MIT OpenCourseWare (tiếng Anh)",
          "url": "https://ocw.mit.edu/courses/15-s12-blockchain-and-money-fall-2018/",
          "category": "Học liệu mở"
        }
      ]
    },
    "createdAt": "2026-12-27T12:00:00Z",
    "updatedAt": "2026-12-27T12:00:00Z"
  },
  "modules": [
    {
      "id": "ftc_m00",
      "classId": "public_lms_fintech_079062",
      "title": "Tổng quan & Định hướng học tập (079062)",
      "description": "Lộ trình 6 tuần (150 giờ), giáo trình, bảng công thức và cách đánh giá.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "ftc_m01",
      "classId": "public_lms_fintech_079062",
      "title": "Chương 1: Tổng quan Fintech và khuôn khổ đổi mới",
      "description": "Tuần 1 • CLO1 đến CLO6 • Fintech là gì, ba giai đoạn, cách kiếm tiền và tài chính nhúng",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "ftc_m02",
      "classId": "public_lms_fintech_079062",
      "title": "Chương 2: Tài sản kỹ thuật số",
      "description": "Tuần 2 • CLO1 đến CLO6 • Tài sản số, chuỗi khối, rủi ro giá, luật Việt Nam và Bài tập 1",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "ftc_m03",
      "classId": "public_lms_fintech_079062",
      "title": "Chương 3: Dữ liệu lớn và ứng dụng học máy",
      "description": "Tuần 3 • CLO1 đến CLO6 • Phân khúc RFM, bắt gian lận, chấm điểm tín dụng và lời giải thích",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "ftc_m04",
      "classId": "public_lms_fintech_079062",
      "title": "Chương 4: Luật và quy định về Fintech",
      "description": "Tuần 4 • CLO1 đến CLO6 • Vì sao phải quản, các nước, bản đồ luật Việt Nam và hộp cát",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "ftc_m05",
      "classId": "public_lms_fintech_079062",
      "title": "Chương 5: Trí tuệ nhân tạo và ứng dụng",
      "description": "Tuần 5 • CLO1 đến CLO6 • AI trong kinh doanh và ngân hàng, deepfake, luật AI và Bài tập 2",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "ftc_m06",
      "classId": "public_lms_fintech_079062",
      "title": "Chương 6: Lộ trình xây dựng công nghệ tài chính",
      "description": "Tuần 6 • CLO1 đến CLO6 • Cạnh tranh, trải nghiệm, Ngân hàng 4,0, lộ trình hòa vốn, tiểu luận và đề tổng hợp",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i00_guide",
      "moduleId": "ftc_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 6 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 079062, cách học mỗi bài và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn giải thích được một công ty fintech **giải quyết việc gì, kiếm tiền từ đâu và phải theo luật nào**; tính được hòa vốn, tổn thất kỳ vọng, giá của báo động nhầm và giá trị vòng đời khách; đánh giá được một ứng dụng AI trong ngân hàng; và viết được một lộ trình có điểm dừng.\n\nKhóa học bám theo đề cương **Công nghệ tài chính (079062)** của ngành Tài chính - Ngân hàng, 3 tín chỉ, **150 giờ**: 45 giờ trên lớp và 105 giờ tự học, trong 6 tuần. Đề cương không yêu cầu môn học trước.\n\n**Tài liệu theo đề cương:**\n\n- Nguyễn Quang Lộc (2026), *Ngân hàng số*, NXB Tổng hợp TP. Hồ Chí Minh (giáo trình chính).\n- Brett King (2019), *Bank 4,0*, Wiley, dùng nhiều cho Chương 6.\n- Susanne Chishti và cộng sự (2020), *The PayTech Book*, Wiley, dùng cho phần thanh toán.\n- Mishkin (2022) về tiền tệ, ngân hàng và thị trường tài chính, để ôn khái niệm nền.\n\nBài giảng, ví dụ và câu hỏi ở đây do ban biên tập **tự soạn** từ nguồn công khai, có ghi nguồn ở từng bài, không chép từ sách. Khi có khác biệt, hãy theo giáo trình và giảng viên của bạn.\n\n**Phần được thêm so với đề cương:** cách fintech kiếm tiền, luật tài sản số, hộp cát theo Nghị định 94/2025, luật AI và bài toán hòa vốn. Luật được kiểm tra đến ngày 27 tháng 12 năm 2026 và còn thay đổi, nên hãy tra lại trước khi dùng trong bài nộp.\n\n## 2. Học mỗi bài thế nào?\n\n1. **Trả lời câu hỏi đầu bài** trong một phút, trước khi xem gì khác.\n2. **Xem video**, ghi một điều mới và một điều muốn kiểm tra. Video do các kênh bên ngoài thực hiện, nhiều video bằng tiếng Anh và có thể cũ hơn bài học.\n3. **Đọc bài và tự tính lại** mọi ví dụ bằng máy tính hoặc bảng tính trước khi xem đáp án.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n\n**Lịch 6 tuần:** mỗi tuần một chương. Tuần 4 và 5 nặng nhất, mỗi tuần 30 giờ. Thảo luận nhóm ở tuần 2, thuyết trình ở tuần 5, tiểu luận nộp ở tuần 6.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Chuyên cần | 10% | Mức hoàn thành bài học |\n| Thảo luận | 10% | Bài tập 1 |\n| Thuyết trình nhóm | 20% | Bài tập 2 |\n| Tiểu luận cá nhân cuối kỳ | 60% | Bài tập 3 |\n\nĐiểm tổng kết **trên hệ thống** gồm ba phần: bài tập 60%, quiz 20% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Đề cương yêu cầu dự **ít nhất 80%** số buổi và đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn nguyên tắc an toàn\n\n- **Không dùng tiền thật để làm bài.** Mọi bài tập đều làm được bằng số liệu cho sẵn hoặc môi trường thử.\n- **Không phải lời khuyên đầu tư.** Khóa học giải thích cách hoạt động và rủi ro, không gợi ý mua hay bán tài sản nào.\n- **Che dữ liệu cá nhân** của mình và người khác trong mọi bài nộp.\n- **Mỗi số cần nguồn và ngày.** Fintech đổi nhanh; số không có ngày là số không dùng được.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i00_tools",
      "moduleId": "ftc_m00",
      "itemType": "ARTICLE",
      "title": "Hồ sơ Ví Mây, bảng công thức và phiếu soi fintech",
      "summary": "Số liệu tình huống, sáu công thức, phiếu bảy câu hỏi và khung kiến nghị năm dòng.",
      "externalUrl": "",
      "contentText": "Chép các bảng dưới đây vào vở hoặc bảng tính. Chúng được dùng cho cả sáu chương và ba bài tập. **Ví Mây** là công ty hư cấu; mọi con số được đặt ra để luyện tập.\n\n## 1. Hồ sơ Ví Mây\n\n| Mục | Số liệu | Dùng ở |\n| :--- | ---: | :---: |\n| Người dùng đã đăng ký | 200.000 | 1.3 |\n| Người dùng hoạt động | 80.000 | 1.3 |\n| Lãi gộp thanh toán mỗi tháng (triệu đồng) | 360 | 1.3 |\n| Lãi gộp tài chính nhúng mỗi tháng (triệu đồng) | 280 | 1.4 |\n| Chi phí cố định mỗi tháng (triệu đồng) | 900 | 1.3 |\n| Vụ gian lận mỗi tháng | 800 | 3.3 |\n| Yêu cầu hỗ trợ mỗi tháng | 10.000 | 5.2 |\n| Tỷ lệ khách bỏ đi mỗi tháng | 3,33% | 6.5 |\n| Chi phí có một khách mới (đồng) | 90.000 | 6.5 |\n\n## 2. Bảng công thức\n\n| Tên | Công thức | Thử với số |\n| :--- | :--- | :--- |\n| Hòa vốn (số người dùng) | Chi phí cố định / lãi gộp mỗi người | 900 triệu / 8.000 = 112.500 |\n| Độ chuẩn khi báo động (precision) | Bắt đúng / tổng số cảnh báo | 180 / 1.800 = 10% |\n| Độ phủ (recall) | Bắt đúng / tổng số gian lận | 180 / 200 = 90% |\n| Tổn thất kỳ vọng | Số tiền vay × xác suất vỡ nợ × tỷ lệ mất | 20 triệu × 4% × 60% = 0,48 triệu |\n| LTV | Lãi gộp mỗi tháng / tỷ lệ bỏ đi | 8.000 × 30 = 240.000 |\n| Hoàn vốn | CAC / lãi gộp mỗi tháng | 90.000 / 8.000 = 11,25 tháng |\n\n## 3. Phiếu soi một fintech\n\n| Câu hỏi | Câu trả lời của bạn | Nguồn, ngày |\n| :--- | :--- | :--- |\n| Giải quyết việc gì, cho ai? | | |\n| Tiền vào từ đâu? | | |\n| Tiền của khách đứng tên ai, ai ghi sổ? | | |\n| Có giấy phép nào, cho hoạt động gì? | | |\n| Bao nhiêu người đang dùng thật? | | |\n| Khi có lỗi, khách gọi ai? | | |\n| Ai bị bỏ lại? | | |\n\n## 4. Khung kiến nghị năm dòng\n\n1. **Vấn đề:** ai đang gặp, bằng chứng nào.\n2. **Đề xuất:** một câu, có con số.\n3. **Ai được:** nhóm nào, được bao nhiêu.\n4. **Ai mất:** nhóm nào, cách giảm phần mất.\n5. **Đo thế nào:** chỉ số và thời điểm đo.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i00_nghidinh",
      "moduleId": "ftc_m00",
      "itemType": "DOCUMENT",
      "title": "Văn bản: Điều kiện tham gia cơ chế thử nghiệm (hộp cát)",
      "summary": "Trích văn bản hợp nhất năm 2026, dùng cho Chương 4 và Bài tập 3.",
      "externalUrl": "https://lawplayer.com/vn/article/vn-congbao-470950/e0011",
      "contentText": "Trang [Điều kiện tham gia cơ chế thử nghiệm](https://lawplayer.com/vn/article/vn-congbao-470950/e0011) đăng phần điều kiện của nghị định về hộp cát trong lĩnh vực ngân hàng. Khi đọc, hãy tìm ba nhóm: điều kiện với công ty, điều kiện với người điều hành và điều kiện về dữ liệu, máy chủ. Sau đó so với bảng ở Bài 4.4.",
      "config": {},
      "estimatedMinutes": 12,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i01_what",
      "moduleId": "ftc_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Fintech là gì và giải quyết việc gì?",
      "summary": "Định nghĩa, ba thành phần và vai trò của fintech trong nền kinh tế.",
      "externalUrl": "https://www.youtube.com/watch?v=-EoNrg_DR3s",
      "contentText": "> Câu hỏi của bài: **Bà bán bún quét mã QR để nhận tiền. Bà ấy có đang dùng fintech không?**\n\nHọc xong bài này, bạn định nghĩa fintech, tách được phần tài chính và phần công nghệ trong một dịch vụ, và nêu vai trò của nó với người dùng, doanh nghiệp, nền kinh tế *(CLO1)*.\n\n## 1. Bắt đầu từ việc cần làm, không phải từ công nghệ\n\n**Fintech** (công nghệ tài chính) là việc dùng công nghệ để làm **một việc tài chính** theo cách nhanh hơn, rẻ hơn, dễ tiếp cận hơn hoặc theo cách trước đây không làm được. Từ này cũng dùng để gọi những công ty chuyên làm việc đó. Có bốn việc tài chính rất cũ mà con người luôn cần: **trả tiền, để dành, vay mượn và chia sẻ rủi ro**. Công nghệ đổi liên tục, bốn việc này thì không.\n\nMỗi dịch vụ fintech ghép ba thành phần. Khi gặp một ứng dụng mới, hãy tách nó ra thành ba phần này:\n\n| Thành phần | Câu hỏi | Trong gánh bún của bà bán hàng |\n| :--- | :--- | :--- |\n| **Việc tài chính** | Khách cần làm gì với tiền? | Nhận tiền ngay, không cần tiền thối |\n| **Công nghệ** | Cái gì làm việc đó dễ hơn? | Điện thoại, mã QR, hệ thống chuyển mạch liên ngân hàng |\n| **Niềm tin và luật** | Ai giữ tiền và ai chịu trách nhiệm khi sai? | Ngân hàng được cấp phép, Ngân hàng Nhà nước giám sát |\n\nThành phần thứ ba hay bị quên nhất. Một ứng dụng gọi xe hỏng thì bạn trễ hẹn. Một ứng dụng giữ tiền hỏng thì bạn mất tiền ăn cả tháng. Vì vậy fintech khác phần còn lại của ngành công nghệ ở chỗ **không thể chỉ nhanh, mà còn phải đáng tin**.\n\n## 2. Vai trò\n\n- **Với người dùng:** giảm thời gian, chi phí và số giấy tờ; đưa dịch vụ tới người ở xa chi nhánh. Ngân hàng Thế giới ghi nhận gần 80% người lớn trên thế giới đã có tài khoản tài chính, so với 50% năm 2011, nhưng 1,3 tỷ người vẫn chưa có.\n- **Với doanh nghiệp:** thu tiền nhanh, có dữ liệu bán hàng để quản lý và để chứng minh khả năng trả nợ.\n- **Với nền kinh tế:** tiền quay nhanh hơn, giao dịch để lại dấu vết, cạnh tranh buộc ngân hàng phải đổi mới. Đổi lại, xã hội phải đối mặt với lừa đảo trực tuyến và phụ thuộc vào vài nền tảng lớn.\n\n> [!EXAMPLE] Ví dụ 1: Cùng một việc, ba thời\n> **Việc cần làm:** gửi 2 triệu đồng về quê cho mẹ.\n>\n> **Năm 1995:** ra bưu điện điền phiếu, mẹ nhận sau vài ngày. **Năm 2010:** ra chi nhánh hoặc cây ATM, có thể chờ sang ngày làm việc kế tiếp. **Hôm nay:** mẹ nhận trong vài giây.\n>\n> **Rút ra:** việc tài chính không đổi. Thứ thay đổi là thời gian, chi phí và cả loại rủi ro: ngày xưa sợ thất lạc, ngày nay sợ chuyển nhầm cho kẻ giả danh.\n\n> [!TIP] Góc nhìn Việt Nam: Bức tranh thanh toán năm 2026\n> Ngân hàng Nhà nước công bố: trong 11 tháng năm 2026, cả nước có 30,31 tỷ giao dịch không dùng tiền mặt, tăng 33,78% về số lượng và 14,11% về giá trị so với cùng kỳ. Số lượng tăng nhanh hơn giá trị, tức là người dân đang trả bằng điện thoại cho cả những món rất nhỏ.\n\n> Nguồn: [Ngân hàng Thế giới, Global Findex 2025 (tiếng Anh)](https://www.worldbank.org/en/news/press-release/2025/07/16/mobile-phone-technology-powers-saving-surge-in-developing-economies); [Đầu tư Chứng khoán, thanh toán không tiền mặt 11 tháng 2026](https://www.tinnhanhchungkhoan.vn/thanh-toan-khong-tien-mat-tang-hon-33-qr-xuyen-bien-gioi-mo-rong-post403691.html)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i01_history",
      "moduleId": "ftc_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Fintech có từ khi nào?",
      "summary": "Ba giai đoạn từ cáp điện báo xuyên đại dương đến điện thoại thông minh.",
      "externalUrl": "https://www.youtube.com/watch?v=OfF0MUIMvlw",
      "contentText": "> Câu hỏi của bài: **Fintech là sản phẩm của điện thoại thông minh. Đúng hay sai?**\n\nHọc xong bài này, bạn kể được ba giai đoạn của fintech và giải thích vì sao khủng hoảng 2008 là bước ngoặt *(CLO1, CLO2)*.\n\n## 1. Ba giai đoạn\n\nBa học giả Arner, Barberis và Buckley (2015) lập luận rằng tài chính và công nghệ luôn đi cùng nhau. Họ chia lịch sử như sau:\n\n| Giai đoạn | Điều gì xảy ra? | Ai dẫn dắt? |\n| :--- | :--- | :--- |\n| **1866 đến 1987** | Cáp điện báo xuyên Đại Tây Dương giúp lệnh tiền đi nhanh hơn tàu biển; về sau có thẻ và máy ATM | Ngân hàng và công ty viễn thông |\n| **1987 đến 2008** | Tổ chức tài chính số hóa công việc bên trong và mở ngân hàng qua Internet | Chính các tổ chức tài chính lớn |\n| **Từ 2008** | Công ty khởi nghiệp và công ty công nghệ bán thẳng dịch vụ tài chính cho người dùng | Người mới, ngoài ngành ngân hàng |\n\nĐiểm khác biệt của giai đoạn thứ ba không nằm ở sản phẩm. Người ta vẫn trả tiền, vay, gửi. Cái mới là **ai cung cấp** dịch vụ.\n\n## 2. Vì sao 2008 là bước ngoặt?\n\n1. **Mất niềm tin.** Khủng hoảng khiến nhiều người ngừng tin rằng ngân hàng lớn luôn an toàn.\n2. **Khoảng trống dịch vụ.** Ngân hàng siết cho vay và lo tuân thủ quy định mới, nhiều khách nhỏ bị bỏ lại.\n3. **Người giỏi đổi chỗ làm.** Nhân sự tài chính mất việc mang kiến thức sang công ty mới.\n4. **Điện thoại thông minh.** iPhone ra mắt năm 2007. Lần đầu tiên mỗi người mang theo một \"chi nhánh\" trong túi.\n\n> [!EXAMPLE] Ví dụ 2: M-Pesa, bài học từ nơi ít ngân hàng\n> **Hoàn cảnh:** năm 2007, nhiều người Kenya có điện thoại nhưng không có tài khoản ngân hàng. Họ gửi tiền về quê bằng cách nhờ tài xế xe khách.\n>\n> **Cách làm:** nhà mạng Safaricom cho nạp tiền mặt ở tiệm tạp hóa rồi chuyển bằng tin nhắn.\n>\n> **Rút ra:** fintech không cần công nghệ mới nhất. Nó cần một công nghệ **người dùng đã có sẵn** và một mạng lưới nơi họ tin tưởng.\n\nVì vậy câu \"fintech sinh ra cùng điện thoại thông minh\" là sai. Điện thoại chỉ khiến nó đến tay mọi người. Cũng vì lịch sử lặp lại kiểu đó, câu hỏi hay cho tương lai không phải là \"công nghệ nào mới nhất\" mà là \"công nghệ nào vừa đủ phổ biến để việc cũ được làm theo cách mới\".\n\n> Nguồn: [Arner, Barberis và Buckley, The Evolution of Fintech, Đại học Hồng Kông (tiếng Anh)](https://researchblog.law.hku.hk/2015/10/the-evolution-of-fintech-new-post.html). Ví dụ M-Pesa và mốc iPhone: kiến thức chung.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i01_products",
      "moduleId": "ftc_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Bản đồ sản phẩm và cách fintech kiếm tiền",
      "summary": "Bảy nhóm sản phẩm và phép tính lãi lỗ đầu tiên của Ví Mây.",
      "externalUrl": "https://www.youtube.com/watch?v=rm8iKAumpAk",
      "contentText": "> Câu hỏi của bài: **Chuyển tiền miễn phí, quét mã miễn phí. Vậy ví điện tử sống bằng gì?**\n\nHọc xong bài này, bạn xếp một dịch vụ vào đúng nhóm sản phẩm và tính được một mô hình thanh toán có tự nuôi mình hay không *(CLO1, CLO3)*.\n\n## 1. Bảy nhóm sản phẩm\n\n| Nhóm | Làm việc gì? | Thường kiếm tiền từ đâu? |\n| :--- | :--- | :--- |\n| **Thanh toán** | Ví điện tử, mã QR, cổng thanh toán, chuyển tiền quốc tế | Phí thu của người bán, chênh lệch tỷ giá |\n| **Cho vay** | Vay tiêu dùng, vay cho cửa hàng, vay ngang hàng | Lãi, phí kết nối |\n| **Ngân hàng số** | Tài khoản, tiết kiệm, thẻ chỉ qua ứng dụng | Chênh lệch lãi suất cho vay và huy động |\n| **Đầu tư, quản lý tài sản** | Mua chứng chỉ quỹ số tiền nhỏ, tư vấn tự động | Phí quản lý, phí giao dịch |\n| **Bảo hiểm** (insurtech) | Bảo hiểm theo chuyến đi, bồi thường qua ảnh chụp | Hoa hồng, phí bảo hiểm |\n| **Tuân thủ** (regtech) | Định danh khách hàng, phát hiện rửa tiền | Thuê bao trả bởi ngân hàng |\n| **Hạ tầng và tài sản số** | Nền tảng cho công ty khác dùng, chuỗi khối | Phí theo lượt gọi, phí giao dịch |\n\nĐể thấy tỷ trọng, hãng tư vấn BCG ước tính doanh thu fintech toàn cầu năm 2025 đạt 504 tỷ USD, tăng 22%, tức khoảng 4% tổng doanh thu dịch vụ tài chính. Fintech lớn nhanh nhưng vẫn là phần nhỏ của chiếc bánh.\n\n## 2. Gặp Ví Mây\n\nTừ đây đến Chương 6, chúng ta theo một công ty **hư cấu** tên **Ví Mây**, do Linh sáng lập, Quân phụ trách rủi ro. Mọi con số đều được đặt ra để luyện tập. Đây là một tháng điển hình:\n\n| Chỉ tiêu | Một tháng |\n| :--- | ---: |\n| Người dùng đã đăng ký | 200.000 |\n| Người dùng hoạt động | 80.000 |\n| Số lần trả tiền mỗi người hoạt động | 10 |\n| Giá trị trung bình một lần trả (đồng) | 150.000 |\n| Phí thu của người bán | 0,8% |\n| Phí trả ngân hàng và chuyển mạch | 0,5% |\n| Chi phí cố định (triệu đồng) | 900 |\n\n> [!EXAMPLE] Ví dụ 3: Ví Mây lãi hay lỗ?\n> **Số giao dịch:** 80.000 × 10 = 800.000. **Giá trị giao dịch:** 800.000 × 150.000 = 120 tỷ đồng.\n>\n> **Phí thu:** 120 tỷ × 0,8% = 960 triệu. **Phí trả:** 120 tỷ × 0,5% = 600 triệu. **Còn lại:** 360 triệu.\n>\n> **Kết quả:** 360 − 900 = −540. Ví Mây lỗ 540 triệu đồng mỗi tháng.\n>\n> **Hòa vốn:** 900 triệu ÷ 0,3% = 300 tỷ đồng giao dịch, tức 200.000 người hoạt động, gấp 2,5 lần hiện nay.\n\nBài toán này trả lời câu hỏi đầu bài: riêng thanh toán thường **không đủ nuôi** một ví điện tử. Thanh toán là cánh cửa để khách ghé mỗi ngày. Tiền thật thường nằm ở cho vay, bảo hiểm và dịch vụ cho người bán, tức là những việc ở bài sau.\n\n> [!WARNING] Lỗi hay gặp: Đếm lượt tải thay vì đếm tiền\n> Ví Mây có 200.000 người đăng ký nhưng chỉ 80.000 người hoạt động, tức 40%. Người đăng ký rồi bỏ quên không tạo ra đồng phí nào mà vẫn tốn tiền quảng cáo để có họ. Khi đọc tin về một fintech, hãy hỏi ngay: bao nhiêu người **đang dùng**, mỗi người đem lại bao nhiêu, và công ty tốn bao nhiêu để có họ?\n\n> Nguồn: [BCG, doanh thu fintech toàn cầu, tháng 6/2026 (tiếng Anh)](https://www.bcg.com/press/1june2026-global-fintech-revenues-surpass-half-trillion-dollars). Số liệu Ví Mây là hư cấu.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i01_embedded",
      "moduleId": "ftc_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.4: Tài chính nhúng và mua trước trả sau",
      "summary": "Dịch vụ tài chính nằm trong ứng dụng không phải của ngân hàng.",
      "externalUrl": "https://www.youtube.com/watch?v=AnvxHDRn7Nk",
      "contentText": "> Câu hỏi của bài: **\"Trả góp 0 đồng lãi\". Vậy ai đang trả tiền?**\n\nHọc xong bài này, bạn giải thích tài chính nhúng, chỉ ra các bên tham gia và tính được lợi nhuận của một đơn mua trước trả sau *(CLO1, CLO3, CLO4)*.\n\n## 1. Khi ngân hàng \"tàng hình\"\n\n**Tài chính nhúng** là đưa thanh toán, cho vay hoặc bảo hiểm vào ngay trong một ứng dụng không phải tài chính. Bạn đặt xe và tiền tự trừ. Bạn mua vé máy bay và được mời mua bảo hiểm trễ chuyến. Bạn không \"đi ngân hàng\", nhưng phía sau vẫn có một tổ chức được cấp phép.\n\n| Vai | Mang gì tới? | Được gì? |\n| :--- | :--- | :--- |\n| **Nền tảng** (sàn bán hàng, ứng dụng gọi xe) | Khách hàng và dữ liệu mua bán | Hoa hồng, khách ở lại lâu hơn |\n| **Fintech** | Phần mềm kết nối, chấm điểm, vận hành | Phí dịch vụ |\n| **Ngân hàng, công ty tài chính, công ty bảo hiểm** | Giấy phép, vốn, quản trị rủi ro | Khách mới với chi phí thấp |\n\nCác bên nối với nhau bằng **giao diện lập trình ứng dụng mở (Open API)**. Hãy hình dung API như quầy lễ tân: bên ngoài chỉ được hỏi những câu cho phép, có giấy giới thiệu, và không được vào kho. Ở Việt Nam, Thông tư 64/2024 của Ngân hàng Nhà nước quy định việc này từ 1 tháng 3 năm 2025 và yêu cầu có **sự đồng ý của khách hàng** trước khi chia sẻ dữ liệu; các ngân hàng phải tuân thủ đầy đủ trước 1 tháng 3 năm 2027.\n\n## 2. Mua trước trả sau: ai trả tiền?\n\nVới **mua trước trả sau** (buy now, pay later, viết tắt BNPL), khách nhận hàng ngay và trả làm nhiều kỳ. Người trả phí chính là **cửa hàng**, vì họ bán được nhiều hơn. Khách chỉ trả thêm khi trễ hạn.\n\n> [!EXAMPLE] Ví dụ 4: Một đơn hàng 3 triệu đồng\n> Công ty tài chính đối tác của Ví Mây trả ngay cho cửa hàng, khách trả 1 triệu lúc mua, 1 triệu sau một tháng, 1 triệu sau hai tháng. Đơn vị: nghìn đồng.\n>\n> **Thu của cửa hàng:** 3.000 × 5% = 150.\n>\n> **Tiền vốn:** 2.000 trong tháng đầu và 1.000 trong tháng sau, lãi 1% mỗi tháng: 20 + 10 = 30. **Nợ mất:** 1,5% giá trị đơn = 45. **Vận hành:** 15.\n>\n> **Lãi:** 150 − 30 − 45 − 15 = 60, tức 60.000 đồng. Nếu nợ mất tăng lên 4%, chi phí này thành 120 và đơn hàng lỗ 15.\n\nChỉ 2,5 điểm phần trăm nợ xấu đã biến lãi thành lỗ. Vì thế công ty BNPL thực chất là **công ty chấm điểm rủi ro**, không phải công ty bán hàng. Còn với người mua, \"0 đồng lãi\" dễ khiến ta mua thứ mình không cần: ba đơn nhỏ ở ba ứng dụng cộng lại thành một khoản nợ lớn mà không ai nhắc.\n\n> [!TIP] Ví Mây vá lỗ bằng tài chính nhúng\n> Mỗi tháng Ví Mây giới thiệu 10 tỷ đồng khoản vay của ngân hàng đối tác cho các cửa hàng, hưởng 2%, được 200 triệu; và bán 4.000 bảo hiểm chuyến đi, hưởng 20.000 đồng mỗi hợp đồng, được 80 triệu. Thêm 280 triệu, khoản lỗ giảm từ 540 xuống còn 260 triệu. Hãy nhớ con số này, Chương 6 sẽ dùng lại.\n\n> Nguồn: [Tạp chí Ngân hàng, tài chính nhúng tại Việt Nam, 1/2026](https://tapchinganhang.gov.vn/ap-dung-mo-hinh-tai-chinh-nhung-tai-viet-nam-trong-boi-canh-cong-nghe-so-16939.html); [Brankas, Thông tư 64/2024](https://blog.brankas.com/Vietnam-Open-Banking-with-Circular64)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i01_impact",
      "moduleId": "ftc_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.5: Ai được, ai mất, và fintech đi về đâu?",
      "summary": "Tác động tới bốn nhóm, hệ thống kinh doanh tương hỗ và cách đọc dự báo.",
      "externalUrl": "https://www.youtube.com/watch?v=pPkNtN8G7q8",
      "contentText": "> Câu hỏi của bài: **Fintech sẽ thay thế ngân hàng, hay ngân hàng sẽ nuốt fintech?**\n\nHọc xong bài này, bạn phân tích tác động của fintech theo từng nhóm và đọc một dự báo mà không bị cuốn theo *(CLO1, CLO2, CLO3)*.\n\n## 1. Tác động hai mặt\n\n| Nhóm | Được | Mất hoặc lo |\n| :--- | :--- | :--- |\n| Người dùng | Nhanh, rẻ, nhiều lựa chọn | Lừa đảo, lộ dữ liệu, vay quá sức |\n| Cửa hàng nhỏ | Nhận tiền ngay, có lịch sử để vay | Phí, phụ thuộc nền tảng |\n| Ngân hàng | Khách mới, chi phí thấp hơn | Mất quan hệ trực tiếp với khách |\n| Người lao động | Nghề mới: dữ liệu, sản phẩm, tuân thủ | Giao dịch viên, nhập liệu giảm |\n\n## 2. Hệ thống kinh doanh tương hỗ\n\nCâu trả lời cho câu hỏi đầu bài thường là \"cả hai đều không\". Đề cương gọi đó là **hệ thống kinh doanh tương hỗ**: mỗi bên giữ phần mình giỏi và sống nhờ phần của bên kia. Fintech có trải nghiệm tốt và tốc độ. Ngân hàng có giấy phép, vốn rẻ và niềm tin. Cửa hàng có khách. Khi ghép lại, giá trị tạo ra lớn hơn tổng từng phần, giống như chợ đông thì người bán rau cũng bán được nhiều hơn nhờ người bán thịt.\n\nNhưng tương hỗ không có nghĩa là hiền lành. Hãy kiểm tra ba câu: Ai giữ khách hàng? Ai chịu lỗ khi có rủi ro? Nếu một bên rút ra, bên kia sống được bao lâu? Bên nào trả lời yếu cả ba câu là bên đang lệ thuộc.\n\n## 3. Xu hướng, và cách đọc dự báo\n\nNăm hướng được nhắc nhiều là: AI tham gia vào quyết định và chăm sóc khách; tài chính nhúng; dữ liệu mở có sự đồng ý; tài sản số được đưa vào luật; và siết quản lý sau thời kỳ thoáng. Dòng tiền cũng đang đổi: theo KPMG, nửa đầu năm 2026 fintech toàn cầu thu hút 103,1 tỷ USD, so với 50,5 tỷ USD cùng kỳ năm trước, nhưng số thương vụ giảm. Tiền dồn vào ít công ty hơn, và lớn hơn.\n\n> [!WARNING] Lỗi hay gặp: Hai con số đúng nhưng không so được\n> Một báo cáo nói Việt Nam có \"hơn 200\" công ty fintech, một trang khác nói \"hơn 400\". Chưa chắc ai sai: có nơi chỉ đếm công ty còn hoạt động, có nơi đếm cả công ty phần mềm cho ngân hàng. Trước khi so sánh, hãy hỏi định nghĩa, năm và nguồn. Trang không nêu nguồn thì chỉ dùng để gợi ý, không dùng để trích dẫn.\n\n> Nguồn: [KPMG, đầu tư fintech nửa đầu 2026 (tiếng Anh)](https://kpmg.com/xx/en/media/press-releases/2026/08/momentum-building-in-fintech-market-as-investment-concentrates-on-scaling-business-models.html); [S-GE, cơ hội fintech tại Việt Nam, 11/2026 (tiếng Anh)](https://www.s-ge.com/export/en/articles/analysis/business-opportunities-fintech-vietnam)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chọn một ứng dụng bạn dùng hôm qua. Tách ba thành phần: việc tài chính, công nghệ, niềm tin và luật.\n2. Nếu Ví Mây tăng phí người bán lên 0,9% mà không mất khách, mỗi tháng lỗ bao nhiêu (chỉ tính thanh toán)?\n3. Đơn BNPL 3 triệu ở Ví dụ 4 hòa vốn khi tỷ lệ nợ mất là bao nhiêu?\n4. Thảo luận: trong quan hệ giữa một sàn bán hàng và một công ty tài chính, ai đang lệ thuộc ai? Dùng ba câu hỏi ở Bài 1.5.\n\n*Đáp án: 1. Bài mở. 2. Chênh lệch là 0,4%, thu 480 triệu, lỗ 420 triệu. 3. 150 − 30 − 15 = 105 nghìn, chia 3.000 nghìn = 3,5%. 4. Bài mở.*",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i01_fc",
      "moduleId": "ftc_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Tổng quan (9 thẻ)",
      "summary": "Khái niệm, lịch sử, sản phẩm và tài chính nhúng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ftc_fc01_1",
            "front": "Fintech",
            "back": "Dùng công nghệ để làm một việc tài chính nhanh, rẻ, dễ tiếp cận hơn hoặc theo cách mới"
          },
          {
            "id": "ftc_fc01_2",
            "front": "Bốn việc tài chính cơ bản",
            "back": "Trả tiền, để dành, vay mượn, chia sẻ rủi ro"
          },
          {
            "id": "ftc_fc01_3",
            "front": "Ba thành phần của một dịch vụ fintech",
            "back": "Việc tài chính; công nghệ; niềm tin và luật"
          },
          {
            "id": "ftc_fc01_4",
            "front": "Bước ngoặt 2008",
            "back": "Người cung cấp dịch vụ không còn chỉ là ngân hàng"
          },
          {
            "id": "ftc_fc01_5",
            "front": "Regtech",
            "back": "Công nghệ giúp tuân thủ quy định: định danh khách hàng, phát hiện rửa tiền"
          },
          {
            "id": "ftc_fc01_6",
            "front": "Tài chính nhúng",
            "back": "Dịch vụ tài chính nằm ngay trong ứng dụng phi tài chính"
          },
          {
            "id": "ftc_fc01_7",
            "front": "BNPL",
            "back": "Mua trước trả sau: cửa hàng trả phí chính, khách trả thêm khi trễ hạn"
          },
          {
            "id": "ftc_fc01_8",
            "front": "Open API",
            "back": "Cổng kết nối chuẩn để bên thứ ba lấy dữ liệu được phép, khi khách đồng ý"
          },
          {
            "id": "ftc_fc01_9",
            "front": "Người dùng hoạt động",
            "back": "Người thật sự dùng dịch vụ trong kỳ, khác với người đã đăng ký"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i01_quiz",
      "moduleId": "ftc_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Tổng quan về Fintech (8 câu • 12 phút)",
      "summary": "Kiểm tra khái niệm, lịch sử, mô hình thu tiền và tài chính nhúng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "ftc_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Cách nói nào đúng nhất về fintech?",
            "options": [
              {
                "id": "a",
                "text": "Bất kỳ ứng dụng nào có trên điện thoại"
              },
              {
                "id": "b",
                "text": "Tên gọi khác của tiền mã hóa"
              },
              {
                "id": "c",
                "text": "Dùng công nghệ để làm một việc tài chính tốt hơn hoặc theo cách mới"
              },
              {
                "id": "d",
                "text": "Phần mềm kế toán dùng trong ngân hàng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Fintech rộng hơn tiền mã hóa và phải gắn với một việc tài chính như trả tiền, vay, để dành hay bảo hiểm.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "ftc_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Theo Arner, Barberis và Buckley, điều gì làm giai đoạn sau 2008 khác trước?",
            "options": [
              {
                "id": "a",
                "text": "Người cung cấp dịch vụ gồm cả công ty khởi nghiệp và công ty công nghệ"
              },
              {
                "id": "b",
                "text": "Con người lần đầu tiên biết vay tiền"
              },
              {
                "id": "c",
                "text": "Ngân hàng ngừng dùng công nghệ"
              },
              {
                "id": "d",
                "text": "Tiền giấy bị bãi bỏ trên toàn thế giới"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sản phẩm vẫn là trả tiền, vay, gửi. Cái mới là ai cung cấp.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "ftc_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao một ví điện tử có thể có nhiều giao dịch mà vẫn lỗ?",
            "options": [
              {
                "id": "a",
                "text": "Vì mọi giao dịch điện tử đều bị cấm thu phí"
              },
              {
                "id": "b",
                "text": "Vì chênh lệch giữa phí thu và phí trả rất mỏng so với chi phí cố định"
              },
              {
                "id": "c",
                "text": "Vì người dùng không bao giờ trả tiền đúng hạn"
              },
              {
                "id": "d",
                "text": "Vì ví điện tử không được phép có nhân viên"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ví Mây giữ lại 0,3% giá trị giao dịch, không đủ bù 900 triệu chi phí cố định.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "ftc_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Một ví xử lý 200 tỷ đồng mỗi tháng, thu 0,7% và trả 0,5%. Chi phí cố định là 500 triệu. Kết quả tháng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Lãi 900 triệu"
              },
              {
                "id": "b",
                "text": "Hòa vốn"
              },
              {
                "id": "c",
                "text": "Lãi 400 triệu"
              },
              {
                "id": "d",
                "text": "Lỗ 100 triệu"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "200 tỷ × 0,2% = 400 triệu; 400 − 500 = −100.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "ftc_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Bạn mua vé tàu trên ứng dụng và được mời mua bảo hiểm chuyến đi ngay ở bước thanh toán. Đây là ví dụ của khái niệm nào?",
            "options": [
              {
                "id": "a",
                "text": "Cho vay ngang hàng"
              },
              {
                "id": "b",
                "text": "Hợp đồng thông minh"
              },
              {
                "id": "c",
                "text": "Tiền kỹ thuật số của ngân hàng trung ương"
              },
              {
                "id": "d",
                "text": "Tài chính nhúng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Dịch vụ tài chính nằm trong ứng dụng không phải tài chính, phía sau vẫn là công ty bảo hiểm được cấp phép.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "ftc_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Một đơn trả góp 2 triệu đồng thu của cửa hàng 5%, chi phí vốn 20.000 đồng, vận hành 10.000 đồng, nợ mất 2%. Công ty lãi bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "100.000 đồng"
              },
              {
                "id": "b",
                "text": "70.000 đồng"
              },
              {
                "id": "c",
                "text": "30.000 đồng"
              },
              {
                "id": "d",
                "text": "Lỗ 10.000 đồng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "100.000 − 20.000 − 10.000 − 40.000 = 30.000 đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "ftc_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Đầu tư vào fintech tăng mạnh nhưng số thương vụ giảm. Cách hiểu hợp lý nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tiền tập trung vào ít công ty lớn hơn, công ty nhỏ có thể khó gọi vốn hơn"
              },
              {
                "id": "b",
                "text": "Mọi công ty khởi nghiệp đều dễ gọi vốn hơn"
              },
              {
                "id": "c",
                "text": "Số liệu chắc chắn sai vì hai con số ngược chiều"
              },
              {
                "id": "d",
                "text": "Ngân hàng đã ngừng cạnh tranh"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tổng tiền tăng, số thương vụ giảm nghĩa là mỗi thương vụ lớn hơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "ftc_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bạn tư vấn cho một tiệm trà sữa muốn \"làm fintech\". Bước đầu tiên hợp lý nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Phát hành đồng tiền riêng của tiệm"
              },
              {
                "id": "b",
                "text": "Tìm xem tiệm đang vướng ở việc nào về tiền: thu tiền, đối soát hay thiếu vốn mua nguyên liệu"
              },
              {
                "id": "c",
                "text": "Xin giấy phép ví điện tử"
              },
              {
                "id": "d",
                "text": "Tự viết ứng dụng cho vay"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bắt đầu từ việc tài chính cần giải quyết rồi mới chọn công nghệ và đối tác có giấy phép.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i02_assets",
      "moduleId": "ftc_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Tài sản số là gì theo luật Việt Nam?",
      "summary": "Ba nhóm tài sản số trong Luật Công nghiệp công nghệ số, có hiệu lực từ năm 2026.",
      "externalUrl": "https://www.youtube.com/watch?v=owA9iFTq1A4",
      "contentText": "> Câu hỏi của bài: **Kiếm hiếm trong game, điểm thưởng siêu thị, Bitcoin và số dư ngân hàng. Cái nào là tài sản số theo luật?**\n\nHọc xong bài này, bạn nêu được định nghĩa tài sản số, phân biệt ba nhóm và biết thứ gì bị loại ra *(CLO1, CLO2)*.\n\n## 1. Định nghĩa\n\nTrước năm 2026, luật Việt Nam chưa có khái niệm này, nên khi mất Bitcoin nhiều người không biết kiện ai và dựa vào đâu. **Luật Công nghiệp công nghệ số** (số 71/2025/QH15), Quốc hội thông qua ngày 14 tháng 6 năm 2025 và có hiệu lực từ ngày 1 tháng 1 năm 2026, lấp khoảng trống đó. Nói gọn: **tài sản số** là tài sản theo Bộ luật Dân sự, tồn tại dưới dạng dữ liệu số, được tạo ra, lưu giữ, chuyển giao và xác thực bằng công nghệ số trên môi trường điện tử.\n\n| Nhóm | Đặc điểm | Ví dụ dễ hình dung |\n| :--- | :--- | :--- |\n| **Tài sản ảo** trên môi trường điện tử | Dùng để trao đổi hoặc đầu tư | Vật phẩm trong trò chơi được phép mua bán |\n| **Tài sản mã hóa** | Dùng công nghệ mã hóa để xác thực khi tạo, phát hành, lưu giữ, chuyển giao | Bitcoin, token trên chuỗi khối |\n| **Tài sản số khác** | Phần còn lại | Tùy trường hợp cụ thể |\n\nLuật nói rõ thứ **bị loại ra**: chứng khoán, dạng số của tiền pháp định và các tài sản tài chính khác đã có luật riêng. Vì vậy số dư ngân hàng của bạn **không phải** tài sản số theo luật này, dù bạn chỉ nhìn thấy nó trên màn hình.\n\n## 2. Được công nhận nghĩa là gì, và không nghĩa là gì?\n\n- **Có nghĩa là:** có căn cứ để bàn về quyền sở hữu, thừa kế, tranh chấp, thuế và trách nhiệm của người cung cấp dịch vụ.\n- **Không có nghĩa là:** được dùng để trả tiền phở. Đồng Việt Nam vẫn là phương tiện thanh toán hợp pháp; tài sản số không phải là tiền pháp định.\n- **Cũng không có nghĩa là:** Nhà nước bảo đảm giá hay bồi thường khi giá giảm.\n\n> [!EXAMPLE] Ví dụ 1: Xếp bốn thứ ở đầu bài vào đúng chỗ\n> **Kiếm trong game:** có thể là tài sản ảo nếu được phép trao đổi; nếu điều khoản trò chơi cấm mua bán thì quyền của bạn rất yếu.\n>\n> **Điểm siêu thị:** thường chỉ là lời hứa giảm giá của người bán, xem điều khoản. **Bitcoin:** tài sản mã hóa. **Số dư ngân hàng:** tiền pháp định gửi tại ngân hàng, không phải tài sản số theo luật này.\n\n> [!TIP] Ba câu cần hỏi trước khi gọi thứ gì là tài sản\n> Tôi có quyền gì với nó, và ai công nhận quyền đó? Tôi có chuyển cho người khác được không? Nếu công ty phát hành đóng cửa ngày mai, tôi còn lại gì? Câu thứ ba thường làm lộ ra điều quan trọng nhất.\n\n> Nguồn: [VCCI, khung pháp lý về tài sản số, 6/2025](https://vcci.com.vn/en/news/viet-nam-chinh-thuc-co-quy-dinh-khung-phap-ly-ve-tai-san-so); [Tạp chí Luật sư Việt Nam, từ cấm đến luật hóa, 6/2025](https://lsvn.vn/khung-phap-ly-ve-tai-san-so-tien-so-tien-ma-hoa-tu-cam-den-luat-hoa-a159176.html)",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i02_chain",
      "moduleId": "ftc_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Chuỗi khối và hợp đồng thông minh",
      "summary": "Cuốn sổ chung khó sửa và thỏa thuận tự chạy, kèm giới hạn của chúng.",
      "externalUrl": "https://www.youtube.com/watch?v=PzajajQsptY",
      "contentText": "> Câu hỏi của bài: **Nếu cả lớp cùng giữ một bản sổ quỹ giống nhau, thủ quỹ có gian lận được không?**\n\nHọc xong bài này, bạn giải thích chuỗi khối bằng lời của mình, mô tả một hợp đồng thông minh và chỉ ra chỗ công nghệ này không giúp được *(CLO1, CLO3)*.\n\n## 1. Cuốn sổ chung\n\n**Chuỗi khối** là cuốn sổ ghi giao dịch được nhiều máy tính cùng giữ. Giao dịch được gom thành **khối**. Mỗi khối mang một \"dấu vân tay\" (mã băm) tính từ nội dung của nó và **dấu vân tay của khối trước**. Sửa một chữ trong khối cũ thì dấu vân tay đổi, khối sau không khớp nữa, và cả lớp nhìn thấy.\n\n| Đặc điểm | Lợi | Giá phải trả |\n| :--- | :--- | :--- |\n| Nhiều bản sao | Không có một điểm hỏng duy nhất | Chậm và tốn hơn một cơ sở dữ liệu thường |\n| Khó sửa | Tin được lịch sử | Chuyển nhầm thì không ai bấm \"hoàn tác\" |\n| Ai cũng xem được (chuỗi công khai) | Minh bạch | Khó giữ kín bí mật kinh doanh |\n\n## 2. Hợp đồng thông minh\n\n**Hợp đồng thông minh** là đoạn chương trình đặt trên chuỗi khối, tự thực hiện khi điều kiện được thỏa. Nó giống máy bán nước tự động hơn là giống một luật sư: bỏ đủ tiền, bấm nút, lon nước rơi ra. Máy không hỏi bạn có khát thật không.\n\n> [!EXAMPLE] Ví dụ 2: Bán xe đạp cũ cho người lạ\n> **Khó khăn:** người bán sợ giao xe rồi không nhận được tiền, người mua sợ trả tiền rồi không có xe.\n>\n> **Hợp đồng:** (1) người mua khóa 2 triệu đồng tiền thử nghiệm vào hợp đồng; (2) nếu trong 3 ngày người mua bấm \"đã nhận\", tiền chuyển cho người bán; (3) quá 3 ngày không bấm, tiền trở về người mua.\n>\n> **Lỗ hổng:** người mua nhận xe rồi im lặng ba ngày thì vừa có xe vừa lấy lại tiền. Chương trình chạy đúng, nhưng **luật chơi viết sai**.\n\nĐó là bài học lớn nhất về hợp đồng thông minh: nó loại bỏ nhu cầu tin người thực hiện, nhưng không loại bỏ nhu cầu viết đúng điều kiện và có người phân xử. Nó cũng không tự biết chuyện ngoài đời. Muốn biết xe đã giao hay chưa, hợp đồng phải nhờ một nguồn tin bên ngoài, gọi là **oracle**, và nguồn tin ấy lại cần được tin.\n\n> [!WARNING] Lỗi hay gặp: Dùng chuỗi khối cho việc một bảng tính làm được\n> Trước khi chọn chuỗi khối, hãy hỏi: có nhiều bên cùng ghi không? Các bên có thiếu tin nhau không? Có thật sự không tìm được một bên trung gian đáng tin không? Nếu một trong ba câu trả lời là \"không\", cơ sở dữ liệu thường sẽ rẻ và nhanh hơn. Ví Mây ghi giao dịch của chính mình, nên không cần chuỗi khối.\n\n> Nguồn: Kiến thức chung về chuỗi khối; xem thêm khóa Công nghệ Blockchain (079782) trên hệ thống để thực hành trên mạng thử nghiệm.",
      "config": {},
      "estimatedMinutes": 38,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i02_four",
      "moduleId": "ftc_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Bốn loại \"tiền trên màn hình\"",
      "summary": "Tiền điện tử, tiền số của ngân hàng trung ương, tiền mã hóa và tiền ảo khác nhau ở người đứng sau.",
      "externalUrl": "https://www.youtube.com/watch?v=5qdUZx9Al2M",
      "contentText": "> Câu hỏi của bài: **Số dư trong ví điện tử, USDT và đồng nhân dân tệ số đều là con số trên màn hình. Khi có chuyện, bạn gõ cửa ai?**\n\nHọc xong bài này, bạn phân biệt bốn khái niệm bằng câu hỏi \"ai nợ bạn?\" và dùng đúng từ khi viết *(CLO1, CLO3)*.\n\n## 1. Một câu hỏi gỡ được mọi nhầm lẫn\n\nĐề cương dùng bốn từ: tiền số, tiền điện tử, tiền ảo, tiền mật mã. Báo chí dùng lẫn lộn, nên đừng cố học thuộc tên. Hãy hỏi: **ai nợ tôi số tiền này?**\n\n| Loại | Ai nợ bạn? | Ví dụ | Giá có dao động? |\n| :--- | :--- | :--- | :--- |\n| **Tiền điện tử** (e-money) | Ngân hàng hoặc công ty ví được cấp phép, đã nhận tiền thật của bạn | Số dư ví điện tử, thẻ trả trước | Không, 1 đồng là 1 đồng |\n| **Tiền số của ngân hàng trung ương** (CBDC) | Ngân hàng trung ương | Nhân dân tệ số | Không |\n| **Tiền mã hóa** không có bảo chứng | Không ai | Bitcoin | Có, rất mạnh |\n| **Stablecoin** | Công ty phát hành hứa đổi lại 1 đồng tiền thật | USDT, USDC | Ít, nhưng có thể vỡ nếu dự trữ thiếu |\n| **Tiền ảo** trong một cộng đồng | Chỉ công ty chủ trò chơi, theo điều khoản của họ | Xu trong trò chơi | Do công ty quyết định |\n\nỞ Việt Nam, **tiền điện tử** có nghĩa pháp lý hẹp: Nghị định 52/2024 định nghĩa đó là giá trị tiền đồng lưu trữ trên phương tiện điện tử, trên cơ sở khách trả trước cho ngân hàng hoặc công ty ví. Gọi Bitcoin là \"tiền điện tử\" là dùng sai từ, và trong hợp đồng, dùng sai từ có thể rất đắt.\n\n> [!EXAMPLE] Ví dụ 3: Công ty đóng cửa, bạn còn gì?\n> **Ngân hàng:** tiền gửi bằng đồng của cá nhân được bảo hiểm tiền gửi, tối đa 350 triệu đồng một người tại một tổ chức, áp dụng từ 13 tháng 7 năm 2026.\n>\n> **Công ty ví:** tiền của bạn phải được đối ứng bằng tài khoản đảm bảo mở tại ngân hàng; không nên giả định rằng số dư ví được bảo hiểm như tiền gửi.\n>\n> **Công ty phát hành stablecoin:** bạn trông vào khoản dự trữ và luật của nước họ. **Bitcoin:** không có công ty nào để đóng cửa, cũng không có ai để đòi.\n\n> Nguồn: [Đầu tư Chứng khoán, hạn mức bảo hiểm tiền gửi, 12/2026](https://www.tinnhanhchungkhoan.vn/han-muc-bao-hiem-tien-gui-350-trieu-dong-nguoi-gui-tien-duoc-bao-ve-nhu-the-nao-post402415.html); [ACAC, tài khoản đảm bảo theo Nghị định 436/2026](https://acac.vn/nghi-dinh-436-2026-nd-cp-ve-thanh-toan-khong-dung-tien-mat/)",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i02_price",
      "moduleId": "ftc_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.4: Vì sao giá lên xuống, và rủi ro nằm ở đâu?",
      "summary": "Cung cầu, thanh khoản, niềm tin và các phép tính giúp bạn không bị đánh lừa.",
      "externalUrl": "https://www.youtube.com/watch?v=B-3KWZKENFI",
      "contentText": "> Câu hỏi của bài: **Một token có \"vốn hóa\" 200 triệu USD. Có phải ai đó đã bỏ vào 200 triệu USD?**\n\nHọc xong bài này, bạn kể các yếu tố ảnh hưởng tới giá và tính được ba con số thường bị dùng để gây ảo tưởng *(CLO1, CLO3)*.\n\nBài này giải thích rủi ro để bạn hiểu thị trường, **không phải lời khuyên mua hay bán**.\n\n## 1. Năm yếu tố\n\n- **Cung:** tổng số phát hành, tốc độ mở khóa cho người sáng lập và nhà đầu tư sớm.\n- **Cầu:** số người thật sự cần dùng, hay chỉ mua vì nghĩ sẽ có người mua cao hơn.\n- **Thanh khoản:** bán một lượng lớn thì giá rơi bao nhiêu.\n- **Tin tức và luật:** một quyết định cấm hoặc cấp phép có thể đổi giá trong vài phút.\n- **Niềm tin vào nơi giữ hộ:** sàn FTX sụp đổ tháng 11 năm 2022 vì tiền của khách bị dùng sai mục đích, dù chuỗi khối vẫn chạy bình thường.\n\n## 2. Ba phép tính nên thuộc\n\n> [!EXAMPLE] Ví dụ 4: Vốn hóa, giảm giá và thanh khoản\n> **Vốn hóa:** token giá 2 USD, tổng 100 triệu, mới lưu hành 10 triệu. Vốn hóa lưu hành là 20 triệu USD; con số 200 triệu USD là nhân với cả phần chưa bán được.\n>\n> **Giảm rồi tăng:** giảm 50% rồi tăng 50% không về chỗ cũ: 100 xuống 50, rồi lên 75. Muốn về 100 phải tăng 100%.\n>\n> **Thanh khoản:** một bể tự động có 10.000 token và 20.000 USD, tích hai số luôn giữ nguyên. Bán 1.000 token: bể còn 20.000 × 10.000 ÷ 11.000 ≈ 18.182 USD. Bạn nhận khoảng 1.818 USD chứ không phải 2.000, hụt 9,1%.\n\nVậy vốn hóa 200 triệu USD không phải là tiền ai đã bỏ vào. Đó là **giá lần giao dịch cuối nhân với số lượng**. Nếu mọi người cùng bán, không ai nhận được mức giá ấy.\n\n> [!WARNING] Dấu hiệu lừa đảo phổ biến\n> Cam kết lãi cố định mỗi ngày. Thưởng tiền khi rủ thêm người. Rút được khoản nhỏ lúc đầu nhưng khoản lớn thì bị đòi \"đóng thuế trước\". Người quen trên mạng chưa từng gặp mặt. Yêu cầu đưa cụm từ khôi phục của ví. Chỉ cần một dấu hiệu, hãy dừng lại và báo cho người thân.\n\n> Nguồn: Ba phép tính do ban biên tập tự đặt số. Mốc FTX tháng 11/2022: kiến thức chung, xem video của bài.",
      "config": {},
      "estimatedMinutes": 38,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i02_world",
      "moduleId": "ftc_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.5: Thế giới quản lý tài sản số thế nào?",
      "summary": "Bốn mô hình: cấm, cấp phép, chỉ siết stablecoin, và nhà nước tự phát hành.",
      "externalUrl": "https://www.youtube.com/watch?v=oCk1dtMGNgs",
      "contentText": "> Câu hỏi của bài: **Nếu bạn là bộ trưởng tài chính, bạn cấm, cấp phép hay tự phát hành?**\n\nHọc xong bài này, bạn so sánh bốn mô hình quản lý và nêu cái giá của từng lựa chọn *(CLO2, CLO3)*.\n\n| Mô hình | Nơi áp dụng | Được gì? | Giá phải trả |\n| :--- | :--- | :--- | :--- |\n| **Cấm giao dịch** | Trung Quốc đại lục, từ 2021 | Chặn dòng vốn và đầu cơ trong nước | Hoạt động chạy ra nước ngoài hoặc đi ngầm |\n| **Cấp phép toàn diện** | Liên minh châu Âu, quy định MiCA | Một giấy phép dùng cho cả khối, người dùng có nơi khiếu nại | Chi phí tuân thủ cao, công ty nhỏ rời đi |\n| **Siết stablecoin trước** | Mỹ (Đạo luật GENIUS), Hồng Kông | Bảo vệ phần giống tiền nhất | Phần còn lại vẫn mơ hồ |\n| **Nhà nước tự phát hành** | Bahamas, Jamaica, Nigeria; Trung Quốc thử nghiệm lớn | Giữ vai trò của tiền nhà nước | Lo về riêng tư, ít người dùng nếu ví đã tốt |\n\n## Bốn điều đáng chú ý trong năm 2026\n\n1. **CBDC:** Hội đồng Đại Tây Dương đếm 146 nước và khối tiền tệ đang tìm hiểu, nhưng chỉ ba nơi đã phát hành đầy đủ cho người dân. Tìm hiểu thì dễ, khiến người dân đổi thói quen thì khó.\n2. **Trung Quốc:** đến cuối năm 2025, nhân dân tệ số đã xử lý tổng cộng 16,7 nghìn tỷ nhân dân tệ; từ đầu năm 2026, số dư trong ví của ngân hàng thương mại được trả lãi và có bảo hiểm tiền gửi.\n3. **Châu Âu:** thời gian chuyển tiếp của MiCA kết thúc ngày 1 tháng 7 năm 2026. Về đồng euro số, các nhà đàm phán đạt thỏa thuận tạm thời ngày 10 tháng 12 năm 2026, còn chờ phê chuẩn chính thức.\n4. **Hồng Kông:** cấp hai giấy phép phát hành stablecoin đầu tiên ngày 10 tháng 4 năm 2026. **Mỹ:** Đạo luật GENIUS bắt đầu áp dụng ngày 18 tháng 1 năm 2027, và một luật khác cấm Cục Dự trữ Liên bang phát hành CBDC đến hết năm 2030.\n\n> [!TIP] Đọc luật nước ngoài đúng cách\n> Đừng hỏi \"nước nào đúng\". Hãy hỏi ba điều: họ sợ điều gì nhất, họ có cơ quan giám sát đủ mạnh không, và người dân của họ đã có dịch vụ thanh toán tốt chưa. Một nước nhỏ thiếu ngân hàng và một nước đã có QR miễn phí sẽ chọn khác nhau, và cả hai đều có thể hợp lý.\n\n> Nguồn: [CoinGeek dẫn Hội đồng Đại Tây Dương, CBDC năm 2026 (tiếng Anh)](https://coingeek.com/cbdc-tracker-2026-retail-stalls-wholesale-advances/); [FinTech Weekly, các luật châu Âu và Mỹ, 10/2026 (tiếng Anh)](https://www.fintechweekly.com/magazine/articles/psd3-fida-clarity-ai-act-fintech-regulation-waiting-room-2026); [WalletConnect, stablecoin châu Á, 12/2026 (tiếng Anh)](https://walletconnect.com/blog/stablecoin-regulation-in-apac-2026-hong-kong-singapore-japan-and-australia)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i02_vietnam",
      "moduleId": "ftc_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.6: Việt Nam thí điểm thị trường tài sản mã hóa",
      "summary": "Điều kiện, tiến độ cấp phép, xử phạt và thuế tính đến cuối tháng 12 năm 2026.",
      "externalUrl": "https://www.youtube.com/watch?v=9GlLc7gHhH0",
      "contentText": "> Câu hỏi của bài: **Anh họ bạn giao dịch trên một sàn nước ngoài và hỏi: \"Anh có phạm luật không?\" Bạn trả lời sao?**\n\nHọc xong bài này, bạn trình bày khung thí điểm của Việt Nam, đọc được mốc thời gian có điều kiện và tính thuế chuyển nhượng *(CLO2, CLO3, CLO5)*.\n\n## 1. Khung thí điểm\n\n**Nghị quyết 05/2025/NQ-CP** ngày 9 tháng 9 năm 2025 cho thí điểm thị trường tài sản mã hóa trong 5 năm. Những điểm chính:\n\n| Nội dung | Quy định |\n| :--- | :--- |\n| Vốn điều lệ của công ty mở sàn | Tối thiểu 10.000 tỷ đồng |\n| Đồng tiền giao dịch | Đồng Việt Nam |\n| Phát hành mới | Phải dựa trên tài sản thật, không phải chứng khoán hay tiền pháp định; chỉ chào bán cho nhà đầu tư nước ngoài |\n| Nhà đầu tư trong nước | Sáu tháng sau khi tổ chức đầu tiên được cấp phép, phải giao dịch qua đơn vị được phép |\n\n**Tiến độ:** đến giữa tháng 12 năm 2026, năm doanh nghiệp đã qua vòng đánh giá đầu và được đồng ý về nguyên tắc, nhưng chưa có sàn nào được công bố cấp phép. Họ còn phải góp đủ vốn và được xác nhận an toàn hệ thống thông tin cấp độ 4.\n\n## 2. Mốc thời gian có điều kiện\n\nCâu \"sáu tháng sau khi **tổ chức đầu tiên được cấp phép**\" là một mốc chưa có ngày cụ thể. Nghị định 284/2026 quy định phạt tiền, trong đó nhà đầu tư trong nước giao dịch ngoài đơn vị được phép bị phạt 30 đến 50 triệu đồng, và có hiệu lực từ ngày 1 tháng 9 năm 2026. Muốn biết quy định này đã áp dụng cho một người hay chưa, phải xem sàn đầu tiên được cấp phép ngày nào.\n\n> [!EXAMPLE] Ví dụ 5: Trả lời anh họ, và tính thuế\n> **Trả lời:** \"Giữ tài sản mã hóa không bị cấm. Nhưng thời hạn chuyển sang sàn được cấp phép bắt đầu tính từ ngày sàn đầu tiên có giấy phép. Anh theo dõi thông báo của Bộ Tài chính, và trong lúc đó sàn nước ngoài gặp sự cố thì anh rất khó đòi quyền lợi ở Việt Nam.\"\n>\n> **Thuế:** theo Thông tư 32/2026 của Bộ Tài chính, cá nhân chuyển nhượng nộp 0,1% giá trị mỗi lần. Bán 50 triệu đồng thì thuế là 50.000 đồng, **kể cả khi bán lỗ**, vì thuế tính trên doanh thu chứ không tính trên lãi.\n\n> [!TIP] Góc nhìn Việt Nam: Đọc tin thị trường này sao cho đúng\n> Hãy phân biệt bốn nấc: \"đề xuất\", \"đồng ý về nguyên tắc\", \"được cấp phép\" và \"đã hoạt động\". Nhiều tiêu đề nhảy từ nấc hai lên nấc bốn. Vì tình hình thay đổi nhanh, hãy ghi ngày bạn tra cứu ngay cạnh thông tin khi viết tiểu luận.\n\n> Nguồn: [CafeF, định hình thị trường tài sản mã hóa, 8/2026](https://cafef.vn/dinh-hinh-thi-truong-tai-san-ma-hoa-viet-nam-an-toan-kenh-dan-von-moi-18826081009065878.chn); [Dân Việt, các sàn trước giờ cấp phép, 12/2026](https://danviet.vn/san-tai-san-ma-hoa-viet-truoc-phep-thu-lon-von-manh-lieu-da-du-d1484123.html); [LuatVietnam, Thông tư 32/2026 về thuế](https://luatvietnam.vn/thue/thong-tu-32-2026-tt-btc-huong-dan-thue-gtgt-thue-tndn-thue-tncn-cho-tai-san-ma-hoa-430176-d1.html)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Với mỗi thứ sau, trả lời \"ai nợ tôi?\": tiền trong thẻ xe buýt trả trước; USDC; tiền gửi tiết kiệm; xu trong trò chơi.\n2. Một bể có 5.000 token và 15.000 USD. Bạn bán 1.000 token thì nhận khoảng bao nhiêu USD? Hụt bao nhiêu phần trăm so với giá niêm yết?\n3. Sửa lỗ hổng trong hợp đồng bán xe đạp ở Ví dụ 2.\n4. Thảo luận nhóm: Việt Nam nên chọn mô hình nào trong bốn mô hình ở Bài 2.5? Nêu một lý do và một cái giá.\n\n*Đáp án: 1. Đơn vị phát hành thẻ; công ty phát hành USDC; ngân hàng; công ty trò chơi, theo điều khoản của họ. 2. 15.000 − 12.500 = 2.500 USD, trong khi giá niêm yết là 3 USD × 1.000 = 3.000 USD, hụt 16,7%. 3. Một cách: quá hạn mà có bằng chứng giao hàng thì chuyển cho người phân xử do hai bên chọn trước. 4. Bài mở.*",
      "config": {},
      "estimatedMinutes": 38,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i02_fc",
      "moduleId": "ftc_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Tài sản số (10 thẻ)",
      "summary": "Khái niệm, công nghệ, rủi ro và luật.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ftc_fc02_1",
            "front": "Tài sản số (Luật 71/2025)",
            "back": "Tài sản theo Bộ luật Dân sự, tồn tại dạng dữ liệu số, được tạo, lưu, chuyển, xác thực bằng công nghệ số"
          },
          {
            "id": "ftc_fc02_2",
            "front": "Ba nhóm tài sản số",
            "back": "Tài sản ảo, tài sản mã hóa, tài sản số khác"
          },
          {
            "id": "ftc_fc02_3",
            "front": "Mã băm",
            "back": "Dấu vân tay của dữ liệu: đổi một chữ là đổi cả mã"
          },
          {
            "id": "ftc_fc02_4",
            "front": "Hợp đồng thông minh",
            "back": "Chương trình trên chuỗi khối tự chạy khi đủ điều kiện"
          },
          {
            "id": "ftc_fc02_5",
            "front": "Oracle",
            "back": "Nguồn đưa dữ liệu ngoài đời vào chuỗi khối, và cũng cần được tin"
          },
          {
            "id": "ftc_fc02_6",
            "front": "Tiền điện tử (Nghị định 52/2024)",
            "back": "Giá trị tiền đồng trả trước, lưu trên phương tiện điện tử của ngân hàng hoặc công ty ví"
          },
          {
            "id": "ftc_fc02_7",
            "front": "CBDC",
            "back": "Tiền số do ngân hàng trung ương phát hành và chịu trách nhiệm"
          },
          {
            "id": "ftc_fc02_8",
            "front": "Stablecoin",
            "back": "Tài sản mã hóa hứa giữ giá theo một đồng tiền nhờ dự trữ"
          },
          {
            "id": "ftc_fc02_9",
            "front": "Vốn hóa lưu hành",
            "back": "Giá nhân số token đang lưu hành, không phải tiền đã được bỏ vào"
          },
          {
            "id": "ftc_fc02_10",
            "front": "MiCA",
            "back": "Quy định cấp phép tài sản mã hóa của Liên minh châu Âu, hết chuyển tiếp ngày 1 tháng 7 năm 2026"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i02_quiz",
      "moduleId": "ftc_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Tài sản kỹ thuật số (8 câu • 14 phút)",
      "summary": "Kiểm tra định nghĩa, công nghệ, rủi ro và khung quản lý.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "ftc_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Theo Luật Công nghiệp công nghệ số, thứ nào KHÔNG phải là tài sản số?",
            "options": [
              {
                "id": "a",
                "text": "Bitcoin"
              },
              {
                "id": "b",
                "text": "Token dựa trên một tòa nhà"
              },
              {
                "id": "c",
                "text": "Tiền gửi bằng đồng Việt Nam tại ngân hàng"
              },
              {
                "id": "d",
                "text": "Vật phẩm trò chơi được phép trao đổi"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Dạng số của tiền pháp định bị loại khỏi khái niệm tài sản số.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "ftc_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao sửa một giao dịch cũ trên chuỗi khối rất khó?",
            "options": [
              {
                "id": "a",
                "text": "Vì dấu vân tay của khối đổi, các khối sau không còn khớp và nhiều máy giữ bản sao sẽ thấy"
              },
              {
                "id": "b",
                "text": "Vì chuỗi khối được cất trong két của ngân hàng"
              },
              {
                "id": "c",
                "text": "Vì luật quốc tế cấm sửa dữ liệu"
              },
              {
                "id": "d",
                "text": "Vì mỗi khối chỉ mở được một lần trong năm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mỗi khối chứa mã băm của khối trước nên mọi thay đổi đều lộ ra.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "ftc_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Hợp đồng thông minh KHÔNG giải quyết được vấn đề nào sau đây?",
            "options": [
              {
                "id": "a",
                "text": "Tự chuyển tiền khi đủ điều kiện đã viết"
              },
              {
                "id": "b",
                "text": "Biết chắc món hàng ngoài đời có đúng như mô tả hay không"
              },
              {
                "id": "c",
                "text": "Cho hai bên cùng xem một quy tắc"
              },
              {
                "id": "d",
                "text": "Khóa tiền đến một thời điểm"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hợp đồng chỉ biết dữ liệu được đưa vào. Chuyện ngoài đời cần một nguồn tin đáng tin hoặc người phân xử.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "ftc_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Cách gọi nào đúng theo pháp luật Việt Nam cho số dư trong ví điện tử?",
            "options": [
              {
                "id": "a",
                "text": "Tiền mã hóa"
              },
              {
                "id": "b",
                "text": "Stablecoin"
              },
              {
                "id": "c",
                "text": "Tiền số của ngân hàng trung ương"
              },
              {
                "id": "d",
                "text": "Tiền điện tử"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đó là giá trị tiền đồng khách đã trả trước cho công ty ví được cấp phép.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "ftc_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Token giá 5 USD, đang lưu hành 4 triệu, tổng phát hành 50 triệu. Vốn hóa lưu hành là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "250 triệu USD"
              },
              {
                "id": "b",
                "text": "54 triệu USD"
              },
              {
                "id": "c",
                "text": "10 triệu USD"
              },
              {
                "id": "d",
                "text": "20 triệu USD"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "5 × 4 triệu = 20 triệu USD. Con số 250 triệu tính cả token chưa lưu hành.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "ftc_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Một người bạn khoe kiếm được \"lãi 1% mỗi ngày, rút lúc nào cũng được\" và rủ bạn tham gia để nhận thưởng. Bạn làm gì trước tiên?",
            "options": [
              {
                "id": "a",
                "text": "Nạp thử một khoản nhỏ, rút được thì nạp nhiều hơn"
              },
              {
                "id": "b",
                "text": "Vay tiền để vào sớm vì cơ hội có hạn"
              },
              {
                "id": "c",
                "text": "Không nạp tiền, giải thích cho bạn các dấu hiệu lừa đảo và khuyên dừng rủ thêm người"
              },
              {
                "id": "d",
                "text": "Chờ thêm mười người vào rồi mới tham gia"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lãi cố định cao kèm thưởng mời người là dấu hiệu lừa đảo. Rút được khoản nhỏ là mồi nhử.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "ftc_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao có 146 nước tìm hiểu CBDC mà mới có ba nơi phát hành đầy đủ cho người dân?",
            "options": [
              {
                "id": "a",
                "text": "Vì lợi ích chưa rõ khi người dân đã có dịch vụ thanh toán tốt, và còn lo về riêng tư, ngân hàng"
              },
              {
                "id": "b",
                "text": "Vì máy tính hiện nay chưa làm được"
              },
              {
                "id": "c",
                "text": "Vì luật quốc tế chỉ cho ba nước làm"
              },
              {
                "id": "d",
                "text": "Vì CBDC phải dùng Bitcoin làm dự trữ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khó khăn chính là nhu cầu và chính sách, không phải kỹ thuật.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "ftc_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Báo đưa tin: \"Doanh nghiệp X được đồng ý về nguyên tắc lập sàn tài sản mã hóa.\" Bạn viết câu nào vào tiểu luận?",
            "options": [
              {
                "id": "a",
                "text": "Doanh nghiệp X đã mở sàn hợp pháp đầu tiên của Việt Nam"
              },
              {
                "id": "b",
                "text": "Tính đến ngày tra cứu, X mới được đồng ý về nguyên tắc và chưa được công bố cấp phép"
              },
              {
                "id": "c",
                "text": "Mọi người phải chuyển tài sản sang sàn X ngay"
              },
              {
                "id": "d",
                "text": "Bộ Tài chính bảo đảm giá tài sản trên sàn X"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đồng ý về nguyên tắc chưa phải là cấp phép. Hãy ghi rõ nấc và ngày tra cứu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i02_discuss",
      "moduleId": "ftc_m02",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, nhóm: Quản lý tài sản số theo hướng nào?",
      "summary": "Tuần 2: thảo luận theo vai, tóm tắt một trang, chấm theo rubric thảo luận của đề cương.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để gợi ý câu hỏi phản biện, sắp xếp ý và kiểm tra chính tả. Điều luật, số liệu và kết luận phải do nhóm tìm trong nguồn và kiểm tra. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 6 người, tuần 2. Đề tài **Việt Nam nên quản lý tài sản số theo hướng nào?** Nhóm bốc thăm một vai: người dùng, công ty fintech, ngân hàng, cơ quan quản lý *(CLO1, CLO2, CLO3, CLO4, CLO5)*:\n\n1. **Đọc nền:** Bài 2.5 và 2.6, thêm ít nhất hai nguồn, trong đó có một văn bản pháp luật. Ghi ngày truy cập.\n2. **Viết ba lợi ích và ba lo ngại** từ góc nhìn của vai mình.\n3. **Chọn một hướng:** mở rộng, giữ thí điểm như hiện nay, hoặc siết chặt. Nêu hai điều kiện để hướng ấy hoạt động.\n4. **Thảo luận trên lớp:** mỗi nhóm trình bày 4 phút, sau đó đặt một câu hỏi cho nhóm mang vai khác.\n5. **Chốt lại:** sau thảo luận, ghi một điều nhóm đã đổi ý và vì sao. Nếu không đổi, nêu lập luận mạnh nhất của phía kia.\n\n**Sản phẩm:** một trang tóm tắt và bảng phân công. Một thành viên nộp thay nhóm. Không ai cần mở tài khoản hay mua tài sản mã hóa để làm bài này.\n\n> [!TIP] Nói từ vai, không nói từ sở thích\n> Bắt đầu câu bằng \"Là một ngân hàng, điều chúng tôi sợ nhất là...\". Khi đã nhập vai, nhóm dễ tìm ra lập luận mà mình vốn không đồng ý.\n\n> [!WARNING] Biến buổi thảo luận thành lời khuyên đầu tư\n> Bài này bàn về **cách quản lý**, không bàn đồng nào sẽ tăng giá. Câu nói khuyên mua hoặc bán một tài sản cụ thể sẽ không được tính là đóng góp.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Thái độ tham gia (CLO5)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Tích cực, đúng giờ, tôn trọng vai khác, phân công rõ."
          },
          {
            "criterion": "Kỹ năng thảo luận (CLO4)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Trình bày rõ trong 4 phút, lắng nghe, hỏi và trả lời bằng dẫn chứng; ai cũng được nói."
          },
          {
            "criterion": "Chất lượng đóng góp ý kiến (CLO1, CLO2, CLO3)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Ba lợi ích, ba lo ngại, dẫn đúng văn bản còn hiệu lực, nêu điều kiện để hướng đã chọn hoạt động."
          }
        ]
      },
      "estimatedMinutes": 120,
      "sortOrder": 8
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i03_bigdata",
      "moduleId": "ftc_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Dữ liệu lớn trong tài chính",
      "summary": "Dữ liệu đến từ đâu, học máy là gì và vì sao nhiều dữ liệu chưa chắc tốt.",
      "externalUrl": "https://www.youtube.com/watch?v=m-xZDnF-REc",
      "contentText": "> Câu hỏi của bài: **Ngân hàng biết gì về bạn mà chính bạn đã quên?**\n\nHọc xong bài này, bạn kể được bốn chữ V của dữ liệu lớn, phân biệt ba kiểu học máy và nhận ra dữ liệu bị lệch *(CLO1, CLO3)*.\n\n## 1. Dữ liệu lớn không chỉ là \"nhiều\"\n\nSao kê ngân hàng kể một câu chuyện: bạn đi học tuyến xe nào, nhận lương ngày mấy, tháng nào túng tiền. Khi gom hàng triệu câu chuyện như vậy, tổ chức tài chính có **dữ liệu lớn**. Người ta mô tả nó bằng bốn chữ V:\n\n| Chữ V | Nghĩa | Ở Ví Mây |\n| :--- | :--- | :--- |\n| Volume | Khối lượng | 800.000 giao dịch mỗi tháng |\n| Velocity | Tốc độ | Phải quyết định chặn hay cho qua trong chưa đầy một giây |\n| Variety | Đa dạng | Số tiền, vị trí, loại máy, ảnh giấy tờ, tin nhắn hỗ trợ |\n| Veracity | Độ tin cậy | Một người đăng ký ba số điện thoại; nghề nghiệp khai bừa |\n\nChữ V thứ tư quan trọng nhất và ít được khoe nhất. Trung tâm Thông tin tín dụng Quốc gia (CIC) từng phải đối chiếu khoảng 57 triệu hồ sơ và làm sạch khoảng 44,5 triệu hồ sơ khách hàng. Trước khi nói chuyện AI, người ta phải dọn dữ liệu.\n\n## 2. Học máy là gì?\n\nLập trình thường: con người viết luật, máy làm theo. **Học máy**: con người đưa ví dụ, máy tự tìm quy luật.\n\n- **Có giám sát:** ví dụ đã có đáp án. \"Đây là 10.000 khoản vay cũ và kết quả trả nợ. Khoản mới này sẽ ra sao?\"\n- **Không giám sát:** không có đáp án, máy chỉ gom những thứ giống nhau. \"Khách hàng của tôi có mấy kiểu?\"\n- **Tăng cường:** máy thử, nhận thưởng hoặc phạt, rồi điều chỉnh. \"Gửi nhắc nợ lúc mấy giờ thì khách trả sớm nhất?\"\n\n> [!EXAMPLE] Ví dụ 1: Mô hình học đúng bài học sai\n> **Tình huống:** Ví Mây dạy máy dự đoán ai sẽ rời đi. Mô hình rất chính xác, và yếu tố mạnh nhất là \"đã gọi tổng đài để đóng ví\".\n>\n> **Vấn đề:** lúc khách đã gọi để đóng ví thì dự đoán còn ích gì? Đó là **rò rỉ dữ liệu**: mô hình nhìn thấy thông tin chỉ có sau khi việc đã xảy ra.\n>\n> **Rút ra:** với mỗi cột dữ liệu, hãy hỏi: \"Vào lúc phải quyết định, tôi đã biết điều này chưa?\"\n\n> [!TIP] Dữ liệu cá nhân có chủ\n> Từ ngày 1 tháng 1 năm 2026, Luật Bảo vệ dữ liệu cá nhân (số 91/2025/QH15) có hiệu lực. Nguyên tắc dễ nhớ cho người làm dữ liệu: chỉ lấy thứ cần cho mục đích đã nói, xin đồng ý rõ ràng, và xóa khi hết mục đích. Trong bài tập, hãy dùng dữ liệu giả lập hoặc đã ẩn danh.\n\n> Nguồn: [VietnamPlus, Ngân hàng Nhà nước đẩy mạnh thanh toán số, 4/2026](https://www.vietnamplus.vn/ngan-hang-nha-nuoc-day-manh-thanh-toan-so-siet-an-toan-va-chong-gian-lan-post1102334.vnp). Các con số của Ví Mây là hư cấu.",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i03_rfm",
      "moduleId": "ftc_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Phân khúc khách hàng bằng RFM",
      "summary": "Ba con số đơn giản giúp chăm đúng khách, kèm bảng dữ liệu tự chấm.",
      "externalUrl": "https://www.youtube.com/watch?v=Slc9N0cJUps",
      "contentText": "> Câu hỏi của bài: **Có 100 triệu đồng khuyến mãi. Chia đều cho 80.000 người hay dồn cho một nhóm?**\n\nHọc xong bài này, bạn chấm điểm RFM cho một nhóm khách, đặt tên phân khúc và chọn hành động phù hợp *(CLO3, CLO4)*.\n\nChia đều thì mỗi người được 1.250 đồng, không ai nhận ra. Muốn dồn tiền thì phải biết khách nào khác khách nào. **RFM** dùng ba con số có sẵn trong mọi sổ bán hàng:\n\n- **R** (Recency): lần gần nhất cách đây bao lâu. Càng gần càng tốt.\n- **F** (Frequency): bao nhiêu lần trong kỳ. Càng nhiều càng tốt.\n- **M** (Monetary): tổng số tiền. Càng cao càng tốt.\n\n## Sáu khách của Ví Mây trong ba tháng\n\nQuy tắc chấm: **R** được 3 điểm nếu trong 7 ngày, 2 điểm nếu 8 đến 30 ngày, 1 điểm nếu hơn 30 ngày. **F** được 3 điểm nếu từ 20 lần, 2 điểm nếu 8 đến 19 lần, 1 điểm nếu ít hơn. **M** được 3 điểm nếu từ 5 triệu, 2 điểm nếu 1 đến dưới 5 triệu, 1 điểm nếu ít hơn.\n\n| Khách | Ngày từ lần cuối | Số lần | Triệu đồng | RFM | Phân khúc |\n| :--- | ---: | ---: | ---: | :---: | :--- |\n| An | 2 | 35 | 6,2 | 3-3-3 | Khách ruột |\n| Bình | 5 | 9 | 0,9 | 3-2-1 | Đang lớn |\n| Chi | 48 | 26 | 8,4 | 1-3-3 | Sắp mất |\n| Dũng | 60 | 2 | 0,2 | 1-1-1 | Đã nguội |\n| Hạnh | 6 | 1 | 0,3 | 3-1-1 | Mới đến |\n| Khoa | 20 | 12 | 2,5 | 2-2-2 | Đều đặn |\n\n> [!EXAMPLE] Ví dụ 2: Gọi cho ai trước?\n> **Nếu chỉ nhìn doanh số:** Chi đứng đầu với 8,4 triệu, có vẻ yên tâm.\n>\n> **Nhìn cả RFM:** Chi đã 48 ngày không quay lại trong khi trước đó dùng rất đều. Đây là người đáng gọi nhất: từng gắn bó, giá trị cao và đang rời đi.\n>\n> **Hành động:** Chi được gọi hỏi thăm, không tặng tiền ngay vì có thể khách gặp lỗi kỹ thuật. Hạnh được hướng dẫn lần dùng thứ hai. An được cảm ơn, không cần giảm giá. Dũng để sau cùng.\n\nRFM là cách phân khúc bằng luật do người đặt. Khi có nhiều cột hơn, ta có thể dùng học máy không giám sát (như k-means) để máy tự gom nhóm. Nhưng dù dùng cách nào, câu hỏi cuối vẫn là: **ta làm gì khác đi với mỗi nhóm?** Nếu mọi nhóm nhận cùng một tin nhắn, việc phân khúc là vô ích.\n\n> Nguồn: Dữ liệu sáu khách do ban biên tập tự đặt. Cách chấm RFM: kiến thức chung trong tiếp thị; xem video của bài để làm trên Excel.",
      "config": {},
      "estimatedMinutes": 38,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i03_fraud",
      "moduleId": "ftc_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Bắt gian lận và cái giá của báo động nhầm",
      "summary": "Bốn ô kết quả, vì sao \"chính xác 99,5%\" có thể vô nghĩa và cách chọn ngưỡng theo tiền.",
      "externalUrl": "https://www.youtube.com/watch?v=pNb0IPBi6To",
      "contentText": "> Câu hỏi của bài: **Một mô hình không bắt được vụ gian lận nào vẫn có thể đúng 99,9%. Vì sao?**\n\nHọc xong bài này, bạn đọc bảng nhầm lẫn, tính độ chính xác khi báo động và độ phủ, rồi chọn ngưỡng theo chi phí *(CLO3, CLO4, CLO5)*.\n\n## 1. Bốn ô kết quả\n\nMỗi tháng Ví Mây có 800.000 giao dịch, khoảng 0,1% là gian lận, tức 800 vụ. Quân thử **Mô hình A** và ghi lại:\n\n| | Thật sự gian lận | Thật sự bình thường |\n| :--- | ---: | ---: |\n| **Mô hình báo động** | 600 (bắt đúng) | 4.000 (báo nhầm) |\n| **Mô hình cho qua** | 200 (bỏ sót) | 795.200 (đúng) |\n\n- **Độ chính xác chung** (accuracy): (600 + 795.200) ÷ 800.000 ≈ 99,5%. Nghe rất hay. Nhưng nếu tắt máy và cho qua hết, tỷ lệ đúng là 99,9%.\n- **Độ phủ** (recall): bắt được 600 trên 800 vụ, là 75%.\n- **Độ chuẩn khi báo động** (precision): 600 trên 4.600 lần báo động là thật, chỉ 13%. Cứ khoảng tám lần báo thì bảy lần làm phiền người lương thiện.\n\nVì gian lận rất hiếm, **độ chính xác chung gần như không nói lên điều gì**. Hãy luôn hỏi độ phủ và độ chuẩn.\n\n## 2. Chọn ngưỡng bằng tiền\n\nHạ ngưỡng xuống, máy báo động nhiều hơn: bắt thêm gian lận nhưng cũng làm phiền thêm người. Đó là **Mô hình B**: bắt 720 vụ, bỏ sót 80, báo nhầm 20.000.\n\n> [!EXAMPLE] Ví dụ 3: A hay B?\n> Mỗi vụ bỏ sót mất trung bình 2 triệu đồng. Mỗi lần báo nhầm tốn 20.000 đồng công gọi xác minh. Đơn vị: triệu đồng.\n>\n> **Không có mô hình:** 800 × 2 = 1.600.\n>\n> **Mô hình A:** 200 × 2 + 4.000 × 0,02 = 400 + 80 = 480.\n>\n> **Mô hình B:** 80 × 2 + 20.000 × 0,02 = 160 + 400 = 560.\n>\n> **Rút ra:** chọn A. Nhưng nếu khách tự xác nhận trong ứng dụng, mỗi lần báo nhầm chỉ tốn 5.000 đồng: A còn 420, B còn 260, và B thắng. **Cải thiện quy trình đã đổi đáp án mà không cần đổi thuật toán.**\n\n> [!TIP] Góc nhìn Việt Nam: Hệ thống cảnh báo dùng chung\n> Kẻ gian dùng tài khoản ở ngân hàng này để lừa khách của ngân hàng kia, nên bắt một mình là không đủ. Hệ thống SIMO của Ngân hàng Nhà nước gom tài khoản nghi ngờ để cảnh báo **trước khi** bạn bấm chuyển. Tính đến ngày 20 tháng 12 năm 2026, hệ thống đã cảnh báo hơn 8,9 triệu lượt khách, khoảng 3,6 triệu lượt giao dịch được tạm dừng hoặc hủy, giá trị hơn 11.900 tỷ đồng.\n\n> Nguồn: [Đầu tư Chứng khoán, SIMO và thanh toán 11 tháng, 12/2026](https://www.tinnhanhchungkhoan.vn/thanh-toan-khong-tien-mat-tang-hon-33-qr-xuyen-bien-gioi-mo-rong-post403691.html). Số liệu hai mô hình là hư cấu.",
      "config": {},
      "estimatedMinutes": 42,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i03_credit",
      "moduleId": "ftc_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.4: Chấm điểm tín dụng và tổn thất kỳ vọng",
      "summary": "Từ 5C truyền thống đến công thức PD, LGD, EAD và quyết định cho vay tới đâu thì dừng.",
      "externalUrl": "https://www.youtube.com/watch?v=wIYDUXBeIwk",
      "contentText": "> Câu hỏi của bài: **Bà bán bún không có sổ đỏ, không có bảng lương. Ngân hàng dựa vào đâu để cho bà vay 20 triệu?**\n\nHọc xong bài này, bạn tính tổn thất kỳ vọng, tìm ngưỡng xác suất vỡ nợ hòa vốn và giải thích quyết định duyệt vay *(CLO3, CLO4)*.\n\n## 1. Từ lòng tin đến con số\n\nCán bộ tín dụng truyền thống xét **5C**: tư cách, năng lực trả nợ, vốn, tài sản bảo đảm, điều kiện kinh doanh. Cách này tốt nhưng chậm và cần giấy tờ. **Chấm điểm bằng dữ liệu thay thế** nhìn vào dòng tiền bán hàng qua QR, việc trả tiền điện đúng hạn, độ đều đặn của doanh thu. Với bà bán bún, 18 tháng nhận tiền qua mã QR chính là \"bảng lương\". Đại diện một ngân hàng nói tháng 10 năm 2026 rằng trở ngại lớn khi cho doanh nghiệp công nghệ vay không chỉ là thiếu tài sản bảo đảm, mà là ngân hàng chưa hiểu dòng tiền của họ.\n\n## 2. Tổn thất kỳ vọng\n\n$$EL = PD \\times LGD \\times EAD$$\n\n| Ký hiệu | Nghĩa | Khoản vay của bà bán bún |\n| :--- | :--- | ---: |\n| PD | Xác suất không trả được nợ | 4% |\n| LGD | Phần mất khi vỡ nợ, sau khi thu hồi | 60% |\n| EAD | Dư nợ lúc vỡ nợ (triệu đồng) | 20 |\n| EL | Tổn thất kỳ vọng (triệu đồng) | 0,48 |\n\nTổn thất kỳ vọng 480.000 đồng không có nghĩa là bà ấy sẽ quỵt chừng đó. Nó là mức trung bình trên hàng trăm người giống bà. Người cho vay coi nó như một **chi phí nguyên liệu** và phải tính vào giá.\n\n> [!EXAMPLE] Ví dụ 4: Cho vay tới nhóm nào thì dừng?\n> Khoản vay 20 triệu, 6 tháng, ngân hàng đối tác thu lãi 1.800, vốn tốn 800, vận hành 300 (nghìn đồng). Phần còn lại trước rủi ro là 700. Có 1.000 người nộp đơn, chia bốn hạng:\n>\n> **Hạng A** (400 người, PD 2%): 700 − 240 = 460, cả nhóm lãi 184 triệu. **Hạng B** (300 người, PD 4%): 700 − 480 = 220, lãi 66 triệu.\n>\n> **Hạng C** (200 người, PD 8%): 700 − 960 = −260, lỗ 52 triệu. **Hạng D** (100 người, PD 20%): 700 − 2.400 = −1.700, lỗ 170 triệu.\n>\n> **Rút ra:** duyệt A và B lãi 250 triệu; duyệt hết chỉ còn 28 triệu. PD hòa vốn là 700 ÷ 12.000 ≈ 5,8%.\n\nPhép tính này giản lược: nó coi người vỡ nợ vẫn trả đủ lãi. Ngoài đời, tổn thất còn cao hơn một chút. Cũng cần nhớ Ví Mây **không được tự cho vay**: công ty ví không phải tổ chức tín dụng, nên khoản vay phải đứng tên ngân hàng hoặc công ty tài chính.\n\n> [!WARNING] Lỗi hay gặp: Tăng lãi suất để bù khách rủi ro\n> Nghe hợp lý, nhưng khi lãi quá cao thì người tốt bỏ đi và người liều ở lại, nên PD thật lại tăng. Kinh tế học gọi đó là **lựa chọn bất lợi**. Cách bền hơn: khoản đầu nhỏ, trả đúng hạn thì tăng hạn mức; hoặc trả góp theo ngày bán hàng để khớp với dòng tiền.\n\n> Nguồn: [Báo Tin tức, kết nối dữ liệu thúc đẩy dòng vốn ngân hàng](https://baotintuc.vn/ket-noi-du-lieu-thuc-day-dong-von-doi-moi-sang-tao-post1391590.html). Công thức EL: kiến thức chung về quản trị rủi ro. Số liệu khoản vay là hư cấu.",
      "config": {},
      "estimatedMinutes": 42,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i03_explain",
      "moduleId": "ftc_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.5: Ba thách thức: dữ liệu, con người, lời giải thích",
      "summary": "Vì sao mô hình tốt trên giấy vẫn thất bại, và cách trả lời khách bị từ chối vay.",
      "externalUrl": "https://www.youtube.com/watch?v=UHbOHINAbeY",
      "contentText": "> Câu hỏi của bài: **\"Máy từ chối chị, tôi cũng không biết vì sao.\" Câu trả lời này có chấp nhận được không?**\n\nHọc xong bài này, bạn nhận diện ba thách thức khi dùng học máy trong tài chính, viết được lời giải thích cho khách và kiểm tra dấu hiệu thiếu công bằng *(CLO3, CLO5, CLO6)*.\n\n| Thách thức | Biểu hiện | Cách giảm |\n| :--- | :--- | :--- |\n| **Dữ liệu** | Thiếu, sai, nằm rải rác ở nhiều hệ thống; quá khứ không giống tương lai | Dọn dữ liệu trước, theo dõi mô hình hằng tháng |\n| **Con người** | Người hiểu thuật toán không hiểu tín dụng, và ngược lại | Nhóm hỗn hợp, dùng chung một bảng chỉ số |\n| **Giải thích** | Mô hình phức tạp như hộp đen | Dùng mô hình đơn giản khi đủ tốt; đưa ra các lý do chính |\n\n## 1. Giải thích cho khách\n\n> [!EXAMPLE] Ví dụ 5: Hai câu trả lời cho cùng một đơn bị từ chối\n> **Câu tệ:** \"Hệ thống không duyệt hồ sơ của chị.\"\n>\n> **Câu tốt:** \"Chưa duyệt được vì hai lý do chính: doanh thu ba tháng gần nhất giảm 40%, và chị đang có một khoản vay khác. Nếu doanh thu ổn định thêm ba tháng, chị có thể nộp lại. Chị có quyền yêu cầu một nhân viên xem lại hồ sơ. Nếu số liệu sai, chị gửi giúp chúng tôi sao kê.\"\n>\n> **Vì sao tốt:** có lý do, có cách cải thiện, có người thật xem lại, có đường sửa sai.\n\n## 2. Kiểm tra công bằng\n\nQuân tách kết quả duyệt vay theo nơi ở: thành phố duyệt 400 trên 500 đơn, tức 80%; nông thôn duyệt 100 trên 200 đơn, tức 50%. Tỷ lệ giữa hai nhóm là 50 ÷ 80 = 62,5%. Trong lĩnh vực tuyển dụng ở Mỹ có một quy tắc kinh nghiệm: dưới 80% thì phải xem lại. Con số này **chưa chứng minh** phân biệt đối xử, nhưng đủ để đặt câu hỏi. Khi tìm hiểu, nhóm phát hiện mô hình trừ điểm người ít dùng thẻ, mà ở nông thôn ít nơi nhận thẻ. Mô hình đang chấm điểm **hạ tầng của xã**, không phải lòng tin của người vay.\n\nKỷ luật nghề nghiệp nằm ở đây: người làm dữ liệu chịu trách nhiệm cả về **người bị mô hình bỏ lại**, không chỉ về điểm số của mô hình. Và vì hành vi khách hàng đổi mỗi năm, người làm nghề phải tiếp tục học, giống như mô hình phải được huấn luyện lại.\n\n> [!TIP] Bắt đầu bằng mô hình đơn giản\n> Hồi quy logistic hoặc một bảng điểm mười dòng thường đạt gần bằng mô hình phức tạp, lại giải thích được cho khách và cho cơ quan quản lý. Chỉ chuyển sang mô hình phức tạp khi phần tốt hơn đủ lớn để bù chi phí giải thích, giám sát và bảo trì.\n\n> Nguồn: [VietTimes, ngân hàng Việt tăng tốc với AI và khoảng trống dữ liệu, 9/2026](https://viettimes.vn/ngan-hang-viet-tang-toc-voi-ai-chuyen-gia-canh-bao-khoang-trong-post206436.html). Số liệu duyệt vay là hư cấu.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chấm RFM theo quy tắc ở Bài 3.2: khách Lan dùng lần cuối 10 ngày trước, 22 lần, 0,8 triệu đồng. Bạn làm gì với khách này?\n2. Một mô hình báo động 1.000 lần, 250 lần đúng, trong khi thật sự có 500 vụ gian lận. Tính độ phủ và độ chuẩn khi báo động.\n3. Khoản vay 30 triệu, PD 5%, LGD 50%. Tổn thất kỳ vọng là bao nhiêu?\n4. Viết lời giải thích ba câu cho một khách bị từ chối vì địa chỉ khai không khớp giấy tờ.\n\n*Đáp án: 1. 2-3-1: dùng rất đều nhưng món nhỏ; giới thiệu thêm tiện ích trả hóa đơn, không cần giảm giá. 2. Độ phủ 50%, độ chuẩn 25%. 3. 0,75 triệu đồng. 4. Bài mở; cần có lý do, cách sửa và quyền xem lại.*",
      "config": {},
      "estimatedMinutes": 36,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i03_fc",
      "moduleId": "ftc_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Dữ liệu và học máy (10 thẻ)",
      "summary": "Khái niệm và công thức dùng nhiều nhất trong chương.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ftc_fc03_1",
            "front": "Bốn chữ V",
            "back": "Khối lượng, tốc độ, đa dạng, độ tin cậy"
          },
          {
            "id": "ftc_fc03_2",
            "front": "Học có giám sát",
            "back": "Máy học từ ví dụ đã có đáp án"
          },
          {
            "id": "ftc_fc03_3",
            "front": "RFM",
            "back": "Lần gần nhất, số lần, số tiền"
          },
          {
            "id": "ftc_fc03_4",
            "front": "Độ phủ (recall)",
            "back": "Trong số vụ thật, bắt được bao nhiêu phần"
          },
          {
            "id": "ftc_fc03_5",
            "front": "Độ chuẩn khi báo động (precision)",
            "back": "Trong số lần báo động, bao nhiêu phần là đúng"
          },
          {
            "id": "ftc_fc03_6",
            "front": "Tổn thất kỳ vọng",
            "back": "$EL = PD \\times LGD \\times EAD$"
          },
          {
            "id": "ftc_fc03_7",
            "front": "PD hòa vốn",
            "back": "Lợi nhuận trước rủi ro chia cho (LGD × EAD)"
          },
          {
            "id": "ftc_fc03_8",
            "front": "Dữ liệu thay thế",
            "back": "Dòng tiền QR, hóa đơn điện, dùng khi khách không có hồ sơ tín dụng"
          },
          {
            "id": "ftc_fc03_9",
            "front": "Lựa chọn bất lợi",
            "back": "Lãi quá cao làm người tốt bỏ đi, người liều ở lại"
          },
          {
            "id": "ftc_fc03_10",
            "front": "Rò rỉ dữ liệu trong mô hình",
            "back": "Mô hình dùng thông tin chỉ có sau khi sự việc xảy ra"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i03_quiz",
      "moduleId": "ftc_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Dữ liệu lớn và học máy (8 câu • 15 phút)",
      "summary": "Kiểm tra RFM, bảng nhầm lẫn, tổn thất kỳ vọng và tính công bằng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "ftc_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong bốn chữ V, chữ nào nói về việc dữ liệu có đúng hay không?",
            "options": [
              {
                "id": "a",
                "text": "Volume (khối lượng)"
              },
              {
                "id": "b",
                "text": "Velocity (tốc độ)"
              },
              {
                "id": "c",
                "text": "Veracity (độ tin cậy)"
              },
              {
                "id": "d",
                "text": "Variety (đa dạng)"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Dữ liệu nhiều mà sai chỉ giúp sai nhanh hơn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "ftc_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Khách nào đáng ưu tiên giữ lại nhất?",
            "options": [
              {
                "id": "a",
                "text": "Từng dùng 30 lần, chi 9 triệu, nhưng 50 ngày nay không quay lại"
              },
              {
                "id": "b",
                "text": "Dùng 1 lần, chi 0,1 triệu, 80 ngày trước"
              },
              {
                "id": "c",
                "text": "Dùng hôm qua, 40 lần, chi 10 triệu"
              },
              {
                "id": "d",
                "text": "Dùng lần đầu hôm nay, chi 0,2 triệu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tần suất và giá trị cao nhưng lần gần nhất đã lâu là dấu hiệu sắp mất khách tốt.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "ftc_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao độ chính xác chung (accuracy) là thước đo kém khi bắt gian lận?",
            "options": [
              {
                "id": "a",
                "text": "Vì gian lận chiếm hơn một nửa số giao dịch"
              },
              {
                "id": "b",
                "text": "Vì gian lận rất hiếm, mô hình cho qua tất cả vẫn có độ chính xác rất cao"
              },
              {
                "id": "c",
                "text": "Vì độ chính xác chung không tính được bằng máy tính"
              },
              {
                "id": "d",
                "text": "Vì độ chính xác chung luôn bằng độ phủ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Với 0,1% gian lận, cho qua hết vẫn đúng 99,9%.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "ftc_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Một mô hình bỏ sót 50 vụ (mỗi vụ 3 triệu đồng) và báo nhầm 5.000 lần (mỗi lần 10.000 đồng). Tổng chi phí là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "150 triệu đồng"
              },
              {
                "id": "b",
                "text": "50 triệu đồng"
              },
              {
                "id": "c",
                "text": "650 triệu đồng"
              },
              {
                "id": "d",
                "text": "200 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "50 × 3 = 150 triệu, cộng 5.000 × 10.000 đồng = 50 triệu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "ftc_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Khoản vay 10 triệu, LGD 50%, lợi nhuận trước rủi ro 300.000 đồng. Nên dừng cho vay khi PD vượt mức nào?",
            "options": [
              {
                "id": "a",
                "text": "3%"
              },
              {
                "id": "b",
                "text": "5%"
              },
              {
                "id": "c",
                "text": "30%"
              },
              {
                "id": "d",
                "text": "6%"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "300.000 ÷ (50% × 10.000.000) = 6%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "ftc_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Tỷ lệ duyệt vay của hai nhóm chênh nhau lớn. Người làm dữ liệu có trách nhiệm nên làm gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Bỏ qua vì máy luôn khách quan"
              },
              {
                "id": "b",
                "text": "Kết luận ngay là công ty phạm luật"
              },
              {
                "id": "c",
                "text": "Tìm xem yếu tố nào gây chênh lệch và yếu tố đó có liên quan đến khả năng trả nợ không"
              },
              {
                "id": "d",
                "text": "Xóa nhóm có tỷ lệ thấp khỏi báo cáo"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chênh lệch là tín hiệu để điều tra, chưa phải bằng chứng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "ftc_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Khách bị từ chối vay gọi điện và rất buồn. Câu trả lời nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "\"Lý do chính là doanh thu giảm; chị có thể nhờ nhân viên xem lại và nộp thêm sao kê.\""
              },
              {
                "id": "b",
                "text": "\"Thuật toán là bí mật, tôi không thể nói gì thêm.\""
              },
              {
                "id": "c",
                "text": "\"Chị thử khai thu nhập cao hơn rồi nộp lại.\""
              },
              {
                "id": "d",
                "text": "\"Máy quyết định, không phải chúng tôi.\""
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lời giải thích tốt có lý do, cách cải thiện và quyền được người thật xem lại.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "ftc_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao mô hình phải được theo dõi và huấn luyện lại?",
            "options": [
              {
                "id": "a",
                "text": "Vì máy tính quên dữ liệu sau một năm"
              },
              {
                "id": "b",
                "text": "Vì hành vi khách hàng và chiêu gian lận thay đổi theo thời gian"
              },
              {
                "id": "c",
                "text": "Vì mô hình cũ luôn bị cấm dùng"
              },
              {
                "id": "d",
                "text": "Vì công thức PD × LGD × EAD đổi mỗi quý"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Quá khứ chỉ giúp dự đoán khi tương lai còn giống nó. Người làm nghề cũng cần cập nhật như mô hình.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i04_why",
      "moduleId": "ftc_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Vì sao tiền phải có luật riêng?",
      "summary": "Bốn lý do quản lý fintech và bài học từ một công ty trung gian sụp đổ.",
      "externalUrl": "https://www.youtube.com/watch?v=O6NXGuiQJ3I",
      "contentText": "> Câu hỏi của bài: **Quán cà phê phá sản thì chỉ chủ quán mất tiền. Công ty giữ tiền phá sản thì ai mất?**\n\nHọc xong bài này, bạn nêu bốn lý do phải quản lý fintech và đọc được một sơ đồ dòng tiền để tìm chỗ rủi ro *(CLO1, CLO3)*.\n\n## 1. Bốn lý do\n\n| Lý do | Câu hỏi của người quản lý | Công cụ thường dùng |\n| :--- | :--- | :--- |\n| **Bảo vệ người dùng** | Tiền của khách có còn nguyên không? | Tài khoản đảm bảo, tách tiền khách với tiền công ty |\n| **Ổn định hệ thống** | Một công ty đổ có kéo theo công ty khác không? | Vốn tối thiểu, giới hạn rủi ro |\n| **Chống tội phạm** | Tiền này từ đâu ra? | Định danh khách hàng, báo cáo giao dịch đáng ngờ |\n| **Cạnh tranh công bằng** | Có ai dùng dữ liệu để chèn ép không? | Mở dữ liệu có sự đồng ý, luật cạnh tranh |\n\n## 2. Câu chuyện Synapse\n\n> [!EXAMPLE] Ví dụ 1: Ứng dụng đẹp, sổ sách không khớp\n> **Sơ đồ:** người dùng gửi tiền vào ứng dụng; ứng dụng thuê Synapse, một công ty Mỹ làm trung gian; Synapse gửi tiền ở các ngân hàng và giữ cuốn sổ ghi \"ai có bao nhiêu\".\n>\n> **Chuyện xảy ra:** ngày 22 tháng 4 năm 2024 Synapse nộp đơn phá sản. Sổ của Synapse và sổ của các ngân hàng không khớp. Đến tháng 7, khoảng 158,6 triệu USD của người dùng còn bị kẹt, và ước tính 65 đến 95 triệu USD không tìm thấy ở đâu.\n>\n> **Rút ra:** không ngân hàng nào phá sản, nên bảo hiểm tiền gửi không tự động bồi thường. Lỗ hổng nằm ở **cuốn sổ ở giữa** mà không ai đối soát hằng ngày.\n\nĐây là mặt trái của tài chính nhúng ở Bài 1.4. Càng nhiều bên ghép lại, càng dễ có chỗ ai cũng tưởng người khác đang trông. Vì vậy khi phân tích một fintech, hãy vẽ mũi tên dòng tiền và hỏi ở từng chặng: tiền đang đứng tên ai, ai ghi sổ, ai đối soát, và đối soát bao lâu một lần.\n\n> [!WARNING] Lỗi hay gặp: \"Có giấy phép\" không trả lời được mọi câu hỏi\n> Giấy phép cấp cho **một hoạt động cụ thể**. Công ty có giấy phép ví điện tử không vì thế mà được cho vay, huy động tiết kiệm hay bán token. Hãy hỏi: giấy phép số mấy, cho việc gì, còn hạn không? Danh sách tổ chức được cấp phép nằm trên trang của Ngân hàng Nhà nước.\n\n> Nguồn: [TechCrunch, vụ sụp đổ của Synapse, 8/2024 (tiếng Anh)](https://techcrunch.com/2024/08/22/synapses-collapse-has-frozen-nearly-160m-from-fintech-users-heres-how-it-happened)",
      "config": {},
      "estimatedMinutes": 34,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i04_countries",
      "moduleId": "ftc_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Các nước quản lý fintech ra sao?",
      "summary": "Anh, châu Âu, Singapore, Trung Quốc và Mỹ: năm cách tiếp cận.",
      "externalUrl": "https://www.youtube.com/watch?v=Oln5IMWjY2Q",
      "contentText": "> Câu hỏi của bài: **Luật ra trước rồi công ty làm theo, hay công ty làm trước rồi luật chạy theo?**\n\nHọc xong bài này, bạn so sánh năm cách quản lý và chọn được tiêu chí để so sánh *(CLO2, CLO3)*.\n\n| Nơi | Cách tiếp cận | Điểm đáng học | Điểm phải trả giá |\n| :--- | :--- | :--- | :--- |\n| **Anh** | Cơ quan quản lý hành vi tài chính (FCA) mở hộp cát từ 2016 | Cho thử thật với khách thật, có giới hạn | Cần nhiều cán bộ giỏi để kèm từng công ty |\n| **Liên minh châu Âu** | Luật chung cho cả khối: PSD2 mở dữ liệu ngân hàng, MiCA cho tài sản mã hóa | Rõ ràng, một giấy phép đi khắp khối | Chậm: luật thanh toán mới (PSD3) đã thỏa thuận từ tháng 11 năm 2025 nhưng phần lớn quy định có thể đến 2028 mới áp dụng |\n| **Singapore** | Một cơ quan vừa quản lý vừa thúc đẩy; luật dịch vụ thanh toán chia theo hoạt động | Phản hồi nhanh, đối thoại thường xuyên | Khó sao chép ở nước lớn, nhiều cơ quan |\n| **Trung Quốc** | Để lớn nhanh, rồi siết mạnh từ cuối năm 2020 | Phổ cập thanh toán di động rất nhanh | Cho vay ngang hàng đổ vỡ, nhiều người mất tiền trước khi bị dẹp |\n| **Mỹ** | Nhiều cơ quan, luật liên bang chồng luật bang | Thị trường vốn lớn, đổi mới mạnh | Khoảng trống giữa các cơ quan, như vụ Synapse |\n\nCâu hỏi đầu bài không có đáp án duy nhất, nhưng có một quy luật dễ thấy: **nơi thả quá lâu thì siết rất đau, nơi siết quá sớm thì không có gì để quản**. Các nước ngày càng chọn đường giữa là cho thử trong phạm vi nhỏ.\n\n> [!EXAMPLE] Ví dụ 2: So sánh hai nước cho đúng cách\n> **Câu yếu:** \"Singapore tốt hơn Việt Nam vì có nhiều fintech.\"\n>\n> **Câu tốt:** \"Xét cùng tiêu chí thời gian trả lời hồ sơ, chi phí tuân thủ và cách xử lý khi khách mất tiền, Singapore nhanh hơn nhờ một cơ quan phụ trách; nhưng Việt Nam có dân số lớn hơn nhiều nên rủi ro lan rộng cũng khác.\"\n>\n> **Rút ra:** chọn tiêu chí trước, chọn nước sau, và luôn nêu điều kiện khác nhau.\n\n> Nguồn: [FinTech Weekly, tiến độ PSD3, FiDA và AI Act, 10/2026 (tiếng Anh)](https://www.fintechweekly.com/magazine/articles/psd3-fida-clarity-ai-act-fintech-regulation-waiting-room-2026). Nhận xét về Anh, Singapore, Trung Quốc và Mỹ: kiến thức chung.",
      "config": {},
      "estimatedMinutes": 36,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i04_vnlaw",
      "moduleId": "ftc_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Bản đồ luật fintech ở Việt Nam",
      "summary": "Các văn bản cần biết tính đến cuối tháng 12 năm 2026 và một bài kiểm tra cho Ví Mây.",
      "externalUrl": "https://www.youtube.com/watch?v=ah2EAksrhL8",
      "contentText": "> Câu hỏi của bài: **Việt Nam chưa có \"Luật Fintech\". Vậy Ví Mây phải theo luật nào?**\n\nHọc xong bài này, bạn tìm đúng văn bản cho từng hoạt động và đọc ngày hiệu lực trước khi áp dụng *(CLO2, CLO3, CLO5)*.\n\n## 1. Tra theo hoạt động, không tra theo tên công ty\n\n| Hoạt động | Văn bản chính | Điểm cần nhớ |\n| :--- | :--- | :--- |\n| Ví điện tử, cổng thanh toán | Nghị định 52/2024; Nghị định 436/2026 sửa đổi, hiệu lực từ 1/3/2027 | Vốn điều lệ tối thiểu 50 tỷ đồng (chuyển mạch: 300 tỷ); số dư tài khoản đảm bảo không thấp hơn tổng số dư ví; giấy phép có hạn 10 năm |\n| Mở và dùng ví | Thông tư 40/2024, sửa bởi Thông tư 41/2025 | Đối chiếu sinh trắc học khi mở; có trần giao dịch theo tháng, nâng lên tới 300 triệu đồng cho một số loại thanh toán |\n| Chia sẻ dữ liệu qua API | Thông tư 64/2024 | 23 API chuẩn; cần khách đồng ý; ngân hàng tuân thủ đầy đủ từ 1/3/2027 |\n| Chấm điểm, Open API, vay ngang hàng | Nghị định 94/2025, sửa bởi Nghị định 382/2026 | Chỉ được thử nghiệm khi có giấy chứng nhận |\n| Tài sản mã hóa | Luật 71/2025; Nghị quyết 05/2025 | Xem Bài 2.6 |\n| Dữ liệu cá nhân | Luật 91/2025 | Hiệu lực từ đầu năm 2026 |\n| AI trong ngân hàng | Luật 134/2025; Thông tư 53/2026 | Xem Bài 5.4 |\n\nBảng này sẽ cũ đi. Điều đáng học không phải là số nghị định mà là **thói quen ba bước**: tìm hoạt động, tìm văn bản, rồi đọc điều khoản hiệu lực và chuyển tiếp ở cuối văn bản. Nghị định 436/2026 ký ngày 5 tháng 12 năm 2026 nhưng đến 1 tháng 3 năm 2027 mới áp dụng; viết \"hiện nay quy định rằng\" cho nó vào tháng 12 năm 2026 là sai.\n\n> [!EXAMPLE] Ví dụ 3: Ví Mây kiểm tra tài khoản đảm bảo\n> Cuối ngày, tổng số dư của mọi ví là 46,5 tỷ đồng. Tài khoản đảm bảo tại ngân hàng có 45,9 tỷ.\n>\n> **Chênh lệch:** thiếu 0,6 tỷ, tức 600 triệu đồng. **Việc phải làm:** tìm nguyên nhân ngay trong đêm (thường là giao dịch chưa quyết toán), bù tiền, lập biên bản. Không được lấy tiền khách để trả lương hay chạy quảng cáo, dù chỉ một ngày.\n\n> [!TIP] Góc nhìn Việt Nam: Trung tâm tài chính quốc tế là một \"sân\" khác\n> Nghị quyết 222/2025/QH15 của Quốc hội lập trung tâm tài chính quốc tế ở TP. Hồ Chí Minh và Đà Nẵng, cho phép thử nghiệm có kiểm soát một số chính sách tài chính mới. Quy định ở đó chỉ áp dụng cho thành viên của trung tâm, không tự động áp dụng cho một ví điện tử bán hàng cho toàn dân.\n\n> Nguồn: [ACAC, Nghị định 436/2026, 12/2026](https://acac.vn/nghi-dinh-436-2026-nd-cp-ve-thanh-toan-khong-dung-tien-mat/); [Thị trường Tài chính Tiền tệ, Thông tư 41/2025 về ví điện tử](https://thitruongtaichinhtiente.vn/nang-cao-tinh-an-toan-bao-mat-va-su-tien-loi-cho-nguoi-su-dung-dich-vu-vi-dien-tu-73791.html); [Báo Tin tức, 23 API chuẩn, 10/2026](https://baotintuc.vn/ket-noi-du-lieu-thuc-day-dong-von-doi-moi-sang-tao-post1391590.html); [Nhà Đầu tư, Nghị quyết 222/2025, 2/2026](https://nhadautu.vn/sandbox-truoc-luat-hoa-sau-cach-tiep-can-moi-voi-trung-tam-tai-chinh-quoc-te-d102964.html)",
      "config": {},
      "estimatedMinutes": 38,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i04_sandbox",
      "moduleId": "ftc_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.4: Hộp cát: thử thật trong khuôn khổ nhỏ",
      "summary": "Nghị định 94/2025: ai được thử, thử gì, bao lâu và kết thúc thế nào.",
      "externalUrl": "https://www.youtube.com/watch?v=iWzgW2VvoRo",
      "contentText": "> Câu hỏi của bài: **Vào hộp cát có nghĩa là được miễn luật?**\n\nHọc xong bài này, bạn giải thích cơ chế thử nghiệm có kiểm soát, đọc điều kiện tham gia và lập kế hoạch thử nghiệm gồm cả đường lui *(CLO2, CLO3, CLO4)*.\n\n## 1. Ý tưởng\n\n**Hộp cát** (sandbox) là chỗ trẻ con chơi mà không làm bẩn cả nhà. Trong quản lý, đó là **cơ chế thử nghiệm có kiểm soát**: công ty cung cấp dịch vụ thật cho một số khách có hạn, trong thời gian có hạn, dưới mắt cơ quan quản lý. Đổi lại, cơ quan quản lý học được nên viết luật thế nào.\n\nCó bằng chứng là nó giúp công ty thật: một nghiên cứu của Ngân hàng Thanh toán Quốc tế về hộp cát ở Anh thấy công ty được nhận vào gọi vốn nhiều hơn 15%, và khả năng gọi được vốn tăng 50%. Lý do là nhà đầu tư bớt lo: đã có người kiểm tra hộ.\n\n## 2. Nghị định 94/2025 của Việt Nam\n\n| Câu hỏi | Trả lời |\n| :--- | :--- |\n| Áp dụng từ khi nào? | 1 tháng 7 năm 2025; sửa đổi ngày 6 tháng 10 năm 2026 (Nghị định 382/2026) |\n| Thử gì? | Ba giải pháp: chấm điểm tín dụng, chia sẻ dữ liệu qua Open API, cho vay ngang hàng |\n| Ai được thử? | Tổ chức tín dụng và công ty fintech; riêng cho vay ngang hàng chỉ dành cho doanh nghiệp Việt Nam không có vốn nước ngoài |\n| Bao lâu? | Tối đa 2 năm, gia hạn tối đa 2 lần, mỗi lần không quá 1 năm |\n| Ở đâu? | Trong lãnh thổ Việt Nam |\n| Kết thúc ra sao? | Được chứng nhận hoàn thành, hoặc dừng và thu hồi giấy chứng nhận |\n\nVới cho vay ngang hàng, công ty còn phải: quản lý dư nợ tối đa của mỗi người vay bằng dữ liệu của CIC, giải ngân và thu nợ qua tài khoản hoặc ví của người vay, hợp đồng vay không quá 2 năm, và đặt máy chủ tại Việt Nam.\n\n> [!EXAMPLE] Ví dụ 4: Lập lịch cho một công ty giả định\n> Công ty nhận giấy chứng nhận 2 năm ngày 1 tháng 4 năm 2027. Hạn cuối là 31 tháng 3 năm 2029. Muốn gia hạn phải nộp hồ sơ ít nhất 90 ngày trước khi hết hạn, tức là chậm nhất vào khoảng cuối tháng 12 năm 2028.\n>\n> **Tối đa:** 2 + 1 + 1 = 4 năm. **Đường lui:** ngay từ ngày đầu phải viết sẵn: nếu dừng, người đang vay trả cho ai, người đang cho vay nhận tiền bằng cách nào, dữ liệu giao cho ai.\n\n> [!WARNING] Lỗi hay gặp: Tưởng có giấy chứng nhận là được Nhà nước bảo lãnh\n> Hộp cát **không miễn luật** và không bảo đảm tiền của bạn. Người cho vay qua nền tảng vẫn có thể mất vốn. Tiền đưa qua nền tảng cho vay ngang hàng không phải tiền gửi ngân hàng nên không có bảo hiểm tiền gửi. Đến ngày 27 tháng 12 năm 2026, chúng tôi chưa tìm thấy thông báo công khai về công ty nào đã được cấp giấy chứng nhận cho vay ngang hàng; hãy kiểm tra trang của Ngân hàng Nhà nước trước khi tin một lời quảng cáo.\n\n> Nguồn: [Frasers, tóm tắt Nghị định 94/2025, 6/2025](https://www.frasersvn.com/api/uploads/Legal_Update_VN_Regulatory_Sandbox_for_Fintech_Solutions_June_2025_6804334765.pdf); [LawPlayer, điều kiện tham gia, văn bản hợp nhất 2026](https://lawplayer.com/vn/article/vn-congbao-470950/e0011); [Báo Công Thương, Nghị định 382/2026](https://congthuong.vn/bo-sung-co-che-thu-nghiem-co-kiem-soat-trong-linh-vuc-ngan-hang-476014.html); [BIS, hộp cát và gọi vốn (tiếng Anh)](https://www.bis.org/publ/work901.htm)",
      "config": {},
      "estimatedMinutes": 38,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i04_direction",
      "moduleId": "ftc_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.5: Luật tốt cho fintech trông như thế nào?",
      "summary": "Bốn nguyên tắc, một khung viết kiến nghị và trách nhiệm của người làm nghề.",
      "externalUrl": "https://www.youtube.com/watch?v=3i3H2xWlmH8",
      "contentText": "> Câu hỏi của bài: **Nếu được sửa một quy định về fintech, bạn sửa điều gì và ai sẽ phản đối?**\n\nHọc xong bài này, bạn dùng bốn nguyên tắc để đánh giá một quy định và viết một kiến nghị có cân nhắc hai phía *(CLO2, CLO4, CLO5, CLO6)*.\n\n## 1. Bốn nguyên tắc\n\n1. **Cùng hoạt động, cùng rủi ro, cùng quy định.** Ngân hàng hay công ty khởi nghiệp, nếu cùng giữ tiền của khách thì cùng phải bảo vệ tiền ấy.\n2. **Tương xứng.** Công ty nhỏ rủi ro nhỏ thì thủ tục nhẹ hơn. Nghị định 382/2026 đi theo hướng này khi cho phép cơ quan quản lý tự tra cứu dữ liệu thay vì bắt công ty nộp giấy.\n3. **Trung lập công nghệ.** Luật viết về việc làm và kết quả, không viết tên một công nghệ sẽ lỗi thời sau ba năm.\n4. **Có người chịu trách nhiệm.** Khi khách mất tiền, trong vòng một ngày phải biết ai trả lời.\n\n## 2. Khung viết kiến nghị năm dòng\n\n> [!EXAMPLE] Ví dụ 5: Trễ một giờ để chống lừa đảo?\n> **Vấn đề:** người lớn tuổi bị ép chuyển số tiền lớn khi đang nghe điện thoại.\n>\n> **Đề xuất:** giao dịch trên 50 triệu đồng tới người nhận mới được giữ một giờ, trong thời gian đó người gửi có thể hủy.\n>\n> **Ai được:** người dễ bị lừa. **Ai mất:** người mua nhà, chủ cửa hàng cần trả tiền gấp.\n>\n> **Cách giảm phần mất:** cho người gửi tự tắt sau khi xác minh sinh trắc học, trừ tài khoản người trên 60 tuổi muốn bật thường trực. Đo sau 6 tháng: số tiền lừa đảo giảm bao nhiêu, bao nhiêu người than phiền.\n\nKhi viết tiểu luận, hãy dùng đúng năm dòng này. Một kiến nghị không nêu ai mất gì thường là một khẩu hiệu.\n\n> [!TIP] Trách nhiệm không dừng ở luật\n> Luật luôn đến sau. Trong khoảng trống ấy, người làm nghề phải tự hỏi: nếu mẹ tôi là khách hàng, tôi có muốn bà dùng tính năng này không? Có thói quen đọc văn bản mới mỗi tháng 30 phút là cách học suốt đời rẻ nhất trong ngành này.\n\n> Nguồn: [Báo Công Thương, Nghị định 382/2026 giảm giấy tờ](https://congthuong.vn/bo-sung-co-che-thu-nghiem-co-kiem-soat-trong-linh-vuc-ngan-hang-476014.html). Ví dụ trễ một giờ là đề bài giả định.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Vẽ dòng tiền khi bạn trả 50.000 đồng cho quán cà phê bằng ví điện tử. Ở mỗi chặng ghi: tiền đứng tên ai, ai ghi sổ.\n2. Một công ty có 60% vốn nước ngoài muốn thử cho vay ngang hàng ở Việt Nam. Theo Bài 4.4, họ có đủ điều kiện không? Họ còn thử được gì?\n3. Viết một kiến nghị năm dòng về hạn mức giao dịch của ví điện tử.\n\n*Đáp án: 1. Bài mở; thường có bốn chặng: ngân hàng của bạn, công ty ví, tài khoản đảm bảo, ngân hàng của quán. 2. Không đủ điều kiện cho vay ngang hàng; có thể xét chấm điểm tín dụng hoặc Open API nếu đáp ứng điều kiện khác. 3. Bài mở; cần có đủ người được và người mất.*",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i04_fc",
      "moduleId": "ftc_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Luật và quy định (7 thẻ)",
      "summary": "Lý do quản lý, văn bản và hộp cát.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ftc_fc04_1",
            "front": "Bốn lý do quản lý fintech",
            "back": "Bảo vệ người dùng, ổn định hệ thống, chống tội phạm, cạnh tranh công bằng"
          },
          {
            "id": "ftc_fc04_2",
            "front": "Tài khoản đảm bảo",
            "back": "Tài khoản tại ngân hàng giữ số tiền không thấp hơn tổng số dư các ví"
          },
          {
            "id": "ftc_fc04_3",
            "front": "Bài học Synapse",
            "back": "Cuốn sổ ở giữa phải được đối soát hằng ngày"
          },
          {
            "id": "ftc_fc04_4",
            "front": "Hộp cát (sandbox)",
            "back": "Thử dịch vụ thật với khách có hạn, thời gian có hạn, dưới giám sát"
          },
          {
            "id": "ftc_fc04_5",
            "front": "Ba giải pháp theo Nghị định 94/2025",
            "back": "Chấm điểm tín dụng, Open API, cho vay ngang hàng"
          },
          {
            "id": "ftc_fc04_6",
            "front": "Cùng hoạt động, cùng rủi ro, cùng quy định",
            "back": "Nguyên tắc quản lý theo việc làm, không theo tên gọi công ty"
          },
          {
            "id": "ftc_fc04_7",
            "front": "Trung lập công nghệ",
            "back": "Luật nói về hành vi và kết quả, không gắn với một công nghệ"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i04_quiz",
      "moduleId": "ftc_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Luật và quy định về Fintech (8 câu • 13 phút)",
      "summary": "Kiểm tra lý do quản lý, văn bản Việt Nam và hộp cát.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 13,
        "questions": [
          {
            "id": "ftc_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Nghị định 94/2025 cho thử nghiệm những giải pháp nào?",
            "options": [
              {
                "id": "a",
                "text": "Sàn tài sản mã hóa, bảo hiểm, chứng khoán"
              },
              {
                "id": "b",
                "text": "Ví điện tử, máy ATM, thẻ tín dụng"
              },
              {
                "id": "c",
                "text": "Chấm điểm tín dụng, chia sẻ dữ liệu qua Open API, cho vay ngang hàng"
              },
              {
                "id": "d",
                "text": "Mọi công nghệ mới, không giới hạn"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nghị định liệt kê đúng ba giải pháp trong lĩnh vực ngân hàng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "ftc_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong vụ Synapse, vì sao bảo hiểm tiền gửi không tự động bồi thường?",
            "options": [
              {
                "id": "a",
                "text": "Vì ngân hàng không phá sản; công ty trung gian giữ sổ mới là bên đổ vỡ"
              },
              {
                "id": "b",
                "text": "Vì người dùng đều là người nước ngoài"
              },
              {
                "id": "c",
                "text": "Vì ứng dụng đã bị xóa khỏi điện thoại"
              },
              {
                "id": "d",
                "text": "Vì tiền gửi bằng tiền mã hóa"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bảo hiểm tiền gửi được kích hoạt khi ngân hàng gặp sự cố, không phải khi công ty trung gian phá sản.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "ftc_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Bạn viết báo cáo vào tháng 12 năm 2026. Nghị định 436/2026 ký ngày 5 tháng 12 năm 2026, có hiệu lực từ 1 tháng 3 năm 2027. Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Quy định mới đang được áp dụng"
              },
              {
                "id": "b",
                "text": "Quy định mới đã ban hành và sẽ áp dụng từ 1 tháng 3 năm 2027"
              },
              {
                "id": "c",
                "text": "Quy định mới chỉ là dự thảo"
              },
              {
                "id": "d",
                "text": "Quy định cũ hết hiệu lực từ ngày 5 tháng 12 năm 2026"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ngày ký và ngày có hiệu lực là hai việc khác nhau.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "ftc_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Tổng số dư ví là 30 tỷ đồng, tài khoản đảm bảo có 30,4 tỷ đồng. Nhận xét nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Thiếu 0,4 tỷ, phải bù ngay"
              },
              {
                "id": "b",
                "text": "Được phép dùng 30 tỷ để cho vay"
              },
              {
                "id": "c",
                "text": "Không thể kết luận nếu chưa biết số người dùng"
              },
              {
                "id": "d",
                "text": "Đạt yêu cầu vì tài khoản đảm bảo không thấp hơn tổng số dư ví"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "30,4 lớn hơn 30. Dù vậy công ty vẫn phải đối soát hằng ngày.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "ftc_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Nguyên tắc \"cùng hoạt động, cùng rủi ro, cùng quy định\" nhằm tránh điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Ngân hàng dùng máy tính"
              },
              {
                "id": "b",
                "text": "Người dùng có nhiều hơn một tài khoản"
              },
              {
                "id": "c",
                "text": "Các nước có luật khác nhau"
              },
              {
                "id": "d",
                "text": "Một công ty né quy định bằng cách tự gọi mình bằng tên khác"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Quản lý theo việc làm giúp tên gọi như \"nền tảng công nghệ\" không trở thành lối thoát.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "ftc_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Kế hoạch thử nghiệm của nhóm bạn thiếu phần nào quan trọng nhất nếu chỉ có: mục tiêu, số khách, thời gian và ngân sách?",
            "options": [
              {
                "id": "a",
                "text": "Tên thương mại của sản phẩm"
              },
              {
                "id": "b",
                "text": "Danh sách người nổi tiếng quảng cáo"
              },
              {
                "id": "c",
                "text": "Phương án dừng: bảo vệ tiền và dữ liệu của khách khi thử nghiệm thất bại"
              },
              {
                "id": "d",
                "text": "Màu sắc của ứng dụng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hộp cát là để có thể thất bại an toàn, nên đường lui là phần bắt buộc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "ftc_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Cuối ngày bạn phát hiện tài khoản đảm bảo thiếu 200 triệu đồng. Trưởng nhóm bảo \"mai tính\". Bạn làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Ghi nhận ngay bằng văn bản, báo bộ phận tuân thủ và đề nghị bù tiền trong ngày"
              },
              {
                "id": "b",
                "text": "Im lặng vì đó là trách nhiệm của trưởng nhóm"
              },
              {
                "id": "c",
                "text": "Đăng lên mạng xã hội để cảnh báo khách"
              },
              {
                "id": "d",
                "text": "Sửa số trong báo cáo cho khớp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kỷ luật nghề nghiệp là báo đúng kênh, đúng lúc và có bằng chứng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "ftc_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Cách nào giúp bạn không dùng nhầm một quy định đã cũ?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ đọc bình luận trên mạng xã hội"
              },
              {
                "id": "b",
                "text": "Tra văn bản hợp nhất mới nhất, xem ngày hiệu lực và ghi ngày tra cứu"
              },
              {
                "id": "c",
                "text": "Dùng bản in từ năm học trước"
              },
              {
                "id": "d",
                "text": "Hỏi AI một lần rồi chép câu trả lời"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Luật fintech đổi nhiều lần trong một năm, nên ngày tra cứu là một phần của trích dẫn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 13,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i05_intro",
      "moduleId": "ftc_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: AI là gì và đã đi qua những mùa đông nào?",
      "summary": "Định nghĩa, lịch sử từ Turing đến AI tạo sinh và ba cách phân loại.",
      "externalUrl": "https://www.youtube.com/watch?v=e67Y22MAVSA",
      "contentText": "> Câu hỏi của bài: **Máy tính bỏ túi nhân được số có mười chữ số trong một giây. Nó có thông minh không?**\n\nHọc xong bài này, bạn định nghĩa AI, kể được các mốc lịch sử chính và xếp một ứng dụng vào đúng loại *(CLO1, CLO2)*.\n\n## 1. Định nghĩa dùng được\n\n**Trí tuệ nhân tạo** (AI) là khả năng của máy thực hiện những việc thường cần đến trí óc con người: nhận ra khuôn mặt, hiểu câu nói, dự đoán, đề xuất, tạo nội dung. Máy tính bỏ túi không được coi là AI vì nó chỉ làm đúng các bước đã định sẵn. Bộ lọc thư rác thì có, vì không ai viết đủ mọi quy tắc cho nó; nó **học từ ví dụ**.\n\n## 2. Sáu mốc và hai mùa đông\n\n| Năm | Chuyện gì xảy ra? | Bài học cho người làm tài chính |\n| :--- | :--- | :--- |\n| 1950 | Alan Turing hỏi: máy có thể suy nghĩ không? | Câu hỏi hay sống lâu hơn công nghệ |\n| 1956 | Hội thảo Dartmouth đặt tên \"trí tuệ nhân tạo\" | Kỳ vọng quá cao ngay từ đầu |\n| Thập niên 1970 và cuối 1980 | Hai \"mùa đông AI\": hứa nhiều, làm ít, vốn rút | Đừng mua lời hứa, hãy mua kết quả đo được |\n| 1997 | Deep Blue thắng nhà vô địch cờ vua Kasparov | Giỏi một việc không có nghĩa giỏi mọi việc |\n| 2012 | Học sâu tạo bước nhảy trong nhận dạng ảnh | Mở đường cho định danh khách hàng qua ảnh |\n| 2022 | ChatGPT ra mắt, AI tạo sinh đến với mọi người | Ai cũng dùng được, kể cả kẻ lừa đảo |\n\n## 3. Ba cách phân loại\n\n- **Theo phạm vi:** AI hẹp giỏi một việc, và mọi hệ thống đang dùng trong ngân hàng đều thuộc loại này; AI tổng quát ngang con người vẫn là mục tiêu tranh luận.\n- **Theo việc làm:** AI **dự đoán** trả về một con số hoặc nhãn (\"khả năng gian lận 87%\"). AI **tạo sinh** trả về nội dung mới (thư trả lời, bản tóm tắt). AI **tác nhân** tự lập các bước và dùng công cụ để hoàn thành việc.\n- **Theo rủi ro:** luật Việt Nam chia ba mức cao, trung bình, thấp. Bài 5.4 sẽ dùng cách này.\n\n> [!EXAMPLE] Ví dụ 1: Cùng một khoản vay, ba loại AI\n> **Dự đoán:** \"Xác suất không trả được nợ của hồ sơ này là 4%.\"\n>\n> **Tạo sinh:** \"Đây là bản nháp tờ trình một trang về hồ sơ vay của khách.\"\n>\n> **Tác nhân:** \"Tôi đã lấy sao kê, đối chiếu thuế, phát hiện thiếu giấy phép kinh doanh và soạn sẵn thư xin bổ sung. Anh duyệt gửi không?\"\n>\n> **Rút ra:** càng tự làm nhiều thì càng cần một người bấm duyệt ở đúng chỗ.\n\n> Nguồn: [Tạp chí Ngân hàng, Luật Trí tuệ nhân tạo và ngành ngân hàng, 4/2026](https://tapchinganhang.gov.vn/luat-tri-tue-nhan-tao-nam-2025-va-nhung-tac-dong-den-linh-vuc-ngan-hang-tai-viet-nam-17169.html). Các mốc lịch sử AI: kiến thức chung.",
      "config": {},
      "estimatedMinutes": 34,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i05_business",
      "moduleId": "ftc_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: AI trong kinh doanh: khi nào đáng tiền?",
      "summary": "Tính lợi ích thật của trợ lý AI và bài học từ Klarna.",
      "externalUrl": "https://www.youtube.com/watch?v=RgthlfuFong",
      "contentText": "> Câu hỏi của bài: **AI trả lời khách rẻ bằng một phần mười nhân viên. Vậy thay hết nhân viên thì lời gấp mười?**\n\nHọc xong bài này, bạn tính chi phí của một trợ lý AI gồm cả chi phí của câu trả lời tồi và quyết định chỗ nào nên giữ con người *(CLO1, CLO3, CLO4)*.\n\n## 1. Bốn nhóm ứng dụng\n\n| Nhóm | Ví dụ | Đo bằng gì? |\n| :--- | :--- | :--- |\n| **Hiểu khách** | Dự báo khách rời đi, gợi ý sản phẩm | Tỷ lệ khách ở lại |\n| **Phục vụ** | Trợ lý trả lời, tóm tắt cuộc gọi | Tỷ lệ giải quyết xong, khách phải hỏi lại |\n| **Vận hành** | Đọc chứng từ, dự báo tồn quỹ | Giờ công tiết kiệm, tỷ lệ sai |\n| **Quản rủi ro** | Phát hiện gian lận, theo dõi khoản vay | Tiền mất tránh được, báo nhầm |\n\n## 2. Bài toán trợ lý AI của Ví Mây\n\n> [!EXAMPLE] Ví dụ 2: Tiết kiệm trên giấy và tiết kiệm thật\n> Mỗi tháng có 10.000 yêu cầu hỗ trợ. Nhân viên xử lý một yêu cầu tốn 15.000 đồng, AI tốn 1.500 đồng.\n>\n> **Chỉ dùng người:** 10.000 × 15.000 = 150 triệu.\n>\n> **Trên giấy:** AI nhận tất cả, tự giải quyết 60%, chuyển 4.000 yêu cầu cho người: 15 + 60 = 75 triệu. Tiết kiệm một nửa.\n>\n> **Thật:** trong 6.000 yêu cầu \"đã giải quyết\", 1.000 khách không hài lòng và gọi lại gặp người: thêm 15 triệu. Trong đó 300 người bỏ ví, mỗi người đáng giá 240.000 đồng cả vòng đời: mất 72 triệu.\n>\n> **Tổng:** 75 + 15 + 72 = 162 triệu, **đắt hơn** dùng người.\n\nKết luận không phải là \"đừng dùng AI\". Nếu AI chỉ nhận câu dễ (hỏi số dư, đổi mật khẩu) và chuyển ngay câu về mất tiền cho người, số khách bỏ đi có thể gần bằng không, và khoản tiết kiệm một nửa trở thành thật. **Chọn đúng việc quan trọng hơn chọn đúng mô hình.**\n\n## 3. Klarna\n\nCông ty trả góp Klarna công bố đầu năm 2024 rằng trợ lý AI xử lý 2,3 triệu cuộc trò chuyện trong tháng đầu, bằng hai phần ba tổng số và ngang việc của 700 nhân viên. Tháng 5 năm 2025, công ty tuyển lại người để khách luôn có lựa chọn gặp nhân viên; giám đốc điều hành nói họ đã coi trọng chi phí quá mức. Nhưng AI **vẫn** xử lý hai phần ba yêu cầu. Bài học thật là **kết hợp**, không phải \"AI thất bại\".\n\n> [!WARNING] Lỗi hay gặp: Đọc tiêu đề rồi kết luận\n> Video của bài này có tiêu đề rất kịch tính. Khi gặp một câu chuyện như vậy, hãy tìm con số mà cả hai phía cùng thừa nhận, xem công ty có lợi gì khi công bố, và kiểm tra ngày. Kết luận của bạn nên chịu được câu hỏi: \"Nếu ngày mai công ty đổi ý lần nữa thì nhận định này còn đúng không?\"\n\n> Nguồn: [CX Dive, Klarna đầu tư lại vào nhân viên, 5/2025 (tiếng Anh)](https://www.customerexperiencedive.com/news/klarna-reinvests-human-talent-customer-service-AI/747586/). Bài toán Ví Mây là hư cấu.",
      "config": {},
      "estimatedMinutes": 38,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i05_banking",
      "moduleId": "ftc_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: AI trong ngân hàng",
      "summary": "Hành trình một khách hàng qua năm điểm chạm có AI và số liệu thật ở Việt Nam.",
      "externalUrl": "https://www.youtube.com/watch?v=1aD2Tj6ZY3M",
      "contentText": "> Câu hỏi của bài: **Từ lúc mở tài khoản đến lúc vay được tiền, bạn gặp AI mấy lần mà không biết?**\n\nHọc xong bài này, bạn chỉ ra năm điểm có AI trong ngân hàng và với mỗi điểm nêu lợi ích, rủi ro, người chịu trách nhiệm *(CLO1, CLO2, CLO3)*.\n\n| Bước | AI làm gì? | Rủi ro chính | Con người giữ phần nào? |\n| :--- | :--- | :--- | :--- |\n| **1. Mở tài khoản** | So khuôn mặt với ảnh trong chip căn cước | Ảnh giả, video giả | Xử lý trường hợp không khớp |\n| **2. Dùng hằng ngày** | Phân loại chi tiêu, nhắc hóa đơn | Gợi ý vay quá mức | Đặt giới hạn đạo đức cho gợi ý |\n| **3. Chuyển tiền** | Chấm điểm nghi ngờ trong chưa đầy một giây | Chặn nhầm lúc khẩn cấp | Đường dây mở chặn nhanh |\n| **4. Vay** | Ước lượng xác suất vỡ nợ, soạn tờ trình | Thiên lệch, khó giải thích | Quyết định và giải thích |\n| **5. Hỗ trợ và tuân thủ** | Trả lời, tóm tắt, rà soát rửa tiền | Bịa thông tin | Kiểm tra nguồn, ký tên |\n\n> [!EXAMPLE] Ví dụ 3: Tác nhân AI trong phòng chống tội phạm tài chính\n> **Trước:** theo McKinsey, 10 đến 15% nhân sự ngân hàng làm định danh khách và chống rửa tiền. Xác minh nguồn tiền của một khách phức tạp có thể mất tới 35 giờ.\n>\n> **Sau:** tác nhân AI chạy khoảng 60 việc nhỏ trong 15 đến 30 phút, với 3 điểm dừng để người kiểm tra; tổng thời gian xác minh giảm 30 đến 50%.\n>\n> **Đọc kỹ:** máy nhanh hơn nhiều lần nhưng cả quy trình chỉ giảm 30 đến 50%. Phần còn lại là thời gian người xem xét, và đó là phần **không nên** cắt.\n\nỞ Việt Nam, các ngân hàng công bố kết quả cảnh báo gian lận khá cụ thể: tính đến tháng 8 năm 2026, TPBank cảnh báo khoảng 52.000 giao dịch đáng ngờ và ngăn khoảng 300 tỷ đồng; đến cuối tháng 7 năm 2026, Agribank có hơn 247.000 cảnh báo, hơn 140.000 giao dịch được dừng hoặc hủy, trị giá hơn 491 tỷ đồng. Hãy đọc những con số này với một lưu ý: chúng là số do ngân hàng tự báo cáo, và \"dừng hoặc hủy\" gồm cả những lần cảnh báo nhầm.\n\n> [!TIP] Ba câu hỏi khi đi phỏng vấn hoặc thực tập ở ngân hàng\n> Hệ thống này gợi ý hay tự quyết? Ai được quyền không nghe theo máy, và có bị phạt không? Lần gần nhất mô hình sai, ngân hàng phát hiện bằng cách nào? Câu trả lời cho bạn biết ngân hàng dùng AI thật hay chỉ trưng bày.\n\n> Nguồn: [Thị trường Tài chính Tiền tệ, AI tác nhân chống tội phạm tài chính, 10/2026](https://thitruongtaichinhtiente.vn/ai-tac-nhan-mo-huong-moi-trong-phong-chong-toi-pham-tai-chinh-tai-ngan-hang-86650.html)",
      "config": {},
      "estimatedMinutes": 36,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i05_risk",
      "moduleId": "ftc_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.4: Mặt trái của AI và luật chơi mới",
      "summary": "Deepfake, ảo giác, thiên lệch và cách luật Việt Nam xếp mức rủi ro.",
      "externalUrl": "https://www.youtube.com/watch?v=DPSuOszL-To",
      "contentText": "> Câu hỏi của bài: **Mẹ bạn nhận cuộc gọi video: đúng mặt bạn, đúng giọng bạn, cần 15 triệu gấp. Mẹ nên làm gì?**\n\nHọc xong bài này, bạn nhận diện bốn rủi ro của AI trong tài chính, xếp một hệ thống vào đúng mức rủi ro theo luật và lập quy tắc an toàn cho gia đình *(CLO2, CLO3, CLO5, CLO6)*.\n\n## 1. Bốn rủi ro\n\n- **Giả mạo (deepfake):** AI bắt chước khuôn mặt và giọng nói từ vài đoạn video trên mạng.\n- **Ảo giác:** AI tạo sinh viết ra điều nghe rất thật nhưng không có. Trong tài chính, một lãi suất bịa là một lời hứa sai với khách.\n- **Thiên lệch:** học từ quá khứ không công bằng thì lặp lại bất công, như ở Bài 3.5.\n- **Tập trung:** nhiều ngân hàng cùng thuê một mô hình thì cùng sai một lúc.\n\n> [!EXAMPLE] Ví dụ 4: Quy tắc \"gọi lại\" của gia đình\n> **Bước 1:** tắt máy, dù mặt và giọng rất giống. **Bước 2:** tự bấm số đã lưu để gọi lại, không bấm số vừa gọi đến.\n>\n> **Bước 3:** hỏi một câu chỉ người nhà biết, đã thống nhất từ trước. **Bước 4:** nếu đã lỡ chuyển, gọi ngay tổng đài ngân hàng để yêu cầu phong tỏa và báo công an; từng phút đều quan trọng.\n>\n> **Vì sao hiệu quả:** deepfake giả được khuôn mặt, nhưng không giả được việc **bạn chủ động gọi đến đúng số**.\n\n## 2. Luật Việt Nam xếp mức rủi ro thế nào?\n\n**Luật Trí tuệ nhân tạo** (134/2025/QH15) có hiệu lực từ ngày 1 tháng 3 năm 2026. Hệ thống AI đã hoạt động trong lĩnh vực tài chính, ngân hàng có 18 tháng chuyển tiếp. Luật chia ba mức:\n\n| Mức | Ví dụ trong tài chính | Phải làm gì? |\n| :--- | :--- | :--- |\n| **Cao** | AI tự động quyết định cho vay từ 50 triệu đồng; tự động thực hiện giao dịch vượt ngưỡng | Đánh giá trước khi chạy, lưu nhật ký, người can thiệp được, dừng khẩn cấp |\n| **Trung bình** | Trợ lý trò chuyện, tư vấn tự động | Nói rõ cho khách biết đang nói chuyện với AI |\n| **Thấp** | Phân loại thư nội bộ | Khuyến khích theo chuẩn đạo đức |\n\nRiêng ngành ngân hàng, **Thông tư 53/2026/TT-NHNN** áp dụng từ ngày 15 tháng 11 năm 2026. Ý chính: AI không thay thế trách nhiệm của con người; hệ thống rủi ro cao phải được giám sát liên tục và con người phải dừng được nó. Ở châu Âu, nghĩa vụ cho AI chấm điểm tín dụng đã được lùi đến ngày 2 tháng 12 năm 2027.\n\n> [!WARNING] Đừng đưa dữ liệu khách hàng vào công cụ AI công cộng\n> Dán sao kê của khách vào một trợ lý AI miễn phí để \"tóm tắt cho nhanh\" có thể vừa vi phạm luật dữ liệu cá nhân vừa làm lộ bí mật ngân hàng. Khi thực tập, hãy hỏi trước công cụ nào được phép. Khi làm bài tập, thay tên bằng mã và đổi số liệu.\n\n> Nguồn: [Thị trường Tài chính Tiền tệ, Thông tư 53/2026, 10/2026](https://thitruongtaichinhtiente.vn/nhnn-ban-hanh-quy-dinh-ve-an-toan-quan-ly-rui-ro-khi-ung-dung-ai-trong-nganh-ngan-hang-86130.html); [Tạp chí Ngân hàng, Luật Trí tuệ nhân tạo và ngành ngân hàng, 4/2026](https://tapchinganhang.gov.vn/luat-tri-tue-nhan-tao-nam-2025-va-nhung-tac-dong-den-linh-vuc-ngan-hang-tai-viet-nam-17169.html); [FinTech Weekly, AI Act của châu Âu, 10/2026 (tiếng Anh)](https://www.fintechweekly.com/magazine/articles/psd3-fida-clarity-ai-act-fintech-regulation-waiting-room-2026)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Xếp vào dự đoán, tạo sinh hay tác nhân: (a) soạn email nhắc nợ; (b) cho điểm nghi ngờ gian lận; (c) tự gom sao kê, đối chiếu rồi soạn yêu cầu bổ sung.\n2. Trong Ví dụ 2, nếu chỉ 50 khách rời đi thay vì 300, tổng chi phí là bao nhiêu? Có đáng dùng AI không?\n3. Một ngân hàng để AI tự duyệt khoản vay 80 triệu đồng. Thuộc mức rủi ro nào, và phải có gì?\n4. Cùng gia đình đặt câu hỏi bí mật và viết quy tắc gọi lại dán cạnh điện thoại.\n\n*Đáp án: 1. (a) tạo sinh; (b) dự đoán; (c) tác nhân. 2. 75 + 15 + 12 = 102 triệu, vẫn rẻ hơn 150 triệu, nên đáng dùng. 3. Mức cao; đánh giá trước, nhật ký, người can thiệp và dừng khẩn cấp. 4. Bài mở.*",
      "config": {},
      "estimatedMinutes": 36,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i05_fc",
      "moduleId": "ftc_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Trí tuệ nhân tạo (8 thẻ)",
      "summary": "Khái niệm, ứng dụng, rủi ro và luật.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ftc_fc05_1",
            "front": "Trí tuệ nhân tạo",
            "back": "Máy làm được những việc thường cần trí óc con người, phần lớn nhờ học từ ví dụ"
          },
          {
            "id": "ftc_fc05_2",
            "front": "Mùa đông AI",
            "back": "Giai đoạn vốn rút đi vì kết quả không đạt lời hứa"
          },
          {
            "id": "ftc_fc05_3",
            "front": "AI tạo sinh",
            "back": "Tạo ra nội dung mới như văn bản, ảnh, giọng nói"
          },
          {
            "id": "ftc_fc05_4",
            "front": "AI tác nhân",
            "back": "Tự lập các bước và dùng công cụ để hoàn thành việc, cần điểm dừng cho người duyệt"
          },
          {
            "id": "ftc_fc05_5",
            "front": "Deepfake",
            "back": "Hình ảnh, giọng nói giả do AI tạo; chống bằng cách tự gọi lại số đã lưu"
          },
          {
            "id": "ftc_fc05_6",
            "front": "Ảo giác của AI",
            "back": "AI viết ra điều nghe thật nhưng không có"
          },
          {
            "id": "ftc_fc05_7",
            "front": "Ba mức rủi ro theo Luật Trí tuệ nhân tạo",
            "back": "Cao, trung bình, thấp"
          },
          {
            "id": "ftc_fc05_8",
            "front": "Thông tư 53/2026",
            "back": "Quy định an toàn, quản lý rủi ro AI trong ngân hàng, từ 15 tháng 11 năm 2026"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i05_quiz",
      "moduleId": "ftc_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Ứng dụng trí tuệ nhân tạo (8 câu • 13 phút)",
      "summary": "Kiểm tra phân loại, bài toán lợi ích, ứng dụng ngân hàng và rủi ro.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 13,
        "questions": [
          {
            "id": "ftc_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Hệ thống nào là AI tạo sinh?",
            "options": [
              {
                "id": "a",
                "text": "Mô hình cho điểm khả năng vỡ nợ"
              },
              {
                "id": "b",
                "text": "Máy đếm tiền"
              },
              {
                "id": "c",
                "text": "Công cụ soạn bản nháp thư trả lời khách"
              },
              {
                "id": "d",
                "text": "Bảng tính cộng doanh thu"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "AI tạo sinh tạo nội dung mới; mô hình chấm điểm là AI dự đoán.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "ftc_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Hai \"mùa đông AI\" nhắc người đầu tư điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Kỳ vọng vượt xa kết quả thì vốn sẽ rút, nên phải đòi kết quả đo được"
              },
              {
                "id": "b",
                "text": "AI chỉ hoạt động vào mùa hè"
              },
              {
                "id": "c",
                "text": "Không bao giờ nên đầu tư công nghệ"
              },
              {
                "id": "d",
                "text": "Máy tính mạnh thì luôn thành công"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cả hai lần đều do hứa nhiều hơn làm được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "ftc_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Mỗi tháng 5.000 yêu cầu; người xử lý 20.000 đồng, AI 2.000 đồng. AI nhận tất cả và chuyển 40% cho người. Chi phí tháng là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "10 triệu đồng"
              },
              {
                "id": "b",
                "text": "50 triệu đồng"
              },
              {
                "id": "c",
                "text": "40 triệu đồng"
              },
              {
                "id": "d",
                "text": "100 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "AI: 5.000 × 2.000 = 10 triệu. Người: 2.000 × 20.000 = 40 triệu. Cộng lại 50 triệu, chưa tính khách bỏ đi.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "ftc_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Bài học hợp lý nhất từ Klarna là gì?",
            "options": [
              {
                "id": "a",
                "text": "AI không làm được việc gì trong dịch vụ khách hàng"
              },
              {
                "id": "b",
                "text": "Phải thay toàn bộ nhân viên bằng AI"
              },
              {
                "id": "c",
                "text": "Chi phí là tiêu chí duy nhất"
              },
              {
                "id": "d",
                "text": "Để AI làm việc lặp lại, giữ con người cho việc khó và cho khách quyền chọn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "AI vẫn xử lý hai phần ba yêu cầu, còn công ty bổ sung người để giữ chất lượng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "ftc_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Máy nhanh hơn hàng chục lần nhưng thời gian xác minh khách chỉ giảm 30 đến 50%. Vì sao?",
            "options": [
              {
                "id": "a",
                "text": "Vì số liệu chắc chắn sai"
              },
              {
                "id": "b",
                "text": "Vì AI chỉ chạy vào ban đêm"
              },
              {
                "id": "c",
                "text": "Vì khách hàng không có tài khoản"
              },
              {
                "id": "d",
                "text": "Vì quy trình còn các điểm con người phải xem xét và quyết định"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tốc độ của cả quy trình phụ thuộc vào bước chậm nhất, và ở đây bước chậm là bước cần giữ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "ftc_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Theo quy định hiện hành, AI tự động quyết định khoản vay 60 triệu đồng thuộc mức rủi ro nào?",
            "options": [
              {
                "id": "a",
                "text": "Thấp"
              },
              {
                "id": "b",
                "text": "Trung bình"
              },
              {
                "id": "c",
                "text": "Cao"
              },
              {
                "id": "d",
                "text": "Không thuộc phạm vi luật"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Danh mục rủi ro cao gồm hệ thống tự động quyết định cấp tín dụng từ 50 triệu đồng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "ftc_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Bạn đang thực tập và cần tóm tắt 30 sao kê của khách trong một giờ. Cách nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Hỏi người hướng dẫn công cụ nào được phép và chỉ dùng công cụ đó"
              },
              {
                "id": "b",
                "text": "Dán vào trợ lý AI miễn phí rồi xóa lịch sử trò chuyện"
              },
              {
                "id": "c",
                "text": "Gửi qua email cá nhân để làm ở nhà"
              },
              {
                "id": "d",
                "text": "Nhờ bạn cùng lớp làm giúp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dữ liệu khách hàng chỉ được xử lý bằng công cụ và trong phạm vi được cho phép.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "ftc_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nhận cuộc gọi video từ \"sếp\" yêu cầu chuyển tiền gấp. Việc đầu tiên nên làm là gì?",
            "options": [
              {
                "id": "a",
                "text": "Yêu cầu sếp quay mặt sang bên rồi chuyển"
              },
              {
                "id": "b",
                "text": "Dừng cuộc gọi và tự gọi lại số nội bộ đã lưu để xác nhận"
              },
              {
                "id": "c",
                "text": "Chuyển một nửa trước cho chắc"
              },
              {
                "id": "d",
                "text": "Chuyển ngay vì đã nhìn thấy mặt"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Kiểm tra bằng một kênh khác do bạn chủ động mở là cách chắc nhất. Mẹo nhìn khuôn mặt nhanh chóng lỗi thời.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 13,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i05_present",
      "moduleId": "ftc_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, nhóm: Một vấn đề, hai giải pháp, một lựa chọn",
      "summary": "Tuần 3 đến 5: phỏng vấn, so sánh hai giải pháp fintech, vẽ dòng tiền và thuyết trình 12 phút.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-0 (không dùng AI khi trình bày và trả lời câu hỏi).** Khi chuẩn bị, nhóm được dùng AI để gợi ý cấu trúc và kiểm tra chính tả, nhưng số liệu, điều luật và lựa chọn giải pháp phải do nhóm tự làm. Trang chiếu cuối ghi rõ AI đã giúp việc gì.\n\n## Yêu cầu\n\nVẫn nhóm cũ, tuần 3 đến tuần 5. Đề tài **Một vấn đề, hai giải pháp, một lựa chọn** *(CLO1, CLO2, CLO3, CLO4, CLO5)*:\n\n1. **Tìm một vấn đề thật** quanh bạn: chủ trọ đối soát tiền phòng, tiểu thương vay vốn, người lớn tuổi sợ chuyển nhầm, câu lạc bộ thu quỹ. Phỏng vấn ít nhất hai người đang gặp vấn đề đó.\n2. **So sánh hai giải pháp fintech** đang có trên thị trường theo năm tiêu chí: giải quyết được bao nhiêu, chi phí, an toàn, pháp lý, ai bị bỏ lại.\n3. **Vẽ dòng tiền** của giải pháp được chọn: tiền đứng tên ai ở từng chặng, ai ghi sổ, ai chịu trách nhiệm khi có lỗi.\n4. **Tính một phép tính:** hòa vốn, chi phí mỗi giao dịch, tổn thất kỳ vọng hoặc giá của báo động nhầm. Ghi rõ số nào là thật, số nào là giả định.\n5. **Trình bày 12 phút, hỏi đáp 8 phút.** Mọi thành viên đều nói và đều trả lời được câu hỏi về cả bài.\n\n**Sản phẩm:** 10 đến 12 trang chiếu, bảng so sánh, sơ đồ dòng tiền, bảng phân công. Che tên và số tài khoản của người được phỏng vấn. Số trang và thời lượng là gợi ý của khóa mở; nếu học tại trường, hãy theo yêu cầu của giảng viên.\n\n> [!TIP] Để người bị vấn đề mở đầu\n> Trang chiếu đầu tiên nên là một câu trích từ người được phỏng vấn, không phải định nghĩa fintech. Người nghe sẽ muốn biết nhóm giúp được gì.\n\n> [!WARNING] Thử nghiệm bằng tiền thật\n> Không chuyển tiền thật, không mở ví bằng giấy tờ của người khác, không thử lỗ hổng của ứng dụng. Dùng ảnh minh họa công khai hoặc tự vẽ màn hình.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Nội dung đầy đủ và chính xác (CLO1, CLO2, CLO3)",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Có phỏng vấn, năm tiêu chí so sánh, sơ đồ dòng tiền và một phép tính đúng."
          },
          {
            "criterion": "Cấu trúc và tính trực quan (CLO4)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Mạch lạc từ vấn đề đến lựa chọn; trang chiếu ít chữ, bảng và sơ đồ dễ đọc."
          },
          {
            "criterion": "Kỹ năng trình bày, tương tác và thời gian (CLO4)",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Nói rõ, nhìn người nghe, cử chỉ tự nhiên, đúng 12 phút."
          },
          {
            "criterion": "Trả lời câu hỏi (CLO3)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Trả lời đúng trọng tâm, có dẫn chứng; nói thẳng khi chưa biết."
          },
          {
            "criterion": "Phối hợp nhóm (CLO4, CLO5)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Mọi thành viên đều nói và nắm toàn bài; bảng phân công khớp thực tế."
          }
        ]
      },
      "estimatedMinutes": 240,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i06_compete",
      "moduleId": "ftc_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Ngân hàng, fintech, bigtech: ai mạnh ở đâu?",
      "summary": "So sánh lợi thế, ba kiểu quan hệ và câu chuyện ngân hàng số.",
      "externalUrl": "https://www.youtube.com/watch?v=lr1nC9UB3T8",
      "contentText": "> Câu hỏi của bài: **Ngân hàng có tiền, fintech có tốc độ, bigtech có người dùng. Nếu được chọn một thứ, bạn chọn gì?**\n\nHọc xong bài này, bạn so sánh ba nhóm người chơi theo cùng tiêu chí và nêu được khi nào nên cạnh tranh, khi nào nên hợp tác *(CLO1, CLO2, CLO3)*.\n\n| Tiêu chí | Ngân hàng | Fintech | Bigtech |\n| :--- | :--- | :--- | :--- |\n| **Nguồn vốn** | Tiền gửi giá rẻ, có bảo hiểm | Vốn nhà đầu tư, đắt và có hạn | Lãi từ mảng khác |\n| **Niềm tin** | Cao, xây trong nhiều năm | Phải chứng minh từng ngày | Quen dùng, nhưng lo về dữ liệu |\n| **Tốc độ** | Chậm vì hệ thống cũ, nhiều quy định | Nhanh, tập trung một việc | Nhanh, quy mô lớn |\n| **Dữ liệu** | Sâu về dòng tiền | Hẹp nhưng chi tiết | Rộng về hành vi |\n| **Điểm yếu** | Trải nghiệm | Lợi nhuận và giấy phép | Bị soi vì quá lớn |\n\n## 1. Ba kiểu quan hệ\n\n- **Cạnh tranh:** cùng muốn giữ một khách hàng, như ví điện tử và ứng dụng ngân hàng cùng muốn là nơi bạn quét mã.\n- **Hợp tác:** ngân hàng cho mượn giấy phép và vốn, fintech mang khách và trải nghiệm, như Ví Mây ở Bài 1.4.\n- **Mua lại hoặc tự lập:** ngày 6 tháng 5 năm 2026, báo chí đưa tin Kredivo thâu tóm gần 100% ngân hàng số Timo; còn MSB chọn giữ lại TNEX.\n\n> [!EXAMPLE] Ví dụ 1: Nubank kiếm tiền thế nào?\n> **Quý 3 năm 2026:** 142,6 triệu khách hàng ở Brazil, Mexico và Colombia. Mỗi khách hoạt động mang về trung bình 17,7 USD một tháng, trong khi chi phí phục vụ chỉ 1,1 USD.\n>\n> **Tính thử:** 17,7 / 1,1 ≈ 16. Mỗi đồng chi để phục vụ khách mang về khoảng 16 đồng doanh thu. Nhưng con số này chưa trừ chi phí vốn và nợ xấu: tỷ lệ nợ quá hạn trên 90 ngày là 7,3%.\n>\n> **Rút ra:** lợi thế của ngân hàng số là chi phí phục vụ thấp, còn rủi ro tín dụng thì không ai được miễn.\n\nỞ Việt Nam, ngân hàng số Cake cho biết có hơn 7,6 triệu khách vào tháng 9 năm 2026 và có lãi sau khoảng 3,5 năm hoạt động. Điểm chung với Nubank: cả hai kiếm tiền chủ yếu từ **cho vay**, không phải từ phí chuyển tiền.\n\n> [!WARNING] Lỗi hay gặp: Đếm số tải về thay vì số người dùng thật\n> \"10 triệu người dùng\" có thể là số tải về, số đã đăng ký, hoặc số người giao dịch trong tháng. Ví Mây có 200.000 người đăng ký nhưng chỉ 80.000 người hoạt động. Khi so sánh hai công ty, hãy chắc rằng đang so cùng một loại số.\n\n> Nguồn: [Nu Holdings, kết quả quý 3 năm 2026, hồ sơ SEC (tiếng Anh)](https://www.sec.gov/Archives/edgar/data/1691493/000129281426005273/nupr3q26_6k.htm); [Vietnambiz, Timo và TNEX, 5/2026](https://vietnambiz.vn/kredivo-thau-tom-timo-msb-giu-lai-tnex-buoc-chuyen-minh-cua-thi-truong-ngan-hang-so-202658115844331.htm); [VnExpress, ngân hàng số Cake, 2026](https://vnexpress.net/cake-nhan-giai-ngan-hang-so-tot-nhat-viet-nam-2026-5118693.html). Nhận xét về nguồn thu của Cake là suy luận từ mô hình chung của ngân hàng số.",
      "config": {},
      "estimatedMinutes": 36,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i06_disrupt",
      "moduleId": "ftc_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Đột phá số và vai trò của quy chế",
      "summary": "Vì sao công ty lớn hay bị bất ngờ và luật đẩy hay cản đổi mới.",
      "externalUrl": "https://www.youtube.com/watch?v=qDrMAzCHFUU",
      "contentText": "> Câu hỏi của bài: **Ngân hàng lớn thấy ví điện tử từ rất sớm. Vì sao nhiều nơi vẫn phản ứng chậm?**\n\nHọc xong bài này, bạn giải thích cơ chế đột phá và phân tích một quy định theo hai chiều đẩy và cản *(CLO1, CLO2, CLO3)*.\n\n## 1. Đột phá không bắt đầu từ sản phẩm tốt hơn\n\nLý thuyết **đổi mới đột phá** của Clayton Christensen mô tả bốn bước. Người mới bắt đầu với sản phẩm **đơn giản và rẻ hơn**, phục vụ nhóm khách mà công ty lớn bỏ qua. Công ty lớn thấy nhóm này lãi thấp nên nhường. Người mới khá dần lên. Đến khi khách chính của công ty lớn cũng thấy \"đủ tốt\" thì đã muộn.\n\n> [!EXAMPLE] Ví dụ 2: Quét mã trả 20.000 đồng\n> **Bước 1:** máy quẹt thẻ đắt và có phí, nên người bán rau không dùng. Mã QR in trên tờ giấy phục vụ đúng nhóm này.\n>\n> **Bước 2:** giao dịch nhỏ, phí gần bằng không, trông chẳng đáng quan tâm. **Bước 3:** mã trở nên thống nhất, chuyển ngay, có loa báo tiền về.\n>\n> **Bước 4:** khách quẹt thẻ cũng chuyển sang quét mã. Người thắng lớn ở Việt Nam lại gồm cả các ngân hàng, vì họ cùng tham gia hạ tầng chung sớm.\n>\n> **Rút ra:** công ty lớn không nhất thiết thua. Họ thua khi **đứng ngoài**.\n\n## 2. Quy chế: chân ga hay chân phanh?\n\n| Quy định | Đẩy | Cản |\n| :--- | :--- | :--- |\n| Đối chiếu sinh trắc học | Mở tài khoản từ xa an toàn hơn, bớt tài khoản rác | Người lớn tuổi, máy cũ gặp khó |\n| Vốn tối thiểu 50 tỷ đồng cho ví | Loại công ty yếu, tăng niềm tin | Nhóm sinh viên khó tự lập ví |\n| 23 API chuẩn | Fintech nhỏ kết nối một lần, dùng nhiều ngân hàng | Ngân hàng tốn chi phí nâng cấp |\n| Hộp cát | Được thử hợp pháp | Thời gian chờ, phạm vi hẹp |\n\nChính phủ còn đẩy bằng **mục tiêu**. Đề án thanh toán không dùng tiền mặt giai đoạn 2026 đến 2030 đặt mục tiêu 95% người từ 15 tuổi có tài khoản và giá trị thanh toán không tiền mặt gấp 30 lần GDP vào năm 2030. Cuối năm 2025 hai con số là gần 89% và hơn 28 lần. Khoảng cách không còn xa về số lượng, nên cuộc đua sắp tới là về **chất lượng**: an toàn hơn, hữu ích hơn, đến được vùng xa.\n\n> [!TIP] Đọc luật như đọc bản đồ cơ hội\n> Mỗi nghĩa vụ mới tạo ra một nhu cầu mới. Khi ngân hàng phải đạt chuẩn API trước 1 tháng 3 năm 2027 và phải giám sát AI từ 15 tháng 11 năm 2026, họ cần người hiểu cả nghiệp vụ lẫn công nghệ. Đó là cơ hội việc làm của sinh viên tài chính biết đọc văn bản.\n\n> Nguồn: [Thời báo Ngân hàng, đề án thanh toán không tiền mặt 2026-2030](https://thoibaonganhang.vn/thanh-toan-khong-dung-tien-mat-dong-luc-thuc-day-tai-chinh-toan-dien-quoc-gia-giai-doan-2026-2030-191232.html). Lý thuyết đổi mới đột phá và câu chuyện mã QR: kiến thức chung.",
      "config": {},
      "estimatedMinutes": 34,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i06_experience",
      "moduleId": "ftc_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Trải nghiệm, không phải sản phẩm",
      "summary": "\"Công nghệ đầu tiên, ngân hàng thứ hai\", phễu mở tài khoản và cách bỏ bớt ma sát.",
      "externalUrl": "https://www.youtube.com/watch?v=k-tVdyxs4WM",
      "contentText": "> Câu hỏi của bài: **Không ai thức dậy và muốn \"một khoản vay thế chấp\". Vậy họ muốn gì?**\n\nHọc xong bài này, bạn viết lại một sản phẩm tài chính thành một trải nghiệm và dùng phễu để tìm chỗ khách bỏ cuộc *(CLO1, CLO3, CLO4)*.\n\n## 1. Hai khẩu hiệu và ý nghĩa\n\n**\"Công nghệ đầu tiên, ngân hàng thứ hai\"** không có nghĩa là bỏ nghiệp vụ. Nó nói về **thứ tự thiết kế**: hỏi \"khách đang làm gì, công nghệ cho phép giúp ngay lúc đó ra sao\", rồi mới hỏi \"mẫu biểu nào của ngân hàng\".\n\n**\"Trải nghiệm, không phải sản phẩm\"** là ý của Brett King trong bộ sách Bank 4,0: tài chính nên nằm trong ngữ cảnh cuộc sống, và mỗi chút ma sát đều làm mất doanh thu.\n\n| Sản phẩm | Khách thật sự muốn | Trải nghiệm |\n| :--- | :--- | :--- |\n| Vay mua nhà | Một chỗ ở vừa túi tiền | Vừa xem nhà vừa biết mình trả được bao nhiêu |\n| Thẻ tín dụng | Qua được cuối tháng | Báo trước 5 ngày: \"tuần này bạn sẽ thiếu 300.000 đồng\" |\n| Bảo hiểm du lịch | Yên tâm khi chuyến bay trễ | Máy bay trễ thì tiền tự về ví |\n\n## 2. Phễu mở tài khoản của Ví Mây\n\n> [!EXAMPLE] Ví dụ 3: Khách rơi ở đâu?\n> Trong một tháng: 10.000 người tải ứng dụng; 6.000 bắt đầu đăng ký; 3.600 xác minh được danh tính; 2.700 liên kết ngân hàng; 1.800 trả tiền lần đầu.\n>\n> **Tỷ lệ từng bước:** 60% → 60% → 75% → 66,7%. **Cả phễu:** 1.800 / 10.000 = 18%.\n>\n> **Sửa một chỗ:** bước xác minh danh tính hỏng nhiều vì ảnh chói và chữ hướng dẫn khó hiểu. Thêm hướng dẫn bằng hình, tỷ lệ tăng từ 60% lên 75%: 4.500 qua xác minh, 3.375 liên kết, 2.250 trả tiền lần đầu.\n>\n> **Rút ra:** thêm 450 khách mới mỗi tháng, tức 25%, mà không tốn thêm đồng quảng cáo nào.\n\n> [!WARNING] Lỗi hay gặp: Bỏ hết ma sát\n> Không phải ma sát nào cũng xấu. Bước xác nhận tên người nhận làm bạn chậm ba giây nhưng cứu bạn khỏi chuyển nhầm. Nút \"vay ngay\" quá trơn có thể đẩy người trẻ vào nợ. Hãy phân biệt **ma sát vô ích** (nhập lại thông tin đã có) và **ma sát bảo vệ** (dừng lại để nghĩ).\n\n> Nguồn: [The Financial Brand, trao đổi với Brett King về Bank 4,0 (tiếng Anh)](https://thefinancialbrand.com/news/open-banking/banking-fintech-disruption-innovation-digital-brett-king-81280). Số liệu phễu là hư cấu.",
      "config": {},
      "estimatedMinutes": 38,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i06_bank4",
      "moduleId": "ftc_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.4: Ngân hàng 4,0",
      "summary": "Bốn đời ngân hàng, thiết kế từ nguyên lý đầu tiên và chi nhánh sẽ ra sao.",
      "externalUrl": "https://www.youtube.com/watch?v=VAJ73Lq_Prk",
      "contentText": "> Câu hỏi của bài: **Nếu hôm nay mới phát minh ra ngân hàng, với điện thoại trong tay, ta có xây chi nhánh không?**\n\nHọc xong bài này, bạn phân biệt bốn đời ngân hàng, thiết kế một dịch vụ từ nguyên lý đầu tiên và đánh giá điều gì chưa phù hợp với Việt Nam *(CLO1, CLO2, CLO4, CLO6)*.\n\n| Đời | Ngân hàng ở đâu? | Dấu hiệu nhận ra |\n| :--- | :--- | :--- |\n| **1,0** | Ở chi nhánh | Sổ tiết kiệm, giờ làm việc, xếp hàng |\n| **2,0** | Ở máy ATM và trang web | Khách tự phục vụ, nhưng vẫn là mẫu biểu cũ |\n| **3,0** | Trong điện thoại | Ngân hàng là việc bạn làm, không phải nơi bạn đến |\n| **4,0** | Ở mọi nơi cần đến, gần như vô hình | Nhúng trong ứng dụng khác, do AI gợi ý đúng lúc |\n\nCách chia này theo tinh thần bộ sách của Brett King, được viết lại cho dễ hiểu. Một ngân hàng thật thường sống ở cả bốn đời cùng lúc: chi nhánh ở quê, ATM ở bệnh viện, ứng dụng trong điện thoại và API trong sàn thương mại điện tử.\n\n> [!EXAMPLE] Ví dụ 4: Thiết kế lại \"thẻ\" từ nguyên lý đầu tiên\n> **Cách thường làm:** thẻ nhựa đã có, nên làm thẻ đẹp hơn, rồi chụp ảnh thẻ cho vào điện thoại.\n>\n> **Từ nguyên lý đầu tiên:** bỏ cái thẻ đi và hỏi việc gì cần xảy ra: (1) biết đúng người trả; (2) biết đủ tiền; (3) chuyển an toàn. Điện thoại, khuôn mặt và mã QR làm được cả ba.\n>\n> **Kiểm tra:** ai bị bỏ lại? Người không có điện thoại thông minh. Vậy cần một phương án cho họ, như tài khoản Mobile Money dùng tin nhắn.\n\nVậy chi nhánh sẽ biến mất? Số lượng có thể giảm, nhưng việc của chi nhánh đổi từ **giao dịch** sang **tư vấn**: mua nhà, thừa kế, gỡ rối khi bị lừa. Cuối năm 2025 Việt Nam có hơn 10,6 triệu tài khoản Mobile Money, trong khi vẫn còn người trưởng thành chưa có tài khoản ngân hàng. Một lộ trình tốt không ép mọi người lên đời 4,0 cùng một ngày.\n\n> [!TIP] Đọc dự báo của chuyên gia nước ngoài\n> Sách Bank 4,0 xuất bản trước khi AI tạo sinh phổ biến và viết chủ yếu cho người đọc quốc tế. Hãy đọc với ba câu hỏi: điều gì đã đúng, điều gì chưa xảy ra, và điều gì ở Việt Nam đi con đường khác. Tự cập nhật lại sách mình đọc là một kỹ năng học suốt đời.\n\n> Nguồn: [The Financial Brand, Brett King về các đời ngân hàng (tiếng Anh)](https://thefinancialbrand.com/news/open-banking/banking-fintech-disruption-innovation-digital-brett-king-81280); [Thời báo Ngân hàng, số liệu tài khoản cuối năm 2025](https://thoibaonganhang.vn/thanh-toan-khong-dung-tien-mat-dong-luc-thuc-day-tai-chinh-toan-dien-quoc-gia-giai-doan-2026-2030-191232.html)",
      "config": {},
      "estimatedMinutes": 34,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i06_roadmap",
      "moduleId": "ftc_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.5: Lộ trình của Ví Mây: từ lỗ đến hòa vốn",
      "summary": "Kinh tế trên một khách, ba đòn bẩy và lộ trình 12 tháng có điểm dừng.",
      "externalUrl": "https://www.youtube.com/watch?v=WMCIksoiL0s",
      "contentText": "> Câu hỏi của bài: **Ví Mây đang lỗ 260 triệu mỗi tháng. Nên tăng tốc hay đóng cửa?**\n\nHọc xong bài này, bạn tính giá trị vòng đời khách, chi phí có một khách, thời gian hoàn vốn và lập lộ trình có điểm dừng *(CLO3, CLO4, CLO5)*.\n\n## 1. Kinh tế trên một khách\n\nLấy lại số từ Chương 1: thanh toán đem về 360 triệu đồng lãi gộp mỗi tháng, tài chính nhúng 280 triệu, và có 80.000 người dùng hoạt động.\n\n| Chỉ số | Cách tính | Kết quả |\n| :--- | :--- | :--- |\n| **Lãi gộp mỗi khách mỗi tháng** | (360 + 280) / 80.000 | 8.000 đồng |\n| **Thời gian ở lại** | 1 / 3,33% | khoảng 30 tháng |\n| **Giá trị vòng đời (LTV)** | 8.000 × 30 | 240.000 đồng |\n| **Chi phí có một khách (CAC)** | 162 triệu / 1.800 | 90.000 đồng |\n| **LTV / CAC** | 240.000 / 90.000 | 2,67 lần |\n| **Hoàn vốn** | 90.000 / 8.000 | 11,25 tháng |\n\nNhiều nhà đầu tư lấy mốc LTV gấp **3 lần** CAC làm quy tắc kinh nghiệm. Ví Mây ở mức 2,67, gần đạt. Nếu chỉ làm thanh toán, mỗi khách mang về 4.500 đồng một tháng, LTV là 135.000 đồng và tỷ lệ chỉ còn 1,5. Đây là lý do gần như mọi ví điện tử đều mở thêm dịch vụ tài chính.\n\n## 2. Ba đòn bẩy\n\n> [!EXAMPLE] Ví dụ 5: Kéo đòn nào trước?\n> **A. Giảm rơi ở phễu:** như Bài 6.3, cùng 162 triệu quảng cáo nay có 2.250 khách. CAC còn 72.000 đồng, tỷ lệ 3,33.\n>\n> **B. Giữ khách lâu hơn:** tỷ lệ bỏ đi mỗi tháng giảm từ 3,33% xuống 2,5%, khách ở lại 40 tháng, LTV 320.000 đồng, tỷ lệ 3,56.\n>\n> **C. Tăng quảng cáo gấp đôi:** tỷ lệ không cải thiện, còn tiền mặt cạn nhanh hơn.\n>\n> **Rút ra:** sửa A và B trước, rồi mới tăng quảng cáo. Đổ nước vào thùng thủng thì phải vá thùng đã.\n\n**Điểm hòa vốn:** chi phí cố định 900 triệu chia cho 8.000 đồng là 112.500 người dùng hoạt động, tức cần thêm 32.500 người. Con số này khiêm tốn hơn nhiều so với 200.000 người nếu chỉ sống bằng phí thanh toán ở Bài 1.3. Chi phí quảng cáo để có khách mới chưa nằm trong 900 triệu, nên phải cộng thêm khi lập ngân sách.\n\n## 3. Lộ trình 12 tháng có điểm dừng\n\n| Giai đoạn | Việc chính | Đi tiếp khi | Dừng khi |\n| :--- | :--- | :--- | :--- |\n| **Quý 1** | Sửa bước xác minh, đối soát tài khoản đảm bảo hằng ngày | Xác minh đạt 75% | Đối soát lệch quá 1 ngày chưa rõ lý do |\n| **Quý 2** | Trợ lý AI cho câu hỏi dễ, chuyển ngay việc mất tiền cho người | Khách phải gọi lại dưới 5% | Khách rời đi tăng |\n| **Quý 3** | Đạt chuẩn API, thêm một ngân hàng đối tác | Tỷ lệ bỏ đi còn 2,5% | Đối tác chậm hơn 60 ngày |\n| **Quý 4** | Mở rộng có kiểm soát | LTV gấp từ 3 lần CAC | Tiền mặt còn dưới 6 tháng |\n\n> [!WARNING] Đừng trộn lộ trình với lời hứa đầu tư\n> Lộ trình là kế hoạch để kiểm chứng, không phải cam kết lợi nhuận. Các con số Ví Mây là hư cấu để luyện tính, không dùng để định giá hay khuyên ai mua cổ phần công ty nào.\n\n> Nguồn: Các công thức LTV, CAC và mốc 3 lần: kiến thức chung trong ngành. Số liệu Ví Mây là hư cấu.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Một ví có lãi gộp 6.000 đồng mỗi khách mỗi tháng, tỷ lệ bỏ đi 4% một tháng, CAC 60.000 đồng. Tính LTV, tỷ lệ LTV/CAC và thời gian hoàn vốn.\n2. Phễu: 5.000 tải về, 2.500 đăng ký, 2.000 xác minh, 1.000 trả tiền lần đầu. Bước nào nên xem trước?\n3. Chọn một quy định ở Bài 4.3 và viết hai câu: nó đẩy gì, nó cản gì.\n4. Viết lại \"sổ tiết kiệm\" thành một trải nghiệm trong ba câu.\n\n*Đáp án: 1. LTV = 6.000 × 25 = 150.000 đồng; tỷ lệ 2,5; hoàn vốn 10 tháng. 2. Hai bước đều mất 50%: từ tải về đến đăng ký và từ xác minh đến trả tiền; nên xem bước cuối trước vì đó là những người đã bỏ công xác minh. 3 và 4. Bài mở.*",
      "config": {},
      "estimatedMinutes": 44,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i06_fc",
      "moduleId": "ftc_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Lộ trình và kinh tế trên một khách (8 thẻ)",
      "summary": "Cạnh tranh, trải nghiệm, Ngân hàng 4,0 và chỉ số.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ftc_fc06_1",
            "front": "Đổi mới đột phá",
            "back": "Bắt đầu từ sản phẩm đơn giản, rẻ cho nhóm khách bị bỏ qua, rồi tiến lên"
          },
          {
            "id": "ftc_fc06_2",
            "front": "Ngân hàng 4,0",
            "back": "Dịch vụ ngân hàng ở mọi nơi cần đến, nhúng và gần như vô hình"
          },
          {
            "id": "ftc_fc06_3",
            "front": "Nguyên lý đầu tiên",
            "back": "Bỏ hình thức cũ, hỏi việc gì thật sự cần xảy ra"
          },
          {
            "id": "ftc_fc06_4",
            "front": "LTV",
            "back": "Lãi gộp mỗi khách mỗi tháng × số tháng ở lại"
          },
          {
            "id": "ftc_fc06_5",
            "front": "CAC",
            "back": "Chi phí tiếp thị / số khách mới"
          },
          {
            "id": "ftc_fc06_6",
            "front": "Thời gian hoàn vốn",
            "back": "CAC / lãi gộp mỗi khách mỗi tháng"
          },
          {
            "id": "ftc_fc06_7",
            "front": "Phễu mở tài khoản",
            "back": "Số người còn lại sau từng bước, từ tải về đến giao dịch đầu tiên"
          },
          {
            "id": "ftc_fc06_8",
            "front": "Ma sát bảo vệ",
            "back": "Một bước dừng có ích, như xác nhận tên người nhận"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i06_quiz",
      "moduleId": "ftc_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Lộ trình cho ngân hàng và fintech (8 câu • 14 phút)",
      "summary": "Kiểm tra cạnh tranh, trải nghiệm, Ngân hàng 4,0 và các chỉ số.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "ftc_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong \"Ngân hàng 4,0\", ngân hàng nằm ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ ở chi nhánh lớn"
              },
              {
                "id": "b",
                "text": "Chỉ ở máy ATM"
              },
              {
                "id": "c",
                "text": "Được nhúng vào nơi khách cần, gần như vô hình"
              },
              {
                "id": "d",
                "text": "Chỉ trên trang web"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đời 4,0 nhấn mạnh tài chính nằm trong ngữ cảnh cuộc sống.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "ftc_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao công ty lớn thường nhường nhóm khách đầu tiên cho người mới?",
            "options": [
              {
                "id": "a",
                "text": "Vì nhóm này lãi thấp nên trông không đáng theo"
              },
              {
                "id": "b",
                "text": "Vì luật bắt buộc"
              },
              {
                "id": "c",
                "text": "Vì họ không biết công nghệ tồn tại"
              },
              {
                "id": "d",
                "text": "Vì nhóm này quá giàu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quyết định ấy hợp lý trong ngắn hạn, và chính vì thế nó nguy hiểm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "ftc_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Lãi gộp 10.000 đồng mỗi khách mỗi tháng, khách ở lại 24 tháng, CAC 80.000 đồng. Tỷ lệ LTV/CAC là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "8 lần"
              },
              {
                "id": "b",
                "text": "3 lần"
              },
              {
                "id": "c",
                "text": "2,4 lần"
              },
              {
                "id": "d",
                "text": "0,33 lần"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "LTV = 10.000 × 24 = 240.000. Chia cho 80.000 được 3.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "ftc_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bạn có 100 triệu để giúp Ví Mây. Tỷ lệ xác minh danh tính đang rất thấp. Nên chọn việc nào trước?",
            "options": [
              {
                "id": "a",
                "text": "Chạy quảng cáo gấp đôi"
              },
              {
                "id": "b",
                "text": "Đổi tên thương hiệu"
              },
              {
                "id": "c",
                "text": "Bỏ hẳn bước xác minh"
              },
              {
                "id": "d",
                "text": "Sửa bước xác minh rồi đo lại phễu"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Quảng cáo thêm khi phễu đang thủng là phí tiền; còn bỏ xác minh là vi phạm quy định.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "ftc_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Yêu cầu ngân hàng đạt chuẩn Open API vừa đẩy vừa cản như thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ đẩy, không ai tốn chi phí"
              },
              {
                "id": "b",
                "text": "Chỉ cản, vì cấm chia sẻ dữ liệu"
              },
              {
                "id": "c",
                "text": "Không ảnh hưởng đến ai"
              },
              {
                "id": "d",
                "text": "Giúp fintech nhỏ kết nối dễ hơn nhưng ngân hàng phải bỏ chi phí nâng cấp"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Một quy định thường có cả hai mặt; người phân tích giỏi nêu được cả hai.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "ftc_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Ma sát nào nên giữ lại?",
            "options": [
              {
                "id": "a",
                "text": "Nhập lại địa chỉ đã lưu"
              },
              {
                "id": "b",
                "text": "Chờ 3 ngày để đổi hình nền"
              },
              {
                "id": "c",
                "text": "Màn hình cho biết tổng số tiền phải trả trước khi vay"
              },
              {
                "id": "d",
                "text": "Điền cùng một mẫu đơn hai lần"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đó là ma sát bảo vệ, giúp khách quyết định có trách nhiệm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "ftc_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Quảng cáo ghi \"10 triệu người dùng\" nhưng thực tế là 10 triệu lượt tải, 2 triệu người hoạt động. Bạn đề nghị sửa thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Ghi rõ \"10 triệu lượt tải, 2 triệu người dùng hoạt động mỗi tháng\""
              },
              {
                "id": "b",
                "text": "Giữ nguyên vì ai cũng làm vậy"
              },
              {
                "id": "c",
                "text": "Đổi thành \"20 triệu người dùng\" cho nổi bật"
              },
              {
                "id": "d",
                "text": "Xóa mọi con số và không giải thích"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trung thực về số liệu là trách nhiệm với khách hàng và nhà đầu tư.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "ftc_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Sách Bank 4,0 viết trước khi AI tạo sinh phổ biến. Cách dùng tốt nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Không đọc sách cũ hơn một năm"
              },
              {
                "id": "b",
                "text": "Giữ các nguyên lý, rồi tự kiểm tra và cập nhật ví dụ, số liệu"
              },
              {
                "id": "c",
                "text": "Chép nguyên mọi dự báo vào bài"
              },
              {
                "id": "d",
                "text": "Chỉ xem hình bìa"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nguyên lý bền hơn ví dụ. Tự cập nhật là phần việc của người học suốt đời.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i06_essay",
      "moduleId": "ftc_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 3, cá nhân: Tiểu luận cuối kỳ",
      "summary": "Tuần 4 đến 6: tiểu luận 1.800 đến 2.500 từ về trải nghiệm khách hàng, hộp cát hoặc AI trong ngân hàng.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để hỏi lại khái niệm, gợi ý dàn ý và kiểm tra chính tả. Lập luận, số liệu, điều luật và câu chữ của bài phải là của bạn. Cuối bài ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nBài cá nhân, chọn đề ở tuần 4, nộp ở tuần 6. Viết tiểu luận **1.800 đến 2.500 từ** về một trong ba đề sau *(CLO1, CLO2, CLO3, CLO5, CLO6)*:\n\n- **Đề 1.** Một ngân hàng hoặc fintech ở Việt Nam đang chuyển từ \"sản phẩm\" sang \"trải nghiệm\" như thế nào?\n- **Đề 2.** Hộp cát theo Nghị định 94/2025 có giúp người vay nhỏ tiếp cận vốn an toàn hơn không?\n- **Đề 3.** AI trong một khâu của ngân hàng (định danh, chống gian lận, chấm điểm, hỗ trợ khách): lợi ích, rủi ro và ai chịu trách nhiệm?\n\n**Bố cục gợi ý:**\n\n1. **Mở đầu (10%):** câu hỏi của bài, phạm vi và vì sao đáng quan tâm.\n2. **Cơ sở lý luận (15%):** hai đến ba khái niệm thật sự dùng ở phần sau.\n3. **Thực trạng (35%):** dữ kiện có nguồn và ngày, ít nhất một bảng hoặc biểu đồ, một phép tính của chính bạn.\n4. **Giải pháp (25%):** hai đề xuất theo khung năm dòng ở Bài 4.5, nêu cả người được và người mất.\n5. **Kết luận và tự đánh giá (15%):** trả lời câu hỏi, nêu giới hạn, và một kế hoạch tự học trong ba tháng tới.\n\n**Nguồn:** ít nhất năm nguồn, trong đó có một văn bản pháp luật và một nguồn nước ngoài, trích dẫn theo APA 7. Với văn bản pháp luật, ghi cả ngày có hiệu lực.\n\n> [!TIP] Viết phần thực trạng trước\n> Khi đã có dữ kiện trong tay, bạn mới biết khái niệm nào cần giữ ở phần lý luận. Viết ngược như vậy giúp tránh năm trang định nghĩa không dùng đến.\n\n> [!WARNING] Nguồn do AI bịa ra\n> AI có thể tạo ra tên bài báo và số điều luật nghe rất thật. Hãy tự mở từng nguồn. Một nguồn không tồn tại làm mất độ tin cậy của cả bài.",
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
            "criterion": "Cơ sở lý luận (CLO1)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Hai đến ba khái niệm đúng và thật sự được dùng."
          },
          {
            "criterion": "Thực trạng (CLO2, CLO3)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Dữ kiện có nguồn và ngày, một bảng hoặc biểu đồ, một phép tính của chính mình."
          },
          {
            "criterion": "Giải pháp (CLO3)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Hai đề xuất làm được, nêu cả người được và người mất."
          },
          {
            "criterion": "Lập luận (CLO3)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Mỗi nhận định có bằng chứng, xét cả ý kiến trái chiều."
          },
          {
            "criterion": "Kết luận và tự đánh giá (CLO6)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Trả lời đúng câu hỏi, nêu giới hạn và kế hoạch tự học ba tháng."
          },
          {
            "criterion": "Hình thức và trích dẫn (CLO5)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Sạch lỗi, ít nhất năm nguồn theo APA 7, ghi rõ phần có AI hỗ trợ."
          }
        ]
      },
      "estimatedMinutes": 300,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_fintech_079062",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "ftc_i06_final_quiz",
      "moduleId": "ftc_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Công nghệ tài chính (Fintech) (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi nộp tiểu luận.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "ftc_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Fintech là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ là tiền mã hóa"
              },
              {
                "id": "b",
                "text": "Phần mềm kế toán của công ty"
              },
              {
                "id": "c",
                "text": "Việc dùng công nghệ để làm dịch vụ tài chính nhanh, rẻ hoặc dễ tiếp cận hơn"
              },
              {
                "id": "d",
                "text": "Một ngân hàng không có nhân viên"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tiền mã hóa chỉ là một phần nhỏ của fintech; trọng tâm là giải quyết một việc tài chính tốt hơn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ftc_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nhiều ví điện tử mở thêm cho vay và bảo hiểm?",
            "options": [
              {
                "id": "a",
                "text": "Vì phí thanh toán mỏng, khó bù chi phí cố định"
              },
              {
                "id": "b",
                "text": "Vì luật bắt mọi ví phải cho vay"
              },
              {
                "id": "c",
                "text": "Vì khách không còn trả tiền nữa"
              },
              {
                "id": "d",
                "text": "Vì bảo hiểm không có rủi ro"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thanh toán mang khách đến mỗi ngày, còn phần lớn lãi nằm ở dịch vụ đi kèm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ftc_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Một ví có 50.000 người hoạt động, mỗi người trả 8 lần một tháng, mỗi lần 100.000 đồng. Ví giữ lại 0,3% giá trị giao dịch. Lãi gộp một tháng là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "12 triệu đồng"
              },
              {
                "id": "b",
                "text": "120 triệu đồng"
              },
              {
                "id": "c",
                "text": "1,2 tỷ đồng"
              },
              {
                "id": "d",
                "text": "400 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "50.000 × 8 × 100.000 = 40 tỷ đồng; nhân 0,3% được 120 triệu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ftc_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Điểm khác nhau cốt lõi giữa số dư ví điện tử và tiền gửi ngân hàng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Ví dùng USD, ngân hàng dùng VND"
              },
              {
                "id": "b",
                "text": "Tiền trong ví luôn sinh lãi cao hơn"
              },
              {
                "id": "c",
                "text": "Không có khác biệt nào"
              },
              {
                "id": "d",
                "text": "Tiền gửi ngân hàng được bảo hiểm tiền gửi, số dư ví thì không trực tiếp được"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Số dư ví được bảo vệ bằng tài khoản đảm bảo tại ngân hàng, là một cơ chế khác.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ftc_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Ở Việt Nam, tài sản mã hóa có phải là tiền pháp định không?",
            "options": [
              {
                "id": "a",
                "text": "Có, ngang với đồng Việt Nam"
              },
              {
                "id": "b",
                "text": "Có, nhưng chỉ ở TP. Hồ Chí Minh"
              },
              {
                "id": "c",
                "text": "Có, nếu người bán đồng ý"
              },
              {
                "id": "d",
                "text": "Không; đó là một loại tài sản số, không phải đồng tiền do Nhà nước phát hành"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Luật công nhận tài sản số là tài sản, khác với việc công nhận nó là tiền.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ftc_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Nhận định \"đã ghi trên chuỗi khối thì chắc chắn đúng\" sai ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "Chuỗi khối ai cũng sửa được dễ dàng"
              },
              {
                "id": "b",
                "text": "Chuỗi khối chỉ lưu được hình ảnh"
              },
              {
                "id": "c",
                "text": "Chuỗi khối giữ cho dữ liệu khó bị sửa, nhưng không kiểm tra dữ liệu lúc nhập có đúng không"
              },
              {
                "id": "d",
                "text": "Nhận định này hoàn toàn đúng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Dữ liệu sai được ghi vào thì vẫn sai, chỉ là khó xóa hơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ftc_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Hệ thống bắt được 180 trong 200 giao dịch gian lận và chặn nhầm 1.620 giao dịch tốt. Độ chuẩn khi báo động (precision) là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "10%"
              },
              {
                "id": "b",
                "text": "90%"
              },
              {
                "id": "c",
                "text": "81%"
              },
              {
                "id": "d",
                "text": "1%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "180 / (180 + 1.620) = 10%. Con số 90% là độ phủ (recall): 180 / 200.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ftc_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Khoản vay 30 triệu đồng, xác suất vỡ nợ 5%, tỷ lệ mất khi vỡ nợ 40%. Tổn thất kỳ vọng là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "1,5 triệu đồng"
              },
              {
                "id": "b",
                "text": "0,6 triệu đồng"
              },
              {
                "id": "c",
                "text": "12 triệu đồng"
              },
              {
                "id": "d",
                "text": "6 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "30 × 5% × 40% = 0,6 triệu đồng. Con số 1,5 triệu quên nhân tỷ lệ mất.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ftc_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Theo Nghị định 94/2025, nhận định nào đúng về hộp cát?",
            "options": [
              {
                "id": "a",
                "text": "Ai tham gia cũng được miễn mọi luật"
              },
              {
                "id": "b",
                "text": "Nhà nước bảo đảm tiền của người cho vay"
              },
              {
                "id": "c",
                "text": "Thử nghiệm có thời hạn, phải có giấy chứng nhận và chỉ trong lãnh thổ Việt Nam"
              },
              {
                "id": "d",
                "text": "Thời hạn là vô hạn"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thời gian thử tối đa 2 năm, có thể gia hạn; người tham gia vẫn phải tuân thủ luật khác.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ftc_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao một văn bản ghi \"có hiệu lực từ 1 tháng 3 năm 2027\" không được viết là \"hiện hành\" vào tháng 12 năm 2026?",
            "options": [
              {
                "id": "a",
                "text": "Vì văn bản chưa được ký"
              },
              {
                "id": "b",
                "text": "Vì văn bản chỉ dành cho nước ngoài"
              },
              {
                "id": "c",
                "text": "Vì năm 2027 là năm nhuận"
              },
              {
                "id": "d",
                "text": "Vì trước ngày hiệu lực, quy định cũ vẫn áp dụng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Luôn đọc điều khoản hiệu lực và chuyển tiếp trước khi áp dụng một văn bản.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ftc_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Luật Trí tuệ nhân tạo của Việt Nam chia hệ thống AI theo điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Theo mức rủi ro: cao, trung bình, thấp"
              },
              {
                "id": "b",
                "text": "Theo giá bán"
              },
              {
                "id": "c",
                "text": "Theo quốc gia sản xuất"
              },
              {
                "id": "d",
                "text": "Theo số người dùng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Rủi ro càng cao thì nghĩa vụ càng nhiều.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ftc_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Điểm khác nhau giữa AI dự đoán và AI tạo sinh là gì?",
            "options": [
              {
                "id": "a",
                "text": "AI dự đoán luôn đúng, AI tạo sinh luôn sai"
              },
              {
                "id": "b",
                "text": "Một bên trả về con số hoặc nhãn, một bên tạo ra nội dung mới"
              },
              {
                "id": "c",
                "text": "AI tạo sinh không cần dữ liệu"
              },
              {
                "id": "d",
                "text": "Chỉ ngân hàng được dùng AI dự đoán"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Vì đầu ra khác nhau nên cách kiểm tra cũng khác: một bên đo sai số, một bên phải đối chiếu nguồn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ftc_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bạn chọn giữa hai trợ lý AI. A rẻ hơn 20 triệu mỗi tháng nhưng khiến thêm 200 khách bỏ đi, mỗi khách có giá trị vòng đời 240.000 đồng. Chọn thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Chọn A, vì rẻ hơn luôn tốt hơn"
              },
              {
                "id": "b",
                "text": "Chọn B, vì A làm mất 48 triệu để tiết kiệm 20 triệu"
              },
              {
                "id": "c",
                "text": "Chọn A, vì khách bỏ đi không tốn tiền"
              },
              {
                "id": "d",
                "text": "Không thể tính được"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "200 × 240.000 = 48 triệu đồng, lớn hơn khoản tiết kiệm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ftc_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Phễu mở tài khoản: 8.000 người tải, 4.000 đăng ký, 1.000 xác minh được, 900 trả tiền lần đầu. Nhóm nên ưu tiên sửa bước nào?",
            "options": [
              {
                "id": "a",
                "text": "Trả tiền lần đầu"
              },
              {
                "id": "b",
                "text": "Tải ứng dụng"
              },
              {
                "id": "c",
                "text": "Xác minh danh tính, vì chỉ 25% đi qua"
              },
              {
                "id": "d",
                "text": "Không cần sửa bước nào"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Các bước lần lượt giữ được 50%, 25% và 90%. Bước 25% là chỗ rò lớn nhất.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ftc_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Cách phân công nào giúp nhóm lựa chọn giải pháp fintech tốt hơn?",
            "options": [
              {
                "id": "a",
                "text": "Một người làm hết, cả nhóm ký tên"
              },
              {
                "id": "b",
                "text": "Ai cũng tìm cùng một thông tin"
              },
              {
                "id": "c",
                "text": "Chọn giải pháp trước, tìm lý do sau"
              },
              {
                "id": "d",
                "text": "Chia vai người dùng, công nghệ, pháp lý, tài chính rồi phản biện chéo trước khi chốt"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Một giải pháp fintech chỉ đứng vững khi qua được cả bốn góc nhìn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ftc_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Bạn làm ở công ty cho vay và biết màn hình đang giấu phí trễ hạn trong chữ rất nhỏ. Bạn làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Báo bằng văn bản cho bộ phận phụ trách và đề xuất ghi rõ tổng số tiền phải trả"
              },
              {
                "id": "b",
                "text": "Im lặng vì doanh số đang tăng"
              },
              {
                "id": "c",
                "text": "Chỉ nói với bạn bè để họ tránh"
              },
              {
                "id": "d",
                "text": "Tự sửa màn hình mà không báo ai"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Minh bạch với khách là trách nhiệm nghề nghiệp, và báo đúng kênh giúp sửa được tận gốc.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ftc_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Việc nào thể hiện trách nhiệm với dữ liệu khách hàng?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ thu dữ liệu cần thiết, nói rõ mục đích và cho khách rút lại sự đồng ý"
              },
              {
                "id": "b",
                "text": "Thu càng nhiều càng tốt để dành"
              },
              {
                "id": "c",
                "text": "Bán danh bạ của khách cho đối tác"
              },
              {
                "id": "d",
                "text": "Đưa dữ liệu thật vào bài thuyết trình cho sinh động"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thu ít hơn cũng có nghĩa là mất ít hơn khi có sự cố.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ftc_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Một ứng dụng quảng cáo \"cho vay ngang hàng, lãi 20% mỗi năm, được Nhà nước bảo lãnh\". Bước kiểm tra đầu tiên hợp lý là gì?",
            "options": [
              {
                "id": "a",
                "text": "Hỏi bạn bè đã nhận lãi chưa"
              },
              {
                "id": "b",
                "text": "Tra danh sách giấy chứng nhận thử nghiệm trên trang Ngân hàng Nhà nước và nhớ rằng Nhà nước không bảo lãnh khoản vay này"
              },
              {
                "id": "c",
                "text": "Gửi thử một khoản lớn"
              },
              {
                "id": "d",
                "text": "Đếm số sao trên cửa hàng ứng dụng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Lời hứa \"được Nhà nước bảo lãnh\" tự nó đã là dấu hiệu đáng ngờ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ftc_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Số liệu fintech trong bài bạn viết hôm nay sẽ cũ sau vài tháng. Cách làm nào thể hiện thói quen học suốt đời?",
            "options": [
              {
                "id": "a",
                "text": "Không dùng số liệu nữa"
              },
              {
                "id": "b",
                "text": "Ghi \"theo internet\" cho nhanh"
              },
              {
                "id": "c",
                "text": "Ghi nguồn và ngày của từng số, đặt lịch kiểm tra lại định kỳ"
              },
              {
                "id": "d",
                "text": "Chờ sách giáo khoa bản mới"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Có nguồn và ngày thì cập nhật chỉ mất vài phút.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ftc_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Bạn muốn làm việc trong fintech nhưng chưa biết đọc bảng dữ liệu. Kế hoạch nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Mua một khóa học đắt tiền rồi để đó"
              },
              {
                "id": "b",
                "text": "Chờ công ty đào tạo"
              },
              {
                "id": "c",
                "text": "Chỉ ghi \"biết phân tích dữ liệu\" vào hồ sơ"
              },
              {
                "id": "d",
                "text": "Mỗi tuần luyện 2 giờ với một bộ dữ liệu nhỏ, tự kiểm tra sau một tháng và điều chỉnh"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Kế hoạch tốt có việc cụ thể, thời gian và điểm tự kiểm tra.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 8
    }
  ],
  "announcements": [
    {
      "id": "ftc_ann_welcome",
      "classId": "public_lms_fintech_079062",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Công nghệ tài chính (079062)!",
      "content": "Khóa học có 6 chương trong 6 tuần, bám theo đề cương 079062. Hãy đọc bài hướng dẫn học, chép bảng công thức, rồi vào Chương 1 để gặp Ví Mây. Mọi bài tập đều không cần tiền thật. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-27T12:00:00Z"
    }
  ]
}
FTC_SEED_JSON;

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
