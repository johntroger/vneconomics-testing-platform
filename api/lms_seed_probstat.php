<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Xác suất thống kê (001030)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/probabilityStatisticsLmsSeed.ts (6 modules, 37 published items).
 */

function ensureProbabilityStatisticsFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_probstat_001030';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['pst_i05_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'PST_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_probstat_001030",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "001030",
    "title": "Xác suất thống kê (001030) — Khóa học Mở Miễn phí",
    "description": "Khóa học mở theo chuẩn VNEconomics LMS v2.2 và đề cương 001030 (2 tín chỉ, 6 tuần). Gồm 20 bài giảng ngắn, 20 video, 42 flashcard, 76 câu trắc nghiệm và 2 bài tập. Nội dung đi từ cách đếm và xác suất đến biến ngẫu nhiên, lấy mẫu, ước lượng và kiểm định. Mỗi bài mở bằng một câu hỏi đời thường, có lời giải từng bước, ví dụ sức khỏe, kinh doanh và số liệu Việt Nam có nguồn.",
    "semester": "2 Tín chỉ • 100 giờ • Miễn phí",
    "joinCode": "XSTK01",
    "coverTheme": "ocean-indigo",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "30 giờ có hướng dẫn + 70 giờ tự học (Tổng 100 giờ • 2 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1): Nhớ và trình bày được các khái niệm, công thức cơ bản của xác suất và thống kê.",
        "CLO2 (K1): Áp dụng công thức xác suất thống kê để giải các bài toán khoa học, kỹ thuật.",
        "CLO3 (S1): Lập được kế hoạch làm việc của cá nhân và của nhóm một cách khoa học.",
        "CLO4 (S1): Vận dụng kỹ năng giải quyết vấn đề vào các tình huống trong chuyên ngành.",
        "CLO5 (A2): Thể hiện tính cẩn thận, tư duy logic, tinh thần ham học hỏi và ý thức học tập suốt đời."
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
          "topic": "Chương 1: Khái niệm cơ bản về xác suất (phần 1)",
          "activity": "Bài 1.1 đến 1.3. Làm bài tập đếm và biến cố."
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 1: Khái niệm cơ bản về xác suất (phần 2)",
          "activity": "Bài 1.4 và 1.5, flashcard, quiz Chương 1."
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 2: Đại lượng ngẫu nhiên (phần 1)",
          "activity": "Bài 2.1 đến 2.3. Bắt đầu Bài tập 1."
        },
        {
          "week": "Tuần 4 (20g)",
          "topic": "Chương 2 (phần 2) và Chương 3: Lý thuyết mẫu",
          "activity": "Bài 2.4, 2.5 và 3.1 đến 3.3, flashcard, hai quiz. Nộp Bài tập 1, chọn đề tài Bài tập 2."
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 4: Ước lượng tham số",
          "activity": "Đề luyện giữa kỳ, đánh giá giữa kỳ tại trường (20%). Bài 4.1 đến 4.4, flashcard, quiz. Thu thập số liệu Bài tập 2."
        },
        {
          "week": "Tuần 6 (20g)",
          "topic": "Chương 5: Kiểm định tham số và ôn tập",
          "activity": "Bài 5.1 đến 5.3, flashcard, quiz. Nộp Bài tập 2, làm đề tổng hợp trước khi thi cuối kỳ (60%)."
        }
      ],
      "capstoneScenario": {
        "title": "Một câu hỏi, một mẫu, một kết luận",
        "description": "Mỗi người tự lập kế hoạch học và giải sáu bài toán xác suất. Sau đó, nhóm chọn một câu hỏi có thật, lấy mẫu ít nhất 40 người, ước lượng và kiểm định, rồi viết kết luận trung thực về điều số liệu cho phép nói.",
        "deliverables": [
          "Kế hoạch học tập và lời giải sáu bài toán (Tuần 3 đến 4, cá nhân)",
          "Kế hoạch lấy mẫu và tệp số liệu đã bỏ thông tin nhận dạng (Tuần 4 đến 5, nhóm)",
          "Báo cáo ước lượng và kiểm định 3 đến 4 trang (Tuần 6, nhóm)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Introductory Statistics 2e, OpenStax (tiếng Anh, miễn phí)",
          "url": "https://openstax.org/details/books/introductory-statistics-2e",
          "category": "Giáo trình mở"
        },
        {
          "name": "Bảng giá trị tới hạn, Viện NIST Hoa Kỳ",
          "url": "https://www.itl.nist.gov/div898/handbook/eda/section3/eda367.htm",
          "category": "Bảng tra, công cụ"
        },
        {
          "name": "Seeing Theory: mô phỏng xác suất, Đại học Brown",
          "url": "https://seeing-theory.brown.edu/",
          "category": "Bảng tra, công cụ"
        },
        {
          "name": "Bài tập Xác suất thống kê MI2020, Đại học Bách khoa Hà Nội",
          "url": "https://fami.hust.edu.vn/wp-content/uploads/2023_MI2020_Baitap_Xacsuatthongke_DHCQ.pdf",
          "category": "Bài tập, số liệu"
        },
        {
          "name": "Tình hình kinh tế - xã hội 11 tháng năm 2026, Cục Thống kê",
          "url": "https://www.nso.gov.vn/bai-top/2026/12/bao-cao-tinh-hinh-kinh-te-xa-hoi-thang-muoi-mot-va-11-thang-nam-2026/",
          "category": "Bài tập, số liệu"
        },
        {
          "name": "Đăng ký và thống kê hộ tịch năm 2025, Cục Thống kê",
          "url": "https://www.nso.gov.vn/bai-top/2026/11/thong-cao-bao-chi-bao-cao-quoc-gia-ve-dang-ky-va-thong-ke-ho-tich-nam-2025-va-bao-cao-thuc-trang-va-xu-huong-nguyen-nhan-tu-vong-tai-viet-nam-giai-doan-2021-2025/",
          "category": "Bài tập, số liệu"
        },
        {
          "name": "Đánh giá que xét nghiệm nhanh sốt xuất huyết, TP. Hồ Chí Minh (2010)",
          "url": "https://www.ncbi.nlm.nih.gov/pmc/articles/PMC2895602/",
          "category": "Bài tập, số liệu"
        }
      ]
    },
    "createdAt": "2026-12-26T12:00:00Z",
    "updatedAt": "2026-12-26T12:00:00Z"
  },
  "modules": [
    {
      "id": "pst_m00",
      "classId": "public_lms_probstat_001030",
      "title": "Tổng quan & Định hướng học tập (001030)",
      "description": "Lộ trình 6 tuần (100 giờ), giáo trình, cách học, cách đánh giá và bảng tra.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "pst_m01",
      "classId": "public_lms_probstat_001030",
      "title": "Chương 1: Khái niệm cơ bản về xác suất",
      "description": "Tuần 1 đến 2 • CLO1, CLO2, CLO4 • Quy tắc đếm, biến cố, định nghĩa xác suất, các công thức, Bayes và Bernoulli",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "pst_m02",
      "classId": "public_lms_probstat_001030",
      "title": "Chương 2: Đại lượng ngẫu nhiên",
      "description": "Tuần 3 đến 4 • CLO1 đến CLO5 • Bảng phân phối, hàm phân phối, kỳ vọng, phương sai, nhị thức, Poisson, phân phối chuẩn và Bài tập 1",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "pst_m03",
      "classId": "public_lms_probstat_001030",
      "title": "Chương 3: Lý thuyết mẫu",
      "description": "Tuần 4 • CLO1 đến CLO5 • Tổng thể, mẫu, cách lấy mẫu, bảng tần số, các đặc trưng mẫu và đề luyện giữa kỳ",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "pst_m04",
      "classId": "public_lms_probstat_001030",
      "title": "Chương 4: Ước lượng tham số",
      "description": "Tuần 5 • CLO1 đến CLO4 • Ước lượng điểm, khoảng tin cậy cho trung bình, tỉ lệ, phương sai và bài toán cỡ mẫu",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    },
    {
      "id": "pst_m05",
      "classId": "public_lms_probstat_001030",
      "title": "Chương 5: Kiểm định tham số",
      "description": "Tuần 6 • CLO1 đến CLO5 • Giả thuyết, hai loại sai lầm, kiểm định trung bình, tỉ lệ, Bài tập 2 và đề tổng hợp",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i00_guide",
      "moduleId": "pst_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn học 6 tuần và cách đánh giá",
      "summary": "Lịch học, giáo trình theo đề cương 001030, cách học mỗi bài và cách tính điểm.",
      "externalUrl": "",
      "contentText": "## 1. Khóa học này giúp bạn làm được gì?\n\nSau khóa học, bạn **tính được xác suất của một sự việc, tóm tắt được một bộ số liệu, và từ một mẫu nhỏ nói được điều có căn cứ về cả tổng thể**. Bạn cũng biết khi nào chưa đủ cơ sở để kết luận.\n\nKhóa học bám theo đề cương **Xác suất thống kê (001030)**, 2 tín chỉ, **100 giờ**: 30 giờ có hướng dẫn và 70 giờ tự học, trong 6 tuần. Bạn chỉ cần toán phổ thông. Vài chỗ dùng tích phân đơn giản và đều có lời giải từng bước.\n\n**Tài liệu theo đề cương:**\n\n- Nguyễn Thị Mộng Ngọc, Nguyễn Văn Thìn, Nguyễn Thị Hồng Nhung (2024), *Giáo trình Xác suất thống kê*, NXB Đại học Quốc gia TP. Hồ Chí Minh. Đây là giáo trình chính.\n- Tống Đình Quỳ (2007), *Giáo trình Xác suất thống kê*. Tài liệu tham khảo.\n- Nguyễn Phan Dũng (chủ biên), Quách Thị Sen, Phạm Thị Hồng Cẩm (2018, 2023), *Xác suất và thống kê*, NXB Y học. Tài liệu tham khảo có nhiều ví dụ sức khỏe.\n\nBài giảng, ví dụ và câu hỏi trong khóa này do ban biên tập **tự soạn**, theo thứ tự các chương của đề cương, không chép từ sách. Số liệu ghi \"minh họa\" hoặc \"giả sử\" là số tự đặt để luyện tập; số liệu thật luôn có nguồn đi kèm. Ký hiệu có thể khác giáo trình của bạn, nhất là hàm phân phối và bảng Laplace. Khi có khác biệt, hãy theo giáo trình và giảng viên.\n\n## 2. Học mỗi bài thế nào?\n\n1. **Đọc câu hỏi đầu bài** và đoán đáp án trước khi học. Đoán sai cũng rất có ích.\n2. **Xem video.** Video do các giảng viên và kênh bên ngoài thực hiện, ký hiệu có thể khác bài học vài chỗ.\n3. **Che lời giải, tự làm lại ví dụ** ra giấy. Đọc hiểu lời giải chưa phải là làm được.\n4. **Lật flashcard** ngay sau khi học, rồi sau một ngày và sau bốn ngày.\n5. **Làm bài tập cuối chương và quiz.** Dưới 70% thì đọc lời giải thích rồi làm lại.\n\n**Lịch 6 tuần:** tuần 1 và 2 học Chương 1, tuần 3 học Chương 2, tuần 4 học tiếp Chương 2 và Chương 3, tuần 5 học Chương 4, tuần 6 học Chương 5 và ôn tập. Tuần 4 và tuần 6 nặng nhất (20 giờ).\n\n## 3. Đánh giá\n\n| Thành phần theo đề cương | Trọng số | Trên hệ thống này |\n| :--- | :---: | :--- |\n| Đánh giá thường xuyên, tuần 1 đến 4, trắc nghiệm | 20% | Quiz từng chương |\n| Giữa kỳ, tuần 5, trắc nghiệm | 20% | Đề luyện giữa kỳ |\n| Cuối kỳ, trắc nghiệm | 60% | Đề tổng hợp để luyện, bài thi thật do nhà trường tổ chức |\n\nĐiểm tổng kết **trên hệ thống** gồm ba phần: quiz 60%, bài tập 20% và mức hoàn thành bài học 20%. Hai bài tập là phần luyện thêm, đề cương không có. Nếu bạn học môn này tại trường, điểm chính thức do giảng viên của bạn quyết định. Đề cương yêu cầu dự **ít nhất 80%** số buổi và đạt từ 4,0 trên 10. Chứng nhận của khóa mở cũng cần hoàn thành ít nhất 80% bài học và đạt từ 4,0.\n\n## 4. Bốn thói quen giúp bạn ít sai\n\n- **Gọi tên trước, tính sau.** Viết \"Gọi $A$ là biến cố...\" hoặc \"Gọi $X$ là số...\" trước khi chọn công thức.\n- **Kiểm tra điều kiện của công thức:** độc lập chưa, mẫu đủ lớn chưa, tổng thể có phân phối chuẩn không.\n- **Nhìn lại kết quả:** xác suất phải từ 0 đến 1, phương sai không âm, khoảng tin cậy chứa giá trị ước lượng.\n- **Kết luận bằng lời** của bài toán, không dừng ở con số.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i00_openstax",
      "moduleId": "pst_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình mở: Introductory Statistics 2e (OpenStax)",
      "summary": "Sách tiếng Anh miễn phí, có nhiều bài tập, dùng cho cả năm chương.",
      "externalUrl": "https://openstax.org/details/books/introductory-statistics-2e",
      "contentText": "Trang [OpenStax](https://openstax.org/details/books/introductory-statistics-2e) cho đọc trực tuyến và tải bản PDF miễn phí. Bạn có thể đối chiếu: Chương 1 với chương 3 của sách, Chương 2 với chương 4 và 6, Chương 3 với chương 1, Chương 4 với chương 8, Chương 5 với chương 9. Sách dùng dấu chấm cho số thập phân và ký hiệu có thể khác giáo trình tiếng Việt.",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i00_tables",
      "moduleId": "pst_m00",
      "itemType": "DOCUMENT",
      "title": "Bảng tra nhanh: chuẩn, Student, khi bình phương",
      "summary": "Giá trị tới hạn hay dùng cho Chương 2, 4 và 5, kèm cách tra.",
      "externalUrl": "https://www.itl.nist.gov/div898/handbook/eda/section3/eda367.htm",
      "contentText": "Khi thi bạn thường được phát bảng. Trang này giúp bạn làm quen với cách tra.\n\n## 1. Phân phối chuẩn: giá trị tới hạn\n\n| Độ tin cậy | Hai phía $z_{\\alpha/2}$ | Một phía, cùng $\\alpha$ $z_{\\alpha}$ |\n| :---: | :---: | :---: |\n| 90% | 1,645 | 1,282 |\n| 95% | 1,960 | 1,645 |\n| 99% | 2,576 | 2,326 |\n\nVài giá trị của $\\Phi(z) = P(Z \\le z)$: $\\Phi(0{,}5) = 0{,}691$; $\\Phi(1) = 0{,}841$; $\\Phi(1{,}5) = 0{,}933$; $\\Phi(2) = 0{,}977$; $\\Phi(2{,}5) = 0{,}994$. Nhiều sách Việt Nam in bảng Laplace $\\varphi(z)$ với $\\Phi(z) = 0{,}5 + \\varphi(z)$, nên hãy xem bảng của bạn bắt đầu từ 0 hay 0,5.\n\n## 2. Student và khi bình phương (bậc tự do = n - 1)\n\n| Bậc tự do | $t_{0{,}05}$ | $t_{0{,}025}$ | $t_{0{,}005}$ | $\\chi^2_{0{,}975}$ | $\\chi^2_{0{,}025}$ |\n| :---: | :---: | :---: | :---: | :---: | :---: |\n| 5 | 2,015 | 2,571 | 4,032 | 0,83 | 12,83 |\n| 8 | 1,860 | 2,306 | 3,355 | 2,18 | 17,53 |\n| 9 | 1,833 | 2,262 | 3,250 | 2,70 | 19,02 |\n| 10 | 1,812 | 2,228 | 3,169 | 3,25 | 20,48 |\n| 15 | 1,753 | 2,131 | 2,947 | 6,26 | 27,49 |\n| 20 | 1,725 | 2,086 | 2,845 | 9,59 | 34,17 |\n| 24 | 1,711 | 2,064 | 2,797 | 12,40 | 39,36 |\n| 29 | 1,699 | 2,045 | 2,756 | 16,05 | 45,72 |\n\nChỉ số dưới là diện tích **bên phải** giá trị đó. Ví dụ, $n = 9$, độ tin cậy 95%: bậc tự do 8, cột $t_{0{,}025}$, được 2,306. Bảng này do ban biên tập tính bằng phần mềm. Bảng đầy đủ có ở [trang của NIST](https://www.itl.nist.gov/div898/handbook/eda/section3/eda367.htm) (tiếng Anh).",
      "config": {},
      "estimatedMinutes": 10,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i01_count",
      "moduleId": "pst_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Có bao nhiêu cách? Quy tắc đếm, hoán vị, chỉnh hợp, tổ hợp",
      "summary": "Trả lời hai câu hỏi \"có thứ tự không\" và \"có lặp không\" để chọn đúng công thức đếm.",
      "externalUrl": "https://www.youtube.com/watch?v=5Oa-6vcnWv0",
      "contentText": "> Câu hỏi của bài: **mã PIN 4 chữ số có 10.000 khả năng. Nếu bạn chỉ dùng 4 chữ số khác nhau thì còn bao nhiêu, và mã có dễ đoán hơn không?**\n\nHọc xong bài này, bạn chọn và dùng đúng quy tắc cộng, quy tắc nhân, hoán vị, chỉnh hợp và tổ hợp *(CLO1, CLO2)*.\n\n## 1. Hai quy tắc đếm\n\n- **Quy tắc cộng:** công việc có nhiều **phương án** tách rời nhau, chỉ chọn một. Có $m$ cách theo phương án thứ nhất và $n$ cách theo phương án thứ hai thì có $m + n$ cách.\n- **Quy tắc nhân:** công việc gồm nhiều **bước** nối tiếp, phải làm đủ. Bước một có $m$ cách, bước hai có $n$ cách thì có $m \\times n$ cách.\n\nTừ khóa giúp nhận ra: \"hoặc\" thường dẫn đến phép cộng, \"và rồi\" thường dẫn đến phép nhân. Ví dụ, quán có 3 món cơm, 4 món bún và 5 loại nước. Chọn **một món ăn** có 3 + 4 = 7 cách. Chọn **một món ăn rồi một loại nước** có 7 × 5 = 35 cách.\n\n## 2. Bốn công thức cần nhớ\n\nTrước hết, **giai thừa** là $n! = 1 \\cdot 2 \\cdot 3 \\cdots n$, và quy ước $0! = 1$.\n\n| Tên gọi | Khi nào dùng | Công thức |\n| :--- | :--- | :--- |\n| Hoán vị | Xếp thứ tự **tất cả** $n$ phần tử | $P_n = n!$ |\n| Chỉnh hợp | Chọn $k$ từ $n$, **có** thứ tự, không lặp | $A_n^k = \\frac{n!}{(n-k)!}$ |\n| Tổ hợp | Chọn $k$ từ $n$, **không** thứ tự, không lặp | $C_n^k = \\frac{n!}{k!(n-k)!}$ |\n| Chỉnh hợp lặp | Chọn $k$ lần từ $n$, có thứ tự, **được** lặp | $n^k$ |\n\nHai công thức ở giữa liên hệ với nhau: $A_n^k = C_n^k \\cdot k!$. Lý do là mỗi nhóm $k$ phần tử có thể xếp thứ tự theo $k!$ cách. Trong sách tiếng Anh, tổ hợp thường được viết là $\\binom{n}{k}$.\n\n## 3. Hai câu hỏi để chọn công thức\n\n1. **Đổi chỗ hai phần tử thì có thành kết quả khác không?** Có thì dùng hoán vị hoặc chỉnh hợp. Không thì dùng tổ hợp.\n2. **Một phần tử có được dùng lại không?** Được thì dùng $n^k$.\n\nChọn lớp trưởng và lớp phó từ 40 người là chỉnh hợp, vì đổi vai là khác nhau: $A_{40}^2 = 40 \\times 39 = 1.560$. Chọn 2 người đi trực nhật là tổ hợp: $C_{40}^2 = 780$.\n\n\n> [!EXAMPLE] Ví dụ 1: Mã PIN 4 chữ số\n> **Được lặp chữ số:** mỗi vị trí có 10 cách, nên có $10^4 = 10.000$ mã.\n> **Bốn chữ số khác nhau:** $A_{10}^4 = 10 \\times 9 \\times 8 \\times 7 = 5.040$.\n> **Kết luận:** chỉ còn 50,4% số mã. Nếu người khác biết thói quen này của bạn, họ phải thử ít hơn gần một nửa.\n\n> [!EXAMPLE] Ví dụ 2: Lập nhóm trực 5 người\n> Một khoa có 7 nữ và 5 nam. Cần chọn 5 người.\n> **Đúng 3 nữ, 2 nam:** làm hai bước nên nhân lại: $C_7^3 \\cdot C_5^2 = 35 \\times 10 = 350$ cách.\n> **Có ít nhất 1 nam:** lấy tất cả trừ đi trường hợp toàn nữ: $C_{12}^5 - C_7^5 = 792 - 21 = 771$ cách.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i01_event",
      "moduleId": "pst_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Biến cố là gì và các biến cố quan hệ với nhau ra sao?",
      "summary": "Thí nghiệm ngẫu nhiên, không gian mẫu, biến cố và các phép toán: hợp, giao, hiệu, đối lập, xung khắc.",
      "externalUrl": "https://www.youtube.com/watch?v=Iniq5HAPues",
      "contentText": "> Câu hỏi của bài: **\"không phải cả hai máy đều hỏng\" có giống với \"cả hai máy đều tốt\" không?**\n\nHọc xong bài này, bạn viết được một câu nói đời thường thành ký hiệu biến cố và phân biệt xung khắc với đối lập *(CLO1, CLO2)*.\n\n## 1. Thí nghiệm ngẫu nhiên và biến cố\n\n- **Thí nghiệm ngẫu nhiên** (phép thử): việc có thể lặp lại trong cùng điều kiện, biết trước mọi kết quả có thể xảy ra, nhưng không biết lần này ra kết quả nào.\n- **Không gian mẫu** $\\Omega$: tập hợp tất cả kết quả có thể xảy ra. Gieo một xúc xắc thì $\\Omega = \\{1; 2; 3; 4; 5; 6\\}$.\n- **Biến cố:** một tập con của $\\Omega$. \"Ra số chẵn\" là $A = \\{2; 4; 6\\}$. Biến cố xảy ra khi kết quả của thí nghiệm nằm trong tập đó.\n- **Biến cố chắc chắn** là $\\Omega$, **biến cố không thể** là $\\varnothing$.\n\n## 2. Quan hệ và phép toán\n\n| Ký hiệu | Đọc là | Xảy ra khi |\n| :--- | :--- | :--- |\n| $A \\subset B$ | $A$ kéo theo $B$ | $A$ xảy ra thì $B$ cũng xảy ra |\n| $A \\cup B$ hoặc $A + B$ | hợp (tổng) | **ít nhất một** trong hai biến cố xảy ra |\n| $A \\cap B$ hoặc $AB$ | giao (tích) | **cả hai** cùng xảy ra |\n| $A \\setminus B$ | hiệu | $A$ xảy ra, $B$ không xảy ra |\n| $\\overline{A}$ | biến cố đối của $A$ | $A$ không xảy ra |\n\n**Xung khắc** nghĩa là hai biến cố không thể cùng xảy ra: $AB = \\varnothing$. **Đối lập** mạnh hơn: không thể cùng xảy ra **và** chắc chắn có một biến cố xảy ra. Mọi cặp đối lập đều xung khắc, nhưng chiều ngược lại không đúng. Khi gieo xúc xắc, \"ra số 1\" và \"ra số 2\" xung khắc nhưng không đối lập, vì có thể ra số 5.\n\nMột nhóm biến cố $B_1, B_2, \\ldots, B_n$ được gọi là **hệ đầy đủ** nếu chúng xung khắc từng đôi và hợp lại thành $\\Omega$. Bạn sẽ cần khái niệm này cho công thức xác suất đầy đủ ở bài 1.5.\n\n## 3. Quy tắc De Morgan\n\n$$\\overline{A \\cup B} = \\overline{A} \\cap \\overline{B} \\qquad \\overline{A \\cap B} = \\overline{A} \\cup \\overline{B}$$\n\nNói bằng lời: phủ định của \"ít nhất một\" là \"không có cái nào\". Phủ định của \"cả hai\" là \"có ít nhất một cái không\".\n\n> [!EXAMPLE] Ví dụ 3: Dịch câu nói thành ký hiệu\n> Một phòng khám có hai máy xét nghiệm. Gọi $A$ là \"máy 1 hỏng\", $B$ là \"máy 2 hỏng\".\n> **Cả hai hỏng:** $AB$.\n> **Ít nhất một máy hỏng:** $A \\cup B$.\n> **Cả hai tốt:** $\\overline{A} \\cap \\overline{B} = \\overline{A \\cup B}$.\n> **Chỉ có một máy hỏng:** $A\\overline{B} \\cup \\overline{A}B$.\n> **Không phải cả hai đều hỏng:** $\\overline{AB} = \\overline{A} \\cup \\overline{B}$, tức là **ít nhất một máy tốt**. Vậy hai câu ở đầu bài không giống nhau.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i01_prob",
      "moduleId": "pst_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Con số xác suất từ đâu mà có?",
      "summary": "Định nghĩa đồng khả năng (cổ điển), định nghĩa thống kê, và khi nào dùng cách nào.",
      "externalUrl": "https://www.youtube.com/watch?v=Oahag8GhAJ0",
      "contentText": "> Câu hỏi của bài: **sinh con trai hay con gái chỉ có hai khả năng. Vậy xác suất sinh con trai có đúng bằng 1/2 không?**\n\nHọc xong bài này, bạn tính xác suất theo hai định nghĩa và giải thích vì sao \"có hai khả năng\" chưa đủ để kết luận 50% *(CLO1, CLO2, CLO5)*.\n\n## 1. Định nghĩa theo quan điểm đồng khả năng\n\nNếu thí nghiệm có $n$ kết quả **đồng khả năng**, trong đó có $m$ kết quả làm cho $A$ xảy ra (gọi là kết quả thuận lợi), thì\n\n$$P(A) = \\frac{m}{n}$$\n\nTừ đó suy ra: $0 \\le P(A) \\le 1$, $P(\\Omega) = 1$, $P(\\varnothing) = 0$.\n\nCách làm gồm ba bước: (1) xác định kết quả là gì, (2) đếm $n$, (3) đếm $m$ **theo cùng một cách** với $n$. Nếu $n$ đếm có thứ tự thì $m$ cũng phải đếm có thứ tự.\n\n\n> [!EXAMPLE] Ví dụ 4: Lấy 2 hộp thuốc từ một lô 10 hộp\n> Lô có 10 hộp, trong đó 3 hộp bị móp. Lấy ngẫu nhiên 2 hộp cùng lúc.\n> **Số kết quả:** $n = C_{10}^2 = 45$.\n> **Đúng 1 hộp móp:** $m = C_3^1 \\cdot C_7^1 = 21$, $P = 21/45 \\approx 0{,}467$.\n> **Ít nhất 1 hộp móp:** đi đường vòng qua biến cố đối \"không hộp nào móp\": $P = 1 - C_7^2/C_{10}^2 = 1 - 21/45 \\approx 0{,}533$.\n\nVới trò quay chọn 6 số từ 45 số, mỗi vé có đúng 1 kết quả thuận lợi trong $C_{45}^6 = 8.145.060$ kết quả. Xác suất trúng đủ 6 số là khoảng 1 phần 8,1 triệu. Dãy 1, 2, 3, 4, 5, 6 có cơ hội **ngang bằng** một dãy trông \"ngẫu nhiên\" hơn.\n\n## 2. Định nghĩa theo quan điểm thống kê\n\nKhi các kết quả **không** đồng khả năng, ta lặp lại thí nghiệm nhiều lần rồi đếm. Nếu $A$ xảy ra $m$ lần trong $n$ lần thử, **tần suất** của $A$ là $f_n(A) = m/n$. Khi $n$ tăng lên, tần suất dao động ngày càng hẹp quanh một con số cố định. Con số đó là xác suất của $A$. Với $n$ đủ lớn, ta lấy $P(A) \\approx m/n$.\n\n| | Đồng khả năng | Thống kê |\n| :--- | :--- | :--- |\n| Cần gì | Lập luận về sự cân đối | Dữ liệu quan sát nhiều lần |\n| Hợp với | Xúc xắc, bài, bốc thăm, chọn ngẫu nhiên | Bệnh tật, tai nạn, lỗi máy, hành vi mua hàng |\n| Điểm yếu | Sai nếu kết quả không đồng khả năng | Chỉ là giá trị gần đúng, phụ thuộc điều kiện quan sát |\n\n**Trả lời câu hỏi đầu bài:** \"chỉ có hai khả năng\" không có nghĩa là \"hai khả năng ngang nhau\". Theo Cục Thống kê, năm 2025 Việt Nam có 110,1 bé trai trên 100 bé gái được sinh ra. Vậy $P(\\text{trai}) \\approx 110{,}1/210{,}1 \\approx 0{,}524$.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i01_rules",
      "moduleId": "pst_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.4: Biết thêm một thông tin, xác suất đổi thế nào?",
      "summary": "Công thức cộng, xác suất có điều kiện, công thức nhân và sự độc lập.",
      "externalUrl": "https://www.youtube.com/watch?v=5mEVwSDS9Vo",
      "contentText": "> Câu hỏi của bài: **một lớp có 60% sinh viên biết Excel, 30% biết Python. Có phải 90% sinh viên biết ít nhất một công cụ không?**\n\nHọc xong bài này, bạn dùng đúng công thức cộng, công thức nhân, tính xác suất có điều kiện và kiểm tra hai biến cố có độc lập không *(CLO1, CLO2, CLO4)*.\n\n## 1. Công thức cộng\n\n$$P(A \\cup B) = P(A) + P(B) - P(AB)$$\n\nPhải trừ $P(AB)$ vì phần chung đã được đếm hai lần. Nếu $A$ và $B$ xung khắc thì $P(AB) = 0$, chỉ còn $P(A) + P(B)$. Từ đây có công thức biến cố đối, rất hay dùng khi đề có chữ \"ít nhất một\": $P(\\overline{A}) = 1 - P(A)$.\n\nTrong câu hỏi đầu bài, ta chưa biết bao nhiêu người giỏi cả hai. Nếu 20% biết cả hai thì đáp án là 60% + 30% - 20% = 70%. Con số 90% chỉ đúng khi không ai biết cả hai.\n\n## 2. Xác suất có điều kiện\n\nXác suất của $A$ **khi biết** $B$ đã xảy ra:\n\n$$P(A \\mid B) = \\frac{P(AB)}{P(B)}, \\quad P(B) > 0$$\n\nHãy hiểu thế này: khi biết $B$ đã xảy ra, không gian mẫu thu hẹp lại còn $B$, và ta chỉ hỏi phần của $A$ nằm trong $B$ chiếm bao nhiêu. Theo số liệu trên, trong những người biết Python, tỉ lệ biết Excel là $0{,}2/0{,}3 \\approx 0{,}667$. Trong những người biết Excel, tỉ lệ biết Python là $0{,}2/0{,}6 \\approx 0{,}333$. Hai con số khác nhau, nên $P(A \\mid B)$ và $P(B \\mid A)$ **không được đổi chỗ cho nhau**.\n\n\n## 3. Công thức nhân và sự độc lập\n\n$$P(AB) = P(B) \\cdot P(A \\mid B) = P(A) \\cdot P(B \\mid A)$$\n\nHai biến cố **độc lập** khi việc xảy ra của biến cố này không làm thay đổi xác suất của biến cố kia. Khi đó công thức nhân rút gọn thành $P(AB) = P(A) \\cdot P(B)$. Đây cũng là cách kiểm tra: tính hai vế rồi so sánh.\n\nVới ví dụ Excel và Python: $0{,}6 \\times 0{,}3 = 0{,}18$, khác 0,2. Vậy hai kỹ năng này **không độc lập**, người biết một công cụ có xu hướng biết thêm công cụ kia.\n\n> [!EXAMPLE] Ví dụ 5: Lấy lần lượt, không hoàn lại\n> Lô thuốc 10 hộp có 3 hộp móp như ở bài 1.3. Lấy lần lượt 2 hộp.\n> **Cả hai đều móp:** $P = \\frac{3}{10} \\cdot \\frac{2}{9} \\approx 0{,}067$.\n> **Vì sao lần hai là 2/9?** Khi biết lần một đã lấy hộp móp, trong lô còn 9 hộp với 2 hộp móp. Hai lần lấy **không độc lập**. Nếu trả hộp về trước khi lấy tiếp, chúng độc lập và kết quả là $0{,}3 \\times 0{,}3 = 0{,}09$.\n\n> [!EXAMPLE] Ví dụ 6: Hai máy phát điện dự phòng\n> Bệnh viện có hai máy phát hoạt động độc lập. Xác suất khởi động được của máy 1 là 0,9, của máy 2 là 0,8.\n> **Cả hai khởi động:** $0{,}9 \\times 0{,}8 = 0{,}72$.\n> **Đúng một máy:** $0{,}9 \\times 0{,}2 + 0{,}1 \\times 0{,}8 = 0{,}26$.\n> **Ít nhất một máy:** $1 - 0{,}1 \\times 0{,}2 = 0{,}98$.\n> **Ý nghĩa:** thêm một máy kém hơn vẫn nâng độ an toàn từ 90% lên 98%, với điều kiện hai máy thật sự độc lập. Nếu cả hai dùng chung một bình nhiên liệu, phép tính này không còn đúng.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i01_bayes",
      "moduleId": "pst_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.5: Xét nghiệm dương tính thì chắc bao nhiêu phần trăm là có bệnh? Xác suất đầy đủ, Bayes và Bernoulli",
      "summary": "Gộp nhiều nguyên nhân, đi ngược từ kết quả về nguyên nhân, và đếm số lần thành công.",
      "externalUrl": "https://www.youtube.com/watch?v=BGrx2DXI3kw",
      "contentText": "> Câu hỏi của bài: **một xét nghiệm phát hiện đúng 84% người bệnh và 98% người không bệnh. Bạn có kết quả dương tính. Khả năng bạn thật sự mắc bệnh là 84%, 98% hay một con số khác?**\n\nHọc xong bài này, bạn dùng công thức xác suất đầy đủ, công thức Bayes và công thức Bernoulli, đồng thời giải thích kết quả cho người không học thống kê *(CLO1, CLO2, CLO4)*.\n\n## 1. Công thức xác suất đầy đủ\n\nBiến cố $A$ có thể xảy ra theo nhiều đường: qua $B_1$, qua $B_2$... Nếu $B_1, \\ldots, B_n$ là hệ đầy đủ thì\n\n$$P(A) = P(B_1)P(A \\mid B_1) + P(B_2)P(A \\mid B_2) + \\cdots + P(B_n)P(A \\mid B_n)$$\n\nHãy vẽ sơ đồ cây: **nhân dọc theo nhánh, rồi cộng các nhánh** dẫn đến $A$.\n\n## 2. Công thức Bayes: đi ngược từ kết quả về nguyên nhân\n\n$$P(B_k \\mid A) = \\frac{P(B_k)P(A \\mid B_k)}{P(A)}$$\n\nMẫu số chính là xác suất đầy đủ vừa tính. Tử số là **một nhánh** trong tổng đó. $P(B_k)$ là xác suất **trước** khi có thông tin, $P(B_k \\mid A)$ là xác suất **sau** khi có thông tin.\n\n\n> [!EXAMPLE] Ví dụ 7: Cùng một xét nghiệm, hai nơi khác nhau\n> Một nghiên cứu tại TP. Hồ Chí Minh cho thấy bộ xét nghiệm nhanh sốt xuất huyết kết hợp ba dấu ấn (NS1, IgM, IgG) phát hiện đúng khoảng 84% người bệnh và cho kết quả âm tính đúng ở khoảng 98% người sốt do nguyên nhân khác.\n> **Tình huống 1, phòng khám mùa dịch, giả sử 30% người đến khám mắc bệnh:** $P(+) = 0{,}3 \\times 0{,}84 + 0{,}7 \\times 0{,}02 = 0{,}266$, nên $P(\\text{bệnh} \\mid +) = 0{,}252/0{,}266 \\approx 0{,}947$.\n> **Tình huống 2, xét nghiệm đại trà, giả sử chỉ 2% mắc bệnh:** $P(+) = 0{,}02 \\times 0{,}84 + 0{,}98 \\times 0{,}02 = 0{,}0364$, nên $P(\\text{bệnh} \\mid +) = 0{,}0168/0{,}0364 \\approx 0{,}462$.\n> **Kết luận:** cùng một que thử mà mức chắc chắn là 95% ở nơi này và chỉ 46% ở nơi khác. Tỉ lệ mắc bệnh ban đầu quyết định rất nhiều. Đây là bài toán minh họa, việc chẩn đoán do bác sĩ quyết định.\n\n## 3. Công thức Bernoulli\n\nLặp lại một phép thử $n$ lần **độc lập**, mỗi lần chỉ có hai kết quả (thành công hoặc thất bại), xác suất thành công luôn là $p$. Xác suất có đúng $k$ lần thành công là\n\n$$P_n(k) = C_n^k \\, p^k (1-p)^{n-k}, \\quad k = 0, 1, \\ldots, n$$\n\nVì sao có $C_n^k$? Vì $k$ lần thành công có thể rơi vào những vị trí khác nhau trong $n$ lần thử, và có $C_n^k$ cách chọn vị trí.\n\nVí dụ, chọn ngẫu nhiên 5 ca sinh, với $p = 0{,}524$ là xác suất bé trai ở bài 1.3. Xác suất có đúng 3 bé trai là $C_5^3 \\times 0{,}524^3 \\times 0{,}476^2 \\approx 0{,}326$. Muốn xem thêm lời giải mẫu, hãy mở video [Công thức Bernoulli](https://www.youtube.com/watch?v=Mtfx8l1_r38).\n\n> [!TIP] Góc nhìn Việt Nam: xác suất trong thống kê dân số\n> Năm 2025, tỉ số giới tính khi sinh của Việt Nam là 110,1 bé trai trên 100 bé gái, giảm so với 110,7 của năm 2024. Mức tự nhiên là khoảng 105 đến 106.\n> Đổi sang xác suất, 0,524 so với khoảng 0,513 trông chênh rất ít. Nhưng trên hàng triệu ca sinh, chênh lệch nhỏ này tích lũy thành số người rất lớn. Đó là lý do cơ quan thống kê theo dõi nó hằng năm.\n> Nguồn: [Cục Thống kê, 12/11/2026](https://www.nso.gov.vn/bai-top/2026/11/thong-cao-bao-chi-bao-cao-quoc-gia-ve-dang-ky-va-thong-ke-ho-tich-nam-2025-va-bao-cao-thuc-trang-va-xu-huong-nguyen-nhan-tu-vong-tai-viet-nam-giai-doan-2021-2025/) và [UNFPA Việt Nam, 2021](https://vietnam.unfpa.org/sites/default/files/pub-pdf/20210308_srb_factsheet_vie_final_0.pdf).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm chỉnh hợp với tổ hợp.** Hãy hỏi: đổi chỗ hai phần tử thì kết quả có khác không?\n> **Coi xung khắc là độc lập.** Hai biến cố xung khắc có xác suất dương thì **không thể** độc lập: biết một biến cố xảy ra là biết chắc biến cố kia không xảy ra.\n> **Đảo điều kiện.** 84% là $P(+ \\mid \\text{bệnh})$, không phải $P(\\text{bệnh} \\mid +)$.\n> **Dùng Bernoulli khi lấy không hoàn lại.** Lúc đó $p$ thay đổi sau mỗi lần, phải dùng tổ hợp.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Có 8 đội thi. Có bao nhiêu cách trao giải nhất, nhì, ba? Có bao nhiêu cách chọn 3 đội vào vòng trong?\n2. Ba phân xưởng làm 50%, 30% và 20% sản phẩm, với tỉ lệ lỗi 1%, 2% và 3%. Lấy một sản phẩm bất kỳ thì xác suất lỗi là bao nhiêu? Nếu nó bị lỗi, khả năng nó đến từ phân xưởng 3 là bao nhiêu?\n3. Một đề có 10 câu, mỗi câu 4 phương án. Bạn đoán bừa cả 10 câu. Xác suất đúng từ 5 câu trở lên là bao nhiêu?\n\n\n*Đáp án: (1)* $A_8^3 = 336$ *và* $C_8^3 = 56$*. (2) 0,017 và* $0{,}006/0{,}017 \\approx 0{,}353$*. (3) khoảng 0,078.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax, Introductory Statistics 2e](https://openstax.org/books/introductory-statistics-2e/pages/3-introduction), chương 3 về xác suất (tiếng Anh).\n- [Tricou et al., BMC Infectious Diseases, 2010](https://www.ncbi.nlm.nih.gov/pmc/articles/PMC2895602/): nguồn số liệu xét nghiệm sốt xuất huyết ở ví dụ 7.",
      "config": {},
      "estimatedMinutes": 35,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i01_fc",
      "moduleId": "pst_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Đếm, biến cố và xác suất (9 thẻ)",
      "summary": "Công thức và bẫy hay gặp của chương 1.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "pst_fc01_1",
            "front": "Khi nào dùng tổ hợp $C_n^k$?",
            "back": "Chọn $k$ từ $n$ phần tử, không quan tâm thứ tự, không lặp"
          },
          {
            "id": "pst_fc01_2",
            "front": "Liên hệ giữa chỉnh hợp và tổ hợp",
            "back": "$A_n^k = C_n^k \\cdot k!$"
          },
          {
            "id": "pst_fc01_3",
            "front": "Xung khắc khác đối lập ở điểm nào?",
            "back": "Cả hai đều không thể cùng xảy ra, nhưng đối lập còn chắc chắn có một biến cố xảy ra"
          },
          {
            "id": "pst_fc01_4",
            "front": "Phủ định của \"ít nhất một\"",
            "back": "\"Không có cái nào\": $\\overline{A \\cup B} = \\overline{A} \\cap \\overline{B}$"
          },
          {
            "id": "pst_fc01_5",
            "front": "Công thức cộng tổng quát",
            "back": "$P(A \\cup B) = P(A) + P(B) - P(AB)$"
          },
          {
            "id": "pst_fc01_6",
            "front": "Xác suất có điều kiện $P(A \\mid B)$",
            "back": "$P(AB) / P(B)$"
          },
          {
            "id": "pst_fc01_7",
            "front": "Cách kiểm tra $A$ và $B$ độc lập",
            "back": "So sánh $P(AB)$ với $P(A) \\cdot P(B)$"
          },
          {
            "id": "pst_fc01_8",
            "front": "Khi nào dùng công thức Bayes?",
            "back": "Khi đã biết kết quả và muốn tìm xác suất của một nguyên nhân"
          },
          {
            "id": "pst_fc01_9",
            "front": "Công thức Bernoulli",
            "back": "$P_n(k) = C_n^k \\, p^k (1-p)^{n-k}$"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i01_quiz",
      "moduleId": "pst_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Khái niệm cơ bản về xác suất (10 câu • 20 phút)",
      "summary": "Kiểm tra cách đếm, các công thức xác suất, Bayes và Bernoulli.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "pst_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Hai biến cố $A$ và $B$ xung khắc khi nào?",
            "options": [
              {
                "id": "a",
                "text": "$P(A) = P(B)$"
              },
              {
                "id": "b",
                "text": "Chắc chắn có một biến cố xảy ra"
              },
              {
                "id": "c",
                "text": "Chúng không thể cùng xảy ra"
              },
              {
                "id": "d",
                "text": "Việc xảy ra của $A$ không ảnh hưởng đến $B$"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Xung khắc nghĩa là $AB = \\varnothing$. Không ảnh hưởng đến nhau là độc lập, một khái niệm khác.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "pst_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Công thức nào tính số cách chọn $k$ phần tử từ $n$ phần tử, không kể thứ tự và không lặp?",
            "options": [
              {
                "id": "a",
                "text": "$\\frac{n!}{k!(n-k)!}$"
              },
              {
                "id": "b",
                "text": "$n^k$"
              },
              {
                "id": "c",
                "text": "$\\frac{n!}{(n-k)!}$"
              },
              {
                "id": "d",
                "text": "$n!$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đây là tổ hợp $C_n^k$. Không chia cho $k!$ thì thành chỉnh hợp, tức là có kể thứ tự.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "pst_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Công thức nào luôn đúng với mọi biến cố $A$ và $B$?",
            "options": [
              {
                "id": "a",
                "text": "$P(A \\cup B) = P(A) + P(B)$"
              },
              {
                "id": "b",
                "text": "$P(A \\cup B) = P(A) + P(B) - P(AB)$"
              },
              {
                "id": "c",
                "text": "$P(AB) = P(A) \\cdot P(B)$"
              },
              {
                "id": "d",
                "text": "$P(A \\mid B) = P(B \\mid A)$"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$P(A) + P(B)$ chỉ đúng khi xung khắc, $P(A) \\cdot P(B)$ chỉ đúng khi độc lập.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "pst_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Từ 10 sinh viên, chọn 3 người giữ ba chức vụ khác nhau: nhóm trưởng, thư ký, thủ quỹ. Có bao nhiêu cách?",
            "options": [
              {
                "id": "a",
                "text": "120"
              },
              {
                "id": "b",
                "text": "30"
              },
              {
                "id": "c",
                "text": "1.000"
              },
              {
                "id": "d",
                "text": "720"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Vai trò khác nhau nên có thứ tự: $A_{10}^3 = 10 \\times 9 \\times 8 = 720$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "pst_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Phủ định của câu \"cả hai bệnh nhân đều khỏi bệnh\" là gì?",
            "options": [
              {
                "id": "a",
                "text": "Cả hai bệnh nhân đều không khỏi"
              },
              {
                "id": "b",
                "text": "Đúng một bệnh nhân khỏi"
              },
              {
                "id": "c",
                "text": "Có ít nhất một bệnh nhân khỏi"
              },
              {
                "id": "d",
                "text": "Có ít nhất một bệnh nhân không khỏi"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Theo De Morgan, $\\overline{AB} = \\overline{A} \\cup \\overline{B}$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "pst_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Biết $P(A) = 0{,}7$, $P(B) = 0{,}5$ và $P(AB) = 0{,}4$. Tính $P(A \\mid B)$.",
            "options": [
              {
                "id": "a",
                "text": "0,35"
              },
              {
                "id": "b",
                "text": "0,571"
              },
              {
                "id": "c",
                "text": "0,8"
              },
              {
                "id": "d",
                "text": "0,7"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "$P(A \\mid B) = 0{,}4/0{,}5 = 0{,}8$. Chia cho 0,7 sẽ ra $P(B \\mid A)$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "pst_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao không thể nói \"ngày mai hoặc mưa hoặc không mưa, nên xác suất mưa là 50%\"?",
            "options": [
              {
                "id": "a",
                "text": "Vì hai khả năng đó chưa chắc đồng khả năng"
              },
              {
                "id": "b",
                "text": "Vì mưa không phải là biến cố"
              },
              {
                "id": "c",
                "text": "Vì xác suất mưa luôn lớn hơn 50%"
              },
              {
                "id": "d",
                "text": "Vì hai biến cố đó không đối lập"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Công thức $m/n$ chỉ dùng khi các kết quả đồng khả năng. Ở đây phải dựa vào dữ liệu quan sát.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "pst_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Một hệ thống báo cháy có hai cảm biến hoạt động độc lập, xác suất phát hiện khói lần lượt là 0,95 và 0,9. Xác suất có ít nhất một cảm biến phát hiện là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "0,855"
              },
              {
                "id": "b",
                "text": "0,995"
              },
              {
                "id": "c",
                "text": "0,925"
              },
              {
                "id": "d",
                "text": "1,85"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Dùng biến cố đối: $1 - 0{,}05 \\times 0{,}1 = 0{,}995$. Số 0,855 là xác suất cả hai cùng phát hiện.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "pst_q01_9",
            "type": "SINGLE_CHOICE",
            "content": "Nhà cung cấp X giao 60% linh kiện với tỉ lệ lỗi 2%, nhà cung cấp Y giao 40% với tỉ lệ lỗi 5%. Một linh kiện bị lỗi. Khả năng nó đến từ Y là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "5%"
              },
              {
                "id": "b",
                "text": "40%"
              },
              {
                "id": "c",
                "text": "62,5%"
              },
              {
                "id": "d",
                "text": "2%"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "$P(\\text{lỗi}) = 0{,}6 \\times 0{,}02 + 0{,}4 \\times 0{,}05 = 0{,}032$, nên xác suất cần tìm là $0{,}02/0{,}032 = 0{,}625$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "pst_q01_10",
            "type": "SINGLE_CHOICE",
            "content": "Mỗi đơn hàng bị giao trễ với xác suất 0,1, độc lập với nhau. Trong 5 đơn, xác suất có đúng 1 đơn trễ gần nhất với số nào?",
            "options": [
              {
                "id": "a",
                "text": "0,1"
              },
              {
                "id": "b",
                "text": "0,5"
              },
              {
                "id": "c",
                "text": "0,41"
              },
              {
                "id": "d",
                "text": "0,328"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "$C_5^1 \\times 0{,}1 \\times 0{,}9^4 \\approx 0{,}328$. Số 0,41 là xác suất có ít nhất 1 đơn trễ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i02_rv",
      "moduleId": "pst_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Biến ngẫu nhiên và hai cách mô tả nó",
      "summary": "Phân biệt rời rạc và liên tục, lập bảng phân phối xác suất, đọc hàm mật độ.",
      "externalUrl": "https://www.youtube.com/watch?v=BrWfeufLs6U",
      "contentText": "> Câu hỏi của bài: **xác suất để một sinh viên cao **đúng** 170 cm, không hơn không kém một chút nào, là bao nhiêu?**\n\nHọc xong bài này, bạn nhận ra biến rời rạc hay liên tục, lập được bảng phân phối và tính xác suất từ hàm mật độ *(CLO1, CLO2)*.\n\n## 1. Biến ngẫu nhiên là gì?\n\n**Biến ngẫu nhiên** (đại lượng ngẫu nhiên) là một quy tắc gán cho mỗi kết quả của thí nghiệm một con số. Ta ký hiệu bằng chữ in hoa $X, Y$, còn giá trị cụ thể bằng chữ thường $x, y$. Ví dụ, gọi $X$ là số ca cấp cứu trong một đêm. Trước khi đêm đó diễn ra, $X$ chưa xác định. Sáng hôm sau, ta có một giá trị $x$ như 7.\n\n| | Rời rạc | Liên tục |\n| :--- | :--- | :--- |\n| Giá trị | Đếm được: 0, 1, 2... | Lấp đầy một khoảng |\n| Thường đến từ | Phép **đếm** | Phép **đo** |\n| Ví dụ | Số đơn hàng, số ca bệnh, số câu đúng | Chiều cao, thời gian chờ, nồng độ thuốc |\n| Mô tả bằng | Bảng phân phối xác suất | Hàm mật độ |\n\n## 2. Bảng phân phối xác suất (biến rời rạc)\n\nBảng gồm hai dòng: các giá trị $x_i$ và xác suất $p_i = P(X = x_i)$. Một bảng đúng phải thỏa hai điều kiện: mọi $p_i \\ge 0$ và **tổng các** $p_i$ **bằng 1**. Hãy luôn cộng lại để tự kiểm tra.\n\n\n> [!EXAMPLE] Ví dụ 1: Số hộp móp trong 2 hộp lấy ra\n> Lô 10 hộp có 3 hộp móp, lấy cùng lúc 2 hộp. Gọi $X$ là số hộp móp lấy được. $X$ có thể là 0, 1 hoặc 2.\n> $P(X = 0) = \\frac{C_7^2}{C_{10}^2} = \\frac{21}{45} = \\frac{7}{15}$\n> $P(X = 1) = \\frac{C_3^1 C_7^1}{C_{10}^2} = \\frac{21}{45} = \\frac{7}{15}$\n> $P(X = 2) = \\frac{C_3^2}{C_{10}^2} = \\frac{3}{45} = \\frac{1}{15}$\n> **Kiểm tra:** $\\frac{7}{15} + \\frac{7}{15} + \\frac{1}{15} = 1$.\n\n## 3. Hàm mật độ xác suất (biến liên tục)\n\nBiến liên tục có vô số giá trị nên không lập bảng được. Ta dùng **hàm mật độ** $f(x)$ với hai điều kiện:\n\n$$f(x) \\ge 0 \\ \\forall x, \\qquad \\int_{-\\infty}^{+\\infty} f(x)\\,dx = 1$$\n\nXác suất là **diện tích** dưới đường cong: $P(a < X < b) = \\int_a^b f(x)\\,dx$. Một điểm không có diện tích, nên $P(X = a) = 0$ với mọi $a$. Đó là đáp án cho câu hỏi đầu bài: xác suất cao **đúng** 170 cm bằng 0. Trên thực tế, khi nói \"cao 170 cm\" ta đang làm tròn, tức là nói đến khoảng từ 169,5 đến 170,5, và khoảng này có xác suất dương.\n\nHệ quả: với biến liên tục, $P(a < X < b)$ và $P(a \\le X \\le b)$ bằng nhau. Với biến rời rạc thì **không**. Lưu ý thêm, $f(x)$ không phải là xác suất và có thể lớn hơn 1.\n\n> [!EXAMPLE] Ví dụ 2: Tìm hằng số và tính xác suất\n> Thời gian xử lý một hồ sơ (giờ) có mật độ $f(x) = kx^2$ khi $0 \\le x \\le 2$, và bằng 0 ở ngoài khoảng đó.\n> **Tìm** $k$: $\\int_0^2 kx^2\\,dx = \\frac{8k}{3} = 1$, nên $k = \\frac{3}{8}$.\n> **Xác suất mất hơn 1 giờ:** $P(X > 1) = \\int_1^2 \\frac{3}{8}x^2\\,dx = \\frac{8 - 1}{8} = 0{,}875$.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i02_cdf",
      "moduleId": "pst_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Hàm phân phối: \"không quá x\" có xác suất bao nhiêu?",
      "summary": "Định nghĩa, tính chất của hàm phân phối và cách chuyển qua lại với bảng phân phối, hàm mật độ.",
      "externalUrl": "https://www.youtube.com/watch?v=nMIV1fp41vk",
      "contentText": "> Câu hỏi của bài: **cửa hàng hứa giao hàng trong 45 phút. Để biết lời hứa đó có giữ được không, bạn cần đọc con số nào?**\n\nHọc xong bài này, bạn viết được hàm phân phối của một biến ngẫu nhiên và dùng nó để tính xác suất trên một khoảng *(CLO1, CLO2)*.\n\n## 1. Định nghĩa\n\n$$F(x) = P(X \\le x), \\quad x \\in \\mathbb{R}$$\n\n$F(x)$ gom toàn bộ xác suất nằm bên trái $x$, kể cả tại $x$. Lời hứa \"trong 45 phút\" chính là $F(45)$. Nếu $F(45) = 0{,}92$ thì cứ 100 đơn có khoảng 92 đơn đúng hẹn.\n\n> [!NOTE] Lưu ý khi đọc sách khác nhau\n> Một số giáo trình Việt Nam định nghĩa $F(x) = P(X < x)$. Với biến liên tục, hai cách cho kết quả giống nhau. Với biến rời rạc, hai cách khác nhau tại đúng điểm nhảy. Hãy xem giáo trình của bạn dùng cách nào và viết nhất quán trong bài thi.\n\n## 2. Bốn tính chất\n\n1. $0 \\le F(x) \\le 1$.\n2. $F$ **không giảm**: $a < b$ thì $F(a) \\le F(b)$.\n3. $F(-\\infty) = 0$, $F(+\\infty) = 1$.\n4. $P(a < X \\le b) = F(b) - F(a)$, và $P(X > a) = 1 - F(a)$.\n\nTính chất thứ tư là lý do ta cần $F$: có $F$ rồi thì mọi xác suất trên khoảng chỉ còn là phép trừ.\n\n## 3. Trường hợp rời rạc: hàm bậc thang\n\nCộng dồn xác suất từ trái sang phải. Với số hộp móp ở ví dụ 1:\n\n| Khoảng của $x$ | $F(x)$ |\n| :--- | :--- |\n| $x < 0$ | 0 |\n| $0 \\le x < 1$ | $7/15$ |\n| $1 \\le x < 2$ | $14/15$ |\n| $x \\ge 2$ | 1 |\n\nĐồ thị nhảy lên tại mỗi giá trị có thể của $X$, và **độ cao của bước nhảy** chính là xác suất tại điểm đó. Tại $x = 1$, bước nhảy là $14/15 - 7/15 = 7/15$.\n\n## 4. Trường hợp liên tục: tích phân và đạo hàm\n\n$$F(x) = \\int_{-\\infty}^{x} f(t)\\,dt, \\qquad f(x) = F'(x)$$\n\n\n> [!EXAMPLE] Ví dụ 3: Từ mật độ đến hàm phân phối\n> Tiếp tục ví dụ 2 với $f(x) = \\frac{3}{8}x^2$ trên $[0; 2]$.\n> **Ba đoạn của** $F$: $F(x) = 0$ khi $x < 0$; $F(x) = \\frac{x^3}{8}$ khi $0 \\le x \\le 2$; $F(x) = 1$ khi $x > 2$.\n> **Từ 0,5 đến 1,5 giờ:** $F(1{,}5) - F(0{,}5) = \\frac{3{,}375 - 0{,}125}{8} \\approx 0{,}406$.\n> **Hơn 1,5 giờ:** $1 - F(1{,}5) \\approx 0{,}578$.\n> **Tự kiểm tra:** đạo hàm $\\left(\\frac{x^3}{8}\\right)' = \\frac{3}{8}x^2$, đúng bằng $f(x)$ ban đầu.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i02_moments",
      "moduleId": "pst_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Tóm một biến ngẫu nhiên bằng vài con số",
      "summary": "Kỳ vọng, phương sai, độ lệch chuẩn, mod và trung vị.",
      "externalUrl": "https://www.youtube.com/watch?v=8VsyUwJM2do",
      "contentText": "> Câu hỏi của bài: **một vé số giá 10.000 đồng, cứ 1.000 vé có 1 vé trúng 5 triệu đồng. Nếu mua thật nhiều vé, trung bình mỗi vé bạn được hay mất bao nhiêu?**\n\nHọc xong bài này, bạn tính và diễn giải kỳ vọng, phương sai, độ lệch chuẩn, mod và trung vị của một biến ngẫu nhiên *(CLO1, CLO2, CLO4)*.\n\n## 1. Kỳ vọng: giá trị trung bình về lâu dài\n\n$$E(X) = \\sum_i x_i p_i \\quad \\text{rời rạc} \\qquad E(X) = \\int_{-\\infty}^{+\\infty} x f(x)\\,dx \\quad \\text{liên tục}$$\n\nKỳ vọng là trung bình có trọng số, với trọng số là xác suất. Nó **không nhất thiết** là một giá trị mà $X$ có thể nhận. Với vé số trên, tiền trúng trung bình là $5.000.000 \\times 0{,}001 = 5.000$ đồng. Trừ tiền vé 10.000 đồng, bạn **mất trung bình 5.000 đồng mỗi vé**.\n\nTính chất hay dùng: $E(aX + b) = aE(X) + b$ và $E(X + Y) = E(X) + E(Y)$ với **mọi** $X, Y$.\n\n## 2. Phương sai và độ lệch chuẩn: mức dao động\n\n$$Var(X) = E\\left[(X - E(X))^2\\right] = E(X^2) - [E(X)]^2, \\qquad \\sigma(X) = \\sqrt{Var(X)}$$\n\nNhiều giáo trình viết phương sai là $D(X)$. Phương sai có đơn vị bình phương, khó hình dung, nên khi diễn giải ta dùng **độ lệch chuẩn**, cùng đơn vị với $X$. Tính chất: $Var(aX + b) = a^2 Var(X)$. Cộng thêm hằng số $b$ không làm dữ liệu phân tán hơn. $Var(X + Y) = Var(X) + Var(Y)$ khi $X, Y$ **độc lập**.\n\n## 3. Mod và trung vị\n\n- **Mod** $Mod(X)$: giá trị có xác suất lớn nhất (rời rạc) hoặc nơi $f(x)$ đạt cực đại (liên tục).\n- **Trung vị** $Med(X)$: điểm $m$ chia đôi xác suất: $P(X \\le m) \\ge 0{,}5$ và $P(X \\ge m) \\ge 0{,}5$. Với biến liên tục, giải $F(m) = 0{,}5$.\n\nKhi phân phối lệch, như thu nhập hay thời gian chờ, trung vị mô tả \"người ở giữa\" tốt hơn kỳ vọng.\n\n\n> [!EXAMPLE] Ví dụ 4: Biến rời rạc: số hộp móp\n> Dùng bảng ở ví dụ 1: $P(0) = P(1) = 7/15$, $P(2) = 1/15$.\n> $E(X) = 0 \\cdot \\frac{7}{15} + 1 \\cdot \\frac{7}{15} + 2 \\cdot \\frac{1}{15} = 0{,}6$\n> $E(X^2) = 0 + \\frac{7}{15} + \\frac{4}{15} \\approx 0{,}733$\n> $Var(X) \\approx 0{,}733 - 0{,}6^2 = 0{,}373$, $\\sigma(X) \\approx 0{,}611$\n> **Mod:** 0 và 1, vì hai giá trị này có xác suất bằng nhau và lớn nhất. **Trung vị:** 1.\n\n> [!EXAMPLE] Ví dụ 5: Biến liên tục: thời gian xử lý hồ sơ\n> Với $f(x) = \\frac{3}{8}x^2$ trên $[0; 2]$:\n> $E(X) = \\int_0^2 \\frac{3}{8}x^3\\,dx = 1{,}5$, $\\quad E(X^2) = \\int_0^2 \\frac{3}{8}x^4\\,dx = 2{,}4$\n> $Var(X) = 2{,}4 - 1{,}5^2 = 0{,}15$, $\\quad \\sigma(X) \\approx 0{,}387$\n> **Trung vị:** $\\frac{m^3}{8} = 0{,}5$ nên $m = \\sqrt[3]{4} \\approx 1{,}587$. **Mod** là 2, nơi mật độ cao nhất.\n> **Diễn giải:** trung bình một hồ sơ mất 1,5 giờ, thường lệch khoảng 0,4 giờ so với mức đó.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i02_binpois",
      "moduleId": "pst_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.4: Đếm số lần xảy ra: phân phối nhị thức và phân phối Poisson",
      "summary": "Điều kiện áp dụng, công thức, kỳ vọng, phương sai và cách xấp xỉ nhị thức bằng Poisson.",
      "externalUrl": "https://www.youtube.com/watch?v=HFdjtV24xV4",
      "contentText": "> Câu hỏi của bài: **\"số bệnh nhân khỏi trong 10 người\" và \"số cuộc gọi đến trong 1 giờ\" đều là phép đếm. Vì sao phải dùng hai phân phối khác nhau?**\n\nHọc xong bài này, bạn nhận ra bài toán nhị thức hay Poisson, tính xác suất và đọc được kỳ vọng *(CLO1, CLO2, CLO4)*.\n\n## 1. Phân phối nhị thức $B(n; p)$\n\nDùng khi có đủ bốn dấu hiệu: số phép thử $n$ cố định, các phép thử **độc lập**, mỗi phép thử chỉ có hai kết quả, và xác suất thành công $p$ không đổi. $X$ là số lần thành công. Công thức chính là công thức Bernoulli ở bài 1.5:\n\n$$P(X = k) = C_n^k p^k (1-p)^{n-k}, \\qquad E(X) = np, \\qquad Var(X) = np(1-p)$$\n\n**Giá trị chắc chắn nhất** (mod) là số nguyên $k_0$ thỏa $np + p - 1 \\le k_0 \\le np + p$.\n\n\n> [!EXAMPLE] Ví dụ 6: Hiệu quả điều trị\n> Một phác đồ có tỉ lệ khỏi là 80%. Điều trị cho 10 người, kết quả của mỗi người độc lập. $X \\sim B(10; 0{,}8)$.\n> **Đúng 8 người khỏi:** $C_{10}^8 \\times 0{,}8^8 \\times 0{,}2^2 \\approx 0{,}302$.\n> **Ít nhất 8 người khỏi:** $P(8) + P(9) + P(10) \\approx 0{,}302 + 0{,}268 + 0{,}107 \\approx 0{,}678$.\n> **Trung bình và độ lệch chuẩn:** $E(X) = 8$, $\\sigma(X) = \\sqrt{1{,}6} \\approx 1{,}26$.\n> **Mod:** $7{,}8 \\le k_0 \\le 8{,}8$ nên $k_0 = 8$.\n> **Lưu ý:** dù tỉ lệ khỏi là 80%, việc có đúng 8 người khỏi chỉ xảy ra trong khoảng 30% trường hợp.\n\n## 2. Phân phối Poisson $P(\\lambda)$\n\nDùng để đếm số lần một sự kiện xảy ra trong **một khoảng thời gian hoặc không gian**, khi các lần xảy ra độc lập và có tốc độ trung bình $\\lambda$ ổn định. Ở đây không có \"số phép thử\" $n$, và đó là câu trả lời cho câu hỏi đầu bài.\n\n$$P(X = k) = \\frac{e^{-\\lambda} \\lambda^k}{k!}, \\quad k = 0, 1, 2, \\ldots \\qquad E(X) = Var(X) = \\lambda$$\n\n**Đổi khoảng thì đổi** $\\lambda$. Nếu mỗi giờ có trung bình 3 cuộc gọi thì 2 giờ có $\\lambda = 6$, còn 20 phút có $\\lambda = 1$.\n\n\n> [!EXAMPLE] Ví dụ 7: Tổng đài và dây chuyền sản xuất\n> **Tổng đài** nhận trung bình 3 cuộc gọi mỗi giờ.\n> **Không có cuộc nào trong 1 giờ:** $e^{-3} \\approx 0{,}050$.\n> **Có ít nhất 2 cuộc:** $1 - e^{-3} - 3e^{-3} \\approx 0{,}801$.\n> **Dây chuyền** làm 1.000 sản phẩm, tỉ lệ lỗi 0,002. Đúng ra là $B(1.000; 0{,}002)$, nhưng $n$ lớn và $p$ nhỏ nên ta xấp xỉ bằng Poisson với $\\lambda = np = 2$.\n> **Không có sản phẩm lỗi:** $e^{-2} \\approx 0{,}1353$, rất sát giá trị chính xác $0{,}998^{1000} \\approx 0{,}1351$.\n\nMuốn luyện thêm dạng này, hãy xem video [Bài tập quy luật Poisson](https://www.youtube.com/watch?v=SEqAlUIzpqk).",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i02_normal",
      "moduleId": "pst_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.5: Đường cong hình chuông: phân phối chuẩn",
      "summary": "Chuẩn hóa, tra bảng, quy tắc ba sigma và xấp xỉ nhị thức bằng phân phối chuẩn.",
      "externalUrl": "https://www.youtube.com/watch?v=ewnkSz4HBHQ",
      "contentText": "> Câu hỏi của bài: **nam thanh niên 18 tuổi ở Việt Nam cao trung bình 168,1 cm. Có khoảng bao nhiêu phần trăm cao hơn 175 cm?**\n\nHọc xong bài này, bạn chuẩn hóa một biến có phân phối chuẩn, tính xác suất trên một khoảng và tìm ngược giá trị từ xác suất *(CLO1, CLO2, CLO4)*.\n\n## 1. Phân phối chuẩn $N(\\mu; \\sigma^2)$\n\n$$f(x) = \\frac{1}{\\sigma\\sqrt{2\\pi}} \\, e^{-\\frac{(x-\\mu)^2}{2\\sigma^2}}$$\n\nĐường cong đối xứng qua $\\mu$, nên kỳ vọng, trung vị và mod trùng nhau. $\\mu$ quyết định **vị trí**, $\\sigma$ quyết định **độ rộng**: $\\sigma$ càng lớn, chuông càng thấp và bè ra. Chiều cao, sai số đo và nhiều đại lượng được tạo nên từ rất nhiều tác động nhỏ thường gần với phân phối này.\n\n## 2. Chuẩn hóa\n\n$$Z = \\frac{X - \\mu}{\\sigma} \\sim N(0; 1), \\qquad P(X \\le x) = \\Phi\\left(\\frac{x - \\mu}{\\sigma}\\right)$$\n\n$Z$ cho biết $x$ cách trung bình **bao nhiêu độ lệch chuẩn**. Nhờ đó chỉ cần một bảng số cho mọi phân phối chuẩn. Vì đối xứng nên $\\Phi(-z) = 1 - \\Phi(z)$.\n\n> [!NOTE] Hai loại bảng tra\n> Khóa này dùng $\\Phi(z) = P(Z \\le z)$, giống hàm `NORM.S.DIST(z,TRUE)` trong Excel. Nhiều sách Việt Nam dùng **hàm Laplace** $\\varphi(z) = P(0 \\le Z \\le z)$. Liên hệ: $\\Phi(z) = 0{,}5 + \\varphi(z)$ khi $z \\ge 0$. Trước khi tra, hãy nhìn dòng $z = 0$: bảng cho 0,5 là bảng $\\Phi$, bảng cho 0 là bảng Laplace.\n\n\n> [!EXAMPLE] Ví dụ 8: Chiều cao thanh niên\n> Tổng điều tra dinh dưỡng 2019 - 2020 cho $\\mu = 168{,}1$ cm. Giả sử $\\sigma = 6$ cm (báo cáo tóm tắt không nêu con số này) và chiều cao có phân phối chuẩn.\n> **Cao hơn 175 cm:** $z = \\frac{175 - 168{,}1}{6} = 1{,}15$, nên $P = 1 - 0{,}8749 \\approx 12{,}5\\%$.\n> **Từ 160 đến 175 cm:** $\\Phi(1{,}15) - \\Phi(-1{,}35) = 0{,}8749 - 0{,}0885 \\approx 0{,}786$.\n> **10% cao nhất bắt đầu từ đâu?** Tìm $z$ sao cho $\\Phi(z) = 0{,}9$, được $z \\approx 1{,}28$. Vậy $x = 168{,}1 + 1{,}28 \\times 6 \\approx 175{,}8$ cm.\n\n## 3. Quy tắc ba sigma\n\nVới mọi phân phối chuẩn: khoảng **68,3%** giá trị nằm trong $\\mu \\pm \\sigma$, khoảng **95,4%** trong $\\mu \\pm 2\\sigma$ và khoảng **99,7%** trong $\\mu \\pm 3\\sigma$. Một giá trị nằm ngoài ba sigma là rất hiếm, nên các nhà máy dùng ngưỡng này để cảnh báo máy chạy sai.\n\n## 4. Xấp xỉ nhị thức bằng phân phối chuẩn\n\nKhi $np \\ge 5$ và $n(1-p) \\ge 5$, ta có $B(n; p) \\approx N(np; np(1-p))$. Vì chuyển từ đếm sang đo, ta nới biên thêm 0,5 (hiệu chỉnh liên tục). Ví dụ, $X \\sim B(100; 0{,}2)$ có $\\mu = 20$, $\\sigma = 4$. Khi đó $P(X \\le 15) \\approx \\Phi\\left(\\frac{15{,}5 - 20}{4}\\right) \\approx \\Phi(-1{,}13) \\approx 0{,}129$, khớp với giá trị chính xác 0,129. Đây là nền tảng cho ước lượng và kiểm định tỉ lệ ở chương 4 và 5.\n\n\n> [!TIP] Góc nhìn Việt Nam: tai nạn giao thông và phân phối Poisson\n> Trong 11 tháng năm 2026, cả nước xảy ra bình quân 43 vụ tai nạn giao thông mỗi ngày, tức khoảng 1,8 vụ mỗi giờ. Nếu dùng mô hình Poisson với $\\lambda = 1{,}8$, xác suất một giờ không có vụ nào là $e^{-1{,}8} \\approx 0{,}165$, còn xác suất có từ 4 vụ trở lên là khoảng 0,109.\n> **Điểm cần nghi ngờ:** tốc độ tai nạn không đều trong ngày. Giờ cao điểm và ban đêm khác nhau, nên một $\\lambda$ chung cho mọi giờ chỉ là gần đúng.\n> Nguồn: [Cục Thống kê, báo cáo 11 tháng năm 2026](https://www.nso.gov.vn/bai-top/2026/12/bao-cao-tinh-hinh-kinh-te-xa-hoi-thang-muoi-mot-va-11-thang-nam-2026/).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Quên kiểm tra tổng xác suất bằng 1** khi lập bảng hoặc tìm hằng số $k$.\n> **Nhầm** $E(X^2)$ **với** $[E(X)]^2$. Phương sai là hiệu của hai số này, không bao giờ âm.\n> **Quên đổi** $\\lambda$ khi đề đổi từ 1 giờ sang 30 phút.\n> **Đọc** $N(50; 16)$ **là** $\\sigma = 16$. Số thứ hai là phương sai, nên $\\sigma = 4$.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. $X$ nhận giá trị 1, 2, 3 với xác suất 0,2, 0,5 và $a$. Tìm $a$, $E(X)$ và $Var(X)$.\n2. Một trang web có trung bình 4 lượt đăng ký mỗi phút. Xác suất có đúng 2 lượt đăng ký trong một phút là bao nhiêu?\n3. Điểm thi $X \\sim N(6; 1)$. Tỉ lệ thí sinh đạt từ 7,5 trở lên là bao nhiêu? Tỉ lệ từ 5 đến 7,5 là bao nhiêu?\n\n\n*Đáp án: (1)* $a = 0{,}3$, $E(X) = 2{,}1$, $Var(X) = 4{,}9 - 4{,}41 = 0{,}49$*. (2) khoảng 0,147. (3) khoảng 0,0668 và 0,7745.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax, Introductory Statistics 2e](https://openstax.org/books/introductory-statistics-2e/pages/4-introduction), chương 4 về biến rời rạc, và [chương 6 về phân phối chuẩn](https://openstax.org/books/introductory-statistics-2e/pages/6-introduction).\n- [Seeing Theory, Brown University](https://seeing-theory.brown.edu/): hình động về biến ngẫu nhiên và phân phối (tiếng Anh).",
      "config": {},
      "estimatedMinutes": 32,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i02_fc",
      "moduleId": "pst_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Biến ngẫu nhiên và phân phối (9 thẻ)",
      "summary": "Công thức và điều kiện áp dụng của chương 2.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "pst_fc02_1",
            "front": "Hai điều kiện của bảng phân phối xác suất",
            "back": "Mọi $p_i \\ge 0$ và tổng các $p_i$ bằng 1"
          },
          {
            "id": "pst_fc02_2",
            "front": "$P(X = a)$ của biến liên tục bằng bao nhiêu?",
            "back": "Bằng 0, vì một điểm không có diện tích"
          },
          {
            "id": "pst_fc02_3",
            "front": "Hàm phân phối $F(x)$",
            "back": "$F(x) = P(X \\le x)$, và $P(a < X \\le b) = F(b) - F(a)$"
          },
          {
            "id": "pst_fc02_4",
            "front": "Công thức tính nhanh phương sai",
            "back": "$Var(X) = E(X^2) - [E(X)]^2$"
          },
          {
            "id": "pst_fc02_5",
            "front": "$Var(aX + b)$ bằng gì?",
            "back": "$a^2 Var(X)$, hằng số $b$ không ảnh hưởng"
          },
          {
            "id": "pst_fc02_6",
            "front": "Bốn dấu hiệu của phân phối nhị thức",
            "back": "$n$ cố định, độc lập, hai kết quả, $p$ không đổi"
          },
          {
            "id": "pst_fc02_7",
            "front": "Kỳ vọng và phương sai của $P(\\lambda)$",
            "back": "Cùng bằng $\\lambda$"
          },
          {
            "id": "pst_fc02_8",
            "front": "Công thức chuẩn hóa",
            "back": "$Z = \\frac{X - \\mu}{\\sigma}$"
          },
          {
            "id": "pst_fc02_9",
            "front": "Quy tắc ba sigma",
            "back": "Khoảng 68,3%, 95,4% và 99,7% giá trị nằm trong 1, 2 và 3 độ lệch chuẩn quanh trung bình"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i02_quiz",
      "moduleId": "pst_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Đại lượng ngẫu nhiên (10 câu • 20 phút)",
      "summary": "Kiểm tra bảng phân phối, kỳ vọng, phương sai, nhị thức, Poisson và phân phối chuẩn.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "pst_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Đại lượng nào là biến ngẫu nhiên liên tục?",
            "options": [
              {
                "id": "a",
                "text": "Thời gian chờ khám"
              },
              {
                "id": "b",
                "text": "Số bệnh nhân đến khám trong ngày"
              },
              {
                "id": "c",
                "text": "Số lỗi chính tả trong một trang"
              },
              {
                "id": "d",
                "text": "Số lần gieo được mặt sấp trong 10 lần"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thời gian được đo và có thể nhận mọi giá trị trong một khoảng. Ba đại lượng còn lại có được bằng phép đếm.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "pst_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Hàm mật độ $f(x)$ của biến liên tục phải thỏa điều kiện nào?",
            "options": [
              {
                "id": "a",
                "text": "$f(x) \\le 1$ với mọi $x$"
              },
              {
                "id": "b",
                "text": "$f(x) \\ge 0$ và diện tích dưới đường cong bằng 1"
              },
              {
                "id": "c",
                "text": "$f(x)$ luôn tăng"
              },
              {
                "id": "d",
                "text": "$f(x) = P(X = x)$"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mật độ có thể lớn hơn 1 ở một vài nơi, miễn tổng diện tích bằng 1. Hàm luôn không giảm là hàm phân phối $F(x)$.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "pst_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Nếu $X$ có phân phối Poisson với tham số $\\lambda$ thì phương sai của $X$ là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "$\\lambda^2$"
              },
              {
                "id": "b",
                "text": "$\\sqrt{\\lambda}$"
              },
              {
                "id": "c",
                "text": "$\\lambda$"
              },
              {
                "id": "d",
                "text": "$1/\\lambda$"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Phân phối Poisson có kỳ vọng và phương sai cùng bằng $\\lambda$. Căn bậc hai của $\\lambda$ là độ lệch chuẩn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "pst_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "$X$ nhận các giá trị 0, 1, 2 với xác suất 0,5, 0,3, 0,2. Tính $E(X)$.",
            "options": [
              {
                "id": "a",
                "text": "1"
              },
              {
                "id": "b",
                "text": "0,61"
              },
              {
                "id": "c",
                "text": "1,1"
              },
              {
                "id": "d",
                "text": "0,7"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "$0 \\times 0{,}5 + 1 \\times 0{,}3 + 2 \\times 0{,}2 = 0{,}7$. Số 1 là trung bình cộng của ba giá trị, không tính trọng số.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "pst_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Biết $Var(X) = 4$. Tính $Var(3X + 5)$.",
            "options": [
              {
                "id": "a",
                "text": "12"
              },
              {
                "id": "b",
                "text": "36"
              },
              {
                "id": "c",
                "text": "17"
              },
              {
                "id": "d",
                "text": "41"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$Var(aX + b) = a^2 Var(X) = 9 \\times 4 = 36$. Hằng số 5 không làm thay đổi phương sai.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "pst_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Trường hợp nào dùng được phân phối nhị thức?",
            "options": [
              {
                "id": "a",
                "text": "Hỏi 20 khách chọn độc lập, đếm người hài lòng, mỗi người hài lòng với xác suất 0,7"
              },
              {
                "id": "b",
                "text": "Lấy 5 hộp không hoàn lại từ lô 12 hộp, đếm hộp hỏng"
              },
              {
                "id": "c",
                "text": "Đếm số xe qua cầu trong một giờ"
              },
              {
                "id": "d",
                "text": "Đo thời gian giao của 20 đơn hàng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Có $n$ cố định, độc lập, hai kết quả và $p$ không đổi. Lấy không hoàn lại từ lô nhỏ làm $p$ thay đổi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "pst_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "Cho $X \\sim N(50; 16)$. Độ lệch chuẩn của $X$ là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "16"
              },
              {
                "id": "b",
                "text": "50"
              },
              {
                "id": "c",
                "text": "256"
              },
              {
                "id": "d",
                "text": "4"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tham số thứ hai là phương sai $\\sigma^2 = 16$, nên $\\sigma = 4$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "pst_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Một quầy thuốc có trung bình 4 khách mỗi giờ, theo phân phối Poisson. Xác suất có ít nhất 1 khách trong 30 phút là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "0,135"
              },
              {
                "id": "b",
                "text": "0,982"
              },
              {
                "id": "c",
                "text": "0,865"
              },
              {
                "id": "d",
                "text": "0,271"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Với 30 phút, $\\lambda = 2$. Xác suất cần tìm là $1 - e^{-2} \\approx 0{,}865$. Số 0,982 là do quên đổi $\\lambda$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "pst_q02_9",
            "type": "SINGLE_CHOICE",
            "content": "Khối lượng gói hàng có phân phối $N(50; 16)$ (kg). Tỉ lệ gói nặng hơn 58 kg là khoảng bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "2,3%"
              },
              {
                "id": "b",
                "text": "15,9%"
              },
              {
                "id": "c",
                "text": "30,9%"
              },
              {
                "id": "d",
                "text": "97,7%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$z = (58 - 50)/4 = 2$, $1 - \\Phi(2) \\approx 0{,}0228$. Nếu chia nhầm cho 16 sẽ ra 30,9%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "pst_q02_10",
            "type": "SINGLE_CHOICE",
            "content": "Gói bảo hành giá 300 nghìn đồng. Trong thời hạn, 8% máy cần sửa nhỏ (tốn 2.000 nghìn đồng) và 2% cần sửa lớn (tốn 4.000 nghìn đồng). Trung bình công ty lãi bao nhiêu mỗi gói?",
            "options": [
              {
                "id": "a",
                "text": "Lỗ 5.700 nghìn đồng"
              },
              {
                "id": "b",
                "text": "Lãi 60 nghìn đồng"
              },
              {
                "id": "c",
                "text": "Lãi 300 nghìn đồng"
              },
              {
                "id": "d",
                "text": "Lãi 240 nghìn đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chi phí trung bình là $0{,}08 \\times 2.000 + 0{,}02 \\times 4.000 = 240$, nên lãi $300 - 240 = 60$ nghìn đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i02_plan",
      "moduleId": "pst_m02",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1, cá nhân: Kế hoạch học tập và sáu bài toán xác suất",
      "summary": "Tuần 3 đến 4: tự chẩn đoán, lập lịch học và giải sáu bài toán có trình bày đủ bước.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-0 (không dùng AI).** Bài này luyện tay và luyện cách nghĩ, giống điều kiện trong phòng thi. Bạn được dùng máy tính cầm tay, bảng số và sách. Không dùng AI để giải, gợi ý lời giải hoặc kiểm tra đáp án.\n\n## Yêu cầu\n\nLàm cá nhân, tuần 3 đến tuần 4, trước bài đánh giá giữa kỳ. Bài gồm hai phần *(CLO1, CLO2, CLO3, CLO5)*.\n\n### Phần A. Kế hoạch học tập (1 trang)\n\n1. **Tự chẩn đoán:** làm lại quiz Chương 1 và Chương 2, ghi điểm và ba dạng bài bạn hay sai.\n2. **Lịch đến hết môn:** mỗi tuần ghi số giờ tự học, việc cụ thể và cách biết mình đã đạt. Ví dụ: \"làm 8 bài Bayes, đúng ít nhất 6\".\n3. **Phương án dự phòng:** nếu một tuần bị mất 3 giờ học thì bù thế nào?\n\n### Phần B. Sáu bài toán\n\nVới mỗi bài, viết đủ bốn dòng: **dữ kiện**, **công thức chọn và lý do**, **tính toán**, **kết luận bằng lời**.\n\n1. Có 7 dược sĩ và 5 điều dưỡng. Chọn 4 người đi công tác, trong đó có đúng 2 dược sĩ. Có bao nhiêu cách?\n2. Một lô có 12 hộp thuốc, trong đó 3 hộp hết hạn. Lấy ngẫu nhiên 2 hộp. Tính xác suất có ít nhất một hộp hết hạn.\n3. Bệnh có tỉ lệ mắc 4%. Xét nghiệm có độ nhạy 95% và độ đặc hiệu 92%. Tính xác suất một người dương tính thật sự mắc bệnh.\n4. $X$ nhận giá trị 0, 1, 2, 3 với xác suất 0,2; 0,4; $a$; 0,1. Tìm $a$, rồi tính $E(X)$ và $Var(X)$.\n5. Tổng đài nhận trung bình 3 cuộc gọi mỗi phút, theo phân phối Poisson. Tính xác suất có không quá 2 cuộc trong một phút.\n6. Tự đặt một bài toán về phân phối chuẩn lấy từ ngành học của bạn, rồi giải. Ghi rõ số nào là giả định.\n\n**Trước khi nộp, hãy tự kiểm tra:** mọi xác suất đều nằm giữa 0 và 1; bảng phân phối có tổng bằng 1; kết quả làm tròn đến 3 chữ số thập phân.\n\n**Về cách đánh giá:** theo đề cương, điểm chính thức của môn học lấy hoàn toàn từ bài trắc nghiệm. Bài tập này do ban biên tập thêm vào để luyện CLO3 và CLO5. Nếu bạn học tại trường, hãy theo yêu cầu của giảng viên.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Kế hoạch học tập (CLO3)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Có chẩn đoán, việc cụ thể theo tuần, tiêu chí đạt và phương án dự phòng."
          },
          {
            "criterion": "Chọn đúng công thức và nêu lý do (CLO1)",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Gọi tên biến cố hoặc biến ngẫu nhiên, nêu điều kiện áp dụng của công thức."
          },
          {
            "criterion": "Tính toán và diễn giải (CLO2)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Kết quả đúng, làm tròn hợp lý, có câu kết luận bằng lời cho từng bài."
          },
          {
            "criterion": "Cẩn thận và trung thực (CLO5)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Trình bày rõ, có tự kiểm tra, không dùng AI, đúng hạn."
          }
        ]
      },
      "estimatedMinutes": 180,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i03_sample",
      "moduleId": "pst_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Hỏi ai để biết về tất cả? Tổng thể, mẫu và cách lấy mẫu",
      "summary": "Phân biệt mẫu ngẫu nhiên với mẫu cụ thể và chọn phương pháp lấy mẫu phù hợp.",
      "externalUrl": "https://www.youtube.com/watch?v=50Jcz11vQ3k",
      "contentText": "> Câu hỏi của bài: **bạn muốn biết sinh viên trường mình tự học bao nhiêu giờ mỗi tuần. Đứng ở cửa thư viện hỏi 50 người có được không?**\n\nHọc xong bài này, bạn xác định tổng thể, mẫu, đơn vị khảo sát và lập kế hoạch lấy mẫu không bị lệch *(CLO1, CLO3, CLO5)*.\n\n## 1. Tổng thể và mẫu\n\n**Tổng thể** (tập hợp thống kê) là toàn bộ đối tượng cần nghiên cứu, có $N$ phần tử. **Mẫu** là $n$ phần tử lấy ra từ tổng thể để khảo sát. Ta dùng mẫu vì khảo sát hết quá tốn kém, mất thời gian, hoặc vì phép thử làm hỏng sản phẩm, như thử độ bền của bóng đèn.\n\n| Đặc trưng | Tổng thể (cố định, thường chưa biết) | Mẫu (tính được, thay đổi theo mẫu) |\n| :--- | :---: | :---: |\n| Trung bình | $\\mu$ | $\\overline{x}$ |\n| Phương sai | $\\sigma^2$ | $s^2$ |\n| Tỉ lệ | $p$ | $f$ |\n\n## 2. Mẫu ngẫu nhiên và mẫu cụ thể\n\n**Trước khi** khảo sát, giá trị của người thứ $i$ chưa biết, nên nó là một biến ngẫu nhiên $X_i$. **Mẫu ngẫu nhiên** cỡ $n$ là bộ $(X_1, X_2, \\ldots, X_n)$ gồm các biến **độc lập** và có **cùng phân phối** với $X$. **Sau khi** khảo sát, ta có bộ số $(x_1, x_2, \\ldots, x_n)$, gọi là **mẫu cụ thể**.\n\nVì sao phải phân biệt? Vì $\\overline{X}$ (chữ hoa) là biến ngẫu nhiên, có kỳ vọng và phương sai. Còn $\\overline{x}$ (chữ thường) chỉ là một con số. Toàn bộ chương 4 và 5 dựa vào phân phối của $\\overline{X}$.\n\n## 3. Các phương pháp lấy mẫu\n\n| Phương pháp | Cách làm | Hợp khi |\n| :--- | :--- | :--- |\n| Ngẫu nhiên đơn giản | Đánh số rồi bốc thăm hoặc dùng máy chọn số | Có danh sách đầy đủ, tổng thể khá đồng đều |\n| Hệ thống | Chọn ngẫu nhiên điểm đầu, sau đó cứ cách $k = N/n$ người lấy một người | Danh sách dài, không có chu kỳ |\n| Phân tầng | Chia thành nhóm giống nhau bên trong, rồi lấy ở **mỗi** nhóm | Các nhóm khác nhau rõ, như các năm học |\n| Cụm | Chia thành cụm, chọn **vài** cụm rồi khảo sát trong cụm đó | Đối tượng ở rải rác, đi lại tốn kém |\n\n**Lấy mẫu thuận tiện** (gặp ai hỏi nấy) nhanh nhưng dễ lệch, và công thức ở chương 4, 5 không bảo đảm đúng cho loại mẫu này. Câu hỏi đầu bài là ví dụ: người đến thư viện thường tự học nhiều hơn mức chung, nên trung bình thu được sẽ quá cao. Hỏi 500 người ở cùng chỗ đó **không** sửa được độ lệch.\n\n\n> [!EXAMPLE] Ví dụ 1: Lập kế hoạch lấy mẫu phân tầng\n> Trường có 10.000 sinh viên: năm nhất 4.000, năm hai 3.000, năm ba 2.000, năm tư 1.000. Cần mẫu $n = 200$ theo tỉ lệ.\n> **Tỉ lệ lấy mẫu:** $200/10.000 = 2\\%$.\n> **Số người mỗi tầng:** 80, 60, 40 và 20, tổng là 200.\n> **Việc cần ghi trong kế hoạch:** ai lấy danh sách, chọn số bằng công cụ gì, gọi lại mấy lần khi không liên lạc được, và ngày hoàn thành.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i03_table",
      "moduleId": "pst_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Biến một đống số thành bảng dễ đọc",
      "summary": "Bảng phân phối tần số thực nghiệm, bảng ghép lớp và biểu đồ tần số.",
      "externalUrl": "https://www.youtube.com/watch?v=Z0hhgSUzyzY",
      "contentText": "> Câu hỏi của bài: **bạn có 50 con số về giờ tự học, gần như không số nào trùng nhau. Làm sao để nhìn một lần là thấy được hình dạng của dữ liệu?**\n\nHọc xong bài này, bạn lập được bảng tần số, tần suất, bảng ghép lớp và chọn đúng biểu đồ *(CLO1, CLO2, CLO5)*.\n\n## 1. Bảng phân phối tần số thực nghiệm\n\nKhi biến có **ít giá trị khác nhau**, chỉ cần liệt kê từng giá trị $x_i$ và đếm số lần xuất hiện $n_i$ (**tần số**). **Tần suất** là $f_i = n_i/n$. Luôn có $\\sum n_i = n$ và $\\sum f_i = 1$.\n\n\n> [!EXAMPLE] Ví dụ 2: Số ngày nghỉ ốm trong quý của 30 nhân viên\n> **Số ngày** $x_i$: 0, 1, 2, 3, 4.\n> **Tần số** $n_i$: 9, 11, 6, 3, 1 (tổng 30).\n> **Tần suất** $f_i$: 0,300; 0,367; 0,200; 0,100; 0,033.\n> **Đọc bảng:** phổ biến nhất là nghỉ 1 ngày. Có $9 + 11 + 6 = 26$ người nghỉ không quá 2 ngày, tức khoảng 86,7%.\n\n## 2. Bảng ghép lớp\n\nKhi biến liên tục hoặc có quá nhiều giá trị, ta chia dữ liệu thành các **lớp** (khoảng):\n\n1. Tìm giá trị nhỏ nhất và lớn nhất.\n2. Chọn số lớp $k$, thường từ 5 đến 10. Có thể tham khảo quy tắc Sturges $k \\approx 1 + 3{,}322 \\log_{10} n$, nhưng nên ưu tiên con số tròn, dễ đọc.\n3. Tính độ rộng $h \\approx (x_{\\max} - x_{\\min})/k$, làm tròn **lên** để phủ hết dữ liệu.\n4. Dùng khoảng nửa mở $[a; b)$ để mỗi số chỉ thuộc **một** lớp.\n5. Đếm tần số và ghi **giá trị giữa lớp** $x_i = (a + b)/2$, dùng để tính toán về sau.\n\n\n> [!EXAMPLE] Ví dụ 3: Giờ tự học mỗi tuần của 50 sinh viên\n> Dữ liệu (minh họa) nhỏ nhất là 0,5 giờ, lớn nhất là 19,5 giờ. Sturges gợi ý khoảng 6,6 lớp, nhưng ta chọn 5 lớp rộng 4 giờ cho dễ đọc, vì $(19{,}5 - 0{,}5)/5 = 3{,}8$, làm tròn lên 4.\n> **Kết quả ở bảng bên dưới sẽ được dùng xuyên suốt đến hết chương 5.**\n\n| Lớp (giờ) | Giá trị giữa $x_i$ | Tần số $n_i$ | Tần suất |\n| :---: | :---: | :---: | :---: |\n| $[0; 4)$ | 2 | 4 | 0,08 |\n| $[4; 8)$ | 6 | 11 | 0,22 |\n| $[8; 12)$ | 10 | 18 | 0,36 |\n| $[12; 16)$ | 14 | 12 | 0,24 |\n| $[16; 20)$ | 18 | 5 | 0,10 |\n| **Tổng** | | **50** | **1,00** |\n\n## 3. Chọn biểu đồ\n\n- **Biểu đồ cột** cho biến rời rạc hoặc phân loại: các cột **tách rời**.\n- **Biểu đồ tần số (histogram)** cho dữ liệu ghép lớp: các cột **liền nhau**. Nếu các lớp rộng bằng nhau, chiều cao tỉ lệ với tần số.\n\nVới bảng trên, histogram có một đỉnh ở lớp $[8; 12)$ và giảm dần về hai phía, khá giống hình chuông. Đó là dấu hiệu tốt trước khi dùng các công thức dựa trên phân phối chuẩn. Ghép lớp cũng có cái giá: ta mất giá trị gốc, nên các đặc trưng tính từ bảng ghép lớp chỉ là **gần đúng**.",
      "config": {},
      "estimatedMinutes": 22,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i03_stats",
      "moduleId": "pst_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Năm con số nói thay cho cả mẫu",
      "summary": "Trung bình mẫu, phương sai mẫu, phương sai mẫu điều chỉnh, tỉ lệ mẫu, sai số chuẩn và cách bấm máy.",
      "externalUrl": "https://www.youtube.com/watch?v=o_acceE1q94",
      "contentText": "> Câu hỏi của bài: **máy tính cầm tay cho hai con số độ lệch chuẩn khác nhau,** $\\sigma_x$ **và** $s_x$**. Bạn phải lấy con số nào?**\n\nHọc xong bài này, bạn tính được các đặc trưng mẫu từ bảng tần số và giải thích vì sao chia cho $n - 1$ *(CLO1, CLO2)*.\n\n## 1. Các công thức\n\n| Đặc trưng | Công thức với bảng tần số |\n| :--- | :--- |\n| Trung bình mẫu | $\\overline{x} = \\frac{1}{n}\\sum n_i x_i$ |\n| Phương sai mẫu | $\\hat{s}^2 = \\frac{1}{n}\\sum n_i x_i^2 - \\overline{x}^2$ |\n| Phương sai mẫu **điều chỉnh** | $s^2 = \\frac{n}{n-1}\\,\\hat{s}^2$ |\n| Độ lệch chuẩn mẫu điều chỉnh | $s = \\sqrt{s^2}$ |\n| Tỉ lệ mẫu | $f = \\frac{m}{n}$ |\n\nVới bảng ghép lớp, $x_i$ là **giá trị giữa** của lớp. Trong $f = m/n$, $m$ là số phần tử có tính chất đang quan tâm.\n\n## 2. Vì sao chia cho n - 1?\n\nTa đo độ phân tán quanh $\\overline{x}$, mà $\\overline{x}$ lại được tính từ chính mẫu đó, nên nó luôn nằm \"vừa khít\" giữa dữ liệu. Vì vậy, chia cho $n$ cho kết quả **trung bình là quá nhỏ** so với $\\sigma^2$. Chia cho $n - 1$ bù đúng phần thiếu: $E(S^2) = \\sigma^2$. Trên máy tính, $\\sigma_x$ là căn của $\\hat{s}^2$, còn $s_x$ là căn của $s^2$. Khi làm **ước lượng và kiểm định, hãy dùng** $s_x$.\n\n\n> [!EXAMPLE] Ví dụ 4: Đặc trưng của mẫu 50 sinh viên\n> Dùng bảng ở ví dụ 3 với $x_i$ = 2, 6, 10, 14, 18 và $n_i$ = 4, 11, 18, 12, 5.\n> $\\sum n_i x_i = 8 + 66 + 180 + 168 + 90 = 512$, $\\quad \\overline{x} = 512/50 = 10{,}24$\n> $\\sum n_i x_i^2 = 16 + 396 + 1.800 + 2.352 + 1.620 = 6.184$\n> $\\hat{s}^2 = 6.184/50 - 10{,}24^2 \\approx 18{,}822$\n> $s^2 = \\frac{50}{49} \\times 18{,}822 \\approx 19{,}207$, $\\quad s \\approx 4{,}383$\n> **Tỉ lệ sinh viên tự học từ 12 giờ trở lên:** $f = (12 + 5)/50 = 0{,}34$.\n> **Diễn giải:** trung bình khoảng 10,2 giờ mỗi tuần, và các bạn khác nhau khá nhiều, thường lệch chừng 4,4 giờ.\n\n## 3. Bấm máy và dùng Excel\n\n- **Máy tính cầm tay:** vào chế độ thống kê một biến, **bật cột tần số**, nhập $x_i$ và $n_i$, rồi xem $\\overline{x}$, $\\sigma_x$, $s_x$. Trước khi ghi đáp án, hãy kiểm tra $n$ trên màn hình có đúng cỡ mẫu không.\n- **Excel với dữ liệu gốc:** `AVERAGE` cho trung bình, `VAR.S` và `STDEV.S` cho phương sai và độ lệch chuẩn điều chỉnh. `VAR.P` chia cho $n$.\n\n## 4. Trung bình mẫu dao động thế nào?\n\n$$E(\\overline{X}) = \\mu, \\qquad Var(\\overline{X}) = \\frac{\\sigma^2}{n}, \\qquad SE = \\frac{\\sigma}{\\sqrt{n}} \\approx \\frac{s}{\\sqrt{n}}$$\n\nMỗi mẫu cho một $\\overline{x}$ khác nhau, nhưng chúng dao động quanh $\\mu$ với độ lệch chuẩn $\\sigma/\\sqrt{n}$, gọi là **sai số chuẩn**. **Định lý giới hạn trung tâm** nói thêm: khi $n$ đủ lớn (thường lấy $n \\ge 30$), $\\overline{X}$ có phân phối gần chuẩn dù $X$ không chuẩn. Tương tự, tỉ lệ mẫu có $E(F) = p$ và $Var(F) = p(1-p)/n$.\n\nVới mẫu trên, $SE \\approx 4{,}383/\\sqrt{50} \\approx 0{,}62$ giờ. Muốn sai số chuẩn giảm **một nửa**, còn 0,31, phải tăng cỡ mẫu lên **bốn lần**, tức là 200 người.\n\n> [!TIP] Góc nhìn Việt Nam: một cuộc điều tra dinh dưỡng trên cả nước\n> Tổng điều tra dinh dưỡng toàn quốc 2019 - 2020 khảo sát 22.400 hộ gia đình ở 25 tỉnh, thành phố, rồi công bố chiều cao trung bình của nam 18 tuổi là 168,1 cm và nữ là 156,2 cm. Đây là **trung bình mẫu** dùng để nói về cả nước.\n> Khi đọc một con số như vậy, hãy hỏi ba điều: lấy mẫu ở đâu, bao nhiêu đơn vị, và chọn bằng cách nào.\n> Nguồn: [Báo Sài Gòn Giải Phóng, 15/4/2021](https://www.sggp.org.vn/sau-10-nam-chieu-cao-trung-binh-cua-nam-thanh-nien-viet-nam-tang-37-cm-post590610.html).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Lấy** $\\sigma_x$ **thay cho** $s_x$ khi làm ước lượng, kiểm định.\n> **Quên bật cột tần số**, máy hiểu là chỉ có 5 số liệu. Dấu hiệu: $n = 5$ thay vì 50.\n> **Dùng đầu mút của lớp** thay vì giá trị giữa.\n> **Nghĩ rằng mẫu lớn thì hết lệch.** Cỡ mẫu làm giảm sai số ngẫu nhiên, không sửa được cách lấy mẫu sai.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Dùng dữ liệu nghỉ ốm ở ví dụ 2, tính $\\overline{x}$, $s^2$ và $s$.\n2. Một mẫu có $n = 25$ và $\\hat{s}^2 = 9{,}6$. Tính $s^2$.\n3. Bạn cần khảo sát thói quen ăn sáng của sinh viên ký túc xá có 5 tòa nhà. Hãy viết kế hoạch lấy mẫu trong 5 dòng.\n\n\n*Đáp án: (1)* $\\overline{x} = 1{,}2$; $\\hat{s}^2 = 1{,}16$; $s^2 = 1{,}2$; $s \\approx 1{,}095$*. (2)* $s^2 = \\frac{25}{24} \\times 9{,}6 = 10$*. (3) Bài mở; nên phân tầng theo tòa nhà và nêu cách chọn ngẫu nhiên trong mỗi tòa.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax, Introductory Statistics 2e](https://openstax.org/books/introductory-statistics-2e/pages/1-introduction), chương 1 về lấy mẫu và dữ liệu (tiếng Anh).",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i03_fc",
      "moduleId": "pst_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Lý thuyết mẫu (8 thẻ)",
      "summary": "Khái niệm và công thức của chương 3.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "pst_fc03_1",
            "front": "Mẫu ngẫu nhiên khác mẫu cụ thể thế nào?",
            "back": "Mẫu ngẫu nhiên là bộ biến ngẫu nhiên trước khi khảo sát, mẫu cụ thể là bộ số thu được"
          },
          {
            "id": "pst_fc03_2",
            "front": "Lấy mẫu phân tầng khác lấy mẫu cụm ở đâu?",
            "back": "Phân tầng lấy ở mọi nhóm, lấy cụm chỉ chọn một số nhóm"
          },
          {
            "id": "pst_fc03_3",
            "front": "Giá trị giữa của lớp $[a; b)$",
            "back": "$(a + b)/2$"
          },
          {
            "id": "pst_fc03_4",
            "front": "Công thức trung bình mẫu từ bảng tần số",
            "back": "$\\overline{x} = \\frac{1}{n}\\sum n_i x_i$"
          },
          {
            "id": "pst_fc03_5",
            "front": "Từ phương sai mẫu sang phương sai điều chỉnh",
            "back": "$s^2 = \\frac{n}{n-1}\\,\\hat{s}^2$"
          },
          {
            "id": "pst_fc03_6",
            "front": "Trên máy tính, ước lượng và kiểm định dùng $\\sigma_x$ hay $s_x$?",
            "back": "$s_x$, vì đã chia cho $n - 1$"
          },
          {
            "id": "pst_fc03_7",
            "front": "Sai số chuẩn của trung bình mẫu",
            "back": "$\\sigma/\\sqrt{n} \\approx s/\\sqrt{n}$"
          },
          {
            "id": "pst_fc03_8",
            "front": "Muốn sai số chuẩn giảm một nửa thì cỡ mẫu phải thế nào?",
            "back": "Tăng gấp bốn lần"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i03_quiz",
      "moduleId": "pst_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Lý thuyết mẫu (8 câu • 16 phút)",
      "summary": "Kiểm tra cách lấy mẫu, bảng tần số và các đặc trưng mẫu.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 16,
        "questions": [
          {
            "id": "pst_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong một khảo sát, tỉ lệ mẫu $f$ là gì?",
            "options": [
              {
                "id": "a",
                "text": "Một con số cố định của tổng thể"
              },
              {
                "id": "b",
                "text": "Cỡ mẫu chia cho cỡ tổng thể"
              },
              {
                "id": "c",
                "text": "Số phần tử có tính chất quan tâm trong mẫu chia cho cỡ mẫu"
              },
              {
                "id": "d",
                "text": "Xác suất chọn trúng một người"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "$f = m/n$, dùng để ước lượng tỉ lệ $p$ của tổng thể.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "pst_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Để ước lượng phương sai tổng thể không bị lệch, ta dùng đại lượng nào?",
            "options": [
              {
                "id": "a",
                "text": "Phương sai mẫu điều chỉnh $s^2$, chia cho $n - 1$"
              },
              {
                "id": "b",
                "text": "Phương sai mẫu chia cho $n$"
              },
              {
                "id": "c",
                "text": "Độ lệch chuẩn $\\sigma_x$ trên máy tính"
              },
              {
                "id": "d",
                "text": "Khoảng biến thiên"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$E(S^2) = \\sigma^2$. Chia cho $n$ cho kết quả trung bình bị nhỏ hơn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "pst_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Một trường muốn mỗi năm học đều có người trong mẫu, đúng tỉ lệ sinh viên từng năm. Nên lập kế hoạch lấy mẫu nào?",
            "options": [
              {
                "id": "a",
                "text": "Lấy mẫu thuận tiện ở căng tin"
              },
              {
                "id": "b",
                "text": "Lấy mẫu phân tầng theo năm học"
              },
              {
                "id": "c",
                "text": "Lấy mẫu cụm, chọn hai lớp"
              },
              {
                "id": "d",
                "text": "Hỏi những người tự nguyện trả lời trên mạng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phân tầng lấy người ở mọi nhóm theo tỉ lệ, nên không bỏ sót năm học nào.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "pst_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao các đặc trưng tính từ bảng ghép lớp chỉ là gần đúng?",
            "options": [
              {
                "id": "a",
                "text": "Vì bảng ghép lớp luôn đếm thiếu dữ liệu"
              },
              {
                "id": "b",
                "text": "Vì phải chia cho $n - 1$"
              },
              {
                "id": "c",
                "text": "Vì các lớp có độ rộng bằng nhau"
              },
              {
                "id": "d",
                "text": "Vì mọi số trong lớp được thay bằng giá trị giữa"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Ghép lớp làm mất giá trị gốc. Nếu còn dữ liệu gốc, hãy tính trực tiếp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "pst_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Mẫu có $n = 25$ và phương sai mẫu (chia cho $n$) là 2,4. Phương sai mẫu điều chỉnh là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "2,304"
              },
              {
                "id": "b",
                "text": "2,4"
              },
              {
                "id": "c",
                "text": "2,6"
              },
              {
                "id": "d",
                "text": "2,5"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "$s^2 = \\frac{25}{24} \\times 2{,}4 = 2{,}5$. Phương sai điều chỉnh luôn lớn hơn một chút.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "pst_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Bảng tần số: $x_i$ = 3, 4, 6 với $n_i$ = 2, 5, 3. Trung bình mẫu là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "4,33"
              },
              {
                "id": "b",
                "text": "3,33"
              },
              {
                "id": "c",
                "text": "4,4"
              },
              {
                "id": "d",
                "text": "13"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "$(2 \\times 3 + 5 \\times 4 + 3 \\times 6)/10 = 4{,}4$. Số 4,33 là do quên tần số.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "pst_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát hiện có $n = 36$, $s = 12$. Quản lý muốn sai số chuẩn giảm từ 2 xuống 1. Cỡ mẫu cần là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "144"
              },
              {
                "id": "b",
                "text": "72"
              },
              {
                "id": "c",
                "text": "108"
              },
              {
                "id": "d",
                "text": "1.296"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$12/\\sqrt{n} = 1$ nên $n = 144$, gấp bốn lần. Tăng gấp đôi lên 72 là chưa đủ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "pst_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Khi nhập liệu, bạn thấy một phiếu ghi \"tự học 190 giờ mỗi tuần\". Cách xử lý nào cẩn thận và trung thực nhất?",
            "options": [
              {
                "id": "a",
                "text": "Tự sửa thành 19 rồi không nói gì"
              },
              {
                "id": "b",
                "text": "Kiểm tra lại phiếu gốc hoặc người trả lời, ghi lại lý do nếu sửa hoặc loại"
              },
              {
                "id": "c",
                "text": "Xóa luôn cả những phiếu có số cao khác"
              },
              {
                "id": "d",
                "text": "Giữ nguyên vì số liệu đã thu thì không được động đến"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Một tuần chỉ có 168 giờ, nên 190 chắc chắn sai. Mọi thay đổi phải có căn cứ và được ghi lại.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 16,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i03_mid_quiz",
      "moduleId": "pst_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề luyện giữa kỳ: Chương 1 đến Chương 3 (12 câu • 25 phút)",
      "summary": "Làm trước bài trắc nghiệm giữa kỳ ở tuần 5.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 25,
        "questions": [
          {
            "id": "pst_qm_1",
            "type": "SINGLE_CHOICE",
            "content": "Cho hai biến cố độc lập $A$ và $B$. Công thức nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "$P(AB) = 0$"
              },
              {
                "id": "b",
                "text": "$P(A + B) = P(A) + P(B)$"
              },
              {
                "id": "c",
                "text": "$P(AB) = P(A)P(B)$"
              },
              {
                "id": "d",
                "text": "$P(A \\mid B) = P(B)$"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Độc lập nghĩa là biết $B$ không làm thay đổi xác suất của $A$. $P(AB) = 0$ là trường hợp xung khắc.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "pst_qm_2",
            "type": "SINGLE_CHOICE",
            "content": "Hàm phân phối $F(x) = P(X \\le x)$ có tính chất nào?",
            "options": [
              {
                "id": "a",
                "text": "Không giảm và nhận giá trị từ 0 đến 1"
              },
              {
                "id": "b",
                "text": "Luôn giảm khi $x$ tăng"
              },
              {
                "id": "c",
                "text": "Có thể lớn hơn 1"
              },
              {
                "id": "d",
                "text": "Có tổng các giá trị bằng 1"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$F(x)$ là xác suất cộng dồn, nên chỉ tăng hoặc giữ nguyên, từ 0 đến 1.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "pst_qm_3",
            "type": "SINGLE_CHOICE",
            "content": "Với bảng ghép lớp, ta dùng số nào của mỗi lớp để tính trung bình mẫu?",
            "options": [
              {
                "id": "a",
                "text": "Đầu mút trái"
              },
              {
                "id": "b",
                "text": "Giá trị giữa"
              },
              {
                "id": "c",
                "text": "Đầu mút phải"
              },
              {
                "id": "d",
                "text": "Độ rộng của lớp"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giá trị giữa $(a + b)/2$ đại diện cho mọi số trong lớp.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "pst_qm_4",
            "type": "SINGLE_CHOICE",
            "content": "Một tổ có 6 nam và 4 nữ. Chọn 3 người gồm đúng 2 nam và 1 nữ. Có bao nhiêu cách?",
            "options": [
              {
                "id": "a",
                "text": "19"
              },
              {
                "id": "b",
                "text": "120"
              },
              {
                "id": "c",
                "text": "24"
              },
              {
                "id": "d",
                "text": "60"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "$C_6^2 \\times C_4^1 = 15 \\times 4 = 60$. Hai bước liên tiếp nên nhân, không cộng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "pst_qm_5",
            "type": "SINGLE_CHOICE",
            "content": "Hai xạ thủ bắn độc lập, xác suất trúng là 0,7 và 0,6. Xác suất có ít nhất một người bắn trúng là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "1,3"
              },
              {
                "id": "b",
                "text": "0,42"
              },
              {
                "id": "c",
                "text": "0,65"
              },
              {
                "id": "d",
                "text": "0,88"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "$1 - 0{,}3 \\times 0{,}4 = 0{,}88$. Kết quả lớn hơn 1 là dấu hiệu đã cộng nhầm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "pst_qm_6",
            "type": "SINGLE_CHOICE",
            "content": "$X$ có bảng phân phối: $P(X = 1) = 0{,}3$; $P(X = 2) = 0{,}2$; $P(X = 4) = 0{,}4$; $P(X = 0) = 0{,}1$. Tính $P(X \\ge 1)$.",
            "options": [
              {
                "id": "a",
                "text": "0,6"
              },
              {
                "id": "b",
                "text": "0,3"
              },
              {
                "id": "c",
                "text": "0,9"
              },
              {
                "id": "d",
                "text": "0,1"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "$1 - P(X = 0) = 1 - 0{,}1 = 0{,}9$. Số 0,6 là $P(X > 1)$, đã bỏ sót giá trị 1.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "pst_qm_7",
            "type": "SINGLE_CHOICE",
            "content": "Phương sai mẫu (chia cho $n$) là 7 với $n = 36$. Phương sai mẫu điều chỉnh là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "7,2"
              },
              {
                "id": "b",
                "text": "6,81"
              },
              {
                "id": "c",
                "text": "7"
              },
              {
                "id": "d",
                "text": "8"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$\\frac{36}{35} \\times 7 = 7{,}2$. Nhân với $\\frac{n}{n-1}$, nên kết quả phải lớn hơn 7.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "pst_qm_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn tính được $P(A) = 1{,}12$. Việc nên làm trước tiên là gì?",
            "options": [
              {
                "id": "a",
                "text": "Làm tròn xuống 1"
              },
              {
                "id": "b",
                "text": "Kiểm tra lại, vì xác suất không thể lớn hơn 1"
              },
              {
                "id": "c",
                "text": "Ghi đáp án 112%"
              },
              {
                "id": "d",
                "text": "Chọn phương án gần nhất rồi qua câu khác"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Thói quen kiểm tra tính hợp lý giúp phát hiện lỗi sớm. Lỗi thường gặp là quên trừ $P(AB)$ trong công thức cộng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "pst_qm_9",
            "type": "SINGLE_CHOICE",
            "content": "Tỉ lệ mắc bệnh là 5%. Xét nghiệm có độ nhạy 90% và báo dương tính nhầm 10% ở người khỏe. Một người dương tính. Khả năng người đó thật sự mắc bệnh khoảng bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "90%"
              },
              {
                "id": "b",
                "text": "5%"
              },
              {
                "id": "c",
                "text": "32%"
              },
              {
                "id": "d",
                "text": "81%"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "$\\frac{0{,}05 \\times 0{,}9}{0{,}05 \\times 0{,}9 + 0{,}95 \\times 0{,}1} = \\frac{0{,}045}{0{,}14} \\approx 0{,}321$. Bệnh hiếm thì phần lớn ca dương tính là nhầm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "pst_qm_10",
            "type": "SINGLE_CHOICE",
            "content": "Một câu lạc bộ mời 3 khách, mỗi người nhận lời với xác suất 0,2 và độc lập với nhau. Xác suất có ít nhất một người nhận lời là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "0,6"
              },
              {
                "id": "b",
                "text": "0,008"
              },
              {
                "id": "c",
                "text": "0,512"
              },
              {
                "id": "d",
                "text": "0,488"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "$1 - 0{,}8^3 = 0{,}488$. Số 0,512 là xác suất không ai nhận lời.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "pst_qm_11",
            "type": "SINGLE_CHOICE",
            "content": "Thời gian làm thủ tục có phân phối chuẩn, trung bình 145 giây, độ lệch chuẩn 10 giây. Tỉ lệ hồ sơ mất hơn 160 giây khoảng bao nhiêu? Biết $\\Phi(1{,}5) = 0{,}933$.",
            "options": [
              {
                "id": "a",
                "text": "6,7%"
              },
              {
                "id": "b",
                "text": "93,3%"
              },
              {
                "id": "c",
                "text": "43,3%"
              },
              {
                "id": "d",
                "text": "15%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$z = (160 - 145)/10 = 1{,}5$ và $1 - 0{,}933 = 0{,}067$. Số 93,3% là phần nhanh hơn 160 giây.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          },
          {
            "id": "pst_qm_12",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm 4 người phải khảo sát 200 sinh viên của 4 khoa trong 5 ngày. Kế hoạch nào vừa khoa học vừa khả thi?",
            "options": [
              {
                "id": "a",
                "text": "Cả nhóm hỏi 200 người ở căng tin trong ngày cuối"
              },
              {
                "id": "b",
                "text": "Phân tầng theo khoa, mỗi người phụ trách một khoa, 4 ngày thu thập và 1 ngày dự phòng"
              },
              {
                "id": "c",
                "text": "Mỗi người hỏi 50 người bạn thân của mình"
              },
              {
                "id": "d",
                "text": "Gửi một đường dẫn rồi lấy 200 phiếu đến trước"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phân tầng cho mỗi khoa có mặt đúng tỉ lệ. Phân công và ngày dự phòng giúp kế hoạch chạy được.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Giữa kỳ"
          }
        ]
      },
      "estimatedMinutes": 25,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i04_point",
      "moduleId": "pst_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Thế nào là một ước lượng tốt? Ước lượng điểm",
      "summary": "Khái niệm ước lượng, ba tiêu chuẩn không chệch, vững, hiệu quả và ước lượng điểm cho các đặc số.",
      "externalUrl": "https://www.youtube.com/watch?v=SdshJ_ePXfc",
      "contentText": "> Câu hỏi của bài: **có hai cái cân. Cân A lúc nào cũng nặng thêm 2 kg. Cân B lúc thừa lúc thiếu, nhưng trung bình thì đúng. Cân nào \"tốt\" hơn?**\n\nHọc xong bài này, bạn giải thích ba tiêu chuẩn của một ước lượng tốt và ước lượng điểm cho trung bình, tỉ lệ, phương sai *(CLO1, CLO2)*.\n\n## 1. Khái niệm ước lượng\n\nTổng thể có một tham số chưa biết $\\theta$, chẳng hạn $\\mu$, $p$ hoặc $\\sigma^2$. **Ước lượng** là dùng mẫu để đoán $\\theta$ một cách có căn cứ. Có hai cách trả lời:\n\n- **Ước lượng điểm:** đưa ra một con số. \"Sinh viên tự học trung bình 10,24 giờ mỗi tuần.\"\n- **Ước lượng khoảng:** đưa ra một khoảng kèm độ tin cậy. \"Từ 9,03 đến 11,45 giờ, với độ tin cậy 95%.\"\n\n## 2. Ba tiêu chuẩn của ước lượng điểm\n\nGọi $\\hat{\\theta}$ là một hàm của mẫu, dùng để ước lượng $\\theta$.\n\n| Tiêu chuẩn | Ý nghĩa | Hình dung |\n| :--- | :--- | :--- |\n| **Không chệch** | $E(\\hat{\\theta}) = \\theta$ | Bắn nhiều phát, tâm của các vết đạn trùng hồng tâm |\n| **Vững** | Khi $n$ tăng, $\\hat{\\theta}$ tiến về $\\theta$ (theo xác suất) | Càng nhiều dữ liệu càng sát |\n| **Hiệu quả** | Không chệch và có phương sai **nhỏ nhất** trong các ước lượng không chệch | Các vết đạn chụm nhất |\n\nQuay lại hai cái cân: cân A bị **chệch**, cân nhiều lần cũng không hết sai. Cân B không chệch nhưng dao động. Tuy vậy, nếu biết chắc cân A luôn thừa 2 kg, bạn chỉ cần trừ đi. Độ chệch đã biết thì sửa được, độ chệch **chưa biết** mới nguy hiểm.\n\n## 3. Ước lượng điểm cho các đặc số\n\n| Tham số | Ước lượng điểm | Tính chất |\n| :--- | :---: | :--- |\n| Trung bình $\\mu$ | $\\overline{x}$ | Không chệch, vững; hiệu quả khi $X$ có phân phối chuẩn |\n| Tỉ lệ $p$ | $f = m/n$ | Không chệch, vững, hiệu quả |\n| Phương sai $\\sigma^2$ | $s^2$ | Không chệch, vững; $\\hat{s}^2$ bị chệch nhưng vẫn vững |\n\n\n> [!EXAMPLE] Ví dụ 1: So sánh hai ước lượng\n> Lấy mẫu $n = 2$ từ tổng thể có trung bình $\\mu$, phương sai $\\sigma^2$. Xét $T_1 = \\frac{X_1 + X_2}{2}$ và $T_2 = \\frac{X_1 + 2X_2}{3}$.\n> **Không chệch?** $E(T_1) = \\frac{\\mu + \\mu}{2} = \\mu$, $\\quad E(T_2) = \\frac{\\mu + 2\\mu}{3} = \\mu$. Cả hai đều không chệch.\n> **Phương sai:** $Var(T_1) = \\frac{\\sigma^2 + \\sigma^2}{4} = 0{,}5\\sigma^2$, $\\quad Var(T_2) = \\frac{\\sigma^2 + 4\\sigma^2}{9} \\approx 0{,}556\\sigma^2$.\n> **Kết luận:** $T_1$ hiệu quả hơn vì dao động ít hơn. Trung bình cộng dùng thông tin của mọi phần tử như nhau, nên là lựa chọn tốt.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i04_mean",
      "moduleId": "pst_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Khoảng tin cậy cho trung bình",
      "summary": "Ý nghĩa của độ tin cậy, chọn z hay t, và các bước tính.",
      "externalUrl": "https://www.youtube.com/watch?v=WJgf6w00Cag",
      "contentText": "> Câu hỏi của bài: **\"khoảng tin cậy 95% là từ 9,03 đến 11,45 giờ\" có nghĩa là 95% sinh viên tự học trong khoảng đó không?**\n\nHọc xong bài này, bạn lập khoảng tin cậy cho trung bình trong ba trường hợp và diễn giải đúng độ tin cậy *(CLO1, CLO2, CLO4)*.\n\n## 1. Ý tưởng\n\nỞ bài 3.3, $\\overline{X}$ dao động quanh $\\mu$ với sai số chuẩn $\\sigma/\\sqrt{n}$. Vì thế, nếu lấy $\\overline{x}$ rồi nới ra hai phía một đoạn $\\varepsilon$ (**độ chính xác**, hay bán kính ước lượng), ta có nhiều khả năng \"bắt\" được $\\mu$:\n\n$$\\mu \\in (\\overline{x} - \\varepsilon; \\ \\overline{x} + \\varepsilon)$$\n\n**Độ tin cậy** $1 - \\alpha$ (thường là 90%, 95%, 99%) là tỉ lệ thành công của **phương pháp**: nếu lặp lại việc lấy mẫu rất nhiều lần, khoảng 95% số khoảng lập được sẽ chứa $\\mu$. Nó **không** nói về 95% sinh viên. Khoảng 9,03 đến 11,45 nói về **trung bình** của tổng thể, còn giờ học của từng người rải rộng hơn nhiều.\n\n## 2. Chọn công thức\n\n| Trường hợp | Độ chính xác $\\varepsilon$ |\n| :--- | :--- |\n| Đã biết $\\sigma$ ($X$ chuẩn hoặc $n \\ge 30$) | $z_{\\alpha/2} \\cdot \\frac{\\sigma}{\\sqrt{n}}$ |\n| Chưa biết $\\sigma$, $n \\ge 30$ | $z_{\\alpha/2} \\cdot \\frac{s}{\\sqrt{n}}$ |\n| Chưa biết $\\sigma$, $n < 30$, $X$ có phân phối chuẩn | $t_{\\alpha/2;\\,n-1} \\cdot \\frac{s}{\\sqrt{n}}$ |\n\nCác giá trị $z$ cần thuộc: **1,645** (90%), **1,96** (95%), **2,576** (99%). Phân phối Student $t$ có đuôi dày hơn phân phối chuẩn để bù cho việc phải dùng $s$ thay cho $\\sigma$. Khi $n$ lớn, $t$ gần bằng $z$, nên nhiều giáo trình cho dùng $z$ từ $n \\ge 30$.\n\n\n> [!EXAMPLE] Ví dụ 2: Mẫu lớn: giờ tự học\n> Từ bảng ở chương 3: $n = 50$, $\\overline{x} = 10{,}24$, $s = 4{,}383$. Độ tin cậy 95%.\n> **Bước 1:** chưa biết $\\sigma$, $n \\ge 30$, dùng $z = 1{,}96$.\n> **Bước 2:** $\\varepsilon = 1{,}96 \\times \\frac{4{,}383}{\\sqrt{50}} \\approx 1{,}21$.\n> **Bước 3:** $\\mu \\in (9{,}03; \\ 11{,}45)$.\n> **Kết luận:** với độ tin cậy 95%, giờ tự học trung bình của toàn bộ sinh viên nằm trong khoảng từ 9,03 đến 11,45 giờ mỗi tuần. Nếu muốn tin cậy 99%, khoảng rộng ra thành $(8{,}64; \\ 11{,}84)$: **chắc hơn thì phải chấp nhận kém chính xác hơn**.\n\n> [!EXAMPLE] Ví dụ 3: Mẫu nhỏ: dung tích chai si-rô\n> Đo 9 chai si-rô ghi 100 ml, được $\\overline{x} = 99{,}5$ ml, $s = 0{,}6$ ml. Biết dung tích có phân phối chuẩn. Độ tin cậy 95%.\n> **Tra bảng:** $n - 1 = 8$ bậc tự do, $t_{0{,}025;\\,8} = 2{,}306$.\n> **Tính:** $\\varepsilon = 2{,}306 \\times \\frac{0{,}6}{\\sqrt{9}} \\approx 0{,}46$, nên $\\mu \\in (99{,}04; \\ 99{,}96)$.\n> **Nhận xét:** cả khoảng nằm dưới 100 ml. Đây là dấu hiệu máy chiết rót thiếu, và chương 5 sẽ kiểm định điều này.\n\nTrường hợp đã biết $\\sigma$: máy đóng gói có $\\sigma = 2$ g, cân 25 gói được $\\overline{x} = 50{,}6$ g. Khi đó $\\varepsilon = 1{,}96 \\times 2/\\sqrt{25} = 0{,}784$ và $\\mu \\in (49{,}82; \\ 51{,}38)$.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i04_prop",
      "moduleId": "pst_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Khoảng tin cậy cho tỉ lệ và phương sai",
      "summary": "Ước lượng tỉ lệ từ dữ liệu có hoặc không, và ước lượng độ ổn định của một quy trình.",
      "externalUrl": "https://www.youtube.com/watch?v=VqYPTWytYhA",
      "contentText": "> Câu hỏi của bài: **17 trong 50 sinh viên tự học từ 12 giờ trở lên. Có nên viết \"34% sinh viên của trường tự học từ 12 giờ trở lên\" không?**\n\nHọc xong bài này, bạn lập được khoảng tin cậy cho tỉ lệ và phương sai, và biết khi nào công thức dùng được *(CLO1, CLO2, CLO4)*.\n\n## 1. Khoảng tin cậy cho tỉ lệ\n\n$$p \\in (f - \\varepsilon; \\ f + \\varepsilon), \\qquad \\varepsilon = z_{\\alpha/2}\\sqrt{\\frac{f(1-f)}{n}}$$\n\nĐiều kiện: có ít nhất khoảng 10 phần tử **có** tính chất và 10 phần tử **không có** tính chất trong mẫu, tức là $nf \\ge 10$ và $n(1-f) \\ge 10$. Lúc đó phân phối chuẩn xấp xỉ đủ tốt. Một số giáo trình dùng ngưỡng 5.\n\n\n> [!EXAMPLE] Ví dụ 4: Tỉ lệ sinh viên tự học từ 12 giờ trở lên\n> $n = 50$, $m = 17$ nên $f = 0{,}34$. Kiểm tra: 17 và 33 đều từ 10 trở lên.\n> $\\varepsilon = 1{,}96 \\times \\sqrt{\\frac{0{,}34 \\times 0{,}66}{50}} \\approx 0{,}131$\n> **Kết quả:** $p \\in (0{,}209; \\ 0{,}471)$.\n> **Diễn giải:** tỉ lệ thật có thể từ 21% đến 47%. Viết \"34% sinh viên của trường\" là quá chắc chắn. Nên viết: \"khoảng 34%, sai số 13 điểm phần trăm, độ tin cậy 95%\".\n\n## 2. Khoảng tin cậy cho phương sai\n\nTrong sản xuất và y tế, **độ ổn định** quan trọng không kém trung bình: một máy rót đúng trung bình 100 ml nhưng lúc 90 lúc 110 thì vẫn không dùng được. Khi $X$ có phân phối chuẩn:\n\n$$\\sigma^2 \\in \\left(\\frac{(n-1)s^2}{\\chi^2_{\\alpha/2;\\,n-1}}; \\ \\frac{(n-1)s^2}{\\chi^2_{1-\\alpha/2;\\,n-1}}\\right)$$\n\nPhân phối khi bình phương $\\chi^2$ không đối xứng nên phải tra **hai** giá trị, và khoảng này không có dạng \"cộng trừ $\\varepsilon$\". Trong khóa này, $\\chi^2_{\\alpha}$ là giá trị có diện tích $\\alpha$ **bên phải**, nên $\\chi^2_{\\alpha/2}$ là số lớn, đặt dưới mẫu để được cận **dưới**.\n\n> [!EXAMPLE] Ví dụ 5: Độ ổn định của máy chiết rót\n> Đo 10 chai, được $s = 0{,}2$ ml. Dung tích có phân phối chuẩn, độ tin cậy 95%.\n> **Tra bảng với 9 bậc tự do:** $\\chi^2_{0{,}025} = 19{,}02$, $\\chi^2_{0{,}975} = 2{,}70$.\n> **Tính:** $\\sigma^2 \\in \\left(\\frac{9 \\times 0{,}04}{19{,}02}; \\ \\frac{9 \\times 0{,}04}{2{,}70}\\right) \\approx (0{,}019; \\ 0{,}133)$.\n> **Độ lệch chuẩn:** lấy căn hai đầu, $\\sigma$ nằm trong khoảng từ 0,14 đến 0,37 ml. Mẫu 10 chai cho một khoảng khá rộng.\n\n> [!TIP] Góc nhìn Việt Nam: đọc độ nhạy của một xét nghiệm\n> Nghiên cứu tại TP. Hồ Chí Minh công bố năm 2010 thử một que xét nghiệm NS1 trên 245 bệnh nhân sốt xuất huyết đã được khẳng định, có 151 người cho kết quả dương tính. Tỉ lệ mẫu là $f = 151/245 \\approx 0{,}616$.\n> Khoảng tin cậy 95% là $0{,}616 \\pm 0{,}061$, tức là từ 55,5% đến 67,7%. Vì vậy, một kết quả âm tính bằng loại que này **không loại trừ được bệnh**: có khoảng một phần ba đến gần một nửa số người bệnh bị bỏ sót.\n> Nguồn: [Tricou et al., BMC Infectious Diseases, 2010](https://www.ncbi.nlm.nih.gov/pmc/articles/PMC2895602/). Khoảng tin cậy do ban biên tập tính.",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i04_size",
      "moduleId": "pst_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.4: Cần khảo sát bao nhiêu người? Các bài toán chỉ tiêu",
      "summary": "Tìm cỡ mẫu, độ tin cậy hoặc độ chính xác khi đã biết hai đại lượng còn lại.",
      "externalUrl": "https://www.youtube.com/watch?v=5mv0cYYtVVg",
      "contentText": "> Câu hỏi của bài: **khảo sát 50 người cho sai số 13 điểm phần trăm. Muốn sai số chỉ còn 5 điểm phần trăm thì phải hỏi bao nhiêu người?**\n\nHọc xong bài này, bạn tính được cỡ mẫu, độ tin cậy và độ chính xác, rồi lập kế hoạch khảo sát phù hợp với nguồn lực *(CLO1, CLO2, CLO3, CLO4)*.\n\n## 1. Ba đại lượng ràng buộc nhau\n\nTrong $\\varepsilon = z_{\\alpha/2}\\frac{s}{\\sqrt{n}}$ có ba đại lượng: **độ chính xác** $\\varepsilon$, **độ tin cậy** (qua $z$) và **cỡ mẫu** $n$. Biết hai đại lượng thì tìm được đại lượng thứ ba.\n\n| Cần tìm | Với trung bình | Với tỉ lệ |\n| :--- | :--- | :--- |\n| Cỡ mẫu | $n \\ge \\left(\\frac{z_{\\alpha/2}\\, s}{\\varepsilon}\\right)^2$ | $n \\ge \\frac{z_{\\alpha/2}^2 f(1-f)}{\\varepsilon^2}$ |\n| Độ tin cậy | $z = \\frac{\\varepsilon\\sqrt{n}}{s}$, $\\ 1 - \\alpha = 2\\Phi(z) - 1$ | $z = \\varepsilon\\sqrt{\\frac{n}{f(1-f)}}$, $\\ 1 - \\alpha = 2\\Phi(z) - 1$ |\n| Độ chính xác | $\\varepsilon = z_{\\alpha/2}\\frac{s}{\\sqrt{n}}$ | $\\varepsilon = z_{\\alpha/2}\\sqrt{\\frac{f(1-f)}{n}}$ |\n\n**Cỡ mẫu luôn làm tròn lên**, kể cả khi phần lẻ là 0,1. Làm tròn xuống thì không đạt độ chính xác yêu cầu.\n\nVới tỉ lệ, nếu chưa có khảo sát trước thì lấy $f = 0{,}5$, vì $f(1-f)$ lớn nhất tại đó. Kết quả là cỡ mẫu **an toàn nhất**.\n\n\n> [!EXAMPLE] Ví dụ 6: Tìm cỡ mẫu\n> Dùng khảo sát 50 sinh viên làm khảo sát thử: $s = 4{,}383$, $f = 0{,}34$. Độ tin cậy 95%.\n> **Trung bình với sai số 1 giờ:** $n \\ge (1{,}96 \\times 4{,}383/1)^2 \\approx 73{,}8$, lấy $n = 74$.\n> **Tỉ lệ với sai số 5 điểm phần trăm:** $n \\ge \\frac{1{,}96^2 \\times 0{,}34 \\times 0{,}66}{0{,}05^2} \\approx 344{,}8$, lấy $n = 345$.\n> **Nếu chưa có khảo sát thử:** dùng $f = 0{,}5$, $n \\ge 384{,}2$, lấy $n = 385$. Đây là con số bạn hay gặp trong các bài nghiên cứu.\n\n> [!EXAMPLE] Ví dụ 7: Tìm độ tin cậy và độ chính xác\n> **Độ tin cậy:** với $n = 50$, nếu tuyên bố \"sai số 1 giờ\" thì $z = \\frac{1 \\times \\sqrt{50}}{4{,}383} \\approx 1{,}61$, nên $1 - \\alpha = 2\\Phi(1{,}61) - 1 \\approx 89{,}3\\%$.\n> **Độ chính xác:** nếu ngân sách cho phép hỏi 200 người, độ tin cậy 95%, thì $\\varepsilon \\approx 0{,}61$ giờ cho trung bình và khoảng 6,6 điểm phần trăm cho tỉ lệ.\n\n## 2. Từ công thức đến kế hoạch\n\nCon số $n$ mới là điểm bắt đầu. Một kế hoạch khảo sát tốt trả lời thêm bốn câu hỏi:\n\n1. **Tỉ lệ trả lời là bao nhiêu?** Cần 345 phiếu hợp lệ mà chỉ 60% người được mời trả lời thì phải mời $345/0{,}6 = 575$ người.\n2. **Ai làm việc gì, đến khi nào xong?** Chia theo ngày, có một ngày dự phòng.\n3. **Kiểm tra chất lượng ra sao?** Ví dụ, hai người cùng nhập 10% số phiếu rồi so kết quả.\n4. **Bảo vệ người trả lời thế nào?** Không ghi tên nếu không cần, và nói rõ số liệu dùng để làm gì.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Dùng** $z$ **khi mẫu nhỏ và chưa biết** $\\sigma$. Phải dùng $t$ với $n - 1$ bậc tự do.\n> **Quên chia cho** $\\sqrt{n}$, làm khoảng tin cậy rộng gấp nhiều lần.\n> **Tra** $z$ **sai đuôi.** Độ tin cậy 95% ứng với $\\alpha/2 = 0{,}025$ mỗi bên, tức là $\\Phi(z) = 0{,}975$.\n> **Làm tròn cỡ mẫu xuống.** 73,8 phải thành 74, và 73,1 cũng phải thành 74.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Đo thời gian chờ của 64 bệnh nhân, được $\\overline{x} = 12{,}4$ phút, $s = 3$ phút. Lập khoảng tin cậy 95% cho thời gian chờ trung bình.\n2. Hỏi 400 người, có 240 người ủng hộ một đề xuất. Lập khoảng tin cậy 95% cho tỉ lệ ủng hộ.\n3. Với dữ liệu câu 1, cần bao nhiêu bệnh nhân để sai số không quá 0,5 phút?\n\n*Đáp án: (1)* $12{,}4 \\pm 0{,}735$*, tức là (11,665; 13,135). (2)* $0{,}6 \\pm 0{,}048$*, tức là (0,552; 0,648). (3)* $n \\ge 138{,}3$*, lấy 139.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax, Introductory Statistics 2e](https://openstax.org/books/introductory-statistics-2e/pages/8-introduction), chương 8 về khoảng tin cậy (tiếng Anh).",
      "config": {},
      "estimatedMinutes": 28,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i04_fc",
      "moduleId": "pst_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Ước lượng tham số (8 thẻ)",
      "summary": "Công thức và cách chọn công thức của chương 4.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "pst_fc04_1",
            "front": "Ước lượng không chệch nghĩa là gì?",
            "back": "Kỳ vọng của ước lượng bằng đúng tham số: $E(\\hat{\\theta}) = \\theta$"
          },
          {
            "id": "pst_fc04_2",
            "front": "Giá trị $z$ cho độ tin cậy 90%, 95%, 99%",
            "back": "1,645; 1,96; 2,576"
          },
          {
            "id": "pst_fc04_3",
            "front": "Khi nào dùng $t$ thay cho $z$?",
            "back": "Khi chưa biết $\\sigma$, mẫu nhỏ ($n < 30$) và tổng thể có phân phối chuẩn"
          },
          {
            "id": "pst_fc04_4",
            "front": "Độ chính xác khi ước lượng tỉ lệ",
            "back": "$\\varepsilon = z_{\\alpha/2}\\sqrt{f(1-f)/n}$"
          },
          {
            "id": "pst_fc04_5",
            "front": "Độ tin cậy 95% nghĩa là gì?",
            "back": "Lặp lại việc lấy mẫu nhiều lần thì khoảng 95% số khoảng lập được chứa tham số thật"
          },
          {
            "id": "pst_fc04_6",
            "front": "Tăng độ tin cậy, giữ nguyên $n$ thì khoảng thay đổi thế nào?",
            "back": "Rộng ra, tức là kém chính xác hơn"
          },
          {
            "id": "pst_fc04_7",
            "front": "Chưa có thông tin về tỉ lệ thì tính cỡ mẫu với $f$ bằng bao nhiêu?",
            "back": "0,5, vì cho cỡ mẫu lớn nhất và an toàn nhất"
          },
          {
            "id": "pst_fc04_8",
            "front": "Cỡ mẫu làm tròn thế nào?",
            "back": "Luôn làm tròn lên"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i04_quiz",
      "moduleId": "pst_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Ước lượng tham số (8 câu • 18 phút)",
      "summary": "Kiểm tra tiêu chuẩn ước lượng, khoảng tin cậy và bài toán chỉ tiêu.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 18,
        "questions": [
          {
            "id": "pst_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Ước lượng nào không chệch cho phương sai tổng thể $\\sigma^2$?",
            "options": [
              {
                "id": "a",
                "text": "Phương sai mẫu chia cho $n$"
              },
              {
                "id": "b",
                "text": "Độ lệch chuẩn mẫu $s$"
              },
              {
                "id": "c",
                "text": "Phương sai mẫu điều chỉnh $s^2$"
              },
              {
                "id": "d",
                "text": "Bình phương của trung bình mẫu"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "$E(S^2) = \\sigma^2$. Phương sai chia cho $n$ có kỳ vọng nhỏ hơn $\\sigma^2$.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "pst_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Với độ tin cậy 95%, giá trị $z_{\\alpha/2}$ là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "1,96"
              },
              {
                "id": "b",
                "text": "1,645"
              },
              {
                "id": "c",
                "text": "2,576"
              },
              {
                "id": "d",
                "text": "0,95"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$\\alpha/2 = 0{,}025$ nên $\\Phi(z) = 0{,}975$, cho $z = 1{,}96$. Số 1,645 ứng với độ tin cậy 90%.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "pst_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Báo cáo viết: \"Khoảng tin cậy 95% của điểm hài lòng trung bình là (7,1; 7,9)\". Cách hiểu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "95% khách hàng chấm từ 7,1 đến 7,9"
              },
              {
                "id": "b",
                "text": "Phương pháp này cho khoảng chứa trung bình thật trong khoảng 95% số lần lấy mẫu"
              },
              {
                "id": "c",
                "text": "95% số liệu trong mẫu nằm trong khoảng này"
              },
              {
                "id": "d",
                "text": "Trung bình mẫu có 95% khả năng nằm ngoài khoảng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Độ tin cậy nói về phương pháp ước lượng trung bình tổng thể, không nói về từng khách hàng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "pst_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Đo 16 sản phẩm, tổng thể có phân phối chuẩn, chưa biết $\\sigma$. Khoảng tin cậy cho trung bình dùng giá trị tới hạn nào?",
            "options": [
              {
                "id": "a",
                "text": "$z$, vì tổng thể có phân phối chuẩn"
              },
              {
                "id": "b",
                "text": "$t$ với 16 bậc tự do"
              },
              {
                "id": "c",
                "text": "$\\chi^2$ với 15 bậc tự do"
              },
              {
                "id": "d",
                "text": "$t$ với 15 bậc tự do"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Mẫu nhỏ, chưa biết $\\sigma$ nên dùng $t$ với $n - 1 = 15$. $\\chi^2$ dùng cho phương sai.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "pst_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Mẫu 100 đơn hàng có $\\overline{x} = 80$ và $s = 10$ (nghìn đồng). Khoảng tin cậy 95% cho trung bình là gì?",
            "options": [
              {
                "id": "a",
                "text": "(60,40; 99,60)"
              },
              {
                "id": "b",
                "text": "(79,80; 80,20)"
              },
              {
                "id": "c",
                "text": "(77,42; 82,58)"
              },
              {
                "id": "d",
                "text": "(78,04; 81,96)"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "$\\varepsilon = 1{,}96 \\times 10/\\sqrt{100} = 1{,}96$. Khoảng (60,40; 99,60) là do quên chia cho $\\sqrt{n}$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "pst_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Kiểm tra 400 sản phẩm, có 80 sản phẩm lỗi. Khoảng tin cậy 95% cho tỉ lệ lỗi gần nhất với khoảng nào?",
            "options": [
              {
                "id": "a",
                "text": "(0,198; 0,202)"
              },
              {
                "id": "b",
                "text": "(0,180; 0,220)"
              },
              {
                "id": "c",
                "text": "(0,161; 0,239)"
              },
              {
                "id": "d",
                "text": "(0,100; 0,300)"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "$f = 0{,}2$, $\\varepsilon = 1{,}96\\sqrt{0{,}2 \\times 0{,}8/400} \\approx 0{,}039$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "pst_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát thử cho $s = 15$. Muốn ước lượng trung bình với sai số không quá 3 và độ tin cậy 95%, cần tối thiểu bao nhiêu quan sát?",
            "options": [
              {
                "id": "a",
                "text": "97"
              },
              {
                "id": "b",
                "text": "96"
              },
              {
                "id": "c",
                "text": "25"
              },
              {
                "id": "d",
                "text": "10"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$(1{,}96 \\times 15/3)^2 = 96{,}04$, phải làm tròn lên 97. Với 96 quan sát, sai số vẫn vượt 3 một chút.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "pst_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm bạn cần 300 phiếu hợp lệ trong 2 tuần. Lần trước chỉ 50% người được mời trả lời. Kế hoạch nào khoa học nhất?",
            "options": [
              {
                "id": "a",
                "text": "Mời đúng 300 người rồi chờ đến ngày cuối"
              },
              {
                "id": "b",
                "text": "Chọn ngẫu nhiên khoảng 600 người, chia việc theo ngày, nhắc lại một lần và theo dõi số phiếu"
              },
              {
                "id": "c",
                "text": "Mời 150 người, mỗi người điền hai phiếu"
              },
              {
                "id": "d",
                "text": "Mời 300 người, thiếu bao nhiêu thì tự điền thêm"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$300/0{,}5 = 600$ người được mời. Điền thay hoặc điền hai lần là làm sai dữ liệu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 18,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i05_logic",
      "moduleId": "pst_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Kiểm định giống một phiên tòa như thế nào?",
      "summary": "Giả thuyết, đối thuyết, hai loại sai lầm, mức ý nghĩa, giá trị p và năm bước kiểm định.",
      "externalUrl": "https://www.youtube.com/watch?v=vIXhq9puO5M",
      "contentText": "> Câu hỏi của bài: **một phòng khám nói 80% bệnh nhân hài lòng. Bạn hỏi 200 người, chỉ có 74% hài lòng. Vậy phòng khám nói sai, hay mẫu của bạn chỉ tình cờ thấp?**\n\nHọc xong bài này, bạn đặt được giả thuyết và đối thuyết, phân biệt hai loại sai lầm và diễn giải đúng kết luận *(CLO1, CLO4, CLO5)*.\n\n## 1. Giả thuyết và đối thuyết\n\n**Giả thuyết thống kê** là một phát biểu về tham số của tổng thể. Ta luôn đặt hai phát biểu đối lập:\n\n- **Giả thuyết** $H_0$: điều được tạm chấp nhận, luôn chứa dấu bằng. Ví dụ $H_0: p = 0{,}8$.\n- **Đối thuyết** $H_1$: điều ta cần bằng chứng mới dám nói. Ví dụ $H_1: p < 0{,}8$.\n\nKiểm định giống một phiên tòa. $H_0$ là \"bị cáo vô tội\". Tòa chỉ kết tội khi bằng chứng đủ mạnh. Nếu bằng chứng yếu, tòa tuyên \"không đủ chứng cứ\", chứ không chứng minh người đó vô tội. Vì thế ta viết **\"chưa đủ cơ sở bác bỏ** $H_0$\" và tránh viết \"$H_0$ đúng\".\n\n$H_1$ quyết định miền bác bỏ. Hãy chọn nó **trước khi** nhìn số liệu:\n\n| Dạng | $H_1$ | Bác bỏ khi | Từ khóa trong đề |\n| :--- | :---: | :---: | :--- |\n| Hai phía | $\\mu \\ne \\mu_0$ | $\\lvert z \\rvert > z_{\\alpha/2}$ | khác, thay đổi, có đúng không |\n| Phía phải | $\\mu > \\mu_0$ | $z > z_{\\alpha}$ | tăng, cao hơn, vượt |\n| Phía trái | $\\mu < \\mu_0$ | $z < -z_{\\alpha}$ | giảm, thấp hơn, chưa đạt |\n\n## 2. Hai loại sai lầm\n\n| | $H_0$ thật ra đúng | $H_0$ thật ra sai |\n| :--- | :--- | :--- |\n| **Bác bỏ** $H_0$ | **Sai lầm loại I**, xác suất $\\alpha$ | Đúng, xác suất $1 - \\beta$ (lực kiểm định) |\n| **Không bác bỏ** $H_0$ | Đúng, xác suất $1 - \\alpha$ | **Sai lầm loại II**, xác suất $\\beta$ |\n\n$\\alpha$ là **mức ý nghĩa**, thường chọn 0,05 hoặc 0,01. Với cùng cỡ mẫu, giảm $\\alpha$ thì $\\beta$ tăng. Muốn giảm cả hai, phải tăng cỡ mẫu.\n\n> [!EXAMPLE] Ví dụ 1: Sai lầm nào đáng sợ hơn?\n> $H_0$: người này không mắc bệnh. $H_1$: người này mắc bệnh.\n> **Loại I:** báo có bệnh cho người khỏe. Người đó lo lắng và tốn thêm một lần xét nghiệm.\n> **Loại II:** báo khỏe cho người có bệnh. Người đó mất cơ hội được điều trị sớm.\n> **Bài học:** không có mức $\\alpha$ đúng cho mọi nơi. Hãy cân nhắc hậu quả của từng loại sai lầm trước khi chọn.\n\n## 3. Giá trị p\n\n**Giá trị p** là xác suất nhận được kết quả **ít nhất cũng lệch như mẫu đang có**, nếu $H_0$ đúng. Giá trị p càng nhỏ, mẫu càng khó xảy ra dưới $H_0$. Quy tắc: **bác bỏ** $H_0$ **khi** $p < \\alpha$. Cách này luôn cho cùng kết luận với cách so sánh với giá trị tới hạn.\n\nGiá trị p **không phải** là xác suất $H_0$ đúng, và cũng không cho biết khác biệt lớn hay nhỏ.\n\n## 4. Năm bước kiểm định\n\n1. Gọi tên tham số, viết $H_0$ và $H_1$.\n2. Chọn mức ý nghĩa $\\alpha$.\n3. Chọn công thức và tính giá trị kiểm định.\n4. So với giá trị tới hạn, hoặc so giá trị p với $\\alpha$.\n5. Kết luận bằng **lời của bài toán**, kèm mức ý nghĩa.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i05_mean",
      "moduleId": "pst_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Con số trung bình có thật sự thay đổi?",
      "summary": "Kiểm định trung bình với mẫu lớn, mẫu nhỏ, hai phía và một phía.",
      "externalUrl": "https://www.youtube.com/watch?v=wmXn1uQbibc",
      "contentText": "> Câu hỏi của bài: **năm ngoái sinh viên tự học trung bình 9 giờ mỗi tuần. Mẫu năm nay cho 10,24 giờ. Đã đủ để nói là có thay đổi chưa?**\n\nHọc xong bài này, bạn thực hiện kiểm định trung bình đủ năm bước và chọn đúng giữa $z$ và $t$ *(CLO1, CLO2, CLO4)*.\n\n## 1. Giá trị kiểm định\n\nÝ tưởng: mẫu lệch khỏi $\\mu_0$ **bao nhiêu lần sai số chuẩn**? Lệch 1 lần là chuyện thường, lệch 3 lần thì đáng ngờ.\n\n| Trường hợp | Giá trị kiểm định | So với |\n| :--- | :---: | :---: |\n| Đã biết $\\sigma$ | $z = \\frac{(\\overline{x} - \\mu_0)\\sqrt{n}}{\\sigma}$ | $z$ |\n| Chưa biết $\\sigma$, $n \\ge 30$ | $z = \\frac{(\\overline{x} - \\mu_0)\\sqrt{n}}{s}$ | $z$ |\n| Chưa biết $\\sigma$, $n < 30$, $X$ chuẩn | $t = \\frac{(\\overline{x} - \\mu_0)\\sqrt{n}}{s}$ | $t$ với $n - 1$ bậc tự do |\n\nVới $\\alpha = 0{,}05$: hai phía dùng $z_{0{,}025} = 1{,}96$, một phía dùng $z_{0{,}05} = 1{,}645$.\n\n\n> [!EXAMPLE] Ví dụ 2: Mẫu lớn, hai phía\n> $n = 50$, $\\overline{x} = 10{,}24$, $s = 4{,}383$. Giờ tự học trung bình có **khác** 9 giờ không? Lấy $\\alpha = 0{,}05$.\n> **Bước 1 và 2:** $H_0: \\mu = 9$; $H_1: \\mu \\ne 9$; $\\alpha = 0{,}05$.\n> **Bước 3:** $z = \\frac{(10{,}24 - 9)\\sqrt{50}}{4{,}383} \\approx 2{,}00$.\n> **Bước 4:** $2{,}00 > 1{,}96$, bác bỏ $H_0$. Giá trị p khoảng 0,045, nhỏ hơn 0,05.\n> **Bước 5:** ở mức ý nghĩa 5%, giờ tự học trung bình đã khác 9 giờ. Nhưng kết quả rất sát ngưỡng: với $\\alpha = 0{,}01$ thì $2{,}00 < 2{,}576$, chưa bác bỏ được.\n\nHãy so với khoảng tin cậy 95% ở bài 4.2: $(9{,}03; \\ 11{,}45)$ **không chứa** 9. Kiểm định hai phía mức $\\alpha$ và khoảng tin cậy $1 - \\alpha$ luôn đi cùng nhau: $\\mu_0$ nằm ngoài khoảng thì bác bỏ $H_0$.\n\n> [!EXAMPLE] Ví dụ 3: Mẫu nhỏ: máy chiết rót có đúng 100 ml không?\n> $n = 9$, $\\overline{x} = 99{,}5$ ml, $s = 0{,}6$ ml, dung tích có phân phối chuẩn, $\\alpha = 0{,}05$.\n> **Giả thuyết:** $H_0: \\mu = 100$; $H_1: \\mu \\ne 100$.\n> **Tính:** $t = \\frac{(99{,}5 - 100)\\sqrt{9}}{0{,}6} = -2{,}5$.\n> **So sánh:** $\\lvert t \\rvert = 2{,}5 > t_{0{,}025;\\,8} = 2{,}306$, bác bỏ $H_0$.\n> **Kết luận:** ở mức 5%, máy rót khác 100 ml và mẫu cho thấy đang rót thiếu. Việc cần làm là hiệu chỉnh máy rồi đo lại, không chỉ ghi vào báo cáo.\n\n## 2. Một phía hay hai phía?\n\nNếu câu hỏi là \"máy có rót **thiếu** không\", thì $H_1: \\mu < 100$ và chỉ cần $t < -t_{0{,}05;\\,8} = -1{,}860$. Ngưỡng một phía dễ vượt hơn. Vì vậy, chọn một phía **sau khi** đã thấy số liệu là gian lận: bạn đang chọn luật chơi theo kết quả.",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i05_prop",
      "moduleId": "pst_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Tuyên bố về tỉ lệ có đứng vững không?",
      "summary": "Kiểm định tỉ lệ, vai trò của cỡ mẫu và cách viết kết luận trung thực.",
      "externalUrl": "https://www.youtube.com/watch?v=tl2BYBseMZs",
      "contentText": "> Câu hỏi của bài: **74% so với 80%: chênh 6 điểm phần trăm trên 200 người có phải là bằng chứng không?**\n\nHọc xong bài này, bạn kiểm định được một tuyên bố về tỉ lệ, phân biệt \"có ý nghĩa thống kê\" với \"quan trọng trong thực tế\" *(CLO1, CLO2, CLO4, CLO5)*.\n\n## 1. Công thức\n\n$$z = \\frac{f - p_0}{\\sqrt{\\frac{p_0(1 - p_0)}{n}}}$$\n\nMẫu số dùng $p_0$, **không** dùng $f$, vì ta đang tính trong thế giới mà $H_0$ đúng. Đây là khác biệt với khoảng tin cậy ở bài 4.3. Điều kiện: $np_0 \\ge 10$ và $n(1 - p_0) \\ge 10$ (một số sách dùng 5).\n\n\n> [!EXAMPLE] Ví dụ 4: Tuyên bố 80% bệnh nhân hài lòng\n> Trong 200 bệnh nhân được chọn ngẫu nhiên (số liệu minh họa) có 148 người hài lòng, $f = 0{,}74$. Tỉ lệ thật có **thấp hơn** 80% không? Lấy $\\alpha = 0{,}05$.\n> **Bước 1 và 2:** $H_0: p = 0{,}8$; $H_1: p < 0{,}8$; $\\alpha = 0{,}05$.\n> **Điều kiện:** $200 \\times 0{,}8 = 160$ và $200 \\times 0{,}2 = 40$, đều từ 10 trở lên.\n> **Bước 3:** $z = \\frac{0{,}74 - 0{,}8}{\\sqrt{0{,}8 \\times 0{,}2/200}} \\approx -2{,}12$.\n> **Bước 4:** $-2{,}12 < -1{,}645$, bác bỏ $H_0$. Giá trị p khoảng 0,017.\n> **Bước 5:** ở mức 5%, dữ liệu cho thấy tỉ lệ hài lòng thấp hơn 80%. Nếu chỉ hỏi 100 người và cũng được 74% thì $z = -1{,}5$, chưa đủ cơ sở bác bỏ.\n\n## 2. Có ý nghĩa thống kê, nhưng có quan trọng không?\n\n- **Mẫu rất lớn** làm cho cả một chênh lệch nhỏ xíu cũng \"có ý nghĩa thống kê\". Luôn báo cáo kèm **độ lớn của chênh lệch** và khoảng tin cậy.\n- **Mẫu quá nhỏ** có thể bỏ sót một chênh lệch lớn. \"Không bác bỏ\" khi $n = 15$ hầu như chưa nói lên điều gì.\n- **Thử nhiều giả thuyết rồi chỉ báo cáo cái \"trúng\"** là làm sai lệch khoa học. Thử 20 giả thuyết đúng với $\\alpha = 0{,}05$, trung bình vẫn có một lần bác bỏ nhầm.\n\n\n> [!TIP] Góc nhìn Việt Nam: tỉ số giới tính khi sinh và sức mạnh của cỡ mẫu\n> Theo Cục Thống kê, năm 2025 cả nước có 110,1 bé trai trên 100 bé gái, tức là tỉ lệ bé trai $110{,}1/210{,}1 \\approx 0{,}524$. Mức tự nhiên khoảng 105 đến 106 bé trai trên 100 bé gái. Lấy 105,5, ta có $p_0 \\approx 0{,}5134$.\n> Chênh lệch chỉ hơn 1 điểm phần trăm. **Giả sử** khảo sát 1.000 ca sinh, $z \\approx 0{,}67$: không phát hiện được. Với 10.000 ca, $z \\approx 2{,}12$: phát hiện được. Muốn thấy một thay đổi nhỏ trong dân số, phải có dữ liệu lớn.\n> Nguồn: [Cục Thống kê, 2026](https://www.nso.gov.vn/bai-top/2026/11/thong-cao-bao-chi-bao-cao-quoc-gia-ve-dang-ky-va-thong-ke-ho-tich-nam-2025-va-bao-cao-thuc-trang-va-xu-huong-nguyen-nhan-tu-vong-tai-viet-nam-giai-doan-2021-2025/); [UNFPA và Tổng cục Thống kê, 2021](https://vietnam.unfpa.org/sites/default/files/pub-pdf/20210308_srb_factsheet_vie_final_0.pdf). Phép kiểm định do ban biên tập tính.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Đặt** $H_0$ **không có dấu bằng.** Dấu bằng luôn nằm ở $H_0$.\n> **Dùng 1,96 cho kiểm định một phía ở mức 5%.** Một phía là 1,645.\n> **Kết luận \"chấp nhận** $H_0$ **là đúng\".** Chỉ nói \"chưa đủ cơ sở bác bỏ\".\n> **Quên dấu âm** khi kiểm định phía trái: phải so với $-z_{\\alpha}$.\n\n## Bài tập và tự kiểm tra cuối bài\n\n1. Thời gian giao hàng được công bố trung bình 30 phút. Đo 64 đơn được $\\overline{x} = 31{,}5$ phút, $s = 6$ phút. Ở mức 5%, thời gian giao có **lâu hơn** công bố không?\n2. Nhà cung cấp cam kết tỉ lệ lỗi không quá 5%. Kiểm tra 400 sản phẩm thấy 26 lỗi. Ở mức 5%, có đủ cơ sở nói cam kết bị vi phạm không?\n3. Với câu 2, hãy viết kết luận bằng hai câu để gửi cho người không học thống kê.\n\n\n*Đáp án: (1)* $z = 2{,}00 > 1{,}645$*, bác bỏ* $H_0$*: giao lâu hơn công bố. (2)* $f = 0{,}065$, $z \\approx 1{,}38 < 1{,}645$*, chưa đủ cơ sở. (3) Gợi ý: \"Tỉ lệ lỗi trong mẫu là 6,5%, cao hơn mức cam kết. Tuy nhiên, chênh lệch này vẫn có thể do ngẫu nhiên, nên cần kiểm tra thêm trước khi khiếu nại.\"*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax, Introductory Statistics 2e](https://openstax.org/books/introductory-statistics-2e/pages/9-introduction), chương 9 về kiểm định một mẫu (tiếng Anh).",
      "config": {},
      "estimatedMinutes": 30,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i05_fc",
      "moduleId": "pst_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Kiểm định giả thuyết (8 thẻ)",
      "summary": "Thuật ngữ và quy tắc kết luận của chương 5.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "pst_fc05_1",
            "front": "Dấu bằng luôn nằm ở giả thuyết nào?",
            "back": "$H_0$"
          },
          {
            "id": "pst_fc05_2",
            "front": "Sai lầm loại I là gì?",
            "back": "Bác bỏ $H_0$ trong khi $H_0$ đúng, xác suất là $\\alpha$"
          },
          {
            "id": "pst_fc05_3",
            "front": "Sai lầm loại II là gì?",
            "back": "Không bác bỏ $H_0$ trong khi $H_0$ sai, xác suất là $\\beta$"
          },
          {
            "id": "pst_fc05_4",
            "front": "Quy tắc dùng giá trị p",
            "back": "Bác bỏ $H_0$ khi $p < \\alpha$"
          },
          {
            "id": "pst_fc05_5",
            "front": "Giá trị tới hạn mức 5%: một phía và hai phía",
            "back": "1,645; 1,96"
          },
          {
            "id": "pst_fc05_6",
            "front": "Giá trị kiểm định trung bình, mẫu lớn",
            "back": "$z = \\frac{(\\overline{x} - \\mu_0)\\sqrt{n}}{s}$"
          },
          {
            "id": "pst_fc05_7",
            "front": "Khi kiểm định tỉ lệ, mẫu số dùng $f$ hay $p_0$?",
            "back": "$p_0$, vì tính trong điều kiện $H_0$ đúng"
          },
          {
            "id": "pst_fc05_8",
            "front": "Kiểm định hai phía và khoảng tin cậy liên hệ thế nào?",
            "back": "$\\mu_0$ nằm ngoài khoảng tin cậy $1 - \\alpha$ thì bác bỏ $H_0$ ở mức $\\alpha$"
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i05_quiz",
      "moduleId": "pst_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Kiểm định tham số (8 câu • 18 phút)",
      "summary": "Kiểm tra cách đặt giả thuyết, hai loại sai lầm, kiểm định trung bình và tỉ lệ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 18,
        "questions": [
          {
            "id": "pst_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Sai lầm loại I xảy ra khi nào?",
            "options": [
              {
                "id": "a",
                "text": "Không bác bỏ $H_0$ trong khi $H_0$ sai"
              },
              {
                "id": "b",
                "text": "Bác bỏ $H_0$ trong khi $H_0$ sai"
              },
              {
                "id": "c",
                "text": "Bác bỏ $H_0$ trong khi $H_0$ đúng"
              },
              {
                "id": "d",
                "text": "Chọn cỡ mẫu quá lớn"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Xác suất của sai lầm loại I bằng mức ý nghĩa $\\alpha$.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "pst_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Với giá trị p và mức ý nghĩa $\\alpha$, khi nào ta bác bỏ $H_0$?",
            "options": [
              {
                "id": "a",
                "text": "Khi $p < \\alpha$"
              },
              {
                "id": "b",
                "text": "Khi $p > \\alpha$"
              },
              {
                "id": "c",
                "text": "Khi $p = 1 - \\alpha$"
              },
              {
                "id": "d",
                "text": "Khi $p > 0{,}5$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giá trị p nhỏ nghĩa là mẫu này khó xảy ra nếu $H_0$ đúng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "pst_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Một trung tâm muốn kiểm tra xem điểm trung bình có cao hơn 65 sau khi đổi giáo trình không. Cặp giả thuyết nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "$H_0: \\mu > 65$; $H_1: \\mu = 65$"
              },
              {
                "id": "b",
                "text": "$H_0: \\mu = 65$; $H_1: \\mu > 65$"
              },
              {
                "id": "c",
                "text": "$H_0: \\mu = 65$; $H_1: \\mu < 65$"
              },
              {
                "id": "d",
                "text": "$H_0: \\overline{x} = 65$; $H_1: \\overline{x} > 65$"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Dấu bằng ở $H_0$, điều cần chứng minh ở $H_1$. Giả thuyết nói về $\\mu$ của tổng thể, không nói về trung bình mẫu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "pst_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Kiểm định cho giá trị p bằng 0,03. Phát biểu nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "Xác suất $H_0$ đúng là 3%"
              },
              {
                "id": "b",
                "text": "Chênh lệch trong thực tế là 3%"
              },
              {
                "id": "c",
                "text": "Bác bỏ $H_0$ ở cả mức 5% và 1%"
              },
              {
                "id": "d",
                "text": "Bác bỏ $H_0$ ở mức 5% nhưng không bác bỏ ở mức 1%"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "$0{,}01 < 0{,}03 < 0{,}05$. Giá trị p không phải là xác suất $H_0$ đúng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "pst_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "$n = 100$, $\\overline{x} = 52$, $s = 8$. Kiểm định $H_0: \\mu = 50$. Giá trị kiểm định $z$ là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "0,25"
              },
              {
                "id": "b",
                "text": "25"
              },
              {
                "id": "c",
                "text": "1,96"
              },
              {
                "id": "d",
                "text": "2,5"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "$z = (52 - 50) \\times 10/8 = 2{,}5$. Số 0,25 là do quên nhân với $\\sqrt{n}$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "pst_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "Hỏi 400 người, có 224 người thích bao bì mới (56%). Ở mức 5%, có đủ cơ sở nói hơn một nửa khách hàng thích bao bì mới không?",
            "options": [
              {
                "id": "a",
                "text": "Có, vì 56% lớn hơn 50%, không cần tính gì thêm"
              },
              {
                "id": "b",
                "text": "Không, vì $z = 0{,}12$"
              },
              {
                "id": "c",
                "text": "Có, vì $z = 2{,}4 > 1{,}645$"
              },
              {
                "id": "d",
                "text": "Không, vì $z = 2{,}4 < 2{,}576$"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "$z = \\frac{0{,}56 - 0{,}5}{\\sqrt{0{,}5 \\times 0{,}5/400}} = 2{,}4$. Kiểm định phía phải mức 5% so với 1,645. Số 2,576 dùng cho hai phía mức 1%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "pst_q05_7",
            "type": "SINGLE_CHOICE",
            "content": "Đo 16 viên thuốc (khối lượng có phân phối chuẩn) được $\\overline{x} = 251{,}2$ mg, $s = 2$ mg. Tiêu chuẩn là 250 mg. Kiểm định hai phía ở mức 5%, biết $t_{0{,}025;\\,15} = 2{,}131$. Kết luận nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "$t = 2{,}4 > 2{,}131$, bác bỏ $H_0$: khối lượng trung bình khác 250 mg"
              },
              {
                "id": "b",
                "text": "$t = 0{,}6$, chưa đủ cơ sở bác bỏ $H_0$"
              },
              {
                "id": "c",
                "text": "$t = 2{,}4$, chưa đủ cơ sở vì mẫu nhỏ"
              },
              {
                "id": "d",
                "text": "$t = 9{,}6$, bác bỏ $H_0$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$t = (251{,}2 - 250) \\times 4/2 = 2{,}4$. Mẫu nhỏ đã được tính tới trong giá trị $t$ tới hạn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "pst_q05_8",
            "type": "SINGLE_CHOICE",
            "content": "Nhóm thử 20 giả thuyết khác nhau trên cùng bộ dữ liệu, chỉ một cái có $p < 0{,}05$. Cách báo cáo nào đúng đắn nhất?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ báo cáo giả thuyết có $p < 0{,}05$ cho gọn"
              },
              {
                "id": "b",
                "text": "Nêu rõ đã thử 20 giả thuyết, xem kết quả này là gợi ý và kiểm tra lại bằng mẫu mới"
              },
              {
                "id": "c",
                "text": "Khẳng định cả 19 giả thuyết $H_0$ còn lại đều đúng"
              },
              {
                "id": "d",
                "text": "Đổi $\\alpha$ thành 0,10 để có thêm kết quả"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Với 20 lần thử ở mức 5%, trung bình có một lần bác bỏ nhầm. Che giấu số lần thử là thiếu trung thực.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 18,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i05_survey",
      "moduleId": "pst_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2, nhóm: Một câu hỏi, một mẫu, một kết luận",
      "summary": "Tuần 4 đến 6: khảo sát ít nhất 40 người, tóm tắt, ước lượng, kiểm định và viết kết luận trung thực.",
      "externalUrl": "",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Nhóm được dùng AI để góp ý câu chữ của phiếu hỏi và kiểm tra chính tả. Thu thập số liệu, chọn công thức, tính toán và kết luận phải do nhóm tự làm. Ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm tra và sửa những gì.\n\n## Yêu cầu\n\nNhóm 3 đến 5 người, tuần 4 đến tuần 6. Đề tài **Một câu hỏi, một mẫu, một kết luận**: dùng số liệu tự thu thập để trả lời một câu hỏi trong ngành học hoặc đời sống sinh viên *(CLO2, CLO3, CLO4, CLO5)*:\n\n1. **Chọn câu hỏi (tuần 4):** cần một biến số đo được (giờ ngủ, số bước chân, thời gian chờ) và một câu hỏi có hoặc không.\n2. **Lập kế hoạch lấy mẫu (tuần 4):** tổng thể là ai, chọn người bằng cách nào, ai làm việc gì, ngày nào xong. Cỡ mẫu tối thiểu là 40.\n3. **Thu thập (tuần 5):** xin đồng ý, không ghi tên, không hỏi thông tin sức khỏe riêng tư. Ghi lại số người từ chối.\n4. **Tóm tắt:** bảng tần số, một biểu đồ, trung bình, độ lệch chuẩn điều chỉnh và tỉ lệ mẫu.\n5. **Ước lượng:** khoảng tin cậy 95% cho trung bình và cho tỉ lệ, kèm một câu diễn giải.\n6. **Kiểm định:** một giả thuyết đặt ra **trước khi** thu thập số liệu, làm đủ năm bước.\n7. **Nhìn lại:** mẫu có thể lệch ở đâu, và nếu làm lại nhóm sẽ thay đổi điều gì.\n\n**Sản phẩm:** báo cáo 3 đến 4 trang, kèm tệp số liệu (đã bỏ thông tin nhận dạng).\n\n**Trước khi nộp, hãy tự kiểm tra:** mẫu của nhóm có thật sự ngẫu nhiên không? Nếu là mẫu thuận tiện, hãy nói thẳng và viết kết luận chỉ cho nhóm người đã hỏi.\n\n**Về cách đánh giá:** đề cương không có bài tập nhóm lấy điểm. Bài này do ban biên tập thêm vào để luyện CLO3 đến CLO5. Cỡ mẫu và số trang là gợi ý của khóa mở.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Kế hoạch và tổ chức nhóm (CLO3)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Tổng thể, cách chọn người, phân công và thời hạn rõ ràng; ai cũng tham gia."
          },
          {
            "criterion": "Tính toán đúng (CLO2)",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Bảng tần số, đặc trưng mẫu, khoảng tin cậy và kiểm định đúng công thức, đúng điều kiện."
          },
          {
            "criterion": "Giải quyết vấn đề và diễn giải (CLO4)",
            "weightPercent": 30,
            "maxPoints": 3,
            "description": "Kết luận trả lời đúng câu hỏi ban đầu, bằng lời dễ hiểu, không nói quá điều số liệu cho phép."
          },
          {
            "criterion": "Trung thực và nhìn lại (CLO5)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Nêu rõ điểm lệch của mẫu, số người từ chối và phần có AI hỗ trợ; bảo vệ người trả lời."
          }
        ]
      },
      "estimatedMinutes": 300,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_probstat_001030",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "isPublished": true,
      "createdAt": "2026-12-26T12:00:00Z",
      "updatedAt": "2026-12-26T12:00:00Z",
      "id": "pst_i05_final_quiz",
      "moduleId": "pst_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề tổng hợp cuối khóa: Xác suất thống kê (20 câu • 20 phút)",
      "summary": "Tự kiểm tra kiến thức của cả khóa trước khi thi trắc nghiệm cuối kỳ.",
      "externalUrl": "",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "pst_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Công thức cộng cho hai biến cố bất kỳ $A$ và $B$ là gì?",
            "options": [
              {
                "id": "a",
                "text": "$P(A + B) = P(A) + P(B)$"
              },
              {
                "id": "b",
                "text": "$P(A + B) = P(A)P(B)$"
              },
              {
                "id": "c",
                "text": "$P(A + B) = P(A) + P(B) - P(AB)$"
              },
              {
                "id": "d",
                "text": "$P(A + B) = 1 - P(AB)$"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Phần chung $AB$ bị tính hai lần nên phải trừ đi một lần.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pst_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Nếu $X \\sim B(n; p)$ thì phương sai của $X$ bằng bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "$np(1 - p)$"
              },
              {
                "id": "b",
                "text": "$np$"
              },
              {
                "id": "c",
                "text": "$\\sqrt{np}$"
              },
              {
                "id": "d",
                "text": "$n(1 - p)$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kỳ vọng là $np$, phương sai là $np(1 - p)$.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pst_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Đại lượng nào là ước lượng không chệch của trung bình tổng thể $\\mu$?",
            "options": [
              {
                "id": "a",
                "text": "Phương sai mẫu"
              },
              {
                "id": "b",
                "text": "Trung bình mẫu"
              },
              {
                "id": "c",
                "text": "Giá trị lớn nhất của mẫu"
              },
              {
                "id": "d",
                "text": "Cỡ mẫu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$E(\\overline{X}) = \\mu$ với mọi cỡ mẫu.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pst_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Mức ý nghĩa $\\alpha$ là xác suất của điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Không bác bỏ $H_0$ khi $H_0$ sai"
              },
              {
                "id": "b",
                "text": "$H_0$ đúng"
              },
              {
                "id": "c",
                "text": "$H_1$ đúng"
              },
              {
                "id": "d",
                "text": "Bác bỏ $H_0$ khi $H_0$ đúng"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Đó là xác suất tối đa của sai lầm loại I mà ta chấp nhận.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pst_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Biển số gồm 1 chữ cái (26 chữ) và 3 chữ số, được phép lặp. Có bao nhiêu biển số?",
            "options": [
              {
                "id": "a",
                "text": "18.720"
              },
              {
                "id": "b",
                "text": "780"
              },
              {
                "id": "c",
                "text": "56"
              },
              {
                "id": "d",
                "text": "26.000"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "$26 \\times 10^3 = 26.000$. Số 18.720 ứng với trường hợp các chữ số khác nhau.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pst_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "$P(A) = 0{,}7$, $P(B) = 0{,}4$, $P(AB) = 0{,}3$. Tính $P(A + B)$.",
            "options": [
              {
                "id": "a",
                "text": "1,1"
              },
              {
                "id": "b",
                "text": "0,28"
              },
              {
                "id": "c",
                "text": "0,8"
              },
              {
                "id": "d",
                "text": "0,5"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "$0{,}7 + 0{,}4 - 0{,}3 = 0{,}8$. Kết quả 1,1 là do quên trừ phần chung.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pst_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Cho $X \\sim N(100; 25)$. Tính $P(X \\le 105)$, biết $\\Phi(1) = 0{,}841$.",
            "options": [
              {
                "id": "a",
                "text": "0,841"
              },
              {
                "id": "b",
                "text": "0,159"
              },
              {
                "id": "c",
                "text": "0,579"
              },
              {
                "id": "d",
                "text": "0,5"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$\\sigma = \\sqrt{25} = 5$ nên $z = (105 - 100)/5 = 1$. Số 25 trong ký hiệu là phương sai.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pst_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Giữ nguyên cỡ mẫu, tăng độ tin cậy từ 95% lên 99% thì khoảng tin cậy thay đổi ra sao?",
            "options": [
              {
                "id": "a",
                "text": "Hẹp lại"
              },
              {
                "id": "b",
                "text": "Rộng ra"
              },
              {
                "id": "c",
                "text": "Không đổi"
              },
              {
                "id": "d",
                "text": "Dịch sang phải"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$z$ tăng từ 1,96 lên 2,576, nên độ chính xác $\\varepsilon$ lớn hơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pst_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Muốn biết thời gian chờ có giảm so với mức cũ 20 phút không, nên đặt giả thuyết nào?",
            "options": [
              {
                "id": "a",
                "text": "$H_0: \\mu = 20$; $H_1: \\mu > 20$"
              },
              {
                "id": "b",
                "text": "$H_0: \\mu < 20$; $H_1: \\mu = 20$"
              },
              {
                "id": "c",
                "text": "$H_0: \\mu = 20$; $H_1: \\mu < 20$"
              },
              {
                "id": "d",
                "text": "$H_0: \\mu \\ne 20$; $H_1: \\mu = 20$"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Điều cần bằng chứng là \"giảm\", nên đặt ở $H_1$. Dấu bằng nằm ở $H_0$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pst_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Bước nào cần làm trước khi tính cỡ mẫu cho một cuộc khảo sát?",
            "options": [
              {
                "id": "a",
                "text": "Nhập số liệu vào Excel"
              },
              {
                "id": "b",
                "text": "Viết phần kết luận"
              },
              {
                "id": "c",
                "text": "Chọn biểu đồ để trình bày"
              },
              {
                "id": "d",
                "text": "Thống nhất mục tiêu, sai số chấp nhận được và độ tin cậy"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Công thức cỡ mẫu cần $\\varepsilon$ và $z$, đều xuất phát từ mục tiêu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pst_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Kết quả kiểm định không như nhóm mong đợi. Thái độ nào phù hợp nhất với người làm khoa học?",
            "options": [
              {
                "id": "a",
                "text": "Báo cáo đúng kết quả, xem lại cách lấy mẫu và nêu hướng tìm hiểu tiếp"
              },
              {
                "id": "b",
                "text": "Bỏ vài số liệu để đạt kết quả mong muốn"
              },
              {
                "id": "c",
                "text": "Đổi sang kiểm định một phía cho dễ bác bỏ"
              },
              {
                "id": "d",
                "text": "Không nộp phần này"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kết quả \"không bác bỏ\" cũng là thông tin. Sửa dữ liệu hoặc luật chơi sau khi biết kết quả là thiếu trung thực.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pst_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Mẫu có $x_i$ = 5, 6, 8 với $n_i$ = 20, 30, 50. Trung bình mẫu là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "6,33"
              },
              {
                "id": "b",
                "text": "6,8"
              },
              {
                "id": "c",
                "text": "6"
              },
              {
                "id": "d",
                "text": "7,2"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$(20 \\times 5 + 30 \\times 6 + 50 \\times 8)/100 = 6{,}8$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pst_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Ba dây chuyền sản xuất 50%, 30%, 20% sản lượng với tỉ lệ lỗi 4%, 2%, 5%. Tỉ lệ lỗi chung của nhà máy là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "3,67%"
              },
              {
                "id": "b",
                "text": "3,6%"
              },
              {
                "id": "c",
                "text": "11%"
              },
              {
                "id": "d",
                "text": "4%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Xác suất đầy đủ: $0{,}5 \\times 0{,}04 + 0{,}3 \\times 0{,}02 + 0{,}2 \\times 0{,}05 = 0{,}036$. Số 3,67% là do lấy trung bình cộng đơn giản.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pst_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Mỗi thiết bị hoạt động tốt với xác suất 0,9, độc lập với nhau. Lô 10 thiết bị có xác suất cả 10 đều tốt gần nhất với số nào?",
            "options": [
              {
                "id": "a",
                "text": "0,9"
              },
              {
                "id": "b",
                "text": "0,651"
              },
              {
                "id": "c",
                "text": "0,349"
              },
              {
                "id": "d",
                "text": "0,099"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "$0{,}9^{10} \\approx 0{,}349$. Từng thiết bị rất tốt nhưng cả lô cùng tốt lại không dễ.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pst_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Trang web nhận trung bình 2 báo lỗi mỗi ngày theo phân phối Poisson. Xác suất một ngày không có báo lỗi nào là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "0,5"
              },
              {
                "id": "b",
                "text": "0,271"
              },
              {
                "id": "c",
                "text": "0,865"
              },
              {
                "id": "d",
                "text": "0,135"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "$P(X = 0) = e^{-2} \\approx 0{,}135$. Số 0,271 là xác suất có đúng 1 báo lỗi.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pst_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Mẫu 100 hóa đơn có trung bình 150 và $s = 20$ (nghìn đồng). Khoảng tin cậy 95% cho trung bình là gì?",
            "options": [
              {
                "id": "a",
                "text": "(146,08; 153,92)"
              },
              {
                "id": "b",
                "text": "(110,80; 189,20)"
              },
              {
                "id": "c",
                "text": "(149,61; 150,39)"
              },
              {
                "id": "d",
                "text": "(148,00; 152,00)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$\\varepsilon = 1{,}96 \\times 20/\\sqrt{100} = 3{,}92$. Khoảng (110,80; 189,20) là do quên chia cho $\\sqrt{n}$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pst_qf_17",
            "type": "SINGLE_CHOICE",
            "content": "Lập kế hoạch ước lượng một tỉ lệ với sai số tối đa 10 điểm phần trăm, độ tin cậy 95%, chưa có thông tin trước. Cần ít nhất bao nhiêu phiếu hợp lệ?",
            "options": [
              {
                "id": "a",
                "text": "97"
              },
              {
                "id": "b",
                "text": "96"
              },
              {
                "id": "c",
                "text": "385"
              },
              {
                "id": "d",
                "text": "100"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$1{,}96^2 \\times 0{,}25/0{,}1^2 = 96{,}04$, làm tròn lên 97.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pst_qf_18",
            "type": "SINGLE_CHOICE",
            "content": "Trước đây tỉ lệ khiếu nại là 8%. Mẫu 400 đơn mới có 48 khiếu nại (12%). Ở mức 5%, có đủ cơ sở nói tỉ lệ khiếu nại đã tăng không?",
            "options": [
              {
                "id": "a",
                "text": "Không, $z \\approx 0{,}15 < 1{,}645$"
              },
              {
                "id": "b",
                "text": "Có, $z \\approx 2{,}95 > 1{,}645$"
              },
              {
                "id": "c",
                "text": "Không, vì 4 điểm phần trăm là quá nhỏ"
              },
              {
                "id": "d",
                "text": "Không thể kết luận vì chưa biết $\\sigma$"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$z = \\frac{0{,}12 - 0{,}08}{\\sqrt{0{,}08 \\times 0{,}92/400}} \\approx 2{,}95$. Kiểm định tỉ lệ dùng $p_0$, không cần biết $\\sigma$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pst_qf_19",
            "type": "SINGLE_CHOICE",
            "content": "$n = 64$, $\\overline{x} = 74$, $s = 16$. Kiểm định $H_0: \\mu = 70$ với $H_1: \\mu \\ne 70$. Kết luận nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "$z = 0{,}25$, không bác bỏ ở mức nào"
              },
              {
                "id": "b",
                "text": "$z = 2$, bác bỏ ở cả mức 5% và 1%"
              },
              {
                "id": "c",
                "text": "$z = 2$, bác bỏ ở mức 5% nhưng không bác bỏ ở mức 1%"
              },
              {
                "id": "d",
                "text": "$z = 2$, không bác bỏ ở mức 5%"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "$z = (74 - 70) \\times 8/16 = 2$, nằm giữa 1,96 và 2,576.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Tổng hợp"
          },
          {
            "id": "pst_qf_20",
            "type": "SINGLE_CHOICE",
            "content": "Bạn phát hiện một lỗi công thức trong báo cáo nhóm đã nộp, làm kết luận thay đổi. Nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Im lặng vì báo cáo đã nộp"
              },
              {
                "id": "b",
                "text": "Chỉ sửa số cuối cùng cho khớp kết luận cũ"
              },
              {
                "id": "c",
                "text": "Đổ lỗi cho phần mềm tính toán"
              },
              {
                "id": "d",
                "text": "Báo cho nhóm và giảng viên, nộp bản sửa, ghi rõ chỗ sai"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Cẩn thận và trung thực gồm cả việc sửa sai công khai. Kết luận sai có thể dẫn đến quyết định sai.",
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
      "id": "pst_ann_welcome",
      "classId": "public_lms_probstat_001030",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng bạn đến với khóa Xác suất thống kê (001030)!",
      "content": "Khóa học có 5 chương trong 6 tuần, bám theo đề cương 001030. Hãy đọc bài hướng dẫn học, chuẩn bị một máy tính cầm tay có chế độ thống kê, rồi vào Chương 1. Bạn có thể đặt câu hỏi ở mục Hỏi đáp của từng bài.",
      "isPinned": true,
      "createdAt": "2026-12-26T12:00:00Z"
    }
  ]
}
PST_SEED_JSON;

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
