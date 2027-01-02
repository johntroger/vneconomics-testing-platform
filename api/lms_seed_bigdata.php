<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Phân tích dữ liệu lớn trong kinh doanh (079781)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/bigDataAnalyticsLmsSeed.ts (7 modules, 42 published items).
 */

function ensureBigDataAnalyticsFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_bigdata_079781';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['bda_i06_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'BDA_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_bigdata_079781",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "079781",
    "title": "Phân tích dữ liệu lớn trong kinh doanh (079781) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 079781 (3 tín chỉ, 7 tuần). Gồm 23 bài giảng ngắn, 23 video, 48 flashcard, 67 câu trắc nghiệm, 3 bài tập nhóm và một bộ dữ liệu thực hành dùng xuyên suốt. Nội dung đi từ cách đặt câu hỏi, SQL, làm sạch dữ liệu và biểu đồ đến hồi quy, phân loại, phân cụm, dự báo, thử nghiệm A/B, khai thác dữ liệu và luật dữ liệu cá nhân. Mọi câu lệnh SQL và R trong bài đều đã được chạy thử.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "BIGD01",
    "coverTheme": "ocean-indigo",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "60 giờ có hướng dẫn + 90 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K2): Phân tích được khái niệm, quy trình và công cụ phân tích dữ liệu trong kinh doanh để hỗ trợ ra quyết định.",
        "CLO2 (S3): Ứng dụng thành thạo công cụ, phần mềm để làm sạch, xử lý, trực quan hóa và khai thác dữ liệu.",
        "CLO3 (S4): Giải quyết vấn đề thực tiễn trong kinh doanh số bằng tư duy phân tích, xử lý dữ liệu và sáng tạo nội dung.",
        "CLO4 (A2): Thích ứng với thay đổi, tuân thủ đạo đức nghề nghiệp, có trách nhiệm và ý thức học tập suốt đời."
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
          "topic": "Chương 1: Thuật ngữ và khám phá dữ liệu",
          "activity": "Bài 1.1 đến 1.4, flashcard, quiz. Nạp bộ dữ liệu thực hành và chạy câu SQL đầu tiên."
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Nền tảng phân tích, SQL, làm sạch và trực quan hóa",
          "activity": "Bài 2.1 đến 2.5, flashcard, quiz. Lập nhóm, chọn dữ liệu cho Bài tập 1."
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Phân tích mô tả",
          "activity": "Bài 3.1 đến 3.3, flashcard, quiz. Làm sạch và viết SQL cho Bài tập 1."
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Kỹ thuật phân tích dữ liệu",
          "activity": "Bài 4.1 đến 4.4, flashcard, quiz. Nộp Bài tập 1 (30%)."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Phân tích dự đoán và ra quyết định",
          "activity": "Bài 5.1 đến 5.3, flashcard, quiz. Chạy mô hình cho Bài tập 2, lập dàn ý tiểu luận."
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 6: Khai thác dữ liệu có trách nhiệm",
          "activity": "Bài 6.1 đến 6.4, flashcard, quiz. Trình bày Bài tập 2 (20%)."
        },
        {
          "week": "Tuần 7 (60g)",
          "topic": "Thực hành tổng hợp và tiểu luận nhóm",
          "activity": "30 giờ thực hành có hướng dẫn và 30 giờ tự học. Làm đề tổng hợp, hoàn thành và nộp Bài tập 3 (50%)."
        }
      ],
      "capstoneScenario": {
        "title": "Từ bảng thô đến một quyết định có căn cứ",
        "description": "Nhóm chọn một doanh nghiệp hoặc một bộ dữ liệu mở, làm sạch dữ liệu, mô tả tình hình bằng SQL và biểu đồ, chạy một mô hình đơn giản có mốc nền, rồi đề xuất một quyết định kèm kế hoạch thử nghiệm. Ba bài tập nối tiếp nhau trên cùng một bộ dữ liệu.",
        "deliverables": [
          "Báo cáo 3 đến 4 trang, tệp SQL, nhật ký làm sạch và trang theo dõi (Tuần 2 đến 4)",
          "Buổi trình bày 10 phút về một mô hình và một quyết định (Tuần 5 đến 6)",
          "Tiểu luận nhóm 12 đến 15 trang kèm dữ liệu đã khử nhận dạng (Tuần 5 đến 7)"
        ]
      },
      "resourcePortals": [
        {
          "name": "SQLite Online: chạy SQL ngay trên trình duyệt",
          "url": "https://sqliteonline.com/",
          "category": "Công cụ thực hành"
        },
        {
          "name": "SQLite Tutorial: tự học SQL từng bước (tiếng Anh)",
          "url": "https://www.sqlitetutorial.net/",
          "category": "Công cụ thực hành"
        },
        {
          "name": "R for Data Science, bản 2 (tiếng Anh, đọc miễn phí)",
          "url": "https://r4ds.hadley.nz/",
          "category": "Sách đọc miễn phí"
        },
        {
          "name": "Forecasting: Principles and Practice (tiếng Anh, đọc miễn phí)",
          "url": "https://otexts.com/fpp3/",
          "category": "Sách đọc miễn phí"
        },
        {
          "name": "An Introduction to Statistical Learning, có bản dùng R (tiếng Anh, đọc miễn phí)",
          "url": "https://www.statlearning.com/",
          "category": "Sách đọc miễn phí"
        },
        {
          "name": "Online Retail: 541.909 dòng giao dịch thật, UCI",
          "url": "https://archive.ics.uci.edu/dataset/352/online+retail",
          "category": "Dữ liệu mở"
        },
        {
          "name": "Bank Marketing: tiếp thị tiền gửi có kỳ hạn, UCI",
          "url": "https://archive.ics.uci.edu/dataset/222/bank+marketing",
          "category": "Dữ liệu mở"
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
      "id": "bda_m00",
      "classId": "public_lms_bigdata_079781",
      "title": "Tổng quan & Định hướng học tập (079781)",
      "description": "Lộ trình 7 tuần (150 giờ), giáo trình, cách học, cách đánh giá và bộ dữ liệu thực hành.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "bda_m01",
      "classId": "public_lms_bigdata_079781",
      "title": "Chương 1: Thuật ngữ và khám phá dữ liệu",
      "description": "Tuần 1 • CLO1, CLO2, CLO3 • Bốn loại phân tích, dữ liệu lớn, công cụ và phân tích khám phá",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "bda_m02",
      "classId": "public_lms_bigdata_079781",
      "title": "Chương 2: Nền tảng phân tích kinh doanh và trực quan hóa",
      "description": "Tuần 2 • CLO1 đến CLO4 • Mô hình sáu bước, SQL, làm sạch dữ liệu, chọn biểu đồ và bảng điều khiển",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "bda_m03",
      "classId": "public_lms_bigdata_079781",
      "title": "Chương 3: Phân tích mô tả",
      "description": "Tuần 3 • CLO1, CLO2, CLO3 • KPI, tổng hợp và ghép bảng bằng SQL, RFM và Bài tập 1",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "bda_m04",
      "classId": "public_lms_bigdata_079781",
      "title": "Chương 4: Kỹ thuật phân tích dữ liệu",
      "description": "Tuần 4 • CLO1, CLO2, CLO3 • Hồi quy, phân loại, phân cụm và dự báo",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "bda_m05",
      "classId": "public_lms_bigdata_079781",
      "title": "Chương 5: Phân tích dự đoán và chu kỳ xử lý dữ liệu",
      "description": "Tuần 5 • CLO1, CLO2, CLO3 • Học vẹt, rò rỉ dữ liệu, CRISP-DM, thử nghiệm A/B và Bài tập 2",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    },
    {
      "id": "bda_m06",
      "classId": "public_lms_bigdata_079781",
      "title": "Chương 6: Khai thác dữ liệu có trách nhiệm",
      "description": "Tuần 6 đến 7 • CLO1 đến CLO4 • Bốn giai đoạn, luật kết hợp, văn bản và AI, luật dữ liệu, Bài tập 3 và đề tổng hợp",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i00_guide",
      "moduleId": "bda_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 7 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 079781, phần bổ sung, cách học mỗi bài và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn **biến được một câu hỏi kinh doanh thành câu hỏi cho dữ liệu, tự lấy và làm sạch dữ liệu, chạy mô hình đơn giản, rồi đề xuất một quyết định có căn cứ**. Bạn cũng biết khi nào không nên tin một con số, và khi nào không được phép dùng dữ liệu.\n\nKhóa học bám theo đề cương **Phân tích dữ liệu lớn trong kinh doanh (079781)**, 3 tín chỉ, **150 giờ**: 60 giờ có hướng dẫn và 90 giờ tự học, trong 7 tuần. Bạn không cần biết lập trình trước. Nếu đã học xác suất thống kê thì Chương 4 và 5 sẽ dễ hơn.\n\n**Tài liệu theo đề cương:**\n\n- Nguyễn Văn Tuấn (2024), *Phân tích dữ liệu với R*, NXB Tổng hợp TP. Hồ Chí Minh. Đây là giáo trình chính.\n- Albright, Winston (2019), *Business Analytics: Data Analysis & Decision Making*, Cengage. Tham khảo cho phần dự báo và ra quyết định.\n- Palmatier, Sridhar (2021), *Marketing Strategy: Based on First Principles and Data Analytics*, Bloomsbury. Tham khảo cho phần phân khúc khách hàng.\n- Lê Văn Phùng (2018), *Cơ sở dữ liệu quan hệ và công nghệ phân tích - thiết kế*, NXB Thông tin và Truyền thông. Tham khảo cho phần SQL.\n- Jovan Pehcevski (chủ biên, 2019), *Big Data Analytics: Methods and Applications*, Arcler Press. Tham khảo cho phần dữ liệu lớn.\n\n**Phần ban biên tập bổ sung.** Đề cương yêu cầu SQL, làm sạch dữ liệu và đạo đức nghề nghiệp trong chuẩn đầu ra, nhưng danh sách chương chưa có bài riêng cho các nội dung này. Khóa học thêm: SQL (Bài 2.2, 3.2), làm sạch dữ liệu (2.3), biểu đồ gây hiểu lầm (2.5), đánh giá mô hình (4.2, 5.1), thử nghiệm A/B (5.3), AI tạo sinh (6.3) và luật dữ liệu (6.4).\n\nBài giảng, ví dụ và câu hỏi do ban biên tập **tự soạn**, không chép từ sách. Cửa hàng trong bộ dữ liệu thực hành là hư cấu. Số liệu ghi \"minh họa\" là số tự đặt; số liệu thật luôn có nguồn đi kèm.\n\n## 2. Học mỗi bài thế nào?\n\n1. **Đọc câu hỏi đầu bài** và viết ra câu trả lời của bạn trước khi học.\n2. **Xem video.** Video do các giảng viên và kênh bên ngoài thực hiện, thuật ngữ và phần mềm có thể khác bài học vài chỗ.\n3. **Tự gõ lại từng câu lệnh**, đừng chỉ đọc. Sau khi chạy đúng, hãy đổi một điều kiện rồi đoán kết quả trước khi chạy lại.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm bài tập cuối chương và quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n\n**Lịch 7 tuần:** mỗi tuần từ 1 đến 6 học một chương (15 giờ). Tuần 7 dành 60 giờ để thực hành và hoàn thành tiểu luận nhóm. Đừng dồn mọi việc vào tuần 7: Bài tập 1 bắt đầu từ tuần 2, Bài tập 2 từ tuần 5.\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Làm việc nhóm | 30% | Bài tập 1: Từ bảng thô đến trang theo dõi |\n| Thuyết trình nhóm | 20% | Bài tập 2: Một dự đoán, một quyết định |\n| Tiểu luận nhóm | 50% | Bài tập 3: Dữ liệu giúp một doanh nghiệp quyết định thế nào? |\n\nĐiểm tổng kết **trên hệ thống** gồm: quiz 30%, bài tập 50% và mức hoàn thành bài học 20%. Quiz là phần tự kiểm tra, đề cương không có. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định theo bảng trên. Đề cương yêu cầu dự **ít nhất 80%** số buổi và đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn thói quen của người phân tích tốt\n\n- **Hỏi trước, tính sau.** Kết quả này sẽ làm ai quyết định khác đi?\n- **Đếm dòng** trước và sau mỗi bước làm sạch, mỗi lần ghép bảng.\n- **So với mốc nền.** Một con số đứng một mình chưa nói lên điều gì.\n- **Bảo vệ người đứng sau dữ liệu.** Mỗi dòng là một con người.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i00_dataset",
      "moduleId": "bda_m00",
      "itemType": "DOCUMENT",
      "title": "Bộ dữ liệu thực hành: cửa hàng trà và cà phê",
      "summary": "Tập lệnh SQL tạo sáu bảng nhỏ, dùng cho mọi bài SQL trong khóa.",
      "externalUrl": "https://sqliteonline.com/",
      "contentText": "Mọi bài SQL trong khóa dùng chung bộ dữ liệu này. Đây là một cửa hàng trà và cà phê trực tuyến **hư cấu**, đủ nhỏ để bạn kiểm tra bằng tay. Khách hàng chỉ có mã, không có tên hay số điện thoại.\n\n## 1. Các bảng\n\n| Bảng | Một dòng là | Số dòng | Ghi chú |\n| :--- | :--- | :---: | :--- |\n| `customers` | Một khách hàng | 10 | HCM là TP. Hồ Chí Minh, HN là Hà Nội, DN là Đà Nẵng |\n| `products` | Một sản phẩm | 5 | Giá tính bằng nghìn đồng |\n| `orders` | Một đơn hàng | 24 | Từ tháng 7 đến tháng 11 năm 2026 |\n| `order_items` | Một món trong một đơn | 41 | Nối với đơn hàng và sản phẩm |\n| `raw_customers` | Một dòng nhập tay | 12 | Cố ý có lỗi, dùng cho Bài 2.3 |\n| `sales` | Một đơn hàng kèm số tiền | 24 | Bảng nhìn (view) tính sẵn từ ba bảng trên |\n\n## 2. Cách nạp\n\n1. Mở [SQLite Online](https://sqliteonline.com/), không cần đăng ký. Chọn SQLite nếu được hỏi.\n2. Dán toàn bộ tập lệnh dưới đây và bấm chạy.\n3. Kiểm tra bằng câu `SELECT COUNT(*) FROM sales;`. Kết quả phải là 24.\n\nNếu đóng trình duyệt, dữ liệu có thể mất. Chỉ cần dán và chạy lại. Trên máy tính, bạn cũng có thể dùng phần mềm SQLite bất kỳ.\n\n## 3. Tập lệnh\n\n```sql\nCREATE TABLE customers (\n  customer_id TEXT PRIMARY KEY, city TEXT, signup_date TEXT, birth_year INTEGER);\nCREATE TABLE products (\n  product_id TEXT PRIMARY KEY, name TEXT, price INTEGER);\nCREATE TABLE orders (\n  order_id INTEGER PRIMARY KEY, customer_id TEXT, order_date TEXT, channel TEXT);\nCREATE TABLE order_items (\n  order_id INTEGER, product_id TEXT, qty INTEGER);\nCREATE TABLE raw_customers (\n  row_no INTEGER, customer_id TEXT, city TEXT, signup_date TEXT, birth_year INTEGER);\n\nINSERT INTO customers VALUES\n ('C01','HCM','2026-03-02',1998),('C02','HCM','2026-03-15',2001),\n ('C03','HN','2026-04-01',1990),('C04','DN','2026-04-20',1985),\n ('C05','HCM','2026-05-05',2004),('C06','HN','2026-06-11',1995),\n ('C07','HCM','2026-07-01',2000),('C08','DN','2026-07-19',1979),\n ('C09','HN','2026-08-08',2003),('C10','HCM','2026-09-10',1993);\nINSERT INTO products VALUES\n ('P1','Coffee',120),('P2','Lotus tea',90),('P3','Cookies',60),\n ('P4','Honey',150),('P5','Bottle',300);\nINSERT INTO orders VALUES\n (1,'C01','2026-07-03','Web'),(2,'C03','2026-07-10','Shopee'),\n (3,'C02','2026-07-18','TikTok'),(4,'C04','2026-07-25','Web'),\n (5,'C01','2026-08-02','Web'),(6,'C05','2026-08-09','TikTok'),\n (7,'C06','2026-08-15','Shopee'),(8,'C03','2026-08-21','Shopee'),\n (9,'C07','2026-08-30','TikTok'),(10,'C01','2026-09-05','Web'),\n (11,'C08','2026-09-12','Web'),(12,'C02','2026-09-14','TikTok'),\n (13,'C09','2026-09-22','Shopee'),(14,'C03','2026-10-03','Shopee'),\n (15,'C01','2026-10-08','Web'),(16,'C06','2026-10-16','Shopee'),\n (17,'C05','2026-10-20','TikTok'),(18,'C09','2026-10-29','Shopee'),\n (19,'C01','2026-11-04','Web'),(20,'C03','2026-11-11','Shopee'),\n (21,'C06','2026-11-11','Shopee'),(22,'C02','2026-11-15','TikTok'),\n (23,'C09','2026-11-22','Shopee'),(24,'C01','2026-11-28','Web');\nINSERT INTO order_items VALUES\n (1,'P1',2),(1,'P3',1),(2,'P2',1),(2,'P4',1),(3,'P3',2),(4,'P5',1),\n (5,'P1',2),(5,'P3',2),(6,'P3',1),(7,'P1',1),(7,'P3',1),(8,'P2',2),\n (8,'P4',1),(9,'P1',1),(10,'P1',3),(10,'P5',1),(11,'P4',2),(12,'P1',1),\n (12,'P3',1),(13,'P2',1),(14,'P2',2),(14,'P4',1),(15,'P1',2),(15,'P3',1),\n (16,'P1',1),(16,'P2',1),(17,'P3',2),(18,'P2',1),(18,'P4',1),(19,'P1',3),\n (19,'P3',2),(20,'P2',3),(20,'P4',2),(20,'P5',1),(21,'P1',2),(21,'P3',1),\n (22,'P1',1),(23,'P2',2),(23,'P3',1),(24,'P1',2),(24,'P4',1);\nINSERT INTO raw_customers VALUES\n (1,'C01','HCM','2026-03-02',1998),(2,'C02',' hcm','2026-03-15',2001),\n (3,'C03','Ha Noi','2026-04-01',1990),(4,'C04','DN','2026-04-20',1985),\n (5,'C05','HCM','05/05/2026',2004),(6,'C06','HN','2026-06-11',1995),\n (7,'C03','HN','2026-04-01',1990),(8,'C07','Hcm ','2026-07-01',2000),\n (9,'C08','DN','2026-07-19',1879),(10,'C09',NULL,'2026-08-08',2003),\n (11,'C10','HCM','2026-09-10',NULL),(12,'C07','Hcm ','2026-07-01',2000);\nCREATE VIEW sales AS\nSELECT o.order_id, o.customer_id, o.order_date, o.channel,\n       SUM(i.qty * p.price) AS amount\nFROM orders o\nJOIN order_items i ON i.order_id = o.order_id\nJOIN products p ON p.product_id = i.product_id\nGROUP BY o.order_id;\n```",
      "config": {},
      "estimatedMinutes": 15,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i00_r4ds",
      "moduleId": "bda_m00",
      "itemType": "DOCUMENT",
      "title": "Sách mở: R for Data Science, bản 2",
      "summary": "Sách tiếng Anh đọc miễn phí, dạy R từ biểu đồ đến làm sạch dữ liệu.",
      "externalUrl": "https://r4ds.hadley.nz/",
      "contentText": "Trang [R for Data Science](https://r4ds.hadley.nz/) cho đọc toàn bộ sách trực tuyến miễn phí. Bạn có thể đối chiếu phần trực quan hóa với Bài 2.4, phần biến đổi dữ liệu với Bài 3.2, và phần làm sạch với Bài 2.3. Sách dùng bộ gói tidyverse, còn các ví dụ trong khóa này dùng R cơ bản để bạn không phải cài thêm gì. Muốn thử R mà chưa cài, bạn có thể tìm một dịch vụ R trực tuyến; nếu cài máy, hãy tải R từ trang chính thức của dự án R.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i01_types",
      "moduleId": "bda_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Phân tích dữ liệu trả lời được những loại câu hỏi nào?",
      "summary": "Dữ liệu, thông tin, quyết định và bốn loại phân tích: mô tả, chẩn đoán, dự đoán, đề xuất.",
      "externalUrl": "https://www.youtube.com/watch?v=FF58y6x2KLA",
      "contentText": "> Câu hỏi của bài: **doanh thu tháng 11 của một cửa hàng tăng gấp đôi. Chủ quán hỏi bạn \"vì sao\" và \"tháng 12 nên làm gì\". Bạn cần những loại phân tích nào?**\n\nHọc xong bài này, bạn phân biệt dữ liệu, thông tin và hiểu biết; gọi đúng tên bốn loại phân tích cho một câu hỏi kinh doanh *(CLO1, CLO3)*.\n\n## 1. Từ con số đến quyết định\n\n- **Dữ liệu (data)** là những ghi chép rời: \"đơn số 20, ngày 11/11, 870 nghìn đồng\".\n- **Thông tin (information)** là dữ liệu đã được sắp xếp để trả lời một câu hỏi: \"doanh thu tháng 11 là 2.400 nghìn đồng\".\n- **Hiểu biết (insight)** là điều giúp bạn hành động khác đi: \"hơn một phần ba doanh thu tháng 11 đến từ một đơn hàng, nên chưa thể coi đó là xu hướng\".\n\n**Phân tích dữ liệu kinh doanh (business analytics)** là việc dùng dữ liệu, thống kê và công cụ máy tính để ra quyết định tốt hơn. Điểm đến là quyết định. Một biểu đồ đẹp mà không ai làm gì khác đi thì chưa có giá trị.\n\n\n## 2. Bốn loại phân tích\n\n| Loại | Câu hỏi | Ví dụ ở cửa hàng | Cần gì |\n| :--- | :--- | :--- | :--- |\n| **Mô tả** (descriptive) | Chuyện gì đã xảy ra? | Doanh thu từng tháng, từng kênh | Dữ liệu sạch, SQL, biểu đồ |\n| **Chẩn đoán** (diagnostic) | Vì sao xảy ra? | Tháng 11 tăng do nhiều đơn hơn hay do đơn lớn hơn? | Tách nhỏ, so sánh, đặt giả thuyết |\n| **Dự đoán** (predictive) | Điều gì có thể xảy ra? | Khách nào sắp ngừng mua? | Dữ liệu quá khứ, mô hình, cách đo sai số |\n| **Đề xuất** (prescriptive) | Nên làm gì? | Gửi ưu đãi cho ai để lãi nhất? | Dự đoán, chi phí, ràng buộc, thử nghiệm |\n\nBốn loại nối tiếp nhau. Mô tả sai thì dự đoán cũng sai. Vì vậy các chương sau đi đúng thứ tự này: Chương 2 và 3 về làm sạch, trực quan hóa và mô tả; Chương 4 và 5 về dự đoán; Chương 6 về khai thác dữ liệu và trách nhiệm.\n\n> [!EXAMPLE] Ví dụ 1: Doanh thu tháng 11 tăng gấp đôi\n> Cửa hàng luyện tập của khóa học bán 1.200 nghìn đồng trong tháng 10 và 2.400 nghìn đồng trong tháng 11.\n> **Mô tả:** tăng 100%.\n> **Chẩn đoán:** số đơn chỉ tăng từ 5 lên 6, còn một đơn ngày 11/11 trị giá 870 nghìn đồng, bằng khoảng 36% cả tháng. Doanh thu tăng chủ yếu vì đơn lớn hơn.\n> **Đề xuất:** chưa nên nhập hàng gấp đôi cho tháng 12. Hãy hỏi khách hàng đó mua để làm gì, rồi mới quyết định.\n\n> [!TIP] Mẹo đặt câu hỏi\n> Trước khi mở bảng tính, hãy viết một câu theo mẫu: \"Nếu kết quả là A thì tôi sẽ làm X, nếu là B thì tôi sẽ làm Y\". Không viết được câu này nghĩa là bạn chưa có câu hỏi kinh doanh.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i01_bigdata",
      "moduleId": "bda_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Khi nào dữ liệu được gọi là \"lớn\"?",
      "summary": "Năm chữ V, ba dạng dữ liệu, kho dữ liệu, hồ dữ liệu và xử lý phân tán.",
      "externalUrl": "https://www.youtube.com/watch?v=K9VZHF0LD00",
      "contentText": "> Câu hỏi của bài: **chín tháng đầu năm 2026, người mua trên bốn sàn thương mại điện tử ở Việt Nam đã nhận hơn 3 tỷ sản phẩm. Vì sao một bảng Excel không thể chứa nổi các giao dịch đó, và chủ một quán nhỏ có cần \"dữ liệu lớn\" không?**\n\nHọc xong bài này, bạn giải thích năm đặc điểm của dữ liệu lớn, phân biệt kho dữ liệu với hồ dữ liệu, và biết khi nào chưa cần đến dữ liệu lớn *(CLO1)*.\n\n## 1. Năm chữ V\n\n| Chữ V | Nghĩa | Ví dụ |\n| :--- | :--- | :--- |\n| Volume | Khối lượng rất lớn | Hàng tỷ lượt bán trên các sàn |\n| Velocity | Tốc độ sinh ra và xử lý | Ngân hàng phải cảnh báo lừa đảo ngay khi khách bấm chuyển tiền |\n| Variety | Nhiều dạng khác nhau | Đơn hàng, ảnh, bình luận, vị trí |\n| Veracity | Độ tin cậy | Đánh giá ảo, tài khoản trùng |\n| Value | Giá trị khi dùng | Giảm hàng tồn, bớt gian lận |\n\nExcel có tối đa 1.048.576 dòng trên một trang tính. Con số đó rất nhiều với một quán nhỏ, nhưng quá ít cho hàng tỷ giao dịch. Một định nghĩa dễ nhớ: **dữ liệu là \"lớn\" khi công cụ quen thuộc của bạn không còn lưu và xử lý kịp**.\n\n## 2. Ba dạng dữ liệu\n\n- **Có cấu trúc:** nằm gọn trong hàng và cột, như bảng đơn hàng. Truy vấn bằng SQL rất nhanh.\n- **Bán cấu trúc:** có nhãn nhưng không đều, như tệp JSON từ ứng dụng.\n- **Phi cấu trúc:** văn bản, ảnh, âm thanh, video. Phải xử lý trước mới phân tích được (xem Bài 6.3).\n\n## 3. Dữ liệu được cất và xử lý ở đâu?\n\n- **Cơ sở dữ liệu vận hành** ghi từng giao dịch trong ngày, ví dụ phần mềm bán hàng.\n- **Kho dữ liệu (data warehouse)** gom dữ liệu đã làm sạch từ nhiều nguồn, sắp theo bảng, để làm báo cáo.\n- **Hồ dữ liệu (data lake)** giữ dữ liệu thô đủ mọi dạng, rẻ và linh hoạt, nhưng dễ thành \"đầm lầy\" nếu không ai ghi chú.\n- **Xử lý phân tán** chia việc cho nhiều máy cùng làm. [Apache Hadoop](https://hadoop.apache.org/) và [Apache Spark](https://spark.apache.org/) là hai dự án mã nguồn mở nổi tiếng cho việc này.\n\nÝ tưởng của xử lý phân tán rất đời thường. Muốn đếm số trang của 10.000 cuốn sách, một người đếm sẽ rất lâu. Một trăm người, mỗi người đếm 100 cuốn rồi cộng lại, thì nhanh hơn nhiều.\n\n\n> [!TIP] Góc nhìn Việt Nam: hệ thống cảnh báo chuyển tiền\n> Hệ thống SIMO của Ngân hàng Nhà nước cho phép các ngân hàng chia sẻ thông tin về tài khoản đáng ngờ. Tính đến 20/12/2026, hệ thống đã gửi hơn 8,9 triệu lượt cảnh báo tới khách hàng. Khoảng 3,6 triệu lượt khách đã dừng hoặc hủy giao dịch, với tổng số tiền hơn 11.900 tỷ đồng. Đây là dữ liệu lớn có đủ cả tốc độ và giá trị.\n> Nguồn: [VietnamPlus, 23/12/2026](https://www.vietnamplus.vn/hon-36-trieu-luot-khach-hang-dung-huy-giao-dich-sau-canh-bao-rui-ro-trong-hoat-dong-thanh-toan-post1156334.vnp); [Doanh nhân Pháp luật, 28/10/2026, số liệu của Metric](https://doanhnhan.baophapluat.vn/thuong-mai-dien-tu-viet-nam-dat-442-000-ty-dong-sau-9-thang-cuoc-dua-dang-chuyen-sang-hang-gia-tri-cao.html)\n\n> [!WARNING] Lớn chưa chắc đúng\n> Một triệu đánh giá từ người mua trên mạng vẫn không nói được gì về người chưa bao giờ mua trên mạng. Dữ liệu lớn làm giảm sai số ngẫu nhiên nhưng không sửa được **sai lệch trong cách thu thập**. Một mẫu nhỏ chọn đúng cách thường đáng tin hơn một núi dữ liệu lệch.\n\n**Vậy quán nhỏ có cần dữ liệu lớn không?** Thường là chưa. Vài nghìn đơn hàng nằm gọn trong Excel hoặc một tệp SQLite. Cách nghĩ trong khóa này dùng được cho cả hai: câu lệnh SQL bạn viết cho 24 đơn hàng cũng là câu lệnh chạy trên hàng triệu đơn.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i01_tools",
      "moduleId": "bda_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Nên chọn công cụ nào cho việc nào?",
      "summary": "So sánh bảng tính, SQL, R, Python, công cụ báo cáo và Analytic Solver; chuẩn bị môi trường thực hành miễn phí.",
      "externalUrl": "https://www.youtube.com/watch?v=ArNWBE0WC_4",
      "contentText": "> Câu hỏi của bài: **tin tuyển dụng ghi \"biết Excel, SQL, R hoặc Python, Power BI\". Bạn chỉ có bảy tuần. Nên học cái gì trước, và mỗi thứ dùng để làm gì?**\n\nHọc xong bài này, bạn chọn được công cụ theo nhiệm vụ, và chạy được câu lệnh SQL đầu tiên trên trình duyệt *(CLO1, CLO2)*.\n\n## 1. Chọn theo nhiệm vụ\n\n| Công cụ | Giỏi việc gì | Yếu ở đâu |\n| :--- | :--- | :--- |\n| Excel, Google Sheets | Xem nhanh, tính nhỏ, bảng tổng hợp (PivotTable) | Khó lặp lại, dễ sửa nhầm ô, giới hạn số dòng |\n| SQL | Lấy, lọc, ghép, tổng hợp dữ liệu từ cơ sở dữ liệu | Không vẽ biểu đồ, ít hàm thống kê |\n| R | Thống kê, biểu đồ, mô hình; công cụ của giáo trình chính | Cần làm quen với việc viết lệnh |\n| Python | Tự động hóa, học máy, dữ liệu văn bản và ảnh | Cần học lập trình nhiều hơn |\n| Power BI, Data Studio | Báo cáo và bảng điều khiển cập nhật tự động | Không sửa được dữ liệu sai từ gốc |\n| Analytic Solver | Tối ưu, mô phỏng, khai thác dữ liệu ngay trong Excel | Phần mềm trả phí, có bản dùng thử |\n\nĐề cương nhắc đến Analytics Solver Basic. Đây là phần mở rộng của Excel do công ty Frontline Systems làm. Trang chủ của hãng giới thiệu bản dùng thử 15 ngày. Nếu bạn không có bản quyền, mọi bài trong khóa này đều làm được bằng SQL và R, hoàn toàn miễn phí. Looker Studio của Google nay mang tên **Data Studio** và có bản miễn phí.\n\n> Nguồn: [Frontline Systems](https://www.solver.com/); [Tài liệu Data Studio của Google](https://docs.cloud.google.com/data-studio)\n\n## 2. Thứ tự học trong bảy tuần\n\n1. **Tuần 1 và 2:** SQL cơ bản và làm sạch dữ liệu. Phần lớn thời gian của người phân tích nằm ở đây.\n2. **Tuần 2 và 3:** biểu đồ, tổng hợp, chỉ số kinh doanh.\n3. **Tuần 4 trở đi:** R cho hồi quy, phân cụm, dự báo và đánh giá mô hình.\n\n## 3. Chạy câu lệnh đầu tiên\n\nMở [SQLite Online](https://sqliteonline.com/), trang này chạy ngay trên trình duyệt và không cần đăng ký. Dán toàn bộ tập lệnh trong mục **Bộ dữ liệu thực hành** (phần Tổng quan) rồi bấm chạy. Sau đó, xóa phần cũ và chạy câu lệnh này:\n\n```sql\nSELECT customer_id, city, signup_date\nFROM customers\nLIMIT 3;\n```\n\n```text\ncustomer_id  city  signup_date\nC01          HCM   2026-03-02\nC02          HCM   2026-03-15\nC03          HN    2026-04-01\n```\n\nThấy ba dòng như trên là bạn đã sẵn sàng. Các kết quả in trong khóa học dùng dấu chấm cho số thập phân, vì máy tính in ra như vậy.\n\n> [!EXAMPLE] Ví dụ 2: Ba yêu cầu, ba công cụ\n> **Sếp cần tổng doanh thu tuần này trong 5 phút:** Excel.\n> **Mỗi sáng cần danh sách khách 90 ngày chưa mua, lấy từ hệ thống bán hàng:** SQL, vì câu lệnh chạy lại được mỗi ngày.\n> **Cần biết chi quảng cáo thêm thì doanh thu tăng bao nhiêu:** R, vì cần hồi quy và khoảng dự báo.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i01_eda",
      "moduleId": "bda_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.4: Gặp một bộ dữ liệu lạ, nhìn gì trước?",
      "summary": "Phân tích khám phá (EDA): kiểu biến, trung vị, độ phân tán, giá trị ngoại lai và năm câu hỏi đầu tiên.",
      "externalUrl": "https://www.youtube.com/watch?v=ORnXrPO8CbY",
      "contentText": "> Câu hỏi của bài: **một đơn hàng trung bình của cửa hàng là 285 nghìn đồng. Bạn có nên lấy con số đó làm \"đơn hàng điển hình\" không?**\n\nHọc xong bài này, bạn mô tả được một bộ dữ liệu mới bằng năm câu hỏi, và chọn đúng giữa trung bình và trung vị *(CLO1, CLO2)*.\n\n## 1. EDA là gì?\n\n**Phân tích khám phá dữ liệu (exploratory data analysis, EDA)** là bước nhìn, đếm và vẽ trước khi lập mô hình. Bạn chưa chứng minh điều gì, chỉ làm quen và tìm chỗ lạ.\n\nTrước hết, hãy gọi đúng tên **kiểu biến**, vì kiểu biến quyết định cách tính và cách vẽ:\n\n- **Định tính:** kênh bán, thành phố. Chỉ đếm và tính tỉ lệ.\n- **Định lượng:** số tiền, số lượng. Tính được trung bình, độ phân tán.\n- **Thời gian:** ngày đặt hàng. Phải sắp theo thứ tự.\n- **Mã nhận dạng:** mã khách, số điện thoại. Trông giống số nhưng cộng lại thì vô nghĩa.\n\n## 2. Năm câu hỏi đầu tiên\n\n1. **Một dòng là gì?** Một khách, một đơn, hay một món trong đơn? Nhầm chỗ này thì mọi phép đếm đều sai.\n2. **Có bao nhiêu dòng, từ ngày nào đến ngày nào?**\n3. **Cột nào thiếu dữ liệu, có dòng trùng không?**\n4. **Giá trị nhỏ nhất, lớn nhất có hợp lý không?** Tuổi 147 hay số tiền âm là dấu hiệu cần hỏi lại.\n5. **Phân phối lệch hay cân?** So sánh trung bình với trung vị.\n\n## 3. Trung bình, trung vị và giá trị ngoại lai\n\nĐây là giá trị của 24 đơn hàng trong bộ dữ liệu thực hành (nghìn đồng), đọc bằng R:\n\n```r\namount <- c(300,240,120,300,360,60,180,330,120,660,300,180,\n            90,330,300,210,120,240,480,870,300,120,240,390)\nsummary(amount)\nIQR(amount)\nboxplot.stats(amount)[[\"out\"]]\n```\n\n```text\n   Min. 1st Qu.  Median    Mean 3rd Qu.    Max.\n     60     165     270     285     330     870\n[1] 165\n[1] 660 870\n```\n\nTrung bình là 285 còn trung vị là 270, nên trung bình bị vài đơn lớn kéo lên. **Quy tắc hộp** coi một giá trị là ngoại lai khi nó cao hơn $Q_3 + 1{,}5 \\times IQR$ hoặc thấp hơn $Q_1 - 1{,}5 \\times IQR$. Ở đây, khoảng tứ phân vị là $IQR = 330 - 165 = 165$, nên ngưỡng trên là $330 + 1{,}5 \\times 165 = 577{,}5$. Hai đơn 660 và 870 vượt ngưỡng.\n\n\n> [!EXAMPLE] Ví dụ 3: Đơn hàng điển hình là bao nhiêu?\n> Bỏ hai đơn ngoại lai, trung bình của 22 đơn còn lại chỉ là 241,4 nghìn đồng, trong khi trung vị thay đổi ít hơn.\n> **Kết luận:** khi muốn nói về khách \"bình thường\", hãy dùng trung vị 270. Khi muốn ước tính tổng doanh thu, hãy dùng trung bình, vì tổng bằng trung bình nhân số đơn.\n\n> [!WARNING] Đừng xóa ngoại lai cho đẹp\n> Giá trị ngoại lai có thể là lỗi nhập liệu, cũng có thể là khách hàng tốt nhất của bạn. Hãy tra lại nguồn trước. Chỉ xóa khi chứng minh được là sai, và luôn ghi lại bạn đã xóa gì, vì sao.\n\n> Nguồn: [R for Data Science, bản 2, Wickham và cộng sự](https://r4ds.hadley.nz/)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Xếp loại phân tích cho từng câu: (a) Tháng nào bán chạy nhất? (b) Vì sao khách ở Đà Nẵng mua ít? (c) Tuần sau cần bao nhiêu hộp cà phê?\n2. Cho biết kiểu biến: mã đơn hàng, số lượng, kênh bán, ngày đặt.\n3. Lương của 5 nhân viên (triệu đồng) là 8, 9, 9, 10, 44. Tính trung bình và trung vị. Số nào nên ghi trong tin tuyển dụng?\n\n\n> **Đáp án:** **(1)** a là mô tả, b là chẩn đoán, c là dự đoán. **(2)** Mã nhận dạng; định lượng; định tính; thời gian. **(3)** Trung bình 16, trung vị 9. Nên ghi 9, vì bốn trong năm người nhận dưới 16.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i01_fc",
      "moduleId": "bda_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Thuật ngữ nền tảng (8 thẻ)",
      "summary": "Bốn loại phân tích, năm chữ V, công cụ và EDA.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "bda_fc01_1",
            "front": "Phân tích mô tả trả lời câu hỏi gì?",
            "back": "Chuyện gì đã xảy ra?"
          },
          {
            "id": "bda_fc01_2",
            "front": "Phân tích chẩn đoán trả lời câu hỏi gì?",
            "back": "Vì sao chuyện đó xảy ra?"
          },
          {
            "id": "bda_fc01_3",
            "front": "Phân tích dự đoán trả lời câu hỏi gì?",
            "back": "Điều gì có thể xảy ra?"
          },
          {
            "id": "bda_fc01_4",
            "front": "Phân tích đề xuất trả lời câu hỏi gì?",
            "back": "Nên làm gì?"
          },
          {
            "id": "bda_fc01_5",
            "front": "Năm chữ V của dữ liệu lớn",
            "back": "Volume, Velocity, Variety, Veracity, Value"
          },
          {
            "id": "bda_fc01_6",
            "front": "Kho dữ liệu khác hồ dữ liệu ở điểm nào?",
            "back": "Kho chứa dữ liệu đã làm sạch theo bảng; hồ chứa dữ liệu thô đủ mọi dạng"
          },
          {
            "id": "bda_fc01_7",
            "front": "EDA là gì?",
            "back": "Nhìn, đếm và vẽ dữ liệu trước khi lập mô hình"
          },
          {
            "id": "bda_fc01_8",
            "front": "Khi nào dùng trung vị thay cho trung bình?",
            "back": "Khi dữ liệu lệch hoặc có giá trị ngoại lai"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i01_quiz",
      "moduleId": "bda_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Thuật ngữ và khám phá dữ liệu (8 câu • 15 phút)",
      "summary": "Kiểm tra bốn loại phân tích, đặc điểm của dữ liệu lớn, công cụ và EDA.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 15,
        "questions": [
          {
            "id": "bda_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Chữ V nào nói về độ tin cậy của dữ liệu?",
            "options": [
              {
                "id": "a",
                "text": "Velocity"
              },
              {
                "id": "b",
                "text": "Variety"
              },
              {
                "id": "c",
                "text": "Veracity"
              },
              {
                "id": "d",
                "text": "Volume"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Veracity là độ tin cậy, ví dụ có đánh giá ảo hay tài khoản trùng hay không.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bda_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Dữ liệu nào sau đây là dữ liệu phi cấu trúc?",
            "options": [
              {
                "id": "a",
                "text": "Bình luận của khách trên mạng xã hội"
              },
              {
                "id": "b",
                "text": "Bảng đơn hàng có mã đơn, ngày và số tiền"
              },
              {
                "id": "c",
                "text": "Danh sách sản phẩm kèm giá bán"
              },
              {
                "id": "d",
                "text": "Bảng chấm công của nhân viên"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Văn bản tự do không nằm sẵn trong hàng và cột, nên phải xử lý trước khi phân tích.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bda_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Câu hỏi \"Vì sao tỉ lệ bỏ giỏ hàng tăng trong tuần này?\" thuộc loại phân tích nào?",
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
            "explanation": "Câu hỏi \"vì sao\" tìm nguyên nhân của một việc đã xảy ra, đó là phân tích chẩn đoán.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bda_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Công việc nào phù hợp với SQL nhất?",
            "options": [
              {
                "id": "a",
                "text": "Vẽ một biểu đồ nhiều màu cho tờ rơi"
              },
              {
                "id": "b",
                "text": "Nhận diện khuôn mặt trong ảnh"
              },
              {
                "id": "c",
                "text": "Viết thư cảm ơn khách hàng"
              },
              {
                "id": "d",
                "text": "Mỗi sáng lấy danh sách khách 90 ngày chưa mua từ cơ sở dữ liệu"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "SQL mạnh ở việc lấy và lọc dữ liệu từ cơ sở dữ liệu, và câu lệnh chạy lại được mỗi ngày.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bda_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Một khảo sát có 1 triệu người trả lời, tất cả đều là người dùng một ứng dụng mua sắm. Kết luận nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Mẫu lớn như vậy thì chắc chắn đại diện cho toàn dân"
              },
              {
                "id": "b",
                "text": "Chỉ cần thêm 1 triệu người dùng ứng dụng nữa là hết lệch"
              },
              {
                "id": "c",
                "text": "Dữ liệu lớn không cần kiểm tra cách thu thập"
              },
              {
                "id": "d",
                "text": "Kết quả vẫn có thể lệch nếu dùng để nói về toàn dân"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Cỡ mẫu lớn giảm sai số ngẫu nhiên, nhưng không sửa được sai lệch do chỉ hỏi một nhóm người.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bda_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Giá trị 5 đơn hàng (nghìn đồng) là 100, 120, 130, 150, 900. Số nào mô tả tốt nhất một đơn hàng điển hình?",
            "options": [
              {
                "id": "a",
                "text": "Trung bình, bằng 280"
              },
              {
                "id": "b",
                "text": "Giá trị lớn nhất, bằng 900"
              },
              {
                "id": "c",
                "text": "Trung vị, bằng 130"
              },
              {
                "id": "d",
                "text": "Tổng, bằng 1.400"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đơn 900 kéo trung bình lên 280, cao hơn bốn trong năm đơn. Trung vị 130 sát với phần lớn đơn hàng hơn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bda_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Doanh thu tháng 11 gấp đôi tháng 10, nhưng 36% đến từ một đơn hàng. Bạn nên khuyên chủ quán điều gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Tìm hiểu đơn hàng đó rồi mới quyết định nhập hàng"
              },
              {
                "id": "b",
                "text": "Nhập hàng gấp đôi cho tháng 12"
              },
              {
                "id": "c",
                "text": "Xóa đơn hàng đó khỏi sổ bán hàng"
              },
              {
                "id": "d",
                "text": "Tăng giá mọi sản phẩm vì nhu cầu tăng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Một đơn hàng lớn chưa tạo thành xu hướng. Cần biết lý do mua trước khi đổi kế hoạch, và không xóa dữ liệu thật.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "bda_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Tứ phân vị thứ nhất là 100, thứ ba là 200. Theo quy tắc hộp, giá trị nào là ngoại lai?",
            "options": [
              {
                "id": "a",
                "text": "340"
              },
              {
                "id": "b",
                "text": "360"
              },
              {
                "id": "c",
                "text": "250"
              },
              {
                "id": "d",
                "text": "20"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "IQR = 200 - 100 = 100. Ngưỡng trên là 200 + 1,5 × 100 = 350, ngưỡng dưới là 100 - 150 = -50. Chỉ 360 nằm ngoài.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i02_model",
      "moduleId": "bda_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Làm sao biến một nỗi lo của sếp thành câu hỏi cho dữ liệu?",
      "summary": "Mô hình phân tích kinh doanh sáu bước và tình huống tài khoản tiết kiệm của một ngân hàng.",
      "externalUrl": "https://www.youtube.com/watch?v=OUVk-e65MEo",
      "contentText": "> Câu hỏi của bài: **một ngân hàng gọi hơn 45.000 cuộc điện thoại mời gửi tiết kiệm, và gần 9 trong 10 người từ chối. Nên hỏi dữ liệu điều gì để đợt gọi sau bớt phí công?**\n\nHọc xong bài này, bạn dùng mô hình sáu bước để chuyển một vấn đề kinh doanh thành câu hỏi đo được *(CLO1, CLO3)*.\n\n## 1. Mô hình sáu bước\n\n| Bước | Việc cần làm | Sản phẩm |\n| :---: | :--- | :--- |\n| 1 | **Quyết định:** ai sẽ quyết định điều gì, khi nào? | Một câu quyết định |\n| 2 | **Câu hỏi:** viết lại thành câu hỏi đo được | Chỉ số, đối tượng, thời gian |\n| 3 | **Dữ liệu:** cần cột nào, lấy ở đâu, có được phép không? | Danh sách nguồn |\n| 4 | **Chuẩn bị:** làm sạch, ghép bảng | Bảng phân tích |\n| 5 | **Phân tích:** bắt đầu từ cách đơn giản nhất | Bảng, biểu đồ, mô hình |\n| 6 | **Hành động:** đề xuất và cách kiểm tra lại | Đề xuất kèm chỉ số theo dõi |\n\nNgười mới thường nhảy thẳng vào bước 5. Phần lớn các dự án hỏng lại hỏng ở bước 1 và 2: phân tích rất kỹ một câu hỏi mà không ai cần.\n\n## 2. Thế nào là một câu hỏi đo được?\n\nMột câu hỏi tốt có đủ bốn phần: **chỉ số** nào, của **ai**, trong **thời gian** nào, **so với** cái gì. Hãy so sánh:\n\n- Mơ hồ: \"Khách hàng có hài lòng không?\"\n- Đo được: \"Tỉ lệ khách mua lại trong 60 ngày của kênh Web trong quý 3 có cao hơn kênh TikTok không?\"\n\n> [!EXAMPLE] Ví dụ 1: Tài khoản tiết kiệm có kỳ hạn\n> Bộ dữ liệu Bank Marketing của Đại học California, Irvine (UCI) ghi các cuộc gọi tiếp thị của một ngân hàng Bồ Đào Nha: 45.211 dòng, 16 đặc điểm như tuổi, nghề, số dư, tháng gọi, và kết quả khách có gửi tiết kiệm hay không.\n> **Quyết định:** tháng tới gọi cho ai trước, khi chỉ có 10 nhân viên?\n> **Mô tả:** 5.289 khách đồng ý, tức 11,7%.\n> **Câu hỏi đo được:** nhóm khách nào có tỉ lệ đồng ý cao hơn hẳn mức 11,7%?\n> **Hành động:** gọi nhóm đó trước, rồi so tỉ lệ đồng ý với đợt cũ.\n> Nguồn: [UCI, Bank Marketing](https://archive.ics.uci.edu/dataset/222/bank+marketing); [Keles & Keles, 2015](https://arxiv.org/pdf/1511.03532)\n\n\n> [!WARNING] Một cột \"gian lận\" trong dữ liệu\n> Bộ dữ liệu này có cột thời lượng cuộc gọi. Khách đồng ý thường nói chuyện lâu hơn, nên cột này dự đoán rất giỏi. Nhưng trước khi gọi thì chưa ai biết cuộc gọi dài bao lâu. Tài liệu của bộ dữ liệu khuyên bỏ cột đó nếu muốn có mô hình dùng được thật. Bài 5.1 sẽ gọi tên lỗi này.\n> Nguồn: [Tài liệu gói nlpred, CRAN](https://search.r-project.org/CRAN/refmans/nlpred/html/bank.html)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i02_sql",
      "moduleId": "bda_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Hỏi cơ sở dữ liệu bằng SQL thế nào?",
      "summary": "SELECT, WHERE, ORDER BY, LIMIT, NULL và thứ tự thực hiện của một câu truy vấn.",
      "externalUrl": "https://www.youtube.com/watch?v=FUotBX7zNs8",
      "contentText": "> Câu hỏi của bài: **chủ quán nhắn: \"Cho anh ba đơn lớn nhất từ tháng 10 đến nay\". Bạn viết câu lệnh nào để máy trả lời trong một giây?**\n\nHọc xong bài này, bạn viết được câu truy vấn lọc, sắp xếp và giới hạn số dòng trên một bảng *(CLO2)*.\n\n## 1. Đọc SQL như đọc một câu\n\n**SQL** (Structured Query Language) là ngôn ngữ để hỏi cơ sở dữ liệu quan hệ. Bạn nói **muốn gì**, còn máy tự tìm cách lấy. Bộ dữ liệu thực hành có một bảng nhìn tổng hợp tên là `sales`, mỗi dòng là một đơn hàng, cột `amount` tính bằng nghìn đồng.\n\n```sql\nSELECT order_id, customer_id, order_date, amount\nFROM sales\nWHERE order_date >= '2026-10-01'\nORDER BY amount DESC\nLIMIT 3;\n```\n\n```text\norder_id  customer_id  order_date  amount\n20        C03          2026-11-11  870\n19        C01          2026-11-04  480\n24        C01          2026-11-28  390\n```\n\nĐọc lần lượt: **lấy** bốn cột, **từ** bảng nhìn `sales`, **chỉ những dòng** có ngày từ 1/10/2026, **sắp theo** số tiền giảm dần, **dừng ở** ba dòng.\n\n## 2. Viết điều kiện\n\n| Muốn nói | Viết |\n| :--- | :--- |\n| Bằng đúng một giá trị | `channel = 'Web'` |\n| Nằm trong danh sách | `channel IN ('Web', 'Shopee')` |\n| Trong một khoảng | `amount BETWEEN 200 AND 400` |\n| Bắt đầu bằng một chuỗi | `order_date LIKE '2026-11%'` |\n| Hai điều kiện cùng đúng | `channel = 'Web' AND amount > 300` |\n| Ô trống | `city IS NULL` |\n\n> [!EXAMPLE] Ví dụ 2: Khách TikTok mua đơn từ 120 nghìn đồng trở lên\n> Điều kiện cần viết là `channel = 'TikTok' AND amount >= 120`. Trong 6 đơn TikTok, 5 đơn thỏa mãn; chỉ đơn số 6 trị giá 60 bị loại.\n\n> [!TIP] Máy không đọc theo thứ tự bạn viết\n> Thứ tự thực hiện là FROM, WHERE, GROUP BY, HAVING, SELECT, ORDER BY, LIMIT. Nhớ thứ tự này, bạn sẽ hiểu vì sao điều kiện về từng dòng phải nằm ở WHERE, còn điều kiện về tổng phải nằm ở HAVING (Bài 3.2).\n\n## 3. NULL không phải là số 0\n\n`NULL` nghĩa là **không biết**. So sánh \"không biết\" với bất cứ thứ gì đều ra \"không biết\", nên `city = NULL` không trả về dòng nào. Bạn phải viết `IS NULL`. Hàm đếm cũng khác nhau: `COUNT(*)` đếm mọi dòng, còn `COUNT(city)` bỏ qua ô trống.\n\n```sql\nSELECT COUNT(*) AS total_rows, COUNT(city) AS rows_with_city\nFROM raw_customers;\n```\n\n```text\ntotal_rows  rows_with_city\n12          11\n```\n\n> Nguồn: [SQLite Tutorial](https://www.sqlitetutorial.net/); [W3Schools SQL](https://www.w3schools.com/sql/)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i02_clean",
      "moduleId": "bda_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Dữ liệu bẩn trông như thế nào và dọn ra sao?",
      "summary": "Sáu loại lỗi dữ liệu, cách tìm bằng SQL, cách sửa và nhật ký làm sạch.",
      "externalUrl": "https://www.youtube.com/watch?v=dpSX-RgOBLo",
      "contentText": "> Câu hỏi của bài: **bảng khách hàng ghi \"HCM\", \" hcm\" và \"Hcm \". Với bạn đó là một thành phố. Với máy tính thì là mấy?**\n\nHọc xong bài này, bạn tìm được sáu loại lỗi dữ liệu thường gặp, sửa bằng SQL và ghi nhật ký làm sạch *(CLO2, CLO4)*.\n\n## 1. Sáu loại lỗi\n\nBảng `raw_customers` có 12 dòng và được cài sẵn đủ sáu loại lỗi:\n\n| Loại lỗi | Ví dụ trong bảng | Cách xử lý |\n| :--- | :--- | :--- |\n| Trùng lặp | Khách C07 xuất hiện hai lần | Giữ một dòng |\n| Viết không thống nhất | \" hcm\", \"Hcm \", \"Ha Noi\" và \"HN\" | Bỏ khoảng trắng, đổi về một mã |\n| Thiếu dữ liệu | C09 không có thành phố | Hỏi lại, hoặc để NULL và ghi chú |\n| Sai định dạng | Ngày của C05 ghi 05/05/2026 | Đổi về năm-tháng-ngày |\n| Giá trị vô lý | C08 sinh năm 1879 | Tra lại hồ sơ gốc |\n| Mâu thuẫn giữa các bảng | Khách có đơn hàng nhưng không có trong danh sách | Đối chiếu mã khách |\n\n## 2. Tìm lỗi trước, sửa sau\n\nĐếm theo nhóm là cách nhanh nhất để thấy chỗ viết không thống nhất:\n\n```sql\nSELECT '[' || city || ']' AS city_text, COUNT(*) AS n\nFROM raw_customers\nGROUP BY city\nORDER BY n DESC, city_text;\n```\n\n```text\ncity_text  n\n[HCM]      3\n[DN]       2\n[HN]       2\n[Hcm ]     2\nNULL       1\n[ hcm]     1\n[Ha Noi]   1\n```\n\nDấu ngoặc vuông giúp bạn nhìn thấy khoảng trắng thừa. Ba thành phố đã biến thành sáu cách viết, chưa kể một ô trống. Tiếp theo, tìm khách bị trùng:\n\n```sql\nSELECT customer_id, COUNT(*) AS n\nFROM raw_customers\nGROUP BY customer_id\nHAVING COUNT(*) > 1;\n```\n\n```text\ncustomer_id  n\nC03          2\nC07          2\n```\n\n## 3. Sửa trên bản sao\n\nKhông sửa trực tiếp bảng gốc. Hãy tạo bảng mới, để lúc nào cũng quay lại được:\n\n```sql\nCREATE TABLE clean_customers AS\nSELECT customer_id,\n       CASE\n         WHEN UPPER(TRIM(city)) = 'HCM' THEN 'HCM'\n         WHEN UPPER(TRIM(city)) IN ('HN', 'HA NOI') THEN 'HN'\n         ELSE UPPER(TRIM(city))\n       END AS city,\n       CASE\n         WHEN signup_date LIKE '__/__/____'\n         THEN SUBSTR(signup_date, 7, 4) || '-' || SUBSTR(signup_date, 4, 2)\n              || '-' || SUBSTR(signup_date, 1, 2)\n         ELSE signup_date\n       END AS signup_date,\n       CASE WHEN birth_year BETWEEN 1920 AND 2012 THEN birth_year END AS birth_year\nFROM raw_customers\nGROUP BY customer_id;\n\nSELECT * FROM clean_customers;\n```\n\n```text\ncustomer_id  city  signup_date  birth_year\nC01          HCM   2026-03-02   1998\nC02          HCM   2026-03-15   2001\nC03          HN    2026-04-01   1990\nC04          DN    2026-04-20   1985\nC05          HCM   2026-05-05   2004\nC06          HN    2026-06-11   1995\nC07          HCM   2026-07-01   2000\nC08          DN    2026-07-19   NULL\nC09          NULL  2026-08-08   2003\nC10          HCM   2026-09-10   NULL\n```\n\nKết quả còn 10 khách, đúng bằng số mã khách khác nhau. Năm sinh 1879 đã thành ô trống, vì ta biết nó sai nhưng chưa biết giá trị đúng.\n\nLưu ý: SQLite cho phép viết GROUP BY mã khách mà không tính tổng các cột còn lại, và nó tự lấy giá trị của một dòng trong nhóm. Nhiều hệ khác sẽ báo lỗi. Cách này chỉ an toàn khi các dòng trùng đã giống hệt nhau, đúng như ở đây.\n\n> [!EXAMPLE] Ví dụ 3: Trùng mã nhưng khác nội dung\n> Khách C03 có hai dòng, một dòng ghi \"Ha Noi\", một dòng ghi \"HN\". Sau khi thống nhất cách viết thì hai dòng giống hệt nhau, nên bỏ một dòng là an toàn. Nếu một dòng ghi \"HN\" còn dòng kia ghi \"DN\" thì **không được chọn bừa**: có thể khách đã chuyển nhà, và bạn phải hỏi dòng nào mới hơn.\n\n> [!TIP] Nhật ký làm sạch\n> Với mỗi lần sửa, hãy ghi bốn điều: lỗi gì, bao nhiêu dòng, sửa thế nào, ai quyết định. Nhờ đó người khác kiểm tra được, và tháng sau bạn làm lại trong vài phút.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i02_charts",
      "moduleId": "bda_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.4: Chọn biểu đồ nào cho câu hỏi nào?",
      "summary": "Tên các biểu đồ thông dụng, cách chọn theo câu hỏi và cách vẽ bằng R.",
      "externalUrl": "https://www.youtube.com/watch?v=hfsCTRd8MnE",
      "contentText": "> Câu hỏi của bài: **bạn có doanh thu của ba kênh trong năm tháng. Biểu đồ tròn, cột hay đường?**\n\nHọc xong bài này, bạn gọi tên và chọn đúng biểu đồ theo điều muốn cho người xem thấy *(CLO1, CLO2)*.\n\n## 1. Bắt đầu từ câu hỏi\n\n| Muốn cho thấy | Biểu đồ nên dùng | Ví dụ |\n| :--- | :--- | :--- |\n| So sánh các nhóm | Cột hoặc thanh ngang | Doanh thu theo kênh |\n| Thay đổi theo thời gian | Đường | Doanh thu theo tháng |\n| Phân phối của một biến | Tần suất (histogram), hộp (boxplot) | Giá trị đơn hàng |\n| Quan hệ giữa hai biến số | Phân tán (scatter) | Chi quảng cáo và doanh thu |\n| Tỉ trọng trong một tổng | Thanh 100%, hoặc tròn khi có 2 đến 3 phần | Tỉ trọng kênh bán |\n| Hai chiều phân loại | Bản đồ nhiệt (heatmap) | Đơn theo giờ và theo thứ |\n\nMắt người so sánh **độ dài** và **vị trí** tốt hơn nhiều so với so sánh **góc** và **diện tích**. Vì vậy cột và đường thường thắng biểu đồ tròn.\n\n## 2. Vẽ thử bằng R\n\nBốn dòng lệnh sau vẽ hai biểu đồ với số liệu của cửa hàng. Bạn có thể chạy trên R cài ở máy hoặc trên một dịch vụ R trực tuyến.\n\n```r\nrevenue <- c(Jul = 960, Aug = 1050, Sep = 1230, Oct = 1200, Nov = 2400)\nchannel <- c(Web = 3090, Shopee = 3030, TikTok = 720)\nplot(revenue, type = \"b\", ylim = c(0, 2500), xaxt = \"n\", xlab = \"Month\")\nbarplot(sort(channel), horiz = TRUE, xlab = \"Revenue (thousand VND)\")\n```\n\n> [!EXAMPLE] Ví dụ 4: Ba kênh trong năm tháng\n> **Câu hỏi \"kênh nào đang tăng?\":** ba đường trên cùng một trục thời gian.\n> **Câu hỏi \"kênh nào lớn nhất tính cả năm tháng?\":** ba thanh ngang đã sắp thứ tự: Web 3.090, Shopee 3.030, TikTok 720.\n> Vẽ năm biểu đồ tròn cạnh nhau thì người xem phải tự so góc giữa các hình, rất dễ nhầm. Web và Shopee chỉ chênh 60, gần như không nhìn ra trên biểu đồ tròn.\n\n## 3. Bốn việc làm cho biểu đồ dễ đọc\n\n1. **Tiêu đề nói kết luận:** \"Doanh thu tháng 11 tăng gấp đôi\" tốt hơn \"Doanh thu theo tháng\".\n2. **Ghi đơn vị** và khoảng thời gian.\n3. **Sắp thứ tự** các cột từ lớn đến nhỏ, trừ khi có thứ tự tự nhiên như tháng.\n4. **Bớt màu:** dùng một màu nổi cho điều cần nhìn, còn lại để xám. Đừng chỉ dựa vào đỏ và xanh lá, vì nhiều người khó phân biệt hai màu này.\n\n> [!TIP] Phép thử năm giây\n> Cho một người bạn xem biểu đồ trong năm giây rồi che lại. Họ nói được điều chính thì biểu đồ đạt. Nếu họ chỉ nhớ màu sắc, hãy vẽ lại.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i02_mislead",
      "moduleId": "bda_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.5: Biểu đồ nói dối bằng cách nào, và bảng điều khiển nên có gì?",
      "summary": "Trục bị cắt, hai trục tung, chọn kỳ có lợi; nguyên tắc thiết kế bảng điều khiển và các thách thức khi khám phá dữ liệu.",
      "externalUrl": "https://www.youtube.com/watch?v=2BL3H_jxg4A",
      "contentText": "> Câu hỏi của bài: **một biểu đồ cột cho thấy sản phẩm A cao gấp ba sản phẩm B. Số thật là 520 và 460. Chuyện gì đã xảy ra?**\n\nHọc xong bài này, bạn phát hiện biểu đồ gây hiểu lầm và phác thảo một bảng điều khiển phục vụ một quyết định *(CLO1, CLO3, CLO4)*.\n\n## 1. Bốn cách biểu đồ gây hiểu lầm\n\n- **Trục tung bị cắt.** Trục bắt đầu từ 430 thì cột A cao 90, cột B cao 30, tức gấp ba. Bắt đầu từ 0 thì A chỉ hơn B khoảng 13%. Biểu đồ cột phải bắt đầu từ 0.\n- **Hai trục tung.** Kéo giãn một trục là có thể làm hai đường bất kỳ trông như đi cùng nhau.\n- **Chọn kỳ có lợi.** So tháng 11 với tháng 10 thì tăng 100%, nhưng so với cùng kỳ năm trước có thể khác hẳn.\n- **Giấu cỡ mẫu.** \"50% khách hài lòng\" có thể là 1 trong 2 người.\n\n\n## 2. Bảng điều khiển tốt phục vụ một quyết định\n\n**Bảng điều khiển (dashboard)** là một trang gom các chỉ số cần theo dõi thường xuyên. Trước khi vẽ, hãy trả lời ba câu: **Ai** xem? Họ xem **bao lâu một lần**? Khi số xấu, họ **làm gì**?\n\n1. **Hàng trên cùng:** 3 đến 5 chỉ số chính, mỗi số kèm mốc so sánh.\n2. **Ở giữa:** xu hướng theo thời gian của chỉ số quan trọng nhất.\n3. **Phía dưới:** phần tách nhỏ theo kênh, sản phẩm, khu vực để tìm nguyên nhân.\n4. **Góc trang:** ngày cập nhật, nguồn dữ liệu, định nghĩa chỉ số.\n\n> [!EXAMPLE] Ví dụ 5: Trang theo dõi của chủ quán\n> **Ai, khi nào:** chủ quán, sáng thứ hai hằng tuần.\n> **Hàng trên cùng:** doanh thu tuần, số đơn, giá trị trung bình một đơn, so với trung bình bốn tuần trước.\n> **Hành động gắn với số:** nếu số đơn TikTok giảm hai tuần liền thì xem lại nội dung video trước khi tăng ngân sách.\n\n## 3. Vì sao khám phá dữ liệu khó trong thực tế?\n\n- **Mỗi phòng một định nghĩa.** Phòng bán hàng tính doanh thu khi khách đặt, kế toán tính khi khách trả tiền. Hãy thống nhất định nghĩa trước khi so số.\n- **Dữ liệu nằm rải rác** trong nhiều tệp và nhiều người giữ.\n- **Quá nhiều chỉ số.** Thử đủ nhiều cách cắt thì sớm muộn cũng thấy một \"phát hiện\" chỉ do may rủi. Hãy coi nó là giả thuyết để kiểm tra bằng dữ liệu mới.\n- **Quyền riêng tư.** Không phải cột nào có sẵn cũng được phép dùng (Bài 6.4).\n\n> [!TIP] Góc nhìn Việt Nam: hai con số cùng đúng về thương mại điện tử\n> Theo Metric, trong 9 tháng đầu năm 2026, doanh số bốn sàn lớn tăng 44,47% nhưng số sản phẩm bán ra chỉ tăng 12,46%. Chỉ vẽ một trong hai số là kể nửa câu chuyện. Đặt cạnh nhau, ta thấy mỗi sản phẩm bán ra có giá trung bình cao hơn khoảng 28%.\n> Nguồn: [Doanh nhân Pháp luật, 28/10/2026](https://doanhnhan.baophapluat.vn/thuong-mai-dien-tu-viet-nam-dat-442-000-ty-dong-sau-9-thang-cuoc-dua-dang-chuyen-sang-hang-gia-tri-cao.html)\n\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Viết lại câu \"Quảng cáo có hiệu quả không?\" thành câu hỏi đo được, đủ bốn phần.\n2. Viết câu SQL lấy các đơn kênh Shopee trị giá trên 300 nghìn đồng, sắp từ mới đến cũ. Kết quả có mấy đơn?\n3. Biểu đồ nào phù hợp để xem giá trị đơn hàng có lệch hay không?\n\n> **Đáp án:** **(1)** Ví dụ: \"Trong tháng 11, chi phí quảng cáo cho một đơn mới trên TikTok có thấp hơn tháng 10 không?\" **(2)** Điều kiện `channel = 'Shopee' AND amount > 300`, thêm `ORDER BY order_date DESC`. Có 3 đơn: số 20, 14 và 8. **(3)** Biểu đồ tần suất hoặc biểu đồ hộp.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i02_fc",
      "moduleId": "bda_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: SQL, làm sạch và biểu đồ (9 thẻ)",
      "summary": "Từ khóa SQL, lỗi dữ liệu và cách chọn biểu đồ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "bda_fc02_1",
            "front": "Bốn phần của một câu hỏi đo được",
            "back": "Chỉ số, đối tượng, thời gian, mốc so sánh"
          },
          {
            "id": "bda_fc02_2",
            "front": "WHERE",
            "back": "Lọc từng dòng theo điều kiện"
          },
          {
            "id": "bda_fc02_3",
            "front": "ORDER BY ... DESC",
            "back": "Sắp xếp giảm dần"
          },
          {
            "id": "bda_fc02_4",
            "front": "NULL",
            "back": "Không biết; phải viết IS NULL để tìm"
          },
          {
            "id": "bda_fc02_5",
            "front": "TRIM(city)",
            "back": "Bỏ khoảng trắng ở hai đầu"
          },
          {
            "id": "bda_fc02_6",
            "front": "Nhật ký làm sạch ghi gì?",
            "back": "Lỗi gì, bao nhiêu dòng, sửa thế nào, ai quyết định"
          },
          {
            "id": "bda_fc02_7",
            "front": "Biểu đồ cho thay đổi theo thời gian",
            "back": "Biểu đồ đường"
          },
          {
            "id": "bda_fc02_8",
            "front": "Biểu đồ cho quan hệ giữa hai biến số",
            "back": "Biểu đồ phân tán"
          },
          {
            "id": "bda_fc02_9",
            "front": "Trục của biểu đồ cột phải bắt đầu từ đâu?",
            "back": "Từ 0"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i02_quiz",
      "moduleId": "bda_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Nền tảng phân tích và trực quan hóa (8 câu • 18 phút)",
      "summary": "Kiểm tra cách đặt câu hỏi, SQL cơ bản, làm sạch dữ liệu và chọn biểu đồ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 18,
        "questions": [
          {
            "id": "bda_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Bước đầu tiên của mô hình phân tích kinh doanh sáu bước là gì?",
            "options": [
              {
                "id": "a",
                "text": "Vẽ biểu đồ"
              },
              {
                "id": "b",
                "text": "Mua phần mềm"
              },
              {
                "id": "c",
                "text": "Xác định quyết định cần đưa ra"
              },
              {
                "id": "d",
                "text": "Làm sạch dữ liệu"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Biết ai sẽ quyết định điều gì thì mới biết cần câu hỏi và dữ liệu nào.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bda_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Từ khóa SQL nào dùng để lọc từng dòng?",
            "options": [
              {
                "id": "a",
                "text": "WHERE"
              },
              {
                "id": "b",
                "text": "ORDER BY"
              },
              {
                "id": "c",
                "text": "SELECT"
              },
              {
                "id": "d",
                "text": "LIMIT"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "WHERE giữ lại những dòng thỏa điều kiện. ORDER BY sắp xếp, LIMIT giới hạn số dòng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bda_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Một bảng có 12 dòng, cột city có 1 ô trống. COUNT(city) trả về bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "12"
              },
              {
                "id": "b",
                "text": "11"
              },
              {
                "id": "c",
                "text": "1"
              },
              {
                "id": "d",
                "text": "13"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "COUNT với tên cột bỏ qua ô NULL, nên 12 - 1 = 11.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bda_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Muốn xem doanh thu thay đổi qua 12 tháng, nên dùng biểu đồ nào?",
            "options": [
              {
                "id": "a",
                "text": "Biểu đồ tròn"
              },
              {
                "id": "b",
                "text": "Biểu đồ hộp"
              },
              {
                "id": "c",
                "text": "Biểu đồ phân tán"
              },
              {
                "id": "d",
                "text": "Biểu đồ đường"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Biểu đồ đường nối các mốc thời gian theo thứ tự nên cho thấy xu hướng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bda_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nên làm sạch dữ liệu trên một bảng mới?",
            "options": [
              {
                "id": "a",
                "text": "Vì SQL không cho sửa bảng cũ"
              },
              {
                "id": "b",
                "text": "Để bảng mới tự hết ô trống"
              },
              {
                "id": "c",
                "text": "Vì bảng mới chạy trên nhiều máy hơn"
              },
              {
                "id": "d",
                "text": "Để giữ bản gốc và làm lại được khi cần"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "SQL có lệnh sửa bảng, nhưng sửa thẳng vào bản gốc thì không quay lại được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bda_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Bảng sales có 24 đơn. Câu nào trả về các đơn kênh Web trên 300 nghìn đồng, lớn nhất trước?",
            "options": [
              {
                "id": "a",
                "text": "SELECT order_id FROM sales WHERE channel = 'Web' OR amount > 300 ORDER BY amount DESC"
              },
              {
                "id": "b",
                "text": "SELECT order_id FROM sales WHERE channel = 'Web' AND amount > 300 ORDER BY amount"
              },
              {
                "id": "c",
                "text": "SELECT order_id FROM sales WHERE channel = 'Web' AND amount > 300 ORDER BY amount DESC"
              },
              {
                "id": "d",
                "text": "SELECT order_id FROM sales ORDER BY amount DESC LIMIT 300"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hai điều kiện phải cùng đúng nên dùng AND; DESC sắp từ lớn đến nhỏ. Không ghi DESC thì SQL sắp tăng dần.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bda_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Biểu đồ cột có trục tung bắt đầu từ 80: cửa hàng X đạt 100, cửa hàng Y đạt 85. Người xem dễ hiểu lầm điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Cột X cao gấp 4 lần cột Y, dù X chỉ hơn Y khoảng 18%"
              },
              {
                "id": "b",
                "text": "Cột X cao gấp 2 lần cột Y, dù hai cửa hàng bằng nhau"
              },
              {
                "id": "c",
                "text": "Cửa hàng Y cao hơn cửa hàng X"
              },
              {
                "id": "d",
                "text": "Không có hiểu lầm nào vì số liệu đúng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phần nhìn thấy của cột là 100 - 80 = 20 và 85 - 80 = 5, tỉ lệ 4 lần. Thực tế 100 / 85 ≈ 1,18.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "bda_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Hai dòng của cùng một mã khách ghi hai thành phố khác nhau. Cách làm nào có trách nhiệm nhất?",
            "options": [
              {
                "id": "a",
                "text": "Chọn dòng đầu tiên cho nhanh"
              },
              {
                "id": "b",
                "text": "Tra nguồn để biết dòng nào mới hơn, rồi ghi vào nhật ký làm sạch"
              },
              {
                "id": "c",
                "text": "Xóa cả hai dòng"
              },
              {
                "id": "d",
                "text": "Giữ cả hai và không nói với ai"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hai dòng mâu thuẫn không phải trùng lặp đơn giản. Cần bằng chứng để chọn, và ghi lại để người khác kiểm tra được.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 18,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i03_kpi",
      "moduleId": "bda_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Mô tả tình hình kinh doanh bằng những con số nào?",
      "summary": "Kỹ thuật phân tích mô tả, chỉ số KPI, tăng trưởng, tỉ trọng và cây chỉ số.",
      "externalUrl": "https://www.youtube.com/watch?v=G_kMzu6GZ4g",
      "contentText": "> Câu hỏi của bài: **chủ quán hỏi: \"Tháng này tốt hơn tháng trước không?\" Một con số doanh thu có đủ để trả lời?**\n\nHọc xong bài này, bạn chọn được chỉ số phù hợp, tính tăng trưởng và tách doanh thu thành các phần để tìm nguyên nhân *(CLO1, CLO3)*.\n\n## 1. Năm kỹ thuật mô tả hay dùng\n\n| Kỹ thuật | Trả lời câu hỏi | Ví dụ của cửa hàng |\n| :--- | :--- | :--- |\n| Đếm và tính tổng | Có bao nhiêu? | 24 đơn, 6.840 nghìn đồng |\n| Trung tâm và độ phân tán | Điển hình là bao nhiêu, dao động ra sao? | Trung vị 270, thấp nhất 60, cao nhất 870 |\n| Tỉ trọng | Phần nào lớn nhất? | Web chiếm 45,2% doanh thu |\n| Tăng trưởng | Thay đổi bao nhiêu? | Tháng 9 tăng 17,1% so với tháng 8 |\n| Bảng chéo | Hai chiều phân loại liên quan thế nào? | Kênh theo thành phố |\n\n$$\\text{Growth} = \\frac{\\text{new} - \\text{old}}{\\text{old}} \\times 100\\%$$\n\nTrong công thức này, *new* là giá trị kỳ này và *old* là giá trị kỳ trước. Phân tích mô tả có ba lợi ích lớn: cả nhóm nhìn chung một sự thật, phát hiện sớm chỗ bất thường, và có mốc nền để đánh giá mọi dự đoán về sau.\n\n\n## 2. KPI: chọn ít mà đúng\n\n**KPI (key performance indicator)** là chỉ số gắn với một mục tiêu và có người chịu trách nhiệm. Cửa hàng trực tuyến thường theo dõi: doanh thu, số đơn, giá trị trung bình một đơn (AOV), tỉ lệ chuyển đổi, tỉ lệ khách mua lại, chi phí để có một khách mới (CAC).\n\n> [!WARNING] Khi chỉ số trở thành mục tiêu\n> Thưởng nhân viên theo số cuộc gọi thì họ sẽ gọi thật nhiều và thật ngắn. Mỗi KPI nên đi cùng một chỉ số \"đối trọng\". Ví dụ, đo số đơn thì đo thêm tỉ lệ trả hàng.\n\n## 3. Cây chỉ số: từ \"bao nhiêu\" đến \"vì sao\"\n\nViết chỉ số lớn thành tích hoặc tổng của các chỉ số nhỏ, bạn sẽ thấy nguyên nhân nằm ở nhánh nào:\n\n$$\\text{Revenue} = \\text{Orders} \\times \\text{AOV}$$\n\n> [!EXAMPLE] Ví dụ 1: Vì sao doanh thu tháng 11 gấp đôi?\n> **Tháng 10:** 5 đơn, trung bình 240 nghìn đồng, doanh thu 1.200.\n> **Tháng 11:** 6 đơn, trung bình 400 nghìn đồng, doanh thu 2.400.\n> **Tách nguyên nhân:** số đơn tăng 20%, còn giá trị một đơn tăng 66,7%. Nhân lại: 1,2 × 1,667 = 2. Phần lớn mức tăng đến từ đơn hàng to hơn.\n\n> [!TIP] Góc nhìn Việt Nam: tăng trưởng danh nghĩa và tăng trưởng thật\n> Trong 11 tháng năm 2026, tổng mức bán lẻ hàng hóa và doanh thu dịch vụ của Việt Nam đạt 7.343,0 nghìn tỷ đồng, tăng 13,9%. Nếu loại trừ yếu tố giá, mức tăng là 8,4%. Khi báo cáo doanh thu, hãy nói rõ bạn đã trừ phần tăng giá hay chưa.\n> Nguồn: [Cục Thống kê, 12/2026](https://www.nso.gov.vn/bai-top/2026/12/bao-cao-tinh-hinh-kinh-te-xa-hoi-thang-muoi-mot-va-11-thang-nam-2026/)",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i03_group",
      "moduleId": "bda_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Tổng hợp hàng triệu dòng thành một bảng nhỏ thế nào?",
      "summary": "GROUP BY, HAVING, JOIN, LEFT JOIN và lỗi nhân đôi dòng khi ghép bảng.",
      "externalUrl": "https://www.youtube.com/watch?v=AlFTd0HOIyY",
      "contentText": "> Câu hỏi của bài: **tên thành phố nằm ở bảng khách hàng, còn số tiền nằm ở bảng đơn hàng. Làm sao biết thành phố nào mua nhiều nhất?**\n\nHọc xong bài này, bạn tổng hợp theo nhóm và ghép nhiều bảng bằng SQL mà không tính trùng *(CLO2)*.\n\n## 1. GROUP BY: gom dòng thành nhóm\n\n```sql\nSELECT channel,\n       COUNT(*) AS orders,\n       SUM(amount) AS revenue,\n       ROUND(AVG(amount), 1) AS avg_order\nFROM sales\nGROUP BY channel\nORDER BY revenue DESC;\n```\n\n```text\nchannel  orders  revenue  avg_order\nWeb      8       3090     386.3\nShopee   10      3030     303.0\nTikTok   6       720      120.0\n```\n\nMỗi kênh còn đúng một dòng. Web và Shopee có doanh thu gần bằng nhau, nhưng Web chỉ cần 8 đơn, vì mỗi đơn lớn hơn. TikTok có đơn trung bình chỉ 120 nghìn đồng. **Quy tắc:** cột nào nằm trong SELECT mà không nằm trong hàm tính (SUM, COUNT, AVG...) thì phải nằm trong GROUP BY.\n\nMuốn lọc **sau khi** đã tổng hợp, dùng HAVING. Ví dụ, tìm khách đã mua từ 3 đơn trở lên:\n\n```sql\nSELECT customer_id, COUNT(*) AS orders, SUM(amount) AS revenue\nFROM sales\nGROUP BY customer_id\nHAVING COUNT(*) >= 3\nORDER BY revenue DESC;\n```\n\n```text\ncustomer_id  orders  revenue\nC01          6       2490\nC03          4       1770\nC06          3       690\nC09          3       570\nC02          3       420\n```\n\n## 2. JOIN: ghép hai bảng qua khóa chung\n\n**Khóa** là cột giúp nhận ra cùng một đối tượng ở hai bảng, ở đây là `customer_id`.\n\n```sql\nSELECT c.city,\n       COUNT(DISTINCT c.customer_id) AS customers,\n       COALESCE(SUM(s.amount), 0) AS revenue\nFROM customers c\nLEFT JOIN sales s ON s.customer_id = c.customer_id\nGROUP BY c.city\nORDER BY revenue DESC;\n```\n\n```text\ncity  customers  revenue\nHCM   5          3210\nHN    3          3030\nDN    2          600\n```\n\n- **JOIN** (hay INNER JOIN) chỉ giữ những khách có đơn hàng.\n- **LEFT JOIN** giữ mọi khách ở bảng bên trái, ai chưa mua thì phần đơn hàng là NULL. Nhờ vậy, TP. Hồ Chí Minh có đủ 5 khách, kể cả C10 chưa mua lần nào.\n\n> [!EXAMPLE] Ví dụ 2: Tìm khách đăng ký nhưng chưa mua\n> Dùng LEFT JOIN rồi giữ những dòng không ghép được: `WHERE s.order_id IS NULL`. Kết quả là C10. Đây là danh sách nên nhận thư chào mừng kèm ưu đãi cho đơn đầu tiên.\n\n## 3. Lỗi đắt giá nhất: nhân đôi dòng\n\nMột đơn có nhiều món. Nếu ghép bảng đơn hàng với bảng chi tiết món rồi đếm, mỗi đơn sẽ bị đếm nhiều lần:\n\n```sql\nSELECT COUNT(*) AS wrong_count,\n       COUNT(DISTINCT o.order_id) AS right_count\nFROM orders o\nJOIN order_items i ON i.order_id = o.order_id;\n```\n\n```text\nwrong_count  right_count\n41           24\n```\n\nSố đúng là 24 đơn. Con số 41 là số dòng chi tiết. **Thói quen tốt:** trước và sau mỗi lần ghép bảng, hãy đếm số dòng. Số dòng tăng lên bất ngờ nghĩa là khóa bên phải bị lặp.\n\n> [!EXAMPLE] Ví dụ 3: Bảng nhìn sales được tạo thế nào?\n> Tập lệnh thực hành ghép ba bảng: đơn hàng, chi tiết món và sản phẩm. Số tiền của một đơn là tổng của số lượng nhân đơn giá, gom theo mã đơn. Đơn số 1 gồm 2 hộp cà phê giá 120 và 1 gói bánh giá 60, nên bằng 2 × 120 + 60 = 300 nghìn đồng.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i03_rfm",
      "moduleId": "bda_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Khách nào quan trọng nhất, và ai sắp rời đi?",
      "summary": "Tình huống phân tích RFM trên dữ liệu thực hành và cầu nối từ mô tả sang dự đoán.",
      "externalUrl": "https://www.youtube.com/watch?v=e7sTnZbqhd4",
      "contentText": "> Câu hỏi của bài: **bạn có 9 khách đã mua và 3 phiếu quà. Tặng ai để có ích nhất?**\n\nHọc xong bài này, bạn tính RFM bằng SQL, chia nhóm khách và nêu được giới hạn của phân tích mô tả khi dùng để dự đoán *(CLO1, CLO2, CLO3)*.\n\n## 1. Ba con số về một khách hàng\n\n- **R (Recency):** bao nhiêu ngày kể từ lần mua gần nhất. Càng nhỏ càng tốt.\n- **F (Frequency):** số đơn trong kỳ. Càng lớn càng tốt.\n- **M (Monetary):** tổng số tiền đã mua. Càng lớn càng tốt.\n\nLấy ngày 1/12/2026 làm mốc, ta tính cả ba bằng một câu truy vấn:\n\n```sql\nSELECT customer_id,\n       CAST(JULIANDAY('2026-12-01') - JULIANDAY(MAX(order_date)) AS INTEGER) AS r_days,\n       COUNT(*) AS f_orders,\n       SUM(amount) AS m_amount\nFROM sales\nGROUP BY customer_id\nORDER BY m_amount DESC;\n```\n\n```text\ncustomer_id  r_days  f_orders  m_amount\nC01          3       6         2490\nC03          20      4         1770\nC06          20      3         690\nC09          9       3         570\nC02          16      3         420\nC08          80      1         300\nC04          129     1         300\nC05          42      2         180\nC07          93      1         120\n```\n\n## 2. Từ con số đến nhóm khách\n\nDữ liệu lớn thường được chấm điểm 1 đến 5 cho mỗi chỉ số. Với 9 khách, ta chỉ cần ngưỡng đơn giản: \"mới mua\" là trong 30 ngày, \"mua nhiều\" là từ 3 đơn.\n\n| Nhóm | Dấu hiệu | Khách | Nên làm gì |\n| :--- | :--- | :--- | :--- |\n| Khách tốt nhất | Mới mua, mua nhiều, tiền trên 1.000 | C01, C03 | Cảm ơn, cho dùng thử hàng mới; không cần giảm giá |\n| Khách đều đặn | Mới mua, từ 3 đơn, tiền vừa phải | C02, C06, C09 | Gợi ý combo để tăng giá trị đơn |\n| Khách nguội dần | Hơn 30 ngày chưa mua, đã mua 2 đơn | C05 | Nhắc nhẹ, hỏi lý do |\n| Khách một lần | Hơn 60 ngày chưa mua, chỉ 1 đơn | C04, C07, C08 | Thử một ưu đãi quay lại, đo kết quả |\n\n> [!EXAMPLE] Ví dụ 4: Ba phiếu quà tặng cho ai?\n> Tặng C01, C03 và C06 vì họ mua nhiều nhất nghe có vẻ hợp lý. Nhưng họ vừa mua trong 20 ngày qua và có thể sẽ mua tiếp dù không có quà. Phiếu quà tạo thêm nhiều giá trị hơn ở nơi nó **làm thay đổi hành vi**, ví dụ C04, C07, C08 đã ngừng mua hơn 60 ngày.\n> **Kết luận:** đây mới là giả thuyết. Muốn chắc, hãy gửi cho một nửa nhóm và so với nửa còn lại (Bài 5.3).\n\n## 3. Từ mô tả sang dự đoán\n\nRFM là phân tích mô tả: nó kể chuyện đã qua. Khi bạn nói \"C04 sẽ không quay lại\", bạn đã bước sang dự đoán. Ba điều phải thêm vào:\n\n1. **Định nghĩa kết quả cần đoán:** \"rời đi\" là không mua trong 60 ngày tới.\n2. **Dữ liệu quá khứ có đáp án:** RFM tính đến ngày 1/9 và việc khách có mua trong 60 ngày sau đó.\n3. **Cách đo sai số** trên những khách chưa dùng để xây mô hình.\n\n> [!TIP] Bắt đầu bằng quy tắc đơn giản\n> Quy tắc \"hơn 60 ngày chưa mua là có nguy cơ\" dễ hiểu và chạy được ngay hôm nay. Mô hình phức tạp chỉ đáng làm khi nó đoán đúng hơn quy tắc này trên dữ liệu mới.\n\n**Thực hành với dữ liệu thật:** bộ [Online Retail của UCI](https://archive.ics.uci.edu/dataset/352/online+retail) có 541.909 dòng giao dịch của một cửa hàng quà tặng trực tuyến ở Anh, từ 1/12/2010 đến 9/12/2011, dùng được miễn phí theo giấy phép CC BY 4.0. Khi làm sạch, hãy kiểm tra các dòng không có mã khách và các hóa đơn bị hủy.\n\n> Nguồn: [UCI, Online Retail](https://archive.ics.uci.edu/dataset/352/online+retail)\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Tháng 8 doanh thu 1.050, tháng 7 là 960. Tính tăng trưởng.\n2. Viết SQL tính doanh thu theo tháng. Gợi ý: `SUBSTR(order_date, 1, 7)`.\n3. Một khách có R = 5, F = 1, M = 900. Khách này thuộc nhóm nào trong bảng trên? Bạn sẽ làm gì?\n\n\n> **Đáp án:** **(1)** 9,4%. **(2)** `SELECT SUBSTR(order_date, 1, 7) AS month, SUM(amount) AS revenue FROM sales GROUP BY month;` **(3)** Không nhóm nào khớp: khách mới, đơn đầu tiên lớn. Nên thêm nhóm \"khách mới tiềm năng\" và chăm sóc để có đơn thứ hai. Bảng phân nhóm luôn cần chỉnh khi gặp trường hợp mới.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i03_fc",
      "moduleId": "bda_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Phân tích mô tả (8 thẻ)",
      "summary": "KPI, tổng hợp bằng SQL và RFM.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "bda_fc03_1",
            "front": "KPI",
            "back": "Chỉ số gắn với mục tiêu và có người chịu trách nhiệm"
          },
          {
            "id": "bda_fc03_2",
            "front": "AOV",
            "back": "Giá trị trung bình một đơn hàng = doanh thu / số đơn"
          },
          {
            "id": "bda_fc03_3",
            "front": "CAC",
            "back": "Chi phí để có một khách hàng mới"
          },
          {
            "id": "bda_fc03_4",
            "front": "GROUP BY",
            "back": "Gom các dòng thành nhóm để tính tổng, đếm, trung bình"
          },
          {
            "id": "bda_fc03_5",
            "front": "HAVING khác WHERE ở điểm nào?",
            "back": "WHERE lọc dòng trước khi gom; HAVING lọc nhóm sau khi gom"
          },
          {
            "id": "bda_fc03_6",
            "front": "LEFT JOIN",
            "back": "Giữ mọi dòng của bảng trái, chỗ không khớp là NULL"
          },
          {
            "id": "bda_fc03_7",
            "front": "R, F, M là gì?",
            "back": "Lần mua gần nhất, số lần mua, tổng tiền mua"
          },
          {
            "id": "bda_fc03_8",
            "front": "Tăng trưởng thật khác tăng trưởng danh nghĩa thế nào?",
            "back": "Tăng trưởng thật đã loại trừ phần do giá tăng"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i03_quiz",
      "moduleId": "bda_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Phân tích mô tả (8 câu • 18 phút)",
      "summary": "Kiểm tra KPI, tăng trưởng, GROUP BY, JOIN và RFM.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 18,
        "questions": [
          {
            "id": "bda_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong RFM, chữ R đo điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Tổng số tiền đã mua"
              },
              {
                "id": "b",
                "text": "Số đơn hàng trong kỳ"
              },
              {
                "id": "c",
                "text": "Số ngày kể từ lần mua gần nhất"
              },
              {
                "id": "d",
                "text": "Tỉ lệ trả hàng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "R là Recency, lần mua gần nhất. F là số lần mua và M là số tiền.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bda_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Muốn giữ cả những khách chưa có đơn hàng nào, nên dùng phép ghép nào từ bảng khách hàng?",
            "options": [
              {
                "id": "a",
                "text": "LEFT JOIN"
              },
              {
                "id": "b",
                "text": "INNER JOIN"
              },
              {
                "id": "c",
                "text": "GROUP BY"
              },
              {
                "id": "d",
                "text": "ORDER BY"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "LEFT JOIN giữ mọi dòng của bảng bên trái, kể cả khi không khớp.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bda_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Muốn lấy những kênh có tổng doanh thu trên 1.000, điều kiện phải đặt ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "WHERE, vì WHERE chạy nhanh hơn"
              },
              {
                "id": "b",
                "text": "HAVING, vì tổng chỉ có sau khi gom nhóm"
              },
              {
                "id": "c",
                "text": "SELECT, vì đó là cột cần lấy"
              },
              {
                "id": "d",
                "text": "ORDER BY, vì cần sắp xếp"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "WHERE chạy trước khi gom nhóm nên chưa biết tổng của từng kênh.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bda_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Doanh thu tăng 13,9%, còn nếu loại trừ yếu tố giá thì tăng 8,4%. Con số 8,4% cho biết điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Giá cả đã tăng bao nhiêu"
              },
              {
                "id": "b",
                "text": "Lợi nhuận tăng bao nhiêu"
              },
              {
                "id": "c",
                "text": "Số khách hàng tăng bao nhiêu"
              },
              {
                "id": "d",
                "text": "Lượng hàng hóa, dịch vụ bán ra thật sự tăng khoảng bao nhiêu"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Loại trừ giá là để thấy phần tăng về lượng, gọi là tăng trưởng thật.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bda_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Công ty thưởng nhân viên chỉ theo số đơn chốt được. Rủi ro lớn nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Số đơn không thể đếm được"
              },
              {
                "id": "b",
                "text": "Khách hàng luôn hài lòng hơn"
              },
              {
                "id": "c",
                "text": "Doanh thu chắc chắn giảm về 0"
              },
              {
                "id": "d",
                "text": "Nhân viên ép khách mua, kéo theo nhiều đơn bị trả lại"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Khi một chỉ số thành mục tiêu duy nhất, người ta tối ưu con số thay vì kết quả thật. Cần thêm chỉ số đối trọng như tỉ lệ trả hàng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bda_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Tháng trước có 200 đơn, trung bình 300 nghìn đồng. Tháng này có 220 đơn, trung bình 270 nghìn đồng. Doanh thu thay đổi thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Tăng 10%"
              },
              {
                "id": "b",
                "text": "Không đổi"
              },
              {
                "id": "c",
                "text": "Giảm 1%"
              },
              {
                "id": "d",
                "text": "Giảm 10%"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "1,10 × 0,90 = 0,99. Số đơn tăng 10% nhưng giá trị một đơn giảm 10%, nên doanh thu giảm 1%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bda_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Bảng orders có 24 đơn. Sau khi ghép với bảng chi tiết món, COUNT đếm được 41 dòng. Cách nào đếm đúng số đơn?",
            "options": [
              {
                "id": "a",
                "text": "COUNT(DISTINCT o.order_id)"
              },
              {
                "id": "b",
                "text": "COUNT(i.product_id)"
              },
              {
                "id": "c",
                "text": "SUM(o.order_id)"
              },
              {
                "id": "d",
                "text": "MAX(i.qty)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mỗi đơn có nhiều món nên lặp nhiều dòng. DISTINCT chỉ đếm mỗi mã đơn một lần.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "bda_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Khách A: mua 2 ngày trước, 12 đơn. Khách B: mua 95 ngày trước, 6 đơn, trước đó tháng nào cũng mua. Ngân sách chỉ đủ cho một ưu đãi 50 nghìn đồng. Lựa chọn nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Gửi cho A, vì A mua nhiều đơn nhất"
              },
              {
                "id": "b",
                "text": "Gửi cho B, vì B từng mua đều và đang rời đi"
              },
              {
                "id": "c",
                "text": "Không gửi ai, vì cả hai đều đã mua"
              },
              {
                "id": "d",
                "text": "Chia đôi 25 nghìn đồng mỗi người, vì như thế công bằng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "A có khả năng mua tiếp dù không có ưu đãi. Ưu đãi có ích nhất khi nó có thể làm thay đổi hành vi, như trường hợp B.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 18,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i03_raw",
      "moduleId": "bda_m03",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, nhóm: Từ bảng thô đến trang theo dõi",
      "summary": "Tuần 2 đến 4: chọn dữ liệu, làm sạch, viết SQL và làm một trang theo dõi giúp ra quyết định (30% theo đề cương).",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để giải thích lỗi của câu lệnh và góp ý câu chữ. Câu hỏi kinh doanh, quyết định làm sạch và kết luận phải do nhóm tự làm. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 3 đến 5 người, tuần 2 đến tuần 4. Đề tài **Từ bảng thô đến trang theo dõi**: biến một bộ dữ liệu chưa sạch thành một trang giúp chủ doanh nghiệp ra quyết định *(CLO1, CLO2, CLO3, CLO4)*:\n\n1. **Chọn dữ liệu:** bộ dữ liệu mở có từ 500 dòng trở lên (gợi ý: Online Retail của UCI), hoặc dữ liệu của một cửa hàng đã cho phép bằng văn bản và đã bỏ thông tin cá nhân.\n2. **Viết một câu quyết định và ba câu hỏi đo được**, đủ bốn phần như Bài 2.1.\n3. **Làm sạch trên bản sao** và nộp nhật ký làm sạch: lỗi gì, bao nhiêu dòng, sửa thế nào, ai quyết định.\n4. **Viết ít nhất 5 câu SQL**, trong đó có một câu GROUP BY, một câu HAVING và một câu JOIN. Nếu dữ liệu chỉ có một bảng, hãy tách nó thành hai bảng.\n5. **Làm một trang theo dõi** gồm 3 đến 5 chỉ số và 2 đến 3 biểu đồ, bằng Excel, Data Studio, Power BI hoặc R.\n6. **Kết luận:** ba câu trả lời cho ba câu hỏi, và một việc chủ doanh nghiệp nên làm trong tuần tới.\n\n**Sản phẩm:** báo cáo 3 đến 4 trang, tệp câu lệnh SQL chạy được, nhật ký làm sạch và trang theo dõi.\n\n**Bảng phân công:** ghi ai làm việc gì. Mỗi người tự chấm và chấm bạn trong nhóm về thái độ và đóng góp ý kiến.\n\n> [!WARNING] Trước khi nộp\n> Nhờ một bạn khác nhóm chạy lại toàn bộ câu lệnh trên dữ liệu gốc. Nếu ra số khác, hãy tìm nguyên nhân trước khi nộp. Bảo đảm không còn tên, số điện thoại hay địa chỉ của ai.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Thái độ tham gia (CLO4)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Bảng phân công rõ, mọi người đều làm, đúng hạn, trung thực về phần có AI hỗ trợ."
          },
          {
            "criterion": "Thảo luận và xử lý dữ liệu (CLO1, CLO2)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Nhật ký làm sạch có lý do cho từng quyết định; SQL chạy được, có GROUP BY, HAVING và JOIN, không đếm trùng."
          },
          {
            "criterion": "Chất lượng ý kiến và kết luận (CLO3)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Ba câu hỏi đo được, trang theo dõi dễ đọc, kết luận dẫn đến một việc làm cụ thể."
          }
        ]
      },
      "estimatedMinutes": 360,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i04_reg",
      "moduleId": "bda_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Chi thêm cho quảng cáo thì doanh thu tăng bao nhiêu?",
      "summary": "Hồi quy tuyến tính: đường thẳng khớp nhất, hệ số, R², phần dư và giới hạn khi dự báo.",
      "externalUrl": "https://www.youtube.com/watch?v=Hw4OHKkrsAI",
      "contentText": "> Câu hỏi của bài: **tám tuần qua, tuần nào chi quảng cáo nhiều hơn thì doanh thu cũng cao hơn. Nếu tuần sau chi 10 triệu đồng thì nên kỳ vọng bao nhiêu?**\n\nHọc xong bài này, bạn chạy và đọc được một mô hình hồi quy tuyến tính, và nói rõ mô hình không chứng minh điều gì *(CLO1, CLO2, CLO3)*.\n\n## 1. Ý tưởng\n\n**Hồi quy tuyến tính** tìm đường thẳng đi gần các điểm nhất:\n\n$$\\hat{y} = b_0 + b_1 x$$\n\n- $x$ là **biến giải thích** (chi quảng cáo), $\\hat{y}$ là **giá trị dự đoán** (doanh thu).\n- $b_1$ là **hệ số góc**: $x$ tăng 1 đơn vị thì $\\hat{y}$ thay đổi bao nhiêu.\n- **Phần dư** là giá trị thật trừ giá trị dự đoán. Đường tốt nhất là đường làm tổng bình phương phần dư nhỏ nhất.\n\n## 2. Chạy bằng R\n\nSố liệu tám tuần dưới đây được tự đặt để luyện tập, đơn vị là triệu đồng:\n\n```r\nads     <- c(2, 3, 4, 5, 6, 7, 8, 9)\nrevenue <- c(31, 38, 41, 50, 52, 61, 64, 71)\nmodel   <- lm(revenue ~ ads)\nround(coef(model), 2)\nround(summary(model)[[\"r.squared\"]], 3)\npredict(model, data.frame(ads = 10), interval = \"prediction\")\n```\n\n```text\n(Intercept)         ads\n      20.10        5.62\n[1] 0.99\n       fit      lwr      upr\n1 76.28571 71.56343 81.00799\n```\n\n> [!EXAMPLE] Ví dụ 1: Đọc kết quả bằng lời\n> **Hệ số góc 5,62:** trong khoảng từ 2 đến 9 triệu đồng, tuần chi thêm 1 triệu cho quảng cáo có doanh thu cao hơn trung bình khoảng 5,62 triệu.\n> **R² = 0,99:** đường thẳng giải thích khoảng 99% biến động của doanh thu trong tám tuần này. Số liệu thật hiếm khi đẹp như vậy.\n> **Dự báo:** chi 10 triệu thì kỳ vọng khoảng 76,3 triệu, với khoảng dự báo 95% từ 71,6 đến 81,0 triệu. Hãy báo cáo cả khoảng, đừng chỉ báo một con số.\n\n\n## 3. Ba điều hồi quy không nói\n\n1. **Không chứng minh nguyên nhân.** Có thể tuần có lễ thì cửa hàng vừa chi nhiều quảng cáo, vừa đông khách. Muốn biết quảng cáo có gây ra doanh thu hay không, cần thử nghiệm (Bài 5.3).\n2. **Không đúng ngoài vùng dữ liệu.** Mô hình nói chi 30 triệu thì thu 188,7 triệu, nhưng chưa tuần nào chi quá 9 triệu. Quảng cáo thường có lúc \"bão hòa\", chi thêm mà khách không tăng tương ứng.\n3. **Không tự báo lỗi.** Hãy vẽ phần dư. Nếu phần dư cong hoặc loe ra, đường thẳng chưa phù hợp.\n\n> [!TIP] Hồi quy nhiều biến\n> Thêm biến bằng dấu cộng, ví dụ `lm(revenue ~ ads + holiday)`. Khi đó, hệ số của quảng cáo được hiểu là \"với các biến khác giữ nguyên\". Cách này giúp tách bớt ảnh hưởng của ngày lễ, nhưng vẫn không thay được thử nghiệm.\n\n> Nguồn: [An Introduction to Statistical Learning, bản dùng R (đọc miễn phí)](https://www.statlearning.com/)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i04_class",
      "moduleId": "bda_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Đúng 88% có phải là một mô hình tốt?",
      "summary": "Phân loại, hồi quy logistic, cây quyết định, ma trận nhầm lẫn, precision và recall.",
      "externalUrl": "https://www.youtube.com/watch?v=OBQXnkIUV5Y",
      "contentText": "> Câu hỏi của bài: **một mô hình đoán đúng 88% khách có gửi tiết kiệm hay không. Một nhân viên không cần mô hình, cứ nói \"không\" với mọi khách, cũng đúng 88%. Vậy ai giỏi hơn?**\n\nHọc xong bài này, bạn lập và đọc ma trận nhầm lẫn, chọn đúng thước đo theo chi phí của từng loại sai *(CLO1, CLO2, CLO3)*.\n\n## 1. Phân loại là gì?\n\nHồi quy đoán **một con số**. **Phân loại** đoán **một nhãn**: có hay không, rời đi hay ở lại, gian lận hay bình thường. Hai phương pháp nên học trước:\n\n- **Hồi quy logistic** cho ra một **xác suất** từ 0 đến 1. Bạn chọn ngưỡng, ví dụ trên 0,5 thì gọi là \"có\".\n- **Cây quyết định** cho ra một chuỗi câu hỏi có hoặc không, như \"hơn 60 ngày chưa mua?\", nên dễ giải thích cho sếp.\n\n## 2. Ma trận nhầm lẫn\n\nGiả sử một mô hình đoán khách nào sẽ rời đi, thử trên 200 khách đã biết kết quả (số minh họa):\n\n| | Đoán: rời đi | Đoán: ở lại | Tổng |\n| :--- | :---: | :---: | :---: |\n| **Thật: rời đi** | 30 (TP) | 10 (FN) | 40 |\n| **Thật: ở lại** | 20 (FP) | 140 (TN) | 160 |\n| **Tổng** | 50 | 150 | 200 |\n\n- **Accuracy (độ chính xác chung)** = đoán đúng trên tổng số = (30 + 140) / 200 = 85%.\n- **Precision (độ chuẩn xác)** = trong số bị báo động, bao nhiêu là đúng = 30 / 50 = 60%.\n- **Recall (độ phủ)** = trong số thật sự rời đi, tìm được bao nhiêu = 30 / 40 = 75%.\n- **F1** là số dung hòa của hai chỉ số trên: $2 \\times \\frac{0{,}6 \\times 0{,}75}{0{,}6 + 0{,}75} = 0{,}67$.\n\n\n> [!EXAMPLE] Ví dụ 2: Bẫy của con số 88%\n> Trong bộ dữ liệu Bank Marketing, 88,3% khách từ chối. Một nghiên cứu năm 2015 thử nhiều phương pháp trên bộ này, và mạng nơ-ron đạt độ chính xác chung cao nhất là 88,31%.\n> Người luôn nói \"không\" cũng đúng khoảng 88,3%, nhưng tìm được **0** khách muốn gửi tiền, tức recall bằng 0. Vì vậy, khi hai nhãn chênh nhau nhiều, đừng chỉ nhìn accuracy. Hãy hỏi precision, recall, và luôn so với mốc nền \"đoán theo số đông\".\n> Nguồn: [Keles & Keles, 2015](https://arxiv.org/pdf/1511.03532)\n\n## 3. Sai kiểu nào đắt hơn?\n\n| Tình huống | Bỏ sót (FN) | Báo động nhầm (FP) | Ưu tiên |\n| :--- | :--- | :--- | :--- |\n| Cảnh báo lừa đảo khi chuyển tiền | Khách mất tiền | Khách mất vài giây đọc cảnh báo | Recall |\n| Khóa tài khoản tự động | Tài khoản xấu hoạt động thêm một lúc | Khách tốt không rút được tiền | Precision |\n| Gửi quà giữ khách | Mất một khách | Tốn một phần quà | Tùy giá trị khách và giá quà |\n\nHạ ngưỡng xác suất thì recall tăng nhưng precision thường giảm. Không có ngưỡng đúng cho mọi trường hợp. Bài 5.3 sẽ chọn ngưỡng bằng tiền.\n\n> [!WARNING] Nhãn dự đoán gắn vào con người\n> \"Khách có nguy cơ gian lận\" là một phỏng đoán, không phải sự thật về người đó. Với quyết định ảnh hưởng lớn như khóa tài khoản hay từ chối cho vay, phải có người xem lại và có cách để khách khiếu nại.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i04_kmeans",
      "moduleId": "bda_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Chia khách thành nhóm khi chưa biết trước có nhóm nào?",
      "summary": "Phân cụm k-means, chuẩn hóa dữ liệu, chọn số cụm và đặt tên cho cụm.",
      "externalUrl": "https://www.youtube.com/watch?v=7cg9HYKYO1A",
      "contentText": "> Câu hỏi của bài: **ở Bài 3.3, bạn tự đặt ngưỡng để chia nhóm khách. Nếu để máy tự chia, nó có ra cùng kết quả không?**\n\nHọc xong bài này, bạn chạy được k-means trong R, giải thích vì sao phải chuẩn hóa, và đặt tên có ích cho từng cụm *(CLO1, CLO2, CLO3)*.\n\n## 1. Học có giám sát và không giám sát\n\nHồi quy và phân loại là **học có giám sát**: dữ liệu quá khứ có sẵn đáp án. **Phân cụm (clustering)** là **học không giám sát**: không có đáp án, máy chỉ tìm những đối tượng giống nhau để xếp cạnh nhau. Thuật toán **k-means** làm bốn bước:\n\n1. Chọn số cụm $k$ và đặt $k$ tâm ở vị trí ngẫu nhiên.\n2. Gán mỗi điểm vào tâm gần nhất.\n3. Dời mỗi tâm về giá trị trung bình của các điểm thuộc nó.\n4. Lặp lại bước 2 và 3 đến khi không điểm nào đổi cụm.\n\n## 2. Vì sao phải chuẩn hóa?\n\nKhoảng cách bị biến có đơn vị lớn lấn át. Khách chênh nhau 300 nghìn đồng bị coi là xa hơn khách chênh nhau 5 đơn, chỉ vì 300 lớn hơn 5. **Chuẩn hóa** đưa mỗi biến về trung bình 0 và độ lệch chuẩn 1, để các biến có tiếng nói ngang nhau:\n\n$$z = \\frac{x - \\bar{x}}{s}$$\n\n## 3. Chạy trên 9 khách của cửa hàng\n\n```r\nrfm <- data.frame(\n  orders = c(6, 3, 4, 1, 2, 3, 1, 1, 3),\n  spend  = c(2490, 420, 1770, 300, 180, 690, 120, 300, 570),\n  row.names = paste0(\"C0\", 1:9))\nset.seed(1)\nkm <- kmeans(scale(rfm), centers = 3, nstart = 20)\ngroups <- split(rownames(rfm), km[[\"cluster\"]])\nunname(groups[order(-tapply(rfm[[\"spend\"]], km[[\"cluster\"]], mean))])\naggregate(rfm, list(cluster = km[[\"cluster\"]]), mean)\n```\n\n```text\n[[1]]\n[1] \"C01\" \"C03\"\n\n[[2]]\n[1] \"C02\" \"C06\" \"C09\"\n\n[[3]]\n[1] \"C04\" \"C05\" \"C07\" \"C08\"\n\n  cluster orders spend\n1       1   5.00  2130\n2       2   1.25   225\n3       3   3.00   560\n```\n\n> [!EXAMPLE] Ví dụ 3: Đọc và đặt tên ba cụm\n> **C01, C03:** trung bình 5 đơn và 2.130 nghìn đồng, là \"khách lớn\".\n> **C02, C06, C09:** trung bình 3 đơn và 560 nghìn đồng, là \"khách đều đặn\".\n> **C04, C05, C07, C08:** trung bình 1,25 đơn và 225 nghìn đồng, là \"khách mua ít\".\n> Kết quả gần giống bảng chia tay ở Bài 3.3. Nếu **không** chuẩn hóa, máy tách C01 và C03 thành hai cụm riêng rồi gộp cả 7 khách còn lại vào một cụm, vì chỉ còn số tiền là có tiếng nói.\n\n\n## 4. Chọn k bằng bao nhiêu?\n\n**Phương pháp khuỷu tay (elbow):** vẽ tổng khoảng cách bên trong cụm theo $k$, chọn chỗ đường bắt đầu nằm ngang. Với dữ liệu này, tổng đó giảm từ 16 ($k = 1$) xuống 3,68 ($k = 2$), 1,48 ($k = 3$) rồi 0,36 ($k = 4$). Con số chỉ gợi ý. Câu hỏi quyết định là: **bạn có làm được điều gì khác nhau cho từng nhóm không?** Đội ngũ chỉ chạy nổi 3 chương trình thì chia 8 cụm là vô ích.\n\n> [!TIP] Phân cụm luôn cho ra cụm\n> Dù dữ liệu không có nhóm nào, k-means vẫn chia đủ $k$ nhóm. Hãy kiểm tra bằng cách chạy lại với `set.seed` khác hoặc bỏ bớt vài khách. Nếu nhóm thay đổi hẳn, đừng xây chiến lược trên đó.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i04_forecast",
      "moduleId": "bda_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.4: Tháng sau bán được bao nhiêu?",
      "summary": "Xu hướng, mùa vụ, dự báo ngây thơ, trung bình trượt, san bằng mũ và sai số MAPE.",
      "externalUrl": "https://www.youtube.com/watch?v=n4-Lg2oNDjE",
      "contentText": "> Câu hỏi của bài: **doanh thu mười hai tháng tăng đều từ 80 lên 116 triệu đồng, rồi tháng cuối vọt lên 150. Dự báo tháng 13 là 150, 125 hay 120?**\n\nHọc xong bài này, bạn tính dự báo bằng ba cách đơn giản, đo sai số và chọn cách có sai số nhỏ hơn trên dữ liệu đã qua *(CLO1, CLO2)*.\n\n## 1. Bốn thành phần của chuỗi thời gian\n\n- **Xu hướng:** tăng hoặc giảm dài hạn.\n- **Mùa vụ:** lặp lại theo chu kỳ cố định, như Tết, cuối tuần, tựu trường.\n- **Chu kỳ:** lên xuống nhiều năm theo nền kinh tế, độ dài không cố định.\n- **Ngẫu nhiên:** phần còn lại không đoán được.\n\n## 2. Ba cách dự báo đơn giản\n\n- **Ngây thơ (naive):** tháng sau bằng tháng này. Đây là mốc nền mà mọi cách khác phải vượt qua.\n- **Trung bình trượt 3 tháng (MA3):** trung bình của ba tháng gần nhất. Làm mượt nhiễu nhưng phản ứng chậm.\n- **San bằng mũ:** trộn số thật mới nhất với dự báo cũ theo hệ số $\\alpha$ từ 0 đến 1. $\\alpha$ càng lớn càng tin vào số mới.\n\n$$F_{t+1} = \\alpha \\, y_t + (1 - \\alpha) \\, F_t$$\n\nDoanh thu 12 tháng (triệu đồng, số minh họa): 80, 84, 90, 88, 95, 100, 97, 104, 110, 108, 116, 150.\n\n> [!EXAMPLE] Ví dụ 4: Dự báo tháng 13\n> **Naive:** 150.\n> **MA3:** (108 + 116 + 150) / 3 = 124,7.\n> **San bằng mũ,** $\\alpha = 0{,}3$**, bắt đầu từ** $F_1 = 80$: 119,7.\n> Ba con số chênh nhau 30 triệu, vì mỗi cách tin vào tháng 12 ở mức khác nhau. Câu hỏi kinh doanh là: 150 là bước nhảy lâu dài hay chỉ là một đợt bán Tết?\n\n## 3. Đo sai số để chọn\n\nGiả vờ đứng ở quá khứ, dự báo từng tháng rồi so với số thật. Hai thước đo hay dùng:\n\n$$MAE = \\frac{1}{n}\\sum \\left\\lvert y_t - F_t \\right\\rvert \\qquad MAPE = \\frac{100\\%}{n}\\sum \\left\\lvert \\frac{y_t - F_t}{y_t} \\right\\rvert$$\n\n| Cách (dự báo tháng 4 đến 12) | MAE | MAPE |\n| :--- | :---: | :---: |\n| Naive | 8,2 | 6,8% |\n| MA3 | 10,1 | 8,5% |\n| San bằng mũ, $\\alpha = 0{,}3$ | 13,3 | 11,4% |\n| San bằng mũ, $\\alpha = 0{,}8$ | 8,2 | 6,7% |\n\nKhi dữ liệu có xu hướng tăng, cách nào càng \"nhớ lâu\" thì càng tụt lại phía sau. Cách naive gần như ngang với cách tốt nhất, và đó là lý do phải luôn so với nó. MAPE dễ hiểu vì tính bằng phần trăm, nhưng không dùng được khi giá trị thật có thể bằng 0.\n\n> [!TIP] Góc nhìn Việt Nam: khách quốc tế và tính mùa vụ\n> Theo Cục Thống kê, tháng 9/2026 Việt Nam đón khoảng 1,77 triệu lượt khách quốc tế, giảm 11,3% so với tháng 8. Đến tháng 11, con số là 2,02 triệu. Nếu chỉ nhìn tháng 9, bạn sẽ báo động nhầm: so với cùng kỳ năm trước, tháng 9 vẫn tăng 16,1%. Với dữ liệu mùa vụ, mốc nền tốt là **cùng tháng năm trước**.\n> Nguồn: [Báo cáo 9 tháng](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/10/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iii-va-9-thang-nam-2026/); [Báo cáo 11 tháng](https://www.nso.gov.vn/bai-top/2026/12/bao-cao-tinh-hinh-kinh-te-xa-hoi-thang-muoi-mot-va-11-thang-nam-2026/); [Forecasting: Principles and Practice](https://otexts.com/fpp3/)\n\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Phương trình hồi quy là $\\hat{y} = 12 + 3x$, với $x$ từ 1 đến 10. Dự đoán khi $x = 6$. Có nên dùng cho $x = 40$ không?\n2. Mô hình báo động 80 giao dịch, trong đó 20 là gian lận thật. Tổng cộng có 25 giao dịch gian lận. Tính precision và recall.\n3. Ba tháng gần nhất bán 90, 100, 110. Tính dự báo naive và MA3.\n\n\n> **Đáp án:** **(1)** 30; không, vì 40 nằm xa ngoài vùng dữ liệu. **(2)** Precision 20/80 = 25%, recall 20/25 = 80%. **(3)** Naive 110, MA3 là 100. Chuỗi đang tăng nên MA3 có thể thấp hơn thực tế.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i04_fc",
      "moduleId": "bda_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Bốn nhóm kỹ thuật (8 thẻ)",
      "summary": "Hồi quy, phân loại, phân cụm và dự báo.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "bda_fc04_1",
            "front": "Hồi quy đoán gì, phân loại đoán gì?",
            "back": "Hồi quy đoán một con số, phân loại đoán một nhãn"
          },
          {
            "id": "bda_fc04_2",
            "front": "Phần dư là gì?",
            "back": "Giá trị thật trừ giá trị dự đoán"
          },
          {
            "id": "bda_fc04_3",
            "front": "Precision",
            "back": "Trong số bị báo động, tỉ lệ đúng: TP / (TP + FP)"
          },
          {
            "id": "bda_fc04_4",
            "front": "Recall",
            "back": "Trong số thật sự dương tính, tỉ lệ tìm được: TP / (TP + FN)"
          },
          {
            "id": "bda_fc04_5",
            "front": "Học không giám sát là gì?",
            "back": "Tìm cấu trúc trong dữ liệu không có sẵn đáp án, ví dụ phân cụm"
          },
          {
            "id": "bda_fc04_6",
            "front": "Vì sao chuẩn hóa trước khi chạy k-means?",
            "back": "Để biến có đơn vị lớn không lấn át khoảng cách"
          },
          {
            "id": "bda_fc04_7",
            "front": "Dự báo naive là gì?",
            "back": "Kỳ sau bằng kỳ này; dùng làm mốc nền"
          },
          {
            "id": "bda_fc04_8",
            "front": "MAPE",
            "back": "Sai số tuyệt đối trung bình tính theo phần trăm"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i04_quiz",
      "moduleId": "bda_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Kỹ thuật phân tích dữ liệu (8 câu • 20 phút)",
      "summary": "Kiểm tra hồi quy, ma trận nhầm lẫn, k-means và dự báo.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "bda_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Muốn đoán khách sẽ rời đi hay ở lại, dùng nhóm kỹ thuật nào?",
            "options": [
              {
                "id": "a",
                "text": "Hồi quy tuyến tính"
              },
              {
                "id": "b",
                "text": "Phân cụm"
              },
              {
                "id": "c",
                "text": "Phân loại"
              },
              {
                "id": "d",
                "text": "Trung bình trượt"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Kết quả cần đoán là một nhãn (rời đi, ở lại) và dữ liệu quá khứ có đáp án.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bda_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Dự báo naive cho tháng sau là gì?",
            "options": [
              {
                "id": "a",
                "text": "Bằng giá trị của tháng này"
              },
              {
                "id": "b",
                "text": "Bằng trung bình của cả năm"
              },
              {
                "id": "c",
                "text": "Bằng 0"
              },
              {
                "id": "d",
                "text": "Bằng giá trị cao nhất từng có"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Naive là mốc nền đơn giản nhất. Cách khác phải có sai số nhỏ hơn thì mới đáng dùng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bda_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Hồi quy cho $\\hat{y} = 20 + 5{,}6x$, với $x$ là chi quảng cáo và $y$ là doanh thu (triệu đồng). Số 5,6 nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Không quảng cáo thì doanh thu là 5,6 triệu"
              },
              {
                "id": "b",
                "text": "Chi thêm 1 triệu đi cùng với doanh thu cao hơn trung bình 5,6 triệu"
              },
              {
                "id": "c",
                "text": "Mô hình đúng 5,6% số lần"
              },
              {
                "id": "d",
                "text": "Quảng cáo chắc chắn là nguyên nhân duy nhất của doanh thu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hệ số góc cho biết mức thay đổi trung bình của y khi x tăng 1 đơn vị; nó không chứng minh nguyên nhân.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bda_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Chạy k-means với tuổi (18 đến 70) và thu nhập (5.000.000 đến 80.000.000 đồng) mà không chuẩn hóa. Điều gì xảy ra?",
            "options": [
              {
                "id": "a",
                "text": "Các cụm gần như chỉ dựa vào tuổi"
              },
              {
                "id": "b",
                "text": "Thuật toán báo lỗi và dừng"
              },
              {
                "id": "c",
                "text": "Kết quả không đổi so với khi chuẩn hóa"
              },
              {
                "id": "d",
                "text": "Các cụm gần như chỉ dựa vào thu nhập"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Thu nhập có đơn vị lớn hơn rất nhiều nên lấn át khoảng cách giữa các khách.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bda_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Mô hình báo động 50 khách, đúng 30. Thực tế có 40 khách rời đi. Precision và recall lần lượt là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "75% và 60%"
              },
              {
                "id": "b",
                "text": "85% và 80%"
              },
              {
                "id": "c",
                "text": "30% và 40%"
              },
              {
                "id": "d",
                "text": "60% và 75%"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Precision = 30/50 = 60%. Recall = 30/40 = 75%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bda_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Chỉ 2% giao dịch là gian lận. Một mô hình đạt accuracy 98% nhưng không bắt được vụ nào. Bạn nói gì với sếp?",
            "options": [
              {
                "id": "a",
                "text": "Mô hình rất tốt, vì đúng 98%"
              },
              {
                "id": "b",
                "text": "Cần tăng accuracy lên 99% là đủ"
              },
              {
                "id": "c",
                "text": "Mô hình vô dụng cho mục tiêu này, vì recall bằng 0"
              },
              {
                "id": "d",
                "text": "Gian lận 2% là quá ít nên không cần quan tâm"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Luôn đoán \"bình thường\" cũng đúng 98%. Khi nhãn hiếm, phải nhìn recall và precision.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bda_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Bốn tháng gần nhất bán 60, 90, 100, 110. Dự báo MA3 cho tháng tới là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "100"
              },
              {
                "id": "b",
                "text": "90"
              },
              {
                "id": "c",
                "text": "110"
              },
              {
                "id": "d",
                "text": "120"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chỉ lấy ba tháng gần nhất: (90 + 100 + 110) / 3 = 100.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "bda_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Mô hình xếp một khách vào nhóm \"nguy cơ không trả nợ\". Cách xử lý nào đúng đạo đức nghề nghiệp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Từ chối ngay và không giải thích"
              },
              {
                "id": "b",
                "text": "Coi đó là phỏng đoán, có người xem lại hồ sơ trước khi quyết định"
              },
              {
                "id": "c",
                "text": "Báo cho người quen của khách biết"
              },
              {
                "id": "d",
                "text": "Xóa kết quả vì mô hình có thể sai"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nhãn dự đoán không phải sự thật về một người. Quyết định ảnh hưởng lớn cần con người xem lại và giải thích được.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i05_overfit",
      "moduleId": "bda_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Vì sao mô hình đúng 100% trên dữ liệu cũ lại sai thảm hại trên dữ liệu mới?",
      "summary": "Tập huấn luyện và tập kiểm tra, học vẹt, rò rỉ dữ liệu và cách chia dữ liệu đúng.",
      "externalUrl": "https://www.youtube.com/watch?v=u0fbKFgl_kg",
      "contentText": "> Câu hỏi của bài: **một sinh viên thuộc lòng đáp án đề cũ và được 10 điểm khi làm lại đề đó. Điểm 10 này nói gì về kỳ thi sắp tới?**\n\nHọc xong bài này, bạn chia dữ liệu thành tập huấn luyện và tập kiểm tra, nhận ra học vẹt và rò rỉ dữ liệu *(CLO1, CLO2)*.\n\n## 1. Đừng chấm bài bằng đề đã học\n\nMục đích của mô hình là đoán đúng những trường hợp **chưa gặp**. Vì vậy ta chia dữ liệu quá khứ làm hai phần:\n\n- **Tập huấn luyện (training set)**, thường 70 đến 80%: dùng để xây mô hình.\n- **Tập kiểm tra (test set)**, 20 đến 30% còn lại: cất đi, chỉ mở ra để chấm điểm.\n\n**Học vẹt (overfitting)** là khi mô hình nhớ cả nhiễu của dữ liệu huấn luyện. Dấu hiệu rất rõ: sai số trên tập huấn luyện rất nhỏ, còn trên tập kiểm tra lại lớn. Ngược lại, **học thiếu (underfitting)** là khi mô hình quá đơn giản nên sai ở cả hai tập.\n\n## 2. Thấy học vẹt bằng một ví dụ nhỏ\n\nBảy điểm huấn luyện nằm gần một đường thẳng. Ta thử đường thẳng (bậc 1) rồi các đường cong ngày càng uốn lượn (đến bậc 6), và đo sai số RMSE, tức căn bậc hai của trung bình bình phương sai số:\n\n```r\ntrain <- data.frame(x = 1:7, y = c(12, 15, 14, 19, 18, 23, 22))\ntest  <- data.frame(x = c(1.5, 3.5, 5.5, 8), y = c(13, 17, 20, 26))\nrmse  <- function(m, d) sqrt(mean((d[[\"y\"]] - predict(m, d))^2))\nresult <- sapply(c(1, 3, 6), function(k) {\n  m <- lm(y ~ poly(x, k), data = train)\n  c(degree = k, train = rmse(m, train), test = rmse(m, test))\n})\nround(t(result), 2)\n```\n\n```text\n     degree train  test\n[1,]      1  1.33  0.68\n[2,]      3  1.29  1.83\n[3,]      6  0.00 94.54\n```\n\n> [!EXAMPLE] Ví dụ 1: Đọc bảng sai số\n> Đường bậc 6 đi qua đúng cả bảy điểm nên sai số huấn luyện bằng 0. Trên dữ liệu mới, sai số của nó là 94,54, còn đường thẳng chỉ 0,68. Riêng tại x = 8, đường bậc 6 đoán khoảng -163 trong khi giá trị thật là 26.\n> **Kết luận:** luôn báo cáo sai số trên tập kiểm tra, và ưu tiên mô hình đơn giản khi kết quả ngang nhau.\n\n## 3. Rò rỉ dữ liệu\n\n**Rò rỉ dữ liệu (data leakage)** xảy ra khi mô hình được xem thông tin mà lúc dùng thật chưa thể có. Kết quả thử nghiệm sẽ đẹp giả tạo. Ba kiểu hay gặp:\n\n1. **Cột có sau kết quả:** thời lượng cuộc gọi trong bộ dữ liệu Bank Marketing (Bài 2.1), hay cột \"ngày đóng tài khoản\" khi đoán khách rời đi.\n2. **Trộn thời gian:** dùng tháng 10 để đoán tháng 9. Với dữ liệu theo thời gian, phải huấn luyện trên quá khứ, kiểm tra trên phần sau.\n3. **Cùng một khách ở cả hai tập:** mô hình nhận ra khách chứ không học quy luật.\n\n> [!WARNING] Đẹp quá thì phải nghi\n> Mô hình kinh doanh đúng 99% ngay lần đầu thường là do rò rỉ. Trước khi ăn mừng, hãy hỏi từng cột: \"Vào đúng thời điểm cần dự đoán, tôi đã biết giá trị này chưa?\"\n\nKhi dữ liệu ít, người ta dùng **kiểm tra chéo (cross-validation)**: chia dữ liệu thành 5 phần, lần lượt giữ một phần để kiểm tra, rồi lấy trung bình 5 điểm số.\n\n> Nguồn: [An Introduction to Statistical Learning (đọc miễn phí)](https://www.statlearning.com/); [Tài liệu gói nlpred, CRAN](https://search.r-project.org/CRAN/refmans/nlpred/html/bank.html)",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i05_cycle",
      "moduleId": "bda_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Một dự án dữ liệu đi qua những bước nào?",
      "summary": "Chu kỳ xử lý dữ liệu, quy trình CRISP-DM, ETL và cách chia thời gian cho dự án nhóm.",
      "externalUrl": "https://www.youtube.com/watch?v=X5GG58CGkag",
      "contentText": "> Câu hỏi của bài: **nhóm bạn có ba tuần để làm tiểu luận. Nếu dành hai tuần rưỡi để vẽ biểu đồ và lập mô hình, điều gì dễ hỏng nhất?**\n\nHọc xong bài này, bạn mô tả chu kỳ xử lý dữ liệu và sáu giai đoạn CRISP-DM, rồi lập kế hoạch cho dự án của nhóm *(CLO1, CLO3)*.\n\n## 1. Chu kỳ xử lý dữ liệu\n\nDù dùng công cụ nào, dữ liệu cũng đi qua sáu bước, rồi quay lại từ đầu với câu hỏi mới:\n\n1. **Thu thập:** từ phần mềm bán hàng, khảo sát, trang web, cảm biến.\n2. **Chuẩn bị:** làm sạch, thống nhất định dạng.\n3. **Nhập:** đưa vào cơ sở dữ liệu hoặc tệp chuẩn.\n4. **Xử lý:** ghép, tổng hợp, tính toán, chạy mô hình.\n5. **Xuất:** bảng, biểu đồ, báo cáo, cảnh báo.\n6. **Lưu trữ:** cất giữ có phân quyền và **xóa khi hết mục đích dùng**.\n\nTrong doanh nghiệp, bước 1 đến 3 thường được tự động hóa và gọi là **ETL** (extract, transform, load): lấy ra, biến đổi, nạp vào kho dữ liệu.\n\n## 2. CRISP-DM: thêm phần kinh doanh vào\n\n**CRISP-DM** là quy trình phổ biến cho dự án khai thác dữ liệu. Nó bắt đầu và kết thúc ở doanh nghiệp, không phải ở máy tính.\n\n| Giai đoạn | Câu hỏi phải trả lời | Ví dụ: giữ chân khách |\n| :--- | :--- | :--- |\n| 1. Hiểu kinh doanh | Quyết định nào sẽ thay đổi? | Gửi ưu đãi giữ chân cho ai |\n| 2. Hiểu dữ liệu | Có gì, thiếu gì? | Đơn hàng 12 tháng, thiếu lý do rời đi |\n| 3. Chuẩn bị dữ liệu | Một dòng là gì? Cột nào dùng được? | Một dòng một khách, có R, F, M |\n| 4. Lập mô hình | Cách đơn giản nào thử trước? | Quy tắc 60 ngày, rồi cây quyết định |\n| 5. Đánh giá | Có hơn mốc nền không, có lãi không? | So với quy tắc 60 ngày trên tập kiểm tra |\n| 6. Triển khai | Ai dùng, ai theo dõi? | Danh sách mỗi sáng thứ hai, đo lại hằng tháng |\n\nCác mũi tên của CRISP-DM đi cả hai chiều. Hiểu dữ liệu xong, bạn thường phải quay lại sửa câu hỏi. Đó là chuyện bình thường, không phải thất bại.\n\n> [!EXAMPLE] Ví dụ 2: Kế hoạch ba tuần cho tiểu luận nhóm\n> **Tuần 1:** chốt câu hỏi, lấy dữ liệu, xem năm câu hỏi EDA. Cuối tuần phải có một bảng thô mở được.\n> **Tuần 2:** làm sạch, ghi nhật ký, làm phân tích mô tả và một mô hình đơn giản có mốc nền.\n> **Tuần 3:** đánh giá, viết đề xuất, nhờ nhóm khác đọc thử. Hai ngày cuối chỉ để sửa.\n\n> [!TIP] Làm mỏng mà trọn vòng\n> Tuần đầu, hãy làm một bản rất sơ sài nhưng đủ từ đầu đến cuối: một câu hỏi, một bảng, một biểu đồ, một câu đề xuất. Sau đó mới làm dày từng phần. Nhóm nào làm hoàn hảo bước 1 rồi mới sang bước 2 thường không kịp bước 6.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i05_decide",
      "moduleId": "bda_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Làm sao đổi một dự đoán thành tiền, và biết chắc nó có hiệu quả?",
      "summary": "Chọn ngưỡng theo lãi và chi phí, thử nghiệm A/B, cỡ mẫu và cách đọc kết quả.",
      "externalUrl": "https://www.youtube.com/watch?v=x2iHa5sZ1ec",
      "contentText": "> Câu hỏi của bài: **mô hình nói một khách có 25% khả năng rời đi. Có nên tặng phiếu 50 nghìn đồng để giữ khách đó không?**\n\nHọc xong bài này, bạn tính lợi ích kỳ vọng để chọn ngưỡng hành động, và đọc đúng kết quả của một thử nghiệm A/B *(CLO2, CLO3)*.\n\n## 1. Khi nào nên hành động?\n\nGiả sử (số minh họa): phiếu tốn 50 nghìn đồng, giữ được một khách thì lãi thêm 500 nghìn đồng, và phiếu chỉ thuyết phục được 30% số khách định rời đi. Với khách có xác suất rời đi là $p$, lợi ích kỳ vọng là:\n\n$$E = p \\times 0{,}3 \\times 500 - 50$$\n\nHành động khi $E > 0$, tức $p > 50 / 150 \\approx 33{,}3\\%$. Khách có 25% khả năng rời đi cho $E = 37{,}5 - 50 = -12{,}5$, nên **chưa nên tặng**. Ngưỡng đúng đến từ chi phí và lợi ích, không phải con số 50% mặc định của phần mềm.\n\n\n> [!EXAMPLE] Ví dụ 3: Mô hình ở Bài 4.2 đáng giá bao nhiêu?\n> **Tặng cho 50 khách bị báo động:** tốn 2.500; trong 30 khách thật sự định đi, giữ được 9 người, lãi 4.500. Còn lời 2.000 nghìn đồng.\n> **Tặng cho cả 200 khách:** tốn 10.000; giữ được 12 người, lãi 6.000. Lỗ 4.000 nghìn đồng.\n> Mô hình chỉ đúng 60% số lần báo động mà vẫn có lời. Giá trị của mô hình nằm ở quyết định, không ở điểm số.\n\n## 2. Thử nghiệm A/B: hỏi thực tế thay vì đoán\n\nCon số 30% ở trên từ đâu ra? Phải thử. **Thử nghiệm A/B** chia khách **ngẫu nhiên** thành hai nhóm: nhóm A giữ nguyên, nhóm B nhận thay đổi. Nhờ chia ngẫu nhiên, hai nhóm giống nhau về mọi mặt khác, nên chênh lệch kết quả là do thay đổi hoặc do may rủi. Phép kiểm định cho biết may rủi có đủ để giải thích hay không.\n\nTrang mua hàng cũ có 40 đơn trên 1.000 lượt xem, trang mới có 56 đơn trên 1.000 lượt xem:\n\n```r\nsmall <- prop.test(c(56, 40), c(1000, 1000), correct = FALSE)\nlarge <- prop.test(c(280, 200), c(5000, 5000), correct = FALSE)\nround(c(p_small = small[[\"p.value\"]], p_large = large[[\"p.value\"]]), 4)\nround(100 * small[[\"conf.int\"]][1:2], 1)\nround(100 * large[[\"conf.int\"]][1:2], 1)\nceiling(power.prop.test(p1 = 0.04, p2 = 0.056, power = 0.8)[[\"n\"]])\n```\n\n```text\np_small p_large\n 0.0942  0.0002\n[1] -0.3  3.5\n[1] 0.8 2.4\n[1] 2801\n```\n\n> [!EXAMPLE] Ví dụ 4: Cùng tỉ lệ, hai kết luận\n> **1.000 lượt mỗi nhóm:** tỉ lệ 4,0% và 5,6%, giá trị p là 0,094. Chênh lệch thật có thể nằm từ -0,3 đến 3,5 điểm phần trăm. Chưa đủ bằng chứng.\n> **5.000 lượt mỗi nhóm:** vẫn 4,0% và 5,6%, nhưng p là 0,0002 và chênh lệch từ 0,8 đến 2,4 điểm phần trăm. Có thể đổi sang trang mới.\n> Muốn có 80% cơ hội phát hiện mức chênh này, cần khoảng 2.801 lượt mỗi nhóm. Hãy tính cỡ mẫu **trước khi** chạy.\n\n## 3. Bốn lỗi hay gặp khi thử nghiệm\n\n- **Dừng ngay khi thấy đẹp.** Xem kết quả mỗi ngày và dừng lúc p nhỏ hơn 0,05 sẽ làm tăng số kết luận sai. Chốt trước ngày kết thúc.\n- **Chia không ngẫu nhiên:** khách cũ xem trang A, khách mới xem trang B.\n- **Thử mười thứ một lúc** rồi chỉ khoe thứ có kết quả đẹp.\n- **Quên chỉ số đối trọng:** đơn tăng nhưng trả hàng cũng tăng.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Mô hình có sai số huấn luyện 1,2 và sai số kiểm tra 9,5. Đây là lỗi gì? Nêu hai cách sửa.\n2. Tin nhắn nhắc khách tốn 2 nghìn đồng, giữ được khách thì lãi 100 nghìn đồng, thuyết phục được 10% số khách định đi. Nên nhắn cho khách có xác suất rời đi từ bao nhiêu?\n3. Đoán doanh thu tháng 12 bằng mô hình có cột \"tổng thưởng cuối năm của nhân viên\", được chốt vào tháng 1. Vấn đề là gì?\n\n\n> **Đáp án:** **(1)** Học vẹt. Dùng mô hình đơn giản hơn, thêm dữ liệu, hoặc bớt biến. **(2)** p × 0,1 × 100 > 2 nên p > 20%. **(3)** Rò rỉ dữ liệu: vào tháng 12 chưa ai biết con số đó, và nó còn phụ thuộc vào chính doanh thu tháng 12.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i05_fc",
      "moduleId": "bda_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Dự đoán và quyết định (7 thẻ)",
      "summary": "Chia dữ liệu, học vẹt, CRISP-DM và thử nghiệm A/B.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "bda_fc05_1",
            "front": "Tập kiểm tra dùng để làm gì?",
            "back": "Chấm mô hình trên dữ liệu chưa từng thấy"
          },
          {
            "id": "bda_fc05_2",
            "front": "Dấu hiệu của học vẹt",
            "back": "Sai số huấn luyện nhỏ, sai số kiểm tra lớn"
          },
          {
            "id": "bda_fc05_3",
            "front": "Rò rỉ dữ liệu là gì?",
            "back": "Mô hình dùng thông tin chưa có vào lúc cần dự đoán"
          },
          {
            "id": "bda_fc05_4",
            "front": "Sáu giai đoạn CRISP-DM",
            "back": "Hiểu kinh doanh, hiểu dữ liệu, chuẩn bị, lập mô hình, đánh giá, triển khai"
          },
          {
            "id": "bda_fc05_5",
            "front": "ETL",
            "back": "Lấy ra, biến đổi, nạp vào kho dữ liệu"
          },
          {
            "id": "bda_fc05_6",
            "front": "Ngưỡng hành động nên dựa vào đâu?",
            "back": "Chi phí và lợi ích của mỗi quyết định"
          },
          {
            "id": "bda_fc05_7",
            "front": "Vì sao thử nghiệm A/B phải chia ngẫu nhiên?",
            "back": "Để hai nhóm giống nhau về mọi mặt khác"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i05_quiz",
      "moduleId": "bda_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Đánh giá mô hình và ra quyết định (7 câu • 18 phút)",
      "summary": "Kiểm tra cách chia dữ liệu, học vẹt, rò rỉ dữ liệu, CRISP-DM và thử nghiệm A/B.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 18,
        "questions": [
          {
            "id": "bda_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Giai đoạn đầu tiên của CRISP-DM là gì?",
            "options": [
              {
                "id": "a",
                "text": "Lập mô hình"
              },
              {
                "id": "b",
                "text": "Chuẩn bị dữ liệu"
              },
              {
                "id": "c",
                "text": "Hiểu kinh doanh"
              },
              {
                "id": "d",
                "text": "Triển khai"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Phải biết quyết định nào sẽ thay đổi thì mới chọn được dữ liệu và mô hình.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "bda_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Tập kiểm tra được dùng khi nào?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ khi chấm điểm mô hình đã xây xong"
              },
              {
                "id": "b",
                "text": "Ngay từ đầu để xây mô hình"
              },
              {
                "id": "c",
                "text": "Khi tập huấn luyện bị mất"
              },
              {
                "id": "d",
                "text": "Chỉ khi dữ liệu có lỗi"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nếu dùng tập kiểm tra để xây mô hình, điểm số không còn cho biết mô hình làm tốt đến đâu trên dữ liệu mới.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "bda_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Mô hình A có sai số huấn luyện 0,5, kiểm tra 12. Mô hình B có sai số huấn luyện 3,0, kiểm tra 3,4. Nên chọn mô hình nào?",
            "options": [
              {
                "id": "a",
                "text": "A, vì sai số huấn luyện nhỏ nhất"
              },
              {
                "id": "b",
                "text": "B, vì sai số trên dữ liệu mới nhỏ hơn nhiều"
              },
              {
                "id": "c",
                "text": "A, vì mô hình phức tạp luôn tốt hơn"
              },
              {
                "id": "d",
                "text": "Không chọn được vì thiếu accuracy"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "A học vẹt: rất giỏi trên dữ liệu cũ nhưng kém trên dữ liệu mới. Ta dùng mô hình cho dữ liệu mới.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "bda_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Cột nào gây rò rỉ dữ liệu khi đoán \"khách có hủy đơn hay không\" vào lúc khách vừa đặt?",
            "options": [
              {
                "id": "a",
                "text": "Giờ đặt hàng"
              },
              {
                "id": "b",
                "text": "Số món trong giỏ"
              },
              {
                "id": "c",
                "text": "Kênh bán hàng"
              },
              {
                "id": "d",
                "text": "Số tiền đã hoàn lại cho khách"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tiền chỉ được hoàn sau khi đơn đã hủy, nên vào lúc đặt hàng chưa ai biết giá trị này.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "bda_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Phiếu quà giá 40 nghìn đồng thuyết phục được 20% số khách định rời đi. Mỗi khách ở lại mang về 400 nghìn đồng lãi. Nên tặng cho khách có xác suất rời đi trên mức nào?",
            "options": [
              {
                "id": "a",
                "text": "20%"
              },
              {
                "id": "b",
                "text": "10%"
              },
              {
                "id": "c",
                "text": "80%"
              },
              {
                "id": "d",
                "text": "50%"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Lợi ích kỳ vọng là p × 0,2 × 400 - 40 = 80p - 40, lớn hơn 0 khi p > 50%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "bda_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Thử nghiệm A/B cho chênh lệch 1,6 điểm phần trăm, khoảng tin cậy 95% từ -0,3 đến 3,5. Kết luận nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Bản mới chắc chắn tốt hơn 1,6 điểm"
              },
              {
                "id": "b",
                "text": "Bản mới chắc chắn tệ hơn"
              },
              {
                "id": "c",
                "text": "Chưa đủ bằng chứng, vì khoảng chứa số 0"
              },
              {
                "id": "d",
                "text": "Hai bản giống hệt nhau"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Khoảng chứa 0 nghĩa là số liệu còn phù hợp với việc không có chênh lệch. Cần thêm người tham gia.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "bda_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bạn có 3 tuần làm dự án dữ liệu. Cách nào giảm rủi ro không kịp nộp nhiều nhất?",
            "options": [
              {
                "id": "a",
                "text": "Tuần đầu làm một bản sơ sài nhưng đủ các bước, rồi cải thiện dần"
              },
              {
                "id": "b",
                "text": "Dành hai tuần đầu chỉ để chọn phần mềm"
              },
              {
                "id": "c",
                "text": "Làm hoàn hảo từng bước rồi mới sang bước sau"
              },
              {
                "id": "d",
                "text": "Mỗi người làm một đề tài riêng rồi ghép lại"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bản sơ sài đi hết vòng cho thấy sớm chỗ thiếu dữ liệu, khi vẫn còn thời gian sửa.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 18,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i05_present",
      "moduleId": "bda_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, nhóm: Một dự đoán, một quyết định",
      "summary": "Tuần 5 đến 6: trình bày 10 phút một mô hình đơn giản, mốc nền và quyết định mà nó hỗ trợ (20% theo đề cương).",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để góp ý câu chữ trên slide và gợi ý câu hỏi phản biện. Phân tích, biểu đồ và lời trình bày phải do nhóm tự làm. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nCùng nhóm với Bài tập 1, tuần 5 đến tuần 6. Đề tài **Một dự đoán, một quyết định**: trình bày cho \"ban giám đốc\" (lớp học) một mô hình đơn giản và quyết định mà nó hỗ trợ *(CLO1, CLO2, CLO3)*:\n\n1. **Chọn một trong bốn kỹ thuật** của Chương 4: hồi quy, phân loại, phân cụm hoặc dự báo.\n2. **Chia dữ liệu** thành phần huấn luyện và phần kiểm tra. Với phân cụm, hãy chạy lại với hạt giống khác để xem nhóm có ổn định không.\n3. **So với một mốc nền** thật đơn giản: đoán theo số đông, dự báo naive, hoặc quy tắc bằng tay.\n4. **Đổi kết quả thành tiền hoặc thành hành động:** ai làm gì, khi nào, lợi và hại ra sao nếu mô hình sai.\n5. **Nói thật về giới hạn:** dữ liệu lệch chỗ nào, cột nào có thể bị rò rỉ.\n\n**Buổi trình bày:** 10 phút nói và 5 phút trả lời câu hỏi, tối đa 8 slide. Mọi thành viên đều nói. Mỗi slide có một ý chính viết thành câu, và mỗi biểu đồ có đơn vị và nguồn.\n\n**Sản phẩm:** tệp slide, tệp câu lệnh R hoặc SQL, và một trang trả lời ba câu hỏi khó nhất nhóm dự đoán sẽ bị hỏi.\n\n> [!TIP] Mở đầu bằng kết luận\n> Slide đầu tiên nên là: \"Chúng tôi đề nghị ... vì ...\". Người nghe biết mình cần quyết định điều gì thì sẽ theo dõi phần phân tích tốt hơn.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Hình thức slide",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Tối đa 8 slide, mỗi slide một ý chính, chữ đủ lớn, biểu đồ có đơn vị và nguồn."
          },
          {
            "criterion": "Nội dung (CLO1, CLO3)",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Đúng kỹ thuật, có mốc nền và tập kiểm tra, kết quả đổi được thành hành động, nêu rõ giới hạn."
          },
          {
            "criterion": "Công cụ hỗ trợ (CLO2)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Câu lệnh R hoặc SQL chạy lại được, biểu đồ do nhóm tự tạo, trình chiếu suôn sẻ."
          },
          {
            "criterion": "Thuyết trình và trả lời",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Mọi thành viên đều nói, lời dễ hiểu với người không làm dữ liệu, trả lời đúng câu hỏi."
          },
          {
            "criterion": "Thời gian",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đúng 10 phút, chênh không quá 1 phút."
          }
        ]
      },
      "estimatedMinutes": 300,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i06_mining",
      "moduleId": "bda_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Khai thác dữ liệu là gì, và gồm bốn giai đoạn nào?",
      "summary": "Định nghĩa, các nhóm phương pháp, bốn giai đoạn và cách phân biệt phát hiện thật với trùng hợp.",
      "externalUrl": "https://www.youtube.com/watch?v=wKb3v6Tg7mM",
      "contentText": "> Câu hỏi của bài: **bạn đào trong dữ liệu và thấy: khách sinh tháng 3 mua nhiều hơn 20%. Có nên mở chiến dịch \"Tháng 3 vàng\" không?**\n\nHọc xong bài này, bạn giải thích khai thác dữ liệu, xếp đúng phương pháp cho bài toán và đi qua bốn giai đoạn *(CLO1, CLO3)*.\n\n## 1. Khai thác dữ liệu là gì?\n\n**Khai thác dữ liệu (data mining)** là việc tìm ra quy luật **có ích, chưa biết trước và kiểm chứng được** trong một lượng dữ liệu lớn. Nó khác với truy vấn thông thường: khi viết SQL \"doanh thu tháng 11 là bao nhiêu\", bạn đã biết mình tìm gì. Khi khai thác, bạn hỏi \"có điều gì đáng chú ý ở đây?\".\n\n| Nhóm phương pháp | Tìm gì | Ví dụ | Bài học |\n| :--- | :--- | :--- | :---: |\n| Phân loại | Nhãn của đối tượng mới | Thư rác hay không | 4.2 |\n| Hồi quy, dự báo | Một con số | Nhu cầu tuần tới | 4.1, 4.4 |\n| Phân cụm | Nhóm giống nhau | Phân khúc khách | 4.3 |\n| Luật kết hợp | Những thứ hay đi cùng nhau | Món hay mua chung | 6.2 |\n| Phát hiện bất thường | Điểm lệch hẳn | Giao dịch đáng ngờ | 1.4 |\n| Khai thác văn bản | Chủ đề, cảm xúc | Đánh giá của khách | 6.3 |\n\n## 2. Bốn giai đoạn\n\nCác sách chia bước hơi khác nhau. Khóa này dùng bốn giai đoạn, khớp với sáu giai đoạn CRISP-DM ở Bài 5.2:\n\n1. **Xác định vấn đề và thu thập dữ liệu:** câu hỏi, nguồn, quyền sử dụng.\n2. **Chuẩn bị dữ liệu:** làm sạch, ghép, chọn cột, tạo cột mới. Giai đoạn này thường lâu nhất.\n3. **Khai thác:** chạy một vài phương pháp, bắt đầu từ cách đơn giản.\n4. **Đánh giá và áp dụng:** quy luật có đúng trên dữ liệu mới, có ích và có hợp pháp không?\n\n> [!EXAMPLE] Ví dụ 1: Kiểm tra phát hiện \"tháng 3\"\n> Bạn đã so sánh 12 tháng sinh. Nếu thật ra tháng sinh không có ảnh hưởng gì và mỗi phép so sánh có 5% khả năng báo động nhầm, thì khả năng có ít nhất một \"phát hiện\" giả là khoảng 46%.\n> **Cách làm đúng:** coi \"tháng 3\" là giả thuyết, kiểm tra trên dữ liệu của năm khác hoặc trên nhóm khách chưa dùng. Nếu biến mất, đó là trùng hợp.\n\n\n> [!TIP] Ba câu hỏi trước khi tin một quy luật\n> Nó có lặp lại trên dữ liệu mới không? Có lời giải thích hợp lý không? Biết nó rồi thì ta làm gì khác đi? Thiếu một trong ba câu trả lời thì chưa nên chi tiền.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i06_basket",
      "moduleId": "bda_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Khách mua món này thường mua thêm món gì?",
      "summary": "Luật kết hợp với support, confidence, lift, tính bằng SQL trên giỏ hàng của cửa hàng.",
      "externalUrl": "https://www.youtube.com/watch?v=jxuv-0H1nXQ",
      "contentText": "> Câu hỏi của bài: **cà phê và bánh quy được mua chung 7 lần, trà sen và mật ong chỉ 5 lần. Nên đóng gói cặp nào thành combo?**\n\nHọc xong bài này, bạn tính support, confidence, lift và dùng chúng để đề xuất combo *(CLO2, CLO3)*.\n\n## 1. Đếm các cặp bằng SQL\n\nGhép bảng chi tiết món **với chính nó** theo mã đơn. Điều kiện \"mã trước nhỏ hơn mã sau\" giúp mỗi cặp chỉ được đếm một lần:\n\n```sql\nSELECT p1.name AS item_a, p2.name AS item_b, COUNT(*) AS orders_together\nFROM order_items a\nJOIN order_items b ON a.order_id = b.order_id AND a.product_id < b.product_id\nJOIN products p1 ON p1.product_id = a.product_id\nJOIN products p2 ON p2.product_id = b.product_id\nGROUP BY item_a, item_b\nHAVING COUNT(*) >= 2\nORDER BY orders_together DESC;\n```\n\n```text\nitem_a     item_b   orders_together\nCoffee     Cookies  7\nLotus tea  Honey    5\n```\n\n## 2. Ba thước đo của một luật\n\nLuật \"A dẫn đến B\" nghĩa là: đơn có A thì thường có B. Trong 24 đơn hàng, cà phê có trong 12 đơn, bánh quy 11 đơn, trà sen 8 đơn, mật ong 7 đơn.\n\n$$\\text{support} = \\frac{n(A, B)}{n} \\qquad \\text{confidence} = \\frac{n(A, B)}{n(A)} \\qquad \\text{lift} = \\frac{\\text{confidence}}{n(B) / n}$$\n\n- **Support:** cặp này xuất hiện trong bao nhiêu phần trăm số đơn? Quá thấp thì không đáng làm.\n- **Confidence:** trong các đơn có A, bao nhiêu phần trăm có B?\n- **Lift:** có A thì khả năng có B tăng gấp mấy lần so với bình thường? Bằng 1 là không liên quan, lớn hơn 1 là hay đi cùng, nhỏ hơn 1 là hay thay thế nhau.\n\nTính cho hai cặp đứng đầu bảng:\n\n| Luật | Support | Confidence | Lift |\n| :--- | :---: | :---: | :---: |\n| Cà phê → bánh quy | 7/24 = 29,2% | 7/12 = 58,3% | 58,3 / 45,8 = 1,27 |\n| Trà sen → mật ong | 5/24 = 20,8% | 5/8 = 62,5% | 62,5 / 29,2 = 2,14 |\n\n> [!EXAMPLE] Ví dụ 2: So hai cặp\n> Cà phê và bánh quy hay đi cùng nhau chủ yếu vì **cả hai đều bán chạy**. Trà sen và mật ong mới thật sự gắn với nhau: người mua trà sen có khả năng mua mật ong gấp 2,14 lần bình thường.\n\n\n## 3. Từ luật đến hành động\n\n- **Lift cao:** gợi ý \"thêm mật ong?\" khi khách bỏ trà sen vào giỏ, hoặc bán thành hộp quà.\n- **Đừng giảm giá cả hai món** nếu khách vốn đã mua chung. Bạn chỉ mất lãi.\n- **Thử trước khi nhân rộng:** đo giá trị đơn trung bình của nhóm thấy gợi ý và nhóm không thấy (Bài 5.3).\n\n> [!WARNING] 24 đơn hàng là quá ít\n> Ví dụ này để bạn tính tay được. Với 5 đơn trùng nhau, một đơn thêm hay bớt cũng làm lift đổi mạnh. Dữ liệu thật cần hàng nghìn giỏ hàng, và phải đặt mức support tối thiểu để loại các cặp hiếm. Khi có rất nhiều sản phẩm, thuật toán Apriori giúp bỏ qua sớm các nhóm món quá hiếm để tính nhanh hơn.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i06_text",
      "moduleId": "bda_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.3: Đọc 5.000 bình luận của khách trong một buổi chiều?",
      "summary": "Khai thác văn bản, phân tích cảm xúc, khó khăn của tiếng Việt, và cách dùng AI tạo sinh mà không bị nó lừa.",
      "externalUrl": "https://www.youtube.com/watch?v=xUY8RjmPZwk",
      "contentText": "> Câu hỏi của bài: **khách viết: \"Giao nhanh ghê, đặt thứ hai mà thứ sáu mới tới\". Máy đếm từ \"nhanh\" và xếp là khen. Bạn xếp là gì?**\n\nHọc xong bài này, bạn mô tả các bước khai thác văn bản, kiểm tra được kết quả do AI tạo ra và giữ an toàn dữ liệu *(CLO1, CLO2, CLO4)*.\n\n## 1. Biến chữ thành bảng\n\n1. **Thu thập** bình luận và **bỏ thông tin nhận dạng** như tên, số điện thoại, địa chỉ.\n2. **Làm sạch:** thống nhất chữ hoa chữ thường, bỏ ký tự lạ, đổi từ viết tắt (\"ko\", \"k\" thành \"không\").\n3. **Tách từ.** Tiếng Việt khó hơn tiếng Anh vì một từ có thể gồm hai tiếng, như \"chất lượng\".\n4. **Gắn nhãn:** chủ đề (giao hàng, giá, chất lượng) và cảm xúc (khen, chê, trung lập).\n5. **Tổng hợp** thành bảng, rồi phân tích như dữ liệu có cấu trúc.\n\nSau năm bước, sáu bình luận trở thành một bảng như thế này:\n\n| Bình luận (tự đặt) | Chủ đề | Cảm xúc |\n| :--- | :--- | :---: |\n| Trà thơm, sẽ mua lại | Chất lượng | Khen |\n| Hộp bị móp, may mà bánh còn nguyên | Đóng gói | Chê |\n| Giao nhanh ghê, đặt thứ hai mà thứ sáu mới tới | Giao hàng | Chê (mỉa mai) |\n| Giá hơi cao nhưng đáng tiền | Giá | Khen |\n| Shop có bán hộp quà không? | Câu hỏi | Trung lập |\n| Đợi 6 ngày chưa thấy hàng | Giao hàng | Chê |\n\n> [!EXAMPLE] Ví dụ 3: Đọc bảng bình luận\n> Bảng cho thấy cả 2 bình luận về giao hàng đều chê. Việc cần làm là xem lại đơn vị vận chuyển, chứ không phải đổi sản phẩm.\n\n## 2. Dùng AI tạo sinh thế nào cho đúng?\n\nCác công cụ như ChatGPT, Claude hay Gemini gắn nhãn văn bản khá tốt và viết được SQL, R. Nhưng chúng có thể **bịa ra con số nghe rất hợp lý**. Hãy theo bốn quy tắc:\n\n1. **Để AI viết câu lệnh, để máy tính tính.** Đừng hỏi \"tổng là bao nhiêu\"; hãy xin câu SQL rồi tự chạy.\n2. **Chấm thử:** tự gắn nhãn 100 bình luận chọn ngẫu nhiên rồi so với nhãn của AI, dùng ma trận nhầm lẫn ở Bài 4.2.\n3. **Không dán dữ liệu cá nhân hay bí mật công ty** vào công cụ công cộng.\n4. **Ghi lại** đã dùng công cụ nào, câu lệnh nào, sửa những gì.\n\n> [!EXAMPLE] Ví dụ 4: Tin kết quả gắn nhãn của AI đến mức nào?\n> Nhóm bạn tự đọc 100 bình luận, trong đó 30 là chê. AI gắn \"chê\" cho 28 bình luận và đúng 24. Precision là 24/28 = 85,7%, recall là 24/30 = 80%. Nghĩa là AI bỏ sót khoảng một phần năm số lời chê (thường là câu mỉa mai), nên số lời chê trong báo cáo có thể thấp hơn thực tế.\n\n\n> [!TIP] Kể câu chuyện bằng một trang\n> Kết quả phân tích cần được kể lại cho người không làm dữ liệu. Dùng bốn câu: **bối cảnh** (chuyện gì đang xảy ra), **phát hiện** (con số chính), **ý nghĩa** (vì sao quan trọng), **đề nghị** (ai làm gì, khi nào). Thêm một biểu đồ và một câu trích của khách.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i06_law",
      "moduleId": "bda_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.4: Có dữ liệu trong tay thì được làm gì và không được làm gì?",
      "summary": "Luật Bảo vệ dữ liệu cá nhân 2025, Luật Dữ liệu 2024, khử nhận dạng, công bằng và đạo đức nghề nghiệp.",
      "externalUrl": "https://www.youtube.com/watch?v=lDlxcYk0gjo",
      "contentText": "> Câu hỏi của bài: **sếp đưa bạn một tệp 20.000 số điện thoại \"mua được của bên khác\" và bảo nhắn tin quảng cáo. Bạn trả lời thế nào?**\n\nHọc xong bài này, bạn áp dụng các quy định chính về dữ liệu cá nhân khi thu thập, phân tích, chia sẻ, và nhận ra một mô hình thiếu công bằng *(CLO4)*.\n\n## 1. Dữ liệu cá nhân: cơ bản và nhạy cảm\n\n**Luật Bảo vệ dữ liệu cá nhân số 91/2025/QH15** có hiệu lực từ 1/1/2026, hướng dẫn chi tiết ở Nghị định 356/2025/NĐ-CP. Dữ liệu cá nhân là thông tin xác định hoặc giúp xác định một người cụ thể.\n\n- **Cơ bản:** họ tên, ngày sinh, số điện thoại, địa chỉ, hình ảnh, tài khoản số...\n- **Nhạy cảm:** sức khỏe, sinh trắc học, vị trí, quan điểm chính trị và tôn giáo, thông tin tài khoản ngân hàng, và cả **dữ liệu theo dõi hành vi sử dụng mạng xã hội, dịch vụ trực tuyến**. Điểm cuối này rất gần với công việc của người làm kinh doanh số.\n\n## 2. Sáu quy tắc khi làm phân tích\n\n1. **Có sự đồng ý rõ ràng, cho từng mục đích.** Im lặng không phải là đồng ý (Điều 9). Ô \"tôi đồng ý\" được đánh dấu sẵn là không hợp lệ.\n2. **Chỉ lấy đủ dùng.** Không cần ngày sinh đầy đủ nếu chỉ phân tích theo nhóm tuổi.\n3. **Không mua bán dữ liệu cá nhân**, trừ khi luật cho phép (Điều 7).\n4. **Khử nhận dạng trước khi phân tích:** thay tên bằng mã, bỏ số điện thoại. Dữ liệu đã khử nhận dạng thì không được tìm cách nhận dạng lại (Điều 14).\n5. **Trả lời yêu cầu của khách đúng hạn.** Khách có quyền biết, xem, sửa, rút lại đồng ý, yêu cầu xóa. Theo Nghị định 356, bên giữ dữ liệu phải phản hồi việc tiếp nhận yêu cầu trong 2 ngày làm việc, và thực hiện yêu cầu xóa trong 20 ngày (có trường hợp dài hơn).\n6. **Báo cho khách khi quyết định do máy đưa ra.** Nghị định 356 yêu cầu thông báo về việc xử lý tự động và cho khách lựa chọn không tham gia.\n\n> [!WARNING] Mức phạt đáng nhớ\n> Theo bản tin của EY về Nghị định 330/2026/NĐ-CP (ban hành ngày 19/8/2026): mua bán trái phép dữ liệu cá nhân bị phạt từ 2 đến 10 lần khoản thu có được từ vi phạm; coi sự im lặng của khách là đồng ý bị phạt 50 đến 70 triệu đồng. Trước khi áp dụng vào việc thật, hãy đọc văn bản gốc hoặc hỏi luật sư.\n\n> Nguồn: [Luật 91/2025/QH15](https://thuvienphapluat.vn/van-ban/Bo-may-hanh-chinh/Luat-Bao-ve-du-lieu-ca-nhan-2025-so-91-2025-QH15-625628.aspx); [Nghị định 356/2025/NĐ-CP](https://thuvienphapluat.vn/van-ban/Quyen-dan-su/Nghi-dinh-356-2025-ND-CP-huong-dan-Luat-Bao-ve-du-lieu-ca-nhan-687428.aspx); [EY, 2026](https://www.ey.com/content/dam/ey-unified-site/ey-com/vi-vn/technical/tax/documents/ey-vn-decree-330-providing-sanctions-for-personal-data-protection.pdf)\n\n## 3. Dữ liệu là tài sản\n\n**Luật Dữ liệu số 60/2024/QH15** có hiệu lực từ 1/7/2025. Điều 3 xác định quyền của chủ sở hữu dữ liệu đối với dữ liệu là **quyền tài sản**. Luật cũng nói đến **sàn dữ liệu**, nơi giao dịch dữ liệu và sản phẩm từ dữ liệu, nhưng không cho giao dịch dữ liệu mà người liên quan chưa đồng ý, trừ khi luật có quy định khác (Điều 42). Với doanh nghiệp, dữ liệu sạch và hợp pháp có giá trị; dữ liệu lấy sai cách là rủi ro.\n\n> Nguồn: [Luật 60/2024/QH15, Công báo](https://datafiles.chinhphu.vn/cpp/files/vbpq/2025/01/luat60.pdf)\n\n## 4. Hợp pháp chưa chắc đã công bằng\n\n> [!EXAMPLE] Ví dụ 5: Mô hình duyệt trả góp\n> Một cửa hàng dùng dữ liệu cũ để dạy máy duyệt mua trả góp. Trước đây nhân viên hay từ chối khách ở một huyện xa, nên máy học theo và tiếp tục từ chối, dù cột \"huyện\" đã bị bỏ, vì mã bưu chính vẫn nói lên điều đó.\n> **Cách kiểm tra:** tính tỉ lệ duyệt và recall **riêng cho từng nhóm**. Chênh lệch lớn mà không giải thích được bằng khả năng trả nợ thì phải dừng và sửa.\n\n> [!TIP] Phép thử trang nhất\n> Trước khi dùng dữ liệu, hãy tưởng tượng việc mình làm được đăng lên trang nhất một tờ báo, và khách hàng của bạn đang đọc. Nếu bạn thấy ngại thì đừng làm, dù chưa có điều luật nào cấm. Luật và công cụ thay đổi liên tục, nên mỗi năm hãy dành thời gian đọc lại quy định và học thêm một kỹ năng mới.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Trong 100 đơn, 40 đơn có A, 25 đơn có B, 20 đơn có cả hai. Tính support, confidence và lift của luật A dẫn đến B.\n2. Quay lại câu hỏi đầu bài: viết câu trả lời cho sếp trong ba câu.\n3. Bạn muốn đăng bảng đơn hàng của cửa hàng lên mạng cho cả lớp thực hành. Phải bỏ hoặc đổi những cột nào?\n\n\n> **Đáp án:** **(1)** Support 20%, confidence 50%, lift 2. **(2)** Ví dụ: \"Em không dùng tệp này được, vì mua bán dữ liệu cá nhân bị cấm và người nhận chưa đồng ý. Mức phạt có thể gấp nhiều lần số tiền liên quan. Em đề nghị nhắn cho những khách đã đồng ý nhận tin của mình, và làm một trang đăng ký có quà để có thêm khách mới.\" **(3)** Bỏ tên, số điện thoại, địa chỉ; đổi mã khách thành mã mới; cân nhắc gộp ngày thành tuần, và làm tròn số tiền nếu đơn quá đặc biệt.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i06_fc",
      "moduleId": "bda_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Khai thác dữ liệu có trách nhiệm (8 thẻ)",
      "summary": "Luật kết hợp, khai thác văn bản và luật dữ liệu.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "bda_fc06_1",
            "front": "Bốn giai đoạn khai thác dữ liệu",
            "back": "Xác định vấn đề và thu thập; chuẩn bị; khai thác; đánh giá và áp dụng"
          },
          {
            "id": "bda_fc06_2",
            "front": "Support",
            "back": "Tỉ lệ đơn hàng có cả A và B"
          },
          {
            "id": "bda_fc06_3",
            "front": "Confidence",
            "back": "Trong các đơn có A, tỉ lệ có B"
          },
          {
            "id": "bda_fc06_4",
            "front": "Lift bằng 1 nghĩa là gì?",
            "back": "A và B không liên quan với nhau"
          },
          {
            "id": "bda_fc06_5",
            "front": "Khử nhận dạng là gì?",
            "back": "Đổi hoặc xóa thông tin để không còn nhận ra một người cụ thể"
          },
          {
            "id": "bda_fc06_6",
            "front": "Khách im lặng khi được hỏi xin phép dùng dữ liệu. Có phải là đồng ý?",
            "back": "Không (Điều 9, Luật 91/2025/QH15)"
          },
          {
            "id": "bda_fc06_7",
            "front": "Vì sao phải tự gắn nhãn một mẫu khi dùng AI?",
            "back": "Để đo precision và recall của AI"
          },
          {
            "id": "bda_fc06_8",
            "front": "Kiểm tra công bằng của mô hình bằng cách nào?",
            "back": "Tính các chỉ số riêng cho từng nhóm người"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i06_quiz",
      "moduleId": "bda_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Khai thác dữ liệu và đạo đức (8 câu • 18 phút)",
      "summary": "Kiểm tra bốn giai đoạn, luật kết hợp, khai thác văn bản và quy định về dữ liệu cá nhân.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 18,
        "questions": [
          {
            "id": "bda_q06_1",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm phương pháp nào tìm những món hay được mua cùng nhau?",
            "options": [
              {
                "id": "a",
                "text": "Hồi quy tuyến tính"
              },
              {
                "id": "b",
                "text": "Luật kết hợp"
              },
              {
                "id": "c",
                "text": "Trung bình trượt"
              },
              {
                "id": "d",
                "text": "Chuẩn hóa dữ liệu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Luật kết hợp dùng support, confidence và lift để tìm các món đi cùng nhau.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bda_q06_2",
            "type": "SINGLE_CHOICE",
            "content": "Theo Luật Bảo vệ dữ liệu cá nhân 2025, khách im lặng khi được hỏi có đồng ý hay không thì hiểu thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Không được coi là đồng ý"
              },
              {
                "id": "b",
                "text": "Được coi là đồng ý sau 7 ngày"
              },
              {
                "id": "c",
                "text": "Được coi là đồng ý nếu là khách cũ"
              },
              {
                "id": "d",
                "text": "Được coi là đồng ý với mọi mục đích"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Điều 9 nêu rõ sự im lặng hoặc không phản hồi không được coi là sự đồng ý.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bda_q06_3",
            "type": "SINGLE_CHOICE",
            "content": "Lift của cặp A và B là 0,6. Điều đó gợi ý gì?",
            "options": [
              {
                "id": "a",
                "text": "60% số đơn có cả A và B"
              },
              {
                "id": "b",
                "text": "A và B luôn được mua cùng nhau"
              },
              {
                "id": "c",
                "text": "Khách mua A ít mua B hơn bình thường, có thể hai món thay thế nhau"
              },
              {
                "id": "d",
                "text": "A là nguyên nhân khiến khách mua B"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Lift dưới 1 nghĩa là có A thì khả năng có B thấp hơn mức chung.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bda_q06_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nên xin AI viết câu SQL thay vì hỏi thẳng AI \"tổng doanh thu là bao nhiêu\"?",
            "options": [
              {
                "id": "a",
                "text": "Vì AI không biết viết số"
              },
              {
                "id": "b",
                "text": "Vì SQL luôn cho doanh thu cao hơn"
              },
              {
                "id": "c",
                "text": "Vì như vậy không cần dữ liệu"
              },
              {
                "id": "d",
                "text": "Vì AI có thể bịa con số, còn câu SQL thì chạy và kiểm tra lại được"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Câu lệnh chạy trên dữ liệu thật cho kết quả lặp lại được, và người khác kiểm tra được từng bước.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bda_q06_5",
            "type": "SINGLE_CHOICE",
            "content": "Trong 200 đơn, 50 đơn có trà, 40 đơn có mật ong, 25 đơn có cả hai. Lift của luật \"trà dẫn đến mật ong\" là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "0,5"
              },
              {
                "id": "b",
                "text": "2,5"
              },
              {
                "id": "c",
                "text": "1,25"
              },
              {
                "id": "d",
                "text": "2,0"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Confidence = 25/50 = 50%. Mật ong có trong 40/200 = 20% số đơn. Lift = 50 / 20 = 2,5.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bda_q06_6",
            "type": "SINGLE_CHOICE",
            "content": "Sếp muốn dùng tệp số điện thoại mua từ người lạ để quảng cáo. Bạn nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Làm theo nhưng chỉ nhắn một nửa danh sách"
              },
              {
                "id": "b",
                "text": "Đổi tên tệp rồi dùng"
              },
              {
                "id": "c",
                "text": "Từ chối, giải thích rủi ro pháp lý và đề xuất cách tìm khách có đồng ý"
              },
              {
                "id": "d",
                "text": "Bán lại tệp đó để thu hồi tiền"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mua bán dữ liệu cá nhân bị cấm nếu luật không cho phép, và người nhận chưa đồng ý. Đề xuất cách làm thay thế giúp sếp đạt mục tiêu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bda_q06_7",
            "type": "SINGLE_CHOICE",
            "content": "Bạn thử 20 cách cắt dữ liệu và thấy đúng một kết quả \"nổi bật\". Bước tiếp theo hợp lý nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Kiểm tra lại trên dữ liệu mới và nói rõ đã thử 20 cách"
              },
              {
                "id": "b",
                "text": "Viết ngay vào báo cáo như một phát hiện chắc chắn"
              },
              {
                "id": "c",
                "text": "Cắt thêm 20 cách nữa cho chắc"
              },
              {
                "id": "d",
                "text": "Xóa những cách cắt không có kết quả và không nhắc đến"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thử nhiều lần thì dễ gặp trùng hợp. Dữ liệu mới giúp phân biệt quy luật thật với may rủi, và nói rõ số lần thử là trung thực.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "bda_q06_8",
            "type": "SINGLE_CHOICE",
            "content": "Mô hình duyệt trả góp duyệt 70% khách ở thành phố nhưng chỉ 30% khách ở nông thôn, dù khả năng trả nợ tương đương. Bạn nên làm gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Giữ nguyên vì máy tính không thiên vị"
              },
              {
                "id": "b",
                "text": "Giấu số liệu này khỏi báo cáo"
              },
              {
                "id": "c",
                "text": "Từ chối thêm khách thành phố cho cân bằng"
              },
              {
                "id": "d",
                "text": "Dừng dùng mô hình để tự động từ chối và tìm nguyên nhân chênh lệch"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mô hình học theo dữ liệu cũ nên có thể lặp lại thiên lệch cũ. Cần ngăn thiệt hại trước, rồi sửa dữ liệu và cách đánh giá theo nhóm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 18,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i06_essay",
      "moduleId": "bda_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 3, tiểu luận nhóm: Dữ liệu giúp một doanh nghiệp quyết định thế nào?",
      "summary": "Tuần 5 đến 7: tiểu luận 12 đến 15 trang, từ câu hỏi đến đề xuất có căn cứ (50% theo đề cương).",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để kiểm tra chính tả, góp ý cấu trúc và tìm lỗi câu lệnh. Không dùng AI để viết phần phân tích, tạo số liệu hay tạo nguồn trích dẫn. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nCùng nhóm, tuần 5 đến tuần 7. Tiểu luận **Dữ liệu giúp một doanh nghiệp quyết định thế nào?**, dài 12 đến 15 trang, phát triển từ Bài tập 1 và 2 *(CLO1, CLO2, CLO3, CLO4)*. Tiểu luận có năm phần:\n\n1. **Vấn đề và câu hỏi** (khoảng 2 trang): doanh nghiệp nào, quyết định nào, ba câu hỏi đo được.\n2. **Dữ liệu và làm sạch** (khoảng 3 trang): nguồn, quyền sử dụng, nhật ký làm sạch, một đoạn về dữ liệu cá nhân.\n3. **Phân tích** (khoảng 5 trang): mô tả bằng SQL và biểu đồ, một mô hình có mốc nền và đánh giá trên tập kiểm tra.\n4. **Lập luận và đề xuất** (khoảng 3 trang): điều gì ủng hộ, điều gì chống lại đề xuất, tính bằng tiền nếu có thể, và kế hoạch thử nghiệm A/B.\n5. **Kết luận và nhìn lại** (khoảng 1 trang): trả lời ba câu hỏi, giới hạn, điều nhóm sẽ học tiếp.\n\n**Nguồn:** ít nhất 5 nguồn, trong đó có một giáo trình của môn học và một văn bản luật về dữ liệu. Trích dẫn thống nhất theo một kiểu. Chỉ ghi những nguồn nhóm đã mở và đọc.\n\n**Sản phẩm:** tiểu luận dạng PDF, tệp câu lệnh, dữ liệu đã khử nhận dạng (hoặc liên kết tới bộ dữ liệu mở) và bảng phân công.\n\n**Trước khi nộp, hãy tự kiểm tra ba điều:** mọi con số trong bài đều truy ngược được về một câu lệnh; mọi biểu đồ đều có đơn vị và nguồn; đề xuất trả lời đúng quyết định nêu ở phần 1.\n\n**Về cách đánh giá:** các tiêu chí lấy theo phiếu chấm tiểu luận nhóm của đề cương. Số trang của từng phần, số nguồn tối thiểu và yêu cầu về mô hình là gợi ý của khóa mở. Nếu giảng viên của bạn có yêu cầu khác, hãy theo giảng viên.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Cấu trúc",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đủ năm phần, các phần nối với nhau, độ dài hợp lý."
          },
          {
            "criterion": "Nội dung các phần (CLO1, CLO2)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Dữ liệu có nguồn và quyền dùng, làm sạch có nhật ký, phân tích mô tả và mô hình đúng, có đánh giá trên tập kiểm tra."
          },
          {
            "criterion": "Lập luận (CLO3)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Mỗi khẳng định có số liệu; có xem xét điều chống lại đề xuất; không lẫn tương quan với nguyên nhân."
          },
          {
            "criterion": "Kết luận và trách nhiệm (CLO3, CLO4)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Trả lời ba câu hỏi, đề xuất làm được, có kế hoạch thử nghiệm, tuân thủ quy định về dữ liệu cá nhân."
          },
          {
            "criterion": "Hình thức và trích dẫn",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Trình bày sạch, biểu đồ có đơn vị, ít nhất 5 nguồn có thật và thống nhất một kiểu trích dẫn."
          }
        ]
      },
      "estimatedMinutes": 900,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_bigdata_079781",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-27T12:00:00Z",
      "updatedAt": "2026-12-27T12:00:00Z",
      "id": "bda_i06_final_quiz",
      "moduleId": "bda_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Phân tích dữ liệu lớn trong kinh doanh (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi hoàn thành tiểu luận nhóm.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "bda_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Phân tích nào trả lời câu hỏi \"Chuyện gì đã xảy ra?\"",
            "options": [
              {
                "id": "a",
                "text": "Chẩn đoán"
              },
              {
                "id": "b",
                "text": "Mô tả"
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
            "explanation": "Phân tích mô tả tóm tắt dữ liệu đã có. Ba loại còn lại hỏi vì sao, điều gì sắp tới và nên làm gì.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bda_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Nơi giữ dữ liệu thô đủ mọi dạng, kể cả ảnh và văn bản, gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Hồ dữ liệu"
              },
              {
                "id": "b",
                "text": "Kho dữ liệu"
              },
              {
                "id": "c",
                "text": "Bảng điều khiển"
              },
              {
                "id": "d",
                "text": "Tập kiểm tra"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kho dữ liệu chứa dữ liệu đã làm sạch theo bảng; hồ dữ liệu giữ dữ liệu thô.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bda_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Hàm nào bỏ khoảng trắng thừa ở hai đầu một chuỗi trong SQL?",
            "options": [
              {
                "id": "a",
                "text": "UPPER"
              },
              {
                "id": "b",
                "text": "COUNT"
              },
              {
                "id": "c",
                "text": "TRIM"
              },
              {
                "id": "d",
                "text": "SUBSTR"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "TRIM bỏ khoảng trắng hai đầu. UPPER đổi thành chữ hoa, SUBSTR cắt một đoạn chuỗi.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bda_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Dữ liệu nào thuộc nhóm nhạy cảm theo Nghị định 356/2025/NĐ-CP?",
            "options": [
              {
                "id": "a",
                "text": "Họ tên khai sinh"
              },
              {
                "id": "b",
                "text": "Quốc tịch"
              },
              {
                "id": "c",
                "text": "Ngày sinh"
              },
              {
                "id": "d",
                "text": "Vị trí của một người xác định qua dịch vụ định vị"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Họ tên, quốc tịch và ngày sinh là dữ liệu cơ bản. Vị trí, sức khỏe, sinh trắc học là dữ liệu nhạy cảm.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bda_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao trung bình thu nhập thường cao hơn trung vị thu nhập?",
            "options": [
              {
                "id": "a",
                "text": "Trung vị luôn bị tính sai"
              },
              {
                "id": "b",
                "text": "Vài người có thu nhập rất cao kéo trung bình lên"
              },
              {
                "id": "c",
                "text": "Trung bình chỉ tính người giàu"
              },
              {
                "id": "d",
                "text": "Trung vị không dùng cho số tiền"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Trung bình nhạy với giá trị ngoại lai, còn trung vị chỉ phụ thuộc vào vị trí ở giữa.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bda_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu lệnh nào tính doanh thu của từng kênh từ bảng sales?",
            "options": [
              {
                "id": "a",
                "text": "SELECT channel, amount FROM sales ORDER BY channel"
              },
              {
                "id": "b",
                "text": "SELECT SUM(amount) FROM sales"
              },
              {
                "id": "c",
                "text": "SELECT channel, SUM(amount) FROM sales GROUP BY channel"
              },
              {
                "id": "d",
                "text": "SELECT channel FROM sales WHERE amount > 0"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Cần tổng theo từng nhóm nên phải có SUM và GROUP BY channel.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bda_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Trước khi chạy k-means với \"số đơn\" và \"số tiền\", bước nào cần thiết nhất?",
            "options": [
              {
                "id": "a",
                "text": "Chuẩn hóa hai biến"
              },
              {
                "id": "b",
                "text": "Sắp xếp khách theo tên"
              },
              {
                "id": "c",
                "text": "Đổi số tiền thành chữ"
              },
              {
                "id": "d",
                "text": "Xóa khách mua nhiều nhất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nếu không chuẩn hóa, biến có đơn vị lớn sẽ lấn át khoảng cách.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bda_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Mô hình có sai số rất nhỏ trên tập huấn luyện nhưng rất lớn trên tập kiểm tra. Hiện tượng này gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Học thiếu (underfitting)"
              },
              {
                "id": "b",
                "text": "Khử nhận dạng"
              },
              {
                "id": "c",
                "text": "Mùa vụ"
              },
              {
                "id": "d",
                "text": "Học vẹt (overfitting)"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mô hình đã nhớ cả nhiễu của dữ liệu cũ nên không áp dụng được cho dữ liệu mới.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bda_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Phòng bán hàng và kế toán báo hai con số doanh thu khác nhau cho cùng một tháng. Nên làm gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Lấy trung bình hai con số"
              },
              {
                "id": "b",
                "text": "Hỏi mỗi bên định nghĩa doanh thu thế nào"
              },
              {
                "id": "c",
                "text": "Chọn con số cao hơn"
              },
              {
                "id": "d",
                "text": "Xóa dữ liệu tháng đó"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Một bên có thể tính lúc đặt hàng, bên kia tính lúc thu tiền. Thống nhất định nghĩa rồi mới so sánh.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bda_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nên thay tên khách bằng mã trước khi gửi dữ liệu cho nhóm phân tích?",
            "options": [
              {
                "id": "a",
                "text": "Để tệp có nhiều dòng hơn"
              },
              {
                "id": "b",
                "text": "Để mô hình luôn đúng"
              },
              {
                "id": "c",
                "text": "Để không cần xin phép khách nữa trong mọi trường hợp"
              },
              {
                "id": "d",
                "text": "Để giảm nguy cơ lộ danh tính mà vẫn phân tích được"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Phân tích thường không cần tên. Bớt thông tin nhận dạng là bớt thiệt hại nếu tệp bị lộ, nhưng vẫn phải tuân thủ luật.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bda_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Bảng có 500 dòng, 480 mã khách khác nhau, cột city trống ở 20 dòng. Câu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "COUNT(city) bằng 500 và không có mã nào bị lặp"
              },
              {
                "id": "b",
                "text": "COUNT(city) bằng 20 và có mã khách bị lặp"
              },
              {
                "id": "c",
                "text": "COUNT(city) bằng 480 và có mã khách bị lặp"
              },
              {
                "id": "d",
                "text": "Bảng không có lỗi nào"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "COUNT bỏ qua ô trống: 500 - 20 = 480. Có 500 dòng nhưng chỉ 480 mã nên một số mã xuất hiện hơn một lần.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bda_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Số đơn tăng 25% nhưng giá trị trung bình một đơn giảm 20%. Doanh thu thay đổi thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Không đổi"
              },
              {
                "id": "b",
                "text": "Tăng 5%"
              },
              {
                "id": "c",
                "text": "Giảm 5%"
              },
              {
                "id": "d",
                "text": "Tăng 45%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "1,25 × 0,80 = 1,00. Hai thay đổi nhân với nhau chứ không cộng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bda_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Mô hình báo động 60 giao dịch, đúng 45. Tổng cộng có 90 giao dịch gian lận. Recall là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "75%"
              },
              {
                "id": "b",
                "text": "50%"
              },
              {
                "id": "c",
                "text": "67%"
              },
              {
                "id": "d",
                "text": "30%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Recall = 45/90 = 50%. Con số 45/60 = 75% là precision.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bda_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Hồi quy cho $\\hat{y} = 15 + 4x$, với x từ 1 đến 8. Dự đoán khi x = 5, và có nên dùng cho x = 50 không?",
            "options": [
              {
                "id": "a",
                "text": "35; nên, vì công thức đúng với mọi x"
              },
              {
                "id": "b",
                "text": "95; không nên, vì 50 nằm ngoài vùng dữ liệu"
              },
              {
                "id": "c",
                "text": "35; không nên, vì 50 nằm ngoài vùng dữ liệu"
              },
              {
                "id": "d",
                "text": "19; nên, vì x càng lớn càng chính xác"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "15 + 4 × 5 = 35. Quan hệ có thể thay đổi khi x vượt xa những gì đã quan sát.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bda_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Một quán muốn biết \"khuyến mãi có hiệu quả không\". Câu hỏi nào đo được?",
            "options": [
              {
                "id": "a",
                "text": "Khách có thích khuyến mãi không?"
              },
              {
                "id": "b",
                "text": "Khuyến mãi của mình có hay không?"
              },
              {
                "id": "c",
                "text": "Làm sao để bán được nhiều hơn?"
              },
              {
                "id": "d",
                "text": "Trong tháng 11, giá trị đơn trung bình của khách nhận mã có cao hơn khách không nhận không?"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Câu này có đủ chỉ số, đối tượng, thời gian và mốc so sánh.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bda_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Tặng quà tốn 20 nghìn đồng, làm 10% số khách định rời đi ở lại, mỗi người mang về 500 nghìn đồng lãi. Khách có xác suất rời đi 30% thì có nên tặng không?",
            "options": [
              {
                "id": "a",
                "text": "Không, vì lợi ích kỳ vọng là 15, thấp hơn chi phí 20"
              },
              {
                "id": "b",
                "text": "Có, vì 500 lớn hơn 20"
              },
              {
                "id": "c",
                "text": "Có, vì 30% là khá cao"
              },
              {
                "id": "d",
                "text": "Không, vì xác suất phải trên 50%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "0,3 × 0,1 × 500 = 15 < 20. Ngưỡng hòa vốn là 40%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bda_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Lift của \"bánh dẫn đến sữa\" là 2,3 với support 12%. Việc nào nên thử trước?",
            "options": [
              {
                "id": "a",
                "text": "Ngừng bán sữa"
              },
              {
                "id": "b",
                "text": "Gợi ý sữa khi khách chọn bánh, rồi đo giá trị đơn bằng thử nghiệm A/B"
              },
              {
                "id": "c",
                "text": "Giảm giá cả hai món 50% ngay lập tức"
              },
              {
                "id": "d",
                "text": "Kết luận bánh là nguyên nhân khiến khách mua sữa"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Lift trên 1 cho thấy hai món hay đi cùng, nhưng hiệu quả của gợi ý phải được đo bằng thử nghiệm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bda_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Biểu đồ cột trong một báo cáo có trục tung bắt đầu từ 900: năm trước 950, năm nay 1.000. Mức tăng thật là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "100%, vì cột năm nay cao gấp đôi"
              },
              {
                "id": "b",
                "text": "Khoảng 50%, vì chênh nhau 50"
              },
              {
                "id": "c",
                "text": "Khoảng 5%, dù cột năm nay trông cao gấp đôi"
              },
              {
                "id": "d",
                "text": "Không tính được vì thiếu số liệu"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "1.000 / 950 ≈ 1,053. Phần nhìn thấy của cột là 50 và 100 nên trông như gấp đôi.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bda_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "Bạn phát hiện mình đã xóa nhầm 200 dòng khi làm sạch, và báo cáo đã gửi cho sếp. Bạn nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Báo ngay, chạy lại từ bản gốc và gửi bản sửa kèm giải thích"
              },
              {
                "id": "b",
                "text": "Im lặng vì có thể không ai nhận ra"
              },
              {
                "id": "c",
                "text": "Sửa âm thầm ở báo cáo tháng sau"
              },
              {
                "id": "d",
                "text": "Nói rằng phần mềm bị lỗi"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quyết định có thể đã dựa trên số sai. Trung thực và sửa sớm làm giảm thiệt hại, và bản gốc giúp làm lại được.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "bda_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Bạn dùng một công cụ AI công cộng để phân tích đánh giá của khách. Cách nào có trách nhiệm nhất?",
            "options": [
              {
                "id": "a",
                "text": "Dán nguyên tệp có tên và số điện thoại cho nhanh"
              },
              {
                "id": "b",
                "text": "Tin mọi nhãn của AI vì nó đọc được nhiều"
              },
              {
                "id": "c",
                "text": "Không nói với ai rằng đã dùng AI"
              },
              {
                "id": "d",
                "text": "Bỏ tên và số điện thoại, tự kiểm tra một mẫu nhãn, ghi rõ phần AI đã làm"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Cần bảo vệ người viết đánh giá, đo được độ đúng của AI và minh bạch về cách làm.",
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
      "id": "bda_ann_welcome",
      "classId": "public_lms_bigdata_079781",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Phân tích dữ liệu lớn trong kinh doanh (079781)!",
      "content": "Khóa học có 6 chương trong 7 tuần, bám theo đề cương 079781. Hãy đọc bài hướng dẫn học, nạp bộ dữ liệu thực hành vào SQLite Online, rồi vào Chương 1. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-27T12:00:00Z"
    }
  ]
}
BDA_SEED_JSON;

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
