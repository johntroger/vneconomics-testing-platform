<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Chủ nghĩa xã hội khoa học (075582)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/scientificSocialismLmsSeed.ts (7 modules, 37 published items).
 */

function ensureScientificSocialismFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_scisoc_075582';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['cns_i06_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'CNS_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_scisoc_075582",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "075582",
    "title": "Chủ nghĩa xã hội khoa học (075582) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 075582 (2 tín chỉ, 6 tuần). Gồm 19 bài giảng ngắn, 19 video, 48 flashcard, 68 câu trắc nghiệm và 2 bài tập. Nội dung đi từ sự ra đời của học thuyết và sứ mệnh lịch sử của giai cấp công nhân đến thời kỳ quá độ, dân chủ, nhà nước, liên minh giai cấp, dân tộc, tôn giáo và gia đình. Mỗi bài mở bằng một câu hỏi đời thường, có ví dụ và số liệu Việt Nam năm 2026 kèm nguồn.",
    "semester": "2 Tín chỉ • 100 giờ • Miễn phí",
    "joinCode": "CNXH01",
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
        "CLO1 (K1): Phân tích được những tri thức cơ bản, cốt lõi của Chủ nghĩa xã hội khoa học trong thời kỳ quá độ lên chủ nghĩa xã hội của nước ta hiện nay.",
        "CLO2 (K1): Vận dụng kiến thức cơ bản của môn học trong việc xem xét, đánh giá những vấn đề chính trị - xã hội của đất nước liên quan đến chủ nghĩa xã hội và con đường đi lên chủ nghĩa xã hội.",
        "CLO3 (S1): Xây dựng kỹ năng phân tích, khái quát, tổng hợp các vấn đề lý luận về chủ nghĩa xã hội một cách sáng tạo và linh hoạt.",
        "CLO4 (S1): Xây dựng kỹ năng giao tiếp hiệu quả với nhiều phương thức khác nhau trong thời kỳ quá độ lên chủ nghĩa xã hội.",
        "CLO5 (A2): Thể hiện thái độ tích cực trong việc tuân thủ pháp luật, đường lối, chính sách của Đảng và Nhà nước; thể hiện sự hiểu biết về các chuẩn mực đạo đức và có ý thức trách nhiệm với xã hội."
      ],
      "gradingWeights": {
        "quizPercent": 50,
        "assignmentPercent": 30,
        "completionPercent": 20
      },
      "certificateEnabled": true,
      "certificateMinCompletion": 80,
      "certificateMinScore10": 4,
      "weeklySchedule": [
        {
          "week": "Tuần 1 (15g)",
          "topic": "Bài 1: Nhập môn chủ nghĩa xã hội khoa học",
          "activity": "Trên lớp. Bài 1.1 đến 1.3, flashcard, quiz."
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Bài 2: Sứ mệnh lịch sử của giai cấp công nhân",
          "activity": "Trực tuyến. Bài 2.1 đến 2.3, flashcard, quiz. Lập nhóm, chọn nơi khảo sát, lập phiếu sáu vế."
        },
        {
          "week": "Tuần 3 (25g)",
          "topic": "Bài 3: Thời kỳ quá độ, dân chủ và nhà nước xã hội chủ nghĩa",
          "activity": "Trên lớp. Bài 3.1 đến 3.4, flashcard, quiz. Trình bày Bài tập 1 của nhóm (10%)."
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Bài 4: Cơ cấu xã hội - giai cấp và liên minh giai cấp, tầng lớp",
          "activity": "Trực tuyến. Bài 4.1 đến 4.3, flashcard, quiz. Chọn đề tài tự luận, tìm số liệu."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Bài 5: Vấn đề dân tộc và tôn giáo",
          "activity": "Trên lớp. Bài 5.1 đến 5.3, flashcard, quiz. Nộp Bài tập 2, tự luận (20%)."
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Bài 6: Vấn đề gia đình và ôn tập",
          "activity": "Trực tuyến. Bài 6.1 đến 6.3, flashcard, quiz và đề tổng hợp trước khi thi cuối kỳ (60%)."
        }
      ],
      "capstoneScenario": {
        "title": "Từ khái niệm đến khu phố: chấm điểm dân chủ và phân tích một vấn đề xã hội có thật",
        "description": "Nhóm khảo sát một nơi có thật bằng phiếu sáu vế của phương châm dân chủ ở cơ sở. Sau đó, mỗi người viết một bài tự luận về công nhân, liên minh, dân tộc hoặc tôn giáo, có số liệu và một việc làm được.",
        "deliverables": [
          "Phiếu sáu vế, ý kiến ít nhất 10 người và đề xuất một thay đổi (Tuần 2 đến 3)",
          "Bài trình bày và thảo luận nhóm (Tuần 3, 10%)",
          "Bài tự luận cá nhân 900 đến 1.200 từ (Tuần 5, 20%)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Tuyên ngôn của Đảng Cộng sản, bản tiếng Anh, Project Gutenberg",
          "url": "https://gutenberg.org/cache/epub/31193/pg31193-images.html",
          "category": "Tác phẩm kinh điển"
        },
        {
          "name": "Ph. Ăngghen, Chủ nghĩa xã hội từ không tưởng đến khoa học, Marxists Internet Archive",
          "url": "https://www.marxists.org/archive/marx/works/1880/soc-utop/ch01.htm",
          "category": "Tác phẩm kinh điển"
        },
        {
          "name": "Nghị quyết Đại hội XIV, Báo điện tử Chính phủ",
          "url": "https://xaydungchinhsach.chinhphu.vn/toan-van-nghi-quyet-dai-hoi-dai-bieu-toan-quoc-lan-thu-xiv-cua-dang-119260206221643667.htm",
          "category": "Văn kiện, pháp luật"
        },
        {
          "name": "Những vấn đề mới trong Cương lĩnh 2011, Tạp chí Xây dựng Đảng",
          "url": "https://www.xaydungdang.org.vn/Uploads/thuhuyen/Tailieu/7.Nhung_van_de_moi_cua_Cuong_linh_CVCC2012_S.pdf",
          "category": "Văn kiện, pháp luật"
        },
        {
          "name": "Chỉ thị 09-CT/TW về dân chủ ở cơ sở (2026), Vietnam+",
          "url": "https://www.vietnamplus.vn/chi-thi-so-09-cttw-tang-cuong-su-lanh-dao-cua-dang-doi-voi-viec-thuc-hien-dan-chu-o-co-so-trong-giai-doan-moi-post1126877.amp",
          "category": "Văn kiện, pháp luật"
        },
        {
          "name": "Lao động, việc làm quý III/2026, Cục Thống kê",
          "url": "https://www.nso.gov.vn/tin-tuc-thong-ke/2026/10/thong-cao-bao-chi-ve-tinh-hinh-lao-dong-viec-lam-quy-iii-va-9-thang-nam-2026/",
          "category": "Số liệu, nghiên cứu"
        },
        {
          "name": "Điều tra 53 dân tộc thiểu số năm 2024, Cục Thống kê",
          "url": "https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/06/ket-qua-dieu-tra-thu-thap-thong-tin-ve-thuc-trang-kinh-te-xa-hoi-cua-53-dan-toc-thieu-so-nam-2024/",
          "category": "Số liệu, nghiên cứu"
        },
        {
          "name": "Phát triển giai cấp công nhân, Tạp chí Lý luận chính trị",
          "url": "https://vjol.info.vn/tclyluanchinhtri/article/download/122178/101350",
          "category": "Số liệu, nghiên cứu"
        }
      ]
    },
    "createdAt": "2026-12-26T12:00:00Z",
    "updatedAt": "2026-12-26T12:00:00Z"
  },
  "modules": [
    {
      "id": "cns_m00",
      "classId": "public_lms_scisoc_075582",
      "title": "Tổng quan & Định hướng học tập (075582)",
      "description": "Lộ trình 6 tuần (100 giờ), giáo trình, cách học và cách đánh giá.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "cns_m01",
      "classId": "public_lms_scisoc_075582",
      "title": "Bài 1: Nhập môn chủ nghĩa xã hội khoa học",
      "description": "Tuần 1 • CLO1 đến CLO3 • Sự ra đời, các giai đoạn phát triển, đối tượng, phương pháp và ý nghĩa",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "cns_m02",
      "classId": "public_lms_scisoc_075582",
      "title": "Bài 2: Sứ mệnh lịch sử của giai cấp công nhân",
      "description": "Tuần 2 • CLO1 đến CLO3, CLO5 • Khái niệm, sứ mệnh, điều kiện, giai cấp công nhân hiện nay và ở Việt Nam",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "cns_m03",
      "classId": "public_lms_scisoc_075582",
      "title": "Bài 3: Thời kỳ quá độ lên chủ nghĩa xã hội, dân chủ xã hội chủ nghĩa và nhà nước xã hội chủ nghĩa",
      "description": "Tuần 3 • CLO1 đến CLO5 • Đặc trưng của chủ nghĩa xã hội, con đường của Việt Nam, dân chủ, nhà nước và Bài tập 1 của nhóm",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "cns_m04",
      "classId": "public_lms_scisoc_075582",
      "title": "Bài 4: Cơ cấu xã hội - giai cấp và liên minh giai cấp, tầng lớp trong thời kỳ quá độ",
      "description": "Tuần 4 • CLO1 đến CLO4 • Cơ cấu xã hội - giai cấp, ba nội dung liên minh, liên hệ Việt Nam",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "cns_m05",
      "classId": "public_lms_scisoc_075582",
      "title": "Bài 5: Vấn đề dân tộc và tôn giáo trong thời kỳ quá độ",
      "description": "Tuần 5 • CLO1 đến CLO5 • Dân tộc, tôn giáo, quan hệ dân tộc và tôn giáo ở Việt Nam, Bài tập 2 tự luận",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "cns_m06",
      "classId": "public_lms_scisoc_075582",
      "title": "Bài 6: Vấn đề gia đình trong thời kỳ quá độ",
      "description": "Tuần 6 • CLO1 đến CLO5 • Khái niệm, chức năng, cơ sở, biến đổi của gia đình Việt Nam và đề tổng hợp",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i00_guide",
      "moduleId": "cns_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 6 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 075582, cách học mỗi bài và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn **phân tích được những tri thức cốt lõi của chủ nghĩa xã hội khoa học**, dùng chúng để nhìn một vấn đề của đất nước, trình bày ý kiến cho nhiều kiểu người nghe và nói rõ căn cứ của mình.\n\nKhóa học bám theo đề cương **Chủ nghĩa xã hội khoa học (075582)**, 2 tín chỉ, **100 giờ**: 30 giờ có hướng dẫn (15 giờ trên lớp, 15 giờ trực tuyến) và 70 giờ tự học, trong 6 tuần. Bạn nên học môn Kinh tế chính trị Mác - Lênin trước.\n\n**Tài liệu theo đề cương:**\n\n- Hoàng Chí Bảo và cộng sự (2021), *Giáo trình Chủ nghĩa xã hội khoa học* (dành cho bậc đại học hệ không chuyên lý luận chính trị), NXB Chính trị quốc gia Sự thật. Đây là giáo trình chính.\n- Đảng Cộng sản Việt Nam (2021), *Văn kiện Đại hội đại biểu toàn quốc lần thứ XIII*. Khóa này bổ sung Nghị quyết Đại hội XIV (2026) để bạn theo kịp văn bản mới.\n\nBài giảng, ví dụ và câu hỏi trong khóa này do ban biên tập **tự soạn**, theo thứ tự các bài của đề cương, không chép từ sách. Đề cương gộp chủ nghĩa xã hội, thời kỳ quá độ, dân chủ và nhà nước vào Bài 3, trong khi giáo trình tách thành hai chương. Khi có khác biệt, hãy theo giáo trình và giảng viên của bạn.\n\n**Về cách trình bày:** đây là môn lý luận chính trị, nên bài học trình bày quan điểm của giáo trình. Ở chỗ giới nghiên cứu còn nhìn khác nhau, bài học nói rõ điều đó. Bạn được khuyến khích đặt câu hỏi, miễn là có căn cứ.\n\n## 2. Học mỗi bài thế nào?\n\n1. **Đọc câu hỏi đầu bài** và viết câu trả lời của bạn trong một phút.\n2. **Xem video**, ghi ba khái niệm mới. Video do các giảng viên và kênh bên ngoài thực hiện, có thể khác bài học vài chỗ.\n3. **Đọc bài** và vẽ lại một bảng hoặc sơ đồ theo cách của bạn.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n6. **So lại câu trả lời đầu tiên** của bạn. Bạn đổi ý ở đâu, vì sao?\n\n**Lịch 6 tuần:** mỗi tuần một bài. Theo đề cương, Bài 1, Bài 3 và Bài 5 học trên lớp; Bài 2, Bài 4 và Bài 6 học trực tuyến. Tuần 3 nặng nhất (25 giờ) và có bài tập nhóm. Bài tự luận nộp ở tuần 5.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Chuyên cần | 10% | Mức hoàn thành bài học |\n| Làm việc nhóm, tuần 3 | 10% | Bài tập 1 |\n| Tự luận, tuần 5 | 20% | Bài tập 2 |\n| Cuối kỳ, trắc nghiệm | 60% | Quiz mỗi bài và đề tổng hợp để luyện, bài thi thật do nhà trường tổ chức |\n\nĐiểm tổng kết **trên hệ thống** gồm ba phần: quiz 50%, bài tập 30% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Đề cương yêu cầu dự **ít nhất 80%** số buổi và đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn nguyên tắc khi học\n\n- **Định nghĩa trước, tranh luận sau.** Hai người cãi nhau thường vì dùng một từ theo hai nghĩa.\n- **Lý luận đi cùng số liệu.** Mỗi nhận định về hôm nay cần một con số hoặc một ví dụ có nguồn.\n- **Trình bày công bằng ý kiến khác** rồi mới trả lời.\n- **Tôn trọng dân tộc, niềm tin và gia đình của người khác** trong mọi bài viết và thảo luận.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i00_manifesto",
      "moduleId": "cns_m00",
      "itemType": "DOCUMENT",
      "title": "Văn bản gốc: Tuyên ngôn của Đảng Cộng sản (1848)",
      "summary": "Bản tiếng Anh do Ph. Ăngghen hiệu đính, dùng cho Bài 1 và Bài 2.",
      "externalUrl": "https://gutenberg.org/cache/epub/31193/pg31193-images.html",
      "contentText": "Trang [Project Gutenberg](https://gutenberg.org/cache/epub/31193/pg31193-images.html) đăng miễn phí bản tiếng Anh in năm 1908. Bạn chỉ cần đọc phần I và tìm ba ý: lịch sử là đấu tranh giai cấp, vai trò của giai cấp tư sản trong việc phát triển sản xuất, và vì sao giai cấp công nhân lớn lên. Nếu đọc tiếng Việt, hãy tìm bản của NXB Chính trị quốc gia Sự thật ở thư viện.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i00_nghiquyet",
      "moduleId": "cns_m00",
      "itemType": "DOCUMENT",
      "title": "Văn kiện: Nghị quyết Đại hội XIV của Đảng (2026)",
      "summary": "Toàn văn trên Báo điện tử Chính phủ, dùng cho Bài 1, Bài 3 và Bài tập 2.",
      "externalUrl": "https://xaydungchinhsach.chinhphu.vn/toan-van-nghi-quyet-dai-hoi-dai-bieu-toan-quoc-lan-thu-xiv-cua-dang-119260206221643667.htm",
      "contentText": "Trang [Nghị quyết Đại hội XIV](https://xaydungchinhsach.chinhphu.vn/toan-van-nghi-quyet-dai-hoi-dai-bieu-toan-quoc-lan-thu-xiv-cua-dang-119260206221643667.htm) đăng toàn văn. Đề cương môn học còn dẫn văn kiện Đại hội XIII, nên hãy dùng trang này để cập nhật. Khi đọc, đánh dấu những chỗ nói về dân chủ, nhà nước pháp quyền, đoàn kết, văn hóa và gia đình.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i01_birth",
      "moduleId": "cns_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Vì sao chủ nghĩa xã hội khoa học ra đời đúng vào những năm 1840?",
      "summary": "Hoàn cảnh lịch sử, tiền đề khoa học và lý luận, vai trò của C. Mác và Ph. Ăngghen.",
      "externalUrl": "https://www.youtube.com/watch?v=spPMNykKrQE",
      "contentText": "> Câu hỏi của bài: **ước mơ về một xã hội không có người giàu bóc lột người nghèo đã có từ hàng nghìn năm. Vậy đến thế kỷ XIX có gì mới để ước mơ ấy trở thành một khoa học?**\n\nHọc xong bài này, bạn giải thích được hoàn cảnh ra đời của chủ nghĩa xã hội khoa học và vai trò của C. Mác, Ph. Ăngghen *(CLO1, CLO3)*.\n\n## 1. Hai cách hiểu một tên gọi\n\n**Theo nghĩa rộng**, chủ nghĩa xã hội khoa học là toàn bộ chủ nghĩa Mác - Lênin, luận giải bước chuyển từ chủ nghĩa tư bản lên chủ nghĩa xã hội trên cả ba mặt triết học, kinh tế và chính trị - xã hội. **Theo nghĩa hẹp**, đây là một trong ba bộ phận hợp thành chủ nghĩa Mác - Lênin, bên cạnh triết học và kinh tế chính trị. Môn học này dùng nghĩa hẹp.\n\n## 2. Ba lớp điều kiện\n\n| Lớp | Nội dung |\n| :--- | :--- |\n| Kinh tế - xã hội | Đại công nghiệp cơ khí phát triển; giai cấp công nhân lớn mạnh và đấu tranh có tổ chức: thợ dệt Lyon ở Pháp (1831, 1834), phong trào Hiến chương ở Anh, thợ dệt Silesia ở Đức (1844) |\n| Khoa học tự nhiên | Học thuyết tiến hóa, định luật bảo toàn và chuyển hóa năng lượng, học thuyết tế bào |\n| Lý luận | Triết học cổ điển Đức, kinh tế chính trị cổ điển Anh, chủ nghĩa xã hội không tưởng - phê phán |\n\nNguồn lý luận gần nhất là chủ nghĩa xã hội không tưởng của Xanh Ximông, Phuriê và Ôoen. Họ phê phán gay gắt cảnh bất công và phác họa một xã hội tốt đẹp hơn. Hạn chế là chưa thấy quy luật vận động của chủ nghĩa tư bản, và chưa thấy **lực lượng xã hội** nào có thể làm cuộc thay đổi. Họ mong thuyết phục người giàu bằng lý lẽ và tấm gương.\n\n## 3. Vai trò của C. Mác và Ph. Ăngghen\n\nHai ông chuyển từ lập trường dân chủ sang lập trường của giai cấp công nhân, rồi có ba phát kiến:\n\n1. **Chủ nghĩa duy vật lịch sử:** xã hội thay đổi theo quy luật, bắt đầu từ sản xuất vật chất.\n2. **Học thuyết giá trị thặng dư:** chỉ ra nguồn gốc của lợi nhuận và mâu thuẫn giữa tư bản và lao động.\n3. **Học thuyết về sứ mệnh lịch sử của giai cấp công nhân:** chỉ ra lực lượng thực hiện cuộc thay đổi. Đây là phát kiến làm nên chủ nghĩa xã hội khoa học.\n\nMốc ra đời là **Tuyên ngôn của Đảng Cộng sản**, do Liên đoàn những người cộng sản ủy nhiệm hai ông viết và công bố tại Luân Đôn tháng 2/1848.\n\n> [!EXAMPLE] Ví dụ 1: Không tưởng và khoa học khác nhau ở đâu?\n> **Tình huống:** hai nhóm sinh viên đều muốn giảm rác nhựa ở căng tin.\n> **Nhóm A:** viết một lời kêu gọi rất hay và chờ mọi người tự thay đổi.\n> **Nhóm B:** đếm rác, tìm xem vì sao hộp nhựa rẻ và tiện, rồi hỏi ai có lợi ích và có sức để đổi cách phục vụ.\n> **Nhận xét:** nhóm A có thiện chí. Nhóm B có thêm quy luật và lực lượng thực hiện. Đó là khác biệt mà bài học nói tới. Ví dụ chỉ giúp hình dung, không thay cho lý luận.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i01_stages",
      "moduleId": "cns_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Một học thuyết lớn lên như thế nào? Các giai đoạn phát triển",
      "summary": "Từ năm 1848 đến nay: Mác và Ăngghen, Lênin, và giai đoạn sau năm 1924.",
      "externalUrl": "https://www.youtube.com/watch?v=z8ncgpn5T1s",
      "contentText": "> Câu hỏi của bài: **nếu một học thuyết phải sửa đổi nhiều lần thì đó là điểm yếu hay điểm mạnh?**\n\nHọc xong bài này, bạn kể được ba giai đoạn phát triển của chủ nghĩa xã hội khoa học và nêu đóng góp chính của từng giai đoạn *(CLO1, CLO3)*.\n\n## 1. C. Mác và Ph. Ăngghen (1848 đến 1895)\n\n- **1848 đến Công xã Pari (1871):** tổng kết các cuộc cách mạng ở châu Âu; bổ sung tư tưởng về liên minh công nhân với nông dân; bộ *Tư bản* tập 1 (1867) làm rõ quy luật của chủ nghĩa tư bản.\n- **Sau Công xã Pari đến 1895:** rút kinh nghiệm từ nhà nước đầu tiên của giai cấp công nhân; *Phê phán Cương lĩnh Gôta* (1875) nói về hai giai đoạn của xã hội mới và về thời kỳ quá độ.\n\n## 2. V.I. Lênin (đến năm 1924)\n\nLênin vận dụng học thuyết khi chủ nghĩa tư bản đã chuyển sang giai đoạn độc quyền. **Trước Cách mạng Tháng Mười**, ông xây dựng lý luận về đảng kiểu mới và luận điểm cách mạng có thể thắng lợi trước ở một số nước, thậm chí một nước. **Sau tháng 10/1917**, lần đầu tiên chủ nghĩa xã hội từ lý luận thành hiện thực. Ông viết về thời kỳ quá độ, về dân chủ và về vấn đề dân tộc. Chính sách kinh tế mới (NEP, 1921) cho thấy ông sẵn sàng sửa cách làm: thay trưng thu lương thực bằng thuế và cho phép trao đổi hàng hóa.\n\n## 3. Từ năm 1924 đến nay\n\nSau Chiến tranh thế giới thứ hai, chủ nghĩa xã hội trở thành hệ thống ở nhiều nước, có thành tựu lớn về công nghiệp, giáo dục, khoa học. Rồi mô hình kế hoạch hóa tập trung bộc lộ trì trệ. Từ năm 1989 đến 1991, chế độ ở Đông Âu và Liên Xô sụp đổ. Các nước còn lại phải tự tìm đường: Trung Quốc **cải cách, mở cửa** từ năm 1978, Việt Nam **Đổi mới** từ Đại hội VI năm 1986.\n\nTheo giáo trình, việc mô hình Xôviết sụp đổ là thất bại của **một mô hình cụ thể**, không phải của mục tiêu xã hội chủ nghĩa. Nhiều học giả phương Tây đánh giá khác. Bạn cần biết cả hai cách nhìn, nêu căn cứ của mỗi bên và nói rõ khi nào mình đang trình bày quan điểm của giáo trình.\n\n> [!EXAMPLE] Ví dụ 2: Trả lời câu hỏi đầu bài bằng dòng thời gian\n> **1848:** học thuyết ra đời, chưa có nhà nước nào để kiểm nghiệm.\n> **1871:** Công xã Pari tồn tại 72 ngày và cho bài học thực tế đầu tiên.\n> **1921:** NEP sửa một chính sách không còn hợp với hoàn cảnh hòa bình.\n> **1986:** Đổi mới ở Việt Nam chấp nhận kinh tế nhiều thành phần.\n> **Kết luận:** sửa cách làm khi thực tế thay đổi là điểm mạnh. Sửa mà không giải thích được lý do mới là điểm yếu.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i01_method",
      "moduleId": "cns_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Môn này nghiên cứu cái gì và học để làm gì?",
      "summary": "Đối tượng, phương pháp và ý nghĩa của việc nghiên cứu chủ nghĩa xã hội khoa học.",
      "externalUrl": "https://www.youtube.com/watch?v=UPxBwSqomF8",
      "contentText": "> Câu hỏi của bài: **bạn đọc được một bài viết trên mạng nói rằng chủ nghĩa xã hội \"chỉ là chia đều\". Bạn sẽ kiểm tra câu đó bằng cách nào?**\n\nHọc xong bài này, bạn nêu được đối tượng, phương pháp nghiên cứu của môn học và dùng chúng để đánh giá một ý kiến *(CLO1, CLO2, CLO3)*.\n\n## 1. Đối tượng nghiên cứu\n\nChủ nghĩa xã hội khoa học nghiên cứu **những quy luật và tính quy luật chính trị - xã hội** của quá trình hình thành, phát triển xã hội cộng sản chủ nghĩa, mà giai đoạn đầu là chủ nghĩa xã hội. Môn học cũng tìm hiểu nguyên tắc, điều kiện, con đường và hình thức để giai cấp công nhân và nhân dân lao động thực hiện quá trình ấy.\n\nĐể khỏi nhầm, hãy so ba môn. Triết học trả lời thế giới vận động ra sao nói chung. Kinh tế chính trị trả lời của cải được làm ra và phân chia thế nào. Chủ nghĩa xã hội khoa học trả lời **ai**, bằng **con đường nào**, xây dựng xã hội mới. Vì vậy các bài sau nói về giai cấp công nhân, thời kỳ quá độ, dân chủ, nhà nước, liên minh, dân tộc, tôn giáo và gia đình.\n\n## 2. Phương pháp\n\n1. **Kết hợp lịch sử và lôgíc:** đi từ sự kiện thật để rút ra quy luật, không chọn sự kiện cho khớp với kết luận có sẵn.\n2. **Khảo sát, phân tích về chính trị - xã hội** dựa trên điều kiện kinh tế cụ thể của từng nước.\n3. **So sánh:** đặt hai mô hình, hai nước, hai thời kỳ cạnh nhau với cùng một tiêu chí.\n4. **Tổng kết thực tiễn** và phương pháp liên ngành: thống kê, xã hội học, điều tra.\n\n## 3. Ý nghĩa\n\n**Về lý luận**, môn học giúp bạn hiểu cơ sở của Cương lĩnh, đường lối và chính sách mà bạn gặp hằng ngày. **Về thực tiễn**, bạn có công cụ để phân tích một vấn đề xã hội, nhận ra lập luận ngụy biện và chịu trách nhiệm về lời mình nói. Học môn này không có nghĩa là học thuộc: điểm chung của các phương pháp trên là mọi kết luận đều phải có căn cứ.\n\n> [!EXAMPLE] Ví dụ 3: Kiểm tra câu \"chủ nghĩa xã hội chỉ là chia đều\"\n> **Bước 1, đọc gốc:** Mác phân biệt hai giai đoạn. Ở giai đoạn đầu, nguyên tắc là phân phối theo lao động, nên người làm nhiều và người làm ít không nhận bằng nhau.\n> **Bước 2, xem lịch sử:** thời bao cấp ở Việt Nam có tình trạng bình quân, và chính Đổi mới đã phê phán điều này.\n> **Bước 3, kết luận:** câu đó nhầm một cách làm sai trong lịch sử với nội dung của học thuyết.\n\n> [!TIP] Góc nhìn Việt Nam\n> Đại hội XIV của Đảng (19 đến 23/1/2026) thông qua nghị quyết với mốc **2030** và **2045**. Nghị quyết vẫn dùng những khái niệm của môn học: nhà nước pháp quyền xã hội chủ nghĩa, dân chủ, đại đoàn kết. Hãy mở toàn văn, tìm ba khái niệm đó rồi xem chúng được cụ thể hóa thành việc gì. Đây là cách học nhanh nhất để nối lý luận với chính sách.\n> Nguồn: [Báo điện tử Chính phủ, toàn văn Nghị quyết Đại hội XIV, 2026](https://xaydungchinhsach.chinhphu.vn/toan-van-nghi-quyet-dai-hoi-dai-bieu-toan-quoc-lan-thu-xiv-cua-dang-119260206221643667.htm)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Lẫn hai cột tiền đề:** học thuyết tiến hóa, tế bào, bảo toàn năng lượng là tiền đề khoa học tự nhiên; triết học Đức, kinh tế Anh, chủ nghĩa xã hội không tưởng là tiền đề lý luận.\n> **Chọn nhầm nguồn lý luận trực tiếp:** đó là chủ nghĩa xã hội không tưởng - phê phán, không phải triết học cổ điển Đức.\n> **Chỉ khen hoặc chỉ chê các nhà không tưởng:** câu trả lời đủ điểm nêu cả giá trị và hạn chế.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Xếp vào đúng cột (kinh tế - xã hội, khoa học tự nhiên, lý luận): (a) học thuyết tế bào; (b) phong trào Hiến chương; (c) kinh tế chính trị cổ điển Anh; (d) đại công nghiệp.\n2. Ghép mốc với sự kiện: 1848, 1871, 1917, 1986.\n3. Chọn một ý kiến về chủ nghĩa xã hội bạn gặp trên mạng và kiểm tra theo ba bước ở ví dụ 3.\n\n*Đáp án: (1) Kinh tế - xã hội: b, d. Khoa học tự nhiên: a. Lý luận: c. (2) Tuyên ngôn; Công xã Pari; Cách mạng Tháng Mười; Đại hội VI, Đổi mới. (3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Ph. Ăngghen, Chủ nghĩa xã hội từ không tưởng đến khoa học, phần 1, Marxists Internet Archive](https://www.marxists.org/archive/marx/works/1880/soc-utop/ch01.htm).\n- [Tuyên ngôn của Đảng Cộng sản, bản tiếng Anh, Project Gutenberg](https://gutenberg.org/cache/epub/31193/pg31193-images.html).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i01_fc",
      "moduleId": "cns_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 1: Nhập môn (8 thẻ)",
      "summary": "Sự ra đời, các giai đoạn, đối tượng và phương pháp.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "cns_fc01_1",
            "front": "Ba tiền đề khoa học tự nhiên",
            "back": "Học thuyết tiến hóa; bảo toàn và chuyển hóa năng lượng; học thuyết tế bào"
          },
          {
            "id": "cns_fc01_2",
            "front": "Ba tiền đề lý luận",
            "back": "Triết học cổ điển Đức; kinh tế chính trị cổ điển Anh; chủ nghĩa xã hội không tưởng - phê phán"
          },
          {
            "id": "cns_fc01_3",
            "front": "Ba phát kiến của Mác và Ăngghen",
            "back": "Chủ nghĩa duy vật lịch sử; học thuyết giá trị thặng dư; sứ mệnh lịch sử của giai cấp công nhân"
          },
          {
            "id": "cns_fc01_4",
            "front": "Tác phẩm đánh dấu sự ra đời của chủ nghĩa xã hội khoa học",
            "back": "Tuyên ngôn của Đảng Cộng sản, tháng 2/1848"
          },
          {
            "id": "cns_fc01_5",
            "front": "Ba nhà không tưởng tiêu biểu đầu thế kỷ XIX",
            "back": "Xanh Ximông, Phuriê, Ôoen"
          },
          {
            "id": "cns_fc01_6",
            "front": "Hạn chế chính của chủ nghĩa xã hội không tưởng",
            "back": "Chưa thấy quy luật của chủ nghĩa tư bản và chưa thấy lực lượng thực hiện"
          },
          {
            "id": "cns_fc01_7",
            "front": "Chính sách kinh tế mới (NEP)",
            "back": "Năm 1921, thay trưng thu lương thực bằng thuế, cho phép trao đổi hàng hóa"
          },
          {
            "id": "cns_fc01_8",
            "front": "Đối tượng của môn học",
            "back": "Quy luật chính trị - xã hội của quá trình hình thành, phát triển xã hội cộng sản chủ nghĩa"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i01_quiz",
      "moduleId": "cns_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 1: Nhập môn (8 câu • 10 phút)",
      "summary": "Kiểm tra sự ra đời, các giai đoạn, đối tượng và phương pháp.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "cns_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Tác phẩm nào đánh dấu sự ra đời của chủ nghĩa xã hội khoa học?",
            "options": [
              {
                "id": "a",
                "text": "Tư bản, tập 1"
              },
              {
                "id": "b",
                "text": "Phê phán Cương lĩnh Gôta"
              },
              {
                "id": "c",
                "text": "Tuyên ngôn của Đảng Cộng sản"
              },
              {
                "id": "d",
                "text": "Nhà nước và cách mạng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tuyên ngôn được công bố tháng 2/1848; các tác phẩm còn lại ra đời sau.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "cns_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Nguồn lý luận trực tiếp của chủ nghĩa xã hội khoa học là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chủ nghĩa xã hội không tưởng - phê phán"
              },
              {
                "id": "b",
                "text": "Triết học cổ điển Đức"
              },
              {
                "id": "c",
                "text": "Kinh tế chính trị cổ điển Anh"
              },
              {
                "id": "d",
                "text": "Học thuyết tiến hóa"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hai nguồn đầu là nguồn của triết học và kinh tế chính trị Mác; tiến hóa là tiền đề khoa học tự nhiên.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "cns_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Ai đưa chủ nghĩa xã hội từ lý luận thành hiện thực lần đầu tiên?",
            "options": [
              {
                "id": "a",
                "text": "Ôoen, đầu thế kỷ XIX"
              },
              {
                "id": "b",
                "text": "V.I. Lênin và Đảng Bônsêvích, năm 1917"
              },
              {
                "id": "c",
                "text": "C. Mác, năm 1848"
              },
              {
                "id": "d",
                "text": "Phong trào Hiến chương ở Anh"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Cách mạng Tháng Mười Nga năm 1917 lập nên nhà nước xã hội chủ nghĩa đầu tiên.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "cns_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao học thuyết của Xanh Ximông, Phuriê, Ôoen bị gọi là không tưởng?",
            "options": [
              {
                "id": "a",
                "text": "Vì họ ủng hộ bóc lột"
              },
              {
                "id": "b",
                "text": "Vì họ không phê phán xã hội đương thời"
              },
              {
                "id": "c",
                "text": "Vì họ sống trước khi có công nghiệp"
              },
              {
                "id": "d",
                "text": "Vì họ chưa chỉ ra quy luật và lực lượng xã hội để thực hiện"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Họ phê phán rất mạnh, nhưng trông chờ vào sự thuyết phục và nêu gương.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "cns_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Chủ nghĩa xã hội khoa học khác kinh tế chính trị ở chỗ nào?",
            "options": [
              {
                "id": "a",
                "text": "Nghiên cứu giới tự nhiên"
              },
              {
                "id": "b",
                "text": "Chỉ nghiên cứu giá cả hàng hóa"
              },
              {
                "id": "c",
                "text": "Không liên quan đến giai cấp"
              },
              {
                "id": "d",
                "text": "Nghiên cứu quy luật chính trị - xã hội của quá trình xây dựng xã hội mới"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Kinh tế chính trị nghiên cứu quan hệ sản xuất và trao đổi; môn này hỏi ai và bằng con đường nào.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "cns_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Điểm chung của NEP năm 1921 và Đổi mới năm 1986 là gì?",
            "options": [
              {
                "id": "a",
                "text": "Đều xóa bỏ thị trường"
              },
              {
                "id": "b",
                "text": "Đều diễn ra trong chiến tranh thế giới"
              },
              {
                "id": "c",
                "text": "Điều chỉnh cách làm kinh tế cho hợp với thực tế, thừa nhận trao đổi hàng hóa"
              },
              {
                "id": "d",
                "text": "Đều từ bỏ mục tiêu xã hội chủ nghĩa"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đây là kỹ năng khái quát: tìm điểm giống giữa hai sự kiện khác thời.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "cns_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Một bài đăng dùng đúng một sự kiện để kết luận về cả một thế kỷ. Theo phương pháp của môn học, bạn cần làm gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Đặt sự kiện vào bối cảnh và đối chiếu thêm các sự kiện khác"
              },
              {
                "id": "b",
                "text": "Chia sẻ ngay vì bài viết hay"
              },
              {
                "id": "c",
                "text": "Phản đối vì tác giả là người lạ"
              },
              {
                "id": "d",
                "text": "Bỏ qua mọi sự kiện lịch sử"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kết hợp lịch sử và lôgíc đòi hỏi đủ sự kiện trước khi khái quát.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 1"
          },
          {
            "id": "cns_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bạn cần so sánh cải cách ở Trung Quốc và Đổi mới ở Việt Nam. Cách nào đúng phương pháp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Mỗi nước chọn một tiêu chí khác nhau"
              },
              {
                "id": "b",
                "text": "Dùng cùng tiêu chí, cùng loại số liệu và nêu điều kiện riêng của từng nước"
              },
              {
                "id": "c",
                "text": "Chỉ nêu cảm nhận cá nhân"
              },
              {
                "id": "d",
                "text": "Chỉ so năm bắt đầu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "So sánh chỉ có giá trị khi hai bên được đo bằng cùng một thước.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 1"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i02_mission",
      "moduleId": "cns_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Vì sao lại là giai cấp công nhân? Quan điểm cơ bản của chủ nghĩa Mác - Lênin",
      "summary": "Khái niệm, đặc điểm, nội dung và điều kiện thực hiện sứ mệnh lịch sử.",
      "externalUrl": "https://www.youtube.com/watch?v=_smeIrzCCOk",
      "contentText": "> Câu hỏi của bài: **nông dân đông hơn, trí thức hiểu biết rộng hơn. Vì sao C. Mác lại đặt sứ mệnh thay đổi xã hội lên vai giai cấp công nhân?**\n\nHọc xong bài này, bạn nêu được khái niệm giai cấp công nhân, nội dung sứ mệnh lịch sử và những điều kiện để thực hiện sứ mệnh đó *(CLO1, CLO3)*.\n\n## 1. Giai cấp công nhân là ai?\n\nTheo chủ nghĩa Mác - Lênin, giai cấp công nhân được nhìn từ hai mặt:\n\n- **Kinh tế - xã hội:** họ trực tiếp hoặc gián tiếp vận hành công cụ sản xuất có tính công nghiệp ngày càng hiện đại và xã hội hóa cao. Dưới chủ nghĩa tư bản, họ không có tư liệu sản xuất, phải bán sức lao động và bị bóc lột giá trị thặng dư.\n- **Chính trị - xã hội:** lợi ích cơ bản của họ đối lập với lợi ích của giai cấp tư sản, nên họ là con đẻ của nền đại công nghiệp và cũng là lực lượng đấu tranh để thay đổi quan hệ cũ.\n\nTừ môi trường làm việc công nghiệp, họ có ba phẩm chất nổi bật: tính tổ chức và kỷ luật, tinh thần hợp tác, và gắn với phương thức sản xuất tiên tiến.\n\n## 2. Nội dung sứ mệnh lịch sử\n\n| Mặt | Nội dung |\n| :--- | :--- |\n| Kinh tế | Là lực lượng chủ yếu tạo ra của cải bằng sản xuất hiện đại; xây dựng quan hệ sản xuất mới dựa trên công hữu về tư liệu sản xuất chủ yếu |\n| Chính trị - xã hội | Cùng nhân dân lao động giành chính quyền, lập nhà nước của mình và dùng nhà nước ấy cải tạo xã hội cũ, xây dựng xã hội mới |\n| Văn hóa, tư tưởng | Xây dựng hệ giá trị mới: lao động, công bằng, dân chủ, bình đẳng, tự do; con người mới |\n\n## 3. Điều kiện để thực hiện\n\n**Điều kiện khách quan** gồm địa vị kinh tế (gắn với lực lượng sản xuất tiên tiến) và địa vị chính trị - xã hội (có lợi ích thống nhất với đa số nhân dân lao động, có khả năng tổ chức). **Nhân tố chủ quan** gồm ba điều: bản thân giai cấp công nhân phát triển về số lượng và chất lượng; có **Đảng Cộng sản** lãnh đạo, đây là nhân tố quan trọng nhất; có liên minh với nông dân và các tầng lớp lao động khác.\n\nVậy câu trả lời cho đầu bài không nằm ở đông hay ít, cũng không nằm ở ai khổ hơn. Nó nằm ở **vị trí trong nền sản xuất**: ai vận hành lực lượng sản xuất tiên tiến nhất và không có lợi ích trong việc giữ chế độ bóc lột.\n\n> [!EXAMPLE] Ví dụ 1: Một phép tính về giá trị thặng dư\n> **Giả định:** trong một ngày 8 giờ, một công nhân tạo ra giá trị mới 800.000 đồng. Tiền lương ngày là 400.000 đồng.\n> **Tính:** giá trị thặng dư là 800.000 - 400.000 = 400.000 đồng. Tỷ suất là 400.000 / 400.000 = 100%, tức là 4 giờ làm cho mình và 4 giờ làm cho chủ.\n> **Ý nghĩa:** Mác dùng cách tính này để chỉ ra mâu thuẫn lợi ích nằm trong cơ chế, không phải do một ông chủ xấu tính. Số liệu là giả định để dễ tính.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i02_today",
      "moduleId": "cns_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Kỹ sư phần mềm và tài xế công nghệ có phải công nhân không?",
      "summary": "Điểm tương đồng, điểm biến đổi và nội dung sứ mệnh lịch sử trong thế giới hiện nay.",
      "externalUrl": "https://www.youtube.com/watch?v=CCzO13lQtSI",
      "contentText": "> Câu hỏi của bài: **một lập trình viên có cổ phiếu công ty, một tài xế chạy xe theo ứng dụng. Theo tiêu chí ở bài 2.1, ai trong hai người thuộc giai cấp công nhân?**\n\nHọc xong bài này, bạn chỉ ra điểm tương đồng và biến đổi của giai cấp công nhân hiện nay và dùng tiêu chí để xét một trường hợp *(CLO1, CLO2, CLO3)*.\n\n## 1. Điều không đổi\n\n- Công nhân vẫn là **lực lượng sản xuất hàng đầu** của xã hội hiện đại.\n- Ở các nước tư bản, quan hệ **làm thuê và giá trị thặng dư** vẫn còn, nên xung đột lợi ích vẫn còn.\n- Phong trào công nhân vẫn đi đầu trong đấu tranh vì **hòa bình, dân sinh, dân chủ và tiến bộ xã hội**.\n\n## 2. Điều đã thay đổi\n\n| Xu hướng | Biểu hiện |\n| :--- | :--- |\n| Trí tuệ hóa | Công việc gắn với khoa học, công nghệ; xuất hiện khái niệm công nhân tri thức; phải học lại nhiều lần trong đời |\n| Trung lưu hóa về mức sống | Một bộ phận có nhà, xe, cổ phần nhỏ, nhưng không nắm quyền quyết định tư liệu sản xuất chủ yếu |\n| Lao động qua nền tảng số | Quan hệ làm thuê bị che bởi hợp đồng đối tác, thuật toán phân việc |\n| Toàn cầu hóa | Một sản phẩm đi qua công nhân nhiều nước; cạnh tranh việc làm và cũng cần liên kết quốc tế |\n\n## 3. Sứ mệnh hiện nay gồm những gì?\n\n**Về kinh tế**, công nhân đi đầu trong đổi mới công nghệ và tăng năng suất. **Về chính trị - xã hội**, ở các nước tư bản mục tiêu trực tiếp là chống bất công, bảo vệ việc làm và phúc lợi; ở các nước đi theo chủ nghĩa xã hội là xây dựng đất nước và giữ vững vai trò của Đảng cầm quyền. **Về văn hóa, tư tưởng**, đó là bảo vệ giá trị lao động, công bằng, dân chủ.\n\n> [!EXAMPLE] Ví dụ 2: Xét hai trường hợp ở đầu bài\n> **Tiêu chí:** (1) có vận hành công cụ sản xuất hiện đại không; (2) có phải bán sức lao động để sống không; (3) có quyền quyết định tư liệu sản xuất chủ yếu không.\n> **Lập trình viên:** có, có, không. Vài cổ phiếu không làm thay đổi vị trí, nên có thể xếp vào bộ phận công nhân trí thức.\n> **Tài xế công nghệ:** có xe riêng nhưng giá, khách và điểm đánh giá do nền tảng quyết định. Giới nghiên cứu còn tranh luận: người thì coi là lao động làm thuê bị ẩn, người thì coi là lao động tự do.\n> **Bài học:** hãy xếp loại bằng tiêu chí và nói rõ chỗ chưa thống nhất.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i02_vietnam",
      "moduleId": "cns_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Giai cấp công nhân Việt Nam: sinh sau nhưng đi trước",
      "summary": "Đặc điểm, nội dung sứ mệnh và phương hướng xây dựng giai cấp công nhân Việt Nam.",
      "externalUrl": "https://www.youtube.com/watch?v=GqsRK1WLr2g",
      "contentText": "> Câu hỏi của bài: **đầu thế kỷ XX, công nhân chỉ là phần rất nhỏ trong dân số Việt Nam. Làm sao một lực lượng nhỏ như thế lại dẫn đầu cách mạng?**\n\nHọc xong bài này, bạn phân tích được đặc điểm, sứ mệnh của giai cấp công nhân Việt Nam và đề xuất một việc góp phần xây dựng giai cấp này hiện nay *(CLO1, CLO2, CLO5)*.\n\n## 1. Đặc điểm\n\n1. **Ra đời trước giai cấp tư sản dân tộc**, cùng với cuộc khai thác thuộc địa của Pháp đầu thế kỷ XX, và trực tiếp đối mặt với tư bản thực dân.\n2. **Gắn bó với nông dân:** phần lớn xuất thân từ làng quê, nên liên minh công - nông có cơ sở tự nhiên.\n3. **Có tinh thần yêu nước và sớm có Đảng lãnh đạo:** từ năm 1930, phong trào có đường lối thống nhất.\n\nĐó là lời đáp cho câu hỏi đầu bài: nhỏ về số lượng nhưng có tổ chức, có đường lối và có đồng minh đông đảo.\n\n## 2. Hôm nay họ là ai?\n\nNghị quyết 20-NQ/TW năm 2008 hiểu giai cấp công nhân Việt Nam theo nghĩa rộng: cả lao động chân tay và trí óc, làm công hưởng lương trong sản xuất, kinh doanh, dịch vụ công nghiệp hoặc có tính chất công nghiệp. Tính đến năm 2022, cả nước có **trên 17 triệu** công nhân. Theo số liệu nêu tại hội nghị tổng kết 15 năm thực hiện nghị quyết này, công nhân lao động chiếm khoảng **14% dân số** và **27% lực lượng lao động**.\n\n**Sứ mệnh** hiện nay có ba mặt: kinh tế (đi đầu trong công nghiệp hóa, hiện đại hóa), chính trị - xã hội (giữ vững sự lãnh đạo của Đảng, tham gia xây dựng Đảng), văn hóa tư tưởng (giữ gìn bản sắc, nêu gương lao động).\n\n## 3. Phương hướng xây dựng\n\n- Nâng trình độ học vấn, tay nghề, ngoại ngữ và kỹ năng số; học suốt đời.\n- Chăm lo việc làm, tiền lương, nhà ở, trường học, y tế quanh khu công nghiệp.\n- Bảo vệ quyền lợi hợp pháp qua thương lượng, thỏa ước lao động tập thể và công đoàn.\n- Gắn xây dựng giai cấp công nhân với liên minh công nhân, nông dân, trí thức.\n\n> [!EXAMPLE] Ví dụ 3: Đọc số liệu lao động năm 2026\n> **Số liệu:** quý III/2026 có gần 53,0 triệu người có việc làm; công nghiệp và xây dựng 18,0 triệu (33,9%), dịch vụ 21,7 triệu (41,0%), nông, lâm, thủy sản 13,3 triệu (25,1%). Người có bằng, chứng chỉ chiếm 30,4%.\n> **Kiểm tra:** 33,9 + 41,0 + 25,1 = 100%.\n> **Đọc theo bài:** công nghiệp đã đông, nhưng cứ mười người thì khoảng bảy người chưa có bằng, chứng chỉ. Muốn đi đầu trong hiện đại hóa, việc cấp bách là đào tạo nghề.\n> **Cẩn thận:** người làm trong ngành công nghiệp không trùng hẳn với giai cấp công nhân; đây là hai cách đếm khác nhau.\n\n> [!TIP] Góc nhìn Việt Nam\n> **Đại hội XIV Công đoàn Việt Nam** khai mạc sáng 4/6/2026 tại Hà Nội với 780 đại biểu, thay mặt hơn 10 triệu đoàn viên. Theo báo Sài Gòn Giải Phóng, trong khoảng hai năm trước đó công đoàn kết nạp 2,2 triệu đoàn viên mới, và khoảng **81%** doanh nghiệp có thỏa ước lao động tập thể. Hãy hỏi người thân đang đi làm: nơi đó có thỏa ước không, và trong đó có điều gì tốt hơn luật?\n> Nguồn: [Báo Sài Gòn Giải Phóng, 4/6/2026](https://www.sggp.org.vn/xay-dung-giai-cap-cong-nhan-viet-nam-hien-dai-lon-manh-xung-dang-la-luc-luong-tien-phong-post855864.html)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Giải thích sứ mệnh bằng việc công nhân nghèo khổ nhất:** lý do là vị trí trong nền sản xuất hiện đại và lợi ích chung với đa số lao động.\n> **Lẫn điều kiện khách quan với nhân tố chủ quan:** địa vị kinh tế và địa vị chính trị là khách quan; Đảng, sự trưởng thành của giai cấp, liên minh là chủ quan.\n> **Nói công nhân Việt Nam ra đời sau tư sản dân tộc:** thứ tự đúng là ra đời trước.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Xếp vào khách quan hoặc chủ quan: (a) có Đảng Cộng sản; (b) gắn với đại công nghiệp; (c) liên minh với nông dân; (d) lợi ích thống nhất với đa số lao động.\n2. Một công nhân tạo ra 900.000 đồng giá trị mới mỗi ngày, lương ngày 360.000 đồng. Tính giá trị thặng dư và tỷ suất.\n3. Dùng ba tiêu chí ở Bài 2.2 để xét một nghề bạn định làm sau này.\n\n*Đáp án: (1) Khách quan: b, d. Chủ quan: a, c. (2) 540.000 đồng; 540.000 / 360.000 = 150%. (3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Phát triển giai cấp công nhân đáp ứng yêu cầu kỷ nguyên mới, Tạp chí Lý luận chính trị, số 572, 10/2025](https://vjol.info.vn/tclyluanchinhtri/article/download/122178/101350).\n- [Hội nghị 15 năm thực hiện Nghị quyết 20-NQ/TW, báo Đại biểu Nhân dân, 10/12/2024](https://daibieunhandan.vn/dua-giai-cap-cong-nhan-tro-thanh-luc-luong-nong-cot-trong-su-nghiep-phat-trien-dat-nuoc-10354246.html).\n- [Tình hình lao động, việc làm quý III/2026, Cục Thống kê](https://www.nso.gov.vn/tin-tuc-thong-ke/2026/10/thong-cao-bao-chi-ve-tinh-hinh-lao-dong-viec-lam-quy-iii-va-9-thang-nam-2026/).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i02_fc",
      "moduleId": "cns_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 2: Giai cấp công nhân (8 thẻ)",
      "summary": "Khái niệm, sứ mệnh, điều kiện và giai cấp công nhân Việt Nam.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "cns_fc02_1",
            "front": "Hai mặt của khái niệm giai cấp công nhân",
            "back": "Kinh tế - xã hội và chính trị - xã hội"
          },
          {
            "id": "cns_fc02_2",
            "front": "Ba nội dung của sứ mệnh lịch sử",
            "back": "Kinh tế; chính trị - xã hội; văn hóa, tư tưởng"
          },
          {
            "id": "cns_fc02_3",
            "front": "Nhân tố chủ quan quan trọng nhất",
            "back": "Đảng Cộng sản"
          },
          {
            "id": "cns_fc02_4",
            "front": "Hai điều kiện khách quan",
            "back": "Địa vị kinh tế và địa vị chính trị - xã hội"
          },
          {
            "id": "cns_fc02_5",
            "front": "Giá trị thặng dư",
            "back": "Phần giá trị mới do công nhân tạo ra, vượt quá tiền công"
          },
          {
            "id": "cns_fc02_6",
            "front": "Trí tuệ hóa công nhân nghĩa là gì?",
            "back": "Lao động gắn với khoa học, công nghệ và cần trình độ cao hơn"
          },
          {
            "id": "cns_fc02_7",
            "front": "Đặc điểm ra đời của giai cấp công nhân Việt Nam",
            "back": "Ra đời trước giai cấp tư sản dân tộc, cùng cuộc khai thác thuộc địa của Pháp"
          },
          {
            "id": "cns_fc02_8",
            "front": "Nghị quyết 20-NQ/TW năm 2008 nói về gì?",
            "back": "Tiếp tục xây dựng giai cấp công nhân thời kỳ đẩy mạnh công nghiệp hóa, hiện đại hóa"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i02_quiz",
      "moduleId": "cns_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 2: Giai cấp công nhân (8 câu • 10 phút)",
      "summary": "Kiểm tra khái niệm, sứ mệnh, điều kiện và liên hệ Việt Nam.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "cns_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Nhân tố chủ quan quan trọng nhất để giai cấp công nhân thực hiện sứ mệnh lịch sử là gì?",
            "options": [
              {
                "id": "a",
                "text": "Địa vị kinh tế"
              },
              {
                "id": "b",
                "text": "Số lượng đông"
              },
              {
                "id": "c",
                "text": "Có Đảng Cộng sản lãnh đạo"
              },
              {
                "id": "d",
                "text": "Mức lương cao"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Địa vị kinh tế là điều kiện khách quan.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "cns_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Giai cấp công nhân Việt Nam ra đời khi nào?",
            "options": [
              {
                "id": "a",
                "text": "Trước giai cấp tư sản dân tộc, trong cuộc khai thác thuộc địa của Pháp"
              },
              {
                "id": "b",
                "text": "Sau năm 1945"
              },
              {
                "id": "c",
                "text": "Sau giai cấp tư sản dân tộc"
              },
              {
                "id": "d",
                "text": "Sau Đổi mới năm 1986"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đây là đặc điểm lịch sử riêng so với nhiều nước phương Tây.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "cns_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Nội dung nào thuộc mặt văn hóa, tư tưởng của sứ mệnh lịch sử?",
            "options": [
              {
                "id": "a",
                "text": "Giành chính quyền"
              },
              {
                "id": "b",
                "text": "Xây dựng hệ giá trị mới"
              },
              {
                "id": "c",
                "text": "Tạo ra của cải vật chất"
              },
              {
                "id": "d",
                "text": "Xác lập chế độ công hữu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giành chính quyền thuộc mặt chính trị; hai ý còn lại thuộc mặt kinh tế.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "cns_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Lý do cơ bản khiến giai cấp công nhân có sứ mệnh lịch sử là gì?",
            "options": [
              {
                "id": "a",
                "text": "Họ nghèo nhất xã hội"
              },
              {
                "id": "b",
                "text": "Họ đông nhất ở mọi nước"
              },
              {
                "id": "c",
                "text": "Họ được nhà nước chọn"
              },
              {
                "id": "d",
                "text": "Họ gắn với lực lượng sản xuất tiên tiến và có lợi ích chung với đa số lao động"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Vị trí khách quan trong sản xuất quyết định, không phải mức nghèo khổ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "cns_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Một bộ phận công nhân có cổ phiếu nhỏ. Theo giáo trình, điều này có nghĩa gì?",
            "options": [
              {
                "id": "a",
                "text": "Họ đã trở thành nhà tư bản lớn"
              },
              {
                "id": "b",
                "text": "Giai cấp công nhân đã biến mất"
              },
              {
                "id": "c",
                "text": "Giá trị thặng dư không còn"
              },
              {
                "id": "d",
                "text": "Mức sống thay đổi, nhưng họ vẫn không nắm quyền quyết định tư liệu sản xuất chủ yếu"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đây là xu hướng trung lưu hóa về mức sống, không phải thay đổi về vị trí.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "cns_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao \"người làm trong ngành công nghiệp\" và \"giai cấp công nhân\" không cùng một con số?",
            "options": [
              {
                "id": "a",
                "text": "Vì cơ quan thống kê đếm sai"
              },
              {
                "id": "b",
                "text": "Vì công nhân không có việc làm"
              },
              {
                "id": "c",
                "text": "Vì một bên đếm theo ngành, một bên xét theo vị trí trong quan hệ sản xuất"
              },
              {
                "id": "d",
                "text": "Vì hai khái niệm trái ngược nhau"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Một giám đốc nhà máy làm trong ngành công nghiệp nhưng không vì thế mà thuộc giai cấp công nhân.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "cns_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Tỷ lệ lao động có bằng, chứng chỉ là 30,4% (quý III/2026). Đề xuất nào bám sát phương hướng xây dựng giai cấp công nhân nhất?",
            "options": [
              {
                "id": "a",
                "text": "Doanh nghiệp, trường nghề và công đoàn mở lớp nâng tay nghề, có cấp chứng chỉ"
              },
              {
                "id": "b",
                "text": "Chỉ tuyển người đã có bằng, không đào tạo"
              },
              {
                "id": "c",
                "text": "Giảm giờ nghỉ để tăng sản lượng"
              },
              {
                "id": "d",
                "text": "Bỏ qua vì đây là việc riêng của từng người"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nâng trình độ là phương hướng hàng đầu và cần nhiều bên cùng làm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 2"
          },
          {
            "id": "cns_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn làm thêm và được yêu cầu làm quá giờ không trả thêm tiền. Cách xử lý nào vừa bảo vệ quyền lợi vừa đúng pháp luật?",
            "options": [
              {
                "id": "a",
                "text": "Im lặng rồi nghỉ việc không báo"
              },
              {
                "id": "b",
                "text": "Lưu bằng chứng, trao đổi với quản lý, nhờ công đoàn hoặc cơ quan lao động hỗ trợ"
              },
              {
                "id": "c",
                "text": "Đăng thông tin cá nhân của quản lý lên mạng"
              },
              {
                "id": "d",
                "text": "Phá thiết bị để phản đối"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bảo vệ quyền lợi hợp pháp bằng thương lượng và tổ chức đại diện.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 2"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i03_socialism",
      "moduleId": "cns_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Chủ nghĩa xã hội có những dấu hiệu nào để nhận ra?",
      "summary": "Vị trí, điều kiện ra đời và những đặc trưng cơ bản của chủ nghĩa xã hội.",
      "externalUrl": "https://www.youtube.com/watch?v=AxK3p6Evgac",
      "contentText": "> Câu hỏi của bài: **một nước có y tế và giáo dục miễn phí thì đã là chủ nghĩa xã hội chưa?**\n\nHọc xong bài này, bạn nêu được điều kiện ra đời và sáu đặc trưng cơ bản của chủ nghĩa xã hội theo chủ nghĩa Mác - Lênin *(CLO1, CLO3)*.\n\n## 1. Giai đoạn đầu của một xã hội mới\n\nTheo C. Mác, xã hội cộng sản chủ nghĩa phát triển qua hai giai đoạn. **Giai đoạn đầu** là chủ nghĩa xã hội, còn mang dấu vết của xã hội cũ và phân phối theo lao động. **Giai đoạn cao** là chủ nghĩa cộng sản, khi của cải dồi dào và phân phối theo nhu cầu. Giữa xã hội tư bản và xã hội mới có một thời kỳ quá độ.\n\n## 2. Hai điều kiện ra đời\n\n- **Điều kiện kinh tế:** lực lượng sản xuất phát triển và mang tính xã hội hóa ngày càng cao, mâu thuẫn với chế độ chiếm hữu tư nhân tư bản chủ nghĩa.\n- **Điều kiện chính trị - xã hội:** giai cấp công nhân trưởng thành, có Đảng Cộng sản, và thực hiện được cuộc cách mạng xã hội chủ nghĩa.\n\n## 3. Sáu đặc trưng\n\n1. Giải phóng giai cấp, giải phóng dân tộc, giải phóng xã hội, giải phóng con người, tạo điều kiện để con người phát triển toàn diện.\n2. Nền kinh tế phát triển cao, dựa trên lực lượng sản xuất hiện đại và công hữu về tư liệu sản xuất chủ yếu.\n3. Do nhân dân lao động làm chủ.\n4. Có nhà nước kiểu mới, đại biểu cho lợi ích của nhân dân lao động.\n5. Có nền văn hóa phát triển cao, kế thừa giá trị dân tộc và tinh hoa nhân loại.\n6. Bảo đảm bình đẳng, đoàn kết giữa các dân tộc và hợp tác, hữu nghị với nhân dân các nước.\n\n> [!EXAMPLE] Ví dụ 1: Trả lời câu hỏi đầu bài\n> **Quan sát:** nhiều nước Bắc Âu có y tế, giáo dục và phúc lợi rất tốt nhờ thuế.\n> **Đối chiếu:** phúc lợi chạm tới đặc trưng về con người. Nhưng tư liệu sản xuất chủ yếu phần lớn thuộc tư nhân, và các nước này tự gọi mô hình của mình là dân chủ xã hội hay nhà nước phúc lợi.\n> **Kết luận:** một dấu hiệu chưa đủ. Phải xét cả hệ thống đặc trưng, nhất là sở hữu, quyền lực và mục tiêu. Theo tiêu chí của giáo trình thì đó chưa phải chủ nghĩa xã hội.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i03_transition",
      "moduleId": "cns_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Bỏ qua chủ nghĩa tư bản là bỏ qua điều gì?",
      "summary": "Tính tất yếu, đặc điểm của thời kỳ quá độ và con đường của Việt Nam.",
      "externalUrl": "https://www.youtube.com/watch?v=pE1xbpf6gVQ",
      "contentText": "> Câu hỏi của bài: **Việt Nam có chợ, có công ty tư nhân, có sàn chứng khoán. Vậy nói Việt Nam \"bỏ qua chế độ tư bản chủ nghĩa\" nghĩa là gì?**\n\nHọc xong bài này, bạn giải thích được vì sao cần thời kỳ quá độ, đặc điểm của nó và cách hiểu đúng con đường của Việt Nam *(CLO1, CLO2, CLO3)*.\n\n## 1. Vì sao phải có thời kỳ quá độ?\n\nChủ nghĩa xã hội khác chủ nghĩa tư bản về bản chất, và quan hệ sản xuất mới không tự sinh ra trong lòng xã hội cũ. Nó cần thời gian để xây dựng cơ sở vật chất, cách quản lý và con người. Có hai hình thức: **quá độ trực tiếp** từ nước tư bản phát triển và **quá độ gián tiếp** từ nước chưa qua chủ nghĩa tư bản phát triển. Thực tế đến nay mới có hình thức thứ hai.\n\n| Lĩnh vực | Đặc điểm nổi bật trong thời kỳ quá độ |\n| :--- | :--- |\n| Kinh tế | Nhiều thành phần cùng tồn tại |\n| Chính trị | Nhân dân lao động nắm chính quyền và xây dựng nhà nước của mình |\n| Tư tưởng - văn hóa | Nhiều tư tưởng, lối sống cùng tồn tại, vừa cũ vừa mới |\n| Xã hội | Nhiều giai cấp, tầng lớp vừa hợp tác vừa có mâu thuẫn; còn khác biệt nông thôn, thành thị |\n\n## 2. Con đường của Việt Nam\n\nBỏ qua ở đây là bỏ qua việc **xác lập vị trí thống trị** của quan hệ sản xuất và kiến trúc thượng tầng tư bản chủ nghĩa. Còn những thành tựu mà nhân loại đạt được dưới chủ nghĩa tư bản, nhất là khoa học, công nghệ, kinh nghiệm quản lý và thị trường, thì phải **tiếp thu, kế thừa**. Vì vậy có công ty tư nhân không trái với con đường này. Việt Nam gọi mô hình kinh tế của mình là kinh tế thị trường định hướng xã hội chủ nghĩa.\n\n**Cương lĩnh 2011** nêu tám đặc trưng của xã hội mà nhân dân Việt Nam xây dựng: (1) dân giàu, nước mạnh, dân chủ, công bằng, văn minh; (2) do nhân dân làm chủ; (3) kinh tế phát triển cao, dựa trên lực lượng sản xuất hiện đại và quan hệ sản xuất tiến bộ phù hợp; (4) văn hóa tiên tiến, đậm đà bản sắc dân tộc; (5) con người ấm no, tự do, hạnh phúc, phát triển toàn diện; (6) các dân tộc bình đẳng, đoàn kết, tôn trọng và giúp nhau; (7) nhà nước pháp quyền xã hội chủ nghĩa của, do, vì nhân dân, do Đảng lãnh đạo; (8) hữu nghị và hợp tác với các nước. Cương lĩnh 1991 có sáu; hai điều thêm vào là (1) và (7).\n\n> [!EXAMPLE] Ví dụ 2: Phân loại: bỏ qua hay kế thừa?\n> **Kế thừa:** quản trị chất lượng, thương mại điện tử, thị trường vốn, luật cạnh tranh.\n> **Bỏ qua:** để lợi ích của một nhóm chủ sở hữu lớn quyết định luật pháp và chính sách.\n> **Cần bàn:** bán bệnh viện công cho tư nhân. Ta phải hỏi: người nghèo có còn được chữa bệnh không, ai kiểm soát giá?",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i03_democracy",
      "moduleId": "cns_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Bầu lớp trưởng có phải là dân chủ không?",
      "summary": "Dân chủ, dân chủ xã hội chủ nghĩa và dân chủ ở cơ sở tại Việt Nam.",
      "externalUrl": "https://www.youtube.com/watch?v=_PHUWkmL1LA",
      "contentText": "> Câu hỏi của bài: **lớp bạn bầu lớp trưởng bằng phiếu kín, nhưng sau đó mọi việc do một người quyết định và không ai được hỏi. Lớp bạn đã có dân chủ chưa?**\n\nHọc xong bài này, bạn phân biệt được các nghĩa của dân chủ, nêu bản chất của dân chủ xã hội chủ nghĩa và thực hành dân chủ ở nơi mình học, mình sống *(CLO1, CLO4, CLO5)*.\n\n## 1. Ba cách hiểu về dân chủ\n\n- **Quyền lực:** dân chủ nghĩa gốc là quyền lực thuộc về nhân dân.\n- **Chế độ chính trị:** một hình thức nhà nước, vì thế gắn với giai cấp cầm quyền và ra đời, thay đổi theo lịch sử.\n- **Nguyên tắc tổ chức:** kết hợp với tập trung thành nguyên tắc tập trung dân chủ.\n\nTheo giáo trình, lịch sử đã có ba nền dân chủ với tư cách chế độ nhà nước: chủ nô, tư sản và vô sản (xã hội chủ nghĩa). Dân chủ tư sản là bước tiến lớn về quyền công dân. Hạn chế mà chủ nghĩa Mác - Lênin chỉ ra là quyền trên giấy tờ dễ bị chênh lệch tài sản làm lệch đi.\n\n## 2. Dân chủ xã hội chủ nghĩa\n\n| Bản chất | Nội dung |\n| :--- | :--- |\n| Chính trị | Quyền lực thuộc về nhân dân, dưới sự lãnh đạo của Đảng Cộng sản, thực hiện chủ yếu bằng nhà nước |\n| Kinh tế | Nhân dân làm chủ tư liệu sản xuất chủ yếu; phân phối theo kết quả lao động là chính |\n| Tư tưởng, văn hóa, xã hội | Nhân dân được hưởng và sáng tạo văn hóa; kết hợp lợi ích cá nhân, tập thể và xã hội |\n\n## 3. Dân chủ ở cơ sở\n\nỞ Việt Nam, dân chủ được thực hiện bằng hai hình thức: **gián tiếp** (qua đại biểu do mình bầu) và **trực tiếp** (tự mình bàn, quyết định, kiểm tra, giám sát ở nơi sống và làm việc). Phương châm hiện nay có sáu vế: \"dân biết, dân bàn, dân làm, dân kiểm tra, dân giám sát, dân thụ hưởng\".\n\n> [!EXAMPLE] Ví dụ 3: Chấm điểm dân chủ của một lớp học\n> **Tình huống:** lớp thu quỹ 200.000 đồng mỗi người.\n> **Áp sáu vế:** biết: có công bố mức thu và mục đích; bàn: chưa họp; làm: đã đóng; kiểm tra: chưa có sổ công khai; giám sát: chưa cử ai; thụ hưởng: chỉ nhóm đi thi được dùng.\n> **Kết quả:** đạt 2 trong 6. Bầu cử chỉ là một phần của dân chủ, và đây là câu trả lời cho đầu bài.\n> **Sửa:** họp 15 phút, thống nhất mức thu, mở một bảng tính ai cũng xem được.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i03_state",
      "moduleId": "cns_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.4: Nhà nước xã hội chủ nghĩa: quản lý hay phục vụ?",
      "summary": "Bản chất, chức năng, quan hệ với dân chủ và nhà nước pháp quyền ở Việt Nam.",
      "externalUrl": "https://www.youtube.com/watch?v=6Aa0aYwq9HY",
      "contentText": "> Câu hỏi của bài: **nhà nước vừa xử phạt người vượt đèn đỏ, vừa trả tiền trợ cấp cho người già. Việc nào mới là việc chính?**\n\nHọc xong bài này, bạn nêu được bản chất, chức năng của nhà nước xã hội chủ nghĩa, quan hệ với dân chủ và đặc điểm nhà nước pháp quyền ở Việt Nam *(CLO1, CLO5)*.\n\n## 1. Bản chất và chức năng\n\nNhà nước xã hội chủ nghĩa ra đời từ cuộc cách mạng do giai cấp công nhân lãnh đạo. **Về chính trị**, nó mang bản chất giai cấp công nhân và đại diện cho lợi ích chung của nhân dân lao động. **Về kinh tế**, nó dựa trên sở hữu xã hội về tư liệu sản xuất chủ yếu. **Về văn hóa, xã hội**, nó dựa trên nền tảng tinh thần của chủ nghĩa Mác - Lênin và giá trị tiến bộ của nhân loại.\n\nChức năng có thể chia theo phạm vi (**đối nội, đối ngoại**), theo lĩnh vực (chính trị, kinh tế, văn hóa, xã hội) hoặc theo tính chất (**trấn áp và tổ chức, xây dựng**). Lênin cho rằng trấn áp là cần, nhưng tổ chức xây dựng xã hội mới mới là việc căn bản và khó hơn. Vậy ở ví dụ đầu bài, cả hai đều là việc của nhà nước, và phần chăm lo, xây dựng là phần chính.\n\n## 2. Dân chủ và nhà nước: hai bên cần nhau\n\n**Dân chủ là cơ sở, nền tảng** cho hoạt động của nhà nước: dân bầu ra, kiểm soát và thay đổi người đại diện. **Nhà nước là công cụ quan trọng** để thực thi quyền làm chủ: biến ý chí của dân thành luật và bảo vệ quyền đó bằng cơ quan công quyền. Thiếu dân chủ, nhà nước dễ quan liêu. Thiếu pháp luật, dân chủ dễ thành hỗn loạn.\n\n## 3. Nhà nước pháp quyền xã hội chủ nghĩa Việt Nam\n\n- Của nhân dân, do nhân dân, vì nhân dân; do Đảng Cộng sản Việt Nam lãnh đạo.\n- Tổ chức và hoạt động theo Hiến pháp và pháp luật.\n- Quyền lực thống nhất, có phân công, phối hợp và kiểm soát giữa lập pháp, hành pháp, tư pháp.\n- Tôn trọng quyền con người, coi con người là chủ thể và trung tâm của phát triển.\n\n> [!EXAMPLE] Ví dụ 4: Phân loại chức năng\n> **Xử lý một đường dây lừa đảo qua mạng:** đối nội, trấn áp.\n> **Xây trường ở xã vùng cao:** đối nội, tổ chức và xây dựng.\n> **Ký hiệp định thương mại:** đối ngoại, tổ chức và xây dựng.\n> **Nhận xét:** hai cách phân loại có thể dùng cùng lúc cho một việc.\n\n> [!TIP] Góc nhìn Việt Nam\n> Ngày 20/7/2026 Bộ Chính trị ban hành **Chỉ thị 09-CT/TW** về tăng cường sự lãnh đạo của Đảng đối với việc thực hiện dân chủ ở cơ sở, thay Chỉ thị 30-CT/TW năm 1998. Chỉ thị yêu cầu hoàn thiện pháp luật, dùng kênh số và dữ liệu mở để công khai, gắn trách nhiệm của người đứng đầu với kết quả thực hiện dân chủ. Hãy vào trang thông tin của phường, xã bạn và tìm xem mục công khai có dễ thấy không.\n> Nguồn: [Vietnam+, 28/7/2026](https://www.vietnamplus.vn/chi-thi-so-09-cttw-tang-cuong-su-lanh-dao-cua-dang-doi-voi-viec-thuc-hien-dan-chu-o-co-so-trong-giai-doan-moi-post1126877.amp)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Hiểu \"bỏ qua chế độ tư bản\" là xóa thị trường:** chỉ bỏ qua sự thống trị của quan hệ sản xuất và kiến trúc thượng tầng tư bản chủ nghĩa.\n> **Lẫn sáu đặc trưng chung với tám đặc trưng của Việt Nam:** sáu là lý luận chung, tám là của Cương lĩnh 2011.\n> **Nói dân chủ là muốn làm gì cũng được:** dân chủ đi cùng pháp luật và trách nhiệm.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Trong tám đặc trưng của Cương lĩnh 2011, đặc trưng nào được thêm so với năm 1991?\n2. Phân loại chức năng: (a) cấp học bổng; (b) bắt tội phạm; (c) mở đại sứ quán.\n3. Dùng sáu vế của phương châm dân chủ để chấm một việc ở lớp, câu lạc bộ hoặc khu phố của bạn.\n\n*Đáp án: (1) Dân giàu, nước mạnh, dân chủ, công bằng, văn minh; nhà nước pháp quyền xã hội chủ nghĩa. (2) a: đối nội, xây dựng; b: đối nội, trấn áp; c: đối ngoại. (3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Những vấn đề mới trong Cương lĩnh 2011, tài liệu của Tạp chí Xây dựng Đảng](https://www.xaydungdang.org.vn/Uploads/thuhuyen/Tailieu/7.Nhung_van_de_moi_cua_Cuong_linh_CVCC2012_S.pdf).\n- [Toàn văn Nghị quyết Đại hội XIV, Báo điện tử Chính phủ](https://xaydungchinhsach.chinhphu.vn/toan-van-nghi-quyet-dai-hoi-dai-bieu-toan-quoc-lan-thu-xiv-cua-dang-119260206221643667.htm).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i03_fc",
      "moduleId": "cns_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 3: Quá độ, dân chủ, nhà nước (8 thẻ)",
      "summary": "Chủ nghĩa xã hội, thời kỳ quá độ, dân chủ và nhà nước.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "cns_fc03_1",
            "front": "Hai giai đoạn của xã hội cộng sản chủ nghĩa",
            "back": "Chủ nghĩa xã hội (theo lao động) và chủ nghĩa cộng sản (theo nhu cầu)"
          },
          {
            "id": "cns_fc03_2",
            "front": "Hai hình thức quá độ",
            "back": "Trực tiếp và gián tiếp"
          },
          {
            "id": "cns_fc03_3",
            "front": "Đặc điểm kinh tế của thời kỳ quá độ",
            "back": "Nhiều thành phần kinh tế cùng tồn tại"
          },
          {
            "id": "cns_fc03_4",
            "front": "Bỏ qua chế độ tư bản chủ nghĩa là bỏ qua gì?",
            "back": "Vị trí thống trị của quan hệ sản xuất và kiến trúc thượng tầng tư bản chủ nghĩa"
          },
          {
            "id": "cns_fc03_5",
            "front": "Hai đặc trưng Cương lĩnh 2011 thêm so với 1991",
            "back": "Dân giàu, nước mạnh, dân chủ, công bằng, văn minh; nhà nước pháp quyền xã hội chủ nghĩa"
          },
          {
            "id": "cns_fc03_6",
            "front": "Hai hình thức dân chủ ở Việt Nam",
            "back": "Gián tiếp và trực tiếp"
          },
          {
            "id": "cns_fc03_7",
            "front": "Sáu vế của phương châm dân chủ ở cơ sở",
            "back": "Biết, bàn, làm, kiểm tra, giám sát, thụ hưởng"
          },
          {
            "id": "cns_fc03_8",
            "front": "Quan hệ giữa dân chủ và nhà nước",
            "back": "Dân chủ là cơ sở; nhà nước là công cụ thực thi quyền làm chủ"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i03_quiz",
      "moduleId": "cns_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 3: Quá độ, dân chủ, nhà nước (8 câu • 10 phút)",
      "summary": "Kiểm tra chủ nghĩa xã hội, thời kỳ quá độ, dân chủ và nhà nước.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "cns_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Cương lĩnh 2011 nêu bao nhiêu đặc trưng của xã hội xã hội chủ nghĩa mà nhân dân ta xây dựng?",
            "options": [
              {
                "id": "a",
                "text": "Sáu"
              },
              {
                "id": "b",
                "text": "Bảy"
              },
              {
                "id": "c",
                "text": "Tám"
              },
              {
                "id": "d",
                "text": "Mười"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Cương lĩnh 1991 nêu sáu; năm 2011 bổ sung thành tám.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "cns_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Đặc điểm kinh tế nổi bật của thời kỳ quá độ là gì?",
            "options": [
              {
                "id": "a",
                "text": "Nhiều thành phần kinh tế cùng tồn tại"
              },
              {
                "id": "b",
                "text": "Chỉ có kinh tế nhà nước"
              },
              {
                "id": "c",
                "text": "Không có trao đổi hàng hóa"
              },
              {
                "id": "d",
                "text": "Phân phối theo nhu cầu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phân phối theo nhu cầu thuộc giai đoạn cao.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "cns_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Nghĩa gốc của từ dân chủ là gì?",
            "options": [
              {
                "id": "a",
                "text": "Quyền tự do cá nhân tuyệt đối"
              },
              {
                "id": "b",
                "text": "Quyền lực thuộc về nhân dân"
              },
              {
                "id": "c",
                "text": "Có nhiều đảng"
              },
              {
                "id": "d",
                "text": "Ý kiến của số đông luôn đúng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Các nghĩa khác của dân chủ đều bắt đầu từ nghĩa này.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "cns_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Việt Nam phát triển kinh tế tư nhân. Điều này có trái với con đường bỏ qua chế độ tư bản chủ nghĩa không?",
            "options": [
              {
                "id": "a",
                "text": "Có, vì mọi tư nhân đều bị cấm"
              },
              {
                "id": "b",
                "text": "Có, vì thị trường chỉ có ở chủ nghĩa tư bản"
              },
              {
                "id": "c",
                "text": "Không, vì Việt Nam đã là nước tư bản"
              },
              {
                "id": "d",
                "text": "Không, vì chỉ bỏ qua vị trí thống trị của quan hệ tư bản, còn thành tựu thì kế thừa"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nhiều thành phần kinh tế là đặc điểm của chính thời kỳ quá độ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "cns_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Ý nào nói đúng về quan hệ giữa dân chủ và pháp luật?",
            "options": [
              {
                "id": "a",
                "text": "Dân chủ là không cần luật"
              },
              {
                "id": "b",
                "text": "Luật càng nhiều thì càng ít dân chủ"
              },
              {
                "id": "c",
                "text": "Hai bên không liên quan"
              },
              {
                "id": "d",
                "text": "Pháp luật ghi nhận và bảo vệ quyền làm chủ, đồng thời đặt ra trách nhiệm"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Thiếu luật, quyền của người yếu thế dễ bị xâm phạm trước tiên.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "cns_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Hãy khái quát: điểm chung giữa sáu đặc trưng của lý luận và tám đặc trưng của Cương lĩnh 2011 là gì?",
            "options": [
              {
                "id": "a",
                "text": "Đều chỉ nói về kinh tế"
              },
              {
                "id": "b",
                "text": "Đều phủ nhận vai trò của nhà nước"
              },
              {
                "id": "c",
                "text": "Đều bao gồm con người, kinh tế, quyền làm chủ, nhà nước, văn hóa, dân tộc và quốc tế"
              },
              {
                "id": "d",
                "text": "Đều đặt năm hoàn thành cụ thể"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tám đặc trưng cụ thể hóa lý luận chung vào điều kiện Việt Nam.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "cns_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Khu phố họp về việc làm lại con hẻm, có hai nhóm cãi nhau. Bạn điều phối thế nào cho đúng tinh thần dân chủ?",
            "options": [
              {
                "id": "a",
                "text": "Công khai chi phí, cho mỗi bên nói và tóm tắt lại, rồi mới biểu quyết"
              },
              {
                "id": "b",
                "text": "Cho nhóm đông quyết luôn"
              },
              {
                "id": "c",
                "text": "Tắt micro người phản đối"
              },
              {
                "id": "d",
                "text": "Hoãn mãi để tránh va chạm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đủ thông tin và được lắng nghe thì quyết định mới bền. Đây cũng là kỹ năng giao tiếp của CLO4.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 3"
          },
          {
            "id": "cns_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Một bạn nói: \"Có phúc lợi tốt là đã có chủ nghĩa xã hội\". Phản hồi nào có căn cứ nhất?",
            "options": [
              {
                "id": "a",
                "text": "Đồng ý, vì chỉ phúc lợi mới quan trọng"
              },
              {
                "id": "b",
                "text": "Phúc lợi là một mặt; còn phải xét sở hữu, quyền làm chủ và bản chất nhà nước"
              },
              {
                "id": "c",
                "text": "Phản đối, vì chủ nghĩa xã hội không cần phúc lợi"
              },
              {
                "id": "d",
                "text": "Đổi chủ đề"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đánh giá bằng cả hệ thống đặc trưng, không bằng một dấu hiệu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 3"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i03_group",
      "moduleId": "cns_m03",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, nhóm (10%): Chấm điểm dân chủ ở nơi mình học, mình sống",
      "summary": "Tuần 2 đến 3: khảo sát một nơi có thật bằng phiếu sáu vế, trình bày và thảo luận, chấm theo rubric làm việc nhóm của đề cương.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để gợi ý câu hỏi khảo sát, sắp xếp trang chiếu và kiểm tra chính tả. Lời người được hỏi, số liệu và kết luận phải do nhóm thu thập và kiểm tra. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 6 người, tuần 2 đến tuần 3. Đề tài **Chấm điểm dân chủ ở nơi mình học, mình sống**: chọn một nơi có thật (lớp, câu lạc bộ, ký túc xá, khu phố) và xem quyền làm chủ được thực hiện đến đâu *(CLO1, CLO2, CLO3, CLO4, CLO5)*:\n\n1. **Chọn nơi và xin phép (tuần 2):** nói rõ mục đích học tập, chỉ khảo sát khi được đồng ý.\n2. **Lập phiếu sáu vế (tuần 2):** biết, bàn, làm, kiểm tra, giám sát, thụ hưởng. Mỗi vế một câu hỏi và một bằng chứng có thể nhìn thấy, như ở ví dụ 3 của Bài 3.3.\n3. **Thu thập (tuần 2 đến 3):** hỏi ít nhất 10 người, không ghi tên; xem một thông báo hoặc biên bản nếu được phép.\n4. **Phân tích:** chấm mỗi vế từ 0 đến 2 điểm, giải thích bằng kiến thức Bài 3 và nêu điều nhóm chưa chắc.\n5. **Đề xuất một thay đổi** làm được trong một tháng, nói rõ ai làm và tốn gì.\n6. **Trình bày và thảo luận (tuần 3, trên lớp):** 7 phút trình bày, 5 phút hỏi đáp. Mỗi thành viên nói ít nhất một phần và mỗi nhóm đặt một câu hỏi cho nhóm khác.\n\n**Về phạm vi:** tuần 3 mới học được nửa môn, nên bài này chỉ dùng kiến thức từ Bài 1 đến Bài 3. Số người hỏi và thời lượng là gợi ý của khóa mở; nếu học tại trường, hãy theo yêu cầu của giảng viên.\n\n**Trước khi nộp, hãy tự kiểm tra:** ai cũng tham gia chưa, điểm số có bằng chứng chưa, có lời nào làm lộ danh tính người được hỏi không.\n\n**Cách nộp:** một thành viên nộp đường dẫn đến trang chiếu, phiếu sáu vế, bảng phân công và biên bản họp.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Thái độ tham gia (CLO5)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Tích cực, đúng hạn, tôn trọng người được khảo sát và bạn cùng nhóm."
          },
          {
            "criterion": "Kỹ năng thảo luận (CLO4)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Trình bày rõ, lắng nghe, đặt câu hỏi và trả lời bằng lý lẽ; ai cũng được nói."
          },
          {
            "criterion": "Chất lượng đóng góp ý kiến (CLO1 đến CLO3)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Điểm từng vế có bằng chứng, dùng đúng khái niệm Bài 3, đề xuất làm được."
          }
        ]
      },
      "estimatedMinutes": 180,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i04_structure",
      "moduleId": "cns_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Xã hội xếp theo giai cấp, và cách xếp ấy thay đổi ra sao?",
      "summary": "Khái niệm, vị trí và sự biến đổi có tính quy luật của cơ cấu xã hội - giai cấp.",
      "externalUrl": "https://www.youtube.com/watch?v=OsBEq3bnrGw",
      "contentText": "> Câu hỏi của bài: **ông bà bạn làm ruộng, bố mẹ bạn làm nhà máy hoặc buôn bán, còn bạn học đại học. Ba thế hệ đổi nghề là chuyện riêng của gia đình hay là quy luật của xã hội?**\n\nHọc xong bài này, bạn nêu được khái niệm cơ cấu xã hội - giai cấp, vị trí và những quy luật biến đổi của nó trong thời kỳ quá độ *(CLO1, CLO3)*.\n\n## 1. Khái niệm\n\n**Cơ cấu xã hội** là toàn bộ các cộng đồng người và quan hệ giữa họ. Có nhiều loại: cơ cấu dân cư, nghề nghiệp, giai cấp, dân tộc, tôn giáo. **Cơ cấu xã hội - giai cấp** là hệ thống các giai cấp, tầng lớp tồn tại khách quan trong một chế độ xã hội, cùng quan hệ của họ về sở hữu tư liệu sản xuất, tổ chức quản lý, phân phối và địa vị chính trị - xã hội.\n\nTrong thời kỳ quá độ, các giai cấp, tầng lớp cơ bản gồm công nhân, nông dân, trí thức, doanh nhân, tiểu chủ, thanh niên, phụ nữ. Tất cả cùng tham gia xây dựng xã hội mới.\n\n## 2. Vì sao cơ cấu này đứng ở vị trí hàng đầu?\n\nCơ cấu xã hội - giai cấp liên quan trực tiếp tới **quyền sở hữu và quyền lực nhà nước**. Nó chi phối các loại cơ cấu khác, và là căn cứ để định chính sách kinh tế, văn hóa, xã hội. Tuy vậy, không được tuyệt đối hóa: giới tính, dân tộc, vùng miền cũng tạo ra khác biệt thật, và chính sách bỏ sót chúng thì sẽ sai.\n\n## 3. Ba xu hướng biến đổi\n\n1. **Gắn với cơ cấu kinh tế.** Kinh tế chuyển từ nông nghiệp sang công nghiệp, dịch vụ thì người lao động cũng chuyển theo.\n2. **Phức tạp, đa dạng, xuất hiện tầng lớp mới.** Kinh tế nhiều thành phần tạo ra doanh nhân, chủ trang trại, lao động tự do trên nền tảng số.\n3. **Vừa đấu tranh vừa liên minh, dần xích lại gần nhau** về quan hệ với tư liệu sản xuất, tính chất lao động và mức sống.\n\n> [!EXAMPLE] Ví dụ 1: Đo sự dịch chuyển bằng số liệu\n> **Số liệu:** 9 tháng năm 2026 so với cùng kỳ: nông, lâm, thủy sản giảm 147,7 nghìn người; công nghiệp, xây dựng tăng 447,4 nghìn; dịch vụ tăng 384,1 nghìn.\n> **Tính:** 447,4 + 384,1 - 147,7 = 683,8 nghìn, đúng bằng tổng số việc làm tăng thêm mà Cục Thống kê công bố.\n> **Kết luận:** câu chuyện ba thế hệ ở đầu bài lặp lại ở hàng trăm nghìn gia đình. Khi một thay đổi lặp lại nhiều đến thế và có nguyên nhân kinh tế, ta gọi nó là quy luật.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i04_alliance",
      "moduleId": "cns_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Vì sao công nhân cần nông dân và cả hai cần trí thức?",
      "summary": "Tính tất yếu và nội dung của liên minh giai cấp, tầng lớp.",
      "externalUrl": "https://www.youtube.com/watch?v=KWRxEDqTlHA",
      "contentText": "> Câu hỏi của bài: **một hạt gạo xuất khẩu cần nông dân, kỹ sư giống, công nhân nhà máy và người bán hàng. Nếu thiếu một bên, chuyện gì xảy ra?**\n\nHọc xong bài này, bạn giải thích được vì sao liên minh là tất yếu và nêu ba nội dung của liên minh *(CLO1, CLO3, CLO4)*.\n\n## 1. Hai góc nhìn về tính tất yếu\n\n**Về chính trị:** Mác và Ăngghen rút ra từ các cuộc cách mạng ở châu Âu rằng công nhân đơn độc thì thất bại, vì nông dân không đứng cùng. Lênin coi liên minh công - nông là nguyên tắc cao nhất để giữ chính quyền. **Về kinh tế:** trong thời kỳ quá độ, đây là lý do nổi lên hàng đầu. Công nghiệp cần nguyên liệu và thị trường của nông nghiệp; nông nghiệp cần máy móc và chế biến; cả hai cần khoa học.\n\nLiên minh giai cấp, tầng lớp là **sự liên kết, hợp tác, hỗ trợ nhau** để cùng thực hiện nhu cầu, lợi ích của các bên, đồng thời tạo động lực cho mục tiêu chung. Nó dựa trên lợi ích, nên muốn bền thì phải công bằng về lợi ích.\n\n## 2. Ba nội dung\n\n| Nội dung | Việc cần làm |\n| :--- | :--- |\n| Kinh tế (cơ bản, quyết định nhất) | Hợp tác giữa công nghiệp, nông nghiệp, dịch vụ và khoa học; hợp đồng rõ, chia lợi ích hợp lý |\n| Chính trị | Giữ lập trường chính trị của giai cấp công nhân, vai trò lãnh đạo của Đảng, xây dựng nhà nước pháp quyền |\n| Văn hóa, xã hội | Tăng trưởng đi cùng công bằng; nâng dân trí, xóa đói giảm nghèo, chăm sóc sức khỏe |\n\n> [!EXAMPLE] Ví dụ 2: Chuỗi lúa chất lượng cao ở Đồng bằng sông Cửu Long\n> **Ai tham gia:** ngày 5/6/2026, một vùng liên kết của đề án 1 triệu héc-ta lúa chất lượng cao, phát thải thấp ra mắt tại một hợp tác xã ở Đồng Tháp, có viện nghiên cứu lúa quốc tế, hiệp hội ngành hàng, cơ quan nhà nước và doanh nghiệp phân bón.\n> **Đọc theo bài:** nông dân góp đất và công, trí thức góp quy trình, công nhân góp chế biến và máy móc, nhà nước góp chính sách.\n> **Điểm yếu:** tháng 12/2026, hiệp hội ngành lúa gạo VIETRISA tự nhận liên kết giữa doanh nghiệp và hợp tác xã còn chưa chặt chẽ.\n> **Bài học:** liên minh không tự có. Nó cần hợp đồng rõ và lợi ích chia đều rủi ro.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i04_vietnam",
      "moduleId": "cns_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Bạn sẽ đứng ở đâu trong khối liên minh ở Việt Nam?",
      "summary": "Đặc điểm cơ cấu xã hội - giai cấp Việt Nam, vị trí các giai cấp và phương hướng xây dựng.",
      "externalUrl": "https://www.youtube.com/watch?v=OLZXkVdS-Ng",
      "contentText": "> Câu hỏi của bài: **là sinh viên, bạn chưa có nghề, chưa có tài sản. Vậy bạn thuộc giai cấp, tầng lớp nào và bạn đóng góp được gì cho liên minh?**\n\nHọc xong bài này, bạn phân tích được cơ cấu xã hội - giai cấp ở Việt Nam và đề xuất một việc cụ thể để củng cố liên minh *(CLO1, CLO2, CLO4)*.\n\n## 1. Ai có vai trò gì?\n\n| Lực lượng | Vị trí, vai trò |\n| :--- | :--- |\n| Công nhân | Lãnh đạo cách mạng qua đội tiên phong là Đảng; đi đầu trong công nghiệp hóa, hiện đại hóa |\n| Nông dân | Vị trí chiến lược trong nông nghiệp, nông thôn; chủ thể xây dựng nông thôn mới |\n| Trí thức | Lực lượng lao động sáng tạo, đặc biệt quan trọng trong kinh tế tri thức |\n| Doanh nhân | Tạo việc làm, ứng dụng công nghệ, đóng góp ngân sách |\n| Phụ nữ, thanh niên | Phụ nữ là lực lượng đông đảo trong mọi ngành; thanh niên là rường cột, chủ nhân tương lai |\n\nSinh viên thuộc nhóm thanh niên và đang trên đường gia nhập đội ngũ trí thức hoặc công nhân trí thức. Đóng góp của bạn hôm nay là kiến thức và thời gian: giúp một hợp tác xã làm trang bán hàng, dạy kỹ năng số cho công nhân khu trọ, hay làm khảo sát trung thực cho phường.\n\n## 2. Đặc điểm biến đổi ở Việt Nam\n\nCơ cấu xã hội - giai cấp Việt Nam vừa theo quy luật chung, vừa có nét riêng: biến đổi gắn với **kinh tế thị trường định hướng xã hội chủ nghĩa**, các giai cấp, tầng lớp đan xen và chuyển hóa cho nhau. Một nông dân có thể vào nhà máy theo mùa, một kỹ sư có thể về quê mở trang trại. Mặt trái là khoảng cách thu nhập và việc làm thiếu bảo đảm.\n\n## 3. Phương hướng\n\n- Đẩy mạnh công nghiệp hóa, hiện đại hóa; tăng trưởng gắn với tiến bộ, công bằng xã hội.\n- Có chính sách phù hợp cho từng giai cấp, tầng lớp: nhà ở công nhân, tín dụng nông dân, môi trường làm việc cho trí thức.\n- Tạo đồng thuận, phát huy tinh thần đoàn kết giữa các lực lượng.\n- Hoàn thiện thể chế kinh tế thị trường, đẩy mạnh khoa học và công nghệ.\n- Đổi mới hoạt động của Đảng, Nhà nước, Mặt trận Tổ quốc và các đoàn thể.\n\n> [!EXAMPLE] Ví dụ 3: Bảng lợi ích hai chiều của một dự án sinh viên\n> **Dự án:** ba sinh viên kinh tế số giúp một hợp tác xã rau bán hàng trực tuyến trong tám tuần.\n> **Hợp tác xã nhận:** trang bán hàng, ảnh sản phẩm, một người biết tự vận hành.\n> **Sinh viên nhận:** dữ liệu thật cho đồ án, kinh nghiệm, thư xác nhận.\n> **Rủi ro và cách chia:** đơn hủy thì ai chịu phí giao hàng? Ghi rõ trước khi bắt đầu. Đó chính là tinh thần liên minh dựa trên lợi ích.\n\n> [!TIP] Góc nhìn Việt Nam\n> Quý III/2026, lao động phi chính thức vẫn chiếm **60,6%** số người có việc làm, thu nhập bình quân là 9,2 triệu đồng mỗi tháng. Lao động phi chính thức thường không có hợp đồng hoặc bảo hiểm xã hội bắt buộc. Vì vậy, củng cố liên minh hôm nay không chỉ là chuyện công nhân nhà máy và nông dân, mà còn là chuyện của người bán hàng rong, thợ xây tự do, người giao hàng.\n> Nguồn: [Cục Thống kê, thông cáo báo chí ngày 3/10/2026](https://www.nso.gov.vn/tin-tuc-thong-ke/2026/10/thong-cao-bao-chi-ve-tinh-hinh-lao-dong-viec-lam-quy-iii-va-9-thang-nam-2026/)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Cho rằng nội dung chính trị quyết định nhất trong thời kỳ quá độ:** nội dung kinh tế mới là cơ bản, quyết định nhất.\n> **Coi nông dân chỉ là bên được giúp:** họ là chủ thể, có vị trí chiến lược.\n> **Lẫn cơ cấu xã hội với cơ cấu xã hội - giai cấp:** cái sau chỉ là một loại, nhưng giữ vị trí hàng đầu.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Xếp vào ba nội dung liên minh: (a) hợp đồng bao tiêu nông sản; (b) lớp bổ túc văn hóa cho công nhân; (c) giữ vai trò lãnh đạo của Đảng.\n2. Hỏi ông bà, bố mẹ về nghề của họ và vẽ sơ đồ ba thế hệ. Điều gì ở nền kinh tế đã làm nghề thay đổi?\n3. Lập bảng lợi ích hai chiều cho một việc bạn có thể làm với một nhóm lao động ở gần nơi bạn sống.\n\n*Đáp án: (1) a: kinh tế; b: văn hóa, xã hội; c: chính trị. (2, 3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Vùng liên kết cho đề án 1 triệu héc-ta lúa, VCCI, 5/6/2026](https://vcci.com.vn/tin-tuc/vung-lien-ket-dau-keo-moi-cho-de-an-1-trieu-ha-lua-chat-luong-cao-o-dbscl).\n- [VIETRISA và chuỗi giá trị lúa gạo xanh, báo Nông nghiệp và Môi trường, 22/12/2026](https://nongnghiepmoitruong.vn/vietrisa-day-manh-lien-ket-chuoi-gia-tri-lua-gao-xanh-d846521.html).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i04_fc",
      "moduleId": "cns_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 4: Cơ cấu và liên minh (8 thẻ)",
      "summary": "Cơ cấu xã hội - giai cấp và liên minh giai cấp, tầng lớp.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "cns_fc04_1",
            "front": "Cơ cấu xã hội - giai cấp",
            "back": "Hệ thống giai cấp, tầng lớp và quan hệ của họ về sở hữu, quản lý, phân phối, địa vị"
          },
          {
            "id": "cns_fc04_2",
            "front": "Vì sao cơ cấu giai cấp giữ vị trí hàng đầu?",
            "back": "Vì liên quan trực tiếp tới sở hữu và quyền lực nhà nước"
          },
          {
            "id": "cns_fc04_3",
            "front": "Cơ cấu giai cấp biến đổi theo cơ cấu nào?",
            "back": "Cơ cấu kinh tế"
          },
          {
            "id": "cns_fc04_4",
            "front": "Ba nội dung của liên minh",
            "back": "Kinh tế; chính trị; văn hóa, xã hội"
          },
          {
            "id": "cns_fc04_5",
            "front": "Nội dung quyết định nhất trong thời kỳ quá độ",
            "back": "Kinh tế"
          },
          {
            "id": "cns_fc04_6",
            "front": "Ba lực lượng nòng cốt của liên minh ở Việt Nam",
            "back": "Công nhân, nông dân, trí thức"
          },
          {
            "id": "cns_fc04_7",
            "front": "Vai trò của nông dân",
            "back": "Vị trí chiến lược; chủ thể xây dựng nông thôn mới"
          },
          {
            "id": "cns_fc04_8",
            "front": "Vai trò của đội ngũ trí thức",
            "back": "Lực lượng lao động sáng tạo, quan trọng trong kinh tế tri thức"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i04_quiz",
      "moduleId": "cns_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 4: Cơ cấu và liên minh (8 câu • 10 phút)",
      "summary": "Kiểm tra cơ cấu xã hội - giai cấp và liên minh.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "cns_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong các loại cơ cấu xã hội, loại nào giữ vị trí hàng đầu?",
            "options": [
              {
                "id": "a",
                "text": "Cơ cấu dân cư"
              },
              {
                "id": "b",
                "text": "Cơ cấu tôn giáo"
              },
              {
                "id": "c",
                "text": "Cơ cấu xã hội - giai cấp"
              },
              {
                "id": "d",
                "text": "Cơ cấu nghề nghiệp"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Vì nó liên quan trực tiếp tới sở hữu và quyền lực nhà nước.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "cns_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Nội dung nào của liên minh là cơ bản, quyết định nhất trong thời kỳ quá độ?",
            "options": [
              {
                "id": "a",
                "text": "Kinh tế"
              },
              {
                "id": "b",
                "text": "Chính trị"
              },
              {
                "id": "c",
                "text": "Văn hóa"
              },
              {
                "id": "d",
                "text": "Đối ngoại"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Liên minh bền khi các bên cùng có lợi ích kinh tế.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "cns_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Ở Việt Nam, giai cấp nào lãnh đạo cách mạng thông qua đội tiên phong là Đảng Cộng sản?",
            "options": [
              {
                "id": "a",
                "text": "Nông dân"
              },
              {
                "id": "b",
                "text": "Công nhân"
              },
              {
                "id": "c",
                "text": "Trí thức"
              },
              {
                "id": "d",
                "text": "Doanh nhân"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nông dân có vị trí chiến lược, trí thức là lực lượng sáng tạo.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "cns_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao xuất hiện nhiều tầng lớp mới trong thời kỳ quá độ?",
            "options": [
              {
                "id": "a",
                "text": "Vì dân số giảm"
              },
              {
                "id": "b",
                "text": "Vì nhà nước chỉ định nghề cho từng người"
              },
              {
                "id": "c",
                "text": "Vì giai cấp công nhân biến mất"
              },
              {
                "id": "d",
                "text": "Vì kinh tế có nhiều thành phần và cơ cấu ngành thay đổi"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Cơ cấu xã hội - giai cấp chịu sự quy định của cơ cấu kinh tế.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "cns_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Mác và Ăngghen rút ra bài học gì về liên minh từ các cuộc cách mạng ở châu Âu?",
            "options": [
              {
                "id": "a",
                "text": "Công nhân nên tránh nông dân"
              },
              {
                "id": "b",
                "text": "Chỉ cần trí thức là đủ"
              },
              {
                "id": "c",
                "text": "Liên minh chỉ cần khi có chiến tranh"
              },
              {
                "id": "d",
                "text": "Công nhân đấu tranh đơn độc, không có nông dân, thì thất bại"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Các ông xem nông dân là người bạn đồng minh tự nhiên.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "cns_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Số lao động nông nghiệp giảm 147,7 nghìn, công nghiệp tăng 447,4 nghìn, dịch vụ tăng 384,1 nghìn. Khái quát nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Nông nghiệp không còn vai trò"
              },
              {
                "id": "b",
                "text": "Tổng việc làm giảm"
              },
              {
                "id": "c",
                "text": "Cơ cấu lao động đang dịch chuyển sang công nghiệp và dịch vụ"
              },
              {
                "id": "d",
                "text": "Mọi người bỏ nghề nông đều vào nhà máy"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Số liệu cho biết tổng số từng ngành, không cho biết đường đi của từng người.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "cns_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Doanh nghiệp ép giá thu mua khi được mùa, nông dân bẻ kèo khi giá lên. Giải pháp nào đúng với bản chất của liên minh?",
            "options": [
              {
                "id": "a",
                "text": "Hợp đồng có giá sàn, chia sẻ rủi ro và bên thứ ba giám sát"
              },
              {
                "id": "b",
                "text": "Cấm nông dân bán cho người khác"
              },
              {
                "id": "c",
                "text": "Để thị trường tự lo, không cần hợp đồng"
              },
              {
                "id": "d",
                "text": "Bỏ sản xuất lúa"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Liên minh dựa trên lợi ích, nên phải chia lợi ích và rủi ro công bằng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 4"
          },
          {
            "id": "cns_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bạn đi khảo sát công nhân ở khu trọ. Cách tiếp cận nào hiệu quả và tôn trọng nhất?",
            "options": [
              {
                "id": "a",
                "text": "Quay phim trước rồi xin phép sau"
              },
              {
                "id": "b",
                "text": "Giới thiệu rõ mục đích, xin phép, hỏi ngắn, hẹn giờ sau ca làm"
              },
              {
                "id": "c",
                "text": "Phát phiếu dài mười trang có thuật ngữ"
              },
              {
                "id": "d",
                "text": "Chỉ hỏi chủ nhà trọ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giao tiếp hiệu quả bắt đầu từ việc tôn trọng thời gian và quyền của người nghe.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 4"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i05_nation",
      "moduleId": "cns_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Một quốc gia, 54 dân tộc: từ \"dân tộc\" có mấy nghĩa?",
      "summary": "Khái niệm, hai xu hướng, Cương lĩnh dân tộc của Lênin và chính sách ở Việt Nam.",
      "externalUrl": "https://www.youtube.com/watch?v=lNigu7R3YO8",
      "contentText": "> Câu hỏi của bài: **\"dân tộc Việt Nam\" và \"dân tộc Ê Đê\" dùng chung một từ. Hai chữ \"dân tộc\" đó có cùng nghĩa không?**\n\nHọc xong bài này, bạn phân biệt được hai nghĩa của dân tộc, nêu hai xu hướng khách quan và ba nội dung Cương lĩnh dân tộc, liên hệ với Việt Nam *(CLO1, CLO2, CLO3)*.\n\n## 1. Hai nghĩa và hai xu hướng\n\n- **Nghĩa rộng (quốc gia - dân tộc):** cộng đồng người ổn định làm thành nhân dân một nước, có lãnh thổ, nền kinh tế thống nhất, ngôn ngữ chung, văn hóa và nhà nước.\n- **Nghĩa hẹp (dân tộc - tộc người):** cộng đồng có ngôn ngữ, nét văn hóa riêng và **ý thức tự giác tộc người**, tức là tự nhận mình thuộc dân tộc đó.\n\nLênin chỉ ra hai xu hướng khách quan: các cộng đồng muốn **tách ra** để lập quốc gia độc lập, và các dân tộc muốn **liên hiệp lại** nhờ kinh tế, khoa học, văn hóa phát triển. Hai xu hướng cùng tồn tại; cưỡng ép một bên đều gây xung đột.\n\n## 2. Cương lĩnh dân tộc của Lênin\n\n1. **Các dân tộc hoàn toàn bình đẳng**, dù lớn hay nhỏ, trình độ cao hay thấp.\n2. **Các dân tộc được quyền tự quyết**, tự chọn chế độ chính trị và con đường phát triển. Quyền này không đồng nhất với việc các tộc người thiểu số trong một nước tách ra lập nước riêng.\n3. **Liên hiệp công nhân tất cả các dân tộc**, nội dung gắn hai điều trên thành một khối.\n\n## 3. Dân tộc ở Việt Nam\n\nViệt Nam có 54 dân tộc, số dân không đều, cư trú xen kẽ. Các dân tộc thiểu số phần lớn sống ở vùng có vị trí chiến lược về kinh tế, quốc phòng, môi trường; trình độ phát triển chênh lệch; có truyền thống đoàn kết; mỗi dân tộc có bản sắc riêng. Chính sách của Đảng, Nhà nước dựa trên nguyên tắc **bình đẳng, đoàn kết, tôn trọng, giúp nhau cùng phát triển**, được cụ thể trên năm mặt: chính trị, kinh tế, văn hóa, xã hội, an ninh - quốc phòng.\n\n> [!EXAMPLE] Ví dụ 1: Bình đẳng trên giấy và bình đẳng trong đời sống\n> **Số liệu điều tra 53 dân tộc thiểu số năm 2024:** 98,7% thôn có điện lưới; 85,6% hộ có internet (năm 2019 là 61,3%); học sinh trung học phổ thông đi học đúng tuổi 51,1% (năm 2019 là 47,0%); hộ có máy tính 10,2%.\n> **Đọc số:** hạ tầng tiến rất nhanh, internet tăng 24,3 điểm phần trăm. Nhưng gần một nửa chưa học trung học phổ thông đúng tuổi, và cứ mười hộ mới có một hộ có máy tính.\n> **Kết luận:** quyền bình đẳng đã có trong luật; việc còn lại là tạo điều kiện để dùng được quyền đó.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i05_religion",
      "moduleId": "cns_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Vì sao khoa học phát triển mà tôn giáo vẫn còn?",
      "summary": "Bản chất, nguồn gốc, tính chất của tôn giáo, nguyên tắc giải quyết và chính sách ở Việt Nam.",
      "externalUrl": "https://www.youtube.com/watch?v=RQFcZ8ia3xI",
      "contentText": "> Câu hỏi của bài: **trong lớp bạn có người đi lễ nhà thờ, có người đi chùa, có người không theo đạo nào. Lý luận Mác - Lênin và pháp luật Việt Nam nói gì về họ?**\n\nHọc xong bài này, bạn nêu được bản chất, nguồn gốc, tính chất của tôn giáo và bốn nguyên tắc giải quyết, và ứng xử tôn trọng với người khác niềm tin *(CLO1, CLO4, CLO5)*.\n\n## 1. Bản chất, nguồn gốc, tính chất\n\nTheo chủ nghĩa Mác - Lênin, tôn giáo là một **hình thái ý thức xã hội**, phản ánh hiện thực khách quan theo cách riêng, trong đó sức mạnh tự nhiên và xã hội mang hình thức siêu nhiên. Đây là cách giải thích của một học thuyết duy vật; người có đạo giải thích niềm tin của mình theo cách khác, và bài học này không phán xét niềm tin của ai.\n\n| Nguồn gốc | Giải thích |\n| :--- | :--- |\n| Tự nhiên, kinh tế - xã hội | Con người bất lực trước thiên tai, áp bức, bất công |\n| Nhận thức | Luôn có khoảng cách giữa điều đã biết và chưa biết |\n| Tâm lý | Sợ hãi, mất mát, và cả lòng biết ơn, kính trọng |\n\nBa nguồn gốc này trả lời câu hỏi tên bài: khoa học thu hẹp khoảng chưa biết nhưng không xóa hết được mất mát, bất công hay nhu cầu gắn kết. Tôn giáo có ba tính chất: **lịch sử, quần chúng, chính trị**.\n\n## 2. Bốn nguyên tắc giải quyết\n\n1. Tôn trọng, bảo đảm **quyền tự do tín ngưỡng và không tín ngưỡng**.\n2. Khắc phục mặt tiêu cực của tôn giáo gắn liền với cải tạo xã hội cũ, xây dựng xã hội mới: giảm nghèo khổ, bất công trước.\n3. Phân biệt mặt **tư tưởng** với mặt **chính trị** (lợi dụng tôn giáo). Khác biệt về tư tưởng thì tôn trọng; vi phạm pháp luật thì xử lý theo pháp luật.\n4. Có quan điểm lịch sử - cụ thể: mỗi tôn giáo, mỗi thời kỳ có vai trò khác nhau.\n\n## 3. Tôn giáo ở Việt Nam\n\nViệt Nam có nhiều tôn giáo cùng tồn tại hòa bình; phần lớn tín đồ là người lao động, có lòng yêu nước; các tôn giáo đều có quan hệ quốc tế. Đảng, Nhà nước coi tín ngưỡng, tôn giáo là **nhu cầu tinh thần của một bộ phận nhân dân**, thực hiện đoàn kết dân tộc, và nghiêm cấm cả phân biệt đối xử lẫn lợi dụng tôn giáo. Tháng 7/2026, Vietnam+ dẫn số liệu của Bộ Dân tộc và Tôn giáo: gần 28 triệu tín đồ, 43 tổ chức thuộc 16 tôn giáo đã được cấp chứng nhận hoặc công nhận.\n\n> [!EXAMPLE] Ví dụ 2: Bốn tình huống, áp dụng nguyên tắc 3\n> **Bạn cùng phòng ăn chay theo đạo:** tư tưởng, niềm tin. Tôn trọng.\n> **Bạn từ chối kết bạn vì khác đạo:** phân biệt đối xử, cần góp ý.\n> **Trang mạng mượn danh đạo để kêu gọi chuyển tiền:** có dấu hiệu lừa đảo. Không chuyển, báo cơ quan chức năng.\n> **Người có đạo làm từ thiện đúng luật:** mặt tích cực, nên khuyến khích.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i05_relation",
      "moduleId": "cns_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Khi dân tộc và tôn giáo gặp nhau trên một bản làng",
      "summary": "Đặc điểm quan hệ dân tộc và tôn giáo ở Việt Nam, định hướng giải quyết.",
      "externalUrl": "https://www.youtube.com/watch?v=iM-KmvtJync",
      "contentText": "> Câu hỏi của bài: **một tin đồn trên mạng nói rằng chính quyền \"cấm một dân tộc theo đạo\". Trước khi chia sẻ, bạn cần kiểm tra những gì?**\n\nHọc xong bài này, bạn nêu được đặc điểm quan hệ dân tộc và tôn giáo ở Việt Nam, định hướng giải quyết và xử lý một thông tin nhạy cảm có trách nhiệm *(CLO2, CLO4, CLO5)*.\n\n## 1. Đặc điểm\n\n- **Nền chung là quốc gia - dân tộc thống nhất.** Việt Nam đa dân tộc, đa tôn giáo, và quan hệ dân tộc, tôn giáo được xây trên cộng đồng quốc gia thống nhất.\n- **Chịu ảnh hưởng mạnh của tín ngưỡng truyền thống**, như thờ cúng tổ tiên, thờ người có công với làng, với nước.\n- **Nhiều hiện tượng tôn giáo mới xuất hiện**, trong đó có cả nhóm sinh hoạt lành mạnh và nhóm trái pháp luật, cần xét từng trường hợp.\n- **Các thế lực xấu tìm cách lợi dụng** vấn đề này để chia rẽ, nhất là ở vùng còn khó khăn.\n\n## 2. Định hướng giải quyết\n\n1. Giữ quan hệ dân tộc và tôn giáo hòa hợp là yêu cầu chiến lược, gắn với đại đoàn kết toàn dân tộc và con đường xã hội chủ nghĩa.\n2. Đặt trong quan hệ với cộng đồng quốc gia thống nhất: quyền của mỗi nhóm đi cùng lợi ích chung.\n3. Bảo đảm quyền tự do tín ngưỡng, tôn giáo và quyền của các dân tộc thiểu số, **đồng thời** kiên quyết đấu tranh với việc lợi dụng.\n\nCả ba điều đều quay về một ý: chăm lo đời sống là cách bền nhất. Nơi có trường tốt, đường tốt, việc làm và cán bộ biết nghe dân thì tin đồn khó có chỗ đứng.\n\n> [!EXAMPLE] Ví dụ 3: Năm bước kiểm tra tin đồn ở đầu bài\n> **1. Nguồn:** ai đăng đầu tiên, có tên thật và địa chỉ không?\n> **2. Văn bản:** tin có dẫn số hiệu văn bản không? Tìm số đó trên cổng của cơ quan nhà nước.\n> **3. Luật:** pháp luật Việt Nam bảo đảm quyền theo hoặc không theo một tôn giáo, nên một lệnh cấm như vậy trái luật. Đây là dấu hiệu tin sai.\n> **4. Hình ảnh:** ảnh chụp ở đâu, năm nào? Dùng công cụ tìm ảnh ngược.\n> **5. Hậu quả:** nếu sai, ai bị tổn thương? Khi chưa chắc thì không chia sẻ.\n\n> [!TIP] Góc nhìn Việt Nam\n> **Luật Tín ngưỡng, tôn giáo số 07/2026/QH16** được Quốc hội thông qua ngày 23/4/2026, có hiệu lực từ **1/1/2027** và thay luật năm 2016. Theo bài giới thiệu của đại diện Vụ Pháp chế, Bộ Dân tộc và Tôn giáo, điểm mới gồm: lần đầu có quy định về hoạt động tôn giáo trên không gian mạng, bỏ thẩm quyền cấp huyện và giao thêm cho cấp xã, giảm giấy tờ. Khi làm bài, hãy ghi rõ bạn dẫn luật cũ hay luật mới.\n> Nguồn: [VietNamNet, 16/5/2026](https://vietnamnet.vn/luat-tin-nguong-ton-giao-2026-nhung-diem-dot-pha-2455811.html)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Hiểu quyền tự quyết là quyền ly khai của mọi tộc người:** Cương lĩnh nói về quyền của các dân tộc tự chọn chế độ và con đường, không cổ vũ chia tách quốc gia.\n> **Đồng nhất tín ngưỡng, tôn giáo với mê tín dị đoan:** mê tín là niềm tin mù quáng gây hại; tín ngưỡng, tôn giáo được pháp luật bảo vệ.\n> **Quên quyền không theo đạo:** tự do tín ngưỡng gồm cả hai chiều.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Từ \"dân tộc\" dùng theo nghĩa rộng hay hẹp: (a) dân tộc Khơ Me; (b) lợi ích quốc gia - dân tộc; (c) 53 dân tộc thiểu số; (d) độc lập dân tộc?\n2. Ghép nguồn gốc của tôn giáo với ví dụ: (a) cầu mưa khi hạn hán; (b) chưa giải thích được sấm sét; (c) tưởng nhớ người đã mất.\n3. Tìm một tin về dân tộc hoặc tôn giáo trong tháng này và kiểm tra theo năm bước.\n\n*Đáp án: (1) Hẹp: a, c. Rộng: b, d. (2) a: tự nhiên, kinh tế - xã hội; b: nhận thức; c: tâm lý. (3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Kết quả điều tra kinh tế - xã hội 53 dân tộc thiểu số năm 2024, Cục Thống kê](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/06/ket-qua-dieu-tra-thu-thap-thong-tin-ve-thuc-trang-kinh-te-xa-hoi-cua-53-dan-toc-thieu-so-nam-2024/).\n- [Việt Nam bảo đảm quyền tự do tôn giáo trong kỷ nguyên số, Vietnam+, 15/7/2026](https://www.vietnamplus.vn/viet-nam-bao-dam-quyen-tu-do-ton-giao-trong-ky-nguyen-so-post1124321.vnp).\n- [Quan điểm của chủ nghĩa Mác - Lênin về vấn đề dân tộc, Luật Minh Khuê](https://luatminhkhue.vn/quan-diem-cua-chu-nghia-mac-lenin-ve-van-de-dan-toc-va-nguyen-tac-giai-quyet-van-de-dan-toc.aspx).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i05_fc",
      "moduleId": "cns_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 5: Dân tộc và tôn giáo (8 thẻ)",
      "summary": "Dân tộc, tôn giáo và quan hệ giữa hai bên ở Việt Nam.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "cns_fc05_1",
            "front": "Hai nghĩa của từ dân tộc",
            "back": "Quốc gia - dân tộc và dân tộc - tộc người"
          },
          {
            "id": "cns_fc05_2",
            "front": "Hai xu hướng khách quan của dân tộc",
            "back": "Tách ra lập quốc gia độc lập; liên hiệp lại với nhau"
          },
          {
            "id": "cns_fc05_3",
            "front": "Ba nội dung Cương lĩnh dân tộc của Lênin",
            "back": "Hoàn toàn bình đẳng; quyền tự quyết; liên hiệp công nhân tất cả các dân tộc"
          },
          {
            "id": "cns_fc05_4",
            "front": "Nguyên tắc chính sách dân tộc của Việt Nam",
            "back": "Bình đẳng, đoàn kết, tôn trọng, giúp nhau cùng phát triển"
          },
          {
            "id": "cns_fc05_5",
            "front": "Ba nguồn gốc của tôn giáo",
            "back": "Tự nhiên, kinh tế - xã hội; nhận thức; tâm lý"
          },
          {
            "id": "cns_fc05_6",
            "front": "Ba tính chất của tôn giáo",
            "back": "Lịch sử, quần chúng, chính trị"
          },
          {
            "id": "cns_fc05_7",
            "front": "Phân biệt hai mặt nào khi giải quyết vấn đề tôn giáo?",
            "back": "Mặt tư tưởng và mặt chính trị"
          },
          {
            "id": "cns_fc05_8",
            "front": "Luật Tín ngưỡng, tôn giáo mới có hiệu lực khi nào?",
            "back": "1/1/2027"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i05_quiz",
      "moduleId": "cns_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 5: Dân tộc và tôn giáo (8 câu • 10 phút)",
      "summary": "Kiểm tra vấn đề dân tộc, tôn giáo và quan hệ ở Việt Nam.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "cns_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Nội dung nào thuộc Cương lĩnh dân tộc của Lênin?",
            "options": [
              {
                "id": "a",
                "text": "Dân tộc lớn lãnh đạo dân tộc nhỏ"
              },
              {
                "id": "b",
                "text": "Mọi dân tộc dùng chung một ngôn ngữ"
              },
              {
                "id": "c",
                "text": "Các dân tộc hoàn toàn bình đẳng"
              },
              {
                "id": "d",
                "text": "Xóa bỏ bản sắc riêng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hai nội dung còn lại là quyền tự quyết và liên hiệp công nhân tất cả các dân tộc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "cns_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Ba tính chất của tôn giáo là gì?",
            "options": [
              {
                "id": "a",
                "text": "Lịch sử, quần chúng, chính trị"
              },
              {
                "id": "b",
                "text": "Kinh tế, quân sự, văn hóa"
              },
              {
                "id": "c",
                "text": "Khoa học, kỹ thuật, nghệ thuật"
              },
              {
                "id": "d",
                "text": "Cá nhân, gia đình, dòng họ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tôn giáo ra đời và biến đổi theo lịch sử, có đông người theo, và có thể bị dùng cho mục đích chính trị.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "cns_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Theo pháp luật Việt Nam, công dân có quyền nào?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ được theo tôn giáo của gia đình"
              },
              {
                "id": "b",
                "text": "Theo hoặc không theo một tôn giáo"
              },
              {
                "id": "c",
                "text": "Buộc người khác theo đạo của mình"
              },
              {
                "id": "d",
                "text": "Không ai được theo đạo"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tự do tín ngưỡng, tôn giáo gồm cả quyền không theo.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "cns_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "\"Bản sắc của dân tộc Mường\" dùng từ dân tộc theo nghĩa nào?",
            "options": [
              {
                "id": "a",
                "text": "Quốc gia - dân tộc"
              },
              {
                "id": "b",
                "text": "Cả hai nghĩa cùng lúc"
              },
              {
                "id": "c",
                "text": "Giai cấp"
              },
              {
                "id": "d",
                "text": "Dân tộc - tộc người"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đây là một cộng đồng tộc người trong quốc gia Việt Nam.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "cns_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao theo quan điểm Mác - Lênin, giảm nghèo và bất công lại liên quan đến vấn đề tôn giáo?",
            "options": [
              {
                "id": "a",
                "text": "Vì người có đạo đều nghèo"
              },
              {
                "id": "b",
                "text": "Vì tôn giáo gây ra nghèo đói"
              },
              {
                "id": "c",
                "text": "Vì nhà nước trả tiền để bỏ đạo"
              },
              {
                "id": "d",
                "text": "Vì tôn giáo có nguồn gốc kinh tế - xã hội, nên phải bắt đầu từ đời sống"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nguyên tắc thứ hai gắn việc giải quyết với xây dựng xã hội mới, không dùng mệnh lệnh.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "cns_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Hộ có internet tăng từ 61,3% lên 85,6%, nhưng hộ có máy tính chỉ 10,2%. Khái quát nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Khoảng cách số đã hết"
              },
              {
                "id": "b",
                "text": "Số liệu mâu thuẫn nên bỏ đi"
              },
              {
                "id": "c",
                "text": "Kết nối tăng nhanh, có thể chủ yếu qua điện thoại; việc học và làm vẫn cần thêm thiết bị, kỹ năng"
              },
              {
                "id": "d",
                "text": "Đồng bào không cần học"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chữ \"có thể\" cho thấy đây là suy luận, cần thêm số liệu để khẳng định.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "cns_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm làm bài có bạn theo đạo xin nghỉ họp sáng Chủ nhật để đi lễ. Nhóm nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Đổi giờ họp hoặc phân việc linh hoạt, thống nhất từ đầu"
              },
              {
                "id": "b",
                "text": "Loại bạn khỏi nhóm"
              },
              {
                "id": "c",
                "text": "Yêu cầu bạn bỏ lễ"
              },
              {
                "id": "d",
                "text": "Bàn tán về đạo của bạn trên mạng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tôn trọng niềm tin và vẫn giữ trách nhiệm chung là giao tiếp hiệu quả.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 5"
          },
          {
            "id": "cns_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Một tài khoản kêu gọi bạn chia sẻ video cũ để kích động một dân tộc chống lại dân tộc khác. Bạn làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Chia sẻ kèm câu \"chưa kiểm chứng\""
              },
              {
                "id": "b",
                "text": "Không chia sẻ, báo cáo nội dung và nhắc người thân cảnh giác"
              },
              {
                "id": "c",
                "text": "Bình luận công kích lại"
              },
              {
                "id": "d",
                "text": "Gửi riêng cho vài người bạn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chia sẻ dù có rào trước vẫn làm tin lan ra. Chia rẽ dân tộc là hành vi bị cấm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 5"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i05_essay",
      "moduleId": "cns_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, cá nhân (20%): Tự luận phân tích một vấn đề chính trị - xã hội",
      "summary": "Tuần 4 đến 5: bài viết 900 đến 1.200 từ về công nhân, liên minh, dân tộc hoặc tôn giáo, có số liệu và nguồn.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để hỏi nghĩa khái niệm, tìm ý phản biện và kiểm tra chính tả. Bạn không được dùng AI để viết bài, tạo số liệu hoặc câu trích. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nLàm cá nhân, tuần 4 đến tuần 5, dài 900 đến 1.200 từ. Dùng kiến thức môn học để phân tích một vấn đề chính trị - xã hội có thật ở Việt Nam *(CLO1, CLO2, CLO3, CLO5)*:\n\n1. **Chọn một trong bốn đề tài:** (a) kỹ năng và đời sống của công nhân nơi bạn ở; (b) lao động phi chính thức và liên minh giai cấp, tầng lớp; (c) khoảng cách giáo dục hoặc số ở vùng dân tộc thiểu số; (d) ứng xử tôn trọng giữa người có đạo và người không theo đạo.\n2. **Mở bài (khoảng 150 từ):** nêu vấn đề bằng một số liệu có nguồn và năm.\n3. **Cơ sở lý luận (khoảng 300 từ):** trình bày đúng hai khái niệm hoặc nguyên tắc của môn học, bằng lời của bạn.\n4. **Phân tích (khoảng 400 từ):** dùng lý luận để giải thích nguyên nhân, điều làm được và điều chưa được.\n5. **Ý kiến khác (khoảng 100 từ):** nêu công bằng một cách nhìn khác rồi trả lời.\n6. **Kết luận và việc làm (khoảng 150 từ):** một việc bạn có thể làm trong phạm vi pháp luật. Kèm danh mục nguồn, ít nhất ba nguồn, trong đó có giáo trình và một văn bản hoặc số liệu chính thức.\n\n**Trước khi nộp, hãy tự kiểm tra:** số liệu nào cũng có năm và nguồn chưa, khái niệm có đúng giáo trình không, có câu nào làm tổn thương một dân tộc hay một niềm tin không.\n\n**Cách nộp:** dán đường dẫn đến tài liệu (cho phép xem) hoặc tải tệp lên. Không ghi tên thật của người khác nếu chưa được đồng ý.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Nắm vững lý luận (CLO1)",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Hai khái niệm hoặc nguyên tắc đúng giáo trình, diễn đạt bằng lời của mình."
          },
          {
            "criterion": "Vận dụng để đánh giá vấn đề (CLO2)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Vấn đề cụ thể, số liệu có năm và nguồn, chỉ ra nguyên nhân, điều được và chưa được."
          },
          {
            "criterion": "Lập luận, khái quát (CLO3)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Có ý kiến khác được trình bày công bằng, kết luận theo đúng căn cứ."
          },
          {
            "criterion": "Trách nhiệm và trung thực (CLO5)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đủ nguồn, ghi rõ phần có AI hỗ trợ, ngôn từ tôn trọng, đúng hạn."
          }
        ]
      },
      "estimatedMinutes": 240,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i06_concept",
      "moduleId": "cns_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Gia đình làm được việc gì mà không ai làm thay?",
      "summary": "Khái niệm, vị trí và bốn chức năng cơ bản của gia đình.",
      "externalUrl": "https://www.youtube.com/watch?v=avivpd4wQqk",
      "contentText": "> Câu hỏi của bài: **có dịch vụ nấu ăn, giữ trẻ, chăm người già, trò chuyện với AI. Nếu mua được mọi dịch vụ ấy, ta còn cần gia đình không?**\n\nHọc xong bài này, bạn nêu được khái niệm, vị trí của gia đình trong xã hội và bốn chức năng cơ bản *(CLO1, CLO3)*.\n\n## 1. Gia đình là gì?\n\nGia đình là một hình thức cộng đồng xã hội đặc biệt, được hình thành, duy trì và củng cố chủ yếu trên cơ sở **hôn nhân, huyết thống và nuôi dưỡng**, cùng những quy định về quyền và nghĩa vụ giữa các thành viên. Quan hệ hôn nhân là nền tảng; quan hệ huyết thống là quan hệ tự nhiên mạnh nhất; quan hệ nuôi dưỡng giải thích vì sao cha mẹ và con nuôi cũng là một gia đình trọn vẹn.\n\n## 2. Vị trí của gia đình\n\n- **Tế bào của xã hội:** gia đình sinh ra và nuôi dưỡng con người; xã hội tốt tạo điều kiện cho gia đình tốt, và ngược lại.\n- **Tổ ấm**, mang lại hạnh phúc và sự hài hòa trong đời sống cá nhân của mỗi thành viên.\n- **Cầu nối giữa cá nhân và xã hội:** ở nhà ta học cách nhường, cách nói lời xin lỗi, trước khi bước ra ngoài.\n\n## 3. Bốn chức năng cơ bản\n\n| Chức năng | Nội dung |\n| :--- | :--- |\n| Tái sản xuất ra con người | Chức năng đặc thù, không cộng đồng nào thay được; liên quan tới dân số và lao động của xã hội |\n| Nuôi dưỡng, giáo dục | Thực hiện suốt đời; hình thành nhân cách, lối sống |\n| Kinh tế và tổ chức tiêu dùng | Tham gia sản xuất, tái sản xuất sức lao động; sắp xếp chi tiêu hợp lý |\n| Thỏa mãn nhu cầu tâm sinh lý, duy trì tình cảm | Chỗ dựa tinh thần, nơi được là chính mình |\n\n> [!EXAMPLE] Ví dụ 1: Trả lời câu hỏi về dịch vụ\n> **Mua được:** bữa ăn, giờ giữ trẻ, một phần chăm sóc. Đó là mặt kinh tế của chức năng gia đình.\n> **Khó mua:** sự gắn bó lâu dài, trách nhiệm không tính công, ký ức chung.\n> **Kết luận:** dịch vụ có thể giảm gánh nặng, nhất là cho phụ nữ, nhưng không thay được các chức năng gắn với quan hệ. Xã hội hóa việc nhà là điều tốt; bỏ mặc nhau thì không.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i06_basis",
      "moduleId": "cns_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Tình yêu có đủ để xây một gia đình tiến bộ không?",
      "summary": "Bốn cơ sở xây dựng gia đình trong thời kỳ quá độ.",
      "externalUrl": "https://www.youtube.com/watch?v=zr788PBwNH8",
      "contentText": "> Câu hỏi của bài: **hai người yêu nhau thật lòng, nhưng một người không có thu nhập và luôn phải xin tiền người kia. Quan hệ ấy có bình đẳng không?**\n\nHọc xong bài này, bạn phân tích được bốn cơ sở xây dựng gia đình và nội dung của chế độ hôn nhân tiến bộ *(CLO1, CLO2, CLO5)*.\n\n## 1. Ba cơ sở đầu tiên\n\n- **Kinh tế - xã hội:** lực lượng sản xuất phát triển và chế độ sở hữu xã hội về tư liệu sản xuất chủ yếu từng bước xóa bỏ nguồn gốc kinh tế của sự thống trị trong gia đình. Nói đơn giản: khi phụ nữ và nam giới đều có việc làm và thu nhập, hôn nhân dễ dựa trên tình yêu hơn là dựa trên sự lệ thuộc.\n- **Chính trị - xã hội:** nhà nước của nhân dân lao động ban hành và thực thi luật hôn nhân và gia đình, cùng hệ thống chính sách về việc làm, y tế, dân số, trẻ em.\n- **Văn hóa:** giáo dục, khoa học và giá trị mới giúp mỗi người có hiểu biết để xây dựng gia đình, đồng thời gạt bỏ hủ tục.\n\n## 2. Cơ sở thứ tư: chế độ hôn nhân tiến bộ\n\n1. **Tự nguyện.** Hôn nhân xuất phát từ tình yêu, nam nữ tự do chọn người kết hôn. Tự nguyện cũng gồm quyền ly hôn khi tình yêu không còn; nhưng không khuyến khích ly hôn vội vàng.\n2. **Một vợ một chồng, vợ chồng bình đẳng.** Bình đẳng trong việc nhà, nuôi con, tài sản và quyết định lớn.\n3. **Được bảo đảm về pháp lý.** Đăng ký kết hôn là sự thừa nhận của xã hội và là lá chắn cho bên yếu hơn khi có tranh chấp.\n\nỞ Việt Nam, **Luật Hôn nhân và gia đình năm 2014** vẫn đang áp dụng trong năm 2026. Luật quy định hôn nhân tự nguyện, tiến bộ, một vợ một chồng, vợ chồng bình đẳng; nam từ đủ 20 tuổi, nữ từ đủ 18 tuổi mới được kết hôn; tôn trọng hôn nhân giữa người khác dân tộc, khác tôn giáo.\n\n> [!EXAMPLE] Ví dụ 2: Kiểm tra một cặp đôi bằng bốn cơ sở\n> **Tình huống:** Lan 22 tuổi, Minh 24 tuổi, yêu nhau hai năm. Nhà Minh muốn Lan nghỉ việc sau khi cưới và nói chưa cần đăng ký.\n> **Kinh tế:** nghỉ việc khiến Lan lệ thuộc. Nên bàn cách giữ việc và chia việc nhà.\n> **Chính trị, pháp lý:** đủ tuổi kết hôn; không đăng ký thì quyền lợi khó được bảo vệ.\n> **Văn hóa:** quan niệm vợ phải ở nhà là nếp cũ cần thảo luận với gia đình bằng sự tôn trọng.\n> **Kết luận:** tình yêu là điều kiện cần, chưa đủ.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i06_vietnam",
      "moduleId": "cns_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Gia đình Việt Nam đang đổi, giữ gì và bỏ gì?",
      "summary": "Những biến đổi về quy mô, chức năng, quan hệ và phương hướng xây dựng gia đình.",
      "externalUrl": "https://www.youtube.com/watch?v=BMa9FqScv_s",
      "contentText": "> Câu hỏi của bài: **bữa cơm nhà bạn có mấy người, và có bao nhiêu chiếc điện thoại trên bàn?**\n\nHọc xong bài này, bạn phân tích được những biến đổi của gia đình Việt Nam và đề xuất một việc cụ thể để xây dựng gia đình mình *(CLO1, CLO2, CLO4, CLO5)*.\n\n## 1. Vì sao gia đình thay đổi?\n\nGiáo trình nêu năm yếu tố: kinh tế thị trường định hướng xã hội chủ nghĩa; công nghiệp hóa, hiện đại hóa gắn với kinh tế tri thức; toàn cầu hóa; cách mạng khoa học và công nghệ; chủ trương, chính sách của Đảng, Nhà nước về gia đình.\n\n| Mặt | Biến đổi | Điều cần lo |\n| :--- | :--- | :--- |\n| Quy mô, kết cấu | Nhỏ lại, gia đình hạt nhân phổ biến | Ông bà sống một mình; ít thời gian bên nhau |\n| Chức năng sinh đẻ | Sinh ít con, chủ động kế hoạch | Mức sinh thấp ở đô thị; mất cân bằng giới tính khi sinh |\n| Kinh tế | Từ tự cấp sang đơn vị sản xuất, tiêu dùng gắn với thị trường | Phụ thuộc thu nhập, dễ tổn thương khi mất việc |\n| Giáo dục | Đầu tư nhiều hơn cho con | Khoán cho trường lớp, cho màn hình |\n| Quan hệ | Bình đẳng hơn giữa vợ chồng | Xung đột thế hệ, ly hôn, bạo lực gia đình |\n\n## 2. Phương hướng xây dựng\n\n1. Tăng cường sự lãnh đạo của Đảng, nâng cao nhận thức xã hội về gia đình.\n2. Phát triển kinh tế - xã hội, nâng cao đời sống và kinh tế hộ gia đình.\n3. **Kế thừa** giá trị truyền thống như hiếu thảo, thủy chung, đùm bọc; **tiếp thu** giá trị mới như bình đẳng, tôn trọng riêng tư; **bỏ** tư tưởng trọng nam khinh nữ, gia trưởng.\n4. Tiếp tục phong trào xây dựng gia đình văn hóa, tránh bệnh thành tích.\n\n> [!EXAMPLE] Ví dụ 3: Đọc gia đình qua số liệu\n> **Số liệu:** Khảo sát mức sống năm 2025: mỗi hộ bình quân 3,5 người (thành thị 3,4; nông thôn 3,6). Internet có ở 93,3% số hộ. Theo Vietnam+ (26/6/2026), tỷ số giới tính khi sinh vào khoảng 111 bé trai trên 100 bé gái.\n> **Đọc:** quy mô nhỏ đúng với bảng trên. Tỷ số giới tính cao hơn mức tự nhiên (khoảng 104 đến 106) cho thấy tư tưởng trọng nam vẫn còn, dù luật đã cấm lựa chọn giới tính thai nhi.\n> **Bài học:** kinh tế đổi nhanh hơn nếp nghĩ. Vì vậy phương hướng phải gồm cả đời sống lẫn nhận thức.\n\n> [!TIP] Góc nhìn Việt Nam\n> Bài viết của Vietnam+ nhân Ngày Gia đình Việt Nam 28/6/2026 dẫn một khảo sát: cha mẹ dùng điện thoại khoảng **7 giờ** mỗi ngày, trong khi thời gian dành cho con chỉ khoảng **47 phút**. Bài báo không nêu tên và năm của khảo sát, nên hãy xem đây là gợi ý để tự đo, không phải kết luận. Thử ghi lại trong ba ngày: gia đình bạn thật sự nói chuyện với nhau bao nhiêu phút?\n> Nguồn: [Vietnam+, 26/6/2026](https://www.vietnamplus.vn/gia-dinh-viet-nam-nen-tang-ben-vung-trong-mot-the-gioi-nhieu-bien-dong-post1120694.vnp)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Cho rằng tự nguyện nghĩa là được ly hôn tùy tiện:** quyền ly hôn đi cùng trách nhiệm với con cái và tài sản chung.\n> **Kể thiếu chức năng:** hay quên chức năng thỏa mãn nhu cầu tâm sinh lý, duy trì tình cảm.\n> **Coi mọi nếp cũ đều lạc hậu:** phải phân biệt giá trị cần kế thừa với hủ tục cần bỏ.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Nối việc làm với chức năng của gia đình: (a) lập sổ chi tiêu; (b) kể chuyện cho con; (c) an ủi khi thi trượt; (d) sinh con.\n2. Điền tuổi kết hôn tối thiểu theo luật hiện hành: nam …, nữ ….\n3. Lập bảng ba cột \"giữ, thêm, bỏ\" cho gia đình bạn, mỗi cột một việc và làm một việc trong tuần này.\n\n*Đáp án: (1) a: kinh tế, tiêu dùng; b: nuôi dưỡng, giáo dục; c: tâm sinh lý, tình cảm; d: tái sản xuất ra con người. (2) Từ đủ 20 tuổi; từ đủ 18 tuổi. (3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Luật Hôn nhân và gia đình đang áp dụng năm 2026, Thư viện Pháp luật](https://thuvienphapluat.vn/hoi-dap-phap-luat/luat-hon-nhan-gia-dinh-moi-nhat-2023-138008872.html).\n- [Khảo sát mức sống dân cư 2025, thông cáo báo chí ngày 3/7/2026, Cục Thống kê](https://www.nso.gov.vn/wp-content/uploads/2026/07/Thong-cao-bao-chi-ksms2025.pdf).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i06_fc",
      "moduleId": "cns_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Bài 6: Gia đình (8 thẻ)",
      "summary": "Khái niệm, chức năng, cơ sở và biến đổi của gia đình.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "cns_fc06_1",
            "front": "Ba quan hệ tạo nên gia đình",
            "back": "Hôn nhân, huyết thống, nuôi dưỡng"
          },
          {
            "id": "cns_fc06_2",
            "front": "Ba vị trí của gia đình trong xã hội",
            "back": "Tế bào của xã hội; tổ ấm; cầu nối giữa cá nhân và xã hội"
          },
          {
            "id": "cns_fc06_3",
            "front": "Chức năng đặc thù của gia đình",
            "back": "Tái sản xuất ra con người"
          },
          {
            "id": "cns_fc06_4",
            "front": "Bốn cơ sở xây dựng gia đình",
            "back": "Kinh tế - xã hội; chính trị - xã hội; văn hóa; chế độ hôn nhân tiến bộ"
          },
          {
            "id": "cns_fc06_5",
            "front": "Ba nội dung của hôn nhân tiến bộ",
            "back": "Tự nguyện; một vợ một chồng, bình đẳng; bảo đảm về pháp lý"
          },
          {
            "id": "cns_fc06_6",
            "front": "Tuổi kết hôn tối thiểu ở Việt Nam",
            "back": "Nam từ đủ 20, nữ từ đủ 18"
          },
          {
            "id": "cns_fc06_7",
            "front": "Quy mô hộ bình quân năm 2025",
            "back": "3,5 người"
          },
          {
            "id": "cns_fc06_8",
            "front": "Kế thừa, tiếp thu, bỏ",
            "back": "Hiếu thảo, thủy chung; bình đẳng, riêng tư; trọng nam khinh nữ"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i06_quiz",
      "moduleId": "cns_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Bài 6: Gia đình (8 câu • 10 phút)",
      "summary": "Kiểm tra khái niệm, chức năng, cơ sở và biến đổi của gia đình.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "cns_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Gia đình được hình thành chủ yếu trên cơ sở nào?",
            "options": [
              {
                "id": "a",
                "text": "Hợp đồng lao động"
              },
              {
                "id": "b",
                "text": "Cùng nơi cư trú"
              },
              {
                "id": "c",
                "text": "Hôn nhân, huyết thống, nuôi dưỡng"
              },
              {
                "id": "d",
                "text": "Cùng nghề nghiệp"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Bạn cùng phòng trọ sống chung nhưng không phải là gia đình.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "cns_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Chức năng nào là đặc thù, không cộng đồng nào thay thế được?",
            "options": [
              {
                "id": "a",
                "text": "Tái sản xuất ra con người"
              },
              {
                "id": "b",
                "text": "Tổ chức tiêu dùng"
              },
              {
                "id": "c",
                "text": "Giáo dục"
              },
              {
                "id": "d",
                "text": "Sản xuất hàng hóa"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giáo dục, tiêu dùng, sản xuất đều có tổ chức khác cùng tham gia.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "cns_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Theo luật hiện hành ở Việt Nam, tuổi kết hôn tối thiểu là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "Nam 18, nữ 18"
              },
              {
                "id": "b",
                "text": "Nam từ đủ 20, nữ từ đủ 18"
              },
              {
                "id": "c",
                "text": "Nam 18, nữ 16"
              },
              {
                "id": "d",
                "text": "Nam 22, nữ 20"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đây là quy định của Luật Hôn nhân và gia đình năm 2014.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "cns_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao cơ sở kinh tế quan trọng đối với bình đẳng vợ chồng?",
            "options": [
              {
                "id": "a",
                "text": "Vì ai nhiều tiền hơn thì có quyền hơn"
              },
              {
                "id": "b",
                "text": "Vì hôn nhân là hợp đồng mua bán"
              },
              {
                "id": "c",
                "text": "Vì pháp luật chỉ bảo vệ người có tài sản"
              },
              {
                "id": "d",
                "text": "Vì khi không lệ thuộc kinh tế, mỗi người mới tự do quyết định"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Lệ thuộc kinh tế là một nguồn gốc của sự thống trị trong gia đình.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "cns_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao đăng ký kết hôn được coi là một nội dung của hôn nhân tiến bộ?",
            "options": [
              {
                "id": "a",
                "text": "Vì để tổ chức tiệc cưới"
              },
              {
                "id": "b",
                "text": "Vì là phong tục lâu đời"
              },
              {
                "id": "c",
                "text": "Vì để cấm ly hôn"
              },
              {
                "id": "d",
                "text": "Vì xã hội thừa nhận và bảo vệ quyền lợi của hai bên và con cái"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Thủ tục pháp lý không làm mất tự do mà bảo vệ tự do.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "cns_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Hộ gia đình còn 3,5 người, internet phủ 93,3% hộ. Khái quát nào phù hợp với bài học?",
            "options": [
              {
                "id": "a",
                "text": "Gia đình sắp biến mất"
              },
              {
                "id": "b",
                "text": "Internet là nguyên nhân duy nhất làm gia đình nhỏ lại"
              },
              {
                "id": "c",
                "text": "Gia đình nhỏ lại và gắn với công nghệ, nên cách gắn kết cũng phải đổi"
              },
              {
                "id": "d",
                "text": "Quy mô nhỏ thì không cần chức năng giáo dục"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hai số liệu đi cùng nhau không có nghĩa là số này gây ra số kia.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "cns_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Mẹ bạn hay đọc tin nhắn của bạn vì lo lắng. Cách nói nào hiệu quả nhất?",
            "options": [
              {
                "id": "a",
                "text": "Chọn lúc bình tĩnh, nói cảm nhận của mình, hỏi mẹ lo điều gì và cùng thống nhất"
              },
              {
                "id": "b",
                "text": "Đặt mật khẩu và im lặng"
              },
              {
                "id": "c",
                "text": "Kể lỗi của mẹ với họ hàng"
              },
              {
                "id": "d",
                "text": "Đọc lại tin nhắn của mẹ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nói về cảm nhận và cùng tìm cách, không buộc tội. Vừa giữ hiếu kính vừa giữ riêng tư.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 6"
          },
          {
            "id": "cns_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nghe tiếng đánh đập thường xuyên ở nhà bên cạnh. Việc làm nào có trách nhiệm nhất?",
            "options": [
              {
                "id": "a",
                "text": "Coi là chuyện riêng của họ"
              },
              {
                "id": "b",
                "text": "Bảo đảm an toàn cho mình, báo công an hoặc chính quyền phường, xã"
              },
              {
                "id": "c",
                "text": "Quay video đăng lên mạng"
              },
              {
                "id": "d",
                "text": "Tự xông vào đánh lại"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bạo lực gia đình là vi phạm pháp luật, không phải chuyện riêng. Đăng video có thể làm nạn nhân tổn thương thêm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Bài 6"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_scisoc_075582",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "cns_i06_final_quiz",
      "moduleId": "cns_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Chủ nghĩa xã hội khoa học (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi thi trắc nghiệm cuối kỳ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "cns_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Ba bộ phận hợp thành chủ nghĩa Mác - Lênin là gì?",
            "options": [
              {
                "id": "a",
                "text": "Triết học, tôn giáo, nghệ thuật"
              },
              {
                "id": "b",
                "text": "Lịch sử, địa lý, pháp luật"
              },
              {
                "id": "c",
                "text": "Triết học, kinh tế chính trị, chủ nghĩa xã hội khoa học"
              },
              {
                "id": "d",
                "text": "Chính trị, quân sự, ngoại giao"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Môn học này là bộ phận thứ ba, hiểu theo nghĩa hẹp.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cns_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Phát kiến nào chỉ ra lực lượng xã hội thực hiện bước chuyển lên chủ nghĩa xã hội?",
            "options": [
              {
                "id": "a",
                "text": "Học thuyết về sứ mệnh lịch sử của giai cấp công nhân"
              },
              {
                "id": "b",
                "text": "Học thuyết tế bào"
              },
              {
                "id": "c",
                "text": "Định luật bảo toàn năng lượng"
              },
              {
                "id": "d",
                "text": "Học thuyết giá trị thặng dư"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giá trị thặng dư giải thích sự bóc lột; phát kiến thứ ba chỉ ra ai thay đổi nó.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cns_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "NEP, Đổi mới và các lần sửa đổi khác cho phép khái quát điều gì về học thuyết?",
            "options": [
              {
                "id": "a",
                "text": "Học thuyết không bao giờ thay đổi"
              },
              {
                "id": "b",
                "text": "Học thuyết cần được bổ sung bằng thực tiễn, giữ mục tiêu và đổi cách làm"
              },
              {
                "id": "c",
                "text": "Mỗi nước phải làm giống hệt nhau"
              },
              {
                "id": "d",
                "text": "Thực tiễn không có vai trò"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đây là tinh thần không giáo điều ở Bài 1.2.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cns_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Một công nhân tạo ra 600.000 đồng giá trị mới mỗi ngày, tiền công 300.000 đồng. Tỷ suất giá trị thặng dư là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "Năm mươi phần trăm"
              },
              {
                "id": "b",
                "text": "Hai trăm phần trăm"
              },
              {
                "id": "c",
                "text": "Ba mươi phần trăm"
              },
              {
                "id": "d",
                "text": "Một trăm phần trăm"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Giá trị thặng dư 300.000 chia tiền công 300.000 bằng 100%.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cns_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Đâu là điều kiện khách quan của sứ mệnh lịch sử của giai cấp công nhân?",
            "options": [
              {
                "id": "a",
                "text": "Sự lãnh đạo của Đảng Cộng sản"
              },
              {
                "id": "b",
                "text": "Liên minh với nông dân"
              },
              {
                "id": "c",
                "text": "Trình độ giác ngộ của công nhân"
              },
              {
                "id": "d",
                "text": "Địa vị gắn với nền sản xuất công nghiệp hiện đại"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Ba ý còn lại là nhân tố chủ quan.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cns_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Tỉnh bạn muốn thu hút nhà máy. Ý kiến nào phản ánh đúng việc xây dựng giai cấp công nhân hiện nay?",
            "options": [
              {
                "id": "a",
                "text": "Lương càng thấp càng dễ thu hút, nên giữ lương thấp"
              },
              {
                "id": "b",
                "text": "Chỉ cần đất rẻ"
              },
              {
                "id": "c",
                "text": "Đi cùng nhà máy phải có đào tạo nghề, nhà ở, trường học, y tế cho công nhân"
              },
              {
                "id": "d",
                "text": "Để doanh nghiệp tự lo, không cần quy hoạch"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Phương hướng gồm cả nâng trình độ lẫn chăm lo đời sống.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cns_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Nguyên tắc phân phối ở giai đoạn đầu của xã hội cộng sản chủ nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Theo lao động"
              },
              {
                "id": "b",
                "text": "Theo nhu cầu"
              },
              {
                "id": "c",
                "text": "Chia đều cho mọi người"
              },
              {
                "id": "d",
                "text": "Theo dòng họ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Theo nhu cầu là nguyên tắc của giai đoạn cao.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cns_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Quá độ gián tiếp lên chủ nghĩa xã hội là gì?",
            "options": [
              {
                "id": "a",
                "text": "Từ nước tư bản phát triển nhất"
              },
              {
                "id": "b",
                "text": "Từ nước chưa trải qua chủ nghĩa tư bản phát triển"
              },
              {
                "id": "c",
                "text": "Quá độ nhờ nước khác làm thay"
              },
              {
                "id": "d",
                "text": "Quá độ không cần Đảng lãnh đạo"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Việt Nam thuộc hình thức này.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cns_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao Việt Nam kế thừa thương mại điện tử và thị trường vốn mà vẫn nói bỏ qua chế độ tư bản chủ nghĩa?",
            "options": [
              {
                "id": "a",
                "text": "Vì hai điều này do Việt Nam phát minh"
              },
              {
                "id": "b",
                "text": "Vì chúng chỉ là tạm thời và sẽ bị cấm"
              },
              {
                "id": "c",
                "text": "Vì đó là thành tựu chung của nhân loại; chỉ bỏ qua vị trí thống trị của quan hệ tư bản"
              },
              {
                "id": "d",
                "text": "Vì cách nói đó không có ý nghĩa"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Cần phân biệt công cụ, thành tựu với quan hệ thống trị.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cns_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Bạn trình bày ý kiến nhóm trước cuộc họp tổ dân phố, có nhiều người lớn tuổi. Cách nào hiệu quả nhất?",
            "options": [
              {
                "id": "a",
                "text": "Đọc nguyên văn giáo trình"
              },
              {
                "id": "b",
                "text": "Chỉ gửi đường dẫn vào nhóm chat"
              },
              {
                "id": "c",
                "text": "Nói nhanh để không ai kịp phản đối"
              },
              {
                "id": "d",
                "text": "Nói ngắn, dùng ví dụ trong khu phố, phát tờ giấy chữ to và dành thời gian hỏi đáp"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Phương thức giao tiếp phải hợp với người nghe.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cns_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Vai trò của nhà nước đối với dân chủ xã hội chủ nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Là công cụ quan trọng để thực thi quyền làm chủ của nhân dân"
              },
              {
                "id": "b",
                "text": "Thay nhân dân quyết định mọi việc"
              },
              {
                "id": "c",
                "text": "Không có quan hệ gì"
              },
              {
                "id": "d",
                "text": "Là mục tiêu cuối cùng của xã hội"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dân chủ là cơ sở, nhà nước là công cụ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cns_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Phường bạn lấy ý kiến về một dự án trên trang thông tin. Bạn không đồng ý với dự án. Việc nào thể hiện trách nhiệm công dân?",
            "options": [
              {
                "id": "a",
                "text": "Im lặng rồi phàn nàn sau khi làm xong"
              },
              {
                "id": "b",
                "text": "Gửi góp ý có lý lẽ, số liệu, đúng hạn và theo dõi phản hồi"
              },
              {
                "id": "c",
                "text": "Lập tài khoản giả để tăng số phiếu phản đối"
              },
              {
                "id": "d",
                "text": "Lan tin chưa kiểm chứng về dự án"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Dân biết, dân bàn, dân giám sát cần sự tham gia trung thực và đúng luật.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cns_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nói cơ cấu xã hội - giai cấp biến đổi gắn với cơ cấu kinh tế?",
            "options": [
              {
                "id": "a",
                "text": "Vì nhà nước đặt tên giai cấp"
              },
              {
                "id": "b",
                "text": "Vì thay đổi ngành nghề và thành phần kinh tế kéo theo thay đổi vị trí của các nhóm người"
              },
              {
                "id": "c",
                "text": "Vì giai cấp chỉ là cách gọi"
              },
              {
                "id": "d",
                "text": "Vì dân số tăng đều"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ví dụ: lao động chuyển từ nông nghiệp sang công nghiệp và dịch vụ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cns_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Một hợp tác xã muốn liên kết với trường đại học của bạn. Đề xuất nào thể hiện đủ ba nội dung liên minh?",
            "options": [
              {
                "id": "a",
                "text": "Trường tài trợ tiền một lần"
              },
              {
                "id": "b",
                "text": "Sinh viên đến chụp ảnh rồi về"
              },
              {
                "id": "c",
                "text": "Hợp đồng chia lợi ích, tuân thủ pháp luật và chủ trương chung, kèm lớp kỹ năng cho nông dân"
              },
              {
                "id": "d",
                "text": "Hợp tác xã làm theo mọi yêu cầu của trường"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Kinh tế, chính trị, văn hóa - xã hội cùng có mặt.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cns_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Dấu hiệu nào quan trọng để phân biệt các tộc người với nhau?",
            "options": [
              {
                "id": "a",
                "text": "Cùng thu nhập"
              },
              {
                "id": "b",
                "text": "Cùng tôn giáo"
              },
              {
                "id": "c",
                "text": "Cùng nghề nghiệp"
              },
              {
                "id": "d",
                "text": "Ý thức tự giác tộc người"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Một tộc người có thể theo nhiều tôn giáo và làm nhiều nghề.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cns_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "So sánh ba nội dung Cương lĩnh dân tộc của Lênin với bốn nguyên tắc chính sách dân tộc của Việt Nam. Điểm chung cốt lõi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Bình đẳng đi cùng đoàn kết"
              },
              {
                "id": "b",
                "text": "Dân tộc đông quyết định"
              },
              {
                "id": "c",
                "text": "Mỗi dân tộc sống tách biệt"
              },
              {
                "id": "d",
                "text": "Chỉ quan tâm kinh tế"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bình đẳng là điều kiện, đoàn kết là sức mạnh.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cns_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Nguyên tắc nào giúp phân biệt người có đạo sống tốt đời, đẹp đạo với kẻ lợi dụng tôn giáo?",
            "options": [
              {
                "id": "a",
                "text": "Phân biệt mặt tư tưởng với mặt chính trị"
              },
              {
                "id": "b",
                "text": "Coi mọi tôn giáo là mê tín"
              },
              {
                "id": "c",
                "text": "Bỏ qua mọi hành vi vì là chuyện tâm linh"
              },
              {
                "id": "d",
                "text": "Chỉ xét theo số lượng tín đồ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Niềm tin được tôn trọng; hành vi vi phạm pháp luật bị xử lý theo luật.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cns_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Chức năng nào của gia đình được thực hiện suốt đời và hình thành nhân cách?",
            "options": [
              {
                "id": "a",
                "text": "Tái sản xuất ra con người"
              },
              {
                "id": "b",
                "text": "Nuôi dưỡng, giáo dục"
              },
              {
                "id": "c",
                "text": "Tổ chức tiêu dùng"
              },
              {
                "id": "d",
                "text": "Sản xuất hàng hóa"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Cha mẹ dạy con, và khi lớn lên con cũng ảnh hưởng lại cha mẹ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cns_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Hai anh em cãi nhau về việc ai chăm bà. Bạn giúp họ nói chuyện thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Đứng về phía người lớn tuổi hơn"
              },
              {
                "id": "b",
                "text": "Bảo họ thuê người rồi thôi bàn"
              },
              {
                "id": "c",
                "text": "Mời từng người nêu khả năng, hỏi ý bà, rồi lập lịch chia việc có thể đổi"
              },
              {
                "id": "d",
                "text": "Kể chuyện này lên mạng xin ý kiến"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lắng nghe đủ các bên, kể cả người được chăm sóc.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "cns_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Bạn viết tiểu luận và thấy AI đưa ra một câu trích của Lênin không có nguồn. Việc nào đúng nhất?",
            "options": [
              {
                "id": "a",
                "text": "Dùng luôn vì nghe hợp lý"
              },
              {
                "id": "b",
                "text": "Ghi nguồn là giáo trình cho an toàn"
              },
              {
                "id": "c",
                "text": "Đổi vài chữ rồi coi như của mình"
              },
              {
                "id": "d",
                "text": "Tìm bản gốc; không tìm được thì không đặt trong ngoặc kép và ghi rõ phần có AI hỗ trợ"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Trung thực học thuật là một phần của trách nhiệm xã hội.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 5
    }
  ],
  "announcements": [
    {
      "id": "cns_ann_welcome",
      "classId": "public_lms_scisoc_075582",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Chủ nghĩa xã hội khoa học (075582)!",
      "content": "Khóa học có 6 bài trong 6 tuần, bám theo đề cương 075582. Hãy đọc bài hướng dẫn học, rồi vào Bài 1 và viết câu trả lời của bạn cho câu hỏi đầu bài trước khi xem video. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-26T12:00:00Z"
    }
  ]
}
CNS_SEED_JSON;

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
