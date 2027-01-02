<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Anh văn cấp độ 3 (078167)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/englishLevel3LmsSeed.ts (8 modules, 43 published items).
 */

function ensureEnglishLevel3FreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_english_078167';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['enc_i07_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'ENC_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_english_078167",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "078167",
    "title": "Anh văn cấp độ 3 (078167) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 078167 (3 tín chỉ, 8 tuần), trình độ B1. Gồm 21 bài giảng ngắn, 21 video, 68 flashcard, 104 câu trắc nghiệm và 3 bài tập. Nối tiếp Anh văn cấp độ 2, nội dung đi từ giới thiệu bản thân, kể chuyện qua ảnh, du lịch, thế giới việc làm, sức khỏe và lời khuyên đến trải nghiệm mạo hiểm, rồi kết thúc bằng dự án trình bày một giải pháp và luyện các phần dài của TOEIC. Phần giải thích có ba thứ tiếng, phần tiếng Anh cần học giữ nguyên.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "ENGL03",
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
        "CLO1 (K1): Giải thích và sử dụng các cách diễn đạt thường dùng để miêu tả các tình huống hàng ngày ở trình độ B1 theo CEFR.",
        "CLO2 (K1): Phân tích các văn bản thường dùng trong các tình huống hàng ngày.",
        "CLO3 (K1): Phân tích và so sánh các cách thức giao tiếp tiếng Anh trong các tình huống khác nhau và áp dụng phù hợp vào dự án.",
        "CLO4 (S1): Vận dụng ngôn ngữ viết và nói để trao đổi, thảo luận và bảo vệ ý kiến cá nhân, ý tưởng, dự định trong các hoạt động tương đối phức tạp.",
        "CLO5 (S1): Thực hành làm việc nhóm hiệu quả trong việc miêu tả sáng tạo các chủ đề về sự kiện, kế hoạch và kinh nghiệm bằng tiếng Anh.",
        "CLO6 (S1): Xây dựng, thiết kế và trình bày bài thuyết trình hiệu quả trong dự án, thể hiện khả năng tích hợp 4 kỹ năng ở mức B1.",
        "CLO7 (A2): Tuân thủ nội quy và quy định của nhà trường và giảng viên.",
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
          "topic": "Unit 1 và Unit 2",
          "activity": "Bài 1.1 đến 2.2, flashcard và Quiz Unit 1. Bắt đầu hồ sơ bốn kỹ năng."
        },
        {
          "week": "Tuần 2 (25g)",
          "topic": "Unit 2 và Unit 3, giới thiệu dự án",
          "activity": "Bài 2.3 đến 3.2 và Quiz Unit 2. Lập nhóm, học cách dùng AI đúng mức, tìm ba vấn đề có thật."
        },
        {
          "week": "Tuần 3 (25g)",
          "topic": "Unit 3 và Unit 4, kiểm tra giữa kỳ",
          "activity": "Bài 3.3 đến 4.1, Quiz Unit 3 và bài luyện giữa kỳ (20%). Báo cáo dự án và lập bảng theo dõi."
        },
        {
          "week": "Tuần 4 (17g)",
          "topic": "Unit 4 và Unit 5",
          "activity": "Bài 4.2 đến 5.1 và Quiz Unit 4. Làm bản mẫu và bảng rủi ro."
        },
        {
          "week": "Tuần 5 (25g)",
          "topic": "Unit 5 và Unit 6, góp ý bản mẫu",
          "activity": "Bài 5.2 đến 6.2 và Quiz Unit 5. Nộp Bài tập 2."
        },
        {
          "week": "Tuần 6 (25g)",
          "topic": "Unit 6, ôn tập và tổng duyệt",
          "activity": "Bài 6.3 và Quiz Unit 6. Nộp Bài tập 1, học Bài 7.1, 7.2 và tổng duyệt."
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
        "title": "Trình bày một giải pháp cho một vấn đề có thật bằng tiếng Anh",
        "description": "Nhóm tìm một vấn đề có thật quanh mình, giải thích nguyên nhân, làm bản mẫu, cho người khác dùng thử, dự đoán rủi ro và bảo vệ ý tưởng trước câu hỏi của người nghe, tất cả bằng tiếng Anh B1.",
        "deliverables": [
          "Hồ sơ bốn kỹ năng cá nhân (Tuần 1 đến 6)",
          "Bản mẫu, bảng rủi ro và bảng theo dõi của nhóm (Tuần 2 đến 5)",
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
          "name": "British Council: Present perfect",
          "url": "https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/present-perfect",
          "category": "Ngữ pháp"
        },
        {
          "name": "British Council: Conditionals, zero, first and second",
          "url": "https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/conditionals-zero-first-second",
          "category": "Ngữ pháp"
        },
        {
          "name": "British Council: Future forms",
          "url": "https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/future-forms-will-be-going-present-continuous",
          "category": "Ngữ pháp"
        },
        {
          "name": "British Council: Writing B1",
          "url": "https://learnenglish.britishcouncil.org/free-resources/writing/b1",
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
      "id": "enc_m00",
      "classId": "public_lms_english_078167",
      "title": "Tổng quan & Định hướng học tập (078167)",
      "description": "Lộ trình 8 tuần (150 giờ), giáo trình, cách học mỗi ngày và cách đánh giá.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enc_m01",
      "classId": "public_lms_english_078167",
      "title": "Unit 1: All about me (Về bản thân)",
      "description": "Tuần 1 • CLO1, CLO2, CLO4 • Tính cách, tần suất, hai thì hiện tại, động từ trạng thái và đoạn viết về ba đồ vật",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enc_m02",
      "classId": "public_lms_english_078167",
      "title": "Unit 2: Stories in pictures (Chuyện kể qua ảnh)",
      "description": "Tuần 1 và 2 • CLO1, CLO2, CLO4 • Quá khứ đơn, tính từ -ed và -ing, câu hỏi chủ ngữ và tân ngữ, kể và nghe chuyện",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enc_m03",
      "classId": "public_lms_english_078167",
      "title": "Unit 3: Keep on traveling (Lên đường)",
      "description": "Tuần 2 và 3 • CLO1, CLO2, CLO4 • So sánh, quá khứ tiếp diễn, trạng từ, kể một sự cố và bài luyện giữa kỳ",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enc_m04",
      "classId": "public_lms_english_078167",
      "title": "Unit 4: The working world (Thế giới việc làm)",
      "description": "Tuần 3 và 4 • CLO1 đến CLO4, CLO8 • Dự đoán, dự định và lịch hẹn, từ thay thế và gọi điện thoại",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enc_m05",
      "classId": "public_lms_english_078167",
      "title": "Unit 5: Mind and body (Thân và tâm)",
      "description": "Tuần 4 và 5 • CLO1 đến CLO5, CLO7, CLO8 • Lời khuyên, cụm động từ, câu điều kiện loại 1, e-mail thân mật và bản mẫu dự án",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enc_m06",
      "classId": "public_lms_english_078167",
      "title": "Unit 6: Risks and experiences (Rủi ro và trải nghiệm)",
      "description": "Tuần 5 và 6 • CLO1 đến CLO5, CLO7, CLO9 • Hiện tại hoàn thành, đoán từ, câu điều kiện loại 2, thảo luận nhóm và hồ sơ bốn kỹ năng",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enc_m07",
      "classId": "public_lms_english_078167",
      "title": "Dự án và luyện thi: Trình bày giải pháp, TOEIC",
      "description": "Tuần 6 đến 8 • CLO1 đến CLO9 • Bài nói từ vấn đề đến giải pháp, dự đoán rủi ro, câu hỏi giả định, các phần dài của TOEIC và đề tổng hợp",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i00_guide",
      "moduleId": "enc_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 8 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 078167, cách học mỗi buổi và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn nói được về tính cách và thói quen, kể chuyện qua ảnh và sự cố khi đi du lịch, bàn về công việc tương lai, gọi điện công việc, cho và xin lời khuyên, kể trải nghiệm, thảo luận nhóm và **trình bày, bảo vệ một giải pháp bằng tiếng Anh**. Trình độ đích là **B1** theo khung CEFR, có luyện các phần dài của TOEIC. Bạn nên học xong Anh văn cấp độ 2 trước, vì khóa này coi như bạn đã biết quá khứ đơn, so sánh hơn và be going to.\n\nKhóa học bám theo đề cương **Anh văn cấp độ 3 (078167)**, 3 tín chỉ, **150 giờ**: 90 giờ có hướng dẫn (trên lớp và trực tuyến) và 60 giờ tự học, trong 8 tuần.\n\n**Tài liệu theo đề cương:**\n\n- Bess Bradfield, Graham Fruen (2023), *Personal Best B1 Book A: Student's Book & Workbook combined edition*, Richmond. Đây là giáo trình chính, bạn cần có sách.\n- Lin Lougheed (2023), *600 Essential Words for the TOEIC*.\n- Jim Lee, Sandy Cho (2022), *Campus TOEIC*.\n- Anne Taylor và cộng sự (2022), *Very Easy TOEIC 1: Introduction*.\n\nBài giảng, ví dụ, bài đọc và câu hỏi trong khóa này do ban biên tập **tự soạn**, theo cùng chủ điểm và thứ tự với giáo trình, không chép từ sách. Đầu mỗi bài có ghi trang sách để bạn học song song.\n\n**Về ngôn ngữ:** phần giải thích có ba thứ tiếng. Phần tiếng Anh cần học (từ vựng, câu mẫu, bài đọc, lựa chọn trả lời) giữ nguyên bằng tiếng Anh ở cả ba bản. Khi đã quen, hãy thử chuyển giao diện sang tiếng Anh.\n\n## 2. Học mỗi buổi thế nào?\n\n1. **Đọc câu hỏi đầu bài** và thử trả lời trong một phút.\n2. **Xem video** một lần không phụ đề, rồi một lần có phụ đề tiếng Anh.\n3. **Đọc to** mọi câu ví dụ, ít nhất hai lần. Mắt đọc mà miệng không nói thì khó nói được khi cần.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n6. **Nói với một người thật** ít nhất một lần mỗi tuần: bạn cùng nhóm, giảng viên hoặc câu lạc bộ tiếng Anh.\n\n**Lịch 8 tuần:** tuần 1 học Unit 1 và 2; tuần 2 Unit 2 và 3; tuần 3 Unit 3 và 4, kiểm tra giữa kỳ; tuần 4 Unit 4 và 5; tuần 5 Unit 5 và 6; tuần 6 Unit 6 và ôn tập; tuần 7 thuyết trình sản phẩm; tuần 8 thi cuối kỳ. Dự án nhóm bắt đầu từ tuần 2.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Giữa kỳ, trắc nghiệm | 20% | Quiz từng unit và bài luyện giữa kỳ ở Unit 3 |\n| Thuyết trình nhóm | 30% | Bài tập 2 (chuẩn bị) và Bài tập 3 |\n| Cuối kỳ, trắc nghiệm | 50% | Đề tổng hợp cuối khóa để luyện, bài thi thật do nhà trường tổ chức |\n\nĐiểm tổng kết **trên hệ thống** gồm ba phần: quiz 50%, bài tập 30% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Đề cương yêu cầu dự **ít nhất 80%** số buổi và đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn nguyên tắc để tiến bộ nhanh\n\n- **Sai là bình thường.** Người nghe cần hiểu bạn, không chấm điểm bạn. Ghi lại lỗi và sửa từng lỗi một.\n- **Ít mà đều.** Hai mươi lăm phút mỗi ngày tốt hơn ba giờ vào Chủ nhật.\n- **Dùng AI như người hướng dẫn, không phải người làm thay.** Mỗi bài tập có ghi mức dùng AI được phép.\n- **Tôn trọng mọi người.** Đi học đúng giờ, nghe bạn nói hết câu, và không chê phát âm của ai.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i00_bc",
      "moduleId": "enc_m00",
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
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i00_ets",
      "moduleId": "enc_m00",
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
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i01_person",
      "moduleId": "enc_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Nói về tính cách và thói quen của bạn thân thế nào cho tự nhiên?",
      "summary": "Tính từ về tính cách, hiện tại đơn, trạng từ và cụm từ chỉ tần suất.",
      "externalUrl": "https://www.youtube.com/watch?v=p8I5zw2Rels",
      "contentText": "> Câu hỏi của bài: **\"My brother often is late\" hay \"My brother is often late\"? Từ often đứng ở đâu thì đúng?**\n\nHọc xong bài này, bạn tả tính cách bằng một tính từ kèm bằng chứng, và đặt đúng chỗ các từ chỉ tần suất *(CLO1, CLO4)*.\n\n*Dùng cùng giáo trình, bài 1A, trang 4 và 5.*\n\n## 1. Tính từ về tính cách ở mức B1\n\n| Tính từ | Nghĩa | Bằng chứng: người này hay làm gì |\n| :--- | :--- | :--- |\n| outgoing | cởi mở, thích gặp gỡ | talks to strangers at parties |\n| sociable | hòa đồng | often invites friends home |\n| reliable | đáng tin | always answers when you need help |\n| easygoing | dễ tính, thoải mái | never gets angry about small things |\n| sensitive | nhạy cảm, tinh tế | notices when you are sad |\n| ambitious | có chí tiến thủ | has a five-year plan |\n| selfish | ích kỷ | takes the last piece without asking |\n| bossy | thích ra lệnh | says \"Do it my way\" |\n\nĐừng nhầm *sensitive* (nhạy cảm) với *sensible* (biết điều, hợp lý). *She's sensible, so she never drives when she's tired*. Cũng đừng dùng *sympathetic* để nói \"dễ thương\": từ đó nghĩa là **biết cảm thông**.\n\n## 2. Hiện tại đơn và chỗ đứng của từ tần suất\n\nHiện tại đơn dùng cho **thói quen, sự thật và tính cách**. Trạng từ tần suất đi theo thang sau: *always, usually, often, sometimes, hardly ever, never*.\n\n| Vị trí | Ví dụ |\n| :--- | :--- |\n| **Sau** be | My brother **is often** late. |\n| **Trước** động từ thường | She **always listens** to me. |\n| Giữa trợ động từ và động từ | We **don't usually argue**. |\n| Cụm từ dài: **cuối câu** | We call each other **three times a week**. |\n\nĐó là lời đáp cho câu hỏi đầu bài: *My brother* **is often** *late*, vì *often* đứng sau be. Các cụm *every day, once a month, twice a year, every other week* (hai tuần một lần) đứng cuối câu, đôi khi đầu câu. *Hardly ever* và *never* đã mang nghĩa phủ định, nên không thêm *don't*.\n\n- **Hỏi tần suất:** *How often do you see her?* Không nói *How many times do you see her?* khi chưa nêu khoảng thời gian.\n- **Đuôi s ở ngôi thứ ba** có ba cách đọc: /s/ sau âm không rung (*helps, laughs, forgets*), /z/ sau âm rung (*knows, calls, shares*), /ɪz/ sau *s, z, sh, ch, x, ge* (*watches, changes, relaxes*).\n\n> [!EXAMPLE] Ví dụ 1: Ba kiểu bạn ai cũng nên có\n> \"**The listener.** *My friend Uyen is really* **sensitive***. She* **hardly ever** *gives advice, but she* **always** *knows when something is wrong.*\n> **The planner.** *Dat is* **reliable** *and a little* **bossy***. He* **usually** *chooses the place and books the tickets, so our trips* **never** *go wrong.*\n> **The clown.** *Khang is the most* **outgoing** *person I know. He* **is always** *late, but nobody* **gets** *angry with him because he* **makes** *us laugh* **every single time**.\"\n> **Phân tích:** mỗi người có một tính từ và một bằng chứng bằng hiện tại đơn. Is always late: always đứng sau is. Always knows: always đứng trước knows.\n\n> [!EXAMPLE] Ví dụ 2: Phỏng vấn tìm bạn cùng phòng\n> **Trang:** So, tell me about yourself. Are you a sociable person?\n> **Ben:** Yes, but I'm quiet at home. I **don't usually** have parties.\n> **Trang:** Good! **How often** do you cook?\n> **Ben:** **Four or five times a week.** And I **always** wash the dishes right away.\n> **Trang:** Really? My last roommate **hardly ever** washed anything. What annoys you?\n> **Ben:** People who **never** turn off the lights. I'm easygoing, but I **pay** my bills on time.\n> **Trang:** You sound very **reliable**. When can you move in?\n> **Cách làm hay:** Ben không tự khen \"I'm reliable\" mà nêu con số và thói quen, để Trang tự rút ra kết luận.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i01_now",
      "moduleId": "enc_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: \"I read\" hay \"I'm reading\": dạo này bạn đang làm gì khác thường ngày?",
      "summary": "Sở thích, hiện tại tiếp diễn và hiện tại đơn, động từ trạng thái, nghe lấy ý chính.",
      "externalUrl": "https://www.youtube.com/watch?v=W3HdjN3cLiM",
      "contentText": "> Câu hỏi của bài: **bạn hỏi thăm một người quen: \"What do you do?\" và \"What are you doing?\" Hai câu này nhận về hai câu trả lời khác hẳn nhau. Khác ở đâu?**\n\nHọc xong bài này, bạn nói về sở thích, phân biệt việc thường ngày với việc đang diễn ra và nghe ra ý chính của một đoạn nói *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 1B và 1C, trang 6 đến 9.*\n\n## 1. Sở thích và gặp gỡ bạn bè\n\n| Động từ | Đi với |\n| :--- | :--- |\n| go | hiking, dancing, to the gym, to a concert, out |\n| play | chess, video games, badminton, the guitar |\n| do | yoga, exercise, puzzles, volunteer work |\n| take | photos, dance lessons, a break |\n| meet up with / hang out with | friends, classmates |\n| join | a club, a team, an online group |\n| collect | coins, stamps, old records |\n\n- **Go + V-ing** cho hoạt động ngoài trời hoặc di chuyển: *go swimming, go camping*. Không nói *go to swimming*.\n- **Mức độ thích:** *I'm really into photography. I'm keen on chess. I can't stand karaoke.* Sau *into, on* là danh từ hoặc V-ing.\n\n## 2. Hai thì hiện tại\n\n| | Hiện tại đơn | Hiện tại tiếp diễn |\n| :--- | :--- | :--- |\n| Dùng cho | thói quen, sự thật lâu dài | ngay lúc này, hoặc **giai đoạn tạm thời** |\n| Dấu hiệu | usually, every day, on Sundays | now, right now, these days, this month |\n| Ví dụ | I **live** in Can Tho. | I**'m staying** with my aunt this month. |\n| Câu hỏi | What **do** you **do**? | What **are** you **doing**? |\n\nĐó là lời đáp cho câu hỏi đầu bài: *What do you do?* hỏi **nghề nghiệp** (*I'm a nurse*), còn *What are you doing?* hỏi **ngay lúc này** (*I'm waiting for a bus*).\n\n**Động từ trạng thái** thường không dùng ở dạng tiếp diễn, dù nghĩa là \"ngay bây giờ\": *know, understand, believe, want, need, like, prefer, belong, seem, own*. Nói *I* **need** *help now*, không nói *I'm needing help now*.\n\n**Hai từ đổi nghĩa:** *think* và *have*. *I* **think** *it's good* (ý kiến) khác *I***'m thinking** *about my exam* (đang suy nghĩ). *I* **have** *a bike* (sở hữu) khác *I***'m having** *lunch* (đang ăn).\n\n> [!EXAMPLE] Ví dụ 1: Gặp lại bạn cũ\n> **Quynh:** Martin! What **are** you **doing** here?\n> **Martin:** I**'m waiting** for my sister. She **works** in that bookstore. And you?\n> **Quynh:** I **come** here every Saturday. I **teach** English to kids upstairs.\n> **Martin:** I didn't know that! **Do** you still **play** the piano?\n> **Quynh:** Not at the moment. I**'m taking** a photography course this semester, so I **don't have** time.\n> **Martin:** I **know** a good photo club. We usually **meet** on Sundays. This month we**'re preparing** an exhibition. **Do** you **want** to come?\n> **Phân tích:** usually meet là lịch cố định, this month we're preparing là việc tạm thời. Know và want không có dạng tiếp diễn.\n\n## 3. Nghe lấy ý chính\n\nỞ lượt nghe đầu, đừng cố hiểu từng từ. Hãy trả lời ba câu: **ai nói, về việc gì, họ thấy thế nào**. Ý chính thường nằm ở câu đầu hoặc sau *but, so, the thing is*. Người nói cũng hay nuốt chữ: *I'm, she's, they're, isn't, don't* chỉ là một âm rất ngắn, nên hãy nghe động từ phía sau.\n\n> [!EXAMPLE] Ví dụ 2: Đọc to đoạn này rồi tìm ý chính\n> *\"People ask me why I collect old radios. They're heavy, they're dusty, and most of them don't work. My wife thinks I'm crazy!* **But the thing is,** *when I repair one, I forget about my job for a few hours. I'm working on a radio from 1965 at the moment. It belongs to my neighbor's father, and I can't wait to see his face when he hears it.\"*\n> **Ý chính:** *Repairing old radios helps the speaker relax.*\n> **Chi tiết, không phải ý chính:** *1965, heavy, the neighbor's father.*\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo báo cáo Digital 2027 của DataReportal, tháng 10/2026 Việt Nam có khoảng **89,1 triệu** người dùng internet, bằng **87,1%** dân số. Cũng báo cáo đó ghi **99,7 triệu** tài khoản mạng xã hội, nhưng lưu ý rằng số tài khoản không phải số người. Hãy tự hỏi: sở thích của bạn có bao nhiêu phần diễn ra trên màn hình? Tập nói: *I usually spend two hours a day online, but this month I'm trying to go out more.*\n> Nguồn: [DataReportal, Digital 2027: Vietnam](https://datareportal.com/reports/digital-2027-vietnam)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i01_blog",
      "moduleId": "enc_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Viết về ba đồ vật của mình thế nào để người đọc hiểu con người bạn?",
      "summary": "Ghi ý trước khi viết, nêu lý do và kết quả với so, because, that's why, bài blog 100 đến 120 từ.",
      "externalUrl": "https://www.youtube.com/watch?v=Iinar3iM8NE",
      "contentText": "> Câu hỏi của bài: **\"I'm afraid of water. ...... I never go to the beach.\" Điền because, so hay that's why? Có hai đáp án đúng, và một đáp án làm câu ngược nghĩa.**\n\nHọc xong bài này, bạn ghi ý nhanh, nối lý do với kết quả và viết bài blog 100 đến 120 từ về ba đồ vật có ý nghĩa với mình *(CLO1, CLO4, CLO5)*.\n\n*Dùng cùng giáo trình, bài 1D, trang 10 và 11.*\n\n## 1. Ghi ý trước khi viết\n\nỞ trình độ B1, bài viết dở thường không phải vì sai ngữ pháp mà vì **viết khi chưa biết mình muốn nói gì**. Dành năm phút ghi ý, chỉ dùng từ khóa, không viết thành câu.\n\n| Đồ vật | Là gì, từ đâu | Nói gì về tôi | Chi tiết nhỏ |\n| :--- | :--- | :--- | :--- |\n| running shoes | gift from sister, 2 years old | never give up | hole in left shoe |\n| notebook | buy new one every Tet | love planning | coffee on page 1 |\n| blue helmet | first motorcycle | independent | stickers from 9 provinces |\n\n**Chi tiết nhỏ** là thứ làm bài khác với mọi bài khác. Nhiều người có giày chạy bộ, nhưng chỉ bạn có đôi giày thủng lỗ bên trái.\n\n## 2. Lý do và kết quả\n\n| Từ nối | Theo sau là | Ví dụ |\n| :--- | :--- | :--- |\n| because | **lý do** (mệnh đề) | I kept it **because** it was a gift. |\n| because of | **lý do** (danh từ) | I kept it **because of** my sister. |\n| so | **kết quả**, cùng câu, có dấu phẩy | It was a gift, **so** I kept it. |\n| That's why | **kết quả**, câu mới | It was a gift. **That's why** I kept it. |\n\nĐó là lời đáp cho câu hỏi đầu bài: sợ nước là **lý do**, không ra biển là **kết quả**, nên dùng *That's why* (câu mới) hoặc nối thành *…water, so I never go*. Nếu dùng *because* thì câu thành: vì không ra biển nên mới sợ nước, tức là đảo ngược.\n\n- **Đừng nói that why:** thiếu *'s*. Đúng là *That***'s** *why*.\n- **Không dùng because và so trong cùng một câu.** Chọn một.\n- **Reason + why:** *The main reason* **why** *I love it* **is that** *it's old.* Mẫu này hữu ích cho bài thuyết trình.\n\n> [!EXAMPLE] Ví dụ 1: Bài blog mẫu: Me in three objects\n> \"**My running shoes.** *They're two years old, and there's a hole in the left one. My sister gave them to me when I failed my first driving test. 'You can't drive,* **so** *run!' she said. I still wear them* **because** *they remind me not to give up.*\n> **My notebook.** *I buy a new one every Tet. I love planning, but I'm not very careful.* **That's why** *there's coffee on the first page.*\n> **My blue helmet.** *It has stickers from nine provinces. I'm quite shy,* **so** *people are often surprised when I say that I travel alone. At the moment I'm planning number ten.*\n> *What about you? Which three objects tell your story?\"*\n> **Đếm từ:** khoảng 105 từ. Mỗi đoạn có đồ vật, một chi tiết và một nét tính cách. Câu cuối mời người đọc bình luận.\n\n> [!EXAMPLE] Ví dụ 2: Sửa bản nháp\n> **Bản nháp:** *\"My guitar is very important. Because my father gave me it. I am playing it every night, so it is why my neighbors know all my songs.\"*\n> **Bản sửa:** *\"My guitar is very important* **to me because** *my father gave* **it to me***. I* **play** *it every night.* **That's why** *my neighbors know all my songs.\"*\n> **Ba chỗ sửa:** because không đứng một mình thành câu; every night là thói quen nên dùng play; chỉ một từ nối chỉ kết quả.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Often trước be:** *He often is tired* sai trong câu bình thường. Nói *He* **is often** *tired*.\n> **Tiếp diễn với động từ trạng thái:** *I'm knowing him well* sai, phải là *I* **know** *him well*.\n> **Thiếu be trong tiếp diễn:** *She taking lessons* sai, phải là *She***'s taking** *lessons*.\n> **Phủ định hai lần:** *She doesn't never call* sai, phải là *She* **never calls**.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Đặt từ trong ngoặc vào đúng chỗ: *She is on time (always). We don't eat out (usually). I see my cousins (twice a year).*\n2. Chia động từ: *I usually ...... (take) the bus, but this week I ...... (ride) my bike. He ...... (not understand) this lesson. Look! It ...... (rain).*\n3. Điền so, because hoặc That's why: *I'm saving money ...... I want a camera. He's allergic to cats. ...... he never visits us. The bus was full, ...... we walked.*\n4. Viết bài blog 100 đến 120 từ \"Me in three objects\". Lập bảng ghi ý trước.\n\n*Đáp án: (1) She is always on time. We don't usually eat out. I see my cousins twice a year. (2) take, 'm riding, doesn't understand, 's raining. (3) because, That's why, so. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Present simple](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/present-simple).\n- [British Council LearnEnglish: Stative verbs](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/stative-verbs).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i01_fc",
      "moduleId": "enc_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 1: All about me (10 thẻ)",
      "summary": "Tính cách, tần suất, hai thì hiện tại và từ nối lý do.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enc_fc01_1",
            "front": "Reliable, outgoing, selfish, easygoing nghĩa là gì?",
            "back": "đáng tin, cởi mở, ích kỷ, dễ tính"
          },
          {
            "id": "enc_fc01_2",
            "front": "Sensitive và sensible khác nhau thế nào?",
            "back": "sensitive: nhạy cảm; sensible: biết điều, hợp lý"
          },
          {
            "id": "enc_fc01_3",
            "front": "Often đứng ở đâu với be và với động từ thường?",
            "back": "Sau be: is often late. Trước động từ thường: often calls."
          },
          {
            "id": "enc_fc01_4",
            "front": "Hỏi về tần suất gặp bạn bè",
            "back": "How often do you meet your friends?"
          },
          {
            "id": "enc_fc01_5",
            "front": "Hỏi nghề nghiệp, rồi hỏi việc đang làm lúc này",
            "back": "What do you do? What are you doing?"
          },
          {
            "id": "enc_fc01_6",
            "front": "Năm động từ không dùng tiếp diễn",
            "back": "know, understand, want, need, belong"
          },
          {
            "id": "enc_fc01_7",
            "front": "Nói bạn đang ở tạm với cô trong tháng này",
            "back": "I'm staying with my aunt this month."
          },
          {
            "id": "enc_fc01_8",
            "front": "Because và because of khác nhau thế nào?",
            "back": "because + mệnh đề; because of + danh từ"
          },
          {
            "id": "enc_fc01_9",
            "front": "Nêu kết quả bằng một câu mới: He's allergic to cats. ...",
            "back": "That's why he never visits us."
          },
          {
            "id": "enc_fc01_10",
            "front": "Nói bạn rất mê nhiếp ảnh mà không dùng like, love",
            "back": "I'm really into photography."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i01_quiz",
      "moduleId": "enc_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 1: All about me (10 câu • 12 phút)",
      "summary": "Kiểm tra tính cách, tần suất, hai thì hiện tại, động từ trạng thái và từ nối.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enc_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: My grandmother ...... tired after lunch.",
            "options": [
              {
                "id": "a",
                "text": "often is"
              },
              {
                "id": "b",
                "text": "is being often"
              },
              {
                "id": "c",
                "text": "is often"
              },
              {
                "id": "d",
                "text": "often are"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Trạng từ tần suất đứng sau be: is often.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "enc_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Người luôn làm đúng điều đã hứa là người thế nào?",
            "options": [
              {
                "id": "a",
                "text": "reliable"
              },
              {
                "id": "b",
                "text": "bossy"
              },
              {
                "id": "c",
                "text": "selfish"
              },
              {
                "id": "d",
                "text": "sensitive"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Reliable là đáng tin. Bossy là thích ra lệnh.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "enc_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Please be quiet. The baby ...... .",
            "options": [
              {
                "id": "a",
                "text": "sleeps"
              },
              {
                "id": "b",
                "text": "is sleeping"
              },
              {
                "id": "c",
                "text": "sleep"
              },
              {
                "id": "d",
                "text": "sleeping"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Việc đang diễn ra lúc nói nên dùng be + V-ing.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "enc_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "I'm not understanding this question."
              },
              {
                "id": "b",
                "text": "I don't understanding this question."
              },
              {
                "id": "c",
                "text": "I not understand this question."
              },
              {
                "id": "d",
                "text": "I don't understand this question."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Understand là động từ trạng thái nên dùng hiện tại đơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "enc_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: What do you do? B: ......",
            "options": [
              {
                "id": "a",
                "text": "I'm waiting for a friend."
              },
              {
                "id": "b",
                "text": "I'm fine, thanks."
              },
              {
                "id": "c",
                "text": "I do yoga now."
              },
              {
                "id": "d",
                "text": "I'm an accountant."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "What do you do? hỏi nghề nghiệp. Waiting for a friend trả lời What are you doing?",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "enc_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: We were late ...... the heavy rain.",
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
                "text": "because of"
              },
              {
                "id": "d",
                "text": "that's why"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "The heavy rain là cụm danh từ nên dùng because of.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "enc_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I usually ...... coffee, but today I ...... tea.",
            "options": [
              {
                "id": "a",
                "text": "drink / 'm drinking"
              },
              {
                "id": "b",
                "text": "'m drinking / drink"
              },
              {
                "id": "c",
                "text": "drink / drink"
              },
              {
                "id": "d",
                "text": "drinks / 'm drinking"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Usually chỉ thói quen, today chỉ việc khác thường ngày đang diễn ra.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "enc_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: How often do you go hiking? B: ......",
            "options": [
              {
                "id": "a",
                "text": "For three hours."
              },
              {
                "id": "b",
                "text": "About once a month."
              },
              {
                "id": "c",
                "text": "With my cousins."
              },
              {
                "id": "d",
                "text": "Yes, I do."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "How often hỏi tần suất. For three hours trả lời How long.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "enc_q01_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"I play in a band, and I'm not a good singer. We practice in my uncle's garage, and it's always too hot. But on Friday evenings, for two hours, I'm not an engineer with 50 e-mails. I'm just a guy with a microphone.\" Ý chính là gì?",
            "options": [
              {
                "id": "a",
                "text": "The garage is too hot for the band."
              },
              {
                "id": "b",
                "text": "The writer wants to be a professional singer."
              },
              {
                "id": "c",
                "text": "Playing in the band helps the writer forget work."
              },
              {
                "id": "d",
                "text": "The writer gets too many e-mails on Fridays."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ý chính nằm sau But: hai giờ chơi nhạc giúp người viết quên công việc. Các câu khác là chi tiết hoặc sai.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "enc_q01_10",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào nối lý do và kết quả đúng cách?",
            "options": [
              {
                "id": "a",
                "text": "I love cooking. Because I'm always in the kitchen."
              },
              {
                "id": "b",
                "text": "Because I love cooking, so I'm always in the kitchen."
              },
              {
                "id": "c",
                "text": "I love cooking, that why I'm always in the kitchen."
              },
              {
                "id": "d",
                "text": "I love cooking. That's why I'm always in the kitchen."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Thích nấu ăn là lý do, ở trong bếp là kết quả. That's why mở câu mới và phải có 's.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 1"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i02_photo",
      "moduleId": "enc_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Kể câu chuyện phía sau một bức ảnh thế nào?",
      "summary": "Quá khứ đơn với mốc thời gian, đuôi -ed, tính từ -ed và -ing.",
      "externalUrl": "https://www.youtube.com/watch?v=4J9vt7dbdvs",
      "contentText": "> Câu hỏi của bài: **trong một buổi họp, \"I'm boring\" và \"I'm bored\" khác nhau thế nào? Một câu làm người khác bật cười.**\n\nHọc xong bài này, bạn kể chuyện của một bức ảnh cũ bằng quá khứ đơn, có mốc thời gian và cảm xúc đúng từ *(CLO1, CLO4)*.\n\n*Dùng cùng giáo trình, bài 2A, trang 12 và 13.*\n\n## 1. Quá khứ đơn, nhìn lại nhanh\n\n| Dạng | Có quy tắc | Bất quy tắc |\n| :--- | :--- | :--- |\n| + | We **moved** to Da Nang. | He **took** this photo. |\n| − | We **didn't move** to Hue. | He **didn't take** that photo. |\n| ? | **Did** you **move** in 2015? | Who **took** this photo? |\n\nNhóm động từ hay gặp khi kể chuyện ảnh: *stand → stood, wear → wore, hold → held, fall → fell, catch → caught, feel → felt, bring → brought, throw → threw, break → broke, hide → hid*. Hãy học theo câu, ví dụ *I fell into the lake and my dad caught my hat*.\n\n- **Mốc thời gian:** *in 2012, last summer, when I was six, a few years ago, the day before Tet, at the time*. Đặt ở đầu hoặc cuối câu, không đặt giữa động từ và tân ngữ.\n- **Ba cách đọc -ed:** /t/ (*laughed, danced, stopped*), /d/ (*smiled, played, moved*), /ɪd/ chỉ sau *t* và *d* (*wanted, decided*). *Laughed* chỉ có **một** âm tiết.\n\n## 2. Tính từ -ed và -ing\n\n| -ed: **người** cảm thấy | -ing: **điều gây ra** cảm xúc |\n| :--- | :--- |\n| I was **bored**. | The speech was **boring**. |\n| We were **excited**. | It was an **exciting** game. |\n| She was **embarrassed**. | It was an **embarrassing** moment. |\n| They were **surprised**. | The news was **surprising**. |\n| He was **frightened**. | The storm was **frightening**. |\n| I'm **confused**. | The map is **confusing**. |\n| You look **tired**. | It was a **tiring** trip. |\n\nĐó là lời đáp cho câu hỏi đầu bài: *I'm bored* là **tôi thấy chán**, còn *I'm boring* là **tôi là người tẻ nhạt**, làm người khác chán. Mẹo nhớ: **-ing là nguồn phát**, **-ed là người nhận**.\n\n**Giới từ đi kèm:** *excited* **about** *the trip, bored* **with** *the game, interested* **in** *history, surprised* **by** *the answer, frightened* **of** *dogs*.\n\n> [!EXAMPLE] Ví dụ 1: Bức ảnh ở cầu khỉ\n> *\"That's me in the photo, the boy with the wet hair! It was* **the summer of 2011***, and I was eight. We* **visited** *my grandparents in Ben Tre, and I* **wanted** *to cross the bamboo bridge alone. I was very* **excited***. Everybody* **stood** *and* **watched**. **Two seconds later***, I* **fell** *into the canal!*\n> *My uncle* **took** *this photo before he* **helped** *me. At the time, I was so* **embarrassed** *that I* **hid** *under the table. Now it's my favorite picture, because everyone in it is laughing. The bridge isn't there anymore, and neither is my grandfather.* **That's why** *I keep it on my desk.\"*\n> **Phân tích:** câu đầu chỉ vào ảnh ở hiện tại (That's me), phần kể dùng quá khứ, phần kết quay về hiện tại để nói ý nghĩa.\n\n> [!EXAMPLE] Ví dụ 2: Kể về ảnh trong bốn câu\n> **1. Ai, ở đâu, khi nào:** *This is my mom at Da Lat market in 1998.*\n> **2. Chuyện gì:** *She lost her bag, and a stranger found it.*\n> **3. Cảm xúc:** *She was surprised and really grateful.*\n> **4. Bây giờ:** *That stranger is my dad. It's my favorite story!*\n> **Luyện tập:** chọn một ảnh trong điện thoại, nói bốn câu trong 30 giây, rồi nói lại không nhìn giấy.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i02_ask",
      "moduleId": "enc_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: \"Who called you?\" và \"Who did you call?\": ai gọi cho ai?",
      "summary": "Các dạng câu hỏi, giới từ cuối câu, cách tiếp cận một bài đọc và từ chỉ trình tự.",
      "externalUrl": "https://www.youtube.com/watch?v=t4yWEt0OSpg",
      "contentText": "> Câu hỏi của bài: **\"Who called you?\" không có did, còn \"Who did you call?\" lại có did. Vì sao?**\n\nHọc xong bài này, bạn đặt câu hỏi đúng trật tự ở mọi thì, hỏi để người ta kể thêm và đọc một bài viết về quá khứ theo ba bước *(CLO1, CLO2, CLO3)*.\n\n*Dùng cùng giáo trình, bài 2B và 2C, trang 14 đến 17.*\n\n## 1. Trật tự QASI\n\nPhần lớn câu hỏi theo thứ tự **Q**uestion word + **A**uxiliary + **S**ubject + **I**nfinitive (động từ gốc).\n\n| Q | A | S | I |\n| :--- | :--- | :--- | :--- |\n| Where | **do** | your parents | live? |\n| What | **did** | the photographer | say? |\n| Why | **are** | you | laughing? |\n| – | **Did** | she | enjoy the party? |\n\nVới **be**, chỉ cần đảo: *Were you nervous? Where was the camera?*\n\n## 2. Hỏi chủ ngữ hay hỏi tân ngữ\n\n| Hỏi **chủ ngữ**: không có did | Hỏi **tân ngữ**: có did |\n| :--- | :--- |\n| **Who called** you? → *Minh called me.* | **Who did** you **call**? → *I called Minh.* |\n| **What happened** at the party? | **What did** you **do** at the party? |\n| **How many people came**? | **How many people did** you **invite**? |\n\nĐó là lời đáp cho câu hỏi đầu bài: ở câu thứ nhất, *who* chính là **người làm hành động** (chủ ngữ), nên động từ giữ dạng quá khứ và không cần *did*. Ở câu thứ hai, chủ ngữ là *you*, nên cần trợ động từ.\n\n- **Giới từ đứng cuối:** *Who did you go* **with***? What are you talking* **about***? Where are you* **from**? Nói *With who did you go?* nghe rất gượng.\n- **Ngữ điệu:** câu hỏi Yes/No **lên giọng** cuối câu, câu hỏi có từ để hỏi thường **xuống giọng**.\n\n> [!EXAMPLE] Ví dụ 1: Phỏng vấn một nhiếp ảnh gia đám cưới\n> **Student:** How **did** you **start** taking photos?\n> **Ms. Hanh:** My father had a small studio. **First**, I cleaned the cameras. **Then**, when I was sixteen, he let me take a passport photo.\n> **Student:** **Who taught** you about light?\n> **Ms. Hanh:** He did. \"Look first, shoot **later**,\" he always said.\n> **Student:** **What was** your most embarrassing moment?\n> **Ms. Hanh:** I forgot the memory card! I took 200 photos of nothing.\n> **Student:** Oh no! **What did** you **do**? **Who** did you **talk to**?\n> **Ms. Hanh:** I told the couple the truth. **Luckily**, they laughed, and we took the pictures again the next morning.\n> **Phân tích:** Who taught you hỏi chủ ngữ nên không có did. Hai câu hỏi cuối bám theo câu trả lời, vì vậy người được phỏng vấn kể tiếp.\n\n## 3. Tiếp cận một bài đọc: ba bước\n\n1. **Trước khi đọc (30 giây):** nhìn tiêu đề, ảnh, chú thích. Đoán chủ đề và ba từ sẽ gặp.\n2. **Đọc lượt một:** lấy ý chung, bỏ qua từ mới.\n3. **Đọc lượt hai:** tìm chi tiết và bám vào **từ chỉ trình tự**: *first, then, after that, a few hours later, in the end*.\n\n**After, later, then:** *After* **dinner***, we danced* (after + danh từ). *After* **we ate***, we danced* (after + mệnh đề). *Two hours* **later***, we went home* (khoảng thời gian + later). Không nói *After, we danced*, mà nói **After that***, we danced* hoặc **Then** *we danced*.\n\n> [!EXAMPLE] Ví dụ 2: Bài đọc: Bữa tiệc không ai được mời\n> *\"In 2019, a student in our dormitory wrote a message to three friends: 'Pizza in room 402 at 8!'* **Unfortunately***, she sent it to the whole building.* **First***, ten people knocked on the door.* **Half an hour later***, there were sixty. She had one pizza.* **Then** *something wonderful happened. People went back to their rooms and brought noodles, fruit and a guitar.* **In the end***, the party finished at midnight, and nobody was hungry. The dormitory now has a 'Room 402 night' every year.\"* (câu chuyện hư cấu)\n> **Tự hỏi và đáp:** *Who sent the message? How many people did she want to invite? What did people bring? What happened in the end?*\n> **Để ý:** Who sent hỏi chủ ngữ, How many people did she want to invite hỏi tân ngữ.\n\n> [!TIP] Góc nhìn Việt Nam\n> Có những câu chuyện gia đình bắt đầu từ một bức ảnh đã mờ. Theo VietNamNet (4/9/2026), nhóm tình nguyện TeamLee đã phục dựng và in miễn phí **hơn 10.000** chân dung liệt sĩ trong năm năm. Khi không còn ảnh rõ, họ hỏi người thân về khuôn mặt, mái tóc, dáng người rồi vẽ lại từng nét. Khi mở album cũ với ông bà, bạn cũng có thể hỏi rồi kể lại bằng tiếng Anh: *Who is this? How old were you? What happened after that? Who took this photo?*\n> Nguồn: [VietNamNet, 4/9/2026 (tiếng Anh)](https://vietnamnet.vn/en/how-a-young-team-restores-the-faces-of-vietnam-s-fallen-soldiers-2551676.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i02_story",
      "moduleId": "enc_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Nghe bạn kể chuyện, phản ứng thế nào cho đúng lúc?",
      "summary": "Kể chuyện của mình theo bốn chặng, tỏ ra quan tâm và nối sang chuyện của mình.",
      "externalUrl": "https://www.youtube.com/watch?v=NH2GfNTfqsE",
      "contentText": "> Câu hỏi của bài: **bạn kể: \"I lost my passport the night before my flight.\" Người nghe đáp \"OK.\" Bạn có muốn kể tiếp không? Đáp thế nào thì tốt hơn?**\n\nHọc xong bài này, bạn kể một chuyện cá nhân có mở đầu, cao trào và kết, đồng thời biết tỏ ra quan tâm khi nghe người khác kể *(CLO2, CLO3, CLO4)*.\n\n*Dùng cùng giáo trình, bài 2D, trang 18 và 19.*\n\n## 1. Bốn chặng của một câu chuyện\n\n| Chặng | Việc cần làm | Câu dùng được |\n| :--- | :--- | :--- |\n| 1. Mở | Gây tò mò | Did I ever tell you about the time when…? / You won't believe what happened to me! |\n| 2. Bối cảnh | Ai, khi nào, ở đâu | It was about three years ago. I was with my cousin. |\n| 3. Cao trào | Chuyện bất ngờ | Suddenly… / The next thing I knew… / To my surprise… |\n| 4. Kết | Kết quả và cảm nghĩ | In the end… / Looking back, it was funny. |\n\nLỗi hay gặp là **kể bối cảnh quá dài**. Hãy giữ bối cảnh trong hai câu và dành thời gian cho cao trào.\n\n## 2. Tỏ ra quan tâm\n\n| Cách | Ví dụ |\n| :--- | :--- |\n| Từ ngắn đúng cảm xúc | No way! / Oh, no! / How embarrassing! / That's amazing! |\n| Câu hỏi lặp | \"I met him on a mountain.\" — \"**Did you?**\" / \"She was furious.\" — \"**Was she?**\" |\n| Hỏi tiếp | So what did you do? / Then what happened? / How did you feel? |\n| Nối sang chuyện mình | **That reminds me of** the time when… / Something similar happened to me. |\n\nĐó là lời đáp cho câu hỏi đầu bài: *Oh, no! What did you do?* Một từ cảm xúc cộng một câu hỏi là đủ để người kể muốn nói tiếp. **Câu hỏi lặp** dùng đúng trợ động từ của câu trước: *I went* → *Did you?*, *I'm scared of heights* → *Are you?*\n\n**Đừng cướp chuyện:** câu *That reminds me of…* chỉ dùng khi người kia đã kể xong. Nếu chen vào giữa chừng, bạn thành người ích kỷ của Bài 1.1.\n\n> [!EXAMPLE] Ví dụ 1: Chuyện quên hộ chiếu\n> **Hai Yen:** You won't believe what happened to me last year! I was at home the night before my flight to Bangkok, and I couldn't find my passport.\n> **Omar:** Oh, no! **What did you do?**\n> **Hai Yen:** I looked everywhere. I even looked in the fridge!\n> **Omar:** **Did you?** Why the fridge?\n> **Hai Yen:** I don't know, I was frightened! Then, at midnight, my little brother woke up and said, \"Is this your blue book?\" He was using it to draw robots.\n> **Omar:** **No way!** Was it OK?\n> **Hai Yen:** Luckily, he only drew on a piece of paper inside it. In the end, I caught my flight.\n> **Omar:** What a story! **That reminds me of** the time when I went to the wrong airport…\n> **Phân tích:** Omar dùng đủ bốn cách: từ cảm xúc, câu hỏi lặp, hỏi tiếp, và chỉ kể chuyện mình khi Hai Yen đã xong.\n\n> [!EXAMPLE] Ví dụ 2: Thẻ ghi ý để kể trong 90 giây\n> **OPEN:** *Did I ever tell you about my first day at work?*\n> **SCENE:** *2023 / coffee shop / first job / nervous*\n> **HIGH POINT:** *spilled coffee on a customer → he was my new teacher!*\n> **END:** *he laughed / big tip / now tells every class this story*\n> **Cách dùng:** chỉ ghi từ khóa. Nếu viết cả câu, bạn sẽ đọc chứ không kể.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Lẫn -ed và -ing:** *I was very exciting* sai khi nói cảm xúc. Nói *I was very* **excited**.\n> **Thêm did khi hỏi chủ ngữ:** *Who did tell you?* sai, phải là *Who* **told** *you?*\n> **Quên trợ động từ:** *Where you went?* sai, phải là *Where* **did you go**?\n> **After đứng một mình:** *After, we left* sai, phải là **After that***, we left*.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chọn từ đúng: *The film was so (bored / boring) that I fell asleep. We were (surprised / surprising) by the result. It was a (tired / tiring) day.*\n2. Đặt câu hỏi cho phần in đậm: **Hoa** *broke the window. Hoa broke* **the window***. They went to the party* **with Tom**.\n3. Viết câu hỏi lặp: *\"I saw a snake in my room.\" \"My parents are from Laos.\" \"She doesn't eat rice.\"*\n4. Ghi âm 90 giây kể một chuyện có thật của bạn theo bốn chặng, dùng thẻ ghi ý.\n\n*Đáp án: (1) boring, surprised, tiring. (2) Who broke the window? What did Hoa break? Who did they go to the party with? (3) Did you? Are they? Doesn't she? (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Adjectives ending in -ed and -ing](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/adjectives-ending-ed-ing).\n- [British Council LearnEnglish: Question forms](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/question-forms).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i02_fc",
      "moduleId": "enc_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 2: Stories in pictures (10 thẻ)",
      "summary": "Quá khứ đơn, tính từ -ed và -ing, câu hỏi và cách phản ứng khi nghe kể.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enc_fc02_1",
            "front": "Quá khứ của: fall, catch, wear, hide, throw",
            "back": "fell, caught, wore, hid, threw"
          },
          {
            "id": "enc_fc02_2",
            "front": "I'm bored và I'm boring khác nhau thế nào?",
            "back": "bored: tôi thấy chán; boring: tôi là người tẻ nhạt"
          },
          {
            "id": "enc_fc02_3",
            "front": "Điền giới từ: excited ... the trip, interested ... history, frightened ... dogs",
            "back": "about, in, of"
          },
          {
            "id": "enc_fc02_4",
            "front": "Hỏi ai đã chụp bức ảnh này",
            "back": "Who took this photo?"
          },
          {
            "id": "enc_fc02_5",
            "front": "Hỏi bạn đã đi cùng ai",
            "back": "Who did you go with?"
          },
          {
            "id": "enc_fc02_6",
            "front": "Khi nào câu hỏi với who, what không cần did?",
            "back": "Khi who, what là chủ ngữ: Who called you?"
          },
          {
            "id": "enc_fc02_7",
            "front": "Ba cách nối bằng after và later",
            "back": "After dinner, ... / After we ate, ... / Two hours later, ..."
          },
          {
            "id": "enc_fc02_8",
            "front": "Mở đầu một câu chuyện để gây tò mò",
            "back": "You won't believe what happened to me!"
          },
          {
            "id": "enc_fc02_9",
            "front": "Câu hỏi lặp cho: \"I lost my keys.\"",
            "back": "Did you?"
          },
          {
            "id": "enc_fc02_10",
            "front": "Nối sang chuyện của mình sau khi bạn kể xong",
            "back": "That reminds me of the time when ..."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i02_quiz",
      "moduleId": "enc_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 2: Stories in pictures (10 câu • 12 phút)",
      "summary": "Kiểm tra quá khứ đơn, tính từ -ed và -ing, câu hỏi, trình tự và phản ứng khi nghe kể.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enc_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I ...... my grandfather's old jacket at the party last night.",
            "options": [
              {
                "id": "a",
                "text": "wore"
              },
              {
                "id": "b",
                "text": "weared"
              },
              {
                "id": "c",
                "text": "worn"
              },
              {
                "id": "d",
                "text": "wear"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Wear là động từ bất quy tắc: wore. Worn là quá khứ phân từ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "enc_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: The instructions were very ......, so I asked for help.",
            "options": [
              {
                "id": "a",
                "text": "confused"
              },
              {
                "id": "b",
                "text": "confusing"
              },
              {
                "id": "c",
                "text": "confuse"
              },
              {
                "id": "d",
                "text": "confusion"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bản hướng dẫn gây ra sự khó hiểu nên dùng -ing. Người thì confused.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "enc_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Who ...... you this news?",
            "options": [
              {
                "id": "a",
                "text": "did tell"
              },
              {
                "id": "b",
                "text": "did told"
              },
              {
                "id": "c",
                "text": "told"
              },
              {
                "id": "d",
                "text": "tell"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Who là chủ ngữ nên động từ ở quá khứ, không có did.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "enc_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "What you did after the party?"
              },
              {
                "id": "b",
                "text": "What did you did after the party?"
              },
              {
                "id": "c",
                "text": "What you do after the party yesterday?"
              },
              {
                "id": "d",
                "text": "What did you do after the party?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Trật tự: What + did + you + động từ gốc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "enc_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: We had dinner. ......, we went for a walk.",
            "options": [
              {
                "id": "a",
                "text": "After"
              },
              {
                "id": "b",
                "text": "After that"
              },
              {
                "id": "c",
                "text": "Later that"
              },
              {
                "id": "d",
                "text": "After then"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "After cần danh từ hoặc mệnh đề phía sau. Đứng một mình thì dùng After that.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "enc_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: I got lost in the mountains last weekend. B: ......",
            "options": [
              {
                "id": "a",
                "text": "Did you? What happened?"
              },
              {
                "id": "b",
                "text": "Yes, I do."
              },
              {
                "id": "c",
                "text": "Are you?"
              },
              {
                "id": "d",
                "text": "You're welcome."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Câu trước ở quá khứ đơn (got) nên câu hỏi lặp là Did you?, rồi hỏi tiếp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "enc_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào hỏi về người nhận cuộc gọi?",
            "options": [
              {
                "id": "a",
                "text": "Who called Lan?"
              },
              {
                "id": "b",
                "text": "Who was calling Lan?"
              },
              {
                "id": "c",
                "text": "Did Lan call?"
              },
              {
                "id": "d",
                "text": "Who did Lan call?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Lan là người gọi (chủ ngữ), who là người nhận nên cần did.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "enc_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn vừa nghe kể một chuyện vui và nhớ đến chuyện của mình. Câu nào nối tự nhiên nhất?",
            "options": [
              {
                "id": "a",
                "text": "Now listen to me."
              },
              {
                "id": "b",
                "text": "Your story is finished."
              },
              {
                "id": "c",
                "text": "That reminds me of the time when I missed my train."
              },
              {
                "id": "d",
                "text": "I remember you that I missed my train."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "That reminds me of… nối từ chuyện của bạn sang chuyện của mình.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "enc_q02_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"We left the hotel at six. After we missed the first bus, we walked to the station. An hour later, a farmer gave us a ride. In the end, we arrived at noon, tired but happy.\" Chuyện gì xảy ra ngay trước khi bác nông dân cho đi nhờ?",
            "options": [
              {
                "id": "a",
                "text": "They walked to the station."
              },
              {
                "id": "b",
                "text": "They missed the last bus."
              },
              {
                "id": "c",
                "text": "They arrived at noon."
              },
              {
                "id": "d",
                "text": "They slept at the hotel."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thứ tự: rời khách sạn, lỡ xe, đi bộ ra ga, một giờ sau được cho đi nhờ, đến nơi lúc trưa.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "enc_q02_10",
            "type": "SINGLE_CHOICE",
            "content": "Bạn xem ảnh cũ và muốn biết ai có mặt cùng ông trong ảnh. Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "With who you stood, Grandpa?"
              },
              {
                "id": "b",
                "text": "Who were you standing with, Grandpa?"
              },
              {
                "id": "c",
                "text": "Who you were standing with, Grandpa?"
              },
              {
                "id": "d",
                "text": "Who did stand with, Grandpa?"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Trợ động từ were đứng trước chủ ngữ, giới từ with đứng cuối câu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 2"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i03_compare",
      "moduleId": "enc_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: \"Rẻ bằng\" nói thế nào, và \"không đắt bằng\" khác \"rẻ hơn\" ra sao?",
      "summary": "So sánh hơn, so sánh nhất, (not) as … as và tính từ tả chuyến đi.",
      "externalUrl": "https://www.youtube.com/watch?v=oGr7l3q7SMI",
      "contentText": "> Câu hỏi của bài: **một người bạn nói: \"The bus isn't as expensive as the train.\" Xe nào đắt hơn? Nhiều người trả lời sai vì nghe thấy chữ bus trước.**\n\nHọc xong bài này, bạn so sánh hai hay nhiều lựa chọn du lịch bằng ba cấu trúc và nói mức chênh nhiều hay ít *(CLO1, CLO4)*.\n\n*Dùng cùng giáo trình, bài 3A, trang 22 và 23.*\n\n## 1. Từ vựng: tả một chuyến đi\n\n| Tính từ | Nghĩa | Trái nghĩa hoặc từ gần nghĩa |\n| :--- | :--- | :--- |\n| convenient | thuận tiện | inconvenient |\n| authentic | đúng chất địa phương | touristy |\n| peaceful | yên bình | hectic |\n| memorable | đáng nhớ | forgettable |\n| crowded | đông người | empty |\n| affordable | giá vừa túi tiền | expensive |\n| remote | hẻo lánh | central |\n\n**Từ ghép với trip:** *go* **on** *a trip, a day trip, a business trip, a round trip*. *Travel* là động từ hoặc danh từ chung, không đếm được: nói *I had a great* **trip**, không nói *a great travel*.\n\n## 2. Ba cách so sánh\n\n| Ý nghĩa | Cấu trúc | Ví dụ |\n| :--- | :--- | :--- |\n| A hơn B | -er / more … **than** | The train is **more comfortable than** the bus. |\n| A ít hơn B | **less** … than | The bus is **less comfortable than** the train. |\n| A bằng B | **as** … **as** | The bus is **as fast as** the train. |\n| A không bằng B | **not as** … **as** | The bus is **not as expensive as** the train. |\n| Nhất trong nhóm | **the** -est / **the most** | Walking is **the cheapest** way. |\n\nĐó là lời đáp cho câu hỏi đầu bài: **tàu đắt hơn**. *A isn't as expensive as B* nghĩa là A thấp hơn B. Trong hội thoại hằng ngày, người ta thích *not as … as* hơn *less … than*, vì nghe nhẹ nhàng hơn.\n\n- **Chênh nhiều:** *much / a lot / far* cheaper. **Chênh ít:** *a little / a bit / slightly* cheaper. **Gần bằng:** *almost as cheap as*.\n- **Giữa hai as là tính từ gốc**, không thêm -er: *as* **cheap** *as*, không phải *as cheaper as*.\n- **Phát âm:** *as* và *than* đọc rất nhẹ /əz/, /ðən/. Trọng âm rơi vào tính từ: *as FAST as the train*.\n\n> [!EXAMPLE] Ví dụ 1: Du khách hay người đi khám phá?\n> **Lam:** My sister says I'm a tourist, not a traveler. I like **the most famous** places!\n> **Greta:** What's wrong with that? The Imperial City in Hue is **much more interesting than** a random street.\n> **Lam:** She sleeps in local homes. She says hotels **aren't as authentic as** a family's house.\n> **Greta:** Maybe, but my hotel was **just as friendly as** any home. And the shower was **a lot better**!\n> **Lam:** Ha! So which was **the most memorable** part of your trip?\n> **Greta:** Honestly? Getting lost. It was **less comfortable than** the tour bus, but I met **the kindest** people.\n> **Phân tích:** just as … as nhấn mạnh \"bằng y như\". Hai người không đồng ý hẳn, nhưng dùng so sánh để nêu lý do thay vì chê nhau.\n\n> [!EXAMPLE] Ví dụ 2: Chọn cách đi từ TP. Hồ Chí Minh ra Đà Nẵng\n\n| | Plane | Train | Bus |\n| :--- | :---: | :---: | :---: |\n| Giá (đồng) | 1,400,000 | 900,000 | 500,000 |\n| Thời gian | 1.5 h | 18 h | 20 h |\n| Thoải mái (1 đến 5) | 3 | 4 | 2 |\n\n**Bốn câu rút ra:** *The plane is* **by far the fastest***. The bus is* **slightly slower than** *the train. The bus* **isn't as comfortable as** *the train. The train is* **the most comfortable***, but it's* **not as cheap as** *the bus.* Số liệu trên là giả định để luyện tập.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i03_while",
      "moduleId": "enc_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: \"When I arrived, she left\" và \"she was leaving\": khác nhau một chữ, khác hẳn câu chuyện",
      "summary": "Hoạt động kỳ nghỉ, nghe ý chính yếu, quá khứ tiếp diễn và quá khứ đơn.",
      "externalUrl": "https://www.youtube.com/watch?v=uTB5I8V9Eog",
      "contentText": "> Câu hỏi của bài: **\"When I arrived, she left\" và \"When I arrived, she was leaving\": trong câu nào bạn còn kịp chào cô ấy ở cửa?**\n\nHọc xong bài này, bạn nói về kỳ nghỉ gần và xa, nghe ra những điểm chính và kể một việc xen vào giữa một việc khác *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 3B và 3C, trang 24 đến 27.*\n\n## 1. Đi nghỉ hay ở nhà nghỉ\n\n*Staycation* ghép từ *stay* và *vacation*: nghỉ ngơi tại nhà hoặc ngay trong thành phố mình.\n\n| Động từ | Cụm hay dùng |\n| :--- | :--- |\n| go | sightseeing, camping, on a guided tour, abroad |\n| book | a hotel, a flight, a tour |\n| rent | a motorcycle, a car, an apartment |\n| stay | at a hostel, with relatives, at home |\n| explore | the old town, your own neighborhood |\n| try | local food, water sports |\n| get | a tan, some rest, lost |\n\n**Nghe lấy điểm chính:** người nói thường báo trước bằng *First of all… / Another good thing is… / The main problem is…*. Từ mang ý chính được **đọc mạnh và chậm hơn**: *We SAVED a LOT of MONEY*. Hãy ghi các từ mạnh đó, mỗi điểm một dòng.\n\n> [!TIP] Góc nhìn Việt Nam\n> Tết Dương lịch 2027 rơi vào thứ Sáu nên người Việt được nghỉ **ba ngày** liền. Theo số liệu đầu tháng 11/2026 của Trip.com mà Báo Văn Hóa dẫn lại, lượng đơn đặt vé bay nội địa cho dịp này tăng **126%** so với cùng kỳ. Bài báo cũng ghi nhận xu hướng đi **ngắn ngày, gần, dễ bay**. Bạn sẽ chọn gì? Tập nói: *A staycation isn't as exciting as a trip, but it's much more relaxing.*\n> Nguồn: [Báo Văn Hóa, 3/12/2026](https://baovanhoa.vn/tet-duong-lich-2027-khach-viet-ruc-rich-san-ve-chot-phong.html)\n\n## 2. Quá khứ tiếp diễn\n\nCấu tạo: **was / were + V-ing**. Dùng để tả **việc đang diễn ra** tại một thời điểm trong quá khứ, hoặc làm **phông nền** cho câu chuyện.\n\n| Phông nền (dài) | Sự kiện (ngắn) |\n| :--- | :--- |\n| We **were driving** to Sa Pa | when the car **stopped**. |\n| While I **was sleeping**, | someone **took** my shoes. |\n| It **was raining** | when we **got** off the bus. |\n\nĐó là lời đáp cho câu hỏi đầu bài: *she* **was leaving** nghĩa là cô ấy **đang** đi ra, nên bạn còn gặp ở cửa. *She* **left** nghĩa là bạn đến **rồi** cô ấy mới đi, việc này nối tiếp việc kia.\n\n- **When + quá khứ đơn** (việc xen vào), **while + quá khứ tiếp diễn** (việc nền). Hai việc cùng kéo dài: *While I* **was cooking***, he* **was watching** *TV*.\n- **Động từ trạng thái** vẫn không dùng tiếp diễn: *I* **knew** *the way*, không nói *I was knowing the way*.\n- **Chuỗi hành động** dùng toàn quá khứ đơn: *I got up, opened the window and saw the sea.*\n\n> [!EXAMPLE] Ví dụ 1: Sự cố trên đường lên Hà Giang\n> *\"Last October, my friend Tuan and I* **were riding** *through the mountains in Ha Giang. The sun* **was going** *down, and we* **were looking** *for our homestay. Suddenly, my motorcycle* **made** *a strange noise and* **stopped**.\n> *While I* **was checking** *the engine, Tuan* **noticed** *a small light. An old woman* **was standing** *in front of her house. She* **didn't speak** *Vietnamese, but she* **understood** *the problem. She* **called** *her son, and he* **fixed** *the bike in ten minutes. When we* **tried** *to pay him, he* **laughed** *and* **gave** *us corn!\"*\n> **Phân tích:** ba câu đầu dựng cảnh bằng tiếp diễn. Từ Suddenly, sự kiện dồn dập nên chuyển sang quá khứ đơn. Understood là động từ trạng thái.\n\n> [!EXAMPLE] Ví dụ 2: Ghi chú khi nghe về một kỳ nghỉ tại nhà\n> *\"Last summer we stayed home.* **First of all***, we saved a lot of money.* **Another good thing** *was the time: no airports, no packing. We visited three museums in our own city!* **The main problem** *was my phone. While I was relaxing on the balcony, my boss was sending me messages.* **So next time***, I'm going to turn it off.\"*\n> **Ghi chú:** *+ money / + time, 3 museums / − phone, boss / next time: off*\n> **Ý chính của người nói:** *A staycation is good if you really stop working.*",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i03_narrative",
      "moduleId": "enc_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Viết lại một sự cố khi đi du lịch thế nào cho cuốn hút?",
      "summary": "Bố cục truyện kể, trạng từ chỉ cách thức và bài viết 120 đến 140 từ.",
      "externalUrl": "https://www.youtube.com/watch?v=ex4VpuYw2SE",
      "contentText": "> Câu hỏi của bài: **\"She drives careful\", \"She drives carefully\", \"She carefully drives the car\": câu nào sai, và vì sao \"He works hardly\" không có nghĩa như bạn tưởng?**\n\nHọc xong bài này, bạn viết truyện kể 120 đến 140 từ có cảnh nền, sự cố, cách giải quyết và dùng trạng từ cho sinh động *(CLO1, CLO4, CLO5)*.\n\n*Dùng cùng giáo trình, bài 3D, trang 28 và 29.*\n\n## 1. Trạng từ chỉ cách thức\n\n| Loại | Tính từ → trạng từ |\n| :--- | :--- |\n| + -ly | quiet → **quietly**, nervous → **nervously** |\n| Tận cùng y | angry → **angrily**, happy → **happily** |\n| Tận cùng le | comfortable → **comfortably**, terrible → **terribly** |\n| Bất quy tắc | good → **well**, fast → **fast**, hard → **hard**, late → **late** |\n\nĐó là lời đáp cho câu hỏi đầu bài: *She drives careful* sai, vì bổ nghĩa cho **động từ** thì cần trạng từ. Còn *hardly* không phải \"chăm chỉ\" mà là **hầu như không**: *He* **hardly** *works* nghĩa là anh ta gần như chẳng làm gì. Muốn khen thì nói *He works* **hard**.\n\n- **Vị trí:** thường đứng cuối câu, sau tân ngữ: *She opened the door* **slowly**. Không nói *She opened slowly the door*.\n- **Sau be, look, feel, sound** dùng **tính từ**: *He looked* **angry**, *The bed felt* **comfortable**.\n- **Trạng từ mở câu** cho biết thái độ của người kể: *Luckily, Unfortunately, Surprisingly, Suddenly*, kèm dấu phẩy.\n\n## 2. Bố cục bốn đoạn ngắn\n\n| Đoạn | Trả lời | Ngữ pháp chính |\n| :--- | :--- | :--- |\n| 1. Background | Ai, ở đâu, đang làm gì? | past continuous |\n| 2. Problem | Chuyện gì xảy ra? | simple past, *suddenly* |\n| 3. Solution | Giải quyết ra sao? | simple past, sequencers |\n| 4. Ending | Kết quả, bài học? | past + present |\n\n**Ba cách mở bài không nhàm:** bằng **âm thanh** (*\"Your bag isn't on the plane,\" she said.*), bằng **thời điểm** (*It was 2 a.m., and we were standing in an empty station.*), hoặc bằng **câu hỏi** (*Have you ever slept in an airport?*). Tránh mở bằng *I'm going to tell you about my trip*.\n\n> [!EXAMPLE] Ví dụ 1: Bài mẫu 130 từ\n> *\"It was 11 p.m., and we* **were standing** *outside a small hotel in Kuala Lumpur. Everything was dark. My mother* **was holding** *our bags, and my little sister* **was sleeping** *on my shoulder.*\n> *I knocked* **loudly***. Nobody answered. I looked at my phone* **nervously** *and checked the reservation again.* **Unfortunately***, I found the problem: our room was for the next night!*\n> *We didn't know what to do.* **Then** *a taxi driver stopped and asked* **politely** *if we needed help. He called his cousin, who had a guesthouse nearby.* **Fifteen minutes later***, we were drinking hot tea in her kitchen.*\n> *Her place wasn't* **as modern as** *the hotel, but it was* **the warmest** *welcome of our trip. The next day, we canceled the hotel and stayed with her. Now I always check the date* **carefully***. Twice!\"*\n> **Nhận xét:** ba trạng từ cách thức cho thấy cảm xúc mà không cần viết I was worried. Bài học nằm ở câu cuối.\n\n> [!EXAMPLE] Ví dụ 2: Làm câu văn sống động hơn\n> **Nhạt:** *The man was angry. He spoke. We left.*\n> **Rõ hơn:** *The man spoke to us* **angrily***, so we left* **quickly**.\n> **Có cảnh:** *We* **were taking** *photos in front of a gate when a man ran out and shouted at us* **angrily***. We apologized and left* **quickly***. Later, we learned that it was his house!*\n> **Lưu ý:** đừng cho mỗi động từ một trạng từ. Hai hoặc ba trạng từ đúng chỗ trong một đoạn là đủ.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **As + so sánh hơn:** *as bigger as* sai, phải là *as* **big** *as*.\n> **Lạm dụng quá khứ tiếp diễn:** *I was going to the beach every day last summer* cho thói quen. Nói *I* **went** *to the beach every day*.\n> **Tính từ thay cho trạng từ:** *He speaks English good* sai, phải là *He speaks English* **well**.\n> **Was với chủ ngữ số nhiều:** *We was waiting* sai, phải là *We* **were** *waiting*.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Viết lại với as … as hoặc not as … as: *Hue is quieter than Hanoi. (Hanoi…) The hostel and the hotel are both clean. (The hostel…) My bag is heavier than yours. (Your bag…)*\n2. Chia động từ quá khứ đơn hoặc tiếp diễn: *I ...... (wait) for the bus when it ...... (start) to rain. While they ...... (sleep), a thief ...... (take) their camera.*\n3. Đổi sang trạng từ: *He sang ...... (bad). They worked ...... (hard). She smiled ...... (happy).*\n4. Viết 120 đến 140 từ về một sự cố khi đi xa, theo bốn đoạn.\n\n*Đáp án: (1) Hanoi isn't as quiet as Hue. The hostel is as clean as the hotel. Your bag isn't as heavy as mine. (2) was waiting, started; were sleeping, took. (3) badly, hard, happily. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Modifying comparatives](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/modifying-comparatives).\n- [British Council LearnEnglish: Past continuous and past simple](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/past-continuous-past-simple).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i03_fc",
      "moduleId": "enc_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 3: Keep on traveling (10 thẻ)",
      "summary": "So sánh, từ vựng du lịch, quá khứ tiếp diễn và trạng từ cách thức.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enc_fc03_1",
            "front": "\"The bus isn't as expensive as the train.\" Xe nào đắt hơn?",
            "back": "The train."
          },
          {
            "id": "enc_fc03_2",
            "front": "Ba từ nói chênh lệch nhiều, ba từ nói chênh lệch ít",
            "back": "much, a lot, far; a little, a bit, slightly"
          },
          {
            "id": "enc_fc03_3",
            "front": "Authentic, remote, affordable, hectic nghĩa là gì?",
            "back": "đúng chất địa phương, hẻo lánh, vừa túi tiền, tất bật"
          },
          {
            "id": "enc_fc03_4",
            "front": "\"Chuyến đi tuyệt vời\": a great travel hay a great trip?",
            "back": "a great trip"
          },
          {
            "id": "enc_fc03_5",
            "front": "Staycation là gì?",
            "back": "Kỳ nghỉ ở nhà hoặc ngay trong thành phố mình"
          },
          {
            "id": "enc_fc03_6",
            "front": "When và while thường đi với thì nào khi kể việc xen ngang?",
            "back": "when + quá khứ đơn; while + quá khứ tiếp diễn"
          },
          {
            "id": "enc_fc03_7",
            "front": "Nói trời bắt đầu mưa giữa lúc bạn đang chờ xe buýt",
            "back": "I was waiting for the bus when it started to rain."
          },
          {
            "id": "enc_fc03_8",
            "front": "He works hard và He hardly works khác nhau thế nào?",
            "back": "làm chăm chỉ; hầu như không làm gì"
          },
          {
            "id": "enc_fc03_9",
            "front": "Trạng từ của: good, angry, fast, comfortable",
            "back": "well, angrily, fast, comfortably"
          },
          {
            "id": "enc_fc03_10",
            "front": "Bốn đoạn của một bài kể sự cố",
            "back": "Background, Problem, Solution, Ending"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i03_quiz",
      "moduleId": "enc_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 3: Keep on traveling (10 câu • 12 phút)",
      "summary": "Kiểm tra ba cách so sánh, quá khứ tiếp diễn, trạng từ, từ vựng du lịch và đọc hiểu.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enc_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: The hostel is as ...... as the hotel.",
            "options": [
              {
                "id": "a",
                "text": "cleaner"
              },
              {
                "id": "b",
                "text": "cleanest"
              },
              {
                "id": "c",
                "text": "clean"
              },
              {
                "id": "d",
                "text": "more clean"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Giữa hai as dùng tính từ gốc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "enc_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: While we ...... dinner, the lights went out.",
            "options": [
              {
                "id": "a",
                "text": "were having"
              },
              {
                "id": "b",
                "text": "was having"
              },
              {
                "id": "c",
                "text": "have had"
              },
              {
                "id": "d",
                "text": "are having"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "While đi với việc đang diễn ra trong quá khứ, we dùng were.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "enc_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Một nơi hẻo lánh, xa thành phố được gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "convenient"
              },
              {
                "id": "b",
                "text": "remote"
              },
              {
                "id": "c",
                "text": "crowded"
              },
              {
                "id": "d",
                "text": "touristy"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Remote là hẻo lánh. Touristy là đông khách du lịch, thiếu chất địa phương.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "enc_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào cùng nghĩa với \"The bus isn't as fast as the train\"?",
            "options": [
              {
                "id": "a",
                "text": "The bus is faster than the train."
              },
              {
                "id": "b",
                "text": "The train is as fast as the bus."
              },
              {
                "id": "c",
                "text": "The train isn't as fast as the bus."
              },
              {
                "id": "d",
                "text": "The train is faster than the bus."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Not as fast as nghĩa là chậm hơn, nên tàu nhanh hơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "enc_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "She speaks very good English and sings beautiful."
              },
              {
                "id": "b",
                "text": "She opened slowly the letter."
              },
              {
                "id": "c",
                "text": "She drives very careful."
              },
              {
                "id": "d",
                "text": "She opened the letter slowly."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Trạng từ cách thức đứng sau tân ngữ. Sing và drive cần trạng từ beautifully, carefully.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "enc_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: When the teacher ...... in, everybody ...... , so she asked for silence.",
            "options": [
              {
                "id": "a",
                "text": "was coming / talked"
              },
              {
                "id": "b",
                "text": "came / were talk"
              },
              {
                "id": "c",
                "text": "came / was talking"
              },
              {
                "id": "d",
                "text": "comes / was talking"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Cô vào là việc ngắn (came), cả lớp đang nói chuyện là việc nền. Everybody đi với was.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "enc_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: My brother has a new job. He works very ...... and gets home late.",
            "options": [
              {
                "id": "a",
                "text": "hard"
              },
              {
                "id": "b",
                "text": "hardly"
              },
              {
                "id": "c",
                "text": "harder"
              },
              {
                "id": "d",
                "text": "hardness"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trạng từ của hard là hard. Hardly nghĩa là hầu như không.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "enc_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Người nói dùng cụm nào để báo rằng sắp nêu điểm bất lợi chính?",
            "options": [
              {
                "id": "a",
                "text": "Another good thing is…"
              },
              {
                "id": "b",
                "text": "The main problem is…"
              },
              {
                "id": "c",
                "text": "First of all…"
              },
              {
                "id": "d",
                "text": "For example…"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "The main problem is… báo trước điểm bất lợi lớn nhất.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "enc_q03_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Tour A takes 3 hours and costs 25 dollars. Tour B takes 3 hours and costs 40 dollars. Tour C takes 6 hours and costs 60 dollars.\" Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Tour B is as cheap as Tour A."
              },
              {
                "id": "b",
                "text": "Tour C isn't as long as Tour B."
              },
              {
                "id": "c",
                "text": "Tour A is as long as Tour B, but it's cheaper."
              },
              {
                "id": "d",
                "text": "Tour B is the most expensive."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "A và B cùng 3 giờ, A rẻ hơn 15 đô la. C dài nhất và đắt nhất.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "enc_q03_10",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"I was walking back to the hostel when a boy ran after me. I was frightened and walked faster. He was shouting something. Finally, I stopped. He was holding my wallet!\" Vì sao cậu bé chạy theo người viết?",
            "options": [
              {
                "id": "a",
                "text": "He wanted to take the wallet."
              },
              {
                "id": "b",
                "text": "He was lost and frightened."
              },
              {
                "id": "c",
                "text": "He worked at the hostel."
              },
              {
                "id": "d",
                "text": "He wanted to return the wallet."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Cậu bé cầm ví của người viết và gọi, tức là muốn trả lại. Người sợ là người viết.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 3"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i03_midterm",
      "moduleId": "enc_m03",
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
            "id": "enc_qm_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: My sister ...... late for class.",
            "options": [
              {
                "id": "a",
                "text": "is never"
              },
              {
                "id": "b",
                "text": "never is"
              },
              {
                "id": "c",
                "text": "doesn't never"
              },
              {
                "id": "d",
                "text": "never be"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Never đứng sau be và đã mang nghĩa phủ định.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enc_qm_2",
            "type": "SINGLE_CHOICE",
            "content": "Người nào \"easygoing\"?",
            "options": [
              {
                "id": "a",
                "text": "Someone who always gives orders."
              },
              {
                "id": "b",
                "text": "Someone who is relaxed about small problems."
              },
              {
                "id": "c",
                "text": "Someone who wants to be famous."
              },
              {
                "id": "d",
                "text": "Someone who never shares."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Easygoing là dễ tính, thoải mái.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enc_qm_3",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Listen! Someone ...... the piano upstairs.",
            "options": [
              {
                "id": "a",
                "text": "plays"
              },
              {
                "id": "b",
                "text": "play"
              },
              {
                "id": "c",
                "text": "is playing"
              },
              {
                "id": "d",
                "text": "playing"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Listen! cho biết việc đang diễn ra ngay lúc này.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enc_qm_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "This bag is belonging to Ann."
              },
              {
                "id": "b",
                "text": "This bag belong to Ann."
              },
              {
                "id": "c",
                "text": "This bag is belong to Ann."
              },
              {
                "id": "d",
                "text": "This bag belongs to Ann."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Belong là động từ trạng thái nên dùng hiện tại đơn, ngôi thứ ba thêm s.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enc_qm_5",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I missed the bus. ...... I was late.",
            "options": [
              {
                "id": "a",
                "text": "Because"
              },
              {
                "id": "b",
                "text": "That's why"
              },
              {
                "id": "c",
                "text": "Because of"
              },
              {
                "id": "d",
                "text": "So that"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đi trễ là kết quả, nêu trong một câu mới nên dùng That's why.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enc_qm_6",
            "type": "SINGLE_CHOICE",
            "content": "Quá khứ của \"catch\" và \"feel\" là gì?",
            "options": [
              {
                "id": "a",
                "text": "caught / felt"
              },
              {
                "id": "b",
                "text": "catched / feeled"
              },
              {
                "id": "c",
                "text": "cought / fell"
              },
              {
                "id": "d",
                "text": "catch / felt"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Catch, caught. Feel, felt. Fell là quá khứ của fall.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enc_qm_7",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I was ...... when I called my teacher \"Mom\".",
            "options": [
              {
                "id": "a",
                "text": "embarrassing"
              },
              {
                "id": "b",
                "text": "embarrass"
              },
              {
                "id": "c",
                "text": "embarrassment"
              },
              {
                "id": "d",
                "text": "embarrassed"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Người cảm thấy thì dùng -ed. Tình huống thì embarrassing.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enc_qm_8",
            "type": "SINGLE_CHOICE",
            "content": "Câu trả lời là \"My uncle gave it to me.\" Câu hỏi nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Who did give you that watch?"
              },
              {
                "id": "b",
                "text": "Who did you give that watch?"
              },
              {
                "id": "c",
                "text": "Who gave you that watch?"
              },
              {
                "id": "d",
                "text": "Who you gave that watch?"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hỏi chủ ngữ (người cho) nên không dùng did.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enc_qm_9",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: The city ...... as the country.",
            "options": [
              {
                "id": "a",
                "text": "isn't as quiet"
              },
              {
                "id": "b",
                "text": "isn't as quieter"
              },
              {
                "id": "c",
                "text": "is quieter"
              },
              {
                "id": "d",
                "text": "isn't quiet"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Not as + tính từ gốc + as.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enc_qm_10",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I ...... my leg while I ...... football.",
            "options": [
              {
                "id": "a",
                "text": "was breaking / played"
              },
              {
                "id": "b",
                "text": "broke / was playing"
              },
              {
                "id": "c",
                "text": "broke / played"
              },
              {
                "id": "d",
                "text": "break / was playing"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đang chơi là việc nền, gãy chân là việc xen vào.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enc_qm_11",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: I failed my driving test yesterday. B: ......",
            "options": [
              {
                "id": "a",
                "text": "Me too. I like driving."
              },
              {
                "id": "b",
                "text": "That reminds me. What time is it?"
              },
              {
                "id": "c",
                "text": "Oh, no! Did you? What happened?"
              },
              {
                "id": "d",
                "text": "Yes, you are."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Một từ cảm xúc, câu hỏi lặp đúng thì và một câu hỏi tiếp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enc_qm_12",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: The old man walked ...... across the street.",
            "options": [
              {
                "id": "a",
                "text": "slow"
              },
              {
                "id": "b",
                "text": "slowness"
              },
              {
                "id": "c",
                "text": "more slow"
              },
              {
                "id": "d",
                "text": "slowly"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Bổ nghĩa cho động từ walked nên dùng trạng từ slowly.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enc_qm_13",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nghe: \"We saved money, and we slept a lot. The main problem was that my boss kept calling.\" Người nói chê điều gì?",
            "options": [
              {
                "id": "a",
                "text": "The price of the vacation"
              },
              {
                "id": "b",
                "text": "The calls from work"
              },
              {
                "id": "c",
                "text": "The bed"
              },
              {
                "id": "d",
                "text": "The long flight"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "The main problem was… báo trước điểm không hài lòng: sếp gọi liên tục.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enc_qm_14",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"The Star Hotel is 80 dollars a night and 10 minutes from the beach. The Palm is also 10 minutes from the beach, but it's 65 dollars. The Bay is 120 dollars and right on the beach.\" Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "The Palm is as close to the beach as the Star."
              },
              {
                "id": "b",
                "text": "The Palm is more expensive than the Star."
              },
              {
                "id": "c",
                "text": "The Bay isn't as close to the beach as the Star."
              },
              {
                "id": "d",
                "text": "The Star is the cheapest hotel."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Palm và Star cùng cách biển 10 phút. Palm rẻ nhất, Bay gần biển nhất.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enc_qm_15",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"I usually take the bus to work, but this month I'm riding my bike because the bus station is closed. It's tiring, but I feel healthier.\" Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "The writer never takes the bus."
              },
              {
                "id": "b",
                "text": "The writer works at the bus station."
              },
              {
                "id": "c",
                "text": "The writer thinks that riding is boring."
              },
              {
                "id": "d",
                "text": "The writer's bike rides are temporary."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "This month I'm riding chỉ việc tạm thời, còn thói quen là đi xe buýt.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enc_qm_16",
            "type": "SINGLE_CHOICE",
            "content": "Bạn muốn bạn mình kể thêm về chuyến đi. Câu nào giúp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Was it good?"
              },
              {
                "id": "b",
                "text": "Did you go by plane?"
              },
              {
                "id": "c",
                "text": "What was the most surprising thing that happened?"
              },
              {
                "id": "d",
                "text": "You went last week, right?"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Câu hỏi mở bắt đầu bằng What khiến người kia phải kể. Các câu kia chỉ cần đáp yes hoặc no.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          }
        ]
      },
      "estimatedMinutes": 16,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i04_predict",
      "moduleId": "enc_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Nói về tương lai của việc làm khi bạn không chắc chắn thì dùng gì?",
      "summary": "Will, may, might để dự đoán, mức độ chắc chắn và từ vựng về việc làm.",
      "externalUrl": "https://www.youtube.com/watch?v=ZXN3wROCpfs",
      "contentText": "> Câu hỏi của bài: **sếp nói: \"You might get the job\" và \"You'll probably get the job.\" Bạn nên ăn mừng ở câu nào?**\n\nHọc xong bài này, bạn đưa ra dự đoán về công việc, thể hiện mức chắc chắn và đặt câu hỏi về tương lai *(CLO1, CLO4, CLO8)*.\n\n*Dùng cùng giáo trình, bài 4A, trang 30 và 31.*\n\n## 1. Từ vựng về việc làm\n\n| Cụm từ | Nghĩa |\n| :--- | :--- |\n| work full-time / part-time | làm toàn thời gian / bán thời gian |\n| work from home / remotely | làm việc tại nhà / từ xa |\n| be self-employed | tự làm chủ |\n| apply for a job | nộp đơn xin việc |\n| earn a good salary | có lương tốt |\n| get promoted | được thăng chức |\n| quit / get fired | nghỉ việc / bị sa thải |\n| be in charge of | phụ trách |\n\n*Job* đếm được (*a job, two jobs*), *work* không đếm được (*a lot of work*). *Career* là cả chặng đường nghề nghiệp, còn *salary* là lương tháng hoặc năm, *wage* thường tính theo giờ.\n\n## 2. Thang chắc chắn\n\n| Mức chắc chắn (ước lượng) | Khẳng định | Phủ định |\n| :--- | :--- | :--- |\n| Rất chắc | will **definitely** change | **definitely** won't change |\n| Khá chắc | will **probably** change | **probably** won't change |\n| Có thể | **may / might** change | **may not / might not** change |\n\nĐó là lời đáp cho câu hỏi đầu bài: **You'll probably** *get the job* đáng mừng hơn. *Might* chỉ nói là có khả năng.\n\n- **Vị trí:** *will* **probably** *work* (sau will) nhưng *probably* **won't** *work* (trước won't).\n- **Sau may, might, will là động từ gốc**, không to, không s: *She might* **change** *jobs*.\n- **Hỏi về dự đoán:** *Do you think robots* **will** *take our jobs?* Ít ai hỏi *Might robots…?* Phủ định đặt ở think: *I* **don't think** *they will*.\n\n> [!EXAMPLE] Ví dụ 1: Hai sinh viên bàn về nghề của mình\n> **Nhi:** I'm studying accounting. My uncle says computers **will do** all the work in ten years!\n> **Pavel:** I don't think they **will do** everything. They**'ll probably check** the numbers, but people **will** still **want** advice from a real person.\n> **Nhi:** Maybe. My job **might be** very different, then.\n> **Pavel:** It **may become** more interesting! You **probably won't spend** all day with spreadsheets.\n> **Nhi:** And what about nurses?\n> **Pavel:** Hospitals **will definitely need** us. But a machine **might bring** the medicine!\n> **Phân tích:** người chú nói will như chắc chắn. Pavel làm mềm bằng probably và might, nhờ vậy ý kiến nghe hợp lý hơn.\n\n> [!EXAMPLE] Ví dụ 2: Đoạn văn dự đoán 60 từ\n> *\"In ten years, I think many people in my field* **will work** *from home two or three days a week. Offices* **may get** *smaller, and some companies* **might not have** *an office at all. We***'ll probably use** *English more often, because our teams* **will be** *in different countries. One thing* **definitely won't change***: we***'ll** *still* **need** *coffee in the morning.\"*\n> **Để ý:** mỗi dự đoán có mức chắc chắn riêng. Nếu câu nào cũng dùng will, bài nghe như lời tiên tri.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo Cục Thống kê, trong quý III năm 2026, khu vực **dịch vụ** có **21,7 triệu** lao động (41,0%), **công nghiệp và xây dựng** có **18,0 triệu** (33,9%), còn **nông, lâm nghiệp và thủy sản** có **13,3 triệu** (25,1%). Thu nhập bình quân của người lao động là **9,2 triệu đồng** một tháng. Tập dự đoán: *In ten years, services* **will probably** *be even bigger, and farming* **might** *need fewer people.*\n> Nguồn: [Cục Thống kê, tháng 10/2026](https://www.nso.gov.vn/tin-tuc-thong-ke/2026/10/thong-cao-bao-chi-ve-tinh-hinh-lao-dong-viec-lam-quy-iii-va-9-thang-nam-2026/)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i04_plans",
      "moduleId": "enc_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: \"I'm going to call her\" hay \"I'm calling her at 3\"? Dự định và lịch hẹn",
      "summary": "Đọc lướt, từ thay thế trong bài đọc, be going to và hiện tại tiếp diễn cho kế hoạch.",
      "externalUrl": "https://www.youtube.com/watch?v=8HUj-FNEQiU",
      "contentText": "> Câu hỏi của bài: **bạn rủ đồng nghiệp ăn trưa, người đó đáp: \"Sorry, I'm meeting a client at noon.\" Vì sao không nói \"I will meet a client\"?**\n\nHọc xong bài này, bạn đọc nhanh một bài báo, hiểu it, they, this chỉ cái gì, và nói về dự định, lịch hẹn cùng quyết định tức thì *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 4B và 4C, trang 32 đến 35.*\n\n## 1. Đọc lướt và lần theo từ thay thế\n\n**Đọc lướt:** đọc tiêu đề, câu đầu mỗi đoạn và câu cuối bài. Hai phút là đủ để nói bài viết về điều gì. **Từ thay thế** (*it, they, them, this, that, one, there*) giúp người viết khỏi lặp từ. Hãy hỏi: từ này trỏ về cái gì **ở phía trước**?\n\n> [!EXAMPLE] Ví dụ 1: Bài đọc: Chán một chút cũng tốt?\n> *\"When was the last time you were bored? For many people,* **it** *almost never happens now. We have phones, and* **they** *are always in our hands. On the bus, in an elevator, in the bathroom, we look at* **them**.\n> *Some teachers think* **this** *is a problem. Children who are never bored don't need to invent games. One teacher in our story, Mr. Vinh, started a 'nothing hour' on Fridays. No phones, no books, no tasks. In the first week, his students hated* **it***. By the fourth week, two of* **them** *were writing a song* **there**.\n> *So the next time you feel bored, don't reach for your phone. Wait ten minutes. You might get your best idea of the day.\"* (bài tự soạn, nhân vật hư cấu)\n> **Lần theo từ:** *it (1) = being bored; they, them = phones; this = never being bored; it (2) = the nothing hour; them = his students; there = in the nothing hour.*\n> **Ý chính:** *A little boredom can make people creative.*\n\n## 2. Ba cách nói về tương lai gần\n\n| Cách nói | Dùng khi | Ví dụ |\n| :--- | :--- | :--- |\n| **be going to** | **dự định** đã nghĩ từ trước | I**'m going to look** for a new job. |\n| **hiện tại tiếp diễn** | **lịch hẹn** đã chốt với người khác, có giờ hoặc nơi | I**'m having** an interview at 9 on Monday. |\n| **will** | **quyết định ngay lúc nói**, lời hứa, lời đề nghị giúp | The phone's ringing. I**'ll get** it! |\n\nĐó là lời đáp cho câu hỏi đầu bài: buổi gặp khách đã **hẹn trước**, nên dùng *I'm meeting*. *I will meet* nghe như vừa nghĩ ra để từ chối bạn. Ranh giới giữa *be going to* và tiếp diễn khá mềm: nhiều khi cả hai đều đúng, nhưng lịch có giờ thì tiếp diễn tự nhiên hơn.\n\n**Want và won't** nghe rất giống nhau: *I* **want** *to go* /wɑnt/ và *I* **won't** *go* /woʊnt/. *Won't* có âm \"âu\" dài và **không** có *to* phía sau. Khi nói nhanh, *going to* thành /ˈɡənə/. Bạn cần nghe được, nhưng đừng viết *gonna* trong thư công việc.\n\n> [!EXAMPLE] Ví dụ 2: Ông chủ đi làm nhân viên một tuần\n> **Reporter:** Mr. Loc, you own twelve restaurants. Why **are** you **going to work** as a waiter?\n> **Mr. Loc:** I want to see the real problems. I**'m starting** tomorrow at 6 a.m. in our Vung Tau restaurant.\n> **Reporter:** Do the staff know?\n> **Mr. Loc:** No! I**'m going to use** another name. My daughter **is meeting** me tonight to change my hair.\n> **Reporter:** And after that week?\n> **Mr. Loc:** I**'m having** dinner with all the staff on Sunday evening. Then I**'ll tell** them the truth.\n> **Reporter:** Could I come with you?\n> **Mr. Loc:** Hmm… OK, but no cameras. I**'ll call** you after this interview.\n> **Phân tích:** starting tomorrow at 6, meeting me tonight, having dinner on Sunday là lịch đã chốt. Going to use là dự định. I'll call you là quyết định ngay lúc nói.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i04_phone",
      "moduleId": "enc_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Gọi điện công việc bằng tiếng Anh mà không nghe kịp thì làm sao?",
      "summary": "Mở đầu cuộc gọi, để lại lời nhắn, xử lý khi không nghe rõ và hẹn lịch.",
      "externalUrl": "https://www.youtube.com/watch?v=aDaf4-7KDkk",
      "contentText": "> Câu hỏi của bài: **bạn gọi đến công ty và nghe: \"Hold on a second, I'll put you through.\" Bạn nên làm gì: gác máy, nói tiếp hay chờ?**\n\nHọc xong bài này, bạn gọi và nhận điện thoại công việc, để lại lời nhắn đầy đủ, nhờ nhắc lại một cách lịch sự và chốt lịch hẹn *(CLO2, CLO3, CLO4, CLO8)*.\n\n*Dùng cùng giáo trình, bài 4D, trang 36 và 37.*\n\n## 1. Câu dùng theo từng bước của cuộc gọi\n\n| Bước | Người gọi | Người nghe |\n| :--- | :--- | :--- |\n| Mở đầu | Hello, **this is** Nam Tran from Sao Mai Travel. | Good morning, Green Office. How can I help you? |\n| Xin gặp | Could I speak to Ms. Bennett, please? | **Hold on**, please. I'll **put you through**. |\n| Người cần gặp vắng | Can I leave a message? | I'm afraid she's not available. **Can I take a message?** |\n| Nội dung | Could you ask her to **call me back**? | Sure. Could I have your number? |\n| Kết | Thanks for your help. Goodbye. | I'll give her the message. Goodbye. |\n\nĐó là lời đáp cho câu hỏi đầu bài: **chờ máy**. *Hold on* là chờ, *put you through* là nối máy cho người bạn cần gặp. Còn *hang up* mới là gác máy.\n\n**Trên điện thoại nói This is…**, không nói *I am Nam* hay *Here is Nam*. Hỏi tên người gọi: *May I ask who's calling?* chứ không hỏi *Who are you?*\n\n## 2. Khi không nghe kịp\n\n| Vấn đề | Nói |\n| :--- | :--- |\n| Nói quá nhanh | I'm sorry, could you **speak more slowly**, please? |\n| Không nghe rõ | Sorry, I **didn't catch** that. Could you say it again? |\n| Sóng yếu | I'm sorry, **you're breaking up**. Can I call you back? |\n| Tên khó | **How do you spell** that, please? |\n| Kiểm tra lại | **Let me read that back** to you: 0-9-1… |\n\nNhờ nhắc lại **không phải là kém**. Người chuyên nghiệp luôn đọc lại số điện thoại, ngày và giờ. Với số, đọc từng chữ số: *0 = \"oh\"* hoặc *\"zero\"*, *55 = \"double five\"* hoặc *\"five five\"*. Cẩn thận *thirTEEN* và *THIRty*.\n\n> [!EXAMPLE] Ví dụ 1: Để lại lời nhắn\n> **Reception:** Good afternoon, Bright Design. How can I help you?\n> **Thu:** Hello, **this is** Thu Pham from Hoa Sen Printing. **Could I speak to** Mr. Osman, please?\n> **Reception:** I'm afraid he**'s having** a meeting with a client right now. **Can I take a message?**\n> **Thu:** Yes, please. Could you tell him that the posters **are arriving** on Thursday, not Tuesday?\n> **Reception:** Sorry, **I didn't catch that**. Thursday or Tuesday?\n> **Thu:** **Thursday.** And could you ask him to **call me back** before five? My number is 0912 334 055.\n> **Reception:** **Let me read that back:** 0912, double three four, zero double five. Is that right?\n> **Thu:** Perfect. Thank you!\n> **Phân tích:** lời nhắn đủ bốn phần: ai, về việc gì, cần làm gì, trước lúc nào. Số điện thoại trong ví dụ là số minh họa.\n\n> [!EXAMPLE] Ví dụ 2: Hẹn lịch gặp qua điện thoại\n> **Mr. Osman:** Hi, Thu. I got your message. Can we meet to check the colors? **Are you free** on Friday morning?\n> **Thu:** I'm sorry, I**'m visiting** a factory on Friday morning. **How about** Friday at 2?\n> **Mr. Osman:** Let me see… I**'m picking up** my kids at three. **Could we make it** 1:30?\n> **Thu:** **1:30 works for me.** At your office?\n> **Mr. Osman:** Yes, on the third floor. I**'ll send** you the address.\n> **Thu:** Great. **So that's** Friday at 1:30, at your office. See you then!\n> **Bốn bước hẹn lịch:** *hỏi lịch → từ chối kèm lý do → đề xuất giờ khác → nhắc lại để chốt.*\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Might to:** *I might to change jobs* sai, phải là *I might* **change** *jobs*.\n> **Will cho lịch đã hẹn:** *I will see the dentist at 4 today* nghe gượng. Nói *I***'m seeing** *the dentist at 4 today*.\n> **I think he won't:** đúng ngữ pháp nhưng kém tự nhiên hơn *I* **don't think** *he* **will**.\n> **A work:** *I found a work* sai, phải là *I found* **a job** hoặc *I found* **work**.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Viết lại với từ trong ngoặc: *It's possible that she'll quit (might). I'm fairly sure it won't rain (probably). I'm certain that prices will go up (definitely).*\n2. Chọn dạng đúng nhất: *\"It's hot in here.\" \"(I'll open / I'm opening) the window.\" — \"Are you free tonight?\" \"No, (I'll have / I'm having) dinner with my boss at 7.\"*\n3. Viết lời nhắn bốn phần cho tình huống: bạn không đến họp được lúc 10 giờ sáng mai và muốn dời sang 2 giờ chiều.\n4. Đóng vai: gọi điện cho bạn cùng nhóm để hẹn lịch làm dự án, có ít nhất một lần nhờ nhắc lại và một lần đọc lại thông tin.\n\n*Đáp án: (1) She might quit. It probably won't rain. Prices will definitely go up. (2) I'll open, I'm having. (3) Gợi ý: Hello, this is (name). I'm calling about tomorrow's meeting. I'm afraid I can't come at 10. Could we move it to 2 p.m.? Please call me back today. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Future, degrees of certainty](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/future-degrees-certainty).\n- [British Council LearnEnglish: Future forms](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/future-forms-will-be-going-present-continuous).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i04_fc",
      "moduleId": "enc_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 4: The working world (10 thẻ)",
      "summary": "Dự đoán, việc làm, ba cách nói tương lai và tiếng Anh qua điện thoại.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enc_fc04_1",
            "front": "Xếp từ chắc nhất đến ít chắc nhất: might, will definitely, will probably",
            "back": "will definitely, will probably, might"
          },
          {
            "id": "enc_fc04_2",
            "front": "Probably đứng đâu với will và won't?",
            "back": "will probably go; probably won't go"
          },
          {
            "id": "enc_fc04_3",
            "front": "Get promoted, quit, be in charge of, be self-employed nghĩa là gì?",
            "back": "được thăng chức, nghỉ việc, phụ trách, tự làm chủ"
          },
          {
            "id": "enc_fc04_4",
            "front": "Job và work khác nhau thế nào về ngữ pháp?",
            "back": "job đếm được, work không đếm được"
          },
          {
            "id": "enc_fc04_5",
            "front": "Nói về cuộc phỏng vấn đã hẹn 9 giờ thứ Hai",
            "back": "I'm having an interview at 9 on Monday."
          },
          {
            "id": "enc_fc04_6",
            "front": "Điện thoại reo và bạn quyết định nghe máy",
            "back": "I'll get it!"
          },
          {
            "id": "enc_fc04_7",
            "front": "Tự giới thiệu tên trên điện thoại",
            "back": "Hello, this is Nam Tran."
          },
          {
            "id": "enc_fc04_8",
            "front": "Hold on, put through, hang up, call back nghĩa là gì?",
            "back": "chờ máy, nối máy, gác máy, gọi lại"
          },
          {
            "id": "enc_fc04_9",
            "front": "Báo rằng bạn chưa nghe rõ và nhờ nói lại",
            "back": "Sorry, I didn't catch that. Could you say it again?"
          },
          {
            "id": "enc_fc04_10",
            "front": "Đọc lại số điện thoại để kiểm tra",
            "back": "Let me read that back to you."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i04_quiz",
      "moduleId": "enc_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 4: The working world (10 câu • 12 phút)",
      "summary": "Kiểm tra dự đoán, ba cách nói tương lai, từ vựng việc làm, từ thay thế và điện thoại.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enc_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: She ...... change jobs next year. She isn't sure yet.",
            "options": [
              {
                "id": "a",
                "text": "might"
              },
              {
                "id": "b",
                "text": "might to"
              },
              {
                "id": "c",
                "text": "mights"
              },
              {
                "id": "d",
                "text": "will definitely"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chưa chắc nên dùng might + động từ gốc, không có to.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "enc_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: He ...... for a job at a bank last week.",
            "options": [
              {
                "id": "a",
                "text": "promoted"
              },
              {
                "id": "b",
                "text": "applied"
              },
              {
                "id": "c",
                "text": "earned"
              },
              {
                "id": "d",
                "text": "hired"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Apply for a job là nộp đơn xin việc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "enc_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: It ...... rain tonight. The sky is clear.",
            "options": [
              {
                "id": "a",
                "text": "won't probably"
              },
              {
                "id": "b",
                "text": "doesn't probably"
              },
              {
                "id": "c",
                "text": "probably won't"
              },
              {
                "id": "d",
                "text": "probably not will"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Probably đứng trước won't.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "enc_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào nói về một lịch hẹn đã chốt?",
            "options": [
              {
                "id": "a",
                "text": "I might see Dr. Lee one day."
              },
              {
                "id": "b",
                "text": "I'll call Dr. Lee now."
              },
              {
                "id": "c",
                "text": "I want to see Dr. Lee."
              },
              {
                "id": "d",
                "text": "I'm seeing Dr. Lee at 10 on Tuesday."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hiện tại tiếp diễn kèm giờ cụ thể là lịch đã hẹn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "enc_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: Oh no, I forgot my wallet! B: Don't worry. ......",
            "options": [
              {
                "id": "a",
                "text": "I'm paying for you every day."
              },
              {
                "id": "b",
                "text": "I'll pay for you."
              },
              {
                "id": "c",
                "text": "I'm going to paid for you."
              },
              {
                "id": "d",
                "text": "I pay you yesterday."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Quyết định và đề nghị giúp ngay lúc nói dùng will.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "enc_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: Could I speak to Mr. Cole, please? B: ...... I'll put you through.",
            "options": [
              {
                "id": "a",
                "text": "Hold on, please."
              },
              {
                "id": "b",
                "text": "Hang up, please."
              },
              {
                "id": "c",
                "text": "Who are you?"
              },
              {
                "id": "d",
                "text": "Call me back, please."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hold on là chờ máy để được nối. Hang up là gác máy.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "enc_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Đường truyền kém, tiếng người kia lúc có lúc không. Bạn nói gì?",
            "options": [
              {
                "id": "a",
                "text": "I'm sorry, you're putting through."
              },
              {
                "id": "b",
                "text": "I'm sorry, you're hanging up."
              },
              {
                "id": "c",
                "text": "I'm sorry, you're speaking slowly."
              },
              {
                "id": "d",
                "text": "I'm sorry, you're breaking up."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "You're breaking up nghĩa là tiếng bị ngắt quãng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "enc_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Some companies tried a four-day week. They were surprised, because it didn't reduce sales.\" Từ \"it\" chỉ cái gì?",
            "options": [
              {
                "id": "a",
                "text": "the companies"
              },
              {
                "id": "b",
                "text": "the sales"
              },
              {
                "id": "c",
                "text": "the four-day week"
              },
              {
                "id": "d",
                "text": "the surprise"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "It trỏ về tuần làm bốn ngày. They mới trỏ về các công ty.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "enc_q04_9",
            "type": "SINGLE_CHOICE",
            "content": "Đồng nghiệp nhắn: \"Meeting Mr. Park at 11, lunch with the team at 12:30, then I'm free until 4.\" Bạn cần gặp 45 phút. Giờ nào hợp?",
            "options": [
              {
                "id": "a",
                "text": "2:30 p.m."
              },
              {
                "id": "b",
                "text": "11:15 a.m."
              },
              {
                "id": "c",
                "text": "12:30 p.m."
              },
              {
                "id": "d",
                "text": "3:45 p.m."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sau bữa trưa đến 4 giờ là rảnh. 2:30 cộng 45 phút là 3:15. Còn 3:45 sẽ kéo đến 4:30.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "enc_q04_10",
            "type": "SINGLE_CHOICE",
            "content": "Bạn khá chắc nhưng không chắc hẳn rằng công ty sẽ mở văn phòng mới. Câu nào nói đúng mức đó?",
            "options": [
              {
                "id": "a",
                "text": "The company will definitely open a new office."
              },
              {
                "id": "b",
                "text": "The company will probably open a new office."
              },
              {
                "id": "c",
                "text": "The company won't open a new office."
              },
              {
                "id": "d",
                "text": "The company opens probably a new office yesterday."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Will probably là khá chắc. Will definitely là rất chắc.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 4"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i05_should",
      "moduleId": "enc_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Khuyên người khác mà không ra lệnh thì nói thế nào?",
      "summary": "Từ vựng sức khỏe, should và shouldn't, các cách nói nhẹ hơn và cách đáp lại lời khuyên.",
      "externalUrl": "https://www.youtube.com/watch?v=rld1iPubpNk",
      "contentText": "> Câu hỏi của bài: **bạn cùng phòng nói \"I have a terrible headache.\" Bạn đáp \"You must sleep now!\" Câu đó đúng ngữ pháp, nhưng vì sao nghe khó chịu?**\n\nHọc xong bài này, bạn mô tả triệu chứng thông thường, đưa lời khuyên với mức mạnh nhẹ khác nhau và biết khi nào nên khuyên đi khám *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 5A, trang 40 và 41.*\n\n## 1. Nói về sức khỏe\n\n| Cấu trúc | Ví dụ | Nghĩa |\n| :--- | :--- | :--- |\n| have a + danh từ | a cold, a fever, a cough, a headache, a sore throat | bị cảm, sốt, ho, đau đầu, đau họng |\n| have + không a | (the) flu, food poisoning | cúm, ngộ độc thực phẩm |\n| my … hurts | My back **hurts**. My feet **hurt**. | đau ở đâu đó |\n| feel + tính từ | sick, dizzy, exhausted | buồn nôn hoặc ốm, chóng mặt, kiệt sức |\n| động từ | cut, burn, break, sprain | đứt, bỏng, gãy, bong gân |\n\n**Hurt không dùng với người làm chủ ngữ khi nói đau:** nói *My head hurts* hoặc *I have a headache*, không nói *I am hurt my head*. Thuốc thì **take** chứ không *drink*: *take some medicine, take a painkiller*. *Prescription* là đơn thuốc của bác sĩ, *pharmacy* hoặc *drugstore* là nhà thuốc.\n\n## 2. Thang lời khuyên\n\n| Mức | Cách nói | Ví dụ |\n| :--- | :--- | :--- |\n| Nhẹ | Why don't you…? / How about + V-ing? | Why don't you **take** a break? / How about **going** for a walk? |\n| Vừa | You **should** / **shouldn't** + động từ gốc | You **should drink** more water. You **shouldn't skip** breakfast. |\n| Vừa, thân mật | I think you should… / If I were you, I'd… | **I don't think you should** go to work today. |\n| Mạnh | You **really should**… / You **have to**… | You **really should see** a doctor. |\n\nĐó là lời đáp cho câu hỏi đầu bài: *You must* là mệnh lệnh, người nói đặt mình ở trên. Với bạn bè, *Why don't you lie down for a while?* vừa quan tâm vừa để người kia tự quyết. Chỉ dùng mức mạnh khi có **nguy hiểm thật**.\n\n- **Should không có to và không có s:** *She should* **rest**. Không nói *She shoulds to rest*.\n- **Hỏi xin lời khuyên:** *What should I do? Should I see a doctor?*\n- **Advice không đếm được:** *some advice, a piece of advice*, không nói *an advice*. Động từ là *advise* /z/.\n\n> [!EXAMPLE] Ví dụ 1: Ở nhà thuốc\n> **Pharmacist:** Hi. How can I help you?\n> **Duy:** I **have a sore throat** and a cough. **Should I take** antibiotics?\n> **Pharmacist:** Not without a prescription. How long have you had it?\n> **Duy:** Two days. I also **feel exhausted**.\n> **Pharmacist:** Do you have a fever or trouble breathing?\n> **Duy:** No, I don't.\n> **Pharmacist:** Then you **should rest** and **drink** warm water. You **shouldn't go** to the gym this week. If you get a high fever, or if you don't feel better soon, you **really should see** a doctor.\n> **Duy:** That makes sense. Thanks for the advice.\n> **Phân tích:** dược sĩ hỏi trước rồi mới khuyên, và chỉ dùng really should cho tình huống nghiêm trọng. Bài này dạy tiếng Anh, không thay cho lời khuyên y tế.\n\n> [!EXAMPLE] Ví dụ 2: Đáp lại lời khuyên\n> **Nhận:** *That's a good idea. I'll try that. / You're probably right.*\n> **Nhận một nửa:** *I guess I should, but I don't have time this week.*\n> **Từ chối nhẹ nhàng:** *Thanks, but I've already tried that. / I'm not sure that will work for me.*\n> **Luyện đôi:** một người nêu vấn đề (*I can't sleep, my back hurts, I eat too much instant food*), người kia đưa hai lời khuyên ở hai mức khác nhau.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i05_first",
      "moduleId": "enc_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: \"If I'll have time\" sai ở đâu? Nói về kết quả có thể xảy ra",
      "summary": "Căng thẳng, cụm động từ do, make, have, take, câu điều kiện loại 1 và nghe chi tiết.",
      "externalUrl": "https://www.youtube.com/watch?v=8VETylIxyhw",
      "contentText": "> Câu hỏi của bài: **\"If it rains tomorrow, we'll stay home.\" Mưa là chuyện ngày mai, vậy tại sao lại viết rains chứ không phải will rain?**\n\nHọc xong bài này, bạn nói về áp lực hằng ngày, ghép đúng do, make, have, take và nêu kết quả có thể xảy ra bằng câu điều kiện loại 1 *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 5B và 5C, trang 42 đến 45.*\n\n## 1. Do, make, have hay take?\n\n| do | make | have | take |\n| :--- | :--- | :--- | :--- |\n| housework | a decision | an argument | a break |\n| exercise | a mistake | a good time | a nap |\n| your best | an effort | a conversation | a risk |\n| a favor (for) | plans | a problem | care of |\n| research | friends | a dream | a deep breath |\n\nMẹo chung: *do* đi với **việc phải làm**, *make* với **thứ được tạo ra**. Mẹo này đúng nhiều nhưng không phải luôn luôn, nên hãy học cả cụm: *take a break*, chứ không học riêng *take*.\n\n## 2. Câu điều kiện loại 1\n\n| Mệnh đề if (điều kiện) | Mệnh đề chính (kết quả) |\n| :--- | :--- |\n| If + **hiện tại đơn** | will / won't / might / can + động từ gốc |\n| If you **don't sleep** enough, | you**'ll feel** worse tomorrow. |\n| If I **finish** early, | I **might go** swimming. |\n\nĐó là lời đáp cho câu hỏi đầu bài: sau *if*, tiếng Anh dùng **hiện tại đơn** dù nói về tương lai. *Will* chỉ xuất hiện ở vế kết quả. Quy tắc này cũng đúng với *when, as soon as, before, after, until*: *I'll call you* **when I get** *home*.\n\n- **If hay when?** *If* là có thể xảy ra, *when* là chắc chắn sẽ xảy ra: **If** *I pass the test…* nhưng **When** *I finish this course…*\n- **Unless = if not:** *You'll be tired* **unless** *you go to bed now.*\n- **Dấu phẩy** chỉ cần khi if đứng đầu câu.\n- **'ll** đọc rất nhẹ: *I'll* nghe gần như *all*. Đừng bỏ mất nó khi viết chính tả.\n\n> [!EXAMPLE] Ví dụ 1: Tuần thi\n> **Ha:** You look stressed. Are you OK?\n> **Mateo:** Not really. I have three exams, and I keep **making mistakes** in the practice tests. **If I fail** statistics, my parents **will be** so disappointed.\n> **Ha:** When did you last **take a break**?\n> **Mateo:** Yesterday? I think?\n> **Ha:** **If you don't rest**, you **won't remember** anything. Let's **take a walk**, just twenty minutes.\n> **Mateo:** But **if I go** out now, I **won't finish** this chapter.\n> **Ha:** You**'ll finish** it faster **when you come** back. And **if** you **want**, I**'ll help** you with the formulas.\n> **Mateo:** OK. You **make** a good point!\n> **Phân tích:** không câu nào có will ngay sau if hay when. Ha không chê, mà nêu kết quả của từng lựa chọn rồi đề nghị giúp.\n\n## 3. Nghe chi tiết và âm nối\n\nKhi một từ tận cùng bằng **phụ âm** và từ sau bắt đầu bằng **nguyên âm**, chúng dính vào nhau: *take‿a‿break* nghe như \"tay-ka-break\", *work‿out*, *get‿up‿early*. Khi nghe chi tiết, hãy **đọc trước câu hỏi**, đoán loại từ cần điền (số, giờ, danh từ), rồi chỉ chờ thông tin đó.\n\n> [!EXAMPLE] Ví dụ 2: Đọc to và điền ba chỗ trống\n> *\"I'm Farah, and I'm a nurse. I work twelve hours a day, so I get really stressed. I do two things. First, I turn off my phone at nine thirty. Second, I walk home instead of taking the bus. It takes thirty-five minutes, and I listen to nothing. If I have a really bad day, I call my sister. She doesn't give me advice. She just listens.\"*\n> **Câu hỏi:** *Phone off at ......? Walk home takes ...... minutes? On a bad day she calls her ......?*\n> **Đáp án:** *9:30, 35, sister.*\n> **Bẫy:** twelve là số giờ làm, không trả lời câu nào. Hãy bám câu hỏi, đừng ghi mọi con số nghe được.\n\n> [!TIP] Góc nhìn Việt Nam\n> Bài viết nhân Ngày Sức khỏe Tâm thần Thế giới trên báo Sức khỏe & Đời sống (10/10/2026) nhắc lại một khảo sát năm 2021 với **5.996** thanh thiếu niên 10 đến 17 tuổi: **21,7%** có vấn đề sức khỏe tâm thần trong 12 tháng trước đó, nhưng trong số ấy chỉ **8,4%** từng dùng dịch vụ hỗ trợ hoặc tư vấn. Nếu bạn hoặc bạn bè căng thẳng kéo dài, nói với một người tin cậy, phòng tư vấn của trường hay bác sĩ là việc bình thường. Câu mở đầu dễ nhất: *I'm having a hard time. Can we talk?*\n> Nguồn: [Sức khỏe & Đời sống, 10/10/2026](https://suckhoedoisong.vn/suc-khoe-tam-than-tai-viet-nam-tu-nhan-dien-ganh-nang-den-hanh-dong-cham-soc-toan-dien-16926101116042517.htm)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i05_email",
      "moduleId": "enc_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Viết e-mail xin lời khuyên của bạn bè thế nào?",
      "summary": "Từ vựng cảm xúc, từ chỉ mức độ, bố cục e-mail thân mật và thư trả lời.",
      "externalUrl": "https://www.youtube.com/watch?v=3-QoPcJHQws",
      "contentText": "> Câu hỏi của bài: **e-mail gửi bạn thân mở bằng \"Dear Sir\" và kết bằng \"Yours faithfully\". Người nhận sẽ nghĩ gì?**\n\nHọc xong bài này, bạn viết e-mail thân mật 100 đến 120 từ để kể vấn đề và xin lời khuyên, rồi viết thư trả lời có cảm thông và gợi ý *(CLO1, CLO3, CLO4)*.\n\n*Dùng cùng giáo trình, bài 5D, trang 46 và 47.*\n\n## 1. Gọi tên cảm xúc và nói mức độ\n\n| Cảm xúc | Khi nào |\n| :--- | :--- |\n| nervous | lo trước một việc sắp tới |\n| lonely | không có ai bên cạnh |\n| guilty | thấy mình có lỗi |\n| jealous | ghen tị |\n| confident | tin mình làm được |\n| disappointed | kết quả không như mong đợi |\n| delighted | rất vui |\n\n**Từ chỉ mức độ**, từ nhẹ đến mạnh: *a little / a bit* → *pretty / fairly* → *really / very* → *extremely*.\n\n- **A little, a bit** thường đi với tính từ **tiêu cực**: *a bit nervous*. Ít ai nói *a bit happy*.\n- **Tính từ đã rất mạnh** (*delighted, terrible, exhausted*) không đi với *very*. Dùng *really* hoặc *absolutely*: *absolutely exhausted*.\n- **So và such:** *I'm* **so** *tired* (so + tính từ), *It's* **such a** *difficult choice* (such a + tính từ + danh từ).\n\n## 2. Năm phần của e-mail thân mật\n\n| Phần | Câu mẫu |\n| :--- | :--- |\n| 1. Chào | Hi Linda, / Hey Sang! |\n| 2. Hỏi thăm | How are things? / It was great to hear from you. |\n| 3. Lý do và vấn đề | I'm writing because I need your advice. / The problem is that… |\n| 4. Câu hỏi | What do you think I should do? / Should I talk to him? |\n| 5. Kết | Write back soon! / Take care, / Love, |\n\nĐó là lời đáp cho câu hỏi đầu bài: bạn thân sẽ thấy **xa cách hoặc buồn cười**. *Dear Sir* và *Yours faithfully* chỉ dùng cho thư trang trọng gửi người không biết tên. Với bạn bè, dùng *Hi* và *Take care*, có thể viết tắt (*I'm, don't*) và dùng dấu chấm than, nhưng vẫn chia đoạn.\n\n> [!EXAMPLE] Ví dụ 1: E-mail xin lời khuyên\n> *\"Hi Linda,*\n> *How are things in Hai Phong? I hope your new job is going well.*\n> *I'm writing because I* **really** *need your advice. I got an offer to work in Singapore for a year! I'm* **extremely** *excited, but I'm also* **pretty** *nervous. The problem is that my mom isn't well, and my brother is still in school.* **If I go***, I***'ll feel** *guilty.* **If I stay***, I* **might regret** *it. It's* **such a** *difficult decision, and I have to answer by Friday.*\n> *My boss says I should follow my dream. My aunt says I shouldn't leave my family. What do you think I should do? You always give such good advice.*\n> *Write back soon!*\n> *Take care,*\n> *Sang\"*\n> **Nhận xét:** khoảng 115 từ. Vấn đề gói trong hai câu if đối nhau, nên người đọc hiểu ngay vì sao khó chọn.\n\n> [!EXAMPLE] Ví dụ 2: Thư trả lời\n> *\"Hi Sang,*\n> **Congratulations** *on the offer! I can understand why you're nervous. It's a big step.*\n> **First of all***, I think you* **should talk** *to your mom. Maybe she'll surprise you!* **Why don't you ask** *the company to wait until next month?* **If they really want** *you, they***'ll say** *yes. You could also ask your aunt to help at home.*\n> **Whatever you decide***, you* **shouldn't feel** *guilty. Call me tonight if you want to talk.*\n> *Love,*\n> *Linda\"*\n> **Khung thư trả lời:** chúc mừng hoặc cảm thông → một lời khuyên chính → hai gợi ý cụ thể → động viên. Linda không quyết định thay Sang.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Will sau if:** *If I will see her, I'll tell her* sai, phải là *If I* **see** *her, I'll tell her*.\n> **Should to:** *You should to rest* sai, phải là *You should* **rest**.\n> **Advices:** *She gave me many advices* sai, phải là *She gave me* **a lot of advice**.\n> **Do a mistake:** sai, phải là **make** *a mistake*. Còn *do your best*, không phải *make your best*.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Điền do, make, have hoặc take ở dạng đúng: *Let's ...... a break. I ...... an argument with my boss yesterday. He always ...... his best. We need to ...... a decision today.*\n2. Nối hai ý bằng câu điều kiện loại 1: *miss the bus / be late; not study / fail the test; feel better tomorrow / go to work*\n3. Viết hai lời khuyên, một nhẹ và một vừa, cho: *I can't stop looking at my phone at night.*\n4. Viết e-mail 100 đến 120 từ xin lời khuyên về một quyết định khó, rồi đổi thư với bạn cùng nhóm và viết thư trả lời.\n\n*Đáp án: (1) take, had, does, make. (2) If you miss the bus, you'll be late. If you don't study, you'll fail the test. If I feel better tomorrow, I'll go to work. (3) Gợi ý: How about leaving your phone in the kitchen? You should turn it off an hour before bed. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Conditionals, zero, first and second](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/conditionals-zero-first-second).\n- [British Council LearnEnglish: Writing B1](https://learnenglish.britishcouncil.org/free-resources/writing/b1).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i05_fc",
      "moduleId": "enc_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 5: Mind and body (10 thẻ)",
      "summary": "Sức khỏe, lời khuyên, cụm động từ, câu điều kiện loại 1 và e-mail thân mật.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enc_fc05_1",
            "front": "Nói bạn bị đau đầu bằng hai cách",
            "back": "I have a headache. / My head hurts."
          },
          {
            "id": "enc_fc05_2",
            "front": "Uống thuốc: drink hay take?",
            "back": "take some medicine"
          },
          {
            "id": "enc_fc05_3",
            "front": "Ba mức lời khuyên, từ nhẹ đến mạnh",
            "back": "Why don't you rest? / You should rest. / You really should see a doctor."
          },
          {
            "id": "enc_fc05_4",
            "front": "Advice đếm được không? Nói \"một lời khuyên\"",
            "back": "Không đếm được: a piece of advice"
          },
          {
            "id": "enc_fc05_5",
            "front": "Do hay make: a mistake, your best, a decision, exercise",
            "back": "make a mistake, do your best, make a decision, do exercise"
          },
          {
            "id": "enc_fc05_6",
            "front": "Cấu trúc câu điều kiện loại 1",
            "back": "If + hiện tại đơn, will / might + động từ gốc"
          },
          {
            "id": "enc_fc05_7",
            "front": "Unless nghĩa là gì?",
            "back": "if not"
          },
          {
            "id": "enc_fc05_8",
            "front": "Điền: I'll call you when I ...... home (get)",
            "back": "get"
          },
          {
            "id": "enc_fc05_9",
            "front": "Guilty, jealous, disappointed, delighted nghĩa là gì?",
            "back": "thấy có lỗi, ghen tị, thất vọng, rất vui"
          },
          {
            "id": "enc_fc05_10",
            "front": "Năm phần của e-mail xin lời khuyên",
            "back": "Greeting, Opening, Reason and problem, Question, Closing"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i05_quiz",
      "moduleId": "enc_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 5: Mind and body (10 câu • 12 phút)",
      "summary": "Kiểm tra từ vựng sức khỏe, lời khuyên, cụm động từ, câu điều kiện loại 1 và e-mail.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enc_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: You ...... go to work with a high fever.",
            "options": [
              {
                "id": "a",
                "text": "should"
              },
              {
                "id": "b",
                "text": "shouldn't to"
              },
              {
                "id": "c",
                "text": "shouldn't"
              },
              {
                "id": "d",
                "text": "don't should"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Sốt cao thì không nên đi làm: shouldn't + động từ gốc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "enc_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Everyone ...... mistakes when they learn a language.",
            "options": [
              {
                "id": "a",
                "text": "makes"
              },
              {
                "id": "b",
                "text": "does"
              },
              {
                "id": "c",
                "text": "takes"
              },
              {
                "id": "d",
                "text": "has"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cụm đúng là make a mistake.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "enc_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: If you ...... now, you'll catch the last bus.",
            "options": [
              {
                "id": "a",
                "text": "will leave"
              },
              {
                "id": "b",
                "text": "leave"
              },
              {
                "id": "c",
                "text": "left"
              },
              {
                "id": "d",
                "text": "leaving"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Sau if dùng hiện tại đơn dù nói về tương lai.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "enc_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "She gave me a good advice."
              },
              {
                "id": "b",
                "text": "She gave me two good advices."
              },
              {
                "id": "c",
                "text": "She adviced me something good."
              },
              {
                "id": "d",
                "text": "She gave me some good advice."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Advice không đếm được nên không có a và không có s.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "enc_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào cùng nghĩa với \"You'll be late unless you hurry\"?",
            "options": [
              {
                "id": "a",
                "text": "You'll be late if you hurry."
              },
              {
                "id": "b",
                "text": "You won't be late if you don't hurry."
              },
              {
                "id": "c",
                "text": "You were late because you hurried."
              },
              {
                "id": "d",
                "text": "You'll be late if you don't hurry."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Unless nghĩa là if not.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "enc_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: I'm so stressed about my exams. B: ......",
            "options": [
              {
                "id": "a",
                "text": "You must be happy now!"
              },
              {
                "id": "b",
                "text": "That's not my problem."
              },
              {
                "id": "c",
                "text": "That sounds hard. Why don't you take a short break?"
              },
              {
                "id": "d",
                "text": "I have no exams."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Câu trả lời tốt vừa cảm thông vừa gợi ý nhẹ nhàng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "enc_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào phù hợp để mở một e-mail gửi bạn thân?",
            "options": [
              {
                "id": "a",
                "text": "Hi Linda, how are things?"
              },
              {
                "id": "b",
                "text": "Dear Sir or Madam,"
              },
              {
                "id": "c",
                "text": "To whom it may concern,"
              },
              {
                "id": "d",
                "text": "Yours faithfully,"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hi và how are things là cách mở thân mật. Các câu còn lại dùng cho thư trang trọng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "enc_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I'm going to email you as soon as I ...... the results.",
            "options": [
              {
                "id": "a",
                "text": "will get"
              },
              {
                "id": "b",
                "text": "get"
              },
              {
                "id": "c",
                "text": "got"
              },
              {
                "id": "d",
                "text": "am getting"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Sau as soon as, when, before, after cũng dùng hiện tại đơn cho tương lai.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "enc_q05_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Take one tablet twice a day after meals. Do not take this medicine for more than five days. If you still have pain after five days, see a doctor.\" Người bệnh nên làm gì nếu ngày thứ sáu vẫn đau?",
            "options": [
              {
                "id": "a",
                "text": "Take two tablets before meals."
              },
              {
                "id": "b",
                "text": "Take one more tablet a day."
              },
              {
                "id": "c",
                "text": "Stop the medicine and see a doctor."
              },
              {
                "id": "d",
                "text": "Wait five more days."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nhãn thuốc ghi không dùng quá năm ngày và còn đau thì đi khám.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "enc_q05_10",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"I got a place on the course, but it starts the same week as my sister's wedding. If I miss the first week, they'll give my place to someone else.\" Vấn đề của người viết là gì?",
            "options": [
              {
                "id": "a",
                "text": "The writer didn't get a place."
              },
              {
                "id": "b",
                "text": "The sister doesn't want a wedding."
              },
              {
                "id": "c",
                "text": "The course is too expensive."
              },
              {
                "id": "d",
                "text": "Two important events are at the same time."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khóa học và đám cưới trùng tuần, và nghỉ tuần đầu thì mất chỗ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 5"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i05_prototype",
      "moduleId": "enc_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, nhóm: Bản mẫu, bảng rủi ro và bảng theo dõi",
      "summary": "Tuần 2 đến 5: chọn một vấn đề có thật, phỏng vấn sáu người, làm bản mẫu, cho dùng thử và dự đoán rủi ro.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để gợi ý tên, hình minh họa và đặt câu hỏi thử. Ý tưởng, câu trả lời của khách và phần nói phải do nhóm làm. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 6 người, tuần 2 đến tuần 5. Chuẩn bị **bản mẫu, bảng rủi ro và bảng theo dõi** cho sản phẩm sẽ thuyết trình ở tuần 7 *(CLO3, CLO5, CLO7, CLO8)*:\n\n1. **Ba vấn đề có thật** (tuần 2): mỗi vấn đề một câu tiếng Anh theo mẫu *Many … have trouble with …, because …*.\n2. **Phỏng vấn sáu người** (tuần 3): bốn câu hỏi tiếng Anh, có một câu hỏi tần suất, một câu *Have you ever…?* và một câu *What would you do if…?* Ghi câu trả lời thật. Chọn một vấn đề và viết nguyên nhân bằng ba câu.\n3. **Bảng theo dõi** (tuần 3 đến 5): việc, người làm, hạn, tình trạng (*done, in progress, not started*).\n4. **Bản mẫu và bảng rủi ro** (tuần 5): hình vẽ, mô hình hoặc trang quảng cáo có tên, giá, ba đặc điểm và nhãn tiếng Anh. Cho ít nhất hai người dùng thử và ghi lại lời nhận xét. Nêu ba rủi ro theo mẫu *If…, we'll…* (Bài 7.1).\n5. **Góp ý:** nhận nhận xét của một nhóm khác và viết ba điều sẽ sửa bằng *be going to*.\n6. **Nối với nghề:** ba câu tiếng Anh về việc sản phẩm này liên quan thế nào đến ngành bạn đang học.\n\n**Trước khi nộp, hãy tự kiểm tra:** ai cũng có việc trong bảng chưa, chữ tiếng Anh trên bản mẫu đã đúng chính tả chưa, hình lấy từ nơi khác đã ghi nguồn chưa.\n\n**Cách nộp:** một thành viên nộp thay cả nhóm, dán đường dẫn đến thư mục hoặc trang chiếu (cho phép xem), kèm danh sách thành viên và việc của từng người.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Vấn đề và nguyên nhân",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Vấn đề có thật, nguyên nhân dựa trên câu trả lời của sáu người."
          },
          {
            "criterion": "Tiếng Anh trên bản mẫu và bảng rủi ro",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Tên, giá, đặc điểm viết đúng; ba rủi ro dùng đúng câu điều kiện loại 1 và có cách xử lý."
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
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i06_ever",
      "moduleId": "enc_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Hỏi và kể về trải nghiệm với \"Have you ever…?\" thế nào?",
      "summary": "Hiện tại hoàn thành với ever, never, chuyển sang quá khứ đơn, been và gone, cụm động từ.",
      "externalUrl": "https://www.youtube.com/watch?v=2-Wjfcwc4po",
      "contentText": "> Câu hỏi của bài: **\"She's been to Japan\" và \"She's gone to Japan\": nếu muốn gặp cô ấy chiều nay ở Sài Gòn, câu nào là tin vui?**\n\nHọc xong bài này, bạn hỏi và kể về trải nghiệm, chuyển đúng từ hiện tại hoàn thành sang quá khứ đơn và dùng mười cụm động từ quen thuộc *(CLO1, CLO4, CLO9)*.\n\n*Dùng cùng giáo trình, bài 6A, trang 48 và 49.*\n\n## 1. Hiện tại hoàn thành cho trải nghiệm\n\nDùng khi nói việc đã xảy ra **vào lúc nào đó trong đời**, không nói thời điểm. Cấu tạo: *have / has* + **quá khứ phân từ**.\n\n| Loại | Ví dụ |\n| :--- | :--- |\n| Hỏi | **Have** you **ever eaten** insects? |\n| Trả lời ngắn | Yes, I **have**. / No, I **haven't**. |\n| Phủ định | I**'ve never flown** in a helicopter. |\n| Số lần | She**'s run** two marathons. |\n| Lần đầu | It's **the first time** I**'ve cooked** for ten people. |\n\nPhân từ hay gặp trong unit này: *do → done, eat → eaten, fly → flown, ride → ridden, drive → driven, fall → fallen, break → broken, win → won, swim → swum, be → been*.\n\n- **Mở bằng hoàn thành, kể bằng quá khứ:** khi đã có thời điểm hoặc đi vào chi tiết thì chuyển sang quá khứ đơn. *I***'ve ridden** *a horse once. I* **was** *twelve, and I* **fell** *off!*\n- **Been và gone:** *She's* **been** *to Japan* là đã đi **và đã về**. *She's* **gone** *to Japan* là đang ở đó. Đó là lời đáp cho câu hỏi đầu bài: *been* là tin vui.\n- **Never đã là phủ định:** *I've* **never** *tried it*, không nói *I haven't never tried it*.\n\n## 2. Cụm động từ khi thử điều mới\n\n| Cụm | Nghĩa | Ví dụ |\n| :--- | :--- | :--- |\n| give up | bỏ cuộc, từ bỏ | Don't **give up** now! |\n| take up | bắt đầu một sở thích | I **took up** rock climbing. |\n| sign up (for) | đăng ký | We **signed up for** a cooking class. |\n| find out | tìm ra, biết được | I **found out** the price online. |\n| go on | tiếp tục | The course **goes on** until May. |\n| look forward to | mong chờ | I'm **looking forward to going**. |\n| get over | vượt qua | She **got over** her fear of water. |\n| turn down | từ chối | He **turned down** the offer. |\n| fall off | ngã khỏi | I **fell off** my bike. |\n| set off | khởi hành | We **set off** at 5 a.m. |\n\nSau *look forward to* là **V-ing hoặc danh từ**, vì *to* ở đây là giới từ. Với cụm tách được, đại từ đứng **giữa**: *turn* **it** *down*, không nói *turn down it*.\n\n> [!EXAMPLE] Ví dụ 1: Mỗi tháng một điều mới\n> **Podcast host:** Minh Chau, this year you**'ve tried** twelve new things. What was the first?\n> **Minh Chau:** In January I **took up** swimming. I **was** always afraid of deep water, but I **got over** it.\n> **Host:** **Have** you **ever wanted** to **give up**?\n> **Minh Chau:** Yes! In April I **signed up for** a public speaking club. I **forgot** all my words on the first night.\n> **Host:** Ouch! And **have** you **eaten** anything strange?\n> **Minh Chau:** I**'ve eaten** coconut worms in Ben Tre. I **closed** my eyes. They **were**… interesting!\n> **Host:** What's next?\n> **Minh Chau:** I**'ve never slept** in a forest, so I'm **looking forward to camping** in Cat Tien next month.\n> **Phân tích:** câu hỏi chung dùng hiện tại hoàn thành. Có In January, In April hoặc kể chi tiết thì dùng quá khứ đơn.\n\n> [!EXAMPLE] Ví dụ 2: Trò chơi \"Hai thật, một dối\"\n> **Người chơi nói:** *I've met a famous singer. I've broken my arm twice. I've never seen snow.*\n> **Cả nhóm hỏi:** *When did you meet the singer? How did you break your arm? What was the doctor's name?*\n> **Cách phát hiện:** hỏi chi tiết bằng quá khứ đơn. Người bịa thường trả lời chậm hoặc trả lời chung chung.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i06_second",
      "moduleId": "enc_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: \"If I were in the wild…\": nói về điều không có thật thế nào?",
      "summary": "Đoán từ qua ngữ cảnh, từ nối thêm ý, thiên nhiên và câu điều kiện loại 2.",
      "externalUrl": "https://www.youtube.com/watch?v=71u-NoY4Ag8",
      "contentText": "> Câu hỏi của bài: **\"If I have time, I'll help you\" và \"If I had time, I'd help you\": câu nào là lời từ chối lịch sự?**\n\nHọc xong bài này, bạn đoán nghĩa từ mới khi đọc truyện sinh tồn, gọi tên cảnh thiên nhiên và nói về tình huống tưởng tượng *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 6B và 6C, trang 50 đến 53.*\n\n## 1. Đoán từ qua ngữ cảnh\n\n1. **Loại từ:** danh từ, động từ hay tính từ? Nhìn từ đứng trước và sau.\n2. **Tích cực hay tiêu cực?** Tìm *but, because, so*.\n3. **Thử thay** bằng một từ đơn giản. Câu có hợp lý không?\n\n> [!EXAMPLE] Ví dụ 1: Bài đọc: Ba đêm trong rừng\n> *\"Hung, 34, often walked alone in the mountains. One Saturday, he* **slipped** *on a wet rock and fell into a narrow valley. His leg was badly hurt, and his phone had no signal. Nobody knew where he was, because he hadn't told anyone his plan.*\n> *He had half a bottle of water, and he had two bananas,* **too***. He drank from a* **stream** **as well***. At night it was freezing, so he covered himself with leaves. On the second day he heard a helicopter, but the trees were too* **dense***, and the pilot couldn't see him.*\n> *On the third morning, he had an idea. He used his watch as a mirror and sent light through the trees. Two farmers saw it. 'I was* **starving***,' he said later, laughing. 'I* **also** *learned something. Now I always tell my wife where I'm going!'\"* (truyện hư cấu)\n> **Đoán từ:** *slip = trượt chân (trên đá ướt, rồi ngã); stream = suối (uống được nước từ đó); dense = rậm rạp (nên phi công không thấy); starving = đói lả (chỉ có hai quả chuối).*\n\n**Thêm ý:** *and* nối hai vế; *also* đứng trước động từ thường hoặc sau be (*I* **also** *learned, it's* **also** *cold*); *too* và *as well* đứng **cuối câu**. Trong câu phủ định, thay *too* bằng *either*: *He didn't have food,* **either**.\n\n## 2. Thế giới tự nhiên\n\n| Nước | Đất đá | Cây cối |\n| :--- | :--- | :--- |\n| ocean, river, stream | mountain, hill, valley | rainforest, jungle |\n| lake, waterfall | cave, cliff, rock | forest, field |\n| wave, beach | desert, island | leaf (leaves), grass |\n\n## 3. Câu điều kiện loại 2\n\n| | Loại 1: có thể thật | Loại 2: tưởng tượng, khó xảy ra |\n| :--- | :--- | :--- |\n| Cấu tạo | If + hiện tại, will + V | If + **quá khứ đơn**, **would** + V |\n| Ví dụ | If I **have** time, I**'ll help** you. | If I **had** time, I**'d help** you. |\n| Hiểu là | có thể tôi sẽ rảnh | thật ra tôi **không** rảnh |\n\nĐó là lời đáp cho câu hỏi đầu bài: *If I* **had** *time, I'***d** *help you* là lời từ chối lịch sự. Quá khứ ở đây **không chỉ thời gian đã qua**, mà chỉ khoảng cách với sự thật.\n\n- **If I were you:** với be, dùng *were* cho mọi ngôi trong văn viết và lời khuyên. Khi nói thân mật, *was* cũng thường gặp với *I, he, she, it*.\n- **Không có would sau if:** *If I would win* sai, phải là *If I* **won**.\n- **Hỏi:** *What* **would** *you* **do** *if you* **saw** *a snake?* Trọng âm vào *do* và *snake*.\n\n> [!EXAMPLE] Ví dụ 2: Nếu lạc trên đảo hoang\n> **An Khang:** What **would** you **do** if you **were** alone on an island?\n> **Sofia:** First, I**'d look for** water. If I **found** a stream, I**'d stay** near it.\n> **An Khang:** I**'d climb** a hill and make a fire.\n> **Sofia:** **Would** you **know** how to make a fire?\n> **An Khang:** Um… no. If I **had** my phone, I**'d watch** a video!\n> **Sofia:** Ha! If you **had** your phone, you **could call** for help!\n> **Phân tích:** cả đoạn là tưởng tượng nên if + quá khứ đơn, vế kia would hoặc could. 'd ở đây là would.\n\n> [!TIP] Góc nhìn Việt Nam\n> Hang Sơn Đoòng ở Quảng Trị chỉ nhận khoảng **1.000** khách mỗi năm cho tour tiêu chuẩn 4 ngày 3 đêm trong hang. Theo Dtinews (31/3/2026), giá gần **80 triệu đồng** một người và chỗ của năm 2026 và 2027 đã kín. Tháng 12/2026, đơn vị tổ chức cho biết sẽ thử một tour ngắn hơn, 2 ngày 1 đêm trong hang, trong năm 2027. Tập nói: *If I had 80 million dong, I'd… / If I went into Son Doong, I'd be afraid of…*\n> Nguồn: [Dtinews, 31/3/2026 (tiếng Anh)](https://dtinews.dantri.com.vn/lifestyle/son-doong-tours-sold-out-through-2027-20260331090114870.htm), [Dtinews, 5/12/2026 (tiếng Anh)](https://dtinews.dantri.com.vn/lifestyle/son-doong-cave-to-offer-new-year-round-expedition-tour-20261205093248570.htm)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i06_discuss",
      "moduleId": "enc_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Không đồng ý với cả nhóm mà vẫn giữ hòa khí thì nói sao?",
      "summary": "Thảo luận nhóm: nêu ý kiến, đồng ý, không đồng ý, giữ lượt và nhường lượt nói.",
      "externalUrl": "https://www.youtube.com/watch?v=fQcga26aoL8",
      "contentText": "> Câu hỏi của bài: **bạn mình nói \"I don't like camping.\" Bạn cũng không thích. Đáp \"Me too\" hay \"Me neither\"?**\n\nHọc xong bài này, bạn tham gia thảo luận nhóm, nêu ý kiến có lý do, phản đối lịch sự và mời người ít nói lên tiếng *(CLO3, CLO4, CLO5, CLO7)*.\n\n*Dùng cùng giáo trình, bài 6D, trang 54 và 55.*\n\n## 1. Đồng ý và không đồng ý\n\n| Mức | Câu dùng được |\n| :--- | :--- |\n| Đồng ý hẳn | I totally agree. / Exactly! / You're absolutely right. |\n| Đồng ý một phần | I see your point, **but**… / That's true, **but**… / Maybe, **but don't you think**…? |\n| Không đồng ý lịch sự | I'm not sure about that. / I'm afraid I don't agree, **because**… |\n| Quá gắt, nên tránh | You're wrong. / That's stupid. |\n\n**Me too hay Me neither?** Câu khẳng định thì *Me too* hoặc *So do I*. Câu phủ định thì *Me neither* hoặc *Neither do I*. Đó là lời đáp cho câu hỏi đầu bài: *Me neither*. Không cùng ý thì nói *Really? I do!*\n\n**I agree, không phải I'm agree.** *Agree* là động từ, nên phủ định là *I* **don't** *agree*.\n\n## 2. Giữ lượt và nhường lượt\n\n| Việc | Câu dùng được |\n| :--- | :--- |\n| Bắt đầu | Should I start? / Who wants to go first? |\n| Mời người khác | What do you think, Hieu? / How about you? |\n| Xin nói | Can I say something here? / Sorry to interrupt, but… |\n| Giữ lượt | Let me just finish. / Just a second, please. |\n| Tóm lại | So, we all agree that… / Let's vote. |\n\nỞ nhiều lớp học, người ngại nói thường chờ được mời. Hỏi **đích danh** (*What do you think, Hieu?*) hiệu quả hơn hỏi chung (*Any ideas?*). Rubric của đề cương cũng chấm khả năng làm việc nhóm, nên kỹ năng này có ích ngay ở tuần 7.\n\n> [!EXAMPLE] Ví dụ 1: Nhóm bốn người bàn: có nên bỏ việc để đi vòng quanh thế giới?\n> **Truc:** OK, who wants to go first? Kenji?\n> **Kenji:** I'd do it! **If I had** enough money for one year, I**'d leave** tomorrow.\n> **Bich:** **I see your point, but** what would you do when you came back? You wouldn't have a job.\n> **Kenji:** That's true, but I'd have a hundred stories.\n> **Truc:** **What do you think, Hieu?** You've been very quiet.\n> **Hieu:** Well, **I'm not sure** it's a yes or no question. **If I were** Kenji, I'd ask my boss for three months off first.\n> **Bich:** **Exactly!** That's less of a risk.\n> **Kenji:** Hmm, I hadn't thought of that. **You might be right.**\n> **Truc:** **So, we all agree that** a long trip is great, but you need a plan.\n> **Phân tích:** Truc điều phối: mở đầu, mời Hieu, tóm lại. Không ai nói You're wrong, và Kenji đổi ý mà không mất mặt.\n\n> [!EXAMPLE] Ví dụ 2: Làm mềm một câu phản đối\n> **Gắt:** *No. Your idea is too expensive.*\n> **Mềm:** *I like the idea,* **but I'm worried about** *the cost.* **What if we** *used cheaper materials?*\n> **Công thức:** một điểm tốt + một lo ngại cụ thể + một câu hỏi What if. Câu hỏi biến phản đối thành việc cùng tìm giải pháp.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Hoàn thành đi với thời điểm:** *I've been to Hue last year* sai, phải là *I* **went** *to Hue last year*.\n> **Looking forward to see:** sai, phải là *looking forward to* **seeing** *you*.\n> **Lẫn hai loại điều kiện:** *If I had a car, I will drive you* sai. Chọn *If I* **have***… I***'ll**… hoặc *If I* **had***… I***'d**…\n> **I'm agree:** sai, phải là *I* **agree**.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chọn dạng đúng: *(Have you ever flown / Did you ever flew) in a helicopter? I (have broken / broke) my arm in 2020. Where's Ann? She's (been / gone) to lunch.*\n2. Viết câu điều kiện loại 2: *I / win a million dollars / buy a farm; she / speak French / work in Paris; you / see a bear / what / do?*\n3. Đáp lại bằng Me too, Me neither hoặc Really? I do!: *\"I love the ocean.\"* (bạn cũng thích) *\"I don't eat meat.\"* (bạn cũng không) *\"I don't like caves.\"* (bạn lại thích)\n4. Thảo luận nhóm bốn người trong năm phút: \"Would you go into Son Doong Cave if it were free?\" Một người điều phối, mỗi người nói ít nhất hai lần.\n\n*Đáp án: (1) Have you ever flown, broke, gone. (2) If I won a million dollars, I'd buy a farm. If she spoke French, she'd work in Paris. What would you do if you saw a bear? (3) Me too. Me neither. Really? I do! (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Present perfect](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/present-perfect).\n- [British Council LearnEnglish: Conditionals, zero, first and second](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/conditionals-zero-first-second).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i06_fc",
      "moduleId": "enc_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 6: Risks and experiences (10 thẻ)",
      "summary": "Trải nghiệm, cụm động từ, thiên nhiên, câu điều kiện loại 2 và thảo luận.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enc_fc06_1",
            "front": "Phân từ của: fly, ride, fall, break, swim",
            "back": "flown, ridden, fallen, broken, swum"
          },
          {
            "id": "enc_fc06_2",
            "front": "Been to và gone to khác nhau thế nào?",
            "back": "been: đã đi và đã về; gone: đang ở đó"
          },
          {
            "id": "enc_fc06_3",
            "front": "Take up, give up, sign up, turn down nghĩa là gì?",
            "back": "bắt đầu một sở thích, bỏ cuộc, đăng ký, từ chối"
          },
          {
            "id": "enc_fc06_4",
            "front": "Điền: I'm looking forward to ...... you (see)",
            "back": "seeing"
          },
          {
            "id": "enc_fc06_5",
            "front": "Ba bước đoán từ mới khi đọc",
            "back": "Loại từ, tích cực hay tiêu cực, thử thay bằng từ đơn giản"
          },
          {
            "id": "enc_fc06_6",
            "front": "Also, too, as well, either đứng ở đâu?",
            "back": "also trước động từ thường; too, as well ở cuối câu; either ở cuối câu phủ định"
          },
          {
            "id": "enc_fc06_7",
            "front": "Cấu trúc câu điều kiện loại 2",
            "back": "If + quá khứ đơn, would + động từ gốc"
          },
          {
            "id": "enc_fc06_8",
            "front": "Khuyên bạn bằng \"If I ...... you\"",
            "back": "If I were you, I'd ask for help."
          },
          {
            "id": "enc_fc06_9",
            "front": "Đáp lại khi bạn cũng không thích: \"I don't like camping.\"",
            "back": "Me neither. / Neither do I."
          },
          {
            "id": "enc_fc06_10",
            "front": "Phản đối một phần một cách lịch sự",
            "back": "I see your point, but ..."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i06_quiz",
      "moduleId": "enc_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 6: Risks and experiences (10 câu • 12 phút)",
      "summary": "Kiểm tra trải nghiệm, cụm động từ, câu điều kiện loại 2, đoán từ và thảo luận.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enc_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Have you ever ...... a horse?",
            "options": [
              {
                "id": "a",
                "text": "ridden"
              },
              {
                "id": "b",
                "text": "rode"
              },
              {
                "id": "c",
                "text": "ride"
              },
              {
                "id": "d",
                "text": "riding"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sau have dùng quá khứ phân từ: ridden.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "enc_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I ...... yoga last year, and now I do it every morning.",
            "options": [
              {
                "id": "a",
                "text": "gave up"
              },
              {
                "id": "b",
                "text": "took up"
              },
              {
                "id": "c",
                "text": "turned down"
              },
              {
                "id": "d",
                "text": "fell off"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Take up là bắt đầu một sở thích. Give up là từ bỏ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "enc_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Từ nào chỉ chỗ đất thấp nằm giữa các ngọn núi?",
            "options": [
              {
                "id": "a",
                "text": "cliff"
              },
              {
                "id": "b",
                "text": "stream"
              },
              {
                "id": "c",
                "text": "valley"
              },
              {
                "id": "d",
                "text": "desert"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Valley là thung lũng. Cliff là vách đá.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "enc_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "If I would be rich, I'd travel more."
              },
              {
                "id": "b",
                "text": "If I were rich, I'll travel more."
              },
              {
                "id": "c",
                "text": "If I am rich, I'd travelled more."
              },
              {
                "id": "d",
                "text": "If I were rich, I'd travel more."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Loại 2: If + quá khứ đơn, would + động từ gốc. Không có would sau if.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "enc_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "\"If I had a car, I'd drive you home.\" Câu này cho biết điều gì?",
            "options": [
              {
                "id": "a",
                "text": "The speaker had a car last year."
              },
              {
                "id": "b",
                "text": "The speaker doesn't have a car."
              },
              {
                "id": "c",
                "text": "The speaker will drive you home."
              },
              {
                "id": "d",
                "text": "The speaker has a new car."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Loại 2 nói điều trái với sự thật hiện tại: người nói không có xe.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "enc_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I ...... to Phu Quoc twice. The last time ...... in 2024.",
            "options": [
              {
                "id": "a",
                "text": "have been / was"
              },
              {
                "id": "b",
                "text": "went / has been"
              },
              {
                "id": "c",
                "text": "'ve gone / is"
              },
              {
                "id": "d",
                "text": "have been / has been"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Số lần trong đời dùng hoàn thành. Có in 2024 thì dùng quá khứ đơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "enc_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: I've never tried surfing. B: ......",
            "options": [
              {
                "id": "a",
                "text": "Me too."
              },
              {
                "id": "b",
                "text": "So have I."
              },
              {
                "id": "c",
                "text": "I agree you."
              },
              {
                "id": "d",
                "text": "Me neither."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Câu có never là phủ định nên đáp Me neither.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "enc_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào phản đối lịch sự nhất trong một cuộc thảo luận?",
            "options": [
              {
                "id": "a",
                "text": "You're wrong. Listen to me."
              },
              {
                "id": "b",
                "text": "That's a stupid idea."
              },
              {
                "id": "c",
                "text": "I see your point, but I'm worried about the time."
              },
              {
                "id": "d",
                "text": "I'm not agree with you."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Câu này ghi nhận ý người khác rồi nêu một lo ngại cụ thể. I'm not agree sai ngữ pháp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "enc_q06_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"The path was so muddy that my boots were completely ruined. I threw them away and bought new ones.\" \"Ruined\" gần nghĩa nhất với từ nào?",
            "options": [
              {
                "id": "a",
                "text": "damaged and useless"
              },
              {
                "id": "b",
                "text": "cleaned"
              },
              {
                "id": "c",
                "text": "very expensive"
              },
              {
                "id": "d",
                "text": "lost"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vì đường lầy lội nên giày hỏng đến mức phải vứt và mua đôi mới.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "enc_q06_10",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bạn đang họp và Hieu chưa nói câu nào. Câu nào giúp Hieu tham gia tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Hieu, why are you so quiet?"
              },
              {
                "id": "b",
                "text": "What do you think about the price, Hieu?"
              },
              {
                "id": "c",
                "text": "Any ideas, everyone? No? OK, next."
              },
              {
                "id": "d",
                "text": "Let me just finish, Hieu."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hỏi đích danh và về một điểm cụ thể giúp người ít nói dễ trả lời.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 6"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i06_portfolio",
      "moduleId": "enc_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, cá nhân: Hồ sơ bốn kỹ năng",
      "summary": "Tuần 1 đến 6: hai bài viết, một bản ghi âm, nhật ký nghe, bài đọc thật và kế hoạch học tiếp.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để tra từ và chỉ ra lỗi. Câu chữ và giọng nói phải là của bạn. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã sửa những gì.\n\n## Yêu cầu\n\nLàm cá nhân, trong tuần 1 đến tuần 6. Lập một **hồ sơ bốn kỹ năng** cho thấy bạn dùng được tiếng Anh B1 *(CLO1, CLO2, CLO4, CLO7, CLO9)*:\n\n1. **Viết:** hai bài viết, mỗi bài 100 đến 120 từ. Chọn hai trong ba đề: *Three objects that tell you about me* (Bài 1.3), *A travel problem* (Bài 3.3), *An e-mail asking for advice* (Bài 5.3). Nộp cả bản nháp đầu và bản đã sửa.\n2. **Nói:** một bản ghi âm 2 đến 3 phút: một trải nghiệm bạn đã có (mở bằng hiện tại hoàn thành, kể bằng quá khứ đơn, theo Bài 6.1) và ý kiến của bạn về câu hỏi *Is it good to take risks?* kèm hai lý do (Bài 6.3). Không đọc từ giấy.\n3. **Nghe:** chọn ba video của khóa. Với mỗi video, ghi ý chính bằng một câu tiếng Anh và ba từ mới kèm câu ví dụ của bạn.\n4. **Đọc:** chọn một bài báo ngắn, blog du lịch hoặc tin tuyển dụng bằng tiếng Anh có thật, chụp lại và viết ba câu hỏi kèm đáp án cho bạn cùng lớp.\n5. **Nhìn lại:** 60 từ tiếng Anh hoặc tiếng Việt: kỹ năng nào tiến bộ nhất, kỹ năng nào còn yếu, kế hoạch 12 tuần tới (Bài 7.3).\n\n**Trước khi nộp, hãy tự kiểm tra:** đã đọc lại ba lượt chưa (một lượt cho thì, một lượt cho s và mạo từ, một lượt cho chính tả), bản ghi âm có nghe rõ không, tên và hình của người khác đã được họ đồng ý chưa.\n\n**Cách nộp:** gom vào một thư mục trực tuyến và dán đường dẫn (cho phép xem). Đừng đưa số điện thoại, địa chỉ nhà hay giấy tờ cá nhân vào bài.",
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
            "description": "Nói tự nhiên, không đọc, người nghe hiểu được, có một trải nghiệm và một ý kiến kèm lý do."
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
            "description": "Nhìn lại cụ thể và có kế hoạch 12 tuần làm được."
          }
        ]
      },
      "estimatedMinutes": 180,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i07_pitch",
      "moduleId": "enc_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Từ một vấn đề có thật đến một giải pháp, dựng bài nói B1 thế nào?",
      "summary": "Các mốc dự án, khung vấn đề và giải pháp, dự đoán rủi ro, bằng chứng và dùng AI có trách nhiệm.",
      "externalUrl": "https://www.youtube.com/watch?v=l0hVIH3EnlQ",
      "contentText": "> Câu hỏi của bài: **người nghe hỏi: \"What will happen if nobody buys it?\" Nhóm nào trả lời được câu này bằng một kế hoạch thì được tin. Bạn trả lời thế nào?**\n\nHọc xong bài này, bạn dựng bài nói đi từ vấn đề đến giải pháp, dự đoán rủi ro bằng câu điều kiện và chia việc theo mốc *(CLO3, CLO5, CLO6, CLO8)*.\n\n*Bám theo các buổi trực tuyến về dự án (buổi 4, 8, 12 và 16) và buổi thuyết trình ở tuần 7 của đề cương.*\n\n## 1. Các mốc của dự án\n\n| Tuần | Buổi trong đề cương | Kết quả phải có |\n| :---: | :--- | :--- |\n| 2 | Giới thiệu dự án, dùng AI trong dự án | Nhóm, ba vấn đề có thật |\n| 3 | Báo cáo và bảng theo dõi | Sáu cuộc phỏng vấn, bảng phân công |\n| 5 | Góp ý và nộp bản mẫu | Bản mẫu và bảng rủi ro |\n| 6 | Tổng duyệt, kỹ năng thuyết trình | Bài nói đúng giờ |\n| 7 | Thuyết trình sản phẩm (30%) | Bài nói và hỏi đáp |\n\n**Khác gì so với hai khóa trước?** Cấp độ 1 giới thiệu sản phẩm, cấp độ 2 kể chuyện và so sánh. Ở B1, bạn phải **giải thích vì sao vấn đề xảy ra**, **dự đoán** điều gì sẽ xảy ra và **bảo vệ** ý tưởng khi bị hỏi.\n\n## 2. Khung sáu phần\n\n| Phần | Trả lời câu hỏi | Ngữ pháp của khóa này |\n| :--- | :--- | :--- |\n| 1. Problem | What was happening when we noticed it? | past continuous, simple past (Unit 2, 3) |\n| 2. Cause | Why does it happen? How often? | simple present, because of, that's why (Unit 1) |\n| 3. Solution | What is it? How does it work? | present tenses, as … as (Unit 1, 3) |\n| 4. Evidence | Who has tried it? What did they say? | present perfect, simple past (Unit 6) |\n| 5. Risks and plan | What will we do if…? | first conditional, might (Unit 4, 5) |\n| 6. Call to action | What should you do now? | should, imperative (Unit 5) |\n\nĐó là lời đáp cho câu hỏi đầu bài, nằm ở phần 5: **If** *people* **think** *it's too expensive, we***'ll offer** *a cheaper version. We* **might** *also* **rent** *it to dormitories.* Nói về rủi ro **trước khi bị hỏi** làm nhóm bạn đáng tin hơn.\n\n> [!EXAMPLE] Ví dụ 1: Bài mẫu: hộp cất điện thoại CalmBox\n> *\"Last month, our friend Vy* **was studying** *for an exam when her phone* **buzzed***. She* **looked** *at it for 'one minute'. Two hours* **later***, she* **was** *still* **watching** *videos.* **Has** *this ever* **happened** *to you?*\n> *We* **asked** *30 students. Twenty-four of them* **check** *their phones* **at least** *every ten minutes when they study. They're not lazy. It's hard to stop* **because** *the phone is always there.*\n> *This is* **CalmBox***. You put your phone inside and choose a time. The box* **doesn't open** *until the time is up. It's* **as small as** *a lunch box, and there's a button for emergencies.*\n> *Six students* **have used** *it for a week. Four* **said** *that they finished their homework earlier. One* **didn't like** *it, because she needed her phone for a dictionary.*\n> **If** *people* **need** *a dictionary, we***'ll add** *a small window to the box. It* **might cost** *a little more.*\n> *You* **should try** *one evening without your phone. Come and borrow a CalmBox today!\"*\n> **Nhận xét:** 24 trên 30 là 80%, một con số người nghe nhớ được. Nhóm kể cả ý kiến không thích và nêu cách xử lý. Sản phẩm và số liệu là giả định.\n\n## 3. Bảng rủi ro\n\n> [!EXAMPLE] Ví dụ 2: Ba rủi ro của CalmBox\n> **1. Giá:** *If it's too expensive, we'll use cheaper plastic.*\n> **2. An toàn:** *If there's an emergency, the red button will open the box.*\n> **3. Thói quen:** *Some people might stop using it after a week, so we're going to add a weekly score.*\n> **Mẫu câu:** *If + rủi ro (hiện tại đơn), we'll + cách xử lý.* Mỗi thành viên phụ trách một rủi ro và trả lời câu hỏi về nó.\n\n## 4. Dùng AI có trách nhiệm\n\nĐề cương đưa AI vào buổi giới thiệu dự án. Trong Bài tập 1 và 2, AI được phép hỗ trợ (AI-1). Ba cách dùng có ích ở B1:\n\n- **Đóng vai người khó tính:** *\"You are a customer who doesn't like my idea. Ask me five short questions, one at a time. Use B1 English.\"*\n- **Tìm chỗ khó hiểu:** *\"Which sentences in my talk are hard to understand? Don't rewrite them.\"*\n- **Kiểm tra lại:** AI có thể đưa số liệu và nguồn **không có thật**. Chỉ dùng con số bạn tự đếm hoặc đọc được ở nguồn gốc.\n\nKhông đưa tên thật, số điện thoại hay câu trả lời riêng tư của người được phỏng vấn vào công cụ AI. Khi đứng trước lớp thì không dùng AI (AI-0).",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i07_deliver",
      "moduleId": "enc_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Nói sao cho người nghe muốn nghe tiếp, và đáp câu \"What would you do if…?\" thế nào?",
      "summary": "Mở bài, tả hình và số liệu, ngắt nghỉ, câu hỏi giả định, phối hợp nhóm và tổng duyệt.",
      "externalUrl": "https://www.youtube.com/watch?v=fzIxD1jXn44",
      "contentText": "> Câu hỏi của bài: **bạn chiếu một biểu đồ và nói ngay \"80% of students…\". Người nghe không kịp hiểu 80% của cái gì. Bạn quên bước nào?**\n\nHọc xong bài này, bạn mở bài cuốn hút, dẫn người nghe đọc hình, dùng khoảng lặng và trả lời câu hỏi giả định bằng câu điều kiện loại 2 *(CLO3, CLO5, CLO6, CLO7)*.\n\n## 1. Ba mươi giây đầu\n\n| Cách mở | Ví dụ |\n| :--- | :--- |\n| Câu hỏi giơ tay | Raise your hand if you've checked your phone in the last ten minutes. |\n| Con số | Twenty-four out of thirty. That's how many students… |\n| Cảnh ngắn | It was midnight, and Vy was still watching videos. |\n| Tưởng tượng | Imagine you had two more hours every day. What would you do? |\n\nSau câu mở, nói tên nhóm và **dàn ý trong một câu**: *First, we'll talk about the problem. Then we'll show you CalmBox. Finally, we'll tell you how you can try it.* Đừng mở đầu bằng lời xin lỗi về tiếng Anh của mình.\n\n## 2. Dẫn người nghe đọc hình\n\n1. **Đây là gì:** *This chart shows how often students check their phones.*\n2. **Đọc thế nào:** *The blue part is \"every ten minutes\".*\n3. **Điều đáng chú ý:** *As you can see, that's 24 people, or 80%.*\n4. **Nghĩa là gì:** *That means most of us have this problem.*\n\nĐó là lời đáp cho câu hỏi đầu bài: bạn quên bước 1 và 2, tức là chưa nói biểu đồ **đo cái gì** và **đọc ra sao**. Với nhóm nhỏ, nên nói cả số người (*24 out of 30*), vì chỉ nói 80% dễ làm người nghe tưởng khảo sát rất lớn.\n\n**Ngắt nghỉ:** nói theo cụm và dừng một nhịp trước điều quan trọng: *Two hours later / she was still / watching videos.* Nhấn vào từ mang nghĩa, như bạn đã luyện ở Unit 3. Nói chậm hơn bình thường một chút vẫn tốt hơn nói nhanh mà vấp.\n\n## 3. Câu hỏi giả định\n\nNgười nghe hay thử nhóm bạn bằng tình huống tưởng tượng. Họ dùng loại 2, bạn cũng **đáp bằng loại 2**.\n\n| Câu hỏi | Câu đáp tốt |\n| :--- | :--- |\n| What would you do if a big company copied your idea? | If that happened, we'd focus on schools, because we know students better. |\n| If you had more money, what would you change? | We'd make the box from recycled plastic. |\n| What would happen if I lost the key? | Good question. There isn't a key. The box opens by itself when the time is up. |\n\n- **Câu giờ lịch sự:** *That's an interesting question. Let me think for a second.*\n- **Chuyển cho bạn cùng nhóm:** *My Linh worked on the design, so I'll let her answer that.*\n- **Kiểm tra đã trả lời đủ chưa:** *Does that answer your question?*\n\n> [!EXAMPLE] Ví dụ 1: Hỏi đáp về CalmBox\n> **Listener 1:** I like it, but why should I pay for a box? I can just turn off my phone.\n> **Quoc:** **You're right**, you can. But how long does it stay off? In our group, most people turned it on again after fifteen minutes.\n> **Listener 2:** **What would you do if** someone **forgot** the emergency button and **broke** the box?\n> **My Linh:** **Let me think for a second.** If that **happened**, we**'d repair** it for free the first time.\n> **Listener 2:** And if it happened again?\n> **My Linh:** Then we**'d make** the button bigger! **Does that answer your question?**\n> **Phân tích:** Quoc đồng ý một phần rồi đưa bằng chứng. My Linh xin vài giây, đáp đúng loại 2 và kiểm tra lại với người hỏi.\n\n## 4. Tổng duyệt ba vòng\n\n> [!EXAMPLE] Ví dụ 2: Kế hoạch buổi tổng duyệt 60 phút\n> **Vòng 1 (15 phút):** chỉ kiểm tra **thời gian** và chuyển người nói. Không dừng để sửa.\n> **Vòng 2 (25 phút):** quay video, cùng xem và mỗi người nhận **một** điều cần sửa.\n> **Vòng 3 (20 phút):** một nhóm khác hỏi năm câu, trong đó có hai câu *What would you do if…?*\n> **Đối chiếu rubric:** nội dung 20, cấu trúc và trực quan 20, trình bày 20, ngôn ngữ 20, thời gian 5, trả lời câu hỏi 5, làm việc nhóm 10, tổng 100.\n\n**Khi run:** thở ra chậm trước khi nói, nhìn một gương mặt thân thiện ở mỗi góc phòng, và thuộc **câu đầu tiên** chứ không cần thuộc cả bài.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i07_toeic3",
      "moduleId": "enc_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.3: Bài nghe và bài đọc dài của TOEIC, giữ bình tĩnh bằng cách nào?",
      "summary": "Part 3 và 4: đọc trước câu hỏi; Part 6: điền câu; Part 7: nhiều bài đọc; kế hoạch tự học.",
      "externalUrl": "https://www.youtube.com/watch?v=HVD7h5VNT5A",
      "contentText": "> Câu hỏi của bài: **trong Part 3, bạn đang phân vân câu 34 thì đoạn hội thoại cho câu 35 bắt đầu. Cố nghĩ tiếp hay bỏ?**\n\nHọc xong bài này, bạn dùng quãng nghỉ để đọc trước câu hỏi, chọn đúng câu điền ở Part 6, nối thông tin giữa nhiều bài ở Part 7 và lập kế hoạch tự học *(CLO1, CLO2, CLO9)*.\n\n## 1. Bốn phần dài nhất\n\n| Phần | Nội dung | Số câu |\n| :---: | :--- | :---: |\n| 3 | Hội thoại ngắn, mỗi đoạn 3 câu | 39 |\n| 4 | Bài nói một người, mỗi bài 3 câu | 30 |\n| 6 | Điền vào đoạn văn, mỗi đoạn 4 câu | 16 |\n| 7 | Đọc hiểu một hoặc nhiều bài | 54 |\n\nBốn phần này có 39 + 30 + 16 + 54 = **139 câu** trên tổng 200, tức gần **70%** bài thi. Luyện chúng đáng công nhất khi bạn đã có nền B1.\n\n> Nguồn: [ETS](https://www.ets.org/toeic/about/listening-reading.html), [IIBC](https://www.iibc-global.org/english/toeic/test/lr/about/format.html), xem tháng 12/2026. Thể lệ có thể đổi, hãy xem trang chính thức trước khi đăng ký.\n\n## 2. Part 3 và 4: luôn đi trước một bước\n\n1. **Trước khi nghe:** đọc ba câu hỏi, gạch *who, where, what problem, what next*.\n2. **Trong khi nghe:** đáp án thường xuất hiện **theo thứ tự** câu hỏi. Chọn ngay khi nghe thấy.\n3. **Sau khi nghe:** đừng nghĩ lại. Dùng thời gian máy đọc câu hỏi để **đọc trước ba câu tiếp theo**.\n\nĐó là lời đáp cho câu hỏi đầu bài: **chọn đại một đáp án rồi bỏ qua**. Câu sai không bị trừ điểm trong bài thi này, còn mất đà thì bạn mất luôn cả ba câu sau.\n\n**Câu hỏi \"ý ngụ\":** *What does the woman mean when she says, \"I have a meeting in five minutes\"?* Có thể bà ấy đang **từ chối giúp**. Hãy nhìn câu ngay **trước** đó: đồng nghiệp vừa nhờ gì?\n\n> [!EXAMPLE] Ví dụ 1: Hội thoại kiểu Part 3\n> **Man:** Hi, Elena. The printer on the second floor **isn't working** again. Could you help me with it?\n> **Woman:** I**'m having** a meeting in five minutes. **Have** you **called** the service company?\n> **Man:** Not yet. If they **can't come** today, the brochures **won't be** ready for the trade show.\n> **Woman:** **Why don't you use** the printer in the marketing office? I**'ll send** you their number.\n> **(1)** *What is the problem?* → máy in hỏng. **(2)** *What does the woman mean when she says, \"I'm having a meeting in five minutes\"?* → bà ấy không giúp ngay được. **(3)** *What will the woman probably do next?* → gửi một số điện thoại.\n> **Ngữ pháp giúp gì:** câu hỏi do next thường được trả lời bằng I'll trong câu cuối.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo EF English Proficiency Index 2026, người Việt làm bài kiểm tra này đạt **532** điểm đọc nhưng chỉ **440** điểm nghe. Người dự kiểm tra tự chọn tham gia nên con số không đại diện cho cả nước. Nếu bạn cũng đọc khá hơn nghe, hãy lấy chỗ mạnh bù chỗ yếu: trong Part 3 và 4, **đọc trước thật nhanh ba câu hỏi** thì tai chỉ còn phải tìm ba thông tin, thay vì phải hiểu tất cả.\n> Nguồn: [EF EPI 2026, Vietnam fact sheet](https://www.ef.com/assetscdn/WIBIwq6RdJvcD9bc8RMd/cefcom-epi-site/fact-sheets/2026/ef-epi-fact-sheet-vietnam-english.pdf)\n\n## 3. Part 6 và Part 7\n\n- **Part 6 có câu điền nguyên một câu văn.** Đọc câu **trước** và **sau** chỗ trống, rồi xem *it, they, this, also, however* trỏ về đâu (Bài 4.2).\n- **Part 7 nhiều bài:** một câu hỏi có thể cần **hai bài**. Ví dụ e-mail nói *I'd like the longest course*, bảng giá cho biết khóa nào dài nhất.\n- **Đoán từ mới** bằng ba bước của Bài 6.2, đừng dừng quá 10 giây ở một từ.\n\n> [!EXAMPLE] Ví dụ 2: Nối hai bài đọc\n> **Bài 1, bảng giá:** *Yoga Basics: 4 weeks, 60 dollars. Yoga Plus: 8 weeks, 100 dollars. Weekend Yoga: 6 weeks, 90 dollars (Saturdays only).*\n> **Bài 2, e-mail:** *\"I'd like to join a class, but I work every Saturday. I can pay up to 80 dollars. Could you call me after 5?\"*\n> **Câu hỏi:** *Which class will the writer probably choose?*\n> **Cách nghĩ:** làm thứ Bảy nên loại Weekend Yoga; tối đa 80 đô la nên loại Yoga Plus. Còn lại **Yoga Basics**.\n\nCác ví dụ trên do ban biên tập tự soạn, không phải câu của đề thi thật.\n\n## 4. Học tiếp sau khóa này\n\nLập kế hoạch bằng chính ngữ pháp của khóa: *I'm going to… / If I…, I'll… / I might…* Một kế hoạch tốt có **việc cụ thể, thời điểm và phương án dự phòng**: *I'm going to do one Part 3 set every morning on the bus. If I miss a day, I'll do two on Sunday.*\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nghe hết rồi mới đọc câu hỏi:** bạn sẽ quên chi tiết. Đọc trước, dù chỉ kịp hai câu.\n> **Thấy từ giống trong bài là chọn:** câu đúng thường dùng **từ khác cùng nghĩa** (*repair* thay cho *fix*).\n> **Trang chiếu đầy chữ:** người nghe đọc và không nghe bạn nói nữa.\n> **Chỉ nói ưu điểm:** không nêu rủi ro thì câu hỏi đầu tiên của người nghe sẽ là về rủi ro.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Viết ba rủi ro cho sản phẩm của nhóm theo mẫu *If…, we'll…*\n2. Trả lời bằng câu điều kiện loại 2: *What would you do if your prototype broke on the day of the presentation?*\n3. Khảo sát 25 người, 15 người trả lời \"yes\". Viết hai câu giới thiệu con số này theo Mục 2 của Bài 7.2.\n4. Lập kế hoạch 12 tuần tự học, có việc cụ thể, thời điểm và phương án dự phòng, rồi đưa vào hồ sơ.\n\n*Đáp án: (1) Bài mở. (2) Gợi ý: If it broke, we'd show the photos and the video. (3) Gợi ý: This chart shows the answers of 25 people. As you can see, 15 of them, or 60%, said yes. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [ETS: TOEIC Listening and Reading Test](https://www.ets.org/toeic/about/listening-reading.html).\n- [IIBC: TOEIC Listening & Reading format](https://www.iibc-global.org/english/toeic/test/lr/about/format.html).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i07_fc",
      "moduleId": "enc_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Dự án và luyện thi: Project and TOEIC (8 thẻ)",
      "summary": "Khung bài nói, dẫn người nghe đọc hình, câu hỏi giả định và chiến lược TOEIC.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enc_fc07_1",
            "front": "Sáu phần của bài nói vấn đề và giải pháp",
            "back": "Problem, Cause, Solution, Evidence, Risks and plan, Call to action"
          },
          {
            "id": "enc_fc07_2",
            "front": "Mẫu câu nêu rủi ro và cách xử lý",
            "back": "If + rủi ro (hiện tại đơn), we'll + cách xử lý"
          },
          {
            "id": "enc_fc07_3",
            "front": "Bốn bước giới thiệu một biểu đồ",
            "back": "Đây là gì, đọc thế nào, điều đáng chú ý, nghĩa là gì"
          },
          {
            "id": "enc_fc07_4",
            "front": "Xin vài giây để suy nghĩ khi bị hỏi",
            "back": "That's an interesting question. Let me think for a second."
          },
          {
            "id": "enc_fc07_5",
            "front": "Đáp câu \"What would you do if…?\" bằng cấu trúc nào?",
            "back": "If that happened, we'd ..."
          },
          {
            "id": "enc_fc07_6",
            "front": "Part 3 và 4: làm gì trong lúc máy đọc câu hỏi?",
            "back": "Đọc trước ba câu hỏi tiếp theo"
          },
          {
            "id": "enc_fc07_7",
            "front": "Part 6: chọn câu điền dựa vào đâu?",
            "back": "Câu trước, câu sau và từ thay thế (it, they, this, also)"
          },
          {
            "id": "enc_fc07_8",
            "front": "24 trên 30 người là bao nhiêu phần trăm?",
            "back": "80%"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i07_quiz",
      "moduleId": "enc_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Dự án và luyện thi: Project and TOEIC (8 câu • 10 phút)",
      "summary": "Kiểm tra khung bài nói, rủi ro, câu hỏi giả định, giới thiệu số liệu và chiến lược TOEIC.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "enc_q07_1",
            "type": "SINGLE_CHOICE",
            "content": "Phần nào của bài nói trả lời câu hỏi \"What will we do if…?\"",
            "options": [
              {
                "id": "a",
                "text": "Problem"
              },
              {
                "id": "b",
                "text": "Evidence"
              },
              {
                "id": "c",
                "text": "Risks and plan"
              },
              {
                "id": "d",
                "text": "Call to action"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Rủi ro và cách xử lý nằm ở phần Risks and plan, dùng câu điều kiện loại 1.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enc_q07_2",
            "type": "SINGLE_CHOICE",
            "content": "Bạn chiếu biểu đồ khảo sát. Câu nào nên nói đầu tiên?",
            "options": [
              {
                "id": "a",
                "text": "This chart shows how often students check their phones."
              },
              {
                "id": "b",
                "text": "That means we should change our habits."
              },
              {
                "id": "c",
                "text": "As you can see, it's 80%."
              },
              {
                "id": "d",
                "text": "Thank you, any questions?"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trước hết hãy nói biểu đồ đo cái gì, rồi mới đến con số và ý nghĩa.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enc_q07_3",
            "type": "SINGLE_CHOICE",
            "content": "Người nghe hỏi: \"What would you do if the machine broke?\" Câu đáp nào đúng ngữ pháp và có ích?",
            "options": [
              {
                "id": "a",
                "text": "If it would break, we repair it."
              },
              {
                "id": "b",
                "text": "If that happened, we'd repair it for free."
              },
              {
                "id": "c",
                "text": "It won't break. Next question."
              },
              {
                "id": "d",
                "text": "If it breaks, we repaired it."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu hỏi giả định dùng loại 2 nên đáp bằng If + quá khứ đơn, would.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enc_q07_4",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát 40 người, 30 người thích sản phẩm. Câu nào trình bày trung thực nhất?",
            "options": [
              {
                "id": "a",
                "text": "Everybody loves our product."
              },
              {
                "id": "b",
                "text": "Most people in Vietnam like our product."
              },
              {
                "id": "c",
                "text": "75% of all students want to buy it."
              },
              {
                "id": "d",
                "text": "We asked 40 people, and 30 of them, or 75%, liked it."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "30 / 40 = 75%. Câu này nói rõ số người được hỏi, không suy ra cho cả nước.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enc_q07_5",
            "type": "SINGLE_CHOICE",
            "content": "TOEIC Part 3. Khi máy đang đọc câu hỏi của đoạn vừa nghe, bạn nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Think again about your answers."
              },
              {
                "id": "b",
                "text": "Close your eyes and rest."
              },
              {
                "id": "c",
                "text": "Write down the whole conversation."
              },
              {
                "id": "d",
                "text": "Read the questions for the next conversation."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đọc trước giúp bạn biết cần nghe gì ở đoạn tiếp theo.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enc_q07_6",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Man: Could you check my report before lunch? Woman: I'm leaving for the airport in ten minutes.\" Người phụ nữ muốn nói gì?",
            "options": [
              {
                "id": "a",
                "text": "She will read it at lunch."
              },
              {
                "id": "b",
                "text": "She needs a ride to the airport."
              },
              {
                "id": "c",
                "text": "She can't check the report now."
              },
              {
                "id": "d",
                "text": "She has already checked it."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đây là lời từ chối gián tiếp: mười phút nữa bà ấy phải đi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enc_q07_7",
            "type": "SINGLE_CHOICE",
            "content": "TOEIC Part 6: \"The museum is closed for repairs. ...... We are sorry for the trouble.\" Câu nào hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "It will open again on March 3."
              },
              {
                "id": "b",
                "text": "The museum shop sells postcards."
              },
              {
                "id": "c",
                "text": "Many people like art."
              },
              {
                "id": "d",
                "text": "Tickets were cheap last year."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "It trỏ về the museum, và ngày mở lại là thông tin người đọc cần.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enc_q07_8",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Price list: City tour, 3 hours, 25 dollars. River tour, 5 hours, 45 dollars. Mountain tour, 9 hours, 70 dollars.\" \"E-mail: We'd like a tour that isn't as long as the mountain tour, but we want more than four hours.\" Người viết e-mail nên chọn gì?",
            "options": [
              {
                "id": "a",
                "text": "The city tour"
              },
              {
                "id": "b",
                "text": "The river tour"
              },
              {
                "id": "c",
                "text": "The mountain tour"
              },
              {
                "id": "d",
                "text": "The city tour and the mountain tour"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ngắn hơn 9 giờ và dài hơn 4 giờ thì chỉ có River tour, 5 giờ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Dự án và luyện thi"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i07_present",
      "moduleId": "enc_m07",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 3, thuyết trình nhóm (30%): Trình bày giải pháp cho một vấn đề có thật",
      "summary": "Tuần 7: trình bày và trả lời câu hỏi, chấm theo rubric thuyết trình nhóm của đề cương.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-0 (không dùng AI khi trình bày và trả lời câu hỏi).** Phần chuẩn bị theo mức AI-1 của Bài tập 2. Trong lúc trình bày, không đọc từ màn hình điện thoại, không dùng công cụ dịch hay AI để trả lời.\n\n## Yêu cầu\n\nTuần 7, cả nhóm **trình bày giải pháp bằng tiếng Anh** trước lớp *(CLO3, CLO4, CLO5, CLO6, CLO7, CLO8)*. Trong đề cương, phần này chiếm 30% điểm học phần. Thời lượng gợi ý là **8 phút trình bày và 4 phút hỏi đáp**; hãy theo thời lượng giảng viên của bạn quy định nếu khác.\n\n1. **Theo khung sáu phần** của Bài 7.1: *Problem, Cause, Solution, Evidence, Risks and plan, Call to action*.\n2. **Mọi thành viên đều nói**, thời gian gần bằng nhau.\n3. **Trang chiếu** tối đa 8 trang, mỗi trang khoảng 15 từ, có hình bản mẫu và một biểu đồ hoặc bảng số liệu từ khảo sát của nhóm.\n4. **Trả lời ít nhất ba câu hỏi** của người nghe, do ít nhất hai thành viên trả lời, có một câu dạng *What would you do if…?*.\n5. **Đặt ít nhất một câu hỏi** cho một nhóm khác.\n\n**Trước buổi trình bày, hãy tự kiểm tra:** đã tổng duyệt ba lần và bấm giờ chưa, ai cũng giải thích được từ trong phần của mình chưa, có bản dự phòng của trang chiếu chưa.\n\n**Cách nộp:** dán đường dẫn đến trang chiếu và video tổng duyệt hoặc video buổi trình bày (cho phép xem, chỉ quay người đã đồng ý). Người tự học ngoài trường có thể trình bày một mình trong 3 phút và nộp video.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Nội dung",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Đủ sáu phần, thông tin chính xác, phù hợp với người nghe và bối cảnh nghề nghiệp."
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
            "description": "Từ vựng, ngữ pháp và phát âm ở mức B1, lỗi không làm người nghe hiểu sai."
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
      "classId": "public_lms_english_078167",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enc_i07_final_quiz",
      "moduleId": "enc_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Anh văn cấp độ 3 (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi thi trắc nghiệm cuối kỳ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "enc_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: She ...... to music when she studies.",
            "options": [
              {
                "id": "a",
                "text": "listen usually"
              },
              {
                "id": "b",
                "text": "is usually listen"
              },
              {
                "id": "c",
                "text": "usually listens"
              },
              {
                "id": "d",
                "text": "usually is listening"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thói quen dùng hiện tại đơn, usually đứng trước động từ thường.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enc_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: You should ...... a break. You look exhausted.",
            "options": [
              {
                "id": "a",
                "text": "take"
              },
              {
                "id": "b",
                "text": "do"
              },
              {
                "id": "c",
                "text": "make"
              },
              {
                "id": "d",
                "text": "to take"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cụm đúng là take a break, và sau should là động từ gốc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enc_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "\"Turn down an offer\" nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "accept it"
              },
              {
                "id": "b",
                "text": "say no to it"
              },
              {
                "id": "c",
                "text": "write it"
              },
              {
                "id": "d",
                "text": "look for it"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Turn down là từ chối.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enc_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Have you ever ...... in a tent?",
            "options": [
              {
                "id": "a",
                "text": "sleep"
              },
              {
                "id": "b",
                "text": "sleeped"
              },
              {
                "id": "c",
                "text": "sleeping"
              },
              {
                "id": "d",
                "text": "slept"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Phân từ của sleep là slept.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enc_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào dùng để tự giới thiệu trên điện thoại?",
            "options": [
              {
                "id": "a",
                "text": "I am Nam who is calling."
              },
              {
                "id": "b",
                "text": "Here is Nam Tran."
              },
              {
                "id": "c",
                "text": "My name's calling Nam."
              },
              {
                "id": "d",
                "text": "Hello, this is Nam Tran."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Trên điện thoại dùng This is…",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enc_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: What ...... when the fire alarm rang?",
            "options": [
              {
                "id": "a",
                "text": "did you doing"
              },
              {
                "id": "b",
                "text": "you were doing"
              },
              {
                "id": "c",
                "text": "were you doing"
              },
              {
                "id": "d",
                "text": "are you doing"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Việc đang diễn ra tại thời điểm chuông reo: were you + V-ing.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enc_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "If it rains, we'll cancel the picnic."
              },
              {
                "id": "b",
                "text": "If it will rain, we'll cancel the picnic."
              },
              {
                "id": "c",
                "text": "If it rains, we cancelled the picnic."
              },
              {
                "id": "d",
                "text": "If it would rain, we'll cancel the picnic."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Loại 1: If + hiện tại đơn, will + động từ gốc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enc_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I ...... Ms. Rossi at 3 this afternoon. It's in my calendar.",
            "options": [
              {
                "id": "a",
                "text": "meet probably"
              },
              {
                "id": "b",
                "text": "'m meeting"
              },
              {
                "id": "c",
                "text": "might to meet"
              },
              {
                "id": "d",
                "text": "'ll meeting"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Lịch hẹn đã chốt có giờ cụ thể dùng hiện tại tiếp diễn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enc_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: I can't hear you very well. B: ......",
            "options": [
              {
                "id": "a",
                "text": "I'll put you through to me."
              },
              {
                "id": "b",
                "text": "Hold on for tomorrow."
              },
              {
                "id": "c",
                "text": "Sorry, it's a bad connection. Can I call you back?"
              },
              {
                "id": "d",
                "text": "You should to hear better."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đường truyền kém thì xin lỗi và đề nghị gọi lại.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enc_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: I don't like horror films. B: ......, I can't sleep after them.",
            "options": [
              {
                "id": "a",
                "text": "Me too"
              },
              {
                "id": "b",
                "text": "So do I"
              },
              {
                "id": "c",
                "text": "I'm agree"
              },
              {
                "id": "d",
                "text": "Me neither"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Câu phủ định nên đáp Me neither. So do I dùng cho câu khẳng định.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enc_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: She's ...... to Korea. She'll be back next Friday.",
            "options": [
              {
                "id": "a",
                "text": "gone"
              },
              {
                "id": "b",
                "text": "been"
              },
              {
                "id": "c",
                "text": "went"
              },
              {
                "id": "d",
                "text": "being"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cô ấy còn ở đó nên dùng gone. Been là đã đi và đã về.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enc_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào cùng nghĩa với \"The app is not as useful as the website\"?",
            "options": [
              {
                "id": "a",
                "text": "The app is more useful than the website."
              },
              {
                "id": "b",
                "text": "The website is more useful than the app."
              },
              {
                "id": "c",
                "text": "The website is less useful than the app."
              },
              {
                "id": "d",
                "text": "They are equally useful."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Not as useful as nghĩa là kém hữu ích hơn, nên trang web hữu ích hơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enc_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Our office gave everyone a plant. At first people laughed at them, but now the plants make the room feel calmer.\" Từ \"them\" chỉ cái gì?",
            "options": [
              {
                "id": "a",
                "text": "the people"
              },
              {
                "id": "b",
                "text": "the plants"
              },
              {
                "id": "c",
                "text": "the rooms"
              },
              {
                "id": "d",
                "text": "the offices"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mỗi người được một cây, them trỏ về các cây đó.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enc_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Người nghe nói: \"I think your box is too small.\" Câu đáp nào lịch sự và giúp cuộc trao đổi tiến lên?",
            "options": [
              {
                "id": "a",
                "text": "No, it isn't. You're wrong."
              },
              {
                "id": "b",
                "text": "Then don't buy it, please."
              },
              {
                "id": "c",
                "text": "I see your point. If more people say that, we'll make a bigger one."
              },
              {
                "id": "d",
                "text": "It's small because small is good."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ghi nhận ý kiến rồi nêu hành động cụ thể bằng câu điều kiện loại 1.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enc_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm 5 người có 7 phút 30 giây để trình bày. Ai cũng nói bằng nhau thì mỗi người nói bao lâu?",
            "options": [
              {
                "id": "a",
                "text": "60 seconds"
              },
              {
                "id": "b",
                "text": "75 seconds"
              },
              {
                "id": "c",
                "text": "150 seconds"
              },
              {
                "id": "d",
                "text": "90 seconds"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "7 phút 30 giây là 450 giây. 450 / 5 = 90 giây.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enc_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Bạn không có xe nên không chở bạn mình được. Câu nào nói đúng tình huống đó?",
            "options": [
              {
                "id": "a",
                "text": "If I had a car, I'd drive you."
              },
              {
                "id": "b",
                "text": "If I have a car, I'll drive you."
              },
              {
                "id": "c",
                "text": "If I had a car, I'll drive you."
              },
              {
                "id": "d",
                "text": "When I have a car, I drove you."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Điều trái với hiện tại dùng loại 2: If + quá khứ đơn, would.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enc_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Marta was cycling home when a dog ran in front of her. She stopped quickly and fell off. Luckily, she was wearing a helmet. A shop owner helped her up, and the dog sat next to her until she felt better.\" Vì sao Marta ngã?",
            "options": [
              {
                "id": "a",
                "text": "She stopped quickly because of a dog."
              },
              {
                "id": "b",
                "text": "The shop owner pushed her."
              },
              {
                "id": "c",
                "text": "She wasn't wearing a helmet."
              },
              {
                "id": "d",
                "text": "She was looking at a shop."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Con chó chạy ra trước mặt nên cô phanh gấp rồi ngã. Cô có đội mũ bảo hiểm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enc_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Bạn thân viết: \"I got two job offers and I have to choose by Monday. Help!\" Câu trả lời nào có cảm thông và gợi ý cụ thể nhất?",
            "options": [
              {
                "id": "a",
                "text": "You must choose the first one now."
              },
              {
                "id": "b",
                "text": "Congratulations! It's a hard choice. Why don't you make a list of good and bad points for each job?"
              },
              {
                "id": "c",
                "text": "Dear Sir, thank you for your letter."
              },
              {
                "id": "d",
                "text": "Wow. I have no job offers at all."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu này chúc mừng, thừa nhận khó khăn và gợi ý một việc làm được ngay.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enc_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Hi, this is Omar from Best Travel. I'm calling for Ms. Quyen. Your flight on the 13th is now at 7:15, not 8:45. If that's a problem, please call me before noon today.\" Cô Quyen cần làm gì nếu giờ mới không tiện?",
            "options": [
              {
                "id": "a",
                "text": "Go to the airport at 8:45."
              },
              {
                "id": "b",
                "text": "Call Omar on the 13th."
              },
              {
                "id": "c",
                "text": "Call Omar this morning."
              },
              {
                "id": "d",
                "text": "Book a hotel with Best Travel."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lời nhắn yêu cầu gọi lại trước 12 giờ trưa hôm nay.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enc_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Course A: Mondays, 10 weeks, 200 dollars. Course B: Saturdays, 5 weeks, 120 dollars. Course C: online, 10 weeks, 90 dollars.\" \"E-mail: I work on Saturdays, and I'd rather meet my teacher in person.\" Người viết e-mail hợp với khóa nào?",
            "options": [
              {
                "id": "a",
                "text": "Course B"
              },
              {
                "id": "b",
                "text": "Course C"
              },
              {
                "id": "c",
                "text": "Course B or C"
              },
              {
                "id": "d",
                "text": "Course A"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Làm việc thứ Bảy nên loại B, muốn gặp trực tiếp nên loại C.",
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
      "id": "enc_ann_welcome",
      "classId": "public_lms_english_078167",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Anh văn cấp độ 3 (078167)!",
      "content": "Khóa học có 6 unit và phần dự án trong 8 tuần, bám theo đề cương 078167 và học song song với giáo trình Personal Best B1, Book A. Nếu bạn chưa vững quá khứ đơn và so sánh hơn, hãy học khóa Anh văn cấp độ 2 trước. Hãy đọc bài hướng dẫn học, chuẩn bị tai nghe, rồi vào Unit 1 và đọc to mọi câu ví dụ. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài, bằng tiếng Việt hoặc tiếng Anh.",
      "isPinned": true,
      "createdAt": "2026-12-26T12:00:00Z"
    }
  ]
}
ENC_SEED_JSON;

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
