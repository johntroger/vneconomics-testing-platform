<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Truyền thông Marketing tích hợp (077276)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/integratedMarketingCommLmsSeed.ts (10 modules, 47 published items).
 */

function ensureIntegratedMarketingCommFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_imc_077276';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['imc_i09_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'IMC_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_imc_077276",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "077276",
    "title": "Truyền thông Marketing tích hợp (077276) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 077276 (3 tín chỉ, 8 chương và 6 tuần thực hành). Gồm 22 bài giảng ngắn, 22 video, 58 flashcard, 89 câu trắc nghiệm và 3 bài tập. Nội dung đi từ công chúng và thông điệp, qua quảng cáo, PR, xúc tiến bán hàng, bán hàng cá nhân, marketing trực tiếp, kênh trực tuyến đến lập kế hoạch, ngân sách và đánh giá một chương trình IMC thật.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "IMCM01",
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
        "CLO1 (K1): Giải thích các thuật ngữ, khái niệm liên quan đến truyền thông marketing tích hợp (IMC).",
        "CLO2 (K2, K3): Đánh giá xu hướng của môi trường vĩ mô và vi mô tác động lên hoạt động IMC.",
        "CLO3 (K4): Xây dựng chiến lược cho các kênh và công cụ phổ biến trong hoạt động IMC.",
        "CLO4 (S1, S2): Tích hợp kỹ năng giao tiếp, phối hợp, tư duy và sáng tạo để lựa chọn các công cụ IMC hợp lý.",
        "CLO5 (S3, S4): Kết hợp các công cụ, phần mềm kỹ thuật số vào các kênh IMC.",
        "CLO6 (A1, A2): Thể hiện trách nhiệm xã hội, đạo đức nghề nghiệp, năng lực tự học và khả năng thích nghi với thay đổi."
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
          "topic": "Chương 1 và 2: Tổng quan IMC, công chúng và thông điệp",
          "activity": "5 bài giảng, video, flashcard và 2 quiz. Chọn một sản phẩm để theo suốt khóa."
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 3: Hoạt động quảng cáo",
          "activity": "2 bài giảng, video, flashcard và Quiz Chương 3. Tính độ phủ, tần suất, GRP và CPM."
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 4: Hoạt động quan hệ công chúng (PR)",
          "activity": "2 bài giảng, video, flashcard và Quiz Chương 4. Viết kịch bản 24 giờ xử lý khủng hoảng."
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 5: Hoạt động xúc tiến bán hàng",
          "activity": "2 bài giảng, video, flashcard và Quiz Chương 5. Tính lợi nhuận tăng thêm của một khuyến mãi."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 6 và 7: Bán hàng cá nhân, marketing trực tiếp, IMC trực tuyến",
          "activity": "5 bài giảng, video, flashcard và 2 quiz. Chấm RFM và so sánh người có ảnh hưởng."
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 8: Lập kế hoạch IMC",
          "activity": "3 bài giảng, video, flashcard và Quiz Chương 8. Viết creative brief và bảng ngân sách."
        },
        {
          "week": "Tuần 7 (10g)",
          "topic": "Thực hành: Quảng cáo",
          "activity": "Học 3 bài giảng phần Thực hành. Ghi nhận ít nhất 6 quảng cáo của sản phẩm đã chọn."
        },
        {
          "week": "Tuần 8 (10g)",
          "topic": "Thực hành: Quan hệ công chúng",
          "activity": "Tìm ít nhất 3 hoạt động PR và nộp Hồ sơ thực hành 1."
        },
        {
          "week": "Tuần 9 (10g)",
          "topic": "Thực hành: Xúc tiến bán hàng",
          "activity": "Ghi nhận ít nhất 2 chương trình khuyến mãi và tính điểm hòa vốn."
        },
        {
          "week": "Tuần 10 (10g)",
          "topic": "Thực hành: Bán hàng trực tiếp",
          "activity": "Đến điểm bán ít nhất 3 lần, so lời nhân viên với thông điệp quảng cáo."
        },
        {
          "week": "Tuần 11 (10g)",
          "topic": "Thực hành: Marketing trực tiếp",
          "activity": "Phân tích ít nhất 5 email, tin nhắn hoặc catalogue và nộp Hồ sơ thực hành 2."
        },
        {
          "week": "Tuần 12 (10g)",
          "topic": "Báo cáo đánh giá chương trình IMC",
          "activity": "Nộp tiểu luận nhóm (50%) và làm đề tổng hợp 16 câu."
        }
      ],
      "capstoneScenario": {
        "title": "Theo một sản phẩm từ mẫu quảng cáo đến kế hoạch IMC",
        "description": "Từ tuần đầu, bạn chọn một sản phẩm có thật và theo nó suốt khóa. Bạn ghi nhận quảng cáo, PR, khuyến mãi, cách bán hàng và tin nhắn của sản phẩm đó, rồi đánh giá mức độ tích hợp và lập kế hoạch cho 3 tháng tới.",
        "deliverables": [
          "Hồ sơ thực hành 1: quảng cáo và PR, có bằng chứng (Tuần 7, 8)",
          "Hồ sơ thực hành 2: xúc tiến bán hàng, bán hàng trực tiếp, marketing trực tiếp (Tuần 9 đến 11)",
          "Tiểu luận nhóm đánh giá chương trình IMC và đề xuất kế hoạch 3 tháng (Tuần 12)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Launch! Advertising and Promotion in Real Time",
          "url": "https://saylordotorg.github.io/text_launch-advertising-and-promotion-in-real-time/index.html",
          "category": "Sách mở"
        },
        {
          "name": "Principles of Marketing (University of Minnesota)",
          "url": "https://open.lib.umn.edu/principlesmarketing/?p=624",
          "category": "Giáo trình mở"
        },
        {
          "name": "DataReportal: Digital 2027 Vietnam",
          "url": "https://datareportal.com/reports/digital-2027-vietnam",
          "category": "Số liệu"
        },
        {
          "name": "Brands Vietnam: Xếp hạng chiến dịch Tết 2026",
          "url": "https://www.brandsvietnam.com/congdong/topic/ymi-ranking-tet-2026-giai-ma-cac-chien-dich-hang-dau",
          "category": "Tình huống"
        },
        {
          "name": "Tạp chí Luật sư Việt Nam: Nghị định 342/2025 về quảng cáo",
          "url": "https://lsvn.vn/nhung-diem-moi-cua-nghi-dinh-342-2025-nd-cp-quy-dinh-chi-tiet-luat-quang-cao-a169273.html",
          "category": "Pháp luật"
        },
        {
          "name": "KPMG: Nghị định 239/2026 về khuyến mại",
          "url": "https://kpmg.com/vn/vi/insights/2026/07/decree-239-on-sales-promotion.html",
          "category": "Pháp luật"
        },
        {
          "name": "Bộ Công Thương: Quản lý bán hàng đa cấp",
          "url": "https://moit.gov.vn/tin-tuc/quan-ly-chat-che-hoat-dong-ban-hang-da-cap-nam-2025-tiep-tuc-on-dinh.html",
          "category": "Pháp luật"
        },
        {
          "name": "MIT OpenCourseWare trên YouTube: Bài giảng về quảng cáo",
          "url": "https://www.youtube.com/watch?v=QI0sbbKVB00",
          "category": "Khóa học mở"
        }
      ]
    },
    "createdAt": "2026-12-25T12:00:00Z",
    "updatedAt": "2026-12-25T12:00:00Z"
  },
  "modules": [
    {
      "id": "imc_m00",
      "classId": "public_lms_imc_077276",
      "title": "Tổng quan & Định hướng học tập (077276)",
      "description": "Lộ trình 12 tuần (150 giờ), tài liệu, cách đánh giá và nguyên tắc khi làm bài.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z"
    },
    {
      "id": "imc_m01",
      "classId": "public_lms_imc_077276",
      "title": "Chương 1: Tổng quan về truyền thông marketing tích hợp",
      "description": "Tuần 1 • CLO1, CLO2, CLO6 • Khái niệm, vai trò, công cụ, quy trình, mô hình tổ chức và các bên tham gia",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z"
    },
    {
      "id": "imc_m02",
      "classId": "public_lms_imc_077276",
      "title": "Chương 2: Công chúng tiếp nhận tin và phát triển thông điệp",
      "description": "Tuần 1 • CLO1, CLO2, CLO6 • Quá trình truyền thông, nhận thức, phản hồi, trí nhớ và chiến lược sáng tạo",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z"
    },
    {
      "id": "imc_m03",
      "classId": "public_lms_imc_077276",
      "title": "Chương 3: Hoạt động quảng cáo",
      "description": "Tuần 2 • 15 giờ • CLO1, CLO2, CLO6 • Bản chất, chức năng, yêu cầu, quản trị quảng cáo và tích hợp",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z"
    },
    {
      "id": "imc_m04",
      "classId": "public_lms_imc_077276",
      "title": "Chương 4: Hoạt động quan hệ công chúng (PR)",
      "description": "Tuần 3 • 15 giờ • CLO1, CLO2, CLO6 • Bản chất, công chúng, công cụ, kế hoạch, khủng hoảng và tích hợp",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z"
    },
    {
      "id": "imc_m05",
      "classId": "public_lms_imc_077276",
      "title": "Chương 5: Hoạt động xúc tiến bán hàng",
      "description": "Tuần 4 • 15 giờ • CLO1, CLO2, CLO6 • Đối tượng, hình thức, điểm hòa vốn, quy định khuyến mại và tích hợp",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z"
    },
    {
      "id": "imc_m06",
      "classId": "public_lms_imc_077276",
      "title": "Chương 6: Bán hàng cá nhân và marketing trực tiếp",
      "description": "Tuần 5 • CLO1, CLO2, CLO6 • Quy trình bán hàng, kỹ năng, RFM, thử nghiệm A/B và giá trị vòng đời khách hàng",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z"
    },
    {
      "id": "imc_m07",
      "classId": "public_lms_imc_077276",
      "title": "Chương 7: IMC trên kênh trực tuyến",
      "description": "Tuần 5 • CLO1, CLO2, CLO6 • Mạng xã hội, người có ảnh hưởng và marketing di động",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z"
    },
    {
      "id": "imc_m08",
      "classId": "public_lms_imc_077276",
      "title": "Chương 8: Lập kế hoạch truyền thông marketing tích hợp",
      "description": "Tuần 6 • 15 giờ • CLO3, CLO5, CLO6 • Mục tiêu, điểm chạm, bảng làm việc, creative brief, phương tiện và ngân sách",
      "sortOrder": 8,
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z"
    },
    {
      "id": "imc_m09",
      "classId": "public_lms_imc_077276",
      "title": "Thực hành: Khảo sát và đánh giá chương trình IMC",
      "description": "Tuần 7 đến 12 • 60 giờ • CLO2 đến CLO6 • Quan sát thực tế, đo lường và điều khiển, trách nhiệm xã hội, hồ sơ và tiểu luận",
      "sortOrder": 9,
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i00_guide",
      "moduleId": "imc_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 12 tuần và cách đánh giá",
      "summary": "Lịch học, tài liệu theo đề cương 077276, cách tính điểm và nguyên tắc khi làm bài.",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau 8 chương và phần thực hành, bạn giải thích được truyền thông marketing tích hợp (IMC), chọn được công cụ cho từng nhiệm vụ, lập được kế hoạch có ngân sách và chỉ số, rồi đánh giá được một chương trình IMC đang chạy ngoài đời.\n\nKhóa học bám theo đề cương **Truyền thông Marketing tích hợp (077276)**, 3 tín chỉ, **150 giờ**: 60 giờ có hướng dẫn, gồm 30 giờ lý thuyết và 30 giờ thực hành, và 90 giờ tự học. Bạn chỉ cần biết bốn phép tính, phần trăm và cách dùng bảng tính.\n\n**Tài liệu theo đề cương:**\n\n- Trương Đình Chiến (2019), *Giáo trình Truyền thông marketing tích hợp (IMC)*.\n- Egan (2023), *Marketing communications*.\n- Lee và Kotler (2019), *Social marketing*.\n- Moriarty và cộng sự (2019), *Advertising & IMC*.\n- Jutkowitz (2022), *Content marketing trong kỷ nguyên 4.0*, bản dịch.\n- Coles (2020), *Marketing trên mạng xã hội*, bản dịch.\n\nĐề cương nhắc đến việc đánh giá, điều khiển chương trình và khía cạnh xã hội của truyền thông nhưng không có chương riêng. Khóa này đưa hai nội dung đó vào **phần Thực hành**. Luật và số liệu Việt Nam được cập nhật đến tháng 12/2026.\n\n## 2. Học mỗi chương thế nào?\n\n1. **Đọc câu hỏi đầu bài** và thử trả lời trong một phút trước khi đọc tiếp.\n2. **Xem video**, đọc bài, rồi tự làm lại các ví dụ có con số trên bảng tính.\n3. **Lật flashcard** một lần ngay sau khi học và một lần sau hai ngày.\n4. **Làm quiz.** Dưới 70% thì đọc lời giải thích, xem lại bài rồi làm lần nữa.\n\n**Lịch 12 tuần:** tuần 1 học Chương 1 và 2, tuần 2 đến 4 mỗi tuần một chương, tuần 5 học Chương 6 và 7, tuần 6 học Chương 8. Từ tuần 7 đến tuần 12, bạn khảo sát thực tế và viết báo cáo. Ngay từ tuần 1, hãy chọn **một sản phẩm** để theo suốt khóa. Số liệu trong các ví dụ là **giả định** để dễ tính, trừ khi có ghi nguồn.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Chuyên cần | 30% | Mức hoàn thành bài học, giảng viên điểm danh trên lớp |\n| Bài tập thực hành | 20% | Hai hồ sơ thực hành ở tuần 7 đến 11 |\n| Tiểu luận | 50% | Báo cáo đánh giá chương trình IMC ở tuần 12 |\n\nQuiz trong khóa giúp bạn tự kiểm tra. Điểm tổng kết **trên hệ thống** được tính theo ba phần: bài tập 50%, quiz 30% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Chứng nhận của khóa mở cần hoàn thành ít nhất 80% bài học và đạt từ 4,0 trên 10.\n\n## 4. Bốn nguyên tắc khi làm bài\n\n- **Có bằng chứng.** Mỗi nhận xét đi kèm ảnh, đường dẫn hoặc số đếm, có ngày và nơi ghi nhận.\n- **Tôn trọng người khác.** Xin phép khi chụp trong cửa hàng, che mặt và thông tin cá nhân.\n- **Nói thật điều không biết.** Không đoán doanh số hay ngân sách của doanh nghiệp.\n- **Tuân thủ pháp luật.** Không gửi tin hàng loạt, không đăng quảng cáo thử nghiệm sai sự thật để làm bài.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://saylordotorg.github.io/text_launch-advertising-and-promotion-in-real-time/index.html",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i00_book",
      "moduleId": "imc_m00",
      "itemType": "DOCUMENT",
      "title": "Sách đọc miễn phí: Launch! Advertising and Promotion in Real Time",
      "summary": "Sách tiếng Anh theo chân một chiến dịch quảng cáo có thật, từ nghiên cứu đến đo hiệu quả.",
      "contentText": "Sách [Launch! Advertising and Promotion in Real Time](https://saylordotorg.github.io/text_launch-advertising-and-promotion-in-real-time/index.html) đọc miễn phí trên mạng, bằng tiếng Anh. Sách kể lại một chiến dịch có thật từ đầu đến cuối. Ví dụ về mạng xã hội đã cũ, còn cách lập kế hoạch vẫn dùng tốt. Hãy đọc chương được gợi ý ở cuối mỗi chương của khóa.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://open.lib.umn.edu/principlesmarketing/?p=624",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i00_pom",
      "moduleId": "imc_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình mở: Principles of Marketing (University of Minnesota)",
      "summary": "Chương 11 trình bày IMC, quảng cáo, PR và xúc tiến bán hàng bằng tiếng Anh dễ hiểu.",
      "contentText": "Giáo trình [Principles of Marketing, chương 11](https://open.lib.umn.edu/principlesmarketing/?p=624) của nhà xuất bản thư viện Đại học Minnesota, bằng tiếng Anh. Hãy đọc cùng Chương 1, 4, 5 và 6. Nếu chưa học môn Marketing căn bản, bạn nên xem thêm các chương đầu của giáo trình này.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=iOFlrrr6YPY",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i01_art",
      "moduleId": "imc_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Vì sao nhiều kênh mà khách vẫn không nhớ?",
      "summary": "Hiểu truyền thông marketing tích hợp là gì, vai trò của nó và sáu công cụ chính.",
      "contentText": "> Câu hỏi của bài: **một homestay chạy quảng cáo, đăng bài, phát tờ rơi và giảm giá cùng lúc. Vì sao khách vẫn không nhớ homestay ấy là ai?**\n\nHọc xong bài này, bạn giải thích được truyền thông marketing tích hợp và chọn đúng tên cho từng công cụ *(CLO1, CLO2, CLO6)*.\n\n## 1. Truyền thông marketing tích hợp là gì?\n\n**Truyền thông marketing** là mọi cách doanh nghiệp trò chuyện với thị trường: thông báo, thuyết phục, nhắc nhớ và lắng nghe.\n\n**Truyền thông marketing tích hợp** (tiếng Anh là Integrated Marketing Communications, viết tắt IMC) là lập kế hoạch và phối hợp mọi công cụ ấy, để khách nhận được **một thông điệp rõ ràng và nhất quán** ở mọi nơi họ gặp thương hiệu.\n\nHãy chú ý hai từ:\n\n- **Nhất quán** không có nghĩa là lặp lại y hệt. Video, biển hiệu và lời nhân viên có thể khác nhau, nhưng cùng dẫn đến một ý.\n- **Phối hợp** nghĩa là mỗi công cụ có một nhiệm vụ riêng và hỗ trợ công cụ khác. Chỉ dùng nhiều kênh thì chưa phải là tích hợp.\n\n## 2. Bốn dấu hiệu của một chương trình tích hợp tốt\n\n| Dấu hiệu | Câu hỏi kiểm tra |\n| :--- | :--- |\n| Gắn kết | Các phần có nối với nhau theo một ý chính không? |\n| Nhất quán | Có thông điệp nào mâu thuẫn với thông điệp khác không? |\n| Liên tục | Thông điệp tháng này có nối với tháng trước không? |\n| Bổ sung | Dùng chung các công cụ có tốt hơn dùng riêng lẻ không? |\n\nBốn dấu hiệu này trong tiếng Anh thường được gọi là 4C: coherence, consistency, continuity và complementarity.\n\n> [!EXAMPLE] Ví dụ 1: Homestay nói năm điều khác nhau (số liệu giả định)\n> **Trước:** năm kênh, mỗi kênh tốn 20 triệu đồng, tổng 100 triệu đồng, tiếp cận 20.000 người. Quảng cáo nói \"rẻ nhất\", trang mạng xã hội nói \"sang trọng\", tờ rơi nói \"gần chợ\".\n> **Khảo sát 200 người đã thấy:** chỉ 30 người nhớ đúng một điều về homestay, tức 15%. Suy ra khoảng 3.000 người nhớ.\n> **Sau:** vẫn 100 triệu đồng và 20.000 người, nhưng mọi kênh cùng nói một ý \"ngủ giữa vườn, cách phố 10 phút\". Có 90 trong 200 người nhớ đúng, tức 45%, khoảng 9.000 người.\n> **Chi phí cho mỗi người nhớ đúng:** trước là 100 triệu chia 3.000 = 33.333 đồng, sau là 100 triệu chia 9.000 = 11.111 đồng.\n> **Bài học:** ngân sách không đổi, hiệu quả gấp ba nhờ nói cùng một ý.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Homestay không thiếu kênh. Homestay thiếu **một ý chung** để các kênh cùng nói.\n\n## 3. Vai trò của IMC\n\n**Với thương hiệu:**\n\n- Giúp khách nhận ra và nhớ thương hiệu nhanh hơn.\n- Tạo liên tưởng rõ, ví dụ \"an toàn\", \"trẻ trung\" hoặc \"gần gũi\".\n- Giữ lòng tin, vì lời hứa ở quảng cáo khớp với trải nghiệm tại cửa hàng.\n\n**Với doanh nghiệp:**\n\n- Tránh chi tiền hai lần cho cùng một việc.\n- Buộc các phòng ban dùng chung dữ liệu và chung mục tiêu.\n- Dễ đo hiệu quả, vì mỗi công cụ đã có nhiệm vụ rõ.\n\nIMC **không** sửa được sản phẩm kém. Truyền thông tốt cho sản phẩm tệ chỉ làm nhiều người biết sản phẩm tệ nhanh hơn.\n\n## 4. Sáu công cụ truyền thông marketing\n\n| Công cụ | Bản chất | Mạnh nhất khi | Học ở |\n| :--- | :--- | :--- | :--- |\n| Quảng cáo | Trả tiền để đưa thông điệp đến số đông | Cần nhiều người biết nhanh | Chương 3 |\n| Quan hệ công chúng (PR) | Xây dựng quan hệ và uy tín | Cần lòng tin | Chương 4 |\n| Xúc tiến bán hàng | Cho thêm lợi ích trong thời gian ngắn | Cần khách hành động ngay | Chương 5 |\n| Bán hàng cá nhân | Trao đổi trực tiếp giữa người bán và người mua | Sản phẩm đắt hoặc phức tạp | Chương 6 |\n| Marketing trực tiếp | Liên hệ từng khách và chờ phản hồi đo được | Có dữ liệu khách hàng | Chương 6 |\n| Truyền thông trực tuyến và di động | Tương tác hai chiều trên mạng | Khách ở trên mạng nhiều giờ | Chương 7 |\n\nSản phẩm, giá, bao bì, cửa hàng và nhân viên cũng \"nói\" với khách. Một bao bì móp méo có thể xóa hết công sức của quảng cáo.\n\n> [!EXAMPLE] Ví dụ 2: Một công cụ, một nhiệm vụ\n> **Quán cà phê mới mở** cần 500 khách thử trong tháng đầu.\n> **Quảng cáo trên mạng xã hội** quanh bán kính 3 km: cho mọi người biết quán đã mở.\n> **PR:** mời nhóm vẽ ký họa trong phố đến sinh hoạt, tạo câu chuyện thật.\n> **Xúc tiến bán hàng:** phiếu \"ly thứ hai miễn phí\" trong hai tuần đầu, để khách bước vào.\n> **Nhân viên:** giới thiệu món đặc trưng và mời khách theo dõi trang của quán.\n> **Marketing trực tiếp:** nhắn tin cho khách đã đồng ý, mời quay lại sau 10 ngày.\n> **Điểm chung:** tất cả cùng nói \"góc yên tĩnh để vẽ và đọc\".",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=hdozf5oP5l0",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i01_art2",
      "moduleId": "imc_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Ai làm gì trong một chiến dịch?",
      "summary": "Nắm quy trình lập kế hoạch IMC, các mô hình tổ chức và đặc điểm của những bên tham gia.",
      "contentText": "> Câu hỏi của bài: **doanh nghiệp nên tự làm truyền thông hay thuê công ty bên ngoài?**\n\nHọc xong bài này, bạn kể được các bước lập kế hoạch IMC và so sánh được các cách tổ chức công việc *(CLO1, CLO2, CLO6)*.\n\n## 1. Quy trình lập kế hoạch IMC\n\n1. **Phân tích tình hình:** thị trường, khách hàng, đối thủ, nguồn lực của mình.\n2. **Xác định công chúng mục tiêu:** nói với ai, và ai ảnh hưởng đến họ.\n3. **Đặt mục tiêu truyền thông:** muốn người ta biết, nghĩ hoặc làm gì.\n4. **Xác định ngân sách.**\n5. **Phát triển thông điệp:** nói điều gì và nói như thế nào.\n6. **Chọn công cụ và phương tiện**, rồi giao nhiệm vụ cho từng công cụ.\n7. **Triển khai và điều phối:** ai làm, khi nào, dùng tài liệu gì.\n8. **Đo lường và điều chỉnh.**\n\nCác bước này lặp lại thành vòng. Kết quả bước 8 là dữ liệu cho bước 1 của lần sau. Chương 8 sẽ đi qua từng bước với bảng làm việc.\n\n## 2. Môi trường tác động đến IMC\n\n**Môi trường vĩ mô** gồm kinh tế, pháp luật, công nghệ, văn hóa, dân số và tự nhiên. **Môi trường vi mô** gồm khách hàng, đối thủ, nhà phân phối, cơ quan truyền thông và chính doanh nghiệp.\n\nĐừng chỉ liệt kê. Hãy viết đủ ba cột: xu hướng gì, tác động gì, ta đổi điều gì.\n\n| Xu hướng | Tác động lên truyền thông | Việc cần làm |\n| :--- | :--- | :--- |\n| Luật quảng cáo mới có hiệu lực | Video quảng cáo phải tắt được sau tối đa 5 giây | Đưa ý chính vào 5 giây đầu |\n| Khách mua sắm ngay trên mạng xã hội | Khoảng cách từ xem đến mua ngắn lại | Gắn đường mua hàng vào nội dung |\n| Khách lo lắng về dữ liệu cá nhân | Danh bạ mua ngoài vừa rủi ro vừa kém hiệu quả | Tự xây dữ liệu với sự đồng ý của khách |\n| Đối thủ giảm giá liên tục | Khách so giá nhiều hơn | Nói rõ khác biệt ngoài giá |\n\n> [!TIP] Góc nhìn Việt Nam\n> Năm 2026, quảng cáo số ở Việt Nam ước đạt khoảng **43.540 tỷ đồng**, chiếm **50,8%** tổng thị trường quảng cáo khoảng 85.600 tỷ đồng. Đây là ước tính của Bộ Văn hóa, Thể thao và Du lịch, công bố tại hội nghị ngày 04/12/2026. Quảng cáo số đã vượt một nửa thị trường, nhưng gần một nửa còn lại vẫn nằm ở truyền hình, ngoài trời và các kênh khác. Vì vậy kế hoạch chỉ có mạng xã hội chưa chắc đã đủ.\n> Nguồn: [Báo Tuổi Trẻ, tháng 12/2026](https://tuoitre.vn/hon-435-nghin-ti-dong-do-vao-quang-cao-so-lam-sao-de-dong-tien-chay-ve-doanh-nghiep-trong-nuoc-10026120411451659.htm)\n\n## 3. Mô hình tổ chức hoạt động truyền thông\n\n| Mô hình | Cách làm | Ưu điểm | Nhược điểm |\n| :--- | :--- | :--- | :--- |\n| Tập trung | Một phòng lo toàn bộ truyền thông | Thông điệp thống nhất, dễ kiểm soát | Chậm, ít hiểu từng sản phẩm |\n| Phân tán theo nhãn hàng | Mỗi nhãn có người quản lý riêng | Sát khách hàng, phản ứng nhanh | Các nhãn dễ tranh ngân sách, nói lệch nhau |\n| Tự làm trong nhà | Có đội sáng tạo và đội chạy quảng cáo riêng | Tiết kiệm, giữ được dữ liệu | Thiếu góc nhìn mới, khó tuyển đủ kỹ năng |\n| Thuê ngoài | Giao cho công ty chuyên môn | Có chuyên gia và kinh nghiệm nhiều ngành | Tốn phí, cần thời gian để hiểu doanh nghiệp |\n\nNhiều doanh nghiệp trộn hai cách: tự làm nội dung hằng ngày, thuê ngoài cho chiến dịch lớn.\n\n## 4. Các tổ chức tham gia\n\n- **Người quảng cáo (khách hàng của công ty truyền thông):** trả tiền, quyết định cuối cùng và chịu trách nhiệm về nội dung.\n- **Công ty truyền thông (agency):** có loại dịch vụ trọn gói, có loại chỉ chuyên sáng tạo, mua phương tiện, PR hoặc quảng cáo số.\n- **Cơ quan và nền tảng truyền thông:** đài truyền hình, báo, mạng xã hội, chủ bảng quảng cáo.\n- **Nhà cung cấp hỗ trợ:** quay phim, in ấn, tổ chức sự kiện, nghiên cứu thị trường.\n- **Người có ảnh hưởng:** người chuyển tải sản phẩm quảng cáo đến công chúng. Họ cũng có trách nhiệm pháp lý của riêng mình.\n- **Cơ quan quản lý nhà nước:** đặt luật và xử lý vi phạm.\n\n> [!EXAMPLE] Ví dụ 1: Trả hoa hồng hay trả phí?\n> **Chiến dịch** mua 800 triệu đồng phương tiện quảng cáo.\n> **Cách 1, hoa hồng 15%:** 800 × 15% = 120 triệu đồng.\n> **Cách 2, trả theo giờ:** 160 giờ × 600.000 đồng = 96 triệu đồng, cộng thưởng 20 triệu đồng nếu đạt mục tiêu. Tổng cao nhất là 116 triệu đồng.\n> **Khác biệt không chỉ ở số tiền.** Với hoa hồng, công ty truyền thông có lợi khi bạn chi nhiều hơn. Với phí và thưởng, họ có lợi khi bạn đạt mục tiêu.\n\n> [!EXAMPLE] Ví dụ 2: Tự làm hay thuê ngoài?\n> **Tự làm:** ba nhân viên, mỗi người tốn 18 triệu đồng mỗi tháng gồm cả bảo hiểm. Một năm: 3 × 18 × 12 = 648 triệu đồng.\n> **Thuê ngoài:** 45 triệu đồng mỗi tháng, một năm 540 triệu đồng. Vẫn cần một nhân viên điều phối: 18 × 12 = 216 triệu đồng. Tổng 756 triệu đồng.\n> **Tự làm rẻ hơn 108 triệu đồng**, nhưng chỉ khi có đủ việc cho cả ba người suốt năm và họ làm được các kỹ năng cần thiết.\n\nVậy câu trả lời cho câu hỏi đầu bài là: **việc lặp lại hằng ngày thì nên tự làm, việc cần chuyên môn sâu và không thường xuyên thì nên thuê**. Dù chọn cách nào, doanh nghiệp vẫn phải giữ chiến lược, dữ liệu khách hàng và trách nhiệm về nội dung.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Coi IMC là dùng nhiều kênh.** Nhiều kênh mà mỗi kênh nói một kiểu thì chưa tích hợp.\n> **Nhầm nhất quán với giống hệt.** Cách thể hiện được phép khác nhau theo kênh, ý chính thì không.\n> **Bắt đầu bằng chọn kênh.** Kênh đứng sau công chúng, mục tiêu và thông điệp.\n> **Nhầm marketing với truyền thông marketing.** Truyền thông chỉ là một phần của marketing, bên cạnh sản phẩm, giá và phân phối.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Chi 60 triệu đồng, tiếp cận 15.000 người, 20% nhớ đúng thông điệp. Chi phí cho mỗi người nhớ đúng là bao nhiêu?\n2. Mua 500 triệu đồng phương tiện, hoa hồng 12%. Công ty truyền thông nhận bao nhiêu?\n3. Tìm một thương hiệu bạn đang theo dõi. Ghi thông điệp ở ba nơi khác nhau và xét xem chúng có cùng một ý không.\n\n*Đáp án: (1) 15.000 × 20% = 3.000 người, 60 triệu chia 3.000 = 20.000 đồng. (2) 500 × 12% = 60 triệu đồng. (3) Câu mở, hãy dùng bốn dấu hiệu 4C để nhận xét.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Principles of Marketing (University of Minnesota), chương 11 về IMC](https://open.lib.umn.edu/principlesmarketing/?p=624).\n- [Launch! Advertising and Promotion in Real Time, chương 2: các bên tham gia](https://saylordotorg.github.io/text_launch-advertising-and-promotion-in-real-time/s05-a-user-s-manual-advertising-pr.html).",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i01_fc",
      "moduleId": "imc_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Tổng quan về IMC (6 thẻ)",
      "summary": "Ghi nhớ khái niệm, bốn dấu hiệu 4C, sáu công cụ và các bên tham gia.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "imc_fc01_1",
            "front": "IMC là gì?",
            "back": "Lập kế hoạch và phối hợp mọi công cụ truyền thông marketing để khách nhận được một thông điệp rõ ràng, nhất quán."
          },
          {
            "id": "imc_fc01_2",
            "front": "Bốn dấu hiệu 4C của chương trình tích hợp?",
            "back": "Gắn kết, nhất quán, liên tục và bổ sung cho nhau."
          },
          {
            "id": "imc_fc01_3",
            "front": "Sáu công cụ truyền thông marketing trong khóa này?",
            "back": "Quảng cáo, PR, xúc tiến bán hàng, bán hàng cá nhân, marketing trực tiếp, truyền thông trực tuyến và di động."
          },
          {
            "id": "imc_fc01_4",
            "front": "Bước nào đứng trước khi chọn kênh?",
            "back": "Xác định công chúng, mục tiêu, ngân sách và thông điệp."
          },
          {
            "id": "imc_fc01_5",
            "front": "Môi trường vi mô gồm những ai?",
            "back": "Khách hàng, đối thủ, nhà phân phối, cơ quan truyền thông và chính doanh nghiệp."
          },
          {
            "id": "imc_fc01_6",
            "front": "Doanh nghiệp luôn phải tự giữ điều gì dù thuê ngoài?",
            "back": "Chiến lược, dữ liệu khách hàng và trách nhiệm về nội dung."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i01_quiz",
      "moduleId": "imc_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Tổng quan về IMC (8 câu • 12 phút)",
      "summary": "Kiểm tra khái niệm, vai trò, công cụ, môi trường và cách tổ chức truyền thông.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "imc_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Điều cốt lõi của truyền thông marketing tích hợp là gì?",
            "options": [
              {
                "id": "a",
                "text": "Dùng càng nhiều kênh càng tốt"
              },
              {
                "id": "b",
                "text": "Dùng chung một hình ảnh cho mọi kênh"
              },
              {
                "id": "c",
                "text": "Phối hợp các công cụ để truyền một ý nhất quán"
              },
              {
                "id": "d",
                "text": "Chuyển toàn bộ ngân sách sang mạng xã hội"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tích hợp là phối hợp theo một ý chung. Số lượng kênh không quyết định điều đó.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "imc_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Quảng cáo nói \"cao cấp\" nhưng tờ rơi nói \"rẻ nhất khu vực\". Dấu hiệu nào bị vi phạm rõ nhất?",
            "options": [
              {
                "id": "a",
                "text": "Nhất quán"
              },
              {
                "id": "b",
                "text": "Liên tục"
              },
              {
                "id": "c",
                "text": "Tiết kiệm"
              },
              {
                "id": "d",
                "text": "Sáng tạo"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hai thông điệp mâu thuẫn nhau, nên khách không biết phải nghĩ gì về thương hiệu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "imc_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Công cụ nào cho khách thêm lợi ích trong thời gian ngắn để họ mua ngay?",
            "options": [
              {
                "id": "a",
                "text": "Quan hệ công chúng"
              },
              {
                "id": "b",
                "text": "Quảng cáo"
              },
              {
                "id": "c",
                "text": "Bán hàng cá nhân"
              },
              {
                "id": "d",
                "text": "Xúc tiến bán hàng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Phiếu giảm giá, quà tặng, dùng thử đều tạo lý do để mua ngay trong thời gian có hạn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "imc_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Chiến dịch chi 90 triệu đồng, tiếp cận 30.000 người và 25% nhớ đúng thông điệp. Chi phí cho mỗi người nhớ đúng là:",
            "options": [
              {
                "id": "a",
                "text": "3.000 đồng"
              },
              {
                "id": "b",
                "text": "12.000 đồng"
              },
              {
                "id": "c",
                "text": "7.500 đồng"
              },
              {
                "id": "d",
                "text": "36.000 đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "30.000 × 25% = 7.500 người. 90 triệu chia 7.500 = 12.000 đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "imc_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Luật buộc video quảng cáo trên mạng phải tắt được sau tối đa 5 giây. Đây là tác động từ môi trường nào?",
            "options": [
              {
                "id": "a",
                "text": "Vi mô, vì liên quan đến khách hàng"
              },
              {
                "id": "b",
                "text": "Vi mô, vì liên quan đến đối thủ"
              },
              {
                "id": "c",
                "text": "Vĩ mô, vì là quy định pháp luật"
              },
              {
                "id": "d",
                "text": "Nội bộ, vì liên quan đến ngân sách"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Pháp luật thuộc môi trường vĩ mô và tác động đến mọi doanh nghiệp trong ngành.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "imc_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Khách ngày càng ngại chia sẻ số điện thoại. Thay đổi nào hợp lý nhất cho kế hoạch IMC?",
            "options": [
              {
                "id": "a",
                "text": "Mua danh bạ từ bên thứ ba"
              },
              {
                "id": "b",
                "text": "Xin sự đồng ý rõ ràng và cho khách thấy lợi ích khi đăng ký"
              },
              {
                "id": "c",
                "text": "Bỏ hẳn việc chăm sóc khách cũ"
              },
              {
                "id": "d",
                "text": "Gửi tin từ nhiều số khác nhau"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Dữ liệu có sự đồng ý vừa đúng luật vừa cho phản hồi tốt hơn danh bạ mua ngoài.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "imc_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Công ty truyền thông nhận hoa hồng 15% trên 400 triệu đồng tiền mua phương tiện. Số tiền họ nhận là:",
            "options": [
              {
                "id": "a",
                "text": "60 triệu đồng"
              },
              {
                "id": "b",
                "text": "15 triệu đồng"
              },
              {
                "id": "c",
                "text": "40 triệu đồng"
              },
              {
                "id": "d",
                "text": "340 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "400 × 15% = 60 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "imc_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Công ty truyền thông đề nghị ghi công dụng chưa được kiểm chứng. Người quảng cáo nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Đồng ý, vì công ty truyền thông chịu mọi trách nhiệm"
              },
              {
                "id": "b",
                "text": "Đồng ý, nhưng in chữ thật nhỏ"
              },
              {
                "id": "c",
                "text": "Chỉ dùng câu đó trên mạng xã hội"
              },
              {
                "id": "d",
                "text": "Từ chối và chỉ dùng nội dung có bằng chứng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Người quảng cáo quyết định cuối cùng và chịu trách nhiệm về nội dung, dù thuê ai thực hiện.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=st0aJ-Vpln8",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i02_art",
      "moduleId": "imc_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Bạn nói một đằng, khách hiểu một nẻo",
      "summary": "Nắm quá trình truyền thông, các bước nhận thức và hành trình quyết định mua.",
      "contentText": "> Câu hỏi của bài: **quảng cáo ghi \"giảm đến 50%\". Vì sao nhiều khách giận dữ khi đến cửa hàng?**\n\nHọc xong bài này, bạn chỉ ra được thông điệp bị hiểu sai ở khâu nào và sửa được khâu đó *(CLO1, CLO2)*.\n\n## 1. Quá trình truyền thông\n\nMột thông điệp đi qua tám phần:\n\n1. **Người gửi:** doanh nghiệp hoặc người đại diện.\n2. **Mã hóa:** biến ý tưởng thành chữ, hình, âm thanh.\n3. **Thông điệp:** sản phẩm của việc mã hóa.\n4. **Phương tiện:** nơi thông điệp đi qua.\n5. **Người nhận:** người xem, nghe, đọc.\n6. **Giải mã:** người nhận hiểu theo kinh nghiệm của họ.\n7. **Phản hồi:** hỏi, bình luận, mua hoặc bỏ qua.\n8. **Nhiễu:** mọi thứ làm thông điệp méo đi, như tiếng ồn, quảng cáo của đối thủ, từ ngữ khó hiểu.\n\nTruyền thông thành công khi điều người nhận **giải mã** gần với điều người gửi **muốn nói**. Muốn vậy, hai bên cần có chung vốn hiểu biết. Người trẻ có thể hiểu một câu nói lóng, còn cha mẹ họ thì không.\n\n> [!EXAMPLE] Ví dụ 1: \"Giảm đến 50%\"\n> **Người gửi muốn nói:** một vài mặt hàng giảm 50%, phần lớn giảm 10%.\n> **Người nhận giải mã:** cả cửa hàng giảm 50%.\n> **Nhiễu:** chữ \"đến\" in nhỏ bằng một phần tư con số.\n> **Kết quả giả định:** 400 khách đến, 120 khách khiếu nại hoặc bỏ về, tức 30%.\n> **Cách sửa:** ghi \"40 mẫu giảm 50%, các mẫu khác giảm 10%\", và dán nhãn rõ trên kệ.\n\nĐó là câu trả lời cho câu hỏi đầu bài: lỗi nằm ở khâu **mã hóa**, không nằm ở khách. Người gửi có trách nhiệm kiểm tra xem người nhận hiểu thế nào trước khi phát.\n\n## 2. Nhận thức: cánh cửa hẹp\n\n**Nhận thức** là cách con người chọn, sắp xếp và hiểu thông tin từ giác quan. Mỗi ngày ta gặp rất nhiều quảng cáo nhưng chỉ nhớ vài cái, vì có bốn lớp lọc:\n\n| Lớp lọc | Điều xảy ra | Cách vượt qua |\n| :--- | :--- | :--- |\n| Tiếp xúc có chọn lọc | Tránh kênh mình không thích | Đặt thông điệp đúng nơi, đúng lúc |\n| Chú ý có chọn lọc | Lướt qua thứ không liên quan | Nói điều khách đang quan tâm, dùng tương phản, bất ngờ |\n| Hiểu có chọn lọc | Diễn giải theo niềm tin sẵn có | Nói đơn giản, thử trước với nhóm nhỏ |\n| Ghi nhớ có chọn lọc | Quên phần lớn | Lặp lại, dùng câu chuyện, gắn với tình huống dùng |\n\n## 3. Khách quyết định mua thế nào?\n\nQuá trình quyết định thường gồm năm bước. Truyền thông có việc làm ở mỗi bước:\n\n1. **Nhận ra nhu cầu:** quảng cáo gợi ra tình huống quen thuộc.\n2. **Tìm thông tin:** trang web, đánh giá, bài báo phải dễ tìm.\n3. **So sánh lựa chọn:** nhân viên và nội dung so sánh giúp khách tự tin.\n4. **Mua:** khuyến mãi, cách thanh toán dễ và cam kết đổi trả giúp vượt do dự.\n5. **Sau khi mua:** tin hướng dẫn và chăm sóc làm khách yên tâm, quay lại và giới thiệu.\n\nMua kẹo thì các bước gần như nhập làm một. Mua xe máy thì khách có thể đi tới đi lui hàng tháng.\n\n**Người tham gia quyết định** cũng không chỉ có một. Khi mua sữa cho trẻ, đứa trẻ là người dùng, mẹ là người quyết định, bà ngoại và bác sĩ là người ảnh hưởng, còn bố có thể là người trả tiền. Mỗi vai cần một thông điệp khác.\n\n> [!EXAMPLE] Ví dụ 2: Tìm khâu bị nghẽn\n> **Trung tâm tiếng Anh** hỏi 300 phụ huynh trong khu vực.\n> **Biết trung tâm:** 240 người, tức 80%.\n> **Hiểu đúng điểm khác biệt là lớp dưới 10 học viên:** 48 người, tức 20% của số người biết.\n> **Có ý định đăng ký học thử:** 24 người, tức 50% của số người hiểu đúng.\n> **Kết luận:** nhiều người đã biết tên, và ai hiểu thì khá thích. Khâu nghẽn là **hiểu**. Trung tâm nên đổi nội dung, không cần mua thêm lượt hiển thị.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=o6oyCeYQWPE",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i02_art2",
      "moduleId": "imc_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Khách xử lý thông điệp bằng lý trí hay cảm xúc?",
      "summary": "So sánh các trình tự phản hồi, hai con đường thuyết phục, vai trò của cảm xúc và trí nhớ.",
      "contentText": "> Câu hỏi của bài: **vì sao quảng cáo máy lọc nước đầy thông số, còn quảng cáo kẹo cao su chỉ có vài người cười?**\n\nHọc xong bài này, bạn chọn được kiểu thông điệp phù hợp với mức độ quan tâm của khách *(CLO1, CLO2, CLO6)*.\n\n## 1. Trình tự phản hồi\n\nCác mô hình cổ điển cho rằng khách đi qua ba tầng: **nhận thức** (biết, hiểu), **cảm xúc** (thích, tin) và **hành vi** (thử, mua).\n\n| Mô hình | Các bước |\n| :--- | :--- |\n| AIDA | Chú ý, quan tâm, mong muốn, hành động |\n| Thang hiệu ứng (Lavidge và Steiner, 1961) | Biết, hiểu, thích, ưa hơn, tin chắc, mua |\n\nThứ tự không phải lúc nào cũng giống nhau:\n\n- **Học, cảm, làm:** tìm hiểu kỹ rồi mới mua. Ví dụ laptop, khóa học.\n- **Làm, cảm, học:** mua trước, rồi mới thích và tìm lý do. Ví dụ khi hai lựa chọn gần giống nhau.\n- **Học, làm, cảm:** thấy quen tên nên mua, dùng rồi mới có cảm xúc. Ví dụ kẹo, nước suối.\n\n> [!EXAMPLE] Ví dụ 1: Phễu AIDA và chỗ nên sửa (số liệu giả định)\n> **Thấy quảng cáo:** 100.000 người.\n> **Chú ý:** 40.000 người, tức 40%.\n> **Quan tâm, bấm xem:** 8.000 người, tức 20% của bước trước.\n> **Mong muốn, bỏ vào giỏ:** 2.000 người, tức 25%.\n> **Hành động, mua:** 200 người, tức 10%.\n> **Phương án 1:** nâng tỷ lệ quan tâm từ 20% lên 30%. Kết quả: 12.000, rồi 3.000, rồi 300 đơn.\n> **Phương án 2:** nâng tỷ lệ mua từ 10% lên 15%. Kết quả: 2.000 × 15% = 300 đơn.\n> **Hai phương án cho cùng kết quả.** Hãy chọn cách rẻ và nhanh hơn. Sửa trang thanh toán thường rẻ hơn quay lại video.\n\n## 2. Hai con đường thuyết phục\n\nMô hình **khả năng cân nhắc kỹ** (Elaboration Likelihood Model) của Petty và Cacioppo cho rằng có hai con đường:\n\n| | Con đường trung tâm | Con đường ngoại vi |\n| :--- | :--- | :--- |\n| Khi nào | Khách quan tâm và có khả năng suy xét | Khách ít quan tâm hoặc không có thời gian |\n| Điều thuyết phục | Lý lẽ, bằng chứng, so sánh | Người nổi tiếng, âm nhạc, màu sắc, số người đã mua |\n| Thái độ tạo ra | Bền, khó bị lay chuyển | Dễ phai, cần nhắc lại |\n\n> [!EXAMPLE] Ví dụ 2: Máy lọc nước và kẹo cao su\n> **Máy lọc nước** giá 8 triệu đồng, dùng nhiều năm, liên quan đến sức khỏe. Khách quan tâm cao nên cần chứng nhận, chi phí thay lõi mỗi năm và bảng so sánh.\n> **Kẹo cao su** giá 5.000 đồng. Khách không cần suy nghĩ. Một cảnh vui, một giai điệu dễ nhớ và vị trí gần quầy thu ngân có tác dụng hơn bảng thành phần.\n> **Cùng một chiến dịch máy lọc nước** vẫn cần cả hai con đường: video vui để kéo chú ý, trang chi tiết để thuyết phục.\n\nĐó là câu trả lời cho câu hỏi đầu bài: kiểu thông điệp đi theo **mức độ quan tâm và khả năng suy xét** của khách.\n\n## 3. Học hỏi và cảm xúc\n\nKhách học về thương hiệu theo ba cách:\n\n- **Liên tưởng:** thương hiệu xuất hiện nhiều lần cùng ngày Tết thì dần gợi cảm giác sum họp.\n- **Kết quả của hành động:** mua, thấy ngon, được tích điểm, nên mua lại.\n- **Quan sát người khác:** xem người dùng thật làm rồi làm theo.\n\n**Chấp nhận** đến khi khách thấy thông điệp hợp với hiểu biết của mình. Nếu không, trong đầu khách sẽ xuất hiện lý lẽ phản bác: \"chắc lại nói quá\". Bằng chứng và giọng nói vừa phải làm giảm phản bác.\n\n**Cảm xúc** giúp thông điệp được chú ý và nhớ lâu hơn. Nhưng cảm xúc phải gắn với thương hiệu. Người xem khóc vì đoạn phim rồi quên tên nhãn hàng thì tiền quảng cáo đã mất.\n\nSợ hãi cũng là một cảm xúc hay được dùng, ví dụ trong quảng cáo mũ bảo hiểm. Nó chỉ có ích khi đi kèm **cách phòng tránh làm được ngay**. Dọa quá mức khiến người ta né tránh, và lợi dụng nỗi sợ để bán hàng là vi phạm đạo đức.\n\n## 4. Trí nhớ\n\n- **Trí nhớ làm việc** giữ rất ít thông tin trong thời gian ngắn. Vì vậy mỗi mẫu quảng cáo chỉ nên có **một ý chính**.\n- **Trí nhớ dài hạn** lưu thông tin theo mạng liên tưởng. Màu sắc, nhạc hiệu, khẩu hiệu là những lối vào mạng đó.\n\n**Xử lý có ý thức** là khi khách chủ động đọc, so sánh. **Xử lý vô thức** là khi khách chỉ lướt qua nhưng vẫn thấy quen sau nhiều lần gặp. Cảm giác quen thường làm khách thấy dễ chịu với thương hiệu hơn. Lặp lại quá nhiều thì gây chán, nên cần đổi cách thể hiện mà giữ ý chính.\n\nLặp lại dồn trong vài ngày giúp nhớ nhanh nhưng quên cũng nhanh. Trải đều nhiều tuần thì nhớ chậm hơn nhưng bền hơn. Sự kiện ngắn nên dồn, thương hiệu dùng quanh năm nên trải.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=CHzbcrfaAys",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i02_art3",
      "moduleId": "imc_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Từ sự thật về khách đến ý tưởng lớn",
      "summary": "Hiểu vì sao sáng tạo quan trọng, đi qua quy trình sáng tạo và chọn chiến lược thông điệp.",
      "contentText": "> Câu hỏi của bài: **làm sao biết một ý tưởng quảng cáo là hay, hay chỉ là lạ?**\n\nHọc xong bài này, bạn đi được từ sự thật về khách đến ý tưởng lớn và chấm điểm ý tưởng bằng tiêu chí rõ ràng *(CLO1, CLO2, CLO6)*.\n\n## 1. Vì sao cần sáng tạo?\n\nKhách không có nghĩa vụ xem quảng cáo. Sáng tạo giúp thông điệp được chú ý với ít tiền hơn, dễ nhớ hơn và có thể được chia sẻ. Trong truyền thông, sáng tạo phải đủ ba điều:\n\n- **Mới:** khác những gì đối thủ đang làm.\n- **Phù hợp:** gắn với lợi ích của sản phẩm và với khách.\n- **Có tác dụng:** phục vụ mục tiêu đã đặt.\n\nThiếu điều thứ hai thì chỉ là lạ. Đó là một nửa câu trả lời cho câu hỏi đầu bài.\n\n## 2. Quy trình sáng tạo\n\n1. **Chuẩn bị:** đọc bản tóm tắt yêu cầu, gặp khách hàng, dùng thử sản phẩm.\n2. **Tìm sự thật ngầm hiểu (insight):** điều khách cảm thấy đúng nhưng ít khi nói ra.\n3. **Ấp ủ và nảy ý:** viết thật nhiều ý, chưa chê ý nào.\n4. **Chọn lọc:** chấm theo tiêu chí, bỏ ý không phục vụ mục tiêu.\n5. **Thử và hoàn thiện:** cho nhóm khách nhỏ xem, sửa rồi mới sản xuất.\n\n**Ý tưởng lớn** (big idea) là một ý đơn giản nối sự thật về khách với lợi ích của thương hiệu, và đủ rộng để dùng cho nhiều kênh, nhiều tháng.\n\n> [!EXAMPLE] Ví dụ 1: Từ sự thật đến ý tưởng (tình huống giả định)\n> **Sản phẩm:** ứng dụng nhắc uống thuốc cho người lớn tuổi.\n> **Quan sát:** con cái ở xa gọi về, câu đầu tiên thường là \"mẹ uống thuốc chưa?\".\n> **Sự thật ngầm hiểu:** con muốn hỏi chuyện vui, nhưng cuộc gọi nào cũng thành cuộc kiểm tra.\n> **Lợi ích của sản phẩm:** ứng dụng nhắc thay và báo lại cho con.\n> **Ý tưởng lớn:** \"Để cuộc gọi về nhà được nói chuyện khác.\"\n> **Mở rộng:** video một cuộc gọi, áp phích tại nhà thuốc, thẻ gợi ý 30 câu hỏi vui cho cha mẹ.\n\n## 3. Chiến lược sáng tạo thông điệp\n\n**Nói điều gì?** Chọn một lời hứa chính, có lý do để tin. **Nói thế nào?** Chọn cách thể hiện:\n\n| Chiến lược | Nội dung | Hợp với |\n| :--- | :--- | :--- |\n| Lợi điểm bán hàng độc đáo | Một điều chỉ mình có và khách cần | Sản phẩm có khác biệt thật |\n| Hình ảnh thương hiệu | Gắn với một phong cách, cá tính | Hàng thời trang, đồ uống |\n| Định vị | So với lựa chọn khác trong đầu khách | Thị trường đông đối thủ |\n| Cộng hưởng | Gợi lại trải nghiệm quen thuộc | Hàng gia đình, dịp lễ |\n| Thông tin | Tin mới, tính năng, giá | Sản phẩm mới, khách quan tâm cao |\n\nCách thể hiện có thể là một lát cắt cuộc sống, minh họa công dụng, lời kể của người dùng thật, so sánh, hài hước hoặc hoạt hình. Quảng cáo so sánh trực tiếp với doanh nghiệp khác bị pháp luật Việt Nam hạn chế, nên hãy hỏi người am hiểu pháp luật trước khi dùng.\n\n> [!TIP] Góc nhìn Việt Nam\n> Dịp Tết 2026, Red Bull đứng đầu bảng xếp hạng chiến dịch trên mạng xã hội của YouNet Media với ý **\"Năm mới bản lĩnh, Húc tới đi!\"**. Cùng một ý, thương hiệu có phim quảng cáo với một ca sĩ nổi tiếng, trò \"Tạo trailer bom tấn 2026\" bằng AI trên Zalo để mỗi người tự ghi mục tiêu của mình, và quầy trải nghiệm tại siêu thị. Bảng xếp hạng ghi nhận 47.089 người dùng chất lượng và 107.701 lượt thảo luận từ ngày 01/10/2025 đến 06/3/2026. Đây là số đo thảo luận, không phải số đo doanh thu.\n> Nguồn: [YouNet Media trên Brands Vietnam, tháng 4/2026](https://www.brandsvietnam.com/congdong/topic/ymi-ranking-tet-2026-giai-ma-cac-chien-dich-hang-dau)\n\n> [!EXAMPLE] Ví dụ 2: Chấm điểm ba ý tưởng\n> **Tiêu chí và trọng số:** phù hợp chiến lược 40%, khác biệt 30%, dễ mở rộng 20%, ít rủi ro 10%.\n> **Ý A** được 9, 5, 6, 8 điểm: 3,6 + 1,5 + 1,2 + 0,8 = 7,1.\n> **Ý B** được 7, 9, 8, 6 điểm: 2,8 + 2,7 + 1,6 + 0,6 = 7,7.\n> **Ý C** được 5, 9, 7, 4 điểm: 2,0 + 2,7 + 1,4 + 0,4 = 6,5.\n> **Chọn ý B để thử với khách.** Ý C cũng khác biệt như ý B nhưng ít phù hợp chiến lược, tức là \"chỉ lạ\".\n\nNửa còn lại của câu trả lời: ý hay là ý **đạt tiêu chí đã thống nhất trước khi xem ý tưởng**, rồi được khách thật xác nhận. Không phải ý mà sếp thích nhất.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Coi sự im lặng của khách là đã hiểu.** Phải đo xem họ hiểu gì.\n> **Cho rằng AIDA luôn đúng thứ tự.** Hàng ít quan tâm có thể mua trước, thích sau.\n> **Nhầm sự thật ngầm hiểu với số liệu.** \"Khách từ 18 đến 25 tuổi\" là mô tả, chưa phải sự thật ngầm hiểu.\n> **Nhầm ý tưởng lớn với khẩu hiệu.** Khẩu hiệu là một câu, ý tưởng lớn là gốc sinh ra nhiều câu và nhiều hoạt động.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Có 50.000 người thấy, 30% chú ý, 10% trong số đó bấm xem, 4% trong số bấm xem mua hàng. Có bao nhiêu đơn?\n2. Ý tưởng được 8, 6, 7, 9 điểm với trọng số 40%, 30%, 20%, 10%. Tổng điểm là bao nhiêu?\n3. Bảo hiểm sức khỏe nên ưu tiên con đường trung tâm hay ngoại vi? Vì sao?\n\n*Đáp án: (1) 50.000 × 30% × 10% × 4% = 60 đơn. (2) 3,2 + 1,8 + 1,4 + 0,9 = 7,3. (3) Trung tâm, vì khách quan tâm cao, tiền lớn và rủi ro lớn nên cần bằng chứng.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Launch! Advertising and Promotion in Real Time, chương 4: người tiêu dùng và quá trình truyền thông](https://saylordotorg.github.io/text_launch-advertising-and-promotion-in-real-time/s07-consumers-and-the-communicatio.html).\n- [Launch! Advertising and Promotion in Real Time, chương 12: làm cho thông điệp bán được hàng](https://saylordotorg.github.io/text_launch-advertising-and-promotion-in-real-time/s15-make-the-message-sell-ss-k-ens.html).",
      "config": {},
      "estimatedMinutes": 27,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i02_fc",
      "moduleId": "imc_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Công chúng và thông điệp (7 thẻ)",
      "summary": "Ghi nhớ quá trình truyền thông, trình tự phản hồi, hai con đường thuyết phục và ý tưởng lớn.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "imc_fc02_1",
            "front": "Mã hóa và giải mã khác nhau thế nào?",
            "back": "Mã hóa là người gửi biến ý thành chữ, hình, âm thanh. Giải mã là người nhận hiểu thông điệp theo kinh nghiệm của họ."
          },
          {
            "id": "imc_fc02_2",
            "front": "Nhiễu trong truyền thông là gì?",
            "back": "Mọi thứ làm thông điệp méo đi, như tiếng ồn, quảng cáo của đối thủ hoặc từ ngữ khó hiểu."
          },
          {
            "id": "imc_fc02_3",
            "front": "Bốn bước của AIDA?",
            "back": "Chú ý, quan tâm, mong muốn, hành động."
          },
          {
            "id": "imc_fc02_4",
            "front": "Khi nào nên dùng con đường trung tâm?",
            "back": "Khi khách quan tâm nhiều và có khả năng suy xét. Hãy dùng lý lẽ và bằng chứng."
          },
          {
            "id": "imc_fc02_5",
            "front": "Vì sao mỗi mẫu quảng cáo chỉ nên có một ý chính?",
            "back": "Vì trí nhớ làm việc giữ rất ít thông tin trong thời gian ngắn."
          },
          {
            "id": "imc_fc02_6",
            "front": "Sự thật ngầm hiểu (insight) là gì?",
            "back": "Điều khách cảm thấy đúng nhưng ít khi nói ra, và thương hiệu có thể giải quyết."
          },
          {
            "id": "imc_fc02_7",
            "front": "Ý tưởng lớn cần đạt điều gì?",
            "back": "Nối sự thật về khách với lợi ích của thương hiệu, đơn giản và dùng được cho nhiều kênh."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i02_quiz",
      "moduleId": "imc_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Công chúng và thông điệp (8 câu • 14 phút)",
      "summary": "Kiểm tra quá trình truyền thông, nhận thức, phản hồi, trí nhớ và sáng tạo.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "imc_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Người xem hiểu một câu quảng cáo theo kinh nghiệm riêng của mình. Đó là khâu nào?",
            "options": [
              {
                "id": "a",
                "text": "Mã hóa"
              },
              {
                "id": "b",
                "text": "Phản hồi"
              },
              {
                "id": "c",
                "text": "Giải mã"
              },
              {
                "id": "d",
                "text": "Nhiễu"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Giải mã là lúc người nhận gán ý nghĩa cho thông điệp.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "imc_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Phần lớn người xem nhớ cảnh phim cảm động nhưng không nhớ nhãn hàng. Vấn đề là gì?",
            "options": [
              {
                "id": "a",
                "text": "Quảng cáo không có cảm xúc"
              },
              {
                "id": "b",
                "text": "Cảm xúc chưa gắn với thương hiệu"
              },
              {
                "id": "c",
                "text": "Quảng cáo quá ngắn"
              },
              {
                "id": "d",
                "text": "Khách không thích phim"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Cảm xúc chỉ có ích khi người xem nối được nó với thương hiệu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "imc_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Có 80.000 người thấy quảng cáo, 25% chú ý, 10% trong số đó bấm xem và 5% trong số bấm xem mua hàng. Số đơn là:",
            "options": [
              {
                "id": "a",
                "text": "20.000"
              },
              {
                "id": "b",
                "text": "2.000"
              },
              {
                "id": "c",
                "text": "400"
              },
              {
                "id": "d",
                "text": "100"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "80.000 × 25% = 20.000. 20.000 × 10% = 2.000. 2.000 × 5% = 100 đơn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "imc_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Khách chuẩn bị mua gói bảo hiểm nhiều năm. Thông điệp nào hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Bảng quyền lợi, điều kiện chi trả và so sánh chi phí"
              },
              {
                "id": "b",
                "text": "Một điệu nhảy vui với người nổi tiếng"
              },
              {
                "id": "c",
                "text": "Khẩu hiệu thật ngắn và màu sắc mạnh"
              },
              {
                "id": "d",
                "text": "Trò chơi trúng thưởng trên mạng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khách quan tâm cao sẽ đi theo con đường trung tâm nên cần lý lẽ và bằng chứng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "imc_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Đâu là một sự thật ngầm hiểu?",
            "options": [
              {
                "id": "a",
                "text": "Khách hàng từ 25 đến 34 tuổi, sống ở thành phố"
              },
              {
                "id": "b",
                "text": "Có 60% khách mua hàng qua điện thoại"
              },
              {
                "id": "c",
                "text": "Người mới đi làm ngại mang cơm vì sợ bị nghĩ là không có tiền"
              },
              {
                "id": "d",
                "text": "Sản phẩm có ba màu và hai kích cỡ"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đó là một cảm giác thật mà ít người nói ra. Các ý còn lại là mô tả hoặc số liệu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "imc_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Ý tưởng được 7, 8, 6, 5 điểm với trọng số 40%, 30%, 20%, 10%. Tổng điểm là:",
            "options": [
              {
                "id": "a",
                "text": "6,5"
              },
              {
                "id": "b",
                "text": "6,9"
              },
              {
                "id": "c",
                "text": "7,2"
              },
              {
                "id": "d",
                "text": "7,8"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "2,8 + 2,4 + 1,2 + 0,5 = 6,9.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "imc_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát cho thấy 85% người dân biết tên thương hiệu nhưng chỉ 15% hiểu sản phẩm dùng để làm gì. Nên ưu tiên gì?",
            "options": [
              {
                "id": "a",
                "text": "Tăng số lần phát logo"
              },
              {
                "id": "b",
                "text": "Đổi tên thương hiệu"
              },
              {
                "id": "c",
                "text": "Giảm giá thật sâu"
              },
              {
                "id": "d",
                "text": "Đổi nội dung để giải thích công dụng rõ hơn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khâu nghẽn nằm ở hiểu, không nằm ở biết.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "imc_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Quảng cáo thực phẩm chức năng dọa người xem về bệnh nặng rồi mời mua. Nhận xét nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Lợi dụng nỗi sợ để bán hàng là vi phạm đạo đức"
              },
              {
                "id": "b",
                "text": "Chấp nhận được nếu doanh số tăng"
              },
              {
                "id": "c",
                "text": "Tốt, vì cảm xúc càng mạnh càng hiệu quả"
              },
              {
                "id": "d",
                "text": "Chỉ sai nếu phát trên truyền hình"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nỗi sợ chỉ nên dùng khi thông tin đúng và kèm cách phòng tránh thật sự có tác dụng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=PwXFmqQCK60",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i03_art",
      "moduleId": "imc_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Quảng cáo làm được gì và không làm được gì?",
      "summary": "Hiểu bản chất, vai trò, chức năng và những yêu cầu bắt buộc của quảng cáo.",
      "contentText": "> Câu hỏi của bài: **doanh số giảm. Tăng quảng cáo có chắc sẽ cứu được không?**\n\nHọc xong bài này, bạn giải thích được quảng cáo dùng để làm gì và kiểm tra được một mẫu quảng cáo theo yêu cầu cơ bản của pháp luật *(CLO1, CLO2, CLO6)*.\n\n## 1. Bản chất của quảng cáo\n\n**Quảng cáo** là hình thức truyền thông **trả tiền**, có người chịu trách nhiệm rõ ràng, đưa thông điệp đến nhiều người qua phương tiện truyền thông.\n\n| Đặc điểm | Ý nghĩa |\n| :--- | :--- |\n| Trả tiền | Bạn kiểm soát được nội dung, thời điểm và nơi xuất hiện |\n| Biết rõ ai quảng cáo | Người xem biết ai đang nói và ai chịu trách nhiệm |\n| Đến số đông | Chi phí cho mỗi người thấp dù tổng chi phí cao |\n| Ít riêng tư | Khó trả lời câu hỏi của từng người |\n\nVì người xem biết đây là lời của người bán, quảng cáo thường ít được tin hơn lời của báo chí hoặc bạn bè. Đó là lý do phải kết hợp với PR và đánh giá của người dùng thật.\n\n## 2. Vai trò, chức năng và nhiệm vụ\n\n**Ba chức năng chính:**\n\n- **Thông tin:** giới thiệu sản phẩm mới, cách dùng, giá, nơi bán.\n- **Thuyết phục:** cho thấy vì sao nên chọn thương hiệu này.\n- **Nhắc nhớ:** giữ thương hiệu trong đầu khách của sản phẩm đã quen.\n\nNgoài ra, quảng cáo **củng cố niềm tin** cho người vừa mua và hỗ trợ nhân viên bán hàng.\n\n**Vai trò theo vòng đời sản phẩm:** giai đoạn giới thiệu cần thông tin, giai đoạn tăng trưởng cần thuyết phục, giai đoạn bão hòa cần nhắc nhớ và làm mới, giai đoạn suy giảm chỉ giữ mức tối thiểu.\n\nVới nền kinh tế và xã hội, quảng cáo giúp khách biết lựa chọn, giúp báo chí có nguồn thu, nhưng cũng có thể cổ vũ tiêu dùng quá mức hoặc lan truyền định kiến. Chương 9 sẽ bàn kỹ.\n\n> [!EXAMPLE] Ví dụ 1: Doanh số giảm vì đâu?\n> **Hãng nước rửa chén** thấy doanh số giảm 20%. Khảo sát cho thấy:\n> **Nhận biết** vẫn là 75%, bằng năm trước.\n> **Tỷ lệ cửa hàng có bán** giảm từ 80% xuống 60%, vì nhà phân phối đổi sang nhãn khác.\n> **Tỷ lệ mua lại** của khách tìm thấy hàng vẫn như cũ.\n> **Kết luận:** vấn đề là phân phối. Phần giảm của phân phối là 20 chia 80 = 25%, đủ để giải thích phần lớn mức giảm doanh số.\n> **Tăng quảng cáo lúc này** chỉ khiến khách đi tìm rồi mua nhãn khác, vì cửa hàng không có hàng.\n\nĐó là câu trả lời cho câu hỏi đầu bài: **không chắc**. Quảng cáo giải quyết vấn đề nhận biết, hiểu và thái độ. Nó không sửa được sản phẩm kém, giá sai hay kệ hàng trống.\n\n## 3. Các loại quảng cáo\n\n- **Theo mục tiêu:** quảng cáo thương hiệu, quảng cáo sản phẩm, quảng cáo thu phản hồi trực tiếp, quảng cáo phục vụ cộng đồng.\n- **Theo phương tiện:** truyền hình, phát thanh, báo in, ngoài trời, phương tiện giao thông, trực tuyến, trong cửa hàng.\n- **Theo phạm vi:** địa phương, toàn quốc, quốc tế.\n\n## 4. Yêu cầu đối với một quảng cáo tốt\n\n1. **Trung thực:** nói đúng về công dụng, giá, xuất xứ. Có bằng chứng cho mọi khẳng định.\n2. **Đúng pháp luật:** sản phẩm được phép quảng cáo và có đủ giấy tờ.\n3. **Rõ ràng:** một ý chính, người xem hiểu trong vài giây.\n4. **Phù hợp văn hóa:** không xúc phạm, không kỳ thị.\n5. **Nhận ra được là quảng cáo:** không giả làm tin tức.\n\n> [!TIP] Góc nhìn Việt Nam\n> Luật Quảng cáo sửa đổi có hiệu lực từ ngày 01/01/2026, Nghị định 342/2025/NĐ-CP có hiệu lực từ ngày 15/02/2026. Với quảng cáo trên mạng, video phải tắt được sau **tối đa 5 giây**, hình ảnh tĩnh phải tắt được ngay, nút tắt phải thật và chỉ cần một lần bấm. Khi được yêu cầu, quảng cáo vi phạm phải được gỡ trong 24 giờ. Truyền hình không thu phí được dành tối đa 10% thời lượng phát sóng mỗi ngày cho quảng cáo, truyền hình trả tiền tối đa 5%.\n> Nguồn: [VietNamNet, về quy định tắt quảng cáo](https://vietnamnet.vn/tu-15-2-quang-cao-online-chi-duoc-cho-tat-toi-da-5-giay-2478814.html) và [Tạp chí Luật sư Việt Nam, về Nghị định 342/2025](https://lsvn.vn/nhung-diem-moi-cua-nghi-dinh-342-2025-nd-cp-quy-dinh-chi-tiet-luat-quang-cao-a169273.html)",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=lDno8XeyI-g",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i03_art2",
      "moduleId": "imc_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Bao nhiêu người thấy, thấy mấy lần, tốn bao nhiêu?",
      "summary": "Đi qua quy trình quản trị quảng cáo và tính độ phủ, tần suất, GRP, CPM.",
      "contentText": "> Câu hỏi của bài: **hai kế hoạch quảng cáo có cùng tổng điểm và giá gần bằng nhau. Chọn kế hoạch nào?**\n\nHọc xong bài này, bạn đọc được một kế hoạch quảng cáo bằng con số và biết ghép quảng cáo với công cụ khác *(CLO1, CLO2)*.\n\n## 1. Quy trình quản trị quảng cáo\n\nHãy nhớ năm chữ M trong tiếng Anh:\n\n1. **Mission (mục tiêu):** quảng cáo phải làm thay đổi điều gì?\n2. **Money (ngân sách):** được chi bao nhiêu?\n3. **Message (thông điệp):** nói điều gì, thể hiện ra sao?\n4. **Media (phương tiện):** ở đâu, khi nào, bao nhiêu lần?\n5. **Measurement (đo lường):** biết thành công bằng cách nào?\n\n**Mục tiêu tốt** phải nêu đủ bốn phần: với ai, thay đổi điều gì, từ bao nhiêu lên bao nhiêu, trong bao lâu. Cách viết này có từ mô hình DAGMAR của Colley, năm 1961.\n\n> [!EXAMPLE] Ví dụ 1: Viết và tính một mục tiêu\n> **Mục tiêu kém:** \"tăng độ nhận diện thương hiệu\".\n> **Mục tiêu tốt:** \"trong 6 tháng, tăng tỷ lệ nhận biết từ 20% lên 35% trong nhóm 100.000 phụ huynh có con từ 6 đến 10 tuổi ở thành phố\".\n> **Số người cần thêm:** (35% − 20%) × 100.000 = 15.000 người.\n> **Ngân sách 600 triệu đồng**, vậy mỗi người nhận biết mới tốn 600 triệu chia 15.000 = 40.000 đồng.\n> **Lợi ích:** cuối kỳ, bạn khảo sát lại và biết ngay đạt hay chưa.\n\n## 2. Các con số của kế hoạch phương tiện\n\n| Chỉ số | Ý nghĩa | Cách tính |\n| :--- | :--- | :--- |\n| Độ phủ (reach) | Phần trăm công chúng mục tiêu thấy ít nhất một lần | Số người thấy chia tổng công chúng |\n| Tần suất (frequency) | Số lần trung bình mỗi người thấy | Tổng số lần thấy chia số người thấy |\n| GRP (tổng điểm) | Sức nặng của kế hoạch | Độ phủ × tần suất |\n| CPM | Chi phí cho 1.000 lượt hiển thị | Chi phí chia số lượt × 1.000 |\n| CPP | Chi phí cho 1 điểm GRP | Chi phí chia GRP |\n\n> [!EXAMPLE] Ví dụ 2: Hai kế hoạch cùng 240 điểm\n> **Kế hoạch A:** phủ 60%, tần suất 4 lần. GRP = 60 × 4 = 240. Chi phí 1.200 triệu đồng, CPP = 5 triệu đồng.\n> **Kế hoạch B:** phủ 40%, tần suất 6 lần. GRP = 40 × 6 = 240. Chi phí 1.080 triệu đồng, CPP = 4,5 triệu đồng.\n> **Sản phẩm mới, dễ hiểu, ai cũng dùng:** chọn A để nhiều người biết.\n> **Sản phẩm khó hiểu, đối thủ quảng cáo dày:** chọn B để người xem gặp lại nhiều lần.\n> **Chỉ nhìn CPP** thì B luôn thắng, và bạn có thể chọn sai.\n\nĐó là câu trả lời cho câu hỏi đầu bài: **chọn theo mục tiêu**, không chọn theo tổng điểm.\n\n**Tính CPM:** 45 triệu đồng mua được 1.500.000 lượt hiển thị. CPM = 45 triệu chia 1.500.000 × 1.000 = 30.000 đồng. CPM thấp chưa chắc tốt. Nếu phần lớn lượt hiển thị đến sai người, bạn vẫn lãng phí.\n\nKhông có con số tần suất đúng cho mọi trường hợp. Thông điệp mới, phức tạp, nhiều đối thủ thì cần nhiều lần hơn. Hãy bắt đầu với một mức hợp lý rồi theo dõi. Khi tần suất tăng mà tỷ lệ bấm giảm, người xem đã chán.\n\n## 3. Lịch chạy quảng cáo\n\n- **Đều đặn:** chạy quanh năm, hợp với hàng dùng hằng ngày.\n- **Theo đợt:** chạy rồi nghỉ, hợp với hàng theo mùa và ngân sách nhỏ.\n- **Nhịp:** luôn duy trì mức thấp, tăng mạnh vào dịp quan trọng.\n\n## 4. Tích hợp quảng cáo với công cụ khác\n\n- **Với PR:** để tin tức hoặc sự kiện đi trước tạo lòng tin, quảng cáo đi sau để nhiều người biết.\n- **Với xúc tiến bán hàng:** quảng cáo cho biết có chương trình, khuyến mãi cho lý do mua ngay.\n- **Với bán hàng cá nhân:** khách đã thấy quảng cáo thì nhân viên dễ mở lời hơn.\n- **Với marketing trực tiếp:** quảng cáo mời đăng ký, doanh nghiệp chăm sóc từng người sau đó.\n- **Với kênh trực tuyến:** biển ngoài trời có mã QR dẫn về đúng trang nói cùng một ý.\n\nBa thứ phải giống nhau giữa các kênh: **lời hứa chính, dấu hiệu nhận ra thương hiệu và lời kêu gọi hành động**. Cảnh quay, độ dài và giọng điệu có thể đổi theo kênh.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm độ phủ với số lượt hiển thị.** Một người xem 5 lần là 5 lượt hiển thị nhưng chỉ 1 người.\n> **Lấy doanh số làm mục tiêu duy nhất của quảng cáo.** Doanh số còn phụ thuộc giá, phân phối và đối thủ.\n> **Chọn theo CPM thấp nhất.** Phải xét có đúng người hay không.\n> **Quên đo mức ban đầu.** Không biết trước là 20% thì không thể nói đã tăng lên 35%.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Kế hoạch phủ 50%, tần suất 5 lần, chi phí 750 triệu đồng. Tính GRP và CPP.\n2. Chi 24 triệu đồng, có 600.000 lượt hiển thị. CPM là bao nhiêu?\n3. Có 300.000 lượt hiển thị đến 75.000 người. Tần suất trung bình là bao nhiêu?\n\n*Đáp án: (1) GRP = 250, CPP = 3 triệu đồng. (2) 24 triệu chia 600.000 × 1.000 = 40.000 đồng. (3) 300.000 chia 75.000 = 4 lần.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Launch! Advertising and Promotion in Real Time, chương 10: lập kế hoạch và mua phương tiện](https://saylordotorg.github.io/text_launch-advertising-and-promotion-in-real-time/s13-plan-and-buy-media-ss-k-choose.html).\n- [MIT OpenCourseWare trên YouTube, bài giảng số 24 về quảng cáo](https://www.youtube.com/watch?v=QI0sbbKVB00).",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i03_fc",
      "moduleId": "imc_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Quảng cáo (6 thẻ)",
      "summary": "Ghi nhớ bản chất, chức năng, năm chữ M và các chỉ số phương tiện.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "imc_fc03_1",
            "front": "Bốn đặc điểm của quảng cáo?",
            "back": "Trả tiền, biết rõ ai quảng cáo, đến số đông và ít riêng tư."
          },
          {
            "id": "imc_fc03_2",
            "front": "Ba chức năng chính của quảng cáo?",
            "back": "Thông tin, thuyết phục và nhắc nhớ."
          },
          {
            "id": "imc_fc03_3",
            "front": "Năm chữ M trong quản trị quảng cáo?",
            "back": "Mục tiêu, ngân sách, thông điệp, phương tiện và đo lường."
          },
          {
            "id": "imc_fc03_4",
            "front": "GRP tính thế nào?",
            "back": "Độ phủ (tính theo phần trăm) nhân với tần suất trung bình."
          },
          {
            "id": "imc_fc03_5",
            "front": "CPM là gì?",
            "back": "Chi phí cho 1.000 lượt hiển thị."
          },
          {
            "id": "imc_fc03_6",
            "front": "Một mục tiêu quảng cáo tốt nêu đủ điều gì?",
            "back": "Với ai, thay đổi điều gì, từ bao nhiêu lên bao nhiêu và trong bao lâu."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i03_quiz",
      "moduleId": "imc_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Quảng cáo (8 câu • 14 phút)",
      "summary": "Kiểm tra bản chất, chức năng, chỉ số phương tiện và quy định về quảng cáo.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "imc_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Đặc điểm nào giúp doanh nghiệp kiểm soát được nội dung và thời điểm của quảng cáo?",
            "options": [
              {
                "id": "a",
                "text": "Doanh nghiệp trả tiền cho phương tiện"
              },
              {
                "id": "b",
                "text": "Quảng cáo đến được số đông"
              },
              {
                "id": "c",
                "text": "Người xem có thể trả lời"
              },
              {
                "id": "d",
                "text": "Báo chí viết giúp nội dung"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vì trả tiền mua chỗ và thời gian, doanh nghiệp quyết định nội dung và lúc xuất hiện.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "imc_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Kế hoạch phủ 70% công chúng, tần suất trung bình 3 lần. GRP bằng:",
            "options": [
              {
                "id": "a",
                "text": "73"
              },
              {
                "id": "b",
                "text": "23"
              },
              {
                "id": "c",
                "text": "210"
              },
              {
                "id": "d",
                "text": "2.100"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "70 × 3 = 210 điểm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "imc_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Chi 36 triệu đồng để có 900.000 lượt hiển thị. CPM là:",
            "options": [
              {
                "id": "a",
                "text": "25.000 đồng"
              },
              {
                "id": "b",
                "text": "32.400 đồng"
              },
              {
                "id": "c",
                "text": "36.000 đồng"
              },
              {
                "id": "d",
                "text": "40.000 đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "36 triệu chia 900.000 = 40 đồng mỗi lượt, tức 40.000 đồng cho 1.000 lượt.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "imc_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Mục tiêu nào được viết tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Làm cho thương hiệu nổi tiếng hơn"
              },
              {
                "id": "b",
                "text": "Tăng tỷ lệ nhận biết từ 20% lên 30% ở nhóm sinh viên trong 3 tháng"
              },
              {
                "id": "c",
                "text": "Có video thật ấn tượng trong quý này"
              },
              {
                "id": "d",
                "text": "Tăng quảng cáo thêm 30%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mục tiêu này nêu đủ công chúng, mức thay đổi và thời hạn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "imc_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Sản phẩm đã quen thuộc và thị trường bão hòa. Chức năng nào của quảng cáo quan trọng nhất?",
            "options": [
              {
                "id": "a",
                "text": "Giải thích cách dùng lần đầu"
              },
              {
                "id": "b",
                "text": "Tìm nhà phân phối mới"
              },
              {
                "id": "c",
                "text": "Nhắc nhớ"
              },
              {
                "id": "d",
                "text": "Tuyển nhân viên"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Khách đã biết sản phẩm. Quảng cáo giữ thương hiệu trong đầu họ khi cần mua.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "imc_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Theo quy định áp dụng từ ngày 15/02/2026, video quảng cáo trên mạng phải cho người xem tắt sau tối đa bao lâu?",
            "options": [
              {
                "id": "a",
                "text": "15 giây"
              },
              {
                "id": "b",
                "text": "10 giây"
              },
              {
                "id": "c",
                "text": "30 giây"
              },
              {
                "id": "d",
                "text": "5 giây"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nghị định 342/2025/NĐ-CP quy định thời gian chờ để tắt quảng cáo dạng video tối đa là 5 giây.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "imc_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Doanh số giảm. Nhận biết không đổi, nhưng tỷ lệ cửa hàng có bán giảm từ 90% xuống 63%. Nên làm gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Khôi phục phân phối ở các cửa hàng"
              },
              {
                "id": "b",
                "text": "Tăng gấp đôi quảng cáo truyền hình"
              },
              {
                "id": "c",
                "text": "Đổi khẩu hiệu"
              },
              {
                "id": "d",
                "text": "Thuê người nổi tiếng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phân phối đã giảm 30%. Khách tìm mà không thấy hàng thì quảng cáo thêm không giúp được.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "imc_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Mẫu quảng cáo có nút tắt giả, bấm vào thì mở trang bán hàng. Nhận xét nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Hợp lý vì tăng lượt bấm"
              },
              {
                "id": "b",
                "text": "Vi phạm quy định và đánh lừa người xem"
              },
              {
                "id": "c",
                "text": "Chỉ sai nếu sản phẩm kém chất lượng"
              },
              {
                "id": "d",
                "text": "Được phép nếu video dưới 5 giây"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nút tắt giả bị cấm. Nó cũng làm số đo sai và làm mất lòng tin.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=YCK3bq6JpLw",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i04_art",
      "moduleId": "imc_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Uy tín không mua được bằng tiền quảng cáo",
      "summary": "Hiểu bản chất, vai trò, công chúng và các công cụ của quan hệ công chúng.",
      "contentText": "> Câu hỏi của bài: **một bài báo khen sản phẩm và một mẫu quảng cáo cùng kích thước. Vì sao tác dụng của chúng khác nhau?**\n\nHọc xong bài này, bạn phân biệt được PR với quảng cáo và chọn được công cụ cho từng nhóm công chúng *(CLO1, CLO2, CLO6)*.\n\n## 1. Bản chất của quan hệ công chúng\n\n**Quan hệ công chúng** (Public Relations, viết tắt PR) là hoạt động có kế hoạch để xây dựng và giữ gìn sự hiểu biết, tin cậy giữa một tổ chức và các nhóm có liên quan.\n\nPR là quan hệ **hai chiều**. Tổ chức không chỉ nói, mà còn phải lắng nghe và sửa mình.\n\n| | Quảng cáo | PR |\n| :--- | :--- | :--- |\n| Trả tiền cho chỗ đăng | Có | Không trả cho tin bài của báo chí |\n| Kiểm soát nội dung | Cao | Thấp, nhà báo tự quyết định |\n| Độ tin cậy | Thấp hơn | Cao hơn, vì có bên thứ ba |\n| Thời gian | Theo đợt | Lâu dài |\n| Công chúng | Chủ yếu là khách hàng | Mọi nhóm có liên quan |\n\nĐó là câu trả lời cho câu hỏi đầu bài. Bài báo có **người thứ ba đứng ra xác nhận**, còn quảng cáo là lời của người bán. Đổi lại, bạn không kiểm soát được nhà báo viết gì.\n\nBài viết **trả tiền** để đăng trên báo là quảng cáo, dù trông giống tin tức. Hãy ghi rõ điều đó. Giấu đi là lừa người đọc.\n\n## 2. Vai trò của PR\n\n- **Tạo uy tín** trước khi bán hàng, nhất là với sản phẩm mới hoặc nhạy cảm.\n- **Giải thích** những điều phức tạp mà quảng cáo 15 giây không nói hết.\n- **Giữ quan hệ** với nhân viên, cộng đồng và cơ quan quản lý.\n- **Phòng ngừa và xử lý khủng hoảng.**\n\n## 3. Công chúng của PR\n\n| Nhóm | Họ quan tâm điều gì? | Cách trò chuyện |\n| :--- | :--- | :--- |\n| Nhân viên | Việc làm, công bằng, tự hào | Họp nội bộ, bản tin, lãnh đạo gặp trực tiếp |\n| Khách hàng | Chất lượng, an toàn, lời hứa | Trang chính thức, sự kiện, trả lời ý kiến |\n| Báo chí | Tin thật, nhanh, có người trả lời | Thông cáo báo chí, họp báo, phỏng vấn |\n| Cộng đồng xung quanh | Môi trường, việc làm, tiếng ồn | Gặp gỡ địa phương, hoạt động xã hội |\n| Cơ quan quản lý | Tuân thủ pháp luật | Báo cáo đúng hạn, minh bạch |\n| Nhà đầu tư, đối tác | Kết quả và rủi ro | Báo cáo thường niên, họp cổ đông |\n\n> [!EXAMPLE] Ví dụ 1: Nói với ai trước?\n> **Nhà máy thực phẩm** sắp dời địa điểm. Nhóm PR chấm hai điều, từ 1 đến 5: mức ảnh hưởng và mức quan tâm.\n> **Nhân viên:** ảnh hưởng 4, quan tâm 5.\n> **Chính quyền địa phương:** ảnh hưởng 5, quan tâm 4.\n> **Người dân quanh nhà máy mới:** ảnh hưởng 3, quan tâm 5.\n> **Khách mua lẻ:** ảnh hưởng 2, quan tâm 1.\n> **Quyết định:** gặp chính quyền và nhân viên trước, rồi đến người dân, sau cùng mới đăng tin rộng rãi.\n> **Vì sao không đăng báo trước?** Nhân viên biết tin mất việc qua báo chí sẽ mất lòng tin vào công ty.\n\n## 4. Công cụ của PR\n\n- **Thông cáo báo chí:** trả lời ngay ai, cái gì, khi nào, ở đâu, vì sao. Ý quan trọng nhất đứng đầu.\n- **Họp báo và phỏng vấn:** dùng khi có tin đủ lớn hoặc cần trả lời nhiều câu hỏi.\n- **Sự kiện:** khai trương, hội thảo, ngày mở cửa nhà máy.\n- **Tài trợ:** gắn tên với thể thao, văn hóa, giáo dục.\n- **Hoạt động trách nhiệm xã hội:** phải gắn với hoạt động thật của doanh nghiệp.\n- **Ấn phẩm và kênh riêng:** báo cáo, bản tin, trang web, mạng xã hội.\n- **Vận động chính sách** hợp pháp, công khai.\n\n> [!EXAMPLE] Ví dụ 2: Vì sao không nên quy bài báo ra tiền quảng cáo?\n> **Cách tính hay gặp:** bài báo chiếm nửa trang, nửa trang quảng cáo giá 40 triệu đồng, vậy \"PR đem lại 40 triệu đồng\".\n> **Sai ở đâu?** Bài báo có thể chê sản phẩm, có thể ít người đọc, và cách tính này không cho biết người đọc thay đổi điều gì.\n> **Cách tốt hơn:** hỏi 200 người trong nhóm mục tiêu trước và sau. Trước có 60 người tin thương hiệu an toàn, tức 30%. Sau có 84 người, tức 42%. PR gắn với mức tăng **12 điểm phần trăm**.\n> **Vẫn cần thận trọng:** nếu cùng lúc có quảng cáo, chưa thể nói toàn bộ mức tăng là nhờ PR.",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=RiXTk_zds_w",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i04_art2",
      "moduleId": "imc_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Kế hoạch PR và 24 giờ đầu của khủng hoảng",
      "summary": "Lập kế hoạch PR theo bốn bước, xử lý khủng hoảng và tích hợp PR vào IMC.",
      "contentText": "> Câu hỏi của bài: **khách đăng ảnh vật lạ trong sản phẩm của bạn. Trong 24 giờ đầu, bạn làm gì?**\n\nHọc xong bài này, bạn lập được một kế hoạch PR ngắn và một kịch bản xử lý khủng hoảng *(CLO1, CLO2, CLO6)*.\n\n## 1. Lập kế hoạch PR theo bốn bước\n\n1. **Nghiên cứu:** công chúng đang nghĩ gì? Vì sao? Ai có tiếng nói?\n2. **Lập kế hoạch:** mục tiêu, công chúng, thông điệp chính, chiến lược, hoạt động, lịch, ngân sách.\n3. **Truyền thông:** thực hiện đúng lịch, giữ một người phát ngôn.\n4. **Đánh giá:** so với mục tiêu và rút kinh nghiệm.\n\n**Chiến lược** là cách đi đến mục tiêu, còn **hoạt động** là việc cụ thể. Ví dụ, mục tiêu là tăng lòng tin về an toàn. Chiến lược là \"để người khác tự kiểm tra\". Hoạt động là mở cửa nhà máy mỗi thứ Bảy và công bố kết quả kiểm nghiệm.\n\nHai hướng chiến lược thường gặp:\n\n- **Chủ động:** tạo tin và quan hệ khi mọi việc bình thường.\n- **Phản ứng:** trả lời khi có sự cố hoặc tin đồn.\n\nTổ chức có quan hệ tốt từ trước thì được lắng nghe nhiều hơn khi gặp sự cố.\n\n> [!EXAMPLE] Ví dụ 1: Đọc số liệu truyền thông\n> **Trong một tháng** có 1.600 lượt nhắc đến ngành hàng, trong đó 400 lượt nhắc đến thương hiệu của bạn.\n> **Thị phần thảo luận:** 400 chia 1.600 = 25%.\n> **Sắc thái:** 90 tích cực, 250 trung lập, 60 tiêu cực.\n> **Chỉ số sắc thái ròng:** (90 − 60) chia 400 = 7,5%.\n> **Tháng sau** có 700 lượt nhắc, gồm 70 tích cực, 210 trung lập và 420 tiêu cực. Chỉ số ròng là (70 − 420) chia 700 = −50%.\n> **Bài học:** được nhắc nhiều hơn chưa chắc đã tốt. Luôn đọc số lượng cùng với sắc thái.\n\n## 2. Xử lý khủng hoảng\n\n**Trước khi xảy ra:** lập danh sách rủi ro, chỉ định người phát ngôn, chuẩn bị mẫu thông báo và danh bạ liên lạc.\n\n**Khi xảy ra**, hãy nhớ thứ tự:\n\n1. **Bảo vệ con người trước.** Ngừng bán, cảnh báo nếu có nguy cơ.\n2. **Xác minh sự thật.** Điều gì đã biết, điều gì chưa biết.\n3. **Lên tiếng sớm.** Nói rõ đã biết tin, đang làm gì, khi nào có tin tiếp.\n4. **Nhận trách nhiệm** phần lỗi của mình, xin lỗi người bị ảnh hưởng.\n5. **Khắc phục** và công bố cách phòng ngừa.\n6. **Theo dõi** và cập nhật đúng hẹn.\n\n**Không nên:** im lặng, xóa bình luận, đổ lỗi cho khách, đoán nguyên nhân khi chưa có bằng chứng.\n\n> [!EXAMPLE] Ví dụ 2: Kịch bản 24 giờ\n> **Giờ 0 đến 1:** ghi lại nội dung, liên hệ khách, báo người phụ trách.\n> **Giờ 1 đến 3:** kiểm tra lô hàng, tạm ngừng bán lô liên quan.\n> **Giờ 3 đến 4:** thông báo đầu tiên: \"Chúng tôi đã nhận được phản ánh, đã ngừng bán lô này và sẽ cập nhật trước 18 giờ hôm nay.\"\n> **Giờ 4 đến 12:** kiểm nghiệm, trả lời báo chí qua một người phát ngôn, gửi hướng dẫn cho cửa hàng và nhân viên.\n> **Trước 18 giờ:** cập nhật đúng hẹn, dù chưa có kết luận cuối cùng.\n> **Giờ 12 đến 24:** công bố cách đổi trả, xin lỗi nếu có lỗi, nêu bước phòng ngừa.\n> **Dừng quảng cáo đã lên lịch.** Một video vui nhộn xuất hiện giữa sự cố sẽ làm khách giận hơn.\n\nĐó là câu trả lời cho câu hỏi đầu bài: bảo vệ khách, xác minh, lên tiếng sớm, rồi giữ đúng lời hẹn cập nhật.\n\n> [!TIP] Góc nhìn Việt Nam\n> Ngày 28/5/2023, một khách hàng đăng ảnh vật giống con sâu trong chai nước hoa hồng Cocoon. Ngày 29/5, hãng đăng lời xin lỗi trên trang chính thức, nhận **thiếu sót ở khâu kiểm tra cuối cùng**, đăng ảnh nhà máy và đề nghị các nơi bán thu hồi sản phẩm. Hãng cũng tặng 5.000 chai sản phẩm mới cho những người đăng ký đầu tiên. Bài báo đánh giá phản ứng này là kịp thời, nhưng không công bố số đo về lòng tin trước và sau, nên hãy trích dẫn đúng mức đó.\n> Nguồn: [Advertising Vietnam, ngày 02/6/2023](https://advertisingvietnam.com/article/cocoon-chung-minh-suc-manh-cua-loi-xin-loi-kip-thoi-khong-chi-lam-yen-long-nguoi-tieu-dung-ma-con-dep-con-bao-khung-hoang-trong-1-ngay-p22127)\n\n## 3. Tích hợp PR vào IMC\n\n- **Đi trước quảng cáo:** tin về phát minh hoặc câu chuyện thật tạo lòng tin, quảng cáo mở rộng độ phủ.\n- **Cùng xúc tiến bán hàng:** chương trình \"đổi vỏ chai lấy cây\" vừa là khuyến mãi, vừa là câu chuyện để kể.\n- **Cùng bán hàng cá nhân:** bài báo và chứng nhận là tài liệu cho nhân viên bán hàng.\n- **Cùng kênh trực tuyến:** sự kiện được phát trực tiếp, ý kiến khách được trả lời công khai.\n- **Nội bộ:** nhân viên phải biết chiến dịch trước khách hàng.\n\nPhòng PR và phòng quảng cáo cần chung **một lịch** và **một tài liệu thông điệp**. Khi có sự cố, PR phải có quyền dừng quảng cáo.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Coi PR là quảng cáo miễn phí.** PR tốn công, tốn người và không kiểm soát được bài báo.\n> **Coi công chúng của PR chỉ là khách hàng.** Nhân viên, báo chí, cộng đồng đều là công chúng.\n> **Nhầm chiến lược với hoạt động.** Họp báo là hoạt động, chưa phải chiến lược.\n> **Đếm số bài báo rồi kết luận thành công.** Phải đo sự thay đổi trong nhận thức và thái độ.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Có 500 lượt nhắc, gồm 150 tích cực, 300 trung lập, 50 tiêu cực. Chỉ số sắc thái ròng là bao nhiêu?\n2. Ngành có 2.400 lượt thảo luận, thương hiệu có 360 lượt. Thị phần thảo luận là bao nhiêu?\n3. Viết một thông báo đầu tiên dài không quá 50 chữ cho tiệm bánh có khách bị đau bụng.\n\n*Đáp án: (1) (150 − 50) chia 500 = 20%. (2) 360 chia 2.400 = 15%. (3) Câu mở. Thông báo cần nói đã biết tin, đã làm gì để bảo vệ khách và khi nào cập nhật, không đoán nguyên nhân.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Principles of Marketing (University of Minnesota), chương 11 về IMC](https://open.lib.umn.edu/principlesmarketing/?p=624).\n- [Launch! Advertising and Promotion in Real Time, chương 2: quảng cáo, PR và khuyến mãi](https://saylordotorg.github.io/text_launch-advertising-and-promotion-in-real-time/s05-a-user-s-manual-advertising-pr.html).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i04_fc",
      "moduleId": "imc_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Quan hệ công chúng (6 thẻ)",
      "summary": "Ghi nhớ bản chất, công chúng, bốn bước lập kế hoạch và nguyên tắc xử lý khủng hoảng.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "imc_fc04_1",
            "front": "PR là gì?",
            "back": "Hoạt động có kế hoạch để xây dựng và giữ sự hiểu biết, tin cậy giữa tổ chức và các nhóm có liên quan."
          },
          {
            "id": "imc_fc04_2",
            "front": "Vì sao tin báo chí thường đáng tin hơn quảng cáo?",
            "back": "Vì có bên thứ ba độc lập xác nhận, không phải lời của người bán."
          },
          {
            "id": "imc_fc04_3",
            "front": "Bốn bước lập kế hoạch PR?",
            "back": "Nghiên cứu, lập kế hoạch, truyền thông, đánh giá."
          },
          {
            "id": "imc_fc04_4",
            "front": "Việc đầu tiên khi khủng hoảng xảy ra?",
            "back": "Bảo vệ con người, ngừng bán hoặc cảnh báo nếu có nguy cơ."
          },
          {
            "id": "imc_fc04_5",
            "front": "Thị phần thảo luận tính thế nào?",
            "back": "Số lượt nhắc đến thương hiệu chia cho tổng số lượt nhắc của ngành."
          },
          {
            "id": "imc_fc04_6",
            "front": "Bài viết trả tiền để đăng báo là gì?",
            "back": "Là quảng cáo và phải được ghi rõ, dù trông giống tin tức."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i04_quiz",
      "moduleId": "imc_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Quan hệ công chúng (8 câu • 14 phút)",
      "summary": "Kiểm tra bản chất PR, công chúng, kế hoạch và xử lý khủng hoảng.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "imc_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Khác biệt chính giữa tin báo chí và quảng cáo là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tin báo chí luôn khen sản phẩm"
              },
              {
                "id": "b",
                "text": "Tin báo chí do nhà báo quyết định nội dung"
              },
              {
                "id": "c",
                "text": "Tin báo chí luôn đắt hơn"
              },
              {
                "id": "d",
                "text": "Quảng cáo không có người chịu trách nhiệm"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Doanh nghiệp không kiểm soát tin bài. Bù lại, người đọc tin hơn vì có bên thứ ba.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "imc_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Đâu là một chiến lược PR, không phải một hoạt động?",
            "options": [
              {
                "id": "a",
                "text": "Tổ chức họp báo ngày 10"
              },
              {
                "id": "b",
                "text": "Gửi thông cáo cho 20 tờ báo"
              },
              {
                "id": "c",
                "text": "In 500 bản tin nội bộ"
              },
              {
                "id": "d",
                "text": "Để người ngoài tự kiểm chứng độ an toàn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chiến lược nêu cách đi đến mục tiêu. Ba ý còn lại là việc cụ thể.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "imc_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Có 800 lượt nhắc, gồm 240 tích cực, 480 trung lập, 80 tiêu cực. Chỉ số sắc thái ròng là:",
            "options": [
              {
                "id": "a",
                "text": "20%"
              },
              {
                "id": "b",
                "text": "30%"
              },
              {
                "id": "c",
                "text": "40%"
              },
              {
                "id": "d",
                "text": "10%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "(240 − 80) chia 800 = 20%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "imc_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Trong tháng, ngành có 5.000 lượt thảo luận, thương hiệu có 900 lượt. Thị phần thảo luận là:",
            "options": [
              {
                "id": "a",
                "text": "9%"
              },
              {
                "id": "b",
                "text": "55%"
              },
              {
                "id": "c",
                "text": "18%"
              },
              {
                "id": "d",
                "text": "20%"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "900 chia 5.000 = 18%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "imc_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Công ty sắp đóng một chi nhánh. Nên thông báo cho nhóm nào trước?",
            "options": [
              {
                "id": "a",
                "text": "Độc giả báo chí"
              },
              {
                "id": "b",
                "text": "Nhân viên của chi nhánh"
              },
              {
                "id": "c",
                "text": "Khách hàng ở tỉnh khác"
              },
              {
                "id": "d",
                "text": "Người theo dõi trên mạng xã hội"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nhân viên bị ảnh hưởng nhiều nhất. Biết tin qua báo chí sẽ làm họ mất lòng tin.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "imc_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Khách đăng ảnh vật lạ trong sản phẩm. Cách làm nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Xóa bình luận để tin không lan"
              },
              {
                "id": "b",
                "text": "Im lặng đến khi có kết luận cuối cùng"
              },
              {
                "id": "c",
                "text": "Nói ngay rằng khách bảo quản sai"
              },
              {
                "id": "d",
                "text": "Ngừng bán lô liên quan, thông báo đã biết và hẹn giờ cập nhật"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Bảo vệ khách trước, lên tiếng sớm với điều đã biết, không đoán nguyên nhân.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "imc_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Doanh nghiệp trả tiền cho một bài khen sản phẩm trên báo điện tử. Điều bắt buộc là:",
            "options": [
              {
                "id": "a",
                "text": "Ghi rõ đó là nội dung quảng cáo"
              },
              {
                "id": "b",
                "text": "Chỉ cần nhà báo đồng ý"
              },
              {
                "id": "c",
                "text": "Đăng vào mục tin tức"
              },
              {
                "id": "d",
                "text": "Không để tên doanh nghiệp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nội dung được trả tiền phải cho người đọc nhận ra là quảng cáo.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "imc_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Trước chiến dịch có 45 trong 150 người tin thương hiệu. Sau chiến dịch có 63 trong 150 người. Mức tăng là:",
            "options": [
              {
                "id": "a",
                "text": "18 điểm phần trăm"
              },
              {
                "id": "b",
                "text": "42 điểm phần trăm"
              },
              {
                "id": "c",
                "text": "12 điểm phần trăm"
              },
              {
                "id": "d",
                "text": "40 điểm phần trăm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "45 chia 150 = 30%, 63 chia 150 = 42%. Tăng 12 điểm phần trăm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=96v8vjhL4Ok",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i05_art",
      "moduleId": "imc_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Giảm giá 20% thì phải bán thêm bao nhiêu?",
      "summary": "Hiểu bản chất, vai trò, đối tượng, hình thức xúc tiến bán hàng và tính điểm hòa vốn.",
      "contentText": "> Câu hỏi của bài: **sản phẩm lãi 40 nghìn đồng trên giá 100 nghìn đồng. Giảm giá 20% thì phải bán thêm bao nhiêu để không thiệt?**\n\nHọc xong bài này, bạn chọn được hình thức xúc tiến phù hợp và tính được sản lượng hòa vốn của nó *(CLO1, CLO2)*.\n\n## 1. Bản chất và vai trò\n\n**Xúc tiến bán hàng** (sales promotion, ở Việt Nam hay gọi là khuyến mãi hoặc khuyến mại) là cho thêm một lợi ích **trong thời gian có hạn** để khách, nhà phân phối hoặc nhân viên bán hàng hành động ngay.\n\nQuảng cáo cho **lý do** để mua. Xúc tiến bán hàng cho **động lực** để mua lúc này.\n\n**Làm tốt việc gì?**\n\n- Kéo khách mới dùng thử.\n- Bán hàng tồn, hàng theo mùa.\n- Làm khách mua nhiều hơn mỗi lần.\n- Đáp lại hành động của đối thủ.\n- Giúp cửa hàng nhận thêm hàng, trưng bày đẹp hơn.\n\n**Không làm được việc gì?** Không tạo lòng trung thành lâu dài nếu chỉ giảm giá, không cứu được sản phẩm khách không cần.\n\n## 2. Đối tượng và hình thức\n\n| Đối tượng | Hình thức | Mục đích chính |\n| :--- | :--- | :--- |\n| Người tiêu dùng | Hàng mẫu, dùng thử | Khách mới thử |\n| Người tiêu dùng | Giảm giá, phiếu giảm giá, mua hai tặng một | Tăng lượng bán nhanh |\n| Người tiêu dùng | Quà tặng kèm, trò chơi, rút thăm | Tạo chú ý, giữ giá niêm yết |\n| Người tiêu dùng | Tích điểm, khách hàng thân thiết | Mua lại |\n| Nhà phân phối, cửa hàng | Chiết khấu theo lượng, hỗ trợ trưng bày, hội thi | Nhập hàng và đẩy hàng |\n| Nhân viên bán hàng | Thưởng, thi đua, đào tạo | Nỗ lực bán |\n\nHướng vào người tiêu dùng gọi là chiến lược **kéo**: khách đòi mua nên cửa hàng phải nhập. Hướng vào cửa hàng gọi là chiến lược **đẩy**: cửa hàng có lợi nên chủ động giới thiệu. Phần lớn doanh nghiệp dùng cả hai.\n\n> [!EXAMPLE] Ví dụ 1: Cùng ngân sách, khác mục tiêu\n> **Sữa chua mới, chưa ai biết vị:** phát mẫu thử tại siêu thị. Giảm giá ít tác dụng vì khách chưa biết có ngon không.\n> **Dầu gội quen thuộc, tồn kho nhiều:** mua hai tặng một để khách mua trước cho nhiều tháng.\n> **Mỹ phẩm cao cấp:** tặng túi hoặc bản dùng thử của món khác. Giảm giá sâu dễ làm hỏng hình ảnh.\n> **Quán ăn trưa:** thẻ tích 9 phần tặng 1 phần, vì mục tiêu là khách quay lại.\n\n## 3. Tính sản lượng hòa vốn của khuyến mãi\n\n**Lãi góp** của một sản phẩm là giá bán trừ chi phí biến đổi. Giảm giá ăn thẳng vào lãi góp.\n\n$$\\text{Tỷ lệ phải bán thêm} = \\frac{\\text{Mức giảm giá}}{\\text{Lãi góp cũ} - \\text{Mức giảm giá}}$$\n\n> [!EXAMPLE] Ví dụ 2: Giảm giá 20%\n> **Giá** 100 nghìn đồng, chi phí biến đổi 60 nghìn đồng. Lãi góp cũ là 40 nghìn đồng.\n> **Giảm 20%** tức 20 nghìn đồng. Lãi góp mới là 20 nghìn đồng.\n> **Phải bán thêm:** 20 chia (40 − 20) = 100%.\n> **Mỗi tuần đang bán 1.000 sản phẩm** lãi góp 40 triệu đồng. Khi giảm giá, phải bán 2.000 sản phẩm mới có lại 40 triệu đồng.\n> **Nếu chỉ giảm 10%:** 10 chia (40 − 10) = 33,3%, tức khoảng 1.334 sản phẩm.\n\nĐó là câu trả lời cho câu hỏi đầu bài: phải bán **gấp đôi**, dù giá chỉ giảm một phần năm. Lãi góp càng mỏng thì giảm giá càng nguy hiểm.\n\n## 4. Mặt trái của xúc tiến bán hàng\n\n- **Khách chờ khuyến mãi** rồi mới mua.\n- **Mua dồn:** khách mua trước, tháng sau bán ít đi.\n- **Giảm giá trị cảm nhận:** hàng giảm giá mãi thì giá gốc trông như giá ảo.\n- **Cuộc đua giảm giá** khiến cả ngành mất lãi.",
      "config": {},
      "estimatedMinutes": 27,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=nMH9ltarZuA",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i05_art2",
      "moduleId": "imc_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Khuyến mãi bán chạy mà vẫn lỗ",
      "summary": "Tính lợi nhuận tăng thêm, nắm quy định về khuyến mại và tích hợp vào IMC.",
      "contentText": "> Câu hỏi của bài: **chương trình giảm giá bán được gấp hơn hai lần ngày thường. Vì sao công ty vẫn lỗ?**\n\nHọc xong bài này, bạn đánh giá được một chương trình bằng lợi nhuận tăng thêm và biết điều cần kiểm tra về pháp lý *(CLO1, CLO2, CLO6)*.\n\n## 1. Quy trình của một chương trình xúc tiến\n\n1. **Mục tiêu:** dùng thử, mua nhiều hơn, mua lại hay giải phóng tồn kho?\n2. **Đối tượng:** khách mới hay khách cũ, cửa hàng hay nhân viên?\n3. **Hình thức và mức lợi ích:** đủ hấp dẫn nhưng không vượt điểm hòa vốn.\n4. **Điều kiện và thời gian:** rõ, ngắn, dễ hiểu.\n5. **Pháp lý:** thông báo hoặc đăng ký nếu thuộc trường hợp phải làm.\n6. **Truyền thông và chuẩn bị hàng:** nhân viên và kho phải biết trước.\n7. **Thử nhỏ, triển khai, đánh giá.**\n\n## 2. Đánh giá bằng lợi nhuận tăng thêm\n\nSố bán được trong khuyến mãi gồm ba phần: phần **vốn dĩ vẫn bán**, phần **mua dồn** từ tương lai và phần **thật sự tăng thêm**. Chỉ phần thứ ba tạo giá trị.\n\n> [!EXAMPLE] Ví dụ 1: Bán 9.000 sản phẩm mà vẫn lỗ\n> **Bình thường:** 4 tuần bán 4.000 sản phẩm, lãi góp 40 nghìn đồng mỗi sản phẩm, tổng 160 triệu đồng.\n> **Trong 4 tuần giảm 20%:** bán 9.000 sản phẩm, lãi góp 20 nghìn đồng, tổng 180 triệu đồng.\n> **Hai tuần sau đó:** khách đã trữ hàng, bán hụt 600 sản phẩm so với bình thường, mất 600 × 40 nghìn = 24 triệu đồng.\n> **Chi phí truyền thông:** 10 triệu đồng.\n> **Lợi nhuận tăng thêm:** 180 − 160 − 24 − 10 = −14 triệu đồng.\n> **Kết luận:** doanh thu đẹp, lợi nhuận giảm.\n\n> [!EXAMPLE] Ví dụ 2: Đổi giảm giá thành quà tặng\n> **Chương trình:** mua 2 sản phẩm giá gốc, tặng quà có chi phí 15 nghìn đồng.\n> **Lãi góp mỗi hóa đơn:** 2 × 40 − 15 = 65 nghìn đồng.\n> **Trong 4 tuần** có 3.000 hóa đơn, tức 6.000 sản phẩm: 3.000 × 65 nghìn = 195 triệu đồng.\n> **Sau đó hụt** 200 sản phẩm: mất 8 triệu đồng. Truyền thông 10 triệu đồng.\n> **Lợi nhuận tăng thêm:** 195 − 160 − 8 − 10 = 17 triệu đồng.\n> **Bán ít hơn 3.000 sản phẩm** so với giảm giá nhưng tốt hơn 31 triệu đồng, và giá niêm yết không bị đụng đến.\n\nĐó là câu trả lời cho câu hỏi đầu bài. Hãy hỏi \"**tăng thêm bao nhiêu lợi nhuận**\", đừng hỏi \"bán được bao nhiêu\".\n\n## 3. Quy định cần kiểm tra trước khi chạy\n\n- Thông tin phải **đúng**: giá gốc thật, thời gian, số lượng quà, điều kiện tham gia.\n- Không khuyến mãi các hàng hóa bị pháp luật cấm.\n- Chương trình có yếu tố **may rủi** như rút thăm phải đăng ký trước.\n- Giữ hồ sơ trao thưởng và công khai người trúng theo quy định, có bảo vệ dữ liệu cá nhân.\n\n> [!TIP] Góc nhìn Việt Nam\n> Nghị định 239/2026/NĐ-CP có hiệu lực từ ngày 26/6/2026, sửa quy định về khuyến mại. Nghị định **bỏ giới hạn 120 ngày giảm giá mỗi năm** và giao Bộ Công Thương quy định mức giảm tối đa, thay vì ghi trong nghị định. Chương trình may rủi vẫn phải đăng ký, việc mở thưởng phải có khách hàng chứng kiến, trực tiếp hoặc trực tuyến. Mức giảm tối đa từng được áp dụng là 50%. Các nguồn chưa thống nhất về việc mức này còn áp dụng ra sao, nên **hãy kiểm tra thông tư hiện hành của Bộ Công Thương trước khi chạy**.\n> Nguồn: [PwC Việt Nam, tháng 7/2026](https://www.pwc.com/vn/vn/publications/news-brief/260716-decree-239-promotion-schemes.html) và [KPMG Việt Nam, tháng 7/2026](https://kpmg.com/vn/vi/insights/2026/07/decree-239-on-sales-promotion.html)\n\n## 4. Tích hợp xúc tiến bán hàng vào IMC\n\n- **Khuyến mãi phải nói cùng ý với thương hiệu.** Hãng giày chạy bộ tặng suất tham gia giải chạy sẽ hợp hơn tặng chảo.\n- **Với quảng cáo:** quảng cáo xây giá trị trước, khuyến mãi mở cửa sau.\n- **Với PR:** chương trình có ích cho cộng đồng dễ thành tin.\n- **Với bán hàng cá nhân:** nhân viên phải thuộc điều kiện, không hứa thêm.\n- **Với marketing trực tiếp:** gửi ưu đãi khác nhau cho khách mới và khách cũ, dùng mã riêng để đo.\n- **Với kênh trực tuyến:** phiếu điện tử giúp biết ai dùng, dùng khi nào.\n\nHãy đặt một **trần**: mỗi năm tối đa bao nhiêu tuần giảm giá, giảm sâu nhất bao nhiêu. Trần này bảo vệ giá trị thương hiệu, dù pháp luật cho phép nhiều hơn.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Lấy số bán trong khuyến mãi làm kết quả.** Phải trừ phần vốn dĩ vẫn bán và phần mua dồn.\n> **Nhầm kéo với đẩy.** Kéo hướng vào người tiêu dùng, đẩy hướng vào nhà phân phối.\n> **Quên chi phí quà, truyền thông và nhân công.**\n> **Nghĩ giảm 20% thì chỉ cần bán thêm 20%.** Con số đúng phụ thuộc vào lãi góp.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Giá 200 nghìn đồng, chi phí biến đổi 120 nghìn đồng, giảm giá 15%. Phải bán thêm bao nhiêu phần trăm?\n2. Bình thường lãi góp 90 triệu đồng. Khi khuyến mãi là 130 triệu đồng, sau đó hụt 15 triệu đồng, chi phí 12 triệu đồng. Lợi nhuận tăng thêm là bao nhiêu?\n3. Hãng muốn cửa hàng trưng bày sản phẩm ở vị trí đẹp. Nên dùng kéo hay đẩy?\n\n*Đáp án: (1) Lãi góp 80, giảm 30, 30 chia 50 = 60%. (2) 130 − 90 − 15 − 12 = 13 triệu đồng. (3) Đẩy, ví dụ hỗ trợ trưng bày hoặc chiết khấu.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Principles of Marketing (University of Minnesota), chương 11 về IMC](https://open.lib.umn.edu/principlesmarketing/?p=624).\n- [Launch! Advertising and Promotion in Real Time, chương 9: chọn công cụ truyền thông](https://saylordotorg.github.io/text_launch-advertising-and-promotion-in-real-time/s12-choose-your-communication-weap.html).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i05_fc",
      "moduleId": "imc_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Xúc tiến bán hàng (6 thẻ)",
      "summary": "Ghi nhớ bản chất, kéo và đẩy, điểm hòa vốn và lợi nhuận tăng thêm.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "imc_fc05_1",
            "front": "Xúc tiến bán hàng khác quảng cáo ở điểm nào?",
            "back": "Quảng cáo cho lý do để mua. Xúc tiến bán hàng cho động lực để mua ngay trong thời gian có hạn."
          },
          {
            "id": "imc_fc05_2",
            "front": "Chiến lược kéo là gì?",
            "back": "Hướng lợi ích vào người tiêu dùng, để họ đòi mua và cửa hàng phải nhập hàng."
          },
          {
            "id": "imc_fc05_3",
            "front": "Chiến lược đẩy là gì?",
            "back": "Hướng lợi ích vào nhà phân phối hoặc cửa hàng, để họ chủ động giới thiệu hàng."
          },
          {
            "id": "imc_fc05_4",
            "front": "Tỷ lệ phải bán thêm khi giảm giá tính thế nào?",
            "back": "Mức giảm giá chia cho (lãi góp cũ trừ mức giảm giá)."
          },
          {
            "id": "imc_fc05_5",
            "front": "Mua dồn là gì?",
            "back": "Khách mua trước để trữ lúc khuyến mãi, nên thời gian sau mua ít đi."
          },
          {
            "id": "imc_fc05_6",
            "front": "Lợi nhuận tăng thêm của khuyến mãi gồm gì?",
            "back": "Lãi góp khi khuyến mãi, trừ lãi góp bình thường, trừ phần hụt sau đó và trừ chi phí chương trình."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i05_quiz",
      "moduleId": "imc_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Xúc tiến bán hàng (8 câu • 14 phút)",
      "summary": "Kiểm tra bản chất, đối tượng, điểm hòa vốn, hiệu quả và quy định khuyến mại.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "imc_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Hãng tăng chiết khấu cho cửa hàng để họ nhập nhiều hàng hơn. Đây là chiến lược:",
            "options": [
              {
                "id": "a",
                "text": "kéo"
              },
              {
                "id": "b",
                "text": "đẩy"
              },
              {
                "id": "c",
                "text": "định vị"
              },
              {
                "id": "d",
                "text": "hớt váng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Lợi ích hướng vào trung gian để họ đẩy hàng đến người tiêu dùng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "imc_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Giá 50 nghìn đồng, chi phí biến đổi 30 nghìn đồng, giảm giá 5 nghìn đồng. Phải bán thêm bao nhiêu phần trăm để giữ lãi góp?",
            "options": [
              {
                "id": "a",
                "text": "10%"
              },
              {
                "id": "b",
                "text": "25%"
              },
              {
                "id": "c",
                "text": "20%"
              },
              {
                "id": "d",
                "text": "33,3%"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Lãi góp cũ 20, mới 15. 5 chia 15 = 33,3%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "imc_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Lãi góp bình thường 200 triệu đồng, khi khuyến mãi 260 triệu đồng, hụt sau đó 30 triệu đồng, chi phí 25 triệu đồng. Lợi nhuận tăng thêm là:",
            "options": [
              {
                "id": "a",
                "text": "5 triệu đồng"
              },
              {
                "id": "b",
                "text": "60 triệu đồng"
              },
              {
                "id": "c",
                "text": "35 triệu đồng"
              },
              {
                "id": "d",
                "text": "30 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "260 − 200 − 30 − 25 = 5 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "imc_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Sản phẩm có vị hoàn toàn mới và khách chưa từng thử. Hình thức nào hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Tích điểm dài hạn"
              },
              {
                "id": "b",
                "text": "Chiết khấu cho nhà phân phối"
              },
              {
                "id": "c",
                "text": "Phát mẫu dùng thử"
              },
              {
                "id": "d",
                "text": "Thưởng cho nhân viên lâu năm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Rào cản là khách chưa biết có hợp không. Mẫu thử giải quyết đúng rào cản đó.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "imc_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao tháng sau khuyến mãi thường bán ít hơn bình thường?",
            "options": [
              {
                "id": "a",
                "text": "Vì quảng cáo hết hạn"
              },
              {
                "id": "b",
                "text": "Vì đối thủ luôn giảm giá sau đó"
              },
              {
                "id": "c",
                "text": "Vì chất lượng giảm"
              },
              {
                "id": "d",
                "text": "Vì khách đã mua trữ lúc có khuyến mãi"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đó là hiện tượng mua dồn, cần được trừ ra khi đánh giá.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "imc_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Theo Nghị định 239/2026/NĐ-CP, thay đổi nào là đúng?",
            "options": [
              {
                "id": "a",
                "text": "Bỏ giới hạn tổng số ngày giảm giá mỗi năm trong nghị định"
              },
              {
                "id": "b",
                "text": "Cấm mọi chương trình rút thăm"
              },
              {
                "id": "c",
                "text": "Bắt buộc giảm giá tối thiểu 10%"
              },
              {
                "id": "d",
                "text": "Bỏ yêu cầu đăng ký với chương trình may rủi"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nghị định bỏ mức 120 ngày mỗi năm. Chương trình may rủi vẫn phải đăng ký.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "imc_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Cửa hàng nâng giá gốc rồi ghi \"giảm 50%\", nhưng giá bán bằng giá tuần trước. Đây là:",
            "options": [
              {
                "id": "a",
                "text": "Kỹ thuật bán hàng bình thường"
              },
              {
                "id": "b",
                "text": "Hành vi gian dối với khách hàng"
              },
              {
                "id": "c",
                "text": "Cách tăng giá trị cảm nhận hợp pháp"
              },
              {
                "id": "d",
                "text": "Chiến lược đẩy"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giá gốc không thật khiến khách tin sai về lợi ích. Việc này vi phạm đạo đức và pháp luật.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "imc_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Đối thủ liên tục giảm giá sâu. Lãi góp của bạn rất mỏng. Phản ứng nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Giảm sâu hơn đối thủ"
              },
              {
                "id": "b",
                "text": "Ngừng mọi hoạt động truyền thông"
              },
              {
                "id": "c",
                "text": "Tặng dịch vụ hoặc quà có chi phí thấp mà khách thấy đáng giá"
              },
              {
                "id": "d",
                "text": "Tăng giá và không giải thích"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lãi góp mỏng thì giảm giá rất dễ lỗ. Lợi ích thêm giúp giữ giá niêm yết.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=YUt8Y957POs",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i06_art",
      "moduleId": "imc_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Bán hàng là hỏi đúng, không phải nói nhiều",
      "summary": "Hiểu bản chất, quy trình bảy bước và kỹ năng cơ bản của bán hàng cá nhân.",
      "contentText": "> Câu hỏi của bài: **nhân viên thuộc lòng 20 tính năng của sản phẩm. Vì sao khách vẫn nói \"để anh suy nghĩ thêm\"?**\n\nHọc xong bài này, bạn đi được qua bảy bước bán hàng, đặt được câu hỏi tốt và đọc được phễu bán hàng *(CLO1, CLO2, CLO6)*.\n\n## 1. Bản chất của bán hàng cá nhân\n\n**Bán hàng cá nhân** là trao đổi trực tiếp giữa người bán và người mua, gặp mặt hoặc qua điện thoại, video, để hiểu nhu cầu và giúp khách ra quyết định.\n\n| Điểm mạnh | Điểm yếu |\n| :--- | :--- |\n| Hiểu và đáp ứng từng khách | Chi phí cho mỗi lần tiếp xúc cao |\n| Trả lời câu hỏi, xử lý băn khoăn ngay | Khó mở rộng nhanh |\n| Xây dựng quan hệ lâu dài | Chất lượng phụ thuộc từng người |\n| Mang về thông tin thị trường | Dễ hứa quá điều công ty làm được |\n\nNên dùng khi sản phẩm **đắt, phức tạp, cần tùy chỉnh** hoặc khi khách là doanh nghiệp. Bán gói mì thì không cần người tư vấn, bán máy đóng gói mì thì cần.\n\n## 2. Quy trình bảy bước\n\n1. **Tìm khách tiềm năng:** ai có nhu cầu, có tiền và có quyền quyết định?\n2. **Chuẩn bị:** tìm hiểu khách, đặt mục tiêu cho cuộc gặp.\n3. **Tiếp cận:** đúng giờ, giới thiệu ngắn, nêu lý do gặp.\n4. **Tìm hiểu nhu cầu và trình bày:** hỏi trước, nói sau. Nói lợi ích gắn với điều khách vừa kể.\n5. **Xử lý băn khoăn:** lắng nghe, hỏi rõ, trả lời bằng bằng chứng.\n6. **Kết thúc:** đề nghị bước tiếp theo rõ ràng.\n7. **Theo dõi:** giao đúng hẹn, hỏi thăm, xin ý kiến, xin giới thiệu.\n\n## 3. Kỹ năng cơ bản\n\n**Đặt câu hỏi** theo bốn nhóm:\n\n- **Tình hình:** \"Hiện mỗi ngày cửa hàng xử lý bao nhiêu đơn?\"\n- **Khó khăn:** \"Khâu nào hay bị nhầm nhất?\"\n- **Hệ quả:** \"Mỗi đơn nhầm làm anh tốn bao nhiêu thời gian?\"\n- **Giá trị:** \"Nếu giảm được một nửa số đơn nhầm thì điều gì thay đổi?\"\n\n**Lắng nghe:** để khách nói nhiều hơn mình, nhắc lại ý của khách để xác nhận. **Trình bày** theo cặp đặc điểm và lợi ích: \"Máy có pin 12 giờ, **nên** anh không phải dừng giao hàng để sạc.\" **Ngôn ngữ cơ thể** cởi mở, trang phục phù hợp, không ngắt lời.\n\n> [!EXAMPLE] Ví dụ 1: Xử lý câu \"đắt quá\"\n> **Khách:** \"Phần mềm này 12 triệu đồng một năm, đắt quá.\"\n> **Không nên:** giảm giá ngay hoặc cãi rằng không đắt.\n> **Nên hỏi:** \"Anh đang so với lựa chọn nào ạ?\" Khách trả lời: \"Với việc tự ghi sổ.\"\n> **Tính cùng khách:** mỗi tháng 40 đơn nhầm, mỗi đơn tốn 50 nghìn đồng, tức 2 triệu đồng một tháng, 24 triệu đồng một năm.\n> **Kết nối:** \"Nếu giảm được một nửa số đơn nhầm, anh tiết kiệm 12 triệu đồng, vừa bằng tiền phần mềm. Phần thời gian đỡ được là phần lời.\"\n> **Trung thực:** nếu khách chỉ có 5 đơn nhầm mỗi tháng, hãy nói rằng họ chưa cần.\n\nĐó là câu trả lời cho câu hỏi đầu bài: khách chưa thấy tính năng nào **liên quan đến vấn đề của mình**, vì nhân viên chưa hỏi.\n\n> [!EXAMPLE] Ví dụ 2: Đọc phễu bán hàng\n> **Một tháng:** 120 khách tiềm năng, liên hệ được 60, gặp 30, gửi báo giá 15, chốt 6 đơn.\n> **Tỷ lệ chốt chung:** 6 chia 120 = 5%.\n> **Muốn có 10 đơn** với cùng tỷ lệ: cần 10 chia 5% = 200 khách tiềm năng.\n> **Chi phí mỗi cuộc gặp:** nhân viên tốn 18 triệu đồng một tháng cho 30 cuộc gặp, tức 600.000 đồng mỗi cuộc.\n> **Bước nên xem kỹ** là từ báo giá đến chốt, chỉ 40%. Hãy hỏi 9 khách không mua để biết lý do trước khi tuyển thêm người.\n\n## 4. Tích hợp bán hàng cá nhân vào IMC\n\n- Quảng cáo và PR **mở đường**, khách đã biết tên thì dễ tiếp chuyện.\n- Marketing trực tiếp **lọc khách**, nhân viên chỉ gặp người đã quan tâm.\n- Xúc tiến bán hàng cho nhân viên một **lý do** để đề nghị mua hôm nay.\n- Nhân viên phải nói **cùng lời hứa** với quảng cáo, và chuyển câu hỏi của khách về cho nhóm nội dung.\n\n> [!TIP] Góc nhìn Việt Nam\n> Bán hàng đa cấp là một hình thức bán trực tiếp được quản lý riêng. Theo Bộ Công Thương, năm 2025 có **652.184 người tham gia**, doanh thu ngành khoảng **15.096 tỷ đồng**. Hoa hồng trung bình khoảng 11,42 triệu đồng cho mỗi người **trong cả năm**, tức chưa đến 1 triệu đồng mỗi tháng. Đến cuối tháng 4/2026 còn 15 doanh nghiệp được phép hoạt động. Trước khi tham gia, hãy tra danh sách của Bộ Công Thương và cảnh giác với lời hứa giàu nhanh.\n> Nguồn: [Bộ Công Thương, ngày 07/5/2026](https://moit.gov.vn/tin-tuc/quan-ly-chat-che-hoat-dong-ban-hang-da-cap-nam-2025-tiep-tuc-on-dinh.html)",
      "config": {},
      "estimatedMinutes": 27,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=VJC0YCH2XQE",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i06_art2",
      "moduleId": "imc_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Marketing trực tiếp không phải là thư rác",
      "summary": "Hiểu bản chất, công cụ, tính điểm hòa vốn và tôn trọng quyền của người nhận.",
      "contentText": "> Câu hỏi của bài: **gửi catalogue cho cả 10.000 khách hay chỉ 3.000 khách?**\n\nHọc xong bài này, bạn chọn được công cụ marketing trực tiếp, chọn đúng người nhận và tuân thủ quy định chống tin rác *(CLO1, CLO2, CLO6)*.\n\n## 1. Bản chất\n\n**Marketing trực tiếp** là liên hệ thẳng với từng khách để nhận **phản hồi đo được**: gọi lại, đặt hàng, đăng ký, bấm liên kết.\n\nBốn đặc điểm giúp nhận ra nó:\n\n1. Có **danh sách** người nhận, thường kèm dữ liệu về họ.\n2. Có **lời đề nghị** rõ ràng.\n3. Có **cách phản hồi** ngay: số điện thoại, mã QR, đường dẫn.\n4. **Đo được** ai phản hồi, từ kênh nào.\n\nMarketing trực tiếp khác bán hàng cá nhân ở chỗ không cần nhân viên trò chuyện với từng người ngay từ đầu. Nó khác quảng cáo đại chúng ở chỗ biết mình đang nói với ai.\n\n## 2. Các công cụ\n\n| Công cụ | Ưu điểm | Lưu ý |\n| :--- | :--- | :--- |\n| Thư, catalogue in | Cầm được, giữ lâu | Tốn in và gửi |\n| Email | Rẻ, cá nhân hóa, dễ thử nghiệm | Dễ vào hộp thư rác |\n| Tin nhắn SMS, tin qua ứng dụng | Được đọc nhanh | Ngắn, dễ gây phiền |\n| Gọi điện | Trao đổi hai chiều | Đắt, dễ bị từ chối |\n| Quảng cáo phản hồi trực tiếp | Đến người mới | Phải có trang nhận phản hồi tốt |\n| Quầy tự phục vụ, bán qua truyền hình | Xem rồi mua ngay | Cần vị trí hoặc khung giờ hợp |\n\n## 3. Chọn ai để gửi?\n\nDữ liệu khách hàng là tài sản chính. Cách chọn đơn giản nhất là **RFM**:\n\n- **R (recency):** mua gần đây đến mức nào?\n- **F (frequency):** mua bao nhiêu lần?\n- **M (monetary):** đã chi bao nhiêu tiền?\n\nKhách vừa mua, mua nhiều lần và chi nhiều thường phản hồi tốt hơn.\n\n> [!EXAMPLE] Ví dụ 1: Chấm điểm RFM\n> **Mỗi tiêu chí** cho từ 1 đến 5 điểm.\n> **Khách Lan:** mua cách đây 10 ngày (5), 8 lần (5), tổng 6 triệu đồng (4). Tổng 14 điểm.\n> **Khách Minh:** mua cách đây 400 ngày (1), 1 lần (1), tổng 9 triệu đồng (5). Tổng 7 điểm.\n> **Khách Hoa:** mua cách đây 30 ngày (4), 2 lần (2), tổng 1 triệu đồng (2). Tổng 8 điểm.\n> **Hành động:** mời Lan xem hàng mới trước, hỏi Minh vì sao lâu chưa quay lại, tặng Hoa ưu đãi cho lần mua thứ ba.\n> **Bài học:** chỉ nhìn số tiền thì Minh đứng đầu, nhưng gửi catalogue cho Minh ít có kết quả nhất.\n\n> [!EXAMPLE] Ví dụ 2: Gửi 10.000 hay 3.000 bản?\n> **Mỗi catalogue** tốn 8.000 đồng cả in lẫn gửi. Mỗi đơn hàng lãi góp 160.000 đồng.\n> **Tỷ lệ phản hồi hòa vốn:** 8.000 chia 160.000 = 5%.\n> **Gửi cả 10.000 khách:** phản hồi 3%, có 300 đơn. Lãi góp 48 triệu, chi phí 80 triệu, kết quả **lỗ 32 triệu đồng**.\n> **Gửi 3.000 khách có điểm RFM cao nhất:** phản hồi 9%, có 270 đơn. Lãi góp 43,2 triệu, chi phí 24 triệu, kết quả **lãi 19,2 triệu đồng**.\n> **Gửi thêm 7.000 bản** chỉ có thêm 30 đơn.\n\nĐó là câu trả lời cho câu hỏi đầu bài: chỉ gửi cho nhóm có tỷ lệ phản hồi **cao hơn điểm hòa vốn**.\n\n## 4. Tôn trọng người nhận\n\n> [!TIP] Góc nhìn Việt Nam\n> Nghị định 91/2020/NĐ-CP về chống tin nhắn, thư điện tử và cuộc gọi rác yêu cầu người nhận **đồng ý trước**, cấm gửi cho số trong danh sách không nhận quảng cáo, và phải có cách từ chối. Tin nhắn quảng cáo chỉ gửi từ 7 giờ đến 22 giờ, tối đa 3 tin mỗi số trong 24 giờ. Cuộc gọi quảng cáo chỉ từ 8 giờ đến 17 giờ, tối đa 1 cuộc trong 24 giờ. Email quảng cáo tối đa 3 thư trong 24 giờ. Đến tháng 9/2026, nghị định thay thế mới ở dạng dự thảo, nên hãy **kiểm tra văn bản mới nhất** trước khi gửi. Luật Bảo vệ dữ liệu cá nhân (91/2025/QH15) cũng đã có hiệu lực từ ngày 01/01/2026.\n> Nguồn: [Tóm tắt Nghị định 91/2020](https://evoicebrand.com/nghi-dinh-91/) và [VnExpress, về dự thảo thay thế](https://vnexpress.net/bo-cong-an-de-xuat-nhieu-co-che-moi-chong-tin-nhan-cuoc-goi-rac-5120449.html)\n\nĐừng mua danh bạ. Người trong danh bạ chưa đồng ý, tỷ lệ phản hồi thấp, và doanh nghiệp vừa mất uy tín vừa có thể bị phạt.",
      "config": {},
      "estimatedMinutes": 27,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=86W6QLowoF8",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i06_art3",
      "moduleId": "imc_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Quy trình marketing trực tiếp hiện đại",
      "summary": "Đi qua tám bước từ dữ liệu đến học hỏi, đọc thử nghiệm A/B và giá trị vòng đời khách hàng.",
      "contentText": "> Câu hỏi của bài: **email B có nhiều lượt bấm hơn email A. Đã đủ để kết luận B bán hàng tốt hơn chưa?**\n\nHọc xong bài này, bạn lập được một chương trình marketing trực tiếp có thử nghiệm và biết nên chi bao nhiêu để có một khách *(CLO1, CLO2, CLO6)*.\n\n## 1. Tám bước\n\n1. **Mục tiêu đo được:** ví dụ 200 khách cũ mua lại trong 30 ngày.\n2. **Dữ liệu:** thu thập với sự đồng ý, làm sạch, bỏ số trùng.\n3. **Chọn nhóm:** theo RFM, theo hành vi, theo sản phẩm đã mua.\n4. **Lời đề nghị:** khách được gì, trong bao lâu, vì sao đáng tin.\n5. **Nội dung và kênh:** một ý, một lời kêu gọi hành động.\n6. **Thử nghiệm:** chạy nhỏ, so sánh, rồi mới mở rộng.\n7. **Triển khai và phục vụ:** kho, tổng đài, trang nhận đơn phải sẵn sàng.\n8. **Đo, học và cập nhật dữ liệu** cho lần sau.\n\nMarketing trực tiếp **hiện đại** khác ngày trước ở ba điểm. Tin được gửi **theo hành vi**, ví dụ khách bỏ quên giỏ hàng. Nhiều kênh nối với nhau, ví dụ email rồi đến tin nhắn. Và khách **tự chọn** được nhận gì, qua kênh nào.\n\n## 2. Các tỷ lệ cần đọc\n\n| Tỷ lệ | Cách tính | Cho biết |\n| :--- | :--- | :--- |\n| Tỷ lệ mở | Số người mở chia số thư đến | Tiêu đề và người gửi, nhưng ngày càng kém chính xác |\n| Tỷ lệ bấm | Số người bấm chia số thư đến | Nội dung và lời đề nghị |\n| Tỷ lệ chuyển đổi | Số đơn chia số người bấm | Trang nhận và sản phẩm |\n| Tỷ lệ hủy đăng ký | Số người hủy chia số thư đến | Mức độ gây phiền |\n\nTỷ lệ mở kém chính xác vì một số ứng dụng thư tự tải hình ảnh trước khi người nhận đọc.\n\n> [!EXAMPLE] Ví dụ 1: Đọc một thử nghiệm A/B\n> **Chia ngẫu nhiên** 4.000 khách thành hai nhóm bằng nhau, mỗi nhóm 2.000 người, gửi cùng giờ. Chỉ khác tiêu đề.\n> **Email A:** 60 lượt bấm, tức 3,0%. Có 12 đơn.\n> **Email B:** 90 lượt bấm, tức 4,5%. Có 13 đơn.\n> **Về lượt bấm:** chênh 30 lượt trên cỡ mẫu này khó là ngẫu nhiên, B kéo người bấm tốt hơn.\n> **Về đơn hàng:** 12 so với 13 là quá gần. Chưa thể nói B bán tốt hơn.\n> **Tỷ lệ chuyển đổi:** A là 12 chia 60 = 20%, B là 13 chia 90 = 14,4%. Có thể tiêu đề B gây tò mò nhưng kéo cả người không định mua.\n\nĐó là câu trả lời cho câu hỏi đầu bài: **chưa đủ**. Hãy thử thêm với mẫu lớn hơn và so sánh bằng đơn hàng, vì mục tiêu là đơn hàng.\n\n**Ba quy tắc khi thử nghiệm:** chỉ đổi một yếu tố, chia nhóm ngẫu nhiên, và định trước khi nào dừng. Dừng ngay lúc thấy mình thắng là tự lừa mình.\n\n## 3. Giá trị vòng đời khách hàng\n\n**Giá trị vòng đời khách hàng** (CLV) là tổng lãi góp một khách mang lại trong suốt thời gian còn mua hàng. Nó cho biết ta có thể chi bao nhiêu để có một khách mới.\n\n> [!EXAMPLE] Ví dụ 2: Được chi bao nhiêu cho một khách mới?\n> **Mỗi khách** mua 3 đơn mỗi năm, mỗi đơn 400.000 đồng, lãi góp 40%.\n> **Lãi góp mỗi năm:** 3 × 400.000 × 40% = 480.000 đồng.\n> **Khách ở lại trung bình** 2,5 năm. CLV = 480.000 × 2,5 = 1.200.000 đồng.\n> **Doanh nghiệp đặt quy tắc riêng:** chi phí có khách mới không vượt một phần ba CLV, tức 400.000 đồng.\n> **Nếu chỉ nhìn đơn đầu tiên,** lãi góp là 160.000 đồng, và doanh nghiệp sẽ từ chối một kênh tốn 300.000 đồng mỗi khách, dù kênh đó có lời.\n> **Thận trọng:** 2,5 năm là ước tính. Doanh nghiệp mới mở nên dùng con số thấp hơn và giữ đủ tiền mặt.\n\n## 4. Tích hợp marketing trực tiếp vào IMC\n\n- **Thu dữ liệu từ mọi công cụ:** quảng cáo, sự kiện, cửa hàng đều mời đăng ký.\n- **Trả lại dữ liệu:** nhóm sáng tạo biết ý nào được phản hồi, nhân viên biết khách nào đang quan tâm.\n- **Không trùng lặp:** khách vừa mua hôm qua không nên nhận tin giảm giá món đó hôm nay.\n- **Cùng giọng điệu:** tin nhắn, email và nhân viên cửa hàng nói cùng một kiểu.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm bán hàng cá nhân với marketing trực tiếp.** Một bên là người với người, một bên là liên hệ theo danh sách và đo phản hồi.\n> **Coi \"được đọc nhiều\" là \"có lời\".** Hãy so với tỷ lệ phản hồi hòa vốn.\n> **Đổi nhiều thứ trong một thử nghiệm.** Khi đó không biết điều gì tạo ra khác biệt.\n> **Có số điện thoại nghĩa là được phép gửi quảng cáo.** Phải có sự đồng ý cho đúng mục đích đó.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Mỗi thư tốn 6.000 đồng, mỗi đơn lãi góp 150.000 đồng. Tỷ lệ phản hồi hòa vốn là bao nhiêu?\n2. Có 80 khách tiềm năng, tỷ lệ chốt 15%. Bao nhiêu đơn? Muốn 18 đơn cần bao nhiêu khách tiềm năng?\n3. Khách mua 4 đơn mỗi năm, mỗi đơn 250.000 đồng, lãi góp 30%, ở lại 3 năm. CLV là bao nhiêu?\n\n*Đáp án: (1) 6.000 chia 150.000 = 4%. (2) 12 đơn, 18 chia 15% = 120 khách. (3) 4 × 250.000 × 30% = 300.000 đồng mỗi năm, nhân 3 bằng 900.000 đồng.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Principles of Marketing (University of Minnesota), chương 11 về IMC](https://open.lib.umn.edu/principlesmarketing/?p=624).\n- [Launch! Advertising and Promotion in Real Time, chương 9: chọn công cụ truyền thông](https://saylordotorg.github.io/text_launch-advertising-and-promotion-in-real-time/s12-choose-your-communication-weap.html).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i06_fc",
      "moduleId": "imc_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Bán hàng cá nhân và marketing trực tiếp (7 thẻ)",
      "summary": "Ghi nhớ bảy bước bán hàng, RFM, tỷ lệ hòa vốn, thử nghiệm và giá trị vòng đời.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "imc_fc06_1",
            "front": "Bảy bước bán hàng cá nhân?",
            "back": "Tìm khách, chuẩn bị, tiếp cận, tìm hiểu và trình bày, xử lý băn khoăn, kết thúc, theo dõi."
          },
          {
            "id": "imc_fc06_2",
            "front": "Bốn nhóm câu hỏi bán hàng?",
            "back": "Tình hình, khó khăn, hệ quả và giá trị."
          },
          {
            "id": "imc_fc06_3",
            "front": "Dấu hiệu nhận ra marketing trực tiếp?",
            "back": "Có danh sách, lời đề nghị, cách phản hồi ngay và đo được kết quả."
          },
          {
            "id": "imc_fc06_4",
            "front": "RFM là gì?",
            "back": "Mua gần đây đến mức nào, mua bao nhiêu lần và đã chi bao nhiêu tiền."
          },
          {
            "id": "imc_fc06_5",
            "front": "Tỷ lệ phản hồi hòa vốn tính thế nào?",
            "back": "Chi phí cho mỗi người nhận chia cho lãi góp mỗi đơn."
          },
          {
            "id": "imc_fc06_6",
            "front": "CLV là gì?",
            "back": "Tổng lãi góp một khách mang lại trong suốt thời gian còn mua hàng."
          },
          {
            "id": "imc_fc06_7",
            "front": "Ba quy tắc của thử nghiệm A/B?",
            "back": "Chỉ đổi một yếu tố, chia nhóm ngẫu nhiên và định trước khi nào dừng."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i06_quiz",
      "moduleId": "imc_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Bán hàng cá nhân và marketing trực tiếp (9 câu • 15 phút)",
      "summary": "Kiểm tra quy trình bán hàng, phễu, RFM, hòa vốn, thử nghiệm và quy định.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "imc_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Sản phẩm nào cần bán hàng cá nhân nhiều nhất?",
            "options": [
              {
                "id": "a",
                "text": "Nước suối đóng chai"
              },
              {
                "id": "b",
                "text": "Kẹo cao su"
              },
              {
                "id": "c",
                "text": "Khăn giấy"
              },
              {
                "id": "d",
                "text": "Hệ thống máy đóng gói cho nhà máy"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Sản phẩm đắt, phức tạp, cần tùy chỉnh và người mua là doanh nghiệp.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "imc_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Khách nói \"đắt quá\". Việc nên làm đầu tiên là:",
            "options": [
              {
                "id": "a",
                "text": "Giảm giá ngay"
              },
              {
                "id": "b",
                "text": "Hỏi khách đang so với lựa chọn nào"
              },
              {
                "id": "c",
                "text": "Nói rằng khách không hiểu giá trị"
              },
              {
                "id": "d",
                "text": "Chuyển sang giới thiệu tính năng khác"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phải hiểu băn khoăn trước khi trả lời. Có thể vấn đề không nằm ở giá.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "imc_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Nhân viên chốt 8 đơn từ 160 khách tiềm năng. Muốn có 15 đơn với cùng tỷ lệ, cần bao nhiêu khách tiềm năng?",
            "options": [
              {
                "id": "a",
                "text": "240"
              },
              {
                "id": "b",
                "text": "200"
              },
              {
                "id": "c",
                "text": "300"
              },
              {
                "id": "d",
                "text": "320"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "8 chia 160 = 5%. 15 chia 5% = 300.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "imc_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Mỗi bản catalogue tốn 9.000 đồng, mỗi đơn lãi góp 180.000 đồng. Tỷ lệ phản hồi hòa vốn là:",
            "options": [
              {
                "id": "a",
                "text": "5%"
              },
              {
                "id": "b",
                "text": "2%"
              },
              {
                "id": "c",
                "text": "9%"
              },
              {
                "id": "d",
                "text": "20%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "9.000 chia 180.000 = 5%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "imc_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Hai khách cùng chi 5 triệu đồng. Khách A mua tuần trước, khách B mua hai năm trước. Theo RFM nên ưu tiên ai?",
            "options": [
              {
                "id": "a",
                "text": "Khách B, vì lâu chưa mua"
              },
              {
                "id": "b",
                "text": "Hai khách như nhau"
              },
              {
                "id": "c",
                "text": "Không khách nào"
              },
              {
                "id": "d",
                "text": "Khách A, vì mua gần đây hơn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Cùng giá trị tiền thì người mua gần đây thường dễ phản hồi hơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "imc_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Theo Nghị định 91/2020/NĐ-CP, tin nhắn quảng cáo được gửi khi nào?",
            "options": [
              {
                "id": "a",
                "text": "Bất cứ lúc nào nếu nội dung có ích"
              },
              {
                "id": "b",
                "text": "Từ 7 giờ đến 22 giờ, tới người đã đồng ý nhận"
              },
              {
                "id": "c",
                "text": "Từ 5 giờ đến 24 giờ, tới mọi số"
              },
              {
                "id": "d",
                "text": "Chỉ vào cuối tuần"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phải có sự đồng ý trước, đúng khung giờ và không vượt số lượng cho phép.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "imc_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Thử nghiệm đổi cùng lúc tiêu đề, hình ảnh và ưu đãi. Vấn đề là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tốn ít thời gian quá"
              },
              {
                "id": "b",
                "text": "Không thể gửi cùng giờ"
              },
              {
                "id": "c",
                "text": "Không biết yếu tố nào tạo ra khác biệt"
              },
              {
                "id": "d",
                "text": "Khách sẽ hủy đăng ký"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mỗi lần chỉ nên đổi một yếu tố để biết nguyên nhân.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "imc_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Khách mua 5 đơn mỗi năm, mỗi đơn 200.000 đồng, lãi góp 35%, ở lại 2 năm. CLV là:",
            "options": [
              {
                "id": "a",
                "text": "350.000 đồng"
              },
              {
                "id": "b",
                "text": "2.000.000 đồng"
              },
              {
                "id": "c",
                "text": "1.000.000 đồng"
              },
              {
                "id": "d",
                "text": "700.000 đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "5 × 200.000 × 35% = 350.000 đồng mỗi năm, nhân 2 năm bằng 700.000 đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "imc_q06_9",
            "type": "SINGLE_CHOICE",
            "content": "Nhân viên biết sản phẩm không hợp với nhu cầu của khách nhưng vẫn có thể bán được. Nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Nói thật và gợi ý giải pháp phù hợp hơn"
              },
              {
                "id": "b",
                "text": "Bán rồi hướng dẫn cách trả hàng"
              },
              {
                "id": "c",
                "text": "Bán vì khách tự chịu trách nhiệm"
              },
              {
                "id": "d",
                "text": "Giấu điểm không phù hợp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trung thực giữ được lòng tin và quan hệ lâu dài, tránh trả hàng và khiếu nại.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=vev9t4D9OK0",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i07_art",
      "moduleId": "imc_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Mạng xã hội: nhiều người theo dõi chưa chắc nhiều người nghe",
      "summary": "Phân biệt kênh trả phí, sở hữu và lan truyền, chọn nền tảng và người có ảnh hưởng.",
      "contentText": "> Câu hỏi của bài: **có 50 triệu đồng. Thuê một người 500.000 người theo dõi, hay năm người mỗi người 20.000?**\n\nHọc xong bài này, bạn chọn được nền tảng, loại kênh và người có ảnh hưởng bằng số liệu, và biết trách nhiệm pháp lý của họ *(CLO1, CLO2, CLO6)*.\n\n## 1. Ba loại kênh trực tuyến\n\n| Loại | Ví dụ | Mạnh | Yếu |\n| :--- | :--- | :--- | :--- |\n| Kênh trả phí | Quảng cáo trên mạng xã hội, quảng cáo tìm kiếm | Nhanh, chọn được người xem | Hết tiền là hết |\n| Kênh sở hữu | Trang web, ứng dụng, danh sách email | Kiểm soát được, dùng lâu | Cần thời gian để có người xem |\n| Kênh lan truyền | Khách chia sẻ, đánh giá, báo chí viết | Đáng tin nhất | Không kiểm soát được |\n\nKế hoạch tốt nối cả ba: trả phí kéo người đến kênh sở hữu, nội dung hay ở kênh sở hữu tạo ra lan truyền. Trang trên mạng xã hội chỉ là **đất thuê**. Nền tảng có thể đổi cách hiển thị bất cứ lúc nào, nên hãy dẫn khách về trang web hoặc danh sách liên hệ của mình.\n\n## 2. Tiếp thị trên mạng xã hội\n\nMạng xã hội khác truyền hình ở ba điểm: khách **trả lời lại được**, khách **tạo ra nội dung**, và mọi thứ diễn ra **trước mắt người khác**.\n\n**Năm việc cần làm:**\n\n1. **Lắng nghe:** người ta đang nói gì về ngành và về mình?\n2. **Chọn nền tảng** theo công chúng, không theo phong trào.\n3. **Lên lịch nội dung:** phần lớn là nội dung có ích hoặc giải trí, phần nhỏ là bán hàng.\n4. **Trò chuyện:** trả lời câu hỏi và lời chê, có quy định thời gian trả lời.\n5. **Đo và điều chỉnh.**\n\n> [!TIP] Góc nhìn Việt Nam\n> Theo báo cáo Digital 2027, số liệu tháng 10/2026, Việt Nam có khoảng **89,1 triệu người dùng internet**, tức 87,1% dân số, và 138 triệu kết nối di động. Quảng cáo trên Facebook có thể đến 77,6 triệu tài khoản, trên YouTube 63,9 triệu. Zalo có 81,3 triệu người dùng hằng tháng vào giữa năm 2026. Đây là số **tài khoản hoặc phạm vi quảng cáo**, không phải số người riêng biệt, và mỗi nền tảng đếm một cách. Đừng cộng chúng lại.\n> Nguồn: [DataReportal, Digital 2027: Vietnam](https://datareportal.com/reports/digital-2027-vietnam)\n\n> [!EXAMPLE] Ví dụ 1: Một người lớn hay năm người nhỏ?\n> **Người A:** 500.000 người theo dõi, mỗi bài khoảng 5.000 lượt tương tác, giá 50 triệu đồng.\n> **Tỷ lệ tương tác của A:** 5.000 chia 500.000 = 1%. Mỗi lượt tương tác tốn 10.000 đồng.\n> **Năm người B:** mỗi người 20.000 người theo dõi, 1.200 lượt tương tác, giá 4 triệu đồng.\n> **Tỷ lệ tương tác của nhóm B:** 1.200 chia 20.000 = 6%. Cả nhóm có 6.000 lượt tương tác, giá 20 triệu đồng, mỗi lượt khoảng 3.333 đồng.\n> **Nhóm B rẻ hơn và còn dư 30 triệu đồng.** Người A phù hợp hơn khi cần nhiều người biết nhanh cho sản phẩm đại chúng.\n> **Trước khi ký:** xem người theo dõi có thật không, có đúng nhóm khách không, và bình luận có ý nghĩa hay chỉ là biểu tượng.\n\nĐó là câu trả lời cho câu hỏi đầu bài: với mục tiêu tương tác và mua thử, **năm người nhỏ** thường hợp lý hơn. Với mục tiêu độ phủ, người lớn có thể đáng giá.\n\n## 3. Trách nhiệm của người có ảnh hưởng\n\nTừ ngày 01/01/2026, Luật Quảng cáo sửa đổi quy định nghĩa vụ của người chuyển tải sản phẩm quảng cáo. Người có ảnh hưởng phải:\n\n- xác minh độ tin cậy của người quảng cáo và kiểm tra giấy tờ của sản phẩm,\n- không giới thiệu sản phẩm mình **chưa dùng hoặc chưa hiểu rõ**,\n- **thông báo rõ đây là quảng cáo** ngay trước và trong khi quảng cáo.\n\nBạn có thể đọc tóm tắt tại [Tạp chí Luật sư Việt Nam](https://lsvn.vn/tu-2026-nguoi-co-anh-huong-khong-duoc-quang-cao-khi-chua-hieu-ro-san-pham-a159875.html). Doanh nghiệp thuê người có ảnh hưởng vẫn phải cung cấp thông tin đúng và chịu trách nhiệm về sản phẩm.\n\n> [!EXAMPLE] Ví dụ 2: Lịch nội dung một tuần cho tiệm bánh\n> **Mục tiêu:** 60 đơn đặt trước cho cuối tuần.\n> **Thứ Hai:** video 30 giây cách giữ bánh mềm qua đêm. Nội dung có ích.\n> **Thứ Ba:** hỏi khách chọn vị mới. Tương tác.\n> **Thứ Tư:** chuyện của người thợ dậy lúc 4 giờ sáng. Hậu trường.\n> **Thứ Năm:** ảnh khách gửi, đã xin phép. Lan truyền.\n> **Thứ Sáu:** mở đặt trước, kèm đường dẫn. Bán hàng.\n> **Thứ Bảy, Chủ nhật:** trả lời tin nhắn trong 30 phút, đăng ảnh giao bánh.\n> **Chỉ 1 trong 5 bài chính** là bán hàng, tức 20%.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=ZhcjhQ4Ucts",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i07_art2",
      "moduleId": "imc_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Marketing di động: gần khách nhất, dễ gây phiền nhất",
      "summary": "Dùng tin nhắn, ứng dụng, thông báo đẩy và mã QR đúng cách, đúng mức.",
      "contentText": "> Câu hỏi của bài: **gửi 5 thông báo mỗi tuần được nhiều lượt mở hơn gửi 1 thông báo. Vậy có nên gửi 5 không?**\n\nHọc xong bài này, bạn thiết kế được một đường đi trên điện thoại cho khách và chọn được tần suất thông báo hợp lý *(CLO1, CLO2, CLO6)*.\n\n## 1. Vì sao điện thoại đặc biệt?\n\nĐiện thoại **luôn ở bên người**, gắn với **một người**, biết **vị trí và thời điểm**, và **mua được ngay**. Chính vì gần như vậy, một tin nhắn thừa cũng gây khó chịu hơn một biển quảng cáo thừa.\n\n## 2. Các công cụ\n\n| Công cụ | Dùng tốt cho | Lưu ý |\n| :--- | :--- | :--- |\n| Tin nhắn SMS | Nhắc lịch, mã xác nhận, ưu đãi gấp | Cần đồng ý trước, nội dung ngắn |\n| Tài khoản chính thức trên ứng dụng nhắn tin | Chăm sóc, đặt hàng, trả lời | Khách phải quan tâm trang trước |\n| Thông báo đẩy từ ứng dụng | Nhắc dùng, tin theo hành vi | Dễ bị tắt hoặc bị gỡ ứng dụng |\n| Trang web trên di động | Mọi đường dẫn đều về đây | Phải tải nhanh, nút đủ lớn |\n| Mã QR | Nối vật thật với trang mạng | Phải nói rõ quét để làm gì |\n| Quảng cáo theo vị trí | Cửa hàng, sự kiện | Phải xin phép dùng vị trí |\n| Ví điện tử, thẻ thành viên số | Mua lại, tích điểm | Bảo mật thông tin thanh toán |\n\n> [!EXAMPLE] Ví dụ 1: Mã QR trên bao bì\n> **In mã** trên 50.000 hộp trà, với dòng chữ \"Quét để xem 5 cách pha lạnh\".\n> **Quét:** 2.000 lượt, tức 4%.\n> **Đăng ký nhận công thức:** 600 người, tức 30% số người quét.\n> **Mua trên trang của hãng:** 150 đơn, tức 25% số người đăng ký.\n> **Chi phí** làm trang, video và nội dung: 15 triệu đồng. Mỗi đơn tốn 100.000 đồng, mỗi người đăng ký tốn 25.000 đồng.\n> **Nhìn chỉ vào đơn hàng thì đắt.** Nhưng hãng có thêm 600 khách quen đồng ý nhận tin, dùng được nhiều lần.\n> **Cách cải thiện:** tăng tỷ lệ quét bằng lời mời rõ hơn, vì in mã không tốn thêm tiền.\n\n## 3. Bao nhiêu là đủ?\n\n> [!EXAMPLE] Ví dụ 2: Một hay năm thông báo mỗi tuần?\n> **Ứng dụng** có 20.000 người dùng.\n> **Một thông báo mỗi tuần:** mở 8%, tức 1.600 lượt mở. Mỗi tuần có 0,5% người gỡ ứng dụng.\n> **Năm thông báo mỗi tuần:** mỗi lần chỉ mở 3%, tổng 5 × 600 = 3.000 lượt mở. Mỗi tuần có 2% người gỡ ứng dụng.\n> **Sau 10 tuần:** cách thứ nhất còn khoảng 19.000 người dùng, cách thứ hai còn khoảng 16.300.\n> **Mất thêm khoảng 2.700 người dùng.** Nếu tốn 30.000 đồng để có một người dùng mới, thiệt hại là khoảng 81 triệu đồng.\n> **Hướng đi tốt hơn:** gửi theo hành vi và để khách tự chọn loại tin.\n\nĐó là câu trả lời cho câu hỏi đầu bài: **không**, trừ khi lợi ích từ lượt mở lớn hơn giá trị của người dùng bị mất. Luôn theo dõi lượt mở cùng với tỷ lệ rời đi.\n\n## 4. Viết cho màn hình nhỏ\n\n1. Ý chính nằm trong **dòng đầu tiên**.\n2. Một tin nhắn, **một việc** cần làm.\n3. Nêu tên doanh nghiệp để khách không tưởng là lừa đảo.\n4. Dẫn đến **đúng trang** của món được nhắc, không phải trang chủ.\n5. Có cách từ chối nhận tin.\n6. Thử trên một điện thoại cũ, mạng chậm.\n\nVí dụ tốt: \"Tiệm Lá: bánh chị đặt đã xong, nhận từ 15 đến 18 giờ hôm nay. Đổi giờ, bấm vào đây.\" Ví dụ kém: \"HOT!!! Ưu đãi khủng, xem ngay!!!\"\n\n**Phòng lừa đảo:** nhiều kẻ gian giả tin nhắn của thương hiệu. Đừng bao giờ hỏi mật khẩu hoặc mã xác nhận qua tin nhắn, và hãy nói trước với khách rằng bạn không bao giờ làm vậy.\n\n## 5. Tích hợp kênh trực tuyến vào IMC\n\n- **Ngoài đời dẫn lên mạng:** biển hiệu, bao bì, sự kiện có mã QR.\n- **Trên mạng dẫn ra ngoài đời:** đặt lịch thử, nhận hàng tại cửa hàng.\n- **Một ý tưởng, nhiều khổ hình:** cắt lại cho từng nền tảng, không đăng nguyên phim quảng cáo 60 giây.\n- **Một nơi giữ dữ liệu:** nhân viên cửa hàng thấy được khách đã hỏi gì trên mạng, trong phạm vi khách cho phép.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Coi lượt thích là kết quả kinh doanh.** Đó là tín hiệu ở giữa đường.\n> **Cộng số người dùng các nền tảng.** Một người có thể dùng nhiều nền tảng.\n> **Nhầm kênh sở hữu với trang mạng xã hội.** Trang mạng xã hội chỉ sở hữu một phần, vì nền tảng đặt luật chơi.\n> **Quên ghi rõ nội dung được tài trợ.** Người xem có quyền biết.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Người có ảnh hưởng có 80.000 người theo dõi, mỗi bài 2.400 lượt tương tác, giá 12 triệu đồng. Tính tỷ lệ tương tác và chi phí mỗi lượt.\n2. Có 30.000 bao bì in mã QR, 3% được quét, 20% số người quét đăng ký. Có bao nhiêu người đăng ký?\n3. Viết một tin nhắn dưới 160 ký tự nhắc khách đến nhận kính mắt.\n\n*Đáp án: (1) 2.400 chia 80.000 = 3%, 12 triệu chia 2.400 = 5.000 đồng. (2) 30.000 × 3% × 20% = 180 người. (3) Câu mở. Tin cần có tên tiệm, việc cần làm, thời gian và cách liên hệ.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [DataReportal, Digital 2027: Vietnam](https://datareportal.com/reports/digital-2027-vietnam).\n- [Launch! Advertising and Promotion in Real Time, chương 10: lập kế hoạch và mua phương tiện](https://saylordotorg.github.io/text_launch-advertising-and-promotion-in-real-time/s13-plan-and-buy-media-ss-k-choose.html).",
      "config": {},
      "estimatedMinutes": 27,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i07_fc",
      "moduleId": "imc_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 7: IMC trên kênh trực tuyến (6 thẻ)",
      "summary": "Ghi nhớ ba loại kênh, tỷ lệ tương tác, nghĩa vụ của người có ảnh hưởng và marketing di động.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "imc_fc07_1",
            "front": "Ba loại kênh trực tuyến?",
            "back": "Kênh trả phí, kênh sở hữu và kênh lan truyền."
          },
          {
            "id": "imc_fc07_2",
            "front": "Vì sao trang mạng xã hội được gọi là đất thuê?",
            "back": "Vì nền tảng có thể đổi cách hiển thị hoặc quy định bất cứ lúc nào."
          },
          {
            "id": "imc_fc07_3",
            "front": "Tỷ lệ tương tác tính thế nào?",
            "back": "Số lượt tương tác của một bài chia cho số người theo dõi."
          },
          {
            "id": "imc_fc07_4",
            "front": "Người có ảnh hưởng phải làm gì khi quảng cáo?",
            "back": "Kiểm tra người quảng cáo và giấy tờ, hiểu rõ sản phẩm, thông báo rõ đây là quảng cáo."
          },
          {
            "id": "imc_fc07_5",
            "front": "Mã QR cần đi kèm điều gì?",
            "back": "Lời nói rõ quét để làm gì, và trang đích đúng nội dung, tải nhanh trên điện thoại."
          },
          {
            "id": "imc_fc07_6",
            "front": "Theo dõi thông báo đẩy bằng hai chỉ số nào cùng lúc?",
            "back": "Lượt mở và tỷ lệ người tắt thông báo hoặc gỡ ứng dụng."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i07_quiz",
      "moduleId": "imc_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 7: IMC trên kênh trực tuyến (8 câu • 14 phút)",
      "summary": "Kiểm tra loại kênh, mạng xã hội, người có ảnh hưởng và marketing di động.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "imc_q07_1",
            "type": "SINGLE_CHOICE",
            "content": "Khách tự đăng bài khen sản phẩm mà không được trả tiền. Đây là kênh gì?",
            "options": [
              {
                "id": "a",
                "text": "Kênh trả phí"
              },
              {
                "id": "b",
                "text": "Kênh sở hữu"
              },
              {
                "id": "c",
                "text": "Kênh bán hàng"
              },
              {
                "id": "d",
                "text": "Kênh lan truyền"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nội dung do người khác tự tạo và chia sẻ, doanh nghiệp không trả tiền và không kiểm soát.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "imc_q07_2",
            "type": "SINGLE_CHOICE",
            "content": "Một người có 60.000 người theo dõi, mỗi bài trung bình 1.800 lượt tương tác. Tỷ lệ tương tác là:",
            "options": [
              {
                "id": "a",
                "text": "3%"
              },
              {
                "id": "b",
                "text": "0,3%"
              },
              {
                "id": "c",
                "text": "18%"
              },
              {
                "id": "d",
                "text": "33%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "1.800 chia 60.000 = 3%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "imc_q07_3",
            "type": "SINGLE_CHOICE",
            "content": "Thuê người có ảnh hưởng giá 15 triệu đồng, bài đăng có 5.000 lượt tương tác. Chi phí mỗi lượt là:",
            "options": [
              {
                "id": "a",
                "text": "300 đồng"
              },
              {
                "id": "b",
                "text": "5.000 đồng"
              },
              {
                "id": "c",
                "text": "3.000 đồng"
              },
              {
                "id": "d",
                "text": "30.000 đồng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "15 triệu chia 5.000 = 3.000 đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "imc_q07_4",
            "type": "SINGLE_CHOICE",
            "content": "Báo cáo ghi Facebook có 77,6 triệu và YouTube có 63,9 triệu ở Việt Nam. Cách đọc nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Tổng cộng có 141,5 triệu người dùng"
              },
              {
                "id": "b",
                "text": "Đó là phạm vi quảng cáo của từng nền tảng, không được cộng lại"
              },
              {
                "id": "c",
                "text": "YouTube không hợp với quảng cáo"
              },
              {
                "id": "d",
                "text": "Mỗi người Việt có đúng hai tài khoản"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Một người có thể dùng nhiều nền tảng, và mỗi nền tảng có cách đếm riêng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "imc_q07_5",
            "type": "SINGLE_CHOICE",
            "content": "Theo Luật Quảng cáo có hiệu lực từ 01/01/2026, người có ảnh hưởng quảng cáo sản phẩm phải làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ cần nhận đủ tiền trước"
              },
              {
                "id": "b",
                "text": "Xóa bài sau 24 giờ"
              },
              {
                "id": "c",
                "text": "Chỉ nói những điều doanh nghiệp viết sẵn"
              },
              {
                "id": "d",
                "text": "Hiểu rõ sản phẩm và thông báo đây là quảng cáo"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Luật yêu cầu kiểm tra, hiểu rõ sản phẩm và cho người xem biết đây là quảng cáo.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "imc_q07_6",
            "type": "SINGLE_CHOICE",
            "content": "Có 40.000 hộp in mã QR. 5% được quét, 25% số người quét đăng ký. Số người đăng ký là:",
            "options": [
              {
                "id": "a",
                "text": "2.000"
              },
              {
                "id": "b",
                "text": "500"
              },
              {
                "id": "c",
                "text": "10.000"
              },
              {
                "id": "d",
                "text": "1.250"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "40.000 × 5% = 2.000 lượt quét. 2.000 × 25% = 500 người.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "imc_q07_7",
            "type": "SINGLE_CHOICE",
            "content": "Ứng dụng tăng số thông báo, tổng lượt mở tăng nhưng số người gỡ ứng dụng tăng gấp bốn. Nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Tiếp tục, vì lượt mở tăng"
              },
              {
                "id": "b",
                "text": "Ngừng mọi thông báo mãi mãi"
              },
              {
                "id": "c",
                "text": "Giảm số lượng, gửi theo hành vi và để khách chọn loại tin"
              },
              {
                "id": "d",
                "text": "Ẩn nút tắt thông báo"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mỗi người dùng mất đi là giá trị tương lai mất đi, nên phải cân cả hai chỉ số.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "imc_q07_8",
            "type": "SINGLE_CHOICE",
            "content": "Tin nhắn nào phù hợp nhất với marketing di động?",
            "options": [
              {
                "id": "a",
                "text": "\"Tiệm Lá: bánh chị đặt đã xong, nhận từ 15 đến 18 giờ hôm nay.\""
              },
              {
                "id": "b",
                "text": "\"HOT!!! Xem ngay kẻo lỡ!!!\""
              },
              {
                "id": "c",
                "text": "\"Vui lòng gửi mật khẩu để nhận quà.\""
              },
              {
                "id": "d",
                "text": "\"Kính gửi quý khách, công ty chúng tôi được thành lập vào năm...\""
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tin nêu tên người gửi, đúng việc của khách và đúng thời điểm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=2W13ext26kQ",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i08_art",
      "moduleId": "imc_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.1: Bắt đầu từ mục tiêu, không bắt đầu từ kênh",
      "summary": "Phân tích thị trường, chọn công chúng, đặt mục tiêu truyền thông và đi qua quy trình lập kế hoạch.",
      "contentText": "> Câu hỏi của bài: **\"tăng doanh số 30%\" có phải là mục tiêu truyền thông không?**\n\nHọc xong bài này, bạn biến được một mong muốn chung chung thành mục tiêu truyền thông đo được *(CLO2, CLO3, CLO6)*.\n\n## 1. Quy trình lập kế hoạch IMC\n\n| Bước | Câu hỏi | Kết quả |\n| :--- | :--- | :--- |\n| 1. Phân tích | Thị trường, khách, đối thủ và ta đang ở đâu? | Vấn đề chính, viết trong một câu |\n| 2. Công chúng | Nói với ai? | Chân dung một nhóm cụ thể |\n| 3. Mục tiêu | Thay đổi điều gì, bao nhiêu, khi nào? | 1 đến 3 mục tiêu |\n| 4. Thông điệp | Hứa điều gì, vì sao tin được? | Ý tưởng lớn |\n| 5. Điểm chạm và nhiệm vụ | Gặp khách ở đâu, để làm gì? | Bảng nhiệm vụ |\n| 6. Ngân sách và lịch | Tốn bao nhiêu, khi nào? | Bảng tiền và lịch |\n| 7. Đo lường | Biết thành công bằng cách nào? | Chỉ số, mức ban đầu, mức cần đạt |\n\nBài này đi qua bước 1 đến 3. Hai bài sau đi qua phần còn lại.\n\n## 2. Đặc điểm thị trường và chọn công chúng\n\n**Phân khúc** là chia thị trường thành các nhóm có nhu cầu hoặc hành vi giống nhau. Có thể chia theo địa lý, dân số, lối sống và hành vi mua. **Chọn thị trường mục tiêu** là quyết định phục vụ nhóm nào. **Định vị** là vị trí ta muốn có trong đầu nhóm ấy so với các lựa chọn khác.\n\nMột câu định vị đơn giản: *\"Với [nhóm khách] đang cần [điều gì], [thương hiệu] là [loại sản phẩm] giúp [lợi ích chính], vì [lý do để tin].\"*\n\nĐặc điểm thị trường quyết định cách truyền thông:\n\n- **Thị trường mới:** khách chưa biết loại sản phẩm này, phải giáo dục trước.\n- **Thị trường đông đối thủ:** phải nói rõ khác biệt.\n- **Mua theo mùa:** dồn ngân sách trước mùa.\n- **Khách tập trung ở một khu vực:** dùng kênh địa phương và gặp trực tiếp.\n- **Khách là doanh nghiệp:** bán hàng cá nhân và nội dung chuyên môn.\n\n## 3. Mục tiêu marketing và mục tiêu truyền thông\n\n**Mục tiêu marketing** nói về kết quả kinh doanh: doanh số, thị phần. **Mục tiêu truyền thông** nói về thay đổi trong đầu và hành vi của công chúng: biết, hiểu, thích, định mua, dùng thử.\n\n\"Tăng doanh số 30%\" là mục tiêu **marketing**. Đó là câu trả lời cho câu hỏi đầu bài. Truyền thông đóng góp vào doanh số cùng với sản phẩm, giá và phân phối, nên cần có mục tiêu riêng để biết phần việc của mình đã làm tốt chưa.\n\n> [!EXAMPLE] Ví dụ 1: Đi từ doanh số về mục tiêu truyền thông (số liệu giả định)\n> **Thị trường:** 50.000 sinh viên quanh khu đại học. Thương hiệu trà đóng chai.\n> **Hiện tại:** 30% biết thương hiệu, tức 15.000 người. Trong số đó 20% đã dùng thử, tức 3.000 người.\n> **Mục tiêu marketing** cần 5.000 người dùng thử.\n> **Hướng 1, tăng nhận biết:** giữ tỷ lệ dùng thử 20%, cần 25.000 người biết, tức tăng từ 30% lên 50%.\n> **Hướng 2, tăng dùng thử:** giữ 15.000 người biết, cần tỷ lệ dùng thử 5.000 chia 15.000 = 33%.\n> **Chọn hướng nào?** Nếu khảo sát cho thấy nhiều người biết nhưng ngại vị lạ, hướng 2 với phát mẫu thử sẽ nhanh hơn.\n> **Mục tiêu truyền thông:** \"trong 8 tuần, tăng tỷ lệ dùng thử từ 20% lên 33% trong nhóm sinh viên đã biết thương hiệu\".\n\n> [!EXAMPLE] Ví dụ 2: Từ phân tích đến vấn đề chính\n> **Điểm mạnh:** ít đường, có kết quả kiểm nghiệm. **Điểm yếu:** ít người thử.\n> **Cơ hội:** sinh viên quan tâm sức khỏe hơn. **Thách thức:** đối thủ phủ kín tủ lạnh ở căng tin.\n> **Ghép điểm mạnh với cơ hội:** nói về lượng đường thật.\n> **Ghép điểm yếu với thách thức:** đừng tranh tủ lạnh ngay, hãy phát mẫu ở câu lạc bộ thể thao.\n> **Vấn đề chính, một câu:** \"Sinh viên nghĩ trà ít đường thì nhạt, và chưa có dịp thử để biết là không phải.\"\n> **Bảng phân tích không dẫn đến câu này** thì mới chỉ là liệt kê.",
      "config": {},
      "estimatedMinutes": 27,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=DLCarzQFwXY",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i08_art2",
      "moduleId": "imc_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.2: Điểm chạm, nhiệm vụ và bản tóm tắt sáng tạo",
      "summary": "Lập bản đồ điểm chạm, giao nhiệm vụ cho phương tiện, dùng bảng làm việc và viết creative brief.",
      "contentText": "> Câu hỏi của bài: **làm sao để nhóm thiết kế, nhóm PR và cửa hàng cùng làm về một ý mà không cần họp mỗi ngày?**\n\nHọc xong bài này, bạn lập được bảng nhiệm vụ truyền thông và viết được một bản tóm tắt sáng tạo dài một trang *(CLO3, CLO5, CLO6)*.\n\n## 1. Điểm chạm trong đời sống của khách\n\n**Điểm chạm** là mọi lần khách gặp thương hiệu, dù doanh nghiệp có chủ ý hay không: biển hiệu, bài đánh giá, giọng nhân viên, hóa đơn, bao bì.\n\nHãy bắt đầu từ **một ngày của khách**, không bắt đầu từ danh sách kênh:\n\n| Thời điểm | Khách đang làm gì? | Tâm trạng | Điểm chạm có thể dùng |\n| :--- | :--- | :--- | :--- |\n| 6 giờ 30 | Đi xe buýt đến trường | Buồn ngủ | Áp phích trên xe, nhạc |\n| 9 giờ 30 | Nghỉ giữa giờ | Khát | Tủ lạnh căng tin |\n| 12 giờ | Ăn trưa cùng bạn | Vui | Quầy dùng thử |\n| 17 giờ | Tập thể thao | Mệt, nóng | Câu lạc bộ, sân bóng |\n| 22 giờ | Lướt điện thoại | Thư giãn | Video ngắn |\n\nChọn điểm chạm theo ba câu hỏi: khách có **ở đó** không, có **sẵn lòng** nghe không, ta có làm **tốt** được không?\n\n## 2. Nhiệm vụ truyền thông và phương tiện\n\nMỗi điểm chạm nhận **một nhiệm vụ chính**. Đây là phần khiến kế hoạch trở nên \"tích hợp\".\n\n> [!EXAMPLE] Ví dụ 1: Bảng nhiệm vụ của thương hiệu trà\n> **Rào cản 1:** \"Ít đường chắc nhạt.\" **Nhiệm vụ:** làm cho tò mò. **Công cụ:** video ngắn thử vị bịt mắt. **Đo:** tỷ lệ xem hết.\n> **Rào cản 2:** \"Chưa có dịp thử.\" **Nhiệm vụ:** cho thử. **Công cụ:** phát 5.000 mẫu ở câu lạc bộ và giờ ăn trưa. **Đo:** số người thử và phiếu dùng lại.\n> **Rào cản 3:** \"Nói vậy chứ ai biết.\" **Nhiệm vụ:** tạo lòng tin. **Công cụ:** PR về kết quả kiểm nghiệm. **Đo:** tỷ lệ tin trong khảo sát.\n> **Rào cản 4:** \"Thích nhưng quên mua.\" **Nhiệm vụ:** nhắc. **Công cụ:** nhãn trên tủ lạnh, tin qua ứng dụng cho người đã đăng ký. **Đo:** tỷ lệ mua lại.\n> **Mỗi dòng** nối một rào cản thật với một nhiệm vụ, một công cụ và một số đo.\n\n## 3. Bảng làm việc (worksheet) IMC\n\nBảng làm việc là một trang mà mọi nhóm cùng nhìn. Bạn có thể tạo bằng bảng tính dùng chung, mỗi dòng là một hoạt động, với các cột:\n\n1. Giai đoạn và ngày.\n2. Nhóm công chúng.\n3. Rào cản cần gỡ.\n4. Nhiệm vụ truyền thông.\n5. Công cụ và phương tiện.\n6. Thông điệp chính và lời kêu gọi hành động.\n7. Người phụ trách.\n8. Chi phí.\n9. Chỉ số, mức ban đầu, mức cần đạt.\n\n**Công cụ số hỗ trợ:** bảng tính để tính tiền và lịch, công cụ quản lý công việc để giao việc, công cụ thiết kế để giữ một bộ mẫu chung, công cụ phân tích web để đo. Hãy dùng đường dẫn có gắn thẻ nguồn để biết khách đến từ đâu.\n\n## 4. Bản tóm tắt sáng tạo (creative brief)\n\nBản tóm tắt sáng tạo cho nhóm sáng tạo biết **phải giải quyết điều gì**, không bảo họ **phải vẽ gì**. Một trang là đủ:\n\n| Mục | Câu hỏi |\n| :--- | :--- |\n| Bối cảnh | Vì sao phải làm việc này lúc này? |\n| Mục tiêu | Thay đổi điều gì, bao nhiêu, khi nào? |\n| Công chúng | Họ là ai, đang nghĩ gì, sự thật ngầm hiểu nào? |\n| Một điều cần nói | Nếu chỉ nhớ một điều, họ nhớ gì? |\n| Lý do để tin | Bằng chứng nào? |\n| Giọng điệu | Thương hiệu nói như người thế nào? |\n| Bắt buộc | Logo, cảnh báo, quy định pháp luật |\n| Sản phẩm cần giao | Bao nhiêu video, khổ hình, ngày nào? |\n\n> [!EXAMPLE] Ví dụ 2: Sửa một bản tóm tắt kém\n> **Bản kém:** \"Làm video viral, trẻ trung, sang trọng, cho mọi lứa tuổi. Nói về ít đường, giá tốt, bao bì mới, khuyến mãi.\"\n> **Lỗi:** bốn ý cùng lúc, công chúng là tất cả mọi người, \"viral\" không phải mục tiêu.\n> **Bản tốt, công chúng:** sinh viên tập thể thao buổi chiều, muốn uống ngon mà không thấy có lỗi.\n> **Một điều cần nói:** \"Ít đường mà vẫn ngon, thử là biết.\"\n> **Lý do để tin:** kết quả kiểm nghiệm và thử vị bịt mắt có quay phim thật.\n> **Mục tiêu:** 5.000 người thử trong 8 tuần.\n> **Bắt buộc:** ghi đúng hàm lượng đường, không nói \"tốt cho sức khỏe\" nếu không có bằng chứng.\n\nĐó là câu trả lời cho câu hỏi đầu bài: **một bảng làm việc chung và một bản tóm tắt sáng tạo** giúp các nhóm làm độc lập mà vẫn cùng một ý.",
      "config": {},
      "estimatedMinutes": 29,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=zlPS80HRClk",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i08_art3",
      "moduleId": "imc_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.3: Chọn phương tiện và chia tiền",
      "summary": "So sánh phương tiện theo đúng người xem, tính ngân sách bằng bốn cách và xếp lịch.",
      "contentText": "> Câu hỏi của bài: **đối thủ chi 500 triệu đồng. Ta có nên chi bằng họ không?**\n\nHọc xong bài này, bạn chọn được phương tiện bằng số liệu và bảo vệ được ngân sách trước người duyệt *(CLO2, CLO3, CLO5)*.\n\n## 1. Chọn phương tiện tối ưu\n\nHãy lọc theo năm tiêu chí:\n\n1. **Đúng người:** bao nhiêu phần trăm người xem thuộc nhóm mục tiêu?\n2. **Đúng nhiệm vụ:** cần hình động, cần giải thích dài hay cần chạm thử?\n3. **Đúng lúc:** gần thời điểm khách quyết định không?\n4. **Chi phí** cho mỗi người đúng mục tiêu.\n5. **Đo được** và chỉnh được giữa chừng không?\n\n> [!EXAMPLE] Ví dụ 1: Kênh rẻ hơn lại đắt hơn\n> **Kênh A:** 10 triệu đồng, 200.000 lượt hiển thị. CPM = 50.000 đồng. Chỉ 30% người xem đúng mục tiêu, tức 60.000 lượt.\n> **Kênh B:** 6 triệu đồng, 80.000 lượt hiển thị. CPM = 75.000 đồng. Có 75% đúng mục tiêu, tức 60.000 lượt.\n> **CPM đúng mục tiêu của A:** 10 triệu chia 60.000 × 1.000 = 166.667 đồng.\n> **CPM đúng mục tiêu của B:** 6 triệu chia 60.000 × 1.000 = 100.000 đồng.\n> **B rẻ hơn 40%** dù bảng giá trông đắt hơn, và hai kênh đưa thông điệp đến cùng số lượt đúng người.\n\n**Phối hợp phương tiện:** kênh chính nhận phần lớn ngân sách, kênh hỗ trợ gặp lại cùng nhóm khách ở nơi khác. Ngân sách nhỏ thì nên làm tốt hai hoặc ba kênh, đừng rải mỏng tám kênh.\n\n## 2. Bốn cách định ngân sách\n\n| Cách | Làm thế nào | Ưu điểm | Nhược điểm |\n| :--- | :--- | :--- | :--- |\n| Theo khả năng | Còn bao nhiêu chi bấy nhiêu | Đơn giản | Không gắn với mục tiêu |\n| Phần trăm doanh số | Ví dụ 5% doanh số | Dễ duyệt, ổn định | Bán giảm thì cắt đúng lúc cần |\n| Ngang đối thủ | Theo mức chi hoặc tỷ trọng tiếng nói | Giữ vị thế | Đối thủ có thể sai hoặc có mục tiêu khác |\n| Mục tiêu và nhiệm vụ | Cộng chi phí từng nhiệm vụ | Hợp lý nhất, dễ giải thích | Tốn công, cần dữ liệu |\n\n> [!EXAMPLE] Ví dụ 2: Ngân sách theo mục tiêu và nhiệm vụ\n> **Mục tiêu:** 5.000 sinh viên dùng thử trong 8 tuần.\n> **Phát mẫu:** 5.000 mẫu × 15.000 đồng = 75 triệu đồng.\n> **Video ngắn:** đến 30.000 người × 5 lần = 150.000 lượt, CPM 60.000 đồng, tức 9 triệu đồng.\n> **Sản xuất nội dung:** 40 triệu đồng.\n> **Năm người có ảnh hưởng nhỏ:** 5 × 4 = 20 triệu đồng.\n> **PR và sự kiện thử vị:** 30 triệu đồng.\n> **Tin nhắn chăm sóc:** 6 triệu đồng. **Khảo sát trước và sau:** 10 triệu đồng.\n> **Cộng:** 75 + 9 + 40 + 20 + 30 + 6 + 10 = 190 triệu đồng. **Dự phòng 10%:** 19 triệu đồng. **Tổng:** 209 triệu đồng.\n> **Chi phí mỗi người dùng thử:** 209 triệu chia 5.000 = 41.800 đồng.\n> **So với giá trị vòng đời khách hàng** để biết có đáng không. Nếu không, hãy sửa mục tiêu hoặc đổi nhiệm vụ.\n\nĐó là câu trả lời cho câu hỏi đầu bài: mức chi của đối thủ là **thông tin tham khảo**. Ngân sách của ta đi từ mục tiêu và nhiệm vụ của ta.\n\nKhi cấp trên chỉ duyệt 150 triệu đồng, đừng cắt đều mỗi mục. Hãy **bỏ hẳn** nhiệm vụ ít quan trọng nhất, hoặc giảm mục tiêu, và nói rõ hệ quả.\n\n## 3. Phân bổ và xếp lịch\n\n- **Theo giai đoạn:** gây chú ý, cho trải nghiệm, nhắc và giữ khách.\n- **Theo hiệu quả:** phần lớn cho cách đã chứng minh, một phần nhỏ để thử cách mới.\n- **Theo thời điểm:** chi trước lúc khách ra quyết định, không chi lúc họ vừa mua xong.\n- **Giữ tiền cho đo lường.** Không đo thì lần sau lại đoán.\n\n> [!TIP] Góc nhìn Việt Nam\n> Chiến dịch **\"Mang Tết về nhà 2026\"** của Pepsi cho thấy nhiều điểm chạm cùng một ý sum vầy: nội dung về bữa cơm gia đình cùng một ca sĩ, hỗ trợ hơn **4.000 vé xe và chuyến xe** cho người lao động và sinh viên xa quê, sự kiện trải nghiệm, nhạc hội, hợp tác với sàn thương mại điện tử và chuỗi nhà hàng. Chiến dịch đứng thứ 3 bảng xếp hạng của YouNet Media, từ vị trí thứ 13 năm trước. Bảng này đo thảo luận trên mạng xã hội, không đo doanh số và không công bố ngân sách.\n> Nguồn: [YouNet Media trên Brands Vietnam, tháng 4/2026](https://www.brandsvietnam.com/congdong/topic/ymi-ranking-tet-2026-giai-ma-cac-chien-dich-hang-dau)\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Viết mục tiêu không có mức ban đầu.** \"Tăng nhận biết 10%\" không cho biết tăng từ đâu.\n> **Nhầm điểm phần trăm với phần trăm.** Từ 20% lên 30% là tăng 10 điểm phần trăm, hoặc tăng 50% so với ban đầu.\n> **Liệt kê kênh mà không có nhiệm vụ.** Mỗi kênh phải gỡ một rào cản.\n> **Bản tóm tắt sáng tạo có năm ý chính.** Có năm ý chính tức là chưa chọn.\n> **Quên chi phí sản xuất, đo lường và dự phòng.**\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Thị trường có 40.000 người, 25% biết thương hiệu, 30% số người biết đã thử. Bao nhiêu người đã thử? Muốn có 6.000 người thử với cùng tỷ lệ thử, cần tỷ lệ nhận biết bao nhiêu?\n2. Kênh tốn 8 triệu đồng, có 100.000 lượt hiển thị, 40% đúng mục tiêu. CPM đúng mục tiêu là bao nhiêu?\n3. Các nhiệm vụ tốn 60, 45, 35 và 20 triệu đồng, dự phòng 10%. Tổng ngân sách là bao nhiêu?\n\n*Đáp án: (1) 40.000 × 25% × 30% = 3.000 người. Cần 6.000 chia 30% = 20.000 người biết, tức 50%. (2) 8 triệu chia 40.000 × 1.000 = 200.000 đồng. (3) 160 + 16 = 176 triệu đồng.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Launch! Advertising and Promotion in Real Time, chương 8: xây dựng chiến lược và bản tóm tắt sáng tạo](https://saylordotorg.github.io/text_launch-advertising-and-promotion-in-real-time/s11-create-a-strategy-ss-k-puts-it.html).\n- [Launch! Advertising and Promotion in Real Time, chương 7: quyết định ngân sách](https://saylordotorg.github.io/text_launch-advertising-and-promotion-in-real-time/s10-decide-what-you-can-afford-to-.html).\n- [Launch! Advertising and Promotion in Real Time, chương 6: phân khúc, chọn mục tiêu và định vị](https://saylordotorg.github.io/text_launch-advertising-and-promotion-in-real-time/s09-segment-target-and-position-yo.html).",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i08_fc",
      "moduleId": "imc_m08",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 8: Lập kế hoạch IMC (7 thẻ)",
      "summary": "Ghi nhớ mục tiêu truyền thông, điểm chạm, bản tóm tắt sáng tạo và cách định ngân sách.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "imc_fc08_1",
            "front": "Mục tiêu marketing khác mục tiêu truyền thông thế nào?",
            "back": "Mục tiêu marketing nói về doanh số, thị phần. Mục tiêu truyền thông nói về biết, hiểu, thích, định mua, dùng thử."
          },
          {
            "id": "imc_fc08_2",
            "front": "Câu định vị gồm những phần nào?",
            "back": "Nhóm khách, nhu cầu, thương hiệu, loại sản phẩm, lợi ích chính và lý do để tin."
          },
          {
            "id": "imc_fc08_3",
            "front": "Điểm chạm là gì?",
            "back": "Mọi lần khách gặp thương hiệu, dù doanh nghiệp có chủ ý hay không."
          },
          {
            "id": "imc_fc08_4",
            "front": "Bảng nhiệm vụ nối những gì với nhau?",
            "back": "Một rào cản của khách, một nhiệm vụ, một công cụ và một số đo."
          },
          {
            "id": "imc_fc08_5",
            "front": "Phần quan trọng nhất của bản tóm tắt sáng tạo?",
            "back": "Một điều cần nói, kèm lý do để tin."
          },
          {
            "id": "imc_fc08_6",
            "front": "CPM đúng mục tiêu tính thế nào?",
            "back": "Chi phí chia cho số lượt hiển thị đến đúng nhóm mục tiêu, nhân 1.000."
          },
          {
            "id": "imc_fc08_7",
            "front": "Cách định ngân sách hợp lý nhất?",
            "back": "Mục tiêu và nhiệm vụ: cộng chi phí của từng nhiệm vụ cần để đạt mục tiêu."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i08_quiz",
      "moduleId": "imc_m08",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 8: Lập kế hoạch IMC (8 câu • 15 phút)",
      "summary": "Kiểm tra mục tiêu, điểm chạm, bản tóm tắt sáng tạo, phương tiện và ngân sách.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "imc_q08_1",
            "type": "SINGLE_CHOICE",
            "content": "Đâu là mục tiêu truyền thông?",
            "options": [
              {
                "id": "a",
                "text": "Tăng thị phần từ 10% lên 12%"
              },
              {
                "id": "b",
                "text": "Tăng tỷ lệ hiểu đúng công dụng từ 15% lên 40% trong 3 tháng"
              },
              {
                "id": "c",
                "text": "Giảm giá thành 5%"
              },
              {
                "id": "d",
                "text": "Mở thêm 20 cửa hàng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mục tiêu này nói về thay đổi trong hiểu biết của công chúng, có mức và thời hạn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "imc_q08_2",
            "type": "SINGLE_CHOICE",
            "content": "Có 60.000 người trong nhóm mục tiêu, 40% biết thương hiệu, 25% số người biết đã dùng thử. Bao nhiêu người đã dùng thử?",
            "options": [
              {
                "id": "a",
                "text": "15.000"
              },
              {
                "id": "b",
                "text": "24.000"
              },
              {
                "id": "c",
                "text": "6.000"
              },
              {
                "id": "d",
                "text": "39.000"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "60.000 × 40% = 24.000. 24.000 × 25% = 6.000 người.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "imc_q08_3",
            "type": "SINGLE_CHOICE",
            "content": "Kênh tốn 12 triệu đồng, có 150.000 lượt hiển thị, 50% đúng mục tiêu. CPM đúng mục tiêu là:",
            "options": [
              {
                "id": "a",
                "text": "160.000 đồng"
              },
              {
                "id": "b",
                "text": "80.000 đồng"
              },
              {
                "id": "c",
                "text": "40.000 đồng"
              },
              {
                "id": "d",
                "text": "240.000 đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "150.000 × 50% = 75.000 lượt. 12 triệu chia 75.000 × 1.000 = 160.000 đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "imc_q08_4",
            "type": "SINGLE_CHOICE",
            "content": "Cách định ngân sách nào gắn chặt nhất với mục tiêu?",
            "options": [
              {
                "id": "a",
                "text": "Phần trăm doanh số"
              },
              {
                "id": "b",
                "text": "Ngang đối thủ"
              },
              {
                "id": "c",
                "text": "Theo khả năng"
              },
              {
                "id": "d",
                "text": "Mục tiêu và nhiệm vụ"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Cách này tính chi phí của từng nhiệm vụ cần làm để đạt mục tiêu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "imc_q08_5",
            "type": "SINGLE_CHOICE",
            "content": "Bản tóm tắt sáng tạo ghi năm thông điệp chính cho \"mọi lứa tuổi\". Nên sửa gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Thêm màu sắc thương hiệu"
              },
              {
                "id": "b",
                "text": "Chọn một nhóm công chúng và một điều cần nói"
              },
              {
                "id": "c",
                "text": "Tăng số lượng video"
              },
              {
                "id": "d",
                "text": "Bỏ phần mục tiêu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Không chọn công chúng và ý chính thì nhóm sáng tạo không có gì để bám vào.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "imc_q08_6",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm chạy bốn kênh cùng dẫn về một trang. Làm gì để biết khách đến từ kênh nào?",
            "options": [
              {
                "id": "a",
                "text": "Hỏi nhân viên cửa hàng"
              },
              {
                "id": "b",
                "text": "Đếm lượt thích của từng bài"
              },
              {
                "id": "c",
                "text": "Gắn thẻ nguồn riêng vào đường dẫn của mỗi kênh"
              },
              {
                "id": "d",
                "text": "Đổi màu trang mỗi tuần"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thẻ nguồn giúp công cụ phân tích web tách lượt truy cập theo từng kênh.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "imc_q08_7",
            "type": "SINGLE_CHOICE",
            "content": "Các nhiệm vụ tốn 80, 50, 40 và 30 triệu đồng, dự phòng 10%. Tổng ngân sách là:",
            "options": [
              {
                "id": "a",
                "text": "200 triệu đồng"
              },
              {
                "id": "b",
                "text": "220 triệu đồng"
              },
              {
                "id": "c",
                "text": "210 triệu đồng"
              },
              {
                "id": "d",
                "text": "180 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "80 + 50 + 40 + 30 = 200. Thêm 10% là 220 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "imc_q08_8",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm sáng tạo muốn ghi \"tốt cho sức khỏe\" cho trà ít đường, nhưng chưa có bằng chứng. Nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Bỏ câu đó, chỉ ghi hàm lượng đường đã kiểm nghiệm"
              },
              {
                "id": "b",
                "text": "Ghi bằng chữ nhỏ"
              },
              {
                "id": "c",
                "text": "Để người có ảnh hưởng nói thay"
              },
              {
                "id": "d",
                "text": "Ghi trên mạng xã hội nhưng không ghi trên bao bì"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mọi khẳng định cần bằng chứng, dù nói ở kênh nào hay do ai nói.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=J6a26ndMGXM",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i09_art",
      "moduleId": "imc_m09",
      "itemType": "ARTICLE",
      "title": "Bài 9.1: Quan sát như một người làm nghề",
      "summary": "Khảo sát thực tế năm công cụ IMC, thu thập bằng chứng và phân tích thông điệp.",
      "contentText": "> Câu hỏi của bài: **bạn chụp 40 tấm ảnh quảng cáo của một nhãn hàng. Làm sao biến chúng thành nhận xét có giá trị?**\n\nHọc xong bài này, bạn lập được phiếu quan sát, thu thập bằng chứng đúng cách và đánh giá được mức độ tích hợp *(CLO3, CLO4, CLO6)*.\n\n## 1. Sáu tuần thực hành\n\n| Tuần | Công cụ | Quan sát điều gì? |\n| :--- | :--- | :--- |\n| 7 | Quảng cáo | Thông điệp trên truyền hình, biển, mạng xã hội, ngoài trời; điểm mạnh và điểm yếu |\n| 8 | PR | Hoạt động, mục tiêu, tác động đến hình ảnh |\n| 9 | Xúc tiến bán hàng | Hình thức, đối tượng, điều kiện, thời gian |\n| 10 | Bán hàng trực tiếp | Thái độ, cách hỏi, công cụ của nhân viên |\n| 11 | Marketing trực tiếp | Email, tin nhắn, catalogue: thông điệp và lời kêu gọi |\n| 12 | Toàn bộ | Báo cáo đánh giá chương trình IMC |\n\nHãy chọn **một sản phẩm** và theo nó cả sáu tuần. Nên chọn nhãn hàng có ít nhất bốn công cụ đang chạy và có điểm bán gần bạn.\n\n## 2. Phiếu quan sát\n\nMỗi lần gặp một hoạt động, hãy ghi đủ:\n\n1. Ngày, giờ, nơi gặp.\n2. Công cụ và phương tiện.\n3. Thông điệp chính, viết lại bằng **một câu**.\n4. Công chúng mà bạn nghĩ họ nhắm đến, và vì sao.\n5. Lời kêu gọi hành động.\n6. Nhiệm vụ của hoạt động: làm cho biết, hiểu, tin, thử hay mua lại.\n7. Bằng chứng: ảnh, đường dẫn, bản lưu.\n8. Nhận xét của bạn, viết **tách khỏi** phần mô tả.\n\nTách mô tả với nhận xét rất quan trọng. \"Nhân viên không chào trong 2 phút đầu\" là mô tả. \"Nhân viên lạnh lùng\" là nhận xét.\n\n> [!EXAMPLE] Ví dụ 1: Từ phiếu quan sát đến chỉ số nhất quán\n> **Nhóm quan sát 10 điểm chạm** của một nhãn sữa.\n> **Bảy điểm** nói về \"nguồn sữa tươi trong ngày\", hai điểm chỉ nói giảm giá, một điểm nói về \"cảm hứng thể thao\".\n> **Tỷ lệ nhất quán về thông điệp:** 7 chia 10 = 70%.\n> **Kiểm tra dấu hiệu nhận ra thương hiệu** (logo, màu, khẩu hiệu): 9 trên 10 điểm có đủ, tức 90%.\n> **Nhận xét có giá trị:** \"Hình ảnh thống nhất tốt, nhưng khuyến mãi tại cửa hàng bỏ mất ý chính. Đề xuất: đổi 'giảm 10%' thành 'mua trong ngày, giảm 10%' để vẫn nói về sữa tươi.\"\n\nĐó là câu trả lời cho câu hỏi đầu bài: đưa ảnh vào **cùng một phiếu**, đếm, so sánh, rồi mới kết luận và đề xuất.\n\n## 3. Phân tích một mẫu quảng cáo\n\nĐi theo bốn câu hỏi:\n\n- **Thấy gì?** Hình ảnh, màu, nhân vật, chữ, âm thanh.\n- **Hiểu gì?** Các chi tiết ấy gợi đến điều gì? Lời hứa là gì?\n- **Thuyết phục bằng gì?** Lý lẽ, cảm xúc hay uy tín của người nói?\n- **Có tác dụng không?** Với ai, trong bối cảnh nào, bằng chứng đâu?\n\n## 4. Quan sát nơi bán và nhân viên\n\n- Đến ít nhất **ba lần**, khác ngày và khác giờ. Một lần có thể trùng lúc nhân viên quá bận.\n- Đến ít nhất hai cửa hàng nếu có thể.\n- Đừng làm mất thời gian của nhân viên khi quán đông.\n- **Không ghi tên, không quay mặt** nhân viên và khách. Xin phép trước khi chụp bên trong cửa hàng.\n- Nếu được hỏi, hãy nói thật bạn là sinh viên đang làm bài.\n\n> [!EXAMPLE] Ví dụ 2: Một quan sát hay và một quan sát kém\n> **Kém:** \"Nhân viên thân thiện, cửa hàng đẹp, khuyến mãi hấp dẫn.\"\n> **Hay:** \"Trong 3 lần đến (thứ Ba 10 giờ, thứ Sáu 18 giờ, Chủ nhật 16 giờ), nhân viên hỏi về nhu cầu 2 lần. Cả 3 lần đều giới thiệu combo mới. Không lần nào nhắc đến chương trình tích điểm có trên biển trước cửa.\"\n> **Suy ra:** thông tin về tích điểm chưa đến được nhân viên.\n> **Đề xuất:** thêm một câu về tích điểm lúc thanh toán, đo bằng số khách đăng ký mỗi ngày.\n\n## 5. Với email, tin nhắn và catalogue\n\nĐăng ký nhận tin bằng địa chỉ của bạn, lưu lại ít nhất hai tuần. Ghi số tin mỗi tuần, giờ gửi, tiêu đề, lời đề nghị, có gọi tên bạn không, có cách từ chối không. Khi đưa vào bài, hãy **che** số điện thoại, email và mã khách hàng.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=3XcHw9ZoyvM",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i09_art2",
      "moduleId": "imc_m09",
      "itemType": "ARTICLE",
      "title": "Bài 9.2: Chiến dịch có tác dụng thật không?",
      "summary": "Đánh giá và điều khiển chương trình IMC bằng chỉ số, nhóm đối chứng và bảng theo dõi.",
      "contentText": "> Câu hỏi của bài: **quảng cáo báo có 300 đơn hàng. Có phải nhờ quảng cáo mà có 300 đơn không?**\n\nHọc xong bài này, bạn chọn được chỉ số cho từng mục tiêu, tính được phần tăng thêm thật sự và biết khi nào phải điều chỉnh *(CLO3, CLO4, CLO5)*.\n\n## 1. Bốn tầng đo lường\n\n| Tầng | Câu hỏi | Ví dụ chỉ số |\n| :--- | :--- | :--- |\n| Đầu ra | Ta đã làm gì? | Số bài đăng, số mẫu phát, GRP |\n| Tiếp nhận | Khách có thấy, có hiểu không? | Độ phủ, tỷ lệ xem hết, tỷ lệ nhớ |\n| Thay đổi | Khách nghĩ hoặc làm khác đi không? | Nhận biết, lòng tin, dùng thử |\n| Kinh doanh | Doanh nghiệp được gì? | Lợi nhuận tăng thêm, tỷ lệ mua lại |\n\nNhiều báo cáo dừng ở hai tầng đầu vì dễ đếm. Hãy luôn đi đến tầng gắn với **mục tiêu đã đặt**.\n\n**Chỉ số theo công cụ:** quảng cáo xem nhận biết và nhớ, PR xem lòng tin và sắc thái, xúc tiến bán hàng xem lợi nhuận tăng thêm, bán hàng cá nhân xem tỷ lệ chốt, marketing trực tiếp xem tỷ lệ phản hồi, kênh trực tuyến xem chuyển đổi.\n\n## 2. Đo phần tăng thêm\n\nMột số khách vẫn mua dù không thấy quảng cáo. Muốn biết quảng cáo **tạo ra** bao nhiêu, hãy so với **nhóm đối chứng** không thấy quảng cáo.\n\n> [!EXAMPLE] Ví dụ 1: 300 đơn hay 100 đơn?\n> **Chia ngẫu nhiên** 20.000 khách thành hai nhóm bằng nhau.\n> **Nhóm thấy quảng cáo:** 10.000 người, 300 người mua, tức 3%.\n> **Nhóm đối chứng:** 10.000 người, 200 người mua, tức 2%.\n> **Phần tăng thêm:** 300 − 200 = 100 đơn, hay 1 điểm phần trăm.\n> **Chi phí 20 triệu đồng.** Báo cáo của nền tảng ghi 20 triệu chia 300 = 66.667 đồng mỗi đơn.\n> **Chi phí thật cho mỗi đơn tăng thêm:** 20 triệu chia 100 = 200.000 đồng.\n> **Lãi góp mỗi đơn 150.000 đồng** thì chiến dịch lỗ, dù báo cáo trông có lời.\n\nĐó là câu trả lời cho câu hỏi đầu bài: chỉ **100 đơn** là nhờ quảng cáo. Khi không thể chia ngẫu nhiên, hãy so hai khu vực giống nhau hoặc so trước và sau, và nói rõ giới hạn của cách làm.\n\n**Đo trước, trong và sau:** thử thông điệp với nhóm nhỏ trước khi phát, theo dõi khi đang chạy, khảo sát lại khi kết thúc. Khảo sát trước và sau phải dùng **cùng câu hỏi** và cách chọn mẫu giống nhau.\n\n## 3. Điều khiển chương trình\n\nĐiều khiển là so thực tế với kế hoạch và hành động khi lệch. Hãy định **trước** ngưỡng nào thì phải làm gì.\n\n> [!EXAMPLE] Ví dụ 2: Bảng điều khiển tuần 4 trên 8\n> **Mẫu đã phát:** kế hoạch 2.500, thực tế 2.450, đạt 98%. Giữ nguyên.\n> **Ngân sách đã chi:** kế hoạch 100 triệu đồng, thực tế 118 triệu đồng, vượt 18%. Ngưỡng cho phép là 10%, phải tìm nguyên nhân.\n> **Tỷ lệ dùng phiếu quay lại:** kế hoạch 12%, thực tế 6%. Chỉ đạt một nửa, phải sửa.\n> **Nguyên nhân tìm được:** phiếu chỉ dùng ở căng tin A, trong khi phần lớn mẫu phát ở sân thể thao.\n> **Hành động:** cho dùng phiếu ở ba điểm gần sân, cắt một buổi sự kiện để đưa ngân sách về mức.\n> **Không làm:** tăng số mẫu phát, vì khâu đó không có vấn đề.\n\n## 4. Công cụ số dùng trong thực hành\n\n- **Bảng tính:** nhập phiếu quan sát, đếm, vẽ biểu đồ.\n- **Biểu mẫu trực tuyến:** khảo sát trước và sau.\n- **Công cụ phân tích web và mạng xã hội:** lượt xem, nguồn truy cập, chuyển đổi.\n- **Thư viện quảng cáo công khai** của các nền tảng: xem quảng cáo một nhãn hàng đang chạy.\n- **Công cụ AI:** gợi ý câu hỏi, phân nhóm ý kiến. Bạn phải kiểm tra lại từng kết quả với dữ liệu gốc.\n\n## 5. Bảng đánh giá cho báo cáo tuần 12\n\nMỗi hoạt động một dòng, với các cột: hoạt động, thời gian và tần suất, công chúng, mục tiêu, chỉ số hiệu quả, bằng chứng, ưu điểm, nhược điểm, đề xuất. Từ bên ngoài, bạn **không biết** doanh số và ngân sách của nhãn hàng. Hãy ghi \"không có dữ liệu\" và nêu chỉ số bạn sẽ dùng nếu là người trong công ty. Đừng đoán số.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=CIWaHr9RmgU",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i09_art3",
      "moduleId": "imc_m09",
      "itemType": "ARTICLE",
      "title": "Bài 9.3: Truyền thông có trách nhiệm",
      "summary": "Bàn về trung thực, trẻ em, định kiến, quyền riêng tư, tuyên bố xanh và truyền thông vì xã hội.",
      "contentText": "> Câu hỏi của bài: **một viên kẹo có thể thay một đĩa rau không, và ai chịu trách nhiệm khi quảng cáo nói như vậy?**\n\nHọc xong bài này, bạn kiểm tra được một chiến dịch về mặt đạo đức và xã hội trước khi phát *(CLO2, CLO6)*.\n\n## 1. Vì sao phải bàn chuyện này?\n\nTruyền thông marketing có sức lan rộng. Nó giúp người ta biết lựa chọn tốt hơn, đi khám sớm hơn, đội mũ bảo hiểm nhiều hơn. Nó cũng có thể lừa dối, tạo mặc cảm và khuyến khích lãng phí. Người làm nghề chịu trách nhiệm về **tác động**, không chỉ về ý định.\n\n## 2. Sáu vấn đề hay gặp\n\n| Vấn đề | Ví dụ | Nguyên tắc |\n| :--- | :--- | :--- |\n| Sai sự thật, phóng đại | Hứa khỏi bệnh | Chỉ nói điều chứng minh được |\n| Giấu bản chất quảng cáo | Bài tài trợ không ghi rõ | Luôn cho người xem biết |\n| Trẻ em | Thúc ép trẻ đòi mua | Trẻ chưa đủ khả năng xét đoán, phải bảo vệ hơn |\n| Định kiến | Chỉ phụ nữ làm việc nhà | Thể hiện con người đa dạng, tôn trọng |\n| Quyền riêng tư | Dùng dữ liệu không xin phép | Đồng ý rõ ràng, đúng mục đích, cho phép rút lại |\n| Tuyên bố xanh mơ hồ | \"Thân thiện môi trường\" mà không giải thích | Nói cụ thể phần nào, bao nhiêu, ai kiểm chứng |\n\n> [!TIP] Góc nhìn Việt Nam\n> Vụ kẹo rau củ Kera là bài học lớn cho người làm truyền thông. Quảng cáo nói một viên kẹo **bằng một đĩa rau**. Nhãn ghi 28,13% bột rau củ, còn thực tế chỉ có 0,61% đến 0,75%. Ngày 19/11/2025, Tòa án nhân dân TP.HCM tuyên năm bị cáo phạm tội lừa dối khách hàng, mức án từ 2 năm đến 3 năm 3 tháng tù. Khoảng 56.000 khách đã mua, với số tiền hơn 17,5 tỷ đồng. Trong số bị cáo có người nổi tiếng tham gia quảng bá.\n> Nguồn: [Tạp chí Tòa án nhân dân, tháng 11/2025](https://tapchitoaan.vn/toa-an-nhan-dan-tp.hcm-tuyen-phat-hoa-hau-thuy-tien-quang-linh-vlog-2-nam-tu-ve-toi-%22lua-doi-khach-hang%2214466.html) và [VnEconomy](https://vneconomy.vn/vu-keo-kera-cac-kol-phong-dai-cong-dung-san-pham-de-lua-doi-khach-hang.htm)\n\nĐó là câu trả lời cho câu hỏi đầu bài: **không**, và trách nhiệm có thể thuộc về **mọi người tham gia**, từ nơi sản xuất, nơi bán đến người quảng bá.\n\n> [!EXAMPLE] Ví dụ 1: Kiểm tra lời quảng cáo bằng phép tính\n> **Lời quảng cáo giả định:** \"Mỗi viên bổ sung chất xơ cho cả ngày.\"\n> **Nhãn ghi:** một viên nặng 3 gam, chứa 1% chất xơ, tức 0,03 gam.\n> **Nhu cầu giả định trong bài** cho người lớn: 25 gam mỗi ngày.\n> **Số viên cần ăn:** 25 chia 0,03 = khoảng 833 viên.\n> **Kết luận:** lời quảng cáo sai, chỉ cần một phép chia là thấy. Người viết nội dung và người nhận quảng cáo đều có thể tự làm phép tính này trong một phút.\n\n## 3. Năm câu hỏi trước khi phát\n\n1. **Đúng không?** Từng câu có bằng chứng nào?\n2. **Rõ không?** Người bình thường có hiểu sai không?\n3. **Công bằng không?** Có lợi dụng nỗi sợ, trẻ em, người bệnh không?\n4. **Tôn trọng không?** Người bị nhắc đến có thấy bị xúc phạm không?\n5. **Công khai được không?** Nếu toàn bộ quá trình làm quảng cáo lên báo, bạn có ngại không?\n\nCó một câu trả lời \"không ổn\" thì dừng và sửa.\n\n> [!EXAMPLE] Ví dụ 2: Sửa một chiến dịch\n> **Bản đầu:** kem dưỡng da nói \"Da đen thì khó xin việc\", phát trong giờ phim thiếu nhi, kèm \"100% tự nhiên\".\n> **Lỗi:** gây mặc cảm và kỳ thị màu da, sai công chúng, khẳng định không có bằng chứng.\n> **Bản sửa:** \"Da khô vì máy lạnh? Dưỡng ẩm 8 giờ, đã thử trên 60 người.\" Phát trong khung giờ của người đi làm.\n> **Điều kiện:** có báo cáo của cuộc thử nghiệm và nêu rõ cách thử khi được hỏi.\n> **Kết quả:** vẫn bán được hàng mà không phải hạ thấp ai.\n\n## 4. Truyền thông vì xã hội\n\n**Tiếp thị xã hội** dùng công cụ marketing để thay đổi hành vi có ích cho người dân, như bỏ thuốc lá, phân loại rác, hiến máu. \"Khách hàng\" ở đây trả bằng thời gian, thói quen và sự ngại ngùng. Vì vậy phải giảm **cái giá** đó: đặt thùng rác đúng chỗ thường có tác dụng hơn thêm một áp phích kêu gọi.\n\nKhi doanh nghiệp làm chương trình vì cộng đồng, hãy chọn vấn đề gắn với việc kinh doanh của mình, làm lâu dài và công bố kết quả thật. Chi 100 triệu đồng cho hoạt động rồi chi 900 triệu đồng để quảng cáo về hoạt động đó thì công chúng sẽ nghi ngờ.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Coi hợp pháp là đủ.** Có điều không bị cấm nhưng vẫn gây hại.\n> **Đổ hết trách nhiệm cho người có ảnh hưởng.** Doanh nghiệp và các bên tham gia đều có trách nhiệm.\n> **Lấy số đơn của nền tảng làm phần tăng thêm.** Cần nhóm đối chứng.\n> **Báo cáo chỉ khen.** Người đọc cần cả nhược điểm và đề xuất.\n> **Đoán số liệu nội bộ của doanh nghiệp.** Không biết thì ghi là không có dữ liệu.\n\n## Bài tập và tự kiểm tra cuối chương\n\n1. Nhóm thấy quảng cáo có 5.000 người, 250 người mua. Nhóm đối chứng 5.000 người, 175 người mua. Chi phí 9 triệu đồng. Chi phí mỗi đơn tăng thêm là bao nhiêu?\n2. Quan sát 12 điểm chạm, có 9 điểm nói cùng một ý. Tỷ lệ nhất quán là bao nhiêu?\n3. Tìm một quảng cáo có từ \"xanh\" hoặc \"tự nhiên\". Nó có nói rõ phần nào, bao nhiêu, ai kiểm chứng không?\n\n*Đáp án: (1) 250 − 175 = 75 đơn, 9 triệu chia 75 = 120.000 đồng. (2) 9 chia 12 = 75%. (3) Câu mở, hãy dùng năm câu hỏi trước khi phát.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Launch! Advertising and Promotion in Real Time, chương 3: quảng cáo và xã hội](https://saylordotorg.github.io/text_launch-advertising-and-promotion-in-real-time/s06-advertising-and-society.html).\n- [Launch! Advertising and Promotion in Real Time, chương 14: đo hiệu quả](https://saylordotorg.github.io/text_launch-advertising-and-promotion-in-real-time/s17-roi-msnbc-com-decides-if-the-c.html).",
      "config": {},
      "estimatedMinutes": 26,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i09_fc",
      "moduleId": "imc_m09",
      "itemType": "FLASHCARDS",
      "title": "Flashcards phần Thực hành: Thực hành và đánh giá IMC (7 thẻ)",
      "summary": "Ghi nhớ phiếu quan sát, bốn tầng đo lường, nhóm đối chứng và năm câu hỏi đạo đức.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "imc_fc09_1",
            "front": "Vì sao phải tách mô tả với nhận xét?",
            "back": "Để người đọc kiểm tra được bằng chứng và biết đâu là ý kiến của bạn."
          },
          {
            "id": "imc_fc09_2",
            "front": "Tỷ lệ nhất quán về thông điệp tính thế nào?",
            "back": "Số điểm chạm nói cùng ý chính chia cho tổng số điểm chạm đã quan sát."
          },
          {
            "id": "imc_fc09_3",
            "front": "Bốn tầng đo lường?",
            "back": "Đầu ra, tiếp nhận, thay đổi và kinh doanh."
          },
          {
            "id": "imc_fc09_4",
            "front": "Nhóm đối chứng dùng để làm gì?",
            "back": "Cho biết bao nhiêu khách vẫn mua dù không thấy quảng cáo, từ đó tính phần tăng thêm."
          },
          {
            "id": "imc_fc09_5",
            "front": "Điều khiển chương trình là gì?",
            "back": "So thực tế với kế hoạch và hành động khi lệch quá ngưỡng đã định trước."
          },
          {
            "id": "imc_fc09_6",
            "front": "Năm câu hỏi trước khi phát một quảng cáo?",
            "back": "Đúng không, rõ không, công bằng không, tôn trọng không, công khai được không."
          },
          {
            "id": "imc_fc09_7",
            "front": "Tiếp thị xã hội là gì?",
            "back": "Dùng công cụ marketing để thay đổi hành vi có ích cho người dân và cộng đồng."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i09_quiz",
      "moduleId": "imc_m09",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz phần Thực hành: Thực hành và đánh giá IMC (8 câu • 15 phút)",
      "summary": "Kiểm tra quan sát, đo lường, điều khiển và trách nhiệm xã hội.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "imc_q09_1",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là mô tả, không phải nhận xét?",
            "options": [
              {
                "id": "a",
                "text": "Nhân viên có vẻ không thích khách"
              },
              {
                "id": "b",
                "text": "Cửa hàng trông kém sang"
              },
              {
                "id": "c",
                "text": "Nhân viên chào khách sau 3 phút"
              },
              {
                "id": "d",
                "text": "Khuyến mãi này chán"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mô tả là điều người khác có thể kiểm tra lại, như số phút.",
            "difficulty": "Nhận biết",
            "chapterCategory": "phần Thực hành"
          },
          {
            "id": "imc_q09_2",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm quan sát 15 điểm chạm, 12 điểm nói cùng ý chính. Tỷ lệ nhất quán là:",
            "options": [
              {
                "id": "a",
                "text": "80%"
              },
              {
                "id": "b",
                "text": "75%"
              },
              {
                "id": "c",
                "text": "60%"
              },
              {
                "id": "d",
                "text": "12%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "12 chia 15 = 80%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "phần Thực hành"
          },
          {
            "id": "imc_q09_3",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm thấy quảng cáo có 8.000 người, 320 người mua. Nhóm đối chứng 8.000 người, 240 người mua. Chi phí 12 triệu đồng. Chi phí mỗi đơn tăng thêm là:",
            "options": [
              {
                "id": "a",
                "text": "37.500 đồng"
              },
              {
                "id": "b",
                "text": "50.000 đồng"
              },
              {
                "id": "c",
                "text": "21.429 đồng"
              },
              {
                "id": "d",
                "text": "150.000 đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "320 − 240 = 80 đơn. 12 triệu chia 80 = 150.000 đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "phần Thực hành"
          },
          {
            "id": "imc_q09_4",
            "type": "SINGLE_CHOICE",
            "content": "Báo cáo chỉ có số bài đăng và số lượt hiển thị. Báo cáo đang dừng ở tầng nào?",
            "options": [
              {
                "id": "a",
                "text": "Thay đổi và kinh doanh"
              },
              {
                "id": "b",
                "text": "Đầu ra và tiếp nhận"
              },
              {
                "id": "c",
                "text": "Chỉ tầng kinh doanh"
              },
              {
                "id": "d",
                "text": "Cả bốn tầng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chưa có thông tin nào về việc khách nghĩ hoặc làm khác đi, hay lợi nhuận.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "phần Thực hành"
          },
          {
            "id": "imc_q09_5",
            "type": "SINGLE_CHOICE",
            "content": "Tuần 4, số mẫu phát đạt 98% kế hoạch nhưng tỷ lệ dùng phiếu quay lại chỉ đạt một nửa. Nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Phát thêm mẫu"
              },
              {
                "id": "b",
                "text": "Chờ đến khi hết chiến dịch"
              },
              {
                "id": "c",
                "text": "Tìm lý do khách không dùng phiếu và sửa điều kiện dùng"
              },
              {
                "id": "d",
                "text": "Bỏ chỉ số này khỏi báo cáo"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Khâu phát mẫu không có vấn đề. Cần sửa đúng khâu bị lệch.",
            "difficulty": "Vận dụng",
            "chapterCategory": "phần Thực hành"
          },
          {
            "id": "imc_q09_6",
            "type": "SINGLE_CHOICE",
            "content": "Bạn muốn đưa ảnh chụp trong cửa hàng vào bài. Cách làm nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Xin phép, che mặt và thông tin cá nhân của người trong ảnh"
              },
              {
                "id": "b",
                "text": "Đăng nguyên ảnh vì cửa hàng là nơi công cộng"
              },
              {
                "id": "c",
                "text": "Ghi tên nhân viên để tăng độ tin cậy"
              },
              {
                "id": "d",
                "text": "Chụp lén để có hình tự nhiên"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Người trong ảnh có quyền riêng tư. Bài học thuật vẫn phải tôn trọng quyền này.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "phần Thực hành"
          },
          {
            "id": "imc_q09_7",
            "type": "SINGLE_CHOICE",
            "content": "Sau các vụ quảng cáo sai sự thật, khách nghi ngờ lời của người nổi tiếng hơn. Kế hoạch IMC nên đổi thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Thuê thêm nhiều người nổi tiếng"
              },
              {
                "id": "b",
                "text": "Bỏ mọi quảng cáo"
              },
              {
                "id": "c",
                "text": "Nói mạnh hơn để át nghi ngờ"
              },
              {
                "id": "d",
                "text": "Tăng bằng chứng kiểm chứng được và ghi rõ nội dung tài trợ"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Môi trường xã hội thay đổi thì cách tạo lòng tin cũng phải thay đổi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "phần Thực hành"
          },
          {
            "id": "imc_q09_8",
            "type": "SINGLE_CHOICE",
            "content": "Bao bì ghi \"thân thiện môi trường\" nhưng không giải thích. Cách sửa tốt nhất là:",
            "options": [
              {
                "id": "a",
                "text": "Thêm hình chiếc lá"
              },
              {
                "id": "b",
                "text": "Ghi \"vỏ chai làm từ 50% nhựa tái chế\" nếu có chứng nhận"
              },
              {
                "id": "c",
                "text": "Đổi thành \"siêu xanh\""
              },
              {
                "id": "d",
                "text": "Chuyển câu đó lên trang web"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tuyên bố xanh phải cụ thể và kiểm chứng được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "phần Thực hành"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i09_assign1",
      "moduleId": "imc_m09",
      "itemType": "ASSIGNMENT",
      "title": "Hồ sơ thực hành 1: Quảng cáo và PR của một sản phẩm",
      "summary": "Khảo sát ít nhất 6 quảng cáo và 3 hoạt động PR có thật, chấm theo rubric thực hành của đề cương.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Quan sát, bằng chứng và lập luận phải do bạn làm. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu\n\nTuần 7 và 8, bạn chọn **một sản phẩm có thật** và khảo sát hoạt động **quảng cáo** và **PR** của nó *(CLO2, CLO4, CLO6)*. Có thể làm một mình hoặc theo nhóm 2 đến 5 người.\n\n**Phần A: Quảng cáo (tuần 7)**\n\n1. Ghi nhận ít nhất **6 quảng cáo** trên ít nhất 3 loại phương tiện: truyền hình, biển hiệu, mạng xã hội, ngoài trời.\n2. Viết lại thông điệp chính của mỗi quảng cáo bằng một câu.\n3. Nêu 2 điểm mạnh, 2 điểm yếu, mỗi điểm có bằng chứng.\n4. Tính tỷ lệ nhất quán về thông điệp.\n\n**Phần B: PR (tuần 8)**\n\n1. Tìm ít nhất **3 hoạt động PR** trong 12 tháng gần đây, ghi nguồn và ngày.\n2. Nêu mục tiêu mà bạn suy ra và công chúng của từng hoạt động.\n3. Nhận xét tác động đến hình ảnh thương hiệu, dựa trên bình luận hoặc tin bài có thật.\n4. Đề xuất 1 hoạt động PR hợp với thương hiệu, có mục tiêu đo được.\n\n**Phần C: Bài học** (150 đến 200 chữ): điều gì làm bạn bất ngờ, lần sau bạn sẽ thu thập thông tin khác đi thế nào.\n\n**Trước khi nộp, hãy tự kiểm tra:** ảnh có ngày và nơi chụp chưa, có mặt người lạ không, phần mô tả có tách khỏi nhận xét không.\n\n**Cách nộp:** dán đường dẫn hồ sơ và bảng quan sát (cho phép xem), kèm tóm tắt 200 chữ.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Tác phong nghiêm túc",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Nộp đúng hạn, đủ phần việc, tôn trọng nơi khảo sát và người được quan sát."
          },
          {
            "criterion": "Thái độ tích cực",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Chủ động đi quan sát nhiều lần, nhiều nơi và nhiều kênh, không làm cho đủ số lượng."
          },
          {
            "criterion": "Phương pháp thu thập thông tin",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Bằng chứng có ngày, nơi ghi nhận và nguồn, mô tả tách khỏi nhận xét, phép tính đúng."
          },
          {
            "criterion": "Bài học kinh nghiệm",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Rút ra điều cụ thể từ bằng chứng, có đề xuất và nêu cách làm tốt hơn lần sau."
          }
        ]
      },
      "estimatedMinutes": 90,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i09_assign2",
      "moduleId": "imc_m09",
      "itemType": "ASSIGNMENT",
      "title": "Hồ sơ thực hành 2: Xúc tiến, bán hàng và marketing trực tiếp",
      "summary": "Khảo sát khuyến mãi, điểm bán và tin nhắn, email của cùng sản phẩm, chấm theo rubric thực hành của đề cương.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Quan sát, bằng chứng và lập luận phải do bạn làm. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu\n\nTuần 9 đến 11, bạn tiếp tục với **sản phẩm đã chọn** và khảo sát ba công cụ còn lại *(CLO2, CLO4, CLO5, CLO6)*.\n\n**Phần A: Xúc tiến bán hàng (tuần 9)**\n\n1. Ghi nhận ít nhất **2 chương trình**: hình thức, đối tượng, điều kiện, thời gian.\n2. Với một chương trình, giả định lãi góp rồi tính tỷ lệ phải bán thêm để hòa vốn. Ghi rõ số nào là giả định.\n\n**Phần B: Bán hàng trực tiếp (tuần 10)**\n\n1. Đến điểm bán ít nhất **3 lần**, khác ngày và khác giờ.\n2. Ghi lại cách chào, câu hỏi, công cụ hỗ trợ và cách xử lý băn khoăn. Không ghi tên nhân viên.\n3. So sánh lời nhân viên với thông điệp quảng cáo.\n\n**Phần C: Marketing trực tiếp (tuần 11)**\n\n1. Đăng ký nhận tin và lưu ít nhất **5 email, tin nhắn hoặc catalogue**.\n2. Phân tích tiêu đề, lời đề nghị, lời kêu gọi hành động, tần suất, cách từ chối nhận tin.\n3. Viết lại một tin cho tốt hơn và giải thích bạn sẽ thử nghiệm A/B thế nào.\n\n**Phần D: Bài học** (150 đến 200 chữ).\n\n**Trước khi nộp, hãy tự kiểm tra:** đã che số điện thoại, email, mã khách hàng chưa, số giả định đã được đánh dấu chưa.\n\n**Cách nộp:** dán đường dẫn hồ sơ và bảng tính (cho phép xem), kèm tóm tắt 200 chữ.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Tác phong nghiêm túc",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Nộp đúng hạn, đủ phần việc, tôn trọng nơi khảo sát và người được quan sát."
          },
          {
            "criterion": "Thái độ tích cực",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Chủ động đi quan sát nhiều lần, nhiều nơi và nhiều kênh, không làm cho đủ số lượng."
          },
          {
            "criterion": "Phương pháp thu thập thông tin",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Bằng chứng có ngày, nơi ghi nhận và nguồn, mô tả tách khỏi nhận xét, phép tính đúng."
          },
          {
            "criterion": "Bài học kinh nghiệm",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Rút ra điều cụ thể từ bằng chứng, có đề xuất và nêu cách làm tốt hơn lần sau."
          }
        ]
      },
      "estimatedMinutes": 90,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i09_essay",
      "moduleId": "imc_m09",
      "itemType": "ASSIGNMENT",
      "title": "Tiểu luận nhóm (50%): Đánh giá và đề xuất chương trình IMC",
      "summary": "Đánh giá chương trình IMC hiện tại và lập kế hoạch 3 tháng cho một sản phẩm, chấm theo rubric tiểu luận của đề cương.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Quan sát, bằng chứng và lập luận phải do bạn làm. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu\n\nNhóm 3 đến 5 người viết tiểu luận 4.000 đến 5.000 chữ: **đánh giá chương trình IMC của một sản phẩm và đề xuất kế hoạch cho 3 tháng tới** *(CLO1, CLO2, CLO3, CLO4, CLO5, CLO6)*. Hãy dùng lại bằng chứng từ hai hồ sơ thực hành.\n\n**Cấu trúc đề nghị:**\n\n1. **Mở đầu:** sản phẩm, vấn đề truyền thông chính, câu trả lời ngắn của nhóm.\n2. **Môi trường và công chúng:** ba xu hướng vĩ mô hoặc vi mô và tác động của chúng, chân dung công chúng, câu định vị.\n3. **Đánh giá chương trình hiện tại:** bảng gồm hoạt động, thời gian và tần suất, công chúng, chỉ số hiệu quả, bằng chứng, ưu điểm, nhược điểm. Nhận xét theo bốn dấu hiệu 4C.\n4. **Kế hoạch đề xuất:** mục tiêu có mức ban đầu và mức cần đạt, ý tưởng lớn, bản tóm tắt sáng tạo một trang, bảng nhiệm vụ và điểm chạm, lịch, ngân sách theo mục tiêu và nhiệm vụ.\n5. **Đo lường và điều khiển:** chỉ số cho bốn tầng, cách đo phần tăng thêm, ngưỡng phải điều chỉnh.\n6. **Kết luận:** điều kiện để kế hoạch thành công, giới hạn của bài, kiểm tra pháp luật và đạo đức bằng năm câu hỏi trước khi phát.\n\nDùng ít nhất 8 nguồn, trong đó có 3 sách hoặc bài báo học thuật và 1 văn bản pháp luật còn hiệu lực. Trích dẫn theo APA 7. Hãy mở từng nguồn để chắc rằng nó tồn tại và nói đúng điều bạn viết.\n\n**Phụ lục bắt buộc:** phiếu quan sát, bảng tính ngân sách và bảng phân công công việc của nhóm.\n\n**Cách nộp:** dán đường dẫn tài liệu và bảng tính (cho phép xem), kèm tóm tắt 200 chữ.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Cấu trúc hợp lý",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đủ sáu phần, cân đối và nối nhau hợp lý."
          },
          {
            "criterion": "Các nội dung thành phần",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Phân tích môi trường, đánh giá năm công cụ, kế hoạch, ngân sách và chỉ số đầy đủ, đúng khái niệm, tính đúng."
          },
          {
            "criterion": "Lập luận",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Nhận xét và đề xuất đi từ bằng chứng, có so sánh phương án và trả lời ý phản biện."
          },
          {
            "criterion": "Kết luận",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Khuyến nghị cụ thể, nêu điều kiện áp dụng, giới hạn, pháp luật và đạo đức."
          },
          {
            "criterion": "Hình thức trình bày",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Văn phong rõ, trích dẫn APA 7 đúng, nguồn có thật, có đủ phụ lục."
          }
        ]
      },
      "estimatedMinutes": 180,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_imc_077276",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T12:00:00Z",
      "updatedAt": "2026-12-25T12:00:00Z",
      "id": "imc_i09_final_quiz",
      "moduleId": "imc_m09",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Truyền thông Marketing tích hợp (16 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi nộp tiểu luận.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "imc_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Dấu hiệu nào cho thấy một chương trình truyền thông đã được tích hợp?",
            "options": [
              {
                "id": "a",
                "text": "Có mặt trên ít nhất mười kênh"
              },
              {
                "id": "b",
                "text": "Mọi mẫu quảng cáo giống hệt nhau"
              },
              {
                "id": "c",
                "text": "Các công cụ khác nhau cùng dẫn đến một ý chính"
              },
              {
                "id": "d",
                "text": "Ngân sách lớn hơn năm trước"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tích hợp là phối hợp theo một ý. Số kênh và số tiền không nói lên điều đó.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "imc_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Khách mua một món hàng rẻ, ít suy nghĩ. Con đường thuyết phục nào hợp hơn?",
            "options": [
              {
                "id": "a",
                "text": "Con đường trung tâm với bảng số liệu dài"
              },
              {
                "id": "b",
                "text": "Con đường ngoại vi với hình ảnh vui, dễ nhớ"
              },
              {
                "id": "c",
                "text": "Thư giải thích kỹ thuật"
              },
              {
                "id": "d",
                "text": "Buổi tư vấn riêng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mức quan tâm thấp thì khách dựa vào dấu hiệu đơn giản như hình ảnh, âm nhạc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "imc_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Kế hoạch phủ 45% công chúng, tần suất 6 lần, chi phí 810 triệu đồng. Chi phí cho 1 điểm GRP là:",
            "options": [
              {
                "id": "a",
                "text": "3 triệu đồng"
              },
              {
                "id": "b",
                "text": "18 triệu đồng"
              },
              {
                "id": "c",
                "text": "135 triệu đồng"
              },
              {
                "id": "d",
                "text": "1,8 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "GRP = 45 × 6 = 270. 810 chia 270 = 3 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "imc_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Giá 80 nghìn đồng, chi phí biến đổi 48 nghìn đồng, giảm giá 8 nghìn đồng. Phải bán thêm bao nhiêu phần trăm để giữ lãi góp?",
            "options": [
              {
                "id": "a",
                "text": "10%"
              },
              {
                "id": "b",
                "text": "25%"
              },
              {
                "id": "c",
                "text": "20%"
              },
              {
                "id": "d",
                "text": "33,3%"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Lãi góp cũ 32, mới 24. 8 chia 24 = 33,3%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "imc_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Từ 15/02/2026, video quảng cáo trên mạng phải tắt được sau tối đa 5 giây. Nhóm sáng tạo nên đổi điều gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Kéo dài video để bù"
              },
              {
                "id": "b",
                "text": "Làm nút tắt khó thấy"
              },
              {
                "id": "c",
                "text": "Đưa thương hiệu và ý chính vào vài giây đầu"
              },
              {
                "id": "d",
                "text": "Chuyển hết sang tờ rơi"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Người xem có thể rời đi sớm, nên phần đầu phải mang được ý chính.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "imc_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Phần lớn khách mục tiêu chuyển sang tìm sản phẩm bằng điện thoại vào buổi tối. Tác động đến IMC là gì?",
            "options": [
              {
                "id": "a",
                "text": "Ưu tiên trang di động nhanh và lịch chạy buổi tối"
              },
              {
                "id": "b",
                "text": "Bỏ mọi hoạt động tại cửa hàng"
              },
              {
                "id": "c",
                "text": "Chỉ cần đổi logo"
              },
              {
                "id": "d",
                "text": "Không cần thay đổi gì"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hành vi của khách là yếu tố vi mô, ảnh hưởng đến chọn kênh và thời điểm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "imc_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát: 70% biết thương hiệu, 60% trong số đó hiểu đúng công dụng, nhưng chỉ 5% đã thử vì ngại rủi ro. Chiến lược nào hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Tăng quảng cáo nhận biết"
              },
              {
                "id": "b",
                "text": "Đổi tên sản phẩm"
              },
              {
                "id": "c",
                "text": "Tài trợ một chương trình truyền hình"
              },
              {
                "id": "d",
                "text": "Cho dùng thử kèm cam kết hoàn tiền"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Rào cản nằm ở bước dùng thử. Mẫu thử và cam kết hoàn tiền làm giảm rủi ro.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "imc_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Mục tiêu có 4.000 người dùng thử. Tổng chi phí các nhiệm vụ là 150 triệu đồng, dự phòng 10%. Chi phí mỗi người dùng thử là:",
            "options": [
              {
                "id": "a",
                "text": "37.500 đồng"
              },
              {
                "id": "b",
                "text": "41.250 đồng"
              },
              {
                "id": "c",
                "text": "26.667 đồng"
              },
              {
                "id": "d",
                "text": "45.000 đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "150 + 15 = 165 triệu đồng. 165 triệu chia 4.000 = 41.250 đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "imc_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Trong bảng nhiệm vụ, mỗi điểm chạm cần được gắn với điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Một màu sắc riêng"
              },
              {
                "id": "b",
                "text": "Một người nổi tiếng"
              },
              {
                "id": "c",
                "text": "Một rào cản của khách, một nhiệm vụ và một số đo"
              },
              {
                "id": "d",
                "text": "Một mức giảm giá"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nhờ vậy mỗi công cụ có lý do tồn tại và đo được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "imc_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Doanh nghiệp bán máy lọc khí cho trường học, giá cao, cần tư vấn lắp đặt. Bộ công cụ nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Bán hàng cá nhân, nội dung chuyên môn và ngày dùng thử tại trường"
              },
              {
                "id": "b",
                "text": "Phiếu giảm giá phát ở ngã tư"
              },
              {
                "id": "c",
                "text": "Trò chơi trúng thưởng trên mạng xã hội"
              },
              {
                "id": "d",
                "text": "Quảng cáo truyền hình giờ vàng toàn quốc"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Người mua là tổ chức, sản phẩm đắt và cần tư vấn, nên cần gặp trực tiếp và bằng chứng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "imc_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Phòng quảng cáo và cửa hàng nói hai thông điệp khác nhau. Việc phối hợp nào giải quyết đúng gốc?",
            "options": [
              {
                "id": "a",
                "text": "Mỗi bên tự báo cáo cuối quý"
              },
              {
                "id": "b",
                "text": "Dùng chung một bảng làm việc và một tài liệu thông điệp"
              },
              {
                "id": "c",
                "text": "Tăng ngân sách cho cả hai"
              },
              {
                "id": "d",
                "text": "Đổi trưởng cửa hàng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hai bên cần nhìn vào cùng một nguồn trước khi triển khai.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "imc_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Email gửi 5.000 người có 200 lượt bấm và 16 đơn. Tỷ lệ chuyển đổi tính trên số lượt bấm là:",
            "options": [
              {
                "id": "a",
                "text": "0,32%"
              },
              {
                "id": "b",
                "text": "4%"
              },
              {
                "id": "c",
                "text": "12,5%"
              },
              {
                "id": "d",
                "text": "8%"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "16 chia 200 = 8%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "imc_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Bạn muốn biết quảng cáo trên mạng tạo ra bao nhiêu đơn tăng thêm. Cách nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Cộng số đơn mà từng nền tảng báo cáo"
              },
              {
                "id": "b",
                "text": "Đếm lượt thích và chia sẻ"
              },
              {
                "id": "c",
                "text": "So nhóm thấy quảng cáo với nhóm đối chứng được chia ngẫu nhiên"
              },
              {
                "id": "d",
                "text": "Hỏi ý kiến của nhóm thiết kế"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nhóm đối chứng cho biết bao nhiêu khách vẫn mua khi không có quảng cáo.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "imc_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Hai đường dẫn có thẻ nguồn khác nhau. Kênh A tốn 6 triệu đồng, có 60 đơn. Kênh B tốn 4 triệu đồng, có 50 đơn. Kênh nào rẻ hơn cho mỗi đơn?",
            "options": [
              {
                "id": "a",
                "text": "Kênh A, 100.000 đồng"
              },
              {
                "id": "b",
                "text": "Kênh B, 80.000 đồng"
              },
              {
                "id": "c",
                "text": "Hai kênh bằng nhau"
              },
              {
                "id": "d",
                "text": "Kênh B, 125.000 đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "A là 6 triệu chia 60 = 100.000 đồng. B là 4 triệu chia 50 = 80.000 đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "imc_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Người có ảnh hưởng được mời quảng cáo thực phẩm chức năng nhưng chưa từng dùng và chưa thấy giấy tờ. Nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Nhận, vì doanh nghiệp chịu trách nhiệm"
              },
              {
                "id": "b",
                "text": "Nhận, nhưng không ghi là quảng cáo"
              },
              {
                "id": "c",
                "text": "Nhờ người khác đăng thay"
              },
              {
                "id": "d",
                "text": "Từ chối cho đến khi kiểm tra giấy tờ và hiểu rõ sản phẩm"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Luật và đạo đức nghề đều yêu cầu hiểu rõ sản phẩm và cho người xem biết đó là quảng cáo.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "imc_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Bạn dùng AI để viết phần phân tích trong báo cáo và nó nêu một số liệu không có nguồn. Cách xử lý đúng là:",
            "options": [
              {
                "id": "a",
                "text": "Tìm nguồn gốc để kiểm chứng, không tìm được thì bỏ"
              },
              {
                "id": "b",
                "text": "Giữ lại vì AI thường đúng"
              },
              {
                "id": "c",
                "text": "Ghi nguồn là \"internet\""
              },
              {
                "id": "d",
                "text": "Đổi số một chút cho khác"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bạn chịu trách nhiệm về mọi số liệu trong bài. Số không kiểm chứng được thì không dùng.",
            "difficulty": "Thông hiểu",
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
      "id": "imc_ann_welcome",
      "classId": "public_lms_imc_077276",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Truyền thông Marketing tích hợp (077276)!",
      "content": "Khóa học có 8 chương và 6 tuần thực hành, bám theo đề cương 077276, số liệu và luật cập nhật đến tháng 12/2026. Bạn chỉ cần biết các phép tính cơ bản và cách dùng bảng tính. Hãy bắt đầu với bài hướng dẫn học 12 tuần, chọn một sản phẩm để theo suốt khóa, rồi vào Chương 1. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-25T12:00:00Z"
    }
  ]
}
IMC_SEED_JSON;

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
