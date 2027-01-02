<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Quản trị chiến lược trong môi trường số (079771)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/digitalStrategyLmsSeed.ts (9 modules, 53 published items).
 */

function ensureDigitalStrategyFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_stratdig_079771';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['sde_i08_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'SDE_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_stratdig_079771",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "079771",
    "title": "Quản trị chiến lược trong môi trường số (079771) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 079771 (3 tín chỉ, 9 tuần). Gồm 30 bài giảng ngắn, 30 video, 66 flashcard, 92 câu trắc nghiệm, 3 bài tập và bộ dữ liệu 18 quán để thực hành. Nội dung đi từ PESTEL, năm lực lượng, SWOT, QSPM đến Agile, Lean, kịch bản, mô hình nền tảng và thuê bao, đổi mới sáng tạo, phân tích dữ liệu, rồi thực thi bằng BSC và OKR. Một chuỗi cà phê hư cấu đi suốt tám chương để bạn thấy các công cụ nối với nhau ra sao.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "QTCL01",
    "coverTheme": "ocean-indigo",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "45 giờ trên lớp + 105 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1): Hiểu các nguyên tắc, lý thuyết, mô hình chiến lược, ma trận và công cụ truyền thống lẫn đương đại trong bối cảnh chuyển đổi số.",
        "CLO2 (K1, K3, K4): Ứng dụng công cụ chiến lược trong bối cảnh tác động của công nghệ số và môi trường cạnh tranh.",
        "CLO3 (S2): Đánh giá vị thế của doanh nghiệp trong môi trường kinh doanh số.",
        "CLO4 (S2): Vận dụng tư duy chiến lược vào mô hình kinh doanh mới, đặc biệt là nền tảng số.",
        "CLO5 (A2): Phát triển khả năng phản biện và giải quyết vấn đề trong môi trường kinh doanh số."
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
          "topic": "Chương 1: Chiến lược và môi trường số",
          "activity": "Bài 1.1 đến 1.3, flashcard, quiz. Lập nhóm."
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2, phần phân tích",
          "activity": "Bài 2.1 đến 2.3. Chọn doanh nghiệp dùng cho cả ba bài tập, bắt đầu Bài tập 1."
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 2, phần lựa chọn",
          "activity": "Bài 2.4 và 2.5, flashcard, quiz. Hai thành viên chấm riêng các ma trận rồi so sánh."
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 3: Tư duy chiến lược linh hoạt",
          "activity": "Bài 3.1 đến 3.4, flashcard, quiz. Nộp Bài tập 1 (30%)."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 4: Công nghệ số và lợi thế cạnh tranh",
          "activity": "Bài 4.1 đến 4.4, flashcard, quiz. Chọn mô hình cho Bài tập 2."
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 5: Mô hình kinh doanh số",
          "activity": "Bài 5.1 đến 5.4, flashcard, quiz. Thử một giả định với ít nhất 20 người."
        },
        {
          "week": "Tuần 7 (20g)",
          "topic": "Chương 6: Chiến lược đổi mới sáng tạo",
          "activity": "Bài 6.1 đến 6.3, flashcard, quiz. Trình bày Bài tập 2 (20%)."
        },
        {
          "week": "Tuần 8 (20g)",
          "topic": "Chương 7: Quyết định chiến lược bằng dữ liệu",
          "activity": "Bài 7.1 đến 7.3, flashcard, quiz. Dựng bảng điều khiển từ dữ liệu 18 quán, viết bản nháp tiểu luận."
        },
        {
          "week": "Tuần 9 (20g)",
          "topic": "Chương 8: Thực thi chiến lược số",
          "activity": "Bài 8.1 đến 8.4, đề tổng hợp, hoàn thành và nộp Bài tập 3 (50%)."
        }
      ],
      "capstoneScenario": {
        "title": "Từ chẩn đoán đến kế hoạch 24 tháng",
        "description": "Nhóm theo một doanh nghiệp có thật suốt 9 tuần: chẩn đoán vị thế, bảo vệ một mô hình kinh doanh số đã thử với người thật, rồi viết kế hoạch chiến lược 24 tháng có lộ trình, thẻ điểm và ngưỡng đổi hướng.",
        "deliverables": [
          "Báo cáo chẩn đoán 5 đến 6 trang (Tuần 2 đến 4)",
          "Buổi bảo vệ 10 phút trước hội đồng đầu tư (Tuần 5 đến 7)",
          "Tiểu luận 15 đến 18 trang (Tuần 6 đến 9)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Quản trị chiến lược, sách mở 2025 (tiếng Anh)",
          "url": "https://doi.org/10.21061/strategicmanagementandcaseanalysis",
          "category": "Sách và tài liệu mở"
        },
        {
          "name": "OpenStax: cạnh tranh, chiến lược và lợi thế (tiếng Anh)",
          "url": "https://openstax.org/books/principles-management/pages/8-6-competition-strategy-and-competitive-advantage",
          "category": "Sách và tài liệu mở"
        },
        {
          "name": "Tuyên ngôn Agile",
          "url": "https://agilemanifesto.org/",
          "category": "Sách và tài liệu mở"
        },
        {
          "name": "Balanced Scorecard Institute: bốn góc nhìn (tiếng Anh)",
          "url": "https://balancedscorecard.org/bsc-basics/articles-videos/the-four-perspectives-of-the-balanced-scorecard/",
          "category": "Công cụ thực hành"
        },
        {
          "name": "What Matters: OKR và ví dụ (tiếng Anh)",
          "url": "https://www.whatmatters.com/faqs/okr-meaning-definition-example",
          "category": "Công cụ thực hành"
        },
        {
          "name": "Power BI: các gói và giá (tiếng Anh)",
          "url": "https://www.microsoft.com/en-us/power-platform/products/power-bi/pricing",
          "category": "Công cụ thực hành"
        },
        {
          "name": "Cục Thống kê: kinh tế số trong GDP",
          "url": "https://www.nso.gov.vn/tin-tuc-thong-ke/2026/01/thong-cao-bao-chi-ty-trong-gia-tri-tang-them-cua-kinh-te-so-trong-gdp-grdp-giai-doan-2021-2025/",
          "category": "Số liệu và báo cáo"
        },
        {
          "name": "McKinsey, Hiện trạng AI, 8/2026 (tiếng Anh)",
          "url": "https://www.mckinsey.com/capabilities/quantumblack/our-insights/the-state-of-ai",
          "category": "Số liệu và báo cáo"
        },
        {
          "name": "Luật Bảo vệ dữ liệu cá nhân số 91/2025/QH15",
          "url": "https://thuvienphapluat.vn/van-ban/Bo-may-hanh-chinh/Luat-Bao-ve-du-lieu-ca-nhan-2025-so-91-2025-QH15-625628.aspx",
          "category": "Pháp luật"
        }
      ]
    },
    "createdAt": "2026-12-27T12:00:00Z",
    "updatedAt": "2026-12-27T12:00:00Z"
  },
  "modules": [
    {
      "id": "sde_m00",
      "classId": "public_lms_stratdig_079771",
      "title": "Tổng quan & Định hướng học tập (079771)",
      "description": "Lộ trình 9 tuần (150 giờ), giáo trình, cách học, cách đánh giá, dữ liệu 18 quán và bảng mẫu.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "sde_m01",
      "classId": "public_lms_stratdig_079771",
      "title": "Chương 1: Chiến lược và môi trường số",
      "description": "Tuần 1 • CLO1, CLO2, CLO3, CLO5 • Chiến lược là lựa chọn, VRIO, năng lực động và ba bậc số hóa",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "sde_m02",
      "classId": "public_lms_stratdig_079771",
      "title": "Chương 2: Phân tích và lựa chọn chiến lược",
      "description": "Tuần 2 và 3 • CLO1, CLO2, CLO3, CLO5 • PESTEL, năm lực lượng, EFE, IFE, CPM, TOWS và QSPM",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "sde_m03",
      "classId": "public_lms_stratdig_079771",
      "title": "Chương 3: Tư duy chiến lược linh hoạt",
      "description": "Tuần 4 • CLO1, CLO2, CLO4, CLO5 • Chọn cách lập chiến lược, Agile, Lean Startup, kịch bản và Bài tập 1",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "sde_m04",
      "classId": "public_lms_stratdig_079771",
      "title": "Chương 4: Công nghệ số và lợi thế cạnh tranh",
      "description": "Tuần 5 • CLO1, CLO2, CLO3, CLO5 • Đám mây, AI, chuỗi giá trị, tự làm hay thuê và lộ trình công nghệ",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "sde_m05",
      "classId": "public_lms_stratdig_079771",
      "title": "Chương 5: Mô hình kinh doanh số",
      "description": "Tuần 6 • CLO1 đến CLO5 • Khung mô hình, freemium, nền tảng và thuê bao",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "sde_m06",
      "classId": "public_lms_stratdig_079771",
      "title": "Chương 6: Chiến lược đổi mới sáng tạo",
      "description": "Tuần 7 • CLO1, CLO2, CLO4, CLO5 • Các loại đổi mới, phễu ý tưởng, đổi mới mở và Bài tập 2",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "sde_m07",
      "classId": "public_lms_stratdig_079771",
      "title": "Chương 7: Quyết định chiến lược bằng dữ liệu",
      "description": "Tuần 8 • CLO1, CLO2, CLO3, CLO5 • Câu hỏi quyết định, CRISP-DM, đánh giá mô hình và bảng điều khiển",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "sde_m08",
      "classId": "public_lms_stratdig_079771",
      "title": "Chương 8: Thực thi chiến lược số",
      "description": "Tuần 9 • CLO1 đến CLO5 • Chỉ số dẫn dắt, BSC, OKR, dẫn dắt thay đổi, Bài tập 3 và đề tổng hợp",
      "sortOrder": 8,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i00_guide",
      "moduleId": "sde_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 9 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 079771, phần bổ sung, cách học mỗi bài và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn **nhìn vào một doanh nghiệp và nói được nó đang đứng ở đâu, nên chọn đường nào, bỏ đường nào, và làm sao biết mình chọn sai trước khi hết tiền**. Bạn dùng được cả công cụ kinh điển như năm lực lượng, SWOT, QSPM lẫn cách làm mới như thử nghiệm nhanh, kịch bản, mô hình nền tảng và điều hành bằng dữ liệu.\n\nKhóa học bám theo đề cương **Quản trị chiến lược trong môi trường số (079771)**, 3 tín chỉ, **150 giờ**, gồm giờ trên lớp và tự học, trong 9 tuần. Không cần học trước môn nào.\n\n**Tài liệu theo đề cương:**\n\n- John Gamble, Arthur A. Thompson, Margaret A. Peteraf (2024), *Essentials of Strategic Management: The Quest for Competitive Advantage*, McGraw-Hill. Đây là giáo trình chính.\n- John A. Pearce, Richard B. Robinson (Trần Đăng Khoa, Hoàng Lâm Tịnh dịch, 2022), *Quản trị chiến lược*, NXB Kinh tế TP.HCM. Giáo trình chính bằng tiếng Việt.\n- Andreas Hinterhuber, Tiziano Vescovi, Francesca Checchinato (chủ biên, 2021), *Managing Digital Transformation*, Routledge.\n- Fred R. David, Forest R. David (2020), *Strategic Management: A Competitive Advantage Approach*, Pearson. Có bản tiếng Việt năm 2017 của NXB Kinh tế TP.HCM.\n- Frank T. Rothaermel (2019), *Strategic Management*, McGraw-Hill.\n\n**Phần ban biên tập bổ sung.** Đề cương lặp lại Chương 2 ở hai tuần và bỏ trống vài mảng quan trọng. Khóa học thêm: ba cấp chiến lược và năng lực động (Bài 1.1, 1.2), bước lựa chọn chiến lược với QSPM (2.5), lập kịch bản (3.4), so sánh tự làm với thuê ngoài và luật dữ liệu, AI (4.3), phép tính nền tảng và thuê bao (5.3, 5.4), bộ dữ liệu 18 quán để tập phân tích (Chương 7), dẫn dắt thay đổi và khi nào phải xem lại chiến lược (8.4).\n\nBài giảng, ví dụ và câu hỏi do ban biên tập **tự soạn**, không chép từ sách. **Cà phê Sương Mai** và các nhân vật trong bài là hư cấu; mọi con số của chuỗi này là giả định. Số liệu về doanh nghiệp thật luôn có nguồn đi kèm. Bài học không phải lời khuyên đầu tư hay tư vấn pháp luật.\n\n## 2. Học mỗi bài thế nào?\n\n1. **Trả lời câu hỏi đầu bài** bằng một câu của bạn, trước khi đọc.\n2. **Xem video.** Video do các giảng viên và kênh bên ngoài thực hiện; số liệu trong video có thể cũ hơn bài học.\n3. **Tính lại các con số của Sương Mai**, rồi thay bằng một doanh nghiệp bạn biết.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm bài tập cuối chương và quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n\n**Lịch 9 tuần:** Chương 2 dài nhất nên có hai tuần, các chương khác mỗi chương một tuần. Bài tập 1 nộp ở tuần 4, Bài tập 2 ở tuần 7, tiểu luận ở tuần 9. Hãy chọn doanh nghiệp cho tiểu luận ngay từ tuần 2 và dùng chính doanh nghiệp đó cho cả ba bài.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Làm việc nhóm | 30% | Bài tập 1: Chẩn đoán vị thế một doanh nghiệp |\n| Thuyết trình nhóm | 20% | Bài tập 2: Bảo vệ một mô hình kinh doanh số |\n| Tiểu luận cuối kỳ | 50% | Bài tập 3: Kế hoạch chiến lược số 24 tháng |\n\nĐiểm tổng kết **trên hệ thống** gồm: quiz 30%, bài tập 50% và mức hoàn thành bài học 20%. Quiz là phần tự kiểm tra, đề cương không có. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Đề cương yêu cầu dự **ít nhất 80%** số buổi và đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn câu hỏi nên mang theo suốt khóa học\n\n- **Ta bỏ cái gì?** Chiến lược không từ chối điều gì thì chưa phải chiến lược.\n- **Đối thủ chép được không, mất bao lâu?** Công nghệ mua được thì ai cũng mua được.\n- **Con số nào sẽ khiến ta đổi ý?** Viết ra trước khi bắt đầu.\n- **Sáng thứ Hai, ai làm gì khác đi?** Không trả lời được thì bản kế hoạch chỉ là giấy.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i00_data",
      "moduleId": "sde_m00",
      "itemType": "DOCUMENT",
      "title": "Dữ liệu 18 quán",
      "summary": "Tệp dữ liệu mô phỏng của Cà phê Sương Mai, ý nghĩa từng cột và cách nhập vào Power BI hoặc bảng tính.",
      "externalUrl": "",
      "contentText": "Đây là **dữ liệu mô phỏng** của 18 quán Cà phê Sương Mai, chuỗi hư cấu đi suốt khóa học. Không có người thật nào trong đó, nên bạn được dùng, sửa và chia sẻ thoải mái. Bài 7.1 và 7.3 dùng đúng bộ dữ liệu này.\n\n## 1. Dữ liệu\n\n```csv\nshop,area,revenue_m,orders,phone_share,wait_min,waste_pct\nS01,Office,257,5711,17,8.5,7.9\nS02,Campus,253,5622,25,7.4,6.6\nS03,Residential,226,5022,4,10.3,9.0\nS04,Office,290,6444,25,7.0,8.2\nS05,Campus,242,5378,26,7.3,7.7\nS06,Residential,198,4400,9,9.2,9.4\nS07,Office,293,6511,20,7.8,6.5\nS08,Campus,271,6022,16,8.7,8.0\nS09,Residential,220,4889,10,9.7,8.9\nS10,Office,272,6044,15,8.0,7.3\nS11,Campus,244,5422,24,6.6,6.8\nS12,Residential,222,4933,8,9.4,9.0\nS13,Office,275,6111,22,7.1,7.4\nS14,Campus,257,5711,28,6.7,7.5\nS15,Residential,210,4667,3,11.3,9.5\nS16,Office,309,6867,22,7.7,7.6\nS17,Campus,246,5467,28,5.6,7.6\nS18,Residential,215,4778,5,10.9,9.0\n```\n\n## 2. Ý nghĩa từng cột\n\n| Cột | Ý nghĩa |\n| :--- | :--- |\n| `shop` | Mã quán, từ S01 đến S18 |\n| `area` | Khu vực: Office là văn phòng, Campus là gần trường, Residential là khu dân cư |\n| `revenue_m` | Doanh thu một tháng, triệu đồng |\n| `orders` | Số đơn trong tháng |\n| `phone_share` | Phần trăm đơn đặt trước qua điện thoại |\n| `wait_min` | Thời gian chờ trung bình, phút |\n| `waste_pct` | Phần trăm nguyên liệu bị bỏ |\n\n## 3. Đưa dữ liệu vào công cụ\n\n1. Chép toàn bộ khối dữ liệu, dán vào một trình soạn văn bản và lưu tên `shops.csv`.\n2. **Power BI Desktop:** chọn lấy dữ liệu, chọn tệp văn bản hoặc CSV, rồi tải vào. Kiểm tra tên bảng là `shops`.\n3. **Bảng tính:** mở tệp mới, nhập tệp CSV và chọn dấu phẩy làm dấu tách cột.\n4. **Máy dùng định dạng Việt Nam:** nếu số 8,5 bị đọc thành ngày hoặc chữ, hãy chọn kiểu số tiếng Anh khi nhập, vì tệp dùng dấu chấm cho phần thập phân.\n\n## 4. Bốn con số để kiểm tra\n\nNếu nhập đúng, bạn sẽ có: 18 dòng dữ liệu, tổng doanh thu 4.500 triệu đồng, tổng 99.999 đơn, và thời gian chờ trung bình của các quán là 8,3 phút.\n\n> [!WARNING] Mười tám dòng là rất ít\n> Bộ dữ liệu này đủ để tập đặt câu hỏi và vẽ bảng điều khiển, không đủ để huấn luyện mô hình dự đoán. Và vì là dữ liệu mô phỏng, nó không chứng minh điều gì về các quán cà phê thật.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i00_tools",
      "moduleId": "sde_m00",
      "itemType": "DOCUMENT",
      "title": "Bộ bảng mẫu cho ba bài tập",
      "summary": "Phiếu chiến lược, EFE và IFE, phiếu thử nghiệm, bảng tính mô hình kinh doanh, bảng thực thi.",
      "externalUrl": "",
      "contentText": "Chép các bảng dưới đây vào bài làm và thay phần in nghiêng bằng thông tin của doanh nghiệp bạn chọn.\n\n## 1. Phiếu một trang về chiến lược (Bài 1.1)\n\n| Câu hỏi | Trả lời của nhóm |\n| :--- | :--- |\n| Chơi ở đâu? | *khách nào, khu vực nào, kênh nào* |\n| Thắng bằng cách nào? | *điều khách chọn ta thay vì đối thủ* |\n| Từ chối điều gì? | *ít nhất hai việc* |\n\n## 2. Bảng yếu tố EFE và IFE (Bài 2.3)\n\n| Yếu tố | Trọng số | Điểm 1 đến 4 | Tích | Bằng chứng, nguồn |\n| :--- | :---: | :---: | :---: | :--- |\n| *yếu tố thứ nhất* | 0,00 | 0 | 0,00 | *liên kết* |\n| **Tổng** | 1,00 | | *tổng điểm* | |\n\n## 3. Phiếu thử nghiệm (Bài 3.3)\n\n| Mục | Nội dung |\n| :--- | :--- |\n| Giả định rủi ro nhất | *chúng tôi tin rằng…* |\n| Phép thử rẻ nhất | *làm gì, với ai, bao nhiêu ngày* |\n| Ngưỡng viết trước | *tiếp tục nếu…, đổi hướng nếu…* |\n| Chi phí tối đa | *số tiền* |\n\n## 4. Bảng tính mô hình kinh doanh (Bài 5.2 và 5.4)\n\n| Dòng | Cách tính | Thận trọng | Trường hợp xấu |\n| :--- | :--- | :---: | :---: |\n| Đóng góp mỗi khách mỗi tháng | giá trừ chi phí biến đổi | | |\n| LTV | đóng góp chia tỷ lệ rời bỏ | | |\n| CAC | chi phí kiếm khách chia số khách mới | | |\n| Phần thật sự tăng thêm | so với khi không có gói này | | |\n\n## 5. Bảng thực thi (Bài 8.2 đến 8.4)\n\n| Góc nhìn | Mục tiêu | Chỉ số kết quả | Chỉ số dẫn dắt | Ngưỡng đỏ | Người chịu trách nhiệm |\n| :--- | :--- | :--- | :--- | :---: | :--- |\n| **Tài chính** | | | | | |\n| **Khách hàng** | | | | | |\n| **Quy trình nội bộ** | | | | | |\n| **Học hỏi và phát triển** | | | | | |\n\n## 6. Bảng phân công và khai báo AI\n\n| Thành viên | Việc đã làm | AI đã giúp gì | Đã kiểm tra thế nào |\n| :--- | :--- | :--- | :--- |\n| *tên* | | | |",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i01_choice",
      "moduleId": "sde_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Chiến lược là chọn, và chấp nhận bỏ",
      "summary": "Chiến lược khác mục tiêu và khẩu hiệu ra sao, ba cấp chiến lược, tầm nhìn, sứ mệnh và quy trình quản trị chiến lược.",
      "externalUrl": "https://www.youtube.com/watch?v=5J_o2mg01wg",
      "contentText": "> Câu hỏi của bài: **\"Năm nay tăng doanh thu 20%\" có phải là một chiến lược không?**\n\nHọc xong bài này, bạn phân biệt chiến lược với mục tiêu, và viết được chiến lược của một doanh nghiệp trong ba câu *(CLO1)*.\n\n## 1. Mục tiêu nói muốn tới đâu, chiến lược nói đi đường nào\n\n\"Tăng doanh thu 20%\" là một **mục tiêu**. \"Trở thành chuỗi cà phê được yêu thích nhất\" là một **mong ước**. Cả hai đều chưa cho nhân viên biết sáng mai phải làm gì khác hôm nay.\n\n**Chiến lược** là một bộ lựa chọn ăn khớp với nhau, trả lời ba câu: phục vụ **ai**, thắng bằng **cách nào**, và **không làm** điều gì. Câu thứ ba thường bị quên, nhưng chính nó làm chiến lược có giá trị: nếu không bỏ gì cả, bạn chưa chọn gì cả.\n\n> [!EXAMPLE] Ví dụ 1: Cà phê Sương Mai viết chiến lược trong ba câu\n> **Bối cảnh:** Sương Mai là chuỗi hư cấu có 18 quán ở TP.HCM, tự rang cà phê. Mỗi quán bán khoảng 250 triệu đồng một tháng, cả chuỗi khoảng 54 tỷ đồng một năm.\n> **Phục vụ ai:** nhân viên văn phòng và sinh viên uống cà phê gần như mỗi ngày, trong bán kính đi bộ 10 phút.\n> **Thắng bằng cách nào:** cà phê tự rang ngon hơn, lấy nhanh nhờ đặt trước, và nhớ thói quen từng khách.\n> **Không làm gì:** không đua giá rẻ, không mở quán lớn ở mặt tiền đắt đỏ, không bán đồ ăn nóng.\n\nBạn sẽ gặp lại Sương Mai trong suốt khóa học. Mọi con số về chuỗi này là giả định để luyện tập và được giữ nhất quán giữa các bài.\n\n## 2. Ba cấp chiến lược\n\n| Cấp | Câu hỏi | Ở Sương Mai |\n| :--- | :--- | :--- |\n| **Công ty** | Nên có mặt trong những ngành nào? | Chỉ làm chuỗi quán, hay bán cả cà phê rang cho siêu thị? |\n| **Kinh doanh** | Trong ngành này, thắng đối thủ bằng gì? | Khác biệt bằng chất lượng và sự tiện lợi |\n| **Chức năng** | Mỗi bộ phận phải làm gì để đỡ hai cấp trên? | Marketing giữ khách quen, vận hành rút ngắn thời gian chờ |\n\nBa cấp phải kéo về cùng một hướng. Nếu cấp kinh doanh chọn \"chất lượng\" mà bộ phận mua hàng được thưởng vì mua hạt rẻ nhất, chiến lược đã hỏng ngay ở khâu thưởng.\n\n## 3. Tầm nhìn, sứ mệnh và quy trình năm bước\n\n- **Sứ mệnh** nói doanh nghiệp tồn tại để làm gì cho ai, hôm nay.\n- **Tầm nhìn** nói doanh nghiệp muốn trở thành gì trong 5 đến 10 năm.\n- **Giá trị cốt lõi** nói điều gì không đánh đổi, kể cả khi mất tiền.\n\nQuản trị chiến lược thường được dạy theo năm bước: **(1)** xác định sứ mệnh, tầm nhìn; **(2)** phân tích bên ngoài và bên trong; **(3)** chọn chiến lược; **(4)** thực thi; **(5)** đo lường và điều chỉnh. Trong môi trường số, mũi tên từ bước 5 quay về bước 2 chạy hằng tuần chứ không đợi hết năm. Cả khóa học này đi theo đúng vòng lặp đó.\n\n> [!TIP] Góc nhìn Việt Nam: Lớn hơn chưa chắc khỏe hơn\n> Theo số liệu Q&Me được báo chí dẫn lại tháng 5/2026, The Coffee House giảm từ 141 quán năm 2024 còn 82 quán năm 2026, trong khi Highlands đi từ 770 quán năm 2024 lên 855 quán năm 2025, còn Katinat dự kiến tăng từ 69 lên 120 quán. Cùng một ngành, cùng một thời điểm, kết quả trái ngược nhau. \"Mở thêm quán\" không phải là chiến lược; câu hỏi là mở ở đâu, cho ai, và lấy gì nuôi quán.\n\n> [!WARNING] Lỗi hay gặp: Gọi danh sách việc cần làm là chiến lược\n> \"Làm app, chạy quảng cáo, đào tạo nhân viên, mở chi nhánh\" là danh sách việc. Hãy thử câu hỏi: đối thủ có thể chép y nguyên danh sách này không? Nếu có, và nó không nói bạn bỏ gì, thì đó chưa phải chiến lược.\n\n> Nguồn: [Báo Pháp luật, chuyên trang Doanh nhân, 20/5/2026](https://doanhnhan.baophapluat.vn/cuc-dien-thi-truong-ca-phe-chuoi-highlands-thu-gan-300-ty-dong-ebitda-the-coffee-house-lien-tuc-thu-hep-quy-mo.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i01_capability",
      "moduleId": "sde_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Nguồn lực nào cho lợi thế lâu dài?",
      "summary": "Lợi thế cạnh tranh, bốn câu hỏi VRIO và năng lực động khi thị trường đổi nhanh.",
      "externalUrl": "https://www.youtube.com/watch?v=Q3WdjcwFvsY",
      "contentText": "> Câu hỏi của bài: **một ứng dụng đặt hàng đẹp có phải là lợi thế cạnh tranh không?**\n\nHọc xong bài này, bạn dùng VRIO để xếp hạng nguồn lực và giải thích năng lực động bằng ví dụ *(CLO1, CLO3)*.\n\n## 1. Lợi thế cạnh tranh là gì?\n\nDoanh nghiệp có **lợi thế cạnh tranh** khi tạo ra khoảng cách giữa giá trị khách nhận được và chi phí lớn hơn đối thủ. Có hai đường: khách sẵn sàng trả nhiều hơn, hoặc chi phí của bạn thấp hơn. Lợi thế **bền vững** khi đối thủ muốn chép mà chép không nổi trong thời gian dài.\n\n## 2. Bốn câu hỏi VRIO\n\nVới mỗi nguồn lực, hỏi lần lượt. Trả lời \"không\" ở câu nào thì dừng ở câu đó.\n\n| Câu hỏi | Nếu không |\n| :--- | :--- |\n| **V**, có giá trị: có giúp nắm cơ hội hoặc giảm đe dọa không? | Bất lợi cạnh tranh |\n| **R**, hiếm: có ít đối thủ sở hữu không? | Ngang bằng đối thủ |\n| **I**, khó bắt chước: chép có tốn kém hoặc mất nhiều năm không? | Lợi thế tạm thời |\n| **O**, tổ chức: công ty có được sắp xếp để khai thác nó không? | Lợi thế bị bỏ phí |\n\n> [!EXAMPLE] Ví dụ 2: Chấm bốn nguồn lực của Sương Mai\n> **Ứng dụng đặt hàng:** có giá trị, nhưng công ty phần mềm nào cũng bán được cho chuỗi khác. Dừng ở R: ngang bằng.\n> **Vị trí gần trường và văn phòng:** có giá trị, hơi hiếm, nhưng đối thủ trả giá thuê cao hơn là lấy được. Dừng ở I: tạm thời.\n> **Xưởng rang và quan hệ 9 năm với nông hộ:** có giá trị, hiếm, mất nhiều năm mới xây được, và đang được dùng tốt. Qua cả bốn câu.\n> **Lịch sử mua hàng của khách quen:** có giá trị, hiếm, khó chép. Nhưng dữ liệu nằm rải rác ở máy tính tiền từng quán, không ai dùng. Dừng ở O: đang bỏ phí.\n\nKết quả này rất đáng chú ý: thứ Sương Mai định bỏ tiền mua (ứng dụng) không tạo lợi thế, còn thứ đang có sẵn (dữ liệu khách quen) thì bị bỏ phí. Công nghệ thường không phải là lợi thế; **cách công nghệ khai thác một nguồn lực khó chép** mới là lợi thế.\n\n## 3. Năng lực động: khi lợi thế hết hạn\n\nTrong thị trường đổi nhanh, một nguồn lực tốt hôm nay có thể vô dụng sau hai năm. **Năng lực động** là khả năng kết hợp, xây dựng và sắp xếp lại nguồn lực để theo kịp thay đổi. Teece chia thành ba việc:\n\n- **Cảm nhận (sensing):** thấy tín hiệu sớm, ví dụ khách hỏi \"đặt trước được không\" ngày càng nhiều.\n- **Nắm bắt (seizing):** dám đầu tư và thử, khi bằng chứng còn chưa đủ.\n- **Chuyển hóa (transforming):** đổi quy trình, vai trò, cả thói quen thưởng phạt để cách mới sống được.\n\nKhái niệm này cũng bị phê bình: mơ hồ, khó đo, dễ lý luận vòng tròn kiểu \"công ty thành công vì có năng lực động, biết có năng lực động vì công ty thành công\". Vì vậy khi dùng nó, hãy chỉ ra **hành động quan sát được**: đã thử bao nhiêu ý tưởng, mất bao lâu để dừng một dự án kém.\n\n> [!TIP] Góc nhìn Việt Nam: Khách hàng đang đổi thói quen ngay trước mắt\n> Báo cáo Digital 2027 của DataReportal ghi nhận Việt Nam có 89,1 triệu người dùng internet, bằng 87,1% dân số. Phần lớn khách của một quán cà phê đã có điện thoại thông minh và tài khoản mạng xã hội. Với chuỗi quán, câu hỏi không còn là \"khách có dùng công nghệ không\" mà là \"ta cảm nhận sự thay đổi của họ nhanh đến đâu\".\n\n> [!WARNING] Lỗi hay gặp: Tự chấm mình \"hiếm và khó bắt chước\"\n> Gần như công ty nào cũng tin đội ngũ của mình \"tận tâm, giàu kinh nghiệm\" là hiếm. Trước khi viết chữ \"có\" vào ô R và I, hãy nêu tên hai đối thủ và chỉ ra họ thiếu nguồn lực đó bằng chứng cứ nào.\n\n> Nguồn: [TheoryHub, Đại học Newcastle: thuyết năng lực động](https://open.ncl.ac.uk/theory-library/dynamic-capabilities-theory.pdf)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i01_digital",
      "moduleId": "sde_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Chuyển đổi số làm chiến lược đổi ra sao?",
      "summary": "Số hóa khác chuyển đổi số, năm điều thay đổi trong cách làm chiến lược, và cơ cấu tổ chức phải đổi theo.",
      "externalUrl": "https://www.youtube.com/watch?v=BPz4cX0j7us",
      "contentText": "> Câu hỏi của bài: **một công ty có chiến lược kinh doanh và một \"chiến lược số\" riêng. Có gì không ổn?**\n\nHọc xong bài này, bạn giải thích tác động của chuyển đổi số lên mục tiêu, cách ra quyết định và cơ cấu tổ chức *(CLO1, CLO2)*.\n\n## 1. Ba bậc hay bị gọi chung một tên\n\n- **Số hóa dữ liệu:** chuyển giấy thành tệp. Sổ công thức pha chế thành bảng tính.\n- **Số hóa quy trình:** việc cũ, làm bằng công cụ mới. Khách đặt trước qua điện thoại thay vì xếp hàng.\n- **Chuyển đổi số:** đổi cách tạo ra và thu về giá trị. Khách mua gói cà phê tháng, và dữ liệu quyết định hôm nay rang bao nhiêu.\n\nBậc ba cần nền của bậc một và hai. Nhưng dừng ở bậc hai thì chưa đổi chiến lược, chỉ làm việc cũ nhanh hơn.\n\n## 2. Năm điều đổi trong cách làm chiến lược\n\n| Khía cạnh | Trước đây | Trong môi trường số |\n| :--- | :--- | :--- |\n| Đối thủ | Quán bên kia đường | Cả ứng dụng giao hàng đang nắm khách của bạn |\n| Khách hàng | Người mua | Người mua, người đánh giá và người tạo dữ liệu |\n| Thời gian | Kế hoạch 3 đến 5 năm, sửa mỗi năm | Hướng đi dài hạn, thử nghiệm theo tuần và quý |\n| Bằng chứng | Kinh nghiệm, khảo sát | Thử với khách thật và đo |\n| Quy mô | Lớn mới có lợi | Nhỏ vẫn thuê được công nghệ mạnh theo tháng |\n\nĐiều **không** đổi: vẫn phải chọn khách hàng, vẫn phải có lợi nhuận, và vẫn phải bỏ bớt. Vì vậy không nên có một \"chiến lược số\" tách khỏi chiến lược kinh doanh. Chỉ có **một chiến lược kinh doanh, được viết cho một thế giới đã số hóa**.\n\n## 3. Cơ cấu tổ chức phải đi theo chiến lược\n\nChiến lược mới chạy trên sơ đồ tổ chức cũ thường kẹt ở chỗ giao nhau giữa các phòng. Đặt hàng trước cần marketing, vận hành quán, công nghệ và kế toán cùng sửa một việc. Nếu mỗi phòng có hàng đợi riêng, một thay đổi nhỏ mất hai tháng.\n\n> [!EXAMPLE] Ví dụ 3: Sương Mai đổi cách tổ chức, không tăng người\n> **Trước:** ý tưởng \"đặt trước\" đi qua 4 phòng, mỗi phòng duyệt một lần trong tuần. Chờ duyệt mất 4 tuần, làm thật 3 ngày.\n> **Sau:** một nhóm 5 người lấy từ 4 phòng, ngồi cùng nhau hai buổi mỗi tuần, được tự quyết các khoản dưới 20 triệu đồng.\n> **Kết quả:** đi từ ý tưởng đến khách dùng thử trong 8 ngày. Không ai mới được tuyển; thứ thay đổi là quyền quyết định.\n\n> [!TIP] Góc nhìn Việt Nam: Kinh tế số đang lớn lên trong GDP\n> Cục Thống kê ước tính giá trị tăng thêm của kinh tế số đi từ 12,87% GDP năm 2021 lên 14,02% năm 2025; Nghị quyết 57 đặt mục tiêu tối thiểu 30% vào năm 2030. Khoảng cách đó chỉ lấp được khi các ngành truyền thống như ăn uống, bán lẻ, sản xuất đổi cách làm, chứ không chỉ nhờ các công ty công nghệ.\n\n> [!WARNING] Lỗi hay gặp: Mua công nghệ trước, tìm chiến lược sau\n> Dấu hiệu là câu \"mình phải có AI vì đối thủ có rồi\". Hãy đổi thứ tự: vấn đề nào của khách đang làm ta mất tiền, thay đổi nào giải được, rồi mới đến công cụ nào rẻ nhất để thử.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Chọn một thương hiệu bạn hay mua. Viết chiến lược của họ trong ba câu: phục vụ ai, thắng bằng cách nào, không làm gì.\n2. Dùng VRIO chấm: máy pha cà phê tự động đời mới; công thức nước sốt gia truyền chỉ hai người biết.\n3. Một phòng khám chuyển hồ sơ giấy sang tệp PDF. Đây là bậc nào trong ba bậc? Bậc ba sẽ trông ra sao?\n\n*Đáp án: 2) Máy pha: dừng ở R, ai có tiền cũng mua được. Công thức: có giá trị, hiếm, khó chép, nhưng xem lại O, vì chỉ hai người biết là rủi ro. 3) Bậc một. Bậc ba có thể là theo dõi bệnh nhân mạn tính từ xa và thu phí theo gói chăm sóc.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n\n- [Anderson, Buengel, Simpson (2025), Strategic Management and Case Analysis, sách mở của Virginia Tech, CC BY-NC-SA](https://doi.org/10.21061/strategicmanagementandcaseanalysis)\n- [Cục Thống kê: tỷ trọng kinh tế số trong GDP 2021 đến 2025](https://www.nso.gov.vn/tin-tuc-thong-ke/2026/01/thong-cao-bao-chi-ty-trong-gia-tri-tang-them-cua-kinh-te-so-trong-gdp-grdp-giai-doan-2021-2025/)\n\n> Nguồn: [Cục Thống kê, 1/2026](https://www.nso.gov.vn/tin-tuc-thong-ke/2026/01/thong-cao-bao-chi-ty-trong-gia-tri-tang-them-cua-kinh-te-so-trong-gdp-grdp-giai-doan-2021-2025/)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i01_fc",
      "moduleId": "sde_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Nền tảng quản trị chiến lược (8 thẻ)",
      "summary": "Tám khái niệm mở đầu.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "sde_fc01_1",
            "front": "Chiến lược",
            "back": "Bộ lựa chọn ăn khớp: phục vụ ai, thắng bằng cách nào, không làm gì."
          },
          {
            "id": "sde_fc01_2",
            "front": "Chiến lược cấp công ty",
            "back": "Trả lời câu hỏi nên có mặt trong những ngành nào."
          },
          {
            "id": "sde_fc01_3",
            "front": "Chiến lược cấp kinh doanh",
            "back": "Trả lời câu hỏi thắng đối thủ trong một ngành bằng gì."
          },
          {
            "id": "sde_fc01_4",
            "front": "Tầm nhìn khác sứ mệnh",
            "back": "Sứ mệnh nói hôm nay tồn tại để làm gì; tầm nhìn nói sẽ trở thành gì."
          },
          {
            "id": "sde_fc01_5",
            "front": "VRIO",
            "back": "Có giá trị, hiếm, khó bắt chước, được tổ chức để khai thác."
          },
          {
            "id": "sde_fc01_6",
            "front": "Lợi thế tạm thời",
            "back": "Có giá trị và hiếm, nhưng đối thủ chép được."
          },
          {
            "id": "sde_fc01_7",
            "front": "Năng lực động",
            "back": "Cảm nhận, nắm bắt và chuyển hóa nguồn lực khi môi trường đổi."
          },
          {
            "id": "sde_fc01_8",
            "front": "Chuyển đổi số",
            "back": "Đổi cách tạo ra và thu về giá trị, không chỉ làm việc cũ nhanh hơn."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i01_quiz",
      "moduleId": "sde_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Tổng quan (8 câu • 12 phút)",
      "summary": "Tám câu, có ba câu tình huống.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "sde_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Ba câu hỏi mà một chiến lược phải trả lời là gì?",
            "options": [
              {
                "id": "a",
                "text": "Doanh thu, chi phí, lợi nhuận bao nhiêu"
              },
              {
                "id": "b",
                "text": "Ai làm, khi nào xong, tốn bao nhiêu"
              },
              {
                "id": "c",
                "text": "Phục vụ ai, thắng bằng cách nào, không làm gì"
              },
              {
                "id": "d",
                "text": "Dùng phần mềm nào, máy nào, mạng nào"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Doanh thu là mục tiêu, còn người làm và hạn chót thuộc kế hoạch hành động.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "sde_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Câu hỏi nên có mặt trong những ngành nào thuộc cấp chiến lược nào?",
            "options": [
              {
                "id": "a",
                "text": "Cấp công ty"
              },
              {
                "id": "b",
                "text": "Cấp kinh doanh"
              },
              {
                "id": "c",
                "text": "Cấp chức năng"
              },
              {
                "id": "d",
                "text": "Cấp cửa hàng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cấp kinh doanh lo việc thắng trong một ngành đã chọn; cấp chức năng lo từng bộ phận.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "sde_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Ba việc của năng lực động theo Teece là gì?",
            "options": [
              {
                "id": "a",
                "text": "Mua, bán, cho thuê"
              },
              {
                "id": "b",
                "text": "Cảm nhận, nắm bắt, chuyển hóa"
              },
              {
                "id": "c",
                "text": "Tuyển, đào tạo, sa thải"
              },
              {
                "id": "d",
                "text": "Lập kế hoạch, kiểm toán, báo cáo"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đó là thấy tín hiệu, dám đầu tư thử và sắp xếp lại nguồn lực.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "sde_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Một nguồn lực có giá trị và hiếm, nhưng đối thủ chép được trong sáu tháng. Theo VRIO, đó là gì?",
            "options": [
              {
                "id": "a",
                "text": "Lợi thế bền vững"
              },
              {
                "id": "b",
                "text": "Ngang bằng đối thủ"
              },
              {
                "id": "c",
                "text": "Bất lợi cạnh tranh"
              },
              {
                "id": "d",
                "text": "Lợi thế tạm thời"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Qua được V và R nhưng dừng ở I, nên lợi thế chỉ kéo dài đến khi bị chép.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "sde_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao không nên tách riêng một chiến lược số khỏi chiến lược kinh doanh?",
            "options": [
              {
                "id": "a",
                "text": "Vì phòng công nghệ không biết viết"
              },
              {
                "id": "b",
                "text": "Vì luật cấm có hai văn bản"
              },
              {
                "id": "c",
                "text": "Vì chuyển đổi số chỉ dành cho công ty lớn"
              },
              {
                "id": "d",
                "text": "Vì công nghệ chỉ có ích khi phục vụ lựa chọn về khách hàng và cách thắng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hai chiến lược riêng dễ kéo tiền và người về hai hướng khác nhau.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "sde_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Một siêu thị cho khách đặt hàng qua ứng dụng, nhưng kho, giá và cách kiếm tiền giữ nguyên. Đây là bậc nào?",
            "options": [
              {
                "id": "a",
                "text": "Chuyển đổi số"
              },
              {
                "id": "b",
                "text": "Số hóa dữ liệu"
              },
              {
                "id": "c",
                "text": "Số hóa quy trình"
              },
              {
                "id": "d",
                "text": "Đổi mới mô hình kinh doanh"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Việc cũ được làm bằng công cụ mới; cách tạo và thu giá trị chưa đổi.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "sde_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Chuỗi trà sữa muốn có lợi thế lâu dài. Theo VRIO, khoản đầu tư nào đáng ưu tiên nhất?",
            "options": [
              {
                "id": "a",
                "text": "Vùng trà riêng trồng cùng nông hộ và đội ngũ biết khai thác nó"
              },
              {
                "id": "b",
                "text": "Mua phần mềm bán hàng bán sẵn trên thị trường"
              },
              {
                "id": "c",
                "text": "Giảm giá 30% trong một tháng"
              },
              {
                "id": "d",
                "text": "Thuê bảng quảng cáo ở ngã tư đông người"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phần mềm, giảm giá và bảng quảng cáo đều mua được bằng tiền nên đối thủ chép nhanh.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "sde_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Giám đốc nói chiến lược năm tới là làm app, chạy quảng cáo, mở mười chi nhánh. Phản biện nào đúng trọng tâm nhất?",
            "options": [
              {
                "id": "a",
                "text": "Mười chi nhánh là số chẵn nên khó chia việc"
              },
              {
                "id": "b",
                "text": "Đây là danh sách việc; ta phục vụ ai, khác đối thủ ở đâu và bỏ điều gì?"
              },
              {
                "id": "c",
                "text": "Nên đổi thứ tự ba việc cho dễ nhớ"
              },
              {
                "id": "d",
                "text": "Nên viết bằng tiếng Anh cho chuyên nghiệp"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Danh sách việc có thể tốt, nhưng chỉ có nghĩa khi xuất phát từ một lựa chọn rõ ràng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i02_pestel",
      "moduleId": "sde_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: PESTEL, đọc gió trước khi giương buồm",
      "summary": "Sáu yếu tố vĩ mô trong thời đại số và cách biến một danh sách dài thành ba tín hiệu đáng hành động.",
      "externalUrl": "https://www.youtube.com/watch?v=FpPGJU-B7Dw",
      "contentText": "> Câu hỏi của bài: **trong hàng trăm tin tức mỗi ngày, tin nào đáng để đổi chiến lược?**\n\nHọc xong bài này, bạn lập được một bảng PESTEL có tác động, thời điểm và hành động *(CLO1, CLO2)*.\n\n## 1. Sáu nhóm yếu tố, nhìn bằng con mắt số\n\n**PESTEL** nhắc ta nhìn sáu hướng: chính trị, kinh tế, xã hội, công nghệ, môi trường, pháp luật. Đây là những thứ doanh nghiệp không điều khiển được nhưng phải thích ứng. Lỗi thường gặp là liệt kê cho đủ sáu ô rồi thôi. Bảng dưới đây thêm hai cột bắt ta phải nghĩ: **tác động** và **việc cần làm**.\n\n| Yếu tố | Tín hiệu với Sương Mai | Tác động | Việc cần làm |\n| :--- | :--- | :--- | :--- |\n| P | Nhà nước thúc đẩy kinh tế số, mục tiêu ít nhất 30% GDP năm 2030 | Cơ hội, dài hạn | Theo dõi chương trình hỗ trợ doanh nghiệp nhỏ |\n| E | Giá thực phẩm tăng nhanh hơn CPI | Đe dọa, ngay bây giờ | Giảm hao hụt, chốt giá với nông hộ |\n| S | Khách quen đặt món qua điện thoại | Cơ hội, ngay bây giờ | Thử đặt trước ở 2 quán |\n| T | Công cụ đám mây và AI thuê theo tháng | Cơ hội, 1 đến 2 năm | Gom dữ liệu trước, AI sau |\n| E | Khách để ý ly nhựa | Trung bình | Ưu đãi khi mang ly riêng |\n| L | Luật Bảo vệ dữ liệu cá nhân có hiệu lực từ 1/1/2026 | Bắt buộc | Xin đồng ý rõ ràng khi thu số điện thoại |\n\n## 2. Từ danh sách đến ba tín hiệu\n\nHãy chấm mỗi tín hiệu hai điểm từ 1 đến 5: **mạnh đến đâu** nếu xảy ra, và **chắc đến đâu**. Nhân hai điểm. Chỉ giữ ba tín hiệu cao nhất để bàn chiến lược; phần còn lại đưa vào danh sách theo dõi mỗi quý.\n\n> [!EXAMPLE] Ví dụ 1: Sương Mai lọc sáu tín hiệu còn ba\n> **Khách quen đặt bằng điện thoại:** mạnh 5, chắc 5, tích 25.\n> **Giá thực phẩm tăng:** mạnh 4, chắc 5, tích 20.\n> **Luật dữ liệu cá nhân:** mạnh 4, chắc 5, tích 20.\n> **AI giá rẻ:** mạnh 4, chắc 3, tích 12. Chuyển sang danh sách theo dõi, không phải vì AI vô ích mà vì chưa có dữ liệu để dùng.\n\n> [!TIP] Góc nhìn Việt Nam: Doanh thu cả ngành tăng, nhiều quán vẫn khó\n> Báo cáo của iPOS.vn và Nestlé cho thấy doanh thu ngành ăn uống nửa đầu năm 2026 ước khoảng 432.700 tỷ đồng, tăng 6,55%. Nhưng khoảng 43% quán được hỏi có doanh thu giảm, và nhóm thực phẩm tăng giá 6,85% trong khi CPI tăng 4,38%. Một tín hiệu vĩ mô \"thị trường tăng\" có thể đúng cho cả ngành mà sai cho quán của bạn.\n\n> [!WARNING] Lỗi hay gặp: Đưa chuyện nội bộ vào PESTEL\n> \"Nhân viên thiếu kỹ năng số\" là điểm yếu bên trong, không phải yếu tố xã hội. Phép thử: nếu công ty đóng cửa ngày mai, yếu tố đó có còn tồn tại không? Còn thì mới là bên ngoài.\n\n> Nguồn: [Báo Đầu tư, 10/9/2026](https://baodautu.vn/doanh-thu-fb-dat-432700-ty-dong-chu-quan-van-chua-het-kho-d697230.html)",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i02_forces",
      "moduleId": "sde_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Năm lực lượng cạnh tranh khi có nền tảng số",
      "summary": "Mô hình của Porter, vai trò của nền tảng trung gian và sản phẩm bổ sung, cách chấm từng lực.",
      "externalUrl": "https://www.youtube.com/watch?v=uHvm6mxrxEM",
      "contentText": "> Câu hỏi của bài: **quán đông khách mà vẫn không lãi. Tiền chạy đi đâu?**\n\nHọc xong bài này, bạn chấm năm lực lượng và chỉ ra ai đang lấy phần lớn lợi nhuận của ngành *(CLO1, CLO2, CLO3)*.\n\n## 1. Năm lực lượng cùng giành một miếng bánh\n\nMichael Porter cho rằng lợi nhuận của một ngành không chỉ do đối thủ quyết định. Năm bên cùng kéo: **đối thủ hiện tại**, **người mới**, **sản phẩm thay thế**, **nhà cung cấp** và **khách hàng**. Lực nào mạnh thì bên đó lấy được phần lợi nhuận lớn hơn.\n\nTrong môi trường số cần nhìn thêm hai điều:\n\n- **Nền tảng trung gian.** Ứng dụng giao hàng vừa mang khách tới, vừa nắm dữ liệu khách, vừa thu hoa hồng. Nó là một \"nhà cung cấp khách hàng\" rất mạnh.\n- **Sản phẩm bổ sung.** Thứ làm sản phẩm của bạn đáng giá hơn, như ví điện tử, bản đồ, bàn làm việc chung. Bên bổ sung mạnh lên thì bạn được lợi, nhưng cũng dễ phụ thuộc.\n\n> [!EXAMPLE] Ví dụ 2: Chấm lực cho ngành cà phê chuỗi, 1 là yếu, 5 là mạnh\n> **Đối thủ hiện tại: 5.** Nhiều chuỗi mở nhanh, sản phẩm giống nhau.\n> **Người mới: 4.** Mở một quán nhỏ hay một xe đẩy không cần nhiều vốn; dựng thành chuỗi thì khó hơn nhiều.\n> **Thay thế: 4.** Trà sữa, nước tăng lực, cà phê gói pha tại văn phòng.\n> **Khách hàng: 4.** Đổi quán không mất gì.\n> **Nhà cung cấp: 2** với hạt cà phê vì có nhiều nông hộ, nhưng **4** với ứng dụng giao hàng và chủ mặt bằng.\n\n## 2. Theo dấu một đơn hàng 50.000 đồng\n\nGiả sử ứng dụng thu hoa hồng 25% và nguyên liệu bằng 32% giá bán. Bán tại quầy, sau nguyên liệu còn 34.000 đồng để trả lương, thuê nhà và lãi. Bán qua ứng dụng chỉ còn 21.500 đồng. Cùng một ly cà phê, phần còn lại giảm 36,8%.\n\nĐiều đó không có nghĩa là phải rời ứng dụng. Nếu đơn trên ứng dụng là khách **mới**, 21.500 đồng vẫn hơn không có gì. Nếu đó là khách **quen** chuyển từ quầy sang, quán đang trả tiền để mất khách của chính mình. Câu hỏi chiến lược là: làm sao để khách tới lần đầu qua ứng dụng, rồi quay lại qua kênh của mình?\n\n> [!TIP] Góc nhìn Việt Nam: Cạnh tranh ở phân khúc giá thấp rất gắt\n> Theo Momentum Works được báo chí dẫn lại tháng 3/2026, Milano có khoảng 2.500 quán theo mô hình nhượng quyền chi phí thấp; thị trường chuỗi cà phê và trà Việt Nam vượt 1,3 tỷ đô la Mỹ năm 2025. Trong khảo sát của iPOS.vn, 88,49% chủ quán nhìn thấy đối thủ giá rẻ quanh mình. Một chuỗi 18 quán không thể thắng bằng giá.\n\n> [!WARNING] Lỗi hay gặp: Vẽ ngành quá hẹp hoặc quá rộng\n> \"Ngành ăn uống\" quá rộng nên câu trả lời nào cũng chung chung. \"Cà phê rang mộc quận 3\" lại hẹp đến mức quên cả trà sữa. Hãy hỏi khách: nếu quán này đóng cửa, bạn sẽ mua gì thay? Câu trả lời của họ vẽ ra ngành thật.\n\n> Nguồn: [Nhà đầu tư, 21/3/2026](https://nhadautu.vn/milano-coffee-vuot-highlands-ve-do-phu-ban-do-chuoi-ca-phe-viet-nam-doi-ngoi-d103650.html)",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i02_matrices",
      "moduleId": "sde_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: EFE, IFE và CPM, biến nhận định thành con số",
      "summary": "Cách lập ba ma trận đánh giá, đọc điểm số và biết điểm số không nói gì.",
      "externalUrl": "https://www.youtube.com/watch?v=KILgxmwCRWo",
      "contentText": "> Câu hỏi của bài: **hai giám đốc tranh cãi \"công ty mình mạnh hay yếu\". Làm sao để cuộc tranh cãi có ích?**\n\nHọc xong bài này, bạn lập và đọc được ma trận EFE, IFE và CPM cho một doanh nghiệp *(CLO1, CLO3)*.\n\n## 1. Cách tính chung\n\nCả ba ma trận dùng một công thức: **trọng số nhân điểm, rồi cộng lại**. Trọng số nói yếu tố đó quan trọng thế nào **với ngành** (tổng bằng 1,00). Điểm từ 1 đến 4 nói **công ty** đang ứng phó hoặc đang mạnh đến đâu. Mức 2,50 là trung bình.\n\n- **EFE** (bên ngoài): điểm 4 là ứng phó rất tốt, 1 là ứng phó kém, dù đó là cơ hội hay đe dọa.\n- **IFE** (bên trong): điểm mạnh chỉ nhận 3 hoặc 4, điểm yếu chỉ nhận 1 hoặc 2.\n- **CPM** (so với đối thủ): cùng bộ trọng số cho mọi công ty, điểm khác nhau.\n\n## 2. Ma trận EFE của Sương Mai\n\n| Yếu tố | Trọng số | Điểm | Tích |\n| :--- | :---: | :---: | :---: |\n| Cơ hội: khách quen đặt món qua điện thoại | 0,20 | 3 | 0,60 |\n| Cơ hội: thị trường ăn uống tăng | 0,10 | 2 | 0,20 |\n| Cơ hội: công cụ đám mây và AI giá rẻ | 0,15 | 2 | 0,30 |\n| Cơ hội: khách thích cà phê Việt có nguồn gốc | 0,10 | 3 | 0,30 |\n| Đe dọa: chuỗi lớn mở nhanh | 0,15 | 2 | 0,30 |\n| Đe dọa: giá nguyên liệu tăng | 0,12 | 2 | 0,24 |\n| Đe dọa: hoa hồng ứng dụng giao hàng | 0,10 | 2 | 0,20 |\n| Đe dọa: quy định về dữ liệu và hóa đơn | 0,08 | 3 | 0,24 |\n| **Tổng** | **1,00** | | **2,38** |\n\n## 3. Ma trận IFE\n\n| Yếu tố | Trọng số | Điểm | Tích |\n| :--- | :---: | :---: | :---: |\n| Mạnh: tự rang, chất lượng cao | 0,18 | 4 | 0,72 |\n| Mạnh: vị trí gần trường và văn phòng | 0,12 | 3 | 0,36 |\n| Mạnh: khách quen trung thành | 0,12 | 3 | 0,36 |\n| Mạnh: nhân viên thân thiện | 0,08 | 3 | 0,24 |\n| Yếu: dữ liệu khách rời rạc | 0,18 | 1 | 0,18 |\n| Yếu: không có người làm công nghệ | 0,12 | 2 | 0,24 |\n| Yếu: ít tiền mặt dự trữ | 0,12 | 2 | 0,24 |\n| Yếu: chậm vào giờ cao điểm | 0,08 | 2 | 0,16 |\n| **Tổng** | **1,00** | | **2,50** |\n\nĐọc kết quả: bên trong ở mức trung bình, bên ngoài ứng phó hơi dưới trung bình. Quan trọng hơn con số tổng là **dòng có trọng số lớn mà điểm thấp**. Ở đây là \"dữ liệu khách rời rạc\": trọng số 0,18 nhưng chỉ được 1 điểm. Sửa được dòng này lên 3 thì IFE tăng 0,36 điểm.\n\n> [!EXAMPLE] Ví dụ 3: CPM, đặt Sương Mai cạnh hai kiểu đối thủ\n> **Trọng số:** chất lượng 0,25, tiện lợi khi đặt 0,25, số quán 0,20, giá 0,15, thương hiệu 0,15.\n> **Sương Mai:** điểm 4, 2, 1, 3, 2. Tổng **2,45**.\n> **Chuỗi lớn A (hư cấu):** điểm 3, 4, 4, 2, 4. Tổng **3,45**.\n> **Chuỗi giá rẻ B (hư cấu):** điểm 2, 2, 3, 4, 3. Tổng **2,65**.\n> **Ý nghĩa:** Sương Mai thua tổng điểm nhưng nhất về chất lượng. Chênh lệch dễ rút ngắn nhất là tiện lợi khi đặt, không phải số quán.\n\n> [!TIP] Góc nhìn Việt Nam: Lấy số liệu công khai ở đâu?\n> Với công ty niêm yết hoặc thuộc tập đoàn niêm yết, hãy đọc báo cáo thường niên. Với chuỗi quán, báo chí thường dẫn số cửa hàng từ Q&Me, Momentum Works hoặc iPOS.vn. Nên ghi năm và nguồn cạnh từng con số, vì số quán có thể đổi hàng tháng.\n\n> [!WARNING] Lỗi hay gặp: Tin con số đến hai chữ số thập phân\n> Trọng số và điểm là **phán đoán**, nên 2,38 và 2,45 gần như bằng nhau. Hãy cho ba người chấm độc lập rồi bàn về những dòng lệch nhau nhiều nhất. Giá trị của ma trận nằm ở cuộc bàn đó.\n\n> Nguồn: [Anderson, Buengel, Simpson (2025), sách mở về quản trị chiến lược](https://doi.org/10.21061/strategicmanagementandcaseanalysis)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i02_tows",
      "moduleId": "sde_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.4: Từ SWOT đến TOWS, từ danh sách đến hành động",
      "summary": "Vì sao SWOT hay vô dụng, và cách ghép bốn ô thành bốn nhóm chiến lược.",
      "externalUrl": "https://www.youtube.com/watch?v=x5TvvPAub8U",
      "contentText": "> Câu hỏi của bài: **nhóm bạn vừa viết xong bảng SWOT đầy bốn ô. Rồi sao nữa?**\n\nHọc xong bài này, bạn ghép yếu tố bên trong với bên ngoài để tạo ra phương án chiến lược cụ thể *(CLO2, CLO3)*.\n\n## 1. SWOT chỉ là nguyên liệu\n\n**SWOT** xếp điều đã biết vào bốn ô: mạnh, yếu, cơ hội, đe dọa. Nó hay bị chê vô dụng vì ba lý do: danh sách quá dài, câu chữ chung chung (\"nhân viên giỏi\"), và dừng lại ở danh sách. Nếu bạn đã lập EFE và IFE thì hai lỗi đầu được giải quyết, vì mọi yếu tố đều có trọng số và điểm.\n\n## 2. TOWS ghép đôi để ra chiến lược\n\n**TOWS** giải quyết lỗi thứ ba. Mỗi chiến lược phải ghi rõ nó ghép yếu tố nào với yếu tố nào.\n\n| Ô | Câu hỏi | Chiến lược của Sương Mai |\n| :--- | :--- | :--- |\n| **SO** | Dùng điểm mạnh nào để nắm cơ hội nào? | Khách quen + thói quen đặt bằng điện thoại: gói cà phê tháng, đặt trước lấy nhanh |\n| **WO** | Dùng cơ hội nào để sửa điểm yếu nào? | Công cụ đám mây giá rẻ + dữ liệu rời rạc: gom dữ liệu khách về một nơi |\n| **ST** | Dùng điểm mạnh nào để tránh đe dọa nào? | Tự rang + chuỗi lớn mở nhanh: kể nguồn gốc từng loại hạt, thứ chuỗi lớn khó làm |\n| **WT** | Bỏ hoặc giảm điều gì để bớt thiệt hại? | Ít tiền mặt + giá tăng: dừng kế hoạch mở 6 quán mới trong năm nay |\n\n> [!EXAMPLE] Ví dụ 4: Viết lại một câu TOWS yếu\n> **Câu yếu:** \"Tận dụng công nghệ để phát triển\".\n> **Câu mạnh:** \"Dùng 400 khách quen ở 2 quán gần trường để thử đặt trước qua Zalo trong 4 tuần, mục tiêu giảm thời gian chờ từ 9 xuống 5 phút\".\n> **Khác nhau ở đâu:** câu mạnh nêu dùng nguồn lực nào, với ai, trong bao lâu và đo bằng gì.\n\nMột bảng TOWS tốt có từ 1 đến 3 dòng mỗi ô. Khi hai ô mâu thuẫn nhau, như \"mở thêm quán\" ở SO và \"dừng mở quán\" ở WT, đó là tin tốt: bạn vừa tìm ra điều phải **chọn**. Bài sau sẽ chọn.\n\n> [!TIP] Góc nhìn Việt Nam: Khách tại chỗ vẫn là động lực lớn\n> Trong khảo sát nửa đầu năm 2026 của iPOS.vn, 43,02% chủ quán nói doanh thu tại chỗ tăng nhanh nhất, còn 18,52% chọn ứng dụng giao hàng. Điều này nhắc ta đừng vội xếp \"thị trường giao hàng bùng nổ\" vào ô cơ hội chỉ vì nghe nhiều.\n\n> [!WARNING] Lỗi hay gặp: Nhầm phương án với cơ hội\n> \"Mở kênh TikTok\" không phải là cơ hội, đó là việc bạn có thể làm. Cơ hội là \"khách trẻ tìm quán qua video ngắn\". Cơ hội tồn tại dù bạn có làm gì hay không.\n\n> Nguồn: [Báo Đầu tư, 10/9/2026](https://baodautu.vn/doanh-thu-fb-dat-432700-ty-dong-chu-quan-van-chua-het-kho-d697230.html)",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i02_choose",
      "moduleId": "sde_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.5: Chọn chiến lược: Porter, Ansoff, BCG và QSPM",
      "summary": "Bốn công cụ giúp chọn cách thắng, hướng tăng trưởng, nơi đặt tiền và so các phương án.",
      "externalUrl": "https://www.youtube.com/watch?v=wf34srycxuw",
      "contentText": "> Câu hỏi của bài: **mở thêm 6 quán, hay gom dữ liệu khách và bán gói cà phê tháng? Tiền chỉ đủ cho một việc.**\n\nHọc xong bài này, bạn dùng đúng công cụ cho đúng câu hỏi và lập được bảng QSPM đơn giản *(CLO1, CLO2, CLO4)*.\n\n## 1. Thắng bằng cách nào? Ba chiến lược của Porter\n\n- **Dẫn đầu về chi phí:** làm rẻ hơn mọi đối thủ. Cần quy mô và kỷ luật chi phí.\n- **Khác biệt hóa:** làm điều khách sẵn lòng trả thêm. Cần chất lượng, thương hiệu, trải nghiệm.\n- **Tập trung:** chọn một nhóm khách hẹp rồi phục vụ rẻ hơn hoặc khác biệt hơn cho riêng nhóm đó.\n\nCông ty vừa muốn rẻ nhất vừa muốn khác biệt nhất dễ **kẹt ở giữa**. Công nghệ số làm ranh giới này mờ đi, vì phần mềm có thể giảm chi phí và tăng trải nghiệm cùng lúc, nhưng nguồn lực của một chuỗi 18 quán vẫn có hạn. Sương Mai chọn **tập trung, khác biệt**: dân văn phòng và sinh viên uống mỗi ngày.\n\n## 2. Lớn lên theo hướng nào? Ansoff và BCG\n\n| Ma trận Ansoff | Sản phẩm hiện có | Sản phẩm mới |\n| :--- | :--- | :--- |\n| **Khách hiện có** | Thâm nhập sâu: khách quen ghé nhiều hơn | Phát triển sản phẩm: gói cà phê tháng |\n| **Khách mới** | Phát triển thị trường: mở quán ở tỉnh khác | Đa dạng hóa: bán máy pha cho văn phòng |\n\nĐi từ góc trên bên trái xuống góc dưới bên phải, rủi ro tăng dần. Khi doanh nghiệp có nhiều mảng, **ma trận BCG** giúp chia tiền theo tốc độ tăng của thị trường và thị phần tương đối: ngôi sao thì nuôi, bò sữa thì vắt, dấu hỏi thì thử hoặc bỏ, chó mực thì rút. BCG không hợp với công ty chỉ có một mảng như Sương Mai; dùng cho đủ công cụ là lãng phí.\n\n## 3. So hai phương án bằng QSPM\n\n**QSPM** lấy lại trọng số từ EFE và IFE, rồi chấm mỗi phương án từ 1 đến 4 theo mức hấp dẫn xét riêng yếu tố đó. Bảng đầy đủ dùng mọi yếu tố; dưới đây là sáu yếu tố làm hai phương án khác nhau rõ nhất.\n\n| Yếu tố | Trọng số | A: dữ liệu và gói tháng | B: mở 6 quán |\n| :--- | :---: | :---: | :---: |\n| Đặt món qua điện thoại | 0,20 | 4 → 0,80 | 2 → 0,40 |\n| Chuỗi lớn mở nhanh | 0,15 | 3 → 0,45 | 2 → 0,30 |\n| Hoa hồng ứng dụng | 0,10 | 4 → 0,40 | 1 → 0,10 |\n| Tự rang, chất lượng cao | 0,18 | 2 → 0,36 | 3 → 0,54 |\n| Dữ liệu khách rời rạc | 0,18 | 4 → 0,72 | 1 → 0,18 |\n| Ít tiền mặt | 0,12 | 3 → 0,36 | 1 → 0,12 |\n| **Tổng** | | **3,09** | **1,64** |\n\n> [!EXAMPLE] Ví dụ 5: Đọc bảng QSPM như người phản biện\n> **Kết quả:** phương án A hơn 1,45 điểm.\n> **Phép thử thứ nhất:** tăng điểm của B ở \"tự rang\" từ 3 lên 4. B chỉ thêm 0,18, thứ hạng không đổi. Kết luận khá vững.\n> **Phép thử thứ hai:** bảng này không tính chi phí, rủi ro và thời gian. Phải làm thêm bài toán tiền và một thử nghiệm nhỏ trước khi chi lớn.\n\n> [!TIP] Góc nhìn Việt Nam: Hai con đường khác nhau trong cùng một ngành\n> Phúc Long đi từ 156 quán năm 2024 lên 237 quán năm 2025; doanh thu quý 1/2026 đạt 569 tỷ đồng, tăng 34%. Starbucks dự kiến có khoảng 149 quán tại Việt Nam trong năm 2026, so với 104 quán năm 2024. Cả hai mở rộng được vì có dòng tiền và thương hiệu đỡ phía sau. Sao chép cách mở quán mà không có nền đó là rủi ro lớn.\n\n> [!WARNING] Lỗi hay gặp: Chấm điểm để hợp thức hóa điều đã muốn\n> Điểm hấp dẫn dễ trôi về phía phương án sếp thích. Cách phòng: người đề xuất không được chấm; ghi lý do cho mỗi điểm 4 và điểm 1; và luôn thêm phương án \"không làm gì\" để so.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Xếp vào đúng ô của PESTEL hoặc ghi \"nội bộ\": lương tối thiểu tăng; máy chủ công ty hay hỏng; người trẻ thích mua hàng qua livestream.\n2. Một công ty có ba yếu tố IFE: trọng số 0,50, 0,30, 0,20 với điểm 4, 2, 1. Tính tổng điểm.\n3. Lập bảng TOWS, mỗi ô một dòng, cho căng tin trường bạn.\n\n*Đáp án: 1) Pháp luật (cũng tác động kinh tế); nội bộ; xã hội. 2) 2,80, trên trung bình. 3) Kiểm tra: mỗi dòng phải nêu rõ yếu tố bên trong và bên ngoài được ghép.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n\n- [OpenStax, Principles of Management, mục 8,6 về ba chiến lược cạnh tranh, CC BY-NC-SA](https://openstax.org/books/principles-management/pages/8-6-competition-strategy-and-competitive-advantage)\n- [Rework: giải thích từng bước ma trận QSPM (tiếng Anh)](https://resources.rework.com/libraries/strategic-management/qspm-matrix)\n\n> Nguồn: [Báo Pháp luật, chuyên trang Doanh nhân, 20/5/2026](https://doanhnhan.baophapluat.vn/cuc-dien-thi-truong-ca-phe-chuoi-highlands-thu-gan-300-ty-dong-ebitda-the-coffee-house-lien-tuc-thu-hep-quy-mo.html)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i02_fc",
      "moduleId": "sde_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Phân tích môi trường và chọn chiến lược (9 thẻ)",
      "summary": "Chín công cụ cần nhớ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "sde_fc02_1",
            "front": "PESTEL",
            "back": "Sáu nhóm yếu tố vĩ mô mà công ty không điều khiển được."
          },
          {
            "id": "sde_fc02_2",
            "front": "Năm lực lượng",
            "back": "Đối thủ, người mới, thay thế, nhà cung cấp, khách hàng."
          },
          {
            "id": "sde_fc02_3",
            "front": "Sản phẩm bổ sung",
            "back": "Thứ làm sản phẩm của bạn đáng giá hơn."
          },
          {
            "id": "sde_fc02_4",
            "front": "EFE",
            "back": "Trọng số nhân điểm ứng phó với cơ hội và đe dọa."
          },
          {
            "id": "sde_fc02_5",
            "front": "IFE",
            "back": "Điểm mạnh nhận 3 hoặc 4, điểm yếu nhận 1 hoặc 2."
          },
          {
            "id": "sde_fc02_6",
            "front": "CPM",
            "back": "So công ty với đối thủ trên cùng một bộ trọng số."
          },
          {
            "id": "sde_fc02_7",
            "front": "TOWS",
            "back": "Ghép bên trong với bên ngoài để ra bốn nhóm chiến lược SO, WO, ST, WT."
          },
          {
            "id": "sde_fc02_8",
            "front": "Kẹt ở giữa",
            "back": "Không rẻ nhất cũng không khác biệt nhất."
          },
          {
            "id": "sde_fc02_9",
            "front": "QSPM",
            "back": "So các phương án bằng trọng số nhân điểm hấp dẫn."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i02_quiz",
      "moduleId": "sde_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Phân tích môi trường (10 câu • 15 phút)",
      "summary": "Mười câu, có bốn câu tình huống hoặc tính toán.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "sde_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong ma trận IFE, một điểm yếu nghiêm trọng được chấm mấy điểm?",
            "options": [
              {
                "id": "a",
                "text": "2"
              },
              {
                "id": "b",
                "text": "3"
              },
              {
                "id": "c",
                "text": "1"
              },
              {
                "id": "d",
                "text": "4"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Điểm yếu chỉ nhận 1 hoặc 2, trong đó 1 là yếu nhất.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "sde_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Lực lượng nào KHÔNG thuộc mô hình năm lực lượng gốc của Porter?",
            "options": [
              {
                "id": "a",
                "text": "Chính sách nhân sự của công ty"
              },
              {
                "id": "b",
                "text": "Sản phẩm thay thế"
              },
              {
                "id": "c",
                "text": "Người mới gia nhập"
              },
              {
                "id": "d",
                "text": "Sức ép của khách hàng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chính sách nhân sự là chuyện bên trong; mô hình này xét cấu trúc của ngành.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "sde_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Theo ma trận Ansoff, bán sản phẩm mới cho khách hiện có gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Thâm nhập thị trường"
              },
              {
                "id": "b",
                "text": "Phát triển sản phẩm"
              },
              {
                "id": "c",
                "text": "Phát triển thị trường"
              },
              {
                "id": "d",
                "text": "Đa dạng hóa"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phát triển thị trường là sản phẩm cũ cho khách mới; đa dạng hóa là cả hai đều mới.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "sde_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Ứng dụng giao hàng nên được xem là gì khi phân tích năm lực lượng của một chuỗi quán?",
            "options": [
              {
                "id": "a",
                "text": "Một khoản chi quảng cáo không đáng kể"
              },
              {
                "id": "b",
                "text": "Một điểm mạnh bên trong của quán"
              },
              {
                "id": "c",
                "text": "Một yếu tố môi trường tự nhiên"
              },
              {
                "id": "d",
                "text": "Bên cung cấp khách hàng, có sức ép mạnh vì nắm dữ liệu và thu hoa hồng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nền tảng đứng giữa quán và khách nên giành được một phần lợi nhuận.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "sde_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Điểm EFE là 2,38 nói điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Ngành này sắp biến mất"
              },
              {
                "id": "b",
                "text": "Công ty lãi 2,38%"
              },
              {
                "id": "c",
                "text": "Công ty mạnh hơn mọi đối thủ"
              },
              {
                "id": "d",
                "text": "Công ty ứng phó với bên ngoài hơi dưới mức trung bình"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mức trung bình là 2,50. EFE đo cách ứng phó, không đo lợi nhuận.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "sde_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là một dòng TOWS tốt?",
            "options": [
              {
                "id": "a",
                "text": "Phát huy điểm mạnh, khắc phục điểm yếu"
              },
              {
                "id": "b",
                "text": "Nhân viên nhiệt tình"
              },
              {
                "id": "c",
                "text": "Dùng công cụ đám mây giá rẻ để gom dữ liệu khách đang rời rạc trong quý 1"
              },
              {
                "id": "d",
                "text": "Thị trường đang tăng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nó ghép một cơ hội với một điểm yếu và có thời hạn. Hai câu cuối chỉ là yếu tố, chưa phải chiến lược.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "sde_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "IFE có ba yếu tố, trọng số 0,40, 0,35, 0,25, điểm 3, 1, 4. Tổng điểm là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "2,55"
              },
              {
                "id": "b",
                "text": "2,67"
              },
              {
                "id": "c",
                "text": "8,00"
              },
              {
                "id": "d",
                "text": "2,20"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "0,40 × 3 + 0,35 × 1 + 0,25 × 4 = 1,20 + 0,35 + 1,00 = 2,55.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "sde_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Một đơn 80.000 đồng, nguyên liệu 30%, hoa hồng ứng dụng 25%. Sau hai khoản này còn lại bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "56.000 đồng"
              },
              {
                "id": "b",
                "text": "36.000 đồng"
              },
              {
                "id": "c",
                "text": "60.000 đồng"
              },
              {
                "id": "d",
                "text": "44.000 đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Còn 45% của 80.000. Con số 56.000 mới trừ nguyên liệu, 60.000 mới trừ hoa hồng, còn 44.000 là tổng hai khoản bị trừ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "sde_q02_9",
            "type": "SINGLE_CHOICE",
            "content": "Trong QSPM, một yếu tố có trọng số 0,20; phương án A được 4, phương án B được 1. Yếu tố này tạo ra chênh lệch bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "3,00"
              },
              {
                "id": "b",
                "text": "0,80"
              },
              {
                "id": "c",
                "text": "0,60"
              },
              {
                "id": "d",
                "text": "0,20"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "0,20 × 4 trừ 0,20 × 1 bằng 0,60.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "sde_q02_10",
            "type": "SINGLE_CHOICE",
            "content": "QSPM cho phương án của giám đốc điểm cao nhất, và chính giám đốc chấm điểm. Bước tiếp theo hợp lý nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Làm ngay vì con số khách quan"
              },
              {
                "id": "b",
                "text": "Bỏ luôn ma trận vì vô dụng"
              },
              {
                "id": "c",
                "text": "Tăng trọng số để điểm cao hơn nữa"
              },
              {
                "id": "d",
                "text": "Cho người khác chấm độc lập, xem lại lý do các điểm cực đoan, thêm phương án không làm gì"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Điểm là phán đoán nên dễ thiên lệch; cách sửa là chấm độc lập và bàn chỗ khác nhau.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i03_thinking",
      "moduleId": "sde_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Tư duy chiến lược và năm kiểu môi trường",
      "summary": "Tư duy chiến lược khác lập kế hoạch ra sao, và vì sao mỗi môi trường cần một cách làm chiến lược riêng.",
      "externalUrl": "https://www.youtube.com/watch?v=Pqpmq5F1qeU",
      "contentText": "> Câu hỏi của bài: **kế hoạch 5 năm rất kỹ có còn hữu ích khi thị trường đổi mỗi quý?**\n\nHọc xong bài này, bạn nhận ra kiểu môi trường của một ngành và chọn cách làm chiến lược phù hợp *(CLO1, CLO4, CLO5)*.\n\n## 1. Tư duy chiến lược là một thói quen đặt câu hỏi\n\n**Lập kế hoạch** trả lời \"làm sao để tới đó đúng hạn\". **Tư duy chiến lược** hỏi trước một bước: \"có nên tới đó không, và nếu giả định của ta sai thì sao\". Người có tư duy chiến lược thường làm bốn việc:\n\n1. **Nhìn cả hệ thống.** Giảm giá kéo thêm khách, nhưng cũng làm hàng chờ dài hơn và khách quen bỏ đi.\n2. **Nói rõ giả định.** \"Khách quen sẽ đặt trước\" là giả định, chưa phải sự thật.\n3. **Nghĩ theo nhiều tương lai.** Không hỏi \"chuyện gì sẽ xảy ra\" mà hỏi \"những chuyện gì có thể xảy ra\".\n4. **Dám bỏ.** Mỗi quý tìm một việc đáng dừng.\n\n## 2. Năm kiểu môi trường, năm cách làm chiến lược\n\nNhóm BCG đề nghị hỏi ba câu: tương lai có **đoán được** không, ta có **tác động được** lên ngành không, và công ty có đang trong tình thế **khắc nghiệt** không. Từ đó có năm cách:\n\n| Cách làm | Khi nào? | Phương châm | Ví dụ dễ hình dung |\n| :--- | :--- | :--- | :--- |\n| **Cổ điển** | Đoán được, khó thay đổi ngành | Lớn | Điện, nước, xi măng |\n| **Thích ứng** | Khó đoán, khó thay đổi ngành | Nhanh | Thời trang, đồ uống |\n| **Tầm nhìn** | Đoán được, có thể thay đổi ngành | Đi đầu | Người đầu tiên mở một loại dịch vụ mới |\n| **Định hình** | Khó đoán, có thể thay đổi ngành | Dẫn nhịp cho nhiều bên | Nền tảng, hệ sinh thái |\n| **Đổi mới để sống** | Tình thế khắc nghiệt | Còn sống được | Chuỗi đang lỗ, phải thu gọn |\n\n> [!EXAMPLE] Ví dụ 1: Cùng một chuỗi, hai cách làm\n> **Thu mua hạt và xưởng rang:** nhu cầu khá đều, đoán được. Sương Mai dùng cách **cổ điển**, ký hợp đồng 12 tháng với nông hộ.\n> **Món mới và kênh bán số:** thị hiếu đổi từng tháng. Sương Mai dùng cách **thích ứng**, thử nhiều món nhỏ, giữ món bán được.\n> **Bài học:** một công ty có thể cần hai nhịp làm việc cùng lúc. Bắt xưởng rang đổi kế hoạch mỗi tuần cũng tệ như bắt đội món mới chờ duyệt cả năm.\n\n## 3. Tư duy sáng tạo có phương pháp\n\nSáng tạo trong chiến lược không phải ngồi chờ ý tưởng lạ. Một cách dễ làm là lật ngược giả định của ngành. Viết ra ba điều \"ai trong ngành cũng làm\", rồi hỏi: nếu làm ngược lại thì ai sẽ thích? Quán cà phê nào cũng bán từng ly; nếu bán theo tháng thì người uống mỗi ngày sẽ thích.\n\n> [!TIP] Góc nhìn Việt Nam: Đã nhanh thì phải biết dừng\n> Thị trường cà phê chuỗi trong nước cho thấy cả hai chiều: có chuỗi mở thêm hàng chục quán mỗi năm, có chuỗi phải đóng bớt và đổi chủ. Trong môi trường khó đoán, kỹ năng quý không chỉ là mở nhanh mà còn là đặt sẵn điều kiện dừng: sau 6 tháng mà quán chưa hòa vốn vận hành thì đóng.\n\n> [!WARNING] Lỗi hay gặp: Lấy lý do \"thời đại VUCA\" để không có hướng đi\n> Thích ứng không có nghĩa là mỗi tháng đổi một mục tiêu. **Hướng đi** (phục vụ ai, thắng bằng gì) nên ổn định vài năm. Thứ đổi nhanh là **cách làm** và **phép thử**.\n\n> Nguồn: [BCG, Strategy Palette](https://www.bcg.com/en-us/capabilities/corporate-finance-strategy/strategy-palette)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i03_agile",
      "moduleId": "sde_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Hoạch định truyền thống và Agile",
      "summary": "So hai cách làm, bốn giá trị Agile, và cách đưa nhịp ngắn vào chiến lược mà không mất phương hướng.",
      "externalUrl": "https://www.youtube.com/watch?v=MHup0mF8pKQ",
      "contentText": "> Câu hỏi của bài: **dự án làm đúng kế hoạch, đúng hạn, đúng ngân sách, mà ra mắt không ai dùng. Lỗi ở đâu?**\n\nHọc xong bài này, bạn quyết định phần nào của chiến lược nên lập kế hoạch chặt, phần nào nên làm theo nhịp ngắn *(CLO1, CLO4)*.\n\n## 1. Hai cách làm khác nhau ở chỗ nào?\n\n| Câu hỏi | Hoạch định truyền thống | Agile |\n| :--- | :--- | :--- |\n| Cố định điều gì? | Phạm vi công việc | Thời gian và nhóm; phạm vi có thể đổi |\n| Khách thấy kết quả khi nào? | Cuối dự án | Sau mỗi 1 đến 4 tuần |\n| Phát hiện sai lúc nào? | Muộn, sửa đắt | Sớm, sửa rẻ |\n| Hợp với việc gì? | Biết rõ yêu cầu: xây xưởng, xin giấy phép | Chưa rõ khách muốn gì: kênh số, sản phẩm mới |\n\nDự án trong câu hỏi đầu bài thất bại vì kế hoạch được làm đúng nhưng **giả định về khách** thì sai, và không ai kiểm tra giả định đó cho đến ngày ra mắt.\n\n## 2. Bốn giá trị của Agile, hiểu theo việc kinh doanh\n\nTuyên ngôn Agile ra đời trong ngành phần mềm, nêu bốn điều được **coi trọng hơn**, chứ không nói điều còn lại là vô ích:\n\n- Con người và sự trao đổi hơn quy trình và công cụ.\n- Sản phẩm chạy được hơn tài liệu đầy đủ.\n- Hợp tác với khách hơn thương lượng hợp đồng.\n- Phản hồi với thay đổi hơn bám sát kế hoạch.\n\n## 3. Chiến lược hai nhịp\n\nDoanh nghiệp truyền thống không cần bỏ kế hoạch năm. Cách thực tế là tách ba tầng:\n\n- **Hướng đi, 3 năm:** ai, thắng bằng gì, không làm gì. Xem lại mỗi năm một lần.\n- **Ưu tiên, 90 ngày:** tối đa ba việc quan trọng nhất và một con số cho mỗi việc.\n- **Phép thử, 2 tuần:** một giả định, một nhóm khách nhỏ, một kết luận.\n\n> [!EXAMPLE] Ví dụ 2: Ba tầng của Sương Mai trong quý 1/2027\n> **Hướng đi:** nơi uống cà phê mỗi ngày của dân văn phòng và sinh viên.\n> **Ưu tiên 90 ngày:** nhận ra 40% khách quen bằng số điện thoại, thay vì 20% như hiện nay.\n> **Phép thử 2 tuần:** mời khách ở 2 quán lưu số điện thoại để đổi một lần nâng cỡ ly. Nếu dưới 1 phần 5 đồng ý, đổi quà hoặc đổi cách mời.\n\n> [!TIP] Góc nhìn Việt Nam: Họp 15 phút đứng ở quầy\n> Nhiều doanh nghiệp nhỏ trong nước đã có thói quen họp đầu ca. Chỉ cần đổi nội dung là thành nhịp Agile: hôm qua học được gì từ khách, hôm nay thử gì, đang vướng gì. Không cần mua phần mềm; một tấm bảng trắng là đủ để bắt đầu.\n\n> [!WARNING] Lỗi hay gặp: \"Agile hình thức\"\n> Họp đứng mỗi sáng, dán giấy màu đầy tường, nhưng mọi quyết định vẫn chờ sếp duyệt cuối tháng. Agile chỉ có tác dụng khi nhóm được quyền đổi việc dựa trên điều vừa học được.\n\n> Nguồn: [Tuyên ngôn Agile](https://agilemanifesto.org/)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i03_lean",
      "moduleId": "sde_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Lean Startup, thử nhỏ trước khi đặt cược lớn",
      "summary": "Vòng dựng, đo, học; sản phẩm khả dụng tối thiểu; và quyết định đi tiếp hay đổi hướng bằng con số.",
      "externalUrl": "https://www.youtube.com/watch?v=R1Oc1L239Pg",
      "contentText": "> Câu hỏi của bài: **công ty phần mềm báo giá 600 triệu đồng để làm ứng dụng riêng. Làm sao biết có đáng không, với chỉ 12 triệu?**\n\nHọc xong bài này, bạn thiết kế một MVP có giả định, chỉ số và ngưỡng quyết định viết trước *(CLO2, CLO4)*.\n\n## 1. Vòng lặp dựng, đo, học\n\nLean Startup coi mỗi ý tưởng mới là một **thí nghiệm**. Mục tiêu không phải làm ra sản phẩm sớm mà là **học được điều đúng về khách với chi phí thấp nhất**. Vòng lặp chạy như sau: dựng thứ nhỏ nhất đủ để học, đo hành vi thật, rồi quyết định **đi tiếp** hay **đổi hướng**.\n\n**MVP**, sản phẩm khả dụng tối thiểu, là phiên bản đủ để bắt đầu học. Nó có thể rất thô: một biểu mẫu, một nhóm chat, một người làm tay phía sau. \"Tối thiểu\" nói về công sức, không nói về sự cẩu thả với khách.\n\n## 2. Viết giả định trước khi thử\n\nDùng mẫu câu: \"Chúng tôi tin rằng **[nhóm khách]** sẽ **[hành vi]** vì **[lý do]**. Chúng tôi đúng nếu ít nhất **[con số]** trong **[thời gian]**.\" Viết con số **trước**, vì sau khi có kết quả ai cũng thấy số nào cũng đẹp.\n\n> [!EXAMPLE] Ví dụ 3: MVP đặt trước của Sương Mai\n> **Giả định:** ít nhất 15% khách quen được mời sẽ đặt trước trong 4 tuần, vì họ ngại chờ.\n> **MVP:** nhắn tin qua Zalo của quán, nhân viên chép tay vào phiếu pha chế. Không có ứng dụng. Chi phí 12 triệu đồng.\n> **Kết quả:** mời 400 khách, 72 người dùng ít nhất một lần, bằng **18%**. Đến tuần thứ tư còn 31 người vẫn đặt, bằng **43%** của 72.\n> **Thời gian chờ** của người đặt trước giảm từ 9 phút còn 4 phút.\n> **Quyết định:** đi tiếp, nhưng chưa làm ứng dụng riêng. Thử tiếp ở 6 quán bằng công cụ thuê tháng, vì chép tay không chịu nổi khi đơn tăng.\n\n## 3. Chỉ số nào đáng tin?\n\n**Chỉ số phù phiếm** luôn tăng và làm ta vui: tổng lượt tải, tổng lượt xem. **Chỉ số hành động được** cho biết phải làm gì tiếp: tỷ lệ người quay lại tuần thứ tư, tỷ lệ người trả tiền. Trong ví dụ trên, 18% nói có người muốn thử, còn 43% nói thứ này có đáng giữ hay không.\n\nKhi kết quả kém, đừng vội bỏ cả ý tưởng. **Đổi hướng** (pivot) là giữ điều đã học và thay một giả định lớn: đổi nhóm khách, đổi kênh, đổi cách thu tiền.\n\n> [!TIP] Góc nhìn Việt Nam: Zalo, biểu mẫu và mã QR là phòng thí nghiệm rẻ\n> Với phần lớn dân số đã dùng internet và quen quét mã, một cửa hàng Việt Nam có thể thử kênh đặt hàng mới trong vài ngày mà không cần viết phần mềm. Lưu ý: thu số điện thoại là thu dữ liệu cá nhân, phải nói rõ mục đích và có sự đồng ý của khách.\n\n> [!WARNING] Lỗi hay gặp: Hỏi \"bạn có thích không?\" thay vì nhìn hành vi\n> Bạn bè luôn nói thích. Phép thử tốt bắt khách phải trả một thứ gì đó: tiền, thời gian hoặc số điện thoại. Không ai trả gì nghĩa là chưa ai cần.\n\n> Nguồn: [The Lean Startup, các nguyên tắc](https://theleanstartup.com/principles)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i03_scenario",
      "moduleId": "sde_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.4: Kịch bản và kế hoạch cuốn chiếu",
      "summary": "Chuẩn bị cho bốn tương lai, đặt chỉ báo sớm và viết một kế hoạch 90 ngày trên một trang.",
      "externalUrl": "https://www.youtube.com/watch?v=xUL2YP1xIAU",
      "contentText": "> Câu hỏi của bài: **không đoán được tương lai thì chuẩn bị bằng cách nào?**\n\nHọc xong bài này, bạn dựng bốn kịch bản và chọn ra hành động đúng trong hầu hết kịch bản *(CLO2, CLO5)*.\n\n## 1. Sáu bước dựng kịch bản\n\nKịch bản không phải dự báo. Nó là những câu chuyện khác nhau về cùng một tương lai, dùng để thử xem chiến lược có chịu được không.\n\n1. Chọn vấn đề, phạm vi và khoảng thời gian.\n2. Liệt kê các yếu tố tác động.\n3. Chọn **hai** yếu tố vừa quan trọng vừa khó đoán nhất làm hai trục.\n4. Viết câu chuyện cho bốn ô.\n5. Tìm chỉ báo cho biết đang đi vào ô nào.\n6. Xem chiến lược hiện tại sống được ở mấy ô.\n\n> [!EXAMPLE] Ví dụ 4: Bốn tương lai của Sương Mai đến năm 2029\n> **Hai trục:** khách chi tiêu thoải mái hay thắt chặt; ứng dụng giao hàng giữ hoa hồng hay tăng hoa hồng.\n> **Ô 1, thoải mái và giữ hoa hồng:** mọi quán đều sống khỏe, đối thủ mở ồ ạt. Phải giữ người giỏi.\n> **Ô 2, thoải mái và tăng hoa hồng:** kênh riêng trở thành phao cứu lợi nhuận.\n> **Ô 3, thắt chặt và giữ hoa hồng:** khách giảm số lần ghé; gói tháng giữ được thói quen.\n> **Ô 4, thắt chặt và tăng hoa hồng:** quán yếu đóng cửa. Cần tiền mặt đủ 3 tháng.\n\n## 2. Hành động không hối tiếc và quyền chọn\n\nSau khi có bốn ô, chia các việc thành ba loại:\n\n- **Không hối tiếc:** đúng ở mọi ô. Gom dữ liệu khách, giảm hao hụt. Làm ngay.\n- **Quyền chọn:** chi ít để giữ cửa mở. Thuê công cụ theo tháng thay vì xây ứng dụng.\n- **Đặt cược lớn:** chỉ đúng ở một hoặc hai ô. Mở 6 quán mới. Chỉ làm khi chỉ báo đã rõ.\n\n## 3. Kế hoạch cuốn chiếu trên một trang\n\n**Kế hoạch cuốn chiếu** luôn nhìn trước 12 tháng nhưng chỉ chi tiết cho 90 ngày đầu. Cuối mỗi quý, bỏ quý vừa xong, thêm một quý mới ở cuối.\n\n| Mục | Nội dung mẫu |\n| :--- | :--- |\n| Hướng đi | Nơi uống cà phê mỗi ngày của người đi làm và đi học |\n| Ba ưu tiên 90 ngày | Dữ liệu khách; đặt trước ở 6 quán; giảm hao hụt |\n| Giả định lớn nhất | Khách quen chịu để lại số điện thoại |\n| Điều kiện dừng | Sau 8 tuần, dưới 10% khách quen dùng đặt trước |\n| Việc không làm | Mở quán mới, làm ứng dụng riêng |\n\n> [!TIP] Góc nhìn Việt Nam: Dự báo ngành cũng là một giả định\n> Báo cáo do VCCI dẫn lại dự báo doanh thu ngành ăn uống Việt Nam năm 2026 đạt khoảng 760.000 tỷ đồng với 333.600 cửa hàng. Con số này hữu ích để đặt bối cảnh, nhưng kế hoạch của một chuỗi 18 quán nên dựa vào chỉ báo gần hơn: số khách quen ghé mỗi tuần và số đơn giờ cao điểm.\n\n> [!WARNING] Lỗi hay gặp: Viết ba kịch bản \"tốt, vừa, xấu\"\n> Ba kịch bản này chỉ là một đường dự báo cộng trừ vài phần trăm, và mọi người sẽ chọn kịch bản giữa. Bốn ô với hai trục khác nhau buộc ta nghĩ về những thế giới khác nhau thật sự.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Xếp vào cách làm chiến lược phù hợp: công ty cấp nước; thương hiệu thời trang trẻ; chuỗi đang lỗ ba quý liền.\n2. Một thử nghiệm mời 250 khách, 45 người dùng thử, tuần thứ tư còn 9 người. Tính hai tỷ lệ và nhận xét.\n3. Viết giả định cho một ý tưởng kinh doanh của bạn theo mẫu câu ở Bài 3.3.\n\n*Đáp án: 1) Cổ điển; thích ứng; đổi mới để sống. 2) Dùng thử 18%, còn lại 20% của người dùng thử. Bằng Sương Mai ở bước đầu nhưng giữ khách kém hơn nhiều, nên phải tìm lý do họ bỏ trước khi mở rộng. 3) Kiểm tra: có con số và thời hạn viết trước chưa.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n\n- [Đại học Minnesota: lập kế hoạch theo kịch bản, sách mở, CC BY-NC-SA](https://open.lib.umn.edu/internationalbusiness/chapter/8-5-scenario-planning-and-analysis)\n- [The Lean Startup: các nguyên tắc (tiếng Anh)](https://theleanstartup.com/principles)\n\n> Nguồn: [VCCI, thị trường ăn uống Việt Nam 2026](https://vcci.com.vn/tin-tuc/thi-truong-fb-viet-nam-2026-huong-toi-doanh-thu-760000-ty-dong-quy-mo-333600-cua-hang)",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i03_fc",
      "moduleId": "sde_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Tư duy và hoạch định linh hoạt (8 thẻ)",
      "summary": "Tám khái niệm.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "sde_fc03_1",
            "front": "Tư duy chiến lược",
            "back": "Hỏi có nên tới đó không, và giả định nào có thể sai."
          },
          {
            "id": "sde_fc03_2",
            "front": "Cách làm thích ứng",
            "back": "Dùng khi khó đoán và khó thay đổi ngành: thử nhanh, giữ thứ hiệu quả."
          },
          {
            "id": "sde_fc03_3",
            "front": "Cách làm định hình",
            "back": "Dẫn nhịp cho nhiều bên khi ngành còn mới và có thể thay đổi."
          },
          {
            "id": "sde_fc03_4",
            "front": "Agile",
            "back": "Làm theo nhịp ngắn, cho khách thấy kết quả sớm và sửa theo điều học được."
          },
          {
            "id": "sde_fc03_5",
            "front": "MVP",
            "back": "Phiên bản nhỏ nhất đủ để bắt đầu học về khách."
          },
          {
            "id": "sde_fc03_6",
            "front": "Pivot",
            "back": "Giữ điều đã học, thay một giả định lớn."
          },
          {
            "id": "sde_fc03_7",
            "front": "Chỉ số phù phiếm",
            "back": "Luôn tăng nhưng không cho biết phải làm gì tiếp."
          },
          {
            "id": "sde_fc03_8",
            "front": "Hành động không hối tiếc",
            "back": "Việc đúng trong mọi kịch bản, nên làm ngay."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i03_quiz",
      "moduleId": "sde_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Tư duy và hoạch định (9 câu • 14 phút)",
      "summary": "Chín câu, có bốn câu tình huống.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "sde_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Vòng lặp của Lean Startup gồm ba bước nào?",
            "options": [
              {
                "id": "a",
                "text": "Dựng, đo, học"
              },
              {
                "id": "b",
                "text": "Mua, bán, đếm"
              },
              {
                "id": "c",
                "text": "Vẽ, duyệt, in"
              },
              {
                "id": "d",
                "text": "Tuyển, dạy, thưởng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dựng thứ nhỏ nhất, đo hành vi thật rồi rút ra điều học được.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "sde_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Theo Tuyên ngôn Agile, điều nào được coi trọng hơn việc bám sát kế hoạch?",
            "options": [
              {
                "id": "a",
                "text": "Tài liệu đầy đủ"
              },
              {
                "id": "b",
                "text": "Phản hồi với thay đổi"
              },
              {
                "id": "c",
                "text": "Thương lượng hợp đồng"
              },
              {
                "id": "d",
                "text": "Quy trình và công cụ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ba điều còn lại nằm ở vế được coi nhẹ hơn trong tuyên ngôn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "sde_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Khi dựng kịch bản, hai trục nên là hai yếu tố thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Dễ đo nhất và rẻ nhất"
              },
              {
                "id": "b",
                "text": "Đã chắc chắn xảy ra"
              },
              {
                "id": "c",
                "text": "Quan trọng nhất và khó đoán nhất"
              },
              {
                "id": "d",
                "text": "Nằm trong quyền quyết định của công ty"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Yếu tố đã chắc chắn thì đúng ở mọi kịch bản nên không tạo ra khác biệt.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "sde_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Ngành khó đoán, công ty nhỏ không thể thay đổi luật chơi. Theo BCG, nên dùng cách nào?",
            "options": [
              {
                "id": "a",
                "text": "Cổ điển"
              },
              {
                "id": "b",
                "text": "Tầm nhìn"
              },
              {
                "id": "c",
                "text": "Định hình"
              },
              {
                "id": "d",
                "text": "Thích ứng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Cổ điển và tầm nhìn cần đoán được; định hình cần khả năng tác động lên ngành.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "sde_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao phải viết ngưỡng quyết định trước khi chạy thử nghiệm?",
            "options": [
              {
                "id": "a",
                "text": "Vì luật yêu cầu"
              },
              {
                "id": "b",
                "text": "Để không tự thuyết phục mình rằng kết quả nào cũng tốt"
              },
              {
                "id": "c",
                "text": "Để thử nghiệm chạy nhanh hơn"
              },
              {
                "id": "d",
                "text": "Để khỏi cần đo"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Sau khi thấy số, người ta dễ hạ tiêu chuẩn để giữ ý tưởng của mình.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "sde_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Việc nào hợp với hoạch định truyền thống hơn là nhịp Agile?",
            "options": [
              {
                "id": "a",
                "text": "Xây xưởng rang theo bản vẽ đã duyệt"
              },
              {
                "id": "b",
                "text": "Thử món nước mới cho mùa hè"
              },
              {
                "id": "c",
                "text": "Tìm cách mời khách tham gia thành viên"
              },
              {
                "id": "d",
                "text": "Thử các mẫu tin nhắn nhắc khách quay lại"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Yêu cầu của xưởng rang đã rõ và sửa giữa chừng rất đắt. Ba việc còn lại phụ thuộc phản ứng của khách.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "sde_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Thử nghiệm mời 500 khách, 60 người dùng, tuần thứ tư còn 36 người. Ngưỡng viết trước: ít nhất 10% dùng thử và 50% ở lại. Kết luận nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Dừng, vì chỉ còn 7,2% số khách được mời"
              },
              {
                "id": "b",
                "text": "Dừng, vì mất 24 người"
              },
              {
                "id": "c",
                "text": "Chưa kết luận được, vì chưa có ứng dụng"
              },
              {
                "id": "d",
                "text": "Đi tiếp, vì 12% dùng thử và 60% ở lại đều vượt ngưỡng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "60 chia 500 là 12%, 36 chia 60 là 60%. Con số 7,2% đúng về phép tính nhưng không phải ngưỡng đã đặt ra.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "sde_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Bốn kịch bản đều cho thấy nên giảm hao hụt nguyên liệu, nhưng chỉ một kịch bản ủng hộ mở quán mới. Nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Mở quán ngay để đi trước đối thủ"
              },
              {
                "id": "b",
                "text": "Chờ đến khi biết chắc kịch bản nào xảy ra rồi mới làm cả hai"
              },
              {
                "id": "c",
                "text": "Giảm hao hụt ngay, hoãn mở quán và đặt chỉ báo theo dõi"
              },
              {
                "id": "d",
                "text": "Chia tiền đều cho hai việc"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Giảm hao hụt là hành động không hối tiếc; mở quán là đặt cược lớn, cần chờ tín hiệu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "sde_q03_9",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm báo cáo: ứng dụng có 20.000 lượt tải, rất thành công. Câu hỏi phản biện nào có giá trị nhất?",
            "options": [
              {
                "id": "a",
                "text": "Bao nhiêu người còn dùng sau bốn tuần và họ làm gì trong đó?"
              },
              {
                "id": "b",
                "text": "Biểu tượng của ứng dụng màu gì?"
              },
              {
                "id": "c",
                "text": "Có thể làm tròn thành 25.000 không?"
              },
              {
                "id": "d",
                "text": "Khi nào đạt 100.000 lượt tải?"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lượt tải là chỉ số phù phiếm; tỷ lệ còn dùng cho biết sản phẩm có giá trị không.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i03_diagnosis",
      "moduleId": "sde_m03",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, nhóm: Chẩn đoán vị thế một doanh nghiệp",
      "summary": "Tuần 2 đến 4: PESTEL, năm lực lượng, EFE, IFE, CPM và TOWS cho một doanh nghiệp có thật (30% theo đề cương).",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để tìm hướng tra cứu, tóm tắt tài liệu dài và kiểm tra chính tả. Trọng số, điểm chấm trong các ma trận và kết luận phải do nhóm tự làm. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 5 người, tuần 2 đến tuần 4. Đề tài **Chẩn đoán vị thế một doanh nghiệp trong môi trường số** *(CLO1, CLO2, CLO3, CLO5)*. Chọn một doanh nghiệp có thật đang hoạt động ở Việt Nam mà nhóm tìm được ít nhất năm nguồn công khai, hoặc một cửa hàng nhỏ mà nhóm được chủ cho phép phỏng vấn. Kiến thức nằm trong Chương 1 và 2.\n\n1. **Viết chiến lược hiện tại** của doanh nghiệp bằng ba câu: chơi ở đâu, thắng bằng cách nào, từ chối điều gì. Dựa vào việc họ làm, không dựa vào khẩu hiệu.\n2. **Đọc môi trường** bằng PESTEL và năm lực lượng, giữ lại tối đa sáu yếu tố thật sự làm thay đổi quyết định.\n3. **Chấm EFE, IFE và CPM.** Mỗi điểm số phải có bằng chứng. Hai thành viên chấm riêng rồi so sánh, ghi lại chỗ lệch nhau.\n4. **Xếp bậc số hóa** của doanh nghiệp: số hóa dữ liệu, số hóa quy trình hay chuyển đổi số? Nêu bằng chứng.\n5. **Viết ba dòng TOWS** và chọn một dòng để ưu tiên. Nêu lý do phản đối mạnh nhất với lựa chọn của chính mình.\n\n**Sản phẩm:** báo cáo 5 đến 6 trang, bảng nguồn và bảng phân công. Dùng các bảng mẫu trong phần Tổng quan.\n\n> [!TIP] Bắt đầu từ khách hàng\n> Trước khi vẽ ma trận, mỗi người hỏi hai khách thật: vì sao anh chị chọn chỗ này, và nếu nó đóng cửa thì đi đâu? Câu trả lời thứ hai thường cho biết đối thủ thật.\n\n> [!WARNING] Điểm số có số lẻ không làm nó chính xác\n> Tổng điểm 2,47 và 2,53 gần như bằng nhau. Nếu đổi một trọng số mà kết luận đảo ngược, hãy viết ra điều đó thay vì giấu đi.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Thái độ tham gia (CLO5)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Bảng phân công rõ, mọi người đều làm, đúng hạn, trung thực về phần có AI hỗ trợ."
          },
          {
            "criterion": "Kỹ năng thảo luận (CLO1, CLO2)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Dùng đúng công cụ; hai người chấm riêng và giải thích được chỗ lệch; mỗi điểm số có bằng chứng và nguồn."
          },
          {
            "criterion": "Chất lượng đóng góp (CLO3, CLO5)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Vị thế được kết luận rõ; ba dòng TOWS cụ thể; có lựa chọn ưu tiên và phản biện chính lựa chọn đó."
          }
        ]
      },
      "estimatedMinutes": 720,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i04_tech",
      "moduleId": "sde_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Công nghệ số nào đáng để giám đốc bận tâm?",
      "summary": "AI, dữ liệu lớn, đám mây, blockchain và IoT qua một câu hỏi: nó làm điều gì rẻ đi?",
      "externalUrl": "https://www.youtube.com/watch?v=Umonqt842yA",
      "contentText": "> Câu hỏi của bài: **không giỏi kỹ thuật, làm sao đánh giá một công nghệ mới có quan trọng với công ty mình không?**\n\nHọc xong bài này, bạn giải thích năm công nghệ bằng ngôn ngữ kinh doanh và loại bớt thứ chưa cần *(CLO1, CLO2)*.\n\n## 1. Hỏi \"nó làm điều gì rẻ đi?\"\n\nMột công nghệ đổi được chiến lược khi nó làm một việc từng **đắt, chậm hoặc bất khả thi** trở nên rẻ. Nhìn theo cách đó, tên gọi bớt đáng sợ hơn:\n\n| Công nghệ | Làm rẻ đi điều gì? | Dùng ở chuỗi quán | Khi nào chưa cần? |\n| :--- | :--- | :--- | :--- |\n| **Đám mây** | Máy chủ mạnh, trả theo mức dùng | Mọi quán chung một dữ liệu bán hàng | Chỉ có một quán, một máy |\n| **Dữ liệu lớn** | Lưu và xử lý hàng triệu dòng | Biết giờ nào, món nào, khách nào | Dữ liệu còn nằm trong một bảng tính |\n| **AI** | Dự đoán, đọc hiểu, soạn thảo | Dự báo số ly, trả lời tin nhắn | Chưa có dữ liệu hoặc chưa rõ bài toán |\n| **Blockchain** | Tin nhau khi không có bên giữ sổ chung | Truy xuất nguồn gốc giữa nhiều công ty | Một công ty tự giữ sổ là đủ |\n| **IoT**, cảm biến | Đo liên tục không cần người | Nhiệt độ tủ lạnh, máy rang | Đo tay một ngày một lần là đủ |\n\n> [!EXAMPLE] Ví dụ 1: Sương Mai loại bớt ba lời chào hàng\n> **Blockchain cho nguồn gốc hạt:** chỉ có Sương Mai và 12 nông hộ, đã có hợp đồng và ảnh chụp lô hàng. Mã QR dẫn tới một trang web là đủ. Không mua.\n> **Kho dữ liệu lớn:** 18 quán, khoảng 100 nghìn đơn mỗi tháng. Một cơ sở dữ liệu đám mây bình thường xử lý được. Không mua.\n> **Cảm biến tủ lạnh:** mỗi lần hỏng tủ mất khoảng 6 triệu đồng sữa. Cảm biến giá 400 nghìn đồng mỗi tủ. Mua.\n\n## 2. Đám mây: vì sao công ty nhỏ có thể đấu với công ty lớn?\n\nTrước đây, muốn có hệ thống tốt phải mua máy chủ, một khoản **chi đầu tư** lớn. Nay thuê theo tháng, biến nó thành **chi phí hoạt động**. Rào cản vốn giảm, nên lợi thế chuyển từ \"ai có máy\" sang \"ai biết dùng\". Mặt trái: phụ thuộc nhà cung cấp, và tiền thuê tăng theo quy mô mà ít người để ý.\n\n> [!TIP] Góc nhìn Việt Nam: Cả thế giới đang thuê máy của vài nhà\n> Theo Synergy Research, chi tiêu toàn cầu cho hạ tầng đám mây quý 3/2026 đạt 168 tỷ đô la Mỹ, tăng 55% so với cùng kỳ, trong đó Amazon chiếm 26%, Microsoft 19% và Google 16%. Ba nhà nắm 61% thị trường. Doanh nghiệp Việt Nam nên hỏi trước khi thuê: dữ liệu lưu ở đâu, và lấy ra bằng cách nào nếu muốn đổi nhà cung cấp?\n\n> [!WARNING] Lỗi hay gặp: Bắt đầu từ công nghệ, rồi đi tìm vấn đề\n> \"Ta có thể dùng AI vào đâu?\" là câu hỏi ngược. Hãy bắt đầu bằng ba việc đang tốn tiền nhất hoặc làm khách bực nhất, rồi mới hỏi có công nghệ nào làm nó rẻ đi không.\n\n> Nguồn: [Synergy Research qua DataCenter Dynamics, 30/10/2026](https://www.datacenterdynamics.com/en/news/synergy-enterprise-cloud-infrastructure-spending-jumped-55-yoy-in-q3/)",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i04_valuechain",
      "moduleId": "sde_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Công nghệ đổi chuỗi giá trị và cả ngành",
      "summary": "Tìm mắt xích đáng số hóa nhất, tính tiền tiết kiệm, và ba thay đổi ở cấp ngành.",
      "externalUrl": "https://www.youtube.com/watch?v=m_g3YhcJUzM",
      "contentText": "> Câu hỏi của bài: **có ngân sách cho một dự án số duy nhất, nên đặt vào khâu nào?**\n\nHọc xong bài này, bạn vẽ chuỗi giá trị, tìm mắt xích tốn kém và ước tính lợi ích của công nghệ bằng tiền *(CLO2, CLO3)*.\n\n## 1. Chuỗi giá trị của một ly cà phê\n\n**Chuỗi giá trị** chia công ty thành các hoạt động. Hoạt động **chính** đi từ đầu vào đến khách hàng: nhận nguyên liệu, chế biến, giao đến quán, bán hàng, chăm sóc. Hoạt động **hỗ trợ** đỡ phía sau: thu mua, công nghệ, nhân sự, quản lý chung. Với mỗi mắt xích hỏi hai câu: nó tốn bao nhiêu, và khách có trả thêm vì nó không?\n\n| Mắt xích | Vấn đề hiện nay | Công nghệ có thể đổi |\n| :--- | :--- | :--- |\n| Thu mua hạt, sữa | Đặt theo cảm tính | Dự báo nhu cầu theo ngày |\n| Pha chế | Dồn vào 7 đến 9 giờ sáng | Đơn đặt trước trải đều công việc |\n| Bán hàng | Khách quen là người lạ | Nhận ra khách qua số điện thoại |\n| Chăm sóc | Phàn nàn trên mạng không ai trả lời | AI soạn nháp, người duyệt |\n\n> [!EXAMPLE] Ví dụ 2: Đặt tiền vào khâu hao hụt nguyên liệu\n> **Chi phí nguyên liệu:** 32% của 54 tỷ đồng, bằng 17,28 tỷ đồng một năm.\n> **Hao hụt hiện nay:** 8%, tức khoảng 1.382 triệu đồng.\n> **Nếu dự báo tốt hơn đưa hao hụt về 5%:** tiết kiệm 3% của 17,28 tỷ đồng, khoảng 518 triệu đồng.\n> **Chi phí:** công cụ dự báo và nửa lương một người phân tích, 180 triệu đồng một năm.\n> **Lợi ích ròng:** khoảng 338 triệu đồng một năm, nếu mục tiêu 5% đạt được. Chỉ đạt 7% thì còn lỗ 7 triệu đồng.\n\nDòng cuối là dòng quan trọng nhất. Trước khi đầu tư, luôn tính **điểm hòa vốn**: ở đây cần giảm hao hụt ít nhất khoảng 1,04 điểm phần trăm.\n\n## 2. Ba thay đổi ở cấp ngành\n\n- **Bỏ bớt trung gian:** người trồng bán thẳng cho khách qua mạng.\n- **Thêm trung gian mới:** nền tảng giao hàng, so sánh giá, ví điện tử đứng chen vào giữa.\n- **Ranh giới ngành mờ đi:** ứng dụng gọi xe bán đồ ăn, cho vay và quảng cáo.\n\nVì vậy, bản đồ đối thủ vẽ năm ngoái có thể đã cũ. Hãy tự hỏi mỗi quý: ai đang tiến gần khách của ta hơn ta?\n\n> [!TIP] Góc nhìn Việt Nam: Khi ứng dụng gọi xe trở thành công ty tài chính\n> Quý 3/2026, Grab báo cáo doanh thu 1.112 triệu đô la Mỹ: giao hàng 561, di chuyển 349, dịch vụ tài chính 201. Mảng tài chính tăng 124% và chiếm khoảng 18% doanh thu. Nhìn từ bên ngoài đó là ứng dụng gọi xe và giao đồ ăn; nhìn vào con số thì ranh giới ngành đã dịch chuyển.\n\n> [!WARNING] Lỗi hay gặp: Số hóa một mắt xích đang thừa\n> Phiếu xin nghỉ phép qua bốn cấp duyệt, nay duyệt bằng ứng dụng, vẫn là bốn cấp. Trước khi số hóa, hãy hỏi: có thể bỏ hẳn bước này không?\n\n> Nguồn: [Grab, kết quả quý 3/2026](https://www.grab.com/sg/press/others/grab-reports-third-quarter-2026-results-raises-full-year-guidance/)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i04_buildbuy",
      "moduleId": "sde_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Tự làm, mua hay hợp tác?",
      "summary": "Chiến lược đổi mới dựa trên công nghệ và AI, ba con đường và tổng chi phí trong ba năm.",
      "externalUrl": "https://www.youtube.com/watch?v=vHr70fSbTII",
      "contentText": "> Câu hỏi của bài: **công ty nào cũng thuê được cùng một AI. Vậy lấy gì để khác nhau?**\n\nHọc xong bài này, bạn chọn được cách có công nghệ hợp với chiến lược, dựa trên tổng chi phí và mức quan trọng *(CLO2, CLO4)*.\n\n## 1. AI chung cho mọi người, lợi thế nằm ở ba thứ khác\n\nKhi công nghệ ai cũng mua được, theo VRIO nó chỉ cho ta sự ngang bằng. Khác biệt đến từ:\n\n- **Dữ liệu riêng** mà đối thủ không có: khách nào uống gì, lúc nào, bỏ đi khi nào.\n- **Quy trình được sửa lại** quanh công nghệ, thay vì gắn công nghệ lên quy trình cũ.\n- **Con người biết hỏi và biết nghi ngờ** kết quả của máy.\n\n> [!TIP] Góc nhìn Việt Nam: Dùng nhiều, thu lợi còn ít\n> Khảo sát của McKinsey công bố tháng 8/2026 cho thấy gần 9 trên 10 người trả lời nói tổ chức của họ dùng AI thường xuyên ở ít nhất một chức năng, nhưng chỉ 37% ghi nhận AI đóng góp vào lợi nhuận và khoảng 6% thuộc nhóm hiệu quả cao. Gần ba phần tư nhóm hiệu quả cao nói họ thiết kế lại quy trình từ gốc; ở các nhóm khác, tỷ lệ này chỉ khoảng một phần tư.\n\n## 2. Ba con đường có công nghệ\n\n| Đường | Hợp khi | Rủi ro chính |\n| :--- | :--- | :--- |\n| **Tự làm** | Là cốt lõi của khác biệt, không ai bán sẵn | Tốn kém, chậm, phụ thuộc vài người giỏi |\n| **Mua, thuê** | Ai cũng cần như nhau: kế toán, máy tính tiền | Phụ thuộc nhà cung cấp, khó tùy chỉnh |\n| **Hợp tác** | Hai bên có thứ bên kia thiếu | Chia dữ liệu, chia khách, dễ thành đối thủ |\n\n> [!EXAMPLE] Ví dụ 3: Tổng chi phí ba năm của hệ thống đặt trước\n> **Tự làm:** 600 triệu đồng ban đầu, bảo trì 25 triệu đồng mỗi tháng. Sau 36 tháng: 600 + 900 = **1.500 triệu đồng**.\n> **Thuê:** cài đặt 40 triệu đồng, phí 18 triệu đồng mỗi tháng. Sau 36 tháng: 40 + 648 = **688 triệu đồng**.\n> **Quyết định:** thuê, kèm hai điều kiện trong hợp đồng: được xuất toàn bộ dữ liệu khách bất cứ lúc nào, và báo trước 90 ngày khi tăng giá.\n> **Không quên:** nếu một ngày cách đặt hàng trở thành thứ làm Sương Mai khác biệt, hãy tính lại.\n\n> [!WARNING] Lỗi hay gặp: Chỉ so giá ban đầu\n> Phần lớn chi phí của phần mềm nằm sau ngày ra mắt: bảo trì, đào tạo, sửa lỗi, đổi nhà cung cấp. Hãy so **tổng chi phí sở hữu** trong ít nhất ba năm, và cộng cả giờ làm của nhân viên mình.\n\n> Nguồn: [McKinsey, Hiện trạng AI, 8/2026](https://www.mckinsey.com/capabilities/quantumblack/our-insights/the-state-of-ai)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i04_roadmap",
      "moduleId": "sde_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.4: Lộ trình công nghệ, rủi ro và pháp luật",
      "summary": "Nối mục tiêu kinh doanh với công nghệ theo quý, bảng rủi ro và những luật số phải biết.",
      "externalUrl": "https://www.youtube.com/watch?v=kvbUNCJqukE",
      "contentText": "> Câu hỏi của bài: **làm sao để danh sách dự án công nghệ không biến thành danh sách đồ chơi?**\n\nHọc xong bài này, bạn vẽ lộ trình công nghệ một trang và lập bảng rủi ro có người chịu trách nhiệm *(CLO2, CLO5)*.\n\n## 1. Lộ trình ba tầng\n\n**Lộ trình công nghệ** đặt ba tầng lên cùng một trục thời gian: **mục tiêu kinh doanh** ở trên, **thay đổi khách thấy được** ở giữa, **công nghệ và dữ liệu** ở dưới. Quy tắc đọc: từ mỗi ô công nghệ phải vẽ được một mũi tên đi lên. Ô nào không có mũi tên thì bỏ.\n\n| Tầng | Quý 1/2027 | Quý 2/2027 | Nửa cuối 2027 |\n| :--- | :--- | :--- | :--- |\n| Kinh doanh | Nhận ra 40% khách quen | Giờ chờ dưới 5 phút ở 6 quán | Hao hụt còn 5% |\n| Khách thấy | Tích điểm bằng số điện thoại | Đặt trước, lấy ngay | Gói tháng, món luôn còn |\n| Công nghệ | Gom dữ liệu 18 máy tính tiền | Thuê công cụ đặt trước | Dự báo nhu cầu bằng AI |\n\nThứ tự này không đảo được: không có dữ liệu gom chung thì không có dự báo tốt. Nhiều công ty thất bại vì làm ô cuối trước.\n\n> [!EXAMPLE] Ví dụ 4: Ba dòng trong bảng rủi ro\n> **Lộ số điện thoại khách:** khả năng 2, thiệt hại 5, tích 10. Phòng: chỉ quản lý quán được xuất danh sách. Người chịu trách nhiệm: anh Tú, vận hành.\n> **Nhà cung cấp ngừng dịch vụ:** khả năng 2, thiệt hại 4, tích 8. Phòng: sao lưu dữ liệu mỗi tuần, có phiếu giấy dự phòng.\n> **Nhân viên không dùng:** khả năng 4, thiệt hại 4, tích 16. Đây mới là rủi ro lớn nhất. Phòng: cho hai quán thử và góp ý trước, trưởng quán hướng dẫn nhau.\n\n## 2. Những luật số phải biết khi viết chiến lược\n\n- **Luật Bảo vệ dữ liệu cá nhân 91/2025/QH15**, có hiệu lực từ 1/1/2026: thu thập và dùng dữ liệu khách phải có căn cứ, thường là sự đồng ý rõ ràng.\n- **Luật Trí tuệ nhân tạo 134/2025/QH15**, có hiệu lực từ 1/3/2026: quản lý AI theo mức rủi ro.\n- **Luật Dữ liệu 60/2024/QH15** (từ 1/7/2025) và **Luật Chuyển đổi số 148/2025/QH15** (từ 1/7/2026): khung chung về dữ liệu và chuyển đổi số.\n\nĐây là phần giới thiệu để biết cần hỏi gì, không phải tư vấn pháp luật. Khi làm thật, hãy đọc văn bản gốc và hỏi người có chuyên môn.\n\n> [!TIP] Góc nhìn Việt Nam: Biến tuân thủ thành lợi thế\n> Khách ngày càng ngại cho số điện thoại vì bị gọi quảng cáo. Một câu ngắn ở quầy, \"Quán chỉ dùng số này để tích điểm và nhắc đơn, bạn xóa lúc nào cũng được\", vừa đúng tinh thần của luật vừa làm khách yên tâm. Với chuỗi nhỏ, sự đáng tin là thứ khác biệt không tốn tiền.\n\n> [!WARNING] Lỗi hay gặp: Lộ trình không có người và tiền\n> Một lộ trình đẹp mà không ghi ai làm, bao nhiêu tiền và dừng khi nào chỉ là tranh treo tường. Mỗi ô nên có một tên người và một con số.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Một shop hoa có 1 cửa hàng và 30 đơn mỗi ngày được chào bán \"giải pháp dữ liệu lớn\". Bạn khuyên gì?\n2. Chi phí nguyên liệu 6 tỷ đồng một năm, hao hụt 10%. Công cụ giá 90 triệu đồng một năm hứa giảm hao hụt còn 7%. Lợi ích ròng là bao nhiêu?\n3. Vẽ lộ trình ba tầng trong hai quý cho một dịch vụ của trường bạn.\n\n*Đáp án: 1) Chưa cần: 30 đơn mỗi ngày nằm gọn trong một bảng tính. 2) Tiết kiệm 180 triệu đồng, trừ 90 triệu đồng còn 90 triệu đồng; hòa vốn khi hao hụt giảm 1,5 điểm phần trăm. 3) Kiểm tra: mỗi ô công nghệ có mũi tên lên một mục tiêu không.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n\n- [Luật Bảo vệ dữ liệu cá nhân số 91/2025/QH15, toàn văn](https://thuvienphapluat.vn/van-ban/Bo-may-hanh-chinh/Luat-Bao-ve-du-lieu-ca-nhan-2025-so-91-2025-QH15-625628.aspx)\n- [Luật Trí tuệ nhân tạo số 134/2025/QH15, toàn văn](https://thuvienphapluat.vn/van-ban/Cong-nghe-thong-tin/Luat-Tri-tue-nhan-tao-2025-so-134-2025-QH15-679013.aspx)\n\n> Nguồn: [Luật Bảo vệ dữ liệu cá nhân 91/2025/QH15](https://thuvienphapluat.vn/van-ban/Bo-may-hanh-chinh/Luat-Bao-ve-du-lieu-ca-nhan-2025-so-91-2025-QH15-625628.aspx)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i04_fc",
      "moduleId": "sde_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Công nghệ số và chiến lược (8 thẻ)",
      "summary": "Tám khái niệm.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "sde_fc04_1",
            "front": "Đám mây",
            "back": "Thuê máy và phần mềm theo mức dùng thay vì mua."
          },
          {
            "id": "sde_fc04_2",
            "front": "Blockchain hữu ích khi nào?",
            "back": "Khi nhiều bên cần một sổ chung mà không ai được tin để giữ sổ."
          },
          {
            "id": "sde_fc04_3",
            "front": "Chuỗi giá trị",
            "back": "Chia công ty thành các hoạt động chính và hỗ trợ để xem chi phí và giá trị."
          },
          {
            "id": "sde_fc04_4",
            "front": "Điểm hòa vốn của một dự án số",
            "back": "Mức cải thiện tối thiểu để lợi ích bằng chi phí."
          },
          {
            "id": "sde_fc04_5",
            "front": "Tổng chi phí sở hữu",
            "back": "Giá ban đầu cộng bảo trì, đào tạo, vận hành trong nhiều năm."
          },
          {
            "id": "sde_fc04_6",
            "front": "Khi nào nên tự làm?",
            "back": "Khi công nghệ là cốt lõi của khác biệt và không ai bán sẵn."
          },
          {
            "id": "sde_fc04_7",
            "front": "Lộ trình ba tầng",
            "back": "Mục tiêu kinh doanh, thay đổi khách thấy, công nghệ và dữ liệu."
          },
          {
            "id": "sde_fc04_8",
            "front": "Điểm rủi ro",
            "back": "Khả năng xảy ra nhân mức thiệt hại."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i04_quiz",
      "moduleId": "sde_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Công nghệ số (9 câu • 14 phút)",
      "summary": "Chín câu, có bốn câu tình huống hoặc tính toán.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "sde_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Thuê hạ tầng đám mây theo tháng làm thay đổi loại chi phí nào?",
            "options": [
              {
                "id": "a",
                "text": "Lương thành thưởng"
              },
              {
                "id": "b",
                "text": "Chi đầu tư thành chi phí hoạt động"
              },
              {
                "id": "c",
                "text": "Thuế thành phí"
              },
              {
                "id": "d",
                "text": "Doanh thu thành lợi nhuận"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Không còn mua máy chủ một lần mà trả dần theo mức dùng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "sde_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong chuỗi giá trị, hoạt động nào là hoạt động hỗ trợ?",
            "options": [
              {
                "id": "a",
                "text": "Quản lý nhân sự"
              },
              {
                "id": "b",
                "text": "Pha chế đồ uống"
              },
              {
                "id": "c",
                "text": "Giao hàng đến khách"
              },
              {
                "id": "d",
                "text": "Chăm sóc sau bán"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ba hoạt động còn lại đi thẳng từ đầu vào đến khách nên là hoạt động chính.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "sde_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Quy tắc đọc một lộ trình công nghệ ba tầng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Công nghệ đắt nhất đặt ở đầu"
              },
              {
                "id": "b",
                "text": "Mỗi quý phải có công nghệ mới"
              },
              {
                "id": "c",
                "text": "Mỗi ô công nghệ phải nối lên được một mục tiêu kinh doanh"
              },
              {
                "id": "d",
                "text": "Phòng công nghệ tự quyết hết"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Ô không có mũi tên đi lên là dự án không phục vụ chiến lược.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "sde_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Một công ty tự giữ toàn bộ hồ sơ kho của mình và không chia sẻ với ai. Vì sao blockchain ít có ích?",
            "options": [
              {
                "id": "a",
                "text": "Vì kho không dùng điện"
              },
              {
                "id": "b",
                "text": "Vì blockchain chỉ dùng cho tiền"
              },
              {
                "id": "c",
                "text": "Vì dữ liệu kho luôn sai"
              },
              {
                "id": "d",
                "text": "Vì không có nhiều bên cần tin nhau qua một sổ chung"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Một cơ sở dữ liệu thường rẻ và nhanh hơn khi chỉ có một người giữ sổ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "sde_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao dùng cùng một công cụ AI như đối thủ chưa tạo lợi thế?",
            "options": [
              {
                "id": "a",
                "text": "Vì AI luôn cho kết quả sai"
              },
              {
                "id": "b",
                "text": "Vì nó không hiếm; khác biệt nằm ở dữ liệu riêng, quy trình và con người"
              },
              {
                "id": "c",
                "text": "Vì AI chỉ hợp với công ty lớn"
              },
              {
                "id": "d",
                "text": "Vì khách hàng không thích AI"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Theo VRIO, thứ ai cũng mua được chỉ cho ta sự ngang bằng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "sde_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Ba rủi ro có khả năng và thiệt hại lần lượt là 2 và 5, 4 và 4, 3 và 3. Nên xử lý rủi ro nào trước?",
            "options": [
              {
                "id": "a",
                "text": "Rủi ro 2 và 5"
              },
              {
                "id": "b",
                "text": "Rủi ro 3 và 3"
              },
              {
                "id": "c",
                "text": "Rủi ro 4 và 4"
              },
              {
                "id": "d",
                "text": "Cả ba như nhau"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tích lần lượt là 10, 16 và 9.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "sde_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Tự làm phần mềm tốn 300 triệu đồng ban đầu và 10 triệu mỗi tháng; thuê tốn 20 triệu ban đầu và 15 triệu mỗi tháng. Sau 24 tháng, cách nào rẻ hơn và rẻ hơn bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "Thuê, rẻ hơn 160 triệu đồng"
              },
              {
                "id": "b",
                "text": "Thuê, rẻ hơn 280 triệu đồng"
              },
              {
                "id": "c",
                "text": "Tự làm, rẻ hơn 120 triệu đồng"
              },
              {
                "id": "d",
                "text": "Hai cách bằng nhau"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tự làm: 300 + 240 = 540 triệu. Thuê: 20 + 360 = 380 triệu. Con số 280 chỉ so chi phí ban đầu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "sde_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Nguyên liệu 10 tỷ đồng một năm. Công cụ dự báo giá 150 triệu một năm. Hao hụt phải giảm ít nhất bao nhiêu điểm phần trăm để hòa vốn?",
            "options": [
              {
                "id": "a",
                "text": "0,15"
              },
              {
                "id": "b",
                "text": "15"
              },
              {
                "id": "c",
                "text": "3,0"
              },
              {
                "id": "d",
                "text": "1,5"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "150 triệu chia cho 10.000 triệu bằng 1,5%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "sde_q04_9",
            "type": "SINGLE_CHOICE",
            "content": "Công ty bán lẻ muốn tải danh sách khách có số điện thoại lên một công cụ AI miễn phí để phân tích. Phản biện nào quan trọng nhất?",
            "options": [
              {
                "id": "a",
                "text": "Công cụ có giao diện tiếng Việt không?"
              },
              {
                "id": "b",
                "text": "Khách đã đồng ý cho mục đích này chưa, và có thể xóa số điện thoại trước khi phân tích không?"
              },
              {
                "id": "c",
                "text": "Danh sách nên xếp theo tên hay theo ngày?"
              },
              {
                "id": "d",
                "text": "Có thể tải lên nhanh hơn bằng mạng nào?"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Số điện thoại là dữ liệu cá nhân, cần căn cứ để xử lý; phần lớn phân tích không cần đến nó.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i05_model",
      "moduleId": "sde_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Mô hình kinh doanh truyền thống và số",
      "summary": "Chín ô của Business Model Canvas, điều gì đổi khi chuyển sang số, và kinh tế đơn vị.",
      "externalUrl": "https://www.youtube.com/watch?v=Glj7_9IxEqs",
      "contentText": "> Câu hỏi của bài: **cùng bán cà phê, tại sao hai công ty lại có hai mô hình kinh doanh khác hẳn nhau?**\n\nHọc xong bài này, bạn vẽ mô hình kinh doanh trên một trang và chỉ ra ô nào đổi khi chuyển sang số *(CLO1, CLO4)*.\n\n## 1. Mô hình kinh doanh trả lời bốn câu hỏi\n\n**Mô hình kinh doanh** mô tả cách công ty tạo ra giá trị, đưa đến khách và giữ lại một phần thành tiền. Business Model Canvas chia nó thành chín ô, gom lại thành bốn câu hỏi:\n\n- **Cho ai và cho cái gì?** Nhóm khách, giá trị đề xuất.\n- **Đến với khách bằng cách nào?** Kênh, quan hệ khách hàng.\n- **Làm ra bằng gì?** Hoạt động chính, nguồn lực chính, đối tác.\n- **Tiền vào, tiền ra thế nào?** Dòng doanh thu, cơ cấu chi phí.\n\n## 2. Điều gì đổi khi chuyển sang số?\n\n| Ô | Truyền thống | Số |\n| :--- | :--- | :--- |\n| Giá trị | Một sản phẩm giống nhau cho mọi người | Trải nghiệm theo từng người, luôn cập nhật |\n| Quan hệ | Kết thúc khi khách trả tiền | Bắt đầu khi khách trả tiền |\n| Doanh thu | Bán từng món | Thuê bao, hoa hồng, quảng cáo, dữ liệu |\n| Chi phí thêm một khách | Đáng kể | Gần bằng không với phần mềm, nhưng vẫn cao với hàng thật |\n| Nguồn lực | Nhà xưởng, mặt bằng | Dữ liệu, cộng đồng, phần mềm |\n\nDòng \"chi phí thêm một khách\" rất quan trọng. Ứng dụng nhạc phục vụ thêm một triệu người gần như miễn phí. Quán cà phê có thêm một khách vẫn tốn hạt, sữa, công pha. Chép mô hình của công ty phần mềm sang ngành có hàng thật là nguồn gốc của nhiều thất bại.\n\n## 3. Kinh tế đơn vị: mỗi khách lãi hay lỗ?\n\nTrước khi nghĩ đến quy mô, hãy tính lãi trên **một đơn vị**: một đơn hàng, một khách, một thuê bao. Nếu mỗi đơn vị lỗ, càng lớn càng lỗ.\n\n> [!EXAMPLE] Ví dụ 1: Một ly cà phê của Sương Mai\n> **Giá bán:** 45.000 đồng.\n> **Chi phí biến đổi:** hạt, sữa, ly và ống hút, khoảng 15.000 đồng.\n> **Phần đóng góp:** 30.000 đồng mỗi ly, dùng để trả lương, thuê nhà rồi mới đến lãi.\n> **Quán cần bao nhiêu ly?** Nếu chi phí cố định của một quán là 135 triệu đồng một tháng thì hòa vốn ở 4.500 ly, tức 150 ly mỗi ngày.\n\n> [!TIP] Góc nhìn Việt Nam: Người Việt trả tiền thế nào?\n> Theo Metric, doanh số trên các sàn thương mại điện tử lớn tại Việt Nam đạt khoảng 442.000 tỷ đồng trong 9 tháng đầu năm 2026, tăng 44,47%, trong khi sản lượng chỉ tăng 12,46%. Giá trị mỗi món đang tăng: khách sẵn sàng mua món đắt hơn trên mạng. Mô hình số ở Việt Nam không còn đồng nghĩa với hàng rẻ.\n\n> [!WARNING] Lỗi hay gặp: Nhầm mô hình kinh doanh với chiến lược\n> Mô hình mô tả cỗ máy chạy ra sao. Chiến lược nói vì sao cỗ máy của ta thắng cỗ máy khác. Hai chuỗi có thể có cùng một canvas mà một bên phá sản, một bên dẫn đầu.\n\n> Nguồn: [Người Quan Sát, dẫn số liệu Metric, 29/10/2026](https://nguoiquansat.vn/nguoi-viet-chi-gan-442-000-ty-mua-hang-tren-4-san-tmdt-tiktok-shop-ap-sat-shopee-voi-khoang-cach-gan-2-324946.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i05_freemium",
      "moduleId": "sde_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Freemium, cho không để bán được",
      "summary": "Freemium sống nhờ đâu, cách tính tỷ lệ chuyển đổi hòa vốn, và khi nào không nên dùng.",
      "externalUrl": "https://www.youtube.com/watch?v=GpFKGFJwpYc",
      "contentText": "> Câu hỏi của bài: **phần lớn người dùng không trả đồng nào. Vậy công ty sống bằng gì?**\n\nHọc xong bài này, bạn tính được tỷ lệ chuyển đổi hòa vốn và quyết định ranh giới giữa bản miễn phí và bản trả tiền *(CLO2, CLO4)*.\n\n## 1. Freemium hoạt động ra sao?\n\n**Freemium** cho dùng bản cơ bản miễn phí mãi mãi và thu tiền bản nâng cao. Khác với **dùng thử**, vốn chỉ miễn phí trong vài ngày. Người dùng miễn phí không phải gánh nặng nếu họ mang lại ít nhất một trong ba điều: giới thiệu người mới, xem quảng cáo, hoặc làm sản phẩm tốt hơn bằng dữ liệu và nội dung.\n\nBốn điều kiện để dùng freemium:\n\n1. Phục vụ thêm một người gần như không tốn tiền.\n2. Thị trường đủ lớn để vài phần trăm đã là nhiều.\n3. Bản miễn phí đủ tốt để giữ người dùng.\n4. Bản trả tiền giải quyết một nhu cầu xuất hiện **khi đã dùng nhiều**.\n\n> [!EXAMPLE] Ví dụ 2: Ứng dụng ghi chú SổNhanh (hư cấu)\n> **Người dùng:** 50.000 người. Mỗi người tốn 1.500 đồng một tháng tiền máy chủ và hỗ trợ, tổng 75 triệu đồng.\n> **Bản trả tiền:** 59.000 đồng một tháng.\n> **Nếu 3% trả tiền:** 1.500 người, thu 88,5 triệu đồng, dư 13,5 triệu đồng.\n> **Hòa vốn:** 75 triệu chia cho 59.000 đồng được khoảng 1.271 người, tức **2,54%**. Chỉ cần tỷ lệ trả tiền tụt từ 3% xuống 2,5% là lỗ.\n\n## 2. Hai công ty, hai tỷ lệ\n\n| | Spotify | Duolingo |\n| :--- | :--- | :--- |\n| Kỳ báo cáo | Quý 3/2026 | Quý 3/2026 |\n| Người dùng mỗi tháng | 788 triệu | 153,1 triệu |\n| Người trả tiền | 306 triệu | 13,1 triệu |\n| Tỷ lệ trả tiền | 38,8% | 8,6% |\n\nTỷ lệ của Spotify rất cao vì bản miễn phí bị quảng cáo chen vào và hạn chế. Duolingo để bản miễn phí tốt hơn; công ty nói năm nay ưu tiên dạy tốt hơn và tăng người dùng. Không có tỷ lệ \"đúng\" chung; có tỷ lệ **đủ nuôi chi phí** và một lựa chọn về việc muốn lớn nhanh hay thu tiền sớm.\n\n> [!TIP] Góc nhìn Việt Nam: Khách Việt quen dùng miễn phí thì sao?\n> Với nhiều ứng dụng Việt, rào cản không chỉ là giá mà còn là cách thu: thẻ quốc tế không phổ biến bằng ví điện tử và chuyển khoản. Gói nhỏ theo tuần, trả bằng ví, thường dễ quyết định hơn gói năm. Hãy thử cách thu tiền trước khi kết luận \"người Việt không chịu trả\".\n\n> [!WARNING] Lỗi hay gặp: Áp freemium cho hàng thật\n> \"Cà phê miễn phí, trả tiền cho cà phê ngon\" tốn 15.000 đồng mỗi người mỗi ly. Với hàng thật, thứ nên cho không là **dịch vụ số** đi kèm: đặt trước, tích điểm, nhắc món quen.\n\n> Nguồn: [Duolingo, thư gửi cổ đông quý 3/2026](https://www.sec.gov/Archives/edgar/data/0001562088/000162828026069474/q3fy26duolingo9-30x26share.htm)",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i05_platform",
      "moduleId": "sde_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Nền tảng và hiệu ứng mạng lưới",
      "summary": "Nền tảng khác đường ống thế nào, vì sao người thắng thường thắng lớn, và bài toán con gà quả trứng.",
      "externalUrl": "https://www.youtube.com/watch?v=_mCSBjWjvW4",
      "contentText": "> Câu hỏi của bài: **một công ty không sở hữu xe, không nấu ăn, vẫn thu tiền từ hàng triệu chuyến xe và bữa ăn. Bằng cách nào?**\n\nHọc xong bài này, bạn phân tích hiệu ứng mạng lưới của một nền tảng và cách nó khởi động hai phía *(CLO2, CLO4)*.\n\n## 1. Đường ống và nền tảng\n\nDoanh nghiệp **đường ống** làm ra sản phẩm rồi đẩy đến khách: nông hộ, xưởng, quán, người uống. **Nền tảng** không làm ra sản phẩm chính mà tạo chỗ cho hai hay nhiều nhóm gặp và giao dịch với nhau, đặt luật chơi và thu phí. Tài sản lớn nhất của nó là **những người tham gia**, những người mà nó không sở hữu.\n\n## 2. Hiệu ứng mạng lưới\n\nMột nền tảng có **hiệu ứng mạng lưới** khi mỗi người mới làm nó có ích hơn cho người khác.\n\n- **Cùng phía:** thêm bạn bè dùng ứng dụng chat thì ứng dụng có ích hơn với bạn.\n- **Khác phía:** thêm quán ăn thì khách thích hơn, thêm khách thì quán muốn vào.\n- **Tiêu cực:** thêm quá nhiều tài xế thì mỗi người ít khách đi; thêm tin rác thì ai cũng rời.\n\n> [!EXAMPLE] Ví dụ 3: Vì sao gấp đôi người dùng mà giá trị tăng hơn gấp đôi?\n> **Đếm số cặp có thể liên lạc:** với n người, số cặp là n nhân (n trừ 1) chia 2.\n> **10 người:** 45 cặp. **20 người:** 190 cặp. Người dùng gấp 2, số cặp gấp hơn 4 lần.\n> **Đừng hiểu quá:** không phải cặp nào cũng có giá trị. Khách ở Huế không được lợi gì khi có thêm quán ở Cần Thơ. Hiệu ứng mạng lưới của giao đồ ăn chủ yếu mang tính **địa phương**.\n\n## 3. Con gà hay quả trứng?\n\nKhách chỉ vào khi có quán, quán chỉ vào khi có khách. Có bốn cách khởi động thường gặp:\n\n1. **Bắt đầu rất hẹp:** một trường đại học, một quận.\n2. **Trợ giá một phía:** miễn phí hoa hồng cho quán, giảm giá cho khách.\n3. **Tạo ích lợi cho một phía trước:** cho quán phần mềm quản lý miễn phí, có khách sau.\n4. **Tự đóng một phía:** ban đầu tự giao hàng, sau mới mở cho tài xế.\n\nTrợ giá là con dao hai lưỡi: khi ngừng trợ giá mà người dùng bỏ đi, thứ bạn có là một đợt giảm giá, không phải mạng lưới.\n\n> [!TIP] Góc nhìn Việt Nam: Giữ một mạng lưới vẫn tốn tiền\n> Quý 3/2026, Grab có 57 triệu người giao dịch mỗi tháng và tổng giá trị giao dịch theo yêu cầu 6,8 tỷ đô la Mỹ, tăng 18%. Khoản ưu đãi cho dịch vụ theo yêu cầu vẫn bằng 10,7% giá trị giao dịch, và lợi nhuận kỳ này là 18 triệu đô la Mỹ. Sau nhiều năm, nền tảng dẫn đầu vẫn phải chi để giữ cả hai phía. Một chuỗi nhỏ muốn \"làm nền tảng\" nên nhìn kỹ những con số này.\n\n> [!WARNING] Lỗi hay gặp: Gọi mọi ứng dụng là nền tảng\n> Ứng dụng đặt cà phê của một chuỗi chỉ có một người bán. Đó là kênh bán hàng số, không phải nền tảng. Phép thử: có hai nhóm **bên ngoài** đang giao dịch với nhau qua nó không?\n\n> Nguồn: [Grab, kết quả quý 3/2026](https://www.grab.com/sg/press/others/grab-reports-third-quarter-2026-results-raises-full-year-guidance/)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i05_subscription",
      "moduleId": "sde_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.4: Thuê bao và hệ sinh thái",
      "summary": "CAC, LTV, tỷ lệ rời bỏ; cái bẫy khách cũ mua gói mới; và cách chọn chỗ đứng trong hệ sinh thái.",
      "externalUrl": "https://www.youtube.com/watch?v=CHTmKQI5-Gk",
      "contentText": "> Câu hỏi của bài: **gói cà phê tháng bán rất chạy, nhưng lợi nhuận không tăng. Vì sao?**\n\nHọc xong bài này, bạn tính LTV, CAC, thời gian hoàn vốn và phần đóng góp **tăng thêm** thật sự của một gói thuê bao *(CLO2, CLO3, CLO4)*.\n\n## 1. Ba con số của mô hình thuê bao\n\n- **CAC**: chi phí để có một khách mới, gồm quảng cáo, quà tặng, công tư vấn.\n- **Tỷ lệ rời bỏ** (churn): phần trăm khách ngừng mua mỗi tháng. Thời gian ở lại trung bình bằng 1 chia tỷ lệ rời bỏ.\n- **LTV**: tổng phần đóng góp một khách mang lại trong suốt thời gian ở lại.\n\n$$LTV = \\frac{m}{c}$$\n\nTrong đó m là phần đóng góp mỗi tháng của một khách, c là tỷ lệ rời bỏ mỗi tháng.\n\n> [!EXAMPLE] Ví dụ 4: Gói tháng của Sương Mai trông rất đẹp\n> **Gói:** 299.000 đồng một tháng cho tối đa 10 ly. Trung bình khách uống 8 ly.\n> **Đóng góp:** 299.000 trừ 8 × 15.000 bằng **179.000 đồng** mỗi tháng.\n> **Rời bỏ 10% mỗi tháng:** khách ở lại trung bình 10 tháng. LTV = **1.790.000 đồng**.\n> **CAC 300.000 đồng:** tỷ lệ LTV trên CAC gần bằng 6, hoàn vốn sau khoảng 1,7 tháng. Trên giấy đây là mô hình tuyệt vời.\n\n## 2. Cái bẫy: khách cũ mua gói mới\n\nGiờ hỏi: ai mua gói này? Phần lớn là **khách quen**, vốn đã uống 5 ly mỗi tháng với giá lẻ. Trước đây mỗi người đóng góp 5 × 30.000 = 150.000 đồng. Mua gói rồi họ đóng góp 179.000 đồng. Phần **tăng thêm** chỉ là 29.000 đồng một tháng.\n\n> [!EXAMPLE] Ví dụ 5: Tính lại bằng phần tăng thêm\n> **LTV tăng thêm từ khách cũ:** 29.000 chia 0,10 bằng 290.000 đồng, **thấp hơn** CAC 300.000 đồng. Tặng quà để khách quen mua gói là lỗ.\n> **Khách uống 9 ly giá lẻ mỗi tháng:** trước đây đóng góp 270.000 đồng. Bán gói cho họ, quán mất gần 100.000 đồng mỗi tháng.\n> **Quyết định:** chỉ mời khách uống từ 2 đến 4 ly mỗi tháng và khách mới; không quảng cáo gói cho người đang uống hằng ngày.\n\nCon số chính xác ở dòng thứ hai còn cao hơn một chút: người này vẫn uống 9 ly nên gói chỉ còn đóng góp 164.000 đồng, quán mất 106.000 đồng. Bài học chung: với mọi mô hình mới, hãy hỏi **tiền này có phải tiền mới không**.\n\n## 3. Hệ sinh thái: chọn chỗ đứng\n\n**Hệ sinh thái** là nhóm công ty cùng tạo ra một giá trị mà không ai làm nổi một mình: thanh toán, giao hàng, bán hàng, chăm sóc. Có hai vai: **người dẫn nhịp** đặt luật và gánh rủi ro lớn; **người tham gia** đi nhanh nhưng phụ thuộc. Với công ty nhỏ, làm người tham gia khôn ngoan thường tốt hơn mơ làm người dẫn nhịp.\n\nBa câu hỏi trước khi vào một hệ sinh thái: ta có giữ được **dữ liệu khách** không; nếu luật chơi đổi, ta còn **kênh khác** không; và ta mang đến điều gì để họ **cần** mình?\n\n> [!TIP] Góc nhìn Việt Nam: Thuê bao cần cả bộ phận giữ khách\n> Spotify quý 3/2026 có 306 triệu thuê bao trả tiền và biên lợi nhuận gộp 33,0%. Khoảng 90% doanh thu đến từ thuê bao, phần còn lại từ quảng cáo. Mô hình này sống nhờ mỗi tháng người dùng vẫn thấy đáng tiền. Trung tâm ngoại ngữ, phòng tập hay chuỗi cà phê trong nước khi bán gói cũng vậy: hãy giao cho một người theo dõi ai đã hai tuần không quay lại.\n\n> [!WARNING] Lỗi hay gặp: Sống nhờ khách quên hủy\n> Giấu nút hủy hoặc tự gia hạn không báo trước làm doanh thu đẹp trong vài quý, rồi mất lòng tin và gặp rắc rối về quyền của người tiêu dùng. Hãy để việc hủy dễ như việc đăng ký; tỷ lệ rời bỏ thật mới cho bạn biết sản phẩm tốt đến đâu.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Một ứng dụng có 20.000 người dùng, mỗi người tốn 2.000 đồng một tháng, gói trả tiền 50.000 đồng. Tỷ lệ trả tiền hòa vốn là bao nhiêu?\n2. Phòng tập có đóng góp 200.000 đồng mỗi hội viên mỗi tháng, rời bỏ 20%, CAC 600.000 đồng. Tính LTV, tỷ lệ LTV trên CAC và nhận xét.\n3. Phân loại: ứng dụng ngân hàng của một ngân hàng; chợ đồ cũ trực tuyến; trang web bán sách của một nhà xuất bản. Cái nào là nền tảng?\n\n*Đáp án: 1) 800 người, tức 4%. 2) LTV 1.000.000 đồng, tỷ lệ khoảng 1,67, khá mỏng; giảm rời bỏ xuống 10% thì tỷ lệ gấp đôi mà không tốn thêm quảng cáo. 3) Chỉ chợ đồ cũ, vì có hai nhóm bên ngoài giao dịch với nhau.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n\n- [Spotify: báo cáo kết quả quý 3/2026 (tiếng Anh)](https://newsroom.spotify.com/2026-10-22/spotify-q3-2026-earnings/)\n- [Grab: báo cáo kết quả quý 3/2026 (tiếng Anh)](https://www.grab.com/sg/press/others/grab-reports-third-quarter-2026-results-raises-full-year-guidance/)\n\n> Nguồn: [Spotify, kết quả quý 3/2026](https://newsroom.spotify.com/2026-10-22/spotify-q3-2026-earnings/)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i05_fc",
      "moduleId": "sde_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Mô hình kinh doanh số (9 thẻ)",
      "summary": "Chín khái niệm.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "sde_fc05_1",
            "front": "Mô hình kinh doanh",
            "back": "Cách tạo giá trị, đưa đến khách và giữ lại một phần thành tiền."
          },
          {
            "id": "sde_fc05_2",
            "front": "Phần đóng góp",
            "back": "Giá bán trừ chi phí biến đổi của một đơn vị."
          },
          {
            "id": "sde_fc05_3",
            "front": "Freemium",
            "back": "Bản cơ bản miễn phí mãi, thu tiền bản nâng cao."
          },
          {
            "id": "sde_fc05_4",
            "front": "Nền tảng",
            "back": "Nơi hai nhóm bên ngoài giao dịch với nhau theo luật của người vận hành."
          },
          {
            "id": "sde_fc05_5",
            "front": "Hiệu ứng mạng lưới khác phía",
            "back": "Thêm người ở phía này làm phía kia thấy có ích hơn."
          },
          {
            "id": "sde_fc05_6",
            "front": "CAC",
            "back": "Chi phí để có một khách hàng mới."
          },
          {
            "id": "sde_fc05_7",
            "front": "LTV",
            "back": "Đóng góp mỗi tháng chia cho tỷ lệ rời bỏ mỗi tháng."
          },
          {
            "id": "sde_fc05_8",
            "front": "Khách cũ mua gói mới",
            "back": "Chỉ tính phần đóng góp tăng thêm, không tính cả gói."
          },
          {
            "id": "sde_fc05_9",
            "front": "Người dẫn nhịp hệ sinh thái",
            "back": "Đặt luật chơi, kết nối các bên và gánh rủi ro lớn nhất."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i05_quiz",
      "moduleId": "sde_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Chiến lược kinh doanh số (10 câu • 15 phút)",
      "summary": "Mười câu, có bốn câu tính toán hoặc tình huống.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "sde_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Freemium khác dùng thử miễn phí ở điểm nào?",
            "options": [
              {
                "id": "a",
                "text": "Người dùng phải trả tiền ngay ngày đầu"
              },
              {
                "id": "b",
                "text": "Chỉ dành cho công ty phần mềm lớn"
              },
              {
                "id": "c",
                "text": "Bản cơ bản miễn phí không giới hạn thời gian"
              },
              {
                "id": "d",
                "text": "Không bao giờ có bản trả tiền"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Dùng thử hết hạn sau vài ngày; freemium giữ bản cơ bản và bán bản nâng cao.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "sde_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Dấu hiệu nào cho biết một mô hình là nền tảng?",
            "options": [
              {
                "id": "a",
                "text": "Hai nhóm bên ngoài giao dịch với nhau qua nó"
              },
              {
                "id": "b",
                "text": "Có ứng dụng trên điện thoại"
              },
              {
                "id": "c",
                "text": "Có nhiều nhân viên kỹ thuật"
              },
              {
                "id": "d",
                "text": "Bán hàng trên mạng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ứng dụng và bán hàng qua mạng chỉ là kênh; công ty tự bán hàng của mình vẫn là đường ống.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "sde_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Tỷ lệ rời bỏ 5% mỗi tháng thì khách ở lại trung bình bao lâu?",
            "options": [
              {
                "id": "a",
                "text": "5 tháng"
              },
              {
                "id": "b",
                "text": "20 tháng"
              },
              {
                "id": "c",
                "text": "12 tháng"
              },
              {
                "id": "d",
                "text": "50 tháng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "1 chia 0,05 bằng 20.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "sde_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao freemium hợp với phần mềm hơn là đồ uống?",
            "options": [
              {
                "id": "a",
                "text": "Phần mềm luôn đắt hơn đồ uống"
              },
              {
                "id": "b",
                "text": "Người uống cà phê không dùng điện thoại"
              },
              {
                "id": "c",
                "text": "Luật cấm tặng đồ uống"
              },
              {
                "id": "d",
                "text": "Phục vụ thêm một người dùng phần mềm gần như không tốn thêm chi phí"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mỗi ly cho không đều tốn nguyên liệu, nên người dùng miễn phí trở thành gánh nặng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "sde_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Một sàn ngừng trợ giá và phần lớn người dùng rời đi ngay. Điều đó cho thấy gì?",
            "options": [
              {
                "id": "a",
                "text": "Hiệu ứng mạng lưới quá mạnh"
              },
              {
                "id": "b",
                "text": "Sàn có quá nhiều người bán giỏi"
              },
              {
                "id": "c",
                "text": "Khách không thích mua trên mạng"
              },
              {
                "id": "d",
                "text": "Người dùng đến vì giảm giá, hiệu ứng mạng lưới chưa hình thành"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nếu mạng lưới có giá trị thật, người dùng vẫn ở lại vì những người khác ở đó.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "sde_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao chỉ nhìn tỷ lệ LTV trên CAC có thể đánh lừa ta khi bán gói cho khách quen?",
            "options": [
              {
                "id": "a",
                "text": "Vì khách quen không bao giờ rời bỏ"
              },
              {
                "id": "b",
                "text": "Vì CAC luôn bằng không"
              },
              {
                "id": "c",
                "text": "Vì phần lớn tiền của gói thay cho khoản họ vốn đã chi"
              },
              {
                "id": "d",
                "text": "Vì LTV chỉ dùng cho phần mềm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Phải so phần đóng góp tăng thêm với chi phí, chứ không so cả gói.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "sde_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Ứng dụng có 40.000 người dùng, mỗi người tốn 1.000 đồng một tháng; gói trả tiền 80.000 đồng. Tỷ lệ trả tiền hòa vốn là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "1,25%"
              },
              {
                "id": "b",
                "text": "0,5%"
              },
              {
                "id": "c",
                "text": "2,5%"
              },
              {
                "id": "d",
                "text": "8%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chi phí 40 triệu, chia cho 80.000 đồng được 500 người, bằng 1,25% của 40.000.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "sde_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Gói thuê bao đóng góp 120.000 đồng mỗi tháng, rời bỏ 8% mỗi tháng, CAC 500.000 đồng. Tỷ lệ LTV trên CAC là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "1,5"
              },
              {
                "id": "b",
                "text": "3,0"
              },
              {
                "id": "c",
                "text": "0,24"
              },
              {
                "id": "d",
                "text": "4,2"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "LTV = 120.000 chia 0,08 = 1.500.000 đồng; chia cho 500.000 được 3,0.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "sde_q05_9",
            "type": "SINGLE_CHOICE",
            "content": "Muốn mở chợ trực tuyến cho sinh viên trao đổi giáo trình cũ, ngân sách rất nhỏ. Cách khởi động nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Mở cả nước cùng một ngày"
              },
              {
                "id": "b",
                "text": "Chờ đủ 10.000 người bán rồi mới ra mắt"
              },
              {
                "id": "c",
                "text": "Bắt đầu ở một trường, tự gom trước 200 cuốn để người mua có hàng xem"
              },
              {
                "id": "d",
                "text": "Thu phí cao của người bán ngay từ đầu"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thu hẹp phạm vi và tự đóng một phía giúp vượt bài toán con gà quả trứng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "sde_q05_10",
            "type": "SINGLE_CHOICE",
            "content": "Khách uống 6 ly lẻ mỗi tháng, đóng góp 30.000 đồng mỗi ly. Họ mua gói 299.000 đồng và uống 9 ly, mỗi ly tốn 15.000 đồng. Quán được hay mất?",
            "options": [
              {
                "id": "a",
                "text": "Được 164.000 đồng mỗi tháng"
              },
              {
                "id": "b",
                "text": "Được 119.000 đồng mỗi tháng"
              },
              {
                "id": "c",
                "text": "Không đổi"
              },
              {
                "id": "d",
                "text": "Mất 16.000 đồng mỗi tháng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Trước: 6 × 30.000 = 180.000 đồng. Sau: 299.000 trừ 135.000 = 164.000 đồng. Chênh lệch là âm 16.000 đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i06_types",
      "moduleId": "sde_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Đổi mới sáng tạo có mấy loại?",
      "summary": "Đổi mới khác phát minh, bốn đối tượng đổi mới, ba mức độ, và hiểu đúng chữ \"đột phá\" của Christensen.",
      "externalUrl": "https://www.youtube.com/watch?v=X1OZh5za9uo",
      "contentText": "> Câu hỏi của bài: **một ý tưởng hay chưa ai làm có phải là đổi mới sáng tạo không?**\n\nHọc xong bài này, bạn phân loại một đổi mới theo đối tượng và mức độ, và dùng đúng từ \"đột phá\" *(CLO1, CLO5)*.\n\n## 1. Ý tưởng, phát minh, đổi mới\n\n**Phát minh** là tạo ra điều mới. **Đổi mới sáng tạo** là đưa điều mới vào sử dụng và tạo ra giá trị. Vì vậy một phát minh nằm trong ngăn kéo chưa phải là đổi mới, còn một cách xếp hàng mới ở quán cà phê, nếu giúp khách chờ ít hơn, lại là đổi mới dù không có công nghệ nào.\n\n## 2. Đổi mới cái gì?\n\n| Đối tượng | Câu hỏi | Ở Sương Mai |\n| :--- | :--- | :--- |\n| **Sản phẩm, dịch vụ** | Bán thứ gì mới hoặc tốt hơn? | Cà phê ủ lạnh từ hạt vụn còn tốt |\n| **Quy trình** | Làm bằng cách nào khác? | Pha theo lô cho đơn đặt trước |\n| **Tổ chức** | Phân quyền và phối hợp ra sao? | Nhóm 5 người tự quyết khoản dưới 20 triệu đồng |\n| **Mô hình kinh doanh** | Kiếm tiền theo cách nào khác? | Gói tháng thay vì bán từng ly |\n\nĐổi mới sản phẩm dễ thấy nhất nhưng cũng dễ bị chép nhất. Đổi mới quy trình và tổ chức ít hào nhoáng, đối thủ khó nhìn thấy, nên thường bền hơn.\n\n## 3. Đổi mới đến mức nào?\n\n- **Cải tiến dần:** làm tốt hơn thứ đang có. Rủi ro thấp, chiếm phần lớn đổi mới trong thực tế.\n- **Căn bản:** dùng công nghệ hoặc cách làm khác hẳn. Rủi ro cao, có thể mở ra thị trường mới.\n- **Đột phá** (disruptive): không phải \"rất ấn tượng\", mà là một **con đường cạnh tranh** cụ thể.\n\nTheo Clayton Christensen, kẻ đột phá đi vào từ nơi công ty lớn không để ý. **Từ phía dưới:** phục vụ nhóm khách chỉ cần đồ đủ tốt với giá rẻ. **Từ thị trường mới:** phục vụ người trước đây chưa mua được gì. Sản phẩm ban đầu thường kém hơn, tốt dần lên, rồi lấy khách của công ty lớn. Các hãng lớn không phản ứng vì lúc đầu mảng đó lãi quá ít.\n\n> [!EXAMPLE] Ví dụ 1: Cái nào là đột phá theo Christensen?\n> **Máy pha cà phê cao cấp mới, ngon hơn 10%:** cải tiến dần, phục vụ khách tốt nhất hiện có.\n> **Xe cà phê giá rẻ, ban đầu vị kém, dần ngon lên và kéo khách của quán lớn:** đúng con đường đột phá từ phía dưới.\n> **Uber:** hay bị gọi là đột phá, nhưng theo lý thuyết này thì không, vì nó không bắt đầu từ phân khúc thấp hay từ thị trường mới.\n\n> [!TIP] Góc nhìn Việt Nam: Hạng 43 thế giới, mạnh đầu ra, yếu đầu vào\n> Trong Chỉ số Đổi mới sáng tạo toàn cầu 2026, Việt Nam xếp thứ 43 trên 139 nền kinh tế; nhóm đầu ra xếp thứ 35, nhóm đầu vào thứ 54. Việt Nam đứng đầu về tỷ trọng xuất khẩu công nghệ cao, nhưng chỉ thứ 110 về thu từ sở hữu trí tuệ. Nói cách khác, ta sản xuất nhiều hàng công nghệ mà phần ý tưởng thuộc về ta còn ít.\n\n> [!WARNING] Lỗi hay gặp: \"Đột phá\" ở mọi slide\n> Khi mọi thứ đều là đột phá thì từ này hết nghĩa. Trong bài làm, hãy viết rõ: đi vào từ phía dưới hay thị trường mới, ban đầu kém ở điểm nào, và vì sao công ty lớn không phản ứng.\n\n> Nguồn: [VnEconomy, 30/9/2026](https://vneconomy.vn/viet-nam-xep-thu-43-the-gioi-ve-doi-moi-sang-tao.htm)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i06_rd",
      "moduleId": "sde_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: R&D trong chiến lược, tiền và cổng kiểm soát",
      "summary": "Vai trò của R&D, chia danh mục đầu tư, phễu ý tưởng có cổng dừng, và ưu đãi thuế tại Việt Nam.",
      "externalUrl": "https://www.youtube.com/watch?v=RbaihRDNBU4",
      "contentText": "> Câu hỏi của bài: **công ty nhỏ không có phòng thí nghiệm thì làm R&D bằng gì?**\n\nHọc xong bài này, bạn chia được ngân sách đổi mới và đặt cổng dừng cho từng giai đoạn *(CLO2, CLO4)*.\n\n## 1. R&D làm gì cho chiến lược?\n\n**R&D** gồm nghiên cứu (tìm hiểu điều chưa biết) và phát triển (biến hiểu biết thành sản phẩm hoặc quy trình). Trong chiến lược, R&D có ba vai: **giữ** sản phẩm hiện tại khỏi lạc hậu, **mở** sản phẩm mới, và **học** để hiểu công nghệ của người khác nhanh hơn. Vai thứ ba hay bị quên: công ty không tự nghiên cứu gì thì cũng khó nhận ra ý tưởng tốt bên ngoài.\n\nVới công ty nhỏ, R&D có thể là: thử 10 công thức mỗi tháng và ghi chép nghiêm túc, làm đề tài chung với một khoa của trường đại học, hoặc đo xem thay đổi nào làm giảm hao hụt.\n\n## 2. Chia tiền cho ba loại dự án\n\nMột quy tắc kinh nghiệm hay được nhắc là 70, 20, 10: 70% cho cải tiến việc đang làm, 20% cho mở rộng sang việc gần kề, 10% cho ý tưởng mạo hiểm. Đừng coi đó là luật. Điều đáng giữ là **tách riêng ngân sách**, vì nếu để chung, việc khẩn cấp hôm nay luôn nuốt hết tiền của ngày mai.\n\n> [!EXAMPLE] Ví dụ 2: Phễu ý tưởng của Sương Mai trong một năm\n> **Cổng 1, viết một trang:** 40 ý tưởng từ nhân viên và khách. Gần như không tốn tiền. Giữ 10.\n> **Cổng 2, thử nhỏ:** 10 ý tưởng, mỗi ý 5 triệu đồng, hết 50 triệu đồng. Giữ 3.\n> **Cổng 3, chạy ở vài quán:** 3 ý tưởng, mỗi ý 40 triệu đồng, hết 120 triệu đồng. Giữ 1.\n> **Triển khai:** 1 ý tưởng, 150 triệu đồng.\n> **Tổng:** 320 triệu đồng cho một đổi mới thành công. Nếu triển khai ngay cả 10 ý tưởng, chi phí là 1.500 triệu đồng mà phần lớn thất bại.\n\nMỗi cổng cần **điều kiện qua** viết trước, và một người có quyền nói \"dừng\". Dừng 9 trên 10 ý tưởng ở cổng rẻ là phễu đang hoạt động tốt, không phải thất bại.\n\n## 3. Tiền từ đâu? Ưu đãi tại Việt Nam\n\n> [!TIP] Góc nhìn Việt Nam: Quỹ khoa học và công nghệ của doanh nghiệp\n> Theo quy định được báo chí tóm tắt năm 2026, doanh nghiệp có thể trích tối đa 20% thu nhập tính thuế để lập quỹ phát triển khoa học và công nghệ, và được trừ tới 200% chi phí R&D thực tế khi tính thuế thu nhập. Trong khi đó, doanh nghiệp tại TP.HCM có khoảng 8,92 nghìn tỷ đồng trong các quỹ này nhưng mới dùng khoảng 33,8%. Chi cho R&D của cả nước khoảng 0,4% GDP, còn mục tiêu theo Nghị quyết 57 là 2%. Tiền có, thiếu là dự án đủ rõ để chi.\n\n> [!EXAMPLE] Ví dụ 3: Ưu đãi 200% đáng bao nhiêu?\n> **Giả định:** công ty chi 300 triệu đồng cho R&D được công nhận, thuế suất 20%.\n> **Trừ 100%:** giảm thuế 60 triệu đồng. **Trừ 200%:** giảm thuế 120 triệu đồng.\n> **Chi phí thật sau thuế:** 180 triệu đồng thay vì 240 triệu đồng. Điều kiện được công nhận phải hỏi kế toán và cơ quan thuế.\n\n> [!WARNING] Lỗi hay gặp: Đo R&D bằng số tiền đã chi\n> Chi nhiều chưa chắc học nhiều. Hãy theo dõi thêm: số ý tưởng đã thử, số ngày từ ý tưởng đến phép thử đầu tiên, và phần doanh thu đến từ sản phẩm ra mắt trong 3 năm gần nhất.\n\n> Nguồn: [VietNamNet, 23/10/2026](https://vietnamnet.vn/en/more-measures-needed-to-boost-private-investment-in-r-d-2567606.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i06_open",
      "moduleId": "sde_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Chu trình đổi mới và đổi mới mở",
      "summary": "Năm chặng của một đổi mới, câu chuyện P&G tìm ý tưởng bên ngoài, và cách làm đổi mới mở với quy mô nhỏ.",
      "externalUrl": "https://www.youtube.com/watch?v=ere75kFmTng",
      "contentText": "> Câu hỏi của bài: **công ty có 7.500 nhà nghiên cứu giỏi, vì sao vẫn đi tìm ý tưởng của người ngoài?**\n\nHọc xong bài này, bạn mô tả chu trình đổi mới và thiết kế một chương trình đổi mới mở nhỏ *(CLO2, CLO4, CLO5)*.\n\n## 1. Chu trình năm chặng\n\n1. **Tìm vấn đề:** quan sát khách, đọc phàn nàn, đo chỗ tốn kém.\n2. **Tạo ý tưởng:** càng nhiều càng tốt, chưa phê bình vội.\n3. **Chọn và thử:** qua các cổng của phễu ở Bài 6.2.\n4. **Mở rộng:** đào tạo, viết quy trình, đo ở quy mô lớn.\n5. **Học và làm mới:** ghi lại vì sao được, vì sao hỏng, rồi quay về chặng 1.\n\nChặng hay bị bỏ nhất là chặng 5. Không ghi lại thất bại, ba năm sau công ty sẽ thử lại đúng ý tưởng cũ.\n\n## 2. Tình huống P&G: Kết nối và Phát triển\n\nĐầu những năm 2000, P&G nhận ra cách tự nghiên cứu mọi thứ ngày càng đắt mà tăng trưởng chậm. Công ty có khoảng 7.500 nhà nghiên cứu, nhưng ước tính bên ngoài có tới 1,5 triệu nhà khoa học giỏi tương đương trong các lĩnh vực họ quan tâm. Mục tiêu được đặt ra: **một nửa** đổi mới phải có phần đến từ bên ngoài.\n\n| Chỉ số | Trước | Sau vài năm |\n| :--- | :---: | :---: |\n| Đổi mới có phần từ bên ngoài | khoảng 15% | hơn 35% |\n| Chi R&D trên doanh thu | 4,8% | 3,4% |\n| Năng suất R&D | | tăng gần 60% |\n\nSố liệu này do chính lãnh đạo P&G công bố năm 2006, nên hãy đọc như lời kể của người trong cuộc: kết quả có thể còn nhờ nhiều yếu tố khác. Điều đáng học là cách làm: P&G **viết đề bài rất rõ** về nhu cầu của mình, rồi mới đi tìm người giải.\n\n## 3. Đổi mới mở cỡ nhỏ\n\n> [!EXAMPLE] Ví dụ 4: Sương Mai ra đề bài cho sinh viên\n> **Đề bài rõ:** \"Giảm số ly nhựa dùng một lần ở quán gần trường xuống một nửa trong 8 tuần, chi phí không quá 2.000 đồng mỗi ly.\"\n> **Nguồn ý tưởng:** 6 nhóm sinh viên, 2 nhà cung cấp ly, khách quen.\n> **Quyền lợi ghi trước:** nhóm thắng nhận 15 triệu đồng và được ghi tên; Sương Mai được dùng giải pháp, nhóm được giữ quyền công bố.\n> **Kết quả giả định:** cho mượn ly có đặt cọc qua mã QR, bắt nguồn từ một nhóm sinh viên và một nhà cung cấp gặp nhau tại buổi trình bày.\n\n> [!TIP] Góc nhìn Việt Nam: Trường đại học là đối tác gần nhất\n> Trong GII 2026, chỉ số hợp tác giữa đại học và doanh nghiệp của Việt Nam xếp thứ 24 thế giới, cao hơn hẳn hạng chung. Sinh viên có thể bắt đầu từ chính bài tập nhóm của môn này: tìm một cửa hàng gần trường, xin một đề bài thật và mang về ba phương án.\n\n> [!WARNING] Lỗi hay gặp: Kêu gọi \"hãy gửi ý tưởng cho chúng tôi\"\n> Lời kêu gọi chung chung đem về hàng trăm ý tưởng không dùng được và làm người gửi thất vọng. Đổi mới mở cần đề bài hẹp, tiêu chí chấm, thời hạn trả lời, và thỏa thuận ý tưởng thuộc về ai.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Phân loại theo đối tượng: ngân hàng cho mở tài khoản bằng căn cước trên điện thoại; hãng phim bán vé theo tháng; xưởng may đổi cách chia tổ.\n2. Phễu có 60 ý tưởng, giữ 12 để thử với 4 triệu đồng mỗi ý, giữ 2 để chạy thử với 50 triệu đồng mỗi ý, triển khai 1 với 200 triệu đồng. Tổng chi phí là bao nhiêu?\n3. Viết một đề bài đổi mới mở trong hai câu cho thư viện trường bạn, có con số và thời hạn.\n\n*Đáp án: 1) Quy trình (và dịch vụ); mô hình kinh doanh; tổ chức. 2) 48 + 100 + 200 = 348 triệu đồng. 3) Kiểm tra: người ngoài đọc có biết thế nào là đạt không.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n\n- [Harvard Business School Working Knowledge: mô hình đổi mới của P&G (tiếng Anh)](https://hbswk.hbs.edu/archive/5258.html)\n- [Wikipedia: lý thuyết đổi mới đột phá và những cách hiểu sai (tiếng Anh)](https://en.wikipedia.org/wiki/Disruptive_innovation)\n\n> Nguồn: [HBS Working Knowledge, trích Harvard Business Review 3/2006](https://hbswk.hbs.edu/archive/5258.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i06_fc",
      "moduleId": "sde_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Đổi mới sáng tạo và R&D (8 thẻ)",
      "summary": "Tám khái niệm.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "sde_fc06_1",
            "front": "Đổi mới khác phát minh",
            "back": "Đổi mới là điều mới đã được dùng và tạo ra giá trị."
          },
          {
            "id": "sde_fc06_2",
            "front": "Bốn đối tượng đổi mới",
            "back": "Sản phẩm, quy trình, tổ chức, mô hình kinh doanh."
          },
          {
            "id": "sde_fc06_3",
            "front": "Đột phá theo Christensen",
            "back": "Đi vào từ phía dưới hoặc thị trường mới, tốt dần rồi lấy khách của hãng lớn."
          },
          {
            "id": "sde_fc06_4",
            "front": "Ba vai của R&D",
            "back": "Giữ sản phẩm cũ, mở sản phẩm mới, học công nghệ của người khác."
          },
          {
            "id": "sde_fc06_5",
            "front": "Phễu có cổng",
            "back": "Dừng ý tưởng yếu khi chi phí còn thấp."
          },
          {
            "id": "sde_fc06_6",
            "front": "Tách ngân sách đổi mới",
            "back": "Để việc khẩn cấp hôm nay không nuốt tiền của ngày mai."
          },
          {
            "id": "sde_fc06_7",
            "front": "Đổi mới mở",
            "back": "Tìm và dùng ý tưởng từ bên ngoài công ty."
          },
          {
            "id": "sde_fc06_8",
            "front": "Đề bài đổi mới tốt",
            "back": "Hẹp, có con số, thời hạn và thỏa thuận về quyền sở hữu."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i06_quiz",
      "moduleId": "sde_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Đổi mới và R&D (8 câu • 12 phút)",
      "summary": "Tám câu, có ba câu tình huống hoặc tính toán.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "sde_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Điều gì biến một phát minh thành đổi mới sáng tạo?",
            "options": [
              {
                "id": "a",
                "text": "Được đưa vào sử dụng và tạo ra giá trị"
              },
              {
                "id": "b",
                "text": "Được đăng ký tên gọi"
              },
              {
                "id": "c",
                "text": "Do nhà khoa học làm ra"
              },
              {
                "id": "d",
                "text": "Có dùng công nghệ cao"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Một thay đổi nhỏ trong quy trình cũng là đổi mới nếu có ích; phát minh chưa ai dùng thì chưa phải.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "sde_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Theo Christensen, đổi mới đột phá thường bắt đầu từ đâu?",
            "options": [
              {
                "id": "a",
                "text": "Nhóm khách giàu nhất"
              },
              {
                "id": "b",
                "text": "Phân khúc thấp hoặc thị trường mới"
              },
              {
                "id": "c",
                "text": "Công ty lớn nhất ngành"
              },
              {
                "id": "d",
                "text": "Phòng thí nghiệm quốc gia"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đó là nơi các hãng dẫn đầu ít quan tâm vì lợi nhuận ban đầu thấp.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "sde_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Đổi mới mở nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Công khai mọi bí mật kinh doanh"
              },
              {
                "id": "b",
                "text": "Làm việc trong văn phòng không vách ngăn"
              },
              {
                "id": "c",
                "text": "Chủ động dùng ý tưởng từ bên ngoài công ty"
              },
              {
                "id": "d",
                "text": "Cho dùng miễn phí mọi sản phẩm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Vẫn cần thỏa thuận về quyền sở hữu và thông tin mật.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "sde_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao đổi mới quy trình thường bền hơn đổi mới sản phẩm?",
            "options": [
              {
                "id": "a",
                "text": "Vì không tốn tiền"
              },
              {
                "id": "b",
                "text": "Vì khách luôn chú ý đến quy trình"
              },
              {
                "id": "c",
                "text": "Vì luật cấm chép quy trình"
              },
              {
                "id": "d",
                "text": "Đối thủ khó nhìn thấy nên khó chép"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Sản phẩm bày trên kệ ai cũng mua về nghiên cứu được, còn cách làm nằm bên trong công ty.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "sde_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Một phễu ý tưởng dừng 9 trên 10 ý tưởng ở hai cổng đầu. Nên hiểu thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Nhân viên thiếu sáng tạo"
              },
              {
                "id": "b",
                "text": "Phễu làm đúng việc: loại ý tưởng yếu khi còn rẻ"
              },
              {
                "id": "c",
                "text": "Nên bỏ các cổng"
              },
              {
                "id": "d",
                "text": "Nên triển khai cả 10 ý tưởng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chi phí lớn nằm ở giai đoạn triển khai, nên dừng sớm là tiết kiệm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "sde_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "8 ý tưởng được thử với 5 triệu đồng mỗi ý, 2 ý chạy thử với 60 triệu đồng mỗi ý, 1 ý triển khai với 180 triệu đồng. Tổng chi phí là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "340 triệu đồng"
              },
              {
                "id": "b",
                "text": "245 triệu đồng"
              },
              {
                "id": "c",
                "text": "280 triệu đồng"
              },
              {
                "id": "d",
                "text": "1.440 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "40 + 120 + 180 = 340. Con số 1.440 là chi phí nếu triển khai ngay cả 8 ý tưởng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "sde_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Hãng taxi truyền thống ra mắt ứng dụng gọi xe giống các đối thủ, giá như cũ. Đây là loại đổi mới nào?",
            "options": [
              {
                "id": "a",
                "text": "Đổi mới đột phá từ phía dưới"
              },
              {
                "id": "b",
                "text": "Đổi mới căn bản về sản phẩm"
              },
              {
                "id": "c",
                "text": "Đổi mới mô hình kinh doanh"
              },
              {
                "id": "d",
                "text": "Đổi mới quy trình ở mức cải tiến dần"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Dịch vụ và cách kiếm tiền giữ nguyên, chỉ cách gọi xe được làm tốt hơn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "sde_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Công ty muốn mời cộng đồng góp ý tưởng giảm rác thải. Đề bài nào dễ cho kết quả dùng được nhất?",
            "options": [
              {
                "id": "a",
                "text": "Hãy gửi mọi ý tưởng xanh của bạn"
              },
              {
                "id": "b",
                "text": "Làm sao để thế giới sạch hơn?"
              },
              {
                "id": "c",
                "text": "Giảm 30% bao bì giao hàng trong 3 tháng, chi phí thêm dưới 1.000 đồng mỗi đơn"
              },
              {
                "id": "d",
                "text": "Hãy viết khẩu hiệu về môi trường"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đề bài có con số, thời hạn và giới hạn chi phí cho người ngoài biết thế nào là đạt.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i06_pitch",
      "moduleId": "sde_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, nhóm: Bảo vệ một mô hình kinh doanh số",
      "summary": "Tuần 5 đến 7: thử một giả định với người thật và trình bày 10 phút trước hội đồng đầu tư (20% theo đề cương).",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để gợi ý bố cục slide, làm hình minh họa và tập trả lời câu hỏi khó. Số liệu, phép tính và phần kết quả thử nghiệm phải là của nhóm. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm giữ nguyên, tuần 5 đến tuần 7. Đề tài **Bảo vệ một mô hình kinh doanh số trước hội đồng đầu tư** *(CLO2, CLO4, CLO5)*. Từ doanh nghiệp ở Bài tập 1, đề xuất **một** mô hình mới (freemium, nền tảng, thuê bao hoặc kết hợp) và thuyết phục hội đồng cấp tiền cho **giai đoạn thử đầu tiên**, không phải cho cả dự án.\n\n1. **Vẽ mô hình** trên một trang: ai trả tiền, trả cho cái gì, chi phí lớn nhất nằm ở đâu.\n2. **Tính tiền trên một khách:** đóng góp, tỷ lệ rời bỏ, LTV, CAC và phần thật sự tăng thêm. Có kịch bản xấu.\n3. **Thử một giả định thật** với ít nhất 20 người: trang giới thiệu, phiếu đặt trước hoặc làm thủ công. Viết ngưỡng trước khi thử.\n4. **Nói rõ xin bao nhiêu tiền,** làm được gì trong bao lâu, và khi nào nhóm sẽ tự dừng.\n\n**Sản phẩm:** 10 phút trình bày, 5 phút hỏi đáp, tối đa 10 slide, kèm bảng tính và kết quả thử thô.\n\n> [!TIP] Đóng vai người phản đối\n> Trước buổi trình bày, một thành viên đóng vai thành viên hội đồng khó tính nhất và hỏi: \"Nếu ý tưởng này hay thế, sao đối thủ chưa làm?\" Trả lời được câu đó thì các câu khác dễ hơn.\n\n> [!WARNING] Thử với người thật thì phải trung thực\n> Không thu tiền thật cho sản phẩm chưa có. Nói rõ đây là khảo sát học tập, chỉ xin thông tin cần thiết và xóa số điện thoại sau khi chấm bài xong.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Hình thức",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Tối đa 10 slide, mỗi slide một ý chính, chữ đủ lớn, con số có nguồn hoặc ghi rõ giả định."
          },
          {
            "criterion": "Nội dung (CLO2, CLO4)",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Mô hình rõ ai trả tiền; LTV, CAC và phần tăng thêm tính đúng; có phép thử thật với ngưỡng viết trước."
          },
          {
            "criterion": "Hỗ trợ kỹ thuật",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Bảng tính và kết quả thử kiểm tra lại được, hình vẽ mô hình dễ hiểu, trình chiếu suôn sẻ."
          },
          {
            "criterion": "Kỹ năng thuyết trình và trả lời (CLO5)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Nói với người nghe, không đọc slide, trả lời đúng câu hỏi và thừa nhận điều chưa biết."
          },
          {
            "criterion": "Thời gian và phối hợp",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đúng 10 phút, mọi thành viên đều nói, chuyển phần mượt."
          }
        ]
      },
      "estimatedMinutes": 900,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i07_decide",
      "moduleId": "sde_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Dữ liệu giúp gì cho quyết định chiến lược?",
      "summary": "Bốn câu hỏi phân tích, thông tin tình báo kinh doanh, và cái bẫy trung bình che mất sự thật.",
      "externalUrl": "https://www.youtube.com/watch?v=dqx_eM4AB9c",
      "contentText": "> Câu hỏi của bài: **số liệu nói quán nào nhiều đơn qua điện thoại thì doanh thu cao. Có nên đẩy mạnh đặt qua điện thoại ở mọi quán?**\n\nHọc xong bài này, bạn đặt câu hỏi trước khi mở số liệu và phát hiện kết luận sai do gộp nhóm *(CLO2, CLO3, CLO5)*.\n\n## 1. Quyết định trước, số liệu sau\n\nDữ liệu chỉ có ích khi nó có thể làm bạn **đổi quyết định**. Trước khi mở bảng tính, hãy viết: \"Nếu con số là A tôi làm việc này, nếu là B tôi làm việc kia\". Nếu A hay B bạn cũng làm như nhau thì đừng tốn công đo.\n\n| Câu hỏi | Loại phân tích | Ví dụ ở Sương Mai |\n| :--- | :--- | :--- |\n| Chuyện gì đã xảy ra? | Mô tả | Hao hụt trung bình 8% |\n| Vì sao? | Chẩn đoán | Quán khu dân cư đặt sữa theo cảm tính |\n| Chuyện gì sẽ xảy ra? | Dự đoán | Thứ Bảy mưa thì bán ít hơn 15% |\n| Nên làm gì? | Đề xuất | Đặt bớt 12 lít sữa |\n\n**Tình báo kinh doanh** (BI) là hệ thống gom dữ liệu từ nhiều nguồn, làm sạch và trình bày để người quản lý trả lời hai câu đầu mà không phải nhờ ai. Phần lớn doanh nghiệp nhỏ thu lợi nhiều nhất từ hai câu đầu, chưa cần đến AI.\n\n## 2. Khi số trung bình nói dối\n\nMở bộ dữ liệu 18 quán trong phần Tổng quan. Hệ số tương quan giữa tỷ lệ đơn qua điện thoại và doanh thu của 18 quán là khoảng **+0,64**. Nghe như một lời khuyên: hãy tăng đơn qua điện thoại. Nhưng hãy tách theo khu vực.\n\n| Khu vực | Số quán | Doanh thu trung bình, triệu đồng | Đơn qua điện thoại | Tương quan với doanh thu |\n| :--- | :---: | :---: | :---: | :---: |\n| Văn phòng | 6 | 282,7 | 20,2% | +0,61 |\n| Trường học | 6 | 252,2 | 24,5% | −0,73 |\n| Dân cư | 6 | 215,2 | 6,5% | −0,17 |\n\n> [!EXAMPLE] Ví dụ 1: Đọc bảng này như người ra quyết định\n> **Vì sao cả 18 quán cho kết quả dương?** Quán khu dân cư vừa ít đơn qua điện thoại vừa ít doanh thu. Hai nhóm khác nhau kéo thành một đường dốc lên.\n> **Trong nhóm trường học** thì ngược lại: quán nhiều đơn qua điện thoại lại có doanh thu thấp hơn. Chỉ có 6 quán nên chưa kết luận được, nhưng đủ để không vội áp dụng đại trà.\n> **Quyết định:** không dùng số chung để đặt mục tiêu cho mọi quán. Đặt mục tiêu theo từng khu vực, và thử nghiệm có nhóm đối chứng trước khi mở rộng.\n\nHiện tượng xu hướng chung đổi chiều khi tách nhóm gọi là **nghịch lý Simpson**. Quy tắc nhớ: tương quan không phải nhân quả, và trước khi tin một con số chung, hãy tách nó theo nhóm quan trọng nhất.\n\n> [!TIP] Góc nhìn Việt Nam: Dữ liệu tốt nhất đang nằm trong máy tính tiền\n> Khảo sát do AWS và Strand Partners thực hiện, được báo Đầu tư dẫn lại, ước tính khoảng 26% doanh nghiệp Việt Nam đang dùng AI. Con số này dễ làm người ta sốt ruột. Nhưng hầu hết cửa hàng đã có sẵn dữ liệu bán hàng theo giờ mà chưa từng mở ra xem. Hãy bắt đầu từ đó: xuất dữ liệu 3 tháng, vẽ doanh thu theo giờ, và sửa ca làm việc.\n\n> [!WARNING] Lỗi hay gặp: Tìm số liệu để bảo vệ quyết định đã chọn\n> Nếu chỉ tìm số ủng hộ, bạn luôn tìm thấy. Hãy giao cho một người trong nhóm nhiệm vụ duy nhất: tìm con số chống lại phương án đang được yêu thích.\n\n> Nguồn: [Báo Đầu tư, số liệu AWS và Strand Partners](https://baodautu.vn/viet-nam-co-245000-doanh-nghiep-dang-ung-dung-ai-d710304.html)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i07_crisp",
      "moduleId": "sde_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: CRISP-DM, sáu bước từ câu hỏi đến hành động",
      "summary": "Một dự án phân tích chạy thế nào, và cách tính xem mô hình có đáng tiền không.",
      "externalUrl": "https://www.youtube.com/watch?v=q_okDS2RtzY",
      "contentText": "> Câu hỏi của bài: **nhóm dữ liệu làm mô hình rất chính xác nhưng không ai dùng. Họ đã bỏ qua bước nào?**\n\nHọc xong bài này, bạn lập kế hoạch một dự án phân tích theo CRISP-DM và đánh giá nó bằng tiền *(CLO1, CLO2)*.\n\n## 1. Sáu bước, đi qua đi lại\n\n| Bước | Câu hỏi phải trả lời | Dự án \"khách sắp bỏ đi\" |\n| :--- | :--- | :--- |\n| 1. Hiểu bài toán kinh doanh | Quyết định nào sẽ thay đổi? | Tháng này gửi ưu đãi cho ai? |\n| 2. Hiểu dữ liệu | Có dữ liệu gì, tin được không? | Lịch sử mua của 1.200 thành viên |\n| 3. Chuẩn bị dữ liệu | Làm sạch, gộp, tạo cột gì? | Gộp người có hai số điện thoại |\n| 4. Lập mô hình | Cách nào dự đoán tốt nhất? | So quy tắc đơn giản với mô hình máy học |\n| 5. Đánh giá | Có trả lời đúng câu hỏi ở bước 1 không? | Tính tiền được và mất |\n| 6. Đưa vào sử dụng | Ai dùng, mỗi ngày, bằng cách nào? | Danh sách hiện sẵn cho trưởng quán mỗi sáng thứ Hai |\n\nCác bước **không đi thẳng**. Xem dữ liệu xong thường phải quay lại sửa câu hỏi; đánh giá xong có khi phải làm lại từ đầu. Nhóm trong câu hỏi đầu bài thường bỏ qua bước 1 hoặc bước 6. Thời gian tốn nhất trong thực tế hay nằm ở bước 2 và 3.\n\n## 2. Mô hình có đáng tiền không?\n\nTrong 1.200 thành viên, giả sử 150 người sẽ bỏ đi tháng tới. Mỗi phiếu ưu đãi tốn 20.000 đồng. So hai cách chọn người nhận:\n\n| | Quy tắc: 14 ngày chưa ghé | Mô hình máy học |\n| :--- | :---: | :---: |\n| Số người được gửi phiếu | 300 | 200 |\n| Trong đó thật sự sắp bỏ đi | 90 | 90 |\n| Tỷ lệ báo đúng (precision) | 30% | 45% |\n| Tỷ lệ bắt được (recall) | 60% | 60% |\n| Chi phí phiếu | 6 triệu đồng | 4 triệu đồng |\n\n> [!EXAMPLE] Ví dụ 2: Đổi mô hình thành tiền\n> **Phiếu có tác dụng với 30% người sắp bỏ đi:** giữ được 27 người.\n> **Mỗi người đóng góp 150.000 đồng mỗi tháng:** được 4,05 triệu đồng mỗi tháng.\n> **So với quy tắc đơn giản:** cả hai giữ được cùng 27 người, mô hình chỉ tiết kiệm 2 triệu đồng tiền phiếu mỗi tháng.\n> **Kết luận:** nếu mô hình tốn hơn 2 triệu đồng mỗi tháng để duy trì, hãy dùng quy tắc 14 ngày.\n\nĐây là câu hỏi mà giám đốc nên hỏi mọi nhóm dữ liệu: **\"So với cách đơn giản nhất thì hơn được bao nhiêu tiền?\"**\n\n> [!TIP] Góc nhìn Việt Nam: Đừng quên phần \"được phép\"\n> Phân tích lịch sử mua của từng người là xử lý dữ liệu cá nhân. Theo Luật 91/2025/QH15, cần có căn cứ như sự đồng ý của khách, và dùng đúng mục đích đã nói. Ở bước 2 của CRISP-DM, hãy thêm một dòng: \"Khách đã đồng ý cho mục đích này chưa?\"\n\n> [!WARNING] Lỗi hay gặp: Khoe độ chính xác 87,5%\n> Trong ví dụ trên, đoán \"không ai bỏ đi\" cũng đúng 1.050 trên 1.200 người, tức 87,5%, mà vô dụng hoàn toàn. Với chuyện hiếm xảy ra, hãy hỏi precision và recall.\n\n> Nguồn: [Wikipedia: quy trình CRISP-DM](https://en.wikipedia.org/wiki/Cross-industry_standard_process_for_data_mining)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i07_dashboard",
      "moduleId": "sde_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.3: Dashboard cho người ra quyết định",
      "summary": "Thực hành với 18 quán trên Power BI, Tableau hoặc bảng tính; năm quy tắc thiết kế; và biến biểu đồ thành quyết định.",
      "externalUrl": "https://www.youtube.com/watch?v=CUt79kMn5Po",
      "contentText": "> Câu hỏi của bài: **một dashboard có 25 biểu đồ đẹp. Vì sao không ai mở nó sau tuần đầu?**\n\nHọc xong bài này, bạn dựng một dashboard một trang trả lời một quyết định *(CLO2, CLO3)*.\n\n## 1. Năm quy tắc\n\n1. **Một trang, một quyết định.** Tiêu đề là câu hỏi, ví dụ: \"Quán nào cần giúp giảm hao hụt trước?\"\n2. **Con số quan trọng nhất ở góc trên bên trái,** kèm mục tiêu để so.\n3. **Đúng loại biểu đồ:** cột để so sánh, đường để xem theo thời gian, chấm để xem quan hệ.\n4. **Màu chỉ để báo động.** Mọi thứ xám, một màu nổi cho chỗ cần nhìn.\n5. **Mỗi biểu đồ có một câu kết luận,** viết bằng chữ ngay bên trên.\n\n## 2. Thực hành với 18 quán\n\nTải dữ liệu ở phần Tổng quan, bài \"Dữ liệu 18 quán\". Bạn có thể dùng Power BI Desktop, Tableau hoặc bảng tính. Trong Power BI, tạo ba phép đo sau (dùng y nguyên, tên bảng là shops):\n\n```\nRevenue total = SUM(shops[revenue_m])\nRevenue per order = DIVIDE(SUM(shops[revenue_m]) * 1000000, SUM(shops[orders]))\nAverage waste = AVERAGE(shops[waste_pct])\n```\n\nKết quả đúng: tổng doanh thu 4.500 triệu đồng, doanh thu mỗi đơn khoảng 45.000 đồng, hao hụt trung bình khoảng 8,0%. Trong bảng tính, dùng SUM, phép chia và AVERAGE sẽ ra cùng kết quả. Nếu lệch, kiểm tra xem cột số có bị đọc thành chữ không.\n\n| Khu vực | Chờ trung bình, phút | Hao hụt trung bình |\n| :--- | :---: | :---: |\n| Văn phòng | 7,7 | 7,5% |\n| Trường học | 7,1 | 7,4% |\n| Dân cư | 10,1 | 9,1% |\n\n> [!EXAMPLE] Ví dụ 3: Từ biểu đồ đến quyết định\n> **Biểu đồ:** cột hao hụt của 18 quán, xếp từ cao xuống thấp. Ba quán đầu là S15 (9,5%), S06 (9,4%), và S03, S12, S18 cùng 9,0%.\n> **Câu kết luận:** cả năm quán hao hụt cao nhất đều ở khu dân cư.\n> **Quyết định:** thử công cụ dự báo ở S15 và S06 trong 6 tuần, giữ S03 và S18 làm đối chứng. Mục tiêu: giảm ít nhất 1,5 điểm phần trăm so với đối chứng.\n> **Điều biểu đồ không nói:** vì sao. Phải tới quán xem một ca đặt hàng.\n\n> [!TIP] Góc nhìn Việt Nam: Chi phí công cụ là bao nhiêu?\n> Theo trang giá của Microsoft (tháng 10/2026), Power BI có tài khoản miễn phí để tự làm và xem báo cáo; muốn chia sẻ cho người khác thì cần bản Pro, 14 đô la Mỹ mỗi người mỗi tháng nếu trả theo năm. Với 18 trưởng quán, đó là 252 đô la mỗi tháng. Nhiều chuỗi nhỏ bắt đầu bằng bảng tính chia sẻ và chỉ mua Pro khi đã có người xem báo cáo mỗi tuần.\n\n> [!WARNING] Lỗi hay gặp: Trục tung không bắt đầu từ 0\n> Với biểu đồ cột, trục bắt đầu từ 195 triệu làm quán 198 triệu trông như gần bằng không. Biểu đồ cột phải bắt đầu từ 0. Biểu đồ đường có thể không, nhưng phải ghi rõ.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Với bộ dữ liệu 18 quán, tìm quán có doanh thu cao nhất và quán có thời gian chờ ngắn nhất.\n2. Một mô hình báo 80 khách sắp bỏ đi, đúng 32 người; tổng số người bỏ đi thật là 40. Tính precision và recall.\n3. Vẽ biểu đồ chấm giữa phone_share và wait_min, tô màu theo area. Viết một câu kết luận và một câu \"biểu đồ không nói\".\n\n*Đáp án: 1) S16 với 309 triệu đồng; S17 với 5,6 phút. 2) Precision 40%, recall 80%. 3) Quán nhiều đơn qua điện thoại có thời gian chờ ngắn hơn, đúng cả trong từng khu vực; biểu đồ không nói đơn qua điện thoại có làm giảm thời gian chờ hay không.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n\n- [Microsoft: các gói và giá Power BI (tiếng Anh)](https://www.microsoft.com/en-us/power-platform/products/power-bi/pricing)\n- [Wikipedia: CRISP-DM và sáu giai đoạn (tiếng Anh)](https://en.wikipedia.org/wiki/Cross-industry_standard_process_for_data_mining)\n\n> Nguồn: [Microsoft, trang giá Power BI, 10/2026](https://www.microsoft.com/en-us/power-platform/products/power-bi/pricing)",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i07_fc",
      "moduleId": "sde_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 7: Dữ liệu trong chiến lược (8 thẻ)",
      "summary": "Tám khái niệm.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "sde_fc07_1",
            "front": "Bốn loại phân tích",
            "back": "Mô tả, chẩn đoán, dự đoán, đề xuất."
          },
          {
            "id": "sde_fc07_2",
            "front": "Tình báo kinh doanh (BI)",
            "back": "Gom, làm sạch và trình bày dữ liệu để người quản lý tự trả lời câu hỏi."
          },
          {
            "id": "sde_fc07_3",
            "front": "Nghịch lý Simpson",
            "back": "Xu hướng chung đổi chiều khi tách theo nhóm."
          },
          {
            "id": "sde_fc07_4",
            "front": "CRISP-DM",
            "back": "Sáu bước lặp lại từ hiểu bài toán đến đưa vào sử dụng."
          },
          {
            "id": "sde_fc07_5",
            "front": "Precision",
            "back": "Trong số được báo, bao nhiêu phần là đúng."
          },
          {
            "id": "sde_fc07_6",
            "front": "Recall",
            "back": "Trong số có thật, bắt được bao nhiêu phần."
          },
          {
            "id": "sde_fc07_7",
            "front": "Biểu đồ cột dùng khi nào?",
            "back": "Khi so sánh các nhóm; trục phải bắt đầu từ 0."
          },
          {
            "id": "sde_fc07_8",
            "front": "Mốc so sánh đơn giản",
            "back": "Cách dễ nhất có thể làm, dùng để xem mô hình có đáng tiền không."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i07_quiz",
      "moduleId": "sde_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 7: Dữ liệu trong hoạch định (9 câu • 14 phút)",
      "summary": "Chín câu, có bốn câu tình huống hoặc tính toán.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "sde_q07_1",
            "type": "SINGLE_CHOICE",
            "content": "Bước đầu tiên của CRISP-DM là gì?",
            "options": [
              {
                "id": "a",
                "text": "Hiểu bài toán kinh doanh"
              },
              {
                "id": "b",
                "text": "Chuẩn bị dữ liệu"
              },
              {
                "id": "c",
                "text": "Lập mô hình"
              },
              {
                "id": "d",
                "text": "Đưa vào sử dụng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phải biết quyết định nào sẽ đổi thì mới biết cần dữ liệu gì.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "sde_q07_2",
            "type": "SINGLE_CHOICE",
            "content": "Câu hỏi vì sao doanh thu tháng trước giảm thuộc loại phân tích nào?",
            "options": [
              {
                "id": "a",
                "text": "Mô tả"
              },
              {
                "id": "b",
                "text": "Chẩn đoán"
              },
              {
                "id": "c",
                "text": "Dự đoán"
              },
              {
                "id": "d",
                "text": "Đề xuất"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mô tả cho biết chuyện gì xảy ra; chẩn đoán tìm nguyên nhân.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "sde_q07_3",
            "type": "SINGLE_CHOICE",
            "content": "Muốn so sánh hao hụt của 18 quán, nên dùng biểu đồ nào?",
            "options": [
              {
                "id": "a",
                "text": "Biểu đồ tròn 18 miếng"
              },
              {
                "id": "b",
                "text": "Biểu đồ đường"
              },
              {
                "id": "c",
                "text": "Biểu đồ cột xếp từ cao xuống thấp"
              },
              {
                "id": "d",
                "text": "Đám mây từ"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Cột dễ so độ dài; biểu đồ đường dành cho thời gian, còn 18 miếng tròn gần như không so được.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "sde_q07_4",
            "type": "SINGLE_CHOICE",
            "content": "Tính chung 18 quán thì đơn qua điện thoại và doanh thu cùng tăng, nhưng trong nhóm quán gần trường lại ngược chiều. Giải thích nào hợp lý?",
            "options": [
              {
                "id": "a",
                "text": "Dữ liệu chắc chắn bị nhập sai"
              },
              {
                "id": "b",
                "text": "Đơn qua điện thoại luôn làm tăng doanh thu"
              },
              {
                "id": "c",
                "text": "Tương quan không thể âm"
              },
              {
                "id": "d",
                "text": "Các khu vực khác nhau sẵn về cả hai con số, nên gộp lại tạo ra xu hướng giả"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đây là nghịch lý Simpson; phải tách theo nhóm trước khi quyết định.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "sde_q07_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao độ chính xác cao vẫn có thể vô nghĩa khi dự đoán khách bỏ đi?",
            "options": [
              {
                "id": "a",
                "text": "Vì độ chính xác luôn sai"
              },
              {
                "id": "b",
                "text": "Vì phần lớn khách không bỏ đi, đoán ai cũng ở lại đã đúng phần lớn"
              },
              {
                "id": "c",
                "text": "Vì khách bỏ đi không có dữ liệu"
              },
              {
                "id": "d",
                "text": "Vì mô hình chỉ chạy một lần"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Với chuyện hiếm, phải xem precision và recall.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "sde_q07_6",
            "type": "SINGLE_CHOICE",
            "content": "Ai trong công ty nên tham gia bước đưa mô hình vào sử dụng?",
            "options": [
              {
                "id": "a",
                "text": "Người sẽ dùng kết quả hằng ngày, như trưởng quán"
              },
              {
                "id": "b",
                "text": "Chỉ người viết mã"
              },
              {
                "id": "c",
                "text": "Chỉ công ty tư vấn"
              },
              {
                "id": "d",
                "text": "Không cần ai, mô hình tự chạy"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mô hình không khớp với việc hằng ngày sẽ bị bỏ quên dù chính xác.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "sde_q07_7",
            "type": "SINGLE_CHOICE",
            "content": "Mô hình báo 250 khách sắp bỏ đi, đúng 100 người. Thực tế có 125 người bỏ đi. Precision và recall là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "Precision 80%, recall 40%"
              },
              {
                "id": "b",
                "text": "Precision 50%, recall 50%"
              },
              {
                "id": "c",
                "text": "Precision 40%, recall 50%"
              },
              {
                "id": "d",
                "text": "Precision 40%, recall 80%"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "100 chia 250 là 40%; 100 chia 125 là 80%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "sde_q07_8",
            "type": "SINGLE_CHOICE",
            "content": "Quy tắc đơn giản và mô hình giữ được số khách như nhau. Mô hình tiết kiệm 3 triệu đồng tiền phiếu mỗi tháng nhưng tốn 5 triệu đồng để duy trì. Nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Dùng mô hình vì hiện đại hơn"
              },
              {
                "id": "b",
                "text": "Dùng cả hai cùng lúc"
              },
              {
                "id": "c",
                "text": "Dùng quy tắc đơn giản"
              },
              {
                "id": "d",
                "text": "Ngừng gửi phiếu"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mô hình làm công ty thiệt thêm 2 triệu đồng mỗi tháng so với cách đơn giản.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "sde_q07_9",
            "type": "SINGLE_CHOICE",
            "content": "Biểu đồ cột cho thấy quán A gấp ba lần quán B, nhưng số thật là 310 và 290 triệu đồng. Phải kiểm tra điều gì trước tiên?",
            "options": [
              {
                "id": "a",
                "text": "Trục tung có bắt đầu từ 0 không"
              },
              {
                "id": "b",
                "text": "Màu của hai cột"
              },
              {
                "id": "c",
                "text": "Phông chữ của tiêu đề"
              },
              {
                "id": "d",
                "text": "Tên của người vẽ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trục bắt đầu từ 280 sẽ làm chênh lệch nhỏ trông như gấp ba lần.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i08_execution",
      "moduleId": "sde_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.1: Vì sao chiến lược hay chết ở khâu thực thi?",
      "summary": "Khoảng cách giữa giấy và quầy, chỉ số dẫn dắt và chỉ số kết quả, và cách chọn vài con số thật sự quan trọng.",
      "externalUrl": "https://www.youtube.com/watch?v=N_oWdGEO6H8",
      "contentText": "> Câu hỏi của bài: **bản chiến lược 80 trang được khen hay, sáu tháng sau mọi việc vẫn như cũ. Hỏng ở đâu?**\n\nHọc xong bài này, bạn chẩn đoán bốn lý do thực thi thất bại và chọn chỉ số dẫn dắt cho một mục tiêu *(CLO1, CLO2)*.\n\n## 1. Bốn chỗ rò rỉ\n\n1. **Không hiểu:** nhân viên ở quầy không nói được chiến lược bằng một câu.\n2. **Không có tiền và người:** mục tiêu mới nhưng ngân sách chép từ năm ngoái.\n3. **Thưởng ngược chiều:** kêu gọi giữ khách quen nhưng thưởng theo số khách mới.\n4. **Không nhìn thấy:** cuối năm mới biết đã đi chệch từ tháng Hai.\n\nBài này và ba bài sau vá lần lượt bốn chỗ rò: bản đồ chiến lược giúp hiểu, OKR gắn người và nguồn lực, KPI chỉnh lại phần thưởng, theo dõi theo thời gian thực giúp nhìn thấy sớm.\n\n## 2. Chỉ số kết quả và chỉ số dẫn dắt\n\n**Chỉ số kết quả** (lag) cho biết ta đã thắng hay thua: lợi nhuận, thị phần. Khi biết thì đã muộn. **Chỉ số dẫn dắt** (lead) cho biết ta sắp thắng hay thua và **tác động được ngay tuần này**. Mỗi mục tiêu nên có một chỉ số kết quả và một hoặc hai chỉ số dẫn dắt.\n\n> [!EXAMPLE] Ví dụ 1: Mục tiêu \"giữ khách quen\" của Sương Mai\n> **Chỉ số kết quả:** tỷ lệ khách quen còn mua sau 3 tháng. Phải đợi 3 tháng mới biết.\n> **Chỉ số dẫn dắt 1:** số khách được gọi đúng tên hoặc đúng món quen mỗi ngày.\n> **Chỉ số dẫn dắt 2:** thời gian chờ trung bình từ 7 đến 9 giờ sáng.\n> **Phép thử:** trưởng quán có thể cải thiện hai con số này ngay sáng mai không? Có. Vậy đó là chỉ số dẫn dắt tốt.\n\n## 3. Đo ít thôi\n\nMỗi cấp chỉ nên theo dõi từ 5 đến 7 chỉ số. Chỉ số nào ba tháng liền không ai dùng để quyết định điều gì thì bỏ. Đo thêm một thứ là thêm một việc cho người ở quầy, trong khi họ đang phải phục vụ khách.\n\n> [!TIP] Góc nhìn Việt Nam: Chủ quán làm hết mọi việc\n> Trong nhiều doanh nghiệp gia đình Việt Nam, chiến lược nằm trong đầu người chủ. Khi có 2 cửa hàng thì ổn, đến cửa hàng thứ 5 thì tắc. Bước đầu tiên không phải là phần mềm mà là viết ra một trang: ta phục vụ ai, ba ưu tiên quý này, và ai được quyết định khoản bao nhiêu mà không cần hỏi.\n\n> [!WARNING] Lỗi hay gặp: Chỉ số trở thành mục tiêu\n> Thưởng theo thời gian chờ ngắn, nhân viên có thể bấm \"đã xong\" trước khi pha xong. Khi một con số gắn với tiền thưởng, luôn ghép nó với một con số đối trọng, như số ly phải pha lại.\n\n> Nguồn: [Anderson, Buengel, Simpson (2025), sách mở về quản trị chiến lược](https://doi.org/10.21061/strategicmanagementandcaseanalysis)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i08_bsc",
      "moduleId": "sde_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.2: Thẻ điểm cân bằng và bản đồ chiến lược",
      "summary": "Bốn góc nhìn, chuỗi nhân quả, cách tính điểm có trọng số và cách đọc điểm.",
      "externalUrl": "https://www.youtube.com/watch?v=JnEnHrHdIlE",
      "contentText": "> Câu hỏi của bài: **quý này lãi tăng, nhưng khách quen bỏ đi và nhân viên giỏi nghỉ việc. Công ty đang tốt lên hay xấu đi?**\n\nHọc xong bài này, bạn vẽ bản đồ chiến lược và tính điểm một thẻ điểm cân bằng *(CLO1, CLO2, CLO3)*.\n\n## 1. Bốn góc nhìn\n\nRobert Kaplan và David Norton đưa ra **thẻ điểm cân bằng** (BSC) vì số liệu tài chính chỉ kể chuyện đã qua. Họ thêm ba góc nhìn nữa, và nối cả bốn bằng quan hệ nhân quả đọc từ dưới lên:\n\n| Góc nhìn | Câu hỏi | Mục tiêu của Sương Mai |\n| :--- | :--- | :--- |\n| **Tài chính** | Người góp vốn thấy gì? | Biên lợi nhuận vận hành tăng |\n| **Khách hàng** | Khách thấy gì? | Được nhận ra và không phải chờ |\n| **Quy trình nội bộ** | Phải giỏi việc gì? | Pha theo lô, giảm hao hụt |\n| **Học hỏi và phát triển** | Con người, dữ liệu, công nghệ đã sẵn sàng chưa? | Nhân viên dùng thạo công cụ mới |\n\n**Bản đồ chiến lược** viết bốn mục tiêu thành một câu chuyện: nhân viên dùng thạo công cụ **nên** pha theo lô được, **nên** khách không phải chờ, **nên** khách quen ghé nhiều hơn, **nên** lợi nhuận tăng. Nếu có một chữ \"nên\" nghe không thuyết phục, đó chính là giả định cần kiểm tra.\n\n> [!EXAMPLE] Ví dụ 2: Tính điểm thẻ quý 1\n> **Tài chính, trọng số 30%:** biên lợi nhuận mục tiêu 8%, đạt 7,2%. Mức đạt 90%.\n> **Khách hàng, 30%:** nhận ra 40% khách quen, đạt 32%. Mức đạt 80%.\n> **Quy trình, 25%:** hao hụt trung bình không quá 8,0%, đạt 8,0%. Mức đạt 100%.\n> **Học hỏi, 15%:** 90% nhân viên học xong công cụ, đạt 54%. Mức đạt 60%.\n> **Tổng điểm:** 0,30 × 90 + 0,30 × 80 + 0,25 × 100 + 0,15 × 60 = 27 + 24 + 25 + 9 = **85%**.\n\nCon số 85% trông ổn, nhưng hãy nhìn **dòng thấp nhất**: học hỏi chỉ đạt 60%, mà nó nằm ở gốc của chuỗi nhân quả. Quý sau, khách hàng và tài chính sẽ chịu hậu quả. Người lãnh đạo giỏi đọc thẻ điểm từ dưới lên.\n\n> [!TIP] Góc nhìn Việt Nam: Dòng gốc của năm 2026 là kỹ năng số\n> Ở Việt Nam, nhiều dự án công nghệ của doanh nghiệp nhỏ dừng lại không phải vì phần mềm kém mà vì ca tối không ai biết dùng. Hãy để dòng \"học hỏi\" có trọng số thật và có người chịu trách nhiệm, thay vì viết cho đủ bốn góc nhìn.\n\n> [!WARNING] Lỗi hay gặp: Lấy 30 chỉ số chia vào bốn ô\n> BSC không phải là tủ bốn ngăn để cất chỉ số có sẵn. Nếu bỏ hết mũi tên nhân quả mà thẻ điểm vẫn trông như cũ thì bạn chưa có BSC, chỉ có một danh sách.\n\n> Nguồn: [Balanced Scorecard Institute: bốn góc nhìn](https://balancedscorecard.org/bsc-basics/articles-videos/the-four-perspectives-of-the-balanced-scorecard/)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i08_okr",
      "moduleId": "sde_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.3: OKR và KPI, dùng cái nào khi nào?",
      "summary": "KPI giữ cho cỗ máy chạy, OKR đẩy nó đi xa hơn; cách viết, chấm điểm và nối với BSC.",
      "externalUrl": "https://www.youtube.com/watch?v=5eGGgiyHQxY",
      "contentText": "> Câu hỏi của bài: **đạt 70% một mục tiêu là thất bại hay thành công?**\n\nHọc xong bài này, bạn viết được một bộ OKR đo được, chấm điểm và phân biệt với KPI *(CLO2, CLO4)*.\n\n## 1. Hai công cụ, hai việc\n\n| | KPI | OKR |\n| :--- | :--- | :--- |\n| Dùng để | Theo dõi sức khỏe của việc đang chạy | Tạo ra một thay đổi trong thời gian ngắn |\n| Ví dụ | Hao hụt không quá 8% | Biến đặt trước thành thói quen ở 6 quán |\n| Nhịp | Liên tục | Thường theo quý |\n| Kỳ vọng | Đạt 100% | Mục tiêu tham vọng: khoảng 70% đã tốt |\n\n**OKR** gồm một **mục tiêu** (O) viết bằng lời, truyền cảm hứng, và thường từ 3 đến 5 **kết quả then chốt** (KR) đo được bằng số. Cách làm này được Andy Grove phát triển ở Intel. Có loại **cam kết** phải đạt đủ, và loại **tham vọng** chấp nhận không đạt hết. Hãy ghi rõ loại nào ngay từ đầu, nếu không câu hỏi đầu bài sẽ thành cãi nhau.\n\n## 2. Viết và chấm OKR\n\nKết quả then chốt phải là **kết quả**, không phải việc làm. \"Tổ chức 5 buổi đào tạo\" là việc làm; \"90% nhân viên tự xử lý đơn đặt trước mà không cần hỏi\" là kết quả.\n\n> [!EXAMPLE] Ví dụ 3: OKR quý 1/2027 của Sương Mai và điểm cuối quý\n> **O (tham vọng):** đặt trước trở thành thói quen buổi sáng ở 6 quán.\n> **KR1:** nhận ra khách quen từ 20% lên 40%. Đạt 32%. Điểm (32 − 20) / (40 − 20) = **0,6**.\n> **KR2:** đơn đặt trước mỗi quán mỗi ngày từ 0 lên 50. Đạt 35. Điểm **0,7**.\n> **KR3:** thời gian chờ giờ cao điểm từ 9 phút xuống 5 phút. Đạt 6,2 phút. Điểm (9 − 6,2) / (9 − 5) = **0,7**.\n> **Điểm của O:** trung bình khoảng **0,67**. Với mục tiêu tham vọng, đây là một quý tốt; điều cần bàn là vì sao KR1 chậm nhất.\n\n## 3. Nối BSC, OKR và KPI\n\nBa công cụ không loại trừ nhau. **BSC** cho bức tranh cả năm và chuỗi nhân quả. **KPI** giữ các con số nền không tụt. **OKR** chọn một hoặc hai chỗ trong bản đồ để đẩy mạnh quý này. Công ty nhỏ có thể bắt đầu bằng một trang BSC, 5 KPI và đúng một OKR.\n\n> [!TIP] Góc nhìn Việt Nam: OKR và tiền thưởng\n> Nhiều công ty Việt Nam đổi tên bảng KPI thành OKR rồi trừ lương khi không đạt 100%. Kết quả là ai cũng đặt mục tiêu thấp cho an toàn. Nếu muốn có mục tiêu tham vọng, hãy thưởng theo KPI và đóng góp chung, còn điểm OKR chỉ dùng để học và điều chỉnh.\n\n> [!WARNING] Lỗi hay gặp: OKR đi từ trên xuống từng người\n> Chia mục tiêu của giám đốc cho từng nhân viên theo phần trăm biến OKR thành giao khoán. Hãy cho mỗi nhóm tự đề xuất khoảng một nửa số kết quả then chốt, vì họ biết chỗ kẹt rõ hơn cấp trên.\n\n> Nguồn: [What Matters: OKR là gì, định nghĩa và ví dụ](https://www.whatmatters.com/faqs/okr-meaning-definition-example)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i08_realtime",
      "moduleId": "sde_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.4: Điều hành theo thời gian thực và dẫn dắt thay đổi",
      "summary": "Ngưỡng báo động, nhịp họp, tám bước của Kotter, và khi nào phải xem lại cả chiến lược.",
      "externalUrl": "https://www.youtube.com/watch?v=Kl9R9Nwpk-A",
      "contentText": "> Câu hỏi của bài: **có số liệu từng phút rồi thì có nên đổi quyết định từng phút không?**\n\nHọc xong bài này, bạn thiết kế nhịp điều hành có ngưỡng báo động và lập kế hoạch dẫn dắt thay đổi *(CLO2, CLO4, CLO5)*.\n\n## 1. Nhìn nhanh, quyết đúng nhịp\n\nDữ liệu theo thời gian thực giúp **phát hiện** sớm, không có nghĩa là phải **đổi hướng** liên tục. Mỗi loại quyết định có nhịp riêng:\n\n| Nhịp | Xem gì | Được quyết gì | Ai |\n| :--- | :--- | :--- | :--- |\n| Mỗi giờ | Hàng chờ, hết nguyên liệu | Chuyển người, tạm tắt món | Trưởng ca |\n| Mỗi tuần | Chỉ số dẫn dắt | Sửa ca, sửa phép thử | Trưởng quán |\n| Mỗi quý | OKR, thẻ điểm | Đổi ưu tiên, dừng dự án | Ban giám đốc |\n| Mỗi năm | Giả định gốc | Xem lại hướng đi | Chủ sở hữu |\n\n> [!EXAMPLE] Ví dụ 4: Ba màu báo động của Sương Mai\n> **Kế hoạch nửa đầu năm 2027:** doanh thu 30 tỷ đồng. **Thực tế:** 27,6 tỷ đồng, bằng **92%**.\n> **Xanh,** từ 95% trở lên: không họp.\n> **Vàng,** từ 85% đến dưới 95%: trong 5 ngày, người phụ trách phải nêu một nguyên nhân và một việc thử. Đây là trường hợp hiện tại.\n> **Đỏ,** dưới 85%: ban giám đốc họp trong 48 giờ, được phép dừng dự án khác để dồn nguồn lực.\n\nNgưỡng phải viết trước. Không có ngưỡng, mọi dao động nhỏ đều thành khủng hoảng và mọi khủng hoảng thật đều bị coi là dao động.\n\n## 2. Tám bước dẫn dắt thay đổi\n\nCông cụ mới chỉ là một nửa; nửa còn lại là con người. John Kotter gợi ý tám bước, ở bản mới có thể chạy song song chứ không nhất thiết lần lượt:\n\n1. Tạo cảm giác cấp bách.\n2. Lập nhóm dẫn dắt đủ uy tín.\n3. Hình thành tầm nhìn và các sáng kiến.\n4. Tập hợp nhiều người tự nguyện tham gia.\n5. Dẹp rào cản để người ta làm được.\n6. Tạo thắng lợi nhỏ sớm.\n7. Giữ đà.\n8. Biến thay đổi thành nếp làm việc.\n\n> [!EXAMPLE] Ví dụ 5: Ba trưởng quán không muốn đổi\n> **Lý do thật:** không phải \"ngại công nghệ\", mà sợ bị so sánh giữa các quán.\n> **Cách làm (bước 5 và 6):** quý đầu chỉ mỗi trưởng quán xem số của quán mình; mời một người vốn hay nghi ngờ dẫn thử nghiệm và kể lại kết quả.\n> **Kết quả giả định:** hai trong ba người tự xin dùng công cụ sau 6 tuần.\n\n## 3. Khi nào phải xem lại cả chiến lược?\n\n- **Giả định gốc sai:** khách quen không chịu cho số điện thoại dù đã đổi cách mời ba lần.\n- **Thực thi đúng mà kết quả vẫn không đến:** thời gian chờ đã giảm nhưng khách quen không ghé nhiều hơn. Khi đó một chữ \"nên\" trong bản đồ chiến lược đã sai.\n- **Cú sốc bên ngoài:** luật mới, đối thủ lớn mua lại nhà cung cấp chính.\n\nThực thi kém thì sửa cách làm; giả định sai thì sửa chiến lược. Nhầm hai trường hợp này là lỗi đắt nhất: thúc nhân viên chạy nhanh hơn trên con đường sai.\n\n> [!TIP] Góc nhìn Việt Nam: Đạo đức cũng là một ngưỡng\n> Theo dõi theo thời gian thực dễ trượt sang giám sát con người từng phút. Trước khi gắn camera đếm thao tác hay chấm điểm từng nhân viên bằng AI, hãy hỏi ba câu: có cần cho mục tiêu này không, người bị theo dõi có biết và đồng ý không, và có cách nhẹ hơn không. Luật về dữ liệu cá nhân và về AI đều đi theo hướng này.\n\n> [!WARNING] Lỗi hay gặp: Tuyên bố chiến thắng quá sớm\n> Hai quán thử thành công chưa phải là cả chuỗi đã đổi. Nếu ba tháng sau vẫn có người lén dùng phiếu giấy, thay đổi chưa thành nếp. Chỉ bỏ hẳn cách cũ khi cách mới chạy ổn cả vào ngày đông nhất.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Xếp loại chỉ số kết quả hay dẫn dắt: lợi nhuận quý; số cuộc gọi chăm sóc mỗi ngày; thị phần; phần trăm đơn giao đúng giờ hôm nay.\n2. Một thẻ điểm có trọng số 40, 30, 20, 10 và mức đạt 100%, 70%, 90%, 50%. Tính tổng điểm và chỉ ra dòng đáng lo nhất.\n3. Viết một OKR quý tới cho câu lạc bộ của bạn, với ba kết quả then chốt đo được.\n\n*Đáp án: 1) Kết quả; dẫn dắt; kết quả; dẫn dắt. 2) 40 + 21 + 18 + 5 = 84%. Đáng lo nhất là dòng đạt 50%, nhất là khi nó thuộc góc học hỏi. 3) Kiểm tra: kết quả then chốt là kết quả hay việc làm?*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n\n- [Kotter: tám bước dẫn dắt thay đổi (tiếng Anh)](https://kotterinc.com/8-step-process-for-leading-change/)\n- [What Matters: định nghĩa và ví dụ OKR (tiếng Anh)](https://www.whatmatters.com/faqs/okr-meaning-definition-example)\n\n> Nguồn: [Kotter, tám bước dẫn dắt thay đổi](https://kotterinc.com/8-step-process-for-leading-change/)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i08_fc",
      "moduleId": "sde_m08",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 8: Thực thi chiến lược số (8 thẻ)",
      "summary": "Tám khái niệm.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "sde_fc08_1",
            "front": "Chỉ số dẫn dắt",
            "back": "Báo trước kết quả và tác động được ngay tuần này."
          },
          {
            "id": "sde_fc08_2",
            "front": "Chỉ số kết quả",
            "back": "Cho biết đã thắng hay thua, khi đã muộn để sửa."
          },
          {
            "id": "sde_fc08_3",
            "front": "Bốn góc nhìn của BSC",
            "back": "Tài chính, khách hàng, quy trình nội bộ, học hỏi và phát triển."
          },
          {
            "id": "sde_fc08_4",
            "front": "Bản đồ chiến lược",
            "back": "Chuỗi nhân quả nối các mục tiêu, đọc từ dưới lên."
          },
          {
            "id": "sde_fc08_5",
            "front": "OKR",
            "back": "Một mục tiêu bằng lời và vài kết quả then chốt bằng số."
          },
          {
            "id": "sde_fc08_6",
            "front": "KPI khác OKR",
            "back": "KPI giữ việc đang chạy khỏe mạnh; OKR tạo ra thay đổi."
          },
          {
            "id": "sde_fc08_7",
            "front": "Ngưỡng báo động",
            "back": "Mức viết trước, vượt qua thì phải có hành động."
          },
          {
            "id": "sde_fc08_8",
            "front": "Sửa cách làm hay sửa chiến lược?",
            "back": "Thực thi kém thì sửa cách làm; giả định sai thì sửa chiến lược."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i08_quiz",
      "moduleId": "sde_m08",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 8: Thực thi chiến lược (9 câu • 14 phút)",
      "summary": "Chín câu, có bốn câu tình huống hoặc tính toán.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "sde_q08_1",
            "type": "SINGLE_CHOICE",
            "content": "Góc nhìn nào nằm ở gốc của chuỗi nhân quả trong thẻ điểm cân bằng?",
            "options": [
              {
                "id": "a",
                "text": "Tài chính"
              },
              {
                "id": "b",
                "text": "Học hỏi và phát triển"
              },
              {
                "id": "c",
                "text": "Khách hàng"
              },
              {
                "id": "d",
                "text": "Quy trình nội bộ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Con người, dữ liệu và công nghệ tạo ra quy trình tốt, rồi mới đến khách hàng và tài chính.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "sde_q08_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong OKR, chữ KR chỉ điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Kết quả then chốt đo được bằng số"
              },
              {
                "id": "b",
                "text": "Danh sách việc phải làm"
              },
              {
                "id": "c",
                "text": "Ngân sách của dự án"
              },
              {
                "id": "d",
                "text": "Tên người phụ trách"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "KR nêu điều sẽ khác đi, không nêu hoạt động.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "sde_q08_3",
            "type": "SINGLE_CHOICE",
            "content": "Theo Kotter, vì sao cần tạo thắng lợi nhỏ sớm?",
            "options": [
              {
                "id": "a",
                "text": "Để kết thúc dự án sớm"
              },
              {
                "id": "b",
                "text": "Để giảm lương"
              },
              {
                "id": "c",
                "text": "Để cho thấy thay đổi có tác dụng và giữ động lực"
              },
              {
                "id": "d",
                "text": "Để khỏi phải đào tạo"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thắng lợi nhỏ thuyết phục người còn nghi ngờ; nó không phải điểm kết thúc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "sde_q08_4",
            "type": "SINGLE_CHOICE",
            "content": "Với mục tiêu tăng khách quay lại, đâu là chỉ số dẫn dắt tốt?",
            "options": [
              {
                "id": "a",
                "text": "Lợi nhuận cả năm"
              },
              {
                "id": "b",
                "text": "Thị phần cuối năm"
              },
              {
                "id": "c",
                "text": "Tỷ lệ khách quay lại sau 6 tháng"
              },
              {
                "id": "d",
                "text": "Thời gian chờ trung bình giờ cao điểm tuần này"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Trưởng quán cải thiện được nó ngay tuần này; ba con số còn lại chỉ biết khi đã muộn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "sde_q08_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao gắn điểm OKR trực tiếp với tiền thưởng thường phản tác dụng?",
            "options": [
              {
                "id": "a",
                "text": "Vì luật cấm thưởng"
              },
              {
                "id": "b",
                "text": "Mọi người sẽ đặt mục tiêu thấp cho an toàn"
              },
              {
                "id": "c",
                "text": "Vì điểm OKR luôn bằng 1,0"
              },
              {
                "id": "d",
                "text": "Vì OKR không có con số"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mục tiêu tham vọng cần được phép không đạt hết.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "sde_q08_6",
            "type": "SINGLE_CHOICE",
            "content": "Thời gian chờ đã giảm đúng kế hoạch nhưng khách quen không ghé nhiều hơn. Nên hiểu thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Nhân viên chưa đủ cố gắng"
              },
              {
                "id": "b",
                "text": "Cần đo thời gian chờ thường xuyên hơn"
              },
              {
                "id": "c",
                "text": "Một giả định nhân quả trong bản đồ chiến lược có thể sai"
              },
              {
                "id": "d",
                "text": "Phải giảm thời gian chờ xuống bằng 0"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thực thi đã đạt, nên vấn đề nằm ở chữ \"nên\" nối hai mục tiêu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "sde_q08_7",
            "type": "SINGLE_CHOICE",
            "content": "Thẻ điểm có trọng số 40%, 30%, 20%, 10% và mức đạt 80%, 100%, 90%, 60%. Tổng điểm là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "86%"
              },
              {
                "id": "b",
                "text": "82,5%"
              },
              {
                "id": "c",
                "text": "90%"
              },
              {
                "id": "d",
                "text": "80%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "32 + 30 + 18 + 6 = 86. Con số 82,5% là trung bình cộng không có trọng số.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "sde_q08_8",
            "type": "SINGLE_CHOICE",
            "content": "Kết quả then chốt: giảm tỷ lệ giao trễ từ 20% xuống 8%. Cuối quý đạt 11%. Điểm là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "0,55"
              },
              {
                "id": "b",
                "text": "0,73"
              },
              {
                "id": "c",
                "text": "0,25"
              },
              {
                "id": "d",
                "text": "0,75"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "(20 − 11) / (20 − 8) = 9 / 12 = 0,75.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "sde_q08_9",
            "type": "SINGLE_CHOICE",
            "content": "Doanh thu quý bằng 83% kế hoạch. Theo ngưỡng của Sương Mai (xanh từ 95%, vàng từ 85%, đỏ dưới 85%), phải làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Không cần họp"
              },
              {
                "id": "b",
                "text": "Ban giám đốc họp trong 48 giờ và có thể dừng dự án khác"
              },
              {
                "id": "c",
                "text": "Đợi đến cuối năm"
              },
              {
                "id": "d",
                "text": "Hạ kế hoạch xuống cho bằng thực tế"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "83% nằm dưới 85% nên là mức đỏ. Sửa kế hoạch cho khớp chỉ giấu vấn đề.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i08_essay",
      "moduleId": "sde_m08",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 3, tiểu luận: Kế hoạch chiến lược số 24 tháng",
      "summary": "Tuần 6 đến 9: tiểu luận 15 đến 18 trang, từ chẩn đoán, lựa chọn, mô hình đến lộ trình và thực thi (50% theo đề cương).",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để sửa câu chữ, gợi ý phản biện và kiểm tra tính nhất quán. Lựa chọn chiến lược, số liệu và phần nhìn lại phải do nhóm tự viết. AI có thể bịa nguồn, nên phải mở và đọc từng nguồn. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm giữ nguyên, tuần 6 đến tuần 9. Đề tài **Kế hoạch chiến lược số 24 tháng cho một doanh nghiệp** *(CLO1, CLO2, CLO3, CLO4, CLO5)*. Tiểu luận dài 15 đến 18 trang, dùng lại và sửa kết quả của Bài tập 1 và 2.\n\n1. **Chẩn đoán** (2 đến 3 trang): vị thế hiện tại và một vấn đề cốt lõi, viết bằng một câu.\n2. **Lựa chọn** (3 trang): ít nhất hai phương án thật sự khác nhau, so sánh bằng QSPM hoặc bảng tiêu chí, và nói rõ bỏ phương án nào, vì sao.\n3. **Mô hình kinh doanh và đổi mới** (3 trang): dòng tiền trên một khách, kết quả thử nghiệm, điều đã sửa sau thử nghiệm.\n4. **Lộ trình công nghệ và dữ liệu** (3 trang): tự làm hay thuê trong 24 tháng, dữ liệu nào cần, rủi ro pháp lý về dữ liệu cá nhân và AI.\n5. **Thực thi** (3 trang): bản đồ chiến lược, thẻ điểm có trọng số, một OKR cho quý đầu, ngưỡng báo động và kế hoạch dẫn dắt thay đổi.\n6. **Phản biện và nhìn lại** (1 đến 2 trang): kịch bản nào làm kế hoạch này sai, ai chịu thiệt, và nhóm đã đổi ý ở đâu.\n\n**Sản phẩm:** một tệp tiểu luận, bảng tính, danh mục nguồn và bảng phân công có khai báo AI.\n\n> [!TIP] Kiểm tra sợi chỉ đỏ\n> Đọc lại chỉ câu đầu của mỗi phần. Nếu vấn đề ở phần 1 không còn xuất hiện trong thẻ điểm ở phần 5, bài viết đã lạc đường ở giữa.\n\n> [!WARNING] Kế hoạch mười sáng kiến\n> Doanh nghiệp nhỏ hiếm khi làm nổi hơn ba việc lớn trong một quý. Kế hoạch có mười sáng kiến thường là dấu hiệu nhóm chưa dám chọn. Hãy xếp thứ tự và gạch bớt.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Cấu trúc",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đủ sáu phần, vấn đề ở phần đầu được giải quyết ở phần cuối."
          },
          {
            "criterion": "Nội dung các phần (CLO1, CLO2, CLO3, CLO4)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Hai phương án thật sự khác nhau; phép tính đúng; lộ trình có tiền và người; thẻ điểm có chuỗi nhân quả."
          },
          {
            "criterion": "Lập luận (CLO2, CLO5)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Nói rõ vì sao bỏ phương án kia; xét kịch bản làm kế hoạch sai; bằng chứng đi trước ý kiến."
          },
          {
            "criterion": "Kết luận (CLO4, CLO5)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Có ngưỡng đổi hướng, người chịu trách nhiệm, việc của 30 ngày đầu và phần nhìn lại trung thực."
          },
          {
            "criterion": "Hình thức trình bày",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Trích dẫn thống nhất, bảng và hình có tên và nguồn, ít lỗi chính tả, khai báo việc dùng AI."
          }
        ]
      },
      "estimatedMinutes": 2100,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_stratdig_079771",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "sde_i08_final_quiz",
      "moduleId": "sde_m08",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Quản trị chiến lược trong môi trường số (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi hoàn thành tiểu luận nhóm.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "sde_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Điều gì phân biệt một chiến lược với một danh sách việc cần làm?",
            "options": [
              {
                "id": "a",
                "text": "Nó dài hơn"
              },
              {
                "id": "b",
                "text": "Nó do giám đốc ký"
              },
              {
                "id": "c",
                "text": "Nó nêu rõ lựa chọn và cả những điều sẽ không làm"
              },
              {
                "id": "d",
                "text": "Nó có nhiều con số hơn"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Không từ chối điều gì thì nguồn lực bị rải mỏng và không có chiến lược.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sde_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Mô hình PESTEL dùng để làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Quét các yếu tố vĩ mô bên ngoài doanh nghiệp"
              },
              {
                "id": "b",
                "text": "Chấm điểm nhân viên"
              },
              {
                "id": "c",
                "text": "Tính lợi nhuận mỗi đơn"
              },
              {
                "id": "d",
                "text": "Liệt kê năng lực nội bộ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sáu nhóm yếu tố là chính trị, kinh tế, xã hội, công nghệ, môi trường và pháp lý.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sde_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Trong Lean Startup, sản phẩm khả dụng tối thiểu được làm ra để làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Để bán bản rẻ cho khách nghèo"
              },
              {
                "id": "b",
                "text": "Để học được nhiều nhất với ít công sức nhất"
              },
              {
                "id": "c",
                "text": "Để khỏi phải hỏi khách"
              },
              {
                "id": "d",
                "text": "Để hoàn thiện mọi tính năng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nó là công cụ kiểm tra giả định, không phải bản thu nhỏ của sản phẩm cuối.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sde_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Hiệu ứng mạng lưới gián tiếp trên một nền tảng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Mạng internet chạy nhanh hơn"
              },
              {
                "id": "b",
                "text": "Nhân viên quen biết nhau hơn"
              },
              {
                "id": "c",
                "text": "Giá luôn giảm khi đông người"
              },
              {
                "id": "d",
                "text": "Thêm người ở phía này làm phía kia thấy có giá trị hơn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nhiều người bán thì người mua có lợi, và ngược lại.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sde_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Kaplan và Norton thêm ba góc nhìn phi tài chính vào thẻ điểm vì lý do gì?",
            "options": [
              {
                "id": "a",
                "text": "Vì luật kế toán yêu cầu"
              },
              {
                "id": "b",
                "text": "Để thay thế báo cáo tài chính"
              },
              {
                "id": "c",
                "text": "Để có đủ bốn phòng ban"
              },
              {
                "id": "d",
                "text": "Số liệu tài chính chỉ phản ánh điều đã xảy ra"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Ba góc nhìn kia cho biết điều gì sắp ảnh hưởng đến tài chính.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sde_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Trong CRISP-DM, việc nào phải làm trước khi mở dữ liệu ra xem?",
            "options": [
              {
                "id": "a",
                "text": "Chọn thuật toán"
              },
              {
                "id": "b",
                "text": "Vẽ bảng điều khiển"
              },
              {
                "id": "c",
                "text": "Hiểu rõ câu hỏi và quyết định kinh doanh"
              },
              {
                "id": "d",
                "text": "Mua thêm máy chủ"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Không biết sẽ quyết điều gì thì mọi phân tích đều đúng mà vô dụng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sde_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao công nghệ mua được trên thị trường hiếm khi tạo ra lợi thế lâu dài?",
            "options": [
              {
                "id": "a",
                "text": "Đối thủ cũng mua được, nên nó không hiếm và dễ chép"
              },
              {
                "id": "b",
                "text": "Vì công nghệ luôn hỏng"
              },
              {
                "id": "c",
                "text": "Vì khách không thích công nghệ"
              },
              {
                "id": "d",
                "text": "Vì nó làm tăng thuế"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lợi thế nằm ở dữ liệu, quy trình và con người dùng công nghệ đó.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sde_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Doanh nghiệp có IFE là 3,2 nhưng EFE là 1,9. Nhận định nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Yếu cả trong lẫn ngoài"
              },
              {
                "id": "b",
                "text": "Nội lực mạnh nhưng phản ứng yếu với bên ngoài"
              },
              {
                "id": "c",
                "text": "Sắp phá sản chắc chắn"
              },
              {
                "id": "d",
                "text": "Không cần thay đổi gì"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mức trung bình là 2,5: một điểm nằm trên, một điểm nằm dưới.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sde_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nên để hai người chấm riêng ma trận CPM rồi mới so sánh?",
            "options": [
              {
                "id": "a",
                "text": "Để tổng điểm tăng gấp đôi"
              },
              {
                "id": "b",
                "text": "Vì luật bắt buộc"
              },
              {
                "id": "c",
                "text": "Chỗ lệch nhau cho thấy điểm nào thiếu bằng chứng"
              },
              {
                "id": "d",
                "text": "Để khỏi cần nguồn"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Điểm chấm là phán đoán; so sánh giúp lộ ra phán đoán chủ quan.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sde_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Một phần mềm có 90% người dùng miễn phí. Điều gì quyết định mô hình này sống được hay không?",
            "options": [
              {
                "id": "a",
                "text": "Số lượt tải mỗi ngày"
              },
              {
                "id": "b",
                "text": "Màu sắc của ứng dụng"
              },
              {
                "id": "c",
                "text": "Số nhân viên"
              },
              {
                "id": "d",
                "text": "Chi phí phục vụ người miễn phí so với đóng góp của người trả tiền"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nếu mỗi người miễn phí tốn rất ít, phần nhỏ người trả tiền có thể nuôi cả hệ thống.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sde_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Hãng lớn thường bỏ qua đổi mới đột phá ở giai đoạn đầu vì sao?",
            "options": [
              {
                "id": "a",
                "text": "Nó phục vụ khách ít lời mà khách tốt nhất của họ chưa cần"
              },
              {
                "id": "b",
                "text": "Vì họ không đọc báo"
              },
              {
                "id": "c",
                "text": "Vì nó luôn bất hợp pháp"
              },
              {
                "id": "d",
                "text": "Vì nó đắt hơn ngay từ đầu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bỏ qua là quyết định hợp lý trong ngắn hạn, và đó chính là cái bẫy.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sde_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Một mô hình AI xếp hạng nhân viên theo số thao tác mỗi phút. Câu hỏi nào nên đặt ra đầu tiên?",
            "options": [
              {
                "id": "a",
                "text": "Màn hình hiển thị có đẹp không"
              },
              {
                "id": "b",
                "text": "Việc theo dõi này có cần thiết và nhân viên có biết, đồng ý không"
              },
              {
                "id": "c",
                "text": "Có thể đếm nhanh hơn không"
              },
              {
                "id": "d",
                "text": "Có nên công bố bảng xếp hạng không"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đo được chưa có nghĩa là nên đo; tính cần thiết và sự đồng ý đi trước kỹ thuật.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sde_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm viết kết quả then chốt là \"tổ chức mười buổi đào tạo\". Nên sửa thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Tăng lên hai mươi buổi"
              },
              {
                "id": "b",
                "text": "Nêu điều thay đổi sau đào tạo, đo được bằng số"
              },
              {
                "id": "c",
                "text": "Bỏ luôn mục tiêu"
              },
              {
                "id": "d",
                "text": "Thêm tên giảng viên"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Kết quả then chốt đo kết quả, không đếm hoạt động.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sde_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Phần mềm thuê ngoài giá 8 triệu đồng mỗi tháng, tự làm tốn 200 triệu ban đầu và 3 triệu mỗi tháng. Sau bao nhiêu tháng thì hai cách tốn bằng nhau?",
            "options": [
              {
                "id": "a",
                "text": "25 tháng"
              },
              {
                "id": "b",
                "text": "67 tháng"
              },
              {
                "id": "c",
                "text": "40 tháng"
              },
              {
                "id": "d",
                "text": "18 tháng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "200 / (8 − 3) = 40. Trước tháng thứ 40, thuê ngoài rẻ hơn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sde_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Dịch vụ thuê bao đóng góp 60.000 đồng mỗi khách mỗi tháng, tỷ lệ rời bỏ 5% mỗi tháng, CAC 400.000 đồng. LTV trên CAC là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "0,15"
              },
              {
                "id": "b",
                "text": "1,2"
              },
              {
                "id": "c",
                "text": "6,7"
              },
              {
                "id": "d",
                "text": "3"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "60.000 / 0,05 = 1.200.000 đồng; chia cho 400.000 được 3.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sde_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Ma trận CPM: doanh nghiệp A được 3, 2, 4 ở ba yếu tố có trọng số 0,5, 0,3, 0,2. Tổng điểm là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "2,9"
              },
              {
                "id": "b",
                "text": "3,0"
              },
              {
                "id": "c",
                "text": "9,0"
              },
              {
                "id": "d",
                "text": "2,5"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "1,5 + 0,6 + 0,8 = 2,9. Con số 3,0 là trung bình cộng không có trọng số.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sde_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Kết quả then chốt là tăng đơn đặt trước từ 40 lên 100 mỗi ngày. Cuối quý đạt 82. Điểm là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "0,7"
              },
              {
                "id": "b",
                "text": "0,82"
              },
              {
                "id": "c",
                "text": "0,42"
              },
              {
                "id": "d",
                "text": "0,3"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "(82 − 40) / (100 − 40) = 42 / 60 = 0,7. Phải trừ mức ban đầu trước khi chia.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sde_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Lớp học tiếng Anh nhỏ muốn chuyển thành nền tảng nối giáo viên với học viên. Việc nào nên làm trước?",
            "options": [
              {
                "id": "a",
                "text": "Viết ứng dụng đầy đủ cho cả nước"
              },
              {
                "id": "b",
                "text": "Ghép thủ công ở một quận để xem hai phía có quay lại không"
              },
              {
                "id": "c",
                "text": "Quảng cáo lớn cho học viên khi chưa có giáo viên"
              },
              {
                "id": "d",
                "text": "Thu phí cả hai phía thật cao ngay từ đầu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bắt đầu ở một chợ nhỏ và làm thủ công giúp giải bài toán con gà và quả trứng với chi phí thấp.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sde_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Báo cáo viết: từ khi có ứng dụng, doanh thu tăng 15%, vậy ứng dụng rất hiệu quả. Cùng thời gian, cả ngành tăng 13%. Phản biện nào đúng nhất?",
            "options": [
              {
                "id": "a",
                "text": "Con số 15% chắc chắn là sai"
              },
              {
                "id": "b",
                "text": "Ứng dụng chắc chắn làm giảm doanh thu"
              },
              {
                "id": "c",
                "text": "Phần lớn mức tăng có thể đến từ thị trường chung"
              },
              {
                "id": "d",
                "text": "Nên đo bằng số lượt tải"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "So với mốc chung, phần chênh chỉ khoảng 2 điểm phần trăm; cần nhóm đối chứng để biết chắc.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "sde_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Một chuỗi nhà sách đo được: 70% khách đến vì không gian ngồi đọc, 10% vì giá. Sàn thương mại điện tử bán sách rẻ hơn 25%. Hướng nào hợp với vị thế này nhất?",
            "options": [
              {
                "id": "a",
                "text": "Giảm giá sách 25% cho bằng sàn"
              },
              {
                "id": "b",
                "text": "Bỏ ghế ngồi để thêm kệ sách"
              },
              {
                "id": "c",
                "text": "Đóng hết cửa hàng và chỉ bán trên mạng"
              },
              {
                "id": "d",
                "text": "Kiếm tiền từ không gian, sự kiện và thẻ thành viên"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Cạnh tranh ở nơi khách đã chọn ta; đua giá là chơi trên sân của đối thủ.",
            "difficulty": "Vận dụng",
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
      "id": "sde_ann_welcome",
      "classId": "public_lms_stratdig_079771",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Quản trị chiến lược trong môi trường số (079771)!",
      "content": "Khóa học có 8 chương trong 9 tuần, bám theo đề cương 079771. Hãy đọc bài hướng dẫn học rồi vào Chương 1. Dữ liệu 18 quán và bảng mẫu cho bài tập nằm trong phần Tổng quan. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-27T12:00:00Z"
    }
  ]
}
SDE_SEED_JSON;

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
