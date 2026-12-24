<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & Deep OER v2.0 Upgrader for the Open Free Course:
 * "Kinh tế Vĩ mô (000841)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/macroEconomicsLmsSeed.ts (8 modules, 26 published items).
 */

function ensureMacroEconomicsFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'pub_macro_000841';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            $v2Chk = $pdo->prepare('SELECT external_url FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['pub_i06_art']);
            $curUrl = (string) ($v2Chk->fetchColumn() ?: '');
            if ($curUrl === 'https://www.youtube.com/watch?v=oLhohwfwf_U') {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'MACRO_SEED_JSON'
{
  "lmsClass": {
    "id": "pub_macro_000841",
    "ownerId": "MASTER_ADMIN",
    "courseId": "000841",
    "title": "Kinh tế Vĩ mô (000841) — Khóa học Mở Miễn phí",
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.0 (Đề cương 000841 • 3 Tín chỉ • 7 Chương). Tích hợp bài giảng chi tiết & ví dụ tính toán có lời giải KaTeX, 7 video YouTube học thuật (MRU & Crash Course), giáo trình mở OpenStax / CORE Econ / MIT OCW, 42 Flashcards, 7 bài Quiz phòng thi tính giờ và 2 Bài tập Rubric 6 tiêu chí.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "MACRO1",
    "coverTheme": "ocean-indigo",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "officeHours": "45 giờ lý thuyết + 105 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "contactEmail": "info.vneconomics@gmail.com",
      "learningOutcomes": [
        "CLO1 (K1): Hiểu biết về các khái niệm kinh tế vĩ mô, cách tính sản lượng quốc gia, xác định sản lượng cân bằng, chính sách tài khóa – ngoại thương, tiền tệ ngân hàng, mô hình IS-LM, lạm phát và thất nghiệp.",
        "CLO2 (K2): Phân tích được đặc điểm vĩ mô trong nền kinh tế số.",
        "CLO3 (K3): Nhận định được mục tiêu, tầm quan trọng của chính sách tài khóa và tiền tệ, các vấn đề về chu kỳ kinh doanh nhằm sử dụng hiệu quả nguồn lực của doanh nghiệp.",
        "CLO4 (S1): Trình bày được bản chất của hiện tượng kinh tế, tính quy luật và xu hướng vận động của các hiện tượng kinh tế thị trường.",
        "CLO5 (A1): Tuân thủ pháp luật, khách quan và sự thật, trách nhiệm xã hội và đạo đức nghề nghiệp."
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
          "topic": "Chương 1: Khung phân tích Kinh tế Vĩ mô",
          "activity": "Video + Bài giảng sâu + 6 Flashcards + Quiz C1 (6 câu)"
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Đo lường Sản lượng Quốc gia",
          "activity": "Video MRU + Ví dụ GDP/GNP + 6 Flashcards + Quiz C2 (6 câu)"
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Tổng chi tiêu và Mô hình Số nhân",
          "activity": "Video + Số nhân Keynes + 6 Flashcards + Quiz C3 + Bài tập 1 (20%)"
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Thị trường Tiền tệ và Chính sách Tiền tệ",
          "activity": "Video + NHTW & IS-LM + 6 Flashcards + Quiz C4 (6 câu)"
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Thị trường Ngoại hối & Cán cân Thanh toán",
          "activity": "Video + Tỷ giá & BOP + 6 Flashcards + Quiz C5 (6 câu)"
        },
        {
          "week": "Tuần 6 (35g)",
          "topic": "Chương 6: Tổng cung, Tổng cầu và Cân bằng Vĩ mô",
          "activity": "Video MRU + AS-AD + 6 Flashcards + Bài tập Giữa kỳ (20%) + Quiz C6"
        },
        {
          "week": "Tuần 7 (40g)",
          "topic": "Chương 7: Thất nghiệp và Lạm phát",
          "activity": "Video + Phillips & Fisher + 6 Flashcards + Đề Cuối kỳ (12 câu • 60%)"
        }
      ],
      "capstoneScenario": {
        "title": "Hồ sơ theo dõi 1 nền kinh tế thực tế: Việt Nam 2024–2026",
        "description": "Xuyên suốt 7 chương, bạn đóng vai chuyên viên phân tích vĩ mô theo dõi sát số liệu GDP, lạm phát, lãi suất, tỷ giá và việc làm của Việt Nam trong kỷ nguyên kinh tế số.",
        "deliverables": [
          "Báo cáo phân rã GDP & Số nhân tài khóa (C2–C3)",
          "Phân tích cú sốc AS–AD & Phối hợp chính sách (C4–C6)",
          "Đề tổng hợp Cuối kỳ 12 câu bao phủ 7 chương (≥ 60%)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Tổng cục Thống kê (GSO)",
          "url": "https://www.gso.gov.vn/",
          "category": "Số liệu VN"
        },
        {
          "name": "Ngân hàng Nhà nước (SBV)",
          "url": "https://www.sbv.gov.vn/",
          "category": "Tiền tệ"
        },
        {
          "name": "World Bank Open Data",
          "url": "https://data.worldbank.org/country/vietnam",
          "category": "Quốc tế"
        },
        {
          "name": "IMF DataMapper",
          "url": "https://www.imf.org/external/datamapper/",
          "category": "Quốc tế"
        },
        {
          "name": "FRED Economic Data",
          "url": "https://fred.stlouisfed.org/",
          "category": "Biểu đồ"
        },
        {
          "name": "OpenStax Macroeconomics 3e",
          "url": "https://openstax.org/books/principles-macroeconomics-3e/pages/1-introduction",
          "category": "Giáo trình OER"
        },
        {
          "name": "CORE Econ 2.0 (Macro)",
          "url": "https://books.core-econ.org/the-economy/macroeconomics/",
          "category": "Giáo trình OER"
        },
        {
          "name": "MIT OCW 14.02",
          "url": "https://ocw.mit.edu/courses/14-02-principles-of-macroeconomics-spring-2023/",
          "category": "Bài giảng MIT"
        }
      ]
    },
    "createdAt": "2026-12-24T01:58:52.950Z",
    "updatedAt": "2026-12-24T01:58:52.950Z"
  },
  "modules": [
    {
      "id": "pub_m00",
      "classId": "pub_macro_000841",
      "title": "Tổng quan & Định hướng học tập (000841)",
      "description": "Lộ trình 7 tuần (150 giờ), giáo trình Mở OpenStax / CORE Econ / MIT OCW, kho số liệu Việt Nam và quy chế điểm 20–20–60.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z"
    },
    {
      "id": "pub_m01",
      "classId": "pub_macro_000841",
      "title": "Chương 1: Khung phân tích Kinh tế Vĩ mô",
      "description": "Tuần 1 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO5",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z"
    },
    {
      "id": "pub_m02",
      "classId": "pub_macro_000841",
      "title": "Chương 2: Đo lường Sản lượng Quốc gia",
      "description": "Tuần 2 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO2, CLO4",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z"
    },
    {
      "id": "pub_m03",
      "classId": "pub_macro_000841",
      "title": "Chương 3: Tổng chi tiêu và Mô hình Số nhân",
      "description": "Tuần 3 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO2, CLO4",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z"
    },
    {
      "id": "pub_m04",
      "classId": "pub_macro_000841",
      "title": "Chương 4: Thị trường Tiền tệ và Chính sách Tiền tệ",
      "description": "Tuần 4 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO5",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z"
    },
    {
      "id": "pub_m05",
      "classId": "pub_macro_000841",
      "title": "Chương 5: Thị trường Ngoại hối và Cán cân Thanh toán",
      "description": "Tuần 5 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO5",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z"
    },
    {
      "id": "pub_m06",
      "classId": "pub_macro_000841",
      "title": "Chương 6: Tổng cung, Tổng cầu và Cân bằng Vĩ mô",
      "description": "Tuần 6 • 35 giờ (10g lý thuyết, 25g tự học) • CLO1, CLO5",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z"
    },
    {
      "id": "pub_m07",
      "classId": "pub_macro_000841",
      "title": "Chương 7: Thất nghiệp và Lạm phát",
      "description": "Tuần 7 • 40 giờ (10g lý thuyết, 30g tự học) • CLO1, CLO2, CLO3, CLO5",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z"
    }
  ],
  "items": [
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i00_guide",
      "moduleId": "pub_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn lộ trình học 7 tuần & Quy chế đánh giá 20–20–60",
      "summary": "Phương pháp tự học 150 giờ theo chuẩn OER quốc tế (Video + Bài giảng KaTeX + Flashcards + Phòng thi tính giờ).",
      "contentText": "## 1. Cấu trúc học phần Kinh tế Vĩ mô (Mã HP: 000841 — 3 Tín chỉ)\n- 7 Chương xuyên suốt từ đo lường GDP, mô hình số nhân Keynes, thị trường tiền tệ – ngoại hối, mô hình tổng cung – tổng cầu ($AS - AD$) đến lạm phát & thất nghiệp.\n- Toàn bộ nội dung được biên soạn chuẩn VNEconomics LMS v2.0, đối chiếu trực tiếp với các giáo trình Mở uy tín nhất thế giới: OpenStax Principles of Macroeconomics 3e (Rice University, CC-BY 4.0), CORE Econ 2.0 và MIT OpenCourseWare 14.02.\n\n## 2. Vòng lặp tự học 4 bước ở mỗi chương\n- **Bước 1**: Xem Video bài giảng học thuật nhúng sẵn đầu mỗi chương (bật phụ đề Việt/Anh nếu cần) và đọc kỹ Bài giảng + Ví dụ tính toán có lời giải.\n- **Bước 2**: Lật trọn bộ 6 Flashcards mỗi chương để ghi nhớ chủ động công thức & bẫy trắc nghiệm.\n- **Bước 3**: Vào Phòng thi tính giờ làm Quiz cuối chương (chấm ngay, câu sai tự lưu vào Sổ câu sai để ôn lại).\n- **Bước 4**: Nộp 2 Bài tập vận dụng gắn với Dự án theo dõi kinh tế Việt Nam 2024–2026 theo bảng Rubric 6 tiêu chí.\n\n## 3. Trọng số điểm & Điều kiện Chứng nhận\n- **Quá trình (*Hoàn thành học liệu*)**: 20% | Bài tập vận dụng: 20% | Quiz & Ôn thi cuối kỳ: 60%.\n- Đạt ≥ 80% tiến độ và điểm tổng kết ≥ 4.0/10 để mở khóa Chứng nhận hoàn thành (PDF + QR xác thực).",
      "config": {},
      "estimatedMinutes": 6,
      "sortOrder": 0
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.gso.gov.vn/",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i00_portals",
      "moduleId": "pub_m00",
      "itemType": "DOCUMENT",
      "title": "Cổng số liệu Kinh tế Vĩ mô Việt Nam chính thức (Tổng cục Thống kê — GSO)",
      "summary": "Tra cứu số liệu GDP, CPI, lạm phát, xuất nhập khẩu và thất nghiệp thực tế để làm Bài tập 1 & Giữa kỳ.",
      "contentText": "Sử dụng cổng số liệu chính thức của Tổng cục Thống kê Việt Nam (GSO) cùng các cổng SBV, World Bank, IMF, FRED ở phần Tổng quan để trích dẫn số liệu thực tế cho Dự án theo dõi nền kinh tế Việt Nam 2024–2026.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 1
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://openstax.org/books/principles-macroeconomics-3e/pages/1-introduction",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i00_openstax",
      "moduleId": "pub_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình Mở Quốc tế: OpenStax Principles of Macroeconomics 3e (CC-BY 4.0)",
      "summary": "Giáo trình đại học miễn phí hợp pháp của Đại học Rice (Hoa Kỳ), đọc trực tuyến hoặc tải PDF cho từng chương.",
      "contentText": "[OpenStax Principles of Macroeconomics 3e](https://openstax.org/details/books/principles-macroeconomics-3e) (giấy phép mở CC-BY 4.0) cung cấp nền tảng lý thuyết, đồ thị và bài tập chuẩn quốc tế tương ứng trực tiếp với cả 7 chương của học phần 000841:\n- **Chương 1 & 6**: Khung phân tích & GDP\n- **Chương 8 & 9**: Thất nghiệp & Lạm phát\n- **Chương 11–12 & Phụ lục B**: Mô hình AS–AD & Số nhân chi tiêu\n- **Chương 14–16**: Tiền tệ, Ngân hàng Trung ương & Tỷ giá hối đoái.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=d8uTB5XorBw",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i01_art",
      "moduleId": "pub_m01",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 1: Khung phân tích Kinh tế Vĩ mô",
      "summary": "Video Crash Course #5 + Lý thuyết Vi mô/Vĩ mô, Thực chứng/Chuẩn tắc, Chu kỳ kinh doanh & Ví dụ phân tích.",
      "contentText": "1. Vấn đề cơ bản của Kinh tế học & Sự khan hiếm:\nMọi nền kinh tế đều phải giải quyết 3 câu hỏi cơ bản (Sản xuất cái gì? Sản xuất như thế nào? Sản xuất cho ai?) trong điều kiện nguồn lực hữu hạn còn nhu cầu con người là vô hạn.\n\n2. Phân biệt Kinh tế học Vi mô và Kinh tế học Vĩ mô:\n• Kinh tế Vi mô (Microeconomics): Nghiên cứu hành vi tối ưu hóa của từng chủ thể riêng lẻ (hộ gia đình, doanh nghiệp, từng thị trường cụ thể như giá cà phê, tiền lương ngành IT).\n• Kinh tế Vĩ mô (Macroeconomics): Nghiên cứu nền kinh tế như một tổng thể thông qua các biến số tổng hợp: tổng sản lượng ($GDP$), tốc độ tăng trưởng ($g$), lạm phát ($\\pi$), tỷ lệ thất nghiệp ($u$), lãi suất ($r$) và tỷ giá hối đoái ($e$).\n\n3. Bốn mục tiêu & Hệ thống công cụ điều tiết Vĩ mô:\n• 4 mục tiêu trọng tâm: (1) Sản lượng cao & tăng trưởng bền vững; (2) Việc làm đầy đủ (thất nghiệp ở mức tự nhiên); (3) Ổn định mức giá chung; (4) Cán cân thanh toán và tỷ giá ổn định.\n• 4 nhóm công cụ: Chính sách Tài khóa ($G, T$ — do Chính phủ & Quốc hội điều hành), Chính sách Tiền tệ ($M_s, i$ — do Ngân hàng Trung ương điều hành), Chính sách Ngoại thương (thuế quan, tỷ giá) và Chính sách Thu nhập.\n\n4. Kinh tế học Thực chứng vs. Chuẩn tắc & Ví dụ có lời giải:\n• Thực chứng (Positive): Mô tả khách quan 'là gì', có thể kiểm chứng đúng/sai bằng số liệu.\n• Chuẩn tắc (Normative): Đưa ra khuyến nghị giá trị 'nên là gì'.\n▶ Ví dụ mẫu: Xét 2 nhận định:\n  (A) 'Khi Ngân hàng Nhà nước hạ lãi suất điều hành 0,5%, tăng trưởng tín dụng có xu hướng tăng.' → THỰC CHỨNG (kiểm chứng được bằng chuỗi số liệu).\n  (B) 'Chính phủ nên ưu tiên giảm thuế VAT xuống 8% để hỗ trợ doanh nghiệp thương mại điện tử.' → CHUẨN TẮC (chứa quan điểm 'nên').\n\n5. Chu kỳ kinh doanh (Business Cycle) & Kinh tế số Việt Nam:\n• Gồm 4 pha tuần hoàn: Mở rộng (Expansion) → Đỉnh (Peak) → Suy thoái (Recession) → Đáy (Trough).\n• Trong nền kinh tế số Việt Nam, các cú sốc nhu cầu toàn cầu tác động rất nhanh đến xuất khẩu điện tử, logistics và tiêu dùng trực tuyến, đòi hỏi doanh nghiệp theo dõi sát chỉ báo vĩ mô để điều chỉnh tồn kho & vốn vay.\n\n6. Lỗi hay gặp khi đi thi:\n• Nhầm lẫn giữa cơ quan thực thi: Chính sách Tài khóa thuộc CHÍNH PHỦ ($G, T$), không phải Ngân hàng Trung ương; Chính sách Tiền tệ thuộc NGÂN HÀNG TRUNG ƯƠNG ($M_s, i$).\n\n7. Nguồn học liệu mở đọc thêm (OER):\n• OpenStax Principles of Macroeconomics 3e — Chapter 1 (Welcome to Economics!) & Chapter 6 (The Macroeconomic Perspective).\n• CORE Econ 2.0 (Macroeconomics) — Unit 1: Prosperity, inequality, and planetary limits.",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i01_fc",
      "moduleId": "pub_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Khái niệm nền tảng Vĩ mô (6 thẻ)",
      "summary": "6 thẻ active recall phân biệt Vi mô/Vĩ mô, Thực chứng/Chuẩn tắc, công cụ chính sách và chu kỳ kinh doanh.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "m1_fc1",
            "front": "Kinh tế học Vĩ mô (Macroeconomics) nghiên cứu gì?",
            "back": "Nghiên cứu nền kinh tế trên bình diện tổng thể: tổng sản lượng (GDP), tăng trưởng, lạm phát, thất nghiệp, chu kỳ kinh doanh và chính sách điều tiết của Nhà nước."
          },
          {
            "id": "m1_fc2",
            "front": "Phân biệt Kinh tế học Thực chứng và Chuẩn tắc?",
            "back": "Thực chứng (Positive): mô tả khách quan \"là gì\", kiểm chứng được bằng số liệu. Chuẩn tắc (Normative): mang tính đánh giá chủ quan \"nên là gì\"."
          },
          {
            "id": "m1_fc3",
            "front": "Ai điều hành Chính sách Tài khóa và bằng công cụ nào?",
            "back": "Chính phủ (và Quốc hội phê duyệt ngân sách), sử dụng 2 công cụ trụ cột là Chi tiêu chính phủ ($G$) và Thuế ($T$)."
          },
          {
            "id": "m1_fc4",
            "front": "Ai điều hành Chính sách Tiền tệ và bằng công cụ nào?",
            "back": "Ngân hàng Trung ương (ở Việt Nam là NHNN — SBV), thông qua cung tiền ($M_s$), lãi suất điều hành, OMO và tỷ lệ dự trữ bắt buộc."
          },
          {
            "id": "m1_fc5",
            "front": "Chu kỳ kinh doanh (Business Cycle) gồm 4 pha nào?",
            "back": "Mở rộng / Hưng thịnh (Expansion) → Đỉnh (Peak) → Suy thoái (Recession) → Đáy (Trough)."
          },
          {
            "id": "m1_fc6",
            "front": "Sản lượng tiềm năng ($Y_p$) là gì?",
            "back": "Mức sản lượng tối đa bền vững mà nền kinh tế tạo ra khi sử dụng toàn dụng nguồn lực ở mức tỷ lệ thất nghiệp tự nhiên, không gây áp lực lạm phát tăng tốc."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i01_quiz",
      "moduleId": "pub_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Khung phân tích Vĩ mô (6 câu • 10 phút)",
      "summary": "Phòng thi tính giờ kiểm tra CLO1 & CLO5 (Nhận biết, Thông hiểu, Vận dụng).",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "m1_q1",
            "type": "SINGLE_CHOICE",
            "content": "Nội dung nào sau đây thuộc đối tượng nghiên cứu của Kinh tế học Vĩ mô?",
            "options": [
              {
                "id": "a",
                "text": "Quyết định định giá sản phẩm của một công ty sữa"
              },
              {
                "id": "b",
                "text": "Tỷ lệ lạm phát và tốc độ tăng trưởng GDP của Việt Nam năm 2026"
              },
              {
                "id": "c",
                "text": "Hành vi tối đa hóa lợi ích của hộ gia đình khi mua thực phẩm"
              },
              {
                "id": "d",
                "text": "Chi phí biên của một xưởng sản xuất giày"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Lạm phát và tăng trưởng GDP là các biến số tổng hợp của toàn bộ nền kinh tế (Kinh tế học Vĩ mô)."
          },
          {
            "id": "m1_q2",
            "type": "SINGLE_CHOICE",
            "content": "Phát biểu: \"Chính phủ nên giảm thuế thu nhập doanh nghiệp để hỗ trợ các công ty khởi nghiệp kinh tế số\" thuộc loại nào?",
            "options": [
              {
                "id": "a",
                "text": "Kinh tế học thực chứng"
              },
              {
                "id": "b",
                "text": "Kinh tế học chuẩn tắc"
              },
              {
                "id": "c",
                "text": "Đồng nhất thức kế toán"
              },
              {
                "id": "d",
                "text": "Quy luật cung cầu vi mô"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phát biểu chứa khuyến nghị giá trị (\"nên...\") thuộc Kinh tế học chuẩn tắc."
          },
          {
            "id": "m1_q3",
            "type": "SINGLE_CHOICE",
            "content": "Hai công cụ chủ yếu của Chính sách Tài khóa là:",
            "options": [
              {
                "id": "a",
                "text": "Tỷ lệ dự trữ bắt buộc và lãi suất chiết khấu"
              },
              {
                "id": "b",
                "text": "Chi tiêu chính phủ ($G$) và Thuế ($T$)"
              },
              {
                "id": "c",
                "text": "Tỷ giá hối đoái và hạn ngạch nhập khẩu"
              },
              {
                "id": "d",
                "text": "Nghiệp vụ thị trường mở và cung tiền"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chính sách tài khóa do Chính phủ thực hiện thông qua ngân sách: chi tiêu công ($G$) và thuế ($T$)."
          },
          {
            "id": "m1_q4",
            "type": "SINGLE_CHOICE",
            "content": "Trong chu kỳ kinh doanh, giai đoạn sản lượng thực tế sụt giảm kéo dài đi kèm thất nghiệp gia tăng được gọi là:",
            "options": [
              {
                "id": "a",
                "text": "Pha mở rộng (Expansion)"
              },
              {
                "id": "b",
                "text": "Pha đỉnh (Peak)"
              },
              {
                "id": "c",
                "text": "Pha suy thoái (Recession)"
              },
              {
                "id": "d",
                "text": "Tăng trưởng dài hạn"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Suy thoái (Recession) là pha thu hẹp hoạt động kinh tế, sản lượng giảm và thất nghiệp tăng."
          },
          {
            "id": "m1_q5",
            "type": "SINGLE_CHOICE",
            "content": "Nhận định nào sau đây là phát biểu Kinh tế học Thực chứng?",
            "options": [
              {
                "id": "a",
                "text": "Nhà nước phải kiểm soát chặt giá xăng dầu để bảo vệ người thu nhập thấp"
              },
              {
                "id": "b",
                "text": "Tỷ lệ lạm phát bình quân của Việt Nam năm 2024 nằm dưới mục tiêu 4,5%"
              },
              {
                "id": "c",
                "text": "Ngân hàng Trung ương nên giữ lãi suất thấp hơn nữa trong năm tới"
              },
              {
                "id": "d",
                "text": "Thuế thu nhập cá nhân hiện nay là quá bất công"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phương án B nêu một sự kiện định lượng có thể kiểm chứng đúng/sai bằng số liệu thống kê (Thực chứng)."
          },
          {
            "id": "m1_q6",
            "type": "FILL_IN_BLANK",
            "content": "Tác giả của giáo trình Kinh tế học Vĩ mô bắt buộc trong Đề cương 000841 là N. Gregory ___.",
            "sampleAnswer": "Mankiw",
            "explanation": "Giáo trình chính là N. Gregory Mankiw (2022), Kinh tế học Vĩ mô, NXB Hồng Đức."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=mjJmo5mN5yA",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i02_art",
      "moduleId": "pub_m02",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 2: Đo lường Sản lượng Quốc gia (GDP & GNP)",
      "summary": "Video MRU về GDP + 3 phương pháp tính GDP, GDP/GNP, ví dụ tính GDP thực/danh nghĩa có lời giải & góc nhìn Kinh tế số.",
      "contentText": "## 1. Tổng sản phẩm quốc nội (GDP)\nLà giá trị thị trường của toàn bộ hàng hóa và dịch vụ CUỐI CÙNG được sản xuất ra TRONG PHẠM VI LÃNH THỔ một quốc gia trong một thời kỳ nhất định (thường là 1 năm).\n- **Không tính vào GDP**: Hàng hóa trung gian (tránh tính trùng), hàng hóa đã qua sử dụng bán lại, giao dịch tài chính thuần túy (mua cổ phiếu/trái phiếu), chi chuyển nhượng (trợ cấp thất nghiệp, lương hưu) và công việc nội trợ tự phục vụ.\n\n## 2. Ba phương pháp tính GDP\n- **Phương pháp chi tiêu**: $$GDP = C + I + G + NX = C + I + G + (X - M)$$\n- **Phương pháp thu nhập**: $GDP = W + R + i + \\Pi + T_i + De$ (tiền lương, tiền thuê, tiền lãi, lợi nhuận, thuế gián thu ròng và khấu hao).\n- **Phương pháp giá trị gia tăng**: $GDP = \\sum VA_i$ (tổng giá trị tăng thêm ở mọi khâu sản xuất).\n\n## 3. Phân biệt GDP và GNP (GNI)\n$$GNP = GDP + NIA$$\nVới $NIA$ là Thu nhập yếu tố ròng từ nước ngoài. GDP đo theo PHẠM VI LÃNH THỔ, còn GNP đo theo QUỐC TỊCH.\n\n## 4. GDP danh nghĩa, GDP thực và Chỉ số giảm phát GDP\n- $GDP_n = \\sum P_t Q_t$ (giá hiện hành năm $t$) | $GDP_r = \\sum P_0 Q_t$ (giá cố định năm gốc $0$).\n- **Chỉ số giảm phát GDP**: $$D_{GDP} = \\frac{GDP_n}{GDP_r} \\times 100$$\n- **Tốc độ tăng trưởng kinh tế thực**: $$g = \\frac{GDP_{r,t} - GDP_{r,t-1}}{GDP_{r,t-1}} \\times 100\\%$$\n\n> [!EXAMPLE] Ví dụ tính toán có lời giải (Worked Example)\n> Giả sử nền kinh tế chỉ sản xuất 1 mặt hàng là gạo. Năm gốc 2024: $P_{2024} = 20$, $Q_{2024} = 100$. Năm 2025: $P_{2025} = 25$, $Q_{2025} = 110$.\n> - $GDP_{n,2024} = GDP_{r,2024} = 20 \\times 100 = 2.000$.\n> - $GDP_{n,2025} = 25 \\times 110 = 2.750$.\n> - $GDP_{r,2025} = P_{2024} \\times Q_{2025} = 20 \\times 110 = 2.200$.\n> - **Tốc độ tăng trưởng thực năm 2025**: $g = \\frac{2.200 - 2.000}{2.000} \\times 100\\% = 10\\%$.\n> - Chỉ số giảm phát $D_{GDP,2025} = \\frac{2.750}{2.200} \\times 100 = 125$ (mức giá chung tăng $25\\%$). \n\n## 6. Đồng nhất thức vĩ mô & Góc nhìn Kinh tế số\n- **Đồng nhất thức nền kinh tế mở**: $$(S - I) + (T - G) = X - M$$\n- **Hạn chế của GDP trong kinh tế số**: Nhiều dịch vụ số miễn phí (tìm kiếm, bản đồ, mạng xã hội, AI miễn phí) mang lại phúc lợi lớn nhưng có giá thị trường bằng 0 nên chưa được phản ánh đầy đủ trong GDP truyền thống.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Principles of Macroeconomics 3e](https://openstax.org/details/books/principles-macroeconomics-3e) — Chapter 6 (Measuring the Size of the Economy: GDP).\n- [MIT OCW 14.02](https://ocw.mit.edu/courses/14-02-principles-of-macroeconomics-spring-2023/) — Lecture 2: Measuring Output and Prices.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i02_fc",
      "moduleId": "pub_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Công thức GDP, GNP & Chỉ tiêu (6 thẻ)",
      "summary": "6 thẻ công thức trọng tâm và bẫy tính trùng hay ra thi giữa kỳ & cuối kỳ.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "m2_fc1",
            "front": "Công thức tính GDP theo phương pháp chi tiêu?",
            "back": "$GDP = C + I + G + X - M$ (với $NX = X - M$ là xuất khẩu ròng)."
          },
          {
            "id": "m2_fc2",
            "front": "Sự khác nhau cốt lõi giữa GDP và GNP?",
            "back": "GDP đo sản lượng theo PHẠM VI LÃNH THỔ; GNP đo sản lượng theo QUỐC TỊCH ($GNP = GDP + NIA$)."
          },
          {
            "id": "m2_fc3",
            "front": "Hàng hóa trung gian và chi chuyển nhượng (trợ cấp) có tính vào GDP không?",
            "back": "KHÔNG. Chỉ tính hàng hóa/dịch vụ CUỐI CÙNG và các khoản chi tạo ra sản phẩm mới."
          },
          {
            "id": "m2_fc4",
            "front": "Công thức Chỉ số giảm phát GDP ($D_{GDP}$)?",
            "back": "$D_{GDP} = \\frac{GDP_{\\text{danh nghĩa}}}{GDP_{\\text{thực}}} \\times 100$"
          },
          {
            "id": "m2_fc5",
            "front": "Đồng nhất thức vĩ mô cơ bản liên hệ tiết kiệm, đầu tư, ngân sách và thương mại?",
            "back": "$(S - I) + (T - G) = X - M$."
          },
          {
            "id": "m2_fc6",
            "front": "Vì sao dùng GDP thực thay vì GDP danh nghĩa để đo tốc độ tăng trưởng?",
            "back": "Vì GDP thực tính theo giá cố định năm gốc, loại trừ yếu tố lạm phát để phản ánh đúng thay đổi sản lượng hàng hóa/dịch vụ."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i02_quiz",
      "moduleId": "pub_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Đo lường Sản lượng Quốc gia (6 câu • 12 phút)",
      "summary": "Phòng thi tính giờ thực hành tính GDP, GNP, $D_{GDP}$, tăng trưởng thực và nhận diện khoản mục.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "m2_q1",
            "type": "SINGLE_CHOICE",
            "content": "Cho số liệu nền kinh tế (tỷ USD): $C = 500$, $I = 150$, $G = 200$, $X = 120$, $M = 100$. Giá trị $GDP$ theo phương pháp chi tiêu là:",
            "options": [
              {
                "id": "a",
                "text": "850 tỷ USD"
              },
              {
                "id": "b",
                "text": "870 tỷ USD"
              },
              {
                "id": "c",
                "text": "970 tỷ USD"
              },
              {
                "id": "d",
                "text": "1.070 tỷ USD"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$GDP = C + I + G + (X - M) = 500 + 150 + 200 + (120 - 100) = 870$ tỷ USD."
          },
          {
            "id": "m2_q2",
            "type": "SINGLE_CHOICE",
            "content": "Lợi nhuận của nhà máy Samsung đặt tại Bắc Ninh (Việt Nam) được tính vào:",
            "options": [
              {
                "id": "a",
                "text": "GDP của Việt Nam và GNP của Hàn Quốc"
              },
              {
                "id": "b",
                "text": "GNP của Việt Nam và GDP của Hàn Quốc"
              },
              {
                "id": "c",
                "text": "Cả GDP và GNP của Việt Nam"
              },
              {
                "id": "d",
                "text": "Không tính vào quốc gia nào"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sản xuất trên lãnh thổ Việt Nam nên tính vào GDP Việt Nam; chủ sở hữu mang quốc tịch Hàn Quốc nên tính vào GNP Hàn Quốc."
          },
          {
            "id": "m2_q3",
            "type": "SINGLE_CHOICE",
            "content": "Khoản mục nào sau đây KHÔNG được tính vào GDP năm hiện tại?",
            "options": [
              {
                "id": "a",
                "text": "Tiền mua một chiếc máy tính mới sản xuất trong năm"
              },
              {
                "id": "b",
                "text": "Chi tiêu của Chính phủ xây dựng tuyến đường cao tốc mới"
              },
              {
                "id": "c",
                "text": "Tiền trợ cấp thất nghiệp Chính phủ chi trả cho người dân"
              },
              {
                "id": "d",
                "text": "Dịch vụ tư vấn chuyển đổi số do doanh nghiệp trong nước cung cấp"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Trợ cấp (chi chuyển nhượng $Tr$) không tương ứng với việc sản xuất hàng hóa/dịch vụ mới nên không tính vào $G$ và không tính vào GDP."
          },
          {
            "id": "m2_q4",
            "type": "SINGLE_CHOICE",
            "content": "Nếu $GDP_n = 1.200$ và $GDP_r = 1.000$ thì chỉ số giảm phát $D_{GDP}$ bằng:",
            "options": [
              {
                "id": "a",
                "text": "83,3"
              },
              {
                "id": "b",
                "text": "100"
              },
              {
                "id": "c",
                "text": "120"
              },
              {
                "id": "d",
                "text": "200"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "$D_{GDP} = (1200 / 1000) \\times 100 = 120$."
          },
          {
            "id": "m2_q5",
            "type": "SINGLE_CHOICE",
            "content": "Nếu $GDP$ thực năm 2024 là $400$ tỷ USD và năm 2025 là $428$ tỷ USD thì tốc độ tăng trưởng kinh tế năm 2025 là:",
            "options": [
              {
                "id": "a",
                "text": "6,54%"
              },
              {
                "id": "b",
                "text": "7,0%"
              },
              {
                "id": "c",
                "text": "28,0%"
              },
              {
                "id": "d",
                "text": "107,0%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$g = \\frac{428 - 400}{400} \\times 100\\% = 7\\%$."
          },
          {
            "id": "m2_q6",
            "type": "FILL_IN_BLANK",
            "content": "Để đo lường tốc độ tăng trưởng kinh tế thực sự loại trừ yếu tố giá, các nhà kinh tế sử dụng GDP ___.",
            "sampleAnswer": "thực",
            "explanation": "GDP thực (Real GDP) được tính theo giá cố định năm gốc để phản ánh biến động sản lượng thực tế."
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 2
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=otmgFQHbaDo",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i03_art",
      "moduleId": "pub_m03",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 3: Tổng chi tiêu và Mô hình Số nhân",
      "summary": "Video Crash Course #8 + Hàm C/S, cân bằng Keynes, số nhân chi tiêu/thuế & Ví dụ giải đầy đủ sản lượng cân bằng.",
      "contentText": "## 1. Hàm Tiêu dùng ($C$) và Tiết kiệm ($S$)\n$$C = C_0 + C_m \\cdot Y_d \\quad \\text{và} \\quad S = -C_0 + S_m \\cdot Y_d$$\nTrong đó: $Y_d = Y - T$ là thu nhập khả dụng; $C_m = MPC = \\frac{\\Delta C}{\\Delta Y_d}$ là khuynh hướng tiêu dùng biên ($0 < C_m < 1$); $S_m = MPS = 1 - C_m$.\n\n## 2. Các thành phần khác của Tổng chi tiêu dự kiến ($AD$)\n- **Đầu tư tư nhân**: $I = I_0 + I_m Y$ (hoặc $I = I_0$ tự định).\n- **Chi tiêu Chính phủ**: $G = G_0$; Thuế ròng: $T = T_0 + tY$ (với $t$ là thuế suất biên).\n- Xuất khẩu $X = X_0$ và Nhập khẩu $M = M_0 + M_m Y$ (với $M_m$ là khuynh hướng nhập khẩu biên).\n\n## 3. Điều kiện cân bằng sản lượng quốc gia (Keynes)\n$$Y = AD = C + I + G + X - M$$\n\n## 4. Mô hình Số nhân chi tiêu ($k$) và Số nhân thuế ($k_T$)\nKhi tổng chi tiêu tự định thay đổi $\\Delta AD_0$, sản lượng cân bằng thay đổi gấp $k$ lần:\n$$\\Delta Y = k \\cdot \\Delta AD_0 \\quad \\text{với} \\quad k = \\frac{1}{1 - C_m(1 - t) - I_m + M_m}$$\n- Nền kinh tế giản đơn ($t = 0, I_m = 0, M_m = 0$): $k = \\frac{1}{1 - C_m}$.\n- **Số nhân thuế tự định**: $k_T = -C_m \\cdot k$ (ngược chiều và có trị tuyệt đối nhỏ hơn $k$, nên tăng $G$ kích cầu mạnh hơn giảm $T$ cùng một số tiền).\n\n> [!EXAMPLE] Ví dụ tính toán có lời giải (Worked Example)\n> Cho nền kinh tế mở: $C = 100 + 0{,}8Y_d$, $I = 150$, $G = 200$, $T = 0{,}25Y$, $X = 120$, $M = 70 + 0{,}2Y$.\n> - **Bước 1**: Tính $AD_0 = C_0 + I_0 + G_0 + X_0 - M_0 = 100 + 150 + 200 + 120 - 70 = 500$.\n> - **Bước 2**: Tính hệ số góc của $AD$: $A_m = C_m(1 - t) - M_m = 0{,}8(1 - 0{,}25) - 0{,}2 = 0{,}6 - 0{,}2 = 0{,}4$.\n> - **Bước 3**: Số nhân chi tiêu $k = \\frac{1}{1 - 0{,}4} = \\frac{1}{0{,}6} \\approx 1{,}67$.\n> - **Bước 4**: Sản lượng cân bằng $Y^* = k \\cdot AD_0 = \\frac{500}{0{,}6} \\approx 833{,}33$.\n> - Nếu Chính phủ tăng chi đầu tư công $\\Delta G = +60$, sản lượng tăng $\\Delta Y = 1{,}67 \\times 60 = +100$.\n\n## 6. Lỗi hay gặp khi đi thi\n- Quên dấu trừ ở $M_0$ khi tính $AD_0$, hoặc cộng nhầm $M_m$ thay vì trừ $M_m$ trong $A_m$ (nhập khẩu là khoản RÒ RỈ nên làm GIẢM số nhân $k$).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Principles of Macroeconomics 3e](https://openstax.org/details/books/principles-macroeconomics-3e) — Chapter 12 (The Keynesian Perspective) & Appendix B (The Expenditure-Output Model).\n- CORE Econ 2.0 (Macroeconomics) — Unit 3: Fluctuations and unemployment (The Multiplier Model).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i03_fc",
      "moduleId": "pub_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Hàm tiêu dùng & Mô hình Số nhân (6 thẻ)",
      "summary": "6 thẻ nhớ nhanh công thức $MPC$, $MPS$, số nhân chi tiêu $k$, số nhân thuế $k_T$ và nghịch lý tiết kiệm.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "m3_fc1",
            "front": "Mối quan hệ giữa Khuynh hướng tiêu dùng biên ($MPC = C_m$) và tiết kiệm biên ($MPS = S_m$)?",
            "back": "$C_m + S_m = 1$ (mỗi đồng thu nhập khả dụng tăng thêm chỉ có thể dùng để tiêu dùng hoặc tiết kiệm)."
          },
          {
            "id": "m3_fc2",
            "front": "Công thức số nhân chi tiêu $k$ trong nền kinh tế giản đơn (không thuế, không ngoại thương)?",
            "back": "$k = \\frac{1}{1 - C_m} = \\frac{1}{S_m}$."
          },
          {
            "id": "m3_fc3",
            "front": "Công thức số nhân chi tiêu $k$ trong nền kinh tế mở có thuế suất $t$ và nhập khẩu biên $M_m$?",
            "back": "$k = \\frac{1}{1 - C_m(1 - t) + M_m}$ (khi $I_m = 0$)."
          },
          {
            "id": "m3_fc4",
            "front": "So sánh tác động của tăng chi tiêu công $+\\Delta G$ và giảm thuế $-\\Delta T$ cùng quy mô?",
            "back": "Tăng $G$ tác động mạnh hơn vì $|k| > |k_T| = C_m \\cdot k$ (một phần tiền giảm thuế bị người dân đem tiết kiệm ngay ở vòng đầu)."
          },
          {
            "id": "m3_fc5",
            "front": "Thuế suất $t$ và khuynh hướng nhập khẩu biên $M_m$ tăng làm số nhân $k$ đổi thế nào?",
            "back": "Cả hai đều là khoản rò rỉ khỏi vòng chu chuyển chi tiêu nên làm số nhân $k$ GIẢM xuống (giúp kinh tế ổn định tự động hơn)."
          },
          {
            "id": "m3_fc6",
            "front": "Nghịch lý của sự tiết kiệm (Paradox of Thrift) trong ngắn hạn nói gì?",
            "back": "Khi toàn xã hội đồng loạt thắt chặt chi tiêu để tiết kiệm nhiều hơn trong suy thoái, tổng cầu $AD$ giảm làm sản lượng $Y$ và thu nhập chung giảm mạnh."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i03_quiz",
      "moduleId": "pub_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Tổng chi tiêu & Số nhân (6 câu • 12 phút)",
      "summary": "Phòng thi tính giờ luyện tính $MPC$, số nhân chi tiêu $k$, số nhân thuế $k_T$ và sản lượng cân bằng $Y^*$.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "m3_q1",
            "type": "SINGLE_CHOICE",
            "content": "Trong nền kinh tế đóng không có thuế theo thu nhập, nếu khuynh hướng tiêu dùng biên $C_m = 0{,}8$ thì số nhân chi tiêu $k$ bằng:",
            "options": [
              {
                "id": "a",
                "text": "2,5"
              },
              {
                "id": "b",
                "text": "4"
              },
              {
                "id": "c",
                "text": "5"
              },
              {
                "id": "d",
                "text": "8"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "$k = \\frac{1}{1 - C_m} = \\frac{1}{1 - 0{,}8} = 5$."
          },
          {
            "id": "m3_q2",
            "type": "SINGLE_CHOICE",
            "content": "Với số nhân $k = 4$, nếu Chính phủ tăng chi tiêu công $\\Delta G = +50$ tỷ đồng thì sản lượng cân bằng $Y$ sẽ thay đổi:",
            "options": [
              {
                "id": "a",
                "text": "Tăng 50 tỷ đồng"
              },
              {
                "id": "b",
                "text": "Tăng 200 tỷ đồng"
              },
              {
                "id": "c",
                "text": "Giảm 200 tỷ đồng"
              },
              {
                "id": "d",
                "text": "Tăng 12,5 tỷ đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$\\Delta Y = k \\cdot \\Delta G = 4 \\times 50 = +200$ tỷ đồng."
          },
          {
            "id": "m3_q3",
            "type": "SINGLE_CHOICE",
            "content": "Cho hàm tiêu dùng $C = 100 + 0{,}75Y_d$. Khi $Y_d = 400$, tiết kiệm cá nhân $S$ bằng:",
            "options": [
              {
                "id": "a",
                "text": "0"
              },
              {
                "id": "b",
                "text": "100"
              },
              {
                "id": "c",
                "text": "300"
              },
              {
                "id": "d",
                "text": "400"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$C = 100 + 0{,}75(400) = 400 \\Rightarrow S = Y_d - C = 400 - 400 = 0$."
          },
          {
            "id": "m3_q4",
            "type": "SINGLE_CHOICE",
            "content": "Khi khuynh hướng nhập khẩu biên ($M_m$) tăng lên, giá trị của số nhân chi tiêu $k$ trong nền kinh tế mở sẽ:",
            "options": [
              {
                "id": "a",
                "text": "Tăng lên"
              },
              {
                "id": "b",
                "text": "Giảm xuống"
              },
              {
                "id": "c",
                "text": "Không đổi"
              },
              {
                "id": "d",
                "text": "Bằng vô cùng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mẫu số $1 - C_m(1-t) + M_m$ lớn hơn nên số nhân $k$ giảm (một phần chi tiêu rò rỉ ra nước ngoài qua nhập khẩu)."
          },
          {
            "id": "m3_q5",
            "type": "SINGLE_CHOICE",
            "content": "Trong nền kinh tế đóng với $C_m = 0{,}75$ và $k = 4$, nếu Chính phủ GIẢM thuế tự định $\\Delta T = -20$ tỷ đồng thì sản lượng cân bằng $Y$ sẽ:",
            "options": [
              {
                "id": "a",
                "text": "Tăng 60 tỷ đồng"
              },
              {
                "id": "b",
                "text": "Tăng 80 tỷ đồng"
              },
              {
                "id": "c",
                "text": "Giảm 60 tỷ đồng"
              },
              {
                "id": "d",
                "text": "Tăng 20 tỷ đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$k_T = -C_m \\cdot k = -0{,}75 \\times 4 = -3 \\Rightarrow \\Delta Y = (-3) \\times (-20) = +60$ tỷ đồng."
          },
          {
            "id": "m3_q6",
            "type": "SINGLE_CHOICE",
            "content": "Khi sản lượng thực tế $Y$ đang LỚN HƠN tổng chi tiêu dự kiến $AD$, điều gì sẽ xảy ra ở các doanh nghiệp?",
            "options": [
              {
                "id": "a",
                "text": "Hàng tồn kho ngoài dự kiến tăng lên, doanh nghiệp cắt giảm sản lượng"
              },
              {
                "id": "b",
                "text": "Hàng tồn kho giảm mạnh, doanh nghiệp mở rộng sản xuất"
              },
              {
                "id": "c",
                "text": "Nền kinh tế đang ở trạng thái cân bằng bền vững"
              },
              {
                "id": "d",
                "text": "Xuất khẩu ròng chắc chắn bằng 0"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sản xuất vượt sức mua ($Y > AD$) làm tồn kho ứ đọng ngoài kế hoạch, buộc doanh nghiệp thu hẹp sản lượng về mức cân bằng $Y^*$."
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 2
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i03_assign",
      "moduleId": "pub_m03",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1 (20% Quá trình — Tuần 1–9): Phân tích GDP & Số nhân tài khóa Việt Nam",
      "summary": "Nộp link Google Docs / Canva phân tích đóng góp của C, I, G, NX vào tăng trưởng GDP Việt Nam gần nhất.",
      "contentText": "Đề bài (Đóng góp CLO1, CLO2, CLO3, CLO4, CLO5):\n1. Thu thập số liệu tăng trưởng GDP Việt Nam 2 năm gần nhất (từ Tổng cục Thống kê GSO hoặc World Bank).\n2. Chỉ ra động lực tăng trưởng chính thuộc nhóm nào trong công thức $GDP = C + I + G + (X - M)$ và tác động của kinh tế số / thương mại điện tử đến tiêu dùng $C$.\n3. Giả sử $C_m = 0{,}75$, thuế suất $t = 0{,}2$, $M_m = 0{,}1$: tính số nhân chi tiêu $k$ và bình luận hiệu quả của gói kích cầu đầu tư công ($\\Delta G > 0$).\n\n---\n📋 RUBRIC CHẤM ĐIỂM BÀI TẬP (6 tiêu chí theo Đề cương 000841):\n• Format & trình bày (10%): Bố cục logic, font chữ nhất quán, không lỗi chính tả.\n• Hiểu & đáp ứng yêu cầu (15%): Trả lời toàn diện, đúng trọng tâm câu hỏi.\n• Áp dụng kiến thức đã học (20%): Vận dụng chính xác công thức & lý thuyết kinh tế vĩ mô.\n• Phân tích, lập luận & tư duy (20%): Lập luận chặt chẽ, có nhận định cá nhân.\n• Minh chứng & ví dụ thực tế (15%): Số liệu/ví dụ thực tế Việt Nam hoặc kinh tế số thuyết phục.\n• Tính sáng tạo, trung thực (20%): Không sao chép 100% từ AI hoặc nguồn khác.",
      "config": {
        "maxPoints": 10,
        "submissionHint": "Dán link Google Docs / Google Drive / Canva (bật quyền Ai có liên kết đều xem được)...",
        "rubric": [
          {
            "criterion": "Format & trình bày",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Bố cục logic, font chữ nhất quán, bảng biểu rõ ràng, không lỗi chính tả."
          },
          {
            "criterion": "Hiểu & đáp ứng yêu cầu",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Trả lời toàn diện, đúng trọng tâm từng ý hỏi trong đề bài."
          },
          {
            "criterion": "Áp dụng kiến thức đã học",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Vận dụng chính xác công thức, mô hình và lý thuyết kinh tế vĩ mô."
          },
          {
            "criterion": "Phân tích, lập luận & tư duy",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Lập luận nhân quả chặt chẽ, có nhận định và đánh giá cá nhân sâu sắc."
          },
          {
            "criterion": "Minh chứng & ví dụ thực tế",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Dẫn nguồn số liệu thực tế Việt Nam (GSO/SBV/WB) hoặc bối cảnh kinh tế số thuyết phục."
          },
          {
            "criterion": "Tính sáng tạo & trung thực học thuật",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Trình bày sáng tạo, có trích dẫn nguồn, không sao chép nguyên văn từ AI/nguồn khác."
          }
        ]
      },
      "estimatedMinutes": 30,
      "sortOrder": 3
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=1dq7mMort9o",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i04_art",
      "moduleId": "pub_m04",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 4: Thị trường Tiền tệ & Chính sách Tiền tệ",
      "summary": "Video Crash Course #10 + Quá trình tạo tiền NHTM, 3 công cụ NHTW, IS–LM, ví dụ tính $k_M$ & thanh toán số.",
      "contentText": "## 1. Chức năng & Khối tiền tệ\n- **3 chức năng**: Phương tiện trao đổi, Đơn vị đo lường giá trị, Phương tiện cất giữ giá trị.\n- Tiền cơ sở $H = C_u + R$ (tiền mặt ngoài hệ thống NH + dự trữ); Cung tiền $M_1 = C_u + D$ (tiền mặt + tiền gửi không kỳ hạn).\n\n## 2. Hệ thống Ngân hàng Thương mại & Số nhân tiền ($k_M$)\n$$M_s = k_M \\cdot H \\quad \\text{với} \\quad k_M = \\frac{1 + c}{c + r}$$\nTrong đó $c = C_u / D$ là tỷ lệ tiền mặt ngoài ngân hàng so với tiền gửi, $r = R / D$ là tỷ lệ dự trữ thực tế (gồm dự trữ bắt buộc $r_b$ và dự trữ dôi dư $r_e$). Khi $c = 0$: $k_M = \\frac{1}{r}$.\n\n## 3. Ba công cụ Chính sách Tiền tệ của Ngân hàng Trung ương (NHTW)\n- **Nghiệp vụ thị trường mở (*OMO*)**: Mua trái phiếu $\\Rightarrow$ tăng $H$ & $M_s$ (mở rộng); Bán trái phiếu $\\Rightarrow$ giảm $M_s$ (thắt chặt).\n- Tỷ lệ dự trữ bắt buộc ($r_b$): Giảm $r_b$ $\\Rightarrow$ tăng $k_M$ & $M_s$.\n- Lãi suất chiết khấu / tái cấp vốn ($i_d$): Giảm $i_d$ $\\Rightarrow$ khuyến khích NHTM vay vốn, mở rộng $M_s$.\n\n> [!EXAMPLE] Ví dụ tính toán có lời giải (Worked Example)\n> Giả sử tỷ lệ tiền mặt ngoài ngân hàng $c = 0{,}2$, tỷ lệ dự trữ $r = 0{,}1$ và tiền cơ sở $H = 500$ nghìn tỷ đồng.\n> - **Số nhân tiền**: $k_M = \\frac{1 + 0{,}2}{0{,}2 + 0{,}1} = \\frac{1{,}2}{0{,}3} = 4$.\n> - Cung tiền $M_s = k_M \\cdot H = 4 \\times 500 = 2.000$ nghìn tỷ đồng.\n> - Nếu NHTW mua trái phiếu trị giá $50$ nghìn tỷ ($\\Delta H = +50$), cung tiền tăng thêm $\\Delta M_s = 4 \\times 50 = +200$ nghìn tỷ đồng.\n\n## 5. Cân bằng thị trường tiền tệ, IS–LM & Góc nhìn Kinh tế số\n- Cầu tiền $M_d = f(Y, i)$ đồng biến với thu nhập $Y$, nghịch biến với lãi suất $i$.\n- **Cơ chế truyền dẫn**: NHTW tăng $M_s$ $\\Rightarrow$ đường $LM$ dịch phải $\\Rightarrow$ lãi suất $i$ giảm $\\Rightarrow$ đầu tư $I$ tăng $\\Rightarrow$ sản lượng $Y$ tăng.\n- **Tác động của thanh toán số (*VietQR, ví điện tử*)**: Khi người dân giảm giữ tiền mặt ($c$ giảm), số nhân tiền $k_M$ tăng lên, giúp hệ thống ngân hàng tạo tiền mạnh hơn trên cùng một mức tiền cơ sở $H$.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Principles of Macroeconomics 3e](https://openstax.org/details/books/principles-macroeconomics-3e) — Chapter 14 (Money and Banking) & Chapter 15 (Monetary Policy and Bank Regulation).\n- [MIT OCW 14.02](https://ocw.mit.edu/courses/14-02-principles-of-macroeconomics-spring-2023/) — Lecture 5–6: Financial Markets & The IS–LM Model.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i04_fc",
      "moduleId": "pub_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Ngân hàng Trung ương & Chính sách Tiền tệ (6 thẻ)",
      "summary": "6 thẻ nhớ nhanh cơ chế OMO, số nhân tiền $k_M$, cầu tiền và mô hình IS–LM.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "m4_fc1",
            "front": "NHTW MUA trái phiếu chính phủ trên thị trường mở (OMO) làm cung tiền đổi thế nào?",
            "back": "NHTW bơm tiền ra nền kinh tế $\\Rightarrow$ Tiền cơ sở $H$ tăng $\\Rightarrow$ Cung tiền $M_s$ TĂNG, lãi suất giảm."
          },
          {
            "id": "m4_fc2",
            "front": "Số nhân tiền tệ tổng quát $k_M$ tính theo $c$ và $r$ như thế nào?",
            "back": "$k_M = \\frac{1 + c}{c + r}$. Khi dân chúng không giữ tiền mặt ($c = 0$), $k_M = \\frac{1}{r}$."
          },
          {
            "id": "m4_fc3",
            "front": "Chính sách tiền tệ THẮT CHẶT dùng khi nào và bằng cách nào?",
            "back": "Dùng khi kinh tế tăng trưởng nóng, lạm phát cao: NHTW bán trái phiếu (OMO), tăng lãi suất điều hành, tăng tỷ lệ dự trữ bắt buộc để giảm $M_s$."
          },
          {
            "id": "m4_fc4",
            "front": "Cầu tiền ($M_d$) phụ thuộc vào 2 biến số chính nào?",
            "back": "Đồng biến với thu nhập/sản lượng $Y$ (động cơ giao dịch) và nghịch biến với lãi suất $i$ (chi phí cơ hội giữ tiền)."
          },
          {
            "id": "m4_fc5",
            "front": "Phân biệt đường IS và đường LM trong mô hình IS–LM?",
            "back": "Đường IS (dốc xuống) biểu thị cân bằng thị trường HÀNG HÓA; đường LM (dốc lên) biểu thị cân bằng thị trường TIỀN TỆ ($M_d = M_s$)."
          },
          {
            "id": "m4_fc6",
            "front": "Thanh toán không tiền mặt (QR, chuyển khoản) phát triển tác động thế nào đến số nhân tiền $k_M$?",
            "back": "Làm giảm tỷ lệ giữ tiền mặt $c$, từ đó làm tăng số nhân tiền tệ $k_M$."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i04_quiz",
      "moduleId": "pub_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Thị trường Tiền tệ (6 câu • 12 phút)",
      "summary": "Phòng thi tính giờ về công cụ NHTW, số nhân tiền $k_M$, lãi suất cân bằng và IS–LM.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "m4_q1",
            "type": "SINGLE_CHOICE",
            "content": "Để thực hiện chính sách tiền tệ MỞ RỘNG nhằm kích thích kinh tế, Ngân hàng Trung ương nên:",
            "options": [
              {
                "id": "a",
                "text": "Bán trái phiếu chính phủ trên thị trường mở"
              },
              {
                "id": "b",
                "text": "Tăng tỷ lệ dự trữ bắt buộc"
              },
              {
                "id": "c",
                "text": "Mua trái phiếu chính phủ và hạ lãi suất chiết khấu"
              },
              {
                "id": "d",
                "text": "Tăng thuế giá trị gia tăng (VAT)"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mua trái phiếu (OMO) và hạ lãi suất chiết khấu giúp bơm tiền vào lưu thông, mở rộng cung tiền $M_s$."
          },
          {
            "id": "m4_q2",
            "type": "SINGLE_CHOICE",
            "content": "Giả sử dân chúng không giữ tiền mặt ($c=0$), tỷ lệ dự trữ bắt buộc là $20\\%$ và các NHTM không giữ dự trữ dôi dư. Khi NHTW bơm thêm $100$ tỷ đồng tiền cơ sở, cung tiền tăng tối đa:",
            "options": [
              {
                "id": "a",
                "text": "200 tỷ đồng"
              },
              {
                "id": "b",
                "text": "500 tỷ đồng"
              },
              {
                "id": "c",
                "text": "1.000 tỷ đồng"
              },
              {
                "id": "d",
                "text": "20 tỷ đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$k_M = 1 / 0{,}2 = 5 \\Rightarrow \\Delta M_s = 5 \\times 100 = 500$ tỷ đồng."
          },
          {
            "id": "m4_q3",
            "type": "SINGLE_CHOICE",
            "content": "Khi lãi suất thị trường tăng lên, lượng cầu tiền ($M_d$) sẽ:",
            "options": [
              {
                "id": "a",
                "text": "Giảm xuống vì chi phí cơ hội của việc giữ tiền mặt tăng"
              },
              {
                "id": "b",
                "text": "Tăng lên"
              },
              {
                "id": "c",
                "text": "Không thay đổi"
              },
              {
                "id": "d",
                "text": "Bằng 0"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lãi suất là chi phí cơ hội của việc nắm giữ tiền mặt; lãi suất càng cao người dân càng gửi tiết kiệm/mua trái phiếu nhiều hơn."
          },
          {
            "id": "m4_q4",
            "type": "SINGLE_CHOICE",
            "content": "Trong mô hình IS–LM, đường LM biểu thị các tổ hợp giữa lãi suất ($i$) và sản lượng ($Y$) sao cho:",
            "options": [
              {
                "id": "a",
                "text": "Thị trường hàng hóa cân bằng"
              },
              {
                "id": "b",
                "text": "Thị trường tiền tệ cân bằng ($M_d = M_s$)"
              },
              {
                "id": "c",
                "text": "Thị trường lao động cân bằng"
              },
              {
                "id": "d",
                "text": "Ngân sách nhà nước cân bằng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đường IS biểu thị cân bằng thị trường hàng hóa, còn đường LM biểu thị cân bằng thị trường tiền tệ."
          },
          {
            "id": "m4_q5",
            "type": "SINGLE_CHOICE",
            "content": "Cho tỷ lệ tiền mặt ngoài ngân hàng $c = 0{,}25$ và tỷ lệ dự trữ $r = 0{,}25$. Giá trị số nhân tiền tệ $k_M$ bằng:",
            "options": [
              {
                "id": "a",
                "text": "2,0"
              },
              {
                "id": "b",
                "text": "2,5"
              },
              {
                "id": "c",
                "text": "4,0"
              },
              {
                "id": "d",
                "text": "5,0"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$k_M = \\frac{1 + c}{c + r} = \\frac{1 + 0{,}25}{0{,}25 + 0{,}25} = \\frac{1{,}25}{0{,}5} = 2{,}5$."
          },
          {
            "id": "m4_q6",
            "type": "SINGLE_CHOICE",
            "content": "Công cụ chính sách tiền tệ nào được các Ngân hàng Trung ương sử dụng thường xuyên và linh hoạt nhất hằng ngày?",
            "options": [
              {
                "id": "a",
                "text": "Thay đổi tỷ lệ dự trữ bắt buộc"
              },
              {
                "id": "b",
                "text": "Nghiệp vụ thị trường mở (OMO)"
              },
              {
                "id": "c",
                "text": "Thay đổi thuế thu nhập doanh nghiệp"
              },
              {
                "id": "d",
                "text": "In tiền trực tiếp cho ngân sách"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "OMO (mua/bán giấy tờ có giá) cho phép NHTW điều tiết thanh khoản hằng ngày với quy mô linh hoạt và đảo chiều nhanh."
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 2
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=geoe-6NBy10",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i05_art",
      "moduleId": "pub_m05",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 5: Thị trường Ngoại hối & Cán cân Thanh toán",
      "summary": "Video Crash Course #15 + Tỷ giá danh nghĩa/thực, cung–cầu ngoại tệ, BOP & Ví dụ tính sức cạnh tranh xuất khẩu.",
      "contentText": "## 1. Tỷ giá hối đoái danh nghĩa ($e$) và Tỷ giá thực ($e_r$)\n- Tỷ giá danh nghĩa ($e$): Giá của 1 đơn vị ngoại tệ tính bằng nội tệ (VD: $e = 25.000\\text{ VND/USD}$). Khi $e$ tăng, nội tệ giảm giá (mất giá), làm hàng xuất khẩu rẻ hơn bằng ngoại tệ (khuyến khích xuất khẩu) và hàng nhập khẩu đắt hơn bằng nội tệ (hạn chế nhập khẩu).\n- Tỷ giá thực ($e_r$): Đo lường sức cạnh tranh về giá hàng hóa giữa hai quốc gia:\n$$e_r = e \\cdot \\frac{P^*}{P}$$\nTrong đó $P^*$ là mức giá nước ngoài, $P$ là mức giá trong nước. Khi $e_r$ tăng, hàng hóa trong nước trở nên cạnh tranh hơn.\n\n## 2. Cung – Cầu ngoại tệ & Các chế độ tỷ giá\n- **Cung ngoại tệ**: Xuất khẩu hàng hóa/dịch vụ (kể cả xuất khẩu phần mềm, du lịch quốc tế đến), dòng vốn FDI/FII chảy vào, kiều hối gửi về.\n- **Cầu ngoại tệ**: Nhập khẩu hàng hóa/dịch vụ, đầu tư ra nước ngoài, thanh toán dịch vụ số xuyên biên giới, du học/du lịch ra nước ngoài.\n- **3 chế độ tỷ giá**: Thả nổi hoàn toàn, Cố định (NHTW can thiệp mua/bán dự trữ ngoại hối), và Thả nổi có quản lý (Việt Nam áp dụng tỷ giá trung tâm kèm biên độ ±5%).\n\n## 3. Cán cân thanh toán quốc tế (BOP)\n$$BOP = CA + KA$$\n- Cán cân vãng lai ($CA$): Xuất nhập khẩu hàng hóa – dịch vụ, thu nhập đầu tư, chuyển giao vãng lai (kiều hối).\n- Cán cân vốn & tài chính ($KA$): Dòng vốn FDI, FII, vay và trả nợ nước ngoài.\n- Khi $BOP > 0$ (thặng dư): Dự trữ ngoại hối quốc gia tăng lên; khi $BOP < 0$ (thâm hụt): Dự trữ ngoại hối giảm.\n\n> [!EXAMPLE] Ví dụ tính toán có lời giải (Worked Example)\n> Giả sử năm 2025 tỷ giá danh nghĩa $e = 25.000$ VND/USD, chỉ số giá Mỹ $P^* = 110$, chỉ số giá Việt Nam $P = 125$.\n> - **Tỷ giá thực**: $e_r = 25.000 \\times \\frac{110}{125} = 22.000$.\n> - **Nhận xét**: Do giá trong nước tăng nhanh hơn giá Mỹ ($P > P^*$), tỷ giá thực $e_r < e$, tức sức cạnh tranh giá của hàng Việt giảm so với chỉ nhìn vào tỷ giá danh nghĩa.\n\n## 5. Lỗi hay gặp khi đi thi\n- **Nhầm chiều yết giá**: Theo cách yết trực tiếp phổ biến tại Việt Nam ($\\text{VND/USD}$), $e$ TĂNG nghĩa là VND GIẢM GIÁ (mất giá) và USD lên giá — KHÔNG phải VND tăng giá!\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Principles of Macroeconomics 3e](https://openstax.org/details/books/principles-macroeconomics-3e) — Chapter 10 (The International Trade and Capital Flows) & Chapter 16 (Exchange Rates and International Capital Flows).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i05_fc",
      "moduleId": "pub_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Ngoại hối & Cán cân Thanh toán (6 thẻ)",
      "summary": "6 thẻ phân biệt tỷ giá danh nghĩa/thực, cung–cầu ngoại tệ và cấu trúc BOP.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "m5_fc1",
            "front": "Theo cách yết giá trực tiếp (VND/USD), khi tỷ giá $e$ TĂNG thì VND lên giá hay mất giá?",
            "back": "VND MẤT GIÁ (giảm giá) vì cần nhiều VND hơn để đổi 1 USD → khuyến khích xuất khẩu, hạn chế nhập khẩu."
          },
          {
            "id": "m5_fc2",
            "front": "Công thức Tỷ giá hối đoái thực ($e_r$)?",
            "back": "$e_r = e \\cdot \\frac{P^*}{P}$ (với $P^*$ là mức giá nước ngoài, $P$ là mức giá trong nước)."
          },
          {
            "id": "m5_fc3",
            "front": "Kể tên 3 nguồn chính tạo ra CUNG ngoại tệ cho Việt Nam?",
            "back": "Xuất khẩu hàng hóa/dịch vụ, dòng vốn đầu tư nước ngoài (FDI, FII) chảy vào, và kiều hối / du lịch quốc tế đến."
          },
          {
            "id": "m5_fc4",
            "front": "Cán cân thanh toán quốc tế ($BOP$) gồm 2 cán cân thành phần lớn nào?",
            "back": "Cán cân vãng lai ($CA$: thương mại, dịch vụ, thu nhập, kiều hối) và Cán cân vốn & tài chính ($KA$: FDI, FII, vay/trả nợ)."
          },
          {
            "id": "m5_fc5",
            "front": "Trong chế độ tỷ giá cố định, khi $BOP > 0$ (thặng dư), NHTW can thiệp thế nào?",
            "back": "NHTW MUA ngoại tệ dư thừa vào để giữ tỷ giá không giảm, qua đó làm tăng dự trữ ngoại hối quốc gia."
          },
          {
            "id": "m5_fc6",
            "front": "Lý thuyết Ngang giá sức mua (PPP) phát biểu điều gì?",
            "back": "Trong dài hạn, tỷ giá danh nghĩa sẽ điều chỉnh để một giỏ hàng hóa giống hệt nhau có cùng giá khi quy đổi về một đồng tiền chung ($e = P / P^*$)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i05_quiz",
      "moduleId": "pub_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Ngoại hối & Cán cân Thanh toán (6 câu • 10 phút)",
      "summary": "Phòng thi tính giờ kiểm tra tỷ giá $e$, tỷ giá thực $e_r$, chế độ tỷ giá và cán cân $BOP$.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "m5_q1",
            "type": "SINGLE_CHOICE",
            "content": "Khi tỷ giá $e$ tăng từ $24.000$ lên $25.500$ VND/USD (các yếu tố khác không đổi), tác động trực tiếp đến thương mại Việt Nam là:",
            "options": [
              {
                "id": "a",
                "text": "Khuyến khích xuất khẩu, hạn chế nhập khẩu"
              },
              {
                "id": "b",
                "text": "Hạn chế xuất khẩu, khuyến khích nhập khẩu"
              },
              {
                "id": "c",
                "text": "Không ảnh hưởng đến xuất nhập khẩu"
              },
              {
                "id": "d",
                "text": "Làm VND lên giá so với USD"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "VND giảm giá làm hàng Việt Nam rẻ hơn tương đối bằng USD (tăng xuất khẩu) và hàng nhập khẩu đắt hơn bằng VND (giảm nhập khẩu)."
          },
          {
            "id": "m5_q2",
            "type": "SINGLE_CHOICE",
            "content": "Hoạt động nào sau đây tạo ra CUNG ngoại tệ trên thị trường ngoại hối Việt Nam?",
            "options": [
              {
                "id": "a",
                "text": "Doanh nghiệp Việt Nam nhập khẩu linh kiện từ Nhật Bản"
              },
              {
                "id": "b",
                "text": "Sinh viên Việt Nam đóng học phí du học tại Úc"
              },
              {
                "id": "c",
                "text": "Tập đoàn nước ngoài đầu tư FDI xây nhà máy tại Việt Nam"
              },
              {
                "id": "d",
                "text": "Người Việt đi du lịch châu Âu"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Dòng vốn FDI chảy vào Việt Nam làm tăng lượng ngoại tệ cung ứng trên thị trường trong nước."
          },
          {
            "id": "m5_q3",
            "type": "SINGLE_CHOICE",
            "content": "Lượng kiều hối người Việt ở nước ngoài gửi về gia đình được hạch toán vào mục nào của Cán cân thanh toán?",
            "options": [
              {
                "id": "a",
                "text": "Cán cân vãng lai (CA)"
              },
              {
                "id": "b",
                "text": "Cán cân vốn (KA)"
              },
              {
                "id": "c",
                "text": "Sai số thống kê"
              },
              {
                "id": "d",
                "text": "Không được ghi nhận"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kiều hối là chuyển giao vãng lai ròng, nằm trong Cán cân vãng lai (Current Account — CA)."
          },
          {
            "id": "m5_q4",
            "type": "SINGLE_CHOICE",
            "content": "Nếu cán cân thanh toán thặng dư ($BOP > 0$) trong chế độ tỷ giá cố định, Ngân hàng Trung ương sẽ:",
            "options": [
              {
                "id": "a",
                "text": "Mua ngoại tệ vào, làm tăng dự trữ ngoại hối"
              },
              {
                "id": "b",
                "text": "Bán ngoại tệ ra, làm giảm dự trữ ngoại hối"
              },
              {
                "id": "c",
                "text": "Ngừng giao dịch ngoại tệ"
              },
              {
                "id": "d",
                "text": "Đóng cửa xuất khẩu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cung ngoại tệ vượt cầu nên NHTW mua ngoại tệ để giữ tỷ giá cố định, qua đó tăng dự trữ ngoại hối."
          },
          {
            "id": "m5_q5",
            "type": "SINGLE_CHOICE",
            "content": "Nếu lãi suất tại Mỹ tăng mạnh trong khi lãi suất tại Việt Nam giữ nguyên, dòng vốn có xu hướng dịch chuyển làm cầu USD tại Việt Nam tăng và đẩy tỷ giá VND/USD:",
            "options": [
              {
                "id": "a",
                "text": "Tăng lên (VND chịu áp lực mất giá)"
              },
              {
                "id": "b",
                "text": "Giảm xuống (VND lên giá mạnh)"
              },
              {
                "id": "c",
                "text": "Luôn đứng yên"
              },
              {
                "id": "d",
                "text": "Về bằng 0"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tài sản định giá bằng USD hấp dẫn hơn làm cầu USD tăng, gây áp lực tăng tỷ giá $e$ (VND mất giá)."
          },
          {
            "id": "m5_q6",
            "type": "SINGLE_CHOICE",
            "content": "Doanh nghiệp phần mềm Việt Nam xuất khẩu dịch vụ lập trình sang thị trường châu Âu thu về EUR sẽ được ghi nhận là:",
            "options": [
              {
                "id": "a",
                "text": "Khoản mục dương (+) trong Cán cân vãng lai (CA) và làm tăng cung ngoại tệ"
              },
              {
                "id": "b",
                "text": "Khoản mục âm (-) trong Cán cân vãng lai (CA)"
              },
              {
                "id": "c",
                "text": "Khoản mục âm (-) trong Cán cân vốn (KA)"
              },
              {
                "id": "d",
                "text": "Làm tăng cầu ngoại tệ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Xuất khẩu dịch vụ số mang ngoại tệ về nước nên ghi dương (+) trong CA và tăng cung ngoại tệ."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=oLhohwfwf_U",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i06_art",
      "moduleId": "pub_m06",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 6: Tổng cung (AS), Tổng cầu (AD) và Cân bằng Vĩ mô",
      "summary": "Video Khan Academy về Tổng cầu + Mô hình AD–SAS–LAS, phân tích cú sốc vĩ mô có lời giải & vai trò AI/Chuyển đổi số.",
      "contentText": "## 1. Đường Tổng cầu ($AD$)\nBiểu thị mối quan hệ nghịch biến giữa mức giá chung ($P$) và tổng lượng hàng hóa/dịch vụ được yêu cầu ($Y$) do 3 hiệu ứng: Hiệu ứng của cải (Pigou), Hiệu ứng lãi suất (Keynes) và Hiệu ứng tỷ giá.\n- Các yếu tố làm $AD$ dịch chuyển sang PHẢI: Tăng $C, I, G, X$; giảm thuế $T$; mở rộng cung tiền $M_s$; niềm tin người tiêu dùng/doanh nghiệp tăng.\n\n## 2. Đường Tổng cung ($AS$)\n- Tổng cung dài hạn ($LAS$): Đường thẳng đứng tại mức sản lượng tiềm năng $Y_p$ (không phụ thuộc vào mức giá $P$). $LAS$ chỉ dịch chuyển sang phải khi mở rộng năng lực sản xuất thực: lao động $L$, vốn vật chất $K$, tài nguyên $R$, và công nghệ / chuyển đổi số $T$.\n- Tổng cung ngắn hạn ($SAS$): Dốc lên do tiền lương danh nghĩa, giá cả và kỳ vọng lạm phát cứng nhắc trong ngắn hạn. Khi chi phí sản xuất (giá dầu, điện, nguyên liệu, tiền lương) tăng, $SAS$ dịch chuyển sang TRÁI.\n\n## 3. Cân bằng Vĩ mô & Ví dụ phân tích Cú sốc (Worked Example)\n▶ Tình huống: Xung đột địa chính trị làm giá dầu thô thế giới tăng vọt 40%.\n- **Bước 1 (Đường nào dịch chuyển?)**: Chi phí đầu vào sản xuất & logistics tăng → đường $SAS$ dịch chuyển sang TRÁI ($SAS_0 \\to SAS_1$).\n- **Bước 2 (*Hệ quả ngắn hạn*)**: Điểm cân bằng mới có mức giá chung $P$ TĂNG và sản lượng $Y$ GIẢM dưới $Y_p$ (thất nghiệp tăng) — hiện tượng Lạm phát đình đốn (Stagflation).\n- **Bước 3 (*Thế tiến thoái lưỡng nan của chính sách*)**: Nếu kích cầu đẩy $AD$ sang phải để cứu việc làm thì lạm phát càng tăng mạnh; nếu thắt chặt kéo $AD$ sang trái để kìm lạm phát thì suy thoái sâu hơn. Giải pháp bền vững là chính sách trọng cung (giảm thuế nhiên liệu, hỗ trợ logistics, đầu tư năng lượng tái tạo) để kéo $SAS$ trở lại bên phải.\n\n## 4. Khoảng cách sản lượng & Góc nhìn Kinh tế số\n- Khi $Y < Y_p$ (suy thoái): Dùng chính sách mở rộng (tăng $G$, giảm $T$, tăng $M_s$) đẩy $AD$ sang phải.\n- Khi $Y > Y_p$ (tăng trưởng nóng): Dùng chính sách thắt chặt kéo $AD$ sang trái.\n- **Trong kinh tế số**: Ứng dụng AI, điện toán đám mây và tự động hóa nâng cao năng suất nhân tố tổng hợp (TFP), giúp $LAS$ dịch phải (tăng trưởng dài hạn không gây lạm phát).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Principles of Macroeconomics 3e](https://openstax.org/details/books/principles-macroeconomics-3e) — Chapter 11 (The Aggregate Demand/Aggregate Supply Model) & Chapter 13 (The Neoclassical Perspective).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i06_fc",
      "moduleId": "pub_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Mô hình Tổng cung – Tổng cầu (6 thẻ)",
      "summary": "6 thẻ phân biệt 3 hiệu ứng đường AD, dịch chuyển SAS/LAS và cách xử lý cú sốc vĩ mô.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "m6_fc1",
            "front": "Ba hiệu ứng giải thích vì sao đường Tổng cầu ($AD$) dốc xuống?",
            "back": "Hiệu ứng của cải (giá giảm → tiền có giá trị thực cao hơn → tăng $C$), Hiệu ứng lãi suất (giá giảm → lãi suất giảm → tăng $I$), và Hiệu ứng tỷ giá (tăng $NX$)."
          },
          {
            "id": "m6_fc2",
            "front": "Vì sao đường Tổng cung dài hạn ($LAS$) thẳng đứng tại $Y_p$?",
            "back": "Trong dài hạn giá cả và tiền lương linh hoạt hoàn toàn, nên sản lượng chỉ phụ thuộc nguồn lực thực ($K, L, R, T$) chứ không phụ thuộc mức giá chung $P$."
          },
          {
            "id": "m6_fc3",
            "front": "Cú sốc cung bất lợi (giá dầu, chi phí đầu vào tăng) làm đường nào dịch chuyển?",
            "back": "Đường Tổng cung ngắn hạn ($SAS$) dịch chuyển sang TRÁI → giá $P$ tăng và sản lượng $Y$ giảm (Lạm phát đình đốn / Stagflation)."
          },
          {
            "id": "m6_fc4",
            "front": "Yếu tố nào làm dịch chuyển đường $LAS$ sang phải (tăng trưởng dài hạn)?",
            "back": "Tăng lực lượng lao động, tích lũy vốn vật chất, nâng cao vốn nhân lực (giáo dục) và tiến bộ công nghệ / chuyển đổi số / AI."
          },
          {
            "id": "m6_fc5",
            "front": "Khi nền kinh tế đang suy thoái ($Y < Y_p$), Chính phủ nên đẩy đường $AD$ sang hướng nào?",
            "back": "Đẩy $AD$ sang PHẢI bằng chính sách tài khóa mở rộng (tăng $G$, giảm $T$) và/hoặc chính sách tiền tệ mở rộng (tăng $M_s$, hạ lãi suất)."
          },
          {
            "id": "m6_fc6",
            "front": "Phân biệt trượt dọc đường $AD$ và dịch chuyển đường $AD$?",
            "back": "Thay đổi mức giá chung $P$ gây TRƯỢT DỌC đường $AD$; thay đổi $C, I, G, T, M_s, X$ gây DỊCH CHUYỂN cả đường $AD$."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i06_assign",
      "moduleId": "pub_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Giữa kỳ (20% — Tuần 5–7): Phân tích cú sốc AS–AD & Chính sách điều tiết",
      "summary": "Nộp link bài phân tích (Docs/Slides) về một cú sốc cung hoặc cầu thực tế và giải pháp tài khóa – tiền tệ.",
      "contentText": "Đề bài Giữa kỳ (Đóng góp CLO3, CLO4, CLO5):\n1. Chọn 1 tình huống vĩ mô thực tế (VD: Giá năng lượng toàn cầu tăng mạnh, hoặc NHTW hạ lãi suất điều hành hỗ trợ doanh nghiệp chuyển đổi số).\n2. Sử dụng mô hình Tổng cung – Tổng cầu ($AS - AD$) vẽ sơ đồ và giải thích sự thay đổi của mức giá chung $P$ và sản lượng $Y$ trong ngắn hạn.\n3. Đề xuất phối hợp Chính sách Tài khóa và Chính sách Tiền tệ để ổn định kinh tế vĩ mô, đồng thời nêu khuyến nghị cho doanh nghiệp kinh tế số.\n\n---\n📋 RUBRIC CHẤM ĐIỂM BÀI TẬP (6 tiêu chí theo Đề cương 000841):\n• Format & trình bày (10%): Bố cục logic, font chữ nhất quán, không lỗi chính tả.\n• Hiểu & đáp ứng yêu cầu (15%): Trả lời toàn diện, đúng trọng tâm câu hỏi.\n• Áp dụng kiến thức đã học (20%): Vận dụng chính xác công thức & lý thuyết kinh tế vĩ mô.\n• Phân tích, lập luận & tư duy (20%): Lập luận chặt chẽ, có nhận định cá nhân.\n• Minh chứng & ví dụ thực tế (15%): Số liệu/ví dụ thực tế Việt Nam hoặc kinh tế số thuyết phục.\n• Tính sáng tạo, trung thực (20%): Không sao chép 100% từ AI hoặc nguồn khác.",
      "config": {
        "maxPoints": 10,
        "submissionHint": "Dán link Google Docs / Canva Slides / Google Drive (chế độ công khai xem)...",
        "rubric": [
          {
            "criterion": "Format & trình bày",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Bố cục logic, font chữ nhất quán, bảng biểu rõ ràng, không lỗi chính tả."
          },
          {
            "criterion": "Hiểu & đáp ứng yêu cầu",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Trả lời toàn diện, đúng trọng tâm từng ý hỏi trong đề bài."
          },
          {
            "criterion": "Áp dụng kiến thức đã học",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Vận dụng chính xác công thức, mô hình và lý thuyết kinh tế vĩ mô."
          },
          {
            "criterion": "Phân tích, lập luận & tư duy",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Lập luận nhân quả chặt chẽ, có nhận định và đánh giá cá nhân sâu sắc."
          },
          {
            "criterion": "Minh chứng & ví dụ thực tế",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Dẫn nguồn số liệu thực tế Việt Nam (GSO/SBV/WB) hoặc bối cảnh kinh tế số thuyết phục."
          },
          {
            "criterion": "Tính sáng tạo & trung thực học thuật",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Trình bày sáng tạo, có trích dẫn nguồn, không sao chép nguyên văn từ AI/nguồn khác."
          }
        ]
      },
      "estimatedMinutes": 35,
      "sortOrder": 2
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i06_quiz",
      "moduleId": "pub_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Tổng cung – Tổng cầu (6 câu • 10 phút)",
      "summary": "Phòng thi tính giờ kiểm tra nhận diện dịch chuyển đường AD, SAS, LAS và cú sốc vĩ mô.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "m6_q1",
            "type": "SINGLE_CHOICE",
            "content": "Đường Tổng cung dài hạn ($LAS$) có dạng:",
            "options": [
              {
                "id": "a",
                "text": "Dốc xuống từ trái sang phải"
              },
              {
                "id": "b",
                "text": "Nằm ngang"
              },
              {
                "id": "c",
                "text": "Thẳng đứng tại mức sản lượng tiềm năng $Y_p$"
              },
              {
                "id": "d",
                "text": "Dốc lên với độ dốc 45 độ"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Trong dài hạn, sản lượng chỉ phụ thuộc vào năng lực sản xuất thực ($K, L, R, T$) nên $LAS$ thẳng đứng tại $Y_p$."
          },
          {
            "id": "m6_q2",
            "type": "SINGLE_CHOICE",
            "content": "Cú sốc giá dầu thế giới tăng đột biến làm đường nào dịch chuyển và gây hệ quả gì trong ngắn hạn?",
            "options": [
              {
                "id": "a",
                "text": "SAS dịch chuyển sang trái: sản lượng giảm và mức giá chung tăng"
              },
              {
                "id": "b",
                "text": "AD dịch chuyển sang phải: sản lượng tăng và mức giá tăng"
              },
              {
                "id": "c",
                "text": "SAS dịch chuyển sang phải: sản lượng tăng và giá giảm"
              },
              {
                "id": "d",
                "text": "LAS dịch chuyển sang phải"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chi phí đầu vào tăng làm $SAS$ dịch trái, gây lạm phát đình đốn (giá tăng, sản lượng giảm)."
          },
          {
            "id": "m6_q3",
            "type": "SINGLE_CHOICE",
            "content": "Ứng dụng mạnh mẽ AI và chuyển đổi số giúp nâng cao năng suất lao động toàn xã hội sẽ làm:",
            "options": [
              {
                "id": "a",
                "text": "Đường LAS dịch chuyển sang phải (tăng sản lượng tiềm năng $Y_p$)"
              },
              {
                "id": "b",
                "text": "Đường LAS dịch chuyển sang trái"
              },
              {
                "id": "c",
                "text": "Đường AD dịch chuyển sang trái"
              },
              {
                "id": "d",
                "text": "Không tác động đến năng lực sản xuất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tiến bộ công nghệ ($T$) mở rộng năng lực sản xuất dài hạn nên $LAS$ dịch phải."
          },
          {
            "id": "m6_q4",
            "type": "SINGLE_CHOICE",
            "content": "Khi nền kinh tế đang suy thoái ($Y < Y_p$), giải pháp nào đẩy đường $AD$ dịch chuyển sang phải?",
            "options": [
              {
                "id": "a",
                "text": "Tăng thuế thu nhập cá nhân"
              },
              {
                "id": "b",
                "text": "Cắt giảm chi tiêu đầu tư công"
              },
              {
                "id": "c",
                "text": "Giảm thuế và mở rộng cung tiền"
              },
              {
                "id": "d",
                "text": "Tăng lãi suất điều hành"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Giảm thuế và mở rộng cung tiền là chính sách kích cầu mở rộng, đẩy $AD$ sang phải."
          },
          {
            "id": "m6_q5",
            "type": "SINGLE_CHOICE",
            "content": "Khi nền kinh tế đang ở trạng thái tăng trưởng nóng ($Y > Y_p$) và lạm phát cao, chính sách phù hợp để ổn định giá là:",
            "options": [
              {
                "id": "a",
                "text": "Kéo đường $AD$ sang trái bằng chính sách tài khóa/tiền tệ thắt chặt"
              },
              {
                "id": "b",
                "text": "Đẩy đường $AD$ sang phải bằng cách tăng chi tiêu công"
              },
              {
                "id": "c",
                "text": "Hạ lãi suất điều hành xuống mức 0%"
              },
              {
                "id": "d",
                "text": "Tăng mạnh trợ cấp tiêu dùng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi $Y > Y_p$, cần chính sách thắt chặt (giảm $G$, tăng $T$, tăng lãi suất) để kéo $AD$ sang trái hạ nhiệt lạm phát."
          },
          {
            "id": "m6_q6",
            "type": "SINGLE_CHOICE",
            "content": "Hiệu ứng nào sau đây KHÔNG nằm trong 3 hiệu ứng giải thích độ dốc xuống của đường Tổng cầu ($AD$)?",
            "options": [
              {
                "id": "a",
                "text": "Hiệu ứng của cải"
              },
              {
                "id": "b",
                "text": "Hiệu ứng lãi suất"
              },
              {
                "id": "c",
                "text": "Hiệu ứng tỷ giá"
              },
              {
                "id": "d",
                "text": "Hiệu ứng tiền lương cứng nhắc"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tiền lương cứng nhắc giải thích độ dốc LÊN của đường Tổng cung ngắn hạn ($SAS$), không phải đường $AD$."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=T8-85cZRI9o",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i07_art",
      "moduleId": "pub_m07",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 7: Thất nghiệp và Lạm phát",
      "summary": "Video Crash Course #7 + Thất nghiệp tự nhiên, CPI, Phương trình Fisher, đường cong Phillips & Ví dụ tính toán.",
      "contentText": "## 1. Thất nghiệp và Thất nghiệp tự nhiên ($u_n$)\n- Lực lượng lao động $L = E + U$ (số người có việc làm + số người thất nghiệp đang tích cực tìm việc).\n- **Tỷ lệ thất nghiệp**: $$u = \\frac{U}{L} \\times 100\\%$$\n- **3 loại thất nghiệp**: Thất nghiệp cọ xát (tìm việc tạm thời), Thất nghiệp cơ cấu (lệch kỹ năng/công nghệ, tiền lương cứng nhắc do lương tối thiểu/công đoàn) và Thất nghiệp chu kỳ (do suy thoái).\n- **Thất nghiệp tự nhiên**: $u_n = u_{\\text{cọ xát}} + u_{\\text{cơ cấu}}$.\n\n## 2. Lạm phát ($\\pi$) và phân loại\n- **Tỷ lệ lạm phát theo Chỉ số giá tiêu dùng (*CPI*)**: $$\\pi_t = \\frac{CPI_t - CPI_{t-1}}{CPI_{t-1}} \\times 100\\%$$\n- **Lạm phát do cầu kéo**: $AD$ tăng nhanh vượt $Y_p$.\n- **Lạm phát do chi phí đẩy (*và Lạm phát đình đốn — Stagflation*)**: $SAS$ dịch trái làm giá tăng đồng thời sản lượng giảm, thất nghiệp tăng.\n\n## 3. Lãi suất và Lạm phát (Phương trình Fisher)\n$$i = r + \\pi \\quad \\Longleftrightarrow \\quad r = i - \\pi$$\nKhi lạm phát bất ngờ tăng cao hơn dự kiến, giá trị thực của khoản nợ giảm → NGƯỜI ĐI VAY lãi suất cố định được lợi, NGƯỜI CHO VAY và người hưởng lương cố định bị thiệt.\n\n> [!EXAMPLE] Ví dụ tính toán có lời giải (Worked Example)\n> Một nền kinh tế có $48$ triệu người có việc làm, $2$ triệu người thất nghiệp; $CPI_{2024} = 120$, $CPI_{2025} = 126$; lãi suất gửi tiết kiệm danh nghĩa $i = 6{,}5\\%$/năm.\n> - Lực lượng lao động $L = 48 + 2 = 50$ triệu người → Tỷ lệ thất nghiệp $u = \\frac{2}{50} \\times 100\\% = 4\\%$.\n> - **Tỷ lệ lạm phát năm 2025**: $\\pi = \\frac{126 - 120}{120} \\times 100\\% = 5\\%$.\n> - **Lãi suất thực người gửi nhận được**: $r = i - \\pi = 6{,}5\\% - 5\\% = 1{,}5\\%$/năm.\n\n## 5. Đường cong Phillips & Góc nhìn Kinh tế số\n- **Ngắn hạn**: Đường cong Phillips dốc xuống — tồn tại sự đánh đổi ngược chiều giữa lạm phát và thất nghiệp.\n- **Dài hạn**: Đường cong Phillips thẳng đứng tại tỷ lệ thất nghiệp tự nhiên $u_n$ — không còn sự đánh đổi.\n- **Tác động của AI & tự động hóa**: Tạo ra thất nghiệp cơ cấu ngắn hạn ở các nghề lặp lại, đòi hỏi tái đào tạo (reskilling) kỹ năng số để hạ tỷ lệ thất nghiệp tự nhiên $u_n$.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Principles of Macroeconomics 3e](https://openstax.org/details/books/principles-macroeconomics-3e) — Chapter 8 (Unemployment) & Chapter 9 (Inflation).\n- CORE Econ 2.0 (Macroeconomics) — Unit 4: Inflation, unemployment, and monetary policy.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i07_fc",
      "moduleId": "pub_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 7: Thất nghiệp, Lạm phát & Phillips (6 thẻ)",
      "summary": "6 thẻ trọng tâm về tỷ lệ thất nghiệp, CPI, Phương trình Fisher, Stagflation và đường Phillips.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "m7_fc1",
            "front": "Phương trình Fisher liên hệ lãi suất danh nghĩa ($i$), lãi suất thực ($r$) và lạm phát ($\\pi$)?",
            "back": "$i = r + \\pi$ hay $r = i - \\pi$."
          },
          {
            "id": "m7_fc2",
            "front": "Lạm phát đình đốn (Stagflation) là gì?",
            "back": "Tình trạng nền kinh tế vừa bị lạm phát cao (giá tăng) vừa bị suy thoái (sản lượng giảm, thất nghiệp tăng), thường do cú sốc cung bất lợi ($SAS$ dịch trái)."
          },
          {
            "id": "m7_fc3",
            "front": "Thất nghiệp tự nhiên ($u_n$) gồm hai thành phần nào?",
            "back": "Thất nghiệp cọ xát (tạm thời khi chuyển việc) + Thất nghiệp cơ cấu (do thay đổi cơ cấu ngành, công nghệ, lương cứng nhắc)."
          },
          {
            "id": "m7_fc4",
            "front": "Đường cong Phillips trong ngắn hạn và dài hạn khác nhau thế nào?",
            "back": "Ngắn hạn: dốc xuống (đánh đổi giữa lạm phát và thất nghiệp). Dài hạn: thẳng đứng tại tỷ lệ thất nghiệp tự nhiên $u_n$."
          },
          {
            "id": "m7_fc5",
            "front": "Khi lạm phát bất ngờ tăng cao hơn dự kiến, ai được lợi và ai bị thiệt?",
            "back": "Người ĐI VAY với lãi suất danh nghĩa cố định được LỢI; người CHO VAY và người hưởng thu nhập danh nghĩa cố định bị THIỆT."
          },
          {
            "id": "m7_fc6",
            "front": "Sinh viên toàn thời gian không tìm việc làm có được tính là người thất nghiệp không?",
            "back": "KHÔNG. Họ nằm NGOÀI lực lượng lao động (chỉ người không có việc VÀ đang tích cực tìm việc mới tính vào số người thất nghiệp $U$)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "pub_macro_000841",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.950Z",
      "updatedAt": "2026-12-24T01:58:52.950Z",
      "id": "pub_i07_final",
      "moduleId": "pub_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (12 câu bao phủ 7 Chương • 20 phút • 60%)",
      "summary": "Phòng thi tính giờ tổng hợp chuẩn cấu trúc thi kết thúc học phần Kinh tế Vĩ mô 000841.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "timeLimitMinutes": 20,
        "shuffleQuestions": true,
        "questions": [
          {
            "id": "mf_1",
            "type": "SINGLE_CHOICE",
            "content": "[C1] Trong các công cụ điều tiết vĩ mô, việc Chính phủ tăng đầu tư công xây dựng hạ tầng số và giảm thuế VAT thuộc:",
            "options": [
              {
                "id": "a",
                "text": "Chính sách tài khóa mở rộng"
              },
              {
                "id": "b",
                "text": "Chính sách tiền tệ mở rộng"
              },
              {
                "id": "c",
                "text": "Chính sách tài khóa thắt chặt"
              },
              {
                "id": "d",
                "text": "Chính sách tiền tệ thắt chặt"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tăng $G$ và giảm $T$ là công cụ của Chính sách Tài khóa mở rộng do Chính phủ điều hành."
          },
          {
            "id": "mf_2",
            "type": "SINGLE_CHOICE",
            "content": "[C2] Một quốc gia có $GDP = 400$ tỷ USD và thu nhập yếu tố ròng từ nước ngoài $NIA = -25$ tỷ USD. $GNP$ của quốc gia này là:",
            "options": [
              {
                "id": "a",
                "text": "375 tỷ USD"
              },
              {
                "id": "b",
                "text": "425 tỷ USD"
              },
              {
                "id": "c",
                "text": "400 tỷ USD"
              },
              {
                "id": "d",
                "text": "350 tỷ USD"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$GNP = GDP + NIA = 400 + (-25) = 375$ tỷ USD."
          },
          {
            "id": "mf_3",
            "type": "SINGLE_CHOICE",
            "content": "[C3] Cho $C_m = 0{,}8$, thuế suất $t = 0{,}25$, khuynh hướng nhập khẩu biên $M_m = 0{,}2$. Số nhân chi tiêu $k$ trong nền kinh tế mở bằng:",
            "options": [
              {
                "id": "a",
                "text": "1,67"
              },
              {
                "id": "b",
                "text": "2,5"
              },
              {
                "id": "c",
                "text": "5,0"
              },
              {
                "id": "d",
                "text": "4,0"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$k = \\frac{1}{1 - 0{,}8(1 - 0{,}25) + 0{,}2} = \\frac{1}{1 - 0{,}6 + 0{,}2} = \\frac{1}{0{,}6} \\approx 1{,}67$."
          },
          {
            "id": "mf_4",
            "type": "SINGLE_CHOICE",
            "content": "[C4] Khi Ngân hàng Trung ương tăng tỷ lệ dự trữ bắt buộc, điều gì xảy ra?",
            "options": [
              {
                "id": "a",
                "text": "Số nhân tiền tăng và cung tiền tăng"
              },
              {
                "id": "b",
                "text": "Số nhân tiền giảm, cung tiền giảm và lãi suất tăng"
              },
              {
                "id": "c",
                "text": "Lãi suất giảm và đầu tư tăng"
              },
              {
                "id": "d",
                "text": "Không ảnh hưởng đến thị trường tiền tệ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tăng $r_b$ làm giảm $k_M$, thu hẹp cung tiền $M_s$ và đẩy lãi suất thị trường lên cao."
          },
          {
            "id": "mf_5",
            "type": "SINGLE_CHOICE",
            "content": "[C5] Tỷ giá danh nghĩa $e = 25.000$ VND/USD, mức giá ở Mỹ $P^* = 100$, mức giá ở Việt Nam $P = 125$. Tỷ giá thực $e_r$ là:",
            "options": [
              {
                "id": "a",
                "text": "20.000"
              },
              {
                "id": "b",
                "text": "25.000"
              },
              {
                "id": "c",
                "text": "31.250"
              },
              {
                "id": "d",
                "text": "18.750"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$e_r = e \\cdot \\frac{P^*}{P} = 25.000 \\times \\frac{100}{125} = 20.000$."
          },
          {
            "id": "mf_6",
            "type": "SINGLE_CHOICE",
            "content": "[C6] Chính sách tài khóa mở rộng (tăng $G$, giảm $T$) làm đường nào dịch chuyển?",
            "options": [
              {
                "id": "a",
                "text": "AD dịch chuyển sang phải"
              },
              {
                "id": "b",
                "text": "AD dịch chuyển sang trái"
              },
              {
                "id": "c",
                "text": "SAS dịch chuyển sang trái"
              },
              {
                "id": "d",
                "text": "LAS dịch chuyển sang trái"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tăng $G$ hoặc giảm $T$ làm tăng tổng cầu $AD$, đẩy đường $AD$ sang phải."
          },
          {
            "id": "mf_7",
            "type": "SINGLE_CHOICE",
            "content": "[C6] Hiện tượng Lạm phát đình đốn (Stagflation) trong ngắn hạn thường bắt nguồn từ:",
            "options": [
              {
                "id": "a",
                "text": "Cú sốc cung bất lợi làm đường $SAS$ dịch chuyển sang trái"
              },
              {
                "id": "b",
                "text": "Cú sốc cầu tích cực làm $AD$ dịch phải"
              },
              {
                "id": "c",
                "text": "Tiến bộ công nghệ làm $LAS$ dịch phải"
              },
              {
                "id": "d",
                "text": "Giảm giá nguyên liệu đầu vào làm $SAS$ dịch phải"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$SAS$ dịch trái làm mức giá chung $P$ tăng đồng thời sản lượng $Y$ giảm và thất nghiệp tăng."
          },
          {
            "id": "mf_8",
            "type": "SINGLE_CHOICE",
            "content": "[C7] Nếu lãi suất danh nghĩa gửi tiết kiệm là $7\\%$/năm và tỷ lệ lạm phát là $4\\%$/năm, lãi suất thực người gửi nhận được là:",
            "options": [
              {
                "id": "a",
                "text": "11%/năm"
              },
              {
                "id": "b",
                "text": "3%/năm"
              },
              {
                "id": "c",
                "text": "-3%/năm"
              },
              {
                "id": "d",
                "text": "28%/năm"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Theo phương trình Fisher: $r = i - \\pi = 7\\% - 4\\% = 3\\%$/năm."
          },
          {
            "id": "mf_9",
            "type": "SINGLE_CHOICE",
            "content": "[C7] Công nhân ngành dệt may mất việc do doanh nghiệp tự động hóa dây chuyền và chưa kịp đào tạo kỹ năng số mới thuộc loại thất nghiệp nào?",
            "options": [
              {
                "id": "a",
                "text": "Thất nghiệp cơ cấu"
              },
              {
                "id": "b",
                "text": "Thất nghiệp cọ xát"
              },
              {
                "id": "c",
                "text": "Thất nghiệp thời vụ"
              },
              {
                "id": "d",
                "text": "Ngoài lực lượng lao động"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sự không khớp về kỹ năng do chuyển dịch cơ cấu/công nghệ tạo ra thất nghiệp cơ cấu."
          },
          {
            "id": "mf_10",
            "type": "SINGLE_CHOICE",
            "content": "[C7] Chỉ số giá tiêu dùng $CPI$ năm trước là $120$, năm nay là $126$. Tỷ lệ lạm phát năm nay là:",
            "options": [
              {
                "id": "a",
                "text": "4,76%"
              },
              {
                "id": "b",
                "text": "5%"
              },
              {
                "id": "c",
                "text": "6%"
              },
              {
                "id": "d",
                "text": "26%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$\\pi = \\frac{126 - 120}{120} \\times 100\\% = 5\\%$."
          },
          {
            "id": "mf_11",
            "type": "SINGLE_CHOICE",
            "content": "[C7] Khi lạm phát bất ngờ tăng cao hơn dự kiến, nhóm đối tượng nào sau đây được HƯỞNG LỢI?",
            "options": [
              {
                "id": "a",
                "text": "Người đi vay với lãi suất danh nghĩa cố định"
              },
              {
                "id": "b",
                "text": "Người cho vay với lãi suất danh nghĩa cố định"
              },
              {
                "id": "c",
                "text": "Người hưởng lương hưu cố định"
              },
              {
                "id": "d",
                "text": "Người giữ nhiều tiền mặt"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lạm phát cao làm giảm giá trị thực của khoản nợ phải trả, nên người đi vay lãi suất cố định được lợi."
          },
          {
            "id": "mf_12",
            "type": "SINGLE_CHOICE",
            "content": "[C7] Trong dài hạn, đường cong Phillips có hình dạng:",
            "options": [
              {
                "id": "a",
                "text": "Dốc xuống"
              },
              {
                "id": "b",
                "text": "Dốc lên"
              },
              {
                "id": "c",
                "text": "Thẳng đứng tại tỷ lệ thất nghiệp tự nhiên $u_n$"
              },
              {
                "id": "d",
                "text": "Nằm ngang tại lạm phát 0%"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Trong dài hạn, thất nghiệp luôn quay về mức tự nhiên $u_n$ bất kể tỷ lệ lạm phát."
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 2
    }
  ],
  "announcements": [
    {
      "id": "pub_ann_macro_1",
      "classId": "pub_macro_000841",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Kinh tế Vĩ mô (000841) — Chuẩn Deep OER v2.0",
      "content": "Khóa học được biên soạn chuẩn VNEconomics LMS v2.0 (3 Tín chỉ • 7 Chương • Ngành Kinh tế số), tích hợp 7 video YouTube học thuật, ví dụ tính toán có lời giải, giáo trình Mở OpenStax/CORE Econ/MIT OCW, 42 Flashcards, 7 phòng thi Quiz tính giờ và 2 Bài tập Rubric 6 tiêu chí.\n• Điều kiện cấp Chứng nhận hoàn thành (PDF + QR): Hoàn thành tối thiểu 80% hoạt động và đạt điểm tổng kết ≥ 4.0/10.",
      "isPinned": true,
      "createdAt": "2026-12-24T01:58:52.950Z"
    }
  ]
}
MACRO_SEED_JSON;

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
