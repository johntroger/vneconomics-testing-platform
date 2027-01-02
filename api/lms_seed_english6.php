<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Anh văn cấp độ 6 (078170)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/englishLevel6LmsSeed.ts (8 modules, 43 published items).
 */

function ensureEnglishLevel6FreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_english_078170';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['enh_i07_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'ENH_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_english_078170",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "078170",
    "title": "Anh văn cấp độ 6 (078170) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 078170 (3 tín chỉ, 8 tuần), trình độ B1+ hướng tới B2. Gồm 21 bài giảng ngắn, 21 video, 68 flashcard, 104 câu trắc nghiệm và 3 bài tập. Nối tiếp Anh văn cấp độ 5, nội dung đi từ giải trí, thể thao và sức khỏe, ẩm thực, đúng và sai, thế giới tự nhiên đến du lịch, rồi kết thúc bằng dự án thiết kế một buổi trải nghiệm địa phương có trách nhiệm cho khách quốc tế và Part 6 của bài thi TOEIC. Phần giải thích có ba thứ tiếng, phần tiếng Anh cần học giữ nguyên.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "ENGL06",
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
        "CLO4 (S1): Vận dụng và điều chỉnh kiến thức đã học vào các tình huống giao tiếp mô phỏng và thực tế bằng tiếng Anh.",
        "CLO5 (S1): Thực hành làm việc nhóm hiệu quả.",
        "CLO6 (S1): Thiết kế, xây dựng và trình bày bài thuyết trình nhóm rõ ràng, logic và sáng tạo, thể hiện khả năng tích hợp 4 kỹ năng ở mức B2.",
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
          "topic": "Unit 7 và đầu Unit 8",
          "activity": "Bài 7.1 đến 7.3, flashcard, Quiz Unit 7 và Bài 8.1. Bắt đầu hồ sơ bốn kỹ năng và sổ lỗi."
        },
        {
          "week": "Tuần 2 (25g)",
          "topic": "Unit 8, giới thiệu dự án",
          "activity": "Bài 8.2, 8.3, Quiz Unit 8 và Bài 9.1. Lập nhóm, học cách dùng AI đúng mức, chọn một nơi, một nghề hoặc một món ăn."
        },
        {
          "week": "Tuần 3 (25g)",
          "topic": "Unit 9, kiểm tra giữa kỳ",
          "activity": "Bài 9.2, 9.3, Quiz Unit 9 và bài luyện giữa kỳ (20%). Hỏi ý kiến người địa phương, báo cáo dự án và lập bảng theo dõi."
        },
        {
          "week": "Tuần 4 (17g)",
          "topic": "Unit 10",
          "activity": "Bài 10.1 đến 10.3 và Quiz Unit 10. Viết quy tắc cho khách và tờ giới thiệu."
        },
        {
          "week": "Tuần 5 (25g)",
          "topic": "Unit 11 và đầu Unit 12, góp ý bản mẫu",
          "activity": "Bài 11.1 đến 11.3, Quiz Unit 11, Bài 12.1 và 12.2. Chạy thử với khách, nộp Bài tập 2."
        },
        {
          "week": "Tuần 6 (25g)",
          "topic": "Unit 12, ôn tập và tổng duyệt",
          "activity": "Bài 12.3 và Quiz Unit 12. Nộp Bài tập 1, học Bài 13.1, 13.2 và tổng duyệt."
        },
        {
          "week": "Tuần 7 (16g)",
          "topic": "Thuyết trình sản phẩm",
          "activity": "Bài tập 3 (30%). Học Bài 13.3 và làm quiz của phần dự án."
        },
        {
          "week": "Tuần 8",
          "topic": "Thi cuối kỳ",
          "activity": "Làm đề tổng hợp 20 câu trước khi dự thi trắc nghiệm cuối kỳ (50%)."
        }
      ],
      "capstoneScenario": {
        "title": "Thiết kế và chạy thử một buổi trải nghiệm địa phương có trách nhiệm cho khách quốc tế, bằng tiếng Anh",
        "description": "Nhóm chọn một nơi, một nghề hoặc một món ăn ở địa phương, hỏi ý kiến người dân, viết quy tắc cho khách, chạy thử, cân nhắc mặt tốt và mặt chưa tốt rồi mời người nghe tham gia, tất cả bằng tiếng Anh B1+.",
        "deliverables": [
          "Hồ sơ bốn kỹ năng cá nhân và sổ lỗi (Tuần 1 đến 6)",
          "Tờ giới thiệu, quy tắc cho khách, kết quả chạy thử, bảng theo dõi của nhóm (Tuần 2 đến 5)",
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
          "name": "British Council: Passives",
          "url": "https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/passives",
          "category": "Ngữ pháp"
        },
        {
          "name": "British Council: Conditionals, third and mixed",
          "url": "https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/conditionals-third-mixed",
          "category": "Ngữ pháp"
        },
        {
          "name": "British Council: Modals, deductions about the present",
          "url": "https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/modals-deductions-about-present",
          "category": "Ngữ pháp"
        },
        {
          "name": "British Council: Writing B2",
          "url": "https://learnenglish.britishcouncil.org/free-resources/writing/b2",
          "category": "Viết"
        },
        {
          "name": "British Council: Speaking B2",
          "url": "https://learnenglish.britishcouncil.org/free-resources/speaking/b2",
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
      "id": "enh_m00",
      "classId": "public_lms_english_078170",
      "title": "Tổng quan & Định hướng học tập (078170)",
      "description": "Lộ trình 8 tuần (150 giờ), giáo trình, cách học mỗi ngày và cách đánh giá.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enh_m01",
      "classId": "public_lms_english_078170",
      "title": "Unit 7: Entertainment (Giải trí)",
      "description": "Tuần 1 • CLO1 đến CLO4 • Câu bị động ở mọi thì, đoán nghĩa từ lạ, can, could, be able to, hỏi đường và câu hỏi gián tiếp",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enh_m02",
      "classId": "public_lms_english_078170",
      "title": "Unit 8: Sports and health (Thể thao và sức khỏe)",
      "description": "Tuần 1 và 2 • CLO1 đến CLO4 • Câu hỏi đuôi, nghe số liệu, bổn phận và lời khuyên, viết báo cáo",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enh_m03",
      "classId": "public_lms_english_078170",
      "title": "Unit 9: Food (Ẩm thực)",
      "description": "Tuần 2 và 3 • CLO1 đến CLO4 • Các nghĩa của like, đọc chi tiết, V-ing và to-verb, đề xuất, chốt ý kiến nhóm và bài luyện giữa kỳ",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enh_m04",
      "classId": "public_lms_english_078170",
      "title": "Unit 10: Right and wrong (Đúng và sai)",
      "description": "Tuần 4 • CLO1 đến CLO4 • Tường thuật câu hỏi và mệnh lệnh, câu điều kiện loại 2, gọi khẩn cấp và bài luận hai mặt",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enh_m05",
      "classId": "public_lms_english_078170",
      "title": "Unit 11: The natural world (Thế giới tự nhiên)",
      "description": "Tuần 5 • CLO1 đến CLO5, CLO7, CLO8 • Mạo từ, mục đích của người viết, câu điều kiện loại 3, giới thiệu một nơi và bản mẫu dự án",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enh_m06",
      "classId": "public_lms_english_078170",
      "title": "Unit 12: Getting away (Đi xa)",
      "description": "Tuần 5 và 6 • CLO1 đến CLO4, CLO7, CLO9 • So do I và Neither do I, từ vựng sân bay, must, might, can't để suy đoán, bài đánh giá và hồ sơ bốn kỹ năng",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enh_m07",
      "classId": "public_lms_english_078170",
      "title": "Dự án và luyện thi: Trải nghiệm địa phương, TOEIC",
      "description": "Tuần 6 đến 8 • CLO1 đến CLO9 • Bài giới thiệu bảy phần, đáp lời phản đối, bảng rủi ro, TOEIC Part 6, đề tổng hợp",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i00_guide",
      "moduleId": "enh_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 8 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 078170, cách học mỗi buổi và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn nói được về phim ảnh, sức khỏe, ẩm thực, tội phạm, thiên nhiên và du lịch, kể lại lời người khác, suy đoán từ bằng chứng, viết báo cáo, bài luận hai mặt và bài đánh giá trên mạng, và **giới thiệu một buổi trải nghiệm địa phương cho khách quốc tế bằng tiếng Anh**. Giáo trình ở mức **B1+**, còn chuẩn đầu ra trong đề cương hướng tới **B2** theo khung CEFR. Bạn nên học xong Anh văn cấp độ 5 trước, vì khóa này coi như bạn đã biết các thì kể chuyện, hiện tại hoàn thành và câu điều kiện loại 1.\n\nKhóa học bám theo đề cương **Anh văn cấp độ 6 (078170)**, 3 tín chỉ, **150 giờ**: 90 giờ có hướng dẫn (trên lớp và trực tuyến) và 60 giờ tự học, trong 8 tuần.\n\n**Tài liệu theo đề cương:**\n\n- Graham Burton (2022), *Personal Best B1+ Book B: Student's Book & Workbook combined edition*, Richmond. Đây là giáo trình chính, bạn cần có sách.\n- Darakwon TOEIC Research (2019), *TOEIC Icon: L/C Basic*.\n- Darakwon TOEIC Research (2019), *TOEIC Icon: R/C Basic*.\n- Lin Lougheed (2013), *600 Essential Words for the TOEIC Test*.\n\nBài giảng, ví dụ, bài đọc và câu hỏi trong khóa này do ban biên tập **tự soạn**, theo cùng chủ điểm và thứ tự với giáo trình, không chép từ sách. Đầu mỗi bài có ghi trang sách để bạn học song song.\n\n**Về ngôn ngữ:** phần giải thích có ba thứ tiếng. Phần tiếng Anh cần học (từ vựng, câu mẫu, bài đọc, lựa chọn trả lời) giữ nguyên bằng tiếng Anh ở cả ba bản. Khi đã quen, hãy thử chuyển giao diện sang tiếng Anh.\n\n## 2. Học mỗi buổi thế nào?\n\n1. **Đọc câu hỏi đầu bài** và thử trả lời trong một phút.\n2. **Xem video** một lần không phụ đề, rồi một lần có phụ đề tiếng Anh.\n3. **Đọc to** mọi câu ví dụ, ít nhất hai lần. Mắt đọc mà miệng không nói thì khó nói được khi cần.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n6. **Nói với một người thật** ít nhất một lần mỗi tuần: bạn cùng nhóm, giảng viên hoặc câu lạc bộ tiếng Anh.\n\n**Lịch 8 tuần:** tuần 1 học Unit 7 và bắt đầu Unit 8; tuần 2 học tiếp Unit 8 và bắt đầu Unit 9; tuần 3 học xong Unit 9, kiểm tra giữa kỳ; tuần 4 Unit 10; tuần 5 Unit 11 và đầu Unit 12; tuần 6 học xong Unit 12 và ôn tập; tuần 7 thuyết trình sản phẩm; tuần 8 thi cuối kỳ. Dự án nhóm bắt đầu từ tuần 2.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Giữa kỳ, trắc nghiệm | 20% | Quiz từng unit và bài luyện giữa kỳ ở Unit 9 |\n| Thuyết trình nhóm | 30% | Bài tập 2 (chuẩn bị) và Bài tập 3 |\n| Cuối kỳ, trắc nghiệm | 50% | Đề tổng hợp cuối khóa để luyện, bài thi thật do nhà trường tổ chức |\n\nĐiểm tổng kết **trên hệ thống** gồm ba phần: quiz 50%, bài tập 30% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Đề cương yêu cầu dự **ít nhất 80%** số buổi và đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn nguyên tắc để tiến bộ nhanh\n\n- **Sai là bình thường.** Người nghe cần hiểu bạn, không chấm điểm bạn. Ghi lại lỗi và sửa từng lỗi một.\n- **Ít mà đều.** Hai mươi lăm phút mỗi ngày tốt hơn ba giờ vào Chủ nhật.\n- **Dùng AI như người hướng dẫn, không phải người làm thay.** Mỗi bài tập có ghi mức dùng AI được phép.\n- **Tôn trọng mọi người.** Đi học đúng giờ, nghe bạn nói hết câu, và không chê phát âm của ai.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i00_bc",
      "moduleId": "enh_m00",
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
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i00_ets",
      "moduleId": "enh_m00",
      "itemType": "DOCUMENT",
      "title": "Trang chính thức về bài thi TOEIC Listening và Reading",
      "summary": "Thông tin của ETS về cấu trúc và thời gian của bài thi, bằng tiếng Anh.",
      "externalUrl": "https://www.ets.org/toeic/about/listening-reading.html",
      "contentText": "Trang [TOEIC Listening and Reading Test](https://www.ets.org/toeic/about/listening-reading.html) của ETS, đơn vị xây dựng bài thi. Hãy đọc cùng Bài 13.3. Lệ phí, lịch thi và thể lệ tại Việt Nam có thể thay đổi, nên hãy hỏi đơn vị tổ chức thi hoặc giảng viên trước khi đăng ký.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i01_passive",
      "moduleId": "enh_m01",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Phim được quay ở đâu, ai đóng? Câu bị động ở mọi thì",
      "summary": "Từ vựng phim ảnh, câu bị động ở sáu dạng, khi nào thêm by, khi nào bỏ.",
      "externalUrl": "https://www.youtube.com/watch?v=5XDC-ZIdPrA",
      "contentText": "> Câu hỏi của bài: **một tờ báo viết \"Someone stole the director's laptop.\" Tờ khác viết \"The director's laptop was stolen.\" Tờ nào cho bạn biết nhiều hơn về tên trộm?**\n\nHọc xong bài này, bạn giới thiệu một bộ phim, nói nó được làm ra thế nào bằng câu bị động ở đúng thì *(CLO1, CLO2)*.\n\n*Dùng cùng giáo trình, bài 7A, trang 58 và 59.*\n\n## 1. Từ vựng phim ảnh\n\n| Từ | Nghĩa |\n| :--- | :--- |\n| the cast | dàn diễn viên |\n| the plot | cốt truyện |\n| a scene | một cảnh |\n| the soundtrack | nhạc phim |\n| special effects | kỹ xảo |\n| a sequel | phần tiếp theo |\n| subtitles / dubbed | phụ đề / lồng tiếng |\n| be released | được phát hành |\n| be based on | dựa trên |\n\n## 2. Bị động: chỉ đổi be, giữ phân từ\n\nỞ cấp độ 4 bạn đã dùng bị động ở hiện tại và quá khứ đơn. Điểm mới: **mọi thì** đều theo một công thức **be + phân từ hai**. Thì nằm ở *be*, còn phân từ không bao giờ đổi.\n\n| Dạng | be | Câu mẫu |\n| :--- | :--- | :--- |\n| Hiện tại đơn | is, are | Many movies **are filmed** in studios. |\n| Hiện tại tiếp diễn | is being | A sequel **is being made** right now. |\n| Quá khứ đơn | was, were | The last scene **was shot** in the rain. |\n| Quá khứ tiếp diễn | was being | We couldn't enter. A scene **was being filmed**. |\n| Hiện tại hoàn thành | has been | The book **has been translated** into 20 languages. |\n| Tương lai và động từ khuyết thiếu | will be, can be | It **will be released** in May. It **can be watched** online. |\n\nĐó là lời đáp cho câu hỏi đầu bài: **cả hai như nhau**, vì *someone* không nói thêm gì. Khi **không biết, không quan trọng hoặc ai cũng đoán được** người làm, câu bị động gọn hơn, và đưa điều người đọc quan tâm (*the laptop*) lên đầu.\n\n**Khi nào thêm by?** Khi người làm là **tin mới đáng biết**: *The music was written* **by a 19-year-old student**. Đừng viết *The movie was directed* **by a director**, vì ai cũng biết rồi.\n\n> [!EXAMPLE] Ví dụ 1: Một bộ phim làm từ chiếc điện thoại\n> *\"The Last Ferry is a small movie with a big heart. It* **is set** *in a river town, and it* **is based on** *a true story. The whole movie* **was filmed** *on a phone in eighteen days. Most of the parts* **were played by** *people from the town, not by professional actors.*\n> *The soundtrack* **was written by** *a retired music teacher. Her songs* **have been downloaded** *more than a million times.*\n> *A sequel* **is being planned***, and it* **will be released** *next fall. If you don't like subtitles, don't worry: the movie* **has been dubbed** *into English.\"*\n> **Phân tích:** chín chỗ bị động, năm dạng khác nhau. *By* chỉ xuất hiện khi người làm gây bất ngờ: người trong thị trấn, một cô giáo dạy nhạc. Bộ phim là giả định.\n\n> [!EXAMPLE] Ví dụ 2: Đổi câu chủ động nghe vụng thành câu bị động\n> *They are building a new theater in our street.* → *A new theater* **is being built** *in our street.*\n> *Somebody has changed the ending.* → *The ending* **has been changed**.\n> *People will remember this scene.* → *This scene* **will be remembered**.\n> **Ba bước:** (1) đưa tân ngữ lên đầu; (2) đặt *be* vào đúng thì của động từ cũ; (3) thêm phân từ hai. *Are building* là hiện tại tiếp diễn, nên *be* thành *is being*.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i01_stunt",
      "moduleId": "enh_m01",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Đoán nghĩa từ lạ khi đọc về diễn viên đóng thế, và nói mình làm được gì",
      "summary": "Bốn manh mối đoán nghĩa, this và that nối ý, can, could, be able to và manage to.",
      "externalUrl": "https://www.youtube.com/watch?v=I2abmXD7Mqo",
      "contentText": "> Câu hỏi của bài: **\"She could swim when she was four\" và \"She could swim to the boat, so she survived\": một câu sai. Câu nào?**\n\nHọc xong bài này, bạn đọc một bài có nhiều từ lạ mà không cần tra ngay, và nói về khả năng ở quá khứ, hiện tại, tương lai *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 7B và 7C, trang 60 đến 63.*\n\n## 1. Bốn manh mối để đoán nghĩa\n\n1. **Loại từ:** đứng sau *a* là danh từ, sau *to* thường là động từ.\n2. **Lời giải thích ngay cạnh:** dấu phẩy, dấu ngoặc, *or*, *that is*, *which means*.\n3. **Ý đối lập:** *but, although, unlike*. *Although the jump looked* **risky***, it was quite safe.* Risky là trái với safe.\n4. **Gia đình từ:** *perform, performer, performance*. Biết một từ là đoán được ba.\n\n**This và that nhìn ngược lại câu trước.** *He broke his leg twice.* **This** *didn't stop him.* This là cả sự việc *gãy chân hai lần*. Gặp *this* hay *that* đứng một mình, hãy hỏi: *cái gì?* và tìm trong câu trước.\n\n> [!EXAMPLE] Ví dụ 1: Người ngã thay cho ngôi sao\n> *\"When a famous actor falls off a roof in a movie, it is often Nadia Brandt who hits the ground. Nadia is a* **stunt performer***, that is, someone who does the dangerous scenes.*\n> *As a child she* **could** *climb any tree in the village, but she* **couldn't** *sit still at school.* **This** *worried her teachers. At nineteen she joined a circus, and there she learned to* **tumble***, or roll over without getting hurt.*\n> *Her worst day was in 2017. A car* **skidded** *on wet ground and hit a wall. Although the car was* **wrecked***, Nadia* **was able to** *get out through a window.* **That** *was the day she started to teach safety.*\n> *'People think we're* **fearless***,' she says. 'We aren't. We're careful.'\"*\n> **Đoán nghĩa:** *stunt performer* và *tumble* được giải thích ngay cạnh; *skidded*: xe, đất ướt, đâm tường, vậy là trượt; *wrecked*: đi với although, vậy là hỏng nặng; *fearless*: fear + less, không biết sợ. This là việc không ngồi yên được. Nhân vật là giả định.\n\n## 2. Can, could, be able to, manage to\n\n| Ý | Dùng | Câu mẫu |\n| :--- | :--- | :--- |\n| khả năng hiện tại | can | She **can** play three instruments. |\n| khả năng chung trong quá khứ | could | He **could** sing before he **could** read. |\n| **một lần** làm được trong quá khứ | was able to, managed to | The door was locked, but we **managed to** get in. |\n| một lần **không** làm được | couldn't, wasn't able to | I **couldn't** find my ticket last night. |\n| tương lai, hoàn thành, sau to | be able to | You**'ll be able to** dance by June. I'd like **to be able to** draw. |\n| điều có thể xảy ra | can, could | It **can** get hot on stage. That noise **could** be the band. |\n\nĐó là lời đáp cho câu hỏi đầu bài: câu **thứ hai** sai. Bơi tới thuyền là **một lần** thành công, nên phải nói *She* **was able to** *swim to the boat* hoặc *She* **managed to** *swim to the boat*. Ở câu phủ định thì *couldn't* dùng được cho mọi trường hợp.\n\n> [!EXAMPLE] Ví dụ 2: Phỏng vấn sau cuộc thi tài năng\n> **Host:** Sami, you're eleven! **Could** you play the drums when you were five?\n> **Sami:** I **could** make a lot of noise! I **couldn't** read music until I was nine.\n> **Host:** Something went wrong tonight, didn't it?\n> **Sami:** Yes, one of my sticks broke in the second song. I **wasn't able to** reach the spare ones, but I **managed to** finish with one hand.\n> **Host:** Amazing. What would you like **to be able to** do next?\n> **Sami:** Play the piano. My sister says I**'ll be able to** play a song by Christmas, if I practice.\n> **Phân tích:** *could make noise*: khả năng chung. *Managed to finish*: thành công một lần, tối nay. *To be able to*, *will be able to*: chỗ mà can không đứng được.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i01_directions",
      "moduleId": "enh_m01",
      "itemType": "ARTICLE",
      "title": "Bài 7.3: \"Where is the theater?\" nghe cộc lốc: hỏi đường và hỏi thông tin sao cho lịch sự",
      "summary": "Câu hỏi gián tiếp, trật tự từ, chỉ đường, kiểm tra lại đường đi.",
      "externalUrl": "https://www.youtube.com/watch?v=PIL-93qVNak",
      "contentText": "> Câu hỏi của bài: **bạn hỏi một người lạ trên phố \"Could you tell me where is the station?\" Người đó hiểu, nhưng câu này có một lỗi. Lỗi ở đâu?**\n\nHọc xong bài này, bạn bắt chuyện với người lạ để hỏi đường, chỉ đường rõ ràng và nhắc lại để chắc chắn *(CLO1, CLO3, CLO4)*.\n\n*Dùng cùng giáo trình, bài 7D, trang 64 và 65.*\n\n## 1. Câu hỏi gián tiếp: phần sau là câu kể\n\n| Hỏi thẳng | Hỏi gián tiếp |\n| :--- | :--- |\n| Where **is the box office**? | Could you tell me where **the box office is**? |\n| What time **does the show start**? | Do you know what time **the show starts**? |\n| **Is there** a bank near here? | Do you know **if there is** a bank near here? |\n| How much **did it cost**? | Can I ask how much **it cost**? |\n\nĐó là lời đáp cho câu hỏi đầu bài: phải nói *where the station* **is**. Cụm *Could you tell me* đã là câu hỏi rồi, nên phần sau trở về trật tự **chủ ngữ + động từ**, không có *do, does, did*. Câu hỏi có hoặc không thì nối bằng **if** hoặc **whether**.\n\n**Khi nào cần gián tiếp?** Với người lạ, cấp trên, hoặc khi hỏi điều riêng tư. Với bạn thân, câu *Where's the station?* hoàn toàn ổn.\n\n## 2. Chỉ đường\n\n- **Đi:** *go straight, go past the bank, cross the bridge, take the second street on the left.*\n- **Mốc nhìn thấy được:** *You'll see a yellow building. It's right across from that.*\n- **Quãng đường:** *It's about a ten-minute walk. You can't miss it.*\n- **Nhắc lại:** *So I go past the bank, and then I turn left. Is that right?*\n\n> [!EXAMPLE] Ví dụ 1: Tìm rạp hát trước giờ diễn\n> **Hoa:** Excuse me. **I'm sorry to bother you.** Could you tell me **where the Lotus Theater is**?\n> **Woman:** Sure. Go straight along this street and **cross** the bridge. Then take the first right. You'll see a big post office.\n> **Hoa:** OK, over the bridge and first right.\n> **Woman:** Yes. The theater is **behind** the post office. The entrance is on the side.\n> **Hoa:** Do you know **if there's** a cash machine on the way?\n> **Woman:** There's one inside the post office, but I don't know **what time it closes**.\n> **Hoa:** **So let me check.** Over the bridge, first right, and behind the post office?\n> **Woman:** Exactly. It's a five-minute walk.\n> **Hoa:** That's really kind of you. Thank you!\n> **Phân tích:** ba câu gián tiếp, câu nào cũng giữ chủ ngữ trước động từ: *the Lotus Theater is, there's, it closes*. Hoa nhắc lại hai lần nên không lạc.\n\n> [!EXAMPLE] Ví dụ 2: Một câu hỏi, ba mức lịch sự\n> **Với bạn:** *What time does it finish?*\n> **Với nhân viên:** *Do you know what time it finishes?*\n> **Qua e-mail với người chưa quen:** *I was wondering if you could tell me what time it finishes.*\n> **Nhận xét:** câu càng dài càng lịch sự, nhưng dùng câu dài nhất với bạn thân lại thành ra mỉa mai.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo báo Nhân Dân (24/11/2026), sáu tháng đầu năm 2026 các rạp ở Việt Nam bán **35,13 triệu** vé, doanh thu khoảng 3.198 tỷ đồng, trong đó phim Việt chiếm **65,3%**. Trung bình 25,5% số ghế có người ngồi khi chiếu phim Việt, so với 15,7% khi chiếu phim nhập. Hãy thử nói bằng câu bị động: *More than 35 million tickets* **were sold** *in the first half of 2026. Almost two thirds of the money* **was earned by** *Vietnamese movies.* Ở đây *by* cần có, vì đó chính là tin mới.\n> Nguồn: [Nhân Dân, 24/11/2026 (tiếng Anh)](https://en.nhandan.vn/bringing-cinema-closer-to-cultural-life-post169568.html)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Quên be:** *The movie released last week* sai, phải là *The movie* **was released** *last week*.\n> **Thiếu being:** *A new studio is built now* sai, phải là *A new studio* **is being built** *now*.\n> **Could cho một lần thành công:** *I could finish the exam in time yesterday* sai, phải là *I* **was able to** *finish*.\n> **Đảo ngữ trong câu gián tiếp:** *Do you know what does it mean?* sai, phải là *Do you know what* **it means**?\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Viết lại ở bị động, bỏ by nếu không cần: *They are making a film about our school. / Somebody has stolen the script. / A famous singer wrote the song. / They will show it on TV.*\n2. Điền could, couldn't hoặc was able to: *The road was closed, but Tam ...... get there by boat. / My grandfather ...... speak three languages. / I ...... sleep last night.*\n3. Đổi thành câu hỏi gián tiếp: *Where can I buy tickets? (Could you tell me) / Does this bus go to the museum? (Do you know) / Why did it close? (Can I ask)*\n4. Giới thiệu một bộ phim bạn thích trong một phút: ít nhất bốn câu bị động ở ba thì khác nhau, và chỉ dùng by một lần.\n\n*Đáp án: (1) A film is being made about our school. The script has been stolen. The song was written by a famous singer. It will be shown on TV. (2) was able to, could, couldn't. (3) where I can buy tickets, if this bus goes to the museum, why it closed. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Passives](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/passives).\n- [British Council LearnEnglish: Past ability](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/past-ability).",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i01_fc",
      "moduleId": "enh_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 7: Entertainment (10 thẻ)",
      "summary": "Phim ảnh, câu bị động, khả năng và câu hỏi gián tiếp.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enh_fc01_1",
            "front": "Toàn bộ diễn viên của một bộ phim",
            "back": "the cast"
          },
          {
            "id": "enh_fc01_2",
            "front": "Phần tiếp theo của một bộ phim",
            "back": "a sequel"
          },
          {
            "id": "enh_fc01_3",
            "front": "Bị động của \"They are filming a scene.\"",
            "back": "A scene is being filmed."
          },
          {
            "id": "enh_fc01_4",
            "front": "Bị động của \"Someone has changed the plot.\"",
            "back": "The plot has been changed."
          },
          {
            "id": "enh_fc01_5",
            "front": "Khi nào cần by trong câu bị động?",
            "back": "Khi người làm là tin mới đáng biết"
          },
          {
            "id": "enh_fc01_6",
            "front": "Một lần làm được trong quá khứ: could hay managed to?",
            "back": "managed to / was able to"
          },
          {
            "id": "enh_fc01_7",
            "front": "Tương lai của can",
            "back": "will be able to"
          },
          {
            "id": "enh_fc01_8",
            "front": "Sửa: \"Could you tell me where is the exit?\"",
            "back": "Could you tell me where the exit is?"
          },
          {
            "id": "enh_fc01_9",
            "front": "Nối câu hỏi có hoặc không: \"Is it open?\" thành \"Do you know ...\"",
            "back": "Do you know if it's open?"
          },
          {
            "id": "enh_fc01_10",
            "front": "Thấy từ lạ có although gần đó, bạn đoán thế nào?",
            "back": "Tìm ý trái ngược ở vế kia"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i01_quiz",
      "moduleId": "enh_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 7: Entertainment (10 câu • 12 phút)",
      "summary": "Kiểm tra câu bị động, khả năng, đoán nghĩa từ và hỏi thông tin lịch sự.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enh_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: The new season ...... next month.",
            "options": [
              {
                "id": "a",
                "text": "will release"
              },
              {
                "id": "b",
                "text": "is releasing"
              },
              {
                "id": "c",
                "text": "will be released"
              },
              {
                "id": "d",
                "text": "will been released"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Bị động tương lai: will be + phân từ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "enh_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Sorry, you can't come in. A scene ...... at the moment.",
            "options": [
              {
                "id": "a",
                "text": "is being filmed"
              },
              {
                "id": "b",
                "text": "is filmed"
              },
              {
                "id": "c",
                "text": "has filmed"
              },
              {
                "id": "d",
                "text": "is been filmed"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đang diễn ra lúc này: is being + phân từ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "enh_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "The door was stuck, but we could open it."
              },
              {
                "id": "b",
                "text": "The door was stuck, but we managed to open it."
              },
              {
                "id": "c",
                "text": "The door was stuck, but we can open it."
              },
              {
                "id": "d",
                "text": "The door was stuck, but we managed open it."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Thành công một lần trong quá khứ: managed to + động từ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "enh_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Từ nào chỉ nhạc trong một bộ phim?",
            "options": [
              {
                "id": "a",
                "text": "the plot"
              },
              {
                "id": "b",
                "text": "the cast"
              },
              {
                "id": "c",
                "text": "the scene"
              },
              {
                "id": "d",
                "text": "the soundtrack"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Soundtrack là nhạc phim, plot là cốt truyện, cast là dàn diễn viên.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "enh_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Do you know ...... ?",
            "options": [
              {
                "id": "a",
                "text": "what time does the museum open"
              },
              {
                "id": "b",
                "text": "what time opens the museum"
              },
              {
                "id": "c",
                "text": "what time is the museum open it"
              },
              {
                "id": "d",
                "text": "what time the museum opens"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Sau Do you know dùng chủ ngữ trước động từ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "enh_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào nên bỏ phần by?",
            "options": [
              {
                "id": "a",
                "text": "The song was written by a ten-year-old girl."
              },
              {
                "id": "b",
                "text": "The bridge was designed by my grandmother."
              },
              {
                "id": "c",
                "text": "The thief was arrested by the police."
              },
              {
                "id": "d",
                "text": "The dinner was cooked by a robot."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ai cũng biết cảnh sát là người bắt trộm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "enh_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Unlike his talkative brother, Sam was quite taciturn.\" Taciturn nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "He didn't speak much."
              },
              {
                "id": "b",
                "text": "He was very tall."
              },
              {
                "id": "c",
                "text": "He was often late."
              },
              {
                "id": "d",
                "text": "He loved to chat."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Unlike báo ý trái ngược: anh trai nói nhiều, Sam ít nói.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "enh_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"The band lost all its instruments in a fire. This gave them the idea for their best album.\" This chỉ điều gì?",
            "options": [
              {
                "id": "a",
                "text": "the best album"
              },
              {
                "id": "b",
                "text": "losing the instruments in the fire"
              },
              {
                "id": "c",
                "text": "the band"
              },
              {
                "id": "d",
                "text": "the instruments"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "This chỉ cả sự việc ở câu trước.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "enh_q01_9",
            "type": "SINGLE_CHOICE",
            "content": "Bạn cần hỏi một người lạ lớn tuổi xem gần đây có nhà vệ sinh không. Câu nào hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Where's the restroom?"
              },
              {
                "id": "b",
                "text": "You know a restroom?"
              },
              {
                "id": "c",
                "text": "Excuse me, do you know if there's a restroom near here?"
              },
              {
                "id": "d",
                "text": "Tell me where is the restroom."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mở lời, dùng câu gián tiếp với if và trật tự đúng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "enh_q01_10",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Go past the library and take the second left. The theater is across from the bakery.\" Người nghe nhắc lại câu nào là đúng?",
            "options": [
              {
                "id": "a",
                "text": "So I turn left at the library, and it's behind the bakery?"
              },
              {
                "id": "b",
                "text": "So I take the first left, and it's next to the library?"
              },
              {
                "id": "c",
                "text": "So I go past the bakery and turn right?"
              },
              {
                "id": "d",
                "text": "So I pass the library, take the second left, and it's opposite the bakery?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Qua thư viện, rẽ trái ở đường thứ hai, đối diện tiệm bánh. Across from và opposite cùng nghĩa.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 7"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i02_tags",
      "moduleId": "enh_m02",
      "itemType": "ARTICLE",
      "title": "Bài 8.1: \"You play tennis, don't you?\" Câu hỏi đuôi: hỏi thật hay chỉ chờ gật đầu?",
      "summary": "Từ vựng thể thao, cách ghép câu hỏi đuôi, ngữ điệu lên và xuống.",
      "externalUrl": "https://www.youtube.com/watch?v=z7O6_kzvU5k",
      "contentText": "> Câu hỏi của bài: **một người quen nói \"It's a great game, isn't it?\" với giọng đi xuống ở cuối. Người đó có đang cần thông tin không?**\n\nHọc xong bài này, bạn nói về thể thao và dùng câu hỏi đuôi đúng trợ động từ, đúng ngữ điệu *(CLO1, CLO3)*.\n\n*Dùng cùng giáo trình, bài 8A, trang 66 và 67.*\n\n## 1. Môn, nơi chơi và dụng cụ\n\n| Nơi chơi | Môn | Dụng cụ |\n| :--- | :--- | :--- |\n| a field | soccer, baseball | a goal, a bat |\n| a court | tennis, badminton, basketball | a net, a racket |\n| a track | running, cycling | running shoes, a helmet |\n| a pool | swimming, diving | goggles |\n| a course | golf | a club |\n| a ring | boxing | gloves |\n\n**Play, go, do:** *play* với môn có bóng hoặc đấu với đối thủ (*play badminton*), *go* với hoạt động đuôi -ing (*go diving*), *do* với phần còn lại (*do karate, do yoga*). Động từ hay dùng: *beat* một **người** hay **đội**, *win* một **trận** hay **giải**. Nói *We* **beat** *them* và *We* **won** *the game*.\n\n## 2. Ghép câu hỏi đuôi\n\nQuy tắc: câu khẳng định thì đuôi phủ định, câu phủ định thì đuôi khẳng định. Dùng lại **trợ động từ** của câu, không có thì mượn *do, does, did*.\n\n| Câu | Đuôi | Ghi chú |\n| :--- | :--- | :--- |\n| You **can** swim, | **can't** you? | có sẵn can |\n| She **plays** golf, | **doesn't** she? | mượn does |\n| They **didn't** lose, | **did** they? | câu phủ định |\n| You**'ve** been here before, | **haven't** you? | 've là have |\n| He **never** trains, | **does** he? | never đã phủ định |\n| I**'m** late, | **aren't** I? | ngoại lệ |\n| **Let's** play, | **shall** we? | lời rủ |\n\n**Lưu ý với 's:** *She's tired* là *is*, đuôi *isn't she*. *She's finished* là *has*, đuôi *hasn't she*.\n\n## 3. Ngữ điệu quyết định ý nghĩa\n\n- **Xuống giọng ↘:** người nói gần như chắc, chỉ mời người nghe đồng ý. *It's cold today,* **isn't it**? ↘\n- **Lên giọng ↗:** người nói không chắc và cần câu trả lời. *You're not allergic to anything,* **are you**? ↗\n\nĐó là lời đáp cho câu hỏi đầu bài: **không**. Giọng đi xuống nghĩa là họ chỉ muốn trò chuyện. Hãy đáp *Yes, it is!* rồi thêm một câu của bạn.\n\n**Trả lời theo sự thật, không theo câu hỏi.** *You don't like boxing, do you?* Nếu bạn không thích: **No***, I don't*. Người Việt dễ đáp *Yes* với ý *đúng, tôi không thích*, và người nghe sẽ hiểu ngược.\n\n> [!EXAMPLE] Ví dụ 1: Trước trận chung kết\n> **Ben:** You're Dalia's coach, **aren't you**? ↗\n> **Coach:** That's right. You've met her, **haven't you**? ↗\n> **Ben:** Once. She **beat** me in ten minutes! She's incredible, **isn't she**? ↘\n> **Coach:** She is. But she hasn't slept much this week. The other player isn't left-handed, **is she**? ↗\n> **Ben:** **Yes, she is.** Didn't you know?\n> **Coach:** Oh dear. Let's find Dalia, **shall we**?\n> **Phân tích:** ba đuôi lên giọng vì cần thông tin, một đuôi xuống giọng vì chỉ chờ đồng ý. *Yes, she is* nghĩa là cô ấy **có** thuận tay trái, trái với điều huấn luyện viên mong.\n\n> [!EXAMPLE] Ví dụ 2: Dùng câu hỏi đuôi để bắt chuyện\n> *At a stadium:* It's a good crowd tonight, **isn't it**?\n> *At the gym:* You haven't finished with this machine, **have you**?\n> *With a new classmate:* You were in Ms. Dang's class last year, **weren't you**?\n> **Luyện:** viết ba câu như trên cho ba nơi bạn đến trong tuần này, đọc mỗi câu hai lần, một lần lên giọng, một lần xuống giọng.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i02_fitness",
      "moduleId": "enh_m02",
      "itemType": "ARTICLE",
      "title": "Bài 8.2: \"Bạn phải uống hai lít nước\": lời khuyên hay mệnh lệnh? Nghe số liệu về sức khỏe",
      "summary": "Nghe con số và phép so sánh, cụm từ sức khỏe, must, have to, should, ought to, had better.",
      "externalUrl": "https://www.youtube.com/watch?v=N5Z9fPS_HlM",
      "contentText": "> Câu hỏi của bài: **bác sĩ nói \"You mustn't run this week\" hoặc \"You don't have to run this week\". Câu nào cho phép bạn vẫn chạy nếu thích?**\n\nHọc xong bài này, bạn nghe đúng con số trong một bài nói về sức khỏe, và khuyên người khác với đúng mức độ mạnh nhẹ *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 8B và 8C, trang 68 đến 71.*\n\n## 1. Nghe số liệu\n\n1. **Đoán loại số trước khi nghe:** năm, giá, phần trăm, quãng đường hay thời gian?\n2. **Nghe cả từ quanh con số:** *about 40, more than 40, almost 40, only 40* là bốn ý khác nhau.\n3. **Phân số và tỷ lệ:** *a third* (1/3), *three quarters* (3/4), *one in five* (1 trên 5), *twice as many* (gấp đôi).\n4. **-teen và -ty:** *thirTEEN* nhấn vào cuối, *THIRty* nhấn vào đầu.\n\n## 2. Cụm từ về sức khỏe\n\n*get in shape* (lấy lại vóc dáng), *work out* (tập luyện), *warm up / cool down* (khởi động / thả lỏng), *lose / gain weight* (giảm / tăng cân), *cut down on sugar* (bớt đường), *have a balanced diet* (ăn cân đối), *get enough sleep* (ngủ đủ), *get injured* (bị chấn thương).\n\n## 3. Từ \"nên\" đến \"bắt buộc\"\n\n| Mức | Mẫu | Ví dụ và ý |\n| :--- | :--- | :--- |\n| gợi ý | could | You **could** try yoga. |\n| lời khuyên | should, ought to | You **ought to** see a dentist. (trang trọng hơn should) |\n| cảnh báo | had better | You**'d better** stop, or you'll get injured. (không thì có hậu quả) |\n| quy định từ bên ngoài | have to | We **have to** wear a helmet. |\n| người nói thấy cần | must | I **must** call my mother tonight. |\n| cấm | mustn't, can't | You **mustn't** dive here. |\n| không bắt buộc | don't have to | You **don't have to** join a gym to get fit. |\n\nĐó là lời đáp cho câu hỏi đầu bài: *You* **don't have to** *run*. Bạn không bị bắt chạy, nhưng chạy cũng được. *You* **mustn't** *run* là cấm.\n\n**Quá khứ của must là had to:** *I* **had to** *stop after five minutes*. **Dạng của had better:** luôn là *had better + động từ*, phủ định *had better* **not**, dù nói về hiện tại.\n\n> [!EXAMPLE] Ví dụ 1: Bài nói ngắn về đi bộ\n> *\"Good morning. I'm a physical therapist, and last year I worked with* **ninety** *office workers for* **sixteen** *weeks. At the start,* **two thirds** *of them had back pain. I didn't give them a gym program. I gave them one rule: walk for* **ten** *minutes after lunch.*\n> *After sixteen weeks, only* **a third** *still had pain. That's* **half as many***. On average they walked* **about four** *kilometers more a week.*\n> *So what should you do? You* **don't have to** *buy special clothes, and you* **don't have to** *run. But you* **should** *walk every day, and if you sit for more than an hour, you***'d better** *stand up. One warning: if the pain is very strong, you* **must** *see a doctor first.\"*\n> **Kiểm tra con số:** hai phần ba của 90 là 60 người, một phần ba là 30 người, vậy đúng là giảm một nửa. Người nói và số liệu là giả định; đây là bài luyện nghe, không phải lời khuyên y khoa.\n\n> [!EXAMPLE] Ví dụ 2: Ứng dụng nói gì với bạn?\n> **Lan:** My app says I **must** walk 10,000 steps a day!\n> **Omar:** It's an app, not your boss. You **don't have to** obey it. You **could** start with 5,000.\n> **Lan:** It also says I **should** go to bed at ten.\n> **Omar:** Well, that's good advice. You **ought to** sleep more. You look tired.\n> **Lan:** I know. I **had to** finish a report last night.\n> **Omar:** Then you**'d better not** drink that third coffee.\n> **Phân tích:** từ *must* của ứng dụng, Omar hạ xuống *could*. *Had to* là việc bắt buộc trong quá khứ. *'d better not* báo trước hậu quả: uống nữa thì đêm nay lại mất ngủ.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i02_report",
      "moduleId": "enh_m02",
      "itemType": "ARTICLE",
      "title": "Bài 8.3: Viết báo cáo về thể thao quê mình để người bận rộn vẫn đọc hết",
      "summary": "Bốn phần có tiêu đề, từ nối thêm ý, giọng khách quan, đề xuất.",
      "externalUrl": "https://www.youtube.com/watch?v=yccZSl7xXP0",
      "contentText": "> Câu hỏi của bài: **sếp có 30 giây để đọc báo cáo của bạn. Người đó sẽ nhìn vào đâu trước, và bạn đã đặt điều quan trọng ở đó chưa?**\n\nHọc xong bài này, bạn viết một báo cáo 150 đến 180 từ có tiêu đề, số liệu, từ nối và một đề xuất thực hiện được *(CLO1, CLO2, CLO8)*.\n\n*Dùng cùng giáo trình, bài 8D và phần ôn tập, trang 72 đến 75.*\n\n## 1. Báo cáo khác bài blog và bài luận thế nào?\n\n| Phần | Trả lời câu hỏi | Câu mẫu |\n| :--- | :--- | :--- |\n| 1. Introduction | Báo cáo này để làm gì, số liệu từ đâu? | The aim of this report is to… It is based on… |\n| 2. Current situation | Đang có gì? | The most popular sport is… According to… |\n| 3. Problems | Vướng ở đâu? | However, … One problem is that… |\n| 4. Recommendations | Nên làm gì? | I would recommend + V-ing… It would be a good idea to… |\n\nĐó là lời đáp cho câu hỏi đầu bài: người bận rộn nhìn vào **tiêu đề, con số và phần đề xuất**. Vì vậy báo cáo có tiêu đề riêng cho từng phần, mỗi phần một ý, và phần cuối nói rõ nên làm gì.\n\n**Giọng khách quan:** hạn chế *I think*, không viết tắt (*do not*, không phải *don't*), hay dùng bị động: *Members* **were asked** *about…* Đây là chỗ bạn dùng lại Bài 7.1.\n\n## 2. Từ nối để thêm ý\n\n| Từ nối | Vị trí và cách dùng |\n| :--- | :--- |\n| also | trước động từ chính, sau be: The club **also** offers classes. |\n| as well / too | cuối câu: It has a pool **as well**. |\n| In addition, / Furthermore, | đầu câu, có dấu phẩy: **In addition,** entry is free. |\n| as well as / in addition to | trước danh từ hoặc V-ing: **As well as** running, people enjoy cycling. |\n| not only … but also | nhấn cả hai ý: It is **not only** cheap **but also** safe. |\n\n**Đừng dồn:** hai từ nối cho một ý là thừa. *In addition, it also has a pool as well* nói cùng một điều ba lần.\n\n> [!EXAMPLE] Ví dụ 1: Báo cáo mẫu\n> \"**Sports facilities in Riverside District**\n> **Introduction.** *The aim of this report is to describe sports in the district and to suggest improvements. It is based on a survey of 120 residents in March.*\n> **Current situation.** *The most popular activity is badminton, which is played by almost half of the residents.* **In addition,** *there are two soccer fields and a public pool. The pool* **also** *offers free lessons for children.*\n> **Problems.** *However, both soccer fields are closed after 6 p.m. because there are no lights.* **As well as** *this, a third of the people said that they do not feel safe when they cycle to the pool.*\n> **Recommendations.** *I would recommend* **installing** *lights at one field first and* **measuring** *how many people use it. It would* **also** *be a good idea* **to paint** *a bicycle lane on the road to the pool.\"*\n> **Nhận xét:** khoảng 130 từ. Có nguồn số liệu, bốn phần, mỗi vấn đề có đúng một đề xuất tương ứng. Báo cáo của bạn nên thêm một con số ở phần 2. Quận và số liệu là giả định.\n\n> [!EXAMPLE] Ví dụ 2: Từ câu nói thành câu báo cáo\n> *Loads of kids love swimming.* → *Swimming* **is** *popular* **with** *children.*\n> *I think they should fix the court.* → *I would recommend* **repairing** *the court.*\n> *There aren't enough coaches, and that's bad.* → **One problem is that** *there are not enough coaches.*\n> *We asked 50 people.* → *Fifty people* **were interviewed**.\n> **Quy tắc của recommend:** *recommend + V-ing* hoặc *recommend* **that** *+ chủ ngữ + động từ nguyên mẫu*. Không nói *recommend to repair*.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo VnExpress International (4/10/2026), đoàn Việt Nam kết thúc Đại hội Thể thao châu Á 2026 ở Aichi và Nagoya với **3** huy chương vàng, **3** bạc và **19** đồng, xếp thứ **20** toàn đoàn, trong khi chỉ tiêu tối thiểu là bốn vàng. Hãy viết như trong báo cáo: *Vietnam* **won** *25 medals and* **finished** *20th.* **However,** *the target of four gold medals* **was not reached**. Câu bị động cuối giữ giọng khách quan: nêu sự việc, không đổ lỗi cho ai.\n> Nguồn: [VnExpress International, 4/10/2026 (tiếng Anh)](https://e.vnexpress.net/news/sports/vietnam-finishes-5th-in-southeast-asia-at-2026-asian-games-5128245.html)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Dùng \"isn't it\" cho mọi câu:** *You like tennis, isn't it?* sai, phải là *You like tennis,* **don't you**?\n> **Lẫn mustn't với don't have to:** *You mustn't pay, it's free* sai, phải là *You* **don't have to** *pay*.\n> **Should to, had better to:** không có *to* sau hai mẫu này. *You* **should rest***. You'd better* **rest**.\n> **Win người, beat trận:** *We won them* sai, phải là *We* **beat** *them*.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Thêm câu hỏi đuôi: *You've got a racket, ......? / She didn't come, ......? / They train on Sundays, ......? / I'm in your team, ......?*\n2. Chọn mustn't, don't have to, had to hoặc had better: *You ...... wear a tie, it's informal. / We ...... leave early yesterday. / You ...... touch that, it's hot! / It's late. We ...... call a taxi, or we'll miss the train.*\n3. Nối câu bằng từ trong ngoặc: *The gym has a pool. It has a cafe. (as well as) / Walking is free. It is good for you. (not only … but also)*\n4. Hỏi ít nhất tám người về hoạt động thể thao của họ và viết báo cáo 150 đến 180 từ có bốn phần, bốn tiêu đề và hai đề xuất.\n\n*Đáp án: (1) haven't you, did she, don't they, aren't I. (2) don't have to, had to, mustn't, had better. (3) As well as a pool, the gym has a cafe. Walking is not only free but also good for you. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Question tags](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/question-tags).\n- [British Council LearnEnglish: Modals, permission and obligation](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/modals-permission-obligation).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i02_fc",
      "moduleId": "enh_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 8: Sports and health (10 thẻ)",
      "summary": "Thể thao, câu hỏi đuôi, lời khuyên và báo cáo.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enh_fc02_1",
            "front": "Nơi chơi tennis và cầu lông",
            "back": "a court"
          },
          {
            "id": "enh_fc02_2",
            "front": "Win hay beat: \"We ... the other team.\"",
            "back": "beat"
          },
          {
            "id": "enh_fc02_3",
            "front": "Đuôi của \"She has finished\"",
            "back": "hasn't she?"
          },
          {
            "id": "enh_fc02_4",
            "front": "Đuôi của \"I'm next\"",
            "back": "aren't I?"
          },
          {
            "id": "enh_fc02_5",
            "front": "Câu hỏi đuôi xuống giọng có ý gì?",
            "back": "Người nói gần như chắc, chỉ chờ đồng ý"
          },
          {
            "id": "enh_fc02_6",
            "front": "Cấm: mustn't hay don't have to?",
            "back": "mustn't"
          },
          {
            "id": "enh_fc02_7",
            "front": "Khuyên kèm cảnh báo hậu quả",
            "back": "You'd better (not) + verb"
          },
          {
            "id": "enh_fc02_8",
            "front": "Quá khứ của \"I must go\"",
            "back": "I had to go."
          },
          {
            "id": "enh_fc02_9",
            "front": "Bốn phần của một báo cáo",
            "back": "Mở đầu, hiện trạng, vấn đề, đề xuất"
          },
          {
            "id": "enh_fc02_10",
            "front": "Recommend đi với dạng động từ nào?",
            "back": "recommend + V-ing: I would recommend installing lights."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i02_quiz",
      "moduleId": "enh_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 8: Sports and health (10 câu • 12 phút)",
      "summary": "Kiểm tra câu hỏi đuôi, mức độ khuyên và bắt buộc, nghe số liệu và báo cáo.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enh_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Your brother plays for the city team, ...... ?",
            "options": [
              {
                "id": "a",
                "text": "doesn't he"
              },
              {
                "id": "b",
                "text": "isn't he"
              },
              {
                "id": "c",
                "text": "plays he"
              },
              {
                "id": "d",
                "text": "does he"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Plays là hiện tại đơn khẳng định, đuôi là doesn't he.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "enh_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: They ...... us 3–0 last night.",
            "options": [
              {
                "id": "a",
                "text": "won"
              },
              {
                "id": "b",
                "text": "beat"
              },
              {
                "id": "c",
                "text": "earned"
              },
              {
                "id": "d",
                "text": "scored"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Beat đi với đối thủ, win đi với trận đấu.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "enh_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "\"You don't eat meat, do you?\" Bạn ăn chay. Đáp thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Yes, I don't."
              },
              {
                "id": "b",
                "text": "Yes, I do."
              },
              {
                "id": "c",
                "text": "No, I don't."
              },
              {
                "id": "d",
                "text": "No, I do."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Trả lời theo sự thật: không ăn thịt nên nói No, I don't.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "enh_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: It's a free concert. You ...... buy a ticket.",
            "options": [
              {
                "id": "a",
                "text": "mustn't"
              },
              {
                "id": "b",
                "text": "had better not"
              },
              {
                "id": "c",
                "text": "shouldn't to"
              },
              {
                "id": "d",
                "text": "don't have to"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Không cần thiết chứ không phải bị cấm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "enh_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: The road is icy. You ...... drive slowly, or you'll have an accident.",
            "options": [
              {
                "id": "a",
                "text": "had better to"
              },
              {
                "id": "b",
                "text": "had better"
              },
              {
                "id": "c",
                "text": "ought"
              },
              {
                "id": "d",
                "text": "have better"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Had better + động từ nguyên mẫu, dùng khi có hậu quả xấu.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "enh_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "I would recommend opening a new court."
              },
              {
                "id": "b",
                "text": "I would recommend to open a new court."
              },
              {
                "id": "c",
                "text": "I would recommend open a new court."
              },
              {
                "id": "d",
                "text": "I would recommend you opening a new court to."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Recommend + V-ing.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "enh_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Trong bài nói có câu \"One in four members is over sixty.\" Nghĩa là bao nhiêu phần trăm?",
            "options": [
              {
                "id": "a",
                "text": "4%"
              },
              {
                "id": "b",
                "text": "14%"
              },
              {
                "id": "c",
                "text": "40%"
              },
              {
                "id": "d",
                "text": "25%"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Một trên bốn là 25%.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "enh_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào hợp nhất với phần Introduction của báo cáo?",
            "options": [
              {
                "id": "a",
                "text": "I'm so happy to tell you about our pool!"
              },
              {
                "id": "b",
                "text": "We should definitely build a bigger pool."
              },
              {
                "id": "c",
                "text": "The aim of this report is to describe the use of the pool."
              },
              {
                "id": "d",
                "text": "Pools are great, aren't they?"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mở đầu nêu mục đích, giọng khách quan.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "enh_q02_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Of the 80 people in our running club, half joined to lose weight, and a quarter joined to meet people. The rest wanted to train for a race.\" Bao nhiêu người tập để thi chạy?",
            "options": [
              {
                "id": "a",
                "text": "20"
              },
              {
                "id": "b",
                "text": "40"
              },
              {
                "id": "c",
                "text": "25"
              },
              {
                "id": "d",
                "text": "60"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "80 - 40 - 20 = 20 người.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "enh_q02_10",
            "type": "SINGLE_CHOICE",
            "content": "Bạn cùng phòng đau gối mà vẫn định chạy marathon ngày mai. Bạn muốn cảnh báo thân thiện nhưng rõ. Câu nào hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "You don't have to run fast."
              },
              {
                "id": "b",
                "text": "You'd better not run tomorrow, or you might get badly injured."
              },
              {
                "id": "c",
                "text": "You could run it, couldn't you?"
              },
              {
                "id": "d",
                "text": "The aim of my report is your knee."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Had better not kèm hậu quả là lời cảnh báo rõ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 8"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i03_like",
      "moduleId": "enh_m03",
      "itemType": "ARTICLE",
      "title": "Bài 9.1: \"What's the soup like?\" và \"Do you like the soup?\": một chữ like, năm việc",
      "summary": "Từ vựng nấu ăn, năm cách dùng like, phân biệt like với as, tả món ăn cho người chưa từng ăn.",
      "externalUrl": "https://www.youtube.com/watch?v=ap6rxgtkAd0",
      "contentText": "> Câu hỏi của bài: **khách hỏi \"What's your mother like?\" và bạn đáp \"She likes noodles.\" Khách cười. Vì sao?**\n\nHọc xong bài này, bạn tả một món ăn, một người và một nơi bằng các mẫu câu có like mà không nhầm nghĩa *(CLO1, CLO3)*.\n\n*Dùng cùng giáo trình, bài 9A, trang 76 và 77.*\n\n## 1. Nấu ăn: động từ và mùi vị\n\n| Động từ | Nghĩa |\n| :--- | :--- |\n| chop / slice | băm, cắt khúc / thái lát |\n| boil / steam | luộc / hấp |\n| fry / stir-fry | chiên / xào |\n| bake / roast | nướng bánh / quay |\n| grill | nướng vỉ |\n| mix / stir | trộn / khuấy |\n\n**Mùi vị và kết cấu:** *sweet, sour, bitter, salty, spicy* (ngọt, chua, đắng, mặn, cay); *crunchy, crispy, creamy, tender, chewy* (giòn cứng, giòn tan, béo mịn, mềm, dai).\n\n## 2. Năm việc của like\n\n| Mẫu | Hỏi về | Hỏi và đáp |\n| :--- | :--- | :--- |\n| 1. do you like | sở thích | **Do** you **like** garlic? Yes, I love it. |\n| 2. would you like | mời, muốn lúc này | **Would** you **like** some tea? Yes, please. |\n| 3. what is … like | tính chất, tính cách | What**'s** the food **like**? It's fresh and spicy. |\n| 4. look, taste, smell, sound like | giống cái gì | It **tastes like** chicken. |\n| 5. like + danh từ | ví dụ | I love herbs, **like** mint and basil. |\n\nĐó là lời đáp cho câu hỏi đầu bài: khách hỏi mẫu **3**, tức là mẹ bạn là người thế nào. Câu đáp đúng là *She's warm and very funny*. Trong mẫu này *like* không phải động từ *thích*, và câu đáp **không có** chữ like.\n\n**Look hay look like?** *Look* + tính từ: *It* **looks** *delicious*. *Look like* + danh từ: *It* **looks like** *a cake*. Quy tắc này đúng cho cả *taste, smell, sound, feel*.\n\n**Like và as:** *She cooks* **like** *a chef* (giống đầu bếp, nhưng không phải). *She works* **as** *a chef* (đúng là đầu bếp).\n\n> [!EXAMPLE] Ví dụ 1: Tả bánh xèo cho người chưa từng ăn\n> **Emily:** What's that? It **smells** wonderful.\n> **Tuan:** It's called *banh xeo*. **Would you like** to try some?\n> **Emily:** Yes, please! **What's it like?** Is it spicy?\n> **Tuan:** Not at all. It **looks like** an omelet, but there are no eggs in it. It's made with rice flour, and it's **crispy** outside and soft inside.\n> **Emily:** Mmm. It **tastes like** coconut!\n> **Tuan:** That's right, there's coconut milk in it. You wrap it in leaves, **like** lettuce and mustard greens. **Do you like** fish sauce?\n> **Emily:** I'm not sure. **What does it taste like?**\n> **Tuan:** Salty, a little sweet, and… well, just try it!\n> **Phân tích:** đủ cả năm mẫu trong một cuộc trò chuyện. Khi tả món lạ, hãy so với món người nghe đã biết (*omelet*) rồi nói điểm khác.\n\n> [!EXAMPLE] Ví dụ 2: Công thức ba câu để tả một món\n> **(1) Loại món:** *It's a kind of soup,* **like** *a clear stew.*\n> **(2) Làm thế nào:** *The beef* **is sliced** *very thin, and the bones* **are boiled** *for hours.*\n> **(3) Cảm giác:** *It* **smells** *of star anise, and the noodles are soft but a little* **chewy**.\n> **Luyện:** chọn một món quê bạn, nói ba câu trong 30 giây. Người nghe đoán tên món.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i03_chocolate",
      "moduleId": "enh_m03",
      "itemType": "ARTICLE",
      "title": "Bài 9.2: Sô-cô-la có tốt cho sức khỏe không? Đọc kỹ từng chi tiết, và chọn V-ing hay to-verb",
      "summary": "Đọc chi tiết, one và ones, V-ing sau giới từ và làm chủ ngữ, to-verb chỉ mục đích, từ vựng đi ăn ngoài.",
      "externalUrl": "https://www.youtube.com/watch?v=h-nI0d94WjM",
      "contentText": "> Câu hỏi của bài: **một bài báo viết \"People who ate dark chocolate had lower blood pressure.\" Điều đó có nghĩa sô-cô-la làm hạ huyết áp không?**\n\nHọc xong bài này, bạn đọc chính xác một bài về thực phẩm, không suy ra quá điều bài viết nói, và dùng đúng V-ing hoặc to-verb *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 9B và 9C, trang 78 đến 81.*\n\n## 1. Đọc chi tiết\n\n1. **Gạch chân từ khóa trong câu hỏi,** rồi tìm **từ cùng nghĩa** trong bài, vì bài hiếm khi lặp nguyên từ.\n2. **Đọc cả câu có đáp án,** kể cả các từ nhỏ: *some, may, only, not all, up to*.\n3. **Tách ba loại:** bài **nói đúng thế**, bài **nói ngược lại**, bài **không nói tới**.\n\n**One và ones thay cho danh từ vừa nhắc:** *I'd like a coffee. A small* **one***, please.* *These cups are dirty. Are there any clean* **ones**? Gặp *one* hay *ones* trong bài đọc, hãy tìm danh từ đếm được ở phía trước.\n\n> [!EXAMPLE] Ví dụ 1: Bài đọc: thanh sô-cô-la và câu chuyện sức khỏe\n> *\"Can chocolate be good for you? Cocoa beans contain natural chemicals called flavanols, and* **some** *studies suggest that they* **may** *help blood to move more easily. But before you run to the store, read the label.*\n> *Most chocolate bars contain more sugar than cocoa. Dark* **ones** *usually have more cocoa than milk* **ones***, but they are also high in fat. In addition, a lot of the flavanols are lost when the beans are roasted.*\n> *There is another problem. In many studies, people are only asked what they eat. Perhaps people who choose dark chocolate also exercise more.* **This** *makes it hard to know what the real cause is.*\n> *So enjoy a small piece because you like it, not because it is medicine.\"*\n> **Hỏi và đáp:** (a) *Dark chocolate always lowers blood pressure.* Bài **không nói thế**: chỉ có *some* và *may*. (b) *Roasting reduces flavanols.* **Đúng**. (c) *Ones* thay cho *chocolate bars*. Bài do ban biên tập soạn để luyện đọc, không phải lời khuyên y khoa.\n\nĐó là lời đáp cho câu hỏi đầu bài: **chưa chắc**. Hai việc đi cùng nhau không có nghĩa việc này gây ra việc kia. Người ăn sô-cô-la đen có thể còn tập thể dục nhiều hơn.\n\n## 2. V-ing hay to-verb?\n\nỞ cấp độ 4 bạn đã học động từ theo sau động từ (*enjoy cooking, decide to cook*). Điểm mới là các vị trí khác trong câu:\n\n| Dùng V-ing | Dùng to-verb |\n| :--- | :--- |\n| làm chủ ngữ: **Cooking** for ten people is hard. | chỉ mục đích: I went out **to buy** eggs. |\n| sau giới từ: He left **without paying**. | sau tính từ: It's **easy to burn** garlic. |\n| sau một số động từ: avoid, suggest, mind, finish | sau một số động từ: agree, offer, hope, refuse |\n| sau cụm cố định: It's worth **trying**. | sau từ hỏi: I don't know **what to order**. |\n\n**For hay to?** Mục đích của một **người** dùng to-verb: *I use this knife* **to cut** *bread*. Công dụng của một **vật** dùng for + V-ing: *This knife is* **for cutting** *bread*. Đừng ghép *for to cut*.\n\n**Đi ăn ngoài:** *book a table* (đặt bàn), *starter, main course, dessert* (khai vị, món chính, tráng miệng), *order* (gọi món), *the check* (hóa đơn), *leave a tip* (để tiền thưởng), *split the bill* (chia tiền), *takeout* (mang về).\n\n> [!EXAMPLE] Ví dụ 2: Nhà hàng trong bóng tối\n> *\"Last month my cousin suggested* **trying** *a restaurant where you eat in total darkness. I agreed* **to go***, but I was nervous about* **spilling** *soup on my shirt.* **Finding** *my mouth with a fork was the hardest part! It was impossible* **to see** *the food, so we had to guess. I was sure that the main course was fish. It was tofu.*\n> *We stayed for two hours* **to finish** *all five dishes. After* **paying** *the check, we asked the waiter why he was so good at* **moving** *in the dark. 'I'm blind,' he said. 'For me, it's always like this.' It was worth* **going** *just* **to hear** *that.\"*\n> **Phân tích:** sáu chỗ V-ing (sau *suggest, about, after, at, worth* và làm chủ ngữ một lần, *Finding*) và bốn chỗ to-verb (*agreed to, impossible to* và hai lần chỉ mục đích). Hãy tô màu từng loại rồi giải thích vì sao.",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i03_suggest",
      "moduleId": "enh_m03",
      "itemType": "ARTICLE",
      "title": "Bài 9.3: Sáu người, sáu ý: chốt chỗ ăn mà không ai dỗi",
      "summary": "Đưa đề xuất, đáp lại, tìm điểm chung và chốt quyết định nhóm.",
      "externalUrl": "https://www.youtube.com/watch?v=slQEzUD8HHM",
      "contentText": "> Câu hỏi của bài: **cả nhóm bàn chỗ ăn suốt hai mươi phút, ai cũng nói \"It's up to you.\" Kết quả là gì, và một câu nào có thể gỡ rối?**\n\nHọc xong bài này, bạn đề xuất, từ chối khéo một đề xuất và dẫn cả nhóm đến một quyết định rõ ràng *(CLO2, CLO3, CLO4, CLO5)*.\n\n*Dùng cùng giáo trình, bài 9D, trang 82 và 83.*\n\n## 1. Mẫu câu đề xuất và dạng động từ\n\n| Mẫu | Động từ sau đó | Ví dụ |\n| :--- | :--- | :--- |\n| Why don't we…? | nguyên mẫu | Why don't we **try** the curry? |\n| How about / What about…? | V-ing hoặc danh từ | How about **sharing** two pizzas? |\n| Let's… | nguyên mẫu | Let's **sit** outside. |\n| We could… | nguyên mẫu | We could **order** takeout. |\n| Shall we…? | nguyên mẫu | Shall we **ask** for the check? |\n| I suggest… | V-ing | I suggest **booking** a table. |\n\n## 2. Đáp lại\n\n- **Đồng ý:** *That's a great idea. / Sounds good to me. / I'm happy with that.*\n- **Lưỡng lự:** *I don't mind. / I'm not sure about that. / Maybe, but isn't it a bit expensive?*\n- **Từ chối khéo = lý do + đề xuất khác:** *I'd rather not, because I can't eat seafood.* **How about** *the noodle place?*\n\n## 3. Bốn bước để cả nhóm chốt được\n\n1. **Hỏi điều kiện trước, hỏi ý thích sau:** *Is there anything that you can't eat? What's our budget?*\n2. **Rút còn hai lựa chọn:** *So it's between the curry house and the pizza place.*\n3. **Mời người im lặng nói:** *Nam, you haven't said anything yet. What do you think?*\n4. **Chốt thành lời:** *So we've decided on the curry house at seven. Is everyone OK with that?*\n\nĐó là lời đáp cho câu hỏi đầu bài: ai cũng lịch sự nên **không ai quyết**, và thường phải ăn ở chỗ gần nhất. Câu gỡ rối là câu **đưa hai lựa chọn cụ thể**: *Shall we get noodles or pizza?* Chọn một trong hai dễ hơn nhiều so với nghĩ ra từ con số không.\n\n> [!EXAMPLE] Ví dụ 1: Bữa tối cho sáu người\n> **Rosa:** OK, everyone. **Before we choose, is there anything you can't eat?**\n> **Jin:** I don't eat meat.\n> **Nam:** I'm fine with everything, but I'd like to spend less than ten dollars.\n> **Rosa:** Thanks. **Why don't we try** the new grill house?\n> **Jin:** **I'm not sure about that.** It's mostly meat. **How about going** to the Indian place? They have lots of vegetable curries.\n> **Mia:** **Sounds good, but** isn't it always full on Fridays?\n> **Jin:** True. We **could book** a table now.\n> **Rosa:** **So it's between** the Indian place and the noodle bar. Nam, **what do you think?**\n> **Nam:** The Indian place has a set menu for eight dollars, so **I'm happy with that**.\n> **Rosa:** Great. **So we've decided on** the Indian place at seven. I'll book it.\n> **Phân tích:** Rosa không áp ý mình. Cô hỏi điều kiện, rút còn hai lựa chọn, hỏi người ít nói rồi chốt. Jin từ chối nhưng đưa ngay một lý do và một lựa chọn khác.\n\n> [!EXAMPLE] Ví dụ 2: Cùng một cách, áp dụng cho nhóm dự án\n> *\"We need a place for our trial morning.* **How about using** *the salt field, or* **shall we stay** *at the market? …* **I suggest visiting** *both on Saturday* **before deciding**. … **So we've agreed to** *meet at the field at six. Linh will call the owner.\"*\n> **Mẹo:** một quyết định nhóm chỉ xong khi có đủ ba điều: **việc gì, ai làm, khi nào**.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo VietNamNet (9/2/2026), Tổ chức Ca cao Quốc tế (ICCO) đã công nhận Việt Nam là nước sản xuất **ca cao hương vị hảo hạng** (*fine flavour cocoa*), nước thứ hai ở châu Á có danh hiệu này. Loại ca cao đó chỉ chiếm khoảng 10 đến 15% sản lượng thế giới, và Đắk Lắk là vùng trồng lớn nhất nước. Một giám đốc doanh nghiệp nói rằng một thanh sô-cô-la mang lại giá trị gấp nhiều lần việc xuất khẩu hạt. Hãy thử nói: *Vietnam* **is known for growing** *high-quality cocoa.* **Making** *chocolate here is more profitable than* **exporting** *the beans.*\n> Nguồn: [VietNamNet, 9/2/2026 (tiếng Anh)](https://vietnamnet.vn/en/vietnam-looks-to-shape-quality-cocoa-brand-on-global-map-2489145.html)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Lẫn How với What … like:** *How is the food like?* sai, phải là **What** *is the food* **like**? hoặc **How** *is the food?*\n> **Look like + tính từ:** *It looks like delicious* sai, phải là *It* **looks delicious**.\n> **For + động từ nguyên mẫu:** *I went there for buy bread* sai, phải là *I went there* **to buy** *bread*.\n> **Suggest to do:** *I suggest to go early* sai, phải là *I suggest* **going** *early*.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Đặt câu hỏi cho câu trả lời: *It's salty and a little sour. (soup) / Yes, please. A small one. (coffee) / She's shy but very kind. (your sister)*\n2. V-ing hay to-verb? *...... (eat) late isn't good for you. / I called the restaurant ...... (book) a table. / They left without ...... (order). / It was hard ...... (choose).*\n3. Sửa lỗi: *How about to share a dessert? / This spoon is for eat soup. / It smells like good.*\n4. Nhóm bốn người, sáu phút: chọn một chỗ ăn cho cả nhóm. Mỗi người nhận một điều kiện bí mật (ăn chay, dưới ba đô la, phải về trước 7 giờ, không ăn cay). Kết thúc bằng một câu chốt đủ việc gì, ai, khi nào.\n\n*Đáp án: (1) What's the soup like? Would you like a coffee? What's your sister like? (2) Eating, to book, ordering, to choose. (3) How about sharing, for eating, It smells good. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Using \"as\" and \"like\"](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2-grammar/using-as-like).\n- [British Council LearnEnglish: Persuading someone to do something](https://learnenglish.britishcouncil.org/free-resources/speaking/b2/persuading-someone-do-something).",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i03_fc",
      "moduleId": "enh_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 9: Food (10 thẻ)",
      "summary": "Nấu ăn, các cách dùng like, V-ing và to-verb, đề xuất.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enh_fc03_1",
            "front": "Hỏi về tính cách của bạn cùng phòng",
            "back": "What's your roommate like?"
          },
          {
            "id": "enh_fc03_2",
            "front": "Look hay look like: \"It ... a pancake.\"",
            "back": "looks like"
          },
          {
            "id": "enh_fc03_3",
            "front": "She works as a chef và She cooks like a chef khác nhau thế nào?",
            "back": "As: đúng là nghề của cô ấy. Like: chỉ giống thôi."
          },
          {
            "id": "enh_fc03_4",
            "front": "Nấu bằng hơi nước",
            "back": "steam"
          },
          {
            "id": "enh_fc03_5",
            "front": "Dai, phải nhai lâu",
            "back": "chewy"
          },
          {
            "id": "enh_fc03_6",
            "front": "Thay danh từ: \"These plates are dirty. Are there any clean ...?\"",
            "back": "ones"
          },
          {
            "id": "enh_fc03_7",
            "front": "Sau giới từ dùng dạng động từ nào?",
            "back": "V-ing: without paying, good at cooking"
          },
          {
            "id": "enh_fc03_8",
            "front": "Nói mục đích: \"I went out ... milk.\" (buy)",
            "back": "to buy"
          },
          {
            "id": "enh_fc03_9",
            "front": "Động từ sau How about và sau Why don't we",
            "back": "How about going ...? / Why don't we go ...?"
          },
          {
            "id": "enh_fc03_10",
            "front": "Từ chối khéo một đề xuất gồm hai phần nào?",
            "back": "Lý do + đề xuất khác"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i03_quiz",
      "moduleId": "enh_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 9: Food (10 câu • 12 phút)",
      "summary": "Kiểm tra like, V-ing và to-verb, đọc chi tiết và đề xuất trong nhóm.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enh_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: \"...... ?\" \"It's small and noisy, but the food is amazing.\"",
            "options": [
              {
                "id": "a",
                "text": "Do you like the restaurant"
              },
              {
                "id": "b",
                "text": "How is the restaurant like"
              },
              {
                "id": "c",
                "text": "What's the restaurant like"
              },
              {
                "id": "d",
                "text": "What does the restaurant like"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Câu đáp là lời mô tả nên hỏi What's … like?",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "enh_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Mmm! Your bread ...... wonderful.",
            "options": [
              {
                "id": "a",
                "text": "smells"
              },
              {
                "id": "b",
                "text": "smells like"
              },
              {
                "id": "c",
                "text": "is smelling like"
              },
              {
                "id": "d",
                "text": "smells as"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Wonderful là tính từ nên không có like.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "enh_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Thank you for ...... dinner last night.",
            "options": [
              {
                "id": "a",
                "text": "cook"
              },
              {
                "id": "b",
                "text": "cooking"
              },
              {
                "id": "c",
                "text": "to cook"
              },
              {
                "id": "d",
                "text": "cooked"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Sau giới từ for dùng V-ing.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "enh_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "I bought a pan for making pancakes tomorrow I need."
              },
              {
                "id": "b",
                "text": "I bought a pan for make pancakes."
              },
              {
                "id": "c",
                "text": "I bought a pan for to make pancakes."
              },
              {
                "id": "d",
                "text": "I bought a pan to make pancakes."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mục đích của người: to + động từ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "enh_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Bạn cắt cà rốt thành những miếng mỏng dẹt. Động từ nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "boil"
              },
              {
                "id": "b",
                "text": "stir"
              },
              {
                "id": "c",
                "text": "roast"
              },
              {
                "id": "d",
                "text": "slice"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Slice là thái lát mỏng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "enh_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I suggest ...... the fish. It's really fresh.",
            "options": [
              {
                "id": "a",
                "text": "to try"
              },
              {
                "id": "b",
                "text": "try to"
              },
              {
                "id": "c",
                "text": "trying"
              },
              {
                "id": "d",
                "text": "tried"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Suggest + V-ing.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "enh_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Some researchers believe that green tea may help you to sleep, but more studies are needed.\" Câu nào đúng với bài?",
            "options": [
              {
                "id": "a",
                "text": "It isn't certain yet that green tea helps you to sleep."
              },
              {
                "id": "b",
                "text": "Green tea always helps you to sleep."
              },
              {
                "id": "c",
                "text": "Researchers have proved that green tea is bad for sleep."
              },
              {
                "id": "d",
                "text": "Nobody has studied green tea."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Some, may và more studies are needed đều cho thấy chưa chắc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "enh_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn không ăn được hải sản, cả nhóm đề xuất quán lẩu hải sản. Câu đáp nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "No. Bad idea."
              },
              {
                "id": "b",
                "text": "I'd rather not, because I can't eat seafood. How about the noodle bar?"
              },
              {
                "id": "c",
                "text": "It's up to you."
              },
              {
                "id": "d",
                "text": "Seafood is disgusting, isn't it?"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Có lý do và có đề xuất khác.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "enh_q03_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Our lunch menu is 9 dollars and includes a main course and a drink. Desserts are 3 dollars extra. Students get 2 dollars off the lunch menu, but not on Fridays.\" Một sinh viên ăn trưa thứ Sáu, có tráng miệng, trả bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "7 dollars"
              },
              {
                "id": "b",
                "text": "9 dollars"
              },
              {
                "id": "c",
                "text": "12 dollars"
              },
              {
                "id": "d",
                "text": "10 dollars"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thứ Sáu không giảm giá: 9 + 3 = 12 đô la.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "enh_q03_10",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bạn đã bàn mười lăm phút, còn hai lựa chọn và Mai chưa nói gì. Câu nào giúp nhóm nhất?",
            "options": [
              {
                "id": "a",
                "text": "Let's talk about something else."
              },
              {
                "id": "b",
                "text": "I don't mind. You choose."
              },
              {
                "id": "c",
                "text": "Why doesn't Mai ever say anything?"
              },
              {
                "id": "d",
                "text": "So it's the curry house or pizza. Mai, which one would you prefer?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nêu lại hai lựa chọn và mời người im lặng nói.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 9"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i03_midterm",
      "moduleId": "enh_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Bài luyện giữa kỳ: Unit 7 đến Unit 9 (16 câu • 16 phút)",
      "summary": "Làm trước bài kiểm tra giữa kỳ ở tuần 3, chiếm 20% điểm học phần.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 16,
        "questions": [
          {
            "id": "enh_qm_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: The tickets ...... online since Monday.",
            "options": [
              {
                "id": "a",
                "text": "have been sold"
              },
              {
                "id": "b",
                "text": "are sold"
              },
              {
                "id": "c",
                "text": "were selling"
              },
              {
                "id": "d",
                "text": "have sold"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vé được bán, và since Monday cần hiện tại hoàn thành: have been sold.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enh_qm_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: The film was directed ...... a 22-year-old student.",
            "options": [
              {
                "id": "a",
                "text": "from"
              },
              {
                "id": "b",
                "text": "by"
              },
              {
                "id": "c",
                "text": "with"
              },
              {
                "id": "d",
                "text": "of"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Người thực hiện trong câu bị động đi sau by.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enh_qm_3",
            "type": "SINGLE_CHOICE",
            "content": "Hôm qua cửa kẹt, nhưng cuối cùng bạn mở được. Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "I could open the window in the end."
              },
              {
                "id": "b",
                "text": "I can open the window in the end."
              },
              {
                "id": "c",
                "text": "I was able to open the window in the end."
              },
              {
                "id": "d",
                "text": "I was able open the window in the end."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Một lần thành công trong quá khứ: was able to, không dùng could.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enh_qm_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "Could you tell me where is the entrance?"
              },
              {
                "id": "b",
                "text": "Could you tell me where does the entrance?"
              },
              {
                "id": "c",
                "text": "Could you say me where the entrance is?"
              },
              {
                "id": "d",
                "text": "Could you tell me where the entrance is?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Câu hỏi gián tiếp giữ trật tự câu kể: where the entrance is.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enh_qm_5",
            "type": "SINGLE_CHOICE",
            "content": "Người đóng thay các cảnh nguy hiểm là ai?",
            "options": [
              {
                "id": "a",
                "text": "a director"
              },
              {
                "id": "b",
                "text": "a stunt performer"
              },
              {
                "id": "c",
                "text": "a critic"
              },
              {
                "id": "d",
                "text": "an audience"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Stunt performer là diễn viên đóng thế.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enh_qm_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: You've met my sister, ...... ?",
            "options": [
              {
                "id": "a",
                "text": "haven't you"
              },
              {
                "id": "b",
                "text": "didn't you"
              },
              {
                "id": "c",
                "text": "have you"
              },
              {
                "id": "d",
                "text": "don't you"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Câu có have, khẳng định, nên đuôi là haven't you.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enh_qm_7",
            "type": "SINGLE_CHOICE",
            "content": "Biển báo ghi \"No food in the gym.\" Câu nào đúng nghĩa?",
            "options": [
              {
                "id": "a",
                "text": "You don't have to eat in the gym."
              },
              {
                "id": "b",
                "text": "You should eat in the gym."
              },
              {
                "id": "c",
                "text": "You had better eat in the gym."
              },
              {
                "id": "d",
                "text": "You mustn't eat in the gym."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mustn't là bị cấm; don't have to chỉ là không cần.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enh_qm_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nghe: \"Our club had 50 members in January. Now we have twice as many.\" Bây giờ câu lạc bộ có bao nhiêu người?",
            "options": [
              {
                "id": "a",
                "text": "52"
              },
              {
                "id": "b",
                "text": "75"
              },
              {
                "id": "c",
                "text": "100"
              },
              {
                "id": "d",
                "text": "150"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Twice as many là gấp đôi: 100.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enh_qm_9",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào hợp với phần kiến nghị của báo cáo?",
            "options": [
              {
                "id": "a",
                "text": "I would recommend opening the pool earlier."
              },
              {
                "id": "b",
                "text": "The aim of this report is to describe local sports."
              },
              {
                "id": "c",
                "text": "Fifty people answered our questions."
              },
              {
                "id": "d",
                "text": "Hi everyone, hope you're well!"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Would recommend + V-ing là cách kiến nghị lịch sự.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enh_qm_10",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: What ...... your new neighbors like? Are they friendly?",
            "options": [
              {
                "id": "a",
                "text": "do"
              },
              {
                "id": "b",
                "text": "are"
              },
              {
                "id": "c",
                "text": "does"
              },
              {
                "id": "d",
                "text": "is"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hỏi về đặc điểm: What are they like?",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enh_qm_11",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I stopped ...... coffee two years ago, and I sleep much better.",
            "options": [
              {
                "id": "a",
                "text": "to drink"
              },
              {
                "id": "b",
                "text": "drink"
              },
              {
                "id": "c",
                "text": "drinking"
              },
              {
                "id": "d",
                "text": "drank"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Bỏ hẳn một thói quen: stop + V-ing.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enh_qm_12",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "Why don't we going to the Thai place?"
              },
              {
                "id": "b",
                "text": "Let's to go to the Thai place."
              },
              {
                "id": "c",
                "text": "How about go to the Thai place?"
              },
              {
                "id": "d",
                "text": "How about going to the Thai place?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "How about + V-ing; Why don't we và Let's + nguyên mẫu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enh_qm_13",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Dark chocolate contains less sugar than milk chocolate. That doesn't mean that you can eat as much as you like: it's still high in fat.\" Ý chính của đoạn là gì?",
            "options": [
              {
                "id": "a",
                "text": "Dark chocolate has no sugar."
              },
              {
                "id": "b",
                "text": "Dark chocolate has less sugar, but you shouldn't eat too much of it."
              },
              {
                "id": "c",
                "text": "Milk chocolate is healthier."
              },
              {
                "id": "d",
                "text": "People should never eat chocolate."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đoạn văn nêu một điểm tốt rồi thêm giới hạn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enh_qm_14",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm chọn quán, bạn muốn từ chối nhẹ nhàng rồi đưa ý khác. Câu nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "I'm not sure about that one. It's a bit expensive. What about the market?"
              },
              {
                "id": "b",
                "text": "That's a terrible idea."
              },
              {
                "id": "c",
                "text": "No. Next!"
              },
              {
                "id": "d",
                "text": "I don't care."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nói lý do ngắn rồi đề xuất thay thế.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enh_qm_15",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"The gym is open from 6 a.m. to 10 p.m. on weekdays and from 8 a.m. to 6 p.m. on weekends. The pool closes one hour before the gym.\" Chủ nhật hồ bơi đóng cửa lúc mấy giờ?",
            "options": [
              {
                "id": "a",
                "text": "6 p.m."
              },
              {
                "id": "b",
                "text": "9 p.m."
              },
              {
                "id": "c",
                "text": "10 p.m."
              },
              {
                "id": "d",
                "text": "5 p.m."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chủ nhật phòng tập đóng lúc 18 giờ, hồ bơi đóng sớm hơn một tiếng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enh_qm_16",
            "type": "SINGLE_CHOICE",
            "content": "Một du khách hỏi đường đến nhà hát, nhưng bạn không biết. Câu đáp nào giúp được họ nhất?",
            "options": [
              {
                "id": "a",
                "text": "It's somewhere over there, I think."
              },
              {
                "id": "b",
                "text": "I don't know."
              },
              {
                "id": "c",
                "text": "I'm afraid I'm not sure where it is, but the people at the hotel over there might know."
              },
              {
                "id": "d",
                "text": "Why do you want to go there?"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nói thật là mình không chắc, rồi chỉ nơi có thể giúp.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          }
        ]
      },
      "estimatedMinutes": 16,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i04_crime",
      "moduleId": "enh_m04",
      "itemType": "ARTICLE",
      "title": "Bài 10.1: Nhân chứng nói gì? Tường thuật câu hỏi, mệnh lệnh và lời hứa",
      "summary": "Từ vựng tội phạm, tường thuật câu hỏi với if và từ hỏi, told … to, các động từ tường thuật.",
      "externalUrl": "https://www.youtube.com/watch?v=fyZfQd0s52Y",
      "contentText": "> Câu hỏi của bài: **cảnh sát hỏi Hung \"Where were you last night?\" Hung kể lại với vợ \"He asked me where was I last night.\" Câu kể có hai chỗ cần sửa. Đó là gì?**\n\nHọc xong bài này, bạn kể lại một sự việc có nhiều người nói: họ hỏi gì, ra lệnh gì, hứa gì, chối gì *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 10A, trang 84 và 85.*\n\n## 1. Từ vựng về tội phạm\n\n| Tội | Người phạm | Động từ và nghĩa |\n| :--- | :--- | :--- |\n| theft | a thief | steal: lấy trộm **đồ vật** |\n| robbery | a robber | rob: cướp **người, ngân hàng** |\n| burglary | a burglar | break into: đột nhập **nhà** |\n| shoplifting | a shoplifter | trộm trong cửa hàng |\n| fraud, a scam | a scammer | trick: lừa lấy tiền |\n\n**Bẫy thường gặp:** *steal* **something** *from someone*, còn *rob* **someone** *of something*. *They* **stole my phone***. They* **robbed me**. Không nói *They stole me*.\n\n**Người trong vụ việc:** *a victim* (nạn nhân), *a witness* (nhân chứng), *a suspect* (nghi phạm). Động từ: *arrest* (bắt giữ), *admit* (thú nhận), *deny* (chối), *prove* (chứng minh).\n\n## 2. Tường thuật câu hỏi và mệnh lệnh\n\nỞ cấp độ 4 bạn đã tường thuật câu kể: *He said that he was tired*. Bây giờ thêm hai loại:\n\n| Loại | Câu gốc | Tường thuật |\n| :--- | :--- | :--- |\n| có từ hỏi | \"What **did you see**?\" | She asked me what I **had seen**. |\n| có hoặc không | \"**Are you** hurt?\" | He asked **if** I **was** hurt. |\n| mệnh lệnh | \"**Stay** there!\" | They **told** us **to stay** there. |\n| cấm | \"**Don't touch** it!\" | He **told** me **not to touch** it. |\n| nhờ | \"**Could you** wait?\" | She **asked** us **to wait**. |\n\nĐó là lời đáp cho câu hỏi đầu bài: (1) trật tự phải là **chủ ngữ + động từ**, giống câu hỏi gián tiếp ở Bài 7.3; (2) thời điểm nên lùi một bậc: *He asked me* **where I had been the night before**. Khi nói chuyện hằng ngày, *where I was last night* vẫn chấp nhận được nếu đêm đó vẫn là *đêm qua*.\n\n**Động từ tường thuật nói luôn thái độ:** *He* **admitted** *taking the money. She* **denied** *being there. They* **promised to** *pay it back. He* **refused to** *answer. She* **warned** *us* **not to** *open the door.*\n\n> [!EXAMPLE] Ví dụ 1: Chiếc xe đạp biến mất\n> *\"On Tuesday someone* **stole** *my bicycle from outside the library. I went to the police station, and an officer* **asked me what color it was** *and* **whether I had locked** *it. I* **admitted** *that I hadn't.*\n> *Then a boy came in with my bicycle! The officer* **asked him where he had found it***. He* **said** *that an old man* **had told him to take** *it to the police. He* **denied** *stealing it. The officer* **told him to sit** *down and* **asked me if I believed** *him.*\n> *I looked at the bicycle. There was a note on it: 'You forgot to lock me. Don't do it again.' It was my grandfather's handwriting.\"*\n> **Phân tích:** bốn câu hỏi tường thuật đều có chủ ngữ trước động từ. Câu lệnh dùng *told him to*. *Admitted* và *denied* cho biết thái độ mà không cần thêm tính từ. Chuyện là hư cấu.\n\n> [!EXAMPLE] Ví dụ 2: Kể lại một cuộc gọi lừa đảo\n> **Cuộc gọi:** *\"I'm calling from your bank. Is this your account? Don't hang up! Tell me the code that we sent you.\"*\n> **Kể lại:** *A man called and* **said that he was** *from my bank. He* **asked if it was** *my account. Then he* **told me not to hang up** *and* **to tell him** *the code. I* **refused to** *do it, and I called the real bank. They* **warned me never to** *share a code with anyone.*\n> **Mẹo:** khi báo một vụ lừa đảo, hãy ghi lại ngay **ai nói gì, lúc nào**. Câu tường thuật chính xác giúp ngân hàng xử lý nhanh.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i04_emergency",
      "moduleId": "enh_m04",
      "itemType": "ARTICLE",
      "title": "Bài 10.2: Nhặt được ví đầy tiền, bạn sẽ làm gì? Nghe chi tiết và câu điều kiện loại 2",
      "summary": "Nghe âm cuối /t/ và /d/, báo khẩn cấp, would, could, might, danh từ từ động từ.",
      "externalUrl": "https://www.youtube.com/watch?v=uwkw_5D9jvg",
      "contentText": "> Câu hỏi của bài: **\"If I find a wallet, I'll take it to the police\" và \"If I found a wallet, I'd take it to the police\": người nói câu nào nghĩ rằng chuyện đó khó xảy ra hơn?**\n\nHọc xong bài này, bạn nghe rõ chi tiết khi người ta nói nhanh, gọi báo khẩn cấp và bàn về một tình huống khó xử *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 10B và 10C, trang 86 đến 89.*\n\n## 1. Nghe chi tiết: âm cuối hay biến mất\n\n- Âm **/t/** và **/d/** ở cuối thường yếu đi trước phụ âm: *las(t) night, ol(d) man, walke(d) past*. Đừng chờ nghe rõ, hãy dựa vào **từ chỉ thời gian**.\n- *I'***d** *call* và *I call* chỉ khác một âm rất nhỏ. Nghe thấy *if* đi với **quá khứ** thì vế kia gần như chắc chắn có *would*.\n- Ở lần nghe thứ hai, kiểm tra **ai, ở đâu, bao nhiêu, bằng gì**.\n\n> [!EXAMPLE] Ví dụ 1: Gọi khẩn cấp: năm thông tin trong 30 giây\n> **Operator:** Emergency. Which service do you need?\n> **Caller:** An **ambulance**, please. A man has fallen off his motorcycle.\n> **Operator:** **Where are you?**\n> **Caller:** On River Road, across from the old market.\n> **Operator:** **Is he awake?** Is he breathing?\n> **Caller:** Yes, he's awake, but he **can't move** his leg.\n> **Operator:** **How many people** are hurt?\n> **Caller:** Just one. The other driver is fine.\n> **Operator:** OK, an ambulance is on its way. **Don't move him**, and keep him warm. What's your name and number?\n> **Năm thông tin:** cần dịch vụ nào, ở đâu, chuyện gì, mấy người, tình trạng ra sao. **Nơi chốn** quan trọng nhất: nếu cuộc gọi bị ngắt, người ta vẫn biết phải đến đâu.\n\n## 2. Câu điều kiện loại 2: would, could, might\n\n| Vế if | Vế kết quả | Mức |\n| :--- | :--- | :--- |\n| If I **found** a wallet, | I **would** give it back. | chắc |\n| If I **were** you, | I **could** call the owner. | một khả năng |\n| If nobody **saw** him, | he **might** keep it. | không chắc |\n\nĐó là lời đáp cho câu hỏi đầu bài: người nói *If I* **found**…. Câu loại 1 coi chuyện đó có thể xảy ra thật. Câu loại 2 đang **tưởng tượng**. Quá khứ ở đây chỉ **khoảng cách với sự thật**, không chỉ thời gian đã qua.\n\n**Chọn từ theo ý:** ở cấp độ 3 bạn chủ yếu dùng *would*. Thay bằng *could* khi nêu một lựa chọn, bằng *might* khi chưa chắc. Không có *would* trong vế *if*.\n\n> [!EXAMPLE] Ví dụ 2: Bạn sẽ làm gì?\n> **Priya:** Listen to this. A cash machine gives you 200 dollars, but you asked for 20. **What would you do?**\n> **Leo:** Honestly? If no one **was** there, I **might keep** it. It's the bank's mistake.\n> **Priya:** But what if the money **came** from somebody's account? They **could be** a student like you.\n> **Leo:** Hmm. If I **knew** that, I**'d take** it back.\n> **Priya:** And if you **kept** it, the bank **would find out**. There's a camera in every machine.\n> **Leo:** OK, OK. I**'d call** them. **Would you?**\n> **Priya:** Yes. I **wouldn't sleep** well if I **didn't**.\n> **Phân tích:** Leo đi từ *might* sang *would* khi có thêm thông tin. Đổi ý vì lý do tốt là dấu hiệu của một cuộc thảo luận thật.\n\n## 3. Từ động từ thành danh từ\n\n**-ment:** *punish, punishment* (hình phạt); *treat, treatment* (điều trị). **-ion, -ation:** *protect, protection*; *investigate, investigation*; *inform, information*. **Đổi hẳn:** *prove, proof*; *choose, choice*; *behave, behavior*. Tiêu đề báo và văn viết trang trọng rất hay dùng danh từ: *The* **investigation** *continues.*",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i04_essay",
      "moduleId": "enh_m04",
      "itemType": "ARTICLE",
      "title": "Bài 10.3: Viết bài luận hai mặt: ủng hộ, phản đối, rồi kết luận của bạn",
      "summary": "Bốn đoạn, câu chủ đề, từ nối tương phản và kết luận cân bằng.",
      "externalUrl": "https://www.youtube.com/watch?v=Buc7lKGpNKM",
      "contentText": "> Câu hỏi của bài: **bạn phản đối camera ở mọi góc phố. Bài luận của bạn có nên dành hẳn một đoạn cho ý kiến ủng hộ camera không?**\n\nHọc xong bài này, bạn viết một bài luận hai mặt 170 đến 200 từ, mỗi đoạn có câu chủ đề, và kết luận dựa trên lý lẽ đã nêu *(CLO1, CLO2, CLO3)*.\n\n*Dùng cùng giáo trình, bài 10D và phần ôn tập, trang 90 đến 93.*\n\n## 1. Bốn đoạn, mỗi đoạn một việc\n\n| Đoạn | Việc | Câu chủ đề mẫu |\n| :--- | :--- | :--- |\n| 1. Introduction | nêu vấn đề, **chưa** nêu ý mình | Many cities now use… Is this a good idea? |\n| 2. For | hai lý do ủng hộ | There are several advantages to… |\n| 3. Against | hai lý do phản đối | On the other hand, there are also some drawbacks. |\n| 4. Conclusion | cân nhắc và nêu ý mình | To sum up, … In my view, … |\n\n**Câu chủ đề** đứng đầu đoạn và cho biết cả đoạn nói về gì. Phép thử: chỉ đọc bốn câu đầu của bốn đoạn. Nếu vẫn hiểu bài, bạn đã viết đúng.\n\nĐó là lời đáp cho câu hỏi đầu bài: **có**. Trình bày công bằng ý trái với mình cho thấy bạn đã hiểu vấn đề, và khiến kết luận của bạn mạnh hơn. Người đọc sẽ tự hỏi *thế còn…?* nếu bạn giấu nó đi.\n\n## 2. Từ nối tương phản\n\n- **although, even though** + mệnh đề: *Although cameras are expensive, they save police time.*\n- **despite, in spite of** + danh từ hoặc V-ing: *Despite the cost, many cities want them.*\n- **however, on the other hand** đứng đầu câu mới, có dấu phẩy: *However, they do not stop every crime.*\n- **while, whereas** so sánh trong một câu: *Some people feel safer,* **while** *others feel watched.*\n\n> [!EXAMPLE] Ví dụ 1: Bài luận mẫu: camera trên phố\n> *\"Cameras now watch the streets of many cities. Are they a good way to fight crime?*\n> *There are* **several advantages to** *street cameras.* **First of all***, thieves might think twice if they knew that somebody was watching.* **In addition***, a video can help the police to find a missing child or prove that a suspect is innocent.*\n> **On the other hand***, there are* **some drawbacks***. Cameras are expensive, and criminals can simply move to another street.* **Furthermore***, honest people lose some of their privacy.* **Although** *the pictures should be protected, they could be stolen or misused.*\n> **To sum up***, cameras can be useful, but they are not a complete solution.* **In my view***, they should only be used in places where there is a lot of crime, and everybody should be told* **where they are and who can see the pictures**.\"\n> **Nhận xét:** khoảng 135 từ. Kết luận không chỉ nói *có tốt có xấu* mà đặt ra **điều kiện**. Câu *if they knew* là loại 2, *where they are* là câu hỏi gián tiếp. Bài của bạn nên thêm một ví dụ ở đoạn 2 và đoạn 3.\n\n> [!EXAMPLE] Ví dụ 2: Lập dàn ý trong năm phút\n> **Đề:** *Should people pay to enter the old town?*\n> **For:** *money for repairs / fewer crowds* (ví dụ: *a street that is quieter now*)\n> **Against:** *unfair to poor families / shops could lose customers* (ví dụ: *a noodle seller*)\n> **Conclusion:** *yes, if local people enter free*\n> **Mẹo:** viết **kết luận trước** trong dàn ý. Biết mình sẽ đi đâu thì hai đoạn giữa không lạc đề.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo Việt Nam News (15/12/2025), Bộ Công an cho biết trong tám tháng đầu năm 2025 cả nước có hơn **1.500** vụ lừa đảo trực tuyến, thiệt hại khoảng **1.660 tỷ đồng** (63 triệu đô la). Cơ quan chức năng còn phát hiện 4.532 tên miền độc hại, tăng gần 90% so với năm trước. Hãy tập tường thuật lời một nạn nhân: *She said that a man* **had called** *her. He* **had told** *her* **to send** *the money at once, and he* **had asked** *her* **not to tell** *anyone.* Hai dấu hiệu lừa đảo nằm ngay trong hai động từ: bảo phải làm **ngay** và dặn phải **giấu**.\n> Nguồn: [Việt Nam News, 15/12/2025 (tiếng Anh)](https://vietnamnews.vn/society/1731861/viet-nam-faces-surge-in-industrialised-online-scams.html)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Trật tự câu hỏi khi tường thuật:** *She asked me what was my name* sai, phải là *She asked me what my name* **was**.\n> **Tell to don't:** *He told me to don't move* sai, phải là *He told me* **not to move**.\n> **Would trong vế if:** *If I would have money, I'd help* sai, phải là *If I* **had** *money, I'd help*.\n> **Although … but:** chỉ dùng một trong hai. **Although** *it was late, we waited.*\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Tường thuật lại: *\"Have you called the police?\" (she / me) / \"Don't open the door!\" (he / us) / \"Where do you live?\" (the officer / him)*\n2. Hoàn thành câu loại 2: *If I ...... (see) a robbery, I ...... (call) the police. / What ...... you ...... (do) if your friend ...... (steal) something?*\n3. Điền although, despite hoặc however: *...... the rain, the police found the car. / ...... he was scared, he helped. / She denied it. ......, there was a video.*\n4. Viết bài luận hai mặt 170 đến 200 từ: *Should students be allowed to use AI for homework?* Gạch chân bốn câu chủ đề và ba từ nối tương phản.\n\n*Đáp án: (1) She asked me if I had called the police. He told us not to open the door. The officer asked him where he lived. (2) saw, would call, would … do, stole. (3) Despite, Although, However. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Reported speech, questions](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/reported-speech-questions).\n- [British Council LearnEnglish: Discussing advantages and disadvantages](https://learnenglish.britishcouncil.org/free-resources/speaking/b2/discussing-advantages-disadvantages).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i04_fc",
      "moduleId": "enh_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 10: Right and wrong (10 thẻ)",
      "summary": "Tội phạm, câu tường thuật, câu điều kiện loại 2 và bài luận hai mặt.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enh_fc04_1",
            "front": "Steal hay rob: \"They ... my grandmother.\"",
            "back": "robbed"
          },
          {
            "id": "enh_fc04_2",
            "front": "Người nhìn thấy vụ việc",
            "back": "a witness"
          },
          {
            "id": "enh_fc04_3",
            "front": "Người đột nhập nhà để trộm",
            "back": "a burglar"
          },
          {
            "id": "enh_fc04_4",
            "front": "Tường thuật: \"Are you OK?\" he asked me.",
            "back": "He asked me if I was OK."
          },
          {
            "id": "enh_fc04_5",
            "front": "Tường thuật: \"Don't run!\" she told us.",
            "back": "She told us not to run."
          },
          {
            "id": "enh_fc04_6",
            "front": "Nói rằng mình không làm việc đó: admit hay deny?",
            "back": "deny"
          },
          {
            "id": "enh_fc04_7",
            "front": "Vế if của câu điều kiện loại 2 dùng thì gì?",
            "back": "Quá khứ đơn: If I found ..."
          },
          {
            "id": "enh_fc04_8",
            "front": "Would, could, might: từ nào chỉ mức không chắc?",
            "back": "might"
          },
          {
            "id": "enh_fc04_9",
            "front": "Danh từ của prove, choose, investigate",
            "back": "proof, choice, investigation"
          },
          {
            "id": "enh_fc04_10",
            "front": "Despite đi với gì, although đi với gì?",
            "back": "Despite + danh từ hoặc V-ing; although + mệnh đề"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i04_quiz",
      "moduleId": "enh_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 10: Right and wrong (10 câu • 12 phút)",
      "summary": "Kiểm tra từ vựng tội phạm, câu tường thuật, câu điều kiện loại 2 và bài luận.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enh_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Someone ...... my wallet on the bus.",
            "options": [
              {
                "id": "a",
                "text": "stole"
              },
              {
                "id": "b",
                "text": "robbed"
              },
              {
                "id": "c",
                "text": "broke into"
              },
              {
                "id": "d",
                "text": "arrested"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Steal đi với đồ vật.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "enh_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: The officer asked me ...... anything unusual.",
            "options": [
              {
                "id": "a",
                "text": "had I seen"
              },
              {
                "id": "b",
                "text": "if I had seen"
              },
              {
                "id": "c",
                "text": "did I see"
              },
              {
                "id": "d",
                "text": "that I had seen"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu hỏi có hoặc không: asked if + chủ ngữ + động từ lùi thì.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "enh_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "She told to us wait outside."
              },
              {
                "id": "b",
                "text": "She told us wait outside."
              },
              {
                "id": "c",
                "text": "She told us to wait outside."
              },
              {
                "id": "d",
                "text": "She said us to wait outside."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mệnh lệnh: told + người + to + động từ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "enh_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: If I ...... rich, I'd open a free school.",
            "options": [
              {
                "id": "a",
                "text": "am"
              },
              {
                "id": "b",
                "text": "would be"
              },
              {
                "id": "c",
                "text": "will be"
              },
              {
                "id": "d",
                "text": "were"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Vế if của loại 2 dùng quá khứ: were.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "enh_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "\"If you asked her, she might help.\" Người nói nghĩ gì?",
            "options": [
              {
                "id": "a",
                "text": "She helped yesterday."
              },
              {
                "id": "b",
                "text": "It is possible that she would help."
              },
              {
                "id": "c",
                "text": "She will certainly help."
              },
              {
                "id": "d",
                "text": "She never helps."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Might chỉ một khả năng, không chắc chắn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "enh_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Danh từ của \"punish\" là gì?",
            "options": [
              {
                "id": "a",
                "text": "punishment"
              },
              {
                "id": "b",
                "text": "punishion"
              },
              {
                "id": "c",
                "text": "punishness"
              },
              {
                "id": "d",
                "text": "punish"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Punish + ment.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "enh_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là câu chủ đề tốt cho đoạn \"phản đối\" trong bài luận?",
            "options": [
              {
                "id": "a",
                "text": "For example, my uncle has one."
              },
              {
                "id": "b",
                "text": "To sum up, I agree with both sides."
              },
              {
                "id": "c",
                "text": "Cameras were invented a long time ago."
              },
              {
                "id": "d",
                "text": "On the other hand, there are some drawbacks to this plan."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Báo hướng ngược lại và cho biết cả đoạn nói về điểm bất lợi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "enh_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nghe: \"He walked past the shop at nine, but he didn't go in.\" Người đó đã làm gì?",
            "options": [
              {
                "id": "a",
                "text": "He worked in the shop until nine."
              },
              {
                "id": "b",
                "text": "He went into the shop at nine."
              },
              {
                "id": "c",
                "text": "He went by the shop without entering."
              },
              {
                "id": "d",
                "text": "He waits outside the shop every day at nine."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Walked past là đi ngang qua, không vào.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "enh_q04_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"A man called my grandfather and said that he was a police officer. He told him to send 500 dollars at once and not to tell his family. My grandfather hung up and called me.\" Dấu hiệu nào cho thấy đây là lừa đảo?",
            "options": [
              {
                "id": "a",
                "text": "The man wanted money fast and asked him to keep it secret."
              },
              {
                "id": "b",
                "text": "The man was polite."
              },
              {
                "id": "c",
                "text": "The grandfather called his family."
              },
              {
                "id": "d",
                "text": "The man said his name."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thúc giục gửi tiền ngay và dặn giấu gia đình là hai dấu hiệu điển hình.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "enh_q04_10",
            "type": "SINGLE_CHOICE",
            "content": "Bạn gọi xe cứu thương, máy sắp hết pin. Nên nói câu nào đầu tiên?",
            "options": [
              {
                "id": "a",
                "text": "Hello, my name is Khanh, and I'm a student."
              },
              {
                "id": "b",
                "text": "I need an ambulance at 12 Hill Street. A woman has fallen and can't move."
              },
              {
                "id": "c",
                "text": "Something terrible has happened! Please help!"
              },
              {
                "id": "d",
                "text": "If I were a doctor, I would help her."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Có dịch vụ, địa chỉ và chuyện xảy ra ngay trong hai câu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 10"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i05_nature",
      "moduleId": "enh_m05",
      "itemType": "ARTICLE",
      "title": "Bài 11.1: The Mekong, Mount Fuji, a lake: khi nào có the, khi nào không",
      "summary": "Từ vựng thiên nhiên, bốn câu hỏi chọn mạo từ, tên riêng địa lý.",
      "externalUrl": "https://www.youtube.com/watch?v=X8rN66CqEXk",
      "contentText": "> Câu hỏi của bài: **\"We saw a bear near the river\" và \"We saw the bear near the river\": trong câu nào người nghe đã biết con gấu đó từ trước?**\n\nHọc xong bài này, bạn kể về một cảnh thiên nhiên và dùng đúng a, the hoặc không mạo từ, kể cả với tên sông, núi, hồ, đảo *(CLO1, CLO2)*.\n\n*Dùng cùng giáo trình, bài 11A, trang 94 và 95.*\n\n## 1. Từ vựng thiên nhiên\n\n| Nước | Đất | Hiện tượng |\n| :--- | :--- | :--- |\n| a waterfall (thác) | a valley (thung lũng) | an earthquake (động đất) |\n| a stream (suối) | a cliff (vách đá) | a flood (lũ lụt) |\n| a coral reef (rạn san hô) | a cave (hang động) | a landslide (sạt lở) |\n| the coast (bờ biển) | a rainforest (rừng mưa) | a drought (hạn hán) |\n\n**Đọc đúng:** *drought* vần với *out*. *Flood* vần với *mud*, không đọc như *food*.\n\n## 2. Bốn câu hỏi để chọn mạo từ\n\n1. **Người nghe biết là cái nào chưa?** Chưa thì **a, an**. Rồi thì **the**. *We found* **a** *cave.* **The** *cave was full of bats.*\n2. **Chỉ có một?** Dùng **the**: *the sun, the moon, the sea, the environment*.\n3. **Đang nói chung cả loài, cả loại?** Dùng số nhiều hoặc không đếm được, **không mạo từ**: **Bears** *love* **honey**.\n4. **Có so sánh nhất, số thứ tự, hoặc cụm of phía sau?** Dùng **the**: **the** *highest mountain,* **the** *first bridge,* **the** *bottom* **of** *the lake*.\n\nĐó là lời đáp cho câu hỏi đầu bài: câu có **the** *bear*. Người nói cho rằng người nghe biết con nào, chẳng hạn con gấu họ vừa nhắc tới. Còn *a bear* là một con gấu lần đầu được kể.\n\n## 3. Tên riêng địa lý\n\n| Có the | Không the |\n| :--- | :--- |\n| sông: **the** Mekong, **the** Nile | hồ: Lake Victoria |\n| biển, đại dương: **the** Pacific | một ngọn núi: Mount Fuji |\n| dãy núi: **the** Alps | một hòn đảo: Phu Quoc |\n| quần đảo: **the** Philippines | châu lục, đa số quốc gia: Africa, Vietnam |\n| sa mạc: **the** Sahara | thành phố: Da Lat |\n\n**Cách nhớ:** một đơn vị đứng riêng thì thường không *the*; một **nhóm** (dãy núi, quần đảo) hoặc **dòng nước lớn** thì có *the*.\n\n**Đọc the:** /ðə/ trước phụ âm (*the cave*), /ði/ trước nguyên âm (*the ocean*).\n\n> [!EXAMPLE] Ví dụ 1: Video hai mươi giây\n> *\"Last spring* **a** *farmer in our valley filmed* **an** *otter.* **The** *otter was teaching her babies to swim in* **the** *stream behind his house. He put* **the** *video online, and it was watched by two million people in* **a** *week.*\n> *That was good and bad.* **People** *love* **otters***, and* **the** *money from* **the** *video helped to clean* **the** *stream. But* **visitors** *started to come. They left* **trash***, and one man tried to touch* **a** *baby.* **The** *farmer had to build* **a** *fence.*\n> *Now he films other animals, but he never says where they are.\"*\n> **Phân tích:** *a farmer, an otter* là lần đầu, lần sau đổi thành *the*. *People, otters, visitors, trash* nói chung nên không mạo từ. *The stream behind his house* có cụm xác định phía sau. Chuyện là hư cấu.\n\n> [!EXAMPLE] Ví dụ 2: Mạo từ đổi, nghĩa đổi\n> *She's in hospital.* (cô ấy là bệnh nhân, cách nói Anh) / *She's in* **the** *hospital.* (cách nói Mỹ, hoặc đang ở tòa nhà đó)\n> *I love nature.* (thiên nhiên nói chung) / *It's in* **the** *nature of cats.* (bản tính)\n> *We need* **water**. / *Pass me* **the water**. (chai nước trên bàn)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i05_volcano",
      "moduleId": "enh_m05",
      "itemType": "ARTICLE",
      "title": "Bài 11.2: Sống cạnh núi lửa: tác giả viết để làm gì, và \"giá như hôm đó…\"",
      "summary": "Mục đích người viết, cụm danh từ dài, câu điều kiện loại 3, tính từ mức cực mạnh.",
      "externalUrl": "https://www.youtube.com/watch?v=R3Vg7kIDzjg",
      "contentText": "> Câu hỏi của bài: **người leo núi nói \"If we had checked the weather, we wouldn't have gone.\" Vậy họ có xem dự báo thời tiết không, và có đi không?**\n\nHọc xong bài này, bạn nhận ra mục đích của người viết, tách một cụm danh từ dài, và nói về điều đáng lẽ đã khác trong quá khứ *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 11B và 11C, trang 96 đến 99.*\n\n## 1. Người viết muốn gì ở bạn?\n\n| Mục đích | Dấu hiệu |\n| :--- | :--- |\n| thông tin | số liệu, ngày tháng, nguồn, ít tính từ |\n| thuyết phục | should, must, câu hỏi gây suy nghĩ |\n| khuyên, hướng dẫn | mệnh lệnh, danh sách bước |\n| kể chuyện, giải trí | nhân vật, lời thoại, chi tiết bất ngờ |\n\nMột bài có thể có hai mục đích. Hãy đọc kỹ **câu cuối**: đó thường là nơi người viết nói thật điều họ muốn.\n\n## 2. Tháo một cụm danh từ dài\n\nTìm **danh từ chính** trước, rồi mới đọc phần tả. Phần trước danh từ và phần sau danh từ đều bổ nghĩa cho nó:\n\n*a small fishing* **village** *at the foot of the volcano* → danh từ chính là **village**; *the most dangerous* **road** *in the area* → **road**.\n\n> [!EXAMPLE] Ví dụ 1: Bài đọc: ngôi làng dưới chân núi lửa\n> *\"From her kitchen window, Marta can see smoke. It comes from the top of one of the most active volcanoes in the region, only seven kilometers away. 'It's like a noisy neighbor,' she says. 'You get used to it.'*\n> *About 3,000 people live in this small farming village. They stay because the dark soil around the volcano is excellent for vegetables. Many of them also remember the night of 1994. 'We had two hours,' says Marta. 'If my father* **hadn't heard** *the radio, we* **would have died**.'\n> *Today there are sirens on every street, but the only road out is narrow, and it is* **freezing** *and icy in winter. Engineers have asked for a second road for ten years. How many more warnings do we need?\"*\n> **Hỏi và đáp:** (a) *Mục đích?* Hai đoạn đầu kể và cho thông tin, nhưng câu hỏi cuối cho thấy người viết muốn **thuyết phục**: hãy xây con đường thứ hai. (b) *Ở lại vì sao?* Đất tốt. (c) Danh từ chính trong *the dark soil around the volcano* là **soil**. Bài và nhân vật là hư cấu.\n\n## 3. Câu điều kiện loại 3: quá khứ không có thật\n\n> **If + had + phân từ hai, … would / could / might + have + phân từ hai**\n\n| Câu | Sự thật |\n| :--- | :--- |\n| If we **had left** earlier, we **would have seen** the sunrise. | đã đi trễ, không thấy bình minh |\n| If she **hadn't worn** boots, she **could have broken** her foot. | có đi ủng, chân không gãy |\n| They **might have got lost** if they **hadn't had** a map. | có bản đồ, không lạc |\n\nĐó là lời đáp cho câu hỏi đầu bài: họ **không** xem dự báo, và họ **đã** đi. Mẹo: đảo ngược cả hai vế là ra sự thật.\n\n**Khi nói:** *have* rất yếu, nghe như /əv/: *would've, could've*. Viết thì phải là *have*, không bao giờ là *would of*.\n\n**Tính từ cực mạnh:** *very cold* = **freezing**, *very hot* = **boiling**, *very tired* = **exhausted**, *very frightened* = **terrified**, *very big* = **enormous**, *very bad* = **awful**. Đã cực mạnh thì không thêm *very*; hãy dùng *absolutely*: **absolutely** *freezing*.\n\n> [!EXAMPLE] Ví dụ 2: Một đêm trên núi\n> **Reporter:** You were lost for nineteen hours. What went wrong?\n> **Ivan:** Everything! It was **absolutely freezing**, and I was **exhausted**. If I **had charged** my phone, I **could have called** for help.\n> **Reporter:** How did you survive?\n> **Ivan:** I found a small cave. If I **had kept** walking, I **might have fallen** off a cliff in the dark.\n> **Reporter:** And who found you?\n> **Ivan:** A dog called Biscuit. If he **hadn't barked**, the team **would have walked** right past me.\n> **Reporter:** Would you do it again?\n> **Ivan:** Yes, but I**'d tell** someone where I was going first!\n> **Phân tích:** ba câu loại 3 nói về đêm đã qua. Câu cuối *I'd tell* là loại 2, vì nói về lần tới chỉ mới tưởng tượng.",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i05_recommend",
      "moduleId": "enh_m05",
      "itemType": "ARTICLE",
      "title": "Bài 11.3: Giới thiệu một nơi đẹp ở quê mình sao cho người ta thật sự muốn đi",
      "summary": "Mẫu câu giới thiệu, chọn nơi hợp với người nghe, hỏi lại và làm rõ.",
      "externalUrl": "https://www.youtube.com/watch?v=ZYg_fzlLdFM",
      "contentText": "> Câu hỏi của bài: **một cặp vợ chồng 70 tuổi hỏi nên đi đâu. Bạn đáp \"You should climb the mountain! It's the best!\" Bạn đã quên hỏi điều gì?**\n\nHọc xong bài này, bạn giới thiệu hai nơi thiên nhiên hợp với từng người nghe, nêu cả điểm cần lưu ý, và làm rõ khi chưa hiểu *(CLO2, CLO3, CLO4, CLO8)*.\n\n*Dùng cùng giáo trình, bài 11D, trang 100 và 101.*\n\n## 1. Hỏi trước, giới thiệu sau\n\nĐó là lời đáp cho câu hỏi đầu bài: bạn quên hỏi họ **thích gì, đi được bao xa, có bao nhiêu thời gian**. Ba câu hỏi ngắn đủ dùng: *What kind of places do you enjoy? How long are you staying? Do you mind walking a lot?*\n\n## 2. Mẫu câu giới thiệu\n\n| Mẫu | Ví dụ |\n| :--- | :--- |\n| I'd recommend + danh từ hoặc V-ing | I'd recommend **going** early in the morning. |\n| địa điểm + is (well) worth + V-ing | The waterfall is **well worth visiting**. |\n| Don't miss… / You can't miss… | **Don't miss** the view from the bridge. |\n| If I were you, I'd… | If I were you, I**'d stay** two nights. |\n| Whatever you do, don't… | **Whatever you do, don't** swim there after rain. |\n\n**Hãy nêu một điểm trừ.** *It's a bit crowded on weekends, but…* Người nghe tin lời giới thiệu hơn khi bạn không chỉ khen.\n\n## 3. Kiểm tra và làm rõ\n\n- **Hỏi lại:** *Did you say fifteen or fifty kilometers?*\n- **Xin giải thích:** *What do you mean by \"a bit difficult\"?*\n- **Tự nói lại cho rõ:** *What I mean is, you need good shoes. / In other words, don't wear sandals.*\n- **Kiểm tra người nghe:** *Does that make sense?*\n\n> [!EXAMPLE] Ví dụ 1: Tại quầy thông tin du lịch\n> **Visitor:** Hello. We'd like to see some nature near here. What would you recommend?\n> **Thuy:** Sure. **How long are you staying**, and **do you mind walking**?\n> **Visitor:** Just two days. My wife has a bad knee, so we can't climb.\n> **Thuy:** In that case, **I'd recommend taking** the boat on the lake. The bird island is **well worth seeing**, especially at sunset.\n> **Visitor:** Is it far?\n> **Thuy:** It's **a bit of a trip**, about an hour by bus.\n> **Visitor:** **Sorry, what do you mean by** \"a bit of a trip\"?\n> **Thuy:** **What I mean is,** the road is slow, so take the early bus. **Whatever you do, don't** take the last one back. It's always full.\n> **Visitor:** So, the boat at sunset, and not the last bus. **Did you say** an hour each way?\n> **Thuy:** Exactly.\n> **Phân tích:** Thuy hỏi trước, giới thiệu một nơi hợp với đầu gối đau, nêu một điểm trừ và một điều cần tránh. Người khách hỏi lại hai lần mà vẫn lịch sự.\n\n> [!EXAMPLE] Ví dụ 2: Giới thiệu trong 45 giây\n> *\"If you like quiet places,* **I'd recommend visiting** *the salt fields near my hometown. They're* **well worth getting up** *early for. At six in the morning the water is like* **a** *mirror, and* **the** *sky is pink. It's* **absolutely** *beautiful. There isn't much shade, so bring a hat.* **Don't miss** *the small museum next to* **the** *road. And* **whatever you do, don't** *walk on the salt! That's somebody's work.\"*\n> **Mẹo:** khung bốn câu: hợp với ai, có gì đẹp, một điểm trừ, một điều phải tôn trọng. Câu cuối đưa **người dân địa phương** vào lời giới thiệu, và nhóm bạn sẽ cần nó cho dự án.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo VietNamNet (1/12/2026), từ 1/1 đến 29/11/2026 thiên tai ở Việt Nam khiến **75** người chết hoặc mất tích, giảm **84,5%** so với cùng kỳ 2025 và là mức thấp nhất từ khi có thống kê; mức thấp trước đó là 108 người, năm 2021. Thiệt hại kinh tế khoảng 4.468 tỷ đồng. Con số thấp hơn vẫn là 75 gia đình. Khi nói về thảm họa, hãy chọn từ cẩn thận: dùng *was the lowest on record*, đừng dùng *only 75 people*. Câu loại 3 cũng chỉ nên dùng khi có căn cứ: *If people* **hadn't left** *the area, more lives* **might have been lost**. Chữ *might* cho thấy đây là suy đoán.\n> Nguồn: [VietNamNet, 1/12/2026 (tiếng Anh)](https://vietnamnet.vn/en/no-major-storms-expected-in-east-sea-through-year-end-as-central-rains-ease-2580484.html)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **The khi nói chung:** *The nature is beautiful* sai khi nói về thiên nhiên nói chung, phải là **Nature** *is beautiful*.\n> **Would have trong vế if:** *If I would have known* sai, phải là *If I* **had known**.\n> **Very + tính từ cực mạnh:** *very enormous* sai, phải là **absolutely** *enormous* hoặc *very big*.\n> **Worth to visit:** phải là *worth* **visiting**.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Điền a, an, the hoặc — (không mạo từ): *We crossed ...... Red River by boat. / ...... Lake Ba Be is in the north. / I saw ...... eagle this morning. / ...... tigers are in danger.*\n2. Viết câu loại 3 từ sự thật: *We didn't bring water, so we were thirsty. / She saw the sign, so she didn't swim. / It rained, so the path was dangerous.*\n3. Thay bằng tính từ cực mạnh: *very tired / very cold / very frightened / very big*\n4. Đóng vai: A là khách, B là người địa phương. B hỏi ba câu, giới thiệu hai nơi thiên nhiên ở tỉnh mình, nêu một điểm trừ và một điều cần tôn trọng. A phải hỏi lại cho rõ hai lần.\n\n*Đáp án: (1) the, —, an, —. (2) If we had brought water, we wouldn't have been thirsty. If she hadn't seen the sign, she might have swum. If it hadn't rained, the path wouldn't have been dangerous. (3) exhausted, freezing, terrified, enormous. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Conditionals, third and mixed](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/conditionals-third-mixed).\n- [British Council LearnEnglish: Adjectives, gradable and non-gradable](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/adjectives-gradable-non-gradable).",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i05_fc",
      "moduleId": "enh_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 11: The natural world (10 thẻ)",
      "summary": "Thiên nhiên, mạo từ, câu điều kiện loại 3 và lời giới thiệu.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enh_fc05_1",
            "front": "Nhiều tháng không có mưa",
            "back": "a drought"
          },
          {
            "id": "enh_fc05_2",
            "front": "Vách đá dựng đứng, thường ở bờ biển",
            "back": "a cliff"
          },
          {
            "id": "enh_fc05_3",
            "front": "Có the hay không: Mekong, Mount Fuji, Alps",
            "back": "the Mekong, Mount Fuji, the Alps"
          },
          {
            "id": "enh_fc05_4",
            "front": "Nói chung về loài gấu: \"... love honey.\"",
            "back": "Bears"
          },
          {
            "id": "enh_fc05_5",
            "front": "Cấu trúc câu điều kiện loại 3",
            "back": "If + had + participle, would have + participle"
          },
          {
            "id": "enh_fc05_6",
            "front": "\"If he had called, I would have come.\" Anh ấy có gọi không?",
            "back": "Không, và tôi đã không đến."
          },
          {
            "id": "enh_fc05_7",
            "front": "Tính từ cực mạnh của very cold và very frightened",
            "back": "freezing, terrified"
          },
          {
            "id": "enh_fc05_8",
            "front": "Danh từ chính: \"the most dangerous road in the area\"",
            "back": "road"
          },
          {
            "id": "enh_fc05_9",
            "front": "Sau worth dùng dạng nào?",
            "back": "V-ing: It's well worth visiting."
          },
          {
            "id": "enh_fc05_10",
            "front": "Xin người khác giải thích một từ",
            "back": "What do you mean by ...?"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i05_quiz",
      "moduleId": "enh_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 11: The natural world (10 câu • 12 phút)",
      "summary": "Kiểm tra mạo từ, từ vựng thiên nhiên, câu điều kiện loại 3 và giới thiệu địa điểm.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enh_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: They sailed across ...... Pacific in a small boat.",
            "options": [
              {
                "id": "a",
                "text": "a"
              },
              {
                "id": "b",
                "text": "an"
              },
              {
                "id": "c",
                "text": "the"
              },
              {
                "id": "d",
                "text": "(no article)"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tên đại dương có the.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "enh_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: We stayed near a lake. ...... was so clear that we could see fish.",
            "options": [
              {
                "id": "a",
                "text": "The lake"
              },
              {
                "id": "b",
                "text": "A lake"
              },
              {
                "id": "c",
                "text": "Lake"
              },
              {
                "id": "d",
                "text": "Lakes"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nhắc lại lần thứ hai nên dùng the.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "enh_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Đất đá đổ xuống từ sườn núi sau mưa lớn gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "a drought"
              },
              {
                "id": "b",
                "text": "a landslide"
              },
              {
                "id": "c",
                "text": "a waterfall"
              },
              {
                "id": "d",
                "text": "a valley"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Landslide là sạt lở.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "enh_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "\"If the guide hadn't stopped us, we would have fallen.\" Chuyện gì đã xảy ra?",
            "options": [
              {
                "id": "a",
                "text": "The guide didn't stop us, and we fell."
              },
              {
                "id": "b",
                "text": "The guide stopped us, but we fell."
              },
              {
                "id": "c",
                "text": "The guide fell."
              },
              {
                "id": "d",
                "text": "The guide stopped us, and we didn't fall."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đảo ngược cả hai vế của câu loại 3.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "enh_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: If you ...... me, I would have picked you up at the station.",
            "options": [
              {
                "id": "a",
                "text": "called"
              },
              {
                "id": "b",
                "text": "would have called"
              },
              {
                "id": "c",
                "text": "have called"
              },
              {
                "id": "d",
                "text": "had called"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Vế if của loại 3: had + phân từ hai.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "enh_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "The water was very freezing."
              },
              {
                "id": "b",
                "text": "The water was a little freezing."
              },
              {
                "id": "c",
                "text": "The water was absolutely freezing."
              },
              {
                "id": "d",
                "text": "The water was more freezing cold very."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Freezing đã cực mạnh nên đi với absolutely.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "enh_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Một bài báo kết thúc bằng câu: \"Isn't it time to stop throwing plastic into our rivers?\" Mục đích chính của người viết là gì?",
            "options": [
              {
                "id": "a",
                "text": "to persuade readers to change something"
              },
              {
                "id": "b",
                "text": "to give directions to a river"
              },
              {
                "id": "c",
                "text": "to tell a funny story"
              },
              {
                "id": "d",
                "text": "to explain how plastic is made"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Câu hỏi cuối kêu gọi người đọc thay đổi: thuyết phục.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "enh_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nghe không rõ quãng đường là 15 hay 50 cây số. Bạn nói gì?",
            "options": [
              {
                "id": "a",
                "text": "You speak very badly."
              },
              {
                "id": "b",
                "text": "Sorry, did you say fifteen or fifty?"
              },
              {
                "id": "c",
                "text": "OK, thank you, goodbye."
              },
              {
                "id": "d",
                "text": "Whatever you do, don't say that."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hỏi lại đúng chỗ chưa rõ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "enh_q05_9",
            "type": "SINGLE_CHOICE",
            "content": "Một gia đình có hai con nhỏ, chỉ rảnh nửa ngày, thích động vật. Lời giới thiệu nào hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "I'd recommend the two-day mountain climb."
              },
              {
                "id": "b",
                "text": "The night market is well worth visiting."
              },
              {
                "id": "c",
                "text": "I'd recommend the bird park. It's twenty minutes away, and the paths are easy."
              },
              {
                "id": "d",
                "text": "If I were you, I'd stay at home."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Gần, dễ đi và có động vật, đúng cả ba điều kiện.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "enh_q05_10",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"The new path through the forest was finished in May. Since then, visitor numbers have doubled, but park rangers have found fewer bird nests near the path.\" Bài gợi ý điều gì?",
            "options": [
              {
                "id": "a",
                "text": "The path was a complete success."
              },
              {
                "id": "b",
                "text": "Nobody uses the path."
              },
              {
                "id": "c",
                "text": "The rangers built the nests."
              },
              {
                "id": "d",
                "text": "The path may be bad for the birds."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khách tăng gấp đôi nhưng tổ chim gần đường giảm, nên có thể có hại; bài không khẳng định chắc.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 11"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i05_prototype",
      "moduleId": "enh_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, nhóm: Tờ giới thiệu, quy tắc cho khách, buổi chạy thử",
      "summary": "Tuần 2 đến 5: chọn một nơi, một nghề hoặc một món ăn, hỏi ít nhất năm người địa phương, viết quy tắc cho khách và chạy thử với ít nhất năm người.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để kiểm tra chính tả, làm hình minh họa và đặt câu hỏi thử. Ý tưởng, lời của người dân, bài đánh giá và phần nói phải do nhóm làm. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 6 người, tuần 2 đến tuần 5. Chuẩn bị **tờ giới thiệu, quy tắc cho khách và buổi chạy thử** cho trải nghiệm sẽ thuyết trình ở tuần 7 *(CLO3, CLO5, CLO7, CLO8)*:\n\n1. **Chọn một nơi, một nghề hoặc một món ăn** ở gần bạn (tuần 2). Viết ba câu tả nơi đó bằng *look, smell, sound* hoặc *taste like*, dùng đúng mạo từ.\n2. **Hỏi ít nhất năm người địa phương** (tuần 3) bằng năm câu hỏi của Bài 13.1. Xin phép trước khi ghi âm hay chụp ảnh. Kể lại ý của họ bằng năm câu tường thuật, đổi tên người.\n3. **Bảng theo dõi** (tuần 3 đến 5): việc, người làm, hạn, tình trạng (*done, in progress, not started*).\n4. **Tờ giới thiệu, quy tắc và buổi chạy thử** (tuần 5): một trang tiếng Anh có lịch theo giờ và ít nhất năm quy tắc dùng *must, mustn't, have to, don't have to, should*. Mời ít nhất năm người dự thử, xin **ba bài đánh giá** và lập bảng rủi ro có đủ ba loại câu điều kiện (Bài 13.2). Chỉ chạy thử hoạt động an toàn, và khách phải biết trước mọi rủi ro.\n5. **Góp ý:** nhận nhận xét của một nhóm khác và viết ba điều sẽ sửa bằng *be going to*.\n6. **Nối với nghề:** ba câu tiếng Anh về việc trải nghiệm này liên quan thế nào đến ngành bạn đang học.\n\n**Trước khi nộp, hãy tự kiểm tra:** ai cũng có việc trong bảng chưa, chữ tiếng Anh trên tờ giới thiệu đã đúng chính tả chưa, hình lấy từ nơi khác đã ghi nguồn chưa.\n\n**Cách nộp:** một thành viên nộp thay cả nhóm, dán đường dẫn đến thư mục hoặc trang chiếu (cho phép xem), kèm danh sách thành viên và việc của từng người.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Ý kiến người dân và khách thử",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Có ít nhất năm người địa phương và năm khách thử thật; lời kể lại đúng, có cả một điểm chưa tốt."
          },
          {
            "criterion": "Tiếng Anh trên tờ giới thiệu và quy tắc",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Tờ giới thiệu viết đúng; quy tắc phân biệt must, mustn't, don't have to; bảng rủi ro dùng đúng ba loại điều kiện."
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
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i06_sodoi",
      "moduleId": "enh_m06",
      "itemType": "ARTICLE",
      "title": "Bài 12.1: \"So do I\", \"Neither do I\": tìm bạn đồng hành hợp ý trong ba phút",
      "summary": "Cụm từ với go và get, đồng ý bằng so và neither, nói mình khác ý.",
      "externalUrl": "https://www.youtube.com/watch?v=xelT5cjBtys",
      "contentText": "> Câu hỏi của bài: **bạn đồng hành nói \"I can't stand crowded beaches.\" Bạn cũng vậy. Bạn đáp \"Me too\", \"So can I\" hay \"Neither can I\"?**\n\nHọc xong bài này, bạn nói về thói quen và ước muốn khi đi du lịch, và cho biết mình giống hay khác người đối diện chỉ bằng ba chữ *(CLO1, CLO3, CLO4)*.\n\n*Dùng cùng giáo trình, bài 12A, trang 102 và 103.*\n\n## 1. Go và get khi đi du lịch\n\n| go | get |\n| :--- | :--- |\n| go **on a trip**, go **on vacation** (đi chơi xa, đi nghỉ) | get **lost** (lạc đường) |\n| go **abroad** (ra nước ngoài) | get **a visa** (xin được thị thực) |\n| go **away** for the weekend (đi đâu đó) | get **away** from work (thoát khỏi) |\n| go **sightseeing** (đi tham quan) | get **around** by bus (đi lại) |\n| go **wrong** (hỏng việc) | get **back** home (về tới) |\n\n**Go** *abroad*, không nói *go* **to** *abroad*. **Get to** một nơi là *đến*: *We* **got to** *the hotel at ten*.\n\n## 2. So và neither: chép lại trợ động từ\n\n| Người kia nói | Bạn giống | Bạn khác |\n| :--- | :--- | :--- |\n| I **love** trains. | **So do I.** | Really? I **don't**. |\n| I**'m** tired. | **So am I.** | I**'m not**. |\n| I **went** to Laos last year. | **So did I.** | I **didn't**. |\n| I**'ve never** been skiing. | **Neither have I.** | I **have**. |\n| I **don't** like tours. | **Neither do I.** | Oh, I **do**. |\n| I **can't** swim. | **Neither can I.** | I **can**. |\n\n**Công thức: So hoặc Neither + trợ động từ + I.** Câu khẳng định dùng *so*, câu phủ định dùng *neither*. Trợ động từ chép từ câu trước, không có thì mượn *do, does, did*, giống hệt câu hỏi đuôi ở Bài 8.1.\n\nĐó là lời đáp cho câu hỏi đầu bài: **Neither can I**, vì *can't* là phủ định. Nói thân mật thì *Me neither* cũng được. *Me too* chỉ dùng sau câu khẳng định.\n\n**Trọng âm:** nhấn vào **so / neither** và **I**: **So** *do* **I**. Khi khác ý, nhấn vào trợ động từ: *I* **don't**.\n\n> [!EXAMPLE] Ví dụ 1: Tìm bạn đồng hành\n> **Ines:** So, before we book anything… I **get up** early when I travel.\n> **Duy:** **So do I.** The light is best at six.\n> **Ines:** I**'m not** interested in shopping.\n> **Duy:** **Neither am I.** But I **love** food markets.\n> **Ines:** Oh, **so do I**! I**'ve never been** on a group tour.\n> **Duy:** Really? **I have.** I went on one last year. I got lost twice!\n> **Ines:** Ha! I **can't** read maps.\n> **Duy:** **Neither can I.** That could be a problem.\n> **Ines:** Well, we could **get around** by taxi…\n> **Duy:** I **don't have** much money.\n> **Ines:** **Neither do I.** OK, we'll learn to read a map!\n> **Phân tích:** sáu lần giống, một lần khác (*I have*). Nói khác ý thẳng thắn từ đầu sẽ tránh cãi nhau giữa chuyến đi.\n\n> [!EXAMPLE] Ví dụ 2: Trò chơi ba câu\n> Nói với bạn cùng lớp ba câu: một thói quen, một điều chưa từng làm, một điều không làm được. Bạn kia phải đáp ngay bằng ba chữ rồi thêm **một** chi tiết:\n> *I always pack too much.* → *So do I. Last time I took five pairs of shoes!*\n> *I've never missed a flight.* → *Oh, I have. I was asleep at the gate.*",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i06_flying",
      "moduleId": "enh_m06",
      "itemType": "ARTICLE",
      "title": "Bài 12.2: Chuyến bay bị hoãn và những phỏng đoán ở sân bay: must, might, can't",
      "summary": "Từ vựng hàng không, nghe xem hai người có đồng ý không, suy đoán ở hiện tại.",
      "externalUrl": "https://www.youtube.com/watch?v=XxLfmmGY_PA",
      "contentText": "> Câu hỏi của bài: **đèn trong nhà hàng xóm sáng, xe đậu trước cửa, nhưng không ai mở cửa. \"They must be home\" hay \"They might be home\"? Bạn cần bằng chứng nào để đổi từ câu này sang câu kia?**\n\nHọc xong bài này, bạn xử lý các tình huống ở sân bay, nghe ra khi nào hai người đồng ý với nhau và suy đoán dựa trên bằng chứng *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 12B và 12C, trang 104 đến 107.*\n\n## 1. Từ vựng ở sân bay, theo thứ tự\n\n1. **check in** (làm thủ tục), **drop off your bags** (gửi hành lý), nhận **a boarding pass** (thẻ lên máy bay)\n2. **go through security** (qua kiểm tra an ninh), **carry-on bag** (hành lý xách tay)\n3. ra **the gate** (cửa lên máy bay), **board** (lên máy bay), **an aisle / window seat** (ghế cạnh lối đi / cửa sổ)\n4. **take off / land** (cất cánh / hạ cánh), **a connecting flight** (chuyến bay nối), **baggage claim** (nơi nhận hành lý)\n5. Khi trục trặc: **delayed** (hoãn giờ), **canceled** (hủy), **overbooked** (bán quá số ghế)\n\n## 2. Nghe: họ có đồng ý với nhau không?\n\n- **Đồng ý hẳn:** *Absolutely. / Exactly. / So do I. / You're right about that.*\n- **Đồng ý một phần:** *Yes, but… / I see what you mean, but… / Up to a point.* Chữ **but** mới là ý chính.\n- **Không đồng ý:** *I'm not so sure. / Do you think so? / Actually, …* Người nói tiếng Anh ít khi nói thẳng *You're wrong*.\n\n**Nối âm:** giữa hai nguyên âm thường có /w/ hoặc /j/ rất nhẹ: *go***‿w***away, I***‿j***agree*. Nghe thấy *yagree* thì đó là *I agree*.\n\n## 3. Suy đoán: bằng chứng mạnh đến đâu?\n\n| Mức chắc chắn | Mẫu | Ví dụ |\n| :--- | :--- | :--- |\n| gần như chắc là **có** | must + nguyên mẫu | He's carrying skis. He **must be** on vacation. |\n| có thể | might, may, could | She **might work** here. She knows everybody. |\n| có thể **không** | might not, may not | They **might not know** about the delay. |\n| gần như chắc là **không** | can't, couldn't | That **can't be** our plane. It's too small. |\n\n**Hai điểm hay sai:** (1) trái nghĩa của *must be* là **can't** *be*, **không phải** *mustn't be*, vì *mustn't* là cấm (Bài 8.2). (2) Việc đang diễn ra thì dùng *must* **be** *+ V-ing*: *They* **must be waiting** *for someone.*\n\nĐó là lời đáp cho câu hỏi đầu bài: chỉ có đèn và xe thì nên nói **might**, vì người ta có thể đi bộ ra ngoài. Nếu bạn **nghe tiếng tivi và tiếng cười**, hãy đổi sang **must**. Từ bạn chọn phải khớp với bằng chứng bạn có.\n\n> [!EXAMPLE] Ví dụ 1: Ở cửa số 14\n> **Aldo:** It's 9:40, and nobody is boarding. The flight **must be delayed**.\n> **Kim:** **Yes, but** the screen says \"on time.\" It **might not be** up to date.\n> **Aldo:** Look at that woman in uniform. She **must be** the pilot.\n> **Kim:** **I'm not so sure.** She's carrying coffee for six people. She **could be** cabin crew.\n> **Aldo:** And that man has run past us three times. He **can't be looking** for the restroom!\n> **Kim:** **Exactly.** He **must be looking** for his gate. Poor man.\n> **Announcement:** *Passengers for Lisbon, your flight now departs from gate 41.*\n> **Aldo:** Gate 41? That **can't be** near here…\n> **Kim:** Run!\n> **Phân tích:** mỗi suy đoán đều có bằng chứng đứng cạnh: giờ giấc, cà phê, chạy ba lần. Kim đồng ý một phần, không đồng ý, rồi đồng ý hẳn.\n\n> [!EXAMPLE] Ví dụ 2: Đoán từ một bức ảnh\n> *\"Three people are standing in front of a map. It* **must be** *cold, because they're wearing thick coats. They* **might be** *a family. The younger woman is pointing at the map, so they* **could be** *lost. It* **can't be** *early in the morning, because the stores are open.\"*\n> **Mẹo cho TOEIC Part 1 và nói trước lớp:** tả điều **nhìn thấy** trước, rồi mới suy đoán, và luôn thêm *because* hay *so*. Trong Part 1, đáp án đúng chỉ tả điều nhìn thấy, không suy đoán.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i06_review",
      "moduleId": "enh_m06",
      "itemType": "ARTICLE",
      "title": "Bài 12.3: Viết bài đánh giá khách sạn công bằng: khen đúng, chê đúng, giúp được người sau",
      "summary": "Bốn phần của bài đánh giá trên mạng, trạng từ thái độ, lời khuyên cho người sau.",
      "externalUrl": "https://www.youtube.com/watch?v=v5PGeygQNGU",
      "contentText": "> Câu hỏi của bài: **bài đánh giá thứ nhất: \"Terrible!!! Never again!!!\" Bài thứ hai: \"The room was clean, but unfortunately the walls are thin. Ask for a room at the back.\" Bài nào làm bạn đổi quyết định đặt phòng?**\n\nHọc xong bài này, bạn viết bài đánh giá 140 đến 170 từ về một khách sạn, quán ăn hoặc dịch vụ, công bằng và có chi tiết *(CLO1, CLO2, CLO7, CLO9)*.\n\n*Dùng cùng giáo trình, bài 12D và phần ôn tập, trang 108 đến 111.*\n\n## 1. Bốn phần của một bài đánh giá\n\n| Phần | Nội dung | Câu mẫu |\n| :--- | :--- | :--- |\n| Tiêu đề và hoàn cảnh | ở khi nào, với ai, mấy đêm | We stayed here for two nights in June. |\n| Điểm tốt | hai chi tiết, không phải hai tính từ | The staff gave us… when… |\n| Điểm chưa tốt | sự việc, mức độ, họ xử lý ra sao | Unfortunately, … To be fair, … |\n| Lời khuyên | hợp với ai, mẹo nhỏ | I'd recommend it to… If you go, ask for… |\n\nĐó là lời đáp cho câu hỏi đầu bài: **bài thứ hai**. Nó nêu sự việc kiểm tra được và một cách giải quyết. Ba dấu chấm than chỉ cho biết người viết đang giận.\n\n## 2. Trạng từ thái độ\n\nĐứng đầu câu, có dấu phẩy, và cho biết bạn **cảm thấy thế nào** về cả câu:\n\n| Thái độ | Trạng từ | Ví dụ |\n| :--- | :--- | :--- |\n| mừng | Luckily, Fortunately, | **Luckily,** our room was ready early. |\n| tiếc | Unfortunately, Sadly, | **Unfortunately,** the pool was closed. |\n| bất ngờ | Surprisingly, | **Surprisingly,** breakfast was free. |\n| thẳng thắn | Honestly, To be honest, | **Honestly,** I expected more. |\n| dễ hiểu | Obviously, Of course, | **Obviously,** a cheap hotel has small rooms. |\n\n**Vị trí đổi, nghĩa đổi:** *He spoke* **honestly** (nói một cách thành thật). **Honestly,** *he spoke for an hour* (nói thật là ông ấy nói cả tiếng).\n\n> [!EXAMPLE] Ví dụ 1: Bài đánh giá mẫu\n> \"**A quiet house with a noisy rooster** *(4 out of 5)*\n> *My sister and I stayed at Garden House for three nights in October. We were looking for somewhere simple near the lake.*\n> *The room was small but spotless, and the bed* **was made** *every morning.* **Surprisingly,** *the owner lent us two bicycles for free. When my sister felt sick, he drove to the pharmacy himself.*\n> **Unfortunately,** *the hot water wasn't very strong, and there is a rooster next door that starts work at 4:30.* **To be fair,** *the owner told us about it when we booked, and he offered us earplugs.*\n> *It's ideal for people who want peace and good conversation, but it* **might not be** *right for light sleepers. If you go, ask for the room at the back, and* **don't miss** *the ginger tea.\"*\n> **Nhận xét:** khoảng 125 từ. Có ba chi tiết tốt, hai chi tiết chưa tốt, một câu *to be fair*. Bài của bạn nên thêm một câu về giá so với chất lượng. Nhà nghỉ là giả định.\n\n> [!EXAMPLE] Ví dụ 2: Từ lời than thành thông tin\n> *The food was horrible.* → **Sadly,** *our soup was cold both times that we ordered it.*\n> *The staff are lazy.* → *We waited 40 minutes for a towel.* **To be fair,** *there was only one person at the desk.*\n> *Best hotel ever!!!* → *It's the first hotel where someone* **has remembered** *my name.*\n> **Viết có trách nhiệm:** chỉ viết về nơi bạn đã dùng thật, tả **sự việc** chứ không gọi tên hay chê bai cá nhân, và không nhận quà để viết khen. Một bài đánh giá giả có thể làm hại một gia đình kinh doanh nhỏ.\n\n> [!TIP] Góc nhìn Việt Nam\n> Tháng 10 và tháng 11/2026, nhiều trang tiếng Anh viết rằng sân bay Long Thành sẽ mở cửa đón khách từ ngày **24/12/2026**. Nhưng theo VnExpress International (25/12/2026), nhà khai thác ACV đã đề nghị lùi lại, và các chuyến bay nội địa nay dự kiến bắt đầu từ **tháng 10/2027**. Bài học khi đọc tin du lịch: xem **ngày đăng** trước khi tin. Hãy thử nói: *This page says that the airport opens on December 24. It* **can't be** *up to date. The plan* **has been changed***, so flights* **might start** *next October.*\n> Nguồn: [VnExpress International, 25/12/2026 (tiếng Anh)](https://e.vnexpress.net/photo/traffic/biometric-gates-ct-scanners-and-high-tech-brain-to-power-vietnams-largest-airport-long-thanh-5160255.html)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **So I do thay cho so do I:** muốn nói *tôi cũng vậy* thì đảo trợ động từ lên trước: *So* **do I**.\n> **Neither sau câu khẳng định:** *I love it. Neither do I* sai, phải là *So do I*.\n> **Mustn't để suy đoán:** *He mustn't be Italian* sai, phải là *He* **can't be** *Italian*.\n> **Go to abroad, go to sightseeing:** phải là *go* **abroad***, go* **sightseeing**.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Bạn cũng vậy. Đáp bằng so hoặc neither: *I've lost my ticket. / I don't like flying. / I was born in May. / I won't be late.*\n2. Điền must, might hoặc can't: *She has a dictionary, a student card and a heavy bag. She ...... be a student. / It ...... be midnight already! We only arrived at eight. / I'm not sure, but this ...... be the right bus.*\n3. Đặt trạng từ thái độ hợp lý: *......, my bag was still on the bus when I went back. / ......, the museum was closed on the only day we had.*\n4. Viết bài đánh giá 140 đến 170 từ về một nơi bạn đã dùng thật, có bốn phần, hai trạng từ thái độ, một câu suy đoán và một lời khuyên.\n\n*Đáp án: (1) So have I. Neither do I. So was I. Neither will I. (2) must, can't, might. (3) Luckily / Fortunately, Unfortunately / Sadly. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Modals, deductions about the present](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/modals-deductions-about-present).\n- [British Council LearnEnglish: A restaurant review](https://learnenglish.britishcouncil.org/free-resources/writing/b1/restaurant-review).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i06_fc",
      "moduleId": "enh_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 12: Getting away (10 thẻ)",
      "summary": "Du lịch, so và neither, suy đoán và bài đánh giá.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enh_fc06_1",
            "front": "\"I love trains.\" Bạn cũng vậy.",
            "back": "So do I."
          },
          {
            "id": "enh_fc06_2",
            "front": "\"I've never flown.\" Bạn cũng chưa.",
            "back": "Neither have I."
          },
          {
            "id": "enh_fc06_3",
            "front": "\"I don't eat fish.\" Bạn thì có ăn.",
            "back": "Oh, I do."
          },
          {
            "id": "enh_fc06_4",
            "front": "Gần như chắc là không: must not be hay can't be?",
            "back": "can't be"
          },
          {
            "id": "enh_fc06_5",
            "front": "Hai người đang hét trên sân. Suy đoán với argue",
            "back": "They must be arguing."
          },
          {
            "id": "enh_fc06_6",
            "front": "Thẻ để lên máy bay",
            "back": "a boarding pass"
          },
          {
            "id": "enh_fc06_7",
            "front": "Chuyến bay bán nhiều vé hơn số ghế",
            "back": "overbooked"
          },
          {
            "id": "enh_fc06_8",
            "front": "Đi lại trong thành phố: get ...",
            "back": "get around"
          },
          {
            "id": "enh_fc06_9",
            "front": "Yes, but ... cho biết mức đồng ý nào?",
            "back": "Chỉ đồng ý một phần, ý chính nằm sau but"
          },
          {
            "id": "enh_fc06_10",
            "front": "Trạng từ đầu câu khi kể một điều đáng tiếc",
            "back": "Unfortunately, / Sadly,"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i06_quiz",
      "moduleId": "enh_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 12: Getting away (10 câu • 12 phút)",
      "summary": "Kiểm tra so và neither, từ vựng sân bay, suy đoán và bài đánh giá.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enh_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: \"I'm really hungry.\" \"...... . Let's find a restaurant.\"",
            "options": [
              {
                "id": "a",
                "text": "So am I"
              },
              {
                "id": "b",
                "text": "So do I"
              },
              {
                "id": "c",
                "text": "Neither am I"
              },
              {
                "id": "d",
                "text": "So I am"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Câu trước có am, khẳng định: So am I.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "enh_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: \"I didn't sleep on the plane.\" \"...... .\"",
            "options": [
              {
                "id": "a",
                "text": "So did I"
              },
              {
                "id": "b",
                "text": "Neither did I"
              },
              {
                "id": "c",
                "text": "Neither do I"
              },
              {
                "id": "d",
                "text": "Neither I did"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu phủ định ở quá khứ: Neither did I.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "enh_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Bạn đi đâu để lấy hành lý sau khi hạ cánh?",
            "options": [
              {
                "id": "a",
                "text": "the gate"
              },
              {
                "id": "b",
                "text": "security"
              },
              {
                "id": "c",
                "text": "baggage claim"
              },
              {
                "id": "d",
                "text": "check-in"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Baggage claim là nơi nhận hành lý.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "enh_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: That ...... be Mr. Ha. He's in Japan this week.",
            "options": [
              {
                "id": "a",
                "text": "mustn't"
              },
              {
                "id": "b",
                "text": "must"
              },
              {
                "id": "c",
                "text": "might"
              },
              {
                "id": "d",
                "text": "can't"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Có bằng chứng ngược lại nên gần như chắc là không: can't be.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "enh_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "\"She might be from Spain.\" Người nói chắc đến mức nào?",
            "options": [
              {
                "id": "a",
                "text": "Almost sure that she is"
              },
              {
                "id": "b",
                "text": "Not sure, but it is possible"
              },
              {
                "id": "c",
                "text": "Almost sure that she isn't"
              },
              {
                "id": "d",
                "text": "Completely sure"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Might chỉ khả năng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "enh_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "Unfortunately, the tour was canceled."
              },
              {
                "id": "b",
                "text": "Unfortunate, the tour was canceled."
              },
              {
                "id": "c",
                "text": "The tour unfortunately, was cancel."
              },
              {
                "id": "d",
                "text": "Was unfortunately the tour canceled."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trạng từ thái độ đứng đầu câu, có dấu phẩy.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "enh_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: \"Budget airlines are great, aren't they?\" \"I see what you mean, but you pay extra for everything.\" Người thứ hai nghĩ gì?",
            "options": [
              {
                "id": "a",
                "text": "They agree completely."
              },
              {
                "id": "b",
                "text": "They have never flown."
              },
              {
                "id": "c",
                "text": "They work for an airline."
              },
              {
                "id": "d",
                "text": "They agree only in part."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Ý chính nằm sau but: có điểm chưa hài lòng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "enh_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào giúp ích nhất trong một bài đánh giá khách sạn?",
            "options": [
              {
                "id": "a",
                "text": "Worst place in the world!!!"
              },
              {
                "id": "b",
                "text": "The manager is a horrible person."
              },
              {
                "id": "c",
                "text": "The street is noisy until midnight, so ask for a room on the garden side."
              },
              {
                "id": "d",
                "text": "It was nice."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Có sự việc cụ thể và một lời khuyên dùng được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "enh_q06_9",
            "type": "SINGLE_CHOICE",
            "content": "Một người đứng ở cửa ra với tấm bảng ghi tên, liên tục nhìn đồng hồ. Suy đoán nào có căn cứ nhất?",
            "options": [
              {
                "id": "a",
                "text": "He must be waiting for a passenger."
              },
              {
                "id": "b",
                "text": "He must be a pilot."
              },
              {
                "id": "c",
                "text": "He can't be waiting for anyone."
              },
              {
                "id": "d",
                "text": "He must be rich."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tấm bảng tên và việc nhìn đồng hồ cho thấy ông đang chờ khách.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "enh_q06_10",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Flight 208 to Hue is delayed by 90 minutes and will now leave at 4:15 p.m. Boarding starts 40 minutes before departure.\" Hành khách bắt đầu lên máy bay lúc mấy giờ?",
            "options": [
              {
                "id": "a",
                "text": "2:45 p.m."
              },
              {
                "id": "b",
                "text": "3:35 p.m."
              },
              {
                "id": "c",
                "text": "3:15 p.m."
              },
              {
                "id": "d",
                "text": "4:15 p.m."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "16:15 trừ 40 phút là 15:35.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 12"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i06_portfolio",
      "moduleId": "enh_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, cá nhân: Hồ sơ bốn kỹ năng",
      "summary": "Tuần 1 đến 6: hai bài viết, một bản ghi âm, nhật ký nghe, bài đọc thật, sổ lỗi và kế hoạch học tiếp.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để tra từ và chỉ ra lỗi. Câu chữ và giọng nói phải là của bạn. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã sửa những gì.\n\n## Yêu cầu\n\nLàm cá nhân, trong tuần 1 đến tuần 6. Lập một **hồ sơ bốn kỹ năng** cho thấy bạn dùng được tiếng Anh B1+ *(CLO1, CLO2, CLO4, CLO7, CLO9)*:\n\n1. **Viết:** hai bài viết, mỗi bài 140 đến 180 từ. Chọn hai trong ba đề: *A report on sports in my area* (Bài 8.3), *A for-and-against essay* (Bài 10.3), *An online review of a place I have really used* (Bài 12.3). Nộp cả bản nháp đầu và bản đã sửa.\n2. **Nói:** một bản ghi âm 3 phút: kể lại một chuyện có ít nhất hai câu tường thuật (Bài 10.1), trả lời một tình huống khó xử bằng câu điều kiện loại 2 (Bài 10.2), và giới thiệu một nơi trong thiên nhiên kèm hai lý do (Bài 11.3). Không đọc từ giấy.\n3. **Nghe:** chọn ba video của khóa. Với mỗi video, ghi ý chính bằng một câu tiếng Anh và ba từ mới kèm câu ví dụ của bạn.\n4. **Đọc:** chọn một bài báo ngắn, bài đánh giá du lịch hoặc công thức nấu ăn bằng tiếng Anh có thật, chụp lại và viết ba câu hỏi kèm đáp án cho bạn cùng lớp.\n5. **Sổ lỗi và nhìn lại:** ít nhất tám câu sai của bạn trong các quiz, phân loại **K** (chưa biết quy tắc), **V** (thiếu từ vựng), **T** (hết giờ), **C** (đọc ẩu), và 60 từ tiếng Anh hoặc tiếng Việt về kế hoạch ba tháng tới (Bài 13.3).\n\n**Trước khi nộp, hãy tự kiểm tra:** đã đọc lại ba lượt chưa (một lượt cho thì, một lượt cho s và mạo từ, một lượt cho chính tả), bản ghi âm có nghe rõ không, tên và hình của người khác đã được họ đồng ý chưa.\n\n**Cách nộp:** gom vào một thư mục trực tuyến và dán đường dẫn (cho phép xem). Đừng đưa số điện thoại, địa chỉ nhà hay giấy tờ cá nhân vào bài.",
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
            "description": "Nói tự nhiên, không đọc, người nghe hiểu được, có một câu chuyện tường thuật, một câu điều kiện và một lời giới thiệu kèm lý do."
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
            "description": "Sổ lỗi có phân loại và kế hoạch ba tháng làm được."
          }
        ]
      },
      "estimatedMinutes": 180,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i07_experience",
      "moduleId": "enh_m07",
      "itemType": "ARTICLE",
      "title": "Bài 13.1: Thiết kế một buổi trải nghiệm địa phương mà khách nhớ mãi, người dân cũng vui",
      "summary": "Các mốc dự án, khung bảy phần, hỏi người dân trước, buổi chạy thử và dùng AI có trách nhiệm.",
      "externalUrl": "https://www.youtube.com/watch?v=o-UD3-CkpO8",
      "contentText": "> Câu hỏi của bài: **nhóm A giới thiệu \"a beautiful tour with many activities\". Nhóm B nói \"At 5:30 you'll be standing in the water with Mr. Bay, and he'll show you why salt is sweet.\" Bạn đăng ký buổi nào?**\n\nHọc xong bài này, bạn biến một nơi, một nghề hoặc một món ăn quê mình thành buổi trải nghiệm nửa ngày cho khách quốc tế, có quy tắc tôn trọng người dân và đã chạy thử *(CLO3, CLO5, CLO6, CLO8)*.\n\n*Bám theo các buổi trực tuyến về dự án và buổi thuyết trình ở tuần 7 của đề cương.*\n\n## 1. Các mốc của dự án\n\n| Tuần | Việc trong đề cương | Kết quả phải có |\n| :---: | :--- | :--- |\n| 2 | Giới thiệu dự án, dùng AI trong dự án | Nhóm và một nơi, một nghề hoặc một món ăn |\n| 3 | Báo cáo và bảng theo dõi | Ý kiến của năm người địa phương, bảng việc |\n| 5 | Góp ý và nộp bản mẫu | Tờ giới thiệu, buổi chạy thử, ba bài đánh giá |\n| 6 | Tổng duyệt, kỹ năng thuyết trình | Bài nói đúng giờ |\n| 7 | Thuyết trình sản phẩm (30%) | Bài nói và hỏi đáp |\n\n**Khác gì so với cấp độ 5?** Ở cấp độ 5 bạn chứng minh ý tưởng có **đủ tiền** để sống. Ở cấp độ 6, sản phẩm của bạn là **một trải nghiệm có người thật trong đó**, nên phải trả lời thêm một câu hỏi: *Điều này có tốt cho mọi người liên quan không?* Bạn sẽ nói công bằng cả hai mặt.\n\n## 2. Khung bảy phần\n\n| Phần | Trả lời câu hỏi | Ngữ pháp của khóa này |\n| :--- | :--- | :--- |\n| 1. Scene | Where are we, and what can you see, hear and taste? | like, articles (Unit 9, 11) |\n| 2. People | Who will you meet, and what do they do? | passive, can, be able to (Unit 7) |\n| 3. Plan | What happens, hour by hour? | -ing and to, suggestions (Unit 9) |\n| 4. Care | What must guests do, and what mustn't they do? | must, have to, should (Unit 8) |\n| 5. Two sides | What is good about it, and what could go wrong? | although, second conditional (Unit 10) |\n| 6. Proof | What happened in the trial, and what did people say? | reported speech, third conditional (Unit 10, 11) |\n| 7. Invitation | Who is it for, and what should they do now? | recommend, worth + -ing (Unit 11) |\n\nĐó là lời đáp cho câu hỏi đầu bài: phần lớn mọi người chọn nhóm **B**. *Beautiful* và *many activities* đúng với mọi chuyến đi. Giờ giấc, tên người và một câu đố nhỏ (*why is salt sweet?*) thì chỉ có ở một nơi.\n\n> [!EXAMPLE] Ví dụ 1: Bài mẫu: Salt Morning\n> *\"It's half past five. The water around your feet* **looks like** *a mirror, and the only sound is a wooden rake.* **You're standing** *in Mr. Bay's salt field.*\n> *Salt* **has been made** *here for more than a hundred years. Mr. Bay* **could** *rake salt before he* **could** *read. This morning, he's your teacher.*\n> *First, he shows you how* **to rake***. Then we have breakfast in his kitchen: rice porridge with grilled fish. After* **eating***, you pack a small bag of salt* **to take** *home.*\n> *You* **don't have to** *be strong, but you* **have to** *wear boots, and you* **mustn't** *walk on the white squares. That's his income.*\n> *Is it perfect? No.* **Although** *guests bring money, a big group* **would** *slow down his work. So we take six people, twice a week. If more people* **asked***, we***'d find** *a second family, not a bigger group.*\n> *We tried it with five guests. One* **told us that** *it* **was** *the best breakfast of her trip. Another* **said** *the bus* **had been** *too early. If we* **had warned** *him, he* **would have slept** *earlier! Now we send a message the night before.*\n> *If you like quiet places and real people, Salt Morning is* **well worth getting up** *for. Who would like to join us on Saturday?\"*\n> **Nhận xét:** đủ bảy phần. Nhóm kể cả một lời chê, rồi nói đã sửa thế nào. Phần *Two sides* có một giới hạn rõ: sáu người, hai lần mỗi tuần. Dự án và nhân vật là giả định.\n\n## 3. Hỏi người dân trước, thiết kế sau\n\nKhách chỉ ở lại nửa ngày, còn người dân sống ở đó cả đời. Hãy hỏi ít nhất **năm người địa phương** trước khi vẽ bất cứ thứ gì:\n\n> [!EXAMPLE] Ví dụ 2: Năm câu hỏi và một buổi chạy thử\n> **1.** *What would you be happy to show visitors?*\n> **2.** *Is there anything that visitors shouldn't see or do?*\n> **3.** *Could you tell me what time would be best for you?* (câu gián tiếp, Bài 7.3)\n> **4.** *What would worry you if ten strangers came here?*\n> **5.** *How should you be paid for your time?*\n> **Chạy thử:** mời ít nhất **năm** người chưa biết nơi đó. Sau buổi thử, nhờ ba người viết đánh giá theo Bài 12.3, trong đó có một điểm chưa tốt. Hỏi cả người dân: *What would you change?*\n\n## 4. Dùng AI có trách nhiệm\n\n- **Đóng vai khách khó tính:** *\"You are a visitor from Norway. Ask me one question at a time about safety, price and food. Use B1+ English.\"*\n- **Tìm mặt còn lại:** *\"Here are our reasons for this idea. What would a neighbor say against it?\"* Sau đó hãy hỏi **hàng xóm thật**.\n- **Không để AI viết đánh giá hay bịa lịch sử làng nghề.** Chuyện về một nơi phải do người ở đó kể, và phải xin phép trước khi chụp ảnh hay ghi âm.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i07_defend",
      "moduleId": "enh_m07",
      "itemType": "ARTICLE",
      "title": "Bài 13.2: Khi người nghe phản đối: nói công bằng hai mặt mà vẫn giữ được ý mình",
      "summary": "Ba bước đáp lời phản đối, bảng rủi ro, nói lại lời khách và tổng duyệt với rubric.",
      "externalUrl": "https://www.youtube.com/watch?v=lfiNFNTwFGU",
      "contentText": "> Câu hỏi của bài: **một người nghe nói \"Tourists will destroy this place.\" Bạn đáp \"No, they won't!\" hay \"You're right, let's stop\"? Có cách nào mạnh hơn cả hai không?**\n\nHọc xong bài này, bạn đáp lời phản đối theo ba bước, giải thích rủi ro bằng câu điều kiện và tổng duyệt theo rubric của đề cương *(CLO2, CLO3, CLO4, CLO6, CLO7)*.\n\n## 1. Ba bước đáp lời phản đối\n\n| Bước | Việc | Câu mẫu |\n| :--- | :--- | :--- |\n| 1. Hear it | nhắc lại ý phản đối cho đúng | So you're worried that… Is that right? |\n| 2. Accept what is true | thừa nhận phần đúng | That's a fair point. It **could** happen if… |\n| 3. Answer with a limit | nêu giới hạn hoặc bằng chứng | That's why we only… In our trial, … |\n\nĐó là lời đáp cho câu hỏi đầu bài: có. *So you're worried about large groups. That's a fair point: it* **could** *happen* **if** *fifty people* **came** *every day. That's why we take six guests, twice a week.* Chối thẳng thì mất lòng tin, đồng ý ngay thì mất ý tưởng. **Nhận phần đúng rồi nêu giới hạn** giữ được cả hai.\n\n## 2. Bảng rủi ro: ba loại điều kiện, ba thời điểm\n\n| Khi nào | Loại câu | Ví dụ |\n| :--- | :--- | :--- |\n| có thể xảy ra, đã có kế hoạch | loại 1 | If it **rains**, we**'ll move** breakfast inside. |\n| khó xảy ra, chỉ tưởng tượng | loại 2 | If a guest **got** hurt, we**'d call** the clinic five minutes away. |\n| đã xảy ra, bài học | loại 3 | If we **had checked** the bus times, nobody **would have been** late. |\n\n**Câu loại 3 rất có sức thuyết phục** trong phần *Proof*, vì nó cho thấy nhóm đã học được gì. Đừng dùng nó để đổ lỗi: nói *If* **we** *had checked*, không nói *If* **Linh** *had checked*.\n\n> [!EXAMPLE] Ví dụ 1: Hỏi đáp sau bài nói\n> **Teacher:** I like it, but isn't it a bit unfair? Mr. Bay works, and tourists take pictures of him.\n> **Linh:** **So you're worried that** guests treat him like a show. **Is that right?**\n> **Teacher:** Exactly.\n> **Linh:** **That's a fair point.** We **asked him if** he **was** comfortable with photos. He **told us to ask** him first each time, so that's now rule number one. And guests work with him; they don't just watch.\n> **Student:** What **would** you **do** if he **got** sick?\n> **Phuc:** His daughter **has been trained** as well. If neither of them **were** free, we**'d cancel** and return the money.\n> **Student:** How do you know that people will pay 15 dollars?\n> **Phuc:** **We don't know for sure yet.** All five guests in the trial paid 10, and four of them **said** that they **would pay** more. We **might start** at 12.\n> **Phân tích:** Linh nhắc lại ý phản đối trước khi đáp. Phúc phân biệt điều đã biết (năm người trả 10 đô la) với điều chưa chắc (*might start at 12*). Số liệu là giả định.\n\n## 3. Kể lại lời khách cho trung thực\n\n- **Kể đúng tỷ lệ:** *Four of the five guests said that they would come again*, không phải *Everybody loved it*.\n- **Kể cả một lời chê và cách sửa:** *One guest complained that the road was dark, so we've added lamps.*\n- **Không đổi mức chắc chắn:** khách nói *I might come back* thì đừng kể thành *She will come back*.\n\n> [!EXAMPLE] Ví dụ 2: Ba vòng tổng duyệt\n> **Vòng 1, cảnh mở đầu:** chỉ nói phần 1. Người nghe nhắm mắt rồi kể lại họ thấy, nghe, ngửi thấy gì. Thiếu giác quan nào thì thêm vào.\n> **Vòng 2, phản đối:** ba bạn đóng vai khách, hàng xóm và cán bộ địa phương. Mỗi người nêu một lời phản đối thật khó. Nhóm đáp theo ba bước, tối đa 40 giây.\n> **Vòng 3, trọn bài:** bấm giờ và chấm thử theo rubric của đề cương: nội dung 20, cấu trúc và trực quan 20, trình bày 20, ngôn ngữ 20, thời gian 5, trả lời câu hỏi 5, làm việc nhóm 10.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo VnExpress International (11/12/2026), danh sách Làng Du lịch Tốt nhất 2026 của UN Tourism có **49** làng ở **26** quốc gia, trong đó 24 làng ở châu Á: Nhật Bản có 7, Indonesia 5, Trung Quốc 4. Việt Nam đề cử năm làng, gồm Cát Cát, Măng Đen và Hữu Liên, nhưng **không làng nào** vào danh sách. Đây là bài tập tốt để nói công bằng: *Vietnam* **nominated** *five villages, but none of them* **was chosen**. **That doesn't mean** *that they aren't worth visiting.* Bạn thử thêm một câu: nếu là thành viên ban tổ chức ở một làng, *what* **would** *you* **improve** *first?*\n> Nguồn: [VnExpress International, 11/12/2026 (tiếng Anh)](https://e.vnexpress.net/news/travel/places/vietnam-absent-as-asian-neighbors-dominate-world-s-best-tourism-villages-in-2026-5155279.html)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i07_toeic6",
      "moduleId": "enh_m07",
      "itemType": "ARTICLE",
      "title": "Bài 13.3: Part 6 của TOEIC, một đề thử trọn vẹn, và đường học tiếp sau cấp độ 6",
      "summary": "Bốn loại câu trong Part 6, cách dùng một đề thi thử, đọc kết quả và kế hoạch ba tháng.",
      "externalUrl": "https://www.youtube.com/watch?v=0PpJqBIWqpI",
      "contentText": "> Câu hỏi của bài: **một chỗ trống trong e-mail: \"The meeting ...... on Friday.\" Bốn lựa chọn là was held, will be held, is held, has been held. Đọc riêng câu này có chọn được không?**\n\nHọc xong bài này, bạn làm Part 6 bằng cách đọc cả đoạn, tự tổ chức một buổi thi thử đúng điều kiện và lập kế hoạch học tiếp dựa trên kết quả *(CLO1, CLO2, CLO9)*.\n\n## 1. Part 6: câu quanh chỗ trống mới có đáp án\n\nPart 6 có **16** câu trong bốn đoạn văn, mỗi đoạn bốn chỗ trống. Trông giống Part 5, nhưng nhiều chỗ chỉ chọn được khi đọc **câu trước hoặc câu sau**.\n\n| Loại chỗ trống | Tìm manh mối ở đâu? |\n| :--- | :--- |\n| thì của động từ | ngày gửi thư, các động từ khác |\n| từ nối | quan hệ giữa câu trước và câu này |\n| từ vựng, đại từ | danh từ đã nhắc ở trên |\n| cả một câu | cả hai phía: câu trước và câu sau |\n\nĐó là lời đáp cho câu hỏi đầu bài: **không**. Nếu e-mail viết ngày thứ Tư và câu sau là *Please bring your laptop*, đáp án là *will be held*. Nếu câu sau là *Thank you all for coming*, đáp án là *was held*. Đây là câu bị động của Bài 7.1, chỉ khác là thì nằm ở chỗ khác.\n\n> Nguồn: [ETS](https://www.ets.org/toeic/about/listening-reading.html), [IIBC](https://www.iibc-global.org/english/toeic/test/lr/about/format.html), xem tháng 12/2026. Thể lệ có thể đổi, hãy xem trang chính thức trước khi đăng ký.\n\n> [!EXAMPLE] Ví dụ 1: Một đoạn kiểu Part 6\n> *To: All staff. Date: March 3*\n> *The second-floor kitchen* **(1) ......** *from March 10 to March 14. New cabinets will be installed.* **(2) ......***, you may use the kitchen on the fourth floor. Please remove your food by March 9. Anything left in the refrigerator* **(3) ......** . **(4) ......**\n> **(1)** was closed / **will be closed** / has closed\n> **(2)** However / For example / **In the meantime**\n> **(3)** throws away / **will be thrown away** / threw away\n> **(4)** *Dinner was delicious.* / **We apologize for the inconvenience.** / *The fourth floor has no kitchen.*\n> **Giải thích:** (1) thư viết ngày 3, việc ở ngày 10: tương lai. (2) trong lúc chờ. (3) đồ ăn không tự vứt: bị động. (4) câu cuối của một thông báo gây bất tiện; câu thứ ba trái với nội dung ở trên. Đoạn văn do ban biên tập tự soạn, có ba lựa chọn mỗi câu; bài thi thật có bốn.\n\n## 2. Một đề thi thử, ba lần dùng\n\n1. **Lần 1, thi thật:** 45 phút nghe, 75 phút đọc, không dừng, không tra từ, điện thoại ở phòng khác. Tô đáp án ra giấy.\n2. **Lần 2, không giờ:** ngày hôm sau làm lại những câu sai, chưa xem đáp án. Câu nào lần này đúng là do **hết giờ hoặc ẩu**, câu nào vẫn sai là do **chưa biết**.\n3. **Lần 3, sau một tháng:** nghe lại Part 3 và 4 mà không nhìn chữ, rồi nói lại từng đoạn hội thoại bằng câu tường thuật (Bài 10.1).\n\n> [!EXAMPLE] Ví dụ 2: Từ kết quả đến kế hoạch ba tháng\n> **Mai:** *My listening is fine, but I guessed the last 20 questions in Part 7.*\n> **Đọc kết quả:** vấn đề là **thời gian**, không phải từ vựng. Học thêm 600 từ sẽ không giúp nhiều bằng đọc nhanh hơn.\n> **Tháng 1:** mỗi ngày một bài Part 7 có bấm giờ, một phút cho mỗi câu.\n> **Tháng 2:** Part 5 và 6 trong 18 phút, để dành thời gian cho Part 7.\n> **Tháng 3:** hai đề thi thử, cách nhau hai tuần, và một cuộc trò chuyện tiếng Anh mỗi tuần để giữ phần nói.\n\n## 3. Bạn đã đi được bao xa?\n\nSáu cấp độ của chương trình đưa bạn từ *My name is…* đến chỗ nói được *If we had asked them first, we would have designed it differently*. Hãy mở lại bản ghi âm hoặc bài viết đầu tiên của bạn và nghe hai phút. Sau đó viết ba câu: một điều bạn **làm được** bây giờ mà trước đây không làm được, một điều vẫn khó, và một người bạn sẽ nói tiếng Anh cùng trong tháng tới.\n\n**Học gì tiếp?** Nếu cần chứng chỉ: luyện TOEIC theo kế hoạch ba tháng. Nếu cần cho nghề: đọc mỗi tuần một bài tiếng Anh **trong ngành của bạn**. Nếu chỉ muốn giữ: hai mươi phút mỗi ngày với thứ bạn thật sự thích.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Làm Part 6 như Part 5:** chỉ đọc câu có chỗ trống rồi chọn thì. Hãy đọc từ đầu đoạn, và nhìn ngày tháng.\n> **Chọn từ nối theo thói quen:** *However* hay đúng, nhưng không phải lúc nào cũng đúng. Hỏi: hai câu **trái nhau, thêm ý hay kết quả**?\n> **Làm đề mà không xem lại:** mười đề không chữa lỗi kém hơn hai đề được làm ba lần.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chọn từ nối: *The hotel is far from the station. ......, there is a free bus. (However / In addition / Therefore) / Our office moved in May. ......, please use the new address. (Although / Therefore / For example)*\n2. Đáp lời phản đối sau theo ba bước, tối đa 60 từ: *\"Your market tour will only bring noise to our street.\"*\n3. Viết ba câu điều kiện, mỗi loại một câu, về buổi chạy thử của nhóm bạn.\n4. Làm một đề thi thử đúng giờ, rồi viết kế hoạch ba tháng của bạn: vấn đề chính, ba việc theo tháng, và một người sẽ học cùng.\n\n*Đáp án: (1) However, Therefore. (2, 3, 4) Bài mở, có thể đối chiếu với các ví dụ trong bài.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Challenging someone's ideas](https://learnenglish.britishcouncil.org/free-resources/speaking/b2/challenging-someones-ideas).\n- [British Council LearnEnglish: A design presentation (listening)](https://learnenglish.britishcouncil.org/free-resources/listening/b2/design-presentation).",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i07_fc",
      "moduleId": "enh_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Dự án và luyện thi: Project and TOEIC (8 thẻ)",
      "summary": "Khung bài nói, đáp lời phản đối và TOEIC Part 6.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enh_fc07_1",
            "front": "Bảy phần của bài giới thiệu trải nghiệm",
            "back": "Scene, People, Plan, Care, Two sides, Proof, Invitation"
          },
          {
            "id": "enh_fc07_2",
            "front": "Ba bước đáp một lời phản đối",
            "back": "Nhắc lại, nhận phần đúng, nêu giới hạn hoặc bằng chứng"
          },
          {
            "id": "enh_fc07_3",
            "front": "Thừa nhận người nghe nói có lý",
            "back": "That's a fair point."
          },
          {
            "id": "enh_fc07_4",
            "front": "Bài học từ buổi chạy thử dùng câu điều kiện loại mấy?",
            "back": "Loại 3: If we had ..., we would have ..."
          },
          {
            "id": "enh_fc07_5",
            "front": "Khách nói \"I might come back.\" Kể lại cho đúng",
            "back": "She said that she might come back."
          },
          {
            "id": "enh_fc07_6",
            "front": "Part 6 của TOEIC có mấy câu, mấy đoạn?",
            "back": "16 câu, 4 đoạn"
          },
          {
            "id": "enh_fc07_7",
            "front": "Chọn thì trong Part 6: nhìn gì trước?",
            "back": "Ngày của văn bản và động từ ở các câu khác"
          },
          {
            "id": "enh_fc07_8",
            "front": "Trong lúc chờ đợi (từ nối)",
            "back": "In the meantime,"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i07_quiz",
      "moduleId": "enh_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Dự án và luyện thi: Project and TOEIC (8 câu • 10 phút)",
      "summary": "Kiểm tra khung bài nói, cách đáp lời phản đối và TOEIC Part 6.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "enh_q07_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong khung bảy phần, \"Care\" nói về điều gì?",
            "options": [
              {
                "id": "a",
                "text": "The price of the ticket"
              },
              {
                "id": "b",
                "text": "The history of the team"
              },
              {
                "id": "c",
                "text": "What guests must and mustn't do"
              },
              {
                "id": "d",
                "text": "The names of the reviewers"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Care nêu quy tắc để khách an toàn và tôn trọng người dân.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enh_q07_2",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nên kể một lời chê trong phần Proof?",
            "options": [
              {
                "id": "a",
                "text": "To show that you listened and improved something"
              },
              {
                "id": "b",
                "text": "To make the talk longer"
              },
              {
                "id": "c",
                "text": "To show that the guest was wrong"
              },
              {
                "id": "d",
                "text": "To say sorry to the teacher"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kể lời chê kèm cách sửa làm người nghe tin hơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enh_q07_3",
            "type": "SINGLE_CHOICE",
            "content": "Người nghe nói: \"Your tour is too expensive for students.\" Câu mở đầu nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "No, it isn't."
              },
              {
                "id": "b",
                "text": "So you're worried about the price for students. That's a fair point."
              },
              {
                "id": "c",
                "text": "Then don't come."
              },
              {
                "id": "d",
                "text": "You're right. We'll cancel the tour."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nhắc lại ý và nhận phần đúng trước khi đáp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enh_q07_4",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: If we ...... the owner first, he wouldn't have been angry.",
            "options": [
              {
                "id": "a",
                "text": "asked"
              },
              {
                "id": "b",
                "text": "would have asked"
              },
              {
                "id": "c",
                "text": "have asked"
              },
              {
                "id": "d",
                "text": "had asked"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Quá khứ không có thật: had + phân từ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enh_q07_5",
            "type": "SINGLE_CHOICE",
            "content": "TOEIC: \"The elevator is being repaired. ......, please use the stairs.\" Từ nối nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Although"
              },
              {
                "id": "b",
                "text": "For example"
              },
              {
                "id": "c",
                "text": "In contrast"
              },
              {
                "id": "d",
                "text": "In the meantime"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Trong lúc đang sửa thì dùng cầu thang.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enh_q07_6",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: E-mail, May 2: \"The workshop ...... on April 28. Thank you to everyone who came.\" Chọn dạng đúng.",
            "options": [
              {
                "id": "a",
                "text": "will be held"
              },
              {
                "id": "b",
                "text": "is being held"
              },
              {
                "id": "c",
                "text": "was held"
              },
              {
                "id": "d",
                "text": "holds"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thư viết sau ngày 28/4 và có lời cảm ơn người đã đến: quá khứ, bị động.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enh_q07_7",
            "type": "SINGLE_CHOICE",
            "content": "Buổi chạy thử có 6 khách: 3 người nói \"I'd come again\", 2 người nói \"I might come again\", 1 người nói không. Câu báo cáo nào trung thực nhất?",
            "options": [
              {
                "id": "a",
                "text": "Half of the guests said that they would come again, and two said that they might."
              },
              {
                "id": "b",
                "text": "Everybody loved it and will come again."
              },
              {
                "id": "c",
                "text": "Five guests will come again."
              },
              {
                "id": "d",
                "text": "Nobody was sure about anything."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giữ đúng tỷ lệ 3 trên 6 và đúng mức chắc chắn would, might.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enh_q07_8",
            "type": "SINGLE_CHOICE",
            "content": "Mai làm sai 12 câu Part 7. Hôm sau làm lại không bấm giờ, đúng 10 câu trong số đó. Mai nên luyện gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Pronunciation of final sounds"
              },
              {
                "id": "b",
                "text": "Reading faster with a timer"
              },
              {
                "id": "c",
                "text": "Only new vocabulary"
              },
              {
                "id": "d",
                "text": "Nothing, the test was unfair"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Không bấm giờ thì làm được, vậy vấn đề là tốc độ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Dự án và luyện thi"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i07_present",
      "moduleId": "enh_m07",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 3, thuyết trình nhóm (30%): Giới thiệu một buổi trải nghiệm địa phương",
      "summary": "Tuần 7: trình bày và trả lời câu hỏi, chấm theo rubric thuyết trình nhóm của đề cương.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-0 (không dùng AI khi trình bày và trả lời câu hỏi).** Phần chuẩn bị theo mức AI-1 của Bài tập 2. Trong lúc trình bày, không đọc từ màn hình điện thoại, không dùng công cụ dịch hay AI để trả lời.\n\n## Yêu cầu\n\nTuần 7, cả nhóm **giới thiệu buổi trải nghiệm của mình bằng tiếng Anh** trước lớp *(CLO3, CLO4, CLO5, CLO6, CLO7, CLO8)*. Trong đề cương, phần này chiếm 30% điểm học phần. Thời lượng gợi ý là **8 phút trình bày và 4 phút hỏi đáp**; hãy theo thời lượng giảng viên của bạn quy định nếu khác.\n\n1. **Theo khung bảy phần** của Bài 13.1: *Scene, People, Plan, Care, Two sides, Proof, Invitation*.\n2. **Mọi thành viên đều nói**, thời gian gần bằng nhau.\n3. **Trang chiếu** tối đa 8 trang, mỗi trang khoảng 15 từ, có hình từ buổi chạy thử (đã xin phép) và một bảng rủi ro dễ đọc.\n4. **Trả lời ít nhất ba câu hỏi** của người nghe, do ít nhất hai thành viên trả lời, có một lời phản đối được đáp theo ba bước của Bài 13.2.\n5. **Đặt ít nhất một câu hỏi** cho một nhóm khác.\n\n**Trước buổi trình bày, hãy tự kiểm tra:** đã tổng duyệt ba lần và bấm giờ chưa, ai cũng giải thích được từ trong phần của mình chưa, có bản dự phòng của trang chiếu chưa.\n\n**Cách nộp:** dán đường dẫn đến trang chiếu và video tổng duyệt hoặc video buổi trình bày (cho phép xem, chỉ quay người đã đồng ý). Người tự học ngoài trường có thể trình bày một mình trong 3 phút và nộp video.",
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
      "classId": "public_lms_english_078170",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enh_i07_final_quiz",
      "moduleId": "enh_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Anh văn cấp độ 6 (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi thi trắc nghiệm cuối kỳ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "enh_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Lunch ...... in the garden tomorrow if the weather is good.",
            "options": [
              {
                "id": "a",
                "text": "will serve"
              },
              {
                "id": "b",
                "text": "is serving"
              },
              {
                "id": "c",
                "text": "will be served"
              },
              {
                "id": "d",
                "text": "was served"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Bữa trưa được phục vụ, ở tương lai: will be served.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enh_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: She isn't from here, ...... ?",
            "options": [
              {
                "id": "a",
                "text": "is she"
              },
              {
                "id": "b",
                "text": "isn't she"
              },
              {
                "id": "c",
                "text": "does she"
              },
              {
                "id": "d",
                "text": "she is"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Câu phủ định thì đuôi khẳng định: is she?",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enh_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "Do you know what time does it start?"
              },
              {
                "id": "b",
                "text": "Do you know what time it starts?"
              },
              {
                "id": "c",
                "text": "Do you know what time starts it?"
              },
              {
                "id": "d",
                "text": "Do you know what time is it start?"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Trong câu gián tiếp không đảo ngữ và không dùng does.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enh_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Ở bảo tàng này, vé miễn phí cho sinh viên. Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Students mustn't pay."
              },
              {
                "id": "b",
                "text": "Students had better pay."
              },
              {
                "id": "c",
                "text": "Students must pay."
              },
              {
                "id": "d",
                "text": "Students don't have to pay."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Không cần trả tiền: don't have to. Mustn't là bị cấm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enh_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Remember ...... the oven before you leave.",
            "options": [
              {
                "id": "a",
                "text": "turning off"
              },
              {
                "id": "b",
                "text": "turn off"
              },
              {
                "id": "c",
                "text": "turned off"
              },
              {
                "id": "d",
                "text": "to turn off"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Remember to do: nhớ để làm một việc sắp tới.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enh_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: This soup ...... like fish, but there's no fish in it!",
            "options": [
              {
                "id": "a",
                "text": "is tasting"
              },
              {
                "id": "b",
                "text": "tasting"
              },
              {
                "id": "c",
                "text": "tastes"
              },
              {
                "id": "d",
                "text": "taste"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Động từ giác quan ở nghĩa trạng thái dùng thì đơn: it tastes.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enh_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Cảnh sát hỏi: \"Where were you last night?\" Kể lại câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "He asked me where I had been the night before."
              },
              {
                "id": "b",
                "text": "He asked me where was I the night before."
              },
              {
                "id": "c",
                "text": "He asked me where did I was the night before."
              },
              {
                "id": "d",
                "text": "He told me where I had been the night before."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Asked + từ hỏi + chủ ngữ + động từ lùi thì.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enh_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: If I ...... more time, I'd learn to play the piano.",
            "options": [
              {
                "id": "a",
                "text": "have"
              },
              {
                "id": "b",
                "text": "had"
              },
              {
                "id": "c",
                "text": "would have"
              },
              {
                "id": "d",
                "text": "have had"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Điều kiện loại 2, không có thật ở hiện tại: had.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enh_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "\"If you had told me, I would have helped.\" Câu này có nghĩa gì?",
            "options": [
              {
                "id": "a",
                "text": "You told me, and I helped."
              },
              {
                "id": "b",
                "text": "You told me, but I didn't help."
              },
              {
                "id": "c",
                "text": "You didn't tell me, so I didn't help."
              },
              {
                "id": "d",
                "text": "You will tell me, and I will help."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Loại 3 nói về quá khứ không xảy ra ở cả hai vế.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enh_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: We climbed ...... Mount Fuji last summer.",
            "options": [
              {
                "id": "a",
                "text": "the"
              },
              {
                "id": "b",
                "text": "a"
              },
              {
                "id": "c",
                "text": "an"
              },
              {
                "id": "d",
                "text": "(không có mạo từ)"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tên một ngọn núi không dùng the; tên sông, đại dương thì có.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enh_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: \"I've never eaten durian.\" \"...... . Shall we try it?\"",
            "options": [
              {
                "id": "a",
                "text": "Neither have I"
              },
              {
                "id": "b",
                "text": "So have I"
              },
              {
                "id": "c",
                "text": "Neither do I"
              },
              {
                "id": "d",
                "text": "Neither I have"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Câu có never là phủ định, trợ động từ have: Neither have I.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enh_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Đèn nhà Lan tắt, xe không có, gọi không ai trả lời. Câu nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "She must be at home."
              },
              {
                "id": "b",
                "text": "She can't be at home."
              },
              {
                "id": "c",
                "text": "She mustn't be at home."
              },
              {
                "id": "d",
                "text": "She has to be at home."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bằng chứng cho thấy gần như chắc là không: can't be.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enh_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Bạn viết bài luận hai mặt. Câu nào nối đúng hai ý?",
            "options": [
              {
                "id": "a",
                "text": "Although cameras cost money, but they help the police."
              },
              {
                "id": "b",
                "text": "Although cameras cost money, they help the police."
              },
              {
                "id": "c",
                "text": "Despite cameras cost money, they help the police."
              },
              {
                "id": "d",
                "text": "Cameras cost money, although but they help."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Although + mệnh đề, không thêm but.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enh_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Người nói: \"I see your point, but have you thought about the cost?\" Người này muốn gì?",
            "options": [
              {
                "id": "a",
                "text": "The idea is perfect."
              },
              {
                "id": "b",
                "text": "The price is too low."
              },
              {
                "id": "c",
                "text": "There may be a problem with the price."
              },
              {
                "id": "d",
                "text": "They didn't hear the idea."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ý chính sau but: lo về chi phí.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enh_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Dear guests, the hotel pool ...... from June 1 to June 5. We are sorry for any trouble this may cause.\" Thư gửi ngày 25/5. Chọn dạng đúng.",
            "options": [
              {
                "id": "a",
                "text": "was closed"
              },
              {
                "id": "b",
                "text": "has been closed"
              },
              {
                "id": "c",
                "text": "closes it"
              },
              {
                "id": "d",
                "text": "will be closed"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Thư viết trước ngày đóng cửa: tương lai, bị động.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enh_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"The village has only 40 houses, yet last year it received 90,000 visitors. Some families have opened guesthouses; others have moved away because of the noise.\" Đoạn văn cho thấy điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Tourism has had both good and bad effects."
              },
              {
                "id": "b",
                "text": "Tourism has helped every family."
              },
              {
                "id": "c",
                "text": "Nobody lives in the village now."
              },
              {
                "id": "d",
                "text": "The village needs more visitors."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Có gia đình được lợi, có gia đình dọn đi: hai mặt.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enh_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Bạn không đồng ý với bạn cùng nhóm. Câu nào vừa rõ vừa lịch sự?",
            "options": [
              {
                "id": "a",
                "text": "I see what you mean, but I'm not sure it would be safe."
              },
              {
                "id": "b",
                "text": "You're wrong."
              },
              {
                "id": "c",
                "text": "Whatever you say."
              },
              {
                "id": "d",
                "text": "That's a silly idea."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nhận ý của bạn trước, rồi nêu lý do không đồng ý.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enh_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Our night walk costs 12 dollars for adults and half price for children under 12. Groups of five or more pay 10 dollars less in total.\" Ba người lớn và hai trẻ 8 tuổi trả bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "48 dollars"
              },
              {
                "id": "b",
                "text": "38 dollars"
              },
              {
                "id": "c",
                "text": "50 dollars"
              },
              {
                "id": "d",
                "text": "60 dollars"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "3 × 12 + 2 × 6 = 48, nhóm năm người bớt 10, còn 38.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enh_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Một khách viết đánh giá: \"The guide was kind, but we waited an hour for the boat.\" Bạn là chủ dịch vụ. Trả lời nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "One hour isn't long."
              },
              {
                "id": "b",
                "text": "Please delete your review."
              },
              {
                "id": "c",
                "text": "Thank you for telling us. We're sorry about the wait. We now check the boat times every morning."
              },
              {
                "id": "d",
                "text": "Thank you for your five stars!"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Cảm ơn, xin lỗi đúng việc và nói đã sửa thế nào.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enh_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Khách nước ngoài muốn chụp ảnh các cụ già trong làng. Bạn hướng dẫn họ thế nào?",
            "options": [
              {
                "id": "a",
                "text": "You don't have to be polite here."
              },
              {
                "id": "b",
                "text": "Take as many as you like."
              },
              {
                "id": "c",
                "text": "You must take their picture."
              },
              {
                "id": "d",
                "text": "Please ask them first. If they say no, we shouldn't take the picture."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hỏi ý kiến người được chụp là cách tôn trọng họ.",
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
      "id": "enh_ann_welcome",
      "classId": "public_lms_english_078170",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Anh văn cấp độ 6 (078170)!",
      "content": "Khóa học có 6 unit (7 đến 12) và phần dự án trong 8 tuần, bám theo đề cương 078170 và học song song với giáo trình Personal Best B1+, Book B. Nếu bạn chưa vững các thì kể chuyện, hiện tại hoàn thành và câu điều kiện, hãy học khóa Anh văn cấp độ 5 trước. Hãy đọc bài hướng dẫn học, chuẩn bị tai nghe, rồi vào Unit 7 và đọc to mọi câu ví dụ. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài, bằng tiếng Việt hoặc tiếng Anh.",
      "isPinned": true,
      "createdAt": "2026-12-26T12:00:00Z"
    }
  ]
}
ENH_SEED_JSON;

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
