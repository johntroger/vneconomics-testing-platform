<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Anh văn cấp độ 1 (078165)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/englishLevel1LmsSeed.ts (8 modules, 43 published items).
 */

function ensureEnglishLevel1FreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_english_078165';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['ena_i07_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'ENA_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_english_078165",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "078165",
    "title": "Anh văn cấp độ 1 (078165) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 078165 (3 tín chỉ, 8 tuần), trình độ A2. Gồm 21 bài giảng ngắn, 21 video, 68 flashcard, 104 câu trắc nghiệm và 3 bài tập. Nội dung đi qua giới thiệu bản thân, công việc, gia đình, sinh hoạt, quần áo, mua sắm, nhà cửa và thành phố, rồi kết thúc bằng dự án giới thiệu sản phẩm và làm quen với bài thi TOEIC. Phần giải thích có ba thứ tiếng, phần tiếng Anh cần học giữ nguyên.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "ENGL01",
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
          "topic": "Unit 1 và Unit 2",
          "activity": "Bài 1.1 đến 2.1, flashcard và Quiz Unit 1. Bắt đầu hồ sơ bốn kỹ năng."
        },
        {
          "week": "Tuần 2 (25g)",
          "topic": "Unit 2 và Unit 3, giới thiệu dự án",
          "activity": "Bài 2.2 đến 3.1 và Quiz Unit 2. Lập nhóm, học cách dùng AI đúng mức, viết ba ý tưởng sản phẩm."
        },
        {
          "week": "Tuần 3 (25g)",
          "topic": "Unit 3 và Unit 4, kiểm tra giữa kỳ",
          "activity": "Bài 3.2 đến 4.1, Quiz Unit 3 và bài luyện giữa kỳ (20%). Báo cáo dự án và lập bảng theo dõi."
        },
        {
          "week": "Tuần 4 (17g)",
          "topic": "Unit 4 và Unit 5",
          "activity": "Bài 4.2 đến 5.1 và Quiz Unit 4. Làm bản mẫu sản phẩm."
        },
        {
          "week": "Tuần 5 (25g)",
          "topic": "Unit 5 và Unit 6, góp ý bản mẫu",
          "activity": "Bài 5.2 đến 6.1 và Quiz Unit 5. Nộp Bài tập 2."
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
        "title": "Giới thiệu một sản phẩm bằng tiếng Anh",
        "description": "Nhóm chọn một vấn đề quen thuộc, nghĩ ra một sản phẩm đơn giản, làm bản mẫu, hỏi ý kiến người dùng rồi giới thiệu trước lớp bằng tiếng Anh A2.",
        "deliverables": [
          "Hồ sơ bốn kỹ năng cá nhân (Tuần 1 đến 6)",
          "Bản mẫu sản phẩm và bảng theo dõi của nhóm (Tuần 2 đến 5)",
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
          "name": "British Council: Present simple",
          "url": "https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/present-simple",
          "category": "Ngữ pháp"
        },
        {
          "name": "British Council: Present continuous",
          "url": "https://learnenglish.britishcouncil.org/free-resources/grammar/english-grammar-reference/present-continuous",
          "category": "Ngữ pháp"
        },
        {
          "name": "British Council: There is, there are",
          "url": "https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/using-there-there-are",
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
      "id": "ena_m00",
      "classId": "public_lms_english_078165",
      "title": "Tổng quan & Định hướng học tập (078165)",
      "description": "Lộ trình 8 tuần (150 giờ), giáo trình, cách học mỗi ngày và cách đánh giá.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "ena_m01",
      "classId": "public_lms_english_078165",
      "title": "Unit 1: You and me (Giới thiệu bản thân)",
      "description": "Tuần 1 • CLO1, CLO2, CLO4 • Động từ be, quốc gia, sở hữu, vật dụng, phòng học và thông tin cá nhân",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "ena_m02",
      "classId": "public_lms_english_078165",
      "title": "Unit 2: Work and play (Công việc và giải trí)",
      "description": "Tuần 1 và 2 • CLO1, CLO2, CLO4 • Hiện tại đơn, nghề nghiệp, câu hỏi, thời gian rảnh và viết hồ sơ",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "ena_m03",
      "classId": "public_lms_english_078165",
      "title": "Unit 3: People in my life (Những người quanh tôi)",
      "description": "Tuần 2 và 3 • CLO1 đến CLO4 • Gia đình, mức độ thường xuyên, sở thích, đọc quét, lời mời và bài luyện giữa kỳ",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "ena_m04",
      "classId": "public_lms_english_078165",
      "title": "Unit 4: Home and away (Ở nhà và đi xa)",
      "description": "Tuần 3 và 4 • CLO1, CLO2, CLO4 • Sinh hoạt, giờ giấc, thời tiết, hiện tại tiếp diễn, tả ảnh và email",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "ena_m05",
      "classId": "public_lms_english_078165",
      "title": "Unit 5: What are you wearing? (Quần áo và mua sắm)",
      "description": "Tuần 4 và 5 • CLO1 đến CLO5, CLO7, CLO8 • Hai thì hiện tại, can, sự thật và ý kiến, mua sắm, bản mẫu dự án",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "ena_m06",
      "classId": "public_lms_english_078165",
      "title": "Unit 6: Homes and cities (Nhà cửa và thành phố)",
      "description": "Tuần 5 và 6 • CLO1, CLO2, CLO4, CLO7 đến CLO9 • There is, there are, vị trí, chỉ đường, đoạn văn và hồ sơ bốn kỹ năng",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "ena_m07",
      "classId": "public_lms_english_078165",
      "title": "Dự án và luyện thi: Giới thiệu sản phẩm, TOEIC",
      "description": "Tuần 6 đến 8 • CLO1 đến CLO9 • Khung thuyết trình, trả lời câu hỏi, cấu trúc TOEIC và đề tổng hợp",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i00_guide",
      "moduleId": "ena_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 8 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 078165, cách học mỗi buổi và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn giới thiệu được mình, kể được một ngày, nói về gia đình, sở thích, nhà cửa và thành phố, đọc hiểu văn bản ngắn, mua sắm, chỉ đường và **giới thiệu một sản phẩm bằng tiếng Anh trước lớp**. Trình độ đích là **A2** theo khung CEFR, có làm quen với dạng câu hỏi TOEIC.\n\nKhóa học bám theo đề cương **Anh văn cấp độ 1 (078165)**, 3 tín chỉ, **150 giờ**: 90 giờ có hướng dẫn (trên lớp và trực tuyến) và 60 giờ tự học, trong 8 tuần.\n\n**Tài liệu theo đề cương:**\n\n- Rogers, White, Scrivener (2023), *Personal Best A2 Elementary: Student's Book and Workbook, Combined Edition A*. Đây là giáo trình chính, bạn cần có sách.\n- Lee Soo Yong (2019), *ABC TOEIC: Listening Comprehension*.\n- Park Hye Yeong, Jeong Ji Won (2019), *ABC TOEIC: Reading Comprehension*.\n- Bo Arbogast (2001), *TOEIC Official Test-Preparation Guide*.\n- Lin Lougheed (2023), *600 Essential Words for the TOEIC*.\n\nBài giảng, ví dụ, bài đọc và câu hỏi trong khóa này do ban biên tập **tự soạn**, theo cùng chủ điểm và thứ tự với giáo trình, không chép từ sách. Đầu mỗi bài có ghi trang sách để bạn học song song.\n\n**Về ngôn ngữ:** phần giải thích có ba thứ tiếng. Phần tiếng Anh cần học (từ vựng, câu mẫu, bài đọc, lựa chọn trả lời) giữ nguyên bằng tiếng Anh ở cả ba bản. Khi đã quen, hãy thử chuyển giao diện sang tiếng Anh.\n\n## 2. Học mỗi buổi thế nào?\n\n1. **Đọc câu hỏi đầu bài** và thử trả lời trong một phút.\n2. **Xem video** một lần không phụ đề, rồi một lần có phụ đề tiếng Anh.\n3. **Đọc to** mọi câu ví dụ, ít nhất hai lần. Mắt đọc mà miệng không nói thì khó nói được khi cần.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n6. **Nói với một người thật** ít nhất một lần mỗi tuần: bạn cùng nhóm, giảng viên hoặc câu lạc bộ tiếng Anh.\n\n**Lịch 8 tuần:** tuần 1 học Unit 1 và 2; tuần 2 Unit 2 và 3; tuần 3 Unit 3 và 4, kiểm tra giữa kỳ; tuần 4 Unit 4 và 5; tuần 5 Unit 5 và 6; tuần 6 Unit 6 và ôn tập; tuần 7 thuyết trình sản phẩm; tuần 8 thi cuối kỳ. Dự án nhóm bắt đầu từ tuần 2.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Giữa kỳ, trắc nghiệm | 20% | Quiz từng unit và bài luyện giữa kỳ ở Unit 3 |\n| Thuyết trình nhóm | 30% | Bài tập 2 (chuẩn bị) và Bài tập 3 |\n| Cuối kỳ, trắc nghiệm | 50% | Đề tổng hợp cuối khóa để luyện, bài thi thật do nhà trường tổ chức |\n\nĐiểm tổng kết **trên hệ thống** gồm ba phần: quiz 50%, bài tập 30% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Đề cương yêu cầu dự **ít nhất 80%** số buổi và đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn nguyên tắc để tiến bộ nhanh\n\n- **Sai là bình thường.** Người nghe cần hiểu bạn, không chấm điểm bạn. Ghi lại lỗi và sửa từng lỗi một.\n- **Ít mà đều.** Hai mươi lăm phút mỗi ngày tốt hơn ba giờ vào Chủ nhật.\n- **Dùng AI như người hướng dẫn, không phải người làm thay.** Mỗi bài tập có ghi mức dùng AI được phép.\n- **Tôn trọng mọi người.** Đi học đúng giờ, nghe bạn nói hết câu, và không chê phát âm của ai.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i00_bc",
      "moduleId": "ena_m00",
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
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i00_ets",
      "moduleId": "ena_m00",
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
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i01_be",
      "moduleId": "ena_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Giới thiệu mình là ai, đến từ đâu như thế nào?",
      "summary": "Động từ be, quốc gia, quốc tịch và các con số từ 1 đến 1,000.",
      "externalUrl": "https://www.youtube.com/watch?v=Rstjd4ipXvc",
      "contentText": "> Câu hỏi của bài: **bạn gặp một người mới trong 30 giây. Bốn câu tiếng Anh nào là đủ để hai bên biết nhau?**\n\nHọc xong bài này, bạn giới thiệu được tên, quê quán, quốc tịch, tuổi, nghề và hỏi lại người khác *(CLO1, CLO2)*.\n\n*Dùng cùng giáo trình Personal Best A2, bài 1A, trang 4 và 5.*\n\n## 1. Động từ be\n\nTiếng Việt nói \"Tôi Linh, tôi sinh viên\" vẫn hiểu được. Tiếng Anh thì không: giữa chủ ngữ và phần giới thiệu **luôn phải có be**.\n\n| Chủ ngữ | Khẳng định | Phủ định | Câu hỏi |\n| :--- | :--- | :--- | :--- |\n| I | I**'m** Linh. | I**'m not** a teacher. | **Am** I late? |\n| he / she / it | She**'s** from Hue. | She **isn't** from Hanoi. | **Is** she a student? |\n| you / we / they | They**'re** friends. | They **aren't** sisters. | **Are** they in your class? |\n\n- **Dạng rút gọn** ('m, 's, 're) dùng khi nói và khi viết thân mật. Bài viết trang trọng dùng dạng đầy đủ: I am, she is, they are.\n- **Trả lời ngắn:** *Yes, I am. / No, she isn't.* Với câu trả lời Yes, không rút gọn: nói *Yes, I am*, không nói *Yes, I'm*.\n- **Tuổi** cũng dùng be: *I'm 19.* hoặc *I'm 19 years old.* Không nói *I have 19 years*.\n- **Nghề** cần a hoặc an: *I'm* **a** *student. He's* **an** *engineer.*\n\n## 2. Quốc gia và quốc tịch\n\nSau *from* là **tên nước**. Sau *be* có thể là **tính từ quốc tịch**. Cả hai luôn viết hoa chữ đầu.\n\n| Đuôi | Nước → quốc tịch |\n| :--- | :--- |\n| **-ese** | Vietnam → Vietnamese, China → Chinese, Japan → Japanese |\n| **-ian / -an** | Australia → Australian, Russia → Russian, Korea → Korean, the USA → American, Malaysia → Malaysian |\n| **-ish** | the UK → British, Spain → Spanish, Turkey → Turkish |\n| **khác** | France → French, Thailand → Thai, Germany → German, Greece → Greek |\n\nĐể ý **trọng âm**: *JaPAN* nhưng *JapaNESE*, *VietNAM* nhưng *VietnaMESE*. Đuôi -ese luôn kéo trọng âm về phía nó.\n\n> [!EXAMPLE] Ví dụ 1: Cuộc gặp 30 giây\n> **Linh:** Hi! I'm Linh. What's your name?\n> **Marco:** Hello, Linh. I'm Marco. Nice to meet you.\n> **Linh:** Nice to meet you, too. Where are you from, Marco?\n> **Marco:** I'm from Brazil. I'm Brazilian. And you?\n> **Linh:** I'm Vietnamese, from Da Nang. Are you a student?\n> **Marco:** No, I'm not. I'm a cook.\n> **Phân tích:** bốn mẩu tin là tên, nơi đến, nghề và câu hỏi ngược lại \"And you?\". Hai chữ cuối này giữ cho cuộc trò chuyện tiếp tục.\n\nĐó là lời đáp cho câu hỏi đầu bài: *I'm… I'm from… I'm a… And you?*\n\n## 3. Các con số từ 1 đến 1,000\n\n- **Cặp dễ nhầm:** *thirTEEN* (13) và *THIRty* (30). Số có -teen nhấn ở cuối, số có -ty nhấn ở đầu.\n- **Từ 21 đến 99** có gạch nối: *twenty-one, forty-five*. Chú ý *forty* không có chữ u.\n- **Hàng trăm** không thêm s: *two hundred*, không viết *two hundreds*. Có thể thêm and: *three hundred (and) fifty*.\n- **Số điện thoại** đọc từng chữ số, số 0 đọc là *zero* hoặc *oh*, hai số giống nhau đọc *double*.\n\n> [!EXAMPLE] Ví dụ 2: Đọc số nhanh và đúng\n> **Room 316** → *room three sixteen* hoặc *room three one six*\n> **Trang 118** → *page one hundred (and) eighteen*\n> **250 students** → *two hundred (and) fifty students*\n> **Extension 4077** → *four oh double seven*\n> **Tự kiểm tra:** đọc to số phòng, số nhà và ba số cuối của điện thoại bạn. Nhờ bạn cùng lớp viết lại những gì nghe được.\n\n> [!TIP] Góc nhìn Việt Nam\n> Trong 11 tháng đầu năm 2026, Việt Nam đón **21,6 triệu lượt khách quốc tế**. Đông nhất là khách từ China (4,82 triệu), Korea (3,65 triệu) và Russia (1,37 triệu). Hãy thử tập câu này: *Many visitors to Vietnam are Chinese, Korean or Russian.* Nếu làm thêm ở quán ăn hay khách sạn, câu bạn cần nhất là *Where are you from?*\n> Nguồn: [VietNamNet, tháng 12/2026 (tiếng Anh)](https://vietnamnet.vn/en/vietnam-welcomes-21-6-million-foreign-visitors-in-11-months-2581617.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i01_own",
      "moduleId": "ena_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Làm sao nói cái này là của ai?",
      "summary": "Đồ dùng cá nhân, tính từ sở hữu và 's.",
      "externalUrl": "https://www.youtube.com/watch?v=oBYfoG5wBP8",
      "contentText": "> Câu hỏi của bài: **\"His phone\", \"her phone\", \"it's phone\" và \"Nam's phone\": cụm nào sai, và vì sao?**\n\nHọc xong bài này, bạn gọi tên được đồ dùng cá nhân, nói được đồ đó của ai và phân biệt ba loại 's *(CLO1, CLO4)*.\n\n*Dùng cùng giáo trình, bài 1C, trang 8 và 9.*\n\n## 1. Đồ trong túi của bạn\n\n| Từ | Nghĩa | Ghi nhớ |\n| :--- | :--- | :--- |\n| wallet | ví nam, ví gập | ví nữ to hơn thường gọi là *purse* |\n| keys | chìa khóa | a key, two keys |\n| glasses | mắt kính | luôn số nhiều: *my glasses* **are** |\n| umbrella | cái ô, cái dù | **an** umbrella |\n| charger | cục sạc | a phone charger |\n| ID card | thẻ căn cước, thẻ sinh viên | **an** ID card |\n| tissues | khăn giấy | a pack of tissues |\n| headphones | tai nghe | số nhiều |\n| notebook | sổ, vở | đừng nhầm với *laptop* |\n| sunscreen | kem chống nắng | không đếm được |\n\n**A hay an?** Dùng *an* khi từ đứng sau bắt đầu bằng **âm** nguyên âm: *an umbrella, an ID card, an apple*. Nhưng *a uniform*, *a university* vì đọc là /j/ ở đầu, còn *an hour* vì chữ h câm.\n\n## 2. Tính từ sở hữu\n\n| I | you | he | she | it | we | they |\n| :---: | :---: | :---: | :---: | :---: | :---: | :---: |\n| **my** | **your** | **his** | **her** | **its** | **our** | **their** |\n\nBa điều cần nhớ:\n\n1. **Luôn có danh từ theo sau:** *my bag*, *their teacher*.\n2. **Không đổi theo số nhiều:** *my key, my keys*. Không viết *mys keys*.\n3. **Chọn his hay her theo người sở hữu**, không theo người hay vật được sở hữu: *Lan and* **her** *brother*, *Nam and* **his** *sister*.\n\n## 3. Sở hữu với 's\n\n- **Một người:** thêm 's. *Nam's phone, my friend's car*.\n- **Số nhiều đã có s:** chỉ thêm dấu nháy. *my parents' house, the students' books*.\n- **Số nhiều không có s:** thêm 's. *the children's room, women's clothes*.\n- **Hỏi:** *Whose bag is this?* Trả lời: *It's Mai's.* hoặc *It's her bag.*\n\nTrật tự trong tiếng Anh **ngược với tiếng Việt**: người sở hữu đứng trước. \"Điện thoại của Nam\" là *Nam's phone*, không phải *phone's Nam*.\n\n> [!EXAMPLE] Ví dụ 1: Ba loại 's trong một đoạn văn\n> *My sister***'s** *name is Vy. She***'s** *17. She***'s** *at school now, and her friend***'s** *bag is on our table.*\n> **my sister's name, her friend's bag:** sở hữu, vì theo sau là danh từ.\n> **She's 17, She's at school:** is rút gọn, vì thay bằng *She is* vẫn đúng.\n> **Cách thử:** đọc lại câu với *is*. Nếu câu còn nghĩa thì đó là is. Nếu không thì đó là sở hữu.\n\n## 4. Its và it's\n\n*It's* luôn là *it is*. *Its* là \"của nó\" và **không có dấu nháy**: *The cat is in* **its** *box.* **It's** *happy.* Đây là câu trả lời cho câu hỏi đầu bài: *it's phone* sai vì nghĩa là \"nó là điện thoại\" mà thiếu *a*, còn \"điện thoại của nó\" phải viết *its phone*.\n\n> [!EXAMPLE] Ví dụ 2: Sửa sáu lỗi\n> **Bản nháp:** *This is my friend Hoa. She Vietnamese. His brother is a engineer. They house is near a school. It's garden is beautiful. Hoa phone is new.*\n> **Bản sửa:** *This is my friend Hoa. She***'s** *Vietnamese.* **Her** *brother is* **an** *engineer.* **Their** *house is near a school.* **Its** *garden is beautiful.* **Hoa's** *phone is new.*\n> **Vì sao:** thiếu be; Hoa là nữ nên dùng her; engineer bắt đầu bằng nguyên âm nên dùng an; trước danh từ dùng their; \"của nó\" là its; người sở hữu cần 's.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i01_skill",
      "moduleId": "ena_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Làm gì khi nghe hoặc đọc mà không hiểu hết?",
      "summary": "Tiếp cận một bài đọc, hỏi và đưa thông tin cá nhân, xin nhắc lại, tìm đồ thất lạc.",
      "externalUrl": "https://www.youtube.com/watch?v=h_XM9eStA4M",
      "contentText": "> Câu hỏi của bài: **nhân viên ở quầy hỏi rất nhanh và bạn chỉ nghe được chữ \"name\". Bạn nói gì tiếp theo?**\n\nHọc xong bài này, bạn đọc lướt được một bài blog ngắn, đưa thông tin cá nhân qua điện thoại và xin nhắc lại một cách lịch sự *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 1B và 1D, trang 6, 7, 10 và 11.*\n\n## 1. Đọc: nhìn trước, đọc sau\n\nĐừng đọc từng chữ rồi tra từ điển. Hãy làm bốn bước:\n\n1. **Nhìn** tựa đề, hình, tên người viết. Đoán xem bài nói về gì.\n2. **Đọc lướt** một lượt không dừng, để biết ai, ở đâu, khi nào.\n3. **Đọc câu hỏi**, rồi quay lại tìm đúng chỗ cần tìm.\n4. **Đoán từ mới** qua câu xung quanh. Chỉ tra những từ chặn bạn hiểu ý chính.\n\n> [!EXAMPLE] Ví dụ 1: Đọc một bài blog ngắn\n> *Hi, I'm Duy! I'm 20 and I'm from Can Tho. This is my blog about my summer in Busan, Korea. My host family is great. Mr. Park is a taxi driver and his wife is a nurse. Their son, Min-jun, is 21. His English is very good, and we're good friends now. Busan is hot in August, but the beaches are beautiful. The food is a little spicy for me!*\n> **Câu hỏi:** *(1) Is Duy Korean? (2) What's Mrs. Park's job? (3) Who is Min-jun?*\n> **Đáp án:** *(1) No, he isn't. He's Vietnamese. (2) She's a nurse. (3) He's Mr. and Mrs. Park's son.*\n> **Đoán từ:** *spicy* đi với *food* và *for me*, nên là một tính chất của món ăn: cay.\n\n## 2. Hỏi và đưa thông tin cá nhân\n\n| Cần biết | Câu hỏi | Trả lời |\n| :--- | :--- | :--- |\n| Họ | What's your last name? | It's Tran. T-R-A-N. |\n| Cách viết | How do you spell that? | L-I-N-H. |\n| Địa chỉ | What's your address? | It's 25 Le Loi Street. |\n| Điện thoại | What's your phone number? | It's 555 0142. |\n| Email | What's your email address? | It's linh **dot** tran **at** mail **dot** com. |\n| Tuổi | How old are you? | I'm 19. |\n\nTrong email, dấu @ đọc là *at*, dấu chấm đọc là *dot*, dấu gạch dưới đọc là *underscore*. Chữ cái dễ nhầm khi đánh vần: **A** và **E** và **I**, **G** và **J**. Hãy tập đánh vần họ tên bạn cho trôi chảy.\n\n## 3. Khi chưa nghe rõ\n\n- *Sorry? / Pardon?* (ngắn nhất, dùng được ở mọi nơi)\n- *Sorry, could you repeat that, please?* (xin nhắc lại)\n- *Could you speak more slowly, please?* (xin nói chậm hơn)\n- *Do you mean Tuesday or Thursday?* (hỏi lại đúng chỗ chưa rõ)\n- *So that's 555 0142. Is that right?* (nhắc lại để kiểm tra)\n\nĐó là lời đáp cho câu hỏi đầu bài. Đừng im lặng và cũng đừng gật đầu khi chưa hiểu. Người nghe tốt là người biết hỏi lại **đúng chỗ**: *Sorry, my* **first** *name or my* **last** *name?*\n\n> [!EXAMPLE] Ví dụ 2: Ở quầy đồ thất lạc\n> **Clerk:** Good afternoon. Can I help you?\n> **Linh:** Yes, please. My bag isn't here. I think it's on bus 52.\n> **Clerk:** OK. What color is it?\n> **Linh:** Sorry, could you repeat that, please?\n> **Clerk:** What **color** is your bag?\n> **Linh:** Oh, it's blue. My wallet and my keys are in it.\n> **Clerk:** What's your phone number?\n> **Linh:** It's 555 0142.\n> **Clerk:** 555 01**40**?\n> **Linh:** No, 01**42**. Four, two.\n> **Chú ý:** Linh sửa số bằng cách nhấn mạnh phần sai và đọc lại từng chữ số.\n\n**Trọng âm câu:** khi nói, nhấn mạnh những từ mang tin tức (*color, blue, phone number*) và lướt nhẹ các từ như *is, your, the*. Khi nghe, hãy bám vào những từ được nhấn, bạn sẽ hiểu ý chính dù không nghe được hết.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Bỏ quên be:** *She a nurse* sai, phải là *She* **is** *a nurse*.\n> **Lẫn nước và quốc tịch:** *I'm from Vietnamese* sai, phải là *I'm from* **Vietnam** hoặc *I'm* **Vietnamese**.\n> **Nhầm its và it's:** đề thi hay đặt cả hai cạnh nhau. Thử thay bằng *it is*.\n> **Chọn his hay her theo vật:** phải theo người sở hữu.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Điền *am, is, are*: *My parents ...... from Hue. I ...... 18. ...... your teacher Australian?*\n2. Viết lại dùng 's: *the bag of my brother; the names of my teachers; the toys of the children*\n3. Quay một đoạn 30 giây giới thiệu bản thân theo bốn câu ở Bài 1.1, rồi tự nghe lại và đếm số lần quên be.\n\n*Đáp án: (1) are, am, Is. (2) my brother's bag, my teachers' names, the children's toys. (3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Present simple 'to be'](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/present-simple-be).\n- [British Council LearnEnglish: Possessive 's](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/possessive-s).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i01_fc",
      "moduleId": "ena_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 1: You and me (10 thẻ)",
      "summary": "Từ và mẫu câu để giới thiệu bản thân, nói về đồ dùng và xin nhắc lại.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ena_fc01_1",
            "front": "Giới thiệu mình đến từ Việt Nam bằng hai cách.",
            "back": "I'm from Vietnam. / I'm Vietnamese."
          },
          {
            "id": "ena_fc01_2",
            "front": "Quốc tịch của: Japan, Korea, France, the UK",
            "back": "Japanese, Korean, French, British"
          },
          {
            "id": "ena_fc01_3",
            "front": "Tính từ sở hữu của: I, he, she, it, they",
            "back": "my, his, her, its, their"
          },
          {
            "id": "ena_fc01_4",
            "front": "Its và it's khác nhau thế nào?",
            "back": "Its nghĩa là \"của nó\". It's là it is."
          },
          {
            "id": "ena_fc01_5",
            "front": "\"Nhà của bố mẹ tôi\" bằng tiếng Anh",
            "back": "my parents' house"
          },
          {
            "id": "ena_fc01_6",
            "front": "Xin người khác nhắc lại một cách lịch sự",
            "back": "Sorry, could you repeat that, please?"
          },
          {
            "id": "ena_fc01_7",
            "front": "Hỏi cách viết một cái tên",
            "back": "How do you spell that?"
          },
          {
            "id": "ena_fc01_8",
            "front": "Đọc địa chỉ email: linh.tran@mail.com",
            "back": "linh dot tran at mail dot com"
          },
          {
            "id": "ena_fc01_9",
            "front": "wallet, keys, umbrella, charger nghĩa là gì?",
            "back": "ví, chìa khóa, cái ô, cục sạc"
          },
          {
            "id": "ena_fc01_10",
            "front": "Hỏi chiếc túi này của ai",
            "back": "Whose bag is this?"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i01_quiz",
      "moduleId": "ena_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 1: You and me (10 câu • 12 phút)",
      "summary": "Kiểm tra động từ be, quốc tịch, sở hữu, đọc hiểu và giao tiếp cơ bản.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "ena_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: My brother ...... an engineer.",
            "options": [
              {
                "id": "a",
                "text": "am"
              },
              {
                "id": "b",
                "text": "are"
              },
              {
                "id": "c",
                "text": "is"
              },
              {
                "id": "d",
                "text": "be"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "My brother là ngôi thứ ba số ít (he), nên dùng is.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "ena_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Yuki is from Japan. She's ......",
            "options": [
              {
                "id": "a",
                "text": "Japanese"
              },
              {
                "id": "b",
                "text": "Japan"
              },
              {
                "id": "c",
                "text": "Japanish"
              },
              {
                "id": "d",
                "text": "Japanian"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sau be dùng tính từ quốc tịch. Japan đổi thành Japanese.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "ena_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Lan is with ...... brother. He's five.",
            "options": [
              {
                "id": "a",
                "text": "his"
              },
              {
                "id": "b",
                "text": "her"
              },
              {
                "id": "c",
                "text": "she"
              },
              {
                "id": "d",
                "text": "hers"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Người sở hữu là Lan (nữ), nên dùng her, dù brother là nam. Trước danh từ không dùng hers.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "ena_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Trong câu nào 's là viết tắt của is?",
            "options": [
              {
                "id": "a",
                "text": "Nam's bag is new."
              },
              {
                "id": "b",
                "text": "My mother's car is red."
              },
              {
                "id": "c",
                "text": "This is Hoa's phone."
              },
              {
                "id": "d",
                "text": "Peter's from Canada."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Peter is from Canada có nghĩa. Ba câu còn lại có danh từ ngay sau 's, nên là sở hữu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "ena_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp? ",
            "options": [
              {
                "id": "a",
                "text": "The childrens' books are on the table."
              },
              {
                "id": "b",
                "text": "The childrens books are on the table."
              },
              {
                "id": "c",
                "text": "The books's children are on the table."
              },
              {
                "id": "d",
                "text": "The children's books are on the table."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Children đã là số nhiều không có s, nên thêm 's: the children's books.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "ena_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: What's your last name? B: ......",
            "options": [
              {
                "id": "a",
                "text": "I'm 19."
              },
              {
                "id": "b",
                "text": "It's Linh. I'm a student."
              },
              {
                "id": "c",
                "text": "It's Nguyen. N-G-U-Y-E-N."
              },
              {
                "id": "d",
                "text": "I'm from Hue."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Last name là họ. Đánh vần thêm giúp người nghe viết đúng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "ena_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Nhân viên nói quá nhanh. Câu nào lịch sự và đúng việc nhất?",
            "options": [
              {
                "id": "a",
                "text": "Could you speak more slowly, please?"
              },
              {
                "id": "b",
                "text": "What? Again!"
              },
              {
                "id": "c",
                "text": "Yes, yes, OK."
              },
              {
                "id": "d",
                "text": "You are fast."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Could you…, please? là lời đề nghị lịch sự và nói rõ bạn cần gì.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "ena_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: Nice to meet you. B: ......",
            "options": [
              {
                "id": "a",
                "text": "Yes, I am."
              },
              {
                "id": "b",
                "text": "Nice to meet you, too."
              },
              {
                "id": "c",
                "text": "I'm fine, you?"
              },
              {
                "id": "d",
                "text": "Good night."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Lời đáp chuẩn thêm too ở cuối.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "ena_q01_9",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"This is my friend Ana. She's Spanish, but her home is in London now. Her husband, Tom, is British. He's a teacher and she's a cook.\" Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Ana is from the UK."
              },
              {
                "id": "b",
                "text": "Tom is a cook."
              },
              {
                "id": "c",
                "text": "Ana's husband is a teacher."
              },
              {
                "id": "d",
                "text": "Ana's home is in Spain now."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Bài viết He's a teacher, và He là Tom, chồng của Ana. Ana là người Spain nhưng đang sống ở London.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 1"
          },
          {
            "id": "ena_q01_10",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nghe số điện thoại \"555 0113\" nhưng không chắc hai số cuối. Câu nào kiểm tra tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "How old are you?"
              },
              {
                "id": "b",
                "text": "What's your name, please?"
              },
              {
                "id": "c",
                "text": "Is that your phone?"
              },
              {
                "id": "d",
                "text": "Is that one three or three oh at the end?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Câu này hỏi đúng chỗ chưa rõ: 13 (thirteen) và 30 (thirty) nghe rất giống nhau.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 1"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i02_do",
      "moduleId": "ena_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Nói về công việc và thói quen của ai đó như thế nào?",
      "summary": "Từ vựng nghề nghiệp và thì hiện tại đơn, câu khẳng định và phủ định.",
      "externalUrl": "https://www.youtube.com/watch?v=qHWtJtRSYjc",
      "contentText": "> Câu hỏi của bài: **chỉ một chữ s trong \"She works\" mà sai thì mất điểm cả câu. Khi nào cần chữ s đó?**\n\nHọc xong bài này, bạn nói được mình và người khác làm nghề gì, ở đâu, không làm gì *(CLO1, CLO2)*.\n\n*Dùng cùng giáo trình, bài 2A, trang 12 và 13.*\n\n## 1. Nghề nghiệp và việc họ làm\n\n| Nghề | Nghĩa | Họ làm gì? |\n| :--- | :--- | :--- |\n| accountant | kế toán | An accountant **checks** numbers. |\n| cook | đầu bếp | A cook **makes** meals in a kitchen. |\n| nurse | y tá, điều dưỡng | A nurse **takes care of** patients. |\n| receptionist | lễ tân | A receptionist **answers** the phone. |\n| salesperson | nhân viên bán hàng | A salesperson **sells** products. |\n| engineer | kỹ sư | An engineer **designs** machines. |\n| delivery driver | tài xế giao hàng | A delivery driver **delivers** packages. |\n| tour guide | hướng dẫn viên | A tour guide **shows** visitors the city. |\n| hairdresser | thợ làm tóc | A hairdresser **cuts** hair. |\n| flight attendant | tiếp viên hàng không | A flight attendant **works** on a plane. |\n\nHỏi nghề: *What do you do?* hoặc *What's your job?* Trả lời: *I'm a nurse.* hoặc *I work in a hospital.* Chú ý: *What do you do?* hỏi về nghề, còn *What are you doing?* hỏi bạn **đang** làm gì.\n\n**Giới từ với nơi làm việc:** *work* **in** *an office / a hospital / a shop*, *work* **at** *a university*, *work* **for** *a big company*, *work* **from** *home*.\n\n## 2. Thì hiện tại đơn dùng khi nào?\n\n- **Thói quen:** *I study English every day.*\n- **Sự thật lâu dài:** *My father works in a bank.*\n- **Sự thật chung:** *Shops close at ten here.*\n- **Sở thích, ý kiến:** *She likes her job.*\n\n| Chủ ngữ | Khẳng định | Phủ định |\n| :--- | :--- | :--- |\n| I / you / we / they | I **work** in a shop. | I **don't work** on Sundays. |\n| he / she / it | He **works** in a shop. | He **doesn't work** on Sundays. |\n\nLời đáp cho câu hỏi đầu bài: chữ s cần có khi chủ ngữ là **he, she, it hoặc một người, một vật**, và câu là **khẳng định**. Trong câu phủ định, chữ s đã chuyển sang *does*, nên động từ trở về dạng gốc: *He does***n't work**, không phải *He doesn't works*.\n\n## 3. Thêm s, es hay ies?\n\n| Động từ kết thúc bằng | Thêm | Ví dụ |\n| :--- | :--- | :--- |\n| đa số | **-s** | work → works, sell → sells, play → plays |\n| -s, -sh, -ch, -x, -o | **-es** | teach → teaches, finish → finishes, go → goes, do → does |\n| phụ âm + y | **-ies** | study → studies, carry → carries |\n| bất quy tắc | | have → **has** |\n\n**Phát âm:** /s/ sau âm vô thanh (*works, stops*), /z/ sau âm hữu thanh (*sells, drives*), /ɪz/ sau âm gió (*teaches, finishes, closes*). Người Việt hay bỏ âm cuối này khi nói, nên hãy đọc chậm và cố ý nghe thấy nó.\n\n> [!EXAMPLE] Ví dụ 1: Từ ghi chú thành đoạn giới thiệu\n> **Ghi chú:** *Mai, 28, nurse, city hospital, start 7 a.m., not work Sundays, study Japanese, love job.*\n> **Bước 1, đổi thành câu có be:** *Mai is 28. She's a nurse.*\n> **Bước 2, thêm động từ có s:** *She work***s** *in the city hospital. She start***s** *at 7 a.m. She stud***ies** *Japanese.*\n> **Bước 3, câu phủ định:** *She* **doesn't work** *on Sundays.*\n> **Đoạn hoàn chỉnh:** *Mai is 28 and she's a nurse. She works in the city hospital and starts at 7 a.m. She doesn't work on Sundays. She studies Japanese in the evening, and she loves her job.*\n\n> [!TIP] Góc nhìn Việt Nam\n> Quý III năm 2026, Việt Nam có gần 53,0 triệu người có việc làm: 41,0% ở khu vực dịch vụ, 33,9% ở công nghiệp và xây dựng, 25,1% ở nông, lâm nghiệp và thủy sản. Câu tiếng Anh tương ứng ở trình độ A2: *Many people in Vietnam work in services. Some work in factories, and some work on farms.* Phần lớn nghề trong bảng trên thuộc khu vực dịch vụ, nơi tiếng Anh giao tiếp được dùng nhiều.\n> Nguồn: [Cục Thống kê, tháng 10/2026](https://www.nso.gov.vn/tin-tuc-thong-ke/2026/10/thong-cao-bao-chi-ve-tinh-hinh-lao-dong-viec-lam-quy-iii-va-9-thang-nam-2026/)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i02_ask",
      "moduleId": "ena_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Hỏi về cuộc sống hằng ngày của người khác như thế nào?",
      "summary": "Hoạt động lúc rảnh và câu hỏi với do, does.",
      "externalUrl": "https://www.youtube.com/watch?v=x-X9sURtFB8",
      "contentText": "> Câu hỏi của bài: **bạn cần tìm người ở ghép. Năm câu hỏi nào giúp bạn biết hai người có sống chung được không?**\n\nHọc xong bài này, bạn đặt được câu hỏi Yes/No và câu hỏi có từ để hỏi ở hiện tại đơn, và trả lời ngắn đúng cách *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 2C, trang 16 và 17.*\n\n## 1. Hoạt động lúc rảnh\n\nTiếng Anh ghép **động từ cố định** với từng hoạt động. Hãy học cả cụm, đừng học từ rời.\n\n| Động từ | Cụm từ |\n| :--- | :--- |\n| **go** | go shopping, go swimming, go running, go to the movies, go to the gym, go out with friends |\n| **play** | play soccer, play badminton, play video games, play the guitar |\n| **watch** | watch TV, watch a movie, watch videos |\n| **listen to** | listen to music, listen to podcasts |\n| **do** | do homework, do yoga, do the laundry |\n| **have** | have breakfast, have coffee with friends |\n| **khác** | read a book, cook dinner, meet friends, stay home, relax |\n\nHai điểm dễ sai: nhạc cụ có *the* (*play* **the** *guitar*), môn thể thao không có (*play soccer*). Và luôn là *listen* **to** *music*.\n\n## 2. Câu hỏi Yes/No\n\nCông thức: **Do / Does + chủ ngữ + động từ gốc**.\n\n| Câu hỏi | Trả lời ngắn |\n| :--- | :--- |\n| **Do** you **cook** at home? | Yes, I **do**. / No, I **don't**. |\n| **Does** she **play** soccer? | Yes, she **does**. / No, she **doesn't**. |\n| **Do** they **live** near here? | Yes, they **do**. / No, they **don't**. |\n\n- Không nói *Does she plays?* Chữ s đã nằm ở *does*.\n- Không trả lời *Yes, I cook* cho câu hỏi ngắn. Dùng *Yes, I do*.\n- Câu có be **không** dùng do: *Are you a student?*, không phải *Do you a student?*\n\n## 3. Câu hỏi có từ để hỏi\n\nCông thức: **Từ để hỏi + do / does + chủ ngữ + động từ gốc**.\n\n| Từ để hỏi | Hỏi về | Ví dụ |\n| :--- | :--- | :--- |\n| What | việc, vật | What do you do on weekends? |\n| Where | nơi chốn | Where does he work? |\n| When | thời gian | When do you finish work? |\n| What time | giờ | What time does the shop open? |\n| Who | người | Who do you live with? |\n| Why | lý do | Why do you like your job? |\n| How often | mức thường xuyên | How often do you go shopping? |\n\n> [!EXAMPLE] Ví dụ 1: Phỏng vấn người ở ghép\n> **Khoa:** What do you do, Ben?\n> **Ben:** I'm a cook. I work in a restaurant near the river.\n> **Khoa:** What time do you finish work?\n> **Ben:** At eleven, but I'm very quiet when I come home.\n> **Khoa:** Do you smoke?\n> **Ben:** No, I don't.\n> **Khoa:** Do you play music at home?\n> **Ben:** Yes, I do. I play the guitar, but not in the evening.\n> **Khoa:** How often do you clean the kitchen?\n> **Ben:** Every day! I'm a cook.\n> **Năm câu hỏi của Khoa:** nghề, giờ giấc, thói quen hút thuốc, tiếng ồn, việc dọn dẹp. Mỗi câu hỏi một điều có thể gây cãi nhau.\n\nĐó là lời đáp cho câu hỏi đầu bài. Bạn có thể thay bằng năm điều quan trọng nhất với mình.\n\n## 4. Giữ cuộc trò chuyện tiếp tục\n\nNgười mới học hay trả lời một chữ rồi dừng. Hãy dùng quy tắc **trả lời + thêm một ý + hỏi lại**.\n\n> [!EXAMPLE] Ví dụ 2: Từ câu trả lời cụt đến câu trả lời tốt\n> **Hỏi:** *Do you play any sports?*\n> **Cụt:** *Yes.*\n> **Đủ ngữ pháp:** *Yes, I do.*\n> **Tốt:** *Yes, I do. I play badminton with my cousin on Saturdays.* **What about you?**\n> **Vì sao tốt:** người nghe có ba điều để nói tiếp: môn thể thao, người chơi cùng và ngày chơi.\n\n**Phát âm:** trong *Do you…?* chữ *do* thường đọc nhẹ thành /də/. Âm /ə/ là âm phổ biến nhất trong tiếng Anh, xuất hiện ở những phần không nhấn: *teach***er**, **a***bout, cinem***a***, bread* **and** *butter*. Nghe quen âm này thì bạn bớt thấy người bản ngữ \"nói nuốt chữ\".",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i02_skill",
      "moduleId": "ena_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Viết email cho bạn sao cho đúng giọng?",
      "summary": "Nghe tên, nơi chốn, ngày giờ. Viết email thân mật, nối câu bằng and, but, or.",
      "externalUrl": "https://www.youtube.com/watch?v=t3yBe0pPXjg",
      "contentText": "> Câu hỏi của bài: **bạn vừa chuyển đến thành phố mới và muốn viết cho một người bạn nước ngoài. Mở đầu và kết thúc thế nào cho tự nhiên?**\n\nHọc xong bài này, bạn bắt được tên, nơi, ngày, giờ khi nghe và viết được một email thân mật 60 đến 80 từ *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 2B và 2D, trang 14, 15, 18 và 19.*\n\n## 1. Nghe lấy thông tin cụ thể\n\nBài nghe ngắn thường hỏi **ai, ở đâu, ngày nào, mấy giờ**. Trước khi nghe, hãy đọc câu hỏi và ghi sẵn loại thông tin cần nghe.\n\n- **Tên người, tên nơi** thường đứng sau *This is…, my friend…, in…, at…*\n- **Ngày** đứng sau *on*, **giờ** đứng sau *at*. Nghe được hai chữ này là biết tin quan trọng sắp đến.\n- **Bẫy thường gặp:** người nói đổi ý. *Let's meet at six. Oh no, sorry, half past six.* Đáp án là 6:30.\n\n> [!EXAMPLE] Ví dụ 1: Luyện nghe theo cặp\n> Một bạn đọc to hai lần, bạn kia che đoạn này lại và ghi thông tin.\n> *\"Hi, this is Kate. I'm a tour guide in Hoi An. I work from Monday to Friday, but I don't work on Wednesday. I start at eight and finish at four. On Saturday, I play badminton with my friend Thao at the sports center. We start at five thirty.\"*\n> **Cần ghi:** tên, nơi làm, ngày nghỉ giữa tuần, giờ tan làm, giờ chơi thứ Bảy.\n> **Đáp án:** *Kate, Hoi An, Wednesday, four o'clock, five thirty.*\n\n## 2. Bố cục một email thân mật\n\n| Phần | Mẫu câu |\n| :--- | :--- |\n| Chào | Hi Sam, / Hello Anna, / Dear Tom, |\n| Mở đầu | How are you? / How are things? / Thanks for your email. |\n| Nội dung | I live in… now. / I work in… / On weekends, I… |\n| Báo sắp kết thúc | Write soon. / That's all for now. / Tell me about your new job. |\n| Kết | See you soon, / Take care, / Best wishes, / Love, |\n| Ký tên | Linh |\n\nĐó là lời đáp cho câu hỏi đầu bài. Email cho giảng viên hoặc công ty thì khác: *Dear Ms. Green,* rồi vào việc ngay, kết bằng *Best regards,* và tên đầy đủ. Đừng dùng *Love,* hay biểu tượng cảm xúc.\n\n## 3. Nối câu bằng and, but, or\n\n- **and** thêm ý: *I work in a coffee shop and I study in the evening.*\n- **but** nêu điều trái ngược: *My room is small, but it's cheap.* Trước but thường có dấu phẩy khi nối hai câu.\n- **or** nêu lựa chọn, hoặc dùng trong câu phủ định: *We cook or go out. I don't drink tea or coffee.*\n\n> [!EXAMPLE] Ví dụ 2: Sửa email cho mượt hơn\n> **Bản nháp:** *Hi Sam. I live in Da Nang now. I like it. I don't know many people. I work in a hotel. I start at two. I finish at ten. In the morning I go swimming. In the morning I study. Bye.*\n> **Bản sửa:**\n> *Hi Sam,*\n> *How are you? I live in Da Nang now. I like it here,* **but** *I don't know many people. I work in a hotel. I start at two* **and** *finish at ten, so in the morning I go swimming* **or** *study at home. What about you? Do you still play the guitar?*\n> *Write soon,*\n> *Linh*\n> **Đã sửa gì:** thêm câu hỏi thăm, nối câu ngắn, bỏ phần lặp \"In the morning\", hỏi lại người nhận và kết đúng kiểu.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Hai lần chia động từ:** *She doesn't likes* và *Does he works?* đều sai. Đã có does thì động từ về dạng gốc.\n> **Dùng be với động từ thường:** *I'm work in a bank* sai, phải là *I work in a bank*.\n> **Quên giới từ:** *listen music, go to shopping* sai, phải là *listen* **to** *music, go shopping*.\n> **Chọn đáp án khi mới nghe con số đầu tiên:** hãy nghe hết câu, vì người nói có thể đổi ý.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chia động từ: *My mother (teach) ...... math. She (not / work) ...... on Friday. ...... she (like) ...... her job?*\n2. Đặt câu hỏi cho phần in đậm: *He works* **in a museum***. They get up* **at six***. I live* **with my aunt**.\n3. Viết email 60 đến 80 từ cho một người bạn nước ngoài về cuộc sống hiện tại của bạn. Dùng ít nhất một *and*, một *but* và hai câu hỏi.\n\n*Đáp án: (1) teaches, doesn't work, Does … like. (2) Where does he work? What time do they get up? Who do you live with? (3) Bài mở, hãy dùng bảng bố cục để tự soát.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Present simple](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/present-simple).\n- [British Council LearnEnglish: Question forms](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/question-forms).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i02_fc",
      "moduleId": "ena_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 2: Work and play (10 thẻ)",
      "summary": "Nghề nghiệp, hoạt động lúc rảnh, hiện tại đơn và email thân mật.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ena_fc02_1",
            "front": "Hỏi nghề của một người",
            "back": "What do you do? / What's your job?"
          },
          {
            "id": "ena_fc02_2",
            "front": "receptionist",
            "back": "lễ tân: She answers the phone."
          },
          {
            "id": "ena_fc02_3",
            "front": "Ngôi he/she của: go, teach, study, have",
            "back": "goes, teaches, studies, has"
          },
          {
            "id": "ena_fc02_4",
            "front": "Phủ định của: He works on Sundays.",
            "back": "He doesn't work on Sundays."
          },
          {
            "id": "ena_fc02_5",
            "front": "Trả lời ngắn: Does she cook?",
            "back": "Yes, she does. / No, she doesn't."
          },
          {
            "id": "ena_fc02_6",
            "front": "go, play hay do? … yoga, … swimming, … the guitar",
            "back": "do yoga, go swimming, play the guitar"
          },
          {
            "id": "ena_fc02_7",
            "front": "Hỏi mức độ thường xuyên đi mua sắm",
            "back": "How often do you go shopping?"
          },
          {
            "id": "ena_fc02_8",
            "front": "and, but, or dùng để làm gì?",
            "back": "and thêm ý, but trái ngược, or lựa chọn"
          },
          {
            "id": "ena_fc02_9",
            "front": "Hai cách kết email cho bạn bè",
            "back": "Take care, / See you soon,"
          },
          {
            "id": "ena_fc02_10",
            "front": "Quy tắc trả lời để giữ cuộc trò chuyện",
            "back": "Trả lời + thêm một ý + hỏi lại: What about you?"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i02_quiz",
      "moduleId": "ena_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 2: Work and play (10 câu • 12 phút)",
      "summary": "Kiểm tra nghề nghiệp, hiện tại đơn, câu hỏi, từ nối và đọc email.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "ena_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Ai chăm sóc người bệnh trong bệnh viện?",
            "options": [
              {
                "id": "a",
                "text": "A nurse"
              },
              {
                "id": "b",
                "text": "An accountant"
              },
              {
                "id": "c",
                "text": "A receptionist"
              },
              {
                "id": "d",
                "text": "A tour guide"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nurse là y tá, điều dưỡng. Accountant là kế toán, receptionist là lễ tân, tour guide là hướng dẫn viên.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "ena_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: My sister ...... economics at university.",
            "options": [
              {
                "id": "a",
                "text": "study"
              },
              {
                "id": "b",
                "text": "studies"
              },
              {
                "id": "c",
                "text": "studys"
              },
              {
                "id": "d",
                "text": "studying"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chủ ngữ là she. Study kết thúc bằng phụ âm + y nên đổi thành studies.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "ena_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "He doesn't works on Monday."
              },
              {
                "id": "b",
                "text": "He don't work on Monday."
              },
              {
                "id": "c",
                "text": "He doesn't work on Monday."
              },
              {
                "id": "d",
                "text": "He isn't work on Monday."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Với he dùng doesn't và động từ ở dạng gốc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "ena_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I don't like tea ...... coffee.",
            "options": [
              {
                "id": "a",
                "text": "but"
              },
              {
                "id": "b",
                "text": "and"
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
              "d"
            ],
            "explanation": "Trong câu phủ định, nối hai thứ bằng or.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "ena_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: ...... B: I'm a delivery driver.",
            "options": [
              {
                "id": "a",
                "text": "What are you doing?"
              },
              {
                "id": "b",
                "text": "What do you do?"
              },
              {
                "id": "c",
                "text": "How are you?"
              },
              {
                "id": "d",
                "text": "Where do you live?"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "What do you do? hỏi về nghề. What are you doing? hỏi việc đang làm lúc này.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "ena_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu trả lời là \"At half past nine.\" Câu hỏi nào phù hợp?",
            "options": [
              {
                "id": "a",
                "text": "What time does the shop open?"
              },
              {
                "id": "b",
                "text": "How often does the shop open?"
              },
              {
                "id": "c",
                "text": "Where does the shop open?"
              },
              {
                "id": "d",
                "text": "What time does the shop opens?"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Câu trả lời là giờ nên hỏi What time. Sau does, động từ ở dạng gốc: open.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "ena_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Hi Leo, thanks for your email. I have a new job! I work in a bookshop near the station. I start at nine and finish at five, but on Fridays I finish at three. I don't work on weekends. Write soon, Mia\" Mia tan làm lúc mấy giờ vào thứ Sáu?",
            "options": [
              {
                "id": "a",
                "text": "At nine"
              },
              {
                "id": "b",
                "text": "At five"
              },
              {
                "id": "c",
                "text": "She doesn't work on Fridays"
              },
              {
                "id": "d",
                "text": "At three"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Sau but là ngoại lệ: on Fridays I finish at three.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "ena_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: We ...... soccer after school.",
            "options": [
              {
                "id": "a",
                "text": "go"
              },
              {
                "id": "b",
                "text": "do"
              },
              {
                "id": "c",
                "text": "play"
              },
              {
                "id": "d",
                "text": "make"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Môn thể thao có bóng đi với play.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "ena_q02_9",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nghe: \"Let's meet on Tuesday at six. Oh, sorry, I work on Tuesday. What about Thursday, same time?\" Hẹn khi nào?",
            "options": [
              {
                "id": "a",
                "text": "Thursday at six"
              },
              {
                "id": "b",
                "text": "Tuesday at six"
              },
              {
                "id": "c",
                "text": "Thursday at seven"
              },
              {
                "id": "d",
                "text": "Tuesday at seven"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Người nói đổi từ Tuesday sang Thursday, còn \"same time\" giữ nguyên giờ là six.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 2"
          },
          {
            "id": "ena_q02_10",
            "type": "SINGLE_CHOICE",
            "content": "Bạn viết email xin tài liệu cho một giảng viên mới gặp. Cách mở và kết nào phù hợp?",
            "options": [
              {
                "id": "a",
                "text": "Hey! … Love,"
              },
              {
                "id": "b",
                "text": "Dear Ms. Green, … Best regards,"
              },
              {
                "id": "c",
                "text": "Hi there! … Bye bye,"
              },
              {
                "id": "d",
                "text": "What's up? … Take care,"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Người nhận là giảng viên nên dùng lời chào và lời kết trang trọng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 2"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i03_freq",
      "moduleId": "ena_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Nói về gia đình và những việc cả nhà hay làm như thế nào?",
      "summary": "Từ vựng gia đình, trạng từ và cụm từ chỉ mức thường xuyên.",
      "externalUrl": "https://www.youtube.com/watch?v=gCs4knrlnD4",
      "contentText": "> Câu hỏi của bài: **\"I always am late\" hay \"I'm always late\"? \"Always I get up early\" hay \"I always get up early\"?**\n\nHọc xong bài này, bạn giới thiệu được các thành viên trong gia đình và nói mức độ thường xuyên của một việc, đặt từ đúng chỗ *(CLO1, CLO2)*.\n\n*Dùng cùng giáo trình, bài 3A, trang 22 và 23.*\n\n## 1. Gia đình\n\n| Nam | Nữ | Chung |\n| :--- | :--- | :--- |\n| father (dad) | mother (mom) | parents |\n| grandfather (grandpa) | grandmother (grandma) | grandparents |\n| son | daughter | children |\n| brother | sister | siblings |\n| husband | wife | a couple |\n| uncle | aunt | |\n| nephew | niece | |\n| father-in-law | mother-in-law | in-laws |\n| | | cousin (nam hoặc nữ) |\n\nTiếng Việt phân biệt anh, em, cô, dì, thím, còn tiếng Anh thì ít từ hơn. Khi cần rõ, thêm *older* hoặc *younger*: *my* **older** *brother, my* **younger** *sister*. Khi cần nói bên nào, thêm *on my mother's side*. Lưu ý *parents* là bố mẹ, còn \"họ hàng\" nói chung là *relatives*.\n\n**Nói về số người:** *There are five people in my family. I have two brothers. I'm an only child* (con một). Không nói *My family has five people* trong bài thi viết trang trọng, dù người nghe vẫn hiểu.\n\n## 2. Trạng từ chỉ mức thường xuyên\n\n| Từ | Khoảng bao nhiêu phần trăm số lần | Ví dụ |\n| :--- | :---: | :--- |\n| **always** | 100% | I **always** have breakfast. |\n| **usually** | 80–90% | We **usually** eat at seven. |\n| **often** | 60–70% | My dad **often** cooks. |\n| **sometimes** | 30–50% | She **sometimes** works late. |\n| **hardly ever** | 5–10% | They **hardly ever** argue. |\n| **never** | 0% | I **never** drink coffee at night. |\n\nCác con số chỉ để hình dung, không phải quy tắc.\n\n**Vị trí:**\n\n- **Trước động từ thường:** *I* **always get** *up early.*\n- **Sau động từ be:** *I***'m always** *late.*\n- **Giữa trợ động từ và động từ chính:** *I don't* **often** *eat out. Do you* **usually** *walk to school?*\n- **Never** đã mang nghĩa phủ định, nên không dùng cùng *don't*: *I never smoke*, không phải *I don't never smoke*.\n\nĐó là lời đáp cho câu hỏi đầu bài: *I'm always late* và *I always get up early*.\n\n## 3. Cụm từ chỉ mức thường xuyên\n\nCác cụm này đứng ở **cuối câu**:\n\n- **every** day / week / Sunday\n- **once** a week, **twice** a month, **three times** a year\n- **on** Mondays, **on** weekends\n\nKhông nói *one time a week* hay *two times a week* trong bài thi; hãy dùng *once* và *twice*. Từ ba lần trở lên mới dùng *times*.\n\n> [!EXAMPLE] Ví dụ 1: Từ bảng khảo sát đến câu nói\n> **Một bạn ghi lại 30 ngày của gia đình mình:** ăn tối cùng nhau 27 ngày, xem phim cùng nhau 4 lần, cãi nhau 1 lần, gọi video cho bà mỗi Chủ nhật.\n> **27/30 = 90%:** *We* **usually** *have dinner together.*\n> **4 lần trong 30 ngày, khoảng một lần mỗi tuần:** *We watch a movie together* **once a week**.\n> **1 lần:** *We* **hardly ever** *argue.*\n> **Mỗi Chủ nhật:** *We video call my grandma* **every Sunday**.\n> **Chú ý:** 27 trên 30 chưa phải *always*. Nói đúng mức giúp người nghe tin bạn.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo Điều tra dân số và nhà ở giữa kỳ, vào ngày 1/4/2024 Việt Nam có **101.112.656 người** sống trong **28.146.939 hộ**. Chia hai số này cho nhau được khoảng 3,6 người mỗi hộ (phép tính của chúng tôi). Hãy so với nhà bạn: *There are about 3.6 people in an average household in Vietnam. There are five people in mine.*\n> Nguồn: [Cục Thống kê, tháng 1/2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2025/01/thong-cao-bao-chi-ket-qua-dieu-tra-dan-so-va-nha-o-giua-ky-nam-2024/)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i03_like",
      "moduleId": "ena_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Nói mình thích và ghét điều gì sao cho đúng ngữ pháp?",
      "summary": "love, like, enjoy, don't mind, hate với danh từ hoặc động từ thêm -ing.",
      "externalUrl": "https://www.youtube.com/watch?v=Zy1nnjDL7o8",
      "contentText": "> Câu hỏi của bài: **bạn được mời đi hát karaoke mà bạn không thích hát. Nói thế nào cho thật mà không làm bạn mình buồn?**\n\nHọc xong bài này, bạn nói được năm mức thích và ghét, thêm -ing đúng chính tả và nêu lý do ngắn *(CLO1, CLO2, CLO3)*.\n\n*Dùng cùng giáo trình, bài 3C, trang 26 và 27.*\n\n## 1. Năm mức thích và ghét\n\n| Mức | Động từ | Ví dụ |\n| :---: | :--- | :--- |\n| ++ | **love** | I **love** cooking for my family. |\n| + | **like / enjoy** | She **enjoys** reading. |\n| 0 | **don't mind** | I **don't mind** getting up early. |\n| − | **don't like** | He **doesn't like** crowded places. |\n| − − | **hate** | They **hate** waiting. |\n\nSau các động từ này là **danh từ** (*I love coffee*) hoặc **động từ thêm -ing** (*I love making coffee*). *Don't mind* nghĩa là \"không phiền, sao cũng được\": không thích lắm nhưng cũng không khó chịu.\n\nNgười Mỹ cũng nói *I like to cook*. Trong khóa này, hãy dùng **-ing** vì dùng được cho cả năm động từ, còn *enjoy* và *don't mind* thì **chỉ** đi với -ing.\n\n## 2. Chính tả khi thêm -ing\n\n| Quy tắc | Ví dụ |\n| :--- | :--- |\n| Đa số: thêm -ing | cook → cooking, study → studying, play → playing |\n| Kết thúc bằng e câm: bỏ e | dance → dancing, make → making |\n| Một nguyên âm + một phụ âm, nhấn cuối: gấp đôi phụ âm | run → running, swim → swimming, shop → shopping |\n| Kết thúc bằng -ie: đổi thành -y | lie → lying |\n\nGiữ nguyên y ở *studying*, khác với *studies*. Không gấp đôi w, x, y: *playing, showing, fixing*.\n\n## 3. Hoạt động để nói về sở thích\n\n- **Ở nhà:** *baking, drawing, playing board games, watching series, taking care of plants*\n- **Ra ngoài:** *hiking, riding a bike, taking photos, going to concerts, trying new food*\n- **Với người khác:** *singing karaoke, volunteering, visiting relatives, joining a club*\n\n> [!EXAMPLE] Ví dụ 1: Nói thật mà vẫn dễ chịu\n> **Quá thẳng:** *No. I hate singing.*\n> **Thật và nhẹ nhàng:** *Thanks for asking! I* **don't really like** *singing, but I* **love listening***. Can I come and just listen?*\n> **Có ba phần:** cảm ơn; nói thật bằng *don't really like* thay cho *hate*; đề nghị một cách khác.\n\nĐó là lời đáp cho câu hỏi đầu bài. Trong tiếng Anh, *I hate…* nghe khá mạnh. Với người mới quen, *don't really like* hoặc *I'm not a big fan of…* thường phù hợp hơn.\n\n## 4. Thêm lý do và đồng ý với người khác\n\n- **Lý do:** *I like hiking* **because** *it's quiet.* Sau because phải là một câu đủ chủ ngữ và động từ.\n- **Cũng vậy:** *I* **also** *like hiking.* (also đứng trước động từ) hoặc *I like hiking,* **too**. (too đứng cuối câu).\n- **Trong câu phủ định** dùng *either*: *I don't like coffee,* **either**.\n- **Đáp nhanh:** *I love pizza. — Me too! / I don't like rain. — Me neither.*\n\n> [!EXAMPLE] Ví dụ 2: Hai người trái tính nhau\n> *My cousin Phuc and I are very different. He* **loves going** *out and he's always with friends. I* **prefer staying** *home with a book. He* **hates getting** *up early, but I* **don't mind** *it because mornings are quiet. We* **both like cooking***, so on Sundays he makes the noise and I make the soup.*\n> **Cách viết theo:** một câu mở, hai điểm khác nhau nối bằng but, một điểm giống nhau dùng *both*, một câu kết vui.",
      "config": {},
      "estimatedMinutes": 27,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i03_skill",
      "moduleId": "ena_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Rủ bạn đi chơi và từ chối thế nào cho khéo?",
      "summary": "Đọc quét để tìm thông tin câu lạc bộ, rủ rê, nhận lời, từ chối và chốt hẹn.",
      "externalUrl": "https://www.youtube.com/watch?v=UFnQ0gxef2A",
      "contentText": "> Câu hỏi của bài: **bạn bận tối thứ Sáu. Vì sao chỉ nói \"No, I can't\" lại dễ mất một người bạn?**\n\nHọc xong bài này, bạn tìm nhanh được thông tin trong một trang web ngắn, rủ và trả lời lời rủ, rồi chốt giờ và nơi gặp *(CLO1, CLO2, CLO3, CLO4)*.\n\n*Dùng cùng giáo trình, bài 3B và 3D, trang 24, 25, 28 và 29.*\n\n## 1. Đọc quét (scanning)\n\nĐọc quét là đưa mắt nhanh qua bài để tìm **một** thông tin, không đọc hết. Bạn làm việc này mỗi ngày khi tìm giờ chiếu phim. Ba bước:\n\n1. Xác định **loại** thông tin: con số, tên riêng, ngày, địa chỉ hay giá tiền.\n2. Tìm **hình dạng** của nó: số, chữ hoa, dấu @, chữ *a.m.* hoặc *p.m.*\n3. Đọc kỹ **câu chứa nó** để chắc chắn, vì bài thi hay đặt hai con số gần nhau.\n\n> [!EXAMPLE] Ví dụ 1: Tìm câu lạc bộ phù hợp\n> **Green Feet Hiking Club:** *We walk in the hills every Sunday from 6 a.m. to 11 a.m. New members are always welcome. It's free, but bring your own water.*\n> **Shutter Photo Club:** *We meet twice a month, on Saturday afternoons. Classes for beginners cost 100,000 dong. You don't need an expensive camera. Your phone is fine.*\n> **Second Page Book Club:** *Do you enjoy reading in English? We meet on Wednesdays at 7 p.m. at the city library. We usually read one short book a month.*\n> **Ai hợp với câu lạc bộ nào?**\n> *Hanh works from Monday to Saturday and doesn't want to pay.* → **Green Feet**\n> *Bao is free on Saturdays and has a new phone.* → **Shutter**\n> *Vy hates getting up early and wants to improve her English.* → **Second Page**\n> **Cách tìm:** với Hanh, quét tìm *Sunday* và *free*; với Bao, quét tìm *Saturday* và *phone*; với Vy, loại ngay chỗ có *6 a.m.* rồi tìm *English*.\n\n## 2. Rủ và trả lời\n\n| Việc cần làm | Mẫu câu |\n| :--- | :--- |\n| Hỏi có rảnh không | Are you free on Friday? / What are you doing tonight? |\n| Rủ | Would you like to **see** a movie? / Do you want to **come**? / Let's **go** together. / How about **having** dinner? |\n| Nhận lời | Sure, I'd love to! / That sounds great. / Good idea! |\n| Từ chối | I'm sorry, I can't. I have to work. / I'd love to, but I'm busy. |\n| Đề nghị cách khác | How about Saturday? / Maybe next week? |\n| Chốt hẹn | What time? / Where do you want to meet? / See you at seven! |\n\n**Ngữ pháp trong mẫu câu:** *Would you like* **to** *+ động từ gốc*; *Let's + động từ gốc*; *How about + động từ-ing hoặc danh từ*. *Would you like…?* là lời mời, khác với *Do you like…?* là hỏi sở thích.\n\n## 3. Từ chối khéo\n\nCông thức bốn phần: **cảm ơn hoặc xin lỗi + lý do ngắn + đề nghị khác + lời thân thiện**.\n\n> [!EXAMPLE] Ví dụ 2: Từ một lời từ chối đến một cuộc hẹn\n> **Tom:** Hi, An! Are you free on Friday evening? Would you like to see the new movie?\n> **An:** Oh, I'd love to, but I'm working on Friday. How about Saturday?\n> **Tom:** Saturday's good. What time?\n> **An:** There's a show at 7:30. Let's meet at seven in front of the theater.\n> **Tom:** Great! Do you want to have dinner first?\n> **An:** Good idea. How about six, then?\n> **Tom:** Perfect. See you on Saturday at six!\n> **Chốt lại:** thứ Bảy, 6 giờ, ăn tối rồi xem phim lúc 7:30. Giờ hẹn đã đổi từ 7:00 thành 6:00, đúng loại bẫy hay gặp trong bài nghe.\n\nĐó là lời đáp cho câu hỏi đầu bài: *No, I can't* không sai ngữ pháp, nhưng người nghe hiểu là \"tôi không muốn đi với bạn\". Thêm lý do và một ngày khác thì lời từ chối trở thành lời hẹn.\n\n**Ngữ điệu:** *I'd* **LOVE** *to* cần lên giọng ở *love*. Nói đều đều thì người nghe tưởng bạn không vui. Hãy tập nói to hơn và cười khi nói.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Đặt trạng từ sai chỗ:** *I go often swimming* sai, phải là *I* **often go** *swimming*.\n> **Quên -ing sau enjoy:** *I enjoy to read* sai, phải là *I enjoy* **reading**.\n> **Nhầm Do you like và Would you like:** *Do you like some tea?* không phải lời mời.\n> **Dùng too trong câu phủ định:** phải dùng *either*.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Đặt từ trong ngoặc vào đúng chỗ: *He is late for class (never). We eat out (hardly ever). Do you help at home (usually)?*\n2. Viết dạng -ing: *swim, write, study, sit, lie*\n3. Theo cặp, đóng vai: một người rủ, một người từ chối khéo rồi đề nghị ngày khác. Đổi vai và chốt được giờ, ngày, nơi gặp.\n\n*Đáp án: (1) He is never late for class. We hardly ever eat out. Do you usually help at home? (2) swimming, writing, studying, sitting, lying. (3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Verbs followed by '-ing' or infinitive](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/verbs-followed-ing-or-infinitive).\n- [British Council LearnEnglish: Question forms](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/question-forms).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i03_fc",
      "moduleId": "ena_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 3: People in my life (10 thẻ)",
      "summary": "Gia đình, mức độ thường xuyên, sở thích và lời mời.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ena_fc03_1",
            "front": "Con trai của anh chị em bạn là",
            "back": "nephew"
          },
          {
            "id": "ena_fc03_2",
            "front": "niece, cousin, aunt",
            "back": "cháu gái, anh chị em họ, cô hoặc dì"
          },
          {
            "id": "ena_fc03_3",
            "front": "Trạng từ chỉ mức thường xuyên đứng ở đâu?",
            "back": "Trước động từ thường, sau be"
          },
          {
            "id": "ena_fc03_4",
            "front": "Nói \"một lần một tuần, hai lần một tháng\"",
            "back": "once a week, twice a month"
          },
          {
            "id": "ena_fc03_5",
            "front": "Sau enjoy và don't mind dùng gì?",
            "back": "Danh từ hoặc động từ thêm -ing"
          },
          {
            "id": "ena_fc03_6",
            "front": "Dạng -ing của: run, make, study, lie",
            "back": "running, making, studying, lying"
          },
          {
            "id": "ena_fc03_7",
            "front": "Rủ bạn xem phim (Would you like…)",
            "back": "Would you like to see a movie?"
          },
          {
            "id": "ena_fc03_8",
            "front": "Từ chối khéo gồm bốn phần nào?",
            "back": "Cảm ơn hoặc xin lỗi, lý do ngắn, đề nghị khác, lời thân thiện"
          },
          {
            "id": "ena_fc03_9",
            "front": "Đồng ý với: I don't like rain.",
            "back": "Me neither. / I don't, either."
          },
          {
            "id": "ena_fc03_10",
            "front": "Do you like tea? và Would you like some tea? khác nhau thế nào?",
            "back": "Câu đầu hỏi sở thích, câu sau là lời mời"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i03_quiz",
      "moduleId": "ena_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 3: People in my life (10 câu • 12 phút)",
      "summary": "Kiểm tra gia đình, mức độ thường xuyên, -ing, đọc quét và lời mời.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "ena_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Con gái của chú bạn là gì của bạn?",
            "options": [
              {
                "id": "a",
                "text": "niece"
              },
              {
                "id": "b",
                "text": "aunt"
              },
              {
                "id": "c",
                "text": "cousin"
              },
              {
                "id": "d",
                "text": "sister-in-law"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Con của chú, bác, cô, dì đều là cousin, không phân biệt nam nữ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "ena_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "She is always on time."
              },
              {
                "id": "b",
                "text": "She always is on time."
              },
              {
                "id": "c",
                "text": "Always she is on time."
              },
              {
                "id": "d",
                "text": "She is on time always never."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trạng từ chỉ mức thường xuyên đứng sau be.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "ena_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I enjoy ...... photos of my city.",
            "options": [
              {
                "id": "a",
                "text": "take"
              },
              {
                "id": "b",
                "text": "taking"
              },
              {
                "id": "c",
                "text": "to take"
              },
              {
                "id": "d",
                "text": "takes"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Enjoy chỉ đi với danh từ hoặc động từ thêm -ing. Take bỏ e khi thêm -ing.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "ena_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Huy đi bơi vào thứ Ba và thứ Năm mỗi tuần. Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Huy goes swimming once a week."
              },
              {
                "id": "b",
                "text": "Huy hardly ever goes swimming."
              },
              {
                "id": "c",
                "text": "Huy goes swimming two time a week."
              },
              {
                "id": "d",
                "text": "Huy goes swimming twice a week."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hai lần mỗi tuần là twice a week.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "ena_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: I don't like horror movies. B: ......",
            "options": [
              {
                "id": "a",
                "text": "Me too."
              },
              {
                "id": "b",
                "text": "I like, too."
              },
              {
                "id": "c",
                "text": "So do I."
              },
              {
                "id": "d",
                "text": "Me neither."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đồng ý với câu phủ định dùng Me neither.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "ena_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là lời mời?",
            "options": [
              {
                "id": "a",
                "text": "Do you like dinner?"
              },
              {
                "id": "b",
                "text": "What do you have for dinner?"
              },
              {
                "id": "c",
                "text": "Would you like to have dinner with us?"
              },
              {
                "id": "d",
                "text": "Do you usually have dinner at six?"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Would you like to… dùng để mời. Các câu khác hỏi về sở thích hoặc thói quen.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "ena_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Bạn không đi được sinh nhật của Sara. Câu trả lời nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "I'd love to, but I have an exam that day. How about dinner on Sunday?"
              },
              {
                "id": "b",
                "text": "No, I can't."
              },
              {
                "id": "c",
                "text": "I hate parties."
              },
              {
                "id": "d",
                "text": "Maybe."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Câu này có lời thân thiện, lý do ngắn và một đề nghị khác.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "ena_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"City Runners: We meet on Tuesdays and Saturdays at 5:30 a.m. in River Park. It's free for students. Other members pay 50,000 dong a month.\" Một sinh viên trả bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "50,000 dong a month"
              },
              {
                "id": "b",
                "text": "Nothing"
              },
              {
                "id": "c",
                "text": "50,000 dong a week"
              },
              {
                "id": "d",
                "text": "5,300 dong"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bài viết \"It's free for students\". Số 50,000 dành cho các thành viên khác.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "ena_q03_9",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Would you like ...... a movie tonight?",
            "options": [
              {
                "id": "a",
                "text": "see"
              },
              {
                "id": "b",
                "text": "seeing"
              },
              {
                "id": "c",
                "text": "to see"
              },
              {
                "id": "d",
                "text": "sees"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Would you like đi với to + động từ gốc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 3"
          },
          {
            "id": "ena_q03_10",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nghe: \"Let's meet at eight. Hmm, the bus is slow. How about a quarter to eight?\" Giờ hẹn là mấy giờ?",
            "options": [
              {
                "id": "a",
                "text": "8:00"
              },
              {
                "id": "b",
                "text": "8:15"
              },
              {
                "id": "c",
                "text": "7:15"
              },
              {
                "id": "d",
                "text": "7:45"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "A quarter to eight là 8 giờ kém 15, tức 7:45.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 3"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i03_midterm",
      "moduleId": "ena_m03",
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
            "id": "ena_qm_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: My parents ...... teachers.",
            "options": [
              {
                "id": "a",
                "text": "are"
              },
              {
                "id": "b",
                "text": "is"
              },
              {
                "id": "c",
                "text": "am"
              },
              {
                "id": "d",
                "text": "be"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "My parents là hai người, tương đương they, nên dùng are.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ena_qm_2",
            "type": "SINGLE_CHOICE",
            "content": "Người đến từ Japan được gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Japan"
              },
              {
                "id": "b",
                "text": "Japanese"
              },
              {
                "id": "c",
                "text": "Japanish"
              },
              {
                "id": "d",
                "text": "Japaner"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Quốc tịch của Japan là Japanese.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ena_qm_3",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Where ...... your sister live?",
            "options": [
              {
                "id": "a",
                "text": "is"
              },
              {
                "id": "b",
                "text": "do"
              },
              {
                "id": "c",
                "text": "does"
              },
              {
                "id": "d",
                "text": "are"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Your sister là ngôi thứ ba số ít, động từ thường live cần trợ động từ does.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ena_qm_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "This is the room of brother my."
              },
              {
                "id": "b",
                "text": "This is my brother room's."
              },
              {
                "id": "c",
                "text": "This is my brothers' the room."
              },
              {
                "id": "d",
                "text": "This is my brother's room."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Sở hữu của một người thêm 's ngay sau người đó: my brother's room.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ena_qm_5",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: What do you do? B: ......",
            "options": [
              {
                "id": "a",
                "text": "I'm doing my homework."
              },
              {
                "id": "b",
                "text": "I'm a nurse."
              },
              {
                "id": "c",
                "text": "I'm fine, thanks."
              },
              {
                "id": "d",
                "text": "I do it every day."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "What do you do? hỏi nghề nghiệp, khác với What are you doing?",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ena_qm_6",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: She ...... TV in the evening. She prefers books.",
            "options": [
              {
                "id": "a",
                "text": "doesn't watch"
              },
              {
                "id": "b",
                "text": "doesn't watches"
              },
              {
                "id": "c",
                "text": "don't watch"
              },
              {
                "id": "d",
                "text": "isn't watch"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phủ định của ngôi thứ ba là doesn't + động từ gốc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ena_qm_7",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nghe số điện thoại \"oh nine one, double three five, seven two eight\". Số nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "091 355 728"
              },
              {
                "id": "b",
                "text": "091 235 728"
              },
              {
                "id": "c",
                "text": "091 353 728"
              },
              {
                "id": "d",
                "text": "091 335 728"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Double three là 33, theo sau là five, nên nhóm giữa là 335.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ena_qm_8",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Hi, I'm Rosa. I'm from Mexico, but I live in Canada. I'm a chef. I work in the evenings, so I study English in the morning.\" Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Rosa works in Mexico."
              },
              {
                "id": "b",
                "text": "Rosa is an English teacher."
              },
              {
                "id": "c",
                "text": "Rosa studies before work."
              },
              {
                "id": "d",
                "text": "Rosa works in the morning."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Rosa học buổi sáng và làm việc buổi tối, nên học trước khi đi làm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ena_qm_9",
            "type": "SINGLE_CHOICE",
            "content": "Mẹ của mẹ bạn là ai?",
            "options": [
              {
                "id": "a",
                "text": "grandmother"
              },
              {
                "id": "b",
                "text": "aunt"
              },
              {
                "id": "c",
                "text": "mother-in-law"
              },
              {
                "id": "d",
                "text": "niece"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mẹ của bố hoặc mẹ là grandmother. Mother-in-law là mẹ của vợ hoặc chồng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ena_qm_10",
            "type": "SINGLE_CHOICE",
            "content": "Đặt từ đúng chỗ: \"They eat meat.\" (never)",
            "options": [
              {
                "id": "a",
                "text": "They eat never meat."
              },
              {
                "id": "b",
                "text": "They never eat meat."
              },
              {
                "id": "c",
                "text": "Never they eat meat."
              },
              {
                "id": "d",
                "text": "They don't never eat meat."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Trạng từ chỉ mức thường xuyên đứng trước động từ thường, và never không đi với don't.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ena_qm_11",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Do you mind ...... the window? — No, I don't mind ...... it.",
            "options": [
              {
                "id": "a",
                "text": "open / to close"
              },
              {
                "id": "b",
                "text": "to open / closing"
              },
              {
                "id": "c",
                "text": "opening / closing"
              },
              {
                "id": "d",
                "text": "opening / close"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mind luôn đi với động từ thêm -ing.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ena_qm_12",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là lời đáp cho \"Would you like to go hiking on Sunday?\"",
            "options": [
              {
                "id": "a",
                "text": "Yes, I go hiking."
              },
              {
                "id": "b",
                "text": "I like Sunday."
              },
              {
                "id": "c",
                "text": "I'm hiking now."
              },
              {
                "id": "d",
                "text": "That sounds great! What time?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Lời rủ cần được nhận hoặc từ chối. Câu này nhận lời và hỏi giờ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ena_qm_13",
            "type": "SINGLE_CHOICE",
            "content": "Bạn muốn từ chối lời mời ăn tối của đồng nghiệp mà vẫn giữ quan hệ tốt. Chọn câu phù hợp nhất.",
            "options": [
              {
                "id": "a",
                "text": "No. I'm busy."
              },
              {
                "id": "b",
                "text": "I'd love to, but I have class tonight. Are you free on Thursday?"
              },
              {
                "id": "c",
                "text": "I don't like dinner."
              },
              {
                "id": "d",
                "text": "Why do you ask me?"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu này có lời thân thiện, lý do và một ngày khác.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ena_qm_14",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Book Fair: Friday to Sunday, 9 a.m. to 8 p.m. (Sunday until 5 p.m.). Tickets are 30,000 dong. Children under 12 are free.\" Một gia đình có bố, mẹ và con gái 10 tuổi trả bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "60,000 dong"
              },
              {
                "id": "b",
                "text": "90,000 dong"
              },
              {
                "id": "c",
                "text": "30,000 dong"
              },
              {
                "id": "d",
                "text": "Nothing"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hai người lớn trả 2 × 30,000 = 60,000. Trẻ dưới 12 tuổi miễn phí.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ena_qm_15",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Book Fair: Friday to Sunday, 9 a.m. to 8 p.m. (Sunday until 5 p.m.).\" Bạn tan làm lúc 6 giờ chiều. Bạn đi được ngày nào sau giờ làm?",
            "options": [
              {
                "id": "a",
                "text": "On Sunday"
              },
              {
                "id": "b",
                "text": "On Thursday"
              },
              {
                "id": "c",
                "text": "On Monday"
              },
              {
                "id": "d",
                "text": "On Friday"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Thứ Sáu mở đến 8 p.m. Chủ nhật đóng lúc 5 p.m., còn thứ Hai và thứ Năm không có hội chợ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "ena_qm_16",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: I love Vietnamese coffee. B: ......",
            "options": [
              {
                "id": "a",
                "text": "Me neither. I drink it every day."
              },
              {
                "id": "b",
                "text": "I'm coffee, too."
              },
              {
                "id": "c",
                "text": "Me too! I drink it every day."
              },
              {
                "id": "d",
                "text": "Yes, I am."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đồng ý với câu khẳng định dùng Me too. Me neither chỉ dùng cho câu phủ định.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          }
        ]
      },
      "estimatedMinutes": 16,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i04_time",
      "moduleId": "ena_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Kể lại một ngày của mình theo giờ giấc như thế nào?",
      "summary": "Sinh hoạt hằng ngày, cách nói giờ và giới từ in, on, at.",
      "externalUrl": "https://www.youtube.com/watch?v=bq6GBbh3uhU",
      "contentText": "> Câu hỏi của bài: **at night, in the morning, on Monday morning: vì sao cùng nói về thời gian mà dùng ba giới từ khác nhau?**\n\nHọc xong bài này, bạn nói giờ theo hai cách, kể một ngày theo trình tự và chọn đúng in, on, at *(CLO1, CLO2)*.\n\n*Dùng cùng giáo trình, bài 4A, trang 30 và 31.*\n\n## 1. Các việc trong ngày\n\n| Buổi | Cụm từ |\n| :--- | :--- |\n| Sáng | wake up, get up, take a shower, get dressed, brush my teeth, have breakfast, leave home |\n| Trưa, chiều | have lunch, take a nap, finish class, get home |\n| Tối | cook dinner, do the dishes, do homework, go to bed, fall asleep |\n\n**Wake up** là mở mắt thức dậy, **get up** là ra khỏi giường. **Go to bed** là đi nằm, **fall asleep** là ngủ thiếp đi. *I wake up at six, but I get up at half past six.*\n\nKhông dùng *the* trong các cụm quen: *go* **to bed***, go* **to school***, go* **to work***, get* **home***, have* **breakfast**. Không nói *go to home*.\n\n## 2. Nói giờ\n\n| Đồng hồ | Cách đọc số | Cách nói thường ngày |\n| :---: | :--- | :--- |\n| 7:00 | seven o'clock | seven (o'clock) |\n| 7:10 | seven ten | ten past seven |\n| 7:15 | seven fifteen | a quarter past seven |\n| 7:30 | seven thirty | half past seven |\n| 7:45 | seven forty-five | a quarter to eight |\n| 7:55 | seven fifty-five | five to eight |\n\nTừ phút 1 đến 30 dùng **past** giờ hiện tại. Từ phút 31 trở đi dùng **to** giờ kế tiếp. *A.m.* là từ nửa đêm đến trưa, *p.m.* là từ trưa đến nửa đêm. 12:00 trưa là *noon*, 12:00 đêm là *midnight*.\n\n## 3. In, on, at với thời gian\n\n| Giới từ | Dùng với | Ví dụ |\n| :---: | :--- | :--- |\n| **at** | giờ, bữa ăn, thời điểm | at 6 a.m., at noon, at lunchtime, at night |\n| **on** | ngày | on Friday, on June 1, on my birthday, on Monday morning, on weekends |\n| **in** | khoảng dài hơn | in the morning, in May, in winter, in 2026 |\n\nHình dung một cái đích: *in* là vòng ngoài rộng, *on* là vòng giữa, *at* là tâm nhỏ. Đó là lời đáp cho câu hỏi đầu bài: *the morning* là một khoảng dài nên dùng *in*, *Monday morning* có tên ngày nên dùng *on*, còn *at night* là ngoại lệ phải nhớ.\n\n- **Không dùng giới từ** trước *every, this, next, last, tomorrow, today*: *I run* **every morning***. See you* **next Friday**.\n- **Từ… đến…:** *I work* **from** *nine* **to** *five.* Còn *until* chỉ điểm kết thúc: *I sleep* **until** *ten on Sundays.*\n\n> [!EXAMPLE] Ví dụ 1: Một ngày của người làm ca đêm\n> *Quan is a nurse and he works* **at night***. He gets up* **at** *four* **in the afternoon**. **First***, he takes a shower and has \"breakfast\" with his children.* **Then** *he helps them with their homework. He leaves home* **at a quarter to nine** *and starts work* **at half past nine**. **After that***, he works until six* **in the morning**. **Finally***, he goes to bed* **at** *eight, when the city wakes up.* **On Sundays** *he doesn't work, so he sleeps* **at night** *like everyone else.*\n> **Đi làm mất bao lâu?** 8:45 → 9:30 = 45 phút. Đây là ước lượng, vì anh có thể đến sớm.\n> **Từ nối trình tự:** *First, Then, After that, Finally*. Bốn từ này đủ cho mọi bài kể một ngày.\n\n**Bài tập nói:** kể một ngày của bạn trong một phút, dùng ít nhất ba mốc giờ và bốn từ nối trình tự.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i04_now",
      "moduleId": "ena_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Nói điều đang xảy ra ngay lúc này như thế nào?",
      "summary": "Thời tiết, các mùa và thì hiện tại tiếp diễn.",
      "externalUrl": "https://www.youtube.com/watch?v=rFdhrR6Dpco",
      "contentText": "> Câu hỏi của bài: **bạn gọi video cho người thân ở nước ngoài. Họ hỏi \"What's the weather like? What are you doing?\". Hai câu này cần hai kiểu trả lời nào?**\n\nHọc xong bài này, bạn tả được thời tiết và nói được việc đang diễn ra, viết đúng dạng be + -ing *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 4C, trang 34 và 35; từ vựng thời tiết ở bài 4B, trang 32.*\n\n## 1. Thời tiết và các mùa\n\n| Danh từ | Tính từ | Đang diễn ra |\n| :--- | :--- | :--- |\n| sun | It's **sunny**. | The sun is shining. |\n| rain | It's **rainy**. | It's **raining**. |\n| cloud | It's **cloudy**. | |\n| wind | It's **windy**. | The wind is blowing. |\n| snow | It's **snowy**. | It's **snowing**. |\n| fog | It's **foggy**. | |\n| storm | It's **stormy**. | |\n\n**Hỏi:** *What's the weather like?* **Trả lời:** *It's hot and sunny. It's 35 degrees.* Chủ ngữ luôn là *It*, không nói *The weather is rain*.\n\n**Nóng dần:** *freezing → cold → cool → warm → hot → boiling*. **Bốn mùa:** *spring, summer, fall (Anh: autumn), winter*. **Ở miền Nam Việt Nam:** *the dry season, the rainy season*.\n\n## 2. Thì hiện tại tiếp diễn\n\nCông thức: **am / is / are + động từ-ing**. Dùng cho việc **đang diễn ra lúc nói** hoặc **quanh thời điểm này**.\n\n| Chủ ngữ | Khẳng định | Phủ định | Câu hỏi |\n| :--- | :--- | :--- | :--- |\n| I | I**'m cooking**. | I**'m not cooking**. | **Am** I **sitting** in your seat? |\n| he / she / it | She**'s sleeping**. | She **isn't sleeping**. | **Is** she **sleeping**? |\n| you / we / they | They**'re waiting**. | They **aren't waiting**. | What **are** they **waiting** for? |\n\n- **Trả lời ngắn** dùng be: *Is it raining? Yes, it is. / No, it isn't.*\n- **Từ báo hiệu:** *now, right now, at the moment, today, this week, Look!, Listen!*\n- **Chính tả -ing** giống Bài 3.2: *sit → sitting, write → writing*.\n\nĐó là lời đáp cho câu hỏi đầu bài. *What's the weather like?* cần tính từ: *It's cold and foggy.* *What are you doing?* cần hiện tại tiếp diễn: *I'm making soup.*\n\n> [!EXAMPLE] Ví dụ 1: Cuộc gọi từ hai mùa khác nhau\n> **Aunt Lan (Toronto):** Hi, sweetie! What's the weather like in Saigon?\n> **Vy:** It's hot, about 33 degrees. What about Toronto?\n> **Aunt Lan:** It's freezing! It's snowing at the moment. I can see children outside. They're making a snowman.\n> **Vy:** Wow! What are you doing?\n> **Aunt Lan:** I'm drinking hot tea and your uncle is cleaning the car. Poor him! Are you studying?\n> **Vy:** No, I'm not. I'm sitting in a coffee shop with my friends. We're waiting for the rain to stop.\n> **Đếm thử:** có tám động từ ở hiện tại tiếp diễn: snowing, making, doing, drinking, cleaning, studying, sitting, waiting. Hãy gạch chân cả be lẫn -ing của từng câu.\n\n> [!TIP] Góc nhìn Việt Nam\n> Cùng một ngày, thời tiết ở Việt Nam có thể rất khác nhau. Sáng 21/12/2026, sương muối đầu tiên của mùa đông xuất hiện trên đỉnh Fansipan. Trạm khí tượng Sa Pa đo được mức thấp nhất trong ngày là **5,3 độ C**. Câu để tả bức ảnh ngày hôm đó: *It's freezing on Fansipan. The trees are white, and visitors are taking photos.*\n> Nguồn: [VietnamPlus, tháng 12/2026](https://www.vietnamplus.vn/lao-cai-xuat-hien-dot-suong-muoi-dau-tien-tren-dinh-fansipan-post1155876.vnp)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i04_skill",
      "moduleId": "ena_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Tả một bức ảnh và viết email về chuyến đi như thế nào?",
      "summary": "Nghe ý chính, tả ảnh kiểu TOEIC Part 1, dùng đại từ để viết không lặp.",
      "externalUrl": "https://www.youtube.com/watch?v=ihIQ8_-49Fo",
      "contentText": "> Câu hỏi của bài: **trong bài TOEIC, bạn có vài giây nhìn một bức ảnh trước khi nghe. Nên nhìn gì trước?**\n\nHọc xong bài này, bạn tả được một bức ảnh bằng năm câu, nghe ra ý chính và viết email 70 đến 90 từ về một chuyến đi *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 4B và 4D, trang 32, 33, 36 và 37.*\n\n## 1. Nghe ý chính\n\nÝ chính là câu trả lời cho *Người này đang nói về chuyện gì?*. Đừng cố nghe từng chữ. Hãy ghi lại các từ **được nhấn và lặp lại**, rồi tự hỏi chúng cùng thuộc chủ đề nào.\n\n> [!EXAMPLE] Ví dụ 1: Chi tiết hay ý chính?\n> Đọc to đoạn sau cho bạn cùng nhóm nghe một lần:\n> *\"I live in Seattle and people always ask me about the rain. Yes, it rains a lot in winter. But in July and August it's sunny almost every day! We go hiking, we eat outside, and the evenings are warm. So please, visit us in summer.\"*\n> **Câu nào là ý chính?** *(a) It rains in winter. (b) Summer is a good time to visit Seattle. (c) People eat outside.*\n> **Đáp án:** câu thứ hai. Hai câu kia đúng nhưng chỉ là chi tiết. Từ *But* và *So* báo rằng ý chính sắp đến.\n\n**Nối âm:** khi một từ kết thúc bằng phụ âm và từ sau bắt đầu bằng nguyên âm, hai âm dính vào nhau: *it's‿in‿August, eat‿outside, a lot‿of‿ice*. Bạn không nghe thấy khoảng trống giữa các từ, đó là chuyện bình thường.\n\n## 2. Tả một bức ảnh\n\nĐi từ lớn đến nhỏ, năm câu:\n\n1. **Toàn cảnh:** *This is a photo of a beach. / This photo shows a busy street.*\n2. **Ai và đang làm gì:** *Two women are walking near the water.*\n3. **Vị trí:** *On the left, there's a small boat. In the background, I can see some mountains.*\n4. **Thời tiết, trang phục:** *It's cloudy. They're wearing jackets.*\n5. **Cảm nhận:** *I think they're friends. They look happy.*\n\nĐó cũng là lời đáp cho câu hỏi đầu bài: nhìn **người và hành động** trước, vì trong phần này câu đúng thường tả đúng việc đang diễn ra. Các câu sai hay dùng một từ **có trong ảnh** nhưng ghép với hành động sai: trong ảnh có xe đạp, câu sai nói *He's repairing the bicycle* trong khi người đó đang đạp xe.\n\n## 3. Đại từ để không lặp từ\n\n| Chủ ngữ | I | you | he | she | it | we | they |\n| :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: |\n| **Tân ngữ** | me | you | him | her | it | us | them |\n\nĐại từ chủ ngữ đứng **trước** động từ, đại từ tân ngữ đứng **sau** động từ hoặc giới từ: *I love* **her***. Come with* **us***. This is for* **them**.\n\n> [!EXAMPLE] Ví dụ 2: Email về một chuyến đi\n> **Bản nháp lặp từ:** *I'm in Da Lat with Minh and Thu. Minh and Thu are great. Minh is taking photos. The photos are beautiful. I'll send you the photos.*\n> **Bản sửa:**\n> *Hi Emma,*\n> *Greetings from Da Lat! I'm here with my friends Minh and Thu.* **They***'re great fun. We're staying in a small house near a lake. It's cool and a little foggy in the morning, but the afternoons are sunny.*\n> *Right now I'm sitting in the garden. Minh is taking photos of the flowers, and Thu is helping* **him***. The photos are beautiful, so here are two of* **them** *for you.*\n> *What are you doing this week? Write to* **me** *soon!*\n> *Take care,*\n> *Linh*\n> **Đếm từ:** phần thân email khoảng 80 từ, đúng yêu cầu. Để ý thì: hiện tại đơn cho sự thật (*It's cool in the morning*), tiếp diễn cho việc đang xảy ra (*I'm sitting*).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Thiếu be trong tiếp diễn:** *They playing soccer* sai, phải là *They***'re** *playing soccer*.\n> **Sai giới từ thời gian:** *in Monday, at the morning, on 7 o'clock* đều sai. Nhớ: at giờ, on ngày, in khoảng dài.\n> **Đọc nhầm giờ kém:** *a quarter to eight* là 7:45, không phải 8:15.\n> **Dùng đại từ chủ ngữ sau động từ:** *Help he* sai, phải là *Help* **him**.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Điền *in, on, at* hoặc để trống (–): *I have a meeting ...... Tuesday ...... 9 a.m. We go to the beach ...... summer. She calls me ...... every night.*\n2. Viết ở hiện tại tiếp diễn: *Look! It (snow). The children (run) outside. What (you / do)?*\n3. Chọn một bức ảnh của bạn, viết năm câu theo Mục 2, rồi đọc cho bạn cùng nhóm vẽ lại. Hình vẽ càng giống, bài tả càng tốt.\n\n*Đáp án: (1) on, at, in, –. (2) It's snowing. The children are running outside. What are you doing? (3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Prepositions of time](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2-grammar/prepositions-of-time-at-in-on).\n- [British Council LearnEnglish: Present continuous](https://learnenglish.britishcouncil.org/free-resources/grammar/english-grammar-reference/present-continuous).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i04_fc",
      "moduleId": "ena_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 4: Home and away (10 thẻ)",
      "summary": "Sinh hoạt hằng ngày, giờ giấc, thời tiết và hiện tại tiếp diễn.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ena_fc04_1",
            "front": "7:45",
            "back": "seven forty-five / a quarter to eight"
          },
          {
            "id": "ena_fc04_2",
            "front": "at, on hay in? … night, … Friday, … the morning, … May",
            "back": "at night, on Friday, in the morning, in May"
          },
          {
            "id": "ena_fc04_3",
            "front": "wake up và get up khác nhau thế nào?",
            "back": "wake up là thức giấc, get up là ra khỏi giường"
          },
          {
            "id": "ena_fc04_4",
            "front": "Hỏi thời tiết",
            "back": "What's the weather like?"
          },
          {
            "id": "ena_fc04_5",
            "front": "Công thức hiện tại tiếp diễn",
            "back": "am / is / are + verb-ing"
          },
          {
            "id": "ena_fc04_6",
            "front": "Từ nào báo hiệu hiện tại tiếp diễn?",
            "back": "now, right now, at the moment, Look!"
          },
          {
            "id": "ena_fc04_7",
            "front": "Đại từ tân ngữ của: I, he, she, we, they",
            "back": "me, him, her, us, them"
          },
          {
            "id": "ena_fc04_8",
            "front": "Bốn từ nối trình tự",
            "back": "First, Then, After that, Finally"
          },
          {
            "id": "ena_fc04_9",
            "front": "Mở đầu khi tả ảnh",
            "back": "This is a photo of … / This photo shows …"
          },
          {
            "id": "ena_fc04_10",
            "front": "Sắp xếp từ lạnh đến nóng: warm, freezing, hot, cool",
            "back": "freezing, cool, warm, hot"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i04_quiz",
      "moduleId": "ena_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 4: Home and away (10 câu • 12 phút)",
      "summary": "Kiểm tra giờ, giới từ thời gian, thời tiết, hiện tại tiếp diễn và tả ảnh.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "ena_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: My birthday is ...... August.",
            "options": [
              {
                "id": "a",
                "text": "in"
              },
              {
                "id": "b",
                "text": "on"
              },
              {
                "id": "c",
                "text": "at"
              },
              {
                "id": "d",
                "text": "to"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tháng là khoảng dài nên dùng in. Nếu có ngày cụ thể thì dùng on: on August 5.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "ena_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "\"Twenty to nine\" là mấy giờ?",
            "options": [
              {
                "id": "a",
                "text": "9:20"
              },
              {
                "id": "b",
                "text": "8:40"
              },
              {
                "id": "c",
                "text": "8:20"
              },
              {
                "id": "d",
                "text": "9:40"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "To nghĩa là còn thiếu: 9 giờ kém 20 phút là 8:40.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "ena_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "Listen! The baby cries now."
              },
              {
                "id": "b",
                "text": "Listen! The baby crying."
              },
              {
                "id": "c",
                "text": "Listen! The baby is crying."
              },
              {
                "id": "d",
                "text": "Listen! The baby is cry."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Listen! báo hiệu việc đang diễn ra, cần đủ be và -ing.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "ena_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: What's the weather like? B: ......",
            "options": [
              {
                "id": "a",
                "text": "I like the weather."
              },
              {
                "id": "b",
                "text": "The weather is rain."
              },
              {
                "id": "c",
                "text": "I'm cold, thanks."
              },
              {
                "id": "d",
                "text": "It's cold and windy."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Câu hỏi cần tính từ tả thời tiết với chủ ngữ It. \"The weather is rain\" sai vì rain là danh từ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "ena_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Trong ảnh, một người đàn ông đang đọc báo trên ghế công viên. Câu nào tả đúng?",
            "options": [
              {
                "id": "a",
                "text": "He's buying a newspaper."
              },
              {
                "id": "b",
                "text": "He's sitting in a park."
              },
              {
                "id": "c",
                "text": "He's walking in the park."
              },
              {
                "id": "d",
                "text": "He's painting a bench."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Các câu sai dùng từ có trong ảnh (newspaper, park, bench) nhưng ghép với hành động sai.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "ena_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Thay phần trong ngoặc bằng đại từ: \"I'm helping (my grandparents).\"",
            "options": [
              {
                "id": "a",
                "text": "I'm helping them."
              },
              {
                "id": "b",
                "text": "I'm helping they."
              },
              {
                "id": "c",
                "text": "I'm helping their."
              },
              {
                "id": "d",
                "text": "I'm helping him."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sau động từ dùng đại từ tân ngữ. Grandparents là số nhiều nên dùng them.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "ena_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Lan rời nhà lúc 7:20 và đến lớp lúc 8:05. Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "The trip takes 25 minutes."
              },
              {
                "id": "b",
                "text": "Lan gets to class at five to eight."
              },
              {
                "id": "c",
                "text": "Lan leaves home at twenty to seven."
              },
              {
                "id": "d",
                "text": "Lan gets to class at five past eight."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "8:05 là five past eight. Quãng đường mất 45 phút, và 7:20 là twenty past seven.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "ena_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Our hotel is near the beach, but we're not swimming this week. It's very windy and the sea is dangerous. We're visiting museums and eating a lot of seafood. We love it!\" Ý chính là gì?",
            "options": [
              {
                "id": "a",
                "text": "The hotel is too expensive."
              },
              {
                "id": "b",
                "text": "They want to go home."
              },
              {
                "id": "c",
                "text": "They're enjoying the trip without swimming."
              },
              {
                "id": "d",
                "text": "They're swimming every day."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Họ không bơi được vì gió, nhưng vẫn thích chuyến đi: We love it!",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "ena_q04_9",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I usually go to bed ...... midnight.",
            "options": [
              {
                "id": "a",
                "text": "at"
              },
              {
                "id": "b",
                "text": "in"
              },
              {
                "id": "c",
                "text": "on"
              },
              {
                "id": "d",
                "text": "from"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Midnight là một thời điểm nên dùng at.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 4"
          },
          {
            "id": "ena_q04_10",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: See you ...... Monday morning. We have an exam ...... 8:30.",
            "options": [
              {
                "id": "a",
                "text": "in / at"
              },
              {
                "id": "b",
                "text": "on / at"
              },
              {
                "id": "c",
                "text": "on / in"
              },
              {
                "id": "d",
                "text": "at / on"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Monday morning có tên ngày nên dùng on, 8:30 là giờ nên dùng at.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 4"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i05_tense",
      "moduleId": "ena_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: \"I wear\" hay \"I'm wearing\"? Chọn thì nào khi nói về quần áo?",
      "summary": "Quần áo, số thứ tự, ngày tháng và hai thì hiện tại đặt cạnh nhau.",
      "externalUrl": "https://www.youtube.com/watch?v=GV9IFkjsQkE",
      "contentText": "> Câu hỏi của bài: **\"I usually wear a uniform, but today I'm wearing jeans.\" Vì sao cùng một câu mà có hai thì?**\n\nHọc xong bài này, bạn gọi tên quần áo, đọc đúng ngày tháng và chọn đúng giữa hiện tại đơn và hiện tại tiếp diễn *(CLO1, CLO2)*.\n\n*Dùng cùng giáo trình, bài 5A, trang 40 và 41.*\n\n## 1. Quần áo và phụ kiện\n\n| Nhóm | Từ vựng |\n| :--- | :--- |\n| Phần trên | T-shirt, shirt, blouse, sweater, jacket, coat, suit |\n| Phần dưới | pants (UK: trousers), jeans, shorts, skirt |\n| Cả người | dress, uniform, raincoat, ao dai |\n| Chân | shoes, sneakers (UK: trainers), boots, sandals, socks |\n| Phụ kiện | hat, cap, scarf, tie, belt, gloves, glasses |\n\n**Từ luôn ở số nhiều:** *pants, jeans, shorts, glasses*. Nói *My jeans* **are** *new*. Muốn đếm, dùng *a pair of*: *two pairs of jeans*. Từ *clothes* cũng luôn ở số nhiều và đọc gần như *close*.\n\n**Thứ tự tính từ** khi tả quần áo: ý kiến, kích cỡ, màu, chất liệu. *a* **nice long black cotton** *dress*. Ở trình độ này, hai tính từ là đủ.\n\n## 2. Hai thì hiện tại đặt cạnh nhau\n\n| | Hiện tại đơn | Hiện tại tiếp diễn |\n| :--- | :--- | :--- |\n| Dùng khi | thói quen, sự thật | lúc này, tạm thời |\n| Từ báo hiệu | always, usually, every day, on Mondays | now, today, at the moment, this week |\n| Khẳng định | She **works** in a bank. | She**'s working** from home today. |\n| Câu hỏi | What **do** you **do**? (nghề gì) | What **are** you **doing**? (đang làm gì) |\n\nĐó là lời đáp cho câu hỏi đầu bài: *usually* nói về thói quen nên dùng *wear*, còn *today* nói về ngày hôm nay khác thường nên dùng *am wearing*.\n\n**Động từ hầu như không dùng ở tiếp diễn:** *like, love, hate, want, need, know, understand, have (sở hữu)*. Nói *I* **want** *a new jacket now*, không nói *I'm wanting*.\n\n> [!EXAMPLE] Ví dụ 1: Ai là ai trong bữa tiệc?\n> **Ben:** I don't know anyone here. Who's that man in the white shirt?\n> **Hoa:** That's Mr. Long. He **teaches** math at our school. He usually **wears** a tie, but tonight he**'s wearing** a funny hat!\n> **Ben:** And the woman near the window?\n> **Hoa:** The one with glasses? That's my sister Mai. She **lives** in Hue, but she**'s staying** with me this week.\n> **Ben:** What's she doing?\n> **Hoa:** She**'s looking** for her phone. She always **loses** it.\n> **Giải thích hai câu cuối:** *She's looking for her phone* là việc đang diễn ra; *She always loses it* là thói quen.\n> **Cách tả người trong đám đông:** *the man* **in** *the white shirt, the woman* **with** *glasses*. In đi với quần áo, with đi với kính, tóc hoặc đồ mang theo.\n\n## 3. Số thứ tự và ngày tháng\n\nNgày trong tiếng Anh đọc bằng **số thứ tự**. Ba số đầu là đặc biệt, còn lại thêm *-th*.\n\n- 1st **first**, 2nd **second**, 3rd **third**, 4th fourth, 5th **fifth**, 8th **eighth**, 9th **ninth**, 12th **twelfth**\n- 20th **twentieth**, 21st **twenty-first**, 22nd **twenty-second**, 30th **thirtieth**, 31st **thirty-first**\n- **Viết** *March 8* hoặc *March 8th*, **đọc** *March eighth*. Người Anh viết *8 March*, đọc *the eighth of March*.\n- **Cẩn thận với ngày viết bằng số:** 03/04 là March 4 ở Mỹ nhưng là 3 April ở Anh và Việt Nam. Trong email quốc tế, hãy viết tên tháng bằng chữ.\n- **Năm:** 1999 đọc *nineteen ninety-nine*, 2026 đọc *twenty twenty-six*.\n\n**Bài tập nhanh:** đọc to ngày sinh của năm bạn cùng lớp: *My birthday is on May fifteenth.* Đừng quên *on*.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i05_can",
      "moduleId": "ena_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Nói mình làm được gì và đọc ra đâu là ý kiến như thế nào?",
      "summary": "can và can't, sở thích, phân biệt sự thật với ý kiến khi đọc.",
      "externalUrl": "https://www.youtube.com/watch?v=1vUTq-Pd4Vs",
      "contentText": "> Câu hỏi của bài: **người nước ngoài hay hỏi lại \"Can or can't?\". Vì sao hai từ trái nghĩa này lại dễ nghe nhầm đến vậy?**\n\nHọc xong bài này, bạn nói được khả năng ở ba mức, phát âm rõ can và can't, và tách được sự thật khỏi ý kiến *(CLO1, CLO2, CLO4)*.\n\n*Dùng cùng giáo trình, bài 5B và 5C, trang 42 đến 45.*\n\n## 1. can và can't\n\nCông thức đơn giản nhất từ đầu khóa: **can + động từ gốc**, giống nhau cho mọi chủ ngữ.\n\n| Loại câu | Ví dụ | Đừng viết |\n| :--- | :--- | :--- |\n| Khẳng định | She **can swim**. | She cans swim. / She can swims. |\n| Phủ định | He **can't drive**. | He doesn't can drive. |\n| Câu hỏi | **Can** you **cook**? | Do you can cook? |\n| Trả lời ngắn | Yes, I **can**. / No, I **can't**. | Yes, I cook. |\n\n**Nói rõ mức độ:** *I can play the guitar* **very well** / **pretty well** / **a little***. I can't sing* **at all**. Trong buổi phỏng vấn, *I can speak English* chưa nói gì nhiều, còn *I can talk to customers in English, but I can't write long reports yet* thì cụ thể và thật.\n\n**can còn có hai nghĩa khác:** xin phép (*Can I open the window?*) và đề nghị giúp (*Can I help you?*). Bạn sẽ dùng cả hai trong Bài 5.3.\n\n## 2. Nghe ra can và can't\n\nTrong câu khẳng định, *can* rất nhẹ và ngắn, gần như *kn*: *I kn* **SWIM**. Trọng âm rơi vào động từ. Trong câu phủ định, *can't* được đọc **mạnh và rõ**: *I* **CAN'T SWIM**. Âm /t/ ở cuối thường gần như biến mất, nên người nghe dựa vào **độ mạnh** của từ chứ không dựa vào chữ t.\n\nĐó là lời đáp cho câu hỏi đầu bài. Nếu người nghe vẫn chưa rõ, hãy nói cả câu theo cách khác: *I don't know how to swim*.\n\n## 3. Sở thích và thời gian rảnh\n\n- **play + môn thể thao hoặc nhạc cụ:** *play soccer, play chess, play* **the** *guitar*\n- **go + động từ-ing:** *go swimming, go shopping, go camping*\n- **do + hoạt động:** *do yoga, do karate, do puzzles*\n- **động từ riêng:** *draw, dance, take photos, make clothes, write a blog*\n\n## 4. Đọc: sự thật hay ý kiến?\n\n**Sự thật (fact)** kiểm tra được: *Students at this school wear a blue uniform.* **Ý kiến (opinion)** là điều một người nghĩ: *Blue uniforms are boring.* Ba dấu hiệu của ý kiến:\n\n1. Cụm mở đầu: *I think, I feel, in my opinion, for me*.\n2. Tính từ khen chê: *beautiful, ugly, comfortable, boring, the best*.\n3. Từ khuyên bảo: *should, shouldn't, have to*.\n\n> [!EXAMPLE] Ví dụ 1: Hai ý kiến về đồng phục\n> **Khanh, 20:** *\"At my hotel we all wear a green jacket.* **I think** *it's great. Guests can see who works here, and I don't spend time choosing clothes in the morning. The jacket is* **comfortable***, too.\"*\n> **Olivia, 24:** *\"My office has no uniform, but we can't wear shorts.* **In my opinion***, clothes don't make you a better worker. People* **should** *choose their own style.\"*\n> **Sự thật:** áo khoác xanh lá, khách nhìn ra nhân viên, văn phòng của Olivia không có đồng phục và không cho mặc quần đùi.\n> **Ý kiến:** *it's great, comfortable, clothes don't make you a better worker, people should choose*.\n> **Câu hỏi kiểu đề thi:** *What can't Olivia wear at work?* **Đáp án:** *Shorts.*\n\n> [!TIP] Góc nhìn Việt Nam\n> Quần áo là một ngành lớn của Việt Nam, nên từ vựng của bài này có ích cho cả công việc. Trong 11 tháng đầu năm 2026, xuất khẩu dệt may đạt **36,9 tỷ USD**, tăng 2,6% so với cùng kỳ; Mỹ là thị trường lớn nhất với 16,76 tỷ USD, sau đó là Nhật Bản với 3,97 tỷ USD. Hãy thử tách sự thật và ý kiến: *Vietnam exports a lot of clothes to the United States. I think Vietnamese clothes are beautiful.*\n> Nguồn: [Báo Văn hóa, tháng 12/2026](https://baovanhoa.vn/xuat-khau-det-may-viet-nam-dat-gan-37-ti-usd-sau-11-thang.html)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i05_skill",
      "moduleId": "ena_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Mua quần áo và hỏi cỡ, màu, giá bằng tiếng Anh ra sao?",
      "summary": "Hội thoại trong cửa hàng, đề nghị giúp đỡ, this, that, these, those và one, ones.",
      "externalUrl": "https://www.youtube.com/watch?v=2mnL9jPVzsk",
      "contentText": "> Câu hỏi của bài: **nhân viên hỏi \"Can I help you?\". Nếu chỉ muốn xem, bạn trả lời thế nào để không thô?**\n\nHọc xong bài này, bạn mua được một món quần áo từ lúc vào cửa hàng đến lúc trả tiền, và đóng được vai người bán *(CLO2, CLO3, CLO4, CLO8)*.\n\n*Dùng cùng giáo trình, bài 5D, trang 46 và 47.*\n\n## 1. Bốn bước trong cửa hàng\n\n| Bước | Người bán | Khách |\n| :--- | :--- | :--- |\n| 1. Chào | Hi! Can I help you? / Do you need any help? | Yes, please. I'm looking for a jacket. / No, thanks. I'm just looking. |\n| 2. Hỏi chi tiết | What size are you? / What color would you like? | I'm a medium. / Do you have this in blue? |\n| 3. Thử | The fitting rooms are over there. / How does it fit? | Can I try it on? / It's too small. / It fits well. |\n| 4. Trả tiền | That's 45 dollars, please. Cash or card? | How much is it? / I'll take it. / Card, please. |\n\nĐó là lời đáp cho câu hỏi đầu bài: *No, thanks. I'm just looking.* Kèm một nụ cười là đủ lịch sự.\n\n**try on** là cụm động từ. Với *it* và *them*, phải đặt vào giữa: *Can I try* **it on***? Can I try* **them on**? Với danh từ, đặt đâu cũng được: *try on the shoes / try the shoes on*.\n\n## 2. Chỉ đồ vật\n\n| | Gần | Xa |\n| :--- | :--- | :--- |\n| Một món | **this** shirt | **that** shirt |\n| Nhiều món | **these** shoes | **those** shoes |\n\n**one và ones** thay cho danh từ đã nhắc, để khỏi lặp: *I like this shirt, but I prefer the blue* **one***. These shoes are nice, but the black* **ones** *are cheaper.*\n\n**Hỏi giá:** *How much* **is** *this belt? How much* **are** *these jeans?* Động từ be theo món hàng.\n\n> [!EXAMPLE] Ví dụ 1: Mua một chiếc áo khoác\n> **Clerk:** Good afternoon. Can I help you?\n> **Nam:** Yes, please. I'm looking for a warm jacket. I'm going to Sa Pa next week.\n> **Clerk:** Sure. How about this one? It's 60 dollars.\n> **Nam:** It's nice, but I don't like red. Do you have it in black?\n> **Clerk:** Let me check. What size are you?\n> **Nam:** I'm a large.\n> **Clerk:** Here you are. The fitting rooms are next to the stairs.\n> **(two minutes later)**\n> **Clerk:** How does it fit?\n> **Nam:** It's a little too big. Can I try on a medium?\n> **Clerk:** Of course. … Is that one better?\n> **Nam:** Yes, it's perfect. And how much are those gloves?\n> **Clerk:** They're 15 dollars, but today there's 20% off all gloves.\n> **Nam:** Great. I'll take the jacket and one pair of gloves.\n> **Tính tiền:** găng tay 15 − 15 × 20% = 12; tổng 60 + 12 = **72 dollars**.\n\n## 3. Đề nghị giúp đỡ\n\n| Đề nghị | Nhận | Từ chối |\n| :--- | :--- | :--- |\n| **Can I** help you? | Yes, please. That's very kind. | No, thanks. I'm fine. |\n| **Would you like** some help? | Yes, please. | I'm OK, thank you. |\n| **I'll** carry that for you. | Oh, thanks a lot! | It's OK. I've got it. |\n| **Let me** show you. | Great, thank you. | Don't worry, I can do it. |\n\nKhi ai đó cảm ơn, đáp *You're welcome*, *No problem* hoặc *Sure*. Chú ý *I'll* trong lời đề nghị tại chỗ, không dùng hiện tại đơn: không nói *I carry that for you*.\n\n> [!EXAMPLE] Ví dụ 2: Người bán giỏi nói khác gì?\n> **Tình huống:** khách hỏi cỡ 38 nhưng cửa hàng hết hàng.\n> **Chưa ổn:** *No. Don't have.*\n> **Tốt hơn:** *I'm sorry, we don't have a 38 in this color.* **Would you like to** *try the brown ones?* **I can** *also order the black ones for you. They usually arrive in two days.*\n> **Ba phần:** xin lỗi và nói rõ phần nào thiếu; đưa lựa chọn có sẵn; đề nghị cách giải quyết kèm thời gian.\n> Đây cũng là cách nói dùng được trong dự án của nhóm khi giới thiệu sản phẩm với khách.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Dùng tiếp diễn cho động từ chỉ trạng thái:** *I'm liking this shirt* sai, phải là *I* **like** *this shirt*.\n> **Thêm to hoặc s sau can:** *She can to swim, she can swims* đều sai.\n> **Lẫn this với these:** *this shoes* sai, phải là **these** *shoes*.\n> **Đọc ngày bằng số đếm:** *May five* sai, phải là *May* **fifth**.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chia động từ ở hiện tại đơn hoặc tiếp diễn: *She usually (wear) black, but today she (wear) yellow. I (not understand) this word. Look! He (try) on your hat.*\n2. Viết cách đọc: *June 3, October 12, December 31, 2027*\n3. Theo cặp, đóng vai mua hai món trong một cửa hàng có giảm giá. Người mua phải hỏi cỡ, màu, giá và thử đồ. Quay video một phút, xem lại và ghi hai điểm cần sửa.\n\n*Đáp án: (1) wears, is wearing, don't understand, is trying. (2) June third, October twelfth, December thirty-first, twenty twenty-seven. (3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Present simple](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/present-simple).\n- [British Council LearnEnglish: Adjectives ending in '-ed' and '-ing'](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/adjectives-ending-ed-ing).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i05_fc",
      "moduleId": "ena_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 5: What are you wearing? (10 thẻ)",
      "summary": "Quần áo, hai thì hiện tại, can và mua sắm.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ena_fc05_1",
            "front": "Từ báo hiệu hiện tại đơn và tiếp diễn",
            "back": "usually, every day / now, today, at the moment"
          },
          {
            "id": "ena_fc05_2",
            "front": "Kể năm động từ không dùng ở tiếp diễn",
            "back": "like, want, need, know, understand"
          },
          {
            "id": "ena_fc05_3",
            "front": "Đọc ngày: March 3, August 20",
            "back": "March third, August twentieth"
          },
          {
            "id": "ena_fc05_4",
            "front": "Sau can dùng dạng nào của động từ?",
            "back": "Động từ gốc, không to, không s"
          },
          {
            "id": "ena_fc05_5",
            "front": "Làm sao nghe ra can't?",
            "back": "can't được đọc mạnh và rõ, can thì nhẹ và ngắn"
          },
          {
            "id": "ena_fc05_6",
            "front": "Fact và opinion khác nhau thế nào?",
            "back": "Fact kiểm tra được, opinion là điều một người nghĩ"
          },
          {
            "id": "ena_fc05_7",
            "front": "Xin thử đồ (một chiếc áo / một đôi giày)",
            "back": "Can I try it on? / Can I try them on?"
          },
          {
            "id": "ena_fc05_8",
            "front": "Chỉ muốn xem hàng, trả lời người bán",
            "back": "No, thanks. I'm just looking."
          },
          {
            "id": "ena_fc05_9",
            "front": "this, that, these, those",
            "back": "gần một, xa một, gần nhiều, xa nhiều"
          },
          {
            "id": "ena_fc05_10",
            "front": "play, go hay do? … yoga, … swimming, … chess",
            "back": "do yoga, go swimming, play chess"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i05_quiz",
      "moduleId": "ena_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 5: What are you wearing? (10 câu • 12 phút)",
      "summary": "Kiểm tra quần áo, hai thì hiện tại, can, ngày tháng, ý kiến và mua sắm.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "ena_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Từ nào luôn ở số nhiều?",
            "options": [
              {
                "id": "a",
                "text": "skirt"
              },
              {
                "id": "b",
                "text": "jacket"
              },
              {
                "id": "c",
                "text": "jeans"
              },
              {
                "id": "d",
                "text": "belt"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Jeans có hai ống nên luôn ở số nhiều: My jeans are new.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "ena_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "\"June 22\" đọc thế nào?",
            "options": [
              {
                "id": "a",
                "text": "June twenty-second"
              },
              {
                "id": "b",
                "text": "June twenty-two"
              },
              {
                "id": "c",
                "text": "June twentieth-two"
              },
              {
                "id": "d",
                "text": "June twenty-twoth"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ngày đọc bằng số thứ tự, và chỉ phần cuối đổi: twenty-second.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "ena_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: My brother usually ...... to work, but today he ...... the bus.",
            "options": [
              {
                "id": "a",
                "text": "is driving / takes"
              },
              {
                "id": "b",
                "text": "drives / is taking"
              },
              {
                "id": "c",
                "text": "drives / takes"
              },
              {
                "id": "d",
                "text": "drive / is taking"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Usually là thói quen nên dùng drives, today là tạm thời nên dùng is taking.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "ena_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "Does she can dance?"
              },
              {
                "id": "b",
                "text": "She can dances."
              },
              {
                "id": "c",
                "text": "She doesn't can dance."
              },
              {
                "id": "d",
                "text": "She can dance very well."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Sau can là động từ gốc, và can không cần trợ động từ do hoặc does.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "ena_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là ý kiến?",
            "options": [
              {
                "id": "a",
                "text": "The store opens at 9 a.m."
              },
              {
                "id": "b",
                "text": "This jacket costs 40 dollars."
              },
              {
                "id": "c",
                "text": "The shirt is made of cotton."
              },
              {
                "id": "d",
                "text": "These boots are really ugly."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Ugly là lời đánh giá, mỗi người có thể nghĩ khác. Ba câu kia kiểm tra được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "ena_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: Clerk: Can I help you? Customer: ......",
            "options": [
              {
                "id": "a",
                "text": "Yes, you can."
              },
              {
                "id": "b",
                "text": "I'm fine, and you?"
              },
              {
                "id": "c",
                "text": "No, thanks. I'm just looking."
              },
              {
                "id": "d",
                "text": "Yes, I look."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đây là câu quen thuộc khi chỉ muốn xem. \"Yes, you can\" đúng ngữ pháp nhưng nghe lạ trong tình huống này.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "ena_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Bạn thích đôi giày và muốn thử. Bạn nói gì?",
            "options": [
              {
                "id": "a",
                "text": "Can I try them on?"
              },
              {
                "id": "b",
                "text": "Can I try on it?"
              },
              {
                "id": "c",
                "text": "Can I try it on?"
              },
              {
                "id": "d",
                "text": "Can I try on them?"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Shoes là số nhiều nên dùng them, và đại từ phải đứng giữa try và on.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "ena_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Áo giá 30 dollars, hôm nay giảm 10%. Người bán nói câu nào?",
            "options": [
              {
                "id": "a",
                "text": "That's 20 dollars, please."
              },
              {
                "id": "b",
                "text": "That's 27 dollars, please."
              },
              {
                "id": "c",
                "text": "That's 33 dollars, please."
              },
              {
                "id": "d",
                "text": "That's 29 dollars, please."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giảm 10% của 30 là 3, nên còn 27 dollars.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "ena_q05_9",
            "type": "SINGLE_CHOICE",
            "content": "Khách nước ngoài đang xách ba túi nặng. Lời đề nghị nào phù hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "You carry too many bags."
              },
              {
                "id": "b",
                "text": "Give me the bags."
              },
              {
                "id": "c",
                "text": "Can I help you with those bags?"
              },
              {
                "id": "d",
                "text": "Do you like heavy bags?"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Can I help you with… là lời đề nghị lịch sự và để người kia quyết định.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 5"
          },
          {
            "id": "ena_q05_10",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: I like this T-shirt, but I don't like ...... pants over there.",
            "options": [
              {
                "id": "a",
                "text": "this"
              },
              {
                "id": "b",
                "text": "that"
              },
              {
                "id": "c",
                "text": "these"
              },
              {
                "id": "d",
                "text": "those"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Pants là số nhiều và over there là ở xa, nên dùng those.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 5"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i05_prototype",
      "moduleId": "ena_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, nhóm: Bản mẫu sản phẩm và bảng theo dõi",
      "summary": "Tuần 2 đến 5: chọn ý tưởng, hỏi người dùng, chia việc và làm bản mẫu để chuẩn bị thuyết trình.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để gợi ý tên, hình minh họa và đặt câu hỏi thử. Ý tưởng, câu trả lời của khách và phần nói phải do nhóm làm. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 6 người, tuần 2 đến tuần 5. Chuẩn bị **bản mẫu và bảng theo dõi** cho sản phẩm sẽ thuyết trình ở tuần 7 *(CLO3, CLO5, CLO7, CLO8)*:\n\n1. **Ba ý tưởng** (tuần 2): mỗi ý tưởng một câu tiếng Anh theo mẫu *It's a … for people who …*.\n2. **Hỏi ba người** (tuần 3): ba câu hỏi tiếng Anh đơn giản về thói quen của họ, ghi câu trả lời. Chọn một ý tưởng và viết lý do chọn bằng hai câu.\n3. **Bảng theo dõi** (tuần 3 đến 5): việc, người làm, hạn, tình trạng (*done, in progress, not started*).\n4. **Bản mẫu** (tuần 5): hình vẽ, mô hình hoặc trang quảng cáo, có tên, giá, ba đặc điểm và nhãn bằng tiếng Anh.\n5. **Góp ý:** nhận nhận xét của một nhóm khác và viết ba điều sẽ sửa.\n6. **Nối với nghề:** ba câu tiếng Anh về việc sản phẩm này liên quan thế nào đến ngành bạn đang học.\n\n**Trước khi nộp, hãy tự kiểm tra:** ai cũng có việc trong bảng chưa, chữ tiếng Anh trên bản mẫu đã đúng chính tả chưa, hình lấy từ nơi khác đã ghi nguồn chưa.\n\n**Cách nộp:** một thành viên nộp thay cả nhóm, dán đường dẫn đến thư mục hoặc trang chiếu (cho phép xem), kèm danh sách thành viên và việc của từng người.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Ý tưởng và lý do chọn",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Giải quyết một vấn đề quen thuộc, lý do dựa trên câu trả lời của ba người."
          },
          {
            "criterion": "Tiếng Anh trên bản mẫu",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Tên, giá, đặc điểm viết đúng, dễ hiểu, từ phù hợp tình huống."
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
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i06_there",
      "moduleId": "ena_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Tả nhà mình bằng there is và there are như thế nào?",
      "summary": "Phòng, đồ đạc, there is, there are, some, any và giới từ chỉ vị trí.",
      "externalUrl": "https://www.youtube.com/watch?v=gslElS650iA",
      "contentText": "> Câu hỏi của bài: **người Việt hay nói \"In my room has a bed\". Người nói tiếng Anh nghe câu này thấy thiếu gì?**\n\nHọc xong bài này, bạn tả được một căn phòng, nói đúng vị trí đồ đạc và dùng đúng some, any *(CLO1, CLO2)*.\n\n*Dùng cùng giáo trình, bài 6A, trang 48 và 49.*\n\n## 1. Phòng và đồ đạc\n\n| Phòng | Đồ đạc |\n| :--- | :--- |\n| living room | sofa (couch), armchair, coffee table, TV, bookcase, rug |\n| kitchen | table, chairs, stove, refrigerator (fridge), sink, cabinet |\n| bedroom | bed, pillow, closet (UK: wardrobe), desk, lamp, curtains |\n| bathroom | shower, bathtub, toilet, mirror, sink |\n| khác | balcony, stairs, hall, yard (UK: garden), garage, roof |\n\n**Các loại nhà:** *a house* có đất riêng, *an apartment (UK: a flat)* nằm trong tòa nhà. *I live* **on** *the third floor.* Ở Mỹ, *first floor* là tầng trệt; ở Anh, tầng trệt là *ground floor*. Khi hẹn khách quốc tế, hãy hỏi lại cho chắc.\n\n## 2. There is, there are\n\nTiếng Anh giới thiệu vật tồn tại ở một nơi bằng **there + be**. Đó là lời đáp cho câu hỏi đầu bài: câu \"In my room has a bed\" thiếu **chủ ngữ**. Có hai cách sửa: **There is** *a bed in my room* hoặc *My room* **has** *a bed*.\n\n| | Số ít | Số nhiều |\n| :--- | :--- | :--- |\n| Khẳng định | **There's a** lamp on the desk. | **There are two / some** chairs. |\n| Phủ định | **There isn't a** window. | **There aren't any** pictures. |\n| Câu hỏi | **Is there a** balcony? | **Are there any** plants? |\n| Trả lời | Yes, there is. / No, there isn't. | Yes, there are. / No, there aren't. |\n\n- **some** dùng trong câu khẳng định, **any** dùng trong câu phủ định và câu hỏi.\n- **Danh từ không đếm được** (*furniture, water, light, space*) đi với *there is*: *There's some milk in the fridge. There isn't any space.*\n- **Khi liệt kê**, be theo món đầu tiên: *There's* **a desk** *and two chairs.*\n- **Lần đầu dùng there is, lần sau dùng it hoặc they:** *There's a sofa.* **It***'s old but comfortable.*\n\n## 3. Giới từ chỉ vị trí\n\n| Giới từ | Ví dụ |\n| :--- | :--- |\n| in | The clothes are **in** the closet. |\n| on | The phone is **on** the bed. |\n| under | The shoes are **under** the chair. |\n| next to | The lamp is **next to** the sofa. |\n| between | The table is **between** the bed and the window. |\n| in front of | The rug is **in front of** the TV. |\n| behind | The cat is **behind** the curtains. |\n| above | The picture is **above** the desk. |\n\n**In front of** không phải *opposite*. *The bus stop is in front of the bank* là trạm ngay trước cửa ngân hàng; *opposite (across from) the bank* là bên kia đường.\n\n> [!EXAMPLE] Ví dụ 1: Phòng trọ 15 mét vuông\n> *My room is small, only 15 square meters, but I like it.* **There's a** *bed* **next to** *the window and* **there's a** *small desk* **between** *the bed and the door.* **There are some** *shelves* **above** *the desk for my books.* **There isn't a** *kitchen, but* **there's a** *rice cooker* **on** *the fridge!* **There aren't any** *pictures* **on** *the walls. I have some plants, and they make the room feel fresh.*\n> **Đếm số món:** bed, desk, shelves, rice cooker, fridge, plants. Hai thứ không có: kitchen, pictures.\n> **Mẹo sắp ý:** đi theo một hướng, ví dụ từ cửa sổ đến cửa ra vào, để người nghe hình dung được.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo Điều tra dân số và nhà ở giữa kỳ 2024, diện tích nhà ở bình quân ở Việt Nam là **26,6 m² một người**, tăng 3,4 m² so với năm 2019; ở nhà chung cư là 21,1 m², và 89,7% hộ sở hữu ngôi nhà đang ở. Câu mẫu: *On average, there are 26.6 square meters for each person. How big is your home?*\n> Nguồn: [Cục Thống kê, tháng 1/2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2025/01/thong-cao-bao-chi-ket-qua-dieu-tra-dan-so-va-nha-o-giua-ky-nam-2024/)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i06_city",
      "moduleId": "ena_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Chỉ đường và tả thành phố bằng từ nào?",
      "summary": "Địa điểm trong thành phố, chỉ đường, tính từ và từ chỉ mức độ, nghe ý quan trọng.",
      "externalUrl": "https://www.youtube.com/watch?v=SHXPpsIJTb0",
      "contentText": "> Câu hỏi của bài: **một du khách hỏi bạn \"Excuse me, how do I get to the post office?\". Bạn chỉ cần bốn mẫu câu nào để giúp họ?**\n\nHọc xong bài này, bạn chỉ được đường đi trong khu mình ở, tả một nơi bằng tính từ kèm mức độ và ghi được ý quan trọng khi nghe *(CLO1, CLO2, CLO4, CLO8)*.\n\n*Dùng cùng giáo trình, bài 6B và 6C, trang 50 đến 53.*\n\n## 1. Địa điểm trong thành phố\n\n- **Đi lại:** *airport, train station, bus stop, bridge, gas station*\n- **Dịch vụ:** *bank, post office, hospital, pharmacy, police station*\n- **Mua sắm, ăn uống:** *market, supermarket, mall, bakery, restaurant*\n- **Vui chơi, văn hóa:** *museum, park, theater, library, stadium, skyscraper, square*\n\n## 2. Hỏi và chỉ đường\n\n| Hỏi | Chỉ | Báo đích |\n| :--- | :--- | :--- |\n| Excuse me, **is there a** bank near here? | **Go straight** for two blocks. | It's **on the left / on the right**. |\n| How do I **get to** the museum? | **Turn left** at the traffic light. | It's **next to** the bakery. |\n| Where's the bus stop? | **Take the** second street on the right. | It's **across from** the park. |\n| Is it far? | **Go past** the school. | It's about **five minutes on foot**. |\n\nĐó là lời đáp cho câu hỏi đầu bài. Bốn mẫu là *Go straight*, *Turn left / right*, *Go past…* và *It's next to…*. Câu chỉ đường bắt đầu thẳng bằng động từ, không có chủ ngữ. Trong tiếng Anh như vậy là bình thường, không phải ra lệnh thô.\n\n> [!EXAMPLE] Ví dụ 1: Giúp một du khách\n> **Tourist:** Excuse me, is there a pharmacy near here?\n> **Trang:** Yes, there is. Go straight and turn right at the traffic light. Go past the bank. The pharmacy is on the left, across from a big hotel.\n> **Tourist:** So, straight, right at the light, past the bank and it's on the right?\n> **Trang:** No, on the **left**.\n> **Tourist:** On the left. Got it. Is it far?\n> **Trang:** Not really. It's about five minutes on foot.\n> **Tourist:** Thank you so much!\n> **Trang:** You're welcome. Have a nice day!\n> **Điểm hay:** du khách **nhắc lại** lời chỉ đường, nhờ vậy một chỗ nghe nhầm được sửa ngay. Hãy làm như vậy mỗi khi nghe số, tên và hướng.\n\n## 3. Tính từ và từ chỉ mức độ\n\n| Cặp trái nghĩa | Cặp trái nghĩa |\n| :--- | :--- |\n| big / small | old / modern |\n| noisy / quiet | clean / dirty |\n| cheap / expensive | beautiful / ugly |\n| safe / dangerous | crowded / empty |\n| wide / narrow | light / dark |\n\n**Từ chỉ mức độ** đứng ngay trước tính từ: *not very → pretty / quite → very → really*. *The street is* **pretty** *narrow and* **very** *noisy.* **Too** nghĩa là quá mức và có ý chê: *It's* **too** *expensive* tức là tôi không mua nổi. Đừng khen ai bằng *too beautiful*.\n\n## 4. Nghe ý quan trọng\n\nÝ quan trọng khác chi tiết: đó là những điều nếu bỏ đi thì câu chuyện không còn đủ nghĩa. Khi nghe, hãy kẻ ba cột **What, Where, Why special** và chỉ ghi một hai từ mỗi cột.\n\n> [!EXAMPLE] Ví dụ 2: Ngôi nhà trong xe buýt\n> Một bạn đọc, cả nhóm ghi:\n> *\"Welcome to my home! Yes, it's an old city bus. It belongs to my uncle... no, to my parents. It's in a field near the river. Inside, there's a bed at the back and a tiny kitchen behind the driver's seat. There isn't a bathroom, so I use the one at their house. People ask me if it's too small. For me, it's perfect because I can move my home when I want a new view!\"*\n> **What:** old city bus\n> **Where:** field, near river\n> **Why special:** can move it\n> **Bẫy:** người nói đổi ý giữa câu (*It belongs to my uncle... no, to my parents*). Thông tin sau cùng mới đúng. Bài nghe rất hay dùng cách này.\n\n**Dạng rút gọn hay gặp khi nghe:** *there's, there isn't, there aren't, it's, they're, I'm, can't, don't*. Chúng đọc thành một âm tiết hoặc rất nhanh, nên hãy tập đọc to từng cặp *there is, there's*.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i06_skill",
      "moduleId": "ena_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Viết đoạn văn giới thiệu quê mình sao cho rõ ý?",
      "summary": "Câu chủ đề, câu bổ trợ, câu kết và các từ nối đơn giản.",
      "externalUrl": "https://www.youtube.com/watch?v=2R-9T9TgGnE",
      "contentText": "> Câu hỏi của bài: **hai bạn cùng viết 90 từ về quê mình. Vì sao một bài đọc xong nhớ ngay, còn bài kia đọc xong chẳng nhớ gì?**\n\nHọc xong bài này, bạn viết được một đoạn 80 đến 100 từ có câu chủ đề, ba ý bổ trợ và câu kết, rồi tự sửa theo bảng kiểm *(CLO1, CLO2, CLO4, CLO9)*.\n\n*Dùng cùng giáo trình, bài 6D, trang 54 và 55, và phần ôn tập trang 56, 57.*\n\n## 1. Câu chủ đề\n\nCâu chủ đề nói **đoạn này về cái gì** và **ý chính của bạn là gì**. Công thức: **nơi chốn + một điều nổi bật**.\n\n| Yếu | Tốt hơn |\n| :--- | :--- |\n| I will write about Ben Tre. | Ben Tre is a quiet place with coconut trees everywhere. |\n| My hometown is nice. | My hometown is small, but its morning market is famous. |\n| Hue has many things. | Hue is a good city for people who love history and food. |\n\nĐó là lời đáp cho câu hỏi đầu bài. Bài dễ nhớ có **một** ý chính và mọi câu sau đều phục vụ ý đó. Bài dễ quên kể mọi thứ, mỗi thứ một chút.\n\n## 2. Bộ khung năm phần\n\n1. **Câu chủ đề:** nơi chốn và điều nổi bật.\n2. **Ở đâu:** *It's in the south of Vietnam, about two hours from Ho Chi Minh City by bus.*\n3. **Có gì:** *There's… / There are…* kèm hai tính từ.\n4. **Làm được gì:** *You can visit… / People like…*\n5. **Câu kết:** cảm nhận hoặc lời mời: *Come in May, when the weather is perfect.*\n\n**Từ nối đủ dùng ở trình độ này:** *and* (thêm), *but* (trái ngược), *so* (kết quả), *because* (lý do), *also* (thêm ý), *for example* (ví dụ). Đừng mở đầu mọi câu bằng *And* hay *But*.\n\n> [!EXAMPLE] Ví dụ 1: Bài mẫu và cách mổ xẻ\n> **My hometown, Sa Dec, is a small city with thousands of flowers.** *It's in Dong Thap, about three hours from Ho Chi Minh City by car. There's a famous flower village near the river, and there are gardens on both sides of the road. The streets are quiet, but the market is really busy in the morning. Visitors can walk in the gardens, take photos and try noodle soup. I also like the old houses near the water because they're different from modern buildings.* **Come before Tet, when the whole village is full of color!**\n> **Mổ xẻ:** câu đầu nêu *flowers*, câu kết quay lại *full of color*. Ở giữa có vị trí, *there's* và *there are*, hai tính từ trái nhau, *can*, và *because*. Khoảng 95 từ.\n\n## 3. Tự sửa bài trong ba lượt\n\nĐọc một lần để tìm mọi lỗi thường sót. Hãy đọc ba lần, mỗi lần chỉ tìm một loại:\n\n1. **Động từ:** mỗi câu có đủ chủ ngữ và động từ chưa? *He, she, it* đã có -s chưa? *There is* hay *there are*?\n2. **Danh từ:** có *a, an, the* hoặc -s số nhiều chưa?\n3. **Hình thức:** chữ hoa đầu câu và tên riêng, dấu chấm cuối câu.\n\n> [!EXAMPLE] Ví dụ 2: Dùng AI để sửa bài mà vẫn học được\n> **Lệnh nên dùng:** *\"I'm an A2 learner. Do not rewrite my paragraph. List my three most important mistakes, explain each one in simple English and let me correct them.\"*\n> **Vì sao:** bảo AI \"viết lại cho hay\" thì bạn có một bài đẹp nhưng không phải của mình, và khi nói trước lớp bạn không giải thích được từ trong bài. Bảo nó chỉ lỗi thì bạn tự sửa và nhớ lâu.\n> **Kiểm tra lại:** AI đôi khi báo lỗi ở câu đúng. Hãy đối chiếu với giáo trình hoặc trang British Council trước khi sửa.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Dùng have thay cho there is:** *In my city has a river* sai, phải là **There is** *a river in my city*.\n> **Thêm s vào danh từ không đếm được:** *furnitures, informations* đều sai.\n> **Dùng any trong câu khẳng định:** *There are any parks* sai, phải là *There are* **some** *parks*.\n> **Lẫn too với very:** *Your house is too beautiful* nghe như lời chê.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Điền *there is, there are, some, any*: *...... a bakery on my street. Are there ...... chairs in the hall? ...... two parks near my house. I have ...... plants on the balcony.*\n2. Nhìn quanh phòng bạn, viết năm câu có năm giới từ khác nhau.\n3. Viết đoạn 80 đến 100 từ về quê bạn hoặc một nơi bạn yêu thích, theo khung năm phần, rồi tự sửa ba lượt.\n\n*Đáp án: (1) There is, any, There are, some. (2) và (3) Bài mở.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Using 'there is' and 'there are'](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/using-there-there-are).\n- [British Council LearnEnglish: Prepositions of place](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/prepositions-place).\n- [British Council LearnEnglish: Nouns, countable and uncountable](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2/nouns-countable-uncountable).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i06_fc",
      "moduleId": "ena_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Unit 6: Homes and cities (10 thẻ)",
      "summary": "Nhà cửa, there is, there are, vị trí, chỉ đường và đoạn văn.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ena_fc06_1",
            "front": "Sửa câu: In my room has a bed.",
            "back": "There is a bed in my room. / My room has a bed."
          },
          {
            "id": "ena_fc06_2",
            "front": "some hay any trong câu hỏi và câu phủ định?",
            "back": "any"
          },
          {
            "id": "ena_fc06_3",
            "front": "in front of và across from khác nhau thế nào?",
            "back": "in front of là ngay phía trước, across from là phía đối diện bên kia đường"
          },
          {
            "id": "ena_fc06_4",
            "front": "Bốn mẫu chỉ đường",
            "back": "Go straight. / Turn left. / Go past the bank. / It's next to …"
          },
          {
            "id": "ena_fc06_5",
            "front": "Trái nghĩa của: noisy, expensive, modern, wide",
            "back": "quiet, cheap, old, narrow"
          },
          {
            "id": "ena_fc06_6",
            "front": "very khác too thế nào?",
            "back": "very chỉ mức cao, too là quá mức và có ý chê"
          },
          {
            "id": "ena_fc06_7",
            "front": "Câu chủ đề cần có gì?",
            "back": "Nơi chốn hoặc chủ đề và một ý chính"
          },
          {
            "id": "ena_fc06_8",
            "front": "Danh từ nào không đếm được? chair, furniture, water, lamp",
            "back": "furniture, water"
          },
          {
            "id": "ena_fc06_9",
            "front": "Hỏi đường đến bảo tàng",
            "back": "Excuse me, how do I get to the museum?"
          },
          {
            "id": "ena_fc06_10",
            "front": "Ba lượt tự sửa bài",
            "back": "Động từ, danh từ, hình thức"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i06_quiz",
      "moduleId": "ena_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Unit 6: Homes and cities (10 câu • 12 phút)",
      "summary": "Kiểm tra nhà cửa, there is, there are, vị trí, chỉ đường và câu chủ đề.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "ena_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Đồ vật nào thường ở trong bếp?",
            "options": [
              {
                "id": "a",
                "text": "stove"
              },
              {
                "id": "b",
                "text": "pillow"
              },
              {
                "id": "c",
                "text": "bathtub"
              },
              {
                "id": "d",
                "text": "bookcase"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Stove là bếp nấu. Pillow ở phòng ngủ, bathtub ở phòng tắm, bookcase thường ở phòng khách.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "ena_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: There ...... any windows in the bathroom.",
            "options": [
              {
                "id": "a",
                "text": "isn't"
              },
              {
                "id": "b",
                "text": "aren't"
              },
              {
                "id": "c",
                "text": "don't"
              },
              {
                "id": "d",
                "text": "hasn't"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Windows là số nhiều nên dùng there aren't any.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "ena_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "In my town has two museums."
              },
              {
                "id": "b",
                "text": "There is two museums in my town."
              },
              {
                "id": "c",
                "text": "There are two museums in my town."
              },
              {
                "id": "d",
                "text": "There have two museums in my town."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Two museums là số nhiều nên dùng there are. Tiếng Anh không dùng have theo kiểu \"ở thị trấn tôi có\".",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "ena_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"The sofa is between the bookcase and the window. The lamp is behind the sofa.\" Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "The lamp is in front of the sofa."
              },
              {
                "id": "b",
                "text": "The bookcase is behind the lamp."
              },
              {
                "id": "c",
                "text": "The sofa is under the window."
              },
              {
                "id": "d",
                "text": "The window is next to the sofa."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Sofa ở giữa tủ sách và cửa sổ, nên cửa sổ ở cạnh sofa.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "ena_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: How do I get to the library? B: ......",
            "options": [
              {
                "id": "a",
                "text": "There's a library."
              },
              {
                "id": "b",
                "text": "Go straight and turn left at the bank."
              },
              {
                "id": "c",
                "text": "You're going to the library."
              },
              {
                "id": "d",
                "text": "The library is very quiet."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hỏi How do I get to… cần câu chỉ đường bắt đầu bằng động từ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "ena_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Bạn muốn khen căn hộ của khách hàng. Câu nào phù hợp?",
            "options": [
              {
                "id": "a",
                "text": "Your apartment is really beautiful."
              },
              {
                "id": "b",
                "text": "Your apartment is too beautiful."
              },
              {
                "id": "c",
                "text": "Your apartment isn't very beautiful."
              },
              {
                "id": "d",
                "text": "Your apartment is beautiful too much."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Really làm lời khen mạnh hơn. Too mang nghĩa quá mức và có ý chê.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "ena_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là câu chủ đề tốt nhất cho đoạn văn về một khu chợ?",
            "options": [
              {
                "id": "a",
                "text": "The market is a market."
              },
              {
                "id": "b",
                "text": "I will write about a market."
              },
              {
                "id": "c",
                "text": "There are some fish."
              },
              {
                "id": "d",
                "text": "Binh Tay Market is a busy place where you can find almost everything."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Câu này nêu chủ đề và một ý chính để các câu sau làm rõ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "ena_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: There's ...... furniture in the garage, but there aren't ...... tools.",
            "options": [
              {
                "id": "a",
                "text": "any / some"
              },
              {
                "id": "b",
                "text": "a / any"
              },
              {
                "id": "c",
                "text": "some / any"
              },
              {
                "id": "d",
                "text": "some / some"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Some dùng trong câu khẳng định với danh từ không đếm được, any dùng trong câu phủ định.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "ena_q06_9",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nghe: \"The hotel is on Le Loi Street. Sorry, on Ly Thuong Kiet Street, across from the station.\" Khách sạn ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "On Ly Thuong Kiet Street, opposite the station"
              },
              {
                "id": "b",
                "text": "On Le Loi Street, opposite the station"
              },
              {
                "id": "c",
                "text": "In the station on Ly Thuong Kiet Street"
              },
              {
                "id": "d",
                "text": "Next to the station on Le Loi Street"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Người nói sửa lại sau chữ Sorry, và across from nghĩa là opposite.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Unit 6"
          },
          {
            "id": "ena_q06_10",
            "type": "SINGLE_CHOICE",
            "content": "Trái nghĩa của \"crowded\" là gì?",
            "options": [
              {
                "id": "a",
                "text": "noisy"
              },
              {
                "id": "b",
                "text": "empty"
              },
              {
                "id": "c",
                "text": "expensive"
              },
              {
                "id": "d",
                "text": "narrow"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Crowded là đông người, empty là vắng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Unit 6"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i06_portfolio",
      "moduleId": "ena_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, cá nhân: Hồ sơ bốn kỹ năng",
      "summary": "Tuần 1 đến 6: hai đoạn viết, một bản ghi âm, nhật ký nghe, bài đọc thật và kế hoạch học tiếp.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để tra từ và chỉ ra lỗi. Câu chữ và giọng nói phải là của bạn. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã sửa những gì.\n\n## Yêu cầu\n\nLàm cá nhân, trong tuần 1 đến tuần 6. Lập một **hồ sơ bốn kỹ năng** cho thấy bạn dùng được tiếng Anh A2 *(CLO1, CLO2, CLO4, CLO7, CLO9)*:\n\n1. **Viết:** hai đoạn văn, mỗi đoạn 80 đến 100 từ. Chọn hai trong ba đề: *My typical day*, *A person I love*, *My hometown*. Nộp cả bản nháp đầu và bản đã sửa.\n2. **Nói:** một bản ghi âm 60 đến 90 giây giới thiệu bản thân và một bức ảnh của bạn (năm câu theo Bài 4.3). Không đọc từ giấy.\n3. **Nghe:** chọn ba video của khóa. Với mỗi video, ghi ý chính bằng một câu tiếng Anh và ba từ mới kèm câu ví dụ của bạn.\n4. **Đọc:** chọn một biển báo, tờ rơi hoặc trang web tiếng Anh có thật, chụp lại và viết ba câu hỏi kèm đáp án cho bạn cùng lớp.\n5. **Nhìn lại:** 60 từ tiếng Anh hoặc tiếng Việt: kỹ năng nào tiến bộ nhất, kỹ năng nào còn yếu, kế hoạch bốn tuần tới.\n\n**Trước khi nộp, hãy tự kiểm tra:** đã sửa ba lượt theo Bài 6.3 chưa, bản ghi âm có nghe rõ không, tên và hình của người khác đã được họ đồng ý chưa.\n\n**Cách nộp:** gom vào một thư mục trực tuyến và dán đường dẫn (cho phép xem). Đừng đưa số điện thoại, địa chỉ nhà hay giấy tờ cá nhân vào bài.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Viết",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Đủ câu chủ đề và ý bổ trợ, đúng ngữ pháp của khóa, có bản nháp và bản sửa."
          },
          {
            "criterion": "Nói",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Nói tự nhiên, không đọc, người nghe hiểu được, đủ năm câu tả ảnh."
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
            "description": "Nhìn lại cụ thể và có kế hoạch bốn tuần làm được."
          }
        ]
      },
      "estimatedMinutes": 180,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i07_project",
      "moduleId": "ena_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Giới thiệu một sản phẩm bằng tiếng Anh A2 thế nào cho dễ theo dõi?",
      "summary": "Các mốc của dự án, khung bài thuyết trình, câu mở và câu chuyển, dùng AI đúng cách.",
      "externalUrl": "https://www.youtube.com/watch?v=1afHeCHquf0",
      "contentText": "> Câu hỏi của bài: **bạn chỉ có tiếng Anh A2 và sáu phút. Làm sao để người nghe nhớ sản phẩm của nhóm bạn, chứ không nhớ các lỗi ngữ pháp?**\n\nHọc xong bài này, bạn chia được dự án thành các mốc, dựng khung bài sáu phần và viết được câu mở, câu chuyển, câu kết *(CLO3, CLO5, CLO6, CLO8)*.\n\n*Phần này bám theo các buổi trực tuyến về dự án ở tuần 2, 3, 5 và 6 của đề cương.*\n\n## 1. Dự án đi qua những mốc nào?\n\n| Tuần | Việc | Kết quả phải có |\n| :---: | :--- | :--- |\n| 2 | Nghe hướng dẫn, lập nhóm 4 đến 6 người | Ba ý tưởng sản phẩm |\n| 3 | Báo cáo và lập bảng theo dõi | Một ý tưởng được chọn, bảng phân công |\n| 4 | Làm bản mẫu | Hình vẽ, mô hình hoặc trang quảng cáo |\n| 5 | Nộp bản mẫu để góp ý | Danh sách ba điều cần sửa |\n| 6 | Tổng duyệt | Bài nói đúng giờ, có video tập |\n| 7 | Thuyết trình sản phẩm | Bài thuyết trình, chiếm 30% điểm |\n\n**Chọn sản phẩm nào?** Hãy chọn thứ gần với ngành học và dùng được từ vựng của Unit 1 đến 6: một ứng dụng cho sinh viên trọ, một bộ đồng phục mới, một tour cuối tuần, một căn phòng nhỏ thông minh. Sản phẩm không cần có thật, nhưng phải **nói được bằng câu đơn giản**.\n\n## 2. Khung bài sáu phần\n\n| Phần | Trả lời câu hỏi | Ngữ pháp dùng lại |\n| :--- | :--- | :--- |\n| 1. Hello | Who are we? | be, nghề nghiệp (Unit 1) |\n| 2. Problem | What's difficult for people? | simple present (Unit 2, 3) |\n| 3. Product | What is it? What does it look like? | adjectives, there is (Unit 5, 6) |\n| 4. How it works | What can you do with it? | can, First, Then (Unit 4, 5) |\n| 5. Customers and price | Who is it for? How much is it? | like + -ing, prices (Unit 3, 5) |\n| 6. Goodbye | What should you remember? | Let's, Would you like (Unit 3) |\n\nĐó là lời đáp cho câu hỏi đầu bài: người nghe nhớ một **vấn đề quen thuộc** và một **cách giải quyết rõ ràng**. Câu ngắn và đúng luôn tốt hơn câu dài chép từ công cụ dịch.\n\n## 3. Câu mở, câu chuyển và câu kết\n\n- **Mở:** *Good morning, everyone. We're Team Lotus. Do you often forget to drink water?* Một câu hỏi ngắn làm người nghe chú ý nhanh hơn lời giới thiệu dài.\n- **Chuyển phần:** *First, … / Now let's look at the price. / Next, Minh will show you how it works.*\n- **Chỉ vào hình:** *As you can see, … / In this picture, there's…*\n- **Kết:** *So, remember three things: it's small, it's cheap and it's easy to use. Thank you for listening. Do you have any questions?*\n\n> [!EXAMPLE] Ví dụ 1: Bài mẫu một phút: hộp cơm SunBox\n> *\"Hello, everyone! We're Team Sun. I'm Chi, and this is Dat.* **Do you like cold rice?** *No? Neither do we! Many students bring lunch from home because it's cheap, but there isn't a microwave at school.*\n> *This is* **SunBox***. It's a small orange lunch box, and it's really light. There's a battery under the box.* **First***, you put your food in the box.* **Then** *you press this button. After 20 minutes, your lunch is hot!*\n> *SunBox is for students and office workers. It's 300,000 dong, and it comes in three colors.* **So remember:** *small, light and hot. Would you like to try one? Thank you!\"*\n> **Đếm thử:** khoảng 100 từ, nói thong thả hết chừng một phút. Bài sáu phút cho cả nhóm cần khoảng 500 đến 600 từ, chia cho mọi thành viên. SunBox là sản phẩm giả định.\n\n## 4. Dùng AI trong dự án\n\n| Nên | Không nên |\n| :--- | :--- |\n| Nhờ gợi ý 10 cái tên, rồi nhóm tự chọn | Nhờ viết cả bài nói rồi học thuộc |\n| Nhờ chỉ lỗi và giải thích bằng tiếng Anh dễ | Dùng từ mà cả nhóm không đọc được |\n| Nhờ đóng vai khách hàng và hỏi năm câu | Đưa số liệu do AI nêu mà không kiểm tra |\n\n**Phép thử đơn giản:** mỗi thành viên phải giải thích được mọi từ trong phần nói của mình. Từ nào không giải thích được thì thay bằng từ dễ hơn.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i07_deliver",
      "moduleId": "ena_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Nói trước lớp và trả lời câu hỏi thế nào khi còn run?",
      "summary": "Trang chiếu dễ đọc, giọng và cử chỉ, trả lời câu hỏi, chia việc và tổng duyệt.",
      "externalUrl": "https://www.youtube.com/watch?v=PS90YsHjAU4",
      "contentText": "> Câu hỏi của bài: **người nghe hỏi một câu và bạn không hiểu. Bạn nên làm gì trong năm giây tiếp theo?**\n\nHọc xong bài này, bạn làm được trang chiếu dễ đọc, nói rõ và đúng giờ, xử lý được câu hỏi khó và chia việc công bằng *(CLO3, CLO5, CLO6, CLO7)*.\n\n## 1. Trang chiếu: ít chữ, chữ to\n\n- **Một trang một ý**, tối đa khoảng 15 từ. Nếu chữ đã đủ câu, người nghe sẽ đọc thay vì nghe bạn.\n- **Hình của chính nhóm** tốt hơn hình lấy trên mạng. Nếu dùng hình của người khác, ghi nguồn.\n- **Kiểm tra chính tả** từng từ trên trang chiếu, vì lỗi ở đó ai cũng thấy.\n\n## 2. Giọng nói và cử chỉ\n\n| Việc | Cách tập |\n| :--- | :--- |\n| Nhấn từ quan trọng | It's **SMALL**, it's **CHEAP** and it's **EASY** to use. |\n| Dừng sau mỗi ý | Đánh dấu / vào chỗ dừng trong bản ghi |\n| Nhìn người nghe | Nói xong một câu với một người rồi chuyển |\n| Dùng thẻ ghi từ khóa | Không cầm cả bài viết |\n\n**Khi run:** thuộc lòng **hai câu đầu tiên**, phần còn lại nói theo từ khóa. Hai câu đầu trôi chảy thì tim đập chậm lại. Quên từ thì diễn đạt cách khác: quên *battery*, nói *the thing that gives it power*.\n\n## 3. Trả lời câu hỏi\n\n| Tình huống | Câu nói |\n| :--- | :--- |\n| Không nghe rõ | Sorry, could you repeat that, please? |\n| Không hiểu | Do you mean the price? / Could you say it another way? |\n| Cần thời gian | That's a good question. Let me think. |\n| Chưa biết | I'm not sure, but we can find out and tell you later. |\n| Bạn khác biết rõ hơn | Dat can answer that question. |\n| Kiểm tra lại | Does that answer your question? |\n\nĐó là lời đáp cho câu hỏi đầu bài: **đừng im lặng và đừng đoán bừa**. Nói *Do you mean…?* và nhắc lại điều bạn nghĩ là câu hỏi. Người hỏi sẽ xác nhận hoặc nói dễ hơn, còn bạn có thêm thời gian.\n\n> [!EXAMPLE] Ví dụ 1: Hỏi và đáp về SunBox\n> **Listener:** Is it waterproof?\n> **Chi:** Sorry, could you say that another way?\n> **Listener:** Can I wash it with water?\n> **Chi:** Ah, I see! You can wash the inside box, but you can't put the battery in water. Does that answer your question?\n> **Listener:** Yes, thanks. And how long does the battery work?\n> **Chi:** Good question. Dat can answer that.\n> **Dat:** It works for about three lunches. Then you charge it at night.\n> **Nhận xét:** Chi không biết từ *waterproof* nhưng vẫn trả lời tốt, và chuyển câu sau cho người phụ trách phần đó.\n\n## 4. Chia việc và tổng duyệt\n\n> [!EXAMPLE] Ví dụ 2: Bảng theo dõi của một nhóm bốn người\n> **Chi:** viết phần Hello và Problem; đã xong bản nháp\n> **Dat:** làm bản mẫu và phần How it works; đang làm\n> **Ha:** trang chiếu và hình ảnh; chưa bắt đầu, hạn thứ Tư\n> **Loc:** hỏi ba khách hàng thử và phần Price; đang làm\n> **Chia giờ nói:** bài 6 phút chia cho 4 người, mỗi người khoảng 6 × 60 / 4 = **90 giây**. Khi tập, bấm giờ từng người, vì người nói quá 30 giây sẽ lấy mất phần của bạn mình.\n\n**Tổng duyệt ba lần:** lần một đọc cùng nhau và sửa câu; lần hai đứng nói có trang chiếu, bấm giờ; lần ba nói trước một nhóm khác và nhận ba câu hỏi. Mặc trang phục gọn gàng, đến sớm 10 phút để thử máy, và nghe các nhóm khác với thái độ tôn trọng, vì đó cũng là quy định của lớp.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i07_toeic",
      "moduleId": "ena_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.3: Bài thi TOEIC Listening và Reading hỏi gì và nên ôn thế nào?",
      "summary": "Cấu trúc bảy phần, nối với bài đã học, mẹo làm bài và kế hoạch tự học lâu dài.",
      "externalUrl": "https://www.youtube.com/watch?v=KC-rMeoYAks",
      "contentText": "> Câu hỏi của bài: **Listening có 100 câu trong 45 phút, Reading có 100 câu trong 75 phút. Phần nào dễ hết giờ hơn, và vì sao?**\n\nHọc xong bài này, bạn nhận ra bảy phần của bài thi, chọn được cách làm cho từng phần và lập kế hoạch học tiếp sau khóa này *(CLO1, CLO2, CLO4, CLO9)*.\n\n## 1. Bảy phần của bài thi\n\n| Part | Nội dung | Số câu | Bài đã học giúp được |\n| :---: | :--- | :---: | :--- |\n| 1 | Tả ảnh | 6 | 4.2, 4.3 |\n| 2 | Hỏi đáp ngắn | 25 | 1.1, 3.3, 5.3 |\n| 3 | Hội thoại | 39 | 3.3, 5.3, 6.2 |\n| 4 | Bài nói một người | 30 | 4.3, 6.2 |\n| 5 | Hoàn thành câu | 30 | mọi mục ngữ pháp |\n| 6 | Hoàn thành đoạn văn | 16 | 4.3, 6.3 |\n| 7 | Đọc hiểu | 54 | 3.3, 5.2 |\n\nCộng lại: 6 + 25 + 39 + 30 = 100 câu nghe trong khoảng 45 phút, và 30 + 16 + 54 = 100 câu đọc trong 75 phút. Tất cả là trắc nghiệm.\n\n> Nguồn: [ETS](https://www.ets.org/toeic/about/listening-reading.html), [IIBC](https://www.iibc-global.org/english/toeic/test/lr/about/format.html), xem tháng 12/2026. Cơ sở tổ chức thi có thể đổi thể lệ, hãy xem trang chính thức trước khi đăng ký.\n\nĐó là lời đáp cho câu hỏi đầu bài: **Reading** dễ hết giờ hơn. Băng nghe giữ nhịp cho bạn, còn ở phần đọc bạn phải tự chia giờ. Trung bình chỉ có 75 × 60 / 100 = 45 giây cho mỗi câu, kể cả thời gian đọc bài.\n\n## 2. Cách làm từng nhóm câu\n\n**Nghe**\n\n- **Part 1:** nhìn người, hành động, vị trí. Loại câu có từ đúng mà hành động sai.\n- **Part 2:** bắt **từ để hỏi** đầu câu. Câu hỏi *Where* cần nơi chốn; câu hỏi có từ để hỏi không trả lời bằng *Yes* hoặc *No*.\n- **Part 3 và 4:** đọc câu hỏi trước khi băng chạy, và chờ thông tin được **sửa lại** (*Sorry, not Monday, Tuesday*).\n\n**Đọc**\n\n- **Part 5 và 6:** nhìn bốn lựa chọn trước để biết câu hỏi về thì, giới từ hay từ vựng. Đặt mục tiêu khoảng 20 giây mỗi câu.\n- **Part 7:** đọc câu hỏi, rồi đọc quét như ở Bài 3.3. Để dành ít nhất 50 phút cho phần này.\n\n> [!EXAMPLE] Ví dụ 1: Ba câu mẫu và cách nghĩ\n> **(Part 2)** *Where do you work?* → (A) At nine o'clock. (B) **In a hotel.** (C) Yes, I do.\n> *Where* cần nơi chốn. A trả lời *When*, C sai vì câu hỏi có từ để hỏi.\n> **(Part 5)** *Ms. Lan usually ...... to work by bus.* → (A) go (B) **goes** (C) going (D) is going\n> *Usually* là hiện tại đơn, *Ms. Lan* là *she*, nên cần -s.\n> **(Part 7)** *\"The store is closed on Mondays. On other days we open at 10 a.m.\" When can you shop at 11 a.m.?* → **On Tuesday.**\n> Đọc quét tìm *10 a.m.*, rồi đọc cả câu trước để loại thứ Hai.\n\nCác câu trên do ban biên tập tự soạn để luyện tập, không phải câu của đề thi thật.\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo EF English Proficiency Index 2026, Việt Nam đứng thứ **62** với **489 điểm**, cao hơn mức trung bình thế giới là 485. Theo kỹ năng: viết 548, đọc 532, nói 502 và nghe **440**. Bảng này dựa trên những người tự chọn làm bài kiểm tra của EF, nên không đại diện cho mọi người Việt. Dù vậy, khoảng cách giữa nghe và ba kỹ năng còn lại là lời nhắc để bạn nghe tiếng Anh mỗi ngày.\n> Nguồn: [EF EPI 2026, Vietnam fact sheet](https://www.ef.com/assetscdn/WIBIwq6RdJvcD9bc8RMd/cefcom-epi-site/fact-sheets/2026/ef-epi-fact-sheet-vietnam-english.pdf)\n\n## 3. Học tiếp sau khóa này\n\nTrình độ không lên nhờ một tuần học dồn. Hãy chọn lịch bạn **giữ được**: 25 phút mỗi ngày, năm ngày một tuần, trong 12 tuần là 25 × 5 × 12 / 60 = **25 giờ**.\n\n- **10 phút nghe:** một đoạn ngắn, nghe ba lần, lần ba nhìn lời.\n- **10 phút từ vựng:** ôn flashcard cũ trước, thêm năm từ mới, mỗi từ một câu của bạn.\n- **5 phút nói:** ghi âm kể về hôm nay, tuần sau nghe lại để thấy mình tiến bộ.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Bỏ trống đáp án:** khi không chắc, hãy loại hai câu rõ ràng sai rồi chọn một. Đừng để trống.\n> **Chọn câu vì nghe thấy một từ quen:** đáp án sai thường cố tình lặp lại từ trong câu hỏi.\n> **Dừng lại ở câu đã qua:** trong phần nghe, hãy bỏ câu lỡ và chuẩn bị cho câu sau.\n> **Học thuộc bài nói trong dự án:** khi quên một câu, bạn sẽ quên cả đoạn. Hãy nhớ ý và từ khóa.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Viết hai câu mở đầu cho sản phẩm của nhóm bạn, trong đó có một câu hỏi.\n2. Bạn nói phần giá và một người hỏi *What about the warranty?*. Bạn không biết từ *warranty*. Viết câu bạn sẽ nói.\n3. Trong 75 phút phần Reading, bạn dành 20 phút cho Part 5 và 6. Còn bao nhiêu phút cho 54 câu Part 7?\n\n*Đáp án: (1) Bài mở. (2) Sorry, could you say that another way? (3) 55 phút, tức khoảng 61 giây mỗi câu.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [British Council LearnEnglish: Grammar A1-A2](https://learnenglish.britishcouncil.org/free-resources/grammar/a1-a2).\n- [ETS: TOEIC Listening and Reading Test](https://www.ets.org/toeic/about/listening-reading.html).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i07_fc",
      "moduleId": "ena_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Dự án và luyện thi: Project and TOEIC (8 thẻ)",
      "summary": "Câu dùng khi thuyết trình, trả lời câu hỏi và cấu trúc bài thi TOEIC.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "ena_fc07_1",
            "front": "Mở đầu bài thuyết trình",
            "back": "Good morning, everyone. We're Team …"
          },
          {
            "id": "ena_fc07_2",
            "front": "Chuyển sang phần giá",
            "back": "Now let's look at the price."
          },
          {
            "id": "ena_fc07_3",
            "front": "Không hiểu câu hỏi thì nói gì?",
            "back": "Sorry, could you say that another way?"
          },
          {
            "id": "ena_fc07_4",
            "front": "Cần thêm thời gian nghĩ",
            "back": "That's a good question. Let me think."
          },
          {
            "id": "ena_fc07_5",
            "front": "Khung sáu phần của bài giới thiệu sản phẩm",
            "back": "Hello, Problem, Product, How it works, Customers and price, Goodbye"
          },
          {
            "id": "ena_fc07_6",
            "front": "TOEIC Listening có mấy phần, bao nhiêu câu?",
            "back": "4 phần, 100 câu, khoảng 45 phút"
          },
          {
            "id": "ena_fc07_7",
            "front": "TOEIC Reading có mấy phần, bao nhiêu câu?",
            "back": "3 phần, 100 câu, 75 phút"
          },
          {
            "id": "ena_fc07_8",
            "front": "Nên làm gì khi nghe lỡ một câu?",
            "back": "Chọn một đáp án rồi chuẩn bị câu sau"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i07_quiz",
      "moduleId": "ena_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Dự án và luyện thi: Project and TOEIC (8 câu • 10 phút)",
      "summary": "Kiểm tra câu dùng khi thuyết trình, làm việc nhóm và cách làm bài TOEIC.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "ena_q07_1",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào dùng để mở đầu bài thuyết trình?",
            "options": [
              {
                "id": "a",
                "text": "Does that answer your question?"
              },
              {
                "id": "b",
                "text": "Thank you for listening."
              },
              {
                "id": "c",
                "text": "Good afternoon, everyone. We're Team Green."
              },
              {
                "id": "d",
                "text": "See you on Saturday."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lời chào và tên nhóm là câu mở. \"Thank you for listening\" dùng ở cuối.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "ena_q07_2",
            "type": "SINGLE_CHOICE",
            "content": "Một người nghe hỏi câu bạn không hiểu. Câu nào phù hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Sorry, do you mean the price?"
              },
              {
                "id": "b",
                "text": "I don't know. Next question."
              },
              {
                "id": "c",
                "text": "Yes, of course."
              },
              {
                "id": "d",
                "text": "You speak too fast."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Do you mean…? vừa lịch sự vừa giúp người hỏi nói rõ hơn. Trả lời Yes khi không hiểu rất dễ sai.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "ena_q07_3",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm 5 người có 6 phút thuyết trình, chia đều. Mỗi người nói khoảng bao lâu?",
            "options": [
              {
                "id": "a",
                "text": "90 seconds"
              },
              {
                "id": "b",
                "text": "72 seconds"
              },
              {
                "id": "c",
                "text": "60 seconds"
              },
              {
                "id": "d",
                "text": "120 seconds"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "6 × 60 = 360 giây, chia cho 5 được 72 giây.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "ena_q07_4",
            "type": "SINGLE_CHOICE",
            "content": "Trong Part 2, bạn nghe \"When does the store open?\". Câu nào trả lời đúng?",
            "options": [
              {
                "id": "a",
                "text": "Yes, it's open."
              },
              {
                "id": "b",
                "text": "On Main Street."
              },
              {
                "id": "c",
                "text": "The door is open."
              },
              {
                "id": "d",
                "text": "At ten o'clock."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "When hỏi thời gian. Hai câu sai cố tình lặp lại từ open.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "ena_q07_5",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: The new office ...... two meeting rooms and a kitchen.",
            "options": [
              {
                "id": "a",
                "text": "have"
              },
              {
                "id": "b",
                "text": "there is"
              },
              {
                "id": "c",
                "text": "are"
              },
              {
                "id": "d",
                "text": "has"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chủ ngữ The new office là số ít nên dùng has. There is không đứng sau chủ ngữ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "ena_q07_6",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nhờ AI giúp bài nói của nhóm. Cách nào vừa đúng quy định AI-1 vừa giúp bạn học được?",
            "options": [
              {
                "id": "a",
                "text": "Ask it to write the full talk and learn it by heart."
              },
              {
                "id": "b",
                "text": "Copy its numbers about customers without checking."
              },
              {
                "id": "c",
                "text": "Ask it to show three mistakes in your draft, then correct them yourself."
              },
              {
                "id": "d",
                "text": "Use long words to sound more professional."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Bạn tự viết và tự sửa, AI chỉ gợi ý. Bạn cũng cần ghi rõ đã dùng công cụ nào.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "ena_q07_7",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"SunBox is for students and office workers. It's 300,000 dong. If you buy two, the second one is half price.\" Mua hai chiếc hết bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "450,000 dong"
              },
              {
                "id": "b",
                "text": "600,000 dong"
              },
              {
                "id": "c",
                "text": "300,000 dong"
              },
              {
                "id": "d",
                "text": "150,000 dong"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chiếc đầu 300,000, chiếc thứ hai nửa giá là 150,000, tổng 450,000.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Dự án và luyện thi"
          },
          {
            "id": "ena_q07_8",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: Thank you for your help! B: ......",
            "options": [
              {
                "id": "a",
                "text": "Yes, thank you."
              },
              {
                "id": "b",
                "text": "You're welcome."
              },
              {
                "id": "c",
                "text": "I'm fine."
              },
              {
                "id": "d",
                "text": "Please."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đáp lời cảm ơn bằng You're welcome hoặc No problem.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Dự án và luyện thi"
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i07_present",
      "moduleId": "ena_m07",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 3, thuyết trình nhóm (30%): Giới thiệu sản phẩm bằng tiếng Anh",
      "summary": "Tuần 7: trình bày và trả lời câu hỏi, chấm theo rubric thuyết trình nhóm của đề cương.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-0 (không dùng AI khi trình bày và trả lời câu hỏi).** Phần chuẩn bị theo mức AI-1 của Bài tập 2. Trong lúc trình bày, không đọc từ màn hình điện thoại, không dùng công cụ dịch hay AI để trả lời.\n\n## Yêu cầu\n\nTuần 7, cả nhóm **giới thiệu sản phẩm bằng tiếng Anh** trước lớp *(CLO3, CLO4, CLO5, CLO6, CLO7, CLO8)*. Trong đề cương, phần này chiếm 30% điểm học phần. Thời lượng gợi ý là **6 phút trình bày và 3 phút hỏi đáp**; hãy theo thời lượng giảng viên của bạn quy định nếu khác.\n\n1. **Theo khung sáu phần** của Bài 7.1: *Hello, Problem, Product, How it works, Customers and price, Goodbye*.\n2. **Mọi thành viên đều nói**, thời gian gần bằng nhau.\n3. **Trang chiếu** tối đa 8 trang, mỗi trang khoảng 15 từ, có hình bản mẫu.\n4. **Trả lời ít nhất hai câu hỏi** của người nghe, do hai thành viên khác nhau trả lời.\n5. **Đặt ít nhất một câu hỏi** cho một nhóm khác.\n\n**Trước buổi trình bày, hãy tự kiểm tra:** đã tổng duyệt ba lần và bấm giờ chưa, ai cũng giải thích được từ trong phần của mình chưa, có bản dự phòng của trang chiếu chưa.\n\n**Cách nộp:** dán đường dẫn đến trang chiếu và video tổng duyệt hoặc video buổi trình bày (cho phép xem, chỉ quay người đã đồng ý). Người tự học ngoài trường có thể trình bày một mình trong 2 phút và nộp video.",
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
      "classId": "public_lms_english_078165",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "ena_i07_final_quiz",
      "moduleId": "ena_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Anh văn cấp độ 1 (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi thi trắc nghiệm cuối kỳ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "ena_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Mr. Baker ...... from Canada. He's ......",
            "options": [
              {
                "id": "a",
                "text": "are / Canada"
              },
              {
                "id": "b",
                "text": "is / Canada"
              },
              {
                "id": "c",
                "text": "is / Canadian"
              },
              {
                "id": "d",
                "text": "am / Canadian"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mr. Baker là he nên dùng is. Sau be cần tính từ quốc tịch Canadian.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ena_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: There isn't ...... milk in the fridge, but there are ...... eggs.",
            "options": [
              {
                "id": "a",
                "text": "any / some"
              },
              {
                "id": "b",
                "text": "some / any"
              },
              {
                "id": "c",
                "text": "any / any"
              },
              {
                "id": "d",
                "text": "a / some"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Any dùng trong câu phủ định, some dùng trong câu khẳng định.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ena_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: The meeting is ...... Wednesday ...... 2 p.m.",
            "options": [
              {
                "id": "a",
                "text": "in / on"
              },
              {
                "id": "b",
                "text": "on / at"
              },
              {
                "id": "c",
                "text": "at / on"
              },
              {
                "id": "d",
                "text": "on / in"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "On đi với ngày, at đi với giờ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ena_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Can your sister ...... the piano?",
            "options": [
              {
                "id": "a",
                "text": "plays"
              },
              {
                "id": "b",
                "text": "playing"
              },
              {
                "id": "c",
                "text": "to play"
              },
              {
                "id": "d",
                "text": "play"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Sau can là động từ gốc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ena_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Số nào là \"sixteen dollars and fifty cents\"?",
            "options": [
              {
                "id": "a",
                "text": "60.15 dollars"
              },
              {
                "id": "b",
                "text": "60.50 dollars"
              },
              {
                "id": "c",
                "text": "16.15 dollars"
              },
              {
                "id": "d",
                "text": "16.50 dollars"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Sixteen là 16, nhấn ở âm cuối, còn sixty là 60. Fifty cents là 50 xu.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ena_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào đúng ngữ pháp?",
            "options": [
              {
                "id": "a",
                "text": "My father work in a hospital."
              },
              {
                "id": "b",
                "text": "My father is work in a hospital."
              },
              {
                "id": "c",
                "text": "My father works in a hospital."
              },
              {
                "id": "d",
                "text": "My father working in a hospital."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ngôi thứ ba số ít ở hiện tại đơn cần -s.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ena_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Look! It ...... again. It ...... a lot here in October.",
            "options": [
              {
                "id": "a",
                "text": "is raining / rains"
              },
              {
                "id": "b",
                "text": "rains / is raining"
              },
              {
                "id": "c",
                "text": "raining / rain"
              },
              {
                "id": "d",
                "text": "is rain / rains"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Look! báo hiệu việc đang diễn ra, a lot in October là sự thật thường xảy ra.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ena_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Those are my ...... shoes. The boys left them here.",
            "options": [
              {
                "id": "a",
                "text": "son"
              },
              {
                "id": "b",
                "text": "sons'"
              },
              {
                "id": "c",
                "text": "sons"
              },
              {
                "id": "d",
                "text": "son's the"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "The boys là nhiều con trai, nên sở hữu là sons' với dấu phẩy trên đứng sau s.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ena_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: How often do you see your grandparents? B: ......",
            "options": [
              {
                "id": "a",
                "text": "By bus."
              },
              {
                "id": "b",
                "text": "At their house."
              },
              {
                "id": "c",
                "text": "Twice a month."
              },
              {
                "id": "d",
                "text": "For two hours."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "How often hỏi mức thường xuyên. By bus trả lời How, at their house trả lời Where.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ena_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Hoàn thành hội thoại: A: Can I try these on? B: ......",
            "options": [
              {
                "id": "a",
                "text": "They're 40 dollars each, thanks."
              },
              {
                "id": "b",
                "text": "Yes, I can."
              },
              {
                "id": "c",
                "text": "No, they aren't."
              },
              {
                "id": "d",
                "text": "Sure. The fitting room is over there."
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khách xin thử đồ, người bán đồng ý và chỉ phòng thử.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ena_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là ý chính của đoạn: \"The hotel is old, but the rooms are clean. Breakfast is delicious and the staff always help you. I want to come back!\"?",
            "options": [
              {
                "id": "a",
                "text": "The writer likes the hotel."
              },
              {
                "id": "b",
                "text": "The hotel is too old."
              },
              {
                "id": "c",
                "text": "Breakfast is expensive."
              },
              {
                "id": "d",
                "text": "The staff need help."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Người viết khen nhiều điểm và muốn quay lại. Khách sạn cũ chỉ là một chi tiết.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ena_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Bạn giới thiệu sản phẩm và muốn chuyển sang cách sử dụng. Câu nào phù hợp?",
            "options": [
              {
                "id": "a",
                "text": "Thank you for listening."
              },
              {
                "id": "b",
                "text": "Now let's look at how it works."
              },
              {
                "id": "c",
                "text": "How do you do?"
              },
              {
                "id": "d",
                "text": "It works, doesn't it?"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Now let's look at… là câu chuyển phần. Thank you for listening dùng khi kết thúc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ena_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Bạn ở khách sạn và nghe: \"Go past the elevator and turn right. The gym is opposite the pool.\" Phòng gym ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "Next to the elevator"
              },
              {
                "id": "b",
                "text": "Across from the pool"
              },
              {
                "id": "c",
                "text": "Behind the pool"
              },
              {
                "id": "d",
                "text": "In front of the elevator, on the left"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Opposite nghĩa là đối diện, giống across from.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ena_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Dear Ms. Hoa, I'm sorry, but I can't come to the meeting on Tuesday because I'm visiting a client in Da Nang. Are you free on Thursday morning? Best, David\" Vì sao David viết email này?",
            "options": [
              {
                "id": "a",
                "text": "To invite Ms. Hoa to Da Nang"
              },
              {
                "id": "b",
                "text": "To say he is on vacation"
              },
              {
                "id": "c",
                "text": "To change the day of a meeting"
              },
              {
                "id": "d",
                "text": "To meet a new client"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "David không đến được thứ Ba và đề nghị sáng thứ Năm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ena_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Đọc đoạn văn: \"Sunny Apartments: two bedrooms, 65 square meters, fifth floor, no elevator. There's a big balcony but no parking. 9 million dong a month.\" Ai hợp với căn hộ này?",
            "options": [
              {
                "id": "a",
                "text": "Mr. Tam, who drives a car to work"
              },
              {
                "id": "b",
                "text": "Ms. Yen, who can't walk up stairs"
              },
              {
                "id": "c",
                "text": "A family that needs three bedrooms"
              },
              {
                "id": "d",
                "text": "Two friends who love plants and take the bus"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Căn hộ có ban công lớn cho cây và không cần chỗ đậu xe. Không có thang máy, không chỗ đậu và chỉ có hai phòng ngủ nên ba người kia không hợp.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ena_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Chuyến tàu khởi hành lúc 9:15. Bạn đến ga lúc \"ten to nine\". Bạn phải chờ bao lâu?",
            "options": [
              {
                "id": "a",
                "text": "25 minutes"
              },
              {
                "id": "b",
                "text": "15 minutes"
              },
              {
                "id": "c",
                "text": "5 minutes"
              },
              {
                "id": "d",
                "text": "35 minutes"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ten to nine là 8:50. Từ 8:50 đến 9:15 là 25 phút.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ena_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Sau bài thuyết trình, một khách hỏi: \"Is it eco-friendly?\". Bạn không hiểu từ này. Chọn cách ứng xử tốt nhất.",
            "options": [
              {
                "id": "a",
                "text": "Say \"Sorry, could you say that another way?\""
              },
              {
                "id": "b",
                "text": "Say \"Yes, very much\" and smile."
              },
              {
                "id": "c",
                "text": "Look at your phone and say nothing."
              },
              {
                "id": "d",
                "text": "Say \"That's not a good question.\""
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nhờ người hỏi diễn đạt cách khác vừa trung thực vừa giữ cuộc trò chuyện. Gật bừa có thể tạo ra lời hứa sai.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ena_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào hợp nhất để viết tiếp sau câu chủ đề \"My street is a great place for food lovers.\"?",
            "options": [
              {
                "id": "a",
                "text": "My brother is a student."
              },
              {
                "id": "b",
                "text": "There are ten small restaurants, and they aren't expensive."
              },
              {
                "id": "c",
                "text": "The weather is cold today."
              },
              {
                "id": "d",
                "text": "I don't like cooking."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu bổ trợ phải làm rõ ý \"great for food lovers\".",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ena_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Bạn viết email cho khách hàng nước ngoài lần đầu. Câu mở đầu nào phù hợp?",
            "options": [
              {
                "id": "a",
                "text": "Hey you!"
              },
              {
                "id": "b",
                "text": "What's up, Mr. Green?"
              },
              {
                "id": "c",
                "text": "Dear Mr. Green, my name is Thao and I work for Lotus Travel."
              },
              {
                "id": "d",
                "text": "Mr. Green, answer me, please."
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lần đầu viết cho khách cần lời chào trang trọng và giới thiệu ngắn về mình.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "ena_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Chọn từ đúng: Hi Ana! I ...... in Hoi An this week. The old town ...... beautiful, and right now I ...... noodles near the river.",
            "options": [
              {
                "id": "a",
                "text": "stay / is being / eat"
              },
              {
                "id": "b",
                "text": "'m staying / are / eat"
              },
              {
                "id": "c",
                "text": "staying / is / eating"
              },
              {
                "id": "d",
                "text": "'m staying / is / 'm eating"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "This week và right now cần tiếp diễn, còn The old town is beautiful là sự thật nên dùng hiện tại đơn.",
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
      "id": "ena_ann_welcome",
      "classId": "public_lms_english_078165",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Anh văn cấp độ 1 (078165)!",
      "content": "Khóa học có 6 unit và phần dự án trong 8 tuần, bám theo đề cương 078165 và học song song với giáo trình Personal Best A2. Bạn không cần giỏi tiếng Anh trước khi bắt đầu. Hãy đọc bài hướng dẫn học, chuẩn bị tai nghe, rồi vào Unit 1 và đọc to mọi câu ví dụ. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài, bằng tiếng Việt hoặc tiếng Anh.",
      "isPinned": true,
      "createdAt": "2026-12-26T12:00:00Z"
    }
  ]
}
ENA_SEED_JSON;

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
