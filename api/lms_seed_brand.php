<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Quản trị thương hiệu (075087)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/brandManagementLmsSeed.ts (7 modules, 37 published items).
 */

function ensureBrandManagementFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_brand_075087';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['brd_i06_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'BRD_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_brand_075087",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "075087",
    "title": "Quản trị thương hiệu (075087) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 075087 (3 tín chỉ, 12 tuần). Gồm 18 bài giảng ngắn, 18 video, 42 flashcard, 64 câu trắc nghiệm và 3 bài tập. Nội dung đi từ khái niệm, định vị, thiết kế nhận diện, bảo hộ nhãn hiệu, marketing tạo giá trị, mở rộng, kiến trúc đến đo lường và định giá thương hiệu. Nhóm bạn sẽ phân tích một thương hiệu có thật và đề xuất cải tiến.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "BRND01",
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
        "CLO1 (K1): Xây dựng hệ thống nhận diện thương hiệu dựa vào kiến thức văn hóa, xã hội, chính trị và hiểu biết về các vấn đề đương đại.",
        "CLO2 (K2): Thiết kế chiến lược định vị thương hiệu phù hợp với nhu cầu của thị trường và nguồn lực của tổ chức.",
        "CLO3 (K4): Xây dựng chiến lược marketing tạo giá trị thương hiệu, phát triển và mở rộng thương hiệu dựa trên lợi ích khách hàng.",
        "CLO4 (S3): Giao tiếp, làm việc nhóm hiệu quả trong các bối cảnh với nhiều phương thức khác nhau.",
        "CLO5 (S4): Tích hợp kỹ thuật và công nghệ hiện đại vào việc truyền thông thương hiệu.",
        "CLO6 (A1, A2): Có trách nhiệm với công việc, có ý thức tự học để nâng cao trình độ."
      ],
      "gradingWeights": {
        "quizPercent": 30,
        "assignmentPercent": 50,
        "completionPercent": 20
      },
      "certificateEnabled": true,
      "certificateMinCompletion": 80,
      "certificateMinScore10": 4,
      "weeklySchedule": [
        {
          "week": "Tuần 1 (15g)",
          "topic": "Chương 1: Tổng quan về quản trị thương hiệu",
          "activity": "3 bài giảng, video, flashcard và Quiz Chương 1. Lập nhóm 3 đến 5 người."
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Định vị thương hiệu",
          "activity": "3 bài giảng, video, flashcard và quiz. Vẽ bản đồ và viết câu định vị."
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Thiết kế bộ nhận diện thương hiệu",
          "activity": "3 bài giảng, video, flashcard và quiz. Viết đề bài thiết kế và tra cứu nhãn hiệu."
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Marketing tạo giá trị thương hiệu",
          "activity": "3 bài giảng, video, flashcard và quiz. Tìm tầng bị hổng của một thương hiệu."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Phát triển, mở rộng và đánh giá chiến lược thương hiệu",
          "activity": "3 bài giảng, video, flashcard và quiz. Tính NPS và giá trị thương hiệu."
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Ôn tập và báo cáo thuyết trình",
          "activity": "Bài tập 1: trình bày ý tưởng quản trị một thương hiệu tự chọn (10%)."
        },
        {
          "week": "Tuần 7 (10g)",
          "topic": "Thực hành: Chọn đối tượng và tổng quan thương hiệu",
          "activity": "Bài 6.1. Lập hồ sơ tổng quan và kho bằng chứng."
        },
        {
          "week": "Tuần 8 (10g)",
          "topic": "Thực hành: Phân tích chiến lược định vị",
          "activity": "Bài 6.1. Phân tích STP, thông điệp và so sánh với đối thủ."
        },
        {
          "week": "Tuần 9 (10g)",
          "topic": "Thực hành: Phân tích hệ thống nhận diện",
          "activity": "Bài 6.2. Lập bảng kiểm ít nhất 10 điểm chạm."
        },
        {
          "week": "Tuần 10 (10g)",
          "topic": "Thực hành: Phân tích giá trị thương hiệu",
          "activity": "Bài 6.2. Khảo sát và vẽ kim tự tháp có số liệu."
        },
        {
          "week": "Tuần 11 (10g)",
          "topic": "Thực hành: Đánh giá hiệu quả và đề xuất cải tiến",
          "activity": "Bài 6.3. Lập SWOT và chọn ba đề xuất."
        },
        {
          "week": "Tuần 12 (10g)",
          "topic": "Thực hành: Báo cáo và thuyết trình kết quả",
          "activity": "Bài 6.3. Nộp Bài tập 2 (10%), luyện viết tự luận và làm đề tổng hợp 16 câu."
        }
      ],
      "capstoneScenario": {
        "title": "Phân tích một thương hiệu có thật và đề xuất cải tiến",
        "description": "Nhóm chọn một sản phẩm hoặc dịch vụ gần gũi, thu thập bằng chứng, tìm khoảng cách giữa điều thương hiệu muốn nói và điều khách nhớ, rồi chọn ba việc đáng làm trước.",
        "deliverables": [
          "Bài thuyết trình ý tưởng quản trị thương hiệu (Tuần 6, 10%)",
          "Hồ sơ phân tích thương hiệu và ba đề xuất (Tuần 7 đến 12, 10%)",
          "Bài luyện viết tự luận 90 phút, chuẩn bị cho bài thi cuối kỳ (60%)"
        ]
      },
      "resourcePortals": [
        {
          "name": "A Great Marketing Textbook: chương Thương hiệu",
          "url": "https://pressbooks.pub/agreatmarketingtextbook/part/module-branding/",
          "category": "Giáo trình mở"
        },
        {
          "name": "A Great Marketing Textbook: chương Định vị",
          "url": "https://pressbooks.pub/agreatmarketingtextbook/part/module-product-positioning/",
          "category": "Giáo trình mở"
        },
        {
          "name": "Brand Identity: Typography",
          "url": "https://ecampusontario.pressbooks.pub/pr72250/chapter/typography/",
          "category": "Giáo trình mở"
        },
        {
          "name": "Bộ Khoa học và Công nghệ: Luật Sở hữu trí tuệ sửa đổi 2025",
          "url": "https://mst.gov.vn/luat-so-huu-tri-tue-sua-doi-nam-2025-hoan-thien-the-che-tang-hieu-qua-bao-ho-quyen-so-huu-cong-nghiep-197260413093811375.htm",
          "category": "Pháp luật"
        },
        {
          "name": "THƯ VIỆN PHÁP LUẬT: Thời gian thẩm định nhãn hiệu từ 1/4/2026",
          "url": "https://thuvienphapluat.vn/chinh-sach-phap-luat-moi/vn/ho-tro-phap-luat/chinh-sach-moi/108646/tu-01-4-2026-thoi-gian-tham-dinh-don-dang-ky-nhan-hieu-con-5-thang",
          "category": "Pháp luật"
        },
        {
          "name": "VietnamFinance: 10 thương hiệu giá trị nhất Việt Nam 2026",
          "url": "https://vietnamfinance.vn/top-10-thuong-hieu-gia-tri-nhat-viet-nam-nam-2026-d147040.html",
          "category": "Số liệu"
        },
        {
          "name": "Trung tâm BSA: Khảo sát Hàng Việt Nam chất lượng cao 2026",
          "url": "https://bsa.org.vn/xu-huong-thi-truong-qua-cuoc-khao-sat-hvnclc-2026/",
          "category": "Số liệu"
        }
      ]
    },
    "createdAt": "2026-12-26T12:00:00Z",
    "updatedAt": "2026-12-26T12:00:00Z"
  },
  "modules": [
    {
      "id": "brd_m00",
      "classId": "public_lms_brand_075087",
      "title": "Tổng quan & Định hướng học tập (075087)",
      "description": "Lộ trình 12 tuần (150 giờ), tài liệu, cách đánh giá và nguyên tắc khi phân tích thương hiệu thật.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "brd_m01",
      "classId": "public_lms_brand_075087",
      "title": "Chương 1: Tổng quan về quản trị thương hiệu",
      "description": "Tuần 1 • 15 giờ • CLO1, CLO4, CLO6 • Khái niệm, vai trò, chức năng, quy trình và thách thức",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "brd_m02",
      "classId": "public_lms_brand_075087",
      "title": "Chương 2: Định vị thương hiệu",
      "description": "Tuần 2 • 15 giờ • CLO2, CLO4, CLO6 • Vai trò, quy trình, chiến lược, mô hình định vị và tái định vị",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "brd_m03",
      "classId": "public_lms_brand_075087",
      "title": "Chương 3: Thiết kế bộ nhận diện thương hiệu",
      "description": "Tuần 3 • 15 giờ • CLO1, CLO4, CLO5, CLO6 • Cấu trúc nhận diện, quy trình thiết kế và bảo hộ nhãn hiệu",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "brd_m04",
      "classId": "public_lms_brand_075087",
      "title": "Chương 4: Marketing tạo giá trị thương hiệu",
      "description": "Tuần 4 • 15 giờ • CLO3 đến CLO6 • Tài sản thương hiệu, xu hướng, sản phẩm, giá, phân phối và xúc tiến",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "brd_m05",
      "classId": "public_lms_brand_075087",
      "title": "Chương 5: Phát triển, mở rộng và đánh giá chiến lược thương hiệu",
      "description": "Tuần 5 và 6 • 30 giờ • CLO1 đến CLO6 • Mở rộng, kiến trúc, đo lường, định giá và bài thuyết trình nhóm",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "brd_m06",
      "classId": "public_lms_brand_075087",
      "title": "Phần thực hành: Phân tích một thương hiệu có thật",
      "description": "Tuần 7 đến 12 • 60 giờ • CLO1 đến CLO6 • STP, kiểm tra nhận diện, giá trị thương hiệu, SWOT, đề xuất và báo cáo",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i00_guide",
      "moduleId": "brd_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 12 tuần và cách đánh giá",
      "summary": "Lịch học, tài liệu theo đề cương 075087, cách tính điểm và nguyên tắc khi phân tích thương hiệu thật.",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn hiểu thương hiệu là gì, viết được định vị, đọc được một bộ nhận diện, nối sản phẩm, giá, kênh và truyền thông vào cùng một câu chuyện, rồi đo xem thương hiệu mạnh đến đâu. Bạn sẽ phân tích **một thương hiệu có thật** và đề xuất cách làm tốt hơn.\n\nKhóa học bám theo đề cương **Quản trị thương hiệu (075087)**, 3 tín chỉ, **150 giờ**: 60 giờ có hướng dẫn và 90 giờ tự học. Bạn chỉ cần biết bốn phép tính, phần trăm và cách dùng bảng tính.\n\n**Tài liệu theo đề cương:**\n\n- Bùi Văn Quang (2018), *Quản trị thương hiệu: Lý thuyết và thực tiễn*, NXB Lao động Xã hội.\n- Errichiello và Zschiesche (2022), *Green branding*, Springer.\n- Daffy (2019), *Creating customer loyalty*, Kogan Page.\n- Benbunan, Schreier và Knapp (2019), *Disruptive branding*, Kogan Page.\n- Pownall (2016), *Quản trị thương hiệu trực tuyến*, bản dịch, NXB Thế giới.\n\nPhần cập nhật của đề cương còn nhắc đến sách của Donald Miller về câu chuyện thương hiệu và của Philip Kotler về *Branding 4.0*. Đề cương gọi các tuần thực hành là Chương 7 đến Chương 12. Khóa này gom chúng thành **Phần thực hành** với ba bài 6.1, 6.2 và 6.3. Luật và số liệu Việt Nam được kiểm tra vào tháng 12/2026.\n\n## 2. Học mỗi buổi thế nào?\n\n1. **Đọc câu hỏi đầu bài** và thử trả lời trong một phút trước khi đọc tiếp.\n2. **Xem video**, đọc bài, rồi tự làm lại các ví dụ có con số trên bảng tính. Video bằng tiếng Anh, bạn có thể bật phụ đề.\n3. **Lật flashcard** một lần ngay sau khi học và một lần sau hai ngày.\n4. **Làm quiz.** Dưới 70% thì đọc lời giải thích, xem lại bài rồi làm lần nữa.\n5. **Áp dụng ngay** vào thương hiệu mà nhóm đã chọn.\n\n**Lịch 12 tuần:** tuần 1 đến tuần 5, mỗi tuần một chương. Tuần 6 ôn tập và thuyết trình. Tuần 7 đến tuần 12 thực hành. Ngay từ tuần 1, hãy lập nhóm 3 đến 5 người và để ý vài thương hiệu muốn phân tích. Số liệu trong các ví dụ là **giả định** để dễ tính, trừ khi có ghi nguồn.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Chuyên cần | 10% | Mức hoàn thành bài học, giảng viên điểm danh trên lớp |\n| Thảo luận | 10% | Mục Hỏi đáp của từng bài, tuần 1 đến tuần 6 |\n| Thuyết trình nhóm | 10% | Bài tập 1, tuần 6 |\n| Bài tập thực hành | 10% | Bài tập 2, tuần 7 đến tuần 12 |\n| Tự luận cuối kỳ | 60% | Bài tập 3 là bài luyện viết, bài thi thật do nhà trường tổ chức |\n\nQuiz trong khóa giúp bạn tự kiểm tra. Điểm tổng kết **trên hệ thống** được tính theo ba phần: bài tập 50%, quiz 30% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Chứng nhận của khóa mở cần hoàn thành ít nhất 80% bài học và đạt từ 4,0 trên 10.\n\n**Khi thảo luận,** hãy trả lời câu hỏi đầu bài bằng ví dụ của bạn, phản hồi ít nhất một bạn khác và nêu lý do. Người dẫn dắt tốt đặt câu hỏi mới, không chỉ đồng ý.\n\n## 4. Bốn nguyên tắc khi phân tích thương hiệu thật\n\n- **Bằng chứng trước, nhận xét sau.** Mỗi nhận xét có con số, ảnh hoặc nguồn.\n- **Công bằng.** Không bịa, không bôi xấu, tách sự thật với ý kiến.\n- **Tôn trọng con người.** Xin phép trước khi hỏi và chụp ảnh, không ghi thông tin cá nhân khi không cần.\n- **Tôn trọng sở hữu trí tuệ.** Dẫn nguồn hình ảnh, không dùng logo của người khác như của mình.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://pressbooks.pub/agreatmarketingtextbook/part/module-branding/",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i00_book",
      "moduleId": "brd_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình mở: A Great Marketing Textbook",
      "summary": "Giáo trình marketing tiếng Anh đọc miễn phí, có chương riêng về định vị, thương hiệu, bao bì và giá.",
      "contentText": "Giáo trình [A Great Marketing Textbook](https://pressbooks.pub/agreatmarketingtextbook/part/module-branding/) đọc miễn phí trên mạng, bằng tiếng Anh, phát hành theo giấy phép Creative Commons Attribution 4.0 trừ khi có ghi chú khác. Chương 8 nói về định vị, Chương 9 về thương hiệu, Chương 11 về giá. Ví dụ trong sách chủ yếu là của Mỹ. Hãy đọc mục được gợi ý ở cuối mỗi chương của khóa.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://mst.gov.vn/luat-so-huu-tri-tue-sua-doi-nam-2025-hoan-thien-the-che-tang-hieu-qua-bao-ho-quyen-so-huu-cong-nghiep-197260413093811375.htm",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i00_law",
      "moduleId": "brd_m00",
      "itemType": "DOCUMENT",
      "title": "Tài liệu mở: Điểm mới về sở hữu công nghiệp từ 1/4/2026",
      "summary": "Bài viết tiếng Việt của Bộ Khoa học và Công nghệ về thời hạn công bố, phản đối và thẩm định nhãn hiệu.",
      "contentText": "Bài viết [Luật Sở hữu trí tuệ sửa đổi năm 2025](https://mst.gov.vn/luat-so-huu-tri-tue-sua-doi-nam-2025-hoan-thien-the-che-tang-hieu-qua-bao-ho-quyen-so-huu-cong-nghiep-197260413093811375.htm) trên Cổng thông tin của Bộ Khoa học và Công nghệ, tháng 4/2026. Hãy đọc cùng Bài 3.3 trước khi góp ý về nhãn hiệu cho một doanh nghiệp. Quy định có thể đổi, nên khi làm thật hãy hỏi Cục Sở hữu trí tuệ.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=sQLlPC_alT8",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i01_art",
      "moduleId": "brd_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Thương hiệu là gì, khi tháo logo ra thì còn lại gì?",
      "summary": "Phân biệt sản phẩm, nhãn hiệu và thương hiệu, nhận ra các loại thương hiệu.",
      "contentText": "> Câu hỏi của bài: **hai chiếc áo thun may cùng xưởng, cùng loại vải. Chiếc không in gì bán 120.000 đồng, chiếc có logo bán 350.000 đồng. Khách trả thêm 230.000 đồng cho điều gì?**\n\nHọc xong bài này, bạn phân biệt được sản phẩm, nhãn hiệu, thương hiệu và chỉ ra thương hiệu nằm ở đâu *(CLO1, CLO6)*.\n\n## 1. Ba khái niệm hay bị nhầm\n\n**Sản phẩm** là thứ doanh nghiệp làm ra để đáp ứng một nhu cầu: chiếc áo, ly cà phê, chuyến bay.\n\n**Nhãn hiệu** là khái niệm pháp lý. Luật Sở hữu trí tuệ định nghĩa nhãn hiệu là dấu hiệu dùng để phân biệt hàng hóa, dịch vụ của các tổ chức, cá nhân khác nhau. Nhãn hiệu có thể đăng ký, mua bán và kiện khi bị xâm phạm.\n\n**Thương hiệu** là toàn bộ những gì khách hàng **biết, nghĩ, cảm thấy và mong đợi** khi gặp một cái tên. Luật Sở hữu trí tuệ không định nghĩa từ \"thương hiệu\". Đây là khái niệm của quản trị và marketing.\n\n| | Sản phẩm | Nhãn hiệu | Thương hiệu |\n| :--- | :--- | :--- | :--- |\n| Nằm ở đâu? | Trong nhà máy, trên kệ | Trong hồ sơ đăng ký | Trong đầu khách hàng |\n| Ai tạo ra? | Bộ phận sản xuất | Doanh nghiệp nộp đơn, nhà nước cấp giấy | Mọi lần khách gặp doanh nghiệp |\n| Mất đi khi nào? | Dùng hết, lỗi thời | Hết hạn, bị hủy | Khách quên hoặc không còn tin |\n| Đối thủ chép được không? | Thường được | Bị luật ngăn | Rất khó |\n\nĐó là câu trả lời cho câu hỏi đầu bài. Vải và công may giống nhau, nên khoản 230.000 đồng không mua vải. Nó mua **sự yên tâm, ý nghĩa và cảm giác thuộc về** mà cái tên mang lại. Tháo logo ra, chiếc áo trở lại là sản phẩm.\n\n> [!EXAMPLE] Ví dụ 1: Thử nghiệm che tên (số liệu giả định)\n> **Một nhãn trà đóng chai** mời 200 người uống hai loại trà.\n> **Lần 1, che nhãn:** 90 người chọn trà của hãng, tức 45%.\n> **Lần 2, để lộ nhãn:** 124 người chọn trà của hãng, tức 62%.\n> **Phần do thương hiệu:** 62 − 45 = 17 điểm phần trăm.\n> **Cách đọc:** vị trà chưa thắng, cái tên đã kéo thêm người. Hãng nên cải thiện vị, vì thương hiệu không che được mãi một sản phẩm kém.\n\n## 2. Thương hiệu gồm những gì?\n\n- **Phần nhìn, nghe thấy được:** tên gọi, logo, màu, khẩu hiệu, bao bì, âm thanh.\n- **Phần trải nghiệm:** chất lượng, thái độ phục vụ, cách giải quyết khiếu nại.\n- **Phần trong tâm trí:** liên tưởng, cảm xúc, lòng tin.\n\nPhần đầu có thể thuê người thiết kế trong vài tuần. Hai phần sau phải tích lũy bằng việc **giữ lời hứa nhiều lần**. Vì vậy, có thể nói ngắn gọn: thương hiệu là một lời hứa được giữ.\n\n## 3. Các loại thương hiệu\n\n| Loại | Đặc điểm | Ví dụ dễ gặp |\n| :--- | :--- | :--- |\n| Thương hiệu sản phẩm | Gắn với một món hàng cụ thể | Một nhãn nước mắm, một dòng mì |\n| Thương hiệu dịch vụ | Phụ thuộc nhiều vào con người | Ngân hàng, hãng bay, phòng khám |\n| Thương hiệu doanh nghiệp | Tên công ty đứng sau mọi thứ | Tập đoàn viễn thông, công ty sữa |\n| Thương hiệu cá nhân | Gắn với uy tín một người | Nghệ sĩ, chuyên gia |\n| Thương hiệu địa phương | Gắn với một nơi | Đặc sản, điểm du lịch |\n| Nhãn hàng riêng | Do nhà bán lẻ sở hữu | Khăn giấy mang tên siêu thị |\n\nMột công ty có thể có nhiều loại cùng lúc. Chương 5 nói về cách sắp xếp chúng.\n\n> [!EXAMPLE] Ví dụ 2: Cùng một quán phở, ba câu trả lời\n> **Sản phẩm:** tô phở bò 55.000 đồng.\n> **Nhãn hiệu:** tên quán và hình chiếc tô đã nộp đơn đăng ký cho dịch vụ ăn uống.\n> **Thương hiệu:** \"Quán này nước trong, đi sớm là có chỗ, cô chủ nhớ mặt khách.\" Đó là lời của khách, không phải lời của quán.\n> **Kiểm tra nhanh:** hỏi 10 khách \"nhắc đến quán, anh chị nghĩ đến điều gì đầu tiên?\". Nếu 7 người nói cùng một ý thì quán đã có thương hiệu rõ. Nếu 10 người nói 10 ý thì quán mới chỉ có tên.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=gboouzuLkR4",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i01_art2",
      "moduleId": "brd_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Thương hiệu làm được việc gì cho khách và cho doanh nghiệp?",
      "summary": "Hiểu vai trò, chức năng của thương hiệu và cách tính giá trị mà nó mang lại.",
      "contentText": "> Câu hỏi của bài: **chi tiền xây dựng thương hiệu là chi phí hay là đầu tư?**\n\nHọc xong bài này, bạn giải thích được lợi ích của thương hiệu cho khách hàng, doanh nghiệp, xã hội và tính được phần lợi nhuận do thương hiệu mang lại *(CLO1, CLO6)*.\n\n## 1. Bốn chức năng của thương hiệu\n\n1. **Nhận biết và phân biệt.** Khách tìm lại đúng món đã thích giữa hàng trăm món.\n2. **Thông tin và chỉ dẫn.** Cái tên cho biết nguồn gốc, công dụng, mức chất lượng và nhóm người dùng.\n3. **Tạo cảm nhận và lòng tin.** Khách bớt lo mua nhầm.\n4. **Kinh tế.** Thương hiệu tạo doanh thu, có thể cho thuê, góp vốn, chuyển nhượng.\n\nBa chức năng đầu phục vụ khách. Chức năng thứ tư là kết quả của ba chức năng đó.\n\n## 2. Vai trò với khách hàng\n\n- **Tiết kiệm thời gian:** mua dầu gội quen chỉ mất vài giây.\n- **Giảm rủi ro:** về sức khỏe, tiền bạc, hiệu quả và cả thể diện.\n- **Thể hiện bản thân:** đồ dùng nói một phần về người dùng.\n- **Có nơi chịu trách nhiệm:** hàng có tên thì biết khiếu nại với ai.\n\nVai trò này lớn nhất khi khách **khó đánh giá trước khi mua**: thuốc, sữa trẻ em, khóa học, bảo hiểm. Với món rẻ và dễ so sánh, vai trò của thương hiệu nhỏ hơn.\n\n## 3. Vai trò với doanh nghiệp\n\n- **Bán được giá hơn** so với món tương đương.\n- **Bán đều hơn** vì khách quay lại.\n- **Dễ ra món mới** vì khách sẵn lòng thử.\n- **Có tiếng nói hơn** với nhà phân phối và đối tác.\n- **Dễ tuyển người** và giữ người.\n- **Có đệm khi gặp sự cố:** khách tin sẽ cho doanh nghiệp thời gian giải thích. Đệm này có hạn, không phải giấy miễn lỗi.\n\n> [!EXAMPLE] Ví dụ 1: Phần lãi do thương hiệu mang lại (số liệu giả định)\n> **Hai nhãn nước rửa chén** cùng chất lượng, cùng giá vốn 18.000 đồng một chai.\n> **Nhãn ít người biết:** giá bán 24.000 đồng, bán 50.000 chai mỗi tháng. Lãi góp 6.000 × 50.000 = 300 triệu đồng.\n> **Nhãn mạnh:** giá bán 29.000 đồng, bán 80.000 chai. Lãi góp 11.000 × 80.000 = 880 triệu đồng.\n> **Phần chênh lệch:** 880 − 300 = 580 triệu đồng mỗi tháng.\n> **Nhãn mạnh chi 350 triệu đồng** mỗi tháng cho quảng bá. Còn lại 580 − 350 = 230 triệu đồng.\n> **Kết luận:** thương hiệu tạo thêm 230 triệu đồng mỗi tháng sau khi trừ tiền xây dựng.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Về kế toán, tiền quảng cáo thường ghi vào chi phí trong kỳ. Về quản trị, nó là **đầu tư** nếu tạo ra dòng tiền ở các kỳ sau, và là **lãng phí** nếu ngừng chi là khách quên ngay.\n\n## 4. Vai trò với xã hội\n\nThương hiệu tốt thúc đẩy doanh nghiệp giữ chất lượng, tạo việc làm và làm người mua tự hào về hàng trong nước. Mặt trái cũng có: tạo áp lực phải mua đồ đắt tiền, quảng cáo quá lời, hoặc dùng cái tên lớn để che hàng kém.\n\n> [!TIP] Góc nhìn Việt Nam\n> Trong báo cáo Vietnam 100 năm 2026 của Brand Finance, tổng giá trị 100 thương hiệu dẫn đầu là **43 tỷ USD**, tăng 11%. Viettel đứng đầu về **giá trị** với 7,9 tỷ USD, tiếp theo là Vinamilk 2,6 tỷ USD và Vietcombank 2,5 tỷ USD. Nhưng đứng đầu về **sức mạnh** lại là Bảo Việt, đạt 96 trên 100 điểm, dù không nằm trong 10 thương hiệu giá trị nhất. Giá trị trả lời \"đáng bao nhiêu tiền\", sức mạnh trả lời \"khách tin và chọn đến đâu\". Bài 5.3 sẽ tính cả hai.\n> Nguồn: [Tuổi Trẻ, tháng 7/2026](https://tuoitre.vn/brand-finance-xep-hang-gia-tri-thuong-hieu-viettel-dat-79-ti-usd-vietjet-cung-tang-truong-phi-ma-100260702145945704.htm) và [VietnamFinance, tháng 7/2026](https://vietnamfinance.vn/top-10-thuong-hieu-gia-tri-nhat-viet-nam-nam-2026-d147040.html)\n\n> [!EXAMPLE] Ví dụ 2: Khi nào thương hiệu đáng tiền nhất?\n> **Chấm mức rủi ro khách cảm nhận** từ 1 đến 5 cho ba món: ốc vít, sữa bột trẻ em, khóa học ngoại ngữ.\n> **Ốc vít:** rủi ro sức khỏe 1, tiền 1, kết quả 2. Tổng 4 trên 15.\n> **Khóa học ngoại ngữ:** 1, 4, 5. Tổng 10 trên 15.\n> **Sữa bột trẻ em:** 5, 4, 4. Tổng 13 trên 15.\n> **Cách dùng:** món có tổng càng cao thì càng nên đầu tư vào bằng chứng, chứng nhận và lời kể của người dùng. Với ốc vít, giao nhanh và giá rõ ràng quan trọng hơn.",
      "config": {},
      "estimatedMinutes": 24,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=VLDfadSQ3jM",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i01_art3",
      "moduleId": "brd_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Quản trị thương hiệu là làm những việc gì?",
      "summary": "Nắm quy trình quản trị thương hiệu, người chịu trách nhiệm và những thách thức hiện nay.",
      "contentText": "> Câu hỏi của bài: **logo đẹp, quảng cáo hay, nhưng tổng đài để khách chờ 40 phút. Ai đang làm hỏng thương hiệu?**\n\nHọc xong bài này, bạn kể được bốn bước quản trị thương hiệu và xử lý được bốn thách thức thường gặp *(CLO1, CLO4, CLO6)*.\n\n## 1. Quản trị thương hiệu là gì?\n\n**Quản trị thương hiệu** là quá trình lập kế hoạch, thực hiện, đo lường và điều chỉnh mọi hoạt động để thương hiệu có **ý nghĩa rõ ràng và giá trị tăng dần** trong tâm trí khách hàng.\n\n| Bước | Câu hỏi cần trả lời | Học ở đâu? |\n| :--- | :--- | :--- |\n| 1. Xác định và định vị | Ta muốn được nhớ đến vì điều gì? | Chương 2 |\n| 2. Thiết kế nhận diện và chương trình marketing | Khách nhận ra và trải nghiệm điều đó bằng cách nào? | Chương 3 và 4 |\n| 3. Đo lường | Khách có thật sự nghĩ như ta muốn không? | Chương 5 |\n| 4. Duy trì, mở rộng, làm mới | Làm gì để thương hiệu lớn lên mà không loãng? | Chương 2 và 5 |\n\nBốn bước này lặp lại. Kết quả đo ở bước 3 cho biết cần quay về bước nào.\n\n**Quản trị thương hiệu khác marketing ở đâu?** Marketing tạo nhu cầu và bán hàng trong từng chiến dịch. Quản trị thương hiệu giữ cho các chiến dịch **cùng kể một câu chuyện** qua nhiều năm. Hai việc cần nhau.\n\n## 2. Ai chịu trách nhiệm?\n\nNgười quản lý thương hiệu (brand manager) lập kế hoạch và điều phối. Nhưng khách không gặp người này. Khách gặp nhân viên bán hàng, người giao hàng, tổng đài, ứng dụng và hóa đơn.\n\n> [!EXAMPLE] Ví dụ 1: Đo điểm yếu trên hành trình khách (số liệu giả định)\n> **Một chuỗi giặt ủi hứa \"nhanh và chu đáo\".** Nhóm khảo sát 100 khách, chấm từng điểm chạm từ 1 đến 5.\n> **Quảng cáo:** 4,6. **Đặt lịch trên ứng dụng:** 4,2. **Nhận đồ tại nhà:** 4,0. **Tổng đài:** 2,1.\n> **Điểm trung bình:** (4,6 + 4,2 + 4,0 + 2,1) chia 4 = 14,9 chia 4, khoảng 3,7.\n> **Điểm trung bình che mất vấn đề.** 35 khách từng gọi tổng đài, 21 người trong số đó nói sẽ không dùng nữa, tức 60%.\n> **Quyết định:** chuyển 80 triệu đồng từ quảng cáo sang thêm người trực tổng đài.\n\nĐó là câu trả lời cho câu hỏi đầu bài: không phải một người, mà là **khoảng cách giữa lời hứa và trải nghiệm**. Tổng đài cũng là một phần của thương hiệu, nên người quản lý thương hiệu phải có tiếng nói ở đó.\n\n## 3. Bốn thách thức hiện nay\n\n| Thách thức | Biểu hiện | Cách ứng phó |\n| :--- | :--- | :--- |\n| Khách biết nhiều và so sánh nhanh | Đọc đánh giá, so giá trong vài phút | Nói thật, đưa bằng chứng kiểm tra được |\n| Quá nhiều kênh | Thông điệp lệch nhau giữa cửa hàng, mạng xã hội, sàn bán hàng | Bộ quy chuẩn chung, một người duyệt |\n| Áp lực doanh số ngắn hạn | Giảm giá liên tục, khách chỉ mua khi có khuyến mãi | Đặt cả chỉ tiêu thương hiệu lẫn chỉ tiêu bán hàng |\n| Hàng giả và nội dung giả | Trang giả, sản phẩm nhái, ảnh ghép | Đăng ký nhãn hiệu, theo dõi, có kênh báo cáo |\n\nNgoài ra, một sai sót nhỏ có thể lan rộng trong vài giờ. Doanh nghiệp cần **chuẩn bị trước** ai được phát ngôn, xin lỗi thế nào và khắc phục ra sao.\n\n> [!EXAMPLE] Ví dụ 2: Cái giá của giảm giá liên tục (số liệu giả định)\n> **Nhãn dầu gội** bán 100.000 đồng, giá vốn 60.000 đồng, mỗi tháng 10.000 chai. Lãi góp 40.000 × 10.000 = 400 triệu đồng.\n> **Tháng giảm 20%:** giá 80.000 đồng, bán 16.000 chai. Lãi góp 20.000 × 16.000 = 320 triệu đồng.\n> **Tháng sau trở về giá cũ:** khách đã mua trữ và chờ giảm tiếp, chỉ bán 7.000 chai. Lãi góp 280 triệu đồng.\n> **Hai tháng có giảm giá:** 320 + 280 = 600 triệu đồng. **Hai tháng không giảm:** 800 triệu đồng.\n> **Bài học:** số chai tháng đầu tăng 60% trông rất đẹp, nhưng hãng mất 200 triệu đồng và dạy khách rằng giá thật là 80.000 đồng.\n\n## 4. Giữ lâu dài và giữ trách nhiệm\n\nThương hiệu bền khi ba điều sau khớp nhau: **điều ta nói, điều ta làm và điều khách kể lại**. Khi có xung đột, hãy sửa việc làm trước rồi mới sửa lời nói. Đừng quảng cáo \"xanh\", \"sạch\" hay \"số một\" nếu không có bằng chứng.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Viết \"thương hiệu là logo\".** Logo chỉ là một dấu hiệu nhận diện.\n> **Dùng lẫn nhãn hiệu và thương hiệu.** Nhãn hiệu là khái niệm pháp lý, thương hiệu nằm trong tâm trí khách.\n> **Coi giá trị và sức mạnh là một.** Thương hiệu lớn chưa chắc được tin nhất.\n> **Chỉ giao việc cho phòng marketing.** Mọi điểm chạm đều tạo ra thương hiệu.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Che tên, 40% người thử chọn sữa của hãng. Để lộ tên, 58% chọn. Phần do thương hiệu là bao nhiêu? Điều đó gợi ý gì về sản phẩm?\n2. Nhãn A giá 45.000 đồng, giá vốn 30.000 đồng, bán 20.000 hộp. Nhãn B giá 38.000 đồng, giá vốn 30.000 đồng, bán 25.000 hộp. Lãi góp của hai nhãn chênh nhau bao nhiêu?\n3. Chọn một cửa hàng gần nhà. Hỏi 5 người xem họ nghĩ đến điều gì đầu tiên. Cửa hàng đã có thương hiệu rõ chưa?\n\n*Đáp án: (1) 58 − 40 = 18 điểm phần trăm, sản phẩm chưa phải là lý do chính để chọn nên cần cải thiện. (2) A: 15.000 × 20.000 = 300 triệu đồng. B: 8.000 × 25.000 = 200 triệu đồng. Chênh 100 triệu đồng. (3) Câu mở, hãy đếm số người nói cùng một ý.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [A Great Marketing Textbook, mục Types of Brands: các loại thương hiệu](https://pressbooks.pub/agreatmarketingtextbook/chapter/reading-types-of-brands/).\n- [A Great Marketing Textbook, mục Brand Equity: tài sản thương hiệu](https://pressbooks.pub/agreatmarketingtextbook/chapter/reading-brand-equity/).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i01_fc",
      "moduleId": "brd_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Tổng quan về quản trị thương hiệu (7 thẻ)",
      "summary": "Ghi nhớ khái niệm, chức năng, vai trò, quy trình và thách thức của quản trị thương hiệu.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "brd_fc01_1",
            "front": "Thương hiệu là gì?",
            "back": "Toàn bộ những gì khách hàng biết, nghĩ, cảm thấy và mong đợi khi gặp một cái tên."
          },
          {
            "id": "brd_fc01_2",
            "front": "Nhãn hiệu là gì theo Luật Sở hữu trí tuệ?",
            "back": "Dấu hiệu dùng để phân biệt hàng hóa, dịch vụ của các tổ chức, cá nhân khác nhau."
          },
          {
            "id": "brd_fc01_3",
            "front": "Bốn chức năng của thương hiệu?",
            "back": "Nhận biết và phân biệt, thông tin và chỉ dẫn, tạo cảm nhận và lòng tin, kinh tế."
          },
          {
            "id": "brd_fc01_4",
            "front": "Khi nào thương hiệu quan trọng nhất với khách?",
            "back": "Khi khách khó đánh giá sản phẩm trước khi mua và rủi ro cảm nhận cao."
          },
          {
            "id": "brd_fc01_5",
            "front": "Bốn bước quản trị thương hiệu?",
            "back": "Xác định và định vị, thiết kế nhận diện và marketing, đo lường, duy trì và mở rộng."
          },
          {
            "id": "brd_fc01_6",
            "front": "Điểm chạm là gì?",
            "back": "Mọi lần khách gặp thương hiệu, từ quảng cáo đến tổng đài và hóa đơn."
          },
          {
            "id": "brd_fc01_7",
            "front": "Vì sao giảm giá liên tục hại thương hiệu?",
            "back": "Khách chờ khuyến mãi, coi giá giảm là giá thật và lãi góp giảm."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i01_quiz",
      "moduleId": "brd_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Tổng quan về quản trị thương hiệu (8 câu • 12 phút)",
      "summary": "Kiểm tra khái niệm, chức năng, vai trò, quy trình và thách thức của quản trị thương hiệu.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "brd_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Phát biểu nào phân biệt đúng nhãn hiệu và thương hiệu?",
            "options": [
              {
                "id": "a",
                "text": "Hai từ có nghĩa giống hệt nhau trong luật"
              },
              {
                "id": "b",
                "text": "Nhãn hiệu là khái niệm pháp lý, thương hiệu nằm trong tâm trí khách hàng"
              },
              {
                "id": "c",
                "text": "Thương hiệu phải đăng ký thì mới tồn tại"
              },
              {
                "id": "d",
                "text": "Nhãn hiệu là cảm xúc của khách"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Luật định nghĩa nhãn hiệu là dấu hiệu phân biệt hàng hóa, dịch vụ. Thương hiệu rộng hơn và do khách cảm nhận.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "brd_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Khăn giấy mang tên một chuỗi siêu thị thuộc loại nào?",
            "options": [
              {
                "id": "a",
                "text": "Thương hiệu cá nhân"
              },
              {
                "id": "b",
                "text": "Thương hiệu địa phương"
              },
              {
                "id": "c",
                "text": "Thương hiệu dịch vụ y tế"
              },
              {
                "id": "d",
                "text": "Nhãn hàng riêng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nhãn hàng riêng do nhà bán lẻ sở hữu và bán trong hệ thống của mình.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "brd_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Thử che tên, 38% người chọn bánh của hãng. Để lộ tên, 55% chọn. Phần do thương hiệu là:",
            "options": [
              {
                "id": "a",
                "text": "17 điểm phần trăm"
              },
              {
                "id": "b",
                "text": "55 điểm phần trăm"
              },
              {
                "id": "c",
                "text": "38 điểm phần trăm"
              },
              {
                "id": "d",
                "text": "93 điểm phần trăm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lấy tỷ lệ khi lộ tên trừ tỷ lệ khi che tên: 55 − 38 = 17 điểm phần trăm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "brd_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao thương hiệu có vai trò lớn với sữa bột trẻ em hơn với ốc vít?",
            "options": [
              {
                "id": "a",
                "text": "Vì sữa bột luôn rẻ hơn"
              },
              {
                "id": "b",
                "text": "Vì ốc vít không có nhà sản xuất"
              },
              {
                "id": "c",
                "text": "Vì khách thấy rủi ro cao và khó đánh giá trước khi mua"
              },
              {
                "id": "d",
                "text": "Vì sữa bột không cần giấy tờ"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Rủi ro cảm nhận càng cao thì khách càng dựa vào cái tên đáng tin.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "brd_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Nhãn mạnh lãi góp 720 triệu đồng mỗi tháng và chi 260 triệu đồng quảng bá. Nhãn yếu cùng chất lượng lãi góp 340 triệu đồng, không quảng bá. Phần thương hiệu tạo thêm sau khi trừ tiền quảng bá là:",
            "options": [
              {
                "id": "a",
                "text": "380 triệu đồng"
              },
              {
                "id": "b",
                "text": "120 triệu đồng"
              },
              {
                "id": "c",
                "text": "460 triệu đồng"
              },
              {
                "id": "d",
                "text": "Âm 80 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chênh lệch lãi góp 720 − 340 = 380 triệu đồng. Trừ 260 còn 120 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "brd_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Thương hiệu A có giá trị 2 tỷ USD, thương hiệu B có 0,3 tỷ USD nhưng điểm sức mạnh cao hơn. Cách hiểu đúng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Một trong hai số liệu chắc chắn sai"
              },
              {
                "id": "b",
                "text": "B có doanh thu lớn hơn A"
              },
              {
                "id": "c",
                "text": "A được khách tin hơn B"
              },
              {
                "id": "d",
                "text": "Giá trị và sức mạnh đo hai điều khác nhau"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Giá trị tính bằng tiền và phụ thuộc quy mô kinh doanh. Sức mạnh so mức độ khách biết, tin và chọn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "brd_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Khách chờ tổng đài 40 phút dù quảng cáo rất hay. Người quản lý thương hiệu nên làm gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Phối hợp với bộ phận tổng đài để rút ngắn thời gian chờ"
              },
              {
                "id": "b",
                "text": "Tăng tiền quảng cáo để át lời chê"
              },
              {
                "id": "c",
                "text": "Coi đó là việc của bộ phận khác"
              },
              {
                "id": "d",
                "text": "Đổi màu logo"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khoảng cách giữa lời hứa và trải nghiệm làm hỏng thương hiệu. Phải sửa trải nghiệm trước.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "brd_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Bước đầu tiên của quản trị thương hiệu là gì?",
            "options": [
              {
                "id": "a",
                "text": "Mua quảng cáo"
              },
              {
                "id": "b",
                "text": "Đo lường sự hài lòng"
              },
              {
                "id": "c",
                "text": "Xác định và định vị thương hiệu"
              },
              {
                "id": "d",
                "text": "Mở rộng sang ngành khác"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Phải biết muốn được nhớ đến vì điều gì thì các bước sau mới có hướng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=03KR6oHPSLo",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i02_art",
      "moduleId": "brd_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Vì sao khách nhớ bạn vì một điều, không phải mười điều?",
      "summary": "Hiểu vai trò của định vị và đi qua quy trình định vị sáu bước.",
      "contentText": "> Câu hỏi của bài: **quán trà của bạn ngon, rẻ, đẹp, nhanh, sạch, thân thiện. Vì sao khách vẫn không nhớ quán?**\n\nHọc xong bài này, bạn giải thích được vai trò của định vị và làm được sáu bước định vị cho một thương hiệu *(CLO2, CLO6)*.\n\n## 1. Định vị là gì và giúp được gì?\n\n**Định vị thương hiệu** là việc thiết kế lời hứa và hình ảnh của thương hiệu để nó chiếm **một chỗ riêng, có ý nghĩa** trong tâm trí khách hàng mục tiêu, so với các lựa chọn khác.\n\nĐịnh vị có bốn vai trò:\n\n- **Giúp khách chọn nhanh:** \"cần món này thì nghĩ đến nhãn này\".\n- **Định hướng nội bộ:** biết việc nào nên làm, việc nào nên từ chối.\n- **Tạo khác biệt** để không phải cạnh tranh chỉ bằng giá.\n- **Làm gốc cho nhận diện và marketing:** logo, giá, kênh bán đều dựa vào định vị.\n\nĐó là câu trả lời cho câu hỏi đầu bài: nói sáu điều thì khách không giữ được điều nào. Đối thủ nào cũng nói \"ngon, rẻ, sạch\". Muốn được nhớ, quán phải chọn **một** điều quan trọng với khách mà mình làm tốt hơn.\n\n## 2. Quy trình định vị sáu bước\n\n1. **Chọn thị trường mục tiêu.** Chia thị trường thành nhóm, chọn nhóm mà ta phục vụ tốt và đủ lớn.\n2. **Hiểu khách.** Họ cần gì, đang khó chịu điều gì, dùng tiêu chí nào để chọn?\n3. **Nhìn đối thủ.** Trong mắt khách, ai là lựa chọn thay thế và đang chiếm chỗ nào?\n4. **Tìm điểm tương đồng và điểm khác biệt.**\n5. **Chọn và viết câu định vị.** Bài 2.2 hướng dẫn cách viết.\n6. **Thực hiện, kiểm tra, điều chỉnh.** Hỏi khách xem họ có hiểu như ta muốn không.\n\nHãy làm lần lượt. Nhiều nhóm bắt đầu từ bước 5, viết một câu thật hay rồi mới đi tìm khách phù hợp với nó.\n\n## 3. Điểm tương đồng và điểm khác biệt\n\n- **Điểm tương đồng (points of parity)** là điều kiện tối thiểu để khách coi ta là một lựa chọn. Quán ăn phải sạch, ứng dụng ngân hàng phải an toàn. Thiếu thì bị loại, có thì chưa được chọn.\n- **Điểm khác biệt (points of difference)** là lý do để chọn ta thay vì người khác.\n\nMột điểm khác biệt tốt phải qua ba câu hỏi: khách có **cần** không, ta có **làm được** không, đối thủ có **chưa làm** hoặc khó chép không?\n\n> [!EXAMPLE] Ví dụ 1: Chọn điểm khác biệt bằng bảng điểm (số liệu giả định)\n> **Một tiệm bánh mì** có ba ý tưởng. Nhóm chấm từ 1 đến 5 cho ba tiêu chí rồi nhân lại.\n> **Giá rẻ nhất:** khách cần 4, ta làm được 2, khó chép 1. Tích 4 × 2 × 1 = 8.\n> **Bánh nướng lại nóng giòn trong 3 phút:** 5, 4, 3. Tích 60.\n> **Bao bì in thơ:** 2, 5, 2. Tích 20.\n> **Chọn:** nóng giòn trong 3 phút.\n> **Vì sao nhân, không cộng?** Chỉ một tiêu chí quá thấp cũng đủ làm hỏng ý tưởng. Phép nhân cho thấy điều đó rõ hơn.\n\n## 4. Chọn nhóm khách trước khi chọn lời nói\n\n> [!EXAMPLE] Ví dụ 2: Nhóm khách nào đáng chọn? (số liệu giả định)\n> **Hãng ba lô** xem xét ba nhóm, mỗi nhóm có số khách, lãi góp mỗi chiếc và tỷ lệ dự kiến mua.\n> **Học sinh:** 40.000 người, 2% mua, lãi góp 90.000 đồng. Bằng 800 chiếc, 72 triệu đồng.\n> **Nhân viên văn phòng đi xe máy:** 25.000 người, 4% mua, lãi góp 220.000 đồng. Bằng 1.000 chiếc, 220 triệu đồng.\n> **Người leo núi:** 3.000 người, 8% mua, lãi góp 350.000 đồng. Bằng 240 chiếc, 84 triệu đồng.\n> **Chọn nhóm văn phòng.** Họ cần chống mưa và chống va đập máy tính, là việc hãng làm được.\n> **Lưu ý:** tỷ lệ mua là giả định, nên phải bán thử trước khi đặt hàng loạt.",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=X8cD7y4pJFs",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i02_art2",
      "moduleId": "brd_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Đứng ở đâu trên bản đồ và nói thế nào cho gọn?",
      "summary": "So sánh các chiến lược định vị, dùng bản đồ định vị, chìa khóa thương hiệu và viết câu định vị.",
      "contentText": "> Câu hỏi của bài: **bản đồ cho thấy có một chỗ trống, chưa ai chiếm. Đó là cơ hội hay là cái bẫy?**\n\nHọc xong bài này, bạn chọn được chiến lược định vị, vẽ được bản đồ và viết được câu định vị *(CLO2, CLO4)*.\n\n## 1. Các chiến lược định vị\n\n| Chiến lược | Dựa vào điều gì? | Hợp khi nào? | Rủi ro |\n| :--- | :--- | :--- | :--- |\n| Theo thuộc tính, lợi ích | Một công dụng nổi bật | Có công dụng kiểm chứng được | Đối thủ chép công dụng |\n| Theo chất lượng và giá | Cao cấp, hoặc tốt trong tầm giá | Kiểm soát được chi phí | Kẹt ở giữa, không rẻ cũng không sang |\n| Theo tình huống dùng | Lúc nào, để làm gì | Có thói quen rõ | Bị đóng khung vào một dịp |\n| Theo người dùng | Dành cho ai | Nhóm có bản sắc riêng | Người ngoài nhóm thấy không hợp |\n| Theo cảm xúc, giá trị | Tinh thần, lối sống | Sản phẩm khá giống nhau | Dễ sáo rỗng nếu việc làm không khớp |\n| So với đối thủ | Khác với người dẫn đầu | Người dẫn đầu quá quen thuộc | Nhắc tên đối thủ có thể vi phạm quy định |\n\nCó thể kết hợp **một** lý do lý trí với **một** lý do cảm xúc. Nhiều hơn thì lại quay về bệnh \"mười điều\".\n\n## 2. Bản đồ định vị\n\n**Bản đồ định vị** (perceptual map) đặt các thương hiệu lên hai trục theo **cảm nhận của khách**, không theo ý của doanh nghiệp.\n\nCách làm:\n\n1. Hỏi khách tiêu chí nào quan trọng nhất. Chọn hai tiêu chí **khác nhau thật sự**. Giá và chất lượng thường đi cùng nhau nên bản đồ sẽ thành một đường chéo.\n2. Nhờ ít nhất 30 người chấm từng thương hiệu từ 1 đến 10.\n3. Lấy trung bình, đặt lên bản đồ.\n4. Tìm chỗ trống và hỏi: có khách nào muốn đứng ở đó không?\n\n> [!EXAMPLE] Ví dụ 1: Đọc bản đồ quán cà phê học bài (số liệu giả định)\n> **Trục ngang:** yên tĩnh. **Trục dọc:** đi lại thuận tiện. Điểm trung bình của 40 sinh viên:\n> **Quán A:** yên tĩnh 3, thuận tiện 9. **Quán B:** 8 và 3. **Quán C:** 4 và 8. **Quán D:** 2 và 2.\n> **Chỗ trống:** vừa yên tĩnh vừa thuận tiện.\n> **Kiểm tra nhu cầu:** 26 trên 40 người nói sẽ đến ít nhất 2 lần mỗi tuần nếu có quán như vậy, tức 65%.\n> **Kiểm tra khả thi:** mặt bằng gần trường giá 35 triệu đồng mỗi tháng, tính ra vẫn có lãi nếu mỗi khách trả 40.000 đồng.\n> **Kết luận:** chỗ trống này là cơ hội, vì có người cần và quán làm được.\n\nĐó là câu trả lời cho câu hỏi đầu bài: chỗ trống chỉ là cơ hội khi **có khách cần và ta làm được**. Góc \"ồn ào và khó đi\" cũng còn trống, nhưng không ai muốn đến.\n\n## 3. Mô hình chìa khóa thương hiệu\n\n**Chìa khóa thương hiệu** (brand key) là mô hình tóm tắt định vị trên một trang. Có nhiều phiên bản. Khóa này dùng tám ô:\n\n1. **Môi trường cạnh tranh:** khách so ta với ai?\n2. **Khách mục tiêu:** người cụ thể, không phải \"mọi người\".\n3. **Sự thật ngầm hiểu (insight):** điều khách cảm thấy nhưng ít nói ra.\n4. **Lợi ích:** lý trí và cảm xúc.\n5. **Giá trị và tính cách:** nếu là người thì là người thế nào?\n6. **Lý do để tin:** bằng chứng.\n7. **Điểm khác biệt:** một câu.\n8. **Tinh túy:** hai đến bốn từ.\n\nCác ô phải **khớp nhau**. Lợi ích là \"an tâm\" mà không có lý do để tin thì chìa khóa không mở được cửa.\n\n## 4. Câu định vị\n\nMẫu câu: *Với [khách mục tiêu] đang [nhu cầu], [thương hiệu] là [loại sản phẩm] mang đến [lợi ích khác biệt], vì [lý do để tin].*\n\n> [!EXAMPLE] Ví dụ 2: Sửa một câu định vị\n> **Bản đầu:** \"Chúng tôi là quán cà phê chất lượng cao, giá tốt, phục vụ tận tâm cho mọi người.\"\n> **Lỗi:** khách là mọi người, không có khác biệt, không có bằng chứng.\n> **Bản sửa:** \"Với sinh viên cần một chỗ tập trung giữa hai buổi học, quán Lặng là quán cà phê gần trường giúp bạn học yên suốt 3 giờ, vì có khu không nói chuyện, mỗi bàn một ổ điện và tối đa 40 chỗ.\"\n> **Thử nghiệm che tên:** thay tên quán bằng tên đối thủ. Nếu câu vẫn đúng thì chưa đủ khác biệt. Ở đây đối thủ không có khu không nói chuyện, nên câu đạt.\n\nCâu định vị dùng **trong nội bộ**. Khẩu hiệu là câu nói với khách, ngắn hơn và có cảm xúc hơn.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=dxAhckhKmrE",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i02_art3",
      "moduleId": "brd_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Khi nào nên đổi chỗ đứng, đổi đến đâu?",
      "summary": "Nhận ra dấu hiệu cần tái định vị, chọn mức thay đổi và tính rủi ro.",
      "contentText": "> Câu hỏi của bài: **doanh số đứng yên hai năm. Đổi logo có cứu được không?**\n\nHọc xong bài này, bạn phân biệt được tái định vị với làm mới nhận diện và quyết định được khi nào nên đổi *(CLO2, CLO6)*.\n\n## 1. Tái định vị là gì?\n\n**Tái định vị** là thay đổi chỗ đứng của thương hiệu trong tâm trí khách: đổi khách mục tiêu, đổi lợi ích chính, hoặc đổi cả hai. Người ta hay nhầm nó với việc đổi hình ảnh.\n\n| | Làm mới nhận diện | Tái định vị |\n| :--- | :--- | :--- |\n| Thay đổi điều gì? | Logo, màu, bao bì | Khách mục tiêu, lời hứa, sản phẩm, giá, kênh |\n| Vấn đề cần giải | Hình ảnh cũ, khó dùng trên màn hình nhỏ | Khách không còn thấy ta phù hợp |\n| Thời gian | Vài tháng | Một đến nhiều năm |\n| Rủi ro | Khách quen không nhận ra | Mất khách cũ mà chưa có khách mới |\n\nHai việc thường đi cùng nhau. Đổi hình ảnh là **dấu hiệu** của thay đổi bên trong, không thay cho nó.\n\n## 2. Dấu hiệu cần tái định vị\n\n- Khách trung thành già đi, người trẻ không chọn.\n- Đối thủ mới chiếm mất điều ta từng nổi bật.\n- Khách nhớ tên nhưng gắn với điều không còn quan trọng.\n- Thị trường đổi thói quen, công nghệ hoặc quy định.\n- Doanh nghiệp đổi chiến lược, sáp nhập, ra thị trường mới.\n\n**Không nên** tái định vị khi vấn đề nằm ở chỗ khác: thiếu hàng, giao chậm, chất lượng giảm, giám đốc mới muốn để lại dấu ấn.\n\n> [!EXAMPLE] Ví dụ 1: Chẩn đoán trước khi đổi (số liệu giả định)\n> **Nhãn bánh quy** có doanh số đứng yên. Khảo sát 400 người trong nhóm khách mục tiêu:\n> **Biết tên:** 340 người, tức 85%. **Từng cân nhắc mua:** 136 người, tức 34%. **Mua trong 3 tháng:** 102 người, tức 25,5%.\n> **Tính tỷ lệ chuyển tiếp:** từ biết sang cân nhắc là 136 chia 340 = 40%. Từ cân nhắc sang mua là 102 chia 136 = 75%.\n> **Chỗ nghẽn:** từ biết sang cân nhắc. Hỏi thêm, nhiều người nói \"đó là bánh để biếu ông bà\".\n> **Kết luận:** vấn đề là **ý nghĩa** của thương hiệu, nên tái định vị là hợp lý. Nếu nghẽn ở khâu mua thì phải xem giá và kênh bán trước.\n\nĐó là câu trả lời cho câu hỏi đầu bài: đổi logo chỉ giúp khi nguyên nhân là hình ảnh. Phải tìm chỗ nghẽn trước.\n\n## 3. Các bước tái định vị\n\n1. **Chẩn đoán** bằng dữ liệu, như ví dụ trên.\n2. **Chọn điều phải giữ.** Tên, màu hoặc một câu chuyện mà khách quen yêu thích.\n3. **Chọn chỗ đứng mới** theo sáu bước của Bài 2.1.\n4. **Đổi việc làm trước:** sản phẩm, dịch vụ, cách bán.\n5. **Đổi hình ảnh và nói cho mọi người biết,** bắt đầu từ nhân viên.\n6. **Đo lại** sau 3, 6 và 12 tháng.\n\n> [!TIP] Góc nhìn Việt Nam\n> Ngày 6/7/2023, Vinamilk công bố bộ nhận diện mới sau 47 năm: logo chuyển từ huy hiệu sang dạng chữ, thêm dòng \"Est 1976\", bao bì đổi đồng loạt. Sau đó hãng đổi cả tên và cách trưng bày của cửa hàng. Doanh thu cả năm 2023 là 60.367 tỷ đồng, còn doanh thu quý 1 năm 2024 tăng 1,4%. Hãy cẩn thận khi kết luận: doanh thu chịu ảnh hưởng của giá sữa, sức mua và nhiều chương trình khác, nên những con số này **không chứng minh** việc đổi nhận diện tạo ra tăng trưởng.\n> Nguồn: [MarketingTrips, tháng 7/2023](https://marketingtrips.com/brand/chien-luoc-tai-dinh-vi-thuong-hieu-cua-vinamilk-la-ket-qua-cua-nhieu-chuyen-gia-toan-cau/) và [Thị trường Tài chính Tiền tệ, tháng 6/2024](https://thitruongtaichinhtiente.vn/vinamilk-mot-nam-sau-tai-dinh-vi-thuong-hieu-van-dang-o-thoi-diem-ly-tuong-de-thay-doi-59512.html)\n\n## 4. Tính rủi ro mất khách cũ\n\n> [!EXAMPLE] Ví dụ 2: Cần bao nhiêu khách mới để bù? (số liệu giả định)\n> **Nhãn mỹ phẩm** có 50.000 khách cũ, mỗi người mang lại 300.000 đồng lãi góp mỗi năm, tổng 15 tỷ đồng.\n> **Nếu tái định vị cho người trẻ,** hãng dự kiến mất 20% khách cũ, tức 10.000 người, 3 tỷ đồng.\n> **Chi phí thay đổi:** 6 tỷ đồng, chia đều cho 3 năm, mỗi năm 2 tỷ đồng.\n> **Phải bù mỗi năm:** 3 + 2 = 5 tỷ đồng.\n> **Mỗi khách mới** mang lại 250.000 đồng lãi góp, nên cần 5 tỷ chia 250.000 = 20.000 khách mới.\n> **Quyết định:** thử ở một thành phố trước. Nếu số khách mới quy ra cả nước dưới 20.000 thì dừng lại.\n\nCó cách ít rủi ro hơn: giữ thương hiệu cũ cho khách cũ và lập **thương hiệu mới** cho khách mới. Bài 5.2 bàn về lựa chọn này.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Vẽ bản đồ theo ý mình.** Bản đồ định vị phải dựa trên cảm nhận của khách.\n> **Coi điểm tương đồng là khác biệt.** \"Sạch sẽ, an toàn\" là điều kiện tối thiểu.\n> **Nhầm câu định vị với khẩu hiệu.** Một câu dùng trong nội bộ, một câu nói với khách.\n> **Gọi mọi lần đổi logo là tái định vị.** Phải có thay đổi về khách mục tiêu hoặc lời hứa.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Chấm ba ý tưởng theo \"cần, làm được, khó chép\": A là 5, 2, 4. B là 4, 4, 3. C là 3, 5, 3. Ý tưởng nào có tích cao nhất?\n2. Khảo sát 500 người: 400 người biết, 200 người cân nhắc, 60 người mua. Chỗ nghẽn lớn nhất ở đâu?\n3. Viết câu định vị cho một quán ăn bạn quen, rồi thử che tên.\n\n*Đáp án: (1) A = 40, B = 48, C = 45, chọn B. (2) Biết sang cân nhắc 50%, cân nhắc sang mua 30%, nên nghẽn ở khâu mua. (3) Câu mở, hãy kiểm tra có đủ khách, nhu cầu, khác biệt và lý do để tin.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [A Great Marketing Textbook, mục Defining Positioning and Differentiation: định vị và khác biệt](https://pressbooks.pub/agreatmarketingtextbook/chapter/outcome-defining-positioning-and-differentiation/).\n- [A Great Marketing Textbook, mục Brand Positioning and Alignment: nền tảng thương hiệu và sự nhất quán](https://pressbooks.pub/agreatmarketingtextbook/chapter/reading-brand-positioning/).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i02_fc",
      "moduleId": "brd_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Định vị thương hiệu (7 thẻ)",
      "summary": "Ghi nhớ vai trò, quy trình, chiến lược, mô hình định vị và tái định vị.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "brd_fc02_1",
            "front": "Định vị thương hiệu là gì?",
            "back": "Thiết kế lời hứa và hình ảnh để thương hiệu chiếm một chỗ riêng, có ý nghĩa trong tâm trí khách mục tiêu."
          },
          {
            "id": "brd_fc02_2",
            "front": "Điểm tương đồng là gì?",
            "back": "Điều kiện tối thiểu để khách coi ta là một lựa chọn, thiếu thì bị loại."
          },
          {
            "id": "brd_fc02_3",
            "front": "Ba câu hỏi để chọn điểm khác biệt?",
            "back": "Khách có cần không, ta có làm được không, đối thủ có khó chép không."
          },
          {
            "id": "brd_fc02_4",
            "front": "Bản đồ định vị dựa trên điều gì?",
            "back": "Cảm nhận của khách về các thương hiệu theo hai tiêu chí quan trọng và khác nhau."
          },
          {
            "id": "brd_fc02_5",
            "front": "Câu định vị gồm những phần nào?",
            "back": "Khách mục tiêu, nhu cầu, loại sản phẩm, lợi ích khác biệt và lý do để tin."
          },
          {
            "id": "brd_fc02_6",
            "front": "Tái định vị khác làm mới nhận diện thế nào?",
            "back": "Tái định vị đổi khách mục tiêu hoặc lời hứa, làm mới nhận diện chỉ đổi hình ảnh."
          },
          {
            "id": "brd_fc02_7",
            "front": "Rủi ro lớn nhất của tái định vị?",
            "back": "Mất khách cũ mà chưa có đủ khách mới."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i02_quiz",
      "moduleId": "brd_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Định vị thương hiệu (8 câu • 12 phút)",
      "summary": "Kiểm tra vai trò, quy trình, chiến lược, mô hình định vị và tái định vị.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "brd_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Định vị thương hiệu nhằm tạo ra điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Một mức giá thấp nhất thị trường"
              },
              {
                "id": "b",
                "text": "Một bộ hồ sơ pháp lý"
              },
              {
                "id": "c",
                "text": "Một chỗ riêng, có ý nghĩa trong tâm trí khách mục tiêu"
              },
              {
                "id": "d",
                "text": "Một danh sách mười lợi ích"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Định vị là chỗ đứng trong tâm trí khách so với các lựa chọn khác.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "brd_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Ứng dụng ngân hàng quảng cáo \"chúng tôi an toàn\". Đây thường là loại điểm nào?",
            "options": [
              {
                "id": "a",
                "text": "Điểm tương đồng, vì khách coi là điều kiện tối thiểu"
              },
              {
                "id": "b",
                "text": "Điểm khác biệt, vì không ngân hàng nào an toàn"
              },
              {
                "id": "c",
                "text": "Điểm yếu, vì khách không cần an toàn"
              },
              {
                "id": "d",
                "text": "Tinh túy thương hiệu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thiếu an toàn thì bị loại, nhưng có an toàn thì chưa đủ để được chọn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "brd_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Chấm \"cần, làm được, khó chép\" cho bốn ý tưởng rồi nhân lại. Ý tưởng nào nên chọn?",
            "options": [
              {
                "id": "a",
                "text": "A: 5, 1, 5"
              },
              {
                "id": "b",
                "text": "B: 4, 3, 3"
              },
              {
                "id": "c",
                "text": "C: 2, 5, 4"
              },
              {
                "id": "d",
                "text": "D: 4, 4, 3"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tích lần lượt là 25, 36, 40 và 48. Ý tưởng D có tích cao nhất.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "brd_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao không nên dùng giá và chất lượng làm hai trục của bản đồ định vị?",
            "options": [
              {
                "id": "a",
                "text": "Vì khách không biết giá"
              },
              {
                "id": "b",
                "text": "Vì hai tiêu chí thường đi cùng nhau nên bản đồ gần như một đường chéo"
              },
              {
                "id": "c",
                "text": "Vì luật cấm nói về giá"
              },
              {
                "id": "d",
                "text": "Vì chất lượng không đo được"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hai trục cần khác nhau thật sự thì bản đồ mới cho thấy chỗ trống.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "brd_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Bản đồ cho thấy góc \"ồn và khó đi\" còn trống. Kết luận nào hợp lý?",
            "options": [
              {
                "id": "a",
                "text": "Mở quán ngay vì không có đối thủ"
              },
              {
                "id": "b",
                "text": "Bản đồ bị vẽ sai"
              },
              {
                "id": "c",
                "text": "Hạ giá để vào góc đó"
              },
              {
                "id": "d",
                "text": "Không vào, vì không có khách nào muốn chỗ đó"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chỗ trống chỉ là cơ hội khi có người cần và doanh nghiệp làm được.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "brd_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu định vị được dùng chủ yếu ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "Trên bao bì sản phẩm"
              },
              {
                "id": "b",
                "text": "Trong giấy phép kinh doanh"
              },
              {
                "id": "c",
                "text": "Trong nội bộ, để định hướng quyết định"
              },
              {
                "id": "d",
                "text": "Trong hợp đồng lao động"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Khẩu hiệu là câu nói với khách. Câu định vị giúp cả đội làm việc cùng một hướng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "brd_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Trong 600 người khảo sát, 480 người biết tên, 120 người cân nhắc, 90 người mua. Chỗ nghẽn lớn nhất ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "Từ biết sang cân nhắc"
              },
              {
                "id": "b",
                "text": "Từ cân nhắc sang mua"
              },
              {
                "id": "c",
                "text": "Từ khảo sát sang biết"
              },
              {
                "id": "d",
                "text": "Không có chỗ nghẽn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Biết 80%, biết sang cân nhắc 25%, cân nhắc sang mua 75%. Tỷ lệ thấp nhất là 25%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "brd_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Tái định vị khiến hãng mất 4 tỷ đồng lãi góp mỗi năm và tốn thêm 2 tỷ đồng mỗi năm. Mỗi khách mới mang lại 400.000 đồng. Cần bao nhiêu khách mới để bù?",
            "options": [
              {
                "id": "a",
                "text": "5.000"
              },
              {
                "id": "b",
                "text": "15.000"
              },
              {
                "id": "c",
                "text": "10.000"
              },
              {
                "id": "d",
                "text": "24.000"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phải bù 4 + 2 = 6 tỷ đồng. 6 tỷ chia 400.000 = 15.000 khách.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=tmwCaPk5MYY",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i03_art",
      "moduleId": "brd_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Hệ thống nhận diện gồm những gì ngoài logo?",
      "summary": "Hiểu khái niệm, vai trò, cấu trúc của hệ thống nhận diện và lăng kính nhận diện thương hiệu.",
      "contentText": "> Câu hỏi của bài: **bạn chỉ nghe ba nốt nhạc hoặc thấy một góc hộp giấy mà đã biết đó là hãng nào. Điều gì tạo ra khả năng đó?**\n\nHọc xong bài này, bạn mô tả được cấu trúc của hệ thống nhận diện và nối nó với định vị *(CLO1, CLO4)*.\n\n## 1. Nhận diện và hình ảnh khác nhau thế nào?\n\n- **Nhận diện thương hiệu** (brand identity) là điều doanh nghiệp **muốn** thể hiện. Doanh nghiệp thiết kế và kiểm soát nó.\n- **Hình ảnh thương hiệu** (brand image) là điều khách **thật sự** cảm nhận.\n\nKhoảng cách giữa hai điều này là việc phải làm. Nếu hãng muốn tỏ ra \"trẻ trung\" mà khách thấy \"ồn ào\" thì nhận diện chưa truyền đúng ý.\n\n**Hệ thống nhận diện thương hiệu** là tập hợp các dấu hiệu được thiết kế **thống nhất** để khách nhận ra, phân biệt và hiểu thương hiệu ở mọi điểm chạm.\n\n## 2. Hệ thống nhận diện giúp gì?\n\n- Giúp khách **nhận ra nhanh**, kể cả khi không thấy logo.\n- Truyền **tính cách và lời hứa** đã chọn ở Chương 2.\n- Tạo cảm giác **chuyên nghiệp, đáng tin**.\n- **Tiết kiệm** thời gian thiết kế, vì mọi ấn phẩm theo cùng một quy chuẩn.\n- Là cơ sở để **đăng ký bảo hộ** và chống hàng nhái.\n\nĐó là câu trả lời cho câu hỏi đầu bài: sự **lặp lại nhất quán** các dấu hiệu riêng trong thời gian dài. Ba nốt nhạc hay một góc hộp giấy chỉ có tác dụng khi khách đã gặp chúng nhiều lần cùng với cái tên.\n\n## 3. Cấu trúc của hệ thống nhận diện\n\n| Lớp | Gồm những gì? | Câu hỏi kiểm tra |\n| :--- | :--- | :--- |\n| Cốt lõi | Tầm nhìn, giá trị, định vị, tính cách | Có rút gọn được trong một câu không? |\n| Lời nói | Tên, khẩu hiệu, giọng văn, câu chuyện | Che logo, đọc lên có nhận ra không? |\n| Hình ảnh | Logo, màu, chữ, kiểu ảnh, biểu tượng | Đứng xa 5 mét có nhận ra không? |\n| Giác quan khác | Nhạc hiệu, mùi hương, chất liệu | Nhắm mắt có nhận ra không? |\n| Ứng dụng | Bao bì, cửa hàng, đồng phục, trang web, hóa đơn | Các điểm chạm có cùng một kiểu không? |\n\nLớp cốt lõi quyết định bốn lớp còn lại. Vẽ logo khi chưa có lớp cốt lõi thì chỉ có thể chọn theo sở thích.\n\n> [!EXAMPLE] Ví dụ 1: Từ tính cách đến dấu hiệu\n> **Thương hiệu quà tặng thủ công** chọn tính cách \"chậm rãi, chân thành\".\n> **Lời nói:** câu ngắn, không dấu chấm than, xưng \"nhà mình\".\n> **Hình ảnh:** màu đất và màu kem, chữ có nét viết tay ở tiêu đề, ảnh chụp bằng ánh sáng tự nhiên.\n> **Giác quan:** giấy gói thô ráp, có mùi gỗ nhẹ.\n> **Ứng dụng:** thiệp viết tay kèm mỗi đơn.\n> **Kiểm tra:** biểu ngữ \"SALE SỐC 50%!!!\" màu đỏ chói có hợp không? Không. Khi cần giảm giá, thương hiệu này nên viết \"Tuần cuối mùa, nhà mình giảm một nửa\".\n\n## 4. Lăng kính nhận diện của Kapferer\n\nLăng kính nhận diện (brand identity prism) do Jean-Noël Kapferer đề xuất, nhìn thương hiệu qua sáu mặt:\n\n1. **Vóc dáng:** những gì nhìn, sờ thấy.\n2. **Tính cách:** nếu là người thì nói năng ra sao?\n3. **Văn hóa:** giá trị và gốc gác phía sau.\n4. **Mối quan hệ:** cư xử với khách như bạn, thầy hay người phục vụ?\n5. **Hình ảnh người dùng:** mọi người nghĩ ai dùng nó?\n6. **Tự hình dung:** khi dùng, khách thấy mình là ai?\n\n> [!EXAMPLE] Ví dụ 2: Lăng kính của một nhãn giày chạy bộ\n> **Vóc dáng:** giày nhẹ, đế màu cam. **Tính cách:** bền bỉ, không khoe khoang.\n> **Văn hóa:** tinh thần tập luyện mỗi ngày. **Mối quan hệ:** người bạn chạy cùng.\n> **Hình ảnh người dùng:** người dậy sớm. **Tự hình dung:** \"mình giữ lời hứa với bản thân\".\n> **Dùng để kiểm tra:** một nghệ sĩ nổi tiếng vì tiệc tùng muốn hợp tác. Mặt \"người dùng\" và \"tự hình dung\" đều không khớp, nên hãng từ chối dù người đó có 5 triệu người theo dõi.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=DJg4Pl_61B4",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i03_art2",
      "moduleId": "brd_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Thiết kế bộ nhận diện theo thứ tự nào?",
      "summary": "Đi qua sáu bước thiết kế, tiêu chí chọn tên, logo, màu, chữ, bao bì và bộ quy chuẩn.",
      "contentText": "> Câu hỏi của bài: **hai mẫu logo, cả nhóm chia đôi: 5 người thích mẫu A, 5 người thích mẫu B. Quyết định bằng cách nào?**\n\nHọc xong bài này, bạn viết được đề bài thiết kế, chấm được phương án và lập được bộ quy chuẩn ngắn *(CLO1, CLO4, CLO5)*.\n\n## 1. Sáu bước thiết kế\n\n1. **Nghiên cứu:** khách, đối thủ, nhận diện hiện có.\n2. **Viết đề bài thiết kế** (design brief): một đến hai trang.\n3. **Phác thảo** từ ba hướng trở lên.\n4. **Thử** với khách và trên vật dụng thật.\n5. **Hoàn thiện, đăng ký bảo hộ** và viết bộ quy chuẩn.\n6. **Triển khai và kiểm tra** ở mọi điểm chạm.\n\n**Đề bài thiết kế** gồm: định vị trong một câu, khách mục tiêu, ba tính từ mô tả tính cách, điều phải có, điều phải tránh, nơi sẽ dùng, ngân sách và hạn chót.\n\n## 2. Tiêu chí cho từng yếu tố\n\n**Một yếu tố tốt** cần: dễ nhớ, có ý nghĩa, được ưa thích, dễ chuyển sang sản phẩm hoặc nơi khác, dễ cập nhật và **bảo hộ được**.\n\n| Yếu tố | Nên | Tránh |\n| :--- | :--- | :--- |\n| Tên | Ngắn, dễ đọc, còn tên miền và nhãn hiệu | Từ mô tả chung như \"Cà phê ngon\" |\n| Logo | Đơn giản, rõ khi in một màu và khi thu nhỏ | Nhiều chi tiết mảnh, chạy theo mốt |\n| Màu | Một màu chính, hai đến ba màu phụ, có mã màu | Dùng màu \"na ná\" của người dẫn đầu |\n| Kiểu chữ | Một đến hai bộ chữ, đủ dấu tiếng Việt, có giấy phép | Chữ mất dấu, chữ tải lậu |\n| Khẩu hiệu | Nói một lợi ích hoặc một cảm xúc | Câu nào cũng dùng được cho mọi hãng |\n| Bao bì | Nhận ra trong 3 giây, đủ thông tin bắt buộc | Đẹp nhưng khó mở, khó xếp, khó tái chế |\n\n**Ý nghĩa của màu thay đổi theo văn hóa.** Màu trắng gợi sự tinh khôi ở nơi này, nhưng gợi tang lễ ở nơi khác. Hãy hỏi khách ở thị trường bạn vào, đừng tin bảng \"màu đỏ nghĩa là...\" trên mạng.\n\n> [!EXAMPLE] Ví dụ 1: Chấm hai mẫu logo (số liệu giả định)\n> **Trọng số theo đề bài:** nhận ra nhanh 40%, đúng tính cách 30%, dùng tốt khi thu nhỏ 20%, khác đối thủ 10%.\n> **Cho 60 khách xem 3 giây,** sau 10 phút hỏi lại, rồi quy ra thang 10.\n> **Mẫu A:** 8, 6, 9, 5. Điểm 8 × 0,4 + 6 × 0,3 + 9 × 0,2 + 5 × 0,1 = 3,2 + 1,8 + 1,8 + 0,5 = 7,3.\n> **Mẫu B:** 6, 9, 5, 8. Điểm 2,4 + 2,7 + 1,0 + 0,8 = 6,9.\n> **Chọn mẫu A,** rồi nhờ người thiết kế làm rõ tính cách hơn, vì đó là chỗ A thua.\n\nĐó là câu trả lời cho câu hỏi đầu bài: không bỏ phiếu theo sở thích. Hãy dùng **đề bài và phản ứng của khách** để chấm.\n\n## 3. Bao bì và không gian bán\n\nBao bì có bốn việc: bảo vệ, cung cấp thông tin, thuyết phục tại kệ và tạo trải nghiệm khi mở. Với cửa hàng, hãy xem mặt tiền, lối đi, ánh sáng, nhạc, mùi và đồng phục. Với kênh số, hãy xem ảnh đại diện, trang sản phẩm, tốc độ tải và cách trả lời tin nhắn.\n\n## 4. Bộ quy chuẩn nhận diện\n\nBộ quy chuẩn (brand guidelines) giúp người mới, đại lý và nhà in làm đúng. Bản ngắn chỉ cần tám trang: định vị và tính cách, logo và khoảng trống quanh logo, cỡ nhỏ nhất, màu và mã màu, chữ, ảnh, giọng văn, ví dụ đúng và sai.\n\n## 5. Dùng công cụ số và AI\n\nCông cụ thiết kế trực tuyến giúp nhóm nhỏ làm nhanh bản phác. AI hữu ích để gợi hướng, viết thử khẩu hiệu và đặt logo vào ảnh vật dụng. Nhưng có ba việc con người phải làm: **tra cứu trùng lặp**, kiểm tra **quyền sử dụng** hình và chữ, và quyết định cuối cùng. Kết quả từ AI có thể giống nhãn hiệu của người khác.\n\n> [!EXAMPLE] Ví dụ 2: Tính chi phí thay nhận diện (số liệu giả định)\n> **Chuỗi 12 cửa hàng** muốn đổi bộ nhận diện. **Thiết kế:** 120 triệu đồng.\n> **Biển hiệu:** 25 triệu đồng mỗi cửa hàng, tổng 300 triệu đồng.\n> **Đồng phục:** 96 người, mỗi người 2 bộ, mỗi bộ 250.000 đồng, tổng 48 triệu đồng.\n> **Bao bì cũ còn tồn:** 40.000 chiếc, mỗi chiếc 1.500 đồng, tổng 60 triệu đồng nếu bỏ đi.\n> **Đổi ngay:** 120 + 300 + 48 + 60 = 528 triệu đồng.\n> **Đổi dần, dùng hết bao bì cũ trong 2 tháng:** 468 triệu đồng.\n> **Điều dễ quên:** thiết kế chỉ chiếm khoảng một phần tư tổng chi phí. Phần lớn tiền nằm ở triển khai.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=J-PYuZOPrzI",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i03_art3",
      "moduleId": "brd_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Làm sao để không ai lấy mất cái tên của mình?",
      "summary": "Đăng ký, sử dụng và bảo vệ nhãn hiệu ở Việt Nam và nước ngoài.",
      "contentText": "> Câu hỏi của bài: **bạn bán hàng dưới một cái tên suốt 5 năm nhưng chưa đăng ký. Người khác vừa nộp đơn đăng ký tên đó. Ai được bảo hộ?**\n\nHọc xong bài này, bạn biết vì sao phải đăng ký sớm, thời gian xử lý ra sao và phải làm gì sau khi có giấy *(CLO1, CLO6)*.\n\n## 1. Quyền bắt đầu từ đâu?\n\nTheo Luật Sở hữu trí tuệ, quyền đối với nhãn hiệu được xác lập khi cơ quan nhà nước **cấp văn bằng bảo hộ** sau thủ tục đăng ký, hoặc khi đăng ký quốc tế được công nhận. Riêng **nhãn hiệu nổi tiếng** được xác lập trên cơ sở sử dụng, không phụ thuộc vào thủ tục đăng ký.\n\nNguyên tắc chung ở Việt Nam và nhiều nước là **ai nộp đơn trước thì được ưu tiên**. Đó là câu trả lời cho câu hỏi đầu bài: người nộp đơn trước đang có lợi thế. Bạn vẫn có thể phản đối và đưa ra bằng chứng đã dùng trước, nhưng sẽ tốn thời gian, tiền bạc và không chắc thắng.\n\n## 2. Dấu hiệu nào đăng ký được?\n\n- Chữ, hình, màu sắc kết hợp, hình ba chiều mà mắt nhìn thấy được.\n- **Âm thanh** thể hiện được dưới dạng đồ họa, ví dụ bản nhạc.\n- Dấu hiệu phải **có khả năng phân biệt**. \"Bánh mì\" cho tiệm bánh mì thì không đạt.\n- Không trùng hoặc gây nhầm lẫn với nhãn hiệu đã được bảo hộ cho hàng hóa cùng loại.\n- Mùi hương hiện chưa được bảo hộ làm nhãn hiệu tại Việt Nam.\n\nNhãn hiệu được bảo hộ **theo nhóm hàng hóa, dịch vụ** đã đăng ký và **theo lãnh thổ**.\n\n> [!TIP] Góc nhìn Việt Nam\n> Từ ngày 1/4/2026, theo Luật số 131/2025/QH15, đơn hợp lệ được công bố trong 1 tháng. Người khác có **3 tháng** kể từ ngày công bố để phản đối. Thời gian thẩm định nội dung nhãn hiệu là **5 tháng** kể từ ngày công bố, trước đây là 9 tháng, và một số trường hợp được yêu cầu thẩm định nhanh trong 3 tháng. Đây là thời hạn theo luật. Thực tế có thể lâu hơn nếu hồ sơ phải sửa. Quy định có thể đổi, nên hãy hỏi Cục Sở hữu trí tuệ hoặc tổ chức đại diện trước khi nộp.\n> Nguồn: [Bộ Khoa học và Công nghệ, tháng 4/2026](https://mst.gov.vn/luat-so-huu-tri-tue-sua-doi-nam-2025-hoan-thien-the-che-tang-hieu-qua-bao-ho-quyen-so-huu-cong-nghiep-197260413093811375.htm) và [THƯ VIỆN PHÁP LUẬT, tháng 3/2026](https://thuvienphapluat.vn/chinh-sach-phap-luat-moi/vn/ho-tro-phap-luat/chinh-sach-moi/108646/tu-01-4-2026-thoi-gian-tham-dinh-don-dang-ky-nhan-hieu-con-5-thang)\n\n## 3. Bốn việc cần làm\n\n1. **Tra cứu trước** trong cơ sở dữ liệu nhãn hiệu, tên miền, mạng xã hội.\n2. **Nộp đơn sớm,** trước khi in biển hiệu và bao bì hàng loạt.\n3. **Dùng thật và giữ bằng chứng:** hóa đơn, ảnh, quảng cáo có ngày.\n4. **Theo dõi và gia hạn.** Giấy chứng nhận có hiệu lực **10 năm** kể từ ngày nộp đơn và gia hạn được nhiều lần. Nhãn hiệu không dùng trong 5 năm liên tục mà không có lý do chính đáng có thể bị yêu cầu chấm dứt.\n\n> [!EXAMPLE] Ví dụ 1: Lập lịch đăng ký\n> **Tiệm trà** muốn khai trương ngày 1/12/2026. Đơn nộp ngày 1/3/2026 và **giả sử** được công nhận hợp lệ ngày 1/4/2026.\n> **Công bố:** chậm nhất ngày 1/5/2026.\n> **Hết hạn phản đối:** 3 tháng sau, ngày 1/8/2026.\n> **Xong thẩm định nội dung:** 5 tháng sau khi công bố, ngày 1/10/2026.\n> **Còn lại 2 tháng** trước khai trương để phòng khi phải sửa hồ sơ.\n> **Nếu đến tháng 8 mới nộp,** tiệm sẽ khai trương khi chưa biết tên có được bảo hộ hay không.\n\n## 4. Ra nước ngoài\n\nGiấy ở Việt Nam **không** bảo vệ bạn ở nước khác. Báo chí từng nêu các trường hợp gạo ST25, cà phê Trung Nguyên, nước mắm Phan Thiết bị bên khác đăng ký tên ở nước ngoài trước, và việc lấy lại rất tốn kém. Có hai cách: nộp đơn ở từng nước, hoặc dùng **hệ thống Madrid** để nộp một đơn cho nhiều nước thành viên.\n\n> [!EXAMPLE] Ví dụ 2: Đăng ký trước hay chờ? (số liệu giả định)\n> **Hãng bánh tráng** bán 2 tỷ đồng mỗi năm sang một nước, lãi góp 25%, tức 500 triệu đồng.\n> **Đăng ký ngay:** khoảng 40 triệu đồng.\n> **Nếu bị người khác đăng ký trước:** chi phí luật sư khoảng 600 triệu đồng, mất 1 năm bán hàng, tức thêm 500 triệu đồng. Tổng 1,1 tỷ đồng.\n> **Khả năng bị mất tên:** ước tính 10%. Thiệt hại kỳ vọng là 1,1 tỷ × 10% = 110 triệu đồng.\n> **Kết luận:** 40 triệu đồng nhỏ hơn 110 triệu đồng, nên đăng ký ngay.\n\n## 5. Khi bị làm giả hoặc nhái\n\nLưu bằng chứng có ngày giờ, báo cho sàn bán hàng để gỡ, gửi thư yêu cầu chấm dứt, và nếu cần thì đề nghị cơ quan quản lý xử lý. Đồng thời hãy **hướng dẫn khách** cách nhận ra hàng thật. Khi thiết kế, bạn cũng phải tôn trọng quyền của người khác: không lấy hình, chữ, nhạc khi chưa có phép.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm nhận diện với hình ảnh thương hiệu.** Nhận diện là điều ta muốn thể hiện, hình ảnh là điều khách cảm nhận.\n> **Liệt kê logo, màu, chữ rồi dừng.** Phải nói đến lớp cốt lõi, lời nói, giác quan và ứng dụng.\n> **Nghĩ đăng ký kinh doanh là đã được bảo hộ nhãn hiệu.** Đó là hai thủ tục khác nhau.\n> **Nghĩ giấy ở Việt Nam có hiệu lực toàn cầu.** Bảo hộ theo lãnh thổ.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Trọng số: nhận ra nhanh 50%, đúng tính cách 30%, dễ dùng 20%. Mẫu X được 7, 8, 6. Mẫu Y được 8, 6, 7. Mẫu nào thắng?\n2. Đơn nhãn hiệu được công bố ngày 10/6/2026. Hạn phản đối và hạn thẩm định nội dung theo luật là khi nào?\n3. Chọn một thương hiệu bạn quen, che logo và ghi lại những dấu hiệu còn nhận ra được.\n\n*Đáp án: (1) X = 3,5 + 2,4 + 1,2 = 7,1. Y = 4,0 + 1,8 + 1,4 = 7,2, nên Y thắng sát nút. (2) Phản đối đến 10/9/2026, thẩm định nội dung đến 10/11/2026. (3) Câu mở, hãy tìm ở lời nói, màu, chữ, âm thanh và bao bì.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [A Great Marketing Textbook, mục Packaging: vai trò của bao bì](https://pressbooks.pub/agreatmarketingtextbook/chapter/reading-packaging/).\n- [A Great Marketing Textbook, mục Name Selection: chọn tên](https://pressbooks.pub/agreatmarketingtextbook/chapter/outcome-name-selection/).\n- [Brand Identity: Typography, chọn kiểu chữ cho thương hiệu](https://ecampusontario.pressbooks.pub/pr72250/chapter/typography/).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i03_fc",
      "moduleId": "brd_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Thiết kế bộ nhận diện thương hiệu (7 thẻ)",
      "summary": "Ghi nhớ cấu trúc hệ thống nhận diện, tiêu chí thiết kế và cách bảo hộ nhãn hiệu.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "brd_fc03_1",
            "front": "Nhận diện khác hình ảnh thương hiệu thế nào?",
            "back": "Nhận diện là điều doanh nghiệp muốn thể hiện, hình ảnh là điều khách thật sự cảm nhận."
          },
          {
            "id": "brd_fc03_2",
            "front": "Năm lớp của hệ thống nhận diện?",
            "back": "Cốt lõi, lời nói, hình ảnh, giác quan khác và ứng dụng."
          },
          {
            "id": "brd_fc03_3",
            "front": "Sáu mặt của lăng kính nhận diện?",
            "back": "Vóc dáng, tính cách, văn hóa, mối quan hệ, hình ảnh người dùng, tự hình dung."
          },
          {
            "id": "brd_fc03_4",
            "front": "Đề bài thiết kế gồm những gì?",
            "back": "Định vị, khách mục tiêu, tính cách, điều phải có, điều phải tránh, nơi dùng, ngân sách và hạn chót."
          },
          {
            "id": "brd_fc03_5",
            "front": "Bộ quy chuẩn nhận diện dùng để làm gì?",
            "back": "Giúp mọi người dùng logo, màu, chữ, ảnh và giọng văn đúng và thống nhất."
          },
          {
            "id": "brd_fc03_6",
            "front": "Giấy chứng nhận đăng ký nhãn hiệu có hiệu lực bao lâu?",
            "back": "10 năm kể từ ngày nộp đơn, gia hạn được nhiều lần."
          },
          {
            "id": "brd_fc03_7",
            "front": "Hệ thống Madrid giúp gì?",
            "back": "Nộp một đơn để xin bảo hộ nhãn hiệu ở nhiều nước thành viên."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i03_quiz",
      "moduleId": "brd_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Thiết kế bộ nhận diện thương hiệu (8 câu • 12 phút)",
      "summary": "Kiểm tra cấu trúc hệ thống nhận diện, tiêu chí thiết kế và bảo hộ nhãn hiệu.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "brd_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Hãng muốn tỏ ra \"gần gũi\" nhưng khách thấy \"xuề xòa\". Vấn đề nằm ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "Hãng chưa có giấy phép kinh doanh"
              },
              {
                "id": "b",
                "text": "Khách mục tiêu quá đông"
              },
              {
                "id": "c",
                "text": "Giá bán quá thấp"
              },
              {
                "id": "d",
                "text": "Khoảng cách giữa nhận diện và hình ảnh thương hiệu"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nhận diện là điều hãng muốn thể hiện, hình ảnh là điều khách cảm nhận. Hai điều đang lệch nhau.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "brd_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong hệ thống nhận diện, khẩu hiệu và giọng văn thuộc lớp nào?",
            "options": [
              {
                "id": "a",
                "text": "Lớp giác quan khác"
              },
              {
                "id": "b",
                "text": "Lớp lời nói"
              },
              {
                "id": "c",
                "text": "Lớp ứng dụng"
              },
              {
                "id": "d",
                "text": "Lớp hình ảnh"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Lớp lời nói gồm tên, khẩu hiệu, giọng văn và câu chuyện.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "brd_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Trọng số: nhận ra nhanh 40%, đúng tính cách 40%, dễ dùng 20%. Mẫu P được 9, 6, 7. Mẫu Q được 7, 9, 6. Kết quả nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Q thắng với 7,6 so với 7,4"
              },
              {
                "id": "b",
                "text": "P thắng với 7,6 so với 7,4"
              },
              {
                "id": "c",
                "text": "Hai mẫu bằng nhau ở mức 7,5"
              },
              {
                "id": "d",
                "text": "Q thắng với 8,2 so với 7,0"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "P = 3,6 + 2,4 + 1,4 = 7,4. Q = 2,8 + 3,6 + 1,2 = 7,6.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "brd_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm dùng AI tạo logo trong 5 phút. Việc nào con người bắt buộc phải làm trước khi dùng?",
            "options": [
              {
                "id": "a",
                "text": "In ngay để kịp khai trương"
              },
              {
                "id": "b",
                "text": "Hỏi AI xem logo có đẹp không"
              },
              {
                "id": "c",
                "text": "Tra cứu trùng lặp và kiểm tra quyền sử dụng"
              },
              {
                "id": "d",
                "text": "Thêm nhiều chi tiết cho khác lạ"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Kết quả từ AI có thể giống nhãn hiệu của người khác. Trách nhiệm pháp lý vẫn thuộc về doanh nghiệp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "brd_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Đơn nhãn hiệu hợp lệ được công bố ngày 15/5/2026. Theo luật áp dụng từ 1/4/2026, hạn thẩm định nội dung là:",
            "options": [
              {
                "id": "a",
                "text": "15/8/2026"
              },
              {
                "id": "b",
                "text": "15/10/2026"
              },
              {
                "id": "c",
                "text": "15/2/2027"
              },
              {
                "id": "d",
                "text": "15/6/2026"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Thẩm định nội dung nhãn hiệu trong 5 tháng kể từ ngày công bố. Ba tháng là hạn để người khác phản đối.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "brd_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Doanh nghiệp có giấy chứng nhận nhãn hiệu ở Việt Nam và bắt đầu bán sang Nhật Bản. Phát biểu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Cần đăng ký bảo hộ thêm ở Nhật Bản"
              },
              {
                "id": "b",
                "text": "Giấy ở Việt Nam có hiệu lực toàn cầu"
              },
              {
                "id": "c",
                "text": "Chỉ cần giấy đăng ký kinh doanh"
              },
              {
                "id": "d",
                "text": "Không nước nào cho người nước ngoài đăng ký"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nhãn hiệu được bảo hộ theo lãnh thổ. Có thể nộp đơn trực tiếp hoặc qua hệ thống Madrid.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "brd_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Theo lăng kính nhận diện, \"khi dùng, khách thấy mình là ai\" là mặt nào?",
            "options": [
              {
                "id": "a",
                "text": "Vóc dáng"
              },
              {
                "id": "b",
                "text": "Văn hóa"
              },
              {
                "id": "c",
                "text": "Mối quan hệ"
              },
              {
                "id": "d",
                "text": "Tự hình dung"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tự hình dung nói về cách khách nhìn chính mình. Hình ảnh người dùng nói về cách người khác nhìn họ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "brd_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Chuỗi 8 cửa hàng thay biển hiệu, mỗi biển 30 triệu đồng, thiết kế 90 triệu đồng, đồng phục 50 triệu đồng. Thiết kế chiếm khoảng bao nhiêu phần trăm tổng chi phí?",
            "options": [
              {
                "id": "a",
                "text": "90%"
              },
              {
                "id": "b",
                "text": "53%"
              },
              {
                "id": "c",
                "text": "24%"
              },
              {
                "id": "d",
                "text": "13%"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Biển hiệu 240 triệu đồng. Tổng 240 + 90 + 50 = 380 triệu đồng. 90 chia 380 khoảng 24%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=DA6Lfb543dA",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i04_art",
      "moduleId": "brd_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Marketing xây giá trị thương hiệu từng tầng ra sao?",
      "summary": "Hiểu tài sản thương hiệu theo Aaker và Keller, vai trò của marketing và các xu hướng mới.",
      "contentText": "> Câu hỏi của bài: **ai cũng biết tên hãng nhưng không ai mua. Hãng đang thiếu tầng nào?**\n\nHọc xong bài này, bạn giải thích được tài sản thương hiệu hình thành thế nào và chọn được việc marketing cho từng tầng *(CLO3, CLO5)*.\n\n## 1. Tài sản thương hiệu là gì?\n\n**Tài sản thương hiệu** (brand equity) là phần giá trị tăng thêm mà cái tên mang lại cho sản phẩm. Nếu khách phản ứng với quảng cáo, giá và sản phẩm **tốt hơn** khi biết đó là hãng của bạn thì hãng có tài sản thương hiệu dương.\n\n**David Aaker** chia tài sản thương hiệu thành năm phần: nhận biết, chất lượng cảm nhận, liên tưởng, trung thành và các tài sản độc quyền khác như nhãn hiệu đã đăng ký.\n\n**Kevin Lane Keller** xếp thành kim tự tháp bốn tầng, xây từ dưới lên:\n\n| Tầng | Câu hỏi của khách | Khối xây dựng | Việc marketing cần làm |\n| :--- | :--- | :--- | :--- |\n| 1. Nhận biết | Bạn là ai? | Sự nổi bật | Có mặt đúng lúc khách cần |\n| 2. Ý nghĩa | Bạn là gì? | Hiệu năng và hình tượng | Sản phẩm tốt, câu chuyện rõ |\n| 3. Phản ứng | Tôi nghĩ gì, thấy gì về bạn? | Đánh giá và cảm xúc | Bằng chứng, trải nghiệm |\n| 4. Quan hệ | Tôi và bạn gắn bó đến đâu? | Cộng hưởng | Cộng đồng, chăm sóc, ưu đãi khách quen |\n\n> [!EXAMPLE] Ví dụ 1: Tìm tầng bị hổng (số liệu giả định)\n> **Nhãn sữa chua uống** khảo sát 500 người trong nhóm khách mục tiêu.\n> **Tầng 1:** 450 người biết tên, 90%.\n> **Tầng 2:** 270 người nói đúng công dụng chính, 54%.\n> **Tầng 3:** 90 người thấy \"tốt và đáng tin\", 18%.\n> **Tầng 4:** 40 người mua hằng tuần và giới thiệu cho bạn, 8%.\n> **Chỗ rơi mạnh nhất:** từ tầng 2 sang tầng 3 chỉ giữ được 90 chia 270, khoảng 33%. Từ tầng 1 sang tầng 2 là 60%, từ tầng 3 sang tầng 4 là 44%.\n> **Quyết định:** đừng mua thêm quảng cáo để nhiều người biết. Hãy mời dùng thử, công bố kết quả kiểm nghiệm và lời kể của người dùng thật.\n\nĐó là câu trả lời cho câu hỏi đầu bài: hãng có tầng 1 nhưng thiếu **ý nghĩa và phản ứng**. Biết tên không đủ để mua.\n\n## 2. Marketing làm gì cho giá trị thương hiệu?\n\nKhách không đọc bản định vị của bạn. Họ suy ra nó từ **bốn quyết định**: sản phẩm thế nào, giá bao nhiêu, bán ở đâu, nói những gì. Bốn quyết định này phải cùng kể một câu chuyện. Hãng tự nhận \"cao cấp\" nhưng giảm giá 50% mỗi tuần và bày hàng lộn xộn thì khách tin vào điều họ thấy.\n\n## 3. Xu hướng marketing cần biết\n\n- **Cá nhân hóa có xin phép.** Dùng dữ liệu khách tự nguyện cung cấp, nói rõ để làm gì.\n- **Trải nghiệm liền mạch.** Khách xem trên mạng, thử ở cửa hàng, nhận tại nhà.\n- **AI trong sáng tạo và chăm sóc.** Nhanh hơn, nhưng dễ na ná nhau nếu thiếu định vị.\n- **Người sáng tạo nội dung nhỏ.** Ít người theo dõi nhưng được tin hơn trong một nhóm cụ thể.\n- **Thương hiệu xanh.** Giảm tác động đến môi trường **và chứng minh được**. Nói quá sự thật gọi là \"tẩy xanh\" (greenwashing).\n- **Cân bằng ngắn hạn và dài hạn.** Vừa bán hàng hôm nay, vừa nuôi nhận biết cho năm sau.\n\n> [!TIP] Góc nhìn Việt Nam\n> Cuộc khảo sát Hàng Việt Nam chất lượng cao 2026 hỏi gần **22.000 người tiêu dùng**. Báo cáo chia khách thành ba nhóm: khoảng 40% phòng thủ và nhạy với giá, khoảng 45% cân bằng giá với chất lượng và chuộng nhãn quen, khoảng 15% nâng cấp, quan tâm sức khỏe và sản phẩm xanh. Hơn 80% nói có biết về tiêu dùng xanh, nhưng mức thực hành chỉ 2,6 trên 5, và phần lớn chỉ chịu trả thêm 5 đến 10% cho sản phẩm xanh. **Nói quan tâm chưa phải là mua.**\n> Nguồn: [Trung tâm BSA, tháng 3/2026](https://bsa.org.vn/xu-huong-thi-truong-qua-cuoc-khao-sat-hvnclc-2026/)\n\n> [!EXAMPLE] Ví dụ 2: Sản phẩm xanh nên bán giá bao nhiêu? (số liệu giả định)\n> **Nước giặt thường** giá 100.000 đồng, giá vốn 65.000 đồng, lãi góp 35.000 đồng.\n> **Bản xanh** có giá vốn 78.000 đồng. Nếu giữ lãi góp 35.000 đồng thì phải bán 113.000 đồng, cao hơn 13%.\n> **Phần lớn khách chỉ trả thêm tối đa 10%,** tức 110.000 đồng, lãi góp còn 32.000 đồng.\n> **Ba lựa chọn:** bán 110.000 đồng và chịu lãi mỏng hơn 3.000 đồng, bán túi nạp lại để giảm giá vốn, hoặc chỉ bán bản xanh cho nhóm nâng cấp.\n> **Nhóm nên thử** túi nạp lại trước, vì vừa rẻ hơn vừa đúng lời hứa giảm rác.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=M436ngyS8xo",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i04_art2",
      "moduleId": "brd_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Sản phẩm và giá đang nói gì về thương hiệu?",
      "summary": "Xây chiến lược sản phẩm và chiến lược giá phục vụ định vị.",
      "contentText": "> Câu hỏi của bài: **đối thủ hạ giá 20%. Hạ theo thì mất lãi, không hạ thì mất khách. Còn cách thứ ba không?**\n\nHọc xong bài này, bạn thiết kế được sản phẩm và mức giá khớp với định vị, tính được giá theo giá trị và điểm hòa vốn khi đổi giá *(CLO3)*.\n\n## 1. Chiến lược sản phẩm\n\nSản phẩm là **bằng chứng** mạnh nhất của thương hiệu. Hãy nhìn nó qua ba lớp:\n\n- **Lợi ích cốt lõi:** khách thật sự mua điều gì? Mua máy khoan là mua cái lỗ trên tường.\n- **Sản phẩm cụ thể:** chất lượng, tính năng, kiểu dáng, bao bì, tên.\n- **Phần tăng thêm:** bảo hành, giao hàng, hướng dẫn, chăm sóc sau bán.\n\nBốn quyết định về sản phẩm ảnh hưởng đến thương hiệu:\n\n1. **Mức chất lượng** và sự **ổn định**. Một lô kém làm hỏng công sức của mười lô tốt.\n2. **Trải nghiệm trước, trong và sau khi mua.** Hướng dẫn dùng và cách đổi trả cũng là sản phẩm.\n3. **Danh mục.** Mỗi món phải có vai trò: món chủ lực, món mở cửa, món tạo hình ảnh.\n4. **Vòng đời.** Cải tiến trước khi khách chán, bỏ món làm yếu hình ảnh chung.\n\n> [!EXAMPLE] Ví dụ 1: Cắt món nào? (số liệu giả định)\n> **Tiệm bánh** định vị \"bánh nhà làm, ít ngọt\" có bốn món. Lãi góp mỗi tháng:\n> **Bánh mì hạt:** 28 triệu đồng, rất đúng định vị. **Bánh chuối:** 15 triệu đồng, đúng định vị.\n> **Bánh kem trang trí:** 12 triệu đồng, trái định vị vì rất ngọt, chiếm 40% giờ làm.\n> **Bánh quy yến mạch:** 5 triệu đồng, đúng định vị, chiếm 5% giờ làm.\n> **Nếu chỉ nhìn tiền,** bánh quy bị cắt trước. **Nhìn theo giờ làm,** bánh kem mang lại 12 chia 40 = 0,3 triệu đồng cho mỗi 1% giờ làm, bánh quy mang lại 5 chia 5 = 1 triệu đồng.\n> **Quyết định:** bỏ dần bánh kem, dành thời gian cho bánh mì hạt.\n\n## 2. Chiến lược giá\n\nGiá là **tín hiệu**. Khi khách khó đánh giá chất lượng, họ dùng giá để đoán. Có ba cách định giá:\n\n- **Theo chi phí:** giá vốn cộng một khoản lãi. Dễ làm, nhưng không nói gì về giá trị.\n- **Theo cạnh tranh:** ngang, cao hoặc thấp hơn đối thủ.\n- **Theo giá trị cảm nhận:** khách được lợi bao nhiêu thì giá dựa vào đó. Cách này hợp nhất với xây dựng thương hiệu.\n\n| Chiến lược giá | Thông điệp gửi đến khách | Điều kiện |\n| :--- | :--- | :--- |\n| Giá cao cấp | \"Đáng đồng tiền, không phải ai cũng có\" | Khác biệt thật, kênh và dịch vụ tương xứng |\n| Giá tốt mỗi ngày | \"Không cần chờ khuyến mãi\" | Chi phí thấp, quy mô lớn |\n| Giá thâm nhập | \"Hãy thử đi\" | Có lộ trình trở về giá thường |\n| Giá theo gói | \"Mua đủ bộ thì lợi hơn\" | Các món thật sự dùng cùng nhau |\n| Giá theo phân khúc | \"Có bản dành cho bạn\" | Khác nhau rõ, khách không thấy bị thiệt |\n\n> [!EXAMPLE] Ví dụ 2: Hạ giá theo đối thủ có đáng không? (số liệu giả định)\n> **Bình giữ nhiệt** giá 300.000 đồng, giá vốn 180.000 đồng, mỗi tháng bán 1.000 bình. Lãi góp 120 triệu đồng.\n> **Nếu hạ 20%:** giá 240.000 đồng, lãi góp mỗi bình 60.000 đồng. Muốn giữ 120 triệu đồng phải bán 2.000 bình, tức **gấp đôi**.\n> **Nếu không hạ và mất 15% khách:** bán 850 bình, lãi góp 850 × 120.000 = 102 triệu đồng.\n> **Cách thứ ba:** giữ giá, thêm thay nắp miễn phí trong 2 năm, tốn 9.000 đồng mỗi bình, chỉ mất 5% khách. Bán 950 bình, lãi góp 950 × 111.000 = 105,45 triệu đồng.\n> **Kết luận:** cách thứ ba giữ được lãi cao hơn cách \"không làm gì\" và không dạy khách chờ giảm giá.\n\nĐó là câu trả lời cho câu hỏi đầu bài: còn cách thứ ba là **tăng giá trị thay vì giảm giá**. Cũng có thể ra một dòng rẻ hơn dưới tên khác để không kéo tên chính xuống.\n\n## 3. Giữ giá trị khi khuyến mãi\n\nKhuyến mãi không xấu, nếu có **lý do, có giới hạn và đúng định vị**: mừng sinh nhật hãng, tặng quà cho khách quen, đổi vỏ cũ. Tránh giảm sâu liên tục, tăng giá trước rồi giảm, hoặc điều kiện khó hiểu. Các hành vi gây hiểu nhầm về giá vừa làm mất lòng tin vừa có thể vi phạm pháp luật.",
      "config": {},
      "estimatedMinutes": 27,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=menKGy3GCpY",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i04_art3",
      "moduleId": "brd_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Bán ở đâu và nói gì để thương hiệu không lệch pha?",
      "summary": "Chọn kênh phân phối và phối hợp các công cụ xúc tiến theo định vị.",
      "contentText": "> Câu hỏi của bài: **có mặt ở mọi nơi là tốt cho nước suối. Vì sao lại có thể hại một nhãn túi xách cao cấp?**\n\nHọc xong bài này, bạn chọn được độ phủ kênh, phối hợp được các công cụ truyền thông và chia được ngân sách *(CLO3, CLO4, CLO5)*.\n\n## 1. Chiến lược phân phối\n\nNơi bán nói thay cho thương hiệu. Có ba mức độ phủ:\n\n| Mức phủ | Cách làm | Hợp với | Rủi ro |\n| :--- | :--- | :--- | :--- |\n| Rộng khắp | Càng nhiều điểm bán càng tốt | Đồ dùng hằng ngày, giá thấp | Khó kiểm soát trưng bày và giá |\n| Chọn lọc | Một số điểm bán đạt chuẩn | Thời trang, điện tử, mỹ phẩm | Phải huấn luyện và kiểm tra |\n| Độc quyền | Một nơi cho mỗi khu vực | Hàng cao cấp, xe | Phụ thuộc vào ít đối tác |\n\nĐó là câu trả lời cho câu hỏi đầu bài. Nước suối cần **tiện**, còn túi xách cao cấp bán **sự chọn lọc**. Bày túi ở quầy tạp hóa làm mất lý do để trả giá cao.\n\n**Kênh trực tiếp** (cửa hàng riêng, trang web, ứng dụng) giúp kiểm soát trải nghiệm và hiểu khách, nhưng tốn tiền. **Kênh gián tiếp** (đại lý, siêu thị, sàn thương mại điện tử) đi nhanh hơn nhưng phải chia lãi và chia quyền kiểm soát. Nếu bán cả hai, hãy thống nhất giá và chính sách để các kênh không phá nhau.\n\n> [!EXAMPLE] Ví dụ 1: Có nên lên sàn thương mại điện tử? (số liệu giả định)\n> **Nhãn nến thơm** bán giá 250.000 đồng, giá vốn 90.000 đồng.\n> **Trang web riêng:** quảng cáo 70.000 đồng, giao hàng 25.000 đồng mỗi đơn. Còn 250 − 90 − 70 − 25 = 65 nghìn đồng.\n> **Trên sàn:** phí 15% là 37.500 đồng, mã giảm giá 30.000 đồng, giao hàng 10.000 đồng. Còn 250 − 90 − 37,5 − 30 − 10 = 82,5 nghìn đồng.\n> **Sàn lãi hơn 17.500 đồng mỗi đơn** nhưng hãng không có thông tin liên hệ của khách và phải đứng cạnh hàng giá 60.000 đồng.\n> **Quyết định:** dùng sàn để khách mới thử hộp nhỏ, đặt thiệp mời đăng ký bảo hành trên trang web trong hộp.\n> **Chỉ số theo dõi:** tỷ lệ khách từ sàn đăng ký trên trang web, mục tiêu 20%.\n\n## 2. Chiến lược xúc tiến hỗn hợp\n\n**Xúc tiến hỗn hợp** là việc phối hợp nhiều công cụ để truyền **cùng một** thông điệp:\n\n- **Quảng cáo:** tạo nhận biết và liên tưởng.\n- **Quan hệ công chúng:** tạo lòng tin qua tin bài, sự kiện, hoạt động cộng đồng.\n- **Khuyến mãi:** thúc đẩy dùng thử, mua lại.\n- **Bán hàng cá nhân:** giải thích món phức tạp.\n- **Marketing trực tiếp và kỹ thuật số:** nói chuyện riêng, đo được từng bước.\n\nMỗi công cụ mạnh ở một tầng của kim tự tháp. Quảng cáo giỏi ở tầng 1 và 2, người dùng thật và nhân viên giỏi ở tầng 3, chăm sóc khách quen giỏi ở tầng 4.\n\n## 3. Kể chuyện thương hiệu\n\nDonald Miller gợi ý: **khách hàng là nhân vật chính, thương hiệu là người dẫn đường**. Một câu chuyện ngắn gồm: khách muốn gì, đang vướng gì, thương hiệu hiểu và giúp thế nào, khách cần làm gì tiếp, cuộc sống tốt hơn ra sao. Nhiều hãng làm ngược lại, chỉ kể mình thành lập năm nào và có bao nhiêu giải thưởng.\n\n## 4. Chia ngân sách\n\n> [!EXAMPLE] Ví dụ 2: Ngân sách theo mục tiêu (số liệu giả định)\n> **Nhãn sữa chua ở Bài 4.1** có 600 triệu đồng, mục tiêu tăng tỷ lệ \"thấy tốt và đáng tin\" từ 18% lên 28% trong 6 tháng.\n> **Mời dùng thử tại 30 siêu thị:** 30 × 9 triệu = 270 triệu đồng.\n> **Video người dùng thật và kết quả kiểm nghiệm:** 120 triệu đồng.\n> **20 người sáng tạo nội dung nhỏ:** 20 × 5 triệu = 100 triệu đồng.\n> **Phiếu mua lại lần hai:** 60 triệu đồng. **Khảo sát trước và sau:** 50 triệu đồng.\n> **Tổng:** 270 + 120 + 100 + 60 + 50 = 600 triệu đồng.\n> **Điều đáng chú ý:** 390 triệu đồng, tức 65%, dành cho trải nghiệm và bằng chứng, đúng tầng bị hổng.\n\n## 5. Dùng công nghệ có trách nhiệm\n\nCông cụ quản lý khách hàng, email tự động, phân tích web và AI giúp nhóm nhỏ làm được nhiều việc. Hãy nhớ: xin đồng ý trước khi thu dữ liệu, ghi rõ nội dung được trả tiền, có người kiểm tra trước khi đăng nội dung do AI viết. Bài học: công cụ giúp nói **nhanh hơn**, định vị quyết định nói **điều gì**.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Dừng ở nhận biết.** Biết tên chỉ là tầng đầu tiên của tài sản thương hiệu.\n> **Trình bày bốn quyết định rời rạc.** Phải chỉ ra sản phẩm, giá, kênh, xúc tiến cùng phục vụ một định vị.\n> **Cho rằng giá cao luôn tạo thương hiệu cao cấp.** Giá cao mà không có khác biệt thì chỉ là đắt.\n> **Coi độ phủ rộng luôn tốt.** Mức phủ phải khớp với định vị.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Khảo sát 400 người: 320 người biết, 240 người hiểu đúng, 60 người tin, 30 người trung thành. Tầng nào bị hổng nhất?\n2. Sản phẩm giá 200.000 đồng, giá vốn 120.000 đồng, bán 500 chiếc. Nếu giảm giá 10%, phải bán bao nhiêu chiếc để giữ lãi góp?\n3. Chọn một thương hiệu và chỉ ra một chỗ mà giá, kênh hoặc quảng cáo không khớp với định vị của nó.\n\n*Đáp án: (1) Tỷ lệ chuyển tiếp là 75%, 25%, 50%, nên hổng nhất ở bước từ hiểu sang tin. (2) Lãi góp cũ 80.000 × 500 = 40 triệu đồng, lãi mới mỗi chiếc 60.000 đồng, cần 667 chiếc. (3) Câu mở, hãy nêu bằng chứng cụ thể.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [A Great Marketing Textbook, mục Brand Equity: đo tài sản thương hiệu và lòng trung thành](https://pressbooks.pub/agreatmarketingtextbook/chapter/reading-brand-equity/).\n- [A Great Marketing Textbook, phần Pricing Strategies: chiến lược giá](https://pressbooks.pub/agreatmarketingtextbook/part/module-pricing-strategies/).",
      "config": {},
      "estimatedMinutes": 27,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i04_fc",
      "moduleId": "brd_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Marketing tạo giá trị thương hiệu (7 thẻ)",
      "summary": "Ghi nhớ tài sản thương hiệu, xu hướng và bốn chiến lược marketing.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "brd_fc04_1",
            "front": "Tài sản thương hiệu là gì?",
            "back": "Phần giá trị tăng thêm mà cái tên mang lại cho sản phẩm."
          },
          {
            "id": "brd_fc04_2",
            "front": "Bốn tầng của kim tự tháp Keller?",
            "back": "Nhận biết, ý nghĩa, phản ứng và quan hệ."
          },
          {
            "id": "brd_fc04_3",
            "front": "Năm phần tài sản thương hiệu theo Aaker?",
            "back": "Nhận biết, chất lượng cảm nhận, liên tưởng, trung thành và tài sản độc quyền khác."
          },
          {
            "id": "brd_fc04_4",
            "front": "Định giá theo giá trị cảm nhận là gì?",
            "back": "Đặt giá dựa trên lợi ích mà khách thấy mình nhận được."
          },
          {
            "id": "brd_fc04_5",
            "front": "Ba mức độ phủ phân phối?",
            "back": "Rộng khắp, chọn lọc và độc quyền."
          },
          {
            "id": "brd_fc04_6",
            "front": "Tẩy xanh là gì?",
            "back": "Nói quá hoặc nói sai về lợi ích môi trường của sản phẩm."
          },
          {
            "id": "brd_fc04_7",
            "front": "Trong câu chuyện thương hiệu, ai là nhân vật chính?",
            "back": "Khách hàng, còn thương hiệu là người dẫn đường."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i04_quiz",
      "moduleId": "brd_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Marketing tạo giá trị thương hiệu (8 câu • 12 phút)",
      "summary": "Kiểm tra tài sản thương hiệu, xu hướng, sản phẩm, giá, phân phối và xúc tiến.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "brd_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Tầng dưới cùng của kim tự tháp Keller trả lời câu hỏi nào của khách?",
            "options": [
              {
                "id": "a",
                "text": "Bạn là ai?"
              },
              {
                "id": "b",
                "text": "Tôi gắn bó với bạn đến đâu?"
              },
              {
                "id": "c",
                "text": "Tôi thấy gì về bạn?"
              },
              {
                "id": "d",
                "text": "Bạn đáng giá bao nhiêu tiền?"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tầng đầu tiên là nhận biết. Khách phải biết bạn là ai trước khi hiểu và tin.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "brd_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát 600 người: 480 người biết, 360 người hiểu, 90 người tin, 54 người trung thành. Nên dồn sức vào việc gì?",
            "options": [
              {
                "id": "a",
                "text": "Mua thêm quảng cáo để nhiều người biết tên"
              },
              {
                "id": "b",
                "text": "Tặng quà cho khách trung thành"
              },
              {
                "id": "c",
                "text": "Đổi logo"
              },
              {
                "id": "d",
                "text": "Đưa bằng chứng và cho dùng thử để khách tin"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tỷ lệ chuyển tiếp là 75%, 25%, 60%. Chỗ hổng nằm giữa hiểu và tin.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "brd_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Hãng tự nhận cao cấp nhưng tuần nào cũng giảm 50%. Hậu quả dễ xảy ra nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Khách tin hãng cao cấp hơn"
              },
              {
                "id": "b",
                "text": "Khách coi giá giảm là giá thật và nghi ngờ định vị"
              },
              {
                "id": "c",
                "text": "Chi phí sản xuất giảm"
              },
              {
                "id": "d",
                "text": "Nhãn hiệu tự động hết hiệu lực"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Khách suy ra định vị từ giá và cách bán, không từ lời hãng nói.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "brd_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Sản phẩm giá 500.000 đồng, giá vốn 300.000 đồng, bán 600 chiếc. Nếu giảm giá 20%, cần bán bao nhiêu chiếc để giữ nguyên lãi góp?",
            "options": [
              {
                "id": "a",
                "text": "720 chiếc"
              },
              {
                "id": "b",
                "text": "900 chiếc"
              },
              {
                "id": "c",
                "text": "1.200 chiếc"
              },
              {
                "id": "d",
                "text": "1.500 chiếc"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lãi góp cũ 200.000 × 600 = 120 triệu đồng. Giá mới 400.000 đồng, lãi góp 100.000 đồng mỗi chiếc, cần 1.200 chiếc.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "brd_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Nhãn đồng hồ cao cấp nên chọn mức phủ nào?",
            "options": [
              {
                "id": "a",
                "text": "Rộng khắp, có mặt ở mọi tiệm tạp hóa"
              },
              {
                "id": "b",
                "text": "Bất kỳ nơi nào chịu lấy hàng"
              },
              {
                "id": "c",
                "text": "Chọn lọc hoặc độc quyền, ở điểm bán đạt chuẩn"
              },
              {
                "id": "d",
                "text": "Chỉ bán ở chợ đêm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nơi bán phải giữ được cảm giác chọn lọc và dịch vụ tương xứng với giá.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "brd_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm dùng AI viết 200 bài đăng mỗi tháng nhưng khách nói \"bài nào cũng giống hãng khác\". Nguyên nhân gốc là gì?",
            "options": [
              {
                "id": "a",
                "text": "Thiếu định vị và giọng văn riêng để hướng dẫn công cụ"
              },
              {
                "id": "b",
                "text": "AI viết chưa đủ nhiều"
              },
              {
                "id": "c",
                "text": "Khách không thích đọc"
              },
              {
                "id": "d",
                "text": "Hãng không trả tiền quảng cáo"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Công cụ giúp nói nhanh hơn. Định vị quyết định nói điều gì và nói bằng giọng nào.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "brd_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Trước khi gửi email cá nhân hóa, hãng cần làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Mua danh sách email từ người khác"
              },
              {
                "id": "b",
                "text": "Ẩn cách từ chối nhận tin"
              },
              {
                "id": "c",
                "text": "Gửi cho tất cả để tiết kiệm thời gian"
              },
              {
                "id": "d",
                "text": "Xin đồng ý và nói rõ dùng dữ liệu để làm gì"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Dữ liệu phải do khách tự nguyện cung cấp và khách phải từ chối được dễ dàng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "brd_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Bán trên sàn giá 200.000 đồng, giá vốn 80.000 đồng, phí sàn 15%, mã giảm giá 20.000 đồng, giao hàng 10.000 đồng. Lãi góp mỗi đơn là:",
            "options": [
              {
                "id": "a",
                "text": "90.000 đồng"
              },
              {
                "id": "b",
                "text": "60.000 đồng"
              },
              {
                "id": "c",
                "text": "50.000 đồng"
              },
              {
                "id": "d",
                "text": "120.000 đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phí sàn 30.000 đồng. 200.000 − 80.000 − 30.000 − 20.000 − 10.000 = 60.000 đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=3jlLHqrr5FA",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i05_art",
      "moduleId": "brd_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Cái tên này còn mang thêm được sản phẩm nào?",
      "summary": "Hiểu vì sao phải phát triển thương hiệu, bốn hướng phát triển và cách kiểm tra khi mở rộng.",
      "contentText": "> Câu hỏi của bài: **hãng kem đánh răng nổi tiếng muốn bán món ăn đông lạnh cùng tên. Vì sao bạn thấy ngại?**\n\nHọc xong bài này, bạn chọn được hướng phát triển và chấm được độ phù hợp trước khi mở rộng *(CLO3, CLO6)*.\n\n## 1. Vì sao phải phát triển và mở rộng thương hiệu?\n\n- **Thị trường cũ chững lại.** Khách đã mua đủ, đối thủ đông lên.\n- **Tận dụng lòng tin đã có.** Khách sẵn lòng thử món mới mang tên quen, nên tốn ít tiền giới thiệu hơn.\n- **Giữ khách khi nhu cầu đổi.** Sinh viên đi làm, người độc thân có con.\n- **Chia rủi ro** khi một ngành gặp khó.\n- **Làm mới hình ảnh** nếu món mới mang đến ý nghĩa mới.\n\nMở rộng cũng là cách nhanh nhất để **làm loãng** một thương hiệu mạnh. Vì vậy cần kiểm tra trước.\n\n## 2. Bốn hướng phát triển\n\n| | Sản phẩm trong ngành đang làm | Sản phẩm ở ngành mới |\n| :--- | :--- | :--- |\n| **Dùng tên cũ** | Mở rộng dòng: thêm vị, cỡ, phiên bản | Mở rộng thương hiệu: sang ngành khác |\n| **Dùng tên mới** | Đa thương hiệu: thêm nhãn cùng ngành | Thương hiệu mới: tên mới, ngành mới |\n\n- **Mở rộng dòng** (line extension) ít rủi ro nhất, nhưng dễ lấn doanh số lẫn nhau.\n- **Mở rộng thương hiệu** (brand extension) tiết kiệm tiền giới thiệu, nhưng thất bại sẽ ảnh hưởng đến tên gốc.\n- **Đa thương hiệu** phủ nhiều nhóm khách, nhưng tốn tiền nuôi từng tên.\n- **Thương hiệu mới** an toàn cho tên cũ, nhưng phải xây từ đầu.\n\nCó thêm hai cách mượn sức: **hợp tác thương hiệu** (co-branding), hai tên cùng đứng trên một sản phẩm, và **nhượng quyền sử dụng nhãn hiệu** (licensing), cho bên khác dùng tên và thu phí.\n\n> [!EXAMPLE] Ví dụ 1: Tính phần lấn doanh số (số liệu giả định)\n> **Nhãn trà chanh** ra thêm vị đào. Vị đào bán 30.000 chai mỗi tháng, lãi góp mỗi chai 3.000 đồng, tức 90 triệu đồng.\n> **Vị chanh giảm** từ 100.000 xuống 82.000 chai, lãi góp mỗi chai 4.000 đồng, tức mất 72 triệu đồng.\n> **Lãi góp tăng thật:** 90 − 72 = 18 triệu đồng.\n> **Tỷ lệ lấn:** 18.000 chia 30.000 = 60%.\n> **Chi phí quảng bá vị đào:** 25 triệu đồng mỗi tháng. Tính ra đang **lỗ 7 triệu đồng**.\n> **Bài học:** đừng báo cáo \"vị mới mang về 90 triệu đồng\". Hãy báo cáo phần tăng thêm.\n\n## 3. Bốn câu hỏi trước khi mở rộng\n\n1. **Có hợp không?** Khách có thấy món mới liên quan đến điều họ tin ở thương hiệu này?\n2. **Có mang theo được không?** Liên tưởng tốt có giúp ích ở ngành mới, hay lại gây hại?\n3. **Có khác biệt không?** Tên quen giúp khách thử lần đầu, sản phẩm tốt mới khiến họ mua lần hai.\n4. **Nếu thất bại thì sao?** Tên gốc bị ảnh hưởng đến mức nào?\n\nĐó là câu trả lời cho câu hỏi đầu bài: liên tưởng mạnh nhất của hãng là **vị bạc hà và làm sạch răng**. Liên tưởng đó giúp bán bàn chải, nước súc miệng, nhưng lại gây hại khi nghĩ đến món ăn. Tên càng gắn chặt với một công dụng thì càng khó đi xa.\n\n> [!EXAMPLE] Ví dụ 2: Chấm độ phù hợp (số liệu giả định)\n> **Thương hiệu ba lô \"bền, chống mưa\"** xét ba món. 80 khách chấm từ 1 đến 5 cho độ hợp, độ muốn mua, và nhóm chấm mức hại cho tên gốc nếu thất bại.\n> **Áo mưa:** hợp 4,6, muốn mua 4,1, mức hại 2. **Vali:** 4,3, 3,2, 2. **Nước hoa:** 1,4, 1,6, 4.\n> **Điểm:** hợp + muốn mua − mức hại. Áo mưa 6,7. Vali 5,5. Nước hoa âm 1,0.\n> **Quyết định:** làm áo mưa trước, bán thử 500 chiếc cho khách cũ. Nếu ít nhất 15% khách mua lại hoặc giới thiệu thì làm vali.\n> **Giới hạn của cách làm:** lời nói \"muốn mua\" luôn cao hơn việc mua thật.",
      "config": {},
      "estimatedMinutes": 27,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=aUqfADGEiCs",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i05_art2",
      "moduleId": "brd_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Nhiều nhãn trong một nhà nên xếp thế nào?",
      "summary": "So sánh các kiểu kiến trúc thương hiệu và chọn kiểu phù hợp.",
      "contentText": "> Câu hỏi của bài: **cùng một công ty làm bột giặt và nước khoáng. Có nên cho khách biết điều đó không?**\n\nHọc xong bài này, bạn vẽ được sơ đồ kiến trúc thương hiệu và giải thích được khi nào nên gắn, khi nào nên tách các cái tên *(CLO3, CLO1)*.\n\n## 1. Kiến trúc thương hiệu là gì?\n\n**Kiến trúc thương hiệu** là cách sắp xếp và quy định **quan hệ** giữa các tên trong một công ty: tên nào đứng trước, tên nào đứng sau, tên nào không nhắc đến nhau. Kiến trúc tốt giúp khách dễ chọn, công ty không phải nuôi quá nhiều tên và rủi ro không lan rộng.\n\n| Kiểu | Cách làm | Ưu điểm | Nhược điểm |\n| :--- | :--- | :--- | :--- |\n| Một thương hiệu chung (branded house) | Mọi món mang cùng tên | Tiết kiệm, món mới được tin ngay | Một món gặp chuyện, cả nhà bị ảnh hưởng |\n| Thương hiệu phụ (sub-brand) | Tên chung đi trước, tên riêng theo sau | Vừa mượn sức, vừa có cá tính | Dễ có quá nhiều tên phụ |\n| Thương hiệu được bảo chứng (endorsed) | Tên riêng nổi bật, có dòng \"của công ty X\" | Tự do hơn mà vẫn đáng tin | Phải nuôi hai tên |\n| Ngôi nhà của các thương hiệu (house of brands) | Mỗi món một tên độc lập | Phủ nhiều nhóm khách, khoanh vùng rủi ro | Tốn kém nhất |\n\nNhiều công ty dùng kiểu **kết hợp**. Điều quan trọng là có quy tắc, không phải đặt tên theo hứng.\n\nĐó là câu trả lời cho câu hỏi đầu bài: nếu liên tưởng của món này **làm hại** món kia thì nên tách. Nghĩ đến hóa chất tẩy rửa khi uống nước không phải điều hay, dù hai món đều an toàn. Tách tên không có nghĩa là giấu: tên và địa chỉ của tổ chức chịu trách nhiệm vẫn phải ghi trên nhãn hàng hóa.\n\n## 2. Hệ thống thứ bậc\n\nNhìn từ trên xuống, thường có bốn bậc: thương hiệu công ty, thương hiệu gia đình (dùng cho nhiều nhóm hàng), thương hiệu riêng (cho một nhóm hàng) và phiên bản. Trên bao bì, hãy quyết định bậc nào **to nhất**. Khách chỉ nên phải nhớ một đến hai tên cho mỗi lần mua.\n\n> [!TIP] Góc nhìn Việt Nam\n> Masan Consumer dùng nhiều tên cho nhiều nhu cầu: CHIN-SU cho nước chấm và gia vị, Vinacafé và Wake-up cho cà phê, Vĩnh Hảo cho nước khoáng. Trong một tên lại có mở rộng: từ Wake-up đã có nước tăng lực Wake-up 247. Năm 2026, công ty cho biết có 13 dòng sản phẩm được công nhận Thương hiệu quốc gia, và sản phẩm mới đóng góp khoảng 20% doanh thu trong giai đoạn 2017 đến 2025. Đây là số liệu do doanh nghiệp công bố. Khi phân tích, hãy tự hỏi: vì sao họ không đặt tất cả dưới một tên?\n> Nguồn: [Vietnam Logistics Review, tháng 10/2026](https://vlr.vn/tu-chin-su-vinacafe-den-vinh-hao-hanh-trinh-doi-moi-cua-nhung-thuong-hieu-viet-30139.html)\n\n## 3. Chọn kiểu nào?\n\nHãy trả lời năm câu hỏi. Càng nhiều câu trả lời \"có\" thì càng nên **tách tên**:\n\n1. Các món phục vụ những nhóm khách rất khác nhau?\n2. Mức giá chênh nhau nhiều?\n3. Liên tưởng của món này làm hại món kia?\n4. Rủi ro về an toàn hoặc uy tín của một món cao hơn hẳn?\n5. Công ty có đủ tiền nuôi thêm tên?\n\n> [!EXAMPLE] Ví dụ 1: Nuôi mấy tên thì vừa? (số liệu giả định)\n> **Công ty mỹ phẩm** có 5 nhãn, ngân sách thương hiệu 10 tỷ đồng mỗi năm. Muốn khách trong ngành nhớ đến, mỗi nhãn cần ít nhất 3 tỷ đồng.\n> **Chia đều:** 10 chia 5 = 2 tỷ đồng mỗi nhãn. Không nhãn nào đủ sức.\n> **Doanh thu:** nhãn A 60 tỷ, B 25 tỷ, C 8 tỷ, D 4 tỷ, E 3 tỷ đồng, tổng 100 tỷ đồng.\n> **Hai nhãn A và B** chiếm 85% doanh thu.\n> **Đề xuất:** giữ A, B và mỗi nhãn 4 tỷ đồng. Đưa C thành dòng phụ của A với 2 tỷ đồng. Ngừng D và E sau khi bán hết hàng.\n> **Phải giữ lại:** nhãn hiệu đã đăng ký của D và E, vì có thể bán hoặc cho thuê.\n\n> [!EXAMPLE] Ví dụ 2: Khi một món gặp sự cố (số liệu giả định)\n> **Công ty X** dùng một tên chung cho 4 dòng, mỗi dòng 50 tỷ đồng doanh thu. Một dòng bị thu hồi vì lỗi nhãn. Doanh thu dòng đó giảm 60%, ba dòng còn lại giảm 15%.\n> **Mất:** 50 × 60% = 30 tỷ đồng, cộng 150 × 15% = 22,5 tỷ đồng, tổng 52,5 tỷ đồng.\n> **Công ty Y** dùng bốn tên riêng, sự cố giống vậy. Ba dòng còn lại giảm 2%. Mất 30 + 3 = 33 tỷ đồng.\n> **Chênh lệch 19,5 tỷ đồng** giống như khoản bảo hiểm. Đổi lại, công ty Y phải nuôi bốn tên mỗi năm.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=HhvP3ji_3Tk",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i05_art3",
      "moduleId": "brd_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Thương hiệu mạnh đến đâu và đáng bao nhiêu tiền?",
      "summary": "Đo sức khỏe thương hiệu, tính điểm giới thiệu, định giá và đánh giá chiến lược.",
      "contentText": "> Câu hỏi của bài: **trang của hãng có 1 triệu người theo dõi. Thương hiệu đó có mạnh không?**\n\nHọc xong bài này, bạn lập được bảng theo dõi thương hiệu, tính được chỉ số chính và hiểu cách định giá thương hiệu *(CLO3, CLO5)*.\n\n## 1. Đánh giá để làm gì?\n\nĐánh giá thương hiệu trả lời ba câu hỏi khác nhau: khách **nghĩ gì** (sức khỏe), thương hiệu **đáng bao nhiêu tiền** (giá trị) và chiến lược **có hiệu quả không** (kết quả so với mục tiêu).\n\n| Nhóm chỉ số | Ví dụ | Lấy ở đâu? |\n| :--- | :--- | :--- |\n| Nhận biết | Nhớ ra đầu tiên, nhớ không cần gợi ý, nhận ra khi được gợi ý | Khảo sát |\n| Liên tưởng | Tỷ lệ gắn đúng ý định vị | Khảo sát, đánh giá của khách |\n| Cân nhắc và dùng | Có nghĩ đến khi mua, mua trong 3 tháng | Khảo sát, dữ liệu bán hàng |\n| Trung thành | Tỷ lệ mua lại, điểm giới thiệu | Dữ liệu khách hàng |\n| Tài chính | Mức giá cao hơn, thị phần, lãi góp | Kế toán, nghiên cứu thị trường |\n| Kỹ thuật số | Lượt tìm tên thương hiệu, sắc thái bình luận | Công cụ phân tích |\n\nĐó là câu trả lời cho câu hỏi đầu bài: **chưa biết được**. Số người theo dõi chỉ cho biết có người từng bấm một nút. Phải xem họ có nhớ, có tin và có mua không.\n\n## 2. Hai chỉ số hay dùng\n\n**Nhớ không cần gợi ý:** hỏi \"bạn hãy kể tên các hãng cà phê hòa tan\" trước khi đưa danh sách. Tên được kể đầu tiên là **nhớ ra đầu tiên** (top of mind).\n\n**Điểm giới thiệu ròng** (Net Promoter Score, NPS): hỏi \"khả năng bạn giới thiệu cho người quen là bao nhiêu, từ 0 đến 10?\". Người chấm 9 đến 10 là người ủng hộ, 7 đến 8 là trung lập, 0 đến 6 là không hài lòng. **NPS = tỷ lệ ủng hộ − tỷ lệ không hài lòng.**\n\n> [!EXAMPLE] Ví dụ 1: Bảng theo dõi hai kỳ (số liệu giả định)\n> **Nhãn nước ép** khảo sát 300 người mỗi kỳ, cùng câu hỏi, cùng cách chọn mẫu.\n> **Nhớ không cần gợi ý:** 54 người lên 81 người, tức 18% lên 27%.\n> **Gắn với \"không thêm đường\":** 90 lên 105 người, tức 30% lên 35%. Mục tiêu là 45%.\n> **NPS kỳ 1:** 120 người ủng hộ, 90 người không hài lòng. 40% − 30% = 10.\n> **NPS kỳ 2:** 126 người ủng hộ, 66 người không hài lòng. 42% − 22% = 20.\n> **Đọc kết quả:** nhiều người nhớ hơn và hài lòng hơn, nhưng **điều muốn được nhớ** vẫn chưa rõ.\n> **Việc cần làm:** đưa \"không thêm đường\" lên vị trí to nhất trên chai và trong mọi quảng cáo.\n\n## 3. Định giá thương hiệu\n\nCó ba hướng: **theo chi phí** đã bỏ ra, **theo thị trường** bằng cách so với thương vụ tương tự, và **theo thu nhập** mà thương hiệu sẽ tạo ra. Trong hướng thu nhập, cách **tiết kiệm phí bản quyền** (royalty relief) hỏi: nếu không sở hữu cái tên này, mỗi năm công ty phải trả bao nhiêu để thuê nó?\n\n> [!EXAMPLE] Ví dụ 2: Tính giá trị bằng phí bản quyền (số liệu giả định, đã đơn giản hóa)\n> **Doanh thu gắn với thương hiệu:** 200 tỷ đồng mỗi năm. **Mức phí bản quyền hợp lý:** 4%.\n> **Phí tiết kiệm được:** 200 × 4% = 8 tỷ đồng. **Trừ thuế 20%:** còn 6,4 tỷ đồng.\n> **Giả định** khoản này không đổi mãi mãi và tỷ lệ chiết khấu là 16%.\n> **Giá trị:** 6,4 chia 0,16 = 40 tỷ đồng.\n> **Nếu phí chỉ là 3%:** 200 × 3% × 0,8 = 4,8 tỷ đồng, giá trị còn 30 tỷ đồng.\n> **Bài học:** đổi một giả định nhỏ làm kết quả giảm 25%. Vì vậy hãy luôn hỏi \"giả định là gì?\" khi đọc một bảng xếp hạng.\n\nĐó cũng là lý do các bảng xếp hạng cho ra số khác nhau về cùng một thương hiệu.\n\n## 4. Đánh giá chiến lược thương hiệu\n\n1. **So với mục tiêu:** đạt, chưa đạt, vì sao?\n2. **So với đối thủ** trong cùng thời gian.\n3. **So với chính mình** ở kỳ trước.\n4. **Kiểm tra sự nhất quán:** định vị, nhận diện và marketing có cùng một câu chuyện?\n5. **Quyết định:** giữ, sửa, mở rộng hay dừng?\n\nHãy theo dõi mỗi quý với chỉ số nhanh và làm **kiểm toán thương hiệu** (brand audit) đầy đủ mỗi một đến hai năm. Phần thực hành cho bạn làm thật một lần.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm mở rộng dòng với mở rộng thương hiệu.** Thêm vị mới là mở rộng dòng, sang ngành mới là mở rộng thương hiệu.\n> **Quên trừ phần lấn doanh số.** Doanh số món mới không phải toàn bộ là tăng thêm.\n> **Tính NPS bằng điểm trung bình.** NPS là hiệu của hai tỷ lệ, có thể âm.\n> **So hai kỳ khảo sát khác câu hỏi hoặc khác mẫu.** Kết quả không so được.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Vị mới bán 20.000 gói, lãi góp mỗi gói 5.000 đồng. Vị cũ giảm 12.000 gói, lãi góp mỗi gói 6.000 đồng. Lãi góp tăng thật là bao nhiêu?\n2. Khảo sát 250 người: 100 người chấm 9 đến 10, 80 người chấm 7 đến 8, 70 người chấm 0 đến 6. NPS là bao nhiêu?\n3. Vẽ sơ đồ kiến trúc thương hiệu của một công ty có ít nhất ba nhãn và cho biết họ dùng kiểu nào.\n\n*Đáp án: (1) 100 − 72 = 28 triệu đồng. (2) 40% − 28% = 12. (3) Câu mở, hãy chỉ ra tên nào to nhất trên bao bì.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [A Great Marketing Textbook, mục Brand Development Strategies: phát triển và mở rộng thương hiệu](https://pressbooks.pub/agreatmarketingtextbook/chapter/reading-brand-strategies/).\n- [A Great Marketing Textbook, mục Brand Equity: các cách đo tài sản thương hiệu](https://pressbooks.pub/agreatmarketingtextbook/chapter/reading-brand-equity/).",
      "config": {},
      "estimatedMinutes": 29,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i05_fc",
      "moduleId": "brd_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Phát triển, mở rộng và đánh giá thương hiệu (7 thẻ)",
      "summary": "Ghi nhớ hướng phát triển, kiến trúc, chỉ số và cách định giá thương hiệu.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "brd_fc05_1",
            "front": "Mở rộng dòng là gì?",
            "back": "Dùng tên cũ cho phiên bản mới trong ngành đang làm, như vị mới, cỡ mới."
          },
          {
            "id": "brd_fc05_2",
            "front": "Mở rộng thương hiệu là gì?",
            "back": "Dùng tên cũ cho sản phẩm ở ngành mới."
          },
          {
            "id": "brd_fc05_3",
            "front": "Phần lấn doanh số là gì?",
            "back": "Doanh số món mới lấy từ món cũ của chính công ty, phải trừ ra khi tính phần tăng thêm."
          },
          {
            "id": "brd_fc05_4",
            "front": "Khi nào nên tách thành nhiều tên?",
            "back": "Khi khách, mức giá, liên tưởng hoặc rủi ro của các món khác nhau nhiều và công ty đủ tiền nuôi."
          },
          {
            "id": "brd_fc05_5",
            "front": "NPS tính thế nào?",
            "back": "Tỷ lệ người chấm 9 đến 10 trừ tỷ lệ người chấm 0 đến 6."
          },
          {
            "id": "brd_fc05_6",
            "front": "Cách tiết kiệm phí bản quyền hỏi điều gì?",
            "back": "Nếu không sở hữu cái tên, mỗi năm phải trả bao nhiêu để thuê nó."
          },
          {
            "id": "brd_fc05_7",
            "front": "Kiểm toán thương hiệu là gì?",
            "back": "Đợt kiểm tra toàn diện định vị, nhận diện, marketing và cảm nhận của khách về thương hiệu."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i05_quiz",
      "moduleId": "brd_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Phát triển, mở rộng và đánh giá thương hiệu (8 câu • 12 phút)",
      "summary": "Kiểm tra hướng phát triển, kiến trúc, đo lường và định giá thương hiệu.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "brd_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Hãng nước tương ra thêm loại ít muối, cùng tên. Đây là hướng nào?",
            "options": [
              {
                "id": "a",
                "text": "Đa thương hiệu"
              },
              {
                "id": "b",
                "text": "Mở rộng dòng"
              },
              {
                "id": "c",
                "text": "Mở rộng thương hiệu"
              },
              {
                "id": "d",
                "text": "Thương hiệu mới"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tên cũ và vẫn trong ngành đang làm nên là mở rộng dòng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "brd_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Vị mới mang về 150 triệu đồng lãi góp. Vị cũ mất 65 triệu đồng lãi góp. Quảng bá vị mới tốn 40 triệu đồng. Kết quả thật là:",
            "options": [
              {
                "id": "a",
                "text": "150 triệu đồng"
              },
              {
                "id": "b",
                "text": "110 triệu đồng"
              },
              {
                "id": "c",
                "text": "85 triệu đồng"
              },
              {
                "id": "d",
                "text": "45 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "150 − 65 − 40 = 45 triệu đồng. Phải trừ cả phần lấn doanh số và tiền quảng bá.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "brd_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Hãng thuốc diệt côn trùng muốn bán bánh kẹo cùng tên. Vấn đề lớn nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Liên tưởng của tên gốc gây hại cho món mới"
              },
              {
                "id": "b",
                "text": "Bánh kẹo không cần thương hiệu"
              },
              {
                "id": "c",
                "text": "Luật cấm một công ty có hai ngành"
              },
              {
                "id": "d",
                "text": "Tên quá ngắn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Liên tưởng về hóa chất không mang sang thực phẩm được, dù tên rất nổi tiếng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "brd_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Kiểu kiến trúc nào dùng một tên chung cho mọi sản phẩm?",
            "options": [
              {
                "id": "a",
                "text": "Ngôi nhà của các thương hiệu"
              },
              {
                "id": "b",
                "text": "Thương hiệu được bảo chứng"
              },
              {
                "id": "c",
                "text": "Một thương hiệu chung"
              },
              {
                "id": "d",
                "text": "Nhãn hàng riêng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Kiểu này tiết kiệm nhưng rủi ro dễ lan sang mọi món.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "brd_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát 400 người: 180 người chấm 9 đến 10, 120 người chấm 7 đến 8, 100 người chấm 0 đến 6. NPS là:",
            "options": [
              {
                "id": "a",
                "text": "45"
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
                "text": "20"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Ủng hộ 45%, không hài lòng 25%. 45 − 25 = 20.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "brd_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Báo cáo chỉ ghi \"trang có thêm 200.000 người theo dõi\". Cần bổ sung dữ liệu nào để biết thương hiệu mạnh lên?",
            "options": [
              {
                "id": "a",
                "text": "Số bài đã đăng"
              },
              {
                "id": "b",
                "text": "Tỷ lệ khách mục tiêu nhớ, tin và mua, so với kỳ trước"
              },
              {
                "id": "c",
                "text": "Màu sắc của các bài đăng"
              },
              {
                "id": "d",
                "text": "Số nhân viên phụ trách trang"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Số người theo dõi chỉ là chỉ số bề mặt. Phải nối nó với cảm nhận và hành vi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "brd_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Doanh thu 150 tỷ đồng, phí bản quyền 4%, thuế 20%, tỷ lệ chiết khấu 16%, khoản tiết kiệm không đổi mãi mãi. Giá trị thương hiệu là:",
            "options": [
              {
                "id": "a",
                "text": "30 tỷ đồng"
              },
              {
                "id": "b",
                "text": "37,5 tỷ đồng"
              },
              {
                "id": "c",
                "text": "6 tỷ đồng"
              },
              {
                "id": "d",
                "text": "24 tỷ đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "150 × 4% = 6 tỷ đồng, trừ thuế còn 4,8 tỷ đồng. 4,8 chia 0,16 = 30 tỷ đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "brd_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Công ty có 5 nhãn nhưng chỉ đủ tiền nuôi tốt 2 nhãn. Hướng nào hợp lý?",
            "options": [
              {
                "id": "a",
                "text": "Chia đều tiền cho cả 5 nhãn"
              },
              {
                "id": "b",
                "text": "Lập thêm nhãn thứ sáu"
              },
              {
                "id": "c",
                "text": "Tập trung vào nhãn mạnh, gộp hoặc ngừng nhãn yếu"
              },
              {
                "id": "d",
                "text": "Ngừng tất cả rồi làm lại"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Chia mỏng thì không nhãn nào đủ sức để được nhớ đến.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i05_present",
      "moduleId": "brd_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, thuyết trình nhóm (10%): Ý tưởng quản trị một thương hiệu",
      "summary": "Tuần 6: trình bày trong 15 phút và trả lời câu hỏi, chấm theo rubric thuyết trình của đề cương.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Quan sát, bằng chứng và lập luận phải do bạn làm. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu\n\nNhóm 3 đến 5 người trình bày **ý tưởng quản trị một thương hiệu tự chọn** trong 15 phút, sau đó trả lời câu hỏi trong 10 phút *(CLO1, CLO2, CLO3, CLO4, CLO5)*. Có thể chọn một thương hiệu đang có hoặc một thương hiệu nhóm muốn lập.\n\n**Bài trình bày gồm sáu phần:**\n\n1. **Thương hiệu và vấn đề:** ai là khách, thương hiệu đang ở đâu, vấn đề lớn nhất là gì. Đưa ra ít nhất một bằng chứng.\n2. **Định vị:** điểm tương đồng, điểm khác biệt, bản đồ định vị và câu định vị.\n3. **Nhận diện:** ba dấu hiệu chính và lý do chúng hợp với định vị. Nếu tự thiết kế, ghi rõ công cụ và quyền sử dụng hình, chữ.\n4. **Bốn quyết định marketing:** sản phẩm, giá, kênh, xúc tiến cùng kể một câu chuyện.\n5. **Phát triển:** một hướng mở rộng và kết quả bốn câu hỏi kiểm tra ở Bài 5.1.\n6. **Đo lường:** ba chỉ số, mức hiện tại hoặc mức giả định, mức cần đạt.\n\n**Quy tắc trình bày:** mỗi thành viên đều nói, mỗi trang chiếu một ý, số liệu có nguồn hoặc ghi rõ là giả định.\n\n**Trước khi nộp, hãy tự kiểm tra:** thử che tên thương hiệu xem câu định vị có còn riêng không, giá và kênh có khớp định vị không, đã tập đủ 15 phút chưa.\n\n**Cách nộp:** dán đường dẫn trang chiếu (cho phép xem), kèm video trình bày hoặc lịch trình bày trên lớp và bảng phân công của nhóm.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Tính phong phú trong nội dung",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đủ sáu phần, có ví dụ và bằng chứng riêng của nhóm."
          },
          {
            "criterion": "Tính khoa học trong nội dung",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Khái niệm đúng, phép tính đúng, số liệu có nguồn hoặc ghi rõ là giả định."
          },
          {
            "criterion": "Cấu trúc bài thuyết trình",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Các phần nối nhau từ vấn đề đến định vị, nhận diện, marketing và đo lường."
          },
          {
            "criterion": "Tính trực quan",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Trang chiếu dễ đọc, bản đồ định vị và hình ảnh giúp hiểu nhanh."
          },
          {
            "criterion": "Kỹ năng trình bày",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Dẫn dắt rõ ràng, lập luận thuyết phục, không đọc nguyên văn trang chiếu."
          },
          {
            "criterion": "Tương tác cử chỉ",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Nhìn người nghe, cử chỉ tự nhiên."
          },
          {
            "criterion": "Quản lý thời gian",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đúng 15 phút, linh hoạt điều chỉnh khi cần."
          },
          {
            "criterion": "Trả lời câu hỏi",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Trả lời đầy đủ, rõ ràng, nói thật điều chưa biết."
          },
          {
            "criterion": "Sự phối hợp trong nhóm",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Mọi thành viên đều nói, chia sẻ và hỗ trợ nhau."
          }
        ]
      },
      "estimatedMinutes": 90,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=gO8H4kRtnLc",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i06_art",
      "moduleId": "brd_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Chọn thương hiệu nào để phân tích và bắt đầu từ đâu?",
      "summary": "Tuần 7 và 8: chọn đối tượng, thu thập thông tin, phân tích STP và so sánh đối thủ.",
      "contentText": "> Câu hỏi của bài: **trang web của hãng nói họ \"được hàng triệu người tin dùng\". Bạn có được chép câu đó vào bài không?**\n\nHọc xong bài này, bạn chọn được thương hiệu phù hợp, lập được kho bằng chứng và tìm ra định vị thật của thương hiệu *(CLO1, CLO2, CLO4, CLO6)*.\n\n## 1. Sáu tuần thực hành\n\n| Tuần | Việc chính | Sản phẩm nộp cho nhóm |\n| :--- | :--- | :--- |\n| 7 | Chọn sản phẩm, dịch vụ và tìm hiểu tổng quan | Hồ sơ hai trang, kho bằng chứng |\n| 8 | Phân tích STP, thông điệp, đối thủ | Bản đồ định vị, câu định vị |\n| 9 | Phân tích hệ thống nhận diện | Bảng kiểm nhận diện |\n| 10 | Phân tích giá trị thương hiệu | Kim tự tháp có số liệu |\n| 11 | SWOT và đề xuất cải tiến | Bảng ba đề xuất |\n| 12 | Báo cáo, thuyết trình, hỏi đáp | Báo cáo hoàn chỉnh |\n\n## 2. Chọn đối tượng\n\nHãy chọn **một sản phẩm hoặc dịch vụ cụ thể**, không chọn cả tập đoàn. Một lựa chọn tốt có đủ bốn điều: bạn gặp được khách của nó, có điểm bán gần bạn, có ít nhất hai đối thủ rõ ràng và có thông tin công khai.\n\n> [!EXAMPLE] Ví dụ 1: Chọn giữa ba đối tượng\n> **Cho điểm từ 1 đến 5** theo bốn điều: gặp khách, có điểm bán, có đối thủ, có thông tin.\n> **Tập đoàn công nghệ nước ngoài:** 2, 1, 5, 5. Tổng 13.\n> **Chuỗi trà sữa có 6 cửa hàng trong thành phố:** 5, 5, 5, 3. Tổng 18.\n> **Quán nhỏ mới mở 2 tháng:** 4, 5, 4, 1. Tổng 14.\n> **Chọn chuỗi trà sữa.** Thông tin công khai hơi ít, nên nhóm dự trù thêm 20 cuộc phỏng vấn khách.\n\n## 3. Thu thập thông tin\n\n**Thông tin tổng quan** gồm: lịch sử và các mốc thay đổi, ngành và quy mô thị trường, sản phẩm và mức giá, khách hàng, kênh bán, đối thủ, tin tức trong 12 tháng qua.\n\nXếp nguồn theo độ tin cậy: số liệu cơ quan nhà nước, báo cáo kiểm toán, báo chí có kiểm chứng, nghiên cứu có nêu cách làm, thông tin của doanh nghiệp, bình luận trên mạng.\n\nĐó là câu trả lời cho câu hỏi đầu bài: được dẫn lại, nhưng phải ghi rõ **\"theo công bố của doanh nghiệp\"** và tìm nguồn khác để kiểm tra. Đó là lời quảng cáo, chưa phải sự thật.\n\nKho bằng chứng là một bảng tính gồm năm cột: nội dung, nguồn và đường dẫn, ngày xem, loại nguồn, mức tin cậy.\n\n## 4. Phân tích STP\n\n- **Phân khúc (S):** thị trường này có những nhóm khách nào? Chia theo nhu cầu, không chỉ theo tuổi.\n- **Mục tiêu (T):** thương hiệu đang nói với nhóm nào? Nhìn vào người mẫu quảng cáo, giờ mở cửa, giá, nơi bán.\n- **Định vị (P):** họ muốn được nhớ vì điều gì, và khách thật sự nhớ điều gì?\n\nBạn không có tài liệu nội bộ, nên hãy **suy ngược** từ việc họ làm.\n\n> [!EXAMPLE] Ví dụ 2: Suy ra định vị từ bằng chứng (số liệu giả định)\n> **Nhóm ghi lại 30 bài đăng gần nhất** của chuỗi trà sữa. **18 bài** nói về lá trà và cách pha, **8 bài** về khuyến mãi, **4 bài** về không gian.\n> **Thông điệp chính:** trà thật, chiếm 18 chia 30 = 60%.\n> **Phỏng vấn 20 khách** \"vì sao chọn quán này?\": 11 người nói \"gần trường\", 6 người nói \"vị trà đậm\", 3 người nói \"rẻ\".\n> **Khoảng cách:** hãng nói \"trà thật\", nhưng 55% khách chọn vì **tiện**, chỉ 30% nhắc đến vị trà.\n> **Kết luận tạm:** định vị mong muốn chưa đến được khách. Tuần 9 sẽ kiểm tra xem nhận diện tại quán có nói về trà không.\n\n## 5. So sánh với đối thủ\n\nLập bảng cho ba thương hiệu với cùng tiêu chí: khách mục tiêu, thông điệp chính, giá món bán chạy, số điểm bán, điểm khác biệt, bằng chứng. Sau đó vẽ bản đồ định vị với ít nhất **30 người** chấm điểm.\n\n> [!TIP] Góc nhìn Việt Nam\n> Khi phân tích thương hiệu Việt có bán ra nước ngoài, hãy kiểm tra họ đã đăng ký nhãn hiệu ở đó chưa. Báo Gia Lai cho biết cà phê Vĩnh Hiệp đã đăng ký thương hiệu tại Nhật Bản, Bỉ và Đức. Một cơ sở bánh tráng nộp đơn tại Mỹ năm 2023 và được cấp giấy năm 2024. Đây là loại bằng chứng nhỏ nhưng nói lên cách doanh nghiệp quản trị thương hiệu.\n> Nguồn: [Báo Gia Lai, tháng 3/2026](https://baogialai.com.vn/bao-ho-thuong-hieu-o-thi-truong-quoc-te-doanh-nghiep-khong-the-cham-chan-post582790.html)",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=bMEy0MCV62I",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i06_art2",
      "moduleId": "brd_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Nhìn một thương hiệu bằng con số thay vì cảm giác",
      "summary": "Tuần 9 và 10: lập bảng kiểm nhận diện, đo mức nhận ra và phân tích giá trị thương hiệu.",
      "contentText": "> Câu hỏi của bài: **\"Logo đẹp, bao bì bắt mắt, cửa hàng ấm cúng.\" Vì sao câu nhận xét này được rất ít điểm?**\n\nHọc xong bài này, bạn lập được bảng kiểm nhận diện, đo được mức nhận ra và vẽ được kim tự tháp giá trị có số liệu *(CLO1, CLO3, CLO4, CLO5)*.\n\n## 1. Bảng kiểm nhận diện\n\nGhi lại **ít nhất 10 điểm chạm**: biển hiệu, bao bì, cửa hàng, đồng phục, trang web, mạng xã hội, sàn bán hàng, tin nhắn trả lời, hóa đơn, xe giao hàng. Với mỗi điểm, chụp ảnh và chấm có hoặc không theo năm mục:\n\n1. Logo đúng một phiên bản.\n2. Màu đúng một bộ.\n3. Kiểu chữ đúng một bộ.\n4. Khẩu hiệu hoặc thông điệp chính có mặt.\n5. Giọng văn đúng tính cách.\n\n> [!EXAMPLE] Ví dụ 1: Tính điểm nhất quán (số liệu giả định)\n> **Chuỗi trà sữa, 10 điểm chạm.** Số điểm chạm đạt từng mục:\n> **Logo:** 9. **Màu:** 8. **Kiểu chữ:** 6. **Thông điệp \"trà thật\":** 3. **Giọng văn:** 7.\n> **Tổng:** 9 + 8 + 6 + 3 + 7 = 33 trên 50 mục, tức 66%.\n> **Phát hiện:** phần nhìn khá tốt, nhưng thông điệp chính chỉ có ở 3 trên 10 điểm, và **không có** trên ly.\n> **Nối với tuần 8:** điều này giải thích vì sao chỉ 30% khách nhắc đến vị trà.\n> **Đề xuất sớm:** in lên ly tên loại trà và giờ ủ. Mỗi khách sẽ cầm thông điệp đó trong tay khoảng 20 phút.\n\nĐó là câu trả lời cho câu hỏi đầu bài: \"đẹp\" là ý kiến, không kiểm tra được. \"3 trên 10 điểm chạm có thông điệp chính\" là **bằng chứng**, và nó dẫn đến một việc làm được.\n\n## 2. Đo mức nhận ra\n\nChe tên và logo, chỉ để lại màu, chữ hoặc hình ly. Cho **ít nhất 30 người** xem 5 giây rồi hỏi \"đây là hãng nào?\". Lặp lại với một đối thủ để có mốc so sánh.\n\n| Kết quả | Cách hiểu |\n| :--- | :--- |\n| Trên 50% nhận đúng | Dấu hiệu rất mạnh, hãy giữ |\n| Từ 20% đến 50% | Có nền, cần lặp lại đều hơn |\n| Dưới 20% | Dấu hiệu chung chung, dễ nhầm |\n\nBa ngưỡng này là quy ước để học, không phải chuẩn của ngành. Điều quan trọng hơn là so với đối thủ.\n\n## 3. Phân tích giá trị thương hiệu\n\nDùng kim tự tháp của Keller ở Bài 4.1 và viết **ít nhất hai câu hỏi khảo sát** cho mỗi tầng:\n\n- **Nhận biết:** \"Bạn hãy kể tên ba quán trà sữa.\" \"Bạn có biết quán này không?\"\n- **Ý nghĩa:** \"Quán này nổi bật vì điều gì?\" \"Bạn chấm vị trà mấy điểm?\"\n- **Phản ứng:** \"Bạn có tin nguyên liệu của quán không?\" \"Bạn thấy thế nào khi đến quán?\"\n- **Quan hệ:** \"Trong 4 tuần qua bạn mua mấy lần?\" \"Từ 0 đến 10, bạn có giới thiệu không?\"\n\nKhảo sát ít nhất 60 người nếu có thể. Ghi rõ hỏi ai, ở đâu, lúc nào. Khảo sát trong lớp chỉ nói về **lớp bạn**, không nói về cả thành phố.\n\n> [!EXAMPLE] Ví dụ 2: So hai thương hiệu theo tầng (số liệu giả định)\n> **60 sinh viên,** chuỗi trà sữa T và đối thủ K.\n> **Biết khi được gợi ý:** T 48 người, 80%. K 57 người, 95%.\n> **Nói đúng điểm nổi bật:** T 18 người, 30%. K 39 người, 65%.\n> **Tin vào nguyên liệu:** T 27 người, 45%. K 24 người, 40%.\n> **Mua từ 2 lần trở lên trong 4 tuần:** T 15 người, 25%. K 21 người, 35%.\n> **Điều bất ngờ:** T được tin nhiều hơn K, dù ít người biết điểm nổi bật.\n> **Ý nghĩa:** T có điểm mạnh thật mà chưa nói ra. Đó là cơ hội tốt hơn nhiều so với việc phải sửa một lời hứa sai.\n\n## 4. Làm đúng cách với người được hỏi\n\nXin phép trước khi hỏi và trước khi chụp ảnh trong cửa hàng. Không ghi tên, số điện thoại nếu không cần. Không giả làm người của hãng. Phân công rõ trong nhóm: ai hỏi, ai nhập số liệu, ai **kiểm tra lại** ngẫu nhiên 10% phiếu.\n\nDùng biểu mẫu trực tuyến và bảng tính để làm nhanh. Nếu nhờ AI phân nhóm câu trả lời mở, hãy tự đọc lại toàn bộ khi số phiếu ít hơn 100.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=I_6AVRGLXGA",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i06_art3",
      "moduleId": "brd_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Từ bảng SWOT đến ba đề xuất có người dám làm",
      "summary": "Tuần 11 và 12: tổng hợp, chọn đề xuất, viết báo cáo, thuyết trình và chuẩn bị bài tự luận.",
      "contentText": "> Câu hỏi của bài: **bảng SWOT có 20 ý. Ngày mai giám đốc hỏi \"vậy phải làm gì trước?\". Bạn trả lời thế nào?**\n\nHọc xong bài này, bạn viết được SWOT có bằng chứng, chọn được đề xuất, trình bày và bảo vệ được kết quả *(CLO2, CLO3, CLO4, CLO6)*.\n\n## 1. SWOT cho thương hiệu\n\n- **Điểm mạnh, điểm yếu:** bên trong, doanh nghiệp thay đổi được. Lấy từ bảng kiểm nhận diện và kim tự tháp.\n- **Cơ hội, thách thức:** bên ngoài, doanh nghiệp phải thích ứng. Lấy từ thị trường, đối thủ, luật.\n\nMỗi ý phải có **bằng chứng** và **ý nghĩa**. Không có hai điều này thì bỏ ý đó. Mỗi ô giữ tối đa ba ý.\n\n| Viết yếu | Viết tốt |\n| :--- | :--- |\n| Thương hiệu mạnh | 45% khách tin nguyên liệu, cao hơn đối thủ 5 điểm phần trăm, nên có thể nói về nguồn trà |\n| Marketing chưa tốt | Thông điệp chính chỉ có ở 3 trên 10 điểm chạm, nên khách không nhớ |\n| Nhiều đối thủ | Có 4 quán mới mở trong bán kính 1 km từ đầu năm, nên \"gần trường\" không còn là lợi thế |\n\n## 2. Từ SWOT đến đề xuất\n\nGhép các ô: dùng điểm mạnh để nắm cơ hội, dùng cơ hội để sửa điểm yếu, dùng điểm mạnh để chống thách thức, và tránh chỗ yếu gặp thách thức. Sau đó chấm **tác động, độ dễ làm và độ chắc chắn của bằng chứng**.\n\n> [!EXAMPLE] Ví dụ 1: Chọn ba trong năm đề xuất (số liệu giả định)\n> **Chấm từ 1 đến 5 rồi nhân ba điểm.**\n> **In tên trà và giờ ủ lên ly:** 4 × 5 × 4 = 80.\n> **Huấn luyện nhân viên giới thiệu một câu về trà:** 3 × 4 × 4 = 48.\n> **Thẻ khách quen:** 3 × 4 × 3 = 36.\n> **Mở thêm 10 cửa hàng:** 5 × 1 × 2 = 10.\n> **Đổi logo:** 1 × 3 × 1 = 3.\n> **Chọn ba ý đầu.** Hai ý sau tốn tiền mà không chạm đến chỗ hổng.\n\nĐó là câu trả lời cho câu hỏi đầu bài: đừng đọc lại 20 ý. Hãy nói **một việc làm trước, lý do và cách biết nó có tác dụng**.\n\n## 3. Viết một đề xuất đầy đủ\n\n> [!EXAMPLE] Ví dụ 2: Đề xuất một trang (số liệu giả định)\n> **Vấn đề:** 80% biết quán nhưng chỉ 30% nói đúng điểm nổi bật.\n> **Việc làm:** in lên ly tên loại trà và giờ ủ, thử ở 2 trong 6 cửa hàng, trong 8 tuần.\n> **Chi phí:** 2 cửa hàng × 8 tuần × 1.500 ly = 24.000 ly. Mỗi ly in thêm 200 đồng, tổng 4,8 triệu đồng, cộng thiết kế 3 triệu đồng, tức 7,8 triệu đồng.\n> **Mục tiêu:** tỷ lệ nói đúng điểm nổi bật ở 2 cửa hàng thử tăng từ 30% lên 45%.\n> **Cách đo:** hỏi 60 khách ở nhóm thử và 60 khách ở nhóm không thử, trước và sau.\n> **Rủi ro:** nhân viên ghi sai giờ ủ. Cách phòng: quản lý kiểm tra 3 lần mỗi ngày.\n> **Dừng nếu:** sau 8 tuần, mức tăng dưới 5 điểm phần trăm so với nhóm không thử.\n\n## 4. Báo cáo và thuyết trình tuần 12\n\n**Báo cáo** đi theo thứ tự: tóm tắt một trang, tổng quan, STP và định vị, nhận diện, giá trị thương hiệu, SWOT, ba đề xuất, giới hạn, nguồn và phụ lục.\n\n**Thuyết trình:** mở bằng phát hiện bất ngờ nhất, mỗi trang chiếu một ý, mọi người đều nói, để lại 5 phút hỏi đáp. Khi không biết câu trả lời, hãy nói \"nhóm chưa có dữ liệu, chúng em sẽ kiểm tra bằng cách...\".\n\n## 5. Chuẩn bị bài tự luận cuối kỳ\n\nBài thi tự luận chiếm **60%** điểm học phần. Mỗi câu trả lời nên có bốn phần: **khái niệm** nói bằng lời của bạn, **phân tích** nối với tình huống, **ví dụ hoặc con số**, và **kết luận** có điều kiện. Hãy luyện viết tay trong 90 phút với Bài tập 3.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Đưa cơ hội vào ô điểm mạnh.** Cơ hội nằm ngoài doanh nghiệp.\n> **Đề xuất không nối với phân tích.** Mỗi đề xuất phải chỉ về một phát hiện.\n> **Suy từ 60 sinh viên ra cả nước.** Hãy ghi rõ giới hạn của mẫu.\n> **Viết thuộc lòng định nghĩa.** Tình huống cần được phân tích, không chỉ nhắc lại lý thuyết.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Bảng kiểm 12 điểm chạm, 5 mục mỗi điểm. Số điểm đạt là 11, 10, 8, 5, 8. Điểm nhất quán là bao nhiêu phần trăm? Mục nào cần sửa trước?\n2. Đề xuất M được 5, 2, 3. Đề xuất N được 3, 5, 3. Theo cách nhân ba điểm, nên chọn đề xuất nào?\n3. Viết lại câu \"quán có dịch vụ tốt\" thành một ý SWOT có bằng chứng và ý nghĩa.\n\n*Đáp án: (1) 42 trên 60 mục, tức 70%. Mục thứ tư, thông điệp chính, chỉ đạt 5 trên 12. (2) M = 30, N = 45, chọn N. (3) Câu mở, hãy có con số hoặc quan sát cụ thể và chữ \"nên\".*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [A Great Marketing Textbook, mục Brand Positioning and Alignment: nền tảng thương hiệu](https://pressbooks.pub/agreatmarketingtextbook/chapter/reading-brand-positioning/).\n- [A Great Marketing Textbook, mục Brand Equity: đo tài sản thương hiệu](https://pressbooks.pub/agreatmarketingtextbook/chapter/reading-brand-equity/).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i06_fc",
      "moduleId": "brd_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Phần thực hành: Thực hành phân tích thương hiệu (7 thẻ)",
      "summary": "Ghi nhớ cách chọn đối tượng, thu thập bằng chứng, chấm điểm và đề xuất.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "brd_fc06_1",
            "front": "Bốn điều kiện để chọn thương hiệu phân tích?",
            "back": "Gặp được khách, có điểm bán gần, có ít nhất hai đối thủ rõ ràng, có thông tin công khai."
          },
          {
            "id": "brd_fc06_2",
            "front": "Kho bằng chứng gồm những cột nào?",
            "back": "Nội dung, nguồn và đường dẫn, ngày xem, loại nguồn, mức tin cậy."
          },
          {
            "id": "brd_fc06_3",
            "front": "Tìm định vị thật khi không có tài liệu nội bộ bằng cách nào?",
            "back": "Suy ngược từ thông điệp, giá, kênh bán và lời của khách."
          },
          {
            "id": "brd_fc06_4",
            "front": "Điểm nhất quán nhận diện tính thế nào?",
            "back": "Số mục đạt chia cho tổng số mục ở mọi điểm chạm."
          },
          {
            "id": "brd_fc06_5",
            "front": "Một ý SWOT tốt có những gì?",
            "back": "Phát hiện cụ thể, bằng chứng và ý nghĩa đối với quyết định."
          },
          {
            "id": "brd_fc06_6",
            "front": "Ba tiêu chí chọn đề xuất?",
            "back": "Tác động, độ dễ làm và độ chắc chắn của bằng chứng."
          },
          {
            "id": "brd_fc06_7",
            "front": "Một đề xuất đầy đủ gồm những gì?",
            "back": "Vấn đề, việc làm, chi phí, mục tiêu, cách đo, rủi ro và điều kiện dừng."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i06_quiz",
      "moduleId": "brd_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Phần thực hành: Thực hành phân tích thương hiệu (8 câu • 12 phút)",
      "summary": "Kiểm tra cách chọn đối tượng, dùng bằng chứng, phân tích và đề xuất.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "brd_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Trang của hãng ghi \"được hàng triệu người tin dùng\". Cách dùng đúng trong bài là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chép lại như một sự thật"
              },
              {
                "id": "b",
                "text": "Bỏ qua mọi thông tin của doanh nghiệp"
              },
              {
                "id": "c",
                "text": "Ghi \"theo công bố của doanh nghiệp\" và tìm nguồn khác để kiểm tra"
              },
              {
                "id": "d",
                "text": "Đổi thành \"hàng chục triệu người\""
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thông tin của doanh nghiệp có ích nhưng cần được ghi rõ nguồn và đối chiếu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Phần thực hành"
          },
          {
            "id": "brd_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong 40 bài đăng, 26 bài nói về độ bền. Trong 50 khách được hỏi, 10 người nhắc đến độ bền. Nhận xét nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Hãng nói về độ bền 65%, khách nhớ 20%, định vị chưa đến được khách"
              },
              {
                "id": "b",
                "text": "Khách nhớ độ bền nhiều hơn hãng nói"
              },
              {
                "id": "c",
                "text": "Hãng không nói về độ bền"
              },
              {
                "id": "d",
                "text": "Hai tỷ lệ bằng nhau"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "26 chia 40 = 65%, 10 chia 50 = 20%. Khoảng cách này là điều cần giải thích.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Phần thực hành"
          },
          {
            "id": "brd_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Bảng kiểm 10 điểm chạm, 5 mục mỗi điểm, đạt 9, 9, 7, 4, 6. Điểm nhất quán là:",
            "options": [
              {
                "id": "a",
                "text": "35%"
              },
              {
                "id": "b",
                "text": "50%"
              },
              {
                "id": "c",
                "text": "62%"
              },
              {
                "id": "d",
                "text": "70%"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tổng 35 trên 50 mục, tức 70%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Phần thực hành"
          },
          {
            "id": "brd_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Khi đo mức nhận ra, vì sao phải làm lại với một đối thủ?",
            "options": [
              {
                "id": "a",
                "text": "Để tăng số người trả lời"
              },
              {
                "id": "b",
                "text": "Để có mốc so sánh cho kết quả"
              },
              {
                "id": "c",
                "text": "Để chê đối thủ"
              },
              {
                "id": "d",
                "text": "Để không phải ghi nguồn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Một con số đứng riêng khó nói là cao hay thấp. Mốc so sánh giúp đọc kết quả.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Phần thực hành"
          },
          {
            "id": "brd_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "\"Luật mới rút ngắn thời gian thẩm định nhãn hiệu\" nên đặt ở ô nào của bảng SWOT cho một hãng bánh?",
            "options": [
              {
                "id": "a",
                "text": "Điểm mạnh"
              },
              {
                "id": "b",
                "text": "Điểm yếu"
              },
              {
                "id": "c",
                "text": "Cơ hội"
              },
              {
                "id": "d",
                "text": "Thách thức"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đây là thay đổi bên ngoài và có lợi cho doanh nghiệp muốn đăng ký nhãn hiệu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Phần thực hành"
          },
          {
            "id": "brd_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Chấm \"tác động, dễ làm, bằng chứng\" rồi nhân. Đề xuất nào nên làm trước?",
            "options": [
              {
                "id": "a",
                "text": "A: 5, 2, 2"
              },
              {
                "id": "b",
                "text": "B: 4, 4, 3"
              },
              {
                "id": "c",
                "text": "C: 3, 5, 3"
              },
              {
                "id": "d",
                "text": "D: 2, 5, 4"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tích lần lượt là 20, 48, 45 và 40. Đề xuất B cao nhất.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Phần thực hành"
          },
          {
            "id": "brd_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm khảo sát 60 bạn cùng lớp. Câu nào viết đúng giới hạn?",
            "options": [
              {
                "id": "a",
                "text": "Người Việt Nam thích thương hiệu này"
              },
              {
                "id": "b",
                "text": "Sinh viên cả nước tin thương hiệu này"
              },
              {
                "id": "c",
                "text": "Khách hàng luôn trung thành"
              },
              {
                "id": "d",
                "text": "Trong 60 sinh viên được hỏi, 27 người tin vào nguyên liệu của quán"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Kết quả chỉ nói về nhóm đã hỏi. Muốn nói rộng hơn phải có mẫu phù hợp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Phần thực hành"
          },
          {
            "id": "brd_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "In thông điệp lên ly tốn 200 đồng mỗi ly. Thử ở 3 cửa hàng, 6 tuần, mỗi cửa hàng 1.000 ly mỗi tuần, cộng thiết kế 2,4 triệu đồng. Tổng chi phí là:",
            "options": [
              {
                "id": "a",
                "text": "6 triệu đồng"
              },
              {
                "id": "b",
                "text": "3,6 triệu đồng"
              },
              {
                "id": "c",
                "text": "2,6 triệu đồng"
              },
              {
                "id": "d",
                "text": "18 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "3 × 6 × 1.000 = 18.000 ly. 18.000 × 200 = 3,6 triệu đồng, cộng 2,4 thành 6 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Phần thực hành"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i06_dossier",
      "moduleId": "brd_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, thực hành (10%): Hồ sơ phân tích một thương hiệu",
      "summary": "Tuần 7 đến 12: phân tích định vị, nhận diện, giá trị và đề xuất cải tiến, chấm theo rubric bài tập của đề cương.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Quan sát, bằng chứng và lập luận phải do bạn làm. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu\n\nNhóm 3 đến 5 người làm **hồ sơ phân tích một thương hiệu có thật** trong sáu tuần, theo các Bài 6.1, 6.2 và 6.3 *(CLO1, CLO2, CLO3, CLO4, CLO5, CLO6)*. Chọn một sản phẩm hoặc dịch vụ cụ thể mà nhóm gặp được khách hàng của nó.\n\n**Hồ sơ gồm sáu phần, mỗi tuần một phần:**\n\n1. **Tuần 7, tổng quan:** lịch sử, ngành, thị trường, lý do chọn, kho bằng chứng có ít nhất **15 mục**.\n2. **Tuần 8, định vị:** phân tích STP, thông điệp định vị, bảng so sánh với hai đối thủ, bản đồ có ít nhất 30 người chấm.\n3. **Tuần 9, nhận diện:** bảng kiểm ít nhất **10 điểm chạm**, điểm nhất quán, kết quả đo mức nhận ra.\n4. **Tuần 10, giá trị thương hiệu:** kim tự tháp bốn tầng có số liệu khảo sát, ghi rõ hỏi ai, ở đâu, khi nào.\n5. **Tuần 11, đề xuất:** SWOT mỗi ô tối đa ba ý, ba đề xuất đã chấm điểm, trong đó một đề xuất viết đầy đủ.\n6. **Tuần 12, báo cáo:** 3.000 đến 4.000 chữ, có tóm tắt một trang và phần giới hạn.\n\n**Phần bài học của nhóm (bắt buộc, 300 chữ):** điều nhóm đã hiểu sai lúc đầu, bằng chứng nào làm nhóm đổi ý, lần sau sẽ làm khác ở đâu.\n\n**Đạo đức khi thu thập dữ liệu:** xin phép trước khi hỏi và chụp ảnh, không ghi tên hay số điện thoại của người trả lời, không giả làm người của doanh nghiệp.\n\n**Trước khi nộp, hãy tự kiểm tra:** mỗi đề xuất có nối với một phát hiện không, số người trong các bảng có khớp nhau không, các đường dẫn nguồn có mở được không.\n\n**Cách nộp:** dán đường dẫn thư mục hồ sơ (cho phép xem), kèm tóm tắt 200 chữ và bảng phân công của nhóm.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Tác phong tham gia nghiêm túc",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đủ sáu phần, đúng hạn từng tuần, theo đúng quy định về đạo đức và trích nguồn."
          },
          {
            "criterion": "Thái độ tham gia tích cực",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Mọi thành viên đều góp việc và thảo luận, có bảng phân công và ghi chép họp nhóm."
          },
          {
            "criterion": "Phương pháp thu thập thông tin, số liệu khoa học",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Cách hỏi, chọn mẫu và nguồn phù hợp, tính đúng, nêu rõ giới hạn."
          },
          {
            "criterion": "Học được bài học kinh nghiệm có giá trị",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Bài học và đề xuất cụ thể, nối với phát hiện, có bằng chứng."
          }
        ]
      },
      "estimatedMinutes": 180,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i06_essay",
      "moduleId": "brd_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 3: Luyện viết tự luận cuối kỳ",
      "summary": "Bài viết cá nhân 90 phút theo tình huống, giúp làm quen với bài thi tự luận chiếm 60%.",
      "contentText": "> **Mức dùng AI: AI-0 (không dùng AI).** Đây là bài luyện cho kỳ thi tự luận, nên hãy tự viết và không mở tài liệu. Sau khi viết xong, bạn được mở lại bài học để tự chấm.\n\n## Yêu cầu\n\nViết cá nhân trong **90 phút**, trả lời cả ba câu *(CLO1, CLO2, CLO3)*. Bài thi thật chiếm 60% điểm học phần và do nhà trường ra đề. Bài này chỉ giúp bạn quen cách viết.\n\n**Tình huống (giả định):** Mộc An là hãng xà phòng thủ công ở Cần Thơ, thành lập 8 năm, bán bánh xà phòng 60.000 đồng tại chợ, cửa hàng quà tặng và trên sàn thương mại điện tử. Khảo sát 500 người trong nhóm khách mục tiêu cho thấy 300 người biết tên, 90 người cân nhắc mua, 72 người đã mua. Khách mua thường nói \"mùi dễ chịu, mua làm quà\". Trên sàn, hãng giảm giá 30% mỗi cuối tuần. Bao bì ở ba kênh khác nhau. Tên Mộc An chưa đăng ký nhãn hiệu. Giám đốc muốn bán thêm nến thơm và nước rửa chén cùng tên.\n\n**Câu 1 (3 điểm):** Phân biệt sản phẩm, nhãn hiệu và thương hiệu trong trường hợp Mộc An. Nêu hai rủi ro về nhận diện hoặc pháp lý và việc cần làm trước.\n\n**Câu 2 (3,5 điểm):** Tính tỷ lệ chuyển tiếp giữa các bước, chỉ ra chỗ nghẽn, rồi viết câu định vị mới. Mộc An có cần tái định vị không? Vì sao?\n\n**Câu 3 (3,5 điểm):** Đánh giá việc giảm giá 30% mỗi cuối tuần, biết giá vốn mỗi bánh là 30.000 đồng. Nên mở rộng sang nến thơm, nước rửa chén, cả hai hay chưa? Dùng bốn câu hỏi của Bài 5.1.\n\n**Trước khi nộp, hãy tự kiểm tra:** mỗi câu có đủ khái niệm, phân tích, con số hoặc ví dụ và kết luận chưa, kết luận có nêu điều kiện không.\n\n**Cách nộp:** chụp hoặc quét bài viết tay thành một tệp, dán đường dẫn (cho phép xem), kèm ba dòng tự nhận xét: câu nào làm tốt nhất, câu nào còn yếu, sẽ ôn lại bài nào.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Khái niệm",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Dùng đúng khái niệm, diễn đạt bằng lời của mình."
          },
          {
            "criterion": "Phân tích tình huống",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Nối lý thuyết với dữ kiện, tính đúng, chỉ ra nguyên nhân."
          },
          {
            "criterion": "Đề xuất và kết luận",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Đề xuất cụ thể, có thứ tự ưu tiên và điều kiện."
          },
          {
            "criterion": "Trình bày",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Bố cục rõ, câu gọn, dễ đọc."
          }
        ]
      },
      "estimatedMinutes": 90,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_brand_075087",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "brd_i06_final_quiz",
      "moduleId": "brd_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Quản trị thương hiệu (16 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi thi tự luận.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "brd_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Yếu tố nào thuộc về thương hiệu nhưng không thể thuê người thiết kế trong vài tuần?",
            "options": [
              {
                "id": "a",
                "text": "Logo"
              },
              {
                "id": "b",
                "text": "Bảng màu"
              },
              {
                "id": "c",
                "text": "Lòng tin của khách"
              },
              {
                "id": "d",
                "text": "Kiểu chữ"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lòng tin tích lũy từ nhiều lần giữ lời hứa.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "brd_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Che tên, 42% chọn nước mắm của hãng. Để lộ tên, 36% chọn. Cách đọc đúng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Cái tên đang làm giảm lựa chọn 6 điểm phần trăm, cần xem lại hình ảnh thương hiệu"
              },
              {
                "id": "b",
                "text": "Thương hiệu giúp tăng 6 điểm phần trăm"
              },
              {
                "id": "c",
                "text": "Sản phẩm kém hơn đối thủ"
              },
              {
                "id": "d",
                "text": "Khảo sát chắc chắn sai"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "36 − 42 = âm 6 điểm phần trăm. Tài sản thương hiệu đang âm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "brd_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Doanh nghiệp vừa có giấy đăng ký kinh doanh. Cái tên đã được bảo hộ làm nhãn hiệu chưa?",
            "options": [
              {
                "id": "a",
                "text": "Rồi, hai giấy là một"
              },
              {
                "id": "b",
                "text": "Rồi, nếu tên đã dùng trên mạng"
              },
              {
                "id": "c",
                "text": "Rồi, trong 10 năm"
              },
              {
                "id": "d",
                "text": "Chưa, phải làm thủ tục đăng ký nhãn hiệu riêng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đăng ký kinh doanh và đăng ký nhãn hiệu là hai thủ tục khác nhau.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "brd_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Trọng số: dễ nhớ 50%, đúng tính cách 30%, bảo hộ được 20%. Tên nào nên chọn?",
            "options": [
              {
                "id": "a",
                "text": "Tên A: 9, 5, 4"
              },
              {
                "id": "b",
                "text": "Tên B: 7, 8, 9"
              },
              {
                "id": "c",
                "text": "Tên C: 8, 6, 6"
              },
              {
                "id": "d",
                "text": "Tên D: 6, 9, 7"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "A = 6,8. B = 7,7. C = 7,0. D = 7,1. Tên B cao nhất.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "brd_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "\"Ứng dụng đặt xe phải có bản đồ\" là loại điểm nào trong định vị?",
            "options": [
              {
                "id": "a",
                "text": "Điểm khác biệt"
              },
              {
                "id": "b",
                "text": "Tinh túy thương hiệu"
              },
              {
                "id": "c",
                "text": "Lý do để tin"
              },
              {
                "id": "d",
                "text": "Điểm tương đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khách coi đó là điều kiện tối thiểu, ứng dụng nào cũng phải có.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "brd_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu \"chúng tôi mang đến chất lượng tốt nhất cho mọi nhà\" yếu ở điểm nào?",
            "options": [
              {
                "id": "a",
                "text": "Quá ngắn để in lên bao bì"
              },
              {
                "id": "b",
                "text": "Không có khách cụ thể, khác biệt và lý do để tin"
              },
              {
                "id": "c",
                "text": "Không nhắc đến giá"
              },
              {
                "id": "d",
                "text": "Không nêu năm thành lập"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Thay bằng tên hãng khác, câu vẫn đúng, nên không phải là định vị.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "brd_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Trong 800 người, 720 người biết, 504 người cân nhắc, 126 người mua. Nên tìm nguyên nhân ở đâu trước?",
            "options": [
              {
                "id": "a",
                "text": "Giá, kênh bán và trải nghiệm mua, vì nghẽn từ cân nhắc sang mua"
              },
              {
                "id": "b",
                "text": "Quảng cáo, vì ít người biết"
              },
              {
                "id": "c",
                "text": "Ý nghĩa thương hiệu, vì ít người cân nhắc"
              },
              {
                "id": "d",
                "text": "Số người khảo sát, vì quá ít"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Biết 90%, cân nhắc 70% số người biết, mua 25% số người cân nhắc.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "brd_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Khi nào không nên tái định vị?",
            "options": [
              {
                "id": "a",
                "text": "Khách trẻ không còn chọn thương hiệu"
              },
              {
                "id": "b",
                "text": "Đối thủ chiếm mất điểm khác biệt"
              },
              {
                "id": "c",
                "text": "Doanh số giảm vì thiếu hàng trong ba tháng"
              },
              {
                "id": "d",
                "text": "Thói quen của thị trường đã đổi"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thiếu hàng là vấn đề vận hành. Đổi định vị không giải quyết được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "brd_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Theo Aaker, thành phần nào thuộc tài sản thương hiệu?",
            "options": [
              {
                "id": "a",
                "text": "Số lượng nhân viên"
              },
              {
                "id": "b",
                "text": "Chất lượng cảm nhận"
              },
              {
                "id": "c",
                "text": "Diện tích nhà máy"
              },
              {
                "id": "d",
                "text": "Tổng nợ phải trả"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Năm phần gồm nhận biết, chất lượng cảm nhận, liên tưởng, trung thành và tài sản độc quyền khác.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "brd_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Sản phẩm giá 400.000 đồng, giá vốn 240.000 đồng, bán 900 chiếc. Nếu giảm giá 10%, cần bán bao nhiêu chiếc để giữ nguyên lãi góp?",
            "options": [
              {
                "id": "a",
                "text": "990 chiếc"
              },
              {
                "id": "b",
                "text": "1.000 chiếc"
              },
              {
                "id": "c",
                "text": "1.800 chiếc"
              },
              {
                "id": "d",
                "text": "1.200 chiếc"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Lãi góp cũ 160.000 × 900 = 144 triệu đồng. Lãi góp mới 120.000 đồng mỗi chiếc, cần 1.200 chiếc.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "brd_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Công ty đang bán sữa trẻ em muốn bán thêm thức ăn cho thú cưng. Kiểu kiến trúc nào an toàn hơn?",
            "options": [
              {
                "id": "a",
                "text": "Dùng một tên riêng, tách khỏi tên sữa trẻ em"
              },
              {
                "id": "b",
                "text": "Dùng chung tên để tiết kiệm"
              },
              {
                "id": "c",
                "text": "Thêm hình thú cưng vào hộp sữa"
              },
              {
                "id": "d",
                "text": "Đổi tên sữa thành tên thú cưng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Liên tưởng của món này có thể làm hại món kia nên tách tên là hợp lý.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "brd_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát 500 người: 150 người chấm 9 đến 10, 150 người chấm 7 đến 8, 200 người chấm 0 đến 6. NPS là:",
            "options": [
              {
                "id": "a",
                "text": "30"
              },
              {
                "id": "b",
                "text": "10"
              },
              {
                "id": "c",
                "text": "Âm 10"
              },
              {
                "id": "d",
                "text": "40"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ủng hộ 30%, không hài lòng 40%. 30 − 40 = âm 10.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "brd_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Trên một trang bán hàng, AI trả lời khách bằng giọng rất trang trọng trong khi thương hiệu có tính cách tinh nghịch. Cách sửa đúng gốc là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tắt mọi công cụ số"
              },
              {
                "id": "b",
                "text": "Tăng số câu trả lời mỗi giờ"
              },
              {
                "id": "c",
                "text": "Đưa bộ quy chuẩn giọng văn vào công cụ và cho người kiểm tra"
              },
              {
                "id": "d",
                "text": "Đổi tính cách thương hiệu theo công cụ"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Công cụ phải theo định vị. Con người chịu trách nhiệm về điều được gửi đi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "brd_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Hai mẫu quảng cáo chạy cho hai nhóm giống nhau, mỗi nhóm 5.000 người. Mẫu X có 150 người mua, mẫu Y có 200 người mua. Kết luận nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "X tốt hơn vì ít người mua hơn"
              },
              {
                "id": "b",
                "text": "Y có tỷ lệ mua 4%, cao hơn X 1 điểm phần trăm"
              },
              {
                "id": "c",
                "text": "Hai mẫu như nhau"
              },
              {
                "id": "d",
                "text": "Y có tỷ lệ mua 40%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "150 chia 5.000 = 3%, 200 chia 5.000 = 4%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "brd_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm phát hiện một số liệu quan trọng trong báo cáo không tìm lại được nguồn. Nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Bỏ số liệu hoặc tìm nguồn kiểm chứng được rồi mới dùng"
              },
              {
                "id": "b",
                "text": "Giữ nguyên vì đã in"
              },
              {
                "id": "c",
                "text": "Ghi nguồn là \"Internet\""
              },
              {
                "id": "d",
                "text": "Đổi con số một chút cho an toàn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trung thực về nguồn là một phần của trách nhiệm nghề nghiệp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "brd_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Hãng ghi \"thân thiện với môi trường\" nhưng không có bằng chứng. Người làm thương hiệu có trách nhiệm nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Giữ câu đó vì đối thủ cũng ghi"
              },
              {
                "id": "b",
                "text": "In chữ nhỏ hơn"
              },
              {
                "id": "c",
                "text": "Đổi bao bì sang màu xanh lá"
              },
              {
                "id": "d",
                "text": "Bỏ câu đó cho đến khi có bằng chứng, rồi nói cụ thể đã làm gì"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nói quá về lợi ích môi trường là tẩy xanh, làm mất lòng tin và có thể vi phạm quy định.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 7
    }
  ],
  "announcements": [
    {
      "id": "brd_ann_welcome",
      "classId": "public_lms_brand_075087",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Quản trị thương hiệu (075087)!",
      "content": "Khóa học có 5 chương và một phần thực hành trong 12 tuần, bám theo đề cương 075087, luật và số liệu được kiểm tra vào tháng 12/2026. Bạn chỉ cần biết các phép tính cơ bản và cách dùng bảng tính. Hãy bắt đầu với bài hướng dẫn học 12 tuần, lập nhóm và để ý vài thương hiệu muốn phân tích, rồi vào Chương 1. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-26T12:00:00Z"
    }
  ]
}
BRD_SEED_JSON;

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
