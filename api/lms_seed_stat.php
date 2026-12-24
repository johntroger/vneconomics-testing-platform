<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Thống kê Kinh doanh (075456)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/businessStatsLmsSeed.ts (7 modules, 33 published items).
 */

function ensureBusinessStatsFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'pub_stat_075456';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['stat_i06_essay']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'STAT_SEED_JSON'
{
  "lmsClass": {
    "id": "pub_stat_075456",
    "ownerId": "MASTER_ADMIN",
    "courseId": "075456",
    "title": "Thống kê Kinh doanh (075456) — Khóa học Mở Miễn phí",
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 075456 • 2 Tín chỉ • 6 Chương). Tích hợp bài giảng & công thức KaTeX kèm hàm Excel/SPSS, 6 video YouTube Crash Course Statistics, giáo trình Mở OpenStax Business Statistics 2e & OpenIntro, 36 Flashcards, 7 phòng thi Quiz tính giờ, 2 bài tập theo rubric RUB002 và 1 đề tự luận ôn cuối kỳ.",
    "semester": "2 Tín chỉ • 100 giờ • Miễn phí",
    "joinCode": "STAT01",
    "coverTheme": "royal-violet",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "officeHours": "30 giờ lý thuyết + 70 giờ tự học (Tổng 100 giờ • 2 Tín chỉ)",
      "contactEmail": "info.vneconomics@gmail.com",
      "learningOutcomes": [
        "CLO1 (K1): Xác định các loại thang đo, các phương pháp thu thập và trình bày dữ liệu. Hệ thống hóa trình tự thực hiện đo lường các đại lượng cần thiết cho thống kê mô tả và thống kê suy diễn.",
        "CLO2 (K3): Phân loại các loại số liệu và lựa chọn phương pháp tính phù hợp với số liệu trong phân tích kết quả sản xuất kinh doanh cũng như tính toán được chỉ số tăng trưởng và các chỉ tiêu trong dãy số thời gian.",
        "CLO3 (S2): Thiết lập được bảng dữ liệu phù hợp với tập dữ liệu theo mục đích nghiên cứu.",
        "CLO4 (S3): Giải thích được những đặc trưng cơ bản của dữ liệu cũng như các chỉ số tăng trưởng để đưa ra kết luận hỗ trợ cho quá trình ra quyết định.",
        "CLO5 (A2): Rèn luyện thái độ trung thực, tính kỷ luật, đảm bảo tính khách quan kết quả nghiên cứu khoa học và tôn trọng quyền tác giả trong nghiên cứu."
      ],
      "gradingWeights": {
        "quizPercent": 60,
        "assignmentPercent": 20,
        "completionPercent": 20
      },
      "certificateEnabled": true,
      "certificateMinCompletion": 80,
      "certificateMinScore10": 4,
      "weeklySchedule": [
        {
          "week": "Tuần 1 (15g)",
          "topic": "Chương 1: Giới thiệu Ứng dụng Thống kê Kinh doanh",
          "activity": "Video + 4 Thang đo & Mã hóa + Flashcards + Quiz C1"
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Thu thập Dữ liệu",
          "activity": "Video + Phương pháp chọn mẫu + Flashcards + Quiz C2"
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Tóm tắt và Trình bày Dữ liệu",
          "activity": "Video + Phân tổ & Biểu đồ + Bài tập 1 (20%) + Quiz C3"
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Đo lường các Đại lượng Thống kê",
          "activity": "Video + Mean/Median/SD/CV + Flashcards + Quiz C4"
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Ước lượng các Tham số Tổng thể",
          "activity": "Video + Khoảng tin cậy Z/t + Bài tập 2 (20%) + Quiz C5"
        },
        {
          "week": "Tuần 6 (25g)",
          "topic": "Chương 6: Kiểm định Giả thuyết Thống kê",
          "activity": "Video + H0/H1 & p-value + 6 Flashcards + Quiz C6 + Đề Cuối kỳ (16 câu • 60%)"
        }
      ],
      "capstoneScenario": {
        "title": "Dự án Phân tích Dữ liệu Khảo sát Khách hàng & Doanh thu bằng Excel / SPSS",
        "description": "Xuyên suốt 6 chương, bạn thiết kế phiếu khảo sát, mã hóa thang đo, tóm tắt dữ liệu bằng biểu đồ, đo lường độ tập trung–phân tán, ước lượng khoảng tin cậy và kiểm định giả thuyết cho 1 bài toán kinh doanh thực tế (VD: mức chi tiêu trung bình của khách hàng TMĐT).",
        "deliverables": [
          "Bảng mã hóa biến, bảng phân tổ & bộ biểu đồ trực quan (C1–C3)",
          "Báo cáo Thống kê mô tả, Ước lượng khoảng tin cậy & Kiểm định giả thuyết (C4–C6)",
          "Đề tổng hợp Cuối kỳ 16 câu bao phủ 6 chương (≥ 60%)"
        ]
      },
      "resourcePortals": [
        {
          "name": "OpenStax Business Statistics 2e",
          "url": "https://openstax.org/books/introductory-business-statistics-2e/pages/1-introduction",
          "category": "Giáo trình OER"
        },
        {
          "name": "OpenIntro Statistics",
          "url": "https://www.openintro.org/book/os/",
          "category": "Giáo trình OER"
        },
        {
          "name": "Khan Academy Statistics",
          "url": "https://www.khanacademy.org/math/statistics-probability",
          "category": "Luyện tập"
        },
        {
          "name": "Tổng cục Thống kê (GSO)",
          "url": "https://www.gso.gov.vn/",
          "category": "Số liệu VN"
        },
        {
          "name": "Kaggle Datasets",
          "url": "https://www.kaggle.com/datasets",
          "category": "Dữ liệu mẫu"
        },
        {
          "name": "jamovi (Thống kê mở)",
          "url": "https://www.jamovi.org/",
          "category": "Phần mềm mở"
        }
      ]
    },
    "createdAt": "2026-12-24T01:58:52.958Z",
    "updatedAt": "2026-12-24T01:58:52.958Z"
  },
  "modules": [
    {
      "id": "stat_m00",
      "classId": "pub_stat_075456",
      "title": "Tổng quan & Định hướng học tập (075456)",
      "description": "Lộ trình 6 tuần (100 giờ), giáo trình Mở OpenStax Business Statistics 2e / OpenIntro và quy chế điểm 20–20–60.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z"
    },
    {
      "id": "stat_m01",
      "classId": "pub_stat_075456",
      "title": "Chương 1: Giới thiệu Ứng dụng Thống kê Kinh doanh",
      "description": "Tuần 1 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO3, CLO5",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z"
    },
    {
      "id": "stat_m02",
      "classId": "pub_stat_075456",
      "title": "Chương 2: Thu thập Dữ liệu",
      "description": "Tuần 2 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO3, CLO5",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z"
    },
    {
      "id": "stat_m03",
      "classId": "pub_stat_075456",
      "title": "Chương 3: Tóm tắt và Trình bày Dữ liệu",
      "description": "Tuần 3 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO2, CLO3, CLO4, CLO5",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z"
    },
    {
      "id": "stat_m04",
      "classId": "pub_stat_075456",
      "title": "Chương 4: Đo lường các Đại lượng Thống kê cho Dữ liệu",
      "description": "Tuần 4 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO3, CLO4, CLO5",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z"
    },
    {
      "id": "stat_m05",
      "classId": "pub_stat_075456",
      "title": "Chương 5: Ước lượng các Tham số Tổng thể",
      "description": "Tuần 5 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO3, CLO4, CLO5",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z"
    },
    {
      "id": "stat_m06",
      "classId": "pub_stat_075456",
      "title": "Chương 6: Kiểm định Giả thuyết Thống kê",
      "description": "Tuần 6 • 25 giờ (5g lý thuyết, 20g tự học) • CLO1, CLO2, CLO3, CLO4, CLO5",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z"
    }
  ],
  "items": [
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i00_guide",
      "moduleId": "stat_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn lộ trình học 6 tuần & Quy chế đánh giá 20–20–60",
      "summary": "Phương pháp tự học 100 giờ kết hợp lý thuyết, hàm Excel/SPSS và phòng thi Quiz tính giờ.",
      "contentText": "## 1. Tổng quan Học phần Thống kê Kinh doanh (Mã HP: 075456 — 2 Tín chỉ)\n- 6 Chương đi từ khái niệm tổng thể/mẫu & 4 thang đo, thu thập & chọn mẫu, tóm tắt biểu đồ, thống kê mô tả (Mean, Median, SD, CV), ước lượng khoảng tin cậy đến kiểm định giả thuyết thống kê.\n- **Giáo trình tham khảo theo Đề cương**: Đinh Phi Hổ & Võ Thị Lan (2018), Thống kê ứng dụng trong kinh doanh; Anderson, Sweeney & Williams (Hoàng Trọng dịch, 2021), Thống kê trong kinh tế và kinh doanh; Levine & cs. (2021), Statistics for Managers using Microsoft Excel.\n- **Học liệu Mở quốc tế đối chiếu**: OpenStax Introductory Business Statistics 2e (CC-BY 4.0) và OpenIntro Statistics.\n\n## 2. Vòng lặp tự học 4 bước ở mỗi chương\n- **Bước 1**: Xem Video Crash Course Statistics nhúng sẵn đầu mỗi chương và đọc kỹ Bài giảng + Ví dụ giải tay & hàm Excel.\n- **Bước 2**: Lật trọn bộ 6 Flashcards để thuộc công thức & phân biệt nhanh các trường hợp dùng Z hay t.\n- **Bước 3**: Vào Phòng thi tính giờ làm Quiz cuối chương (chấm ngay, câu sai tự lưu vào Sổ câu sai).\n- **Bước 4**: Hoàn thành 2 Bài tập thực hành dữ liệu kinh doanh theo Rubric RUB002.\n\n## 3. Quy chế đánh giá & Chứng nhận\n- **Quá trình (*Hoàn thành học liệu*)**: 20% | Bài tập thực hành: 20% | Quiz & Ôn thi cuối kỳ: 60%.\n- Đạt ≥ 80% tiến độ và điểm tổng kết ≥ 4.0/10 để nhận Chứng nhận hoàn thành (PDF + QR xác thực).",
      "config": {},
      "estimatedMinutes": 6,
      "sortOrder": 0
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://openstax.org/books/introductory-business-statistics-2e/pages/1-introduction",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i00_openstax",
      "moduleId": "stat_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình Mở Quốc tế: OpenStax Introductory Business Statistics 2e (CC-BY 4.0)",
      "summary": "Giáo trình Thống kê Kinh doanh miễn phí hợp pháp chuẩn đại học Hoa Kỳ kèm hướng dẫn Excel.",
      "contentText": "[OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e) (giấy phép mở CC-BY 4.0) bao phủ trọn vẹn 6 chương của học phần 075456: Sampling & Data, Descriptive Statistics, Confidence Intervals và Hypothesis Testing with One Sample.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 1
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.openintro.org/book/os/",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i00_openintro",
      "moduleId": "stat_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình Mở & Kho Dữ liệu Thực hành: OpenIntro Statistics",
      "summary": "Sách mở kèm tập dữ liệu thực tế để thực hành phân tích thống kê bằng Excel, SPSS hoặc jamovi.",
      "contentText": "OpenIntro Statistics cung cấp ví dụ kinh doanh thực tiễn, bài tập tự luyện có đáp án và các bộ dữ liệu CSV miễn phí để thực hành thống kê mô tả và suy diễn.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=sxQaBpKfDRk",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i01_art",
      "moduleId": "stat_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Thống kê dùng để làm gì? Tổng thể, mẫu và quan sát",
      "summary": "Hiểu cách thống kê biến dữ liệu thành quyết định và phân biệt các khái niệm nền tảng.",
      "contentText": "> Câu hỏi của bài: **shop có 50.000 khách, chỉ hỏi được 400 người, vậy có dám kết luận về cả 50.000 người không?**\n\nHọc xong bài này, bạn phân biệt được tổng thể, mẫu, quan sát, tiêu thức, tham số và thống kê mẫu, đồng thời nói được một bài toán thuộc thống kê mô tả hay thống kê suy diễn *(CLO1, CLO5)*.\n\n## 1. Phương pháp nghiên cứu thống kê\n\n**Thống kê** là khoa học về thu thập, tổng hợp, trình bày và phân tích dữ liệu để rút ra kết luận. Một nghiên cứu thống kê trong kinh doanh thường đi qua năm bước:\n\n1. **Xác định câu hỏi.** Ví dụ: \"Khách mới có quay lại mua lần hai trong 30 ngày không?\"\n2. **Thu thập dữ liệu** từ hệ thống bán hàng, khảo sát hoặc nguồn có sẵn (Chương 2).\n3. **Tóm tắt và trình bày** bằng bảng, biểu đồ và các con số đại diện (Chương 3 và 4).\n4. **Suy rộng** từ mẫu ra tổng thể bằng ước lượng và kiểm định (Chương 5 và 6).\n5. **Kết luận và đề xuất** cho người ra quyết định.\n\nBước 1 quyết định bốn bước còn lại. Nếu câu hỏi mơ hồ, bạn sẽ thu về rất nhiều dữ liệu mà không trả lời được điều gì.\n\n## 2. Năm khái niệm phải phân biệt được\n\n| Khái niệm | Ý nghĩa | Trong ví dụ shop 50.000 khách |\n| :--- | :--- | :--- |\n| Tổng thể (*Population*) | Toàn bộ đối tượng cần nghiên cứu | 50.000 khách hàng |\n| Mẫu (*Sample*) | Một phần được chọn ra từ tổng thể | 400 khách được khảo sát |\n| Quan sát (*Observation*) | Dữ liệu của một đối tượng, thường là một dòng trong bảng | Câu trả lời của một khách |\n| Tiêu thức hay biến (*Variable*) | Đặc điểm được ghi nhận, thường là một cột | Tuổi, chi tiêu, mức hài lòng |\n| Giá trị | Kết quả cụ thể của một biến ở một quan sát | Tuổi 21, chi tiêu 1,2 triệu đồng |\n\nMột mẹo dễ nhớ: mở bảng Excel ra, **mỗi dòng là một quan sát, mỗi cột là một biến**.\n\n### Tham số và thống kê mẫu\n\nCon số tính từ tổng thể gọi là **tham số** (*parameter*). Con số tính từ mẫu gọi là **thống kê mẫu** (*statistic*). Ta thường không biết tham số, nên dùng thống kê mẫu để ước đoán.\n\n| Đặc trưng | Tham số của tổng thể | Thống kê của mẫu |\n| :--- | :--- | :--- |\n| Quy mô | $N$ | $n$ |\n| Trung bình | $\\mu$ | $\\bar{x}$ |\n| Độ lệch chuẩn | $\\sigma$ | $s$ |\n| Tỷ lệ | $p$ | $\\hat{p}$ |\n\nTham số là một con số cố định. Thống kê mẫu thì thay đổi theo mẫu: hỏi 400 người khác, bạn sẽ được một kết quả hơi khác. Mức thay đổi đó được đo bằng sai số chọn mẫu, bạn sẽ tính ở Chương 5.\n\n> [!EXAMPLE] Ví dụ 1: Gọi đúng tên từng con số\n> Một shop có 50.000 khách trong danh sách. Bộ phận chăm sóc khách hàng chọn ngẫu nhiên 400 người để hỏi, có 300 người nói sẽ mua lại. Chi tiêu trung bình của 400 người này là 1,2 triệu đồng mỗi tháng.\n> **Tổng thể:** 50.000 khách, nên $N = 50\\,000$.\n> **Mẫu:** 400 khách, nên $n = 400$.\n> **Thống kê mẫu:** $\\hat{p} = 300/400 = 0{,}75$ và $\\bar{x} = 1{,}2$ triệu đồng.\n> **Tham số:** tỷ lệ mua lại thật $p$ và chi tiêu trung bình thật $\\mu$ của 50.000 khách. Cả hai đều chưa biết.\n> **Kết luận:** câu \"75% khách của shop sẽ mua lại\" chưa chính xác. Câu đúng là \"75% khách **được khảo sát** nói sẽ mua lại\", và cần Chương 5 để suy ra cho toàn bộ khách.\n\n## 3. Ba nhóm công cụ phân tích\n\n- **Trình bày dữ liệu:** bảng tần số và biểu đồ, giúp nhìn thấy hình dạng của dữ liệu.\n- **Thống kê mô tả** (*descriptive statistics*): các con số tóm tắt như trung bình, trung vị, độ lệch chuẩn. Kết luận chỉ áp dụng cho dữ liệu đang có.\n- **Thống kê suy diễn** (*inferential statistics*): dùng mẫu để ước lượng hoặc kiểm định về tổng thể. Kết luận luôn đi kèm mức độ không chắc chắn.\n\nCách nhận ra nhanh: nếu câu kết luận nói về **những người chưa được hỏi**, đó là thống kê suy diễn.\n\n> [!TIP] Góc nhìn Việt Nam: một mẫu gần 47.000 hộ nói về cả nước\n> Khảo sát mức sống dân cư 2025 của Cục Thống kê thu thập thông tin từ 46.995 hộ gia đình, rồi công bố thu nhập bình quân đầu người của cả nước là 6,0 triệu đồng mỗi tháng.\n> Các hộ được khảo sát là **mẫu**, toàn bộ hộ dân cư cả nước là **tổng thể**, và 6,0 triệu đồng là con số ước lượng từ mẫu.\n> Nguồn: [Cục Thống kê, Kết quả Khảo sát mức sống dân cư 2025](https://www.nso.gov.vn/wp-content/uploads/2026/07/Thong-cao-bao-chi-ksms2025.pdf).\n\n## 4. Trung thực khi dùng số liệu\n\nThống kê có thể bị dùng để thuyết phục sai. Ba nguyên tắc tối thiểu trong khóa học này:\n\n- Ghi rõ số liệu lấy từ đâu, năm nào, mẫu bao nhiêu người.\n- Không loại dữ liệu chỉ vì nó làm kết quả \"xấu\".\n- Trích nguồn đầy đủ khi dùng số liệu hoặc hình ảnh của người khác.\n\n## Tự kiểm tra trước khi sang bài sau\n\nMột trường có 15.000 sinh viên. Bạn hỏi 200 người và tính được thời gian tự học trung bình là 2,5 giờ mỗi ngày. Con số 2,5 là tham số hay thống kê mẫu?\n\n*Đáp án: thống kê mẫu, vì được tính từ 200 người được hỏi chứ không phải từ cả 15.000 sinh viên.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i01_art2",
      "moduleId": "stat_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Bốn thang đo và cách mã hóa dữ liệu",
      "summary": "Nhận ra thang đo của từng biến, chọn phép tính phù hợp và nhập liệu đúng cách vào Excel hoặc SPSS.",
      "contentText": "> Câu hỏi của bài: **vì sao Excel vẫn tính ra \"giới tính trung bình là 1,6\" mà không hề báo lỗi?**\n\nHọc xong bài này, bạn xác định được thang đo của một biến, biết phép tính nào có nghĩa và thiết lập được bảng dữ liệu đúng chuẩn *(CLO1, CLO3)*.\n\n## 1. Vì sao phải quan tâm đến thang đo\n\nPhần mềm chỉ nhìn thấy các con số, không hiểu ý nghĩa của chúng. Nếu bạn mã hóa Nam là 1 và Nữ là 2, Excel sẵn sàng tính trung bình 1,6. Con số đó vô nghĩa, vì 1 và 2 chỉ là nhãn. **Thang đo** cho biết phép tính nào được phép dùng.\n\n## 2. Bốn thang đo, từ đơn giản đến đầy đủ\n\n| Thang đo | Có thứ tự? | Khoảng cách đều? | Có số 0 tuyệt đối? | Ví dụ |\n| :--- | :---: | :---: | :---: | :--- |\n| Định danh (*Nominal*) | Không | Không | Không | Giới tính, tỉnh thành, cách thanh toán |\n| Thứ bậc (*Ordinal*) | Có | Không | Không | Hạng thành viên, mức hài lòng |\n| Khoảng (*Interval*) | Có | Có | Không | Nhiệt độ °C, năm dương lịch |\n| Tỷ lệ (*Ratio*) | Có | Có | Có | Doanh thu, tuổi, số đơn hàng |\n\nHai thang đầu cho **dữ liệu định tính**, hai thang sau cho **dữ liệu định lượng**.\n\n### Ba câu hỏi để nhận ra thang đo\n\n1. Các giá trị có xếp được thứ tự hơn kém không? Nếu không, đó là định danh.\n2. Khoảng cách giữa hai mức liền nhau có bằng nhau không? Nếu không chắc, đó là thứ bậc.\n3. Số 0 có nghĩa là \"không có gì\" không? Nếu có là tỷ lệ, nếu không là khoảng.\n\nPhép thử nhanh cho thang tỷ lệ: câu \"gấp đôi\" có nghĩa hay không. Doanh thu 200 triệu gấp đôi 100 triệu, nên doanh thu là thang tỷ lệ. Nhiệt độ 30°C không \"nóng gấp đôi\" 15°C, nên nhiệt độ là thang khoảng.\n\n## 3. Thang đo quyết định phép tính\n\n| Phép tính | Định danh | Thứ bậc | Khoảng | Tỷ lệ |\n| :--- | :---: | :---: | :---: | :---: |\n| Đếm, tỷ lệ phần trăm, mode | Được | Được | Được | Được |\n| Trung vị | Không | Được | Được | Được |\n| Trung bình, độ lệch chuẩn | Không | Cần thận trọng | Được | Được |\n| So sánh \"gấp mấy lần\", hệ số biến thiên | Không | Không | Không | Được |\n\n> [!NOTE] Trường hợp thang Likert 5 mức\n> Một câu hỏi Likert đơn lẻ (\"Rất không đồng ý\" đến \"Rất đồng ý\") là thang thứ bậc. Trong thực hành, nhiều nghiên cứu vẫn tính trung bình của **nhiều câu hỏi gộp lại** và coi như thang khoảng. Bạn có thể làm vậy, nhưng cần nói rõ trong báo cáo.\n\n## 4. Mã hóa và nhập dữ liệu\n\n**Mã hóa** là gán số cho các câu trả lời để máy xử lý được. Hãy lập một **bảng mã** (*codebook*) trước khi nhập dòng dữ liệu đầu tiên.\n\n> [!EXAMPLE] Ví dụ 1: Bảng mã cho một khảo sát khách hàng\n> Phiếu khảo sát có bốn câu: giới tính, hạng thành viên, mức hài lòng và chi tiêu mỗi tháng.\n> **Biến GioiTinh:** 1 là Nam, 2 là Nữ, 3 là Khác. Thang định danh, chỉ được đếm và tính tỷ lệ.\n> **Biến HangTV:** 1 là Đồng, 2 là Bạc, 3 là Vàng. Thang thứ bậc, dùng được trung vị.\n> **Biến HaiLong:** từ 1 (rất không hài lòng) đến 5 (rất hài lòng). Thang thứ bậc.\n> **Biến ChiTieu:** nhập số thật, đơn vị triệu đồng, ví dụ 1,25. Thang tỷ lệ, dùng được mọi phép tính.\n> **Ô bỏ trống:** quy ước chung là để trống hoặc dùng mã 99, và khai báo mã 99 là \"thiếu dữ liệu\" trong SPSS.\n\n### Bốn quy tắc cho một bảng dữ liệu sạch\n\n- Mỗi dòng là một quan sát, mỗi cột là một biến, dòng đầu tiên là tên biến.\n- Tên biến ngắn, không dấu, không khoảng trắng: `ChiTieu`, `HaiLong`.\n- Mỗi cột chỉ có một đơn vị. Đừng trộn \"1,2 triệu\" với \"1200000\".\n- Không gộp ô, không chèn dòng tổng vào giữa vùng dữ liệu.\n\n> [!EXAMPLE] Ví dụ 2: Một mã thiếu dữ liệu làm sai cả báo cáo\n> Năm khách chấm điểm hài lòng: 4, 5, 4, 3 và một người bỏ trống, được nhập là 99.\n> **Nếu quên khai báo mã 99:** trung bình là $(4 + 5 + 4 + 3 + 99)/5 = 23$. Con số này vô lý, vì thang chỉ có tối đa 5 điểm.\n> **Nếu loại ô thiếu:** trung bình là $(4 + 5 + 4 + 3)/4 = 4{,}0$.\n> **Cách phòng tránh:** sau khi nhập, luôn xem giá trị nhỏ nhất và lớn nhất của từng cột bằng `=MIN()` và `=MAX()`. Giá trị lớn nhất là 99 ở cột thang 5 điểm sẽ lộ ra ngay.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Thấy chữ số là chọn \"định lượng\".** Mã đơn hàng, số điện thoại, mã bưu chính chỉ là nhãn, thuộc thang định danh.\n> **Nhầm thang khoảng với thang tỷ lệ.** Hãy thử câu \"gấp đôi\" và kiểm tra ý nghĩa của số 0.\n> **Tính trung bình cho dữ liệu định danh.** Phần mềm không báo lỗi, nên bạn phải tự kiểm soát.\n\n## Tự kiểm tra cuối chương\n\nHãy xác định thang đo của: (a) số sao đánh giá sản phẩm, (b) thời gian giao hàng tính bằng phút, (c) tên đơn vị vận chuyển, (d) năm thành lập công ty.\n\n*Đáp án: (a) thứ bậc; (b) tỷ lệ; (c) định danh; (d) khoảng, vì năm 0 không có nghĩa là \"không có thời gian\".*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), chương 1 về chọn mẫu và dữ liệu.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i01_fc",
      "moduleId": "stat_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Tổng thể, Mẫu & 4 Thang đo (6 thẻ)",
      "summary": "6 thẻ nhớ nhanh phân biệt Tham số/Thống kê, Mô tả/Suy diễn và 4 thang đo NOIR.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "st1_fc1",
            "front": "Phân biệt Tham số tổng thể (Parameter) và Thống kê mẫu (Statistic)?",
            "back": "Tham số đo trên toàn bộ TỔNG THỂ ($\\mu, \\sigma, p$); Thống kê mẫu đo trên MẪU trích ra ($\\bar{x}, s, \\hat{p}$)."
          },
          {
            "id": "st1_fc2",
            "front": "4 cấp độ thang đo thống kê từ thấp đến cao (quy tắc NOIR)?",
            "back": "Nominal (Định danh) → Ordinal (Thứ bậc) → Interval (Khoảng) → Ratio (Tỷ lệ)."
          },
          {
            "id": "st1_fc3",
            "front": "Điểm khác biệt cốt lõi giữa thang đo Khoảng (Interval) và Tỷ lệ (Ratio)?",
            "back": "Thang đo Tỷ lệ có ĐIỂM 0 TUYỆT ĐỐI (0 nghĩa là hoàn toàn không có, tính được tỷ số gấp đôi), thang Khoảng thì không."
          },
          {
            "id": "st1_fc4",
            "front": "Doanh thu bán hàng (triệu đồng) và Số đơn hàng thuộc thang đo nào?",
            "back": "Thang đo TỶ LỆ (Ratio) — dữ liệu định lượng."
          },
          {
            "id": "st1_fc5",
            "front": "Phân biệt dữ liệu Định tính và dữ liệu Định lượng?",
            "back": "Định tính (Nominal, Ordinal): mô tả thuộc tính/nhóm. Định lượng (Interval, Ratio): đo lường bằng con số có ý nghĩa tính toán."
          },
          {
            "id": "st1_fc6",
            "front": "Sự khác nhau giữa Thống kê Mô tả và Thống kê Suy diễn?",
            "back": "Mô tả: tóm tắt đặc trưng tập dữ liệu đang có. Suy diễn: dùng mẫu để ước lượng và kiểm định cho cả tổng thể."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i01_quiz",
      "moduleId": "stat_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Thang đo & Khái niệm cơ bản (8 câu • 14 phút)",
      "summary": "Phòng thi tính giờ kiểm tra CLO1 & CLO3 về tổng thể/mẫu và 4 loại thang đo.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "st1_q1",
            "type": "SINGLE_CHOICE",
            "content": "Biến \"Mức độ hài lòng của khách hàng\" với các mức: Rất không hài lòng, Không hài lòng, Bình thường, Hài lòng, Rất hài lòng thuộc thang đo nào?",
            "options": [
              {
                "id": "b",
                "text": "Thang đo Thứ bậc (Ordinal)"
              },
              {
                "id": "d",
                "text": "Thang đo Tỷ lệ (Ratio)"
              },
              {
                "id": "a",
                "text": "Thang đo Định danh (Nominal)"
              },
              {
                "id": "c",
                "text": "Thang đo Khoảng (Interval)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Các mức độ hài lòng có thứ tự hơn kém rõ ràng nhưng khoảng cách giữa các mức không nhất thiết bằng nhau → Ordinal.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "st1_q2",
            "type": "SINGLE_CHOICE",
            "content": "Biến \"Doanh thu tháng của cửa hàng (triệu đồng)\" thuộc thang đo nào?",
            "options": [
              {
                "id": "b",
                "text": "Thang đo Khoảng (Interval)"
              },
              {
                "id": "d",
                "text": "Thang đo Định danh (Nominal)"
              },
              {
                "id": "a",
                "text": "Thang đo Tỷ lệ (Ratio)"
              },
              {
                "id": "c",
                "text": "Thang đo Thứ bậc (Ordinal)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Doanh thu có điểm 0 tuyệt đối (0 đồng nghĩa là không bán được hàng) và 200 triệu gấp đôi 100 triệu → Ratio.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "st1_q3",
            "type": "SINGLE_CHOICE",
            "content": "Mã số thuế doanh nghiệp hoặc mã đơn hàng Shopee (VD: 26120045) thuộc loại thang đo nào?",
            "options": [
              {
                "id": "b",
                "text": "Thang đo Tỷ lệ (Ratio)"
              },
              {
                "id": "d",
                "text": "Biến định lượng liên tục"
              },
              {
                "id": "c",
                "text": "Thang đo Khoảng (Interval)"
              },
              {
                "id": "a",
                "text": "Thang đo Định danh (Nominal)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dù viết bằng chữ số nhưng chỉ dùng để định danh/phân biệt đối tượng, không có ý nghĩa cộng trừ → Nominal.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "st1_q4",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát 200 sinh viên trong tổng số 15.000 sinh viên của trường thấy chi tiêu trung bình là 3,5 triệu/tháng. Con số 3,5 triệu là:",
            "options": [
              {
                "id": "d",
                "text": "Sai số chọn mẫu"
              },
              {
                "id": "a",
                "text": "Thống kê mẫu (Statistic — $\\bar{x}$)"
              },
              {
                "id": "b",
                "text": "Tham số tổng thể (Parameter — $\\mu$)"
              },
              {
                "id": "c",
                "text": "Cỡ tổng thể ($N$)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tính từ mẫu $n = 200$ sinh viên nên là thống kê mẫu ($\\bar{x}$).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "st1_q5",
            "type": "SINGLE_CHOICE",
            "content": "Việc dùng kết quả khảo sát 300 khách hàng để dự báo tỷ lệ hài lòng của toàn bộ 50.000 khách hàng thuộc lĩnh vực nào?",
            "options": [
              {
                "id": "c",
                "text": "Mã hóa biến định danh"
              },
              {
                "id": "d",
                "text": "Phân tổ thống kê"
              },
              {
                "id": "a",
                "text": "Thống kê suy diễn (Inferential Statistics)"
              },
              {
                "id": "b",
                "text": "Thống kê mô tả (Descriptive Statistics)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Suy rộng kết luận từ mẫu sang tổng thể là nhiệm vụ của Thống kê suy diễn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "st1_q6",
            "type": "SINGLE_CHOICE",
            "content": "Nhiệt độ đo theo độ C (°C) thuộc thang đo nào?",
            "options": [
              {
                "id": "a",
                "text": "Thang đo Khoảng (Interval)"
              },
              {
                "id": "d",
                "text": "Thang đo Định danh (Nominal)"
              },
              {
                "id": "b",
                "text": "Thang đo Tỷ lệ (Ratio)"
              },
              {
                "id": "c",
                "text": "Thang đo Thứ bậc (Ordinal)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "0°C không có nghĩa là \"không có nhiệt độ\" (không có điểm 0 tuyệt đối), nên độ C là thang đo Khoảng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "st1_q7",
            "type": "SINGLE_CHOICE",
            "content": "Trong bảng khảo sát, cột \"Mức hài lòng\" dùng thang từ 1 đến 5, ô bỏ trống được nhập là 99. Khi tính trung bình bằng `=AVERAGE()`, kết quả là 23. Việc cần làm trước tiên là gì?",
            "options": [
              {
                "id": "c",
                "text": "Chia kết quả cho 5 để đưa về thang ban đầu"
              },
              {
                "id": "a",
                "text": "Coi mã 99 là dữ liệu thiếu, loại khỏi phép tính rồi tính lại"
              },
              {
                "id": "d",
                "text": "Đổi thang đo của biến thành thang tỷ lệ"
              },
              {
                "id": "b",
                "text": "Giữ nguyên, vì Excel không báo lỗi"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thang chỉ có tối đa 5 điểm nên trung bình 23 là dấu hiệu lỗi mã hóa. Mã 99 là quy ước cho ô thiếu, phải loại ra trước khi tính.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "st1_q8",
            "type": "SINGLE_CHOICE",
            "content": "Bộ phận bán hàng mã hóa kênh mua: 1 là Shopee, 2 là TikTok Shop, 3 là website. Báo cáo ghi \"kênh mua trung bình là 1,8\". Cách tóm tắt đúng cho biến này là gì?",
            "options": [
              {
                "id": "c",
                "text": "Dùng trung vị thay cho trung bình"
              },
              {
                "id": "b",
                "text": "Làm tròn 1,8 thành 2 và kết luận khách thường mua ở TikTok Shop"
              },
              {
                "id": "d",
                "text": "Tính hệ số biến thiên của biến kênh mua"
              },
              {
                "id": "a",
                "text": "Tính tỷ lệ phần trăm khách của từng kênh và nêu kênh phổ biến nhất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kênh mua là thang định danh, các mã chỉ là nhãn. Chỉ nên đếm, tính tỷ lệ và tìm mode. Trung vị cần dữ liệu có thứ tự, nên cũng không phù hợp.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          }
        ],
        "shuffleQuestions": true
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=kkBDa-ICvyY",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i02_art",
      "moduleId": "stat_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Lấy dữ liệu ở đâu và hỏi thế nào cho đúng?",
      "summary": "Chọn nguồn dữ liệu sơ cấp hoặc thứ cấp, thiết kế câu hỏi khảo sát không dẫn dắt.",
      "contentText": "> Câu hỏi của bài: **trước khi tạo một Google Form mới, bạn đã chắc chắn dữ liệu cần tìm chưa có sẵn chưa?**\n\nHọc xong bài này, bạn chọn được nguồn và phương pháp thu thập dữ liệu phù hợp, viết được câu hỏi khảo sát ít thiên lệch và biết giới hạn pháp lý khi thu thập dữ liệu cá nhân *(CLO1, CLO3, CLO5)*.\n\n## 1. Hai nguồn dữ liệu\n\n| | Dữ liệu thứ cấp (*secondary*) | Dữ liệu sơ cấp (*primary*) |\n| :--- | :--- | :--- |\n| Là gì | Đã có sẵn, do người khác hoặc mục đích khác tạo ra | Bạn tự thu thập cho câu hỏi của mình |\n| Ví dụ | Số liệu Cục Thống kê, báo cáo tài chính, dữ liệu bán hàng | Khảo sát, phỏng vấn, quan sát, thử nghiệm |\n| Ưu điểm | Nhanh, rẻ, thường có quy mô lớn | Đúng câu hỏi, kiểm soát được cách đo |\n| Hạn chế | Có thể cũ, khác định nghĩa, khác phạm vi | Tốn thời gian, chi phí, dễ thiên lệch |\n\nQuy tắc thực hành: **tìm dữ liệu thứ cấp trước, chỉ thu sơ cấp cho phần còn thiếu.** Khi dùng dữ liệu thứ cấp, hãy kiểm tra bốn điều: ai công bố, năm nào, định nghĩa biến ra sao và mẫu gồm những ai.\n\n## 2. Bốn cách thu dữ liệu sơ cấp\n\n- **Khảo sát bằng bảng hỏi:** phù hợp khi cần số lượng lớn và câu trả lời ngắn.\n- **Phỏng vấn:** phù hợp khi cần hiểu \"vì sao\". Số lượng ít nên khó suy rộng.\n- **Quan sát:** ghi lại hành vi thật, ví dụ đếm số khách dừng trước kệ hàng.\n- **Thử nghiệm:** thay đổi một yếu tố rồi so sánh hai nhóm. Trong kinh doanh số, dạng quen thuộc là **thử nghiệm A/B**.\n\nNgười ta nói một đằng, làm một nẻo. Nếu câu hỏi là \"khách **đã làm** gì\", dữ liệu hành vi đáng tin hơn câu trả lời khảo sát.\n\n## 3. Viết câu hỏi khảo sát\n\n> [!EXAMPLE] Ví dụ 1: Sửa bốn câu hỏi lỗi\n> **Câu dẫn dắt:** \"Bạn có đồng ý rằng dịch vụ tuyệt vời của chúng tôi đáng tiền không?\" Sửa thành: \"Bạn đánh giá mức giá so với chất lượng dịch vụ như thế nào?\", trả lời từ rất không tương xứng đến rất tương xứng.\n> **Câu hỏi kép:** \"Bạn có hài lòng với giá và thời gian giao hàng không?\" Sửa bằng cách tách thành hai câu, một về giá, một về thời gian giao.\n> **Câu mơ hồ:** \"Bạn có thường mua hàng online không?\" Sửa thành: \"Trong 30 ngày qua, bạn mua hàng online bao nhiêu lần?\"\n> **Đáp án chồng lấn:** \"Tuổi: 18–25, 25–30\". Người 25 tuổi không biết chọn ô nào. Sửa thành: 18–24, 25–30.\n\nTrước khi phát chính thức, hãy cho 5 đến 10 người làm thử và yêu cầu họ nói lại câu hỏi bằng lời của mình. Nếu họ hiểu khác bạn, câu hỏi cần sửa.\n\n## 4. Các nguồn gây sai lệch ngoài chọn mẫu\n\n- **Thiên lệch không phản hồi:** người không trả lời thường khác người trả lời.\n- **Thiên lệch mong muốn xã hội:** người trả lời chọn đáp án \"đẹp\", ví dụ khai tập thể dục nhiều hơn thực tế.\n- **Lỗi nhập liệu:** gõ thừa số 0, nhầm đơn vị.\n\nTăng cỡ mẫu **không chữa được** các lỗi này. Hỏi sai một câu với 10.000 người vẫn cho một kết quả sai, chỉ là sai một cách chắc chắn hơn.\n\n> [!TIP] Góc nhìn Việt Nam: thu thập dữ liệu cá nhân phải có sự đồng ý\n> Luật Bảo vệ dữ liệu cá nhân (số 91/2025/QH15) có hiệu lực từ ngày 01/01/2026. Theo Điều 9, sự đồng ý phải tự nguyện, rõ ràng, cho từng mục đích cụ thể. Im lặng hoặc không phản hồi không được coi là đồng ý.\n> Với một Google Form của sinh viên, cách làm an toàn là: nêu mục đích ngay đầu phiếu, có ô xác nhận đồng ý, và **không hỏi** tên, số điện thoại hay email nếu nghiên cứu không cần đến.\n> Nguồn: [Luật Bảo vệ dữ liệu cá nhân 2025](https://thuvienphapluat.vn/van-ban/Bo-may-hanh-chinh/Luat-Bao-ve-du-lieu-ca-nhan-2025-so-91-2025-QH15-625628.aspx).\n\n## Tự kiểm tra trước khi sang bài sau\n\nBạn muốn biết khách có đọc phần mô tả sản phẩm trước khi mua hay không. Nên khảo sát hay dùng dữ liệu hành vi trên website?\n\n*Đáp án: dữ liệu hành vi, ví dụ thời gian xem và mức cuộn trang. Khách thường không nhớ chính xác hoặc trả lời theo hướng \"người mua cẩn thận\".*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i02_art2",
      "moduleId": "stat_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Chọn ai để hỏi? Các phương pháp chọn mẫu",
      "summary": "So sánh chọn mẫu xác suất và phi xác suất, lập kế hoạch điều tra chọn mẫu có tính toán.",
      "contentText": "> Câu hỏi của bài: **gửi link khảo sát vào nhóm bạn bè được 150 câu trả lời, kết quả nói lên điều gì và không nói lên điều gì?**\n\nHọc xong bài này, bạn chọn được phương pháp chọn mẫu phù hợp và lập được một kế hoạch điều tra chọn mẫu *(CLO1, CLO3)*.\n\n## 1. Hai nhóm phương pháp\n\n**Chọn mẫu xác suất:** mỗi phần tử có một xác suất được chọn, biết trước và lớn hơn 0. Nhờ vậy ta tính được sai số và suy rộng ra tổng thể.\n\n**Chọn mẫu phi xác suất:** việc chọn dựa vào sự thuận tiện hoặc phán đoán. Nhanh và rẻ, nhưng không có cơ sở để tính sai số chọn mẫu.\n\n## 2. Bốn phương pháp xác suất\n\n| Phương pháp | Cách làm | Nên dùng khi |\n| :--- | :--- | :--- |\n| Ngẫu nhiên đơn giản | Bốc thăm từ danh sách đầy đủ | Có danh sách, tổng thể khá đồng đều |\n| Hệ thống | Chọn điểm đầu ngẫu nhiên rồi lấy theo bước nhảy cố định | Danh sách dài, dòng khách ra vào liên tục |\n| Phân tầng | Chia thành các tầng, lấy ngẫu nhiên ở **mọi** tầng | Các nhóm khác nhau rõ rệt |\n| Cụm | Chia thành các cụm, chọn ngẫu nhiên **một vài** cụm | Tổng thể rải rác, chi phí đi lại lớn |\n\nBước nhảy trong chọn mẫu hệ thống:\n\n$$k = \\frac{N}{n}$$\n\n### Phân tầng hay cụm?\n\nĐây là cặp bị nhầm nhiều nhất. Trong phân tầng, người trong cùng một tầng **giống nhau**, và ta lấy mẫu ở tất cả các tầng để không bỏ sót nhóm nào. Trong chọn cụm, mỗi cụm là một **bản thu nhỏ** của tổng thể, nên chỉ cần vài cụm là đủ.\n\n> [!EXAMPLE] Ví dụ 1: Phân tầng theo hạng khách hàng\n> Một công ty có 10.000 khách: 2.000 khách Vàng, 3.000 khách Bạc, 5.000 khách phổ thông. Cần mẫu 200 người, phân tầng theo tỷ lệ.\n> **Bước 1, tỷ lệ chọn mẫu:** $200 / 10\\,000 = 2\\%$.\n> **Bước 2, số người ở mỗi tầng:** Vàng $2\\,000 \\times 2\\% = 40$; Bạc $3\\,000 \\times 2\\% = 60$; phổ thông $5\\,000 \\times 2\\% = 100$.\n> **Bước 3, kiểm tra:** $40 + 60 + 100 = 200$, đúng cỡ mẫu cần có.\n> **Vì sao không bốc ngẫu nhiên 200 người từ cả danh sách:** bạn có thể vô tình chỉ được 25 khách Vàng, trong khi đây là nhóm đem lại nhiều doanh thu. Phân tầng loại bỏ rủi ro đó.\n\n> [!EXAMPLE] Ví dụ 2: Chọn mẫu hệ thống từ sổ hóa đơn\n> Kiểm toán cần xem 50 trong 1.000 hóa đơn.\n> **Bước 1, bước nhảy:** $k = 1\\,000 / 50 = 20$.\n> **Bước 2, điểm đầu:** chọn ngẫu nhiên một số từ 1 đến 20 bằng `=RANDBETWEEN(1;20)`, giả sử được 7.\n> **Bước 3, danh sách:** hóa đơn số 7, 27, 47, 67, và cứ thế đến 987. Tổng cộng 50 hóa đơn.\n> **Cần cảnh giác:** nếu cứ 20 hóa đơn lại có một hóa đơn của cùng một khách lớn, mẫu sẽ lệch. Danh sách có chu kỳ thì không nên dùng cách này.\n\n## 3. Bốn phương pháp phi xác suất\n\n- **Thuận tiện:** hỏi người dễ tiếp cận nhất, như bạn cùng lớp.\n- **Phán đoán:** chọn người am hiểu vấn đề theo đánh giá của người nghiên cứu.\n- **Định mức** (*quota*): đặt sẵn số lượng mỗi nhóm, rồi chọn thuận tiện cho đủ.\n- **Quả cầu tuyết:** người tham gia giới thiệu người tiếp theo, dùng cho nhóm khó tiếp cận.\n\nBài tập sinh viên thường dùng mẫu thuận tiện. Điều đó chấp nhận được nếu bạn **ghi rõ giới hạn**: kết quả mô tả nhóm được hỏi, chưa đại diện cho toàn bộ thị trường.\n\n## 4. Lập kế hoạch điều tra chọn mẫu\n\n1. **Mục tiêu:** cần biết điều gì, để quyết định việc gì.\n2. **Tổng thể nghiên cứu:** ai, ở đâu, trong thời gian nào.\n3. **Khung chọn mẫu:** danh sách thật để rút mẫu, ví dụ danh sách khách trong phần mềm bán hàng.\n4. **Phương pháp và cỡ mẫu:** chọn ở mục 2 hoặc 3; cỡ mẫu tính ở Chương 5.\n5. **Công cụ và người thực hiện:** bảng hỏi, kênh gửi, người phụ trách.\n6. **Kiểm soát chất lượng:** thử trước, nhắc lại người chưa trả lời, kiểm tra dữ liệu nhập.\n\nBước 3 thường bị bỏ qua. Nếu khung chọn mẫu chỉ có khách từng để lại email, bạn đã loại mất toàn bộ khách mua tại quầy trước khi bắt đầu.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm phân tầng với cụm.** Hãy tìm từ khóa: \"ở **mỗi** nhóm chọn một số người\" là phân tầng; \"chọn vài nhóm rồi hỏi **toàn bộ**\" là cụm.\n> **Gọi mẫu định mức là phân tầng.** Cả hai đều chia nhóm, nhưng định mức không chọn ngẫu nhiên bên trong nhóm.\n> **Cho rằng mẫu lớn là mẫu tốt.** Mẫu 5.000 người chọn sai cách vẫn thiên lệch.\n\n## Tự kiểm tra cuối chương\n\nMột chuỗi có 50 cửa hàng. Nhóm nghiên cứu chọn ngẫu nhiên 5 cửa hàng rồi phỏng vấn toàn bộ nhân viên ở đó. Đây là phương pháp nào? Nếu thay bằng chọn ngẫu nhiên 4 nhân viên ở mỗi cửa hàng trong cả 50 cửa hàng thì sao?\n\n*Đáp án: cách đầu là chọn mẫu theo cụm. Cách sau là chọn mẫu phân tầng, mỗi cửa hàng là một tầng.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), mục 1.2 về dữ liệu và chọn mẫu.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i02_fc",
      "moduleId": "stat_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Thu thập & Chọn mẫu (6 thẻ)",
      "summary": "6 thẻ phân biệt sơ cấp/thứ cấp và 4 kỹ thuật chọn mẫu xác suất vs phi xác suất.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "st2_fc1",
            "front": "Phân biệt dữ liệu sơ cấp (Primary) và dữ liệu thứ cấp (Secondary)?",
            "back": "Sơ cấp: tự thu thập mới cho mục tiêu hiện tại (khảo sát, A/B test). Thứ cấp: dữ liệu có sẵn (GSO, báo cáo tài chính, CRM)."
          },
          {
            "id": "st2_fc2",
            "front": "Chọn mẫu Phân tầng (Stratified) khác Chọn mẫu Cụm (Cluster) ở điểm nào?",
            "back": "Phân tầng: chia tầng đồng nhất bên trong rồi lấy mẫu ở MỌI tầng. Cụm: chia cụm đa dạng bên trong, chọn ngẫu nhiên MỘT VÀI cụm để khảo sát hết."
          },
          {
            "id": "st2_fc3",
            "front": "Trong chọn mẫu Hệ thống (Systematic), bước nhảy $k$ tính thế nào?",
            "back": "$k = N / n$ (cỡ tổng thể chia cỡ mẫu), chọn phần tử đầu ngẫu nhiên từ 1 đến $k$."
          },
          {
            "id": "st2_fc4",
            "front": "Khi nào nên dùng chọn mẫu Quả cầu tuyết (Snowball Sampling)?",
            "back": "Khi đối tượng nghiên cứu hiếm hoặc khó tiếp cận (nhờ người tham gia trước giới thiệu người tiếp theo)."
          },
          {
            "id": "st2_fc5",
            "front": "Vì sao chỉ chọn mẫu XÁC SUẤT mới hợp lệ cho ước lượng khoảng tin cậy & kiểm định suy diễn chuẩn?",
            "back": "Vì mọi phần tử đều có xác suất được chọn xác định khác 0, cho phép tính toán sai số chọn mẫu khách quan."
          },
          {
            "id": "st2_fc6",
            "front": "Sai số không phải do chọn mẫu (Non-sampling error) gồm những gì?",
            "back": "Câu hỏi khảo sát mập mờ/dẫn dắt, người trả lời không trung thực, lỗi nhập liệu hoặc thiên lệch không phản hồi."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i02_quiz",
      "moduleId": "stat_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Thu thập Dữ liệu & Chọn mẫu (7 câu • 12 phút)",
      "summary": "Phòng thi tính giờ nhận diện nguồn dữ liệu và lựa chọn phương pháp chọn mẫu phù hợp.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "st2_q1",
            "type": "SINGLE_CHOICE",
            "content": "Báo cáo tài chính đã kiểm toán tải từ website Sở Giao dịch Chứng khoán TP.HCM (HOSE) là loại dữ liệu gì?",
            "options": [
              {
                "id": "a",
                "text": "Dữ liệu thứ cấp (Secondary data)"
              },
              {
                "id": "b",
                "text": "Dữ liệu sơ cấp (Primary data)"
              },
              {
                "id": "d",
                "text": "Dữ liệu phỏng vấn sâu"
              },
              {
                "id": "c",
                "text": "Dữ liệu thí nghiệm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dữ liệu đã được doanh nghiệp công bố sẵn trước đó nên là dữ liệu thứ cấp.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "st2_q2",
            "type": "SINGLE_CHOICE",
            "content": "Nhà nghiên cứu chia toàn bộ sinh viên thành 4 khóa (Năm 1, 2, 3, 4) rồi chọn ngẫu nhiên 50 sinh viên ở MỖI khóa. Đây là phương pháp chọn mẫu nào?",
            "options": [
              {
                "id": "c",
                "text": "Chọn mẫu thuận tiện (Convenience sampling)"
              },
              {
                "id": "a",
                "text": "Chọn mẫu phân tầng (Stratified sampling)"
              },
              {
                "id": "b",
                "text": "Chọn mẫu theo cụm (Cluster sampling)"
              },
              {
                "id": "d",
                "text": "Chọn mẫu quả cầu tuyết"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chia tổng thể thành các tầng (năm học) và rút mẫu ngẫu nhiên trong TẤT CẢ các tầng là chọn mẫu phân tầng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "st2_q3",
            "type": "SINGLE_CHOICE",
            "content": "Trong danh sách 1.000 hóa đơn, kế toán chọn ngẫu nhiên hóa đơn số 7 rồi lấy tiếp các hóa đơn số 27, 47, 67,... để kiểm tra. Đây là kỹ thuật:",
            "options": [
              {
                "id": "b",
                "text": "Chọn mẫu phân tầng"
              },
              {
                "id": "d",
                "text": "Chọn mẫu phán đoán"
              },
              {
                "id": "a",
                "text": "Chọn mẫu hệ thống (Systematic sampling)"
              },
              {
                "id": "c",
                "text": "Chọn mẫu định mức"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lấy đều theo bước nhảy cố định $k = 20$ sau điểm khởi đầu ngẫu nhiên là chọn mẫu hệ thống.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "st2_q4",
            "type": "SINGLE_CHOICE",
            "content": "Sinh viên gửi link Google Form lên nhóm Facebook bạn bè quen biết và thu đủ 150 câu trả lời đầu tiên. Đây là phương pháp:",
            "options": [
              {
                "id": "d",
                "text": "Chọn mẫu theo cụm"
              },
              {
                "id": "c",
                "text": "Chọn mẫu phân tầng"
              },
              {
                "id": "b",
                "text": "Chọn mẫu ngẫu nhiên đơn giản"
              },
              {
                "id": "a",
                "text": "Chọn mẫu thuận tiện (Phi xác suất)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chọn đối tượng dễ tiếp cận nhất là chọn mẫu thuận tiện (phi xác suất).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "st2_q5",
            "type": "SINGLE_CHOICE",
            "content": "Công ty có 400 nhân viên nam và 600 nhân viên nữ. Nếu chọn mẫu phân tầng tỷ lệ cỡ $n = 100$, số nhân viên nữ cần chọn là:",
            "options": [
              {
                "id": "b",
                "text": "40 người"
              },
              {
                "id": "c",
                "text": "50 người"
              },
              {
                "id": "a",
                "text": "60 người"
              },
              {
                "id": "d",
                "text": "600 người"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tỷ lệ nữ $= 600/1000 = 60\\% \\Rightarrow 100 \\times 60\\% = 60$ người.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "st2_q6",
            "type": "SINGLE_CHOICE",
            "content": "Câu hỏi khảo sát: \"Bạn có đồng ý rằng sản phẩm của chúng tôi vượt trội hơn hẳn đối thủ không?\" mắc lỗi thiết kế nào?",
            "options": [
              {
                "id": "c",
                "text": "Lỗi bước nhảy hệ thống"
              },
              {
                "id": "d",
                "text": "Không có lỗi nào"
              },
              {
                "id": "b",
                "text": "Thang đo tỷ lệ thiếu điểm 0"
              },
              {
                "id": "a",
                "text": "Câu hỏi dẫn dắt gây thiên lệch câu trả lời"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Từ ngữ thiên vị (\"vượt trội hơn hẳn\") ép người trả lời nghiêng về một phía (leading question bias).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "st2_q7",
            "type": "SINGLE_CHOICE",
            "content": "Bạn khảo sát bằng cách gửi link vào nhóm bạn cùng lớp và thu được 150 câu trả lời. Câu kết luận nào trung thực nhất?",
            "options": [
              {
                "id": "a",
                "text": "Trong 150 người được hỏi, 60% thích mua hàng qua livestream; mẫu thuận tiện nên chưa đại diện cho sinh viên toàn trường"
              },
              {
                "id": "c",
                "text": "60% sinh viên toàn trường thích mua hàng qua livestream, vì mẫu trên 30 người là đủ lớn"
              },
              {
                "id": "d",
                "text": "Không thể rút ra bất kỳ nhận xét nào từ dữ liệu này"
              },
              {
                "id": "b",
                "text": "60% sinh viên Việt Nam thích mua hàng qua livestream"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mẫu thuận tiện vẫn mô tả được nhóm được hỏi, nhưng không có cơ sở để suy rộng. Người viết cần nêu rõ giới hạn đó.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ],
        "shuffleQuestions": true
      },
      "estimatedMinutes": 12,
      "sortOrder": 3
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=hEWY6kkBdpo",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i03_art",
      "moduleId": "stat_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Trình bày dữ liệu định tính bằng bảng và biểu đồ",
      "summary": "Lập bảng tần số, chọn biểu đồ cột hoặc tròn và nhận ra biểu đồ gây hiểu lầm.",
      "contentText": "> Câu hỏi của bài: **cùng một bảng số liệu, vì sao một biểu đồ giúp sếp quyết định trong 5 giây còn biểu đồ khác làm cả phòng tranh cãi?**\n\nHọc xong bài này, bạn lập được bảng tần số cho dữ liệu định tính, chọn đúng biểu đồ và phát hiện biểu đồ gây hiểu lầm *(CLO1, CLO3, CLO5)*.\n\n## 1. Bảng tần số\n\n- **Tần số** $f_i$ là số lần một nhóm xuất hiện.\n- **Tần suất** là tỷ lệ của nhóm đó trong tổng số quan sát:\n\n$$\\text{Tần suất} = \\frac{f_i}{n} \\times 100\\%$$\n\nTổng các tần số luôn bằng $n$, tổng các tần suất luôn bằng 100%. Đây là phép kiểm tra đơn giản nhất, hãy làm mỗi lần lập bảng.\n\n> [!EXAMPLE] Ví dụ 1: Khách thanh toán bằng cách nào?\n> Một shop có 200 đơn hàng trong tuần: 90 đơn trả tiền khi nhận hàng, 60 đơn chuyển khoản QR, 44 đơn ví điện tử, 6 đơn thẻ quốc tế.\n> **Bước 1, kiểm tra tổng:** $90 + 60 + 44 + 6 = 200$.\n> **Bước 2, tần suất:** trả khi nhận $90/200 = 45\\%$; QR $60/200 = 30\\%$; ví điện tử $44/200 = 22\\%$; thẻ $6/200 = 3\\%$.\n> **Bước 3, đọc kết quả:** hai cách trả trước bằng điện thoại cộng lại là 52%, vượt quá nửa số đơn.\n> **Gợi ý hành động:** đặt mã QR lên đầu trang thanh toán, và thử ưu đãi nhỏ cho đơn trả trước để giảm số đơn hoàn.\n\nTrong Excel, dùng `PivotTable` hoặc `=COUNTIF(vùng; \"QR\")` để đếm tần số.\n\n## 2. Biểu đồ cột và biểu đồ tròn\n\n| | Biểu đồ cột (*bar chart*) | Biểu đồ tròn (*pie chart*) |\n| :--- | :--- | :--- |\n| Trả lời câu hỏi | Nhóm nào lớn hơn, hơn bao nhiêu? | Mỗi nhóm chiếm bao nhiêu phần của tổng? |\n| Số nhóm phù hợp | Từ 2 đến khoảng 15 | Tối đa 5 hoặc 6 |\n| Lưu ý | Trục giá trị bắt đầu từ 0, các cột tách rời | Tổng phải đúng 100% |\n\nMắt người so sánh **chiều dài** chính xác hơn so sánh **góc**. Vì vậy, khi phân vân, hãy chọn biểu đồ cột. Nếu tên nhóm dài, dùng cột nằm ngang và sắp xếp giảm dần.\n\n## 3. Biểu đồ gây hiểu lầm\n\nBa kiểu thường gặp trong quảng cáo và báo cáo:\n\n- **Cắt trục tung.** Cột 95 và 98 đặt trên trục bắt đầu từ 94 trông như gấp bốn lần nhau, dù chỉ chênh khoảng 3%.\n- **Hiệu ứng 3D.** Phần ở phía trước trông to hơn phần ở phía sau dù bằng số.\n- **Biểu đồ tròn cho câu hỏi chọn nhiều đáp án.** Tổng vượt 100% nên biểu đồ sai về bản chất.\n\nNgười làm thống kê có trách nhiệm trình bày sao cho người đọc hiểu đúng, không chỉ sao cho số liệu \"đẹp\".\n\n> [!TIP] Góc nhìn Việt Nam: cơ cấu GDP năm 2025\n> Theo Cục Thống kê, GDP năm 2025 gồm: dịch vụ 42,75%; công nghiệp và xây dựng 37,65%; nông, lâm nghiệp và thủy sản 11,64%; thuế sản phẩm trừ trợ cấp 7,96%. Bốn phần cộng lại đúng 100%.\n> Chỉ có bốn nhóm và tổng là 100%, nên biểu đồ tròn phù hợp. Nếu muốn so sánh cơ cấu năm 2025 với 2024, hãy chuyển sang biểu đồ cột ghép.\n> Nguồn: [Cục Thống kê, Báo cáo kinh tế – xã hội quý IV và năm 2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).\n\n## Tự kiểm tra trước khi sang bài sau\n\nKhảo sát hỏi \"Bạn dùng những sàn nào?\", cho phép chọn nhiều đáp án. Kết quả: Shopee 82%, TikTok Shop 65%, Lazada 20%. Nên dùng biểu đồ gì?\n\n*Đáp án: biểu đồ cột. Tổng là 167%, vượt 100% vì một người chọn nhiều sàn, nên không dùng được biểu đồ tròn.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i03_art2",
      "moduleId": "stat_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Phân tổ dữ liệu định lượng và biểu đồ tần số",
      "summary": "Chia tổ theo quy tắc Sturges, lập bảng tần số tích lũy và đọc hình dạng phân phối.",
      "contentText": "> Câu hỏi của bài: **có 32 con số thời gian giao hàng khác nhau, làm sao nhìn ra \"phần lớn đơn được giao trong bao lâu\"?**\n\nHọc xong bài này, bạn phân tổ được dữ liệu định lượng, vẽ và đọc được histogram *(CLO1, CLO2, CLO3)*.\n\n## 1. Vì sao phải phân tổ\n\nDữ liệu định lượng thường có rất nhiều giá trị khác nhau, mỗi giá trị chỉ xuất hiện một hai lần. Lập bảng tần số cho từng giá trị sẽ không tóm tắt được gì. **Phân tổ** là gom các giá trị gần nhau vào cùng một khoảng.\n\n## 2. Bốn bước phân tổ\n\n**Bước 1, chọn số tổ.** Quy tắc Sturges cho một gợi ý ban đầu:\n\n$$k \\approx 1 + 3{,}322 \\times \\log_{10}(n)$$\n\n**Bước 2, tính độ rộng tổ:**\n\n$$h = \\frac{x_{\\max} - x_{\\min}}{k}$$\n\n**Bước 3, làm tròn** $h$ **lên một số dễ đọc** như 5, 10 hoặc 50, rồi chọn điểm bắt đầu đẹp.\n\n**Bước 4, đếm tần số**, tính tần suất và tần suất tích lũy.\n\nMỗi giá trị chỉ được thuộc **đúng một tổ**. Quy ước hay dùng là lấy cận dưới, không lấy cận trên: giá trị 25 thuộc tổ $[25; 35)$, không thuộc tổ $[15; 25)$.\n\n> [!EXAMPLE] Ví dụ 1: Phân tổ 32 đơn giao hàng\n> Thời gian giao nhanh nhất là 15 phút, chậm nhất là 55 phút, $n = 32$.\n> **Bước 1:** $k \\approx 1 + 3{,}322 \\times \\log_{10}(32) \\approx 1 + 3{,}322 \\times 1{,}505 \\approx 6$ tổ.\n> **Bước 2:** $h = (55 - 15)/6 \\approx 6{,}7$ phút.\n> **Bước 3:** 6,7 khó đọc nên làm tròn thành 10 phút, bắt đầu từ 15. Số tổ còn 5: $[15; 25)$, $[25; 35)$, $[35; 45)$, $[45; 55)$ và $[55; 65)$.\n> **Vì sao cần tổ cuối:** giá trị 55 không thuộc $[45; 55)$ theo quy ước lấy cận dưới, nên phải có tổ chứa nó.\n> **Bước 4:** giả sử đếm được lần lượt 6, 14, 8, 3 và 1 đơn. Tổng là 32, khớp với cỡ mẫu.\n\nLập bảng từ kết quả trên:\n\n| Thời gian (phút) | Tần số | Tần suất | Tần suất tích lũy |\n| :--- | :---: | :---: | :---: |\n| Từ 15 đến dưới 25 | 6 | 18,75% | 18,75% |\n| Từ 25 đến dưới 35 | 14 | 43,75% | 62,50% |\n| Từ 35 đến dưới 45 | 8 | 25,00% | 87,50% |\n| Từ 45 đến dưới 55 | 3 | 9,375% | 96,875% |\n| Từ 55 đến dưới 65 | 1 | 3,125% | 100% |\n\nCột **tích lũy** trả lời ngay một câu hỏi quản trị: 87,5% số đơn được giao trong vòng dưới 45 phút.\n\n## 3. Histogram và hình dạng phân phối\n\n**Histogram** vẽ mỗi tổ thành một cột, các cột **liền nhau** vì dữ liệu liên tục. Đây là khác biệt lớn nhất với biểu đồ cột.\n\n- **Đối xứng:** hai bên gần giống nhau.\n- **Lệch phải:** phần lớn giá trị nhỏ, đuôi kéo dài sang phải. Ví dụ trên thuộc dạng này.\n- **Lệch trái:** phần lớn giá trị lớn, đuôi kéo sang trái.\n- **Hai đỉnh:** thường là dấu hiệu trộn hai nhóm khác nhau, ví dụ đơn nội thành và ngoại thành. Hãy tách ra phân tích riêng.\n\nSố tổ quá ít làm mất chi tiết, quá nhiều làm biểu đồ lởm chởm. Quy tắc Sturges chỉ là điểm xuất phát, hãy thử vài phương án.\n\nTrong Excel: chọn dữ liệu, vào Insert, chọn Histogram, rồi chỉnh Bin width. Hoặc dùng `=FREQUENCY(dữ_liệu; cận_trên)`. Lưu ý hai công cụ này tính **cả cận trên** vào tổ, ngược với quy ước ở trên, nên kết quả có thể lệch ở các giá trị nằm đúng ranh giới.\n\n## 4. Biểu đồ hộp\n\n**Biểu đồ hộp** (*boxplot*) tóm tắt dữ liệu bằng năm số: nhỏ nhất, $Q_1$, trung vị, $Q_3$, lớn nhất. Biểu đồ này đặc biệt hữu ích khi so sánh nhiều nhóm cạnh nhau, và khi cần nhìn ra giá trị ngoại lai. Cách tính ngoại lai được trình bày ở Bài 4.3.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Dùng biểu đồ cột cho dữ liệu liên tục**, hoặc vẽ histogram có khe hở giữa các cột.\n> **Để hai tổ chồng nhau**, như 15–25 và 25–35 mà không ghi giá trị 25 thuộc tổ nào.\n> **Làm tròn độ rộng tổ xuống.** Khi đó tổ cuối không chứa hết giá trị lớn nhất. Hãy làm tròn lên.\n\n## Tự kiểm tra trước khi sang bài sau\n\nMẫu có 100 quan sát, giá trị nhỏ nhất là 20, lớn nhất là 90. Quy tắc Sturges gợi ý bao nhiêu tổ, và độ rộng mỗi tổ là bao nhiêu?\n\n*Đáp án: k ≈ 1 + 3,322 × 2 ≈ 7,6, làm tròn thành 8 tổ. Độ rộng là 70/8 = 8,75, làm tròn lên 10.*",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i03_art3",
      "moduleId": "stat_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Dữ liệu theo thời gian và chỉ số tăng trưởng",
      "summary": "Vẽ biểu đồ đường, biểu đồ phân tán và tính tốc độ tăng trưởng liên hoàn, định gốc, bình quân.",
      "contentText": "> Câu hỏi của bài: **doanh thu tháng 2 giảm 20% so với tháng 1, có đáng lo không?**\n\nHọc xong bài này, bạn tính được các chỉ số tăng trưởng của dãy số thời gian và chọn đúng mốc so sánh *(CLO2, CLO4)*.\n\n## 1. Dãy số thời gian và biểu đồ đường\n\n**Dãy số thời gian** là các giá trị của cùng một chỉ tiêu, ghi theo thứ tự thời gian. Hãy vẽ bằng **biểu đồ đường**, trục ngang là thời gian. Khi đọc, tách ba thành phần:\n\n- **Xu hướng:** hướng đi dài hạn, tăng hay giảm.\n- **Thời vụ:** dao động lặp lại hằng năm, ví dụ cao điểm trước Tết.\n- **Bất thường:** biến động do sự kiện riêng lẻ.\n\n## 2. Ba cách đo tăng trưởng\n\nKý hiệu $y_t$ là giá trị ở kỳ $t$, $y_1$ là giá trị ở kỳ đầu.\n\n| Chỉ số | Công thức | Trả lời câu hỏi |\n| :--- | :--- | :--- |\n| Tốc độ tăng liên hoàn | $(y_t - y_{t-1})/y_{t-1}$ | Kỳ này so với kỳ ngay trước? |\n| Tốc độ tăng định gốc | $(y_t - y_1)/y_1$ | Đã tăng bao nhiêu kể từ đầu? |\n| Tốc độ tăng bình quân | $\\sqrt[n-1]{y_n/y_1} - 1$ | Trung bình mỗi kỳ tăng bao nhiêu? |\n\nTốc độ tăng bình quân phải dùng **trung bình nhân**, không dùng trung bình cộng, vì mỗi kỳ tăng trên nền của kỳ trước.\n\n> [!EXAMPLE] Ví dụ 1: Doanh thu bốn năm của một cửa hàng\n> Doanh thu (triệu đồng): năm 1 là 1.000, năm 2 là 1.200, năm 3 là 1.800, năm 4 là 1.620.\n> **Liên hoàn:** năm 2 tăng $200/1\\,000 = 20\\%$; năm 3 tăng $600/1\\,200 = 50\\%$; năm 4 giảm $180/1\\,800 = 10\\%$.\n> **Định gốc năm 4:** $(1\\,620 - 1\\,000)/1\\,000 = 62\\%$.\n> **Bình quân mỗi năm:** $\\sqrt[3]{1\\,620/1\\,000} - 1 = \\sqrt[3]{1{,}62} - 1 \\approx 17{,}4\\%$.\n> **Cách sai:** $(20\\% + 50\\% - 10\\%)/3 = 20\\%$. Nếu tăng đều 20% mỗi năm, năm 4 phải đạt $1\\,000 \\times 1{,}2^3 = 1\\,728$ triệu, không khớp với 1.620.\n\n## 3. Chọn mốc so sánh\n\n- **So với kỳ trước:** nhạy, thấy thay đổi nhanh, nhưng bị nhiễu bởi thời vụ.\n- **So với cùng kỳ năm trước:** loại bớt ảnh hưởng thời vụ, phù hợp với bán lẻ, du lịch, thời trang.\n\nTrở lại câu hỏi đầu bài: tháng 2 ngắn ngày hơn và có thể rơi vào Tết. Hãy so với tháng Tết năm trước rồi mới kết luận. Lưu ý Tết Âm lịch lệch giữa tháng 1 và tháng 2 dương lịch, nên nhiều doanh nghiệp gộp hai tháng lại để so.\n\n> [!NOTE] Phần trăm và điểm phần trăm\n> Tỷ lệ chuyển đổi tăng từ 2% lên 3% là tăng **1 điểm phần trăm**, nhưng tăng **50%** so với mức cũ. Hai cách nói đều đúng, hãy ghi rõ bạn dùng cách nào.\n\n> [!TIP] Góc nhìn Việt Nam: tăng trưởng GDP theo quý\n> Theo Cục Thống kê, GDP các quý năm 2025 tăng lần lượt 7,05%; 8,16%; 8,25% và 8,46%, cả năm tăng 8,02%.\n> Các con số này đều so với **cùng kỳ năm trước**, không phải so với quý liền trước. Vì vậy không được cộng bốn quý lại, và cũng không được nói \"quý IV tăng 8,46% so với quý III\".\n> Nguồn: [Cục Thống kê, Báo cáo kinh tế – xã hội quý IV và năm 2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).\n\n## 4. Hai biến định lượng: biểu đồ phân tán\n\nKhi muốn xem hai biến có đi cùng nhau không, ví dụ chi phí quảng cáo và doanh thu, hãy dùng **biểu đồ phân tán** (*scatter plot*). Mỗi điểm là một quan sát. Các điểm đi lên từ trái sang phải cho thấy quan hệ thuận, đi xuống cho thấy quan hệ nghịch.\n\nNhớ rằng **tương quan không phải là nhân quả**. Doanh số kem và số vụ đuối nước cùng tăng vào mùa hè, nhưng nguyên nhân chung là trời nóng.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Lấy trung bình cộng các tốc độ tăng** để tính tốc độ tăng bình quân. Phải dùng căn bậc $n - 1$ của tỷ số cuối trên đầu.\n> **Đếm nhầm số kỳ.** Bốn năm dữ liệu chỉ có ba lần tăng, nên dùng căn bậc 3.\n> **Viết \"tăng 1%\" khi ý là \"tăng 1 điểm phần trăm\".**\n\n## Tự kiểm tra cuối chương\n\nSố đơn tăng từ 500 lên 720 sau hai năm. Tốc độ tăng bình quân mỗi năm là bao nhiêu?\n\n*Đáp án: 720/500 = 1,44; căn bậc hai của 1,44 là 1,2. Vậy bình quân tăng 20% mỗi năm.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), chương 2 về thống kê mô tả.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 2
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i03_fc",
      "moduleId": "stat_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Phân tổ & Biểu đồ Thống kê (6 thẻ)",
      "summary": "6 thẻ chọn đúng biểu đồ cho từng loại biến và công thức phân tổ Sturges.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "st3_fc1",
            "front": "Biểu đồ Bar Chart và Histogram khác nhau cơ bản ở điểm nào?",
            "back": "Bar Chart dùng cho dữ liệu ĐỊNH TÍNH (các cột tách rời); Histogram dùng cho dữ liệu ĐỊNH LƯỢNG phân tổ (các cột liền kề nhau)."
          },
          {
            "id": "st3_fc2",
            "front": "Công thức Sturges xác định số tổ $k$ từ cỡ mẫu $n$?",
            "back": "$k \\approx 1 + 3{,}322 \\log_{10}(n)$, và độ rộng tổ $h = (X_{\\max} - X_{\\min}) / k$."
          },
          {
            "id": "st3_fc3",
            "front": "Muốn xem mối liên hệ giữa Chi phí Marketing ($X$) và Doanh số ($Y$), nên vẽ biểu đồ nào?",
            "back": "Biểu đồ phân tán (Scatter Plot)."
          },
          {
            "id": "st3_fc4",
            "front": "Biểu đồ nào tốt nhất để phát hiện giá trị ngoại lai (Outliers) và xem tứ phân vị?",
            "back": "Biểu đồ hộp (Box-and-Whisker Plot / Boxplot)."
          },
          {
            "id": "st3_fc5",
            "front": "Muốn theo dõi doanh thu qua 12 tháng liên tiếp, biểu đồ chuẩn nhất là gì?",
            "back": "Biểu đồ đường (Line Chart) dành cho dãy số thời gian."
          },
          {
            "id": "st3_fc6",
            "front": "Tổng tất cả các tần suất tương đối ($f_i / n$) trong một bảng tần số luôn bằng bao nhiêu?",
            "back": "Luôn bằng 1 (hay $100\\%$)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i03_assign",
      "moduleId": "stat_m03",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1 (20% — Tuần 1–9): Thiết kế Bảng dữ liệu, Phân tổ & Biểu đồ bằng Excel",
      "summary": "Nộp link Google Sheets / Excel & báo cáo ngắn phân tích 1 bộ dữ liệu kinh doanh theo Rubric RUB002.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung và lập luận phải do bạn viết. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\nĐề bài (Đóng góp CLO1, CLO2, CLO3, CLO4, CLO5):\n1. Thu thập hoặc chọn 1 tập dữ liệu kinh doanh thực tế (tối thiểu $n = 30$ quan sát, ít nhất 2 biến định tính và 2 biến định lượng — có thể lấy từ GSO, Kaggle hoặc khảo sát sinh viên).\n2. Thiết lập bảng dữ liệu chuẩn, phân loại rõ thang đo (NOIR) của từng biến.\n3. Lập bảng tần số cho 1 biến định tính (vẽ Bar/Pie Chart) và thực hiện phân tổ thống kê cho 1 biến định lượng (tính $k, h$, lập bảng tần số–tần suất tích lũy và vẽ Histogram).\n4. Viết 3 nhận xét hỗ trợ ra quyết định kinh doanh từ các biểu đồ đã vẽ.\n\n---\n📋 RUBRIC CHẤM ĐIỂM BÀI TẬP (RUB002 — theo Đề cương 075456):\n• Hình thức / trình bày (5% — 0,5đ): Rõ ràng, logic, khoa học.\n• Nội dung (95% — 9,5đ): Đảm bảo đạt 100% theo Barem điểm (đúng phương pháp, tính toán chính xác trên Excel/SPSS, diễn giải ý nghĩa kinh doanh rõ ràng).",
      "config": {
        "maxPoints": 10,
        "submissionHint": "Dán link Google Sheets / Google Docs / Google Drive (bật quyền Ai có liên kết đều xem được)...",
        "rubric": [
          {
            "criterion": "Hình thức / trình bày",
            "weightPercent": 5,
            "maxPoints": 0.5,
            "description": "Trình bày rõ ràng, logic, khoa học, bảng biểu và đồ thị có tiêu đề, đơn vị đo đầy đủ."
          },
          {
            "criterion": "Nội dung (theo Barem điểm)",
            "weightPercent": 95,
            "maxPoints": 9.5,
            "description": "Chọn đúng thang đo/công thức thống kê, tính toán chính xác bằng Excel/SPSS, diễn giải ý nghĩa hỗ trợ ra quyết định kinh doanh thuyết phục và đảm bảo trung thực dữ liệu."
          }
        ]
      },
      "estimatedMinutes": 30,
      "sortOrder": 4
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i03_quiz",
      "moduleId": "stat_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Tóm tắt & Trình bày Dữ liệu (8 câu • 14 phút)",
      "summary": "Phòng thi tính giờ kiểm tra chọn biểu đồ, bảng tần số và quy tắc phân tổ.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "st3_q1",
            "type": "SINGLE_CHOICE",
            "content": "Để thể hiện phân phối tần số của biến định lượng liên tục \"Thu nhập tháng của nhân viên\", biểu đồ phù hợp nhất là:",
            "options": [
              {
                "id": "d",
                "text": "Biểu đồ mạng nhện"
              },
              {
                "id": "a",
                "text": "Biểu đồ tần số (Histogram)"
              },
              {
                "id": "c",
                "text": "Biểu đồ cột rời (Bar Chart)"
              },
              {
                "id": "b",
                "text": "Biểu đồ tròn (Pie Chart)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Histogram có các cột liền kề nhau phản ánh trực quan phân phối của biến định lượng đã phân tổ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "st3_q2",
            "type": "SINGLE_CHOICE",
            "content": "Muốn khảo sát mối quan hệ tương quan giữa \"Số giờ chạy quảng cáo\" và \"Số đơn hàng bán được\", biểu đồ phù hợp nhất là:",
            "options": [
              {
                "id": "a",
                "text": "Biểu đồ phân tán (Scatter Plot)"
              },
              {
                "id": "c",
                "text": "Biểu đồ cột chồng"
              },
              {
                "id": "b",
                "text": "Biểu đồ tròn (Pie Chart)"
              },
              {
                "id": "d",
                "text": "Bảng tần số 1 chiều"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Scatter Plot biểu diễn từng cặp giá trị $(X_i, Y_i)$ để nhận diện xu hướng tương quan thuận/nghịch.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "st3_q3",
            "type": "SINGLE_CHOICE",
            "content": "Một mẫu gồm $n = 50$ cửa hàng có doanh thu nhỏ nhất 100 triệu và lớn nhất 350 triệu. Nếu chia thành $k = 5$ tổ đều nhau, độ rộng mỗi tổ $h$ là:",
            "options": [
              {
                "id": "b",
                "text": "70 triệu"
              },
              {
                "id": "c",
                "text": "25 triệu"
              },
              {
                "id": "a",
                "text": "50 triệu"
              },
              {
                "id": "d",
                "text": "100 triệu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$h = (350 - 100) / 5 = 50$ triệu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "st3_q4",
            "type": "SINGLE_CHOICE",
            "content": "Trong một bảng tần số gồm 200 đơn hàng, có 44 đơn thanh toán bằng ví điện tử. Tần suất tương đối của nhóm này là:",
            "options": [
              {
                "id": "b",
                "text": "44%"
              },
              {
                "id": "a",
                "text": "22%"
              },
              {
                "id": "c",
                "text": "0,44%"
              },
              {
                "id": "d",
                "text": "15,6%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tần suất tương đối $= (44 / 200) \\times 100\\% = 22\\%$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "st3_q5",
            "type": "SINGLE_CHOICE",
            "content": "Biểu đồ nào cung cấp đầy đủ \"Tóm tắt 5 số\" (Min, $Q_1$, Median, $Q_3$, Max) và đánh dấu rõ điểm ngoại lai?",
            "options": [
              {
                "id": "c",
                "text": "Biểu đồ đường (Line Chart)"
              },
              {
                "id": "d",
                "text": "Biểu đồ cột (Bar Chart)"
              },
              {
                "id": "b",
                "text": "Biểu đồ tròn (Pie Chart)"
              },
              {
                "id": "a",
                "text": "Biểu đồ hộp (Boxplot)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Boxplot được thiết kế chuyên biệt để hiển thị 5 giá trị tứ phân vị và các điểm ngoại lai (Outliers).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "st3_q6",
            "type": "SINGLE_CHOICE",
            "content": "Khi bảng dữ liệu định tính có tới 25 tỉnh thành khác nhau, vì sao KHÔNG nên dùng biểu đồ tròn (Pie Chart)?",
            "options": [
              {
                "id": "d",
                "text": "Tổng tỷ trọng vượt quá 100%"
              },
              {
                "id": "c",
                "text": "Excel không vẽ được biểu đồ tròn"
              },
              {
                "id": "b",
                "text": "Biểu đồ tròn chỉ dùng cho biến định lượng"
              },
              {
                "id": "a",
                "text": "Quá nhiều lát cắt nhỏ gây rối mắt, khó so sánh tỷ trọng chính xác"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Với nhiều danh mục, Bar Chart ngang sắp xếp giảm dần dễ đọc và so sánh hơn hẳn Pie Chart.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "st3_q7",
            "type": "SINGLE_CHOICE",
            "content": "Doanh thu của một shop qua ba năm là 400, 500 và 576 triệu đồng. Tốc độ tăng bình quân mỗi năm là:",
            "options": [
              {
                "id": "b",
                "text": "22%"
              },
              {
                "id": "c",
                "text": "44%"
              },
              {
                "id": "a",
                "text": "20%"
              },
              {
                "id": "d",
                "text": "14,7%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tỷ số cuối trên đầu là 576/400 = 1,44. Có hai lần tăng nên lấy căn bậc hai, được 1,2, tức tăng 20% mỗi năm. Đáp án 44% là tốc độ tăng định gốc.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "st3_q8",
            "type": "SINGLE_CHOICE",
            "content": "Tháng 2 năm nay (tháng Tết) doanh thu cửa hàng quần áo giảm 15% so với tháng 1, nhưng tăng 12% so với tháng Tết năm trước. Nhận định nào hợp lý nhất?",
            "options": [
              {
                "id": "a",
                "text": "Mức tăng 12% phản ánh kết quả kinh doanh tốt hơn, vì phép so sánh cùng kỳ đã loại bớt yếu tố thời vụ"
              },
              {
                "id": "b",
                "text": "Cửa hàng đang sa sút, vì doanh thu tháng sau thấp hơn tháng trước"
              },
              {
                "id": "c",
                "text": "Hai con số mâu thuẫn nhau nên chắc chắn có lỗi tính toán"
              },
              {
                "id": "d",
                "text": "Cửa hàng giảm 3% sau khi cộng hai con số"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bán lẻ quần áo có thời vụ mạnh quanh Tết, nên so với cùng kỳ hợp lý hơn so với tháng trước. Hai con số có mốc so sánh khác nhau, không được cộng lại.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          }
        ],
        "shuffleQuestions": true
      },
      "estimatedMinutes": 14,
      "sortOrder": 5
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=R4yfNi_8Kqw",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i04_art",
      "moduleId": "stat_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Trung bình, trung vị và mode",
      "summary": "Tính và chọn đúng đại lượng đại diện cho dữ liệu, kèm hai ví dụ từ bán hàng trực tuyến.",
      "contentText": "> Câu hỏi của bài: **khi sếp hỏi \"một ngày bình thường shop bán được bao nhiêu đơn?\", bạn trả lời bằng con số nào?**\n\nHọc xong bài này, bạn tính được trung bình, trung vị và mode, đồng thời biết chọn đúng đại lượng cho từng loại dữ liệu *(CLO1, CLO4)*.\n\n## 1. Trung bình cộng (*Mean*)\n\n**Trung bình** là tổng các giá trị chia cho số quan sát. Hãy hình dung nó như điểm cân bằng của một chiếc đòn: mỗi giá trị là một quả cân, và mọi quả cân đều kéo được điểm này về phía mình.\n\n$$\\bar{x} = \\frac{\\sum_{i=1}^{n} x_i}{n}$$\n\nKý hiệu $\\bar{x}$ dùng cho **mẫu**, còn $\\mu$ dùng cho **tổng thể**. Hai công thức tính giống nhau, nhưng ý nghĩa khác nhau: ở Chương 5, bạn sẽ dùng $\\bar{x}$ để ước lượng $\\mu$.\n\nĐiểm mạnh của trung bình là sử dụng toàn bộ dữ liệu. Đó cũng là điểm yếu: chỉ một giá trị quá lớn hoặc quá nhỏ (**giá trị ngoại lai**, *outlier*) đã đủ kéo nó lệch khỏi mức thường gặp.\n\n### Khi các quan sát không quan trọng như nhau\n\nNếu mỗi nhóm có quy mô khác nhau, hãy dùng **trung bình có trọng số** (*weighted mean*), với $w_i$ là trọng số của nhóm $i$:\n\n$$\\bar{x}_w = \\frac{\\sum w_i x_i}{\\sum w_i}$$\n\n> [!EXAMPLE] Ví dụ 1: Giá trị đơn hàng trung bình của ba kênh bán\n> Sàn A có 500 đơn, trung bình 180 nghìn đồng mỗi đơn. Sàn B có 300 đơn, trung bình 150 nghìn đồng. Website có 200 đơn, trung bình 320 nghìn đồng.\n> **Cách sai:** lấy $(180 + 150 + 320)/3 \\approx 216{,}7$ nghìn đồng. Cách này coi ba kênh có số đơn bằng nhau.\n> **Bước 1, tính tổng doanh thu:** $500 \\times 180 + 300 \\times 150 + 200 \\times 320 = 199\\,000$ nghìn đồng.\n> **Bước 2, chia cho tổng số đơn:** $\\bar{x}_w = 199\\,000 / 1\\,000 = 199$ nghìn đồng.\n> **Kết luận:** cách sai thổi phồng giá trị đơn hàng thêm gần 9%, vì kênh có đơn giá cao nhất lại có ít đơn nhất.\n\n## 2. Trung vị (*Median*)\n\n**Trung vị** là giá trị đứng giữa sau khi đã sắp xếp dữ liệu từ nhỏ đến lớn: một nửa số quan sát nằm dưới, một nửa nằm trên.\n\n1. Sắp xếp dữ liệu tăng dần. Đây là bước bị quên nhiều nhất.\n2. Nếu $n$ lẻ, trung vị là giá trị ở vị trí $(n+1)/2$.\n3. Nếu $n$ chẵn, trung vị là trung bình cộng của hai giá trị đứng giữa.\n\nTrung vị chỉ quan tâm đến **thứ tự**, không quan tâm giá trị lớn nhất lớn đến mức nào. Vì vậy nó ít bị ngoại lai ảnh hưởng, phù hợp với thu nhập, giá nhà hay giá trị đơn hàng.\n\n## 3. Mode (*yếu vị*)\n\n**Mode** là giá trị xuất hiện nhiều lần nhất. Đây là đại lượng duy nhất trong ba đại lượng dùng được cho dữ liệu định danh, ví dụ \"phương thức thanh toán được chọn nhiều nhất\". Một tập dữ liệu có thể có một mode, nhiều mode hoặc không có mode nào.\n\n> [!EXAMPLE] Ví dụ 2: Một ngày siêu sale làm thay đổi câu trả lời\n> Số đơn trong 10 ngày của một shop: 42, 45, 45, 48, 50, 52, 55, 58, 60, 145. Ngày cuối là ngày siêu sale.\n> **Trung bình:** tổng là 600 đơn, nên $\\bar{x} = 600/10 = 60$ đơn.\n> **Trung vị:** $n = 10$ là số chẵn, nên lấy hai giá trị ở vị trí 5 và 6: $Me = (50 + 52)/2 = 51$ đơn.\n> **Mode:** 45 đơn, xuất hiện 2 lần.\n> **Bỏ ngày siêu sale:** trung bình còn $455/9 \\approx 50{,}6$ đơn, trung vị là 50 đơn.\n> **Kết luận:** một ngày duy nhất đẩy trung bình tăng hơn 9 đơn, còn trung vị chỉ nhích 1 đơn. Trả lời \"khoảng 51 đơn\" mô tả đúng ngày bình thường hơn \"60 đơn\", vì 8 trong 10 ngày shop bán dưới 60 đơn.\n\n## 4. Nhìn trung bình và trung vị để đoán hình dạng dữ liệu\n\n| Quan hệ thường gặp | Hình dạng phân phối | Ví dụ hay gặp |\n| :--- | :--- | :--- |\n| Trung bình lớn hơn trung vị | Lệch phải, đuôi dài về phía giá trị lớn | Thu nhập, giá trị đơn hàng |\n| Trung bình gần bằng trung vị | Gần đối xứng | Sai số đo lường, trọng lượng đóng gói |\n| Trung bình nhỏ hơn trung vị | Lệch trái, đuôi dài về phía giá trị nhỏ | Điểm của một đề thi dễ |\n\nĐây là dấu hiệu nhận biết nhanh, không phải quy luật tuyệt đối. Muốn chắc chắn, hãy vẽ histogram đã học ở Chương 3.\n\n## 5. Chọn đại lượng nào?\n\n| Tình huống | Nên dùng | Hàm Excel |\n| :--- | :--- | :--- |\n| Dữ liệu số, gần đối xứng, không có ngoại lai | Trung bình | `=AVERAGE(A2:A11)` |\n| Dữ liệu số, lệch hoặc có ngoại lai | Trung vị | `=MEDIAN(A2:A11)` |\n| Dữ liệu định danh | Mode | Đếm bằng `PivotTable` |\n| Các nhóm có quy mô khác nhau | Trung bình có trọng số | `=SUMPRODUCT(x;w)/SUM(w)` |\n\n> [!NOTE] Dấu phân cách trong Excel\n> Máy dùng định dạng Việt Nam thường ngăn các đối số bằng dấu chấm phẩy, máy dùng định dạng Mỹ dùng dấu phẩy. Nếu công thức báo lỗi, hãy kiểm tra điểm này trước.\n\n> [!TIP] Góc nhìn Việt Nam: đọc con số \"thu nhập bình quân\"\n> Năm 2025, thu nhập bình quân đầu người của Việt Nam là 6,0 triệu đồng mỗi tháng. Cùng năm, nhóm 20% thu nhập cao nhất đạt 11,8 triệu đồng, còn nhóm 20% thấp nhất đạt 2,1 triệu đồng, chênh nhau 5,6 lần.\n> Con số 6,0 triệu vì thế không cho biết một người \"ở giữa\" kiếm được bao nhiêu. Muốn biết điều đó, bạn cần trung vị.\n> Nguồn: [Cục Thống kê, Kết quả Khảo sát mức sống dân cư 2025](https://www.nso.gov.vn/wp-content/uploads/2026/07/Thong-cao-bao-chi-ksms2025.pdf).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Tìm trung vị mà chưa sắp xếp dữ liệu.** Đề thi thường cố ý cho dãy số lộn xộn.\n> **Lấy trung bình của các trung bình** khi các nhóm có quy mô khác nhau. Hãy dùng trọng số như Ví dụ 1.\n> **Nhầm mode với tần số.** Ở Ví dụ 2, mode là 45 đơn, không phải \"2 lần\".\n\n## Tự kiểm tra trước khi sang bài sau\n\nThời gian chờ (phút) của 5 khách là: 7, 3, 25, 4, 6. Hãy tìm trung bình và trung vị, rồi cho biết con số nào mô tả đúng hơn trải nghiệm của một khách thông thường.\n\n*Đáp án: sắp xếp thành 3, 4, 6, 7, 25. Trung bình là 9 phút, trung vị là 6 phút. Trung vị phù hợp hơn, vì 4 trong 5 khách chờ ít hơn 9 phút.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), chương về thống kê mô tả.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i04_art2",
      "moduleId": "stat_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Phương sai, độ lệch chuẩn và hệ số biến thiên",
      "summary": "Đo mức dao động và so sánh độ ổn định của hai đơn vị vận chuyển, hai cửa hàng.",
      "contentText": "> Câu hỏi của bài: **hai đơn vị vận chuyển đều giao trung bình 24 giờ. Vì sao khách hàng khen một bên và phàn nàn bên kia?**\n\nHọc xong bài này, bạn tính được khoảng biến thiên, phương sai, độ lệch chuẩn và hệ số biến thiên, đồng thời dùng chúng để so sánh mức ổn định *(CLO1, CLO3, CLO4)*.\n\n## 1. Vì sao chỉ có trung bình là chưa đủ\n\nTrung bình cho biết dữ liệu nằm **quanh đâu**. Các đại lượng phân tán cho biết dữ liệu nằm **gần hay xa** mức đó. Trong kinh doanh, phân tán thường chính là rủi ro: giao hàng lúc sớm lúc trễ, doanh thu lúc cao lúc thấp.\n\n## 2. Khoảng biến thiên (*Range*)\n\n$$R = x_{\\max} - x_{\\min}$$\n\nKhoảng biến thiên rất dễ tính nhưng chỉ dựa vào hai giá trị ở hai đầu, nên một ngoại lai là đủ làm nó phóng đại. Hãy dùng nó để nhìn nhanh, không dùng để kết luận.\n\n## 3. Phương sai và độ lệch chuẩn\n\nÝ tưởng là đo xem mỗi giá trị cách trung bình bao xa rồi tổng hợp lại. Nếu cộng thẳng các độ lệch $(x_i - \\bar{x})$, kết quả luôn bằng 0 vì phần dương và phần âm triệt tiêu nhau. Vì vậy ta bình phương trước khi cộng.\n\n**Phương sai mẫu:**\n\n$$s^2 = \\frac{\\sum_{i=1}^{n}(x_i - \\bar{x})^2}{n-1}$$\n\n**Độ lệch chuẩn mẫu:**\n\n$$s = \\sqrt{s^2}$$\n\nPhương sai có đơn vị bình phương (giờ², đồng²) nên khó diễn giải. Lấy căn bậc hai đưa kết quả về đúng đơn vị ban đầu, vì thế báo cáo kinh doanh thường dùng độ lệch chuẩn.\n\n### Vì sao chia cho n − 1?\n\nTa tính độ lệch so với $\\bar{x}$, một con số lấy từ chính mẫu đó, nên các độ lệch thường nhỏ hơn so với khi tính từ $\\mu$ thật. Chia cho $n - 1$ bù lại phần bị thấp này. Nếu có dữ liệu của **toàn bộ** tổng thể, bạn chia cho $N$.\n\n| | Mẫu | Tổng thể |\n| :--- | :--- | :--- |\n| Trung bình | $\\bar{x}$ | $\\mu$ |\n| Phương sai | $s^2$, chia cho $n-1$ | $\\sigma^2$, chia cho $N$ |\n| Excel: phương sai | `=VAR.S()` | `=VAR.P()` |\n| Excel: độ lệch chuẩn | `=STDEV.S()` | `=STDEV.P()` |\n\n> [!EXAMPLE] Ví dụ 1: Hai đơn vị vận chuyển cùng trung bình 24 giờ\n> Thời gian giao 5 đơn của hãng A (giờ): 22, 24, 24, 25, 25. Của hãng B: 12, 18, 24, 30, 36.\n> **Bước 1, trung bình:** cả hai hãng đều có tổng 120 giờ, nên $\\bar{x} = 120/5 = 24$ giờ.\n> **Bước 2, tổng bình phương độ lệch của A:** $(-2)^2 + 0^2 + 0^2 + 1^2 + 1^2 = 6$.\n> **Bước 3, tổng bình phương độ lệch của B:** $(-12)^2 + (-6)^2 + 0^2 + 6^2 + 12^2 = 360$.\n> **Bước 4, phương sai:** $s_A^2 = 6/4 = 1{,}5$ và $s_B^2 = 360/4 = 90$.\n> **Bước 5, độ lệch chuẩn:** $s_A = \\sqrt{1{,}5} \\approx 1{,}22$ giờ và $s_B = \\sqrt{90} \\approx 9{,}49$ giờ.\n> **Kết luận:** hãng A gần như luôn đúng hẹn. Hãng B có đơn 12 giờ, có đơn 36 giờ, nên shop không thể hứa chắc với khách. Trong mẫu này, A đáng tin cậy hơn dù trung bình bằng nhau.\n\nMỗi hãng ở đây chỉ có 5 đơn, đủ để luyện công thức nhưng chưa đủ để ký hợp đồng. Chương 5 sẽ chỉ cách tính cỡ mẫu cần thiết.\n\n## 4. Hệ số biến thiên (*Coefficient of Variation*)\n\nĐộ lệch chuẩn 2 triệu đồng là lớn hay nhỏ? Câu trả lời phụ thuộc vào mức trung bình. **Hệ số biến thiên** so sánh độ lệch chuẩn với chính trung bình của nó:\n\n$$CV = \\frac{s}{\\bar{x}} \\times 100\\%$$\n\nVì $CV$ không có đơn vị, bạn có thể so sánh hai tập dữ liệu khác đơn vị đo hoặc khác xa nhau về quy mô.\n\n> [!EXAMPLE] Ví dụ 2: Cửa hàng nào có doanh thu ổn định hơn?\n> Cửa hàng 1 có doanh thu trung bình 20 triệu đồng mỗi ngày, độ lệch chuẩn 4 triệu. Cửa hàng 2 có doanh thu trung bình 5 triệu đồng, độ lệch chuẩn 2 triệu.\n> **Nếu chỉ nhìn độ lệch chuẩn:** cửa hàng 2 có vẻ ổn định hơn, vì 2 triệu nhỏ hơn 4 triệu.\n> **Tính hệ số biến thiên:** $CV_1 = 4/20 = 20\\%$ và $CV_2 = 2/5 = 40\\%$.\n> **Kết luận:** so với quy mô của mình, doanh thu cửa hàng 2 dao động mạnh gấp đôi. Khi lập kế hoạch tiền mặt, cửa hàng 2 cần khoản dự phòng lớn hơn tính theo tỷ lệ doanh thu.\n\nKhông nên dùng $CV$ khi trung bình gần bằng 0 hoặc khi dữ liệu có cả số âm, chẳng hạn lợi nhuận lúc lãi lúc lỗ. Khi đó mẫu số quá nhỏ hoặc đổi dấu, và kết quả mất ý nghĩa.\n\n## 5. Chọn đại lượng nào?\n\n| Mục đích | Nên dùng |\n| :--- | :--- |\n| Nhìn nhanh biên độ dao động | Khoảng biến thiên |\n| Báo cáo mức dao động theo đơn vị gốc | Độ lệch chuẩn |\n| So sánh các nhóm khác đơn vị hoặc khác quy mô | Hệ số biến thiên |\n| Tính toán tiếp trong ước lượng và kiểm định | Phương sai, độ lệch chuẩn |\n\n> [!TIP] Góc nhìn Việt Nam: ổn định quan trọng không kém nhanh\n> Khi bán trên các sàn thương mại điện tử, shop thường phải cam kết thời gian xử lý và giao hàng với khách.\n> Khi chọn đơn vị vận chuyển, hãy xin dữ liệu thời gian giao của **từng đơn** thay vì chỉ một con số trung bình, rồi tự tính độ lệch chuẩn theo từng tỉnh. Hai bên có cùng trung bình vẫn có thể khác nhau rất xa về số đơn trễ hẹn.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Chia cho n thay vì n − 1.** Đề ghi \"mẫu\", \"khảo sát ngẫu nhiên\" thì chia cho $n - 1$ và dùng `STDEV.S`.\n> **Quên lấy căn bậc hai**, rồi ghi phương sai vào chỗ hỏi độ lệch chuẩn. Hãy kiểm tra đơn vị của đáp số.\n> **So sánh độ lệch chuẩn của hai nhóm khác xa nhau về quy mô.** Trường hợp này phải dùng $CV$.\n\n## Tự kiểm tra trước khi sang bài sau\n\nMột mẫu gồm 4 giá trị: 2, 4, 6, 8. Hãy tính phương sai mẫu, độ lệch chuẩn mẫu và hệ số biến thiên.\n\n*Đáp án: trung bình là 5, tổng bình phương độ lệch là 20. Phương sai mẫu bằng 20/3 ≈ 6,67; độ lệch chuẩn ≈ 2,58; hệ số biến thiên ≈ 51,6%.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), chương về thống kê mô tả.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i04_art3",
      "moduleId": "stat_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Điểm z, giá trị ngoại lai và cách viết kết luận",
      "summary": "Dùng điểm z, quy tắc 68–95–99,7 và tứ phân vị để ra quyết định và viết kết luận trung thực.",
      "contentText": "> Câu hỏi của bài: **khi đã có trung bình và độ lệch chuẩn, bạn dùng chúng để ra quyết định như thế nào?**\n\nHọc xong bài này, bạn đọc được vị trí của một giá trị trong tập dữ liệu, phát hiện ngoại lai và viết được kết luận trung thực cho báo cáo *(CLO4, CLO5)*. Đây là phần vận dụng, kết hợp hai nhóm đại lượng của Bài 4.1 và Bài 4.2.\n\n## 1. Điểm chuẩn hóa z (*z-score*)\n\n$$z = \\frac{x - \\bar{x}}{s}$$\n\nĐiểm z cho biết một giá trị cách trung bình **bao nhiêu lần độ lệch chuẩn**. Dấu dương nghĩa là cao hơn trung bình, dấu âm nghĩa là thấp hơn. Vì không có đơn vị, z giúp so sánh những thứ vốn không cùng thang đo.\n\nVí dụ, bạn được 8,0 điểm Thống kê (lớp có trung bình 7,0 và độ lệch chuẩn 1,0) và 8,5 điểm Marketing (lớp có trung bình 8,0 và độ lệch chuẩn 0,5). Cả hai môn đều có $z = +1$, tức là so với lớp, bạn đứng ở vị trí tương đương dù điểm số khác nhau.\n\n## 2. Quy tắc thực nghiệm 68–95–99,7\n\nNếu dữ liệu có dạng gần hình chuông, đối xứng:\n\n| Khoảng | Tỷ lệ dữ liệu nằm trong khoảng |\n| :--- | :--- |\n| $\\bar{x} \\pm 1s$ | Khoảng 68% |\n| $\\bar{x} \\pm 2s$ | Khoảng 95% |\n| $\\bar{x} \\pm 3s$ | Khoảng 99,7% |\n\n> [!EXAMPLE] Ví dụ 1: Nên hứa giao hàng trong bao nhiêu phút?\n> Một quán ăn ghi nhận thời gian giao có dạng gần hình chuông, trung bình 30 phút, độ lệch chuẩn 5 phút.\n> **Hứa 30 phút:** phân phối đối xứng quanh 30, nên khoảng 50% số đơn sẽ trễ hẹn.\n> **Hứa 40 phút:** đây là mức $\\bar{x} + 2s$. Khoảng 95% đơn nằm trong 20 đến 40 phút, 5% còn lại chia đều hai phía, nên chỉ khoảng 2,5% số đơn trễ hẹn.\n> **Quyết định:** nếu mỗi đơn trễ phải tặng phiếu giảm giá 20 nghìn đồng, cứ 1.000 đơn thì lời hứa 30 phút tốn khoảng $500 \\times 20 = 10\\,000$ nghìn đồng, tức 10 triệu đồng. Lời hứa 40 phút tốn khoảng $25 \\times 20 = 500$ nghìn đồng.\n> **Điều cần cân nhắc thêm:** lời hứa 40 phút có thể làm khách ngại đặt. Thống kê cho biết cái giá của từng lời hứa, còn chọn mức nào là quyết định kinh doanh.\n\n> [!NOTE] Khi dữ liệu không có hình chuông\n> Đừng áp dụng quy tắc 68–95–99,7 cho dữ liệu lệch mạnh như thu nhập hay giá trị đơn hàng. Khi đó có thể dùng bất đẳng thức Chebyshev: với **mọi** dạng phân phối, ít nhất 75% dữ liệu nằm trong phạm vi 2 độ lệch chuẩn quanh trung bình.\n\n## 3. Phát hiện giá trị ngoại lai\n\n**Cách 1, dùng điểm z.** Giá trị có $z$ lớn hơn 3 hoặc nhỏ hơn −3 thường được xem là ngoại lai.\n\n**Cách 2, dùng tứ phân vị.** $Q_1$ và $Q_3$ là hai mốc chia ra 25% dữ liệu nhỏ nhất và 25% lớn nhất. Khoảng cách giữa chúng là khoảng tứ phân vị $IQR = Q_3 - Q_1$. Giá trị nằm ngoài khoảng sau được xem là ngoại lai:\n\n$$[\\,Q_1 - 1{,}5 \\times IQR;\\; Q_3 + 1{,}5 \\times IQR\\,]$$\n\n> [!EXAMPLE] Ví dụ 2: Hai cách cho hai câu trả lời khác nhau\n> Lấy lại số đơn 10 ngày ở Bài 4.1: 42, 45, 45, 48, 50, 52, 55, 58, 60, 145. Ta đã có $\\bar{x} = 60$.\n> **Cách 1:** tổng bình phương độ lệch là 8.336, nên $s = \\sqrt{8336/9} \\approx 30{,}4$ và $z = (145 - 60)/30{,}4 \\approx 2{,}8$. Kết quả chưa vượt 3, nên cách này **bỏ sót** ngày siêu sale.\n> **Cách 2:** `=QUARTILE.INC` cho $Q_1 = 45{,}75$ và $Q_3 = 57{,}25$, nên $IQR = 11{,}5$. Ngưỡng trên là $57{,}25 + 1{,}5 \\times 11{,}5 = 74{,}5$. Vì 145 lớn hơn 74,5, ngày siêu sale **là ngoại lai**.\n> **Vì sao khác nhau:** giá trị 145 tự làm độ lệch chuẩn phình to, nên che giấu chính nó. Với mẫu nhỏ, hãy ưu tiên cách dùng tứ phân vị.\n\n## 4. Tìm thấy ngoại lai rồi thì làm gì?\n\nNgoại lai không đồng nghĩa với dữ liệu sai. Hãy tìm nguyên nhân trước khi quyết định:\n\n1. **Lỗi nhập liệu**, ví dụ gõ 450 thành 4.500: sửa theo chứng từ gốc.\n2. **Sự kiện có thật nhưng đặc biệt**, ví dụ ngày siêu sale: giữ lại, và phân tích riêng ngày thường với ngày khuyến mãi.\n3. **Không rõ nguyên nhân:** báo cáo cả hai kết quả, có và không có giá trị đó.\n\nDù chọn cách nào, bạn đều phải **ghi rõ đã loại giá trị nào và vì sao**. Âm thầm xóa số liệu để kết quả đẹp hơn là vi phạm liêm chính học thuật.\n\n## 5. Viết kết luận từ số liệu\n\nMột kết luận tốt có đủ bốn phần: mức điển hình, mức dao động, điểm bất thường và hàm ý cho quyết định. Áp dụng cho shop ở Ví dụ 2:\n\n> \"Ngày thường, shop bán khoảng 50 đơn (trung vị của 9 ngày, dao động từ 42 đến 60 đơn). Ngày siêu sale đạt 145 đơn, gần gấp ba ngày thường, nên được tách riêng. Đề xuất bố trí nhân sự đóng gói cho 60 đơn mỗi ngày và thuê thêm người vào ngày siêu sale.\"\n\nSo với câu \"Shop bán trung bình 60 đơn mỗi ngày\", đoạn trên giúp người quản lý hành động được ngay.\n\n> [!TIP] Góc nhìn Việt Nam: tách ngày siêu sale khỏi ngày thường\n> Các ngày trùng số như 9/9, 11/11, 12/12 và dịp trước Tết thường có lượng đơn khác hẳn ngày thường. Nếu gộp chung để tính trung bình rồi dùng cho kế hoạch nhập hàng, bạn dễ nhập thừa cho ngày thường mà vẫn thiếu cho ngày cao điểm.\n> Cách làm đơn giản là thêm một cột \"Loại ngày\" trong bảng dữ liệu, rồi dùng `PivotTable` tính riêng từng loại.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Quên chia đôi phần đuôi.** Ngoài khoảng 2 độ lệch chuẩn có khoảng 5%, nhưng mỗi phía chỉ khoảng 2,5%.\n> **Áp dụng quy tắc 68–95–99,7 cho dữ liệu lệch.** Hãy đọc kỹ xem đề có cho biết phân phối gần chuẩn không.\n> **Bỏ mất dấu âm của z.** Dấu âm có nghĩa: giá trị thấp hơn trung bình.\n\n## Tự kiểm tra cuối chương\n\nKhối lượng gói cà phê có dạng gần hình chuông, trung bình 500 gram, độ lệch chuẩn 4 gram. Khoảng bao nhiêu phần trăm số gói nhẹ hơn 492 gram?\n\n*Đáp án: 492 gram ứng với z = (492 − 500)/4 = −2. Ngoài khoảng 2 độ lệch chuẩn có khoảng 5%, chia đều hai phía, nên khoảng 2,5% số gói nhẹ hơn 492 gram.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), chương về thống kê mô tả.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i04_fc",
      "moduleId": "stat_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Độ tập trung & Độ phân tán (6 thẻ)",
      "summary": "6 thẻ nhớ nhanh Mean/Median/Mode, $s^2$ chia $(n-1)$, Hệ số biến thiên $CV$ và quy tắc 68–95–99.7%.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "st4_fc1",
            "front": "Khi dữ liệu có giá trị ngoại lai rất lớn (như thu nhập), nên dùng Mean hay Median để đại diện?",
            "back": "Nên dùng TRUNG VỊ (Median) vì Mean bị kéo lệch mạnh bởi ngoại lai."
          },
          {
            "id": "st4_fc2",
            "front": "Mẫu số của Phương sai MẪU ($s^2$) là $n$ hay $n - 1$?",
            "back": "Là $n - 1$ (bậc tự do, hiệu chỉnh Bessel để $s^2$ là ước lượng không chệch của $\\sigma^2$)."
          },
          {
            "id": "st4_fc3",
            "front": "Khi nào cần dùng Hệ số biến thiên ($CV = \\frac{s}{\\bar{x}} \\times 100\\%$) thay vì Độ lệch chuẩn $s$?",
            "back": "Khi so sánh độ phân tán/rủi ro của 2 tập dữ liệu có ĐƠN VỊ ĐO khác nhau hoặc GIÁ TRỊ TRUNG BÌNH chênh lệch lớn."
          },
          {
            "id": "st4_fc4",
            "front": "Quy tắc thực nghiệm (Empirical Rule) cho phân phối hình chuông (Chuẩn)?",
            "back": "Khoảng $68\\%$ dữ liệu nằm trong $\\bar{x} \\pm 1s$; $95\\%$ trong $\\bar{x} \\pm 2s$; và $99{,}7\\%$ trong $\\bar{x} \\pm 3s$."
          },
          {
            "id": "st4_fc5",
            "front": "Nếu phân phối lệch PHẢI (đuôi kéo dài về phía giá trị lớn), so sánh Mean và Median?",
            "back": "$\\text{Mean} > \\text{Median}$ (Mean bị kéo về phía đuôi dài bên phải)."
          },
          {
            "id": "st4_fc6",
            "front": "Công thức Z-score và ý nghĩa?",
            "back": "$z = \\frac{x - \\bar{x}}{s}$ — cho biết giá trị $x$ nằm cách trung bình bao nhiêu lần độ lệch chuẩn."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i04_quiz",
      "moduleId": "stat_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Đại lượng Thống kê Mô tả (8 câu • 15 phút)",
      "summary": "Phòng thi tính giờ luyện tính Mean, Median, $s^2, s, CV$ và Z-score.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 15,
        "shuffleQuestions": true,
        "questions": [
          {
            "id": "st4_q1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Thu nhập (triệu đồng) của 5 nhân viên là: 12, 106, 8, 14, 10. Trung vị của mẫu là:",
            "options": [
              {
                "id": "a",
                "text": "106 triệu đồng"
              },
              {
                "id": "c",
                "text": "12 triệu đồng"
              },
              {
                "id": "b",
                "text": "30 triệu đồng"
              },
              {
                "id": "d",
                "text": "8 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Sắp xếp tăng dần: 8, 10, 12, 14, 106. Giá trị đứng giữa là 12. Đáp án 30 là trung bình (150/5), bị kéo lên bởi giá trị 106. Đáp án 8 là số đứng giữa khi chưa sắp xếp.",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "st4_q2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Cổ phiếu A có lợi suất trung bình 10%, độ lệch chuẩn 2%. Cổ phiếu B có lợi suất trung bình 20%, độ lệch chuẩn 3%. Xét theo hệ số biến thiên, nhận định nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "A rủi ro tương đối thấp hơn, vì độ lệch chuẩn nhỏ hơn"
              },
              {
                "id": "b",
                "text": "B rủi ro tương đối thấp hơn, vì hệ số biến thiên là 15% so với 20%"
              },
              {
                "id": "d",
                "text": "Không thể so sánh vì trung bình khác nhau"
              },
              {
                "id": "c",
                "text": "Hai cổ phiếu có rủi ro tương đối như nhau"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hệ số biến thiên của A là 2/10 = 20%, của B là 3/20 = 15%. Khi trung bình khác nhau, cần so sánh bằng hệ số biến thiên thay vì độ lệch chuẩn.",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "st4_q3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Cho mẫu gồm 4 giá trị: 2, 4, 6, 8. Phương sai mẫu bằng:",
            "options": [
              {
                "id": "a",
                "text": "5,00"
              },
              {
                "id": "b",
                "text": "2,58"
              },
              {
                "id": "c",
                "text": "20,00"
              },
              {
                "id": "d",
                "text": "6,67"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Trung bình là 5, tổng bình phương độ lệch là 9 + 1 + 1 + 9 = 20. Chia cho n − 1 = 3 được 6,67. Đáp án 5,00 là do chia cho n = 4; đáp án 2,58 là độ lệch chuẩn.",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "st4_q4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Điểm thi của một lớp có trung bình 7,0 và độ lệch chuẩn 1,0. Sinh viên đạt 5,5 điểm có điểm z bằng:",
            "options": [
              {
                "id": "b",
                "text": "+1,5"
              },
              {
                "id": "c",
                "text": "−5,5"
              },
              {
                "id": "a",
                "text": "−1,5"
              },
              {
                "id": "d",
                "text": "+0,5"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "z = (5,5 − 7,0)/1,0 = −1,5. Dấu âm cho biết điểm này thấp hơn trung bình của lớp.",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "st4_q5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Trong Excel, hàm nào tính độ lệch chuẩn của một mẫu?",
            "options": [
              {
                "id": "c",
                "text": "=STDEV.S()"
              },
              {
                "id": "b",
                "text": "=VAR.S()"
              },
              {
                "id": "a",
                "text": "=STDEV.P()"
              },
              {
                "id": "d",
                "text": "=AVERAGE()"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Đuôi .S (Sample) chia cho n − 1, dùng cho mẫu. Đuôi .P (Population) chia cho N, dùng cho tổng thể. VAR.S trả về phương sai.",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "st4_q6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Với dữ liệu có dạng gần hình chuông, khoảng bao nhiêu phần trăm giá trị nằm trong phạm vi 2 độ lệch chuẩn quanh trung bình?",
            "options": [
              {
                "id": "a",
                "text": "68%"
              },
              {
                "id": "b",
                "text": "95%"
              },
              {
                "id": "c",
                "text": "99,7%"
              },
              {
                "id": "d",
                "text": "50%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Theo quy tắc thực nghiệm: khoảng 68% trong 1 độ lệch chuẩn, 95% trong 2 và 99,7% trong 3.",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "st4_q7",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Kênh A có 800 đơn, giá trị trung bình 200 nghìn đồng mỗi đơn. Kênh B có 200 đơn, giá trị trung bình 400 nghìn đồng mỗi đơn. Giá trị trung bình của toàn bộ 1.000 đơn là:",
            "options": [
              {
                "id": "a",
                "text": "240 nghìn đồng"
              },
              {
                "id": "b",
                "text": "300 nghìn đồng"
              },
              {
                "id": "c",
                "text": "280 nghìn đồng"
              },
              {
                "id": "d",
                "text": "260 nghìn đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tổng doanh thu là 800 × 200 + 200 × 400 = 240.000 nghìn đồng, chia cho 1.000 đơn được 240 nghìn đồng. Đáp án 300 là do lấy trung bình của hai số trung bình mà bỏ qua số đơn.",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "st4_q8",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Thời gian giao hàng có dạng gần hình chuông, trung bình 40 phút, độ lệch chuẩn 6 phút. Nếu quán hứa giao trong 52 phút, khoảng bao nhiêu phần trăm số đơn sẽ trễ hẹn?",
            "options": [
              {
                "id": "a",
                "text": "5%"
              },
              {
                "id": "b",
                "text": "16%"
              },
              {
                "id": "d",
                "text": "2,5%"
              },
              {
                "id": "c",
                "text": "0,15%"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "52 phút là mức cao hơn trung bình 2 độ lệch chuẩn. Ngoài khoảng 2 độ lệch chuẩn có khoảng 5%, chia đều hai phía, nên chỉ khoảng 2,5% số đơn trễ hẹn.",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 15,
      "sortOrder": 4
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=yDEvXB6ApWc",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i05_art",
      "moduleId": "stat_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Ước lượng khoảng cho trung bình",
      "summary": "Hiểu sai số chuẩn, tính khoảng tin cậy cho trung bình với phân phối z và t.",
      "contentText": "> Câu hỏi của bài: **khảo sát 100 đơn hàng được trung bình 450 nghìn đồng, con số thật của tất cả đơn hàng nằm trong khoảng nào?**\n\nHọc xong bài này, bạn tính và diễn giải được khoảng tin cậy cho trung bình tổng thể *(CLO1, CLO4)*.\n\n## 1. Ước lượng điểm và ước lượng khoảng\n\n**Ước lượng điểm** dùng một con số duy nhất: lấy $\\bar{x}$ để đoán $\\mu$. Cách này đơn giản nhưng gần như chắc chắn lệch ít nhiều, và không cho biết lệch bao nhiêu.\n\n**Ước lượng khoảng** đưa ra một khoảng giá trị kèm độ tin cậy. Dạng chung:\n\n$$\\text{Ước lượng điểm} \\pm \\text{Sai số biên}$$\n\nHãy hình dung việc đánh cá: ước lượng điểm là phóng lao, ước lượng khoảng là quăng lưới. Lưới rộng thì dễ bắt trúng, nhưng quá rộng thì kết quả không còn hữu ích.\n\n## 2. Sai số chuẩn\n\nNếu rút nhiều mẫu khác nhau, mỗi mẫu cho một $\\bar{x}$ khác nhau. Độ lệch chuẩn của các $\\bar{x}$ đó gọi là **sai số chuẩn** (*standard error*):\n\n$$SE = \\frac{\\sigma}{\\sqrt{n}}$$\n\nHai điều rút ra từ công thức này:\n\n- Dữ liệu càng dao động thì ước lượng càng kém chính xác.\n- Mẫu càng lớn càng chính xác, nhưng theo **căn bậc hai**. Muốn sai số giảm một nửa, phải tăng mẫu gấp bốn lần.\n\n**Định lý giới hạn trung tâm** cho biết: khi mẫu đủ lớn (thường lấy mốc $n \\ge 30$), $\\bar{x}$ có phân phối gần chuẩn, kể cả khi dữ liệu gốc không chuẩn. Đây là lý do các công thức dưới đây dùng được rộng rãi.\n\n## 3. Công thức cho trung bình\n\n**Khi biết** $\\sigma$ **của tổng thể:**\n\n$$\\bar{x} \\pm z_{\\alpha/2} \\times \\frac{\\sigma}{\\sqrt{n}}$$\n\n**Khi chưa biết** $\\sigma$ (gần như mọi tình huống thực tế), thay bằng $s$ và dùng phân phối $t$ với bậc tự do $df = n - 1$:\n\n$$\\bar{x} \\pm t_{\\alpha/2,\\,n-1} \\times \\frac{s}{\\sqrt{n}}$$\n\nPhân phối $t$ có hai đuôi dày hơn $z$, để bù cho việc ta phải ước lượng thêm $s$. Khi $n$ lớn, $t$ tiến gần $z$, nên nhiều sách cho phép dùng $z$ khi $n \\ge 30$.\n\n| Độ tin cậy | Giá trị z | Giá trị t khi df = 15 | Giá trị t khi df = 99 |\n| :---: | :---: | :---: | :---: |\n| 90% | 1,645 | 1,753 | 1,660 |\n| 95% | 1,960 | 2,131 | 1,984 |\n| 99% | 2,576 | 2,947 | 2,626 |\n\n> [!EXAMPLE] Ví dụ 1: Giá trị đơn hàng trung bình, mẫu lớn\n> Mẫu 100 đơn có $\\bar{x} = 450$ nghìn đồng, $s = 80$ nghìn đồng. Tìm khoảng tin cậy 95%.\n> **Bước 1, sai số chuẩn:** $80/\\sqrt{100} = 8$ nghìn đồng.\n> **Bước 2, sai số biên:** $1{,}96 \\times 8 = 15{,}68$ nghìn đồng.\n> **Bước 3, khoảng tin cậy:** từ $450 - 15{,}68 = 434{,}32$ đến $450 + 15{,}68 = 465{,}68$ nghìn đồng.\n> **Diễn giải:** với độ tin cậy 95%, giá trị đơn hàng trung bình của toàn bộ đơn nằm trong khoảng 434 đến 466 nghìn đồng.\n> **Hàm ý:** nếu shop đặt mức miễn phí vận chuyển từ 500 nghìn đồng, mức này cao hơn cận trên, nên khách sẽ phải mua thêm so với đơn thông thường. Đó đúng là mục đích của chính sách.\n\n> [!EXAMPLE] Ví dụ 2: Mẫu nhỏ phải dùng t\n> Quán cà phê đo thời gian pha của 16 ly: $\\bar{x} = 4{,}2$ phút, $s = 0{,}8$ phút. Giả sử thời gian pha có phân phối gần chuẩn.\n> **Bước 1:** $df = 16 - 1 = 15$, tra bảng được $t = 2{,}131$ ở độ tin cậy 95%.\n> **Bước 2, sai số chuẩn:** $0{,}8/\\sqrt{16} = 0{,}2$ phút.\n> **Bước 3, sai số biên:** $2{,}131 \\times 0{,}2 \\approx 0{,}43$ phút.\n> **Kết quả:** từ 3,77 đến 4,63 phút.\n> **Nếu dùng nhầm z:** sai số biên là $1{,}96 \\times 0{,}2 \\approx 0{,}39$ phút, khoảng bị hẹp hơn thực tế. Bạn sẽ tự tin quá mức.\n\nTrong Excel: `=CONFIDENCE.T(0,05; s; n)` cho sai số biên theo t; `=T.INV.2T(0,05; 15)` cho giá trị 2,131.\n\n## 4. Hiểu đúng \"độ tin cậy 95%\"\n\nNếu lặp lại việc lấy mẫu rất nhiều lần và mỗi lần lập một khoảng, thì khoảng 95% số khoảng đó sẽ chứa $\\mu$ thật. Độ tin cậy nói về **phương pháp**, không phải về một khoảng cụ thể.\n\nVì vậy có hai cách nói cần tránh:\n\n- \"95% đơn hàng có giá trị từ 434 đến 466 nghìn đồng\". Sai, vì khoảng này nói về **trung bình**, không nói về từng đơn.\n- \"Xác suất $\\mu$ nằm trong khoảng này là 95%\". Chưa chặt chẽ, vì $\\mu$ là một con số cố định, chỉ có khoảng là thay đổi theo mẫu.\n\n## Tự kiểm tra trước khi sang bài sau\n\nMẫu 64 khách có chi tiêu trung bình 200 nghìn đồng, $s = 40$ nghìn đồng. Tính khoảng tin cậy 95%, dùng $z = 1{,}96$.\n\n*Đáp án: sai số chuẩn là 40/8 = 5; sai số biên là 9,8. Khoảng tin cậy từ 190,2 đến 209,8 nghìn đồng.*",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i05_art2",
      "moduleId": "stat_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Ước lượng tỷ lệ và tính cỡ mẫu",
      "summary": "Lập khoảng tin cậy cho tỷ lệ, xác định cần khảo sát bao nhiêu người và cách đọc kết quả so sánh.",
      "contentText": "> Câu hỏi của bài: **phải khảo sát bao nhiêu người thì mới đủ?**\n\nHọc xong bài này, bạn lập được khoảng tin cậy cho tỷ lệ, tính được cỡ mẫu và giải thích được lựa chọn đó cho người khác *(CLO1, CLO3, CLO4)*.\n\n## 1. Khoảng tin cậy cho tỷ lệ\n\nRất nhiều câu hỏi kinh doanh là câu hỏi về tỷ lệ: tỷ lệ khách quay lại, tỷ lệ hài lòng, tỷ lệ chuyển đổi. Từ mẫu có $x$ người thỏa điều kiện trong $n$ người, ta có $\\hat{p} = x/n$ và:\n\n$$\\hat{p} \\pm z_{\\alpha/2} \\times \\sqrt{\\frac{\\hat{p}(1-\\hat{p})}{n}}$$\n\nCông thức dùng được khi mẫu đủ lớn: cả $n\\hat{p}$ và $n(1-\\hat{p})$ đều từ 5 trở lên. Một số sách yêu cầu từ 10 trở lên.\n\n> [!EXAMPLE] Ví dụ 1: Bao nhiêu phần trăm khách thích bao bì mới?\n> Hỏi 400 khách, có 240 người thích bao bì mới. Tìm khoảng tin cậy 95%.\n> **Bước 1:** $\\hat{p} = 240/400 = 0{,}6$. Kiểm tra: $400 \\times 0{,}6 = 240$ và $400 \\times 0{,}4 = 160$, đều đủ lớn.\n> **Bước 2, sai số chuẩn:** $\\sqrt{0{,}6 \\times 0{,}4/400} \\approx 0{,}0245$.\n> **Bước 3, sai số biên:** $1{,}96 \\times 0{,}0245 \\approx 0{,}048$, tức 4,8 điểm phần trăm.\n> **Kết quả:** từ 55,2% đến 64,8%.\n> **Quyết định:** ngay cả cận dưới cũng trên 50%, nên có cơ sở nói rằng đa số khách thích bao bì mới.\n> **Nếu chỉ hỏi 40 khách với cùng tỷ lệ 60%:** sai số biên lên tới khoảng 15,2 điểm phần trăm, khoảng tin cậy từ 44,8% đến 75,2%. Khoảng này chứa cả giá trị dưới 50%, nên chưa kết luận được.\n\n## 2. Tính cỡ mẫu cho tỷ lệ\n\nGọi $E$ là sai số biên tối đa chấp nhận được:\n\n$$n = \\frac{z_{\\alpha/2}^2 \\times p(1-p)}{E^2}$$\n\nChưa biết $p$ thì lấy ở đâu? Có ba cách: dùng nghiên cứu trước, làm khảo sát thử, hoặc dùng $p = 0{,}5$. Tích $p(1-p)$ lớn nhất khi $p = 0{,}5$, nên cách cuối luôn cho cỡ mẫu an toàn.\n\n**Luôn làm tròn lên**, vì làm tròn xuống sẽ khiến sai số vượt mức cho phép.\n\n## 3. Tính cỡ mẫu cho trung bình\n\n$$n = \\left(\\frac{z_{\\alpha/2} \\times \\sigma}{E}\\right)^2$$\n\n> [!EXAMPLE] Ví dụ 2: Lập kế hoạch cỡ mẫu và ngân sách\n> Một chuỗi cửa hàng muốn biết tỷ lệ khách hài lòng, độ tin cậy 95%, sai số tối đa 5 điểm phần trăm. Mỗi phiếu khảo sát tốn 20 nghìn đồng.\n> **Cỡ mẫu:** $n = 1{,}96^2 \\times 0{,}25/0{,}05^2 = 384{,}16$, làm tròn lên 385 người.\n> **Chi phí:** $385 \\times 20 = 7\\,700$ nghìn đồng, tức 7,7 triệu đồng.\n> **Nếu muốn sai số chỉ còn 2,5 điểm phần trăm:** $n = 1{,}96^2 \\times 0{,}25/0{,}025^2 = 1\\,536{,}64$, làm tròn lên 1.537 người, chi phí 30,74 triệu đồng.\n> **Kết luận:** sai số giảm một nửa, chi phí tăng gần bốn lần. Hãy hỏi người ra quyết định: chênh lệch 2,5 điểm phần trăm có làm thay đổi quyết định không? Nếu không, hãy dừng ở 385 người.\n> **Nhớ cộng thêm tỷ lệ không trả lời:** nếu chỉ khoảng 40% người nhận sẽ trả lời, cần gửi $385/0{,}4 \\approx 963$ lời mời.\n\n## 4. Ba yếu tố kéo giãn khoảng tin cậy\n\n| Thay đổi | Khoảng tin cậy |\n| :--- | :--- |\n| Tăng độ tin cậy từ 95% lên 99% | Rộng ra |\n| Tăng cỡ mẫu | Hẹp lại |\n| Dữ liệu dao động mạnh hơn | Rộng ra |\n\n> [!TIP] Góc nhìn Việt Nam: sai số trong thống kê chính thức\n> Cục Thống kê công bố tỷ lệ thất nghiệp trong độ tuổi lao động năm 2025 là 2,22%. Con số này được tính từ điều tra lao động việc làm trên **mẫu** hộ gia đình, không phải hỏi từng người lao động trong cả nước, nên cũng có sai số chọn mẫu.\n> Khi so sánh hai con số rất gần nhau, ví dụ 2,22% và 2,24%, đừng vội viết \"thất nghiệp tăng\". Chênh lệch có thể nhỏ hơn sai số.\n> Nguồn: [Cục Thống kê, Báo cáo kinh tế – xã hội quý IV và năm 2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Dùng 5 thay cho 0,05** khi tính cỡ mẫu tỷ lệ. Phải đổi phần trăm ra số thập phân.\n> **Làm tròn 384,16 thành 384.** Cỡ mẫu luôn làm tròn lên, đáp án là 385.\n> **Nghĩ cỡ mẫu phải bằng một tỷ lệ cố định của tổng thể**, ví dụ \"10% dân số\". Với tổng thể lớn, cỡ mẫu gần như không phụ thuộc quy mô tổng thể.\n\n## Tự kiểm tra cuối chương\n\nMuốn ước lượng thời gian giao hàng trung bình với sai số tối đa 2 phút, độ tin cậy 95%, biết $\\sigma = 12$ phút. Cần bao nhiêu đơn?\n\n*Đáp án: n = (1,96 × 12/2)² = 11,76² ≈ 138,3, làm tròn lên 139 đơn.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), chương 8 về khoảng tin cậy.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i05_fc",
      "moduleId": "stat_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Ước lượng Khoảng tin cậy (6 thẻ)",
      "summary": "6 thẻ nhớ nhanh giá trị $z_{\\alpha/2}$, khi nào dùng $Z$ vs $t$, khoảng tin cậy tỷ lệ và cỡ mẫu.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "st5_fc1",
            "front": "Giá trị tới hạn $z_{\\alpha/2}$ cho độ tin cậy 90%, 95% và 99%?",
            "back": "90%: $1{,}645$ | 95%: $1{,}96$ | 99%: $2{,}576$."
          },
          {
            "id": "st5_fc2",
            "front": "Khi ước lượng trung bình $\\mu$, khi nào phải dùng phân phối $t$ thay vì $Z$?",
            "back": "Khi CHƯA biết độ lệch chuẩn tổng thể $\\sigma$ (đặc biệt với mẫu nhỏ $n < 30$), dùng bậc tự do $df = n - 1$."
          },
          {
            "id": "st5_fc3",
            "front": "Khi tăng cỡ mẫu $n$ lên gấp 4 lần (giữ nguyên độ tin cậy), độ rộng khoảng tin cậy thay đổi thế nào?",
            "back": "Thu hẹp đi MỘT NỬA (vì sai số biên tỷ lệ nghịch với $\\sqrt{n}$)."
          },
          {
            "id": "st5_fc4",
            "front": "Khi tăng độ tin cậy từ 95% lên 99% (giữ nguyên cỡ mẫu $n$), khoảng tin cậy rộng hơn hay hẹp hơn?",
            "back": "RỘNG HƠN (vì $z_{\\alpha/2}$ tăng từ $1{,}96$ lên $2{,}576$ → đánh đổi độ chính xác lấy độ chắc chắn)."
          },
          {
            "id": "st5_fc5",
            "front": "Công thức khoảng tin cậy cho tỷ lệ tổng thể $p$?",
            "back": "$\\hat{p} \\pm z_{\\alpha/2} \\sqrt{\\frac{\\hat{p}(1 - \\hat{p})}{n}}$."
          },
          {
            "id": "st5_fc6",
            "front": "Khi tính cỡ mẫu tối thiểu $n$ cho tỷ lệ mà chưa có khảo sát thử, ta thay $\\hat{p}$ bằng bao nhiêu?",
            "back": "$\\hat{p} = 0{,}5$ (vì tích $\\hat{p}(1-\\hat{p}) = 0{,}25$ đạt cực đại, đảm bảo cỡ mẫu an toàn nhất)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i05_assign",
      "moduleId": "stat_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2 (20% — Tuần 5–9): Ước lượng Khoảng tin cậy & Kiểm định Giả thuyết Kinh doanh",
      "summary": "Nộp link bài giải hoàn chỉnh (Docs/Excel) ước lượng $\\mu, p$ và kiểm định giả thuyết 1 mẫu theo Rubric RUB002.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung và lập luận phải do bạn viết. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\nĐề bài (Đóng góp CLO1, CLO3, CLO4, CLO5):\nSử dụng bộ dữ liệu kinh doanh ở Bài tập 1 (hoặc bộ dữ liệu mẫu $n \\ge 30$ về giá trị đơn hàng / mức hài lòng khách hàng):\n1. Tính đầy đủ các đại lượng thống kê mô tả bằng Excel (`AVERAGE`, `MEDIAN`, `STDEV.S`, `CV`).\n2. Xây dựng Khoảng tin cậy 95% cho giá trị trung bình tổng thể $\\mu$ và 1 tỷ lệ tổng thể $p$ (VD: tỷ lệ khách hàng hài lòng $\\ge 4/5$).\n3. Thiết lập và thực hiện 1 bài toán Kiểm định giả thuyết 1 mẫu (nêu rõ $H_0, H_1$, chọn mức ý nghĩa $\\alpha = 5\\%$, tính giá trị kiểm định / p-value và rút ra kết luận quản trị cho doanh nghiệp).\n\n---\n📋 RUBRIC CHẤM ĐIỂM BÀI TẬP (RUB002 — theo Đề cương 075456):\n• Hình thức / trình bày (5% — 0,5đ): Rõ ràng, logic, khoa học.\n• Nội dung (95% — 9,5đ): Đảm bảo đạt 100% theo Barem điểm (đúng phương pháp, tính toán chính xác trên Excel/SPSS, diễn giải ý nghĩa kinh doanh rõ ràng).",
      "config": {
        "maxPoints": 10,
        "submissionHint": "Dán link Google Docs / Google Sheets / Google Drive (bật quyền Ai có liên kết đều xem được)...",
        "rubric": [
          {
            "criterion": "Hình thức / trình bày",
            "weightPercent": 5,
            "maxPoints": 0.5,
            "description": "Trình bày rõ ràng, logic, khoa học, bảng biểu và đồ thị có tiêu đề, đơn vị đo đầy đủ."
          },
          {
            "criterion": "Nội dung (theo Barem điểm)",
            "weightPercent": 95,
            "maxPoints": 9.5,
            "description": "Chọn đúng thang đo/công thức thống kê, tính toán chính xác bằng Excel/SPSS, diễn giải ý nghĩa hỗ trợ ra quyết định kinh doanh thuyết phục và đảm bảo trung thực dữ liệu."
          }
        ]
      },
      "estimatedMinutes": 35,
      "sortOrder": 3
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i05_quiz",
      "moduleId": "stat_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Ước lượng Tham số Tổng thể (7 câu • 12 phút)",
      "summary": "Phòng thi tính giờ luyện tính sai số biên, khoảng tin cậy $Z/t$, tỷ lệ và cỡ mẫu.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "st5_q1",
            "type": "SINGLE_CHOICE",
            "content": "Mẫu $n = 64$ khách hàng có chi tiêu trung bình $\\bar{x} = 200$ nghìn và $s = 40$ nghìn. Sai số biên ở độ tin cậy 95% ($z = 1{,}96$) là:",
            "options": [
              {
                "id": "b",
                "text": "5,0 nghìn đồng"
              },
              {
                "id": "c",
                "text": "19,6 nghìn đồng"
              },
              {
                "id": "d",
                "text": "78,4 nghìn đồng"
              },
              {
                "id": "a",
                "text": "9,8 nghìn đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$ME = 1{,}96 \\times (40 / \\sqrt{64}) = 1{,}96 \\times 5 = 9{,}8$ nghìn đồng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "st5_q2",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát $n = 400$ người tiêu dùng thấy 240 người thích bao bì mới ($\\hat{p} = 0{,}6$). Sai số chuẩn $\\sqrt{\\hat{p}(1-\\hat{p})/n}$ bằng:",
            "options": [
              {
                "id": "b",
                "text": "0,06"
              },
              {
                "id": "a",
                "text": "0,0245"
              },
              {
                "id": "c",
                "text": "0,24"
              },
              {
                "id": "d",
                "text": "0,0006"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$\\sqrt{(0{,}6 \\times 0{,}4)/400} = \\sqrt{0{,}0006} \\approx 0{,}0245$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "st5_q3",
            "type": "SINGLE_CHOICE",
            "content": "Với cùng một tập dữ liệu mẫu, khi giảm độ tin cậy từ 99% xuống 90%, khoảng tin cậy sẽ:",
            "options": [
              {
                "id": "c",
                "text": "Không đổi"
              },
              {
                "id": "d",
                "text": "Dịch chuyển tâm $\\bar{x}$"
              },
              {
                "id": "a",
                "text": "Hẹp hơn"
              },
              {
                "id": "b",
                "text": "Rộng hơn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$z_{\\alpha/2}$ giảm từ $2{,}576$ xuống $1{,}645$ làm sai số biên nhỏ đi → khoảng tin cậy hẹp hơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "st5_q4",
            "type": "SINGLE_CHOICE",
            "content": "Ước lượng trung bình tổng thể từ mẫu nhỏ $n = 16$ khi chưa biết $\\sigma$ (dữ liệu chuẩn), bậc tự do của phân phối Student-$t$ là:",
            "options": [
              {
                "id": "a",
                "text": "$df = 15$"
              },
              {
                "id": "b",
                "text": "$df = 16$"
              },
              {
                "id": "c",
                "text": "$df = 17$"
              },
              {
                "id": "d",
                "text": "$df = 4$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bậc tự do cho ước lượng 1 mẫu là $df = n - 1 = 16 - 1 = 15$.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "st5_q5",
            "type": "SINGLE_CHOICE",
            "content": "Muốn sai số biên khi ước lượng trung bình chỉ còn bằng 1/3 so với ban đầu (giữ nguyên $\\sigma$ và độ tin cậy), cỡ mẫu $n$ cần tăng lên gấp:",
            "options": [
              {
                "id": "b",
                "text": "3 lần"
              },
              {
                "id": "c",
                "text": "6 lần"
              },
              {
                "id": "d",
                "text": "1,5 lần"
              },
              {
                "id": "a",
                "text": "9 lần"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sai số biên tỷ lệ nghịch với căn bậc hai của cỡ mẫu. Muốn sai số còn 1/3 thì cỡ mẫu phải tăng 3 bình phương, tức 9 lần.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "st5_q6",
            "type": "SINGLE_CHOICE",
            "content": "Muốn ước lượng tỷ lệ khách hàng hài lòng với độ tin cậy 95% ($z = 1{,}96$), sai số biên tối đa $E = 0{,}05$ (chưa có khảo sát thử, dùng $\\hat{p} = 0{,}5$), cỡ mẫu tối thiểu $n$ là:",
            "options": [
              {
                "id": "b",
                "text": "100 người"
              },
              {
                "id": "c",
                "text": "196 người"
              },
              {
                "id": "a",
                "text": "385 người"
              },
              {
                "id": "d",
                "text": "500 người"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$n = (1{,}96^2 \\times 0{,}25) / 0{,}05^2 = 384{,}16 \\to$ làm tròn lên 385 người.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "st5_q7",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát 400 khách, khoảng tin cậy 95% cho tỷ lệ thích logo mới là từ 47% đến 57%. Công ty chỉ đổi logo nếu có bằng chứng rằng đa số khách thích logo mới. Kết luận nào phù hợp?",
            "options": [
              {
                "id": "b",
                "text": "Nên đổi, vì tỷ lệ trong mẫu là 52%, lớn hơn 50%"
              },
              {
                "id": "c",
                "text": "Nên đổi, vì cỡ mẫu 400 là lớn"
              },
              {
                "id": "d",
                "text": "Không nên đổi, vì đã chứng minh được đa số khách không thích"
              },
              {
                "id": "a",
                "text": "Chưa đủ cơ sở để đổi, vì khoảng tin cậy có chứa cả giá trị dưới 50%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ước lượng điểm là 52%, nhưng khoảng tin cậy trải từ 47% đến 57%. Tỷ lệ thật vẫn có thể dưới 50%, nên chưa đủ bằng chứng. Điều này cũng không chứng minh rằng đa số không thích.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          }
        ],
        "shuffleQuestions": true
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=bf3egy7TQ2Q",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i06_art",
      "moduleId": "stat_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Logic của kiểm định giả thuyết",
      "summary": "Đặt giả thuyết H0 và H1, hiểu hai loại sai lầm và đọc p-value đúng cách.",
      "contentText": "> Câu hỏi của bài: **hãng giao hàng cam kết 30 phút, bạn đo 36 đơn được trung bình 32 phút. Họ thất hứa thật, hay chỉ do bạn rút phải mẫu xui?**\n\nHọc xong bài này, bạn đặt đúng cặp giả thuyết, phân biệt được hai loại sai lầm và diễn giải đúng p-value *(CLO1, CLO5)*.\n\n## 1. Kiểm định giống một phiên tòa\n\nTrong phiên tòa, bị cáo được coi là vô tội cho đến khi có đủ bằng chứng. Kiểm định giả thuyết dùng đúng cách nghĩ đó.\n\n| Phiên tòa | Kiểm định thống kê |\n| :--- | :--- |\n| Mặc định: bị cáo vô tội | Giả thuyết không $H_0$ |\n| Điều bên công tố muốn chứng minh | Giả thuyết đối $H_1$ |\n| Bằng chứng | Dữ liệu mẫu |\n| Mức bằng chứng cần thiết | Mức ý nghĩa $\\alpha$ |\n| \"Có tội\" hoặc \"chưa đủ bằng chứng kết tội\" | \"Bác bỏ $H_0$\" hoặc \"chưa đủ cơ sở bác bỏ $H_0$\" |\n\nTòa không tuyên \"bị cáo hoàn toàn trong sạch\", chỉ tuyên \"chưa đủ bằng chứng\". Tương tự, ta **không bao giờ viết \"chấp nhận** $H_0$ **\" hay \"đã chứng minh** $H_0$ **đúng\"**.\n\n## 2. Đặt cặp giả thuyết\n\nBa quy tắc:\n\n1. Giả thuyết nói về **tham số tổng thể** ($\\mu$, $p$), không nói về $\\bar{x}$ hay $\\hat{p}$.\n2. Dấu bằng luôn nằm ở $H_0$.\n3. Điều muốn chứng minh đặt ở $H_1$.\n\n| Từ khóa trong đề | $H_1$ | Loại kiểm định |\n| :--- | :--- | :--- |\n| \"khác\", \"thay đổi\", \"không bằng\" | $\\mu \\ne \\mu_0$ | Hai đuôi |\n| \"lớn hơn\", \"tăng\", \"vượt\", \"lâu hơn\" | $\\mu > \\mu_0$ | Đuôi phải |\n| \"nhỏ hơn\", \"giảm\", \"chưa đạt\" | $\\mu < \\mu_0$ | Đuôi trái |\n\n> [!EXAMPLE] Ví dụ 1: Ba câu hỏi, ba cặp giả thuyết\n> **Gói cà phê ghi 500 gram, nghi ngờ máy đóng gói lệch chuẩn:** $H_0: \\mu = 500$; $H_1: \\mu \\ne 500$. Lệch hướng nào cũng có hại nên dùng hai đuôi.\n> **Hãng giao hàng cam kết trung bình không quá 30 phút, khách nghi giao chậm hơn:** $H_0: \\mu \\le 30$; $H_1: \\mu > 30$.\n> **Tỷ lệ chuyển đổi cũ là 2%, muốn biết trang mới có tốt hơn không:** $H_0: p \\le 0{,}02$; $H_1: p > 0{,}02$.\n> **Điểm chung:** hướng của $H_1$ phải được quyết định **trước khi** nhìn dữ liệu.\n\n## 3. Hai loại sai lầm\n\n| | $H_0$ thật sự đúng | $H_0$ thật sự sai |\n| :--- | :--- | :--- |\n| Bác bỏ $H_0$ | **Sai lầm loại I** (báo động giả), xác suất $\\alpha$ | Đúng, xác suất $1 - \\beta$ gọi là lực kiểm định |\n| Không bác bỏ $H_0$ | Đúng | **Sai lầm loại II** (bỏ sót), xác suất $\\beta$ |\n\nGiảm $\\alpha$ thì $\\beta$ tăng, nếu cỡ mẫu giữ nguyên. Muốn giảm cả hai, phải tăng cỡ mẫu.\n\nChọn $\\alpha$ bao nhiêu tùy vào sai lầm nào đắt hơn. Mức 5% là thông lệ. Nếu bác bỏ nhầm dẫn đến việc thay cả dây chuyền tốn hàng tỷ đồng, hãy cân nhắc mức 1%.\n\n## 4. p-value là gì\n\n**p-value** là xác suất nhận được dữ liệu \"lệch\" ít nhất như mẫu đang có, **nếu** $H_0$ **đúng**. p-value càng nhỏ, dữ liệu càng khó giải thích bằng $H_0$.\n\n- p-value không lớn hơn $\\alpha$: bác bỏ $H_0$.\n- p-value lớn hơn $\\alpha$: chưa đủ cơ sở bác bỏ $H_0$.\n\np-value **không phải** là xác suất $H_0$ đúng, và cũng không đo mức độ quan trọng của kết quả. Với mẫu rất lớn, một chênh lệch 0,1 phút cũng có thể \"có ý nghĩa thống kê\" nhưng chẳng khách nào nhận ra.\n\n> [!TIP] Góc nhìn Việt Nam: dùng số liệu công bố làm mốc so sánh\n> DataReportal ước tính tháng 10/2025 có 84,2% dân số Việt Nam dùng Internet. Nếu bạn khảo sát một địa phương và muốn biết tỷ lệ ở đó có khác cả nước không, hãy đặt $H_0: p = 0{,}842$ và $H_1: p \\ne 0{,}842$.\n> Mốc so sánh lấy từ nguồn công bố, không lấy từ chính mẫu của bạn. Và cần kiểm tra hai bên định nghĩa \"người dùng Internet\" có giống nhau không.\n> Nguồn: [DataReportal, Digital 2026: Vietnam](https://datareportal.com/reports/digital-2026-vietnam).\n\n## 5. Trung thực khi kiểm định\n\nThử 20 giả thuyết ở mức 5%, bạn thường sẽ gặp khoảng một kết quả \"có ý nghĩa\" chỉ do ngẫu nhiên. Chỉ báo cáo kết quả đó và giấu 19 kết quả còn lại gọi là **p-hacking**. Cách làm đúng: viết giả thuyết trước khi thu dữ liệu và báo cáo mọi kiểm định đã làm.\n\n## Tự kiểm tra trước khi sang bài sau\n\nDoanh nghiệp kết luận \"trang web mới giúp tăng doanh số\" và chi 500 triệu đồng để triển khai, nhưng thực tế trang mới không tốt hơn. Đây là sai lầm loại nào?\n\n*Đáp án: sai lầm loại I. Giả thuyết H0 (trang mới không tốt hơn) là đúng, nhưng đã bị bác bỏ.*",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i06_art2",
      "moduleId": "stat_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Kiểm định trung bình và tỷ lệ của một mẫu",
      "summary": "Thực hiện trọn quy trình năm bước cho trung bình và tỷ lệ, viết kết luận quản trị.",
      "contentText": "> Câu hỏi của bài: **từ dữ liệu mẫu đến một quyết định kinh doanh, cần đi qua những bước tính nào?**\n\nHọc xong bài này, bạn làm trọn được một bài kiểm định một mẫu và viết kết luận mà người quản lý hiểu được *(CLO1, CLO2, CLO4)*.\n\n## 1. Quy trình năm bước\n\n1. Đặt $H_0$ và $H_1$, chọn $\\alpha$.\n2. Chọn kiểm định phù hợp và kiểm tra điều kiện.\n3. Tính giá trị thống kê kiểm định.\n4. So sánh với giá trị tới hạn, hoặc so p-value với $\\alpha$.\n5. Viết kết luận bằng ngôn ngữ của câu hỏi ban đầu.\n\n## 2. Chọn công thức\n\n**Trung bình, biết** $\\sigma$ **hoặc mẫu lớn:**\n\n$$z = \\frac{\\bar{x} - \\mu_0}{\\sigma/\\sqrt{n}}$$\n\n**Trung bình, chưa biết** $\\sigma$ **và mẫu nhỏ**, bậc tự do $n - 1$:\n\n$$t = \\frac{\\bar{x} - \\mu_0}{s/\\sqrt{n}}$$\n\n**Tỷ lệ:**\n\n$$z = \\frac{\\hat{p} - p_0}{\\sqrt{p_0(1-p_0)/n}}$$\n\nTử số luôn là \"mẫu lệch khỏi mốc bao nhiêu\". Mẫu số là sai số chuẩn. Vì vậy, z hay t cho biết mẫu lệch khỏi mốc **bao nhiêu lần sai số chuẩn**.\n\n| Mức ý nghĩa | Hai đuôi | Một đuôi |\n| :---: | :---: | :---: |\n| 10% | 1,645 | 1,282 |\n| 5% | 1,960 | 1,645 |\n| 1% | 2,576 | 2,326 |\n\n> [!EXAMPLE] Ví dụ 1: Hãng giao hàng có giữ lời hứa 30 phút?\n> Mẫu 36 đơn có $\\bar{x} = 32$ phút, $s = 6$ phút. Chọn $\\alpha = 5\\%$.\n> **Bước 1:** $H_0: \\mu \\le 30$; $H_1: \\mu > 30$, kiểm định đuôi phải.\n> **Bước 2:** $n = 36$, từ 30 trở lên, dùng z gần đúng.\n> **Bước 3:** $z = (32 - 30)/(6/\\sqrt{36}) = 2/1 = 2{,}0$.\n> **Bước 4:** giá trị tới hạn là 1,645. Vì 2,0 lớn hơn 1,645, bác bỏ $H_0$. p-value khoảng 0,023, nhỏ hơn 0,05, cho cùng kết luận.\n> **Bước 5:** ở mức ý nghĩa 5%, có đủ bằng chứng cho thấy thời gian giao trung bình dài hơn 30 phút.\n> **Hàm ý:** chênh lệch ước tính khoảng 2 phút. Trước khi đổi hãng, hãy xem 2 phút có khiến khách khó chịu không, và kiểm tra tỷ lệ đơn trễ nhiều.\n\n## 3. Kiểm định tỷ lệ\n\n> [!EXAMPLE] Ví dụ 2: Tỷ lệ lỗi có vượt mức cho phép?\n> Nhà cung cấp cam kết tỷ lệ lỗi không quá 5%. Kiểm tra 400 sản phẩm, có 28 sản phẩm lỗi. Chọn $\\alpha = 5\\%$.\n> **Bước 1:** $H_0: p \\le 0{,}05$; $H_1: p > 0{,}05$, đuôi phải.\n> **Bước 2:** $400 \\times 0{,}05 = 20$ và $400 \\times 0{,}95 = 380$, đều đủ lớn để dùng z.\n> **Bước 3:** $\\hat{p} = 28/400 = 0{,}07$. Sai số chuẩn $\\sqrt{0{,}05 \\times 0{,}95/400} \\approx 0{,}0109$. Vậy $z = 0{,}02/0{,}0109 \\approx 1{,}84$.\n> **Bước 4:** 1,84 lớn hơn 1,645, bác bỏ $H_0$. p-value khoảng 0,033.\n> **Bước 5:** có đủ bằng chứng cho thấy tỷ lệ lỗi vượt 5%, có cơ sở yêu cầu nhà cung cấp giải trình.\n> **Nếu câu hỏi là \"tỷ lệ lỗi có khác 5% không\":** kiểm định hai đuôi có giá trị tới hạn 1,96. Khi đó 1,84 chưa vượt, nên chưa đủ cơ sở bác bỏ. Cùng dữ liệu, câu hỏi khác nhau cho kết luận khác nhau. Vì thế phải chốt giả thuyết trước khi xem số liệu.\n\n## 4. Mẫu nhỏ và kiểm định t\n\nMáy đóng gói được cài ở mức 500 gram. Cân 16 gói được $\\bar{x} = 497$ gram, $s = 5$ gram. Với $H_1: \\mu \\ne 500$ và $\\alpha = 5\\%$:\n\n$$t = \\frac{497 - 500}{5/\\sqrt{16}} = \\frac{-3}{1{,}25} = -2{,}4$$\n\nBậc tự do là 15, giá trị tới hạn hai đuôi là 2,131. Giá trị tuyệt đối 2,4 lớn hơn 2,131, nên bác bỏ $H_0$: máy đang đóng lệch mức cài đặt. Kiểm định này cần giả định khối lượng có phân phối gần chuẩn.\n\n## 5. Liên hệ với khoảng tin cậy\n\nKiểm định hai đuôi ở mức 5% và khoảng tin cậy 95% cho trung bình luôn nói cùng một điều: nếu $\\mu_0$ **nằm ngoài** khoảng tin cậy thì bác bỏ $H_0$. Với ví dụ gói hàng, khoảng tin cậy là $497 \\pm 2{,}131 \\times 1{,}25$, từ 494,3 đến 499,7 gram, không chứa 500.\n\nHãy báo cáo cả hai: kiểm định cho biết **có** khác biệt hay không, khoảng tin cậy cho biết khác biệt **lớn cỡ nào**.\n\n## 6. Viết kết luận\n\n> \"Với mẫu 400 sản phẩm, tỷ lệ lỗi là 7%, cao hơn mức cam kết 5% (z = 1,84; p = 0,033). Đề nghị tạm giữ lô hàng tiếp theo để kiểm tra 100% và yêu cầu nhà cung cấp báo cáo nguyên nhân.\"\n\nCâu trên có đủ: cỡ mẫu, kết quả, mốc so sánh, bằng chứng thống kê và hành động đề xuất.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Dùng** $\\hat{p}$ **trong mẫu số khi kiểm định tỷ lệ.** Phải dùng $p_0$, vì ta đang giả sử $H_0$ đúng. Khoảng tin cậy thì mới dùng $\\hat{p}$.\n> **Lấy nhầm giá trị tới hạn** 1,96 cho kiểm định một đuôi. Một đuôi ở mức 5% là 1,645.\n> **Viết \"chấp nhận H0\".** Cách viết đúng là \"chưa đủ cơ sở bác bỏ H0\".\n\n## Tự kiểm tra cuối chương\n\nMẫu 49 khách có $\\bar{x} = 104$, $s = 14$. Kiểm định $H_0: \\mu = 100$ với $H_1: \\mu \\ne 100$ ở mức 5%.\n\n*Đáp án: z = (104 − 100)/(14/7) = 2,0. Vì 2,0 lớn hơn 1,96, bác bỏ H0: trung bình khác 100. Khoảng cách tới ngưỡng rất nhỏ, nên hãy nêu cả p-value (khoảng 0,046) khi báo cáo.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), chương 9 về kiểm định một mẫu.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 1
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i06_fc",
      "moduleId": "stat_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Kiểm định Giả thuyết & p-value (6 thẻ)",
      "summary": "6 thẻ nhớ nhanh $H_0/H_1$, sai lầm loại I/II, quy tắc p-value và công thức $Z/t$.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "st6_fc1",
            "front": "Dấu bằng ($=$) luôn nằm ở giả thuyết $H_0$ hay $H_1$?",
            "back": "Luôn nằm ở giả thuyết không $H_0$ ($=, \\le, \\ge$); còn $H_1$ chứa $\\ne, >, <$."
          },
          {
            "id": "st6_fc2",
            "front": "Quy tắc ra quyết định bằng p-value là gì?",
            "back": "Nếu $\\text{p-value} \\le \\alpha$ → BÁC BỎ $H_0$. Nếu $\\text{p-value} > \\alpha$ → Chưa đủ cơ sở bác bỏ $H_0$."
          },
          {
            "id": "st6_fc3",
            "front": "Sai lầm loại I ($\\alpha$) là gì?",
            "back": "Bác bỏ $H_0$ trong khi thực tế $H_0$ ĐÚNG (báo động giả / dương tính giả)."
          },
          {
            "id": "st6_fc4",
            "front": "Sai lầm loại II ($\\beta$) là gì?",
            "back": "Không bác bỏ $H_0$ trong khi thực tế $H_0$ SAI (bỏ sót phát hiện / âm tính giả)."
          },
          {
            "id": "st6_fc5",
            "front": "Kiểm định 2 đuôi ở mức ý nghĩa $\\alpha = 5\\%$ có giá trị tới hạn $z_{\\alpha/2}$ là bao nhiêu?",
            "back": "$\\pm 1{,}96$ (bác bỏ $H_0$ khi $|Z| > 1{,}96$)."
          },
          {
            "id": "st6_fc6",
            "front": "Trong kiểm định tỷ lệ 1 mẫu, mẫu số của $Z$ dùng $\\hat{p}$ hay $p_0$?",
            "back": "Dùng $p_0$ (giá trị dưới giả thuyết $H_0$): $Z = \\frac{\\hat{p} - p_0}{\\sqrt{p_0(1-p_0)/n}}$."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i06_essay",
      "moduleId": "stat_m06",
      "itemType": "ASSIGNMENT",
      "title": "Đề tự luận ôn thi cuối kỳ (90 phút, theo hình thức thi của đề cương)",
      "summary": "Bài tự luận bốn câu bao phủ mô tả dữ liệu, ước lượng, kiểm định và tính trung thực khi báo cáo.",
      "contentText": "> **Mức dùng AI: AI-0 (không dùng AI).** Bạn tự làm toàn bộ bài. Nếu bị nghi ngờ, bạn cần giải thích được từng bước trong bài nộp.\n\n## Đề tự luận ôn thi cuối kỳ (90 phút • Đóng góp CLO1, CLO2, CLO3, CLO4, CLO5)\n\nĐề cương quy định thi cuối kỳ bằng **tự luận**. Đề này giúp bạn tập viết lời giải đầy đủ. Hãy đặt đồng hồ 90 phút, được dùng máy tính tay và bảng phân phối, không dùng phần mềm. Dữ liệu trong đề là giả định.\n\n**Tình huống:** một chuỗi quà lưu niệm chọn ngẫu nhiên 10 hóa đơn trong tuần, giá trị (nghìn đồng): 120, 150, 180, 160, 140, 200, 170, 150, 130, 400.\n\n**Câu 1 (3 điểm).**\n- Nêu thang đo của: giá trị hóa đơn, hình thức thanh toán, mức hài lòng từ 1 đến 5.\n- Tính trung bình, trung vị, độ lệch chuẩn mẫu của giá trị hóa đơn.\n- Hóa đơn 400 ảnh hưởng thế nào đến ba con số trên? Nên dùng con số nào để mô tả \"hóa đơn điển hình\"?\n\n**Câu 2 (2,5 điểm).** Một mẫu khác gồm 64 hóa đơn có trung bình 172 và độ lệch chuẩn 40 nghìn đồng.\n- Lập khoảng tin cậy 95% cho giá trị trung bình của mọi hóa đơn.\n- Giải thích khoảng này bằng lời cho chủ cửa hàng, không dùng thuật ngữ.\n\n**Câu 3 (3 điểm).** Quản lý nói giá trị hóa đơn trung bình của chuỗi là 160 nghìn đồng. Dùng mẫu ở câu 2, mức ý nghĩa 5%:\n- Viết giả thuyết không và đối thuyết hai phía.\n- Tính giá trị kiểm định, kết luận.\n- Nêu sai lầm loại I trong tình huống này bằng lời.\n\n**Câu 4 (1,5 điểm).** Quản lý đề nghị bỏ các hóa đơn dưới 150 nghìn đồng khỏi mẫu \"để báo cáo đẹp hơn\". Bạn trả lời thế nào? Nêu ảnh hưởng đến kết quả và cách báo cáo trung thực.\n\n## Yêu cầu bài nộp\n\nGhi công thức, thay số, kết quả kèm đơn vị và **một câu kết luận** cho mỗi ý. Nộp ảnh chụp bài viết tay hoặc Google Docs ở chế độ ai có liên kết đều xem được.",
      "config": {
        "maxPoints": 10,
        "submissionHint": "Dán link Google Docs / Google Sheets / Google Drive (bật quyền Ai có liên kết đều xem được)...",
        "rubric": [
          {
            "criterion": "Hình thức / trình bày",
            "weightPercent": 5,
            "maxPoints": 0.5,
            "description": "Trình bày rõ ràng, logic, khoa học, bảng biểu và đồ thị có tiêu đề, đơn vị đo đầy đủ."
          },
          {
            "criterion": "Nội dung (theo Barem điểm)",
            "weightPercent": 95,
            "maxPoints": 9.5,
            "description": "Chọn đúng thang đo/công thức thống kê, tính toán chính xác bằng Excel/SPSS, diễn giải ý nghĩa hỗ trợ ra quyết định kinh doanh thuyết phục và đảm bảo trung thực dữ liệu."
          }
        ]
      },
      "estimatedMinutes": 90,
      "sortOrder": 3
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i06_quiz",
      "moduleId": "stat_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Kiểm định giả thuyết (6 câu • 10 phút)",
      "summary": "Kiểm tra cách đặt giả thuyết, hai loại sai lầm, p-value và kiểm định một mẫu.",
      "contentText": "",
      "config": {
        "questions": [
          {
            "id": "st6_q1",
            "type": "SINGLE_CHOICE",
            "content": "Trong kiểm định giả thuyết, dấu bằng luôn nằm ở đâu?",
            "options": [
              {
                "id": "c",
                "text": "Cả $H_0$ và $H_1$"
              },
              {
                "id": "a",
                "text": "Giả thuyết không $H_0$"
              },
              {
                "id": "b",
                "text": "Giả thuyết đối $H_1$"
              },
              {
                "id": "d",
                "text": "Tùy vào mức ý nghĩa đã chọn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giả thuyết không thể hiện trạng thái mặc định và luôn chứa dấu bằng, có thể là bằng, không lớn hơn hoặc không nhỏ hơn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "st6_q2",
            "type": "SINGLE_CHOICE",
            "content": "p-value bằng 0,03 có nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Nếu $H_0$ đúng, xác suất gặp dữ liệu lệch ít nhất như mẫu này là 3%"
              },
              {
                "id": "b",
                "text": "Xác suất $H_0$ đúng là 3%"
              },
              {
                "id": "d",
                "text": "Mức chênh lệch so với mốc là 3%"
              },
              {
                "id": "c",
                "text": "Xác suất $H_1$ đúng là 97%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "p-value được tính với giả định $H_0$ đúng. Đây không phải là xác suất của bản thân giả thuyết, cũng không đo độ lớn của chênh lệch.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "st6_q3",
            "type": "SINGLE_CHOICE",
            "content": "Nhà máy có tỷ lệ lỗi thật là 8%, vượt mức cho phép 5%. Kiểm định cho kết quả \"chưa đủ cơ sở bác bỏ $H_0: p \\le 0{,}05$\". Điều gì đã xảy ra?",
            "options": [
              {
                "id": "d",
                "text": "Mức ý nghĩa đã bị đặt quá cao"
              },
              {
                "id": "a",
                "text": "Sai lầm loại II"
              },
              {
                "id": "b",
                "text": "Sai lầm loại I"
              },
              {
                "id": "c",
                "text": "Không có sai lầm nào"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$H_0$ thật sự sai nhưng không bị bác bỏ, tức là đã bỏ sót. Đó là sai lầm loại II.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "st6_q4",
            "type": "SINGLE_CHOICE",
            "content": "Trang web cũ có thời gian xem trung bình 120 giây. Trang mới được đo trên 64 lượt xem: trung bình 126 giây, độ lệch chuẩn 32 giây. Kiểm định đuôi phải ở mức 5% (giá trị tới hạn 1,645) cho kết luận nào?",
            "options": [
              {
                "id": "b",
                "text": "$z = 1{,}5$, kết luận thời gian xem đã tăng"
              },
              {
                "id": "c",
                "text": "$z = 6$, kết luận thời gian xem đã tăng"
              },
              {
                "id": "a",
                "text": "$z = 1{,}5$, chưa đủ cơ sở kết luận thời gian xem tăng"
              },
              {
                "id": "d",
                "text": "$z = 0{,}19$, chưa đủ cơ sở kết luận thời gian xem tăng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sai số chuẩn là 32/8 = 4 giây, nên z = 6/4 = 1,5, nhỏ hơn 1,645. Đáp án 0,19 là do quên chia cho căn bậc hai của n.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "st6_q5",
            "type": "SINGLE_CHOICE",
            "content": "Nhà cung cấp cam kết ít nhất 90% đơn giao đúng hẹn. Kiểm tra 100 đơn, có 84 đơn đúng hẹn. Kiểm định đuôi trái ở mức 5% (giá trị tới hạn −1,645) cho kết quả nào?",
            "options": [
              {
                "id": "b",
                "text": "$z = -1{,}64$, chưa đủ bằng chứng"
              },
              {
                "id": "c",
                "text": "$z = -0{,}06$, chưa đủ bằng chứng"
              },
              {
                "id": "d",
                "text": "$z = 2{,}0$, tỷ lệ đúng hẹn cao hơn cam kết"
              },
              {
                "id": "a",
                "text": "$z = -2{,}0$, có đủ bằng chứng tỷ lệ đúng hẹn thấp hơn 90%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sai số chuẩn dùng giá trị theo giả thuyết: căn bậc hai của 0,9 × 0,1/100 là 0,03. Vậy z = −0,06/0,03 = −2,0. Đáp án −1,64 là do dùng nhầm tỷ lệ của mẫu trong mẫu số.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "st6_q6",
            "type": "SINGLE_CHOICE",
            "content": "Một nhóm thử 20 kiểm định ở mức 5%, chỉ có một kiểm định cho p-value nhỏ hơn 0,05. Cách báo cáo nào trung thực?",
            "options": [
              {
                "id": "a",
                "text": "Báo cáo đủ 20 kiểm định và nêu khả năng kết quả này do ngẫu nhiên"
              },
              {
                "id": "c",
                "text": "Đổi mức ý nghĩa thành 10% để có thêm kết quả"
              },
              {
                "id": "d",
                "text": "Loại bớt quan sát cho đến khi có thêm kiểm định đạt ý nghĩa"
              },
              {
                "id": "b",
                "text": "Chỉ báo cáo kiểm định có ý nghĩa"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Với 20 kiểm định ở mức 5%, việc gặp khoảng một kết quả có ý nghĩa do ngẫu nhiên là bình thường. Giấu các kiểm định còn lại là p-hacking.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          }
        ],
        "passPercent": 70,
        "timeLimitMinutes": 10,
        "shuffleQuestions": true
      },
      "estimatedMinutes": 15,
      "sortOrder": 4
    },
    {
      "classId": "pub_stat_075456",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i06_final",
      "moduleId": "stat_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (16 câu bao phủ 6 Chương • 20 phút • 60%)",
      "summary": "Phòng thi tính giờ tổng hợp chuẩn Đề cương Thống kê Kinh doanh 075456.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "timeLimitMinutes": 20,
        "shuffleQuestions": true,
        "questions": [
          {
            "id": "stf_1",
            "type": "SINGLE_CHOICE",
            "content": "[C1] Biến \"Thương hiệu điện thoại đang sử dụng (Apple, Samsung, Xiaomi...)\" thuộc thang đo nào?",
            "options": [
              {
                "id": "c",
                "text": "Khoảng (Interval)"
              },
              {
                "id": "a",
                "text": "Định danh (Nominal)"
              },
              {
                "id": "d",
                "text": "Tỷ lệ (Ratio)"
              },
              {
                "id": "b",
                "text": "Thứ bậc (Ordinal)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chỉ phân loại theo tên gọi không có thứ tự hơn kém → thang đo Định danh.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "stf_2",
            "type": "SINGLE_CHOICE",
            "content": "[C2] Một chuỗi siêu thị có 50 chi nhánh toàn quốc; nhóm nghiên cứu chọn ngẫu nhiên 5 chi nhánh rồi phỏng vấn TOÀN BỘ nhân viên tại 5 chi nhánh đó. Đây là chọn mẫu:",
            "options": [
              {
                "id": "b",
                "text": "Chọn mẫu phân tầng (Stratified sampling)"
              },
              {
                "id": "d",
                "text": "Chọn mẫu thuận tiện"
              },
              {
                "id": "a",
                "text": "Chọn mẫu theo cụm (Cluster sampling)"
              },
              {
                "id": "c",
                "text": "Chọn mẫu hệ thống"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mỗi chi nhánh là 1 cụm; chọn ngẫu nhiên một vài cụm rồi điều tra toàn bộ bên trong là Cluster sampling.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "stf_3",
            "type": "SINGLE_CHOICE",
            "content": "[C3] Với tập dữ liệu $n = 64$ quan sát, số tổ $k$ gợi ý theo quy tắc Sturges ($1 + 3{,}322\\log_{10}n$) gần nhất với:",
            "options": [
              {
                "id": "a",
                "text": "7 tổ"
              },
              {
                "id": "b",
                "text": "3 tổ"
              },
              {
                "id": "c",
                "text": "15 tổ"
              },
              {
                "id": "d",
                "text": "20 tổ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$k \\approx 1 + 3{,}322 \\times 1{,}806 = 7$ tổ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "stf_4",
            "type": "SINGLE_CHOICE",
            "content": "[C4] Khi tập dữ liệu có phân phối lệch phải mạnh (nhiều giá trị cực lớn ở đuôi phải), mối quan hệ giữa Mean và Median thường là:",
            "options": [
              {
                "id": "b",
                "text": "$\\text{Mean} < \\text{Median}$"
              },
              {
                "id": "c",
                "text": "$\\text{Mean} = \\text{Median}$"
              },
              {
                "id": "d",
                "text": "$\\text{Mean} = 0$"
              },
              {
                "id": "a",
                "text": "$\\text{Mean} > \\text{Median}$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Các giá trị cực lớn ở bên phải kéo trung bình cộng (Mean) lên cao hơn Trung vị (Median).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "stf_5",
            "type": "SINGLE_CHOICE",
            "content": "[C4] Một tập dữ liệu có trung bình $\\bar{x} = 50$ và độ lệch chuẩn $s = 10$. Hệ số biến thiên $CV$ bằng:",
            "options": [
              {
                "id": "a",
                "text": "20%"
              },
              {
                "id": "b",
                "text": "5%"
              },
              {
                "id": "c",
                "text": "500%"
              },
              {
                "id": "d",
                "text": "10%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$CV = (10 / 50) \\times 100\\% = 20\\%$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "stf_6",
            "type": "SINGLE_CHOICE",
            "content": "[C5] Khoảng tin cậy 95% cho chi tiêu trung bình tháng của khách hàng là $[3{,}2 ; 3{,}8]$ triệu đồng. Giá trị ước lượng điểm $\\bar{x}$ và sai số biên $ME$ lần lượt là:",
            "options": [
              {
                "id": "b",
                "text": "$\\bar{x} = 3{,}5$ triệu và $ME = 0{,}6$ triệu"
              },
              {
                "id": "a",
                "text": "$\\bar{x} = 3{,}5$ triệu và $ME = 0{,}3$ triệu"
              },
              {
                "id": "c",
                "text": "$\\bar{x} = 3{,}2$ triệu và $ME = 0{,}6$ triệu"
              },
              {
                "id": "d",
                "text": "$\\bar{x} = 3{,}8$ triệu và $ME = 0{,}3$ triệu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$\\bar{x} = (3{,}2 + 3{,}8)/2 = 3{,}5$; $ME = (3{,}8 - 3{,}2)/2 = 0{,}3$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "stf_7",
            "type": "SINGLE_CHOICE",
            "content": "[C5] Để ước lượng trung bình tổng thể từ mẫu $n = 25$ (chưa biết $\\sigma$, tổng thể phân phối chuẩn), ta sử dụng phân phối nào?",
            "options": [
              {
                "id": "d",
                "text": "Phân phối nhị thức"
              },
              {
                "id": "b",
                "text": "Phân phối chuẩn tắc $Z$"
              },
              {
                "id": "c",
                "text": "Phân phối Student-$t$ với $df = 25$"
              },
              {
                "id": "a",
                "text": "Phân phối Student-$t$ với $df = 24$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mẫu nhỏ chưa biết $\\sigma$ phải dùng phân phối $t$ với bậc tự do $df = n - 1 = 24$.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "stf_8",
            "type": "SINGLE_CHOICE",
            "content": "[C6] Trong kiểm định giả thuyết, nếu tính được $\\text{p-value} = 0{,}018$ và mức ý nghĩa $\\alpha = 0{,}05$, kết luận đúng là:",
            "options": [
              {
                "id": "b",
                "text": "Chưa đủ cơ sở bác bỏ $H_0$"
              },
              {
                "id": "c",
                "text": "Chứng minh được $H_0$ hoàn toàn đúng"
              },
              {
                "id": "a",
                "text": "Bác bỏ $H_0$ ở mức ý nghĩa 5%"
              },
              {
                "id": "d",
                "text": "Phải tăng $\\alpha$ lên 10%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vì $\\text{p-value} = 0{,}018 \\le \\alpha = 0{,}05$ nên ta bác bỏ $H_0$.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "stf_9",
            "type": "SINGLE_CHOICE",
            "content": "[C6] Nếu thực tế thuốc mới KHÔNG có tác dụng ($H_0$ đúng) nhưng nhóm nghiên cứu lại kết luận bác bỏ $H_0$ (cho rằng thuốc có tác dụng), họ đã mắc:",
            "options": [
              {
                "id": "b",
                "text": "Sai lầm loại II ($\\beta$)"
              },
              {
                "id": "c",
                "text": "Sai số làm tròn"
              },
              {
                "id": "a",
                "text": "Sai lầm loại I ($\\alpha$)"
              },
              {
                "id": "d",
                "text": "Không mắc sai lầm nào"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bác bỏ $H_0$ khi $H_0$ thực sự đúng là Sai lầm loại I.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "stf_10",
            "type": "SINGLE_CHOICE",
            "content": "[C6] Muốn kiểm định xem trọng lượng trung bình gói cà phê có KHÁC 500g hay không, cặp giả thuyết đúng là:",
            "options": [
              {
                "id": "b",
                "text": "$H_0: \\mu \\ne 500$ và $H_1: \\mu = 500$"
              },
              {
                "id": "a",
                "text": "$H_0: \\mu = 500$ và $H_1: \\mu \\ne 500$ (kiểm định 2 đuôi)"
              },
              {
                "id": "c",
                "text": "$H_0: \\mu = 500$ và $H_1: \\mu > 500$"
              },
              {
                "id": "d",
                "text": "$H_0: \\bar{x} = 500$ và $H_1: \\bar{x} \\ne 500$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giả thuyết luôn đặt cho tham số tổng thể $\\mu$, dấu \"=\" ở $H_0$ và từ khóa \"khác\" ứng với kiểm định 2 đuôi ($\\ne$).",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "stf_11",
            "type": "SINGLE_CHOICE",
            "content": "[C6] Kiểm định $H_0: \\mu = 100$ với mẫu $n = 49$, $\\bar{x} = 104$, $s = 14$. Giá trị thống kê kiểm định $Z$ bằng:",
            "options": [
              {
                "id": "a",
                "text": "+2,0"
              },
              {
                "id": "b",
                "text": "+4,0"
              },
              {
                "id": "c",
                "text": "+0,29"
              },
              {
                "id": "d",
                "text": "+14,0"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$Z = (104 - 100) / (14 / \\sqrt{49}) = 4 / 2 = +2{,}0$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "stf_12",
            "type": "SINGLE_CHOICE",
            "content": "[C6] Trong kiểm định tỷ lệ 1 mẫu, doanh nghiệp cho rằng tỷ lệ sản phẩm lỗi là $p_0 = 0{,}05$. Khảo sát $n = 400$ sản phẩm thấy 28 sản phẩm lỗi ($\\hat{p} = 0{,}07$). Mức ý nghĩa $\\alpha = 5\\%$ (2 đuôi, $z_{\\alpha/2} = 1{,}96$), giá trị $Z$ xấp xỉ:",
            "options": [
              {
                "id": "b",
                "text": "+2,50 (Bác bỏ $H_0$)"
              },
              {
                "id": "c",
                "text": "+0,02 (Chưa đủ cơ sở bác bỏ $H_0$)"
              },
              {
                "id": "d",
                "text": "+3,10 (Bác bỏ $H_0$)"
              },
              {
                "id": "a",
                "text": "+1,84 (Chưa đủ cơ sở bác bỏ $H_0$)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$Z = (0{,}07 - 0{,}05) / \\sqrt{(0{,}05 \\times 0{,}95)/400} = 0{,}02 / 0{,}0109 \\approx +1{,}84 < 1{,}96$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "stf_13",
            "type": "SINGLE_CHOICE",
            "content": "[C3] Số đơn hàng của một shop tăng từ 1.000 lên 1.331 sau ba năm. Tốc độ tăng bình quân mỗi năm là:",
            "options": [
              {
                "id": "b",
                "text": "11,03%"
              },
              {
                "id": "c",
                "text": "33,1%"
              },
              {
                "id": "d",
                "text": "3,31%"
              },
              {
                "id": "a",
                "text": "10%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "1.331/1.000 = 1,331, căn bậc ba của 1,331 là 1,1. Vậy bình quân tăng 10% mỗi năm. Đáp án 11,03% là do chia đều 33,1% cho 3.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "stf_14",
            "type": "SINGLE_CHOICE",
            "content": "[C3] Tỷ lệ chuyển đổi của một trang web tăng từ 2,0% lên 2,5%. Cách phát biểu nào đúng?",
            "options": [
              {
                "id": "b",
                "text": "Tăng 0,5% so với mức cũ"
              },
              {
                "id": "d",
                "text": "Tăng 5% so với mức cũ"
              },
              {
                "id": "a",
                "text": "Tăng 0,5 điểm phần trăm, tương đương tăng 25% so với mức cũ"
              },
              {
                "id": "c",
                "text": "Tăng 25 điểm phần trăm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hiệu của hai tỷ lệ là 0,5 điểm phần trăm. So với mức cũ 2,0%, mức tăng là 0,5/2,0 = 25%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "stf_15",
            "type": "SINGLE_CHOICE",
            "content": "[C2] Bạn dùng số liệu của Cục Thống kê trong bài tiểu luận. Cách làm nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Ghi tên cơ quan, tên báo cáo, năm và đường dẫn, đồng thời nêu đúng phạm vi của số liệu"
              },
              {
                "id": "b",
                "text": "Chỉ ghi \"nguồn: Internet\""
              },
              {
                "id": "c",
                "text": "Không cần ghi nguồn vì đây là số liệu công khai"
              },
              {
                "id": "d",
                "text": "Ghi nguồn chung ở cuối bài là đủ, không cần chỉ rõ số liệu nào"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Số liệu công khai vẫn phải trích nguồn đầy đủ để người đọc kiểm tra được, và phải dùng đúng phạm vi, đúng năm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "stf_90",
            "type": "SINGLE_CHOICE",
            "content": "[C2] Bạn nhận ra 8 phiếu trong mẫu do một bạn cùng nhóm tự điền. Cách xử lý đúng là:",
            "options": [
              {
                "id": "b",
                "text": "Giữ lại vì 8 phiếu không ảnh hưởng nhiều"
              },
              {
                "id": "a",
                "text": "Loại 8 phiếu này, ghi rõ cỡ mẫu còn lại và nói với nhóm lý do"
              },
              {
                "id": "d",
                "text": "Loại 8 phiếu nhưng vẫn báo cáo cỡ mẫu cũ"
              },
              {
                "id": "c",
                "text": "Giữ lại nhưng sửa cho các mức trả lời khác nhau"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phiếu tự điền là dữ liệu bịa đặt. Phải loại và báo cáo đúng cỡ mẫu còn lại, dù kết quả kém đẹp hơn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 5
    }
  ],
  "announcements": [
    {
      "id": "pub_ann_stat_1",
      "classId": "pub_stat_075456",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Thống kê Kinh doanh (075456) — Chuẩn v2.2",
      "content": "Khóa học được biên soạn chuẩn VNEconomics LMS v2.2 (2 Tín chỉ • 6 Chương • Đề cương 075456), tích hợp 6 video YouTube Crash Course Statistics, ví dụ tính toán & hàm Excel/SPSS, giáo trình Mở OpenStax Business Statistics 2e & OpenIntro, 36 Flashcards, 7 phòng thi Quiz tính giờ, 2 bài tập theo rubric RUB002 và 1 đề tự luận ôn cuối kỳ.\n• Điều kiện cấp Chứng nhận hoàn thành (PDF + QR): Hoàn thành tối thiểu 80% hoạt động và đạt điểm tổng kết ≥ 4.0/10.",
      "isPinned": true,
      "createdAt": "2026-12-24T01:58:52.958Z"
    }
  ]
}
STAT_SEED_JSON;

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
