<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Anh văn cấp độ 2 (078166)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/englishLevel2LmsSeed.ts (8 modules, 43 published items).
 */

function ensureEnglishLevel2FreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_english_078166';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['enb_i07_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'ENB_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_english_078166",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "078166",
    "title": "Anh văn cấp độ 2 (078166) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 078166 (3 tín chỉ, 8 tuần), trình độ A2. Gồm 21 bài giảng ngắn, 21 video, 68 flashcard, 104 câu trắc nghiệm và 3 bài tập. Nối tiếp Anh văn cấp độ 1, nội dung đi từ đồ ăn thức uống, chuyện quá khứ, việc học, con người, đi lại đến giải trí, rồi kết thúc bằng dự án thuyết phục người nghe về một sản phẩm và luyện dạng câu hỏi TOEIC. Phần giải thích có ba thứ tiếng, phần tiếng Anh cần học giữ nguyên.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "ENGL02",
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
        "CLO1 (K1): Nhận diện và sử dụng từ vựng, cấu trúc cơ bản để đọc và hiểu tương đối các văn bản ngắn trong những tình huống thường ngày ở trình độ A2 theo CEFR.",
        "CLO2 (K1): Giải thích và thực hiện trao đổi thông tin trong những tình huống học tập và công việc đơn giản hằng ngày.",
        "CLO3 (K1): Lựa chọn và sử dụng các cách thức giao tiếp tiếng Anh phù hợp trong các tình huống khác nhau vào dự án.",
        "CLO4 (S1): Vận dụng các kiến thức và kỹ năng đã học để giao tiếp tương đối tự tin, cân bằng bốn kỹ năng nghe, nói, đọc, viết.",
        "CLO5 (S1): Thực hành làm việc nhóm hiệu quả.",
        "CLO6 (S1): Thiết kế và trình bày bài thuyết trình hiệu quả trong dự án, thể hiện khả năng vận dụng tiếng Anh ở mức A2.",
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
          "activity": "Bài 7.1 đến 8.2, flashcard và Quiz Unit 7. Bắt đầu hồ sơ bốn kỹ năng."
        },
        {
          "week": "Tuần 2 (25g)",
          "topic": "Unit 8 và Unit 9, giới thiệu dự án",
          "activity": "Bài 8.3 đến 9.2 và Quiz Unit 8. Lập nhóm, học cách dùng AI đúng mức, viết ba ý tưởng sản phẩm."
        },
        {
          "week": "Tuần 3 (25g)",
          "topic": "Unit 9 và Unit 10, kiểm tra giữa kỳ",
          "activity": "Bài 9.3 đến 10.1, Quiz Unit 9 và bài luyện giữa kỳ (20%). Báo cáo dự án và lập bảng theo dõi."
        },
        {
          "week": "Tuần 4 (17g)",
          "topic": "Unit 10 và Unit 11",
          "activity": "Bài 10.2 đến 11.1 và Quiz Unit 10. Làm bản mẫu và bảng so sánh."
        },
        {
          "week": "Tuần 5 (25g)",
          "topic": "Unit 11 và Unit 12, góp ý bản mẫu",
          "activity": "Bài 11.2 đến 12.2 và Quiz Unit 11. Nộp Bài tập 2."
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
        "title": "Thuyết phục người nghe về một sản phẩm bằng tiếng Anh",
        "description": "Nhóm kể một câu chuyện có thật về một vấn đề, làm bản mẫu, so sánh với các lựa chọn khác, đưa bằng chứng từ người dùng và nói kế hoạch tiếp theo, tất cả bằng tiếng Anh A2.",
        "deliverables": [
          "Hồ sơ bốn kỹ năng cá nhân (Tuần 1 đến 6)",
          "Bản mẫu, bảng so sánh và bảng theo dõi của nhóm (Tuần 2 đến 5)",
          "Bài thuyết trình sản phẩm bằng tiếng Anh (Tuần 7, 30%)"
        ]
      },
      "resourcePortals": [
        {
          "name": "British Council LearnEnglish: Grammar A1-A2",
          "url": "https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2",
          "category": "Ngữ pháp"
        },
        {
          "name": "British Council: Past simple",
          "url": "https://learnenglish.britishcouncil.org/free-resources/grammar/english-grammar-reference/past-simple",
          "category": "Ngữ pháp"
        },
        {
          "name": "British Council: Irregular verbs",
          "url": "https://learnenglish.britishcouncil.org/free-resources/grammar/english-grammar-reference/irregular-verbs",
          "category": "Ngữ pháp"
        },
        {
          "name": "British Council: Comparative and superlative adjectives",
          "url": "https://learnenglish.britishcouncil.org/free-resources/grammar/english-grammar-reference/comparative-superlative-adjectives",
          "category": "Ngữ pháp"
        },
        {
          "name": "British Council: Present perfect",
          "url": "https://learnenglish.britishcouncil.org/free-resources/grammar/english-grammar-reference/present-perfect",
          "category": "Ngữ pháp"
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
        },
        {
          "name": "EF EPI 2026: Vietnam fact sheet",
          "url": "https://www.ef.com/assetscdn/WIBIwq6RdJvcD9bc8RMd/cefcom-epi-site/fact-sheets/2026/ef-epi-fact-sheet-vietnam-english.pdf",
          "category": "Số liệu"
        }
      ]
    },
    "createdAt": "2026-12-26T12:00:00Z",
    "updatedAt": "2026-12-26T12:00:00Z"
  },
  "modules": [
    {
      "id": "enb_m00",
      "classId": "public_lms_english_078166",
      "title": "Tổng quan & Định hướng học tập (078166)",
      "description": "Lộ trình 8 tuần (150 giờ), giáo trình, cách học mỗi ngày và cách đánh giá.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enb_m01",
      "classId": "public_lms_english_078166",
      "title": "Unit 7: Food and drink (Ăn uống)",
      "description": "Tuần 1 • CLO1, CLO2, CLO4 • Danh từ đếm được, some và any, số lượng, đọc lướt và gọi món",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enb_m02",
      "classId": "public_lms_english_078166",
      "title": "Unit 8: In the past (Chuyện đã qua)",
      "description": "Tuần 1 và 2 • CLO1, CLO2, CLO4 • Was, were, quá khứ đơn, mốc cuộc đời và kể chuyện",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enb_m03",
      "classId": "public_lms_english_078166",
      "title": "Unit 9: Education, education! (Học tập)",
      "description": "Tuần 2 và 3 • CLO1 đến CLO4 • Câu hỏi quá khứ, động từ với to, because và so, đưa gợi ý và bài luyện giữa kỳ",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enb_m04",
      "classId": "public_lms_english_078166",
      "title": "Unit 10: People (Con người)",
      "description": "Tuần 3 và 4 • CLO1, CLO2, CLO4 • So sánh hơn, so sánh nhất, ngoại hình, tính cách và đoạn văn tả người",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enb_m05",
      "classId": "public_lms_english_078166",
      "title": "Unit 11: On the move (Đi lại và du lịch)",
      "description": "Tuần 4 và 5 • CLO1 đến CLO5, CLO7, CLO8 • Have to, be going to, mức độ chắc chắn, khách sạn và bản mẫu dự án",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enb_m06",
      "classId": "public_lms_english_078166",
      "title": "Unit 12: Enjoy yourself! (Giải trí)",
      "description": "Tuần 5 và 6 • CLO1, CLO2, CLO4, CLO7, CLO9 • Hiện tại hoàn thành, nêu ý kiến, lời mời, mạo từ và hồ sơ bốn kỹ năng",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "enb_m07",
      "classId": "public_lms_english_078166",
      "title": "Dự án và luyện thi: Thuyết phục về sản phẩm, TOEIC",
      "description": "Tuần 6 đến 8 • CLO1 đến CLO9 • Bài nói có chuyện kể và so sánh, câu dẫn đường, câu hỏi khó, chiến lược TOEIC và đề tổng hợp",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i00_guide",
      "moduleId": "enb_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 8 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 078166, cách học mỗi buổi và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn gọi được món, kể được chuyện đã qua, nói về việc học, mục tiêu và kế hoạch, so sánh người và nơi chốn, nhận phòng khách sạn, kể trải nghiệm, viết lời mời và **thuyết phục người nghe về một sản phẩm bằng tiếng Anh**. Trình độ đích là **A2** theo khung CEFR, có luyện dạng câu hỏi TOEIC. Bạn nên học xong Anh văn cấp độ 1 trước, vì khóa này bắt đầu từ Unit 7.\n\nKhóa học bám theo đề cương **Anh văn cấp độ 2 (078166)**, 3 tín chỉ, **150 giờ**: 90 giờ có hướng dẫn (trên lớp và trực tuyến) và 60 giờ tự học, trong 8 tuần.\n\n**Tài liệu theo đề cương:**\n\n- Louis Rogers (2023), *Personal Best A2 Book B: Student's Book & Workbook combined edition*, Richmond. Đây là giáo trình chính, bạn cần có sách.\n- Lee Soo Yong (2019), *ABC TOEIC: Listening Comprehension*.\n- Park Hye Yeong, Jeong Ji Won (2019), *ABC TOEIC: Reading Comprehension*.\n- Bo Arbogast (2001), *TOEIC Official Test-Preparation Guide*.\n- Lin Lougheed (2023), *600 Essential Words for the TOEIC*.\n\nBài giảng, ví dụ, bài đọc và câu hỏi trong khóa này do ban biên tập **tự soạn**, theo cùng chủ điểm và thứ tự với giáo trình, không chép từ sách. Đầu mỗi bài có ghi trang sách để bạn học song song.\n\n**Về ngôn ngữ:** phần giải thích có ba thứ tiếng. Phần tiếng Anh cần học (từ vựng, câu mẫu, bài đọc, lựa chọn trả lời) giữ nguyên bằng tiếng Anh ở cả ba bản. Khi đã quen, hãy thử chuyển giao diện sang tiếng Anh.\n\n## 2. Học mỗi buổi thế nào?\n\n1. **Đọc câu hỏi đầu bài** và thử trả lời trong một phút.\n2. **Xem video** một lần không phụ đề, rồi một lần có phụ đề tiếng Anh.\n3. **Đọc to** mọi câu ví dụ, ít nhất hai lần. Mắt đọc mà miệng không nói thì khó nói được khi cần.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n6. **Nói với một người thật** ít nhất một lần mỗi tuần: bạn cùng nhóm, giảng viên hoặc câu lạc bộ tiếng Anh.\n\n**Lịch 8 tuần:** tuần 1 học Unit 7 và 8; tuần 2 Unit 8 và 9; tuần 3 Unit 9 và 10, kiểm tra giữa kỳ; tuần 4 Unit 10 và 11; tuần 5 Unit 11 và 12; tuần 6 Unit 12 và ôn tập; tuần 7 thuyết trình sản phẩm; tuần 8 thi cuối kỳ. Dự án nhóm bắt đầu từ tuần 2.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Giữa kỳ, trắc nghiệm | 20% | Quiz từng unit và bài luyện giữa kỳ ở Unit 9 |\n| Thuyết trình nhóm | 30% | Bài tập 2 (chuẩn bị) và Bài tập 3 |\n| Cuối kỳ, trắc nghiệm | 50% | Đề tổng hợp cuối khóa để luyện, bài thi thật do nhà trường tổ chức |\n\nĐiểm tổng kết **trên hệ thống** gồm ba phần: quiz 50%, bài tập 30% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Đề cương yêu cầu dự **ít nhất 80%** số buổi và đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn nguyên tắc để tiến bộ nhanh\n\n- **Sai là bình thường.** Người nghe cần hiểu bạn, không chấm điểm bạn. Ghi lại lỗi và sửa từng lỗi một.\n- **Ít mà đều.** Hai mươi lăm phút mỗi ngày tốt hơn ba giờ vào Chủ nhật.\n- **Dùng AI như người hướng dẫn, không phải người làm thay.** Mỗi bài tập có ghi mức dùng AI được phép.\n- **Tôn trọng mọi người.** Đi học đúng giờ, nghe bạn nói hết câu, và không chê phát âm của ai.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i00_bc",
      "moduleId": "enb_m00",
      "itemType": "DOCUMENT",
      "title": "Ngữ pháp mở: British Council LearnEnglish A1-A2",
      "summary": "Trang ngữ pháp miễn phí bằng tiếng Anh, có giải thích ngắn và bài tập cho từng điểm.",
      "externalUrl": "https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2",
      "contentText": "Trang [British Council LearnEnglish: Grammar A1-A2](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2) có bài giải thích ngắn và bài tập cho từng điểm ngữ pháp của khóa này. Mỗi unit của khóa có đường dẫn đến đúng mục cần đọc. Hãy làm bài tập ở đó khi bạn sai cùng một lỗi hai lần trong quiz.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i00_ets",
      "moduleId": "enb_m00",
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
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i01_count",
      "moduleId": "enb_m01",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Vì sao nói được \"an apple\" mà không nói được \"a rice\"?",
      "summary": "Từ vựng về đồ ăn, danh từ đếm được và không đếm được, some và any.",
      "externalUrl": "https://www.youtube.com/watch?v=xnG57RzZoIo",
      "contentText": "> Câu hỏi của bài: **bạn đặt đồ ăn qua điện thoại: hai quả trứng, ít cơm, không có sữa. Từ nào cần thêm s, từ nào không bao giờ thêm s?**\n\nHọc xong bài này, bạn gọi tên được đồ ăn, phân biệt danh từ đếm được với không đếm được, và nói được trong bếp có gì bằng some và any *(CLO1, CLO2)*.\n\n*Dùng cùng giáo trình Personal Best A2 (Book B), bài 7A, trang 58 và 59.*\n\n## 1. Từ vựng về đồ ăn\n\n| Nhóm | Đếm được | Không đếm được |\n| :--- | :--- | :--- |\n| Trái cây và rau | an apple, a banana, a carrot, an onion, a potato, a tomato | fruit, lettuce, garlic |\n| Đạm | an egg, a sausage, a shrimp | meat, fish, chicken, beef, tofu |\n| Tinh bột | a sandwich, a cookie, noodles | rice, bread, pasta, cereal |\n| Đồ uống | a drink | water, milk, juice, coffee, tea |\n| Gia vị | a chili, a lemon | sugar, salt, butter, cheese, oil |\n\n**Mẹo phân loại:** thử đặt một con số phía trước. *Two eggs* nghe ổn, nên egg đếm được. *Two rices* không ổn, nên rice không đếm được. Thứ được đo bằng ký, bằng lít hoặc cắt từ một khối lớn thường không đếm được.\n\n**Coi chừng tiếng Việt đánh lừa:** ta nói \"một cái bánh mì\", nhưng *bread* trong tiếng Anh không đếm được. Muốn đếm, dùng *a loaf of bread* (một ổ) hoặc *a sandwich* (bánh mì kẹp). Ngược lại, *noodles* luôn ở số nhiều.\n\n## 2. A, an, some, any\n\n| Câu | Đếm được số ít | Đếm được số nhiều | Không đếm được |\n| :--- | :--- | :--- | :--- |\n| Khẳng định | There's **a** lemon. | There are **some** eggs. | There's **some** rice. |\n| Phủ định | There isn't **a** lemon. | There aren't **any** eggs. | There isn't **any** rice. |\n| Câu hỏi | Is there **a** lemon? | Are there **any** eggs? | Is there **any** rice? |\n\n- **Động từ theo danh từ:** không đếm được luôn đi với số ít: *The milk* **is** *cold. There* **is** *some bread.*\n- **Ngoại lệ hữu ích:** khi **mời** hoặc **xin**, câu hỏi dùng some: *Would you like* **some** *tea? Can I have* **some** *water, please?*\n- **Hai nghĩa của một từ:** *I love coffee* nói về loại thức uống. *Two coffees, please* là hai ly, hay nghe ở quán.\n\n> [!EXAMPLE] Ví dụ 1: Hai bạn cùng phòng xem tủ lạnh\n> **Vy:** What's in the fridge? I'm hungry.\n> **Khang:** Well, there are **some** eggs and there's **some** tofu.\n> **Vy:** Are there **any** vegetables?\n> **Khang:** There's **an** onion and **a** carrot, but there aren't **any** tomatoes.\n> **Vy:** OK. Is there **any** rice?\n> **Khang:** Yes, there is. Let's make fried rice!\n> **Phân tích:** eggs số nhiều đi với are; tofu và rice không đếm được đi với is; hai câu hỏi và một câu phủ định dùng any.\n\nĐó là lời đáp cho câu hỏi đầu bài: *two egg***s**, *some rice*, *no milk*. Chỉ danh từ đếm được mới thêm s.\n\n> [!EXAMPLE] Ví dụ 2: Đơn hàng giao tận nhà bị lỗi\n> **Bản nháp:** *Hi! I'd like two bananas, a bread, some milks and three tomatos. Do you have some fresh fish? I don't need some sugar.*\n> **Bản sửa:** *Hi! I'd like two bananas,* **some bread***, some* **milk** *and three* **tomatoes***. Do you have* **any** *fresh fish? I don't need* **any** *sugar.*\n> **Vì sao:** bread và milk không đếm được; tomato, potato thêm -es; câu hỏi thông tin và câu phủ định dùng any.\n\n> [!TIP] Góc nhìn Việt Nam\n> Cà phê là ví dụ hay về danh từ không đếm được. Trong 11 tháng đầu năm 2026, Việt Nam xuất khẩu khoảng **1,669 triệu tấn** cà phê, tăng 18,5% so với cùng kỳ, nhưng giá trị chỉ đạt **7,55 tỷ USD**, giảm 5,3% vì giá thấp hơn. Để ý cách nói: ta đếm *tons*, không đếm *coffee*. *Vietnam exports a lot of coffee. It exported about 1.67 million tons of coffee in 11 months.*\n> Nguồn: [Báo Văn Hóa, 13/12/2026](https://baovanhoa.vn/xuat-khau-ca-phe-dat-7-55-ti-usd-gia-binh-quan-giam-hon-20.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i01_quant",
      "moduleId": "enb_m01",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Hỏi \"bao nhiêu\" thế nào cho đúng, và trả lời ít hay nhiều ra sao?",
      "summary": "How much, how many, a lot of, a few, a little, cùng hộp, chai, lát và phần ăn.",
      "externalUrl": "https://www.youtube.com/watch?v=ddSxwu2jBUU",
      "contentText": "> Câu hỏi của bài: **bác sĩ hỏi: \"How much water do you drink?\" Vì sao không hỏi \"how many water\", và bạn trả lời bằng con số nào?**\n\nHọc xong bài này, bạn hỏi và trả lời được về số lượng, dùng đúng từ chỉ hộp, chai, lát và nói về thói quen ăn uống *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 7C, trang 62 và 63.*\n\n## 1. Hỏi số lượng\n\n| | Đếm được | Không đếm được |\n| :--- | :--- | :--- |\n| Hỏi | How **many** eggs do you eat? | How **much** sugar do you want? |\n| Nhiều | **A lot of** eggs. / **Many** eggs. | **A lot of** sugar. |\n| Vừa ít | **A few** eggs. | **A little** sugar. |\n| Không nhiều | **Not many.** | **Not much.** |\n| Không có | **None.** / I don't eat **any** eggs. | **None.** / I don't want **any** sugar. |\n\n- **A lot of dùng được cho cả hai loại.** Khi chưa chắc danh từ thuộc loại nào, chọn *a lot of* là an toàn.\n- **Trong câu khẳng định, much nghe không tự nhiên.** Nói *I drink a lot of water*, không nói *I drink much water*.\n- **Trả lời ngắn không có of:** *How much coffee do you drink? A lot.* Khi có danh từ theo sau thì mới cần of: *a lot* **of** *coffee*.\n\n## 2. Đếm thứ không đếm được\n\nMuốn đếm nước, bánh mì hay sữa, hãy đếm **vật đựng** hoặc **phần**: *a bottle of water, two bottles of water*. Chữ s đặt ở vật đựng, không đặt ở nước.\n\n| Cụm từ | Hay đi với | Nghĩa |\n| :--- | :--- | :--- |\n| a **bottle** of | water, juice, fish sauce | chai |\n| a **can** of | soda, tuna | lon, hộp thiếc |\n| a **carton** of | milk, eggs, juice | hộp giấy |\n| a **box** of | cereal, chocolates | hộp |\n| a **bag** of | rice, chips | bao, gói to |\n| a **jar** of | jam, honey | hũ, lọ |\n| a **cup** / **glass** of | tea, coffee / water, milk | tách / ly |\n| a **slice** of | bread, pizza, cake | lát, miếng |\n| a **bowl** of | soup, noodles, rice | tô, chén |\n\n> [!EXAMPLE] Ví dụ 1: Bác sĩ dinh dưỡng hỏi Tuan\n> **Dr. Lee:** **How much** water do you drink every day?\n> **Tuan:** Not much. About **two glasses**.\n> **Dr. Lee:** I see. And **how many** vegetables do you eat?\n> **Tuan:** Only **a few**. I eat **a lot of** instant noodles because I'm busy.\n> **Dr. Lee:** How many **packs** do you eat in a week?\n> **Tuan:** Five or six. And I drink **a little** milk before bed.\n> **Dr. Lee:** Try this: one more **bottle** of water every day, and **a bowl of** vegetable soup at dinner.\n> **Phân tích:** câu trả lời hay nhất có con số: \"two glasses\", \"five or six\". Chúng giúp người nghe hình dung rõ hơn \"not much\".\n\nĐó là lời đáp cho câu hỏi đầu bài: water không đếm được nên dùng *how much*, và bạn trả lời bằng cách đếm ly hoặc chai: *About six glasses a day.*\n\n## 3. A few hay few, a little hay little?\n\nMột chữ *a* nhỏ đổi cả ý. *I have* **a few** *friends here* nghĩa là có vài người bạn, và tôi vui vì điều đó. *I have* **few** *friends here* nghĩa là gần như không có ai. Tương tự, *a little time* là còn chút thời gian, *little time* là gần hết giờ. Ở trình độ A2, bạn chỉ cần dùng dạng **có a** khi nói, và nhận ra dạng không có a khi đọc.\n\n> [!EXAMPLE] Ví dụ 2: Công thức cho hai người\n> *\"To make fresh spring rolls for two people, you need* **a few** *sheets of rice paper,* **a little** *meat,* **some** *shrimp,* **a lot of** *herbs and* **a bowl of** *rice noodles. How much fish sauce do you need?* **Not much***, just two spoons. Don't cook the herbs!\"*\n> **Tự kiểm tra:** sheets, shrimp, herbs đếm được (shrimp giữ nguyên ở số nhiều); meat và fish sauce không đếm được. Vì vậy bài dùng a few sheets nhưng a little meat.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i01_eatout",
      "moduleId": "enb_m01",
      "itemType": "ARTICLE",
      "title": "Bài 7.3: Đọc lướt một bài về bữa trưa và gọi món lịch sự ở nhà hàng thế nào?",
      "summary": "Đọc lướt lấy ý chính, đại từ trong bài đọc, và các câu lịch sự từ lúc vào quán đến lúc trả tiền.",
      "externalUrl": "https://www.youtube.com/watch?v=Mqx4pNPWXvk",
      "contentText": "> Câu hỏi của bài: **\"I want chicken\" đúng ngữ pháp. Vì sao người phục vụ vẫn thấy câu này hơi thô, và bạn nên nói gì thay?**\n\nHọc xong bài này, bạn đọc lướt để nắm ý chính, hiểu they, it, their đang nói về ai, và gọi món, hỏi thêm, trả tiền một cách lịch sự *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 7B và 7D, trang 60, 61, 64 và 65.*\n\n## 1. Đọc lướt để lấy ý chính\n\n**Đọc lướt** khác **đọc quét** đã học ở khóa Anh văn cấp độ 1. Đọc quét là tìm một chi tiết như giờ hay giá. Đọc lướt là đọc thật nhanh để trả lời: *Bài này nói về điều gì?*\n\n1. Đọc tựa đề và nhìn hình.\n2. Đọc **câu đầu** của mỗi đoạn, vì ý chính thường ở đó.\n3. Để ý từ lặp lại nhiều lần.\n4. Nói ý chính bằng một câu của bạn, rồi mới đọc kỹ.\n\n> [!EXAMPLE] Ví dụ 1: Bữa trưa của ba người\n> \"**Lunch means different things in different places.** *Akira works in Osaka.* **He** *usually has a box of rice, fish and vegetables at* **his** *desk, and* **it** *takes only 15 minutes.*\n> *Elena and Pablo live in a small town in Spain.* **They** *close* **their** *shop at two o'clock and eat at home with* **their** *children. Lunch is* **their** *biggest meal of the day.*\n> *Thu is a teacher in Hue. At school, there's hot food for everyone, but she often brings some fruit from home. 'I share* **it** *with my friends,' she says.\"*\n> **Ý chính:** mỗi nơi ăn trưa một kiểu, và câu đầu tiên đã nói điều đó.\n> **Đại từ:** They và their là Elena và Pablo. Chữ it ở đoạn một là bữa trưa, còn it ở đoạn ba là fruit (không đếm được nên dùng it).\n\n**Mẹo đọc đại từ:** gặp *he, she, it, they, his, their*, hãy nhìn **ngược lên** danh từ gần nhất cùng số và cùng nghĩa. Câu hỏi TOEIC và bài thi trắc nghiệm rất hay hỏi chỗ này.\n\n## 2. Ở nhà hàng, từ lúc vào đến lúc trả tiền\n\n| Bước | Nhân viên nói | Bạn nói |\n| :--- | :--- | :--- |\n| Vào quán | Do you have a reservation? | A table for two, please. / Yes, it's under Tran. |\n| Gọi món | Are you ready to order? | **I'd like** the chicken soup, please. / **Can I have** the grilled fish? |\n| Món kèm | Would you like rice or salad **with that**? | Salad, please. |\n| Đồ uống | What would you like to drink? | **Could I have** some water, please? |\n| Hỏi thêm | Of course. | **Does it come with** rice? / **Is it** spicy? / I'm allergic to shrimp. |\n| Trong bữa ăn | Is everything OK? | It's delicious, thank you. / Excuse me, this soup is cold. |\n| Trả tiền | Cash or card? | **Could we have the check**, please? / Card, please. |\n\n**Mức độ lịch sự:** *I want* dành cho người rất thân. *Can I have* là bình thường. *I'd like* và *Could I have* lịch sự hơn. Thêm *please* ở cuối và hạ giọng nhẹ, câu nói sẽ dễ nghe. Người Anh gọi hóa đơn là *the bill*, người Mỹ gọi là *the check*.\n\nĐó là lời đáp cho câu hỏi đầu bài: đúng ngữ pháp chưa đủ, còn phải đúng **cách nói**. Hãy nói *I'd like the chicken, please.*\n\n> [!EXAMPLE] Ví dụ 2: Bữa tối ở Hoi An\n> **Server:** Good evening. Are you ready to order?\n> **Mark:** Almost. What's *cao lau*?\n> **Server:** It's noodles with pork and vegetables. It's very popular here.\n> **Mark:** Is it spicy?\n> **Server:** No, but there's some chili on the table.\n> **Mark:** Great. **I'd like** the cao lau, please. And **could I have** a bottle of water?\n> **Server:** Of course. Would you like anything else?\n> **Mark:** No, thanks. That's all.\n> **Chú ý:** khi khách hỏi một món lạ, công thức dễ nhất là *It's + món chính + with + thứ đi kèm*. Hãy tập nói năm món quê bạn bằng công thức này.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Thêm s vào danh từ không đếm được:** *milks, breads, informations* đều sai trong câu A2 thông thường.\n> **Lẫn much và many:** hãy nhìn danh từ ngay sau. Có s thì *many*, không có s thì *much* (trừ *people, children*: *how many people*).\n> **Dùng some trong câu phủ định:** *I don't have some money* sai, phải là *any money*.\n> **Nhầm I like và I'd like:** *I like fish* là sở thích, *I'd like fish* là muốn gọi món lúc này.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Điền *a, an, some, any*: *There's ...... onion and ...... cheese in the fridge, but there isn't ...... butter. Would you like ...... tea?*\n2. Điền *much* hoặc *many*: *How ...... people are there? How ...... time do we have? How ...... slices of pizza do you want?*\n3. Viết lại cho lịch sự: *I want a coffee. Give me the bill.*\n4. Ghi mọi thứ bạn ăn uống trong một ngày bằng tiếng Anh, có số lượng (*two slices of bread, a bowl of noodles*). Đọc cho bạn cùng lớp nghe.\n\n*Đáp án: (1) an, some, any, some. (2) many, much, many. (3) I'd like a coffee, please. Could I have the bill, please? (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Countable and uncountable nouns](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/nouns-countable-uncountable).\n- [British Council LearnEnglish: Quantifiers (few, a few, little, a bit)](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2-grammar/quantifiers-few-a-few-little-a-bit).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i01_fc",
      "moduleId": "enb_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 7: Food and drink (10 thẻ)",
      "summary": "Từ và mẫu câu về đồ ăn, số lượng và nhà hàng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enb_fc01_1",
            "front": "Đếm được hay không? egg, rice, bread, onion",
            "back": "Đếm được: egg, onion. Không: rice, bread"
          },
          {
            "id": "enb_fc01_2",
            "front": "Khi nào dùng some, khi nào dùng any?",
            "back": "some: khẳng định, mời, xin. any: phủ định, câu hỏi thông tin"
          },
          {
            "id": "enb_fc01_3",
            "front": "Mời một người uống trà",
            "back": "Would you like some tea?"
          },
          {
            "id": "enb_fc01_4",
            "front": "How much hay how many? water, bottles, people, money",
            "back": "much water, many bottles, many people, much money"
          },
          {
            "id": "enb_fc01_5",
            "front": "A few và a little khác nhau thế nào?",
            "back": "a few + đếm được số nhiều (a few eggs), a little + không đếm được (a little milk)"
          },
          {
            "id": "enb_fc01_6",
            "front": "Hai lát bánh mì và một hộp sữa",
            "back": "two slices of bread and a carton of milk"
          },
          {
            "id": "enb_fc01_7",
            "front": "Gọi món gà một cách lịch sự",
            "back": "I'd like the chicken, please."
          },
          {
            "id": "enb_fc01_8",
            "front": "Xin tính tiền",
            "back": "Could we have the check, please?"
          },
          {
            "id": "enb_fc01_9",
            "front": "Hỏi món này có kèm cơm không",
            "back": "Does it come with rice?"
          },
          {
            "id": "enb_fc01_10",
            "front": "Đọc lướt để làm gì?",
            "back": "Đọc nhanh để nắm ý chính, nhất là câu đầu mỗi đoạn"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i01_quiz",
      "moduleId": "enb_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 7: Food and drink (10 câu • 12 phút)",
      "summary": "Kiểm tra danh từ đếm được, some và any, số lượng, đọc hiểu và gọi món.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enb_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: There isn't ...... sugar in my coffee.",
            "options": [
              {
                "id": "a",
                "text": "some"
              },
              {
                "id": "b",
                "text": "a"
              },
              {
                "id": "c",
                "text": "any"
              },
              {
                "id": "d",
                "text": "many"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Câu phủ định dùng any. Sugar không đếm được nên không đi với a hoặc many.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "enb_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Từ nào là danh từ không đếm được?",
            "options": [
              {
                "id": "a",
                "text": "bread"
              },
              {
                "id": "b",
                "text": "carrot"
              },
              {
                "id": "c",
                "text": "sandwich"
              },
              {
                "id": "d",
                "text": "egg"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bread không đếm được, muốn đếm phải nói a slice of bread hoặc a loaf of bread.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "enb_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: How ...... tomatoes do we need?",
            "options": [
              {
                "id": "a",
                "text": "much"
              },
              {
                "id": "b",
                "text": "many"
              },
              {
                "id": "c",
                "text": "any"
              },
              {
                "id": "d",
                "text": "little"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tomatoes là danh từ đếm được số nhiều, nên hỏi bằng how many.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "enb_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "There are some rice on the table."
              },
              {
                "id": "b",
                "text": "There is any rice on the table."
              },
              {
                "id": "c",
                "text": "There are a rice on the table."
              },
              {
                "id": "d",
                "text": "There is some rice on the table."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Rice không đếm được nên đi với is, và câu khẳng định dùng some.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "enb_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Can you buy two ...... of milk and a ...... of cereal?",
            "options": [
              {
                "id": "a",
                "text": "carton / box"
              },
              {
                "id": "b",
                "text": "cartons / slice"
              },
              {
                "id": "c",
                "text": "milks / box"
              },
              {
                "id": "d",
                "text": "cartons / box"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chữ s nằm ở vật đựng: two cartons of milk. Cereal thường đựng trong a box.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "enb_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I only have ...... time, but I have ...... questions for you.",
            "options": [
              {
                "id": "a",
                "text": "a few / a little"
              },
              {
                "id": "b",
                "text": "many / much"
              },
              {
                "id": "c",
                "text": "a little / a few"
              },
              {
                "id": "d",
                "text": "a little / a little"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Time không đếm được nên dùng a little, questions đếm được nên dùng a few.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "enb_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: Are you ready to order? B: ......",
            "options": [
              {
                "id": "a",
                "text": "Yes. I'd like the grilled fish, please."
              },
              {
                "id": "b",
                "text": "Yes, here's the menu."
              },
              {
                "id": "c",
                "text": "Yes, I like fish every day."
              },
              {
                "id": "d",
                "text": "No, I'm not a server."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "I'd like dùng để gọi món. I like chỉ nói về sở thích chung.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "enb_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Khách bị dị ứng tôm nên nói câu nào với người phục vụ?",
            "options": [
              {
                "id": "a",
                "text": "I'd like some shrimp, please."
              },
              {
                "id": "b",
                "text": "I'm allergic to shrimp. Is there any in this dish?"
              },
              {
                "id": "c",
                "text": "Does it come with rice?"
              },
              {
                "id": "d",
                "text": "The shrimp is delicious."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu này vừa báo dị ứng vừa hỏi món có tôm hay không.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "enb_q01_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Rosa and her brother Leo run a small coffee shop. They open it at six because their customers start work early. It's busy until nine.\" Chữ \"It\" ở câu cuối nói về điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Rosa's brother"
              },
              {
                "id": "b",
                "text": "the customers' work"
              },
              {
                "id": "c",
                "text": "the coffee shop"
              },
              {
                "id": "d",
                "text": "the morning bus"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nhìn ngược lên, open it và It's busy đều nói về coffee shop.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 7"
          },
          {
            "id": "enb_q01_10",
            "type": "SINGLE_CHOICE",
            "content": "Món canh của bạn bị nguội. Câu nào vừa lịch sự vừa rõ ràng?",
            "options": [
              {
                "id": "a",
                "text": "This is terrible. Bring another!"
              },
              {
                "id": "b",
                "text": "I don't like soup, thanks."
              },
              {
                "id": "c",
                "text": "How much is the soup, please?"
              },
              {
                "id": "d",
                "text": "Excuse me, my soup is cold. Could you heat it up, please?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Câu này mở đầu bằng Excuse me, nói rõ vấn đề rồi đề nghị bằng Could you…, please?",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 7"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i02_was",
      "moduleId": "enb_m02",
      "itemType": "ARTICLE",
      "title": "Bài 8.1: Kể về đồ vật và nơi chốn ngày xưa thế nào?",
      "summary": "Was, were, there was, there were, tên các phát minh và cách nghe con số.",
      "externalUrl": "https://www.youtube.com/watch?v=fAsPrFwnQKk",
      "contentText": "> Câu hỏi của bài: **ông bà bạn 20 tuổi thì trong nhà có gì và chưa có gì? Bạn kể được bốn câu không?**\n\nHọc xong bài này, bạn nói được mọi thứ trước đây ra sao bằng was, were, hỏi về quá khứ, và nghe đúng năm, ngày, giá tiền *(CLO1, CLO2)*.\n\n*Dùng cùng giáo trình, bài 8A, trang 66 và 67.*\n\n## 1. Was và were\n\nQuá khứ của *be* chỉ có hai dạng. *Am, is* thành **was**. *Are* thành **were**.\n\n| Chủ ngữ | Khẳng định | Phủ định | Câu hỏi |\n| :--- | :--- | :--- | :--- |\n| I / he / she / it | It **was** expensive. | It **wasn't** small. | **Was** it heavy? |\n| you / we / they | They **were** popular. | They **weren't** cheap. | **Were** they easy to use? |\n\n- **Trả lời ngắn:** *Yes, it was. / No, they weren't.*\n- **There was, there were:** *There* **was** *a radio in every house. There* **weren't** *any smartphones.* Chọn theo danh từ **đầu tiên** ngay sau: *There was a TV and two chairs.*\n- **Sinh năm nào** luôn dùng was, were born: *I* **was born** *in 2007.* Không nói *I born in 2007*.\n\n**Phát âm:** trong câu khẳng định, was đọc nhẹ /wəz/ và were đọc nhẹ /wər/. Ở câu trả lời ngắn và câu phủ định, chúng được đọc rõ: *Yes, it* **was**. Khi nghe, hãy để ý phần sau, vì chữ was lướt qua rất nhanh.\n\n## 2. Đồ công nghệ xưa và nay\n\n| Từ | Nghĩa |\n| :--- | :--- |\n| typewriter | máy đánh chữ |\n| camera, film | máy ảnh, phim |\n| radio, cassette player | đài, máy nghe băng |\n| black-and-white TV | tivi đen trắng |\n| washing machine | máy giặt |\n| dial-up internet | internet quay số |\n| cell phone, charger | điện thoại di động, cục sạc |\n\n> [!EXAMPLE] Ví dụ 1: Hỏi ông về nhà ngày xưa\n> **Linh:** Grandpa, **were** there any TVs in your village when you were young?\n> **Grandpa:** Yes, but there **was** only one! It **was** at Mr. Bay's house, and it **was** black and white.\n> **Linh:** **Was** it expensive?\n> **Grandpa:** Very expensive. There **were** thirty people in front of it every evening.\n> **Linh:** And phones?\n> **Grandpa:** There **weren't** any phones in our houses. Letters **were** our phone!\n> **Phân tích:** thirty people là số nhiều nên dùng were. Câu cuối cho thấy were theo chủ ngữ letters, không theo phone.\n\nĐó là lời đáp cho câu hỏi đầu bài: *There was a radio. There were two bicycles. There wasn't a fridge. There weren't any phones.*\n\n## 3. Nghe năm, ngày và giá tiền\n\n- **Năm trước 2000** chia đôi: 1997 là *nineteen ninety-seven*. **Từ 2000 đến 2009:** *two thousand (and) seven*. **Từ 2010:** *twenty ten* hoặc *two thousand ten*, và *twenty twenty-six*.\n- **Thập niên:** *the 1980s* đọc là *the nineteen eighties*. Nhớ *in the 1980s*, nhưng *in 1985*.\n- **Ngày** đọc bằng số thứ tự: *November 19* là *November nineteenth*.\n- **Giá:** *9.99 dollars* đọc gọn là *nine ninety-nine*. Khi nghe, viết con số ra giấy ngay, đừng cố nhớ trong đầu.\n\n> [!EXAMPLE] Ví dụ 2: Nghe và ghi nhanh\n> *\"My first cell phone was a birthday present in* **2009***. It was* **50** *dollars, and it was really small. There were only* **three** *games on it! My phone today was* **350** *dollars, but I still miss that little phone.\"*\n> **Ghi chú tốt:** *2009: first phone, 50. Now: 350.*\n> **Bẫy nghe:** fifty (50) và fifteen (15) rất giống nhau. Fifteen nhấn ở cuối, fifty nhấn ở đầu. Câu hỏi hay đặt cả hai số vào lựa chọn.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i02_past",
      "moduleId": "enb_m02",
      "itemType": "ARTICLE",
      "title": "Bài 8.2: Kể tiểu sử một người bằng thì quá khứ đơn thế nào?",
      "summary": "Động từ có quy tắc và bất quy tắc, phủ định với didn't, các mốc cuộc đời và thời gian quá khứ.",
      "externalUrl": "https://www.youtube.com/watch?v=PgsG98vByiw",
      "contentText": "> Câu hỏi của bài: **\"She didn't went to college\": câu này đánh dấu quá khứ hai lần. Chỉ được đánh dấu một lần, vậy đánh dấu ở đâu?**\n\nHọc xong bài này, bạn kể được các mốc cuộc đời một người, đọc đúng đuôi -ed và nói đúng việc đã không xảy ra *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 8B và 8C, trang 68 đến 71.*\n\n## 1. Một dạng cho mọi chủ ngữ\n\nTin vui: ở quá khứ đơn, động từ **không đổi theo chủ ngữ**. *I worked, she worked, they worked.* Không có -s cho *he, she, it*.\n\n| Cách thêm -ed | Ví dụ |\n| :--- | :--- |\n| Đa số: thêm -ed | work → work**ed**, play → play**ed** |\n| Tận cùng e: thêm -d | live → live**d**, move → move**d** |\n| Phụ âm + y: đổi thành -ied | study → stud**ied**, marry → marr**ied** |\n| Một nguyên âm + một phụ âm: nhân đôi | stop → sto**pped**, plan → pla**nned** |\n\n**Động từ bất quy tắc** phải học thuộc. Học theo **nhóm giống nhau** nhanh hơn học theo bảng chữ cái:\n\n- **Không đổi:** cut, put, cost, let (*It cost 50 dollars.*)\n- **-ought / -aught:** buy → bought, think → thought, bring → brought, teach → taught, catch → caught\n- **i → a / o:** begin → began, drink → drank, give → gave, drive → drove, write → wrote\n- **-ew:** grow → grew, know → knew, fly → flew\n- **Dùng nhiều nhất:** go → went, have → had, do → did, make → made, get → got, take → took, see → saw, come → came, leave → left, meet → met, say → said\n\n## 2. Phủ định: chỉ một dấu quá khứ\n\nPhủ định dùng **didn't + động từ gốc** cho mọi chủ ngữ. *Did* đã mang quá khứ rồi nên động từ quay về dạng gốc: *She didn't* **go** *to college.* Đây là câu trả lời cho câu hỏi đầu bài: dấu quá khứ nằm ở **didn't**, không nằm ở động từ. Riêng *be* không dùng didn't: *I* **wasn't** *tired*, không phải *I didn't be tired*.\n\n> [!EXAMPLE] Ví dụ 1: Câu chuyện của bà Sáu\n> *\"Mrs. Sau* **was born** *in Ben Tre in 1950. She* **grew up** *on a farm and* **went** *to a small school near the river. She* **didn't finish** *high school because her family* **needed** *her at home. In 1970, she* **got married** *and* **moved** *to the city. She and her husband* **opened** *a noodle shop there and* **had** *three children. They* **worked** *hard and* **didn't take** *many vacations. She* **retired** *in 2012, and now her daughter runs the shop.\"*\n> **Có quy tắc:** needed, moved, opened, worked, retired\n> **Bất quy tắc:** was, grew, went, got, had\n> **Để ý:** didn't finish, didn't take dùng động từ gốc. Câu cuối quay về hiện tại (runs) vì nói chuyện bây giờ. Nhân vật là hư cấu.\n\n**Các mốc cuộc đời:** be born, grow up, go to school, graduate from college, get a job, fall in love, get married, buy a house, have a baby, retire. Hãy dùng chúng làm dàn ý khi kể về một người.\n\n## 3. Ba cách đọc đuôi -ed\n\n| Âm | Khi nào | Ví dụ |\n| :---: | :--- | :--- |\n| **/ɪd/** | động từ tận cùng bằng âm t hoặc d, thêm một âm tiết | wan**ted**, nee**ded**, star**ted** |\n| **/t/** | sau âm không rung: p, k, f, s, sh, ch | work**ed**, stopp**ed**, watch**ed** |\n| **/d/** | các âm còn lại | play**ed**, liv**ed**, open**ed** |\n\nLỗi lớn nhất không phải lẫn /t/ với /d/ mà là **bỏ hẳn đuôi** hoặc đọc *work-ed* thành hai âm tiết. *Worked* chỉ có **một** âm tiết. Video ngắn của British Council ở cuối trang giúp bạn luyện phần này.\n\n## 4. Từ chỉ thời gian quá khứ\n\n- **yesterday**, *yesterday morning* (không nói *last morning*)\n- **last** *night, last week, last summer* (không thêm in hay on phía trước)\n- *two days* **ago***, ten years* **ago** (ago đứng sau khoảng thời gian)\n- **in** *1997,* **in** *the 1980s,* **on** *May 1,* **when** *I was a child*\n\n> [!EXAMPLE] Ví dụ 2: Sửa năm lỗi trong một tiểu sử ngắn\n> **Bản nháp:** *My father born in 1975. He studyed in Hue. He didn't went to college. He meeted my mother before 25 years. They was very happy.*\n> **Bản sửa:** *My father* **was born** *in 1975. He* **studied** *in Hue. He didn't* **go** *to college. He* **met** *my mother 25 years* **ago***. They* **were** *very happy.*\n> **Vì sao:** thiếu was; phụ âm + y đổi thành -ied; sau didn't là động từ gốc; meet là bất quy tắc và \"cách đây 25 năm\" dùng ago; they đi với were.\n\n> [!TIP] Góc nhìn Việt Nam\n> Việt Nam kết nối internet toàn cầu vào **ngày 19/11/1997**. Theo Hiệp hội Internet Việt Nam, năm 2007 cả nước có khoảng **20 triệu** người dùng, và đến cuối năm 2022 là **72,1 triệu**. Hãy tập kể bằng quá khứ đơn: *Vietnam* **connected** *to the internet on November 19, 1997. In 2007, there* **were** *about 20 million users. My parents* **didn't have** *smartphones then.*\n> Nguồn: [VietNamNet, ngày 8/12/2022 (tiếng Anh)](https://vietnamnet.vn/en/vietnam-changes-rapidly-after-25-years-of-internet-connection-2088999.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i02_story",
      "moduleId": "enb_m02",
      "itemType": "ARTICLE",
      "title": "Bài 8.3: Kể một chuyện đã xảy ra với mình sao cho người nghe muốn nghe tiếp?",
      "summary": "Lên dàn ý, từ nối theo trình tự, viết câu chuyện 80 đến 100 từ và phản ứng khi nghe chuyện.",
      "externalUrl": "https://www.youtube.com/watch?v=6650M83AZq8",
      "contentText": "> Câu hỏi của bài: **hai người cùng kể chuyện bị lạc đường. Một người làm cả lớp cười, người kia làm mọi người buồn ngủ. Khác nhau ở đâu?**\n\nHọc xong bài này, bạn lên dàn ý, sắp xếp sự việc bằng từ nối, viết một câu chuyện ngắn và biết đáp lại khi nghe người khác kể *(CLO1, CLO4)*.\n\n*Dùng cùng giáo trình, bài 8D, trang 72 và 73.*\n\n## 1. Lên dàn ý bằng năm câu hỏi\n\nĐừng viết ngay. Hãy ghi **từ khóa**, không ghi câu đầy đủ:\n\n| Câu hỏi | Ghi chú mẫu |\n| :--- | :--- |\n| When and where? | last Tet, Da Lat, very cold |\n| Who? | me + cousin Phuc |\n| What happened first? | rented a motorbike, no map |\n| What was the problem? | phone died, got lost, rain |\n| How did it end? | an old man helped, hot soy milk, funny now |\n\nBa cột mốc giữ người nghe là **bối cảnh, rắc rối, kết thúc**. Đó là lời đáp cho câu hỏi đầu bài: người kể hay luôn có một **rắc rối cụ thể** và nói mình **cảm thấy** thế nào. Người kể dở chỉ liệt kê giờ giấc.\n\n## 2. Từ nối theo trình tự\n\n| Vị trí | Từ nối | Ví dụ |\n| :--- | :--- | :--- |\n| Mở đầu | First, / At first, | **First**, we rented a motorbike. |\n| Tiếp theo | Then / Next, / After that, | **After that**, it started to rain. |\n| Bất ngờ | Suddenly, | **Suddenly**, my phone died. |\n| Khoảng thời gian | An hour later, | **An hour later**, we were still lost. |\n| Kết | Finally, / In the end, | **In the end**, an old man helped us. |\n\n- **First** là việc thứ nhất. **At first** là \"lúc đầu thì… nhưng sau đó khác\": *At first, I was scared, but then I laughed.*\n- **Then không có dấu phẩy**, còn *After that, Finally, Suddenly* thường có dấu phẩy khi đứng đầu câu.\n- **After + việc** cần câu đầy đủ hoặc danh từ: *After dinner, we went home.* Không viết *After, we went home*; hãy viết *After that*.\n\n> [!EXAMPLE] Ví dụ 1: Bài mẫu 90 từ\n> \"**Last Tet***, my cousin Phuc and I went to Da Lat.* **First***, we rented a motorbike because we wanted to see a waterfall.* **Then** *I looked at my phone, and it was dead! We didn't have a map.* **After that***, it started to rain, and we were cold and hungry.* **An hour later***, we saw a small house. An old man opened the door, gave us hot soy milk and drew a map for us.* **In the end***, we didn't see the waterfall, but we made a new friend. I always bring a charger now!\"*\n> **Phân tích:** rắc rối cụ thể (hết pin, không bản đồ, mưa), cảm xúc (cold, hungry) và một câu kết rút ra bài học. Mọi động từ kể chuyện ở quá khứ, chỉ câu cuối ở hiện tại.\n\n## 3. Nghe chuyện và đáp lại\n\nKể chuyện là việc của hai người. Người nghe tốt đáp lại ngắn và hỏi thêm một câu:\n\n- **Chuyện vui:** *Really? That's great! / Wow, how exciting!*\n- **Chuyện buồn:** *Oh no! / I'm sorry to hear that. / That's too bad.*\n- **Muốn nghe tiếp:** *What happened next? / What did you do? / How did you feel?*\n\n> [!EXAMPLE] Ví dụ 2: Cuối tuần của Hanh\n> **Hanh:** You won't believe my weekend!\n> **Ben:** Why? **What happened?**\n> **Hanh:** Well, on Saturday I took the bus to my friend's wedding. I fell asleep and woke up in another city!\n> **Ben:** **Oh no! What did you do?**\n> **Hanh:** First, I called my friend. Then I took a taxi. I arrived two hours late, but they saved some cake for me.\n> **Ben:** **That's so nice!** Was it a good cake?\n> **Hanh:** It was the best part of my day!\n> **Chú ý:** Ben chỉ nói bốn câu ngắn nhưng câu nào cũng giúp Hanh kể tiếp. Câu hỏi thì quá khứ sẽ học kỹ ở Unit 9.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Hai dấu quá khứ:** *didn't went, didn't worked* sai. Sau didn't luôn là động từ gốc.\n> **Lẫn was và were với động từ thường:** *I was go home* sai, phải là *I went home*.\n> **Quên quá khứ khi có ago, yesterday, last:** thấy ba từ này trong đề là gần như chắc chắn cần quá khứ đơn.\n> **Viết in last week:** bỏ in, chỉ viết *last week*.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Điền *was, wasn't, were, weren't*: *There ...... any smartphones in 1980. My parents ...... at home last night, but I ...... (I was at work). The film ...... great!*\n2. Viết quá khứ của: *buy, study, go, stop, think, live, write*\n3. Xếp /t/, /d/, /ɪd/: *watched, wanted, played, helped, needed, moved*\n4. Viết câu chuyện 80 đến 100 từ về một lần gặp rắc rối, có ít nhất bốn từ nối. Đây có thể là một bài trong hồ sơ bốn kỹ năng (Bài tập 1).\n\n*Đáp án: (1) weren't, were, wasn't, was. (2) bought, studied, went, stopped, thought, lived, wrote. (3) /t/: watched, helped; /d/: played, moved; /ɪd/: wanted, needed. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Past simple](https://learnenglish.britishcouncil.org/free-resources/grammar/english-grammar-reference/past-simple).\n- [British Council LearnEnglish: Irregular verbs](https://learnenglish.britishcouncil.org/free-resources/grammar/english-grammar-reference/irregular-verbs).\n- [British Council, YouTube: How to pronounce past tense endings](https://www.youtube.com/watch?v=xiGU2pRVvos).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i02_fc",
      "moduleId": "enb_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 8: In the past (10 thẻ)",
      "summary": "Was, were, động từ quá khứ, mốc cuộc đời và từ nối khi kể chuyện.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enb_fc02_1",
            "front": "Quá khứ của am, is, are",
            "back": "am, is → was; are → were"
          },
          {
            "id": "enb_fc02_2",
            "front": "Nói bạn sinh năm 2007",
            "back": "I was born in 2007."
          },
          {
            "id": "enb_fc02_3",
            "front": "Quá khứ của: go, buy, think, have, meet",
            "back": "went, bought, thought, had, met"
          },
          {
            "id": "enb_fc02_4",
            "front": "Quá khứ của: study, stop, live, play",
            "back": "studied, stopped, lived, played"
          },
          {
            "id": "enb_fc02_5",
            "front": "Phủ định của: She went home.",
            "back": "She didn't go home."
          },
          {
            "id": "enb_fc02_6",
            "front": "Đuôi -ed đọc là /ɪd/ khi nào?",
            "back": "Sau âm t hoặc d: wanted, needed"
          },
          {
            "id": "enb_fc02_7",
            "front": "\"Cách đây ba năm\" bằng tiếng Anh",
            "back": "three years ago"
          },
          {
            "id": "enb_fc02_8",
            "front": "Đọc năm: 1997, 2007, 2026",
            "back": "nineteen ninety-seven, two thousand (and) seven, twenty twenty-six"
          },
          {
            "id": "enb_fc02_9",
            "front": "Năm từ nối để kể chuyện",
            "back": "First, Then, After that, Suddenly, In the end"
          },
          {
            "id": "enb_fc02_10",
            "front": "Đáp lại khi nghe tin buồn",
            "back": "Oh no! I'm sorry to hear that."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i02_quiz",
      "moduleId": "enb_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 8: In the past (10 câu • 12 phút)",
      "summary": "Kiểm tra was, were, quá khứ đơn, thời gian quá khứ, từ nối và đọc hiểu.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enb_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: There ...... only two TVs in our village in 1985.",
            "options": [
              {
                "id": "a",
                "text": "were"
              },
              {
                "id": "b",
                "text": "was"
              },
              {
                "id": "c",
                "text": "are"
              },
              {
                "id": "d",
                "text": "be"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Two TVs là số nhiều và 1985 là quá khứ, nên dùng there were.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "enb_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Quá khứ của \"teach\" là gì?",
            "options": [
              {
                "id": "a",
                "text": "teached"
              },
              {
                "id": "b",
                "text": "taught"
              },
              {
                "id": "c",
                "text": "teach"
              },
              {
                "id": "d",
                "text": "tought"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Teach là động từ bất quy tắc: taught, cùng nhóm với catch, caught.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "enb_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I visited my grandparents three days .......",
            "options": [
              {
                "id": "a",
                "text": "last"
              },
              {
                "id": "b",
                "text": "before"
              },
              {
                "id": "c",
                "text": "ago"
              },
              {
                "id": "d",
                "text": "yesterday"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ago đứng sau khoảng thời gian: three days ago.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "enb_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "He didn't went to work yesterday."
              },
              {
                "id": "b",
                "text": "He not went to work yesterday."
              },
              {
                "id": "c",
                "text": "He wasn't go to work yesterday."
              },
              {
                "id": "d",
                "text": "He didn't go to work yesterday."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Sau didn't là động từ gốc go, vì didn't đã mang nghĩa quá khứ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "enb_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Đuôi -ed của từ nào đọc là một âm tiết riêng /ɪd/?",
            "options": [
              {
                "id": "a",
                "text": "watched"
              },
              {
                "id": "b",
                "text": "started"
              },
              {
                "id": "c",
                "text": "opened"
              },
              {
                "id": "d",
                "text": "helped"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Start tận cùng bằng âm t nên started có hai âm tiết. Ba từ kia đọc /t/ hoặc /d/.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "enb_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: ...... , I was nervous, but after ten minutes I felt fine.",
            "options": [
              {
                "id": "a",
                "text": "At first"
              },
              {
                "id": "b",
                "text": "Finally"
              },
              {
                "id": "c",
                "text": "Suddenly"
              },
              {
                "id": "d",
                "text": "After"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "At first nói về lúc đầu và báo hiệu sau đó có thay đổi (but after ten minutes).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "enb_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: I lost my wallet on the bus yesterday. B: ......",
            "options": [
              {
                "id": "a",
                "text": "That's great! Congratulations!"
              },
              {
                "id": "b",
                "text": "Yes, I do."
              },
              {
                "id": "c",
                "text": "It was at two o'clock."
              },
              {
                "id": "d",
                "text": "Oh no! What did you do?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tin buồn cần lời chia sẻ, và câu hỏi thêm cho thấy bạn quan tâm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "enb_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nghe \"nineteen eighty-five\". Đó là năm nào?",
            "options": [
              {
                "id": "a",
                "text": "1958"
              },
              {
                "id": "b",
                "text": "1995"
              },
              {
                "id": "c",
                "text": "1985"
              },
              {
                "id": "d",
                "text": "1980"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nineteen là 19, eighty-five là 85.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "enb_q02_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Minh graduated in 2015 and got a job in a bank. He didn't enjoy it. Two years later, he left the bank and opened a bakery.\" Khi nào Minh mở tiệm bánh?",
            "options": [
              {
                "id": "a",
                "text": "in 2017"
              },
              {
                "id": "b",
                "text": "in 2013"
              },
              {
                "id": "c",
                "text": "in 2015"
              },
              {
                "id": "d",
                "text": "in 2016"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Two years later tính từ 2015, vậy là 2017.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 8"
          },
          {
            "id": "enb_q02_10",
            "type": "SINGLE_CHOICE",
            "content": "Sắp xếp để thành câu chuyện hợp lý: (1) In the end, we found her in the garden. (2) Last night, our cat didn't come home. (3) First, we looked in every room.",
            "options": [
              {
                "id": "a",
                "text": "1, 2, 3"
              },
              {
                "id": "b",
                "text": "2, 3, 1"
              },
              {
                "id": "c",
                "text": "3, 2, 1"
              },
              {
                "id": "d",
                "text": "2, 1, 3"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bối cảnh và rắc rối đến trước (2), rồi việc đầu tiên (3), cuối cùng là kết thúc với In the end (1).",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 8"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i03_pastq",
      "moduleId": "enb_m03",
      "itemType": "ARTICLE",
      "title": "Bài 9.1: Hỏi về quá khứ thế nào cho người ta kể?",
      "summary": "Câu hỏi quá khứ đơn, môn học và chuyện đi học, ngữ điệu câu hỏi.",
      "externalUrl": "https://www.youtube.com/watch?v=MsVW43Mc3AY",
      "contentText": "> Câu hỏi của bài: **\"Who called you?\" và \"Who did you call?\" khác nhau ở điểm nào? Vì sao một câu có did, câu kia không?**\n\nHọc xong bài này, bạn hỏi và trả lời được về những năm đi học, chọn đúng was, were hay did, và lên xuống giọng đúng chỗ *(CLO1, CLO2)*.\n\n*Dùng cùng giáo trình, bài 9A, trang 76 và 77.*\n\n## 1. Hai loại câu hỏi\n\n| | Với be | Với động từ khác |\n| :--- | :--- | :--- |\n| Câu hỏi yes/no | **Were** you good at math? | **Did** you **like** math? |\n| Trả lời ngắn | Yes, I **was**. / No, I **wasn't**. | Yes, I **did**. / No, I **didn't**. |\n| Có từ để hỏi | Where **was** your school? | Where **did** you **go** to school? |\n\n- **Thứ tự cần nhớ:** từ để hỏi + did + chủ ngữ + động từ gốc. *What* **did** *you* **study**?\n- **Did đã mang quá khứ:** nói *Did you go?*, không nói *Did you went?* Đây là quy tắc giống didn't ở Unit 8.\n- **Khi who hoặc what là chủ ngữ**, không cần did: *Who* **taught** *you English? What* **happened**?\n\nĐó là lời đáp cho câu hỏi đầu bài. *Who called you?* hỏi **người gọi**, who là chủ ngữ. *Who did you call?* hỏi **người được gọi**, chủ ngữ là you nên cần did.\n\n## 2. Từ vựng về trường học\n\n| Nhóm | Từ |\n| :--- | :--- |\n| Môn học | math, science, biology, chemistry, physics, history, geography, literature, art, music, P.E. (physical education), computer science |\n| Nơi học | elementary school, middle school, high school, college, university |\n| Việc ở trường | take a test, pass / fail a test, get good grades, do homework, wear a uniform, take a course, graduate |\n\n- **good at** *+ môn hoặc V-ing:* I was **good at** history. I wasn't **good at** draw**ing**.\n- **pass a test là đậu**, *take a test* chỉ là dự thi. *I took the test but I didn't pass it.*\n- **college và university:** ở Mỹ, người ta hay nói *go to college* cho cả bậc đại học. Ở Anh, *college* thường là trường khác với đại học.\n\n> [!EXAMPLE] Ví dụ 1: Hai người đồng nghiệp nói chuyện trường xưa\n> **Ngoc:** Where **did** you **go** to high school, Daniel?\n> **Daniel:** In Toronto. It **was** a big school, with about 2,000 students.\n> **Ngoc:** Wow! **Did** you **wear** a uniform?\n> **Daniel:** No, we **didn't**. **Did** you?\n> **Ngoc:** Yes, I **did**. A white ao dai on Mondays. **Were** you a good student?\n> **Daniel:** Not really! I **was** good at music, but I **failed** two chemistry tests. **Who** was your favorite teacher?\n> **Ngoc:** Mrs. Ha. She **taught** literature, and she never **got** angry.\n> **Phân tích:** câu hỏi có động từ thường dùng did, câu hỏi về tính chất dùng was hoặc were. \"Did you?\" ở cuối là cách hỏi ngược lại rất tự nhiên.\n\n## 3. Lên giọng hay xuống giọng?\n\nCâu hỏi **yes/no** thường **lên giọng** ở cuối: *Did you like school?* ↗. Câu hỏi có **từ để hỏi** thường **xuống giọng**: *What did you study?* ↘. Người Việt hay giữ giọng đều vì tiếng Việt dùng thanh điệu cho từng từ. Hãy tập với một câu, nói quá lên một chút, rồi ghi âm nghe lại.\n\n> [!EXAMPLE] Ví dụ 2: Từ câu trả lời đặt lại câu hỏi\n> *I studied* **in Can Tho**. → *Where did you study?*\n> *I started* **in 2020**. → *When did you start?*\n> *My uncle* **paid for my course**. → *Who paid for your course?*\n> *The exam was* **difficult**. → *How was the exam?*\n> *No, I* **didn't like** *P.E.* → *Did you like P.E.?*\n> **Cách làm:** phần in đậm là thứ cần hỏi. Nếu phần đó là chủ ngữ (My uncle) thì không dùng did.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i03_goal",
      "moduleId": "enb_m03",
      "itemType": "ARTICLE",
      "title": "Bài 9.2: Nói về ước muốn, kế hoạch và lý do thế nào?",
      "summary": "Động từ đi với to, 'd like và like, because và so, đoán nghĩa từ mới khi đọc.",
      "externalUrl": "https://www.youtube.com/watch?v=Vh4qLuLhVWI",
      "contentText": "> Câu hỏi của bài: **\"I like learn English\", \"I like learning English\", \"I'd like to learn English\": câu nào sai, và hai câu còn lại khác nghĩa thế nào?**\n\nHọc xong bài này, bạn nói được mục tiêu và lý do bằng câu đầy đủ, đọc được bài về học tập suốt đời dù gặp từ mới *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 9B và 9C, trang 78 đến 81.*\n\n## 1. Động từ + to + động từ gốc\n\nMột số động từ kéo theo **to + động từ gốc**, nhất là động từ nói về tương lai: muốn, hy vọng, quyết định, lên kế hoạch.\n\n| Động từ | Ví dụ |\n| :--- | :--- |\n| want | I **want to change** my job. |\n| would like ('d like) | She**'d like to learn** Korean. |\n| need | You **need to sleep** more. |\n| hope | We **hope to see** you soon. |\n| plan | They **plan to open** a store. |\n| decide | He **decided to save** money. |\n| learn | I**'m learning to drive**. |\n| try | **Try to drink** more water. |\n\n- **Phủ định của mục tiêu:** đặt not trước to: *I decided* **not to buy** *a new phone.*\n- **To chỉ mục đích:** *I'm saving money* **to buy** *a laptop.* Không nói *for buy*.\n- **Sau can, should** thì không có to: *I can swim*, không nói *I can to swim*.\n\n## 2. Like và 'd like\n\n| Câu | Nghĩa |\n| :--- | :--- |\n| I **like** learn**ing** English. | sở thích, đúng ở mọi lúc |\n| I**'d like to** learn English. | mong muốn, chưa bắt đầu hoặc muốn học thêm |\n\nĐó là lời đáp cho câu hỏi đầu bài: *I like learn English* sai vì sau like không có động từ gốc đứng một mình. Khi nghe, chữ *'d* rất nhẹ nên hãy dựa vào ngữ cảnh: nếu người nói đang bàn kế hoạch thì nhiều khả năng đó là *'d like to*. Câu hỏi cũng khác: *Do you like…?* và *Would you like…?*\n\n> [!EXAMPLE] Ví dụ 1: Mục tiêu năm mới của ba người\n> \"**I want to get in shape***, so I plan to walk to work twice a week.\" (Tam)*\n> \"**I'd like to learn to cook** *because eating out is expensive.\" (Jess)*\n> \"**I decided to save money** *last January. I didn't do it! This year I need to try again.\" (Huy)*\n> **Vì sao mục tiêu của Tam tốt nhất:** có việc cụ thể (đi bộ đi làm) và con số (hai lần một tuần), nên cuối tháng biết ngay mình làm được chưa.\n\n**Từ vựng cho mục tiêu:** *get in shape* (có vóc dáng khỏe), *lose weight* (giảm cân), *save money* (tiết kiệm), *get a new job* (tìm việc mới), *learn a new skill* (học kỹ năng mới), *make new friends* (kết bạn mới), *get organized* (sắp xếp gọn gàng).\n\n## 3. Because và so\n\n- **Because + lý do:** *I took a course* **because** *I needed a better job.*\n- **So + kết quả**, thường có dấu phẩy phía trước: *I needed a better job,* **so** *I took a course.*\n- **Chỉ dùng một từ nối.** Tiếng Việt nói \"Vì… nên…\", tiếng Anh thì không: bỏ *because* hoặc bỏ *so*.\n\n## 4. Gặp từ mới khi đọc\n\nBa câu hỏi giúp bạn đoán mà không cần tra ngay: Từ này là **loại từ gì** (động từ, danh từ, tính từ)? **Câu trước và sau** có giải thích hoặc cho ví dụ không? Trong từ có **phần quen thuộc** không (*un-, -er, -less*)?\n\n> [!EXAMPLE] Ví dụ 2: Đọc: không bao giờ quá muộn\n> *\"Mr. Loc is 68. He was a bus driver for forty years, and he left school when he was 14. Last year, he* **enrolled** *in an evening class because he wanted to read stories to his grandson in English. At first, he was very nervous: all his* **classmates** *were under 25! But they were kind and helped him with his phone, so he helped them with cooking. In June he passed his first test. 'My* **handwriting** *is terrible,' he laughs, 'but my grandson is proud of me.'\"*\n> **enrolled:** động từ quá khứ, đi với \"in an evening class\" → đăng ký vào học.\n> **classmates:** class + mates → bạn cùng lớp.\n> **handwriting:** hand + writing → chữ viết tay.\n> **Hỏi đáp:** *Why did he take the class?* **Because** *he wanted to read to his grandson in English.*\n\n> [!TIP] Góc nhìn Việt Nam\n> Tiếng Anh sẽ gắn với đường học của bạn và của em bạn. Quyết định **2371/QĐ-TTg ngày 27/10/2025** phê duyệt đề án đưa tiếng Anh thành ngôn ngữ thứ hai trong trường học giai đoạn 2025–2035, tầm nhìn đến 2045. Một mục tiêu của giai đoạn 2025–2030 là 100% trường phổ thông dạy tiếng Anh bắt buộc từ lớp 1. Hãy viết ba câu: *I started to learn English when I was… My little brother/sister started in grade… I'd like to… because…*\n> Nguồn: [Quyết định 2371/QĐ-TTg](https://thuvienphapluat.vn/van-ban/Giao-duc/Decision-2371-QD-TTg-2025-Making-english-the-second-language-in-schools-during-2025-2035-project-682518.aspx)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i03_help",
      "moduleId": "enb_m03",
      "itemType": "ARTICLE",
      "title": "Bài 9.3: Khi bạn mình gặp chuyện, nói gì cho đúng?",
      "summary": "Nói mình đang gặp vấn đề, tỏ ra cảm thông, đưa gợi ý và đáp lại gợi ý.",
      "externalUrl": "https://www.youtube.com/watch?v=z6zNc7I0bi4",
      "contentText": "> Câu hỏi của bài: **bạn thân nói: \"I failed my driving test.\" Bạn đáp ngay: \"You should practice more.\" Lời khuyên đúng, vậy sao bạn ấy vẫn buồn?**\n\nHọc xong bài này, bạn mô tả được một vấn đề, cảm thông trước khi khuyên, và đưa hoặc nhận gợi ý bằng ba bốn cách khác nhau *(CLO2, CLO3, CLO4)*.\n\n*Dùng cùng giáo trình, bài 9D, trang 82 và 83.*\n\n## 1. Hỏi và nói về vấn đề\n\n- **Hỏi:** *What's wrong? / What's the matter? / Are you OK?*\n- **Nói vấn đề:** *I have a problem with my laptop. / I can't find my passport. / My phone doesn't work. / I'm worried about the exam.*\n- **Chuyện vừa xảy ra** dùng quá khứ đơn: *I lost my keys. I missed the bus. I failed my test.*\n\nChú ý: *What's wrong?* và *What's the matter?* hỏi **with** một thứ: *What's wrong* **with** *your phone?* Đừng nói *What's the problem of you?* vì nghe như trách móc.\n\n## 2. Ba bước: cảm thông, gợi ý, đáp lại\n\n| Bước | Câu dùng được |\n| :--- | :--- |\n| **1. Cảm thông** | I'm sorry to hear that. / Oh no! / That's too bad. / How annoying! / Poor you! |\n| **2. Gợi ý** | **Why don't you** call the store? / **How about** ask**ing** your teacher? / **You could** try again. / **You should** see a doctor. / **Let's** look for it together. |\n| **3. Đồng ý** | That's a great idea. / Good idea, thanks. / I'll try that. |\n| **3. Từ chối khéo** | I'm not sure about that. / Maybe, but it's expensive. / Thanks, but I already tried that. |\n\n- **How about + V-ing** hoặc danh từ: *How about* **taking** *a break? How about a coffee?*\n- **Why don't you + động từ gốc:** đây là lời gợi ý, không phải câu hỏi lý do.\n- **You could nhẹ hơn you should.** Với người lớn tuổi, khách hàng hoặc sếp, hãy dùng *Maybe you could…*\n\nĐó là lời đáp cho câu hỏi đầu bài: thiếu **bước 1**. Người đang buồn muốn được nghe thấy trước đã. *Oh no, I'm sorry to hear that. What happened?* rồi vài câu sau mới đến lời khuyên.\n\n> [!EXAMPLE] Ví dụ 1: Laptop hỏng trước hạn nộp bài\n> **Mai:** Hey, Owen. **What's wrong?** You look worried.\n> **Owen:** My laptop **doesn't work**, and my report is due tomorrow!\n> **Mai:** **Oh no! How annoying.** Did you save the report online?\n> **Owen:** Yes, luckily.\n> **Mai:** Good! **Why don't you** use a computer in the library?\n> **Owen:** **I'm not sure about that.** It closes at five.\n> **Mai:** OK, **how about borrowing** my laptop tonight? I don't need it.\n> **Owen:** Really? **That's a great idea.** Thank you so much!\n> **Phân tích:** Mai cảm thông, hỏi thêm một câu, rồi mới gợi ý. Khi gợi ý đầu không hợp, Mai đưa gợi ý khác chứ không bảo vệ ý của mình.\n\n## 3. Giọng nói cảm thông\n\nCùng câu *I'm sorry to hear that*, nói nhanh và đều nghe như máy trả lời tự động. Hãy **nói chậm hơn, hạ giọng, nhấn vào sorry**. Khi nghe tin vui thì ngược lại: giọng cao và nhanh hơn, *That's* **great**!\n\n> [!EXAMPLE] Ví dụ 2: Tin nhắn cho bạn cùng nhóm\n> **Chưa ổn:** *\"You are late with your part. You should do it now.\"*\n> **Tốt hơn:** *\"Hi Son, are you OK? I didn't see your slides yesterday.* **If you're busy, maybe we could share** *the work.* **How about meeting** *for 20 minutes tonight?\"*\n> **Vì sao:** bản sau hỏi thăm trước, nói sự việc mà không buộc tội, rồi đưa một gợi ý cụ thể có thời gian. Bạn sẽ cần đúng kiểu câu này trong dự án nhóm.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Hai dấu quá khứ trong câu hỏi:** *Did you went?* sai, phải là *Did you go?*\n> **Trả lời did bằng was:** *Did you like it? Yes, I was* sai, phải là *Yes, I did*.\n> **Because và so trong cùng một câu:** chỉ giữ một từ.\n> **How about + động từ gốc:** *How about go* sai, phải là *How about* **going**.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Đặt câu hỏi cho phần trong ngoặc: *She studied (in Hue). The test was (easy). They left (at six). (Mr. Tan) taught us.*\n2. Nối hai câu bằng *because* rồi bằng *so*: *I was tired. I went to bed early.*\n3. Chọn dạng đúng: *I'd like (visit / to visit) Japan. We enjoy (to cook / cooking). He decided (not to go / to not went).*\n4. Hỏi một người lớn trong nhà năm câu về thời đi học của họ, rồi viết lại câu trả lời bằng năm câu tiếng Anh.\n\n*Đáp án: (1) Where did she study? How was the test? When / What time did they leave? Who taught you? (2) I went to bed early because I was tired. / I was tired, so I went to bed early. (3) to visit, cooking, not to go. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Question forms](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/question-forms).\n- [British Council LearnEnglish: Verbs followed by the -ing form or the infinitive](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/verbs-followed-ing-or-infinitive).\n- [British Council LearnEnglish: The infinitive of purpose](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/infinitive-purpose).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i03_fc",
      "moduleId": "enb_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 9: Education (10 thẻ)",
      "summary": "Câu hỏi quá khứ, mục tiêu, lý do và lời gợi ý.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enb_fc03_1",
            "front": "Đặt câu hỏi: You liked school.",
            "back": "Did you like school?"
          },
          {
            "id": "enb_fc03_2",
            "front": "Hỏi ai đã dạy bạn tiếng Anh",
            "back": "Who taught you English?"
          },
          {
            "id": "enb_fc03_3",
            "front": "Take a test và pass a test khác nhau thế nào?",
            "back": "take: dự thi. pass: thi đậu"
          },
          {
            "id": "enb_fc03_4",
            "front": "Năm động từ đi với to + động từ gốc",
            "back": "want, hope, plan, decide, need"
          },
          {
            "id": "enb_fc03_5",
            "front": "I like cooking và I'd like to cook khác nhau thế nào?",
            "back": "Sở thích nói chung; mong muốn lúc này hoặc sắp tới"
          },
          {
            "id": "enb_fc03_6",
            "front": "Nối bằng so: It rained. We stayed home.",
            "back": "It rained, so we stayed home."
          },
          {
            "id": "enb_fc03_7",
            "front": "Câu hỏi yes/no lên hay xuống giọng ở cuối?",
            "back": "Thường lên giọng ↗. Câu có từ để hỏi thường xuống ↘"
          },
          {
            "id": "enb_fc03_8",
            "front": "Hỏi bạn đang gặp chuyện gì",
            "back": "What's wrong? / What's the matter?"
          },
          {
            "id": "enb_fc03_9",
            "front": "Hai cách gợi ý gọi cho cửa hàng",
            "back": "Why don't you call the store? / How about calling the store?"
          },
          {
            "id": "enb_fc03_10",
            "front": "Từ chối khéo một gợi ý",
            "back": "I'm not sure about that. / Thanks, but I already tried that."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i03_quiz",
      "moduleId": "enb_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 9: Education, education! (10 câu • 12 phút)",
      "summary": "Kiểm tra câu hỏi quá khứ, động từ với to, because và so, đoán từ và đưa gợi ý.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enb_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Where ...... you go to high school?",
            "options": [
              {
                "id": "a",
                "text": "were"
              },
              {
                "id": "b",
                "text": "was"
              },
              {
                "id": "c",
                "text": "did"
              },
              {
                "id": "d",
                "text": "do"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Go là động từ thường và câu nói về quá khứ, nên dùng did.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "enb_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Môn nào học về cây cối, động vật và cơ thể?",
            "options": [
              {
                "id": "a",
                "text": "biology"
              },
              {
                "id": "b",
                "text": "geography"
              },
              {
                "id": "c",
                "text": "literature"
              },
              {
                "id": "d",
                "text": "chemistry"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Biology là sinh học. Geography là địa lý, chemistry là hóa học.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "enb_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: She decided ...... a new language.",
            "options": [
              {
                "id": "a",
                "text": "learn"
              },
              {
                "id": "b",
                "text": "to learn"
              },
              {
                "id": "c",
                "text": "learning"
              },
              {
                "id": "d",
                "text": "learned"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Decide đi với to + động từ gốc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "enb_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "Did they enjoyed the class?"
              },
              {
                "id": "b",
                "text": "Were they enjoy the class?"
              },
              {
                "id": "c",
                "text": "Do they enjoyed the class?"
              },
              {
                "id": "d",
                "text": "Did they enjoy the class?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Did đã mang quá khứ nên enjoy giữ dạng gốc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "enb_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào hỏi về người đã giúp bạn?",
            "options": [
              {
                "id": "a",
                "text": "Who did you help?"
              },
              {
                "id": "b",
                "text": "Did you help anyone?"
              },
              {
                "id": "c",
                "text": "How did you help?"
              },
              {
                "id": "d",
                "text": "Who helped you?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Who là chủ ngữ (người giúp) nên không dùng did. Who did you help? hỏi người được bạn giúp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "enb_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: The course was expensive, ...... I didn't take it.",
            "options": [
              {
                "id": "a",
                "text": "because"
              },
              {
                "id": "b",
                "text": "but"
              },
              {
                "id": "c",
                "text": "so"
              },
              {
                "id": "d",
                "text": "or"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Không học là kết quả của việc đắt tiền, nên dùng so.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "enb_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: I'm worried about my exam. How about studying together? B: ......",
            "options": [
              {
                "id": "a",
                "text": "That's a great idea. Thanks!"
              },
              {
                "id": "b",
                "text": "Yes, I did."
              },
              {
                "id": "c",
                "text": "I'm sorry to hear that."
              },
              {
                "id": "d",
                "text": "It was at nine o'clock."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "How about + V-ing là lời gợi ý, nên câu đáp hợp lý là đồng ý hoặc từ chối khéo.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "enb_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn cùng lớp nói: \"My grandmother is in the hospital.\" Bạn nên đáp gì trước tiên?",
            "options": [
              {
                "id": "a",
                "text": "You should visit her."
              },
              {
                "id": "b",
                "text": "I'm sorry to hear that. Is she OK?"
              },
              {
                "id": "c",
                "text": "Why don't you call a doctor?"
              },
              {
                "id": "d",
                "text": "How exciting!"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Cảm thông và hỏi thăm trước, lời khuyên để sau.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "enb_q03_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"The old library was very noisy, so the city built a new one. Now it's peaceful there, and students can finally concentrate.\" Từ \"peaceful\" gần nghĩa nhất với từ nào?",
            "options": [
              {
                "id": "a",
                "text": "crowded"
              },
              {
                "id": "b",
                "text": "expensive"
              },
              {
                "id": "c",
                "text": "quiet"
              },
              {
                "id": "d",
                "text": "modern"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Câu trước nói thư viện cũ noisy, còn nay sinh viên tập trung được, nên peaceful là yên tĩnh.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 9"
          },
          {
            "id": "enb_q03_10",
            "type": "SINGLE_CHOICE",
            "content": "Mục tiêu nào rõ ràng và dễ kiểm tra nhất?",
            "options": [
              {
                "id": "a",
                "text": "I want to be better at English."
              },
              {
                "id": "b",
                "text": "I'd like to study more this year."
              },
              {
                "id": "c",
                "text": "I hope to speak English like a teacher."
              },
              {
                "id": "d",
                "text": "I plan to learn five new words every day in January."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Câu này có hành động, con số và thời hạn. Ba câu còn lại quá chung.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 9"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i03_midterm",
      "moduleId": "enb_m03",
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
            "id": "enb_qm_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Is there ...... cheese in the fridge?",
            "options": [
              {
                "id": "a",
                "text": "any"
              },
              {
                "id": "b",
                "text": "many"
              },
              {
                "id": "c",
                "text": "a few"
              },
              {
                "id": "d",
                "text": "an"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cheese không đếm được, câu hỏi thông tin dùng any.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enb_qm_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: How ...... cookies did you eat?",
            "options": [
              {
                "id": "a",
                "text": "much"
              },
              {
                "id": "b",
                "text": "many"
              },
              {
                "id": "c",
                "text": "any"
              },
              {
                "id": "d",
                "text": "lot"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Cookies đếm được số nhiều nên dùng many.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enb_qm_3",
            "type": "SINGLE_CHOICE",
            "content": "Quá khứ của \"leave\" là gì?",
            "options": [
              {
                "id": "a",
                "text": "leaved"
              },
              {
                "id": "b",
                "text": "lived"
              },
              {
                "id": "c",
                "text": "left"
              },
              {
                "id": "d",
                "text": "leave"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Leave là động từ bất quy tắc: left. Lived là quá khứ của live.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enb_qm_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "I drink much coffee in the morning."
              },
              {
                "id": "b",
                "text": "I drink many coffee in the morning."
              },
              {
                "id": "c",
                "text": "I drink a few coffee in the morning."
              },
              {
                "id": "d",
                "text": "I drink a lot of coffee in the morning."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Trong câu khẳng định, a lot of tự nhiên nhất và dùng được với danh từ không đếm được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enb_qm_5",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: My grandparents ...... born in 1948.",
            "options": [
              {
                "id": "a",
                "text": "was"
              },
              {
                "id": "b",
                "text": "were"
              },
              {
                "id": "c",
                "text": "are"
              },
              {
                "id": "d",
                "text": "did"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Grandparents là số nhiều và sinh ra dùng was hoặc were born.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enb_qm_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: We ...... TV last night because we ...... tired.",
            "options": [
              {
                "id": "a",
                "text": "didn't watch / were"
              },
              {
                "id": "b",
                "text": "didn't watched / were"
              },
              {
                "id": "c",
                "text": "weren't watch / was"
              },
              {
                "id": "d",
                "text": "don't watch / are"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sau didn't là động từ gốc watch, và we đi với were.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enb_qm_7",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: When did you start your job? B: ......",
            "options": [
              {
                "id": "a",
                "text": "For my uncle."
              },
              {
                "id": "b",
                "text": "In a small office."
              },
              {
                "id": "c",
                "text": "Yes, I started."
              },
              {
                "id": "d",
                "text": "Three months ago."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "When hỏi thời điểm. In a small office trả lời Where.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enb_qm_8",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Who ...... the window?",
            "options": [
              {
                "id": "a",
                "text": "did open"
              },
              {
                "id": "b",
                "text": "did opened"
              },
              {
                "id": "c",
                "text": "opened"
              },
              {
                "id": "d",
                "text": "was open"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Who là chủ ngữ nên không cần did: Who opened the window?",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enb_qm_9",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I hope ...... you again soon.",
            "options": [
              {
                "id": "a",
                "text": "to see"
              },
              {
                "id": "b",
                "text": "see"
              },
              {
                "id": "c",
                "text": "seeing"
              },
              {
                "id": "d",
                "text": "saw"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hope đi với to + động từ gốc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enb_qm_10",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào nói về một sở thích nói chung?",
            "options": [
              {
                "id": "a",
                "text": "I'd like to swim this afternoon."
              },
              {
                "id": "b",
                "text": "I like swimming."
              },
              {
                "id": "c",
                "text": "I want to swim now."
              },
              {
                "id": "d",
                "text": "I'm swimming with Tom."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Like + V-ing nói về sở thích nói chung. 'd like to là mong muốn lúc này.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enb_qm_11",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: Would you like some more rice? B: ......",
            "options": [
              {
                "id": "a",
                "text": "I like rice every day."
              },
              {
                "id": "b",
                "text": "Yes, I would like."
              },
              {
                "id": "c",
                "text": "Yes, please. It's delicious."
              },
              {
                "id": "d",
                "text": "No, I don't like."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lời mời được nhận bằng Yes, please hoặc từ chối bằng No, thank you.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enb_qm_12",
            "type": "SINGLE_CHOICE",
            "content": "Bạn cùng phòng nói: \"I can't find my wallet!\" Lời gợi ý nào đúng ngữ pháp và có ích?",
            "options": [
              {
                "id": "a",
                "text": "How about look in your jacket?"
              },
              {
                "id": "b",
                "text": "Why you don't look in your jacket?"
              },
              {
                "id": "c",
                "text": "Let's to look in your jacket."
              },
              {
                "id": "d",
                "text": "Why don't you look in your jacket?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Why don't you + động từ gốc. How about cần V-ing: How about looking…?",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enb_qm_13",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"I was a shy child. I didn't talk much at school. When I was fifteen, my teacher asked me to join the drama club. I said yes, and it changed my life. Now I'm an actor.\" Điều gì xảy ra trước tiên?",
            "options": [
              {
                "id": "a",
                "text": "The writer became an actor."
              },
              {
                "id": "b",
                "text": "The writer was quiet at school."
              },
              {
                "id": "c",
                "text": "The writer joined the drama club."
              },
              {
                "id": "d",
                "text": "The teacher became an actor."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Người viết ít nói khi còn nhỏ, rồi mới vào câu lạc bộ kịch năm 15 tuổi.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enb_qm_14",
            "type": "SINGLE_CHOICE",
            "content": "Đuôi -ed của nhóm nào đều đọc là /t/?",
            "options": [
              {
                "id": "a",
                "text": "worked, washed, stopped"
              },
              {
                "id": "b",
                "text": "played, washed, wanted"
              },
              {
                "id": "c",
                "text": "needed, wanted, started"
              },
              {
                "id": "d",
                "text": "opened, lived, helped"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Work, wash, stop tận cùng bằng âm không rung nên -ed đọc /t/.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enb_qm_15",
            "type": "SINGLE_CHOICE",
            "content": "Bạn muốn biết món súp có thịt không vì bạn ăn chay. Bạn hỏi thế nào?",
            "options": [
              {
                "id": "a",
                "text": "How much is the soup?"
              },
              {
                "id": "b",
                "text": "I'd like some meat, please."
              },
              {
                "id": "c",
                "text": "Is the meat good here?"
              },
              {
                "id": "d",
                "text": "Excuse me, is there any meat in the soup?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Câu này hỏi đúng thông tin cần biết và dùng any trong câu hỏi.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "enb_qm_16",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào nối hai ý đúng cách?",
            "options": [
              {
                "id": "a",
                "text": "Because it was cold, so we stayed inside."
              },
              {
                "id": "b",
                "text": "It was cold, because we stayed inside."
              },
              {
                "id": "c",
                "text": "It was cold, so we stayed inside."
              },
              {
                "id": "d",
                "text": "So it was cold, we stayed inside."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lạnh là lý do, ở trong nhà là kết quả: dùng so. Không dùng because và so cùng lúc.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          }
        ]
      },
      "estimatedMinutes": 16,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i04_comp",
      "moduleId": "enb_m04",
      "itemType": "ARTICLE",
      "title": "Bài 10.1: So sánh hai nơi để chọn chỗ hẹn thế nào?",
      "summary": "Tính từ tả nơi chốn và so sánh hơn.",
      "externalUrl": "https://www.youtube.com/watch?v=13TLUMw6og0",
      "contentText": "> Câu hỏi của bài: **\"more cheap\", \"cheaper\", \"more cheaper\": chỉ một cách đúng. Quy tắc nào giúp bạn chọn trong hai giây?**\n\nHọc xong bài này, bạn tả được một nơi, so sánh hai nơi bằng than và nói lý do chọn *(CLO1, CLO2)*.\n\n*Dùng cùng giáo trình, bài 10A, trang 84 và 85.*\n\n## 1. Tính từ tả nơi chốn\n\n| Tính từ | Trái nghĩa | Dùng để tả |\n| :--- | :--- | :--- |\n| quiet | noisy | quán, khu phố, thư viện |\n| crowded | empty | chợ, xe buýt, bãi biển |\n| clean | dirty | phòng, đường phố |\n| cheap | expensive | giá cả |\n| comfortable | uncomfortable | ghế, giường, xe |\n| modern | traditional | tòa nhà, quán ăn |\n| interesting | boring | bảo tàng, phim |\n| safe | dangerous | con đường, môn thể thao |\n\nĐừng nhầm *crowded* (đông **người**) với *full of traffic* (đông **xe**). *The street is noisy and full of motorbikes*, nhưng *the market is crowded*.\n\n## 2. Cách tạo so sánh hơn\n\n| Loại tính từ | Quy tắc | Ví dụ |\n| :--- | :--- | :--- |\n| Một âm tiết | + **-er** | cheap → cheap**er**, old → old**er** |\n| Tận cùng e | + **-r** | safe → safe**r**, nice → nice**r** |\n| Một nguyên âm + một phụ âm | nhân đôi phụ âm + -er | big → bi**gger**, hot → ho**tter** |\n| Tận cùng y | y → **-ier** | noisy → nois**ier**, easy → eas**ier** |\n| Hai âm tiết trở lên | **more** + tính từ | **more** crowded, **more** expensive |\n| Bất quy tắc | | good → **better**, bad → **worse**, far → **farther** |\n\n**Quy tắc hai giây:** đếm âm tiết. **Một** thì -er. **Tận cùng y** thì -ier. **Còn lại** thì more. Chỉ dùng **một** cách, nên *more cheaper* luôn sai. Đó là lời đáp cho câu hỏi đầu bài: *cheaper*.\n\n- **Than** đứng trước thứ được so sánh: *The park is quieter* **than** *the mall.* Đừng viết *then* hay *that*.\n- **Nhấn mạnh** bằng *much* hoặc *a lot*: *This coffee shop is* **much** *nicer.* Không dùng *very nicer*.\n- **Sau than** dùng *me, him, her* khi nói thân mật: *She's older than* **me**.\n\n> [!EXAMPLE] Ví dụ 1: Hẹn gặp lần đầu ở đâu?\n> **Thao:** So, where do you want to meet on Saturday? How about the night market?\n> **Leo:** Hmm, it's fun, but it's **noisier than** a coffee shop. We can't talk there.\n> **Thao:** True. What about the new coffee shop on the river? It's **quieter**.\n> **Leo:** Is it **more expensive than** the one near school?\n> **Thao:** A little, but the chairs are **much more comfortable**, and the view is **better**.\n> **Leo:** OK, you win! Saturday at four?\n> **Phân tích:** mỗi câu so sánh kèm một lý do (We can't talk there), nên hai người đi đến quyết định rất nhanh.\n\n> [!EXAMPLE] Ví dụ 2: Viết đoạn so sánh hai thành phố\n> *\"I live in Ho Chi Minh City, but my family is in Da Lat. Da Lat is* **smaller** *and* **much cooler than** *Ho Chi Minh City. The streets are* **cleaner***, and life is* **slower***. Ho Chi Minh City is* **more crowded** *and* **more expensive***, but it's also* **more exciting***, and it's* **easier** *to find a job here. I love both!\"*\n> **Khung đoạn:** nêu hai nơi, ba bốn điểm so sánh, một ý \"nhưng\", rồi câu kết. Khung này dùng được cho hai điện thoại, hai công việc hay hai sản phẩm trong dự án.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i04_super",
      "moduleId": "enb_m04",
      "itemType": "ARTICLE",
      "title": "Bài 10.2: Nói \"nhất\" thế nào mà không quên \"the\"?",
      "summary": "So sánh nhất, tính từ về tính cách và viết lời kỷ yếu.",
      "externalUrl": "https://www.youtube.com/watch?v=FAhpT7BH7GE",
      "contentText": "> Câu hỏi của bài: **cuối năm, lớp bạn bầu chọn: người vui tính nhất, người chăm nhất, người đi trễ nhất. Ba danh hiệu đó viết bằng tiếng Anh ra sao?**\n\nHọc xong bài này, bạn dùng đúng so sánh nhất, gọi tên tính cách và viết một lời nhận xét ấm áp về bạn cùng lớp *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 10C, trang 88 và 89.*\n\n## 1. Từ so sánh hơn sang so sánh nhất\n\n| Tính từ | Hơn | Nhất |\n| :--- | :--- | :--- |\n| kind | kinder than | **the** kind**est** |\n| nice | nicer than | **the** nice**st** |\n| big | bigger than | **the** bigg**est** |\n| funny | funnier than | **the** funn**iest** |\n| popular | more popular than | **the most** popular |\n| good | better than | **the best** |\n| bad | worse than | **the worst** |\n| far | farther than | **the farthest** |\n\n- **Luôn có the:** *She's* **the** *tallest girl in class.* Khi đã có sở hữu thì bỏ the: *my* **best** *friend, our* **biggest** *problem*.\n- **In hay of?** *in* với nơi chốn và nhóm: *the oldest building* **in** *the city, the youngest* **in** *my family*. *of* với số lượng và thời gian: *the best* **of** *the three, the happiest day* **of** *my life*.\n- **Một trong những… nhất:** *one of the* + so sánh nhất + danh từ **số nhiều**: *one of the most interesting* **places** *in Hue*.\n\n**Hai hay nhiều hơn hai?** So sánh hai thứ thì dùng *-er / more … than*. Chọn một trong nhóm từ ba trở lên thì dùng *the -est / the most*. Nhìn xem trong câu có *than* hay có *in, of* là biết.\n\n## 2. Tính cách\n\n| Tính từ | Nghĩa | Người như thế hay làm gì |\n| :--- | :--- | :--- |\n| friendly | thân thiện | says hello to everyone |\n| shy | nhút nhát | doesn't talk much at parties |\n| funny | vui tính | tells good jokes |\n| generous | rộng rãi, hào phóng | shares lunch with friends |\n| hard-working | chăm chỉ | finishes homework early |\n| lazy | lười | sleeps until noon |\n| honest | trung thực | says \"It was my mistake\" |\n| patient | kiên nhẫn | explains things three times |\n| confident | tự tin | speaks in front of the class |\n\n> [!EXAMPLE] Ví dụ 1: Trang kỷ yếu lớp K25\n> \"**The funniest:** *Bao. He makes us laugh on the worst days.*\n> **The most hard-working:** *Yen. She was in the library before the librarian!*\n> **The latest:** *Khoi. 'Sorry, the traffic!' is* **the most popular** *sentence in our class.*\n> **The kindest:** *Trinh. When I was sick, she sent me her notes every day.\"*\n> **Phân tích:** đó cũng là lời đáp cho câu hỏi đầu bài. Hard-working có gạch nối và từ hai âm tiết trở lên nên dùng the most. Mỗi danh hiệu có một chi tiết thật đi kèm, nhờ vậy lời khen không sáo.\n\n**Lịch sự khi so sánh người:** đừng bầu \"người mập nhất\" hay \"người lười nhất\" lên kỷ yếu, vì một câu đùa có thể theo bạn ấy nhiều năm. Hãy so sánh **việc làm** thay vì ngoại hình.\n\n> [!TIP] Góc nhìn Việt Nam\n> Số liệu du lịch là chất liệu tốt để luyện so sánh. Trong 11 tháng đầu năm 2026, Việt Nam đón gần 21,6 triệu lượt khách quốc tế: **17,9 triệu** đến bằng đường hàng không (83,1%), **3,4 triệu** bằng đường bộ và **280.500** bằng đường biển. Thử nói: *The plane is* **the most popular** *way to come to Vietnam. More people came by road* **than** *by sea. The sea is* **the least popular** *way.*\n> Nguồn: [Việt Báo, 7/12/2026](https://vietbao.vn/du-lich-viet-nam-don-gan-216-trieu-khach-quoc-te-duong-bo-tang-manh-618254.html)\n\n> [!EXAMPLE] Ví dụ 2: Chọn điện thoại cho mẹ\n> *Phone A: 3,000,000 dong, 180 grams, battery 20 hours.*\n> *Phone B: 4,500,000 dong, 200 grams, battery 30 hours.*\n> *Phone C: 6,000,000 dong, 165 grams, battery 24 hours.*\n> **Ba câu nhất:** *A is* **the cheapest***. B has* **the longest** *battery life. C is* **the lightest** *and* **the most expensive**.\n> **Một câu hơn:** *B is* **heavier than** *A, but its battery is* **better**.\n> **Quyết định:** *Mom often forgets to charge her phone, so B is* **the best** *for her.* (số liệu giả định)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i04_admire",
      "moduleId": "enb_m04",
      "itemType": "ARTICLE",
      "title": "Bài 10.3: Tả một người mình ngưỡng mộ thế nào cho sống động?",
      "summary": "Ngoại hình, nghe chi tiết, mệnh đề với when và đoạn văn tả người.",
      "externalUrl": "https://www.youtube.com/watch?v=Jq9juAScEdg",
      "contentText": "> Câu hỏi của bài: **\"How is your sister?\" và \"What does your sister look like?\": câu nào hỏi về ngoại hình?**\n\nHọc xong bài này, bạn tả được ngoại hình và tính cách, nghe ra người đang được nói đến và viết đoạn văn 80 đến 100 từ về người mình ngưỡng mộ *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 10B và 10D, trang 86, 87, 90 và 91.*\n\n## 1. Be hay have?\n\n| Be + tính từ | Have + danh từ | Wear + đồ |\n| :--- | :--- | :--- |\n| She**'s** tall / short. | She **has** long black hair. | She **wears** glasses. |\n| He**'s** slim / heavy. | He **has** brown eyes. | He**'s wearing** a blue shirt. |\n| He**'s** bald. | He **has** a beard / a mustache. | She **wears** a ring. |\n| She**'s** young / middle-aged / old. | She **has** curly / straight hair. | |\n\n- **Thứ tự tính từ tóc:** dài ngắn, kiểu, màu: *long straight black hair, short curly brown hair*. *Hair* không đếm được nên không có a.\n- **Lịch sự:** tránh *fat, ugly, old*. Có thể nói *He's a little heavy* hoặc *She's in her seventies*.\n\n**Ba câu hỏi dễ lẫn:**\n\n| Câu hỏi | Hỏi về | Trả lời |\n| :--- | :--- | :--- |\n| **How is** your sister? | sức khỏe, tình hình | She's fine, thanks. |\n| **What does** she **look like**? | ngoại hình | She's tall, and she has short hair. |\n| **What's** she **like**? | tính cách | She's friendly and funny. |\n\nĐó là lời đáp cho câu hỏi đầu bài: câu thứ hai, với *look like*. Còn *What does she like?* lại hỏi sở thích.\n\n## 2. Nghe để tìm đúng người\n\nKhi nghe tả người, người nói hay **đổi ý hoặc loại trừ**: *not the tall one, the other one*. Đừng chọn ngay ở chi tiết đầu tiên. Các từ nhỏ như *a, of, and, than* đọc rất nhẹ (*a cup /əv/ tea, older /ðən/ me*), nên hãy bám từ mang nghĩa.\n\n> [!EXAMPLE] Ví dụ 1: Đón người ở sân bay\n> **Nga:** Hi, Paul. I'm at the airport to meet your brother. **What does he look like?**\n> **Paul:** Well, he's tall, and he has dark hair. Oh, wait! He **had** dark hair. He's bald now!\n> **Nga:** OK, tall and bald. Does he wear glasses?\n> **Paul:** Usually, but not today, I think. He's wearing a green jacket.\n> **Nga:** I see two tall men in green jackets!\n> **Paul:** Does one of them have a beard? That's not him.\n> **Nga:** Got it. He's looking at his phone. I'll say hello.\n> **Ghi chú đúng:** *tall, bald, no glasses today, green jacket, no beard.*\n> **Bẫy:** dark hair bị sửa lại, glasses bị loại vì \"not today\", beard thuộc về người khác.\n\n## 3. Mệnh đề với when\n\n- **When + quá khứ** nối hai việc trong quá khứ: **When** *I was ten, my father lost his job.*\n- **When + hiện tại** nói thói quen: **When** *I'm sad, I call my aunt.*\n- **Dấu phẩy:** có khi *when* đứng đầu câu, không có khi *when* đứng giữa: *I call my aunt* **when** *I'm sad.*\n\n> [!EXAMPLE] Ví dụ 2: Đoạn văn mẫu: người tôi ngưỡng mộ\n> \"**The person I admire most is my aunt Diep.** *She's 52. She's small, and she has short gray hair and a big smile. She's* **the most patient** *person in my family.* **When** *I was in grade 6, I was bad at math. She came to our house every evening after work and helped me. She never got angry* **when** *I made mistakes. She isn't rich, but she's* **more generous than** *anyone I know.* **When** *I have a difficult day now, I think about her and I try again.\"*\n> **Khung:** câu chủ đề (ai) → ngoại hình ngắn gọn → tính cách → **một kỷ niệm làm bằng chứng** → ảnh hưởng đến bạn.\n> **Điểm mạnh:** không chỉ nói \"patient\" mà kể chuyện dạy toán để người đọc tự thấy.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Dùng hai dấu so sánh:** *more better, the most cheapest* sai. Chỉ một dấu.\n> **Quên the hoặc quên than:** *She is tallest in class* thiếu the; *He's older me* thiếu than.\n> **Lẫn be và have:** *She has tall* sai, phải là *She* **is** *tall*. *He is brown eyes* sai, phải là *He* **has** *brown eyes*.\n> **One of the + số ít:** *one of the best student* sai, phải là *one of the best* **students**.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Viết so sánh hơn và nhất: *happy, hot, comfortable, bad, long*\n2. Điền dạng đúng: *This room is ...... (big) than mine. Yen is ...... (young) student in the group. Is the bus ...... (cheap) than the train?*\n3. Nối câu hỏi với câu trả lời: *(a) What's he like? (b) What does he look like? (c) How is he?* — *(1) He's much better, thanks. (2) He's shy but very kind. (3) He's slim, and he has a beard.*\n4. Viết đoạn văn 80 đến 100 từ về một người bạn ngưỡng mộ, có một kỷ niệm và ít nhất hai câu với when.\n\n*Đáp án: (1) happier, the happiest; hotter, the hottest; more comfortable, the most comfortable; worse, the worst; longer, the longest. (2) bigger, the youngest, cheaper. (3) a2, b3, c1. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Comparative adjectives](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/comparative-adjectives).\n- [British Council LearnEnglish: Comparative and superlative adjectives](https://learnenglish.britishcouncil.org/free-resources/grammar/english-grammar-reference/comparative-superlative-adjectives).",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i04_fc",
      "moduleId": "enb_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 10: People (10 thẻ)",
      "summary": "So sánh hơn, so sánh nhất, tính cách, ngoại hình và mệnh đề với when.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enb_fc04_1",
            "front": "So sánh hơn của: cheap, noisy, big, crowded",
            "back": "cheaper, noisier, bigger, more crowded"
          },
          {
            "id": "enb_fc04_2",
            "front": "Hơn và nhất của good, bad",
            "back": "better, the best; worse, the worst"
          },
          {
            "id": "enb_fc04_3",
            "front": "Nói quán này yên tĩnh hơn quán kia nhiều",
            "back": "This coffee shop is much quieter than that one."
          },
          {
            "id": "enb_fc04_4",
            "front": "In hay of? the tallest ... my class; the best ... the three",
            "back": "the tallest in my class; the best of the three"
          },
          {
            "id": "enb_fc04_5",
            "front": "Generous, patient, shy, honest nghĩa là gì?",
            "back": "hào phóng, kiên nhẫn, nhút nhát, trung thực"
          },
          {
            "id": "enb_fc04_6",
            "front": "Hỏi về ngoại hình của một người",
            "back": "What does he look like?"
          },
          {
            "id": "enb_fc04_7",
            "front": "Hỏi về tính cách của một người",
            "back": "What's she like?"
          },
          {
            "id": "enb_fc04_8",
            "front": "Tả tóc theo thứ tự: màu đen, dài, thẳng",
            "back": "long straight black hair"
          },
          {
            "id": "enb_fc04_9",
            "front": "Khi nào có dấu phẩy với when?",
            "back": "Khi when đứng đầu câu: When I was ten, we moved."
          },
          {
            "id": "enb_fc04_10",
            "front": "\"Một trong những sinh viên giỏi nhất\" bằng tiếng Anh",
            "back": "one of the best students"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i04_quiz",
      "moduleId": "enb_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 10: People (10 câu • 12 phút)",
      "summary": "Kiểm tra so sánh hơn, so sánh nhất, ngoại hình, tính cách, when và đọc hiểu.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enb_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: The bus is ...... than the taxi.",
            "options": [
              {
                "id": "a",
                "text": "cheaper"
              },
              {
                "id": "b",
                "text": "more cheap"
              },
              {
                "id": "c",
                "text": "cheapest"
              },
              {
                "id": "d",
                "text": "more cheaper"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cheap một âm tiết nên thêm -er, và không dùng thêm more.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "enb_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: This is ...... beach in Vietnam for me.",
            "options": [
              {
                "id": "a",
                "text": "the more beautiful"
              },
              {
                "id": "b",
                "text": "the most beautiful"
              },
              {
                "id": "c",
                "text": "most beautiful"
              },
              {
                "id": "d",
                "text": "the beautifulest"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tính từ dài, chọn một trong nhiều bãi biển, nên dùng the most beautiful.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "enb_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Một người hay chia sẻ đồ ăn và tiền với người khác thì như thế nào?",
            "options": [
              {
                "id": "a",
                "text": "shy"
              },
              {
                "id": "b",
                "text": "lazy"
              },
              {
                "id": "c",
                "text": "generous"
              },
              {
                "id": "d",
                "text": "honest"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Generous là rộng rãi, hào phóng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "enb_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "He is short curly hair."
              },
              {
                "id": "b",
                "text": "He has a curly short hair."
              },
              {
                "id": "c",
                "text": "He have short curly hair."
              },
              {
                "id": "d",
                "text": "He has short curly hair."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tả tóc dùng have, ngôi thứ ba là has. Hair không đếm được, và độ dài đứng trước kiểu tóc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "enb_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: What's your new boss like? B: ......",
            "options": [
              {
                "id": "a",
                "text": "She's tall and slim."
              },
              {
                "id": "b",
                "text": "She's friendly, and she's very patient."
              },
              {
                "id": "c",
                "text": "She likes tennis."
              },
              {
                "id": "d",
                "text": "She's fine, thanks."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "What's she like? hỏi tính cách. Tall and slim trả lời What does she look like?",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "enb_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Hue is one of the most interesting ...... in Vietnam.",
            "options": [
              {
                "id": "a",
                "text": "cities"
              },
              {
                "id": "b",
                "text": "city"
              },
              {
                "id": "c",
                "text": "a city"
              },
              {
                "id": "d",
                "text": "the city"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sau one of the + so sánh nhất là danh từ số nhiều.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "enb_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: When I ...... a child, we ...... in a small village.",
            "options": [
              {
                "id": "a",
                "text": "am / live"
              },
              {
                "id": "b",
                "text": "was / live"
              },
              {
                "id": "c",
                "text": "were / lived"
              },
              {
                "id": "d",
                "text": "was / lived"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Cả hai việc đều ở quá khứ, và I đi với was.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "enb_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: What does your brother look like? B: ......",
            "options": [
              {
                "id": "a",
                "text": "He's very well, thanks."
              },
              {
                "id": "b",
                "text": "He likes football."
              },
              {
                "id": "c",
                "text": "He's tall, and he has a beard."
              },
              {
                "id": "d",
                "text": "He's hard-working."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Look like hỏi ngoại hình.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "enb_q04_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Hotel A is 40 dollars a night, Hotel B is 55 and Hotel C is 70. Hotel A is near the airport. Hotel B is next to the beach. Hotel C is in the old town, ten minutes from the beach.\" Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Hotel B is closer to the beach than Hotel C."
              },
              {
                "id": "b",
                "text": "Hotel A is the most expensive."
              },
              {
                "id": "c",
                "text": "Hotel C is cheaper than Hotel B."
              },
              {
                "id": "d",
                "text": "Hotel B is the cheapest."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "B ở ngay cạnh biển, C cách biển mười phút. A rẻ nhất, C đắt nhất.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 10"
          },
          {
            "id": "enb_q04_10",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nghe: \"She's not the one with long hair. She's next to her, with glasses.\" Bạn cần tìm ai?",
            "options": [
              {
                "id": "a",
                "text": "the woman with long hair"
              },
              {
                "id": "b",
                "text": "the woman with glasses"
              },
              {
                "id": "c",
                "text": "the woman with long hair and glasses"
              },
              {
                "id": "d",
                "text": "the woman alone at the table"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Người tóc dài đã bị loại (not the one). Người cần tìm đứng cạnh và đeo kính.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 10"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i05_haveto",
      "moduleId": "enb_m05",
      "itemType": "ARTICLE",
      "title": "Bài 11.1: Nói việc bắt buộc và việc không cần làm thế nào?",
      "summary": "Have to, don't have to, phương tiện đi lại và đường đến chỗ làm.",
      "externalUrl": "https://www.youtube.com/watch?v=HUXXgVElADg",
      "contentText": "> Câu hỏi của bài: **biển báo ghi \"You mustn't park here\", còn bạn cùng lớp nói \"You don't have to park here\". Người nào cho phép bạn đỗ xe?**\n\nHọc xong bài này, bạn nói được việc phải làm và không cần làm ở trường, ở chỗ làm, và tả đường đi làm bằng phương tiện nào, mất bao lâu *(CLO1, CLO2)*.\n\n*Dùng cùng giáo trình, bài 11A, trang 94 và 95.*\n\n## 1. Phương tiện và cách nói đi lại\n\n| Phương tiện | Cách nói 1 | Cách nói 2 |\n| :--- | :--- | :--- |\n| bus, train, subway | I **take** the bus. | I go **by** bus. |\n| car | I **drive** to work. | I go **by** car. |\n| motorcycle, bike | I **ride** my motorcycle. | I go **by** motorcycle. |\n| plane | We **flew** to Hue. | We went **by** plane. |\n| đi bộ | I **walk**. | I go **on foot**. |\n\n- **By không có the hay my:** *by bus, by car*. Nói *in my car, on the bus* khi có the hoặc my.\n- **Lên và xuống:** *get* **on** */ get* **off** *the bus, the train, a motorcycle*; nhưng *get* **in** */ get* **out of** *a car, a taxi*. Xe đứng lên được bên trong thì dùng on.\n- **Mất bao lâu:** *How long* **does it take***? It* **takes** *about 40 minutes by bus.* Chủ ngữ là *it*, không phải người.\n\n**Từ khi đi đường:** *traffic jam* (kẹt xe), *rush hour* (giờ cao điểm), *miss the bus* (lỡ xe), *catch the train* (kịp tàu), *parking lot* (bãi xe), *ticket* (vé), *change trains* (chuyển tàu).\n\n## 2. Have to và don't have to\n\n| Chủ ngữ | Cần làm | Không cần làm | Câu hỏi |\n| :--- | :--- | :--- | :--- |\n| I / you / we / they | I **have to** get up at five. | I **don't have to** drive. | **Do** you **have to** wear a tie? |\n| he / she / it | She **has to** work on Sunday. | She **doesn't have to** wear a uniform. | **Does** she **have to** travel? |\n\n- **Sau have to là động từ gốc:** *He has to* **go**, không phải *He has to goes*.\n- **Quá khứ** là *had to* và *didn't have to*: *Yesterday I* **had to** *wait for an hour.*\n- **Phát âm:** *have to* đọc liền /ˈhæftə/, *has to* đọc /ˈhæstə/.\n\n**Ba câu phủ định khác nhau hẳn:**\n\n| Câu | Nghĩa |\n| :--- | :--- |\n| You **don't have to** park here. | không bắt buộc, muốn thì vẫn được |\n| You **mustn't** park here. | cấm |\n| You **shouldn't** park here. | không nên, đây là lời khuyên |\n\nĐó là lời đáp cho câu hỏi đầu bài: người bạn cùng lớp cho phép, còn tấm biển thì cấm.\n\n> [!EXAMPLE] Ví dụ 1: Hai công việc, hai buổi sáng\n> **Quyen (nurse):** I **have to be** at the hospital at six, so I **have to get up** at half past four. I ride my motorcycle, and it **takes** 20 minutes. I **have to wear** a uniform, but I **don't have to buy** it.\n> **Nick (web designer):** I work from home, so I **don't have to take** the bus or **wear** a tie. But I **have to join** a video call at nine every day. My wife **has to drive** across the city. She **always gets stuck** in traffic!\n> **Phân tích:** so sánh hai người chỉ cần đổi have to và don't have to. Để ý My wife has to, vì là she.\n\n> [!EXAMPLE] Ví dụ 2: Ngày đầu đi thực tập\n> **Intern:** **Do I have to** wear a suit?\n> **Manager:** No, you **don't have to**, but you **should** look neat.\n> **Intern:** What time **do I have to** arrive?\n> **Manager:** At 8:30. And you **mustn't** share your password with anyone.\n> **Intern:** **Do interns have to** work on Saturdays?\n> **Manager:** No, never.\n> **Dùng được ngay:** đó là ba câu hỏi bạn nên hỏi trong ngày đầu ở bất kỳ chỗ làm nào: mặc gì, đến lúc mấy giờ, có làm cuối tuần không.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i05_going",
      "moduleId": "enb_m05",
      "itemType": "ARTICLE",
      "title": "Bài 11.2: Kể một chuyến đi sắp tới và dự đoán chuyện sắp xảy ra thế nào?",
      "summary": "Be going to, từ chỉ thời gian tương lai, hoạt động khi đi nghỉ và mức độ chắc chắn.",
      "externalUrl": "https://www.youtube.com/watch?v=ql9yKNg7FAU",
      "contentText": "> Câu hỏi của bài: **trời đầy mây đen và bạn không mang áo mưa. Nói \"It rains\", \"It's raining\" hay \"It's going to rain\"?**\n\nHọc xong bài này, bạn nói được kế hoạch và dự đoán bằng be going to, dùng đúng từ chỉ tương lai và cho biết mình chắc đến đâu *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 11C, trang 98 và 99, và phần trạng từ chỉ khả năng ở bài 11B.*\n\n## 1. Be going to\n\n| Chủ ngữ | Khẳng định | Phủ định | Câu hỏi |\n| :--- | :--- | :--- | :--- |\n| I | I**'m going to** camp. | I**'m not going to** drive. | **Am** I **going to** pass? |\n| he / she / it | It**'s going to** rain. | He **isn't going to** come. | **Is** she **going to** fly? |\n| you / we / they | We**'re going to** rent a car. | They **aren't going to** stay. | **Are** you **going to** swim? |\n\nCó hai cách dùng:\n\n1. **Kế hoạch đã quyết định:** *We're going to visit my aunt next week.*\n2. **Dự đoán dựa trên dấu hiệu trước mắt:** *Look at those clouds! It's going to rain.* Đó là lời đáp cho câu hỏi đầu bài.\n\n**Hai lỗi thường gặp:** quên be (*We going to travel*) và thêm -ing hai lần (*We're going to travelling*). Công thức luôn là **be + going to + động từ gốc**. Khi nói nhanh, bạn sẽ nghe *gonna*. Hiểu là được, đừng viết *gonna* trong bài.\n\n**So với present continuous:** *I'm meeting Hoa at 5* cũng nói về tương lai, thường khi đã hẹn giờ với ai. Ở A2, dùng *be going to* cho mọi kế hoạch đều đúng.\n\n## 2. Khi nào?\n\nXếp từ gần đến xa: *tonight → tomorrow morning → this weekend → next week → next month → in two years*.\n\n- **in + khoảng thời gian** là \"sau … nữa\": *in two weeks*. Ngược lại với *two weeks* **ago**.\n- **next, this, tomorrow, tonight** không đi với *in, on, at*: nói *next Monday*, không nói *on next Monday*.\n\n## 3. Hoạt động khi đi nghỉ\n\n*go* **camping***, go* **hiking***, go* **swimming***, go* **sightseeing***, go* **shopping** (go + V-ing) • *visit a museum, take a tour, rent a car, stay in a hotel, sunbathe, try the local food, relax on the beach*. Mùa cao điểm: *high season*.\n\n## 4. Chắc đến đâu?\n\n| Mức độ | Trạng từ | Ví dụ |\n| :--- | :--- | :--- |\n| chắc chắn | **definitely**, **certainly** | We're **definitely** going to go to Sa Pa. |\n| khá chắc | **probably** | It's **probably** going to be cold. |\n| có thể | **maybe**, **perhaps** | **Maybe** we're going to see snow! |\n\n**Vị trí:** *definitely, probably* đứng **sau be**. *Maybe, perhaps* đứng **đầu câu**. Trong câu phủ định, *probably* đứng trước not: *He's* **probably not** *going to come.*\n\n> [!EXAMPLE] Ví dụ 1: Nhóm bạn lên kế hoạch đi đường dài\n> **An:** So, what **are** we **going to do** after the exams?\n> **Kate:** A road trip! **I'm going to ask** my cousin for his car.\n> **An:** Great! Where **are** we **going to stay** in Phan Thiet?\n> **Kate:** Near the beach. It's high season, so hotels **are probably going to be** expensive. **Maybe** we can camp.\n> **An:** I'm **definitely not** going to sleep in a tent! I'm afraid of insects.\n> **Kate:** OK, OK! Then we're going to need a cheap hotel. I'll look online tonight.\n> **Phân tích:** kế hoạch (are going to do), dự đoán (are probably going to be) và mức chắc chắn (definitely not) đều có trong sáu câu. \"I'll look\" là quyết định ngay lúc nói, dùng will. Bạn sẽ học kỹ will sau.\n\n> [!TIP] Góc nhìn Việt Nam\n> Metro số 1 của TP.HCM (Bến Thành – Suối Tiên) có gần **19 triệu lượt khách** trong 12 tháng đầu khai thác. Theo Việt Nam News, thành phố đã khởi công metro số 2 và tuyến đường sắt đô thị Bến Thành – Cần Giờ. Hãy nói về quá khứ và tương lai trong cùng một đoạn: *Passengers* **took** *nearly 19 million trips on Line 1 in its first year. The city* **is going to have** *more metro lines. Maybe people* **aren't going to drive** *every day.*\n> Nguồn: [Viet Nam News, bài về một năm khai thác metro số 1 (tiếng Anh)](https://vietnamnews.vn/society/1763535/metro-line-no-1-gives-strong-boost-to-hcm-city-s-public-transport.html)\n\n> [!EXAMPLE] Ví dụ 2: Tin nhắn mời đi chơi\n> *\"Hi Tina!* **I'm going to be** *in Quy Nhon* **from Friday to Sunday***. On Saturday morning, we***'re going to take** *a boat tour, and in the evening we***'re probably going to try** *the seafood restaurants.* **I'm not going to work** *at all!* **Are** *you* **going to be** *free? Tell me by Wednesday because I* **have to** *book the tickets.\"*\n> **Để ý:** mỗi kế hoạch có một mốc thời gian, và câu cuối nói rõ hạn trả lời cùng lý do.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i05_hotel",
      "moduleId": "enb_m05",
      "itemType": "ARTICLE",
      "title": "Bài 11.3: Đọc kỹ một bài báo và nhận phòng khách sạn thế nào cho suôn sẻ?",
      "summary": "Đọc tìm chi tiết, đối chiếu câu hỏi với bài, nhận phòng và kiểm tra thông tin.",
      "externalUrl": "https://www.youtube.com/watch?v=3nhWVTxVTcE",
      "contentText": "> Câu hỏi của bài: **lễ tân nói: \"Breakfast is from 6:30 to 9:30 on the second floor.\" Bạn chỉ chắc phần đầu. Làm sao kiểm tra lại mà không bắt người ta nói lại từ đầu?**\n\nHọc xong bài này, bạn đọc kỹ để trả lời câu hỏi chi tiết, nhận phòng, hỏi tiện nghi và xác nhận lại thông tin *(CLO1, CLO2, CLO3, CLO4)*.\n\n*Dùng cùng giáo trình, bài 11B và 11D, trang 96, 97, 100 và 101.*\n\n## 1. Đọc kỹ để tìm chi tiết\n\nBạn đã có đọc quét và đọc lướt. **Đọc kỹ** là bước cuối: đọc chậm **một đoạn nhỏ** để chắc câu trả lời.\n\n1. Gạch chân **từ khóa** trong câu hỏi (ai, khi nào, vì sao).\n2. Tìm trong bài **từ cùng nghĩa**, vì câu hỏi thường không lặp y nguyên: *left her job* trong bài, *stopped working* trong câu hỏi.\n3. Đọc **cả câu trước và câu sau** chỗ đó.\n4. Loại lựa chọn đúng một nửa hoặc nói quá (*all, always, never*).\n\n> [!EXAMPLE] Ví dụ 1: Chuyến đi có một chiếc vé thừa\n> *\"Two years ago, Dana booked a trip to Japan with a friend. Three weeks before the trip, her friend got a new job and* **couldn't go***. The ticket was in her friend's name, and the airline didn't let Dana change it. So she wrote a funny post online: 'I'm going to Tokyo and I have two hotel beds and one tired suitcase. Who wants to buy their own ticket and come?'* **Forty people** *answered. In the end, Dana traveled with Midori, a teacher from her own street. They* **didn't know each other** *before, but now they are* **probably** *the best travel team in town.\"*\n> **(1)** *Why did Dana need a new travel partner?* → *Because her friend had to start a new job.*\n> **(2)** *Did the airline change the name?* → *No, it didn't.*\n> **(3)** *Were Dana and Midori old friends?* → *No. They didn't know each other before.*\n> **Đối chiếu:** câu hỏi ghi *old friends*, bài ghi *didn't know each other*. Cùng ý, khác chữ. Chuyện này do ban biên tập tự đặt ra.\n\n## 2. Ở quầy lễ tân\n\n| Việc | Lễ tân | Khách |\n| :--- | :--- | :--- |\n| Chào | Welcome! How can I help you? | Hello. **I have a reservation** for two nights. |\n| Tên | What name is it under? | It's under Pham. P-H-A-M. |\n| Giấy tờ | Could I see your passport or ID, please? | Sure. Here you are. |\n| Phòng | It's a double room on the fifth floor. | **Is there** Wi-Fi in the room? |\n| Giờ giấc | Check-out is at noon. | **What time is** breakfast? |\n| Nhờ giúp | Of course. | **Could you** call a taxi for me, please? |\n| Có vấn đề | I'm sorry. I'll send someone. | The air conditioner **doesn't work**. |\n\n- **Loại phòng:** *single* (một người), *double* (một giường đôi), *twin* (hai giường đơn).\n- **Tầng ở Anh và Mỹ khác nhau.** Ở Mỹ, *first floor* là tầng trệt. Ở Anh, tầng trệt là *ground floor* và *first floor* là tầng ngay trên đó.\n\n## 3. Kiểm tra lại thông tin\n\nCó ba cách, từ dễ đến hay:\n\n1. **Lặp lại phần chưa chắc** với giọng lên: *On the* **second** *floor?*\n2. **Hỏi đúng chỗ:** *Sorry,* **what time** *does it finish?*\n3. **Tóm tắt lại:** *So, breakfast is from 6:30 to 9:30 on the second floor.* **Is that right?**\n\nĐó là lời đáp cho câu hỏi đầu bài: cách 1 là đủ. Người nghe chuyên nghiệp (lễ tân, điều dưỡng, nhân viên giao hàng) luôn dùng cách 3 trước khi kết thúc.\n\n> [!EXAMPLE] Ví dụ 2: Nhận phòng lúc nửa đêm\n> **Receptionist:** Good evening. Do you have a reservation?\n> **Trung:** Yes, I do. It's under Trung Vo, for three nights.\n> **Receptionist:** Let me see… I have a reservation for **two** nights, from today.\n> **Trung:** **Two nights?** I think I booked three. Could you check again, please?\n> **Receptionist:** Ah, sorry, you're right. Three nights, until **Sunday**. You're in room 415.\n> **Trung:** Room four fif**teen**. Thanks. Do I have to pay now?\n> **Receptionist:** No, you don't have to. You can pay when you check out.\n> **Trung:** **So, that's three nights, and I pay on Sunday. Is that right?**\n> **Receptionist:** Exactly. Enjoy your stay!\n> **Phân tích:** Trung lặp lại chỗ sai (\"Two nights?\") thay vì nói \"You're wrong\". Cuối cùng tóm tắt để tránh nhầm lẫn khi trả phòng.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Don't have to và mustn't:** *You don't have to smoke here* không có nghĩa là cấm. Cấm phải dùng *mustn't* hoặc *can't*.\n> **Quên be trong going to:** *I going to study* sai, phải là *I'***m** *going to study*.\n> **Go to hay going to:** *I'm going to the beach* (đang đi hoặc sẽ đi đến biển, theo sau là nơi chốn) khác *I'm going to swim* (kế hoạch, theo sau là động từ).\n> **By my car:** sai, phải là *by car* hoặc *in my car*.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Điền dạng đúng của *have to*: *Nurses ...... wear uniforms. My sister ...... get up early on Sundays because she's off (–). ...... your father ...... travel for work?*\n2. Viết câu với be going to: *we / visit / a museum / tomorrow; it / not / rain / tonight; you / take / the train / ?*\n3. Xếp từ chắc nhất đến ít chắc nhất: *maybe, definitely, probably*\n4. Đóng vai lễ tân và khách với một bạn, ghi âm 60 giây, trong đó có ít nhất hai lần kiểm tra lại thông tin.\n\n*Đáp án: (1) have to; doesn't have to; Does … have to. (2) We're going to visit a museum tomorrow. It isn't going to rain tonight. Are you going to take the train? (3) definitely, probably, maybe. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Suggestions and obligations](https://learnenglish.britishcouncil.org/free-resources/grammar/english-grammar-reference/suggestions-obligations).\n- [British Council LearnEnglish: Talking about the future](https://learnenglish.britishcouncil.org/free-resources/grammar/english-grammar-reference/talking-about-future).\n- [British Council LearnEnglish: Adverbials of probability](https://learnenglish.britishcouncil.org/free-resources/grammar/english-grammar-reference/adverbials-probability).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i05_fc",
      "moduleId": "enb_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 11: On the move (10 thẻ)",
      "summary": "Đi lại, việc cần làm, kế hoạch, mức độ chắc chắn và khách sạn.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enb_fc05_1",
            "front": "You don't have to come và You mustn't come khác nhau thế nào?",
            "back": "Không cần đến (đến cũng được); cấm đến"
          },
          {
            "id": "enb_fc05_2",
            "front": "Have to với she: khẳng định và phủ định",
            "back": "She has to work. / She doesn't have to work."
          },
          {
            "id": "enb_fc05_3",
            "front": "Hỏi đi mất bao lâu",
            "back": "How long does it take?"
          },
          {
            "id": "enb_fc05_4",
            "front": "Get on, get off, get in, get out of: dùng với xe nào?",
            "back": "on / off: bus, train, motorcycle; in / out of: car, taxi"
          },
          {
            "id": "enb_fc05_5",
            "front": "Công thức của be going to",
            "back": "be + going to + động từ gốc: We're going to camp."
          },
          {
            "id": "enb_fc05_6",
            "front": "Hai tuần nữa, hai tuần trước",
            "back": "in two weeks; two weeks ago"
          },
          {
            "id": "enb_fc05_7",
            "front": "Thêm probably: It's going to rain.",
            "back": "It's probably going to rain."
          },
          {
            "id": "enb_fc05_8",
            "front": "Nói với lễ tân bạn đã đặt phòng",
            "back": "I have a reservation. It's under ..."
          },
          {
            "id": "enb_fc05_9",
            "front": "Báo máy lạnh bị hỏng",
            "back": "The air conditioner doesn't work."
          },
          {
            "id": "enb_fc05_10",
            "front": "Xác nhận lại thông tin vừa nghe",
            "back": "So, that's three nights. Is that right?"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i05_quiz",
      "moduleId": "enb_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 11: On the move (10 câu • 12 phút)",
      "summary": "Kiểm tra have to, phương tiện, be going to, mức độ chắc chắn, đọc chi tiết và khách sạn.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enb_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: My brother ...... wear a uniform at work.",
            "options": [
              {
                "id": "a",
                "text": "have to"
              },
              {
                "id": "b",
                "text": "has"
              },
              {
                "id": "c",
                "text": "has to"
              },
              {
                "id": "d",
                "text": "is have to"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Brother là he nên dùng has to + động từ gốc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "enb_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I usually go to school ...... bus.",
            "options": [
              {
                "id": "a",
                "text": "by"
              },
              {
                "id": "b",
                "text": "on"
              },
              {
                "id": "c",
                "text": "in"
              },
              {
                "id": "d",
                "text": "with"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "By + phương tiện, không có the: by bus. Với on phải có the: on the bus.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "enb_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "We going to visit Hue next month."
              },
              {
                "id": "b",
                "text": "We're going to visit Hue next month."
              },
              {
                "id": "c",
                "text": "We're going to visiting Hue next month."
              },
              {
                "id": "d",
                "text": "We're go to visit Hue next month."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Be + going to + động từ gốc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "enb_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "\"You don't have to bring food.\" nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "You can't bring food."
              },
              {
                "id": "b",
                "text": "You must bring food."
              },
              {
                "id": "c",
                "text": "You should bring a lot of food."
              },
              {
                "id": "d",
                "text": "It's OK to come without food."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Don't have to là không bắt buộc. Mang cũng được, không mang cũng được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "enb_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: It's only September, but the high season is going to start ...... two months.",
            "options": [
              {
                "id": "a",
                "text": "ago"
              },
              {
                "id": "b",
                "text": "last"
              },
              {
                "id": "c",
                "text": "on"
              },
              {
                "id": "d",
                "text": "in"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "In + khoảng thời gian nói về tương lai. Ago dùng cho quá khứ và đứng sau.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "enb_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào cho thấy người nói chưa chắc lắm?",
            "options": [
              {
                "id": "a",
                "text": "I'm definitely going to take the job."
              },
              {
                "id": "b",
                "text": "I'm certainly not going to drive."
              },
              {
                "id": "c",
                "text": "Maybe I'm going to stay another night."
              },
              {
                "id": "d",
                "text": "I'm going to fly at 7 a.m. tomorrow."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Maybe nghĩa là có thể, chưa quyết định xong.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "enb_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: How long does it take to get there? B: ......",
            "options": [
              {
                "id": "a",
                "text": "About 25 minutes."
              },
              {
                "id": "b",
                "text": "At half past six."
              },
              {
                "id": "c",
                "text": "By subway."
              },
              {
                "id": "d",
                "text": "Two years ago."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "How long does it take hỏi khoảng thời gian đi.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "enb_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Lễ tân nói: \"Your room is on the thirteenth floor.\" Bạn nghe không chắc số tầng. Câu nào kiểm tra tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Is the room big?"
              },
              {
                "id": "b",
                "text": "Sorry, the thirteenth or the thirtieth floor?"
              },
              {
                "id": "c",
                "text": "What time is breakfast, please?"
              },
              {
                "id": "d",
                "text": "Could I see the elevator?"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu này hỏi lại đúng chỗ dễ nhầm: thirteenth (13) và thirtieth (30).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "enb_q05_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"The museum is closed for repairs this week. It's going to open again next Tuesday. Students don't have to pay, but they have to show a student card.\" Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Students can visit the museum this week."
              },
              {
                "id": "b",
                "text": "Students have to buy a ticket."
              },
              {
                "id": "c",
                "text": "Students need a card for free entry."
              },
              {
                "id": "d",
                "text": "The museum is open today."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Don't have to pay là miễn phí, và have to show a student card là cần có thẻ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 11"
          },
          {
            "id": "enb_q05_10",
            "type": "SINGLE_CHOICE",
            "content": "Bạn sẽ đến khách sạn lúc 11 giờ đêm, muộn hơn giờ đã báo. Tin nhắn nào rõ và lịch sự nhất?",
            "options": [
              {
                "id": "a",
                "text": "I'm late. Wait for me!"
              },
              {
                "id": "b",
                "text": "Is there a hotel near here, please?"
              },
              {
                "id": "c",
                "text": "I don't have to come today, thanks."
              },
              {
                "id": "d",
                "text": "Hello, I have a reservation under Le. I'm going to arrive at 11 p.m. Is that OK?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tin nhắn có tên đặt phòng, giờ đến cụ thể và câu hỏi lịch sự.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 11"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i05_prototype",
      "moduleId": "enb_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, nhóm: Bản mẫu, bảng so sánh và bảng theo dõi",
      "summary": "Tuần 2 đến 5: chọn ý tưởng, phỏng vấn năm người, so sánh với lựa chọn khác và làm bản mẫu.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để gợi ý tên, hình minh họa và đặt câu hỏi thử. Ý tưởng, câu trả lời của khách và phần nói phải do nhóm làm. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 6 người, tuần 2 đến tuần 5. Chuẩn bị **bản mẫu, bảng so sánh và bảng theo dõi** cho sản phẩm sẽ thuyết trình ở tuần 7 *(CLO3, CLO5, CLO7, CLO8)*:\n\n1. **Ba ý tưởng** (tuần 2): mỗi ý tưởng một câu tiếng Anh theo mẫu *It's a … for people who …*.\n2. **Phỏng vấn năm người** (tuần 3): ba câu hỏi tiếng Anh, ít nhất một câu *Have you ever…?* và một câu quá khứ đơn. Ghi câu trả lời thật. Chọn một ý tưởng và viết lý do chọn bằng hai câu.\n3. **Bảng theo dõi** (tuần 3 đến 5): việc, người làm, hạn, tình trạng (*done, in progress, not started*).\n4. **Bản mẫu** (tuần 5): hình vẽ, mô hình hoặc trang quảng cáo, có tên, giá, ba đặc điểm và nhãn bằng tiếng Anh, kèm **bảng so sánh** với hai lựa chọn khác theo ba tiêu chí.\n5. **Góp ý:** nhận nhận xét của một nhóm khác và viết ba điều sẽ sửa bằng *be going to*.\n6. **Nối với nghề:** ba câu tiếng Anh về việc sản phẩm này liên quan thế nào đến ngành bạn đang học.\n\n**Trước khi nộp, hãy tự kiểm tra:** ai cũng có việc trong bảng chưa, chữ tiếng Anh trên bản mẫu đã đúng chính tả chưa, hình lấy từ nơi khác đã ghi nguồn chưa.\n\n**Cách nộp:** một thành viên nộp thay cả nhóm, dán đường dẫn đến thư mục hoặc trang chiếu (cho phép xem), kèm danh sách thành viên và việc của từng người.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Ý tưởng và lý do chọn",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Giải quyết một vấn đề quen thuộc, lý do dựa trên câu trả lời của năm người."
          },
          {
            "criterion": "Tiếng Anh trên bản mẫu và bảng so sánh",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Tên, giá, đặc điểm viết đúng; so sánh hơn và nhất dùng đúng, công bằng."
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
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i06_ever",
      "moduleId": "enb_m06",
      "itemType": "ARTICLE",
      "title": "Bài 12.1: Hỏi \"Bạn đã từng…?\" và kể trải nghiệm thế nào?",
      "summary": "Hiện tại hoàn thành với ever, never, quá khứ phân từ và từ vựng giải trí.",
      "externalUrl": "https://www.youtube.com/watch?v=o-GWYDA4IQY",
      "contentText": "> Câu hỏi của bài: **\"Did you go to a concert?\" và \"Have you ever been to a concert?\": câu nào hỏi về cả đời bạn từ trước đến nay?**\n\nHọc xong bài này, bạn hỏi và trả lời được về trải nghiệm, nhớ các quá khứ phân từ hay gặp và nói về các buổi đi chơi *(CLO1, CLO2)*.\n\n*Dùng cùng giáo trình, bài 12A, trang 102 và 103.*\n\n## 1. Đi chơi ở đâu, xem gì?\n\n| Nơi chốn | Sự kiện | Người |\n| :--- | :--- | :--- |\n| movie theater | movie | actor, director |\n| concert hall, stadium | concert, music festival | musician, singer, band |\n| theater | play, musical | actor, audience |\n| opera house | opera, ballet | opera singer, dancer |\n| art gallery, museum | exhibition | artist |\n| stadium | soccer game | player, fans |\n\nĐể ý: *theater* là nơi diễn kịch, *movie theater* là rạp phim (người Anh nói *cinema*). Người Mỹ nói *a soccer game*, người Anh nói *a football match*.\n\n## 2. Hiện tại hoàn thành: have + quá khứ phân từ\n\nDùng khi nói **trải nghiệm trong đời cho đến bây giờ**, và **không nói rõ khi nào**.\n\n| Chủ ngữ | Khẳng định | Phủ định với never | Câu hỏi với ever |\n| :--- | :--- | :--- | :--- |\n| I / you / we / they | I**'ve been** to an opera. | I**'ve never been** to an opera. | **Have** you **ever been** to an opera? |\n| he / she / it | She**'s met** a famous singer. | She**'s never met** a famous singer. | **Has** she **ever met** a famous singer? |\n\n- **Ever** nghĩa là \"từ trước tới nay, có lần nào không\", dùng trong **câu hỏi**, đứng trước quá khứ phân từ.\n- **Never** đã mang nghĩa phủ định, nên không dùng thêm not: *I've never seen it*, không nói *I haven't never seen it*.\n- **'s** ở đây là *has*, không phải *is*: *She***'s** *met him* = *She* **has** *met him*. Nhìn từ sau nó: có quá khứ phân từ thì thường là has.\n- **Trả lời ngắn:** *Yes, I have. / No, I haven't. / No, never.*\n\nĐó là lời đáp cho câu hỏi đầu bài: *Have you ever been…?* hỏi về cả đời cho đến nay. *Did you go…?* hỏi về một dịp đã biết, như tối qua.\n\n## 3. Quá khứ phân từ: học theo nhóm\n\n| Nhóm | Ví dụ (gốc → quá khứ → phân từ) |\n| :--- | :--- |\n| Có quy tắc: giống quá khứ | visit → visited → **visited**, try → tried → **tried** |\n| Bất quy tắc, hai dạng giống nhau | meet → met → **met**, buy → bought → **bought**, win → won → **won**, have → had → **had** |\n| Bất quy tắc, ba dạng khác nhau | see → saw → **seen**, eat → ate → **eaten**, do → did → **done**, take → took → **taken**, sing → sang → **sung** |\n| Đặc biệt | go → went → **gone** / **been** |\n\n**Been hay gone?** *She's* **been** *to Paris*: đã đến đó và đã về. *She's* **gone** *to Paris*: đã đi và còn ở đó. Khi kể trải nghiệm, dùng **been**.\n\n> [!EXAMPLE] Ví dụ 1: Trò chơi \"Có hay chưa?\"\n> **Phong:** OK, my turn. **Have you ever sung** in front of 100 people?\n> **Emily:** Yes, I **have**! At my school. **Have you ever met** a famous person?\n> **Phong:** No, **never**. But my sister **has**. She**'s met** a soccer player at the airport.\n> **Emily:** Cool! **Have you ever fallen** asleep in a movie theater?\n> **Phong:** Yes, I have. Three times! The seats are too comfortable.\n> **Phân tích:** không ai nói khi nào, vì chỉ quan tâm có hay chưa. \"My sister has\" là cách nói gọn, khỏi lặp lại met a famous person.\n\n> [!EXAMPLE] Ví dụ 2: Sửa lỗi trong hồ sơ câu lạc bộ\n> **Bản nháp:** *I have went to many music festivals. I never have play in a band. My friend Vu have won a singing contest. Have you ever saw a live opera?*\n> **Bản sửa:** *I***'ve been** *to many music festivals.* **I've never played** *in a band. My friend Vu* **has won** *a singing contest. Have you ever* **seen** *a live opera?*\n> **Vì sao:** trải nghiệm dùng been; never đứng giữa have và phân từ; Vu đi với has; sau have you ever là phân từ seen, không phải quá khứ saw.\n\n> [!TIP] Góc nhìn Việt Nam\n> Tính đến ngày 21/12/2026, **52 phim Việt** của năm 2026 thu hơn **3.590 tỷ đồng** (theo số liệu của Moveek do TTXVN dẫn lại). Đây là đề tài dễ để luyện hiện tại hoàn thành: *I've seen three Vietnamese movies this year. I've never seen a horror movie. Have you ever cried at the movies?* Hỏi ba bạn cùng lớp và ghi lại ai xem nhiều nhất.\n> Nguồn: [VietnamPlus, ngày 22/12/2026](https://www.vietnamplus.vn/phim-viet-nam-2026-can-them-200-ty-dong-de-lap-ky-luc-doanh-thu-moi-post1156080.vnp)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i06_versus",
      "moduleId": "enb_m06",
      "itemType": "ARTICLE",
      "title": "Bài 12.2: Khi nào đổi từ \"I've seen\" sang \"I saw\"?",
      "summary": "Hiện tại hoàn thành và quá khứ đơn, tính từ nêu ý kiến, nghe chi tiết và nối âm.",
      "externalUrl": "https://www.youtube.com/watch?v=jwmKjgwlMk8",
      "contentText": "> Câu hỏi của bài: **\"I have seen that film last night\" nghe rất trôi, nhưng sai. Từ nào trong câu làm nó sai?**\n\nHọc xong bài này, bạn mở chuyện bằng hiện tại hoàn thành, kể chi tiết bằng quá khứ đơn và nêu ý kiến về phim, sách, buổi diễn *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 12B và 12C, trang 104 đến 107.*\n\n## 1. Một cửa mở, một cửa đóng\n\n| | Hiện tại hoàn thành | Quá khứ đơn |\n| :--- | :--- | :--- |\n| Thời gian | từ trước đến nay, không nói khi nào | đã xong, có thời điểm |\n| Từ đi kèm | ever, never, many times | yesterday, last night, in 2020, two days ago, when |\n| Ví dụ | I**'ve read** that book. | I **read** it **last year**. |\n| Câu hỏi | **Have** you **ever eaten** sushi? | **When did** you **eat** it? **Did** you **like** it? |\n\nĐó là lời đáp cho câu hỏi đầu bài: **last night** là thời điểm đã xong, nên phải nói *I* **saw** *that film last night*. Có thời điểm quá khứ rõ ràng thì không dùng have.\n\n**Hội thoại tự nhiên đi theo ba nhịp:**\n\n1. **Mở** bằng hiện tại hoàn thành: *Have you ever been to Hoi An?*\n2. **Trả lời** ngắn: *Yes, I have.*\n3. **Kể chi tiết** bằng quá khứ đơn: *I* **went** *there in March with my parents. It* **was** *beautiful.*\n\n> [!EXAMPLE] Ví dụ 1: Phỏng vấn một người lồng tiếng\n> **Host:** Our guest today is Lam. You don't know his face, but you **have heard** his voice! Lam, **have you ever met** a fan on the street?\n> **Lam:** Not really, but people **have recognized** my voice many times. Last month I **ordered** noodles, and the cook **said**, \"You're the robot from my son's favorite cartoon!\"\n> **Host:** Ha! What **did** you **do**?\n> **Lam:** I **said** \"Thank you\" in the robot voice. He **gave** me extra beef!\n> **Host:** **Have** you ever **lost** your voice?\n> **Lam:** Yes, once, in 2023. I **couldn't** work for two weeks. It **was** terrible.\n> **Phân tích:** mỗi lần có mốc thời gian (last month, in 2023) là chuyển ngay sang quá khứ đơn. Nhân vật là hư cấu.\n\n## 2. Nêu ý kiến\n\n| Rất tốt | Bình thường | Không tốt |\n| :--- | :--- | :--- |\n| amazing, excellent, great, fantastic | all right, not bad | terrible, awful, boring |\n| exciting, funny, moving, beautiful | strange, slow | annoying, silly |\n\n- **Đuôi -ing và -ed:** thứ gây cảm giác dùng -ing, người có cảm giác dùng -ed. *The movie was bor***ing***, so I was bor***ed**. Nói *I'm boring* là tự nhận mình tẻ nhạt!\n- **Ý kiến + lý do + ví dụ:** *I think the book was better* **because** *the characters were more interesting.* **For example**, …\n- **Đồng ý và không đồng ý:** *I agree. / Me too. / Really? I didn't like it. / I'm not sure I agree.*\n\n> [!EXAMPLE] Ví dụ 2: Sách hay phim hay hơn?\n> **Uyen:** **Have you read** \"The Blue House\"?\n> **Jack:** No, but I**'ve seen** the movie. I **saw** it last weekend. It was **amazing**!\n> **Uyen:** Really? I thought it was a little **boring**. The book was **much better**.\n> **Jack:** Why?\n> **Uyen:** **Because** in the book you understand the grandmother. In the movie, she only says ten words!\n> **Jack:** Good point. But the music was **beautiful**, and the ending was more **exciting**.\n> **Ghi chú khi nghe:** *Uyen: book better, grandmother. Jack: movie amazing, music, ending.* (Tên sách là giả định.)\n\n## 3. Nghe chi tiết khi các từ dính vào nhau\n\nTrong tiếng Anh nói, **phụ âm cuối nối sang nguyên âm đầu** của từ sau: *an‿apple, not‿at‿all, seen‿it, went‿out*. Vì vậy *I've seen‿it* nghe như \"I've see-nit\". Ba cách tập:\n\n- Nghe một câu trong video, dừng lại, viết ra, rồi bật lời để so.\n- Đánh dấu chỗ nối rồi đọc theo, nhanh dần.\n- Trước khi nghe, đọc câu hỏi và đoán **loại thông tin** cần bắt: số, tên, lý do hay ý kiến.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i06_invite",
      "moduleId": "enb_m06",
      "itemType": "ARTICLE",
      "title": "Bài 12.3: Viết lời mời và trả lời lời mời thế nào cho đủ thông tin?",
      "summary": "Năm phần của lời mời, nhận lời, từ chối, và dùng a, an, the hay không dùng gì.",
      "externalUrl": "https://www.youtube.com/watch?v=h6YojbMln1E",
      "contentText": "> Câu hỏi của bài: **bạn nhận tin: \"Party at my place Saturday! Come!\" Còn thiếu những thông tin nào?**\n\nHọc xong bài này, bạn viết được lời mời đủ năm phần, trả lời nhận hoặc từ chối kèm lý do, và chọn đúng mạo từ *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 12D, trang 108 và 109, và phần ôn tập trang 110, 111.*\n\n## 1. Lời mời có năm phần\n\n| Phần | Trả lời câu hỏi | Câu mẫu |\n| :--- | :--- | :--- |\n| 1. Chào | | Hi Suzy, |\n| 2. Lý do mời | What? | I'm having a party for my birthday. |\n| 3. Chi tiết | When? Where? | It's on Saturday at 7 p.m. at 12 Hoa Mai Street. |\n| 4. Mời và dặn dò | Would you like to…? | Would you like to come? You don't have to bring anything! |\n| 5. Xin trả lời và chào cuối | By when? | Let me know by Thursday. Hope to see you! |\n\nĐó là lời đáp cho câu hỏi đầu bài: thiếu **lý do, giờ, địa chỉ, hạn trả lời**. Người nhận phải hỏi lại bốn câu mới đi được.\n\n## 2. Trả lời: ba bước\n\n| | Nhận lời | Từ chối |\n| :--- | :--- | :--- |\n| 1. Cảm ơn | Thanks for the invitation! | Thank you so much for inviting me. |\n| 2. Trả lời | I'd love to come. | I'm really sorry, but I can't come. |\n| 3. Thêm một câu | Can I bring some fruit? | I have to work that night. Have a great party! |\n\n- **Would love to + động từ gốc:** *I'd love* **to come**, không nói *I'd love coming*.\n- **Lý do từ chối** chỉ cần một câu thật và ngắn. Kể quá dài nghe như bịa.\n\n> [!EXAMPLE] Ví dụ 1: Thư mời và hai thư trả lời\n> *\"Hi everyone,*\n> *Our team has finished the project, so we're going to have* **a** *small party! It's* **on Friday at 6 p.m.** *at* **the** *Korean restaurant next to* **the** *post office. Would you like to join us? You don't have to pay, but please tell me* **by Wednesday** *because I have to book* **a** *table.*\n> *See you soon, Nhu\"*\n> **Nhận lời:** *\"Hi Nhu, Thanks for the invitation. I'd love to come! I'm going to be ten minutes late because I finish work at six. Is that OK? Tri\"*\n> **Từ chối:** *\"Dear Nhu, Thank you for inviting me. I'm sorry, but I can't come. I have to take my mother to* **the** *airport on Friday evening. Have a wonderful time! Bella\"*\n> **Kiểm tra:** đủ lý do, thời gian, nơi chốn, chi phí, hạn trả lời. Thư này dùng luôn hiện tại hoàn thành (has finished) và have to đã học.\n\n## 3. A, an, the hay không có gì?\n\n| Dùng | Khi nào | Ví dụ |\n| :--- | :--- | :--- |\n| **a / an** | nhắc lần đầu, một trong nhiều cái | I'm having **a** party. She's **an** artist. |\n| **the** | cả hai đều biết là cái nào, hoặc chỉ có một | **The** party is on Friday. **the** sun, **the** best movie |\n| **the** | nơi quen thuộc trong thành phố | go to **the** movies, **the** bank, **the** airport |\n| **không** | nói chung với số nhiều hoặc không đếm được | I love music. Dogs are friendly. |\n| **không** | bữa ăn, tên người, đa số tên nước và thành phố | have dinner, Vietnam, Hue (nhưng **the** USA, **the** UK) |\n| **không** | một số cụm cố định | go home, at work, in bed, go to school |\n\n**Mẹo kể chuyện:** lần đầu dùng *a*, từ lần thứ hai dùng *the*. *I saw* **a** *movie and* **a** *play.* **The** *movie was great, but* **the** *play was boring.*\n\n> [!EXAMPLE] Ví dụ 2: Sửa mạo từ trong một tin nhắn\n> **Bản nháp:** *I went to party last night. A party was at an beach. We had the dinner and listened to the music. I love the music! After that I went to home.*\n> **Bản sửa:** *I went to* **a** *party last night.* **The** *party was at* **the** *beach. We had dinner and listened to music. I love music! After that, I went home.*\n> **Vì sao:** party nhắc lần đầu dùng a, lần sau dùng the; beach bắt đầu bằng phụ âm và là nơi quen thuộc; bữa ăn và music nói chung không có mạo từ; go home không có to.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Have + thời điểm quá khứ:** *I have been there last year* sai, phải là *I* **went** *there last year*.\n> **Lẫn quá khứ và phân từ:** *I've saw, I've went* sai, phải là *I've* **seen***, I've* **been**.\n> **Bored và boring:** *I'm boring in class* sai nghĩa, phải là *I'm* **bored** *in class*.\n> **The với ý nói chung:** *I like the dogs* là mấy con chó cụ thể. Thích chó nói chung là *I like dogs*.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Viết quá khứ phân từ: *see, eat, meet, take, win, visit*\n2. Chọn dạng đúng: *(Have you ever been / Did you ever been) to Da Lat? Yes, I (have been / went) there in May. It (has been / was) cold.*\n3. Điền *a, an, the* hoặc –: *We saw ...... opera on Sunday. ...... opera was three hours long! After that we had ...... dinner at home.*\n4. Viết một lời mời đủ năm phần, gửi cho một bạn cùng lớp và nhờ bạn viết thư trả lời. Đây có thể là một bài trong hồ sơ bốn kỹ năng.\n\n*Đáp án: (1) seen, eaten, met, taken, won, visited. (2) Have you ever been; went; was. (3) an, The, –. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Present perfect](https://learnenglish.britishcouncil.org/free-resources/grammar/english-grammar-reference/present-perfect).\n- [British Council LearnEnglish: Adjectives ending in -ed and -ing](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/adjectives-ending-ed-ing).\n- [British Council LearnEnglish: Articles: a, an, the](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2-grammar/articles-a-an-the).\n- [British Council, YouTube: How to write a restaurant review](https://www.youtube.com/watch?v=z_8BBCg9cNw).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i06_fc",
      "moduleId": "enb_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 12: Enjoy yourself! (10 thẻ)",
      "summary": "Hiện tại hoàn thành, trải nghiệm, ý kiến, lời mời và mạo từ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enb_fc06_1",
            "front": "Hỏi bạn đã từng xem opera chưa",
            "back": "Have you ever seen an opera?"
          },
          {
            "id": "enb_fc06_2",
            "front": "Quá khứ phân từ của: see, eat, meet, go",
            "back": "seen, eaten, met, been / gone"
          },
          {
            "id": "enb_fc06_3",
            "front": "She's been to Paris và She's gone to Paris khác nhau thế nào?",
            "back": "been: đã đến và đã về. gone: còn ở đó"
          },
          {
            "id": "enb_fc06_4",
            "front": "Sửa: I have seen it yesterday.",
            "back": "I saw it yesterday."
          },
          {
            "id": "enb_fc06_5",
            "front": "Từ nào báo hiệu quá khứ đơn?",
            "back": "yesterday, last week, in 2020, two days ago"
          },
          {
            "id": "enb_fc06_6",
            "front": "Boring và bored khác nhau thế nào?",
            "back": "boring: thứ gây chán. bored: người thấy chán"
          },
          {
            "id": "enb_fc06_7",
            "front": "Năm phần của một lời mời",
            "back": "chào, lý do, chi tiết, mời, xin trả lời"
          },
          {
            "id": "enb_fc06_8",
            "front": "Nhận lời mời",
            "back": "Thanks for the invitation. I'd love to come!"
          },
          {
            "id": "enb_fc06_9",
            "front": "Từ chối lời mời một cách lịch sự",
            "back": "I'm really sorry, but I can't come. I have to work."
          },
          {
            "id": "enb_fc06_10",
            "front": "Khi nào dùng a, khi nào dùng the?",
            "back": "a: nhắc lần đầu. the: cả hai đều biết cái nào"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i06_quiz",
      "moduleId": "enb_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 12: Enjoy yourself! (10 câu • 12 phút)",
      "summary": "Kiểm tra hiện tại hoàn thành, quá khứ đơn, ý kiến, lời mời, mạo từ và đọc hiểu.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "enb_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Have you ever ...... a famous person?",
            "options": [
              {
                "id": "a",
                "text": "met"
              },
              {
                "id": "b",
                "text": "meet"
              },
              {
                "id": "c",
                "text": "meeting"
              },
              {
                "id": "d",
                "text": "meets"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sau have you ever là quá khứ phân từ: meet, met, met.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "enb_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Nơi nào trưng bày tranh?",
            "options": [
              {
                "id": "a",
                "text": "a stadium"
              },
              {
                "id": "b",
                "text": "an art gallery"
              },
              {
                "id": "c",
                "text": "a concert hall"
              },
              {
                "id": "d",
                "text": "an opera house"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Art gallery là phòng tranh. Stadium là sân vận động, concert hall là phòng hòa nhạc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "enb_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: She ...... never eaten snails.",
            "options": [
              {
                "id": "a",
                "text": "have"
              },
              {
                "id": "b",
                "text": "is"
              },
              {
                "id": "c",
                "text": "has"
              },
              {
                "id": "d",
                "text": "did"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "She đi với has trong hiện tại hoàn thành.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "enb_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "I have watched a play last night."
              },
              {
                "id": "b",
                "text": "I have watch a play last night."
              },
              {
                "id": "c",
                "text": "I did watched a play last night."
              },
              {
                "id": "d",
                "text": "I watched a play last night."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Last night là thời điểm đã xong nên dùng quá khứ đơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "enb_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: The show was three hours long and very slow. We were really .......",
            "options": [
              {
                "id": "a",
                "text": "boring"
              },
              {
                "id": "b",
                "text": "bored"
              },
              {
                "id": "c",
                "text": "excited"
              },
              {
                "id": "d",
                "text": "exciting"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "We là người có cảm giác nên dùng -ed. The show was boring, we were bored.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "enb_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I bought ...... jacket and ...... shoes yesterday, but ...... jacket is too small.",
            "options": [
              {
                "id": "a",
                "text": "a / some / the"
              },
              {
                "id": "b",
                "text": "the / a / a"
              },
              {
                "id": "c",
                "text": "a / a / the"
              },
              {
                "id": "d",
                "text": "some / the / a"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Jacket nhắc lần đầu dùng a, lần hai dùng the. Shoes là số nhiều nên dùng some.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "enb_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: Would you like to come to the concert with us? B: ......",
            "options": [
              {
                "id": "a",
                "text": "Yes, I have."
              },
              {
                "id": "b",
                "text": "I liked it very much."
              },
              {
                "id": "c",
                "text": "It was amazing."
              },
              {
                "id": "d",
                "text": "I'd love to! What time does it start?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Lời mời Would you like to…? được nhận bằng I'd love to.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "enb_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: Have you ever been to Sa Pa? B: Yes, I have. ......",
            "options": [
              {
                "id": "a",
                "text": "I've been there last winter with my cousin."
              },
              {
                "id": "b",
                "text": "I go there last winter with my cousin."
              },
              {
                "id": "c",
                "text": "I went there last winter with my cousin."
              },
              {
                "id": "d",
                "text": "I'm going there last winter with my cousin."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đã có last winter thì kể chi tiết bằng quá khứ đơn: I went.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "enb_q06_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Dear Kim, Thanks for the invitation to your graduation party. I'm really sorry, but I can't come because I'm going to be in Singapore that week. Let's have lunch when I get back! Paul\" Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Paul wants to meet Kim later."
              },
              {
                "id": "b",
                "text": "Paul is going to come to the party."
              },
              {
                "id": "c",
                "text": "Kim is going to travel to Singapore."
              },
              {
                "id": "d",
                "text": "Paul has never been invited."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Paul từ chối dự tiệc nhưng rủ Kim ăn trưa khi về.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 12"
          },
          {
            "id": "enb_q06_10",
            "type": "SINGLE_CHOICE",
            "content": "Lời mời nào có đủ thông tin nhất?",
            "options": [
              {
                "id": "a",
                "text": "Come to my party! It's going to be great!"
              },
              {
                "id": "b",
                "text": "I'm having dinner for my birthday on Sunday at 7 at Pho Hoa. Can you tell me by Friday?"
              },
              {
                "id": "c",
                "text": "Would you like to have dinner some time?"
              },
              {
                "id": "d",
                "text": "I'm having a party on Saturday. Bring your friends!"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu này có lý do, ngày, giờ, nơi và hạn trả lời.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 12"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i06_portfolio",
      "moduleId": "enb_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, cá nhân: Hồ sơ bốn kỹ năng",
      "summary": "Tuần 1 đến 6: hai bài viết, một bản ghi âm, nhật ký nghe, bài đọc thật và kế hoạch học tiếp.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để tra từ và chỉ ra lỗi. Câu chữ và giọng nói phải là của bạn. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã sửa những gì.\n\n## Yêu cầu\n\nLàm cá nhân, trong tuần 1 đến tuần 6. Lập một **hồ sơ bốn kỹ năng** cho thấy bạn dùng được tiếng Anh A2 *(CLO1, CLO2, CLO4, CLO7, CLO9)*:\n\n1. **Viết:** hai bài viết, mỗi bài 80 đến 100 từ. Chọn hai trong ba đề: *A story about a problem I had* (Bài 8.3), *A person I admire* (Bài 10.3), *An invitation and a reply* (Bài 12.3). Nộp cả bản nháp đầu và bản đã sửa.\n2. **Nói:** một bản ghi âm 90 đến 120 giây: một trải nghiệm bạn đã có (mở bằng hiện tại hoàn thành, kể bằng quá khứ đơn, theo Bài 12.2) và một kế hoạch sắp tới (be going to). Không đọc từ giấy.\n3. **Nghe:** chọn ba video của khóa. Với mỗi video, ghi ý chính bằng một câu tiếng Anh và ba từ mới kèm câu ví dụ của bạn.\n4. **Đọc:** chọn một thực đơn, bài báo ngắn hoặc trang web khách sạn bằng tiếng Anh có thật, chụp lại và viết ba câu hỏi kèm đáp án cho bạn cùng lớp.\n5. **Nhìn lại:** 60 từ tiếng Anh hoặc tiếng Việt: kỹ năng nào tiến bộ nhất, kỹ năng nào còn yếu, kế hoạch 12 tuần tới (Bài 13.3).\n\n**Trước khi nộp, hãy tự kiểm tra:** đã đọc lại ba lượt chưa (một lượt cho thì, một lượt cho s và mạo từ, một lượt cho chính tả), bản ghi âm có nghe rõ không, tên và hình của người khác đã được họ đồng ý chưa.\n\n**Cách nộp:** gom vào một thư mục trực tuyến và dán đường dẫn (cho phép xem). Đừng đưa số điện thoại, địa chỉ nhà hay giấy tờ cá nhân vào bài.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Viết",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Đủ phần theo mẫu của bài đã chọn, dùng đúng quá khứ, so sánh hoặc mạo từ, có bản nháp và bản sửa."
          },
          {
            "criterion": "Nói",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Nói tự nhiên, không đọc, người nghe hiểu được, có một trải nghiệm và một kế hoạch."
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
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i07_pitch",
      "moduleId": "enb_m07",
      "itemType": "ARTICLE",
      "title": "Bài 13.1: Thuyết phục người nghe chọn sản phẩm của mình bằng tiếng Anh A2 thế nào?",
      "summary": "Các mốc dự án, bài nói kể chuyện, so sánh với lựa chọn khác, bằng chứng từ người dùng và dùng AI đúng cách.",
      "externalUrl": "https://www.youtube.com/watch?v=bw5tzcoEG88",
      "contentText": "> Câu hỏi của bài: **ở khóa Anh văn cấp độ 1, bạn chỉ cần giới thiệu sản phẩm. Lần này người nghe hỏi: \"Why is it better than the one I have?\" Bạn trả lời bằng gì?**\n\nHọc xong bài này, bạn dựng được bài nói có chuyện kể, so sánh và bằng chứng, chia việc theo mốc và dùng AI trong giới hạn cho phép *(CLO3, CLO5, CLO6, CLO8)*.\n\n*Bám theo các buổi trực tuyến về dự án ở tuần 2, 3, 5 và 6 của đề cương.*\n\n## 1. Các mốc của dự án\n\n| Tuần | Việc | Kết quả phải có |\n| :---: | :--- | :--- |\n| 2 | Nghe giới thiệu dự án, lập nhóm | Ba ý tưởng, mỗi ý một câu |\n| 3 | Báo cáo ngắn, theo dõi tiến độ | Năm câu trả lời phỏng vấn, bảng phân công |\n| 4 | Làm bản mẫu | Bản mẫu và bảng so sánh |\n| 5 | Nộp và góp ý bản mẫu | Ba điều sẽ sửa |\n| 6 | Tổng duyệt | Bài nói đúng giờ |\n| 7 | Thuyết trình (30%) | Bài nói và hỏi đáp |\n\n**Nếu bạn đã học Anh văn cấp độ 1:** hãy chọn sản phẩm mới, hoặc nâng cấp sản phẩm cũ và nói rõ nó đã **thay đổi** thế nào. Bài lần này dài hơi hơn vì bạn có thêm quá khứ, so sánh và kế hoạch tương lai.\n\n## 2. Khung bài: chuyện, sản phẩm, so sánh, bằng chứng, kế hoạch, lời mời\n\n| Phần | Trả lời câu hỏi | Ngữ pháp của khóa này |\n| :--- | :--- | :--- |\n| 1. Story | What happened to a real person? | simple past, sequencers (Unit 8) |\n| 2. Product | What is it? | much, many, a few (Unit 7) |\n| 3. Comparison | Why is it better? | comparatives, superlatives (Unit 10) |\n| 4. Evidence | Who has tried it? What did they say? | present perfect, simple past (Unit 12) |\n| 5. Plan | What are you going to do next? | be going to, have to (Unit 11) |\n| 6. Invitation | What do you want us to do? | Why don't you, Would you like to (Unit 9, 12) |\n\nĐó là lời đáp cho câu hỏi đầu bài: trả lời bằng **một so sánh cụ thể** và **một bằng chứng**. *It's lighter than a normal bottle. We asked ten students, and eight wanted one.* Đừng chỉ nói *It's very good*.\n\n> [!EXAMPLE] Ví dụ 1: Bài mẫu: túi đi mưa RainPal\n> *\"Good morning!* **Last June***, our friend Hieu* **rode** *his motorcycle home in heavy rain. His laptop* **got** *wet, and he* **lost** *all his homework.* **Has** *this ever* **happened** *to you?*\n> *This is* **RainPal***. It's a thin cover for your bag, with* **a few** *simple parts and* **no** *batteries.* **Look at the table.** *A plastic bag is* **cheaper***, but it breaks easily. A waterproof bag is* **stronger***, but it's* **much more expensive***. RainPal is* **the lightest** *of the three.*\n> *We* **have tested** *it with ten students. Eight of them* **said** *their books* **were** *dry. Two* **had** *a problem with the size, so we***'re going to make** *a bigger one.*\n> *It's 90,000 dong.* **Why don't you try** *it after the talk? Thank you!\"*\n> **Nhận xét:** nhóm nói thật cả điểm chưa tốt (hai người gặp vấn đề) và cách sẽ sửa. Điều đó làm người nghe tin hơn. Sản phẩm và số liệu là giả định.\n\n## 3. Bảng so sánh và hình ảnh\n\n- **Tối đa ba lựa chọn, ba tiêu chí** (giá, trọng lượng, thời gian dùng). Nhiều hơn thì người nghe không kịp đọc.\n- **Dẫn mắt người nghe:** *Look at the first line. As you can see, … The most important number here is…*\n- **Công bằng:** so sánh với **loại sản phẩm** (a normal bottle, a plastic bag), không chê tên một công ty có thật.\n\n## 4. Dùng AI đúng mức\n\nTrong Bài tập 1 và 2, AI được phép hỗ trợ (AI-1). Hãy thử ba câu lệnh: *\"Ask me five questions about my product. Use A2 English.\" \"Find grammar mistakes in this text, but don't rewrite it.\" \"Give me ten short product names.\"* Mọi con số do AI đưa ra phải kiểm tra lại, và câu trả lời phỏng vấn phải là của **người thật**. Khi đứng trước lớp thì không dùng AI (AI-0).",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i07_signpost",
      "moduleId": "enb_m07",
      "itemType": "ARTICLE",
      "title": "Bài 13.2: Dẫn người nghe đi hết bài và xử lý câu hỏi khó thế nào?",
      "summary": "Câu dẫn đường, chuyển người nói, câu hỏi khó, sửa lỗi khi đang nói và tổng duyệt.",
      "externalUrl": "https://www.youtube.com/watch?v=dHq73ZVbjv4",
      "contentText": "> Câu hỏi của bài: **bạn đang nói thì nhận ra mình vừa đọc sai giá: 19,000 thay vì 90,000 đồng. Dừng lại, lờ đi hay sửa? Sửa bằng câu nào?**\n\nHọc xong bài này, bạn dùng câu dẫn đường, chuyển lời cho bạn cùng nhóm, trả lời câu hỏi khó một cách trung thực và tự sửa lỗi *(CLO3, CLO5, CLO6, CLO7)*.\n\n## 1. Câu dẫn đường\n\nNgười đọc sách có thể lật lại, người nghe thì không. **Câu dẫn đường** cho họ biết mình đang ở đâu trong bài.\n\n| Lúc | Câu dùng được |\n| :--- | :--- |\n| Nêu dàn ý | We're going to talk about three things: the problem, our product and the price. |\n| Sang ý mới | That was the problem. **Now let's look at** the product. |\n| Nhấn mạnh | **The most important thing is** the weight. |\n| Cho ví dụ | **For example,** Hieu used it every day in July. |\n| Chuyển người nói | **Now Thuy is going to tell you about** the price. — Thanks, Hieu. |\n| Kết | **To finish,** remember one thing: a dry bag is a happy bag! |\n\n**Quy tắc 3 bước:** nói cho họ biết bạn sẽ nói gì, nói điều đó, rồi nhắc lại điều chính. Ba lần nghe cùng một ý giúp người nghe nhớ, nhất là khi tiếng Anh không phải tiếng mẹ đẻ của họ.\n\n## 2. Tự sửa khi đang nói\n\nĐó là lời đáp cho câu hỏi đầu bài: **sửa ngay và ngắn gọn**, vì giá là thông tin quan trọng. *Sorry, I mean* **ninety** *thousand dong.* Rồi nói tiếp. Còn lỗi ngữ pháp nhỏ mà ai cũng hiểu thì bỏ qua.\n\n- **Sửa thông tin:** *Sorry, I mean… / Let me say that again.*\n- **Quên từ:** *It's a kind of… / It's the thing you use to…*\n- **Máy hỏng:** *The video doesn't work, so I'm going to tell you about it.*\n\n## 3. Bốn loại câu hỏi khó\n\n| Loại | Ví dụ | Cách đáp |\n| :--- | :--- | :--- |\n| Hỏi điều bạn không biết | How many can you sell in a year? | I don't know yet, but we're going to ask 50 people next month. |\n| Phản đối | It's more expensive than a plastic bag! | You're right. But you have to buy a new plastic bag every week. |\n| Hỏi quá dài | (…) | Sorry, that's two questions. Can I answer the first one? |\n| Ngoài đề | Do you like rainy days? | Ha, not really! Do you have a question about RainPal? |\n\nCông thức cho câu phản đối: **đồng ý một phần + but + lý do**. Đừng tranh thắng. Người nghe nhớ thái độ của bạn lâu hơn nhớ con số.\n\n> [!EXAMPLE] Ví dụ 1: Hỏi đáp về RainPal\n> **Listener 1:** I already have a raincoat. Why do I have to buy this?\n> **Thuy:** Good question. **You don't have to!** But a raincoat covers you, not your bag. RainPal is for your laptop and your books.\n> **Listener 2:** Have you tested it in very strong wind?\n> **Hieu:** Sorry, **do you mean** when I ride fast?\n> **Listener 2:** Yes.\n> **Hieu:** **No, we haven't.** That's a really good idea. We're going to test it next week.\n> **Vì sao hai câu trả lời đều tốt:** Thuy không ép mua mà nêu khác biệt. Hieu kiểm tra lại câu hỏi, nói thật là chưa thử và hứa một việc cụ thể.\n\n## 4. Tổng duyệt có chấm điểm\n\n> [!EXAMPLE] Ví dụ 2: Phiếu chấm chéo giữa hai nhóm\n> **1. Content (20):** có so sánh và bằng chứng chưa?\n> **2. Structure and visuals (20):** nghe được câu dẫn đường không, bảng có dễ đọc không?\n> **3. Presentation skills (20):** có nhìn người nghe không?\n> **4. Language (20):** hiểu được không cần hỏi lại không?\n> **5. Time (5) + Questions (5) + Teamwork (10)**\n> **Cách dùng:** hai nhóm chấm nhau trước buổi thật, mỗi mục viết một điều tốt và một điều cần sửa. Tổng 20 + 20 + 20 + 20 + 5 + 5 + 10 = 100, đúng như rubric của đề cương.\n\n**Lịch sự trong lớp:** đến đúng giờ, tắt chuông điện thoại, vỗ tay cho mọi nhóm, và chỉ quay phim khi người ta đồng ý.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i07_toeic2",
      "moduleId": "enb_m07",
      "itemType": "ARTICLE",
      "title": "Bài 13.3: Từ A2 tiến lên TOEIC, nên luyện phần nào trước?",
      "summary": "Bẫy ở Part 2, mẹo Part 5 và 6, đọc Part 7, chia thời gian và kế hoạch 12 tuần.",
      "externalUrl": "https://www.youtube.com/watch?v=Q2u00kkorSQ",
      "contentText": "> Câu hỏi của bài: **bài đọc TOEIC có 100 câu trong 75 phút. Nếu bạn dùng 30 phút cho 46 câu của Part 5 và 6, còn lại bao nhiêu phút cho 54 câu Part 7?**\n\nHọc xong bài này, bạn nhận ra bẫy thường gặp, nối ngữ pháp Unit 7 đến 12 với từng phần thi, chia được thời gian và lập kế hoạch tự học 12 tuần *(CLO1, CLO2, CLO9)*.\n\nCấu trúc bảy phần của bài thi đã có ở khóa Anh văn cấp độ 1. Bài này đi vào **cách làm**.\n\n## 1. Part 2: ba cái bẫy\n\nPart 2 có 25 câu hỏi đáp ngắn, chỉ nghe, không có chữ trên đề. Câu sai thường rơi vào ba bẫy:\n\n| Bẫy | Bạn nghe | Câu sai | Câu đúng |\n| :--- | :--- | :--- | :--- |\n| Âm giống nhau | When does the **train** leave? | It's going to **rain**. | In ten minutes. |\n| Sai loại thông tin | **Where** did you buy it? | Last Friday. | At the market. |\n| Yes/No cho câu có từ để hỏi | **Who** taught the class? | Yes, she did. | Ms. Rivera. |\n\n**Câu đáp gián tiếp** là loại khó nhất: *Did you finish the report? — I had to help a customer.* Không có Yes hay No, nhưng nghĩa là chưa xong.\n\n## 2. Part 5 và 6: ngữ pháp bạn vừa học\n\n| Dấu hiệu trong câu | Nghĩ đến | Unit |\n| :--- | :--- | :---: |\n| yesterday, last, ago, in 2020 | quá khứ đơn | 8 |\n| than | so sánh hơn | 10 |\n| the … in / of | so sánh nhất | 10 |\n| ever, never | hiện tại hoàn thành | 12 |\n| next week, in two days | be going to | 11 |\n| want, plan, decide, hope | to + động từ gốc | 9 |\n| danh từ có s hay không | many / much, a few / a little | 7 |\n\n> [!EXAMPLE] Ví dụ 1: Bốn câu mẫu và cách nghĩ\n> **(1)** *The new office is ...... than the old one.* → (A) large (B) **larger** (C) largest (D) more large\n> Thấy than là so sánh hơn. Large một âm tiết nên thêm -r.\n> **(2)** *Ms. Ortiz ...... the manager two weeks ago.* → (A) meets (B) **met** (C) has met (D) is meeting\n> Ago là quá khứ đơn. Has met bị loại vì đã có thời điểm.\n> **(3)** *We plan ...... a second store in May.* → (A) open (B) opening (C) **to open** (D) opened\n> Plan đi với to + động từ gốc.\n> **(4)** *There isn't ...... information on the website.* → (A) many (B) a few (C) **much** (D) some\n> Information không đếm được, câu phủ định, nên dùng much.\n\nCác câu trên do ban biên tập tự soạn để luyện tập, không phải câu của đề thi thật.\n\n## 3. Part 7 và cách chia thời gian\n\nLời đáp cho câu hỏi đầu bài: 75 − 30 = **45 phút** cho 54 câu, tức 45 × 60 / 54 = **50 giây** một câu, kể cả đọc bài. Rất gấp. Nếu làm Part 5 và 6 trong 20 phút, bạn có 55 phút, tức khoảng 61 giây một câu.\n\n1. **Đọc câu hỏi trước**, gạch từ khóa.\n2. **Đọc quét** tìm chỗ đó, rồi **đọc kỹ** hai ba câu quanh nó (Bài 11.3).\n3. **Tìm từ cùng nghĩa:** *cheap* trong câu hỏi, *not expensive* trong bài.\n4. **Quá một phút** mà chưa ra thì chọn câu hợp lý nhất, đánh dấu và đi tiếp.\n\n> Nguồn: [ETS](https://www.ets.org/toeic/about/listening-reading.html), [IIBC](https://www.iibc-global.org/english/toeic/test/lr/about/format.html), xem tháng 12/2026. Thể lệ có thể đổi, hãy xem trang chính thức trước khi đăng ký.\n\n> [!TIP] Góc nhìn Việt Nam\n> Trong bảng EF English Proficiency Index 2026, điểm **đọc** của Việt Nam là 532 còn điểm **nghe** là 440, cách nhau 92 điểm. Người làm bài kiểm tra này là người tự chọn tham gia, nên số liệu không đại diện cho mọi người Việt. Nhưng nếu bạn cũng đọc khá hơn nghe, hãy dành **nửa thời gian tự học cho nghe**, bắt đầu từ Part 2 vì câu ngắn.\n> Nguồn: [EF EPI 2026, Vietnam fact sheet](https://www.ef.com/assetscdn/WIBIwq6RdJvcD9bc8RMd/cefcom-epi-site/fact-sheets/2026/ef-epi-fact-sheet-vietnam-english.pdf)\n\n## 4. Kế hoạch 12 tuần sau khóa học\n\n> [!EXAMPLE] Ví dụ 2: Kế hoạch của Tien\n> **Tuần 1 đến 4:** ôn Unit 7 đến 12, mỗi tuần làm lại hai quiz; 10 câu Part 2 mỗi ngày.\n> **Tuần 5 đến 8:** 30 câu Part 5 trong 10 phút, ba lần một tuần; ghi lỗi vào sổ.\n> **Tuần 9 đến 12:** mỗi tuần một nửa đề có bấm giờ, xem lại lỗi trong ngày.\n> **Đo tiến bộ:** ghi số câu đúng mỗi tuần. Từ 14/30 lên 21/30 ở Part 5 là tăng từ khoảng 47% lên 70%. (Con số minh họa.)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Chọn câu vì có từ nghe giống:** *train* và *rain*, *copy* và *coffee*. Hãy nghe nghĩa cả câu.\n> **Dịch cả câu ở Part 5:** nhìn bốn lựa chọn và dấu hiệu quanh chỗ trống trước, nhiều câu không cần dịch.\n> **Bài thuyết trình chỉ khen:** thiếu so sánh và bằng chứng thì mất điểm nội dung.\n> **Một người nói hết:** rubric có 10 điểm cho làm việc nhóm và 5 điểm cho thời gian.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Viết ba câu so sánh sản phẩm của nhóm bạn với hai lựa chọn khác, trong đó có một câu so sánh nhất.\n2. Một người nói: *Your app is slower than my notebook!* Viết câu đáp theo công thức *You're right. But…*\n3. Chọn câu đáp đúng: *How long did the meeting take? (A) In room 5. (B) About an hour. (C) Yes, it did.*\n4. Lập bảng kế hoạch 12 tuần của riêng bạn và đưa vào hồ sơ bốn kỹ năng.\n\n*Đáp án: (1) Bài mở. (2) Gợi ý: You're right. But the app never forgets your homework. (3) B. (4) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [ETS: TOEIC Listening and Reading Test](https://www.ets.org/toeic/about/listening-reading.html).\n- [IIBC: TOEIC Listening & Reading format](https://www.iibc-global.org/english/toeic/test/lr/about/format.html).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i07_fc",
      "moduleId": "enb_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Dự án và luyện thi: Project and TOEIC (8 thẻ)",
      "summary": "Câu dẫn đường, trả lời câu hỏi khó, dấu hiệu ngữ pháp và chiến lược làm bài.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "enb_fc07_1",
            "front": "Sáu phần của bài nói thuyết phục",
            "back": "Story, Product, Comparison, Evidence, Plan, Invitation"
          },
          {
            "id": "enb_fc07_2",
            "front": "Chuyển sang ý mới trong bài nói",
            "back": "Now let's look at ..."
          },
          {
            "id": "enb_fc07_3",
            "front": "Chuyển lời cho bạn cùng nhóm",
            "back": "Now Thuy is going to tell you about the price."
          },
          {
            "id": "enb_fc07_4",
            "front": "Sửa một con số vừa nói sai",
            "back": "Sorry, I mean ninety thousand dong."
          },
          {
            "id": "enb_fc07_5",
            "front": "Đáp lại một ý phản đối",
            "back": "You're right. But ..."
          },
          {
            "id": "enb_fc07_6",
            "front": "Ba cái bẫy của TOEIC Part 2",
            "back": "âm giống nhau, sai loại thông tin, Yes/No cho câu có từ để hỏi"
          },
          {
            "id": "enb_fc07_7",
            "front": "Than, ago, never: mỗi từ báo hiệu ngữ pháp gì?",
            "back": "so sánh hơn; quá khứ đơn; hiện tại hoàn thành"
          },
          {
            "id": "enb_fc07_8",
            "front": "Part 5 và 6 nên xong trong khoảng bao lâu?",
            "back": "Khoảng 20 phút, để Part 7 còn 55 phút"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i07_quiz",
      "moduleId": "enb_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Dự án và luyện thi: Project and TOEIC (8 câu • 10 phút)",
      "summary": "Kiểm tra bài nói thuyết phục, câu dẫn đường, trả lời câu hỏi và chiến lược TOEIC.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "enb_q07_1",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào báo cho người nghe biết bạn đang chuyển sang phần mới?",
            "options": [
              {
                "id": "a",
                "text": "Thank you for listening."
              },
              {
                "id": "b",
                "text": "Sorry, I mean fifty."
              },
              {
                "id": "c",
                "text": "Now let's look at the price."
              },
              {
                "id": "d",
                "text": "It's a kind of bag."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Now let's look at… là câu dẫn đường khi chuyển ý.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enb_q07_2",
            "type": "SINGLE_CHOICE",
            "content": "Người nghe hỏi một điều nhóm bạn chưa biết. Câu trả lời nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "We don't know yet, but we're going to test it next week."
              },
              {
                "id": "b",
                "text": "That's a bad question."
              },
              {
                "id": "c",
                "text": "Yes, of course. Everything is perfect."
              },
              {
                "id": "d",
                "text": "Next question, please."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nói thật và nêu việc sẽ làm giúp người nghe tin bạn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enb_q07_3",
            "type": "SINGLE_CHOICE",
            "content": "Bạn vừa nói nhầm giá sản phẩm. Nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Start the whole talk again."
              },
              {
                "id": "b",
                "text": "Say \"Sorry, I mean ninety thousand\" and go on."
              },
              {
                "id": "c",
                "text": "Say nothing and hope nobody noticed."
              },
              {
                "id": "d",
                "text": "Ask a listener to say the price."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giá là thông tin quan trọng nên cần sửa ngay và ngắn gọn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enb_q07_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào thuyết phục nhất vì có so sánh và bằng chứng?",
            "options": [
              {
                "id": "a",
                "text": "Our lamp is very, very good."
              },
              {
                "id": "b",
                "text": "Everyone in the world loves our lamp."
              },
              {
                "id": "c",
                "text": "Please buy our lamp because we worked hard."
              },
              {
                "id": "d",
                "text": "Our lamp is smaller than a phone, and nine of ten testers liked it."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Câu này có so sánh hơn (smaller than) và số người đã thử. Các câu còn lại chỉ khen hoặc nói quá.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enb_q07_5",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: The report was ...... than we expected.",
            "options": [
              {
                "id": "a",
                "text": "long"
              },
              {
                "id": "b",
                "text": "longest"
              },
              {
                "id": "c",
                "text": "more long"
              },
              {
                "id": "d",
                "text": "longer"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Than báo hiệu so sánh hơn, long một âm tiết nên thêm -er.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enb_q07_6",
            "type": "SINGLE_CHOICE",
            "content": "TOEIC Part 2. Bạn nghe: \"Where did you leave the keys?\" Câu đáp nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Yes, I did."
              },
              {
                "id": "b",
                "text": "At nine o'clock."
              },
              {
                "id": "c",
                "text": "On your desk."
              },
              {
                "id": "d",
                "text": "I leave tomorrow."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Where cần nơi chốn. I leave tomorrow là bẫy lặp lại từ leave.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enb_q07_7",
            "type": "SINGLE_CHOICE",
            "content": "TOEIC Part 2. Bạn nghe: \"Are you coming to the meeting?\" Câu đáp nào hợp lý, dù không có Yes hay No?",
            "options": [
              {
                "id": "a",
                "text": "I have to finish this report first."
              },
              {
                "id": "b",
                "text": "The meeting room is blue."
              },
              {
                "id": "c",
                "text": "I came by bus."
              },
              {
                "id": "d",
                "text": "It was very long."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đây là câu đáp gián tiếp: còn báo cáo phải làm nên chưa đến được ngay.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "enb_q07_8",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"The Green Line is closed on Sunday. Passengers can take bus 14, which leaves every ten minutes. Tickets for the Green Line are good on the bus, too.\" Hành khách có vé Green Line phải làm gì vào Chủ nhật?",
            "options": [
              {
                "id": "a",
                "text": "Buy a new ticket for the bus."
              },
              {
                "id": "b",
                "text": "Take bus 14 with the same ticket."
              },
              {
                "id": "c",
                "text": "Wait ten minutes for the train."
              },
              {
                "id": "d",
                "text": "Walk to the Green Line station."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tuyến Green Line đóng, xe buýt 14 thay thế và vé cũ vẫn dùng được (good on the bus, too).",
            "difficulty": "Vận dụng",
            "chapterCategory": "Dự án và luyện thi"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i07_present",
      "moduleId": "enb_m07",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 3, thuyết trình nhóm (30%): Thuyết phục người nghe về một sản phẩm",
      "summary": "Tuần 7: trình bày và trả lời câu hỏi, chấm theo rubric thuyết trình nhóm của đề cương.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-0 (không dùng AI khi trình bày và trả lời câu hỏi).** Phần chuẩn bị theo mức AI-1 của Bài tập 2. Trong lúc trình bày, không đọc từ màn hình điện thoại, không dùng công cụ dịch hay AI để trả lời.\n\n## Yêu cầu\n\nTuần 7, cả nhóm **giới thiệu sản phẩm bằng tiếng Anh** trước lớp *(CLO3, CLO4, CLO5, CLO6, CLO7, CLO8)*. Trong đề cương, phần này chiếm 30% điểm học phần. Thời lượng gợi ý là **6 phút trình bày và 3 phút hỏi đáp**; hãy theo thời lượng giảng viên của bạn quy định nếu khác.\n\n1. **Theo khung sáu phần** của Bài 13.1: *Story, Product, Comparison, Evidence, Plan, Invitation*.\n2. **Mọi thành viên đều nói**, thời gian gần bằng nhau.\n3. **Trang chiếu** tối đa 8 trang, mỗi trang khoảng 15 từ, có hình bản mẫu và một bảng so sánh.\n4. **Trả lời ít nhất hai câu hỏi** của người nghe, do hai thành viên khác nhau trả lời.\n5. **Đặt ít nhất một câu hỏi** cho một nhóm khác.\n\n**Trước buổi trình bày, hãy tự kiểm tra:** đã tổng duyệt ba lần và bấm giờ chưa, ai cũng giải thích được từ trong phần của mình chưa, có bản dự phòng của trang chiếu chưa.\n\n**Cách nộp:** dán đường dẫn đến trang chiếu và video tổng duyệt hoặc video buổi trình bày (cho phép xem, chỉ quay người đã đồng ý). Người tự học ngoài trường có thể trình bày một mình trong 2 phút và nộp video.",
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
            "description": "Từ vựng, ngữ pháp và phát âm ở mức A2, lỗi không làm người nghe hiểu sai."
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
      "classId": "public_lms_english_078166",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "enb_i07_final_quiz",
      "moduleId": "enb_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Anh văn cấp độ 2 (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi thi trắc nghiệm cuối kỳ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "enb_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: We need ...... onions and ...... oil for this soup.",
            "options": [
              {
                "id": "a",
                "text": "a / some"
              },
              {
                "id": "b",
                "text": "an / an"
              },
              {
                "id": "c",
                "text": "some / some"
              },
              {
                "id": "d",
                "text": "any / many"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Onions là số nhiều và oil không đếm được, câu khẳng định nên cả hai dùng some.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enb_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: There ...... a big storm here two days .......",
            "options": [
              {
                "id": "a",
                "text": "was / ago"
              },
              {
                "id": "b",
                "text": "were / ago"
              },
              {
                "id": "c",
                "text": "was / before"
              },
              {
                "id": "d",
                "text": "is / ago"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "A big storm số ít nên dùng was, và two days ago chỉ quá khứ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enb_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Quá khứ phân từ của \"take\" là gì?",
            "options": [
              {
                "id": "a",
                "text": "took"
              },
              {
                "id": "b",
                "text": "taken"
              },
              {
                "id": "c",
                "text": "taked"
              },
              {
                "id": "d",
                "text": "taking"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Take, took, taken. Took là quá khứ đơn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enb_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: My room is ...... than yours, but yours is ...... .",
            "options": [
              {
                "id": "a",
                "text": "smaller / more noisy than"
              },
              {
                "id": "b",
                "text": "more small / noisier"
              },
              {
                "id": "c",
                "text": "smallest / noisiest"
              },
              {
                "id": "d",
                "text": "smaller / noisier"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Small thêm -er, noisy đổi y thành -ier.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enb_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào dùng để xin tính tiền?",
            "options": [
              {
                "id": "a",
                "text": "Do you have a reservation?"
              },
              {
                "id": "b",
                "text": "Is everything OK?"
              },
              {
                "id": "c",
                "text": "What's the special today?"
              },
              {
                "id": "d",
                "text": "Could we have the check, please?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "The check (Mỹ) hoặc the bill (Anh) là hóa đơn ở nhà hàng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enb_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "Did she told you the news?"
              },
              {
                "id": "b",
                "text": "Was she tell you the news?"
              },
              {
                "id": "c",
                "text": "Did she tell you the news?"
              },
              {
                "id": "d",
                "text": "Does she told you the news?"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Did đã mang quá khứ, sau chủ ngữ là động từ gốc tell.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enb_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I ...... to Bangkok in 2024, but I ...... to Singapore.",
            "options": [
              {
                "id": "a",
                "text": "went / have never been"
              },
              {
                "id": "b",
                "text": "have been / never went"
              },
              {
                "id": "c",
                "text": "went / have never went"
              },
              {
                "id": "d",
                "text": "have gone / never been"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "In 2024 là thời điểm rõ nên dùng went. Trải nghiệm chưa từng có dùng have never been.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enb_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào cùng nghĩa với \"It isn't necessary to book\"?",
            "options": [
              {
                "id": "a",
                "text": "You mustn't book."
              },
              {
                "id": "b",
                "text": "You don't have to book."
              },
              {
                "id": "c",
                "text": "You can't book."
              },
              {
                "id": "d",
                "text": "You have to book."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Don't have to là không cần. Mustn't là cấm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enb_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: I failed my driving test again. B: ......",
            "options": [
              {
                "id": "a",
                "text": "Congratulations! That's exciting."
              },
              {
                "id": "b",
                "text": "You have to drive to school."
              },
              {
                "id": "c",
                "text": "I'm sorry to hear that. Would you like some help?"
              },
              {
                "id": "d",
                "text": "How long does it take?"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Trước tin buồn, hãy cảm thông rồi mới đề nghị giúp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enb_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: What does your new teacher look like? B: ......",
            "options": [
              {
                "id": "a",
                "text": "She likes jazz."
              },
              {
                "id": "b",
                "text": "She's really patient."
              },
              {
                "id": "c",
                "text": "She's very well."
              },
              {
                "id": "d",
                "text": "She has short gray hair and glasses."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Look like hỏi ngoại hình. Patient là tính cách, trả lời What's she like?",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enb_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Look at the time! We ...... late!",
            "options": [
              {
                "id": "a",
                "text": "'re going to be"
              },
              {
                "id": "b",
                "text": "going to be"
              },
              {
                "id": "c",
                "text": "are going be"
              },
              {
                "id": "d",
                "text": "was going to be"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dự đoán dựa trên dấu hiệu trước mắt: be + going to + động từ gốc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enb_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: He's ...... player on the team. Nobody runs as fast.",
            "options": [
              {
                "id": "a",
                "text": "faster"
              },
              {
                "id": "b",
                "text": "the fastest"
              },
              {
                "id": "c",
                "text": "the most fast"
              },
              {
                "id": "d",
                "text": "fastest"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Không ai chạy nhanh bằng, tức là nhanh nhất: the fastest.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enb_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "TOEIC Part 2. Bạn nghe: \"How much does this bag cost?\" Câu đáp nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "It's my coat."
              },
              {
                "id": "b",
                "text": "Thirty-five dollars."
              },
              {
                "id": "c",
                "text": "In the bag."
              },
              {
                "id": "d",
                "text": "Yes, it does."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "How much hỏi giá. Coat và cost chỉ nghe gần giống, đó là bẫy.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enb_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Người nghe nói: \"Your bag is more expensive than a plastic bag.\" Câu đáp nào lịch sự và thuyết phục?",
            "options": [
              {
                "id": "a",
                "text": "No, you're wrong about that."
              },
              {
                "id": "b",
                "text": "Then buy a plastic bag, please."
              },
              {
                "id": "c",
                "text": "You're right. But you can use it for three years."
              },
              {
                "id": "d",
                "text": "Sorry, we don't like plastic bags."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đồng ý một phần rồi nêu lý do cụ thể với but.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enb_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bạn có 4 người và 6 phút. Ai cũng nói thời gian bằng nhau thì mỗi người nói bao lâu, và câu nào chuyển lời đúng?",
            "options": [
              {
                "id": "a",
                "text": "60 seconds; \"Lan, you go, I'm finished.\""
              },
              {
                "id": "b",
                "text": "90 seconds; \"Now Lan talk about the price yesterday.\""
              },
              {
                "id": "c",
                "text": "120 seconds; \"Lan is going to the price.\""
              },
              {
                "id": "d",
                "text": "90 seconds; \"Now Lan is going to talk about the price.\""
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "6 × 60 / 4 = 90 giây. Câu chuyển dùng be going to + động từ gốc.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enb_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Tour A: 3 hours, 20 dollars, lunch included. Tour B: 5 hours, 30 dollars, bring your own lunch. Tour C: 8 hours, 45 dollars, lunch and dinner included.\" Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "You have to bring lunch for Tour B."
              },
              {
                "id": "b",
                "text": "Tour A is longer than Tour B."
              },
              {
                "id": "c",
                "text": "Tour C is the cheapest."
              },
              {
                "id": "d",
                "text": "You don't have to bring food for Tour B."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bring your own lunch nghĩa là phải tự mang. Tour A rẻ nhất và ngắn nhất, Tour C đắt nhất.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enb_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Mia started her online store in 2021. At first, she sold only soap. A year later, she began to sell candles too, and they were more popular than the soap. This year she's going to stop making soap.\" Vì sao Mia có thể sẽ ngừng làm xà phòng?",
            "options": [
              {
                "id": "a",
                "text": "People like the candles more."
              },
              {
                "id": "b",
                "text": "She has never sold any soap."
              },
              {
                "id": "c",
                "text": "She started the store this year."
              },
              {
                "id": "d",
                "text": "Soap was the most popular product."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bài nói nến được ưa chuộng hơn xà phòng (more popular than the soap).",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enb_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Bạn không thể dự tiệc thứ Sáu của Nam vì phải đi làm. Thư trả lời nào phù hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "No, I can't. Bye."
              },
              {
                "id": "b",
                "text": "Thanks for the invitation, Nam. I'm sorry, but I have to work on Friday. Have a great party!"
              },
              {
                "id": "c",
                "text": "I'd love to come, see you there!"
              },
              {
                "id": "d",
                "text": "Why is your party on Friday? I'm very busy, so please change the day."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Thư này cảm ơn, từ chối có lý do ngắn và chúc vui.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enb_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Lễ tân nói phòng của bạn ở tầng 5, trả phòng lúc 12 giờ trưa. Câu nào xác nhận lại đúng và đủ?",
            "options": [
              {
                "id": "a",
                "text": "So, the fifteenth floor, and check-out is at 12 p.m. Is that right?"
              },
              {
                "id": "b",
                "text": "So, the fifth floor, and check-in is at midnight. Is that right?"
              },
              {
                "id": "c",
                "text": "So, the fifth floor, and check-out is at 12 p.m. Is that right?"
              },
              {
                "id": "d",
                "text": "So, breakfast is on the fifth floor. Is that right?"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Fifth là tầng 5, noon là 12 giờ trưa (12 p.m.). Fifteenth là tầng 15, midnight là nửa đêm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "enb_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Đoạn nào kể chuyện đúng thì và đúng trình tự?",
            "options": [
              {
                "id": "a",
                "text": "In the end, we get lost. First, a man helped us home."
              },
              {
                "id": "b",
                "text": "First, we take the wrong bus. Then we asked a man. In the end, we get home."
              },
              {
                "id": "c",
                "text": "First, we took the wrong bus. Then a man has helped us. In the end, we got home."
              },
              {
                "id": "d",
                "text": "First, we took the wrong bus. Then we asked a man for help. In the end, we got home."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mọi động từ kể chuyện ở quá khứ đơn (took, asked, got) và trình tự hợp lý.",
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
      "id": "enb_ann_welcome",
      "classId": "public_lms_english_078166",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Anh văn cấp độ 2 (078166)!",
      "content": "Khóa học có 6 unit (Unit 7 đến 12) và phần dự án trong 8 tuần, bám theo đề cương 078166 và học song song với giáo trình Personal Best A2, Book B. Nếu bạn chưa quen với hiện tại đơn và hiện tại tiếp diễn, hãy học khóa Anh văn cấp độ 1 trước. Hãy đọc bài hướng dẫn học, chuẩn bị tai nghe, rồi vào Unit 7 và đọc to mọi câu ví dụ. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài, bằng tiếng Việt hoặc tiếng Anh.",
      "isPinned": true,
      "createdAt": "2026-12-26T12:00:00Z"
    }
  ]
}
ENB_SEED_JSON;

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
