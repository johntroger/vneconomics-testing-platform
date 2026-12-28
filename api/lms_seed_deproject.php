<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Đề án ngành Kinh tế số (079780)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/digitalEconomicsProjectLmsSeed.ts (7 modules, 49 published items).
 */

function ensureDigitalEconomicsProjectFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_deproject_079780';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['depj_i06_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'DEPJ_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_deproject_079780",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "079780",
    "title": "Đề án ngành Kinh tế số (079780) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 079780 (2 tín chỉ, 9 tuần). Gồm 30 bài giảng ngắn, 30 video, 51 flashcard, 68 câu trắc nghiệm, 3 bài tập và 4 tệp dữ liệu. Bạn theo bốn sinh viên làm đề án cho hợp tác xã rau hư cấu Suối Mây: chọn đề tài, học từ bốn nước, khảo sát 240 người, tính hòa vốn, đo tác động, dự báo, lập kế hoạch, so phương án, viết báo cáo và bảo vệ. Mỗi bài mở bằng một câu hỏi đời thường, có tình huống và phép tính làm lại được.",
    "semester": "2 Tín chỉ • 100 giờ • Miễn phí",
    "joinCode": "DEPJ01",
    "coverTheme": "ocean-indigo",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "15 giờ lý thuyết + 30 giờ thực hành + 55 giờ tự học (Tổng 100 giờ • 2 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K2): Phân tích được xu hướng công nghệ trong hoạt động quản trị doanh nghiệp.",
        "CLO2 (K3): Đánh giá được hoạt động quản trị và kinh doanh số của doanh nghiệp và hệ sinh thái của kinh tế số trong doanh nghiệp.",
        "CLO3 (K4): Xây dựng được chiến lược kinh doanh số cho doanh nghiệp trên cơ sở luôn quan tâm đến bảo vệ môi trường, phục vụ cộng đồng và phát triển xã hội.",
        "CLO4 (S2): Phối hợp làm việc nhóm hiệu quả, có kế hoạch rõ ràng, theo tiến độ và khoa học.",
        "CLO5 (A2): Thích ứng tốt trong môi trường kinh doanh số nhiều biến động; có định hướng tương lai rõ ràng, động cơ khởi nghiệp, đổi mới sáng tạo và học tập suốt đời."
      ],
      "gradingWeights": {
        "quizPercent": 20,
        "assignmentPercent": 60,
        "completionPercent": 20
      },
      "certificateEnabled": true,
      "certificateMinCompletion": 80,
      "certificateMinScore10": 4,
      "weeklySchedule": [
        {
          "week": "Tuần 1 (10g)",
          "topic": "Chương 1: Tổng quan về kinh tế số và chọn đề tài",
          "activity": "Trên lớp. Bài 1.1 đến 1.5. Quiz, lập nhóm và chọn đề tài."
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Kinh nghiệm phát triển kinh tế số của một số quốc gia",
          "activity": "Trên lớp. Bài 2.1 đến 2.5. Quiz và bảng tổng hợp nguồn."
        },
        {
          "week": "Tuần 3 (10g)",
          "topic": "Chương 3: Mô hình kinh tế số và tính khả thi",
          "activity": "Trên lớp. Bài 3.1 đến 3.3. Vẽ khung kinh doanh và mô hình nghiên cứu."
        },
        {
          "week": "Tuần 4 (10g)",
          "topic": "Chương 3: Mô hình kinh tế số và tính khả thi",
          "activity": "Trên lớp. Bài 3.4 đến 3.6. Quiz, khảo sát và bảng tính hòa vốn."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 4: Đánh giá tác động của ngành CNTT và truyền thông",
          "activity": "Trên lớp. Bài 4.1 đến 4.4. Quiz và tính khác biệt kép."
        },
        {
          "week": "Tuần 6 (10g)",
          "topic": "Chương 5: Dự báo kinh tế số và lập kế hoạch đề án",
          "activity": "Trên lớp. Bài 5.1 đến 5.3. Lập ba kịch bản và tính NPV."
        },
        {
          "week": "Tuần 7 (10g)",
          "topic": "Chương 5: Dự báo kinh tế số và lập kế hoạch đề án",
          "activity": "Trên lớp. Bài 5.4 đến 5.5. Quiz, kế hoạch và bảng rủi ro."
        },
        {
          "week": "Tuần 8 (12g)",
          "topic": "Chương 6: Đề xuất phát triển kinh tế số và bảo vệ đề án",
          "activity": "Trên lớp. Bài 6.1 đến 6.5. Quiz, viết và sửa báo cáo, tập bảo vệ."
        },
        {
          "week": "Tuần 9 (8g)",
          "topic": "Bảo vệ và tổng kết",
          "activity": "Trên lớp. Bảo vệ đề án ở Bài tập 2 (20%), nộp hồ sơ Bài tập 1 (30%) và báo cáo (50%), làm đề tổng hợp."
        }
      ],
      "capstoneScenario": {
        "title": "Một đề án thật, từ câu hỏi đầu tiên tới buổi bảo vệ",
        "description": "Nhóm bạn chọn một doanh nghiệp, một ý tưởng khởi nghiệp hoặc một chính sách, rồi đi qua đủ các bước mà nhóm Vy đã đi với hợp tác xã Suối Mây: khảo sát, tính khả thi, dự báo, kế hoạch, đề xuất và bảo vệ.",
        "deliverables": [
          "Hồ sơ đề án của nhóm (Tuần 1 đến 9)",
          "Bảo vệ đề án 15 phút (Tuần 9)",
          "Báo cáo đề án 5.000 đến 7.000 từ (Tuần 9)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Khảo sát 240 người về giỏ rau (CSV)",
          "url": "https://staging-store.vneconomics.com/assets/depj01/survey.csv",
          "category": "Dữ liệu thực hành"
        },
        {
          "name": "Tỷ trọng kinh tế số trong GDP, 2021 đến 2025, Cục Thống kê",
          "url": "https://www.nso.gov.vn/tin-tuc-thong-ke/2026/01/thong-cao-bao-chi-ty-trong-gia-tri-tang-them-cua-kinh-te-so-trong-gdp-grdp-giai-doan-2021-2025/",
          "category": "Nghiên cứu và số liệu"
        },
        {
          "name": "Luật Chuyển đổi số 148/2025/QH15",
          "url": "https://thuvienphapluat.vn/van-ban/Cong-nghe-thong-tin/Luat-Chuyen-doi-so-2025-so-148-2025-QH15-675262.aspx",
          "category": "Luật và chính sách"
        },
        {
          "name": "Chương trình phát triển kinh tế số và xã hội số 2026 đến 2030, Báo Đầu tư",
          "url": "https://baodautu.vn/phe-duyet-chuong-trinh-phat-trien-kinh-te-so-va-xa-hoi-so-giai-doan-2026---2030-d619109.html",
          "category": "Luật và chính sách"
        },
        {
          "name": "CSIRO: thay đổi công nghệ ở Việt Nam (tiếng Anh)",
          "url": "https://research.csiro.au/aus4innovation/wp-content/uploads/sites/578/2025/05/1.-VietnamTechnologicalChangeSummary-updated_ENG.pdf",
          "category": "Nghiên cứu và số liệu"
        },
        {
          "name": "UNCTAD: Báo cáo Kinh tế số 2024, thông cáo (tiếng Anh)",
          "url": "https://unctad.org/system/files/information-document/PR24018_en_DER24.pdf",
          "category": "Nghiên cứu và số liệu"
        },
        {
          "name": "Cẩm nang đo lường thương mại số (tiếng Anh)",
          "url": "https://unctad.org/system/files/official-document/dtlecdc2023d8_en.pdf",
          "category": "Học liệu mở"
        },
        {
          "name": "Estonia số: các con số chính (tiếng Anh)",
          "url": "https://e-estonia.com/facts/",
          "category": "Học liệu mở"
        }
      ]
    },
    "createdAt": "2026-12-28T12:00:00Z",
    "updatedAt": "2026-12-28T12:00:00Z"
  },
  "modules": [
    {
      "id": "depj_m00",
      "classId": "public_lms_deproject_079780",
      "title": "Tổng quan & Định hướng học tập (079780)",
      "description": "Lộ trình 9 tuần (100 giờ), giáo trình, dữ liệu Suối Mây và cách đánh giá.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "depj_m01",
      "classId": "public_lms_deproject_079780",
      "title": "Chương 1: Tổng quan về kinh tế số và chọn đề tài",
      "description": "Tuần 1 • CLO1 đến CLO5 • Định nghĩa, cách đo, chính sách công nghệ, hệ sinh thái và đề cương sơ bộ",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "depj_m02",
      "classId": "public_lms_deproject_079780",
      "title": "Chương 2: Kinh nghiệm phát triển kinh tế số của một số quốc gia",
      "description": "Tuần 2 • CLO1 đến CLO5 • So sánh quốc tế, bốn nước, bài học mang về, tìm và kiểm tra nguồn",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "depj_m03",
      "classId": "public_lms_deproject_079780",
      "title": "Chương 3: Mô hình kinh tế số và tính khả thi",
      "description": "Tuần 3 và 4 • CLO1 đến CLO5 • Khung kinh doanh, nền tảng, mô hình nghiên cứu, khảo sát, hòa vốn, môi trường và Bài tập 1",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "depj_m04",
      "classId": "public_lms_deproject_079780",
      "title": "Chương 4: Đánh giá tác động của ngành CNTT và truyền thông",
      "description": "Tuần 5 • CLO1 đến CLO5 • Nghịch lý năng suất, đóng góp của ICT ở Việt Nam, khác biệt kép và viết kết luận",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "depj_m05",
      "classId": "public_lms_deproject_079780",
      "title": "Chương 5: Dự báo kinh tế số và lập kế hoạch đề án",
      "description": "Tuần 6 và 7 • CLO1 đến CLO5 • Kịch bản tới 2030, dự báo đơn hàng, NPV, đường găng, rủi ro và Bài tập 2",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    },
    {
      "id": "depj_m06",
      "classId": "public_lms_deproject_079780",
      "title": "Chương 6: Đề xuất phát triển kinh tế số và bảo vệ đề án",
      "description": "Tuần 8 và 9 • CLO1 đến CLO5 • Đặt vấn đề, đề xuất, ma trận quyết định, viết báo cáo, bảo vệ và đề tổng hợp",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i00_guide",
      "moduleId": "depj_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 9 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 079780, cách học mỗi bài và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, nhóm bạn có một **đề án hoàn chỉnh**: một câu hỏi đáng làm, số liệu tự thu, phép tính khả thi, dự báo, đề xuất và một buổi bảo vệ 15 phút. Mỗi chương vừa dạy kiến thức về kinh tế số, vừa giao một phần của đề án, nên làm đều từng tuần thì đến tuần 9 chỉ còn ghép và sửa.\n\nKhóa học bám theo đề cương **Đề án ngành Kinh tế số (079780)**, 2 tín chỉ, **100 giờ**: 15 giờ lý thuyết, 30 giờ thực hành và 55 giờ tự học, trong 9 tuần. Đề cương không yêu cầu môn học trước, nhưng bạn sẽ thấy dễ hơn nếu đã học một môn về kinh tế số và biết dùng bảng tính.\n\n**Tài liệu theo đề cương:**\n\n- Nguyễn Văn Thạo, Nguyễn Mạnh Hùng (chủ biên, 2024), *Phát triển kinh tế số ở Việt Nam*, NXB Chính trị quốc gia Sự thật (giáo trình chính).\n- Jelassi và Martínez-López (2020), *Strategies for e-Business*, Springer.\n- Wirtz (2019), *Digital Business Models*, Springer.\n- Aagaard (2019), *Digital Business Models*, Palgrave Macmillan.\n- Graham (2019), *Digital Economies at Global Margins*, MIT Press.\n\nBài giảng, ví dụ và câu hỏi ở đây do ban biên tập **tự soạn** từ kiến thức chung và nguồn công khai ghi ở từng bài, không chép từ sách. Khi có khác biệt, hãy theo giáo trình và giảng viên của bạn.\n\n**Phần được thêm so với đề cương:** đề cương chia chương theo các chủ đề lớn của nền kinh tế, còn chuẩn đầu ra lại đòi chiến lược cho doanh nghiệp, làm việc nhóm, môi trường và cộng đồng. Vì vậy khóa học thêm cách chọn đề tài, bản đồ hệ sinh thái, đánh giá nguồn, khảo sát, hòa vốn, chỉ số môi trường, khác biệt kép, NPV, đường găng, cửa dừng, ma trận quyết định, viết báo cáo, khai báo AI và bảo vệ đề án; cùng một bộ dữ liệu để thực hành. Luật và số liệu được kiểm tra đến ngày 28 tháng 12 năm 2026 và còn thay đổi, nên hãy tra lại trước khi dùng.\n\n## 2. Học mỗi bài thế nào?\n\n1. **Trả lời câu hỏi đầu bài** trong một phút, trước khi xem gì khác.\n2. **Xem video**, ghi một điều mới và một điều muốn kiểm tra. Video do các kênh bên ngoài thực hiện, một phần bằng tiếng Anh.\n3. **Đọc bài, làm lại phép tính** trong bảng tính bằng số của Suối Mây, rồi thay bằng số của nhóm bạn.\n4. **Thêm một phần vào hồ sơ đề án** theo lịch của Bài tập 1.\n5. **Lật flashcard và làm quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n\n**Lịch 9 tuần:** tuần 1 Chương 1; tuần 2 Chương 2; tuần 3 và 4 Chương 3; tuần 5 Chương 4; tuần 6 và 7 Chương 5; tuần 8 Chương 6; tuần 9 bảo vệ, nộp báo cáo và làm đề tổng hợp.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Làm việc nhóm | 30% | Bài tập 1: hồ sơ đề án |\n| Thuyết trình nhóm | 20% | Bài tập 2: bảo vệ đề án |\n| Tiểu luận cuối kỳ | 50% | Bài tập 3: báo cáo đề án |\n\nĐiểm tổng kết **trên hệ thống** gồm ba phần: bài tập 60%, quiz 20% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Theo đề cương, vắng **quá 20%** số buổi thì không được dự đánh giá cuối kỳ, và môn học đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn nguyên tắc của người làm đề án\n\n- **Vấn đề trước, công nghệ sau.** Nếu một tờ giấy giải quyết được, hãy bắt đầu bằng tờ giấy.\n- **Không bịa số.** Thiếu dữ liệu thì ghi là thiếu và nói cách sẽ tìm.\n- **Ghi giả định ra giấy.** Người khác phải thay được một giả định và chạy lại phép tính.\n- **Hỏi ai có thể bị thiệt.** Người lớn tuổi, thương lái nhỏ, dòng sông: tất cả đều nằm trong đề án.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i00_tools",
      "moduleId": "depj_m00",
      "itemType": "ARTICLE",
      "title": "Dữ liệu Suối Mây và sổ số chuẩn",
      "summary": "Bốn tệp dữ liệu tải về được, từ điển dữ liệu, các con số để đối chiếu và bảng công thức.",
      "externalUrl": "",
      "contentText": "**Suối Mây** là hợp tác xã rau hư cấu dùng cho cả khóa: 62 hộ, cô Lành làm giám đốc, bốn sinh viên Vy, Đức, An và My làm đề án. Ba tệp khảo sát, đơn hàng và thu nhập do máy tính mô phỏng để luyện tập. Riêng tệp digital_share.csv là số liệu thật của Cục Thống kê.\n\n## 1. Bốn tệp dữ liệu\n\n| Tệp | Nội dung | Dùng ở bài |\n| :--- | :--- | :---: |\n| [survey.csv](https://staging-store.vneconomics.com/assets/depj01/survey.csv) | 240 người được hỏi về giỏ rau | 3.4 |\n| [pilot_orders.csv](https://staging-store.vneconomics.com/assets/depj01/pilot_orders.csv) | Số giỏ bán trong 16 tuần | 5.2 |\n| [farm_income.csv](https://staging-store.vneconomics.com/assets/depj01/farm_income.csv) | Thu nhập tháng của 62 hộ, trước và sau | 4.3 |\n| [digital_share.csv](https://staging-store.vneconomics.com/assets/depj01/digital_share.csv) | Tỷ trọng kinh tế số trong GDP, 2020 đến 2025 | 1.2, 5.1 |\n\n## 2. Từ điển dữ liệu\n\n| Cột | Nghĩa |\n| :--- | :--- |\n| segment | Nhóm: family (gia đình), office (văn phòng), student (sinh viên) |\n| weekly_veg_spend_k | Tiền rau mỗi tuần, nghìn đồng |\n| interest_1to5 | Mức thích, từ 1 đến 5 |\n| max_price_k | Giá cao nhất chấp nhận cho một giỏ, nghìn đồng |\n| main_concern | Điều lo nhất: safety (an toàn), price (giá), delivery_time (giờ giao), too_much_food (nhiều quá) |\n| prepaid_trial | Có trả trước cho đợt thử không: 1 là có, 0 là không |\n| group | pilot (24 hộ thử nghiệm) hoặc other (38 hộ còn lại) |\n| income_before_m, income_after_m | Thu nhập tháng trước và sau thử nghiệm, triệu đồng |\n| boxes, note | Số giỏ bán trong tuần; ghi chú, storm là bão |\n\n## 3. Sổ số chuẩn\n\nĐối chiếu mọi bài làm và mọi câu trả lời của AI với bảng này.\n\n| Con số | Giá trị | Bài |\n| :--- | ---: | :---: |\n| Giá trị tăng thêm kinh tế số so với GDP, 2025 | 14,02% | 1.2 |\n| Người thích (điểm 4 trở lên) / chấp nhận giá 189 / trả trước | 145 / 104 / 24 | 3.4 |\n| Giá, chi phí biến đổi, lãi góp một giỏ (nghìn đồng) | 189 / 125 / 64 | 3.5 |\n| Chi phí cố định một tháng (triệu đồng) | 32 | 3.5 |\n| Hòa vốn, giỏ một tháng | 500 | 3.5 |\n| Tác động lên thu nhập hộ (triệu đồng một tháng) | 0,9 | 4.3 |\n| Sai số dự báo bốn tuần cuối | 10,5% | 5.2 |\n| NPV thấp / giữa / cao (triệu đồng) | -129 / 291 / 653 | 5.3 |\n| Đường găng, tuần | 8 | 5.4 |\n| Điểm phương án A / B / C | 2,45 / 3,30 / 4,15 | 6.3 |\n\n## 4. Bảng công thức\n\n| Tên | Công thức | Bài |\n| :--- | :--- | :---: |\n| Giá trị tăng thêm | Doanh thu - đầu vào mua ngoài | 1.2 |\n| Lãi góp | Giá bán - chi phí biến đổi | 3.5 |\n| Điểm hòa vốn | Chi phí cố định / lãi góp | 3.5 |\n| Khác biệt kép | (sau - trước) nhóm tham gia - (sau - trước) nhóm so sánh | 4.3 |\n| Sai số phần trăm | Độ lệch / giá trị thực tế, rồi lấy trung bình | 5.2 |\n| NPV | Tổng của dòng tiền năm t / (1 + r) mũ t, trừ vốn | 5.3 |\n| Điểm có trọng số | Tổng của trọng số × điểm | 6.3 |",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i00_nsodoc",
      "moduleId": "depj_m00",
      "itemType": "DOCUMENT",
      "title": "Bài đọc: Cục Thống kê đo kinh tế số thế nào",
      "summary": "Thông cáo ngày 5/1/2026 về tỷ trọng kinh tế số trong GDP, dùng cho Bài 1.2 và 5.1.",
      "externalUrl": "https://www.nso.gov.vn/tin-tuc-thong-ke/2026/01/thong-cao-bao-chi-ty-trong-gia-tri-tang-them-cua-kinh-te-so-trong-gdp-grdp-giai-doan-2021-2025/",
      "contentText": "Trang [Cục Thống kê](https://www.nso.gov.vn/tin-tuc-thong-ke/2026/01/thong-cao-bao-chi-ty-trong-gia-tri-tang-them-cua-kinh-te-so-trong-gdp-grdp-giai-doan-2021-2025/) là nguồn gốc của con số 14,02%. Khi đọc, hãy tìm ba điều: phần lõi và phần số hóa khác nhau thế nào, tỉnh của bạn nằm ở nhóm nào, và vì sao tỷ trọng gần như đi ngang năm 2022 và 2023. Rồi tự hỏi: con số này nói gì về một hợp tác xã nhỏ, và không nói gì?",
      "config": {},
      "estimatedMinutes": 12,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i01_what",
      "moduleId": "depj_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Kinh tế số là gì, và nó bắt đầu từ đâu?",
      "summary": "Bốn chặng phát triển, định nghĩa trong Luật Chuyển đổi số và ba vòng tròn để khỏi cãi nhau về từ ngữ.",
      "externalUrl": "https://www.youtube.com/watch?v=tX8TCklZPmI",
      "contentText": "> Câu hỏi của bài: **một bà bán rau nhận đơn qua tin nhắn có thuộc kinh tế số không?**\n\nHọc xong bài này, bạn kể lại bốn chặng của kinh tế số và xếp một hoạt động vào đúng vòng: lõi, số hóa hay bên ngoài *(CLO1)*.\n\n## 1. Bốn chặng đường\n\n| Chặng | Thứ trở nên rẻ | Việc làm ăn thay đổi thế nào |\n| :--- | :--- | :--- |\n| Máy tính | Tính toán | Sổ sách, lương, tồn kho được làm tự động |\n| Internet | Gửi thông tin đi xa | Trang web, thư điện tử, bán hàng trực tuyến |\n| Điện thoại và nền tảng | Tìm và ghép người mua với người bán | Gọi xe, giao đồ ăn, ví điện tử |\n| Dữ liệu và AI | Dự đoán | Gợi ý hàng, dự báo nhu cầu, trợ lý ảo |\n\nMỗi chặng làm cho **một việc từng đắt trở nên gần như miễn phí**. Khi một việc rẻ đi, những thứ đi kèm lại quý lên. Tìm khách đã rẻ, nên lòng tin và giao hàng đúng hẹn trở thành chỗ khó. Câu \"thứ gì vừa rẻ đi, thứ gì vì thế quý lên?\" là cách nhanh nhất để thấy cơ hội cho một đề án.\n\n## 2. Định nghĩa trong luật và ba vòng tròn\n\nLuật Chuyển đổi số số 148/2025/QH15, có hiệu lực từ ngày 1/7/2026, nói tại Điều 3 rằng kinh tế số là hoạt động kinh tế dựa trên dữ liệu số, hạ tầng số, hệ thống số, nền tảng số và mô hình vận hành số. Định nghĩa này rộng. Khi làm đề án, bạn cần một thước hẹp hơn:\n\n1. **Vòng lõi:** làm ra công nghệ, như sản xuất điện tử, viễn thông, phần mềm, dịch vụ dữ liệu.\n2. **Vòng số hóa:** ngành khác dùng công nghệ để tạo thêm giá trị, như ngân hàng, bán lẻ, nông nghiệp.\n3. **Bên ngoài:** hoạt động chưa dùng, hoặc dùng mà không làm thay đổi giá trị tạo ra.\n\n> [!EXAMPLE] Ví dụ 1: Ba người bán rau\n> **Dữ liệu:** người A nhận 10 tin nhắn mỗi ngày rồi vẫn ghi sổ tay. Người B dùng lịch sử đơn để quyết định mua bao nhiêu rau, giảm hàng hỏng từ 18% còn 8%. Công ty C viết phần mềm quản lý vườn.\n>\n> **Tính:** với 1.000 kg rau, B cứu được 180 - 80 = 100 kg. Đó là giá trị mới sinh ra nhờ dữ liệu.\n>\n> **Rút ra:** C ở vòng lõi, B ở vòng số hóa, A mới chỉ đổi cái điện thoại bàn lấy cái điện thoại thông minh.\n\n> [!TIP] Phép thử \"rút phích cắm\"\n> Thử tưởng tượng tắt hết công nghệ trong một tuần. Nếu doanh nghiệp chỉ thấy bất tiện, họ mới tin học hóa. Nếu cách kiếm tiền sụp đổ, họ thật sự ở trong kinh tế số.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Bộ Khoa học và Công nghệ cho biết đến tháng 9 năm 2026 có khoảng 82.723 doanh nghiệp công nghệ số đang hoạt động. Đó là vòng lõi. Phần lớn cơ hội cho đề án của bạn nằm ở vòng số hóa: hàng trăm nghìn doanh nghiệp nhỏ có việc thật cần giải quyết.\n\n> [!WARNING] Lỗi hay gặp\n> Coi \"có trang mạng xã hội\" là đã làm kinh tế số. Hãy hỏi tiếp: dữ liệu từ trang đó đã làm quyết định nào khác đi?\n\n> Nguồn: Luật Chuyển đổi số 148/2025/QH15, Điều 3 và Điều 47; Bộ Khoa học và Công nghệ, tháng 9 năm 2026. Ba người bán rau là ví dụ hư cấu.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i01_measure",
      "moduleId": "depj_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Đo kinh tế số thế nào cho đúng?",
      "summary": "Giá trị tăng thêm, doanh thu và tổng giá trị giao dịch; cách tính 14,02% của Cục Thống kê.",
      "externalUrl": "https://www.youtube.com/watch?v=Z5aEMkhJgp4",
      "contentText": "> Câu hỏi của bài: **có báo viết 14%, có báo viết 49 tỷ USD, vậy kinh tế số Việt Nam lớn bao nhiêu?**\n\nHọc xong bài này, bạn phân biệt ba thước đo kinh tế số và tính lại được tỷ trọng trong GDP *(CLO1)*.\n\n## 1. Ba thước, ba câu trả lời\n\n| Thước đo | Đếm cái gì | So với GDP được không? |\n| :--- | :--- | :--- |\n| Giá trị tăng thêm | Phần giá trị mới tạo ra, đã trừ nguyên liệu và dịch vụ mua vào | Được, vì GDP cộng từ giá trị tăng thêm |\n| Doanh thu | Toàn bộ tiền bán hàng, gồm cả linh kiện mua vào | Không, vì đếm trùng |\n| Tổng giá trị giao dịch (GMV) | Giá trị hàng đi qua nền tảng | Không, hàng ấy phần lớn do ngành khác làm ra |\n\n## 2. Con số chính thức\n\nTheo Cục Thống kê, giá trị tăng thêm của kinh tế số năm 2025 bằng **14,02% GDP**, khoảng 72,1 tỷ USD. Năm 2020 là 12,66%, năm 2024 là 13,17%. Cách tính là cộng hai phần:\n\n$$\\text{Tỷ trọng} = \\frac{\\text{lõi} + \\text{số hóa}}{\\text{GDP}} = 8{,}42\\% + 5{,}6\\% = 14{,}02\\%$$\n\nPhần lõi lấy từ bảy ngành công nghệ. Phần số hóa khó hơn: cơ quan thống kê ước lượng bao nhiêu phần trong đầu vào của ngành khác là sản phẩm số, rồi suy ra giá trị tương ứng. Vì vậy con số là **ước lượng có phương pháp**, không phải phép đếm từng hóa đơn.\n\n> [!EXAMPLE] Ví dụ 2: Kiểm lại phép tính\n> **Dữ liệu:** lõi 43,3 tỷ USD, số hóa 28,8 tỷ USD, tỷ trọng chung 14,02%.\n>\n> **Tính:** 43,3 + 28,8 = 72,1. GDP suy ra là 72,1 / 0,1402, khoảng 514 tỷ USD. Phần lõi chiếm 43,3 / 72,1 = 60%.\n>\n> **Rút ra:** ba con số của cùng một nguồn khớp nhau. Hãy làm phép kiểm này với mọi số liệu trước khi đưa vào đề án.\n\n> [!EXAMPLE] Ví dụ 3: Vì sao \"49 tỷ USD\" không mâu thuẫn\n> **Dữ liệu:** báo cáo e-Conomy SEA 2026 dự kiến GMV Việt Nam đạt 49 tỷ USD, trong đó thương mại điện tử 32 tỷ, nội dung số 7, gọi xe và giao đồ ăn 6, du lịch trực tuyến 5.\n>\n> **Tính:** 32 + 7 + 6 + 5 = 50, lệch 1 so với tổng công bố, có thể do làm tròn.\n>\n> **Rút ra:** GMV chỉ nhìn vài ngành tiêu dùng trên mạng và đếm cả giá hàng. Nó không gồm nhà máy điện tử. Hai con số trả lời hai câu hỏi.\n\n> [!TIP] Viết số kèm ba thứ\n> Đo cái gì, năm nào, ai công bố. Thiếu một trong ba, người đọc không kiểm tra được và người chấm có quyền bỏ qua.\n\n> [!WARNING] Lỗi hay gặp\n> Lấy GMV hoặc doanh thu chia cho GDP rồi gọi là \"tỷ trọng kinh tế số\". Tử số và mẫu số phải cùng một loại.\n\n> Nguồn: Cục Thống kê, thông cáo ngày 6/1/2025 và ngày 5/1/2026; e-Conomy SEA 2026 theo Cổng thông tin Chính phủ ngày 5/11/2026.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i01_policy",
      "moduleId": "depj_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Vì sao nhà nước can thiệp vào công nghệ?",
      "summary": "Ba chỗ thị trường không tự làm tốt, công cụ chính sách tương ứng và mục tiêu đến năm 2030.",
      "externalUrl": "https://www.youtube.com/watch?v=U8qDf5jg92w",
      "contentText": "> Câu hỏi của bài: **nếu công nghệ có lợi đến thế, sao doanh nghiệp không tự làm mà phải chờ hỗ trợ?**\n\nHọc xong bài này, bạn nối một chính sách công nghệ với đúng trục trặc của thị trường mà nó muốn sửa *(CLO1, CLO3)*.\n\n## 1. Ba chỗ hụt của thị trường\n\n| Trục trặc | Chuyện gì xảy ra | Công cụ hay dùng |\n| :--- | :--- | :--- |\n| Lợi ích lan ra người khác | Người đào tạo nhân viên lo họ sang chỗ khác, nên ai cũng đào tạo ít | Trợ cấp đào tạo, tài liệu mở |\n| Hạ tầng dùng chung | Không hãng nào muốn trả cho thứ đối thủ cũng dùng | Định danh điện tử, chuẩn thanh toán, dữ liệu mở |\n| Nền tảng quá mạnh | Người bán khó rời đi, luật chơi do một bên đặt | Quy định minh bạch, cấm phân biệt đối xử |\n\nĐề cương gọi phần này là \"hàm ý chính sách\". Nói dễ hiểu: **đọc một nghiên cứu về công nghệ rồi hỏi nhà nước nên làm gì, và nên đừng làm gì**.\n\n## 2. Việt Nam đang làm gì\n\nQuyết định 1033/QĐ-TTg năm 2026 đặt Chương trình phát triển kinh tế số và xã hội số giai đoạn 2026 đến 2030. Vài mục tiêu: kinh tế số khoảng 30% GDP; ít nhất 500.000 doanh nghiệp nhỏ và vừa được hỗ trợ chuyển đổi số; hơn 70% người trưởng thành có chữ ký số hoặc chữ ký điện tử cá nhân. Luật Chuyển đổi số, Điều 37, giao Nhà nước hỗ trợ tài chính và các hình thức khác cho doanh nghiệp nhỏ và vừa. Điều 38 yêu cầu chủ nền tảng công khai quy tắc và điều kiện sử dụng.\n\n> [!EXAMPLE] Ví dụ 4: Khi lợi ích chung lớn hơn lợi ích riêng\n> **Dữ liệu:** một khóa đào tạo tốn 20 triệu đồng. Doanh nghiệp thu về 15 triệu, còn người học và nơi khác hưởng thêm 12 triệu.\n>\n> **Tính:** doanh nghiệp tự tính: 15 - 20 = -5, không làm. Cả xã hội: 15 + 12 - 20 = 7, nên làm. Hỗ trợ từ 5 đến 7 triệu là hợp lý; hỗ trợ 12 triệu là phí tiền.\n>\n> **Rút ra:** chính sách tốt trả đúng phần thiếu. Một đề xuất xin hỗ trợ phải chỉ ra phần lợi ích chảy sang người khác.\n\n> [!TIP] Hỏi \"nếu không có chính sách thì sao?\"\n> Nếu doanh nghiệp vẫn làm việc đó khi không được hỗ trợ, tiền hỗ trợ chỉ là quà. Đây là câu hỏi hội đồng hay dùng nhất với phần đề xuất.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Từ 14,02% lên 30% trong năm năm là mục tiêu rất cao. Chương 5 sẽ tính xem kinh tế số phải lớn nhanh hơn GDP bao nhiêu mỗi năm để đạt được.\n\n> [!WARNING] Lỗi hay gặp\n> Viết \"nhà nước cần quan tâm hơn nữa\". Câu ấy không ai làm theo được. Hãy viết cơ quan nào, làm việc gì, cho ai, trong bao lâu.\n\n> Nguồn: Quyết định 1033/QĐ-TTg theo Báo Đầu tư ngày 12/6/2026; Luật 148/2025/QH15, Điều 37 và 38. Ví dụ đào tạo dùng số giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i01_ecosystem",
      "moduleId": "depj_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.4: Hệ sinh thái số của một doanh nghiệp",
      "summary": "Vẽ bản đồ ai trao gì cho ai quanh hợp tác xã rau Suối Mây; tìm chỗ tắc trước khi nghĩ tới công nghệ.",
      "externalUrl": "https://www.youtube.com/watch?v=HMRzZC_oKaM",
      "contentText": "> Câu hỏi của bài: **rau ngon, người mua có, vậy tiền rơi ở đâu?**\n\nHọc xong bài này, bạn vẽ bản đồ hệ sinh thái số của một doanh nghiệp và đánh dấu chỗ thông tin bị tắc *(CLO2)*.\n\n## 1. Gặp hợp tác xã Suối Mây và nhóm bốn sinh viên\n\nSuối Mây là hợp tác xã hư cấu gồm **62 hộ trồng rau**, do cô Lành làm giám đốc. Mỗi tháng thu hoạch khoảng 40 tấn, bán gần hết cho thương lái với giá 11 nghìn đồng một kg, và 18% bị bỏ vì ế hoặc dập. Bốn sinh viên Vy, Đức, An và My chọn hợp tác xã này làm đề án. Cả khóa học đi theo họ, từ ngày chọn đề tài tới ngày bảo vệ.\n\n## 2. Bản đồ: ai trao gì cho ai\n\n| Bên tham gia | Trao đi | Nhận về | Thông tin bị tắc |\n| :--- | :--- | :--- | :--- |\n| Hộ trồng rau | Rau, công sức | Tiền, chậm 10 ngày | Không biết tuần sau cần bao nhiêu |\n| Hợp tác xã | Gom hàng, xe chở | Phí trên mỗi kg | Sổ giấy, không rõ hộ nào giao đủ |\n| Thương lái | Tiền mặt nhanh | Chênh lệch giá | Không chia sẻ giá bán ra |\n| Người ăn | Tiền, ý kiến | Rau không rõ nguồn | Lời khen chê không về tới người trồng |\n\nNhìn cột cuối: **bốn chỗ tắc đều là chỗ tắc thông tin**, không phải thiếu ứng dụng. Đó là lý do bản đồ phải vẽ trước khi chọn công nghệ.\n\n> [!EXAMPLE] Ví dụ 5: Rau hỏng đáng giá bao nhiêu?\n> **Dữ liệu:** 40 tấn một tháng, bỏ 18%, giá thương lái 11 nghìn đồng một kg.\n>\n> **Tính:** 40.000 × 18% = 7.200 kg; 7.200 × 11 = 79.200 nghìn đồng, tức 79,2 triệu đồng một tháng.\n>\n> **Rút ra:** chia cho 62 hộ, mỗi hộ mất gần 1,3 triệu đồng một tháng. Nhóm đã có một vấn đề đo được bằng tiền.\n\n> [!TIP] Đi theo một bó rau\n> Chọn một món hàng thật và đi theo nó từ đầu tới tay người dùng trong một ngày, ghi giờ ở mỗi chặng. Bạn sẽ thấy những thứ không ai kể trong phỏng vấn.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Điều 38 Luật Chuyển đổi số cấm chủ nền tảng trung gian cản trở hoặc phân biệt đối xử trái luật với nhà cung cấp khác. Khi bản đồ của bạn có một nền tảng lớn đứng giữa, hãy hỏi: hợp tác xã có mang được dữ liệu khách hàng của mình đi nơi khác không?\n\n> [!WARNING] Lỗi hay gặp\n> Vẽ bản đồ gồm toàn tên phần mềm. Hệ sinh thái trước hết là người và lợi ích của họ; phần mềm chỉ là đường nối.\n\n> Nguồn: hợp tác xã Suối Mây và mọi con số của họ là hư cấu, dùng để thực hành; Luật 148/2025/QH15, Điều 38.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i01_topic",
      "moduleId": "depj_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.5: Chọn đề tài và viết đề cương sơ bộ",
      "summary": "Bốn phép thử cho một đề tài, câu hỏi một dòng và mẫu đề cương hai trang.",
      "externalUrl": "https://www.youtube.com/watch?v=ZteOjWEDdGE",
      "contentText": "> Câu hỏi của bài: **\"Chuyển đổi số trong nông nghiệp Việt Nam\" nghe hay, sao thầy cô bắt viết lại?**\n\nHọc xong bài này, bạn chấm một ý tưởng bằng bốn phép thử của đề cương rồi viết đề cương sơ bộ hai trang *(CLO2, CLO4, CLO5)*.\n\n## 1. Từ chủ đề tới câu hỏi\n\nMột chủ đề là vùng đất, còn đề tài là **một câu hỏi trả lời được trong chín tuần**. Công thức gọn: *làm sao để [ai] đạt [kết quả đo được] trong [thời gian], bằng [cách làm số], khi [ràng buộc]?*\n\n> [!EXAMPLE] Ví dụ 6: Ba lần viết lại của nhóm Vy\n> **Lần 1:** chuyển đổi số trong nông nghiệp Việt Nam. Quá rộng, không ai kiểm chứng được.\n>\n> **Lần 2:** làm ứng dụng bán rau cho hợp tác xã. Đã có lời giải trước khi có câu hỏi.\n>\n> **Lần 3:** làm sao để Suối Mây bán được 800 giỏ rau một tháng thẳng tới người ăn trong năm thứ hai, có lãi và giảm rau bỏ, với vốn không quá 180 triệu đồng?\n>\n> **Rút ra:** bản cuối có người, số, hạn và trần chi phí, nên cuối kỳ có thể nói đạt hay chưa.\n\n## 2. Bốn phép thử theo đề cương\n\n| Phép thử | Câu hỏi | Trọng số | Rau Suối Mây | Ví điện tử mới |\n| :--- | :--- | :---: | :---: | :---: |\n| Hiểu ngành | Gặp được người trong nghề không? | 30% | 4 | 2 |\n| Kinh nghiệm | Có ai trong nhóm từng làm gần việc này? | 20% | 3 | 2 |\n| Kỹ năng | Bốn người đủ sức làm trong chín tuần? | 30% | 4 | 1 |\n| Tính mới | Khác gì cách đang có? | 20% | 3 | 2 |\n| **Điểm** | | **100%** | **3,6** | **1,7** |\n\nĐề cương yêu cầu mỗi nhóm chọn một dự án giả định từ một doanh nghiệp đang áp dụng số hóa, và nêu bốn điểm này. Hãy đọc cả điểm thấp nhất: một phép thử dưới 2 thường đủ để đổi đề tài, dù tổng điểm khá.\n\n## 3. Mẫu đề cương hai trang\n\n1. Câu hỏi một dòng và vì sao đáng hỏi, kèm một con số.\n2. Bản đồ hệ sinh thái và chỗ tắc.\n3. Ba điều đã biết, ba điều chưa biết.\n4. Cách tìm câu trả lời: dữ liệu nào, hỏi ai, tính gì.\n5. Ai làm gì tuần nào, và lý do sẽ bỏ hoặc đổi đề tài.\n\n> [!TIP] Viết sẵn lý do bỏ cuộc\n> \"Nếu đến tuần 3 chưa phỏng vấn được 5 người, nhóm đổi đề tài.\" Một câu như vậy cứu nhiều nhóm khỏi tuần 8 hoảng loạn.\n\n> [!WARNING] Lỗi hay gặp\n> Chọn đề tài vì công nghệ đang nóng. Công nghệ là câu trả lời; đề tài phải bắt đầu từ một người đang gặp khó.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chọn một doanh nghiệp bạn tới được bằng xe buýt. Vẽ bảng bốn cột như Bài 1.4 và khoanh chỗ tắc lớn nhất.\n2. Một hộ bán 600 kg rau với giá 11 nghìn đồng một kg sau khi bỏ 18% sản lượng. Hộ này thu hoạch bao nhiêu kg?\n3. Chấm hai ý tưởng của nhóm bằng bốn phép thử, rồi viết câu hỏi một dòng cho ý tưởng thắng.\n\n> [!NOTE] Đáp án\n> Câu 2: 600 / 0,82, khoảng 732 kg. Câu 1 đạt khi chỗ tắc là một thông tin hoặc một dòng tiền, không phải \"thiếu ứng dụng\". Câu 3 đạt khi câu hỏi có con số và thời hạn.\n\n> Nguồn: bốn phép thử lấy từ đề cương môn học 079780; trọng số và điểm là lựa chọn minh họa.",
      "config": {},
      "estimatedMinutes": 60,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i01_fc",
      "moduleId": "depj_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Kinh tế số và chọn đề tài (8 thẻ)",
      "summary": "Tám thẻ về định nghĩa, cách đo, chính sách và đề cương sơ bộ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "depj_fc01_1",
            "front": "Vòng lõi của kinh tế số",
            "back": "Làm ra công nghệ: điện tử, viễn thông, phần mềm, dịch vụ dữ liệu."
          },
          {
            "id": "depj_fc01_2",
            "front": "Vòng số hóa",
            "back": "Ngành khác dùng công nghệ để tạo thêm giá trị."
          },
          {
            "id": "depj_fc01_3",
            "front": "Giá trị tăng thêm",
            "back": "Giá trị mới tạo ra sau khi trừ đầu vào mua của người khác."
          },
          {
            "id": "depj_fc01_4",
            "front": "Tỷ trọng kinh tế số Việt Nam 2025",
            "back": "14,02% GDP: lõi 8,42% và số hóa 5,6%."
          },
          {
            "id": "depj_fc01_5",
            "front": "GMV",
            "back": "Tổng giá trị giao dịch qua nền tảng; không so trực tiếp với GDP."
          },
          {
            "id": "depj_fc01_6",
            "front": "Ba chỗ hụt của thị trường công nghệ",
            "back": "Lợi ích lan ra người khác, hạ tầng dùng chung, nền tảng quá mạnh."
          },
          {
            "id": "depj_fc01_7",
            "front": "Bốn phép thử đề tài",
            "back": "Hiểu ngành, kinh nghiệm, kỹ năng, tính mới."
          },
          {
            "id": "depj_fc01_8",
            "front": "Câu hỏi đề tài tốt",
            "back": "Có ai, kết quả đo được, thời hạn, cách làm và ràng buộc."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i01_quiz",
      "moduleId": "depj_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Tổng quan về kinh tế số (8 câu • 12 phút)",
      "summary": "Tám câu về định nghĩa, cách đo, chính sách, hệ sinh thái và chọn đề tài.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "depj_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Hoạt động nào thuộc vòng lõi của kinh tế số?",
            "options": [
              {
                "id": "a",
                "text": "Siêu thị dùng dữ liệu để đặt hàng"
              },
              {
                "id": "b",
                "text": "Nông dân bán rau qua mạng"
              },
              {
                "id": "c",
                "text": "Công ty viết phần mềm quản lý kho"
              },
              {
                "id": "d",
                "text": "Ngân hàng mở tài khoản trực tuyến"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Vòng lõi là nơi làm ra công nghệ. Ba hoạt động kia dùng công nghệ trong ngành khác, tức vòng số hóa.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "depj_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Muốn so với GDP, phải dùng thước đo nào của kinh tế số?",
            "options": [
              {
                "id": "a",
                "text": "Giá trị tăng thêm"
              },
              {
                "id": "b",
                "text": "Tổng giá trị giao dịch"
              },
              {
                "id": "c",
                "text": "Doanh thu xuất khẩu"
              },
              {
                "id": "d",
                "text": "Số người dùng mạng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "GDP là tổng giá trị tăng thêm, nên chỉ thước đo cùng loại mới chia được cho nó.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "depj_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Năm 2025, kinh tế số khoảng 72,1 tỷ USD, phần lõi 43,3 tỷ USD. Phần lõi chiếm bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "Khoảng 40%"
              },
              {
                "id": "b",
                "text": "Khoảng 60%"
              },
              {
                "id": "c",
                "text": "Khoảng 14%"
              },
              {
                "id": "d",
                "text": "Khoảng 75%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "43,3 / 72,1 = 60%. Còn 14,02% là tỷ trọng của toàn bộ kinh tế số trong GDP.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "depj_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Doanh nghiệp ít đào tạo kỹ năng số vì sợ nhân viên chuyển đi. Đây là trục trặc gì?",
            "options": [
              {
                "id": "a",
                "text": "Nền tảng quá mạnh"
              },
              {
                "id": "b",
                "text": "Thừa hạ tầng dùng chung"
              },
              {
                "id": "c",
                "text": "Giá công nghệ giảm quá nhanh"
              },
              {
                "id": "d",
                "text": "Lợi ích lan ra người khác"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Người trả tiền không nhận hết lợi ích, nên làm ít hơn mức có lợi cho xã hội.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "depj_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Một khóa đào tạo tốn 20 triệu đồng, doanh nghiệp thu lại 15 triệu, người khác hưởng 12 triệu. Mức hỗ trợ nào vừa đủ và không lãng phí?",
            "options": [
              {
                "id": "a",
                "text": "2 triệu đồng"
              },
              {
                "id": "b",
                "text": "12 triệu đồng"
              },
              {
                "id": "c",
                "text": "20 triệu đồng"
              },
              {
                "id": "d",
                "text": "5 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Doanh nghiệp hụt 20 - 15 = 5. Bù đúng phần đó là đủ để họ làm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "depj_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Bản đồ hệ sinh thái của Suối Mây cho thấy điều gì nổi bật nhất?",
            "options": [
              {
                "id": "a",
                "text": "Hợp tác xã thiếu một ứng dụng riêng"
              },
              {
                "id": "b",
                "text": "Người ăn không thích rau"
              },
              {
                "id": "c",
                "text": "Các chỗ tắc đều là thông tin không tới đúng người"
              },
              {
                "id": "d",
                "text": "Thương lái trả tiền chậm nhất"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Người trồng không biết nhu cầu, người ăn không biết nguồn gốc. Công nghệ chỉ có ích khi nối đúng chỗ tắc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "depj_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Đề tài nào viết đúng cách nhất cho đề án chín tuần?",
            "options": [
              {
                "id": "a",
                "text": "Giảm 30% đơn giao trễ của tiệm giặt X trong 3 tháng bằng lịch giao hẹn trước"
              },
              {
                "id": "b",
                "text": "Chuyển đổi số ngành bán lẻ Việt Nam"
              },
              {
                "id": "c",
                "text": "Ứng dụng AI cho quán cà phê"
              },
              {
                "id": "d",
                "text": "Kinh tế số và tương lai"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nó có đối tượng, con số, thời hạn và cách làm. Ba câu kia không thể nói là đạt hay chưa.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "depj_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Đề tài của nhóm được 3,6 điểm nhưng phép thử \"kỹ năng\" chỉ đạt 1. Nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Giữ nguyên vì tổng điểm cao"
              },
              {
                "id": "b",
                "text": "Thu hẹp hoặc đổi đề tài vì một điểm quá thấp có thể làm hỏng cả đề án"
              },
              {
                "id": "c",
                "text": "Sửa trọng số cho tổng điểm cao hơn"
              },
              {
                "id": "d",
                "text": "Bỏ phép thử đó đi"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Điểm trung bình che được chỗ yếu. Nếu bốn người không làm nổi, các điểm khác không cứu được.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i02_compare",
      "moduleId": "depj_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: So các nước mà không so nhầm",
      "summary": "Singapore 18,6%, Trung Quốc 10,5% hoặc 35%, Việt Nam 14,02%: vì sao không xếp hạng được và phải làm gì.",
      "externalUrl": "https://www.youtube.com/watch?v=gjrx89sKpRA",
      "contentText": "> Câu hỏi của bài: **kinh tế số Việt Nam chiếm 14% còn Trung Quốc 10,5%, vậy ta đã vượt họ?**\n\nHọc xong bài này, bạn đặt số liệu các nước lên cùng một thước trước khi rút ra kết luận *(CLO1, CLO2)*.\n\n## 1. Một nước, hai con số\n\n| Nước | Tỷ trọng trong GDP | Năm | Đếm những gì |\n| :--- | :---: | :---: | :--- |\n| Việt Nam | 14,02% | 2025 | Lõi 8,42% cộng phần số hóa 5,6% |\n| Singapore | 18,6% | 2024 | Con số chính thức, tăng từ 14,9% năm 2019 |\n| Trung Quốc, hẹp | 10,5% | 2024 | Chỉ các ngành lõi |\n| Trung Quốc, rộng | 35% | 2025 | Khoảng 49 nghìn tỷ nhân dân tệ, gồm phần lan sang ngành khác |\n| Ấn Độ | 8,5% | 2019 | Tính trên tổng giá trị tăng thêm, không phải GDP |\n\nCùng một nước mà con số có thể là **10,5% hoặc 35%**, tùy đếm hẹp hay rộng. Muốn so Việt Nam với phần hẹp của Trung Quốc, phải lấy 8,42% chứ không phải 14,02%. Khi đó câu trả lời đảo ngược.\n\n> [!EXAMPLE] Ví dụ 1: Ai đang đi nhanh hơn?\n> **Dữ liệu:** Singapore từ 14,9% (2019) lên 18,6% (2024). Việt Nam từ 12,66% (2020) lên 14,02% (2025).\n>\n> **Tính:** trong 5 năm, Singapore tăng 3,7 điểm phần trăm, tức 0,74 mỗi năm. Việt Nam tăng 1,36 điểm, tức 0,27 mỗi năm.\n>\n> **Rút ra:** so **mức thay đổi trong từng nước** an toàn hơn so mức của hai nước, vì mỗi nước giữ thước đo của mình qua các năm.\n\n## 2. Bốn dòng phải có trong mọi bảng so sánh\n\n1. Định nghĩa: hẹp hay rộng.\n2. Mẫu số: GDP hay tổng giá trị tăng thêm.\n3. Năm: chênh quá hai năm thì ghi chú.\n4. Người công bố: cơ quan thống kê, bộ ngành hay công ty tư vấn.\n\n> [!TIP] Chọn nước so sánh theo câu hỏi\n> Đề án về thanh toán nông thôn nên nhìn Ấn Độ hơn là Singapore. Nước giàu nhất hiếm khi là bài học gần nhất.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Ngay trong nước cũng khó so: năm 2025, tỷ trọng kinh tế số trong tổng sản phẩm của Bắc Ninh là 46,30%, của Hà Nội 17,34%, của TP Hồ Chí Minh 13,43%. Bắc Ninh cao vì có nhà máy điện tử lớn, không phải vì cửa hàng ở đó số hóa hơn.\n\n> [!WARNING] Lỗi hay gặp\n> Xếp hạng các nước bằng số lấy từ năm bài báo khác nhau. Bảng trông gọn nhưng mỗi dòng đang đo một thứ.\n\n> Nguồn: Cục Thống kê 5/1/2026; IMDA Singapore 6/10/2025; Cục Thống kê Quốc gia Trung Quốc 30/12/2025; báo cáo do CCTV+ dẫn 25/7/2026; IMF WP/23/78 (Ấn Độ).",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i02_small",
      "moduleId": "depj_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Estonia và Singapore: nước nhỏ, nền móng chung",
      "summary": "Định danh điện tử làm nền, dịch vụ công chạy trên đó, và khoảng cách giữa có thẻ với dùng thẻ.",
      "externalUrl": "https://www.youtube.com/watch?v=oNQHpcnht5I",
      "contentText": "> Câu hỏi của bài: **vì sao một nước chỉ hơn 1 triệu dân làm được điều nhiều nước lớn chưa làm được?**\n\nHọc xong bài này, bạn rút ra trình tự xây nền tảng số của một nước nhỏ và tính khoảng cách giữa tiếp cận với sử dụng *(CLO1, CLO2)*.\n\n## 1. Xây từ dưới lên\n\n| Tầng | Câu hỏi nó trả lời | Có rồi thì làm được gì |\n| :--- | :--- | :--- |\n| Định danh | Bạn là ai? | Đăng nhập một lần cho mọi dịch vụ |\n| Chữ ký | Bạn có đồng ý không? | Ký hợp đồng không cần gặp mặt |\n| Trao đổi dữ liệu | Cơ quan khác đã biết điều này chưa? | Không phải nộp lại giấy tờ |\n| Dịch vụ | Bạn cần gì? | Khai thuế, mở công ty, khám bệnh |\n\nTrang thông tin chính thức của Estonia cho biết 99% cư dân có thẻ căn cước điện tử, 100% dịch vụ nhà nước có trực tuyến, và 64% người Estonia dùng thẻ thường xuyên. Singapore có tầng tương tự và một thị trường nhỏ, giàu: kinh tế số năm 2024 đạt 128,1 tỷ đô la Singapore.\n\n> [!EXAMPLE] Ví dụ 2: Có thẻ khác với dùng thẻ\n> **Dữ liệu:** 99% có thẻ, 64% dùng thường xuyên.\n>\n> **Tính:** 64 / 99 = 65% số người có thẻ thật sự dùng đều. Cứ 100 người có thẻ thì 35 người gần như để đó.\n>\n> **Rút ra:** ngay ở nơi được coi là hình mẫu, sử dụng vẫn đi sau tiếp cận. Đề án của bạn phải đặt chỉ tiêu cho **người dùng thật**, không phải cho số tài khoản đã mở.\n\n## 2. Điều gì là đặc thù?\n\nTrước khi chép, hãy gạch chân điều kiện. Estonia nhỏ, xây lại bộ máy nhà nước gần như từ đầu trong thập niên 1990, nên ít hệ thống cũ phải thay. Singapore có thu nhập cao và một cấp chính quyền. Hai điều ấy không mang theo được. Thứ mang theo được là **trình tự**: định danh trước, trao đổi dữ liệu sau, dịch vụ đẹp mắt cuối cùng.\n\n> [!EXAMPLE] Ví dụ 3: Trình tự ấy ở quy mô hợp tác xã\n> **Tình huống:** nhóm Vy định làm trang đặt hàng thật đẹp. Đức hỏi: \"Mỗi hộ có mã chưa? Rau của hộ nào giao thiếu, ai biết?\"\n>\n> **Rút ra:** nhóm đổi thứ tự: mã hộ và phiếu giao trước, một bảng dữ liệu chung sau, trang đặt hàng cuối cùng. Chi phí ban đầu giảm và lỗi được phát hiện sớm hơn.\n\n> [!TIP] Tìm \"chuyện trước đó\"\n> Khi đọc về một nước thành công, hãy tìm điều họ làm năm năm trước khi được khen. Đó mới là phần đáng học.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Việt Nam đặt mục tiêu đến 2030 toàn bộ công dân từ 14 tuổi có căn cước và tài khoản định danh điện tử, tức đang xây tầng thứ nhất ở quy mô lớn hơn Estonia nhiều lần.\n\n> [!WARNING] Lỗi hay gặp\n> Viết \"Việt Nam cần học Estonia\" mà không nói học điều gì và bỏ điều gì.\n\n> Nguồn: e-Estonia, trang Facts, cập nhật tháng 11 năm 2026; IMDA 6/10/2025; Quyết định 1033/QĐ-TTg. Dân số và bối cảnh thập niên 1990 là kiến thức chung.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i02_large",
      "moduleId": "depj_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Ấn Độ và Trung Quốc: hai con đường của nước đông dân",
      "summary": "Hạ tầng số công cộng so với nền tảng tư nhân lớn; ai trả tiền, ai giữ dữ liệu.",
      "externalUrl": "https://www.youtube.com/watch?v=axHtZa4NDRM",
      "contentText": "> Câu hỏi của bài: **đường ray chung do nhà nước đặt, hay đường ray riêng do công ty đặt, cái nào tốt hơn cho người nhỏ?**\n\nHọc xong bài này, bạn so hai con đường phát triển kinh tế số theo chi phí, tốc độ và quyền kiểm soát dữ liệu *(CLO1, CLO2)*.\n\n## 1. Ấn Độ: đường ray công cộng\n\nẤn Độ xây ba lớp dùng chung: định danh Aadhaar, thanh toán tức thời UPI và lớp chia sẻ dữ liệu có sự đồng ý. Ngân hàng, ví và cửa hàng đều chạy trên cùng đường ray. Tháng 1 năm 2026, UPI xử lý 21,70 tỷ giao dịch. Theo bài nghiên cứu của IMF, ước tính của chính phủ cho thấy việc chi trả trợ cấp thẳng vào tài khoản đã tiết kiệm lũy kế khoảng **1,14% GDP** tính tới tháng 3 năm 2021. Chính các tác giả nhắc rằng khó tách tác động này khỏi những thay đổi khác.\n\n> [!EXAMPLE] Ví dụ 4: Khi chi phí mở tài khoản gần bằng không\n> **Dữ liệu:** IMF dẫn một nghiên cứu: xác minh khách hàng giảm từ 1.000 rupee còn 5 rupee nhờ định danh điện tử. Giả sử một tài khoản nhỏ đem lại 60 rupee một năm.\n>\n> **Tính:** trước: 1.000 / 60 = 16,7 năm mới hoàn vốn. Sau: 5 / 60 = 0,08 năm, tức khoảng 1 tháng.\n>\n> **Rút ra:** khách nghèo trước đây bị từ chối vì chi phí, không phải vì ác ý. Hạ tầng rẻ biến họ thành khách hàng.\n\n## 2. Trung Quốc: nền tảng lớn đi trước\n\nỞ Trung Quốc, các công ty tư nhân xây chợ, thanh toán và giao hàng rất nhanh, rồi nhà nước siết quy định sau. Các ngành lõi đạt khoảng 14 nghìn tỷ nhân dân tệ năm 2024, bằng 10,5% GDP, so với 9,9% năm 2023. Nhiều làng chuyên bán hàng trên mạng mọc lên quanh một sản phẩm: vài hộ làm trước, hàng xóm làm theo, rồi xưởng bao bì và xe hàng kéo tới.\n\n| | Đường ray công cộng | Nền tảng tư nhân lớn |\n| :--- | :--- | :--- |\n| Ai trả tiền xây | Ngân sách, phí rất thấp | Nhà đầu tư, thu phí về sau |\n| Tốc độ | Chậm lúc đầu, rộng về sau | Nhanh ở nơi có lãi |\n| Dữ liệu | Người dùng cho phép từng lần | Nằm trong nền tảng |\n| Rủi ro chính | Thiếu tiền duy trì, lộ định danh | Lệ thuộc, phí tăng |\n\n> [!EXAMPLE] Ví dụ 5: Suối Mây học gì từ hai con đường\n> **Tình huống:** bán qua một sàn lớn thì có khách ngay nhưng không giữ được danh sách khách. Tự làm mọi thứ thì chậm và đắt.\n>\n> **Rút ra:** dùng đường ray có sẵn (mã thanh toán, tin nhắn) cho phần ai cũng làm được, và tự giữ phần quý nhất: danh sách khách đã đồng ý và lịch sử đặt hàng.\n\n> [!TIP] Hỏi ba câu về đường ray\n> Ai đặt ray, ai định giá vé, và nếu rời đi bạn mang theo được gì?\n\n> [!NOTE] Góc nhìn Việt Nam\n> Việt Nam pha cả hai: mã thanh toán liên thông do hệ thống ngân hàng dùng chung, trong khi thương mại điện tử tập trung ở vài sàn. Khi viết đề án, hãy nói rõ doanh nghiệp của bạn đang đứng trên đường ray nào.\n\n> [!WARNING] Lỗi hay gặp\n> Gọi một nước là \"thành công\" rồi gán hết công cho công nghệ. Thu nhập, đường sá, giáo dục cũng đổi trong cùng thời gian.\n\n> Nguồn: IMF WP/23/78, Stacking up the Benefits; Cục Thông tin báo chí Ấn Độ 6/3/2026; Cục Thống kê Quốc gia Trung Quốc 30/12/2025. Mức 60 rupee là giả định.",
      "config": {},
      "estimatedMinutes": 55,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i02_lessons",
      "moduleId": "depj_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.4: Bài học cho nước đang phát triển",
      "summary": "Phép thử bốn cột để biết điều gì mang về được; nhìn một làng bán hàng trên mạng và tìm phần chưa kể.",
      "externalUrl": "https://www.youtube.com/watch?v=hikm_efTPQM",
      "contentText": "> Câu hỏi của bài: **chép y nguyên một mô hình tốt mà vẫn thất bại, vì sao?**\n\nHọc xong bài này, bạn lọc một kinh nghiệm nước ngoài bằng bốn câu hỏi và viết thành một bài học dùng được *(CLO1, CLO3)*.\n\n## 1. Phép thử bốn cột\n\n| Câu hỏi | Làng bán hàng trên mạng ở Trung Quốc | Vùng rau Suối Mây |\n| :--- | :--- | :--- |\n| Họ đã làm gì? | Vài hộ mở gian hàng, hàng xóm học theo | Hai hộ từng bán qua mạng xã hội |\n| Nhờ điều kiện nào? | Hàng khô, dễ gửi xa; giao hàng rẻ | Rau tươi, chỉ đi được trong 60 km |\n| Ở ta thiếu gì? | | Kho mát, lịch thu hoạch chung |\n| Thử nhỏ thế nào? | | 24 hộ, một quận, 16 tuần |\n\nNhiều nước đang phát triển rút ra vài điều giống nhau: **hạ tầng dùng chung trước, ứng dụng sau; kỹ năng đi cùng thiết bị; bắt đầu từ việc người dân đã làm hằng ngày; và đo người dùng thật**. Đây là khung để đọc, không phải công thức.\n\n> [!EXAMPLE] Ví dụ 6: Viết một bài học cho ra bài học\n> **Câu yếu:** Việt Nam cần đẩy mạnh thương mại điện tử nông thôn như Trung Quốc.\n>\n> **Câu mạnh:** các làng thành công thường bắt đầu với một mặt hàng dễ gửi và vài hộ làm mẫu. Với rau tươi, phần dễ gửi không có, nên Suối Mây chỉ học phần \"vài hộ làm mẫu\", thử với 24 hộ trong 16 tuần.\n>\n> **Rút ra:** câu mạnh nói rõ học gì, bỏ gì, vì sao, và thử bằng cách nào.\n\n## 2. Ai bị bỏ lại?\n\nTrong 62 hộ, 9 hộ do người trên 65 tuổi làm chính và 6 hộ không có điện thoại thông minh. Nếu đề án chỉ nhận đơn qua ứng dụng, nó giúp hộ khá và làm hộ yếu yếu hơn. Đề cương yêu cầu chiến lược luôn quan tâm đến cộng đồng, nên mỗi bài học mang về phải kèm một câu: *người chưa có công nghệ sẽ tham gia bằng cách nào?*\n\n> [!TIP] Tìm người kể chuyện khác\n> Với mỗi câu chuyện thành công, tìm một nguồn không do chính nước hoặc công ty đó viết.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Từ lúc có Luật Chuyển đổi số, việc ưu tiên hỗ trợ doanh nghiệp nhỏ, hợp tác xã và hộ kinh doanh ở vùng khó khăn được ghi tại Điều 37. Một đề án có phần \"không ai bị bỏ lại\" vì thế vừa đúng đạo lý vừa dễ xin hỗ trợ hơn.\n\n> [!WARNING] Lỗi hay gặp\n> Chỉ kể nơi thành công. Hãy tự hỏi có bao nhiêu làng đã thử và bỏ cuộc mà không ai làm phim về họ.\n\n> Nguồn: phóng sự của VTV24 dùng làm tình huống; Luật 148/2025/QH15, Điều 37. Các con số về hộ là hư cấu.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i02_sources",
      "moduleId": "depj_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.5: Tìm thông tin và chỉ ra khoảng trống",
      "summary": "Đọc ngang để kiểm nguồn, bảng tổng hợp sáu cột và cách viết khoảng trống trong ba câu.",
      "externalUrl": "https://www.youtube.com/watch?v=zJxYI-1eDPQ",
      "contentText": "> Câu hỏi của bài: **mười bài báo cùng viết một con số, vậy con số ấy đáng tin gấp mười?**\n\nHọc xong bài này, bạn kiểm tra một nguồn trong năm phút, lập bảng tổng hợp tài liệu và viết khoảng trống nghiên cứu *(CLO1, CLO4)*.\n\n## 1. Đọc ngang trước khi đọc sâu\n\nĐọc ngang nghĩa là rời trang đang đọc, mở thẻ mới và xem **người khác nói gì về nguồn đó**. Ba bước trong năm phút:\n\n1. Ai viết, sống bằng gì? Công ty bán phần mềm viết báo cáo về lợi ích phần mềm thì cần thêm nguồn khác.\n2. Con số gốc ở đâu? Lần theo tới cơ quan đo ra nó.\n3. Có ai tính ra số khác không, vì sao khác?\n\n> [!EXAMPLE] Ví dụ 7: Mười bài báo, một nguồn\n> **Dữ liệu:** My gom 10 bài viết về tỷ trọng kinh tế số 14,02%. 9 bài dẫn lại thông cáo của Cục Thống kê, 1 bài không ghi nguồn.\n>\n> **Tính:** số nguồn độc lập là 1, không phải 10.\n>\n> **Rút ra:** trong đề án, hãy dẫn thẳng thông cáo gốc. Nó có cả cách tính và phần hạn chế mà bài báo bỏ qua.\n\n## 2. Bảng tổng hợp sáu cột\n\n| Nguồn | Câu hỏi | Dữ liệu | Cách làm | Kết quả | Chưa trả lời |\n| :--- | :--- | :--- | :--- | :--- | :--- |\n| Vu Huynh Quoc (2025) | ICT có làm tăng năng suất cấp tỉnh? | Các tỉnh Việt Nam, 2010 đến 2022 | Dữ liệu bảng động | Có, mạnh hơn ở nơi quản trị tốt | Hộ và hợp tác xã nhỏ hưởng gì? |\n| CSIRO (2021) | Công nghệ góp gì cho tăng trưởng? | Khảo sát doanh nghiệp 2001 đến 2019 | Phân rã năng suất | Tiếp nhận công nghệ là phần lớn | Vì sao nhiều nơi dùng kém hiệu quả? |\n\nCột cuối, đọc từ trên xuống, chính là khoảng trống. Viết nó bằng ba câu: **đã biết gì; chưa biết gì; vì sao chỗ chưa biết đó cản trở quyết định của doanh nghiệp này**.\n\n> [!EXAMPLE] Ví dụ 8: Khoảng trống của nhóm Vy\n> **Viết ra:** nghiên cứu cho thấy ICT gắn với năng suất cao hơn ở cấp tỉnh. Chưa rõ hộ nhỏ trong hợp tác xã có thu nhập cao hơn khi bán trực tiếp qua kênh số hay không. Nếu không biết, Suối Mây không thể quyết định bỏ ra 180 triệu đồng.\n>\n> **Rút ra:** khoảng trống tốt dẫn thẳng tới việc phải đo. Chương 4 sẽ đo đúng điều này.\n\n> [!TIP] Ghi nguồn ngay khi chép\n> Mỗi dòng ghi chú kèm tên, năm, trang, đường dẫn và ngày xem. Tìm lại nguồn ở tuần 8 tốn gấp nhiều lần.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Nguồn gốc nên mở trước: nso.gov.vn (thống kê), congbao.chinhphu.vn (văn bản), trang của bộ quản lý ngành. AI có thể gợi ý từ khóa, nhưng mọi tài liệu nó nêu đều phải được mở và đọc thật.\n\n> [!WARNING] Lỗi hay gặp\n> Viết \"chưa có nghiên cứu nào về vấn đề này\". Câu đó thường có nghĩa là chưa tìm đủ. Hãy nói đã tìm ở đâu, bằng từ khóa gì.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chọn hai nước cho đề tài của nhóm và điền phép thử bốn cột. Gạch chân điều kiện mà ta không có.\n2. Một nước tăng tỷ trọng kinh tế số từ 8,0% lên 11,0% trong 6 năm, nước khác từ 15,0% lên 17,0% trong 4 năm. Nước nào tăng nhanh hơn mỗi năm?\n3. Lập bảng sáu cột với năm nguồn thật và viết khoảng trống bằng ba câu.\n\n> [!NOTE] Đáp án\n> Câu 2: bằng nhau, đều 0,5 điểm phần trăm một năm. Câu 1 đạt khi mỗi nước có ít nhất một điều \"không mang về được\". Câu 3 đạt khi khoảng trống gắn với một quyết định của doanh nghiệp.\n\n> Nguồn: Vu Huynh Quoc, Competitiveness Review 36(4), đọc phần tóm tắt; CSIRO (2021), bản tóm lược. Số bài báo trong ví dụ là giả định.",
      "config": {},
      "estimatedMinutes": 60,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i02_fc",
      "moduleId": "depj_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Kinh nghiệm các nước và tìm thông tin (8 thẻ)",
      "summary": "Tám thẻ về so sánh, bốn nước, bài học và khoảng trống.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "depj_fc02_1",
            "front": "Trước khi so hai nước",
            "back": "Kiểm định nghĩa, mẫu số, năm và người công bố."
          },
          {
            "id": "depj_fc02_2",
            "front": "Trung Quốc 10,5% và 35%",
            "back": "Cùng một nước, đếm hẹp (lõi) và đếm rộng."
          },
          {
            "id": "depj_fc02_3",
            "front": "Trình tự của Estonia",
            "back": "Định danh, chữ ký, trao đổi dữ liệu, rồi mới tới dịch vụ."
          },
          {
            "id": "depj_fc02_4",
            "front": "Tiếp cận và sử dụng",
            "back": "99% có thẻ, 64% dùng thường xuyên: đo người dùng thật."
          },
          {
            "id": "depj_fc02_5",
            "front": "Hạ tầng số công cộng",
            "back": "Đường ray dùng chung cho định danh, thanh toán và dữ liệu."
          },
          {
            "id": "depj_fc02_6",
            "front": "Phép thử bốn cột",
            "back": "Họ làm gì, nhờ gì, ta thiếu gì, thử nhỏ thế nào."
          },
          {
            "id": "depj_fc02_7",
            "front": "Đọc ngang",
            "back": "Rời trang và xem người khác nói gì về nguồn đó."
          },
          {
            "id": "depj_fc02_8",
            "front": "Khoảng trống trong ba câu",
            "back": "Đã biết gì, chưa biết gì, vì sao điều đó cản một quyết định."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i02_quiz",
      "moduleId": "depj_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Kinh nghiệm quốc tế và tìm thông tin (8 câu • 12 phút)",
      "summary": "Tám câu về so sánh quốc tế, bốn nước, bài học mang về và kiểm tra nguồn.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "depj_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao Trung Quốc có thể công bố cả 10,5% lẫn 35%?",
            "options": [
              {
                "id": "a",
                "text": "Một trong hai số là bịa"
              },
              {
                "id": "b",
                "text": "Hai số thuộc hai nước khác nhau"
              },
              {
                "id": "c",
                "text": "Một số chỉ đếm ngành lõi, một số đếm rộng hơn"
              },
              {
                "id": "d",
                "text": "GDP giảm mạnh giữa hai lần đo"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Định nghĩa quyết định con số. Luôn ghi rõ đếm hẹp hay rộng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "depj_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Muốn so phần lõi của Việt Nam với phần lõi 10,5% của Trung Quốc, nên dùng số nào của năm 2025?",
            "options": [
              {
                "id": "a",
                "text": "8,42%"
              },
              {
                "id": "b",
                "text": "14,02%"
              },
              {
                "id": "c",
                "text": "5,6%"
              },
              {
                "id": "d",
                "text": "46,30%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "8,42% là phần lõi. 14,02% đã cộng phần số hóa, còn 46,30% là riêng Bắc Ninh.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "depj_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Tầng nào nên có trước tiên khi xây dịch vụ số, theo kinh nghiệm Estonia?",
            "options": [
              {
                "id": "a",
                "text": "Trang web đẹp"
              },
              {
                "id": "b",
                "text": "Định danh"
              },
              {
                "id": "c",
                "text": "Quảng cáo"
              },
              {
                "id": "d",
                "text": "Trợ lý ảo"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Không biết ai là ai thì không thể ký, trao đổi dữ liệu hay phục vụ đúng người.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "depj_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Ứng dụng của bạn có 800 tài khoản, 280 người dùng trong tháng. Con số nào nên báo cáo là thành quả?",
            "options": [
              {
                "id": "a",
                "text": "800 tài khoản, vì số lớn hơn"
              },
              {
                "id": "b",
                "text": "1.080, tổng của hai số"
              },
              {
                "id": "c",
                "text": "Không số nào"
              },
              {
                "id": "d",
                "text": "280 người dùng thật, tức 35% số tài khoản"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "280 / 800 = 35%. Sử dụng mới tạo ra giá trị; tài khoản chỉ là cơ hội.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "depj_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Điểm khác chính giữa đường ray công cộng và nền tảng tư nhân lớn là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ nền tảng tư nhân dùng điện thoại"
              },
              {
                "id": "b",
                "text": "Đường ray công cộng luôn nhanh hơn"
              },
              {
                "id": "c",
                "text": "Nền tảng tư nhân không có rủi ro"
              },
              {
                "id": "d",
                "text": "Ai xây, ai định phí và ai giữ dữ liệu"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Cả hai đều có ích và có rủi ro. Khác nhau ở quyền quyết định.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "depj_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm muốn mang mô hình làng bán hàng trên mạng về một vùng rau tươi. Bước nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Xin ngân sách cho cả tỉnh ngay"
              },
              {
                "id": "b",
                "text": "Chép nguyên cách làm vì đã thành công"
              },
              {
                "id": "c",
                "text": "Xác định điều kiện còn thiếu rồi thử nhỏ với vài chục hộ"
              },
              {
                "id": "d",
                "text": "Bỏ ý tưởng vì nước khác nhau"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hàng khô gửi xa được, rau tươi thì không. Thử nhỏ cho biết phần nào còn đúng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "depj_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Chín bài báo dẫn cùng một thông cáo. Bạn có mấy nguồn độc lập?",
            "options": [
              {
                "id": "a",
                "text": "1"
              },
              {
                "id": "b",
                "text": "9"
              },
              {
                "id": "c",
                "text": "10"
              },
              {
                "id": "d",
                "text": "0"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chúng lặp lại một phép đo. Hãy dẫn bản gốc và tìm thêm một phép đo khác nếu có.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "depj_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là khoảng trống viết tốt?",
            "options": [
              {
                "id": "a",
                "text": "Chưa có ai nghiên cứu về nông nghiệp"
              },
              {
                "id": "b",
                "text": "Đã biết ICT gắn với năng suất tỉnh, chưa rõ hộ nhỏ có tăng thu nhập khi bán trực tiếp, nên hợp tác xã chưa dám đầu tư"
              },
              {
                "id": "c",
                "text": "Đề tài này rất quan trọng và cấp thiết"
              },
              {
                "id": "d",
                "text": "Nhóm em thích công nghệ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nó nói điều đã biết, điều chưa biết và quyết định đang bị cản.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i03_canvas",
      "moduleId": "depj_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Mô hình kinh doanh trên một trang giấy",
      "summary": "Chín ô của khung mô hình kinh doanh, viết thành giả định có thể sai.",
      "externalUrl": "https://www.youtube.com/watch?v=QoAOzMTLP5s",
      "contentText": "> Câu hỏi của bài: **\"bán rau qua mạng\" đã là một mô hình kinh doanh chưa?**\n\nHọc xong bài này, bạn điền chín ô cho dự án của nhóm và chỉ ra giả định nguy hiểm nhất *(CLO2, CLO3)*.\n\n## 1. Mô hình là gì, và nó để làm gì?\n\nMô hình là bản vẽ lược bớt của thực tế, giữ lại những phần quyết định kết quả. Trong đề án, bạn sẽ gặp hai loại: **mô hình kinh doanh** trả lời \"tạo ra tiền bằng cách nào\", và **mô hình nghiên cứu** trả lời \"điều gì làm thay đổi điều gì\". Bài này nói về loại thứ nhất.\n\n## 2. Chín ô của giỏ rau Suối Mây\n\n| Ô | Nhóm viết |\n| :--- | :--- |\n| Khách hàng | Gia đình bận rộn và văn phòng trong một quận |\n| Giá trị trao đi | 5 kg rau rõ nguồn mỗi tuần, khỏi phải đi chợ |\n| Kênh | Trang đặt hàng, tin nhắn, nhân viên văn phòng giới thiệu |\n| Quan hệ | Đặt theo tháng, tạm dừng được bất cứ lúc nào |\n| Dòng thu | 189 nghìn đồng một giỏ |\n| Nguồn lực | 62 hộ, xe tải nhỏ, danh sách khách đã đồng ý |\n| Hoạt động | Lập lịch thu hoạch, đóng giỏ, giao hàng |\n| Đối tác | Ban quản lý tòa nhà, đơn vị kiểm nghiệm |\n| Chi phí | 125 nghìn đồng mỗi giỏ và 32 triệu đồng mỗi tháng |\n\nMỗi ô là **một giả định**, chưa phải sự thật. Cách đọc đúng: \"Chúng em *tin rằng* gia đình bận rộn sẽ trả 189 nghìn đồng, và sẽ biết mình sai nếu dưới 30% người được hỏi chấp nhận giá đó.\"\n\n> [!EXAMPLE] Ví dụ 1: Tìm giả định nguy hiểm nhất\n> **Dữ liệu:** nhóm chấm mỗi giả định hai điểm từ 1 đến 5: sai thì hại bao nhiêu, và chưa chắc bao nhiêu. Khách trả 189 nghìn đồng: 5 và 4. Hộ giao đủ rau: 4 và 3. Trang đặt hàng chạy ổn: 3 và 1.\n>\n> **Tính:** 5 × 4 = 20; 4 × 3 = 12; 3 × 1 = 3.\n>\n> **Rút ra:** phải kiểm tra giá trước. Nhiều nhóm làm ngược: dành sáu tuần cho trang web, phần chắc chắn nhất.\n\n> [!EXAMPLE] Ví dụ 2: Đổi một ô, cả bản vẽ đổi theo\n> **Tình huống:** An đề nghị đổi khách hàng từ gia đình sang quán ăn. Quán mua 30 kg mỗi lần nhưng đòi giá thấp và trả chậm 30 ngày.\n>\n> **Rút ra:** giá, giao hàng, dòng tiền và cả lời hứa \"rõ nguồn\" đều phải viết lại. Chín ô nối với nhau, nên đừng sửa từng ô riêng lẻ.\n\n> [!TIP] Bắt đầu từ hai ô bên phải\n> Viết khách hàng và giá trị trước. Nếu hai ô ấy mờ, bảy ô còn lại chỉ là trang trí.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Với doanh nghiệp nhỏ ở Việt Nam, ô \"quan hệ\" thường nằm trong điện thoại cá nhân của chủ. Khi người ấy bận, việc bán dừng lại. Chuyển mối quan hệ đó thành danh sách chung, có sự đồng ý của khách, đã là một bước số hóa thật.\n\n> [!WARNING] Lỗi hay gặp\n> Điền đủ chín ô bằng những từ chung như \"chất lượng cao\", \"giá hợp lý\". Nếu đối thủ chép được nguyên câu, câu đó chưa nói gì.\n\n> Nguồn: khung chín ô (Business Model Canvas) của Alexander Osterwalder và Strategyzer, trình bày lại theo kiến thức chung; mọi con số là của hợp tác xã hư cấu.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i03_platform",
      "moduleId": "depj_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Nền tảng, hiệu ứng mạng và bài toán con gà quả trứng",
      "summary": "Bốn mô hình số thường gặp; vì sao thêm người lại thêm giá trị và khi nào thì không.",
      "externalUrl": "https://www.youtube.com/watch?v=5f6E8RSzZLc",
      "contentText": "> Câu hỏi của bài: **chợ chưa có người bán thì không ai tới mua, chưa có người mua thì không ai tới bán; vậy bắt đầu từ ai?**\n\nHọc xong bài này, bạn chọn được loại mô hình số hợp với dự án và kiểm tra xem hiệu ứng mạng có thật hay không *(CLO1, CLO2)*.\n\n## 1. Bốn mô hình hay gặp\n\n| Mô hình | Tiền đến từ đâu | Điểm khó | Ví dụ dễ thấy |\n| :--- | :--- | :--- | :--- |\n| Bán trực tiếp | Chênh giữa giá bán và chi phí | Giao hàng, tồn kho | Giỏ rau Suối Mây |\n| Thuê bao | Phí đều mỗi tháng | Giữ khách | Xem phim trực tuyến |\n| Nền tảng | Hoa hồng trên mỗi giao dịch | Kéo cả hai bên tới | Gọi xe, sàn thương mại |\n| Dữ liệu và quảng cáo | Người bán trả để được nhìn thấy | Lòng tin, quyền riêng tư | Mạng xã hội |\n\n## 2. Hiệu ứng mạng\n\nCó hiệu ứng mạng khi **mỗi người dùng mới làm dịch vụ có ích hơn cho người đã ở đó**. Điện thoại là ví dụ xưa nhất: chiếc đầu tiên vô dụng, chiếc thứ một nghìn làm 999 chiếc kia có giá trị hơn. Trên nền tảng hai phía, người mua kéo người bán tới và ngược lại.\n\n> [!EXAMPLE] Ví dụ 3: Số cặp có thể gặp nhau\n> **Dữ liệu:** chợ A có 10 người bán, 100 người mua. Chợ B có 20 người bán, 200 người mua.\n>\n> **Tính:** A: 10 × 100 = 1.000 cặp. B: 20 × 200 = 4.000 cặp. Quy mô gấp 2, cơ hội gặp nhau gấp 4.\n>\n> **Rút ra:** đây là lý do vài nền tảng thắng lớn. Nhưng cặp \"có thể\" chưa phải cặp \"có ích\": người mua rau chỉ cần vài người bán gần nhà.\n\n**Phép thử nhanh:** nếu ngày mai số khách của Suối Mây tăng gấp đôi, một khách cũ có được lợi gì? Rau không ngon hơn. Chỉ có tuyến giao dày hơn nên rẻ hơn. Đó là **lợi thế quy mô**, không phải hiệu ứng mạng. Nói lẫn hai thứ này là lỗi hội đồng hay bắt nhất.\n\n## 3. Bắt đầu từ phía nào?\n\n1. **Thu hẹp:** một quận, một món, một giờ giao, để ít người vẫn đông.\n2. **Có ích cho một phía ngay cả khi phía kia vắng:** ví dụ sổ thu hoạch giúp hộ trồng dù chưa có đơn.\n3. **Tự đóng vai một phía** lúc đầu: hợp tác xã mua trước rau của 24 hộ.\n\n> [!EXAMPLE] Ví dụ 4: Phí nền tảng và biên lãi\n> **Dữ liệu:** giỏ 189 nghìn đồng, chi phí 125 nghìn khi bán trực tiếp. Nếu bán qua một sàn giả định thu 15% giá bán, hợp tác xã không phải trả 6 nghìn phí thanh toán.\n>\n> **Tính:** phí sàn 189 × 15% = 28,35. Lãi góp mỗi giỏ còn 189 - 119 - 28,35 = 41,65 nghìn đồng, so với 64 khi bán trực tiếp.\n>\n> **Rút ra:** sàn đáng dùng nếu nó mang tới đủ khách mới. Hãy tính xem cần thêm bao nhiêu giỏ mới bù được phần mất.\n\n> [!TIP] Hỏi khách cũ\n> \"Nếu tháng sau chúng em có thêm 1,000 khách, anh chị được gì?\" Câu trả lời cho biết có hiệu ứng mạng hay không.\n\n> [!WARNING] Lỗi hay gặp\n> Chọn mô hình nền tảng vì nghe lớn. Với một hợp tác xã một mặt hàng, bán trực tiếp hoặc thuê bao thường thực tế hơn nhiều.\n\n> Nguồn: kiến thức chung về kinh tế nền tảng; mức phí 15% là giả định, hãy tra biểu phí thật của từng sàn.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i03_research",
      "moduleId": "depj_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Mô hình nghiên cứu: điều gì làm thay đổi điều gì?",
      "summary": "Biến kết quả, biến tác động, biến điều tiết; đọc một nghiên cứu về các tỉnh Việt Nam và vẽ mô hình của nhóm.",
      "externalUrl": "https://www.youtube.com/watch?v=MnfRdTCUIsc",
      "contentText": "> Câu hỏi của bài: **bán trực tiếp giúp nông dân giàu lên, hay nông dân khá giả mới bán trực tiếp được?**\n\nHọc xong bài này, bạn vẽ mô hình nghiên cứu gồm kết quả, tác động, điều kiện và biến phải kiểm soát, rồi viết giả thuyết kiểm chứng được *(CLO1, CLO2)*.\n\n## 1. Bốn vai trong một câu chuyện\n\n| Vai | Câu hỏi | Trong đề án Suối Mây |\n| :--- | :--- | :--- |\n| Kết quả | Ta muốn điều gì đổi? | Thu nhập tháng của hộ |\n| Tác động | Ta làm gì khác đi? | Tham gia bán giỏ rau |\n| Điều kiện | Khi nào tác động mạnh hơn? | Hộ có điện thoại thông minh hay không |\n| Kiểm soát | Điều gì khác cũng làm kết quả đổi? | Diện tích, thời tiết, giá chung |\n\nGiả thuyết viết từ bảng này: *hộ tham gia bán giỏ rau có thu nhập tăng nhiều hơn hộ không tham gia trong cùng thời gian, và mức tăng lớn hơn ở hộ có điện thoại thông minh.* Nó có thể sai, nên nó có ích.\n\n## 2. Học từ một nghiên cứu về Việt Nam\n\nVu Huynh Quoc (Competitiveness Review) dùng số liệu các tỉnh Việt Nam từ 2010 đến 2022. Kết quả là năng suất tổng hợp của tỉnh. Tác động là ICT. Điều kiện là chất lượng quản trị và hạ tầng. Phần tóm tắt cho biết ICT làm tăng năng suất, và **tỉnh quản trị tốt, hạ tầng tốt hưởng lợi nhiều hơn**. Bạn có thể mượn đúng khung đó và thu nhỏ xuống một hợp tác xã.\n\n> [!EXAMPLE] Ví dụ 5: Điều kiện làm thay đổi câu trả lời\n> **Dữ liệu:** giả sử 12 hộ có điện thoại thông minh tăng thêm 2,0 triệu đồng, 12 hộ không có tăng thêm 1,2 triệu.\n>\n> **Tính:** trung bình chung (12 × 2,0 + 12 × 1,2) / 24 = 1,6 triệu đồng.\n>\n> **Rút ra:** nếu chỉ báo cáo 1,6, bạn giấu mất nhóm hưởng ít. Mô hình có điều kiện giúp thấy ai cần được giúp thêm.\n\n> [!EXAMPLE] Ví dụ 6: Mũi tên có thể quay ngược\n> **Tình huống:** Đức thấy hộ tham gia có thu nhập cao hơn và kết luận mô hình hiệu quả. My hỏi: \"Có phải hộ khá sẵn mới dám đăng ký?\"\n>\n> **Rút ra:** phải biết thu nhập **trước** khi tham gia của cả hai nhóm. Vì thế nhóm ghi số liệu trước ngày thử nghiệm, không phải sau.\n\n> [!TIP] Vẽ mũi tên, rồi thử xóa nó\n> Với mỗi mũi tên, viết một cách giải thích khác cho cùng hiện tượng. Mũi tên nào không còn đối thủ mới đáng tin.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Số liệu cấp tỉnh có sẵn tại Cục Thống kê và rất hợp để làm phần bối cảnh. Từ năm 2025 số tỉnh thành còn 34 thay vì 63, nên hãy kiểm tra xem hai năm bạn so có cùng cách chia địa giới không.\n\n> [!WARNING] Lỗi hay gặp\n> Vẽ mô hình mười biến cho bài làm chín tuần. Ba hoặc bốn biến đo được tốt hơn mười biến tưởng tượng.\n\n> Nguồn: Vu Huynh Quoc, Institutional quality and infrastructure as catalyst to the effects of ICT on provincial total factor productivity, đọc phần tóm tắt, DOI 10,1108/CR-03-2025-0105. Số hộ trong ví dụ là giả định.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i03_survey",
      "moduleId": "depj_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.4: Hỏi 240 người: thích khác với trả tiền",
      "summary": "Đọc tệp khảo sát, ba con số thu hẹp dần và cách hỏi để người ta không nói cho vui lòng mình.",
      "externalUrl": "https://www.youtube.com/watch?v=n34OnLnKzIg",
      "contentText": "> Câu hỏi của bài: **145 trên 240 người nói thích giỏ rau, vậy nên chuẩn bị 145 giỏ?**\n\nHọc xong bài này, bạn thiết kế câu hỏi khảo sát ít lệch và ước lượng nhu cầu từ hành vi thay vì lời khen *(CLO2, CLO4)*.\n\n## 1. Phễu của lời nói và việc làm\n\nNhóm Vy hỏi 240 người trong một quận: 130 gia đình, 74 người ở văn phòng, 36 sinh viên. Tệp survey.csv nằm ở trang \"Dữ liệu và sổ số chuẩn\".\n\n| Mức độ | Số người | Tỷ lệ |\n| :--- | ---: | ---: |\n| Nói rất thích (4 hoặc 5 điểm) | 145 | 60% |\n| Chấp nhận giá từ 189 nghìn đồng | 104 | 43% |\n| Vừa thích vừa chấp nhận giá | 65 | 27% |\n| Trả trước cho một giỏ thử | 24 | 10% |\n\nTừ 60% xuống 10%. Không ai nói dối: người ta **lịch sự** với sinh viên. Con số để tính công suất là 24, không phải 145.\n\n> [!EXAMPLE] Ví dụ 7: Chọn khách bằng bảng chéo\n> **Dữ liệu:** trả trước: 10 trên 130 gia đình, 12 trên 74 người ở văn phòng, 2 trên 36 sinh viên.\n>\n> **Tính:** 10 / 130 = 7,7%; 12 / 74 = 16,2%; 2 / 36 = 5,6%.\n>\n> **Rút ra:** văn phòng nhỏ hơn về số người nhưng trả tiền nhiều gấp đôi, lại nhận hàng cùng một chỗ. Nhóm đưa văn phòng lên khách hàng số một.\n\n> [!EXAMPLE] Ví dụ 8: Giá nào đem lại nhiều nhất?\n> **Dữ liệu:** số người chấp nhận: 162 ở giá 169 nghìn đồng, 104 ở giá 189, 58 ở giá 209. Chi phí mỗi giỏ 125.\n>\n> **Tính:** 162 × 44 = 7.128; 104 × 64 = 6.656; 58 × 84 = 4.872 nghìn đồng.\n>\n> **Rút ra:** giá 169 nhỉnh hơn 7%, nhưng cần đóng và giao thêm 56% số giỏ. Xe và người của Suối Mây không kham nổi, nên nhóm chọn 189 và ghi rõ lý do.\n\n## 2. Hỏi sao cho ít lệch\n\n| Câu hỏi lệch | Câu hỏi tốt hơn |\n| :--- | :--- |\n| Bạn có muốn ăn rau sạch, tốt cho sức khỏe không? | Tuần trước bạn mua rau ở đâu, hết bao nhiêu? |\n| Bạn sẽ dùng dịch vụ này chứ? | Bạn có đặt trước một giỏ cho thứ Sáu này không? |\n\n> [!TIP] Thử bảng hỏi với năm người\n> Nhờ họ đọc to điều họ nghĩ khi trả lời. Hai câu khó hiểu sẽ lộ ra trong mười phút.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Tên, số điện thoại, địa chỉ là dữ liệu cá nhân, được Luật Bảo vệ dữ liệu cá nhân số 91/2025/QH15 bảo vệ. Hãy nói rõ mục đích, xin đồng ý, chỉ thu thứ cần dùng và xóa sau khi xong đề án. Tệp của khóa học chỉ có mã, không có tên.\n\n> [!WARNING] Lỗi hay gặp\n> Chỉ hỏi bạn bè rồi viết \"người tiêu dùng Việt Nam\". Hãy viết đúng ai đã trả lời, ở đâu, bao nhiêu người.\n\n> Nguồn: tệp survey.csv do máy tính mô phỏng cho khóa học; Luật 91/2025/QH15.",
      "config": {},
      "estimatedMinutes": 60,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i03_feasible",
      "moduleId": "depj_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.5: Khả thi hay không: phép tính trên một giỏ rau",
      "summary": "Lãi góp, điểm hòa vốn, công suất và bốn loại khả thi mà hội đồng sẽ hỏi.",
      "externalUrl": "https://www.youtube.com/watch?v=-y6JlCtwiw4",
      "contentText": "> Câu hỏi của bài: **mỗi giỏ lãi 64 nghìn đồng, sao tháng đầu vẫn lỗ?**\n\nHọc xong bài này, bạn tính lãi góp và điểm hòa vốn, rồi kết luận về bốn loại khả thi *(CLO2, CLO3)*.\n\n## 1. Bóc một giỏ rau\n\n| Khoản | Nghìn đồng một giỏ |\n| :--- | ---: |\n| Giá bán | 189 |\n| Trả cho hộ trồng: 5 kg × 15 | 75 |\n| Đóng gói | 12 |\n| Giao hàng | 32 |\n| Phí thanh toán | 6 |\n| **Lãi góp** | **64** |\n\nLãi góp chưa phải lãi. Nó còn phải trả phần **cố định mỗi tháng 32 triệu đồng**: hai nhân viên 20, phần mềm 4,8, quảng bá 6, chi khác 1,2.\n\n> [!EXAMPLE] Ví dụ 9: Điểm hòa vốn\n> **Tính:** 32.000 / 64 = 500 giỏ một tháng, khoảng 115 giỏ một tuần (một tháng có 4,33 tuần).\n>\n> **Kiểm tra:** ở 800 giỏ: 800 × 64 - 32.000 = 19.200 nghìn đồng, tức lãi 19,2 triệu đồng một tháng.\n>\n> **Rút ra:** vốn ban đầu 180 triệu đồng hoàn lại sau 180 / 19,2 = 9,4 tháng nếu bán đều 800 giỏ. Chữ \"nếu\" đó là việc của Chương 5.\n\n## 2. Bốn câu hỏi khả thi\n\n| Loại | Câu hỏi | Bằng chứng của nhóm Vy |\n| :--- | :--- | :--- |\n| Thị trường | Có ai trả tiền không? | 24 người trả trước trong 240 |\n| Kỹ thuật | Có làm được bằng công cụ có sẵn? | Biểu mẫu, mã thanh toán, bảng tính |\n| Vận hành | Người và xe có kham nổi? | Tối đa 1.200 giỏ một tháng |\n| Tài chính | Có đủ tiền đến ngày hòa vốn? | Cần 500 giỏ một tháng |\n\n> [!EXAMPLE] Ví dụ 10: Khoản nào đáng sửa nhất?\n> **Dữ liệu:** giảm 25% phí giao hàng nhờ giao theo tòa nhà: 32 còn 24 nghìn đồng.\n>\n> **Tính:** lãi góp 64 + 8 = 72; hòa vốn 32.000 / 72 = 444 giỏ, bớt 56 giỏ mỗi tháng.\n>\n> **Rút ra:** một thay đổi về cách giao có tác dụng hơn một trang web mới. Hãy tìm khoản lớn và sửa được.\n\n> [!TIP] Trả công cho mình trong bảng tính\n> Nhiều đề án \"có lãi\" vì quên tính công của người sáng lập. Ghi một mức lương thật, dù chưa nhận.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Hộ trồng nhận 15 nghìn đồng một kg thay vì 11 từ thương lái. Với hợp tác xã, giá thu mua cao hơn không phải là chi phí phải cắt đầu tiên; nó là lý do dự án tồn tại.\n\n> [!WARNING] Lỗi hay gặp\n> Chia vốn cho lãi góp để ra thời gian hoàn vốn. Phải trừ chi phí cố định trước.\n\n> Nguồn: phép tính hòa vốn là kiến thức chung; mọi con số của Suối Mây là giả định.",
      "config": {},
      "estimatedMinutes": 55,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i03_green",
      "moduleId": "depj_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.6: Môi trường và cộng đồng nằm ngay trong mô hình",
      "summary": "Dấu chân của công nghệ, ba chỉ số xanh đo được và cách viết phần này mà không sáo.",
      "externalUrl": "https://www.youtube.com/watch?v=8w48Lv95eik",
      "contentText": "> Câu hỏi của bài: **làm qua mạng thì chẳng tốn giấy, vậy là xanh rồi?**\n\nHọc xong bài này, bạn đưa ít nhất hai chỉ số môi trường và một chỉ số cộng đồng vào mô hình, có cách đo *(CLO3)*.\n\n## 1. Công nghệ cũng có dấu chân\n\nTheo Báo cáo Kinh tế số 2024 của UNCTAD: ngành ICT phát thải khoảng 1,5% đến 3,2% khí nhà kính toàn cầu năm 2020; các trung tâm dữ liệu dùng 460 TWh điện năm 2022; làm ra một máy tính 2 kg cần khoảng 800 kg nguyên liệu; và chỉ **24%** rác điện tử liên quan được thu gom chính thức. Nói \"số\" không có nghĩa là \"sạch\".\n\n## 2. Hai cột: lợi và hại\n\n| Dự án làm giảm | Dự án làm tăng |\n| :--- | :--- |\n| Rau bỏ đi, nhờ biết trước số đơn | Chuyến xe giao lẻ |\n| Túi ni lông, nhờ thùng dùng lại | Nước rửa thùng |\n| Chuyến đi chợ của từng nhà | Điện thoại, máy in mới |\n\n> [!EXAMPLE] Ví dụ 11: Giao từng nhà và giao theo tòa nhà\n> **Dữ liệu:** 40 giỏ mỗi ngày. Giao từng nhà đi 60 km; gom về 5 tòa nhà đi 24 km. Giả định xe tải nhỏ thải 0,2 kg CO2 mỗi km.\n>\n> **Tính:** 60 × 0,2 / 40 = 0,30 kg mỗi giỏ; 24 × 0,2 / 40 = 0,12 kg mỗi giỏ, giảm 60%.\n>\n> **Rút ra:** cùng một thay đổi vừa giảm chi phí ở Bài 3.5 vừa giảm phát thải. Tìm những thay đổi có lợi hai đầu như vậy trước.\n\n## 3. Ba chỉ số đủ dùng\n\n1. **Rau bỏ:** kg bỏ chia kg thu hoạch, mục tiêu từ 18% xuống 10% sau một năm.\n2. **Phát thải giao hàng:** km chia số giỏ, ghi từ đồng hồ xe.\n3. **Cộng đồng:** thu nhập của hộ tham gia, và số hộ yếu thế được tham gia (người lớn tuổi, không có điện thoại thông minh).\n\n> [!EXAMPLE] Ví dụ 12: Mục tiêu 10% đáng bao nhiêu?\n> **Tính:** 40.000 kg × (18% - 10%) = 3.200 kg rau được cứu mỗi tháng; bán theo giá thương lái được 3.200 × 11 = 35.200 nghìn đồng, tức 35,2 triệu đồng.\n>\n> **Rút ra:** giảm lãng phí có thể đem lại nhiều hơn cả lãi từ giỏ rau. Phần \"xanh\" trở thành phần mạnh nhất của đề án.\n\n> [!TIP] Ghi cả điều xấu đi\n> Một bảng chỉ có dấu cộng làm người chấm nghi ngờ. Nêu một điều xấu đi và cách giảm nó sẽ làm cả phần này đáng tin.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Chuẩn đầu ra CLO3 của môn học đòi chiến lược \"luôn quan tâm đến bảo vệ môi trường, phục vụ cộng đồng, phát triển xã hội\". Phần này vì thế có điểm riêng trong báo cáo, không phải đoạn văn kết bài cho đẹp.\n\n> [!WARNING] Lỗi hay gặp\n> Viết \"dự án góp phần bảo vệ môi trường\" mà không có đơn vị đo. Không đo được thì đừng hứa.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Điền chín ô cho dự án của nhóm, rồi chấm mỗi giả định theo \"hại bao nhiêu\" và \"chưa chắc bao nhiêu\". Giả định nào phải thử trước?\n2. Một sản phẩm bán 120 nghìn đồng, chi phí biến đổi 85 nghìn, chi phí cố định 21 triệu đồng một tháng. Tính điểm hòa vốn và lãi khi bán 900 sản phẩm.\n3. Viết hai chỉ số môi trường và một chỉ số cộng đồng cho dự án, kèm cách lấy số liệu và một điều xấu đi.\n\n> [!NOTE] Đáp án\n> Câu 2: 21.000 / 35 = 600 sản phẩm; 900 × 35 - 21.000 = 10.500 nghìn đồng, tức 10,5 triệu đồng. Câu 1 đạt khi giả định đứng đầu nói về khách hàng hoặc nguồn cung. Câu 3 đạt khi mỗi chỉ số có đơn vị và người ghi.\n\n> Nguồn: UNCTAD, thông cáo báo chí về Digital Economy Report 2024, ngày 10/7/2024. Hệ số 0,2 kg CO2 mỗi km là giả định để tập tính.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i03_fc",
      "moduleId": "depj_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Mô hình và tính khả thi (9 thẻ)",
      "summary": "Chín thẻ về mô hình kinh doanh, nền tảng, nghiên cứu, khảo sát, hòa vốn và chỉ số xanh.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "depj_fc03_1",
            "front": "Mô hình kinh doanh",
            "back": "Bản vẽ gọn về cách tạo ra, trao đi và thu về giá trị."
          },
          {
            "id": "depj_fc03_2",
            "front": "Giả định nguy hiểm nhất",
            "back": "Sai thì hại lớn và hiện còn chưa chắc: phải thử trước."
          },
          {
            "id": "depj_fc03_3",
            "front": "Hiệu ứng mạng",
            "back": "Mỗi người dùng mới làm dịch vụ có ích hơn cho người cũ."
          },
          {
            "id": "depj_fc03_4",
            "front": "Lợi thế quy mô",
            "back": "Làm nhiều thì chi phí mỗi đơn vị giảm."
          },
          {
            "id": "depj_fc03_5",
            "front": "Biến điều tiết",
            "back": "Điều kiện làm tác động mạnh lên hoặc yếu đi."
          },
          {
            "id": "depj_fc03_6",
            "front": "Phễu khảo sát của Suối Mây",
            "back": "145 thích, 104 chấp nhận giá, 24 trả trước."
          },
          {
            "id": "depj_fc03_7",
            "front": "Lãi góp",
            "back": "Giá bán trừ chi phí biến đổi của một đơn vị."
          },
          {
            "id": "depj_fc03_8",
            "front": "Điểm hòa vốn",
            "back": "Chi phí cố định chia lãi góp; ở Suối Mây là 500 giỏ một tháng."
          },
          {
            "id": "depj_fc03_9",
            "front": "Dấu chân số",
            "back": "Điện, nguyên liệu, rác điện tử và chuyến giao hàng do dịch vụ số gây ra."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i03_quiz",
      "moduleId": "depj_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Mô hình kinh tế số và tính khả thi (8 câu • 13 phút)",
      "summary": "Tám câu về khung kinh doanh, nền tảng, mô hình nghiên cứu, khảo sát, hòa vốn và môi trường.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 13,
        "questions": [
          {
            "id": "depj_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nên coi mỗi ô của khung kinh doanh là một giả định?",
            "options": [
              {
                "id": "a",
                "text": "Vì nhóm không cần làm theo"
              },
              {
                "id": "b",
                "text": "Vì khung chỉ để trang trí"
              },
              {
                "id": "c",
                "text": "Vì nó có thể sai và cần được kiểm tra"
              },
              {
                "id": "d",
                "text": "Vì giảng viên đã xác nhận rồi"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Viết thành \"chúng em tin rằng\" giúp nhóm biết phải tìm bằng chứng gì.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "depj_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Khách của Suối Mây tăng gấp đôi làm tuyến giao rẻ hơn, còn rau vẫn thế. Đây là gì?",
            "options": [
              {
                "id": "a",
                "text": "Lợi thế quy mô"
              },
              {
                "id": "b",
                "text": "Hiệu ứng mạng"
              },
              {
                "id": "c",
                "text": "Độc quyền dữ liệu"
              },
              {
                "id": "d",
                "text": "Trợ cấp chéo"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chi phí mỗi đơn vị giảm khi làm nhiều. Hiệu ứng mạng đòi giá trị của dịch vụ tăng theo số người dùng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "depj_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Trong mô hình \"tham gia bán giỏ rau làm tăng thu nhập, mạnh hơn ở hộ có điện thoại thông minh\", điện thoại thông minh đóng vai gì?",
            "options": [
              {
                "id": "a",
                "text": "Kết quả"
              },
              {
                "id": "b",
                "text": "Điều kiện làm tác động mạnh hơn hay yếu đi"
              },
              {
                "id": "c",
                "text": "Tác động chính"
              },
              {
                "id": "d",
                "text": "Nguồn dữ liệu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nó không trực tiếp là kết quả hay nguyên nhân chính, mà cho biết tác động lớn nhất ở đâu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "depj_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Trong 240 người, 145 người thích, 104 chấp nhận giá và 24 trả trước. Con số nào nên dùng để tính công suất ban đầu?",
            "options": [
              {
                "id": "a",
                "text": "145"
              },
              {
                "id": "b",
                "text": "104"
              },
              {
                "id": "c",
                "text": "240"
              },
              {
                "id": "d",
                "text": "24"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Trả tiền là hành vi thật, 24 / 240 = 10%. Hai con số lớn hơn chỉ là lời nói.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "depj_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Giá bán 189, chi phí biến đổi 125, chi phí cố định 32.000 (nghìn đồng một tháng). Cần bán bao nhiêu giỏ để hòa vốn?",
            "options": [
              {
                "id": "a",
                "text": "169"
              },
              {
                "id": "b",
                "text": "256"
              },
              {
                "id": "c",
                "text": "800"
              },
              {
                "id": "d",
                "text": "500"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "32.000 / (189 - 125) = 32.000 / 64 = 500.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "depj_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Một dự án có lãi góp dương nhưng vẫn lỗ mỗi tháng. Giải thích nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Giá bán thấp hơn chi phí biến đổi"
              },
              {
                "id": "b",
                "text": "Không có chi phí cố định"
              },
              {
                "id": "c",
                "text": "Số lượng bán chưa đủ bù chi phí cố định"
              },
              {
                "id": "d",
                "text": "Bán quá nhiều so với hòa vốn"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lãi góp dương nghĩa là càng bán càng tiến gần hòa vốn. Cần thêm lượng bán hoặc giảm chi phí cố định.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "depj_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Theo số liệu UNCTAD dẫn, khoảng bao nhiêu rác điện tử liên quan tới công nghệ số được thu gom chính thức?",
            "options": [
              {
                "id": "a",
                "text": "Khoảng 24%"
              },
              {
                "id": "b",
                "text": "Khoảng 90%"
              },
              {
                "id": "c",
                "text": "Khoảng 60%"
              },
              {
                "id": "d",
                "text": "Khoảng 3%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phần lớn còn lại đi ra ngoài hệ thống. Vì vậy vòng đời thiết bị phải có trong đề án số.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "depj_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Đề án nào thể hiện CLO3 về môi trường và cộng đồng rõ nhất?",
            "options": [
              {
                "id": "a",
                "text": "Ghi khẩu hiệu \"vì hành tinh xanh\" ở trang đầu"
              },
              {
                "id": "b",
                "text": "Đo rau bỏ, km mỗi giỏ và thu nhập hộ, kèm người ghi số"
              },
              {
                "id": "c",
                "text": "Hứa trồng cây khi có lãi"
              },
              {
                "id": "d",
                "text": "Nói công nghệ số không gây ô nhiễm"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chỉ số, cách đo và người chịu trách nhiệm biến lời hứa thành chiến lược.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 13,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i03_projectfile",
      "moduleId": "depj_m03",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, nhóm: Hồ sơ đề án",
      "summary": "Tuần 1 đến 9: đề cương sơ bộ, bảng nguồn, khảo sát, bảng tính khả thi, kế hoạch và biên bản, chấm theo rubric làm việc nhóm của đề cương.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để hỏi lại khái niệm, gợi ý câu hỏi phỏng vấn, kiểm tra công thức bảng tính và chính tả. Biên bản, số liệu thu được và nhận xét phải do chính nhóm làm. Không đưa tên, số điện thoại hay chuyện riêng của người được hỏi vào công cụ AI. Cuối bài ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 5 người, làm từ tuần 1 đến tuần 9. Đây là **hồ sơ làm việc** của đề án: từ ý tưởng, qua số liệu, tới kế hoạch *(CLO2, CLO4, CLO5)*:\n\n| Tuần | Nộp vào hồ sơ | Dựa vào bài |\n| :---: | :--- | :---: |\n| 1 | Đề cương sơ bộ hai trang, điểm bốn phép thử, thỏa thuận nhóm | 1.5 |\n| 2 | Bảng tổng hợp ít nhất sáu nguồn, khoảng trống viết trong ba câu | 2.5 |\n| 3, 4 | Khung kinh doanh, bảng hỏi, dữ liệu ẩn danh từ ít nhất 30 người | 3.1 - 3.4 |\n| 4, 5 | Bảng tính hòa vốn và một chỉ số môi trường hoặc cộng đồng | 3.5, 3.6 |\n| 6, 7 | Ba kịch bản, NPV, đường găng, bảng rủi ro, cửa dừng | 5.1 - 5.5 |\n| 8, 9 | Bảng so phương án, biên bản, bảng đóng góp cả nhóm đã đồng ý | 6.3 |\n\n**Sản phẩm:** một thư mục có đánh số, kèm bảng tính mở được công thức. Số người hỏi và số nguồn là gợi ý của khóa mở; tại trường, hãy theo quy định của giảng viên. Nhóm chưa có doanh nghiệp để tìm hiểu có thể dùng bộ dữ liệu Suối Mây và chọn một câu hỏi khác câu hỏi trong bài học.\n\n> [!TIP] Nộp dần, đừng nộp dồn\n> Mỗi cuối tuần dành 15 phút để đưa đúng một tệp vào thư mục. Khi viết báo cáo, bạn chỉ còn việc ghép và sửa.\n\n> [!WARNING] Xin phép trước khi hỏi\n> Nói rõ mục đích, để người trả lời tự nguyện, không ghi tên, và chỉ thu những gì thật sự cần. Không có dữ liệu thì ghi là chưa có, tuyệt đối không tự điền.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Thái độ tham gia (CLO4)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Nộp đều theo lịch, giữ thỏa thuận nhóm, bảng đóng góp được cả nhóm đồng ý."
          },
          {
            "criterion": "Kỹ năng thảo luận (CLO4)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Biên bản cho thấy có tranh luận, có người phản bác, quyết định rõ việc, người, ngày."
          },
          {
            "criterion": "Chất lượng đóng góp ý kiến (CLO2, CLO5)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Dữ liệu tự thu và ẩn danh, bảng tính mở được công thức, giả định ghi rõ và được cập nhật khi có tin mới."
          }
        ]
      },
      "estimatedMinutes": 600,
      "sortOrder": 8
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i04_paradox",
      "moduleId": "depj_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Công nghệ có làm thế giới giàu lên không?",
      "summary": "Nghịch lý năng suất, hàng trăm ước lượng gom lại và lý do các nghiên cứu không đồng ý với nhau.",
      "externalUrl": "https://www.youtube.com/watch?v=cvAexoCTdPQ",
      "contentText": "> Câu hỏi của bài: **máy tính có ở khắp nơi, sao từng có lúc không thấy chúng trong số liệu năng suất?**\n\nHọc xong bài này, bạn trình bày công bằng bằng chứng về tác động của ICT tới tăng trưởng và nêu ba lý do các kết quả khác nhau *(CLO1)*.\n\n## 1. Câu đố và các câu trả lời\n\nCuối thập niên 1980, nhà kinh tế Robert Solow nhận xét rằng thấy máy tính ở mọi nơi, trừ trong số liệu năng suất. Câu đùa ấy trở thành tên gọi **nghịch lý năng suất** và kéo theo hàng trăm nghiên cứu. Khi có nhiều nghiên cứu, cách đọc tốt là tìm **phân tích tổng hợp**: một bài gom kết quả của nhiều bài và kiểm tra xem kết quả \"đẹp\" có được đăng nhiều hơn không.\n\n| Nghiên cứu tổng hợp | Gom bao nhiêu | Kết luận chính |\n| :--- | :--- | :--- |\n| Cardona và cộng sự (2013) | Tổng quan các nghiên cứu thực nghiệm | Phần lớn thấy tác động dương; cách đo rất quan trọng |\n| Polák (2016) | Hơn 800 ước lượng từ hơn 70 nghiên cứu | Có thiên lệch công bố mạnh; tác động thật nhỏ hơn nhiều so với con số từng báo cáo |\n| Stanley và cộng sự (2018) | 466 ước lượng từ 59 nghiên cứu | Trung bình có đóng góp dương; điện thoại di động mạnh khoảng gấp đôi điện thoại cố định; ít bằng chứng về Internet |\n\nBa nghiên cứu không trái ngược. Chúng cùng nói: **có tác động, nhưng nhỏ hơn lời quảng cáo và không đều**. Đó là câu an toàn để viết trong báo cáo.\n\n> [!EXAMPLE] Ví dụ 1: Vì sao thiên lệch công bố làm ta lạc quan\n> **Dữ liệu:** giả sử có 10 nghiên cứu đo cùng một tác động: 6 bài thấy 0,1, 4 bài thấy 0,6. Tạp chí chỉ đăng 4 bài \"đẹp\" và 1 bài thấp.\n>\n> **Tính:** trung bình thật (6 × 0,1 + 4 × 0,6) / 10 = 0,30; trung bình đọc được (4 × 0,6 + 0,1) / 5 = 0,50.\n>\n> **Rút ra:** người đọc thấy tác động lớn hơn thật khoảng 67%. Các câu chuyện thành công của doanh nghiệp cũng bị lọc như vậy.\n\n## 2. Ba lý do kết quả khác nhau\n\n1. **Độ trễ:** mua máy năm nay, đổi cách làm mất nhiều năm.\n2. **Đo lường:** dịch vụ tốt hơn mà giá không đổi thì số liệu không thấy.\n3. **Điều kiện:** kỹ năng, quản trị, hạ tầng. Một nghiên cứu 62 quốc gia giai đoạn 2000 đến 2006 (Yousefi, 2011) thấy ICT đóng góp lớn ở nhóm thu nhập cao và trung bình cao, nhưng không thấy ở nhóm trung bình thấp.\n\n> [!EXAMPLE] Ví dụ 2: Độ trễ ở Suối Mây\n> **Tình huống:** tháng đầu dùng phiếu giao điện tử, thời gian nhập liệu tăng từ 40 lên 65 phút mỗi ngày. Cô Lành muốn bỏ. Đến tháng thứ ba còn 25 phút.\n>\n> **Rút ra:** đánh giá ở tháng đầu sẽ kết luận công nghệ có hại. Hãy ghi trước ngày đo và lý do chọn ngày đó.\n\n> [!TIP] Đọc phân tích tổng hợp trước, bài lẻ sau\n> Một bài tổng hợp tốt tiết kiệm nhiều tuần và cho bạn sẵn danh sách nghiên cứu gốc.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Trong thời kỳ các nghiên cứu trên thu thập số liệu, Việt Nam còn ở nhóm thu nhập thấp hoặc trung bình thấp. Vì thế đừng lấy kết quả của nước giàu làm dự báo cho ta; hãy tìm nghiên cứu về Việt Nam, như ở bài sau.\n\n> [!WARNING] Lỗi hay gặp\n> Chọn đúng một nghiên cứu nói điều mình thích. Nếu biết có bài trái ngược mà không nêu, đó là giấu bằng chứng.\n\n> Nguồn: Cardona và cộng sự, Information Economics and Policy (2013); Polák, Information Economics and Policy (2016); Stanley và cộng sự, Journal of Economic Surveys (2018); Yousefi, Economics of Innovation and New Technology (2011), đều đọc phần tóm tắt.",
      "config": {},
      "estimatedMinutes": 55,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i04_vietnam",
      "moduleId": "depj_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Ngành CNTT và truyền thông đóng góp gì cho Việt Nam?",
      "summary": "Phân rã tăng trưởng năng suất, khoảng cách giữa doanh thu với giá trị tăng thêm và chuyện của các tỉnh điện tử.",
      "externalUrl": "https://www.youtube.com/watch?v=_F7AXuhYA7M",
      "contentText": "> Câu hỏi của bài: **doanh thu công nghiệp công nghệ số 215 tỷ USD, vậy Việt Nam kiếm được 215 tỷ USD?**\n\nHọc xong bài này, bạn giải thích đóng góp của ICT vào năng suất và phân biệt \"bán ra nhiều\" với \"giữ lại được nhiều\" *(CLO1, CLO2)*.\n\n## 1. Phân rã tăng trưởng\n\nSản lượng trên mỗi lao động tăng nhờ hai nguồn: **thêm máy móc cho mỗi người**, và **dùng tốt hơn những gì đang có**. Nguồn thứ hai gọi là năng suất tổng hợp (TFP), viết theo cách quen thuộc:\n\n$$g_{Y/L} = \\text{thêm vốn} + g_{\\text{TFP}}$$\n\nNhóm nghiên cứu của CSIRO dùng số liệu doanh nghiệp Việt Nam và tách kỹ hơn cho giai đoạn 2015 đến 2019:\n\n| Nguồn tăng trưởng | Điểm phần trăm mỗi năm |\n| :--- | ---: |\n| Thêm vốn cho mỗi lao động | 3,06 |\n| Nâng đường biên công nghệ | 0,63 |\n| Tiếp nhận công nghệ | 3,25 |\n| Hiệu quả sử dụng | -1,31 |\n| **Tổng (làm tròn)** | **5,64** |\n\nDòng âm là dòng đáng đọc nhất: doanh nghiệp mua công nghệ nhanh, nhưng nhiều nơi **dùng chưa tới**. Nếu nhóm đi sau theo kịp, mức tăng có thể là 6,95% thay vì 5,64%. Đây là cơ hội cho các đề án như của bạn: phần thiếu nằm ở cách dùng, không ở số máy.\n\n## 2. Bán nhiều và giữ lại nhiều\n\n> [!EXAMPLE] Ví dụ 3: Từ doanh thu xuống giá trị tăng thêm\n> **Dữ liệu:** năm 2025: doanh thu công nghiệp công nghệ số khoảng 215 tỷ USD, xuất khẩu 172 tỷ USD; giá trị tăng thêm phần lõi của kinh tế số khoảng 43,3 tỷ USD.\n>\n> **Tính:** xuất khẩu / doanh thu = 172 / 215 = 80%. Giá trị tăng thêm / doanh thu = 43,3 / 215 = 20%.\n>\n> **Rút ra:** hai nguồn không cùng phạm vi, nên 20% chỉ là ước lượng thô. Dù vậy hình ảnh khá rõ: phần lớn giá trị là linh kiện nhập về, lắp ráp rồi xuất đi.\n\n> [!EXAMPLE] Ví dụ 4: Khi một ngành hắt hơi\n> **Dữ liệu:** năm 2024, sản xuất điện tử chiếm hơn 32% giá trị tăng thêm của kinh tế số. Giả sử ngành này giảm 10% vì thế giới mua ít đi.\n>\n> **Tính:** 32% × 10% = 3,2%. Các phần khác phải tăng 3,2 / 68 = 4,7% chỉ để giữ nguyên tổng.\n>\n> **Rút ra:** điều này từng xảy ra: Cục Thống kê giải thích tỷ trọng đi ngang năm 2022 và 2023 bằng nhu cầu điện tử thế giới yếu.\n\nNhìn theo tỉnh, sự lệch càng rõ: Bắc Ninh 46,30%, Thái Nguyên 29,53%, Phú Thọ 22,71%, Hải Phòng 22,28%, còn 26 trong 34 tỉnh thành chỉ từ 6% đến 10%. Vậy \"kinh tế số\" có thể là nhà máy ở nơi này và là đơn hàng qua điện thoại ở nơi khác.\n\n> [!TIP] Luôn hỏi \"bao nhiêu ở lại?\"\n> Dùng cho cả quốc gia, một tỉnh hay một hợp tác xã: trong mỗi 100 đồng doanh thu, bao nhiêu thành lương, lãi và thuế ở đây?\n\n> [!NOTE] Góc nhìn Việt Nam\n> Bộ Khoa học và Công nghệ nêu rằng phần giá trị do doanh nghiệp Việt giữ lại cần được nâng lên. Mười tháng đầu năm 2026, doanh thu ngành ước 254,6 tỷ USD, tăng 53%. Con số đẹp này nói về lượng hàng đi qua, chưa nói về phần ở lại.\n\n> [!WARNING] Lỗi hay gặp\n> Cộng doanh thu của nhà máy linh kiện với doanh thu của nhà máy lắp ráp. Cùng một con chip bị đếm hai lần.\n\n> Nguồn: CSIRO, Technological change in Vietnam (2021), bản tóm lược; Bộ Khoa học và Công nghệ theo CafeF ngày 10/11/2026; Cục Thống kê ngày 6/1/2025 và 5/1/2026.",
      "config": {},
      "estimatedMinutes": 60,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i04_did",
      "moduleId": "depj_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Đo tác động của chính dự án của bạn",
      "summary": "Trước và sau là chưa đủ; so hai nhóm hộ, tính khác biệt kép và đối chiếu với sổ bán hàng.",
      "externalUrl": "https://www.youtube.com/watch?v=J7q2H8aB8bQ",
      "contentText": "> Câu hỏi của bài: **thu nhập của hộ tham gia tăng 1,6 triệu đồng, có phải dự án tạo ra 1,6 triệu đồng?**\n\nHọc xong bài này, bạn ước lượng tác động bằng khác biệt kép trên tệp 62 hộ và nói rõ điều kiện để tin kết quả *(CLO2, CLO4)*.\n\n## 1. Khác biệt kép trong bốn con số\n\nSuối Mây chạy thử 16 tuần với 24 hộ. 38 hộ còn lại vẫn bán cho thương lái. Tệp farm_income.csv ghi thu nhập tháng của cả 62 hộ trước và sau.\n\n| Triệu đồng một tháng | Trước | Sau | Thay đổi |\n| :--- | ---: | ---: | ---: |\n| 24 hộ thử nghiệm | 7,8 | 9,4 | 1,6 |\n| 38 hộ còn lại | 7,7 | 8,4 | 0,7 |\n| **Khác biệt kép** | | | **0,9** |\n\n$$(9{,}4 - 7{,}8) - (8{,}4 - 7{,}7) = 1{,}6 - 0{,}7 = 0{,}9$$\n\nNhóm còn lại cho biết **điều gì đã xảy ra dù không có dự án**: giá rau trong vùng tăng, ai cũng khá lên 0,7. Phần có thể gắn với dự án chỉ là **0,9 triệu đồng**, hơn một nửa của 1,6.\n\n> [!EXAMPLE] Ví dụ 5: Kết quả ấy chắc tới đâu?\n> **Dữ liệu:** độ lệch chuẩn của mức thay đổi: 0,61 ở 24 hộ thử nghiệm, 0,57 ở 38 hộ còn lại.\n>\n> **Tính:** sai số chuẩn = căn bậc hai của (0,61² / 24 + 0,57² / 38) = 0,155. Khoảng 95% gần đúng: 0,9 ± 2 × 0,155, tức từ 0,59 đến 1,21.\n>\n> **Rút ra:** khoảng này không chứa số 0, nên khó là ngẫu nhiên. Viết \"khoảng 0,6 đến 1,2 triệu đồng\" trung thực hơn viết \"0,9\".\n\n## 2. Đối chiếu với sổ bán hàng\n\n> [!EXAMPLE] Ví dụ 6: Tiền ấy từ đâu ra?\n> **Dữ liệu:** bốn tuần cuối bán 527 giỏ, mỗi giỏ 5 kg, hộ nhận cao hơn thương lái 4 nghìn đồng một kg.\n>\n> **Tính:** 527 × 5 × 4 = 10.540 nghìn đồng. Tổng tác động ước lượng: 24 × 0,9 = 21,6 triệu đồng. Giá cao hơn chỉ giải thích 10,54 / 21,6 = 49%.\n>\n> **Rút ra:** nửa còn lại có thể đến từ rau bỏ ít hơn, hoặc từ điều nhóm chưa nghĩ tới. Đây là câu hỏi để quay lại hỏi các hộ, không phải chỗ để lờ đi.\n\n## 3. Ba điều kiện để tin\n\n1. Trước dự án, hai nhóm **đang đi song song**. Ở đây chỉ có một mốc trước, nên hãy xin thêm số liệu vài tháng.\n2. Không có việc lớn nào chỉ xảy ra với một nhóm, như một con đường mới.\n3. Người tham gia không được chọn vì họ đang khá lên sẵn.\n\n> [!TIP] Xin số liệu của người không tham gia\n> Nói với họ rằng họ là nhóm so sánh và sẽ được mời ở đợt sau. Thiếu nhóm này, bạn chỉ kể được câu chuyện, không đo được tác động.\n\n> [!WARNING] Lỗi hay gặp\n> So \"sau\" của nhóm tham gia với \"sau\" của nhóm không tham gia rồi kết luận. Nếu hai nhóm vốn khác nhau từ đầu, hiệu số ấy là chênh lệch cũ.\n\n> Nguồn: phương pháp khác biệt kép là kiến thức chung về đánh giá tác động; tệp farm_income.csv do máy tính mô phỏng.",
      "config": {},
      "estimatedMinutes": 60,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i04_claims",
      "moduleId": "depj_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.4: Từ kết quả tới kết luận",
      "summary": "Thang năm bậc cho một khẳng định, mẫu bốn câu và đoạn kết luận của nhóm Vy.",
      "externalUrl": "https://www.youtube.com/watch?v=QWaBzJVAE4Y",
      "contentText": "> Câu hỏi của bài: **khi nào được viết \"làm tăng\", khi nào chỉ được viết \"đi cùng với\"?**\n\nHọc xong bài này, bạn viết kết luận có độ mạnh đúng bằng bằng chứng và nêu được giới hạn mà không tự hạ thấp bài *(CLO1, CLO4, CLO5)*.\n\n## 1. Thang năm bậc\n\n| Bậc | Bằng chứng | Được viết |\n| :---: | :--- | :--- |\n| 1 | Một câu chuyện | \"Có trường hợp cho thấy...\" |\n| 2 | Nhiều trường hợp, chưa so sánh | \"Thường thấy rằng...\" |\n| 3 | Hai thứ đi cùng nhau trong số liệu | \"Có liên hệ với...\" |\n| 4 | So trước sau với nhóm đối chứng | \"Có khả năng làm tăng, khoảng...\" |\n| 5 | Chia nhóm ngẫu nhiên, hoặc nhiều nghiên cứu khớp nhau | \"Làm tăng\" |\n\nKết quả 0,9 triệu đồng của Suối Mây ở **bậc 4**. Nghiên cứu về các tỉnh ở khoảng bậc 3 đến 4. Phần lớn bài quảng cáo phần mềm ở bậc 1 nhưng viết như bậc 5.\n\n## 2. Mẫu bốn câu cho mỗi phát hiện\n\n1. **Phát hiện:** con số và đơn vị.\n2. **Bằng chứng:** từ đâu, bao nhiêu người, khi nào.\n3. **Giới hạn:** điều gì có thể làm nó sai.\n4. **Ý nghĩa:** ai nên làm gì khác đi.\n\n> [!EXAMPLE] Ví dụ 7: Đoạn kết luận của nhóm Vy\n> **Viết ra:** (1) Tham gia bán giỏ rau có khả năng làm thu nhập của hộ tăng thêm khoảng 0,6 đến 1,2 triệu đồng một tháng. (2) Kết quả so 24 hộ thử nghiệm với 38 hộ còn lại, trước và sau 16 tuần. (3) Chỉ có một mốc trước thử nghiệm và hộ tự đăng ký, nên một phần có thể do hộ tham gia vốn năng động hơn. (4) Hợp tác xã nên mở đợt hai bằng cách bốc thăm trong số hộ đăng ký, và ghi số liệu từ bây giờ.\n>\n> **Rút ra:** đoạn này không yếu đi vì nêu giới hạn. Nó mạnh lên vì người đọc thấy nhóm biết mình đang đứng ở đâu.\n\n> [!EXAMPLE] Ví dụ 8: Bốn câu thổi phồng và cách sửa\n> **Tình huống:** \"Chứng minh rằng\" sửa thành \"cho thấy\". \"Tất cả nông dân\" sửa thành \"24 hộ trong thử nghiệm\". \"Tăng mạnh\" sửa thành \"tăng 0,9 triệu đồng\". \"Giải quyết triệt để\" sửa thành \"giảm được một phần\".\n>\n> **Rút ra:** gạch chân mọi tính từ trong phần kết quả và thử thay bằng một con số.\n\n## 3. Kết luận về tác động của ngành CNTT và truyền thông\n\nGhép bốn bài lại, một kết luận cân bằng cho phần bối cảnh có thể là: *ICT có đóng góp dương cho tăng trưởng trên thế giới, nhưng nhỏ hơn kỳ vọng và phụ thuộc điều kiện. Ở Việt Nam, giá trị số nghiêng về sản xuất điện tử, và phần yếu là hiệu quả sử dụng công nghệ. Vì vậy một đề án giúp hộ nhỏ dùng tốt công cụ đang có là đúng chỗ thiếu.*\n\n> [!TIP] Nhờ người phản bác\n> Giao cho một bạn trong nhóm việc duy nhất là tìm cách bác bỏ kết luận trong mười phút. Điều bạn ấy tìm ra chính là câu hội đồng sẽ hỏi.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Khi báo chí viết \"kinh tế số là động lực tăng trưởng\", hãy tự đặt câu ấy lên thang năm bậc. Số liệu tỷ trọng tăng cho thấy hai thứ đi cùng nhau, tức bậc 3.\n\n> [!WARNING] Lỗi hay gặp\n> Để phần giới hạn thành danh sách xin lỗi (\"thời gian có hạn, kiến thức còn hẹp\"). Giới hạn phải nói kết quả có thể sai theo **hướng nào**.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Một dự án tăng doanh thu của 10 cửa hàng từ 50 lên 62 triệu đồng; 15 cửa hàng không tham gia tăng từ 48 lên 55. Tính khác biệt kép.\n2. Tải tệp farm_income.csv và tính lại bốn con số của bảng. Có bao nhiêu hộ không tham gia bị giảm hoặc giữ nguyên thu nhập?\n3. Viết một phát hiện của nhóm bằng mẫu bốn câu và ghi nó đang ở bậc mấy.\n\n> [!NOTE] Đáp án\n> Câu 1: 12 - 7 = 5 triệu đồng. Câu 2: 5 hộ. Câu 3 đạt khi giới hạn nói rõ hướng sai và ý nghĩa nêu được ai làm gì.\n\n> Nguồn: thang năm bậc và mẫu bốn câu do ban biên tập soạn từ nguyên tắc chung về bằng chứng; phóng sự VTV24 dùng để thảo luận.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i04_fc",
      "moduleId": "depj_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Đánh giá tác động (8 thẻ)",
      "summary": "Tám thẻ về nghịch lý năng suất, phân rã tăng trưởng, khác biệt kép và kết luận.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "depj_fc04_1",
            "front": "Nghịch lý năng suất",
            "back": "Máy tính có ở khắp nơi nhưng từng khó thấy trong số liệu năng suất."
          },
          {
            "id": "depj_fc04_2",
            "front": "Phân tích tổng hợp",
            "back": "Gom kết quả của nhiều nghiên cứu và kiểm tra thiên lệch công bố."
          },
          {
            "id": "depj_fc04_3",
            "front": "TFP",
            "back": "Phần tăng trưởng nhờ dùng tốt hơn, không nhờ thêm vốn hay lao động."
          },
          {
            "id": "depj_fc04_4",
            "front": "Điểm yếu của Việt Nam theo CSIRO",
            "back": "Hiệu quả sử dụng công nghệ: -1,31 điểm phần trăm mỗi năm, 2015 đến 2019."
          },
          {
            "id": "depj_fc04_5",
            "front": "Doanh thu và giá trị giữ lại",
            "back": "Bán nhiều chưa chắc giữ nhiều: linh kiện nhập về cũng nằm trong doanh thu."
          },
          {
            "id": "depj_fc04_6",
            "front": "Khác biệt kép",
            "back": "Mức đổi của nhóm tham gia trừ mức đổi của nhóm so sánh."
          },
          {
            "id": "depj_fc04_7",
            "front": "Giả định của khác biệt kép",
            "back": "Nếu không có dự án, hai nhóm sẽ đi song song."
          },
          {
            "id": "depj_fc04_8",
            "front": "Bốn câu cho một phát hiện",
            "back": "Phát hiện, bằng chứng, giới hạn, ý nghĩa."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i04_quiz",
      "moduleId": "depj_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Đánh giá tác động của ICT (8 câu • 13 phút)",
      "summary": "Tám câu về bằng chứng quốc tế, Việt Nam, khác biệt kép và cách viết kết luận.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 13,
        "questions": [
          {
            "id": "depj_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "\"Nghịch lý năng suất\" nói về điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Máy tính làm người ta lười"
              },
              {
                "id": "b",
                "text": "Nước nghèo tăng năng suất nhanh hơn nước giàu"
              },
              {
                "id": "c",
                "text": "Công nghệ lan rộng nhưng khó thấy trong số liệu năng suất"
              },
              {
                "id": "d",
                "text": "Năng suất giảm khi giá máy tính tăng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Độ trễ, cách đo và điều kiện đi kèm là ba lời giải thích thường gặp.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "depj_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào phản ánh công bằng nhất các phân tích tổng hợp về ICT và tăng trưởng?",
            "options": [
              {
                "id": "a",
                "text": "Có đóng góp dương ở mức trung bình, nhỏ hơn từng báo cáo và không đều"
              },
              {
                "id": "b",
                "text": "ICT không có tác dụng gì"
              },
              {
                "id": "c",
                "text": "ICT luôn giúp nước nghèo nhiều hơn"
              },
              {
                "id": "d",
                "text": "Internet là yếu tố mạnh nhất trong mọi nghiên cứu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Polák (2016) thấy thiên lệch công bố mạnh; Stanley và cộng sự (2018) thấy đóng góp dương ở mức trung bình.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "depj_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Doanh thu công nghiệp công nghệ số 215 tỷ USD, giá trị tăng thêm lõi 43,3 tỷ USD. Khoảng cách này chủ yếu cho thấy điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Số liệu bị làm giả"
              },
              {
                "id": "b",
                "text": "Phần lớn doanh thu là linh kiện và đầu vào mua từ nơi khác"
              },
              {
                "id": "c",
                "text": "Ngành đang thua lỗ"
              },
              {
                "id": "d",
                "text": "Thuế quá cao"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giá trị tăng thêm đã trừ đầu vào. Hai nguồn khác phạm vi, nên chỉ đọc xu hướng, không đọc tỷ lệ chính xác.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "depj_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Theo CSIRO, giai đoạn 2015 đến 2019, thành phần nào kéo năng suất Việt Nam xuống?",
            "options": [
              {
                "id": "a",
                "text": "Tiếp nhận công nghệ"
              },
              {
                "id": "b",
                "text": "Thêm vốn cho mỗi lao động"
              },
              {
                "id": "c",
                "text": "Đường biên công nghệ"
              },
              {
                "id": "d",
                "text": "Hiệu quả sử dụng công nghệ"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nó là -1,31 điểm phần trăm mỗi năm. Ba thành phần còn lại đều dương.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "depj_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm tham gia tăng từ 7,8 lên 9,4, nhóm so sánh từ 7,7 lên 8,4 (triệu đồng). Tác động ước lượng là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "1,6"
              },
              {
                "id": "b",
                "text": "1,0"
              },
              {
                "id": "c",
                "text": "0,7"
              },
              {
                "id": "d",
                "text": "0,9"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "(9,4 - 7,8) - (8,4 - 7,7) = 1,6 - 0,7 = 0,9. Lấy 9,4 - 8,4 = 1,0 là bỏ quên chênh lệch ban đầu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "depj_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Điều gì làm kết quả khác biệt kép kém tin cậy nhất?",
            "options": [
              {
                "id": "a",
                "text": "Hai nhóm có số hộ khác nhau"
              },
              {
                "id": "b",
                "text": "Thu nhập ghi theo tháng"
              },
              {
                "id": "c",
                "text": "Một con đường mới mở đúng khu của nhóm tham gia"
              },
              {
                "id": "d",
                "text": "Có hộ tăng nhiều, có hộ tăng ít"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Một việc chỉ xảy ra với một nhóm sẽ bị tính nhầm vào tác động của dự án.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "depj_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Bạn có số liệu cho thấy tỉnh nhiều người dùng Internet thì thu nhập cao hơn. Câu nào viết đúng mức?",
            "options": [
              {
                "id": "a",
                "text": "Tỷ lệ dùng Internet có liên hệ với thu nhập cao hơn"
              },
              {
                "id": "b",
                "text": "Internet làm tăng thu nhập của mọi tỉnh"
              },
              {
                "id": "c",
                "text": "Internet chứng minh là nguyên nhân của giàu có"
              },
              {
                "id": "d",
                "text": "Nên cấp Internet miễn phí để ai cũng giàu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đây là bậc 3: đi cùng nhau. Tỉnh giàu cũng có thể vì giàu mà nhiều người dùng Internet.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "depj_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Phần giới hạn nào viết tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Do thời gian có hạn nên bài còn nhiều thiếu sót"
              },
              {
                "id": "b",
                "text": "Hộ tự đăng ký nên tác động có thể bị ước lượng cao hơn thật"
              },
              {
                "id": "c",
                "text": "Bài không có giới hạn nào"
              },
              {
                "id": "d",
                "text": "Người đọc tự đánh giá giới hạn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nó chỉ ra nguyên nhân và hướng sai, nên người đọc biết phải điều chỉnh thế nào.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 13,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i05_assume",
      "moduleId": "depj_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Giả định và con đường tới 30% GDP",
      "summary": "Tăng trưởng kép, ba kịch bản tới năm 2030 và cách ghi một giả định để người khác kiểm được.",
      "externalUrl": "https://www.youtube.com/watch?v=FSNm1JWKB_E",
      "contentText": "> Câu hỏi của bài: **từ 14% lên 30% trong năm năm: khó tới mức nào?**\n\nHọc xong bài này, bạn dùng tăng trưởng kép để dịch một mục tiêu thành tốc độ mỗi năm và lập ba kịch bản có giả định rõ ràng *(CLO1, CLO5)*.\n\n## 1. Dự báo là câu \"nếu... thì...\"\n\nKhông ai biết trước tương lai. Dự báo tốt chỉ nói: *nếu những điều này đúng, kết quả sẽ khoảng chừng này*. Vì vậy phần quan trọng nhất của dự báo là **danh sách giả định**, không phải con số cuối.\n\nMỗi giả định cần bốn thứ: nội dung, giá trị, căn cứ, và điều gì sẽ làm nó sai.\n\n## 2. Tỷ trọng tăng khi kinh tế số lớn nhanh hơn GDP\n\n$$s_T = s_0 \\times \\left(\\frac{1+g_{\\text{số}}}{1+g_{\\text{GDP}}}\\right)^{T}$$\n\n> [!EXAMPLE] Ví dụ 1: Tốc độ cần có\n> **Dữ liệu:** tỷ trọng 14,02% năm 2025, mục tiêu 30% năm 2030, tức 5 năm.\n>\n> **Tính:** (30 / 14,02) mũ 1/5 = 1,164. Nếu GDP danh nghĩa tăng 10% mỗi năm, kinh tế số phải tăng 1,10 × 1,164 - 1 = 28%.\n>\n> **Rút ra:** bình quân 2021 đến 2025, giá trị tăng thêm của kinh tế số tăng 12,1% một năm theo giá hiện hành, riêng năm 2025 là 18,4%. Tốc độ cần có cao hơn hẳn cả hai.\n\n| Kịch bản | Giả định | Tỷ trọng 2030 |\n| :--- | :--- | ---: |\n| Theo đà cũ | Tăng đều như 2020 đến 2025, 0,27 điểm mỗi năm | 15,4% |\n| Lặp lại năm 2025 | Mỗi năm tỷ trọng nhân 14,02 / 13,17 = 1,065 | 19,2% |\n| Đạt mục tiêu | Mỗi năm tỷ trọng nhân 1,164 | 30% |\n\n> [!EXAMPLE] Ví dụ 2: Điều gì có thể làm bước nhảy ấy xảy ra?\n> **Tình huống:** ba khả năng: các ngành khác số hóa mạnh, nhiều nhà máy điện tử mới, hoặc cách tính được mở rộng. Khả năng thứ ba làm con số đẹp lên mà đời sống không đổi.\n>\n> **Rút ra:** khi một tỷ trọng nhảy vọt, hãy kiểm tra cách đo trước khi khen chính sách.\n\n> [!TIP] Ghi giả định vào ô riêng\n> Trong bảng tính, để mọi giả định ở một vùng tô màu. Đổi một ô là cả bảng đổi theo, và người chấm thấy ngay nhóm đang tin điều gì.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Nói mục tiêu 30% \"khó\" không phải là chê. Mục tiêu có việc của nó: dẫn hướng và huy động nguồn lực. Việc của người phân tích là chỉ ra khoảng cách giữa đà hiện có và điều cần có, để biết phải làm khác đi ở đâu.\n\n> [!WARNING] Lỗi hay gặp\n> Lấy (30 - 14,02) / 5 = 3,2 rồi gọi là \"tăng 3,2% mỗi năm\". Đó là điểm phần trăm; tốc độ tương ứng là 16,4%.\n\n> Nguồn: Cục Thống kê 6/1/2025 và 5/1/2026; Quyết định 1033/QĐ-TTg. Mức tăng GDP danh nghĩa 10% là giả định để tập tính.",
      "config": {},
      "estimatedMinutes": 55,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i05_orders",
      "moduleId": "depj_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Dự báo đơn hàng và tự chấm điểm mình",
      "summary": "Đường xu hướng, để dành bốn tuần cuối để kiểm tra và so với cách đoán lười.",
      "externalUrl": "https://www.youtube.com/watch?v=OLuFjQ7WXn4",
      "contentText": "> Câu hỏi của bài: **đường xu hướng khớp rất đẹp với quá khứ, vậy nó dự báo tốt chứ?**\n\nHọc xong bài này, bạn dự báo đơn hàng bằng đường xu hướng và đo sai số trên những tuần mô hình chưa từng thấy *(CLO2, CLO5)*.\n\n## 1. Mười sáu tuần của Suối Mây\n\nTệp pilot_orders.csv ghi số giỏ bán mỗi tuần. Tuần 9 có bão nên xe không đi được đủ tuyến.\n\n| Tuần | 1 | 2 | 3 | 4 | 5 | 6 | 7 | 8 |\n| :--- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |\n| Giỏ | 54 | 69 | 70 | 74 | 87 | 86 | 89 | 106 |\n| **Tuần** | **9** | **10** | **11** | **12** | **13** | **14** | **15** | **16** |\n| Giỏ | 80 | 96 | 100 | 110 | 122 | 128 | 134 | 143 |\n\n## 2. Giấu bài thi đi\n\nMuốn biết mình dự báo giỏi không, đừng cho mô hình xem đáp án. Nhóm chỉ dùng **tuần 1 đến 12** để vẽ đường xu hướng, rồi đoán tuần 13 đến 16 và so với thực tế. Trong bảng tính, hàm FORECAST.LINEAR hoặc TREND làm phần tính.\n\n> [!EXAMPLE] Ví dụ 3: Đường xu hướng và sai số\n> **Dữ liệu:** đường tính từ 12 tuần đầu: số giỏ = 58,56 + 4,08 × tuần.\n>\n> **Tính:** dự báo tuần 13 đến 16: 111,6; 115,7; 119,8; 123,8. Thực tế: 122; 128; 134; 143. Sai lệch: 8,5%, 9,6%, 10,6%, 13,4%; trung bình 10,5%.\n>\n> **Rút ra:** mô hình đoán thấp cả bốn tuần, và càng xa càng lệch. Sai cùng một phía nghĩa là còn điều gì đó mô hình chưa biết: tuần bão đã kéo đường xu hướng xuống.\n\n> [!EXAMPLE] Ví dụ 4: So với cách đoán lười\n> **Dữ liệu:** cách lười: tuần nào cũng đoán bằng tuần 12, tức 110 giỏ.\n>\n> **Tính:** sai lệch 9,8%, 14,1%, 17,9%, 23,1%; trung bình 16,2%.\n>\n> **Rút ra:** 10,5% nhỏ hơn 16,2%, nên đường xu hướng đáng công làm. Mô hình không thắng được cách lười thì đừng đưa vào báo cáo.\n\nSau khi chấm xong, nhóm tính lại đường xu hướng bằng cả 16 tuần: số giỏ = 53,3 + 5,11 × tuần, cho tuần 20 khoảng 156 giỏ. Con số đưa vào kế hoạch là **khoảng 140 đến 172**, tức 156 cộng trừ 10%, vì sai số vừa đo được là khoảng 10%.\n\n> [!TIP] Chép riêng chuyện bất thường\n> Cột \"note\" với chữ \"storm\" ở tuần 9 giúp nhóm hiểu vì sao mô hình đoán thấp. Đừng xóa số lạ; hãy ghi lý do bên cạnh.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Tết làm nhu cầu nhảy vọt rồi rơi mạnh, và ngày Tết đổi theo lịch dương mỗi năm. 16 tuần không có Tết nên mô hình này không biết gì về Tết. Hãy nói rõ điều đó và hỏi người bán lâu năm.\n\n> [!WARNING] Lỗi hay gặp\n> Kéo dài đường xu hướng tới 200 tuần. Quận ấy không có vô số văn phòng, và xe chỉ chở được 1.200 giỏ một tháng.\n\n> Nguồn: tệp pilot_orders.csv do máy tính mô phỏng; hồi quy tuyến tính và sai số phần trăm tuyệt đối trung bình (MAPE) là kiến thức chung.",
      "config": {},
      "estimatedMinutes": 60,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i05_scenario",
      "moduleId": "depj_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Ba tương lai của dự án và giá trị hiện tại",
      "summary": "Từ số giỏ tới dòng tiền ba năm, chiết khấu 12% và quyết định khi kịch bản xấu bị lỗ.",
      "externalUrl": "https://www.youtube.com/watch?v=CYrNGfgDorI",
      "contentText": "> Câu hỏi của bài: **dự án lời 291 triệu đồng ở kịch bản giữa, vậy làm luôn?**\n\nHọc xong bài này, bạn lập dòng tiền ba kịch bản, tính giá trị hiện tại ròng và giải thích quyết định bằng rủi ro *(CLO2, CLO3)*.\n\n## 1. Từ giỏ rau tới dòng tiền\n\nBỏ ra ban đầu **180 triệu đồng**: hệ thống đặt hàng 90, thùng dùng lại 40, đào tạo 20, ra mắt 30. Mỗi giỏ góp 64 nghìn đồng, chi phí cố định 32 triệu đồng một tháng.\n\n| Kịch bản | Giỏ mỗi tháng: năm 1, 2, 3 | Dòng tiền mỗi năm (triệu đồng) |\n| :--- | :---: | :---: |\n| Thấp | 450; 550; 600 | -38,4; 38,4; 76,8 |\n| Giữa | 600; 800; 900 | 76,8; 230,4; 307,2 |\n| Cao | 750; 1.000; 1.150 | 192,0; 384,0; 499,2 |\n\n## 2. Vì sao phải chiết khấu?\n\nMột triệu đồng năm sau kém giá trị hơn một triệu hôm nay, vì tiền hôm nay có thể sinh lời và vì tương lai không chắc. Với mức 12%, chia dòng tiền năm t cho 1,12 mũ t, cộng lại rồi trừ vốn. Kết quả là **giá trị hiện tại ròng (NPV)**.\n\n> [!EXAMPLE] Ví dụ 5: NPV của ba kịch bản\n> **Kịch bản giữa:** 76,8 / 1,12 + 230,4 / 1,12² + 307,2 / 1,12³ - 180 = 68,6 + 183,7 + 218,7 - 180 = 291.\n>\n> **Kịch bản thấp:** -34,3 + 30,6 + 54,7 - 180 = -129.\n>\n> **Kịch bản cao:** 171,4 + 306,1 + 355,3 - 180 = 653.\n>\n> **Rút ra:** đơn vị là triệu đồng. Kịch bản thấp chỉ kém kịch bản giữa 150 đến 300 giỏ một tháng, vậy mà dự án từ lời 291 thành lỗ 129.\n\n> [!EXAMPLE] Ví dụ 6: Gộp bằng xác suất\n> **Dữ liệu:** nhóm cho xác suất: thấp 30%, giữa 50%, cao 20%.\n>\n> **Tính:** 0,3 × (-129) + 0,5 × 291 + 0,2 × 653 = -38,7 + 145,5 + 130,6 = 237 triệu đồng.\n>\n> **Rút ra:** trung bình đẹp, nhưng hợp tác xã chỉ làm dự án một lần. Nếu lỗ 129 triệu đồng khiến 62 hộ mất vốn chung, con số trung bình không an ủi được ai.\n\n> [!TIP] Hỏi con số phải tin\n> Thay vì hỏi \"sẽ bán bao nhiêu?\", hãy hỏi \"phải bán ít nhất bao nhiêu để không lỗ?\". Rồi tự hỏi mình có tin mức đó không.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Mức 12% là lựa chọn để học. Trong báo cáo thật, hãy lấy lãi suất vay của hợp tác xã cộng thêm phần bù rủi ro, và ghi ngày bạn hỏi ngân hàng.\n\n> [!WARNING] Lỗi hay gặp\n> Đặt kịch bản thấp bằng \"kịch bản giữa trừ 5%\". Kịch bản thấp phải là một câu chuyện xấu có thể xảy ra thật, như mất hai tòa nhà văn phòng cùng lúc.\n\n> Nguồn: giá trị hiện tại ròng là kiến thức chung về tài chính; mọi con số và xác suất của dự án là giả định.",
      "config": {},
      "estimatedMinutes": 60,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i05_plan",
      "moduleId": "depj_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.4: Kế hoạch đề án mà cả nhóm theo được",
      "summary": "Chia việc tới mức giao được, tìm đường găng tám tuần và ghi rõ ai chịu trách nhiệm.",
      "externalUrl": "https://www.youtube.com/watch?v=RE_8szMz0co",
      "contentText": "> Câu hỏi của bài: **ai cũng bận mà việc vẫn trễ, vậy trễ ở đâu?**\n\nHọc xong bài này, bạn chia việc, tìm đường găng, phân vai rõ ràng cho nhóm bốn người và theo dõi mỗi tuần *(CLO4, CLO5)*.\n\n## 1. Hai kế hoạch, đừng lẫn\n\nĐề án của bạn có **kế hoạch của nhóm** (chín tuần, sản phẩm là báo cáo) và **kế hoạch của dự án** (để doanh nghiệp làm thật, sản phẩm là dịch vụ chạy được). Báo cáo phải có kế hoạch thứ hai; hồ sơ nhóm giữ kế hoạch thứ nhất.\n\n## 2. Từ việc lớn tới đường găng\n\n| Việc | Nội dung | Tuần | Sau việc |\n| :---: | :--- | ---: | :---: |\n| A | Thỏa thuận với hộ, chốt khách đầu tiên | 2 | |\n| B | Dựng trang đặt hàng và bảng dữ liệu | 4 | A |\n| C | Mua thùng, viết quy trình đóng giỏ | 3 | A |\n| D | Tập huấn 24 hộ | 2 | C |\n| E | Chạy thử với 20 khách | 1 | B, D |\n\n> [!EXAMPLE] Ví dụ 7: Tìm đường dài nhất\n> **Tính:** A, B, E: 2 + 4 + 1 = 7 tuần. A, C, D, E: 2 + 3 + 2 + 1 = 8 tuần.\n>\n> **Rút ra:** đường găng dài 8 tuần và đi qua thùng rau với tập huấn, không qua trang web. Trang web trễ 1 tuần thì chưa sao; tập huấn trễ 1 ngày là cả dự án trễ 1 ngày.\n\n```\nWeek        1   2   3   4   5   6   7   8\nA           ##  ##\nB                   ##  ##  ##  ##  ..\nC  (key)            ##  ##  ##\nD  (key)                        ##  ##\nE  (key)                                ##\n```\n\n## 3. Ai chịu trách nhiệm?\n\n| Việc | Vy | Đức | An | My |\n| :--- | :---: | :---: | :---: | :---: |\n| Phỏng vấn hộ và khách | Góp ý | Làm | Chịu trách nhiệm | Được báo |\n| Bảng tính tài chính | Chịu trách nhiệm | Góp ý | Được báo | Làm |\n\nMỗi dòng chỉ có **đúng một người chịu trách nhiệm**. Hai người cùng chịu nghĩa là khi trễ, ai cũng nghĩ người kia đang làm.\n\n> [!EXAMPLE] Ví dụ 8: Cuộc họp mười lăm phút\n> **Tình huống:** nhóm từng họp 90 phút mỗi tuần và ra về không rõ việc. Vy đổi thành ba câu cho mỗi người: xong gì, kẹt gì, tuần này giao gì và ngày nào.\n>\n> **Tính:** 4 người × 75 phút tiết kiệm = 300 phút, tức 5 giờ làm việc mỗi tuần.\n>\n> **Rút ra:** biên bản chỉ cần ba cột: việc, người, ngày. Nó cũng là bằng chứng để chấm điểm làm việc nhóm.\n\n> [!TIP] Đặt hạn nội bộ sớm hơn ba ngày\n> Việc ghép báo cáo luôn lâu hơn dự kiến. Ba ngày ấy là phần đệm cho cả nhóm, không phải cho riêng người trễ.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Lịch thật phải tránh Tết, mùa thi và mùa mưa của vùng trồng. Hỏi cô Lành: \"Tháng nào các hộ không thể dự tập huấn?\" trước khi vẽ bảng tiến độ.\n\n> [!WARNING] Lỗi hay gặp\n> Ghi việc là \"làm chương 3\". Việc giao được phải có sản phẩm: \"bảng hòa vốn có công thức, thứ Năm, My\".\n\n> Nguồn: chia việc, đường găng và phân vai là kiến thức chung về quản trị dự án; số tuần là giả định. Khóa PROJ01 trên hệ thống này trình bày kỹ hơn.",
      "config": {},
      "estimatedMinutes": 55,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i05_risk",
      "moduleId": "depj_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.5: Rủi ro và cửa dừng",
      "summary": "Bảng rủi ro có tiền, chia vốn thành hai đợt và viết trước điều kiện để dừng.",
      "externalUrl": "https://www.youtube.com/watch?v=OVe8nBB30NI",
      "contentText": "> Câu hỏi của bài: **khi nào nên dừng một dự án mà cả nhóm đang yêu?**\n\nHọc xong bài này, bạn lập bảng rủi ro tính bằng tiền và thiết kế cửa dừng cho dự án *(CLO3, CLO5)*.\n\n## 1. Bảng rủi ro có con số\n\n| Rủi ro | Khả năng | Thiệt hại (triệu đồng) | Kỳ vọng | Cách giảm |\n| :--- | ---: | ---: | ---: | :--- |\n| Bão làm hỏng một đợt rau | 40% | 25 | 10,0 | Trồng lệch ngày, hai vùng |\n| Tòa nhà lớn hủy hợp đồng | 25% | 60 | 15,0 | Không tòa nhà nào quá 20% đơn |\n| Lộ dữ liệu khách hàng | 5% | 120 | 6,0 | Thu ít, khóa tệp, xóa định kỳ |\n| Hộ bán ra ngoài khi giá cao | 30% | 30 | 9,0 | Giá sàn và thưởng cuối vụ |\n\nCộng cột kỳ vọng được **40 triệu đồng**. Đó là gợi ý cho quỹ dự phòng. Đừng chỉ nhìn cột này: lộ dữ liệu có kỳ vọng nhỏ nhất nhưng có thể làm mất lòng tin không mua lại được.\n\n## 2. Chia vốn thành hai đợt\n\nThay vì bỏ 180 triệu đồng ngay, Suối Mây bỏ 60 triệu cho thử nghiệm 16 tuần. Hết đợt một có **cửa dừng**: đủ ba điều kiện thì đi tiếp với 120 triệu còn lại, thiếu một thì dừng hoặc sửa.\n\n| Điều kiện | Ngưỡng viết trước | Kết quả tuần 16 |\n| :--- | :--- | :--- |\n| Đơn hàng bốn tuần cuối | Ít nhất 500 giỏ | 527, đạt |\n| Thu nhập của hộ tham gia | Khác biệt kép ít nhất 0,5 triệu đồng | 0,9, đạt |\n| Rau bỏ | Dưới 13% | 12%, đạt sát nút |\n\n> [!EXAMPLE] Ví dụ 9: Cửa dừng đáng giá bao nhiêu?\n> **Dữ liệu:** NPV ba kịch bản: thấp -129, giữa 291, cao 653, xác suất 30%, 50%, 20%. Có cửa dừng thì ở kịch bản thấp chỉ mất 60.\n>\n> **Tính:** không cửa: 237. Có cửa: 0,3 × (-60) + 145,5 + 130,6 = 258. Cửa dừng đáng 21 triệu đồng và giảm khoản lỗ tệ nhất từ 129 xuống 60.\n>\n> **Rút ra:** thử nghiệm không phải sự chần chừ. Nó mua thông tin với giá rẻ. Phép tính này bỏ qua phần chậm trễ, nên hãy ghi điều đó.\n\n> [!EXAMPLE] Ví dụ 10: Khi tiền đã bỏ kéo ta đi tiếp\n> **Tình huống:** giả sử tuần 16 chỉ có 390 giỏ. Đức nói: \"Đã bỏ 60 triệu rồi, dừng thì phí.\" An đáp: \"60 triệu ấy mất dù đi tiếp hay dừng. Câu hỏi là 120 triệu kế tiếp có đáng không.\"\n>\n> **Rút ra:** viết ngưỡng khi đầu còn tỉnh, trước khi yêu dự án.\n\n> [!TIP] Tưởng tượng đã thất bại\n> Trước khi nộp kế hoạch, mỗi người viết trong năm phút: \"Một năm sau, dự án thất bại vì...\" Bạn sẽ có danh sách rủi ro thật hơn mọi mẫu có sẵn.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Với hợp tác xã, quyết định đi tiếp thuộc về thành viên, thường qua họp. Hãy tính thời gian xin ý kiến 62 hộ vào kế hoạch, và chuẩn bị một trang tóm tắt không có thuật ngữ.\n\n> [!WARNING] Lỗi hay gặp\n> Đặt ngưỡng sau khi thấy kết quả. Khi đó con số nào cũng \"đạt\".\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Viết năm giả định của dự án nhóm bạn, mỗi giả định đủ bốn phần, rồi khoanh giả định dễ sai nhất.\n2. Vốn 100 triệu đồng, dòng tiền ba năm 40, 50, 60 triệu, chiết khấu 10%. Tính NPV.\n3. Vẽ năm việc của dự án với thời gian và thứ tự, tìm đường găng, rồi viết ba điều kiện cho cửa dừng.\n\n> [!NOTE] Đáp án\n> Câu 2: 36,4 + 41,3 + 45,1 - 100 = 22,8 triệu đồng. Câu 1 đạt khi mỗi giả định nói được điều gì sẽ làm nó sai. Câu 3 đạt khi điều kiện có con số và ngày kiểm tra.\n\n> Nguồn: quản trị rủi ro và cửa dừng là kiến thức chung; xác suất, thiệt hại và kết quả là giả định.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i05_fc",
      "moduleId": "depj_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Dự báo và kế hoạch (9 thẻ)",
      "summary": "Chín thẻ về giả định, sai số, NPV, đường găng và cửa dừng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "depj_fc05_1",
            "front": "Một giả định đầy đủ",
            "back": "Nội dung, giá trị, căn cứ và điều sẽ làm nó sai."
          },
          {
            "id": "depj_fc05_2",
            "front": "Tốc độ cần để đạt 30% GDP",
            "back": "Tỷ trọng phải nhân 1,164 mỗi năm từ 2025 đến 2030."
          },
          {
            "id": "depj_fc05_3",
            "front": "Điểm phần trăm và phần trăm",
            "back": "Từ 14% lên 15% là tăng 1 điểm phần trăm, tức khoảng 7%."
          },
          {
            "id": "depj_fc05_4",
            "front": "Dữ liệu để dành",
            "back": "Phần mô hình không được xem, dùng để chấm dự báo."
          },
          {
            "id": "depj_fc05_5",
            "front": "MAPE",
            "back": "Trung bình của sai lệch tuyệt đối tính theo phần trăm."
          },
          {
            "id": "depj_fc05_6",
            "front": "NPV",
            "back": "Tổng dòng tiền đã chiết khấu trừ vốn ban đầu."
          },
          {
            "id": "depj_fc05_7",
            "front": "Đường găng",
            "back": "Chuỗi việc dài nhất; trễ một ngày ở đây là cả dự án trễ."
          },
          {
            "id": "depj_fc05_8",
            "front": "Cửa dừng",
            "back": "Điều kiện viết trước để đi tiếp, sửa hoặc dừng."
          },
          {
            "id": "depj_fc05_9",
            "front": "Chi phí chìm",
            "back": "Tiền đã bỏ, không lấy lại được, nên không được dùng để quyết định bước tiếp."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i05_quiz",
      "moduleId": "depj_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Dự báo và lập kế hoạch (8 câu • 13 phút)",
      "summary": "Tám câu về giả định, tăng trưởng, sai số, NPV, đường găng và cửa dừng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 13,
        "questions": [
          {
            "id": "depj_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Phần quan trọng nhất của một dự báo là gì?",
            "options": [
              {
                "id": "a",
                "text": "Con số cuối cùng"
              },
              {
                "id": "b",
                "text": "Biểu đồ nhiều màu"
              },
              {
                "id": "c",
                "text": "Danh sách giả định kiểm tra được"
              },
              {
                "id": "d",
                "text": "Tên phần mềm đã dùng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Con số chỉ đúng khi giả định đúng. Giả định rõ thì người khác mới góp ý và cập nhật được.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "depj_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Tỷ trọng kinh tế số tăng từ 13,17% lên 14,02%. Cách nói nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Tăng 0,85 điểm phần trăm"
              },
              {
                "id": "b",
                "text": "Tăng 0,85%"
              },
              {
                "id": "c",
                "text": "Tăng 14,02%"
              },
              {
                "id": "d",
                "text": "Kinh tế số tăng 6,5%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "14,02 - 13,17 = 0,85 điểm. So tương đối là 6,5%, nhưng đó là mức tăng của tỷ trọng, không phải của kinh tế số.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "depj_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Mô hình sai trung bình 10,5% trên bốn tuần để dành, cách đoán lười sai 16,2%. Nên kết luận thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Bỏ mô hình vì còn sai"
              },
              {
                "id": "b",
                "text": "Dùng mô hình và ghi khoảng dao động khoảng 10%"
              },
              {
                "id": "c",
                "text": "Dùng cách lười cho nhanh"
              },
              {
                "id": "d",
                "text": "Viết rằng mô hình đúng 100%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nó thắng cách đơn giản nhất và sai số đã đo được, nên có thể dùng kèm khoảng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "depj_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao phải để dành vài tuần cuối khi thử một mô hình dự báo?",
            "options": [
              {
                "id": "a",
                "text": "Để bảng dữ liệu ngắn hơn"
              },
              {
                "id": "b",
                "text": "Vì dữ liệu mới thường sai"
              },
              {
                "id": "c",
                "text": "Để đường xu hướng dốc hơn"
              },
              {
                "id": "d",
                "text": "Để biết nó đoán đúng tới đâu với điều chưa thấy"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khớp với quá khứ là việc dễ. Điều ta cần là tương lai.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "depj_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Vốn 100 triệu đồng, dòng tiền một năm sau 121 triệu, chiết khấu 10%. NPV là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "21 triệu đồng"
              },
              {
                "id": "b",
                "text": "0 đồng"
              },
              {
                "id": "c",
                "text": "33 triệu đồng"
              },
              {
                "id": "d",
                "text": "10 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "121 / 1,10 - 100 = 110 - 100 = 10. Số 21 là chưa chiết khấu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "depj_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Việc B có thể trễ 1 tuần mà dự án không trễ. Điều này nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Việc B không quan trọng, nên bỏ"
              },
              {
                "id": "b",
                "text": "Việc B nằm trên đường găng"
              },
              {
                "id": "c",
                "text": "Việc B có 1 tuần dự trữ, không nằm trên đường găng"
              },
              {
                "id": "d",
                "text": "Dự án thừa người"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Vẫn phải làm B, nhưng nên dồn sự chú ý cho chuỗi dài nhất trước.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "depj_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Mỗi việc trong bảng phân vai nên có mấy người chịu trách nhiệm cuối cùng?",
            "options": [
              {
                "id": "a",
                "text": "Đúng một người"
              },
              {
                "id": "b",
                "text": "Cả nhóm"
              },
              {
                "id": "c",
                "text": "Hai người để hỗ trợ nhau"
              },
              {
                "id": "d",
                "text": "Không cần ai"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nhiều người có thể cùng làm, nhưng một người trả lời khi việc trễ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "depj_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Thử nghiệm đã tốn 60 triệu đồng và không đạt ngưỡng. Lý do nào hợp lý để quyết định bước tiếp?",
            "options": [
              {
                "id": "a",
                "text": "Đã bỏ 60 triệu nên phải đi tiếp"
              },
              {
                "id": "b",
                "text": "Lợi ích và chi phí của phần tiền sắp bỏ ra"
              },
              {
                "id": "c",
                "text": "Cả nhóm đã rất cố gắng"
              },
              {
                "id": "d",
                "text": "Hạ ngưỡng xuống cho đạt"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "60 triệu là chi phí chìm. Chỉ phần tương lai còn thay đổi được.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 13,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i05_defense",
      "moduleId": "depj_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, nhóm: Bảo vệ đề án",
      "summary": "Chuẩn bị từ tuần 7, trình bày 15 phút ở tuần 9: vấn đề, khoảng trống, bằng chứng, đề xuất và điều xin quyết định.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-0 (không dùng AI khi trình bày và trả lời câu hỏi).** Khi chuẩn bị, nhóm được dùng AI để kiểm tra chính tả và gợi ý bố cục, nhưng mọi con số và trích dẫn phải do nhóm tự tra lại. Trang chiếu cuối ghi rõ AI đã giúp việc gì.\n\n## Yêu cầu\n\nBảo vệ đề án của nhóm trong **15 phút** ở tuần 9, thêm 10 phút hỏi đáp *(CLO1, CLO2, CLO3, CLO4)*. Người nghe đóng vai người ra quyết định: họ phải biết nên duyệt, sửa hay dừng.\n\n1. **Vấn đề (2 phút):** một người cụ thể, một thiệt hại, một con số có nguồn.\n2. **Bối cảnh và khoảng trống (3 phút):** bài học từ một nước hoặc một doanh nghiệp khác, và điều chưa ai trả lời.\n3. **Mô hình và bằng chứng (4 phút):** ai trả tiền, số liệu nhóm tự thu, độ chắc của kết luận.\n4. **Đề xuất (4 phút):** hòa vốn, kịch bản xấu, kế hoạch, cửa dừng, tác động tới môi trường và cộng đồng.\n5. **Điều xin quyết định (2 phút):** một câu nói rõ cần ai duyệt gì, và một giới hạn lớn nhất.\n\nMọi thành viên đều nói và mỗi người trả lời được ít nhất một câu hỏi về phần mình không trực tiếp làm.\n\n> [!TIP] Mang theo bảng tính\n> Khi hội đồng hỏi \"nếu giá giảm 10% thì sao?\", đổi một ô và cho họ xem kết quả ngay. Đó là câu trả lời thuyết phục nhất.\n\n> [!WARNING] Đọc trang chiếu\n> Người nghe đọc nhanh hơn bạn nói. Nếu trang chiếu chứa hết mọi chữ, họ không cần bạn đứng đó.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Nội dung (CLO1, CLO2, CLO3)",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Đủ năm phần, số liệu có nguồn, có hòa vốn, kịch bản xấu, tác động tới môi trường và cộng đồng."
          },
          {
            "criterion": "Cấu trúc và hình thức trang chiếu (CLO4)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Mỗi trang một ý, tiêu đề nói kết luận, chữ đủ to, hình có nguồn."
          },
          {
            "criterion": "Kỹ năng trình bày (CLO4)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Nói rõ, không đọc trang chiếu, mở bằng một con người và một con số."
          },
          {
            "criterion": "Tương tác và cử chỉ (CLO5)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Nhìn người nghe, trả lời trước rồi giải thích, thẳng thắn khi chưa biết."
          },
          {
            "criterion": "Thời gian (CLO4)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đúng 15 phút, chênh lệch không quá 1 phút."
          },
          {
            "criterion": "Phối hợp nhóm (CLO4)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Mọi thành viên đều nói, chuyển phần mượt, ai cũng hiểu phần của bạn mình."
          }
        ]
      },
      "estimatedMinutes": 360,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i06_need",
      "moduleId": "depj_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Đặt vấn đề: vì sao việc này đáng làm?",
      "summary": "Năm câu mở đầu báo cáo, con số của việc không làm gì và cách tìm nguyên nhân gốc.",
      "externalUrl": "https://www.youtube.com/watch?v=cSDpj1RhsfM",
      "contentText": "> Câu hỏi của bài: **người đọc bận rộn sẽ dừng lại ở câu nào trong phần mở đầu của bạn?**\n\nHọc xong bài này, bạn viết phần đặt vấn đề ngắn, có số liệu, chỉ ra khoảng cách và người chịu thiệt *(CLO1, CLO3)*.\n\n## 1. Từ đất nước xuống luống rau\n\nĐề cương gọi phần này là \"sự cần thiết\". Nhiều báo cáo viết ba trang về thời đại số rồi mới tới vấn đề. Hãy viết như một cái phễu: rộng một câu, hẹp dần, và dừng ở một con người cụ thể.\n\n| Câu | Việc của nó | Ở Suối Mây |\n| :---: | :--- | :--- |\n| 1 | Bối cảnh | Kinh tế số đạt 14,02% GDP năm 2025, nhưng nông nghiệp chỉ góp 0,13%. |\n| 2 | Hiện trạng | 62 hộ bán 40 tấn rau mỗi tháng cho thương lái với giá 11 nghìn đồng một kg. |\n| 3 | Khoảng cách | 18% rau bị bỏ vì hái rồi mới biết có người mua hay không. |\n| 4 | Hậu quả | Mỗi tháng mất 79,2 triệu đồng, tức 1,28 triệu đồng một hộ. |\n| 5 | Câu hỏi của đề án | Bán giỏ rau đặt trước có đạt 800 giỏ một tháng ở năm thứ hai với vốn tối đa 180 triệu đồng không? |\n\n> [!EXAMPLE] Ví dụ 1: Cái giá của việc không làm gì\n> **Tính:** 79,2 × 12 = 950 triệu đồng một năm. Nếu tỷ lệ bỏ giảm từ 18% xuống 10%, phần cứu được là 3.200 kg × 11 = 35,2 triệu đồng một tháng, tức 422 triệu đồng một năm.\n>\n> **Rút ra:** vấn đề trị giá 950 triệu đồng, phần có thể giải quyết chừng 422 triệu. Viết cả hai số để không hứa quá tay.\n\n## 2. Tìm nguyên nhân trước khi khen giải pháp\n\n> [!EXAMPLE] Ví dụ 2: Hỏi \"vì sao\" năm lần\n> **Tình huống:** vì sao rau bị bỏ? Vì không ai mua hết. Vì sao? Vì hái nhiều hơn nhu cầu. Vì sao? Vì thương lái chỉ báo số vào sáng hôm lấy. Vì sao? Vì họ cũng không biết khách của họ cần bao nhiêu. Vì sao? Vì không ai hỏi khách trước.\n>\n> **Rút ra:** nguyên nhân gốc là **thiếu thông tin đặt trước**, không phải thiếu ứng dụng. Một tờ phiếu hỏi trước hai ngày đã chạm đúng chỗ.\n\n> [!TIP] Thử với người ngoài ngành\n> Đọc phần mở đầu cho một người nhà. Nếu họ kể lại được ai đang mất gì, phần đặt vấn đề đã đạt.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Chính sách giúp bạn có một câu bối cảnh, không phải ba trang. Trích một mục tiêu gắn trực tiếp với đề tài, chẳng hạn hỗ trợ ít nhất 500.000 doanh nghiệp nhỏ và vừa đến năm 2030, rồi đi tiếp.\n\n> [!WARNING] Lỗi hay gặp\n> Viết vấn đề là \"hợp tác xã chưa có ứng dụng\". Đó là giải pháp đội lốt vấn đề, và nó khóa mọi lựa chọn khác.\n\n> Nguồn: Cục Thống kê ngày 5/1/2026; Quyết định 1033/QĐ-TTg qua Báo Đầu tư ngày 12/6/2026; số của Suối Mây là giả định.",
      "config": {},
      "estimatedMinutes": 55,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i06_proposals",
      "moduleId": "depj_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Những hướng phát triển kinh tế số cho Việt Nam",
      "summary": "Từ sáu điểm nghẽn tới sáu hướng, và mẫu một đề xuất có người làm, có tiền, có cách đo.",
      "externalUrl": "https://www.youtube.com/watch?v=qx76cTKYNOg",
      "contentText": "> Câu hỏi của bài: **\"cần nâng cao nhận thức\": ai nâng, bằng gì, khi nào xong?**\n\nHọc xong bài này, bạn đề xuất hướng phát triển kinh tế số gắn với một điểm nghẽn, có người thực hiện, chi phí và chỉ số *(CLO1, CLO3)*.\n\n## 1. Điểm nghẽn trước, đề xuất sau\n\nTại một diễn đàn tháng 8 năm 2026 của VCCI, các diễn giả nêu những chỗ nghẽn: thể chế, hạ tầng, dữ liệu, vốn, con người và khả năng tiếp cận của doanh nghiệp nhỏ. Bảng dưới ghép mỗi chỗ nghẽn với một hướng. Cột \"ở cấp doanh nghiệp\" là chỗ đề án của bạn có thể góp.\n\n| Điểm nghẽn | Hướng ở cấp quốc gia | Ở cấp doanh nghiệp |\n| :--- | :--- | :--- |\n| Thể chế | Cho thử nghiệm có kiểm soát, quy định dễ hiểu | Làm đúng luật từ đầu, ghi chép minh bạch |\n| Hạ tầng | 5G tới 99% dân số, kho vận nông thôn | Dùng chung xe, kho lạnh, điểm nhận |\n| Dữ liệu | Sàn dữ liệu, dữ liệu mở có chuẩn chung | Ghi dữ liệu theo mẫu chung, xuất ra được |\n| Vốn | Hỗ trợ có điều kiện và đo kết quả | Chia vốn hai đợt, có cửa dừng |\n| Con người | Kỹ năng số cơ bản cho ít nhất 10 triệu lượt người học | Tập huấn theo việc, người trẻ kèm người lớn tuổi |\n| Doanh nghiệp nhỏ | Công cụ dùng chung giá thấp | Bắt đầu bằng công cụ đang có |\n\n## 2. Mẫu một đề xuất dùng được\n\nMột đề xuất đủ sáu phần: **ai** làm **việc gì**, **bằng nguồn nào**, **bao giờ**, **đo bằng gì**, và **ai có thể bị thiệt**. Phần cuối hay bị quên nhất.\n\n> [!EXAMPLE] Ví dụ 3: Sửa một đề xuất rỗng\n> **Tình huống:** bản đầu: \"Cần đẩy mạnh chuyển đổi số trong nông nghiệp.\" Bản sửa: \"Liên minh hợp tác xã tỉnh cho 20 hợp tác xã dùng chung một mẫu đặt hàng trong 12 tháng, mỗi nơi được hỗ trợ 15 triệu đồng, tiếp tục nếu tỷ lệ rau bỏ giảm ít nhất 3 điểm phần trăm. Người có thể thiệt: thương lái nhỏ, nên mời họ nhận việc giao hàng.\"\n>\n> **Tính:** 20 × 15 = 300 triệu đồng. Nếu mỗi hợp tác xã như Suối Mây, 3 điểm của 40 tấn là 1.200 kg, tức 13,2 triệu đồng một tháng. Khoản hỗ trợ hoàn lại sau khoảng 1,1 tháng tính trên lợi ích của hộ.\n>\n> **Rút ra:** bản sửa có thể bị cãi, và đó là điểm mạnh. Câu rỗng không ai cãi được vì nó không nói gì.\n\n> [!EXAMPLE] Ví dụ 4: Ba đề xuất tranh nhau 300 triệu đồng\n> **Dữ liệu:** mẫu đặt hàng chung: 20 hợp tác xã, 1.240 hộ hưởng lợi. Một kho lạnh: 180 hộ. Khóa kỹ năng số: 600 người, 25% dùng lại sau ba tháng.\n>\n> **Tính:** chi phí cho mỗi người thật sự hưởng: 300.000 / 1.240 = 242; 300.000 / 180 = 1.667; 300.000 / 150 = 2.000 (nghìn đồng).\n>\n> **Rút ra:** rẻ nhất chưa chắc tốt nhất, vì mỗi hộ được lợi nhiều ít khác nhau. Bảng này mở cuộc bàn luận, không đóng nó lại.\n\n> [!TIP] Một đề xuất tốt hơn mười\n> Chọn một đến ba đề xuất và viết đủ sáu phần. Danh sách mười gạch đầu dòng cho thấy nhóm chưa chọn.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Luật Chuyển đổi số có hiệu lực từ ngày 1/7/2026. Khi đề xuất ở cấp nhà nước, hãy kiểm tra điều đó đã có trong luật hay trong 15 nhóm nhiệm vụ của Quyết định 1033 chưa. Nếu đã có, đề xuất của bạn nên nói về cách làm và cách đo.\n\n> [!WARNING] Lỗi hay gặp\n> Đề xuất không dính gì tới phần phân tích phía trước. Mỗi đề xuất phải chỉ ngược về một phát hiện có số trang trong báo cáo.\n\n> Nguồn: Người Đưa Tin ngày 14/8/2026 về diễn đàn VCCI; Luật Chuyển đổi số 148/2025/QH15; Quyết định 1033/QĐ-TTg qua Báo Đầu tư. Chi phí trong ví dụ là giả định.",
      "config": {},
      "estimatedMinutes": 60,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i06_decide",
      "moduleId": "depj_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Chọn giải pháp bằng bảng điểm, rồi nghi ngờ bảng điểm",
      "summary": "Ba phương án cho Suối Mây, trọng số viết trước và phép thử độ nhạy làm đổi người thắng.",
      "externalUrl": "https://www.youtube.com/watch?v=hUlB8lkfw9Q",
      "contentText": "> Câu hỏi của bài: **bảng điểm chọn C, đổi trọng số một chút lại chọn A: vậy tin ai?**\n\nHọc xong bài này, bạn so ít nhất ba phương án bằng ma trận trọng số và kiểm tra kết luận có đứng vững khi đổi trọng số không *(CLO2, CLO3)*.\n\n## 1. Ba phương án thật sự khác nhau\n\n- **A. Ứng dụng riêng:** thuê viết, giữ trọn dữ liệu, dễ mở rộng, đắt và lâu.\n- **B. Bán trên sàn thương mại điện tử:** nhanh, có sẵn khách, nhưng dữ liệu khách nằm ở sàn và rau tươi khó giao.\n- **C. Mẫu đặt hàng đơn giản cộng nhóm nhắn tin:** hợp với hộ, có dữ liệu, nhưng khó khi đơn hàng lớn.\n\n| Tiêu chí | Trọng số | A | B | C |\n| :--- | ---: | ---: | ---: | ---: |\n| Chi phí | 25% | 1 | 4 | 4 |\n| Hợp với các hộ | 25% | 2 | 3 | 5 |\n| Thời gian triển khai | 20% | 1 | 4 | 5 |\n| Giữ được dữ liệu | 15% | 5 | 1 | 4 |\n| Mở rộng được | 15% | 5 | 4 | 2 |\n| **Điểm** | **100%** | **2,45** | **3,30** | **4,15** |\n\n> [!EXAMPLE] Ví dụ 5: Đọc điểm của phương án C\n> **Tính:** 0,25 × 4 + 0,25 × 5 + 0,20 × 5 + 0,15 × 4 + 0,15 × 2 = 1,00 + 1,25 + 1,00 + 0,60 + 0,30 = 4,15.\n>\n> **Rút ra:** C hơn B 0,85 điểm, chủ yếu nhờ hợp với các hộ và giữ được dữ liệu. Báo cáo nên viết **vì sao C thắng**, không chỉ viết con số.\n\n## 2. Lắc bảng điểm xem có đổ không\n\n> [!EXAMPLE] Ví dụ 6: Nếu hợp tác xã muốn lớn thật nhanh\n> **Dữ liệu:** đổi trọng số thành 15%, 15%, 10%, 20%, 40%, tức coi mở rộng là quan trọng nhất.\n>\n> **Tính:** A = 3,55; B = 3,25; C = 3,45.\n>\n> **Rút ra:** A thắng sát nút. Vậy quyết định thật nằm ở câu \"năm nay hợp tác xã muốn gì\". Khuyến nghị: làm C trước, giữ dữ liệu ở dạng xuất được, xem lại A khi đơn hàng đến gần 1.200 giỏ một tháng.\n\nHãy chạy ít nhất hai bộ trọng số khác. Nếu người thắng không đổi, viết \"kết luận vững\". Nếu đổi, viết rõ **đổi ở điều kiện nào**. Câu ấy có ích cho cô Lành hơn mọi điểm số.\n\n> [!TIP] Trọng số trước, điểm sau\n> Hỏi người sẽ dùng giải pháp để lấy trọng số, ghi ngày, rồi mới chấm điểm. Làm ngược lại, bạn sẽ vô thức chỉnh cho phương án mình thích thắng.\n\n> [!NOTE] Góc nhìn Việt Nam\n> 9 trong 24 hộ thử nghiệm do người trên 65 tuổi làm chủ và 6 hộ không có điện thoại thông minh. Vì vậy điểm \"hợp với các hộ\" phải do họ chấm, và phương án C cần có người gọi điện ghi đơn thay.\n\n> [!WARNING] Lỗi hay gặp\n> Dựng hai phương án thật tệ để phương án của mình thắng. Hội đồng nhận ra ngay khi hỏi: \"Ai thực sự sẽ chọn A?\"\n\n> Nguồn: ma trận quyết định có trọng số và phân tích độ nhạy là kiến thức chung; điểm và trọng số là giả định của nhóm hư cấu.",
      "config": {},
      "estimatedMinutes": 55,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i06_write",
      "moduleId": "depj_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.4: Viết báo cáo đề án và sửa nó",
      "summary": "Sáu phần, trang tóm tắt viết sau cùng, trích dẫn APA và khai báo phần có AI hỗ trợ.",
      "externalUrl": "https://www.youtube.com/watch?v=V8uF1EoIneE",
      "contentText": "> Câu hỏi của bài: **nếu cô Lành chỉ đọc một trang, trang đó phải có gì?**\n\nHọc xong bài này, bạn viết báo cáo đủ sáu phần, trích dẫn đúng và sửa theo ba lượt *(CLO3, CLO4)*.\n\n## 1. Sáu phần của báo cáo\n\n| Phần | Trả lời câu hỏi | Từ bài | Tỷ lệ gợi ý |\n| :--- | :--- | :---: | ---: |\n| 1. Đặt vấn đề | Vì sao đáng làm? | 1.5, 6.1 | 10% |\n| 2. Bối cảnh và bài học | Người khác đã làm gì, còn trống gì? | Chương 1, 2, 4 | 20% |\n| 3. Mô hình và khảo sát | Ai trả tiền và vì sao? | 3.1 - 3.4 | 25% |\n| 4. Khả thi và dự báo | Có sống được không? | 3.5, 5.1 - 5.3 | 20% |\n| 5. Đề xuất và kế hoạch | Ai làm gì, khi nào, dừng lúc nào? | 5.4, 5.5, 6.2, 6.3 | 20% |\n| 6. Kết luận | Trả lời câu hỏi ở phần 1 thế nào? | 4.4 | 5% |\n\nTrang tóm tắt đứng đầu nhưng **viết sau cùng**. Nó có năm câu: vấn đề, cách làm, kết quả chính kèm số, đề xuất, và điều kiện để đề xuất đúng.\n\n> [!EXAMPLE] Ví dụ 7: Trang tóm tắt của nhóm Vy\n> **Viết ra:** Hợp tác xã Suối Mây bỏ 18% số rau vì không biết trước nhu cầu. Nhóm khảo sát 240 người và theo dõi 16 tuần bán thử với 24 hộ. Bốn tuần cuối bán 527 giỏ, vượt điểm hòa vốn 500; thu nhập hộ tham gia tăng thêm khoảng 0,6 đến 1,2 triệu đồng một tháng. Nhóm đề xuất mở rộng bằng mẫu đặt hàng đơn giản với 120 triệu đồng còn lại. Đề xuất chỉ đúng khi đơn hàng giữ trên 500 giỏ một tháng sau Tết.\n>\n> **Rút ra:** đọc xong, người ta có thể ra quyết định hoặc biết phải hỏi gì tiếp.\n\n## 2. Trích dẫn và khai báo AI\n\nTheo APA 7, trong bài ghi (tác giả, năm); cuối bài liệt kê đủ để người khác tìm lại. Ví dụ:\n\n- Trong bài: (Stanley và cộng sự, 2018).\n- Danh mục: Tên tác giả. (Năm). *Tên bài*. Tên tạp chí, tập(số), trang. Đường dẫn DOI.\n\n**Chỉ liệt kê nguồn bạn đã mở và đọc.** Công cụ AI có thể tạo ra tài liệu nghe rất thật mà không tồn tại, nên mỗi mục phải được mở lại từ đường dẫn gốc. Phần khai báo AI ghi ba điều: công cụ, việc đã nhờ, và bạn đã kiểm tra gì.\n\n## 3. Sửa ba lượt, mỗi lượt một việc\n\n1. **Lượt ý:** chỉ đọc tiêu đề và câu đầu mỗi đoạn. Có thành một câu chuyện không?\n2. **Lượt số:** một người đọc số trong báo cáo, một người dò trong bảng tính.\n3. **Lượt câu:** cắt chữ thừa, đọc to đoạn khó.\n\n> [!EXAMPLE] Ví dụ 8: Một con số ở ba nơi\n> **Tình huống:** tóm tắt ghi 527 giỏ, chương 4 ghi 517, trang chiếu ghi \"hơn 550\". Đức tìm ra vì anh lập một **sổ số**: mỗi con số quan trọng một dòng, kèm nguồn và những trang có dùng nó.\n>\n> **Rút ra:** một số sai làm người đọc nghi ngờ cả trăm số đúng.\n\n> [!TIP] Tiêu đề nói kết luận\n> Thay \"Kết quả khảo sát\" bằng \"Mười người thích thì chưa tới hai người trả trước\". Người đọc lướt vẫn hiểu. Con số ấy là 24 / 145 = 17%.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Báo cáo tại trường thường có bìa, mục lục, danh mục bảng và phụ lục theo mẫu của khoa. Hỏi mẫu từ tuần 1. Đặt bảng hỏi, dữ liệu đã ẩn danh và bảng tính vào phụ lục.\n\n> [!WARNING] Lỗi hay gặp\n> Mỗi người viết một chương rồi ghép lại đêm cuối. Giọng văn khác nhau là lỗi nhỏ; giả định khác nhau giữa các chương là lỗi lớn.\n\n> Nguồn: quy tắc trích dẫn APA 7 trình bày theo kiến thức chung; mẫu sáu phần và ba lượt sửa do ban biên tập soạn.",
      "config": {},
      "estimatedMinutes": 60,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i06_defend",
      "moduleId": "depj_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.5: Bảo vệ đề án trong mười lăm phút",
      "summary": "Chia thời gian, một trang một ý, chuẩn bị câu hỏi khó và cách trả lời khi không biết.",
      "externalUrl": "https://www.youtube.com/watch?v=Uzx1KiKcrh4",
      "contentText": "> Câu hỏi của bài: **hội đồng hỏi một câu bạn không biết: im lặng, đoán, hay làm gì?**\n\nHọc xong bài này, bạn trình bày đề án trong 15 phút và trả lời câu hỏi bằng bằng chứng, kể cả khi chưa biết *(CLO4, CLO5)*.\n\n## 1. Mười lăm phút đi đâu?\n\n| Phút | Phần | Trang chiếu |\n| :---: | :--- | ---: |\n| 0 - 2 | Một con người, một vấn đề, một con số | 1 |\n| 2 - 5 | Bối cảnh và khoảng trống | 2 |\n| 5 - 9 | Mô hình, khảo sát, kết quả thử nghiệm | 4 |\n| 9 - 13 | Khả thi, đề xuất, kế hoạch, cửa dừng | 3 |\n| 13 - 15 | Giới hạn và điều xin quyết định | 1 |\n\n> [!EXAMPLE] Ví dụ 9: Nói được bao nhiêu chữ?\n> **Tính:** nói rõ khoảng 130 từ một phút. 15 phút trừ 2 phút chuyển người và chuyển trang còn 13 × 130 = 1.690 từ, chia cho 4 người là khoảng 420 từ mỗi người.\n>\n> **Rút ra:** báo cáo dài gấp nhiều lần như thế. Thuyết trình là chọn, không phải đọc nhanh hơn.\n\n## 2. Mỗi trang một ý, có bằng chứng\n\nTiêu đề là một câu khẳng định, phần còn lại là một biểu đồ hay một bảng nhỏ chứng minh câu ấy. Chữ đủ to để người ngồi cuối phòng đọc được. Nguồn ghi ngay dưới hình.\n\n## 3. Trả lời câu hỏi khó\n\nBốn bước: **nghe hết**, **nhắc lại ngắn**, **trả lời trước rồi mới giải thích**, **chỉ ra bằng chứng**. Khi không biết: nói chưa biết, nói điều gần nhất mình biết, và nói sẽ tìm bằng cách nào.\n\n> [!EXAMPLE] Ví dụ 10: Ba câu hỏi nhóm Vy đã gặp\n> **Hỏi:** \"Sàn thương mại điện tử cũng bán giỏ rau thì sao?\" **Đáp:** \"Chúng em sẽ mất một phần khách. Lợi thế của Suối Mây là rau hái buổi sáng và khách biết tên người trồng. Nếu đơn dưới 500 giỏ trong hai tháng, cửa dừng sẽ kích hoạt.\"\n>\n> **Hỏi:** \"Số 0,9 triệu đồng có chắc không?\" **Đáp:** \"Khoảng từ 0,6 đến 1,2. Hộ tự đăng ký nên có thể cao hơn thật. Đợt hai chúng em đề nghị bốc thăm.\"\n>\n> **Hỏi:** \"Thuế của hợp tác xã thay đổi ra sao khi bán trực tiếp?\" **Đáp:** \"Chúng em chưa tìm hiểu phần này. Việc đầu tiên trong kế hoạch là hỏi kế toán hợp tác xã và cơ quan thuế.\"\n\n> [!TIP] Buổi hội đồng thử\n> Nhờ một nhóm khác làm hội đồng, mỗi người chuẩn bị ba câu hỏi khó. Tập đủ thời gian ít nhất hai lần, một lần không có máy chiếu.\n\n> [!NOTE] Góc nhìn Việt Nam\n> Người Việt trẻ thường ngại nói \"em chưa biết\" trước thầy cô. Trong bảo vệ đề án, câu ấy kèm cách tìm câu trả lời được đánh giá cao hơn một câu đoán tự tin.\n\n> [!WARNING] Lỗi hay gặp\n> Để một người giỏi trả lời tất cả. Đề cương chấm cả sự phối hợp của nhóm, nên hãy chia trước ai trả lời mảng nào.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Viết phần đặt vấn đề năm câu cho đề tài của nhóm. Gạch chân con số ở câu 4.\n2. Hai phương án, ba tiêu chí với trọng số 50%, 30%, 20%. Điểm của X: 4, 2, 5; của Y: 3, 5, 3. Phương án nào thắng? Nếu trọng số là 70%, 10%, 20% thì sao?\n3. Liệt kê năm câu hỏi mà bạn sợ nhất khi bảo vệ, viết câu trả lời bắt đầu bằng kết luận.\n\n> [!NOTE] Đáp án\n> Câu 2: với bộ đầu, X = 3,6 và Y = 3,6, hòa nhau, nên bảng điểm chưa quyết được. Với bộ sau, X = 4,0 và Y = 3,2, X thắng. Câu 1 đạt khi người ngoài ngành hiểu ai đang mất gì. Câu 3 đạt khi có ít nhất một câu trả lời \"chưa biết\" kèm cách tìm.\n\n> Nguồn: tốc độ nói và cách trả lời là kinh nghiệm phổ biến về thuyết trình; tiêu chí chấm theo đề cương 079780.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i06_fc",
      "moduleId": "depj_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Đề xuất, báo cáo và bảo vệ (9 thẻ)",
      "summary": "Chín thẻ về đặt vấn đề, đề xuất, chọn phương án, viết và bảo vệ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "depj_fc06_1",
            "front": "Phần đặt vấn đề",
            "back": "Bối cảnh, hiện trạng, khoảng cách, hậu quả, câu hỏi."
          },
          {
            "id": "depj_fc06_2",
            "front": "Giải pháp đội lốt vấn đề",
            "back": "\"Chưa có ứng dụng\" không phải vấn đề; rau bị bỏ mới là vấn đề."
          },
          {
            "id": "depj_fc06_3",
            "front": "Sáu phần của một đề xuất",
            "back": "Ai, việc gì, nguồn nào, bao giờ, đo bằng gì, ai có thể thiệt."
          },
          {
            "id": "depj_fc06_4",
            "front": "Ma trận trọng số",
            "back": "Nhân điểm với trọng số rồi cộng lại để so phương án."
          },
          {
            "id": "depj_fc06_5",
            "front": "Phân tích độ nhạy",
            "back": "Đổi giả định xem kết luận có đổi không."
          },
          {
            "id": "depj_fc06_6",
            "front": "Trang tóm tắt",
            "back": "Đứng đầu báo cáo, viết sau cùng, đủ để ra quyết định."
          },
          {
            "id": "depj_fc06_7",
            "front": "Sổ số",
            "back": "Mỗi con số quan trọng một dòng, kèm nguồn và nơi dùng."
          },
          {
            "id": "depj_fc06_8",
            "front": "Khai báo AI",
            "back": "Công cụ, việc đã nhờ, điều đã kiểm tra."
          },
          {
            "id": "depj_fc06_9",
            "front": "Khi không biết câu trả lời",
            "back": "Nói chưa biết, nói điều gần nhất mình biết, nói cách sẽ tìm."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i06_quiz",
      "moduleId": "depj_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Đề xuất và bảo vệ đề án (8 câu • 13 phút)",
      "summary": "Tám câu về đặt vấn đề, đề xuất, ma trận quyết định, báo cáo và trả lời hội đồng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 13,
        "questions": [
          {
            "id": "depj_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là vấn đề, không phải giải pháp đội lốt?",
            "options": [
              {
                "id": "a",
                "text": "Hợp tác xã chưa có trang web"
              },
              {
                "id": "b",
                "text": "Hợp tác xã cần dùng AI"
              },
              {
                "id": "c",
                "text": "18% rau bị bỏ mỗi tháng vì không biết trước nhu cầu"
              },
              {
                "id": "d",
                "text": "Chưa có hệ thống quản lý hiện đại"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Câu đúng nêu thiệt hại và nguyên nhân, để ngỏ nhiều cách giải quyết.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "depj_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Đề xuất nào đủ phần nhất?",
            "options": [
              {
                "id": "a",
                "text": "20 hợp tác xã dùng chung mẫu đặt hàng trong 12 tháng, đo bằng tỷ lệ rau bỏ"
              },
              {
                "id": "b",
                "text": "Nâng cao nhận thức của người dân về kinh tế số"
              },
              {
                "id": "c",
                "text": "Đầu tư mạnh vào hạ tầng hiện đại"
              },
              {
                "id": "d",
                "text": "Các bên cần phối hợp chặt chẽ hơn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nó có người làm, thời hạn và chỉ số. Ba câu kia không ai kiểm tra được đã xong hay chưa.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "depj_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Trọng số 60%, 40%. Phương án X được 3 và 5, phương án Y được 4 và 2. Kết quả nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Y thắng, 3,8 so với 3,2"
              },
              {
                "id": "b",
                "text": "X thắng, 3,8 so với 3,2"
              },
              {
                "id": "c",
                "text": "Hai phương án bằng nhau, 4,0"
              },
              {
                "id": "d",
                "text": "X thắng, 8 so với 6"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "X = 0,6 × 3 + 0,4 × 5 = 3,8; Y = 0,6 × 4 + 0,4 × 2 = 3,2. Cộng thẳng 8 và 6 là bỏ quên trọng số.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "depj_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Đổi trọng số một chút thì phương án thắng cuộc thay đổi. Báo cáo nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Giấu bảng thứ hai đi"
              },
              {
                "id": "b",
                "text": "Bỏ hết bảng điểm"
              },
              {
                "id": "c",
                "text": "Chỉnh điểm để phương án mình thích luôn thắng"
              },
              {
                "id": "d",
                "text": "Nêu rõ mỗi phương án thắng trong điều kiện nào"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Người ra quyết định cần biết kết luận dựa vào ưu tiên nào.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "depj_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Trang tóm tắt của báo cáo nên viết khi nào?",
            "options": [
              {
                "id": "a",
                "text": "Trước khi chọn đề tài"
              },
              {
                "id": "b",
                "text": "Ngay sau khảo sát"
              },
              {
                "id": "c",
                "text": "Không cần viết"
              },
              {
                "id": "d",
                "text": "Sau khi các phần khác đã xong"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Chỉ khi có kết quả và đề xuất cuối cùng, bạn mới tóm tắt đúng được.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "depj_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Công cụ AI gợi ý một bài báo rất hợp ý bạn. Việc nào phải làm trước khi trích dẫn?",
            "options": [
              {
                "id": "a",
                "text": "Trích ngay vì AI đã đọc nhiều bài"
              },
              {
                "id": "b",
                "text": "Hỏi lại AI xem bài có thật không"
              },
              {
                "id": "c",
                "text": "Mở bài gốc, đọc và kiểm tra nó nói đúng điều đó"
              },
              {
                "id": "d",
                "text": "Đổi năm xuất bản cho mới hơn"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Bài có thể không tồn tại, hoặc nói điều khác. Hỏi lại chính công cụ ấy không phải là kiểm tra.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "depj_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Hội đồng hỏi về thuế, phần nhóm chưa tìm hiểu. Câu trả lời nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Nhóm chưa biết; bước đầu trong kế hoạch là hỏi kế toán và cơ quan thuế"
              },
              {
                "id": "b",
                "text": "Phần đó không quan trọng ạ"
              },
              {
                "id": "c",
                "text": "Chắc là không phải nộp thuế"
              },
              {
                "id": "d",
                "text": "Xin mời câu hỏi tiếp theo"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nó trung thực và cho thấy cách tìm câu trả lời.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "depj_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Mỗi trang chiếu tốt nên có gì?",
            "options": [
              {
                "id": "a",
                "text": "Toàn văn một mục của báo cáo"
              },
              {
                "id": "b",
                "text": "Một ý khẳng định và bằng chứng cho ý đó"
              },
              {
                "id": "c",
                "text": "Ít nhất năm biểu đồ"
              },
              {
                "id": "d",
                "text": "Hiệu ứng chuyển động ở mọi dòng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Người nghe không thể vừa đọc một trang chữ vừa nghe bạn nói.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 13,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i06_report",
      "moduleId": "depj_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 3, nhóm: Báo cáo đề án",
      "summary": "Nộp tuần 9: báo cáo 5.000 đến 7.000 từ theo một trong ba hướng: chiến lược cho doanh nghiệp, khởi nghiệp số nhỏ hoặc chính sách.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để hỏi lại khái niệm, kiểm tra công thức bảng tính và chính tả. Phân tích, số liệu, lập luận và câu chữ của bài phải là của nhóm. Không đưa dữ liệu cá nhân của ai vào công cụ AI. Cuối bài ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nBáo cáo đề án của nhóm, 5.000 đến 7.000 từ chưa kể phụ lục, nộp tuần 9 *(CLO1 đến CLO5)*. Chọn **một** trong ba hướng:\n\n1. **Chiến lược kinh doanh số cho một doanh nghiệp hoặc hợp tác xã thật** mà nhóm được phép tìm hiểu.\n2. **Khởi nghiệp số nhỏ:** một ý tưởng của nhóm, có ít nhất một lần thử với khách thật trong bốn tuần.\n3. **Chính sách cho một địa phương hoặc một ngành:** đánh giá tác động, dự báo và đề xuất cho một điểm nghẽn, ví dụ tiếp tục câu chuyện Suối Mây với câu hỏi mới.\n\n## Sáu phần\n\n1. **Đặt vấn đề** trong năm câu, có con số thiệt hại (Bài 6.1).\n2. **Bối cảnh, kinh nghiệm và khoảng trống:** ít nhất tám nguồn đã đọc (Chương 1, 2, 4).\n3. **Mô hình và bằng chứng:** khung kinh doanh hoặc mô hình nghiên cứu, dữ liệu và cách thu (Chương 3).\n4. **Khả thi và dự báo:** hòa vốn, ba kịch bản, giả định ghi rõ (Bài 3.5, 5.1 đến 5.3).\n5. **Đề xuất và kế hoạch:** so ít nhất ba phương án, kế hoạch, rủi ro, cửa dừng, tác động tới môi trường và cộng đồng (Chương 5, 6).\n6. **Kết luận:** trả lời đúng câu hỏi ở phần 1, nêu giới hạn và hướng sai có thể có (Bài 4.4).\n\nĐặt thêm một trang tóm tắt ở đầu. Phụ lục gồm bảng hỏi, dữ liệu đã ẩn danh, bảng tính, khai báo AI và bảng đóng góp. Số từ và số nguồn là gợi ý của khóa mở; tại trường, hãy theo quy định của giảng viên.\n\n> [!TIP] Viết từ giữa ra hai đầu\n> Bắt đầu bằng phần 3 và 4 vì đã có số liệu. Viết phần 1 sau, và viết trang tóm tắt cuối cùng.\n\n> [!WARNING] Số liệu bịa\n> Một khảo sát 12 người thật có giá trị hơn 300 dòng tự điền. Bịa số liệu là gian lận học thuật, và chỉ cần mở bảng tính là thấy.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Cấu trúc (CLO4)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đủ sáu phần và trang tóm tắt, cân đối, chuyển ý rõ."
          },
          {
            "criterion": "Nội dung các phần (CLO1, CLO2, CLO3)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Xu hướng công nghệ đúng, dữ liệu thật, khả thi và dự báo tính đúng, chiến lược có chỉ số môi trường và cộng đồng."
          },
          {
            "criterion": "Lập luận (CLO1, CLO2)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "So ít nhất ba phương án, thử đổi trọng số, độ mạnh của kết luận khớp với bằng chứng."
          },
          {
            "criterion": "Kết luận (CLO3, CLO5)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Trả lời đúng câu hỏi ban đầu, nêu giới hạn và hướng sai, nói rõ bước tiếp theo."
          },
          {
            "criterion": "Hình thức và trích dẫn (CLO4)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Sạch lỗi, ít nhất tám nguồn theo APA 7, ghi rõ phần có AI hỗ trợ và bảng đóng góp."
          }
        ]
      },
      "estimatedMinutes": 600,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_deproject_079780",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-28T12:00:00Z",
      "updatedAt": "2026-12-28T12:00:00Z",
      "id": "depj_i06_final_quiz",
      "moduleId": "depj_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Đề án ngành Kinh tế số (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi nộp báo cáo đề án.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "depj_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Giá trị tăng thêm của một doanh nghiệp là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tổng tiền khách trả"
              },
              {
                "id": "b",
                "text": "Lợi nhuận sau thuế"
              },
              {
                "id": "c",
                "text": "Doanh thu trừ đầu vào mua từ nơi khác"
              },
              {
                "id": "d",
                "text": "Tổng giá trị giao dịch trên sàn"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nhờ trừ đầu vào, giá trị tăng thêm cộng lại được thành GDP mà không đếm trùng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "depj_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Báo A viết kinh tế số bằng 14% GDP, báo B viết một nước khác đạt 35%. Việc đầu tiên cần làm là gì?",
            "options": [
              {
                "id": "a",
                "text": "Kiểm tra hai con số có cùng định nghĩa và phạm vi không"
              },
              {
                "id": "b",
                "text": "Kết luận nước kia phát triển gấp 2,5 lần"
              },
              {
                "id": "c",
                "text": "Lấy trung bình hai con số"
              },
              {
                "id": "d",
                "text": "Bỏ cả hai vì báo chí không đáng tin"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phần lõi và phần mở rộng có thể chênh nhau hơn ba lần trong cùng một nước.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "depj_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Hiệu ứng mạng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Mạng nhanh hơn khi mua gói đắt"
              },
              {
                "id": "b",
                "text": "Thêm người dùng làm dịch vụ đáng giá hơn với những người dùng khác"
              },
              {
                "id": "c",
                "text": "Chi phí giảm khi sản xuất nhiều"
              },
              {
                "id": "d",
                "text": "Quảng cáo lan trên mạng xã hội"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chi phí giảm theo sản lượng là lợi thế quy mô, một điều khác.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "depj_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Giá bán 200, chi phí biến đổi 140, chi phí cố định 24.000 (nghìn đồng một tháng). Điểm hòa vốn là bao nhiêu sản phẩm?",
            "options": [
              {
                "id": "a",
                "text": "120"
              },
              {
                "id": "b",
                "text": "171"
              },
              {
                "id": "c",
                "text": "600"
              },
              {
                "id": "d",
                "text": "400"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "24.000 / (200 - 140) = 400. Lấy 24.000 / 200 = 120 là quên chi phí biến đổi.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "depj_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao số người trả trước thường là bằng chứng mạnh hơn số người nói \"rất thích\"?",
            "options": [
              {
                "id": "a",
                "text": "Vì số đó luôn lớn hơn"
              },
              {
                "id": "b",
                "text": "Vì người trả trước không bao giờ bỏ"
              },
              {
                "id": "c",
                "text": "Vì khảo sát nào cũng sai"
              },
              {
                "id": "d",
                "text": "Vì họ chịu một cái giá thật cho câu trả lời"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Lời khen miễn phí. Tiền, thời gian hoặc chữ ký cho thấy ý định rõ hơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "depj_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Doanh số nhóm tham gia tăng từ 40 lên 52, nhóm so sánh từ 42 lên 47. Tác động ước lượng là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "12"
              },
              {
                "id": "b",
                "text": "5"
              },
              {
                "id": "c",
                "text": "7"
              },
              {
                "id": "d",
                "text": "17"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "(52 - 40) - (47 - 42) = 12 - 5 = 7. Phần 5 đã xảy ra dù không có dự án.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "depj_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Doanh thu ngành điện tử tăng 30% nhưng giá trị giữ lại hầu như không đổi. Giải thích nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Linh kiện nhập về tăng gần bằng doanh thu"
              },
              {
                "id": "b",
                "text": "Người lao động nghỉ nhiều hơn"
              },
              {
                "id": "c",
                "text": "Người dân dùng Internet ít đi"
              },
              {
                "id": "d",
                "text": "Doanh thu được tính sai đơn vị"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lắp ráp nhiều hơn làm doanh thu tăng, còn phần thêm vào trong nước vẫn mỏng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "depj_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Trong đề án của khóa này, ngưỡng nào nên được viết trước khi chạy thử nghiệm?",
            "options": [
              {
                "id": "a",
                "text": "Số trang của báo cáo"
              },
              {
                "id": "b",
                "text": "Điều kiện để đi tiếp, sửa hoặc dừng"
              },
              {
                "id": "c",
                "text": "Màu của logo"
              },
              {
                "id": "d",
                "text": "Tên người được khen thưởng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Viết sau khi thấy kết quả thì con số nào cũng thành \"đạt\".",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "depj_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Phần môi trường của báo cáo nào có giá trị nhất?",
            "options": [
              {
                "id": "a",
                "text": "Cam kết bảo vệ môi trường mạnh mẽ"
              },
              {
                "id": "b",
                "text": "Dán hình chiếc lá lên bao bì"
              },
              {
                "id": "c",
                "text": "Rau bỏ giảm từ 18% xuống 12%, cân mỗi tuần, có sổ ghi"
              },
              {
                "id": "d",
                "text": "Nói rằng công nghệ số luôn sạch"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nó có mốc ban đầu, kết quả và cách đo mà người khác lặp lại được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "depj_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Vốn 50 triệu đồng, hai năm mỗi năm thu 33 triệu, chiết khấu 10%. Kết luận nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "NPV bằng 16 triệu đồng, nên làm"
              },
              {
                "id": "b",
                "text": "NPV bằng 0"
              },
              {
                "id": "c",
                "text": "NPV âm vì vốn lớn hơn mỗi năm thu"
              },
              {
                "id": "d",
                "text": "NPV khoảng 7,3 triệu đồng, dương"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "33 / 1,1 + 33 / 1,21 - 50 = 30 + 27,3 - 50 = 7,3. Số 16 là chưa chiết khấu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "depj_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Nhà nước nên hỗ trợ một việc khi nào, theo lập luận về thất bại thị trường?",
            "options": [
              {
                "id": "a",
                "text": "Khi xã hội được lợi hơn chi phí nhưng riêng doanh nghiệp không đủ lợi để làm"
              },
              {
                "id": "b",
                "text": "Khi doanh nghiệp xin"
              },
              {
                "id": "c",
                "text": "Khi việc đó đang thời thượng"
              },
              {
                "id": "d",
                "text": "Khi doanh nghiệp đã lời lớn từ việc đó"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nếu doanh nghiệp tự có lợi để làm, tiền hỗ trợ không tạo thêm gì.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "depj_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Đường găng của một dự án là gì?",
            "options": [
              {
                "id": "a",
                "text": "Việc tốn nhiều tiền nhất"
              },
              {
                "id": "b",
                "text": "Chuỗi việc dài nhất, quyết định ngày xong sớm nhất"
              },
              {
                "id": "c",
                "text": "Danh sách rủi ro lớn nhất"
              },
              {
                "id": "d",
                "text": "Việc do trưởng nhóm làm"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Muốn xong sớm hơn, phải rút ngắn một việc trên chuỗi này.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "depj_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Việc P 3 tuần; sau P là Q 4 tuần và R 2 tuần làm song song; cuối cùng S 1 tuần sau cả hai. R trễ 1 tuần thì sao?",
            "options": [
              {
                "id": "a",
                "text": "Dự án trễ 1 tuần"
              },
              {
                "id": "b",
                "text": "Dự án vẫn xong sau 8 tuần"
              },
              {
                "id": "c",
                "text": "Dự án xong sau 10 tuần"
              },
              {
                "id": "d",
                "text": "Phải bỏ việc R"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đường găng là 3 + 4 + 1 = 8. Đường qua R dài 6, có 2 tuần dự trữ, nên trễ 1 tuần chưa ảnh hưởng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "depj_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Một bạn trong nhóm trễ hẹn lần thứ hai. Cách làm nào phù hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Im lặng rồi trừ điểm cuối kỳ"
              },
              {
                "id": "b",
                "text": "Làm thay để kịp nộp"
              },
              {
                "id": "c",
                "text": "Nói riêng, hỏi chỗ kẹt, thống nhất sản phẩm và ngày mới, ghi biên bản"
              },
              {
                "id": "d",
                "text": "Nhắn vào nhóm chung để phê bình"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Vừa giữ người, vừa có bằng chứng nếu việc lặp lại.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "depj_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Tài liệu tham khảo nào được phép xuất hiện trong danh mục của nhóm?",
            "options": [
              {
                "id": "a",
                "text": "Bài AI gợi ý mà chưa mở được"
              },
              {
                "id": "b",
                "text": "Bài chỉ thấy tên trong một bài khác"
              },
              {
                "id": "c",
                "text": "Bài thêm vào cho danh mục dài hơn"
              },
              {
                "id": "d",
                "text": "Bài nhóm đã mở, đọc và có dẫn trong báo cáo"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Danh mục là lời cam đoan rằng người đọc có thể lần theo bước chân của bạn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "depj_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Giữa kỳ, giá rau tăng mạnh và nhiều hộ muốn bán ra ngoài. Nhóm nên làm gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Cập nhật giả định về giá, chạy lại kịch bản và cửa dừng"
              },
              {
                "id": "b",
                "text": "Bỏ đề tài và chọn đề tài khác"
              },
              {
                "id": "c",
                "text": "Giữ nguyên kế hoạch như chưa có gì"
              },
              {
                "id": "d",
                "text": "Xóa số liệu của tháng giá tăng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mô hình được viết để cập nhật. Biến động thật là dữ liệu tốt cho phần rủi ro.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "depj_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nên mời người phản bác kết luận của nhóm trước khi nộp?",
            "options": [
              {
                "id": "a",
                "text": "Để thấy lỗ hổng khi còn kịp sửa"
              },
              {
                "id": "b",
                "text": "Để báo cáo dài hơn"
              },
              {
                "id": "c",
                "text": "Để chia trách nhiệm nếu bị điểm thấp"
              },
              {
                "id": "d",
                "text": "Để khỏi phải tập thuyết trình"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Câu hỏi của người phản bác thường chính là câu của hội đồng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "depj_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Sau khóa học, bạn muốn thử bán thật một ý tưởng nhỏ. Bước đầu nào học được nhiều nhất với ít tiền nhất?",
            "options": [
              {
                "id": "a",
                "text": "Vay tiền làm ứng dụng hoàn chỉnh"
              },
              {
                "id": "b",
                "text": "Nhận đặt trước của 20 người bằng mẫu đơn giản trong bốn tuần"
              },
              {
                "id": "c",
                "text": "Chờ đến khi có đủ mọi số liệu"
              },
              {
                "id": "d",
                "text": "Thuê văn phòng và in danh thiếp"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nó thử đúng giả định khó nhất, ai sẽ trả tiền, và dừng lại được mà không đau.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "depj_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Kinh nghiệm Estonia thường được nhắc tới vì nền móng nào?",
            "options": [
              {
                "id": "a",
                "text": "Dân số rất đông"
              },
              {
                "id": "b",
                "text": "Ngành điện tử lớn nhất thế giới"
              },
              {
                "id": "c",
                "text": "Định danh điện tử dùng chung cho mọi dịch vụ"
              },
              {
                "id": "d",
                "text": "Không cần luật về dữ liệu"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Khi ai cũng chứng minh được mình là ai trên mạng, các dịch vụ khác mới xây lên được.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "depj_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Đơn hàng tăng gấp đôi nhưng xe và người đóng giỏ không theo kịp. Dự án vướng loại khả thi nào?",
            "options": [
              {
                "id": "a",
                "text": "Tài chính"
              },
              {
                "id": "b",
                "text": "Thị trường"
              },
              {
                "id": "c",
                "text": "Kỹ thuật"
              },
              {
                "id": "d",
                "text": "Vận hành"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Có khách và có công cụ vẫn chưa đủ; người và xe phải kham nổi.",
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
      "id": "depj_ann_welcome",
      "classId": "public_lms_deproject_079780",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Đề án ngành Kinh tế số (079780)!",
      "content": "Khóa học có 6 chương trong 9 tuần, bám theo đề cương 079780 và thêm các bài về khảo sát, tính khả thi, đo tác động, kế hoạch, viết báo cáo và bảo vệ. Hãy đọc bài hướng dẫn học, mở trang dữ liệu, rồi vào Chương 1 để gặp nhóm Vy ở hợp tác xã Suối Mây. Lập nhóm sớm, vì hồ sơ đề án bắt đầu ngay tuần này. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-28T12:00:00Z"
    }
  ]
}
DEPJ_SEED_JSON;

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
