<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Hệ thống thông tin quản lý (075399)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/managementInfoSystemsLmsSeed.ts (7 modules, 53 published items).
 */

function ensureManagementInfoSystemsFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_mis_075399';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['mis_i06_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'MIS_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_mis_075399",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "075399",
    "title": "Hệ thống thông tin quản lý (075399) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 075399 (3 tín chỉ, 10 tuần). Gồm 34 bài giảng ngắn, 34 video, 57 flashcard, 69 câu trắc nghiệm, 3 bài tập và ba tệp dữ liệu với 6.000 đơn giao hàng để thực hành. Bạn theo Bếp Ấm, một công ty đồ bếp hư cấu đang có ba con số tồn kho khác nhau: hiểu FRM, HRM, CRM, SCM, WMS, chọn ERP bằng tổng chi phí, quản lý và bảo vệ dữ liệu, tối ưu logistics, rồi khảo sát và thiết kế hệ thống cho một doanh nghiệp thật. Mỗi bài mở bằng một câu hỏi đời thường, có phép tính làm lại được và nguồn kèm ngày.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "MISY01",
    "coverTheme": "ocean-indigo",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "30 giờ lý thuyết + 30 giờ thực hành + 90 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1): Vận dụng kiến thức về hệ thống thông tin doanh nghiệp để nhận diện, thiết kế và triển khai các giải pháp công nghệ phù hợp với hoạt động của tổ chức.",
        "CLO2 (S2): Phân tích các quy trình nghiệp vụ và yêu cầu hệ thống trong doanh nghiệp để lựa chọn và triển khai các hệ thống như MIS, HRM, CRM, ERP một cách hiệu quả.",
        "CLO3 (S3): Ứng dụng các hệ thống thông tin quản lý như FRM, SCM, Logistics vào thực tiễn quản trị nhằm nâng cao hiệu quả vận hành và ra quyết định kinh doanh.",
        "CLO4 (S4): Giải quyết các vấn đề liên quan đến tích hợp, vận hành và tối ưu hệ thống thông tin trong môi trường doanh nghiệp hiện đại.",
        "CLO5 (A2): Thích ứng với sự thay đổi nhanh chóng của công nghệ và xu hướng số hóa trong quản trị doanh nghiệp thông qua việc cập nhật và nâng cấp hệ thống thông tin phù hợp."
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
          "week": "Tuần 1 (15g)",
          "topic": "Chương 1: Tổng quan về hệ thống thông tin quản lý",
          "activity": "Trên lớp. Bài 1.1 đến 1.6. Quiz, lập nhóm và tìm doanh nghiệp để khảo sát."
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Các hệ thống thông tin trong doanh nghiệp",
          "activity": "Trên lớp. Bài 2.1 đến 2.3. Vẽ sơ đồ thành phần cho Bài tập 1."
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 2: Các hệ thống thông tin trong doanh nghiệp",
          "activity": "Trên lớp. Bài 2.4 đến 2.7. Quiz, thảo luận và nộp Bài tập 1 (30%)."
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 3: ERP: hoạch định nguồn lực doanh nghiệp",
          "activity": "Trên lớp. Bài 3.1 đến 3.5. Tính tổng chi phí ba năm và làm quiz."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 4: Quản lý nguồn dữ liệu",
          "activity": "Trên lớp. Bài 4.1 đến 4.6. Truy vấn deliveries.csv và làm quiz."
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 5: Logistics và hệ thống thông tin",
          "activity": "Trên lớp. Bài 5.1 đến 5.5. Quiz và thuyết trình Bài tập 2 (20%)."
        },
        {
          "week": "Tuần 7 (15g)",
          "topic": "Chương 6: Thực hành phân tích hệ thống và dự án",
          "activity": "Trên lớp. Bài 6.1. Khảo sát doanh nghiệp thật."
        },
        {
          "week": "Tuần 8 (15g)",
          "topic": "Chương 6: Thực hành phân tích hệ thống và dự án",
          "activity": "Trên lớp. Bài 6.2 đến 6.3. Vẽ BPMN, DFD và ERD cho tiểu luận."
        },
        {
          "week": "Tuần 9 (15g)",
          "topic": "Chương 6: Thực hành phân tích hệ thống và dự án",
          "activity": "Trên lớp. Bài 6.4. So hai phương án, viết kế hoạch sự cố."
        },
        {
          "week": "Tuần 10 (15g)",
          "topic": "Chương 6: Thực hành phân tích hệ thống và dự án",
          "activity": "Trên lớp. Bài 6.5. Quiz, nộp tiểu luận (50%) và làm đề tổng hợp."
        }
      ],
      "capstoneScenario": {
        "title": "Đi theo một đơn hàng, sửa một quy trình, bảo vệ một đề nghị",
        "description": "Cả khóa, nhóm bạn làm việc như một nhóm tư vấn nhỏ: vẽ các hệ thống mà một đơn hàng đi qua ở một doanh nghiệp thật, đưa lời khuyên về logistics từ 6.000 đơn giao hàng, rồi viết tiểu luận thiết kế hệ thống có chi phí, lợi ích và rủi ro.",
        "deliverables": [
          "Hồ sơ thảo luận \"Một đơn hàng đi qua những hệ thống nào?\" (Tuần 3)",
          "Thuyết trình về hệ thống thông tin trong logistics (Tuần 6)",
          "Tiểu luận nhóm 3.000 đến 4.000 từ về một hệ thống (Tuần 10)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Dữ liệu giao hàng Bếp Ấm (CSV)",
          "url": "https://staging-store.vneconomics.com/assets/misy01/deliveries.csv",
          "category": "Dữ liệu thực hành"
        },
        {
          "name": "Luật Bảo vệ dữ liệu cá nhân 91/2025/QH15",
          "url": "https://thuvienphapluat.vn/van-ban/Bo-may-hanh-chinh/Luat-Bao-ve-du-lieu-ca-nhan-2025-so-91-2025-QH15-625628.aspx",
          "category": "Luật và chính sách"
        },
        {
          "name": "Luật An ninh mạng 116/2025: điểm chính, EY Việt Nam",
          "url": "https://www.ey.com/vi_vn/technical/tax/tax-and-law-updates/luat-an-ninh-mang-2025-cua-viet-nam-cac-diem-chinh-va-yeu-cau-tuan-thu",
          "category": "Luật và chính sách"
        },
        {
          "name": "Hóa đơn điện tử từ ngày 1/7/2026, Crowe Việt Nam",
          "url": "https://www.crowe.com/vn/vi-vn/news/e-invoices-and-electronic-documents-from-1-july-2026",
          "category": "Luật và chính sách"
        },
        {
          "name": "Chi phí logistics Việt Nam, Tạp chí Công Thương, 2026",
          "url": "https://tapchicongthuong.vn/toi-uu-hoa-chi-phi-logistics--tao-dong-luc-thuc-day-xuat-khau-552033.htm",
          "category": "Số liệu ngành"
        },
        {
          "name": "AI trong ERP đám mây, Gartner, 2026 (tiếng Anh)",
          "url": "https://www.gartner.com/en/newsroom/press-releases/2026-02-24-gartner-predicts-embedded-ai-in-cloud-erp-applications-will-drive-a-30-percent-faster-financial-close-by-2028",
          "category": "Số liệu ngành"
        },
        {
          "name": "bpmn.io: vẽ BPMN miễn phí (tiếng Anh)",
          "url": "https://bpmn.io",
          "category": "Học liệu mở"
        }
      ]
    },
    "createdAt": "2026-12-27T12:00:00Z",
    "updatedAt": "2026-12-27T12:00:00Z"
  },
  "modules": [
    {
      "id": "mis_m00",
      "classId": "public_lms_mis_075399",
      "title": "Tổng quan & Định hướng học tập (075399)",
      "description": "Lộ trình 10 tuần (150 giờ), giáo trình, dữ liệu Bếp Ấm và cách đánh giá.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "mis_m01",
      "classId": "public_lms_mis_075399",
      "title": "Chương 1: Tổng quan về hệ thống thông tin quản lý",
      "description": "Tuần 1 • CLO1 đến CLO5 • Dữ liệu và thông tin, năm thành phần, hạ tầng, cơ sở dữ liệu và xu hướng",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "mis_m02",
      "classId": "public_lms_mis_075399",
      "title": "Chương 2: Các hệ thống thông tin trong doanh nghiệp",
      "description": "Tuần 2 và 3 • CLO1 đến CLO5 • FRM, HRM, CRM, SCM, WMS, MIS, cách chọn hệ thống và Bài tập 1",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "mis_m03",
      "classId": "public_lms_mis_075399",
      "title": "Chương 3: ERP: hoạch định nguồn lực doanh nghiệp",
      "description": "Tuần 4 • CLO1 đến CLO5 • ERP là gì, kiến trúc, tích hợp nghiệp vụ, tổng chi phí và triển khai",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "mis_m04",
      "classId": "public_lms_mis_075399",
      "title": "Chương 4: Quản lý nguồn dữ liệu",
      "description": "Tuần 5 • CLO1 đến CLO5 • Dữ liệu gốc, kho dữ liệu, tập trung, phân tán, bảo mật và khai thác",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "mis_m05",
      "classId": "public_lms_mis_075399",
      "title": "Chương 5: Logistics và hệ thống thông tin",
      "description": "Tuần 6 • CLO1 đến CLO5 • Khái niệm, các bên, bên ngoài và bên trong, TMS, OTIF và Bài tập 2",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "mis_m06",
      "classId": "public_lms_mis_075399",
      "title": "Chương 6: Thực hành phân tích hệ thống và dự án",
      "description": "Tuần 7 đến 10 • CLO1 đến CLO5 • Khảo sát, BPMN, DFD, ERD, vận hành, tiểu luận và đề tổng hợp",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i00_guide",
      "moduleId": "mis_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 10 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 075399, cách học mỗi bài và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn **đi vào một doanh nghiệp, vẽ được dữ liệu của họ đang chạy thế nào, chỉ ra chỗ nghẽn và đề nghị một hệ thống có chi phí, lợi ích và rủi ro rõ ràng**. Bạn sẽ hiểu FRM, HRM, CRM, SCM, WMS, ERP và TMS qua việc chúng giải quyết, không phải qua danh sách tính năng.\n\nKhóa học bám theo đề cương **Hệ thống thông tin quản lý (075399)** của ngành Kinh tế số, 3 tín chỉ, **150 giờ**: 30 giờ lý thuyết, 30 giờ thực hành và 90 giờ tự học, ở đây chia thành 10 tuần. Đề cương không yêu cầu môn học trước. Bạn chỉ cần biết dùng bảng tính; vài câu lệnh SQL trong bài đều có sẵn để đọc và chạy lại.\n\n**Tài liệu theo đề cương:**\n\n- Phạm Thị Thanh Hồng (2022), *Giáo trình hệ thống thông tin quản lý*, NXB Bách Khoa Hà Nội (giáo trình chính).\n- Laudon và Laudon (2022), *Management Information Systems: Managing the Digital Firm*, Pearson. Đề cương còn ghi bản 2018 của cùng cuốn này.\n- Trần Thị Song Minh (chủ biên), Trương Văn Tú, Cao Đình Thi (2019), *Giáo trình Hệ thống thông tin quản lý*, Đại học Kinh tế Quốc dân.\n\nBài giảng, ví dụ và câu hỏi ở đây do ban biên tập **tự soạn** từ nguồn công khai, có ghi nguồn ở từng bài, không chép từ sách. Khi có khác biệt, hãy theo giáo trình và giảng viên của bạn.\n\n**Phần được thêm so với đề cương:** mục tiêu của đề cương nhắc tới khảo sát và phân tích chức năng nhưng các chương chưa có bài riêng, nên Chương 6 được viết thành năm bài thực hành: khảo sát, BPMN, DFD và ERD, vận hành và sự cố, dự án. Khóa học cũng thêm tổng chi phí sở hữu, luật an ninh mạng và dữ liệu cá nhân, AI trong hệ thống doanh nghiệp, và một bộ dữ liệu dùng chung. Luật và số liệu được kiểm tra đến ngày 27 tháng 12 năm 2026 và còn thay đổi, nên hãy tra lại trước khi dùng.\n\n## 2. Học mỗi bài thế nào?\n\n1. **Trả lời câu hỏi đầu bài** trong một phút, trước khi xem gì khác.\n2. **Xem video**, ghi một điều mới và một điều muốn kiểm tra. Video do các kênh bên ngoài thực hiện, một phần bằng tiếng Anh.\n3. **Đọc bài và làm lại phép tính** bằng máy tính bỏ túi hoặc bảng tính. Đổi một con số và xem kết luận còn đứng vững không.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n\n**Lịch 10 tuần, mỗi tuần 15 giờ:** Chương 1 tuần 1; Chương 2 tuần 2 và 3; Chương 3 tuần 4; Chương 4 tuần 5; Chương 5 tuần 6; Chương 6 từ tuần 7 đến tuần 10, đúng với 60 giờ thực hành của đề cương. Thảo luận ở tuần 3, thuyết trình ở tuần 6, tiểu luận ở tuần 10.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Làm việc nhóm | 30% | Bài tập 1 |\n| Thuyết trình nhóm | 20% | Bài tập 2 |\n| Tiểu luận cuối kỳ (nhóm) | 50% | Bài tập 3 |\n\nĐiểm tổng kết **trên hệ thống** gồm ba phần: bài tập 60%, quiz 20% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Theo đề cương, vắng **quá 20%** số buổi thì không được dự đánh giá cuối kỳ, và môn học đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn nguyên tắc khi thực hành\n\n- **Không cần trả tiền.** Bảng tính, DuckDB, bpmn.io và draw.io đều dùng miễn phí được.\n- **Xin phép trước khi khảo sát**, che dữ liệu cá nhân, và gửi lại cho doanh nghiệp một bản tóm tắt.\n- **Quy trình trước, phần mềm sau.** Luôn xét phương án không mua gì cả.\n- **Nói rõ điều chưa biết.** Ghi con số nào đo được, con số nào ước đoán.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i00_tools",
      "moduleId": "mis_m00",
      "itemType": "ARTICLE",
      "title": "Dữ liệu Bếp Ấm và sổ số chuẩn",
      "summary": "Ba tệp tải về được, từ điển dữ liệu, các con số để đối chiếu và bảng công thức.",
      "externalUrl": "",
      "contentText": "**Bếp Ấm** là công ty bán đồ bếp hư cấu dùng cho cả khóa. Mọi con số do máy tính mô phỏng hoặc do ban biên tập giả định để luyện tập, không phải của doanh nghiệp nào. Tiền trong tệp tính bằng **nghìn đồng**.\n\n## 1. Ba tệp dữ liệu\n\n| Tệp | Số dòng | Mỗi dòng là | Dùng ở bài |\n| :--- | ---: | :--- | :---: |\n| [deliveries.csv](https://staging-store.vneconomics.com/assets/misy01/deliveries.csv) | 6.000 | Một đơn online của tháng 11 năm 2026 | 1.3, 4.6, 5.1 - 5.5 |\n| [stock_count.csv](https://staging-store.vneconomics.com/assets/misy01/stock_count.csv) | 500 | Một mã hàng được đếm lại trong kho | 2.6 |\n| [customers_raw.csv](https://staging-store.vneconomics.com/assets/misy01/customers_raw.csv) | 60 | Một hồ sơ khách chưa làm sạch | 2.4 |\n\nBấm vào tên tệp để tải rồi mở bằng bảng tính. Tên và số điện thoại trong customers_raw.csv là giả. Với SQL, cài DuckDB (miễn phí) và chạy thử câu này trong thư mục chứa tệp:\n\n```sql\nSELECT carrier, zone, COUNT(*) AS orders, SUM(fee) AS total_fee\nFROM 'deliveries.csv'\nGROUP BY carrier, zone\nORDER BY carrier, zone;\n```\n\n## 2. Từ điển dữ liệu\n\n| Cột | Nghĩa | Ví dụ |\n| :--- | :--- | :--- |\n| order_id, order_date | Mã đơn, ngày đặt | N0001, 2026-11-01 |\n| zone | Tuyến gần hoặc xa | near, far |\n| carrier | Đơn vị giao: xe nhà, hãng A, hãng B | Own van, Carrier A |\n| promised_date, delivered_date | Ngày hẹn, ngày giao thật | 2026-11-03 |\n| qty_ordered, qty_delivered | Số lượng đặt, số lượng giao | 2, 2 |\n| fee | Cước của đơn, nghìn đồng | 26 |\n| system_qty, counted_qty | Số trong hệ thống, số đếm được | 40, 38 |\n| area, unit_cost | Khu kho; giá vốn một món, nghìn đồng | A, 120 |\n| record_id, full_name, phone, source | Mã hồ sơ, họ tên, điện thoại, nơi tạo | POS, Online |\n\n**Quy ước:** đúng hẹn khi delivered_date không muộn hơn promised_date; đủ hàng khi hai cột số lượng bằng nhau; OTIF khi cả hai cùng đúng.\n\n## 3. Sổ số chuẩn\n\nĐối chiếu mọi bài làm và mọi câu trả lời của AI với các bảng này.\n\n| Đơn vị giao | Đơn | Đúng hẹn | Đủ hàng | OTIF | Tổng cước (nghìn đồng) |\n| :--- | ---: | ---: | ---: | ---: | ---: |\n| Xe nhà | 1.800 | 1.728 | 1.764 | 94,0% | 14.400 |\n| Hãng A | 2.700 | 2.484 | 2.592 | 89,0% | 77.200 |\n| Hãng B | 1.500 | 1.188 | 1.344 | 75,0% | 42.600 |\n| **Tổng** | **6.000** | **5.400** | **5.700** | **87,0%** | **134.200** |\n\n| Khu kho | Mã đếm | Khớp | Độ chính xác |\n| :---: | ---: | ---: | ---: |\n| A | 200 | 190 | 95,0% |\n| B | 180 | 160 | 88,9% |\n| C | 120 | 80 | 66,7% |\n| **Tổng** | **500** | **430** | **86,0%** |\n\nTệp customers_raw.csv có 60 hồ sơ nhưng chỉ 48 người khác nhau khi so 9 số cuối của điện thoại.\n\n## 4. Bảng công thức\n\n| Tên | Công thức | Bài |\n| :--- | :--- | :---: |\n| Số mối nối điểm với điểm | n × (n - 1) / 2 | 3.2 |\n| Điểm đặt hàng lại | Bán mỗi ngày × số ngày chờ + tồn an toàn | 2.5 |\n| Tổng chi phí sở hữu | Chi một lần + chi mỗi tháng × số tháng | 3.4 |\n| Thời gian hoàn vốn | Chi một lần / (lợi ích - chi phí mỗi tháng) | 3.4 |\n| Giờ ngừng cho phép | Tổng giờ × (1 - tỷ lệ sẵn sàng) | 4.3 |\n| Thiệt hại kỳ vọng | Khả năng xảy ra × thiệt hại | 4.5 |\n| Điểm hòa vốn tự chở | Chi phí cố định / (cước thuê ngoài - chi phí biến đổi mỗi đơn) | 5.4 |\n| Chi phí thật mỗi đơn | Cước + tỷ lệ hỏng × chi phí một đơn hỏng | 5.5 |\n| Hiệu suất thời gian | Thời gian làm thật / tổng thời gian kéo dài | 6.2 |",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i00_logdoc",
      "moduleId": "mis_m00",
      "itemType": "DOCUMENT",
      "title": "Bài đọc: Chi phí logistics của Việt Nam",
      "summary": "Bài báo năm 2026, dùng cho Chương 5 và Bài tập 2.",
      "externalUrl": "https://tapchicongthuong.vn/toi-uu-hoa-chi-phi-logistics--tao-dong-luc-thuc-day-xuat-khau-552033.htm",
      "contentText": "Bài [Chi phí logistics của Việt Nam](https://tapchicongthuong.vn/toi-uu-hoa-chi-phi-logistics--tao-dong-luc-thuc-day-xuat-khau-552033.htm) đăng trên Tạp chí Công Thương ngày 22 tháng 9 năm 2026. Khi đọc, hãy tìm ba điều: chi phí logistics được tính trên mẫu số nào, tỷ trọng của từng loại đường vận chuyển, và mục tiêu tới năm 2035. Sau đó so với chi phí mỗi đơn của Bếp Ấm ở Bài 5.1.",
      "config": {},
      "estimatedMinutes": 12,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i01_what",
      "moduleId": "mis_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Ba con số cho một câu hỏi: hệ thống thông tin để làm gì?",
      "summary": "Phân biệt dữ liệu, thông tin, tri thức; định nghĩa hệ thống thông tin và lý do doanh nghiệp toàn cầu phụ thuộc vào nó.",
      "externalUrl": "https://www.youtube.com/watch?v=6i0g_yK78KA",
      "contentText": "> Câu hỏi của bài: **chị Thảo hỏi \"còn bao nhiêu nồi áp suất?\" và nhận ba con số khác nhau. Lỗi ở người, ở máy hay ở chỗ khác?**\n\nHọc xong bài này, bạn phân biệt được dữ liệu với thông tin và chỉ ra vì sao một câu hỏi đơn giản lại có nhiều đáp án *(CLO1)*.\n\n## 1. Gặp Bếp Ấm\n\n**Bếp Ấm** là một công ty hư cấu bán đồ bếp: 8 cửa hàng, một kho chính, kênh online, 120 nhân viên, doanh thu khoảng 10 tỷ đồng mỗi tháng. Giám đốc là chị Thảo, người phụ trách hệ thống là Long, thủ kho là chú Bình, kế toán trưởng là chị Nga. Cả khóa học đi cùng bốn người này.\n\nHôm nay phần mềm bán hàng báo còn 42 nồi, bảng tính của kho ghi 35, còn sổ kế toán ghi 51. Không ai nói dối. Phần mềm bán hàng chưa trừ đơn online, kho chưa ghi hàng trả về, kế toán chưa nhận phiếu xuất tuần này. Ba nơi ghi **cùng một sự việc vào ba thời điểm khác nhau**.\n\n## 2. Dữ liệu, thông tin, tri thức\n\n| | Là gì | Ở Bếp Ấm |\n| :--- | :--- | :--- |\n| Dữ liệu | Ghi chép thô về sự việc | \"K042, 3 cái, 14:05\" |\n| Thông tin | Dữ liệu đã xử lý, có nghĩa với một người | \"Nồi K042 bán 21 cái tuần này, gấp đôi tuần trước\" |\n| Tri thức | Hiểu biết giúp chọn việc cần làm | \"Trước Tết một tháng, nồi lớn bán nhanh, phải đặt sớm 3 tuần\" |\n\nThông tin tốt phải **đúng, đủ, kịp lúc, đúng người** và chi phí có được nó thấp hơn lợi ích nó mang lại. Con số 42 thiếu tính \"kịp lúc\", nên dù phần mềm chạy tốt, chị Thảo vẫn quyết định sai.\n\n## 3. Hệ thống thông tin là gì?\n\n**Hệ thống thông tin (information system)** là tập hợp con người, quy trình, dữ liệu và công nghệ phối hợp với nhau để **thu thập, xử lý, lưu trữ và phân phối thông tin**, phục vụ công việc hằng ngày và ra quyết định. Phần mềm chỉ là một mảnh. Bếp Ấm có đủ phần mềm nhưng chưa có hệ thống, vì chưa ai quy định hàng trả về phải ghi ở đâu và trước mấy giờ.\n\n> [!EXAMPLE] Ví dụ 1: Giá của một con số sai\n> **Tình huống:** tin vào con số 42, nhân viên online nhận đơn sỉ 40 nồi. Kho chỉ có 35. Bếp Ấm giao thiếu 5 nồi, mỗi nồi lãi 180 nghìn đồng, và phải giảm 5% cho cả đơn trị giá 32 triệu đồng để giữ khách.\n>\n> **Tính:** 5 × 180 = 900 nghìn đồng; 32 triệu × 5% = 1,6 triệu đồng. Tổng cộng 2,5 triệu đồng.\n>\n> **Rút ra:** giá trị của hệ thống thông tin nằm ở quyết định tốt hơn, không nằm ở màn hình đẹp hơn.\n\n## 4. Vì sao kinh doanh toàn cầu cần nó hơn?\n\nBếp Ấm nhập chảo từ Thái Lan và Trung Quốc. Một lô hàng đi qua nhà máy, hãng tàu, hải quan, kho: bốn tổ chức, ba ngôn ngữ, hai loại tiền. Không ai gọi điện hỏi từng chặng mỗi ngày được. Hệ thống thông tin cho phép nhiều tổ chức ở nhiều múi giờ **cùng nhìn vào một trạng thái**. Bù lại, công ty phải xử lý nhiều loại tiền, ngôn ngữ, luật thuế và luật dữ liệu khác nhau.\n\n> [!TIP] Thử với nơi bạn làm hoặc học\n> Chọn một câu hỏi đơn giản, ví dụ \"có bao nhiêu khách tuần này?\", rồi hỏi ba người ở ba bộ phận. Nếu các đáp án khác nhau, bạn vừa tìm được đề tài cho tiểu luận.\n\n> [!WARNING] Lỗi hay gặp\n> Gọi mọi phần mềm là \"hệ thống thông tin\". Mua phần mềm mới mà giữ cách ghi chép cũ thì chỉ có thêm con số thứ tư.\n\n> Nguồn: kiến thức chung của ngành; Bếp Ấm là tình huống hư cấu.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i01_how",
      "moduleId": "mis_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Hệ thống thông tin hoạt động thế nào và phục vụ ai?",
      "summary": "Chu trình đầu vào, xử lý, đầu ra, phản hồi và bốn loại hệ thống theo cấp quản lý.",
      "externalUrl": "https://www.youtube.com/watch?v=nQ4Q3iN7TMM",
      "contentText": "> Câu hỏi của bài: **cùng một hóa đơn, vì sao thu ngân cần thấy từng món còn chị Thảo chỉ cần thấy một dòng?**\n\nHọc xong bài này, bạn mô tả được một hệ thống theo bốn bước và ghép đúng loại hệ thống với cấp quản lý *(CLO1, CLO2)*.\n\n## 1. Bốn bước và một vòng phản hồi\n\n1. **Đầu vào:** thu ngân quét mã vạch, khách bấm đặt hàng.\n2. **Xử lý:** tính tiền, trừ tồn kho, ghi doanh thu.\n3. **Đầu ra:** hóa đơn cho khách, lệnh soạn hàng cho kho, dòng doanh thu cho kế toán.\n4. **Phản hồi:** tồn kho xuống dưới mức tối thiểu thì hệ thống báo đặt hàng. Đầu ra quay lại điều chỉnh hoạt động.\n\nThiếu bước phản hồi, hệ thống chỉ là cái máy ghi chép. Có phản hồi, nó giúp **kiểm soát**.\n\n## 2. Bốn loại hệ thống theo cấp quản lý\n\n| Loại | Người dùng | Câu hỏi trả lời được | Ở Bếp Ấm |\n| :--- | :--- | :--- | :--- |\n| **TPS**: xử lý giao dịch | Thu ngân, thủ kho | Đơn N0001 đã giao chưa? | Máy bán hàng |\n| **MIS**: báo cáo quản lý | Trưởng bộ phận | Tuần này giao trễ bao nhiêu phần trăm? | Báo cáo tuần của kho |\n| **DSS**: hỗ trợ quyết định | Quản lý, phân tích viên | Nếu đổi hãng vận chuyển thì chi phí thay đổi ra sao? | Bảng tính kịch bản |\n| **ESS**: hỗ trợ lãnh đạo | Ban giám đốc | Có nên mở thêm kho ở miền Bắc? | Màn hình tổng quan của chị Thảo |\n\nCác loại này xếp thành tầng: TPS tạo dữ liệu chi tiết, MIS gộp lại, DSS thử các giả định, ESS thêm thông tin bên ngoài. **Nền TPS sai thì mọi tầng trên đều sai.** Phần mềm ngày nay thường gộp nhiều loại trong một sản phẩm, nhưng câu hỏi \"phục vụ ai, trả lời gì?\" vẫn cần đặt ra.\n\n> [!EXAMPLE] Ví dụ 2: Một ngày của Bếp Ấm qua bốn tầng\n> **TPS:** tháng 11 có 6.000 đơn online và 14.000 hóa đơn tại cửa hàng, tức 20.000 giao dịch.\n>\n> **MIS:** gộp lại, giá trị trung bình là 500 nghìn đồng một giao dịch, doanh thu 10 tỷ đồng.\n>\n> **DSS:** nếu giao dịch online tăng 10% và giá trị giữ nguyên thì doanh thu tăng 600 × 500 = 300.000 nghìn đồng, tức 300 triệu đồng.\n>\n> **Rút ra:** mỗi tầng trả lời một câu hỏi khác nhau từ cùng một nguồn dữ liệu.\n\n> [!TIP] Hỏi ngược từ quyết định\n> Trước khi thiết kế báo cáo, hãy hỏi người nhận: \"Tuần trước anh chị đã quyết định điều gì, và lúc đó thiếu con số nào?\". Câu trả lời cho biết nên làm MIS hay DSS.\n\n> [!WARNING] Lỗi hay gặp\n> Đưa cho giám đốc báo cáo 40 trang đầy giao dịch. Càng lên cao, thông tin càng phải gọn và càng cần so với mục tiêu.\n\n> Nguồn: kiến thức chung về phân loại hệ thống thông tin; số liệu Bếp Ấm là mô phỏng.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i01_parts",
      "moduleId": "mis_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Năm thành phần và vai trò của công nghệ",
      "summary": "Con người, quy trình, dữ liệu, phần mềm, phần cứng và mạng; ba vai trò của CNTT; tìm mắt xích yếu.",
      "externalUrl": "https://www.youtube.com/watch?v=FrpTFwfd02E",
      "contentText": "> Câu hỏi của bài: **kho đã mua máy quét mã vạch, vì sao hàng vẫn soạn sai?**\n\nHọc xong bài này, bạn vẽ được sơ đồ thành phần của một hệ thống và tìm ra thành phần yếu nhất *(CLO1, CLO4)*.\n\n## 1. Năm thành phần\n\n| Thành phần | Câu hỏi kiểm tra | Ở kho Bếp Ấm |\n| :--- | :--- | :--- |\n| Con người | Ai làm, đã được hướng dẫn chưa? | 12 người, 7 người đã học dùng máy quét |\n| Quy trình | Làm theo thứ tự nào, ai kiểm? | Chưa bắt buộc quét khi đóng gói |\n| Dữ liệu | Ghi gì, mã có thống nhất không? | 38 mã hàng có hai mã vạch |\n| Phần mềm | Có làm đúng việc cần không? | Có chức năng cảnh báo quét sai |\n| Phần cứng và mạng | Có đủ, có ổn định không? | 4 máy quét, sóng yếu ở khu C |\n\nHai dòng cuối là **công nghệ thông tin (CNTT)**. Ba dòng đầu là nơi lỗi hay nằm nhất. Đi hết bảng, ta thấy câu trả lời cho câu hỏi đầu bài: máy quét tốt, nhưng quy trình không bắt buộc, dữ liệu mã vạch bị trùng và 5 người chưa được hướng dẫn.\n\nKhi vẽ sơ đồ thành phần (việc bạn sẽ làm ở Bài tập 1), hãy vẽ năm khối, rồi thêm mũi tên dữ liệu đi giữa các khối và ghi tên người chịu trách nhiệm cho từng khối.\n\n## 2. Ba vai trò của CNTT\n\n- **Tự động hóa:** làm nhanh hơn việc đang làm. In hóa đơn thay vì viết tay.\n- **Cung cấp thông tin:** cho thấy điều trước đây không thấy. Biết khu nào trong kho hay sai nhất.\n- **Thay đổi cách làm:** bỏ hẳn một bước hoặc tạo dịch vụ mới. Khách tự xem đơn đang ở đâu, không cần gọi tổng đài.\n\nPhần lớn tiền CNTT của doanh nghiệp nhỏ dừng ở vai trò thứ nhất. Lợi thế cạnh tranh thường nằm ở vai trò thứ hai và thứ ba, vì đối thủ khó sao chép quy trình và dữ liệu hơn là mua cùng một phần mềm.\n\n> [!EXAMPLE] Ví dụ 3: Mỗi lỗi giao thiếu tốn bao nhiêu?\n> **Dữ liệu:** tháng 11 có 6.000 đơn online, 5.700 đơn giao đủ hàng. Mỗi đơn thiếu tốn trung bình 120 nghìn đồng để giao bù và xin lỗi khách.\n>\n> **Tính:** 6.000 - 5.700 = 300 đơn, tức 5%; 300 × 120 = 36.000 nghìn đồng, là 36 triệu đồng mỗi tháng.\n>\n> **Nếu bắt buộc quét khi đóng gói:** Long ước tính lỗi còn 1,5%, tức 90 đơn. Tiết kiệm 210 × 120 = 25.200 nghìn đồng, là 25,2 triệu đồng mỗi tháng.\n>\n> **Rút ra:** sửa quy trình và dữ liệu thường rẻ hơn mua thêm thiết bị. Con số 1,5% là giả định, phải thử một tuần ở một bàn đóng gói trước.\n\n> [!TIP] Quy tắc mắt xích yếu\n> Chấm mỗi thành phần từ 1 đến 5. Đầu tư vào ô điểm thấp nhất trước, vì cả hệ thống chỉ mạnh bằng ô đó.\n\n> [!WARNING] Lỗi hay gặp\n> Vẽ sơ đồ chỉ có máy chủ, máy tính và mạng. Đó là sơ đồ hạ tầng, chưa phải sơ đồ hệ thống thông tin, vì thiếu người, quy trình và dữ liệu.\n\n> Nguồn: kiến thức chung; dữ liệu giao hàng tháng 11 là tệp mô phỏng deliveries.csv của khóa học.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i01_infra",
      "moduleId": "mis_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.4: Cơ sở hạ tầng: mua máy chủ hay thuê đám mây?",
      "summary": "Các lớp hạ tầng, ba kiểu dịch vụ đám mây, phần việc còn lại của khách hàng và cách so chi phí.",
      "externalUrl": "https://www.youtube.com/watch?v=lex-DYi1UpU",
      "contentText": "> Câu hỏi của bài: **thuê phần mềm trên đám mây rồi, công ty còn phải lo gì nữa?**\n\nHọc xong bài này, bạn phân biệt được IaaS, PaaS, SaaS và so sánh chi phí ba năm của hai phương án hạ tầng *(CLO1, CLO4)*.\n\n## 1. Các lớp của hạ tầng\n\n**Cơ sở hạ tầng CNTT** là phần nền mà mọi ứng dụng đứng lên: thiết bị của người dùng, mạng, máy chủ, nơi lưu trữ, hệ điều hành và hệ quản trị cơ sở dữ liệu. Người dùng ít khi để ý tới nó, cho đến khi mạng đứt đúng giờ cao điểm.\n\nTrước đây công ty tự mua tất cả, gọi là **tại chỗ (on-premises)**. **Điện toán đám mây** cho thuê từng lớp qua mạng, dùng bao nhiêu trả bấy nhiêu:\n\n| Kiểu | Nhà cung cấp lo | Bạn lo | Ví dụ |\n| :--- | :--- | :--- | :--- |\n| **IaaS**: thuê máy | Máy chủ, mạng, lưu trữ | Hệ điều hành, ứng dụng, dữ liệu | Máy chủ ảo chạy trang web |\n| **PaaS**: thuê nền tảng | Thêm hệ điều hành, cơ sở dữ liệu | Ứng dụng, dữ liệu | Nơi đội lập trình đưa ứng dụng lên |\n| **SaaS**: thuê phần mềm | Gần như toàn bộ kỹ thuật | Người dùng, quyền, dữ liệu, quy trình | Phần mềm kế toán trả theo tháng |\n\nNhìn cột \"Bạn lo\": dù thuê kiểu nào, **dữ liệu, tài khoản và quy trình vẫn là việc của bạn**. Người ta gọi đây là trách nhiệm chia sẻ.\n\n> [!EXAMPLE] Ví dụ 4: Ba năm, hai phương án\n> **Tự mua:** máy chủ và thiết bị mạng 250 triệu đồng, điện và phòng máy 3 triệu đồng một tháng, người trông máy bán thời gian 10 triệu đồng một tháng.\n>\n> **Tính:** 250 + (3 + 10) × 36 = 718 triệu đồng.\n>\n> **Thuê máy ảo:** 12 triệu đồng một tháng, vẫn cần 4 triệu đồng một tháng cho người quản lý: (12 + 4) × 36 = 576 triệu đồng.\n>\n> **Rút ra:** thuê rẻ hơn 142 triệu đồng trong ba năm và không phải bỏ 250 triệu đồng ngay. Nhưng nếu chạy đủ lâu và ổn định, tự mua có thể rẻ hơn: hãy luôn ghi rõ số năm so sánh. (Giá là giả định để luyện tính.)\n\n## 2. Chọn theo tiêu chí nào?\n\nNgoài tiền, hãy xét: tải có tăng giảm mạnh theo mùa không, mất mạng thì có bán hàng được không, dữ liệu có bắt buộc đặt ở trong nước không, và có ai đủ tay nghề trông máy không. Bếp Ấm bán gấp ba vào tháng trước Tết, nên đám mây hợp hơn vì thuê thêm được vài tuần rồi trả lại. Nhiều công ty chọn **lai (hybrid)**: máy bán hàng giữ một bản tại cửa hàng để bán được khi mất mạng, còn báo cáo chạy trên đám mây.\n\n> [!TIP] Ba câu phải hỏi nhà cung cấp SaaS\n> Tôi có tự xuất toàn bộ dữ liệu ra tệp mở được không? Dữ liệu nằm ở nước nào? Khi ngừng thuê, dữ liệu được giữ bao lâu và xóa ra sao? Ghi câu trả lời vào hợp đồng.\n\n> [!WARNING] Lỗi hay gặp\n> Nghĩ rằng \"lên đám mây là an toàn\". Phần lớn rò rỉ trên đám mây mà bạn đọc trên báo có phần lỗi cấu hình hoặc mật khẩu của chính khách hàng.\n\n> Nguồn: kiến thức chung về điện toán đám mây; các mức giá là giả định của khóa học.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i01_db",
      "moduleId": "mis_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.5: Cơ sở dữ liệu: bộ nhớ chung của doanh nghiệp",
      "summary": "Bảng, khóa chính, khóa ngoại, quan hệ một nhiều; vì sao bảng tính không thay được cơ sở dữ liệu.",
      "externalUrl": "https://www.youtube.com/watch?v=wMgirP7z4k8",
      "contentText": "> Câu hỏi của bài: **khách đổi số điện thoại, vì sao phải sửa ở bốn tệp mà vẫn sót?**\n\nHọc xong bài này, bạn thiết kế được ba bảng nhỏ có khóa nối đúng và giải thích lợi ích của việc chỉ ghi mỗi sự thật một lần *(CLO1, CLO2)*.\n\n## 1. Mỗi sự thật chỉ ghi một lần\n\n**Cơ sở dữ liệu** là tập dữ liệu có tổ chức, dùng chung cho nhiều người và nhiều phần mềm. **Hệ quản trị cơ sở dữ liệu (DBMS)** là phần mềm trông coi nó: ai được đọc, ai được sửa, hai người cùng sửa thì sao. Loại phổ biến nhất là **quan hệ**: dữ liệu nằm trong các bảng nối với nhau bằng khóa.\n\n| Bảng | Khóa chính | Cột khác | Khóa ngoại |\n| :--- | :--- | :--- | :--- |\n| customers | customer_id | full_name, phone | |\n| orders | order_id | order_date, status | customer_id |\n| order_lines | order_id + sku | qty, price | order_id, sku |\n| products | sku | name, unit_cost | |\n\n**Khóa chính** nhận ra duy nhất một dòng. **Khóa ngoại** trỏ sang khóa chính của bảng khác. Số điện thoại chỉ nằm ở bảng customers, nên sửa một chỗ là mọi đơn hàng đều đúng. Một khách có nhiều đơn, một đơn có nhiều dòng hàng: đó là quan hệ **một nhiều**.\n\n> [!EXAMPLE] Ví dụ 5: Bốn tệp hay bốn bảng?\n> **Hiện tại:** số điện thoại của khách nằm trong tệp bán hàng, tệp giao hàng, tệp bảo hành và tệp chăm sóc. Mỗi tháng có 150 khách đổi thông tin, mỗi lần sửa một tệp mất 2 phút.\n>\n> **Tính:** 150 × 4 × 2 = 1.200 phút, tức 20 giờ. Với một bảng chung: 150 × 2 = 300 phút, tức 5 giờ.\n>\n> **Lợi ích lớn hơn:** không còn cảnh shipper gọi nhầm số cũ vì tệp giao hàng bị sót.\n>\n> **Rút ra:** ghi một lần vừa tiết kiệm giờ vừa loại bỏ mâu thuẫn.\n\n## 2. Bảng tính khác cơ sở dữ liệu ở đâu?\n\n- **Kiểm tra khi nhập:** cơ sở dữ liệu từ chối đơn hàng của một khách không tồn tại. Bảng tính nhận mọi thứ bạn gõ.\n- **Nhiều người cùng dùng:** cơ sở dữ liệu xử lý hàng nghìn giao dịch cùng lúc mà không ghi đè lên nhau.\n- **Giao dịch trọn vẹn:** bán một nồi gồm trừ kho và cộng tiền; hoặc cả hai cùng xong, hoặc không việc nào được ghi.\n- **Phân quyền và nhật ký:** biết ai đã sửa, lúc nào.\n\nBảng tính vẫn rất tốt để phân tích thử và tính kịch bản. Dấu hiệu nên chuyển sang cơ sở dữ liệu: từ ba người cùng nhập, từ hai tệp phải khớp nhau, hoặc có tiền và hàng đi kèm.\n\n> [!TIP] Đặt mã trước khi đặt tên\n> Tên khách và tên hàng có thể trùng hoặc đổi. Hãy dùng một mã không mang nghĩa, không bao giờ dùng lại, làm khóa chính.\n\n> [!WARNING] Lỗi hay gặp\n> Lấy số điện thoại làm khóa chính của khách. Khách đổi số là mất lịch sử, còn hai người trong nhà dùng chung số thì bị gộp làm một.\n\n> Nguồn: kiến thức chung về cơ sở dữ liệu quan hệ.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i01_future",
      "moduleId": "mis_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.6: Công nghệ mới và triển vọng: chọn gì, bỏ qua gì?",
      "summary": "IoT, mã vạch và RFID, API, tác tử AI; số liệu 2026 và một phép thử bốn câu trước khi chi tiền.",
      "externalUrl": "https://www.youtube.com/watch?v=bWYA8S54T14",
      "contentText": "> Câu hỏi của bài: **nhà cung cấp nào cũng nói sản phẩm của họ \"có AI\". Làm sao biết thứ nào đáng tiền?**\n\nHọc xong bài này, bạn đánh giá được một công nghệ mới bằng bốn câu hỏi và nêu được giới hạn của tác tử AI *(CLO1, CLO5)*.\n\n## 1. Bốn nhóm công nghệ đang vào doanh nghiệp\n\n| Công nghệ | Làm được gì | Khi nào nên dùng |\n| :--- | :--- | :--- |\n| Mã vạch, RFID | Nhận diện hàng tự động; RFID đọc nhiều món cùng lúc, không cần nhìn thấy nhãn | Mã vạch: gần như luôn nên. RFID: hàng đắt, kiểm kê thường xuyên |\n| Internet vạn vật (IoT) | Cảm biến gửi nhiệt độ, vị trí | Kho lạnh, đội xe |\n| API | Cho hai phần mềm nói chuyện với nhau | Khi có người phải gõ lại dữ liệu |\n| Tác tử AI (AI agent) | Tự làm nhiều bước theo mục tiêu, trong quyền được cấp | Việc lặp lại, có quy tắc, sai thì sửa được |\n\n## 2. Số liệu năm 2026 nói gì?\n\nGartner dự báo ngày 24 tháng 2 năm 2026: đến năm 2027, 62% chi tiêu cho ERP đám mây sẽ dành cho giải pháp có AI, so với 14% năm 2024. Đó là **dự báo về tiền chi**, chưa phải bằng chứng về hiệu quả. Một khảo sát của ASUG, hội người dùng SAP tại Mỹ, hồi tháng 2 năm 2026 với 142 thành viên cho thấy 41% đang thử AI, 24% đang triển khai, chỉ 10% dùng ở quy mô toàn công ty.\n\n> [!EXAMPLE] Ví dụ 6: Bốn câu hỏi trước khi chi tiền\n> **Đề xuất:** tác tử AI tự đọc phiếu giao hàng của nhà cung cấp và nhập vào kho, giá 9 triệu đồng một tháng.\n>\n> **1. Việc nào nhẹ đi?** 300 chứng từ một ngày, mỗi tờ 2 phút, tức 10 giờ mỗi ngày. Với 26 ngày và 60 nghìn đồng một giờ, là 15.600 nghìn đồng, tức 15,6 triệu đồng một tháng.\n>\n> **2. Sai thì sao?** nếu vẫn phải kiểm lại 30% số phiếu thì chỉ tiết kiệm 70%, tức 10,9 triệu đồng.\n>\n> **3. Có cách nào rẻ hơn?** đề nghị ba nhà cung cấp lớn gửi tệp có cấu trúc, hoặc nối API.\n>\n> **4. Ai chịu trách nhiệm?** thủ kho vẫn là người xác nhận nhập kho.\n>\n> **Rút ra:** phần dư chỉ còn 1,9 triệu đồng một tháng, chưa đủ hấp dẫn. Hãy thử câu 3 trước.\n\n## 3. Triển vọng: ba điều gần như chắc chắn\n\n- **Hệ thống nối nhau nhiều hơn.** Hóa đơn điện tử, hợp đồng lao động điện tử, tờ khai hải quan: cơ quan nhà nước ngày càng nhận dữ liệu trực tiếp từ phần mềm của doanh nghiệp.\n- **Phần mềm già đi.** Hỗ trợ chính thức cho SAP ECC, bản ERP cũ rất phổ biến, kết thúc vào cuối năm 2027. Mọi hệ thống đều cần kế hoạch nâng cấp ngay từ ngày mua.\n- **Dữ liệu sạch là điều kiện của AI.** Tác tử AI đọc 38 mã hàng có hai mã vạch cũng nhầm như người.\n\n> [!TIP] Đọc quảng cáo công nghệ như đọc nhãn thực phẩm\n> Tìm ba dòng: ai đo, đo trên bao nhiêu đơn vị, đo ngày nào. Thiếu cả ba thì đó là lời chào hàng.\n\n> [!WARNING] Lỗi hay gặp\n> Cho tác tử AI quyền sửa kho và quyền trả tiền cùng lúc ngay tuần đầu. Hãy bắt đầu với quyền chỉ đọc, rồi quyền đề xuất, cuối cùng mới tới quyền thực hiện.\n\n> Nguồn: [Gartner, 24/2/2026 (tiếng Anh)](https://www.gartner.com/en/newsroom/press-releases/2026-02-24-gartner-predicts-embedded-ai-in-cloud-erp-applications-will-drive-a-30-percent-faster-financial-close-by-2028); [CIO, 12/5/2026, khảo sát ASUG (tiếng Anh)](https://www.cio.com/article/4170434/sap-customers-say-migration-is-eating-their-budgets-and-ai-is-next-in-line.html); [Crowe, 17/4/2026, thời hạn hỗ trợ SAP ECC (tiếng Anh)](https://www.crowe.com/id/insights/sap-ecc-support-ends-in-2027-what-leaders-should-do)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Xếp vào TPS, MIS, DSS hoặc ESS: báo cáo doanh thu tuần theo cửa hàng; máy quét ở quầy; bảng tính \"nếu giảm giá 10% thì sao\".\n2. Tự mua hệ thống tốn 180 triệu đồng ban đầu và 5 triệu đồng một tháng; thuê tốn 11 triệu đồng một tháng. Sau bao nhiêu tháng hai phương án tốn bằng nhau?\n3. Vẽ năm thành phần của hệ thống mượn sách ở thư viện trường bạn và chỉ ra mắt xích yếu nhất.\n\n> [!NOTE] Đáp án\n> Câu 1: MIS, TPS, DSS. Câu 2: 180 / (11 - 5) = 30 tháng; dùng lâu hơn 30 tháng thì tự mua rẻ hơn, nếu máy chưa phải thay. Câu 3: bài tốt có tên người chịu trách nhiệm cho từng thành phần và một bằng chứng cho mắt xích yếu.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i01_fc",
      "moduleId": "mis_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Tổng quan hệ thống thông tin (9 thẻ)",
      "summary": "Khái niệm, thành phần, hạ tầng và công nghệ mới.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mis_fc01_1",
            "front": "Dữ liệu khác thông tin",
            "back": "Dữ liệu là ghi chép thô; thông tin đã xử lý và có nghĩa với người dùng"
          },
          {
            "id": "mis_fc01_2",
            "front": "Năm thành phần của hệ thống thông tin",
            "back": "Con người, quy trình, dữ liệu, phần mềm, phần cứng và mạng"
          },
          {
            "id": "mis_fc01_3",
            "front": "TPS",
            "back": "Hệ thống xử lý giao dịch hằng ngày, nguồn dữ liệu của mọi tầng trên"
          },
          {
            "id": "mis_fc01_4",
            "front": "DSS",
            "back": "Hệ thống hỗ trợ quyết định, dùng để thử \"nếu… thì sao\""
          },
          {
            "id": "mis_fc01_5",
            "front": "SaaS",
            "back": "Thuê phần mềm qua mạng; bạn vẫn lo dữ liệu, tài khoản và quy trình"
          },
          {
            "id": "mis_fc01_6",
            "front": "Khóa chính",
            "back": "Cột nhận ra duy nhất một dòng trong bảng"
          },
          {
            "id": "mis_fc01_7",
            "front": "Khóa ngoại",
            "back": "Cột trỏ tới khóa chính của bảng khác"
          },
          {
            "id": "mis_fc01_8",
            "front": "API",
            "back": "Cổng để hai phần mềm trao đổi dữ liệu mà không cần gõ lại"
          },
          {
            "id": "mis_fc01_9",
            "front": "Phản hồi",
            "back": "Đầu ra quay lại điều chỉnh hoạt động, ví dụ báo đặt hàng khi tồn thấp"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i01_quiz",
      "moduleId": "mis_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Tổng quan hệ thống thông tin (8 câu • 12 phút)",
      "summary": "Kiểm tra khái niệm, bốn loại hệ thống, thành phần, đám mây, cơ sở dữ liệu và công nghệ mới.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "mis_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là thông tin chứ không phải dữ liệu thô?",
            "options": [
              {
                "id": "a",
                "text": "K042, 3 cái, 14:05"
              },
              {
                "id": "b",
                "text": "Danh sách mã vạch vừa quét"
              },
              {
                "id": "c",
                "text": "Tuần này nồi K042 bán gấp đôi tuần trước"
              },
              {
                "id": "d",
                "text": "Một tệp gồm các dòng giờ quét"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thông tin đã được xử lý, có so sánh và có nghĩa với người ra quyết định.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mis_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Hệ thống nào ghi nhận từng lần bán tại quầy?",
            "options": [
              {
                "id": "a",
                "text": "TPS"
              },
              {
                "id": "b",
                "text": "DSS"
              },
              {
                "id": "c",
                "text": "ESS"
              },
              {
                "id": "d",
                "text": "MIS"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "TPS xử lý giao dịch hằng ngày; các loại khác dùng lại dữ liệu của nó.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mis_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Kho có phần mềm và máy quét tốt nhưng quy trình không bắt buộc quét khi đóng gói. Nên sửa thành phần nào trước?",
            "options": [
              {
                "id": "a",
                "text": "Phần cứng"
              },
              {
                "id": "b",
                "text": "Quy trình"
              },
              {
                "id": "c",
                "text": "Phần mềm"
              },
              {
                "id": "d",
                "text": "Mạng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Công nghệ đã đủ; lỗi nằm ở chỗ không ai phải dùng nó.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mis_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Công ty thuê phần mềm kế toán dạng SaaS. Việc nào vẫn là của công ty?",
            "options": [
              {
                "id": "a",
                "text": "Thay ổ cứng máy chủ"
              },
              {
                "id": "b",
                "text": "Cập nhật hệ điều hành máy chủ"
              },
              {
                "id": "c",
                "text": "Trả tiền điện trung tâm dữ liệu"
              },
              {
                "id": "d",
                "text": "Khóa tài khoản của nhân viên đã nghỉ việc"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Người dùng, quyền, dữ liệu và quy trình luôn thuộc trách nhiệm của khách hàng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mis_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao không nên lấy số điện thoại làm khóa chính của bảng khách hàng?",
            "options": [
              {
                "id": "a",
                "text": "Vì số điện thoại quá dài"
              },
              {
                "id": "b",
                "text": "Vì cơ sở dữ liệu không lưu được số"
              },
              {
                "id": "c",
                "text": "Vì khóa chính phải là tên người"
              },
              {
                "id": "d",
                "text": "Vì số có thể đổi hoặc dùng chung"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khóa chính phải ổn định và duy nhất; số điện thoại không bảo đảm hai điều này.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mis_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Tự mua tốn 240 triệu đồng ban đầu và 6 triệu đồng một tháng; thuê tốn 14 triệu đồng một tháng. Trong 24 tháng, phương án nào rẻ hơn và rẻ hơn bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "Tự mua, rẻ hơn 48 triệu đồng"
              },
              {
                "id": "b",
                "text": "Thuê, rẻ hơn 192 triệu đồng"
              },
              {
                "id": "c",
                "text": "Thuê, rẻ hơn 48 triệu đồng"
              },
              {
                "id": "d",
                "text": "Hai phương án bằng nhau"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tự mua: 240 + 6 × 24 = 384. Thuê: 14 × 24 = 336. Chênh 48 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mis_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Một công ty có 4.000 đơn, tỷ lệ lỗi giảm từ 5% xuống 2%, mỗi lỗi tốn 150 nghìn đồng. Mỗi tháng tiết kiệm bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "18 triệu đồng"
              },
              {
                "id": "b",
                "text": "12 triệu đồng"
              },
              {
                "id": "c",
                "text": "30 triệu đồng"
              },
              {
                "id": "d",
                "text": "3 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giảm 3% của 4.000 là 120 lỗi; 120 × 150 = 18.000 nghìn đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mis_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Nhà cung cấp mời dùng tác tử AI tự duyệt và trả tiền cho nhà cung cấp hàng. Bước đầu tiên hợp lý nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Cấp toàn quyền để xem hết khả năng"
              },
              {
                "id": "b",
                "text": "Cho nó đọc và đề xuất, người có thẩm quyền duyệt chi"
              },
              {
                "id": "c",
                "text": "Từ chối mọi công cụ AI"
              },
              {
                "id": "d",
                "text": "Bỏ bước đối chiếu chứng từ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Trả tiền khó đảo ngược, nên bắt đầu từ quyền thấp và giữ người duyệt.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i02_map",
      "moduleId": "mis_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Bản đồ các hệ thống: bộ phận nào cần gì?",
      "summary": "Nhìn doanh nghiệp theo quy trình thay vì theo phòng ban; sáu hệ thống chức năng và điểm chạm giữa chúng.",
      "externalUrl": "https://www.youtube.com/watch?v=fXV5vcnch3Y",
      "contentText": "> Câu hỏi của bài: **một đơn online đi qua mấy bộ phận trước khi tiền về tài khoản?**\n\nHọc xong bài này, bạn vẽ được đường đi của một đơn hàng qua các bộ phận và gọi tên hệ thống phục vụ từng chặng *(CLO1, CLO2)*.\n\n## 1. Nhìn theo quy trình\n\nSơ đồ tổ chức cho biết ai báo cáo cho ai. Nó không cho biết công việc chảy thế nào. Một đơn online của Bếp Ấm đi qua sáu chặng:\n\n1. Khách đặt hàng và nhân viên xác nhận.\n2. Kho kiểm tồn và soạn hàng.\n3. Đơn vị giao hàng nhận và giao.\n4. Kế toán xuất hóa đơn và đối soát tiền thu hộ.\n5. Chăm sóc khách ghi nhận đánh giá, đổi trả.\n6. Mua hàng đặt bù khi tồn xuống thấp.\n\nMỗi lần chuyển chặng là một lần có thể mất dữ liệu. Hệ thống thông tin tốt được thiết kế theo **dòng chảy ngang** này, không theo từng phòng.\n\n## 2. Sáu hệ thống chức năng\n\n| Hệ thống | Quản lý gì | Người dùng chính | Bài |\n| :--- | :--- | :--- | :---: |\n| **FRM**: nguồn lực tài chính | Tiền, công nợ, sổ sách | Chị Nga | 2.2 |\n| **HRM**: nhân sự | Hồ sơ, chấm công, lương | Phòng nhân sự | 2.3 |\n| **CRM**: khách hàng | Hồ sơ khách, cơ hội bán, dịch vụ | Bán hàng | 2.4 |\n| **SCM**: chuỗi cung ứng | Dự báo, đặt hàng, nhà cung cấp | Mua hàng | 2.5 |\n| **WMS**: kho hàng | Vị trí, nhập, soạn, xuất | Chú Bình | 2.6 |\n| **MIS**: báo cáo quản lý | Con số gộp từ năm hệ thống kia | Chị Thảo, trưởng bộ phận | 2.7 |\n\nChú ý dòng cuối: MIS không đứng ngang hàng với năm hệ thống trên. Nó là **lớp báo cáo** lấy dữ liệu từ chúng. Trong nhiều sách, MIS còn là tên của cả môn học này.\n\n> [!EXAMPLE] Ví dụ 1: Đếm số lần gõ lại\n> **Quan sát:** tên, địa chỉ và mã hàng của một đơn được gõ ở phần mềm bán hàng, bảng tính kho, trang của hãng vận chuyển và phần mềm kế toán: 4 lần, mỗi lần khoảng 1 phút.\n>\n> **Tính:** chỉ lần đầu là cần. 3 lần thừa × 6.000 đơn = 18.000 phút, tức 300 giờ một tháng.\n>\n> **Rút ra:** đếm số lần gõ lại là cách nhanh nhất để tìm nơi cần nối hệ thống.\n\n> [!TIP] Đi theo một đơn hàng thật\n> Xin phép đi cùng một đơn từ lúc đặt đến lúc nhận tiền. Ghi ai chạm vào, mở phần mềm nào, chờ bao lâu. Nửa ngày như vậy đáng giá hơn mười cuộc họp.\n\n> [!WARNING] Lỗi hay gặp\n> Để mỗi phòng tự mua phần mềm hợp ý mình. Sáu phần mềm tốt không nối nhau tạo thành sáu hòn đảo, và nhân viên trở thành thuyền chở dữ liệu.\n\n> Nguồn: kiến thức chung; số lần gõ và thời gian là giả định của khóa học.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i02_frm",
      "moduleId": "mis_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: FRM: tiền đang ở đâu?",
      "summary": "Sổ cái và sổ chi tiết, tuổi nợ, vòng quay tiền mặt và hóa đơn điện tử theo Nghị định 254/2026.",
      "externalUrl": "https://www.youtube.com/watch?v=Wda0K93Nk0c",
      "contentText": "> Câu hỏi của bài: **báo cáo ghi lãi, vì sao cuối tháng vẫn thiếu tiền trả lương?**\n\nHọc xong bài này, bạn đọc được bảng tuổi nợ, tính vòng quay tiền mặt và nói rõ FRM lấy dữ liệu từ đâu *(CLO2, CLO3)*.\n\n## 1. FRM làm những gì?\n\n**Quản lý nguồn lực tài chính (FRM)** gồm kế toán tổng hợp, công nợ phải thu và phải trả, tiền mặt và ngân hàng, tài sản, ngân sách. Ở giữa là **sổ cái (general ledger)**. Mỗi mảng có **sổ chi tiết (subledger)** của mình: sổ phải thu ghi từng khách, sổ cái chỉ ghi tổng. Hai nơi phải khớp nhau từng đồng.\n\nKế toán không nên là nơi gõ dữ liệu. Khi hệ thống nối tốt, việc giao một đơn hàng tự sinh bút toán doanh thu, giá vốn và công nợ. Chị Nga chuyển từ việc nhập sang việc **kiểm tra ngoại lệ**.\n\n## 2. Tuổi nợ: khoản nào cần gọi hôm nay?\n\n> [!EXAMPLE] Ví dụ 2: 900 triệu đồng khách sỉ còn nợ\n> **Dữ liệu:** chưa đến hạn 540 triệu đồng; quá hạn dưới 30 ngày 216 triệu đồng; quá hạn trên 30 ngày 144 triệu đồng. Kinh nghiệm công ty: tỷ lệ mất lần lượt là 1%, 5% và 25%.\n>\n> **Tính:** 540 × 1% + 216 × 5% + 144 × 25% = 5,4 + 10,8 + 36 = 52,2 triệu đồng có thể mất.\n>\n> **Rút ra:** 16% số nợ gây ra 69% khoản có thể mất. FRM tốt mỗi sáng đưa danh sách nhóm này cho người bán, không đợi cuối quý.\n\n## 3. Lãi mà thiếu tiền\n\nBếp Ấm có 15 tỷ đồng hàng tồn, giá vốn hàng bán 7 tỷ đồng một tháng, phải thu 0,9 tỷ đồng trên doanh thu 10 tỷ đồng một tháng, phải trả nhà cung cấp 5,6 tỷ đồng. **Vòng quay tiền mặt** bằng số ngày tồn kho cộng số ngày phải thu trừ số ngày phải trả (tính 30 ngày một tháng):\n\n- Tồn kho: 15 / 7 × 30 = 64,3 ngày.\n- Phải thu: 0,9 / 10 × 30 = 2,7 ngày.\n- Phải trả: 5,6 / 7 × 30 = 24 ngày.\n- Vòng quay: 64,3 + 2,7 - 24 = 43 ngày.\n\nMỗi đồng bỏ ra mua hàng mất 43 ngày mới quay lại. Muốn có tiền trả lương, chỗ cần nhìn là **kho**, không phải phòng kế toán. Đây là lý do FRM phải nối với WMS và SCM.\n\n## 4. Nối với cơ quan thuế\n\nTừ ngày 1 tháng 7 năm 2026, hóa đơn và chứng từ điện tử theo Nghị định 254/2026/NĐ-CP và Thông tư 91/2026/TT-BTC. Theo bản tóm tắt của Crowe Việt Nam, người bán dùng hóa đơn có mã khởi tạo từ máy tính tiền gửi dữ liệu cho cơ quan thuế trong ngày; khi hệ thống hỏng, được lập hóa đơn trong 3 ngày làm việc sau khi khắc phục. Nghĩa là phần mềm bán hàng, kế toán và cổng thuế nay là một chuỗi: hãy hỏi nhà cung cấp về việc kết nối trước khi hỏi về giao diện.\n\n> [!TIP] Khóa sổ nhanh nhờ khớp hằng ngày\n> Mỗi ngày đối chiếu ba tổng: tiền theo máy bán hàng, tiền vào ngân hàng, doanh thu trên sổ cái. Lệch 1 ngày dễ tìm hơn lệch 30 ngày.\n\n> [!WARNING] Lỗi hay gặp\n> Cho cùng một người tạo nhà cung cấp mới, duyệt đơn mua và trả tiền. Phần mềm nào cũng phân quyền được; lỗi nằm ở chỗ không ai dùng tới. Bài 4.5 nói kỹ hơn.\n\n> Nguồn: [Crowe Việt Nam, 22/7/2026, hóa đơn điện tử theo Nghị định 254/2026](https://www.crowe.com/vn/vi-vn/news/e-invoices-and-electronic-documents-from-1-july-2026)",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i02_hrm",
      "moduleId": "mis_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: HRM: từ chấm công đến giữ người",
      "summary": "Vòng đời nhân viên trong hệ thống, tính lương tự động, chi phí nghỉ việc và hợp đồng lao động điện tử.",
      "externalUrl": "https://www.youtube.com/watch?v=Y72bRzL-bHU",
      "contentText": "> Câu hỏi của bài: **120 người, mỗi tháng tính lương mất bốn ngày. Phần mềm có rút xuống còn một buổi được không?**\n\nHọc xong bài này, bạn liệt kê được chức năng của HRM, tính chi phí nghỉ việc và nêu việc phải làm với dữ liệu nhân viên *(CLO2, CLO5)*.\n\n## 1. Một hồ sơ, sáu chặng\n\nHệ thống **quản lý nhân sự (HRM)** đi theo một người từ ngày nộp hồ sơ đến ngày nghỉ: **tuyển dụng, nhận việc, chấm công, trả lương, đào tạo và đánh giá, nghỉ việc**. Điểm mấu chốt là một hồ sơ gốc duy nhất. Khi hồ sơ gốc ghi \"nghỉ từ ngày 1\", tài khoản phần mềm phải khóa, lương phải dừng, thẻ kho phải thu. Ba việc ấy nằm ở ba bộ phận nên rất hay sót.\n\n> [!EXAMPLE] Ví dụ 3: Lương của một nhân viên kho\n> **Dữ liệu:** lương 9.360 nghìn đồng cho 26 ngày công, làm 24 ngày, tăng ca 10 giờ ngày thường. Một ngày 8 giờ.\n>\n> **Tính:** một ngày 9.360 / 26 = 360; một giờ 360 / 8 = 45. Lương ngày công 24 × 360 = 8.640. Tăng ca ngày thường trả ít nhất 150%: 10 × 45 × 1,5 = 675. Tổng 9.315 nghìn đồng trước bảo hiểm và thuế.\n>\n> **Rút ra:** công thức dễ; dữ liệu vào mới khó. Nếu giờ công tới từ máy chấm, 120 phiếu lương xong trong vài phút và thời gian còn lại dành cho kiểm ngoại lệ.\n\n## 2. Con số quản lý cần nhìn: nghỉ việc\n\nNăm qua có 30 người rời Bếp Ấm. Tỷ lệ nghỉ việc là 30 / 120 = 25%. Tuyển và kèm một người mới tốn khoảng 8 triệu đồng, vậy một năm mất 240 triệu đồng, chưa tính sai sót khi người mới soạn hàng. HRM nối với WMS có thể cho thấy: khu C sai nhiều nhất cũng là khu có nhiều người mới nhất. Đó là một **gợi ý cần kiểm tra**, chưa phải kết luận về nguyên nhân.\n\n## 3. Hợp đồng lao động điện tử\n\nNghị định 337/2025/NĐ-CP có hiệu lực từ ngày 1 tháng 1 năm 2026 quy định về hợp đồng lao động điện tử. Theo Thư viện Pháp luật, doanh nghiệp **không bắt buộc** phải dùng hình thức này. Theo MISA, Nghị quyết 44/2026/NQ-CP lùi thời hạn vận hành nền tảng quốc gia đến ngày 15 tháng 12 năm 2026, và từ ngày 1 tháng 1 năm 2027 hợp đồng điện tử mới phải đáp ứng điều kiện của nghị định. Nếu công ty định ký hợp đồng trên phần mềm HRM, hãy hỏi nhà cung cấp đã nối với nền tảng này chưa.\n\n> [!TIP] Danh sách ngày nghỉ việc\n> Trong HRM, đặt sẵn một danh sách chạy tự động khi có người nghỉ: khóa tài khoản, thu thiết bị, bàn giao khách, quyết toán lương. Mỗi mục có một người ký.\n\n> [!WARNING] Lỗi hay gặp\n> Để bảng lương và bản sao căn cước của cả công ty trong một thư mục chung. Đó là dữ liệu cá nhân, chỉ người cần dùng mới được mở, và phải ghi lại ai đã mở.\n\n> Nguồn: [Thư viện Pháp luật, 27/12/2025](https://thuvienphapluat.vn/ma-so-thue/phap-luat-thue/tu-172026-co-bat-buoc-su-dung-hop-dong-lao-dong-dien-tu-khong-217561.html); [MISA AMIS, 5/11/2026, nền tảng hợp đồng lao động điện tử](https://amis.misa.vn/259639/nen-tang-hop-dong-lao-dong-dien-tu/)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i02_crm",
      "moduleId": "mis_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.4: CRM: một khách, một hồ sơ",
      "summary": "Ba phần của CRM, gộp hồ sơ trùng trên tệp thật, phễu bán sỉ và ranh giới giữa hiểu khách với theo dõi khách.",
      "externalUrl": "https://www.youtube.com/watch?v=0ZHbTY_VBwI",
      "contentText": "> Câu hỏi của bài: **60 hồ sơ khách, nhưng thật ra có bao nhiêu người?**\n\nHọc xong bài này, bạn gộp đúng hồ sơ trùng, đọc phễu bán hàng và nối CRM với các hệ thống khác *(CLO2, CLO3)*.\n\n## 1. CRM gồm ba phần\n\n- **Tác nghiệp:** ghi cuộc gọi, báo giá, lịch hẹn, yêu cầu bảo hành.\n- **Phân tích:** nhóm khách, tính giá trị, dự đoán ai sắp rời đi.\n- **Cộng tác:** để cửa hàng, online và giao hàng cùng thấy một lịch sử.\n\nKhách không quan tâm bạn dùng phần mềm gì. Họ chỉ bực khi phải kể lại câu chuyện lần thứ ba.\n\n## 2. Gộp hồ sơ trùng\n\nMở tệp [customers_raw.csv](https://staging-store.vneconomics.com/assets/misy01/customers_raw.csv): 60 dòng lấy từ máy bán hàng và kênh online. Cùng một người có thể mang tên có dấu, không dấu, viết hoa, và số điện thoại viết theo bốn kiểu.\n\n> [!EXAMPLE] Ví dụ 4: Ba cách gộp, ba kết quả\n> **Cách 1, so số điện thoại y nguyên:** 60 số khác nhau, không gộp được ai.\n>\n> **Cách 2, bỏ dấu và viết thường rồi so tên:** còn 24 tên. Quá tay: hai người cùng tên bị nhập làm một.\n>\n> **Cách 3, bỏ dấu cách và dấu chấm, lấy 9 số cuối của điện thoại:** còn 48 khách. 12 hồ sơ là bản trùng, tức 20% số dòng.\n>\n> **Rút ra:** phải chuẩn hóa trước rồi mới so khớp, và chọn khóa ít trùng nhất. Trước khi gộp hẳn, cho người xem lại những cặp có tên khác nhau.\n\n## 3. Phễu bán sỉ\n\nQuý trước Bếp Ấm có 200 khách sỉ hỏi hàng, 80 người nhận báo giá, 20 người ký hợp đồng, mỗi hợp đồng trung bình 30 triệu đồng, tổng 600 triệu đồng. Tỷ lệ nhận báo giá 40%, tỷ lệ ký sau báo giá 25%. CRM cho thấy thời gian từ lúc hỏi đến lúc gửi báo giá trung bình là 3 ngày, vì người bán phải gọi kho hỏi tồn. Nếu CRM nối với WMS và gửi được báo giá trong ngày, giả sử 100 người nhận báo giá với cùng tỷ lệ ký, ta có 25 hợp đồng, tức 750 triệu đồng.\n\n> [!TIP] Ghi lý do mất đơn\n> Thêm một ô bắt buộc với bốn lựa chọn: giá, thời gian giao, không đủ hàng, không liên lạc được. Sau một quý, ô này có ích hơn mọi biểu đồ.\n\n> [!WARNING] Lỗi hay gặp\n> Thu thập mọi thứ \"phòng khi cần\". Theo Luật Bảo vệ dữ liệu cá nhân, chỉ thu dữ liệu phục vụ mục đích đã nói rõ với khách. Dữ liệu không thu thì không thể rò rỉ.\n\n> Nguồn: [Luật 91/2025/QH15, Thư viện Pháp luật](https://thuvienphapluat.vn/van-ban/Bo-may-hanh-chinh/Luat-Bao-ve-du-lieu-ca-nhan-2025-so-91-2025-QH15-625628.aspx); tệp khách là dữ liệu mô phỏng.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i02_scm",
      "moduleId": "mis_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.5: SCM: vì sao bán thêm 10 cái mà nhà máy làm thêm 80?",
      "summary": "Hiệu ứng roi da, chia sẻ dữ liệu, điểm đặt hàng lại và việc của hệ thống chuỗi cung ứng.",
      "externalUrl": "https://www.youtube.com/watch?v=4YqOqECbPH8",
      "contentText": "> Câu hỏi của bài: **khách chỉ mua thêm một chút, vì sao cuối chuỗi lại náo loạn?**\n\nHọc xong bài này, bạn giải thích được hiệu ứng roi da và tính điểm đặt hàng lại cho một mặt hàng *(CLO3)*.\n\n## 1. SCM lo việc gì?\n\n**Quản lý chuỗi cung ứng (SCM)** phối hợp dòng hàng, dòng thông tin và dòng tiền từ nhà cung cấp đến khách cuối. Phần mềm SCM có hai nửa: **lập kế hoạch** (dự báo, đặt bao nhiêu, khi nào) và **thực hiện** (đơn mua, theo dõi lô hàng, nhận hàng). Nửa đầu nhìn tới, nửa sau chạy hằng ngày.\n\n> [!EXAMPLE] Ví dụ 5: Con roi vung lên\n> **Cửa hàng:** mỗi tuần bán 100 cái chảo, tuần này bán 110. Lo thiếu, cửa hàng đặt kho 120, tức tăng 20.\n>\n> **Kho:** thấy đơn tăng 20, đặt nhà nhập khẩu 140, tức tăng 40.\n>\n> **Nhà nhập khẩu:** thấy tăng 40, đặt nhà máy 180, tức tăng 80.\n>\n> **Rút ra:** nhu cầu thật tăng 10%, nhà máy nhận mức tăng 80%. Mỗi tầng chỉ nhìn **đơn đặt của tầng dưới**, không nhìn sức mua thật, và cộng thêm phần dự phòng của mình.\n\nThuốc chữa là thông tin: cho mọi tầng cùng xem **số bán tại quầy**, đặt hàng nhỏ và đều hơn, bớt khuyến mãi giật cục. Đây là ví dụ rõ nhất về việc một hệ thống thông tin tạo ra tiền mà không cần thêm một nhân viên nào.\n\n## 2. Đặt lại khi nào?\n\n**Điểm đặt hàng lại** = nhu cầu mỗi ngày × số ngày chờ hàng + tồn an toàn. Nồi K042 bán 20 cái một ngày, chờ 15 ngày, tồn an toàn 60 cái: 20 × 15 + 60 = 360. Hệ thống báo đặt khi còn 360, không đợi hết. Nếu nhà cung cấp cho xem lịch sản xuất và thời gian chờ còn 10 ngày thì điểm đặt là 260, tức bớt được 100 cái nằm kho.\n\n| Dữ liệu cần chia sẻ | Từ ai | Để làm gì |\n| :--- | :--- | :--- |\n| Số bán theo ngày | Bếp Ấm | Nhà cung cấp đoán đúng nhu cầu |\n| Tồn sẵn có | Hai bên | Tránh đặt trùng |\n| Ngày dự kiến hàng về | Nhà cung cấp, hãng tàu | Hứa ngày giao đúng với khách |\n\n> [!TIP] Bắt đầu với ba nhà cung cấp\n> Chỉ cần chia sẻ một bảng số bán hằng tuần với ba nhà cung cấp lớn nhất. Không cần mua phần mềm mới để thử việc này.\n\n> [!WARNING] Lỗi hay gặp\n> Lấy số đơn đặt của cửa hàng làm nhu cầu để dự báo. Hãy dùng số bán thật, và nhớ ngày hết hàng thì số bán bằng 0 không có nghĩa là không ai mua.\n\n> Nguồn: kiến thức chung về chuỗi cung ứng; các con số trong ví dụ là giả định.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i02_wms",
      "moduleId": "mis_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.6: WMS: món hàng đang nằm ở ô nào?",
      "summary": "Năm bước trong kho, độ chính xác tồn kho trên tệp kiểm kê, và chuyện robot của Viettel Post, Yody.",
      "externalUrl": "https://www.youtube.com/watch?v=QDmtK-Rvof4",
      "contentText": "> Câu hỏi của bài: **chênh lệch tồn kho chỉ có 11 triệu đồng trên 4,6 tỷ đồng, vậy kho đang tốt?**\n\nHọc xong bài này, bạn mô tả được dòng hàng trong kho, tính độ chính xác tồn kho và chỉ ra khu cần sửa trước *(CLO2, CLO3)*.\n\n## 1. Năm bước trong kho\n\n1. **Nhận hàng:** quét, đếm, đối chiếu với đơn mua.\n2. **Cất hàng:** hệ thống chỉ ô kệ, người quét ô để xác nhận.\n3. **Soạn hàng:** gom nhiều đơn, đi một vòng ngắn nhất.\n4. **Đóng gói và kiểm:** quét lần cuối, sai mã thì máy kêu.\n5. **Xuất hàng:** bàn giao cho đơn vị vận chuyển, trạng thái đổi cho mọi người cùng thấy.\n\n**Hệ thống quản lý kho (WMS)** khác phần mềm đếm tồn thông thường ở một điểm: nó biết hàng **nằm ở ô nào** và ra lệnh cho từng người bước tiếp theo.\n\n## 2. Đo độ chính xác\n\nChú Bình cho đếm 500 mã hàng và so với hệ thống, kết quả ở tệp [stock_count.csv](https://staging-store.vneconomics.com/assets/misy01/stock_count.csv). Mỗi mã khớp số lượng thì tính là đúng.\n\n| Khu | Số mã | Khớp | Độ chính xác | Chênh lệch ròng | Tổng độ lệch |\n| :---: | ---: | ---: | ---: | ---: | ---: |\n| A | 200 | 190 | 95,0% | -2,9 | 5,4 |\n| B | 180 | 160 | 88,9% | -5,0 | 11,3 |\n| C | 120 | 80 | 66,7% | -3,1 | 25,7 |\n| Cộng | 500 | 430 | 86,0% | -11,0 | 42,3 |\n\nTiền trong bảng tính bằng triệu đồng.\n\n> [!EXAMPLE] Ví dụ 6: Thiếu và thừa che lấp nhau\n> **Chênh lệch ròng:** giá trị theo hệ thống 4.626 triệu đồng, đếm thật thấp hơn 11 triệu đồng, tức 0,24%. Nhìn rất đẹp.\n>\n> **Tổng độ lệch:** cộng độ lớn của mọi sai lệch, không trừ nhau, được 42,3 triệu đồng, gần gấp bốn. Có 45 mã thiếu và 25 mã thừa.\n>\n> **Rút ra:** kế toán quan tâm chênh lệch ròng; khách hàng chịu hậu quả của tổng độ lệch. Bắt đầu sửa ở khu C: chỉ có 24% số mã nhưng chiếm 57% số mã sai.\n\nĐếm cả kho mỗi năm một lần là quá muộn. **Kiểm kê cuốn chiếu** đếm vài chục mã mỗi ngày: hàng nhóm A (ít mã, nhiều doanh thu) đếm mỗi tháng, nhóm còn lại đếm thưa hơn.\n\n## 3. Góc nhìn Việt Nam: robot trong kho\n\nTheo Znews ngày 8 tháng 2 năm 2025, Viettel Post dùng khoảng 200 robot tự hành tại kho Hà Nội và cho biết năng lực xử lý lên khoảng 4 triệu bưu kiện một ngày. Chuỗi thời trang Yody dùng 48 robot phân loại của Viettel Post cùng phần mềm WMS, công suất tới 36.000 sản phẩm một ngày (Người Quan Sát, ngày 8 tháng 1 năm 2025). Hai nơi có điểm chung: **mã hàng chuẩn và WMS có trước, robot đến sau**. Các con số về hiệu quả do doanh nghiệp tự công bố.\n\n> [!TIP] Đặt hàng bán chạy ở tầm tay\n> Xem 20 mã được soạn nhiều nhất tháng qua và chuyển chúng về gần bàn đóng gói. Việc này không tốn tiền phần mềm và giảm đường đi ngay trong tuần.\n\n> [!WARNING] Lỗi hay gặp\n> Sửa thẳng con số trên hệ thống cho khớp với kệ mà không ghi lý do. Lần sau lệch tiếp và không ai biết vì sao. Mỗi lần điều chỉnh phải có mã lý do.\n\n> Nguồn: [Znews, 8/2/2025](https://znews.vn/tham-vong-cua-viettel-post-post1530083.html); [Người Quan Sát, 8/1/2025](https://nguoiquansat.vn/robot-made-by-viettel-post-giup-giai-bai-toan-kho-cua-yody-tang-gap-doi-nang-suat-xu-ly-100-000-san-pham-moi-ngay-190729.html); tệp kiểm kê là mô phỏng.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i02_mis",
      "moduleId": "mis_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.7: MIS và chọn hệ thống: mua cái nào trước?",
      "summary": "Báo cáo định kỳ, báo cáo ngoại lệ, báo cáo theo yêu cầu; chấm điểm ưu tiên các hệ thống theo quy trình.",
      "externalUrl": "https://www.youtube.com/watch?v=C956Zy5sy7o",
      "contentText": "> Câu hỏi của bài: **ngân sách chỉ đủ cho một hệ thống năm nay. Chọn FRM, HRM, CRM, SCM hay WMS?**\n\nHọc xong bài này, bạn thiết kế được một báo cáo ngoại lệ và dùng bảng điểm có trọng số để chọn hệ thống làm trước *(CLO1, CLO2, CLO4)*.\n\n## 1. Ba loại báo cáo quản lý\n\n| Loại | Khi nào | Ở Bếp Ấm |\n| :--- | :--- | :--- |\n| Định kỳ | Theo lịch cố định | Doanh thu 8 cửa hàng mỗi thứ Hai |\n| Ngoại lệ | Chỉ khi vượt ngưỡng | Khu kho có độ chính xác dưới 90% |\n| Theo yêu cầu | Khi có câu hỏi mới | Hãng vận chuyển nào hay trễ ở tuyến xa? |\n\nBáo cáo ngoại lệ tiết kiệm thời gian nhất vì nó im lặng khi mọi thứ ổn. Áp ngưỡng 90% vào bảng ở Bài 2.6: khu A 95,0% không báo, khu B 88,9% và khu C 66,7% phải báo. Chị Thảo đọc hai dòng thay vì ba, và với 40 khu thì khác biệt lớn hơn nhiều.\n\n## 2. Chấm điểm để chọn\n\nĐừng hỏi \"phần mềm nào hay nhất\". Hãy hỏi \"quy trình nào đang đau nhất và ta có làm nổi không\". Nhóm của Long chấm từ 1 đến 5 theo ba tiêu chí có trọng số:\n\n| Hệ thống | Lợi ích (50%) | Dễ làm (30%) | Hệ khác cần nó (20%) | Điểm |\n| :--- | :---: | :---: | :---: | :---: |\n| FRM | 3 | 4 | 5 | 3,7 |\n| HRM | 2 | 4 | 1 | 2,4 |\n| CRM | 3 | 3 | 2 | 2,8 |\n| SCM | 4 | 2 | 3 | 3,2 |\n| WMS | 5 | 3 | 4 | 4,2 |\n\n> [!EXAMPLE] Ví dụ 7: Kết quả có vững không?\n> **Kết quả gốc:** WMS dẫn đầu với 4,2, FRM thứ hai với 3,7.\n>\n> **Thử đổi trọng số thành 30%, 40%, 30%:** WMS = 1,5 + 1,2 + 1,2 = 3,9; FRM = 0,9 + 1,6 + 1,5 = 4,0.\n>\n> **Rút ra:** thứ hạng đảo khi coi trọng \"dễ làm\". Bảng điểm không ra quyết định thay bạn; nó cho thấy nhóm đang bất đồng ở trọng số hay ở điểm. Bếp Ấm chọn WMS vì đã đo được 300 đơn giao thiếu mỗi tháng.\n\nCó một câu hỏi nữa: nếu cả năm hệ thống đều cần, có nên mua một bộ thống nhất? Đó là chủ đề của Chương 3.\n\n> [!TIP] Viết tiêu chí trước khi xem giới thiệu\n> Chốt trọng số trước khi gặp người bán phần mềm. Sau một buổi giới thiệu đẹp mắt, ai cũng vô tình nâng trọng số của tính năng vừa thấy.\n\n> [!WARNING] Lỗi hay gặp\n> Đặt ngưỡng cảnh báo quá chặt. Ngày nào cũng có 50 cảnh báo thì không ai đọc cảnh báo nào nữa.\n\n> Nguồn: phương pháp chấm điểm có trọng số là kiến thức chung; điểm số là giả định.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Mở stock_count.csv, tính lại độ chính xác của ba khu bằng bảng tính.\n2. Một mặt hàng bán 12 cái một ngày, chờ hàng 20 ngày, tồn an toàn 40. Điểm đặt hàng lại là bao nhiêu?\n3. Một quán cà phê 3 chi nhánh nên bắt đầu với hệ thống nào? Dùng bảng điểm ba tiêu chí và nói rõ giả định.\n\n> [!NOTE] Đáp án\n> Câu 1: A 95,0%, B 88,9%, C 66,7%. Câu 2: 12 × 20 + 40 = 280 cái. Câu 3: nhiều đáp án đúng; bài tốt có trọng số viết trước, một bằng chứng cho mỗi điểm và thử đổi trọng số một lần.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i02_fc",
      "moduleId": "mis_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Các hệ thống chức năng (10 thẻ)",
      "summary": "FRM, HRM, CRM, SCM, WMS và MIS.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mis_fc02_1",
            "front": "FRM",
            "back": "Hệ thống quản lý nguồn lực tài chính: sổ cái, công nợ, tiền, ngân sách"
          },
          {
            "id": "mis_fc02_2",
            "front": "Vòng quay tiền mặt",
            "back": "Số ngày tồn kho + số ngày phải thu - số ngày phải trả"
          },
          {
            "id": "mis_fc02_3",
            "front": "Tuổi nợ",
            "back": "Chia công nợ theo số ngày quá hạn để biết gọi ai trước"
          },
          {
            "id": "mis_fc02_4",
            "front": "HRM",
            "back": "Theo nhân viên từ tuyển dụng đến nghỉ việc với một hồ sơ gốc"
          },
          {
            "id": "mis_fc02_5",
            "front": "CRM",
            "back": "Ghi, phân tích và chia sẻ quan hệ với khách trên một hồ sơ chung"
          },
          {
            "id": "mis_fc02_6",
            "front": "Hiệu ứng roi da",
            "back": "Dao động nhỏ ở khách trở thành dao động lớn ở đầu chuỗi"
          },
          {
            "id": "mis_fc02_7",
            "front": "Điểm đặt hàng lại",
            "back": "Nhu cầu mỗi ngày × số ngày chờ + tồn an toàn"
          },
          {
            "id": "mis_fc02_8",
            "front": "WMS",
            "back": "Biết hàng ở ô nào và ra lệnh từng bước trong kho"
          },
          {
            "id": "mis_fc02_9",
            "front": "Kiểm kê cuốn chiếu",
            "back": "Đếm vài chục mã mỗi ngày thay vì đếm cả kho một lần"
          },
          {
            "id": "mis_fc02_10",
            "front": "Báo cáo ngoại lệ",
            "back": "Chỉ xuất hiện khi con số vượt ngưỡng"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i02_quiz",
      "moduleId": "mis_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Các hệ thống chức năng (9 câu • 15 phút)",
      "summary": "Kiểm tra tài chính, nhân sự, khách hàng, chuỗi cung ứng, kho và cách chọn hệ thống.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "mis_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Hệ thống nào chỉ cho nhân viên ô kệ cần đến để lấy hàng?",
            "options": [
              {
                "id": "a",
                "text": "CRM"
              },
              {
                "id": "b",
                "text": "HRM"
              },
              {
                "id": "c",
                "text": "WMS"
              },
              {
                "id": "d",
                "text": "FRM"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "WMS quản lý vị trí và ra lệnh từng bước trong kho.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mis_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Sổ chi tiết phải thu và sổ cái phải có quan hệ nào?",
            "options": [
              {
                "id": "a",
                "text": "Tổng của sổ chi tiết bằng số trên sổ cái"
              },
              {
                "id": "b",
                "text": "Sổ chi tiết luôn lớn hơn"
              },
              {
                "id": "c",
                "text": "Hai sổ độc lập, không cần so"
              },
              {
                "id": "d",
                "text": "Sổ cái chỉ ghi khách nợ quá hạn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sổ cái ghi tổng, sổ chi tiết ghi từng khách; lệch nhau là có lỗi.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mis_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Tệp khách có số điện thoại viết nhiều kiểu và nhiều người trùng tên. Cách gộp nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Gộp theo tên đã bỏ dấu"
              },
              {
                "id": "b",
                "text": "Chuẩn hóa điện thoại rồi gộp theo điện thoại"
              },
              {
                "id": "c",
                "text": "Gộp theo điện thoại viết y nguyên"
              },
              {
                "id": "d",
                "text": "Xóa mọi dòng không có dấu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chuẩn hóa trước thì các kiểu viết khác nhau của cùng một số mới khớp; tên thì hay trùng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mis_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Điều gì làm giảm hiệu ứng roi da nhiều nhất?",
            "options": [
              {
                "id": "a",
                "text": "Mỗi tầng giữ thêm hàng dự phòng"
              },
              {
                "id": "b",
                "text": "Đặt đơn lớn và thưa hơn"
              },
              {
                "id": "c",
                "text": "Khuyến mãi mạnh hơn"
              },
              {
                "id": "d",
                "text": "Mọi tầng cùng xem số bán thật"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Dao động phình lên vì mỗi tầng chỉ thấy đơn của tầng dưới.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mis_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Chênh lệch tồn kho ròng gần bằng 0 nhưng khách vẫn hay bị giao thiếu. Giải thích nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Phần mềm kế toán bị hỏng"
              },
              {
                "id": "b",
                "text": "Khách đếm sai"
              },
              {
                "id": "c",
                "text": "Kho không có hàng"
              },
              {
                "id": "d",
                "text": "Mã thừa và mã thiếu bù trừ nhau trong tổng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hãy xem tổng độ lệch và tỷ lệ mã khớp, không chỉ chênh lệch ròng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mis_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Tồn kho 12 tỷ đồng, giá vốn 6 tỷ đồng một tháng, phải thu 4 ngày, phải trả 30 ngày. Vòng quay tiền mặt là bao nhiêu (tháng 30 ngày)?",
            "options": [
              {
                "id": "a",
                "text": "94 ngày"
              },
              {
                "id": "b",
                "text": "26 ngày"
              },
              {
                "id": "c",
                "text": "34 ngày"
              },
              {
                "id": "d",
                "text": "60 ngày"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tồn kho 12 / 6 × 30 = 60 ngày; 60 + 4 - 30 = 34.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mis_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Một mã hàng bán 8 cái một ngày, chờ 25 ngày, tồn an toàn 50. Hiện còn 240 cái. Hệ thống nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Báo đặt hàng, vì điểm đặt là 250"
              },
              {
                "id": "b",
                "text": "Chưa cần báo, vì còn 30 ngày bán"
              },
              {
                "id": "c",
                "text": "Chỉ báo khi còn 50 cái"
              },
              {
                "id": "d",
                "text": "Giảm giá để bán nhanh"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "8 × 25 + 50 = 250, mà tồn chỉ còn 240.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mis_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Trọng số: lợi ích 60%, dễ làm 40%. CRM được 4 và 3; HRM được 3 và 5. Hệ thống nào điểm cao hơn?",
            "options": [
              {
                "id": "a",
                "text": "CRM, 3,6 so với 3,4"
              },
              {
                "id": "b",
                "text": "HRM, 3,8 so với 3,6"
              },
              {
                "id": "c",
                "text": "Bằng nhau, đều 3,5"
              },
              {
                "id": "d",
                "text": "CRM, 3,8 so với 3,6"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "CRM = 2,4 + 1,2 = 3,6; HRM = 1,8 + 2,0 = 3,8.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mis_q02_9",
            "type": "SINGLE_CHOICE",
            "content": "Một nhân viên lương 7.800 nghìn đồng cho 26 ngày công, làm đủ và tăng ca 8 giờ ngày thường ở mức 150%. Tổng lương là bao nhiêu (ngày 8 giờ)?",
            "options": [
              {
                "id": "a",
                "text": "8.100 nghìn đồng"
              },
              {
                "id": "b",
                "text": "11.700 nghìn đồng"
              },
              {
                "id": "c",
                "text": "8.250 nghìn đồng"
              },
              {
                "id": "d",
                "text": "7.950 nghìn đồng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Một giờ 7.800 / 26 / 8 = 37,5; tăng ca 8 × 37,5 × 1,5 = 450; cộng 7.800 được 8.250.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 8
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i02_orderpath",
      "moduleId": "mis_m02",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, nhóm: Một đơn hàng đi qua những hệ thống nào?",
      "summary": "Tuần 1 đến 3: khảo sát một doanh nghiệp thật, vẽ sơ đồ thành phần và thảo luận 20 phút, chấm theo rubric làm việc nhóm của đề cương.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để hỏi lại khái niệm, gợi ý câu hỏi phỏng vấn và kiểm tra chính tả. Sơ đồ, thời gian đo được và nhận định phải do nhóm tự làm từ doanh nghiệp đã gặp. Cuối bài ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 5 người, làm từ tuần 1, thảo luận trước lớp ở tuần 3. Đề tài: **\"Một đơn hàng đi qua những hệ thống nào?\"** tại một doanh nghiệp thật mà nhóm ghé được: quán ăn, cửa hàng, xưởng nhỏ *(CLO1, CLO2, CLO4)*:\n\n1. **Xin phép và hẹn gặp.** Nói rõ mục đích học tập, hỏi được ghi gì, chụp gì. Đặt tên giả cho doanh nghiệp nếu họ muốn.\n2. **Vẽ sơ đồ thành phần** như Bài 1.3: con người, quy trình, dữ liệu, phần mềm, phần cứng và mạng, kèm mũi tên dữ liệu và người chịu trách nhiệm.\n3. **Đi theo một đơn** từ lúc khách đặt tới lúc tiền vào sổ. Ghi mỗi lần gõ lại dữ liệu và bấm giờ ít nhất năm lượt.\n4. **Xếp các phần mềm đang dùng** vào bản đồ FRM, HRM, CRM, SCM, WMS, MIS ở Chương 2. Ô nào trống thì ghi việc đó đang làm bằng gì.\n5. **Thảo luận 20 phút trước lớp:** 8 phút trình bày, 12 phút trả lời. Nhóm nghe phải nêu một điểm nghẽn mà nhóm trình bày chưa thấy và một rủi ro về dữ liệu.\n\n**Sản phẩm:** tệp 4 đến 6 trang gồm sơ đồ thành phần, hành trình của đơn, bảng bấm giờ, bản đồ hệ thống, bảng phân công, câu hỏi đã nhận và câu trả lời. Chưa tìm được doanh nghiệp thì dùng Bếp Ấm và ba tệp dữ liệu ở phần Tổng quan. Số trang là gợi ý của khóa mở; tại trường, hãy theo quy định của giảng viên.\n\n> [!TIP] Hỏi về lần gần nhất\n> \"Đơn gần nhất bị trục trặc là khi nào, chuyện gì xảy ra?\" cho bạn nhiều hơn \"quy trình ở đây thế nào?\".\n\n> [!WARNING] Chụp lộ dữ liệu khách\n> Che tên, số điện thoại và địa chỉ trước khi đưa ảnh vào bài. Đó là dữ liệu cá nhân của người chưa đồng ý với bạn.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Thái độ tham gia (CLO4)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Tích cực, đúng giờ, phân công rõ, xin phép doanh nghiệp và che dữ liệu cá nhân."
          },
          {
            "criterion": "Kỹ năng thảo luận (CLO2)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Trình bày rõ, lắng nghe, trả lời bằng điều đã quan sát; ai cũng được nói."
          },
          {
            "criterion": "Chất lượng đóng góp ý kiến (CLO1, CLO2)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Sơ đồ đủ năm thành phần, hành trình của đơn có bấm giờ, bản đồ hệ thống đúng, nêu được điểm nghẽn có bằng chứng."
          }
        ]
      },
      "estimatedMinutes": 240,
      "sortOrder": 9
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i03_what",
      "moduleId": "mis_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: ERP: một cơ sở dữ liệu cho cả công ty",
      "summary": "ERP là gì, khác gì một bộ phần mềm rời, dấu hiệu cần và chưa cần ERP.",
      "externalUrl": "https://www.youtube.com/watch?v=5-yJU2WKuNc",
      "contentText": "> Câu hỏi của bài: **công ty đã có năm phần mềm tốt, vì sao còn nói tới phần mềm thứ sáu tên là ERP?**\n\nHọc xong bài này, bạn giải thích được ERP bằng một câu và nhận ra khi nào doanh nghiệp chưa nên mua *(CLO1, CLO2)*.\n\n## 1. Một câu định nghĩa\n\n**ERP (hoạch định nguồn lực doanh nghiệp)** là một hệ thống gồm nhiều phân hệ, từ bán hàng, mua hàng, kho, sản xuất tới tài chính và nhân sự, **cùng dùng một cơ sở dữ liệu**. Khi kho xuất 10 nồi, tồn kho, công nợ và sổ cái đổi trong cùng một giao dịch. Nó không phải là phần mềm thứ sáu; nó thay năm hòn đảo bằng một lục địa.\n\n| | Phần mềm rời | ERP |\n| :--- | :--- | :--- |\n| Dữ liệu | Mỗi nơi một bản | Một bản chung |\n| Quy trình | Theo từng phòng | Xuyên suốt các phòng |\n| Tùy chỉnh | Dễ đổi từng cái | Phải theo khung chung |\n| Rủi ro khi hỏng | Một phòng dừng | Cả công ty có thể dừng |\n\nHai dòng cuối nhắc rằng ERP không chỉ có lợi. Nó đòi doanh nghiệp **chuẩn hóa cách làm**, và điều đó khó hơn cài phần mềm.\n\n## 2. Khi nào cần, khi nào chưa?\n\nDấu hiệu nên xem xét: cùng một con số có nhiều đáp án, khóa sổ quá 10 ngày, nhân viên gõ lại dữ liệu hằng ngày, mở thêm chi nhánh thì phải chép lại mọi thứ. Dấu hiệu chưa nên: dưới 10 nhân viên, quy trình đổi mỗi tháng, chưa ai chịu trách nhiệm về mã hàng, hoặc giám đốc chỉ muốn \"có cho bằng người ta\".\n\n> [!EXAMPLE] Ví dụ 1: Lợi ích của ERP với Bếp Ấm\n> **Giảm giao thiếu:** 25,2 triệu đồng một tháng (Bài 1.3).\n>\n> **Bớt gõ chứng từ:** 15,6 triệu đồng một tháng (Bài 1.6).\n>\n> **Bớt hàng tồn:** từ 15 xuống 12 tỷ đồng, chi phí giữ hàng 1,5% một tháng: 3.000 × 1,5% = 45 triệu đồng.\n>\n> **Rút ra:** tổng 85,8 triệu đồng một tháng, và hơn một nửa đến từ kho. Đây là lợi ích **nếu mọi thứ đạt kế hoạch**; Bài 3.4 sẽ thử khi chỉ đạt một nửa.\n\n## 3. Góc nhìn Việt Nam: Vinamilk\n\nTheo MISA AMIS, Vinamilk dùng ERP từ năm 2007 và kết hợp sản phẩm của nhiều hãng: Oracle, SAP cho quan hệ khách hàng và Microsoft cho báo cáo. Bài học cho sinh viên: ngay cả doanh nghiệp lớn cũng ít khi dùng **một** hãng cho tất cả; điều quan trọng là các phần nối được với nhau. Bài viết của MISA là bài giới thiệu của một nhà cung cấp phần mềm, nên hãy tìm thêm báo cáo thường niên khi viết tiểu luận.\n\n> [!TIP] Hỏi về một ngày bình thường\n> Khi nghe giới thiệu ERP, đừng xem các biểu đồ. Hãy yêu cầu họ làm trọn một đơn hàng của bạn, từ báo giá đến lúc thu tiền, bằng dữ liệu của bạn.\n\n> [!WARNING] Lỗi hay gặp\n> Nghĩ ERP sẽ \"tự sửa\" quy trình rối. Nó làm quy trình rối chạy nhanh hơn và lộ rõ hơn.\n\n> Nguồn: [MISA AMIS, 31/8/2023, ERP của Vinamilk](https://amis.misa.vn/67089/he-thong-erp-cua-vinamilk/)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i03_arch",
      "moduleId": "mis_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Kiến trúc ERP: ba tầng, một lõi, nhiều mối nối",
      "summary": "Tầng giao diện, tầng ứng dụng, tầng dữ liệu; lõi sạch; nối điểm với điểm hay qua trục tích hợp.",
      "externalUrl": "https://www.youtube.com/watch?v=5uq5wCCXvwU",
      "contentText": "> Câu hỏi của bài: **sửa một ô trên màn hình bán hàng, vì sao có công ty phải chờ sáu tháng?**\n\nHọc xong bài này, bạn vẽ được kiến trúc ba tầng và tính số mối nối của hai kiểu tích hợp *(CLO1, CLO4)*.\n\n## 1. Ba tầng\n\n1. **Tầng giao diện:** trình duyệt, điện thoại, máy bán hàng. Người dùng thấy tầng này.\n2. **Tầng ứng dụng:** quy tắc nghiệp vụ, ví dụ \"đơn trên 50 triệu đồng phải có trưởng phòng duyệt\".\n3. **Tầng dữ liệu:** cơ sở dữ liệu chung. Không ai được vào thẳng tầng này để sửa số.\n\nTách tầng giúp đổi giao diện mà không đụng dữ liệu, và mọi thay đổi đều đi qua quy tắc. Khi ERP chạy trên đám mây, nhà cung cấp trông tầng hai và ba; doanh nghiệp cấu hình quy tắc.\n\n## 2. Cấu hình, mở rộng, sửa lõi\n\n| Cách | Ví dụ | Khi nâng cấp |\n| :--- | :--- | :--- |\n| **Cấu hình:** chọn trong các tùy chọn có sẵn | Bật bước duyệt đơn lớn | Giữ nguyên |\n| **Mở rộng:** viết phần riêng bên ngoài, nối qua API | Trang tra cứu bảo hành | Kiểm tra lại mối nối |\n| **Sửa lõi:** đổi mã gốc của ERP | Đổi cách tính giá vốn | Phải làm lại, có khi kẹt ở bản cũ |\n\nĐây là câu trả lời cho câu hỏi đầu bài: công ty đã sửa lõi quá nhiều nên mọi thay đổi đều nguy hiểm. Lời khuyên phổ biến hiện nay là giữ **lõi sạch (clean core)**: cấu hình trước, mở rộng sau, gần như không sửa lõi.\n\n## 3. Nối điểm với điểm hay qua trục?\n\n> [!EXAMPLE] Ví dụ 2: Sáu hệ thống cần bao nhiêu mối nối?\n> **Nối điểm với điểm:** 6 × (6 - 1) / 2 = 15 mối nối nếu hệ nào cũng cần nói chuyện với hệ nào.\n>\n> **Qua trục tích hợp (middleware):** 6 mối nối, mỗi hệ nối vào trục một lần.\n>\n> **Thêm hệ thống thứ bảy:** cách đầu có thể cần thêm 6 mối nối, thành 21; cách sau thêm 1.\n>\n> **Rút ra:** với hai, ba hệ thống, nối thẳng là đủ. Từ năm hệ thống trở lên, trục tích hợp hoặc ERP bắt đầu đáng tiền.\n\nNgười ta cũng nói tới **ERP ghép (composable)**: một lõi nhỏ gồm tài chính và kho, cộng các dịch vụ chuyên biệt nối qua API. Cách này linh hoạt nhưng đòi công ty có người hiểu tích hợp.\n\n> [!TIP] Xin sơ đồ mối nối\n> Bất kỳ hệ thống nào cũng phải có một trang giấy ghi: ai gửi gì cho ai, bao lâu một lần, hỏng thì ai biết. Nếu không có, đó là việc đầu tiên cần làm.\n\n> [!WARNING] Lỗi hay gặp\n> Yêu cầu nhà cung cấp \"làm y như bảng tính cũ\". Bạn trả tiền để giữ lại đúng những thói quen gây lỗi.\n\n> Nguồn: kiến thức chung về kiến trúc phần mềm doanh nghiệp.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i03_flow",
      "moduleId": "mis_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Tích hợp nghiệp vụ: một đơn hàng, một dòng dữ liệu",
      "summary": "Quy trình đặt hàng đến thu tiền, mua hàng đến trả tiền, đối chiếu ba bên và bút toán tự sinh.",
      "externalUrl": "https://www.youtube.com/watch?v=E8Pcc9XkuQg",
      "contentText": "> Câu hỏi của bài: **kho bấm \"đã giao\" một lần, vì sao sổ kế toán tự đổi ở bốn chỗ?**\n\nHọc xong bài này, bạn theo dõi được một đơn qua hai quy trình tích hợp và phát hiện sai lệch bằng đối chiếu ba bên *(CLO2, CLO4)*.\n\n## 1. Từ đơn hàng đến tiền\n\nKhách sỉ mua 10 nồi, giá 800 nghìn đồng một cái, giá vốn 560 nghìn đồng (chưa tính thuế). Bảng dưới cho thấy mỗi bước nghiệp vụ sinh ra dữ liệu gì:\n\n| Bước | Ai bấm | Kho | Sổ cái (nghìn đồng) |\n| :--- | :--- | :--- | :--- |\n| Nhận đơn | Bán hàng | Giữ chỗ 10 | Chưa ghi gì |\n| Giao hàng | Kho | Giảm 10 | Giá vốn +5.600; hàng tồn -5.600 |\n| Xuất hóa đơn | Hệ thống | | Phải thu +8.000; doanh thu +8.000 |\n| Thu tiền | Ngân hàng báo có | | Tiền +8.000; phải thu -8.000 |\n\nLãi gộp 2.400 nghìn đồng hiện ra ngay khi giao và xuất hóa đơn, không phải đợi cuối tháng. Không ai trong phòng kế toán gõ lại một chữ nào. Quy trình này thường được gọi là **order to cash (O2C)**.\n\n## 2. Từ mua hàng đến trả tiền\n\nChiều ngược lại là **procure to pay (P2P)**: đề nghị mua, đơn mua, nhận hàng, hóa đơn nhà cung cấp, trả tiền. Chốt kiểm soát quan trọng nhất là **đối chiếu ba bên (three-way match)**: đơn mua, phiếu nhận hàng và hóa đơn phải khớp số lượng và giá thì hệ thống mới cho trả.\n\n> [!EXAMPLE] Ví dụ 3: Hóa đơn này nên trả bao nhiêu?\n> **Đơn mua:** 100 chảo × 250 = 25.000 nghìn đồng.\n>\n> **Phiếu nhận hàng:** kho đếm được 96 chảo.\n>\n> **Hóa đơn:** 100 chảo × 255 = 25.500 nghìn đồng.\n>\n> **Hệ thống chặn:** số đúng là 96 × 250 = 24.000 nghìn đồng, thấp hơn hóa đơn 1.500: trong đó 1.020 do thiếu 4 chảo tính theo giá hóa đơn, 480 do giá cao hơn 5 nghìn đồng trên 96 chảo.\n>\n> **Rút ra:** một chốt tự động giữ lại 1,5 triệu đồng mà không cần ai nhớ.\n\n## 3. Tích hợp cũng tạo rủi ro mới\n\nKhi mọi thứ nối nhau, một lỗi nhập lan rất xa. Gõ nhầm giá vốn 560 thành 5.600 ở bảng hàng hóa thì mọi đơn sau đó đều báo lỗ. Vì vậy hệ thống tích hợp cần ba lớp bảo vệ: kiểm tra khi nhập (giá vốn không được cao hơn giá bán), duyệt khi đổi dữ liệu gốc, và báo cáo ngoại lệ hằng ngày.\n\n> [!TIP] Vẽ một đơn trên giấy khổ lớn\n> Kẻ bốn cột: bán hàng, kho, kế toán, ngân hàng. Đi theo một đơn từ trái sang phải. Chỗ nào có người chép tay là chỗ cần tích hợp.\n\n> [!WARNING] Lỗi hay gặp\n> Cho phép \"duyệt tạm\" khi ba chứng từ chưa khớp, rồi quên. Nếu buộc phải trả trước, ghi khoản chênh thành một việc có người chịu và hạn chót.\n\n> Nguồn: kiến thức chung về quy trình nghiệp vụ; số liệu là giả định, bút toán đã rút gọn để dễ học.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i03_choose",
      "moduleId": "mis_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.4: Chọn giải pháp: tổng chi phí ba năm, không phải giá niêm yết",
      "summary": "Bốn nhóm lựa chọn, tổng chi phí sở hữu, điểm hòa vốn và kịch bản xấu.",
      "externalUrl": "https://www.youtube.com/watch?v=fy9QDlkUhzQ",
      "contentText": "> Câu hỏi của bài: **báo giá chỉ 600 nghìn đồng một người một tháng, vì sao hóa đơn cuối cùng hơn một tỷ đồng?**\n\nHọc xong bài này, bạn tính được tổng chi phí sở hữu, thời gian hoàn vốn và thử kịch bản lợi ích chỉ đạt một nửa *(CLO2, CLO4)*.\n\n## 1. Bốn nhóm lựa chọn\n\n- **ERP đám mây trả theo tháng:** vào nhanh, ít vốn đầu, phải theo khung có sẵn.\n- **ERP cài tại chỗ:** kiểm soát nhiều hơn, cần người và máy chủ.\n- **ERP mã nguồn mở:** không trả phí bản quyền, trả tiền cho triển khai và bảo trì.\n- **Tự viết hoặc ghép nhiều phần mềm:** hợp với nghiệp vụ rất riêng; rủi ro nằm ở việc phụ thuộc vài người.\n\n## 2. Tổng chi phí sở hữu (TCO)\n\nGiá niêm yết chỉ là phần nổi. Bảng dưới tính cho Bếp Ấm với 40 người dùng trong 36 tháng, đơn vị triệu đồng (giá giả định):\n\n| Khoản | Đám mây | Tại chỗ |\n| :--- | ---: | ---: |\n| Bản quyền hoặc thuê bao | 864 | 700 |\n| Máy chủ | 0 | 250 |\n| Triển khai | 400 | 600 |\n| Nối hệ thống, chuyển dữ liệu, đào tạo | 220 | 220 |\n| Bảo trì 18% bản quyền mỗi năm | 0 | 378 |\n| Nửa nhân viên CNTT | 0 | 360 |\n| **Tổng ba năm** | **1.484** | **2.508** |\n\nThuê bao chỉ chiếm 58% tổng chi phí của phương án đám mây. Khoản hay bị quên nhất là chuyển dữ liệu, đào tạo và thời gian của chính nhân viên mình.\n\n> [!EXAMPLE] Ví dụ 4: Bao lâu hoàn vốn?\n> **Chi một lần:** 400 + 220 = 620 triệu đồng. Thuê bao 24 triệu đồng một tháng.\n>\n> **Đạt kế hoạch:** lợi ích 85,8 - 24 = 61,8 triệu đồng một tháng; 620 / 61,8 = 10 tháng.\n>\n> **Chỉ đạt một nửa:** 42,9 - 24 = 18,9 triệu đồng một tháng; 620 / 18,9 = 32,8 tháng, gần ba năm.\n>\n> **Rút ra:** lợi ích giảm một nửa nhưng thời gian hoàn vốn dài gấp hơn ba lần, vì thuê bao vẫn phải trả đủ. Hãy luôn trình cả hai kịch bản.\n\n## 3. Bốn điều phải có trong hợp đồng\n\n1. Phạm vi viết bằng quy trình, không viết bằng tên phân hệ.\n2. Tiêu chí nghiệm thu đo được, ví dụ \"50 đơn mẫu chạy đúng từ đầu đến cuối\".\n3. Mức tăng giá tối đa khi gia hạn.\n4. Quyền lấy lại toàn bộ dữ liệu khi chấm dứt.\n\nThời hạn của hãng cũng là chi phí. Theo Crowe, hỗ trợ chính của SAP ECC dừng cuối năm 2027; muốn kéo dài từ 2028 đến 2030 phải trả thêm 2%. Khảo sát của ASUG cho thấy 56% khách hàng đã dùng hoặc bắt đầu chuyển sang S/4HANA, và 61% nói ngân sách là khó khăn lớn nhất.\n\n> [!TIP] Gọi điện cho khách cũ của họ\n> Xin ba khách cùng ngành, cùng quy mô và hỏi: trễ bao lâu, vượt bao nhiêu tiền, nếu làm lại sẽ bỏ phần nào? Câu hỏi thứ ba cho nhiều thông tin nhất.\n\n> [!WARNING] Lỗi hay gặp\n> Chọn gói có nhiều tính năng nhất. Tính năng không dùng vẫn phải học, phải phân quyền và phải nâng cấp.\n\n> Nguồn: [Crowe, 17/4/2026 (tiếng Anh)](https://www.crowe.com/id/insights/sap-ecc-support-ends-in-2027-what-leaders-should-do); [CIO, 12/5/2026 (tiếng Anh)](https://www.cio.com/article/4170434/sap-customers-say-migration-is-eating-their-budgets-and-ai-is-next-in-line.html); giá trong bảng là giả định của khóa học.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i03_golive",
      "moduleId": "mis_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.5: Triển khai: vì sao dự án ERP trễ và làm sao để không trễ",
      "summary": "Sáu giai đoạn, ba kiểu chuyển đổi, số liệu khảo sát 2026 và bài học Hershey.",
      "externalUrl": "https://www.youtube.com/watch?v=7mJm2QW_RrQ",
      "contentText": "> Câu hỏi của bài: **Hershey, hãng kẹo lớn của Mỹ, có đủ tiền và chuyên gia. Vì sao năm 1999 họ không giao nổi kẹo cho lễ Halloween?**\n\nHọc xong bài này, bạn lập được kế hoạch triển khai sáu giai đoạn và chọn kiểu chuyển đổi phù hợp với rủi ro *(CLO4, CLO5)*.\n\n## 1. Sáu giai đoạn\n\n| Giai đoạn | Kết quả phải có | Tuần (Bếp Ấm) |\n| :--- | :--- | :---: |\n| 1. Chuẩn bị | Mục tiêu đo được, người chủ trì có quyền | 1 - 3 |\n| 2. Thiết kế quy trình | Quy trình mới, danh sách khác biệt | 4 - 9 |\n| 3. Cấu hình và nối hệ thống | Hệ thống chạy với dữ liệu mẫu | 8 - 16 |\n| 4. Làm sạch và chuyển dữ liệu | Mã hàng, khách, tồn kho đã khớp | 6 - 20 |\n| 5. Thử nghiệm và đào tạo | 50 đơn mẫu đúng, người dùng thạo việc | 16 - 22 |\n| 6. Chạy thật và hỗ trợ | Có người trực, có đường lùi | 23 - 30 |\n\nHai điều đáng chú ý: làm sạch dữ liệu bắt đầu từ tuần 6 và kéo dài nhất, và giai đoạn 6 không kết thúc ở ngày chạy thật.\n\n## 2. Ba kiểu chuyển đổi\n\n- **Một lần (big bang):** cả công ty đổi trong một ngày. Nhanh, rẻ, nhưng lỗi thì toàn công ty chịu.\n- **Theo giai đoạn (phased):** kho trước, tài chính sau, hoặc từng chi nhánh. An toàn hơn, phải nối tạm giữa cũ và mới.\n- **Song song (parallel):** chạy cả hai rồi so kết quả. An toàn nhất, nhân viên làm việc gấp đôi nên chỉ nên kéo dài vài tuần.\n\n> [!EXAMPLE] Ví dụ 5: Hershey, năm 1999\n> **Chuyện gì:** hãng đưa hệ thống mới vào chạy ngay trước mùa bán cao điểm. Khoảng 100 triệu USD đơn hàng không giao được, lợi nhuận quý giảm khoảng 19%.\n>\n> **Hàng vẫn có trong kho:** vấn đề nằm ở dòng thông tin giữa đơn hàng, kho và giao vận, đúng nội dung của Bài 3.3.\n>\n> **Với Bếp Ấm:** mùa cao điểm là tháng trước Tết. Nếu bắt đầu vào tháng 3 thì tuần 23 rơi vào khoảng tháng 8, còn dư nhiều tháng để sửa. Nếu bắt đầu tháng 7 thì chạy thật đúng tháng 12: không nên.\n>\n> **Rút ra:** ngày chạy thật là quyết định kinh doanh, không phải quyết định kỹ thuật.\n\n## 3. Số liệu 2026\n\nBáo cáo ERP 2026 của Panorama Consulting khảo sát 170 tổ chức, dữ liệu từ tháng 1 năm 2025 đến tháng 1 năm 2026: 30,0% vượt ngân sách và 22,3% trễ hạn; thời gian dự án ở giữa dãy là 9 tháng. Trong nhóm vượt ngân sách, nguyên nhân hàng đầu là mua thêm công nghệ ngoài kế hoạch (54,9%) và phình phạm vi (51,0%). Trong nhóm trễ hạn, đứng đầu là vấn đề nội bộ như quản trị và sức ì (57,9%), còn nhà cung cấp chậm chỉ 15,8%.\n\nĐọc cẩn thận: các tỷ lệ nguyên nhân chỉ tính trong nhóm nhỏ gặp sự cố, mẫu nghiêng về công ty đa quốc gia, và Panorama bán dịch vụ tư vấn ERP. Dù vậy thông điệp hợp lý: **phần lớn rủi ro nằm ở phía mình**.\n\n## 4. Con người là đường găng\n\nNgười dùng chống hệ thống mới thường vì ba lý do: không biết vì sao phải đổi, sợ lộ lỗi của mình, và phải học ngoài giờ. Bếp Ấm chọn mỗi bộ phận một **người dẫn đường**, cho họ tham gia thiết kế, giảm 20% việc hằng ngày trong hai tháng thử nghiệm, và đăng mỗi tuần một lỗi đã được sửa nhờ góp ý.\n\n> [!TIP] Viết sẵn đường lùi\n> Trước ngày chạy thật, ghi rõ: điều kiện nào thì quay về hệ thống cũ, ai quyết định, trong bao nhiêu giờ. Không ai nghĩ sáng suốt lúc nửa đêm.\n\n> [!WARNING] Lỗi hay gặp\n> Cắt đào tạo để kịp ngày. Hai tuần tiết kiệm được sẽ trả lại bằng nhiều tháng nhân viên quay về dùng bảng tính riêng.\n\n> Nguồn: [Portal da Reforma Tributaria, 19/12/2026, tóm tắt báo cáo Panorama (tiếng Bồ Đào Nha)](https://www.reformatributaria.com/tecnologia/estudo-com-170-organizacoes-aponta-que-30-dos-projetos-de-erp-ficaram-acima-do-orcamento/); [ERP Research, các vụ triển khai thất bại (tiếng Anh, số liệu theo báo chí)](https://www.erpresearch.com/en-us/erp-implementation-failure-case-studies?hsLang=en-us)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Tám hệ thống nối điểm với điểm cần tối đa bao nhiêu mối nối? Qua trục cần bao nhiêu?\n2. Một phần mềm giá 500 nghìn đồng một người một tháng, 25 người, chi một lần 210 triệu đồng. Tính tổng chi phí trong 36 tháng.\n3. Chọn kiểu chuyển đổi cho một trường đại học đổi phần mềm đăng ký môn và giải thích trong ba câu.\n\n> [!NOTE] Đáp án\n> Câu 1: 8 × 7 / 2 = 28 mối nối; qua trục cần 8. Câu 2: 500 × 25 × 36 = 450.000 nghìn đồng, tức 450 triệu đồng, cộng 210 là 660 triệu đồng. Câu 3: gợi ý theo giai đoạn, thử với một khoa ở học kỳ hè, tránh tuần đăng ký chính.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i03_fc",
      "moduleId": "mis_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: ERP (9 thẻ)",
      "summary": "Khái niệm, kiến trúc, tích hợp, chi phí và triển khai.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mis_fc03_1",
            "front": "ERP",
            "back": "Nhiều phân hệ nghiệp vụ cùng dùng một cơ sở dữ liệu"
          },
          {
            "id": "mis_fc03_2",
            "front": "Kiến trúc ba tầng",
            "back": "Giao diện, ứng dụng, dữ liệu"
          },
          {
            "id": "mis_fc03_3",
            "front": "Lõi sạch",
            "back": "Cấu hình và mở rộng bên ngoài, hầu như không sửa mã gốc"
          },
          {
            "id": "mis_fc03_4",
            "front": "Middleware",
            "back": "Trục trung gian để mỗi hệ thống chỉ cần nối một lần"
          },
          {
            "id": "mis_fc03_5",
            "front": "O2C",
            "back": "Từ nhận đơn, giao hàng, xuất hóa đơn đến thu tiền"
          },
          {
            "id": "mis_fc03_6",
            "front": "Đối chiếu ba bên",
            "back": "So đơn mua, phiếu nhận hàng và hóa đơn trước khi trả tiền"
          },
          {
            "id": "mis_fc03_7",
            "front": "TCO",
            "back": "Mọi chi phí trong suốt thời gian dùng, không chỉ giá mua"
          },
          {
            "id": "mis_fc03_8",
            "front": "Big bang",
            "back": "Cả công ty chuyển sang hệ thống mới trong một lần"
          },
          {
            "id": "mis_fc03_9",
            "front": "Phình phạm vi",
            "back": "Yêu cầu tăng dần sau khi đã chốt, làm vượt tiền và trễ hạn"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i03_quiz",
      "moduleId": "mis_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: ERP (8 câu • 15 phút)",
      "summary": "Kiểm tra khái niệm, kiến trúc, quy trình tích hợp, tổng chi phí và triển khai.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "mis_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Đặc điểm nào phân biệt ERP với một nhóm phần mềm rời?",
            "options": [
              {
                "id": "a",
                "text": "Các phân hệ dùng chung một cơ sở dữ liệu"
              },
              {
                "id": "b",
                "text": "Giao diện đẹp hơn"
              },
              {
                "id": "c",
                "text": "Chỉ dùng cho nhà máy"
              },
              {
                "id": "d",
                "text": "Không cần người quản trị"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dữ liệu chung khiến một giao dịch cập nhật mọi bộ phận cùng lúc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mis_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Đối chiếu ba bên so sánh những chứng từ nào?",
            "options": [
              {
                "id": "a",
                "text": "Báo giá, hợp đồng, biên lai"
              },
              {
                "id": "b",
                "text": "Bảng lương, chấm công, sổ cái"
              },
              {
                "id": "c",
                "text": "Đơn bán, phiếu xuất, phiếu bảo hành"
              },
              {
                "id": "d",
                "text": "Đơn mua, phiếu nhận hàng, hóa đơn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Ba chứng từ khớp số lượng và giá thì mới trả tiền.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mis_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Công ty muốn thêm trang tra cứu bảo hành cho khách mà vẫn nâng cấp ERP dễ dàng. Nên làm cách nào?",
            "options": [
              {
                "id": "a",
                "text": "Sửa mã gốc của ERP"
              },
              {
                "id": "b",
                "text": "Viết trang riêng, nối qua API"
              },
              {
                "id": "c",
                "text": "Cho khách vào thẳng cơ sở dữ liệu"
              },
              {
                "id": "d",
                "text": "Ngừng nâng cấp ERP"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mở rộng bên ngoài giữ lõi sạch nên bản nâng cấp không làm hỏng phần riêng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mis_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Nhận định nào đúng về quy trình đặt hàng đến thu tiền trong ERP?",
            "options": [
              {
                "id": "a",
                "text": "Kế toán phải gõ lại đơn hàng"
              },
              {
                "id": "b",
                "text": "Tồn kho giảm khi khách trả tiền"
              },
              {
                "id": "c",
                "text": "Giao hàng làm giảm tồn kho và ghi giá vốn"
              },
              {
                "id": "d",
                "text": "Doanh thu chỉ hiện sau khi khóa sổ năm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mỗi bước nghiệp vụ tự sinh bút toán tương ứng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mis_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Theo khảo sát Panorama 2026, nguyên nhân hàng đầu khiến dự án ERP trễ hạn là gì?",
            "options": [
              {
                "id": "a",
                "text": "Nhà cung cấp giao chậm"
              },
              {
                "id": "b",
                "text": "Máy tính quá cũ"
              },
              {
                "id": "c",
                "text": "Thiếu mạng Internet"
              },
              {
                "id": "d",
                "text": "Vấn đề nội bộ như quản trị và sức ì"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Vấn đề nội bộ được 57,9% nhóm trễ hạn nhắc tới, nhà cung cấp chậm chỉ 15,8%.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mis_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Phần mềm giá 400 nghìn đồng một người một tháng, 30 người dùng, chi một lần 288 triệu đồng. Tổng chi phí 36 tháng là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "720 triệu đồng"
              },
              {
                "id": "b",
                "text": "432 triệu đồng"
              },
              {
                "id": "c",
                "text": "300 triệu đồng"
              },
              {
                "id": "d",
                "text": "576 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "400 × 30 × 36 = 432.000 nghìn đồng, tức 432 triệu đồng; cộng 288 là 720.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mis_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Dự án chi một lần 480 triệu đồng, thuê bao 20 triệu đồng một tháng, lợi ích 60 triệu đồng một tháng. Nếu lợi ích chỉ đạt 60% kế hoạch thì sau bao lâu hoàn vốn?",
            "options": [
              {
                "id": "a",
                "text": "12 tháng"
              },
              {
                "id": "b",
                "text": "30 tháng"
              },
              {
                "id": "c",
                "text": "8 tháng"
              },
              {
                "id": "d",
                "text": "24 tháng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "60 × 60% = 36; trừ thuê bao còn 16; 480 / 16 = 30 tháng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mis_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Đơn mua 200 cái giá 50 nghìn đồng; kho nhận 190; hóa đơn ghi 200 cái giá 52. Số tiền đúng phải trả là bao nhiêu (nghìn đồng)?",
            "options": [
              {
                "id": "a",
                "text": "10.400"
              },
              {
                "id": "b",
                "text": "10.000"
              },
              {
                "id": "c",
                "text": "9.500"
              },
              {
                "id": "d",
                "text": "9.880"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Trả theo số nhận được và giá đã đặt: 190 × 50 = 9.500.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i04_sources",
      "moduleId": "mis_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Phân loại nguồn dữ liệu và dữ liệu gốc",
      "summary": "Nguồn trong và ngoài, có cấu trúc và không; dữ liệu gốc, giao dịch, tham chiếu; ai chịu trách nhiệm.",
      "externalUrl": "https://www.youtube.com/watch?v=RHFd45YNsBc",
      "contentText": "> Câu hỏi của bài: **Bếp Ấm có bao nhiêu dữ liệu, và phần nào mà sai một dòng là hỏng cả nghìn dòng?**\n\nHọc xong bài này, bạn lập được bản kiểm kê nguồn dữ liệu và chỉ ra dữ liệu gốc cần người giữ *(CLO1, CLO4)*.\n\n## 1. Bốn cách phân loại\n\n| Theo | Các loại | Ví dụ ở Bếp Ấm |\n| :--- | :--- | :--- |\n| Nơi sinh ra | Bên trong, bên ngoài | Hóa đơn; tỷ giá, dự báo thời tiết |\n| Hình dạng | Có cấu trúc, bán cấu trúc, phi cấu trúc | Bảng đơn hàng; tệp gửi qua API; ảnh hàng vỡ |\n| Nhịp | Theo lô, tức thời | Tệp ngân hàng mỗi sáng; máy quét kho |\n| Vai trò | Gốc, giao dịch, tham chiếu | Mã hàng; đơn hàng; danh sách tỉnh |\n\nDòng cuối quan trọng nhất với người quản lý. **Dữ liệu gốc (master data)** mô tả những thứ được dùng đi dùng lại: khách, hàng, nhà cung cấp, nhân viên. **Dữ liệu giao dịch** ghi sự kiện và trỏ về dữ liệu gốc. **Dữ liệu tham chiếu** là danh sách chuẩn ít đổi, như đơn vị tính.\n\n> [!EXAMPLE] Ví dụ 1: Một dòng sai lan bao xa?\n> **Giao dịch sai:** một đơn ghi 3 thay vì 2 cái: ảnh hưởng 1 đơn.\n>\n> **Dữ liệu gốc sai:** bảng hàng ghi hộp dao có 6 món thay vì 4. Tháng này bán 250 hộp: hệ thống trừ 1.500 món, thực tế xuất 1.000. Lệch 500 món mà không đơn nào \"sai\".\n>\n> **Rút ra:** bảo vệ dữ liệu gốc trước tiên: ít dòng nhất, ảnh hưởng rộng nhất.\n\n## 2. Ai giữ dữ liệu gốc?\n\nQuy tắc: **mỗi loại dữ liệu gốc có một nơi tạo và một người chịu trách nhiệm**. Các hệ thống khác chỉ nhận bản sao và không tự sửa.\n\n| Dữ liệu gốc | Nơi tạo | Người giữ | Kiểm tra khi tạo |\n| :--- | :--- | :--- | :--- |\n| Hàng hóa | Kho | Chú Bình | Một mã vạch, một mã hàng |\n| Khách hàng | CRM | Trưởng nhóm bán hàng | Tìm theo điện thoại đã chuẩn hóa trước khi tạo mới |\n| Nhà cung cấp | Mua hàng | Chị Nga duyệt | Mã số thuế, tài khoản ngân hàng |\n\n> [!TIP] Bản kiểm kê một trang\n> Liệt kê mỗi nguồn trên một dòng: tên, chứa gì, ai giữ, cập nhật khi nào, có dữ liệu cá nhân không. Hầu hết công ty nhỏ có 10 đến 20 dòng, và luôn có một dòng không ai nhận.\n\n> [!WARNING] Lỗi hay gặp\n> Để ai cũng được tạo mã hàng mới \"cho nhanh\". Đó là cách 38 mã hàng của Bếp Ấm có hai mã vạch.\n\n> Nguồn: kiến thức chung về quản trị dữ liệu.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i04_dw",
      "moduleId": "mis_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Kho dữ liệu: nơi cả công ty dùng chung một định nghĩa",
      "summary": "Vì sao không chạy báo cáo trên hệ thống bán hàng, bốn đặc điểm của kho dữ liệu, ETL và chuyện \"doanh thu\" có ba nghĩa.",
      "externalUrl": "https://www.youtube.com/watch?v=myi50Ccfbwo",
      "contentText": "> Câu hỏi của bài: **ERP đã có mọi dữ liệu, vì sao còn cần thêm một kho dữ liệu?**\n\nHọc xong bài này, bạn phân biệt được cơ sở dữ liệu tác nghiệp với kho dữ liệu và thống nhất định nghĩa của một chỉ tiêu *(CLO1, CLO4)*.\n\n## 1. Hai nhu cầu trái ngược\n\n| | Cơ sở dữ liệu tác nghiệp | Kho dữ liệu |\n| :--- | :--- | :--- |\n| Phục vụ | Từng giao dịch | Phân tích nhiều năm |\n| Thao tác | Ghi, sửa liên tục | Đọc nhiều, nạp theo lịch |\n| Lịch sử | Trạng thái hiện tại | Giữ cả trạng thái cũ |\n| Nguồn | Một ứng dụng | Nhiều hệ thống gộp lại |\n\nChạy một báo cáo năm năm trên hệ thống bán hàng đúng giờ cao điểm có thể làm máy tính tiền đứng hình. Tách kho dữ liệu ra thì hai việc không giẫm chân nhau. Bốn đặc điểm hay được nhắc tới: **theo chủ đề, đã thống nhất, có yếu tố thời gian, và ổn định** (nạp vào rồi thì không sửa lung tung).\n\nĐường đi của dữ liệu là **ETL**: trích xuất từ nguồn, biến đổi cho sạch và thống nhất, rồi nạp vào kho. Khóa Kinh doanh thông minh (079784) của hệ thống này đi sâu vào mô hình sao và OLAP; ở đây ta tập trung vào câu hỏi quản lý.\n\n## 2. \"Doanh thu\" nghĩa là gì?\n\n> [!EXAMPLE] Ví dụ 2: Ba phòng, ba con số, đều đúng\n> **Marketing:** tổng đơn online khách đã đặt trong tháng 11: 3.000 triệu đồng.\n>\n> **Kho:** trừ đơn hủy 120 triệu đồng, còn 2.880 triệu đồng đã giao.\n>\n> **Kế toán:** trừ tiếp hàng trả lại 60 triệu đồng, còn 2.820 triệu đồng doanh thu thuần.\n>\n> **Rút ra:** chênh 180 triệu đồng, tức 6%, không phải lỗi máy. Kho dữ liệu buộc cả công ty đặt ba **tên khác nhau** cho ba con số này và ghi công thức vào từ điển dữ liệu.\n\nViệc thống nhất định nghĩa mất một buổi họp khó chịu, nhưng tiết kiệm mọi buổi họp sau đó. Người chủ trì phải là quản lý, không phải người viết mã, vì đây là quyết định về cách công ty nhìn chính mình.\n\n## 3. Doanh nghiệp nhỏ có cần không?\n\nChưa cần nếu chỉ có một nguồn. Hãy bắt đầu nhỏ: mỗi đêm xuất dữ liệu của hai, ba hệ thống ra một cơ sở dữ liệu riêng chỉ để đọc, với đúng ba bảng dữ kiện là bán hàng, tồn kho và giao hàng. Phần dành cho một bộ phận gọi là **data mart**. Mở rộng khi có câu hỏi thật, không phải khi có dung lượng trống.\n\n> [!TIP] Từ điển mười dòng\n> Viết định nghĩa cho mười chỉ tiêu hay dùng nhất: tên, công thức, nguồn, người duyệt. In ra và dán ở phòng họp.\n\n> [!WARNING] Lỗi hay gặp\n> Đổ dữ liệu bẩn vào kho rồi hẹn \"làm sạch sau\". Báo cáo sai trên giao diện đẹp còn thuyết phục hơn báo cáo sai trên giấy.\n\n> Nguồn: kiến thức chung về kho dữ liệu; số liệu ba phòng là giả định.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i04_central",
      "moduleId": "mis_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Dữ liệu tập trung: đơn giản, cho đến khi nó dừng",
      "summary": "Một cơ sở dữ liệu cho mọi chi nhánh: ưu, nhược, chi phí của một giờ ngừng và cách giảm rủi ro.",
      "externalUrl": "https://www.youtube.com/watch?v=hwCd3E7wAh0",
      "contentText": "> Câu hỏi của bài: **đường truyền đứt 3 giờ vào chiều thứ Bảy. Tám cửa hàng bán bằng gì?**\n\nHọc xong bài này, bạn nêu được lợi ích và rủi ro của dữ liệu tập trung và quy đổi tỷ lệ sẵn sàng thành tiền *(CLO1, CLO4)*.\n\n## 1. Một nơi cho tất cả\n\n**Dữ liệu tập trung** nghĩa là mọi cửa hàng, kho và văn phòng cùng đọc và ghi vào một cơ sở dữ liệu tại một nơi. Đây là cách hầu hết phần mềm bán hàng và ERP cho doanh nghiệp vừa và nhỏ đang làm.\n\n| Được | Mất |\n| :--- | :--- |\n| Một con số duy nhất cho mọi người | Điểm hỏng duy nhất: dừng một nơi, dừng cả công ty |\n| Dễ phân quyền, sao lưu, nâng cấp | Phụ thuộc đường truyền |\n| Ít người vận hành | Nơi ở xa máy chủ chạy chậm hơn |\n| Không phải đồng bộ | Một lần bị xâm nhập là lộ tất cả |\n\n## 2. 99,5% có tốt không?\n\n> [!EXAMPLE] Ví dụ 3: Đổi phần trăm thành giờ, giờ thành tiền\n> **Cam kết của nhà cung cấp:** sẵn sàng 99,5% mỗi tháng. Tháng 30 ngày có 720 giờ, phần còn lại 0,5% là 3,6 giờ được phép ngừng.\n>\n> **Một giờ bán hàng:** 10.000 triệu đồng / (30 ngày × 12 giờ) = 27,8 triệu đồng doanh thu.\n>\n> **Trường hợp xấu:** cả 3,6 giờ rơi vào giờ mở cửa: 100 triệu đồng doanh thu bị gián đoạn, khoảng 30 triệu đồng lãi gộp nếu khách bỏ đi hết.\n>\n> **Rút ra:** 99,9% chỉ cho phép 0,72 giờ. Trả thêm cho mức này là hợp lý nếu phần tăng giá thấp hơn thiệt hại tránh được.\n\n## 3. Giảm rủi ro mà vẫn tập trung\n\n1. **Bán được khi mất mạng:** máy bán hàng giữ danh mục và hàng đợi đơn tại chỗ, có mạng thì gửi lên.\n2. **Hai đường truyền** từ hai nhà mạng khác nhau, cộng một điện thoại phát sóng dự phòng.\n3. **Máy dự phòng** nhận bản sao liên tục, sẵn sàng thay máy chính.\n4. **Tập dượt:** mỗi quý tắt mạng của một cửa hàng trong 20 phút để xem nhân viên xử lý thế nào.\n\nCâu trả lời cho câu hỏi đầu bài là mục 1. Nếu phần mềm không có chế độ mất mạng, tám cửa hàng phải viết tay, và đêm đó có người gõ lại.\n\n> [!TIP] Đọc kỹ chữ \"sẵn sàng\"\n> Hỏi rõ: bảo trì có báo trước có tính là ngừng không, đo ở đâu, và nếu vi phạm thì được bồi thường gì. Thường chỉ là trừ một phần phí tháng.\n\n> [!WARNING] Lỗi hay gặp\n> Coi bản sao trên máy dự phòng là bản sao lưu. Nếu ai đó xóa nhầm, máy dự phòng cũng xóa theo trong vài giây. Bài 6.4 nói về sao lưu.\n\n> Nguồn: kiến thức chung; doanh thu và giờ mở cửa là giả định của khóa học.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i04_dist",
      "moduleId": "mis_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.4: Dữ liệu phân tán: khi nào nên chia nhỏ?",
      "summary": "Sao chép và phân mảnh, độ trễ đồng bộ, đánh đổi giữa nhất quán và luôn sẵn sàng, chuyện hai cửa hàng bán cùng một chiếc nồi.",
      "externalUrl": "https://www.youtube.com/watch?v=9gfeDlQrvhs",
      "contentText": "> Câu hỏi của bài: **kho còn đúng một nồi. Hai cửa hàng cùng bán được trong một phút. Ai sai?**\n\nHọc xong bài này, bạn giải thích được sao chép, phân mảnh và chọn mức nhất quán phù hợp cho từng loại dữ liệu *(CLO1, CLO4)*.\n\n## 1. Hai cách chia\n\n- **Sao chép (replication):** nhiều nơi giữ cùng một dữ liệu. Đọc nhanh, một nơi hỏng vẫn chạy, nhưng phải giữ các bản giống nhau.\n- **Phân mảnh (partitioning):** mỗi nơi giữ một phần, ví dụ miền Nam và miền Bắc. Mỗi phần nhỏ và nhanh, nhưng câu hỏi \"cả nước\" phải gom lại.\n\nHai cách thường đi cùng nhau. Doanh nghiệp chọn dữ liệu phân tán vì ba lý do: **khoảng cách** (khách ở nhiều nước), **sức chứa** (một máy không đủ) và **quy định** (dữ liệu phải nằm trong lãnh thổ). Bếp Ấm chưa gặp cả ba, nên tập trung vẫn đúng; nhưng nếu mở kho Hà Nội và bán sang Campuchia thì câu chuyện khác.\n\n## 2. Đánh đổi khi mất liên lạc\n\nKhi đường nối giữa hai nơi bị đứt, hệ thống chỉ có hai lựa chọn. Hoặc **dừng nhận lệnh** ở một nơi để số liệu luôn đúng (ưu tiên nhất quán), hoặc **vẫn phục vụ** và chấp nhận hai nơi tạm khác nhau (ưu tiên sẵn sàng). Không có phần mềm nào thoát khỏi lựa chọn này; đó là nội dung của **định lý CAP**.\n\n| Dữ liệu | Nên ưu tiên | Vì sao |\n| :--- | :--- | :--- |\n| Số dư, thanh toán | Nhất quán | Sai một lần là mất tiền |\n| Hàng còn ít | Nhất quán | Bán trùng phải xin lỗi khách |\n| Hàng còn nhiều | Sẵn sàng | Lệch vài cái không ảnh hưởng |\n| Ảnh, mô tả sản phẩm | Sẵn sàng | Chậm vài phút không sao |\n\n> [!EXAMPLE] Ví dụ 4: Đồng bộ mỗi 15 phút thì bán trùng bao nhiêu?\n> **Dữ liệu:** mỗi tháng có 80 lần một mã hàng chỉ còn đúng 1 cái. Long thống kê: trong 15% trường hợp, một nơi khác cũng bán mã đó trước lần đồng bộ kế tiếp.\n>\n> **Tính:** 80 × 15% = 12 đơn bán trùng; mỗi đơn tốn 120 nghìn đồng xử lý, là 1.440 nghìn đồng một tháng.\n>\n> **Cách rẻ:** khi tồn dưới 3 cái, kênh online ngừng bán mã đó cho tới lần đồng bộ sau.\n>\n> **Rút ra:** không cần đồng bộ tức thời cho mọi thứ; chỉ cần cẩn thận với hàng sắp hết.\n\n## 3. Hai nơi an toàn hơn bao nhiêu?\n\nNếu mỗi trung tâm dữ liệu sẵn sàng 99,5% và **hỏng độc lập với nhau**, xác suất cả hai cùng hỏng là 0,5% × 0,5% = 0,0025%, tức khoảng 1,1 phút một tháng thay vì 3,6 giờ. Hãy cẩn thận với chữ \"độc lập\": hai trung tâm cùng dùng một nhà mạng, một bản cập nhật lỗi hay một mật khẩu quản trị thì có thể hỏng cùng lúc.\n\n> [!TIP] Hỏi \"trễ bao lâu thì vẫn chấp nhận được?\"\n> Đặt câu hỏi này cho từng loại dữ liệu. Phần lớn câu trả lời là vài phút hoặc một ngày, và điều đó làm hệ thống rẻ đi nhiều.\n\n> [!WARNING] Lỗi hay gặp\n> Chọn kiến trúc phân tán vì công ty lớn trên mạng đang dùng. Họ có hàng trăm kỹ sư để giữ nó chạy; bạn có Long.\n\n> Nguồn: kiến thức chung về cơ sở dữ liệu phân tán; tỷ lệ 15% là giả định.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i04_secure",
      "moduleId": "mis_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.5: Bảo mật dữ liệu: ai được xem gì, và khi lộ thì làm gì?",
      "summary": "Ba mục tiêu bảo mật, phân quyền theo vai trò, tách nhiệm vụ, tính tiền rủi ro và khung luật 2026.",
      "externalUrl": "https://www.youtube.com/watch?v=4Uya_I_Oxjk",
      "contentText": "> Câu hỏi của bài: **nhân viên kho nghỉ việc ba tháng rồi mà vẫn đăng nhập được. Ai phải biết trước tiên?**\n\nHọc xong bài này, bạn lập được bảng phân quyền có tách nhiệm vụ, định giá một rủi ro và nêu hai nghĩa vụ pháp lý *(CLO1, CLO4, CLO5)*.\n\n## 1. Ba mục tiêu\n\n- **Bí mật:** chỉ người có quyền mới xem được.\n- **Toàn vẹn:** dữ liệu không bị sửa trái phép, và biết ai đã sửa.\n- **Sẵn sàng:** cần là có.\n\nBa mục tiêu đôi khi kéo nhau: khóa quá chặt thì kho không làm việc được, mở quá rộng thì lộ. Công cụ cân bằng là **phân quyền theo vai trò (RBAC)**: cấp quyền cho vai trò, rồi gán người vào vai trò.\n\n| Vai trò | Tạo nhà cung cấp | Lập đơn mua | Nhận hàng | Trả tiền | Xem lương |\n| :--- | :---: | :---: | :---: | :---: | :---: |\n| Mua hàng | | ✓ | | | |\n| Kho | | | ✓ | | |\n| Kế toán chi | | | | ✓ | |\n| Kế toán trưởng | ✓ | | | | ✓ |\n\nKhông vai trò nào có hai dấu trong cùng quy trình mua hàng. Đó là **tách nhiệm vụ (segregation of duties)**: muốn gian lận phải có ít nhất hai người đồng lòng.\n\nLưu ý: kế toán trưởng tạo nhà cung cấp và cũng xem lương. Điều này chấp nhận được vì hai việc thuộc hai quy trình khác nhau.\n\n## 2. Rủi ro đáng giá bao nhiêu?\n\n> [!EXAMPLE] Ví dụ 5: Có nên chi 45 triệu đồng một năm?\n> **Rủi ro:** bị mã hóa dữ liệu tống tiền. Long ước tính khả năng 8% một năm, thiệt hại 1.500 triệu đồng gồm ngừng bán, khôi phục và mất khách. Thiệt hại kỳ vọng: 1.500 × 8% = 120 triệu đồng.\n>\n> **Biện pháp:** xác thực hai lớp, sao lưu tách rời, tập huấn; giá 45 triệu đồng một năm, giả định khả năng còn 2%, tức kỳ vọng 30 triệu đồng.\n>\n> **Tính:** 120 - 30 - 45 = 45 triệu đồng lợi ích ròng mỗi năm.\n>\n> **Rút ra:** nên làm. Các xác suất là ước lượng; hãy thử với 4% thay vì 8%: 60 - 30 - 45 = -15, tức không còn lời. Ghi rõ giả định để sếp tự đánh giá.\n\n## 3. Góc nhìn Việt Nam: con số và luật\n\nTheo VTV ngày 18 tháng 6 năm 2026, hơn 52% cơ quan, doanh nghiệp được khảo sát cho biết có thiệt hại do sự cố mạng trong năm 2025, năm có khoảng 552.000 cuộc tấn công (bài báo không nêu cỡ mẫu). Báo Đầu tư ngày 4 tháng 3 năm 2026 dẫn số của Bộ Công an: từ 2020 đến 2025 tổ chức, doanh nghiệp thiệt hại 18.900 tỷ đồng.\n\nHai luật cần biết. **Luật An ninh mạng số 116/2025/QH15**, có hiệu lực từ ngày 1 tháng 7 năm 2026, gộp và thay hai luật cũ; hệ thống thông tin được xếp năm cấp độ theo mức thiệt hại khi có sự cố (Điều 8). **Luật Bảo vệ dữ liệu cá nhân số 91/2025/QH15**: khi phát hiện vi phạm có thể gây hại cho người có dữ liệu, bên kiểm soát phải thông báo cho cơ quan chuyên trách chậm nhất 72 giờ kể từ khi phát hiện (Điều 23).\n\n> [!TIP] Rà quyền mỗi quý\n> In danh sách tài khoản đang mở và so với danh sách nhân viên từ HRM. Tài khoản không có chủ thì khóa ngay trong ngày, hỏi sau.\n\n> [!WARNING] Lỗi hay gặp\n> Cả ca dùng chung một tài khoản \"kho01\". Khi có chuyện, nhật ký chỉ nói rằng \"kho01\" đã làm, và không ai chịu trách nhiệm.\n\n> Nguồn: [VTV, 18/6/2026](https://vtv.vn/52-doanh-nghiep-viet-chiu-thiet-hai-vi-tan-cong-mang-100260618155019022.htm); [Báo Đầu tư, 4/3/2026](https://baodautu.vn/doanh-nghiep-thiet-hai-18900-ty-dong-do-tan-cong-mang-tren-90-to-chuc-co-ma-doc-nam-vung-d538345.html); [Thư viện Pháp luật, 5 cấp độ hệ thống thông tin](https://thuvienphapluat.vn/hoi-dap-phap-luat/co-may-cap-do-he-thong-thong-tin-tu-172026-138080672.html); [Rajah & Tann, Luật 116/2025 (tiếng Anh)](https://www.rajahtannasia.com/viewpoints/law-on-cybersecurity-comes-into-operation-on-1-july-2026-establishing-a-unified-legal-framework-on-cybersecurity-and-network-information-security-in-vietnam/)",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i04_mine",
      "moduleId": "mis_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.6: Khai thác dữ liệu: hỏi đúng, so công bằng",
      "summary": "Từ câu hỏi quản lý đến câu lệnh SQL; so hai hãng vận chuyển trên 6.000 đơn và cái bẫy của con số gộp.",
      "externalUrl": "https://www.youtube.com/watch?v=7H7P2GFfxTM",
      "contentText": "> Câu hỏi của bài: **hãng A giao tốt 89%, hãng B chỉ 75%. Có nên cắt hợp đồng với hãng B ngay không?**\n\nHọc xong bài này, bạn viết được một câu truy vấn đơn giản, đọc kết quả và so sánh hai nhóm khác cơ cấu một cách công bằng *(CLO2, CLO3)*.\n\n## 1. Bốn mức khai thác\n\n**Mô tả** (chuyện gì đã xảy ra), **chẩn đoán** (vì sao), **dự báo** (sẽ thế nào), **đề nghị** (nên làm gì). Phần lớn doanh nghiệp nhỏ có thể có lợi ngay từ hai mức đầu. **Khai phá dữ liệu** dùng thuật toán để tìm quy luật ở mức ba; bạn có thể học kỹ hơn ở khóa 079784 và 079781.\n\n## 2. Hỏi bằng SQL\n\nTệp [deliveries.csv](https://staging-store.vneconomics.com/assets/misy01/deliveries.csv) có 6.000 đơn online của tháng 11 năm 2026. Một đơn \"đạt\" khi **đúng hẹn và đủ hàng** (gọi là OTIF, học kỹ ở Bài 5.5). Câu lệnh dưới chạy bằng DuckDB, một công cụ miễn phí:\n\n```sql\nSELECT carrier,\n       COUNT(*) AS orders,\n       ROUND(100.0 * AVG(CASE WHEN delivered_date <= promised_date\n                               AND qty_delivered = qty_ordered\n                              THEN 1 ELSE 0 END), 1) AS otif_pct\nFROM 'deliveries.csv'\nGROUP BY carrier\nORDER BY otif_pct DESC;\n```\n\n```text\n  carrier  orders  otif_pct\n  Own van    1800      94.0\nCarrier A    2700      89.0\nCarrier B    1500      75.0\n```\n\nĐọc câu lệnh như một câu nói: lấy từ tệp giao hàng, **nhóm theo hãng**, đếm đơn, tính tỷ lệ đạt, xếp từ cao xuống thấp. Trong bảng tính, PivotTable làm được việc tương tự.\n\n## 3. So công bằng\n\nTrước khi cắt hợp đồng, hãy hỏi: hai hãng có nhận cùng loại việc không? Thêm cột vùng vào nhóm (bỏ xe nhà):\n\n```text\n  carrier zone  orders  otif_pct\nCarrier A  far     700      80.0\nCarrier B  far    1200      72.5\nCarrier A near    2000      92.2\nCarrier B near     300      85.0\n```\n\n> [!EXAMPLE] Ví dụ 6: Hãng B kém bao nhiêu?\n> **Nhìn gộp:** 89,0 - 75,0 = 14 điểm phần trăm.\n>\n> **Cơ cấu khác nhau:** 80% đơn của hãng B là tuyến xa, hãng A chỉ 26%. Tuyến xa thì ai cũng khó hơn.\n>\n> **Cho B cùng cơ cấu với A:** (2.000 × 85% + 700 × 72,5%) / 2.700 = 81,8%. Khoảng cách công bằng còn 7,2 điểm.\n>\n> **Rút ra:** hãng B vẫn kém hơn ở cả hai tuyến, nhưng chỉ bằng khoảng một nửa so với con số gộp. Nên đàm phán về tuyến xa trước, chưa nên cắt.\n\n> [!TIP] Luôn thêm một cột nữa\n> Trước khi kết luận từ một bảng, hãy chia nhỏ thêm một chiều: vùng, loại hàng, ngày trong tuần. Nếu kết luận còn đứng vững, bạn mới nên nói ra.\n\n> [!WARNING] Lỗi hay gặp\n> Nhờ AI viết câu lệnh rồi dùng luôn kết quả. Hãy kiểm tổng số dòng: ba hãng cộng lại phải đúng 6.000 đơn. Sai tổng thì mọi tỷ lệ đều đáng ngờ.\n\n> Nguồn: dữ liệu mô phỏng của khóa học; câu lệnh đã chạy bằng DuckDB 2.0.1.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Sẵn sàng 99,8% thì tháng 30 ngày được ngừng tối đa bao nhiêu giờ?\n2. Một rủi ro có khả năng 10% một năm, thiệt hại 600 triệu đồng. Biện pháp giá 25 triệu đồng một năm giảm khả năng còn 3%. Có đáng làm không?\n3. Dùng deliveries.csv, tính tỷ lệ đủ hàng (không xét đúng hẹn) của ba đơn vị giao hàng.\n\n> [!NOTE] Đáp án\n> Câu 1: 720 × 0,2% = 1,44 giờ. Câu 2: 60 - 18 - 25 = 17 triệu đồng lợi ích ròng, nên làm. Câu 3: xe nhà 98,0%, hãng A 96,0%, hãng B 89,6%.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i04_fc",
      "moduleId": "mis_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Quản lý nguồn dữ liệu (10 thẻ)",
      "summary": "Phân loại, kho dữ liệu, tập trung, phân tán, bảo mật và khai thác.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mis_fc04_1",
            "front": "Dữ liệu gốc",
            "back": "Dữ liệu dùng lại nhiều lần: khách, hàng, nhà cung cấp, nhân viên"
          },
          {
            "id": "mis_fc04_2",
            "front": "Kho dữ liệu",
            "back": "Nơi gộp nhiều nguồn, giữ lịch sử, chỉ để phân tích"
          },
          {
            "id": "mis_fc04_3",
            "front": "ETL",
            "back": "Trích xuất, biến đổi, nạp"
          },
          {
            "id": "mis_fc04_4",
            "front": "Điểm hỏng duy nhất",
            "back": "Một nơi hỏng làm cả hệ thống dừng"
          },
          {
            "id": "mis_fc04_5",
            "front": "Sao chép",
            "back": "Nhiều nơi giữ cùng một dữ liệu"
          },
          {
            "id": "mis_fc04_6",
            "front": "Phân mảnh",
            "back": "Mỗi nơi giữ một phần dữ liệu"
          },
          {
            "id": "mis_fc04_7",
            "front": "Định lý CAP",
            "back": "Khi mất liên lạc, phải chọn giữa nhất quán và sẵn sàng"
          },
          {
            "id": "mis_fc04_8",
            "front": "RBAC",
            "back": "Cấp quyền cho vai trò, rồi gán người vào vai trò"
          },
          {
            "id": "mis_fc04_9",
            "front": "Tách nhiệm vụ",
            "back": "Không để một người làm trọn quy trình có tiền"
          },
          {
            "id": "mis_fc04_10",
            "front": "Thiệt hại kỳ vọng",
            "back": "Khả năng xảy ra × thiệt hại"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i04_quiz",
      "moduleId": "mis_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Quản lý nguồn dữ liệu (8 câu • 15 phút)",
      "summary": "Kiểm tra phân loại dữ liệu, kho, tập trung và phân tán, bảo mật, so sánh công bằng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "mis_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Đâu là dữ liệu gốc?",
            "options": [
              {
                "id": "a",
                "text": "Danh mục hàng hóa"
              },
              {
                "id": "b",
                "text": "Một hóa đơn bán hàng"
              },
              {
                "id": "c",
                "text": "Một lần quét kho"
              },
              {
                "id": "d",
                "text": "Một lệnh chuyển tiền"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Danh mục hàng được dùng lại trong mọi giao dịch; ba mục kia là giao dịch.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mis_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Định lý CAP nói gì về lúc hai nơi mất liên lạc?",
            "options": [
              {
                "id": "a",
                "text": "Dữ liệu sẽ tự xóa"
              },
              {
                "id": "b",
                "text": "Chỉ cần mua máy mạnh hơn"
              },
              {
                "id": "c",
                "text": "Hai nơi luôn giống nhau"
              },
              {
                "id": "d",
                "text": "Phải chọn giữa nhất quán và sẵn sàng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hoặc dừng nhận lệnh để giữ số đúng, hoặc phục vụ tiếp và chấp nhận tạm lệch.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mis_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao không nên chạy báo cáo nhiều năm trên cơ sở dữ liệu bán hàng vào giờ cao điểm?",
            "options": [
              {
                "id": "a",
                "text": "Báo cáo sẽ luôn sai"
              },
              {
                "id": "b",
                "text": "Có thể làm chậm việc bán hàng"
              },
              {
                "id": "c",
                "text": "Luật cấm"
              },
              {
                "id": "d",
                "text": "Dữ liệu cũ tự mất"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hai loại việc tranh nhau tài nguyên; kho dữ liệu riêng giải quyết điều này.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mis_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Một nhân viên vừa tạo nhà cung cấp mới vừa duyệt trả tiền. Nguyên tắc nào bị vi phạm?",
            "options": [
              {
                "id": "a",
                "text": "Kiểm kê cuốn chiếu"
              },
              {
                "id": "b",
                "text": "Sao chép dữ liệu"
              },
              {
                "id": "c",
                "text": "Tách nhiệm vụ"
              },
              {
                "id": "d",
                "text": "Phân mảnh dữ liệu"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Một người khép kín quy trình có tiền thì gian lận không cần đồng phạm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mis_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Công ty phát hiện tệp khách hàng bị lộ, có thể gây hại cho khách. Theo Điều 23 Luật 91/2025, thời hạn thông báo cho cơ quan chuyên trách là bao lâu?",
            "options": [
              {
                "id": "a",
                "text": "30 ngày từ khi khách khiếu nại"
              },
              {
                "id": "b",
                "text": "Không cần thông báo"
              },
              {
                "id": "c",
                "text": "Cuối quý"
              },
              {
                "id": "d",
                "text": "Chậm nhất 72 giờ từ khi phát hiện"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Thời hạn tính từ lúc phát hiện vi phạm, nên phải có người trực và quy trình sẵn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mis_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Doanh thu 7.200 triệu đồng một tháng, bán 30 ngày, mỗi ngày 12 giờ. Hệ thống ngừng 4 giờ trong giờ bán thì doanh thu bị gián đoạn là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "80 triệu đồng"
              },
              {
                "id": "b",
                "text": "20 triệu đồng"
              },
              {
                "id": "c",
                "text": "40 triệu đồng"
              },
              {
                "id": "d",
                "text": "240 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Một giờ: 7.200 / 360 = 20 triệu đồng; 4 giờ là 80.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mis_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Rủi ro có khả năng 5% một năm, thiệt hại 2.000 triệu đồng. Biện pháp giảm khả năng còn 1%. Chi tối đa bao nhiêu một năm thì còn đáng?",
            "options": [
              {
                "id": "a",
                "text": "100 triệu đồng"
              },
              {
                "id": "b",
                "text": "80 triệu đồng"
              },
              {
                "id": "c",
                "text": "20 triệu đồng"
              },
              {
                "id": "d",
                "text": "2.000 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Thiệt hại kỳ vọng giảm từ 100 xuống 20, nên lợi ích là 80 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mis_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Hãng X đạt 90% ở tuyến gần, 70% ở tuyến xa. Nếu 25% đơn là tuyến xa thì tỷ lệ đạt chung là bao nhiêu?",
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
                "text": "85%"
              },
              {
                "id": "d",
                "text": "87,5%"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "0,75 × 90 + 0,25 × 70 = 67,5 + 17,5 = 85.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i05_concept",
      "moduleId": "mis_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Logistics là gì và tốn bao nhiêu tiền?",
      "summary": "Khái niệm, bảy điều đúng, các khoản chi phí và vị trí của Việt Nam.",
      "externalUrl": "https://www.youtube.com/watch?v=e41XWVnu_eA",
      "contentText": "> Câu hỏi của bài: **khách trả 25 nghìn đồng tiền ship. Bếp Ấm thật sự tốn bao nhiêu cho một đơn?**\n\nHọc xong bài này, bạn định nghĩa được logistics, liệt kê các khoản chi phí và tính chi phí trên mỗi đơn *(CLO3)*.\n\n## 1. Khái niệm\n\n**Logistics** là việc lập kế hoạch, thực hiện và kiểm soát dòng hàng hóa, dòng thông tin và các dịch vụ đi kèm, từ nơi sinh ra tới nơi tiêu dùng, sao cho đáp ứng khách hàng. Nó là một phần của **chuỗi cung ứng**: chuỗi cung ứng gồm cả mua, sản xuất và quan hệ giữa các công ty; logistics lo chuyện hàng nằm ở đâu và đi thế nào.\n\nNgười trong nghề hay nhắc tới bảy điều đúng: đúng hàng, đúng lượng, đúng tình trạng, đúng nơi, đúng lúc, đúng khách, đúng chi phí. Điều đáng chú ý là **mỗi chữ \"đúng\" cần một dữ liệu**. Không có mã hàng chuẩn thì không thể có đúng hàng; không có địa chỉ sạch thì không thể có đúng nơi.\n\n## 2. Một đơn hàng tốn bao nhiêu?\n\n> [!EXAMPLE] Ví dụ 1: Chi phí giao 6.000 đơn tháng 11\n> **Dữ liệu:** phí ghi trong deliveries.csv: 134,2 triệu đồng (xe nhà 14,4, hãng A 77,2, hãng B 42,6). Ngoài tệp còn chi phí cố định của xe nhà: 24 triệu đồng tiền tài xế, thuê xe, bãi đỗ.\n>\n> **Tính:** (134,2 + 24) / 6.000 = 158,2 / 6.000 = 26,4 nghìn đồng mỗi đơn, bằng 5,3% giá trị đơn trung bình 500 nghìn đồng.\n>\n> **Còn thiếu:** lương kho, thùng và băng keo, tiền vốn nằm trong hàng, hàng hư, đơn giao lại. Bài 5.5 sẽ tính phần giao lại.\n>\n> **Rút ra:** tiền ship khách trả chưa đủ bù riêng phần vận chuyển. Con số trong một hệ thống hiếm khi là toàn bộ chi phí.\n\n| Nhóm chi phí | Gồm | Dữ liệu nằm ở |\n| :--- | :--- | :--- |\n| Vận chuyển | Cước, xăng, tài xế | TMS, hóa đơn hãng |\n| Kho | Thuê, lương, điện | WMS, HRM, FRM |\n| Tồn kho | Vốn, hư hỏng, lỗi thời | ERP |\n| Xử lý đơn | Đóng gói, chăm sóc khách, hàng trả | OMS, CRM |\n\n## 3. Góc nhìn Việt Nam: logistics tốn bao nhiêu phần nền kinh tế?\n\nTheo Tạp chí Công Thương ngày 22 tháng 9 năm 2026, chi phí logistics của Việt Nam vào khoảng 16% đến 17% GDP; năm 2014 con số này còn trên 20%. Về **chỉ số hiệu quả logistics (LPI)** của Ngân hàng Thế giới, năm 2023 Việt Nam đạt 3,3 điểm, hạng 43 trên 139. Quyết định 2229/QĐ-TTg ngày 9 tháng 10 năm 2025 đặt mục tiêu tới năm 2035: chi phí còn 12% đến 15% GDP và vào nhóm 40 nước đứng đầu LPI.\n\nHai con số của Bếp Ấm và của cả nước không so trực tiếp được: 5,3% là phần vận chuyển trên giá trị đơn, còn 16% là mọi chi phí logistics trên GDP. Hãy luôn hỏi mẫu số là gì.\n\n> [!TIP] Bắt đầu từ một đơn\n> Chọn một đơn thật, đi theo nó từ lúc đặt tới lúc nhận và ghi mọi khoản tiền, mọi lần chạm tay. Một buổi chiều như vậy dạy nhiều hơn một báo cáo dày.\n\n> [!WARNING] Lỗi hay gặp\n> Nghĩ logistics chỉ là giao hàng. Hàng nằm yên trong kho cũng đang tốn tiền.\n\n> Nguồn: [Tạp chí Công Thương, 22/9/2026](https://tapchicongthuong.vn/toi-uu-hoa-chi-phi-logistics--tao-dong-luc-thuc-day-xuat-khau-552033.htm); [Hà Nội Mới, 22/12/2026](https://hanoimoi.vn/tao-dot-pha-de-nganh-logistics-tro-thanh-dong-luc-tang-truong-1771876.html)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i05_actors",
      "moduleId": "mis_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Các bên liên quan: ai làm gì, ai cần dữ liệu gì?",
      "summary": "Từ 1PL tới 5PL, bản đồ các bên của một đơn hàng và cách chọn mức thuê ngoài.",
      "externalUrl": "https://www.youtube.com/watch?v=VV-_2Z75png",
      "contentText": "> Câu hỏi của bài: **hộp dao tới tay khách bị móp. Kho, hãng vận chuyển, người giao và sàn đều nói \"không phải tôi\". Tìm sự thật ở đâu?**\n\nHọc xong bài này, bạn xác định được các bên trong một dòng hàng, phân biệt 1PL tới 5PL và nêu dữ liệu cần trao đổi *(CLO2, CLO3)*.\n\n## 1. Các bên quanh một đơn hàng\n\n| Bên | Việc chính | Cần biết | Phải báo lại |\n| :--- | :--- | :--- | :--- |\n| Bếp Ấm (chủ hàng) | Bán, đóng gói | Trạng thái đơn | Nội dung, cân nặng |\n| Hãng vận chuyển | Lấy, chuyển, giao | Địa chỉ, giờ hẹn | Giờ quét, ảnh giao |\n| Sàn thương mại điện tử | Nhận đơn, giữ tiền | Đã giao chưa | Đơn mới, tiền đối soát |\n| Khách nhận | Nhận, kiểm hàng | Giờ giao dự kiến | Hàng đủ, còn tốt |\n| Cơ quan nhà nước | Hải quan, thuế, giao thông | Chứng từ | Kết quả thông quan |\n\nCâu trả lời cho hộp dao móp nằm ở **thời điểm chuyển giao**. Mỗi lần hàng đổi tay phải có một lần quét và, với hàng dễ vỡ, một tấm ảnh. Bên nào nhận mà không báo hỏng thì chịu trách nhiệm từ lúc đó. Không có dữ liệu ở điểm chuyển giao thì chỉ còn cãi nhau.\n\n## 2. Từ 1PL tới 5PL\n\n- **1PL:** tự làm lấy. Xe nhà của Bếp Ấm giao tuyến gần.\n- **2PL:** thuê phương tiện hoặc kho, ví dụ thuê một chuyến xe tải.\n- **3PL:** thuê trọn dịch vụ: lấy hàng, lưu kho, đóng gói, giao, thu hộ.\n- **4PL:** thuê một bên điều phối nhiều hãng 3PL và hệ thống thông tin của cả chuỗi.\n- **5PL:** cách gọi chưa thống nhất, thường chỉ mô hình gom nhu cầu của nhiều chuỗi và tối ưu bằng nền tảng số.\n\nCàng lên cao, công ty càng giao đi nhiều việc tay chân, và càng **phụ thuộc vào dữ liệu** để kiểm soát người làm thay.\n\n> [!EXAMPLE] Ví dụ 2: Mỗi lần chuyển giao mất 2% thông tin\n> **Dữ liệu:** một đơn đi qua 4 lần chuyển giao. Mỗi lần có 98% khả năng được quét đúng và đủ.\n>\n> **Tính:** 0,98 × 0,98 × 0,98 × 0,98 = 92,2% đơn có hành trình trọn vẹn. Với 4.200 đơn giao qua hãng ngoài, khoảng 326 đơn bị đứt dấu vết.\n>\n> **Rút ra:** mỗi mắt xích trông rất tốt nhưng cả chuỗi thì không. Bớt một lần chuyển giao đáng giá hơn nhắc mọi người \"quét cẩn thận hơn\".\n\n## 3. Ký gì với bên thứ ba?\n\nNgoài giá, hợp đồng nên có một phụ lục dữ liệu: các mốc phải quét, thời hạn gửi về, định dạng tệp hoặc API, ai sở hữu dữ liệu khách, xóa dữ liệu khi hết hợp đồng, và mức đạt tối thiểu có kèm cách tính. Tên, số điện thoại và địa chỉ người nhận là dữ liệu cá nhân, nên chỉ gửi những gì cần để giao.\n\n> [!TIP] Vẽ điểm chuyển giao\n> Lấy một đơn, đánh dấu mỗi lần hàng đổi tay và ghi bên cạnh: ai quét, dữ liệu về hệ thống nào, sau bao lâu. Chỗ trống trên hình chính là chỗ sẽ tranh cãi.\n\n> [!WARNING] Lỗi hay gặp\n> Thuê ngoài rồi coi như hết trách nhiệm. Với khách, tên trên thùng hàng vẫn là Bếp Ấm.\n\n> Nguồn: kiến thức chung về dịch vụ logistics; tỷ lệ 98% là giả định.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i05_inout",
      "moduleId": "mis_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Logistics bên ngoài và bên trong",
      "summary": "Hai vùng của logistics, đường đi của người lấy hàng, và cách một thay đổi trong kho làm lợi cho khâu giao.",
      "externalUrl": "https://www.youtube.com/watch?v=UPFp7UTkt64",
      "contentText": "> Câu hỏi của bài: **hãng vận chuyển lấy hàng lúc 16 giờ. Kho soạn xong lúc 16 giờ 20. Đơn trễ là lỗi của ai?**\n\nHọc xong bài này, bạn phân biệt được logistics bên ngoài và bên trong, tính năng suất lấy hàng và chỉ ra chỗ hai phần ảnh hưởng nhau *(CLO2, CLO3)*.\n\n## 1. Ranh giới là cửa kho\n\n| | Bên ngoài (external) | Bên trong (internal) |\n| :--- | :--- | :--- |\n| Gồm | Đầu vào từ nhà cung cấp, đầu ra tới khách, hàng trả về | Nhận, cất, lấy, đóng gói, chuyển giữa kho và cửa hàng |\n| Ai kiểm soát | Nhiều công ty | Chính mình |\n| Hệ thống | TMS, cổng hãng vận chuyển | WMS, máy quét |\n| Bất định | Kẹt xe, thời tiết, bão | Hàng để sai chỗ, thiếu người |\n| Cách cải tiến | Hợp đồng, chọn đối tác, gom chuyến | Sắp xếp lại, chuẩn hóa thao tác |\n\nCó tài liệu xếp vận chuyển giữa các cơ sở của cùng công ty vào phần bên ngoài. Không sao, miễn là trong một báo cáo bạn dùng thống nhất một cách và ghi rõ.\n\n## 2. Người lấy hàng đi bộ bao xa?\n\n> [!EXAMPLE] Ví dụ 3: Dời hàng bán chạy ra gần cửa\n> **Dữ liệu:** 200 đơn online mỗi ngày. Hiện một đơn mất 9 phút, trong đó 5 phút là đi bộ. Dữ liệu WMS cho thấy 20% mã hàng chiếm 70% lượt lấy, nhưng đang nằm rải khắp kho.\n>\n> **Thay đổi:** đưa nhóm 20% về kệ gần bàn đóng gói. Đi thử 30 đơn: thời gian đi bộ còn 3 phút, tổng còn 7 phút.\n>\n> **Tính:** 200 × 2 / 60 = 6,7 giờ công tiết kiệm mỗi ngày; tổng công từ 30 giờ còn 23,3 giờ.\n>\n> **Rút ra:** không mua thêm gì cả, chỉ dùng dữ liệu đã có. Quan trọng hơn: kho soạn xong sớm, hãng lấy hàng đúng chuyến 16 giờ.\n\nCách xếp theo mức bán này là phân nhóm ABC mà bạn đã gặp ở phần WMS của Chương 2. Hãy lặp lại mỗi quý, vì nhóm bán chạy trước Tết khác hẳn sau Tết.\n\n## 3. Hai phần kéo nhau\n\n- **Trong ảnh hưởng ngoài:** soạn trễ thì lỡ chuyến; đóng sai cân nặng thì cước bị tính lại; quên quét thì khách không theo dõi được.\n- **Ngoài ảnh hưởng trong:** container về sớm hai ngày thì kho không còn chỗ; mưa lớn thì hàng hoàn dồn về cùng lúc.\n\nVì vậy hai phần phải dùng chung **một mốc thời gian**: giờ chốt đơn, giờ soạn xong, giờ hãng tới. Chú Bình và hãng A thống nhất: đơn đặt trước 14 giờ đi trong ngày. Con số đó phải có mặt cùng lúc trên trang web, trong WMS và trong hợp đồng.\n\n> [!TIP] Sửa bên trong trước\n> Bên trong do mình kiểm soát, rẻ và có kết quả trong vài tuần. Đem số liệu sạch đi đàm phán với hãng vận chuyển thì cũng dễ nói chuyện hơn.\n\n> [!WARNING] Lỗi hay gặp\n> Đổ hết lỗi trễ cho hãng vận chuyển khi chưa so giờ bàn giao thật. Có nhật ký quét mới biết đơn trễ từ khâu nào.\n\n> Nguồn: kiến thức chung; số liệu lấy hàng là giả định của khóa học.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i05_tms",
      "moduleId": "mis_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.4: Phát triển hệ thống logistics: tự chở hay thuê, và phần mềm nào?",
      "summary": "Điểm hòa vốn của một chiếc xe, TMS làm gì, năm mức trưởng thành và lộ trình cho Bếp Ấm.",
      "externalUrl": "https://www.youtube.com/watch?v=XBIW6mb2IpQ",
      "contentText": "> Câu hỏi của bài: **xe nhà chỉ tốn 8 nghìn đồng một đơn, hãng A lấy 26 nghìn. Vậy mua thêm xe là có lời?**\n\nHọc xong bài này, bạn tính được điểm hòa vốn giữa tự chở và thuê ngoài, mô tả chức năng TMS và lập lộ trình nhiều bước *(CLO1, CLO3, CLO5)*.\n\n## 1. Chi phí cố định đổi câu trả lời\n\n> [!EXAMPLE] Ví dụ 4: Bao nhiêu đơn thì một chiếc xe hòa vốn?\n> **Dữ liệu:** xe nhà tốn 24 triệu đồng cố định mỗi tháng cộng 8 nghìn đồng mỗi đơn. Hãng A lấy 26 nghìn đồng mỗi đơn tuyến gần.\n>\n> **Tính:** 24.000 / (26 - 8) = 1.333,3, tức phải từ 1.334 đơn mỗi tháng.\n>\n> **Hiện tại:** xe chở 1.800 đơn: 24 + 14,4 = 38,4 triệu đồng, hay 21,3 nghìn đồng mỗi đơn. Thuê hãng A thì 1.800 × 26 = 46,8 triệu đồng. Xe nhà lời 8,4 triệu đồng mỗi tháng.\n>\n> **Chiếc thứ hai:** tuyến gần còn 2.300 đơn đang thuê ngoài. Về số học thì đủ hòa vốn, nhưng chỉ khi các đơn đó nằm gọn trong giờ và khu vực một xe chạy được.\n>\n> **Rút ra:** so 8 với 26 là so sai. Câu hỏi đúng là \"có chắc giữ được trên 1.334 đơn mỗi tháng, kể cả tháng vắng?\"\n\n## 2. TMS làm được gì?\n\n**Hệ thống quản lý vận tải (TMS)** nối đơn hàng với chuyến xe. Năm chức năng chính:\n\n1. **Chọn hãng:** so giá và mức đạt của từng hãng theo tuyến.\n2. **Xếp tuyến:** gom đơn, sắp thứ tự điểm giao.\n3. **Theo dõi:** cập nhật trạng thái và báo khách khi trễ.\n4. **Đối soát cước:** so hóa đơn của hãng với giá trong hợp đồng.\n5. **Báo cáo:** chi phí và mức đạt theo hãng, tuyến, tuần.\n\nTrong một dự án nhỏ, chức năng 4 thường trả tiền nhanh nhất. Nếu 2% dòng cước của hai hãng bị tính sai có lợi cho hãng, với tổng cước 119,8 triệu đồng một tháng thì khoảng 2,4 triệu đồng đang trôi đi mà không ai thấy.\n\n## 3. Năm mức, đi từng nấc\n\n| Mức | Trông như thế nào | Bước tiếp |\n| :--- | :--- | :--- |\n| 1 | Gọi điện, nhắn tin, sổ tay | Ghi mọi đơn vào một bảng |\n| 2 | Bảng tính, cổng riêng của từng hãng | Một mã đơn dùng chung |\n| 3 | Hệ thống nối qua API | Đo OTIF theo hãng và tuyến |\n| 4 | Tự chọn hãng theo quy tắc | Dự báo nhu cầu |\n| 5 | Dự báo và tự điều chỉnh, có người giám sát | Giữ dữ liệu sạch |\n\nBếp Ấm đang ở mức 2. Lộ trình hợp lý là lên mức 3 trong sáu tháng: một mã đơn chung, nối API với hãng A và B, đo OTIF mỗi tuần. Nhảy thẳng lên mức 5 nghĩa là dùng thuật toán tối ưu trên dữ liệu sai. Chuyển đổi xanh cũng bắt đầu từ đây: muốn giảm khí thải thì trước hết phải biết số kilômét và tỷ lệ chuyến chạy rỗng.\n\n> [!TIP] Thuê bao trước, tự viết sau\n> Dùng phần mềm theo tháng để hiểu mình cần gì. Sau một năm, bạn mới đủ hiểu để biết phần nào đáng tự làm.\n\n> [!WARNING] Lỗi hay gặp\n> Chỉ đưa chi phí biến đổi vào bảng so sánh, quên tài xế nghỉ phép, xe hỏng, mùa vắng.\n\n> Nguồn: kiến thức chung; dữ liệu mô phỏng của khóa học, chi phí cố định của xe là giả định.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i05_kpi",
      "moduleId": "mis_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.5: Quản trị logistics bằng số: OTIF và chi phí thật",
      "summary": "Bốn chỉ tiêu, cách đọc OTIF, cộng chi phí của đơn hỏng vào giá cước và họp tuần 20 phút.",
      "externalUrl": "https://www.youtube.com/watch?v=3XyEVn44yaQ",
      "contentText": "> Câu hỏi của bài: **tuyến xa: hãng A 36 nghìn đồng, đạt 80%; hãng B 30 nghìn đồng, đạt 72,5%. Hãng nào rẻ hơn?**\n\nHọc xong bài này, bạn tính được OTIF, chi phí thật mỗi đơn và ra quyết định chọn hãng theo tuyến *(CLO3, CLO4)*.\n\n## 1. Bốn chỉ tiêu là đủ để bắt đầu\n\n| Chỉ tiêu | Công thức | Bếp Ấm, tháng 11 |\n| :--- | :--- | ---: |\n| Đúng hẹn | Đơn giao không muộn hơn ngày hẹn / tổng đơn | 90,0% |\n| Đủ hàng | Đơn giao đủ số lượng / tổng đơn | 95,0% |\n| OTIF | Đơn vừa đúng hẹn vừa đủ / tổng đơn | 87,0% |\n| Chi phí mỗi đơn | Tổng chi phí giao / số đơn | 26,4 nghìn đồng |\n\nOTIF luôn **không lớn hơn** số nhỏ nhất trong hai số kia, vì khách chỉ hài lòng khi cả hai cùng đạt. Ở đây 87% nghĩa là 780 trên 6.000 khách không nhận đúng điều đã hứa.\n\n## 2. Giá cước chưa phải giá thật\n\n> [!EXAMPLE] Ví dụ 5: Cộng cái giá của đơn hỏng\n> **Dữ liệu:** mỗi đơn không đạt tốn trung bình 120 nghìn đồng (gọi điện, giao lại, giảm giá xin lỗi), như đã tính ở Chương 1.\n>\n> **Tuyến xa:** hãng A: 36 + 20% × 120 = 60 nghìn đồng. Hãng B: 30 + 27,5% × 120 = 63 nghìn đồng.\n>\n> **Tuyến gần:** hãng A: 26 + 7,8% × 120 = 35,4 nghìn đồng. Hãng B: 22 + 15% × 120 = 40 nghìn đồng.\n>\n> **Rút ra:** hãng B rẻ trên hóa đơn nhưng đắt hơn trên thực tế, ở cả hai tuyến.\n\n> [!EXAMPLE] Ví dụ 6: Kết luận chắc tới đâu?\n> **Câu hỏi:** một đơn hỏng tốn bao nhiêu thì hai hãng ngang nhau ở tuyến xa?\n>\n> **Tính:** (36 - 30) / (27,5% - 20%) = 6 / 7,5% = 80 nghìn đồng.\n>\n> **Rút ra:** nếu một đơn hỏng thật sự chỉ tốn 60 nghìn đồng thì hãng B lại rẻ hơn. Vì vậy hãy đo khoản 120 nghìn đồng cho kỹ trước khi đổi hãng, và dùng các con số này để đàm phán: hãng B nâng mức đạt lên 75% là ngang hãng A.\n\n## 3. Họp tuần 20 phút\n\nChỉ tiêu chỉ có ích khi có người hành động. Chị Thảo đặt một cuộc họp cố định, một trang số liệu, ba câu hỏi: tuần này chỉ tiêu nào vượt ngưỡng, nguyên nhân lớn nhất là gì, ai làm gì trước thứ Sáu. Ngưỡng cảnh báo: OTIF của một hãng trên một tuyến dưới 80% hai tuần liền thì gọi hãng; dưới 75% thì chuyển bớt đơn.\n\nHai điều phải giữ. Thứ nhất, **công thức cố định**: hãng tự tính \"đúng hẹn\" từ lúc họ nhận hàng, còn bạn tính từ lời hứa với khách, nên hai con số khác nhau là chuyện thường; ghi công thức vào hợp đồng. Thứ hai, **so đủ lớn**: hãng B chỉ có 300 đơn tuyến gần, nên chênh vài điểm trong một tuần có thể chỉ là may rủi.\n\n> [!TIP] Bắt đầu từ lỗi lớn nhất\n> Trong 780 đơn không đạt, 600 đơn có giao trễ. Vậy sửa chuyện trễ trước khi sửa chuyện thiếu hàng.\n\n> [!WARNING] Lỗi hay gặp\n> Thưởng theo riêng \"đúng hẹn\". Tài xế có thể quét \"đã giao\" trước khi tới nơi. Hãy luôn ghép với một chỉ tiêu do khách xác nhận.\n\n> Nguồn: dữ liệu mô phỏng của khóa học; chi phí mỗi đơn hỏng là giả định.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Một xe có chi phí cố định 30 triệu đồng mỗi tháng và 10 nghìn đồng mỗi đơn; thuê ngoài 25 nghìn đồng mỗi đơn. Tìm điểm hòa vốn.\n2. Trong 1.000 đơn có 80 đơn trễ, 50 đơn thiếu hàng, 20 đơn vừa trễ vừa thiếu (đã nằm trong cả hai số trên). Tính OTIF.\n3. Dùng deliveries.csv, tính OTIF của tuyến gần và tuyến xa cho cả ba đơn vị giao hàng gộp lại.\n\n> [!NOTE] Đáp án\n> Câu 1: 30.000 / 15 = 2.000 đơn mỗi tháng. Câu 2: số đơn không đạt là 80 + 50 - 20 = 110, nên OTIF 89%. Câu 3: tuyến gần 92,4%, tuyến xa 75,3%.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i05_fc",
      "moduleId": "mis_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Logistics và hệ thống thông tin (9 thẻ)",
      "summary": "Khái niệm, các bên, bên trong và bên ngoài, TMS, OTIF.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mis_fc05_1",
            "front": "Logistics",
            "back": "Lập kế hoạch, thực hiện, kiểm soát dòng hàng và dòng thông tin tới khách"
          },
          {
            "id": "mis_fc05_2",
            "front": "Logistics bên ngoài",
            "back": "Đầu vào từ nhà cung cấp, đầu ra tới khách, hàng trả về"
          },
          {
            "id": "mis_fc05_3",
            "front": "Logistics bên trong",
            "back": "Nhận, cất, lấy, đóng gói và chuyển nội bộ"
          },
          {
            "id": "mis_fc05_4",
            "front": "3PL",
            "back": "Bên thứ ba làm trọn dịch vụ logistics"
          },
          {
            "id": "mis_fc05_5",
            "front": "4PL",
            "back": "Bên điều phối nhiều hãng 3PL và hệ thống thông tin"
          },
          {
            "id": "mis_fc05_6",
            "front": "TMS",
            "back": "Hệ thống quản lý vận tải"
          },
          {
            "id": "mis_fc05_7",
            "front": "OTIF",
            "back": "Tỷ lệ đơn vừa đúng hẹn vừa đủ hàng"
          },
          {
            "id": "mis_fc05_8",
            "front": "Điểm hòa vốn tự chở",
            "back": "Chi phí cố định / (cước thuê ngoài - chi phí biến đổi mỗi đơn)"
          },
          {
            "id": "mis_fc05_9",
            "front": "Chi phí thật mỗi đơn",
            "back": "Cước + tỷ lệ hỏng × chi phí một đơn hỏng"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i05_quiz",
      "moduleId": "mis_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Logistics và hệ thống thông tin (8 câu • 15 phút)",
      "summary": "Kiểm tra khái niệm, các bên, TMS, hòa vốn, OTIF.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "mis_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Việc nào thuộc logistics bên trong?",
            "options": [
              {
                "id": "a",
                "text": "Lấy hàng từ kệ và đóng gói"
              },
              {
                "id": "b",
                "text": "Hãng vận chuyển giao tới nhà khách"
              },
              {
                "id": "c",
                "text": "Nhà cung cấp chở hàng tới kho"
              },
              {
                "id": "d",
                "text": "Làm thủ tục hải quan"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lấy và đóng gói diễn ra sau cửa kho, do công ty tự kiểm soát.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mis_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "OTIF đo điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Chi phí mỗi đơn"
              },
              {
                "id": "b",
                "text": "Số chuyến xe mỗi ngày"
              },
              {
                "id": "c",
                "text": "Số ngày hàng nằm kho"
              },
              {
                "id": "d",
                "text": "Tỷ lệ đơn vừa đúng hẹn vừa đủ hàng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hai điều kiện phải cùng đạt thì đơn mới được tính.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mis_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Khách nhận hàng móp, các bên đổ lỗi cho nhau. Dữ liệu nào giúp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Doanh thu tháng"
              },
              {
                "id": "b",
                "text": "Lần quét và ảnh ở từng điểm chuyển giao"
              },
              {
                "id": "c",
                "text": "Danh sách nhà cung cấp"
              },
              {
                "id": "d",
                "text": "Tồn kho cuối ngày"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bên nhận mà không báo hỏng thì chịu trách nhiệm từ thời điểm nhận.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mis_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Bếp Ấm thuê một công ty điều phối hãng A, hãng B và hệ thống thông tin của cả chuỗi. Đây là mô hình nào?",
            "options": [
              {
                "id": "a",
                "text": "1PL"
              },
              {
                "id": "b",
                "text": "2PL"
              },
              {
                "id": "c",
                "text": "4PL"
              },
              {
                "id": "d",
                "text": "3PL"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Bên điều phối nhiều nhà cung cấp dịch vụ và hệ thống thông tin là 4PL.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mis_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Công ty đang quản lý giao hàng bằng tin nhắn và sổ tay. Bước tiếp theo hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Mua thuật toán tối ưu tuyến bằng AI"
              },
              {
                "id": "b",
                "text": "Đầu tư robot kho"
              },
              {
                "id": "c",
                "text": "Đổi hết hãng vận chuyển"
              },
              {
                "id": "d",
                "text": "Ghi mọi đơn vào một bảng thống nhất"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mọi mức cao hơn đều cần dữ liệu đơn hàng đầy đủ và thống nhất trước đã.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mis_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Xe nhà: cố định 20 triệu đồng mỗi tháng, biến đổi 10 nghìn đồng mỗi đơn. Thuê ngoài 30 nghìn đồng. Điểm hòa vốn là bao nhiêu đơn mỗi tháng?",
            "options": [
              {
                "id": "a",
                "text": "1.000 đơn"
              },
              {
                "id": "b",
                "text": "667 đơn"
              },
              {
                "id": "c",
                "text": "2.000 đơn"
              },
              {
                "id": "d",
                "text": "500 đơn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "20.000 / (30 - 10) = 1.000.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mis_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Hãng X: cước 20 nghìn đồng, 25% đơn hỏng. Hãng Y: cước 28 nghìn đồng, 10% đơn hỏng. Mỗi đơn hỏng tốn 100 nghìn đồng. Chọn hãng nào?",
            "options": [
              {
                "id": "a",
                "text": "Hãng X, vì cước thấp hơn 8 nghìn đồng"
              },
              {
                "id": "b",
                "text": "Hãng Y, chi phí thật thấp hơn 7 nghìn đồng"
              },
              {
                "id": "c",
                "text": "Hai hãng như nhau"
              },
              {
                "id": "d",
                "text": "Hãng X, chi phí thật thấp hơn 7 nghìn đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hãng X: 20 + 25 = 45 nghìn đồng. Hãng Y: 28 + 10 = 38 nghìn đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mis_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "500 đơn: 40 trễ, 30 thiếu hàng, 10 vừa trễ vừa thiếu (đã tính trong cả hai). OTIF là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "86%"
              },
              {
                "id": "b",
                "text": "92%"
              },
              {
                "id": "c",
                "text": "88%"
              },
              {
                "id": "d",
                "text": "94%"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đơn không đạt: 40 + 30 - 10 = 60; 440 / 500 = 88%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i05_logistics",
      "moduleId": "mis_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, nhóm: Hệ thống thông tin trong logistics hiện đại",
      "summary": "Tuần 5 và 6: tính từ 6.000 đơn giao hàng, so hai phương án và thuyết trình 15 phút.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-0 (không dùng AI khi trình bày và trả lời câu hỏi).** Khi chuẩn bị, nhóm được dùng AI để kiểm tra chính tả và gợi ý bố cục, nhưng mọi con số phải do nhóm tính lại và mọi thành viên phải giải thích được. Trang chiếu cuối ghi rõ AI đã giúp việc gì.\n\n## Yêu cầu\n\nVẫn nhóm cũ, chuẩn bị từ tuần 5, trình bày ở tuần 6. Đề tài theo đề cương: **vai trò của hệ thống thông tin trong quản trị logistics hiện đại**, trình bày dưới dạng một lời khuyên cho chị Thảo *(CLO1, CLO2, CLO3)*:\n\n1. **Câu hỏi:** Bếp Ấm nên giao đơn online bằng cách nào trong sáu tháng tới, và cần hệ thống gì để theo dõi?\n2. **Bằng chứng:** tính từ deliveries.csv ít nhất bốn con số, trong đó có OTIF theo hãng **và** theo vùng. Đối chiếu với sổ số chuẩn.\n3. **Hai phương án** với chi phí thật mỗi đơn (Bài 5.5) và điểm hòa vốn nếu có xe nhà (Bài 5.4).\n4. **Một sơ đồ** cho thấy dữ liệu đi giữa trang bán hàng, WMS, TMS, hãng vận chuyển và kế toán, đánh dấu chỗ quét ở mỗi lần chuyển giao.\n5. **Trình bày 15 phút, hỏi đáp 5 phút.** Mở bằng lời khuyên, kết bằng điều có thể làm nhóm đổi ý. Mọi thành viên đều nói.\n\n**Sản phẩm:** tối đa 8 trang chiếu, một tệp tính (bảng tính hoặc SQL) người khác chạy lại được, bảng phân công. Nhóm được dùng một doanh nghiệp logistics thật thay cho Bếp Ấm nếu có số liệu và nguồn rõ ràng. Thời lượng và số trang là gợi ý của khóa mở; tại trường, hãy theo quy định của giảng viên.\n\n> [!TIP] Trang đầu là câu trả lời\n> Viết lời khuyên thành một câu có con số ở trang đầu. Phần còn lại chỉ để chứng minh câu đó.\n\n> [!WARNING] Kể lịch sử logistics\n> Năm trang định nghĩa không giúp chị Thảo quyết định. Giữ phần khái niệm trong một trang.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Hình thức trình bày (CLO3)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Ít chữ, biểu đồ đúng loại, tiêu đề nói kết luận."
          },
          {
            "criterion": "Nội dung (CLO2, CLO3)",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Bốn con số đúng, so hãng trên cùng tuyến, chi phí thật mỗi đơn, hai phương án và một lời khuyên cụ thể."
          },
          {
            "criterion": "Hỗ trợ kỹ thuật (CLO1)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Sơ đồ dòng dữ liệu rõ, tệp tính chạy lại được, có bản dự phòng."
          },
          {
            "criterion": "Kỹ năng trình bày và trả lời (CLO3)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Mở bằng lời khuyên, nói rõ, mọi thành viên đều nói và giải thích được con số."
          },
          {
            "criterion": "Thời gian (CLO3)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đúng 15 phút, chênh lệch không quá 1 phút."
          }
        ]
      },
      "estimatedMinutes": 360,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i06_req",
      "moduleId": "mis_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Khảo sát và viết yêu cầu: hiểu việc trước khi chọn máy",
      "summary": "Bốn cách khảo sát, yêu cầu chức năng và phi chức năng, tiêu chí nghiệm thu, xếp ưu tiên MoSCoW.",
      "externalUrl": "https://www.youtube.com/watch?v=40OPKOlYUjw",
      "contentText": "> Câu hỏi của bài: **chị Thảo nói \"làm cho tôi phần mềm trả hàng thật nhanh\". Nhanh là bao lâu, và nhanh cho ai?**\n\nHọc xong bài này, bạn chọn được cách khảo sát, viết yêu cầu đo được kèm tiêu chí nghiệm thu và xếp thứ tự ưu tiên *(CLO2, CLO4)*.\n\n## 1. Bài toán của chương này\n\nMỗi tháng Bếp Ấm có 240 lượt khách online trả hàng. Khách nhắn tin, nhân viên tìm đơn, hỏi kho, hỏi kế toán, gõ vào hai bảng tính rồi mới hoàn tiền. Trung bình khách chờ 6 ngày. Bốn bài tới đi trọn một vòng với đúng bài toán này: hỏi, vẽ quy trình, vẽ dữ liệu, vận hành. Bạn sẽ làm lại các bước đó với một doanh nghiệp thật trong tiểu luận.\n\n## 2. Bốn cách khảo sát\n\n| Cách | Cho biết | Điểm yếu |\n| :--- | :--- | :--- |\n| Phỏng vấn | Lý do, ngoại lệ, nỗi khổ | Người ta kể việc nên làm, không phải việc đang làm |\n| Quan sát tại chỗ | Việc thật, thời gian thật | Người bị nhìn làm khác đi |\n| Đọc chứng từ, dữ liệu | Khối lượng, lỗi, mùa vụ | Không nói vì sao |\n| Phiếu hỏi | Ý kiến của nhiều người | Hỏi sai thì đáp cũng sai |\n\nHãy dùng ít nhất hai cách và so chúng với nhau. Ở Bếp Ấm, nhân viên nói \"mỗi lượt trả mất 10 phút\"; Long bấm giờ 12 lượt và thấy 25 phút. Không ai nói dối: họ quên lần gõ thứ hai và cuộc gọi cho kho.\n\n## 3. Từ lời nói thành yêu cầu\n\n**Yêu cầu chức năng** nói hệ thống làm được gì. **Yêu cầu phi chức năng** nói làm tốt tới mức nào: nhanh, an toàn, dễ dùng, chạy được khi mất mạng. Mỗi yêu cầu cần một **tiêu chí nghiệm thu**, tức một phép thử mà hai người không quen nhau làm sẽ ra cùng kết luận.\n\n| Lời nói | Yêu cầu | Tiêu chí nghiệm thu |\n| :--- | :--- | :--- |\n| \"Thật nhanh\" | Khách nhận quyết định trong 1 ngày làm việc | 95% trong 40 lượt thử đạt hạn này |\n| \"Đừng bắt gõ hai lần\" | Một lần nhập, kho và kế toán cùng thấy | Tạo 1 phiếu, cả hai màn hình hiện trong 1 phút |\n| \"An toàn\" | Người tạo phiếu không tự duyệt hoàn tiền | Thử với cùng tài khoản: bị từ chối |\n\n> [!EXAMPLE] Ví dụ 1: Bao nhiêu công đang mất?\n> **Hiện tại:** 240 × 25 / 60 = 100 giờ công mỗi tháng.\n>\n> **Sau khi bỏ gõ lại và cuộc gọi:** còn 14 phút mỗi lượt, 240 × 14 / 60 = 56 giờ.\n>\n> **Tính:** tiết kiệm 44 giờ, mỗi giờ 52 nghìn đồng, là 2.288 nghìn đồng mỗi tháng.\n>\n> **Rút ra:** khoản tiết kiệm công nhỏ. Lý do chính để làm dự án là 6 ngày chờ của khách, nên yêu cầu số một phải là thời gian chờ, không phải số phút gõ máy.\n\nXếp ưu tiên theo **MoSCoW**: phải có (Must), nên có (Should), có thì tốt (Could), lần này chưa làm (Won't). Nhóm cuối quan trọng nhất, vì nó chặn dự án phình to. Với Bếp Ấm: phải có phiếu trả hàng dùng chung và chặn tự duyệt; nên có ảnh chụp hàng hỏng; có thì tốt là tin nhắn tự động; chưa làm là chatbot.\n\n> [!TIP] Câu hỏi mở khóa\n> Đừng hỏi \"anh chị cần phần mềm gì?\". Hãy hỏi \"lần gần nhất có khách trả hàng, chuyện gì đã xảy ra, từng bước một?\".\n\n> [!WARNING] Lỗi hay gặp\n> Viết giải pháp vào chỗ của yêu cầu: \"phải có nút màu xanh dùng AI\". Yêu cầu là điều cần đạt; nút bấm là một trong nhiều cách đạt.\n\n> Nguồn: kiến thức chung về phân tích hệ thống; số liệu trả hàng là giả định.",
      "config": {},
      "estimatedMinutes": 55,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i06_bpmn",
      "moduleId": "mis_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Vẽ quy trình bằng BPMN và tìm chỗ chờ",
      "summary": "Sáu ký hiệu là đủ, quy trình trả hàng trước và sau, hiệu suất thời gian.",
      "externalUrl": "https://www.youtube.com/watch?v=6Juh83sxKkQ",
      "contentText": "> Câu hỏi của bài: **mỗi lượt trả hàng chỉ tốn 25 phút làm việc. Vậy 6 ngày kia đi đâu?**\n\nHọc xong bài này, bạn vẽ được quy trình hiện tại và quy trình mới bằng BPMN, tính hiệu suất thời gian và chỉ ra điểm nghẽn *(CLO2, CLO4)*.\n\n## 1. Sáu ký hiệu để bắt đầu\n\n**BPMN** (Business Process Model and Notation) là bộ ký hiệu chuẩn quốc tế để vẽ quy trình. Bản đầy đủ có hơn một trăm ký hiệu, nhưng sáu ký hiệu sau đủ cho hầu hết quy trình văn phòng:\n\n| Ký hiệu | Hình | Nghĩa |\n| :--- | :--- | :--- |\n| Sự kiện bắt đầu, kết thúc | Vòng tròn mảnh, vòng tròn đậm | Điều gì khởi động, điều gì khép lại |\n| Công việc (task) | Chữ nhật bo góc | Một việc do một người hoặc máy làm |\n| Cổng (gateway) | Hình thoi | Rẽ nhánh theo điều kiện |\n| Luồng trình tự | Mũi tên liền | Thứ tự trong cùng một tổ chức |\n| Luồng thông điệp | Mũi tên đứt | Trao đổi giữa hai tổ chức |\n| Bể và làn (pool, lane) | Khung ngang | Tổ chức, và vai trò bên trong |\n\nQuy tắc đặt tên: công việc bắt đầu bằng **động từ** (\"Kiểm tra đơn\"), cổng là một **câu hỏi** (\"Còn trong 30 ngày?\"), và mỗi nhánh ra khỏi cổng phải ghi điều kiện.\n\n## 2. Quy trình mới của Bếp Ấm\n\n```text\nCUSTOMER    (o) Send photo and order code ........................ Get refund (O)\n                     :                                                 ^\nSERVICE        Create return slip -> <Within 30 days?> -no-> Explain -> (O)\n                                          | yes\nWAREHOUSE                          Receive and check goods -> <OK to accept?>\n                                                                   | yes\nACCOUNTING                                              Approve refund -> Pay\n```\n\nĐọc hình: vòng tròn là sự kiện, dấu < > là cổng, dấu chấm là luồng thông điệp giữa khách và công ty. Hình trên giản lược một nhánh: khi kho không chấp nhận thì quay về bộ phận chăm sóc để giải thích. Hãy vẽ bản đầy đủ bằng một công cụ miễn phí như bpmn.io hoặc draw.io.\n\n## 3. Thời gian làm và thời gian chờ\n\n> [!EXAMPLE] Ví dụ 2: Hiệu suất thời gian của quy trình\n> **Hiện tại:** 6 ngày làm việc × 8 giờ × 60 = 2.880 phút, trong đó 25 phút là làm thật: 25 / 2.880 = 0,9%.\n>\n> **Chờ ở đâu:** chờ kho trả lời 2 ngày; chờ kế toán gom duyệt mỗi thứ Sáu 3 ngày; chờ nhân viên gõ lại 1 ngày (đã làm tròn).\n>\n> **Quy trình mới:** 14 phút làm trong 1,5 ngày, tức 720 phút: 14 / 720 = 1,9%.\n>\n> **Rút ra:** đổi lịch duyệt từ mỗi tuần sang mỗi ngày cắt được nhiều hơn mọi phần mềm. Thay đổi đó miễn phí.\n\nĐây là bài học lớn nhất của cả chương: **sửa quy trình trước, đưa vào máy sau**. Tự động hóa một quy trình tệ chỉ giúp nó tệ nhanh hơn.\n\n> [!TIP] Vẽ cùng người làm\n> Dán giấy lớn lên tường, mỗi việc một tờ ghi chú, để người làm tự xếp. Một giờ như vậy sẽ lộ ra những ngoại lệ mà bản vẽ của bạn không có.\n\n> [!WARNING] Lỗi hay gặp\n> Chỉ vẽ đường đi suôn sẻ. Phần lớn công sức nằm ở ngoại lệ: khách mất hóa đơn, hàng về thiếu phụ kiện, đơn đã quá hạn hai ngày.\n\n> Nguồn: kiến thức chung về mô hình hóa quy trình; số liệu là giả định.",
      "config": {},
      "estimatedMinutes": 55,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i06_model",
      "moduleId": "mis_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Vẽ dữ liệu: DFD cho dòng chảy, ERD cho cấu trúc",
      "summary": "Sơ đồ ngữ cảnh, quy tắc DFD, từ câu nói tới bảng, khóa ngoại chặn dữ liệu rác bằng ví dụ đã chạy thật.",
      "externalUrl": "https://www.youtube.com/watch?v=z-k37lR4H8U",
      "contentText": "> Câu hỏi của bài: **một phiếu trả có hai món, một món trả nhiều lần trong năm. Cần mấy bảng để không phải ghi lặp?**\n\nHọc xong bài này, bạn vẽ được sơ đồ ngữ cảnh và ERD cho một quy trình nhỏ, chuyển ERD thành bảng có ràng buộc *(CLO1, CLO2, CLO4)*.\n\n## 1. DFD: dữ liệu đi từ đâu tới đâu\n\n**Sơ đồ dòng dữ liệu (DFD)** có bốn phần tử: tác nhân ngoài, tiến trình, kho dữ liệu và dòng dữ liệu. Bắt đầu bằng **sơ đồ ngữ cảnh**: cả hệ thống là một ô duy nhất, xung quanh là những ai gửi vào và nhận ra.\n\n```text\nCUSTOMER -- order code, photo --> [         ] -- refund order --> BANK\nCUSTOMER <-- decision, notice --- [ RETURNS ] <- payment result - BANK\nCARRIER  -- parcel scan --------> [ SYSTEM  ] -- monthly report -> BOSS\n```\n\nTừ đó tách thành ba tiến trình: 1. Tiếp nhận, 2. Kiểm hàng, 3. Hoàn tiền; và hai kho dữ liệu: đơn hàng, phiếu trả. Bốn quy tắc kiểm tra bản vẽ:\n\n1. Mỗi tiến trình phải có ít nhất một dòng vào và một dòng ra.\n2. Dữ liệu không tự đi thẳng từ kho này sang kho kia, cũng không từ người ngoài vào kho; luôn phải qua một tiến trình.\n3. Dòng dữ liệu là danh từ (\"mã đơn\"), tiến trình là động từ (\"kiểm hàng\").\n4. Khi tách nhỏ, các dòng vào ra của bản chi tiết phải khớp với bản tổng.\n\nKhác với BPMN, DFD không cho biết thứ tự hay ai làm. Dùng BPMN để bàn với người làm việc, DFD để bàn về dữ liệu.\n\n## 2. ERD: từ câu nói thành bảng\n\n**Sơ đồ thực thể liên kết (ERD)** mô tả các \"thứ\" cần lưu và quan hệ giữa chúng. Mẹo cũ mà tốt: gạch chân danh từ và động từ trong câu mô tả. \"Một **đơn hàng** có thể có nhiều **phiếu trả**. Một phiếu trả gồm nhiều **mặt hàng**, và một mặt hàng xuất hiện trên nhiều phiếu trả.\"\n\nQuan hệ cuối là **nhiều và nhiều**. Cơ sở dữ liệu quan hệ không lưu trực tiếp được, nên thêm một bảng ở giữa: **dòng trả hàng**. Vậy phần trả hàng cần ba bảng: phiếu trả, mặt hàng, dòng trả.\n\n```sql\nCREATE TABLE product (\n  sku TEXT PRIMARY KEY, name TEXT NOT NULL, unit_cost INTEGER);\nCREATE TABLE goods_return (\n  return_id TEXT PRIMARY KEY, order_id TEXT NOT NULL, return_date DATE);\nCREATE TABLE return_line (\n  return_id TEXT REFERENCES goods_return(return_id),\n  sku       TEXT REFERENCES product(sku),\n  qty       INTEGER CHECK (qty > 0),\n  reason    TEXT CHECK (reason IN ('damaged','wrong item','changed mind')),\n  PRIMARY KEY (return_id, sku));\n```\n\n> [!EXAMPLE] Ví dụ 3: Để cơ sở dữ liệu tự nói \"không\"\n> **Thử 1:** nhập dòng trả với mã K999, không có trong bảng hàng. DuckDB trả lời: Violates foreign key constraint because key \"sku: K999\" does not exist in the referenced table.\n>\n> **Thử 2:** nhập số lượng 0. DuckDB trả lời: CHECK constraint failed on table \"return_line\".\n>\n> **Rút ra:** hai quy tắc viết một lần chặn được lỗi ở mọi màn hình, mọi người dùng, kể cả khi nhập bằng tệp.\n\n## 3. Tránh ghi lặp\n\nNếu nhét tên hàng và giá vốn vào từng dòng trả, đổi tên một mặt hàng phải sửa hàng trăm dòng, và thế nào cũng sót. Quy tắc ngắn gọn của **chuẩn hóa**: mỗi sự việc ghi ở **đúng một nơi**, nơi khác chỉ giữ khóa. Ngoại lệ hợp lý: giá bán lúc mua nên chép vào dòng đơn hàng, vì đó là một sự việc trong quá khứ, không được đổi khi bảng giá đổi.\n\n> [!TIP] Bảng CRUD một phút\n> Kẻ bảng: hàng là các bảng dữ liệu, cột là các tiến trình; mỗi ô ghi tạo (C), đọc (R), sửa (U), xóa (D). Bảng nào không ai tạo, hoặc có tới ba nơi cùng tạo, là chỗ thiết kế có vấn đề.\n\n> [!WARNING] Lỗi hay gặp\n> Dùng tên hoặc số điện thoại làm khóa chính. Người ta đổi số, trùng tên; mã do hệ thống sinh ra thì không đổi.\n\n> Nguồn: kiến thức chung về phân tích dữ liệu; lệnh đã chạy bằng DuckDB 2.0.1.",
      "config": {},
      "estimatedMinutes": 55,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i06_operate",
      "moduleId": "mis_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.4: Vận hành: sao lưu, sự cố và nâng cấp đúng lúc",
      "summary": "RPO và RTO, quy tắc 3-2-1, bài học VNDirect, kế hoạch sự cố một trang và lịch cập nhật hệ thống.",
      "externalUrl": "https://www.youtube.com/watch?v=WJzsX32qMJY",
      "contentText": "> Câu hỏi của bài: **máy chủ chết lúc 16 giờ, bản sao lưu gần nhất là đêm qua. Bếp Ấm phải gõ lại bao nhiêu hóa đơn?**\n\nHọc xong bài này, bạn đặt được RPO, RTO và kế hoạch sao lưu, viết kế hoạch sự cố có mốc pháp lý, lập lịch nâng cấp *(CLO4, CLO5)*.\n\n## 1. Hai câu hỏi trước khi mua ổ cứng\n\n- **RPO** (mục tiêu điểm khôi phục): chấp nhận mất tối đa bao nhiêu dữ liệu, tính bằng thời gian?\n- **RTO** (mục tiêu thời gian khôi phục): phải chạy lại trong bao lâu?\n\n> [!EXAMPLE] Ví dụ 4: Sao lưu mỗi đêm có đủ không?\n> **Dữ liệu:** 20.000 giao dịch một tháng, 30 ngày, mở cửa từ 9 giờ đến 21 giờ. Mỗi giờ có 20.000 / 360 = 55,6 giao dịch.\n>\n> **Hỏng lúc 16 giờ, sao lưu đêm:** mất 7 giờ, khoảng 389 giao dịch; gõ lại 2 phút mỗi cái là 13 giờ công, với điều kiện còn giấy.\n>\n> **Sao lưu mỗi giờ:** mất tối đa khoảng 56 giao dịch, gõ lại dưới 2 giờ công.\n>\n> **Rút ra:** RPO 1 giờ là hợp lý cho bán hàng. Bảng lương mỗi tháng tính một lần thì sao lưu hằng ngày đã đủ.\n\n## 2. Quy tắc 3-2-1\n\nGiữ **3** bản dữ liệu, trên **2** loại nơi lưu khác nhau, trong đó **1** bản tách rời hẳn khỏi mạng công ty. Bản thứ ba quan trọng nhất khi gặp mã độc tống tiền, vì kẻ tấn công thường tìm và phá các bản sao lưu còn nối mạng trước. Và một bản sao lưu **chưa từng khôi phục thử** thì chưa phải là bản sao lưu: mỗi quý, Long khôi phục vào một máy trống, bấm giờ và so tổng doanh thu.\n\nGóc nhìn Việt Nam: sáng ngày 24 tháng 3 năm 2024, công ty chứng khoán VNDirect bị tấn công bằng mã độc tống tiền. Hai sở giao dịch ngắt kết nối với công ty và tới ngày 1 tháng 4 năm 2024 mới cho nối lại. Hơn một tuần khách không giao dịch được qua công ty là cái giá của RTO, chưa kể uy tín.\n\n## 3. Kế hoạch sự cố một trang\n\n| Mốc | Việc | Ai |\n| :--- | :--- | :--- |\n| 15 phút đầu | Ngắt mạng máy bị nhiễm, không tắt nguồn, chụp màn hình | Người phát hiện |\n| 1 giờ | Gọi danh sách khẩn, chuyển sang bán bằng giấy | Long |\n| 24 giờ | Xác định dữ liệu nào bị ảnh hưởng, khôi phục từ bản tách rời | Long, đơn vị hỗ trợ |\n| 72 giờ | Thông báo cơ quan chuyên trách nếu dữ liệu cá nhân bị lộ có thể gây hại | Chị Thảo |\n| 2 tuần | Họp rút kinh nghiệm, không đổ lỗi, sửa quy trình | Cả nhóm |\n\n## 4. Nâng cấp: đừng đợi tới khi hỏng\n\nBảo trì có bốn loại: **sửa lỗi**, **thích ứng** (luật, hệ điều hành, đối tác đổi), **cải tiến** (người dùng xin thêm) và **phòng ngừa**. Loại thứ hai không xin phép ai: năm 2026 luật an ninh mạng và luật dữ liệu cá nhân mới đều đã có hiệu lực, hệ thống phải theo. Chị Thảo dùng một lịch đơn giản: mỗi tháng cập nhật bản vá, mỗi quý rà quyền và thử khôi phục, mỗi nửa năm đọc lại luật và lịch ngừng hỗ trợ của nhà cung cấp, mỗi năm hỏi \"phần nào nên thay, phần nào nên bỏ\".\n\n> [!TIP] In kế hoạch ra giấy\n> Khi máy chủ bị khóa thì tệp kế hoạch nằm trên máy chủ cũng bị khóa. Số điện thoại khẩn cũng vậy.\n\n> [!WARNING] Lỗi hay gặp\n> Trả tiền chuộc rồi tin rằng mọi thứ sẽ trở lại. Không có gì bảo đảm chìa khóa chạy được hay dữ liệu không bị bán. Hãy báo cơ quan chức năng và khôi phục từ bản tách rời.\n\n> Nguồn: [Nhà đầu tư, 2024: HoSE và HNX cho VNDirect kết nối lại](https://nhadautu.vn/hose-va-hnx-cho-phep-vndirect-ket-noi-tro-lai-d84792.html); [VietTimes, 2024: sự cố VNDirect do mã độc tống tiền](https://viettimes.vn/ong-nguyen-tu-quang-su-co-vndirect-do-ma-doc-tong-tien-post173942.html); quy tắc 3-2-1 là kiến thức chung.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i06_project",
      "moduleId": "mis_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.5: Dự án cuối khóa: một hệ thống thật, bảy chặng",
      "summary": "Lịch bốn tuần, luận chứng chi phí và lợi ích có hai kịch bản, bảng tự kiểm mười điểm và kế hoạch tự học.",
      "externalUrl": "https://www.youtube.com/watch?v=68XrhY_1r1g",
      "contentText": "> Câu hỏi của bài: **nếu chỉ có một trang giấy để thuyết phục chị Thảo chi tiền, bạn viết gì trên đó?**\n\nHọc xong bài này, bạn hoàn thành được một phân tích hệ thống trọn vẹn và bảo vệ đề nghị bằng chi phí, lợi ích, rủi ro *(CLO1, CLO2, CLO3, CLO4, CLO5)*.\n\n## 1. Bảy chặng trong bốn tuần\n\n| Chặng | Tuần | Kết quả phải có | Bài |\n| :--- | :---: | :--- | :---: |\n| 1. Chọn doanh nghiệp và một quy trình | 7 | Một câu hỏi, lời đồng ý bằng tin nhắn | 6.1 |\n| 2. Khảo sát | 7 | Hai cuộc phỏng vấn, một buổi quan sát | 6.1 |\n| 3. Vẽ hiện trạng | 8 | Sơ đồ thành phần, BPMN, thời gian chờ | 1.3, 6.2 |\n| 4. Vẽ dữ liệu | 8 | DFD, ERD, bảng phân quyền | 4.5, 6.3 |\n| 5. So hai phương án | 9 | Tổng chi phí ba năm, điểm có trọng số | 3.4 |\n| 6. Rủi ro và lộ trình | 9 | Sao lưu, luật, đào tạo, mốc dừng | 6.4 |\n| 7. Viết và kiểm chéo | 10 | Tiểu luận, bảng tự kiểm | 6.5 |\n\n## 2. Một trang luận chứng\n\n> [!EXAMPLE] Ví dụ 5: Dự án trả hàng của Bếp Ấm\n> **Chi phí:** 18 triệu đồng một lần (cài đặt, đào tạo) và 1,2 triệu đồng mỗi tháng.\n>\n> **Lợi ích chắc chắn:** tiết kiệm công 2,3 triệu đồng mỗi tháng. Lợi ròng 1,1 triệu đồng, hoàn vốn sau 18 / 1,1 = 16,4 tháng.\n>\n> **Lợi ích ước đoán:** giữ thêm 10 khách mỗi tháng nhờ hoàn tiền nhanh, mỗi khách mang lại 190 nghìn đồng lãi gộp, là 1,9 triệu đồng. Lợi ròng lên 3 triệu đồng, hoàn vốn sau 6 tháng.\n>\n> **Rút ra:** trình cả hai con số và nói rõ con số thứ hai là ước đoán. Đề nghị làm hai bước: đổi lịch duyệt sang mỗi ngày trước, vì miễn phí; đo một tháng rồi mới mua phần mềm.\n\n## 3. Mười điểm tự kiểm\n\n1. Câu hỏi có người ra quyết định và ngày cần trả lời.\n2. Có đủ năm thành phần: con người, quy trình, dữ liệu, phần mềm, phần cứng và mạng.\n3. BPMN có ít nhất một ngoại lệ.\n4. Có thời gian làm và thời gian chờ do nhóm đo.\n5. ERD không có quan hệ nhiều và nhiều chưa tách.\n6. Bảng phân quyền không cho một người khép kín quy trình có tiền.\n7. Hai phương án, trong đó một phương án là \"chỉ đổi quy trình\".\n8. Chi phí tính cho ba năm, có kịch bản xấu.\n9. Có RPO, RTO và mốc 72 giờ nếu có dữ liệu cá nhân.\n10. Tên người, tên khách trong ảnh chụp đã được che.\n\n**Kiểm chéo:** đổi bài với một nhóm khác, mỗi bên 30 phút. Nhóm kiểm làm lại một phép tính và đi thử một ngoại lệ trên BPMN. Chỗ họ không theo được là chỗ người đọc cũng sẽ lạc.\n\n## 4. Học tiếp khi công nghệ đổi\n\nPhần mềm bạn học hôm nay có thể đổi tên trong ba năm nữa; cách hỏi, cách vẽ và cách tính thì không. Mỗi quý hãy làm ba việc: đọc một báo cáo có nguồn về hệ thống doanh nghiệp, tự thử một công cụ miễn phí trong một giờ, và viết năm dòng \"điều này đổi được việc gì ở nơi mình làm\". Trước khi tin một lời quảng cáo về AI, hỏi ba câu của khóa này: dữ liệu gốc nằm ở đâu, ai chịu trách nhiệm khi nó sai, và nó tiết kiệm bao nhiêu giờ đã đo được.\n\n> [!TIP] Chọn doanh nghiệp nhỏ và gần\n> Một tiệm sửa xe hay quán ăn bạn ghé được ba lần tốt hơn một tập đoàn chỉ đọc được trên mạng.\n\n> [!WARNING] Lỗi hay gặp\n> Viết đề nghị trước rồi mới đi khảo sát để chứng minh. Hãy để ít nhất một phát hiện làm bạn đổi ý, và kể lại điều đó trong bài.\n\n> Nguồn: tổng hợp từ các chương trước; số liệu dự án là giả định.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Viết lại yêu cầu \"màn hình phải dễ dùng\" thành một yêu cầu có tiêu chí nghiệm thu.\n2. Một quy trình có 40 phút làm việc và kéo dài 4 ngày, mỗi ngày 8 giờ. Tính hiệu suất thời gian.\n3. Cửa hàng có 30 giao dịch mỗi giờ và chấp nhận gõ lại tối đa 60 giao dịch. RPO tối đa là bao lâu?\n\n> [!NOTE] Đáp án\n> Câu 1: ví dụ \"nhân viên mới tạo xong một phiếu trả trong 3 phút, không cần hỏi ai\", thử với 5 người. Câu 2: 40 / 1.920 = 2,1%. Câu 3: 60 / 30 = 2 giờ.",
      "config": {},
      "estimatedMinutes": 60,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i06_fc",
      "moduleId": "mis_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Phân tích, vận hành và dự án (10 thẻ)",
      "summary": "Yêu cầu, BPMN, DFD, ERD, sao lưu, luận chứng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mis_fc06_1",
            "front": "Tiêu chí nghiệm thu",
            "back": "Phép thử mà hai người lạ làm sẽ ra cùng kết luận"
          },
          {
            "id": "mis_fc06_2",
            "front": "Yêu cầu phi chức năng",
            "back": "Hệ thống phải làm tốt tới mức nào"
          },
          {
            "id": "mis_fc06_3",
            "front": "MoSCoW",
            "back": "Phải có, nên có, có thì tốt, lần này chưa làm"
          },
          {
            "id": "mis_fc06_4",
            "front": "Cổng trong BPMN",
            "back": "Hình thoi, rẽ nhánh theo điều kiện"
          },
          {
            "id": "mis_fc06_5",
            "front": "Hiệu suất thời gian",
            "back": "Thời gian làm thật / tổng thời gian kéo dài"
          },
          {
            "id": "mis_fc06_6",
            "front": "Sơ đồ ngữ cảnh",
            "back": "DFD mức cao nhất, cả hệ thống là một ô"
          },
          {
            "id": "mis_fc06_7",
            "front": "Khóa ngoại",
            "back": "Cột trỏ tới khóa chính của bảng khác"
          },
          {
            "id": "mis_fc06_8",
            "front": "RPO",
            "back": "Lượng dữ liệu tối đa chấp nhận mất, tính bằng thời gian"
          },
          {
            "id": "mis_fc06_9",
            "front": "RTO",
            "back": "Thời gian tối đa để chạy lại"
          },
          {
            "id": "mis_fc06_10",
            "front": "Quy tắc 3-2-1",
            "back": "Ba bản, hai loại nơi lưu, một bản tách rời"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i06_quiz",
      "moduleId": "mis_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Phân tích, vận hành và dự án (8 câu • 15 phút)",
      "summary": "Kiểm tra yêu cầu, BPMN, DFD, ERD, sao lưu và luận chứng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "mis_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong BPMN, hình thoi biểu thị điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Chỗ rẽ nhánh theo điều kiện"
              },
              {
                "id": "b",
                "text": "Một công việc"
              },
              {
                "id": "c",
                "text": "Một tổ chức"
              },
              {
                "id": "d",
                "text": "Điểm kết thúc"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hình thoi là cổng; công việc là hình chữ nhật bo góc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mis_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Khóa ngoại dùng để làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Mã hóa mật khẩu"
              },
              {
                "id": "b",
                "text": "Tăng dung lượng ổ cứng"
              },
              {
                "id": "c",
                "text": "Sắp xếp theo bảng chữ cái"
              },
              {
                "id": "d",
                "text": "Nối một dòng với dòng có thật ở bảng khác"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Nếu mã không tồn tại ở bảng kia, cơ sở dữ liệu từ chối ghi.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mis_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Yêu cầu nào kiểm tra được?",
            "options": [
              {
                "id": "a",
                "text": "Phần mềm phải hiện đại"
              },
              {
                "id": "b",
                "text": "Tạo một phiếu trả trong không quá 3 phút"
              },
              {
                "id": "c",
                "text": "Giao diện phải đẹp"
              },
              {
                "id": "d",
                "text": "Hệ thống phải thật nhanh"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chỉ yêu cầu có con số và cách đo mới cho mọi người cùng kết luận.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mis_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Sinh viên có thể học nhiều môn, mỗi môn có nhiều sinh viên. Trong cơ sở dữ liệu quan hệ cần làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Ghi mọi môn vào một ô"
              },
              {
                "id": "b",
                "text": "Gộp hai bảng thành một"
              },
              {
                "id": "c",
                "text": "Thêm bảng đăng ký ở giữa"
              },
              {
                "id": "d",
                "text": "Tạo mỗi môn một bảng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Quan hệ nhiều và nhiều được tách bằng một bảng giữa chứa hai khóa ngoại.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mis_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Bản sao lưu nào giúp nhiều nhất khi mã độc đã lan khắp mạng công ty?",
            "options": [
              {
                "id": "a",
                "text": "Bản trên máy dự phòng đồng bộ liên tục"
              },
              {
                "id": "b",
                "text": "Bản trong thư mục dùng chung"
              },
              {
                "id": "c",
                "text": "Bản trên cùng ổ đĩa"
              },
              {
                "id": "d",
                "text": "Bản tách rời khỏi mạng, đã khôi phục thử"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Các bản còn nối mạng có thể bị mã hóa cùng lúc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mis_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Quy trình có 30 phút làm việc, kéo dài 5 ngày, mỗi ngày 8 giờ. Hiệu suất thời gian là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "1,25%"
              },
              {
                "id": "b",
                "text": "12,5%"
              },
              {
                "id": "c",
                "text": "6%"
              },
              {
                "id": "d",
                "text": "0,4%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "5 × 8 × 60 = 2.400; 30 / 2.400 = 1,25%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mis_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Cửa hàng có 40 giao dịch mỗi giờ, sao lưu mỗi 3 giờ. Trường hợp xấu nhất phải gõ lại bao nhiêu giao dịch?",
            "options": [
              {
                "id": "a",
                "text": "40"
              },
              {
                "id": "b",
                "text": "120"
              },
              {
                "id": "c",
                "text": "60"
              },
              {
                "id": "d",
                "text": "80"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hỏng ngay trước lần sao lưu kế tiếp thì mất trọn 3 giờ: 40 × 3 = 120.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mis_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Nâng cấp tốn 24 triệu đồng một lần và 1 triệu đồng mỗi tháng, tiết kiệm 4 triệu đồng mỗi tháng. Hoàn vốn sau bao lâu?",
            "options": [
              {
                "id": "a",
                "text": "6 tháng"
              },
              {
                "id": "b",
                "text": "24 tháng"
              },
              {
                "id": "c",
                "text": "8 tháng"
              },
              {
                "id": "d",
                "text": "5 tháng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lợi ròng 4 - 1 = 3 triệu đồng mỗi tháng; 24 / 3 = 8.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i06_essay",
      "moduleId": "mis_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 3, nhóm: Tiểu luận phân tích và thiết kế hệ thống",
      "summary": "Tuần 7 đến 10: tiểu luận 3.000 đến 4.000 từ, chọn một trong ba đề tài, dựa trên một doanh nghiệp cụ thể.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để hỏi lại khái niệm, nháp câu lệnh hoặc công thức và kiểm tra chính tả. Khảo sát, sơ đồ, số liệu, lập luận và câu chữ của bài phải là của nhóm. Cuối bài ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nBài nhóm cuối kỳ, làm từ tuần 7 đến tuần 10. Viết tiểu luận **3.000 đến 4.000 từ** *(CLO1, CLO2, CLO3, CLO4, CLO5)*. Chọn **một** trong ba đề tài:\n\n- **Đề 1:** Phân tích hệ thống thông tin của một doanh nghiệp thật ở Việt Nam và đề nghị cải tiến một quy trình.\n- **Đề 2:** Nên chọn ERP trọn bộ hay nối các phần mềm nhỏ? So sánh cho một doanh nghiệp cụ thể, tổng chi phí ba năm.\n- **Đề 3:** Hệ thống thông tin cho logistics của một doanh nghiệp bán hàng: từ kho tới tay khách.\n\n**Bố cục gợi ý:**\n\n1. **Mở đầu (10%):** doanh nghiệp, câu hỏi, ai cần quyết định và trước ngày nào.\n2. **Hiện trạng (30%):** sơ đồ thành phần, BPMN có ngoại lệ, thời gian làm và chờ, bản đồ hệ thống đang dùng.\n3. **Thiết kế (25%):** yêu cầu có tiêu chí nghiệm thu, DFD hoặc ERD, bảng phân quyền có tách nhiệm vụ.\n4. **Lựa chọn (20%):** hai phương án, trong đó một phương án chỉ đổi quy trình; tổng chi phí ba năm, hoàn vốn, kịch bản xấu.\n5. **Triển khai và kết luận (15%):** lộ trình, đào tạo, sao lưu, nghĩa vụ về dữ liệu cá nhân, giới hạn của bài, và 80 từ của mỗi người về điều sẽ tự học tiếp.\n\n**Nguồn:** ít nhất sáu nguồn theo APA 7, gồm một giáo trình trong đề cương và một nguồn về quy định đang áp dụng. Con số lấy từ phỏng vấn phải ghi ngày và vai trò người trả lời, không ghi tên thật.\n\n**Đóng góp cá nhân:** kèm bảng ghi mỗi người làm phần nào, bao nhiêu giờ, cả nhóm cùng ký. Đề cương chấm chung cho nhóm; bảng này giúp giảng viên điều chỉnh khi đóng góp quá chênh lệch.\n\n> [!TIP] Giữ một quy trình, làm cho tới cùng\n> Một quy trình đo được đáng giá hơn năm quy trình kể lướt. Chấm xong bảng tự kiểm mười điểm ở Bài 6.5 rồi mới nộp.\n\n> [!WARNING] Chép lời giới thiệu của nhà cung cấp\n> \"Giải pháp toàn diện, tối ưu\" không phải là phân tích. Mỗi lợi ích phải có một con số, một nguồn hoặc một lần quan sát.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Cấu trúc (CLO1)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đủ năm phần, cân đối, chuyển ý rõ."
          },
          {
            "criterion": "Nội dung các phần (CLO1, CLO2, CLO3)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Hiện trạng do nhóm khảo sát, BPMN có ngoại lệ, DFD hoặc ERD đúng, bảng phân quyền tách nhiệm vụ, yêu cầu có tiêu chí nghiệm thu."
          },
          {
            "criterion": "Lập luận (CLO2, CLO4)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Hai phương án được so bằng tổng chi phí ba năm, có kịch bản xấu, tách số đo được với số ước đoán."
          },
          {
            "criterion": "Kết luận và lộ trình (CLO4, CLO5)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Đề nghị làm được, có đào tạo, sao lưu, nghĩa vụ dữ liệu cá nhân, mốc nâng cấp, mỗi người có kế hoạch tự học."
          },
          {
            "criterion": "Hình thức và trích dẫn (CLO1)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Sạch lỗi, ít nhất sáu nguồn theo APA 7, ghi rõ phần có AI hỗ trợ và bảng đóng góp."
          }
        ]
      },
      "estimatedMinutes": 600,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_mis_075399",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "mis_i06_final_quiz",
      "moduleId": "mis_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Hệ thống thông tin quản lý (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi nộp tiểu luận.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "mis_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Hệ thống thông tin gồm những thành phần nào?",
            "options": [
              {
                "id": "a",
                "text": "Con người, quy trình, dữ liệu, phần mềm, phần cứng và mạng"
              },
              {
                "id": "b",
                "text": "Chỉ phần mềm và máy tính"
              },
              {
                "id": "c",
                "text": "Chỉ dữ liệu và báo cáo"
              },
              {
                "id": "d",
                "text": "Chỉ bộ phận kỹ thuật"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thiếu con người hoặc quy trình thì phần mềm tốt cũng không cho thông tin đúng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mis_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Hệ thống nào quản lý hồ sơ, chấm công và lương nhân viên?",
            "options": [
              {
                "id": "a",
                "text": "CRM"
              },
              {
                "id": "b",
                "text": "SCM"
              },
              {
                "id": "c",
                "text": "TMS"
              },
              {
                "id": "d",
                "text": "HRM"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "HRM lo nhân sự; CRM lo khách hàng; SCM lo chuỗi cung ứng; TMS lo vận tải.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mis_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Hệ thống nào quản lý vị trí hàng, nhận, cất và lấy hàng trong kho?",
            "options": [
              {
                "id": "a",
                "text": "HRM"
              },
              {
                "id": "b",
                "text": "WMS"
              },
              {
                "id": "c",
                "text": "CRM"
              },
              {
                "id": "d",
                "text": "FRM"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "WMS là hệ thống quản lý kho.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mis_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Đâu là đặc điểm chính của ERP?",
            "options": [
              {
                "id": "a",
                "text": "Mỗi phòng ban có một cơ sở dữ liệu riêng"
              },
              {
                "id": "b",
                "text": "Chỉ dùng cho kế toán"
              },
              {
                "id": "c",
                "text": "Các bộ phận dùng chung dữ liệu và quy trình"
              },
              {
                "id": "d",
                "text": "Không cần quy trình chung"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Nhập một lần, các phân hệ liên quan cùng thấy.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mis_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Loại dữ liệu nào cần bảo vệ trước vì một dòng sai ảnh hưởng tới nhiều giao dịch?",
            "options": [
              {
                "id": "a",
                "text": "Ảnh chụp cửa hàng"
              },
              {
                "id": "b",
                "text": "Một hóa đơn cũ"
              },
              {
                "id": "c",
                "text": "Nhật ký thời tiết"
              },
              {
                "id": "d",
                "text": "Dữ liệu gốc"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Dữ liệu gốc được dùng lại ở mọi giao dịch.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mis_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Khách sỉ nợ quá hạn vẫn đặt thêm được hàng. Cần nối hai hệ thống nào?",
            "options": [
              {
                "id": "a",
                "text": "CRM và FRM"
              },
              {
                "id": "b",
                "text": "HRM và TMS"
              },
              {
                "id": "c",
                "text": "WMS và HRM"
              },
              {
                "id": "d",
                "text": "TMS và WMS"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Người bán cần thấy công nợ từ hệ thống tài chính trước khi nhận đơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mis_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Hóa đơn nhà cung cấp cao hơn đơn mua. Chốt nào chặn việc trả thừa?",
            "options": [
              {
                "id": "a",
                "text": "Sao lưu 3-2-1"
              },
              {
                "id": "b",
                "text": "Đối chiếu ba bên"
              },
              {
                "id": "c",
                "text": "Phân mảnh dữ liệu"
              },
              {
                "id": "d",
                "text": "Sơ đồ ngữ cảnh"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đơn mua, phiếu nhận và hóa đơn phải khớp thì mới trả.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mis_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Hãng X có OTIF 75% và chủ yếu nhận tuyến xa; hãng Y 89% và chủ yếu nhận tuyến gần. Nên làm gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Cắt hãng X ngay"
              },
              {
                "id": "b",
                "text": "Lấy trung bình hai con số"
              },
              {
                "id": "c",
                "text": "So hai hãng trên cùng một tuyến"
              },
              {
                "id": "d",
                "text": "Bỏ qua, vì khác nhau là bình thường"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Cơ cấu đơn khác nhau làm con số gộp dễ gây hiểu lầm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mis_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Sau khi khảo sát, 6 ngày chờ hoàn tiền có 3 ngày là do duyệt mỗi tuần một lần. Việc nên làm trước tiên?",
            "options": [
              {
                "id": "a",
                "text": "Đổi sang duyệt hằng ngày"
              },
              {
                "id": "b",
                "text": "Mua máy chủ mạnh hơn"
              },
              {
                "id": "c",
                "text": "Viết chatbot"
              },
              {
                "id": "d",
                "text": "Tuyển thêm người gõ máy"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sửa quy trình trước; ở đây cách sửa còn miễn phí.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mis_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Nhà cung cấp báo sẽ ngừng hỗ trợ phiên bản đang dùng sau 14 tháng. Phản ứng tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Đợi tới khi hỏng rồi tính"
              },
              {
                "id": "b",
                "text": "Chuyển ngay trong tuần này, không thử"
              },
              {
                "id": "c",
                "text": "Tắt mọi cập nhật"
              },
              {
                "id": "d",
                "text": "Lập kế hoạch: kiểm kê, so phương án, thử, chuyển trước hạn"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Còn đủ thời gian để làm có thứ tự; để sát hạn thì mất quyền chọn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mis_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Trong bảng phân quyền, ai không nên có quyền duyệt hoàn tiền?",
            "options": [
              {
                "id": "a",
                "text": "Kế toán trưởng"
              },
              {
                "id": "b",
                "text": "Người đã tạo phiếu trả đó"
              },
              {
                "id": "c",
                "text": "Người không liên quan tới phiếu, được phân công"
              },
              {
                "id": "d",
                "text": "Giám đốc"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tách nhiệm vụ: người tạo không tự duyệt.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mis_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Quảng cáo hứa \"AI tự động hóa toàn bộ kho\". Câu hỏi nào nên hỏi đầu tiên?",
            "options": [
              {
                "id": "a",
                "text": "Màu giao diện có đổi được không?"
              },
              {
                "id": "b",
                "text": "Đối thủ đã mua chưa?"
              },
              {
                "id": "c",
                "text": "Dữ liệu của ta đã đủ đúng để dùng chưa, và nó tiết kiệm bao nhiêu giờ đo được?"
              },
              {
                "id": "d",
                "text": "Có giảm giá cuối năm không?"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Dữ liệu sai thì AI cũng sai; lợi ích phải đo được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mis_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Nối điểm với điểm: 6 hệ thống, mỗi cặp một đường nối. Cần bao nhiêu đường?",
            "options": [
              {
                "id": "a",
                "text": "6"
              },
              {
                "id": "b",
                "text": "15"
              },
              {
                "id": "c",
                "text": "12"
              },
              {
                "id": "d",
                "text": "36"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Số cặp: 6 × 5 / 2 = 15.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mis_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Dự án tốn 300 triệu đồng một lần, 10 triệu đồng mỗi tháng, mang lại lợi ích 35 triệu đồng mỗi tháng. Hoàn vốn sau bao lâu?",
            "options": [
              {
                "id": "a",
                "text": "12 tháng"
              },
              {
                "id": "b",
                "text": "8,6 tháng"
              },
              {
                "id": "c",
                "text": "30 tháng"
              },
              {
                "id": "d",
                "text": "6,7 tháng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lợi ròng 35 - 10 = 25 triệu đồng; 300 / 25 = 12.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mis_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Một quy trình có 24 phút làm việc trong 2 ngày, mỗi ngày 8 giờ. Hiệu suất thời gian là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "12%"
              },
              {
                "id": "b",
                "text": "25%"
              },
              {
                "id": "c",
                "text": "0,5%"
              },
              {
                "id": "d",
                "text": "2,5%"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "24 / (2 × 480) = 2,5%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mis_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Điểm đặt hàng lại: bán 12 cái mỗi ngày, chờ hàng 10 ngày, tồn an toàn 40 cái. Đặt khi tồn còn bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "120"
              },
              {
                "id": "b",
                "text": "80"
              },
              {
                "id": "c",
                "text": "160"
              },
              {
                "id": "d",
                "text": "400"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "12 × 10 + 40 = 160.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mis_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Xe nhà: cố định 18 triệu đồng mỗi tháng, biến đổi 12 nghìn đồng mỗi đơn. Thuê ngoài 27 nghìn đồng mỗi đơn. Với 1.000 đơn mỗi tháng nên chọn gì?",
            "options": [
              {
                "id": "a",
                "text": "Thuê ngoài, rẻ hơn 3 triệu đồng"
              },
              {
                "id": "b",
                "text": "Xe nhà, rẻ hơn 3 triệu đồng"
              },
              {
                "id": "c",
                "text": "Xe nhà, rẻ hơn 15 triệu đồng"
              },
              {
                "id": "d",
                "text": "Hai cách bằng nhau"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Xe nhà: 18 + 12 = 30 triệu đồng; thuê ngoài: 27 triệu đồng. Điểm hòa vốn là 1.200 đơn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mis_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "800 đơn: 64 trễ, 40 thiếu hàng, 24 vừa trễ vừa thiếu (đã tính trong cả hai). OTIF là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "87%"
              },
              {
                "id": "b",
                "text": "90%"
              },
              {
                "id": "c",
                "text": "92%"
              },
              {
                "id": "d",
                "text": "95%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Không đạt: 64 + 40 - 24 = 80 đơn; 720 / 800 = 90%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mis_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Cam kết sẵn sàng 99,9% cho tháng 30 ngày cho phép ngừng tối đa bao lâu?",
            "options": [
              {
                "id": "a",
                "text": "Khoảng 7 giờ"
              },
              {
                "id": "b",
                "text": "Khoảng 4 phút"
              },
              {
                "id": "c",
                "text": "Một ngày"
              },
              {
                "id": "d",
                "text": "Khoảng 43 phút"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "30 × 24 × 60 = 43.200 phút; 0,1% là 43,2 phút.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "mis_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Rủi ro có khả năng 6% một năm, thiệt hại 1.000 triệu đồng. Biện pháp giảm khả năng còn 1%, giá 30 triệu đồng một năm. Lợi ích ròng là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "50 triệu đồng"
              },
              {
                "id": "b",
                "text": "30 triệu đồng"
              },
              {
                "id": "c",
                "text": "20 triệu đồng"
              },
              {
                "id": "d",
                "text": "-20 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "60 - 10 - 30 = 20 triệu đồng.",
            "difficulty": "Vận dụng",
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
      "id": "mis_ann_welcome",
      "classId": "public_lms_mis_075399",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Hệ thống thông tin quản lý (075399)!",
      "content": "Khóa học có 6 chương trong 10 tuần, bám theo đề cương 075399 và viết phần thực hành thành năm bài riêng. Hãy đọc bài hướng dẫn học, mở trang dữ liệu, rồi vào Chương 1 để gặp công ty Bếp Ấm. Mọi công cụ dùng trong khóa đều có bản miễn phí. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-27T12:00:00Z"
    }
  ]
}
MIS_SEED_JSON;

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
