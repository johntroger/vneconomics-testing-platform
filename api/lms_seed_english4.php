<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Anh văn cấp độ 4 (078168)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/englishLevel4LmsSeed.ts (8 modules, 43 published items).
 */

function ensureEnglishLevel4FreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_english_078168';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['ene_i07_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'ENE_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_english_078168",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "078168",
    "title": "Anh văn cấp độ 4 (078168) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 078168 (3 tín chỉ, 8 tuần), trình độ B1. Gồm 21 bài giảng ngắn, 21 video, 68 flashcard, 104 câu trắc nghiệm và 3 bài tập. Nối tiếp Anh văn cấp độ 3, nội dung đi từ đời sống thành phố, ẩm thực, tiền bạc và mua sắm, thể thao, nhà cửa đến con người và các mối quan hệ, rồi kết thúc bằng dự án đề xuất cải tiến dựa trên số liệu và chiến lược cho cả bài thi TOEIC. Phần giải thích có ba thứ tiếng, phần tiếng Anh cần học giữ nguyên.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "ENGL04",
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
          "topic": "Unit 7 và Unit 8",
          "activity": "Bài 7.1 đến 8.2, flashcard và Quiz Unit 7. Bắt đầu hồ sơ bốn kỹ năng và sổ lỗi."
        },
        {
          "week": "Tuần 2 (25g)",
          "topic": "Unit 8 và Unit 9, giới thiệu dự án",
          "activity": "Bài 8.3 đến 9.2 và Quiz Unit 8. Lập nhóm, học cách dùng AI đúng mức, chọn nơi hoặc dịch vụ muốn cải tiến."
        },
        {
          "week": "Tuần 3 (25g)",
          "topic": "Unit 9 và Unit 10, kiểm tra giữa kỳ",
          "activity": "Bài 9.3 đến 10.1, Quiz Unit 9 và bài luyện giữa kỳ (20%). Khảo sát lần 1, báo cáo dự án và lập bảng theo dõi."
        },
        {
          "week": "Tuần 4 (17g)",
          "topic": "Unit 10 và Unit 11",
          "activity": "Bài 10.2 đến 11.1 và Quiz Unit 10. Làm bản mẫu và cho người dùng thử."
        },
        {
          "week": "Tuần 5 (25g)",
          "topic": "Unit 11 và Unit 12, góp ý bản mẫu",
          "activity": "Bài 11.2 đến 12.2 và Quiz Unit 11. Khảo sát lần 2, nộp Bài tập 2."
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
        "title": "Đề xuất cải tiến một nơi hoặc dịch vụ có thật bằng số liệu, trình bày bằng tiếng Anh",
        "description": "Nhóm chọn một nơi hoặc dịch vụ đang có, khảo sát người dùng, tìm nguyên nhân, làm bản mẫu cải tiến, cho dùng thử, so sánh số liệu trước và sau rồi thuyết phục người có quyền quyết định, tất cả bằng tiếng Anh B1.",
        "deliverables": [
          "Hồ sơ bốn kỹ năng cá nhân và sổ lỗi (Tuần 1 đến 6)",
          "Bản mẫu, số liệu trước và sau, bảng theo dõi của nhóm (Tuần 2 đến 5)",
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
          "name": "British Council: Passives",
          "url": "https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/passives",
          "category": "Ngữ pháp"
        },
        {
          "name": "British Council: Reported speech",
          "url": "https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/reported-speech-statements",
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
      "id": "ene_m00",
      "classId": "public_lms_english_078168",
      "title": "Tổng quan & Định hướng học tập (078168)",
      "description": "Lộ trình 8 tuần (150 giờ), giáo trình, cách học mỗi ngày và cách đánh giá.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "ene_m01",
      "classId": "public_lms_english_078168",
      "title": "Unit 7: City living (Sống ở thành phố)",
      "description": "Tuần 1 • CLO1 đến CLO4 • Thành phố, đi lại, hiện tại hoàn thành với already, just, yet, for, since và bài luận nêu ý kiến",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "ene_m02",
      "classId": "public_lms_english_078168",
      "title": "Unit 8: Food for thought (Chuyện ăn uống)",
      "description": "Tuần 1 và 2 • CLO1 đến CLO4 • Too và enough, đọc quét, từ nối tương phản, have to và can't, lời mời",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "ene_m03",
      "classId": "public_lms_english_078168",
      "title": "Unit 9: Money and shopping (Tiền bạc và mua sắm)",
      "description": "Tuần 2 và 3 • CLO1 đến CLO4 • Used to, nghe thái độ, câu bị động, e-mail khiếu nại và bài luyện giữa kỳ",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "ene_m04",
      "classId": "public_lms_english_078168",
      "title": "Unit 10: Sports and fitness (Thể thao và sức khỏe)",
      "description": "Tuần 3 và 4 • CLO1 đến CLO4, CLO8 • Quá khứ hoàn thành, đưa ví dụ, câu tường thuật và hỏi thông tin dịch vụ",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "ene_m05",
      "classId": "public_lms_english_078168",
      "title": "Unit 11: At home (Ở nhà)",
      "description": "Tuần 4 và 5 • CLO1 đến CLO5, CLO7, CLO8 • -ing hay to, việc nhà, mạo từ, trật tự tính từ, mô tả nhà và bản mẫu dự án",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "ene_m06",
      "classId": "public_lms_english_078168",
      "title": "Unit 12: People and relationships (Con người và các mối quan hệ)",
      "description": "Tuần 5 và 6 • CLO1 đến CLO5, CLO7, CLO9 • Mệnh đề quan hệ, số xấp xỉ, cách dùng -ing và to, lời cảm ơn và hồ sơ bốn kỹ năng",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "ene_m07",
      "classId": "public_lms_english_078168",
      "title": "Dự án và luyện thi: Đề xuất cải tiến, TOEIC",
      "description": "Tuần 6 đến 8 • CLO1 đến CLO9 • Đề xuất dựa trên số liệu, đáp phản biện, ngân sách thời gian và sổ lỗi TOEIC, đề tổng hợp",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i00_guide",
      "moduleId": "ene_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 8 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 078168, cách học mỗi buổi và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn nói được về thay đổi của thành phố, món ăn và quy định, tiền bạc và mua sắm, thể thao, nhà cửa và các mối quan hệ, viết bài nêu ý kiến và e-mail khiếu nại, kể lại lời người khác và **đề xuất một cải tiến có số liệu bằng tiếng Anh**. Trình độ đích là **B1** theo khung CEFR, có chiến lược cho cả bài thi TOEIC. Bạn nên học xong Anh văn cấp độ 3 trước, vì khóa này coi như bạn đã biết hiện tại hoàn thành cơ bản, quá khứ tiếp diễn và câu điều kiện.\n\nKhóa học bám theo đề cương **Anh văn cấp độ 4 (078168)**, 3 tín chỉ, **150 giờ**: 90 giờ có hướng dẫn (trên lớp và trực tuyến) và 60 giờ tự học, trong 8 tuần.\n\n**Tài liệu theo đề cương:**\n\n- Bess Bradfield, Graham Fruen, Elizabeth Walter, Kate Woodford (2022), *Personal Best B1 Book B: Student's Book & Workbook combined edition*, Richmond. Đây là giáo trình chính, bạn cần có sách.\n- Bo Arbogast (2001), *TOEIC Official Test-Preparation Guide*. Sách in trước khi bài thi đổi cấu trúc, nên chỉ dùng để luyện kỹ năng.\n- Lin Lougheed (2023), *600 Essential Words for the TOEIC*.\n\nBài giảng, ví dụ, bài đọc và câu hỏi trong khóa này do ban biên tập **tự soạn**, theo cùng chủ điểm và thứ tự với giáo trình, không chép từ sách. Đầu mỗi bài có ghi trang sách để bạn học song song.\n\n**Về ngôn ngữ:** phần giải thích có ba thứ tiếng. Phần tiếng Anh cần học (từ vựng, câu mẫu, bài đọc, lựa chọn trả lời) giữ nguyên bằng tiếng Anh ở cả ba bản. Khi đã quen, hãy thử chuyển giao diện sang tiếng Anh.\n\n## 2. Học mỗi buổi thế nào?\n\n1. **Đọc câu hỏi đầu bài** và thử trả lời trong một phút.\n2. **Xem video** một lần không phụ đề, rồi một lần có phụ đề tiếng Anh.\n3. **Đọc to** mọi câu ví dụ, ít nhất hai lần. Mắt đọc mà miệng không nói thì khó nói được khi cần.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n6. **Nói với một người thật** ít nhất một lần mỗi tuần: bạn cùng nhóm, giảng viên hoặc câu lạc bộ tiếng Anh.\n\n**Lịch 8 tuần:** tuần 1 học Unit 7 và 8; tuần 2 Unit 8 và 9; tuần 3 Unit 9 và 10, kiểm tra giữa kỳ; tuần 4 Unit 10 và 11; tuần 5 Unit 11 và 12; tuần 6 Unit 12 và ôn tập; tuần 7 thuyết trình sản phẩm; tuần 8 thi cuối kỳ. Dự án nhóm bắt đầu từ tuần 2.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Giữa kỳ, trắc nghiệm | 20% | Quiz từng unit và bài luyện giữa kỳ ở Unit 9 |\n| Thuyết trình nhóm | 30% | Bài tập 2 (chuẩn bị) và Bài tập 3 |\n| Cuối kỳ, trắc nghiệm | 50% | Đề tổng hợp cuối khóa để luyện, bài thi thật do nhà trường tổ chức |\n\nĐiểm tổng kết **trên hệ thống** gồm ba phần: quiz 50%, bài tập 30% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Đề cương yêu cầu dự **ít nhất 80%** số buổi và đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn nguyên tắc để tiến bộ nhanh\n\n- **Sai là bình thường.** Người nghe cần hiểu bạn, không chấm điểm bạn. Ghi lại lỗi và sửa từng lỗi một.\n- **Ít mà đều.** Hai mươi lăm phút mỗi ngày tốt hơn ba giờ vào Chủ nhật.\n- **Dùng AI như người hướng dẫn, không phải người làm thay.** Mỗi bài tập có ghi mức dùng AI được phép.\n- **Tôn trọng mọi người.** Đi học đúng giờ, nghe bạn nói hết câu, và không chê phát âm của ai.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i00_bc",
      "moduleId": "ene_m00",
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
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i00_ets",
      "moduleId": "ene_m00",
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
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i01_city",
      "moduleId": "ene_m01",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Thành phố của bạn đã thay đổi thế nào, và thay đổi từ khi nào?",
      "summary": "Từ vựng thành phố, hiện tại hoàn thành với already, just, yet, for và since.",
      "externalUrl": "https://www.youtube.com/watch?v=E4UlJwhR6M0",
      "contentText": "> Câu hỏi của bài: **bạn nói \"I live in Da Nang since 2020.\" Người nghe hiểu, nhưng câu này sai một chỗ. Chỗ nào?**\n\nHọc xong bài này, bạn tả một thành phố, nói việc gì vừa xong, đã xong hay chưa xong, và nói một tình trạng kéo dài từ quá khứ đến nay *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 7A và 7C, trang 58, 59, 62 và 63.*\n\n## 1. Trong thành phố có gì?\n\n| Nhóm | Từ | Nghĩa |\n| :--- | :--- | :--- |\n| Đường phố | sidewalk, crosswalk, traffic light, parking lot | vỉa hè, vạch qua đường, đèn giao thông, bãi đỗ xe |\n| Nơi chung | square, bench, fountain, statue | quảng trường, ghế dài, đài phun nước, tượng |\n| Công trình | skyscraper, bridge, apartment building | nhà chọc trời, cầu, chung cư |\n| Khu vực | downtown, suburb, neighborhood | trung tâm, ngoại ô, khu dân cư |\n| Tính từ | crowded, lively, polluted, walkable | đông đúc, nhộn nhịp, ô nhiễm, dễ đi bộ |\n\n**Downtown đi không có to the:** *Let's go* **downtown**. Còn *suburb* thường ở số nhiều: *They live* **in the suburbs**.\n\n## 2. Already, just và yet\n\nHiện tại hoàn thành (**have/has + phân từ quá khứ**) nối quá khứ với hiện tại. Ba từ nhỏ dưới đây cho biết việc đó ở giai đoạn nào.\n\n| Từ | Ý nghĩa | Vị trí | Ví dụ |\n| :--- | :--- | :--- | :--- |\n| just | vừa mới xong | trước phân từ | They**'ve just opened** a new park. |\n| already | xong rồi, sớm hơn dự kiến | trước phân từ | I**'ve already been** there twice. |\n| yet (phủ định) | chưa, nhưng có thể sẽ | cuối câu | The bridge **isn't** open **yet**. |\n| yet (câu hỏi) | đã … chưa? | cuối câu | **Have** you **tried** the new bus **yet**? |\n\n**Có mốc thời gian đã kết thúc thì dùng quá khứ đơn:** *They opened the park* **last week**, không nói *They have opened the park last week*.\n\n## 3. For và since: bao lâu và từ khi nào\n\n| for + khoảng thời gian | since + điểm bắt đầu |\n| :--- | :--- |\n| for ten minutes | since 8 o'clock |\n| for three years | since 2023 |\n| for a long time | since I was a child |\n\nĐó là lời đáp cho câu hỏi đầu bài: việc sống ở Đà Nẵng bắt đầu năm 2020 và **vẫn đang đúng**, nên động từ phải ở hiện tại hoàn thành: *I***'ve lived** *in Da Nang* **since** *2020*. Hiện tại đơn (*I live in Da Nang*) chỉ nói tình trạng bây giờ, không nói được bao lâu.\n\n- **Hỏi độ dài:** *How long have you known her?* Không nói *How long do you know her?*\n- **Hết rồi thì quá khứ đơn:** *I* **lived** *in Hue for two years* (giờ không sống ở đó nữa).\n- **Since đi với quá khứ đơn ở mệnh đề sau:** *I've loved this city since I* **moved** *here*.\n\n> [!EXAMPLE] Ví dụ 1: Hai người hàng xóm cũ gặp lại\n> **Mrs. Hoa:** Tim! **Have** you **come** back to live here?\n> **Tim:** Just for a month. I **haven't been** back **since** 2019. Everything looks different!\n> **Mrs. Hoa:** It is. They**'ve already built** two skyscrapers near the square. And they**'ve just finished** the new sidewalk.\n> **Tim:** What about the old market?\n> **Mrs. Hoa:** They **haven't changed** it **yet**. I**'ve bought** fish from the same woman **for** thirty years.\n> **Tim:** **Has** the metro **reached** this neighborhood **yet**?\n> **Mrs. Hoa:** Not yet. They **promised** it in 2022, and we're still waiting!\n> **Phân tích:** câu cuối dùng promised vì có mốc 2022. Các câu còn lại nói kết quả thấy được lúc này nên dùng hiện tại hoàn thành.\n\n> [!EXAMPLE] Ví dụ 2: Đổi từ since sang for\n> Bây giờ là 3 giờ chiều, năm 2026.\n> *I've been here* **since 1 p.m.** = *I've been here* **for two hours**.\n> *She's worked downtown* **since 2021**. = *She's worked downtown* **for five years**.\n> **Mẹo:** sau for là thứ **đếm được bằng đồng hồ hoặc lịch** (hai giờ, năm năm). Sau since là một **điểm** bạn có thể chỉ vào trên lịch.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i01_commute",
      "moduleId": "ene_m01",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Nghe thông báo tàu xe, làm sao bắt đúng con số?",
      "summary": "Từ vựng đi lại, nghe dữ kiện và số liệu, âm t cuối từ và nói về quãng đường đi làm.",
      "externalUrl": "https://www.youtube.com/watch?v=RQ0Qqarel-U",
      "contentText": "> Câu hỏi của bài: **loa ga báo: \"The 8:15 train will leave at 8:50 from platform 5, not platform 9.\" Bạn cần nhớ mấy con số trong bốn con số vừa nghe?**\n\nHọc xong bài này, bạn kể về việc đi lại hằng ngày, nghe và ghi đúng giờ, giá, số chuyến, và nhận ra âm t cuối từ khi nó gần như biến mất *(CLO1, CLO2)*.\n\n*Dùng cùng giáo trình, bài 7B, trang 60 và 61.*\n\n## 1. Từ vựng đi lại\n\n| Cụm từ | Nghĩa |\n| :--- | :--- |\n| commute (to work) | đi lại hằng ngày giữa nhà và chỗ làm |\n| get on / get off (the bus) | lên / xuống xe buýt, tàu |\n| get in / get out of (a taxi) | lên / xuống xe con |\n| rush hour, traffic jam | giờ cao điểm, kẹt xe |\n| fare, route, platform | tiền vé, tuyến, sân ga |\n| change (trains), miss (the bus) | chuyển tàu, lỡ xe |\n| be delayed, run every 10 minutes | bị trễ, cứ 10 phút có một chuyến |\n\n**Get on hay get in?** Xe mà bạn **đứng thẳng và đi lại được** bên trong (xe buýt, tàu, máy bay) thì dùng *on / off*. Xe phải cúi người chui vào (ô tô, taxi) thì dùng *in / out of*. Với xe đạp và xe máy cũng nói *get on*.\n\n- **It takes:** *It* **takes me** *40 minutes* **to get** *to work.* Không nói *I take 40 minutes to work*.\n- **By và on:** *I go* **by bus**, **by bike**, **on foot**. Sau *by* không có *a* hay *the*.\n\n## 2. Nghe dữ kiện và số liệu\n\n1. **Trước khi nghe:** xác định loại thông tin cần tìm: giờ, giá, số tuyến hay khoảng cách. Viết sẵn đơn vị: *...... minutes, ...... dollars*.\n2. **Trong khi nghe:** bám vào **từ đứng cạnh con số** (*leave, arrive, platform, fare*), không ghi mọi con số.\n3. **Cẩn thận với lời sửa:** *not…, but… / instead of… / it was …, but now it's…* Con số sau cùng thường mới là con số đúng.\n\nĐó là lời đáp cho câu hỏi đầu bài: bạn chỉ cần **hai** con số, *8:50* và *platform 5*. Số 8:15 chỉ là **tên** của chuyến tàu, còn platform 9 bị phủ định bằng *not*.\n\n| Dễ nhầm | Cách phân biệt |\n| :--- | :--- |\n| thirteen / thirty | thir**TEEN** nhấn cuối, đọc dài / **THIR**ty nhấn đầu, đọc ngắn |\n| 8:15 / 8:50 | eight fif**TEEN** / eight **FIF**ty |\n| a half / a quarter | half past eight = 8:30; a quarter past eight = 8:15; a quarter to nine = 8:45 |\n\n## 3. Âm t cuối từ\n\nKhi một từ tận cùng bằng **t** và từ sau bắt đầu bằng phụ âm, người bản ngữ thường **không bật** âm t: *nex(t) stop, las(t) week, don'(t) know, mos(t) people*. Khi từ sau bắt đầu bằng nguyên âm, t nối sang: *get‿off, about‿eight*. Đừng chờ nghe rõ từng chữ; hãy dựa vào ngữ cảnh.\n\n> [!EXAMPLE] Ví dụ 1: Phỏng vấn nhanh về đường đi làm\n> **Reporter:** Excuse me. How do you get to work?\n> **Bao:** First I ride my motorcycle to the station. That **takes** about ten minutes. Then I **get on** the train.\n> **Reporter:** And how long is the train ride?\n> **Bao:** **Twenty-five** minutes, if it isn't **delayed**. Then I walk for five minutes.\n> **Reporter:** So it's forty minutes in all. **How long have you done** this?\n> **Bao:** **Since** March. Before that, I **drove**, and it **took** me an hour and ten minutes in **rush hour**.\n> **Kiểm tra số:** 10 + 25 + 5 = 40 phút, tiết kiệm 30 phút mỗi lượt so với 70 phút trước đây.\n\n> [!EXAMPLE] Ví dụ 2: Đọc to rồi điền bốn chỗ trống\n> *\"Attention, please. Route 14 is closed today because of the marathon. Please take route 40 instead. Buses run every 15 minutes until 10 p.m. The fare is still 50 cents. If you're going to the airport, get off at Green Square and change to the express bus. We're sorry for the trouble.\"*\n> **Câu hỏi:** *Take route ...... . Buses run every ...... minutes. The last bus is at ...... p.m. For the airport, get off at ...... .*\n> **Đáp án:** *40, 15, 10, Green Square.*\n> **Bẫy:** fourteen và forty nghe rất giống nhau, và tuyến 14 lại là tuyến **đang đóng**.\n\n> [!TIP] Góc nhìn Việt Nam\n> Từ ngày 1/7/2026, Hà Nội thí điểm vùng phát thải thấp tại phường Hoàn Kiếm. Theo báo Lao Động (22/12/2026), sau gần sáu tháng, số xe trên 16 chỗ đi vào các tuyến bị hạn chế trong giờ cao điểm **giảm 74%**, và sáu tuyến buýt đã chuyển từ xe chạy dầu sang xe điện. Từ 1/1/2027, thành phố mở rộng thí điểm. Hãy thử kể lại bằng tiếng Anh: *Hanoi* **has had** *a low-emission zone* **since** *July 2026. Six bus routes* **have already changed** *to electric buses.*\n> Nguồn: [Báo Lao Động, 22/12/2026](https://news.laodong.vn/xa-hoi/ha-noi-thong-tin-ve-viec-mo-rong-thi-diem-vung-phat-thai-thap-trong-vanh-dai-1-1821031.ldo)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i01_opinion",
      "moduleId": "ene_m01",
      "itemType": "ARTICLE",
      "title": "Bài 7.3: Viết bài nêu ý kiến để người khác thật sự bị thuyết phục",
      "summary": "Bài luận ý kiến bốn đoạn, cách nêu và bảo vệ ý kiến, từ nối và bài mẫu.",
      "externalUrl": "https://www.youtube.com/watch?v=dlh7Yl_i0Wg",
      "contentText": "> Câu hỏi của bài: **một bài luận viết \"In my opinion\" sáu lần nhưng không có ví dụ nào. Vì sao bài đó yếu?**\n\nHọc xong bài này, bạn viết bài luận 120 đến 150 từ nêu ý kiến về một vấn đề của thành phố, có hai lý do, ví dụ và một đề xuất *(CLO1, CLO3, CLO4)*.\n\n*Dùng cùng giáo trình, bài 7D, trang 64 và 65.*\n\n## 1. Nêu ý kiến, và nêu nó mạnh đến đâu\n\n| Mức | Cách nói |\n| :--- | :--- |\n| Vừa phải | I think (that)… / In my opinion, … / It seems to me that… |\n| Mạnh | I strongly believe that… / I'm sure that… / There's no doubt that… |\n| Thận trọng | I'm not sure, but… / It might be a good idea to… |\n| Ý của người khác | Some people say that… / Others argue that… |\n\n- **According to** chỉ dùng cho **nguồn khác**, không dùng cho mình: *According to the mayor, …* chứ không phải *According to me, …*\n- **In my opinion** đã là \"tôi nghĩ\", nên không viết *In my opinion, I think…*\n\n## 2. Bốn đoạn của bài luận\n\n| Đoạn | Việc cần làm | Câu mẫu |\n| :---: | :--- | :--- |\n| 1 | Nêu vấn đề và ý kiến | In recent years, … has become a serious problem. I believe that… |\n| 2 | Lý do 1 + ví dụ | First of all, … For example, … |\n| 3 | Lý do 2 + ví dụ | In addition, … This means that… |\n| 4 | Kết luận và đề xuất | In conclusion, … The city should… |\n\nĐó là lời đáp cho câu hỏi đầu bài: ý kiến mà **không có lý do và ví dụ** thì chỉ là cảm giác. Mỗi lý do cần một bằng chứng nhỏ: một con số, một trải nghiệm thật, hoặc một sự việc người đọc tự kiểm tra được. Chỉ cần nói *In my opinion* một lần.\n\n**Mỗi đoạn một ý.** Câu đầu đoạn nêu ý chính, các câu sau giải thích. Nếu bạn xóa mọi câu trừ câu đầu của bốn đoạn mà người đọc vẫn hiểu bài, bố cục của bạn đã tốt.\n\n> [!EXAMPLE] Ví dụ 1: Bài mẫu: vỉa hè cho người đi bộ\n> \"**In recent years***, it* **has become** *difficult to walk in my neighborhood, because motorcycles park on the sidewalks.* **I believe that** *sidewalks should be for people.*\n> **First of all***, walking on the road is dangerous.* **For example***, my grandmother walks to the market every morning, and she has to share the street with trucks.* **Since** *January, she* **has already fallen** *twice.*\n> **In addition***, good sidewalks help local shops.* **When** *people walk, they stop and look in the windows. On my street, the bakery* **has been** *busier* **since** *the cafe next door* **moved** *its motorcycles.*\n> **Some people say that** *there is nowhere else to park. That's a real problem,* **so** *the city* **should build** *small parking lots near busy streets.* **In conclusion***, a city that is safe to walk in is better for everyone.\"*\n> **Nhận xét:** khoảng 120 từ. Đoạn cuối nêu ý kiến trái ngược rồi đưa giải pháp, nên người đọc thấy tác giả công bằng.\n\n> [!EXAMPLE] Ví dụ 2: Sửa một đoạn yếu\n> **Trước:** *In my opinion, I think buses are good. They are very good for the city. Everybody should use them.*\n> **Sau:** *First of all, buses use less space than cars.* **For example***, one bus can carry 50 people, but 50 people in their own cars need a whole street.* **This means that** *more buses can make rush hour shorter.*\n> **Vì sao tốt hơn:** có một lý do rõ ràng, một ví dụ người đọc hình dung được và một kết quả. Không còn *very good* lặp lại và *everybody* quá tuyệt đối.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Hiện tại đơn với since hoặc for:** *I work here since May* sai, phải là *I***'ve worked** *here since May*.\n> **Since + khoảng thời gian:** *since three years* sai, phải là **for** *three years*.\n> **Yet trong câu khẳng định:** *I have yet finished* sai, phải là *I've* **already** *finished*.\n> **According to me:** không dùng. Hãy nói *In my opinion*.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Điền for hoặc since: *...... 2018; ...... six months; ...... last Monday; ...... a long time; ...... I was ten*\n2. Viết lại với từ trong ngoặc: *They opened the bridge five minutes ago. (just) / I finished the report before you asked. (already) / The bus is late. It isn't here. (arrive, yet)*\n3. Tả đường bạn đi học hoặc đi làm trong bốn câu, có *It takes me…* và *since* hoặc *for*.\n4. Viết bài luận 120 đến 150 từ: *What is the biggest problem in your city, and what should people do about it?*\n\n*Đáp án: (1) since, for, since, for, since. (2) They've just opened the bridge. I've already finished the report. The bus hasn't arrived yet. (3), (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Present perfect with just, yet, still, already](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/present-perfect-just-yet-still-already).\n- [British Council LearnEnglish: Present perfect](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/present-perfect).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i01_fc",
      "moduleId": "ene_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 7: City living (10 thẻ)",
      "summary": "Thành phố, đi lại, hiện tại hoàn thành và bài luận nêu ý kiến.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ene_fc01_1",
            "front": "For hay since: 2020, three years, last week, ten minutes",
            "back": "since 2020, for three years, since last week, for ten minutes"
          },
          {
            "id": "ene_fc01_2",
            "front": "Already và yet đứng ở đâu trong câu?",
            "back": "already trước phân từ, yet ở cuối câu"
          },
          {
            "id": "ene_fc01_3",
            "front": "Nói \"Họ vừa mở một công viên mới\"",
            "back": "They've just opened a new park."
          },
          {
            "id": "ene_fc01_4",
            "front": "Hỏi ai đó đã sống ở đây bao lâu",
            "back": "How long have you lived here?"
          },
          {
            "id": "ene_fc01_5",
            "front": "Sidewalk, crosswalk, bench, square nghĩa là gì?",
            "back": "vỉa hè, vạch qua đường, ghế dài, quảng trường"
          },
          {
            "id": "ene_fc01_6",
            "front": "Get on hay get in: a bus, a taxi, a train",
            "back": "get on a bus, get in a taxi, get on a train"
          },
          {
            "id": "ene_fc01_7",
            "front": "Nói bạn mất 40 phút để đến chỗ làm",
            "back": "It takes me 40 minutes to get to work."
          },
          {
            "id": "ene_fc01_8",
            "front": "Thirteen và thirty khác nhau ở trọng âm nào?",
            "back": "thirTEEN / THIRty"
          },
          {
            "id": "ene_fc01_9",
            "front": "According to dùng cho ai?",
            "back": "Nguồn khác, không dùng cho chính mình"
          },
          {
            "id": "ene_fc01_10",
            "front": "Bốn đoạn của bài luận nêu ý kiến",
            "back": "Vấn đề và ý kiến, lý do 1, lý do 2, kết luận và đề xuất"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i01_quiz",
      "moduleId": "ene_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 7: City living (10 câu • 12 phút)",
      "summary": "Kiểm tra từ vựng thành phố, đi lại, hiện tại hoàn thành và cách nêu ý kiến.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "ene_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: She has worked in this office ...... 2022.",
            "options": [
              {
                "id": "a",
                "text": "for"
              },
              {
                "id": "b",
                "text": "from"
              },
              {
                "id": "c",
                "text": "since"
              },
              {
                "id": "d",
                "text": "during"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "2022 là điểm bắt đầu nên dùng since.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "ene_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Have you bought your ticket ......?",
            "options": [
              {
                "id": "a",
                "text": "yet"
              },
              {
                "id": "b",
                "text": "just"
              },
              {
                "id": "c",
                "text": "ever"
              },
              {
                "id": "d",
                "text": "since"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trong câu hỏi, yet đứng cuối câu và hỏi \"đã … chưa\".",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "ene_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Lối đi dành cho người đi bộ bên cạnh đường gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "a platform"
              },
              {
                "id": "b",
                "text": "a sidewalk"
              },
              {
                "id": "c",
                "text": "a parking lot"
              },
              {
                "id": "d",
                "text": "a route"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Sidewalk là vỉa hè. Platform là sân ga.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "ene_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "I know him for ten years."
              },
              {
                "id": "b",
                "text": "I've known him since ten years."
              },
              {
                "id": "c",
                "text": "I'm knowing him for ten years."
              },
              {
                "id": "d",
                "text": "I've known him for ten years."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Việc bắt đầu trong quá khứ và còn đúng: hiện tại hoàn thành, for + khoảng thời gian.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "ene_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "\"I lived in Hue for two years.\" Câu này cho biết điều gì?",
            "options": [
              {
                "id": "a",
                "text": "The speaker moved to Hue two years ago and is still there."
              },
              {
                "id": "b",
                "text": "The speaker is going to live in Hue."
              },
              {
                "id": "c",
                "text": "The speaker has never seen Hue."
              },
              {
                "id": "d",
                "text": "The speaker doesn't live in Hue now."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Quá khứ đơn cho biết việc đã kết thúc. Nếu còn sống ở đó thì nói I've lived.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "ene_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "They have opened the new bridge last month."
              },
              {
                "id": "b",
                "text": "They opened the new bridge yet."
              },
              {
                "id": "c",
                "text": "They opened the new bridge last month."
              },
              {
                "id": "d",
                "text": "They have open the new bridge already."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Last month là mốc đã kết thúc nên dùng quá khứ đơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "ene_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Hurry up! We have to ...... the bus at the next stop.",
            "options": [
              {
                "id": "a",
                "text": "get off"
              },
              {
                "id": "b",
                "text": "get out of"
              },
              {
                "id": "c",
                "text": "get in"
              },
              {
                "id": "d",
                "text": "get away"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Xe buýt dùng get on và get off.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "ene_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào nêu ý kiến đúng cách?",
            "options": [
              {
                "id": "a",
                "text": "According to me, the city needs more trees."
              },
              {
                "id": "b",
                "text": "In my opinion, the city needs more trees."
              },
              {
                "id": "c",
                "text": "In my opinion, I think the city needs more trees."
              },
              {
                "id": "d",
                "text": "My opinion says that the city needs more trees."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "According to dùng cho nguồn khác, còn In my opinion đã có nghĩa là tôi nghĩ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "ene_q01_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"The 9:30 bus to the airport will leave at 9:45 from stop 6, not stop 16. The trip takes 50 minutes. The fare is 3 dollars.\" Hành khách sẽ đến sân bay lúc mấy giờ?",
            "options": [
              {
                "id": "a",
                "text": "10:20"
              },
              {
                "id": "b",
                "text": "9:50"
              },
              {
                "id": "c",
                "text": "10:35"
              },
              {
                "id": "d",
                "text": "10:45"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Xe rời bến lúc 9:45, đi 50 phút nên đến lúc 10:35.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "ene_q01_10",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Some people say that free buses would cost too much. However, a free bus takes cars off the road, and that saves money on hospitals and road repairs. I believe that our city should try free buses for one year.\" Tác giả nghĩ gì?",
            "options": [
              {
                "id": "a",
                "text": "Free buses cost too much to try."
              },
              {
                "id": "b",
                "text": "The city should build more hospitals."
              },
              {
                "id": "c",
                "text": "People should stop driving forever."
              },
              {
                "id": "d",
                "text": "Free buses are worth trying for a year."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Some people say là ý của người khác. Ý của tác giả đứng sau However và I believe that.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 7"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i02_enough",
      "moduleId": "ene_m02",
      "itemType": "ARTICLE",
      "title": "Bài 8.1: Ngọt quá, mặn quá, chưa đủ: nói về đồ ăn thế nào cho chính xác?",
      "summary": "Đồ ăn thức uống, danh từ đếm được và không đếm được, too, too much, too many và enough.",
      "externalUrl": "https://www.youtube.com/watch?v=rGHazHFY7s8",
      "contentText": "> Câu hỏi của bài: **khen món phở của mẹ bạn, một người nước ngoài nói \"It's too delicious!\" Vì sao người bản ngữ thấy câu này lạ?**\n\nHọc xong bài này, bạn gọi tên món ăn và cách chế biến, nói quá nhiều, quá ít hay vừa đủ, và góp ý về món ăn một cách lịch sự *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 8A, trang 66 và 67.*\n\n## 1. Từ vựng món ăn\n\n| Nhóm | Từ | Nghĩa |\n| :--- | :--- | :--- |\n| Rau quả | cabbage, eggplant, garlic, pineapple | bắp cải, cà tím, tỏi, dứa |\n| Hải sản và thịt | shrimp, salmon, beef, pork | tôm, cá hồi, thịt bò, thịt heo |\n| Đồ khô | flour, noodles, beans, nuts | bột mì, mì hoặc bún, đậu, các loại hạt |\n| Cách nấu | boiled, fried, grilled, steamed, raw | luộc, chiên, nướng, hấp, sống |\n\n**Đếm được hay không?** *A bean, two shrimp, some noodles* đếm được. *Sugar, salt, rice, bread, garlic, fruit* thường không đếm được, nên phải dùng đơn vị: *a spoonful of sugar, a slice of bread, a bowl of rice*.\n\n## 2. Too, too much, too many\n\n| Cấu trúc | Đi với | Ví dụ |\n| :--- | :--- | :--- |\n| too | tính từ, trạng từ | The soup is **too salty**. You eat **too fast**. |\n| too much | danh từ không đếm được | There's **too much sugar** in this tea. |\n| too many | danh từ đếm được số nhiều | I ate **too many cookies**. |\n| too much (sau động từ) | động từ | He **talks too much**. |\n\nĐó là lời đáp cho câu hỏi đầu bài: **too** nghĩa là **quá mức, gây ra vấn đề**. *It's too delicious* nghe như món ngon đến mức có hại. Muốn khen, hãy dùng *really, so* hoặc tính từ mạnh: *It's* **so good***! It's* **absolutely delicious**!\n\n## 3. Enough: vị trí quyết định tất cả\n\n| Vị trí | Ví dụ |\n| :--- | :--- |\n| **Sau** tính từ và trạng từ | The water isn't **hot enough**. |\n| **Trước** danh từ | We don't have **enough eggs**. |\n| **Sau** động từ | You don't **sleep enough**. |\n| Một mình | No more rice, thanks. I've had **enough**. |\n\n- **Thêm to + động từ** để nói kết quả: *It's* **too hot to eat***. She's* **old enough to cook** *by herself.*\n- **Not enough = too little hoặc too few:** *There isn't enough salt. / There are too few chairs.*\n- **Góp ý nhẹ nhàng:** *It's* **a little too** *sweet for me*. Thêm *for me* để nói về khẩu vị của mình chứ không chê người nấu.\n\n> [!EXAMPLE] Ví dụ 1: Thử công thức mới\n> **Lan:** OK, be honest. How is my banana cake?\n> **Rafael:** It looks great! Hmm. It's a little **too sweet** for me.\n> **Lan:** Really? The recipe says 300 grams of sugar.\n> **Rafael:** That's **too much sugar** for a small cake. And I think it wasn't in the oven **long enough**. It's still wet in the middle.\n> **Lan:** I didn't have **enough time**. How about the nuts?\n> **Rafael:** The nuts are perfect. Not **too many**, not too few.\n> **Lan:** So next time, 150 grams, and ten more minutes?\n> **Rafael:** Exactly. Then it'll be **good enough to sell**!\n> **Phân tích:** long enough và good enough có enough đứng sau, còn enough time thì enough đứng trước. Rafael khen hai điểm và góp ý hai điểm.\n\n> [!EXAMPLE] Ví dụ 2: Cùng một ý, hai cách nói\n> *The coffee is* **too weak**. = *The coffee isn't* **strong enough**.\n> *There are* **too few** *plates.* = *There aren't* **enough** *plates.*\n> *I'm* **too tired to cook**. = *I don't have* **enough energy to cook**.\n> **Luyện:** đổi *The kitchen is too small* sang câu có enough. Đáp án: *The kitchen isn't big enough.*",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i02_rules",
      "moduleId": "ene_m02",
      "itemType": "ARTICLE",
      "title": "Bài 8.2: Đọc lướt tìm tin nhanh, và phân biệt have to với can't",
      "summary": "Đọc quét, từ nối tương phản, tính từ tả món ăn và quy định với have to, don't have to, can't.",
      "externalUrl": "https://www.youtube.com/watch?v=97vawvmnGWw",
      "contentText": "> Câu hỏi của bài: **tấm bảng ở quán ghi \"You don't have to wear shoes.\" Khách đi giày có bị mời ra không?**\n\nHọc xong bài này, bạn tìm nhanh một thông tin trong bài đọc, nối hai ý trái nhau và nói điều bắt buộc, không bắt buộc hay bị cấm *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 8B và 8C, trang 68 đến 71.*\n\n## 1. Đọc quét: tìm, đừng đọc hết\n\n1. **Đọc câu hỏi trước** và gạch chân từ khóa: tên riêng, con số, ngày tháng.\n2. **Đoán hình dạng của đáp án:** hỏi *How much?* thì tìm chữ số và đơn vị; hỏi *Who?* thì tìm chữ hoa.\n3. **Đưa mắt nhanh** từ trên xuống, dừng khi gặp từ khóa hoặc **từ cùng nghĩa**.\n4. **Đọc kỹ một câu trước và một câu sau** chỗ vừa dừng.\n\n## 2. Although, but, however\n\n| Từ nối | Vị trí và dấu câu | Ví dụ |\n| :--- | :--- | :--- |\n| but | giữa hai vế, sau dấu phẩy | The soup was cheap, **but** it was delicious. |\n| although | đầu một vế, không dùng thêm but | **Although** the soup was cheap, it was delicious. |\n| however | đầu câu mới, có dấu phẩy theo sau | The soup was cheap. **However**, it was delicious. |\n\n**Người Việt và người Trung hay ghép đôi** kiểu \"tuy… nhưng…\". Tiếng Anh chỉ chọn **một**: hoặc *although*, hoặc *but*.\n\n**Tính từ tả món ăn:** *crunchy* (giòn), *creamy* (béo mịn), *sour* (chua), *bitter* (đắng), *spicy* (cay), *fresh* (tươi), *greasy* (nhiều dầu mỡ).\n\n## 3. Bắt buộc, không bắt buộc, bị cấm\n\n| Cách nói | Nghĩa | Ví dụ |\n| :--- | :--- | :--- |\n| have to / has to | bắt buộc | You **have to** wash your hands. |\n| don't have to | không bắt buộc, làm cũng được | You **don't have to** finish your rice. |\n| can't | bị cấm hoặc không được phép | You **can't** smoke in here. |\n| can | được phép | You **can** bring your own cup. |\n\nĐó là lời đáp cho câu hỏi đầu bài: **không**. *Don't have to* nghĩa là không cần, nên đi giày hay cởi giày đều được. Nếu quán cấm giày, bảng sẽ ghi *You* **can't** *wear shoes* hoặc *Please take off your shoes*.\n\n- **Câu hỏi:** *Do I* **have to** *book a table?* Trả lời: *Yes, you do. / No, you don't.*\n- **Quá khứ:** *had to* và *didn't have to*: *We* **had to** *wait an hour.*\n- **Phát âm:** *have to* nghe như \"hafta\", *has to* nghe như \"hasta\".\n\n> [!EXAMPLE] Ví dụ 1: Ngày đầu làm ở bếp nhà hàng\n> **Chef:** Welcome, Phuc. There aren't many rules, but they're important. You **have to** tie your hair back, and you **have to** wash your hands every time you touch raw meat.\n> **Phuc:** **Do I have to** wear a hat?\n> **Chef:** Yes, you do. And you **can't** use your phone in the kitchen.\n> **Phuc:** What about lunch? Should I bring my own?\n> **Chef:** You **don't have to**. We cook for everyone at eleven. **Although** it's simple food, it's always hot.\n> **Phuc:** That's great. In my last job, we **had to** buy our own lunch.\n> **Phân tích:** ba mức khác nhau rõ ràng: rửa tay là bắt buộc, điện thoại bị cấm, còn mang cơm thì tùy.\n\n> [!EXAMPLE] Ví dụ 2: Đọc quét trong 30 giây\n> *\"Sweet School. Learn to make ice cream in one weekend! Our course costs 90 dollars and includes all the milk, sugar and fruit. You don't have to bring anything. Students have to be 16 or older. Although most of our students are beginners, some already work in cafes. The next course is on May 9 and 10. You can't cancel after May 1. However, you can give your place to a friend.\"*\n> **Câu hỏi:** *How much is it? How old do students have to be? What can you do if you can't come on May 9?*\n> **Đáp án:** *90 dollars. 16 or older. Give your place to a friend.*\n> **Lưu ý:** câu hỏi cuối không chứa từ cancel, nhưng ý cùng nghĩa. However báo rằng thông tin quan trọng nằm ngay sau nó.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo VietNamNet, Michelin Guide Việt Nam 2026 có 11 nhà hàng một sao và **72** địa điểm Bib Gourmand, tức những nơi ăn ngon với giá phải chăng, trong đó có nhiều quán phở và bánh cuốn. Đó là chủ đề nói chuyện rất tốt với khách nước ngoài. Hãy tập tả một món bằng ba câu: *It's a rice noodle soup. It's fresh and a little spicy. You don't have to add chili, but you have to try the herbs!*\n> Nguồn: [VietNamNet, Michelin Guide Việt Nam 2026 (tiếng Anh)](https://vietnamnet.vn/en/michelin-guide-vietnam-2026-adds-23-new-dining-destinations-2522856.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i02_invite",
      "moduleId": "ene_m02",
      "itemType": "ARTICLE",
      "title": "Bài 8.3: Mời, nhận lời và từ chối sao cho không ai ngại",
      "summary": "Lời mời thân mật và trang trọng, ngữ điệu lịch sự, từ chối có lý do và hẹn lại.",
      "externalUrl": "https://www.youtube.com/watch?v=4jfposEtUh4",
      "contentText": "> Câu hỏi của bài: **bạn mời một người đi ăn tối và người đó đáp gọn \"No, I can't.\" Từ nào đúng ngữ pháp mà vẫn làm bạn hụt hẫng?**\n\nHọc xong bài này, bạn mời một người bằng câu hợp với mức độ thân, nhận lời, từ chối có lý do và đề nghị một dịp khác *(CLO1, CLO3, CLO4)*.\n\n*Dùng cùng giáo trình, bài 8D, trang 72 và 73.*\n\n## 1. Ba bước của một lời mời\n\n| Bước | Thân mật | Trang trọng hơn |\n| :--- | :--- | :--- |\n| Mở lời | Are you doing anything on Saturday? | I was wondering if you're free on Friday evening. |\n| Mời | Do you want to get some noodles? | Would you like to have dinner with us? |\n| Chốt giờ và nơi | How about seven at the corner place? | Shall we say seven o'clock at the hotel? |\n\n- **Would you like + to + động từ:** *Would you like* **to join** *us?* Không nói *Would you like join us?*\n- **Do you like** hỏi về **sở thích**, không phải lời mời: *Do you like coffee?* khác với *Would you like some coffee?*\n- **Mở lời trước khi mời** cho người kia đường lui. Nếu họ bận, họ nói ngay ở bước này và không ai mất mặt.\n\n## 2. Đáp lại\n\n| Tình huống | Cách nói |\n| :--- | :--- |\n| Nhận lời | I'd love to! / That sounds great. / Sure, what time? |\n| Chưa chắc | Can I let you know tomorrow? / I'll check my calendar. |\n| Từ chối | I'm afraid I can't. / I'd love to, but I have to work. |\n| Hẹn lại | Maybe some other time? / How about next week instead? |\n\nĐó là lời đáp cho câu hỏi đầu bài: *No, I can't* thiếu ba thứ. Câu từ chối dễ nghe có **thiện chí + lý do ngắn + dịp khác**: **I'd love to, but** *I have to finish a report tonight.* **How about** *Thursday?* Lý do chỉ cần một câu, giải thích dài lại nghe như bịa.\n\n**Ngữ điệu quyết định sự lịch sự.** Đọc *I'd love to!* với giọng **lên cao rồi xuống**. Cùng câu đó mà đọc đều đều sẽ nghe như miễn cưỡng. Khi từ chối, hãy kéo dài nhẹ ở *love* và hạ giọng ở *but*.\n\n> [!EXAMPLE] Ví dụ 1: Rủ đồng nghiệp mới đi ăn\n> **Dung:** Hey, Emma. **Are you doing anything** after work today?\n> **Emma:** Not really. Why?\n> **Dung:** A few of us are getting grilled seafood. **Would you like to come?**\n> **Emma:** Oh, **I'd love to, but** I don't eat seafood. I'm allergic to shrimp.\n> **Dung:** No problem! They have beef and vegetables, too. Or **how about** the noodle shop instead?\n> **Emma:** No, no, you **don't have to change** the plan. Beef sounds perfect.\n> **Dung:** Great. **Shall we meet** in front of the office at six?\n> **Emma:** Six is **a little too early** for me. Is six thirty OK?\n> **Dung:** Sure. See you then!\n> **Phân tích:** Emma nêu lý do thật bằng một câu, nên Dung có thể sửa lời mời. Emma cũng đề nghị giờ khác thay vì chỉ nói không được.\n\n> [!EXAMPLE] Ví dụ 2: Từ chối bằng tin nhắn\n> **Quá cụt:** *Can't. Busy.*\n> **Quá dài:** *I'm so, so sorry, I really wanted to come but first my cousin called and then my boss said that maybe…*\n> **Vừa đủ:** *Thanks so much for inviting me! I'm afraid I can't come on Sunday because it's my dad's birthday. Are you free the week after?*\n> **Khung:** cảm ơn, từ chối kèm lý do, đề nghị dịp khác. Ba câu là đủ.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Although đi với but:** *Although it was late, but we ate* sai. Bỏ một trong hai từ.\n> **Enough sai chỗ:** *It isn't enough warm* sai, phải là *It isn't* **warm enough**.\n> **Too much + tính từ:** *too much expensive* sai, phải là **too** *expensive*.\n> **Dùng don't have to để cấm:** *You don't have to touch it, it's hot!* sai ý. Phải nói *You* **can't** *touch it* hoặc *Don't touch it*.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Điền too, too much, too many hoặc enough: *There are ...... people here. This tea isn't hot ...... . You put ...... salt in the soup. The kitchen is ...... small for five cooks.*\n2. Nối hai câu bằng although rồi viết lại bằng however: *The restaurant is famous. The food is ordinary.*\n3. Viết năm quy định cho một quán ăn bạn thích, dùng have to, don't have to, can và can't.\n4. Đóng vai theo cặp: một người mời, một người từ chối có lý do rồi đề nghị dịp khác. Đổi vai và ghi âm lại.\n\n*Đáp án: (1) too many, enough, too much, too. (2) Although the restaurant is famous, the food is ordinary. The restaurant is famous. However, the food is ordinary. (3), (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Using enough](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/using-enough).\n- [British Council LearnEnglish: Contrasting ideas](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/contrasting-ideas-although-despite-others).",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i02_fc",
      "moduleId": "ene_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 8: Food for thought (10 thẻ)",
      "summary": "Món ăn, too và enough, từ nối tương phản, quy định và lời mời.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ene_fc02_1",
            "front": "Too much hay too many: sugar, cookies, noise, people",
            "back": "too much sugar, too many cookies, too much noise, too many people"
          },
          {
            "id": "ene_fc02_2",
            "front": "Enough đứng ở đâu với tính từ và với danh từ?",
            "back": "warm enough / enough money"
          },
          {
            "id": "ene_fc02_3",
            "front": "Vì sao không khen \"It's too delicious\"?",
            "back": "Too nghĩa là quá mức và gây ra vấn đề"
          },
          {
            "id": "ene_fc02_4",
            "front": "Boiled, fried, grilled, steamed, raw nghĩa là gì?",
            "back": "luộc, chiên, nướng, hấp, sống"
          },
          {
            "id": "ene_fc02_5",
            "front": "Don't have to và can't khác nhau thế nào?",
            "back": "không cần làm (làm cũng được) / không được phép làm"
          },
          {
            "id": "ene_fc02_6",
            "front": "Quá khứ của have to là gì?",
            "back": "had to"
          },
          {
            "id": "ene_fc02_7",
            "front": "Nối bằng although: It was raining. We ate outside.",
            "back": "Although it was raining, we ate outside."
          },
          {
            "id": "ene_fc02_8",
            "front": "Crunchy, sour, bitter, greasy nghĩa là gì?",
            "back": "giòn, chua, đắng, nhiều dầu mỡ"
          },
          {
            "id": "ene_fc02_9",
            "front": "Mời lịch sự một người đi ăn tối",
            "back": "Would you like to have dinner with me/us?"
          },
          {
            "id": "ene_fc02_10",
            "front": "Ba phần của lời từ chối dễ nghe",
            "back": "Thiện chí, lý do ngắn, dịp khác: I'd love to, but I have to work. How about Thursday?"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i02_quiz",
      "moduleId": "ene_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 8: Food for thought (10 câu • 12 phút)",
      "summary": "Kiểm tra từ vựng món ăn, too và enough, từ nối, quy định và lời mời.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "ene_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: There's ...... sugar in this coffee. I can't drink it.",
            "options": [
              {
                "id": "a",
                "text": "too much"
              },
              {
                "id": "b",
                "text": "too many"
              },
              {
                "id": "c",
                "text": "too"
              },
              {
                "id": "d",
                "text": "enough"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sugar không đếm được nên dùng too much.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "ene_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "The soup isn't enough hot."
              },
              {
                "id": "b",
                "text": "The soup isn't hot enough."
              },
              {
                "id": "c",
                "text": "The soup isn't too much hot."
              },
              {
                "id": "d",
                "text": "The soup enough isn't hot."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Enough đứng sau tính từ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "ene_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Món ăn được nấu bằng hơi nước gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "fried"
              },
              {
                "id": "b",
                "text": "grilled"
              },
              {
                "id": "c",
                "text": "steamed"
              },
              {
                "id": "d",
                "text": "raw"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Steamed là hấp. Fried là chiên, grilled là nướng, raw là sống.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "ene_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Bảng ghi \"You don't have to pay for water.\" Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "You can't drink the water."
              },
              {
                "id": "b",
                "text": "You have to buy water here."
              },
              {
                "id": "c",
                "text": "The water is too expensive."
              },
              {
                "id": "d",
                "text": "The water is free."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Don't have to pay nghĩa là không cần trả tiền, tức là nước miễn phí.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "ene_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "Although it was expensive, but we liked it."
              },
              {
                "id": "b",
                "text": "Although it was expensive, we liked it."
              },
              {
                "id": "c",
                "text": "Although it was expensive. We liked it."
              },
              {
                "id": "d",
                "text": "It was expensive, however we although liked it."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đã có although thì không dùng but, và hai vế nằm trong cùng một câu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "ene_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: The fish was cheap. ......, it wasn't very fresh.",
            "options": [
              {
                "id": "a",
                "text": "However"
              },
              {
                "id": "b",
                "text": "Although"
              },
              {
                "id": "c",
                "text": "But that"
              },
              {
                "id": "d",
                "text": "Because"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đứng đầu câu mới, có dấu phẩy theo sau: However.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "ene_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: Would you like to go for coffee on Friday? B: ......",
            "options": [
              {
                "id": "a",
                "text": "Yes, I like coffee on Friday."
              },
              {
                "id": "b",
                "text": "No, I wouldn't like."
              },
              {
                "id": "c",
                "text": "I'm liking to, thanks."
              },
              {
                "id": "d",
                "text": "I'd love to, but I'm working late. How about Saturday?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Có thiện chí, có lý do và đề nghị một ngày khác.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "ene_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là một lời mời?",
            "options": [
              {
                "id": "a",
                "text": "Do you like Italian food?"
              },
              {
                "id": "b",
                "text": "Are you Italian?"
              },
              {
                "id": "c",
                "text": "Would you like to try some Italian food tonight?"
              },
              {
                "id": "d",
                "text": "Did you like the Italian food?"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Would you like to… dùng để mời. Do you like… chỉ hỏi sở thích.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "ene_q02_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Cooking class rules: You have to arrive by 5:45. You can't wear sandals in the kitchen. You don't have to bring food, but you can bring a box to take your dish home.\" Việc nào không được phép?",
            "options": [
              {
                "id": "a",
                "text": "Wearing sandals"
              },
              {
                "id": "b",
                "text": "Bringing a box"
              },
              {
                "id": "c",
                "text": "Arriving at 5:30"
              },
              {
                "id": "d",
                "text": "Coming without food"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Can't nghĩa là không được phép, và chỉ sandals đi với can't.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "ene_q02_10",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"The new cafe has great cakes, although they're a little too sweet for me. The coffee is strong and not expensive. However, there aren't enough tables, so I had to wait twenty minutes.\" Người viết không hài lòng nhất về điều gì?",
            "options": [
              {
                "id": "a",
                "text": "The price of the coffee"
              },
              {
                "id": "b",
                "text": "Waiting for a table"
              },
              {
                "id": "c",
                "text": "The taste of the coffee"
              },
              {
                "id": "d",
                "text": "The size of the cakes"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Sau However là vấn đề chính: thiếu bàn nên phải chờ 20 phút.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 8"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i03_usedto",
      "moduleId": "ene_m03",
      "itemType": "ARTICLE",
      "title": "Bài 9.1: Kể về chuyện ngày xưa có, bây giờ không còn",
      "summary": "Động từ về tiền, used to và didn't use to, kể câu chuyện đổi đời.",
      "externalUrl": "https://www.youtube.com/watch?v=87ntc_K5wMA",
      "contentText": "> Câu hỏi của bài: **\"He used to be poor.\" Câu này nói về quá khứ, nhưng nó cho bạn biết điều gì về hiện tại?**\n\nHọc xong bài này, bạn nói về việc kiếm, tiêu, vay và trả tiền, và so sánh cuộc sống trước đây với bây giờ *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 9A, trang 76 và 77.*\n\n## 1. Động từ về tiền\n\n| Động từ | Nghĩa | Ví dụ |\n| :--- | :--- | :--- |\n| earn / make money | kiếm tiền | She **earns** more than her boss. |\n| save (up) for | để dành cho | I'm **saving up for** a laptop. |\n| spend … on | tiêu … vào | He **spends** a lot **on** clothes. |\n| waste … on | phí tiền vào | Don't **waste** money **on** taxis. |\n| borrow … from | vay, mượn của ai | I **borrowed** 50 dollars **from** Vy. |\n| lend … to | cho vay, cho mượn | Vy **lent** 50 dollars **to** me. |\n| owe, pay back | nợ, trả lại | I **owe** her 50. I'll **pay** her **back** soon. |\n| can('t) afford | (không) đủ tiền để | We **can't afford** a car. |\n\n**Borrow và lend:** cùng một việc, nhìn từ hai phía. Người nhận **borrow from**, người đưa **lend to**. Sau *afford* dùng *to + động từ*: *I can't afford* **to eat** *out*.\n\n## 2. Used to: có trước đây, nay đã khác\n\n| Dạng | Cấu trúc | Ví dụ |\n| :--- | :--- | :--- |\n| Khẳng định | used to + động từ gốc | They **used to live** in a small town. |\n| Phủ định | didn't **use** to + động từ gốc | She **didn't use to like** shopping. |\n| Câu hỏi | Did … **use** to + động từ gốc | **Did** you **use to save** money? |\n\nĐó là lời đáp cho câu hỏi đầu bài: *used to* nói về **thói quen hoặc tình trạng kéo dài trong quá khứ**, và ngầm báo rằng **bây giờ không còn như vậy**. *He used to be poor* nghĩa là giờ ông ấy không nghèo nữa.\n\n- **Có did thì bỏ d:** *Did you* **use** *to…?* và *didn't* **use** *to*. Đọc lên thì cả hai dạng đều nghe là /yoosta/.\n- **Một lần duy nhất thì dùng quá khứ đơn:** *I* **bought** *a car in 2020*, không nói *I used to buy a car in 2020*.\n- **Thói quen hiện tại dùng usually:** *I* **usually** *shop online*, không nói *I use to shop online*.\n- **Be used to + V-ing** lại là chuyện khác, nghĩa là *đã quen với*: *I'm used to getting up early.*\n\n> [!EXAMPLE] Ví dụ 1: Từ xe đẩy đến ba cửa hàng\n> *\"My aunt Tuyet* **used to sell** *sandwiches from a street cart. She* **used to get up** *at three every morning, and she* **didn't use to take** *any days off. She* **earned** *very little, but she* **saved** *a few dollars every day.*\n> *In 2015, a customer* **lent** *her some money, and she* **opened** *a tiny shop. She* **paid** *it all* **back** *in two years.*\n> *Now she has three shops. She doesn't get up at three anymore, but she still makes the first sandwich every day. '***I used to be** *afraid of losing money,' she says. 'Now I'm more afraid of losing my customers.'\"*\n> **Phân tích:** thói quen kéo dài dùng used to. Các bước ngoặt xảy ra một lần (lent, opened, paid back) dùng quá khứ đơn.\n\n> [!EXAMPLE] Ví dụ 2: Trước đây và bây giờ\n> **Khoa:** Did you **use to get** pocket money?\n> **Marta:** Yes, two dollars a week. I **used to spend** it all **on** candy. You?\n> **Khoa:** I **didn't use to get** any, so I **used to sell** old comic books at school.\n> **Marta:** Really? And are you still good with money?\n> **Khoa:** Not at all! I **owe** my brother a hundred dollars. I**'ll pay** him **back** when I get my salary.\n> **Luyện:** hỏi bạn cùng nhóm ba câu với *Did you use to…?* về tiền, đồ chơi và mua sắm khi còn nhỏ.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i03_bargain",
      "moduleId": "ene_m03",
      "itemType": "ARTICLE",
      "title": "Bài 9.2: Người bán đang khen thật hay chỉ nói cho vui? Nghe thái độ và dùng câu bị động",
      "summary": "Từ vựng mua sắm, nhận ra thái độ và ý kiến, từ đệm, câu bị động hiện tại và quá khứ.",
      "externalUrl": "https://www.youtube.com/watch?v=DRUPl8qds6o",
      "contentText": "> Câu hỏi của bài: **bạn hỏi \"Do you like my new jacket?\" và nghe \"Well… it's… you know… different.\" Người đó thích hay không?**\n\nHọc xong bài này, bạn nói về việc mua sắm, nhận ra thái độ thật qua từ đệm và giọng nói, và kể quy trình bằng câu bị động *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 9B và 9C, trang 78 đến 81.*\n\n## 1. Từ vựng mua sắm\n\n| Từ | Nghĩa |\n| :--- | :--- |\n| a bargain, a good deal | món hời, giá tốt |\n| on sale / for sale | đang giảm giá / để bán |\n| a discount, a coupon | phần giảm giá, phiếu giảm giá |\n| try on, fit | thử, vừa cỡ |\n| receipt, refund, exchange | hóa đơn, hoàn tiền, đổi hàng |\n| in stock / sold out | còn hàng / hết hàng |\n\n**Cẩn thận:** *It* **fits** *you* là vừa cỡ, còn *It* **suits** *you* là hợp với bạn, trông đẹp. Một chiếc áo có thể vừa mà không hợp.\n\n## 2. Nghe thái độ và từ đệm\n\nTừ đệm (**fillers**) không mang thông tin, nhưng cho biết người nói đang **nghĩ, ngại hoặc giảm nhẹ**: *um, well, you know, I mean, like, kind of, actually*.\n\n| Bạn nghe | Thái độ có thể là |\n| :--- | :--- |\n| Oh, wow, I **love** it! (giọng lên cao) | thật sự thích |\n| Well… it's OK, I guess. | không thích lắm |\n| It's… interesting. (ngập ngừng) | tránh nói là xấu |\n| **Actually**, I think it's a bargain. | không đồng ý với ý trước đó |\n\nĐó là lời đáp cho câu hỏi đầu bài: có lẽ **không thích**. *Well*, khoảng ngừng, *you know* và một tính từ mơ hồ như *different* cùng xuất hiện. Một dấu hiệu thì chưa chắc, nhưng ba dấu hiệu cùng lúc thì khá rõ. Hãy hỏi lại: *You don't like it, do you?*\n\n## 3. Câu bị động: khi vật quan trọng hơn người\n\n| | Chủ động | Bị động |\n| :--- | :--- | :--- |\n| Hiện tại | People **sell** millions of phones every year. | Millions of phones **are sold** every year. |\n| Quá khứ | Someone **stole** the painting in 1990. | The painting **was stolen** in 1990. |\n| Phủ định | They **don't make** these bags here. | These bags **aren't made** here. |\n| Câu hỏi | When **did** they **build** the mall? | When **was** the mall **built**? |\n\n- **Công thức:** am / is / are hoặc was / were + **phân từ quá khứ**.\n- **Dùng khi** không biết ai làm, không cần nói ai làm, hoặc vật là đề tài chính.\n- **By + người làm** chỉ thêm khi thông tin đó đáng nói: *This dress was made* **by my grandmother**.\n\n> [!EXAMPLE] Ví dụ 1: Ở chợ đồ cũ\n> **Ngan:** Look at this camera! How much is it?\n> **Seller:** Forty dollars. It **was made** in Japan in 1975, and it still works.\n> **Ngan:** What do you think, Leo?\n> **Leo:** **Um… well**, it's… **kind of** big, **you know**?\n> **Ngan:** You don't like it.\n> **Leo:** **Actually**, I do like it. **I mean**, I don't need it, but forty is a **good deal**. These cameras **are sold** for a hundred online.\n> **Seller:** He's right! And the lens **was cleaned** last week.\n> **Ngan:** OK. Can you give me a small **discount**?\n> **Phân tích:** ban đầu Leo ngập ngừng nên Ngan đoán là không thích. Từ actually cho biết phỏng đoán đó sai. Người bán nói về cái máy nên dùng bị động.\n\n> [!EXAMPLE] Ví dụ 2: Kể một quy trình\n> *\"What happens when you click 'Buy'? First, your order* **is sent** *to a warehouse. The product* **is found** *and* **is put** *in a box. A label* **is printed***. Then the box* **is taken** *to a sorting center, and it* **is delivered** *to your door. My last order* **was delivered** *in six hours. Unfortunately, it* **was delivered** *to my neighbor!\"*\n> **Luyện:** kể cách làm một món đồ địa phương (nón lá, cà phê, áo dài) bằng bốn câu bị động hiện tại.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo số liệu của Metric do Báo Chính phủ dẫn lại (30/10/2026), trong chín tháng đầu năm 2026 có **3,28 tỷ** sản phẩm được bán trên bốn sàn Shopee, Lazada, TikTok Shop và Tiki, tăng 12,46% so với cùng kỳ. Bản tin tiếng Anh nói về **món hàng**, không nói ai bán, nên dùng câu bị động: *3.28 billion items* **were sold** *on four platforms.* Khi đọc tin kinh tế, hãy gạch chân các động từ *was/were + phân từ*, bạn sẽ gặp rất nhiều.\n> Nguồn: [Báo Chính phủ (tiếng Anh), 30/10/2026](https://en.baochinhphu.vn/how-many-items-sold-on-viet-nams-four-major-e-commerce-platforms-during-jan-sept-111261029160142636.htm)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i03_refund",
      "moduleId": "ene_m03",
      "itemType": "ARTICLE",
      "title": "Bài 9.3: Viết e-mail khiếu nại lịch sự mà vẫn được hoàn tiền",
      "summary": "Bố cục e-mail trang trọng, nêu vấn đề và yêu cầu, danh từ tạo từ động từ.",
      "externalUrl": "https://www.youtube.com/watch?v=ZAQvqQXCde4",
      "contentText": "> Câu hỏi của bài: **một khách viết \"Your shop is terrible!!! Give me my money NOW!!!\" Khách khác viết ba câu bình tĩnh kèm số đơn hàng. Ai được giải quyết trước, và vì sao?**\n\nHọc xong bài này, bạn viết e-mail khiếu nại 100 đến 130 từ, đủ dữ kiện, giọng trang trọng và yêu cầu rõ ràng *(CLO1, CLO3, CLO4)*.\n\n*Dùng cùng giáo trình, bài 9D, trang 82 và 83.*\n\n## 1. Năm phần của e-mail khiếu nại\n\n| Phần | Câu mẫu |\n| :--- | :--- |\n| 1. Chào trang trọng | Dear Sir or Madam, / Dear Ms. Clark, |\n| 2. Lý do viết | I am writing to complain about… / I am writing about my order… |\n| 3. Dữ kiện | I bought … on … / When it arrived, … / The order number is … |\n| 4. Yêu cầu | I would like a full refund. / Could you please send me a new one? |\n| 5. Kết | I look forward to hearing from you. / Sincerely, |\n\nĐó là lời đáp cho câu hỏi đầu bài: người thứ hai. Nhân viên cần **số đơn, ngày, lỗi và điều khách muốn** để xử lý. E-mail giận dữ thiếu cả bốn thứ, nên họ phải viết thư hỏi lại, và người viết phải chờ thêm.\n\n- **Không viết tắt trong thư trang trọng:** *I am, did not, would like*, thay vì *I'm, didn't, want*.\n- **Bỏ dấu chấm than, chữ in hoa và lời xúc phạm.** Mức độ nghiêm trọng nằm ở dữ kiện, không nằm ở dấu câu.\n- **Biết tên người nhận** thì kết bằng *Sincerely,*. Kiểu Anh-Anh dùng *Yours faithfully* khi không biết tên.\n\n## 2. Từ động từ sang danh từ\n\nE-mail trang trọng hay dùng danh từ. So sánh: *You* **delivered** *it late* (nghe như trách người) và *The* **delivery** *was late* (nói về sự việc).\n\n| Đuôi | Động từ → danh từ |\n| :--- | :--- |\n| -ment | pay → **payment**, replace → **replacement**, disappoint → **disappointment** |\n| -tion / -sion | describe → **description**, explain → **explanation**, decide → **decision** |\n| -y / -ery | deliver → **delivery**, discover → **discovery** |\n| không đổi | order, refund, exchange, repair |\n| dạng riêng | complain → **complaint**, choose → **choice**, lose → **loss** |\n\n> [!EXAMPLE] Ví dụ 1: E-mail khiếu nại mẫu\n> *\"Dear Sir or Madam,*\n> *I am writing to complain about a pair of headphones that I* **bought** *on your website on November 3. The order number is 58214.*\n> *The* **description** *on your website says that the headphones are new and black. However,* **when** *the box* **arrived***, it* **was already opened***, and the headphones* **were** *white. In addition, the left side does not work.*\n> *I called your store twice, but nobody* **answered***. I am very disappointed, because I* **used to recommend** *your shop to my friends.*\n> *I* **would like** *a full refund, or a* **replacement** *in the right color. I have attached two photos and the receipt.* **Could you please** *reply before November 20?*\n> *I look forward to hearing from you.*\n> *Sincerely,*\n> *Phan Thu Ha\"*\n> **Nhận xét:** khoảng 120 từ. Ba dữ kiện kiểm tra được (đã mở hộp, sai màu, hỏng), một yêu cầu có hai lựa chọn và một hạn trả lời.\n\n> [!EXAMPLE] Ví dụ 2: Đổi giọng trách móc thành trang trọng\n> *You sent me the wrong size!* → *I ordered a medium, but I* **received** *a small.*\n> *Your service is horrible.* → *I* **was not satisfied** *with the service.*\n> *I want my money back now.* → *I* **would like** *a refund* **as soon as possible**.\n> *Why don't you answer?* → *I have not received a* **reply** *yet.*\n> **Quy tắc:** đổi chủ ngữ từ *you* sang *I* hoặc sang món hàng. Người đọc không thấy bị tấn công, còn dữ kiện vẫn đủ.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Used to sau did vẫn giữ d:** *Did you used to…?* sai chính tả, phải là *Did you* **use** *to…?*\n> **Nhầm borrow và lend:** *Can you borrow me some money?* sai, phải là *Can you* **lend** *me some money?*\n> **Bị động thiếu be:** *This bag made in Italy* sai, phải là *This bag* **was made** *in Italy*.\n> **Look forward to + động từ gốc:** *I look forward to hear from you* sai, phải là *…to* **hearing** *from you*.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chọn borrow, lend, owe hoặc afford ở dạng đúng: *I can't ...... a new phone. I ...... 30 dollars from Nam last week, so now I ...... him 30 dollars. He always ...... money to his friends.*\n2. Đổi sang bị động: *They make these shoes in Binh Duong. / Someone found my wallet yesterday. / They don't sell fresh fish here.*\n3. Viết ba điều trước đây bạn làm mà nay không còn, dùng used to, và một điều ngược lại, dùng didn't use to.\n4. Viết e-mail khiếu nại 100 đến 130 từ về một món hàng bị lỗi. Kiểm tra: có số đơn, ngày, lỗi và yêu cầu chưa?\n\n*Đáp án: (1) afford, borrowed, owe, lends. (2) These shoes are made in Binh Duong. My wallet was found yesterday. Fresh fish isn't sold here. (3), (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Passives](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/passives).\n- [British Council LearnEnglish: Writing B1](https://learnenglish.britishcouncil.org/free-resources/writing/b1).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i03_fc",
      "moduleId": "ene_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 9: Money and shopping (10 thẻ)",
      "summary": "Tiền bạc, used to, mua sắm, câu bị động và e-mail khiếu nại.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ene_fc03_1",
            "front": "Borrow và lend khác nhau thế nào?",
            "back": "borrow from (nhận) / lend to (đưa)"
          },
          {
            "id": "ene_fc03_2",
            "front": "Giới từ sau spend và waste",
            "back": "spend / waste money on something"
          },
          {
            "id": "ene_fc03_3",
            "front": "\"She used to smoke.\" Bây giờ cô ấy có hút thuốc không?",
            "back": "Không. Used to cho biết nay đã khác."
          },
          {
            "id": "ene_fc03_4",
            "front": "Viết câu hỏi và câu phủ định với used to",
            "back": "Did you use to ...? / I didn't use to ..."
          },
          {
            "id": "ene_fc03_5",
            "front": "On sale và for sale nghĩa là gì?",
            "back": "đang giảm giá / để bán"
          },
          {
            "id": "ene_fc03_6",
            "front": "It fits you và It suits you khác nhau thế nào?",
            "back": "vừa cỡ / hợp, trông đẹp"
          },
          {
            "id": "ene_fc03_7",
            "front": "Đổi sang bị động: They built the mall in 2010.",
            "back": "The mall was built in 2010."
          },
          {
            "id": "ene_fc03_8",
            "front": "Bốn từ đệm hay gặp khi người nói do dự",
            "back": "um, well, you know, kind of"
          },
          {
            "id": "ene_fc03_9",
            "front": "Danh từ của complain, deliver, choose, pay",
            "back": "complaint, delivery, choice, payment"
          },
          {
            "id": "ene_fc03_10",
            "front": "Bốn dữ kiện phải có trong e-mail khiếu nại",
            "back": "Số đơn hàng, ngày mua, lỗi gì, bạn muốn gì"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i03_quiz",
      "moduleId": "ene_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 9: Money and shopping (10 câu • 12 phút)",
      "summary": "Kiểm tra động từ về tiền, used to, từ vựng mua sắm, câu bị động và e-mail khiếu nại.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "ene_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Can you ...... me ten dollars? I'll pay you back tomorrow.",
            "options": [
              {
                "id": "a",
                "text": "borrow"
              },
              {
                "id": "b",
                "text": "owe"
              },
              {
                "id": "c",
                "text": "lend"
              },
              {
                "id": "d",
                "text": "spend"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Người đưa tiền là you nên dùng lend.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "ene_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "Did you use to live here?"
              },
              {
                "id": "b",
                "text": "Did you used to live here?"
              },
              {
                "id": "c",
                "text": "Do you used to live here?"
              },
              {
                "id": "d",
                "text": "Were you use to live here?"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đã có did thì viết use, không có d.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "ene_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "\"My father used to drive a truck.\" Câu này cho biết điều gì?",
            "options": [
              {
                "id": "a",
                "text": "He is learning to drive a truck."
              },
              {
                "id": "b",
                "text": "He doesn't drive a truck now."
              },
              {
                "id": "c",
                "text": "He drives a truck every day now."
              },
              {
                "id": "d",
                "text": "He drove a truck only once."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Used to nói về việc kéo dài trong quá khứ và nay không còn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "ene_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I like this shirt, but it doesn't ...... me. Do you have a larger one?",
            "options": [
              {
                "id": "a",
                "text": "suit"
              },
              {
                "id": "b",
                "text": "try"
              },
              {
                "id": "c",
                "text": "match on"
              },
              {
                "id": "d",
                "text": "fit"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Cần cỡ lớn hơn nên vấn đề là kích cỡ: fit.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "ene_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: These phones ...... in Vietnam and sold all over the world.",
            "options": [
              {
                "id": "a",
                "text": "make"
              },
              {
                "id": "b",
                "text": "are making"
              },
              {
                "id": "c",
                "text": "made"
              },
              {
                "id": "d",
                "text": "are made"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Điện thoại được làm ra nên dùng bị động: are + made.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "ene_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào cùng nghĩa với \"Someone stole my bike last night\"?",
            "options": [
              {
                "id": "a",
                "text": "My bike is stolen every night."
              },
              {
                "id": "b",
                "text": "My bike stole someone last night."
              },
              {
                "id": "c",
                "text": "My bike was stolen last night."
              },
              {
                "id": "d",
                "text": "My bike has stolen last night."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Quá khứ đơn chủ động chuyển thành was + phân từ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "ene_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Bạn hỏi: \"What do you think of the hotel?\" Câu nào cho thấy người nói không thích lắm?",
            "options": [
              {
                "id": "a",
                "text": "Well, it's… you know… OK, I guess."
              },
              {
                "id": "b",
                "text": "Oh, it's wonderful!"
              },
              {
                "id": "c",
                "text": "I'd love to come back."
              },
              {
                "id": "d",
                "text": "It was a real bargain!"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Well, khoảng ngừng, you know và I guess cho thấy sự ngần ngại.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "ene_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào phù hợp nhất cho e-mail khiếu nại trang trọng?",
            "options": [
              {
                "id": "a",
                "text": "Give me my money back now!"
              },
              {
                "id": "b",
                "text": "I would like a full refund for this order."
              },
              {
                "id": "c",
                "text": "I'm gonna tell everyone about this."
              },
              {
                "id": "d",
                "text": "You guys sent me junk."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "I would like… vừa lịch sự vừa nêu rõ yêu cầu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "ene_q03_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Items on sale can be exchanged but not refunded. Items at full price can be refunded within 14 days if you have your receipt.\" An mua một chiếc váy đúng giá 10 ngày trước, còn giữ hóa đơn. An có thể làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Only exchange the dress"
              },
              {
                "id": "b",
                "text": "Nothing, because it's too late"
              },
              {
                "id": "c",
                "text": "Get the money back"
              },
              {
                "id": "d",
                "text": "Get a refund without a receipt"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hàng đúng giá, trong 14 ngày và có hóa đơn thì được hoàn tiền.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "ene_q03_10",
            "type": "SINGLE_CHOICE",
            "content": "Một áo khoác giá 80 đô la, giảm 25%. Bạn có phiếu giảm thêm 10 đô la sau khi đã trừ. Bạn trả bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "45 dollars"
              },
              {
                "id": "b",
                "text": "55 dollars"
              },
              {
                "id": "c",
                "text": "60 dollars"
              },
              {
                "id": "d",
                "text": "50 dollars"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "80 × 75% = 60, rồi 60 - 10 = 50 đô la.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 9"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i03_midterm",
      "moduleId": "ene_m03",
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
            "id": "ene_qm_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: We've had this car ...... six years.",
            "options": [
              {
                "id": "a",
                "text": "for"
              },
              {
                "id": "b",
                "text": "since"
              },
              {
                "id": "c",
                "text": "from"
              },
              {
                "id": "d",
                "text": "until"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Six years là khoảng thời gian nên dùng for.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ene_qm_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I haven't seen the new bridge ...... .",
            "options": [
              {
                "id": "a",
                "text": "already"
              },
              {
                "id": "b",
                "text": "yet"
              },
              {
                "id": "c",
                "text": "just"
              },
              {
                "id": "d",
                "text": "since"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu phủ định, việc chưa xảy ra: yet ở cuối câu.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ene_qm_3",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "She has moved here in 2021."
              },
              {
                "id": "b",
                "text": "She moves here since 2021."
              },
              {
                "id": "c",
                "text": "She moved here in 2021."
              },
              {
                "id": "d",
                "text": "She has moved here since three years."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "In 2021 là mốc đã kết thúc nên dùng quá khứ đơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ene_qm_4",
            "type": "SINGLE_CHOICE",
            "content": "\"Rush hour\" là lúc nào?",
            "options": [
              {
                "id": "a",
                "text": "when buses are free"
              },
              {
                "id": "b",
                "text": "when shops open late"
              },
              {
                "id": "c",
                "text": "when trains stop running"
              },
              {
                "id": "d",
                "text": "when many people travel to or from work"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Rush hour là giờ cao điểm đi làm và tan làm.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ene_qm_5",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào vừa nêu ý kiến vừa có lý do?",
            "options": [
              {
                "id": "a",
                "text": "In my opinion, trees."
              },
              {
                "id": "b",
                "text": "I believe that we need more trees, because they keep the streets cool."
              },
              {
                "id": "c",
                "text": "Some people like trees."
              },
              {
                "id": "d",
                "text": "There are 40 trees on my street."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Có I believe that (ý kiến) và because (lý do).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ene_qm_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: There are ...... cars and not enough trees in this city.",
            "options": [
              {
                "id": "a",
                "text": "too many"
              },
              {
                "id": "b",
                "text": "too much"
              },
              {
                "id": "c",
                "text": "too"
              },
              {
                "id": "d",
                "text": "enough"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cars đếm được, số nhiều nên dùng too many.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ene_qm_7",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào cùng nghĩa với \"The box is too heavy for me to carry\"?",
            "options": [
              {
                "id": "a",
                "text": "The box is heavy enough to carry."
              },
              {
                "id": "b",
                "text": "I'm too strong to carry the box."
              },
              {
                "id": "c",
                "text": "The box isn't too heavy for me."
              },
              {
                "id": "d",
                "text": "I'm not strong enough to carry the box."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hộp quá nặng nghĩa là tôi không đủ khỏe để mang.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ene_qm_8",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: It's a free museum. You ...... buy a ticket.",
            "options": [
              {
                "id": "a",
                "text": "can't"
              },
              {
                "id": "b",
                "text": "have to"
              },
              {
                "id": "c",
                "text": "don't have to"
              },
              {
                "id": "d",
                "text": "has to"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Miễn phí nên không cần mua vé: don't have to.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ene_qm_9",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "Although I was tired, I finished the race."
              },
              {
                "id": "b",
                "text": "Although I was tired, but I finished the race."
              },
              {
                "id": "c",
                "text": "I was tired, although I finished the race, but."
              },
              {
                "id": "d",
                "text": "However I was tired I finished the race."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Although không đi cùng but.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ene_qm_10",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: Would you like to join us for dinner tonight? B: ......",
            "options": [
              {
                "id": "a",
                "text": "Yes, I like dinner."
              },
              {
                "id": "b",
                "text": "I'd love to, but I have to study. Maybe tomorrow?"
              },
              {
                "id": "c",
                "text": "No."
              },
              {
                "id": "d",
                "text": "I'd love, thank you."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Would you like to… được đáp bằng I'd love to, kèm lý do và dịp khác.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ene_qm_11",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I ...... play computer games every day, but now I don't have time.",
            "options": [
              {
                "id": "a",
                "text": "use to"
              },
              {
                "id": "b",
                "text": "am used to"
              },
              {
                "id": "c",
                "text": "used to"
              },
              {
                "id": "d",
                "text": "usually"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thói quen đã chấm dứt: used to + động từ gốc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ene_qm_12",
            "type": "SINGLE_CHOICE",
            "content": "\"I owe Lan 20 dollars.\" Câu này nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Lan has to give me 20 dollars."
              },
              {
                "id": "b",
                "text": "Lan gave me 20 dollars as a present."
              },
              {
                "id": "c",
                "text": "I found Lan's 20 dollars."
              },
              {
                "id": "d",
                "text": "I have to give Lan 20 dollars."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Owe là nợ, phải trả lại.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ene_qm_13",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: This castle ...... in 1650.",
            "options": [
              {
                "id": "a",
                "text": "built"
              },
              {
                "id": "b",
                "text": "was built"
              },
              {
                "id": "c",
                "text": "is built"
              },
              {
                "id": "d",
                "text": "has built"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Lâu đài được xây, mốc quá khứ: was built.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ene_qm_14",
            "type": "SINGLE_CHOICE",
            "content": "Trong e-mail khiếu nại trang trọng, câu kết nào phù hợp?",
            "options": [
              {
                "id": "a",
                "text": "I look forward to hearing from you."
              },
              {
                "id": "b",
                "text": "See you soon, bye!"
              },
              {
                "id": "c",
                "text": "Hurry up!"
              },
              {
                "id": "d",
                "text": "Lots of love,"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Look forward to + V-ing là câu kết trang trọng thường dùng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ene_qm_15",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Attention, passengers. The 10:20 train to Vinh is delayed. It will now leave at 10:45 from platform 3. Passengers for Hue can take the 10:30 train from platform 1.\" Người đi Vinh cần đến sân ga nào và lúc mấy giờ?",
            "options": [
              {
                "id": "a",
                "text": "Platform 1, 10:30"
              },
              {
                "id": "b",
                "text": "Platform 3, 10:20"
              },
              {
                "id": "c",
                "text": "Platform 1, 10:45"
              },
              {
                "id": "d",
                "text": "Platform 3, 10:45"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tàu 10:20 đi Vinh bị trễ, nay chạy lúc 10:45 từ sân ga 3.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ene_qm_16",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"I ordered a blue lamp on May 2. A green one was delivered on May 6. I have already sent two messages, but nobody has replied yet. I would like the correct lamp or a refund.\" Vấn đề là gì?",
            "options": [
              {
                "id": "a",
                "text": "The lamp arrived broken."
              },
              {
                "id": "b",
                "text": "The customer paid too much."
              },
              {
                "id": "c",
                "text": "The shop sent the wrong color."
              },
              {
                "id": "d",
                "text": "The lamp has not arrived yet."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đặt màu xanh dương nhưng nhận màu xanh lá.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          }
        ]
      },
      "estimatedMinutes": 16,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i04_pastperf",
      "moduleId": "ene_m04",
      "itemType": "ARTICLE",
      "title": "Bài 10.1: Trận đấu đã bắt đầu trước khi bạn đến, kể thế nào cho rõ?",
      "summary": "Thể thao và thi đấu, quá khứ hoàn thành, cách rút gọn 'd và hadn't.",
      "externalUrl": "https://www.youtube.com/watch?v=E7TLPg9ISIA",
      "contentText": "> Câu hỏi của bài: **so sánh \"When we arrived, the game started\" và \"When we arrived, the game had started.\" Trong câu nào bạn được xem trọn trận?**\n\nHọc xong bài này, bạn nói về thể thao và thi đấu, và sắp xếp hai việc trong quá khứ đúng thứ tự bằng quá khứ hoàn thành *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 10A, trang 84 và 85.*\n\n## 1. Thể thao và thi đấu\n\n| Từ | Nghĩa |\n| :--- | :--- |\n| win (a game), beat (a team) | thắng (một trận), đánh bại (một đội) |\n| lose (to), tie | thua (trước), hòa |\n| score a goal / a point | ghi bàn / ghi điểm |\n| train, coach, referee | tập luyện, huấn luyện viên, trọng tài |\n| match, race, tournament | trận đấu, cuộc đua, giải đấu |\n| fan, crowd, stadium | cổ động viên, đám đông, sân vận động |\n\n**Win và beat:** thắng một **trận, giải, huy chương** thì dùng *win*; thắng một **người, một đội** thì dùng *beat*. *We* **won** *the match. We* **beat** *the other team.* Không nói *We won the other team*.\n\n- **Play, do hay go?** *play* + trò chơi có bóng (*play tennis*), *go* + hoạt động -ing (*go swimming*), *do* + môn còn lại (*do yoga, do judo*).\n\n## 2. Quá khứ hoàn thành\n\n| Dạng | Cấu trúc | Ví dụ |\n| :--- | :--- | :--- |\n| Khẳng định | had + phân từ quá khứ | The game **had started**. |\n| Phủ định | hadn't + phân từ quá khứ | We **hadn't bought** tickets. |\n| Câu hỏi | Had … + phân từ quá khứ | **Had** they **met** before? |\n\nDùng khi bạn đang kể ở quá khứ và phải nói về một việc **xảy ra trước đó nữa**. Hãy hình dung hai điểm trên đường thời gian: việc xảy ra **trước** dùng *had*, việc xảy ra **sau** dùng quá khứ đơn.\n\nĐó là lời đáp cho câu hỏi đầu bài: câu **thứ nhất**. *The game started* nghĩa là trận đấu bắt đầu đúng lúc bạn đến. *The game* **had started** nghĩa là trận đấu bắt đầu trước, nên bạn đã lỡ phần đầu.\n\n- **Từ hay đi kèm:** *already, just, never, before, by the time, because*: *She was nervous* **because** *she* **had never played** *in a stadium* **before**.\n- **Kể đúng thứ tự thì không cần had:** *I got up, had breakfast and left.* Chỉ dùng had khi bạn **quay lại** việc trước đó.\n- **'d có hai nghĩa:** *She'd won* = *had won* (sau 'd là phân từ). *She'd win* = *would win* (sau 'd là động từ gốc).\n\n> [!EXAMPLE] Ví dụ 1: Trận chung kết của trường\n> *\"Last Sunday, our volleyball team* **played** *in the city final. We* **were** *nervous, because we* **had lost** *to the same team twice.* **By the time** *our bus* **arrived***, the other team* **had already warmed up**.\n> *We* **lost** *the first set. Then our captain* **remembered** *something. She* **had watched** *a video of their games the night before, and she* **had noticed** *that they always hit the ball to the left. So we* **moved** *to the left, and it* **worked**!\n> *We* **won** *the match three sets to one. I* **had never heard** *a crowd like that before.\"*\n> **Phân tích:** mọi động từ có had đều kể việc xảy ra trước một mốc trong truyện: thua hai lần trước trận này, khởi động trước khi xe đến, xem video đêm trước.\n\n> [!EXAMPLE] Ví dụ 2: Vì sao? Trả lời bằng had\n> *Why was Minh so tired?* → *He* **had run** *ten kilometers.*\n> *Why couldn't you get in?* → *I***'d left** *my ticket at home.*\n> *Why was the coach angry?* → *Two players* **hadn't come** *to training.*\n> **Luyện:** viết hai lý do có had cho câu *The fans were very happy because…*",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i04_reported",
      "moduleId": "ene_m04",
      "itemType": "ARTICLE",
      "title": "Bài 10.2: Kể lại lời người khác nói, và đưa ví dụ cho dễ hiểu",
      "summary": "Bộ phận cơ thể, đọc tìm thông tin, từ nối đưa ví dụ và câu tường thuật.",
      "externalUrl": "https://www.youtube.com/watch?v=lcnVMh0tR9w",
      "contentText": "> Câu hỏi của bài: **huấn luyện viên nói hôm thứ Hai: \"I'm tired today.\" Đến thứ Năm bạn kể lại. Có mấy từ phải đổi?**\n\nHọc xong bài này, bạn kể lại lời nói với thì và đại từ đúng, đưa ví dụ minh họa và tìm nhanh thông tin trong một bài về thể thao *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 10B và 10C, trang 86 đến 89.*\n\n## 1. Bộ phận cơ thể và chấn thương\n\n| Vùng | Từ |\n| :--- | :--- |\n| Đầu và cổ | forehead (trán), chin (cằm), neck (cổ) |\n| Tay | shoulder (vai), elbow (khuỷu), wrist (cổ tay) |\n| Thân | chest (ngực), waist (eo), back (lưng) |\n| Chân | knee (đầu gối), ankle (cổ chân), toe (ngón chân) |\n\nTiếng Anh dùng **tính từ sở hữu** với cơ thể: *I hurt* **my** *knee*, không nói *I hurt the knee*.\n\n## 2. Đưa ví dụ\n\n| Từ nối | Vị trí | Ví dụ |\n| :--- | :--- | :--- |\n| for example, / for instance, | đầu câu mới | Some sports are cheap. **For example**, you only need shoes to run. |\n| such as | giữa câu, trước danh từ | Water sports **such as** surfing are popular here. |\n| like | giống such as, thân mật hơn | I love team sports **like** basketball. |\n\n**Khi đọc,** hãy dùng ví dụ để hiểu ý chính. Nếu một từ trước *such as* là từ mới, các danh từ sau nó sẽ giải thích hộ bạn: *injuries such as broken wrists and cut knees*.\n\n## 3. Câu tường thuật\n\nKhi kể lại, lời nói lùi về quá khứ nên động từ thường **lùi một bậc thì**.\n\n| Lời gốc | Kể lại |\n| :--- | :--- |\n| \"I **train** every day.\" | She said (that) she **trained** every day. |\n| \"I**'m training** hard.\" | He said (that) he **was training** hard. |\n| \"We **won**.\" / \"We**'ve won**.\" | They said (that) they **had won**. |\n| \"I**'ll** play.\" | She said (that) she **would** play. |\n| \"I **can** swim.\" | He said (that) he **could** swim. |\n\n- **Đại từ đổi theo người nói:** *\"I love* **my** *team\"* → *He said* **he** *loved* **his** *team*.\n- **Từ chỉ thời gian đổi theo lúc kể:** *today* → *that day*, *tomorrow* → *the next day*, *yesterday* → *the day before*.\n- **Say và tell:** *He* **said** *that…* nhưng *He* **told me** *that…* Sau *tell* phải có người nghe.\n- **That** đọc rất nhẹ, gần như /thət/, và có thể bỏ: *He said it had changed his life.*\n\nĐó là lời đáp cho câu hỏi đầu bài: **ba** từ. *I* thành *he* hoặc *she*, *am* thành *was*, *today* thành *that day*: *She said* **she was** *tired* **that day**.\n\n> [!EXAMPLE] Ví dụ 1: Bài viết ngắn về một huấn luyện viên\n> *\"Bich Ngoc teaches wheelchair basketball in Can Tho. She* **told** *me that she* **had been** *a swimmer before her accident. 'I* **didn't want** *to do any sport again,' she* **said***. Then a friend took her to a game.*\n> *She* **said** *that basketball* **had given** *her a new team and new goals. Her players do many exercises.* **For example***, they push their chairs up a small hill twenty times. They also need strong* **shoulders** *and* **wrists***, so they do activities* **such as** *swimming.*\n> *I asked about the future. She* **said** *she* **would open** *a second class in June, and that anyone* **could join**.\"\n> **Đọc tìm tin:** *Môn cũ của cô là gì? Vì sao họ bơi? Khi nào có lớp mới?* → bơi lội; để khỏe vai và cổ tay; tháng 6.\n\n> [!EXAMPLE] Ví dụ 2: Tin nhắn chuyển lời\n> **Coach (gọi điện):** *\"I'm stuck in traffic. Start without me. I'll be there in twenty minutes. Tell Khang he can't play, because he missed training yesterday.\"*\n> **Bạn kể lại cho đội:** *The coach* **said he was** *stuck in traffic and* **would be** *here in twenty minutes. He* **told us to start** *without him. He also* **said that Khang couldn't play***, because he* **had missed** *training yesterday.*\n> **Lưu ý:** mệnh lệnh kể lại bằng *told + người + to*. Chữ yesterday giữ nguyên vì bạn kể lại ngay trong ngày.\n\n> [!TIP] Góc nhìn Việt Nam\n> Tại Asian Para Games ở Aichi-Nagoya, ngày 21/10/2026, nội dung 100 mét ếch nam SB5 có hai kình ngư Việt Nam trên bục: Đỗ Thanh Hải giành vàng (1 phút 33,91 giây) và Lê Tiến Đạt giành bạc (1 phút 36,63 giây). Theo báo Sài Gòn Giải Phóng, thứ hạng này đảo ngược kết quả ở kỳ Hàng Châu trước đó. Đây là chỗ dùng quá khứ hoàn thành rất tự nhiên: *Thanh Hai won gold in 2026. At the Games before that, Tien Dat* **had won** *gold and Thanh Hai* **had won** *silver.*\n> Nguồn: [Sài Gòn Giải Phóng (tiếng Anh), 22/10/2026](https://en.sggp.org.vn/asian-para-games-2026-vietnam-wins-swimming-gold-post130448.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i04_inquiry",
      "moduleId": "ene_m04",
      "itemType": "ARTICLE",
      "title": "Bài 10.3: Hỏi thông tin dịch vụ sao cho lịch sự và đủ ý",
      "summary": "Câu hỏi gián tiếp, hỏi về dịch vụ, tỏ ra sẵn lòng giúp và nói tiếp khi người kia chưa hiểu.",
      "externalUrl": "https://www.youtube.com/watch?v=CzoxIVPtPgI",
      "contentText": "> Câu hỏi của bài: **bạn hỏi \"Could you tell me where is the pool?\" Nhân viên vẫn chỉ đường, nhưng trật tự từ sai ở đâu?**\n\nHọc xong bài này, bạn hỏi giá, giờ, điều kiện của một dịch vụ bằng câu hỏi gián tiếp, và giúp người khác khi bạn là nhân viên *(CLO1, CLO3, CLO4, CLO8)*.\n\n*Dùng cùng giáo trình, bài 10D, trang 90 và 91.*\n\n## 1. Câu hỏi gián tiếp\n\nCâu hỏi thẳng *How much is it?* không sai, nhưng với người lạ, một câu mở mềm hơn làm cả cuộc trò chuyện dễ chịu hơn. Sau câu mở, phần còn lại có **trật tự của câu kể**.\n\n| Câu hỏi thẳng | Câu hỏi gián tiếp |\n| :--- | :--- |\n| Where **is the pool**? | **Could you tell me** where **the pool is**? |\n| What time **does it open**? | **Do you know** what time **it opens**? |\n| **Do you have** yoga classes? | **I'd like to know if** you **have** yoga classes. |\n| How much **does it cost**? | **I was wondering** how much **it costs**. |\n\nĐó là lời đáp cho câu hỏi đầu bài: sau *Could you tell me*, động từ **đứng sau chủ ngữ**: *Could you tell me where* **the pool is**? Phần đảo ngữ đã nằm ở *Could you* rồi, không đảo lần thứ hai.\n\n- **Câu hỏi yes/no** đổi sang gián tiếp bằng **if**: *Do you know* **if** *it's open on Sundays?*\n- **Bỏ do, does, did:** *what time* **it opens**, không nói *what time does it opens*.\n- **I was wondering** ở thì quá khứ nhưng nói về lúc này. Quá khứ ở đây chỉ làm câu mềm hơn.\n\n## 2. Khi bạn là người được hỏi\n\n| Việc | Câu mẫu |\n| :--- | :--- |\n| Chào và đề nghị giúp | Good morning. How can I help you? |\n| Hỏi thêm để hiểu nhu cầu | Are you looking for a morning or an evening class? |\n| Chưa biết câu trả lời | I'm not sure, but I can find out for you. |\n| Đề nghị thêm | Would you like to see the gym first? |\n| Kết | Is there anything else I can help you with? |\n\n**Chưa hiểu thì nói tiếp thế nào?** *Sorry, I didn't catch the price. / Do you mean every day or only on weekdays? / So that's 30 dollars a month, right?* Câu cuối là quan trọng nhất: **nhắc lại dữ kiện** để người kia sửa ngay nếu sai.\n\n> [!EXAMPLE] Ví dụ 1: Hỏi về phòng tập\n> **Receptionist:** City Gym, good afternoon. How can I help you?\n> **Duc:** Hi. **I was wondering if** you **have** classes for beginners.\n> **Receptionist:** Yes, we do. Are you interested in yoga, boxing or swimming?\n> **Duc:** Swimming. **Could you tell me** how much **it costs**?\n> **Receptionist:** It's 45 dollars for ten lessons. Students get 20% off.\n> **Duc:** So that's 36 dollars for me, **right**?\n> **Receptionist:** Exactly. You just have to show your student card.\n> **Duc:** Great. And **do you know if** the pool **is** busy in the evening?\n> **Receptionist:** **I'm not sure, but I can find out for you.** Would you like to hold for a moment?\n> **Phân tích:** Duc tự tính lại (45 × 80% = 36) và hỏi right để xác nhận. Người trực không đoán bừa mà đề nghị đi hỏi.\n\n> [!EXAMPLE] Ví dụ 2: Danh sách sáu câu hỏi trước khi trả tiền\n> *1. Could you tell me what* **the price includes**?\n> *2. Do you know if there***'s** *an extra fee?*\n> *3. I'd like to know how long* **the course lasts**.\n> *4. Could you tell me who* **teaches** *it?*\n> *5. I was wondering if I* **can** *cancel.*\n> *6. Do you know when the next course* **starts**?\n> **Ghi chú câu 4:** khi who là chủ ngữ, trật tự từ giữ nguyên như câu hỏi thẳng *Who teaches it?*\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Had cho cả hai việc:** *When I had arrived, they had left* thừa một had. Việc sau dùng quá khứ đơn: *When I* **arrived***, they* **had left**.\n> **Said me:** *He said me that…* sai, phải là *He* **told me** *that…* hoặc *He* **said** *that…*\n> **Won một đội:** *We won them* sai, phải là *We* **beat** *them*.\n> **Đảo ngữ hai lần:** *Can you tell me when does it start?* sai, phải là *…when it* **starts**?\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chia động từ ở quá khứ đơn hoặc quá khứ hoàn thành: *We (arrive) ...... late, and the race (already finish) ...... . Linh was happy because she (never win) ...... a medal before. After the team (train) ...... for a year, they (beat) ...... the champions.*\n2. Kể lại vào tuần sau: *\"I'm too tired to play today.\" (Huy) / \"We'll win tomorrow.\" (the players) / \"I hurt my ankle.\" (Trang)*\n3. Đổi sang câu hỏi gián tiếp: *Where is the locker room? (Could you tell me…) / Do you have student prices? (I was wondering…) / What time does the class finish? (Do you know…)*\n4. Phỏng vấn một bạn về môn thể thao họ thích trong năm phút, rồi viết 80 từ kể lại bằng câu tường thuật.\n\n*Đáp án: (1) arrived, had already finished, had never won, had trained, beat. (2) Huy said (that) he was too tired to play that day. The players said they would win the next day. Trang said she had hurt her ankle. (3) Could you tell me where the locker room is? I was wondering if you have student prices. Do you know what time the class finishes? (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Past perfect](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/past-perfect).\n- [British Council LearnEnglish: Reported speech, statements](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/reported-speech-statements).",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i04_fc",
      "moduleId": "ene_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 10: Sports and fitness (10 thẻ)",
      "summary": "Thể thao, cơ thể, quá khứ hoàn thành, câu tường thuật và câu hỏi gián tiếp.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ene_fc04_1",
            "front": "Win hay beat: the match, the other team, a medal",
            "back": "win the match, beat the other team, win a medal"
          },
          {
            "id": "ene_fc04_2",
            "front": "Play, do hay go: tennis, yoga, swimming",
            "back": "play tennis, do yoga, go swimming"
          },
          {
            "id": "ene_fc04_3",
            "front": "Khi nào dùng quá khứ hoàn thành?",
            "back": "Cho việc xảy ra trước một việc khác trong quá khứ: had + phân từ"
          },
          {
            "id": "ene_fc04_4",
            "front": "She'd won và She'd win khác nhau thế nào?",
            "back": "She had won / She would win"
          },
          {
            "id": "ene_fc04_5",
            "front": "Elbow, wrist, knee, ankle nghĩa là gì?",
            "back": "khuỷu tay, cổ tay, đầu gối, cổ chân"
          },
          {
            "id": "ene_fc04_6",
            "front": "Kể lại: \"I will play,\" she said.",
            "back": "She said (that) she would play."
          },
          {
            "id": "ene_fc04_7",
            "front": "Kể lại: \"We won,\" they said.",
            "back": "They said (that) they had won."
          },
          {
            "id": "ene_fc04_8",
            "front": "Say và tell khác nhau ở đâu?",
            "back": "say that ... / tell someone that ..."
          },
          {
            "id": "ene_fc04_9",
            "front": "Đổi sang gián tiếp: Where is the pool?",
            "back": "Could you tell me where the pool is?"
          },
          {
            "id": "ene_fc04_10",
            "front": "Hai cách đưa ví dụ",
            "back": "For example, ... / such as + danh từ"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i04_quiz",
      "moduleId": "ene_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 10: Sports and fitness (10 câu • 12 phút)",
      "summary": "Kiểm tra từ vựng thể thao, quá khứ hoàn thành, câu tường thuật và câu hỏi gián tiếp.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "ene_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Our team ...... the champions 3 to 2 last night.",
            "options": [
              {
                "id": "a",
                "text": "beat"
              },
              {
                "id": "b",
                "text": "won"
              },
              {
                "id": "c",
                "text": "scored"
              },
              {
                "id": "d",
                "text": "tied"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đánh bại một đội dùng beat. Win đi với trận đấu hoặc giải.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "ene_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: When I got to the station, the train ...... , so I took a taxi.",
            "options": [
              {
                "id": "a",
                "text": "has left"
              },
              {
                "id": "b",
                "text": "had left"
              },
              {
                "id": "c",
                "text": "leaves"
              },
              {
                "id": "d",
                "text": "was leave"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tàu chạy trước khi tôi đến nên dùng quá khứ hoàn thành.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "ene_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "\"When we arrived, the show had finished.\" Điều gì xảy ra trước?",
            "options": [
              {
                "id": "a",
                "text": "We arrived."
              },
              {
                "id": "b",
                "text": "Both happened at the same time."
              },
              {
                "id": "c",
                "text": "The show finished."
              },
              {
                "id": "d",
                "text": "The show started again."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Việc có had xảy ra trước.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "ene_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Bộ phận nào nằm giữa bàn tay và cánh tay?",
            "options": [
              {
                "id": "a",
                "text": "the ankle"
              },
              {
                "id": "b",
                "text": "the knee"
              },
              {
                "id": "c",
                "text": "the chin"
              },
              {
                "id": "d",
                "text": "the wrist"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Wrist là cổ tay. Ankle là cổ chân.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "ene_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Lan nói: \"I can't come to the game.\" Câu kể lại nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Lan said me she can't come to the game."
              },
              {
                "id": "b",
                "text": "Lan said she couldn't come to the game."
              },
              {
                "id": "c",
                "text": "Lan told that I couldn't come to the game."
              },
              {
                "id": "d",
                "text": "Lan said she can't came to the game."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Can lùi thành could, I đổi thành she, và sau said không có người nghe.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "ene_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "He told me that he had lost his ticket."
              },
              {
                "id": "b",
                "text": "He said me that he had lost his ticket."
              },
              {
                "id": "c",
                "text": "He told that he had lost his ticket."
              },
              {
                "id": "d",
                "text": "He told to me that he has lose his ticket."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tell + người nghe + that.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "ene_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "Could you tell me what time does the gym open?"
              },
              {
                "id": "b",
                "text": "Could you tell me what time opens the gym?"
              },
              {
                "id": "c",
                "text": "Could you tell me what time is the gym open it?"
              },
              {
                "id": "d",
                "text": "Could you tell me what time the gym opens?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Sau câu mở, dùng trật tự câu kể và bỏ does.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "ene_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Khách hỏi một điều bạn chưa biết. Câu trả lời nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "I don't know. Sorry."
              },
              {
                "id": "b",
                "text": "Why do you want to know?"
              },
              {
                "id": "c",
                "text": "I'm not sure, but I can find out for you."
              },
              {
                "id": "d",
                "text": "Maybe yes, maybe no."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Trung thực là chưa biết và đề nghị giúp tiếp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "ene_q04_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Rosa was happy at the finish line. She hadn't run a race since her accident in 2023, and her doctor had told her to walk the last part. She ran all of it.\" Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Rosa didn't do what the doctor had said."
              },
              {
                "id": "b",
                "text": "Rosa had an accident during the race."
              },
              {
                "id": "c",
                "text": "Rosa walked the last part."
              },
              {
                "id": "d",
                "text": "Rosa ran many races after 2023."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bác sĩ dặn đi bộ đoạn cuối, nhưng cô chạy hết.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "ene_q04_10",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Swimming pool: 5 dollars a visit, or 40 dollars a month. Classes: 60 dollars for 8 lessons. People who pay monthly get 10 dollars off any class.\" Tân bơi 12 lần một tháng, không học lớp. Cách nào rẻ nhất?",
            "options": [
              {
                "id": "a",
                "text": "Pay for each visit"
              },
              {
                "id": "b",
                "text": "Pay monthly"
              },
              {
                "id": "c",
                "text": "Pay for 8 lessons"
              },
              {
                "id": "d",
                "text": "Pay monthly and take a class"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "12 lần × 5 = 60 đô la, đắt hơn 40 đô la một tháng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 10"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i05_patterns",
      "moduleId": "ene_m05",
      "itemType": "ARTICLE",
      "title": "Bài 11.1: \"I enjoy to cook\" sai ở đâu? Động từ theo sau động từ",
      "summary": "Đồ đạc trong nhà và ba nhóm động từ: theo sau là -ing, là to, hoặc cả hai.",
      "externalUrl": "https://www.youtube.com/watch?v=0OC280Vt5ew",
      "contentText": "> Câu hỏi của bài: **\"I stopped to smoke\" và \"I stopped smoking\" khác nhau một chữ. Câu nào làm bác sĩ vui?**\n\nHọc xong bài này, bạn gọi tên đồ dùng trong nhà, mô tả ngôi nhà mơ ước và chọn đúng -ing hoặc to sau động từ *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 11A, trang 94 và 95.*\n\n## 1. Đồ dùng trong nhà\n\n| Phòng | Từ | Nghĩa |\n| :--- | :--- | :--- |\n| Bếp | sink, oven, dishwasher, cupboard | bồn rửa, lò nướng, máy rửa bát, tủ bếp |\n| Phòng ngủ | pillow, blanket, sheets, closet | gối, chăn, ga giường, tủ quần áo |\n| Phòng tắm | towel, mirror, faucet, bathtub | khăn tắm, gương, vòi nước, bồn tắm |\n| Cả nhà | curtain, rug, lamp, stairs | rèm, thảm, đèn, cầu thang |\n\n## 2. Ba nhóm động từ\n\n| Theo sau là -ing | Theo sau là to + động từ | Cả hai, nghĩa gần như nhau |\n| :--- | :--- | :--- |\n| enjoy, finish, avoid | want, would like, hope | like, love, hate |\n| keep, mind, suggest | decide, plan, agree | start, begin |\n| can't stand, miss | learn, need, promise | prefer, continue |\n\n- **Mẹo nhớ:** -ing thường nói về **việc đã có hoặc đang có thật** (*enjoy, finish, miss*). *To* thường nhìn **về phía trước** (*hope, plan, decide*).\n- **Sau giới từ luôn là -ing:** *I'm interested* **in moving***. / She's good* **at fixing** *things.*\n- **Mục đích dùng to:** *I bought a lamp* **to read** *in bed*, không nói *for read*.\n\n## 3. Đổi dạng, đổi nghĩa\n\n| | -ing | to + động từ |\n| :--- | :--- | :--- |\n| stop | I stopped **eating** meat. (thôi không ăn nữa) | I stopped **to eat**. (dừng lại để ăn) |\n| remember | I remember **locking** the door. (nhớ là đã khóa) | Remember **to lock** the door. (nhớ phải khóa) |\n| try | Try **opening** the window. (thử xem có tác dụng không) | I tried **to open** it, but I couldn't. (cố gắng) |\n\nĐó là lời đáp cho câu hỏi đầu bài: **I stopped smoking**, nghĩa là đã bỏ thuốc. *I stopped* **to smoke** nghĩa là đang làm gì đó thì dừng lại để hút.\n\n> [!EXAMPLE] Ví dụ 1: Tìm phòng trọ\n> **Agent:** So, what kind of place are you looking for?\n> **Yen:** I**'d like to live** near the university, and I**'m planning to share** with a friend.\n> **Agent:** Do you **mind climbing** stairs? This apartment is on the fifth floor, and there's no elevator.\n> **Yen:** I don't **mind walking** up, but I**'d prefer to have** a real kitchen. I **love cooking**, and I **can't stand washing** dishes in the bathroom!\n> **Agent:** This one has a small oven and a big **sink**. The last student **decided to leave** the **curtains** and a **rug**, too.\n> **Yen:** Great. When can we see it?\n> **Agent:** I **finish working** at five. Just **remember to bring** your ID.\n> **Phân tích:** mind, love, can't stand, finish đi với -ing. Would like, plan, decide, remember (việc phải làm) đi với to.\n\n> [!EXAMPLE] Ví dụ 2: Ngôi nhà mơ ước trong sáu câu\n> *\"I* **hope to have** *a small house near a river one day. I* **enjoy sitting** *outside in the evening, so I* **want to build** *a balcony with two chairs. I don't* **need to have** *a big TV, because I* **prefer reading***. I***'d like to have** *a long table for friends. I'm not very good* **at cleaning***, so I***'m planning to buy** *a robot for the floor. And I* **promise to invite** *you!\"*\n> **Luyện:** viết sáu câu về ngôi nhà mơ ước của bạn, dùng ít nhất ba động từ đi với to và hai động từ đi với -ing.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i05_housework",
      "moduleId": "ene_m05",
      "itemType": "ARTICLE",
      "title": "Bài 11.2: Ai làm việc nhà? Hiểu ý ẩn, chỗ bị lược và mạo từ",
      "summary": "Việc nhà, hiểu và diễn giải thông tin, lược từ, mạo từ a, the hoặc không có, chất liệu và quần áo.",
      "externalUrl": "https://www.youtube.com/watch?v=aeYfLdUIeXo",
      "contentText": "> Câu hỏi của bài: **A: \"Can you wash the dishes?\" B: \"I already have.\" B đã bỏ bớt những từ nào, và vì sao A vẫn hiểu?**\n\nHọc xong bài này, bạn nói về việc nhà, suy ra điều người nói không nói thẳng, hiểu câu bị lược và dùng đúng mạo từ *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 11B và 11C, trang 96 đến 99.*\n\n## 1. Việc nhà\n\n| do | make | động từ khác |\n| :--- | :--- | :--- |\n| do the dishes, do the laundry | make the bed | take out the garbage, sweep the floor |\n| do the ironing | make dinner | vacuum the rug, dust the shelves |\n| do the housework, do chores | make a mess | set / clear the table, water the plants |\n\n**Housework và homework:** *housework* là việc nhà, *homework* là bài tập về nhà. Cả hai không đếm được: *a lot of housework*. *A chore* thì đếm được: *I have three chores today*.\n\n## 2. Hiểu ý ẩn và chỗ bị lược\n\nNgười bản ngữ **bỏ những từ người nghe đã biết**. Muốn hiểu, bạn hãy tự điền lại phần bị bỏ.\n\n| Bạn nghe | Đủ câu |\n| :--- | :--- |\n| I already have. | I**'ve** already **washed the dishes**. |\n| Want some help? | **Do you** want some help? |\n| Not yet, but I will. | **I haven't done it** yet, but I will **do it**. |\n| He cooks more than I do. | He cooks more than I **cook**. |\n\nĐó là lời đáp cho câu hỏi đầu bài: B bỏ **washed the dishes**. Trợ động từ *have* giữ lại thì, còn câu hỏi của A vừa nhắc việc rửa bát nên không cần lặp.\n\n**Ý ẩn:** *The garbage isn't going to walk out by itself.* Đây không phải tin về rác, mà là lời **nhắc bạn đi đổ rác**. Hãy hỏi: người nói **muốn mình làm gì** khi nói câu này?\n\n## 3. A, the hay không có gì?\n\n| Dùng | Khi nào | Ví dụ |\n| :--- | :--- | :--- |\n| a / an | nhắc lần đầu, một cái bất kỳ, nghề nghiệp | I bought **a** jacket. She's **an** engineer. |\n| the | người nghe biết cái nào, chỉ có một | **The** jacket has lights. **The** sun is hot. |\n| không có | nói chung, số nhiều hoặc không đếm được | **Smart watches** are popular. I love **music**. |\n\n- **Nói chung thì không dùng the:** *Children need sleep*, không nói *The children need the sleep*.\n- **Cụm cố định không có mạo từ:** *at home, at work, go to bed, by bus, have breakfast*.\n- **A hay an tùy âm:** *an hour* (h câm), *a uniform* (âm /j/).\n\n**Chất liệu và quần áo:** *cotton, wool, leather, silk, plastic, metal, rubber*. Nói *It's* **made of** *cotton* hoặc *a* **cotton** *shirt*. Phần của áo: *sleeve* (tay áo), *collar* (cổ áo), *button* (nút), *pocket* (túi).\n\n> [!EXAMPLE] Ví dụ 1: Bảng phân việc trong phòng trọ\n> **Tam:** Did you see **the** chart on **the** fridge?\n> **Joon:** I did. Whose turn is it to **do the laundry**?\n> **Tam:** Yours. And you were going to **vacuum** last night.\n> **Joon:** I know. I will! I just finished **work**.\n> **Tam:** Hmm. **The** kitchen floor has **a** very interesting color today.\n> **Joon:** OK, OK. **You want me to sweep it.**\n> **Tam:** Would you? I'd do it, but I've **done the dishes** all week.\n> **Joon:** You have. Sorry. I'll do **the** floor now, and **the** laundry after **dinner**.\n> **Phân tích:** câu *very interesting color* là lời nhắc sàn bẩn, và Joon hiểu ngay. I did, I will, You have đều lược phần đã biết.\n\n> [!EXAMPLE] Ví dụ 2: Điền mạo từ\n> *\"Last month I got ...... smart shirt. ...... shirt is made of ...... cotton, and it has ...... tiny sensor in ...... left sleeve. It tells me when I sit for too long. ...... technology is great, but now my shirt sounds like my mother.\"*\n> **Đáp án:** *a, The, (không có), a, the, (không có).*\n> **Vì sao:** lần đầu nhắc áo dùng a, lần sau dùng the. Cotton và technology nói chung nên không có mạo từ.\n\n> [!TIP] Góc nhìn Việt Nam\n> Tại một hội thảo ở Hà Nội tháng 10/2026, Bộ Nội vụ cho biết theo ước tính từ điều tra lao động, việc làm, đến năm 2025 phụ nữ Việt Nam dành thời gian làm việc nhà và chăm sóc gia đình không lương gấp **1,68 lần** nam giới. Mục tiêu đến năm 2030 là 1,4 lần. Hãy tập diễn giải con số: nếu nam giới làm 10 giờ thì phụ nữ làm khoảng 17 giờ. Câu tiếng Anh: *Women* **spend** *about 1.7 times as many hours on* **housework** *as men.*\n> Nguồn: [Việt Nam News, 9/10/2026 (tiếng Anh)](https://vietnamnews.vn/society/1801503/care-economy-can-help-drive-empowerment-of-women-deputy-minister.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i05_describe",
      "moduleId": "ene_m05",
      "itemType": "ARTICLE",
      "title": "Bài 11.3: Viết mô tả ngôi nhà khiến người lạ muốn đến ở",
      "summary": "Trật tự tính từ, làm cho bài viết hấp dẫn, bố cục bài mô tả nhà để trao đổi.",
      "externalUrl": "https://www.youtube.com/watch?v=qcOfYlMfDz0",
      "contentText": "> Câu hỏi của bài: **\"a wooden old nice table\" nghe rất lạ, dù từ nào cũng đúng. Trật tự nào mới tự nhiên?**\n\nHọc xong bài này, bạn xếp đúng trật tự tính từ và viết bài mô tả nhà 120 đến 150 từ có chi tiết cụ thể *(CLO1, CLO3, CLO4)*.\n\n*Dùng cùng giáo trình, bài 11D, trang 100 và 101.*\n\n## 1. Trật tự tính từ\n\n| 1 | 2 | 3 | 4 | 5 | 6 |\n| :---: | :---: | :---: | :---: | :---: | :---: |\n| ý kiến | kích cỡ | tuổi | màu | xuất xứ | chất liệu |\n| beautiful | big | old | white | Vietnamese | wooden |\n| comfortable | small | modern | dark blue | Italian | leather |\n\nĐó là lời đáp cho câu hỏi đầu bài: ý kiến → tuổi → chất liệu: *a* **nice old wooden** *table*. Quy tắc dễ nhớ: **ý kiến của bạn đứng đầu**, còn điều **thuộc về bản chất** của vật (chất liệu) đứng sát danh từ.\n\n- **Hai hoặc ba tính từ là đủ.** Bốn tính từ liền nhau làm người đọc mệt: hãy tách sang câu khác.\n- **Sau be thì dùng and:** *The room is bright* **and** *quiet.*\n\n## 2. Làm cho bài viết hấp dẫn\n\n| Kỹ thuật | Nhạt | Hay hơn |\n| :--- | :--- | :--- |\n| Chi tiết cụ thể | There's a nice view. | From the balcony, you can watch the fishing boats come home. |\n| Tính từ mạnh | The kitchen is very small. | The kitchen is tiny, but it has everything you need. |\n| Giác quan | There's a garden. | In the morning, the garden smells of jasmine. |\n| Nói với người đọc | The market is near. | You can walk to the market in five minutes. |\n\n**Trung thực vẫn hấp dẫn.** Nêu một điểm chưa tốt (*There's no elevator, but it's only two floors up*) làm người đọc tin những phần còn lại.\n\n## 3. Bố cục\n\n1. **Mở:** nhà loại gì, ở đâu, hợp với ai.\n2. **Bên trong:** đi từng phòng theo thứ tự, mỗi phòng một chi tiết đáng nhớ.\n3. **Xung quanh:** đi bộ được đến đâu, đi lại thế nào.\n4. **Kết:** quy định của nhà và lời mời.\n\n> [!EXAMPLE] Ví dụ 1: Bài mẫu: đổi nhà hai tuần\n> \"**Charming old house near Hoi An. Sleeps four.**\n> *Our* **small yellow** *house is on a quiet street, ten minutes by bike from the beach. It's perfect for a family or two couples.*\n> *Downstairs, there's a* **bright modern** *kitchen with* **a long wooden** *table where we have breakfast. The living room has* **comfortable old leather** *chairs and a lot of books in three languages. Upstairs, you'll find two bedrooms with* **white cotton** *curtains. From the big one, you can hear the river at night.*\n> *There's a tiny garden, and you* **can** *pick the herbs! You* **don't have to** *water it, because our neighbor loves* **doing** *it.*\n> *The house doesn't have air conditioning, but the thick walls keep it cool. You* **can't** *smoke inside, and please* **remember to feed** *our cat, Mit.*\n> *We***'d like to spend** *two weeks in a big city in July. Are you* **interested in changing** *places?\"*\n> **Nhận xét:** khoảng 140 từ. Mỗi phòng có một hình ảnh riêng, bài nêu rõ một điểm yếu và dùng lại ngữ pháp của Unit 8 và Unit 11.\n\n> [!EXAMPLE] Ví dụ 2: Nâng cấp một câu trong ba bước\n> **Gốc:** *There is a sofa in the living room.*\n> **Bước 1, tính từ:** *There is a* **big soft gray** *sofa in the living room.*\n> **Bước 2, chi tiết:** *There is a big soft gray sofa* **next to the window**.\n> **Bước 3, người đọc:** *There's a big soft gray sofa next to the window,* **where you can read and fall asleep**.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **To sau enjoy, finish, mind:** *I enjoy to live here* sai, phải là *I enjoy* **living** *here*.\n> **-ing sau want, decide:** *I decided moving* sai, phải là *I decided* **to move**.\n> **The khi nói chung:** *The technology changes the life* sai nếu nói chung, phải là *Technology changes life*.\n> **Made my homework:** sai, phải là **did** *my homework*. Nhưng *make the bed* thì đúng.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chia động từ dạng -ing hoặc to: *She enjoys (paint) ...... walls. We decided (buy) ...... a rug. Would you mind (turn off) ...... the lamp? I hope (find) ...... a bigger place. He's good at (fix) ...... faucets.*\n2. Xếp lại tính từ: *a (leather / black / beautiful) bag; two (wooden / small / old) chairs; a (Japanese / modern / big) television*\n3. Viết lại câu đủ cho lời đáp: *A: Have you taken out the garbage? B: No, but I will.*\n4. Viết bài 120 đến 150 từ mô tả nơi bạn ở để trao đổi nhà trong hai tuần. Nhớ nêu một điểm chưa tốt.\n\n*Đáp án: (1) painting, to buy, turning off, to find, fixing. (2) a beautiful black leather bag; two small old wooden chairs; a big modern Japanese television. (3) No, I haven't taken out the garbage, but I will take it out. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Verbs followed by -ing or infinitive](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/verbs-followed-ing-or-infinitive).\n- [British Council LearnEnglish: Adjective order](https://learnenglish.britishcouncil.org/free-resources/grammar/english-grammar-reference/adjective-order).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i05_fc",
      "moduleId": "ene_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 11: At home (10 thẻ)",
      "summary": "Đồ đạc, việc nhà, -ing hay to, mạo từ và trật tự tính từ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ene_fc05_1",
            "front": "-ing hay to sau: enjoy, decide, finish, hope",
            "back": "enjoy doing, decide to do, finish doing, hope to do"
          },
          {
            "id": "ene_fc05_2",
            "front": "I stopped eating và I stopped to eat khác nhau thế nào?",
            "back": "thôi không ăn nữa / dừng lại để ăn"
          },
          {
            "id": "ene_fc05_3",
            "front": "Remember to lock và remember locking khác nhau thế nào?",
            "back": "nhớ phải khóa / nhớ là đã khóa"
          },
          {
            "id": "ene_fc05_4",
            "front": "Sau giới từ dùng dạng nào?",
            "back": "-ing: good at cooking, interested in moving"
          },
          {
            "id": "ene_fc05_5",
            "front": "Pillow, blanket, towel, curtain nghĩa là gì?",
            "back": "gối, chăn, khăn tắm, rèm"
          },
          {
            "id": "ene_fc05_6",
            "front": "Do hay make: the laundry, the bed, the dishes, a mess",
            "back": "do the laundry, make the bed, do the dishes, make a mess"
          },
          {
            "id": "ene_fc05_7",
            "front": "Khi nào không dùng mạo từ?",
            "back": "Khi nói chung với danh từ số nhiều hoặc không đếm được: Children need sleep."
          },
          {
            "id": "ene_fc05_8",
            "front": "Trật tự sáu loại tính từ",
            "back": "ý kiến, kích cỡ, tuổi, màu, xuất xứ, chất liệu"
          },
          {
            "id": "ene_fc05_9",
            "front": "Xếp: a (wooden / nice / old) table",
            "back": "a nice old wooden table"
          },
          {
            "id": "ene_fc05_10",
            "front": "Nói một món đồ làm bằng da theo hai cách",
            "back": "It's made of leather. / a leather bag"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i05_quiz",
      "moduleId": "ene_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 11: At home (10 câu • 12 phút)",
      "summary": "Kiểm tra đồ dùng trong nhà, việc nhà, -ing hay to, mạo từ và trật tự tính từ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "ene_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Do you mind ...... the window? It's cold.",
            "options": [
              {
                "id": "a",
                "text": "to close"
              },
              {
                "id": "b",
                "text": "close"
              },
              {
                "id": "c",
                "text": "closing"
              },
              {
                "id": "d",
                "text": "for closing"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Sau mind dùng -ing.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "ene_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: We've decided ...... to a smaller apartment.",
            "options": [
              {
                "id": "a",
                "text": "to move"
              },
              {
                "id": "b",
                "text": "moving"
              },
              {
                "id": "c",
                "text": "move"
              },
              {
                "id": "d",
                "text": "for moving"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sau decide dùng to + động từ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "ene_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Bạn dùng vật nào để lau khô người sau khi tắm?",
            "options": [
              {
                "id": "a",
                "text": "a pillow"
              },
              {
                "id": "b",
                "text": "a towel"
              },
              {
                "id": "c",
                "text": "a curtain"
              },
              {
                "id": "d",
                "text": "a rug"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Towel là khăn tắm.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "ene_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "\"Remember to call your landlord.\" Câu này nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "You called your landlord before."
              },
              {
                "id": "b",
                "text": "Your landlord remembers you."
              },
              {
                "id": "c",
                "text": "Stop calling your landlord."
              },
              {
                "id": "d",
                "text": "Don't forget to call your landlord."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Remember to do là nhớ phải làm một việc sắp tới.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "ene_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "I love the music, and the music helps the people."
              },
              {
                "id": "b",
                "text": "I love a music, and music helps a people."
              },
              {
                "id": "c",
                "text": "I love music, and the music helps peoples."
              },
              {
                "id": "d",
                "text": "I love music, and music helps people."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nói chung thì không dùng mạo từ với music và people.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "ene_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: They live in a ...... house near the lake.",
            "options": [
              {
                "id": "a",
                "text": "white big beautiful"
              },
              {
                "id": "b",
                "text": "big white beautiful"
              },
              {
                "id": "c",
                "text": "beautiful big white"
              },
              {
                "id": "d",
                "text": "white beautiful big"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ý kiến, kích cỡ, rồi màu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "ene_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Mẹ bạn nói: \"Your bed isn't going to make itself.\" Mẹ muốn gì?",
            "options": [
              {
                "id": "a",
                "text": "She wants you to make your bed."
              },
              {
                "id": "b",
                "text": "She wants to buy a new bed."
              },
              {
                "id": "c",
                "text": "She thinks your bed is broken."
              },
              {
                "id": "d",
                "text": "She is going to make your bed."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đây là lời nhắc gián tiếp: giường không tự dọn được nên bạn phải dọn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "ene_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"A: Have you paid the rent? B: Not yet, but I'm going to.\" B muốn nói gì?",
            "options": [
              {
                "id": "a",
                "text": "B has paid some of the rent."
              },
              {
                "id": "b",
                "text": "B is going to pay the rent."
              },
              {
                "id": "c",
                "text": "B isn't going to pay."
              },
              {
                "id": "d",
                "text": "B is going out now."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phần bị lược sau going to là pay the rent.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "ene_q05_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Sunny modern studio for one person. Fourth floor, no elevator. Washing machine in the kitchen. No pets. Five minutes' walk to the station. 300 dollars a month.\" Ai hợp với căn hộ này nhất?",
            "options": [
              {
                "id": "a",
                "text": "A couple with a baby"
              },
              {
                "id": "b",
                "text": "A woman with two cats"
              },
              {
                "id": "c",
                "text": "A student who takes the train every day"
              },
              {
                "id": "d",
                "text": "A man who can't use stairs"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Cho một người, gần ga, không thang máy và không nhận thú cưng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "ene_q05_10",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Hours of housework a week: Nga 14, Hung 6, their son 4.\" Câu nào đúng với bảng?",
            "options": [
              {
                "id": "a",
                "text": "Hung does more housework than his son and Nga together."
              },
              {
                "id": "b",
                "text": "Their son does half of the housework."
              },
              {
                "id": "c",
                "text": "Hung does as much housework as Nga."
              },
              {
                "id": "d",
                "text": "Nga does more housework than Hung and their son together."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hùng và con trai cộng lại 10 giờ, ít hơn 14 giờ của Nga.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 11"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i05_prototype",
      "moduleId": "ene_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, nhóm: Bản mẫu, số liệu trước và sau, bảng theo dõi",
      "summary": "Tuần 2 đến 5: chọn một nơi hoặc dịch vụ có thật, khảo sát ít nhất 20 người, làm bản mẫu, cho dùng thử và khảo sát lại.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để kiểm tra câu hỏi khảo sát, làm hình minh họa và đặt câu hỏi thử. Ý tưởng, câu trả lời khảo sát và phần nói phải do nhóm làm. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 6 người, tuần 2 đến tuần 5. Chuẩn bị **bản mẫu, số liệu trước và sau, và bảng theo dõi** cho sản phẩm sẽ thuyết trình ở tuần 7 *(CLO3, CLO5, CLO7, CLO8)*:\n\n1. **Chọn một nơi hoặc dịch vụ có thật** (tuần 2): quán ăn, thư viện, trang web, bãi xe, quy trình đăng ký. Viết ba câu về hiện trạng bằng *has/have + phân từ*, *for* hoặc *since*. Xin phép người phụ trách nếu cần vào nơi đó để đo.\n2. **Khảo sát lần 1** (tuần 3): ít nhất 20 người, bốn câu hỏi tiếng Anh theo Bài 13.1, có một câu hỏi con số. Ghi câu trả lời thật, rồi viết ba câu tường thuật và một câu về nguyên nhân.\n3. **Bảng theo dõi** (tuần 3 đến 5): việc, người làm, hạn, tình trạng (*done, in progress, not started*).\n4. **Bản mẫu và khảo sát lần 2** (tuần 5): hình vẽ, mô hình, bảng hướng dẫn hoặc trang thử có nhãn tiếng Anh. Cho người dùng thử, hỏi lại **đúng câu hỏi con số** của lần 1, rồi viết ba câu so sánh bằng số xấp xỉ (*about, almost, just over*).\n5. **Góp ý:** nhận nhận xét của một nhóm khác và viết ba điều sẽ sửa bằng *be going to*.\n6. **Nối với nghề:** ba câu tiếng Anh về việc sản phẩm này liên quan thế nào đến ngành bạn đang học.\n\n**Trước khi nộp, hãy tự kiểm tra:** ai cũng có việc trong bảng chưa, chữ tiếng Anh trên bản mẫu đã đúng chính tả chưa, hình lấy từ nơi khác đã ghi nguồn chưa.\n\n**Cách nộp:** một thành viên nộp thay cả nhóm, dán đường dẫn đến thư mục hoặc trang chiếu (cho phép xem), kèm danh sách thành viên và việc của từng người.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Khảo sát và nguyên nhân",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Câu hỏi không dẫn dắt, có ít nhất 20 người trả lời thật, nguyên nhân dựa trên số liệu."
          },
          {
            "criterion": "Tiếng Anh trên bản mẫu và phần số liệu",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Nhãn và hướng dẫn viết đúng; ba câu tường thuật và ba câu số liệu xấp xỉ dùng đúng."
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
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i06_relative",
      "moduleId": "ene_m06",
      "itemType": "ARTICLE",
      "title": "Bài 12.1: Nói rõ \"người mà\", \"thứ mà\", \"nơi mà\" trong một câu gọn",
      "summary": "Các mối quan hệ, mệnh đề quan hệ xác định với who, that, which, where, whose.",
      "externalUrl": "https://www.youtube.com/watch?v=1iC_rULeuZc",
      "contentText": "> Câu hỏi của bài: **\"My brother who lives in Hue is a chef.\" Người nghe có thể đoán gì về số anh em trai của bạn?**\n\nHọc xong bài này, bạn gọi tên các mối quan hệ, tả một người, một vật hay một nơi bằng mệnh đề quan hệ và biết khi nào được bỏ that *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 12A, trang 102 và 103.*\n\n## 1. Các mối quan hệ\n\n| Từ | Là người… |\n| :--- | :--- |\n| a colleague / co-worker | làm cùng chỗ với bạn |\n| a classmate, a roommate | học cùng lớp, ở cùng phòng |\n| a relative | có họ hàng với bạn |\n| an in-law (mother-in-law) | là người thân của vợ hoặc chồng |\n| a stepfather, a stepsister | là cha dượng, chị em con riêng |\n| an ex (ex-boyfriend) | từng là người yêu hoặc vợ chồng |\n| an acquaintance | bạn biết mặt nhưng không thân |\n\n**Relative và parent:** *relative* là họ hàng nói chung, *parents* chỉ là bố mẹ. **Close friend** là bạn thân, đọc *close* với âm /s/, khác *close the door* có âm /z/.\n\n## 2. Mệnh đề quan hệ xác định\n\nMệnh đề quan hệ trả lời câu hỏi **\"người nào, cái nào, nơi nào?\"** và đứng ngay sau danh từ.\n\n| Từ nối | Cho | Ví dụ |\n| :--- | :--- | :--- |\n| who / that | người | She's the teacher **who** helped me. |\n| that / which | vật | This is the app **that** saved my trip. |\n| where | nơi chốn | That's the cafe **where** we met. |\n| whose | sở hữu | He's the boy **whose** father is a pilot. |\n\n- **Không lặp chủ ngữ:** *the man who* **he** *lives here* sai, phải là *the man* **who lives** *here*.\n- **Không lặp tân ngữ:** *the book that I bought* **it** sai, phải là *the book* **that I bought**.\n- **Bỏ who / that được không?** Được, khi sau nó là **một chủ ngữ khác**: *the man (that)* **I** *met*. Không được, khi sau nó là **động từ**: *the man* **who called**.\n\nĐó là lời đáp cho câu hỏi đầu bài: người nghe đoán bạn có **hơn một** anh em trai. Mệnh đề *who lives in Hue* dùng để **chọn ra** một người trong nhóm. Nếu bạn chỉ có một người anh, hãy nói *My brother is a chef. He lives in Hue.*\n\n> [!EXAMPLE] Ví dụ 1: Ngày đưa bố mẹ đến công ty\n> **Hien:** Mom, Dad, this is the office **where** I spend most of my life!\n> **Dad:** Who's the woman **who** just waved at us?\n> **Hien:** That's Carla. She's the **colleague that** I told you about, the one **whose** cat eats noodles.\n> **Mom:** And who is the young man **that's** hiding behind the plant?\n> **Hien:** Um, that's Bach. He's my… **ex**.\n> **Mom:** The one **who** forgot your birthday?\n> **Hien:** Mom, please! Let me show you the machine **that** makes free coffee.\n> **Phân tích:** trong *the colleague that I told you about*, từ that bỏ được vì sau nó là I. Trong *who just waved*, từ who không bỏ được.\n\n> [!EXAMPLE] Ví dụ 2: Nối hai câu thành một\n> *I have a friend. She speaks five languages.* → *I have a friend* **who speaks** *five languages.*\n> *This is the ring. My grandmother gave it to me.* → *This is the ring* **(that) my grandmother gave** *me.*\n> *That's the park. We used to play there.* → *That's the park* **where we used to play**.\n> **Mẹo:** khi nối, xóa từ bị thay thế: she, it, there biến mất.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i06_data",
      "moduleId": "ene_m06",
      "itemType": "ARTICLE",
      "title": "Bài 12.2: Đọc số liệu về cuộc sống, và những động từ nói về tình cảm",
      "summary": "Diễn giải số liệu, nói số xấp xỉ, động từ quan hệ, cách dùng -ing và to, trọng âm từ.",
      "externalUrl": "https://www.youtube.com/watch?v=40oegcHetKM",
      "contentText": "> Câu hỏi của bài: **báo cáo ghi 48,7%. Khi nói chuyện, bạn nên nói \"forty-eight point seven percent\" hay cách khác?**\n\nHọc xong bài này, bạn chuyển số chính xác thành số dễ nhớ mà không làm sai, kể một mối quan hệ theo trình tự và chọn đúng -ing hay to theo vai trò trong câu *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 12B và 12C, trang 104 đến 107.*\n\n## 1. Số xấp xỉ\n\n| Cách nói | Nghĩa | Ví dụ |\n| :--- | :--- | :--- |\n| about, around, roughly | khoảng | 31% → **about** 30% |\n| almost, nearly | gần, **ít hơn** một chút | 48.7% → **almost** half |\n| just over, a little more than | **hơn** một chút | 51% → **just over** half |\n| at least | ít nhất | chưa đếm hết |\n| one in six, two out of three | một trên sáu, hai trên ba | 16.6% → **one in six** |\n\nĐó là lời đáp cho câu hỏi đầu bài: hãy nói **almost half**. Người nghe nhớ được ngay. Trong báo cáo viết thì giữ *48.7%*. Đừng nói *more than half*, vì 48,7 **nhỏ hơn** 50.\n\n**Diễn giải khác với đọc số.** Đọc số: *People spend 8 hours a day looking at screens.* Diễn giải: *That's one third of the day, or more time than most of us sleep.* Khi diễn giải, hãy hỏi: số này đo **ai**, **khi nào**, và **so với cái gì**?\n\n## 2. Động từ về mối quan hệ\n\n| Giai đoạn | Động từ |\n| :--- | :--- |\n| Bắt đầu | meet, get to know, become friends, fall in love (with) |\n| Duy trì | get along (with), keep in touch (with), trust, have in common |\n| Khó khăn | argue (with / about), lose touch (with), break up (with) |\n| Bước tiếp | make up (with), get engaged (to), get married (to) |\n\n**Marry không có with:** *She* **married** *a teacher* hoặc *She* **got married to** *a teacher*, không nói *married with a teacher*.\n\n## 3. -ing và to theo vai trò trong câu\n\n| Vai trò | Dạng | Ví dụ |\n| :--- | :--- | :--- |\n| Chủ ngữ | -ing | **Living** far apart is hard. |\n| Sau giới từ | -ing | We talked **about moving**. |\n| Mục đích | to + động từ | She called **to say** sorry. |\n| Sau tính từ | to + động từ | It's **easy to lose** touch. |\n\n**Trọng âm từ:** danh từ và tính từ hai âm tiết thường nhấn âm **đầu** (*MARried, PARtner, HAPpy*), còn động từ hai âm tiết thường nhấn âm **sau** (*beGIN, forGET, deCIDE*). Có ngoại lệ, nên hãy nghe và gạch chân âm được nhấn khi ghi từ mới: *enGAGED, relationship → reLAtionship*.\n\n> [!EXAMPLE] Ví dụ 1: Hai người, hai múi giờ\n> *\"Thu and Andre* **met** *at a conference in 2023. They* **got along** *at once, because they* **had** *a lot* **in common**. **After spending** *only four days together, they had to say goodbye: she lives in Hanoi, and he lives in Lyon.*\n> **Keeping** *in touch isn't easy when it's midnight in one city and dinner time in the other. They use a shared calendar* **to plan** *their calls. 'We* **argue** *sometimes,' says Thu, 'but* **by talking** *every day, we've learned* **to listen** *better than many couples* **who** *live together.'*\n> *They* **got engaged** *last month. It was hard* **to choose** *a city, so they're going to try both.\"*\n> **Phân tích:** Keeping là chủ ngữ. Sau after và by dùng -ing. To plan nói mục đích, to choose đứng sau tính từ hard.\n\n> [!EXAMPLE] Ví dụ 2: Đọc bảng số liệu\n> Khảo sát giả định: 200 sinh viên trả lời câu hỏi \"Bạn giữ liên lạc với bạn cũ bằng cách nào nhiều nhất?\"\n> *Messages: 98. Video calls: 52. Meeting in person: 34. Phone calls: 16.*\n> *98 / 200 = 49% →* **Almost half** *of the students send messages.*\n> *52 / 200 = 26% →* **Just over a quarter** *use video calls.*\n> *34 / 200 = 17% →* **About one in six** *meet in person.*\n> *16 / 200 = 8% →* **Fewer than one in ten** *make phone calls.*\n> **Kiểm tra:** 98 + 52 + 34 + 16 = 200 và 49 + 26 + 17 + 8 = 100. Luôn cộng lại trước khi trình bày.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo số liệu của Cục Thống kê do VietNamNet dẫn lại, năm 2025 tuổi trung bình khi đăng ký kết hôn lần đầu ở Việt Nam là **31,7** với nam và **28,7** với nữ; năm 2021 là 29,3 và 26,5. Trong khoảng 759.300 cặp đăng ký, **15,4%** có vợ lớn tuổi hơn chồng. Nói bằng số xấp xỉ: *Men get married at* **almost 32***. In* **about one in six** *couples, the wife is older.* Lưu ý: *one in six* là 16,7%, nên phải có *about*; muốn chắc hơn thì nói *about 15 percent*.\n> Nguồn: [VietNamNet, số liệu Cục Thống kê (tiếng Anh)](https://vietnamnet.vn/en/vietnamese-men-now-marry-for-the-first-time-at-nearly-32-on-average-2575457.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i06_thanks",
      "moduleId": "ene_m06",
      "itemType": "ARTICLE",
      "title": "Bài 12.3: Cảm ơn cho đúng tầm, và đáp lại lời khen mà không lúng túng",
      "summary": "Các mức cảm ơn, đáp lại khiêm tốn, phản ứng khi nhận quà và lời chia tay khóa học.",
      "externalUrl": "https://www.youtube.com/watch?v=KESNtcTfQSY",
      "contentText": "> Câu hỏi của bài: **đồng nghiệp khen \"Your presentation was excellent!\" Bạn đáp \"No, no, it was very bad.\" Người khen sẽ cảm thấy thế nào?**\n\nHọc xong bài này, bạn cảm ơn đúng mức với từng việc, đáp lại lời cảm ơn và lời khen một cách khiêm tốn mà vẫn đón nhận *(CLO1, CLO3, CLO4)*.\n\n*Dùng cùng giáo trình, bài 12D, trang 108 và 109.*\n\n## 1. Bốn mức cảm ơn\n\n| Việc | Câu cảm ơn |\n| :--- | :--- |\n| Rất nhỏ (giữ cửa) | Thanks. / Thanks a lot. |\n| Vừa (giúp làm bài) | Thank you so much **for helping** me. |\n| Lớn (cả ngày chuyển nhà) | I really appreciate it. I couldn't have done it without you. |\n| Trang trọng (công việc) | I'm very grateful **for** your support. |\n\n- **Thank you for + -ing hoặc danh từ:** *Thank you* **for coming**, *thank you* **for your help**. Không nói *Thank you for come*.\n- **Nói rõ vì điều gì.** *Thanks for explaining the chart. I finally understood it* có giá trị hơn mười lần *thanks*.\n- **Appreciate** cần tân ngữ: *I appreciate* **it** / **your help**, không nói *I appreciate for your help*.\n\n## 2. Đáp lại\n\n| Tình huống | Cách nói |\n| :--- | :--- |\n| Được cảm ơn | You're welcome. / No problem. / It was nothing. / Don't mention it. |\n| Được cảm ơn vì việc lớn | I'm glad I could help. / Anytime. / You'd do the same for me. |\n| Được khen | Thank you. I'm glad you liked it. / I had a lot of help from my team. |\n| Nhận quà | You shouldn't have! / It's just what I wanted. |\n\nĐó là lời đáp cho câu hỏi đầu bài: người khen có thể thấy **ngượng**, vì bạn vừa nói là họ đánh giá sai. Khiêm tốn trong tiếng Anh là **nhận lời khen rồi chia sẻ công**: **Thank you!** *I was nervous, but my team helped me a lot.*\n\n**You shouldn't have!** không phải là trách. Câu này nói khi nhận quà, nghĩa là \"bạn chu đáo quá\". Hãy nói với giọng ấm và nụ cười, rồi mở quà và nêu **một điều cụ thể** bạn thích.\n\n> [!EXAMPLE] Ví dụ 1: Ngày cuối ở chỗ thực tập\n> **Manager:** Quynh, before you go, we have something for you.\n> **Quynh:** Oh! **You shouldn't have!** Can I open it?\n> **Manager:** Of course.\n> **Quynh:** A notebook, with everyone's names in it! **I love** the little drawings. **Thank you so much.**\n> **Manager:** You did a great job on the customer survey.\n> **Quynh:** **Thank you. I'm glad** it was useful. Hung taught me how to make the charts, so I **had a lot of help**.\n> **Hung:** **It was nothing.** You learned fast!\n> **Quynh:** I **really appreciate** the time **that** you all spent with me. Can we **keep in touch**?\n> **Phân tích:** Quynh nhận lời khen trước, rồi mới nhắc đến Hung. Lời cảm ơn cuối nêu rõ điều được nhận: thời gian mọi người đã dành.\n\n> [!EXAMPLE] Ví dụ 2: Tin nhắn cảm ơn bốn câu\n> *\"Dear Mr. Olsen,*\n> **Thank you very much for** *writing my recommendation letter. I know* **that you were very busy** *that week. The scholarship committee* **told me** *that your letter* **had been** *very helpful, and I got the place!* **I'm looking forward to telling** *you more when we meet.*\n> *Best wishes, Nhat\"*\n> **Khung:** cảm ơn vì việc gì, hiểu công sức của họ, kết quả ra sao, bước tiếp theo.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Which cho người:** *the man which called* sai, phải là *the man* **who** *called*.\n> **Thừa đại từ:** *the film that I saw it* sai, phải là *the film* **that I saw**.\n> **Almost nhầm với more than:** 51% không phải *almost half* mà là **just over** *half*.\n> **Động từ gốc làm chủ ngữ:** *Live alone is hard* sai, phải là **Living** *alone is hard*.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Điền who, that, where hoặc whose: *The hotel ...... we stayed was lovely. I have a cousin ...... job is testing beds. She's the doctor ...... saved my dad. The cake ...... you made was delicious.*\n2. Nói bằng số xấp xỉ: *49%; 26%; 33%; 98 out of 100*\n3. Chọn dạng đúng: *(Make) ...... new friends takes time. I'm writing (thank) ...... you. We're thinking about (get) ...... married. It was nice (meet) ...... your parents.*\n4. Viết lời cảm ơn bốn câu cho một người đã giúp bạn trong khóa học này, rồi gửi cho người ấy.\n\n*Đáp án: (1) where, whose, who (that), that (hoặc bỏ trống). (2) almost half, just over a quarter, about a third, almost everyone. (3) Making, to thank, getting, to meet. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Defining relative clauses](https://learnenglish.britishcouncil.org/free-resources/grammar/b1-b2/relative-clauses-defining-relative-clauses).\n- [British Council LearnEnglish: Infinitive of purpose](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/infinitive-purpose).",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i06_fc",
      "moduleId": "ene_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 12: People and relationships (10 thẻ)",
      "summary": "Mối quan hệ, mệnh đề quan hệ, số xấp xỉ, -ing và to, lời cảm ơn.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ene_fc06_1",
            "front": "Who, that, where, whose dùng cho gì?",
            "back": "người, người hoặc vật, nơi chốn, sở hữu"
          },
          {
            "id": "ene_fc06_2",
            "front": "Khi nào được bỏ who hoặc that?",
            "back": "Khi sau nó là một chủ ngữ khác: the man (that) I met"
          },
          {
            "id": "ene_fc06_3",
            "front": "Nối: I have a friend. She speaks five languages.",
            "back": "I have a friend who speaks five languages."
          },
          {
            "id": "ene_fc06_4",
            "front": "Colleague, relative, acquaintance nghĩa là gì?",
            "back": "đồng nghiệp, họ hàng, người quen"
          },
          {
            "id": "ene_fc06_5",
            "front": "Nói 48,7% bằng số xấp xỉ",
            "back": "almost half"
          },
          {
            "id": "ene_fc06_6",
            "front": "Nói 26% bằng số xấp xỉ",
            "back": "just over a quarter"
          },
          {
            "id": "ene_fc06_7",
            "front": "Get along with, break up with, keep in touch with nghĩa là gì?",
            "back": "hòa hợp với, chia tay với, giữ liên lạc với"
          },
          {
            "id": "ene_fc06_8",
            "front": "Marry đi với giới từ nào?",
            "back": "Không có giới từ: She married him. / She got married to him."
          },
          {
            "id": "ene_fc06_9",
            "front": "Chủ ngữ là một hành động thì dùng dạng nào?",
            "back": "-ing: Living alone is hard."
          },
          {
            "id": "ene_fc06_10",
            "front": "Đáp lại lời khen một cách khiêm tốn",
            "back": "Thank you! I had a lot of help from my team."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i06_quiz",
      "moduleId": "ene_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 12: People and relationships (10 câu • 12 phút)",
      "summary": "Kiểm tra mối quan hệ, mệnh đề quan hệ, số xấp xỉ, -ing và to, cách cảm ơn.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "ene_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: She's the woman ...... lives next door.",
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
                "text": "where"
              },
              {
                "id": "d",
                "text": "whose"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chỉ người và đứng trước động từ nên dùng who (hoặc that).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "ene_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Mẹ của chồng hoặc vợ bạn là ai?",
            "options": [
              {
                "id": "a",
                "text": "your stepmother"
              },
              {
                "id": "b",
                "text": "your mother-in-law"
              },
              {
                "id": "c",
                "text": "your ex"
              },
              {
                "id": "d",
                "text": "your colleague"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mother-in-law là mẹ chồng hoặc mẹ vợ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "ene_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "This is the song that I love it."
              },
              {
                "id": "b",
                "text": "This is the song who I love."
              },
              {
                "id": "c",
                "text": "This is the song that I love."
              },
              {
                "id": "d",
                "text": "This is the song where I love."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "That đã thay cho it nên không lặp lại it.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "ene_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Trong câu nào bỏ được \"that\"?",
            "options": [
              {
                "id": "a",
                "text": "The bus that goes downtown is late."
              },
              {
                "id": "b",
                "text": "The man that called didn't leave his name."
              },
              {
                "id": "c",
                "text": "I need a phone that works."
              },
              {
                "id": "d",
                "text": "The shoes that I bought are too small."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Sau that là chủ ngữ khác (I) nên bỏ được. Ba câu kia có động từ ngay sau that.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "ene_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát cho kết quả 52%. Câu nào diễn đạt đúng nhất?",
            "options": [
              {
                "id": "a",
                "text": "almost half"
              },
              {
                "id": "b",
                "text": "just over half"
              },
              {
                "id": "c",
                "text": "exactly half"
              },
              {
                "id": "d",
                "text": "about three quarters"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "52% lớn hơn 50% một chút nên là just over half.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "ene_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: ...... in touch with old friends is easier now.",
            "options": [
              {
                "id": "a",
                "text": "Keeping"
              },
              {
                "id": "b",
                "text": "Keep"
              },
              {
                "id": "c",
                "text": "Kept"
              },
              {
                "id": "d",
                "text": "To keeping"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hành động làm chủ ngữ dùng -ing.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "ene_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: Your speech was fantastic! B: ......",
            "options": [
              {
                "id": "a",
                "text": "No, it was terrible. You're wrong."
              },
              {
                "id": "b",
                "text": "Don't mention it to anyone."
              },
              {
                "id": "c",
                "text": "I know. I'm the best."
              },
              {
                "id": "d",
                "text": "Thank you! My teammates helped me a lot."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nhận lời khen rồi chia sẻ công là cách khiêm tốn tự nhiên.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "ene_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "My cousin got married with a pilot."
              },
              {
                "id": "b",
                "text": "My cousin married with a pilot."
              },
              {
                "id": "c",
                "text": "My cousin got married to a pilot."
              },
              {
                "id": "d",
                "text": "My cousin married to a pilot last week."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nói get married to someone hoặc marry someone.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "ene_q06_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"We asked 300 people how they met their best friend. At school: 150. At work: 75. Online: 45. Other: 30.\" Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "A quarter of the people met their best friend at work."
              },
              {
                "id": "b",
                "text": "One in four people met their best friend online."
              },
              {
                "id": "c",
                "text": "Almost half met their best friend at work."
              },
              {
                "id": "d",
                "text": "Two out of three met their best friend at school."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "75 / 300 = 25%. Ở trường là 50%, trên mạng là 15%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "ene_q06_10",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Dear Aunt Mai, Thank you for the coat that you sent me. It's snowing here, so it arrived at the perfect time! The sleeves are a little long, but Mom is going to fix them.\" Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "The writer is going to send the coat back."
              },
              {
                "id": "b",
                "text": "The writer is happy to have the coat."
              },
              {
                "id": "c",
                "text": "Aunt Mai is going to fix the sleeves."
              },
              {
                "id": "d",
                "text": "The coat arrived too late."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Áo đến đúng lúc trời tuyết. Tay áo hơi dài nhưng mẹ sẽ sửa.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 12"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i06_portfolio",
      "moduleId": "ene_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, cá nhân: Hồ sơ bốn kỹ năng",
      "summary": "Tuần 1 đến 6: hai bài viết, một bản ghi âm, nhật ký nghe, bài đọc thật, sổ lỗi và kế hoạch học tiếp.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để tra từ và chỉ ra lỗi. Câu chữ và giọng nói phải là của bạn. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã sửa những gì.\n\n## Yêu cầu\n\nLàm cá nhân, trong tuần 1 đến tuần 6. Lập một **hồ sơ bốn kỹ năng** cho thấy bạn dùng được tiếng Anh B1 *(CLO1, CLO2, CLO4, CLO7, CLO9)*:\n\n1. **Viết:** hai bài viết, mỗi bài 120 đến 150 từ. Chọn hai trong ba đề: *The biggest problem in my city* (Bài 7.3), *A complaint e-mail* (Bài 9.3), *My home for a house exchange* (Bài 11.3). Nộp cả bản nháp đầu và bản đã sửa.\n2. **Nói:** một bản ghi âm 2 đến 3 phút: một điều đã thay đổi ở nơi bạn sống (*has changed, since, used to*, theo Bài 7.1 và 9.1), một câu bạn kể lại lời một người dân hoặc bạn bè (*said that…*, Bài 10.2), và ý kiến của bạn kèm hai lý do. Không đọc từ giấy.\n3. **Nghe:** chọn ba video của khóa. Với mỗi video, ghi ý chính bằng một câu tiếng Anh và ba từ mới kèm câu ví dụ của bạn.\n4. **Đọc:** chọn một bài báo ngắn, bài đánh giá sản phẩm hoặc tin cho thuê nhà bằng tiếng Anh có thật, chụp lại và viết ba câu hỏi kèm đáp án cho bạn cùng lớp.\n5. **Sổ lỗi và nhìn lại:** ít nhất tám câu sai của bạn trong các quiz, phân loại K, V, T, C (Bài 13.3), và 60 từ tiếng Anh hoặc tiếng Việt về kế hoạch ba tháng tới.\n\n**Trước khi nộp, hãy tự kiểm tra:** đã đọc lại ba lượt chưa (một lượt cho thì, một lượt cho s và mạo từ, một lượt cho chính tả), bản ghi âm có nghe rõ không, tên và hình của người khác đã được họ đồng ý chưa.\n\n**Cách nộp:** gom vào một thư mục trực tuyến và dán đường dẫn (cho phép xem). Đừng đưa số điện thoại, địa chỉ nhà hay giấy tờ cá nhân vào bài.",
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
            "description": "Nói tự nhiên, không đọc, người nghe hiểu được, có một thay đổi, một câu tường thuật và một ý kiến kèm lý do."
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
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i07_proposal",
      "moduleId": "ene_m07",
      "itemType": "ARTICLE",
      "title": "Bài 13.1: Từ lời phàn nàn đến một đề xuất cải tiến có số liệu",
      "summary": "Các mốc dự án, khung bảy phần, khảo sát trước và sau, trích lời khách và dùng AI có trách nhiệm.",
      "externalUrl": "https://www.youtube.com/watch?v=iPXuCQuTtT8",
      "contentText": "> Câu hỏi của bài: **nhóm A nói \"Everyone hates the canteen.\" Nhóm B nói \"45 of 60 students told us that they had waited more than 15 minutes.\" Người quản lý căng tin sẽ nghe nhóm nào?**\n\nHọc xong bài này, bạn tìm một dịch vụ hoặc địa điểm có thật để cải tiến, thu thập ý kiến và số liệu, rồi dựng đề xuất theo bảy phần *(CLO3, CLO5, CLO6, CLO8)*.\n\n*Bám theo các buổi trực tuyến về dự án (buổi 4, 8, 12 và 16) và buổi thuyết trình ở tuần 7 của đề cương.*\n\n## 1. Các mốc của dự án\n\n| Tuần | Buổi trong đề cương | Kết quả phải có |\n| :---: | :--- | :--- |\n| 2 | Giới thiệu dự án, dùng AI trong dự án | Nhóm và một nơi có thật muốn cải tiến |\n| 3 | Báo cáo và bảng theo dõi | Khảo sát lần 1, bảng phân công |\n| 5 | Góp ý và nộp bản mẫu | Bản mẫu, số liệu trước và sau |\n| 6 | Tổng duyệt, kỹ năng thuyết trình | Bài nói đúng giờ |\n| 7 | Thuyết trình sản phẩm (30%) | Bài nói và hỏi đáp |\n\n**Khác gì so với cấp độ 3?** Ở cấp độ 3 bạn đưa ra một giải pháp mới. Ở cấp độ 4, bạn **cải tiến một thứ đang có**: quán ăn, thư viện, trang web, tuyến xe buýt, quy trình đăng ký. Vì vậy bạn phải nghe người dùng, so sánh trước và sau, và thuyết phục **người có quyền thay đổi**.\n\n## 2. Khung bảy phần\n\n| Phần | Trả lời câu hỏi | Ngữ pháp của khóa này |\n| :--- | :--- | :--- |\n| 1. Situation | How long has it been like this? | present perfect, for, since (Unit 7) |\n| 2. Voices | What did people tell you? | reported speech (Unit 10) |\n| 3. Cause | Why does it happen? What had gone wrong? | passive, past perfect (Unit 9, 10) |\n| 4. Proposal | What exactly will be different? | relative clauses, -ing / to (Unit 11, 12) |\n| 5. Evidence | What happened when you tried it? | approximate numbers (Unit 12) |\n| 6. Plan | What has to be done, and by whom? | have to, don't have to (Unit 8) |\n| 7. Thanks | What do you want now? | polite requests, thanks (Unit 9, 12) |\n\nĐó là lời đáp cho câu hỏi đầu bài: nhóm **B**. *Everyone hates* là cảm giác và rất dễ bị bác. *45 of 60* là con số kiểm tra được, và *told us that they had waited* là lời của khách chứ không phải của nhóm.\n\n> [!EXAMPLE] Ví dụ 1: Bài mẫu: bớt xếp hàng ở căng tin\n> *\"Good morning. Our canteen* **has had** *the same lunch line* **since** *2018. The number of students* **has grown***, but the line* **hasn't changed**.\n> *We asked 60 students. Forty-five of them, or three out of four,* **said that they had waited** *more than 15 minutes that week. One student* **told us that she had stopped** *eating lunch there.*\n> *Why? All orders* **are taken** *and* **paid** *at one counter. By the time you choose, twenty people* **have joined** *the line behind you.*\n> *We propose a simple order card* **that** *students fill in while they wait. The cook gets the card first, so the food* **is prepared** *before you pay.*\n> *We tried it for three days. The average waiting time* **fell from 18 minutes to 7***. That's* **more than half**!\n> *You* **don't have to** *buy any machines. You only* **have to print** *the cards and add one small table.*\n> **We'd like to thank** *the kitchen staff* **who** *helped us.* **Could we test** *the cards for one month?\"*\n> **Nhận xét:** 45 / 60 = 75% và (18 - 7) / 18 ≈ 61% nên *more than half* đúng. Bài kết bằng một yêu cầu nhỏ, dễ đồng ý. Căng tin và số liệu là giả định.\n\n## 3. Khảo sát trước và sau\n\n> [!EXAMPLE] Ví dụ 2: Bốn câu hỏi khảo sát tốt\n> **1. Tình trạng:** *How long* **have you used** *this service?*\n> **2. Dữ kiện:** *How many minutes* **did you wait** *last time?*\n> **3. Trước đây:** **Did** *it* **use to be** *faster?*\n> **4. Mở:** *What is the one thing* **that** *you would change?*\n> **Quy tắc:** hỏi **cùng câu hỏi, cùng cách** ở lần trước và lần sau. Đổi câu hỏi thì hai con số không so được với nhau. Tránh câu dẫn dắt như *Don't you hate the line?*\n\n## 4. Dùng AI có trách nhiệm\n\nTrong Bài tập 1 và 2, AI được phép hỗ trợ (AI-1). Ba cách dùng có ích ở giai đoạn này:\n\n- **Kiểm tra câu hỏi khảo sát:** *\"Which of my survey questions could push people to one answer? Explain in B1 English.\"*\n- **Đóng vai người quản lý:** *\"You are a canteen manager who worries about cost. Ask me five questions about my proposal.\"*\n- **Kiểm tra câu tường thuật:** *\"Check only the tenses in my reported speech. Don't rewrite the text.\"*\n\n**Không bao giờ để AI tạo ra câu trả lời khảo sát.** Số liệu phải do nhóm tự hỏi. Cũng không đưa tên thật, số điện thoại hay lời nói riêng tư của người trả lời vào công cụ AI.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i07_defend",
      "moduleId": "ene_m07",
      "itemType": "ARTICLE",
      "title": "Bài 13.2: Trình bày số liệu và giữ vững ý kiến khi bị phản biện",
      "summary": "Chọn hình cho số liệu, câu dẫn, bốn bước đáp phản biện, chuyển người nói và tổng duyệt.",
      "externalUrl": "https://www.youtube.com/watch?v=jizZKNnx9wA",
      "contentText": "> Câu hỏi của bài: **người nghe nói: \"You only asked 60 people. That's not enough.\" Bạn nên cãi lại, xin lỗi hay làm gì khác?**\n\nHọc xong bài này, bạn chọn đúng loại hình cho số liệu, nối các phần bằng câu dẫn và đáp phản biện bằng bằng chứng mà vẫn lịch sự *(CLO3, CLO4, CLO6, CLO7)*.\n\n## 1. Hình nào cho số nào?\n\n| Bạn muốn nói | Hình nên dùng | Câu giới thiệu |\n| :--- | :--- | :--- |\n| trước và sau | hai cột | The waiting time fell from 18 minutes to 7. |\n| phần trong tổng | biểu đồ tròn, tối đa 4 phần | Three out of four students waited too long. |\n| thay đổi theo thời gian | đường | The number has grown since 2018. |\n| một con số quan trọng | chữ thật to | Seven minutes. That's all. |\n\n**Nói con số trong ba nhịp:** nêu số chính xác, đổi sang số dễ nhớ, rồi nói ý nghĩa. *It fell from 18 minutes to 7.* **That's less than half.** *So you can eat and still have time for a walk.*\n\n**Cẩn thận:** *fell* **by** *11 minutes* là mức giảm, còn *fell* **to** *7 minutes* là con số cuối. Nhầm *by* với *to* là đổi hẳn ý nghĩa.\n\n## 2. Câu dẫn giữa các phần\n\n- **Sang phần mới:** *So that's the situation. Now let's look at what students told us.*\n- **Chuyển người nói:** *I've explained the problem. Now Diem will show you our idea.*\n- **Nhắc lại điều chính:** *If you remember only one thing today, remember this number.*\n\n## 3. Bốn bước đáp phản biện\n\n| Bước | Câu mẫu |\n| :--- | :--- |\n| 1. Ghi nhận | That's a fair point. / I see what you mean. |\n| 2. Nói thật giới hạn | You're right that 60 people isn't a lot. |\n| 3. Đưa bằng chứng | However, we also measured the time for three days. |\n| 4. Bước tiếp theo | That's why we're asking for a one-month test. |\n\nĐó là lời đáp cho câu hỏi đầu bài: **không cãi, cũng không xin lỗi**. Hãy thừa nhận giới hạn rồi cho thấy bạn đã nghĩ đến nó. Người nghe không đợi một khảo sát hoàn hảo, họ muốn biết bạn có trung thực không.\n\n> [!EXAMPLE] Ví dụ 1: Hỏi đáp về thẻ gọi món\n> **Listener 1:** Paper cards? That's a lot of paper.\n> **Diem:** **That's a fair point.** We used about 200 cards a day. **However**, the cards **are made of** recycled paper, and we could use plastic ones **that** can be cleaned.\n> **Listener 2:** **Could you tell me** who **will clean** them?\n> **Diem:** **Good question.** Khanh talked to the kitchen staff, so I'll let him answer.\n> **Khanh:** They **told me that** they **could wash** the cards with the plates. They **said it would take** about ten minutes a day.\n> **Listener 2:** And if students don't want to use them?\n> **Khanh:** They **don't have to**. They can still order at the counter, but it'll be slower.\n> **Phân tích:** ba công cụ xuất hiện: ghi nhận + however, câu tường thuật làm bằng chứng, và don't have to để trấn an.\n\n## 4. Tổng duyệt ba vòng\n\n> [!EXAMPLE] Ví dụ 2: Kế hoạch 60 phút\n> **Vòng 1 (15 phút), thời gian:** chạy trọn bài, chỉ bấm giờ và kiểm tra chỗ chuyển người nói.\n> **Vòng 2 (20 phút), số liệu:** một người chưa biết dự án nghe và nhắc lại ba con số họ nhớ. Số nào họ không nhớ thì bỏ bớt hoặc nói lại dễ hơn.\n> **Vòng 3 (25 phút), phản biện:** nhóm khác nêu năm phản biện, mỗi thành viên phải đáp ít nhất một câu theo bốn bước.\n> **Đối chiếu rubric:** nội dung 20, cấu trúc và trực quan 20, trình bày 20, ngôn ngữ 20, thời gian 5, trả lời câu hỏi 5, làm việc nhóm 10, tổng 100.\n\n> [!TIP] Góc nhìn Việt Nam\n> Vietnam Employability Report 2026, do Đại học Anh Quốc Việt Nam (BUV) thực hiện cùng Decision Lab với **375** doanh nghiệp, cho thấy **84%** nhà tuyển dụng coi giải quyết vấn đề là quan trọng, trong khi năng lực sinh viên mới ra trường thể hiện chỉ ở mức **61%**. Với quản lý thời gian, hai con số là 80% và 54%. Dự án này cho bạn bằng chứng về cả hai. Hãy chuẩn bị một câu cho buổi phỏng vấn: *I led a survey* **that** *helped our canteen cut the waiting time by more than half.*\n> Nguồn: [VietNamNet, 10/10/2026 (tiếng Anh)](https://vietnamnet.vn/en/vietnam-graduates-meet-employer-expectations-in-only-1-of-7-skills-survey-2563438.html)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i07_toeic4",
      "moduleId": "ene_m07",
      "itemType": "ARTICLE",
      "title": "Bài 13.3: Hai giờ, 200 câu: phân bổ sức thế nào và tránh bẫy ngữ pháp ra sao?",
      "summary": "Ngân sách thời gian, năm bẫy Part 5 từ ngữ pháp của khóa, sổ lỗi và kế hoạch học tiếp.",
      "externalUrl": "https://www.youtube.com/watch?v=bLXHmPuL9UI",
      "contentText": "> Câu hỏi của bài: **còn 15 phút, bạn mới làm xong nửa Part 7. Lỗi thật sự nằm ở Part 7 hay ở chỗ khác?**\n\nHọc xong bài này, bạn chia thời gian cho cả bài thi, nhận ra năm bẫy ngữ pháp quen thuộc và biến câu sai thành kế hoạch học *(CLO1, CLO2, CLO9)*.\n\n## 1. Ngân sách thời gian cho phần Reading\n\nPhần Listening chạy theo băng, bạn không tự chọn tốc độ. Phần Reading có **100 câu trong 75 phút**, và chính bạn quyết định.\n\n| Phần | Số câu | Mục tiêu mỗi câu | Tổng |\n| :---: | :---: | :---: | :---: |\n| 5 | 30 | 20 giây | 10 phút |\n| 6 | 16 | 30 giây | 8 phút |\n| 7 | 54 | 60 giây | 54 phút |\n| Dự phòng | | | 3 phút |\n\nCộng lại: 10 + 8 + 54 + 3 = **75 phút**. Đó cũng là lời đáp cho câu hỏi đầu bài: vấn đề thường nằm ở **Part 5**. Nếu mỗi câu tốn 40 giây thay vì 20, bạn đã mất thêm 10 phút, tức khoảng 10 câu Part 7. Các mốc này là gợi ý của khóa học, hãy chỉnh theo kết quả luyện của bạn.\n\n> Nguồn: [ETS](https://www.ets.org/toeic/about/listening-reading.html), [IIBC](https://www.iibc-global.org/english/toeic/test/lr/about/format.html), xem tháng 12/2026. Thể lệ có thể đổi, hãy xem trang chính thức trước khi đăng ký.\n\n## 2. Năm bẫy Part 5 lấy từ khóa này\n\n| Bẫy | Câu kiểu Part 5 | Dấu hiệu |\n| :--- | :--- | :--- |\n| Chủ động hay bị động | The report **was sent** to all managers yesterday. | vật ở chủ ngữ, không có tân ngữ |\n| for / since | Ms. Lee **has worked** here **since** 2019. | năm, ngày hay khoảng thời gian |\n| -ing / to | The company **plans to open** a store in Hue. | động từ đứng trước chỗ trống |\n| although / because / however | **Although** sales fell, profits rose. | hai ý trái nhau, dấu phẩy |\n| who / which / whose | Customers **who** order online get a discount. | danh từ đứng trước là người hay vật |\n\n**Quy trình 20 giây:** (1) nhìn bốn lựa chọn để biết câu hỏi về **dạng từ** hay **nghĩa**; (2) nhìn từ ngay **trước và sau** chỗ trống; (3) chỉ đọc cả câu khi hai bước đầu chưa đủ; (4) quá 30 giây thì chọn và đi tiếp.\n\n> [!EXAMPLE] Ví dụ 1: Ba câu, ba dấu hiệu\n> **(1)** *All rooms ...... before the guests arrive.* → (A) clean (B) cleaning (C) **are cleaned** (D) have cleaned. Phòng không tự dọn: bị động.\n> **(2)** *Mr. Ortiz suggested ...... the meeting to Friday.* → (A) **moving** (B) to move (C) moved (D) move. Suggest đi với -ing.\n> **(3)** *The hotel is popular. ......, it is often full in summer.* → (A) Although (B) Because (C) However (D) **As a result**. Hai ý cùng chiều, có dấu phẩy và là câu mới: kết quả, không phải trái ngược.\n\nCác ví dụ trên do ban biên tập tự soạn, không phải câu của đề thi thật.\n\n## 3. Sổ lỗi: 20 phút biến câu sai thành điểm\n\n> [!EXAMPLE] Ví dụ 2: Một dòng trong sổ lỗi\n> **Câu:** *She is interested in ...... abroad.* Tôi chọn to work, đáp án working.\n> **Loại lỗi:** K (chưa biết quy tắc), V (thiếu từ vựng), T (hết giờ) hay C (đọc ẩu)? → **K**\n> **Quy tắc:** sau giới từ dùng -ing (Bài 11.1).\n> **Câu của tôi:** *I'm good at* **remembering** *names.*\n> **Mỗi tuần:** đếm loại lỗi. Nhiều K thì học ngữ pháp, nhiều V thì học từ, nhiều T thì luyện bấm giờ, nhiều C thì gạch chân từ khóa.\n\n## 4. Bốn cấp độ đã xong, học gì tiếp?\n\nBạn đã đi hết giáo trình B1. Để giữ và phát triển, hãy chọn **một** hướng cho ba tháng tới:\n\n- **Thi TOEIC:** mỗi tuần một đề Reading bấm giờ, hai bài Listening, một lần xem sổ lỗi.\n- **Tiếng Anh nghề nghiệp:** đọc hai bài báo ngành mỗi tuần, viết một e-mail công việc và tường thuật lại một cuộc họp.\n- **Lên B2:** xem một video 10 phút không phụ đề mỗi ngày và nói lại nội dung trong một phút.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nghi ngờ một câu Part 5 quá lâu:** mọi câu có cùng giá trị khi luyện, nên hãy đi tiếp và quay lại nếu còn giờ.\n> **Để trống câu chưa biết:** câu sai không bị trừ điểm trong bài thi này, nên hãy luôn chọn một đáp án.\n> **Chỉ làm đề mà không xem lại:** làm mười đề không ghi lỗi kém hơn làm ba đề có sổ lỗi.\n> **Số liệu không có nguồn trong bài nói:** *Studies show that…* mà không nói nghiên cứu nào thì người nghe sẽ không tin.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Viết ba câu tường thuật từ ba câu trả lời khảo sát thật của nhóm.\n2. Thời gian chờ giảm từ 20 phút xuống 8 phút. Viết hai câu, một câu dùng *by* và một câu dùng *to*.\n3. Đáp phản biện sau theo bốn bước: *\"Your idea is good, but our staff are too busy.\"*\n4. Lập sổ lỗi từ các quiz đã làm trong khóa: ghi ít nhất tám câu sai, phân loại K, V, T, C và viết kế hoạch ba tháng.\n\n*Đáp án: (1) Bài mở. (2) The waiting time fell by 12 minutes. It fell to 8 minutes. (3) Gợi ý: That's a fair point. They are busy at lunch. However, in our test the cards saved them time, because the orders were easier to read. Could we try it for one week? (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [ETS: TOEIC Listening and Reading Test](https://www.ets.org/toeic/about/listening-reading.html).\n- [IIBC: TOEIC Listening & Reading format](https://www.iibc-global.org/english/toeic/test/lr/about/format.html).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i07_fc",
      "moduleId": "ene_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Dự án và luyện thi: Project and TOEIC (8 thẻ)",
      "summary": "Khung đề xuất, số liệu trước và sau, đáp phản biện và chiến lược TOEIC.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ene_fc07_1",
            "front": "Bảy phần của bài đề xuất cải tiến",
            "back": "Situation, Voices, Cause, Proposal, Evidence, Plan, Thanks"
          },
          {
            "id": "ene_fc07_2",
            "front": "Fell by 5 và fell to 5 khác nhau thế nào?",
            "back": "giảm đi 5 / giảm còn 5"
          },
          {
            "id": "ene_fc07_3",
            "front": "Bốn bước đáp phản biện",
            "back": "Ghi nhận, nói thật giới hạn, đưa bằng chứng, bước tiếp theo"
          },
          {
            "id": "ene_fc07_4",
            "front": "Vì sao phải hỏi cùng câu hỏi trước và sau?",
            "back": "Để hai con số so sánh được với nhau"
          },
          {
            "id": "ene_fc07_5",
            "front": "Chuyển lời cho bạn cùng nhóm bằng câu nào?",
            "back": "I've explained the problem. Now Diem will show you our idea."
          },
          {
            "id": "ene_fc07_6",
            "front": "Ngân sách thời gian gợi ý cho Part 5, 6, 7",
            "back": "10, 8 và 54 phút, còn 3 phút dự phòng"
          },
          {
            "id": "ene_fc07_7",
            "front": "Part 5: nhìn gì trước tiên?",
            "back": "Bốn lựa chọn, để biết câu hỏi về dạng từ hay nghĩa"
          },
          {
            "id": "ene_fc07_8",
            "front": "K, V, T, C trong sổ lỗi là gì?",
            "back": "chưa biết quy tắc, thiếu từ vựng, hết giờ, đọc ẩu"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i07_quiz",
      "moduleId": "ene_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Dự án và luyện thi: Project and TOEIC (8 câu • 10 phút)",
      "summary": "Kiểm tra khung đề xuất, số liệu, đáp phản biện và chiến lược TOEIC.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "ene_q07_1",
            "type": "SINGLE_CHOICE",
            "content": "Phần \"Voices\" của bài đề xuất dùng ngữ pháp nào nhiều nhất?",
            "options": [
              {
                "id": "a",
                "text": "Used to"
              },
              {
                "id": "b",
                "text": "The comparison of adjectives"
              },
              {
                "id": "c",
                "text": "Reported speech"
              },
              {
                "id": "d",
                "text": "Invitations"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Phần này kể lại lời người dùng nên dùng câu tường thuật.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "ene_q07_2",
            "type": "SINGLE_CHOICE",
            "content": "Thời gian chờ là 30 phút, nay còn 10 phút. Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "It fell by 20 minutes."
              },
              {
                "id": "b",
                "text": "It fell by 10 minutes."
              },
              {
                "id": "c",
                "text": "It fell to 20 minutes."
              },
              {
                "id": "d",
                "text": "It fell from 10 to 30 minutes."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mức giảm là 30 - 10 = 20 phút: fell by 20, hoặc fell to 10.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "ene_q07_3",
            "type": "SINGLE_CHOICE",
            "content": "Câu hỏi khảo sát nào không dẫn dắt người trả lời?",
            "options": [
              {
                "id": "a",
                "text": "Don't you think that the app is slow?"
              },
              {
                "id": "b",
                "text": "How many minutes did you wait last time?"
              },
              {
                "id": "c",
                "text": "Why is the canteen so bad?"
              },
              {
                "id": "d",
                "text": "You liked our idea, didn't you?"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu này hỏi dữ kiện. Ba câu kia gợi sẵn câu trả lời.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "ene_q07_4",
            "type": "SINGLE_CHOICE",
            "content": "Người nghe nói: \"Your test was only three days long.\" Câu đáp nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Three days is enough. Trust us."
              },
              {
                "id": "b",
                "text": "Sorry, our project isn't good."
              },
              {
                "id": "c",
                "text": "You don't understand our project."
              },
              {
                "id": "d",
                "text": "That's a fair point. That's why we'd like to test it for a month."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Ghi nhận giới hạn rồi nêu bước tiếp theo.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "ene_q07_5",
            "type": "SINGLE_CHOICE",
            "content": "Phần Reading của TOEIC có 100 câu trong bao lâu?",
            "options": [
              {
                "id": "a",
                "text": "45 minutes"
              },
              {
                "id": "b",
                "text": "60 minutes"
              },
              {
                "id": "c",
                "text": "120 minutes"
              },
              {
                "id": "d",
                "text": "75 minutes"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Reading 75 phút. Cả bài thi khoảng hai giờ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "ene_q07_6",
            "type": "SINGLE_CHOICE",
            "content": "TOEIC Part 5: \"The new menu ...... to customers next week.\"",
            "options": [
              {
                "id": "a",
                "text": "will show"
              },
              {
                "id": "b",
                "text": "is showing"
              },
              {
                "id": "c",
                "text": "will be shown"
              },
              {
                "id": "d",
                "text": "showed"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thực đơn được giới thiệu nên cần bị động ở tương lai: will be + phân từ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "ene_q07_7",
            "type": "SINGLE_CHOICE",
            "content": "TOEIC Part 5: \"...... the flight was delayed, Ms. Tan arrived on time.\"",
            "options": [
              {
                "id": "a",
                "text": "Although"
              },
              {
                "id": "b",
                "text": "Because"
              },
              {
                "id": "c",
                "text": "However"
              },
              {
                "id": "d",
                "text": "So"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hai ý trái nhau trong cùng một câu: although.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "ene_q07_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn làm Part 5 hết 18 phút và Part 6 hết 9 phút. Còn bao nhiêu phút cho Part 7?",
            "options": [
              {
                "id": "a",
                "text": "54 minutes"
              },
              {
                "id": "b",
                "text": "48 minutes"
              },
              {
                "id": "c",
                "text": "51 minutes"
              },
              {
                "id": "d",
                "text": "45 minutes"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "75 - 18 - 9 = 48 phút, ít hơn 54 phút theo ngân sách.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Dự án và luyện thi"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i07_present",
      "moduleId": "ene_m07",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 3, thuyết trình nhóm (30%): Đề xuất cải tiến một nơi hoặc dịch vụ có thật",
      "summary": "Tuần 7: trình bày và trả lời câu hỏi, chấm theo rubric thuyết trình nhóm của đề cương.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-0 (không dùng AI khi trình bày và trả lời câu hỏi).** Phần chuẩn bị theo mức AI-1 của Bài tập 2. Trong lúc trình bày, không đọc từ màn hình điện thoại, không dùng công cụ dịch hay AI để trả lời.\n\n## Yêu cầu\n\nTuần 7, cả nhóm **trình bày đề xuất cải tiến bằng tiếng Anh** trước lớp *(CLO3, CLO4, CLO5, CLO6, CLO7, CLO8)*. Trong đề cương, phần này chiếm 30% điểm học phần. Thời lượng gợi ý là **8 phút trình bày và 4 phút hỏi đáp**; hãy theo thời lượng giảng viên của bạn quy định nếu khác.\n\n1. **Theo khung bảy phần** của Bài 13.1: *Situation, Voices, Cause, Proposal, Evidence, Plan, Thanks*.\n2. **Mọi thành viên đều nói**, thời gian gần bằng nhau.\n3. **Trang chiếu** tối đa 8 trang, mỗi trang khoảng 15 từ, có hình bản mẫu và một hình so sánh số liệu trước và sau.\n4. **Trả lời ít nhất ba câu hỏi** của người nghe, do ít nhất hai thành viên trả lời, có một câu phản biện được đáp theo bốn bước của Bài 13.2.\n5. **Đặt ít nhất một câu hỏi** cho một nhóm khác.\n\n**Trước buổi trình bày, hãy tự kiểm tra:** đã tổng duyệt ba lần và bấm giờ chưa, ai cũng giải thích được từ trong phần của mình chưa, có bản dự phòng của trang chiếu chưa.\n\n**Cách nộp:** dán đường dẫn đến trang chiếu và video tổng duyệt hoặc video buổi trình bày (cho phép xem, chỉ quay người đã đồng ý). Người tự học ngoài trường có thể trình bày một mình trong 3 phút và nộp video.",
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
      "classId": "public_lms_english_078168",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ene_i07_final_quiz",
      "moduleId": "ene_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Anh văn cấp độ 4 (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi thi trắc nghiệm cuối kỳ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "ene_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: They've ...... opened a new cafe. It opened this morning!",
            "options": [
              {
                "id": "a",
                "text": "yet"
              },
              {
                "id": "b",
                "text": "since"
              },
              {
                "id": "c",
                "text": "just"
              },
              {
                "id": "d",
                "text": "ago"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Vừa mở sáng nay: just, đứng trước phân từ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ene_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: We don't have ...... chairs for everyone.",
            "options": [
              {
                "id": "a",
                "text": "enough"
              },
              {
                "id": "b",
                "text": "too much"
              },
              {
                "id": "c",
                "text": "too"
              },
              {
                "id": "d",
                "text": "many enough"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Enough đứng trước danh từ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ene_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Quá khứ phân từ trong câu bị động: \"This song was ...... by a teenager.\"",
            "options": [
              {
                "id": "a",
                "text": "wrote"
              },
              {
                "id": "b",
                "text": "written"
              },
              {
                "id": "c",
                "text": "writing"
              },
              {
                "id": "d",
                "text": "write"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phân từ của write là written.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ene_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I'm really good at ...... old bikes.",
            "options": [
              {
                "id": "a",
                "text": "repair"
              },
              {
                "id": "b",
                "text": "to repair"
              },
              {
                "id": "c",
                "text": "repaired"
              },
              {
                "id": "d",
                "text": "repairing"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Sau giới từ at dùng -ing.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ene_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào dùng để đáp lại lời cảm ơn?",
            "options": [
              {
                "id": "a",
                "text": "I'm grateful for you."
              },
              {
                "id": "b",
                "text": "You shouldn't have to."
              },
              {
                "id": "c",
                "text": "Congratulations."
              },
              {
                "id": "d",
                "text": "You're welcome."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "You're welcome là câu đáp thông dụng nhất.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ene_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "How long do you know your best friend?"
              },
              {
                "id": "b",
                "text": "How long are you knowing your best friend?"
              },
              {
                "id": "c",
                "text": "How long have you known your best friend?"
              },
              {
                "id": "d",
                "text": "How long time have you know your best friend?"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hỏi về tình trạng kéo dài đến nay: How long have you + phân từ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ene_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: When I opened my bag, I saw that I ...... my passport at home.",
            "options": [
              {
                "id": "a",
                "text": "had left"
              },
              {
                "id": "b",
                "text": "leave"
              },
              {
                "id": "c",
                "text": "have left"
              },
              {
                "id": "d",
                "text": "was leaving"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Việc để quên xảy ra trước khi mở túi: quá khứ hoàn thành.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ene_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Nam nói: \"I'll call you tomorrow.\" Tuần sau bạn kể lại thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Nam said he will call me tomorrow."
              },
              {
                "id": "b",
                "text": "Nam said he would call me the next day."
              },
              {
                "id": "c",
                "text": "Nam told he would call me the next day."
              },
              {
                "id": "d",
                "text": "Nam said me he would call the next day."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Will thành would, you thành me, tomorrow thành the next day.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ene_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "Do you know is the shop open on Sundays?"
              },
              {
                "id": "b",
                "text": "Do you know if is the shop open on Sundays?"
              },
              {
                "id": "c",
                "text": "Do you know if the shop is open on Sundays?"
              },
              {
                "id": "d",
                "text": "Do you know does the shop open on Sundays?"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Câu hỏi yes/no gián tiếp dùng if và trật tự câu kể.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ene_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Please remember ...... the lights when you leave.",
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
            "explanation": "Việc còn phải làm: remember to do.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ene_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: That's the restaurant ...... we had our first date.",
            "options": [
              {
                "id": "a",
                "text": "where"
              },
              {
                "id": "b",
                "text": "which"
              },
              {
                "id": "c",
                "text": "who"
              },
              {
                "id": "d",
                "text": "whose"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nơi chốn, và sau đó là một câu đủ chủ ngữ, tân ngữ: where.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ene_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Bảng ở hồ bơi ghi: \"Children under 12 can't swim alone.\" Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Children under 12 don't have to swim."
              },
              {
                "id": "b",
                "text": "A 10-year-old has to swim with someone older."
              },
              {
                "id": "c",
                "text": "Nobody under 12 can enter the pool."
              },
              {
                "id": "d",
                "text": "Children over 12 have to swim alone."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Dưới 12 tuổi không được bơi một mình, tức là phải có người đi cùng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ene_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Our sales team is small. However, it brought in half of last year's money. The office team is larger, but it doesn't meet customers.\" Từ \"it\" thứ nhất chỉ cái gì?",
            "options": [
              {
                "id": "a",
                "text": "the office team"
              },
              {
                "id": "b",
                "text": "the sales team"
              },
              {
                "id": "c",
                "text": "the money"
              },
              {
                "id": "d",
                "text": "last year"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "It ở câu hai thay cho Our sales team ở câu một.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ene_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát 80 người, 60 người muốn mở cửa sớm hơn. Câu nào vừa đúng vừa trung thực?",
            "options": [
              {
                "id": "a",
                "text": "Everybody wants us to open earlier."
              },
              {
                "id": "b",
                "text": "Almost half of the people wanted earlier hours."
              },
              {
                "id": "c",
                "text": "Three out of four people in our survey wanted earlier hours."
              },
              {
                "id": "d",
                "text": "60% of our customers want earlier hours."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "60 / 80 = 75%, tức ba trên bốn, và chỉ nói về người trong khảo sát.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ene_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Người quản lý nói: \"It sounds expensive.\" Câu đáp nào thuyết phục nhất?",
            "options": [
              {
                "id": "a",
                "text": "No, it's cheap. You're wrong."
              },
              {
                "id": "b",
                "text": "Money isn't important."
              },
              {
                "id": "c",
                "text": "Maybe. We didn't think about that."
              },
              {
                "id": "d",
                "text": "I see what you mean. In our test, the cards cost only 5 dollars a day."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Ghi nhận lo ngại rồi đưa một con số từ lần thử.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ene_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Sleep Well Hotel: Breakfast is included. You have to leave your room by 11. You can keep your bags with us until 6 p.m. You don't have to pay for parking.\" Khách trả phòng lúc 10:30 và bay lúc 8 giờ tối. Khách có thể làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Leave the bags there and pick them up before 6 p.m."
              },
              {
                "id": "b",
                "text": "Stay in the room until 6 p.m."
              },
              {
                "id": "c",
                "text": "Leave the bags there until 8 p.m."
              },
              {
                "id": "d",
                "text": "Pay for parking and breakfast"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hành lý được gửi đến 6 giờ chiều. Phòng phải trả trước 11 giờ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ene_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"I used to buy a new phone every year. Then I read how phones are made, and I decided to keep mine until it stops working. I've had this one for five years. The screen was broken twice, but it was repaired for less than the price of a new case.\" Tác giả bây giờ thế nào?",
            "options": [
              {
                "id": "a",
                "text": "The writer has used the same phone for five years."
              },
              {
                "id": "b",
                "text": "The writer buys a phone every year."
              },
              {
                "id": "c",
                "text": "The writer's phone doesn't work."
              },
              {
                "id": "d",
                "text": "The writer repairs phones for a living."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Used to cho biết thói quen cũ đã bỏ. I've had this one for five years là tình trạng hiện nay.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ene_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Đồng nghiệp viết: \"Thanks for lending me your notes. I passed!\" Câu đáp nào tự nhiên và thân thiện nhất?",
            "options": [
              {
                "id": "a",
                "text": "You have to pay me for the notes."
              },
              {
                "id": "b",
                "text": "Congratulations! I'm glad I could help."
              },
              {
                "id": "c",
                "text": "Dear Sir or Madam, you are welcome."
              },
              {
                "id": "d",
                "text": "I know. My notes are the best."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chúc mừng kết quả và đáp lại lời cảm ơn một cách khiêm tốn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ene_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Apartment A: two bedrooms, no elevator, 400 dollars. Apartment B: one bedroom, elevator, 350 dollars. Apartment C: two bedrooms, elevator, 520 dollars.\" \"E-mail: My mother can't climb stairs, and we each need our own bedroom. We can pay up to 550 dollars.\" Căn nào phù hợp?",
            "options": [
              {
                "id": "a",
                "text": "Apartment A"
              },
              {
                "id": "b",
                "text": "Apartment B"
              },
              {
                "id": "c",
                "text": "Apartment C"
              },
              {
                "id": "d",
                "text": "Apartment A or B"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Cần thang máy và hai phòng ngủ, dưới 550 đô la: chỉ có C.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ene_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"By the time the fans found their seats, the home team had already scored twice. The visitors scored three times in the last ten minutes, and the stadium went quiet.\" Đội nào thắng, nếu không có bàn nào khác?",
            "options": [
              {
                "id": "a",
                "text": "The home team, 2 to 1"
              },
              {
                "id": "b",
                "text": "Nobody, 2 to 2"
              },
              {
                "id": "c",
                "text": "The home team, 3 to 2"
              },
              {
                "id": "d",
                "text": "The visitors, 3 to 2"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đội nhà ghi 2 bàn trước, đội khách ghi 3 bàn cuối trận.",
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
      "id": "ene_ann_welcome",
      "classId": "public_lms_english_078168",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Anh văn cấp độ 4 (078168)!",
      "content": "Khóa học có 6 unit (7 đến 12) và phần dự án trong 8 tuần, bám theo đề cương 078168 và học song song với giáo trình Personal Best B1, Book B. Nếu bạn chưa vững hiện tại hoàn thành và câu điều kiện, hãy học khóa Anh văn cấp độ 3 trước. Hãy đọc bài hướng dẫn học, chuẩn bị tai nghe, rồi vào Unit 7 và đọc to mọi câu ví dụ. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài, bằng tiếng Việt hoặc tiếng Anh.",
      "isPinned": true,
      "createdAt": "2026-12-26T12:00:00Z"
    }
  ]
}
ENE_SEED_JSON;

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
