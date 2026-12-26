<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Anh văn cấp độ 5 (078169)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/englishLevel5LmsSeed.ts (8 modules, 43 published items).
 */

function ensureEnglishLevel5FreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_english_078169';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['enf_i07_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'ENF_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_english_078169",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "078169",
    "title": "Anh văn cấp độ 5 (078169) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 078169 (3 tín chỉ, 8 tuần), trình độ B1+ hướng tới B2. Gồm 21 bài giảng ngắn, 21 video, 68 flashcard, 104 câu trắc nghiệm và 3 bài tập. Nối tiếp Anh văn cấp độ 4, nội dung đi từ giao tiếp, kể chuyện, con người, nơi ở, tiền bạc và mua sắm đến công việc và học tập, rồi kết thúc bằng dự án gọi vốn cho một ý tưởng nhỏ và kỹ năng suy luận trong bài thi TOEIC. Phần giải thích có ba thứ tiếng, phần tiếng Anh cần học giữ nguyên.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "ENGL05",
    "coverTheme": "ocean-indigo",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "90 giờ có hướng dẫn + 60 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1): Vận dụng các cấu trúc ngữ pháp, từ vựng và cách diễn đạt thuộc các chủ đề từ cụ thể đến trừu tượng ở trình độ B2 theo CEFR.",
        "CLO2 (K1): Trình bày ý kiến cá nhân một cách mạch lạc và có lập luận thông qua việc tạo lập bài nói và bài viết về các vấn đề liên quan.",
        "CLO3 (K1): So sánh các cách thức giao tiếp tiếng Anh trong các tình huống khác nhau và áp dụng phù hợp vào dự án.",
        "CLO4 (S1): Vận dụng kiến thức đã học vào các tình huống giao tiếp mô phỏng và thực tế bằng tiếng Anh.",
        "CLO5 (S1): Thực hành làm việc nhóm hiệu quả.",
        "CLO6 (S1): Xây dựng khả năng lên ý tưởng, thiết kế và trình bày bài thuyết trình một cách hiệu quả để phát triển kỹ năng thuyết trình trong dự án.",
        "CLO7 (A2): Tuân thủ nội quy và quy định của nhà trường và giảng viên đưa ra.",
        "CLO8 (A2): Tiếp nhận ý thức về bối cảnh nghề nghiệp để áp dụng vào dự án qua việc giao tiếp tiếng Anh ở các lĩnh vực liên quan.",
        "CLO9 (A2): Thể hiện ý thức học tập suốt đời."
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
          "week": "Tuần 1 (17g)",
          "topic": "Unit 1",
          "activity": "Bài 1.1 đến 1.3, flashcard và Quiz Unit 1. Bắt đầu hồ sơ bốn kỹ năng và sổ lỗi."
        },
        {
          "week": "Tuần 2 (25g)",
          "topic": "Unit 2, giới thiệu dự án",
          "activity": "Bài 2.1 đến 2.3 và Quiz Unit 2. Lập nhóm, học cách dùng AI đúng mức, chọn nhóm khách hàng có thật."
        },
        {
          "week": "Tuần 3 (25g)",
          "topic": "Unit 3, kiểm tra giữa kỳ",
          "activity": "Bài 3.1 đến 3.3, Quiz Unit 3 và bài luyện giữa kỳ (20%). Phỏng vấn khách hàng, báo cáo dự án và lập bảng theo dõi."
        },
        {
          "week": "Tuần 4 (17g)",
          "topic": "Unit 4",
          "activity": "Bài 4.1 đến 4.3 và Quiz Unit 4. Làm bản mẫu và tính chi phí."
        },
        {
          "week": "Tuần 5 (25g)",
          "topic": "Unit 5 và đầu Unit 6, góp ý bản mẫu",
          "activity": "Bài 5.1 đến 5.3, Quiz Unit 5 và Bài 6.1. Tính điểm hòa vốn, nộp Bài tập 2."
        },
        {
          "week": "Tuần 6 (25g)",
          "topic": "Unit 6, ôn tập và tổng duyệt",
          "activity": "Bài 6.2, 6.3 và Quiz Unit 6. Nộp Bài tập 1, học Bài 7.1, 7.2 và tổng duyệt."
        },
        {
          "week": "Tuần 7 (16g)",
          "topic": "Thuyết trình sản phẩm",
          "activity": "Bài tập 3 (30%). Học Bài 7.3 và làm quiz của phần dự án."
        },
        {
          "week": "Tuần 8",
          "topic": "Thi cuối kỳ",
          "activity": "Làm đề tổng hợp 20 câu trước khi dự thi trắc nghiệm cuối kỳ (50%)."
        }
      ],
      "capstoneScenario": {
        "title": "Gọi vốn cho một ý tưởng kinh doanh nhỏ phục vụ một nhóm khách hàng có thật, bằng tiếng Anh",
        "description": "Nhóm chọn một nhóm khách hàng có thật, phỏng vấn họ, làm bản mẫu, tính điểm hòa vốn, đưa ra dự báo có điều kiện rồi thuyết phục người nghe hỗ trợ một bước nhỏ, tất cả bằng tiếng Anh B1+.",
        "deliverables": [
          "Hồ sơ bốn kỹ năng cá nhân và sổ lỗi (Tuần 1 đến 6)",
          "Bản mẫu, phỏng vấn, bảng tính tiền, bảng theo dõi của nhóm (Tuần 2 đến 5)",
          "Bài thuyết trình sản phẩm bằng tiếng Anh (Tuần 7, 30%)"
        ]
      },
      "resourcePortals": [
        {
          "name": "British Council LearnEnglish: Grammar B1-B2",
          "url": "https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2",
          "category": "Ngữ pháp"
        },
        {
          "name": "British Council: Present perfect simple and continuous",
          "url": "https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/present-perfect-simple-continuous",
          "category": "Ngữ pháp"
        },
        {
          "name": "British Council: Past perfect",
          "url": "https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/past-perfect",
          "category": "Ngữ pháp"
        },
        {
          "name": "British Council: Conditionals, zero, first and second",
          "url": "https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/conditionals-zero-first-second",
          "category": "Ngữ pháp"
        },
        {
          "name": "British Council: Writing B2",
          "url": "https://learnenglish.britishcouncil.org/free-resources/writing/b2",
          "category": "Viết"
        },
        {
          "name": "British Council: Speaking B1",
          "url": "https://learnenglish.britishcouncil.org/free-resources/speaking/b1",
          "category": "Nói"
        },
        {
          "name": "ETS: TOEIC Listening and Reading Test",
          "url": "https://www.ets.org/toeic/about/listening-reading.html",
          "category": "Bài thi"
        },
        {
          "name": "IIBC: TOEIC Listening & Reading format",
          "url": "https://www.iibc-global.org/english/toeic/test/lr/about/format.html",
          "category": "Bài thi"
        }
      ]
    },
    "createdAt": "2026-12-26T12:00:00Z",
    "updatedAt": "2026-12-26T12:00:00Z"
  },
  "modules": [
    {
      "id": "enf_m00",
      "classId": "public_lms_english_078169",
      "title": "Tổng quan & Định hướng học tập (078169)",
      "description": "Lộ trình 8 tuần (150 giờ), giáo trình, cách học mỗi ngày và cách đánh giá.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enf_m01",
      "classId": "public_lms_english_078169",
      "title": "Unit 1: Communication (Giao tiếp)",
      "description": "Tuần 1 • CLO1 đến CLO4 • Động từ trạng thái, đọc lướt, câu hỏi, say, tell, speak, talk và chuyện trò xã giao",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enf_m02",
      "classId": "public_lms_english_078169",
      "title": "Unit 2: Tell me a story (Kể tôi nghe một câu chuyện)",
      "description": "Tuần 2 • CLO1 đến CLO4 • Ba thì kể chuyện, -ed và -ing, cụm động từ, used to và usually, bài blog kể chuyện",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enf_m03",
      "classId": "public_lms_english_078169",
      "title": "Unit 3: People (Con người)",
      "description": "Tuần 3 • CLO1 đến CLO4 • Các dạng tương lai, tính cách, mệnh đề quan hệ, báo tin và bài luyện giữa kỳ",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enf_m04",
      "classId": "public_lms_english_078169",
      "title": "Unit 4: Places and homes (Nơi chốn và nhà ở)",
      "description": "Tuần 4 • CLO1 đến CLO4 • Từ chỉ lượng, danh từ ghép, so sánh có mức độ, mô tả nhà và e-mail thân mật",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enf_m05",
      "classId": "public_lms_english_078169",
      "title": "Unit 5: Money and shopping (Tiền bạc và mua sắm)",
      "description": "Tuần 5 • CLO1 đến CLO5, CLO7, CLO8 • Câu điều kiện, mệnh đề thời gian, dữ kiện và ý kiến, dự đoán, đổi trả hàng và bản mẫu dự án",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enf_m06",
      "classId": "public_lms_english_078169",
      "title": "Unit 6: Work and education (Công việc và học tập)",
      "description": "Tuần 5 và 6 • CLO1, CLO2, CLO4, CLO7 đến CLO9 • Kinh nghiệm làm việc, hiện tại hoàn thành đơn và tiếp diễn, thư xin việc và hồ sơ bốn kỹ năng",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enf_m07",
      "classId": "public_lms_english_078169",
      "title": "Dự án và luyện thi: Gọi vốn, TOEIC",
      "description": "Tuần 6 đến 8 • CLO1 đến CLO9 • Bài gọi vốn bảy phần, điểm hòa vốn, dự báo có điều kiện, suy luận trong TOEIC, đề tổng hợp",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i00_guide",
      "moduleId": "enf_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 8 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 078169, cách học mỗi buổi và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn trò chuyện được với người mới gặp, kể một câu chuyện có lớp lang, nói về tính cách, chỗ ở, tiền bạc và công việc, viết bài blog, e-mail thân mật và thư xin việc, và **trình bày một ý tưởng kinh doanh nhỏ bằng tiếng Anh**. Giáo trình ở mức **B1+**, còn chuẩn đầu ra trong đề cương hướng tới **B2** theo khung CEFR. Bạn nên học xong Anh văn cấp độ 4 trước, vì khóa này coi như bạn đã biết câu bị động, câu tường thuật và mệnh đề quan hệ cơ bản.\n\nKhóa học bám theo đề cương **Anh văn cấp độ 5 (078169)**, 3 tín chỉ, **150 giờ**: 90 giờ có hướng dẫn (trên lớp và trực tuyến) và 60 giờ tự học, trong 8 tuần.\n\n**Tài liệu theo đề cương:**\n\n- Graham Burton (2021), *Personal Best American B1+ Intermediate, Pack A*, Richmond. Đây là giáo trình chính, bạn cần có sách.\n- Darakwon TOEIC Research (2020), *TOEIC Icon: L/C Basic*.\n- Darakwon TOEIC Research (2019), *TOEIC Icon: R/C Basic*.\n- Lin Lougheed (2023), *600 Essential Words for the TOEIC*.\n\nBài giảng, ví dụ, bài đọc và câu hỏi trong khóa này do ban biên tập **tự soạn**, theo cùng chủ điểm và thứ tự với giáo trình, không chép từ sách. Đầu mỗi bài có ghi trang sách để bạn học song song.\n\n**Về ngôn ngữ:** phần giải thích có ba thứ tiếng. Phần tiếng Anh cần học (từ vựng, câu mẫu, bài đọc, lựa chọn trả lời) giữ nguyên bằng tiếng Anh ở cả ba bản. Khi đã quen, hãy thử chuyển giao diện sang tiếng Anh.\n\n## 2. Học mỗi buổi thế nào?\n\n1. **Đọc câu hỏi đầu bài** và thử trả lời trong một phút.\n2. **Xem video** một lần không phụ đề, rồi một lần có phụ đề tiếng Anh.\n3. **Đọc to** mọi câu ví dụ, ít nhất hai lần. Mắt đọc mà miệng không nói thì khó nói được khi cần.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n6. **Nói với một người thật** ít nhất một lần mỗi tuần: bạn cùng nhóm, giảng viên hoặc câu lạc bộ tiếng Anh.\n\n**Lịch 8 tuần:** tuần 1 học Unit 1; tuần 2 Unit 2; tuần 3 Unit 3, kiểm tra giữa kỳ; tuần 4 Unit 4; tuần 5 Unit 5 và đầu Unit 6; tuần 6 Unit 6 và ôn tập; tuần 7 thuyết trình sản phẩm; tuần 8 thi cuối kỳ. Dự án nhóm bắt đầu từ tuần 2.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Giữa kỳ, trắc nghiệm | 20% | Quiz từng unit và bài luyện giữa kỳ ở Unit 3 |\n| Thuyết trình nhóm | 30% | Bài tập 2 (chuẩn bị) và Bài tập 3 |\n| Cuối kỳ, trắc nghiệm | 50% | Đề tổng hợp cuối khóa để luyện, bài thi thật do nhà trường tổ chức |\n\nĐiểm tổng kết **trên hệ thống** gồm ba phần: quiz 50%, bài tập 30% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Đề cương yêu cầu dự **ít nhất 80%** số buổi và đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn nguyên tắc để tiến bộ nhanh\n\n- **Sai là bình thường.** Người nghe cần hiểu bạn, không chấm điểm bạn. Ghi lại lỗi và sửa từng lỗi một.\n- **Ít mà đều.** Hai mươi lăm phút mỗi ngày tốt hơn ba giờ vào Chủ nhật.\n- **Dùng AI như người hướng dẫn, không phải người làm thay.** Mỗi bài tập có ghi mức dùng AI được phép.\n- **Tôn trọng mọi người.** Đi học đúng giờ, nghe bạn nói hết câu, và không chê phát âm của ai.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i00_bc",
      "moduleId": "enf_m00",
      "itemType": "DOCUMENT",
      "title": "Ngữ pháp mở: British Council LearnEnglish B1-B2",
      "summary": "Trang ngữ pháp miễn phí bằng tiếng Anh, có giải thích ngắn và bài tập cho từng điểm.",
      "externalUrl": "https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2",
      "contentText": "Trang [British Council LearnEnglish: Grammar B1-B2](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2) có bài giải thích ngắn và bài tập cho từng điểm ngữ pháp của khóa này. Mỗi unit của khóa có đường dẫn đến đúng mục cần đọc. Hãy làm bài tập ở đó khi bạn sai cùng một lỗi hai lần trong quiz.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i00_ets",
      "moduleId": "enf_m00",
      "itemType": "DOCUMENT",
      "title": "Trang chính thức về bài thi TOEIC Listening và Reading",
      "summary": "Thông tin của ETS về cấu trúc và thời gian của bài thi, bằng tiếng Anh.",
      "externalUrl": "https://www.ets.org/toeic/about/listening-reading.html",
      "contentText": "Trang [TOEIC Listening and Reading Test](https://www.ets.org/toeic/about/listening-reading.html) của ETS, đơn vị xây dựng bài thi. Hãy đọc cùng Bài 7.3. Lệ phí, lịch thi và thể lệ tại Việt Nam có thể thay đổi, nên hãy hỏi đơn vị tổ chức thi hoặc giảng viên trước khi đăng ký.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i01_states",
      "moduleId": "enf_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: \"I'm thinking\" và \"I think\": một động từ, hai cách nhìn",
      "summary": "Từ vựng liên lạc, hiện tại đơn và tiếp diễn, động từ hành động và động từ trạng thái.",
      "externalUrl": "https://www.youtube.com/watch?v=4UsLG9_dd9w",
      "contentText": "> Câu hỏi của bài: **bạn hỏi ý kiến về chiếc điện thoại mới. Người thì đáp \"I think it's great\", người thì đáp \"I'm thinking about it.\" Ai đã có ý kiến rồi?**\n\nHọc xong bài này, bạn nói về cách bạn liên lạc hằng ngày và chọn đúng giữa thì đơn và thì tiếp diễn, kể cả với những động từ có hai nghĩa *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 1A, trang 4 và 5.*\n\n## 1. Cụm từ về liên lạc\n\n| Cụm từ | Nghĩa | Ví dụ |\n| :--- | :--- | :--- |\n| check your phone | xem điện thoại | I **check my phone** before I get up. |\n| get a notification | nhận thông báo | I **get** fifty **notifications** a day. |\n| leave a voicemail | để lại lời nhắn thoại | She didn't answer, so I **left a voicemail**. |\n| go viral | lan truyền rất nhanh | The video **went viral** overnight. |\n| share a post | chia sẻ bài viết | He **shares** every **post** about cats. |\n| lose signal, get cut off | mất sóng, bị ngắt | I'm on a train. We may **get cut off**. |\n| get back to someone | trả lời lại sau | I'll **get back to** you this afternoon. |\n\n## 2. Thì đơn hay thì tiếp diễn?\n\n| Dùng | Thì | Ví dụ |\n| :--- | :--- | :--- |\n| thói quen, sự thật | hiện tại đơn | I usually **text** my mother at lunch. |\n| ngay lúc này | hiện tại tiếp diễn | I can't talk. I**'m driving**. |\n| tạm thời, dạo này | hiện tại tiếp diễn | I**'m using** my brother's phone this week. |\n| đang thay đổi | hiện tại tiếp diễn | People **are writing** fewer e-mails. |\n| phàn nàn thói quen | always + -ing | He**'s always looking** at his phone! |\n\nDòng cuối là điểm mới ở cấp độ B1+: *He always looks at his phone* chỉ là nhận xét, còn *He's always looking at his phone* cho biết người nói **thấy khó chịu**.\n\n## 3. Động từ trạng thái và động từ hai mặt\n\n**Động từ trạng thái** (state verbs) nói về suy nghĩ, cảm xúc, sở hữu và giác quan. Chúng thường **không** dùng ở thì tiếp diễn: *know, understand, believe, agree, want, need, prefer, like, own, belong, seem, mean*.\n\nMột số động từ có hai nghĩa, một nghĩa là trạng thái và một nghĩa là hành động:\n\n| Động từ | Trạng thái | Hành động |\n| :--- | :--- | :--- |\n| think | I **think** it's a good app. (ý kiến) | I**'m thinking** about changing my number. (đang cân nhắc) |\n| have | She **has** two phones. (sở hữu) | She**'s having** lunch. (đang ăn) |\n| see | I **see** what you mean. (hiểu) | I**'m seeing** the doctor at 3. (có hẹn) |\n| look | You **look** tired. (trông có vẻ) | What **are** you **looking** at? (đang nhìn) |\n| taste, smell | The soup **tastes** salty. (có vị) | He**'s tasting** the soup. (đang nếm) |\n\nĐó là lời đáp cho câu hỏi đầu bài: người nói *I* **think** *it's great* đã có ý kiến. Người nói *I***'m thinking** *about it* thì còn đang cân nhắc, tức là chưa quyết.\n\n> [!EXAMPLE] Ví dụ 1: Một cuộc gọi chập chờn\n> **Hanh:** Hi, Oscar! **Are** you **working** today?\n> **Oscar:** Not really. I**'m sitting** on a train, and I**'m trying** to answer e-mails. I usually **drive**, but my car **needs** a new battery.\n> **Hanh:** I **see**. Listen, I**'m thinking** about leaving our group chat. I **get** a hundred **notifications** a day, and Nico **is always sending** pictures of his lunch!\n> **Oscar:** I **know** what you **mean**. But I **think** you should turn off the sound first. The chat **belongs** to all of us, and people **want** you there.\n> **Hanh:** Maybe you're right. **Do** you **have** time to… Oscar? Hello?\n> **Oscar:** Sorry, I**'m losing signal**. I'll **get back to** you in ten minutes.\n> **Phân tích:** need, mean, belong, want là trạng thái nên ở thì đơn. \"Is always sending\" cho thấy Hanh bực mình.\n\n> [!EXAMPLE] Ví dụ 2: Ba đoạn tin nhắn, ba lần chọn thì\n> *\"I'm having a great time in Hue!\"* → *have a time* là trải nghiệm đang diễn ra, dùng tiếp diễn được\n> *\"I have a cousin in Hue.\"* → quan hệ, là trạng thái\n> *\"This room smells strange. Why are you smelling the milk?\"* → căn phòng *có mùi* (trạng thái), còn bạn *đang ngửi* (hành động)\n> **Mẹo:** thử thay bằng *own, seem* hoặc *believe*. Nếu câu vẫn đúng nghĩa thì đó là trạng thái.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i01_skim",
      "moduleId": "enf_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Đọc lướt trong 60 giây, và hỏi cho đúng ý với say, tell, speak, talk",
      "summary": "Kỹ năng đọc lướt lấy ý chính, actually và in fact, bốn loại câu hỏi, say / tell / speak / talk.",
      "externalUrl": "https://www.youtube.com/watch?v=s_X_nVSCwVA",
      "contentText": "> Câu hỏi của bài: **\"Who told you?\" và \"Who did you tell?\" chỉ khác nhau một chữ did. Trong câu nào bạn là người biết tin trước?**\n\nHọc xong bài này, bạn nắm ý chính của một bài báo ngắn trong một phút, đặt câu hỏi tự nhiên và không còn lẫn bốn động từ \"nói\" *(CLO1, CLO3, CLO4)*.\n\n*Dùng cùng giáo trình, bài 1B và 1C, trang 6 đến 9.*\n\n## 1. Đọc lướt: đọc ít mà nắm được nhiều\n\nĐọc lướt (**skimming**) là đọc nhanh để biết bài nói về gì và người viết nghĩ gì. Bạn đọc **bốn chỗ**, bỏ qua phần còn lại:\n\n1. **Tiêu đề và hình:** chủ đề là gì?\n2. **Đoạn đầu tiên:** vì sao viết bài này?\n3. **Câu đầu mỗi đoạn:** mỗi đoạn thêm ý gì?\n4. **Đoạn cuối:** người viết kết luận thế nào?\n\nHai cụm từ báo hiệu ý thật của người viết là **actually** (thực ra, khác với điều bạn nghĩ) và **in fact** (thật vậy, thậm chí còn hơn thế). *I thought I'd be bored.* **Actually***, I loved it.* **In fact***, I'm going to do it again.*\n\n> [!EXAMPLE] Ví dụ 1: Đọc lướt bài này trong 60 giây\n> **My week with an old phone**\n> *\"Last month my smartphone fell into a pool. For seven days, I used my uncle's old phone. It makes calls. That's all.*\n> *The first two days were hard. I got lost twice, and I couldn't pay for my coffee.*\n> *By day four, something changed. I expected to feel lonely.* **Actually***, I talked to more people, because I had to ask for directions.* **In fact***, I made a new friend at a bus stop.*\n> *I have a smartphone again now. However, it stays in a drawer on Sundays, and I don't miss it.\"*\n> **Ý chính:** người viết khởi đầu khó khăn nhưng nhận ra bớt dùng điện thoại có lợi. Chỉ cần tiêu đề, câu đầu mỗi đoạn và đoạn cuối là đủ thấy.\n\n## 2. Bốn loại câu hỏi\n\n| Loại | Cấu trúc | Ví dụ |\n| :--- | :--- | :--- |\n| Yes / No | trợ động từ + chủ ngữ + động từ | **Do** you **trust** him? |\n| Hỏi tân ngữ | từ hỏi + trợ động từ + chủ ngữ | Who **did** you **tell**? |\n| Hỏi chủ ngữ | từ hỏi + động từ, **không** có do / did | Who **told** you? |\n| Giới từ ở cuối | từ hỏi … giới từ? | What are you talking **about**? |\n\nĐó là lời đáp cho câu hỏi đầu bài: *Who* **did you tell**? Ở câu này, *you* làm hành động kể, nên bạn biết tin trước. Ở *Who* **told** *you?*, một người khác biết trước rồi kể cho bạn.\n\n## 3. Say, tell, speak, talk\n\n| Động từ | Quy tắc | Cụm hay gặp |\n| :--- | :--- | :--- |\n| say | say something (**to** someone) | say hello, say sorry, say yes |\n| tell | tell **someone** (something) | tell the truth, tell a lie, tell a story, tell a joke |\n| speak | ngôn ngữ, trang trọng, một chiều | speak English, speak at a meeting, speak up |\n| talk | trò chuyện hai chiều | talk to a friend, talk about work |\n\n> [!EXAMPLE] Ví dụ 2: Phỏng vấn một người hay nói dối nhỏ\n> **Reporter:** **Do** you ever **tell** lies?\n> **Paula:** Everybody **does**! I **tell** small ones. For example, I **say** \"I love it\" when I get an ugly present.\n> **Reporter:** **Who gave** you the last ugly present?\n> **Paula:** My aunt. Please don't **tell her**!\n> **Reporter:** **What was** it **like**?\n> **Paula:** A yellow hat with a fish on it.\n> **Reporter:** And **who do** you always **tell the truth to**?\n> **Paula:** My sister. We **talk** every night, and she can always **tell** when I'm lying.\n> **Chú ý:** \"who gave\" không có did vì who là chủ ngữ. Ở câu cuối, \"can tell\" nghĩa là nhận ra.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo số liệu VNG công bố và Tuổi Trẻ dẫn lại (29/12/2025), trong quý 3 năm 2025 Zalo có **79,2 triệu** người dùng hằng tháng và mỗi ngày người dùng gửi khoảng **2,1 tỷ** tin nhắn. Hãy đọc hai con số bằng tiếng Anh: *seventy-nine point two million monthly users* và *about two point one billion messages a day*. Đây là số do chính công ty đưa ra, nên khi nhắc lại, hãy nói rõ: *The company* **says that**…\n> Nguồn: [Tuổi Trẻ News, 29/12/2025 (tiếng Anh)](https://news.tuoitre.vn/vietnams-80-million-user-messaging-giant-zalo-puts-spotlight-on-parent-vngs-business-103251229150347905.htm)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i01_smalltalk",
      "moduleId": "enf_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Chuyện trò với người lạ mà không bị im lặng giữa chừng",
      "summary": "Mở lời, trả lời có thêm thông tin, câu hỏi tiếp nối và kết thúc lịch sự.",
      "externalUrl": "https://www.youtube.com/watch?v=blUuMcKuzQE",
      "contentText": "> Câu hỏi của bài: **người đối diện hỏi \"Are you from around here?\", bạn đáp \"Yes.\" rồi hai bên im lặng. Ai làm cuộc trò chuyện dừng lại?**\n\nHọc xong bài này, bạn giữ một cuộc trò chuyện thân mật ít nhất ba phút với người mới gặp, rồi kết thúc mà không gượng *(CLO2, CLO3, CLO4)*.\n\n*Dùng cùng giáo trình, bài 1D, trang 10 và 11.*\n\n## 1. Bốn bước của một cuộc trò chuyện\n\n| Bước | Câu mẫu |\n| :--- | :--- |\n| 1. Mở lời bằng điều cả hai cùng thấy | It's really crowded tonight, isn't it? / Is this your first time here? |\n| 2. Trả lời và thêm một chi tiết | Yes, I am. I grew up **two streets away, near the river**. |\n| 3. Hỏi tiếp | Oh, really? **What's it like** living there? / How about you? |\n| 4. Kết thúc | It was great talking to you. I'd better get back to my friends. |\n\nĐó là lời đáp cho câu hỏi đầu bài: **người chỉ đáp \"Yes.\"** Câu hỏi là một lời mời. Hãy dùng quy tắc **1 + 1 + 1**: một câu trả lời, một chi tiết, một câu hỏi lại.\n\n## 2. Hỏi tiếp và phản ứng\n\n- **Bắt lấy một từ khóa:** nghe *I work on a boat*, hãy hỏi *On a* **boat***? What kind?*\n- **Hỏi mở thay vì hỏi có hay không:** *How did you get into that?* giúp người kia nói nhiều hơn *Do you like it?*\n- **Phản ứng ngắn:** *No way! / That sounds fun. / Oh, that's a pity.* Ngữ điệu lên xuống quan trọng hơn chọn từ.\n- **Đổi đề tài nhẹ nhàng:** *That reminds me… / Speaking of food, …*\n\n**Đề tài an toàn:** nơi đang đứng, thời tiết, đồ ăn, phim ảnh, sở thích, chuyến đi. **Đề tài nên tránh khi mới gặp:** lương, tuổi, cân nặng, tôn giáo, chính trị, chuyện có gia đình hay chưa. Ở Việt Nam, hỏi tuổi giúp chọn cách xưng hô, nhưng trong tiếng Anh chỉ có *you*, nên câu hỏi đó dễ làm người khác ngại.\n\n> [!EXAMPLE] Ví dụ 1: Ở một buổi hòa nhạc ngoài trời\n> **Stella:** This band is amazing, **isn't it**?\n> **Quan:** Yeah, they're great! I've followed them since high school. **Is this your first time** seeing them?\n> **Stella:** It is. **Actually**, I came by accident. My friend had an extra ticket.\n> **Quan:** Lucky you! **What kind of music** do you usually listen to?\n> **Stella:** Mostly jazz. I **play** the piano a little. **How about you?** Do you play anything?\n> **Quan:** The guitar, but badly. My neighbors **are always complaining**!\n> **Stella:** Ha! That sounds like my first year. **How long** have you played?\n> **Quan:** About a year. Oh, I think my friends **are looking** for me. **It was really nice talking to you.**\n> **Stella:** You too. Enjoy the show!\n> **Nhận xét:** mỗi lượt nói đều có một chi tiết hoặc một câu hỏi. Quan nêu lý do rồi mới chào.\n\n> [!EXAMPLE] Ví dụ 2: Cứu một cuộc trò chuyện sắp tắt\n> Yếu: *\"Do you like your job?\" \"Yes.\" \"Good.\"*\n> Tốt hơn: *\"What do you do?\" \"I'm a nurse. I work nights, so I'm always sleepy on Mondays!\" \"***Nights**? **How do** *you stay awake?\"*\n> **Luyện:** nói chuyện với bạn cùng lớp ba phút. Người thứ ba đếm số câu hỏi tiếp nối. Mục tiêu là năm câu mỗi người.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Tiếp diễn với động từ trạng thái:** *I'm not understanding this question* sai, phải là *I* **don't understand** *this question*.\n> **Say me, tell to me:** phải là *He* **told me** hoặc *He* **said to me**.\n> **Thêm did khi hỏi chủ ngữ:** *Who did call you?* sai, phải là *Who* **called** *you?*\n> **Actually không phải \"hiện tại\":** muốn nói hiện tại, hãy dùng *at the moment* hoặc *currently*.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chia động từ ở thì đơn hoặc tiếp diễn: *I ...... (not / know) her name. / Be quiet! They ...... (record) a podcast. / This phone ...... (belong) to my sister. / He ...... (always / borrow) my charger! It's annoying.*\n2. Điền say, tell, speak hoặc talk ở dạng đúng: *She ...... three languages. / Don't ...... anyone my secret. / What did he ...... ? / We need to ...... about the project.*\n3. Viết câu hỏi cho phần in đậm: **Minh** *broke the window. / Minh called* **his father**.\n4. Ghi âm một cuộc trò chuyện ba phút với bạn cùng lớp về một sở thích. Nghe lại và đếm số câu hỏi tiếp nối của bạn.\n\n*Đáp án: (1) don't know, are recording, belongs, is always borrowing. (2) speaks, tell, say, talk. (3) Who broke the window? Who did Minh call? (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Stative verbs](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/stative-verbs).\n- [British Council LearnEnglish: Keeping a conversation going](https://learnenglish.britishcouncil.org/free-resources/speaking/b1/keeping-conversation-going).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i01_fc",
      "moduleId": "enf_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 1: Communication (10 thẻ)",
      "summary": "Từ vựng liên lạc, hai thì hiện tại, câu hỏi, say / tell và chuyện trò.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enf_fc01_1",
            "front": "\"I think\" và \"I'm thinking about\" khác nhau thế nào?",
            "back": "đã có ý kiến / đang cân nhắc"
          },
          {
            "id": "enf_fc01_2",
            "front": "\"He's always calling me at midnight.\" Người nói cảm thấy thế nào?",
            "back": "Khó chịu. Always + -ing dùng để phàn nàn."
          },
          {
            "id": "enf_fc01_3",
            "front": "Bốn động từ trạng thái thường gặp",
            "back": "know, believe, need, belong"
          },
          {
            "id": "enf_fc01_4",
            "front": "Hỏi \"Ai gọi cho bạn?\"",
            "back": "Who called you?"
          },
          {
            "id": "enf_fc01_5",
            "front": "Hỏi \"Bạn đã gọi cho ai?\"",
            "back": "Who did you call?"
          },
          {
            "id": "enf_fc01_6",
            "front": "Sau động từ nào phải có người nghe: say hay tell?",
            "back": "tell (tell me, tell her)"
          },
          {
            "id": "enf_fc01_7",
            "front": "Ba cụm đi với tell",
            "back": "tell the truth, tell a lie, tell a story"
          },
          {
            "id": "enf_fc01_8",
            "front": "In fact dùng khi nào?",
            "back": "Khi muốn khẳng định và thêm một điều còn mạnh hơn"
          },
          {
            "id": "enf_fc01_9",
            "front": "Quy tắc 1 + 1 + 1 khi trò chuyện",
            "back": "Một câu trả lời, một chi tiết, một câu hỏi lại"
          },
          {
            "id": "enf_fc01_10",
            "front": "Một câu để kết thúc cuộc trò chuyện lịch sự",
            "back": "It was great talking to you."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i01_quiz",
      "moduleId": "enf_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 1: Communication (10 câu • 12 phút)",
      "summary": "Kiểm tra thì hiện tại, động từ trạng thái, câu hỏi, say / tell và chuyện trò.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enf_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I ...... what you mean, but I don't agree.",
            "options": [
              {
                "id": "a",
                "text": "am understanding"
              },
              {
                "id": "b",
                "text": "understanding"
              },
              {
                "id": "c",
                "text": "understand"
              },
              {
                "id": "d",
                "text": "am understand"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Understand là động từ trạng thái nên dùng thì đơn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "enf_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Can you ...... me your new address?",
            "options": [
              {
                "id": "a",
                "text": "tell"
              },
              {
                "id": "b",
                "text": "say"
              },
              {
                "id": "c",
                "text": "speak"
              },
              {
                "id": "d",
                "text": "talk"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Có người nghe me ngay sau động từ nên dùng tell.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "enf_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào cho thấy người nói đang khó chịu?",
            "options": [
              {
                "id": "a",
                "text": "She often sings in the shower."
              },
              {
                "id": "b",
                "text": "She's always singing when I'm trying to sleep!"
              },
              {
                "id": "c",
                "text": "She sings very well."
              },
              {
                "id": "d",
                "text": "She's singing in the school show tonight."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Always + -ing diễn tả thói quen gây khó chịu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "enf_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "Who did write this message?"
              },
              {
                "id": "b",
                "text": "Who does wrote this message?"
              },
              {
                "id": "c",
                "text": "Who write this message?"
              },
              {
                "id": "d",
                "text": "Who wrote this message?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Who là chủ ngữ nên không dùng did.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "enf_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Shh! The baby ...... , and I ...... to wake her up.",
            "options": [
              {
                "id": "a",
                "text": "sleeps / am not wanting"
              },
              {
                "id": "b",
                "text": "is sleeping / am not wanting"
              },
              {
                "id": "c",
                "text": "sleeps / don't want"
              },
              {
                "id": "d",
                "text": "is sleeping / don't want"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đang ngủ lúc này: is sleeping. Want là trạng thái: don't want.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "enf_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Khi đọc lướt, bạn nên đọc kỹ chỗ nào nhất?",
            "options": [
              {
                "id": "a",
                "text": "Mọi từ mới trong bài"
              },
              {
                "id": "b",
                "text": "Các con số ở giữa bài"
              },
              {
                "id": "c",
                "text": "Tiêu đề, câu đầu mỗi đoạn và đoạn cuối"
              },
              {
                "id": "d",
                "text": "Các ví dụ trong ngoặc"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đó là những chỗ thường chứa ý chính.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "enf_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: \"I heard the movie was boring.\" \"...... , it was really exciting. I saw it twice!\"",
            "options": [
              {
                "id": "a",
                "text": "Actually"
              },
              {
                "id": "b",
                "text": "In fact yes"
              },
              {
                "id": "c",
                "text": "At the moment"
              },
              {
                "id": "d",
                "text": "Also"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Người thứ hai nói khác với điều người kia nghĩ: actually.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "enf_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Một người mới gặp nói: \"I've just come back from Laos.\" Câu nào giữ được cuộc trò chuyện?",
            "options": [
              {
                "id": "a",
                "text": "OK."
              },
              {
                "id": "b",
                "text": "Oh, really? What was the best part of the trip?"
              },
              {
                "id": "c",
                "text": "I've never been there."
              },
              {
                "id": "d",
                "text": "How much money do you make?"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Có phản ứng và một câu hỏi mở về đúng điều người kia vừa nói.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "enf_q01_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"I used to answer work messages at dinner. Now I leave my phone in the kitchen after 7. My boss didn't notice. My children did.\" Người viết muốn nói điều gì?",
            "options": [
              {
                "id": "a",
                "text": "The boss was angry about the change."
              },
              {
                "id": "b",
                "text": "The children want new phones."
              },
              {
                "id": "c",
                "text": "The change mattered most to the family."
              },
              {
                "id": "d",
                "text": "The writer cooks dinner at 7."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Sếp không để ý, còn các con thì có: thay đổi có ý nghĩa với gia đình.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "enf_q01_10",
            "type": "SINGLE_CHOICE",
            "content": "Bạn đang cân nhắc đổi số điện thoại và chưa quyết. Bạn nhắn gì cho bạn bè?",
            "options": [
              {
                "id": "a",
                "text": "I think I have a new number."
              },
              {
                "id": "b",
                "text": "I change my number every week."
              },
              {
                "id": "c",
                "text": "I'm having a new number."
              },
              {
                "id": "d",
                "text": "I'm thinking about changing my number."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đang cân nhắc: I'm thinking about + -ing.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 1"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i02_narrative",
      "moduleId": "enf_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Kể một sự trùng hợp khó tin mà người nghe vẫn theo kịp",
      "summary": "Ba thì trong một câu chuyện, cách sắp thứ tự sự việc, tính từ đuôi -ed và -ing.",
      "externalUrl": "https://www.youtube.com/watch?v=nELxxIC0ftw",
      "contentText": "> Câu hỏi của bài: **\"When Lan got to the station, the train left.\" và \"When Lan got to the station, the train had left.\" Trong câu nào Lan vẫn còn kịp nhìn thấy đoàn tàu?**\n\nHọc xong bài này, bạn kể một câu chuyện có ba lớp: chuyện chính, bối cảnh và điều đã xảy ra trước đó, kèm cảm xúc đúng chỗ *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 2A, trang 12 và 13.*\n\n## 1. Ba thì, ba nhiệm vụ\n\n| Thì | Nhiệm vụ trong câu chuyện | Ví dụ |\n| :--- | :--- | :--- |\n| Quá khứ đơn | các sự việc chính, nối nhau | I **opened** the door and **saw** a dog. |\n| Quá khứ tiếp diễn | bối cảnh, việc đang diễn ra | It **was raining**, and people **were running**. |\n| Quá khứ hoàn thành | việc đã xảy ra **trước** thời điểm của câu chuyện | Someone **had left** the gate open. |\n\nĐó là lời đáp cho câu hỏi đầu bài: câu có *the train* **left**. Lan đến, rồi tàu chạy, nên Lan còn thấy. Với *the train* **had left**, tàu đã đi trước khi Lan đến.\n\n- **Kể theo đúng thứ tự thì không cần quá khứ hoàn thành:** *I* **ate** *dinner and* **went** *to bed.*\n- **Quay ngược thời gian thì cần:** *I went to bed hungry because I* **hadn't eaten** *dinner.*\n- **Phát âm:** *had* thường rút thành /d/ rất nhẹ: *she'd left, they'd met*. Hãy nghe phân từ phía sau để nhận ra.\n\n## 2. -ed cho người, -ing cho nguyên nhân\n\n| Cảm thấy | Gây ra cảm giác | Nghĩa |\n| :--- | :--- | :--- |\n| amazed | amazing | kinh ngạc |\n| confused | confusing | bối rối, khó hiểu |\n| disappointed | disappointing | thất vọng |\n| embarrassed | embarrassing | ngượng |\n| exhausted | exhausting | kiệt sức |\n| terrified | terrifying | khiếp sợ |\n\n**Kiểm tra nhanh:** *I'm* **bored** nghĩa là tôi thấy chán, còn *I'm* **boring** nghĩa là tôi làm người khác chán.\n\n> [!EXAMPLE] Ví dụ 1: Chiếc nhẫn trong khu vườn\n> *\"In 2009, my grandmother* **was working** *in her garden when she* **noticed** *that her ring was gone. She* **had worn** *it for forty years. We* **looked** *everywhere, but we* **didn't find** *it. She was so* **disappointed**.\n> *Ten years later, my cousin* **was digging** *in the same garden. He* **pulled up** *a carrot, and he* **couldn't** *believe his eyes. The carrot* **had grown** *right through the ring!*\n> *My grandmother* **had moved** *to an apartment by then, so he* **drove** *two hours to give it back. When she* **saw** *it, she* **started** *to cry. It was the most* **amazing** *carrot in the world.\"*\n> **Phân tích:** ba lần dùng quá khứ hoàn thành đều là việc xảy ra trước: đã đeo bốn mươi năm, củ cà rốt đã mọc xuyên qua, bà đã chuyển nhà. Câu chuyện do ban biên tập tự viết.\n\n> [!EXAMPLE] Ví dụ 2: Phản ứng khi nghe chuyện lạ\n> **Dat:** You won't believe this. I **was waiting** for a taxi in Singapore, and a woman **asked** me for directions. She **was** my old piano teacher!\n> **Claire:** **What a coincidence!** **Had** you **kept** in touch?\n> **Dat:** No! I **hadn't seen** her since I was ten. And the **embarrassing** part is that I **didn't recognize** her at first.\n> **Claire:** Did she recognize you?\n> **Dat:** Yes! She said, \"You still **haven't learned** to stand up straight!\"\n> **Luyện:** kể một sự trùng hợp có thật bằng năm câu, trong đó có ít nhất một câu dùng had + phân từ và một tính từ -ed hoặc -ing.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i02_luck",
      "moduleId": "enf_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: May mắn hay nỗ lực? Nghe lấy ý chính và kể về một thay đổi lớn",
      "summary": "Nghe ý chính, cụm động từ, used to cho quá khứ và usually cho hiện tại.",
      "externalUrl": "https://www.youtube.com/watch?v=KLvE89h97Q0",
      "contentText": "> Câu hỏi của bài: **một người nói rất nhiều ví dụ về may mắn, rồi kết bằng \"But none of that works if you stay at home.\" Ý chính là may mắn, hay là điều gì khác?**\n\nHọc xong bài này, bạn bắt được ý chính của một đoạn nói dài mà không cần hiểu mọi từ, và so sánh thói quen cũ với thói quen mới *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 2B và 2C, trang 14 đến 17.*\n\n## 1. Nghe lấy ý chính\n\n1. **Trước khi nghe:** đọc tiêu đề, đoán ba từ sẽ xuất hiện.\n2. **Nghe lần một:** chỉ ghi từ được **nhấn mạnh** và từ được **lặp lại**. Không dừng lại ở từ lạ.\n3. **Chờ câu chốt:** ý chính thường nằm sau *so, but, the point is, what I mean is* hoặc ở câu cuối.\n4. **Tóm tắt một câu** rồi nghe lại để kiểm tra.\n\nĐó là lời đáp cho câu hỏi đầu bài: ý chính là **phải hành động**. Các ví dụ về may mắn chỉ là phần dẫn, còn câu sau *but* mới là điều người nói muốn bạn nhớ.\n\n## 2. Cụm động từ khi kể chuyện đổi đời\n\n| Cụm động từ | Nghĩa | Ví dụ |\n| :--- | :--- | :--- |\n| give up | từ bỏ | He **gave up** sugar. |\n| take up | bắt đầu một sở thích | She **took up** boxing at 50. |\n| turn down | từ chối | I **turned down** the job. |\n| set up | thành lập | They **set up** a small company. |\n| end up | rốt cuộc | We **ended up** in Da Lat. |\n| go through | trải qua giai đoạn khó | They **went through** a difficult year. |\n| work out | có kết quả tốt; tập thể dục | In the end, everything **worked out**. |\n\n**Vị trí của tân ngữ:** với cụm tách được, đại từ phải đứng **giữa**: *I turned* **it** *down*, không nói *I turned down it*. Danh từ thì đứng ở đâu cũng được: *turned* **the job** *down* hoặc *turned down* **the job**.\n\n## 3. Used to và usually\n\n| Thời gian | Thói quen | Tình trạng |\n| :--- | :--- | :--- |\n| Trước đây, nay đã hết | I **used to work** on Saturdays. | I **used to have** long hair. |\n| Bây giờ | I **usually work** from home. | I **have** short hair now. |\n\nỞ cấp độ 4 bạn đã học *used to*. Điểm mới ở đây là **ghép hai vế** thành một câu so sánh: *I* **used to** *drive everywhere, but now I* **usually** *walk*. Đừng nói *I use to walk now*: tiếng Anh không có *use to* cho hiện tại.\n\n> [!EXAMPLE] Ví dụ 1: Từ nhân viên ngân hàng đến người nuôi ong\n> *\"People say that I'm lucky. I live on a hill, and I* **usually** *start work after sunrise. But I* **used to get up** *at five, and I* **used to answer** *e-mails at midnight.*\n> *In 2016, I* **went through** *a bad time. I got sick, and I had to stay in bed for a month. My neighbor* **gave** *me a jar of honey and a book about bees. I* **took up** *beekeeping as a hobby, and I* **ended up** *with sixty hives.*\n> *Was it luck? Well, I* **turned down** *a better job to do this, and I nearly* **gave up** *twice. So the point is, luck opened the door, but I had to walk through it.\"*\n> **Ý chính:** may mắn cho cơ hội, còn kết quả đến từ lựa chọn và nỗ lực. Dấu hiệu nằm ở *So the point is*.\n\n> [!EXAMPLE] Ví dụ 2: Phỏng vấn nhanh về thay đổi\n> **Vinh:** What's the biggest change in your life?\n> **Elsa:** Moving to a small town. I **used to live** next to a highway, and I **didn't use to know** any of my neighbors.\n> **Vinh:** And now?\n> **Elsa:** Now I **usually have** coffee with them on Fridays. I **don't usually lock** my door!\n> **Vinh:** Do you ever miss the city?\n> **Elsa:** Sometimes. I miss the food. I **used to order** noodles at 2 a.m. Here, everything closes at eight.\n> **Luyện:** hỏi một người lớn tuổi về ba thói quen thời trẻ. Viết lại bằng *used to* và *but now … usually*.\n\n> [!TIP] Góc nhìn Việt Nam\n> Người Việt đọc bao nhiêu cuốn sách mỗi năm? Trả lời Sài Gòn Giải Phóng (20/4/2026), lãnh đạo Cục Xuất bản, In và Phát hành cho biết mỗi năm có khoảng **50.000** đầu sách mới, nhưng **chưa có dữ liệu thật sự chính xác** về số sách đọc trên đầu người. Đây là bài học hay khi kể chuyện thay đổi: nếu không có số liệu, hãy kể điều bạn thấy. *My family* **used to** *buy a newspaper every morning. Now we* **usually** *read the news on our phones.* Đừng viết *Vietnamese people read X books a year* khi không có nguồn.\n> Nguồn: [SGGP News, 20/4/2026 (tiếng Anh)](https://en.sggp.org.vn/reading-culture-in-transition-post125604.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i02_blogstory",
      "moduleId": "enf_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Viết một bài blog kể chuyện mà người ta đọc đến dòng cuối",
      "summary": "Bố cục năm phần, từ nối thời gian, chi tiết giác quan và lời thoại.",
      "externalUrl": "https://www.youtube.com/watch?v=IqJlqzEfyKo",
      "contentText": "> Câu hỏi của bài: **bài thứ nhất mở đầu \"Last year I went on a trip and it was very interesting.\" Bài thứ hai mở đầu \"The boat was already sinking when I remembered that I couldn't swim.\" Bạn đọc tiếp bài nào, và vì sao?**\n\nHọc xong bài này, bạn viết một bài blog 140 đến 170 từ về một sự kiện đáng nhớ, có mở bài lôi cuốn, thứ tự rõ và một câu kết có ý nghĩa *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 2D và phần ôn tập, trang 18 đến 21.*\n\n## 1. Năm phần của câu chuyện\n\n| Phần | Nhiệm vụ | Câu mẫu |\n| :--- | :--- | :--- |\n| 1. Móc câu | ném người đọc vào giữa sự việc | The boat was already sinking when… |\n| 2. Bối cảnh | ai, ở đâu, khi nào | It was the summer of 2019. We were staying… |\n| 3. Rắc rối | điều bất ngờ | All of a sudden, … / To make things worse, … |\n| 4. Bước ngoặt | điều làm thay đổi kết quả | Just then, … / Luckily, … |\n| 5. Kết | điều bạn học được | Looking back, … / Since that day, … |\n\nĐó là lời đáp cho câu hỏi đầu bài: bài thứ hai. Câu mở đầu đặt ra **hai câu hỏi** trong đầu người đọc (vì sao thuyền chìm, rồi người đó ra sao), còn bài thứ nhất chỉ tuyên bố là *interesting* mà không cho thấy gì.\n\n## 2. Từ nối thời gian\n\n| Từ nối | Theo sau | Ví dụ |\n| :--- | :--- | :--- |\n| while | mệnh đề, thường tiếp diễn | **While** we were waiting, it got dark. |\n| during | danh từ | Nobody spoke **during** the storm. |\n| as soon as | mệnh đề | **As soon as** I saw him, I laughed. |\n| by the time | mệnh đề, việc kia dùng had | **By the time** help came, we **had made** a fire. |\n| until | mệnh đề hoặc danh từ | We sang **until** the sun came up. |\n| eventually | đứng một mình | **Eventually**, we found the road. |\n\n## 3. Cho thấy, đừng chỉ nói\n\n- **Thay tính từ chung bằng chi tiết:** thay vì *I was scared*, viết *My hands were shaking, and I couldn't find my voice.*\n- **Dùng ít nhất hai giác quan:** âm thanh, mùi, cảm giác trên da, không chỉ hình ảnh.\n- **Thêm một câu thoại ngắn:** *\"Don't move,\" she whispered.* Lời thoại làm chậm câu chuyện đúng lúc hồi hộp.\n- **Bỏ chi tiết không phục vụ câu chuyện:** giờ ăn sáng hay tên khách sạn thường không cần.\n\n> [!EXAMPLE] Ví dụ 1: Bài blog mẫu\n> **The night we slept in a library**\n> *\"The lights went out, and then we heard the door lock.*\n> *It was the last week of my first year at college. My friend Huyen and I* **were studying** *on the top floor of the library. We* **had** *both* **put on** *headphones, so we* **didn't hear** *the closing bell.*\n> **By the time** *we ran downstairs, everybody* **had gone** *home.* **To make things worse***, my phone* **was** *dead, and Huyen's* **had fallen** *into her soup that morning.*\n> **At first***, we were terrified. Every old shelf seemed to make a noise.* **Just then***, Huyen started to laugh. \"We have ten thousand books,\" she said, \"and no exam until Monday!\"*\n> *We read ghost stories by the light of the street* **until** *three.* **As soon as** *the guard opened the door at six, he screamed louder than we did.*\n> **Looking back***, I don't remember anything from that exam. But I remember every page we read that night.\"*\n> **Nhận xét:** khoảng 150 từ. Mở bài bằng âm thanh, có hai việc dùng had, một câu thoại và một kết bài nối lại với đề tài học hành.\n\n> [!EXAMPLE] Ví dụ 2: Sửa một đoạn phẳng\n> Bản nháp: *We were in the forest. It was scary. Then we heard a noise. Then we ran. Then we were OK.*\n> Bản sửa: *We* **were walking** *through the forest* **when** *a branch* **snapped** *behind us. Nobody* **breathed**. **As soon as** *Tri shouted \"Run!\", we ran, and we didn't stop* **until** *we saw the lights of the village.*\n> **Đã đổi:** ba chữ *then* biến thành *when, as soon as, until*, còn *scary* biến thành *Nobody breathed*.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Dùng had cho mọi câu quá khứ:** chỉ dùng khi có một việc quá khứ khác xảy ra **sau** nó.\n> **During + mệnh đề:** *During I was sleeping* sai, phải là **While** *I was sleeping* hoặc **During** *the night*.\n> **Nhầm -ed và -ing:** *The film was bored* sai, phải là *The film was* **boring**.\n> **Đại từ sau cụm động từ tách được:** *I gave up it* sai, phải là *I gave* **it** *up*.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chia động từ: *When I ...... (get) to the party, most people ...... (already / leave). A few guests ...... (dance), and someone ...... (eat) all the cake!*\n2. Chọn -ed hoặc -ing: *The instructions were very (confused / confusing). I felt (embarrassed / embarrassing) because I had to ask twice.*\n3. Điền while, during, by the time hoặc until: *...... we arrived, the shop had closed. / I fell asleep ...... the movie. / Don't leave ...... I call you. / ...... she was cooking, the phone rang.*\n4. Viết bài blog 140 đến 170 từ: The day everything went wrong. Kiểm tra: có móc câu, hai từ nối thời gian, một câu thoại và một điều học được chưa?\n\n*Đáp án: (1) got, had already left, were dancing, had eaten. (2) confusing, embarrassed. (3) By the time, during, until, While. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Past perfect](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/past-perfect).\n- [British Council LearnEnglish: Phrasal verbs](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/phrasal-verbs).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i02_fc",
      "moduleId": "enf_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 2: Tell me a story (10 thẻ)",
      "summary": "Ba thì kể chuyện, -ed và -ing, cụm động từ, used to và từ nối thời gian.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enf_fc02_1",
            "front": "Thì nào dùng cho bối cảnh của câu chuyện?",
            "back": "Quá khứ tiếp diễn: It was raining."
          },
          {
            "id": "enf_fc02_2",
            "front": "\"The film had started.\" Điều này cho biết gì?",
            "back": "Phim bắt đầu trước thời điểm đang kể"
          },
          {
            "id": "enf_fc02_3",
            "front": "I'm bored và I'm boring khác nhau thế nào?",
            "back": "tôi thấy chán / tôi làm người khác chán"
          },
          {
            "id": "enf_fc02_4",
            "front": "Rất mệt và rất sợ (tính từ mạnh)",
            "back": "exhausted, terrified"
          },
          {
            "id": "enf_fc02_5",
            "front": "Turn down nghĩa là gì?",
            "back": "từ chối"
          },
          {
            "id": "enf_fc02_6",
            "front": "Take up và give up",
            "back": "bắt đầu một sở thích / từ bỏ"
          },
          {
            "id": "enf_fc02_7",
            "front": "Thay \"the job\" bằng it: turn down the job",
            "back": "turn it down"
          },
          {
            "id": "enf_fc02_8",
            "front": "Nói thói quen hiện tại (không dùng use to)",
            "back": "I usually walk to work."
          },
          {
            "id": "enf_fc02_9",
            "front": "While và during khác nhau thế nào?",
            "back": "while + mệnh đề / during + danh từ"
          },
          {
            "id": "enf_fc02_10",
            "front": "Năm phần của một câu chuyện hay",
            "back": "hook, background, problem, turning point, ending"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i02_quiz",
      "moduleId": "enf_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 2: Tell me a story (10 câu • 12 phút)",
      "summary": "Kiểm tra thì kể chuyện, tính từ -ed và -ing, cụm động từ, used to và từ nối.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enf_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I didn't recognize him because he ...... his beard.",
            "options": [
              {
                "id": "a",
                "text": "had shaved off"
              },
              {
                "id": "b",
                "text": "shaves off"
              },
              {
                "id": "c",
                "text": "was shaving off"
              },
              {
                "id": "d",
                "text": "has shaved off"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Việc cạo râu xảy ra trước lúc gặp: had + phân từ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "enf_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: It was an ...... trip. We slept for twelve hours when we got home.",
            "options": [
              {
                "id": "a",
                "text": "exhausted"
              },
              {
                "id": "b",
                "text": "exhausting"
              },
              {
                "id": "c",
                "text": "exhaust"
              },
              {
                "id": "d",
                "text": "exhaustedly"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chuyến đi gây ra cảm giác mệt nên dùng -ing.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "enf_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "\"When we arrived, they were cutting the cake.\" Điều gì đúng?",
            "options": [
              {
                "id": "a",
                "text": "They cut the cake after we arrived."
              },
              {
                "id": "b",
                "text": "They had finished the cake before we arrived."
              },
              {
                "id": "c",
                "text": "They started cutting the cake before we arrived, and they hadn't finished."
              },
              {
                "id": "d",
                "text": "They cut the cake because we arrived."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Quá khứ tiếp diễn: việc đang dở khi có việc khác xảy ra.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "enf_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Mina được mời làm việc nhưng nói không. Mina đã làm gì?",
            "options": [
              {
                "id": "a",
                "text": "She took it up."
              },
              {
                "id": "b",
                "text": "She set it up."
              },
              {
                "id": "c",
                "text": "She ended it up."
              },
              {
                "id": "d",
                "text": "She turned it down."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Turn down là từ chối, đại từ it đứng giữa.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "enf_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "I use to go to work by bus now."
              },
              {
                "id": "b",
                "text": "I used to drive, but now I usually take the bus."
              },
              {
                "id": "c",
                "text": "I used to go to work by bus now."
              },
              {
                "id": "d",
                "text": "I am used to drive, but now I usually take the bus."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Quá khứ: used to + động từ gốc. Hiện tại: usually + thì đơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "enf_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: ...... the flight, the woman next to me told me her whole life story.",
            "options": [
              {
                "id": "a",
                "text": "During"
              },
              {
                "id": "b",
                "text": "While"
              },
              {
                "id": "c",
                "text": "As soon as"
              },
              {
                "id": "d",
                "text": "By the time"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "The flight là danh từ nên dùng during.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "enf_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Khi nghe, cụm nào báo trước ý chính?",
            "options": [
              {
                "id": "a",
                "text": "For example, …"
              },
              {
                "id": "b",
                "text": "Last Tuesday, …"
              },
              {
                "id": "c",
                "text": "You know, …"
              },
              {
                "id": "d",
                "text": "So the point is, …"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "So the point is mở đầu điều người nói muốn bạn nhớ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "enf_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là mở bài lôi cuốn nhất cho một bài blog kể chuyện?",
            "options": [
              {
                "id": "a",
                "text": "I am going to tell you a story about last weekend."
              },
              {
                "id": "b",
                "text": "Last weekend was very interesting and fun."
              },
              {
                "id": "c",
                "text": "I had just closed my eyes when somebody knocked on the window. I live on the tenth floor."
              },
              {
                "id": "d",
                "text": "There are many kinds of windows in the world."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Câu này đặt ngay một câu hỏi trong đầu người đọc: ai gõ cửa ở tầng mười?",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "enf_q02_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"By the time the firefighters came, the neighbors had already put out the fire. The family was watching from the street.\" Ai dập lửa, và lúc nào?",
            "options": [
              {
                "id": "a",
                "text": "The neighbors, before the firefighters came"
              },
              {
                "id": "b",
                "text": "The firefighters, after they came"
              },
              {
                "id": "c",
                "text": "The family, from the street"
              },
              {
                "id": "d",
                "text": "The neighbors, together with the firefighters"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Had already put out xảy ra trước came.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "enf_q02_10",
            "type": "SINGLE_CHOICE",
            "content": "Bạn sửa câu \"I was very nervous\" theo cách \"cho thấy, đừng chỉ nói\". Câu nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "I was really, really nervous."
              },
              {
                "id": "b",
                "text": "I read the same line four times and still couldn't remember it."
              },
              {
                "id": "c",
                "text": "I was nervous because I was not calm."
              },
              {
                "id": "d",
                "text": "Nervous was my feeling at that time."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Một hành động cụ thể cho người đọc thấy sự lo lắng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 2"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i03_future",
      "moduleId": "enf_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Hẹn, định hay vừa quyết? Chọn dạng tương lai đúng ý",
      "summary": "Be going to, hiện tại tiếp diễn, will, hiện tại đơn cho lịch, và cách rủ rê, sắp xếp.",
      "externalUrl": "https://www.youtube.com/watch?v=t76LcMezNN4",
      "contentText": "> Câu hỏi của bài: **bạn rủ Kim đi ăn tối thứ Sáu. Kim đáp \"Sorry, I'll have dinner with my boss.\" và \"Sorry, I'm having dinner with my boss.\" Câu nào nghe như một cái cớ vừa nghĩ ra?**\n\nHọc xong bài này, bạn nói về kế hoạch với mức chắc chắn đúng ý, và cùng người khác chốt một cuộc hẹn *(CLO1, CLO3, CLO4)*.\n\n*Dùng cùng giáo trình, bài 3A, trang 22 và 23.*\n\n## 1. Bốn dạng, bốn cách nhìn về tương lai\n\n| Dạng | Người nói đang nghĩ gì | Ví dụ |\n| :--- | :--- | :--- |\n| be going to | đã có ý định từ trước | I**'m going to look for** a new apartment. |\n| hiện tại tiếp diễn | đã hẹn, có giờ, có người liên quan | I**'m seeing** an apartment at 5 today. |\n| will | vừa quyết, đề nghị, hứa | It's heavy. I**'ll help** you. |\n| hiện tại đơn | lịch cố định | The last bus **leaves** at 10:15. |\n\nĐó là lời đáp cho câu hỏi đầu bài: **I'll** *have dinner with my boss*. *Will* cho thấy quyết định được đưa ra **ngay lúc nói**, nên nghe như một cái cớ. *I'm having dinner* cho thấy cuộc hẹn đã có từ trước.\n\n- **Dự đoán có dấu hiệu trước mắt:** *Look at those clouds. It***'s going to rain**.\n- **Dự đoán theo ý kiến riêng:** *I think you***'ll love** *her.*\n- **Phát âm:** nói nhanh, *going to* nghe như *gonna*. Bạn cần **nghe ra** nó, nhưng đừng **viết** *gonna* trong bài thi hay e-mail công việc.\n\n## 2. Chốt một cuộc hẹn\n\n| Bước | Câu mẫu |\n| :--- | :--- |\n| Hỏi xem có rảnh không | Are you doing anything on Saturday? / Are you free on… ? |\n| Đề nghị | How about lunch? / Why don't we meet at… ? |\n| Từ chối và đưa phương án khác | I can't make it on Saturday. Does Sunday work for you? |\n| Chốt | Great. So we're meeting at 11 in front of the museum. |\n| Hứa | I'll text you when I leave home. |\n\n> [!EXAMPLE] Ví dụ 1: Xếp lịch cho ba người bận\n> **Rosa:** **Are** you **doing** anything on Thursday evening?\n> **Hieu:** I**'m playing** badminton at six. Why?\n> **Rosa:** Yen**'s leaving** the company on Friday, and I**'m going to organize** a small dinner for her.\n> **Hieu:** Oh, I didn't know! OK, I**'ll cancel** badminton. What time?\n> **Rosa:** The restaurant **closes** at ten, so how about seven? I haven't booked yet.\n> **Hieu:** I**'ll call** them now, if you like.\n> **Rosa:** Thanks! And **are** you **going to buy** her a present?\n> **Hieu:** I hadn't thought about it. I know! I**'ll make** a photo book.\n> **Rosa:** She**'ll love** that. So we**'re meeting** at seven on Thursday. Don't tell her!\n> **Phân tích:** Rosa đã định từ trước nên dùng going to. Hieu quyết định ngay lúc nói ba lần, cả ba lần đều dùng will.\n\n> [!EXAMPLE] Ví dụ 2: Một câu, ba dạng, ba ý\n> *I***'m going to call** *the bank.* → tôi có ý định, chưa rõ lúc nào\n> *I***'m calling** *the bank at two.* → đã sắp xếp giờ\n> *OK, OK, I***'ll call** *the bank!* → vừa quyết vì bị nhắc\n> **Luyện:** mở lịch tuần tới của bạn. Nói ba việc đã hẹn, hai ý định và một lời hứa.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i03_people",
      "moduleId": "enf_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Con cả, con út và người hàng xóm \"mà tôi rất quý\": tả người bằng mệnh đề quan hệ",
      "summary": "Tính cách, đọc tìm thông tin, từ nối nguyên nhân và kết quả, mệnh đề quan hệ có và không có dấu phẩy.",
      "externalUrl": "https://www.youtube.com/watch?v=a_mFlafGyy8",
      "contentText": "> Câu hỏi của bài: **\"My brother who lives in Da Nang is a chef.\" và \"My brother, who lives in Da Nang, is a chef.\" Hai dấu phẩy cho biết người nói có mấy anh em trai?**\n\nHọc xong bài này, bạn tả tính cách bằng tính từ chính xác, nối nguyên nhân với kết quả và thêm thông tin về người bằng mệnh đề quan hệ *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 3B và 3C, trang 24 đến 27.*\n\n## 1. Tính cách và quan hệ\n\n| Tính từ | Nghĩa | Trái nghĩa hoặc gần nghĩa |\n| :--- | :--- | :--- |\n| reliable | đáng tin cậy | unreliable |\n| ambitious | có tham vọng | easygoing |\n| sensitive | nhạy cảm, dễ tổn thương | **not** sensible |\n| sensible | biết điều, thực tế | silly |\n| rebellious | thích chống đối | obedient |\n| outgoing | hướng ngoại | shy, reserved |\n\n**Quan hệ:** *get along well with* (hợp với), *have a lot in common* (có nhiều điểm chung), *keep in touch* (giữ liên lạc), *have an argument* (cãi nhau), *make up* (làm lành), *drift apart* (dần xa nhau).\n\n## 2. Đọc tìm thông tin, và nguyên nhân kết quả\n\nKhi câu hỏi đòi **một thông tin cụ thể**, đừng đọc lại cả bài. Gạch chân từ khóa trong câu hỏi, đoán từ đồng nghĩa sẽ xuất hiện, rồi chỉ đọc kỹ câu chứa nó và câu ngay sau.\n\n| Nguyên nhân | Kết quả |\n| :--- | :--- |\n| **because / since / as** + mệnh đề | **so** + mệnh đề |\n| **because of / due to** + danh từ | **As a result, / That's why** … |\n\n> [!EXAMPLE] Ví dụ 1: Thứ tự sinh có tạo nên tính cách?\n> *\"Many people believe that the oldest child is responsible and the youngest is rebellious. My family seems to prove it. My sister Uyen,* **who** *is the oldest, has never missed a deadline.* **Since** *our parents worked late, she cooked for us,* **so** *she learned to be* **reliable** *very early.*\n> *I'm the youngest.* **Because of** *my brothers and sisters, there was always somebody to help me.* **As a result***, I took more risks, and I dropped out of three music schools.*\n> *But is it really about birth order? My friend Theo is an only child, and he is as organized as Uyen. Researchers still disagree.* **That's why** *I'd be careful with sentences that begin 'All oldest children are…'\"*\n> **Tìm nhanh:** vì sao Uyen đáng tin cậy? Tìm *reliable*, đọc ngược một vế: cha mẹ làm về muộn nên Uyen nấu ăn cho các em.\n\n## 3. Mệnh đề quan hệ có và không có dấu phẩy\n\n| | Xác định (không phẩy) | Không xác định (có phẩy) |\n| :--- | :--- | :--- |\n| Việc | cho biết **ai hay cái nào** | thêm thông tin **phụ** |\n| Bỏ đi được không? | không | được |\n| that | dùng được | **không** dùng |\n| Ví dụ | The man **who lives upstairs** plays the drums. | Mr. Bao, **who lives upstairs**, plays the drums. |\n\nĐó là lời đáp cho câu hỏi đầu bài: **có dấu phẩy** thì người nói chỉ có **một** anh em trai, và chuyện sống ở Đà Nẵng chỉ là thông tin thêm. **Không có dấu phẩy** thì phải có từ hai người trở lên, nên cần nói rõ là người nào.\n\n- **Khi nói,** dấu phẩy biến thành hai khoảng dừng ngắn và giọng hạ thấp một chút.\n- **Which có phẩy có thể thay cho cả câu trước:** *He forgot my birthday***, which** *made me sad.*\n\n> [!EXAMPLE] Ví dụ 2: Hàng xóm tốt, hàng xóm ồn\n> **Marcel:** How are the neighbors in your new building?\n> **Tam:** Mixed! Mrs. Loan, **who** lives across the hall, is wonderful. She brought me soup on my first night, **which** was really kind.\n> **Marcel:** And the others?\n> **Tam:** Well, the guy **who** lives below me practices the trumpet at midnight. We **had an argument** last week.\n> **Marcel:** Oh no. Did you **make up**?\n> **Tam:** Sort of. It turns out that we **have a lot in common**. His sister, **whose** wedding is next month, went to my school.\n> **Chú ý:** tên riêng (Mrs. Loan) đã xác định một người, nên mệnh đề sau đó luôn có dấu phẩy.\n\n> [!TIP] Góc nhìn Việt Nam\n> Con một có đang nhiều lên? Theo Cục Thống kê, do VnExpress International dẫn lại (20/11/2026), tổng tỷ suất sinh tính theo dữ liệu đăng ký khai sinh là **1,66** con trên một phụ nữ năm 2025, giảm từ 1,84 năm 2024, còn điều tra dân số cho con số **1,93**. Hai nguồn, hai con số, vì cách thu thập khác nhau. Đây là lúc dùng mệnh đề quan hệ để nói cho đúng: *The figure of 1.66,* **which** *comes from birth registration, is lower than the figure from the survey.*\n> Nguồn: [VnExpress International, 20/11/2026 (tiếng Anh)](https://e.vnexpress.net/news/news/vietnam-s-fertility-rate-falls-sharply-to-1-66-children-per-woman-5147373.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i03_news",
      "moduleId": "enf_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Báo tin vui, báo tin buồn và phản ứng sao cho đúng",
      "summary": "Mở lời trước khi báo tin, bốn bước báo tin buồn, đáp lại bằng sự quan tâm.",
      "externalUrl": "https://www.youtube.com/watch?v=sFcWuQzA3DQ",
      "contentText": "> Câu hỏi của bài: **bạn thân nhắn: \"I didn't get the scholarship.\" Bạn đáp ngay: \"Don't worry, there are other scholarships!\" Câu đó đúng, nhưng vì sao có thể làm bạn mình buồn hơn?**\n\nHọc xong bài này, bạn báo tin vui và tin buồn cho đúng người, đúng cách, và đáp lại tin của người khác bằng lời nói tự nhiên *(CLO2, CLO3, CLO4)*.\n\n*Dùng cùng giáo trình, bài 3D, trang 28 và 29.*\n\n## 1. Báo tin\n\n| | Tin vui | Tin buồn |\n| :--- | :--- | :--- |\n| Mở lời | Guess what! / You'll never believe this! | I'm afraid I have some bad news. / There's something I need to tell you. |\n| Nói tin | We're having a baby! | I'm sorry to tell you that the trip is canceled. |\n| Đáp lại | Congratulations! That's fantastic! When is it? | Oh no, I'm so sorry to hear that. |\n| Hỏi thêm | Tell me everything! | Do you want to talk about it? |\n\n**Bốn bước báo tin buồn:** (1) chọn chỗ và lúc phù hợp; (2) **báo trước** bằng một câu; (3) nói **rõ ràng, ngắn gọn**, không vòng vo; (4) **im lặng** và lắng nghe. Lời mở đầu như *I'm afraid…* hoặc *Unfortunately, …* cho người nghe vài giây chuẩn bị.\n\n## 2. Đáp lại bằng sự quan tâm\n\nĐó là lời đáp cho câu hỏi đầu bài: *Don't worry, there are other scholarships* nhảy thẳng sang **giải pháp** và bỏ qua **cảm xúc**. Người vừa nhận tin buồn thường cần được lắng nghe trước. Hãy đi theo ba nhịp:\n\n1. **Cảm xúc:** *Oh, I'm so sorry. You worked so hard for that.*\n2. **Câu hỏi:** *How are you feeling?* / *Do you want to talk about it?*\n3. **Đề nghị giúp:** *Is there anything I can do? I***'ll come** *over if you like.* Chú ý *will* cho lời đề nghị (Bài 3.1).\n\n**Hãy tránh:** *At least…*, *It could be worse*, *Everything happens for a reason*. Người nói có ý tốt, nhưng người nghe dễ thấy nỗi buồn của mình bị coi nhẹ.\n\n> [!EXAMPLE] Ví dụ 1: Hai tin trong một cuộc gọi\n> **Ngoc:** Hi, Ben! **Guess what!** I got the job in Hanoi!\n> **Ben:** **No way! Congratulations!** I knew you could do it! When do you start?\n> **Ngoc:** In three weeks. But… **there's something I need to tell you**. **I'm afraid** I **won't be** here for your wedding.\n> **Ben:** Oh. **That's a shame.** I was really hoping you'd be there.\n> **Ngoc:** I know, and **I'm so sorry**. The training starts that weekend, and I can't change it.\n> **Ben:** I understand. It's an important step for you. **I'll send** you the video link, OK?\n> **Ngoc:** I'd love that. And I**'m flying** back in May, so I**'m going to take** you both out to dinner.\n> **Phân tích:** Ngoc báo trước, nói rõ, xin lỗi, nêu lý do và đề nghị bù. Ben nói thật là buồn mà vẫn thông cảm.\n\n> [!EXAMPLE] Ví dụ 2: Cùng một tin, hai người nghe\n> Nhắn cho bạn: *\"Bad news: my bike got stolen, so I'll be late. Start without me!\"*\n> Viết cho giảng viên: *\"Dear Ms. Quynh,* **I'm afraid** *I will be about 20 minutes late this morning* **because** *my bicycle was stolen.* **I'm sorry** *for the trouble. I will ask Lam for the notes.\"*\n> **So sánh:** cùng thông tin, khác mức trang trọng. Tin cho giảng viên có lời chào, *I'm afraid*, câu đầy đủ và cách khắc phục.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Dùng that sau dấu phẩy:** *My aunt, that lives in Hue, …* sai, phải là *My aunt,* **who** *lives in Hue, …*\n> **Dùng will cho việc đã hẹn:** *I will meet my dentist at 9 tomorrow* nên đổi thành *I***'m seeing** *my dentist at 9 tomorrow*.\n> **Because of + mệnh đề:** *because of it was raining* sai, phải là **because** *it was raining* hoặc **because of** *the rain*.\n> **Nhầm sensible và sensitive:** *She's very sensitive, so she always makes good decisions* sai, phải là **sensible**.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chọn dạng tương lai tự nhiên nhất: *\"The phone's ringing.\" \"I ...... it!\" (get) / We ...... at the airport at 6. Everything is booked. (meet) / I ...... Japanese next year. That's my plan. (study)*\n2. Thêm dấu phẩy nếu cần: *My father who is 60 runs every day. / The people who live next door are quiet. / Hue which is my hometown is famous for its food.*\n3. Nối bằng từ trong ngoặc: *It rained. We stayed home. (so) / The flight was late. There was a storm. (because of)*\n4. Đóng vai với bạn cùng lớp: một người báo tin buồn, một người đáp theo ba nhịp. Đổi vai rồi ghi âm một lượt tốt nhất.\n\n*Đáp án: (1) I'll get, We're meeting, I'm going to study. (2) My father, who is 60, runs every day. Câu hai không cần dấu phẩy. Hue, which is my hometown, is famous for its food. (3) It rained, so we stayed home. The flight was late because of a storm. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Relative clauses, non-defining](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/relative-clauses-non-defining-relative-clauses).\n- [British Council LearnEnglish: Responding to news](https://learnenglish.britishcouncil.org/free-resources/speaking/b1/responding-news).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i03_fc",
      "moduleId": "enf_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 3: People (10 thẻ)",
      "summary": "Các dạng tương lai, tính cách, quan hệ, mệnh đề quan hệ và cách báo tin.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enf_fc03_1",
            "front": "Việc đã hẹn với người khác, có giờ cụ thể, dùng dạng nào?",
            "back": "Hiện tại tiếp diễn: I'm meeting Ann at 6."
          },
          {
            "id": "enf_fc03_2",
            "front": "Bạn thấy ai đó xách nặng. Đề nghị giúp",
            "back": "I'll help you."
          },
          {
            "id": "enf_fc03_3",
            "front": "Dự đoán khi thấy mây đen",
            "back": "It's going to rain."
          },
          {
            "id": "enf_fc03_4",
            "front": "Sensible và sensitive khác nhau thế nào?",
            "back": "biết điều, thực tế / nhạy cảm"
          },
          {
            "id": "enf_fc03_5",
            "front": "Người luôn làm đúng điều đã hứa",
            "back": "reliable"
          },
          {
            "id": "enf_fc03_6",
            "front": "Get along with và make up",
            "back": "hợp với / làm lành"
          },
          {
            "id": "enf_fc03_7",
            "front": "Vì sao \"My mother, who is a nurse, ...\" có dấu phẩy?",
            "back": "Chỉ có một người mẹ, nên đó là thông tin thêm"
          },
          {
            "id": "enf_fc03_8",
            "front": "Sau because và sau because of",
            "back": "because + mệnh đề / because of + danh từ"
          },
          {
            "id": "enf_fc03_9",
            "front": "Hai câu mở đầu trước khi báo tin buồn",
            "back": "I'm afraid ... / There's something I need to tell you."
          },
          {
            "id": "enf_fc03_10",
            "front": "Ba nhịp khi đáp lại tin buồn",
            "back": "cảm xúc, câu hỏi, đề nghị giúp"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i03_quiz",
      "moduleId": "enf_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 3: People (10 câu • 12 phút)",
      "summary": "Kiểm tra dạng tương lai, tính cách, từ nối, mệnh đề quan hệ và cách báo tin.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enf_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: \"I'm so thirsty.\" \"Sit down. I ...... you some water.\"",
            "options": [
              {
                "id": "a",
                "text": "am getting"
              },
              {
                "id": "b",
                "text": "am going to getting"
              },
              {
                "id": "c",
                "text": "will get"
              },
              {
                "id": "d",
                "text": "get"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Quyết định và đề nghị ngay lúc nói: will.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "enf_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "\"I'm meeting the manager at 10 on Monday.\" Câu này cho biết điều gì?",
            "options": [
              {
                "id": "a",
                "text": "The meeting is already arranged."
              },
              {
                "id": "b",
                "text": "The speaker is in a meeting now."
              },
              {
                "id": "c",
                "text": "The speaker meets the manager every Monday."
              },
              {
                "id": "d",
                "text": "The speaker has just had the idea."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hiện tại tiếp diễn kèm thời gian tương lai là lịch đã hẹn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "enf_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Người nào hợp với tính từ \"reserved\"?",
            "options": [
              {
                "id": "a",
                "text": "Someone who loves big parties"
              },
              {
                "id": "b",
                "text": "Someone who doesn't show their feelings to new people"
              },
              {
                "id": "c",
                "text": "Someone who always breaks rules"
              },
              {
                "id": "d",
                "text": "Someone who books tables early"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Reserved là kín đáo, trái với outgoing.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "enf_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "Mr. Dinh, that teaches math, is my neighbor."
              },
              {
                "id": "b",
                "text": "Mr. Dinh who teaches math, is my neighbor."
              },
              {
                "id": "c",
                "text": "Mr. Dinh, he teaches math, is my neighbor."
              },
              {
                "id": "d",
                "text": "Mr. Dinh, who teaches math, is my neighbor."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tên riêng cần hai dấu phẩy và dùng who, không dùng that.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "enf_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: The match was canceled ...... the heavy rain.",
            "options": [
              {
                "id": "a",
                "text": "because"
              },
              {
                "id": "b",
                "text": "so"
              },
              {
                "id": "c",
                "text": "as a result"
              },
              {
                "id": "d",
                "text": "because of"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "The heavy rain là cụm danh từ nên dùng because of.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "enf_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "\"The students who finished early went home.\" Ai về nhà?",
            "options": [
              {
                "id": "a",
                "text": "All the students"
              },
              {
                "id": "b",
                "text": "Nobody"
              },
              {
                "id": "c",
                "text": "Only the students who finished early"
              },
              {
                "id": "d",
                "text": "Only the teacher"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Không có dấu phẩy nên mệnh đề xác định đúng nhóm người đó.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "enf_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Một người bạn nhắn: \"My grandfather is in the hospital.\" Câu đáp nào phù hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Oh no, I'm so sorry. How is he? Is there anything I can do?"
              },
              {
                "id": "b",
                "text": "At least he's old."
              },
              {
                "id": "c",
                "text": "Guess what! My grandfather is fine."
              },
              {
                "id": "d",
                "text": "Don't worry about it."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Có cảm xúc, có câu hỏi và có đề nghị giúp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "enf_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn phải báo cho sếp rằng báo cáo sẽ trễ. Câu mở đầu nào đúng mực?",
            "options": [
              {
                "id": "a",
                "text": "Guess what! The report is late!"
              },
              {
                "id": "b",
                "text": "I'm afraid the report won't be ready until Friday."
              },
              {
                "id": "c",
                "text": "You'll never believe this!"
              },
              {
                "id": "d",
                "text": "Report late. Sorry."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "I'm afraid là cách báo tin không vui lịch sự trong công việc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "enf_q03_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"My roommate and I used to argue about everything. Then the heating broke, and we spent a whole winter in the kitchen, which was the only warm room. We still disagree about music, but we haven't had a real fight since.\" Điều gì đã giúp hai người hợp nhau hơn?",
            "options": [
              {
                "id": "a",
                "text": "They started to like the same music."
              },
              {
                "id": "b",
                "text": "One of them moved out."
              },
              {
                "id": "c",
                "text": "They had to spend time together."
              },
              {
                "id": "d",
                "text": "They repaired the heating at once."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Cả mùa đông ở chung căn phòng ấm duy nhất khiến họ gần nhau hơn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "enf_q03_10",
            "type": "SINGLE_CHOICE",
            "content": "Bạn thấy lịch của Vy: \"Sat 2 p.m. dentist.\" Bạn nói gì về kế hoạch của Vy?",
            "options": [
              {
                "id": "a",
                "text": "Vy sees the dentist every Saturday."
              },
              {
                "id": "b",
                "text": "Vy will probably see a dentist one day."
              },
              {
                "id": "c",
                "text": "Vy has seen the dentist on Saturday."
              },
              {
                "id": "d",
                "text": "Vy is seeing the dentist on Saturday at 2."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Lịch đã hẹn có ngày giờ: hiện tại tiếp diễn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 3"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i03_midterm",
      "moduleId": "enf_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Bài luyện giữa kỳ: Unit 1 đến Unit 3 (16 câu • 16 phút)",
      "summary": "Làm trước bài kiểm tra giữa kỳ ở tuần 3, chiếm 20% điểm học phần.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 16,
        "questions": [
          {
            "id": "enf_qm_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: This bag ...... to my sister. Please don't touch it.",
            "options": [
              {
                "id": "a",
                "text": "belongs"
              },
              {
                "id": "b",
                "text": "is belonging"
              },
              {
                "id": "c",
                "text": "is belong"
              },
              {
                "id": "d",
                "text": "belonging"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Belong là động từ trạng thái: thì đơn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enf_qm_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: He ...... that he was sorry, and I believed him.",
            "options": [
              {
                "id": "a",
                "text": "told"
              },
              {
                "id": "b",
                "text": "said"
              },
              {
                "id": "c",
                "text": "spoke"
              },
              {
                "id": "d",
                "text": "talked"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Không có người nghe ngay sau động từ nên dùng said that.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enf_qm_3",
            "type": "SINGLE_CHOICE",
            "content": "\"Marco is always losing his keys!\" Người nói muốn thể hiện điều gì?",
            "options": [
              {
                "id": "a",
                "text": "That Marco has just lost his keys"
              },
              {
                "id": "b",
                "text": "That Marco will lose his keys"
              },
              {
                "id": "c",
                "text": "That this habit is annoying"
              },
              {
                "id": "d",
                "text": "That Marco lost his keys once"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Always + -ing: phàn nàn về một thói quen.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enf_qm_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu trả lời là \"Nga invited me.\" Câu hỏi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Who did you invite?"
              },
              {
                "id": "b",
                "text": "Who did invite you?"
              },
              {
                "id": "c",
                "text": "Who you invited?"
              },
              {
                "id": "d",
                "text": "Who invited you?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hỏi chủ ngữ thì không dùng did.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enf_qm_5",
            "type": "SINGLE_CHOICE",
            "content": "Bạn vừa gặp một người ở hội thảo. Câu nào hợp để bắt chuyện?",
            "options": [
              {
                "id": "a",
                "text": "How old are you?"
              },
              {
                "id": "b",
                "text": "Is this your first time at this event?"
              },
              {
                "id": "c",
                "text": "How much do you earn?"
              },
              {
                "id": "d",
                "text": "Why aren't you married?"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hỏi về nơi cả hai đang có mặt là đề tài an toàn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enf_qm_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: We ...... home when we saw the accident.",
            "options": [
              {
                "id": "a",
                "text": "were walking"
              },
              {
                "id": "b",
                "text": "walk"
              },
              {
                "id": "c",
                "text": "had walk"
              },
              {
                "id": "d",
                "text": "are walking"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Việc đang diễn ra khi có việc khác xảy ra: quá khứ tiếp diễn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enf_qm_7",
            "type": "SINGLE_CHOICE",
            "content": "\"When I called her, she had gone to bed.\" Việc nào xảy ra trước?",
            "options": [
              {
                "id": "a",
                "text": "I called her."
              },
              {
                "id": "b",
                "text": "Both happened at the same moment."
              },
              {
                "id": "c",
                "text": "We don't know."
              },
              {
                "id": "d",
                "text": "She went to bed."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Had + phân từ chỉ việc xảy ra trước.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enf_qm_8",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: The ending of the book was really ...... . I expected more.",
            "options": [
              {
                "id": "a",
                "text": "disappointed"
              },
              {
                "id": "b",
                "text": "disappoint"
              },
              {
                "id": "c",
                "text": "disappointing"
              },
              {
                "id": "d",
                "text": "disappointedly"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Kết truyện gây thất vọng nên dùng -ing.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enf_qm_9",
            "type": "SINGLE_CHOICE",
            "content": "Từ nào nghĩa là \"bắt đầu một sở thích mới\"?",
            "options": [
              {
                "id": "a",
                "text": "take up"
              },
              {
                "id": "b",
                "text": "give up"
              },
              {
                "id": "c",
                "text": "turn down"
              },
              {
                "id": "d",
                "text": "go through"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Take up: I took up yoga last year.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enf_qm_10",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "During we were eating, the lights went out."
              },
              {
                "id": "b",
                "text": "While we were eating, the lights went out."
              },
              {
                "id": "c",
                "text": "Until we were eating, the lights went out."
              },
              {
                "id": "d",
                "text": "While we eating, the lights went out."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "While + mệnh đề, during + danh từ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enf_qm_11",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: \"The doorbell's ringing.\" \"Don't get up. I ...... it.\"",
            "options": [
              {
                "id": "a",
                "text": "'m getting"
              },
              {
                "id": "b",
                "text": "get"
              },
              {
                "id": "c",
                "text": "'ll get"
              },
              {
                "id": "d",
                "text": "got"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Quyết định ngay lúc nói: will.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enf_qm_12",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào nói về một cuộc hẹn đã sắp xếp?",
            "options": [
              {
                "id": "a",
                "text": "I think I'll see Dr. Lam one day."
              },
              {
                "id": "b",
                "text": "I'll see you later, maybe."
              },
              {
                "id": "c",
                "text": "I might see Dr. Lam."
              },
              {
                "id": "d",
                "text": "I'm seeing Dr. Lam at 9:30 tomorrow."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Có giờ, có người, dùng hiện tại tiếp diễn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enf_qm_13",
            "type": "SINGLE_CHOICE",
            "content": "Một người đưa ra quyết định thực tế và khôn ngoan là người thế nào?",
            "options": [
              {
                "id": "a",
                "text": "sensitive"
              },
              {
                "id": "b",
                "text": "sensible"
              },
              {
                "id": "c",
                "text": "rebellious"
              },
              {
                "id": "d",
                "text": "reserved"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Sensible là biết điều, còn sensitive là nhạy cảm.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enf_qm_14",
            "type": "SINGLE_CHOICE",
            "content": "\"My sister, who lives in Hue, is a doctor.\" Người nói có mấy chị em gái?",
            "options": [
              {
                "id": "a",
                "text": "One"
              },
              {
                "id": "b",
                "text": "Two"
              },
              {
                "id": "c",
                "text": "Three or more"
              },
              {
                "id": "d",
                "text": "None"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Có dấu phẩy nên mệnh đề chỉ là thông tin thêm về người duy nhất.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enf_qm_15",
            "type": "SINGLE_CHOICE",
            "content": "Bạn cần nghe ý chính của một bài nói dài. Nên làm gì ở lần nghe đầu?",
            "options": [
              {
                "id": "a",
                "text": "Dừng lại tra mọi từ mới"
              },
              {
                "id": "b",
                "text": "Chép lại từng câu"
              },
              {
                "id": "c",
                "text": "Chỉ nghe câu đầu tiên"
              },
              {
                "id": "d",
                "text": "Ghi các từ được nhấn mạnh và lặp lại"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Từ được nhấn và lặp lại dẫn tới ý chính.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enf_qm_16",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"My brother and I didn't speak for two years because of a stupid argument about a car. Then he sent me a photo of the car in a garage, with the message 'It broke. You were right.' We've been best friends since.\" Vì sao hai anh em làm lành?",
            "options": [
              {
                "id": "a",
                "text": "They bought a new car together."
              },
              {
                "id": "b",
                "text": "They forgot about the argument."
              },
              {
                "id": "c",
                "text": "One of them admitted that he was wrong."
              },
              {
                "id": "d",
                "text": "The car was repaired."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "\"You were right\" là lời thừa nhận mình sai.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          }
        ]
      },
      "estimatedMinutes": 16,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i04_quantity",
      "moduleId": "enf_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Quá nhiều xe, quá ít cây: nói về thành phố bằng từ chỉ lượng",
      "summary": "Danh từ ghép về thành phố, few và a few, little và a little, plenty of, hardly any, too và enough.",
      "externalUrl": "https://www.youtube.com/watch?v=9xc6ZQRoV7s",
      "contentText": "> Câu hỏi của bài: **hai người tả cùng một khu phố. Người này nói \"There are a few cafes\", người kia nói \"There are few cafes\". Ai có vẻ hài lòng hơn?**\n\nHọc xong bài này, bạn nói thành phố của bạn có gì nhiều, thiếu gì, và cảm thấy thế nào về điều đó *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 4A, trang 30 và 31.*\n\n## 1. Danh từ ghép: hai danh từ thành một ý\n\n| Danh từ ghép | Nghĩa |\n| :--- | :--- |\n| bike lane | làn xe đạp |\n| traffic jam | kẹt xe |\n| public transportation | phương tiện công cộng |\n| green space | không gian xanh |\n| parking lot | bãi đậu xe |\n| pedestrian zone | phố đi bộ |\n| recycling bin | thùng rác tái chế |\n| housing cost | chi phí nhà ở |\n\n**Nghĩa nằm ở danh từ sau**, danh từ trước chỉ loại: *a* **bus** *station* là một *station*. Danh từ trước thường ở **số ít**: *a* **shoe** *store*, không phải *a shoes store*. Khi đọc, nhấn mạnh từ **đầu**: *BIKE lane, TRAFfic jam*.\n\n## 2. Bảng từ chỉ lượng\n\n| Lượng | Danh từ đếm được | Danh từ không đếm được |\n| :--- | :--- | :--- |\n| quá mức | too **many** cars | too **much** noise |\n| rất nhiều | **a lot of / plenty of** shops | **a lot of / plenty of** space |\n| đủ | **enough** schools | **enough** light |\n| vài, một ít (tích cực) | **a few** parks | **a little** green space |\n| quá ít (tiêu cực) | **(very) few** parks | **(very) little** green space |\n| gần như không | **hardly any** buses | **hardly any** traffic |\n| không có | **no** bike lanes | **no** parking |\n\nĐó là lời đáp cho câu hỏi đầu bài: người nói **a few** *cafes*. *A few* nghĩa là *có vài quán, thế là ổn*. *Few* nghĩa là *không nhiều, ước gì có thêm*. Chỉ một chữ *a* đổi cả thái độ. *A little* và *little* cũng vậy.\n\n- **Plenty of luôn tích cực:** *There's plenty of parking* (nhiều hơn mức cần). Đừng nói *plenty of crime*.\n- **Trong hội thoại,** *few* và *little* nghe trang trọng. Người ta hay nói *not many* và *not much*.\n- **Of the:** khi nói về một nhóm cụ thể, thêm *of the*: *a few* **of the** *streets in my area*.\n\n> [!EXAMPLE] Ví dụ 1: Hai ý kiến về một thị trấn biển\n> **Người thích:** *\"I moved here for the quiet. There's* **hardly any** *traffic, and there's* **plenty of** *fresh air. We have* **a few** *good restaurants and* **a little** *nightlife. That's* **enough** *for me.\"*\n> **Người chán:** *\"It's pretty, but there are* **few** *jobs and* **very little** *public transportation. In summer there are* **too many** *tourists and* **not enough** *parking lots. In winter there are* **no** *movies,* **no** *concerts, nothing.\"*\n> **Phân tích:** hai người nhìn cùng một nơi. Người thích dùng *a few, a little, plenty of*. Người chán dùng *few, very little, not enough*.\n\n> [!EXAMPLE] Ví dụ 2: Phiếu chấm điểm khu phố\n> **Green space: 4/10.** *There's* **a little** *grass near the school, but* **hardly any** *big trees.*\n> **Getting around: 7/10.** *There are* **plenty of** *buses. However, there are* **too few** *bike lanes.*\n> **Noise: 3/10.** *There's* **too much** *noise from the bars. I don't get* **enough** *sleep.*\n> **Luyện:** chấm khu phố của bạn theo ba tiêu chí này. Mỗi điểm số cần một câu có từ chỉ lượng.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i04_compare",
      "moduleId": "enf_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Phố hay quê? Nghe ý then chốt và so sánh có mức độ",
      "summary": "Nghe các điểm chính, so sánh với much, slightly, as … as, by far, và mô tả nhà.",
      "externalUrl": "https://www.youtube.com/watch?v=b67gID97XXY",
      "contentText": "> Câu hỏi của bài: **phòng A giá 200 đô la, phòng B giá 205. Bạn viết \"B is more expensive.\" Câu này đúng, nhưng người đọc hiểu lầm điều gì?**\n\nHọc xong bài này, bạn ghi được các ý then chốt khi nghe, rồi so sánh hai nơi ở bằng mức độ chính xác *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 4B và 4C, trang 32 đến 35.*\n\n## 1. Nghe ý then chốt\n\nÝ chính (Bài 2.2) là **một** câu cho cả bài. Ý then chốt là **ba đến năm** điểm đỡ cho câu đó. Người nói thường báo trước mỗi điểm:\n\n- **Mở điểm mới:** *First of all, … / Another thing is… / What about the cost?*\n- **Ví dụ, có thể bỏ qua khi ghi:** *for instance, like, such as, when I was…*\n- **Âm nối:** khi hai phụ âm giống nhau đứng cạnh nhau, người ta chỉ đọc một: *gas station, big garden*. Vì vậy bạn dễ nghe thành một từ lạ.\n\n> [!EXAMPLE] Ví dụ 1: Vì sao tôi rời thành phố (rồi quay lại)\n> *\"I grew up in a big city, and three years ago I moved to a village.* **First of all***, it was* **much cheaper***. My house was* **twice as big as** *my old apartment.*\n> **Another thing** *is people. Everybody knew my name in a week. For instance, the baker kept bread for me.*\n> **But what about** *work? The internet was* **a lot slower***, and I spent more time in my car than in my garden.*\n> *So last month I came back. My new place is* **slightly smaller***, but I can walk everywhere. The village was* **the most beautiful** *place I've ever lived in. It just wasn't* **as practical as** *I had hoped.\"*\n> **Ghi chú tốt:** *cheaper + bigger / friendly / slow internet, lots of driving → came back.* Chi tiết về ông thợ bánh là ví dụ, không cần ghi.\n\n## 2. So sánh có mức độ\n\n| Khác biệt | Mẫu | Ví dụ |\n| :--- | :--- | :--- |\n| lớn | **much / far / a lot** + so sánh hơn | The country is **much quieter**. |\n| nhỏ | **slightly / a bit / a little** + so sánh hơn | Room B is **slightly more expensive**. |\n| không có | **(just) as** … **as** | It's **just as noisy as** my old street. |\n| thấp hơn | **not (nearly) as** … **as** | It's **not nearly as big as** it looks. |\n| gấp mấy lần | **twice / three times as** … **as** | It's **twice as far as** the mall. |\n| đứng đầu | **by far the** + so sánh nhất | It's **by far the best** area for families. |\n\nĐó là lời đáp cho câu hỏi đầu bài: người đọc sẽ tưởng B đắt hơn **đáng kể**. Chênh 5 đô la trên 200 chỉ là 2,5%, nên hãy viết *B is* **slightly** *more expensive*. Khi có số, mức độ phải đi theo số.\n\n**Không dùng very trước so sánh hơn:** *very cheaper* sai. Hãy dùng *much cheaper*.\n\n## 3. Mô tả nhà\n\n| Tính từ | Nghĩa |\n| :--- | :--- |\n| spacious / cramped | rộng rãi / chật chội |\n| cozy | ấm cúng |\n| bright / dark | sáng / tối |\n| modern / traditional | hiện đại / truyền thống |\n| run-down | xuống cấp |\n| convenient | tiện |\n\n> [!EXAMPLE] Ví dụ 2: Chọn chỗ ở cho một tháng\n> **Agent:** The studio is downtown. It's **by far the most convenient**, but it's a little **cramped**.\n> **Phuc:** And the one by the lake?\n> **Agent:** It's **twice as big as** the studio, and **much brighter**. It's **slightly cheaper**, too.\n> **Phuc:** Really? What's the problem, then?\n> **Agent:** Well, it's **not as modern as** the photos. And the bus is **far less frequent**. It comes once an hour.\n> **Phuc:** I work from home, so that's fine. Is it **as quiet as** it looks?\n> **Agent:** **Even quieter**. You'll only hear the ducks.\n> **Chú ý:** *less* + tính từ hoặc trạng từ là so sánh kém. *Even* nhấn mạnh thêm một bậc.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo Bộ Xây dựng, do VietNamNet dẫn lại (18/10/2026), chín tháng đầu năm 2026 cả nước hoàn thành **46.497** căn nhà ở xã hội và nhà cho thuê, bằng **48%** mục tiêu năm. Trong đó có 38.183 căn để bán hoặc thuê mua và 8.314 căn cho thuê. Hãy tập nói mức độ theo số: *There were* **more than four times as many** *homes for sale* **as** *homes for rent* (38.183 : 8.314 ≈ 4,6). *The country was* **not quite halfway** *to its target.*\n> Nguồn: [VietNamNet, 18/10/2026 (tiếng Anh)](https://vietnamnet.vn/en/vietnam-completes-nearly-46-500-social-rental-homes-in-9-months-2565991.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i04_catchup",
      "moduleId": "enf_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Viết e-mail cho bạn cũ mà không thành bản báo cáo",
      "summary": "Mở và kết thân mật, từ dẫn anyway, by the way, well, hỏi thăm và kể chuyện mới.",
      "externalUrl": "https://www.youtube.com/watch?v=llqPvcciKEM",
      "contentText": "> Câu hỏi của bài: **bạn thân lâu ngày viết: \"Dear Mr. Nam, I am writing to inform you that I have relocated.\" Từ nào khiến bạn thấy xa lạ?**\n\nHọc xong bài này, bạn viết e-mail thân mật 130 đến 160 từ để hỏi thăm, kể chuyện chỗ ở mới và rủ gặp nhau *(CLO2, CLO3, CLO4)*.\n\n*Dùng cùng giáo trình, bài 4D và phần ôn tập, trang 36 đến 39.*\n\n## 1. Thân mật và trang trọng\n\n| Phần | Trang trọng | Thân mật |\n| :--- | :--- | :--- |\n| Chào | Dear Mr. Nam, | Hi Nam, / Hey Nam! |\n| Mở đầu | I am writing to inform you that… | How's it going? / Sorry I haven't written for ages. |\n| Từ vựng | relocate, purchase, assist | move, buy, help |\n| Ngữ pháp | I have not received… | I haven't heard from you… |\n| Kết | I look forward to your reply. | Can't wait to see you! / Write soon! |\n| Ký tên | Sincerely, | Take care, / Lots of love, / Cheers, |\n\nĐó là lời đáp cho câu hỏi đầu bài: **Mr.**, **inform you** và **relocated**. Mỗi từ đều đúng ngữ pháp nhưng thuộc về thư công việc. Bạn bè sẽ viết *Hi Nam! Guess what? I've moved!*\n\n## 2. Từ dẫn làm e-mail nghe như đang nói chuyện\n\n| Từ dẫn | Dùng để | Ví dụ |\n| :--- | :--- | :--- |\n| Well, / So, | bắt đầu kể | **Well**, I finally did it! |\n| Anyway, | quay lại ý chính hoặc kết | **Anyway**, that's enough about me. |\n| By the way, | thêm một ý ngoài lề | **By the way**, did you pass your driving test? |\n| Actually, / To be honest, | nói thật | **To be honest**, I miss my old room. |\n| Guess what? | báo tin bất ngờ | **Guess what?** I've got a balcony! |\n| You know, | chia sẻ thân tình | **You know**, it's not as scary as I thought. |\n\n**Đừng dùng quá tay:** một e-mail ngắn chỉ cần hai hoặc ba từ dẫn. Từ dẫn đứng đầu câu thì có dấu phẩy phía sau.\n\n## 3. Kể về chỗ ở mới bằng các cụm động từ thường gặp\n\n*move in* (dọn vào), *share a place with* (ở chung), *settle in* (ổn định), *feel at home* (thấy quen thân), *get used to* (quen dần với), *have a housewarming party* (tân gia). Nhớ: *get used to* + **V-ing** hoặc danh từ: *I'm getting used to* **living** *alone*.\n\n> [!EXAMPLE] Ví dụ 1: E-mail mẫu\n> *\"Hi Hana,*\n> *How's it going? Sorry I haven't written for ages. Things have been crazy here!*\n> **Guess what?** *I've moved! I'm sharing an apartment with two nurses in Can Tho. It's* **not as big as** *my old place, but it's* **much brighter***, and there's* **plenty of** *space for my plants. The kitchen is* **by far the best** *part. We cook together almost every night.*\n> **To be honest***, the first week was hard. There's* **a lot more** *noise than in my village, and I got lost twice. But I'm* **getting used to** *it, and I'm starting to* **feel at home**.\n> **Anyway***, that's enough about me. How's your new job?* **Are** *you still* **working** *nights? And* **by the way***, did you keep the cat?*\n> *We're having a* **housewarming party** *on March 8. Why don't you come for the weekend? You can have my bed, and I'll take the sofa.*\n> *Write soon!*\n> *Take care,*\n> *Thu\"*\n> **Nhận xét:** khoảng 150 từ. Thu kể chuyện mình, rồi hỏi ba câu về Hana. Một e-mail chỉ nói về người viết thì đọc như bản báo cáo.\n\n> [!EXAMPLE] Ví dụ 2: Chuyển giọng\n> *I would be grateful if you could visit me.* → *It'd be great if you could come over!*\n> *I have not yet become accustomed to the climate.* → *I'm still* **getting used to** *the weather.*\n> *There is insufficient space in the bedroom.* → *The bedroom's a bit* **cramped**.\n> *I apologize for the delay in replying.* → *Sorry it's taken me so long to write back!*\n> **Luyện:** lấy e-mail khiếu nại bạn viết ở cấp độ 4, đổi thành tin nhắn kể chuyện đó cho bạn thân.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Much với danh từ đếm được:** *too much cars* sai, phải là *too* **many** *cars*.\n> **So sánh kép:** *more cheaper* sai, phải là *cheaper* hoặc *much cheaper*.\n> **As … than:** *as big than* sai, phải là *as big* **as** hoặc *bigger* **than**.\n> **Lẫn giọng trong một e-mail:** đã mở bằng *Hey!* thì đừng kết bằng *Yours sincerely*.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chọn từ đúng: *There are too (much / many) bars here. / I have (few / a few) friends in this city, so I'm never lonely. / There's (hardly any / hardly no) traffic at night.*\n2. Viết lại, giữ nguyên nghĩa: *The house is bigger than the apartment. (not as … as) / Apartment A is 40 square meters. Apartment B is 80. (twice)*\n3. Đổi sang giọng thân mật: *I am writing to inform you that I have purchased a bicycle.*\n4. Viết e-mail 130 đến 160 từ cho một người bạn lâu không gặp. Kiểm tra: có hai hoặc ba từ dẫn, hai câu so sánh và ít nhất hai câu hỏi thăm chưa?\n\n*Đáp án: (1) many, a few, hardly any. (2) The apartment is not as big as the house. Apartment B is twice as big as apartment A. (3) Guess what? I've bought a bike! (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Modifying comparatives](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/modifying-comparatives).\n- [British Council LearnEnglish: Quantifiers](https://learnenglish.britishcouncil.org/free-resources/grammar/english-grammar-reference/quantifiers).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i04_fc",
      "moduleId": "enf_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 4: Places and homes (10 thẻ)",
      "summary": "Từ chỉ lượng, danh từ ghép, so sánh có mức độ, mô tả nhà và e-mail thân mật.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enf_fc04_1",
            "front": "A few và few khác nhau thế nào?",
            "back": "có vài, tích cực / rất ít, tiêu cực"
          },
          {
            "id": "enf_fc04_2",
            "front": "Too much và too many đi với danh từ nào?",
            "back": "too much noise / too many cars"
          },
          {
            "id": "enf_fc04_3",
            "front": "Hardly any nghĩa là gì?",
            "back": "gần như không có"
          },
          {
            "id": "enf_fc04_4",
            "front": "Làn đường dành cho xe đạp",
            "back": "a bike lane"
          },
          {
            "id": "enf_fc04_5",
            "front": "Vì sao nói a shoe store mà không nói a shoes store?",
            "back": "Danh từ đứng trước thường ở số ít"
          },
          {
            "id": "enf_fc04_6",
            "front": "Khác biệt rất lớn: ...... cheaper",
            "back": "much / far / a lot cheaper"
          },
          {
            "id": "enf_fc04_7",
            "front": "Khác biệt rất nhỏ: ...... cheaper",
            "back": "slightly / a bit cheaper"
          },
          {
            "id": "enf_fc04_8",
            "front": "Nói \"gấp đôi\" với big",
            "back": "B is twice as big as A."
          },
          {
            "id": "enf_fc04_9",
            "front": "Cozy và cramped khác nhau thế nào?",
            "back": "nhỏ mà ấm cúng / nhỏ và chật chội"
          },
          {
            "id": "enf_fc04_10",
            "front": "Từ dẫn để quay lại chuyện chính hoặc kết thư",
            "back": "Anyway, ..."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i04_quiz",
      "moduleId": "enf_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 4: Places and homes (10 câu • 12 phút)",
      "summary": "Kiểm tra từ chỉ lượng, danh từ ghép, so sánh, mô tả nhà và e-mail thân mật.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enf_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: There isn't ...... light in this room to read.",
            "options": [
              {
                "id": "a",
                "text": "enough"
              },
              {
                "id": "b",
                "text": "many"
              },
              {
                "id": "c",
                "text": "few"
              },
              {
                "id": "d",
                "text": "plenty"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Light không đếm được, câu nói về việc chưa đủ: enough.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "enf_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Ai không hài lòng về khu phố của mình?",
            "options": [
              {
                "id": "a",
                "text": "\"There are a few nice parks near me.\""
              },
              {
                "id": "b",
                "text": "\"There are very few buses in the evening.\""
              },
              {
                "id": "c",
                "text": "\"There's plenty of parking.\""
              },
              {
                "id": "d",
                "text": "\"There's hardly any crime.\""
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Very few mang ý tiêu cực: ít hơn mong muốn. Hardly any crime là điều tốt.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "enf_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: We were stuck in a ...... for two hours.",
            "options": [
              {
                "id": "a",
                "text": "jam traffic"
              },
              {
                "id": "b",
                "text": "traffics jam"
              },
              {
                "id": "c",
                "text": "traffic jam"
              },
              {
                "id": "d",
                "text": "jam of traffics"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Danh từ ghép: danh từ chỉ loại đứng trước, ở số ít.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "enf_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Phòng A giá 300 đô la, phòng B giá 290 đô la. Câu nào chính xác nhất?",
            "options": [
              {
                "id": "a",
                "text": "Room B is by far the cheapest."
              },
              {
                "id": "b",
                "text": "Room B is much cheaper than room A."
              },
              {
                "id": "c",
                "text": "Room B is as expensive as room A."
              },
              {
                "id": "d",
                "text": "Room B is slightly cheaper than room A."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chênh 10 trên 300, chỉ khoảng 3%: slightly.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "enf_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "My new place is more quiet than the old one much."
              },
              {
                "id": "b",
                "text": "My new place is far quieter than the old one."
              },
              {
                "id": "c",
                "text": "My new place is very quieter than the old one."
              },
              {
                "id": "d",
                "text": "My new place is as quiet than the old one."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Trước so sánh hơn dùng much, far, a lot, không dùng very.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "enf_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Căn phòng \"cramped\" là căn phòng thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Không đủ chỗ"
              },
              {
                "id": "b",
                "text": "Sáng và thoáng"
              },
              {
                "id": "c",
                "text": "Mới và hiện đại"
              },
              {
                "id": "d",
                "text": "Rẻ và sạch"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cramped là chật chội, trái với spacious.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "enf_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Bạn viết cho bạn thân. Câu mở đầu nào hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Dear Madam, I am writing to inform you of my news."
              },
              {
                "id": "b",
                "text": "To whom it may concern:"
              },
              {
                "id": "c",
                "text": "I would like to request information about your life."
              },
              {
                "id": "d",
                "text": "Hey Mai! Sorry I haven't written for ages."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Bạn bè dùng lời chào ngắn, dạng rút gọn và giọng nói chuyện.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "enf_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: \"… and then the lift broke again. ...... , I'm tired of talking about my building! How are you?\"",
            "options": [
              {
                "id": "a",
                "text": "By far"
              },
              {
                "id": "b",
                "text": "For instance"
              },
              {
                "id": "c",
                "text": "Anyway"
              },
              {
                "id": "d",
                "text": "First of all"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Anyway đóng chuyện cũ và chuyển sang chuyện khác.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "enf_q04_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Lake House: 90 square meters, 600 dollars. Old Town Flat: 45 square meters, 600 dollars. Station Loft: 45 square meters, 450 dollars.\" Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "The Lake House is twice as big as the Old Town Flat."
              },
              {
                "id": "b",
                "text": "The Station Loft is the most expensive."
              },
              {
                "id": "c",
                "text": "The Old Town Flat is slightly bigger than the Station Loft."
              },
              {
                "id": "d",
                "text": "The Lake House is more expensive than the Old Town Flat."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "90 = 2 × 45. Hai căn đầu cùng giá, hai căn sau cùng diện tích.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "enf_q04_10",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"The new park is lovely, but it closes at six. Most people here finish work at half past five.\" Vấn đề của công viên là gì?",
            "options": [
              {
                "id": "a",
                "text": "It is too far from the offices."
              },
              {
                "id": "b",
                "text": "Working people have very little time to use it."
              },
              {
                "id": "c",
                "text": "It has too few trees."
              },
              {
                "id": "d",
                "text": "It is not as nice as the old one."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tan làm lúc 5 giờ 30, công viên đóng lúc 6 giờ, chỉ còn 30 phút.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 4"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i05_ifwhen",
      "moduleId": "enf_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: \"If I have money\" hay \"when I have money\"? Nói về tiền, điều kiện và thời điểm",
      "summary": "Từ vựng tài chính cá nhân, câu điều kiện 0 và 1, mệnh đề thời gian với when, as soon as, until, unless.",
      "externalUrl": "https://www.youtube.com/watch?v=ZYdIhPgIDkg",
      "contentText": "> Câu hỏi của bài: **hai người nợ bạn tiền. Người này nói \"I'll pay you back if I get my salary\", người kia nói \"I'll pay you back when I get my salary\". Bạn nên lo về ai?**\n\nHọc xong bài này, bạn nói về quy tắc luôn đúng, về kết quả có thể xảy ra và về việc sẽ làm sau khi một việc khác xong *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 5A, trang 40 và 41.*\n\n## 1. Từ vựng về tiền\n\n| Từ | Nghĩa | Ví dụ |\n| :--- | :--- | :--- |\n| income / expenses | thu nhập / chi phí | My **expenses** are higher than my **income**. |\n| a budget | ngân sách | We're on a tight **budget** this month. |\n| savings | tiền tiết kiệm | She used her **savings** to open a shop. |\n| a loan, interest | khoản vay, lãi | The bank charges 9% **interest** on the **loan**. |\n| in debt | đang mắc nợ | He's been **in debt** since college. |\n| get by | xoay xở đủ sống | We don't earn much, but we **get by**. |\n| treat yourself to | tự thưởng | I **treated myself to** a massage. |\n\n## 2. Điều kiện loại 0 và loại 1\n\n| | Loại 0: luôn đúng | Loại 1: có thể xảy ra |\n| :--- | :--- | :--- |\n| Công thức | If + hiện tại, hiện tại | If + hiện tại, **will / can / might** + động từ gốc |\n| Ví dụ | If you **pay** late, the bank **charges** a fee. | If you **pay** today, you**'ll save** 10%. |\n| Kiểm tra | thay *if* bằng *every time* vẫn đúng | nói về **một** lần sắp tới |\n\nKết quả cũng có thể là **lời khuyên hoặc mệnh lệnh**: *If the shoes don't fit,* **take** *them back.*\n\n## 3. Mệnh đề thời gian trong tương lai\n\nSau **when, as soon as, before, after, until, unless** cũng dùng **hiện tại**, không dùng *will*, dù nói về tương lai.\n\n| Từ nối | Ý nghĩa | Ví dụ |\n| :--- | :--- | :--- |\n| if | có thể xảy ra, có thể không | **If** I get the job, I'll celebrate. |\n| when | chắc chắn xảy ra | **When** I get home, I'll call you. |\n| as soon as | ngay sau đó | I'll pay **as soon as** the bank opens. |\n| until | tiếp tục cho đến lúc đó | I won't buy it **until** the price drops. |\n| unless | = if … not, trừ khi | You'll be in debt **unless** you spend less. |\n\nĐó là lời đáp cho câu hỏi đầu bài: người nói **if** I get my salary. *If* nghĩa là chính người đó cũng không chắc sẽ có lương. *When* nghĩa là chỉ còn chờ đến ngày.\n\n> [!EXAMPLE] Ví dụ 1: Ba lời khuyên trước khi tiêu tiền\n> *\"I'm not a financial expert, but I've made a lot of mistakes, so here's what works for me.*\n> *First,* **if** *I* **want** *something expensive, I* **wait** *for three days. Most of the time, I* **forget** *about it.*\n> *Second, I never go shopping* **when** *I***'m** *hungry or sad.* **If** *I* **do***, I* **come** *home with things that I don't need.*\n> *Third, I move some money into my savings* **as soon as** *I* **get** *paid. I won't touch it* **unless** *there***'s** *an emergency.*\n> *This year I'm saving for a camera.* **If** *I* **keep** *going, I***'ll have** *enough by June. And* **when** *I* **buy** *it, I***'ll** *probably* **treat myself to** *a nice bag for it, too!\"*\n> **Phân tích:** hai lời khuyên đầu là thói quen nên dùng loại 0. Đoạn cuối nói về năm nay nên dùng loại 1. Không có *will* nào đứng ngay sau *if, when, as soon as*.\n\n> [!EXAMPLE] Ví dụ 2: Mặc cả với bản thân\n> **Linh:** Are you still thinking about that phone?\n> **Omar:** Yes, but I won't buy it **until** I **finish** paying for my laptop.\n> **Linh:** Good for you! When will that be?\n> **Omar:** In April, **if** nothing **goes** wrong. And you? Did you make a **budget**?\n> **Linh:** I did. **If** I **spend** less than my limit, I **put** the rest in a jar. **As soon as** the jar **is** full, I**'ll book** a trip to Phu Quoc.\n> **Omar:** And **unless** I **change** jobs, I**'ll be** watching your photos from my sofa!\n> **Luyện:** viết ba quy tắc tiền bạc của bạn (loại 0) và hai kế hoạch cho năm tới (loại 1 với when hoặc as soon as).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i05_opinions",
      "moduleId": "enf_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Ai đang nêu dữ kiện, ai đang nêu ý kiến? Đọc về mua sắm và dự đoán tương lai",
      "summary": "Từ vựng mua sắm, nhận ra ý kiến, even và just, dự đoán với will, be going to, may, might.",
      "externalUrl": "https://www.youtube.com/watch?v=gQbjkYwhUt8",
      "contentText": "> Câu hỏi của bài: **\"Robots will deliver your groceries.\" và \"Robots might deliver your groceries.\" Nếu bạn là nhà báo và chỉ có một cuộc thử nghiệm nhỏ làm bằng chứng, bạn viết câu nào?**\n\nHọc xong bài này, bạn tách dữ kiện khỏi ý kiến trong một bài báo, và dự đoán với mức chắc chắn đúng với bằng chứng *(CLO1, CLO2, CLO3)*.\n\n*Dùng cùng giáo trình, bài 5B và 5C, trang 42 đến 45.*\n\n## 1. Từ vựng mua sắm\n\n*browse* (xem lướt hàng), *compare prices* (so giá), *add to the cart* (cho vào giỏ), *a special offer* (ưu đãi), *a brand* (thương hiệu), *a queue / a line* (hàng người xếp), *an impulse buy* (món mua bốc đồng), *be worth it* (đáng tiền), *a waste of money* (phí tiền).\n\n## 2. Dữ kiện hay ý kiến?\n\nDữ kiện **kiểm tra được**, ý kiến thì **không**. Khi đọc, tìm ba dấu hiệu của ý kiến:\n\n1. **Cụm mở đầu:** *I think, in my view, critics say, for many people*.\n2. **Tính từ đánh giá:** *crazy, wonderful, unfair, worth it*.\n3. **Should và need to:** *Stores should close on Sundays.*\n\n**Even và just** cũng lộ thái độ: *He bought* **even** *a third TV* (người viết thấy quá đáng), *It costs* **just** *ten dollars* (người viết thấy rẻ). Bỏ hai chữ này đi, dữ kiện vẫn vậy nhưng thái độ biến mất.\n\n> [!EXAMPLE] Ví dụ 1: Ngày mua sắm lớn nhất năm\n> *\"On the Friday after Thanksgiving, stores in the United States offer big discounts. The sales now* **last** *for days and have spread to many other countries.* **(1)**\n> *For some families, it's a tradition. '***We even bring** *breakfast,' says Dolores, who waits outside a mall every year. '***It's worth it**.' **(2)**\n> *Others disagree. '***It's crazy***,' says Ivan, a store worker. 'People buy things that they* **don't need***, and staff work all night.* **Stores should** *give us that day off.'* **(3)**\n> *Before you join the line, check the price history online. Some items* **were cheaper** *a month earlier.\"* **(4)**\n> **Đáp án:** (1) và (4) là điều kiểm tra được. (2) và (3) là ý kiến: *worth it, crazy, should*. Nhân vật trong bài là giả định.\n\n## 3. Dự đoán với mức chắc chắn\n\n| Chắc bao nhiêu? | Dạng | Ví dụ |\n| :--- | :--- | :--- |\n| có dấu hiệu rõ | be going to | Look at that line! We**'re going to wait** for hours. |\n| tin chắc | will (definitely) | Online sales **will definitely grow**. |\n| khá chắc | will probably / probably won't | Cash **probably won't disappear** soon. |\n| có thể | may / might / could | Small stores **may** change into showrooms. |\n| có thể không | may not / might not | We **might not** need wallets. |\n\nĐó là lời đáp cho câu hỏi đầu bài: *Robots* **might** *deliver*. Một thử nghiệm nhỏ chỉ đủ cho *might* hoặc *may*. Viết *will* là hứa nhiều hơn điều bạn biết.\n\n**Vị trí của trạng từ:** *will* **probably** *go*, nhưng **probably** *won't go*. *Maybe* đứng đầu câu: **Maybe** *they'll come*, đừng nhầm với *may be*.\n\n> [!EXAMPLE] Ví dụ 2: Cửa hàng năm 2040\n> **Host:** Will there still be stores in twenty years?\n> **Dr. Amari:** **Definitely**. People like to touch things. But they**'ll probably be** smaller, and you **might not** see any cashiers.\n> **Host:** What about clothes?\n> **Dr. Amari:** You **may** try them on in a mirror that knows your size. Some stores are testing this now, so I think it**'s going to happen** quite soon.\n> **Host:** And will robots bring our shopping?\n> **Dr. Amari:** They **could**. But my own robot vacuum still gets stuck under the sofa, so I **probably won't** throw away my shopping bag!\n> **Phân tích:** chuyên gia giảm mức chắc chắn khi bằng chứng yếu đi: definitely, probably, going to (đã thử nghiệm), may, could.\n\n> [!TIP] Góc nhìn Việt Nam\n> Từ năm 2026, ngày **12 tháng 12** là Ngày Thương mại điện tử Quốc gia theo Nghị định 248/2026/NĐ-CP. Báo Đầu tư bản tiếng Anh (VIR, 11/12/2026) cho biết doanh thu bán lẻ trực tuyến năm 2025 khoảng **31 tỷ** đô la và **ước tính** năm 2026 đạt 37,2 đến 37,8 tỷ. Con số thứ nhất là việc đã qua, con số thứ hai là dự báo, nên tiếng Anh phải khác nhau: *Online sales* **reached** *about 31 billion dollars in 2025. They* **are expected to** *reach over 37 billion in 2026.*\n> Nguồn: [Vietnam Investment Review, 11/12/2026 (tiếng Anh)](https://vir.com.vn/vietnam-launches-first-national-e-commerce-day-167103.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i05_return",
      "moduleId": "enf_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Đổi trả hàng tại quầy: nói rõ lỗi, giữ lịch sự và ra về với kết quả",
      "summary": "Mô tả lỗi, năm bước tại quầy, đề xuất cách xử lý và ứng biến khi bị từ chối.",
      "externalUrl": "https://www.youtube.com/watch?v=-aN47P5KlII",
      "contentText": "> Câu hỏi của bài: **nhân viên hỏi \"What seems to be the problem?\" Bạn chỉ nói được \"It's broken.\" Nhân viên còn phải hỏi thêm bao nhiêu câu nữa?**\n\nHọc xong bài này, bạn giải thích lỗi của món hàng, yêu cầu đổi hoặc hoàn tiền, và thương lượng khi cửa hàng nói không *(CLO3, CLO4, CLO8)*.\n\n*Dùng cùng giáo trình, bài 5D, trang 46 và 47. Ở cấp độ 4 bạn đã viết e-mail khiếu nại, bài này là phiên bản nói.*\n\n## 1. Mô tả lỗi\n\n| Lỗi | Câu nói |\n| :--- | :--- |\n| không hoạt động | It won't turn on. / It keeps turning off. |\n| hư hỏng | There's a crack in the screen. / The zipper is stuck. |\n| thiếu bộ phận | There's a button missing. / The charger wasn't in the box. |\n| sai cỡ, sai màu | It's a size too small. / I ordered the blue one. |\n| không như quảng cáo | The label says waterproof, but it leaks. |\n\nĐó là lời đáp cho câu hỏi đầu bài: ít nhất **bốn** câu nữa (hỏng chỗ nào, từ khi nào, mua lúc nào, bạn muốn gì). Hãy nói hết bốn điều đó trong hai câu đầu.\n\n**Won't và keep:** *It* **won't** *start* nghĩa là máy *không chịu* chạy, không phải tương lai. *It* **keeps** *stopping* nghĩa là lỗi lặp đi lặp lại.\n\n## 2. Năm bước tại quầy\n\n| Bước | Khách | Nhân viên |\n| :--- | :--- | :--- |\n| 1. Mở lời | Hi, I'd like to return this, please. | Sure. What seems to be the problem? |\n| 2. Nêu lỗi | I bought it on Monday, and it won't turn on. | Do you have the receipt? |\n| 3. Yêu cầu | Yes, here it is. Could I get a refund? | Would you like to exchange it, or…? |\n| 4. Chốt | I'd prefer a refund, if possible. | No problem. I'll put it back on your card. |\n| 5. Xác nhận | How long will that take? | Three to five days. |\n\n> [!EXAMPLE] Ví dụ 1: Chiếc máy pha cà phê bướng bỉnh\n> **Clerk:** Good morning. How can I help?\n> **Binh:** Hi. I**'d like to return** this coffee maker. I bought it **last Saturday**, and it **keeps turning off** after ten seconds.\n> **Clerk:** I'm sorry about that. Do you have the receipt?\n> **Binh:** Yes, right here. I've tried two different outlets, so **I don't think** it's the electricity.\n> **Clerk:** Hmm. This was a sale item, so **I'm afraid** we can't give you a refund.\n> **Binh:** I understand, but it was faulty **when** I opened the box. **Would it be possible to** exchange it for the same model?\n> **Clerk:** Let me check with my manager… Yes, that's fine. **If** this one **has** the same problem, **bring** it back and we**'ll refund** you.\n> **Binh:** **So**, just to check: if it stops again, I'll get my money back?\n> **Clerk:** That's right. I'll write it on your receipt.\n> **Phân tích:** khi bị từ chối hoàn tiền, Binh không lớn tiếng mà thừa nhận, nêu dữ kiện, rồi đề nghị một phương án khác. Cuối cùng anh nhắc lại thỏa thuận.\n\n## 3. Khi câu trả lời là \"không\"\n\n- **Hỏi lý do:** *Could you tell me why?* / *Is that the store's policy?*\n- **Đưa phương án khác:** *In that case, could I get store credit?* / *Would it be possible to have it repaired?*\n- **Xin gặp người có quyền:** *Could I speak to the manager, please?*\n- **Giữ giọng xuống ở cuối câu yêu cầu.** Giọng lên gắt nghe như đang trách.\n\n> [!EXAMPLE] Ví dụ 2: Đọc chính sách đổi trả\n> *\"Items may be returned* **within** *30 days* **with** *a receipt.* **Unless** *the item is faulty, we* **can only** *offer an exchange. Underwear and earrings* **cannot** *be returned.\"*\n> (1) Áo khoác không vừa, 20 ngày, có hóa đơn → **đổi**, không hoàn tiền.\n> (2) Tai nghe hỏng, 10 ngày, có hóa đơn → được **hoàn tiền** vì hàng lỗi.\n> **Mẹo TOEIC:** chữ *unless* và *only* thường là nơi giấu đáp án của câu hỏi về chính sách.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Will sau if và when:** *When I will get paid, …* sai, phải là *When I* **get** *paid, …*\n> **Unless + not:** *unless you don't hurry* sai, phải là *unless you* **hurry** hoặc *if you* **don't** *hurry*.\n> **Might to:** *It might to rain* sai, phải là *It* **might rain**.\n> **Maybe và may be:** *It maybe expensive* sai, phải là *It* **may be** *expensive* hoặc **Maybe** *it's expensive*.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Điền if, when, unless, until hoặc as soon as: *I'll wait here ...... you come back. / You won't get a refund ...... you have the receipt. / ...... it rains tomorrow, we'll shop online. / Call me ...... you land. I'll be worried!*\n2. Xếp từ chắc nhất đến ít chắc nhất: *They might close. / They'll definitely close. / They'll probably close.*\n3. Dữ kiện hay ý kiến? *The sale starts at 6 a.m. / The prices are unfair. / Stores should open later. / The bag costs 40 dollars.*\n4. Đóng vai: trả lại một món hàng bị lỗi. Nhân viên phải từ chối một lần. Ghi âm và kiểm tra đủ năm bước chưa.\n\n*Đáp án: (1) until, unless, If, as soon as. (2) They'll definitely close. They'll probably close. They might close. (3) dữ kiện, ý kiến, ý kiến, dữ kiện. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Conditionals, zero, first and second](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/conditionals-zero-first-second).\n- [British Council LearnEnglish: Future, degrees of certainty](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/future-degrees-certainty).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i05_fc",
      "moduleId": "enf_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 5: Money and shopping (10 thẻ)",
      "summary": "Tiền bạc, câu điều kiện, mệnh đề thời gian, dự đoán và đổi trả hàng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enf_fc05_1",
            "front": "\"If I get paid\" và \"when I get paid\" khác nhau thế nào?",
            "back": "chưa chắc / chắc chắn sẽ có"
          },
          {
            "id": "enf_fc05_2",
            "front": "Sau as soon as, until, unless dùng thì nào để nói về tương lai?",
            "back": "Hiện tại: as soon as I arrive"
          },
          {
            "id": "enf_fc05_3",
            "front": "Unless nghĩa là gì?",
            "back": "if ... not"
          },
          {
            "id": "enf_fc05_4",
            "front": "Income và expenses",
            "back": "tiền vào / tiền ra"
          },
          {
            "id": "enf_fc05_5",
            "front": "Sống vừa đủ, không dư",
            "back": "get by"
          },
          {
            "id": "enf_fc05_6",
            "front": "Món mua bốc đồng, không định trước",
            "back": "an impulse buy"
          },
          {
            "id": "enf_fc05_7",
            "front": "Dự đoán: chắc khoảng 80%",
            "back": "It will probably ..."
          },
          {
            "id": "enf_fc05_8",
            "front": "Dự đoán: có thể, chưa rõ",
            "back": "It may / might / could ..."
          },
          {
            "id": "enf_fc05_9",
            "front": "\"It won't turn on\" nghĩa là gì?",
            "back": "Bật mãi không lên (không phải tương lai)"
          },
          {
            "id": "enf_fc05_10",
            "front": "Nói rằng máy cứ tắt đi tắt lại",
            "back": "It keeps turning off."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i05_quiz",
      "moduleId": "enf_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 5: Money and shopping (10 câu • 12 phút)",
      "summary": "Kiểm tra từ vựng tiền bạc, câu điều kiện, dự đoán, ý kiến và đổi trả hàng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enf_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I'll text you as soon as I ...... to the hotel.",
            "options": [
              {
                "id": "a",
                "text": "will get"
              },
              {
                "id": "b",
                "text": "got"
              },
              {
                "id": "c",
                "text": "get"
              },
              {
                "id": "d",
                "text": "am going to get"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Sau as soon as dùng hiện tại để nói về tương lai.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "enf_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: We'll miss the sale ...... we leave right now.",
            "options": [
              {
                "id": "a",
                "text": "unless"
              },
              {
                "id": "b",
                "text": "if"
              },
              {
                "id": "c",
                "text": "when"
              },
              {
                "id": "d",
                "text": "as soon as"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trừ khi đi ngay thì mới kịp: unless.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "enf_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào nói về một quy luật luôn đúng?",
            "options": [
              {
                "id": "a",
                "text": "If the store has my size, I'll buy it."
              },
              {
                "id": "b",
                "text": "If you don't pay on time, the bank charges a fee."
              },
              {
                "id": "c",
                "text": "If I see her, I'll tell her."
              },
              {
                "id": "d",
                "text": "If it's cheap tomorrow, I might get two."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hai vế cùng ở hiện tại đơn: điều kiện loại 0.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "enf_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Người nói chắc chắn nhất trong câu nào?",
            "options": [
              {
                "id": "a",
                "text": "The shop may close next year."
              },
              {
                "id": "b",
                "text": "The shop could close next year."
              },
              {
                "id": "c",
                "text": "The shop will probably close next year."
              },
              {
                "id": "d",
                "text": "The shop will definitely close next year."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Will definitely là mức chắc chắn cao nhất.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "enf_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là ý kiến, không phải dữ kiện?",
            "options": [
              {
                "id": "a",
                "text": "The store opened in 1998."
              },
              {
                "id": "b",
                "text": "More than 200 people work there."
              },
              {
                "id": "c",
                "text": "It closes at nine on Sundays."
              },
              {
                "id": "d",
                "text": "It's the most beautiful store in the city."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "\"Most beautiful\" là đánh giá, không kiểm tra được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "enf_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "\"It took them just five minutes to fix my phone.\" Từ just cho thấy điều gì?",
            "options": [
              {
                "id": "a",
                "text": "The speaker is angry about the time."
              },
              {
                "id": "b",
                "text": "It happened a moment ago."
              },
              {
                "id": "c",
                "text": "The speaker thinks that was fast."
              },
              {
                "id": "d",
                "text": "The phone still doesn't work."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Just + số lượng nghĩa là chỉ có, và người nói thấy ít.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "enf_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Màn hình bị nứt. Bạn nói gì ở cửa hàng?",
            "options": [
              {
                "id": "a",
                "text": "There's a crack in the screen."
              },
              {
                "id": "b",
                "text": "The screen is missing."
              },
              {
                "id": "c",
                "text": "The screen is a size too small."
              },
              {
                "id": "d",
                "text": "The screen keeps cracking on."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Crack là vết nứt: There's a crack in…",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "enf_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Nhân viên nói: \"I'm afraid we can't give refunds on sale items.\" Câu đáp nào khéo nhất?",
            "options": [
              {
                "id": "a",
                "text": "That's stupid. Give me my money."
              },
              {
                "id": "b",
                "text": "I understand. In that case, would it be possible to exchange it?"
              },
              {
                "id": "c",
                "text": "OK, bye."
              },
              {
                "id": "d",
                "text": "I will never pay for anything again."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Thừa nhận, rồi đề nghị một phương án khác.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "enf_q05_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Return any item within 14 days. Unless it is faulty, you will receive store credit, not cash.\" Bạn trả một chiếc váy không vừa sau 5 ngày. Bạn nhận được gì?",
            "options": [
              {
                "id": "a",
                "text": "Nothing"
              },
              {
                "id": "b",
                "text": "Cash"
              },
              {
                "id": "c",
                "text": "Store credit"
              },
              {
                "id": "d",
                "text": "A new dress for free"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Váy không lỗi nên thuộc phần unless: chỉ được điểm mua hàng tại cửa hàng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "enf_q05_10",
            "type": "SINGLE_CHOICE",
            "content": "Thu nhập 600 đô la, chi phí 540 đô la mỗi tháng. Nếu giữ như vậy, sau bao lâu có 300 đô la tiết kiệm?",
            "options": [
              {
                "id": "a",
                "text": "In 3 months"
              },
              {
                "id": "b",
                "text": "In 6 months"
              },
              {
                "id": "c",
                "text": "In 10 months"
              },
              {
                "id": "d",
                "text": "In 5 months"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "600 - 540 = 60 mỗi tháng, 300 : 60 = 5 tháng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 5"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i05_prototype",
      "moduleId": "enf_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, nhóm: Bản mẫu, phỏng vấn khách hàng, bảng tính tiền",
      "summary": "Tuần 2 đến 5: chọn một nhóm khách hàng có thật, phỏng vấn ít nhất tám người, làm bản mẫu, cho dùng thử và tính điểm hòa vốn.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để kiểm tra phép tính, làm hình minh họa và đặt câu hỏi thử. Ý tưởng, lời kể của khách hàng và phần nói phải do nhóm làm. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 6 người, tuần 2 đến tuần 5. Chuẩn bị **bản mẫu, phỏng vấn khách hàng và bảng tính tiền** cho sản phẩm sẽ thuyết trình ở tuần 7 *(CLO3, CLO5, CLO7, CLO8)*:\n\n1. **Chọn một nhóm khách hàng có thật** (tuần 2): người làm ca đêm, sinh viên ở trọ, người nuôi mèo, tiểu thương ở chợ. Viết ba câu tả họ bằng mệnh đề quan hệ và từ chỉ lượng.\n2. **Phỏng vấn ít nhất tám người** (tuần 3) bằng năm câu hỏi của Bài 7.1. Xin phép trước khi ghi âm. Viết lại câu chuyện của **một** người trong 80 từ, đổi tên người đó.\n3. **Bảng theo dõi** (tuần 3 đến 5): việc, người làm, hạn, tình trạng (*done, in progress, not started*).\n4. **Bản mẫu và bảng tính tiền** (tuần 5): hình vẽ, mô hình, thực đơn hoặc trang thử có nhãn tiếng Anh, cho ít nhất năm người dùng thử. Lập bảng gồm chi phí cố định, chi phí mỗi sản phẩm, giá bán và **điểm hòa vốn**, rồi viết ba câu điều kiện giải thích bảng đó.\n5. **Góp ý:** nhận nhận xét của một nhóm khác và viết ba điều sẽ sửa bằng *be going to*.\n6. **Nối với nghề:** ba câu tiếng Anh về việc sản phẩm này liên quan thế nào đến ngành bạn đang học.\n\n**Trước khi nộp, hãy tự kiểm tra:** ai cũng có việc trong bảng chưa, chữ tiếng Anh trên bản mẫu đã đúng chính tả chưa, hình lấy từ nơi khác đã ghi nguồn chưa.\n\n**Cách nộp:** một thành viên nộp thay cả nhóm, dán đường dẫn đến thư mục hoặc trang chiếu (cho phép xem), kèm danh sách thành viên và việc của từng người.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Phỏng vấn và khách hàng",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Hỏi về việc đã xảy ra, có ít nhất tám người thật, mô tả khách hàng cụ thể."
          },
          {
            "criterion": "Tiếng Anh trên bản mẫu và phần tiền",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Nhãn và hướng dẫn viết đúng; phép tính hòa vốn đúng và được nói thành câu điều kiện."
          },
          {
            "criterion": "Làm việc nhóm",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Bảng theo dõi đủ việc, người, hạn, tình trạng; ai cũng đóng góp."
          },
          {
            "criterion": "Liên hệ nghề nghiệp",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Ba câu tiếng Anh nối sản phẩm với ngành học."
          },
          {
            "criterion": "Đúng quy định",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Đúng hạn từng mốc, ghi nguồn hình và phần có AI hỗ trợ."
          }
        ]
      },
      "estimatedMinutes": 240,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i06_career",
      "moduleId": "enf_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: \"I've worked in a bank\" và \"I worked in a bank\": kể con đường nghề nghiệp cho đúng",
      "summary": "Từ vựng nghề nghiệp, hiện tại hoàn thành và quá khứ đơn, already, yet, recently, just.",
      "externalUrl": "https://www.youtube.com/watch?v=T09u75kiKGc",
      "contentText": "> Câu hỏi của bài: **trong buổi phỏng vấn, An nói \"I was a team leader for two years\", còn Bao nói \"I've been a team leader for two years\". Ai đang là trưởng nhóm?**\n\nHọc xong bài này, bạn kể kinh nghiệm học tập và làm việc, biết lúc nào mở đầu bằng hiện tại hoàn thành và lúc nào chuyển sang quá khứ đơn *(CLO1, CLO2, CLO8)*.\n\n*Dùng cùng giáo trình, bài 6A, trang 48 và 49.*\n\n## 1. Từ vựng nghề nghiệp\n\n| Cụm từ | Nghĩa |\n| :--- | :--- |\n| apply for a job | nộp đơn xin việc |\n| get promoted | được thăng chức |\n| get a raise | được tăng lương |\n| quit / resign | nghỉ việc (thân mật / trang trọng) |\n| get fired / be laid off | bị đuổi vì lỗi / bị cắt giảm |\n| change careers | đổi nghề |\n| work freelance | làm tự do |\n| run a business | điều hành doanh nghiệp |\n\n**Cẩn thận:** *fired* là do lỗi của người lao động, còn *laid off* là do công ty cắt giảm. Nhầm hai từ này trong phỏng vấn rất tai hại.\n\n## 2. Hai thì, hai cách nhìn\n\n| Hiện tại hoàn thành | Quá khứ đơn |\n| :--- | :--- |\n| nối với **bây giờ** | đã **khép lại** |\n| không nói lúc nào | có mốc: in 2022, last year, when I was 20 |\n| I**'ve worked** in three countries. | I **worked** in Laos in 2022. |\n| She**'s been** a nurse for ten years. (vẫn đang làm) | She **was** a nurse for ten years. (giờ không còn) |\n\nĐó là lời đáp cho câu hỏi đầu bài: **Bao**. *I've been* kéo dài đến lúc nói. *I was* cho biết vai trò của An đã kết thúc.\n\n**Quy tắc \"mở rồi đóng\":** mở đề tài bằng hiện tại hoàn thành, rồi chuyển ngay sang quá khứ đơn khi kể chi tiết. \"**Have** *you ever* **managed** *people?\" \"Yes, I* **have***. I* **led** *a team of six in 2023.\"*\n\n- **already** (sớm hơn mong đợi): *I've* **already** *sent my resume.*\n- **yet** (câu hỏi, phủ định, cuối câu): *Have they called you* **yet**?\n- **just** (vài phút trước) và **recently, lately** (dạo gần đây): *I've* **recently** *changed departments.*\n\n> [!EXAMPLE] Ví dụ 1: Đổi nghề ở tuổi bốn mươi\n> **Interviewer:** So, Ms. Trinh, you**'ve had** an interesting career.\n> **Trinh:** Thank you. I**'ve worked** in three very different fields. I **started** as an accountant in 2008, and I **got promoted** twice.\n> **Interviewer:** Why **did** you **leave**?\n> **Trinh:** I **was laid off** in 2020, when the company **closed** its local office. That **was** hard, but it **gave** me time to think. I **took** a design course, and I**'ve been** a designer **since** 2021.\n> **Interviewer:** **Have** you **worked** with clients from other countries **yet**?\n> **Trinh:** Yes, I **have**. Last year I **designed** a website for a hotel in Portugal. They**'ve already asked** me to do another one.\n> **Phân tích:** ba lần Trinh mở bằng hiện tại hoàn thành rồi đóng bằng quá khứ đơn có mốc: 2008, 2020, last year.\n\n> [!EXAMPLE] Ví dụ 2: Bảng tiến độ tìm việc\n> *I***'ve** **already** **updated** *my resume. I* **did** *it on Monday.*\n> *I***'ve** **just** **sent** *my third application. I* **clicked** *\"send\" two minutes ago.*\n> *I* **haven't heard** *from the first company* **yet***, but the second one* **called** *yesterday.*\n> **Luyện:** viết bảng tương tự cho một mục tiêu của bạn: một câu already, một câu just, một câu yet, mỗi câu kèm chi tiết ở quá khứ đơn nếu có.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i06_learning",
      "moduleId": "enf_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Đang học bao lâu, đã học được bao nhiêu? Nghe chi tiết và nói về quá trình",
      "summary": "Nghe thông tin cụ thể, từ vựng giáo dục, hiện tại hoàn thành tiếp diễn và đơn.",
      "externalUrl": "https://www.youtube.com/watch?v=YwY1SvH3Mp8",
      "contentText": "> Câu hỏi của bài: **bạn cùng phòng nói \"I've read your book.\" hoặc \"I've been reading your book.\" Câu nào cho phép bạn hỏi ngay về đoạn kết?**\n\nHọc xong bài này, bạn nghe đúng con số, tên và lý do, và phân biệt một việc đang làm dở với một việc đã có kết quả *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 6B và 6C, trang 50 đến 53.*\n\n## 1. Nghe thông tin cụ thể\n\n1. **Đọc câu hỏi trước** và viết bên cạnh **loại** thông tin cần nghe: số, nơi, lý do, cảm xúc.\n2. **Chờ từ nhấn:** người nói nhấn vào danh từ, số và từ phủ định. *I* **didn't** *like the job. I liked the* **people**.\n3. **Cẩn thận với bản sửa:** *It pays twenty, no, sorry, twenty-***two** *dollars an hour.* Đáp án là con số **sau** cùng.\n\n## 2. Từ vựng giáo dục\n\n*take an exam* (dự thi, chưa biết đậu hay rớt), *pass / fail an exam* (đậu / rớt), *get good grades* (điểm cao), *attend classes* (đi học), *hand in an assignment* (nộp bài), *miss a deadline* (trễ hạn), *drop out* (bỏ học), *graduate from* (tốt nghiệp), *a degree in* (bằng về ngành), *a scholarship* (học bổng), *tuition fees* (học phí).\n\n**Bẫy của người Việt:** *take an exam* chỉ là *đi thi*. *I took the exam* **không** có nghĩa là đã đậu. Muốn nói đậu, dùng *I* **passed**.\n\n## 3. Hiện tại hoàn thành tiếp diễn\n\n**Công thức:** have / has + **been** + V-ing. Khi nói, *been* rất nhẹ, nghe như /bin/.\n\n| | Tiếp diễn: **quá trình** | Đơn: **kết quả** |\n| :--- | :--- | :--- |\n| Câu hỏi | How **long** have you been writing? | How **many** pages have you written? |\n| Hoàn tất chưa? | I've been reading your book. (chưa xong) | I've read your book. (xong rồi) |\n| Dấu vết | You're red! **Have** you **been running**? | You look different. **Have** you **cut** your hair? |\n| Động từ trạng thái | không dùng | I**'ve known** her for years. |\n\nĐó là lời đáp cho câu hỏi đầu bài: *I***'ve read** *your book*. Câu kia cho thấy bạn cùng phòng còn đang đọc, nên đừng tiết lộ đoạn kết!\n\n> [!EXAMPLE] Ví dụ 1: Học một nghề ở tuổi hai mươi hai\n> **Host:** Today I'm talking to Kien, who **has been training** as a chef for eighteen months. How's it going?\n> **Kien:** Great, but my feet hurt! I**'ve been standing** since six this morning.\n> **Host:** **How many** dishes **have** you **learned** so far?\n> **Kien:** About forty. And I**'ve burned** at least ten of them.\n> **Host:** You were at university before, right?\n> **Kien:** Yes, I **studied** economics for two years, but I **dropped out**. My parents weren't happy. They**'ve been asking** me to go back ever since!\n> **Host:** And will you?\n> **Kien:** Maybe one day. I**'ve been saving** for a small restaurant, and I**'ve** already **saved** fifteen, no, sorry, **sixteen** thousand dollars.\n> **Phân tích:** *been training, been standing, been saving*: quá trình còn tiếp. *Learned forty, burned ten, saved sixteen thousand*: đếm được kết quả nên dùng dạng đơn.\n\n> [!EXAMPLE] Ví dụ 2: Báo tiến độ cho giảng viên\n> *\"We***'ve been working** *on our project for five weeks. We***'ve interviewed** *24 people and* **built** *two prototypes. This week we***'ve been testing** *the second one with students. We* **haven't finished** *the slides* **yet***, but we***'ve written** *the script.\"*\n> **Mẹo:** mở bằng *been + V-ing* để cho thấy nhóm vẫn làm đều, rồi nêu **con số** bằng dạng đơn để cho thấy kết quả.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo báo cáo của Cục Thống kê dựa trên điều tra lao động việc làm 2025, do VnExpress International dẫn lại (27/9/2026), khoảng **412.000** người Việt đã ra nước ngoài làm việc trong giai đoạn 2022 đến 2025. Tuổi trung vị của lao động đi làm ở nước ngoài là **27**, và tỷ lệ chưa kết hôn tăng từ 52% năm 2021 lên **61%** năm 2025. Hãy thử nói: *Vietnamese workers abroad* **have been getting** *younger. The number who are single* **has risen** *by nine percentage points since 2021.* Chú ý: từ 52% lên 61% là tăng 9 **điểm phần trăm**, không phải 9 phần trăm.\n> Nguồn: [VnExpress International, 27/9/2026 (tiếng Anh)](https://e.vnexpress.net/news/news/vietnamese-overseas-workers-getting-younger-5124896.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i06_coverletter",
      "moduleId": "enf_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Viết thư xin việc khiến người ta muốn mở hồ sơ của bạn",
      "summary": "Bốn đoạn của thư xin việc, bằng chứng thay cho tính từ, giới từ sau động từ, danh từ và tính từ.",
      "externalUrl": "https://www.youtube.com/watch?v=E_kWz09Etcc",
      "contentText": "> Câu hỏi của bài: **ứng viên thứ nhất viết \"I am hardworking, creative and a good team player.\" Ứng viên thứ hai viết \"Last summer I organized a book fair with twelve volunteers.\" Nhà tuyển dụng nhớ ai?**\n\nHọc xong bài này, bạn viết thư xin việc 150 đến 180 từ, đúng giọng trang trọng, có bằng chứng và đúng giới từ *(CLO1, CLO4, CLO8, CLO9)*.\n\n*Dùng cùng giáo trình, bài 6D và phần ôn tập, trang 54 đến 57.*\n\n## 1. Bốn đoạn\n\n| Đoạn | Trả lời câu hỏi | Câu mẫu |\n| :--- | :--- | :--- |\n| 1. Lý do viết | Vị trí nào, thấy ở đâu? | I am writing to apply for the position of… advertised on… |\n| 2. Kinh nghiệm | Bạn đã làm gì chứng tỏ hợp việc? | I have been studying… / Last year I organized… |\n| 3. Lý do chọn họ | Vì sao là công ty này? | I am particularly interested in… because… |\n| 4. Kết | Bước tiếp theo? | I have attached my resume. I am available for an interview… |\n\nĐó là lời đáp cho câu hỏi đầu bài: **người thứ hai**. Ai cũng viết được *hardworking*, còn một hội sách với mười hai tình nguyện viên thì có thể hỏi thêm trong buổi phỏng vấn. Quy tắc: **mỗi tính từ cần một bằng chứng**, không có bằng chứng thì bỏ tính từ.\n\n## 2. Giới từ đi cùng: học theo cụm\n\n| Sau động từ | Sau tính từ | Sau danh từ |\n| :--- | :--- | :--- |\n| apply **for** a job | interested **in** marketing | experience **in** sales |\n| work **with** children | good **at** languages | a degree **in** law |\n| deal **with** customers | responsible **for** the budget | a reason **for** applying |\n| look forward **to** meeting you | familiar **with** the software | knowledge **of** English |\n| succeed **in** winning | proud **of** my team | an interest **in** design |\n\n**Sau mọi giới từ là V-ing hoặc danh từ:** *I am responsible for* **training** *new staff*. Trong *look forward to*, chữ *to* cũng là giới từ.\n\n> [!EXAMPLE] Ví dụ 1: Thư xin việc mẫu\n> *\"Dear Ms. Alvarez,*\n> *I am writing to* **apply for** *the position of part-time event assistant, which I saw on your website on May 4.*\n> *I am a third-year student of tourism, and I* **have been working** *at weekends for a small travel company since 2024. I am* **responsible for answering** *e-mails from international guests. Last summer I* **organized** *a book fair* **with** *twelve volunteers, and more than 800 people* **came***. We* **finished** *5% under budget.*\n> *I am particularly* **interested in** *your company because you* **have** *recently* **started** *to run events without plastic. My student club* **has been doing** *the same for a year, and I would like to share what we* **have learned**.\n> *I have attached my resume. I am available for an interview on any afternoon. I* **look forward to hearing** *from you.*\n> *Sincerely,*\n> *Dang Minh Chau\"*\n> **Nhận xét:** khoảng 140 từ. Có ba con số kiểm tra được. Đoạn ba cho thấy người viết đã tìm hiểu công ty. Thư của bạn nên thêm một câu nữa về kỹ năng.\n\n> [!EXAMPLE] Ví dụ 2: Đổi tính từ thành bằng chứng\n> *I'm a good leader.* → *I* **have led** *a team of five in three group projects.*\n> *I speak English well.* → *I* **have been using** *English every day with guests* **for** *two years.*\n> *I'm a fast learner.* → *I* **learned** *your booking software in one week during my internship.*\n> *I'm very interested in your job.* → *I* **read** *your report on young travelers, and it* **changed** *how I plan tours.*\n> **Nguyên tắc trung thực:** chỉ viết điều bạn có thể kể thêm hai phút khi được hỏi. AI có thể sửa câu chữ, nhưng không được bịa kinh nghiệm thay bạn.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Hiện tại hoàn thành với mốc đã qua:** *I have graduated in 2024* sai, phải là *I* **graduated** *in 2024*.\n> **Tiếp diễn khi có số lượng:** *I've been writing three e-mails* sai, phải là *I've* **written** *three e-mails*.\n> **Thiếu giới từ:** *apply a job, graduate university* sai, phải là *apply* **for** *a job, graduate* **from** *university*.\n> **Good in English:** phải là *good* **at** *English*.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chia động từ ở quá khứ đơn hoặc hiện tại hoàn thành: *I ...... (apply) for ten jobs so far. / She ...... (get) promoted last month. / ...... you ...... (finish) your resume yet? / He ...... (be) a teacher since 2015.*\n2. Đơn hay tiếp diễn? *Sorry I'm late. ...... you ...... (wait) long? / I ...... (read) four books this month. / We ...... (know) each other since school.*\n3. Điền giới từ: *I'm interested ...... this job because I'm good ...... dealing ...... people, and I have experience ...... sales.*\n4. Tìm một tin tuyển dụng thật và viết thư xin việc 150 đến 180 từ. Kiểm tra: có bốn đoạn, hai con số, hai cụm giới từ và một câu về công ty chưa?\n\n*Đáp án: (1) have applied, got, Have … finished, has been. (2) Have … been waiting, have read, have known. (3) in, at, with, in. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Present perfect simple and continuous](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/present-perfect-simple-continuous).\n- [British Council LearnEnglish: A covering email](https://learnenglish.britishcouncil.org/free-resources/writing/b2/covering-email).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i06_fc",
      "moduleId": "enf_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 6: Work and education (10 thẻ)",
      "summary": "Nghề nghiệp, giáo dục, hiện tại hoàn thành và thư xin việc.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enf_fc06_1",
            "front": "Get fired và be laid off khác nhau thế nào?",
            "back": "do lỗi của mình / do công ty cắt giảm"
          },
          {
            "id": "enf_fc06_2",
            "front": "\"She was a nurse for ten years.\" Bây giờ cô ấy còn làm y tá không?",
            "back": "Không. Còn làm thì phải nói She has been a nurse."
          },
          {
            "id": "enf_fc06_3",
            "front": "Quy tắc \"mở rồi đóng\" khi kể kinh nghiệm",
            "back": "Mở bằng hiện tại hoàn thành, kể chi tiết bằng quá khứ đơn"
          },
          {
            "id": "enf_fc06_4",
            "front": "How long ...? và How many ...? đi với dạng nào của hiện tại hoàn thành?",
            "back": "How long have you been studying? / How many units have you finished?"
          },
          {
            "id": "enf_fc06_5",
            "front": "\"You're wet! ...\" Hỏi về việc vừa kéo dài",
            "back": "Have you been swimming?"
          },
          {
            "id": "enf_fc06_6",
            "front": "I took the exam có nghĩa là đậu không?",
            "back": "Không, chỉ là đã dự thi. Đậu là passed."
          },
          {
            "id": "enf_fc06_7",
            "front": "Rời trường trước khi tốt nghiệp",
            "back": "drop out"
          },
          {
            "id": "enf_fc06_8",
            "front": "Giới từ: apply ..., interested ..., good ..., responsible ...",
            "back": "for, in, at, for"
          },
          {
            "id": "enf_fc06_9",
            "front": "Sau look forward to dùng gì?",
            "back": "V-ing: I look forward to meeting you."
          },
          {
            "id": "enf_fc06_10",
            "front": "Bốn đoạn của thư xin việc",
            "back": "Lý do viết, kinh nghiệm, vì sao là công ty này, kết"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i06_quiz",
      "moduleId": "enf_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 6: Work and education (10 câu • 12 phút)",
      "summary": "Kiểm tra từ vựng nghề nghiệp, giáo dục, hiện tại hoàn thành và thư xin việc.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enf_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: He ...... from college in 2021.",
            "options": [
              {
                "id": "a",
                "text": "graduated"
              },
              {
                "id": "b",
                "text": "has graduated"
              },
              {
                "id": "c",
                "text": "graduates"
              },
              {
                "id": "d",
                "text": "has been graduating"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "In 2021 là mốc đã qua: quá khứ đơn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "enf_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I ...... for this company since March, and I love it.",
            "options": [
              {
                "id": "a",
                "text": "am working"
              },
              {
                "id": "b",
                "text": "have been working"
              },
              {
                "id": "c",
                "text": "worked"
              },
              {
                "id": "d",
                "text": "work"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Since March, kéo dài đến nay: hiện tại hoàn thành tiếp diễn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "enf_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Công ty đóng cửa một văn phòng và 30 người mất việc. Họ đã thế nào?",
            "options": [
              {
                "id": "a",
                "text": "They got promoted."
              },
              {
                "id": "b",
                "text": "They resigned."
              },
              {
                "id": "c",
                "text": "They were laid off."
              },
              {
                "id": "d",
                "text": "They got a raise."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mất việc do công ty cắt giảm: be laid off.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "enf_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "How many e-mails have you been sending today?"
              },
              {
                "id": "b",
                "text": "How many e-mails are you sent today?"
              },
              {
                "id": "c",
                "text": "How many e-mails have you send today?"
              },
              {
                "id": "d",
                "text": "How many e-mails have you sent today?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hỏi số lượng kết quả nên dùng dạng đơn: have + sent.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "enf_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "\"I've been painting the kitchen.\" Điều gì có thể đúng nhất?",
            "options": [
              {
                "id": "a",
                "text": "The kitchen was painted last year."
              },
              {
                "id": "b",
                "text": "The job may not be finished yet."
              },
              {
                "id": "c",
                "text": "The speaker will paint the kitchen tomorrow."
              },
              {
                "id": "d",
                "text": "Someone else painted the kitchen."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Dạng tiếp diễn nói về quá trình, không nói rằng đã xong.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "enf_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: She's responsible ...... new staff.",
            "options": [
              {
                "id": "a",
                "text": "for training"
              },
              {
                "id": "b",
                "text": "for train"
              },
              {
                "id": "c",
                "text": "to training"
              },
              {
                "id": "d",
                "text": "of train"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Responsible đi với for, sau giới từ dùng V-ing.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "enf_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nghe: \"The course is six weeks, no, wait, eight weeks long, and it costs ninety dollars.\" Khóa học dài bao lâu?",
            "options": [
              {
                "id": "a",
                "text": "Six weeks"
              },
              {
                "id": "b",
                "text": "Nine weeks"
              },
              {
                "id": "c",
                "text": "Fourteen weeks"
              },
              {
                "id": "d",
                "text": "Eight weeks"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Người nói tự sửa bằng no, wait. Con số sau là đúng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "enf_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào thuyết phục nhất trong thư xin việc phục vụ nhà hàng?",
            "options": [
              {
                "id": "a",
                "text": "I am the best person for this job."
              },
              {
                "id": "b",
                "text": "I love food very much."
              },
              {
                "id": "c",
                "text": "I have served about 60 customers a day at a family restaurant since 2024."
              },
              {
                "id": "d",
                "text": "I am friendly, active and hardworking."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Có việc cụ thể, con số và thời gian để kiểm tra.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "enf_q06_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Wanted: weekend tour guide. You must speak English and one other language. Experience is helpful, but we train everyone. You need to be at least 18.\" Ai có thể nộp đơn?",
            "options": [
              {
                "id": "a",
                "text": "Mai, 20, speaks English and Korean, no experience"
              },
              {
                "id": "b",
                "text": "Ha, 17, speaks English and French"
              },
              {
                "id": "c",
                "text": "Long, 25, speaks only English, five years of experience"
              },
              {
                "id": "d",
                "text": "Duc, 30, speaks English, wants to work from Monday to Friday"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mai đủ tuổi, đủ hai ngôn ngữ, còn kinh nghiệm thì không bắt buộc.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "enf_q06_10",
            "type": "SINGLE_CHOICE",
            "content": "Người phỏng vấn hỏi: \"Have you ever worked in a team?\" Câu đáp nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Yes."
              },
              {
                "id": "b",
                "text": "Yes, I have. Last year I worked with four classmates on a survey, and I wrote the final report."
              },
              {
                "id": "c",
                "text": "Yes, I did ever work in a team."
              },
              {
                "id": "d",
                "text": "I am a team player and I like teams."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mở bằng hiện tại hoàn thành, rồi kể một ví dụ ở quá khứ đơn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 6"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i06_portfolio",
      "moduleId": "enf_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, cá nhân: Hồ sơ bốn kỹ năng",
      "summary": "Tuần 1 đến 6: hai bài viết, một bản ghi âm, nhật ký nghe, bài đọc thật, sổ lỗi và kế hoạch học tiếp.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để tra từ và chỉ ra lỗi. Câu chữ và giọng nói phải là của bạn. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã sửa những gì.\n\n## Yêu cầu\n\nLàm cá nhân, trong tuần 1 đến tuần 6. Lập một **hồ sơ bốn kỹ năng** cho thấy bạn dùng được tiếng Anh B1+ *(CLO1, CLO2, CLO4, CLO7, CLO9)*:\n\n1. **Viết:** hai bài viết, mỗi bài 140 đến 180 từ. Chọn hai trong ba đề: *The day everything went wrong* (Bài 2.3), *An e-mail to an old friend* (Bài 4.3), *A cover letter for a real job ad* (Bài 6.3). Nộp cả bản nháp đầu và bản đã sửa.\n2. **Nói:** một bản ghi âm 3 phút: một câu chuyện ngắn có ít nhất một câu dùng *had + phân từ* (Bài 2.1), một dự đoán với mức chắc chắn phù hợp (Bài 5.2), và ý kiến của bạn về một thay đổi trong cách người ta liên lạc hoặc mua sắm, kèm hai lý do. Không đọc từ giấy.\n3. **Nghe:** chọn ba video của khóa. Với mỗi video, ghi ý chính bằng một câu tiếng Anh và ba từ mới kèm câu ví dụ của bạn.\n4. **Đọc:** chọn một bài báo ngắn, tin tuyển dụng hoặc chính sách đổi trả bằng tiếng Anh có thật, chụp lại và viết ba câu hỏi kèm đáp án cho bạn cùng lớp.\n5. **Sổ lỗi và nhìn lại:** ít nhất tám câu sai của bạn trong các quiz, phân loại **K** (chưa biết quy tắc), **V** (thiếu từ vựng), **T** (hết giờ), **C** (đọc ẩu), và 60 từ tiếng Anh hoặc tiếng Việt về kế hoạch 8 tuần tới (Bài 7.3).\n\n**Trước khi nộp, hãy tự kiểm tra:** đã đọc lại ba lượt chưa (một lượt cho thì, một lượt cho s và mạo từ, một lượt cho chính tả), bản ghi âm có nghe rõ không, tên và hình của người khác đã được họ đồng ý chưa.\n\n**Cách nộp:** gom vào một thư mục trực tuyến và dán đường dẫn (cho phép xem). Đừng đưa số điện thoại, địa chỉ nhà hay giấy tờ cá nhân vào bài.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Viết",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Đủ phần theo mẫu của bài đã chọn, dùng đúng thì và từ nối, có bản nháp và bản sửa."
          },
          {
            "criterion": "Nói",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Nói tự nhiên, không đọc, người nghe hiểu được, có một câu chuyện, một dự đoán và một ý kiến kèm lý do."
          },
          {
            "criterion": "Nghe và đọc",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Ý chính đúng, từ mới có câu ví dụ riêng, câu hỏi đọc rõ ràng và có đáp án."
          },
          {
            "criterion": "Đúng hạn và trung thực",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Nộp đúng hạn, đúng mẫu, ghi rõ phần có AI hỗ trợ."
          },
          {
            "criterion": "Ý thức tự học",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Sổ lỗi có phân loại và kế hoạch 8 tuần làm được."
          }
        ]
      },
      "estimatedMinutes": 180,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i07_startup",
      "moduleId": "enf_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Từ câu chuyện của một khách hàng đến lời gọi vốn cho ý tưởng nhỏ",
      "summary": "Các mốc dự án, khung bảy phần của bài gọi vốn, phỏng vấn khách hàng, tính điểm hòa vốn và dùng AI có trách nhiệm.",
      "externalUrl": "https://www.youtube.com/watch?v=43g5v-faB-E",
      "contentText": "> Câu hỏi của bài: **nhóm A mở đầu \"Our app is for everyone.\" Nhóm B mở đầu \"Last week we met Ms. Sau, who cooks for eleven night workers.\" Bạn hiểu ý tưởng của nhóm nào trước?**\n\nHọc xong bài này, bạn biến một nhu cầu có thật thành một ý tưởng kinh doanh nhỏ, tính được nó có tự nuôi mình không, và dựng bài gọi vốn bảy phần *(CLO3, CLO5, CLO6, CLO8)*.\n\n*Bám theo các buổi trực tuyến về dự án (buổi 4, 8, 12 và 16) và buổi thuyết trình ở tuần 7 của đề cương.*\n\n## 1. Các mốc của dự án\n\n| Tuần | Buổi trong đề cương | Kết quả phải có |\n| :---: | :--- | :--- |\n| 2 | Giới thiệu dự án, dùng AI trong dự án | Nhóm và một nhóm khách hàng có thật |\n| 3 | Báo cáo và bảng theo dõi | Tám cuộc phỏng vấn, bảng phân công |\n| 5 | Góp ý và nộp bản mẫu | Bản mẫu, bảng tính tiền |\n| 6 | Tổng duyệt, kỹ năng thuyết trình | Bài nói đúng giờ |\n| 7 | Thuyết trình sản phẩm (30%) | Bài nói và hỏi đáp |\n\n**Khác gì so với cấp độ 4?** Ở cấp độ 4 bạn cải tiến một thứ đang có. Ở cấp độ 5, bạn **khởi sự một thứ mới** cho một nhóm người cụ thể, và phải trả lời thêm câu hỏi mà mọi nhà đầu tư đều hỏi: *Tiền ở đâu ra, và khi nào thì đủ?*\n\n## 2. Khung bảy phần\n\n| Phần | Trả lời câu hỏi | Ngữ pháp của khóa này |\n| :--- | :--- | :--- |\n| 1. Story | Who did you meet, and what happened? | narrative tenses (Unit 2) |\n| 2. Customer | Who exactly needs this, and how many are there? | relative clauses, quantifiers (Unit 3, 4) |\n| 3. Product | What is it, and how is it better? | comparatives with much, slightly (Unit 4) |\n| 4. Progress | What have you done so far? | present perfect, simple and continuous (Unit 6) |\n| 5. Money | What does it cost, and when do you break even? | zero and first conditionals (Unit 5) |\n| 6. Future | What do you expect, and how sure are you? | will, may, might, going to (Unit 3, 5) |\n| 7. Ask | What do you want from the audience? | polite requests (Unit 5, 6) |\n\nĐó là lời đáp cho câu hỏi đầu bài: nhóm **B**. Một người có tên, có việc làm và một con số giúp ta hình dung ngay. *For everyone* thì không gợi ra ai cả, và một sản phẩm cho mọi người thường không vừa với ai.\n\n> [!EXAMPLE] Ví dụ 1: Bài mẫu: cơm nóng cho ca đêm\n> *\"It was two in the morning, and Ms. Sau* **was standing** *outside a hospital with eleven lunch boxes. She* **had cooked** *them at midnight, because the canteen* **had closed** *at nine.*\n> *She isn't the only one. We***'ve talked** *to 40 night workers in our district. Thirty of them eat instant noodles,* **which** *are cheap but not very healthy.*\n> *Our idea is* **Night Bowl***: hot meals* **that** *you order before ten and pick up at midnight. A bowl is* **slightly more expensive than** *noodles, but it's* **much healthier**.\n> *We***'ve been testing** *it for three weeks, and we***'ve sold** *96 bowls.*\n> *A bowl costs 1.50 dollars to make, and we sell it for 2.50. We pay 200 dollars a month for the kitchen.* **If** *we* **sell** *200 bowls a month, we***'ll cover** *our costs.*\n> *We think that we***'ll probably reach** *that number by June.* **If** *the hospital* **gives** *us a small space, it* **might happen** *sooner.*\n> *So here's what we need: 300 dollars for boxes and a bike, and one introduction to a hospital manager.* **Could** *anyone here help us?\"*\n> **Nhận xét:** 30 trên 40 là 75%. Mỗi tô lãi 2,50 - 1,50 = 1 đô la, nên cần 200 : 1 = 200 tô để hòa vốn. Đề nghị cuối nhỏ và rõ. Dự án và số liệu là giả định.\n\n## 3. Điểm hòa vốn: một phép tính phải biết nói\n\n> **Số lượng hòa vốn = chi phí cố định mỗi tháng : (giá bán - chi phí cho một sản phẩm)**\n\n**Ví dụ:** thuê máy in áo 180 đô la mỗi tháng, một chiếc áo tốn 5 đô la, bán 8 đô la. 180 : (8 - 5) = **60** chiếc. Nói bằng tiếng Anh: *We need to sell 60 T-shirts a month to* **break even**. **If** *we* **sell** *more than that, we***'ll make a profit**.\n\n> [!EXAMPLE] Ví dụ 2: Năm câu hỏi phỏng vấn khách hàng\n> **1.** *What do you usually do when you* **have** *this problem?*\n> **2.** *Tell me about the last time it* **happened**.\n> **3.** *What* **have** *you* **tried** *so far?*\n> **4.** *How much time or money* **did** *that* **cost** *you?*\n> **5.** *Who else should we talk to?*\n> **Quy tắc:** hỏi về việc **đã xảy ra**, đừng hỏi *Would you buy our product?* Người ta lịch sự nên hay nói có, nhưng việc họ đã làm và tiền họ đã trả thì không nói dối.\n\n## 4. Dùng AI có trách nhiệm\n\n- **Đóng vai nhà đầu tư khó tính:** *\"You are an investor. Ask me one hard question at a time about cost, customers and competitors. Use B1+ English.\"*\n- **Kiểm tra phép tính, sau khi nhóm đã tự tính:** *\"Here is our break-even calculation. Is there a cost that we have forgotten?\"*\n- **Không để AI bịa khách hàng.** Lời kể và con số phải đến từ người thật, và không đưa tên thật hay số điện thoại của họ vào công cụ AI.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i07_forecast",
      "moduleId": "enf_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Nói về tương lai mà không hứa quá: dự báo, rủi ro và câu hỏi khó",
      "summary": "Mô tả xu hướng, ba kịch bản, đáp câu hỏi khó và tổng duyệt với rubric.",
      "externalUrl": "https://www.youtube.com/watch?v=e4kYvMEQU3w",
      "contentText": "> Câu hỏi của bài: **nhà đầu tư hỏi \"How many customers will you have next year?\" Bạn đáp \"One million!\" hay \"We don't know\"? Còn cách thứ ba nào không?**\n\nHọc xong bài này, bạn mô tả xu hướng bằng số, đưa ra dự báo kèm điều kiện và trả lời câu hỏi khó một cách trung thực *(CLO3, CLO4, CLO6, CLO7)*.\n\n## 1. Mô tả xu hướng\n\n| Hướng | Động từ | Danh từ |\n| :--- | :--- | :--- |\n| lên | rise (rose, risen), grow, increase | a rise, growth, an increase |\n| xuống | fall (fell, fallen), drop, decrease | a fall, a drop, a decrease |\n| không đổi | stay the same, level off | — |\n| mức độ | sharply, steadily, slightly | a sharp, steady, slight rise |\n\n**Hai cách nói một ý:** *Sales* **rose sharply**. = *There was* **a sharp rise in** *sales.* Động từ đi với trạng từ, danh từ đi với tính từ và giới từ **in**.\n\n## 2. Ba kịch bản\n\nĐó là lời đáp cho câu hỏi đầu bài: cách thứ ba là **dự báo có điều kiện**. Hãy nói con số gắn với một giả định mà người nghe kiểm tra được.\n\n| Kịch bản | Câu mẫu |\n| :--- | :--- |\n| Thận trọng | Even **if** we **don't find** new customers, we**'ll still sell** about 100 bowls a month. |\n| Khả năng cao nhất | **If** sales **keep** growing at this speed, we**'ll probably reach** 200 by June. |\n| Lạc quan | **If** the hospital **agrees**, we **might double** that number. |\n\n> [!EXAMPLE] Ví dụ 1: Hỏi đáp với nhà đầu tư\n> **Investor:** You've sold 96 bowls in three weeks. **What will happen when** the students who help you go home for the summer?\n> **Thao:** **That's a good question, and it's a real risk.** Four of our eight helpers live here, so we**'ll be able to** cook, but we **may have to** close on Sundays.\n> **Investor:** And **what if** the price of rice goes up?\n> **Quang:** We**'ve looked at** that. **If** rice **goes up** by 10%, a bowl **costs** about three cents more, so we **probably won't change** the price.\n> **Investor:** Who else is doing this?\n> **Thao:** There are **a few** food apps, **which** deliver until eleven. **Hardly any** of them work at 2 a.m.\n> **Investor:** How do you know that people will keep buying?\n> **Quang:** **We can't be sure.** But 31 of our 40 customers **have ordered** more than once.\n> **Phân tích:** hai lần nhóm thừa nhận điều chưa chắc, rồi đưa ngay một dữ kiện. 31 trên 40 là hơn ba phần tư khách quay lại. Số liệu là giả định.\n\n## 3. Khi không biết câu trả lời\n\n- **Nói thật và hẹn lại:** *I don't have that number with me. I'll check and get back to you today.*\n- **Hỏi lại cho rõ:** *Do you mean the cost per bowl or per month?*\n- **Chuyển cho người phụ trách:** *Quang has been working on the budget, so I'll let him answer that.*\n\n> [!EXAMPLE] Ví dụ 2: Ba vòng tổng duyệt\n> **Vòng 1, câu chuyện:** chỉ nói phần 1 và 2. Người nghe nhắm mắt, sau đó kể lại khách hàng là ai. Kể lại không được thì viết lại.\n> **Vòng 2, tiền:** một người ngoài nhóm nghe phần 5 rồi tự tính lại điểm hòa vốn. Kết quả phải trùng với của nhóm.\n> **Vòng 3, trọn bài:** bấm giờ, có năm câu hỏi khó. Đối chiếu rubric của đề cương: nội dung 20, cấu trúc và trực quan 20, trình bày 20, ngôn ngữ 20, thời gian 5, trả lời câu hỏi 5, làm việc nhóm 10.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo Chỉ số Đổi mới sáng tạo toàn cầu 2026 của WIPO, do VOV dẫn lại (30/9/2026), Việt Nam đứng thứ **43** trong 139 nền kinh tế, tăng một bậc so với năm trước. Đầu ra đổi mới tăng từ hạng 37 lên **35**, nhưng đầu vào lại lùi từ 50 xuống **54**. Đây là ví dụ tốt về cách nói trung thực với người nghe: *Vietnam* **has risen** *to 43rd.* **However***, its input ranking* **has fallen** *from 50th to 54th.* Nêu cả hai chiều khiến người nghe tin bạn hơn. Lưu ý: thứ hạng **số nhỏ hơn là tốt hơn**, nên *rise from 44th to 43rd* là đi lên.\n> Nguồn: [VOV, 30/9/2026 (tiếng Anh)](https://english.vov.vn/en/society/vietnam-climbs-to-43rd-in-global-innovation-index-2026-post1337220.vov)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i07_toeic5",
      "moduleId": "enf_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.3: Đọc và nghe điều không nói ra: câu suy luận và bài đọc nhiều văn bản trong TOEIC",
      "summary": "Diễn đạt lại, câu hỏi về ý người nói, chèn câu, nối thông tin giữa hai văn bản và kế hoạch 8 tuần.",
      "externalUrl": "https://www.youtube.com/watch?v=BjAkaNZSfX4",
      "contentText": "> Câu hỏi của bài: **trong bài nghe, người đàn ông hỏi \"Can you finish the report today?\" và người phụ nữ đáp \"I have back-to-back meetings until six.\" Cô ấy không nói \"no\". Vậy cô ấy muốn nói gì?**\n\nHọc xong bài này, bạn tìm đáp án được diễn đạt lại bằng từ khác, hiểu ý người nói qua ngữ cảnh và nối thông tin giữa nhiều văn bản *(CLO1, CLO2, CLO9)*.\n\n## 1. Đáp án thường mặc áo khác\n\nBài thi hiếm khi lặp lại đúng từ trong bài. Từ giống hệt bài nghe thường là **bẫy**. Hãy tập nhận ra cách diễn đạt lại (**paraphrase**):\n\n| Trong bài | Trong đáp án |\n| :--- | :--- |\n| The flight was **put off** until Monday. | The flight was **postponed**. |\n| Everything is **20% off** this week. | The store is **offering a discount**. |\n| Bring **your passport or driver's license**. | Show **a form of identification**. |\n| She **used to run** a bakery. | She is **a former business owner**. |\n| We're **short of staff** in July. | There **aren't enough employees**. |\n\n## 2. Câu hỏi \"Người nói có ý gì?\"\n\nỞ Part 3 và 4 có dạng *What does the woman mean when she says, \"…\"?* Câu được trích thường có nhiều nghĩa, nên phải nhìn **câu ngay trước nó**.\n\nĐó là lời đáp cho câu hỏi đầu bài: **cô ấy không thể xong hôm nay**. Câu trước là một lời nhờ, còn câu đáp nêu một trở ngại. Trong tiếng Anh công sở, nêu trở ngại chính là cách từ chối lịch sự.\n\n> [!EXAMPLE] Ví dụ 1: Một câu, hai nghĩa\n> **(a) Man:** Should we take the stairs? **Woman:** *It's only two floors.* → đồng ý: chỉ hai tầng, đi được\n> **(b) Man:** Should we wait for the elevator? **Woman:** *It's only two floors.* → không đồng ý: đừng chờ, đi bộ thôi\n> **Quy trình:** (1) câu trước hỏi hay nhờ gì; (2) câu này giúp hay cản; (3) chọn đáp án nói đúng **ý**, không phải đúng **chữ**. Ví dụ do ban biên tập tự soạn.\n\n## 3. Part 6 và 7: chèn câu và nhiều văn bản\n\n**Chèn câu vào chỗ trống:** nhìn những từ chỉ về phía trước như *this, these, however, also, then*. Câu cần chèn phải nối được với **cả câu trước và câu sau**.\n\n**Bài nhiều văn bản:** Part 7 có 54 câu, trong đó **29** câu thuộc bài một văn bản và **25** câu thuộc bài hai hoặc ba văn bản. Mỗi bộ nhiều văn bản có câu bắt bạn **ghép hai mảnh** thông tin. Dấu hiệu: đáp án phụ thuộc vào ngày, giá hoặc tên xuất hiện ở hai nơi.\n\n> Nguồn: [ETS](https://www.ets.org/toeic/about/listening-reading.html), [IIBC](https://www.iibc-global.org/english/toeic/test/lr/about/format.html), xem tháng 12/2026. Thể lệ có thể đổi, hãy xem trang chính thức trước khi đăng ký.\n\n> [!EXAMPLE] Ví dụ 2: Ghép hai văn bản\n> **Text 1 (notice):** *\"Workshop fees: 40 dollars. Members of the city library pay half. Register* **before May 10** *and get a free notebook.\"*\n> **Text 2 (e-mail, May 8):** *\"Hi, I'd like to register for the workshop. My library card number is 5521. Is there parking nearby? Regards, Joan Keller\"*\n> **Question:** *How much will Ms. Keller pay, and what will she get?*\n> → có thẻ thư viện nên trả một nửa, **20 đô la**; viết ngày 8 tháng 5 nên được **một quyển sổ**. Không văn bản nào tự nó cho đủ đáp án.\n\n## 4. Kế hoạch 8 tuần sau khóa học\n\nTuần 1, 3, 5 và 7: mỗi tuần làm **nửa đề** có bấm giờ. Tuần 2, 4, 6: **không làm đề mới**, chỉ phân tích câu sai theo sổ lỗi K, V, T, C (đã học ở cấp độ 4) và viết lại mỗi đáp án đúng bằng một cách diễn đạt khác. Tuần 8: một đề đầy đủ trong hai giờ. Xen giữa, mỗi ngày nghe 10 phút tiếng Anh thật và nói lại trong một phút.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Chọn đáp án vì nghe thấy đúng từ đó:** hãy hỏi *ý* có giống không, đừng hỏi *chữ* có giống không.\n> **Suy luận quá xa:** đáp án phải có bằng chứng trong bài, không dựa vào hiểu biết riêng của bạn.\n> **Gọi vốn mà không có đề nghị:** bài nói hay đến đâu mà kết bằng *That's all* thì người nghe cũng không biết phải làm gì.\n> **Quên chi phí của chính mình:** công sức của nhóm cũng là chi phí. Hãy nói rõ là đã tính hay chưa.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Viết phần Story và Customer cho ý tưởng của nhóm: 80 đến 100 từ, có ít nhất một câu dùng quá khứ hoàn thành và một mệnh đề quan hệ.\n2. Tính điểm hòa vốn rồi nói thành câu: chi phí cố định 240 đô la mỗi tháng, giá bán 7 đô la, chi phí mỗi sản phẩm 4 đô la.\n3. Viết lại bằng danh từ: *Prices fell slightly. / The number of users grew steadily.*\n4. Người nói có ý gì? *\"Are you coming to the party?\" \"My parents are arriving tonight.\"*\n\n*Đáp án: (1) Bài mở. (2) 240 : (7 - 4) = 80. We need to sell 80 items a month to break even. (3) There was a slight fall in prices. There was steady growth in the number of users. (4) Không đến được, vì phải đón bố mẹ.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [ETS: TOEIC Listening and Reading Test](https://www.ets.org/toeic/about/listening-reading.html).\n- [IIBC: TOEIC Listening & Reading format](https://www.iibc-global.org/english/toeic/test/lr/about/format.html).",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i07_fc",
      "moduleId": "enf_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Dự án và luyện thi: Project and TOEIC (8 thẻ)",
      "summary": "Khung gọi vốn, điểm hòa vốn, dự báo có điều kiện và suy luận trong TOEIC.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enf_fc07_1",
            "front": "Bảy phần của bài gọi vốn",
            "back": "Story, Customer, Product, Progress, Money, Future, Ask"
          },
          {
            "id": "enf_fc07_2",
            "front": "Công thức điểm hòa vốn",
            "back": "chi phí cố định : (giá bán - chi phí một sản phẩm)"
          },
          {
            "id": "enf_fc07_3",
            "front": "Vì sao không hỏi khách \"Would you buy it?\"",
            "back": "Người ta lịch sự nên hay nói có. Hãy hỏi về việc đã xảy ra."
          },
          {
            "id": "enf_fc07_4",
            "front": "Đổi sang danh từ: Sales rose sharply.",
            "back": "There was a sharp rise in sales."
          },
          {
            "id": "enf_fc07_5",
            "front": "Dự báo có điều kiện: mẫu câu",
            "back": "If sales keep growing, we'll probably reach 200 by June."
          },
          {
            "id": "enf_fc07_6",
            "front": "Khi không biết câu trả lời, nói gì?",
            "back": "I'll check and get back to you today."
          },
          {
            "id": "enf_fc07_7",
            "front": "Paraphrase của \"put off\"",
            "back": "postpone"
          },
          {
            "id": "enf_fc07_8",
            "front": "Câu \"What does the speaker mean?\": nhìn vào đâu?",
            "back": "Câu ngay trước câu được trích"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i07_quiz",
      "moduleId": "enf_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Dự án và luyện thi: Project and TOEIC (8 câu • 10 phút)",
      "summary": "Kiểm tra khung gọi vốn, điểm hòa vốn, xu hướng, dự báo và suy luận trong TOEIC.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "enf_q07_1",
            "type": "SINGLE_CHOICE",
            "content": "Phần \"Ask\" ở cuối bài gọi vốn dùng để làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Hỏi người nghe đã hiểu bài chưa"
              },
              {
                "id": "b",
                "text": "Tóm tắt lịch sử của nhóm"
              },
              {
                "id": "c",
                "text": "Nói rõ bạn cần người nghe giúp điều gì"
              },
              {
                "id": "d",
                "text": "Kể một câu chuyện vui"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ask là lời đề nghị cụ thể: tiền, chỗ, hay một lời giới thiệu.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enf_q07_2",
            "type": "SINGLE_CHOICE",
            "content": "Chi phí cố định 300 đô la mỗi tháng, giá bán 10 đô la, chi phí mỗi sản phẩm 4 đô la. Cần bán bao nhiêu để hòa vốn?",
            "options": [
              {
                "id": "a",
                "text": "50"
              },
              {
                "id": "b",
                "text": "30"
              },
              {
                "id": "c",
                "text": "75"
              },
              {
                "id": "d",
                "text": "300"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "300 : (10 - 4) = 50 sản phẩm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enf_q07_3",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là dự báo trung thực và có ích nhất cho nhà đầu tư?",
            "options": [
              {
                "id": "a",
                "text": "We'll have a million users next year!"
              },
              {
                "id": "b",
                "text": "If we keep our current customers, we'll probably reach 200 orders a month by June."
              },
              {
                "id": "c",
                "text": "Nobody knows the future."
              },
              {
                "id": "d",
                "text": "Everyone will love it."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Có con số, thời hạn, điều kiện và mức chắc chắn vừa phải.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enf_q07_4",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: There was a steady increase ...... the number of visitors.",
            "options": [
              {
                "id": "a",
                "text": "of from"
              },
              {
                "id": "b",
                "text": "at"
              },
              {
                "id": "c",
                "text": "by to"
              },
              {
                "id": "d",
                "text": "in"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Danh từ increase đi với in khi nói về thứ tăng lên.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enf_q07_5",
            "type": "SINGLE_CHOICE",
            "content": "Câu hỏi phỏng vấn khách hàng nào cho bằng chứng đáng tin nhất?",
            "options": [
              {
                "id": "a",
                "text": "Do you like our idea?"
              },
              {
                "id": "b",
                "text": "Would you pay for this one day?"
              },
              {
                "id": "c",
                "text": "Our product is great, isn't it?"
              },
              {
                "id": "d",
                "text": "What did you do the last time you had this problem?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Câu này hỏi về hành động đã xảy ra, không hỏi lời hứa.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enf_q07_6",
            "type": "SINGLE_CHOICE",
            "content": "TOEIC Part 3. \"Can you cover my shift on Friday?\" \"I'm flying to Bangkok that morning.\" Người thứ hai có ý gì?",
            "options": [
              {
                "id": "a",
                "text": "She will work after the flight."
              },
              {
                "id": "b",
                "text": "She wants to change the flight."
              },
              {
                "id": "c",
                "text": "She can't work on Friday."
              },
              {
                "id": "d",
                "text": "She invites the man to Bangkok."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nêu một trở ngại sau lời nhờ là cách từ chối.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enf_q07_7",
            "type": "SINGLE_CHOICE",
            "content": "TOEIC: \"The meeting has been moved to a later date.\" Câu nào cùng nghĩa?",
            "options": [
              {
                "id": "a",
                "text": "The meeting has been postponed."
              },
              {
                "id": "b",
                "text": "The meeting has been canceled."
              },
              {
                "id": "c",
                "text": "The meeting is in a different room."
              },
              {
                "id": "d",
                "text": "The meeting has already started."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Postponed là dời lại, không phải hủy.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enf_q07_8",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: Notice: \"Orders over 50 dollars ship free. Other orders: 6 dollars.\" E-mail: \"I ordered two shirts at 20 dollars each. Please confirm the total.\" Khách phải trả tổng cộng bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "40 dollars"
              },
              {
                "id": "b",
                "text": "46 dollars"
              },
              {
                "id": "c",
                "text": "50 dollars"
              },
              {
                "id": "d",
                "text": "56 dollars"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "2 × 20 = 40, chưa quá 50 nên cộng 6 phí giao: 46 đô la.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Dự án và luyện thi"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i07_present",
      "moduleId": "enf_m07",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 3, thuyết trình nhóm (30%): Gọi vốn cho một ý tưởng kinh doanh nhỏ",
      "summary": "Tuần 7: trình bày và trả lời câu hỏi, chấm theo rubric thuyết trình nhóm của đề cương.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-0 (không dùng AI khi trình bày và trả lời câu hỏi).** Phần chuẩn bị theo mức AI-1 của Bài tập 2. Trong lúc trình bày, không đọc từ màn hình điện thoại, không dùng công cụ dịch hay AI để trả lời.\n\n## Yêu cầu\n\nTuần 7, cả nhóm **gọi vốn cho ý tưởng của mình bằng tiếng Anh** trước lớp *(CLO3, CLO4, CLO5, CLO6, CLO7, CLO8)*. Trong đề cương, phần này chiếm 30% điểm học phần. Thời lượng gợi ý là **8 phút trình bày và 4 phút hỏi đáp**; hãy theo thời lượng giảng viên của bạn quy định nếu khác.\n\n1. **Theo khung bảy phần** của Bài 7.1: *Story, Customer, Product, Progress, Money, Future, Ask*.\n2. **Mọi thành viên đều nói**, thời gian gần bằng nhau.\n3. **Trang chiếu** tối đa 8 trang, mỗi trang khoảng 15 từ, có hình bản mẫu và một bảng tính điểm hòa vốn dễ đọc.\n4. **Trả lời ít nhất ba câu hỏi** của người nghe, do ít nhất hai thành viên trả lời, có một câu về rủi ro được đáp bằng dự báo có điều kiện như Bài 7.2.\n5. **Đặt ít nhất một câu hỏi** cho một nhóm khác.\n\n**Trước buổi trình bày, hãy tự kiểm tra:** đã tổng duyệt ba lần và bấm giờ chưa, ai cũng giải thích được từ trong phần của mình chưa, có bản dự phòng của trang chiếu chưa.\n\n**Cách nộp:** dán đường dẫn đến trang chiếu và video tổng duyệt hoặc video buổi trình bày (cho phép xem, chỉ quay người đã đồng ý). Người tự học ngoài trường có thể trình bày một mình trong 3 phút và nộp video.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Nội dung",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Đủ bảy phần, thông tin chính xác, phù hợp với người nghe và bối cảnh nghề nghiệp."
          },
          {
            "criterion": "Cấu trúc và tính trực quan",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Các phần nối nhau rõ ràng, trang chiếu ít chữ, hình ảnh giúp hiểu nhanh."
          },
          {
            "criterion": "Kỹ năng trình bày",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Nói rõ, nhìn người nghe, cử chỉ tự nhiên, không đọc nguyên văn."
          },
          {
            "criterion": "Khả năng ngôn ngữ",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Từ vựng, ngữ pháp và phát âm ở mức B1+, lỗi không làm người nghe hiểu sai."
          },
          {
            "criterion": "Quản lý thời gian",
            "weightPercent": 5,
            "maxPoints": 0.5,
            "description": "Đúng thời lượng quy định, các thành viên nói gần bằng nhau."
          },
          {
            "criterion": "Trả lời câu hỏi",
            "weightPercent": 5,
            "maxPoints": 0.5,
            "description": "Hiểu câu hỏi hoặc biết hỏi lại, trả lời ngắn gọn và thật."
          },
          {
            "criterion": "Khả năng làm việc nhóm",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Mọi thành viên đều nói, phối hợp nhịp nhàng, tôn trọng quy định và các nhóm khác."
          }
        ]
      },
      "estimatedMinutes": 120,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_english_078169",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enf_i07_final_quiz",
      "moduleId": "enf_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Anh văn cấp độ 5 (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi thi trắc nghiệm cuối kỳ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "enf_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: What ...... you ...... about? You look worried.",
            "options": [
              {
                "id": "a",
                "text": "do / thinking"
              },
              {
                "id": "b",
                "text": "are / think"
              },
              {
                "id": "c",
                "text": "are / thinking"
              },
              {
                "id": "d",
                "text": "have / think"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đang suy nghĩ lúc này, think là hành động: tiếp diễn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enf_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: There are very ...... jobs in my village, so young people leave.",
            "options": [
              {
                "id": "a",
                "text": "few"
              },
              {
                "id": "b",
                "text": "little"
              },
              {
                "id": "c",
                "text": "much"
              },
              {
                "id": "d",
                "text": "a little"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Jobs đếm được, ý tiêu cực: few.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enf_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I'll start dinner as soon as they ...... .",
            "options": [
              {
                "id": "a",
                "text": "will arrive"
              },
              {
                "id": "b",
                "text": "arrive"
              },
              {
                "id": "c",
                "text": "arrived"
              },
              {
                "id": "d",
                "text": "are going to arrive"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Sau as soon as dùng hiện tại.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enf_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: She's applied ...... three jobs this week.",
            "options": [
              {
                "id": "a",
                "text": "to"
              },
              {
                "id": "b",
                "text": "in"
              },
              {
                "id": "c",
                "text": "at"
              },
              {
                "id": "d",
                "text": "for"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Apply for a job.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enf_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "\"Exhausted\" nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "very surprised"
              },
              {
                "id": "b",
                "text": "very angry"
              },
              {
                "id": "c",
                "text": "very bored"
              },
              {
                "id": "d",
                "text": "very tired"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Exhausted là tính từ mạnh của tired.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enf_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "How long have you been known each other?"
              },
              {
                "id": "b",
                "text": "How long do you know each other?"
              },
              {
                "id": "c",
                "text": "How long have you known each other?"
              },
              {
                "id": "d",
                "text": "How long have you been knowing each other?"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Know là trạng thái nên không dùng dạng tiếp diễn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enf_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: By the time we found a parking space, the movie ...... .",
            "options": [
              {
                "id": "a",
                "text": "had started"
              },
              {
                "id": "b",
                "text": "starts"
              },
              {
                "id": "c",
                "text": "has started"
              },
              {
                "id": "d",
                "text": "was start"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phim bắt đầu trước lúc tìm được chỗ đậu xe.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enf_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào cùng nghĩa với \"You'll be late unless you leave now\"?",
            "options": [
              {
                "id": "a",
                "text": "You'll be late if you leave now."
              },
              {
                "id": "b",
                "text": "You'll be late if you don't leave now."
              },
              {
                "id": "c",
                "text": "You were late because you didn't leave."
              },
              {
                "id": "d",
                "text": "You won't be late if you wait."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Unless = if … not.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enf_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Áo A giá 30 đô la, áo B giá 90 đô la. Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Shirt B is slightly more expensive than shirt A."
              },
              {
                "id": "b",
                "text": "Shirt A is as expensive as shirt B."
              },
              {
                "id": "c",
                "text": "Shirt B is three times as expensive as shirt A."
              },
              {
                "id": "d",
                "text": "Shirt A is twice as expensive as shirt B."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "90 = 3 × 30.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enf_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Mrs. Ly, ...... son is in my class, works at the bank.",
            "options": [
              {
                "id": "a",
                "text": "who"
              },
              {
                "id": "b",
                "text": "which"
              },
              {
                "id": "c",
                "text": "that"
              },
              {
                "id": "d",
                "text": "whose"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Con trai của bà Ly: whose.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enf_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Bạn không chắc giá sẽ tăng, chỉ thấy có khả năng. Bạn viết gì trong báo cáo?",
            "options": [
              {
                "id": "a",
                "text": "Prices may rise."
              },
              {
                "id": "b",
                "text": "Prices will definitely rise."
              },
              {
                "id": "c",
                "text": "Prices are rising now."
              },
              {
                "id": "d",
                "text": "Prices have risen."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "May hợp với mức \"có khả năng\".",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enf_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Bạn của bạn nói: \"I failed my driving test again.\" Câu đáp nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Congratulations!"
              },
              {
                "id": "b",
                "text": "Oh, I'm sorry. How are you feeling?"
              },
              {
                "id": "c",
                "text": "At least you have a bike."
              },
              {
                "id": "d",
                "text": "It's easy. I passed the first time."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đáp lại cảm xúc trước, rồi hỏi thăm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enf_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là dữ kiện có thể kiểm tra?",
            "options": [
              {
                "id": "a",
                "text": "The market is too noisy."
              },
              {
                "id": "b",
                "text": "The market opened in 1912."
              },
              {
                "id": "c",
                "text": "Everyone should visit the market."
              },
              {
                "id": "d",
                "text": "The market is the best place in town."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Năm mở cửa kiểm tra được, ba câu kia là đánh giá hoặc lời khuyên.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enf_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Bạn viết thư xin việc trợ lý sự kiện. Câu nào là bằng chứng tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "I have always loved parties."
              },
              {
                "id": "b",
                "text": "I am very organized and careful."
              },
              {
                "id": "c",
                "text": "I have helped to run five student concerts, and the last one had 300 guests."
              },
              {
                "id": "d",
                "text": "I need a job as soon as possible."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Có việc đã làm và con số cụ thể.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enf_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Chi phí cố định 120 đô la mỗi tháng, mỗi chiếc bánh lãi 2 đô la. Bán 80 chiếc thì sao?",
            "options": [
              {
                "id": "a",
                "text": "We'll break even exactly."
              },
              {
                "id": "b",
                "text": "We'll lose 40 dollars."
              },
              {
                "id": "c",
                "text": "We'll make a profit of 160 dollars."
              },
              {
                "id": "d",
                "text": "We'll make a profit of 40 dollars."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "80 × 2 = 160, 160 - 120 = 40 đô la lãi.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enf_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Một người gọi vốn kết bài thế nào là tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "We need 200 dollars and one month to test it. Could you help us?"
              },
              {
                "id": "b",
                "text": "That's all. Thank you for listening."
              },
              {
                "id": "c",
                "text": "Sorry, our English isn't good."
              },
              {
                "id": "d",
                "text": "We hope that someone will do something."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lời đề nghị cụ thể, dễ trả lời có hoặc không.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enf_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Notice: The pool is closed for repairs until May 20. Members may use the pool at our Lake Street gym during this time, unless they have a morning-only pass.\" Ai không được bơi ở Lake Street trong thời gian này?",
            "options": [
              {
                "id": "a",
                "text": "Members with a morning-only pass"
              },
              {
                "id": "b",
                "text": "All members"
              },
              {
                "id": "c",
                "text": "Members with a full pass"
              },
              {
                "id": "d",
                "text": "Members who live near the lake"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Unless đưa ra ngoại lệ: người có thẻ chỉ dùng buổi sáng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enf_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"I used to think that small talk was a waste of time. Then I got two of my best clients by chatting in an elevator. These days I usually take the slow one.\" Vì sao người viết chọn thang máy chậm?",
            "options": [
              {
                "id": "a",
                "text": "The fast one is broken."
              },
              {
                "id": "b",
                "text": "There is more time to talk to people."
              },
              {
                "id": "c",
                "text": "The writer dislikes clients."
              },
              {
                "id": "d",
                "text": "It is safer."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Trò chuyện mang lại khách hàng, nên thang chậm cho thêm thời gian nói chuyện.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enf_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Đồng nghiệp hỏi: \"Are you joining us for lunch?\" Bạn nghe đáp: \"I've got a call in five minutes.\" Người đó có ý gì?",
            "options": [
              {
                "id": "a",
                "text": "Yes, in five minutes."
              },
              {
                "id": "b",
                "text": "The person will call the restaurant."
              },
              {
                "id": "c",
                "text": "No, the person is busy."
              },
              {
                "id": "d",
                "text": "The person has already eaten."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nêu trở ngại sau lời mời là cách từ chối.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enf_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Sofia moved to Da Nang in 2020. She worked in a hotel for two years, and she has been running her own cafe since then.\" Hiện nay Sofia làm gì?",
            "options": [
              {
                "id": "a",
                "text": "She works in a hotel."
              },
              {
                "id": "b",
                "text": "She is looking for a cafe job."
              },
              {
                "id": "c",
                "text": "She has left Da Nang."
              },
              {
                "id": "d",
                "text": "She runs a cafe."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Has been running since then: việc còn tiếp diễn. Worked in a hotel đã kết thúc.",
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
      "id": "enf_ann_welcome",
      "classId": "public_lms_english_078169",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Anh văn cấp độ 5 (078169)!",
      "content": "Khóa học có 6 unit và phần dự án trong 8 tuần, bám theo đề cương 078169 và học song song với giáo trình Personal Best American B1+, A. Nếu bạn chưa vững câu bị động, câu tường thuật và mệnh đề quan hệ, hãy học khóa Anh văn cấp độ 4 trước. Hãy đọc bài hướng dẫn học, chuẩn bị tai nghe, rồi vào Unit 1 và đọc to mọi câu ví dụ. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài, bằng tiếng Việt hoặc tiếng Anh.",
      "isPinned": true,
      "createdAt": "2026-12-26T12:00:00Z"
    }
  ]
}
ENF_SEED_JSON;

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
