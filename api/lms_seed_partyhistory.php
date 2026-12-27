<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Lịch sử Đảng Cộng sản Việt Nam (075583)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/partyHistoryLmsSeed.ts (7 modules, 45 published items).
 */

function ensurePartyHistoryFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_cpvhist_075583';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            // Bản đầu tiên ghi nhầm "v2,2" trong mô tả: gặp chuỗi đó thì nạp lại một lần
            $v2Chk = $pdo->prepare(
                "SELECT 1 FROM lms_items i JOIN lms_classes c ON c.id = i.class_id
                 WHERE i.id = ? AND c.description NOT LIKE '%LMS v2,2%' LIMIT 1"
            );
            $v2Chk->execute(['cph_i06_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'CPH_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_cpvhist_075583",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "075583",
    "title": "Lịch sử Đảng Cộng sản Việt Nam (075583) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 075583 (2 tín chỉ, 6 tuần). Gồm 27 bài giảng ngắn, 27 video, 52 flashcard, 68 câu trắc nghiệm và 2 bài tập. Nội dung đi từ những con đường cứu nước trước năm 1930 đến Đại hội XIV (2026) và năm bài học lớn. Mỗi bài mở bằng một câu hỏi mà người trong cuộc phải trả lời, có tư liệu kèm nguồn, nói cả thành tựu lẫn sai lầm đã được thừa nhận.",
    "semester": "2 Tín chỉ • 100 giờ • Miễn phí",
    "joinCode": "LSDG01",
    "coverTheme": "ocean-indigo",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "30 giờ có hướng dẫn + 70 giờ tự học (Tổng 100 giờ • 2 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1): Vận dụng kiến thức của môn học để đánh giá tác động của các đường lối, chủ trương, chính sách hiện hành của Đảng vào việc xây dựng chủ nghĩa xã hội, giải quyết các vấn đề đương đại.",
        "CLO2 (S1): Giao tiếp hiệu quả bằng văn bản, lời nói để trình bày các vấn đề lịch sử, chính trị của Đảng một cách rõ ràng, mạch lạc và thuyết phục.",
        "CLO3 (S1): Nhận thức và đánh giá các sự kiện lịch sử, chính trị trong bối cảnh xã hội đa chiều, tôn trọng sự khác biệt, góp phần xây dựng môi trường hòa hợp, đoàn kết.",
        "CLO4 (A2): Tự xác định và đánh giá năng lực bản thân trong nghiên cứu và áp dụng kiến thức vào tình huống thực tế, đưa ra giải pháp trong bối cảnh nghề nghiệp.",
        "CLO5 (A2): Phát triển khả năng đổi mới sáng tạo trong phân tích vấn đề lịch sử, chính trị, tự giác cập nhật kiến thức và vận dụng tư tưởng của Đảng vào vấn đề hiện tại."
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
          "topic": "Bài 1: Bài mở đầu",
          "activity": "Trên lớp. Bài 1.1 đến 1.3, flashcard, quiz."
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Bài 2: Đảng ra đời và lãnh đạo giành chính quyền (1930 - 1945)",
          "activity": "Trực tuyến. Bài 2.1 đến 2.6, flashcard, quiz. Lập nhóm, chọn một quyết định lịch sử và tìm ba nguồn."
        },
        {
          "week": "Tuần 3 (25g)",
          "topic": "Bài 3: Lãnh đạo xây dựng, bảo vệ chính quyền và kháng chiến chống Pháp (1945 - 1954)",
          "activity": "Trực tuyến. Bài 3.1 đến 3.4, flashcard, quiz. Trình bày Bài tập 1 của nhóm."
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Bài 4: Xây dựng miền Bắc và kháng chiến chống Mỹ, cứu nước (1954 - 1975)",
          "activity": "Trực tuyến. Bài 4.1 đến 4.5, flashcard, quiz. Chọn chủ trương cho Bài tập 2."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Bài 5: Cả nước quá độ lên chủ nghĩa xã hội và bảo vệ Tổ quốc (1975 - 1986)",
          "activity": "Trên lớp. Bài 5.1 đến 5.4, flashcard, quiz. Trắc nghiệm giữa kỳ (20%). Phỏng vấn cho Bài tập 2."
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Bài 6: Lãnh đạo công cuộc đổi mới (từ 1986 đến nay)",
          "activity": "Trực tuyến. Bài 6.1 đến 6.5, flashcard, quiz. Nộp Bài tập 2 và làm đề tổng hợp trước khi thi cuối kỳ (60%)."
        }
      ],
      "capstoneScenario": {
        "title": "Từ một quyết định lịch sử đến một gia đình hôm nay",
        "description": "Nhóm dựng lại một quyết định của Đảng giai đoạn 1930 - 1954 bằng ít nhất ba nguồn. Sau đó, mỗi người chọn một chủ trương từ năm 1975 đến nay, phỏng vấn một nhân chứng và đối chiếu câu chuyện với số liệu.",
        "deliverables": [
          "Phiếu đọc nguồn và bảng \"khi ấy, bây giờ\" (Tuần 2)",
          "Bài trình bày và thảo luận nhóm (Tuần 3)",
          "Bài viết cá nhân 900 đến 1.200 từ (Tuần 6)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Đảng Cộng sản Việt Nam qua các kỳ đại hội, Tỉnh ủy Thái Nguyên",
          "url": "https://thainguyen.dcs.vn/xay-dung-dang/cong-tac-to-chuc/dang-cong-san-viet-nam-qua-cac-ky-dai-hoi-1441.html",
          "category": "Tư liệu lịch sử"
        },
        {
          "name": "Đại hội VI khởi xướng đổi mới, Bộ Công Thương",
          "url": "https://moit.gov.vn/tin-tuc/dai-hoi-vi-cua-dang-khoi-xuong-va-lanh-dao-su-nghiep-doi-moi-dat-nuoc.html",
          "category": "Tư liệu lịch sử"
        },
        {
          "name": "Chính phủ nhiệm kỳ 1987 - 1992, Cổng Thông tin điện tử Chính phủ",
          "url": "https://chinhphu.vn/giai-doan-1986-2003-muoi-tam-nam-su-nghiep-doi-moi/i-chinh-phu-nhiem-ky-quoc-hoi-khoa-viii-1987-1992-2916",
          "category": "Tư liệu lịch sử"
        },
        {
          "name": "Nghị quyết Đại hội XIV, Báo điện tử Chính phủ",
          "url": "https://xaydungchinhsach.chinhphu.vn/toan-van-nghi-quyet-dai-hoi-dai-bieu-toan-quoc-lan-thu-xiv-cua-dang-119260206221643667.htm",
          "category": "Văn kiện"
        },
        {
          "name": "Cương lĩnh chính trị của Đảng, Thư viện tỉnh Quảng Ngãi",
          "url": "https://thuvientinh.quangngai.gov.vn/wp-content/uploads/2020/10/cuonglinhchinhtri.pdf",
          "category": "Văn kiện"
        },
        {
          "name": "Dự thảo báo cáo tổng kết 40 năm đổi mới, Báo điện tử Chính phủ",
          "url": "https://xaydungchinhsach.chinhphu.vn/toan-van-du-thao-bao-cao-tong-ket-mot-so-van-de-ly-luan-va-thuc-tien-ve-cong-cuoc-doi-moi-theo-dinh-huong-xa-hoi-chu-nghia-trong-40-nam-qua-o-viet-nam-11925101609232867.htm",
          "category": "Số liệu, tổng kết"
        },
        {
          "name": "GDP quý III và 9 tháng năm 2026, Cục Thống kê",
          "url": "https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/10/tang-truong-gdp-quy-iii-va-9-thang-nam-2026-ba-dong-luc-tao-da-cho-muc-tieu-tang-truong-cao/",
          "category": "Số liệu, tổng kết"
        }
      ]
    },
    "createdAt": "2026-12-27T12:00:00Z",
    "updatedAt": "2026-12-27T12:00:00Z"
  },
  "modules": [
    {
      "id": "cph_m00",
      "classId": "public_lms_cpvhist_075583",
      "title": "Tổng quan & Định hướng học tập (075583)",
      "description": "Lộ trình 6 tuần (100 giờ), giáo trình, phiếu học tập và cách đánh giá.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "cph_m01",
      "classId": "public_lms_cpvhist_075583",
      "title": "Bài 1: Bài mở đầu",
      "description": "Tuần 1 • CLO1 đến CLO5 • Đối tượng, phương pháp và các mốc lớn của môn học",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "cph_m02",
      "classId": "public_lms_cpvhist_075583",
      "title": "Bài 2: Đảng ra đời và lãnh đạo giành chính quyền (1930 - 1945)",
      "description": "Tuần 2 • CLO1 đến CLO5 • Các con đường cứu nước, Cương lĩnh đầu tiên, ba cao trào và Cách mạng Tháng Tám",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "cph_m03",
      "classId": "public_lms_cpvhist_075583",
      "title": "Bài 3: Lãnh đạo xây dựng, bảo vệ chính quyền và kháng chiến chống Pháp (1945 - 1954)",
      "description": "Tuần 3 • CLO1 đến CLO5 • Giữ chính quyền, đường lối kháng chiến, Điện Biên Phủ và Bài tập 1 của nhóm",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "cph_m04",
      "classId": "public_lms_cpvhist_075583",
      "title": "Bài 4: Xây dựng miền Bắc và kháng chiến chống Mỹ, cứu nước (1954 - 1975)",
      "description": "Tuần 4 • CLO1 đến CLO5 • Hai nhiệm vụ chiến lược, vừa đánh vừa đàm và mùa xuân 1975",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "cph_m05",
      "classId": "public_lms_cpvhist_075583",
      "title": "Bài 5: Cả nước quá độ lên chủ nghĩa xã hội và bảo vệ Tổ quốc (1975 - 1986)",
      "description": "Tuần 5 • CLO1 đến CLO5 • Thống nhất nhà nước, bảo vệ biên giới, thời bao cấp và ba bước đột phá",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "cph_m06",
      "classId": "public_lms_cpvhist_075583",
      "title": "Bài 6: Lãnh đạo công cuộc đổi mới (từ 1986 đến nay)",
      "description": "Tuần 6 • CLO1 đến CLO5 • Đại hội VI, hai cương lĩnh, hội nhập, xây dựng Đảng, Đại hội XIV, Bài tập 2 và đề tổng hợp",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i00_guide",
      "moduleId": "cph_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 6 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 075583, cách học mỗi bài và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn kể được câu chuyện từ năm 1930 đến nay theo **nguyên nhân và kết quả**, đánh giá được một chủ trương bằng tư liệu, trình bày điều đó mạch lạc với người có quan điểm khác mình và cập nhật được những thay đổi mới nhất.\n\nKhóa học bám theo đề cương **Lịch sử Đảng Cộng sản Việt Nam (075583)**, 2 tín chỉ, **100 giờ**: 30 giờ có hướng dẫn (10 giờ trên lớp, 20 giờ trực tuyến) và 70 giờ tự học, trong 6 tuần. Đề cương xếp môn này sau Chủ nghĩa xã hội khoa học.\n\n**Tài liệu theo đề cương:**\n\n- Bộ Giáo dục và Đào tạo, *Giáo trình Lịch sử Đảng Cộng sản Việt Nam* (dành cho bậc đại học hệ không chuyên lý luận chính trị), NXB Chính trị quốc gia Sự thật. Đề cương ghi năm 2019; bản in được dùng rộng rãi hiện nay là năm 2021. Hãy hỏi giảng viên lớp bạn dùng bản nào.\n- Nguyễn Trọng Phúc (2022), *Hỏi - Đáp môn Lịch sử Đảng Cộng sản Việt Nam*, NXB Chính trị quốc gia Sự thật.\n\nBài giảng, ví dụ và câu hỏi ở đây do ban biên tập **tự soạn** từ nguồn công khai, có ghi nguồn ở từng bài, không chép từ sách. Khi có khác biệt, hãy theo giáo trình và giảng viên của bạn.\n\n**Hai chỗ khóa này điều chỉnh so với đề cương.** Đề cương ghi Bài 4 là 1945 - 1975, trùng với Bài 3, nên ở đây Bài 4 bắt đầu từ năm 1954. Đề cương dừng ở năm 2018, nên Bài 6 viết tiếp đến Đại hội XIV (2026).\n\n**Về cách trình bày:** bài học theo cách đánh giá của giáo trình, đồng thời nói rõ những sai lầm đã được chính Đảng thừa nhận và những chỗ các nguồn ghi khác nhau. Bạn được khuyến khích đặt câu hỏi, miễn là có căn cứ.\n\n## 2. Học mỗi bài thế nào?\n\n1. **Đọc câu hỏi đầu bài** và viết câu trả lời của bạn trong một phút.\n2. **Xem video**, ghi ba mốc thời gian. Video do các kênh bên ngoài thực hiện, có thể khác bài học vài chỗ. Gặp chỗ khác, hãy ghi lại và kiểm tra.\n3. **Đọc bài**, rồi gấp lại và kể lại sự kiện trong bốn câu: hoàn cảnh, quyết định, việc làm, kết quả.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n\n**Lịch 6 tuần:** mỗi tuần một bài. Tuần 3 nặng nhất (25 giờ) và có bài tập nhóm. Bài kiểm tra giữa kỳ ở tuần 5, bài viết cá nhân nộp ở tuần 6.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Chuyên cần | 10% | Mức hoàn thành bài học |\n| Thảo luận | 10% | Bài tập 1 và Bài tập 2 |\n| Trắc nghiệm giữa kỳ, tuần 5 | 20% | Quiz từ Bài 1 đến Bài 5 để luyện |\n| Cuối kỳ, trắc nghiệm | 60% | Đề tổng hợp để luyện, bài thi thật do nhà trường tổ chức |\n\nĐiểm tổng kết **trên hệ thống** gồm ba phần: quiz 60%, bài tập 20% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Đề cương yêu cầu dự **ít nhất 80%** số buổi và đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn nguyên tắc khi học\n\n- **Hoàn cảnh trước, đánh giá sau.** Hỏi người trong cuộc khi ấy biết gì rồi mới khen hay chê.\n- **Mỗi mốc cần một nguồn.** Chưa có nguồn thì ghi \"cần kiểm tra\".\n- **Nói đủ hai mặt.** Thành tựu và sai lầm đều là tư liệu.\n- **Tôn trọng ký ức của người khác**, kể cả khi ký ức ấy khác với gia đình bạn.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i00_tools",
      "moduleId": "cph_m00",
      "itemType": "ARTICLE",
      "title": "Phiếu học tập và bảng tra cứu",
      "summary": "Phiếu đọc nguồn, thẻ sự kiện, bảng tổng bí thư và khung bài nói ba phút.",
      "externalUrl": "",
      "contentText": "Chép các bảng dưới đây vào vở hoặc bảng tính. Chúng được dùng cho cả sáu bài và hai bài tập.\n\n## 1. Phiếu đọc nguồn\n\n| Câu hỏi | Nguồn 1 | Nguồn 2 | Nguồn 3 |\n| :--- | :--- | :--- | :--- |\n| Ai viết, năm nào? | | | |\n| Loại nguồn: văn kiện, hồi ký, nghiên cứu, báo chí | | | |\n| Viết cho ai, để làm gì? | | | |\n| Ba dữ kiện chính | | | |\n| Chỗ khác với nguồn còn lại | | | |\n| Mức tin cậy (1 đến 5) và lý do | | | |\n\n## 2. Thẻ sự kiện\n\n| Mục | Ví dụ: Hội nghị Trung ương 8 |\n| :--- | :--- |\n| Thời gian, nơi chốn | 5/1941, Pác Bó, Cao Bằng |\n| Hoàn cảnh | Nhật vào Đông Dương, Pháp đàn áp mạnh |\n| Quyết định | Đặt giải phóng dân tộc lên trên hết, lập Việt Minh |\n| Kết quả gần | Hội Cứu quốc mở rộng |\n| Kết quả xa | Cách mạng Tháng Tám 1945 |\n| Điều còn tranh luận hoặc chưa rõ | Tự điền |\n\n## 3. Bảng tra các tổng bí thư và bí thư thứ nhất\n\n| Người | Được bầu |\n| :--- | :--- |\n| Trần Phú | 10/1930 |\n| Lê Hồng Phong | 3/1935 |\n| Hà Huy Tập | 7/1936 |\n| Nguyễn Văn Cừ | 3/1938 |\n| Trường Chinh | 5/1941; lần hai 7/1986 |\n| Lê Duẩn (Bí thư thứ nhất từ 1960, Tổng Bí thư từ 1976) | 9/1960 |\n| Nguyễn Văn Linh | 12/1986 |\n| Đỗ Mười | 6/1991 |\n| Lê Khả Phiêu | 12/1997 |\n| Nông Đức Mạnh | 4/2001 |\n| Nguyễn Phú Trọng | 1/2011 |\n| Tô Lâm | 8/2024 |\n\nTừ cuối năm 1956 đến năm 1960, Hồ Chí Minh là Chủ tịch Đảng và trực tiếp phụ trách công việc của Tổng Bí thư.\n\n## 4. Khung bài nói ba phút\n\n1. **30 giây:** một câu hỏi khó mà người trong cuộc phải trả lời.\n2. **60 giây:** hoàn cảnh, kèm một con số.\n3. **60 giây:** quyết định và kết quả, cả mặt được lẫn mặt chưa được.\n4. **30 giây:** điều còn dùng được hôm nay và nguồn bạn đã xem.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i00_nghiquyet",
      "moduleId": "cph_m00",
      "itemType": "DOCUMENT",
      "title": "Văn kiện: Nghị quyết Đại hội XIV của Đảng (2026)",
      "summary": "Toàn văn trên Báo điện tử Chính phủ, dùng cho Bài 6 và Bài tập 2.",
      "externalUrl": "https://xaydungchinhsach.chinhphu.vn/toan-van-nghi-quyet-dai-hoi-dai-bieu-toan-quoc-lan-thu-xiv-cua-dang-119260206221643667.htm",
      "contentText": "Trang [Nghị quyết Đại hội XIV](https://xaydungchinhsach.chinhphu.vn/toan-van-nghi-quyet-dai-hoi-dai-bieu-toan-quoc-lan-thu-xiv-cua-dang-119260206221643667.htm) đăng toàn văn. Đề cương môn học dừng ở năm 2018, nên hãy dùng trang này để cập nhật. Khi đọc, hãy tìm ba phần: đánh giá nhiệm kỳ trước, mục tiêu đến năm 2030 và ba đột phá chiến lược.",
      "config": {},
      "estimatedMinutes": 12,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i01_subject",
      "moduleId": "cph_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Môn Lịch sử Đảng học về điều gì?",
      "summary": "Đối tượng, bốn chức năng và bốn nhiệm vụ của môn học.",
      "externalUrl": "https://www.youtube.com/watch?v=e-sYlBa63K4",
      "contentText": "> Câu hỏi của bài: **Bạn đã học lịch sử Việt Nam ở phổ thông. Vậy môn này có gì khác?**\n\nHọc xong bài này, bạn nêu được đối tượng, chức năng, nhiệm vụ của môn học và phân biệt môn này với lịch sử Việt Nam nói chung *(CLO1, CLO4)*.\n\n## 1. Đối tượng nghiên cứu\n\nLịch sử Việt Nam kể về cả dân tộc qua nhiều nghìn năm. Môn này hẹp hơn: nó theo dõi **một tổ chức chính trị** từ khi ra đời năm 1930 đến nay và hỏi tổ chức đó đã lãnh đạo như thế nào. Có bốn nhóm nội dung:\n\n| Nhóm nội dung | Câu hỏi cần trả lời | Ví dụ |\n| :--- | :--- | :--- |\n| Sự kiện lịch sử Đảng | Việc gì đã xảy ra, khi nào, ở đâu, ai tham gia? | Hội nghị thành lập Đảng đầu năm 1930 |\n| Cương lĩnh, đường lối | Đảng đặt mục tiêu gì và chọn cách nào? | Đường lối kháng chiến 1946 đến 1947 |\n| Quá trình chỉ đạo thực hiện | Việc làm có đúng với chủ trương không, kết quả ra sao? | Cải cách ruộng đất và sửa sai 1956 |\n| Xây dựng tổ chức Đảng | Tổ chức lớn lên, củng cố, sửa mình thế nào? | Các kỳ đại hội, công tác kiểm tra |\n\nHãy chú ý chữ **chỉ đạo thực hiện**. Một nghị quyết hay trên giấy chưa phải là thành công. Người học sử phải theo nghị quyết ấy đến tận làng xã, nhà máy, chiến trường rồi mới đánh giá.\n\n## 2. Bốn chức năng\n\n- **Nhận thức:** hiểu Đảng ra đời vì sao, lãnh đạo ra sao, đất nước đi qua những khúc quanh nào.\n- **Giáo dục:** bồi đắp lòng yêu nước, ý thức trách nhiệm từ những con người và việc làm cụ thể.\n- **Dự báo:** từ xu hướng đã qua, suy nghĩ có căn cứ về điều có thể xảy ra. Đây là phán đoán, không phải lời tiên tri.\n- **Phê phán:** chỉ ra khuyết điểm, sai lầm của chính quá trình lãnh đạo và phản biện những nhận định trái với tư liệu.\n\n## 3. Bốn nhiệm vụ\n\n1. Trình bày có hệ thống cương lĩnh, đường lối của Đảng qua từng thời kỳ.\n2. Tái hiện tiến trình lãnh đạo: bối cảnh, quyết định, việc làm, kết quả.\n3. Tổng kết kinh nghiệm, cả thành công lẫn chưa thành công.\n4. Làm rõ vai trò, hoạt động của tổ chức đảng các cấp, nhất là ở cơ sở.\n\n> [!EXAMPLE] Ví dụ 1: Cùng một năm 1986, hai cách hỏi\n> **Lịch sử Việt Nam nói chung hỏi:** năm 1986 người dân sống thế nào, giá cả ra sao, văn học và đời sống đổi khác gì?\n> **Môn Lịch sử Đảng hỏi:** vì sao Đại hội VI tháng 12/1986 quyết định đổi mới, ai đã thử nghiệm trước đó, quyết định được thực hiện tới đâu?\n> **Rút ra:** hai câu hỏi cần nhau. Không biết giá cả tăng ra sao thì không hiểu vì sao phải đổi mới.\n\n> [!TIP] Góc nhìn Việt Nam: Giáo trình bạn đang dùng\n> Giáo trình bậc đại học, hệ không chuyên lý luận chính trị, do Bộ Giáo dục và Đào tạo chủ trương biên soạn, NXB Chính trị quốc gia Sự thật in năm 2021. Sách có phần nhập môn và ba chương: 1930 đến 1945, 1945 đến 1975 và 1975 đến nay. Khóa này chia thành sáu bài theo đề cương, nên một chương sách ứng với một hoặc hai bài.\n\n> Nguồn: [Giới thiệu giáo trình Lịch sử Đảng Cộng sản Việt Nam, bản 2021, Luật Minh Khuê](https://luatminhkhue.vn/giao-trinh-lich-su-dang-cong-san-viet-nam-danh-cho-bac-dai-hoc-khong-chuyen-ly-luan-chinh-tri.aspx)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i01_method",
      "moduleId": "cph_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Đọc một sự kiện như người làm sử",
      "summary": "Phương pháp lịch sử, phương pháp lôgích, các loại nguồn và cách xử lý khi nguồn nói khác nhau.",
      "externalUrl": "https://www.youtube.com/watch?v=GfY8s2rMS_E",
      "contentText": "> Câu hỏi của bài: **Có nơi ghi Đảng thành lập ngày 6/1/1930, có nơi ghi ngày 3/2, có nơi ghi ngày 7/2. Ai đúng?**\n\nHọc xong bài này, bạn dùng phương pháp lịch sử và lôgích, xếp loại nguồn và giải thích được vì sao các nguồn chênh nhau *(CLO2, CLO3, CLO4)*.\n\n## 1. Nền tảng: nhìn sự việc trong hoàn cảnh của nó\n\nMôn học dựa trên phương pháp luận của chủ nghĩa Mác - Lênin và tư tưởng Hồ Chí Minh: khách quan, toàn diện, phát triển và lịch sử - cụ thể. Nói gọn lại là **đừng dùng hiểu biết của hôm nay để chê người năm 1930**, và cũng đừng bỏ qua sai lầm chỉ vì người làm có ý tốt.\n\n## 2. Hai phương pháp chính\n\n| Phương pháp | Làm gì? | Rủi ro nếu chỉ dùng một mình |\n| :--- | :--- | :--- |\n| **Lịch sử** | Dựng lại sự kiện theo thời gian, địa điểm, con người cụ thể | Thành một danh sách ngày tháng, không thấy ý nghĩa |\n| **Lôgích** | Tìm bản chất, nguyên nhân, quy luật đằng sau sự kiện | Kết luận trước rồi chọn sự kiện cho vừa |\n\nNgoài ra còn có phương pháp so sánh, tổng kết thực tiễn, làm việc nhóm và khảo sát di tích, bảo tàng.\n\n## 3. Ba loại nguồn\n\n- **Nguồn gốc:** nghị quyết, chỉ thị, thư, báo in cùng thời với sự kiện. Mạnh ở chỗ gần sự kiện, yếu ở chỗ chỉ nói tiếng nói của người viết.\n- **Hồi ký:** người trong cuộc kể lại sau nhiều năm. Sống động, nhưng trí nhớ có thể nhầm.\n- **Công trình nghiên cứu, giáo trình, báo chí:** đã tổng hợp và diễn giải. Hãy xem tác giả dựa vào nguồn nào.\n\n> [!EXAMPLE] Ví dụ 2: Ba con số ngày cho một cuộc họp\n> **Sự kiện:** hội nghị hợp nhất các tổ chức cộng sản họp ở Cửu Long, Hương Cảng, từ ngày 6/1 đến 7/2/1930. Nó kéo dài hơn một tháng, nên có ngày mở đầu và ngày kết thúc.\n> **Ngày kỷ niệm:** tháng 9/1960, Đại hội III quyết định lấy ngày 3/2 làm ngày kỷ niệm thành lập Đảng.\n> **Cách viết đúng:** \"Hội nghị họp từ 6/1 đến 7/2/1930; ngày kỷ niệm là 3/2.\" Không ai sai, họ đang nói về ba việc khác nhau.\n\n> [!EXAMPLE] Ví dụ 3: 55 hay 56 ngày đêm Điện Biên Phủ?\n> **Dữ kiện:** trận đánh mở màn ngày 13/3/1954 và kết thúc ngày 7/5/1954. Bài viết của Đại tướng Võ Nguyên Giáp ghi 55 ngày đêm, nhiều sách và bài hát ghi 56.\n> **Đếm:** tháng 3 có 19 ngày (13 đến 31), tháng 4 có 30 ngày, tháng 5 có 7 ngày: 19 + 30 + 7 = 56 ngày nếu tính cả ngày đầu và ngày cuối; nếu tính khoảng cách giữa hai ngày thì là 55.\n> **Bài học:** trước khi nói một nguồn sai, hãy thử hỏi nguồn đó đếm theo cách nào.\n\n> [!WARNING] Lỗi hay gặp: Chép một nguồn rồi coi là xong\n> Mạng xã hội và cả AI hay đưa ngày tháng, câu trích rất trôi chảy mà không có nguồn. Với mỗi sự kiện quan trọng, hãy có ít nhất hai nguồn độc lập và ghi rõ nguồn. Nếu không tìm được câu nguyên văn, hãy diễn đạt lại bằng lời của mình và không đặt trong ngoặc kép.\n\n> Nguồn: [Báo Nhân Dân, Đảng Cộng sản Việt Nam ra đời (tiếng Anh)](https://en.nhandan.vn/founding-of-the-communist-party-of-viet-nam-vietnamese-revolutions-great-turning-point-post154388.html); [Bài viết của Đại tướng Võ Nguyên Giáp về Điện Biên Phủ](https://special.nhandan.vn/bai-hoc-thang-loi-Dien-Bien-Phu-VoNguyeGiap/index.html)",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i01_timeline",
      "moduleId": "cph_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Bản đồ gần một thế kỷ",
      "summary": "Năm chặng đường, mười bốn kỳ đại hội và ba lần đổi tên.",
      "externalUrl": "https://www.youtube.com/watch?v=GkOxKt_T_Qs",
      "contentText": "> Câu hỏi của bài: **Nếu chỉ được nhớ năm mốc trong cả môn học, bạn sẽ chọn những mốc nào?**\n\nHọc xong bài này, bạn vẽ được trục thời gian năm chặng và nói được mỗi chặng giải quyết câu hỏi lớn nào *(CLO1, CLO2)*.\n\n## 1. Năm chặng, năm câu hỏi\n\n| Chặng | Câu hỏi lớn | Mốc nên nhớ | Bài |\n| :--- | :--- | :--- | :---: |\n| 1930 - 1945 | Làm sao giành độc lập? | 2/9/1945, Tuyên ngôn Độc lập | 2 |\n| 1945 - 1954 | Làm sao giữ chính quyền non trẻ? | 7/5/1954, chiến thắng Điện Biên Phủ | 3 |\n| 1954 - 1975 | Làm sao thống nhất đất nước? | 30/4/1975, kết thúc chiến tranh | 4 |\n| 1975 - 1986 | Xây dựng kinh tế bằng cách nào? | 12/1986, Đại hội VI | 5 |\n| 1986 - nay | Đổi mới mà giữ được định hướng ra sao? | 1/2026, Đại hội XIV | 6 |\n\n## 2. Ba lần đổi tên\n\n- Tháng 2/1930: **Đảng Cộng sản Việt Nam**.\n- Tháng 10/1930: **Đảng Cộng sản Đông Dương**, theo quan điểm ba nước Đông Dương cùng một cách mạng.\n- Tháng 2/1951: ra công khai với tên **Đảng Lao động Việt Nam**; Lào và Campuchia lập đảng riêng.\n- Tháng 12/1976: trở lại tên **Đảng Cộng sản Việt Nam** và dùng đến nay.\n\nTên gọi đổi theo **nhiệm vụ và phạm vi** của từng thời kỳ. Đọc tên tổ chức trong một văn bản, bạn đoán được văn bản đó ra đời khoảng năm nào.\n\n## 3. Tổ chức lớn lên ra sao?\n\n| Đại hội | Thời gian, nơi họp | Số đảng viên |\n| :--- | :--- | ---: |\n| I | 3/1935, Ma Cao | khoảng 600 |\n| II | 2/1951, Tuyên Quang | 766.349 |\n| III | 9/1960, Hà Nội | hơn 500.000 |\n| IV | 12/1976, Hà Nội | hơn 1.550.000 |\n| VI | 12/1986, Hà Nội | gần 1,9 triệu |\n| XIV | 1/2026, Hà Nội | hơn 5,6 triệu |\n\nHãy để ý con số năm 1960 **thấp hơn** năm 1951. Đại hội II tính đảng viên của cả Đông Dương. Sau đó tổ chức còn trải qua chỉnh đốn, chiến tranh và chia cắt đất nước. Con số là lời mời đặt câu hỏi, chưa phải câu trả lời.\n\n> [!WARNING] Lỗi hay gặp: Nhầm ba thứ rất hay nhầm\n> **Đại hội** họp vài năm một lần, bầu Ban Chấp hành Trung ương. **Hội nghị Trung ương** là cuộc họp giữa hai đại hội, cũng ra nghị quyết. Vì vậy \"Nghị quyết 15 năm 1959\" là của Hội nghị Trung ương, không phải của Đại hội 15.\n> **Cương lĩnh** nêu mục tiêu lâu dài; **đường lối** nêu hướng đi của một thời kỳ; **chỉ thị** yêu cầu làm ngay một việc.\n\n> [!TIP] Góc nhìn Việt Nam: Làm thẻ mốc của riêng bạn\n> Mỗi tuần viết năm thẻ: mặt trước là mốc, mặt sau trả lời ba ý: hoàn cảnh nào, quyết định gì, để lại điều gì. Cuối khóa bạn có khoảng 30 thẻ, đủ để ôn thi trắc nghiệm mà không phải học thuộc cả quyển sách.\n\n> Nguồn: [Đảng Cộng sản Việt Nam qua các kỳ đại hội, Đảng bộ tỉnh Thái Nguyên](https://thainguyen.dcs.vn/xay-dung-dang/cong-tac-to-chuc/dang-cong-san-viet-nam-qua-cac-ky-dai-hoi-1441.html); [Thông cáo phiên khai mạc Đại hội XIV, VnEconomy](https://vneconomy.vn/thong-cao-bao-chi-phien-khai-mac-dai-hoi-dai-bieu-toan-quoc-lan-thu-xiv-cua-dang.htm)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Xếp vào phương pháp lịch sử hoặc lôgích: (a) lập bảng ngày tháng của Cách mạng Tháng Tám; (b) giải thích vì sao thời cơ chỉ kéo dài ít ngày.\n2. Một văn bản ký tên \"Đảng Lao động Việt Nam\" có thể ra đời trong khoảng năm nào?\n3. Chọn một sự kiện ở quê bạn trong thế kỷ 20, tìm hai nguồn và ghi lại chỗ chúng khác nhau.\n\n*Đáp án: (1) a: lịch sử; b: lôgích. (2) Từ 2/1951 đến 12/1976. (3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Toàn văn Nghị quyết Đại hội XIV, Báo điện tử Chính phủ](https://xaydungchinhsach.chinhphu.vn/toan-van-nghi-quyet-dai-hoi-dai-bieu-toan-quoc-lan-thu-xiv-cua-dang-119260206221643667.htm).\n- [Trang Đại hội Đảng: tư liệu các kỳ đại hội](https://daihoidang.vn/).",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i01_fc",
      "moduleId": "cph_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 1: Nhập môn (8 thẻ)",
      "summary": "Đối tượng, chức năng, phương pháp và các mốc lớn.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "cph_fc01_1",
            "front": "Bốn nhóm nội dung môn học nghiên cứu",
            "back": "Sự kiện; cương lĩnh, đường lối; chỉ đạo thực hiện; xây dựng tổ chức Đảng"
          },
          {
            "id": "cph_fc01_2",
            "front": "Bốn chức năng",
            "back": "Nhận thức, giáo dục, dự báo, phê phán"
          },
          {
            "id": "cph_fc01_3",
            "front": "Phương pháp lịch sử",
            "back": "Dựng lại sự kiện theo thời gian, địa điểm, con người"
          },
          {
            "id": "cph_fc01_4",
            "front": "Phương pháp lôgích",
            "back": "Tìm bản chất, nguyên nhân, quy luật sau sự kiện"
          },
          {
            "id": "cph_fc01_5",
            "front": "Vì sao ngày kỷ niệm là 3/2?",
            "back": "Đại hội III (9/1960) chọn; hội nghị thực tế họp 6/1 đến 7/2/1930"
          },
          {
            "id": "cph_fc01_6",
            "front": "Tên Đảng từ 1951 đến 1976",
            "back": "Đảng Lao động Việt Nam"
          },
          {
            "id": "cph_fc01_7",
            "front": "Đại hội khác Hội nghị Trung ương ở đâu?",
            "back": "Đại hội bầu Trung ương; Hội nghị Trung ương họp giữa hai đại hội"
          },
          {
            "id": "cph_fc01_8",
            "front": "Lịch sử - cụ thể nghĩa là gì?",
            "back": "Xét sự việc trong hoàn cảnh của nó, không lấy hiểu biết hôm nay để phán xét"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i01_quiz",
      "moduleId": "cph_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 1: Nhập môn (8 câu • 10 phút)",
      "summary": "Kiểm tra đối tượng, chức năng, phương pháp và cách dùng nguồn.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "cph_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Nội dung nào là đối tượng nghiên cứu của môn Lịch sử Đảng?",
            "options": [
              {
                "id": "a",
                "text": "Toàn bộ lịch sử Việt Nam từ thời dựng nước"
              },
              {
                "id": "b",
                "text": "Lịch sử các đảng cộng sản trên thế giới"
              },
              {
                "id": "c",
                "text": "Sự ra đời, đường lối và quá trình lãnh đạo của Đảng"
              },
              {
                "id": "d",
                "text": "Tiểu sử các nhà lãnh đạo"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Môn học theo dõi một tổ chức chính trị cụ thể và việc lãnh đạo của tổ chức đó.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "cph_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Đại hội nào quyết định lấy ngày 3/2 làm ngày kỷ niệm thành lập Đảng?",
            "options": [
              {
                "id": "a",
                "text": "Đại hội III, 1960"
              },
              {
                "id": "b",
                "text": "Đại hội I, 1935"
              },
              {
                "id": "c",
                "text": "Đại hội II, 1951"
              },
              {
                "id": "d",
                "text": "Đại hội IV, 1976"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quyết định này có từ tháng 9/1960.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "cph_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Tên Đảng Lao động Việt Nam được dùng trong giai đoạn nào?",
            "options": [
              {
                "id": "a",
                "text": "1930 đến 1935"
              },
              {
                "id": "b",
                "text": "1951 đến 1976"
              },
              {
                "id": "c",
                "text": "1935 đến 1945"
              },
              {
                "id": "d",
                "text": "1976 đến nay"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tên này được Đại hội II thông qua và đổi lại ở Đại hội IV.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "cph_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao cần cả phương pháp lịch sử và phương pháp lôgích?",
            "options": [
              {
                "id": "a",
                "text": "Vì mỗi phương pháp dùng cho một thế kỷ khác nhau"
              },
              {
                "id": "b",
                "text": "Vì phương pháp lôgích thay được cho tư liệu"
              },
              {
                "id": "c",
                "text": "Vì phương pháp lịch sử chỉ dùng cho hồi ký"
              },
              {
                "id": "d",
                "text": "Một bên giữ đúng sự kiện, một bên tìm nguyên nhân và ý nghĩa"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chỉ có ngày tháng thì thiếu ý nghĩa; chỉ có kết luận thì thiếu căn cứ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "cph_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Chức năng phê phán của môn học gồm việc nào?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ ca ngợi thành tựu"
              },
              {
                "id": "b",
                "text": "Tránh nhắc đến khuyết điểm"
              },
              {
                "id": "c",
                "text": "Chấm điểm từng nhân vật lịch sử"
              },
              {
                "id": "d",
                "text": "Chỉ ra cả sai lầm trong lãnh đạo và phản biện nhận định thiếu căn cứ"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tổng kết cả thành công lẫn chưa thành công là một nhiệm vụ của môn học.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "cph_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Hai bài báo ghi hai ngày khác nhau cho cùng một hội nghị kéo dài một tháng. Việc nên làm đầu tiên là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chọn bài có nhiều lượt xem hơn"
              },
              {
                "id": "b",
                "text": "Bỏ sự kiện đó khỏi bài viết"
              },
              {
                "id": "c",
                "text": "Xem mỗi ngày chỉ việc gì: mở đầu, kết thúc hay ngày kỷ niệm"
              },
              {
                "id": "d",
                "text": "Lấy trung bình cộng của hai ngày"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nhiều chỗ chênh nhau là do các nguồn nói về những thời điểm khác nhau.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "cph_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Bạn muốn dùng một câu do AI đưa ra, ghi là lời của Hồ Chí Minh, nhưng không tìm thấy trong nguồn nào. Cách xử lý phù hợp là gì?",
            "options": [
              {
                "id": "a",
                "text": "Không trích; nếu ý cần thiết thì tìm văn bản gốc hoặc diễn đạt bằng lời mình"
              },
              {
                "id": "b",
                "text": "Vẫn dùng vì câu nói hay"
              },
              {
                "id": "c",
                "text": "Đổi vài chữ rồi đặt trong ngoặc kép"
              },
              {
                "id": "d",
                "text": "Ghi nguồn là \"Internet\""
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Câu trích phải kiểm chứng được. Không kiểm chứng được thì không đặt trong ngoặc kép.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "cph_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn có một phút giải thích \"Nghị quyết 15 năm 1959\" cho người chưa học môn này. Câu nào chính xác nhất?",
            "options": [
              {
                "id": "a",
                "text": "Nghị quyết của Đại hội lần thứ 15"
              },
              {
                "id": "b",
                "text": "Nghị quyết của một hội nghị Trung ương họp giữa hai đại hội"
              },
              {
                "id": "c",
                "text": "Một đạo luật có 15 điều"
              },
              {
                "id": "d",
                "text": "Một cương lĩnh thay cho Cương lĩnh năm 1930"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Số 15 là số thứ tự của hội nghị Trung ương trong khóa đó.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 1"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i02_roads",
      "moduleId": "cph_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Trước năm 1930, người Việt đã thử những con đường nào?",
      "summary": "Bối cảnh thuộc địa, các phong trào yêu nước và hành trình của Nguyễn Ái Quốc.",
      "externalUrl": "https://www.youtube.com/watch?v=9W2GU1Hs_T8",
      "contentText": "> Câu hỏi của bài: **Lòng yêu nước chưa bao giờ thiếu. Vậy vì sao suốt từ 1858 đến 1930, các phong trào chống Pháp đều không thành công?**\n\nHọc xong bài này, bạn so sánh các khuynh hướng cứu nước trước 1930 và giải thích Nguyễn Ái Quốc đã chọn điều gì khác *(CLO1, CLO3)*.\n\n## 1. Một xã hội bị đảo lộn\n\nPháp nổ súng xâm lược năm 1858 và dần đặt ách cai trị lên cả nước. Xã hội nông nghiệp cũ xuất hiện những lớp người mới: công nhân mỏ, đồn điền, nhà máy; tiểu tư sản thành thị; một tầng lớp tư sản nhỏ yếu. Hai mâu thuẫn chồng lên nhau: cả dân tộc với chế độ thực dân, và nông dân với địa chủ. Theo giáo trình, mâu thuẫn thứ nhất là chủ yếu và ngày càng gay gắt.\n\n## 2. Ba con đường đã thử\n\n| Khuynh hướng | Tiêu biểu | Điểm mạnh | Vì sao không thành |\n| :--- | :--- | :--- | :--- |\n| Phong kiến và nông dân | Cần Vương; khởi nghĩa Yên Thế (1884 - 1913) | Bền bỉ, được dân che chở | Mang tính địa phương, thiếu đường lối cho cả nước |\n| Dân chủ tư sản, đầu thế kỷ 20 | Phan Bội Châu, Phan Châu Trinh, Đông Kinh Nghĩa Thục | Mở mang dân trí, nhìn ra thế giới | Trông vào nước ngoài hoặc cải cách của Pháp; chưa có tổ chức sâu trong dân |\n| Việt Nam Quốc dân Đảng (thành lập 12/1927) | Khởi nghĩa Yên Bái, 2/1930 | Dám hy sinh | Khởi nghĩa bị động, tổ chức lỏng |\n\nĐừng đọc bảng này như bảng điểm chê người đi trước. Mỗi thất bại để lại một hiểu biết: cần đường lối cho cả nước, cần tổ chức chặt, cần dựa vào số đông. Nguyễn Ái Quốc kính trọng những người đi trước nhưng không đi theo con đường của họ.\n\n## 3. Một hành trình gần hai mươi năm\n\n- **5/6/1911:** rời bến Nhà Rồng trên tàu Amiral Latouche-Tréville, làm phụ bếp với tên Văn Ba.\n- **6/1919:** ký tên Nguyễn Ái Quốc dưới bản yêu sách 8 điểm gửi hội nghị Versailles. Bản yêu sách không được giải quyết.\n- **7/1920:** đọc luận cương của Lênin về vấn đề dân tộc và thuộc địa trên báo L'Humanité.\n- **12/1920:** tại Đại hội Tua, bỏ phiếu gia nhập Quốc tế Cộng sản.\n- **6/1925:** lập Hội Việt Nam Cách mạng Thanh niên ở Quảng Châu; các bài giảng được in thành *Đường Kách mệnh* năm 1927.\n\n> [!EXAMPLE] Ví dụ 1: Đọc lại bản yêu sách bị từ chối\n> **Chuyện gì xảy ra:** năm 1919, bản yêu sách chỉ xin những quyền tự do cơ bản, chưa đòi độc lập, vậy mà vẫn không được xem xét.\n> **Người trong cuộc học được gì:** lời hứa về quyền tự quyết của các nước lớn không tự động áp dụng cho thuộc địa. Muốn được giải phóng, phải dựa trước hết vào sức mình.\n> **Bước sau:** một năm sau, Nguyễn Ái Quốc tìm thấy ở Lênin câu trả lời gắn cách mạng thuộc địa với phong trào vô sản thế giới.\n\n> Nguồn: [Báo Nhân Dân, Bước ngoặt cách mạng Việt Nam](https://special.nhandan.vn/Buoc-ngoat-cach-mang-Viet-Nam/index.html); [Tạp chí Khoa học Trường Đại học Sư phạm TP.HCM, 2018](https://journal.hcmue.edu.vn/index.php/hcmuejos/article/viewFile/70/63)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i02_founding",
      "moduleId": "cph_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Hội nghị thành lập Đảng và Cương lĩnh đầu tiên",
      "summary": "Ba tổ chức cộng sản, hội nghị ở Hương Cảng và nội dung Cương lĩnh chính trị đầu tiên.",
      "externalUrl": "https://www.youtube.com/watch?v=DoMuXTrYnss",
      "contentText": "> Câu hỏi của bài: **Cuối năm 1929 đã có tới ba tổ chức cộng sản. Nhiều tổ chức cùng mục tiêu, vậy sao phải hợp nhất gấp?**\n\nHọc xong bài này, bạn trình bày diễn biến hội nghị thành lập và phân tích tính đúng đắn, sáng tạo của Cương lĩnh đầu tiên *(CLO1, CLO2)*.\n\n## 1. Ba tổ chức trong nửa năm\n\n| Thời gian | Tổ chức |\n| :--- | :--- |\n| 3/1929 | Chi bộ cộng sản đầu tiên, số nhà 5D Hàm Long, Hà Nội |\n| 17/6/1929 | Đông Dương Cộng sản Đảng, Bắc Kỳ |\n| 8/1929 | An Nam Cộng sản Đảng, Nam Kỳ |\n| 1/1/1930 | Đông Dương Cộng sản Liên đoàn, Trung Kỳ |\n\nBa tổ chức ra đời cho thấy phong trào đã chín, nhưng họ tranh giành ảnh hưởng và công kích nhau. Nếu kéo dài, phong trào sẽ tự chia nhỏ.\n\n## 2. Hội nghị ở Cửu Long\n\nNguyễn Ái Quốc chủ trì hội nghị từ ngày 6/1 đến 7/2/1930. Dự họp có hai đại biểu của Đông Dương Cộng sản Đảng (Trịnh Đình Cửu, Nguyễn Đức Cảnh) và hai đại biểu của An Nam Cộng sản Đảng (Châu Văn Liêm, Nguyễn Thiệu). Hội nghị bỏ thành kiến cũ, hợp nhất thành **Đảng Cộng sản Việt Nam**, thông qua Chánh cương vắn tắt, Sách lược vắn tắt và Điều lệ vắn tắt. Ngày 24/2/1930, Đông Dương Cộng sản Liên đoàn xin gia nhập.\n\n## 3. Cương lĩnh nói gì?\n\n- **Mục tiêu chiến lược:** làm tư sản dân quyền cách mạng và thổ địa cách mạng để đi tới xã hội cộng sản.\n- **Nhiệm vụ trước mắt:** đánh đổ đế quốc Pháp và phong kiến, làm cho nước Việt Nam hoàn toàn độc lập. Độc lập dân tộc đứng hàng đầu.\n- **Lực lượng:** công nhân và nông dân là gốc; tranh thủ tiểu tư sản, trí thức, trung nông; lợi dụng hoặc trung lập phú nông, trung và tiểu địa chủ, tư sản dân tộc chưa rõ mặt phản cách mạng.\n- **Lãnh đạo:** giai cấp vô sản, thông qua Đảng. **Phương pháp:** bạo lực cách mạng của quần chúng. **Quốc tế:** gắn với cách mạng vô sản thế giới.\n\n> [!EXAMPLE] Ví dụ 2: Vì sao gọi là sáng tạo?\n> **Quan niệm phổ biến lúc đó:** nhiều người cộng sản quốc tế nhấn mạnh đấu tranh giai cấp trước, vấn đề dân tộc sau.\n> **Cương lĩnh:** ở một nước thuộc địa, muốn giải phóng giai cấp thì trước hết phải giải phóng dân tộc, nên cần tập hợp mọi người có tinh thần yêu nước.\n> **Kiểm chứng bằng lịch sử:** mười một năm sau, Hội nghị Trung ương 8 (5/1941) trở lại đúng tinh thần này, và bốn năm sau nữa Cách mạng Tháng Tám thành công.\n\n> Nguồn: [Báo Nhân Dân, Cương lĩnh đầu tiên của Đảng](https://special.nhandan.vn/cuonglinhdautiencuaDang/index.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i02_soviet",
      "moduleId": "cph_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Xô viết Nghệ Tĩnh và những bài học đắt giá, 1930 - 1935",
      "summary": "Luận cương tháng 10/1930, cao trào 1930 - 1931 và quá trình khôi phục tổ chức.",
      "externalUrl": "https://www.youtube.com/watch?v=4oqWPiMGn68",
      "contentText": "> Câu hỏi của bài: **Một phong trào bị đàn áp sau hơn một năm thì nên gọi là thất bại hay là tổng diễn tập?**\n\nHọc xong bài này, bạn so sánh Luận cương với Cương lĩnh đầu tiên và rút ra bài học của phong trào 1930 - 1931 *(CLO1, CLO3)*.\n\n## 1. Hai văn kiện trong một năm\n\nTháng 10/1930, Hội nghị Trung ương lần thứ nhất đổi tên Đảng thành Đảng Cộng sản Đông Dương, thông qua Luận cương chính trị và bầu Trần Phú làm Tổng Bí thư.\n\n| Điểm so sánh | Cương lĩnh, 2/1930 | Luận cương, 10/1930 |\n| :--- | :--- | :--- |\n| Hướng đi | Cách mạng dân quyền rồi tới xã hội cộng sản | Tương tự: bỏ qua thời kỳ tư bản, tiến lên chủ nghĩa xã hội |\n| Điều nhấn mạnh | Độc lập dân tộc trước hết | Đấu tranh giai cấp và cách mạng ruộng đất |\n| Lực lượng | Rộng, kể cả trung, tiểu địa chủ và tư sản dân tộc | Chủ yếu công nhân và nông dân |\n\nGiáo trình đánh giá đây là **hạn chế** của Luận cương: chưa thấy hết mâu thuẫn dân tộc ở một nước thuộc địa. Hoàn cảnh lúc đó là Quốc tế Cộng sản đang nhấn mạnh đấu tranh giai cấp.\n\n## 2. Cao trào 1930 - 1931\n\nKhủng hoảng kinh tế thế giới và thuế nặng đẩy người dân tới đường cùng. Bãi công nổ ra ở Vinh, Bến Thủy từ mùa xuân 1930. Ngày 12/9/1930, đoàn biểu tình ở Hưng Nguyên, Nghệ An bị máy bay ném bom; các nguồn ghi số người chết khác nhau, từ khoảng 140 đến 200 người hoặc hơn.\n\nChính quyền thực dân ở nhiều làng tan rã. Các **xã bộ nông** đứng ra quản lý, được gọi là Xô viết: hủy sổ thuế, chia lại ruộng công, giảm tô, cứu đói, mở lớp học chữ, bỏ hủ tục. Pháp đàn áp dữ dội; đến cuối năm 1931 phong trào lắng xuống, Trần Phú bị bắt và mất khi đang bị giam giữ.\n\n## 3. Bài học và phục hồi\n\n- Có điều sai được chính Đảng nêu ra ngay lúc ấy: chủ trương thanh đảng quá \"tả\" của Xứ ủy Trung Kỳ, coi nhẹ yếu tố dân tộc, chậm lập mặt trận rộng.\n- Liên minh công nhân và nông dân lần đầu có thật trong hành động.\n- Từ 1932 tổ chức được gây dựng lại. Đại hội I họp ở Ma Cao, 27 đến 31/3/1935, có 13 đại biểu, bầu Lê Hồng Phong làm Tổng Bí thư.\n\n> [!WARNING] Lỗi hay gặp: Khen hết hoặc chê hết\n> Nói \"Xô viết Nghệ Tĩnh thắng lợi hoàn toàn\" là sai, vì phong trào bị dập tắt. Nói \"vô ích\" cũng sai, vì nó để lại lực lượng, kinh nghiệm và niềm tin. Cách viết chặt chẽ: nêu kết quả trước mắt, rồi nêu ý nghĩa lâu dài, rồi nêu hạn chế.\n\n> Nguồn: [Báo Nghệ An, Bài học từ cao trào Xô viết Nghệ Tĩnh (tiếng Anh)](https://baonghean.vn/en/bai-hoc-lich-su-sau-sac-tu-cao-trao-xo-viet-nghe-tinh-10282788.html); [Luật Minh Khuê, So sánh Cương lĩnh và Luận cương](https://luatminhkhue.vn/so-sanh-cuong-linh-chinh-tri-va-luan-cuong-chinh-tri.aspx)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i02_democratic",
      "moduleId": "cph_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.4: Đấu tranh công khai, 1936 - 1939",
      "summary": "Đổi mục tiêu trước mắt, đổi hình thức hoạt động khi thời cuộc thay đổi.",
      "externalUrl": "https://www.youtube.com/watch?v=vRyriFoMZIU",
      "contentText": "> Câu hỏi của bài: **Một tổ chức muốn đánh đổ chế độ thực dân lại tạm gác khẩu hiệu đó để đòi áo cơm, tự do báo chí. Đó là lùi bước hay khôn ngoan?**\n\nHọc xong bài này, bạn giải thích vì sao Đảng thay đổi mục tiêu, hình thức đấu tranh trong những năm 1936 - 1939 và nêu kết quả *(CLO1, CLO2)*.\n\n## 1. Thời cuộc mở ra một khe cửa\n\nGiữa những năm 1930, chủ nghĩa phát xít đe dọa thế giới. Đại hội VII của Quốc tế Cộng sản (1935) coi phát xít là kẻ thù trước mắt và kêu gọi lập mặt trận rộng rãi. Ở Pháp, Mặt trận Nhân dân lên cầm quyền năm 1936, nới lỏng một phần chính sách với thuộc địa: thả một số tù chính trị, cho xuất bản báo rộng hơn.\n\n## 2. Hội nghị tháng 7/1936 quyết định gì?\n\n| Nội dung | Trước | Từ 7/1936 |\n| :--- | :--- | :--- |\n| Mục tiêu trước mắt | Đánh đổ đế quốc, chia ruộng đất | Chống phát xít, chống chiến tranh; đòi tự do, dân chủ, cơm áo, hòa bình |\n| Tổ chức quần chúng | Bí mật | Mặt trận rộng, đến 3/1938 gọi là Mặt trận Dân chủ Đông Dương |\n| Hình thức | Bất hợp pháp | Kết hợp công khai với bí mật, hợp pháp với bất hợp pháp |\n\nMục tiêu chiến lược **không đổi**. Cái đổi là việc làm trước mắt, vì thời cuộc cho phép tập hợp đông người bằng những đòi hỏi mà ai cũng thấy cần.\n\n## 3. Những việc đã làm\n\n- Phong trào **Đông Dương Đại hội** (1936): thu thập nguyện vọng của dân, lập các ủy ban hành động. Pháp giải tán các ủy ban vào tháng 9/1936.\n- Mít tinh, đưa yêu sách nhân dịp đón đại diện của chính phủ Pháp năm 1937.\n- Báo chí công khai, tranh cử vào các viện dân biểu, truyền bá chữ quốc ngữ.\n- Ngày 1/5/1938: lần đầu mít tinh Quốc tế Lao động được tổ chức công khai ở Hà Nội, Sài Gòn và nhiều nơi.\n\n> [!EXAMPLE] Ví dụ 3: Tách mục tiêu lâu dài khỏi mục tiêu trước mắt\n> **Lâu dài:** độc lập dân tộc, người cày có ruộng.\n> **Trước mắt năm 1936:** giảm giờ làm, giảm thuế, tự do hội họp.\n> **Nối hai thứ:** người thợ đi mít tinh đòi giảm giờ làm học cách đứng cùng nhau. Năm 1945, chính những người ấy đứng vào hàng ngũ Việt Minh.\n\nKhuyết điểm được chính Đảng rút ra: có lúc cán bộ say với hoạt động công khai, lơ là tổ chức bí mật. Khi Chiến tranh thế giới thứ hai nổ ra tháng 9/1939, Pháp đàn áp trở lại và nhiều nơi bị tổn thất.\n\n> Nguồn: [Loigiaihay, Phong trào dân chủ 1936 - 1939](https://loigiaihay.com/ly-thuyet-phong-trao-dan-chu-1936-1939-a105053.html)",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i02_shift",
      "moduleId": "cph_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.5: Đặt giải phóng dân tộc lên hàng đầu, 1939 - 1945",
      "summary": "Ba hội nghị Trung ương, Việt Minh, nạn đói và chỉ thị ngày 12/3/1945.",
      "externalUrl": "https://www.youtube.com/watch?v=W75istc2a0s",
      "contentText": "> Câu hỏi của bài: **Chỉ trong 18 tháng, ba hội nghị Trung ương liên tiếp sửa lại chiến lược. Điều gì khiến họ phải đổi nhanh như vậy?**\n\nHọc xong bài này, bạn trình bày sự chuyển hướng chiến lược 1939 - 1941 và quá trình chuẩn bị lực lượng cho tổng khởi nghĩa *(CLO1, CLO3)*.\n\n## 1. Ba bước chuyển hướng\n\n| Hội nghị Trung ương | Nơi họp, người chủ trì | Điểm mới |\n| :--- | :--- | :--- |\n| 6, tháng 11/1939 | Bà Điểm; Nguyễn Văn Cừ | Giải phóng dân tộc là nhiệm vụ hàng đầu; tạm gác khẩu hiệu cách mạng ruộng đất |\n| 7, tháng 11/1940 | Đình Bảng, Bắc Ninh | Kẻ thù là Pháp và Nhật; duy trì lực lượng Bắc Sơn; hoãn khởi nghĩa Nam Kỳ (lệnh không kịp tới) |\n| 8, tháng 5/1941 | Pác Bó, Cao Bằng; Nguyễn Ái Quốc | Hoàn chỉnh đường lối: giải phóng dân tộc trên hết; mỗi nước Đông Dương tự lập mặt trận; đi từ khởi nghĩa từng phần tới tổng khởi nghĩa |\n\nNgày 19/5/1941, **Việt Nam độc lập đồng minh** (Việt Minh) ra đời. Các hội quần chúng đều mang chữ \"Cứu quốc\": Nông dân Cứu quốc, Thanh niên Cứu quốc, Phụ nữ Cứu quốc.\n\n## 2. Nạn đói mùa đông 1944 đến 1945\n\nThiên tai làm mất mùa, nhưng chính sách mới biến mất mùa thành thảm họa: Nhật thu thóc, bắt nhổ lúa trồng đay, đường chở gạo từ Nam ra Bắc bị cắt. Tuyên ngôn Độc lập nói **hơn hai triệu** người chết. Có con số khác thấp hơn nhiều, 300.000 người; nhà sử học Nhật Bản Yoshizawa Minami cho rằng số này không có căn cứ.\n\n## 3. Đêm 9/3/1945 và bản chỉ thị\n\nNhật lật đổ Pháp ngay trong đêm. Ban Thường vụ Trung ương đang họp ở Từ Sơn, Bắc Ninh. Đến 12/3/1945, chỉ thị *Nhật - Pháp bắn nhau và hành động của chúng ta* ra đời với ba điểm chính:\n\n1. Kẻ thù chính trước mắt lúc này là **phát xít Nhật**; đổi khẩu hiệu cho phù hợp.\n2. Việc then chốt để đánh thức quần chúng: **phá kho thóc, giải quyết nạn đói**.\n3. Phát động cao trào kháng Nhật, sẵn sàng tổng khởi nghĩa khi có thời cơ.\n\n> [!EXAMPLE] Ví dụ 4: Một khẩu hiệu chạm đúng nỗi đau\n> **Tình thế:** người dân đói lả bên cạnh những kho thóc của Nhật.\n> **Khẩu hiệu chung chung:** \"Hãy đứng lên làm cách mạng\" đúng nhưng xa.\n> **Khẩu hiệu đã dùng:** \"Phá kho thóc, giải quyết nạn đói\" cho người dân một việc cứu sống gia đình ngay hôm nay, và trong khi làm việc đó họ tập tổ chức, tập tự vệ.\n\n> Nguồn: [Báo Nhân Dân, hồi ức của Trường Chinh về bản chỉ thị](https://nhandan.vn/nhat-phap-ban-nhau-va-hanh-dong-cua-chung-ta-post498179.html); [VnExpress, Sự thật về nạn đói năm 1945](https://vnexpress.net/su-that-ve-nan-doi-nam-1945-4922093.html)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i02_august",
      "moduleId": "cph_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.6: Mười lăm ngày của tháng Tám",
      "summary": "Thời cơ, diễn biến, tính chất và bài học của Cách mạng Tháng Tám 1945.",
      "externalUrl": "https://www.youtube.com/watch?v=zgR6nH84wsQ",
      "contentText": "> Câu hỏi của bài: **Có ý kiến nói Cách mạng Tháng Tám chỉ là \"ăn may\" vì Nhật đầu hàng. Bạn trả lời thế nào?**\n\nHọc xong bài này, bạn phân tích thời cơ, thuật lại diễn biến và đánh giá nhận định \"ăn may\" bằng tư liệu *(CLO1, CLO2, CLO3)*.\n\n## 1. Dòng thời gian\n\n| Ngày | Sự kiện |\n| :--- | :--- |\n| 13 - 15/8/1945 | Hội nghị toàn quốc của Đảng ở Tân Trào; đêm 13/8, Ủy ban Khởi nghĩa ra Quân lệnh số 1 |\n| 16/8 | Đại hội Quốc dân tán thành tổng khởi nghĩa, lập Ủy ban Dân tộc giải phóng |\n| 19/8 | Giành chính quyền ở Hà Nội |\n| 23/8 | Huế |\n| 25/8 | Sài Gòn |\n| 30/8 | Vua Bảo Đại thoái vị |\n| 2/9 | Hồ Chí Minh đọc Tuyên ngôn Độc lập tại Ba Đình |\n\n## 2. Thời cơ là gì?\n\nThời cơ xuất hiện khi ba điều cùng có mặt: kẻ thống trị tê liệt, quần chúng không chịu nổi nữa và sẵn sàng đứng lên, lực lượng lãnh đạo đã chuẩn bị xong. Tháng 8/1945, quân Nhật rệu rã sau khi đầu hàng, chính phủ Trần Trọng Kim không đủ sức điều hành, còn quân Đồng minh **chưa vào**. Khoảng trống ấy chỉ kéo dài chừng hai tuần.\n\n## 3. Tính chất và ý nghĩa\n\nĐây là cuộc cách mạng **giải phóng dân tộc** điển hình: nhiệm vụ trung tâm là độc lập, lực lượng là toàn dân trong mặt trận Việt Minh, kết quả là chính quyền của toàn dân tộc. Nó chấm dứt chế độ quân chủ và hơn 80 năm thống trị của Pháp, lập nước Việt Nam Dân chủ Cộng hòa.\n\n> [!EXAMPLE] Ví dụ 5: Trả lời ý kiến \"ăn may\"\n> **Nêu công bằng ý kiến ấy:** Nhật đầu hàng là điều kiện bên ngoài rất quan trọng, không do người Việt tạo ra.\n> **Bằng chứng ngược lại:** nhiều nước Đông Nam Á có cùng điều kiện ấy, nhưng không phải nơi nào cũng giành được chính quyền trong tháng 8/1945. Ở Việt Nam đã có 15 năm xây dựng tổ chức, bốn năm Việt Minh và cao trào phá kho thóc từ tháng 3.\n> **Kết luận:** may mắn mở cửa, chuẩn bị mới bước qua được. Nói đủ cả hai vế sẽ thuyết phục hơn là gạt bỏ vế đầu.\n\n> [!TIP] Góc nhìn Việt Nam: Bài học dùng được hôm nay\n> Bốn kinh nghiệm hay được nhắc: giương cao ngọn cờ độc lập dân tộc; khơi dậy sức mạnh toàn dân; biết dùng lực lượng đúng lúc; xây dựng tổ chức vững. Thử áp vào việc của bạn: một câu lạc bộ sinh viên muốn tổ chức sự kiện lớn cần mục tiêu chung, đông người góp sức, đúng thời điểm và ban tổ chức chắc tay.\n\n> [!WARNING] Lỗi hay gặp: Lẫn hai hội nghị ở Tân Trào\n> Hội nghị toàn quốc **của Đảng** (13 đến 15/8) quyết định phát động tổng khởi nghĩa. **Đại hội Quốc dân** (16/8) gồm đại biểu nhiều giới, tán thành chủ trương ấy và bầu ra Ủy ban Dân tộc giải phóng.\n\n> Nguồn: [Báo Chính phủ, Từ Ủy ban Dân tộc giải phóng đến Chính phủ lâm thời](https://chinhphu.vn/giai-doan-1945-1954-khang-chien-va-kien-quoc/i-tu-uy-ban-dan-toc-giai-phong-den-chinh-phu-lam-thoi-nuoc-viet-nam-dan-chu-cong-hoa-10001588)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Sắp xếp theo thời gian: (a) lập Việt Minh; (b) Xô viết Nghệ Tĩnh; (c) Mặt trận Dân chủ Đông Dương; (d) chỉ thị Nhật - Pháp bắn nhau.\n2. Vì sao Hội nghị Trung ương 8 được xem là trở lại với tinh thần Cương lĩnh đầu tiên? Viết hai câu.\n3. Tìm một di tích 1930 - 1945 ở tỉnh bạn, ghi ba thông tin và nguồn.\n\n*Đáp án: (1) b, c, a, d. (2) Vì hội nghị đặt giải phóng dân tộc lên trên hết và tập hợp mọi người yêu nước, giống Cương lĩnh tháng 2/1930. (3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Sự chuyển hướng chiến lược 1939 - 1941, Luật Minh Khuê](https://luatminhkhue.vn/noi-dung-luan-cuong-chinh-tri-thang-10-1930-va-chu-truong-chuyen-huong-giai-phong-dan-toc-1939-1945.aspx).\n- [Xô viết Nghệ Tĩnh, Wikipedia (tiếng Anh)](https://en.wikipedia.org/wiki/Ngh%E1%BB%87-T%C4%A9nh_Soviets).",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i02_fc",
      "moduleId": "cph_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 2: Từ 1930 đến 1945 (9 thẻ)",
      "summary": "Thành lập Đảng, các cao trào và Cách mạng Tháng Tám.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "cph_fc02_1",
            "front": "Ba tổ chức cộng sản năm 1929",
            "back": "Đông Dương Cộng sản Đảng, An Nam Cộng sản Đảng, Đông Dương Cộng sản Liên đoàn"
          },
          {
            "id": "cph_fc02_2",
            "front": "Ai chủ trì hội nghị thành lập Đảng?",
            "back": "Nguyễn Ái Quốc, tại Cửu Long, Hương Cảng"
          },
          {
            "id": "cph_fc02_3",
            "front": "Cương lĩnh đầu tiên đặt nhiệm vụ nào lên trước?",
            "back": "Độc lập dân tộc"
          },
          {
            "id": "cph_fc02_4",
            "front": "Hạn chế của Luận cương 10/1930",
            "back": "Nặng về đấu tranh giai cấp, chưa đặt nhiệm vụ dân tộc lên hàng đầu"
          },
          {
            "id": "cph_fc02_5",
            "front": "Mục tiêu trước mắt 1936 - 1939",
            "back": "Tự do, dân chủ, cơm áo, hòa bình"
          },
          {
            "id": "cph_fc02_6",
            "front": "Việt Minh ra đời khi nào, ở đâu?",
            "back": "19/5/1941, Pác Bó, Cao Bằng"
          },
          {
            "id": "cph_fc02_7",
            "front": "Khẩu hiệu then chốt của chỉ thị 12/3/1945",
            "back": "Phá kho thóc, giải quyết nạn đói"
          },
          {
            "id": "cph_fc02_8",
            "front": "Ba thành phố và ba ngày của tháng 8/1945",
            "back": "Hà Nội 19/8, Huế 23/8, Sài Gòn 25/8"
          },
          {
            "id": "cph_fc02_9",
            "front": "Tính chất của Cách mạng Tháng Tám",
            "back": "Cách mạng giải phóng dân tộc"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i02_quiz",
      "moduleId": "cph_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 2: Từ 1930 đến 1945 (8 câu • 12 phút)",
      "summary": "Kiểm tra từ các phong trào yêu nước đến Cách mạng Tháng Tám.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "cph_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Hội nghị Trung ương nào hoàn chỉnh chủ trương đặt giải phóng dân tộc lên hàng đầu?",
            "options": [
              {
                "id": "a",
                "text": "Hội nghị lần thứ nhất, 10/1930"
              },
              {
                "id": "b",
                "text": "Hội nghị tháng 7/1936"
              },
              {
                "id": "c",
                "text": "Hội nghị lần thứ 8, 5/1941"
              },
              {
                "id": "d",
                "text": "Hội nghị lần thứ 15, 1/1959"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hội nghị do Nguyễn Ái Quốc chủ trì ở Pác Bó.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "cph_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Đại hội lần thứ nhất của Đảng họp ở đâu, năm nào?",
            "options": [
              {
                "id": "a",
                "text": "Ma Cao, 1935"
              },
              {
                "id": "b",
                "text": "Hà Nội, 1930"
              },
              {
                "id": "c",
                "text": "Tân Trào, 1945"
              },
              {
                "id": "d",
                "text": "Tuyên Quang, 1951"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đại hội họp từ 27 đến 31/3/1935 với 13 đại biểu.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "cph_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Sự kiện nào chính thức chấm dứt chế độ quân chủ ở Việt Nam?",
            "options": [
              {
                "id": "a",
                "text": "Nhật lật đổ Pháp ngày 9/3/1945"
              },
              {
                "id": "b",
                "text": "Vua Bảo Đại thoái vị ngày 30/8/1945"
              },
              {
                "id": "c",
                "text": "Khởi nghĩa Yên Bái tháng 2/1930"
              },
              {
                "id": "d",
                "text": "Tổng tuyển cử ngày 6/1/1946"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Lễ thoái vị diễn ra ở Huế, ba ngày trước Tuyên ngôn Độc lập.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "cph_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Điểm khác nhau lớn nhất giữa Cương lĩnh tháng 2/1930 và Luận cương tháng 10/1930 là gì?",
            "options": [
              {
                "id": "a",
                "text": "Cương lĩnh không nhắc tới chủ nghĩa cộng sản"
              },
              {
                "id": "b",
                "text": "Luận cương phản đối vai trò của công nhân"
              },
              {
                "id": "c",
                "text": "Cương lĩnh chủ trương chỉ đấu tranh nghị trường"
              },
              {
                "id": "d",
                "text": "Cương lĩnh đặt độc lập dân tộc lên trước và tập hợp lực lượng rộng hơn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hai văn kiện giống nhau về hướng đi lâu dài, khác nhau ở điều đặt lên trước.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "cph_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao thời cơ tháng 8/1945 chỉ kéo dài rất ngắn?",
            "options": [
              {
                "id": "a",
                "text": "Vì nhân dân không muốn khởi nghĩa"
              },
              {
                "id": "b",
                "text": "Vì mùa mưa sắp đến"
              },
              {
                "id": "c",
                "text": "Vì Pháp đã trở lại từ đầu tháng 8"
              },
              {
                "id": "d",
                "text": "Vì nó nằm giữa lúc Nhật đầu hàng và lúc quân Đồng minh kéo vào"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khi quân đội nước khác đã vào, việc giành chính quyền sẽ khó hơn nhiều.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "cph_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Trong giai đoạn 1936 - 1939, điều gì KHÔNG thay đổi?",
            "options": [
              {
                "id": "a",
                "text": "Mục tiêu trước mắt"
              },
              {
                "id": "b",
                "text": "Hình thức đấu tranh"
              },
              {
                "id": "c",
                "text": "Mục tiêu chiến lược về độc lập dân tộc"
              },
              {
                "id": "d",
                "text": "Tên và thành phần mặt trận"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Việc trước mắt đổi theo thời cuộc, còn mục tiêu lâu dài giữ nguyên.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "cph_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Một bạn viết: \"Nạn đói 1945 chỉ do thiên tai.\" Phản hồi nào có căn cứ nhất?",
            "options": [
              {
                "id": "a",
                "text": "Thiên tai có thật, nhưng việc thu thóc, ép trồng đay và cắt đường chở gạo làm nạn đói trầm trọng"
              },
              {
                "id": "b",
                "text": "Bạn nói đúng, không cần thêm gì"
              },
              {
                "id": "c",
                "text": "Không có thiên tai nào cả"
              },
              {
                "id": "d",
                "text": "Nạn đói là chuyện bịa"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Câu trả lời tốt thừa nhận phần đúng rồi bổ sung nguyên nhân bị bỏ sót.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "cph_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bạn vận động sinh viên phân loại rác. Khẩu hiệu nào học đúng cách làm của chỉ thị 12/3/1945?",
            "options": [
              {
                "id": "a",
                "text": "\"Vì một hành tinh xanh muôn đời\""
              },
              {
                "id": "b",
                "text": "\"Đổi 10 vỏ chai lấy một ly nước miễn phí ở căng tin hôm nay\""
              },
              {
                "id": "c",
                "text": "\"Hãy có ý thức hơn\""
              },
              {
                "id": "d",
                "text": "\"Môi trường là vấn đề toàn cầu\""
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Khẩu hiệu phá kho thóc thành công vì gắn mục tiêu lớn với một việc thiết thân làm được ngay.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 2"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i03_thread",
      "moduleId": "cph_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Ngàn cân treo sợi tóc, 1945 - 1946",
      "summary": "Ba thứ giặc, tổng tuyển cử và những bước lùi có tính toán.",
      "externalUrl": "https://www.youtube.com/watch?v=Ivi9GZ6zFhY",
      "contentText": "> Câu hỏi của bài: **Một chính phủ mới lập được vài tuần, ngân khố gần như trống rỗng, bốn phía đều có quân nước ngoài. Bạn sẽ làm việc gì trước?**\n\nHọc xong bài này, bạn phân tích các biện pháp giữ chính quyền trong những năm 1945 - 1946 và giải thích nghệ thuật nhân nhượng có nguyên tắc *(CLO1, CLO3)*.\n\n## 1. Ba thứ giặc\n\n- **Giặc đói:** nạn đói vừa cướp đi rất nhiều sinh mạng, đê vỡ, ruộng bỏ hoang.\n- **Giặc dốt:** khoảng 95% dân số không biết chữ.\n- **Giặc ngoại xâm:** quân Trung Hoa Dân Quốc ở phía bắc vĩ tuyến 16, quân Anh ở phía nam; ngày 23/9/1945 quân Pháp nổ súng ở Sài Gòn.\n\n## 2. Dựa vào dân để giữ chính quyền\n\n| Việc | Cách làm | Kết quả |\n| :--- | :--- | :--- |\n| Cứu đói | Nhường cơm sẻ áo, tăng gia sản xuất, giảm tô 25% | Nạn đói được đẩy lùi dần |\n| Diệt dốt | Nha Bình dân học vụ lập ngày 8/9/1945 | Lớp học mở ở đình, chùa, nhà dân |\n| Tài chính | Tuần lễ Vàng, 17 đến 24/9/1945 | 370 kg vàng và hàng chục triệu đồng |\n| Tính hợp pháp | Tổng tuyển cử ngày 6/1/1946 | Hơn 90% cử tri đi bầu, 333 đại biểu |\n\n## 3. Hòa để tiến\n\nKhông thể đánh nhiều kẻ thù cùng lúc, chính phủ lần lượt hòa với từng bên:\n\n1. **Tháng 9/1945 đến đầu tháng 3/1946:** hòa với quân Trung Hoa Dân Quốc ở miền Bắc, nhường 70 ghế Quốc hội không qua bầu cử cho Việt Quốc, Việt Cách; dồn sức đánh Pháp ở miền Nam.\n2. **6/3/1946:** ký Hiệp định Sơ bộ với Pháp để quân Trung Hoa Dân Quốc rút đi.\n3. **14/9/1946:** ký Tạm ước sau khi hội nghị Fontainebleau thất bại, giành thêm thời gian chuẩn bị.\n\nTháng 11/1945, Đảng tuyên bố \"tự giải tán\", thực chất rút vào hoạt động bí mật, để tránh bị chia rẽ và công kích.\n\n> [!EXAMPLE] Ví dụ 1: Đọc Hiệp định Sơ bộ như một cuộc đàm phán\n> **Nhượng:** cho 15.000 quân Pháp ra Bắc thay quân Trung Hoa Dân Quốc, trong thời hạn 5 năm.\n> **Được:** Pháp công nhận Việt Nam là quốc gia tự do, có chính phủ, nghị viện, quân đội, tài chính riêng; bớt được một đối thủ mạnh.\n> **Không nhượng:** chữ \"độc lập\" chưa đạt được, nên mục tiêu được giữ nguyên cho bước sau.\n\n> Nguồn: [Báo Chính phủ, Tổng tuyển cử và Chính phủ liên hiệp kháng chiến](https://chinhphu.vn/giai-doan-1945-1954-khang-chien-va-kien-quoc/iii-tong-tuyen-cu-thanh-lap-chinh-phu-lien-hiep-khang-chien-10001589); [Vietnam Law Magazine, Nhà nước dân chủ sau Cách mạng Tháng Tám (tiếng Anh)](https://vietnamlawmagazine.vn/consolidation-of-the-vietnams-young-peoples-democratic-state-right-after-the-august-revolution-4384.html)",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i03_line",
      "moduleId": "cph_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Đường lối kháng chiến: đánh lâu dài mà không kiệt sức",
      "summary": "Bốn phương châm, Việt Bắc 1947 và Biên giới 1950.",
      "externalUrl": "https://www.youtube.com/watch?v=WLG-EZsoIaU",
      "contentText": "> Câu hỏi của bài: **Quân Pháp có máy bay, xe tăng, tàu chiến. Phía Việt Nam bắt đầu bằng gậy tầm vông và súng cũ. Dựa vào đâu để tin là thắng?**\n\nHọc xong bài này, bạn giải thích bốn phương châm kháng chiến và minh họa bằng hai chiến dịch lớn *(CLO1, CLO2)*.\n\n## 1. Từ nhân nhượng đến cầm súng\n\nCuối năm 1946, quân Pháp chiếm Hải Phòng, Lạng Sơn rồi đòi tước vũ khí của tự vệ Hà Nội. Đêm 19/12/1946, cuộc kháng chiến toàn quốc bắt đầu. Đường lối được trình bày trong ba văn kiện: chỉ thị *Toàn dân kháng chiến* của Trung ương (12/12/1946), *Lời kêu gọi toàn quốc kháng chiến* của Hồ Chí Minh (19/12/1946) và tác phẩm *Kháng chiến nhất định thắng lợi* của Trường Chinh (1947).\n\n## 2. Bốn phương châm\n\n| Phương châm | Nghĩa là | Vì sao cần |\n| :--- | :--- | :--- |\n| **Toàn dân** | Ai cũng đánh giặc theo cách của mình: dân công, làm ruộng, cầm súng | Quân đội chính quy còn nhỏ |\n| **Toàn diện** | Quân sự, chính trị, kinh tế, văn hóa, ngoại giao | Địch cũng đánh trên mọi mặt |\n| **Lâu dài** | Vừa đánh vừa xây dựng, chuyển dần so sánh lực lượng | Pháp mạnh lúc đầu nhưng khó kéo dài chiến tranh ở xa |\n| **Dựa vào sức mình là chính** | Tranh thủ giúp đỡ bên ngoài nhưng không trông chờ | Đến đầu 1950 mới có nước công nhận ngoại giao |\n\n## 3. Hai cột mốc\n\n- **Việt Bắc, thu đông 1947:** từ 7/10/1947 quân Pháp nhảy dù và tiến công hòng bắt cơ quan đầu não. Đến 19/12/1947 phần lớn quân Pháp rút. Kế hoạch đánh nhanh thắng nhanh thất bại.\n- **Biên giới, thu đông 1950:** chiến dịch tiến công lớn đầu tiên do phía Việt Nam chủ động mở, khai thông biên giới, nối với các nước xã hội chủ nghĩa. Trước đó, ngày 18/1/1950 Trung Quốc và 30/1/1950 Liên Xô công nhận nước Việt Nam Dân chủ Cộng hòa.\n\n> [!EXAMPLE] Ví dụ 2: Phương châm toàn diện trong một ngôi làng\n> **Giả định một làng vùng tự do năm 1948:** quân sự có đội du kích gác đường; kinh tế có nông dân tăng vụ, nộp thóc nuôi quân; văn hóa có lớp bình dân học vụ buổi tối; chính trị có hội phụ nữ, hội nông dân họp bàn việc làng.\n> **Điều rút ra:** nếu chỉ có súng, làng ấy cầm cự được vài tuần. Có đủ bốn mặt, làng ấy cầm cự được nhiều năm.\n\n> [!WARNING] Lỗi hay gặp: Hiểu \"tự lực\" thành \"đóng cửa\"\n> Đường lối nói dựa vào sức mình **là chính**, không nói chỉ dựa vào sức mình. Từ năm 1950, viện trợ và cố vấn từ bên ngoài có vai trò đáng kể. Viết đủ cả hai vế sẽ đúng với tư liệu hơn.\n\n> Nguồn: [Vietjack, Những năm đầu kháng chiến toàn quốc](https://vietjack.com/giai-bai-tap-lich-su-12/ly-thuyet-nhung-nam-dau-cua-cuoc-khang-chien-toan-quoc-chong-thuc-dan-phap-1946-1950.jsp); [Báo Chính phủ, Đẩy mạnh cuộc kháng chiến](https://chinhphu.vn/giai-doan-1945-1954-khang-chien-va-kien-quoc/vi-day-manh-cuoc-khang-chien-chong-phap-10001591)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i03_second",
      "moduleId": "cph_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Đại hội II và hậu phương kháng chiến",
      "summary": "Đảng ra công khai, Chính cương năm 1951 và chính sách ruộng đất.",
      "externalUrl": "https://www.youtube.com/watch?v=O7xkZa13GhY",
      "contentText": "> Câu hỏi của bài: **Đang giữa chiến tranh, vì sao Đảng lại chọn bước ra công khai và đổi tên?**\n\nHọc xong bài này, bạn trình bày quyết định của Đại hội II và giải thích vai trò của hậu phương, kể cả chính sách ruộng đất *(CLO1, CLO2)*.\n\n## 1. Đại hội giữa rừng\n\nĐại hội II họp từ ngày 11 đến 19/2/1951 tại xã Vinh Quang, Chiêm Hóa, Tuyên Quang, có 158 đại biểu chính thức thay mặt 766.349 đảng viên. Đại hội quyết định mấy việc lớn:\n\n- Mỗi nước Đông Dương cần một đảng riêng, hợp với hoàn cảnh nước mình.\n- Ở Việt Nam, Đảng ra hoạt động công khai với tên **Đảng Lao động Việt Nam**.\n- Hồ Chí Minh được bầu làm Chủ tịch Đảng, Trường Chinh làm Tổng Bí thư.\n\nBáo cáo *Bàn về cách mạng Việt Nam* của Trường Chinh nêu 12 chính sách lớn, trong đó có đẩy mạnh kháng chiến, thi hành từng bước chính sách ruộng đất và xây dựng quân đội nhân dân.\n\n## 2. Ba nhiệm vụ của Chính cương\n\nChính cương Đảng Lao động Việt Nam xác định xã hội lúc đó có ba tính chất: dân chủ nhân dân, một phần thuộc địa và nửa phong kiến. Từ đó có ba nhiệm vụ: đánh đuổi đế quốc giành độc lập và thống nhất; xóa bỏ di tích phong kiến để người cày có ruộng; phát triển chế độ dân chủ nhân dân, gây cơ sở cho chủ nghĩa xã hội. Nhiệm vụ thứ nhất là trước hết.\n\n## 3. Hậu phương và ruộng đất\n\nNgười lính ra trận yên lòng khi gia đình ở quê có ruộng cày. Từ giảm tô, giảm tức, chính sách tiến tới **Luật Cải cách ruộng đất** được Quốc hội thông qua tháng 12/1953. Trong kháng chiến, chủ trương này động viên nông dân rất mạnh. Khi triển khai rộng ở miền Bắc sau năm 1954, nó phạm những sai lầm nghiêm trọng; Bài 4.1 sẽ nói kỹ.\n\n> [!EXAMPLE] Ví dụ 3: Vì sao đổi tên lại có ích?\n> **Người nghe trong nước:** trí thức, tư sản yêu nước, người có đạo dễ đứng chung hàng ngũ hơn dưới lá cờ kháng chiến.\n> **Lào và Campuchia:** mỗi nước có phong trào của mình, tránh cảm giác bị nước khác làm thay.\n> **Cái giá phải tính:** phải giải thích cho đảng viên rằng đổi tên không có nghĩa là đổi mục tiêu.\n\n> [!TIP] Góc nhìn Việt Nam: Liên hệ với công việc của bạn\n> Doanh nghiệp đổi tên thương hiệu cũng gặp ba câu hỏi ấy: khách hàng nào sẽ gần mình hơn, đối tác nghĩ gì, và nhân viên có hiểu vì sao phải đổi không. Đây chỉ là phép so sánh để dễ nhớ; một đảng chính trị khác một nhãn hàng ở mục đích và trách nhiệm.\n\n> Nguồn: [Bộ Công Thương, Đại hội II: Đại hội kháng chiến kiến quốc](https://moit.gov.vn/tin-tuc/dai-hoi-dai-bieu-toan-quoc-lan-thu-ii-cua-dang-khang-chien-kien-quoc.html)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i03_dienbien",
      "moduleId": "cph_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.4: Điện Biên Phủ và Hiệp định Giơnevơ",
      "summary": "Quyết định đổi phương châm tác chiến, kết quả ở bàn đàm phán và bài học.",
      "externalUrl": "https://www.youtube.com/watch?v=CD8sKixEDsI",
      "contentText": "> Câu hỏi của bài: **Pháo đã kéo vào trận địa, quân đã sẵn sàng, vậy mà chỉ huy lại ra lệnh kéo pháo ra. Vì sao đó là quyết định khó nhất?**\n\nHọc xong bài này, bạn thuật lại chiến dịch, phân tích việc đổi phương châm và đánh giá cả thắng lợi lẫn hạn chế của Hiệp định Giơnevơ *(CLO1, CLO2, CLO3)*.\n\n## 1. Hai kế hoạch gặp nhau ở một thung lũng\n\nTháng 11/1953, quân Pháp nhảy dù chiếm Điện Biên Phủ và xây thành tập đoàn cứ điểm mạnh. Ngày 6/12/1953, Bộ Chính trị quyết định mở chiến dịch. Phương án ban đầu là **đánh nhanh, giải quyết nhanh**. Sau khi xem xét lại, Đại tướng Võ Nguyên Giáp cùng Đảng ủy mặt trận chuyển sang **đánh chắc, tiến chắc**, vì bộ đội chưa có kinh nghiệm đánh cứ điểm lớn như vậy nên đánh nhanh không chắc thắng.\n\nChiến dịch mở màn ngày 13/3/1954 và kết thúc chiều 7/5/1954. Hơn 16.000 quân đối phương bị loại khỏi vòng chiến.\n\n## 2. Từ chiến hào đến bàn đàm phán\n\n| Điều đạt được | Điều chưa đạt |\n| :--- | :--- |\n| Các nước dự hội nghị cam kết tôn trọng độc lập, chủ quyền, thống nhất, toàn vẹn lãnh thổ của Việt Nam, Lào, Campuchia | Đất nước tạm chia ở vĩ tuyến 17 |\n| Pháp rút quân, miền Bắc hoàn toàn giải phóng | Tổng tuyển cử dự kiến tháng 7/1956 không diễn ra |\n\nHiệp định có hiệu lực pháp lý ngày 20/7/1954; nhiều sách ghi 21/7, vì các bên ký xong khi đã qua đêm. Đường vĩ tuyến 17 là **giới tuyến quân sự tạm thời**, không phải biên giới giữa hai quốc gia. Kết quả phản ánh so sánh lực lượng và lợi ích của nhiều nước lớn tại hội nghị.\n\n## 3. Kinh nghiệm chín năm\n\n- Đường lối đúng, giữ vững mục tiêu độc lập nhưng linh hoạt từng bước.\n- Vừa kháng chiến vừa kiến quốc, kết hợp chống đế quốc với chăm lo đời sống nông dân.\n- Xây dựng ba thứ quân: bộ đội chủ lực, bộ đội địa phương, dân quân du kích.\n- Kết hợp quân sự với ngoại giao: thắng ở chiến trường tạo thế ở bàn đàm phán.\n\n> [!EXAMPLE] Ví dụ 4: Quyết định kéo pháo ra, nhìn như người quản lý\n> **Áp lực phải làm tiếp:** công sức đã bỏ ra rất lớn, bộ đội đang hăng hái, kế hoạch đã được phổ biến.\n> **Câu hỏi đúng:** không phải \"đã tốn bao nhiêu\" mà là \"từ đây trở đi, cách nào chắc thắng hơn\".\n> **Khái niệm hôm nay:** đó là cách tránh bẫy chi phí chìm. Đổi kế hoạch khi dữ kiện thay đổi không phải là yếu đuối.\n\n> [!WARNING] Lỗi hay gặp: Chép sai tên và ngày\n> \"Hiệp định Giơnevơ chia Việt Nam thành hai nước\" là câu sai hay gặp nhất của phần này. Hãy viết: \"tạm thời lấy vĩ tuyến 17 làm giới tuyến quân sự, chờ tổng tuyển cử\".\n\n> Nguồn: [Báo Chính phủ, Chiến dịch Điện Biên Phủ và Hiệp định Giơnevơ](https://chinhphu.vn/giai-doan-1945-1954-khang-chien-va-kien-quoc/vii-chien-dich-dien-bien-phu-toan-thang-hiep-dinh-gionevo-duoc-ky-ket-10001574)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Xếp vào đúng phương châm: (a) Tuần lễ Vàng; (b) lớp học ban đêm ở vùng kháng chiến; (c) vừa đánh vừa giữ gìn lực lượng qua nhiều năm.\n2. Nêu một điều được và một điều chưa được của Hiệp định Giơnevơ.\n3. Kể lại một lần bạn phải bỏ kế hoạch đã chuẩn bị. Điều gì khiến bạn đổi ý?\n\n*Đáp án: (1) a: toàn dân, dựa vào sức mình; b: toàn diện; c: lâu dài. (2) Được: miền Bắc giải phóng. Chưa được: đất nước còn chia cắt. (3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Từ Ủy ban Dân tộc giải phóng đến Chính phủ lâm thời, Cổng Chính phủ](https://chinhphu.vn/giai-doan-1945-1954-khang-chien-va-kien-quoc/i-tu-uy-ban-dan-toc-giai-phong-den-chinh-phu-lam-thoi-nuoc-viet-nam-dan-chu-cong-hoa-10001588).\n- [Bài học thắng lợi Điện Biên Phủ, Võ Nguyên Giáp, báo Nhân Dân](https://special.nhandan.vn/bai-hoc-thang-loi-Dien-Bien-Phu-VoNguyeGiap/index.html).",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i03_fc",
      "moduleId": "cph_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 3: Kháng chiến 1945 - 1954 (9 thẻ)",
      "summary": "Giữ chính quyền, đường lối, đại hội và Điện Biên Phủ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "cph_fc03_1",
            "front": "Ba thứ giặc năm 1945",
            "back": "Giặc đói, giặc dốt, giặc ngoại xâm"
          },
          {
            "id": "cph_fc03_2",
            "front": "Tổng tuyển cử đầu tiên",
            "back": "6/1/1946; hơn 90% cử tri đi bầu; 333 đại biểu"
          },
          {
            "id": "cph_fc03_3",
            "front": "Hiệp định Sơ bộ 6/3/1946 nhằm làm gì?",
            "back": "Hòa với Pháp để quân Trung Hoa Dân Quốc rút, giành thời gian chuẩn bị"
          },
          {
            "id": "cph_fc03_4",
            "front": "Bốn phương châm kháng chiến",
            "back": "Toàn dân, toàn diện, lâu dài, dựa vào sức mình là chính"
          },
          {
            "id": "cph_fc03_5",
            "front": "Ý nghĩa của Việt Bắc 1947",
            "back": "Làm thất bại kế hoạch đánh nhanh thắng nhanh của Pháp"
          },
          {
            "id": "cph_fc03_6",
            "front": "Ý nghĩa của Biên giới 1950",
            "back": "Chiến dịch tiến công lớn đầu tiên do ta chủ động, khai thông biên giới"
          },
          {
            "id": "cph_fc03_7",
            "front": "Quyết định về tổ chức của Đại hội II",
            "back": "Mỗi nước Đông Dương có đảng riêng; Đảng Lao động Việt Nam ra công khai"
          },
          {
            "id": "cph_fc03_8",
            "front": "Phương châm được chọn ở Điện Biên Phủ",
            "back": "Đánh chắc, tiến chắc"
          },
          {
            "id": "cph_fc03_9",
            "front": "Vĩ tuyến 17 là gì?",
            "back": "Giới tuyến quân sự tạm thời, không phải biên giới quốc gia"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i03_quiz",
      "moduleId": "cph_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 3: Kháng chiến 1945 - 1954 (8 câu • 12 phút)",
      "summary": "Kiểm tra từ năm 1945 đến Hiệp định Giơnevơ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "cph_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Đại hội II của Đảng họp ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "Hương Cảng"
              },
              {
                "id": "b",
                "text": "Hà Nội"
              },
              {
                "id": "c",
                "text": "Tuyên Quang"
              },
              {
                "id": "d",
                "text": "Cao Bằng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đại hội họp tại huyện Chiêm Hóa, tháng 2/1951.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "cph_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Nha Bình dân học vụ được lập để làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Xóa nạn mù chữ"
              },
              {
                "id": "b",
                "text": "Huấn luyện sĩ quan"
              },
              {
                "id": "c",
                "text": "Thu thuế ruộng đất"
              },
              {
                "id": "d",
                "text": "In tiền giấy"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khoảng 95% dân số khi ấy không biết chữ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "cph_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Văn kiện nào KHÔNG thuộc nhóm trình bày đường lối kháng chiến chống Pháp?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ thị Toàn dân kháng chiến"
              },
              {
                "id": "b",
                "text": "Luận cương chính trị tháng 10/1930"
              },
              {
                "id": "c",
                "text": "Lời kêu gọi toàn quốc kháng chiến"
              },
              {
                "id": "d",
                "text": "Kháng chiến nhất định thắng lợi"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Luận cương ra đời trước cuộc kháng chiến toàn quốc 16 năm.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "cph_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao chính phủ nhường 70 ghế Quốc hội cho Việt Quốc và Việt Cách?",
            "options": [
              {
                "id": "a",
                "text": "Vì hai đảng này thắng cử"
              },
              {
                "id": "b",
                "text": "Vì Pháp yêu cầu"
              },
              {
                "id": "c",
                "text": "Để chuẩn bị chia đôi đất nước"
              },
              {
                "id": "d",
                "text": "Để giảm sức ép ở miền Bắc trong lúc phải đánh Pháp ở miền Nam"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đó là nhân nhượng có giới hạn để không phải đối đầu nhiều lực lượng cùng lúc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "cph_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Phương châm \"lâu dài\" dựa trên lý lẽ nào?",
            "options": [
              {
                "id": "a",
                "text": "Càng đánh lâu thì địch càng mạnh lên"
              },
              {
                "id": "b",
                "text": "Phải chờ nước khác đánh thay"
              },
              {
                "id": "c",
                "text": "Quân đội muốn tránh giao chiến"
              },
              {
                "id": "d",
                "text": "Cần thời gian để chuyển từ yếu thành mạnh, trong khi đối phương khó nuôi chiến tranh ở xa"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Thời gian được dùng để vừa đánh vừa xây dựng lực lượng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "cph_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào mô tả đúng kết quả của Hiệp định Giơnevơ?",
            "options": [
              {
                "id": "a",
                "text": "Việt Nam thống nhất ngay trong năm 1954"
              },
              {
                "id": "b",
                "text": "Việt Nam trở thành hai quốc gia vĩnh viễn"
              },
              {
                "id": "c",
                "text": "Miền Bắc giải phóng, đất nước tạm chia ở vĩ tuyến 17 chờ tổng tuyển cử"
              },
              {
                "id": "d",
                "text": "Quân Pháp ở lại miền Bắc 20 năm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Giới tuyến chỉ có tính quân sự và tạm thời.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "cph_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bạn đã làm nửa video thì phát hiện kịch bản sai dữ kiện chính. Cách làm nào giống quyết định ở Điện Biên Phủ?",
            "options": [
              {
                "id": "a",
                "text": "Dừng lại, sửa kịch bản và lịch làm việc dù phải làm lại một phần"
              },
              {
                "id": "b",
                "text": "Làm tiếp vì đã tốn nhiều công"
              },
              {
                "id": "c",
                "text": "Nộp luôn và mong không ai để ý"
              },
              {
                "id": "d",
                "text": "Bỏ hẳn bài tập"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Công sức đã bỏ ra không phải lý do để giữ một kế hoạch không chắc đúng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "cph_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn cần thương lượng với chủ nhà trọ trong khi còn nợ tiền học. Cách nào vận dụng đúng tinh thần nhân nhượng có nguyên tắc?",
            "options": [
              {
                "id": "a",
                "text": "Đồng ý mọi điều kiện để khỏi phiền"
              },
              {
                "id": "b",
                "text": "Nhường ở ngày đóng tiền, giữ vững mức giá đã ghi trong hợp đồng"
              },
              {
                "id": "c",
                "text": "Từ chối nói chuyện"
              },
              {
                "id": "d",
                "text": "Hứa điều mình không làm được"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Có điều nhường được, có điều phải giữ; hãy xác định trước ranh giới đó.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 3"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i03_group",
      "moduleId": "cph_m03",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, nhóm: Một quyết định, ba câu hỏi",
      "summary": "Tuần 2 đến 3: dựng lại một quyết định của Đảng giai đoạn 1930 - 1954 từ ít nhất ba nguồn, trình bày và thảo luận, chấm theo rubric thảo luận của đề cương.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để gợi ý câu hỏi, sắp xếp trang chiếu và kiểm tra chính tả. Ngày tháng, câu trích và kết luận phải do nhóm tìm trong nguồn và kiểm tra. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 6 người, tuần 2 đến tuần 3. Đề tài **Một quyết định, ba câu hỏi**: chọn một quyết định của Đảng trong giai đoạn 1930 - 1954 và trả lời: hoàn cảnh lúc đó ra sao, có những lựa chọn nào, kết quả để lại điều gì *(CLO1, CLO2, CLO3, CLO4, CLO5)*:\n\n1. **Chọn quyết định (tuần 2):** ví dụ hợp nhất ba tổ chức cộng sản; chuyển hướng ở Hội nghị Trung ương 8; phá kho thóc; ký Hiệp định Sơ bộ; đổi phương châm ở Điện Biên Phủ. Mỗi nhóm một quyết định khác nhau.\n2. **Tìm ít nhất ba nguồn**, trong đó có một văn kiện hoặc hồi ký và một công trình của người đời sau. Điền phiếu đọc nguồn ở phần Tổng quan.\n3. **Dựng lại lúc quyết định:** lập bảng hai cột \"điều họ biết khi ấy\" và \"điều chúng ta biết bây giờ\".\n4. **Xét ít nhất hai lựa chọn khác**, nêu lợi và hại của từng lựa chọn.\n5. **Đánh giá:** một kết quả tích cực, một hạn chế hoặc cái giá, một điều nhóm chưa chắc.\n6. **Trình bày và thảo luận (tuần 3):** 7 phút trình bày, 5 phút hỏi đáp. Mỗi thành viên nói ít nhất một phần và mỗi nhóm đặt một câu hỏi cho nhóm khác.\n\n**Sản phẩm:** 6 đến 8 trang chiếu, phiếu đọc nguồn, bảng phân công. Một thành viên nộp đường dẫn cho cả nhóm. Số trang và thời lượng là gợi ý của khóa mở; nếu học tại trường, hãy theo yêu cầu của giảng viên.\n\n> [!TIP] Câu hỏi mở đầu gây chú ý\n> Đừng mở đầu bằng tiểu sử hay định nghĩa. Hãy đặt người nghe vào chỗ khó: \"Nếu là bạn, tối hôm ấy bạn chọn gì?\" rồi mới kể tiếp.\n\n> [!WARNING] Chấm điểm người xưa bằng hiểu biết hôm nay\n> Câu \"đáng lẽ họ phải biết rằng...\" cần bằng chứng rằng khi ấy họ có thể biết. Nếu không có bằng chứng, hãy viết \"về sau mới thấy rằng...\".",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Thái độ tham gia (CLO3, CLO4)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Tích cực, đúng hạn, tôn trọng ý kiến khác, phân công rõ."
          },
          {
            "criterion": "Kỹ năng thảo luận (CLO2)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Trình bày rõ trong 7 phút, lắng nghe, đặt câu hỏi và trả lời bằng tư liệu; ai cũng được nói."
          },
          {
            "criterion": "Chất lượng đóng góp ý kiến (CLO1, CLO5)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Ít nhất ba nguồn, đặt sự kiện vào hoàn cảnh, xét lựa chọn khác, nêu cả kết quả lẫn cái giá."
          }
        ]
      },
      "estimatedMinutes": 180,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i04_north",
      "moduleId": "cph_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Miền Bắc sau hòa bình: thành quả và sai lầm được thừa nhận",
      "summary": "Cải cách ruộng đất, sửa sai và ba năm cải tạo 1958 - 1960.",
      "externalUrl": "https://www.youtube.com/watch?v=M54Z7HXFrRc",
      "contentText": "> Câu hỏi của bài: **Một chủ trương mang lại ruộng đất cho hơn hai triệu hộ dân vẫn có thể gây ra oan sai nghiêm trọng. Người học sử nên viết về nó thế nào?**\n\nHọc xong bài này, bạn trình bày kết quả và sai lầm của cải cách ruộng đất, cách sửa sai, và nêu bài học về lãnh đạo *(CLO1, CLO3)*.\n\n## 1. Việc phải làm sau tháng 7/1954\n\nNgày 10/10/1954 bộ đội về tiếp quản Hà Nội. Miền Bắc phải hàn gắn vết thương chiến tranh, khôi phục ruộng đồng, đường sắt, nhà máy, và hoàn thành cải cách ruộng đất đã bắt đầu trong kháng chiến.\n\n## 2. Cải cách ruộng đất: nhìn đủ hai mặt\n\n| Kết quả đến cuối năm 1956 ở miền Bắc | Sai lầm đã được thừa nhận |\n| :--- | :--- |\n| 810.000 ha ruộng và 74.000 trâu bò chia cho nông dân | Quy sai thành phần, kể cả người có công với kháng chiến |\n| 2,1 triệu hộ, hơn 10 triệu người được hưởng | Dùng đấu tố tràn lan, xử oan nhiều người |\n| Khẩu hiệu \"Người cày có ruộng\" thành hiện thực | Đánh vào tổ chức đảng ở cơ sở khi chỉnh đốn |\n\n**Sửa sai ra sao?** Từ tháng 4/1956 đã có chỉ thị sửa sai. Ngày 18/8/1956, Hồ Chí Minh gửi thư cho đồng bào nông thôn, thừa nhận có sai lầm. Hội nghị Trung ương 10 mùa thu năm 1956 phân tích sai lầm, thi hành kỷ luật một số lãnh đạo phụ trách; Trường Chinh thôi giữ chức Tổng Bí thư. Kỳ họp Quốc hội cuối năm 1956, đầu năm 1957 thông qua chương trình sửa sai. Nhiều người được trả lại danh dự, tài sản, nhưng có những mất mát không bù đắp được.\n\n## 3. Cải tạo và phát triển, 1958 - 1960\n\nTừ 1958, miền Bắc đưa nông dân, thợ thủ công vào hợp tác xã và cải tạo tư sản bằng hình thức hòa bình. Đến cuối năm 1960 hợp tác hóa cơ bản hoàn thành. Phong trào tạo được sức người, sức của cho giai đoạn sau. Mặt khác, tốc độ quá nhanh khiến nhiều hợp tác xã quản lý yếu; vấn đề này sẽ trở lại ở Bài 5.\n\n> [!EXAMPLE] Ví dụ 1: Hai câu viết về cùng một việc\n> **Câu yếu:** \"Cải cách ruộng đất là thắng lợi to lớn, chỉ có vài khuyết điểm nhỏ.\"\n> **Câu chặt chẽ:** \"Cải cách ruộng đất xóa bỏ sở hữu địa chủ ở miền Bắc, nhưng phạm sai lầm nghiêm trọng, kéo dài về quy thành phần và phương pháp đấu tố; Trung ương thừa nhận và sửa sai từ năm 1956.\"\n> **Khác ở đâu:** câu thứ hai có kết quả, có loại sai lầm, có ai làm gì và khi nào.\n\n> [!TIP] Góc nhìn Việt Nam: Một bài học về lãnh đạo\n> Sai lầm năm 1956 có gốc ở chỗ áp dụng máy móc kinh nghiệm bên ngoài, chạy theo chỉ tiêu và thiếu kênh để cấp dưới nói lại. Bất kỳ tổ chức nào hôm nay, từ một công ty đến một khoa ở trường đại học, cũng gặp ba nguy cơ này.\n\n> Nguồn: [Báo Chính phủ, Hoàn thành cải cách ruộng đất và khôi phục kinh tế 1955 - 1957](https://chinhphu.vn/giai-doan-1955-1975-xay-dung-cnxh-va-dau-tranh-thong-nhat-dat-nuoc/1-hoan-thanh-cai-cach-ruong-dat-va-khoi-phuc-kinh-te-quoc-dan-1955-1957-10001592)",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i04_south",
      "moduleId": "cph_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Nghị quyết 15, Đồng khởi và Đại hội III",
      "summary": "Từ đấu tranh chính trị đến kết hợp vũ trang, và chiến lược hai miền.",
      "externalUrl": "https://www.youtube.com/watch?v=tBPXwyoKt9U",
      "contentText": "> Câu hỏi của bài: **Cùng một lúc, một nửa đất nước xây nhà máy, nửa kia cầm súng. Một đảng có thể theo hai chiến lược khác nhau không?**\n\nHọc xong bài này, bạn giải thích sự ra đời của Nghị quyết 15 và phân tích chiến lược hai miền của Đại hội III *(CLO1, CLO2)*.\n\n## 1. Miền Nam sau năm 1954\n\nTổng tuyển cử không diễn ra. Chính quyền Ngô Đình Diệm, được Mỹ hậu thuẫn, truy bắt người kháng chiến cũ và ban hành **Luật 10/59** với hình phạt tử hình. Trong những năm đầu, chủ trương chung là đấu tranh chính trị, giữ gìn lực lượng. Tổn thất ngày càng lớn đặt ra câu hỏi: có được dùng vũ khí không?\n\n## 2. Nghị quyết 15 và Đồng khởi\n\nHội nghị Trung ương 15 (mở rộng) họp tháng 1/1959, do Hồ Chí Minh chủ trì. Con đường được xác định là khởi nghĩa giành chính quyền về tay nhân dân, lấy sức mạnh của quần chúng, dựa vào lực lượng chính trị là chủ yếu, **kết hợp với lực lượng vũ trang**.\n\n- Tháng 2/1959: nổi dậy ở Bác Ái (Ninh Thuận). Ngày 28/8/1959: Trà Bồng (Quảng Ngãi).\n- Ngày 17/1/1960: Bến Tre mở đầu Đồng khởi, rồi lan khắp Nam Bộ.\n- Cuối 1960: 1.383 trong 2.627 xã ở miền Nam có chính quyền tự quản của nhân dân, tức khoảng 53%.\n- Ngày 20/12/1960: Mặt trận Dân tộc Giải phóng miền Nam Việt Nam ra đời.\n\n## 3. Đại hội III: một đất nước, hai nhiệm vụ\n\nĐại hội họp ở Hà Nội từ 5 đến 10/9/1960, bầu Lê Duẩn làm Bí thư thứ nhất và Hồ Chí Minh làm Chủ tịch Đảng.\n\n| Miền | Nhiệm vụ | Vai trò |\n| :--- | :--- | :--- |\n| Bắc | Cách mạng xã hội chủ nghĩa; kế hoạch 5 năm 1961 - 1965 | Quyết định **nhất** đối với toàn bộ cách mạng và thống nhất |\n| Nam | Cách mạng dân tộc dân chủ nhân dân | Quyết định **trực tiếp** đối với giải phóng miền Nam |\n\n> [!EXAMPLE] Ví dụ 2: Hai nhiệm vụ gặp nhau trên một con đường\n> **Hậu phương:** một hợp tác xã ở Thái Bình giao thóc và tiễn thanh niên lên đường.\n> **Con đường:** từ tháng 5/1959 đường Trường Sơn được mở để đưa người và hàng vào Nam.\n> **Tiền tuyến:** lực lượng miền Nam mạnh lên, giữ chân đối phương, nhờ đó miền Bắc có thời gian xây dựng.\n> **Vậy:** hai chiến lược khác nhau nhưng chung một mục tiêu là hòa bình, thống nhất.\n\n> [!WARNING] Lỗi hay gặp: Đảo vai trò hai miền\n> Đề thi hay hỏi miền nào \"quyết định nhất\" và miền nào \"quyết định trực tiếp\". Miền Bắc: quyết định nhất, vì là hậu phương của cả nước. Miền Nam: quyết định trực tiếp, vì nơi đó trực tiếp đối đầu.\n\n> Nguồn: [Báo Chính phủ, Nhân dân miền Nam chống xâm lược](https://chinhphu.vn/giai-doan-1955-1975-xay-dung-cnxh-va-dau-tranh-thong-nhat-dat-nuoc/ii-nhan-dan-mien-nam-truc-tiep-chong-xam-luoc-my-va-tay-sai-lam-pha-san-nhieu-chien-luoc-chien-t-10000630); [Báo Nhân Dân, Đại hội lần thứ III của Đảng](https://nhandan.vn/dai-hoi-lan-thu-iii-cua-dang-xay-dung-chu-nghia-xa-hoi-o-mien-bac-dau-tranh-giai-phong-mien-nam-post479279.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i04_escalation",
      "moduleId": "cph_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Hai chiến lược chiến tranh và Tết Mậu Thân, 1961 - 1968",
      "summary": "Chiến tranh đặc biệt, chiến tranh cục bộ, hai hội nghị Trung ương năm 1965 và bước ngoặt 1968.",
      "externalUrl": "https://www.youtube.com/watch?v=YpThj9yGzeM",
      "contentText": "> Câu hỏi của bài: **Một cuộc tiến công chịu tổn thất nặng về quân sự vẫn có thể làm thay đổi cả cuộc chiến không?**\n\nHọc xong bài này, bạn so sánh các chiến lược chiến tranh của Mỹ và đánh giá nhiều chiều sự kiện Tết Mậu Thân *(CLO1, CLO3)*.\n\n## 1. Hai bậc thang leo thang\n\n| Tiêu chí | Chiến tranh đặc biệt | Chiến tranh cục bộ |\n| :--- | :--- | :--- |\n| Thời gian | 1961 - 1965 | 1965 - 1968 |\n| Lực lượng chính | Quân đội Sài Gòn, cố vấn và vũ khí Mỹ | Quân viễn chinh Mỹ và đồng minh, cùng quân đội Sài Gòn |\n| Quy mô quân Mỹ | Khoảng 11.300 cuối 1962; khoảng 20.000 cuối 1964 | Khoảng 180.000 cuối 1965 và tiếp tục tăng |\n| Biện pháp nổi bật | Lập ấp chiến lược | Hành quân tìm diệt; ném bom miền Bắc |\n| Trận đánh tiêu biểu | Ấp Bắc, 2/1/1963 | Vạn Tường, 18/8/1965 |\n\n## 2. Năm 1965: có dám đánh Mỹ không?\n\nHội nghị Trung ương 11 (3/1965) và 12 (12/1965) nhận định: Mỹ đưa quân vào là vì chiến lược trước thất bại, so sánh lực lượng trên chiến trường **không thay đổi lớn**. Quyết tâm được đề ra: cả nước kháng chiến, đánh lâu dài, dựa vào sức mình là chính, tranh thủ giành thắng lợi quyết định trong thời gian tương đối ngắn. Miền Bắc chuyển hướng kinh tế sang thời chiến, vừa sản xuất vừa chiến đấu.\n\n## 3. Tết Mậu Thân 1968: ba câu hỏi\n\n1. **Chuyện gì xảy ra?** Đêm 30 rạng 31/1/1968, quân giải phóng đồng loạt tiến công 4 trong 6 thành phố, 37 trong 42 thị xã và nhiều quận lỵ, trong đó có Sài Gòn và Huế.\n2. **Được gì?** Ý chí của chính quyền Mỹ lung lay. Ngày 31/3/1968, Tổng thống Johnson tuyên bố hạn chế ném bom miền Bắc và chấp nhận đàm phán. Hội nghị Paris mở ngày 13/5/1968.\n3. **Mất gì?** Lực lượng giải phóng tổn thất lớn, nhất là ở các đợt sau; nhiều vùng nông thôn bị mất. Nguyên nhân thường được nêu: đánh giá chưa sát tình hình, chậm chuyển hướng khi yếu tố bất ngờ không còn. Người dân thường cũng chịu nhiều thương vong.\n\n> [!EXAMPLE] Ví dụ 3: Kết quả quân sự và kết quả chiến lược\n> **Nếu chỉ đếm quân số:** phía tiến công thiệt hại nặng, không giữ được các thành phố.\n> **Nếu xét ý chí đối phương:** trước Tết, dư luận Mỹ nghe nói thắng lợi đã gần. Sau Tết, niềm tin ấy đổ vỡ và Washington phải ngồi vào bàn đàm phán.\n> **Kết luận:** nêu cả hai, rồi nói rõ bạn đang đánh giá theo tiêu chí nào.\n\n> [!TIP] Góc nhìn Việt Nam: Nói chuyện với người từng sống qua chiến tranh\n> Gia đình bạn có thể có người từng ở những phía khác nhau. Hãy hỏi về đời sống trước: hồi đó ăn gì, học ở đâu, sợ điều gì. Lắng nghe, không tranh thắng thua, và xin phép trước khi ghi âm hay kể lại.\n\n> Nguồn: [Báo Chính phủ, Đánh thắng Chiến tranh đặc biệt](https://chinhphu.vn/giai-doan-1955-1975-xay-dung-cnxh-va-dau-tranh-thong-nhat-dat-nuoc/2-danh-thang-chien-luoc-chien-tranh-dac-biet-cua-my-1961-1965-10001594); [Báo Chính phủ, Tết Mậu Thân 1968](https://chinhphu.vn/giai-doan-1955-1975-xay-dung-cnxh-va-dau-tranh-thong-nhat-dat-nuoc/3-cuoc-tong-tien-cong-va-noi-day-tet-mau-than-1968-danh-thang-chien-luoc-chien-tranh-cuc-bo-cua--10001024)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i04_paris",
      "moduleId": "cph_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.4: Vừa đánh vừa đàm, 1969 - 1973",
      "summary": "Ngoại giao thành một mặt trận, 12 ngày đêm cuối năm 1972 và Hiệp định Paris.",
      "externalUrl": "https://www.youtube.com/watch?v=zZINNIaCC00",
      "contentText": "> Câu hỏi của bài: **Đàm phán suốt gần năm năm mới ký được. Vì sao không ký sớm hơn, và điều gì cuối cùng khiến các bên đặt bút?**\n\nHọc xong bài này, bạn trình bày sự phối hợp quân sự, chính trị, ngoại giao và nội dung chính của Hiệp định Paris *(CLO1, CLO2)*.\n\n## 1. Mặt trận thứ ba\n\nTháng 1/1967, Hội nghị Trung ương 13 nâng **ngoại giao** thành một mặt trận, bên cạnh quân sự và chính trị. Nguyên tắc rất thực tế: chỉ có thể giành ở bàn đàm phán những gì đã giành được trên chiến trường, nhưng ngoại giao cũng có vai trò chủ động, nhất là khi nhân dân thế giới lên tiếng.\n\n## 2. \"Việt Nam hóa chiến tranh\"\n\nTừ 1969, chính quyền Nixon rút dần quân Mỹ, tăng quân và vũ khí cho Sài Gòn, mở rộng chiến tranh sang Campuchia và Lào. Ngày 2/9/1969 Hồ Chí Minh qua đời, để lại bản Di chúc với lời dặn về đoàn kết và về việc chăm lo cho nhân dân sau chiến tranh. Cuộc tiến công chiến lược năm 1972 làm thay đổi thế trận ở miền Nam.\n\n## 3. Từ bản dự thảo đến chữ ký\n\n| Thời điểm | Sự kiện |\n| :--- | :--- |\n| 8/10/1972 | Phía Việt Nam đưa ra dự thảo hiệp định |\n| 18/12/1972 | Mỹ mở chiến dịch ném bom Hà Nội, Hải Phòng bằng máy bay B-52, kéo dài 12 ngày đêm |\n| 27/1/1973 | Ký Hiệp định Paris |\n| 29/3/1973 | Toán lính Mỹ cuối cùng rời Việt Nam |\n\nĐiểm cốt lõi của Hiệp định: Mỹ và các nước tôn trọng độc lập, chủ quyền, thống nhất, toàn vẹn lãnh thổ của Việt Nam; Mỹ rút hết quân; quân đội miền Bắc đang ở miền Nam **không bị yêu cầu rút**. Điểm cuối này quyết định thế trận sau năm 1973.\n\n> [!EXAMPLE] Ví dụ 4: Một mục tiêu, hai bước đi\n> **Bước một:** buộc quân Mỹ rút. Hiệp định Paris hoàn thành bước này.\n> **Bước hai:** thống nhất đất nước. Bước này còn phải làm tiếp đến năm 1975.\n> **Bài học đàm phán:** chia mục tiêu lớn thành bước, bước nào đủ điều kiện thì chốt bước đó, không đòi tất cả trong một lần.\n\n> [!WARNING] Lỗi hay gặp: Tưởng năm 1973 chiến tranh đã hết\n> Hiệp định Paris chấm dứt sự tham chiến trực tiếp của quân Mỹ, chưa chấm dứt chiến tranh ở miền Nam. Hội nghị Trung ương 21 (7/1973) khẳng định tiếp tục con đường bạo lực cách mạng.\n\n> Nguồn: [Báo Nhân Dân, Hiệp định Paris](https://nhandan.vn/post-736201.html)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i04_spring",
      "moduleId": "cph_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.5: Mùa xuân 1975",
      "summary": "Nhìn ra thời cơ, 55 ngày đêm, ý nghĩa, nguyên nhân và cái giá của chiến tranh.",
      "externalUrl": "https://www.youtube.com/watch?v=cSjffDVnDoU",
      "contentText": "> Câu hỏi của bài: **Kế hoạch ban đầu là hai năm, thực tế chỉ mất 55 ngày đêm. Kế hoạch sai hay người lãnh đạo giỏi đổi kế hoạch?**\n\nHọc xong bài này, bạn thuật lại ba đòn tiến công, phân tích nguyên nhân thắng lợi và trình bày ý nghĩa với thái độ hòa hợp *(CLO1, CLO2, CLO3)*.\n\n## 1. Đọc thời cơ\n\nBộ Chính trị họp tháng 10/1974 và từ cuối 1974 sang đầu tháng 1/1975. Kế hoạch: giải phóng miền Nam trong hai năm 1975 - 1976, nhưng **nếu thời cơ đến sớm thì giải phóng ngay trong năm 1975**. Đây là kế hoạch có sẵn phương án thay đổi.\n\n## 2. Ba đòn tiến công\n\n| Chiến dịch | Thời gian | Điểm chính |\n| :--- | :--- | :--- |\n| Tây Nguyên | 10 - 24/3/1975 | Đánh vào Buôn Ma Thuột, nơi phòng thủ sơ hở |\n| Huế - Đà Nẵng | 21 - 29/3/1975 | Huế giải phóng 26/3, Đà Nẵng 29/3 |\n| Hồ Chí Minh | 26 - 30/4/1975 | 11 giờ 30 ngày 30/4, cờ bay trên Dinh Độc Lập |\n\nTrong tháng 4, các đảo ở Trường Sa do quân đội Sài Gòn đóng giữ cũng được tiếp quản (14 đến 29/4).\n\n## 3. Ý nghĩa, nguyên nhân, cái giá\n\n- **Ý nghĩa:** kết thúc 21 năm chia cắt, thống nhất đất nước, chấm dứt chiến tranh kéo dài 30 năm từ 1945.\n- **Nguyên nhân:** sự lãnh đạo của Đảng với đường lối độc lập, tự chủ; sức chịu đựng, hy sinh của nhân dân cả hai miền; hậu phương miền Bắc; liên minh ba nước Đông Dương; sự giúp đỡ của Liên Xô, Trung Quốc và nhân dân thế giới, kể cả người Mỹ phản chiến.\n- **Cái giá:** hàng triệu người chết, bị thương, nhiễm chất độc da cam; nhiều gia đình ly tán. Ngày 30/4 có người vui, có người buồn; chính sách hòa hợp dân tộc bắt đầu từ việc thừa nhận điều đó.\n\n> [!EXAMPLE] Ví dụ 5: Kế hoạch tốt có nhánh dự phòng\n> **Nhánh chính:** hai năm 1975 - 1976.\n> **Điều kiện chuyển nhánh:** đối phương tan rã nhanh hơn dự kiến, đặc biệt sau khi rút bỏ Tây Nguyên.\n> **Nhánh nhanh:** cuối tháng 3/1975, Bộ Chính trị quyết định giải phóng miền Nam trước mùa mưa.\n> **Áp dụng:** khi lập kế hoạch khởi nghiệp hay học tập, hãy viết sẵn dấu hiệu nào thì tăng tốc, dấu hiệu nào thì dừng.\n\n> [!TIP] Góc nhìn Việt Nam: Dùng từ với tinh thần hòa hợp\n> Trong bài viết học thuật, hãy ưu tiên từ trung tính như \"chính quyền Sài Gòn\", \"quân đội Sài Gòn\", và để những từ nặng cảm xúc ở trong trích dẫn nguyên văn. Người đọc sẽ tin lập luận của bạn hơn.\n\n> Nguồn: [Báo Chính phủ, Tổng tiến công và nổi dậy mùa Xuân 1975](https://chinhphu.vn/giai-doan-1955-1975-xay-dung-cnxh-va-dau-tranh-thong-nhat-dat-nuoc/6-tong-tien-cong-va-noi-day-mua-xuan-1975-giai-phong-hoan-toan-mien-nam-10001596)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Ghép chiến lược với đặc điểm: (a) chiến tranh đặc biệt; (b) chiến tranh cục bộ; (c) Việt Nam hóa chiến tranh. Đặc điểm: (1) quân viễn chinh Mỹ trực tiếp đánh; (2) rút dần quân Mỹ; (3) cố vấn Mỹ và ấp chiến lược.\n2. Tính tỷ lệ thị xã bị tiến công trong Tết Mậu Thân: 37 trên 42.\n3. Viết 150 từ về ngày 30/4/1975 sao cho người từng ở bất kỳ phía nào đọc cũng thấy được tôn trọng.\n\n*Đáp án: (1) a với 3, b với 1, c với 2. (2) Khoảng 88%. (3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Thắng lợi vĩ đại, sự lãnh đạo đúng đắn của Đảng, báo Nhân Dân](https://special.nhandan.vn/thangloividai-sulanhdaodungdancuadang/index.html).",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i04_fc",
      "moduleId": "cph_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 4: Từ 1954 đến 1975 (9 thẻ)",
      "summary": "Hai miền, hai nhiệm vụ, một mục tiêu thống nhất.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "cph_fc04_1",
            "front": "Sai lầm chính của cải cách ruộng đất",
            "back": "Quy sai thành phần, đấu tố tràn lan, đánh vào tổ chức cơ sở"
          },
          {
            "id": "cph_fc04_2",
            "front": "Nghị quyết 15 (1/1959) nêu phương pháp gì?",
            "back": "Lực lượng chính trị là chủ yếu, kết hợp lực lượng vũ trang"
          },
          {
            "id": "cph_fc04_3",
            "front": "Đồng khởi bắt đầu ở đâu?",
            "back": "Bến Tre, 17/1/1960"
          },
          {
            "id": "cph_fc04_4",
            "front": "Vai trò của miền Bắc theo Đại hội III",
            "back": "Quyết định nhất đối với toàn bộ cách mạng"
          },
          {
            "id": "cph_fc04_5",
            "front": "Vai trò của miền Nam theo Đại hội III",
            "back": "Quyết định trực tiếp đối với giải phóng miền Nam"
          },
          {
            "id": "cph_fc04_6",
            "front": "Chiến tranh đặc biệt và cục bộ khác nhau ở đâu?",
            "back": "Cục bộ có quân viễn chinh Mỹ trực tiếp tham chiến"
          },
          {
            "id": "cph_fc04_7",
            "front": "Hội nghị Trung ương 13 (1/1967)",
            "back": "Mở ngoại giao thành một mặt trận"
          },
          {
            "id": "cph_fc04_8",
            "front": "Ngày ký Hiệp định Paris",
            "back": "27/1/1973"
          },
          {
            "id": "cph_fc04_9",
            "front": "Ba chiến dịch lớn năm 1975",
            "back": "Tây Nguyên, Huế - Đà Nẵng, Hồ Chí Minh"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i04_quiz",
      "moduleId": "cph_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 4: Từ 1954 đến 1975 (8 câu • 12 phút)",
      "summary": "Kiểm tra chiến lược hai miền, các bước ngoặt và cách đánh giá.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "cph_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Mặt trận Dân tộc Giải phóng miền Nam Việt Nam ra đời khi nào?",
            "options": [
              {
                "id": "a",
                "text": "20/7/1954"
              },
              {
                "id": "b",
                "text": "27/1/1973"
              },
              {
                "id": "c",
                "text": "20/12/1960"
              },
              {
                "id": "d",
                "text": "30/4/1975"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mặt trận ra đời sau phong trào Đồng khởi năm 1960.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "cph_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Đại hội III bầu ai làm Bí thư thứ nhất?",
            "options": [
              {
                "id": "a",
                "text": "Lê Duẩn"
              },
              {
                "id": "b",
                "text": "Trường Chinh"
              },
              {
                "id": "c",
                "text": "Trần Phú"
              },
              {
                "id": "d",
                "text": "Nguyễn Văn Linh"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đại hội họp tháng 9/1960 ở Hà Nội.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "cph_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Hội nghị Trung ương nào mở ra con đường kết hợp đấu tranh chính trị với vũ trang ở miền Nam?",
            "options": [
              {
                "id": "a",
                "text": "Hội nghị lần thứ 10 (1956)"
              },
              {
                "id": "b",
                "text": "Hội nghị lần thứ 15 (1/1959)"
              },
              {
                "id": "c",
                "text": "Hội nghị lần thứ 13 (1/1967)"
              },
              {
                "id": "d",
                "text": "Hội nghị lần thứ 21 (7/1973)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phong trào Đồng khởi là kết quả của nghị quyết này khi đi vào thực tế.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "cph_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Theo Đại hội III, vì sao cách mạng ở miền Bắc có vai trò quyết định nhất?",
            "options": [
              {
                "id": "a",
                "text": "Vì miền Bắc đông dân hơn mọi nơi"
              },
              {
                "id": "b",
                "text": "Vì miền Bắc trực tiếp đánh Mỹ trên bộ"
              },
              {
                "id": "c",
                "text": "Vì miền Bắc không còn khó khăn kinh tế"
              },
              {
                "id": "d",
                "text": "Vì miền Bắc là hậu phương, căn cứ của cách mạng cả nước"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Miền Nam giữ vai trò quyết định trực tiếp vì ở đó diễn ra cuộc đối đầu trực tiếp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "cph_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nói Tết Mậu Thân 1968 là bước ngoặt dù tổn thất quân sự lớn?",
            "options": [
              {
                "id": "a",
                "text": "Vì các thành phố được giữ lâu dài"
              },
              {
                "id": "b",
                "text": "Vì chiến tranh kết thúc ngay sau đó"
              },
              {
                "id": "c",
                "text": "Vì phía Mỹ không có thương vong"
              },
              {
                "id": "d",
                "text": "Vì nó làm lung lay ý chí của chính quyền Mỹ và dẫn tới đàm phán"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mục tiêu của một cuộc chiến còn nằm ở ý chí của đối phương.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "cph_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Hiệp định Paris có tác động nào tới so sánh lực lượng?",
            "options": [
              {
                "id": "a",
                "text": "Quân Mỹ tăng gấp đôi"
              },
              {
                "id": "b",
                "text": "Miền Bắc phải rút toàn bộ lực lượng"
              },
              {
                "id": "c",
                "text": "Quân Mỹ rút hết, trong khi lực lượng cách mạng vẫn ở lại miền Nam"
              },
              {
                "id": "d",
                "text": "Đất nước thống nhất ngay trong ngày ký"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Điều này mở ra thế trận mới cho giai đoạn 1973 - 1975.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "cph_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Bạn viết về cải cách ruộng đất cho báo tường của khoa. Đoạn nào cân bằng và có căn cứ nhất?",
            "options": [
              {
                "id": "a",
                "text": "Nêu số hộ được chia ruộng, các loại sai lầm, thời điểm thừa nhận và sửa sai, kèm nguồn"
              },
              {
                "id": "b",
                "text": "Chỉ nêu số ruộng đã chia"
              },
              {
                "id": "c",
                "text": "Chỉ kể một câu chuyện oan khuất và không ghi nguồn"
              },
              {
                "id": "d",
                "text": "Tránh đề tài này vì nhạy cảm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cân bằng nghĩa là đủ mặt và có nguồn, không phải là nói cho nhẹ đi.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "cph_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm khởi nghiệp của bạn dự tính 12 tháng để có 1.000 khách hàng, nhưng sau 3 tháng đã có 800. Bài học năm 1975 gợi ý điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Giữ nguyên kế hoạch vì đã duyệt"
              },
              {
                "id": "b",
                "text": "Xem lại dữ kiện, chuyển sang phương án nhanh đã chuẩn bị và kiểm tra khả năng phục vụ"
              },
              {
                "id": "c",
                "text": "Nghỉ 9 tháng còn lại"
              },
              {
                "id": "d",
                "text": "Bỏ kế hoạch, làm theo cảm hứng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Kế hoạch 1975 - 1976 có sẵn phương án đi nhanh khi thời cơ đến sớm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 4"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i05_unify",
      "moduleId": "cph_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Thống nhất nhà nước và Đại hội IV",
      "summary": "Tổng tuyển cử 1976, tên nước mới và đường lối cả nước đi lên chủ nghĩa xã hội.",
      "externalUrl": "https://www.youtube.com/watch?v=SAsdRWEnDp4",
      "contentText": "> Câu hỏi của bài: **Ngày 30/4/1975 chiến tranh kết thúc. Vì sao còn cần thêm hơn một năm mới có một nhà nước chung?**\n\nHọc xong bài này, bạn trình bày quá trình thống nhất về mặt nhà nước và phân tích đường lối của Đại hội IV, cả điểm đúng lẫn điểm nóng vội *(CLO1, CLO2)*.\n\n## 1. Từ hai chính quyền đến một Quốc hội\n\nSau tháng 4/1975, đất nước đã liền một dải nhưng còn hai chính quyền: nước Việt Nam Dân chủ Cộng hòa ở miền Bắc và nước Cộng hòa miền Nam Việt Nam ở miền Nam. Hội nghị Trung ương 24 (1975) chủ trương hoàn thành thống nhất nhà nước.\n\n| Thời gian | Bước đi |\n| :--- | :--- |\n| 11/1975 | Hội nghị hiệp thương chính trị thống nhất hai miền tại Sài Gòn |\n| 25/4/1976 | Tổng tuyển cử bầu Quốc hội chung |\n| 24/6 - 3/7/1976 | Kỳ họp thứ nhất: đặt tên nước là Cộng hòa xã hội chủ nghĩa Việt Nam, thủ đô Hà Nội, Quốc ca là Tiến quân ca; Sài Gòn mang tên Thành phố Hồ Chí Minh |\n\nBầu cử chung tạo cơ sở pháp lý cho một nhà nước mà cả hai miền cùng lập ra. Vì vậy mốc 1976 quan trọng không kém mốc 1975.\n\n## 2. Đại hội IV, 14 đến 20/12/1976\n\nĐại hội có 1.008 đại biểu, thay mặt hơn 1,55 triệu đảng viên. Đảng lấy lại tên Đảng Cộng sản Việt Nam, bầu Lê Duẩn làm Tổng Bí thư. Báo cáo chính trị nêu ba đặc điểm của đất nước: từ sản xuất nhỏ tiến thẳng lên chủ nghĩa xã hội; hòa bình, thống nhất với nhiều thuận lợi nhưng cũng nhiều hậu quả chiến tranh; hoàn cảnh quốc tế vừa thuận lợi vừa phức tạp.\n\nKế hoạch 1976 - 1980 đặt trọng tâm vào công nghiệp hóa xã hội chủ nghĩa, **ưu tiên phát triển công nghiệp nặng một cách hợp lý** và đưa nông nghiệp lên sản xuất lớn.\n\n## 3. Nhìn lại\n\nĐiểm đúng: xác định cả nước chung một con đường, chung một kế hoạch. Điểm chưa đúng, được Đại hội VI thẳng thắn nêu ra sau này: chủ quan, nóng vội, đặt chỉ tiêu quá cao và muốn bỏ qua những bước đi cần thiết. Hãy xem con số.\n\n> [!EXAMPLE] Ví dụ 1: Chỉ tiêu và thực tế năm 1980\n> **Chỉ tiêu lương thực:** 21 triệu tấn vào năm 1980.\n> **Đạt được:** khoảng 11,6 triệu tấn, tức 11,6 / 21 = 55% chỉ tiêu.\n> **Bữa ăn của người dân:** thóc bình quân đầu người giảm từ 211 kg năm 1976 xuống 157 kg năm 1980, mất khoảng 26%.\n> **Câu hỏi để nghĩ:** chênh lệch lớn như vậy là do người dân lười, do thiên tai, hay do cách tổ chức sản xuất? Bài 5.3 trả lời.\n\n> Nguồn: [Bộ Công Thương, Đại hội IV](https://moit.gov.vn/tin-tuc/dai-hoi-iv-hoan-thanh-su-nghiep-thong-nhat-to-quoc-dua-ca-nuoc-di-len-cnxh.html); [Báo Chính phủ, Chính phủ nhiệm kỳ 1976 - 1981](https://chinhphu.vn/giai-doan-1976-1985-dat-nuoc-thong-nhat-xay-dung-va-bao-ve-to-quoc-xhcn/i-chinh-phu-nhiem-ky-quoc-hoi-khoa-vi-1976-1981-2892)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i05_borders",
      "moduleId": "cph_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Bảo vệ biên giới và Đại hội V",
      "summary": "Hai cuộc chiến ở biên giới, thế bị cô lập và hai nhiệm vụ chiến lược.",
      "externalUrl": "https://www.youtube.com/watch?v=2Hl7PPXkqcU",
      "contentText": "> Câu hỏi của bài: **Vừa hòa bình được ba năm, đất nước lại có chiến tranh ở hai đầu biên giới. Điều đó ảnh hưởng tới kinh tế ra sao?**\n\nHọc xong bài này, bạn trình bày khái quát hai cuộc chiến tranh biên giới bằng ngôn ngữ chuẩn mực và nêu hai nhiệm vụ chiến lược của Đại hội V *(CLO2, CLO3)*.\n\n## 1. Biên giới Tây Nam\n\nTừ năm 1975, đặc biệt từ tháng 2 đến tháng 12/1978, lực lượng Pol Pot liên tục đánh vào các tỉnh biên giới Tây Nam, giết hại nhiều dân thường. Cuối tháng 12/1978 họ mở cuộc tiến công lớn vào Tây Ninh. Quân đội Việt Nam phản công, rồi theo đề nghị của Mặt trận Đoàn kết Dân tộc Cứu nước Campuchia, cùng lực lượng nước bạn lật đổ chế độ diệt chủng; Phnôm Pênh được giải phóng ngày 7/1/1979.\n\nQuân tình nguyện Việt Nam ở lại giúp nước bạn và hoàn thành việc rút quân vào tháng 9/1989. Trong thời gian ấy Việt Nam bị nhiều nước cấm vận, cô lập.\n\n## 2. Biên giới phía Bắc\n\nNgày 17/2/1979, Trung Quốc đưa quân tiến công toàn tuyến biên giới phía Bắc Việt Nam. Quân và dân sáu tỉnh biên giới chiến đấu bảo vệ Tổ quốc; ngày 5/3 Trung Quốc tuyên bố rút quân và đến ngày 18/3 cuộc chiến trên toàn tuyến chấm dứt. Xung đột còn kéo dài ở một số điểm trong những năm sau. Tháng 11/1991 hai nước **bình thường hóa quan hệ**. Ngày nay, hai nước giữ quan hệ hữu nghị và đã phân giới cắm mốc đường biên giới trên đất liền.\n\n## 3. Đại hội V, 27 đến 31/3/1982\n\nĐại hội nêu hai nhiệm vụ chiến lược: xây dựng thành công chủ nghĩa xã hội và sẵn sàng chiến đấu, bảo vệ vững chắc Tổ quốc. Về kinh tế, có một điều chỉnh quan trọng: trong chặng đường trước mắt, lấy **nông nghiệp là mặt trận hàng đầu**, ra sức phát triển hàng tiêu dùng, công nghiệp nặng làm có mức độ và vừa sức. Tuy vậy, Đại hội chưa thấy hết sự cần thiết phải có nhiều thành phần kinh tế và chưa sửa được cơ chế tập trung, bao cấp.\n\n> [!EXAMPLE] Ví dụ 2: Chiến tranh đi vào bữa cơm\n> **Tiền bạc:** ngân sách phải nuôi quân đông ở hai đầu đất nước.\n> **Con người:** lao động trẻ, khỏe rời ruộng đồng, nhà máy.\n> **Bên ngoài:** cấm vận làm thiếu vốn, máy móc, phân bón, phụ tùng.\n> **Kết luận cân bằng:** chiến tranh và cấm vận là nguyên nhân khách quan rất nặng, nhưng cơ chế quản lý vẫn là nguyên nhân bên trong phải sửa.\n\n> [!WARNING] Lỗi hay gặp: Để cảm xúc hôm nay viết thay lịch sử\n> Khi viết về chiến tranh biên giới, hãy nêu ngày tháng, địa điểm, diễn biến và tránh lời miệt thị một dân tộc. Phân biệt quyết định của một chính quyền với người dân của nước đó. Ghi nhớ người đã hy sinh và giữ quan hệ hòa bình là hai việc đi cùng nhau.\n\n> Nguồn: [Báo Chính phủ, Chính phủ nhiệm kỳ 1976 - 1981](https://chinhphu.vn/giai-doan-1976-1985-dat-nuoc-thong-nhat-xay-dung-va-bao-ve-to-quoc-xhcn/i-chinh-phu-nhiem-ky-quoc-hoi-khoa-vi-1976-1981-2892); [Bộ Công Thương, Đại hội V](https://moit.gov.vn/tin-tuc/dai-hoi-lan-thu-v-cua-dang-xay-dung-chu-nghia-xa-hoi-va-bao-ve-to-quoc-xhcn.html)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i05_subsidy",
      "moduleId": "cph_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Thời bao cấp vận hành thế nào?",
      "summary": "Kế hoạch tập trung, tem phiếu, hai giá và vì sao người giỏi cũng không làm ra nhiều.",
      "externalUrl": "https://www.youtube.com/watch?v=KpLxF0_A-Zk",
      "contentText": "> Câu hỏi của bài: **Ông bà bạn từng xếp hàng từ 4 giờ sáng để mua gạo. Lỗi ở người bán, người mua hay ở cách tổ chức?**\n\nHọc xong bài này, bạn mô tả cơ chế tập trung quan liêu, bao cấp và giải thích bằng ví dụ vì sao cơ chế ấy làm mất động lực *(CLO1, CLO5)*.\n\n## 1. Bốn đặc điểm của cơ chế\n\n1. **Mệnh lệnh:** nhà nước giao chỉ tiêu sản xuất cái gì, bao nhiêu, giao cho ai.\n2. **Không ai chịu trách nhiệm vật chất:** xí nghiệp lỗ thì ngân sách bù, lãi thì nộp hết.\n3. **Coi nhẹ quan hệ hàng hóa, tiền tệ:** giá do nhà nước quy định, thấp hơn giá trị; phân phối bằng hiện vật.\n4. **Bộ máy nhiều cấp:** cồng kềnh, kém năng động.\n\n## 2. Ba hình thức bao cấp\n\n| Hình thức | Cách làm | Hệ quả |\n| :--- | :--- | :--- |\n| Qua giá | Bán vật tư, hàng hóa thấp hơn chi phí | Hạch toán chỉ còn hình thức; hàng chảy ra chợ đen |\n| Qua chế độ tem phiếu | Phân phối nhu yếu phẩm theo định mức | Làm nhiều hay ít cũng nhận gần như nhau |\n| Qua cấp phát vốn | Ngân sách cấp vốn không ràng buộc hoàn trả | Dùng vốn lãng phí, sinh ra xin - cho |\n\nCơ chế này không vô lý khi mới ra đời. Trong chiến tranh, nó giúp dồn sức người, sức của và chia đều sự thiếu thốn. Vấn đề là giữ nó quá lâu, sau khi hoàn cảnh đã đổi.\n\n> [!EXAMPLE] Ví dụ 3: Một ngày công ở hợp tác xã\n> **Giả định:** đội 20 người cùng cấy một cánh đồng, sản phẩm chia đều theo ngày công.\n> **Nếu bà Tư làm thêm để được thêm 20 kg thóc:** phần tăng ấy chia cho 20 người, bà nhận 20 / 20 = 1 kg.\n> **Nếu ruộng được khoán cho nhà bà và phần vượt khoán được hưởng hết:** bà nhận đủ 20 kg. Cùng một người, cùng một cánh đồng, động lực khác nhau 20 lần.\n\n## 3. Dấu hiệu của khủng hoảng\n\n- Trong 5 năm 1976 - 1980, tổng sản phẩm chỉ tăng bình quân 1,4% mỗi năm, thấp hơn tốc độ tăng dân số.\n- Hàng hóa thiếu, giá chợ tự do cao gấp nhiều lần giá nhà nước.\n- Lương không đủ sống; cán bộ, công nhân phải nuôi lợn, làm thêm.\n\n> [!TIP] Góc nhìn Việt Nam: Làm một cuộc phỏng vấn mười phút\n> Hỏi một người sinh trước năm 1965 ba câu: tháng được bao nhiêu gạo, đồ gì quý nhất trong nhà, điều gì của thời ấy đáng nhớ và điều gì không muốn lặp lại. Ký ức sẽ cho bạn những chi tiết mà bảng số liệu không có.\n\n> Nguồn: [VietNamNet, Từ nhìn nhận sai lầm đến đổi mới tư duy kinh tế](https://vietnamnet.vn/tu-nhin-nhan-sai-lam-den-doi-moi-tu-duy-kinh-te-2588212.html)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i05_breakthroughs",
      "moduleId": "cph_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.4: Ba bước đột phá trước Đổi mới",
      "summary": "1979, 1985, 1986: tìm đường từ dưới lên và từ trên xuống.",
      "externalUrl": "https://www.youtube.com/watch?v=OleCBXHWR0Y",
      "contentText": "> Câu hỏi của bài: **Đổi mới có phải bỗng nhiên xuất hiện vào tháng 12/1986 không?**\n\nHọc xong bài này, bạn trình bày ba bước đột phá về tư duy kinh tế và rút ra bài học về thử nghiệm chính sách *(CLO1, CLO4, CLO5)*.\n\n## 1. Bước một: để sản xuất \"bung ra\", 1979\n\nHội nghị Trung ương 6 khóa IV (8/1979) thừa nhận khuyết điểm trong quản lý kinh tế và cho phép tận dụng các thành phần kinh tế, cho lưu thông hàng hóa rộng hơn. Cùng lúc, nhiều nơi đã \"xé rào\": Hải Phòng, Vĩnh Phúc thử khoán ruộng; Long An thử bán hàng một giá; một số xí nghiệp ở Thành phố Hồ Chí Minh tự tìm nguồn hàng.\n\nNgày 13/1/1981, Ban Bí thư ra **Chỉ thị 100** cho khoán sản phẩm đến nhóm và người lao động trong hợp tác xã. Năng suất lúa tăng phổ biến 15 - 20%, cá biệt có nơi 50%.\n\n## 2. Bước hai: giá - lương - tiền, 1985\n\nHội nghị Trung ương 8 khóa V (6/1985) quyết định dứt khoát xóa bỏ cơ chế tập trung quan liêu, bao cấp, thực hiện một giá. Hướng đi đúng, nhưng cách làm vấp nặng: đổi tiền ngày 14/9/1985 với tỷ lệ 10 đồng cũ lấy 1 đồng mới, tăng giá và lương dồn dập khi hàng hóa còn thiếu. Lạm phát bùng lên, tới **774,7%** năm 1986.\n\n## 3. Bước ba: ba kết luận, 8/1986\n\nKhi chuẩn bị Đại hội VI, Bộ Chính trị khóa V đi tới ba kết luận về quan điểm kinh tế:\n\n- **Cơ cấu sản xuất:** lấy nông nghiệp là mặt trận hàng đầu, chú trọng công nghiệp nhẹ, công nghiệp nặng có chọn lọc.\n- **Cải tạo xã hội chủ nghĩa:** phải qua những bước trung gian; cơ cấu nhiều thành phần là một đặc trưng của thời kỳ quá độ.\n- **Cơ chế quản lý:** lấy kế hoạch làm trung tâm nhưng phải dùng đúng quan hệ hàng hóa - tiền tệ, dứt khoát bỏ bao cấp.\n\n> [!EXAMPLE] Ví dụ 4: Mất giá 774,7% nghĩa là gì?\n> **Phép tính:** giá tăng thêm 774,7% nghĩa là gấp khoảng 8,75 lần, nên hàng giá 100 đồng đầu năm thành khoảng 100 × 8,75 = 875 đồng cuối năm.\n> **Người có 1.000 đồng tiết kiệm:** cuối năm chỉ mua được lượng hàng trị giá 1.000 / 8,75 = 114 đồng theo giá đầu năm.\n> **Hậu quả xã hội:** người sống bằng lương và tiền tiết kiệm chịu thiệt nhất. Đó là sức ép buộc phải đổi mới.\n\n> [!TIP] Góc nhìn Việt Nam: Học gì từ chuyện \"xé rào\"?\n> Cái mới thường bắt đầu nhỏ, ở nơi khó khăn nhất. Người lãnh đạo giỏi đến xem tận nơi, đo kết quả rồi mới nhân rộng. Cách làm ấy gần với điều ngày nay gọi là **thử nghiệm có kiểm soát** (sandbox) trong công nghệ tài chính.\n\n> [!WARNING] Lỗi hay gặp: Nhầm Chỉ thị 100 với Khoán 10\n> **Chỉ thị 100** (1981) của Ban Bí thư khoán một số khâu, hợp tác xã vẫn điều hành. **Nghị quyết 10** (5/4/1988) của Bộ Chính trị, quen gọi Khoán 10, coi hộ nông dân là đơn vị kinh tế tự chủ. Cái sau đi xa hơn hẳn.\n\n> Nguồn: [Báo Đại Đoàn Kết, Khoán 100 và Khoán 10](https://daidoanket.vn/khoan-10-khoan-100-va-vai-tro-cua-ban-kinh-te-trung-uong-10166789.html); [Tạp chí Công Thương, Tổng điều chỉnh giá - lương - tiền năm 1985](https://tapchicongthuong.vn/cuoc-tong-dieu-chinh-gia-luong-tien-nam-1985-111705.htm)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Sắp xếp: (a) Chỉ thị 100; (b) đổi tiền; (c) Hội nghị Trung ương 6 khóa IV; (d) Đại hội V.\n2. Một đội 10 người chia đều. Anh Ba làm thêm được 30 kg thóc. Anh nhận thêm bao nhiêu khi chia đều, bao nhiêu khi được hưởng trọn phần vượt khoán?\n3. Chọn một quy định ở trường hoặc nơi làm thêm khiến người chăm và người lười nhận như nhau. Đề xuất một thử nghiệm nhỏ.\n\n*Đáp án: (1) c, a, d, b. (2) 30 / 10 = 3 kg; 30 kg. (3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Những dấu mốc sáng tạo, đổi mới, báo Nhân Dân](https://special.nhandan.vn/nhungdaumocsangtaodoimoi/index.html).",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i05_fc",
      "moduleId": "cph_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 5: Từ 1975 đến 1986 (8 thẻ)",
      "summary": "Thống nhất, biên giới, bao cấp và ba bước đột phá.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "cph_fc05_1",
            "front": "Tổng tuyển cử cả nước sau thống nhất",
            "back": "25/4/1976"
          },
          {
            "id": "cph_fc05_2",
            "front": "Tên nước từ kỳ họp Quốc hội tháng 7/1976",
            "back": "Cộng hòa xã hội chủ nghĩa Việt Nam"
          },
          {
            "id": "cph_fc05_3",
            "front": "Đại hội IV đổi tên Đảng thành gì?",
            "back": "Đảng Cộng sản Việt Nam"
          },
          {
            "id": "cph_fc05_4",
            "front": "Hai nhiệm vụ chiến lược của Đại hội V",
            "back": "Xây dựng chủ nghĩa xã hội và bảo vệ Tổ quốc"
          },
          {
            "id": "cph_fc05_5",
            "front": "Ba hình thức bao cấp",
            "back": "Qua giá, qua tem phiếu, qua cấp phát vốn"
          },
          {
            "id": "cph_fc05_6",
            "front": "Chỉ thị 100 (13/1/1981)",
            "back": "Khoán sản phẩm đến nhóm và người lao động"
          },
          {
            "id": "cph_fc05_7",
            "front": "Bước đột phá thứ hai",
            "back": "Hội nghị Trung ương 8 khóa V (6/1985): bỏ bao cấp, một giá"
          },
          {
            "id": "cph_fc05_8",
            "front": "Vì sao cải cách năm 1985 vấp váp?",
            "back": "Làm dồn dập khi thiếu hàng và thiếu chuẩn bị, lạm phát bùng nổ"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i05_quiz",
      "moduleId": "cph_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 5: Từ 1975 đến 1986 (8 câu • 12 phút)",
      "summary": "Kiểm tra trước bài giữa kỳ trong tuần 5.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "cph_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Đại hội nào đổi tên Đảng trở lại là Đảng Cộng sản Việt Nam?",
            "options": [
              {
                "id": "a",
                "text": "Đại hội II"
              },
              {
                "id": "b",
                "text": "Đại hội III"
              },
              {
                "id": "c",
                "text": "Đại hội IV"
              },
              {
                "id": "d",
                "text": "Đại hội VI"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đại hội họp tháng 12/1976, sau khi đất nước thống nhất.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "cph_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Chỉ thị 100 năm 1981 nói về việc gì?",
            "options": [
              {
                "id": "a",
                "text": "Khoán sản phẩm trong hợp tác xã nông nghiệp"
              },
              {
                "id": "b",
                "text": "Đổi tiền"
              },
              {
                "id": "c",
                "text": "Thu hút đầu tư nước ngoài"
              },
              {
                "id": "d",
                "text": "Thành lập Việt Minh"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chỉ thị do Ban Bí thư ban hành ngày 13/1/1981.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "cph_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Đại hội V xác định mặt trận hàng đầu trong chặng đường trước mắt là gì?",
            "options": [
              {
                "id": "a",
                "text": "Công nghiệp nặng"
              },
              {
                "id": "b",
                "text": "Nông nghiệp"
              },
              {
                "id": "c",
                "text": "Xuất khẩu dầu mỏ"
              },
              {
                "id": "d",
                "text": "Du lịch"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đây là một điều chỉnh so với kế hoạch 1976 - 1980.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "cph_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao cơ chế bao cấp làm người lao động mất động lực?",
            "options": [
              {
                "id": "a",
                "text": "Vì ai cũng phải làm việc xa nhà"
              },
              {
                "id": "b",
                "text": "Vì tiền lương quá cao"
              },
              {
                "id": "c",
                "text": "Vì hàng hóa quá nhiều"
              },
              {
                "id": "d",
                "text": "Vì phần nhận được hầu như không phụ thuộc vào phần làm thêm"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khi phần tăng thêm bị chia đều, cố gắng riêng gần như không được đền đáp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "cph_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Điểm chung của chuyện \"xé rào\" ở nhiều địa phương trước năm 1986 là gì?",
            "options": [
              {
                "id": "a",
                "text": "Đều do nước ngoài thiết kế"
              },
              {
                "id": "b",
                "text": "Đều bị cấm và không để lại gì"
              },
              {
                "id": "c",
                "text": "Đều thực hiện ở nước ngoài"
              },
              {
                "id": "d",
                "text": "Thử cách làm mới từ khó khăn thực tế, rồi góp căn cứ cho chính sách chung"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khoán ruộng ở Hải Phòng, Vĩnh Phúc hay một giá ở Long An là ví dụ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "cph_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Cách viết nào về cuộc chiến ở biên giới phía Bắc năm 1979 phù hợp với bài học thuật?",
            "options": [
              {
                "id": "a",
                "text": "Dùng lời miệt thị người dân nước khác"
              },
              {
                "id": "b",
                "text": "Bỏ qua sự kiện này"
              },
              {
                "id": "c",
                "text": "Nêu ngày tháng, diễn biến, nguồn và việc bình thường hóa quan hệ năm 1991"
              },
              {
                "id": "d",
                "text": "Chỉ dẫn bình luận trên mạng xã hội"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tôn trọng sự thật và tôn trọng con người không loại trừ nhau.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "cph_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Câu lạc bộ của bạn chia đều tiền thưởng cho 15 người dù chỉ 5 người làm việc. Đề xuất nào học đúng bài học khoán?",
            "options": [
              {
                "id": "a",
                "text": "Thử một tháng: giao việc rõ cho từng nhóm, chia một phần theo kết quả, rồi đánh giá"
              },
              {
                "id": "b",
                "text": "Giữ nguyên cho khỏi mất lòng"
              },
              {
                "id": "c",
                "text": "Bỏ hẳn tiền thưởng"
              },
              {
                "id": "d",
                "text": "Chia hết cho chủ nhiệm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Gắn quyền lợi với kết quả và thử ở phạm vi nhỏ trước khi áp dụng rộng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "cph_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Từ cải cách giá - lương - tiền năm 1985, bài học nào hợp với việc đổi phần mềm quản lý cho cả công ty?",
            "options": [
              {
                "id": "a",
                "text": "Đổi tất cả trong một đêm để tạo bất ngờ"
              },
              {
                "id": "b",
                "text": "Chuẩn bị đủ điều kiện, đi từng bước, theo dõi rủi ro và có phương án quay lại"
              },
              {
                "id": "c",
                "text": "Không bao giờ thay đổi gì"
              },
              {
                "id": "d",
                "text": "Giấu nhân viên cho đến ngày cuối"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mục tiêu đúng vẫn có thể thất bại nếu điều kiện và trình tự không phù hợp.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 5"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i06_sixth",
      "moduleId": "cph_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Đại hội VI và quyết định đổi mới",
      "summary": "Nhìn thẳng vào sự thật, bốn bài học, ba chương trình kinh tế và những năm đầu.",
      "externalUrl": "https://www.youtube.com/watch?v=xFHawdU99KQ",
      "contentText": "> Câu hỏi của bài: **Một tổ chức đang cầm quyền công khai nói mình sai. Điều đó làm mất uy tín hay lấy lại uy tín?**\n\nHọc xong bài này, bạn trình bày nội dung đổi mới của Đại hội VI và đánh giá kết quả những năm 1986 - 1991 bằng số liệu *(CLO1, CLO2)*.\n\n## 1. Đại hội của \"nhìn thẳng vào sự thật\"\n\nĐại hội VI họp tại Hà Nội từ 15 đến 18/12/1986, có 1.129 đại biểu thay mặt gần 1,9 triệu đảng viên, bầu Nguyễn Văn Linh làm Tổng Bí thư. Với tinh thần nhìn thẳng vào sự thật, đánh giá đúng sự thật, nói rõ sự thật, Đại hội nêu sai lầm kéo dài về chủ trương, chính sách lớn và về tổ chức thực hiện. Bốn bài học được rút ra:\n\n1. Lấy dân làm gốc.\n2. Xuất phát từ thực tế, tôn trọng và hành động theo quy luật khách quan.\n3. Kết hợp sức mạnh dân tộc với sức mạnh thời đại.\n4. Xây dựng Đảng ngang tầm nhiệm vụ của một đảng cầm quyền.\n\n## 2. Đổi mới bắt đầu từ kinh tế\n\n| Trước | Từ Đại hội VI |\n| :--- | :--- |\n| Hai thành phần: quốc doanh, tập thể | Nhiều thành phần, kể cả cá thể, tư nhân |\n| Kế hoạch bằng mệnh lệnh | Hạch toán, kinh doanh, dùng quan hệ hàng hóa - tiền tệ |\n| Dồn sức cho công nghiệp nặng | Ba chương trình: **lương thực - thực phẩm, hàng tiêu dùng, hàng xuất khẩu** |\n\nTiếp theo là những quyết định cụ thể: Luật Đầu tư nước ngoài (29/12/1987), Nghị quyết 10 về nông nghiệp (5/4/1988), xóa bỏ dần tem phiếu, một giá theo thị trường.\n\n> [!EXAMPLE] Ví dụ 1: Từ nhập gạo sang xuất gạo\n> **Trước 1988:** có năm phải nhập lương thực, có nguồn nói tới hơn 2 triệu tấn.\n> **Từ 1989:** xuất khẩu 1 đến 1,5 triệu tấn gạo mỗi năm.\n> **Lạm phát:** 774,7% (1986), 393,8% (đầu 1988), 67,4% (1990). Còn cao, nhưng đã ra khỏi vùng mất kiểm soát.\n> **Đọc cho đúng:** lạm phát ba con số kéo dài ba năm liền, nên đời sống chưa dễ hơn ngay. Đổi mới là quá trình, không phải phép màu.\n\n## 3. Giữ vững hướng đi\n\nCuối những năm 1980, Đông Âu và Liên Xô khủng hoảng rồi sụp đổ. Hội nghị Trung ương 6 khóa VI (3/1989) nêu nguyên tắc: đổi mới không phải là thay đổi mục tiêu xã hội chủ nghĩa, mà là thực hiện mục tiêu ấy bằng quan niệm, hình thức, bước đi phù hợp. Việt Nam chọn **đổi mới kinh tế làm trọng tâm, từng bước đổi mới chính trị**.\n\n> Nguồn: [Bộ Công Thương, Đại hội VI](https://moit.gov.vn/tin-tuc/dai-hoi-vi-cua-dang-khoi-xuong-va-lanh-dao-su-nghiep-doi-moi-dat-nuoc.html); [Báo Chính phủ, Chính phủ nhiệm kỳ 1987 - 1992](https://chinhphu.vn/giai-doan-1986-2003-muoi-tam-nam-su-nghiep-doi-moi/i-chinh-phu-nhiem-ky-quoc-hoi-khoa-viii-1987-1992-2916)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i06_platforms",
      "moduleId": "cph_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Cương lĩnh 1991 và 2011: vẽ hình dung về đích đến",
      "summary": "Sáu đặc trưng, tám đặc trưng và những gì được bổ sung.",
      "externalUrl": "https://www.youtube.com/watch?v=du9-Sj9PvDI",
      "contentText": "> Câu hỏi của bài: **Liên Xô tan rã cùng năm 1991. Vì sao đúng lúc đó Đảng lại viết ra một cương lĩnh về chủ nghĩa xã hội?**\n\nHọc xong bài này, bạn so sánh mô hình xã hội trong Cương lĩnh 1991 và 2011, giải thích lý do của các bổ sung *(CLO1, CLO3)*.\n\n## 1. Đại hội VII và lời khẳng định năm 1991\n\nĐại hội VII (24 đến 27/6/1991) thông qua *Cương lĩnh xây dựng đất nước trong thời kỳ quá độ lên chủ nghĩa xã hội* và bầu Đỗ Mười làm Tổng Bí thư. Lần đầu tiên, Đảng khẳng định lấy chủ nghĩa Mác - Lênin và **tư tưởng Hồ Chí Minh** làm nền tảng tư tưởng, kim chỉ nam cho hành động. Văn kiện trả lời câu hỏi của rất nhiều người lúc đó: khi mô hình ở châu Âu đổ vỡ, Việt Nam đi về đâu?\n\n## 2. Hai lần vẽ cùng một ngôi nhà\n\n| Mặt | Cương lĩnh 1991 (6 đặc trưng) | Cương lĩnh 2011 (8 đặc trưng) |\n| :--- | :--- | :--- |\n| Mục tiêu chung | Chưa thành đặc trưng riêng | **Dân giàu, nước mạnh, dân chủ, công bằng, văn minh** |\n| Quyền làm chủ | Do nhân dân lao động làm chủ | Do nhân dân làm chủ |\n| Kinh tế | Công hữu về tư liệu sản xuất chủ yếu | Quan hệ sản xuất tiến bộ phù hợp |\n| Nhà nước | Chưa thành đặc trưng riêng | **Nhà nước pháp quyền xã hội chủ nghĩa** do Đảng lãnh đạo |\n| Văn hóa, con người, dân tộc, đối ngoại | Có đủ bốn mặt | Có đủ, diễn đạt gọn hơn |\n\nHai điểm mới lớn là **mục tiêu tổng quát** và **nhà nước pháp quyền**. Cách nói về kinh tế cũng mềm hơn: thay vì nêu ngay công hữu, văn kiện nói tới sự phù hợp giữa quan hệ sản xuất và lực lượng sản xuất.\n\n## 3. Những mốc nối hai cương lĩnh\n\n- **Đại hội VIII (1996):** đất nước ra khỏi khủng hoảng kinh tế - xã hội, chuyển sang đẩy mạnh công nghiệp hóa, hiện đại hóa.\n- **Đại hội IX (2001):** xác định mô hình tổng quát là **kinh tế thị trường định hướng xã hội chủ nghĩa**.\n- **Đại hội X (2006):** mục tiêu sớm ra khỏi tình trạng kém phát triển; cho đảng viên làm kinh tế tư nhân theo quy định.\n- **Đại hội XI (2011):** bổ sung, phát triển Cương lĩnh.\n\n> [!EXAMPLE] Ví dụ 2: Đọc một chữ thay đổi\n> **Dữ kiện:** bản 1991 viết \"nhân dân lao động làm chủ\"; bản 2011 viết \"nhân dân làm chủ\".\n> **Giải thích có thể đưa ra:** phạm vi rộng hơn, phù hợp với một xã hội có doanh nhân, trí thức, người làm tự do.\n> **Cách kiểm tra:** tìm bài viết của người tham gia soạn thảo, đừng chỉ đoán từ câu chữ.\n\n> [!WARNING] Lỗi hay gặp: Coi cương lĩnh là bản mô tả hiện tại\n> Tám đặc trưng là **đích cần đi tới**, không phải điều đã có đủ. Khi viết \"xã hội ta là xã hội không còn bất công\", bạn đã nhầm mục tiêu với hiện thực. Nên viết: \"xã hội mà nhân dân ta xây dựng là...\".\n\n> Nguồn: [Trường Cao đẳng CSND II, bài về Cương lĩnh 2011](https://caodangcsnd2.bocongan.gov.vn/Content/ImagesUpload/9/10/2015/8.pdf); [Nguyễn Phú Trọng, Cương lĩnh chính trị (2010)](https://thuvientinh.quangngai.gov.vn/wp-content/uploads/2020/10/cuonglinhchinhtri.pdf)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i06_economy",
      "moduleId": "cph_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Bốn mươi năm đổi mới qua các con số",
      "summary": "Kinh tế thị trường định hướng xã hội chủ nghĩa, hội nhập, thành tựu và hạn chế.",
      "externalUrl": "https://www.youtube.com/watch?v=b7TM3sXk1_8",
      "contentText": "> Câu hỏi của bài: **Thu nhập đầu người tăng hàng chục lần sau bốn mươi năm. Vậy vì sao vẫn cần đổi mới tiếp?**\n\nHọc xong bài này, bạn dùng số liệu để đánh giá thành tựu và hạn chế của đổi mới, nêu các bước hội nhập chính *(CLO1, CLO4)*.\n\n## 1. Mô hình kinh tế\n\nKinh tế thị trường định hướng xã hội chủ nghĩa vận hành theo quy luật thị trường, có sự quản lý của nhà nước pháp quyền, do Đảng lãnh đạo, nhằm mục tiêu dân giàu, nước mạnh, dân chủ, công bằng, văn minh. Quan niệm về khu vực tư nhân thay đổi dần: từ đối tượng phải cải tạo, đến một thành phần được thừa nhận (1986), một động lực quan trọng (2017), rồi **một động lực quan trọng nhất** (Nghị quyết 68, 5/2025).\n\n## 2. Các bước hội nhập\n\n| Năm | Sự kiện |\n| :---: | :--- |\n| 1991 | Bình thường hóa quan hệ với Trung Quốc |\n| 1995 | Bình thường hóa quan hệ với Hoa Kỳ, gia nhập ASEAN |\n| 2007 | Thành viên thứ 150 của WTO (11/1) |\n| 2019 | CPTPP có hiệu lực với Việt Nam (14/1) |\n| 2025 | Nghị quyết 59 về hội nhập quốc tế trong tình hình mới; 17 hiệp định thương mại tự do đang thực thi |\n\n## 3. Cân hai bên\n\n| Thành tựu | Hạn chế, thách thức |\n| :--- | :--- |\n| GDP năm 2025 khoảng 514 tỷ USD, tăng 8,02% | Nguy cơ mắc bẫy thu nhập trung bình |\n| Hơn 5.000 USD một người, so với 125 - 200 USD ở giai đoạn 1975 - 1985 | Năng suất lao động còn thấp so với nhiều nước |\n| Thương mại 2025 hơn 930 tỷ USD | Xuất khẩu dựa nhiều vào khu vực đầu tư nước ngoài |\n| Nghèo đa chiều còn khoảng 1,3% | Ngập lụt, ô nhiễm, chênh lệch vùng miền |\n\n> [!EXAMPLE] Ví dụ 3: Tính xem tăng bao nhiêu lần\n> **Dữ kiện:** 125 đến 200 USD một người (1975 - 1985), khoảng 5.000 USD (2025).\n> **Phép tính:** 5.000 / 200 = 25 lần; 5.000 / 125 = 40 lần.\n> **Điều cần nói thêm:** đây là đô la theo giá từng thời kỳ, chưa trừ lạm phát của đồng đô la, nên mức sống thực tăng ít hơn con số này. Nói rõ giới hạn của số liệu giúp lập luận đáng tin hơn.\n\n> [!TIP] Góc nhìn Việt Nam: Tìm đổi mới trong nhà mình\n> Lập một bảng ba thế hệ: ông bà, cha mẹ, bạn. Ghi nghề nghiệp, phương tiện đi lại, bữa cơm thường ngày, chuyến đi xa nhất. Sau đó hỏi: thay đổi nào do chính sách, thay đổi nào do công nghệ, thay đổi nào do chính gia đình cố gắng?\n\n> Nguồn: [VietnamPlus, Thành tựu 40 năm đổi mới](https://www.vietnamplus.vn/bai-1-thanh-tuu-40-nam-doi-moi-va-buoc-chuyen-tu-duy-post1133780.vnp); [Báo Nhân Dân, Những nghị quyết trụ cột](https://nhandan.vn/nhung-nghi-quyet-tru-cot-de-viet-nam-cat-canh-post936801.html)",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i06_party",
      "moduleId": "cph_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.4: Đảng tự sửa mình",
      "summary": "Xây dựng, chỉnh đốn Đảng, chống tham nhũng và kiểm soát quyền lực.",
      "externalUrl": "https://www.youtube.com/watch?v=lycSx9vdvgg",
      "contentText": "> Câu hỏi của bài: **Khi một tổ chức vừa cầm quyền vừa tự kiểm tra mình, làm sao để việc kiểm tra ấy có thật?**\n\nHọc xong bài này, bạn giải thích vì sao xây dựng Đảng là nhiệm vụ then chốt và đánh giá công tác chống tham nhũng bằng số liệu *(CLO1, CLO3, CLO5)*.\n\n## 1. Vì sao là \"then chốt\"?\n\nVăn kiện Đảng thường nêu: phát triển kinh tế - xã hội là trung tâm, **xây dựng Đảng là then chốt**, phát triển văn hóa là nền tảng tinh thần, bảo đảm quốc phòng, an ninh là trọng yếu, thường xuyên. Đảng cầm quyền có quyền phân bổ đất đai, ngân sách, cán bộ. Quyền lực không được kiểm soát thì dễ tha hóa; bài học đó hiện rõ qua sự sụp đổ của nhiều đảng cầm quyền trên thế giới.\n\n## 2. Những bước chính\n\n- **1999:** Nghị quyết Trung ương 6 (lần 2) khóa VIII về một số vấn đề cơ bản và cấp bách trong xây dựng Đảng.\n- **2012 và 2016:** Nghị quyết Trung ương 4 khóa XI và khóa XII; nghị quyết năm 2016 nêu 27 biểu hiện suy thoái để đảng viên tự soi.\n- **2013:** lập Ban Chỉ đạo Trung ương về phòng, chống tham nhũng do Tổng Bí thư đứng đầu.\n- **Từ 2022:** mỗi tỉnh, thành phố có ban chỉ đạo riêng; phạm vi mở rộng sang tiêu cực, lãng phí.\n\n> [!EXAMPLE] Ví dụ 4: Đọc số liệu kỷ luật cho đúng\n> **Nhiệm kỳ Đại hội XIII:** 174 cán bộ diện Trung ương quản lý bị kỷ luật, trong đó 66 người bị xử lý hình sự, tức khoảng 38%.\n> **Năm 2026:** 8.095 đảng viên bị kỷ luật, có 10 cán bộ diện Trung ương quản lý.\n> **Hai cách hiểu:** số vụ nhiều có thể cho thấy quyết tâm xử lý, cũng có thể cho thấy vi phạm còn nhiều. Muốn kết luận, phải xem thêm chỉ số khác: tài sản thu hồi, thời gian xử lý, khảo sát người dân.\n\n## 3. Từ chống sang phòng\n\nCách làm hiện nay nhấn mạnh bốn \"không\": không thể, không dám, không muốn và không cần tham nhũng. **Không thể** nhờ quy trình và công khai; **không dám** nhờ xử nghiêm; **không muốn** nhờ giáo dục; **không cần** nhờ thu nhập đủ sống. Chuyển đổi số giúp mặt đầu tiên rất nhiều: thủ tục trực tuyến, đấu thầu qua mạng, dữ liệu liên thông.\n\n> [!TIP] Góc nhìn Việt Nam: Người dân giám sát bằng cách nào?\n> Phương châm hiện hành là **dân biết, dân bàn, dân làm, dân kiểm tra, dân giám sát, dân thụ hưởng**. Hãy thử tìm trên cổng thông tin của xã, phường nơi bạn ở: ngân sách năm nay có được công khai không, lịch tiếp công dân ngày nào.\n\n> Nguồn: [Báo Thanh tra, 174 cán bộ diện Trung ương quản lý bị kỷ luật](https://thanhtra.com.vn/doi-noi-52FA82FBF/174-can-bo-dien-trung-uong-quan-ly-bi-ky-luat-trong-nhiem-ky-fd59f9f65.html); [Báo Tuổi Trẻ, Năm 2026 kỷ luật 8.095 đảng viên](https://tuoitre.vn/nam-2026-ky-luat-8095-dang-vien-trong-do-10-can-bo-dien-trung-uong-quan-ly-100261224142749252.htm)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i06_today",
      "moduleId": "cph_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.5: Từ 2018 đến Đại hội XIV, và năm bài học lớn",
      "summary": "Những thay đổi mà đề cương chưa kịp đưa vào, mục tiêu 2030, 2045 và phần tổng kết khóa học.",
      "externalUrl": "https://www.youtube.com/watch?v=GJJR79UHX-8",
      "contentText": "> Câu hỏi của bài: **Đề cương môn học dừng ở năm 2018. Nếu viết tiếp trang sách này đến hôm nay, bạn chọn những sự kiện nào?**\n\nHọc xong bài này, bạn cập nhật các quyết sách từ 2018 đến 2026 và vận dụng năm bài học lớn để phân tích một vấn đề hiện nay *(CLO1, CLO4, CLO5)*.\n\n## 1. Viết tiếp từ năm 2018\n\n| Thời gian | Sự kiện |\n| :--- | :--- |\n| 2020 - 2022 | Đại dịch COVID-19: nhiều lần đổi chiến lược, từ truy vết, cách ly sang tiêm vắc xin và thích ứng an toàn |\n| 1/2021 | Đại hội XIII: mục tiêu 2025, 2030, 2045 |\n| 7 - 8/2024 | Tổng Bí thư Nguyễn Phú Trọng qua đời (19/7); Trung ương bầu Tô Lâm làm Tổng Bí thư (3/8) |\n| 12/2024 - 5/2025 | Bốn nghị quyết: 57 (khoa học, công nghệ, chuyển đổi số), 59 (hội nhập), 66 (pháp luật), 68 (kinh tế tư nhân) |\n| 1/7/2025 | Chính quyền địa phương hai cấp, cả nước còn 34 tỉnh, thành phố |\n| 19 - 23/1/2026 | Đại hội XIV tại Hà Nội, 1.586 đại biểu thay mặt hơn 5,6 triệu đảng viên; Tô Lâm được bầu làm Tổng Bí thư |\n\n## 2. Mục tiêu và phép thử\n\n- **Đến 2030**, kỷ niệm 100 năm thành lập Đảng: nước đang phát triển có công nghiệp hiện đại, thu nhập trung bình cao; khoảng 8.500 USD một người.\n- **Đến 2045**, kỷ niệm 100 năm lập nước: nước phát triển, thu nhập cao.\n- **Tăng trưởng 2026 - 2030:** từ 10% mỗi năm. Chín tháng đầu năm 2026, GDP tăng 9,01%, riêng quý III tăng 9,95%.\n\n> [!EXAMPLE] Ví dụ 5: Từ 5.000 lên 8.500 USD cần tăng nhanh cỡ nào?\n> **Phép tính:** 8.500 / 5.000 = 1,7 lần trong 5 năm, tức khoảng 11,2% mỗi năm tính theo đô la.\n> **So sánh:** giai đoạn 2016 - 2025, GDP tăng khoảng 6,2% mỗi năm (theo giá so sánh). Hai con số khác cách tính, vì mức theo đô la còn gồm trượt giá và tỷ giá, nhưng khoảng cách vẫn cho thấy mục tiêu rất cao.\n> **Bài học năm 1976 nhắc ta:** mục tiêu lớn phải đi cùng điều kiện, bước đi và cơ chế phù hợp.\n\n## 3. Năm bài học lớn\n\n1. Nắm vững ngọn cờ **độc lập dân tộc và chủ nghĩa xã hội**.\n2. Sự nghiệp cách mạng là **của nhân dân, do nhân dân, vì nhân dân**.\n3. Không ngừng củng cố, tăng cường **đoàn kết**: trong Đảng, toàn dân, dân tộc và quốc tế.\n4. Kết hợp **sức mạnh dân tộc với sức mạnh thời đại**.\n5. **Sự lãnh đạo đúng đắn của Đảng** là nhân tố hàng đầu quyết định thắng lợi.\n\nĐây là cách tổng kết trong Cương lĩnh năm 2011. Hãy để ý chữ **đúng đắn** ở bài học thứ năm: những năm 1956 và 1976 - 1985 cho thấy khi chủ trương sai thì cái giá rất lớn. Vì vậy bài học này đi cùng yêu cầu tự phê bình, lắng nghe dân và sửa sai.\n\n> [!WARNING] Lỗi hay gặp: Dùng tài liệu cũ mà không để ý năm\n> Nhiều bài giảng, video trên mạng vẫn nói tới 63 tỉnh, thành hoặc mục tiêu của Đại hội XII. Khi viết về hiện tại, hãy kiểm tra năm của tài liệu và tìm văn bản mới nhất.\n\n> Nguồn: [Báo Nhân Dân, Nghị quyết Đại hội XIV](https://nhandan.vn/post-941736.html); [Cục Thống kê, GDP quý III và 9 tháng năm 2026](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/10/tang-truong-gdp-quy-iii-va-9-thang-nam-2026-ba-dong-luc-tao-da-cho-muc-tieu-tang-truong-cao/)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Ghép đại hội với nội dung: (a) VI; (b) VII; (c) IX; (d) XI. Nội dung: (1) kinh tế thị trường định hướng xã hội chủ nghĩa; (2) đổi mới; (3) bổ sung Cương lĩnh; (4) Cương lĩnh trong thời kỳ quá độ.\n2. Chọn một bài học lớn, nêu một sự kiện ủng hộ và một sự kiện cho thấy cái giá khi làm trái bài học đó.\n3. Đọc một trong bốn nghị quyết 57, 59, 66, 68 và ghi điều liên quan nhất tới nghề bạn chọn.\n\n*Đáp án: (1) a với 2, b với 4, c với 1, d với 3. (2) Ví dụ: \"của dân, do dân, vì dân\": ủng hộ là Cách mạng Tháng Tám; cái giá là đấu tố tràn lan năm 1956. (3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Toàn văn dự thảo báo cáo tổng kết 40 năm đổi mới, Báo điện tử Chính phủ](https://xaydungchinhsach.chinhphu.vn/toan-van-du-thao-bao-cao-tong-ket-mot-so-van-de-ly-luan-va-thuc-tien-ve-cong-cuoc-doi-moi-theo-dinh-huong-xa-hoi-chu-nghia-trong-40-nam-qua-o-viet-nam-11925101609232867.htm).\n- [40 năm đổi mới: sự thật và những con số, TTXVN](https://happyvietnam.vnanet.vn/vi/40-nam-doi-moi-su-that-lich-su-va-cac-con-so-khong-biet-noi-doi).",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i06_fc",
      "moduleId": "cph_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 6: Đổi mới từ 1986 đến nay (9 thẻ)",
      "summary": "Đại hội VI, cương lĩnh, hội nhập, xây dựng Đảng và năm bài học.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "cph_fc06_1",
            "front": "Ba chương trình kinh tế của Đại hội VI",
            "back": "Lương thực - thực phẩm, hàng tiêu dùng, hàng xuất khẩu"
          },
          {
            "id": "cph_fc06_2",
            "front": "Bốn bài học của Đại hội VI",
            "back": "Lấy dân làm gốc; xuất phát từ thực tế; dân tộc và thời đại; Đảng ngang tầm cầm quyền"
          },
          {
            "id": "cph_fc06_3",
            "front": "Khoán 10 thay đổi điều gì?",
            "back": "Hộ nông dân thành đơn vị kinh tế tự chủ"
          },
          {
            "id": "cph_fc06_4",
            "front": "Điểm mới về tư tưởng ở Đại hội VII",
            "back": "Khẳng định tư tưởng Hồ Chí Minh cùng chủ nghĩa Mác - Lênin là nền tảng"
          },
          {
            "id": "cph_fc06_5",
            "front": "Hai đặc trưng thêm vào năm 2011",
            "back": "Dân giàu, nước mạnh, dân chủ, công bằng, văn minh; nhà nước pháp quyền"
          },
          {
            "id": "cph_fc06_6",
            "front": "Đại hội nào nêu mô hình kinh tế thị trường định hướng xã hội chủ nghĩa?",
            "back": "Đại hội IX, 2001"
          },
          {
            "id": "cph_fc06_7",
            "front": "Bốn \"không\" trong chống tham nhũng",
            "back": "Không thể, không dám, không muốn, không cần"
          },
          {
            "id": "cph_fc06_8",
            "front": "Mục tiêu năm 2030 và 2045",
            "back": "2030: thu nhập trung bình cao; 2045: nước phát triển, thu nhập cao"
          },
          {
            "id": "cph_fc06_9",
            "front": "Bài học lớn thứ nhất",
            "back": "Nắm vững ngọn cờ độc lập dân tộc và chủ nghĩa xã hội"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i06_quiz",
      "moduleId": "cph_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 6: Đổi mới từ 1986 đến nay (8 câu • 12 phút)",
      "summary": "Kiểm tra đường lối đổi mới, số liệu và năm bài học.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "cph_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Đại hội nào khởi xướng đường lối đổi mới?",
            "options": [
              {
                "id": "a",
                "text": "Đại hội IV"
              },
              {
                "id": "b",
                "text": "Đại hội VIII"
              },
              {
                "id": "c",
                "text": "Đại hội VI"
              },
              {
                "id": "d",
                "text": "Đại hội XI"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đại hội họp tháng 12/1986 tại Hà Nội.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "cph_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Nội dung nào KHÔNG thuộc ba chương trình kinh tế lớn của Đại hội VI?",
            "options": [
              {
                "id": "a",
                "text": "Công nghiệp nặng quy mô lớn"
              },
              {
                "id": "b",
                "text": "Lương thực - thực phẩm"
              },
              {
                "id": "c",
                "text": "Hàng tiêu dùng"
              },
              {
                "id": "d",
                "text": "Hàng xuất khẩu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đại hội chuyển trọng tâm sang những thứ người dân cần ngay.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "cph_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Việt Nam trở thành thành viên thứ 150 của WTO vào năm nào?",
            "options": [
              {
                "id": "a",
                "text": "1995"
              },
              {
                "id": "b",
                "text": "2007"
              },
              {
                "id": "c",
                "text": "2001"
              },
              {
                "id": "d",
                "text": "2019"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ngày 11/1/2007 tư cách thành viên có hiệu lực.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "cph_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Điểm nào được Cương lĩnh 2011 bổ sung so với Cương lĩnh 1991?",
            "options": [
              {
                "id": "a",
                "text": "Quan hệ hữu nghị với các nước"
              },
              {
                "id": "b",
                "text": "Nền văn hóa tiên tiến"
              },
              {
                "id": "c",
                "text": "Các dân tộc bình đẳng"
              },
              {
                "id": "d",
                "text": "Nhà nước pháp quyền xã hội chủ nghĩa thành một đặc trưng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Ba nội dung còn lại đã có từ năm 1991.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "cph_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Số đảng viên bị kỷ luật nhiều trong một năm cho phép kết luận chắc chắn điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Tham nhũng đã chấm dứt"
              },
              {
                "id": "b",
                "text": "Mọi đảng viên đều vi phạm"
              },
              {
                "id": "c",
                "text": "Công tác kiểm tra không có tác dụng"
              },
              {
                "id": "d",
                "text": "Chưa kết luận chắc chắn được, cần thêm chỉ số khác"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Con số ấy vừa có thể phản ánh quyết tâm, vừa có thể phản ánh mức vi phạm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "cph_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "\"Đổi mới không phải là thay đổi mục tiêu\" nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Giữ nguyên mọi chính sách cũ"
              },
              {
                "id": "b",
                "text": "Bỏ kế hoạch 5 năm"
              },
              {
                "id": "c",
                "text": "Giữ mục tiêu, thay đổi cách nghĩ, cách làm và bước đi"
              },
              {
                "id": "d",
                "text": "Chỉ đổi tên các cơ quan"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nguyên tắc này được nêu tại Hội nghị Trung ương 6 khóa VI năm 1989.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "cph_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Bạn viết bài về tình hình đất nước năm 2026 và chỉ có giáo trình in năm 2021. Nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Dùng giáo trình cho phần lịch sử, tìm Nghị quyết Đại hội XIV và số liệu của Cục Thống kê cho phần hiện nay"
              },
              {
                "id": "b",
                "text": "Chép số liệu trong giáo trình"
              },
              {
                "id": "c",
                "text": "Để AI tự đoán số liệu"
              },
              {
                "id": "d",
                "text": "Bỏ phần hiện nay"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giáo trình là nền, văn bản và số liệu mới giúp cập nhật.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "cph_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Bài học \"lấy dân làm gốc\" gợi ý cách làm nào khi phường muốn mở tuyến phố đi bộ?",
            "options": [
              {
                "id": "a",
                "text": "Thông báo sau khi đã làm xong"
              },
              {
                "id": "b",
                "text": "Lấy ý kiến cư dân và người buôn bán nhỏ, chạy thử cuối tuần rồi điều chỉnh"
              },
              {
                "id": "c",
                "text": "Chỉ hỏi các cửa hàng lớn"
              },
              {
                "id": "d",
                "text": "Sao chép nguyên mẫu ở nước khác"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hỏi dân, thử nhỏ, sửa rồi mới mở rộng là tinh thần chung của nhiều bài học trong khóa.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 6"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i06_essay",
      "moduleId": "cph_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, cá nhân: Từ một chính sách đến gia đình tôi",
      "summary": "Tuần 5 đến 6: bài viết 900 đến 1.200 từ, có phỏng vấn, số liệu và ít nhất ba nguồn.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để hỏi nghĩa khái niệm, tìm ý phản biện và kiểm tra chính tả. Bạn không được dùng AI để viết bài, tạo số liệu hoặc câu trích. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nLàm cá nhân, tuần 5 đến tuần 6, dài 900 đến 1.200 từ. Đề tài **Từ một chính sách đến gia đình tôi**: chọn một chủ trương của Đảng từ năm 1975 đến nay và xem nó đi vào đời sống của một gia đình hoặc một địa phương ra sao *(CLO1, CLO2, CLO3, CLO4, CLO5)*:\n\n1. **Chọn chủ trương:** ví dụ Khoán 10, xóa bao cấp, mở cửa đầu tư, xây dựng nông thôn mới, chuyển đổi số, chính quyền địa phương hai cấp.\n2. **Bối cảnh (khoảng 200 từ):** chủ trương ra đời khi nào, để giải quyết vấn đề gì, dẫn tên văn bản.\n3. **Câu chuyện (khoảng 300 từ):** phỏng vấn một người từ 45 tuổi trở lên, có xin phép. Kể lại trước và sau chính sách bằng chi tiết cụ thể.\n4. **Phân tích (khoảng 400 từ):** đối chiếu câu chuyện với ít nhất một số liệu có nguồn. Điều gì khớp, điều gì không, vì sao? Dùng ít nhất một trong năm bài học lớn.\n5. **Đề xuất (khoảng 200 từ):** một điều chính quyền địa phương, nhà trường hoặc nghề của bạn có thể làm tốt hơn.\n6. **Tự đánh giá (3 câu):** kỹ năng nào của bạn tiến bộ, kỹ năng nào còn yếu, bước tiếp theo là gì.\n\n**Sản phẩm:** tài liệu từ 900 đến 1.200 từ kèm danh mục ít nhất ba nguồn. Không ghi tên thật của người được phỏng vấn nếu họ chưa đồng ý.\n\n> [!TIP] Hỏi để người kể nhớ được\n> Hỏi về đồ vật và thói quen: chiếc xe đầu tiên, bữa cơm ngày Tết, lần đầu có điện. Đồ vật gợi ký ức tốt hơn câu \"bác thấy chính sách ấy thế nào\".\n\n> [!WARNING] Lấy một gia đình làm đại diện cho cả nước\n> Một câu chuyện cho thấy chính sách chạm vào người dân ra sao, nhưng không chứng minh được kết quả chung. Hãy viết \"trong gia đình này\" và để số liệu nói phần còn lại.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Kiến thức và bối cảnh (CLO1)",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Nêu đúng thời gian, văn bản, vấn đề mà chủ trương muốn giải quyết."
          },
          {
            "criterion": "Phân tích tác động (CLO1, CLO3, CLO5)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Đối chiếu câu chuyện với số liệu, dùng một bài học lớn, công bằng với các góc nhìn khác nhau."
          },
          {
            "criterion": "Trình bày (CLO2)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Mạch lạc, có chi tiết cụ thể, đủ ba nguồn và dẫn nguồn đúng."
          },
          {
            "criterion": "Đề xuất và tự đánh giá (CLO4)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đề xuất làm được trong nghề hoặc địa phương, tự nhìn nhận trung thực, ghi rõ phần có AI hỗ trợ."
          }
        ]
      },
      "estimatedMinutes": 240,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_cpvhist_075583",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "cph_i06_final_quiz",
      "moduleId": "cph_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Lịch sử Đảng Cộng sản Việt Nam (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi thi cuối kỳ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "cph_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Đối tượng nghiên cứu nào là trọng tâm của môn Lịch sử Đảng?",
            "options": [
              {
                "id": "a",
                "text": "Phong tục của các vùng miền"
              },
              {
                "id": "b",
                "text": "Lịch sử các triều đại phong kiến"
              },
              {
                "id": "c",
                "text": "Đường lối và hoạt động lãnh đạo của Đảng qua các thời kỳ"
              },
              {
                "id": "d",
                "text": "Lịch sử quan hệ quốc tế nói chung"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Các nội dung khác chỉ được nhắc khi giúp hiểu bối cảnh.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cph_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Một trang mạng ghi Đảng thành lập ngày 3/2/1930, một cuốn sách ghi hội nghị họp từ 6/1 đến 7/2/1930. Bạn kết luận thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Hai nguồn nói về hai việc: ngày kỷ niệm được chọn sau này và thời gian họp thực tế"
              },
              {
                "id": "b",
                "text": "Trang mạng sai hoàn toàn"
              },
              {
                "id": "c",
                "text": "Cuốn sách sai hoàn toàn"
              },
              {
                "id": "d",
                "text": "Không thể biết điều gì về hội nghị"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đại hội III năm 1960 chọn ngày 3/2 làm ngày kỷ niệm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cph_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Ai đứng sau bản yêu sách 8 điểm ký tên Nguyễn Ái Quốc năm 1919?",
            "options": [
              {
                "id": "a",
                "text": "Phan Bội Châu"
              },
              {
                "id": "b",
                "text": "Hồ Chí Minh, khi đó hoạt động ở Pháp"
              },
              {
                "id": "c",
                "text": "Trần Phú"
              },
              {
                "id": "d",
                "text": "Trường Chinh"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bản yêu sách được gửi tới hội nghị Versailles.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cph_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Điểm sáng tạo của Cương lĩnh chính trị đầu tiên là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chủ trương hợp tác lâu dài với Pháp"
              },
              {
                "id": "b",
                "text": "Chỉ dựa vào tầng lớp trí thức"
              },
              {
                "id": "c",
                "text": "Phủ nhận vai trò của nông dân"
              },
              {
                "id": "d",
                "text": "Đặt độc lập dân tộc lên hàng đầu ở một nước thuộc địa"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nhờ đó Cương lĩnh tập hợp được lực lượng rộng rãi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cph_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao những năm 1936 - 1939 Đảng chuyển sang đấu tranh công khai, hợp pháp nhiều hơn?",
            "options": [
              {
                "id": "a",
                "text": "Vì đã giành được chính quyền"
              },
              {
                "id": "b",
                "text": "Vì từ bỏ mục tiêu độc lập"
              },
              {
                "id": "c",
                "text": "Vì tổ chức bị giải tán"
              },
              {
                "id": "d",
                "text": "Vì thời cuộc ở Pháp và thế giới mở ra điều kiện mới, nguy cơ phát xít nổi lên"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mục tiêu lâu dài giữ nguyên, việc trước mắt thay đổi theo thời cuộc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cph_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Khẩu hiệu nào là việc then chốt trong chỉ thị ngày 12/3/1945?",
            "options": [
              {
                "id": "a",
                "text": "Người cày có ruộng"
              },
              {
                "id": "b",
                "text": "Tất cả cho tiền tuyến"
              },
              {
                "id": "c",
                "text": "Phá kho thóc, giải quyết nạn đói"
              },
              {
                "id": "d",
                "text": "Diệt giặc dốt"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Khẩu hiệu gắn việc cứu đói với việc tập hợp lực lượng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cph_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Nhận xét nào về Cách mạng Tháng Tám có căn cứ nhất?",
            "options": [
              {
                "id": "a",
                "text": "Thời cơ bên ngoài gặp sự chuẩn bị 15 năm bên trong"
              },
              {
                "id": "b",
                "text": "Chỉ là may mắn"
              },
              {
                "id": "c",
                "text": "Không liên quan đến việc Nhật đầu hàng"
              },
              {
                "id": "d",
                "text": "Do quân Đồng minh thực hiện"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nêu cả điều kiện khách quan lẫn chủ quan sẽ đầy đủ hơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cph_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Hiệp định Sơ bộ 6/3/1946 thể hiện cách ứng xử nào?",
            "options": [
              {
                "id": "a",
                "text": "Đầu hàng vô điều kiện"
              },
              {
                "id": "b",
                "text": "Nhân nhượng có nguyên tắc để tránh đánh nhiều kẻ thù cùng lúc"
              },
              {
                "id": "c",
                "text": "Từ chối mọi đàm phán"
              },
              {
                "id": "d",
                "text": "Kết thúc hoàn toàn chiến tranh"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chính phủ giành thêm thời gian, còn mục tiêu độc lập vẫn được giữ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cph_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Bốn phương châm của đường lối kháng chiến chống Pháp là gì?",
            "options": [
              {
                "id": "a",
                "text": "Nhanh, mạnh, gọn, bất ngờ"
              },
              {
                "id": "b",
                "text": "Hòa bình, trung lập, dân chủ, hợp tác"
              },
              {
                "id": "c",
                "text": "Toàn dân, toàn diện, lâu dài, dựa vào sức mình là chính"
              },
              {
                "id": "d",
                "text": "Biết, bàn, làm, kiểm tra"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đường lối này được trình bày trong các văn kiện cuối năm 1946 và năm 1947.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cph_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Trưởng nhóm phát hiện kế hoạch ra mắt sản phẩm chưa chắc thành công, dù đã quảng bá. Bài học Điện Biên Phủ gợi ý điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Ra mắt đúng ngày bằng mọi giá"
              },
              {
                "id": "b",
                "text": "Đổ lỗi cho người lập kế hoạch"
              },
              {
                "id": "c",
                "text": "Hủy sản phẩm ngay"
              },
              {
                "id": "d",
                "text": "Dám lùi ngày, sửa điểm yếu rồi ra mắt khi đủ chắc chắn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chuyển từ đánh nhanh sang đánh chắc là đổi cách làm để giữ mục tiêu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cph_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Bài học đúng nhất từ sai lầm trong cải cách ruộng đất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Mục tiêu đúng vẫn cần phương pháp đúng, kiểm tra và kịp thời sửa sai"
              },
              {
                "id": "b",
                "text": "Không nên chia ruộng cho nông dân"
              },
              {
                "id": "c",
                "text": "Không cần nhắc lại vì đã qua"
              },
              {
                "id": "d",
                "text": "Chỉ tiêu càng cao càng tốt"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trung ương thừa nhận sai lầm và sửa từ năm 1956.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cph_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Đại hội III xác định cách mạng miền Nam có vai trò gì?",
            "options": [
              {
                "id": "a",
                "text": "Quyết định nhất đối với toàn bộ cách mạng cả nước"
              },
              {
                "id": "b",
                "text": "Quyết định trực tiếp đối với sự nghiệp giải phóng miền Nam"
              },
              {
                "id": "c",
                "text": "Không có vai trò"
              },
              {
                "id": "d",
                "text": "Chỉ làm hậu phương"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Vai trò quyết định nhất thuộc về miền Bắc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cph_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao năm 1967 ngoại giao được nâng thành một mặt trận?",
            "options": [
              {
                "id": "a",
                "text": "Vì đã ngừng chiến đấu"
              },
              {
                "id": "b",
                "text": "Để phối hợp với quân sự, chính trị và tranh thủ dư luận thế giới"
              },
              {
                "id": "c",
                "text": "Để thay thế hoàn toàn quân sự"
              },
              {
                "id": "d",
                "text": "Vì Mỹ yêu cầu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hội nghị Trung ương 13 mở đường cho việc vừa đánh vừa đàm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cph_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Bạn lập kế hoạch ôn thi bốn tuần. Cách nào học đúng từ kế hoạch giải phóng miền Nam 1975 - 1976?",
            "options": [
              {
                "id": "a",
                "text": "Không lập kế hoạch vì mọi thứ sẽ thay đổi"
              },
              {
                "id": "b",
                "text": "Giữ đúng lịch dù đã học xong sớm"
              },
              {
                "id": "c",
                "text": "Có lịch chính và ghi sẵn: nếu xong sớm thì chuyển ngay sang luyện đề"
              },
              {
                "id": "d",
                "text": "Dồn hết vào đêm cuối"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Kế hoạch có sẵn phương án khi thời cơ đến sớm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cph_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Quốc hội nước Việt Nam thống nhất được bầu ngày nào?",
            "options": [
              {
                "id": "a",
                "text": "6/1/1946"
              },
              {
                "id": "b",
                "text": "30/4/1975"
              },
              {
                "id": "c",
                "text": "15/12/1986"
              },
              {
                "id": "d",
                "text": "25/4/1976"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Ngày 6/1/1946 là cuộc tổng tuyển cử đầu tiên của nước Việt Nam Dân chủ Cộng hòa.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cph_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Cơ chế tập trung quan liêu, bao cấp có đặc điểm nào?",
            "options": [
              {
                "id": "a",
                "text": "Nhà nước giao chỉ tiêu và bù lỗ cho xí nghiệp"
              },
              {
                "id": "b",
                "text": "Giá cả do cung cầu quyết định"
              },
              {
                "id": "c",
                "text": "Doanh nghiệp tự chịu lãi lỗ"
              },
              {
                "id": "d",
                "text": "Tư nhân là động lực quan trọng nhất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vì không ai chịu trách nhiệm vật chất nên động lực giảm dần.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cph_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Điểm chung giữa khoán ở Hải Phòng, Vĩnh Phúc và các bước đột phá trước Đổi mới là gì?",
            "options": [
              {
                "id": "a",
                "text": "Đều dựa vào thực tiễn để thay cách nghĩ cũ"
              },
              {
                "id": "b",
                "text": "Đều bắt đầu từ sách nước ngoài"
              },
              {
                "id": "c",
                "text": "Đều làm trong một ngày"
              },
              {
                "id": "d",
                "text": "Đều thất bại"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thực tiễn ở cơ sở tạo căn cứ cho nghị quyết mới.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cph_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Lần đầu tiên tư tưởng Hồ Chí Minh được xác định cùng chủ nghĩa Mác - Lênin là nền tảng tư tưởng của Đảng ở đại hội nào?",
            "options": [
              {
                "id": "a",
                "text": "Đại hội II, 1951"
              },
              {
                "id": "b",
                "text": "Đại hội VII, 1991"
              },
              {
                "id": "c",
                "text": "Đại hội IV, 1976"
              },
              {
                "id": "d",
                "text": "Đại hội XIII, 2021"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Cùng đại hội này thông qua Cương lĩnh trong thời kỳ quá độ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cph_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Bạn thuyết trình về thành tựu 40 năm đổi mới trước sinh viên quốc tế. Cách trình bày nào thuyết phục nhất?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ dùng tính từ mạnh"
              },
              {
                "id": "b",
                "text": "Đọc nguyên văn nghị quyết trong 20 phút"
              },
              {
                "id": "c",
                "text": "Nêu số liệu có nguồn, một câu chuyện cụ thể và cả thách thức còn lại"
              },
              {
                "id": "d",
                "text": "Chỉ nói về hạn chế"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Số liệu, câu chuyện và sự thẳng thắn bổ sung cho nhau.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cph_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Trường bạn muốn áp dụng AI vào việc chấm bài. Phương án nào vận dụng tốt nhất các bài học của khóa?",
            "options": [
              {
                "id": "a",
                "text": "Áp dụng toàn trường ngay hôm sau"
              },
              {
                "id": "b",
                "text": "Cấm mọi công cụ mới"
              },
              {
                "id": "c",
                "text": "Để một người quyết định và không giải thích"
              },
              {
                "id": "d",
                "text": "Hỏi ý kiến giảng viên, sinh viên, thử ở vài lớp, công khai kết quả rồi điều chỉnh"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Dựa vào dân, xuất phát từ thực tế, thử nghiệm và sửa sai là những bài học lặp lại nhiều lần.",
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
      "id": "cph_ann_welcome",
      "classId": "public_lms_cpvhist_075583",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Lịch sử Đảng Cộng sản Việt Nam (075583)!",
      "content": "Khóa học có 6 bài trong 6 tuần, bám theo đề cương 075583. Hãy đọc bài hướng dẫn học, rồi vào Bài 1 và viết câu trả lời của bạn cho câu hỏi đầu bài trước khi xem video. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-27T12:00:00Z"
    }
  ]
}
CPH_SEED_JSON;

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
