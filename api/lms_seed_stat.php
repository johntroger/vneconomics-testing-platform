<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & Deep OER v2.0 Upgrader for the Open Free Course:
 * "Thống kê Kinh doanh (075456)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/businessStatsLmsSeed.ts (7 modules, 23 published items).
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
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['stat_i00_openstax']);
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
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.0 (Đề cương 075456 • 2 Tín chỉ • 6 Chương). Tích hợp bài giảng & công thức KaTeX kèm hàm Excel/SPSS, 6 video YouTube Crash Course Statistics, giáo trình Mở OpenStax Business Statistics 2e & OpenIntro, 36 Flashcards, 6 phòng thi Quiz tính giờ và 2 Bài tập Rubric RUB002.",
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
          "activity": "Video + 4 Thang đo & Mã hóa + 6 Flashcards + Quiz C1"
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Thu thập Dữ liệu",
          "activity": "Video + Phương pháp chọn mẫu + 6 Flashcards + Quiz C2"
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Tóm tắt và Trình bày Dữ liệu",
          "activity": "Video + Phân tổ & Biểu đồ + Bài tập 1 (20%) + Quiz C3"
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Đo lường các Đại lượng Thống kê",
          "activity": "Video + Mean/Median/SD/CV + 6 Flashcards + Quiz C4"
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Ước lượng các Tham số Tổng thể",
          "activity": "Video + Khoảng tin cậy Z/t + Bài tập 2 (20%) + Quiz C5"
        },
        {
          "week": "Tuần 6 (25g)",
          "topic": "Chương 6: Kiểm định Giả thuyết Thống kê",
          "activity": "Video + H0/H1 & p-value + 6 Flashcards + Đề Cuối kỳ (12 câu • 60%)"
        }
      ],
      "capstoneScenario": {
        "title": "Dự án Phân tích Dữ liệu Khảo sát Khách hàng & Doanh thu bằng Excel / SPSS",
        "description": "Xuyên suốt 6 chương, bạn thiết kế phiếu khảo sát, mã hóa thang đo, tóm tắt dữ liệu bằng biểu đồ, đo lường độ tập trung–phân tán, ước lượng khoảng tin cậy và kiểm định giả thuyết cho 1 bài toán kinh doanh thực tế (VD: mức chi tiêu trung bình của khách hàng TMĐT).",
        "deliverables": [
          "Bảng mã hóa biến, bảng phân tổ & bộ biểu đồ trực quan (C1–C3)",
          "Báo cáo Thống kê mô tả, Ước lượng khoảng tin cậy & Kiểm định giả thuyết (C4–C6)",
          "Đề tổng hợp Cuối kỳ 12 câu bao phủ 6 chương (≥ 60%)"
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
      "title": "Bài giảng Chương 1: Giới thiệu Ứng dụng Thống kê Kinh doanh",
      "summary": "Video Crash Course #1 + Tổng thể vs Mẫu, Thống kê mô tả vs Suy diễn, 4 Thang đo (NOIR) & Mã hóa dữ liệu Excel/SPSS.",
      "contentText": "## 1. Tổng thể, Mẫu, Tham số & Thống kê mẫu\n- Tổng thể (Population, ký hiệu quy mô $N$): Toàn bộ các đối tượng cần nghiên cứu. Đặc trưng đo lường của tổng thể gọi là Tham số (Parameter: trung bình $\\mu$, phương sai $\\sigma^2$, tỷ lệ $p$).\n- Mẫu (Sample, ký hiệu quy mô $n$): Tập con trích ra từ tổng thể. Đặc trưng đo lường của mẫu gọi là Thống kê mẫu (Statistic: trung bình $\\bar{x}$, phương sai $s^2$, tỷ lệ $\\hat{p}$).\n\n## 2. Thống kê Mô tả vs. Thống kê Suy diễn\n- **Thống kê mô tả (*Descriptive*)**: Thu thập, tóm tắt, trình bày dữ liệu bằng bảng, biểu đồ và các số đo trung bình/độ lệch chuẩn.\n- **Thống kê suy diễn (*Inferential*)**: Dùng dữ liệu từ MẪU để ước lượng và kiểm định giả thuyết cho TỔNG THỂ.\n\n## 3. Bốn loại Thang đo Thống kê (Ghi nhớ nhanh: N – O – I – R)\n- **Định danh (*Nominal*)**: Chỉ phân loại nhãn, không có thứ tự (VD: Giới tính, Tỉnh thành, Phương thức thanh toán QR/COD).\n- **Thứ bậc (*Ordinal*)**: Có thứ tự hơn kém nhưng khoảng cách không đều (VD: Xếp loại Khá/Giỏi, Thang Likert 1–5 mức độ hài lòng).\n- **Khoảng (*Interval*)**: Khoảng cách bằng nhau nhưng KHÔNG có điểm 0 tuyệt đối (VD: Nhiệt độ °C, Năm lịch, Điểm IQ).\n- **Tỷ lệ (*Ratio*)**: Có điểm 0 tuyệt đối (0 nghĩa là không có gì), chia được tỷ lệ gấp đôi (VD: Doanh thu, Tuổi, Số đơn hàng, Chi tiêu tháng).\n\n> [!EXAMPLE] Ví dụ thực hành Mã hóa dữ liệu (Worked Example)\n> Khi nhập bảng khảo sát vào SPSS/Excel:\n> - **Biến `GioiTinh` (*Nominal*)**: `1 = Nam`, `2 = Nữ` → KHÔNG tính trung bình cộng của mã hóa này!\n> - **Biến `HaiLong` (*Ordinal — Likert 5 mức*)**: `1 = Rất không hài lòng` ... `5 = Rất hài lòng`.\n> - **Biến `ChiTieuThang` (*Ratio — triệu đồng*)**: nhập số thực, tính được Mean, Median, SD và tỷ số.\n\n## 5. Lỗi hay gặp khi đi thi\n- Nhầm số áo cầu thủ, mã bưu chính hay mã số sinh viên là dữ liệu định lượng — thực chất chúng chỉ là nhãn phân loại (Thang đo Định danh — Nominal).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e) — Chapter 1 (Sampling and Data).",
      "config": {},
      "estimatedMinutes": 20,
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
      "id": "stat_i01_quiz",
      "moduleId": "stat_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Thang đo & Khái niệm cơ bản (6 câu • 10 phút)",
      "summary": "Phòng thi tính giờ kiểm tra CLO1 & CLO3 về tổng thể/mẫu và 4 loại thang đo.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "st1_q1",
            "type": "SINGLE_CHOICE",
            "content": "Biến \"Mức độ hài lòng của khách hàng\" với các mức: Rất không hài lòng, Không hài lòng, Bình thường, Hài lòng, Rất hài lòng thuộc thang đo nào?",
            "options": [
              {
                "id": "a",
                "text": "Thang đo Định danh (Nominal)"
              },
              {
                "id": "b",
                "text": "Thang đo Thứ bậc (Ordinal)"
              },
              {
                "id": "c",
                "text": "Thang đo Khoảng (Interval)"
              },
              {
                "id": "d",
                "text": "Thang đo Tỷ lệ (Ratio)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Các mức độ hài lòng có thứ tự hơn kém rõ ràng nhưng khoảng cách giữa các mức không nhất thiết bằng nhau → Ordinal."
          },
          {
            "id": "st1_q2",
            "type": "SINGLE_CHOICE",
            "content": "Biến \"Doanh thu tháng của cửa hàng (triệu đồng)\" thuộc thang đo nào?",
            "options": [
              {
                "id": "a",
                "text": "Thang đo Tỷ lệ (Ratio)"
              },
              {
                "id": "b",
                "text": "Thang đo Khoảng (Interval)"
              },
              {
                "id": "c",
                "text": "Thang đo Thứ bậc (Ordinal)"
              },
              {
                "id": "d",
                "text": "Thang đo Định danh (Nominal)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Doanh thu có điểm 0 tuyệt đối (0 đồng nghĩa là không bán được hàng) và 200 triệu gấp đôi 100 triệu → Ratio."
          },
          {
            "id": "st1_q3",
            "type": "SINGLE_CHOICE",
            "content": "Mã số thuế doanh nghiệp hoặc mã đơn hàng Shopee (VD: 26120045) thuộc loại thang đo nào?",
            "options": [
              {
                "id": "a",
                "text": "Thang đo Định danh (Nominal)"
              },
              {
                "id": "b",
                "text": "Thang đo Tỷ lệ (Ratio)"
              },
              {
                "id": "c",
                "text": "Thang đo Khoảng (Interval)"
              },
              {
                "id": "d",
                "text": "Biến định lượng liên tục"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dù viết bằng chữ số nhưng chỉ dùng để định danh/phân biệt đối tượng, không có ý nghĩa cộng trừ → Nominal."
          },
          {
            "id": "st1_q4",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát 200 sinh viên trong tổng số 15.000 sinh viên của trường thấy chi tiêu trung bình là 3,5 triệu/tháng. Con số 3,5 triệu là:",
            "options": [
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
              },
              {
                "id": "d",
                "text": "Sai số chọn mẫu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tính từ mẫu $n = 200$ sinh viên nên là thống kê mẫu ($\\bar{x}$)."
          },
          {
            "id": "st1_q5",
            "type": "SINGLE_CHOICE",
            "content": "Việc dùng kết quả khảo sát 300 khách hàng để dự báo tỷ lệ hài lòng của toàn bộ 50.000 khách hàng thuộc lĩnh vực nào?",
            "options": [
              {
                "id": "a",
                "text": "Thống kê suy diễn (Inferential Statistics)"
              },
              {
                "id": "b",
                "text": "Thống kê mô tả (Descriptive Statistics)"
              },
              {
                "id": "c",
                "text": "Mã hóa biến định danh"
              },
              {
                "id": "d",
                "text": "Phân tổ thống kê"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Suy rộng kết luận từ mẫu sang tổng thể là nhiệm vụ của Thống kê suy diễn."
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
                "id": "b",
                "text": "Thang đo Tỷ lệ (Ratio)"
              },
              {
                "id": "c",
                "text": "Thang đo Thứ bậc (Ordinal)"
              },
              {
                "id": "d",
                "text": "Thang đo Định danh (Nominal)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "0°C không có nghĩa là \"không có nhiệt độ\" (không có điểm 0 tuyệt đối), nên độ C là thang đo Khoảng."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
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
      "title": "Bài giảng Chương 2: Thu thập Dữ liệu & Phương pháp Chọn mẫu",
      "summary": "Video Crash Course #9 + Dữ liệu sơ cấp/thứ cấp, 4 phương pháp chọn mẫu xác suất & phi xác suất, thiết kế kế hoạch điều tra.",
      "contentText": "## 1. Nguồn Dữ liệu Sơ cấp và Thứ cấp\n- **Dữ liệu sơ cấp (*Primary Data*)**: Tự thu thập lần đầu phục vụ đúng mục tiêu nghiên cứu (khảo sát Google Forms, phỏng vấn sâu, quan sát, thí nghiệm A/B testing trên website).\n- **Dữ liệu thứ cấp (*Secondary Data*)**: Dữ liệu có sẵn từ nguồn khác (Báo cáo tài chính doanh nghiệp, Tổng cục Thống kê GSO, World Bank, dữ liệu CRM/ERP sẵn có).\n\n## 2. Nhóm Phương pháp Chọn mẫu Xác suất (Probability Sampling — cho phép suy diễn thống kê)\n- **Ngẫu nhiên đơn giản (*Simple Random*)**: Mọi phần tử có xác suất được chọn bằng nhau (dùng hàm Excel `=RANDBETWEEN()`).\n- **Hệ thống (*Systematic*)**: Chọn phần tử đầu ngẫu nhiên, sau đó chọn đều theo bước nhảy $k = N/n$.\n- **Phân tầng (*Stratified*)**: Chia tổng thể thành các tầng đồng nhất bên trong (VD: theo vùng miền Bắc/Trung/Nam hoặc quy mô DN nhỏ/vừa/lớn), rồi chọn ngẫu nhiên trong từng tầng → giảm sai số chọn mẫu tốt nhất.\n- **Chọn mẫu theo cụm (*Cluster*)**: Chia thành các cụm tự nhiên (VD: các quận/trường học), chọn ngẫu nhiên một số cụm rồi khảo sát toàn bộ phần tử trong cụm đó → tiết kiệm chi phí di chuyển.\n\n## 3. Nhóm Chọn mẫu Phi xác suất (Non-Probability Sampling)\n- Thuận tiện (Convenience), Phán đoán/Mục đích (Purposive), Định mức (Quota), Quả cầu tuyết (Snowball — dùng cho nhóm khó tiếp cận).\n\n> [!EXAMPLE] Ví dụ thiết kế Chọn mẫu Phân tầng (Worked Example)\n> Một công ty TMĐT có $N = 10.000$ khách hàng gồm 3 nhóm: Vàng ($2.000$), Bạc ($3.000$), Phổ thông ($5.000$). Cần chọn mẫu phân tầng tỷ lệ cỡ $n = 200$.\n> - **Tỷ lệ chọn mẫu**: $f = 200 / 10.000 = 2\\%$.\n> - **Số khách hàng chọn ở từng tầng**: Vàng $= 2.000 \\times 2\\% = 40$; Bạc $= 3.000 \\times 2\\% = 60$; Phổ thông $= 5.000 \\times 2\\% = 100$ (Tổng $= 200$).\n\n## 5. Đạo đức & Thiên lệch Dữ liệu (CLO5)\n- Tránh câu hỏi dẫn dắt (leading questions), thiên lệch không phản hồi (non-response bias) và tuân thủ bảo mật dữ liệu cá nhân.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e) — Section 1.2 (Data, Sampling, and Variation in Data and Sampling).",
      "config": {},
      "estimatedMinutes": 20,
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
            "back": "$k = N / n$ (cỡ tổng thể chia cỡ mẫu), chọn phần tử đầu ngẫu nhiên từ $1$ đến $k$."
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
      "id": "stat_i02_quiz",
      "moduleId": "stat_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Thu thập Dữ liệu & Chọn mẫu (6 câu • 10 phút)",
      "summary": "Phòng thi tính giờ nhận diện nguồn dữ liệu và lựa chọn phương pháp chọn mẫu phù hợp.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 10,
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
                "id": "c",
                "text": "Dữ liệu thí nghiệm"
              },
              {
                "id": "d",
                "text": "Dữ liệu phỏng vấn sâu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dữ liệu đã được doanh nghiệp công bố sẵn trước đó nên là dữ liệu thứ cấp."
          },
          {
            "id": "st2_q2",
            "type": "SINGLE_CHOICE",
            "content": "Nhà nghiên cứu chia toàn bộ sinh viên thành 4 khóa (Năm 1, 2, 3, 4) rồi chọn ngẫu nhiên 50 sinh viên ở MỖI khóa. Đây là phương pháp chọn mẫu nào?",
            "options": [
              {
                "id": "a",
                "text": "Chọn mẫu phân tầng (Stratified sampling)"
              },
              {
                "id": "b",
                "text": "Chọn mẫu theo cụm (Cluster sampling)"
              },
              {
                "id": "c",
                "text": "Chọn mẫu thuận tiện (Convenience sampling)"
              },
              {
                "id": "d",
                "text": "Chọn mẫu quả cầu tuyết"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chia tổng thể thành các tầng (năm học) và rút mẫu ngẫu nhiên trong TẤT CẢ các tầng là chọn mẫu phân tầng."
          },
          {
            "id": "st2_q3",
            "type": "SINGLE_CHOICE",
            "content": "Trong danh sách 1.000 hóa đơn, kế toán chọn ngẫu nhiên hóa đơn số 7 rồi lấy tiếp các hóa đơn số 27, 47, 67,... để kiểm tra. Đây là kỹ thuật:",
            "options": [
              {
                "id": "a",
                "text": "Chọn mẫu hệ thống (Systematic sampling)"
              },
              {
                "id": "b",
                "text": "Chọn mẫu phân tầng"
              },
              {
                "id": "c",
                "text": "Chọn mẫu định mức"
              },
              {
                "id": "d",
                "text": "Chọn mẫu phán đoán"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lấy đều theo bước nhảy cố định $k = 20$ sau điểm khởi đầu ngẫu nhiên là chọn mẫu hệ thống."
          },
          {
            "id": "st2_q4",
            "type": "SINGLE_CHOICE",
            "content": "Sinh viên gửi link Google Form lên nhóm Facebook bạn bè quen biết và thu đủ 150 câu trả lời đầu tiên. Đây là phương pháp:",
            "options": [
              {
                "id": "a",
                "text": "Chọn mẫu thuận tiện (Phi xác suất)"
              },
              {
                "id": "b",
                "text": "Chọn mẫu ngẫu nhiên đơn giản"
              },
              {
                "id": "c",
                "text": "Chọn mẫu phân tầng"
              },
              {
                "id": "d",
                "text": "Chọn mẫu theo cụm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chọn đối tượng dễ tiếp cận nhất là chọn mẫu thuận tiện (phi xác suất)."
          },
          {
            "id": "st2_q5",
            "type": "SINGLE_CHOICE",
            "content": "Công ty có 400 nhân viên nam và 600 nhân viên nữ. Nếu chọn mẫu phân tầng tỷ lệ cỡ $n = 100$, số nhân viên nữ cần chọn là:",
            "options": [
              {
                "id": "a",
                "text": "60 người"
              },
              {
                "id": "b",
                "text": "40 người"
              },
              {
                "id": "c",
                "text": "50 người"
              },
              {
                "id": "d",
                "text": "600 người"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tỷ lệ nữ $= 600/1000 = 60\\% \\Rightarrow 100 \\times 60\\% = 60$ người."
          },
          {
            "id": "st2_q6",
            "type": "SINGLE_CHOICE",
            "content": "Câu hỏi khảo sát: \"Bạn có đồng ý rằng sản phẩm của chúng tôi vượt trội hơn hẳn đối thủ không?\" mắc lỗi thiết kế nào?",
            "options": [
              {
                "id": "a",
                "text": "Câu hỏi dẫn dắt gây thiên lệch câu trả lời"
              },
              {
                "id": "b",
                "text": "Thang đo tỷ lệ thiếu điểm 0"
              },
              {
                "id": "c",
                "text": "Lỗi bước nhảy hệ thống"
              },
              {
                "id": "d",
                "text": "Không có lỗi nào"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Từ ngữ thiên vị (\"vượt trội hơn hẳn\") ép người trả lời nghiêng về một phía (leading question bias)."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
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
      "title": "Bài giảng Chương 3: Tóm tắt và Trình bày Dữ liệu",
      "summary": "Video Crash Course #5 + Bảng tần số, quy tắc phân tổ Sturges & chọn đúng biểu đồ (Bar, Pie, Histogram, Boxplot, Scatter).",
      "contentText": "## 1. Trình bày Dữ liệu Định tính (Categorical Data)\n- Bảng tần số ($f_i$) và tần suất tương đối ($f_i / n \\times 100\\%$).\n- **Biểu đồ cột (*Bar Chart*)**: So sánh tần số giữa các nhóm (các cột tách rời nhau).\n- **Biểu đồ tròn (*Pie Chart*)**: Thể hiện cơ cấu tỷ trọng % trong tổng thể 100% (chỉ nên dùng khi có $\\le 5-6$ nhóm).\n\n## 2. Phân tổ Thống kê & Trình bày Dữ liệu Định lượng\n- Quy tắc Sturges ước lượng số tổ (lớp) $k$ phù hợp cho cỡ mẫu $n$: $$k \\approx 1 + 3{,}322 \\cdot \\log_{10}(n)$$\n- **Khoảng cách tổ (độ rộng lớp)**: $$h = \\frac{X_{\\max} - X_{\\min}}{k}$$\n- **Biểu đồ tần số (*Histogram*)**: Các cột LIỀN KỀ nhau phản ánh hình dạng phân phối (đối xứng, lệch phải hay lệch trái).\n- **Biểu đồ hộp (*Boxplot*)**: Hiển thị nhanh $Min, Q_1, Median, Q_3, Max$ và phát hiện giá trị ngoại lai (Outliers).\n- **Biểu đồ phân tán (*Scatter Plot*)**: Khảo sát mối quan hệ giữa 2 biến định lượng (VD: Chi phí quảng cáo và Doanh thu).\n- **Biểu đồ đường (*Line Chart*)**: Theo dõi xu hướng biến động theo thời gian (Time Series).\n\n> [!EXAMPLE] Ví dụ Phân tổ có lời giải (Worked Example)\n> Khảo sát thời gian giao hàng (phút) của $n = 32$ đơn hàng: nhanh nhất $15$ phút, chậm nhất $55$ phút.\n> - **Số tổ theo Sturges**: $k \\approx 1 + 3{,}322 \\times \\log_{10}(32) \\approx 1 + 3{,}322(1{,}505) = 6$ tổ.\n> - **Độ rộng mỗi tổ**: $h = \\frac{55 - 15}{6} \\approx 6{,}67 \\to$ làm tròn đẹp $h = 7$ (hoặc dùng 5 tổ với $h = 8$ phút: $[15;23), [23;31), [31;39), [39;47), [47;55]$).\n> - **Hàm Excel nhanh**: dùng `PivotTable` (Group) hoặc `=FREQUENCY(data_array, bins_array)`.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e) — Chapter 2 (Descriptive Statistics: Histograms, Frequency Polygons, and Time Series Graphs).",
      "config": {},
      "estimatedMinutes": 20,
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
            "back": "Luôn bằng $1$ (hay $100\\%$)."
          }
        ]
      },
      "estimatedMinutes": 8,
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
      "id": "stat_i03_assign",
      "moduleId": "stat_m03",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1 (20% — Tuần 1–9): Thiết kế Bảng dữ liệu, Phân tổ & Biểu đồ bằng Excel",
      "summary": "Nộp link Google Sheets / Excel & báo cáo ngắn phân tích 1 bộ dữ liệu kinh doanh theo Rubric RUB002.",
      "contentText": "Đề bài (Đóng góp CLO1, CLO2, CLO3, CLO4, CLO5):\n1. Thu thập hoặc chọn 1 tập dữ liệu kinh doanh thực tế (tối thiểu $n = 30$ quan sát, ít nhất 2 biến định tính và 2 biến định lượng — có thể lấy từ GSO, Kaggle hoặc khảo sát sinh viên).\n2. Thiết lập bảng dữ liệu chuẩn, phân loại rõ thang đo (NOIR) của từng biến.\n3. Lập bảng tần số cho 1 biến định tính (vẽ Bar/Pie Chart) và thực hiện phân tổ thống kê cho 1 biến định lượng (tính $k, h$, lập bảng tần số–tần suất tích lũy và vẽ Histogram).\n4. Viết 3 nhận xét hỗ trợ ra quyết định kinh doanh từ các biểu đồ đã vẽ.\n\n---\n📋 RUBRIC CHẤM ĐIỂM BÀI TẬP (RUB002 — theo Đề cương 075456):\n• Hình thức / trình bày (5% — 0,5đ): Rõ ràng, logic, khoa học.\n• Nội dung (95% — 9,5đ): Đảm bảo đạt 100% theo Barem điểm (đúng phương pháp, tính toán chính xác trên Excel/SPSS, diễn giải ý nghĩa kinh doanh rõ ràng).",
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
      "id": "stat_i03_quiz",
      "moduleId": "stat_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Tóm tắt & Trình bày Dữ liệu (6 câu • 10 phút)",
      "summary": "Phòng thi tính giờ kiểm tra chọn biểu đồ, bảng tần số và quy tắc phân tổ.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "st3_q1",
            "type": "SINGLE_CHOICE",
            "content": "Để thể hiện phân phối tần số của biến định lượng liên tục \"Thu nhập tháng của nhân viên\", biểu đồ phù hợp nhất là:",
            "options": [
              {
                "id": "a",
                "text": "Biểu đồ tần số (Histogram)"
              },
              {
                "id": "b",
                "text": "Biểu đồ tròn (Pie Chart)"
              },
              {
                "id": "c",
                "text": "Biểu đồ cột rời (Bar Chart)"
              },
              {
                "id": "d",
                "text": "Biểu đồ mạng nhện"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Histogram có các cột liền kề nhau phản ánh trực quan phân phối của biến định lượng đã phân tổ."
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
                "id": "b",
                "text": "Biểu đồ tròn (Pie Chart)"
              },
              {
                "id": "c",
                "text": "Biểu đồ cột chồng"
              },
              {
                "id": "d",
                "text": "Bảng tần số 1 chiều"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Scatter Plot biểu diễn từng cặp giá trị $(X_i, Y_i)$ để nhận diện xu hướng tương quan thuận/nghịch."
          },
          {
            "id": "st3_q3",
            "type": "SINGLE_CHOICE",
            "content": "Một mẫu gồm $n = 50$ cửa hàng có doanh thu nhỏ nhất $100$ triệu và lớn nhất $350$ triệu. Nếu chia thành $k = 5$ tổ đều nhau, độ rộng mỗi tổ $h$ là:",
            "options": [
              {
                "id": "a",
                "text": "50 triệu"
              },
              {
                "id": "b",
                "text": "70 triệu"
              },
              {
                "id": "c",
                "text": "25 triệu"
              },
              {
                "id": "d",
                "text": "100 triệu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$h = (350 - 100) / 5 = 50$ triệu."
          },
          {
            "id": "st3_q4",
            "type": "SINGLE_CHOICE",
            "content": "Trong một bảng tần số gồm 200 đơn hàng, có 44 đơn thanh toán bằng ví điện tử. Tần suất tương đối của nhóm này là:",
            "options": [
              {
                "id": "a",
                "text": "22%"
              },
              {
                "id": "b",
                "text": "44%"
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
            "explanation": "Tần suất tương đối $= (44 / 200) \\times 100\\% = 22\\%$."
          },
          {
            "id": "st3_q5",
            "type": "SINGLE_CHOICE",
            "content": "Biểu đồ nào cung cấp đầy đủ \"Tóm tắt 5 số\" (Min, $Q_1$, Median, $Q_3$, Max) và đánh dấu rõ điểm ngoại lai?",
            "options": [
              {
                "id": "a",
                "text": "Biểu đồ hộp (Boxplot)"
              },
              {
                "id": "b",
                "text": "Biểu đồ tròn (Pie Chart)"
              },
              {
                "id": "c",
                "text": "Biểu đồ đường (Line Chart)"
              },
              {
                "id": "d",
                "text": "Biểu đồ cột (Bar Chart)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Boxplot được thiết kế chuyên biệt để hiển thị 5 giá trị tứ phân vị và các điểm ngoại lai (Outliers)."
          },
          {
            "id": "st3_q6",
            "type": "SINGLE_CHOICE",
            "content": "Khi bảng dữ liệu định tính có tới 25 tỉnh thành khác nhau, vì sao KHÔNG nên dùng biểu đồ tròn (Pie Chart)?",
            "options": [
              {
                "id": "a",
                "text": "Quá nhiều lát cắt nhỏ gây rối mắt, khó so sánh tỷ trọng chính xác"
              },
              {
                "id": "b",
                "text": "Biểu đồ tròn chỉ dùng cho biến định lượng"
              },
              {
                "id": "c",
                "text": "Excel không vẽ được biểu đồ tròn"
              },
              {
                "id": "d",
                "text": "Tổng tỷ trọng vượt quá 100%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Với nhiều danh mục, Bar Chart ngang sắp xếp giảm dần dễ đọc và so sánh hơn hẳn Pie Chart."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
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
      "title": "Bài giảng Chương 4: Đo lường các Đại lượng Thống kê cho Dữ liệu",
      "summary": "Video Crash Course #4 + Mean/Median/Mode, Phương sai/Độ lệch chuẩn, Hệ số biến thiên $CV$, Z-score & Hàm Excel.",
      "contentText": "## 1. Các đại lượng đo lường Độ tập trung (Central Tendency)\n- **Trung bình mẫu**: $$\\bar{x} = \\frac{\\sum_{i=1}^n x_i}{n}$$ (Excel: `=AVERAGE(...)`). Nhạy cảm với giá trị ngoại lai (Outliers).\n- Trung vị (Median — $Me$): Giá trị đứng chính giữa khi sắp xếp dãy số tăng dần (Excel: `=MEDIAN(...)`). Bền vững trước ngoại lai — nên dùng cho dữ liệu lệch như thu nhập, giá nhà.\n- Yếu vị (Mode — $Mo$): Giá trị xuất hiện nhiều nhất (Excel: `=MODE.SNGL(...)`). Dùng được cho cả dữ liệu định tính.\n- **Quy tắc nhận diện độ lệch**: Phân phối lệch phải $\\Rightarrow \\bar{x} > Me$; lệch trái $\\Rightarrow \\bar{x} < Me$; đối xứng $\\Rightarrow \\bar{x} \\approx Me \\approx Mo$.\n\n## 2. Các đại lượng đo lường Độ phân tán (Dispersion)\n- **Khoảng biến thiên**: $R = X_{\\max} - X_{\\min}$; Khoảng tứ phân vị: $IQR = Q_3 - Q_1$.\n- Phương sai mẫu ($s^2$) & Độ lệch chuẩn mẫu ($s$):\n$$s^2 = \\frac{\\sum_{i=1}^n (x_i - \\bar{x})^2}{n - 1} \\quad \\text{và} \\quad s = \\sqrt{s^2}$$ (Excel: `=VAR.S(...)` và `=STDEV.S(...)`).\n- Hệ số biến thiên ($CV$): Dùng để so sánh mức độ biến động / rủi ro giữa 2 tập dữ liệu khác đơn vị hoặc khác trung bình:\n$$CV = \\frac{s}{\\bar{x}} \\times 100\\%$$\n- **Điểm chuẩn hóa Z-score**: $z_i = \\frac{x_i - \\bar{x}}{s}$ (đo khoảng cách tính bằng số lần độ lệch chuẩn so với trung bình; nếu $|z| > 3$ thường là ngoại lai).\n\n> [!EXAMPLE] Ví dụ tính toán có lời giải (Worked Example)\n> Doanh số (triệu đồng) của 5 ngày: $10, 12, 14, 14, 20$.\n> - **Trung bình**: $\\bar{x} = (10+12+14+14+20)/5 = 14$. Trung vị $Me = 14$. Mode $Mo = 14$.\n> - **Tổng bình phương độ lệch**: $(10-14)^2 + (12-14)^2 + 0 + 0 + (20-14)^2 = 16 + 4 + 36 = 56$.\n> - **Phương sai mẫu**: $s^2 = \\frac{56}{5 - 1} = 14 \\implies$ Độ lệch chuẩn mẫu $s = \\sqrt{14} \\approx 3{,}74$ triệu.\n> - **Hệ số biến thiên**: $CV = \\frac{3{,}74}{14} \\times 100\\% \\approx 26{,}7\\%$.\n\n## 4. Lỗi hay gặp khi đi thi\n- Chia cho $n$ thay vì $n - 1$ khi tính phương sai MẪU $s^2$ (và dùng nhầm `STDEV.P` thay vì `STDEV.S` trong Excel!).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e) — Section 2.5–2.7 (Measures of Center & Measures of Spread).",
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
      "id": "stat_i04_quiz",
      "moduleId": "stat_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Đại lượng Thống kê Mô tả (6 câu • 12 phút)",
      "summary": "Phòng thi tính giờ luyện tính Mean, Median, $s^2, s, CV$ và Z-score.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "st4_q1",
            "type": "SINGLE_CHOICE",
            "content": "Cho mẫu dữ liệu về thu nhập (triệu đồng): $8, 10, 12, 14, 106$. Giá trị Trung vị (Median) của mẫu là:",
            "options": [
              {
                "id": "a",
                "text": "12 triệu"
              },
              {
                "id": "b",
                "text": "30 triệu"
              },
              {
                "id": "c",
                "text": "14 triệu"
              },
              {
                "id": "d",
                "text": "10 triệu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sắp xếp tăng dần có 5 phần tử, phần tử đứng chính giữa (thứ 3) là 12 triệu (trong khi Mean bị kéo lên tới 30 triệu)."
          },
          {
            "id": "st4_q2",
            "type": "SINGLE_CHOICE",
            "content": "Cổ phiếu A có lợi suất trung bình $10\\%$, độ lệch chuẩn $2\\%$. Cổ phiếu B có lợi suất trung bình $20\\%$, độ lệch chuẩn $3\\%$. Cổ phiếu nào có rủi ro tương đối THẤP hơn (xét theo $CV$)?",
            "options": [
              {
                "id": "a",
                "text": "Cổ phiếu B ($CV_B = 15\\% < CV_A = 20\\%$)"
              },
              {
                "id": "b",
                "text": "Cổ phiếu A ($s_A = 2\\% < s_B = 3\\%$)"
              },
              {
                "id": "c",
                "text": "Hai cổ phiếu có rủi ro tương đối như nhau"
              },
              {
                "id": "d",
                "text": "Không thể so sánh"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$CV_A = 2/10 = 20\\%$, $CV_B = 3/20 = 15\\%$. $CV_B$ nhỏ hơn nên B ổn định hơn trên mỗi đơn vị lợi suất."
          },
          {
            "id": "st4_q3",
            "type": "SINGLE_CHOICE",
            "content": "Cho mẫu số liệu gồm 4 giá trị: $2, 4, 6, 8$ (có $\\bar{x} = 5$). Phương sai MẪU $s^2$ bằng:",
            "options": [
              {
                "id": "a",
                "text": "6,67"
              },
              {
                "id": "b",
                "text": "5,00"
              },
              {
                "id": "c",
                "text": "20,00"
              },
              {
                "id": "d",
                "text": "2,58"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$\\sum(x_i - 5)^2 = 9 + 1 + 1 + 9 = 20 \\Rightarrow s^2 = 20 / (4 - 1) = 6{,}67$."
          },
          {
            "id": "st4_q4",
            "type": "SINGLE_CHOICE",
            "content": "Điểm thi của một lớp có trung bình $7{,}0$ và độ lệch chuẩn $1{,}0$. Một sinh viên đạt $8{,}5$ điểm sẽ có điểm chuẩn hóa $Z$-score bằng:",
            "options": [
              {
                "id": "a",
                "text": "+1,5"
              },
              {
                "id": "b",
                "text": "-1,5"
              },
              {
                "id": "c",
                "text": "+8,5"
              },
              {
                "id": "d",
                "text": "+0,5"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$z = (8{,}5 - 7{,}0) / 1{,}0 = +1{,}5$."
          },
          {
            "id": "st4_q5",
            "type": "SINGLE_CHOICE",
            "content": "Trong Excel, hàm chuẩn để tính Độ lệch chuẩn MẪU ($s$) là:",
            "options": [
              {
                "id": "a",
                "text": "=STDEV.S(...)"
              },
              {
                "id": "b",
                "text": "=STDEV.P(...)"
              },
              {
                "id": "c",
                "text": "=VAR.P(...)"
              },
              {
                "id": "d",
                "text": "=AVERAGE(...)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chữ `.S` (Sample) chia cho $n - 1$ dùng cho mẫu; `.P` (Population) chia cho $N$ dùng cho tổng thể."
          },
          {
            "id": "st4_q6",
            "type": "SINGLE_CHOICE",
            "content": "Theo quy tắc thực nghiệm cho phân phối Chuẩn, có khoảng bao nhiêu phần trăm quan sát nằm trong khoảng $\\bar{x} \\pm 2s$?",
            "options": [
              {
                "id": "a",
                "text": "95%"
              },
              {
                "id": "b",
                "text": "68%"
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
              "a"
            ],
            "explanation": "Quy tắc 68–95–99,7%: trong phạm vi $\\pm 2s$ chứa khoảng $95\\%$ dữ liệu."
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 2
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
      "title": "Bài giảng Chương 5: Ước lượng các Tham số Tổng thể",
      "summary": "Video Crash Course #20 + Ước lượng điểm vs Khoảng tin cậy cho trung bình $\\mu$ (Z và t), tỷ lệ $p$ & tính cỡ mẫu tối thiểu $n$.",
      "contentText": "## 1. Ước lượng Điểm và Ước lượng Khoảng tin cậy (Confidence Interval)\n- **Ước lượng điểm**: Dùng $\\bar{x}$ ước lượng cho $\\mu$, dùng $\\hat{p}$ ước lượng cho $p$.\n- Khoảng tin cậy (CI) với độ tin cậy $(1 - \\alpha)$ (thường là 95% $\\Rightarrow z_{\\alpha/2} = 1{,}96$; 90% $\\Rightarrow 1{,}645$; 99% $\\Rightarrow 2{,}576$):\n$$\\text{Ước lượng điểm} \\pm \\text{Sai số biên } (ME)$$\n\n## 2. Khoảng tin cậy cho Trung bình Tổng thể ($\\mu$)\n- Trường hợp biết $\\sigma$ (hoặc mẫu lớn $n \\ge 30$): $$\\bar{x} \\pm z_{\\alpha/2} \\cdot \\frac{\\sigma}{\\sqrt{n}}$$\n- Trường hợp chưa biết $\\sigma$ và mẫu nhỏ ($n < 30$): Dùng phân phối Student-$t$ với bậc tự do $df = n - 1$:\n$$\\bar{x} \\pm t_{\\alpha/2, n-1} \\cdot \\frac{s}{\\sqrt{n}}$$\n\n## 3. Khoảng tin cậy cho Tỷ lệ Tổng thể ($p$)\n$$\\hat{p} \\pm z_{\\alpha/2} \\cdot \\sqrt{\\frac{\\hat{p}(1 - \\hat{p})}{n}}$$\n\n## 4. Xác định Cỡ mẫu tối thiểu ($n$) để sai số không vượt quá $E$\n- **Cho trung bình**: $n = \\left(\\frac{z_{\\alpha/2} \\cdot \\sigma}{E}\\right)^2$ (luôn làm tròn LÊN số nguyên).\n- Cho tỷ lệ (trường hợp thận trọng nhất $\\hat{p} = 0{,}5$): $n = \\frac{z_{\\alpha/2}^2 \\cdot 0{,}25}{E^2}$.\n\n> [!EXAMPLE] Ví dụ tính toán có lời giải (Worked Example)\n> Khảo sát $n = 100$ đơn hàng TMĐT có giá trị trung bình $\\bar{x} = 450$ nghìn đồng và độ lệch chuẩn mẫu $s = 80$ nghìn đồng. Tìm khoảng tin cậy 95% cho giá trị đơn hàng trung bình $\\mu$.\n> - Vì $n = 100 \\ge 30$, dùng $z_{0{,}025} = 1{,}96$.\n> - **Sai số biên**: $ME = 1{,}96 \\times \\frac{80}{\\sqrt{100}} = 1{,}96 \\times 8 = 15{,}68$ nghìn đồng.\n> - **Khoảng tin cậy 95%**: $450 \\pm 15{,}68 = [434{,}32 ; 465{,}68]$ nghìn đồng.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e) — Chapter 8 (Confidence Intervals).",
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
      "id": "stat_i05_assign",
      "moduleId": "stat_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2 (20% — Tuần 5–9): Ước lượng Khoảng tin cậy & Kiểm định Giả thuyết Kinh doanh",
      "summary": "Nộp link bài giải hoàn chỉnh (Docs/Excel) ước lượng $\\mu, p$ và kiểm định giả thuyết 1 mẫu theo Rubric RUB002.",
      "contentText": "Đề bài (Đóng góp CLO1, CLO3, CLO4, CLO5):\nSử dụng bộ dữ liệu kinh doanh ở Bài tập 1 (hoặc bộ dữ liệu mẫu $n \\ge 30$ về giá trị đơn hàng / mức hài lòng khách hàng):\n1. Tính đầy đủ các đại lượng thống kê mô tả bằng Excel (`AVERAGE`, `MEDIAN`, `STDEV.S`, `CV`).\n2. Xây dựng Khoảng tin cậy 95% cho giá trị trung bình tổng thể $\\mu$ và 1 tỷ lệ tổng thể $p$ (VD: tỷ lệ khách hàng hài lòng $\\ge 4/5$).\n3. Thiết lập và thực hiện 1 bài toán Kiểm định giả thuyết 1 mẫu (nêu rõ $H_0, H_1$, chọn mức ý nghĩa $\\alpha = 5\\%$, tính giá trị kiểm định / p-value và rút ra kết luận quản trị cho doanh nghiệp).\n\n---\n📋 RUBRIC CHẤM ĐIỂM BÀI TẬP (RUB002 — theo Đề cương 075456):\n• Hình thức / trình bày (5% — 0,5đ): Rõ ràng, logic, khoa học.\n• Nội dung (95% — 9,5đ): Đảm bảo đạt 100% theo Barem điểm (đúng phương pháp, tính toán chính xác trên Excel/SPSS, diễn giải ý nghĩa kinh doanh rõ ràng).",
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
      "id": "stat_i05_quiz",
      "moduleId": "stat_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Ước lượng Tham số Tổng thể (6 câu • 12 phút)",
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
                "id": "a",
                "text": "9,8 nghìn đồng"
              },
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
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$ME = 1{,}96 \\times (40 / \\sqrt{64}) = 1{,}96 \\times 5 = 9{,}8$ nghìn đồng."
          },
          {
            "id": "st5_q2",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát $n = 400$ người tiêu dùng thấy 240 người thích bao bì mới ($\\hat{p} = 0{,}6$). Sai số chuẩn $\\sqrt{\\hat{p}(1-\\hat{p})/n}$ bằng:",
            "options": [
              {
                "id": "a",
                "text": "0,0245"
              },
              {
                "id": "b",
                "text": "0,06"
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
            "explanation": "$\\sqrt{(0{,}6 \\times 0{,}4)/400} = \\sqrt{0{,}0006} \\approx 0{,}0245$."
          },
          {
            "id": "st5_q3",
            "type": "SINGLE_CHOICE",
            "content": "Với cùng một tập dữ liệu mẫu, khi giảm độ tin cậy từ 99% xuống 90%, khoảng tin cậy sẽ:",
            "options": [
              {
                "id": "a",
                "text": "Hẹp hơn"
              },
              {
                "id": "b",
                "text": "Rộng hơn"
              },
              {
                "id": "c",
                "text": "Không đổi"
              },
              {
                "id": "d",
                "text": "Dịch chuyển tâm $\\bar{x}$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$z_{\\alpha/2}$ giảm từ $2{,}576$ xuống $1{,}645$ làm sai số biên nhỏ đi → khoảng tin cậy hẹp hơn."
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
            "explanation": "Bậc tự do cho ước lượng 1 mẫu là $df = n - 1 = 16 - 1 = 15$."
          },
          {
            "id": "st5_q5",
            "type": "SINGLE_CHOICE",
            "content": "Muốn sai số biên ước lượng trung bình giảm đi 1/3 lần (giữ nguyên $\\sigma$ và độ tin cậy), cỡ mẫu $n$ cần tăng lên gấp:",
            "options": [
              {
                "id": "a",
                "text": "9 lần"
              },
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
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vì $ME \\propto 1/\\sqrt{n}$, muốn $ME$ giảm 3 lần thì $n$ phải tăng $3^2 = 9$ lần."
          },
          {
            "id": "st5_q6",
            "type": "SINGLE_CHOICE",
            "content": "Muốn ước lượng tỷ lệ khách hàng hài lòng với độ tin cậy 95% ($z = 1{,}96$), sai số biên tối đa $E = 0{,}05$ (chưa có khảo sát thử, dùng $\\hat{p} = 0{,}5$), cỡ mẫu tối thiểu $n$ là:",
            "options": [
              {
                "id": "a",
                "text": "385 người"
              },
              {
                "id": "b",
                "text": "100 người"
              },
              {
                "id": "c",
                "text": "196 người"
              },
              {
                "id": "d",
                "text": "500 người"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$n = (1{,}96^2 \\times 0{,}25) / 0{,}05^2 = 384{,}16 \\to$ làm tròn lên $385$ người."
          }
        ]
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
      "externalUrl": "https://www.youtube.com/watch?v=bf3egy7TQ2Q",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.958Z",
      "updatedAt": "2026-12-24T01:58:52.958Z",
      "id": "stat_i06_art",
      "moduleId": "stat_m06",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 6: Kiểm định Giả thuyết Thống kê",
      "summary": "Video Crash Course #21 + Thiết lập $H_0/H_1$, Sai lầm loại I/II, Quy tắc p-value & Kiểm định 1 mẫu cho $\\mu$ và $p$.",
      "contentText": "## 1. Cấu trúc bài toán Kiểm định Giả thuyết (Hypothesis Testing)\n- Giả thuyết không ($H_0$): Luôn chứa dấu bằng ($=, \\le, \\ge$), thể hiện trạng thái mặc định/hiện hành.\n- Giả thuyết đối ($H_1$ hay $H_a$): Điều nhà nghiên cứu muốn chứng minh ($\\\ne$: kiểm định 2 đuôi; $>$: kiểm định đuôi phải; $<$: kiểm định đuôi trái).\n\n## 2. Sai lầm Loại I ($\\alpha$) và Sai lầm Loại II ($\\beta$)\n- **Sai lầm loại I**: Bác bỏ $H_0$ trong khi thực tế $H_0$ ĐÚNG (xác suất chính là mức ý nghĩa $\\alpha$, thường chọn $5\\%$ hay $1\\%$).\n- **Sai lầm loại II**: Không bác bỏ $H_0$ trong khi thực tế $H_0$ SAI (xác suất là $\\beta$; lực kiểm định $= 1 - \\beta$).\n\n## 3. Quy trình 5 bước Kiểm định 1 mẫu cho Trung bình $\\mu$ và Tỷ lệ $p$\n- **Bước 1**: Đặt $H_0$ và $H_1$; chọn mức ý nghĩa $\\alpha$.\n- **Bước 2**: Tính giá trị thống kê kiểm định:\n  – Cho trung bình $\\mu$: $$Z = \\frac{\\bar{x} - \\mu_0}{\\sigma / \\sqrt{n}} \\quad \\text{hoặc} \\quad t = \\frac{\\bar{x} - \\mu_0}{s / \\sqrt{n}}$$\n  – Cho tỷ lệ $p$: $$Z = \\frac{\\hat{p} - p_0}{\\sqrt{p_0(1 - p_0)/n}}$$\n- **Bước 3**: So sánh với giá trị tới hạn HOẶC dùng **Quy tắc p-value**:\n  – Nếu $\\text{p-value} \\le \\alpha \\implies$ **BÁC BỎ $H_0$** (có đủ bằng chứng thống kê ủng hộ $H_1$).\n  – Nếu $\\text{p-value} > \\alpha \\implies$ **CHƯA ĐỦ CƠ SỞ BÁC BỎ $H_0$**.\n\n> [!EXAMPLE] Ví dụ Kiểm định có lời giải (Worked Example)\n> Một hãng giao hàng cam kết thời gian giao trung bình $\\mu_0 = 30$ phút. Kiểm tra mẫu $n = 36$ đơn thấy $\\bar{x} = 32$ phút, $s = 6$ phút. Với mức ý nghĩa $\\alpha = 5\\%$, có bằng chứng cho thấy thời gian giao thực tế lâu hơn 30 phút không?\n> - Đặt $H_0: \\mu \\le 30$; $H_1: \\mu > 30$ (kiểm định 1 đuôi phải, $z_{0{,}05} = 1{,}645$).\n> - Tính $Z = \\frac{32 - 30}{6 / \\sqrt{36}} = \\frac{2}{1} = +2{,}0$.\n> - **Kết luận**: Vì $Z = 2{,}0 > 1{,}645$ (tương ứng $\\text{p-value} = 0{,}0228 < 0{,}05$) → **Bác bỏ $H_0$**. Có đủ bằng chứng thống kê khẳng định thời gian giao thực tế lâu hơn cam kết 30 phút!\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e) — Chapter 9 (Hypothesis Testing with One Sample).",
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
      "id": "stat_i06_final",
      "moduleId": "stat_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (12 câu bao phủ 6 Chương • 20 phút • 60%)",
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
                "id": "a",
                "text": "Định danh (Nominal)"
              },
              {
                "id": "b",
                "text": "Thứ bậc (Ordinal)"
              },
              {
                "id": "c",
                "text": "Khoảng (Interval)"
              },
              {
                "id": "d",
                "text": "Tỷ lệ (Ratio)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chỉ phân loại theo tên gọi không có thứ tự hơn kém → thang đo Định danh."
          },
          {
            "id": "stf_2",
            "type": "SINGLE_CHOICE",
            "content": "[C2] Một chuỗi siêu thị có 50 chi nhánh toàn quốc; nhóm nghiên cứu chọn ngẫu nhiên 5 chi nhánh rồi phỏng vấn TOÀN BỘ nhân viên tại 5 chi nhánh đó. Đây là chọn mẫu:",
            "options": [
              {
                "id": "a",
                "text": "Chọn mẫu theo cụm (Cluster sampling)"
              },
              {
                "id": "b",
                "text": "Chọn mẫu phân tầng (Stratified sampling)"
              },
              {
                "id": "c",
                "text": "Chọn mẫu hệ thống"
              },
              {
                "id": "d",
                "text": "Chọn mẫu thuận tiện"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mỗi chi nhánh là 1 cụm; chọn ngẫu nhiên một vài cụm rồi điều tra toàn bộ bên trong là Cluster sampling."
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
            "explanation": "$k \\approx 1 + 3{,}322 \\times 1{,}806 = 7$ tổ."
          },
          {
            "id": "stf_4",
            "type": "SINGLE_CHOICE",
            "content": "[C4] Khi tập dữ liệu có phân phối lệch phải mạnh (nhiều giá trị cực lớn ở đuôi phải), mối quan hệ giữa Mean và Median thường là:",
            "options": [
              {
                "id": "a",
                "text": "$\\text{Mean} > \\text{Median}$"
              },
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
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Các giá trị cực lớn ở bên phải kéo trung bình cộng (Mean) lên cao hơn Trung vị (Median)."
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
            "explanation": "$CV = (10 / 50) \\times 100\\% = 20\\%$."
          },
          {
            "id": "stf_6",
            "type": "SINGLE_CHOICE",
            "content": "[C5] Khoảng tin cậy 95% cho chi tiêu trung bình tháng của khách hàng là $[3{,}2 ; 3{,}8]$ triệu đồng. Giá trị ước lượng điểm $\\bar{x}$ và sai số biên $ME$ lần lượt là:",
            "options": [
              {
                "id": "a",
                "text": "$\\bar{x} = 3{,}5$ triệu và $ME = 0{,}3$ triệu"
              },
              {
                "id": "b",
                "text": "$\\bar{x} = 3{,}5$ triệu và $ME = 0{,}6$ triệu"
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
            "explanation": "$\\bar{x} = (3{,}2 + 3{,}8)/2 = 3{,}5$; $ME = (3{,}8 - 3{,}2)/2 = 0{,}3$."
          },
          {
            "id": "stf_7",
            "type": "SINGLE_CHOICE",
            "content": "[C5] Để ước lượng trung bình tổng thể từ mẫu $n = 25$ (chưa biết $\\sigma$, tổng thể phân phối chuẩn), ta sử dụng phân phối nào?",
            "options": [
              {
                "id": "a",
                "text": "Phân phối Student-$t$ với $df = 24$"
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
                "id": "d",
                "text": "Phân phối nhị thức"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mẫu nhỏ chưa biết $\\sigma$ phải dùng phân phối $t$ với bậc tự do $df = n - 1 = 24$."
          },
          {
            "id": "stf_8",
            "type": "SINGLE_CHOICE",
            "content": "[C6] Trong kiểm định giả thuyết, nếu tính được $\\text{p-value} = 0{,}018$ và mức ý nghĩa $\\alpha = 0{,}05$, kết luận đúng là:",
            "options": [
              {
                "id": "a",
                "text": "Bác bỏ $H_0$ ở mức ý nghĩa 5%"
              },
              {
                "id": "b",
                "text": "Chưa đủ cơ sở bác bỏ $H_0$"
              },
              {
                "id": "c",
                "text": "Chứng minh được $H_0$ hoàn toàn đúng"
              },
              {
                "id": "d",
                "text": "Phải tăng $\\alpha$ lên 10%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vì $\\text{p-value} = 0{,}018 \\le \\alpha = 0{,}05$ nên ta bác bỏ $H_0$."
          },
          {
            "id": "stf_9",
            "type": "SINGLE_CHOICE",
            "content": "[C6] Nếu thực tế thuốc mới KHÔNG có tác dụng ($H_0$ đúng) nhưng nhóm nghiên cứu lại kết luận bác bỏ $H_0$ (cho rằng thuốc có tác dụng), họ đã mắc:",
            "options": [
              {
                "id": "a",
                "text": "Sai lầm loại I ($\\alpha$)"
              },
              {
                "id": "b",
                "text": "Sai lầm loại II ($\\beta$)"
              },
              {
                "id": "c",
                "text": "Sai số làm tròn"
              },
              {
                "id": "d",
                "text": "Không mắc sai lầm nào"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bác bỏ $H_0$ khi $H_0$ thực sự đúng là Sai lầm loại I."
          },
          {
            "id": "stf_10",
            "type": "SINGLE_CHOICE",
            "content": "[C6] Muốn kiểm định xem trọng lượng trung bình gói cà phê có KHÁC 500g hay không, cặp giả thuyết đúng là:",
            "options": [
              {
                "id": "a",
                "text": "$H_0: \\mu = 500$ và $H_1: \\mu \\ne 500$ (kiểm định 2 đuôi)"
              },
              {
                "id": "b",
                "text": "$H_0: \\mu \\ne 500$ và $H_1: \\mu = 500$"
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
            "explanation": "Giả thuyết luôn đặt cho tham số tổng thể $\\mu$, dấu \"=\" ở $H_0$ và từ khóa \"khác\" ứng với kiểm định 2 đuôi ($\\ne$)."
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
            "explanation": "$Z = (104 - 100) / (14 / \\sqrt{49}) = 4 / 2 = +2{,}0$."
          },
          {
            "id": "stf_12",
            "type": "SINGLE_CHOICE",
            "content": "[C6] Trong kiểm định tỷ lệ 1 mẫu, doanh nghiệp cho rằng tỷ lệ sản phẩm lỗi là $p_0 = 0{,}05$. Khảo sát $n = 400$ sản phẩm thấy 28 sản phẩm lỗi ($\\hat{p} = 0{,}07$). Mức ý nghĩa $\\alpha = 5\\%$ (2 đuôi, $z_{\\alpha/2} = 1{,}96$), giá trị $Z$ xấp xỉ:",
            "options": [
              {
                "id": "a",
                "text": "+1,84 (Chưa đủ cơ sở bác bỏ $H_0$)"
              },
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
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$Z = (0{,}07 - 0{,}05) / \\sqrt{(0{,}05 \\times 0{,}95)/400} = 0{,}02 / 0{,}0109 \\approx +1{,}84 < 1{,}96$."
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 2
    }
  ],
  "announcements": [
    {
      "id": "pub_ann_stat_1",
      "classId": "pub_stat_075456",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Thống kê Kinh doanh (075456) — Chuẩn Deep OER v2.0",
      "content": "Khóa học được biên soạn chuẩn VNEconomics LMS v2.0 (2 Tín chỉ • 6 Chương • Đề cương 075456), tích hợp 6 video YouTube Crash Course Statistics, ví dụ tính toán & hàm Excel/SPSS, giáo trình Mở OpenStax Business Statistics 2e & OpenIntro, 36 Flashcards, 6 phòng thi Quiz tính giờ và 2 Bài tập Rubric RUB002.\n• Điều kiện cấp Chứng nhận hoàn thành (PDF + QR): Hoàn thành tối thiểu 80% hoạt động và đạt điểm tổng kết ≥ 4.0/10.",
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

    try {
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
                'UPDATE lms_classes SET title = ?, description = ?, semester = ?, syllabus_json = ?, updated_at = ? WHERE id = ?'
            )->execute([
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
    } catch (Throwable) {
        // Non-fatal: do not block API requests if seed encounters a lock
    }
}
