<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Kinh doanh thông minh (079784)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/businessIntelligenceLmsSeed.ts (7 modules, 53 published items).
 */

function ensureBusinessIntelligenceFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_busintel_079784';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['bin_i06_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'BIN_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_busintel_079784",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "079784",
    "title": "Kinh doanh thông minh (079784) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 079784 (3 tín chỉ, 10 tuần). Gồm 34 bài giảng ngắn, 34 video, 55 flashcard, 68 câu trắc nghiệm, 3 bài tập và một bộ dữ liệu bán hàng 19.465 dòng để thực hành. Bạn theo Lá Thông, một chuỗi nhà sách hư cấu: làm sạch dữ liệu, dựng kho và mô hình sao, tìm nguyên nhân bằng OLAP, khai phá dữ liệu, chạy Spark, làm báo cáo Power BI và biến con số thành quyết định. Mỗi bài mở bằng một câu hỏi đời thường, có phép tính làm lại được và nguồn kèm ngày.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "BINT01",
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
        "CLO1 (K2): Phân tích các khái niệm cơ bản về Business Intelligence, quy trình xử lý dữ liệu ETL, các phương pháp trực quan hóa dữ liệu và xây dựng báo cáo để đưa ra các chiến lược phát triển phù hợp với xu hướng công nghệ trong kinh doanh số.",
        "CLO2 (K3): Đánh giá tác động của việc áp dụng công cụ BI như Power BI trong việc xử lý và phân tích dữ liệu lớn nhằm tối ưu hóa hoạt động và hiệu suất kinh doanh trong các tổ chức hiện đại.",
        "CLO3 (S1): Giao tiếp hiệu quả trong quá trình làm việc nhóm và trình bày kết quả phân tích dữ liệu thông qua các báo cáo trực quan và biểu đồ số bằng Power BI trong bối cảnh kinh doanh số.",
        "CLO4 (A2): Thích ứng linh hoạt với sự thay đổi công nghệ, thể hiện động lực học tập suốt đời và trách nhiệm đạo đức khi sử dụng dữ liệu, đồng thời phát huy tinh thần đổi mới sáng tạo trong việc ra quyết định dựa trên dữ liệu."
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
          "topic": "Chương 1: Kinh doanh thông minh và dữ liệu lớn",
          "activity": "Trên lớp. Bài 1.1 đến 1.5. Quiz, lập nhóm và tải bộ dữ liệu."
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Kho dữ liệu và OLAP",
          "activity": "Trên lớp. Bài 2.1 đến 2.6. Quiz, thảo luận và nộp Bài tập 1 (20%)."
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Khai phá dữ liệu",
          "activity": "Trên lớp. Bài 3.1 đến 3.3. Tiền xử lý tệp khách hàng."
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 3: Khai phá dữ liệu",
          "activity": "Trên lớp. Bài 3.4 đến 3.6. Chạy ba mô hình cơ bản và làm quiz."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 4: Spark và các mô hình dự đoán",
          "activity": "Trên lớp. Bài 4.1 đến 4.3. Cài hoặc mở PySpark, chạy cây và SVM."
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 4: Spark và các mô hình dự đoán",
          "activity": "Trên lớp. Bài 4.4 đến 4.6. Tính lãi theo ngưỡng và làm quiz."
        },
        {
          "week": "Tuần 7 (15g)",
          "topic": "Chương 5: Power BI: từ dữ liệu đến báo cáo",
          "activity": "Trên lớp. Bài 5.1 đến 5.3. Dựng mô hình và sáu measure cho Bài tập 2."
        },
        {
          "week": "Tuần 8 (15g)",
          "topic": "Chương 5: Power BI: từ dữ liệu đến báo cáo",
          "activity": "Trên lớp. Bài 5.4 đến 5.6. Quiz và thuyết trình Bài tập 2 (30%)."
        },
        {
          "week": "Tuần 9 (15g)",
          "topic": "Chương 6: Dashboard, quản trị dữ liệu và dự án",
          "activity": "Trên lớp. Bài 6.1 đến 6.3. Viết câu hỏi quyết định cho tiểu luận."
        },
        {
          "week": "Tuần 10 (15g)",
          "topic": "Chương 6: Dashboard, quản trị dữ liệu và dự án",
          "activity": "Trên lớp. Bài 6.4 đến 6.5. Nộp tiểu luận (50%) và làm đề tổng hợp."
        }
      ],
      "capstoneScenario": {
        "title": "Từ một tệp bán hàng đến một quyết định bảo vệ được bằng số",
        "description": "Cả khóa, nhóm bạn làm việc với dữ liệu của nhà sách Lá Thông như một nhóm phân tích thật: đặt câu hỏi và tìm nguyên nhân bằng OLAP, dựng báo cáo Power BI bấm được, rồi viết tiểu luận kèm dự án BI đề nghị một việc nên làm.",
        "deliverables": [
          "Hồ sơ thảo luận \"Con số nói gì, ai cần nghe?\" (Tuần 2)",
          "Báo cáo Power BI ba trang và thuyết trình (Tuần 8)",
          "Tiểu luận nhóm 3.000 đến 4.000 từ kèm dự án BI (Tuần 10)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Dữ liệu bán hàng Lá Thông (CSV)",
          "url": "https://staging-store.vneconomics.com/assets/bint01/sales.csv",
          "category": "Dữ liệu thực hành"
        },
        {
          "name": "Hướng dẫn Power BI từ đầu đến cuối, Microsoft Learn (tiếng Anh)",
          "url": "https://learn.microsoft.com/en-us/power-bi/create-reports/tutorial-end-to-end-power-bi",
          "category": "Học liệu mở"
        },
        {
          "name": "Mô hình sao cho Power BI, Microsoft Learn (tiếng Anh)",
          "url": "https://learn.microsoft.com/power-bi/guidance/star-schema",
          "category": "Học liệu mở"
        },
        {
          "name": "Hàm thời gian trong DAX, Microsoft Learn (tiếng Anh)",
          "url": "https://learn.microsoft.com/en-us/dax/time-intelligence-functions-dax",
          "category": "Học liệu mở"
        },
        {
          "name": "Tài liệu học máy của Spark (tiếng Anh)",
          "url": "https://spark.apache.org/docs/latest/ml-classification-regression.html",
          "category": "Học liệu mở"
        },
        {
          "name": "Xu hướng BI 2026, BARC (tiếng Anh)",
          "url": "https://pages.denodo.com/rs/731-CUA-342/images/251203-BI-Analytics-Trend-Monitor-26.pdf",
          "category": "Số liệu ngành"
        },
        {
          "name": "Mức phạt vi phạm dữ liệu cá nhân 2026, EY Việt Nam",
          "url": "https://www.ey.com/content/dam/ey-unified-site/ey-com/vi-vn/technical/tax/documents/ey-vn-decree-330-providing-sanctions-for-personal-data-protection.pdf",
          "category": "Luật và chính sách"
        }
      ]
    },
    "createdAt": "2026-12-27T12:00:00Z",
    "updatedAt": "2026-12-27T12:00:00Z"
  },
  "modules": [
    {
      "id": "bin_m00",
      "classId": "public_lms_busintel_079784",
      "title": "Tổng quan & Định hướng học tập (079784)",
      "description": "Lộ trình 10 tuần (150 giờ), giáo trình, bộ dữ liệu Lá Thông và cách đánh giá.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "bin_m01",
      "classId": "public_lms_busintel_079784",
      "title": "Chương 1: Kinh doanh thông minh và dữ liệu lớn",
      "description": "Tuần 1 • CLO1 đến CLO4 • BI là gì, dữ liệu lớn, kho dữ liệu, hệ hỗ trợ quyết định và AI trong BI",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "bin_m02",
      "classId": "public_lms_busintel_079784",
      "title": "Chương 2: Kho dữ liệu và OLAP",
      "description": "Tuần 2 • CLO1 đến CLO4 • Kiến trúc kho, mô hình sao, ETL, OLTP và OLAP, trực quan đa chiều và Bài tập 1",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "bin_m03",
      "classId": "public_lms_busintel_079784",
      "title": "Chương 3: Khai phá dữ liệu",
      "description": "Tuần 3 và 4 • CLO1 đến CLO4 • CRISP-DM, các loại giải thuật, tiền xử lý, đánh giá, phương pháp cổ điển và học sâu",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "bin_m04",
      "classId": "public_lms_busintel_079784",
      "title": "Chương 4: Spark và các mô hình dự đoán",
      "description": "Tuần 5 và 6 • CLO1 đến CLO4 • Spark, cây quyết định, SVM, CNN, hồi quy và chọn mô hình theo tiền lãi",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "bin_m05",
      "classId": "public_lms_busintel_079784",
      "title": "Chương 5: Power BI: từ dữ liệu đến báo cáo",
      "description": "Tuần 7 và 8 • CLO1 đến CLO4 • Power Query, mô hình, DAX, tính theo thời gian, biểu đồ, tương tác và Bài tập 2",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "bin_m06",
      "classId": "public_lms_busintel_079784",
      "title": "Chương 6: Dashboard, quản trị dữ liệu và dự án",
      "description": "Tuần 9 và 10 • CLO1 đến CLO4 • KPI, phân quyền, chất lượng dữ liệu, luật, kể chuyện, tiểu luận và đề tổng hợp",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i00_guide",
      "moduleId": "bin_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 10 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 079784, cách học mỗi bài và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn **biến một tệp bán hàng lộn xộn thành một quyết định có con số**: làm sạch dữ liệu, dựng mô hình sao, tìm nguyên nhân bằng OLAP, chạy một mô hình dự báo đơn giản, làm báo cáo Power BI bấm được, và trình bày trong hai phút cho người có quyền quyết định.\n\nKhóa học bám theo đề cương **Kinh doanh thông minh (079784)** của ngành Kinh tế số, 3 tín chỉ, **150 giờ**: 30 giờ lý thuyết, 30 giờ thực hành và 90 giờ tự học, chia thành 10 tuần. Đề cương không yêu cầu môn học trước. Bạn chỉ cần biết dùng bảng tính; mã Python, SQL và Spark đều có sẵn để đọc và chạy lại.\n\n**Tài liệu theo đề cương:**\n\n- Gendron (2013), *Business Intelligence Applied*, Wiley.\n- Đặng Quang Vắng và Phạm Quang Huy (2024), *Kinh doanh thông minh với Pro Power BI Desktop*, NXB Thanh niên.\n- Reza Rad (2018), *Pro Power BI Architecture*, Apress, và Larson (2020), *Data Analysis with Microsoft Power BI*, McGraw-Hill. Phần ý tưởng còn dùng tốt; màn hình và giấy phép đã đổi.\n\nBài giảng, ví dụ và câu hỏi ở đây do ban biên tập **tự soạn** từ nguồn công khai, có ghi nguồn ở từng bài, không chép từ sách. Khi có khác biệt, hãy theo giáo trình và giảng viên của bạn.\n\n**Phần được thêm so với đề cương:** mục tiêu của đề cương nói nhiều về Power BI nhưng các chương chưa có nội dung này, nên khóa học thêm Chương 5 (Power Query, mô hình, DAX, biểu đồ, tương tác) và Chương 6 (KPI, phân quyền, chi phí, chất lượng dữ liệu, luật, kể chuyện). Chương 4 được viết lại quanh Spark thật sự, và cả khóa dùng chung một bộ dữ liệu. Tính năng, giá và luật được kiểm tra đến ngày 27 tháng 12 năm 2026 và còn thay đổi, nên hãy tra lại trước khi dùng.\n\n## 2. Học mỗi bài thế nào?\n\n1. **Trả lời câu hỏi đầu bài** trong một phút, trước khi xem gì khác.\n2. **Xem video**, ghi một điều mới và một điều muốn kiểm tra. Video do các kênh bên ngoài thực hiện, phần lớn bằng tiếng Anh, và giao diện có thể cũ hơn bài học.\n3. **Đọc bài và làm lại** ví dụ trên dữ liệu Lá Thông. Con số của bạn phải khớp; nếu không khớp, tìm ra vì sao là phần học được nhiều nhất.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n\n**Lịch 10 tuần, mỗi tuần 15 giờ:** Chương 1 và 2 mỗi chương một tuần; Chương 3 đến 6 mỗi chương hai tuần. Thảo luận ở tuần 2, thuyết trình ở tuần 8, tiểu luận ở tuần 10. Nếu Chương 4 khó, hãy đọc phần ví dụ và kết luận trước, chạy mã sau.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Thảo luận | 20% | Bài tập 1 |\n| Thuyết trình nhóm | 30% | Bài tập 2 |\n| Tiểu luận cuối kỳ (nhóm) | 50% | Bài tập 3 |\n\nĐiểm tổng kết **trên hệ thống** gồm ba phần: bài tập 60%, quiz 20% và mức hoàn thành bài học 20%. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Đề cương yêu cầu dự **ít nhất 80%** số buổi và đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn nguyên tắc khi thực hành\n\n- **Không cần trả tiền.** Power BI Desktop miễn phí; mã chạy được trên máy cá nhân hoặc sổ tay trực tuyến miễn phí.\n- **Không dùng dữ liệu thật của khách** nếu chưa được phép. Bộ Lá Thông là dữ liệu mô phỏng, dùng thoải mái.\n- **Đối chiếu trước, kết luận sau.** Mỗi báo cáo mới phải khớp ít nhất ba con số trong sổ số chuẩn.\n- **Nói rõ điều chưa biết.** Dữ liệu cho thấy chuyện gì xảy ra; nguyên nhân thường nằm ngoài tệp.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i00_tools",
      "moduleId": "bin_m00",
      "itemType": "ARTICLE",
      "title": "Bộ dữ liệu Lá Thông và sổ số chuẩn",
      "summary": "Sáu tệp tải về được, từ điển dữ liệu, các con số để đối chiếu và bảng công thức.",
      "externalUrl": "",
      "contentText": "**Lá Thông** là chuỗi nhà sách hư cấu dùng cho cả khóa. Mọi con số do máy tính mô phỏng ra để luyện tập, không phải của doanh nghiệp nào. Tiền tính bằng **nghìn đồng**, trừ tệp sales_raw.csv tính bằng đồng.\n\n## 1. Sáu tệp dữ liệu\n\n| Tệp | Số dòng | Mỗi dòng là | Dùng ở chương |\n| :--- | ---: | :--- | :---: |\n| [sales.csv](https://staging-store.vneconomics.com/assets/bint01/sales.csv) | 19.465 | Một món trên một hóa đơn, từ ngày 1 tháng 1 năm 2025 đến ngày 30 tháng 11 năm 2026 | 1 - 6 |\n| [products.csv](https://staging-store.vneconomics.com/assets/bint01/products.csv) | 24 | Một món hàng | 1 - 6 |\n| [stores.csv](https://staging-store.vneconomics.com/assets/bint01/stores.csv) | 5 | Một nơi bán | 1 - 6 |\n| [customers.csv](https://staging-store.vneconomics.com/assets/bint01/customers.csv) | 1.200 | Một khách có thẻ | 3, 4, 6 |\n| [ads.csv](https://staging-store.vneconomics.com/assets/bint01/ads.csv) | 115 | Chi quảng cáo của một nơi bán trong một tháng | 4 |\n| [sales_raw.csv](https://staging-store.vneconomics.com/assets/bint01/sales_raw.csv) | 75 | Dòng chưa làm sạch của Đà Nẵng, tháng 11 năm 2026 | 2, 5 |\n\nBấm vào tên tệp để tải, hoặc chép đường dẫn rồi dán vào Power BI (**Get data**, **Web**). Với Python, đọc thẳng từ đường dẫn cũng được:\n\n```python\nimport pandas as pd\nbase = 'https://staging-store.vneconomics.com/assets/bint01/'\nsales = pd.read_csv(base + 'sales.csv', parse_dates=['date'])\nprint(len(sales))\n```\n\nMã SQL trong bài chạy bằng DuckDB, mã Chương 3 dùng pandas và scikit-learn, mã Chương 4 dùng PySpark (cần cài Java). Cả ba đều miễn phí.\n\n## 2. Từ điển dữ liệu\n\n| Cột | Nghĩa | Đơn vị hoặc ví dụ |\n| :--- | :--- | :--- |\n| line_id, order_id | Mã dòng và mã hóa đơn; một hóa đơn có thể có nhiều dòng | O00001 |\n| date | Ngày bán | 2026-11-30 |\n| store_id, product_id, customer_id | Khóa nối sang bảng chiều | S3, P12, C0578 |\n| qty | Số lượng | cái |\n| unit_price | Giá một món trước giảm | nghìn đồng |\n| discount | Tỷ lệ giảm | 0.05 = 5% |\n| unit_cost | Giá vốn một món (bảng products) | nghìn đồng |\n| ad_spend | Chi quảng cáo trong tháng (bảng ads) | nghìn đồng |\n| visits, spend | Số lần ghé và số tiền đã chi (bảng customers) | lần; nghìn đồng |\n| recency | Số ngày từ lần ghé gần nhất | ngày |\n| churned | Đã rời đi hay chưa | 1, 0 |\n\n**Công thức:** doanh thu = qty × unit_price × (1 - discount); lãi gộp = doanh thu - qty × unit_cost. Bảng customers là một ảnh chụp riêng để luyện khai phá dữ liệu: các cột visits và spend **không** cộng khớp với tệp sales.\n\n## 3. Sổ số chuẩn\n\nĐối chiếu mọi báo cáo và mọi câu trả lời của AI với bảng này. Đơn vị: triệu đồng, trừ dòng số đơn và giá trị đơn.\n\n| Con số | Tháng 1 đến 11, 2025 | Cả năm 2025 | Tháng 1 đến 11, 2026 |\n| :--- | ---: | ---: | ---: |\n| Doanh thu | 1.385,9 | 1.530,6 | 1.523,6 |\n| Lãi gộp | 478,5 | 531,1 | 526,1 |\n| Số đơn | 5.447 | 6.016 | 5.909 |\n| Giá trị mỗi đơn (nghìn đồng) | 254,4 | 254,4 | 257,8 |\n| Sài Gòn | 385,3 | | 384,2 |\n| Online | 300,8 | | 419,5 |\n| Đà Nẵng | 275,2 | | 261,3 |\n| Thủ Đức | 259,9 | | 263,6 |\n| Cần Thơ | 164,8 | | 195,0 |\n\nCác số đã làm tròn nên cộng lại có thể lệch 0,1. Tệp sales_raw.csv sau khi làm sạch có 70 dòng, 117 món và 9.776.000 đồng.\n\n## 4. Bảng công thức\n\n| Tên | Công thức | Bài |\n| :--- | :--- | :---: |\n| Tăng trưởng công bằng | Kỳ này / cùng số tháng năm trước - 1 | 1.1 |\n| Tỷ lệ lãi chung | Tổng lãi gộp / tổng doanh thu, không lấy trung bình | 5.3 |\n| Precision, Recall | Báo đúng / tổng đã báo; báo đúng / tổng có thật | 4.6 |\n| Gini | 1 - tổng bình phương các tỷ lệ | 4.2 |\n| Ngưỡng gửi ưu đãi | Chi phí / (tỷ lệ giữ được × lãi mỗi khách) | 4.6 |\n| Hệ số quảng cáo hòa vốn | 1 / tỷ lệ lãi gộp | 4.5 |\n| Doanh thu | Số đơn × giá trị mỗi đơn | 6.1 |",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i00_saodoc",
      "moduleId": "bin_m00",
      "itemType": "DOCUMENT",
      "title": "Bài đọc: Mô hình sao cho Power BI",
      "summary": "Tài liệu của Microsoft, dùng cho Chương 2, 5 và Bài tập 2.",
      "externalUrl": "https://learn.microsoft.com/power-bi/guidance/star-schema",
      "contentText": "Trang [Mô hình sao cho Power BI](https://learn.microsoft.com/power-bi/guidance/star-schema) là tài liệu chính thức của Microsoft, bằng tiếng Anh. Khi đọc, hãy tìm ba điều: bảng chiều khác bảng dữ kiện ở đâu, vì sao nên viết measure thay vì để phần mềm tự cộng, và thế nào là khóa thay thế. Sau đó so với bảng ở Bài 2.2.",
      "config": {},
      "estimatedMinutes": 12,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i01_whatbi",
      "moduleId": "bin_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: BI là gì? Từ con số đến việc cần làm",
      "summary": "Định nghĩa BI, bốn tầng câu hỏi, chuỗi từ dữ liệu đến hành động và một cái bẫy so sánh ở nhà sách Lá Thông.",
      "externalUrl": "https://www.youtube.com/watch?v=6MzgzfynT-A",
      "contentText": "> Câu hỏi của bài: **báo cáo nói doanh thu năm nay giảm 0,5%. Chủ nhà sách có nên lo không?**\n\nHọc xong bài này, bạn giải thích BI bằng lời của mình, xếp một câu hỏi kinh doanh vào đúng tầng và nhận ra phép so sánh không công bằng *(CLO1)*.\n\n## 1. BI không phải là một phần mềm\n\n**Kinh doanh thông minh (Business Intelligence, BI)** là cách một tổ chức gom dữ liệu, làm sạch, sắp xếp và trình bày để người có trách nhiệm ra quyết định tốt hơn. Power BI, Tableau hay Excel chỉ là dụng cụ. Có dụng cụ mà không có câu hỏi thì chỉ có biểu đồ đẹp.\n\nCả khóa này theo **Lá Thông**, một chuỗi nhà sách hư cấu có bốn cửa hàng (Sài Gòn, Thủ Đức, Đà Nẵng, Cần Thơ) và một kênh online. Chị Hà là chủ, Nam là nhân viên phân tích. Dữ liệu được mô phỏng: 19.465 dòng bán hàng từ ngày 1 tháng 1 năm 2025 đến ngày 30 tháng 11 năm 2026.\n\n| Mắt xích | Ở nhà sách Lá Thông | Học ở |\n| :--- | :--- | :---: |\n| Dữ liệu | Mỗi dòng trên hóa đơn | 1 |\n| Kho và làm sạch | Gộp năm nơi bán, sửa lỗi nhập | 2 |\n| Tìm mẫu hình | Ai sắp rời đi, món nào hay mua kèm | 3, 4 |\n| Trình bày | Báo cáo Power BI bấm được | 5 |\n| Quyết định | Ai làm gì, trước ngày nào | 6 |\n\n## 2. Bốn tầng câu hỏi\n\n1. **Mô tả:** chuyện gì đã xảy ra? Doanh thu tháng 11 là bao nhiêu?\n2. **Chẩn đoán:** vì sao? Cửa hàng nào, nhóm hàng nào kéo con số xuống?\n3. **Dự báo:** sắp tới thế nào? Khách nào có thể không quay lại?\n4. **Đề xuất:** nên làm gì? Gửi ưu đãi cho ai thì có lời?\n\nBI truyền thống mạnh ở hai tầng đầu. Khai phá dữ liệu ở Chương 3 và 4 mở sang hai tầng sau. Đừng nhảy tầng: dự báo trên một con số tính sai chỉ giúp bạn sai nhanh hơn.\n\n> [!EXAMPLE] Ví dụ 1: Giảm 0,5% hay tăng 9,9%?\n> **Báo cáo đầu tiên:** năm 2025 thu 1.530,6 triệu đồng, năm 2026 thu 1.523,6 triệu đồng, giảm 0,5%.\n>\n> **Điều Nam nhận ra:** năm 2026 mới có 11 tháng dữ liệu. Phải so 11 tháng với 11 tháng.\n>\n> **Tính lại:** tháng 1 đến tháng 11 năm 2025 thu 1.385,9 triệu đồng. 1.523,6 / 1.385,9 = 1,099, tức tăng 9,9%.\n>\n> **Rút ra:** hai con số đều đúng, chỉ một con số trả lời đúng câu hỏi. Việc đầu tiên của người làm BI là hỏi \"so với cái gì?\".\n\n## 3. Ai dùng BI, dùng để làm gì?\n\n| Người dùng | Câu hỏi hằng tuần | Cần thấy |\n| :--- | :--- | :--- |\n| Chị Hà, chủ chuỗi | Chỗ nào cần tôi can thiệp? | Vài chỉ số, một cảnh báo |\n| Quản lý cửa hàng | Cửa hàng tôi so với tháng trước? | Số của riêng mình, theo ngày |\n| Nam, phân tích | Vì sao con số thay đổi? | Chi tiết đến từng dòng |\n\nKhảo sát của BARC cuối năm 2025 với 1.579 người trong ngành xếp **quản lý chất lượng dữ liệu** là xu hướng quan trọng nhất (7,9 trên 10), còn trợ lý AI tự hành chỉ được 4,5. Người làm nghề coi trọng nền móng hơn đồ chơi mới.\n\n> [!TIP] Viết câu hỏi trước khi mở phần mềm\n> Dùng mẫu: \"Tôi là ai, tôi cần quyết định việc gì, trước ngày nào, con số nào sẽ làm tôi đổi ý?\". Nếu không con số nào làm bạn đổi ý, bạn không cần báo cáo.\n\n> [!WARNING] Lỗi hay gặp\n> So năm chưa hết với năm đã trọn, so tháng Tết với tháng thường, so cửa hàng mới mở với cửa hàng mười năm. Phần mềm vẫn vẽ biểu đồ và không cảnh báo gì.\n\n> Nguồn: [BARC Trend Monitor 2026, bản do Denodo phát hành (tiếng Anh)](https://pages.denodo.com/rs/731-CUA-342/images/251203-BI-Analytics-Trend-Monitor-26.pdf)",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i01_bigdata",
      "moduleId": "bin_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Dữ liệu lớn: khi nào cần, khi nào không",
      "summary": "Năm chữ V, đơn vị đo dữ liệu, con số của IDC và phép thử \"có vừa một máy tính không\".",
      "externalUrl": "https://www.youtube.com/watch?v=GqIt9-oRHdU",
      "contentText": "> Câu hỏi của bài: **nhà sách có 19.465 dòng bán hàng trong hai năm. Đó đã là dữ liệu lớn chưa?**\n\nHọc xong bài này, bạn mô tả dữ liệu lớn bằng năm chữ V và quyết định được một bài toán có cần công nghệ dữ liệu lớn hay không *(CLO1, CLO2)*.\n\n## 1. Năm chữ V\n\n| | Nghĩa | Nhà sách Lá Thông | Một sàn thương mại lớn |\n| :--- | :--- | :--- | :--- |\n| **Volume** | Khối lượng | Chưa đến 1 MB | Hàng triệu đơn mỗi ngày |\n| **Velocity** | Tốc độ đến | Vài chục dòng mỗi ngày | Liên tục từng giây |\n| **Variety** | Số loại | Bảng bán hàng | Bảng, ảnh, video, lượt bấm |\n| **Veracity** | Độ tin cậy | Có lỗi nhập tay | Có đơn ảo, đánh giá giả |\n| **Value** | Giá trị khi dùng | Rất cao nếu trả lời đúng câu hỏi | Rất cao, chi phí cũng cao |\n\nChữ V cuối quyết định bốn chữ đầu. Dữ liệu nằm yên trong máy chủ không tạo ra đồng nào, chỉ tốn tiền lưu và tăng rủi ro lộ thông tin.\n\n## 2. Thế giới tạo ra bao nhiêu dữ liệu?\n\nMỗi bậc đơn vị lớn gấp khoảng 1.000 lần bậc trước: MB, GB, TB, PB, EB, ZB. Theo IDC, thế giới tạo ra hơn 274,4 ZB dữ liệu trong năm 2026 và có thể đạt 718,5 ZB vào năm 2030. Nhưng tổng sức chứa đã lắp đặt chỉ khoảng 13 ZB. Phần lớn dữ liệu được tạo ra rồi mất đi, như hình camera bị ghi đè sau vài tuần.\n\n> [!EXAMPLE] Ví dụ 2: Bao lâu nữa nhà sách mới có dữ liệu lớn?\n> **Hiện nay:** tệp sales.csv nặng khoảng 0,9 MB cho 23 tháng, tức gần 0,04 MB mỗi tháng.\n>\n> **Giả sử tăng gấp 1.000 lần:** mỗi tháng 40 MB, mỗi năm 480 MB, mười năm khoảng 4,8 GB. Một máy tính xách tay có 16 GB bộ nhớ vẫn mở được.\n>\n> **Rút ra:** Lá Thông không cần công nghệ dữ liệu lớn. Họ cần dữ liệu sạch và câu hỏi rõ. Đa số doanh nghiệp nhỏ cũng vậy.\n\n## 3. Ba câu hỏi trước khi chi tiền\n\n1. **Có vừa một máy không?** Nếu dữ liệu nằm gọn trong bộ nhớ một máy tốt, công cụ thường (Power BI, DuckDB, pandas) nhanh và rẻ hơn hệ thống nhiều máy.\n2. **Có cần ngay từng giây không?** Chặn thẻ gian lận thì cần. Họp tuần thì không.\n3. **Ai sẽ dùng kết quả?** Không có người dùng cụ thể thì chưa nên thu thập.\n\nVẫn nên biết công nghệ dữ liệu lớn, vì bạn có thể làm cho ngân hàng, viễn thông hay sàn thương mại, nơi một ngày sinh ra nhiều dữ liệu hơn cả đời nhà sách. Chương 4 dạy Spark cho những trường hợp đó.\n\n> [!TIP] Hỏi \"bao nhiêu dòng, bao nhiêu cột, mỗi ngày thêm bao nhiêu\"\n> Ba con số này cho biết cần công cụ nào nhanh hơn mọi buổi giới thiệu sản phẩm.\n\n> [!WARNING] Lỗi hay gặp\n> Nghĩ nhiều dữ liệu thì tự nhiên đúng. Một triệu câu trả lời từ những người thích trả lời khảo sát vẫn lệch. Dữ liệu nhiều làm sai số nhỏ đi, không làm sự thiên lệch biến mất.\n\n> Nguồn: [IDC, ngày 9 tháng 11 năm 2026: dữ liệu và lưu trữ thời AI tạo sinh (tiếng Anh)](https://www.idc.com/resource-center/blog/beyond-the-prompt-the-hidden-data-and-storage-implications-of-generative-ai/)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i01_firstdw",
      "moduleId": "bin_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Kho dữ liệu và OLAP: cái nhìn đầu tiên",
      "summary": "Vì sao không hỏi thẳng máy bán hàng, bốn đặc điểm của kho dữ liệu và khối dữ liệu ba chiều.",
      "externalUrl": "https://www.youtube.com/watch?v=yRerKDM1h74",
      "contentText": "> Câu hỏi của bài: **máy bán hàng đã lưu mọi hóa đơn. Vì sao còn cần thêm một \"kho dữ liệu\"?**\n\nHọc xong bài này, bạn nói được vì sao tách kho dữ liệu khỏi hệ thống bán hàng và đọc một khối dữ liệu theo ba chiều *(CLO1)*.\n\n## 1. Ba lý do không hỏi thẳng máy bán hàng\n\n- **Chậm người đang mua.** Một câu hỏi quét hai năm hóa đơn có thể làm quầy tính tiền đứng máy đúng giờ đông khách.\n- **Mỗi nơi ghi một kiểu.** Cửa hàng ghi \"Da Nang\", nơi khác ghi \"DN\"; kênh online có mã khách, quầy thì không.\n- **Quá khứ bị ghi đè.** Khi khách đổi địa chỉ, hệ thống bán hàng chỉ giữ địa chỉ mới. Kho dữ liệu giữ cả hai.\n\n**Kho dữ liệu (data warehouse)** là nơi chứa dữ liệu đã gom từ nhiều nguồn, phục vụ phân tích. Định nghĩa kinh điển nêu bốn đặc điểm:\n\n| Đặc điểm | Nghĩa | Ví dụ ở nhà sách |\n| :--- | :--- | :--- |\n| Theo chủ đề | Xếp theo việc cần hiểu | Bán hàng, khách, tồn kho |\n| Tích hợp | Một tên, một đơn vị | Mọi nơi đều là \"Da Nang\" |\n| Theo thời gian | Giữ lịch sử | Giá năm 2025 và năm 2026 |\n| Ít thay đổi | Thêm vào, hiếm khi sửa | Nạp mỗi đêm một lần |\n\n## 2. OLAP: nhìn một con số từ nhiều phía\n\n**OLAP** (xử lý phân tích trực tuyến) cho phép xoay con số theo nhiều **chiều**: thời gian, cửa hàng, nhóm hàng. Hãy hình dung một khối rubik: mỗi ô nhỏ là doanh thu của một nhóm hàng, ở một cửa hàng, trong một tháng.\n\nBảng dưới là một mặt của khối đó: năm 2026, đơn vị triệu đồng.\n\n| | Sách | Văn phòng phẩm | Giáo khoa | Đồ chơi | Cộng |\n| :--- | ---: | ---: | ---: | ---: | ---: |\n| Sài Gòn | 95,9 | 137,1 | 54,8 | 96,4 | 384,2 |\n| Thủ Đức | 60,4 | 91,6 | 41,4 | 70,1 | 263,6 |\n| Đà Nẵng | 77,4 | 68,4 | 45,4 | 70,1 | 261,3 |\n| Cần Thơ | 49,3 | 64,3 | 30,5 | 51,0 | 195,0 |\n| Online | 126,3 | 134,8 | 57,2 | 101,1 | 419,5 |\n\nTổng có thể lệch 0,1 do làm tròn.\n\n> [!EXAMPLE] Ví dụ 3: Đọc một mặt khối dữ liệu trong hai phút\n> **Đọc ngang:** ở bốn nơi, văn phòng phẩm đứng đầu. Riêng Đà Nẵng, văn phòng phẩm (68,4) thua cả sách lẫn đồ chơi.\n>\n> **Đọc dọc:** Đà Nẵng gần bằng Thủ Đức về tổng, nhưng bán văn phòng phẩm ít hơn 91,6 - 68,4 = 23,2 triệu đồng.\n>\n> **Rút ra:** một ô lạ không phải là câu trả lời, nó là câu hỏi tiếp theo. Bài 2.5 sẽ đào xuống đúng ô này.\n\n> [!TIP] Ba chiều đầu tiên của hầu hết doanh nghiệp\n> Khi nào, ở đâu, bán gì. Có đủ ba chiều này sạch sẽ, bạn trả lời được phần lớn câu hỏi trong cuộc họp tuần.\n\n> [!WARNING] Lỗi hay gặp\n> Gọi mọi tệp Excel chung là \"kho dữ liệu\". Nếu ai cũng sửa được, không ai biết bản nào đúng và không có lịch sử, đó là một thư mục dùng chung, không phải kho.\n\n> Nguồn: [Microsoft Learn: mô hình sao và vai trò của bảng dữ kiện, bảng chiều (tiếng Anh)](https://learn.microsoft.com/power-bi/guidance/star-schema)",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i01_dss",
      "moduleId": "bin_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.4: Hệ hỗ trợ quyết định: máy tính, người chọn",
      "summary": "Ba loại quyết định, năm loại hệ hỗ trợ, phân tích \"nếu thì\" cho quầy văn phòng phẩm Đà Nẵng.",
      "externalUrl": "https://www.youtube.com/watch?v=9vpFtEtxdlE",
      "contentText": "> Câu hỏi của bài: **giảm giá 15% để giành lại khách thì phải bán thêm bao nhiêu mới không lỗ hơn trước?**\n\nHọc xong bài này, bạn phân loại quyết định, chọn loại hệ hỗ trợ và làm một bảng \"nếu thì\" có điểm hòa vốn *(CLO1, CLO2, CLO4)*.\n\n## 1. Ba loại quyết định\n\n| Loại | Ví dụ | Vai trò của máy |\n| :--- | :--- | :--- |\n| Có cấu trúc | Tồn dưới 20 cuốn thì đặt thêm | Tự làm theo luật |\n| Nửa cấu trúc | Có nên giảm giá văn phòng phẩm không? | Tính các phương án, người chọn |\n| Không cấu trúc | Có nên mở cửa hàng ở Hà Nội? | Cung cấp thông tin nền |\n\n**Hệ hỗ trợ quyết định (DSS)** sinh ra cho loại ở giữa: có phần tính được, có phần phải cân nhắc. Người ta hay chia DSS thành năm loại theo thứ nó dựa vào:\n\n- **Dựa vào dữ liệu:** báo cáo BI, kho dữ liệu.\n- **Dựa vào mô hình:** bảng \"nếu thì\", dự báo.\n- **Dựa vào tri thức:** luật của chuyên gia, trợ lý AI.\n- **Dựa vào tài liệu:** tìm hợp đồng, biên bản cũ.\n- **Dựa vào giao tiếp:** bảng chung cho nhóm cùng quyết định.\n\n## 2. Phân tích \"nếu thì\"\n\nTừ tháng 7 năm 2026, văn phòng phẩm ở Đà Nẵng tụt mạnh sau khi một đối thủ mở gần đó (tình huống giả định). Quản lý đề nghị giảm giá 15%. Trước khi gật đầu, hãy tính.\n\n> [!EXAMPLE] Ví dụ 4: Điểm hòa vốn của một đợt giảm giá\n> **Dữ liệu:** cứ bán 100 đồng văn phòng phẩm, tiền hàng là 64 đồng, lãi gộp 36 đồng.\n>\n> **Nếu giảm 15%:** giá còn 85, tiền hàng vẫn 64, lãi còn 21.\n>\n> **Lượng bán cần có:** 36 / 21 = 1,71. Phải bán nhiều hơn 71% về số lượng mới giữ được số lãi cũ.\n>\n> **Rút ra:** giảm 15% nghe nhỏ nhưng ăn mất 42% số lãi trên mỗi món. Câu hỏi đúng là: có lý do gì để tin lượng bán tăng 71% không?\n\nLàm tiếp với nhiều mức giảm, ta được bảng quyết định:\n\n| Mức giảm | Lãi mỗi 100 đồng giá cũ | Lượng bán cần tăng |\n| ---: | ---: | ---: |\n| 5% | 31 | 16% |\n| 10% | 26 | 38% |\n| 15% | 21 | 71% |\n| 20% | 16 | 125% |\n\n> [!TIP] Luôn thêm dòng \"không làm gì\"\n> Nó là mốc so sánh công bằng nhất và nhiều khi là lựa chọn tốt nhất. Dùng chỗ của kệ văn phòng phẩm cho đồ chơi, nhóm có lãi gộp khoảng 43%, cũng là một phương án.\n\n> [!WARNING] Lỗi hay gặp\n> Để hệ thống quyết định thay rồi nói \"máy bảo thế\". Máy không biết đối thủ sắp đóng cửa hay nhân viên sắp nghỉ. Người ký tên chịu trách nhiệm phải là người.\n\n> Nguồn: phân loại DSS là kiến thức chung của ngành; số liệu tính từ bộ dữ liệu mô phỏng Lá Thông.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i01_aibi",
      "moduleId": "bin_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.5: AI trong BI: hỏi bằng lời, kiểm bằng số",
      "summary": "AI làm được gì trong Power BI cuối năm 2026, cái gì sắp ngừng, chi phí và bốn bước kiểm câu trả lời.",
      "externalUrl": "https://www.youtube.com/watch?v=yYJHi4evC-g",
      "contentText": "> Câu hỏi của bài: **nếu gõ \"vì sao Đà Nẵng giảm?\" và máy trả lời ngay, người phân tích còn việc gì để làm?**\n\nHọc xong bài này, bạn nêu việc AI làm tốt và làm chưa tốt trong BI, và kiểm chứng một câu trả lời của AI bằng bốn bước *(CLO2, CLO4)*.\n\n## 1. AI đang nằm ở đâu trong BI?\n\n| Việc | AI giúp | Người vẫn phải |\n| :--- | :--- | :--- |\n| Hỏi dữ liệu | Trả lời câu hỏi viết bằng lời | Kiểm con số và kỳ so sánh |\n| Viết công thức | Nháp DAX, SQL | Thử với số đã biết |\n| Vẽ báo cáo | Gợi ý trang và biểu đồ | Bỏ biểu đồ thừa |\n| Tóm tắt | Viết đoạn mô tả | Tách mô tả với nguyên nhân |\n\n## 2. Tình hình đến tháng 12 năm 2026\n\nCông cụ AI đổi từng tháng, nên hãy đọc mục này như một ảnh chụp ngày 27 tháng 12 năm 2026 và tự tra lại trước khi dùng.\n\n- **Bản Power BI Desktop tháng 12 năm 2026** (đăng ngày 15 tháng 12) nối Copilot trong báo cáo với Fabric IQ, tức lớp mô tả nghĩa của dữ liệu trong công ty.\n- **Tính năng Q&A cũ sắp ngừng:** trên ứng dụng iOS từ ngày 22 tháng 1 năm 2027, nơi khác từ tháng 2 năm 2027. Nhiều sách và video còn dạy Q&A.\n- **Trang Copilot đứng riêng** cũng được báo là ngừng từ giữa tháng 1 năm 2027; khung Copilot trong báo cáo vẫn còn.\n- **Không miễn phí:** Copilot trong Power BI cần dung lượng trả tiền, từ mức F2 khoảng 262,80 USD mỗi tháng theo bảng giá một trang so sánh ghi ngày 5 tháng 11 năm 2026. Sinh viên không cần mua để học khóa này.\n\n## 3. Bốn bước kiểm một câu trả lời của AI\n\n1. **Hỏi lại nó đã tính gì:** cột nào, lọc gì, từ ngày nào đến ngày nào.\n2. **Đối chiếu một con số đã biết,** ví dụ doanh thu tháng 11 của cả chuỗi là 115,8 triệu đồng.\n3. **Tách \"là gì\" và \"vì sao\".** Dữ liệu cho thấy văn phòng phẩm giảm. Nguyên nhân phải đi hỏi cửa hàng.\n4. **Hỏi theo cách khác.** Cùng câu hỏi, khác cách viết mà ra hai kết quả thì chưa dùng được.\n\n> [!EXAMPLE] Ví dụ 5: Một câu trả lời trơn tru mà sai\n> **Tình huống:** Nam hỏi một trợ lý AI: \"Đà Nẵng năm nay thế nào?\". Máy đáp: \"Doanh thu giảm 24% so với năm trước.\"\n>\n> **Kiểm:** năm 2025 trọn vẹn không phải kỳ so đúng. Tháng 1 đến tháng 11: năm 2025 là 275,2, năm 2026 là 261,3 triệu đồng, giảm 5,1%.\n>\n> **Rút ra:** lỗi nằm ở kỳ so sánh, đúng cái bẫy của Bài 1.1. (Câu trả lời 24% là ví dụ giả định để luyện tập.) Người phân tích có giá trị ở chỗ biết con số nào vô lý.\n\n> [!TIP] Lập \"sổ số chuẩn\"\n> Ghi năm con số đã được kế toán xác nhận. Mỗi công thức mới, mỗi câu trả lời AI đều phải khớp ít nhất một số trong sổ. Trang dữ liệu ở phần Tổng quan có sẵn sổ của Lá Thông.\n\n> [!WARNING] Đừng dán dữ liệu khách vào AI công cộng\n> Tên, số điện thoại, lịch sử mua của khách là dữ liệu cá nhân. Dùng dữ liệu mô phỏng hoặc bảng đã gộp. Bài 6.3 nói rõ hơn về luật.\n\n> Nguồn: [Power BI, cập nhật tháng 12 năm 2026 (tiếng Anh)](https://community.fabric.microsoft.com/blog/fbc_pbiupdatesblog/power-bi-december-2026-feature-summary/5452242); [Copilot đứng riêng ngừng hoạt động, Powerdrill (tiếng Anh)](https://powerdrill.ai/blog/power-bi-standalone-copilot-retirement); [Bảng giá Power BI, Mammoth (tiếng Anh)](https://mammoth.io/blog/power-bi-pricing/)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Xếp vào đúng tầng: (a) \"Tuần sau bán bao nhiêu vở?\"; (b) \"Vì sao tháng 10 thấp?\"; (c) \"Tháng 10 thu bao nhiêu?\"; (d) \"Nên nhập thêm bao nhiêu ba lô?\"\n2. Một món có tiền hàng 70 trên giá 100. Giảm giá 10% thì lượng bán phải tăng bao nhiêu phần trăm để giữ số lãi?\n3. Cửa hàng ăn của bạn bè có 200 đơn mỗi ngày. Họ có cần công nghệ dữ liệu lớn không? Trả lời bằng ba câu hỏi ở Bài 1.2.\n\n> [!NOTE] Đáp án\n> Câu 1: (a) dự báo, (b) chẩn đoán, (c) mô tả, (d) đề xuất. Câu 2: lãi từ 30 xuống 20, cần 30 / 20 = 1,5, tức tăng 50%. Câu 3: 200 × 365 = 73.000 đơn mỗi năm, vừa một máy; không cần từng giây; người dùng là chủ quán, xem mỗi tuần. Một bảng tính tốt là đủ.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i01_fc",
      "moduleId": "bin_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: BI, dữ liệu lớn và quyết định (8 thẻ)",
      "summary": "Các khái niệm mở đầu của khóa học.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "bin_fc01_1",
            "front": "BI",
            "back": "Gom, làm sạch, sắp xếp và trình bày dữ liệu để ra quyết định tốt hơn"
          },
          {
            "id": "bin_fc01_2",
            "front": "Bốn tầng câu hỏi",
            "back": "Mô tả, chẩn đoán, dự báo, đề xuất"
          },
          {
            "id": "bin_fc01_3",
            "front": "Năm chữ V",
            "back": "Volume, Velocity, Variety, Veracity, Value"
          },
          {
            "id": "bin_fc01_4",
            "front": "Kho dữ liệu",
            "back": "Dữ liệu gom từ nhiều nguồn, theo chủ đề, giữ lịch sử, phục vụ phân tích"
          },
          {
            "id": "bin_fc01_5",
            "front": "Chiều (dimension)",
            "back": "Góc nhìn để chia con số: thời gian, nơi bán, mặt hàng"
          },
          {
            "id": "bin_fc01_6",
            "front": "DSS",
            "back": "Hệ thống tính các phương án để người có trách nhiệm chọn"
          },
          {
            "id": "bin_fc01_7",
            "front": "So sánh công bằng",
            "back": "Cùng kỳ, cùng phạm vi, cùng cách tính"
          },
          {
            "id": "bin_fc01_8",
            "front": "Lượng bán cần có khi giảm giá",
            "back": "Lãi cũ mỗi món / lãi mới mỗi món"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i01_quiz",
      "moduleId": "bin_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: BI, dữ liệu lớn và quyết định (8 câu • 13 phút)",
      "summary": "Kiểm tra khái niệm BI, 5V, kho dữ liệu, DSS và cách kiểm AI.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 13,
        "questions": [
          {
            "id": "bin_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào mô tả đúng nhất về BI?",
            "options": [
              {
                "id": "a",
                "text": "Phần mềm vẽ biểu đồ của Microsoft"
              },
              {
                "id": "b",
                "text": "Kho chứa mọi dữ liệu của công ty"
              },
              {
                "id": "c",
                "text": "Cách biến dữ liệu thành quyết định tốt hơn"
              },
              {
                "id": "d",
                "text": "Robot thay người quản lý"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Phần mềm và kho chỉ là dụng cụ; đích đến là quyết định.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bin_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Chữ V nào nói về độ tin cậy của dữ liệu?",
            "options": [
              {
                "id": "a",
                "text": "Veracity"
              },
              {
                "id": "b",
                "text": "Velocity"
              },
              {
                "id": "c",
                "text": "Variety"
              },
              {
                "id": "d",
                "text": "Volume"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Veracity là độ thật; Velocity là tốc độ, Variety là số loại, Volume là khối lượng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bin_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "\"Cửa hàng nào kéo doanh thu tháng 10 xuống?\" thuộc tầng nào?",
            "options": [
              {
                "id": "a",
                "text": "Dự báo"
              },
              {
                "id": "b",
                "text": "Chẩn đoán"
              },
              {
                "id": "c",
                "text": "Đề xuất"
              },
              {
                "id": "d",
                "text": "Mô tả"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu hỏi đi tìm nguồn gốc của một thay đổi đã xảy ra.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bin_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao không nên chạy báo cáo hai năm trực tiếp trên máy bán hàng?",
            "options": [
              {
                "id": "a",
                "text": "Vì máy bán hàng không lưu ngày"
              },
              {
                "id": "b",
                "text": "Vì luật cấm"
              },
              {
                "id": "c",
                "text": "Vì báo cáo chỉ làm được bằng AI"
              },
              {
                "id": "d",
                "text": "Vì có thể làm chậm việc bán và dữ liệu mỗi nơi ghi một kiểu"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Kho dữ liệu tách việc phân tích khỏi việc bán và thống nhất cách ghi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bin_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "AI trả lời: \"Doanh thu giảm vì nhân viên lười\". Bước kiểm nào quan trọng nhất?",
            "options": [
              {
                "id": "a",
                "text": "Hỏi AI có chắc không"
              },
              {
                "id": "b",
                "text": "Đổi sang biểu đồ tròn"
              },
              {
                "id": "c",
                "text": "Gửi câu trả lời cho cả công ty"
              },
              {
                "id": "d",
                "text": "Tách điều dữ liệu cho thấy với nguyên nhân phải đi xác minh"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Dữ liệu bán hàng không ghi thái độ nhân viên; đây là suy đoán, phải kiểm bằng nguồn khác.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bin_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Năm 2025 trọn năm thu 1.200 triệu đồng, riêng tháng 1 đến tháng 9 thu 850. Chín tháng đầu năm 2026 thu 935. Mức tăng đúng là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "Giảm 22%"
              },
              {
                "id": "b",
                "text": "Tăng 85%"
              },
              {
                "id": "c",
                "text": "Tăng 10%"
              },
              {
                "id": "d",
                "text": "Giảm 9%"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Cùng kỳ chín tháng: 935 / 850 = 1,10.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bin_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Một món bán 100, tiền hàng 60. Giảm giá 20%. Lượng bán phải gấp bao nhiêu lần để giữ số lãi gộp?",
            "options": [
              {
                "id": "a",
                "text": "2 lần"
              },
              {
                "id": "b",
                "text": "1,2 lần"
              },
              {
                "id": "c",
                "text": "1,25 lần"
              },
              {
                "id": "d",
                "text": "1,5 lần"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lãi từ 40 còn 80 - 60 = 20, nên cần 40 / 20 = 2 lần.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bin_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Một công ty có 60 MB dữ liệu mỗi năm và họp tuần một lần. Nên khuyên điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Thuê cụm máy chủ chạy Spark"
              },
              {
                "id": "b",
                "text": "Dùng công cụ thường trên một máy và làm sạch dữ liệu trước"
              },
              {
                "id": "c",
                "text": "Xử lý từng giây"
              },
              {
                "id": "d",
                "text": "Mua thêm dữ liệu cho đủ lớn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "60 MB vừa mọi máy tính và không ai cần kết quả từng giây.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 13,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i02_arch",
      "moduleId": "bin_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Kiến trúc kho dữ liệu: từ quầy tính tiền đến báo cáo",
      "summary": "Bốn chặng của dữ liệu, kho, hồ và \"nhà bên hồ\", ba lớp đồng, bạc, vàng và cách chọn cho doanh nghiệp nhỏ.",
      "externalUrl": "https://www.youtube.com/watch?v=q13zkD8idsw",
      "contentText": "> Câu hỏi của bài: **một hóa đơn ở Cần Thơ đi qua những đâu trước khi thành một chấm trên biểu đồ của chị Hà?**\n\nHọc xong bài này, bạn vẽ được đường đi của dữ liệu và chọn giữa kho, hồ và nhà bên hồ cho một tình huống *(CLO1, CLO2)*.\n\n## 1. Bốn chặng\n\n1. **Nguồn:** máy bán hàng, sàn, quảng cáo, bảng tính của kế toán.\n2. **Vùng đệm (staging):** bản chép nguyên trạng, chưa sửa gì. Có lỗi thì quay lại đây.\n3. **Kho:** dữ liệu đã sạch, chung tên, chung đơn vị. Phần kho dành cho một bộ phận gọi là **data mart**.\n4. **Trình bày:** mô hình dữ liệu và báo cáo Power BI.\n\nNhiều đội gọi các lớp dữ liệu bằng tên huy chương: **đồng** là bản thô, **bạc** là bản đã làm sạch, **vàng** là bảng sẵn cho báo cáo. Tên gọi không quan trọng bằng quy tắc: **không ai sửa lớp đồng, không ai làm báo cáo từ lớp đồng**.\n\n## 2. Kho, hồ hay nhà bên hồ?\n\n| | Kho dữ liệu | Hồ dữ liệu (lake) | Nhà bên hồ (lakehouse) |\n| :--- | :--- | :--- | :--- |\n| Chứa gì | Bảng đã sắp xếp | Mọi loại tệp: ảnh, log, bảng | Tệp trong hồ, thêm lớp quản lý như bảng |\n| Định khuôn khi nào | Trước khi ghi | Khi đọc | Cả hai |\n| Mạnh ở | Báo cáo tin cậy | Lưu rẻ, học máy | Dùng chung cho cả hai việc |\n| Rủi ro | Chậm thêm nguồn mới | Thành \"đầm lầy\" không ai hiểu | Cần người có kỹ năng |\n\n> [!EXAMPLE] Ví dụ 1: Lá Thông nên chọn gì?\n> **Dữ liệu:** ba bảng nhỏ, cập nhật mỗi đêm, năm người xem báo cáo, một nhân viên phân tích.\n>\n> **Phương án gọn:** tệp CSV hằng đêm vào thư mục \"đồng\" chỉ đọc, Power Query làm sạch, mô hình trong Power BI là lớp \"vàng\".\n>\n> **Khi nào nâng cấp:** khi có báo cáo thứ hai cần đúng bộ số đó, hoặc khi làm mới mất quá 30 phút. Lúc ấy chuyển lớp bạc và vàng sang một cơ sở dữ liệu.\n>\n> **Rút ra:** kiến trúc tốt là kiến trúc nhỏ nhất đáp ứng đủ nhu cầu, và có sẵn đường nâng cấp. (Mốc 30 phút là kinh nghiệm, không phải chuẩn.)\n\n> [!TIP] Vẽ trên một tờ giấy\n> Nếu không vẽ được đường đi của dữ liệu trên một trang A4, người khác sẽ không bảo trì được. Ghi tên người chịu trách nhiệm ở mỗi mũi tên.\n\n> [!WARNING] Lỗi hay gặp\n> Mua hồ dữ liệu để \"sau này dùng\". Dữ liệu đổ vào mà không ai ghi nguồn, ngày và nghĩa của cột thì sáu tháng sau không ai dám dùng.\n\n> Nguồn: kiến thức chung của ngành dữ liệu; tình huống Lá Thông là hư cấu.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i02_star",
      "moduleId": "bin_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Mô hình sao: một bảng dữ kiện, nhiều bảng chiều",
      "summary": "Phân biệt bảng dữ kiện và bảng chiều, chọn độ hạt, khóa thay thế và chuyện giá đổi theo thời gian.",
      "externalUrl": "https://www.youtube.com/watch?v=Eazu28FSKEU",
      "contentText": "> Câu hỏi của bài: **sao không gộp hết mọi cột vào một bảng thật rộng cho dễ?**\n\nHọc xong bài này, bạn tách một bảng rộng thành mô hình sao, nói rõ mỗi dòng của bảng dữ kiện là gì và xử lý được thay đổi theo thời gian *(CLO1, CLO2)*.\n\n## 1. Dữ kiện và chiều\n\n**Bảng dữ kiện (fact)** ghi sự kiện: mỗi lần bán, mỗi lần nhập kho. Nó có khóa trỏ tới các chiều và những con số cộng được. Nó rất dài và dài thêm mỗi ngày. **Bảng chiều (dimension)** mô tả sự vật: sản phẩm, cửa hàng, khách, ngày. Nó ngắn, nhiều chữ, dùng để lọc và nhóm.\n\n| Bảng | Loại | Số dòng | Cột chính |\n| :--- | :--- | ---: | :--- |\n| sales | Dữ kiện | 19.465 | date, store_id, product_id, customer_id, qty, unit_price, discount |\n| products | Chiều | 24 | product_id, product, category, list_price, unit_cost |\n| stores | Chiều | 5 | store_id, store, region, channel, opened |\n| customers | Chiều | 1.200 | customer_id, city, tier |\n| dates | Chiều, tự tạo | 730 | date, year, quarter, month |\n\nVẽ bảng dữ kiện ở giữa, các bảng chiều xung quanh, ta được hình ngôi sao. Quan hệ luôn là **một** (chiều) với **nhiều** (dữ kiện): một sản phẩm xuất hiện trong nhiều dòng bán.\n\n## 2. Độ hạt: mỗi dòng là gì?\n\nCâu quan trọng nhất khi thiết kế: **\"Mỗi dòng là một món trong một hóa đơn.\"** Nếu bạn lưu mỗi dòng là một ngày của một cửa hàng, bảng nhỏ đi nhưng mãi mãi không trả lời được \"món nào hay mua kèm\". Hãy chọn độ hạt mịn nhất mà bạn có; gộp lên thì dễ, tách xuống thì không thể.\n\n> [!EXAMPLE] Ví dụ 2: Một bảng rộng tốn gì?\n> **Đo thật:** gộp tên món, nhóm hàng, cửa hàng, vùng, thành phố và hạng khách vào từng dòng bán, tệp nặng 1,82 MB. Bốn bảng tách riêng nặng tổng cộng 0,95 MB, tức khoảng 52%.\n>\n> **Sửa tên một món:** bảng rộng phải sửa mọi dòng từng bán món đó; mô hình sao sửa đúng 1 dòng trong products.\n>\n> **Rút ra:** mô hình sao gọn hơn, ít lỗi hơn và Power BI được thiết kế để chạy nhanh trên nó.\n\nCó nên tách tiếp products thành products và categories không? Cách tách này gọi là **bông tuyết (snowflake)**. Tài liệu của Microsoft khuyên thường nên giữ một bảng chiều gộp: ít bảng, lọc nhanh, người dùng dễ tìm cột.\n\n## 3. Khi sự vật thay đổi\n\nKhách C0003 lên hạng Vàng từ ngày 1 tháng 7. Doanh thu tháng 5 của họ thuộc hạng nào? Có hai cách ghi:\n\n- **Loại 1, ghi đè:** chỉ giữ hạng mới. Đơn giản, nhưng lịch sử bị viết lại.\n- **Loại 2, thêm phiên bản:** thêm một dòng mới có ngày bắt đầu và ngày kết thúc. Khi đó một khách có hai dòng, nên cần **khóa thay thế** (1, 2, 3...) thay cho mã khách.\n\nVì vậy bảng sales của Lá Thông ghi unit_price ngay trong từng dòng: giá là giá lúc bán. Nếu lấy list_price hiện tại nhân ngược về năm trước, doanh thu cũ sẽ sai.\n\n> [!TIP] Đọc to câu \"mỗi dòng là một...\"\n> Nếu cả nhóm không đọc giống nhau, dừng lại thống nhất trước khi viết bất kỳ công thức nào.\n\n> [!WARNING] Lỗi hay gặp\n> Cộng giá bán (unit_price) hoặc cộng tỷ lệ phần trăm. Giá và tỷ lệ không cộng được; phải tính lại từ tử số và mẫu số. Bài 5.3 làm việc này bằng measure.\n\n> Nguồn: [Microsoft Learn: hiểu mô hình sao cho Power BI (tiếng Anh)](https://learn.microsoft.com/power-bi/guidance/star-schema)",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i02_etl",
      "moduleId": "bin_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: ETL: làm sạch một tệp thật sự bẩn",
      "summary": "Trích xuất, biến đổi, nạp; sáu lỗi trong tệp sales_raw.csv; ngày bị đọc ngược và cách đối chiếu tổng.",
      "externalUrl": "https://www.youtube.com/watch?v=g8D2PA5GNE4",
      "contentText": "> Câu hỏi của bài: **cửa hàng Đà Nẵng gửi tệp tháng 11 có 75 dòng. Vì sao hệ thống chỉ có 70?**\n\nHọc xong bài này, bạn nêu ba bước ETL, sửa sáu loại lỗi thường gặp và chứng minh dữ liệu sạch bằng một phép đối chiếu *(CLO1, CLO2)*.\n\n## 1. Ba chữ E, T, L\n\n| Bước | Làm gì | Câu phải hỏi |\n| :--- | :--- | :--- |\n| **Extract** (trích) | Lấy dữ liệu khỏi nguồn, giữ bản gốc | Lấy đủ chưa, đến ngày nào? |\n| **Transform** (biến đổi) | Sửa kiểu, tên, đơn vị; bỏ dòng thừa | Luật sửa ghi ở đâu? |\n| **Load** (nạp) | Đưa vào kho hoặc mô hình | Tổng có khớp nguồn không? |\n\nKhi kho đủ mạnh, nhiều đội nạp trước rồi mới biến đổi ngay trong kho, gọi là **ELT**. Các câu phải hỏi vẫn như nhau.\n\n## 2. Sáu lỗi trong một tệp nhỏ\n\nMở tệp `sales_raw.csv` (75 dòng, tháng 11 năm 2026, cửa hàng Đà Nẵng). Bạn sẽ thấy:\n\n1. **Hai dòng TOTAL** lẫn giữa các dòng bán.\n2. **Ba dòng lặp** y hệt nhau.\n3. **Hai kiểu ngày:** 2026-11-01 và 01/11/2026.\n4. **Bốn cách viết tên cửa hàng:** \"Da Nang\", \"da nang\", \"DN\" và \"Da Nang\" có dấu cách thừa.\n5. **Hai kiểu giá:** 78000 và 35k.\n6. **Tên món** viết hoa hết hoặc thừa dấu cách; ô giảm giá để trống khi không giảm.\n\nMỗi lỗi thành một dòng lệnh. Bạn không cần thuộc cú pháp; hãy đọc như đọc công thức nấu ăn. Bài 5.1 làm lại đúng việc này bằng cách bấm chuột trong Power Query.\n\n```python\nimport pandas as pd\nr = pd.read_csv('sales_raw.csv')\nprint('rows received:', len(r))\nr = r[r['shop'] != 'TOTAL'].drop_duplicates()\nr['shop'] = 'Da Nang'\nr['product'] = r['product'].str.strip().str.capitalize()\nr['price'] = r['price'].str.replace('k', '000').astype(int)\nr['discount'] = r['discount'].str.rstrip('%').astype(float).fillna(0) / 100\niso = r['date'].str.contains('-')\nd1 = pd.to_datetime(r['date'].where(iso), format='%Y-%m-%d')\nd2 = pd.to_datetime(r['date'].where(~iso), format='%d/%m/%Y')\nr['date'] = d1.fillna(d2)\nr['revenue'] = r['qty'] * r['price'] * (1 - r['discount'])\nprint('rows kept:', len(r))\nprint('revenue:', int(r['revenue'].sum()))\nprint('from', r['date'].min().date(), 'to', r['date'].max().date())\n```\n\n```text\nrows received: 75\nrows kept: 70\nrevenue: 9776000\nfrom 2026-11-01 to 2026-11-30\n```\n\n## 3. Cái bẫy ngày tháng\n\n> [!EXAMPLE] Ví dụ 3: 05/11 là ngày 5 tháng 11 hay ngày 11 tháng 5?\n> **Tình huống:** tệp có 23 ô ngày viết kiểu Việt Nam (ngày trước, tháng sau). Máy cài kiểu Mỹ đọc tháng trước.\n>\n> **Kết quả:** 13 ô báo lỗi vì không có tháng 13 trở lên. 10 ô còn lại **không báo lỗi** mà lặng lẽ thành tháng 1, 3, 5, 8 hoặc 12.\n>\n> **Rút ra:** lỗi ồn ào dễ sửa; lỗi im lặng mới nguy hiểm. Sau khi nạp, luôn xem ngày nhỏ nhất và lớn nhất.\n\n## 4. Đối chiếu: bằng chứng rằng dữ liệu đã sạch\n\n> [!EXAMPLE] Ví dụ 4: Ba con số phải khớp\n> **Số dòng:** 75 dòng nhận, bỏ 2 dòng TOTAL và 3 dòng lặp, còn 70.\n>\n> **Tổng tiền:** 9.776.000 đồng, bằng đúng doanh thu tháng 11 của Đà Nẵng trong bảng sales.\n>\n> **Số lượng nếu không làm sạch:** cộng thẳng cột qty được 190, trong khi số đúng là 117. Sai 62% chỉ vì dòng TOTAL và dòng lặp.\n\n> [!TIP] Ghi nhật ký sửa dữ liệu\n> Mỗi luật một dòng: lỗi gì, sửa thế nào, bao nhiêu dòng bị ảnh hưởng, ai đồng ý. Khi sếp hỏi \"sao số này khác số tháng trước\", bạn có câu trả lời.\n\n> [!WARNING] Lỗi hay gặp\n> Sửa tay trong tệp gốc rồi lưu đè. Tháng sau tệp mới đến, bạn phải sửa lại từ đầu và không ai biết bạn đã đổi gì. Hãy viết luật sửa để máy chạy lại.\n\n> Nguồn: bộ dữ liệu mô phỏng Lá Thông; mã chạy ngày 27 tháng 12 năm 2026 với pandas 3,0.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i02_oltp",
      "moduleId": "bin_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.4: OLTP và OLAP: hai cách dùng dữ liệu",
      "summary": "Xử lý giao dịch và xử lý phân tích khác nhau ở đâu, vì sao lưu theo cột nhanh hơn khi cộng tổng.",
      "externalUrl": "https://www.youtube.com/watch?v=P7hf_emjsRI",
      "contentText": "> Câu hỏi của bài: **cùng là \"hỏi dữ liệu\", sao thu ngân cần một loại máy còn chị Hà cần loại khác?**\n\nHọc xong bài này, bạn phân biệt OLTP và OLAP bằng bốn dấu hiệu và giải thích lưu theo dòng, lưu theo cột *(CLO1)*.\n\n## 1. Hai công việc, hai kiểu câu hỏi\n\n**OLTP** là xử lý giao dịch trực tuyến: ghi một hóa đơn, trừ một cuốn khỏi kho, đổi mật khẩu. (Đề cương gõ nhầm thành \"xử lý giao tuyến\".) **OLAP** là xử lý phân tích trực tuyến: cộng, so sánh, xoay hàng triệu dòng cũ.\n\n| Dấu hiệu | OLTP | OLAP |\n| :--- | :--- | :--- |\n| Mỗi lần chạm vào | Vài dòng | Hàng nghìn đến hàng tỷ dòng |\n| Việc chính | Thêm, sửa, xóa | Đọc và cộng |\n| Người dùng | Thu ngân, khách, ứng dụng | Quản lý, phân tích |\n| Sợ nhất | Mất hoặc ghi trùng giao dịch | Con số không khớp giữa các báo cáo |\n\nHai câu lệnh dưới đây cho thấy khác biệt. Câu thứ nhất chạm một dòng; câu thứ hai đọc cả bảng.\n\n```sql\nSELECT line_id, product_id, qty, unit_price\nFROM sales WHERE line_id = 18716\n```\n\n```text\nline_id product_id qty unit_price\n  18716        P02   1         78\n```\n\n```sql\nSELECT year(date) AS year, count(DISTINCT order_id) AS orders,\n       round(sum(qty * unit_price * (1 - discount))) AS revenue\nFROM sales WHERE month(date) <= 11\nGROUP BY year(date) ORDER BY year\n```\n\n```text\nyear orders revenue\n2025   5447 1385945\n2026   5909 1523573\n```\n\nCột revenue tính bằng nghìn đồng, nên 1523573 nghĩa là khoảng 1.523,6 triệu đồng.\n\n## 2. Lưu theo dòng, lưu theo cột\n\nHãy tưởng tượng 19.465 tờ phiếu, mỗi tờ có 9 ô. Muốn biết tổng số lượng bán, bạn phải lật từng tờ để nhìn một ô. Nếu trước đó ai đó đã chép riêng cột \"số lượng\" ra một cuộn giấy, bạn chỉ đọc cuộn ấy.\n\n> [!EXAMPLE] Ví dụ 5: Đếm số ô phải đọc\n> **Lưu theo dòng:** 19.465 × 9 = 175.185 ô.\n>\n> **Lưu theo cột:** doanh thu cần ba cột qty, unit_price, discount: 19.465 × 3 = 58.395 ô, bằng một phần ba.\n>\n> **Thêm nén:** cột store_id chỉ có 5 giá trị khác nhau, nên có thể ghi \"S1 lặp 40 lần\" thay vì viết 40 lần.\n>\n> **Rút ra:** Power BI ở chế độ Import cũng lưu theo cột. Bỏ những cột không dùng và cột có quá nhiều giá trị khác nhau là cách làm nhẹ tệp nhanh nhất.\n\n> [!TIP] Hỏi \"một dòng hay cả bảng?\"\n> Nếu câu hỏi cần đúng một hóa đơn, hãy dùng hệ thống bán hàng. Nếu cần tổng, hãy dùng kho. Trả lời câu này xong, bạn đã chọn được 90% kiến trúc. (Con số chỉ là cách nói.)\n\n> [!WARNING] Lỗi hay gặp\n> Cho báo cáo tự làm mới mỗi phút bằng cách đọc thẳng máy bán hàng \"cho nóng\". Thu ngân chờ lâu, còn chị Hà mỗi tuần chỉ xem hai lần.\n\n> Nguồn: mã SQL chạy bằng DuckDB 2.0 trên bộ dữ liệu mô phỏng, ngày 27 tháng 12 năm 2026.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i02_olapops",
      "moduleId": "bin_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.5: Năm thao tác OLAP: đi tìm chuyện ở Đà Nẵng",
      "summary": "Cuộn lên, khoan xuống, cắt lát, cắt khối và xoay trục, dùng để tìm ra nhóm hàng gây giảm doanh thu.",
      "externalUrl": "https://www.youtube.com/watch?v=ul5Dk7bK5uA",
      "contentText": "> Câu hỏi của bài: **cả chuỗi tăng 9,9% mà Đà Nẵng giảm 5,1%. Chuyện xảy ra ở đâu, từ khi nào, với món gì?**\n\nHọc xong bài này, bạn gọi tên và dùng đúng năm thao tác OLAP để đi từ tổng đến chi tiết *(CLO1, CLO2)*.\n\n## 1. Năm thao tác\n\n| Thao tác | Nghĩa | Ví dụ |\n| :--- | :--- | :--- |\n| **Roll-up** (cuộn lên) | Gộp lên mức cao hơn | Cửa hàng thành vùng |\n| **Drill-down** (khoan xuống) | Xuống mức chi tiết hơn | Năm xuống tháng |\n| **Slice** (cắt lát) | Giữ một giá trị của một chiều | Chỉ Đà Nẵng |\n| **Dice** (cắt khối) | Giữ một phần của nhiều chiều | Đà Nẵng, tháng 7 đến 11 |\n| **Pivot** (xoay trục) | Đổi hàng thành cột | Mỗi năm một cột |\n\n## 2. Đi tìm\n\n**Bước 1, cuộn lên theo vùng.** Dòng trống ở cột store là tổng của vùng; dòng cuối là tổng chuỗi. Đơn vị: nghìn đồng, năm 2026.\n\n```sql\nSELECT region, store, round(sum(revenue)) AS revenue\nFROM fact WHERE year(date) = 2026\nGROUP BY ROLLUP (region, store)\nORDER BY region NULLS LAST, store NULLS LAST\n```\n\n```text\n region   store revenue\nCentral Da Nang  261309\nCentral          261309\n Online  Online  419458\n Online          419458\n  South Can Tho  195000\n  South Sai Gon  384178\n  South Thu Duc  263628\n  South          842806\n                1523573\n```\n\n**Bước 2, cắt khối và xoay trục.** Chỉ Đà Nẵng, tháng 7 đến tháng 11, mỗi năm một cột.\n\n```sql\nSELECT category,\n  round(sum(revenue) FILTER (year(date) = 2025)) AS y2025,\n  round(sum(revenue) FILTER (year(date) = 2026)) AS y2026\nFROM fact\nWHERE store = 'Da Nang' AND month(date) BETWEEN 7 AND 11\nGROUP BY category ORDER BY category\n```\n\n```text\n  category y2025 y2026\n     Books 30090 33297\nStationery 44238 15757\n Textbooks 28768 25532\n      Toys 21572 27112\n```\n\n**Bước 3, khoan xuống từng món** trong nhóm văn phòng phẩm.\n\n```sql\nSELECT product,\n  round(sum(revenue) FILTER (year(date) = 2025)) AS y2025,\n  round(sum(revenue) FILTER (year(date) = 2026)) AS y2026\nFROM fact\nWHERE store = 'Da Nang' AND category = 'Stationery'\n  AND month(date) BETWEEN 7 AND 11\nGROUP BY product ORDER BY y2025 DESC\n```\n\n```text\n        product y2025 y2026\n     Calculator 14616  6168\n       Backpack  8640  3456\n      Desk lamp  6943  2027\n       Notebook  5343  1894\n  Color pencils  4108   857\n   Ball pen box  2297   671\nHighlighter set  2291   684\n```\n\n> [!EXAMPLE] Ví dụ 6: Đọc kết quả như một thám tử\n> **Tổng năm tháng:** từ 124,7 xuống 101,7 triệu đồng, giảm 18,4%.\n>\n> **Riêng văn phòng phẩm:** từ 44,2 xuống 15,8, giảm 28,4 triệu đồng, lớn hơn cả mức giảm chung là 23,0.\n>\n> **Phần còn lại:** từ 80,5 lên 85,9, tức tăng 6,7%.\n>\n> **Rút ra:** Đà Nẵng không \"yếu đi\". Một nhóm hàng sụp từ tháng 7, và mọi món trong nhóm đều giảm. Đó là dấu hiệu của một nguyên nhân chung như đối thủ mới, đổi vị trí kệ hoặc đứt hàng, chứ không phải một món lỗi thời.\n\n> [!TIP] Mỗi bước chỉ đổi một thứ\n> Đổi cùng lúc cửa hàng, tháng và nhóm hàng thì bạn không biết điều gì làm con số thay đổi. Ghi lại từng bước để người khác đi lại được.\n\n> [!WARNING] Lỗi hay gặp\n> Khoan xuống đến mức chỉ còn vài đơn rồi kết luận. Hộp bút dạ quang giảm từ 2,3 xuống 0,7 triệu đồng chỉ là vài chục hộp; riêng nó thì có thể do may rủi, cả nhóm bảy món cùng giảm mới đáng tin.\n\n> Nguồn: mã SQL chạy bằng DuckDB 2.0 trên bộ dữ liệu mô phỏng Lá Thông.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i02_multiviz",
      "moduleId": "bin_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.6: Trực quan hóa đa chiều: nhìn ba chiều trên màn hình phẳng",
      "summary": "Bảng nhiệt, biểu đồ nhỏ lặp lại, chỉ số nền 100 và lý do tránh biểu đồ 3D.",
      "externalUrl": "https://www.youtube.com/watch?v=BKVS615g6qc",
      "contentText": "> Câu hỏi của bài: **làm sao cho người xem thấy tháng nào, cửa hàng nào bất thường chỉ trong năm giây?**\n\nHọc xong bài này, bạn chọn được cách vẽ cho dữ liệu có hai đến bốn chiều và đọc một bảng nhiệt *(CLO1, CLO3)*.\n\n## 1. Mắt người nhận ra điều gì trước?\n\nCác thí nghiệm kinh điển của Cleveland và McGill (1984) cho thấy người ta so sánh **vị trí trên cùng một trục** chính xác nhất, sau đó đến độ dài, còn góc và diện tích kém hơn. Màu đậm nhạt chỉ giúp thấy \"cao hay thấp\", không giúp đọc con số. Vì vậy mỗi chiều dữ liệu nên được gán theo thứ tự quan trọng:\n\n1. Quan trọng nhất: vị trí (trục ngang, trục dọc).\n2. Thứ hai: màu, tối đa năm màu.\n3. Thứ ba: chia thành nhiều ô nhỏ cùng trục.\n4. Còn lại: để người xem bấm chọn (slicer).\n\n## 2. Bảng nhiệt: hai chiều và một con số\n\nDoanh thu theo tháng và nơi bán, từ tháng 6 đến tháng 11 năm 2026, triệu đồng. Trong Power BI, bạn tô màu nền ô theo giá trị; ở đây hãy tự tô bằng bút: từ 40 trở lên tô đậm, dưới 20 để trắng.\n\n| Tháng | Sài Gòn | Thủ Đức | Đà Nẵng | Cần Thơ | Online |\n| :---: | ---: | ---: | ---: | ---: | ---: |\n| 6 | 33,4 | 21,9 | 30,8 | 25,4 | 39,1 |\n| 7 | 24,7 | 19,3 | 24,2 | 19,4 | 43,2 |\n| 8 | 47,7 | 36,3 | 29,6 | 25,0 | 42,4 |\n| 9 | 33,2 | 26,7 | 22,1 | 20,2 | 47,8 |\n| 10 | 31,1 | 15,6 | 16,0 | 22,5 | 27,2 |\n| 11 | 25,3 | 23,1 | 9,8 | 10,8 | 46,8 |\n\n> [!EXAMPLE] Ví dụ 7: Năm giây đầu tiên\n> **Thấy ngay:** cột Online đậm gần như suốt; hàng tháng 8 đậm vì mùa tựu trường; cột Đà Nẵng nhạt dần từ trên xuống.\n>\n> **Kiểm bằng số:** Đà Nẵng từ 30,8 xuống 9,8, còn 32%. Cần Thơ tháng 11 cũng thấp (10,8), nên chưa thể nói chỉ Đà Nẵng có chuyện.\n>\n> **Rút ra:** màu chỉ chỗ cần nhìn, con số cho biết bao nhiêu. Bảng nhiệt tốt có cả hai.\n\n## 3. Biểu đồ nhỏ lặp lại và chỉ số nền 100\n\nVẽ năm đường của năm nơi bán trên một hình thì rối. **Biểu đồ nhỏ lặp lại (small multiples)** vẽ năm hình nhỏ, cùng trục, đặt cạnh nhau. Mắt chỉ cần so hình dáng.\n\nKhi các nơi có quy mô khác nhau, hãy đổi về **chỉ số nền 100**: lấy tháng gốc bằng 100. Tháng 6 là gốc thì tháng 11 của Online là 46,8 / 39,1 × 100 = 120, của Sài Gòn là 25,3 / 33,4 × 100 = 76, của Đà Nẵng là 32.\n\n> [!TIP] Ba chiều là đủ cho một hình\n> Có chiều thứ tư thì tách thành hai hình hoặc thêm nút lọc. Người xem hiểu hai hình đơn giản nhanh hơn một hình thông minh.\n\n> [!WARNING] Lỗi hay gặp\n> Dùng cột 3D để \"thấy ba chiều\". Cột phía trước che cột phía sau, và phối cảnh làm cột gần trông cao hơn. Hãy dùng bảng nhiệt.\n\n> Nguồn: [Tổng hợp nghiên cứu về độ chính xác khi đọc biểu đồ (tiếng Anh; trang của một nhà cung cấp, chúng tôi chưa đọc bài gốc)](https://www.pie-chart-generator.com/data-visualization-statistics)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Mỗi việc dưới đây là OLTP hay OLAP: (a) thu ngân quét mã một cuốn sách; (b) so doanh thu tháng 8 của ba năm; (c) khách đổi địa chỉ; (d) tìm nhóm hàng lãi nhất theo vùng?\n2. Gọi tên thao tác: (a) từ quý xuống tháng; (b) chỉ giữ kênh online; (c) từ thành phố lên vùng; (d) đổi hàng thành cột.\n3. Một tệp có 520 dòng, trong đó 12 dòng TOTAL và 8 dòng lặp. Sau khi làm sạch, hệ thống báo 505 dòng. Bạn làm gì?\n\n> [!NOTE] Đáp án\n> Câu 1: (a) OLTP, (b) OLAP, (c) OLTP, (d) OLAP. Câu 2: (a) khoan xuống, (b) cắt lát, (c) cuộn lên, (d) xoay trục. Câu 3: phải còn 500 dòng, đang thừa 5. Chưa nạp; tìm 5 dòng đó, thường là dòng lặp khác nhau một dấu cách hoặc dòng TOTAL viết kiểu khác.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i02_fc",
      "moduleId": "bin_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Kho dữ liệu và OLAP (10 thẻ)",
      "summary": "Kiến trúc, mô hình sao, ETL và năm thao tác.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "bin_fc02_1",
            "front": "Bảng dữ kiện",
            "back": "Ghi sự kiện, có khóa và con số cộng được, rất dài"
          },
          {
            "id": "bin_fc02_2",
            "front": "Bảng chiều",
            "back": "Mô tả sự vật, dùng để lọc và nhóm, ngắn"
          },
          {
            "id": "bin_fc02_3",
            "front": "Độ hạt (grain)",
            "back": "Câu trả lời cho \"mỗi dòng là một...\""
          },
          {
            "id": "bin_fc02_4",
            "front": "Khóa thay thế",
            "back": "Số thứ tự tự tạo, cần khi một sự vật có nhiều phiên bản"
          },
          {
            "id": "bin_fc02_5",
            "front": "ETL",
            "back": "Trích xuất, biến đổi, nạp"
          },
          {
            "id": "bin_fc02_6",
            "front": "Đối chiếu",
            "back": "So số dòng và tổng tiền sau khi nạp với nguồn"
          },
          {
            "id": "bin_fc02_7",
            "front": "OLTP",
            "back": "Xử lý từng giao dịch: thêm, sửa, xóa vài dòng"
          },
          {
            "id": "bin_fc02_8",
            "front": "OLAP",
            "back": "Phân tích nhiều dòng theo nhiều chiều"
          },
          {
            "id": "bin_fc02_9",
            "front": "Cắt lát và cắt khối",
            "back": "Giữ một giá trị của một chiều; giữ một phần của nhiều chiều"
          },
          {
            "id": "bin_fc02_10",
            "front": "Lưu theo cột",
            "back": "Mỗi cột để riêng, cộng tổng nhanh và nén tốt"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i02_quiz",
      "moduleId": "bin_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Kho dữ liệu và OLAP (8 câu • 15 phút)",
      "summary": "Kiểm tra kiến trúc, mô hình sao, ETL, OLTP và thao tác OLAP.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "bin_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Bảng nào là bảng dữ kiện?",
            "options": [
              {
                "id": "a",
                "text": "Danh sách 24 sản phẩm"
              },
              {
                "id": "b",
                "text": "Danh sách cửa hàng"
              },
              {
                "id": "c",
                "text": "Từng dòng hóa đơn bán hàng"
              },
              {
                "id": "d",
                "text": "Bảng ngày trong năm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Bảng dữ kiện ghi sự kiện; ba bảng kia mô tả sự vật hoặc thời gian.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bin_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Khách bấm thanh toán, hệ thống trừ kho một món. Đây là loại xử lý nào?",
            "options": [
              {
                "id": "a",
                "text": "OLTP"
              },
              {
                "id": "b",
                "text": "OLAP"
              },
              {
                "id": "c",
                "text": "ETL"
              },
              {
                "id": "d",
                "text": "DSS"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Một giao dịch chạm vài dòng và phải ghi đúng ngay.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bin_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Từ doanh thu theo năm, bạn mở ra xem theo tháng. Thao tác này là gì?",
            "options": [
              {
                "id": "a",
                "text": "Cuộn lên"
              },
              {
                "id": "b",
                "text": "Khoan xuống"
              },
              {
                "id": "c",
                "text": "Xoay trục"
              },
              {
                "id": "d",
                "text": "Cắt lát"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đi từ mức thô đến mức chi tiết hơn của cùng một chiều.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bin_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao bảng sales nên lưu giá bán ngay trong từng dòng?",
            "options": [
              {
                "id": "a",
                "text": "Để tệp nặng hơn"
              },
              {
                "id": "b",
                "text": "Vì bảng products không được có giá"
              },
              {
                "id": "c",
                "text": "Để bỏ được bảng ngày"
              },
              {
                "id": "d",
                "text": "Để giữ đúng giá lúc bán khi bảng giá thay đổi"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Giá niêm yết đổi theo thời gian; doanh thu cũ phải theo giá cũ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bin_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Máy đặt kiểu ngày Mỹ đọc 03/11/2026 (viết theo kiểu Việt Nam). Điều gì xảy ra?",
            "options": [
              {
                "id": "a",
                "text": "Báo lỗi ngay"
              },
              {
                "id": "b",
                "text": "Bỏ dòng đó"
              },
              {
                "id": "c",
                "text": "Tự hiểu đúng"
              },
              {
                "id": "d",
                "text": "Lặng lẽ hiểu thành tháng 3"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Cả 3 và 11 đều là số tháng hợp lệ, nên máy không báo gì.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bin_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Tệp có 240 dòng, gồm 6 dòng TOTAL và 9 dòng lặp. Sau khi làm sạch phải còn bao nhiêu dòng?",
            "options": [
              {
                "id": "a",
                "text": "234"
              },
              {
                "id": "b",
                "text": "231"
              },
              {
                "id": "c",
                "text": "225"
              },
              {
                "id": "d",
                "text": "240"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "240 - 6 - 9 = 225.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bin_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Bảng có 1 triệu dòng và 20 cột. Câu hỏi chỉ cần 2 cột. Lưu theo cột phải đọc bao nhiêu phần dữ liệu so với lưu theo dòng?",
            "options": [
              {
                "id": "a",
                "text": "10%"
              },
              {
                "id": "b",
                "text": "20%"
              },
              {
                "id": "c",
                "text": "50%"
              },
              {
                "id": "d",
                "text": "2%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "2 / 20 = 10%, chưa kể phần tiết kiệm nhờ nén.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bin_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Doanh thu một cửa hàng giảm 20 triệu đồng. Riêng đồ chơi giảm 26 triệu. Kết luận nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Số liệu sai vì phần lớn hơn tổng"
              },
              {
                "id": "b",
                "text": "Các nhóm còn lại cộng lại tăng 6 triệu đồng"
              },
              {
                "id": "c",
                "text": "Mọi nhóm hàng đều giảm"
              },
              {
                "id": "d",
                "text": "Đồ chơi không liên quan"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tổng -20 = -26 + 6, nên phần còn lại tăng 6.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i02_discuss",
      "moduleId": "bin_m02",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, nhóm: Con số nói gì, ai cần nghe?",
      "summary": "Tuần 1 và 2: ba thao tác OLAP trên dữ liệu Lá Thông và thảo luận 20 phút, chấm theo rubric thảo luận của đề cương.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để hỏi lại khái niệm, gợi ý câu hỏi thảo luận và kiểm tra chính tả. Con số, bảng tổng hợp và nhận định phải do nhóm tự làm từ dữ liệu. Cuối bài ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 4 đến 5 người, tuần 1 và tuần 2. Chuẩn bị và thảo luận trước lớp đề tài **\"Con số nói gì, ai cần nghe?\"** trên bộ dữ liệu Lá Thông *(CLO1, CLO3, CLO4)*:\n\n1. **Chọn một người ra quyết định** (chị Hà, một quản lý cửa hàng hoặc người phụ trách online) và viết một câu hỏi quyết định theo mẫu ở Bài 1.1.\n2. **Vẽ mô hình sao** trên giấy cho dữ liệu cần dùng: bảng dữ kiện, các bảng chiều, cột nối và độ chi tiết của một dòng.\n3. **Làm ba thao tác OLAP** bằng bảng tổng hợp (PivotTable), SQL hoặc Power BI. Chụp từng bước và ghi mỗi bước cho biết điều gì mới.\n4. **Đối chiếu ba con số** với sổ số chuẩn ở trang dữ liệu trước khi kết luận.\n5. **Thảo luận 20 phút trước lớp:** 8 phút trình bày phát hiện, 12 phút trả lời. Nhóm nghe phải nêu ít nhất một cách giải thích khác và một rủi ro khi dùng dữ liệu khách.\n\n**Sản phẩm:** tệp 3 đến 5 trang gồm câu hỏi, mô hình sao, ba bước OLAP, bảng phân công, danh sách câu hỏi đã nhận và câu trả lời. Học một mình thì làm mục 1 đến 4 và tự viết hai cách giải thích khác.\n\n> [!TIP] Đừng chọn lại đúng câu chuyện Đà Nẵng\n> Bài 2.5 đã đi hết con đường đó. Trong dữ liệu còn nhiều chuyện khác: online lớn nhanh mà lãi mỏng, Cần Thơ tăng 18,4%, giáo khoa bán nhiều nhưng lời ít, cuối tuần đông hơn ngày thường.\n\n> [!WARNING] Nói nguyên nhân khi mới thấy con số\n> Dữ liệu là mô phỏng và chỉ có bán hàng. Hãy viết \"có thể do… cần kiểm bằng…\" thay vì \"do…\".",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Thái độ tham gia (CLO4)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Tích cực, đúng giờ, phân công rõ, tôn trọng dữ liệu và ý kiến khác."
          },
          {
            "criterion": "Kỹ năng thảo luận (CLO3)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Trình bày rõ, lắng nghe, hỏi và trả lời bằng con số; ai cũng được nói."
          },
          {
            "criterion": "Chất lượng đóng góp ý kiến (CLO1)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Câu hỏi quyết định rõ, mô hình sao đúng, ba thao tác OLAP có ghi bước, ba con số khớp, tách sự việc với nguyên nhân."
          }
        ]
      },
      "estimatedMinutes": 240,
      "sortOrder": 8
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i03_crisp",
      "moduleId": "bin_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Khai phá dữ liệu: sáu bước CRISP-DM",
      "summary": "Khai phá dữ liệu khác báo cáo ở đâu, sáu bước làm việc và cách viết một bài toán khách rời đi.",
      "externalUrl": "https://www.youtube.com/watch?v=zoymfOhPaSA",
      "contentText": "> Câu hỏi của bài: **báo cáo cho biết khách nào đã bỏ đi. Có biết trước được không?**\n\nHọc xong bài này, bạn kể sáu bước CRISP-DM và viết một bài toán khai phá có mục tiêu kinh doanh đo được *(CLO1, CLO2)*.\n\n## 1. Báo cáo trả lời, khai phá phát hiện\n\nVới OLAP, bạn phải biết trước mình muốn xem chiều nào. **Khai phá dữ liệu (data mining)** để máy tìm mẫu hình mà bạn chưa nghĩ tới: tổ hợp dấu hiệu nào báo trước khách sắp rời đi, món nào hay nằm chung giỏ. Nó đứng giữa thống kê, học máy và hiểu biết kinh doanh; thiếu chân thứ ba thì hai chân kia không đứng được.\n\n## 2. Sáu bước\n\n| Bước | Câu hỏi | Ở nhà sách Lá Thông |\n| :--- | :--- | :--- |\n| 1. Hiểu kinh doanh | Ai sẽ làm gì với kết quả? | Gửi phiếu ưu đãi cho người sắp rời đi |\n| 2. Hiểu dữ liệu | Có gì, thiếu gì, lệch gì? | 1.200 khách có thẻ, 26,5% đã rời đi |\n| 3. Chuẩn bị dữ liệu | Cột nào dùng được, sửa ra sao? | Sáu cột biết được trước khi khách đi |\n| 4. Dựng mô hình | Thuật toán nào, đơn giản đến đâu? | Cây quyết định, SVM, hồi quy |\n| 5. Đánh giá | Có tốt hơn cách đang làm không? | So với gửi cho tất cả |\n| 6. Triển khai | Ai chạy lại, khi nào xem lại? | Danh sách mỗi tháng trong Power BI |\n\nMũi tên không chỉ đi tới. Đến bước 5 thấy kết quả vô nghĩa, bạn thường phải quay về bước 1 vì đã hỏi sai câu.\n\n> [!EXAMPLE] Ví dụ 1: Từ câu nói mơ hồ đến bài toán làm được\n> **Chị Hà nói:** \"Dùng AI giữ chân khách đi em.\"\n>\n> **Nam viết lại:** \"Vào ngày 1 mỗi tháng, chấm điểm nguy cơ rời đi trong 6 tháng tới cho mọi khách có thẻ, để gửi phiếu 30.000 đồng cho nhóm nguy cơ cao, sao cho lãi giữ được lớn hơn tiền phiếu.\"\n>\n> **Rút ra:** câu mới có thời điểm, đối tượng, hành động và thước đo. Thiếu một trong bốn, đừng mở máy.\n\n> [!TIP] Làm thử bằng tay với mười khách\n> In mười dòng, đoán ai sẽ rời đi và ghi lý do. Nếu người có kinh nghiệm không đoán được gì từ các cột đang có, máy cũng khó làm được.\n\n> [!WARNING] Lỗi hay gặp\n> Bắt đầu từ thuật toán: \"Mình muốn dùng học sâu\". Thuật toán là bước 4. Hai bước tốn thời gian nhất trong thực tế thường là bước 2 và 3.\n\n> Nguồn: CRISP-DM là quy trình phổ biến của ngành; dữ liệu khách là mô phỏng.",
      "config": {},
      "estimatedMinutes": 40,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i03_types",
      "moduleId": "bin_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Sơ đồ máy học và các loại giải thuật",
      "summary": "Có thầy, không thầy, học qua thưởng phạt; cách chọn loại giải thuật bằng hai câu hỏi.",
      "externalUrl": "https://www.youtube.com/watch?v=ivKnrCkaXIE",
      "contentText": "> Câu hỏi của bài: **máy \"học\" nghĩa là gì, và học từ đâu?**\n\nHọc xong bài này, bạn phân biệt ba kiểu học máy và chọn đúng kiểu cho một câu hỏi kinh doanh *(CLO1, CLO2)*.\n\n## 1. Học là rút luật từ ví dụ\n\nLập trình thường: người viết luật, máy làm theo. **Học máy:** người đưa ví dụ kèm đáp án, máy tìm ra luật. Bạn không viết \"vắng hơn 72 ngày và có khiếu nại thì nguy hiểm\"; bạn đưa 900 khách cũ và máy tự tìm ra con số 72. Kết quả là một **mô hình**: công thức hoặc bộ luật dùng được cho khách mới.\n\n## 2. Ba kiểu học\n\n| Kiểu | Dữ liệu có đáp án? | Câu hỏi | Giải thuật trong khóa |\n| :--- | :---: | :--- | :--- |\n| Có giám sát, phân loại | Có, là nhãn | Khách này đi hay ở? | kNN, cây quyết định, SVM, CNN |\n| Có giám sát, hồi quy | Có, là con số | Tháng sau thu bao nhiêu? | Hồi quy tuyến tính |\n| Không giám sát | Không | Có mấy kiểu khách? | K-means, luật kết hợp |\n| Tăng cường | Chỉ có thưởng, phạt | Nên thử hành động nào tiếp? | Không học trong khóa |\n\n**Học sâu** không phải kiểu thứ tư. Nó là họ giải thuật dùng mạng nơ-ron nhiều lớp, có thể dùng cho cả ba kiểu trên.\n\n> [!EXAMPLE] Ví dụ 2: Hai câu hỏi để chọn\n> **Câu 1:** có cột đáp án trong dữ liệu cũ không? Không thì là không giám sát.\n>\n> **Câu 2:** đáp án là nhãn hay con số? Nhãn thì phân loại, con số thì hồi quy.\n>\n> **Áp dụng:** \"Khách nào sẽ rời đi?\" có cột churned (0 hoặc 1), nên là phân loại. \"Khách sẽ chi bao nhiêu?\" là hồi quy. \"Chia khách thành nhóm để chăm sóc\" là không giám sát.\n>\n> **Rút ra:** cùng một bảng khách có thể nuôi ba bài toán khác nhau. Câu hỏi quyết định giải thuật, không phải ngược lại.\n\n## 3. Quy trình chung của học có giám sát\n\n1. Chọn cột đáp án và các cột dấu hiệu (feature) biết được **trước** thời điểm dự đoán.\n2. Chia dữ liệu: phần để học, phần để thi.\n3. Cho mô hình học trên phần thứ nhất.\n4. Chấm trên phần thứ hai, so với cách đơn giản nhất.\n5. Dùng thật, theo dõi và học lại khi thị trường đổi.\n\n> [!TIP] Bắt đầu bằng giải thuật giải thích được\n> Cây quyết định ba tầng in được lên giấy và nhân viên cửa hàng góp ý được. Chỉ chuyển sang mô hình phức tạp khi nó tốt hơn rõ rệt trên phần thi.\n\n> [!WARNING] Lỗi hay gặp\n> Dùng một cột chỉ có sau khi sự việc xảy ra, như \"lý do đóng thẻ\", để dự đoán khách rời đi. Mô hình đạt điểm gần tuyệt đối khi thử và vô dụng khi dùng thật. Lỗi này gọi là **rò rỉ dữ liệu**.\n\n> Nguồn: [Tài liệu scikit-learn: học có giám sát (tiếng Anh)](https://scikit-learn.org/stable/supervised_learning.html)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i03_prep",
      "moduleId": "bin_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Tiền xử lý: dọn bàn trước khi nấu",
      "summary": "Ô trống, giá trị lạ, biến chữ thành số, đưa về cùng thang và một phép thử cho thấy việc này đáng bao nhiêu điểm.",
      "externalUrl": "https://www.youtube.com/watch?v=MzFFRKES9zI",
      "contentText": "> Câu hỏi của bài: **cùng thuật toán, cùng khách hàng, vì sao chỉ đổi đơn vị đo mà điểm số tăng?**\n\nHọc xong bài này, bạn xử lý bốn vấn đề thường gặp của dữ liệu trước khi học máy và nói được vì sao phải chuẩn hóa *(CLO1, CLO2)*.\n\n## 1. Bốn việc\n\n| Vấn đề | Cách xử lý | Đừng quên |\n| :--- | :--- | :--- |\n| Ô trống | Điền trung vị, thêm cột \"có trống không\", hoặc bỏ dòng | Vì sao trống? Trống có khi là một tín hiệu |\n| Giá trị lạ | Kiểm nguồn trước, rồi mới giới hạn hoặc bỏ | Khách sỉ mua nhiều không phải là lỗi |\n| Cột chữ | Mỗi loại thành một cột 0 hoặc 1 | Đừng gán Đà Nẵng = 2, Cần Thơ = 3 |\n| Thang đo khác nhau | Trừ trung bình, chia độ lệch chuẩn | Tính từ phần học, áp cho phần thi |\n\n## 2. Vì sao phải đưa về cùng thang?\n\nTrong bảng khách, `spend` chạy từ 0 đến 5.055 (nghìn đồng) còn `complaints` chỉ từ 0 đến 3. Thuật toán đo khoảng cách như kNN sẽ thấy chênh 100 nghìn đồng quan trọng hơn chênh 3 lần khiếu nại, dù thực tế ngược lại.\n\n> [!EXAMPLE] Ví dụ 3: Chuẩn hóa bằng tay\n> **Dữ liệu:** số lần ghé có trung bình 5,5 và độ lệch chuẩn 4,6; số ngày vắng có trung bình 50 và độ lệch chuẩn 53.\n>\n> **Một khách:** ghé 1 lần, vắng 130 ngày. Số lần ghé: (1 - 5,5) / 4,6 = -0,98. Số ngày vắng: (130 - 50) / 53 = 1,51.\n>\n> **Rút ra:** hai con số giờ nói cùng một ngôn ngữ: khách này ghé ít hơn trung bình gần 1 độ lệch chuẩn và vắng lâu hơn trung bình 1,5 độ lệch chuẩn.\n\nBây giờ thử thật: kNN với 5 hàng xóm, trước và sau khi chuẩn hóa. Hai số cuối là độ chính xác trên phần học và phần thi.\n\n```python\nimport pandas as pd\nfrom sklearn.model_selection import train_test_split\nfrom sklearn.neighbors import KNeighborsClassifier\nfrom sklearn.pipeline import make_pipeline\nfrom sklearn.preprocessing import StandardScaler\nc = pd.read_csv('customers.csv')\ncols = ['uses_app', 'visits', 'spend', 'recency', 'complaints', 'late_orders']\nXa, Xb, ya, yb = train_test_split(c[cols], c['churned'], test_size=0.25,\n                                  random_state=1, stratify=c['churned'])\nraw = KNeighborsClassifier(5).fit(Xa, ya)\nscaled = make_pipeline(StandardScaler(), KNeighborsClassifier(5)).fit(Xa, ya)\nprint('raw   ', round(raw.score(Xa, ya), 3), round(raw.score(Xb, yb), 3))\nprint('scaled', round(scaled.score(Xa, ya), 3), round(scaled.score(Xb, yb), 3))\n```\n\n```text\nraw    0.858 0.803\nscaled 0.878 0.853\n```\n\nTrên 300 khách phần thi, độ chính xác tăng từ 80,3% lên 85,3%, tức đoán đúng thêm 15 khách, mà không đổi thuật toán. `make_pipeline` giữ đúng thứ tự: tính trung bình trên phần học rồi mới áp cho phần thi.\n\n> [!TIP] Nhìn bảng tóm tắt trước mọi thứ khác\n> Lệnh `c.describe()` cho nhỏ nhất, lớn nhất, trung bình của từng cột. Tuổi 220, giá âm hay cột toàn số 0 lộ ra ngay.\n\n> [!WARNING] Lỗi hay gặp\n> Chuẩn hóa cả bảng rồi mới chia phần học và phần thi. Thông tin của phần thi đã lọt vào phần học, điểm số đẹp hơn sự thật.\n\n> Nguồn: [Tài liệu scikit-learn: tiền xử lý dữ liệu (tiếng Anh)](https://scikit-learn.org/stable/modules/preprocessing.html)",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i03_split",
      "moduleId": "bin_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.4: Chia dữ liệu và đánh giá: đừng chấm bài bằng đề đã học",
      "summary": "Phần học và phần thi, học vẹt, kiểm định chéo và vì sao 73% có khi là con số tệ.",
      "externalUrl": "https://www.youtube.com/watch?v=h_c7IuyDHgA",
      "contentText": "> Câu hỏi của bài: **mô hình đúng 99,7% trên khách cũ. Có nên tin không?**\n\nHọc xong bài này, bạn chia dữ liệu đúng cách, nhận ra học vẹt và so mô hình với mốc đơn giản nhất *(CLO1, CLO2)*.\n\n## 1. Phần học và phần thi\n\nThầy giáo không ra đề thi bằng đúng các câu đã chữa trên lớp. Học máy cũng vậy: cất riêng một phần dữ liệu (thường 20 đến 30%), chỉ mở ra khi chấm. Có ba cách chia hay dùng:\n\n- **Ngẫu nhiên có giữ tỷ lệ:** phần thi cũng có khoảng 26,5% khách rời đi như toàn bộ.\n- **Theo thời gian:** học trên quá khứ, thi trên những tháng sau. Bắt buộc khi dự báo doanh thu.\n- **Kiểm định chéo 5 phần:** chia năm phần, lần lượt mỗi phần làm đề thi, lấy trung bình năm điểm.\n\n## 2. Mốc so sánh: đoán bừa thông minh\n\n> [!EXAMPLE] Ví dụ 4: 73,3% mà vô dụng\n> **Dữ liệu:** phần thi có 300 khách, 80 người rời đi, 220 người ở lại.\n>\n> **Cách lười:** đoán \"ai cũng ở lại\". Đúng 220 / 300 = 73,3%.\n>\n> **Nhưng:** không tìm ra ai trong 80 người cần giữ.\n>\n> **Rút ra:** luôn báo cáo mốc này bên cạnh điểm mô hình. \"85%\" chỉ có nghĩa khi người nghe biết đoán bừa đã được 73%.\n\n## 3. Học vẹt\n\n**Học vẹt (overfitting)** là khi mô hình nhớ từng ví dụ thay vì hiểu quy luật. Ta cho cây quyết định lớn dần và xem hai điểm số:\n\n```python\nimport pandas as pd\nfrom sklearn.model_selection import train_test_split\nfrom sklearn.tree import DecisionTreeClassifier\nc = pd.read_csv('customers.csv')\ncols = ['uses_app', 'visits', 'spend', 'recency', 'complaints', 'late_orders']\nXa, Xb, ya, yb = train_test_split(c[cols], c['churned'], test_size=0.25,\n                                  random_state=1, stratify=c['churned'])\nprint('depth  leaves  learn  test')\nfor depth in (1, 3, 6, None):\n    t = DecisionTreeClassifier(max_depth=depth, random_state=0).fit(Xa, ya)\n    print(f'{str(depth):5} {t.get_n_leaves():7} {t.score(Xa, ya):6.3f} {t.score(Xb, yb):5.3f}')\n```\n\n```text\ndepth  leaves  learn  test\n1           2  0.831 0.837\n3           8  0.847 0.830\n6          43  0.896 0.823\nNone      155  0.997 0.787\n```\n\nCây không giới hạn thuộc lòng 99,7% phần học nhưng chỉ được 78,7% trên phần thi, thua cả cây một tầng. Khoảng cách giữa hai cột là dấu hiệu học vẹt. Với 300 khách, chênh lệch dưới khoảng 2 đến 3 điểm phần trăm chưa nói lên điều gì.\n\n> [!TIP] Chọn mô hình như chọn áo\n> Vừa vặn mới tốt. Khi hai mô hình ngang điểm trên phần thi, lấy cái đơn giản hơn: dễ giải thích, dễ sửa, ít hỏng khi thị trường đổi.\n\n> [!WARNING] Lỗi hay gặp\n> Thử 50 mô hình trên cùng một phần thi rồi khoe cái cao nhất. Khi đó phần thi đã thành phần học. Hãy chọn mô hình bằng kiểm định chéo và chỉ mở phần thi một lần cuối.\n\n> Nguồn: [Tài liệu scikit-learn: kiểm định chéo (tiếng Anh)](https://scikit-learn.org/stable/modules/cross_validation.html)",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i03_classic",
      "moduleId": "bin_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.5: Ba phương pháp cổ điển: hàng xóm, nhóm và giỏ hàng",
      "summary": "kNN hỏi hàng xóm, K-means chia nhóm, luật kết hợp tìm món mua kèm; cả ba tính được bằng tay.",
      "externalUrl": "https://www.youtube.com/watch?v=31vshuEAvjg",
      "contentText": "> Câu hỏi của bài: **khách mua sách Toán thì nên đặt món gì ngay cạnh quầy?**\n\nHọc xong bài này, bạn tính một lần kNN, đọc hồ sơ nhóm K-means và tính ba chỉ số của một luật mua kèm *(CLO1, CLO2)*.\n\n## 1. kNN: bạn giống ai thì là người ấy\n\n**k hàng xóm gần nhất (kNN)** tìm k khách cũ giống nhất với khách mới rồi lấy theo số đông. Không có bước học: nó chỉ nhớ và so sánh.\n\n> [!EXAMPLE] Ví dụ 5: Năm hàng xóm bỏ phiếu\n> **Khách mới (đã chuẩn hóa):** số lần ghé -1, số ngày vắng 1,5.\n>\n> **Hàng xóm gần nhất:** A ở (-0,7; 1,9). Khoảng cách là căn của 0,3 × 0,3 + 0,4 × 0,4 = 0,25, tức 0,5.\n>\n> **Bỏ phiếu:** trong 5 người gần nhất, 4 người đã rời đi, 1 người ở lại. Dự đoán: sẽ rời đi, với xác suất ước lượng 4 / 5 = 80%.\n>\n> **Rút ra:** k nhỏ thì dễ bị một người lạ dẫn lối; k quá lớn thì ai cũng giống trung bình. Với dữ liệu này, k quanh 15 cho kết quả ổn.\n\n## 2. K-means: chia nhóm khi không có đáp án\n\n**K-means** đặt k tâm, gán mỗi khách về tâm gần nhất, dời tâm về trung bình của nhóm, lặp đến khi ổn định. Chạy trên ba cột đã chuẩn hóa:\n\n```python\nimport pandas as pd\nfrom sklearn.cluster import KMeans\nfrom sklearn.preprocessing import StandardScaler\nc = pd.read_csv('customers.csv')\ncols = ['visits', 'spend', 'recency']\nZ = StandardScaler().fit_transform(c[cols])\nc['group'] = KMeans(3, n_init=10, random_state=0).fit_predict(Z)\nprint(c.groupby('group').agg(customers=('visits', 'size'), visits=('visits', 'mean'),\n      spend=('spend', 'mean'), days_away=('recency', 'mean'),\n      left=('churned', 'mean')).round(2))\n```\n\n```text\n       customers  visits    spend  days_away  left\ngroup                                             \n0            693    4.29   517.63      30.25  0.18\n1            269   12.18  1772.65      18.38  0.06\n2            238    1.66   199.97     143.23  0.74\n```\n\nBa nhóm rất dễ đặt tên: **khách quen** (269 người, ghé 12 lần, chỉ 6% rời đi), **khách thỉnh thoảng** (693 người) và **khách đang nguội** (238 người, vắng 143 ngày, 74% rời đi). Cột `left` không được đưa cho máy khi chia nhóm; nó chỉ được dùng để kiểm lại.\n\n## 3. Luật kết hợp: món nào hay đi cùng\n\n> [!EXAMPLE] Ví dụ 6: Sách Toán và vở\n> **Đếm trên hóa đơn:** 11.925 hóa đơn; 994 có sách Toán; 1.404 có vở; 438 có cả hai.\n>\n> **Độ phổ biến (support):** 438 / 11.925 = 3,7%.\n>\n> **Độ tin cậy (confidence):** 438 / 994 = 44%: cứ 100 người mua sách Toán thì 44 người mua vở.\n>\n> **Độ nâng (lift):** bình thường 1.404 / 11.925 = 11,8% hóa đơn có vở. 44,1 / 11,8 = 3,7 lần.\n>\n> **Rút ra:** đặt vở cạnh sách Toán. Với cặp tiểu thuyết và truyện tranh, độ nâng chỉ 0,61, tức hai món gần như thay thế nhau; đặt cạnh nhau không giúp bán thêm.\n\n> [!TIP] Đọc lift trước, confidence sau\n> Confidence cao có thể chỉ vì món thứ hai ai cũng mua. Lift gần 1 nghĩa là không có liên hệ gì đáng nói.\n\n> [!WARNING] Lỗi hay gặp\n> Đặt tên nhóm theo ý thích rồi tin đó là sự thật. K-means luôn trả về đúng k nhóm, kể cả khi dữ liệu không có nhóm nào. Hãy kiểm bằng một cột chưa dùng, như ta vừa làm.\n\n> Nguồn: [Tài liệu scikit-learn: hàng xóm gần nhất (tiếng Anh)](https://scikit-learn.org/stable/modules/neighbors.html)",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i03_deep",
      "moduleId": "bin_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.6: Học sâu: mạng nơ-ron cho người làm kinh doanh",
      "summary": "Một nơ-ron tính gì, các lớp để làm gì, khi nào học sâu đáng tiền và khi nào không.",
      "externalUrl": "https://www.youtube.com/watch?v=i1AqHG4k8mE",
      "contentText": "> Câu hỏi của bài: **học sâu nhận ra khuôn mặt và dịch ngôn ngữ. Vậy nó có đoán khách rời đi giỏi hơn không?**\n\nHọc xong bài này, bạn tính được đầu ra của một nơ-ron và quyết định khi nào nên dùng học sâu *(CLO1, CLO2, CLO4)*.\n\n## 1. Một nơ-ron: cộng có trọng số rồi quyết định\n\n> [!EXAMPLE] Ví dụ 7: Tính một nơ-ron bằng tay\n> **Đầu vào (đã chuẩn hóa):** số ngày vắng 1,5; khiếu nại 0,5.\n>\n> **Trọng số:** 1,4 và 1,0; số cộng thêm (bias) -1,6.\n>\n> **Cộng:** 1,5 × 1,4 + 0,5 × 1,0 - 1,6 = 1,0.\n>\n> **Hàm kích hoạt:** hàm sigmoid ép kết quả vào khoảng 0 đến 1: ở 1,0 cho ra 0,73, đọc là \"nguy cơ 73%\".\n>\n> **Rút ra:** một nơ-ron chỉ là phép cộng có trọng số. \"Học\" là chỉnh trọng số từng chút để đoán ít sai hơn.\n\nGhép nhiều nơ-ron thành một **lớp**, xếp nhiều lớp chồng lên nhau, ta có **mạng sâu**. Lớp đầu bắt dấu hiệu đơn giản, lớp sau ghép chúng thành khái niệm phức tạp hơn: từ nét, thành mắt, thành khuôn mặt.\n\n## 2. Thử trên dữ liệu nhà sách\n\n```python\nimport pandas as pd\nfrom sklearn.metrics import roc_auc_score\nfrom sklearn.model_selection import train_test_split\nfrom sklearn.neighbors import KNeighborsClassifier\nfrom sklearn.neural_network import MLPClassifier\nfrom sklearn.pipeline import make_pipeline\nfrom sklearn.preprocessing import StandardScaler\nfrom sklearn.tree import DecisionTreeClassifier\nc = pd.read_csv('customers.csv')\ncols = ['uses_app', 'visits', 'spend', 'recency', 'complaints', 'late_orders']\nXa, Xb, ya, yb = train_test_split(c[cols], c['churned'], test_size=0.25,\n                                  random_state=1, stratify=c['churned'])\nmodels = {\n    'tree, depth 3': DecisionTreeClassifier(max_depth=3, random_state=0),\n    'kNN, k = 15': make_pipeline(StandardScaler(), KNeighborsClassifier(15)),\n    'network 16-8': make_pipeline(StandardScaler(),\n        MLPClassifier((16, 8), max_iter=2000, random_state=0))}\nfor name, m in models.items():\n    m.fit(Xa, ya)\n    auc = roc_auc_score(yb, m.predict_proba(Xb)[:, 1])\n    print(f'{name:14} accuracy {m.score(Xb, yb):.3f}  AUC {auc:.3f}')\n```\n\n```text\ntree, depth 3  accuracy 0.830  AUC 0.857\nkNN, k = 15    accuracy 0.857  AUC 0.892\nnetwork 16-8   accuracy 0.867  AUC 0.895\n```\n\n**AUC** là xác suất mô hình xếp một khách sắp đi cao điểm hơn một khách ở lại; 0,5 là tung đồng xu, 1 là hoàn hảo. Mạng nơ-ron ngang với kNN, còn cây ba tầng kém hơn một chút nhưng in được lên giấy. Với 1.200 dòng và sáu cột, học sâu không có lợi thế rõ rệt.\n\n## 3. Khi nào đáng dùng?\n\n| Nên dùng học sâu | Chưa nên |\n| :--- | :--- |\n| Ảnh, giọng nói, văn bản dài | Bảng số vài nghìn dòng |\n| Có mô hình làm sẵn để dùng lại | Phải giải thích từng quyết định cho khách |\n| Sai số nhỏ đáng giá nhiều tiền | Không ai theo dõi sau khi chạy |\n\n> [!TIP] Đi thuê trước khi xây\n> Muốn đọc hóa đơn bằng ảnh hay đọc cảm xúc trong bình luận, hãy thử dịch vụ hoặc mô hình có sẵn trên 100 mẫu của bạn trước. Đa số doanh nghiệp không cần tự huấn luyện từ đầu.\n\n> [!WARNING] Lỗi hay gặp\n> Chọn mô hình khó giải thích cho quyết định ảnh hưởng đến con người, như chấm hồ sơ vay hay sa thải. Nếu không trả lời được \"vì sao tôi bị từ chối?\", đừng dùng.\n\n> Nguồn: [Tài liệu scikit-learn: mạng nơ-ron có giám sát (tiếng Anh)](https://scikit-learn.org/stable/modules/neural_networks_supervised.html)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Phân loại, hồi quy hay không giám sát: (a) đoán số vở bán tuần sau; (b) chia cửa hàng thành nhóm giống nhau; (c) đoán đơn hàng có bị hoàn không?\n2. 2.000 hóa đơn; 200 có cà phê, 500 có bánh, 100 có cả hai. Tính độ tin cậy và độ nâng của luật \"cà phê thì bánh\".\n3. Mô hình đúng 98% trên phần học, 71% trên phần thi, còn đoán bừa được 73%. Bạn kết luận gì và làm gì tiếp?\n\n> [!NOTE] Đáp án\n> Câu 1: (a) hồi quy, (b) không giám sát, (c) phân loại. Câu 2: độ tin cậy 100 / 200 = 50%; bình thường 500 / 2.000 = 25% hóa đơn có bánh; độ nâng 50 / 25 = 2. Câu 3: học vẹt nặng và tệ hơn đoán bừa. Giảm độ phức tạp, xem lại cột dấu hiệu, kiểm định chéo; chưa dùng thật.",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i03_fc",
      "moduleId": "bin_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Khai phá dữ liệu (9 thẻ)",
      "summary": "Quy trình, kiểu học, tiền xử lý và đánh giá.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "bin_fc03_1",
            "front": "CRISP-DM",
            "back": "Hiểu kinh doanh, hiểu dữ liệu, chuẩn bị, dựng mô hình, đánh giá, triển khai"
          },
          {
            "id": "bin_fc03_2",
            "front": "Học có giám sát",
            "back": "Học từ ví dụ có đáp án: nhãn (phân loại) hoặc con số (hồi quy)"
          },
          {
            "id": "bin_fc03_3",
            "front": "Học không giám sát",
            "back": "Tìm nhóm hoặc mẫu hình khi không có đáp án"
          },
          {
            "id": "bin_fc03_4",
            "front": "Rò rỉ dữ liệu",
            "back": "Dùng thông tin chỉ có sau sự việc hoặc từ phần thi"
          },
          {
            "id": "bin_fc03_5",
            "front": "Học vẹt (overfitting)",
            "back": "Điểm phần học cao, điểm phần thi thấp hơn nhiều"
          },
          {
            "id": "bin_fc03_6",
            "front": "Mốc so sánh",
            "back": "Cách đơn giản nhất, ví dụ luôn đoán nhóm đông nhất"
          },
          {
            "id": "bin_fc03_7",
            "front": "Chuẩn hóa",
            "back": "(giá trị - trung bình) / độ lệch chuẩn"
          },
          {
            "id": "bin_fc03_8",
            "front": "Độ nâng (lift)",
            "back": "Độ tin cậy chia cho tỷ lệ bình thường; trên 1 là hay đi cùng"
          },
          {
            "id": "bin_fc03_9",
            "front": "AUC",
            "back": "Xác suất xếp đúng một người \"có\" trên một người \"không\"; 0,5 là tung đồng xu"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i03_quiz",
      "moduleId": "bin_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Khai phá dữ liệu (8 câu • 15 phút)",
      "summary": "Kiểm tra CRISP-DM, loại giải thuật, tiền xử lý, đánh giá và luật kết hợp.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "bin_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Bước đầu tiên của CRISP-DM là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chọn thuật toán"
              },
              {
                "id": "b",
                "text": "Làm sạch dữ liệu"
              },
              {
                "id": "c",
                "text": "Hiểu vấn đề kinh doanh"
              },
              {
                "id": "d",
                "text": "Vẽ biểu đồ"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Không biết ai dùng kết quả để làm gì thì các bước sau không có hướng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bin_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Chia khách thành nhóm khi không có đáp án là kiểu học nào?",
            "options": [
              {
                "id": "a",
                "text": "Không giám sát"
              },
              {
                "id": "b",
                "text": "Hồi quy"
              },
              {
                "id": "c",
                "text": "Phân loại"
              },
              {
                "id": "d",
                "text": "Tăng cường"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Không có cột đáp án nên máy tự tìm cấu trúc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bin_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Muốn đoán khách rời đi trong 6 tháng tới. Cột nào là rò rỉ dữ liệu?",
            "options": [
              {
                "id": "a",
                "text": "Số lần ghé năm ngoái"
              },
              {
                "id": "b",
                "text": "Ngày hủy thẻ thành viên"
              },
              {
                "id": "c",
                "text": "Số khiếu nại đến hôm nay"
              },
              {
                "id": "d",
                "text": "Thành phố"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ngày hủy thẻ chỉ có sau khi khách đã rời đi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bin_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Điểm phần học 99%, phần thi 74%. Đây là dấu hiệu gì?",
            "options": [
              {
                "id": "a",
                "text": "Mô hình quá đơn giản"
              },
              {
                "id": "b",
                "text": "Dữ liệu hoàn hảo"
              },
              {
                "id": "c",
                "text": "Cần thêm biểu đồ"
              },
              {
                "id": "d",
                "text": "Học vẹt"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khoảng cách lớn giữa hai điểm cho thấy mô hình nhớ ví dụ thay vì học quy luật.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bin_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao kNN cần chuẩn hóa?",
            "options": [
              {
                "id": "a",
                "text": "Để chạy được trên điện thoại"
              },
              {
                "id": "b",
                "text": "Vì máy không đọc số lớn"
              },
              {
                "id": "c",
                "text": "Để giấu dữ liệu khách"
              },
              {
                "id": "d",
                "text": "Vì cột có đơn vị lớn sẽ lấn át khoảng cách"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "kNN đo khoảng cách; chênh vài trăm nghìn đồng sẽ át chênh vài lần khiếu nại.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bin_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Trong 500 khách phần thi có 50 người rời đi. Đoán \"ai cũng ở lại\" đúng bao nhiêu phần trăm?",
            "options": [
              {
                "id": "a",
                "text": "50%"
              },
              {
                "id": "b",
                "text": "10%"
              },
              {
                "id": "c",
                "text": "90%"
              },
              {
                "id": "d",
                "text": "95%"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "450 / 500 = 90%, nhưng không tìm được ai cần giữ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bin_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "1.000 hóa đơn: 100 có bút, 200 có vở, 60 có cả hai. Độ nâng của \"bút thì vở\" là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "3"
              },
              {
                "id": "b",
                "text": "0,6"
              },
              {
                "id": "c",
                "text": "0,3"
              },
              {
                "id": "d",
                "text": "2"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Độ tin cậy 60 / 100 = 60%; bình thường 200 / 1.000 = 20%; 60 / 20 = 3.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bin_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Mạng nơ-ron đúng 86,7%, cây ba tầng đúng 83% trên 300 khách. Quản lý cửa hàng cần hiểu lý do từng trường hợp. Chọn thế nào là hợp lý?",
            "options": [
              {
                "id": "a",
                "text": "Bắt buộc dùng mạng nơ-ron vì điểm cao hơn"
              },
              {
                "id": "b",
                "text": "Dùng cây, và ghi rõ đã đánh đổi khoảng 11 khách đoán đúng"
              },
              {
                "id": "c",
                "text": "Bỏ cả hai"
              },
              {
                "id": "d",
                "text": "Trộn ngẫu nhiên hai kết quả"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "3,7% của 300 là khoảng 11 khách. Đổi lại, người dùng hiểu và góp ý được cho mô hình.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i04_spark",
      "moduleId": "bin_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Spark: kho dữ liệu và OLAP trên nhiều máy",
      "summary": "Vì sao chia việc cho nhiều máy, driver và executor, tính lười, và chạy lại phép cuộn lên bằng Spark SQL.",
      "externalUrl": "https://www.youtube.com/watch?v=nKRwjXRs4mY",
      "contentText": "> Câu hỏi của bài: **một máy đọc hết 1 TB mất hơn một giờ. Làm sao có kết quả trong vài phút?**\n\nHọc xong bài này, bạn giải thích Spark chia việc thế nào, đọc một chương trình PySpark ngắn và biết khi nào không cần Spark *(CLO1, CLO2)*.\n\n## 1. Chia để đọc\n\n**Apache Spark** là công cụ mã nguồn mở xử lý dữ liệu trên nhiều máy cùng lúc. Bản mới nhất khi soạn bài là 4.3.0, phát hành ngày 30 tháng 10 năm 2026. Hãy nghĩ tới việc đếm sách trong một thư viện mười tầng: một người đếm hết một ngày, mười người mỗi người một tầng thì hết chưa tới hai giờ, cộng thêm ít phút để cộng mười con số.\n\n| Vai | Trong thư viện | Trong Spark |\n| :--- | :--- | :--- |\n| **Driver** | Người chia việc và cộng kết quả | Chương trình chính của bạn |\n| **Executor** | Người đếm từng tầng | Tiến trình chạy trên các máy |\n| **Partition** | Một tầng sách | Một phần dữ liệu |\n| **Shuffle** | Chuyển sách giữa các tầng | Đổi dữ liệu giữa các máy, bước chậm nhất |\n\n> [!EXAMPLE] Ví dụ 1: Bao nhiêu máy thì vừa?\n> **Một máy:** 1 TB là 1.000.000 MB, đọc 200 MB mỗi giây: 5.000 giây, khoảng 83 phút.\n>\n> **50 máy:** 5.000 / 50 = 100 giây, cộng giả sử 40 giây chia việc và gom kết quả: 140 giây.\n>\n> **Với tệp 1 MB:** đọc mất 0,005 giây, nhưng vẫn tốn thời gian khởi động và chia việc. Một máy thắng tuyệt đối.\n>\n> **Rút ra:** Spark đáng dùng khi thời gian đọc lớn hơn nhiều so với thời gian điều phối.\n\n## 2. Cùng câu hỏi OLAP, viết bằng Spark\n\nĐoạn mã dưới đây chạy được trên một máy tính cá nhân (`local[2]` nghĩa là dùng 2 lõi). Muốn chạy trên 50 máy, ta đổi nơi chạy, còn phần còn lại giữ nguyên.\n\n```python\nfrom pyspark.sql import SparkSession\nspark = SparkSession.builder.master('local[2]').getOrCreate()\nfor name in ('sales', 'products', 'stores'):\n    t = spark.read.csv(name + '.csv', header=True, inferSchema=True)\n    t.createOrReplaceTempView(name)\nresult = spark.sql('''\n    SELECT region, store,\n           CAST(ROUND(SUM(qty * unit_price * (1 - discount))) AS INT) AS revenue\n    FROM sales JOIN stores USING (store_id)\n    WHERE YEAR(date) = 2026\n    GROUP BY ROLLUP (region, store)\n    ORDER BY region NULLS LAST, store NULLS LAST''')\nresult.show()\n```\n\n```text\n+-------+-------+-------+\n| region|  store|revenue|\n+-------+-------+-------+\n|Central|Da Nang| 261309|\n|Central|   NULL| 261309|\n| Online| Online| 419458|\n| Online|   NULL| 419458|\n|  South|Can Tho| 195000|\n|  South|Sai Gon| 384178|\n|  South|Thu Duc| 263628|\n|  South|   NULL| 842805|\n|   NULL|   NULL|1523573|\n+-------+-------+-------+\n```\n\nKết quả trùng với bảng ở Bài 2.5 (chỗ `NULL` là dòng tổng; tổng miền Nam lệch 1 do làm tròn). Có một điều thú vị: Spark không tính gì cho đến lệnh `show()`. Nó **tính lười**: ghi lại kế hoạch, sắp xếp cho gọn, chỉ đọc cột cần dùng rồi mới chạy.\n\n> [!TIP] Lọc trước, nối sau\n> Bớt dòng và bớt cột càng sớm thì càng ít dữ liệu phải chuyển giữa các máy. Spark tự làm một phần, nhưng câu lệnh viết gọn vẫn giúp nhiều.\n\n> [!WARNING] Lỗi hay gặp\n> Gọi `toPandas()` hoặc `collect()` trên bảng một tỷ dòng. Mọi dữ liệu dồn về một máy và chương trình sập. Hãy gộp trước, chỉ lấy về bảng nhỏ.\n\n> Nguồn: [Tài liệu Spark 4.3: tổng quan chạy trên cụm máy (tiếng Anh)](https://spark.apache.org/docs/latest/cluster-overview.html); [Spark năm 2026, Databricks (tiếng Anh)](https://answers.databricks.com/apache-spark-2026)",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i04_dtree",
      "moduleId": "bin_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Cây quyết định: hai mươi câu hỏi cho khách hàng",
      "summary": "Cây chọn câu hỏi bằng độ lẫn Gini, cây ba tầng chạy bằng Spark và cách đọc thành luật cho cửa hàng.",
      "externalUrl": "https://www.youtube.com/watch?v=_L39rN6gz7Y",
      "contentText": "> Câu hỏi của bài: **nếu chỉ được hỏi ba câu, bạn hỏi gì để biết khách có sắp bỏ đi không?**\n\nHọc xong bài này, bạn tính độ lẫn Gini của một câu hỏi, đọc cây quyết định và viết lại thành luật *(CLO1, CLO2)*.\n\n## 1. Câu hỏi tốt làm nhóm bớt lẫn\n\nCây quyết định thử mọi câu hỏi dạng \"cột này có lớn hơn số kia không\" và chọn câu làm hai nhánh **thuần** nhất. Độ lẫn hay dùng là **Gini**: 1 trừ tổng bình phương các tỷ lệ. Nhóm toàn một loại có Gini 0; nhóm nửa nửa có Gini 0,5.\n\n> [!EXAMPLE] Ví dụ 2: Chấm điểm một câu hỏi\n> **Trước khi hỏi:** 100 khách, 27 người rời đi. Gini = 1 - 0,27 × 0,27 - 0,73 × 0,73 = 0,394.\n>\n> **Hỏi:** \"Vắng quá 108 ngày?\". Có: 20 người, 15 rời đi, Gini 0,375. Không: 80 người, 12 rời đi, Gini 0,255.\n>\n> **Sau khi hỏi:** 0,2 × 0,375 + 0,8 × 0,255 = 0,279. Giảm được 0,115.\n>\n> **Rút ra:** máy tính con số này cho mọi câu hỏi có thể có và lấy câu giảm nhiều nhất. Sau đó lặp lại trong từng nhánh. (Số trong ví dụ đã làm tròn cho dễ tính.)\n\n## 2. Cây ba tầng bằng Spark\n\n```python\nfrom pyspark.sql import SparkSession\nfrom pyspark.ml import Pipeline\nfrom pyspark.ml.classification import DecisionTreeClassifier\nfrom pyspark.ml.feature import VectorAssembler\nspark = SparkSession.builder.master('local[2]').getOrCreate()\nc = spark.read.csv('customers.csv', header=True, inferSchema=True)\ncols = ['uses_app', 'visits', 'spend', 'recency', 'complaints', 'late_orders']\ntrain, test = c.randomSplit([0.75, 0.25], seed=7)\nsteps = [VectorAssembler(inputCols=cols, outputCol='features'),\n         DecisionTreeClassifier(labelCol='churned', maxDepth=3, seed=1)]\nmodel = Pipeline(stages=steps).fit(train)\nrules = model.stages[-1].toDebugString\nfor i, name in enumerate(cols):\n    rules = rules.replace(f'feature {i}', name)\nprint('\\n'.join(rules.split('\\n')[1:-1]))\nmodel.transform(test).groupBy('churned', 'prediction').count() \\\n     .orderBy('churned', 'prediction').show()\n```\n\n```text\n  If (recency <= 72.5)\n   If (complaints <= 0.5)\n    Predict: 0.0\n   Else (complaints > 0.5)\n    If (late_orders <= 0.5)\n     Predict: 0.0\n    Else (late_orders > 0.5)\n     Predict: 1.0\n  Else (recency > 72.5)\n   If (recency <= 108.5)\n    If (spend <= 440.0)\n     Predict: 1.0\n    Else (spend > 440.0)\n     Predict: 0.0\n   Else (recency > 108.5)\n    Predict: 1.0\n+-------+----------+-----+\n|churned|prediction|count|\n+-------+----------+-----+\n|      0|       0.0|  203|\n|      0|       1.0|   42|\n|      1|       0.0|   20|\n|      1|       1.0|   52|\n+-------+----------+-----+\n```\n\nĐọc từ trên xuống: `recency` là số ngày khách chưa quay lại. Dự đoán 1,0 nghĩa là \"sẽ rời đi\". Trong 317 khách phần thi, cây tìm đúng 52 trong 72 người rời đi (72%) và báo nhầm 42 người.\n\n## 3. Từ cây đến luật cho cửa hàng\n\n1. Vắng trên 108 ngày: gọi hoặc nhắn hỏi thăm ngay.\n2. Vắng 73 đến 108 ngày và chi tiêu thấp (từ 440 nghìn đồng trở xuống): gửi phiếu ưu đãi.\n3. Vắng ngắn hơn nhưng **vừa** khiếu nại **vừa** từng nhận hàng trễ: quản lý xin lỗi trực tiếp. Hai chuyện cộng lại mới nguy hiểm.\n\nLuật thứ ba là món quà của khai phá dữ liệu: xem từng cột riêng lẻ thì khó thấy.\n\n> [!TIP] Đưa cây cho nhân viên quầy đọc\n> Hỏi: \"Có luật nào vô lý không?\". Họ thường chỉ ra ngay chỗ dữ liệu sai hoặc một nguyên nhân mà bảng không ghi.\n\n> [!WARNING] Lỗi hay gặp\n> Đọc luật thành nguyên nhân: \"vắng 108 ngày làm khách rời đi\". Vắng lâu là dấu hiệu, không phải nguyên nhân. Ép khách ghé một lần bằng quà tặng làm đẹp cột `recency` nhưng chưa chắc giữ được họ.\n\n> Nguồn: [Tài liệu Spark MLlib: phân loại và hồi quy (tiếng Anh)](https://spark.apache.org/docs/latest/ml-classification-regression.html)",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i04_svm",
      "moduleId": "bin_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: SVM: kẻ con đường rộng nhất giữa hai nhóm",
      "summary": "Biên, véc-tơ hỗ trợ, tham số phạt, đọc trọng số và so với cây quyết định trên cùng khách hàng.",
      "externalUrl": "https://www.youtube.com/watch?v=K1EcCjDD_q4",
      "contentText": "> Câu hỏi của bài: **có vô số đường thẳng tách hai nhóm khách. Đường nào đáng tin nhất?**\n\nHọc xong bài này, bạn giải thích ý tưởng biên rộng nhất, tính điểm SVM cho một khách và đọc trọng số *(CLO1, CLO2)*.\n\n## 1. Con đường rộng nhất\n\nHãy hình dung hai xóm nhà và bạn phải làm một con đường ngăn cách. Đường sát mép xóm này thì một căn nhà mới xây lệch chút là nằm sai phía. **Máy véc-tơ hỗ trợ (SVM)** chọn con đường **rộng nhất** có thể. Những căn nhà nằm ngay mép đường là **véc-tơ hỗ trợ**: chỉ chúng quyết định vị trí con đường, dời các nhà ở xa cũng không sao.\n\nNgoài đời hai xóm thường lẫn vào nhau. Khi đó SVM cho phép vài nhà nằm sai phía và phạt mỗi lỗi. Tham số `regParam` trong Spark điều chỉnh điều này: số càng lớn thì đường càng rộng và càng dễ tha lỗi.\n\n> [!EXAMPLE] Ví dụ 3: Khách này nằm bên nào?\n> **Công thức đã học (rút gọn còn ba cột):** điểm = 0,92 × số ngày vắng + 0,58 × khiếu nại - 0,25 × chi tiêu - 1,01, các cột đã chuẩn hóa.\n>\n> **Khách A:** vắng 1,5; khiếu nại 1,0; chi tiêu -0,8. Điểm = 1,38 + 0,58 + 0,20 - 1,01 = 1,15, lớn hơn 0: sẽ rời đi.\n>\n> **Khách B:** vắng 0,5; khiếu nại 0; chi tiêu 1,0. Điểm = 0,46 - 0,25 - 1,01 = -0,80: sẽ ở lại.\n>\n> **Rút ra:** dấu của điểm cho biết phía nào, độ lớn cho biết cách mép đường bao xa. Điểm này không phải là xác suất.\n\n## 2. Chạy bằng Spark\n\n```python\nfrom pyspark.sql import SparkSession\nfrom pyspark.ml import Pipeline\nfrom pyspark.ml.classification import LinearSVC\nfrom pyspark.ml.evaluation import BinaryClassificationEvaluator\nfrom pyspark.ml.feature import StandardScaler, VectorAssembler\nspark = SparkSession.builder.master('local[2]').getOrCreate()\nc = spark.read.csv('customers.csv', header=True, inferSchema=True)\ncols = ['uses_app', 'visits', 'spend', 'recency', 'complaints', 'late_orders']\ntrain, test = c.randomSplit([0.75, 0.25], seed=7)\nsteps = [VectorAssembler(inputCols=cols, outputCol='raw'),\n         StandardScaler(inputCol='raw', outputCol='features', withMean=True),\n         LinearSVC(labelCol='churned', regParam=0.01)]\nmodel = Pipeline(stages=steps).fit(train)\nfor name, w in zip(cols, model.stages[-1].coefficients):\n    print(f'{name:12} {w:6.2f}')\nresult = model.transform(test)\nresult.groupBy('churned', 'prediction').count().orderBy('churned', 'prediction').show()\nprint('AUC', round(BinaryClassificationEvaluator(labelCol='churned').evaluate(result), 3))\n```\n\n```text\nuses_app      -0.12\nvisits        -0.19\nspend         -0.25\nrecency        0.92\ncomplaints     0.58\nlate_orders    0.21\n+-------+----------+-----+\n|churned|prediction|count|\n+-------+----------+-----+\n|      0|       0.0|  231|\n|      0|       1.0|   14|\n|      1|       0.0|   27|\n|      1|       1.0|   45|\n+-------+----------+-----+\n\nAUC 0.895\n```\n\nTrọng số dương đẩy về phía rời đi, trọng số âm kéo về phía ở lại. Vắng lâu và khiếu nại đẩy mạnh nhất; mua nhiều, ghé nhiều và dùng ứng dụng kéo lại. Vì các cột đã chuẩn hóa, ta so được độ lớn của các trọng số với nhau.\n\n## 3. SVM hay cây?\n\n| | Cây ba tầng | SVM tuyến tính |\n| :--- | ---: | ---: |\n| Tìm đúng trong 72 người rời đi | 52 | 45 |\n| Báo nhầm | 42 | 14 |\n| AUC | 0,772 | 0,895 |\n\nSVM xếp hạng khách tốt hơn và ít báo nhầm hơn nhiều, nhưng bỏ sót thêm 7 người. Cây dễ kể lại thành luật. Nếu ranh giới cong, SVM có thể dùng **hàm nhân (kernel)** để uốn con đường; bản tuyến tính của Spark không có tính năng này, còn scikit-learn thì có.\n\n> [!TIP] Luôn chuẩn hóa trước khi dùng SVM\n> SVM đo khoảng cách đến con đường, nên cột có đơn vị lớn sẽ chiếm hết ảnh hưởng, giống kNN. Cây quyết định thì không cần.\n\n> [!WARNING] Lỗi hay gặp\n> Đọc điểm SVM 1,15 thành \"115% sẽ đi\". Muốn có xác suất, hãy dùng hồi quy logistic hoặc hiệu chỉnh thêm một bước.\n\n> Nguồn: [Tài liệu Spark MLlib: SVM tuyến tính (tiếng Anh)](https://spark.apache.org/docs/latest/ml-classification-regression.html)",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i04_cnn",
      "moduleId": "bin_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.4: CNN: dạy máy nhìn kệ hàng",
      "summary": "Phép tích chập tính bằng tay, gộp ô, vì sao CNN hiểu ảnh hơn, và Spark có vai trò gì ở đây.",
      "externalUrl": "https://www.youtube.com/watch?v=QzY57FaENXg",
      "contentText": "> Câu hỏi của bài: **với máy tính, ảnh chỉ là bảng số. Làm sao nó nhận ra kệ hàng đang trống?**\n\nHọc xong bài này, bạn tính một phép tích chập nhỏ, kể các lớp của CNN và đề xuất một việc dùng ảnh hợp lý cho cửa hàng *(CLO1, CLO2, CLO4)*.\n\n## 1. Cái kính lúp trượt trên ảnh\n\n**Mạng nơ-ron tích chập (CNN)** dùng một ô kính nhỏ, thường 3 × 3 số, trượt khắp ảnh. Tại mỗi chỗ, nó nhân từng cặp số rồi cộng lại. Ô kính nào hợp với nét nào thì ra số lớn ở đúng chỗ có nét ấy.\n\n> [!EXAMPLE] Ví dụ 4: Tìm mép dọc của một cuốn sách\n> **Ảnh:** mỗi hàng là 0, 0, 0, 9, 9, 9: bên trái tối, bên phải sáng.\n>\n> **Ô kính:** ba hàng giống nhau: -1, 0, 1.\n>\n> **Đặt trên vùng toàn tối:** mỗi hàng 0 × (-1) + 0 × 0 + 0 × 1 = 0. Tổng 0.\n>\n> **Đặt lên mép:** mỗi hàng 0 × (-1) + 0 × 0 + 9 × 1 = 9. Ba hàng cộng lại 27.\n>\n> **Rút ra:** kết quả của cả hàng là 0, 27, 27, 0: số lớn hiện đúng chỗ có mép. Trong CNN, người ta không viết sẵn các ô kính; máy tự học ra chúng.\n\n## 2. Các lớp nối nhau\n\n1. **Tích chập:** nhiều ô kính tìm nét dọc, nét ngang, góc, chấm.\n2. **Gộp (pooling):** mỗi ô 2 × 2 chỉ giữ số lớn nhất. Ảnh nhỏ lại, và vật xê dịch chút ít vẫn được nhận ra.\n3. **Lặp lại** vài lần: từ nét, thành hình, thành vật.\n4. **Lớp cuối** quyết định: \"kệ trống\" hay \"kệ đầy\".\n\nThử một việc nhỏ để thấy ích lợi. Ta lấy 1.797 ảnh chữ số viết tay 8 × 8 có sẵn trong scikit-learn, cho máy học theo hai cách: nhìn thẳng từng điểm ảnh, hoặc nhìn qua tích chập và gộp (dùng bốn ô kính viết sẵn, chưa phải CNN đầy đủ). Rồi ta đẩy mọi ảnh thi sang phải đúng một điểm ảnh.\n\n| Cách nhìn | Ảnh thi bình thường | Ảnh thi bị đẩy 1 điểm |\n| :--- | ---: | ---: |\n| Từng điểm ảnh | 97,0% | 39,3% |\n| Qua tích chập và gộp | 98,5% | 69,4% |\n\nCách nhìn từng điểm sụp gần như hoàn toàn chỉ vì ảnh lệch một chút. Người chụp kệ hàng không bao giờ đứng đúng một chỗ, nên khả năng chịu xê dịch là điều sống còn.\n\n## 3. Spark ở đâu trong chuyện này?\n\nĐề cương xếp CNN vào chương Spark, nhưng thư viện học máy của Spark **không có sẵn CNN**; nó chỉ có mạng nhiều lớp thường. Người ta huấn luyện CNN bằng PyTorch hoặc TensorFlow. Spark làm hai việc quanh đó: chuẩn bị hàng triệu ảnh và nhãn trước khi học, rồi chia ảnh mới cho nhiều máy cùng chấm sau khi học xong.\n\n> [!TIP] Bắt đầu với 200 ảnh của chính mình\n> Lấy một mô hình đã học sẵn trên hàng triệu ảnh, rồi chỉnh thêm bằng 200 ảnh kệ hàng của bạn. Cách này gọi là **học chuyển giao** và thường rẻ hơn nhiều so với học từ đầu.\n\n> [!WARNING] Lỗi hay gặp\n> Đặt camera nhận diện khuôn mặt khách \"tiện thể\". Đếm kệ trống không cần khuôn mặt. Dữ liệu sinh trắc học thuộc loại nhạy cảm, luật siết chặt hơn nhiều.\n\n> Nguồn: [Tài liệu Spark MLlib, danh sách giải thuật có sẵn (tiếng Anh)](https://spark.apache.org/docs/latest/ml-classification-regression.html); phép thử chạy ngày 27 tháng 12 năm 2026.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i04_regress",
      "moduleId": "bin_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.5: Hồi quy: đoán doanh thu và đo hiệu quả quảng cáo",
      "summary": "Phương trình đọc được, giữ các yếu tố khác không đổi, khoảng tin cậy và dùng sai số làm chuông báo.",
      "externalUrl": "https://www.youtube.com/watch?v=3bvM3NyMiE0",
      "contentText": "> Câu hỏi của bài: **chi thêm 1 triệu đồng quảng cáo thì doanh thu tăng bao nhiêu, và có lời không?**\n\nHọc xong bài này, bạn đọc hệ số hồi quy, kiểm quảng cáo có đáng tiền và dùng phần dư để phát hiện bất thường *(CLO1, CLO2)*.\n\n## 1. Phương trình của một cửa hàng\n\n**Hồi quy tuyến tính** cộng các tác động lại: mỗi yếu tố góp một phần. Dữ liệu gồm 115 dòng: 5 nơi bán × 23 tháng, với chi quảng cáo từng tháng (`ads.csv`, nghìn đồng). Mô hình học trên 100 dòng đầu (đến tháng 8 năm 2026) và thi trên 15 dòng cuối, vì với thời gian ta không được học từ tương lai.\n\n```python\nfrom pyspark.sql import SparkSession, functions as F\nfrom pyspark.ml.feature import VectorAssembler\nfrom pyspark.ml.regression import LinearRegression\nspark = SparkSession.builder.master('local[2]').getOrCreate()\nsales = spark.read.csv('sales.csv', header=True, inferSchema=True)\nads = spark.read.csv('ads.csv', header=True)\nm = (sales.withColumn('month', F.date_format('date', 'yyyy-MM'))\n     .groupBy('month', 'store_id')\n     .agg(F.sum(F.expr('qty * unit_price * (1 - discount)')).alias('revenue'))\n     .join(ads, ['month', 'store_id'])\n     .withColumn('ad_spend', F.col('ad_spend').cast('int'))\n     .withColumn('school', F.substring('month', 6, 2).isin('08', '09').cast('int'))\n     .withColumn('holiday', F.substring('month', 6, 2).isin('12', '01').cast('int')))\nfor s in ('S2', 'S3', 'S4', 'S5'):\n    m = m.withColumn(s, (F.col('store_id') == s).cast('int'))\ncols = ['ad_spend', 'school', 'holiday', 'S2', 'S3', 'S4', 'S5']\nm = VectorAssembler(inputCols=cols, outputCol='features').transform(m)\nmodel = LinearRegression(labelCol='revenue').fit(m.filter(\"month < '2026-09'\"))\nprint('intercept', round(model.intercept))\nfor name, b in zip(cols, model.coefficients):\n    print(f'{name:9} {b:9.2f}')\ncheck = model.evaluate(m.filter(\"month >= '2026-09'\"))\nprint('R2 learn', round(model.summary.r2, 2), ' test', round(check.r2, 2))\nprint('mean error, learn', round(model.summary.meanAbsoluteError),\n      ' test', round(check.meanAbsoluteError))\n```\n\n```text\nintercept 27286\nad_spend       3.65\nschool     10379.72\nholiday     9027.09\nS2        -11428.54\nS3        -12173.37\nS4        -19160.42\nS5         -6075.96\nR2 learn 0.7  test 0.58\nmean error, learn 4021  test 5747\n```\n\nĐọc bảng (nghìn đồng mỗi tháng): cửa hàng gốc là Sài Gòn (S1), nền 27.286. Mùa tựu trường cộng 10.380; tháng 12 và tháng 1 cộng 9.027. Thủ Đức, Đà Nẵng, Cần Thơ và Online thấp hơn Sài Gòn những khoản tương ứng, khi các yếu tố khác bằng nhau.\n\n> [!EXAMPLE] Ví dụ 5: Quảng cáo có lời không?\n> **Hệ số:** 3,65. Thêm 1.000 đồng quảng cáo đi cùng thêm khoảng 3.650 đồng doanh thu.\n>\n> **Lãi gộp:** tỷ lệ lãi gộp của chuỗi là 34,5%, nên 3.650 × 34,5% = 1.259 đồng, lớn hơn 1.000. Có lời, nhưng mỏng.\n>\n> **Độ chắc:** khoảng tin cậy 95% của hệ số là 2,3 đến 5,0, trong khi điểm hòa vốn là 1 / 0,345 = 2,9. Dữ liệu chưa loại trừ khả năng lỗ.\n>\n> **Rút ra:** đừng tăng gấp đôi ngân sách. Hãy thử: hai tháng tăng quảng cáo ở hai cửa hàng chọn ngẫu nhiên rồi đo lại.\n\n## 2. Sai số cũng là tin tức\n\nTrên ba tháng thi, mô hình sai trung bình 5.747 nghìn đồng mỗi cửa hàng mỗi tháng. Hai cách lười sai nhiều hơn: lấy số cùng tháng năm trước sai 6.662, lấy trung bình của cửa hàng sai 7.391. Mô hình có ích, dù còn thô.\n\n| Đà Nẵng | Mô hình đoán | Thực tế | Chênh |\n| :--- | ---: | ---: | ---: |\n| Tháng 9 năm 2026 | 32,8 | 22,1 | -10,7 |\n| Tháng 10 năm 2026 | 24,2 | 16,0 | -8,2 |\n| Tháng 11 năm 2026 | 18,8 | 9,8 | -9,0 |\n\nĐơn vị: triệu đồng. Ba tháng liền thấp hơn dự đoán 8 đến 11 triệu là một **chuông báo**: có điều gì đó mô hình chưa biết. Đây chính là chuyện quầy văn phòng phẩm ở Bài 2.5, lần này do máy tự phát hiện mà không cần ai khoan xuống.\n\n> [!TIP] Dùng dự báo làm mốc cho dashboard\n> Thay vì tô đỏ khi thấp hơn tháng trước, hãy tô đỏ khi thấp hơn dự báo quá hai lần sai số thường gặp. Tháng 10 sau mùa tựu trường sẽ thôi báo động giả.\n\n> [!WARNING] Lỗi hay gặp\n> Kết luận nhân quả từ hệ số. Nếu Lá Thông luôn tăng quảng cáo vào tháng đông khách, quảng cáo sẽ trông rất hiệu quả dù không làm gì. Thêm biến mùa vụ giúp bớt sai; thử nghiệm mới trả lời dứt khoát.\n\n> Nguồn: [Tài liệu Spark MLlib: hồi quy tuyến tính (tiếng Anh)](https://spark.apache.org/docs/latest/ml-classification-regression.html)",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i04_choose",
      "moduleId": "bin_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.6: Chọn mô hình bằng tiền và đưa điểm số vào BI",
      "summary": "Bảng nhầm lẫn, độ chính xác và độ bao phủ, chọn ngưỡng theo tiền lãi, và đường đưa điểm nguy cơ vào Power BI.",
      "externalUrl": "https://www.youtube.com/watch?v=RQiNbojL07Y",
      "contentText": "> Câu hỏi của bài: **gửi phiếu ưu đãi cho bao nhiêu khách thì lời nhất?**\n\nHọc xong bài này, bạn đọc bảng nhầm lẫn, tính lãi của từng ngưỡng và thiết kế bảng điểm đưa vào báo cáo BI *(CLO1, CLO2, CLO3, CLO4)*.\n\n## 1. Bảng nhầm lẫn\n\nLấy kết quả SVM ở Bài 4.3 trên 317 khách:\n\n| | Máy báo: rời đi | Máy báo: ở lại |\n| :--- | ---: | ---: |\n| Thật sự rời đi | 45 | 27 |\n| Thật sự ở lại | 14 | 231 |\n\n- **Độ chính xác của lời báo (precision):** 45 / (45 + 14) = 76%. Cứ 4 người được báo thì 3 người đúng.\n- **Độ bao phủ (recall):** 45 / (45 + 27) = 63%. Tìm được chưa tới hai phần ba số người rời đi.\n- **Tỷ lệ đúng chung (accuracy):** (45 + 231) / 317 = 87%, nghe đẹp nhưng che mất 27 người bị bỏ sót.\n\n## 2. Ngưỡng là quyết định kinh doanh\n\nHồi quy logistic cho mỗi khách một xác suất rời đi. Ta gửi phiếu cho người vượt **ngưỡng**. Giả định của chị Hà: mỗi phiếu tốn 30.000 đồng; trong số người sắp rời đi mà nhận phiếu, 30% ở lại; mỗi người ở lại mang về 400.000 đồng lãi gộp.\n\n```python\nfrom pyspark.sql import SparkSession, functions as F\nfrom pyspark.ml import Pipeline\nfrom pyspark.ml.classification import LogisticRegression\nfrom pyspark.ml.feature import VectorAssembler\nfrom pyspark.ml.functions import vector_to_array\nspark = SparkSession.builder.master('local[2]').getOrCreate()\nc = spark.read.csv('customers.csv', header=True, inferSchema=True)\ncols = ['uses_app', 'visits', 'spend', 'recency', 'complaints', 'late_orders']\ntrain, test = c.randomSplit([0.75, 0.25], seed=7)\nmodel = Pipeline(stages=[VectorAssembler(inputCols=cols, outputCol='features'),\n                         LogisticRegression(labelCol='churned')]).fit(train)\nscored = model.transform(test).withColumn('risk', vector_to_array('probability')[1])\nprint('cut-off  sent  leavers  profit (thousand VND)')\nfor cut in (0.0, 0.1, 0.2, 0.3, 0.4, 0.5, 0.6, 0.7):\n    s = scored.filter(F.col('risk') >= cut)\n    sent, left = s.count(), s.filter('churned = 1').count()\n    print(f'{cut:7} {sent:5} {left:8} {round(left * 0.3 * 400 - sent * 30):7}')\n```\n\n```text\ncut-off  sent  leavers  profit (thousand VND)\n    0.0   317       72    -870\n    0.1   169       67    2970\n    0.2   117       60    3690\n    0.3    93       56    3930\n    0.4    78       53    4020\n    0.5    62       47    3780\n    0.6    52       42    3480\n    0.7    37       32    2730\n```\n\n> [!EXAMPLE] Ví dụ 6: Đọc bảng lãi\n> **Gửi cho tất cả:** 317 phiếu tốn 9.510 nghìn; giữ được 72 × 30% khách, mang về 8.640. Lỗ 870 nghìn đồng.\n>\n> **Ngưỡng 0,4:** 78 phiếu, trong đó 53 người sắp rời đi. 53 × 0,3 × 400 - 78 × 30 = 4.020 nghìn đồng, cao nhất bảng.\n>\n> **Lý thuyết:** nên gửi khi xác suất × 0,3 × 400 lớn hơn 30, tức xác suất trên 0,25. Bảng cho thấy từ 0,2 đến 0,5 lãi khá gần nhau (3.690 đến 4.020).\n>\n> **Rút ra:** với 317 khách, đừng tranh cãi 0,3 hay 0,4. Điều chắc chắn là: gửi có chọn lọc thì lời, gửi đại trà thì lỗ. Con số 30% là giả định, phải kiểm bằng nhóm đối chứng.\n\n## 3. Đưa điểm số vào báo cáo\n\n1. Mỗi tháng, chương trình ghi ra một bảng nhỏ: `customer_id`, `risk`, `scored_on`.\n2. Power BI nạp bảng này như một bảng chiều bổ sung cho khách, nối qua `customer_id`.\n3. Quản lý cửa hàng thấy danh sách của riêng mình, xếp theo nguy cơ, kèm lý do dễ hiểu: \"vắng 95 ngày, có khiếu nại\".\n4. Người gọi khách ghi lại kết quả. Dữ liệu này nuôi lần học sau.\n\n> [!TIP] Giữ lại 10% không gửi\n> Chọn ngẫu nhiên 10% nhóm nguy cơ cao và không gửi gì. Sau ba tháng, so tỷ lệ ở lại của hai nhóm. Đó là cách duy nhất biết phiếu có tác dụng thật.\n\n> [!WARNING] Lỗi hay gặp\n> Hiện điểm nguy cơ cho khách hoặc cho mọi nhân viên xem. Điểm này là phỏng đoán về một con người. Chỉ người cần hành động mới được thấy, và khách có quyền biết dữ liệu của mình được dùng vào việc gì.\n\n> Nguồn: mã chạy bằng PySpark 4.3.0 ngày 27 tháng 12 năm 2026; kết quả của bạn có thể lệch vài khách nếu dùng phiên bản khác.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Một nhóm có 50 khách, 10 người rời đi. Tính Gini của nhóm.\n2. Mô hình báo 80 người sẽ rời đi, đúng 48. Thật ra có 60 người rời đi. Tính precision và recall.\n3. Hệ số quảng cáo là 2,5, tỷ lệ lãi gộp 30%. Có nên chi thêm không?\n\n> [!NOTE] Đáp án\n> Câu 1: 1 - 0,2 × 0,2 - 0,8 × 0,8 = 0,32. Câu 2: precision 48 / 80 = 60%, recall 48 / 60 = 80%. Câu 3: mỗi 1 đồng quảng cáo mang về 2,5 × 30% = 0,75 đồng lãi gộp, nên đang lỗ; chỉ tiếp tục nếu có lý do khác đo được, như khách mới quay lại nhiều lần.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i04_fc",
      "moduleId": "bin_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Spark và các mô hình (10 thẻ)",
      "summary": "Spark, cây, SVM, CNN, hồi quy và cách chọn.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "bin_fc04_1",
            "front": "Driver và executor",
            "back": "Driver chia việc và gom kết quả; executor làm việc trên từng phần dữ liệu"
          },
          {
            "id": "bin_fc04_2",
            "front": "Tính lười",
            "back": "Spark chỉ chạy khi có lệnh cần kết quả, ví dụ show()"
          },
          {
            "id": "bin_fc04_3",
            "front": "Shuffle",
            "back": "Chuyển dữ liệu giữa các máy; thường là bước chậm nhất"
          },
          {
            "id": "bin_fc04_4",
            "front": "Gini",
            "back": "1 trừ tổng bình phương các tỷ lệ; 0 là nhóm thuần"
          },
          {
            "id": "bin_fc04_5",
            "front": "Véc-tơ hỗ trợ",
            "back": "Các điểm sát biên, quyết định vị trí đường phân chia của SVM"
          },
          {
            "id": "bin_fc04_6",
            "front": "Tích chập",
            "back": "Trượt một ô số nhỏ trên ảnh, nhân rồi cộng để tìm nét"
          },
          {
            "id": "bin_fc04_7",
            "front": "Hệ số hồi quy",
            "back": "Kết quả thay đổi bao nhiêu khi yếu tố tăng 1 đơn vị, các yếu tố khác giữ nguyên"
          },
          {
            "id": "bin_fc04_8",
            "front": "Precision",
            "back": "Trong số được báo, bao nhiêu phần đúng"
          },
          {
            "id": "bin_fc04_9",
            "front": "Recall",
            "back": "Trong số thật sự có, tìm được bao nhiêu phần"
          },
          {
            "id": "bin_fc04_10",
            "front": "Ngưỡng tốt nhất",
            "back": "Ngưỡng cho lãi cao nhất, không phải ngưỡng cho accuracy cao nhất"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i04_quiz",
      "moduleId": "bin_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Spark và các mô hình (8 câu • 16 phút)",
      "summary": "Kiểm tra Spark, Gini, SVM, CNN, hồi quy và chọn ngưỡng.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 16,
        "questions": [
          {
            "id": "bin_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Spark hợp nhất với trường hợp nào?",
            "options": [
              {
                "id": "a",
                "text": "Bảng 500 dòng trong Excel"
              },
              {
                "id": "b",
                "text": "Viết báo cáo Word"
              },
              {
                "id": "c",
                "text": "Vài TB dữ liệu không vừa một máy"
              },
              {
                "id": "d",
                "text": "Một biểu đồ duy nhất"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Spark chia dữ liệu lớn cho nhiều máy; việc nhỏ chỉ thêm thời gian điều phối.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bin_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong SVM, điểm nào quyết định vị trí đường phân chia?",
            "options": [
              {
                "id": "a",
                "text": "Các điểm sát mép biên"
              },
              {
                "id": "b",
                "text": "Các điểm xa nhất"
              },
              {
                "id": "c",
                "text": "Điểm trung bình"
              },
              {
                "id": "d",
                "text": "Mọi điểm như nhau"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đó là các véc-tơ hỗ trợ; dời điểm ở xa không làm đổi đường.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bin_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Lớp gộp (pooling) trong CNN giúp điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Tăng độ phân giải ảnh"
              },
              {
                "id": "b",
                "text": "Thu nhỏ và chịu được xê dịch nhẹ"
              },
              {
                "id": "c",
                "text": "Xóa nhãn"
              },
              {
                "id": "d",
                "text": "Chuyển ảnh thành bảng khách hàng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giữ số lớn nhất trong mỗi ô nhỏ nên vật lệch chút ít vẫn cho kết quả gần giống.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bin_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Hệ số của \"mùa tựu trường\" là 10.380 (nghìn đồng). Cách hiểu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Tháng 8 luôn thu đúng 10.380"
              },
              {
                "id": "b",
                "text": "Quảng cáo tháng 8 tốn 10.380"
              },
              {
                "id": "c",
                "text": "Doanh thu tăng 10.380 lần"
              },
              {
                "id": "d",
                "text": "Khi các yếu tố khác như nhau, tháng tựu trường cao hơn khoảng 10.380"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Hệ số là phần cộng thêm so với mức nền, giữ nguyên các yếu tố còn lại.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bin_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Mô hình cho thấy khách vắng lâu dễ rời đi. Câu nào nói quá điều dữ liệu cho thấy?",
            "options": [
              {
                "id": "a",
                "text": "Vắng lâu là một dấu hiệu cảnh báo"
              },
              {
                "id": "b",
                "text": "Nên hỏi thăm khách vắng lâu"
              },
              {
                "id": "c",
                "text": "Cần tìm hiểu lý do vắng"
              },
              {
                "id": "d",
                "text": "Bắt khách ghé một lần là họ sẽ ở lại"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Dấu hiệu không phải nguyên nhân; muốn biết tác động phải thử nghiệm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bin_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Một nhóm có 40 khách, 20 người rời đi. Gini bằng bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "0,25"
              },
              {
                "id": "b",
                "text": "0"
              },
              {
                "id": "c",
                "text": "0,5"
              },
              {
                "id": "d",
                "text": "1"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "1 - 0,5 × 0,5 - 0,5 × 0,5 = 0,5, nhóm lẫn nhất có thể.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bin_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Máy báo 50 người, đúng 40; thật ra có 100 người rời đi. Precision và recall là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "80% và 40%"
              },
              {
                "id": "b",
                "text": "40% và 80%"
              },
              {
                "id": "c",
                "text": "50% và 40%"
              },
              {
                "id": "d",
                "text": "80% và 50%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Precision 40 / 50 = 80%; recall 40 / 100 = 40%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bin_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Phiếu tốn 20.000 đồng, 25% người sắp rời đi sẽ ở lại nhờ phiếu, mỗi người mang về 200.000 đồng lãi. Nên gửi khi xác suất rời đi trên bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "0,1"
              },
              {
                "id": "b",
                "text": "0,4"
              },
              {
                "id": "c",
                "text": "0,25"
              },
              {
                "id": "d",
                "text": "0,8"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Cần xác suất × 25% × 200.000 lớn hơn 20.000, tức xác suất trên 20.000 / 50.000 = 0,4.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 16,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i05_query",
      "moduleId": "bin_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Power Query: đưa dữ liệu vào và làm sạch bằng chuột",
      "summary": "Cài Power BI Desktop, nối tới tệp trên web, làm sạch sales_raw.csv bằng mười bước và ba con số để kiểm.",
      "externalUrl": "https://www.youtube.com/watch?v=wIGIbyv6TZ4",
      "contentText": "> Câu hỏi của bài: **làm sao để tháng sau tệp mới đến, bạn chỉ bấm một nút là sạch?**\n\nHọc xong bài này, bạn nạp dữ liệu từ web vào Power BI, ghi lại các bước làm sạch và kiểm kết quả với con số chuẩn *(CLO2, CLO3)*.\n\n## 1. Chuẩn bị\n\n- **Power BI Desktop miễn phí**, cài từ Microsoft Store (tự cập nhật) hoặc tệp tải về. Cần Windows 10 trở lên, RAM tối thiểu 2 GB, nên có 4 GB. Trang yêu cầu cập nhật tháng 10 năm 2026 không có bản cho macOS.\n- **Máy Mac hoặc máy yếu:** dùng phòng máy của trường, hoặc làm bản tương đương bằng PivotTable trong bảng tính. Mọi con số để đối chiếu vẫn như nhau.\n- **Dữ liệu:** bốn tệp chính và tệp bẩn nằm ở trang \"Bộ dữ liệu Lá Thông\" trong phần Tổng quan. Không cần tải về; Power BI đọc thẳng từ đường dẫn.\n\n## 2. Nạp tệp từ web\n\n1. Chọn **Home**, **Get data**, **Web**. Dán đường dẫn của `products.csv`, bấm **OK**.\n2. Nếu được hỏi cách đăng nhập, chọn **Anonymous** vì tệp mở cho mọi người.\n3. Bấm **Transform Data** thay vì **Load**. Cửa sổ Power Query mở ra.\n4. Lặp lại với `stores.csv`, `customers.csv`, `sales.csv`.\n\n**Bẫy dấu chấm và dấu phẩy.** Trên Windows cài kiểu Việt Nam, 0.05 có thể bị hiểu là 5 hoặc báo lỗi, vì dấu chấm ở ta là dấu ngăn hàng nghìn. Cách chắc nhất: bấm chuột phải tên cột, **Change Type**, **Using Locale**, chọn kiểu **Decimal Number** và ngôn ngữ **English (United States)**. Làm vậy với `discount`; với cột ngày cũng dùng Using Locale.\n\n## 3. Mười bước làm sạch sales_raw.csv\n\nTrước hết, xóa bước **Changed Type** mà Power Query tự thêm, để mọi cột còn là chữ.\n\n| Bước | Bấm gì | Sửa lỗi nào |\n| ---: | :--- | :--- |\n| 1 | Cột shop, bộ lọc, bỏ chọn TOTAL | Dòng tổng |\n| 2 | Chọn mọi cột, **Remove Rows**, **Remove Duplicates** | Dòng lặp |\n| 3 | Cột shop và product: **Format**, **Trim** | Dấu cách thừa |\n| 4 | Cột product: **Format**, **lowercase** | Chữ hoa lẫn lộn |\n| 5 | Cột price: **Replace Values**, k thành 000 | 35k |\n| 6 | Cột price: kiểu **Whole Number** | Chữ thành số |\n| 7 | Cột discount: ô trống thành 0%, rồi kiểu **Percentage** với Using Locale | Ô trống |\n| 8 | **Conditional Column**: nếu date có dấu / thì \"VN\", ngược lại \"ISO\" | Hai kiểu ngày |\n| 9 | **Custom Column** đọc ngày theo từng kiểu (công thức bên dưới) | Ngày bị đọc ngược |\n| 10 | Bỏ cột cũ, đặt tên các bước cho dễ hiểu | Người sau đọc được |\n\nCông thức ở bước 9, viết bằng ngôn ngữ M:\n\n```powerquery\nif [style] = \"VN\"\nthen Date.FromText([date], [Format = \"dd/MM/yyyy\", Culture = \"en-US\"])\nelse Date.FromText([date], [Format = \"yyyy-MM-dd\", Culture = \"en-US\"])\n```\n\nMỗi lần bấm, Power Query ghi một dòng ở khung **Applied Steps**. Tháng sau, chỉ cần đổi đường dẫn tệp và bấm **Refresh**; mười bước tự chạy lại.\n\n> [!EXAMPLE] Ví dụ 1: Ba con số để biết mình làm đúng\n> **Số dòng:** 70.\n>\n> **Tổng số lượng:** 117. Nếu ra 120, bạn quên bước 2; nếu ra 190, bạn quên cả bước 1 và bước 2.\n>\n> **Doanh thu:** 9.776.000 đồng. Nếu cao hơn, hãy xem lại cột discount.\n>\n> **Rút ra:** làm sạch xong mà chưa đối chiếu là chưa xong.\n\n> [!TIP] Tắt nạp những bảng chỉ dùng để trung chuyển\n> Bấm chuột phải tên truy vấn, bỏ chọn **Enable load**. Mô hình nhẹ hơn và người dùng không thấy bảng thừa.\n\n> [!WARNING] Lỗi hay gặp\n> Để Power Query tự đoán kiểu ngày cho tệp trộn hai kiểu. Nó đoán theo vài trăm dòng đầu và theo cài đặt máy; máy của bạn đúng, máy của thầy có thể sai.\n\n> Nguồn: [Microsoft Learn: yêu cầu cài Power BI Desktop (tiếng Anh)](https://learn.microsoft.com/en-us/power-bi/fundamentals/desktop-get-the-desktop); [các việc thường làm với truy vấn (tiếng Anh)](https://learn.microsoft.com/en-us/power-bi/transform-model/desktop-common-query-tasks)",
      "config": {},
      "estimatedMinutes": 60,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i05_model",
      "moduleId": "bin_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Dựng mô hình: nối bảng cho đúng chiều",
      "summary": "Bốn quan hệ một-nhiều, bảng ngày tự tạo, đánh dấu bảng ngày và dấu hiệu của quan hệ bị thiếu.",
      "externalUrl": "https://www.youtube.com/watch?v=1CgG0t59WcM",
      "contentText": "> Câu hỏi của bài: **vì sao biểu đồ hiện năm cửa hàng có doanh thu bằng nhau y hệt?**\n\nHọc xong bài này, bạn nối bốn bảng chiều với bảng bán hàng, tạo bảng ngày và phát hiện mô hình bị nối sai *(CLO2, CLO3)*.\n\n## 1. Bảng ngày của riêng mình\n\nBảng sales chỉ có những ngày bán được hàng. Để tính tháng, quý, cùng kỳ, Power BI cần một bảng có **mọi ngày liên tục**. Vào **Modeling**, **New table** và dán:\n\n```dax\nDates =\nADDCOLUMNS (\n    CALENDAR ( DATE ( 2025, 1, 1 ), DATE ( 2026, 12, 31 ) ),\n    \"Year\", YEAR ( [Date] ),\n    \"Quarter\", \"Q\" & QUARTER ( [Date] ),\n    \"Month\", MONTH ( [Date] ),\n    \"YearMonth\", FORMAT ( [Date], \"YYYY-MM\" )\n)\n```\n\nSau đó bấm chuột phải bảng Dates, chọn **Mark as date table**, cột Date. Theo tài liệu DAX, phải đánh dấu trước khi dùng các hàm thời gian. Bảng có 730 dòng.\n\n## 2. Bốn quan hệ\n\nMở **Model view**, kéo cột khóa từ bảng chiều sang bảng sales:\n\n| Một (chiều) | Nhiều (dữ kiện) | Hướng lọc |\n| :--- | :--- | :---: |\n| Dates[Date] | sales[date] | Một chiều |\n| products[product_id] | sales[product_id] | Một chiều |\n| stores[store_id] | sales[store_id] | Một chiều |\n| customers[customer_id] | sales[customer_id] | Một chiều |\n\nMũi tên đi từ chiều xuống dữ kiện: chọn \"Đà Nẵng\" ở bảng stores thì bảng sales tự lọc theo. Đừng bật lọc hai chiều chỉ vì \"cho chắc\"; nó làm mô hình chậm và cho kết quả khó hiểu.\n\n> [!EXAMPLE] Ví dụ 2: Dấu hiệu của một quan hệ bị thiếu\n> **Tình huống:** biểu đồ theo cửa hàng hiện năm cột bằng nhau, mỗi cột 3.054,1 triệu đồng.\n>\n> **Đọc con số:** 1.530,6 + 1.523,6 = 3.054,2, tức là toàn bộ doanh thu hai năm (lệch 0,1 do làm tròn). Mỗi cửa hàng đang nhận cả tổng.\n>\n> **Sửa:** nối stores với sales qua store_id. Tổng của năm cột phải bằng tổng chung.\n>\n> **Rút ra:** khi mọi nhóm có cùng một con số, nghi quan hệ trước, nghi công thức sau.\n\n## 3. Dọn mô hình cho người dùng\n\n- **Ẩn cột khóa** và cột kỹ thuật (store_id, line_id) khỏi khung Data.\n- **Đặt tên theo tiếng của người dùng:** \"Doanh thu\" chứ không phải \"rev_amt_net\".\n- **Tạo thứ bậc** Year, Quarter, YearMonth và region, store để khoan xuống bằng một cú bấm.\n- **Viết mô tả** cho từng con số quan trọng. Cả người lẫn Copilot đều đọc mô tả này.\n\n> [!TIP] Dùng một bảng kiểm tra\n> Tạo trang tên \"Kiểm tra\" với một bảng: năm, số đơn, doanh thu. So với sổ số chuẩn mỗi lần sửa mô hình. Ẩn trang này khi xuất bản.\n\n> [!WARNING] Lỗi hay gặp\n> Kéo cột ngày của bảng sales vào trục biểu đồ thay vì Dates[Date]. Ban đầu trông vẫn đúng, nhưng các hàm cùng kỳ ở Bài 5.4 sẽ trả về ô trống.\n\n> Nguồn: [Microsoft Learn: mô hình sao (tiếng Anh)](https://learn.microsoft.com/power-bi/guidance/star-schema); [hàm thời gian trong DAX (tiếng Anh)](https://learn.microsoft.com/en-us/dax/time-intelligence-functions-dax)",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i05_dax",
      "moduleId": "bin_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Measure DAX: viết công thức một lần, dùng khắp báo cáo",
      "summary": "Cột tính sẵn khác measure ra sao, SUMX, RELATED, DIVIDE, CALCULATE và ngữ cảnh lọc.",
      "externalUrl": "https://www.youtube.com/watch?v=iFEabYvCCLc",
      "contentText": "> Câu hỏi của bài: **tỷ lệ lãi của cả chuỗi có bằng trung bình tỷ lệ lãi của năm cửa hàng không?**\n\nHọc xong bài này, bạn viết sáu measure cơ bản, giải thích ngữ cảnh lọc và dùng CALCULATE để đổi ngữ cảnh *(CLO2, CLO3)*.\n\n## 1. Measure là câu hỏi, không phải con số\n\n**Cột tính sẵn** được tính một lần cho từng dòng rồi lưu lại. **Measure** không lưu gì; nó được tính ngay lúc bạn nhìn, cho đúng những dòng đang được lọc. Những bộ lọc đang có hiệu lực (slicer, hàng, cột của bảng) gọi chung là **ngữ cảnh lọc**. Cùng measure `Revenue`, ô \"Đà Nẵng, tháng 11\" và ô \"Tổng cộng\" cho hai số khác nhau vì ngữ cảnh khác nhau.\n\n## 2. Sáu measure đầu tiên\n\nBấm **New measure** cho từng công thức:\n\n```dax\nRevenue =\nSUMX ( sales, sales[qty] * sales[unit_price] * ( 1 - sales[discount] ) )\n\nCost =\nSUMX ( sales, sales[qty] * RELATED ( products[unit_cost] ) )\n\nProfit = [Revenue] - [Cost]\n\nMargin = DIVIDE ( [Profit], [Revenue] )\n\nOrders = DISTINCTCOUNT ( sales[order_id] )\n\nOrder value = DIVIDE ( [Revenue], [Orders] )\n```\n\n- `SUMX` đi từng dòng, nhân ba cột rồi cộng. `RELATED` sang bảng products lấy tiền hàng.\n- `DIVIDE` trả về ô trống khi mẫu số bằng 0, thay vì báo lỗi giữa cuộc họp.\n- `DISTINCTCOUNT` đếm hóa đơn, không đếm dòng: 2026 có 9.636 dòng nhưng chỉ 5.909 hóa đơn.\n\nĐối chiếu với năm 2026 (tính bằng Python từ cùng dữ liệu): doanh thu 1.523,6 triệu đồng, lãi gộp 526,1 triệu đồng, tỷ lệ lãi 34,5%, giá trị mỗi đơn 257,8 nghìn đồng.\n\n> [!EXAMPLE] Ví dụ 3: Đừng lấy trung bình của các tỷ lệ\n> **Tỷ lệ lãi năm 2026:** Cần Thơ 36,5%, Đà Nẵng 35,6%, Online 30,0%, Sài Gòn 36,4%, Thủ Đức 36,5%.\n>\n> **Trung bình cộng:** 35,0%.\n>\n> **Đúng:** 526,1 / 1.523,6 = 34,5%. Online lớn nhất mà lãi mỏng nhất, nên kéo tỷ lệ chung xuống.\n>\n> **Rút ra:** measure `Margin` tự làm đúng ở mọi mức vì nó chia lại từ tổng, không lấy trung bình.\n\n## 3. CALCULATE: đổi ngữ cảnh rồi mới tính\n\n```dax\nOnline revenue = CALCULATE ( [Revenue], stores[store] = \"Online\" )\n\nShare of chain =\nDIVIDE ( [Revenue], CALCULATE ( [Revenue], REMOVEFILTERS ( stores ) ) )\n```\n\n`CALCULATE` nhận một phép tính và một danh sách thay đổi bộ lọc. Dòng thứ nhất **đặt** cửa hàng là Online. Nếu cột đó đang có bộ lọc khác, bộ lọc mới ghi đè lên. Dòng thứ hai **gỡ** bộ lọc cửa hàng ở mẫu số để lấy tổng cả chuỗi, trong khi tử số vẫn theo từng cửa hàng.\n\nKiểm: năm 2026, dòng Online của `Share of chain` phải là 419,5 / 1.523,6 = 27,5%, và năm dòng cộng lại 100%.\n\n> [!TIP] Đặt tên ngắn, viết xuống dòng\n> Mỗi measure chỉ làm một việc, rồi ghép lại: `Margin` dùng `Profit`, `Profit` dùng `Revenue`. Sửa `Revenue` một chỗ là cả báo cáo đúng theo.\n\n> [!WARNING] Lỗi hay gặp\n> Kéo thẳng cột unit_price vào biểu đồ và để Power BI tự cộng. Tổng của các đơn giá không có nghĩa gì. Hãy ẩn cột này và chỉ cho người dùng thấy measure.\n\n> Nguồn: [Microsoft Learn: hàm CALCULATE (tiếng Anh)](https://learn.microsoft.com/en-us/dax/calculate-function-dax)",
      "config": {},
      "estimatedMinutes": 60,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i05_time",
      "moduleId": "bin_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.4: Tính theo thời gian: cùng kỳ, lũy kế và năm chưa hết",
      "summary": "SAMEPERIODLASTYEAR, TOTALYTD, sửa lỗi so 11 tháng với 12 tháng và trung bình trượt.",
      "externalUrl": "https://www.youtube.com/watch?v=C0-PmJI9DX4",
      "contentText": "> Câu hỏi của bài: **Power BI có tự biết năm 2026 mới có 11 tháng không?**\n\nHọc xong bài này, bạn viết measure cùng kỳ và lũy kế, và sửa được lỗi năm chưa hết *(CLO2, CLO3)*.\n\n## 1. Ba measure thời gian\n\n```dax\nRevenue LY =\nCALCULATE ( [Revenue], SAMEPERIODLASTYEAR ( Dates[Date] ) )\n\nGrowth = DIVIDE ( [Revenue] - [Revenue LY], [Revenue LY] )\n\nRevenue YTD = TOTALYTD ( [Revenue], Dates[Date] )\n```\n\n`SAMEPERIODLASTYEAR` lấy những ngày đang hiện rồi lùi đúng một năm. `TOTALYTD` cộng dồn từ đầu năm đến ngày cuối cùng đang hiện. Đặt YearMonth lên hàng, bạn phải thấy (triệu đồng):\n\n| Tháng | Revenue | Revenue LY | Growth |\n| :--- | ---: | ---: | ---: |\n| 2026-08 | 181,1 | 163,3 | 10,9% |\n| 2026-09 | 150,1 | 156,1 | -3,9% |\n| 2026-10 | 112,4 | 103,3 | 8,8% |\n| 2026-11 | 115,8 | 115,9 | -0,1% |\n\n## 2. Cái bẫy ở dòng tổng\n\n> [!EXAMPLE] Ví dụ 4: Từng tháng đúng, tổng năm sai\n> **Chuyện gì xảy ra:** ở dòng \"2026\", bảng Dates có đủ 365 ngày, kể cả tháng 12 chưa có số. Hàm lùi về và lấy trọn 12 tháng của năm 2025.\n>\n> **Kết quả sai:** 1.523,6 / 1.530,6, báo giảm 0,5%.\n>\n> **Kết quả đúng:** 1.523,6 / 1.385,9, tăng 9,9%.\n>\n> **Rút ra:** đây chính là câu chuyện mở đầu khóa học. Phần mềm không sai; nó trả lời đúng câu hỏi mà bạn không định hỏi.\n\nCách sửa: chỉ lấy những ngày đã có số liệu.\n\n```dax\nRevenue LY (same days) =\nVAR LastSale =\n    CALCULATE ( MAX ( sales[date] ), REMOVEFILTERS () )\nRETURN\n    CALCULATE (\n        [Revenue],\n        SAMEPERIODLASTYEAR (\n            CALCULATETABLE ( VALUES ( Dates[Date] ), Dates[Date] <= LastSale )\n        )\n    )\n```\n\n`LastSale` là ngày 30 tháng 11 năm 2026. Mọi ngày sau đó bị loại trước khi lùi một năm. Thay `Revenue LY` bằng measure mới trong `Growth`, dòng tổng sẽ ra 9,9%.\n\n## 3. Trung bình trượt: bớt nhiễu\n\nDoanh thu tháng nhảy lên xuống theo mùa. **Trung bình trượt ba tháng** làm đường êm hơn:\n\n```dax\nRevenue 3M avg =\nDIVIDE (\n    CALCULATE (\n        [Revenue],\n        DATESINPERIOD ( Dates[Date], MAX ( Dates[Date] ), -3, MONTH )\n    ),\n    3\n)\n```\n\nỞ tháng 11 năm 2026: (150,1 + 112,4 + 115,8) / 3 = 126,1 triệu đồng. Đường này trễ hơn thực tế, nên dùng để thấy xu hướng, đừng dùng để báo động.\n\n> [!TIP] Ghi \"đến ngày\" ngay trên báo cáo\n> Tạo một thẻ hiện `MAX(sales[date])`. Người đọc biết ngay số liệu dừng ở đâu và không so nhầm.\n\n> [!WARNING] Lỗi hay gặp\n> So tháng Tết với cùng tháng năm trước mà quên Tết đổi ngày. Tết rơi vào tháng 1 hoặc tháng 2 dương lịch. Hãy gộp hai tháng đó lại khi so.\n\n> Nguồn: [Microsoft Learn: hàm SAMEPERIODLASTYEAR (tiếng Anh)](https://learn.microsoft.com/en-us/dax/sameperiodlastyear-function-dax)",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i05_charts",
      "moduleId": "bin_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.5: Chọn biểu đồ: hỏi gì vẽ nấy",
      "summary": "Bảng chọn biểu đồ theo sáu loại câu hỏi, trục bị cắt, màu sắc và ba lỗi làm người xem hiểu sai.",
      "externalUrl": "https://www.youtube.com/watch?v=5jrsrSDEMxE",
      "contentText": "> Câu hỏi của bài: **cùng hai con số, sao biểu đồ này trông tăng 10% còn biểu đồ kia trông tăng gấp ba?**\n\nHọc xong bài này, bạn chọn biểu đồ theo câu hỏi, giữ trục trung thực và dùng màu có chủ đích *(CLO1, CLO3)*.\n\n## 1. Sáu câu hỏi, sáu lựa chọn\n\n| Câu hỏi | Nên dùng | Tránh | Ví dụ ở Lá Thông |\n| :--- | :--- | :--- | :--- |\n| Ai hơn ai? | Cột ngang, xếp giảm dần | Bánh tròn nhiều miếng | Doanh thu năm nơi bán |\n| Thay đổi theo thời gian? | Đường | Cột 3D | Doanh thu 23 tháng |\n| Phần trong tổng? | Cột chồng 100%, bánh tròn 2 đến 3 miếng | Hai bánh tròn đặt cạnh nhau | Tỷ trọng online |\n| Hai con số có liên quan? | Điểm phân tán | Hai trục dọc khác thang | Quảng cáo và doanh thu |\n| Đạt mục tiêu chưa? | Thẻ số kèm mục tiêu, thanh đạn | Đồng hồ tốc độ | Doanh thu so kế hoạch |\n| Chính xác bao nhiêu? | Bảng, có tô nền | Biểu đồ dày nhãn số | Bảng gửi kế toán |\n\nTrang hướng dẫn của Microsoft cũng khuyên: cột và thanh tốt hơn khi so sánh giá trị, bánh tròn chỉ hợp khi có dưới tám nhóm, và tránh biểu đồ 3D.\n\n## 2. Trục bị cắt: nói thật thành nói dối\n\n> [!EXAMPLE] Ví dụ 5: Tăng 10% trông như gấp 2,6 lần\n> **Số thật:** 1.385,9 và 1.523,6 triệu đồng, tăng 9,9%.\n>\n> **Trục bắt đầu từ 1.300:** cột thứ nhất cao 85,9, cột thứ hai cao 223,6. Tỷ lệ chiều cao 223,6 / 85,9 = 2,6.\n>\n> **Trục bắt đầu từ 0:** tỷ lệ chiều cao đúng bằng 1,099.\n>\n> **Rút ra:** biểu đồ **cột** phải bắt đầu từ 0, vì mắt đọc chiều dài. Biểu đồ **đường** có thể không, vì mắt đọc độ dốc, nhưng phải ghi rõ trục.\n\n## 3. Màu là để chỉ, không để trang trí\n\n- **Một màu nhấn.** Mọi cột màu xám, riêng Đà Nẵng màu cam. Người xem biết nhìn vào đâu.\n- **Một nghĩa cho mỗi màu** trên toàn báo cáo: đã dùng xanh cho Online thì đừng dùng xanh cho \"Sách\".\n- **Không chỉ dựa vào đỏ và xanh lá.** Một số người không phân biệt được hai màu này; hãy thêm mũi tên hoặc chữ.\n- **Tiêu đề nói kết luận:** \"Đà Nẵng giảm 18% từ tháng 7\" thay cho \"Doanh thu theo tháng\".\n\n> [!TIP] Phép thử năm giây\n> Cho một người chưa biết gì xem biểu đồ năm giây rồi che lại. Hỏi: \"Bạn nhớ điều gì?\". Nếu họ nhớ màu đẹp chứ không nhớ kết luận, hãy vẽ lại.\n\n> [!WARNING] Lỗi hay gặp\n> Hai trục dọc trên một hình để \"cho thấy liên quan\". Chỉ cần đổi thang đo là hai đường nào cũng chạy sát nhau. Hãy tách thành hai hình, hoặc vẽ điểm phân tán.\n\n> Nguồn: [Microsoft Learn: mẹo thiết kế dashboard (tiếng Anh)](https://learn.microsoft.com/en-us/power-bi/create-reports/service-dashboards-design-tips)",
      "config": {},
      "estimatedMinutes": 45,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i05_interact",
      "moduleId": "bin_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.6: Báo cáo tương tác: để người xem tự hỏi tiếp",
      "summary": "Slicer, khoan xuống, khoan ngang sang trang chi tiết, chú thích và dấu trang; bốn trang cho báo cáo Lá Thông.",
      "externalUrl": "https://www.youtube.com/watch?v=6oVjwSnRqvs",
      "contentText": "> Câu hỏi của bài: **chị Hà thấy Đà Nẵng đỏ. Làm sao chị tự tìm ra nguyên nhân mà không phải gọi Nam?**\n\nHọc xong bài này, bạn thêm bốn kiểu tương tác vào báo cáo và quyết định khi nào không nên thêm *(CLO2, CLO3)*.\n\n## 1. Bốn kiểu tương tác\n\n| Tính năng | Trả lời câu | Cách làm |\n| :--- | :--- | :--- |\n| **Slicer** | \"Chỉ cửa hàng tôi thì sao?\" | Thêm slicer với stores[store], đặt ở cùng một chỗ trên mọi trang |\n| **Drill-down** | \"Trong năm đó, tháng nào?\" | Dùng thứ bậc Year, Quarter, YearMonth; bấm mũi tên xuống |\n| **Drillthrough** | \"Cho tôi xem mọi thứ về Đà Nẵng\" | Tạo trang \"Chi tiết cửa hàng\", kéo stores[store] vào ô Drillthrough |\n| **Bookmark** | \"Đưa tôi về góc nhìn ban đầu\" | Lưu trạng thái trang thành dấu trang, gắn vào nút |\n\nVới drillthrough, Power BI tự thêm nút quay lại. Người xem bấm chuột phải vào cột Đà Nẵng, chọn **Drill through**, và trang chi tiết mở ra với bộ lọc sẵn. Trường dùng để khoan phải có mặt ở cả hai trang.\n\n## 2. Bốn trang của báo cáo Lá Thông\n\n1. **Tổng quan:** bốn thẻ số (doanh thu, tăng trưởng cùng số ngày, tỷ lệ lãi, giá trị đơn), một đường 23 tháng, một thanh ngang theo cửa hàng.\n2. **Cửa hàng và nhóm hàng:** bảng nhiệt tháng và cửa hàng, thanh ngang nhóm hàng.\n3. **Chi tiết cửa hàng:** trang drillthrough, hai năm đặt cạnh nhau theo nhóm và theo món.\n4. **Khách cần chăm sóc:** danh sách nguy cơ từ Chương 4, chỉ hiện mã khách.\n\n> [!EXAMPLE] Ví dụ 6: Ba cú bấm tới câu trả lời\n> **Bấm 1:** ở Tổng quan, chọn slicer \"tháng 7 đến tháng 11\". Đà Nẵng giảm 18,4%, thấp nhất.\n>\n> **Bấm 2:** chuột phải vào Đà Nẵng, drillthrough sang trang chi tiết.\n>\n> **Bấm 3:** bấm vào văn phòng phẩm. Cả bảy món đều giảm.\n>\n> **Rút ra:** mỗi trang nên trả lời một câu hỏi và mở đường cho câu tiếp theo. Quá bốn cú bấm là người bận sẽ bỏ cuộc.\n\n## 3. Cập nhật đáng biết\n\nBản tháng 12 năm 2026 thêm nút bấm để lọc và sắp xếp, cho chọn nhiều mục trong slicer bằng phím Shift, và cho đặt vị trí dòng tổng trong ma trận. Tính năng hỏi bằng lời Q&A sắp ngừng, nên đừng thiết kế trang nào dựa vào nó. Giao diện trong video có thể khác máy bạn; hãy tìm theo tên tính năng.\n\n> [!TIP] Ghi hướng dẫn ngay trên trang\n> Một dòng nhỏ: \"Bấm chuột phải vào cột để xem chi tiết cửa hàng\". Phần lớn người dùng không biết drillthrough tồn tại.\n\n> [!WARNING] Lỗi hay gặp\n> Mười slicer trên một trang. Người xem quên mình đã lọc gì rồi kết luận sai. Giữ tối đa ba, và luôn có nút \"Xóa bộ lọc\".\n\n> Nguồn: [Microsoft Learn: drillthrough (tiếng Anh)](https://learn.microsoft.com/en-us/power-bi/create-reports/desktop-drillthrough); [cập nhật tháng 12 năm 2026 (tiếng Anh)](https://community.fabric.microsoft.com/blog/fbc_pbiupdatesblog/power-bi-december-2026-feature-summary/5452242)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Viết measure tính doanh thu riêng của nhóm Toys và tỷ trọng của nhóm này trong tổng.\n2. Hai cửa hàng: A thu 200, lãi 60; B thu 800, lãi 160. Tính tỷ lệ lãi chung và so với trung bình của hai tỷ lệ.\n3. Chọn biểu đồ: (a) so doanh thu 24 món; (b) tỷ trọng online qua 23 tháng; (c) quảng cáo có đi cùng doanh thu không?\n\n> [!NOTE] Đáp án\n> Câu 1: `CALCULATE([Revenue], products[category] = \"Toys\")`, rồi `DIVIDE` cho `CALCULATE([Revenue], REMOVEFILTERS(products))`. Câu 2: 220 / 1.000 = 22%, còn trung bình của 30% và 20% là 25%, sai vì B lớn gấp bốn A. Câu 3: (a) thanh ngang xếp giảm dần; (b) đường; (c) điểm phân tán.",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i05_fc",
      "moduleId": "bin_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Power BI từ dữ liệu đến báo cáo (9 thẻ)",
      "summary": "Power Query, mô hình, DAX, thời gian, biểu đồ và tương tác.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "bin_fc05_1",
            "front": "Power Query",
            "back": "Nơi nạp và làm sạch dữ liệu; mỗi thao tác được ghi lại để chạy lại"
          },
          {
            "id": "bin_fc05_2",
            "front": "Measure",
            "back": "Công thức tính ngay khi nhìn, theo bộ lọc đang có"
          },
          {
            "id": "bin_fc05_3",
            "front": "Ngữ cảnh lọc",
            "back": "Tất cả bộ lọc đang tác động lên một ô: slicer, hàng, cột"
          },
          {
            "id": "bin_fc05_4",
            "front": "CALCULATE",
            "back": "Đổi ngữ cảnh lọc rồi tính"
          },
          {
            "id": "bin_fc05_5",
            "front": "DIVIDE",
            "back": "Phép chia an toàn, trả về ô trống khi mẫu số bằng 0"
          },
          {
            "id": "bin_fc05_6",
            "front": "Bảng ngày",
            "back": "Có mọi ngày liên tục, được đánh dấu, dùng cho hàm thời gian"
          },
          {
            "id": "bin_fc05_7",
            "front": "SAMEPERIODLASTYEAR",
            "back": "Lùi các ngày đang xét về một năm trước"
          },
          {
            "id": "bin_fc05_8",
            "front": "Drillthrough",
            "back": "Mở trang chi tiết đã lọc sẵn theo mục vừa bấm"
          },
          {
            "id": "bin_fc05_9",
            "front": "Trục của biểu đồ cột",
            "back": "Phải bắt đầu từ 0"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i05_quiz",
      "moduleId": "bin_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Power BI từ dữ liệu đến báo cáo (8 câu • 15 phút)",
      "summary": "Kiểm tra Power Query, quan hệ, DAX, cùng kỳ, chọn biểu đồ và tương tác.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "bin_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Công cụ nào trong Power BI dùng để làm sạch dữ liệu?",
            "options": [
              {
                "id": "a",
                "text": "DAX"
              },
              {
                "id": "b",
                "text": "Bookmark"
              },
              {
                "id": "c",
                "text": "Power Query"
              },
              {
                "id": "d",
                "text": "Slicer"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Power Query nạp và biến đổi; DAX tính toán; hai cái còn lại dùng cho tương tác.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "bin_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Hàm nào đổi ngữ cảnh lọc trước khi tính?",
            "options": [
              {
                "id": "a",
                "text": "CALCULATE"
              },
              {
                "id": "b",
                "text": "DISTINCTCOUNT"
              },
              {
                "id": "c",
                "text": "DIVIDE"
              },
              {
                "id": "d",
                "text": "RELATED"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "CALCULATE nhận thêm các bộ lọc mới hoặc gỡ bộ lọc cũ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "bin_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Biểu đồ theo cửa hàng hiện năm cột bằng nhau. Nguyên nhân thường gặp nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Các cửa hàng bán bằng nhau thật"
              },
              {
                "id": "b",
                "text": "Thiếu quan hệ giữa stores và sales"
              },
              {
                "id": "c",
                "text": "Màn hình quá nhỏ"
              },
              {
                "id": "d",
                "text": "Thiếu bảng khách"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Bộ lọc cửa hàng không tới được bảng bán hàng nên mỗi cột nhận cả tổng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "bin_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Muốn so doanh thu 12 cửa hàng cho dễ đọc nhất, nên dùng gì?",
            "options": [
              {
                "id": "a",
                "text": "Bánh tròn 12 miếng"
              },
              {
                "id": "b",
                "text": "Cột 3D"
              },
              {
                "id": "c",
                "text": "12 đồng hồ tốc độ"
              },
              {
                "id": "d",
                "text": "Thanh ngang xếp giảm dần"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mắt so độ dài trên cùng một trục chính xác hơn so góc hay diện tích.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "bin_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao Growth ở dòng tổng năm 2026 có thể sai dù từng tháng đều đúng?",
            "options": [
              {
                "id": "a",
                "text": "Vì DAX không cộng được"
              },
              {
                "id": "b",
                "text": "Vì thiếu slicer"
              },
              {
                "id": "c",
                "text": "Vì cột ngày là số"
              },
              {
                "id": "d",
                "text": "Vì nó so 11 tháng với đủ 12 tháng năm trước"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Bảng ngày có cả tháng 12 chưa có số liệu, nên hàm lùi về lấy trọn năm trước.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "bin_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "A thu 300, lãi 90; B thu 700, lãi 140. Tỷ lệ lãi chung là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "25%"
              },
              {
                "id": "b",
                "text": "30%"
              },
              {
                "id": "c",
                "text": "23%"
              },
              {
                "id": "d",
                "text": "20%"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "230 / 1.000 = 23%; trung bình của 30% và 20% là 25%, không đúng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "bin_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Cột 100 và cột 110 vẽ trên trục bắt đầu từ 90. Cột thứ hai trông cao gấp mấy lần cột thứ nhất?",
            "options": [
              {
                "id": "a",
                "text": "2 lần"
              },
              {
                "id": "b",
                "text": "1,1 lần"
              },
              {
                "id": "c",
                "text": "10 lần"
              },
              {
                "id": "d",
                "text": "1,5 lần"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chiều cao còn 10 và 20, nên trông gấp đôi dù chỉ tăng 10%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "bin_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Doanh thu tháng 9, 10, 11 là 150, 120, 90. Trung bình trượt ba tháng ở tháng 11 là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "90"
              },
              {
                "id": "b",
                "text": "120"
              },
              {
                "id": "c",
                "text": "105"
              },
              {
                "id": "d",
                "text": "360"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "(150 + 120 + 90) / 3 = 120. Đường trung bình trượt giảm chậm hơn thực tế.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i05_report",
      "moduleId": "bin_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, nhóm: Một báo cáo Power BI, một quyết định",
      "summary": "Tuần 5 đến 8: mô hình sao, sáu measure, báo cáo ba trang và thuyết trình 15 phút.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-0 (không dùng AI khi trình bày và trả lời câu hỏi).** Khi chuẩn bị, nhóm được dùng AI để nháp công thức DAX và kiểm tra chính tả, nhưng mọi con số phải do nhóm đối chiếu và mọi thành viên phải giải thích được từng measure. Trang chiếu cuối ghi rõ AI đã giúp việc gì.\n\n## Yêu cầu\n\nVẫn nhóm cũ, chuẩn bị từ tuần 5, trình bày ở tuần 8. Dựng và trình bày **một báo cáo Power BI giúp người xem ra một quyết định** *(CLO1, CLO2, CLO3)*:\n\n1. **Dữ liệu:** bốn bảng Lá Thông, hoặc một bộ dữ liệu mở khác có ít nhất 5.000 dòng và hai bảng chiều. Ghi nguồn và ngày tải.\n2. **Mô hình:** mô hình sao, bảng ngày đã đánh dấu, ít nhất sáu measure, trong đó một measure thời gian không mắc lỗi năm chưa hết (Bài 5.4).\n3. **Báo cáo ba trang:** tổng quan, phân tích, chi tiết. Có một slicer, một drillthrough và ngày dữ liệu.\n4. **Bằng chứng đúng:** một bảng so năm con số của báo cáo với cách tính thứ hai (bảng tính, SQL hoặc sổ số chuẩn).\n5. **Trình bày 15 phút, hỏi đáp 5 phút.** Mở bằng kết luận, bấm trực tiếp trên báo cáo, kết bằng việc cần quyết định. Mọi thành viên đều nói.\n\n**Sản phẩm:** tệp `.pbix`, bản PDF, tối đa 5 trang chiếu, bảng đối chiếu năm con số, bảng phân công. Thời lượng và số trang là gợi ý của khóa mở; tại trường, hãy theo quy định của giảng viên. Không có Windows thì dùng phòng máy, hoặc làm ba trang tương đương bằng bảng tính và ghi rõ công thức.\n\n> [!TIP] Tập với một người ngoài nhóm\n> Đưa chuột cho họ và chỉ hỏi: \"Bạn thấy gì, bạn sẽ bấm vào đâu?\". Chỗ họ dừng lại là chỗ báo cáo cần sửa.\n\n> [!WARNING] Trình diễn mà không có bản dự phòng\n> Máy chiếu hoặc mạng có thể hỏng. Luôn mang theo bản PDF và ảnh chụp ba bước bấm quan trọng.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Hình thức báo cáo và trang chiếu (CLO3)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Biểu đồ đúng loại, trục trung thực, màu có chủ đích, tiêu đề nói kết luận."
          },
          {
            "criterion": "Nội dung (CLO1, CLO2)",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Mô hình đúng, sáu measure, so cùng kỳ công bằng, năm con số được đối chiếu, có đề nghị cụ thể."
          },
          {
            "criterion": "Công cụ hỗ trợ (CLO2)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Slicer và drillthrough chạy được, có bản dự phòng."
          },
          {
            "criterion": "Kỹ năng trình bày và trả lời (CLO3)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Mở bằng kết luận, nói rõ, mọi thành viên đều nói và giải thích được measure."
          },
          {
            "criterion": "Thời gian (CLO3)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đúng 15 phút, chênh lệch không quá 1 phút."
          }
        ]
      },
      "estimatedMinutes": 420,
      "sortOrder": 8
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i06_kpi",
      "moduleId": "bin_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: KPI và bố cục dashboard: ít mà đủ",
      "summary": "Phiếu định nghĩa KPI, tách doanh thu thành số đơn và giá trị đơn, ngưỡng màu và bố cục một màn hình.",
      "externalUrl": "https://www.youtube.com/watch?v=mYpOSfqgTvY",
      "contentText": "> Câu hỏi của bài: **nếu chỉ được để năm con số trên màn hình của chị Hà, bạn chọn những số nào?**\n\nHọc xong bài này, bạn viết phiếu định nghĩa cho một KPI, tách KPI thành các phần điều khiển được và xếp dashboard trên một màn hình *(CLO1, CLO3)*.\n\n## 1. Một KPI phải có người chịu trách nhiệm\n\n**KPI** là con số gắn với một mục tiêu và một người. \"Doanh thu\" là số liệu; \"doanh thu tháng của cửa hàng Đà Nẵng, mục tiêu tăng 10% so với cùng kỳ, chị quản lý chịu trách nhiệm\" mới là KPI. Trước khi vẽ, hãy điền phiếu này:\n\n| Ô | Ví dụ: tỷ lệ lãi gộp |\n| :--- | :--- |\n| Trả lời câu hỏi nào? | Ta có đang giảm giá quá tay không? |\n| Công thức | Lãi gộp / doanh thu sau giảm giá |\n| Nguồn và nhịp cập nhật | Bảng sales, mỗi sáng |\n| Mục tiêu và ngưỡng | Trên 35% xanh, 33% đến 35% vàng, dưới 33% đỏ |\n| Người chịu trách nhiệm | Quản lý từng cửa hàng |\n| Đỏ thì làm gì? | Xem lại đơn giảm trên 15% trong tuần |\n\nTheo phiếu này, kênh Online (30,0%) đang đỏ. Ô cuối là ô quan trọng nhất: nếu không ai biết phải làm gì khi số đỏ, hãy bỏ số đó khỏi màn hình.\n\n## 2. Tách KPI để biết kéo cần nào\n\n> [!EXAMPLE] Ví dụ 1: Tăng 9,9% đến từ đâu?\n> **Công thức:** doanh thu = số đơn × giá trị mỗi đơn.\n>\n> **Số đơn (tháng 1 đến tháng 11):** 5.447 lên 5.909, tăng 8,5%.\n>\n> **Giá trị mỗi đơn:** 254,4 lên 257,8 nghìn đồng, tăng 1,3%.\n>\n> **Ghép lại:** 1,085 × 1,013 = 1,099.\n>\n> **Rút ra:** chuỗi lớn lên nhờ thêm đơn, gần như không nhờ đơn to hơn. Muốn tăng tiếp mà không giảm giá thêm, chỗ còn trống là bán kèm, đúng việc mà luật giỏ hàng ở Bài 3.5 gợi ý.\n\n## 3. Bố cục một màn hình\n\n1. **Góc trên bên trái:** con số quan trọng nhất, chữ to, kèm mục tiêu.\n2. **Hàng trên:** ba đến năm thẻ số, cùng kiểu, cùng kỳ so sánh.\n3. **Giữa:** một biểu đồ xu hướng và một biểu đồ xếp hạng.\n4. **Dưới cùng:** ngày dữ liệu, người phụ trách, đường dẫn tới trang chi tiết.\n\nHướng dẫn của Microsoft khuyên giữ câu chuyện trên một màn hình, không bắt cuộn, và đặt thông tin quan trọng nhất ở góc trên bên trái vì phần đông người đọc từ trái sang phải, từ trên xuống dưới.\n\n> [!TIP] Vẽ giấy trước\n> Mười phút phác thảo bằng bút chì với người sẽ dùng tiết kiệm nhiều giờ sửa trong phần mềm. Khi họ chỉ vào ô nào và nói \"tôi cần cái này để làm gì đó\", ô đó ở lại.\n\n> [!WARNING] Lỗi hay gặp\n> Đặt mục tiêu cho một con số rồi quên mặt trái. Nếu chỉ thưởng theo doanh thu, nhân viên sẽ giảm giá để đạt chỉ tiêu. Hãy đi kèm một con số giữ cân bằng, chẳng hạn tỷ lệ lãi.\n\n> Nguồn: [Microsoft Learn: mẹo thiết kế dashboard (tiếng Anh)](https://learn.microsoft.com/en-us/power-bi/create-reports/service-dashboards-design-tips)",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i06_share",
      "moduleId": "bin_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Xuất bản, phân quyền và chi phí thật của BI",
      "summary": "Từ tệp trên máy đến báo cáo chia sẻ, phân quyền theo dòng, bài toán Pro hay dung lượng, và vì sao báo cáo bị bỏ xó.",
      "externalUrl": "https://www.youtube.com/watch?v=MxU_FYSSnYU",
      "contentText": "> Câu hỏi của bài: **làm sao để quản lý Đà Nẵng chỉ thấy số của Đà Nẵng, mà vẫn dùng chung một báo cáo?**\n\nHọc xong bài này, bạn mô tả đường đi của một báo cáo, viết luật phân quyền theo dòng và tính chi phí cho một doanh nghiệp nhỏ *(CLO2, CLO4)*.\n\n## 1. Từ máy của Nam đến điện thoại của chị Hà\n\n1. **Publish:** đưa tệp từ Power BI Desktop lên một **workspace** (không gian làm việc chung) trong Power BI Service.\n2. **Đặt lịch làm mới:** dữ liệu tự nạp lại mỗi sáng. Nguồn nằm trong máy công ty thì cần thêm một cổng nối (gateway).\n3. **Đóng gói thành app** và phát cho người xem. Người xem không thấy trang nháp.\n4. **Theo dõi lượt xem.** Báo cáo ba tháng không ai mở thì gỡ xuống.\n\nĐể đăng lên Service, bạn cần tài khoản của trường hoặc công ty và giấy phép Pro hoặc bản dùng thử. Nếu không có, nộp tệp `.pbix` kèm bản PDF là đủ cho mọi bài tập của khóa này.\n\n## 2. Phân quyền theo dòng (RLS)\n\n**RLS** lọc những dòng một người được xem. Trong Desktop, vào **Modeling**, **Manage roles**, tạo vai trò và viết một điều kiện DAX trên bảng stores:\n\n```dax\n-- one role per shop\nstores[store] = \"Da Nang\"\n\n-- or one role for everyone, if stores has a column manager_email\nstores[manager_email] = USERPRINCIPALNAME ()\n```\n\nVì bộ lọc chạy từ stores xuống sales, người quản lý Đà Nẵng chỉ còn thấy dòng bán của Đà Nẵng ở mọi biểu đồ. Ba điều phải nhớ theo tài liệu của Microsoft: **RLS chỉ áp dụng cho người có quyền Viewer** trong workspace, không áp dụng cho Admin, Member, Contributor; nó lọc dòng chứ **không giấu cột**; người thuộc nhiều vai trò sẽ thấy phần gộp của các vai trò.\n\n## 3. Bài toán chi phí\n\nGiá niêm yết theo một trang so sánh cập nhật ngày 5 tháng 11 năm 2026: Desktop miễn phí; Pro 14 USD một người một tháng; dung lượng F64 thuê dài hạn khoảng 5.002,67 USD một tháng. Dưới mức F64, người chỉ xem cũng cần giấy phép Pro; từ F64 trở lên thì không.\n\n> [!EXAMPLE] Ví dụ 2: Lá Thông trả bao nhiêu?\n> **Người dùng:** chị Hà, Nam và 5 quản lý nơi bán: 7 người.\n>\n> **Pro:** 7 × 14 = 98 USD một tháng, 1.176 USD một năm.\n>\n> **Điểm hòa vốn với F64:** 5.002,67 / 14 = 357 người. (Phép tính bỏ qua việc người làm báo cáo vẫn cần Pro.)\n>\n> **Chi phí ẩn:** Nam mất 6 giờ mỗi tuần giữ dữ liệu sạch, 312 giờ một năm, đắt hơn giấy phép nhiều.\n>\n> **Rút ra:** doanh nghiệp nhỏ dùng Pro. Khi lập ngân sách, hãy tính cả giờ công làm sạch và giờ đào tạo.\n\n## 4. Vì sao báo cáo bị bỏ xó?\n\nMột bài viết tháng 5 năm 2026 dẫn con số chỉ khoảng 29% nhân viên có giấy phép thật sự dùng công cụ BI. Nguồn gốc con số không được nêu rõ, nên hãy coi đó là gợi ý chứ không phải sự thật chắc chắn. Những lý do dễ gặp: báo cáo làm theo ý người làm dữ liệu, số không khớp với kế toán, không ai hướng dẫn, và không có cuộc họp nào dùng đến nó. Cách chữa rẻ nhất: mở báo cáo ngay trong cuộc họp thứ Hai, mỗi tuần.\n\n> [!TIP] Kiểm phân quyền bằng \"View as\"\n> Trong Desktop, vào **Modeling**, **View as**, chọn vai trò. Tổng doanh thu 11 tháng năm 2026 của vai trò Đà Nẵng phải là 261,3 triệu đồng, không phải 1.523,6.\n\n> [!WARNING] Lỗi hay gặp\n> Dùng \"Publish to web\" cho tiện chia sẻ. Ai có đường dẫn cũng xem được, kể cả đối thủ, và RLS không giúp gì. Chỉ dùng cho dữ liệu vốn đã công khai.\n\n> Nguồn: [Microsoft Learn: phân quyền theo dòng (tiếng Anh)](https://learn.microsoft.com/power-bi/enterprise/service-admin-rls); [Bảng giá Power BI, Mammoth (tiếng Anh)](https://mammoth.io/blog/power-bi-pricing/); [Vì sao dashboard không được dùng (tiếng Anh)](https://www.business-analysis.ca/blog/why-bi-dashboards-go-unused-2026-adoption-gap)",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i06_govern",
      "moduleId": "bin_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Chất lượng dữ liệu, luật và đạo đức",
      "summary": "Sáu phép kiểm chất lượng, vì sao bỏ tên vẫn chưa ẩn danh, luật dữ liệu cá nhân 2026 và bốn câu hỏi đạo đức.",
      "externalUrl": "https://www.youtube.com/watch?v=08_e1W_mz14",
      "contentText": "> Câu hỏi của bài: **đã xóa tên và số điện thoại, tệp khách hàng còn là dữ liệu cá nhân không?**\n\nHọc xong bài này, bạn chấm chất lượng một tệp dữ liệu, giải thích nguy cơ nhận ra người và nêu ba nghĩa vụ khi dùng dữ liệu khách *(CLO4)*.\n\n## 1. Sáu phép kiểm chất lượng\n\n| Tiêu chí | Câu hỏi | Thử trên sales_raw.csv |\n| :--- | :--- | :--- |\n| Đầy đủ | Có ô trống không? | 48 trong 70 dòng để trống giảm giá |\n| Duy nhất | Có dòng lặp không? | 3 dòng lặp |\n| Hợp lệ | Đúng kiểu không? | 21 giá ghi kiểu \"35k\" |\n| Nhất quán | Cùng một thứ, cùng một cách viết? | 22 ngày viết kiểu khác, 17 tên cửa hàng thừa dấu cách |\n| Kịp thời | Mới đến đâu? | Đến ngày 30 tháng 11 năm 2026 |\n| Chính xác | Đúng với đời thật không? | Phải đối chiếu sổ quầy; máy không tự biết |\n\nÔ giảm giá trống có thể nghĩa là \"không giảm\" hoặc \"quên ghi\". Đừng tự đoán; hỏi cửa hàng, rồi ghi quy ước vào từ điển dữ liệu.\n\n## 2. Bỏ tên chưa phải là ẩn danh\n\n> [!EXAMPLE] Ví dụ 3: Đếm người \"không lẫn vào ai được\" trong customers.csv\n> **Tệp không có tên:** 1.200 khách, chỉ có mã.\n>\n> **Ghép ba cột:** thành phố, hạng thẻ, có dùng ứng dụng. Có 24 nhóm, không ai đứng một mình.\n>\n> **Thêm số lần ghé:** 113 người đã là duy nhất.\n>\n> **Thêm số tiền đã chi:** 1.093 người là duy nhất, tức 91%. Ai biết một hóa đơn của bạn có thể tìm ra dòng của bạn và đọc phần còn lại.\n>\n> **Rút ra:** muốn chia sẻ, hãy gộp thành khoảng (chi dưới 500 nghìn, 500 nghìn đến 1 triệu…) và bỏ những nhóm dưới 5 người.\n\n## 3. Luật tại Việt Nam, tính đến tháng 12 năm 2026\n\n- **Luật Dữ liệu 60/2024** có hiệu lực từ ngày 1 tháng 7 năm 2025 và **Luật Bảo vệ dữ liệu cá nhân 91/2025** từ ngày 1 tháng 1 năm 2026. Người quản lý dữ liệu phải kiểm soát quyền truy cập, đánh giá rủi ro, và xóa khi không còn lý do giữ.\n- **Nghị định 330/2026** có hiệu lực từ ngày 19 tháng 8 năm 2026 quy định mức phạt: xử lý dữ liệu khi chưa có sự đồng ý hợp lệ có thể bị phạt đến 50 triệu đồng; coi im lặng là đồng ý hoặc tiếp tục sau khi khách rút lại, 50 đến 70 triệu đồng; mua bán dữ liệu trái phép, 2 đến 10 lần khoản thu được, tối đa 3 tỷ đồng.\n\nVới bảng điểm nguy cơ rời đi ở Bài 4.6, điều này nghĩa là: nói cho khách biết dữ liệu mua hàng được dùng để gợi ý ưu đãi, cho họ cách từ chối, chỉ cho người gọi khách xem danh sách, và xóa điểm cũ. Phần này giúp hiểu vấn đề, không thay cho tư vấn pháp lý.\n\n## 4. Bốn câu hỏi đạo đức\n\n1. **Khách có ngạc nhiên không** nếu biết ta làm việc này? Nếu có, dừng lại.\n2. **Ai chịu thiệt khi máy đoán sai?** Khách trung thành bị bỏ qua, hay nhân viên bị chấm điểm oan?\n3. **Có nhóm nào luôn bị bỏ sót không?** Ví dụ, người không dùng ứng dụng ít để lại dữ liệu, nên mô hình hiểu họ kém hơn.\n4. **Ai có quyền nói không** với kết quả của máy, và nói bằng cách nào?\n\n> [!TIP] Từ điển dữ liệu một trang\n> Mỗi cột một dòng: tên, nghĩa, đơn vị, ví dụ, người chịu trách nhiệm, có phải dữ liệu cá nhân không. Trang dữ liệu ở phần Tổng quan có sẵn mẫu.\n\n> [!WARNING] Lỗi hay gặp\n> Gửi tệp khách qua nhóm chat để \"làm bài cho nhanh\". Tệp nằm lại trên máy của mọi người trong nhóm, và không ai xóa được. Dùng dữ liệu mô phỏng hoặc bảng đã gộp.\n\n> Nguồn: [Nghị định 330/2026, bản tin của EY Việt Nam](https://www.ey.com/content/dam/ey-unified-site/ey-com/vi-vn/technical/tax/documents/ey-vn-decree-330-providing-sanctions-for-personal-data-protection.pdf); [trách nhiệm của chủ quản dữ liệu, Getfly](https://getfly.vn/trach-nhiem-cua-chu-quan-du-lieu.html)",
      "config": {},
      "estimatedMinutes": 55,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i06_story",
      "moduleId": "bin_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.4: Từ dashboard đến quyết định: kể chuyện và ghi lại",
      "summary": "Trang quyết định sáu ô, tính lợi ích của phương án ở Đà Nẵng, sổ quyết định và cách nói với sếp trong hai phút.",
      "externalUrl": "https://www.youtube.com/watch?v=NXx0xQn7OXI",
      "contentText": "> Câu hỏi của bài: **bạn đã tìm ra Đà Nẵng mất doanh thu văn phòng phẩm. Rồi sao nữa?**\n\nHọc xong bài này, bạn viết một trang quyết định, tính thời gian hoàn vốn của một phương án và trình bày trong hai phút *(CLO1, CLO3, CLO4)*.\n\n## 1. Trang quyết định sáu ô\n\n| Ô | Nội dung cho Đà Nẵng |\n| :--- | :--- |\n| 1. Chuyện gì? | Từ tháng 7 đến tháng 11, văn phòng phẩm giảm từ 44,2 xuống 15,8 triệu đồng so với cùng kỳ |\n| 2. Vì sao quan trọng? | Mất 10,9 triệu đồng lãi gộp trong năm tháng |\n| 3. Nguyên nhân có thể | Đối thủ mới, kệ bị dời, đứt hàng. Chưa rõ, cần đi xem |\n| 4. Các lựa chọn | Khôi phục quầy, thay bằng đồ chơi, hoặc không làm gì |\n| 5. Đề nghị | Đi khảo sát trong 3 ngày, rồi thử khôi phục trong 8 tuần |\n| 6. Biết đúng sai bằng gì? | Doanh thu văn phòng phẩm mỗi tuần, so với bốn nơi còn lại |\n\nÔ 3 là chỗ người làm dữ liệu phải khiêm tốn. Dữ liệu bán hàng chỉ ra **ở đâu** và **từ khi nào**; muốn biết **vì sao** thì phải gọi điện hoặc ra cửa hàng.\n\n## 2. Tính một phương án\n\n> [!EXAMPLE] Ví dụ 4: Khôi phục quầy văn phòng phẩm có đáng không?\n> **Chi phí (giả định):** làm lại kệ và nhập hàng mới hết 6 triệu đồng.\n>\n> **Lấy lại (giả định):** một nửa phần đã mất. 10,9 / 2 = 5,45 triệu đồng lãi gộp trong năm tháng, tức 1,09 triệu đồng mỗi tháng.\n>\n> **Hoàn vốn:** 6 / 1,09 = 5,5 tháng.\n>\n> **Nếu chỉ lấy lại một phần tư:** 6 / 0,545 = 11 tháng.\n>\n> **Rút ra:** phương án đáng thử nếu lấy lại được từ một phần tư trở lên và chị Hà chấp nhận chờ một năm. Nêu cả hai kịch bản để người quyết định thấy rủi ro.\n\n## 3. Hai phút với chị Hà\n\n1. **Kết luận trước (15 giây):** \"Đà Nẵng cần khôi phục quầy văn phòng phẩm. Tôi xin 6 triệu đồng để thử 8 tuần.\"\n2. **Một hình (45 giây):** hai đường doanh thu, văn phòng phẩm và phần còn lại, tách nhau từ tháng 7.\n3. **Tiền (30 giây):** mất 10,9 triệu đồng lãi, hoàn vốn 5,5 đến 11 tháng.\n4. **Điều chưa biết (15 giây):** nguyên nhân thật; sẽ có câu trả lời sau 3 ngày khảo sát.\n5. **Xin một quyết định (15 giây):** \"Chị đồng ý cho đi khảo sát thứ Tư này không?\"\n\n## 4. Sổ quyết định\n\nMỗi quyết định ghi bốn dòng: ngày, quyết định, con số đã dựa vào, ngày xem lại. Sáu tháng sau, sổ này cho biết tổ chức học được gì và loại dữ liệu nào thật sự có ích. Đây là phần của BI mà không phần mềm nào bán.\n\nCác dự án ngoài đời cũng bắt đầu từ con người. Tháng 7 năm 2026, một đơn vị đào tạo cho biết đã dạy Power BI cho các quản lý của CADIVI, doanh nghiệp dây cáp điện. Bài viết mang tính quảng bá và chưa nêu kết quả đo được. Đó là câu bạn nên hỏi với mọi câu chuyện thành công: **con số nào đã thay đổi?**\n\n> [!TIP] Đếm số quyết định, đừng đếm số dashboard\n> Cuối quý, hỏi: \"Báo cáo này đã làm ta đổi ý việc gì?\". Không có câu trả lời thì gộp hoặc bỏ.\n\n> [!WARNING] Lỗi hay gặp\n> Chọn phương án trước rồi đi tìm số để biện hộ. Hãy viết ra con số nào sẽ khiến bạn **bỏ** đề nghị của mình, trước khi mở dữ liệu.\n\n> Nguồn: [Power BI tại CADIVI, GEM Global (tiếng Anh)](https://gemglobal.edu.vn/en/cong-ty-cp-day-cap-dien-viet-nam-cadivi-ung-dung-power-bi-trong-phan-tich-du-lieu-va-ra-quyet-dinh-kinh-doanh/)",
      "config": {},
      "estimatedMinutes": 50,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i06_lab",
      "moduleId": "bin_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.5: Thực hành: dự án BI trọn vẹn trong bảy chặng",
      "summary": "Lịch làm dự án cuối khóa, bảng tự kiểm mười điểm, kiểm chéo giữa hai nhóm và kế hoạch tự học.",
      "externalUrl": "https://www.youtube.com/watch?v=OCOFYrL884c",
      "contentText": "> Câu hỏi của bài: **làm sao biết dự án BI của nhóm mình đã xong, chứ không chỉ là đã nộp?**\n\nHọc xong bài này, bạn lập lịch, tự kiểm và kiểm chéo một dự án BI, và chọn việc cần tự học tiếp *(CLO2, CLO3, CLO4)*.\n\n## 1. Bảy chặng\n\n| Chặng | Việc chính | Giờ | Bằng chứng |\n| :--- | :--- | ---: | :--- |\n| 1 | Viết câu hỏi quyết định và người dùng | 2 | Một câu, có ngày |\n| 2 | Lấy dữ liệu, kiểm sáu tiêu chí | 4 | Bảng chất lượng |\n| 3 | Làm sạch trong Power Query | 4 | Ba con số khớp |\n| 4 | Mô hình sao và bảng ngày | 3 | Ảnh Model view |\n| 5 | Measure và một mô hình khai phá | 6 | Bảng measure, bảng nhầm lẫn |\n| 6 | Báo cáo ba đến bốn trang | 6 | Tệp .pbix và PDF |\n| 7 | Trang quyết định và trình bày | 5 | Bản nói hai phút |\n\nTổng 30 giờ, khớp với thời lượng của chương này. Nhóm bốn người có thể chia việc, nhưng chặng 1 và chặng 7 phải làm chung.\n\n> [!EXAMPLE] Ví dụ 5: Cách một nhóm chọn câu hỏi\n> **Bản đầu:** \"Phân tích bán hàng của Lá Thông.\" Quá rộng, không ai quyết định gì.\n>\n> **Bản hai:** \"Vì sao Online lãi mỏng?\" Tốt hơn, nhưng mới là chẩn đoán.\n>\n> **Bản cuối:** \"Trước ngày 15 tháng 1 năm 2027, chị Hà nên hạ mức giảm giá online từ 11,4% xuống bao nhiêu mà không mất quá 5% số đơn?\"\n>\n> **Rút ra:** câu hỏi tốt có người quyết định, ngày, con số đang có và giới hạn chấp nhận được. Nó cũng cho thấy dữ liệu còn thiếu: phải thử giá mới biết khách phản ứng ra sao.\n\n## 2. Bảng tự kiểm mười điểm\n\n1. Doanh thu 11 tháng năm 2026 của toàn chuỗi ra đúng 1.523,6 triệu đồng.\n2. So với cùng kỳ ra tăng 9,9%, không phải giảm 0,5%.\n3. Tỷ lệ lãi được chia từ tổng, không lấy trung bình.\n4. Mọi biểu đồ cột bắt đầu từ 0.\n5. Tiêu đề biểu đồ nói kết luận.\n6. Mỗi trang trả lời một câu hỏi, tối đa ba slicer.\n7. Có ngày dữ liệu và nguồn trên trang.\n8. Mô hình khai phá được chấm trên dữ liệu chưa học và so với cách đoán đơn giản.\n9. Không hiện dữ liệu nhận ra được khách.\n10. Trang quyết định nêu điều chưa biết.\n\n## 3. Kiểm chéo hai nhóm\n\nĐổi tệp `.pbix` với nhóm khác trong 30 phút. Nhóm bạn làm ba việc: tính lại một con số bất kỳ bằng bảng tính, bấm thử mọi slicer để tìm chỗ hỏng, và đọc trang quyết định rồi nói lại bằng một câu. Nếu câu đó khác ý bạn, phần trình bày cần sửa, dù số đúng.\n\n## 4. Tự học tiếp thế nào?\n\nTừ tháng 1 đến tháng 5 năm 2027, Power BI sẽ ngừng Q&A, trang Copilot đứng riêng và biểu đồ viết bằng R, Python. Công cụ đổi, còn năm điều sau ở lại: đặt câu hỏi, làm sạch, mô hình sao, so sánh công bằng, kể chuyện. Hãy viết kế hoạch ba dòng: một kỹ năng sẽ học trong 30 ngày, một nguồn chính thức sẽ đọc mỗi tháng, một bộ dữ liệu của chính nơi bạn làm hoặc học để luyện.\n\n> [!TIP] Giữ một hồ sơ năng lực\n> Lưu bản PDF của báo cáo, trang quyết định và một đoạn ngắn: \"Nếu làm lại tôi sẽ sửa gì\". Nhà tuyển dụng đọc đoạn cuối này kỹ hơn bạn nghĩ. Chỉ dùng dữ liệu mô phỏng hoặc dữ liệu mở.\n\n> [!WARNING] Lỗi hay gặp\n> Dành ba phần tư thời gian cho màu sắc và phông chữ, để đêm cuối mới kiểm số. Hãy khóa con số ở chặng 5 rồi mới làm đẹp.\n\n> Nguồn: [Microsoft Learn: hướng dẫn làm báo cáo từ đầu đến cuối (tiếng Anh)](https://learn.microsoft.com/en-us/power-bi/create-reports/tutorial-end-to-end-power-bi)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Doanh thu một cửa hàng tăng từ 400 lên 462 triệu đồng, số đơn tăng từ 2.000 lên 2.200. Giá trị mỗi đơn thay đổi bao nhiêu phần trăm?\n2. Một công ty có 40 người xem báo cáo. Tính tiền Pro mỗi tháng và nói có nên thuê F64 không.\n3. Viết lại câu \"Phân tích khách hàng\" thành một câu hỏi có người quyết định, ngày và con số.\n\n> [!NOTE] Đáp án\n> Câu 1: 200 nghìn đồng lên 210 nghìn đồng mỗi đơn, tăng 5% (và 1,10 × 1,05 = 1,155, khớp với 462 / 400). Câu 2: 40 × 14 = 560 USD một tháng, thấp hơn F64 rất nhiều, nên dùng Pro. Câu 3, một gợi ý: \"Trước ngày 1 tháng 2, chị Hà nên gửi phiếu cho bao nhiêu trong 1.200 khách để lãi thêm nhiều nhất?\".",
      "config": {},
      "estimatedMinutes": 60,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i06_fc",
      "moduleId": "bin_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Dashboard, quản trị dữ liệu và quyết định (9 thẻ)",
      "summary": "KPI, phân quyền, chất lượng, luật và kể chuyện.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "bin_fc06_1",
            "front": "KPI",
            "back": "Con số gắn với mục tiêu, ngưỡng, người chịu trách nhiệm và việc cần làm"
          },
          {
            "id": "bin_fc06_2",
            "front": "Tách doanh thu",
            "back": "Số đơn × giá trị mỗi đơn"
          },
          {
            "id": "bin_fc06_3",
            "front": "Workspace",
            "back": "Không gian chung trên Power BI Service, nơi đăng và quản lý báo cáo"
          },
          {
            "id": "bin_fc06_4",
            "front": "RLS",
            "back": "Lọc dòng dữ liệu theo người xem; chỉ áp dụng cho Viewer"
          },
          {
            "id": "bin_fc06_5",
            "front": "Từ điển dữ liệu",
            "back": "Bảng ghi nghĩa, đơn vị, người chịu trách nhiệm của từng cột"
          },
          {
            "id": "bin_fc06_6",
            "front": "Nhận ra lại",
            "back": "Tìm ra một người trong dữ liệu không tên nhờ ghép nhiều cột"
          },
          {
            "id": "bin_fc06_7",
            "front": "Đồng ý hợp lệ",
            "back": "Khách biết rõ mục đích và chủ động đồng ý; im lặng không phải là đồng ý"
          },
          {
            "id": "bin_fc06_8",
            "front": "Trang quyết định",
            "back": "Chuyện gì, vì sao quan trọng, nguyên nhân, lựa chọn, đề nghị, cách kiểm"
          },
          {
            "id": "bin_fc06_9",
            "front": "Sổ quyết định",
            "back": "Ghi ngày, quyết định, con số đã dựa vào và ngày xem lại"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i06_quiz",
      "moduleId": "bin_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Dashboard, quản trị dữ liệu và quyết định (8 câu • 15 phút)",
      "summary": "Kiểm tra KPI, phân quyền, chi phí, chất lượng dữ liệu, luật và trình bày.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "bin_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Điều gì biến một số liệu thành KPI?",
            "options": [
              {
                "id": "a",
                "text": "Có nhiều chữ số"
              },
              {
                "id": "b",
                "text": "Được vẽ 3D"
              },
              {
                "id": "c",
                "text": "Có mục tiêu và người chịu trách nhiệm"
              },
              {
                "id": "d",
                "text": "Nằm trên trang đầu"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Không có mục tiêu và người lo thì con số không dẫn tới việc làm.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bin_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "RLS dùng để làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Giới hạn những dòng mỗi người được xem"
              },
              {
                "id": "b",
                "text": "Làm biểu đồ đẹp hơn"
              },
              {
                "id": "c",
                "text": "Tăng tốc máy tính"
              },
              {
                "id": "d",
                "text": "Dịch báo cáo"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mỗi vai trò có một điều kiện lọc; người xem chỉ thấy dòng thỏa điều kiện.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bin_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Quản lý một cửa hàng có quyền Contributor trong workspace và vẫn thấy số của mọi cửa hàng dù đã đặt RLS. Vì sao?",
            "options": [
              {
                "id": "a",
                "text": "RLS chỉ chạy vào cuối tuần"
              },
              {
                "id": "b",
                "text": "RLS chỉ áp dụng cho người có quyền Viewer"
              },
              {
                "id": "c",
                "text": "Máy của họ cài bản cũ"
              },
              {
                "id": "d",
                "text": "DAX không lọc được chữ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Admin, Member và Contributor không bị RLS lọc. Hãy cấp quyền Viewer hoặc phát app.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bin_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Một tệp đã xóa tên nhưng còn thành phố, hạng thẻ, số lần ghé và số tiền chính xác. Nhận xét nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "An toàn, chia sẻ tự do được"
              },
              {
                "id": "b",
                "text": "An toàn nếu gửi bằng PDF"
              },
              {
                "id": "c",
                "text": "Chỉ cần đổi tên tệp"
              },
              {
                "id": "d",
                "text": "Vẫn có thể nhận ra nhiều người, nên gộp thành khoảng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Ghép vài cột chi tiết là đủ làm phần lớn khách trở thành duy nhất.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bin_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Khách không trả lời tin nhắn xin phép dùng dữ liệu. Nên hiểu thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Đồng ý, vì không phản đối"
              },
              {
                "id": "b",
                "text": "Đồng ý sau 24 giờ"
              },
              {
                "id": "c",
                "text": "Đồng ý nếu là khách cũ"
              },
              {
                "id": "d",
                "text": "Chưa đồng ý"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Coi im lặng là đồng ý là hành vi bị phạt theo Nghị định 330/2026.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bin_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Số đơn tăng 20%, giá trị mỗi đơn giảm 10%. Doanh thu thay đổi thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Tăng 10%"
              },
              {
                "id": "b",
                "text": "Tăng 30%"
              },
              {
                "id": "c",
                "text": "Tăng 8%"
              },
              {
                "id": "d",
                "text": "Không đổi"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "1,20 × 0,90 = 1,08.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bin_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Doanh nghiệp có 25 người dùng, Pro giá 14 USD một người một tháng. Chi phí một năm là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "4.200 USD"
              },
              {
                "id": "b",
                "text": "350 USD"
              },
              {
                "id": "c",
                "text": "1.680 USD"
              },
              {
                "id": "d",
                "text": "3.500 USD"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "25 × 14 × 12 = 4.200.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bin_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Phương án tốn 9 triệu đồng và mang về thêm 1,5 triệu đồng lãi gộp mỗi tháng. Câu nào trình bày cho sếp tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "\"Dữ liệu rất thú vị, mời chị xem 14 biểu đồ\""
              },
              {
                "id": "b",
                "text": "\"Xin duyệt 9 triệu đồng, hoàn vốn sau 6 tháng nếu giả định đúng\""
              },
              {
                "id": "c",
                "text": "\"Tôi đã dùng Spark và DAX\""
              },
              {
                "id": "d",
                "text": "\"Lãi sẽ tăng nhiều\""
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "9 / 1,5 = 6 tháng. Câu tốt có đề nghị, con số và điều kiện.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i06_essay",
      "moduleId": "bin_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 3, nhóm: Tiểu luận và dự án BI",
      "summary": "Tuần 9 và 10: tiểu luận 3.000 đến 4.000 từ, chọn một trong ba đề tài, kèm tệp phân tích tính lại được.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để hỏi lại khái niệm, nháp mã hoặc công thức và kiểm tra chính tả. Lập luận, số liệu, lựa chọn mô hình và câu chữ của bài phải là của nhóm. Cuối bài ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nBài nhóm cuối kỳ, làm trong tuần 9 và tuần 10. Viết tiểu luận **3.000 đến 4.000 từ** kèm một dự án BI nhỏ *(CLO1, CLO2, CLO3, CLO4)*. Chọn **một** trong ba đề tài:\n\n- **Đề 1:** Lá Thông nên làm gì với kênh online: lớn nhanh nhất nhưng lãi mỏng nhất?\n- **Đề 2:** Giữ khách ở Lá Thông: chọn mô hình, chọn ngưỡng, tính lãi và bảo vệ dữ liệu của khách.\n- **Đề 3:** Đánh giá việc áp dụng Power BI tại một tổ chức có thật mà nhóm tiếp cận được: trước và sau, chi phí, ai dùng, điều gì chưa thành công.\n\n**Bố cục gợi ý:**\n\n1. **Mở đầu (10%):** ai cần quyết định việc gì, trước ngày nào.\n2. **Dữ liệu và phương pháp (20%):** nguồn, sáu phép kiểm chất lượng, mô hình sao, cách tính.\n3. **Phân tích (35%):** ít nhất bốn hình hoặc bảng do nhóm làm, một kết quả của khai phá dữ liệu hoặc hồi quy (đề 3: phỏng vấn ít nhất hai người dùng).\n4. **Đề nghị (20%):** hai phương án, tính lãi lỗ với hai kịch bản, cách đo sau khi làm.\n5. **Trách nhiệm và kết luận (15%):** dữ liệu cá nhân, ai có thể bị thiệt, giới hạn của bài, và 80 từ của mỗi người về điều sẽ tự học tiếp.\n\n**Nguồn:** ít nhất sáu nguồn theo APA 7, gồm một tài liệu chính thức về công cụ và một nguồn về quy định dữ liệu đang áp dụng. Mọi con số trong bài phải tính lại được từ tệp nộp kèm.\n\n**Đóng góp cá nhân:** kèm bảng ghi mỗi người làm phần nào, bao nhiêu giờ, cả nhóm cùng ký. Đề cương chấm chung cho nhóm; bảng này giúp giảng viên điều chỉnh khi đóng góp quá chênh lệch.\n\n> [!TIP] Khóa con số trước khi viết\n> Làm xong bảng tự kiểm mười điểm ở Bài 6.5 rồi mới viết. Sửa một con số sau khi đã viết xong thường kéo theo năm chỗ khác.\n\n> [!WARNING] Tiểu luận chỉ kể tính năng phần mềm\n> Hai trang giới thiệu Power BI không trả lời câu hỏi nào. Chỉ nhắc tới một tính năng khi nó làm thay đổi quyết định trong bài.",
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
            "criterion": "Nội dung các phần (CLO1, CLO2)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Dữ liệu được kiểm chất lượng, mô hình đúng, ít nhất bốn hình tự làm, một kết quả khai phá hoặc hồi quy được đánh giá đúng cách."
          },
          {
            "criterion": "Lập luận (CLO2)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Mỗi nhận định có con số, tách sự việc với nguyên nhân, xét cách giải thích khác."
          },
          {
            "criterion": "Kết luận và trách nhiệm (CLO2, CLO4)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Đề nghị làm được, hai kịch bản lãi lỗ, nêu rủi ro dữ liệu cá nhân, mỗi người có kế hoạch tự học."
          },
          {
            "criterion": "Hình thức và trích dẫn (CLO3)",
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
      "classId": "public_lms_busintel_079784",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bin_i06_final_quiz",
      "moduleId": "bin_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Kinh doanh thông minh (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi nộp tiểu luận.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "bin_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "BI giúp tổ chức điều gì là chính?",
            "options": [
              {
                "id": "a",
                "text": "Thay thế toàn bộ nhân viên"
              },
              {
                "id": "b",
                "text": "Lưu ảnh sản phẩm"
              },
              {
                "id": "c",
                "text": "Ra quyết định tốt hơn dựa trên dữ liệu"
              },
              {
                "id": "d",
                "text": "Viết quảng cáo"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Biểu đồ và phần mềm chỉ là phương tiện; mục đích là quyết định.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bin_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Thứ tự đúng của ETL là gì?",
            "options": [
              {
                "id": "a",
                "text": "Trích xuất, biến đổi, nạp"
              },
              {
                "id": "b",
                "text": "Nạp, trích xuất, biến đổi"
              },
              {
                "id": "c",
                "text": "Biến đổi, nạp, trích xuất"
              },
              {
                "id": "d",
                "text": "Trích xuất, xóa, in ra"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lấy từ nguồn, làm sạch, rồi đưa vào kho.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bin_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Bảng nào là bảng dữ kiện trong mô hình sao của Lá Thông?",
            "options": [
              {
                "id": "a",
                "text": "Bảng cửa hàng"
              },
              {
                "id": "b",
                "text": "Bảng dòng bán hàng"
              },
              {
                "id": "c",
                "text": "Bảng sản phẩm"
              },
              {
                "id": "d",
                "text": "Bảng ngày"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Dữ kiện là sự việc đo được, có số lượng và tiền; các bảng kia mô tả.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bin_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Đang xem doanh thu theo quý, bạn mở quý 3 để xem từng tháng. Đó là thao tác OLAP nào?",
            "options": [
              {
                "id": "a",
                "text": "Cuộn lên"
              },
              {
                "id": "b",
                "text": "Xoay"
              },
              {
                "id": "c",
                "text": "Sao lưu"
              },
              {
                "id": "d",
                "text": "Khoan xuống"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đi từ mức gộp xuống mức chi tiết hơn là khoan xuống.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bin_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Hệ thống nào hợp để ghi từng đơn hàng tại quầy?",
            "options": [
              {
                "id": "a",
                "text": "OLAP"
              },
              {
                "id": "b",
                "text": "Kho dữ liệu"
              },
              {
                "id": "c",
                "text": "Dashboard"
              },
              {
                "id": "d",
                "text": "OLTP"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "OLTP xử lý nhiều giao dịch nhỏ, nhanh và chính xác từng dòng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bin_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Năm nay mới có 9 tháng, doanh thu 540. Năm trước cả năm 700, chín tháng đầu 500. Tăng trưởng công bằng là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "-23%"
              },
              {
                "id": "b",
                "text": "40%"
              },
              {
                "id": "c",
                "text": "8%"
              },
              {
                "id": "d",
                "text": "77%"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "So chín tháng với chín tháng: 540 / 500 = 1,08.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bin_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Trong Power BI, công thức được tính theo bộ lọc đang có gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Measure"
              },
              {
                "id": "b",
                "text": "Slicer"
              },
              {
                "id": "c",
                "text": "Bookmark"
              },
              {
                "id": "d",
                "text": "Workspace"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Measure không lưu sẵn kết quả; nó tính lại mỗi khi ngữ cảnh thay đổi.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bin_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Ba cửa hàng có doanh thu 100, 200, 700 và lãi 40, 60, 140. Tỷ lệ lãi chung là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "30%"
              },
              {
                "id": "b",
                "text": "24%"
              },
              {
                "id": "c",
                "text": "20%"
              },
              {
                "id": "d",
                "text": "40%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "240 / 1.000 = 24%. Lấy trung bình ba tỷ lệ ra 30% là sai.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bin_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Tệp có cả \"01/11/2026\" và \"2026-11-01\". Việc nên làm trước khi tính tổng theo tháng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Xóa mọi dòng có dấu /"
              },
              {
                "id": "b",
                "text": "Để phần mềm tự đoán"
              },
              {
                "id": "c",
                "text": "Đọc từng kiểu theo đúng định dạng của nó"
              },
              {
                "id": "d",
                "text": "Đổi tất cả thành ngày hôm nay"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Để phần mềm đoán có thể biến ngày 1 tháng 11 thành ngày 11 tháng 1.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bin_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Một mô hình đạt 73% đúng khi 73% khách vốn ở lại. Nhận xét nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Rất tốt vì trên 70%"
              },
              {
                "id": "b",
                "text": "Tìm được 73% người rời đi"
              },
              {
                "id": "c",
                "text": "Đã học thuộc lòng"
              },
              {
                "id": "d",
                "text": "Không hơn gì cách đoán \"ai cũng ở lại\""
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Phải so với mốc đơn giản và xem recall, vì cách đoán ấy không tìm ra ai rời đi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bin_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Máy báo 60 khách sẽ rời đi, đúng 45. Thật ra 75 khách rời đi. Recall là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "60%"
              },
              {
                "id": "b",
                "text": "75%"
              },
              {
                "id": "c",
                "text": "45%"
              },
              {
                "id": "d",
                "text": "80%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "45 / 75 = 60%. Còn 45 / 60 = 75% là precision.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bin_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Thêm 1 đồng quảng cáo đi cùng 4 đồng doanh thu, tỷ lệ lãi gộp 30%. Mỗi đồng quảng cáo lời hay lỗ bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "Lời 3 đồng"
              },
              {
                "id": "b",
                "text": "Lời 0,2 đồng"
              },
              {
                "id": "c",
                "text": "Lỗ 0,7 đồng"
              },
              {
                "id": "d",
                "text": "Hòa vốn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "4 × 30% = 1,2 đồng lãi gộp, trừ 1 đồng quảng cáo còn 0,2 đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bin_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Khi nào nên nghĩ tới Spark?",
            "options": [
              {
                "id": "a",
                "text": "Khi cần biểu đồ đẹp hơn"
              },
              {
                "id": "b",
                "text": "Khi một máy không còn chứa hoặc xử lý kịp dữ liệu"
              },
              {
                "id": "c",
                "text": "Khi bảng có 10.000 dòng"
              },
              {
                "id": "d",
                "text": "Khi chưa có Internet"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chia việc cho nhiều máy chỉ có lợi khi dữ liệu thật sự lớn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bin_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Muốn cho thấy doanh thu 24 tháng thay đổi ra sao, biểu đồ nào hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Biểu đồ tròn"
              },
              {
                "id": "b",
                "text": "Đồng hồ tốc độ"
              },
              {
                "id": "c",
                "text": "Biểu đồ đường"
              },
              {
                "id": "d",
                "text": "Bản đồ"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đường nối các thời điểm và cho thấy xu hướng, mùa vụ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bin_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bạn có 12 phút trình bày kết quả cho chủ cửa hàng. Nên mở đầu bằng gì?",
            "options": [
              {
                "id": "a",
                "text": "Lịch sử của Power BI"
              },
              {
                "id": "b",
                "text": "Danh sách mọi bảng dữ liệu"
              },
              {
                "id": "c",
                "text": "Lời xin lỗi vì thiếu thời gian"
              },
              {
                "id": "d",
                "text": "Kết luận và việc cần chủ cửa hàng quyết định"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Người bận nghe phần đầu kỹ nhất; bằng chứng đi sau kết luận.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bin_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Biểu đồ cột có trục từ 200, hai cột là 220 và 260. Cột sau trông cao gấp mấy lần cột trước?",
            "options": [
              {
                "id": "a",
                "text": "3 lần"
              },
              {
                "id": "b",
                "text": "1,2 lần"
              },
              {
                "id": "c",
                "text": "2 lần"
              },
              {
                "id": "d",
                "text": "6 lần"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chiều cao nhìn thấy là 20 và 60, gấp ba, trong khi thật ra chỉ tăng 18%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bin_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Bạn muốn nhờ một trợ lý AI công cộng viết công thức DAX. Cách nào phù hợp?",
            "options": [
              {
                "id": "a",
                "text": "Mô tả cấu trúc bảng, rồi thử công thức với con số đã biết"
              },
              {
                "id": "b",
                "text": "Tải lên toàn bộ tệp khách có số điện thoại"
              },
              {
                "id": "c",
                "text": "Dùng ngay công thức mà không thử"
              },
              {
                "id": "d",
                "text": "Để AI tự quyết định thay chủ cửa hàng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Không đưa dữ liệu cá nhân ra ngoài và luôn kiểm kết quả.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bin_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Công cụ BI bạn quen dùng sắp ngừng một tính năng. Phản ứng nào cho thấy tinh thần tự học?",
            "options": [
              {
                "id": "a",
                "text": "Bỏ nghề phân tích"
              },
              {
                "id": "b",
                "text": "Đọc thông báo chính thức, thử cách thay thế trên dữ liệu nhỏ"
              },
              {
                "id": "c",
                "text": "Không cập nhật phần mềm nữa"
              },
              {
                "id": "d",
                "text": "Chờ người khác làm hộ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Công cụ đổi liên tục; thói quen tra nguồn chính thức và thử nhỏ thì dùng mãi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bin_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Bảng chia sẻ có các nhóm khách gồm 40, 18, 3 và 1 người. Theo quy tắc tối thiểu 5 người, cần bỏ hoặc gộp mấy nhóm?",
            "options": [
              {
                "id": "a",
                "text": "0"
              },
              {
                "id": "b",
                "text": "1"
              },
              {
                "id": "c",
                "text": "2"
              },
              {
                "id": "d",
                "text": "3"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hai nhóm 3 người và 1 người quá nhỏ, dễ nhận ra từng cá nhân.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bin_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Hai thành viên trong nhóm ra hai con số doanh thu khác nhau. Nên làm gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Lấy trung bình hai số"
              },
              {
                "id": "b",
                "text": "Chọn số lớn hơn"
              },
              {
                "id": "c",
                "text": "Bỏ phiếu"
              },
              {
                "id": "d",
                "text": "So định nghĩa, bộ lọc và kỳ của hai phép tính"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Phần lớn khác biệt đến từ định nghĩa hoặc bộ lọc, không phải từ phép cộng.",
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
      "id": "bin_ann_welcome",
      "classId": "public_lms_busintel_079784",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Kinh doanh thông minh (079784)!",
      "content": "Khóa học có 6 chương trong 10 tuần, bám theo đề cương 079784 và thêm phần Power BI. Hãy đọc bài hướng dẫn học, mở trang bộ dữ liệu, rồi vào Chương 1 để gặp nhà sách Lá Thông. Mọi công cụ dùng trong khóa đều có bản miễn phí. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-27T12:00:00Z"
    }
  ]
}
BIN_SEED_JSON;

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
