<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Kinh tế Vĩ mô (000841)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/macroEconomicsLmsSeed.ts (8 modules, 35 published items).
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
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['pub_i07_quiz']);
            if ($v2Chk->fetchColumn()) {
                // Lời giải cũ chỉ sai phương án: chỉ thay câu đó, giữ nguyên phần giảng viên đã sửa
                $old = 'Phương án B nêu một sự kiện';
                $fixChk = $pdo->prepare('SELECT config_json FROM lms_items WHERE id = ? AND config_json LIKE ?');
                $fixChk->execute(['pub_i01_quiz', "%$old%"]);
                $cfg = $fixChk->fetchColumn();
                if (is_string($cfg)) {
                    $pdo->prepare('UPDATE lms_items SET config_json = ?, updated_at = ? WHERE id = ?')
                        ->execute([str_replace($old, 'Nhận định này nêu một sự kiện', $cfg), $now, 'pub_i01_quiz']);
                }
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
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 000841 • 3 Tín chỉ • 7 Chương). Tích hợp bài giảng chi tiết & ví dụ tính toán có lời giải KaTeX, 7 video YouTube học thuật (MRU & Crash Course), giáo trình mở OpenStax / CORE Econ / MIT OCW, 42 Flashcards, 8 bài Quiz phòng thi tính giờ và 2 Bài tập Rubric 6 tiêu chí.",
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
          "activity": "Video + Bài giảng sâu + Flashcards + Quiz C1"
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Đo lường Sản lượng Quốc gia",
          "activity": "Video MRU + Ví dụ GDP/GNP + Flashcards + Quiz C2"
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Tổng chi tiêu và Mô hình Số nhân",
          "activity": "Video + Số nhân Keynes + Flashcards + Quiz C3 + Bài tập 1 (20%)"
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Thị trường Tiền tệ và Chính sách Tiền tệ",
          "activity": "Video + NHTW & IS-LM + Flashcards + Quiz C4"
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Thị trường Ngoại hối & Cán cân Thanh toán",
          "activity": "Video + Tỷ giá & BOP + Flashcards + Quiz C5"
        },
        {
          "week": "Tuần 6 (35g)",
          "topic": "Chương 6: Tổng cung, Tổng cầu và Cân bằng Vĩ mô",
          "activity": "Video MRU + AS-AD + 6 Flashcards + Bài tập Giữa kỳ (20%) + Quiz C6"
        },
        {
          "week": "Tuần 7 (40g)",
          "topic": "Chương 7: Thất nghiệp và Lạm phát",
          "activity": "Video + Phillips & Fisher + Flashcards + Quiz C7 + Đề Cuối kỳ (15 câu • 60%)"
        }
      ],
      "capstoneScenario": {
        "title": "Hồ sơ theo dõi 1 nền kinh tế thực tế: Việt Nam 2024–2026",
        "description": "Xuyên suốt 7 chương, bạn đóng vai chuyên viên phân tích vĩ mô theo dõi sát số liệu GDP, lạm phát, lãi suất, tỷ giá và việc làm của Việt Nam trong kỷ nguyên kinh tế số.",
        "deliverables": [
          "Báo cáo phân rã GDP & Số nhân tài khóa (C2–C3)",
          "Phân tích cú sốc AS–AD & Phối hợp chính sách (C4–C6)",
          "Đề tổng hợp Cuối kỳ 15 câu bao phủ 7 chương (≥ 60%)"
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
      "contentText": "## 1. Cấu trúc học phần Kinh tế Vĩ mô (Mã HP: 000841 — 3 Tín chỉ)\n- 7 Chương xuyên suốt từ đo lường GDP, mô hình số nhân Keynes, thị trường tiền tệ – ngoại hối, mô hình tổng cung – tổng cầu ($AS - AD$) đến lạm phát & thất nghiệp.\n- Toàn bộ nội dung được biên soạn chuẩn VNEconomics LMS v2.2, đối chiếu trực tiếp với các giáo trình Mở uy tín nhất thế giới: OpenStax Principles of Macroeconomics 3e (Rice University, CC-BY 4.0), CORE Econ 2.0 và MIT OpenCourseWare 14.02.\n\n## 2. Vòng lặp tự học 4 bước ở mỗi chương\n- **Bước 1**: Xem Video bài giảng học thuật nhúng sẵn đầu mỗi chương (bật phụ đề Việt/Anh nếu cần) và đọc kỹ Bài giảng + Ví dụ tính toán có lời giải.\n- **Bước 2**: Lật trọn bộ 6 Flashcards mỗi chương để ghi nhớ chủ động công thức & bẫy trắc nghiệm.\n- **Bước 3**: Vào Phòng thi tính giờ làm Quiz cuối chương (chấm ngay, câu sai tự lưu vào Sổ câu sai để ôn lại).\n- **Bước 4**: Nộp 2 Bài tập vận dụng gắn với Dự án theo dõi kinh tế Việt Nam 2024–2026 theo bảng Rubric 6 tiêu chí.\n\n## 3. Trọng số điểm & Điều kiện Chứng nhận\n- **Quá trình (*Hoàn thành học liệu*)**: 20% | Bài tập vận dụng: 20% | Quiz & Ôn thi cuối kỳ: 60%.\n- Đạt ≥ 80% tiến độ và điểm tổng kết ≥ 4.0/10 để mở khóa Chứng nhận hoàn thành (PDF + QR xác thực).",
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
      "title": "Bài 1.1: Nền kinh tế nhìn từ trên cao",
      "summary": "Phân biệt vi mô và vĩ mô, thực chứng và chuẩn tắc, nắm bốn mục tiêu kinh tế vĩ mô.",
      "contentText": "> Câu hỏi của bài: **tin tức nói GDP tăng, lạm phát tăng, tỷ giá tăng. Những con số đó liên quan gì đến công việc và ví tiền của bạn?**\n\nHọc xong bài này, bạn xác định được một vấn đề thuộc vi mô hay vĩ mô và đọc được bốn mục tiêu mà mọi chính phủ theo đuổi *(CLO1, CLO4)*.\n\n## 1. Vấn đề của kinh tế học\n\nNguồn lực thì có hạn, nhu cầu thì vô hạn. Vì vậy mọi nền kinh tế phải trả lời ba câu hỏi: sản xuất **cái gì**, sản xuất **như thế nào** và sản xuất **cho ai**. Khi chọn một phương án, ta phải bỏ phương án tốt nhất còn lại. Giá trị bị bỏ đó gọi là **chi phí cơ hội**.\n\nỞ cấp quốc gia cũng vậy. Ngân sách dành cho đường cao tốc thì không còn dành cho bệnh viện.\n\n## 2. Vi mô và vĩ mô khác nhau ở đâu?\n\n- **Kinh tế vi mô** nghiên cứu quyết định của từng hộ gia đình, doanh nghiệp và từng thị trường.\n- **Kinh tế vĩ mô** nghiên cứu cả nền kinh tế qua các con số tổng hợp: sản lượng, việc làm, mức giá chung, lãi suất, tỷ giá.\n\n| Câu hỏi | Vi mô | Vĩ mô |\n| :--- | :--- | :--- |\n| Về giá | Vì sao giá cà phê tăng? | Vì sao mức giá chung tăng? |\n| Về việc làm | Quán nên thuê thêm người không? | Vì sao cả nước thiếu việc làm? |\n| Về sản lượng | Nhà máy sản xuất bao nhiêu? | GDP tăng bao nhiêu? |\n\nHai cấp độ có thể cho kết quả trái ngược. Một gia đình tiết kiệm nhiều hơn sẽ khá lên. Nhưng nếu **mọi** gia đình cùng cắt giảm chi tiêu, cửa hàng ế, doanh nghiệp giảm việc làm và thu nhập chung có thể giảm. Đúng với từng người chưa chắc đúng với cả nền kinh tế.\n\n> [!EXAMPLE] Ví dụ 1: Đọc bản tin và xếp loại\n> Một bản tin có bốn câu.\n> **(1) \"Giá thịt heo tăng do nguồn cung giảm\":** vi mô, vì nói về một thị trường.\n> **(2) \"Chỉ số giá tiêu dùng bình quân tăng 3,31%\":** vĩ mô, vì là mức giá của cả giỏ hàng hóa.\n> **(3) \"Một sàn thương mại điện tử tăng phí bán hàng\":** vi mô.\n> **(4) \"Tín dụng toàn nền kinh tế tăng 17,65%\":** vĩ mô.\n> **Mẹo nhận biết:** hãy hỏi con số này được đo cho một chủ thể, một thị trường hay cho toàn nền kinh tế.\n\n## 3. Thực chứng và chuẩn tắc\n\n- **Phát biểu thực chứng** mô tả sự việc và kiểm chứng được bằng số liệu, dù kết quả có thể sai.\n- **Phát biểu chuẩn tắc** nêu quan điểm \"nên\" hay \"không nên\", phụ thuộc vào giá trị của người nói.\n\n\"Khi lãi suất giảm, tín dụng thường tăng\" là thực chứng. \"Ngân hàng Nhà nước nên giảm lãi suất\" là chuẩn tắc. Một bài phân tích tốt cần tách bạch hai phần: dữ liệu nói gì, và người viết đề nghị gì.\n\n## 4. Bốn mục tiêu của kinh tế vĩ mô\n\n1. **Sản lượng cao và tăng trưởng bền vững.**\n2. **Việc làm cao**, thất nghiệp gần mức tự nhiên.\n3. **Giá cả ổn định**, lạm phát thấp và dự đoán được.\n4. **Kinh tế đối ngoại ổn định**, thể hiện qua tỷ giá và cán cân thanh toán.\n\nCác mục tiêu không phải lúc nào cũng cùng chiều. Kích thích tăng trưởng quá mạnh có thể làm lạm phát tăng. Vì vậy chính sách vĩ mô là nghệ thuật đánh đổi.\n\n> [!TIP] Góc nhìn Việt Nam: bốn mục tiêu của năm 2025 bằng số\n> Theo Cục Thống kê, năm 2025 GDP tăng 8,02%, tỷ lệ thất nghiệp trong độ tuổi lao động là 2,22%, chỉ số giá tiêu dùng bình quân tăng 3,31% và cán cân thương mại hàng hóa thặng dư 20,03 tỷ USD.\n> Bạn vừa đọc xong bốn mục tiêu trong một câu. Suốt môn học, ta sẽ lần lượt mở từng con số ra xem nó được đo thế nào và chịu tác động của điều gì.\n> Nguồn: [Cục Thống kê, báo cáo kinh tế – xã hội năm 2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).\n\n## Tự kiểm tra trước khi sang bài sau\n\nPhát biểu \"Lương tối thiểu vùng I hiện nay là quá thấp\" thuộc loại nào? Hãy viết lại thành phát biểu thực chứng.\n\n*Đáp án: chuẩn tắc, vì \"quá thấp\" là đánh giá. Có thể viết lại: \"Lương tối thiểu vùng I thấp hơn chi tiêu bình quân của một người sống ở TP.HCM\", vì câu này kiểm chứng được.*",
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
      "id": "pub_i01_art2",
      "moduleId": "pub_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Chu kỳ kinh doanh và bộ công cụ điều tiết",
      "summary": "Nhận diện bốn pha của chu kỳ, sản lượng tiềm năng và phân biệt chính sách tài khóa với tiền tệ.",
      "contentText": "> Câu hỏi của bài: **vì sao nền kinh tế lúc nóng lúc lạnh, và ai cầm tay lái?**\n\nHọc xong bài này, bạn mô tả được chu kỳ kinh doanh, tính được khoảng cách sản lượng và biết mỗi công cụ chính sách do cơ quan nào điều hành *(CLO1, CLO3, CLO5)*.\n\n## 1. Sản lượng tiềm năng và chu kỳ kinh doanh\n\n**Sản lượng tiềm năng** ($Y_p$) là mức sản lượng nền kinh tế duy trì được khi dùng hết nguồn lực ở mức bình thường. Đây **không** phải mức tối đa tuyệt đối. Giống như chạy bộ, bạn có thể chạy nước rút nhanh hơn, nhưng không giữ được lâu.\n\nSản lượng thực tế dao động quanh mức tiềm năng, tạo thành **chu kỳ kinh doanh** gồm bốn pha:\n\n| Pha | Sản lượng | Việc làm | Giá cả |\n| :--- | :--- | :--- | :--- |\n| Mở rộng | Tăng | Tăng | Có xu hướng tăng nhanh dần |\n| Đỉnh | Cao nhất | Khan hiếm lao động | Áp lực lớn |\n| Suy thoái | Giảm | Sa thải tăng | Tăng chậm lại |\n| Đáy | Thấp nhất | Thất nghiệp cao | Yếu |\n\n**Khoảng cách sản lượng** cho biết nền kinh tế nóng hay lạnh:\n\n$$\\text{Khoảng cách sản lượng} = \\frac{Y - Y_p}{Y_p} \\times 100\\%$$\n\n> [!EXAMPLE] Ví dụ 1: Nền kinh tế này nóng hay lạnh?\n> Sản lượng tiềm năng năm nay là 500 tỷ USD. Sản lượng thực tế là 485 tỷ USD.\n> **Tính:** $(485 - 500)/500 \\times 100\\% = -3\\%$.\n> **Đọc kết quả:** nền kinh tế hoạt động thấp hơn khả năng 3%, có máy móc và lao động nhàn rỗi.\n> **Nếu năm sau** $Y = 530$ và $Y_p = 520$**:** khoảng cách là $+1{,}9\\%$. Nền kinh tế hoạt động quá sức, áp lực giá tăng.\n> **Lưu ý:** sản lượng tiềm năng không quan sát trực tiếp được, chỉ ước lượng. Các tổ chức khác nhau có thể đưa ra con số khác nhau.\n\n**Đừng nhầm** tăng trưởng chậm lại với suy thoái. Tăng trưởng giảm từ 8% xuống 5% nghĩa là sản lượng **vẫn tăng**, chỉ tăng chậm hơn.\n\n## 2. Bốn nhóm công cụ\n\n| Chính sách | Công cụ | Cơ quan ở Việt Nam |\n| :--- | :--- | :--- |\n| Tài khóa | Chi tiêu chính phủ, thuế | Quốc hội quyết định, Chính phủ điều hành |\n| Tiền tệ | Lãi suất điều hành, thị trường mở, dự trữ bắt buộc | Ngân hàng Nhà nước |\n| Ngoại thương | Thuế quan, hiệp định, tỷ giá | Chính phủ, Bộ Công Thương, Ngân hàng Nhà nước |\n| Thu nhập | Lương tối thiểu, trợ cấp | Chính phủ |\n\nMỗi chính sách có hai chiều. **Mở rộng** khi nền kinh tế lạnh: tăng chi, giảm thuế, giảm lãi suất. **Thu hẹp** khi nền kinh tế nóng: làm ngược lại.\n\n> [!EXAMPLE] Ví dụ 2: Chọn công cụ cho đúng bệnh\n> Tình huống: xuất khẩu giảm mạnh, nhiều nhà máy cắt ca, khoảng cách sản lượng là −4%, lạm phát 2%.\n> **Bước 1, chẩn đoán:** sản lượng dưới tiềm năng, lạm phát thấp, vậy nền kinh tế thiếu cầu.\n> **Bước 2, hướng chính sách:** mở rộng.\n> **Bước 3, công cụ:** Chính phủ đẩy nhanh đầu tư công, giảm thuế. Ngân hàng Nhà nước giảm lãi suất.\n> **Bước 4, kiểm tra tác dụng phụ:** bội chi ngân sách tăng, tỷ giá có thể chịu áp lực.\n> **Nếu lạm phát là 8%:** cùng là sản lượng thấp nhưng lạm phát cao, kích cầu sẽ làm giá tăng thêm. Trường hợp khó này được phân tích ở Chương 6.\n\n## 3. Doanh nghiệp dùng kinh tế vĩ mô để làm gì?\n\nBạn không cần dự báo GDP chính xác. Bạn cần biết môi trường đang đổi theo hướng nào để điều chỉnh:\n\n- **Lãi suất tăng:** chi phí vay tăng, khách mua trả góp giảm. Nên giảm tồn kho và nợ vay ngắn hạn.\n- **Tỷ giá tăng:** hàng nhập đắt lên. Cửa hàng bán hàng nhập khẩu nên xem lại giá và nguồn hàng.\n- **Thu nhập tăng:** hàng không thiết yếu và dịch vụ hưởng lợi trước.\n\nTrong kinh tế số, dữ liệu bán hàng theo ngày giúp doanh nghiệp thấy sức mua đổi chiều sớm hơn nhiều so với số liệu thống kê theo quý. Nhưng dữ liệu của một cửa hàng không đại diện cho cả nền kinh tế.\n\n## 4. Phương pháp nghiên cứu và sự trung thực với số liệu\n\nKinh tế vĩ mô dùng **mô hình** để đơn giản hóa, rồi dùng số liệu để kiểm chứng. Hai điều cần nhớ khi trích số liệu:\n\n- Ghi rõ **nguồn, thời điểm, đơn vị**, và là số ước tính hay số chính thức. Số GDP thường được điều chỉnh lại sau công bố lần đầu.\n- Không chọn khoảng thời gian chỉ để có con số đẹp. So sánh quý này với một quý tệ bất thường sẽ cho tốc độ tăng rất cao nhưng gây hiểu nhầm.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm cơ quan điều hành.** Lãi suất và dự trữ bắt buộc thuộc Ngân hàng Nhà nước. Thuế và đầu tư công thuộc chính sách tài khóa.\n> **Coi sản lượng tiềm năng là mức cao nhất có thể đạt.** Sản lượng thực tế có thể vượt tiềm năng trong thời gian ngắn.\n> **Cho rằng phát biểu thực chứng là phát biểu đúng.** \"GDP Việt Nam năm 2025 giảm 2%\" là thực chứng, nhưng sai.\n\n## Tự kiểm tra cuối chương\n\nChính phủ tăng chi đầu tư công cùng lúc Ngân hàng Nhà nước tăng lãi suất. Hai chính sách này cùng chiều hay ngược chiều?\n\n*Đáp án: ngược chiều. Tăng chi là tài khóa mở rộng, tăng lãi suất là tiền tệ thu hẹp.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Macroeconomics 3e](https://openstax.org/details/books/principles-macroeconomics-3e), chương 1 và chương 6.",
      "config": {},
      "estimatedMinutes": 20,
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
      "id": "pub_i01_quiz",
      "moduleId": "pub_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Khung phân tích Vĩ mô (8 câu • 14 phút)",
      "summary": "Phòng thi tính giờ kiểm tra CLO1 & CLO5 (Nhận biết, Thông hiểu, Vận dụng).",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 14,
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
                "id": "c",
                "text": "Hành vi tối đa hóa lợi ích của hộ gia đình khi mua thực phẩm"
              },
              {
                "id": "b",
                "text": "Tỷ lệ lạm phát và tốc độ tăng trưởng GDP của Việt Nam năm 2026"
              },
              {
                "id": "d",
                "text": "Chi phí biên của một xưởng sản xuất giày"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Lạm phát và tăng trưởng GDP là các biến số tổng hợp của toàn bộ nền kinh tế (Kinh tế học Vĩ mô).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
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
                "id": "c",
                "text": "Đồng nhất thức kế toán"
              },
              {
                "id": "d",
                "text": "Quy luật cung cầu vi mô"
              },
              {
                "id": "b",
                "text": "Kinh tế học chuẩn tắc"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phát biểu chứa khuyến nghị giá trị (\"nên...\") thuộc Kinh tế học chuẩn tắc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "m1_q3",
            "type": "SINGLE_CHOICE",
            "content": "Hai công cụ chủ yếu của Chính sách Tài khóa là:",
            "options": [
              {
                "id": "d",
                "text": "Nghiệp vụ thị trường mở và cung tiền"
              },
              {
                "id": "b",
                "text": "Chi tiêu chính phủ ($G$) và Thuế ($T$)"
              },
              {
                "id": "a",
                "text": "Tỷ lệ dự trữ bắt buộc và lãi suất chiết khấu"
              },
              {
                "id": "c",
                "text": "Tỷ giá hối đoái và hạn ngạch nhập khẩu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chính sách tài khóa do Chính phủ thực hiện thông qua ngân sách: chi tiêu công ($G$) và thuế ($T$).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "m1_q4",
            "type": "SINGLE_CHOICE",
            "content": "Trong chu kỳ kinh doanh, giai đoạn sản lượng thực tế sụt giảm kéo dài đi kèm thất nghiệp gia tăng được gọi là:",
            "options": [
              {
                "id": "c",
                "text": "Pha suy thoái (Recession)"
              },
              {
                "id": "a",
                "text": "Pha mở rộng (Expansion)"
              },
              {
                "id": "b",
                "text": "Pha đỉnh (Peak)"
              },
              {
                "id": "d",
                "text": "Tăng trưởng dài hạn"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Suy thoái (Recession) là pha thu hẹp hoạt động kinh tế, sản lượng giảm và thất nghiệp tăng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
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
                "id": "c",
                "text": "Ngân hàng Trung ương nên giữ lãi suất thấp hơn nữa trong năm tới"
              },
              {
                "id": "b",
                "text": "Tỷ lệ lạm phát bình quân của Việt Nam năm 2024 nằm dưới mục tiêu 4,5%"
              },
              {
                "id": "d",
                "text": "Thuế thu nhập cá nhân hiện nay là quá bất công"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nhận định này nêu một sự kiện định lượng có thể kiểm chứng đúng/sai bằng số liệu thống kê (Thực chứng).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "m1_q6",
            "type": "FILL_IN_BLANK",
            "content": "Tác giả của giáo trình Kinh tế học Vĩ mô bắt buộc trong Đề cương 000841 là N. Gregory ___.",
            "sampleAnswer": "Mankiw",
            "explanation": "Giáo trình chính là N. Gregory Mankiw (2022), Kinh tế học Vĩ mô, NXB Hồng Đức.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "m1_q7",
            "type": "SINGLE_CHOICE",
            "content": "Sản lượng thực tế là 570 tỷ USD, sản lượng tiềm năng là 600 tỷ USD, lạm phát 2%. Đánh giá và hướng chính sách phù hợp là:",
            "options": [
              {
                "id": "d",
                "text": "Khoảng cách sản lượng −5%, nên tăng lãi suất"
              },
              {
                "id": "a",
                "text": "Khoảng cách sản lượng −5%, nên dùng chính sách mở rộng"
              },
              {
                "id": "c",
                "text": "Khoảng cách sản lượng −30%, nên dùng chính sách mở rộng"
              },
              {
                "id": "b",
                "text": "Khoảng cách sản lượng +5%, nên dùng chính sách thu hẹp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "(570 − 600)/600 = −5%. Sản lượng dưới tiềm năng và lạm phát thấp cho thấy thiếu cầu, phù hợp với chính sách mở rộng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "m1_q8",
            "type": "SINGLE_CHOICE",
            "content": "Một bài đăng viết \"Kinh tế bùng nổ, doanh thu ngành tăng 300%\" dựa trên so sánh tháng này với tháng cả ngành phải đóng cửa. Vấn đề chính của bài đăng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chọn mốc so sánh bất thường nên tốc độ tăng gây hiểu nhầm"
              },
              {
                "id": "c",
                "text": "Doanh thu ngành là số liệu vi mô nên không được công bố"
              },
              {
                "id": "b",
                "text": "Tốc độ tăng không bao giờ được vượt 100%"
              },
              {
                "id": "d",
                "text": "Bài viết dùng phát biểu chuẩn tắc"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Số có thể đúng nhưng mốc so sánh quá thấp khiến người đọc hiểu sai. Cách trung thực là so với cùng kỳ của một năm bình thường và nói rõ bối cảnh.",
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
      "title": "Bài 2.1: GDP đếm cái gì và bỏ qua cái gì?",
      "summary": "Hiểu sơ đồ chu chuyển, định nghĩa GDP và ba cách tính.",
      "contentText": "> Câu hỏi của bài: **bán lại chiếc điện thoại cũ có làm GDP tăng không? Còn tự nấu cơm ở nhà?**\n\nHọc xong bài này, bạn quyết định được một khoản chi có được tính vào GDP hay không và tính GDP theo ba phương pháp *(CLO1)*.\n\n## 1. Sơ đồ chu chuyển\n\nHộ gia đình cung cấp lao động, vốn, đất đai cho doanh nghiệp và nhận thu nhập. Doanh nghiệp bán hàng hóa, dịch vụ cho hộ gia đình và nhận tiền chi tiêu. Tiền chi ra của người này là thu nhập của người kia.\n\nVì thế ta có thể đo cùng một nền kinh tế theo ba phía: **chi tiêu**, **thu nhập** và **sản xuất**. Về nguyên tắc, ba cách cho cùng một kết quả.\n\nCó những khoản chảy ra khỏi vòng (tiết kiệm, thuế, nhập khẩu) và những khoản chảy vào (đầu tư, chi tiêu chính phủ, xuất khẩu). Hai nhóm này sẽ quyết định sản lượng ở Chương 3.\n\n## 2. Định nghĩa GDP\n\n**Tổng sản phẩm trong nước** (GDP) là giá trị thị trường của toàn bộ hàng hóa và dịch vụ **cuối cùng**, được **sản xuất** trong **phạm vi lãnh thổ** một nước, trong một **thời kỳ**.\n\nMỗi từ đậm loại bỏ một nhóm:\n\n| Từ khóa | Loại ra | Ví dụ |\n| :--- | :--- | :--- |\n| Cuối cùng | Hàng trung gian | Bột mì bán cho tiệm bánh |\n| Sản xuất trong kỳ | Hàng cũ, giao dịch tài chính | Điện thoại cũ, mua cổ phiếu |\n| Lãnh thổ | Sản xuất ở nước ngoài | Người Việt làm việc tại Nhật |\n| Giá trị thị trường | Việc không qua mua bán | Tự nấu cơm, trông con |\n\nTiền hoa hồng cho cửa hàng thu mua điện thoại cũ thì **có** tính, vì đó là dịch vụ mới được tạo ra trong năm.\n\n**Chi chuyển nhượng** như lương hưu, trợ cấp cũng không tính, vì Nhà nước chi mà không nhận lại hàng hóa hay dịch vụ nào.\n\n## 3. Ba phương pháp tính\n\n**Phương pháp chi tiêu:**\n\n$$GDP = C + I + G + X - M$$\n\n- $C$: chi tiêu của hộ gia đình.\n- $I$: đầu tư, gồm máy móc, nhà xưởng, **nhà ở mới** và thay đổi hàng tồn kho. Mua cổ phiếu không phải là đầu tư theo nghĩa này.\n- $G$: chính phủ mua hàng hóa, dịch vụ.\n- $X - M$: xuất khẩu ròng. Trừ nhập khẩu vì hàng nhập đã nằm trong $C$, $I$, $G$ nhưng không sản xuất trong nước.\n\n**Phương pháp thu nhập:** cộng tiền lương, tiền thuê, tiền lãi, lợi nhuận, khấu hao và thuế gián thu.\n\n**Phương pháp giá trị gia tăng:** cộng phần giá trị tăng thêm ở từng khâu.\n\n> [!EXAMPLE] Ví dụ 1: Ổ bánh mì đi qua ba khâu\n> Nông dân bán lúa mì 5 nghìn đồng cho nhà máy. Nhà máy bán bột 9 nghìn cho tiệm bánh. Tiệm bán ổ bánh 20 nghìn cho khách.\n> **Giá trị gia tăng:** nông dân 5, nhà máy $9 - 5 = 4$, tiệm bánh $20 - 9 = 11$.\n> **Tổng:** $5 + 4 + 11 = 20$ nghìn đồng, đúng bằng giá hàng cuối cùng.\n> **Nếu cộng mọi doanh thu:** $5 + 9 + 20 = 34$, bị tính trùng 14 nghìn đồng.\n\n> [!EXAMPLE] Ví dụ 2: Tính GDP theo chi tiêu\n> Số liệu một nước (tỷ USD): tiêu dùng 600, đầu tư 200, chính phủ mua hàng hóa dịch vụ 150, trợ cấp 40, xuất khẩu 300, nhập khẩu 280.\n> **Bước 1, loại khoản không tính:** trợ cấp 40 là chi chuyển nhượng, bỏ ra.\n> **Bước 2, tính:** $600 + 200 + 150 + 300 - 280 = 970$ tỷ USD.\n> **Lỗi thường gặp:** cộng cả 40 vào chi tiêu chính phủ, ra 1.010.\n\n## 4. GDP không đo được gì?\n\n- **Việc không trả tiền**: nội trợ, tình nguyện.\n- **Kinh tế ngầm** không khai báo.\n- **Dịch vụ số miễn phí**: bản đồ, tìm kiếm, mạng xã hội. Người dùng hưởng lợi nhiều nhưng không trả tiền trực tiếp, nên GDP chỉ ghi nhận phần quảng cáo.\n- **Tác hại môi trường và phân phối thu nhập.** Dọn dẹp ô nhiễm làm GDP tăng, dù cuộc sống không tốt lên.\n\nGDP vẫn rất hữu ích, miễn là ta nhớ nó đo **sản xuất**, không đo hạnh phúc.\n\n## Tự kiểm tra trước khi sang bài sau\n\nKhoản nào tính vào GDP Việt Nam năm nay: (a) mua căn hộ xây năm 2015, (b) phí môi giới căn hộ đó, (c) mua cổ phiếu, (d) nhà máy Hàn Quốc tại Bắc Ninh sản xuất điện thoại?\n\n*Đáp án: (b) và (d). Căn hộ cũ đã tính vào năm xây, cổ phiếu là chuyển quyền sở hữu tài chính.*",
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
      "id": "pub_i02_art2",
      "moduleId": "pub_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Tăng trưởng thật hay chỉ là giá tăng?",
      "summary": "Tách GDP thực khỏi GDP danh nghĩa, phân biệt GDP với GNP và dùng các đồng nhất thức.",
      "contentText": "> Câu hỏi của bài: **GDP tính theo giá hiện hành tăng 12%, vì sao báo chí chỉ nói tăng trưởng 8%?**\n\nHọc xong bài này, bạn tính được tăng trưởng thực, chỉ số giảm phát, chuyển đổi giữa GDP và GNP, và dùng đồng nhất thức để hiểu cán cân thương mại *(CLO1, CLO2, CLO4)*.\n\n## 1. GDP danh nghĩa và GDP thực\n\n- **GDP danh nghĩa** tính theo giá của năm đó.\n- **GDP thực** tính theo giá của một **năm gốc** cố định, nên chỉ thay đổi khi sản lượng thay đổi.\n\n$$D_{GDP} = \\frac{GDP_{\\text{danh nghĩa}}}{GDP_{\\text{thực}}} \\times 100 \\qquad g = \\frac{GDP_{r,t} - GDP_{r,t-1}}{GDP_{r,t-1}} \\times 100\\%$$\n\n**Chỉ số giảm phát** $D_{GDP}$ đo mức giá chung của mọi thứ sản xuất trong nước. Tăng trưởng kinh tế $g$ luôn tính bằng GDP **thực**.\n\n> [!EXAMPLE] Ví dụ 1: Nền kinh tế có hai sản phẩm\n> Năm gốc: 100 tấn gạo giá 10 và 20 điện thoại giá 50. Năm sau: 105 tấn gạo giá 12 và 24 điện thoại giá 48.\n> **GDP năm gốc:** $100 \\times 10 + 20 \\times 50 = 2\\,000$.\n> **GDP danh nghĩa năm sau:** $105 \\times 12 + 24 \\times 48 = 1\\,260 + 1\\,152 = 2\\,412$, tăng 20,6%.\n> **GDP thực năm sau:** $105 \\times 10 + 24 \\times 50 = 2\\,250$, tăng 12,5%.\n> **Chỉ số giảm phát:** $2\\,412/2\\,250 \\times 100 = 107{,}2$, giá chung tăng 7,2%.\n> **Kiểm tra:** $1{,}125 \\times 1{,}072 \\approx 1{,}206$, khớp với mức tăng danh nghĩa.\n\n## 2. GDP và GNP\n\n$$GNP = GDP + NIA$$\n\n$NIA$ là thu nhập yếu tố **ròng** từ nước ngoài: phần công dân nước ta kiếm được ở nước ngoài trừ phần người nước ngoài kiếm được ở nước ta. GDP xét theo **lãnh thổ**, GNP (còn gọi là GNI) xét theo **quốc tịch của người sở hữu yếu tố sản xuất**.\n\nNước nhận nhiều đầu tư nước ngoài thường có GNP nhỏ hơn GDP, vì một phần lợi nhuận thuộc về nhà đầu tư nước ngoài. Vì vậy khi bàn về thu nhập của người dân, GNP cho hình ảnh sát hơn.\n\nTừ GNP có thể đi tiếp đến các chỉ tiêu khác:\n\n- $NNP = GNP -$ khấu hao.\n- $NI = NNP -$ thuế gián thu.\n- **Thu nhập khả dụng** là phần hộ gia đình thực sự được tiêu hoặc tiết kiệm, sau thuế trực thu và cộng trợ cấp.\n\nVới $GDP = 970$, $NIA = -50$, khấu hao 100, thuế gián thu 70 (tỷ USD), ta có $GNP = 920$, $NNP = 820$, $NI = 750$.\n\n## 3. So sánh giữa các nước\n\nChia GDP cho dân số ta được **GDP bình quân đầu người**. Khi so sánh giữa các nước, cần chú ý giá cả khác nhau: 5 USD ở Việt Nam mua được nhiều hơn ở Mỹ. Vì vậy người ta dùng thêm GDP theo **ngang giá sức mua**.\n\n> [!TIP] Góc nhìn Việt Nam: quy mô kinh tế 2025\n> Theo Cục Thống kê, GDP năm 2025 theo giá hiện hành ước đạt 12.847,6 nghìn tỷ đồng, tương đương 514 tỷ USD. GDP bình quân đầu người khoảng 125,5 triệu đồng, tương đương 5.026 USD. Tốc độ tăng 8,02% là tính theo giá so sánh, tức GDP thực.\n> Hãy cẩn thận khi đọc 125,5 triệu đồng: đây là **giá trị sản xuất** chia đều, không phải thu nhập trung bình mỗi người cầm về.\n> Nguồn: [Cục Thống kê, báo cáo năm 2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).\n\n## 4. Đồng nhất thức vĩ mô\n\nTừ $Y = C + I + G + X - M$ và $Y = C + S + T$, ta suy ra:\n\n$$(S - I) + (T - G) = X - M$$\n\nCán cân thương mại bằng tiết kiệm ròng của khu vực tư nhân cộng thặng dư ngân sách.\n\n> [!EXAMPLE] Ví dụ 2: Dùng đồng nhất thức để suy luận\n> Dùng số liệu Ví dụ 2 ở Bài 2.1: $Y = 970$, $C = 600$, $I = 200$, $G = 150$, thuế ròng $T = 170$ (tỷ USD).\n> **Tiết kiệm tư nhân:** $S = 970 - 600 - 170 = 200$.\n> **Khu vực tư nhân:** $S - I = 0$. **Ngân sách:** $T - G = 20$.\n> **Xuất khẩu ròng:** $0 + 20 = 20$, khớp với $300 - 280$.\n> **Suy luận:** nếu ngân sách chuyển sang thâm hụt 30 mà tiết kiệm và đầu tư tư nhân không đổi, xuất khẩu ròng sẽ là −30. Nước đó tiêu dùng và đầu tư nhiều hơn mức mình sản xuất, phần thiếu lấy từ bên ngoài.\n\nLưu ý: đồng nhất thức luôn đúng do cách định nghĩa. Nó cho biết các con số phải khớp nhau, không cho biết cái nào là **nguyên nhân**.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Tính tăng trưởng bằng GDP danh nghĩa.** Luôn quy về GDP thực trước.\n> **Lấy giá năm nay khi tính GDP thực.** Phải dùng giá **năm gốc** nhân sản lượng **năm nay**.\n> **Quên dấu của** $NIA$**.** Nước nhận đầu tư nhiều thường có $NIA$ âm.\n\n## Tự kiểm tra cuối chương\n\nGDP danh nghĩa là 3.300, chỉ số giảm phát là 110. GDP thực là bao nhiêu? Nếu năm trước GDP thực là 2.800, tăng trưởng là bao nhiêu?\n\n*Đáp án: GDP thực = 3.300 / 1,10 = 3.000. Tăng trưởng = 200 / 2.800 ≈ 7,1%.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Macroeconomics 3e](https://openstax.org/details/books/principles-macroeconomics-3e), chương 6 về đo lường nền kinh tế.",
      "config": {},
      "estimatedMinutes": 25,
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
      "id": "pub_i02_quiz",
      "moduleId": "pub_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Đo lường Sản lượng Quốc gia (8 câu • 14 phút)",
      "summary": "Phòng thi tính giờ thực hành tính GDP, GNP, $D_{GDP}$, tăng trưởng thực và nhận diện khoản mục.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 14,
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
                "id": "c",
                "text": "970 tỷ USD"
              },
              {
                "id": "d",
                "text": "1.070 tỷ USD"
              },
              {
                "id": "b",
                "text": "870 tỷ USD"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$GDP = C + I + G + (X - M) = 500 + 150 + 200 + (120 - 100) = 870$ tỷ USD.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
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
                "id": "d",
                "text": "Không tính vào quốc gia nào"
              },
              {
                "id": "b",
                "text": "GNP của Việt Nam và GDP của Hàn Quốc"
              },
              {
                "id": "c",
                "text": "Cả GDP và GNP của Việt Nam"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sản xuất trên lãnh thổ Việt Nam nên tính vào GDP Việt Nam; chủ sở hữu mang quốc tịch Hàn Quốc nên tính vào GNP Hàn Quốc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "m2_q3",
            "type": "SINGLE_CHOICE",
            "content": "Khoản mục nào sau đây KHÔNG được tính vào GDP năm hiện tại?",
            "options": [
              {
                "id": "d",
                "text": "Dịch vụ tư vấn chuyển đổi số do doanh nghiệp trong nước cung cấp"
              },
              {
                "id": "c",
                "text": "Tiền trợ cấp thất nghiệp Chính phủ chi trả cho người dân"
              },
              {
                "id": "a",
                "text": "Tiền mua một chiếc máy tính mới sản xuất trong năm"
              },
              {
                "id": "b",
                "text": "Chi tiêu của Chính phủ xây dựng tuyến đường cao tốc mới"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Trợ cấp (chi chuyển nhượng $Tr$) không tương ứng với việc sản xuất hàng hóa/dịch vụ mới nên không tính vào $G$ và không tính vào GDP.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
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
            "explanation": "$D_{GDP} = (1200 / 1000) \\times 100 = 120$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "m2_q5",
            "type": "SINGLE_CHOICE",
            "content": "Nếu $GDP$ thực năm 2024 là 400 tỷ USD và năm 2025 là 428 tỷ USD thì tốc độ tăng trưởng kinh tế năm 2025 là:",
            "options": [
              {
                "id": "a",
                "text": "6,54%"
              },
              {
                "id": "c",
                "text": "28,0%"
              },
              {
                "id": "d",
                "text": "107,0%"
              },
              {
                "id": "b",
                "text": "7,0%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$g = \\frac{428 - 400}{400} \\times 100\\% = 7\\%$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "m2_q6",
            "type": "FILL_IN_BLANK",
            "content": "Để đo lường tốc độ tăng trưởng kinh tế thực sự loại trừ yếu tố giá, các nhà kinh tế sử dụng GDP ___.",
            "sampleAnswer": "thực",
            "explanation": "GDP thực (Real GDP) được tính theo giá cố định năm gốc để phản ánh biến động sản lượng thực tế.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "m2_q7",
            "type": "SINGLE_CHOICE",
            "content": "Tiết kiệm tư nhân là 180, đầu tư 210, thuế ròng 150, chi tiêu chính phủ 160 (tỷ USD). Xuất khẩu ròng bằng:",
            "options": [
              {
                "id": "b",
                "text": "+40"
              },
              {
                "id": "a",
                "text": "−40"
              },
              {
                "id": "c",
                "text": "−20"
              },
              {
                "id": "d",
                "text": "+20"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "(S − I) + (T − G) = (180 − 210) + (150 − 160) = −30 − 10 = −40. Nước này nhập khẩu nhiều hơn xuất khẩu.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "m2_q8",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao GDP có thể đánh giá thấp lợi ích mà kinh tế số mang lại?",
            "options": [
              {
                "id": "b",
                "text": "GDP không tính bất kỳ dịch vụ nào"
              },
              {
                "id": "d",
                "text": "Hàng bán trên sàn thương mại điện tử không được tính vào GDP"
              },
              {
                "id": "c",
                "text": "Doanh thu quảng cáo trực tuyến không được tính vào GDP"
              },
              {
                "id": "a",
                "text": "Nhiều dịch vụ số miễn phí với người dùng nên giá trị sử dụng không được ghi nhận đầy đủ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "GDP đo giá trị thị trường. Bản đồ hay tìm kiếm miễn phí chỉ xuất hiện gián tiếp qua doanh thu quảng cáo, thấp hơn lợi ích người dùng nhận được.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          }
        ],
        "shuffleQuestions": true
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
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
      "title": "Bài 3.1: Người ta chi tiêu bao nhiêu khi có thêm một đồng?",
      "summary": "Lập hàm tiêu dùng, tiết kiệm và hiểu các thành phần còn lại của tổng chi tiêu.",
      "contentText": "> Câu hỏi của bài: **bạn được tăng lương 1 triệu đồng. Bạn sẽ tiêu bao nhiêu, để dành bao nhiêu, và vì sao Chính phủ quan tâm đến câu trả lời?**\n\nHọc xong bài này, bạn lập được hàm tiêu dùng, hàm tổng chi tiêu và tìm được sản lượng cân bằng *(CLO1)*.\n\n## 1. Tiêu dùng và tiết kiệm\n\n**Thu nhập khả dụng** là thu nhập sau khi trừ thuế ròng: $Y_d = Y - T$. Người ta chỉ có thể làm hai việc với nó: tiêu hoặc để dành.\n\n$$C = C_0 + C_m Y_d \\qquad S = -C_0 + S_m Y_d$$\n\n- $C_0$: **tiêu dùng tự định**, mức chi ngay cả khi không có thu nhập, nhờ vay hoặc rút tiết kiệm.\n- $C_m$: **khuynh hướng tiêu dùng biên**, phần tiêu thêm khi thu nhập khả dụng tăng 1 đồng.\n- $S_m$: khuynh hướng tiết kiệm biên, với $C_m + S_m = 1$.\n\n> [!EXAMPLE] Ví dụ 1: Lập hàm tiêu dùng từ hai quan sát\n> Một nhóm hộ có thu nhập khả dụng 10 triệu đồng thì tiêu 9 triệu, có 15 triệu thì tiêu 13 triệu.\n> **Bước 1, khuynh hướng tiêu dùng biên:** $C_m = (13 - 9)/(15 - 10) = 0{,}8$.\n> **Bước 2, tiêu dùng tự định:** $9 = C_0 + 0{,}8 \\times 10$, suy ra $C_0 = 1$.\n> **Hàm tiêu dùng:** $C = 1 + 0{,}8Y_d$. **Hàm tiết kiệm:** $S = -1 + 0{,}2Y_d$.\n> **Điểm vừa đủ:** tiết kiệm bằng 0 khi $Y_d = 5$ triệu đồng. Dưới mức này, hộ phải vay hoặc rút tiết kiệm.\n> **Khuynh hướng trung bình:** tại 10 triệu là 0,9, tại 15 triệu khoảng 0,87. Người thu nhập cao tiêu một **tỷ lệ** nhỏ hơn, dù số tiền lớn hơn.\n\nNgoài thu nhập hiện tại, tiêu dùng còn phụ thuộc vào của cải, lãi suất và kỳ vọng. Người lo mất việc sẽ tiết kiệm nhiều hơn dù lương chưa đổi.\n\n## 2. Các thành phần khác\n\n- **Đầu tư:** $I = I_0 + I_m Y$. Phụ thuộc vào lãi suất, kỳ vọng lợi nhuận và mức sản lượng. Đây là thành phần dao động mạnh nhất.\n- **Chi tiêu chính phủ:** $G = G_0$, do ngân sách quyết định.\n- **Thuế ròng:** $T = T_0 + tY$, với $t$ là thuế suất biên.\n- **Xuất khẩu:** $X = X_0$, phụ thuộc vào thu nhập nước ngoài và tỷ giá.\n- **Nhập khẩu:** $M = M_0 + M_m Y$. Thu nhập trong nước tăng thì nhập khẩu tăng.\n\n## 3. Sản lượng cân bằng\n\nNền kinh tế cân bằng khi tổng sản xuất bằng tổng chi tiêu **dự kiến**:\n\n$$Y = AD = C + I + G + X - M$$\n\nHàng tồn kho đóng vai trò tín hiệu:\n\n- $Y > AD$: hàng bán không hết, tồn kho tăng ngoài ý muốn, doanh nghiệp giảm sản xuất.\n- $Y < AD$: tồn kho cạn, doanh nghiệp tăng sản xuất.\n\n> [!EXAMPLE] Ví dụ 2: Tìm sản lượng cân bằng của nền kinh tế mở\n> Cho $C = 100 + 0{,}8Y_d$, $I = 150$, $G = 200$, $T = 0{,}25Y$, $X = 120$, $M = 70 + 0{,}2Y$.\n> **Bước 1, thay thuế vào tiêu dùng:** $C = 100 + 0{,}8(Y - 0{,}25Y) = 100 + 0{,}6Y$.\n> **Bước 2, cộng phần không phụ thuộc** $Y$**:** $100 + 150 + 200 + 120 - 70 = 500$.\n> **Bước 3, cộng phần phụ thuộc** $Y$**:** $0{,}6Y - 0{,}2Y = 0{,}4Y$.\n> **Bước 4, giải:** $Y = 500 + 0{,}4Y$, suy ra $Y = 500/0{,}6 \\approx 833{,}3$.\n> **Kiểm tra ngân sách:** $T = 0{,}25 \\times 833{,}3 \\approx 208{,}3$, lớn hơn $G = 200$, ngân sách thặng dư khoảng 8,3.\n> **Kiểm tra ngoại thương:** $M \\approx 70 + 166{,}7 = 236{,}7$, lớn hơn $X = 120$, nhập siêu khoảng 116,7.\n\n## Tự kiểm tra trước khi sang bài sau\n\nCho $C = 50 + 0{,}75Y$, $I = 100$, nền kinh tế không có chính phủ và ngoại thương. Tìm sản lượng cân bằng. Nếu doanh nghiệp đang sản xuất 700, chuyện gì sẽ xảy ra?\n\n*Đáp án: Y = 150 + 0,75Y nên Y = 600. Ở mức 700, chi tiêu chỉ là 675, tồn kho tăng 25 và doanh nghiệp sẽ giảm sản xuất.*",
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
      "id": "pub_i03_art2",
      "moduleId": "pub_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Một đồng chi ra, nhiều đồng thu nhập",
      "summary": "Tính số nhân chi tiêu, số nhân thuế và đánh giá hiệu quả thực tế của gói kích cầu.",
      "contentText": "> Câu hỏi của bài: **Chính phủ chi 100 tỷ đồng làm đường, vì sao thu nhập của nền kinh tế có thể tăng nhiều hơn 100 tỷ?**\n\nHọc xong bài này, bạn tính được số nhân, so sánh tăng chi với giảm thuế và biết vì sao kết quả thực tế thường nhỏ hơn trên giấy *(CLO1, CLO3, CLO4)*.\n\n## 1. Cơ chế của số nhân\n\nNhà thầu nhận 100 tỷ đồng, trả lương cho công nhân. Công nhân tiêu 80 tỷ ở chợ và cửa hàng. Người bán lại tiêu 64 tỷ, cứ thế tiếp tục. Tổng thu nhập tăng thêm là:\n\n$$100 + 80 + 64 + 51{,}2 + \\dots = \\frac{100}{1 - 0{,}8} = 500$$\n\n**Số nhân** cho biết sản lượng thay đổi bao nhiêu khi chi tiêu tự định thay đổi 1 đơn vị:\n\n$$k = \\frac{1}{1 - C_m(1 - t) - I_m + M_m}$$\n\nTrong nền kinh tế đơn giản, không thuế theo thu nhập và không ngoại thương, công thức còn $k = 1/(1 - C_m)$.\n\n## 2. Các khoản rò rỉ làm số nhân nhỏ lại\n\nMỗi vòng, một phần tiền rời khỏi chuỗi chi tiêu trong nước: để **tiết kiệm**, nộp **thuế**, hoặc mua **hàng nhập khẩu**. Rò rỉ càng nhiều, số nhân càng nhỏ.\n\n> [!EXAMPLE] Ví dụ 1: Từ trên giấy đến thực tế\n> Cho $C_m = 0{,}8$ và lần lượt thêm từng khoản rò rỉ.\n> **Chỉ có tiết kiệm:** $k = 1/(1 - 0{,}8) = 5$.\n> **Thêm thuế** $t = 0{,}25$**:** $k = 1/(1 - 0{,}6) = 2{,}5$.\n> **Thêm nhập khẩu** $M_m = 0{,}2$**:** $k = 1/(1 - 0{,}6 + 0{,}2) \\approx 1{,}67$.\n> **Kết luận:** gói chi 60 nghìn tỷ đồng làm sản lượng tăng khoảng 100 nghìn tỷ, không phải 300 nghìn tỷ.\n> **Hàm ý chính sách:** nếu dự án dùng phần lớn thiết bị nhập khẩu, tác động lên sản xuất trong nước còn nhỏ hơn nữa.\n\n## 3. Tăng chi hay giảm thuế?\n\n**Số nhân thuế** tự định:\n\n$$k_T = -C_m \\times k$$\n\nGiảm thuế 100 tỷ, người dân chỉ tiêu 80 tỷ ở vòng đầu và để dành 20 tỷ. Trong khi Chính phủ chi 100 tỷ thì cả 100 tỷ đi vào vòng đầu. Vì vậy cùng số tiền, tăng chi tác động mạnh hơn giảm thuế.\n\n> [!EXAMPLE] Ví dụ 2: Ba phương án với cùng 100 nghìn tỷ đồng\n> Nền kinh tế có $C_m = 0{,}8$, không thuế theo thu nhập, đóng cửa, $k = 5$.\n> **Tăng chi 100:** $\\Delta Y = 5 \\times 100 = 500$.\n> **Giảm thuế 100:** $k_T = -4$, $\\Delta Y = -4 \\times (-100) = 400$.\n> **Tăng chi 100 và tăng thuế 100:** $500 - 400 = +100$. Ngân sách không xấu đi mà sản lượng vẫn tăng. Đây là **số nhân ngân sách cân bằng**, bằng 1.\n> **Lưu ý khi chọn:** giảm thuế đến tay người dân nhanh, còn đầu tư công tạo ra tài sản dùng lâu dài nhưng thủ tục lâu hơn.\n\n## 4. Giới hạn của mô hình số nhân\n\nMô hình này giả định giá không đổi và còn nguồn lực nhàn rỗi. Trong thực tế:\n\n- Khi nền kinh tế gần mức tiềm năng, kích cầu chủ yếu làm **giá tăng**.\n- Chính phủ vay nhiều có thể đẩy lãi suất lên, làm đầu tư tư nhân giảm. Đó là **hiệu ứng lấn át**, tính cụ thể ở Bài 4.2.\n- Tiền được giải ngân chậm thì tác động đến muộn, có khi rơi đúng lúc nền kinh tế đã nóng.\n\nThuế theo thu nhập và trợ cấp thất nghiệp còn là **công cụ ổn định tự động**: khi kinh tế xấu, số thuế phải nộp tự giảm và trợ cấp tự tăng, giúp chi tiêu bớt sụt, không cần chờ quyết định mới.\n\n> [!TIP] Góc nhìn Việt Nam: đầu tư và tiêu dùng năm 2025\n> Theo Cục Thống kê, năm 2025 vốn đầu tư thực hiện toàn xã hội đạt 4.150,5 nghìn tỷ đồng, tăng 12,1%. Tiêu dùng cuối cùng tăng 7,95% và tích lũy tài sản tăng 8,68%.\n> Tổng kim ngạch nhập khẩu hàng hóa 455,01 tỷ USD so với GDP 514 tỷ USD cho thấy khuynh hướng nhập khẩu của Việt Nam rất lớn. Vì vậy số nhân thực tế có thể nhỏ hơn nhiều so với công thức cho nền kinh tế đóng.\n> Nguồn: [Cục Thống kê, báo cáo năm 2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Quên trừ** $M_0$ khi cộng phần chi tiêu tự định.\n> **Sai dấu của** $M_m$ ở mẫu số. Nhập khẩu là rò rỉ nên làm mẫu số **lớn** lên.\n> **Dùng số nhân chi tiêu cho thay đổi thuế.** Thuế có số nhân riêng, mang dấu âm.\n\n## Tự kiểm tra cuối chương\n\nCho $C_m = 0{,}75$, $t = 0{,}2$, $M_m = 0{,}1$. Để sản lượng tăng 100, chi tiêu chính phủ cần tăng bao nhiêu?\n\n*Đáp án: k = 1/(1 − 0,6 + 0,1) = 2, nên chi tiêu cần tăng 50.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Macroeconomics 3e](https://openstax.org/details/books/principles-macroeconomics-3e), phụ lục B về mô hình chi tiêu – sản lượng.",
      "config": {},
      "estimatedMinutes": 25,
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
      "id": "pub_i03_quiz",
      "moduleId": "pub_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Tổng chi tiêu & Số nhân (7 câu • 12 phút)",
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
            "explanation": "$k = \\frac{1}{1 - C_m} = \\frac{1}{1 - 0{,}8} = 5$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "m3_q2",
            "type": "SINGLE_CHOICE",
            "content": "Với số nhân $k = 4$, nếu Chính phủ tăng chi tiêu công $\\Delta G = +50$ tỷ đồng thì sản lượng cân bằng $Y$ sẽ thay đổi:",
            "options": [
              {
                "id": "b",
                "text": "Tăng 200 tỷ đồng"
              },
              {
                "id": "d",
                "text": "Tăng 12,5 tỷ đồng"
              },
              {
                "id": "a",
                "text": "Tăng 50 tỷ đồng"
              },
              {
                "id": "c",
                "text": "Giảm 200 tỷ đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$\\Delta Y = k \\cdot \\Delta G = 4 \\times 50 = +200$ tỷ đồng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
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
            "explanation": "$C = 100 + 0{,}75(400) = 400 \\Rightarrow S = Y_d - C = 400 - 400 = 0$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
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
                "id": "c",
                "text": "Không đổi"
              },
              {
                "id": "b",
                "text": "Giảm xuống"
              },
              {
                "id": "d",
                "text": "Bằng vô cùng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mẫu số $1 - C_m(1-t) + M_m$ lớn hơn nên số nhân $k$ giảm (một phần chi tiêu rò rỉ ra nước ngoài qua nhập khẩu).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "m3_q5",
            "type": "SINGLE_CHOICE",
            "content": "Trong nền kinh tế đóng với $C_m = 0{,}75$ và $k = 4$, nếu Chính phủ GIẢM thuế tự định $\\Delta T = -20$ tỷ đồng thì sản lượng cân bằng $Y$ sẽ:",
            "options": [
              {
                "id": "c",
                "text": "Giảm 60 tỷ đồng"
              },
              {
                "id": "d",
                "text": "Tăng 20 tỷ đồng"
              },
              {
                "id": "b",
                "text": "Tăng 80 tỷ đồng"
              },
              {
                "id": "a",
                "text": "Tăng 60 tỷ đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$k_T = -C_m \\cdot k = -0{,}75 \\times 4 = -3 \\Rightarrow \\Delta Y = (-3) \\times (-20) = +60$ tỷ đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "m3_q6",
            "type": "SINGLE_CHOICE",
            "content": "Khi sản lượng thực tế $Y$ đang LỚN HƠN tổng chi tiêu dự kiến $AD$, điều gì sẽ xảy ra ở các doanh nghiệp?",
            "options": [
              {
                "id": "b",
                "text": "Hàng tồn kho giảm mạnh, doanh nghiệp mở rộng sản xuất"
              },
              {
                "id": "a",
                "text": "Hàng tồn kho ngoài dự kiến tăng lên, doanh nghiệp cắt giảm sản lượng"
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
            "explanation": "Sản xuất vượt sức mua ($Y > AD$) làm tồn kho ứ đọng ngoài kế hoạch, buộc doanh nghiệp thu hẹp sản lượng về mức cân bằng $Y^*$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "m3_q7",
            "type": "SINGLE_CHOICE",
            "content": "Khuynh hướng tiêu dùng biên cho biết điều gì?",
            "options": [
              {
                "id": "b",
                "text": "Tỷ lệ tổng tiêu dùng trên tổng thu nhập"
              },
              {
                "id": "a",
                "text": "Phần tiêu dùng tăng thêm khi thu nhập khả dụng tăng 1 đơn vị"
              },
              {
                "id": "c",
                "text": "Mức tiêu dùng khi thu nhập bằng 0"
              },
              {
                "id": "d",
                "text": "Phần thu nhập nộp thuế"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tỷ lệ tổng tiêu dùng trên thu nhập là khuynh hướng tiêu dùng trung bình. Mức tiêu dùng khi thu nhập bằng 0 là tiêu dùng tự định.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          }
        ],
        "shuffleQuestions": true
      },
      "estimatedMinutes": 12,
      "sortOrder": 3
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
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung và lập luận phải do bạn viết. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\nĐề bài (Đóng góp CLO1, CLO2, CLO3, CLO4, CLO5):\n1. Thu thập số liệu tăng trưởng GDP Việt Nam 2 năm gần nhất (từ Tổng cục Thống kê GSO hoặc World Bank).\n2. Chỉ ra động lực tăng trưởng chính thuộc nhóm nào trong công thức $GDP = C + I + G + (X - M)$ và tác động của kinh tế số / thương mại điện tử đến tiêu dùng $C$.\n3. Giả sử $C_m = 0{,}75$, thuế suất $t = 0{,}2$, $M_m = 0{,}1$: tính số nhân chi tiêu $k$ và bình luận hiệu quả của gói kích cầu đầu tư công ($\\Delta G > 0$).\n\n---\n📋 RUBRIC CHẤM ĐIỂM BÀI TẬP (6 tiêu chí theo Đề cương 000841):\n• Format & trình bày (10%): Bố cục logic, font chữ nhất quán, không lỗi chính tả.\n• Hiểu & đáp ứng yêu cầu (15%): Trả lời toàn diện, đúng trọng tâm câu hỏi.\n• Áp dụng kiến thức đã học (20%): Vận dụng chính xác công thức & lý thuyết kinh tế vĩ mô.\n• Phân tích, lập luận & tư duy (20%): Lập luận chặt chẽ, có nhận định cá nhân.\n• Minh chứng & ví dụ thực tế (15%): Số liệu/ví dụ thực tế Việt Nam hoặc kinh tế số thuyết phục.\n• Tính sáng tạo, trung thực (20%): Không sao chép 100% từ AI hoặc nguồn khác.",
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
      "sortOrder": 4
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
      "title": "Bài 4.1: Tiền được tạo ra như thế nào?",
      "summary": "Hiểu chức năng của tiền, cách ngân hàng thương mại tạo tiền và số nhân tiền.",
      "contentText": "> Câu hỏi của bài: **bạn gửi ngân hàng 100 triệu đồng tiền mặt. Vì sao tổng lượng tiền của nền kinh tế lại nhiều hơn 100 triệu?**\n\nHọc xong bài này, bạn giải thích được quá trình tạo tiền và tính được số nhân tiền *(CLO1, CLO2)*.\n\n## 1. Tiền là gì?\n\nTiền là bất cứ thứ gì được chấp nhận chung để thanh toán. Tiền có ba chức năng: **phương tiện trao đổi**, **đơn vị tính toán** và **phương tiện cất giữ giá trị**.\n\nLạm phát cao làm hỏng chức năng thứ ba trước tiên: người ta đổi tiền sang vàng, ngoại tệ, đất. Tài sản mã hóa hiện biến động giá quá mạnh để làm tốt đơn vị tính toán, và ở Việt Nam không phải là phương tiện thanh toán hợp pháp.\n\n**Các khối tiền:**\n\n- **Tiền cơ sở** $H$: tiền mặt ngoài ngân hàng cộng dự trữ của các ngân hàng. Ngân hàng trung ương kiểm soát trực tiếp khối này.\n- **Cung tiền hẹp** $M_1$: tiền mặt ngoài ngân hàng cộng tiền gửi không kỳ hạn.\n- **Cung tiền rộng** $M_2$: $M_1$ cộng tiền gửi có kỳ hạn.\n\nSố dư trong ứng dụng ngân hàng của bạn là tiền gửi, tức **là tiền**, dù không có tờ giấy nào.\n\n## 2. Ngân hàng thương mại tạo tiền\n\nNgân hàng giữ lại một phần tiền gửi làm **dự trữ**, phần còn lại cho vay. Người vay chi tiêu, người nhận lại gửi vào ngân hàng, và quá trình lặp lại.\n\n> [!EXAMPLE] Ví dụ 1: Theo dấu 100 triệu đồng\n> Tỷ lệ dự trữ 10%, mọi người gửi hết tiền vào ngân hàng.\n> **Vòng 1:** ngân hàng A nhận 100 triệu, giữ 10, cho vay 90.\n> **Vòng 2:** 90 triệu được gửi vào ngân hàng B, giữ 9, cho vay 81.\n> **Vòng 3:** 81 triệu gửi vào ngân hàng C, giữ 8,1, cho vay 72,9.\n> **Tổng tiền gửi cuối cùng:** $100/0{,}1 = 1\\,000$ triệu đồng.\n> **Điều cần hiểu:** không ai in thêm tiền giấy. Phần tăng thêm là tiền gửi, đi kèm với các khoản nợ tương ứng.\n\nKhi người vay trả nợ, quá trình đi ngược lại và lượng tiền co lại.\n\n## 3. Số nhân tiền tổng quát\n\nTrong thực tế, người dân giữ một phần tiền mặt. Gọi $c$ là tỷ lệ tiền mặt so với tiền gửi, $r$ là tỷ lệ dự trữ thực tế:\n\n$$M_s = k_M \\times H \\qquad k_M = \\frac{1 + c}{c + r}$$\n\n> [!EXAMPLE] Ví dụ 2: Khi người dân bớt dùng tiền mặt\n> Tiền cơ sở là 500 nghìn tỷ đồng, $r = 0{,}1$.\n> **Khi** $c = 0{,}2$**:** $k_M = 1{,}2/0{,}3 = 4$, cung tiền là 2.000 nghìn tỷ đồng.\n> **Khi thanh toán số phổ biến,** $c$ **giảm còn 0,1:** $k_M = 1{,}1/0{,}2 = 5{,}5$, cung tiền là 2.750 nghìn tỷ đồng.\n> **Đọc kết quả:** cùng lượng tiền cơ sở, cung tiền tăng 37,5% vì ít tiền nằm trong ví hơn, nhiều tiền nằm trong ngân hàng hơn.\n> **Hàm ý:** khi thói quen thanh toán đổi nhanh, số nhân tiền cũng đổi, ngân hàng trung ương khó đoán tác động của chính sách hơn.\n\nĐây là mức **tối đa theo mô hình**. Nếu ngân hàng ngại cho vay hoặc doanh nghiệp không muốn vay, tiền tạo ra ít hơn.\n\n## 4. Vì sao cần ngân hàng trung ương?\n\nKhông ngân hàng nào giữ đủ tiền mặt để trả cho mọi người gửi cùng lúc. Nếu tin đồn khiến nhiều người đến rút cùng ngày, ngay cả ngân hàng tốt cũng gặp khó. **Ngân hàng trung ương** vì vậy có thêm vai trò người cho vay cuối cùng, bên cạnh việc phát hành tiền và điều hành chính sách tiền tệ. Bảo hiểm tiền gửi cũng giúp người dân yên tâm.\n\nLà người làm nội dung, chia sẻ tin chưa kiểm chứng về một ngân hàng có thể gây thiệt hại thật và bị xử phạt theo pháp luật.\n\n## Tự kiểm tra trước khi sang bài sau\n\nTỷ lệ tiền mặt $c = 0{,}4$, tỷ lệ dự trữ $r = 0{,}1$, tiền cơ sở 300. Tính cung tiền.\n\n*Đáp án: số nhân tiền = 1,4/0,5 = 2,8; cung tiền = 840.*",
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
      "id": "pub_i04_art2",
      "moduleId": "pub_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Lãi suất, chính sách tiền tệ và mô hình IS–LM",
      "summary": "Phân tích cầu tiền, công cụ của ngân hàng trung ương và tương tác giữa tài khóa với tiền tệ.",
      "contentText": "> Câu hỏi của bài: **Ngân hàng Nhà nước giảm lãi suất hôm nay, bao lâu và bằng con đường nào thì đến được cửa hàng của bạn?**\n\nHọc xong bài này, bạn giải thích được cách lãi suất hình thành, giải được mô hình IS–LM và đo được hiệu ứng lấn át *(CLO1, CLO3)*.\n\n## 1. Cầu tiền và lãi suất cân bằng\n\nNgười ta giữ tiền để giao dịch, để dự phòng và để chờ cơ hội đầu tư. Lượng tiền muốn giữ:\n\n- Tăng khi **thu nhập** $Y$ tăng, vì giao dịch nhiều hơn.\n- Giảm khi **lãi suất** $i$ tăng, vì giữ tiền mặt là bỏ lỡ tiền lãi.\n\nCung tiền do ngân hàng trung ương quyết định. Điểm cắt giữa cung và cầu cho **lãi suất cân bằng**. Tăng cung tiền làm lãi suất giảm.\n\n## 2. Công cụ chính sách tiền tệ\n\n| Công cụ | Muốn mở rộng | Đặc điểm |\n| :--- | :--- | :--- |\n| Thị trường mở | Mua giấy tờ có giá | Linh hoạt, dùng hằng ngày |\n| Lãi suất điều hành | Giảm | Gửi tín hiệu rõ ràng |\n| Dự trữ bắt buộc | Giảm | Tác động mạnh, ít thay đổi |\n\n**Kênh truyền dẫn:** lãi suất giảm, chi phí vay giảm, doanh nghiệp đầu tư và người dân mua trả góp nhiều hơn, tổng chi tiêu tăng, sản lượng tăng. Quá trình này có **độ trễ**, thường vài tháng đến hơn một năm.\n\n> [!TIP] Góc nhìn Việt Nam: tín dụng tăng nhanh trong năm 2025\n> Theo Cục Thống kê, đến ngày 22/12/2025 tín dụng của nền kinh tế tăng 17,65% so với cuối năm 2024, trong khi GDP thực cả năm tăng 8,02% và giá tiêu dùng bình quân tăng 3,31%.\n> Tín dụng tăng nhanh hơn nhiều so với tổng của tăng trưởng và lạm phát. Điều đó hỗ trợ đầu tư, nhưng cũng đặt câu hỏi: vốn chảy vào sản xuất hay vào tài sản như bất động sản? Con số tổng không trả lời được, cần xem cơ cấu.\n> Nguồn: [Cục Thống kê, báo cáo năm 2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).\n\n## 3. Tiền tệ, GDP thực và mức giá\n\nPhương trình số lượng: $M \\times V = P \\times Y$, với $V$ là tốc độ lưu thông của tiền. Tính theo phần trăm thay đổi gần đúng:\n\n$$\\%\\Delta M + \\%\\Delta V \\approx \\%\\Delta P + \\%\\Delta Y$$\n\nNếu cung tiền tăng 12%, tốc độ lưu thông không đổi, sản lượng tăng 8% thì giá tăng khoảng 4%. Trong dài hạn, sản lượng do nguồn lực quyết định, nên tiền tăng quá nhanh cuối cùng thể hiện thành lạm phát.\n\n## 4. Mô hình IS–LM\n\n- **Đường IS**: các cặp $(Y, i)$ làm thị trường **hàng hóa** cân bằng. Dốc xuống, vì lãi suất cao làm giảm đầu tư.\n- **Đường LM**: các cặp $(Y, i)$ làm thị trường **tiền tệ** cân bằng. Dốc lên, vì thu nhập cao làm tăng cầu tiền, đẩy lãi suất lên.\n\n> [!EXAMPLE] Ví dụ 1: Tìm cân bằng chung\n> Cho $C = 100 + 0{,}75(Y - 100)$, $I = 300 - 20i$, $G = 125$. Cung tiền thực 600, cầu tiền $0{,}5Y - 60i$. Lãi suất tính theo %.\n> **Đường IS:** $Y = 100 + 0{,}75Y - 75 + 300 - 20i + 125$, suy ra $Y = 1\\,800 - 80i$.\n> **Đường LM:** $0{,}5Y - 60i = 600$, suy ra $Y = 1\\,200 + 120i$.\n> **Cân bằng:** $1\\,800 - 80i = 1\\,200 + 120i$, suy ra $i = 3$ và $Y = 1\\,560$.\n\n> [!EXAMPLE] Ví dụ 2: Đo hiệu ứng lấn át\n> Tiếp tục ví dụ trên, Chính phủ tăng chi thêm 50.\n> **Nếu lãi suất đứng yên:** số nhân là $1/0{,}25 = 4$, sản lượng tăng 200, lên 1.760.\n> **Đường IS mới:** $Y = 2\\,000 - 80i$.\n> **Cân bằng mới:** $2\\,000 - 80i = 1\\,200 + 120i$, suy ra $i = 4$, $Y = 1\\,680$.\n> **Thực tế tăng:** 120 thay vì 200. Đầu tư tư nhân giảm từ $300 - 60 = 240$ xuống $300 - 80 = 220$.\n> **Phần mất 80** là hiệu ứng lấn át. Nếu ngân hàng trung ương tăng cung tiền cùng lúc để giữ lãi suất 3%, sản lượng sẽ tăng đủ 200, nhưng rủi ro lạm phát cao hơn.\n\n| Chính sách | Đường dịch chuyển | $Y$ | $i$ |\n| :--- | :--- | :---: | :---: |\n| Tài khóa mở rộng | IS sang phải | Tăng | Tăng |\n| Tiền tệ mở rộng | LM sang phải | Tăng | Giảm |\n| Cả hai mở rộng | Cả hai | Tăng mạnh | Chưa rõ |\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm mua và bán trái phiếu.** Ngân hàng trung ương **mua** trái phiếu là **đưa tiền ra**, cung tiền tăng.\n> **Cho rằng tài khóa mở rộng làm lãi suất giảm.** Trong IS–LM, lãi suất **tăng**.\n> **Dùng** $k_M = 1/r$ **khi đề cho tỷ lệ tiền mặt.** Công thức đó chỉ đúng khi $c = 0$.\n\n## Tự kiểm tra cuối chương\n\nIS: $Y = 1\\,500 - 50i$. LM: $Y = 900 + 100i$. Tìm cân bằng. Nếu cung tiền tăng làm LM thành $Y = 1\\,050 + 100i$ thì sao?\n\n*Đáp án: ban đầu i = 4, Y = 1.300. Sau đó 1.500 − 50i = 1.050 + 100i nên i = 3, Y = 1.350. Lãi suất giảm, sản lượng tăng.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Macroeconomics 3e](https://openstax.org/details/books/principles-macroeconomics-3e), chương 14 và chương 15.\n- [MIT OpenCourseWare 14.02](https://ocw.mit.edu/courses/14-02-principles-of-macroeconomics-spring-2023/), phần thị trường tài chính và IS–LM.",
      "config": {},
      "estimatedMinutes": 30,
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
      "id": "pub_i04_quiz",
      "moduleId": "pub_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Thị trường Tiền tệ (7 câu • 12 phút)",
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
                "id": "c",
                "text": "Mua trái phiếu chính phủ và hạ lãi suất chiết khấu"
              },
              {
                "id": "d",
                "text": "Tăng thuế giá trị gia tăng (VAT)"
              },
              {
                "id": "b",
                "text": "Tăng tỷ lệ dự trữ bắt buộc"
              },
              {
                "id": "a",
                "text": "Bán trái phiếu chính phủ trên thị trường mở"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mua trái phiếu (OMO) và hạ lãi suất chiết khấu giúp bơm tiền vào lưu thông, mở rộng cung tiền $M_s$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "m4_q2",
            "type": "SINGLE_CHOICE",
            "content": "Giả sử dân chúng không giữ tiền mặt ($c=0$), tỷ lệ dự trữ bắt buộc là $20\\%$ và các NHTM không giữ dự trữ dôi dư. Khi NHTW bơm thêm 100 tỷ đồng tiền cơ sở, cung tiền tăng tối đa:",
            "options": [
              {
                "id": "a",
                "text": "200 tỷ đồng"
              },
              {
                "id": "c",
                "text": "1.000 tỷ đồng"
              },
              {
                "id": "b",
                "text": "500 tỷ đồng"
              },
              {
                "id": "d",
                "text": "20 tỷ đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$k_M = 1 / 0{,}2 = 5 \\Rightarrow \\Delta M_s = 5 \\times 100 = 500$ tỷ đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "m4_q3",
            "type": "SINGLE_CHOICE",
            "content": "Khi lãi suất thị trường tăng lên, lượng cầu tiền ($M_d$) sẽ:",
            "options": [
              {
                "id": "d",
                "text": "Bằng 0"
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
                "id": "a",
                "text": "Giảm xuống vì chi phí cơ hội của việc giữ tiền mặt tăng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lãi suất là chi phí cơ hội của việc nắm giữ tiền mặt; lãi suất càng cao người dân càng gửi tiết kiệm/mua trái phiếu nhiều hơn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "m4_q4",
            "type": "SINGLE_CHOICE",
            "content": "Trong mô hình IS–LM, đường LM biểu thị các tổ hợp giữa lãi suất ($i$) và sản lượng ($Y$) sao cho:",
            "options": [
              {
                "id": "c",
                "text": "Thị trường lao động cân bằng"
              },
              {
                "id": "a",
                "text": "Thị trường hàng hóa cân bằng"
              },
              {
                "id": "d",
                "text": "Ngân sách nhà nước cân bằng"
              },
              {
                "id": "b",
                "text": "Thị trường tiền tệ cân bằng ($M_d = M_s$)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đường IS biểu thị cân bằng thị trường hàng hóa, còn đường LM biểu thị cân bằng thị trường tiền tệ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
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
                "id": "c",
                "text": "4,0"
              },
              {
                "id": "b",
                "text": "2,5"
              },
              {
                "id": "d",
                "text": "5,0"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$k_M = \\frac{1 + c}{c + r} = \\frac{1 + 0{,}25}{0{,}25 + 0{,}25} = \\frac{1{,}25}{0{,}5} = 2{,}5$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "m4_q6",
            "type": "SINGLE_CHOICE",
            "content": "Công cụ chính sách tiền tệ nào được các Ngân hàng Trung ương sử dụng thường xuyên và linh hoạt nhất hằng ngày?",
            "options": [
              {
                "id": "c",
                "text": "Thay đổi thuế thu nhập doanh nghiệp"
              },
              {
                "id": "b",
                "text": "Nghiệp vụ thị trường mở (OMO)"
              },
              {
                "id": "d",
                "text": "In tiền trực tiếp cho ngân sách"
              },
              {
                "id": "a",
                "text": "Thay đổi tỷ lệ dự trữ bắt buộc"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "OMO (mua/bán giấy tờ có giá) cho phép NHTW điều tiết thanh khoản hằng ngày với quy mô linh hoạt và đảo chiều nhanh.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "m4_q7",
            "type": "SINGLE_CHOICE",
            "content": "Cho IS: $Y = 2\\,000 - 100i$ và LM: $Y = 1\\,400 + 50i$. Lãi suất và sản lượng cân bằng là:",
            "options": [
              {
                "id": "a",
                "text": "$i = 4$, $Y = 1\\,600$"
              },
              {
                "id": "b",
                "text": "$i = 12$, $Y = 800$"
              },
              {
                "id": "c",
                "text": "$i = 4$, $Y = 1\\,400$"
              },
              {
                "id": "d",
                "text": "$i = 2$, $Y = 1\\,800$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "2.000 − 100i = 1.400 + 50i nên 600 = 150i, i = 4. Thay vào LM: 1.400 + 200 = 1.600.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          }
        ],
        "shuffleQuestions": true
      },
      "estimatedMinutes": 12,
      "sortOrder": 3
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
      "title": "Bài 5.1: Tỷ giá lên xuống vì đâu?",
      "summary": "Đọc đúng tỷ giá, phân tích cung cầu ngoại tệ, tính tỷ giá thực và so sánh ba chế độ tỷ giá.",
      "contentText": "> Câu hỏi của bài: **tỷ giá USD tăng, ai vui, ai lo? Và vì sao tỷ giá không tự do lên xuống từng phút như giá cổ phiếu?**\n\nHọc xong bài này, bạn phân tích được biến động tỷ giá bằng cung cầu, tính được tỷ giá thực và giải thích được cách ngân hàng trung ương can thiệp *(CLO1, CLO3)*.\n\n## 1. Đọc tỷ giá cho đúng\n\nMôn học này dùng cách yết giá quen thuộc ở Việt Nam: **số đồng Việt Nam đổi một USD**. Ký hiệu $e$.\n\n- $e$ tăng từ 25.000 lên 26.000: cần nhiều đồng hơn để mua 1 USD, vậy **VND mất giá**, USD lên giá.\n- $e$ giảm: VND lên giá.\n\nKhi VND mất giá, hàng Việt rẻ hơn với người nước ngoài nên xuất khẩu có lợi. Hàng nhập đắt hơn nên nhập khẩu bị hạn chế. Doanh nghiệp vay USD phải trả nhiều đồng hơn.\n\n## 2. Cung và cầu ngoại tệ\n\n| Cung USD đến từ | Cầu USD đến từ |\n| :--- | :--- |\n| Xuất khẩu hàng hóa, dịch vụ | Nhập khẩu hàng hóa, dịch vụ |\n| Khách quốc tế đến | Người Việt đi du lịch, du học |\n| Vốn đầu tư nước ngoài vào | Đầu tư ra nước ngoài |\n| Kiều hối | Trả nợ nước ngoài, mua dịch vụ số nước ngoài |\n\nLãi suất cũng rất quan trọng. Khi lãi suất USD tăng trong khi lãi suất VND giữ nguyên, tài sản bằng USD hấp dẫn hơn, cầu USD tăng và tỷ giá chịu áp lực tăng.\n\n> [!EXAMPLE] Ví dụ 1: Tỷ giá cân bằng và can thiệp\n> Gọi $e$ là tỷ giá (nghìn đồng/USD), lượng tính bằng tỷ USD. Cung $Q_s = 2e - 20$, cầu $Q_d = 80 - 2e$.\n> **Cân bằng:** $2e - 20 = 80 - 2e$, suy ra $e = 25$, $Q = 30$.\n> **Nhập khẩu tăng làm cầu thêm 8:** $Q_d = 88 - 2e$. Nếu thả nổi, $4e = 108$, $e = 27$.\n> **Nếu muốn giữ 25:** lượng cầu là 38, lượng cung là 30. Ngân hàng trung ương phải bán ra 8 tỷ USD.\n> **Giới hạn:** dự trữ ngoại hối có hạn. Nếu cầu tiếp tục vượt cung nhiều tháng, không thể giữ mãi.\n\n## 3. Ba chế độ tỷ giá\n\n- **Thả nổi:** thị trường quyết định. Linh hoạt nhưng dễ biến động.\n- **Cố định:** ngân hàng trung ương mua bán ngoại tệ để giữ một mức. Ổn định nhưng tốn dự trữ và mất tự do điều hành lãi suất.\n- **Thả nổi có quản lý:** cho dao động trong giới hạn. Việt Nam công bố **tỷ giá trung tâm** hằng ngày, các ngân hàng giao dịch trong biên độ quanh mức đó.\n\n## 4. Tỷ giá thực\n\nTỷ giá danh nghĩa chưa cho biết hàng Việt có thật sự rẻ hơn không, vì giá cả hai nước cũng thay đổi:\n\n$$e_r = e \\times \\frac{P^*}{P}$$\n\n$P^*$ là mức giá nước ngoài, $P$ là mức giá trong nước. $e_r$ tăng nghĩa là hàng trong nước cạnh tranh hơn về giá.\n\n> [!EXAMPLE] Ví dụ 2: VND mất giá 4%, xuất khẩu lợi được bao nhiêu?\n> Tỷ giá tăng từ 25.000 lên 26.000, giá ở Mỹ tăng 2%, giá ở Việt Nam tăng 5%.\n> **Tính thay đổi của tỷ giá thực:** $1{,}04 \\times 1{,}02/1{,}05 \\approx 1{,}010$.\n> **Đọc kết quả:** sức cạnh tranh về giá chỉ tăng khoảng 1%, vì phần lớn lợi thế bị chi phí trong nước tăng bù mất.\n> **Nếu giá trong nước tăng 8%:** $1{,}04 \\times 1{,}02/1{,}08 \\approx 0{,}982$. Tiền mất giá mà hàng Việt vẫn kém cạnh tranh đi.\n\n**Ngang giá sức mua** (*PPP*) là ý tưởng rằng trong dài hạn, tỷ giá sẽ điều chỉnh để một giỏ hàng có giá như nhau ở hai nước. Trong ngắn hạn, tỷ giá có thể lệch xa mức này.\n\n## Tự kiểm tra trước khi sang bài sau\n\nKhách quốc tế đến Việt Nam tăng mạnh, các yếu tố khác không đổi. Tỷ giá VND/USD có xu hướng tăng hay giảm?\n\n*Đáp án: giảm. Khách mang ngoại tệ đến làm cung USD tăng, VND lên giá.*",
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
      "id": "pub_i05_art2",
      "moduleId": "pub_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Cán cân thanh toán, sổ thu chi của một quốc gia",
      "summary": "Xếp giao dịch vào đúng tài khoản, đọc số liệu ngoại thương Việt Nam và phân tích tác động của phá giá.",
      "contentText": "> Câu hỏi của bài: **Việt Nam xuất khẩu nhiều hơn nhập khẩu. Vậy đô la có chắc chắn dồi dào không?**\n\nHọc xong bài này, bạn hạch toán được giao dịch vào cán cân thanh toán và đánh giá được tình hình đối ngoại của Việt Nam *(CLO1, CLO2, CLO3)*.\n\n## 1. Cấu trúc của cán cân thanh toán\n\n**Cán cân thanh toán** (*BOP*) ghi lại mọi giao dịch kinh tế giữa cư dân trong nước với phần còn lại của thế giới trong một thời kỳ.\n\n**Tài khoản vãng lai** ($CA$) gồm:\n\n- Cán cân thương mại hàng hóa.\n- Cán cân dịch vụ: du lịch, vận tải, phần mềm, quảng cáo số.\n- Thu nhập đầu tư và tiền lương.\n- Chuyển giao vãng lai, trong đó có kiều hối.\n\n**Tài khoản vốn và tài chính** ($KA$) gồm đầu tư trực tiếp, đầu tư chứng khoán, vay và trả nợ.\n\n$$BOP = CA + KA + \\text{sai số}$$\n\n$BOP$ dương thì dự trữ ngoại hối tăng. Âm thì dự trữ giảm.\n\n**Quy tắc dấu:** ngoại tệ **đi vào** ghi dương, ngoại tệ **đi ra** ghi âm.\n\n> [!EXAMPLE] Ví dụ 1: Hạch toán năm giao dịch\n> Trong năm có (tỷ USD): xuất khẩu hàng hóa 400, nhập khẩu hàng hóa 380, thâm hụt dịch vụ 10, lợi nhuận nhà đầu tư nước ngoài chuyển về nước 20, kiều hối nhận về 15, vốn đầu tư trực tiếp vào 25, trả nợ nước ngoài 12.\n> **Tài khoản vãng lai:** $(400 - 380) - 10 - 20 + 15 = 5$.\n> **Tài khoản vốn và tài chính:** $25 - 12 = 13$.\n> **Cán cân thanh toán:** $5 + 13 = 18$. Nếu không có sai số, dự trữ ngoại hối tăng 18 tỷ USD.\n> **Điểm đáng chú ý:** xuất siêu hàng hóa 20 nhưng tài khoản vãng lai chỉ còn 5, vì dịch vụ và lợi nhuận chuyển ra.\n\nĐó là câu trả lời cho câu hỏi đầu bài: thương mại hàng hóa chỉ là một dòng trong sổ.\n\n## 2. Thâm hụt vãng lai có xấu không?\n\nTùy vào lý do. Nhập máy móc để mở rộng sản xuất giống như vay tiền để học nghề, có thể trả được trong tương lai. Nhập hàng tiêu dùng bằng nợ ngắn hạn thì rủi ro hơn nhiều. Khi đánh giá, hãy hỏi: nhập **cái gì**, và bù đắp bằng **nguồn vốn nào**. Vốn đầu tư trực tiếp ổn định hơn vốn vay ngắn hạn.\n\n> [!TIP] Góc nhìn Việt Nam: từ xuất siêu 2025 sang nhập siêu 2026\n> Theo Cục Thống kê, năm 2025 Việt Nam xuất khẩu 475,04 tỷ USD, nhập khẩu 455,01 tỷ USD, xuất siêu hàng hóa 20,03 tỷ USD. Cùng năm, dịch vụ thâm hụt 10,23 tỷ USD.\n> Chín tháng năm 2026, xuất khẩu đạt 434,30 tỷ USD nhưng nhập khẩu lên 453,72 tỷ USD, nhập siêu 19,42 tỷ USD. Khu vực có vốn đầu tư nước ngoài chiếm 80,7% kim ngạch xuất khẩu.\n> Số liệu này cho thấy hai điều: cán cân có thể đảo chiều nhanh, và phần lớn xuất khẩu gắn với doanh nghiệp nước ngoài, nên một phần lợi nhuận sẽ chuyển ra qua mục thu nhập đầu tư.\n> Nguồn: Cục Thống kê, [báo cáo năm 2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/) và [báo cáo 9 tháng năm 2026](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/10/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iii-va-9-thang-nam-2026/).\n\n## 3. Phá giá có chữa được nhập siêu không?\n\nPhá giá làm hàng xuất khẩu rẻ hơn và hàng nhập khẩu đắt hơn, nhưng không phải lúc nào cũng cải thiện cán cân ngay:\n\n- **Ngắn hạn:** hợp đồng đã ký, lượng nhập chưa giảm mà giá đã tăng, cán cân có thể **xấu đi**.\n- **Sau vài quý:** lượng mới thay đổi, cán cân dần tốt lên. Đường đi giống chữ J nên gọi là **hiệu ứng chữ J**.\n- Nếu hàng xuất khẩu dùng nhiều nguyên liệu nhập, chi phí cũng tăng theo, lợi ích bị thu hẹp.\n\n> [!EXAMPLE] Ví dụ 2: Cửa hàng bán hàng nhập khẩu tính lại giá\n> Một cửa hàng trực tuyến nhập tai nghe giá 20 USD. Chi phí khác 100 nghìn đồng mỗi chiếc. Giá bán 750 nghìn đồng.\n> **Khi tỷ giá 25.000:** giá vốn $500 + 100 = 600$ nghìn, lãi 150 nghìn mỗi chiếc.\n> **Khi tỷ giá 26.500:** giá vốn $530 + 100 = 630$ nghìn, lãi 120 nghìn.\n> **Đọc kết quả:** tỷ giá tăng 6% làm lãi giảm 20%, vì biên lợi nhuận mỏng.\n> **Lựa chọn:** tăng giá một phần, đặt hàng trước bằng hợp đồng kỳ hạn, hoặc tìm thêm nguồn trong nước.\n\nNgược lại, một người viết phần mềm nhận lương bằng USD sẽ có thu nhập tính bằng đồng cao hơn. Xuất khẩu dịch vụ số cũng là xuất khẩu, dù không có thùng hàng nào.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Thấy tỷ giá tăng rồi kết luận VND tăng giá.** Tỷ giá VND/USD tăng là VND **mất giá**.\n> **Xếp kiều hối vào tài khoản vốn.** Kiều hối là chuyển giao vãng lai.\n> **Xếp lợi nhuận chuyển về nước của nhà đầu tư vào tài khoản tài chính.** Vốn góp ban đầu là tài khoản tài chính, còn **lợi nhuận** là thu nhập đầu tư, thuộc tài khoản vãng lai.\n\n## Tự kiểm tra cuối chương\n\nTài khoản vãng lai thâm hụt 8 tỷ USD, tài khoản vốn và tài chính thặng dư 5 tỷ USD, không có sai số. Dự trữ ngoại hối thay đổi thế nào?\n\n*Đáp án: cán cân thanh toán là −3 tỷ USD, dự trữ ngoại hối giảm 3 tỷ USD.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Macroeconomics 3e](https://openstax.org/details/books/principles-macroeconomics-3e), chương 10 và chương 16.",
      "config": {},
      "estimatedMinutes": 25,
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
      "id": "pub_i05_quiz",
      "moduleId": "pub_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Ngoại hối & Cán cân Thanh toán (7 câu • 12 phút)",
      "summary": "Phòng thi tính giờ kiểm tra tỷ giá $e$, tỷ giá thực $e_r$, chế độ tỷ giá và cán cân $BOP$.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "m5_q1",
            "type": "SINGLE_CHOICE",
            "content": "Khi tỷ giá $e$ tăng từ 24.000 lên 25.500 VND/USD (các yếu tố khác không đổi), tác động trực tiếp đến thương mại Việt Nam là:",
            "options": [
              {
                "id": "b",
                "text": "Hạn chế xuất khẩu, khuyến khích nhập khẩu"
              },
              {
                "id": "a",
                "text": "Khuyến khích xuất khẩu, hạn chế nhập khẩu"
              },
              {
                "id": "d",
                "text": "Làm VND lên giá so với USD"
              },
              {
                "id": "c",
                "text": "Không ảnh hưởng đến xuất nhập khẩu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "VND giảm giá làm hàng Việt Nam rẻ hơn tương đối bằng USD (tăng xuất khẩu) và hàng nhập khẩu đắt hơn bằng VND (giảm nhập khẩu).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "m5_q2",
            "type": "SINGLE_CHOICE",
            "content": "Hoạt động nào sau đây tạo ra CUNG ngoại tệ trên thị trường ngoại hối Việt Nam?",
            "options": [
              {
                "id": "d",
                "text": "Người Việt đi du lịch châu Âu"
              },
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
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Dòng vốn FDI chảy vào Việt Nam làm tăng lượng ngoại tệ cung ứng trên thị trường trong nước.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "m5_q3",
            "type": "SINGLE_CHOICE",
            "content": "Lượng kiều hối người Việt ở nước ngoài gửi về gia đình được hạch toán vào mục nào của Cán cân thanh toán?",
            "options": [
              {
                "id": "d",
                "text": "Không được ghi nhận"
              },
              {
                "id": "c",
                "text": "Sai số thống kê"
              },
              {
                "id": "a",
                "text": "Cán cân vãng lai (CA)"
              },
              {
                "id": "b",
                "text": "Cán cân vốn (KA)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kiều hối là chuyển giao vãng lai ròng, nằm trong Cán cân vãng lai (Current Account — CA).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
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
                "id": "d",
                "text": "Đóng cửa xuất khẩu"
              },
              {
                "id": "c",
                "text": "Ngừng giao dịch ngoại tệ"
              },
              {
                "id": "b",
                "text": "Bán ngoại tệ ra, làm giảm dự trữ ngoại hối"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cung ngoại tệ vượt cầu nên NHTW mua ngoại tệ để giữ tỷ giá cố định, qua đó tăng dự trữ ngoại hối.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "m5_q5",
            "type": "SINGLE_CHOICE",
            "content": "Nếu lãi suất tại Mỹ tăng mạnh trong khi lãi suất tại Việt Nam giữ nguyên, dòng vốn có xu hướng dịch chuyển làm cầu USD tại Việt Nam tăng và đẩy tỷ giá VND/USD:",
            "options": [
              {
                "id": "c",
                "text": "Luôn đứng yên"
              },
              {
                "id": "b",
                "text": "Giảm xuống (VND lên giá mạnh)"
              },
              {
                "id": "d",
                "text": "Về bằng 0"
              },
              {
                "id": "a",
                "text": "Tăng lên (VND chịu áp lực mất giá)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tài sản định giá bằng USD hấp dẫn hơn làm cầu USD tăng, gây áp lực tăng tỷ giá $e$ (VND mất giá).",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "m5_q6",
            "type": "SINGLE_CHOICE",
            "content": "Doanh nghiệp phần mềm Việt Nam xuất khẩu dịch vụ lập trình sang thị trường châu Âu thu về EUR sẽ được ghi nhận là:",
            "options": [
              {
                "id": "b",
                "text": "Khoản mục âm (-) trong Cán cân vãng lai (CA)"
              },
              {
                "id": "a",
                "text": "Khoản mục dương (+) trong Cán cân vãng lai (CA) và làm tăng cung ngoại tệ"
              },
              {
                "id": "d",
                "text": "Làm tăng cầu ngoại tệ"
              },
              {
                "id": "c",
                "text": "Khoản mục âm (-) trong Cán cân vốn (KA)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Xuất khẩu dịch vụ số mang ngoại tệ về nước nên ghi dương (+) trong CA và tăng cung ngoại tệ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "m5_q7",
            "type": "SINGLE_CHOICE",
            "content": "Tỷ giá tăng 5%, giá nước ngoài tăng 3%, giá trong nước tăng 9%. Sức cạnh tranh về giá của hàng trong nước thay đổi thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Giảm khoảng 1%"
              },
              {
                "id": "c",
                "text": "Tăng khoảng 8%"
              },
              {
                "id": "b",
                "text": "Tăng khoảng 5%"
              },
              {
                "id": "d",
                "text": "Giảm khoảng 9%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "1,05 × 1,03 / 1,09 ≈ 0,992, tức tỷ giá thực giảm khoảng 1%. Giá trong nước tăng nhanh hơn đã xóa hết lợi thế từ việc mất giá.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          }
        ],
        "shuffleQuestions": true
      },
      "estimatedMinutes": 12,
      "sortOrder": 3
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
      "title": "Bài 6.1: Tổng cầu, tổng cung và mức giá chung",
      "summary": "Giải thích hình dạng AD, SAS, LAS và phân biệt trượt dọc với dịch chuyển.",
      "contentText": "> Câu hỏi của bài: **đường cầu của một món hàng dốc xuống vì có hàng thay thế. Nhưng khi giá của mọi thứ cùng tăng, thì vì sao người ta vẫn mua ít đi?**\n\nHọc xong bài này, bạn giải thích được ba đường của mô hình AS–AD và biết điều gì làm từng đường dịch chuyển *(CLO1, CLO4)*.\n\n## 1. Tổng cầu\n\n**Tổng cầu** ($AD$) là lượng hàng hóa, dịch vụ mà hộ gia đình, doanh nghiệp, chính phủ và nước ngoài muốn mua tại mỗi **mức giá chung**. Đường này dốc xuống vì ba hiệu ứng:\n\n- **Hiệu ứng của cải:** giá tăng làm số tiền đang giữ mua được ít hơn, tiêu dùng giảm.\n- **Hiệu ứng lãi suất:** giá tăng làm cần nhiều tiền hơn để giao dịch, lãi suất tăng, đầu tư giảm.\n- **Hiệu ứng ngoại thương:** giá trong nước tăng làm hàng nội kém cạnh tranh, xuất khẩu ròng giảm.\n\n**AD dịch chuyển sang phải** khi chi tiêu tăng vì lý do **không phải giá**: thuế giảm, đầu tư công tăng, lãi suất điều hành giảm, người dân lạc quan hơn, nước ngoài mua nhiều hơn.\n\n## 2. Tổng cung dài hạn\n\nTrong dài hạn, giá và lương điều chỉnh đầy đủ. Sản lượng phụ thuộc vào **nguồn lực thật**: lao động, vốn, tài nguyên và công nghệ. Vì vậy $LAS$ thẳng đứng tại $Y_p$. Giá gấp đôi mà nhà máy, con người không đổi thì sản lượng dài hạn cũng không đổi.\n\nLAS dịch phải khi năng lực sản xuất tăng: thêm lao động có kỹ năng, thêm máy móc, công nghệ tốt hơn, thủ tục thông thoáng hơn. Đây chính là **tăng trưởng dài hạn**.\n\n## 3. Tổng cung ngắn hạn\n\n$SAS$ dốc lên. Trong ngắn hạn, lương và nhiều chi phí được ấn định theo hợp đồng. Khi giá bán tăng mà lương chưa tăng, doanh nghiệp có lời hơn nên sản xuất thêm.\n\n$SAS$ dịch **trái** khi chi phí sản xuất tăng: giá dầu, giá điện, tiền lương, tỷ giá làm nguyên liệu nhập đắt lên, hoặc khi mọi người **kỳ vọng** lạm phát cao hơn.\n\n| Sự kiện | Đường dịch chuyển | Hướng |\n| :--- | :--- | :--- |\n| Chính phủ tăng đầu tư công | AD | Phải |\n| Ngân hàng trung ương tăng lãi suất | AD | Trái |\n| Giá dầu thế giới tăng mạnh | SAS | Trái |\n| Lao động được đào tạo tốt hơn | LAS và SAS | Phải |\n| Kinh tế các nước mua hàng suy thoái | AD | Trái |\n\n> [!EXAMPLE] Ví dụ 1: Tìm cân bằng bằng đại số\n> Cho $AD: Y = 2\\,000 - 5P$ và $SAS: Y = 1\\,000 + 5P$, sản lượng tiềm năng $Y_p = 1\\,500$.\n> **Cân bằng:** $2\\,000 - 5P = 1\\,000 + 5P$, suy ra $P = 100$, $Y = 1\\,500$.\n> **Đọc kết quả:** sản lượng đúng bằng tiềm năng, nền kinh tế ở trạng thái cân bằng dài hạn.\n> **Nếu AD tăng 100:** $2\\,100 - 5P = 1\\,000 + 5P$, suy ra $P = 110$, $Y = 1\\,550$. Sản lượng vượt tiềm năng 50 và giá tăng 10%.\n\n> [!EXAMPLE] Ví dụ 2: Dịch chuyển hay trượt dọc?\n> **(a) Mức giá chung giảm, người dân mua nhiều hơn:** trượt dọc AD.\n> **(b) Chính phủ giảm thuế giá trị gia tăng, sức mua tăng:** AD sang phải. Nếu thuế làm chi phí và giá bán giảm, SAS cũng có thể sang phải.\n> **(c) Bão làm hỏng nhà máy và đường sá:** SAS sang trái. Nếu thiệt hại lớn và kéo dài, LAS cũng sang trái.\n> **Nguyên tắc:** chỉ thay đổi của **mức giá chung** mới gây trượt dọc.\n\n## 4. Nền kinh tế số nằm ở đâu trong mô hình?\n\nQuảng cáo và khuyến mãi trực tuyến chủ yếu làm **AD** thay đổi, hoặc chỉ chuyển chi tiêu từ cửa hàng này sang cửa hàng khác. Còn tự động hóa, phần mềm quản lý và kỹ năng số làm tăng năng suất, đẩy **LAS** sang phải. Vì vậy muốn tăng trưởng lâu dài mà ít lạm phát, đầu tư vào năng suất quan trọng hơn kích thích mua sắm.\n\n## Tự kiểm tra trước khi sang bài sau\n\nVND mất giá mạnh ở một nước nhập nhiều nguyên liệu. AD và SAS thay đổi thế nào?\n\n*Đáp án: xuất khẩu có lợi, nhập khẩu giảm nên AD sang phải; nguyên liệu nhập đắt lên nên SAS sang trái. Cả hai cùng đẩy giá lên, còn sản lượng chưa kết luận được.*",
      "config": {},
      "estimatedMinutes": 30,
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
      "id": "pub_i06_art2",
      "moduleId": "pub_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Cú sốc và chính sách ổn định",
      "summary": "Phân tích cú sốc cầu, cú sốc cung, cơ chế tự điều chỉnh và lựa chọn chính sách.",
      "contentText": "> Câu hỏi của bài: **vì sao suy thoái do thiếu cầu thì dễ chữa, còn suy thoái do giá dầu lại khó hơn nhiều?**\n\nHọc xong bài này, bạn phân tích được một cú sốc theo bốn bước và đề xuất được chính sách kèm tác dụng phụ *(CLO1, CLO3, CLO5)*.\n\n## 1. Bốn bước phân tích một cú sốc\n\n1. Cú sốc tác động vào đường nào: AD, SAS hay LAS?\n2. Đường đó dịch sang trái hay phải?\n3. $P$ và $Y$ ngắn hạn thay đổi ra sao so với $Y_p$?\n4. Nếu không can thiệp, dài hạn sẽ thế nào? Nếu can thiệp thì đánh đổi gì?\n\n## 2. Cú sốc cầu\n\nXuất khẩu giảm mạnh, AD sang trái. Cả giá và sản lượng giảm, thất nghiệp tăng.\n\n**Tự điều chỉnh:** thất nghiệp cao làm lương tăng chậm lại, chi phí giảm, SAS dần sang phải cho đến khi sản lượng trở về tiềm năng với mức giá thấp hơn. Nhưng quá trình có thể rất lâu và nhiều người mất việc trong thời gian chờ.\n\n**Can thiệp:** chính sách mở rộng đưa AD trở lại. Ở đây hai mục tiêu cùng chiều: sản lượng tăng và giá trở về mức cũ. Đó là lý do cú sốc cầu dễ xử lý hơn.\n\n## 3. Cú sốc cung\n\n> [!EXAMPLE] Ví dụ 1: Giá dầu tăng vọt\n> Tiếp tục mô hình Bài 6.1: $AD: Y = 2\\,000 - 5P$, $SAS: Y = 1\\,000 + 5P$, $Y_p = 1\\,500$. Giá dầu làm SAS thành $Y = 900 + 5P$.\n> **Cân bằng mới:** $2\\,000 - 5P = 900 + 5P$, suy ra $P = 110$, $Y = 1\\,450$.\n> **Kết quả:** giá tăng 10%, sản lượng giảm 50. Vừa lạm phát vừa suy giảm, gọi là **lạm phát đình đốn**.\n> **Phương án A, kích cầu để giữ việc làm:** AD thành $Y = 2\\,100 - 5P$, suy ra $P = 120$, $Y = 1\\,500$. Sản lượng phục hồi nhưng giá tăng tổng cộng 20%.\n> **Phương án B, thắt chặt để giữ giá 100:** cần AD thành $Y = 1\\,900 - 5P$, khi đó $P = 100$, $Y = 1\\,400$. Giá ổn định nhưng sản lượng giảm 100.\n> **Phương án C, giảm chi phí:** giảm thuế nhiên liệu, đa dạng nguồn năng lượng để đưa SAS trở lại. Không phải đánh đổi giữa giá và sản lượng, nhưng làm chậm hơn và ngân sách hụt thu.\n\nKhông có phương án nào đúng tuyệt đối. Người phân tích có trách nhiệm phải nêu rõ **ai chịu thiệt** trong mỗi phương án: người thu nhập thấp chịu lạm phát nặng nhất, người lao động chịu suy giảm nặng nhất.\n\n## 4. Nền kinh tế nóng\n\nKhi $Y > Y_p$, doanh nghiệp tranh nhau lao động, lương tăng, SAS dần sang trái. Cuối cùng sản lượng trở về tiềm năng với mức giá **cao hơn**. Vì vậy kích cầu mãi không giúp sản lượng cao hơn tiềm năng trong dài hạn, chỉ làm giá tăng.\n\n> [!EXAMPLE] Ví dụ 2: Kích cầu khi đã đủ việc làm\n> AD tăng lên $Y = 2\\,100 - 5P$, ngắn hạn $P = 110$, $Y = 1\\,550$ như Bài 6.1.\n> **Dài hạn:** sản lượng trở về 1.500. Thay vào AD: $1\\,500 = 2\\,100 - 5P$, suy ra $P = 120$.\n> **So sánh với ban đầu:** sản lượng không đổi, giá tăng 20%.\n> **Kết luận:** thời điểm quan trọng không kém liều lượng. Cùng một gói kích cầu, tốt khi suy thoái, có hại khi nền kinh tế đã nóng.\n\n## 5. Khó khăn của chính sách trong thực tế\n\n- **Độ trễ:** mất thời gian để có số liệu, ra quyết định và phát huy tác dụng.\n- **Không chắc chắn:** $Y_p$ chỉ ước lượng được.\n- **Giới hạn:** nợ công, dự trữ ngoại hối, niềm tin của người dân.\n\nPhối hợp hai chính sách giúp giảm tác dụng phụ. Ví dụ, đầu tư công vào hạ tầng vừa đẩy AD trước mắt, vừa đẩy LAS về sau.\n\n> [!TIP] Góc nhìn Việt Nam: tăng trưởng cao hơn, giá cũng tăng nhanh hơn\n> Chín tháng năm 2026, GDP Việt Nam tăng 9,01%, riêng quý III tăng 9,95%. Cùng thời gian, chỉ số giá tiêu dùng bình quân tăng 4,52%, cao hơn mức 3,31% của cả năm 2025, và riêng tháng 9 tăng 5,08% so với cùng kỳ.\n> Tăng trưởng và lạm phát cùng tăng phù hợp với tình huống AD dịch phải. Nhưng số liệu này chưa đủ để kết luận: cần xem thêm giá năng lượng, học phí, tỷ giá để tách phần do phía cung. Hãy tập thói quen nêu cách giải thích thay thế.\n> Nguồn: [Cục Thống kê, báo cáo 9 tháng năm 2026](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/10/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iii-va-9-thang-nam-2026/).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Dịch LAS khi giá dầu tăng tạm thời.** Cú sốc chi phí tạm thời chỉ dịch **SAS**.\n> **Kết luận kích cầu luôn làm sản lượng tăng lâu dài.** Trong dài hạn, sản lượng quay về tiềm năng.\n> **Chỉ nêu lợi ích của chính sách.** Bài phân tích tốt luôn có phần đánh đổi.\n\n## Tự kiểm tra cuối chương\n\n$AD: Y = 1\\,800 - 4P$, $SAS: Y = 600 + 4P$, $Y_p = 1\\,300$. Nền kinh tế đang ở trạng thái nào, nên dùng chính sách gì?\n\n*Đáp án: P = 150, Y = 1.200, thấp hơn tiềm năng 100. Nền kinh tế thiếu cầu, phù hợp với chính sách mở rộng.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Macroeconomics 3e](https://openstax.org/details/books/principles-macroeconomics-3e), chương 11 đến chương 13.",
      "config": {},
      "estimatedMinutes": 30,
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
      "id": "pub_i06_assign",
      "moduleId": "pub_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Giữa kỳ (20% — Tuần 5–7): Phân tích cú sốc AS–AD & Chính sách điều tiết",
      "summary": "Nộp link bài phân tích (Docs/Slides) về một cú sốc cung hoặc cầu thực tế và giải pháp tài khóa – tiền tệ.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung và lập luận phải do bạn viết. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\nĐề bài Giữa kỳ (Đóng góp CLO3, CLO4, CLO5):\n1. Chọn 1 tình huống vĩ mô thực tế (VD: Giá năng lượng toàn cầu tăng mạnh, hoặc NHTW hạ lãi suất điều hành hỗ trợ doanh nghiệp chuyển đổi số).\n2. Sử dụng mô hình Tổng cung – Tổng cầu ($AS - AD$) vẽ sơ đồ và giải thích sự thay đổi của mức giá chung $P$ và sản lượng $Y$ trong ngắn hạn.\n3. Đề xuất phối hợp Chính sách Tài khóa và Chính sách Tiền tệ để ổn định kinh tế vĩ mô, đồng thời nêu khuyến nghị cho doanh nghiệp kinh tế số.\n\n---\n📋 RUBRIC CHẤM ĐIỂM BÀI TẬP (6 tiêu chí theo Đề cương 000841):\n• Format & trình bày (10%): Bố cục logic, font chữ nhất quán, không lỗi chính tả.\n• Hiểu & đáp ứng yêu cầu (15%): Trả lời toàn diện, đúng trọng tâm câu hỏi.\n• Áp dụng kiến thức đã học (20%): Vận dụng chính xác công thức & lý thuyết kinh tế vĩ mô.\n• Phân tích, lập luận & tư duy (20%): Lập luận chặt chẽ, có nhận định cá nhân.\n• Minh chứng & ví dụ thực tế (15%): Số liệu/ví dụ thực tế Việt Nam hoặc kinh tế số thuyết phục.\n• Tính sáng tạo, trung thực (20%): Không sao chép 100% từ AI hoặc nguồn khác.",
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
      "sortOrder": 3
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
      "title": "Quiz Chương 6: Tổng cung – Tổng cầu (8 câu • 14 phút)",
      "summary": "Phòng thi tính giờ kiểm tra nhận diện dịch chuyển đường AD, SAS, LAS và cú sốc vĩ mô.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 14,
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
                "id": "d",
                "text": "Dốc lên với độ dốc 45 độ"
              },
              {
                "id": "c",
                "text": "Thẳng đứng tại mức sản lượng tiềm năng $Y_p$"
              },
              {
                "id": "b",
                "text": "Nằm ngang"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Trong dài hạn, sản lượng chỉ phụ thuộc vào năng lực sản xuất thực ($K, L, R, T$) nên $LAS$ thẳng đứng tại $Y_p$.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "m6_q2",
            "type": "SINGLE_CHOICE",
            "content": "Cú sốc giá dầu thế giới tăng đột biến làm đường nào dịch chuyển và gây hệ quả gì trong ngắn hạn?",
            "options": [
              {
                "id": "b",
                "text": "AD dịch chuyển sang phải: sản lượng tăng và mức giá tăng"
              },
              {
                "id": "a",
                "text": "SAS dịch chuyển sang trái: sản lượng giảm và mức giá chung tăng"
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
            "explanation": "Chi phí đầu vào tăng làm $SAS$ dịch trái, gây lạm phát đình đốn (giá tăng, sản lượng giảm).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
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
                "id": "d",
                "text": "Không tác động đến năng lực sản xuất"
              },
              {
                "id": "c",
                "text": "Đường AD dịch chuyển sang trái"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tiến bộ công nghệ ($T$) mở rộng năng lực sản xuất dài hạn nên $LAS$ dịch phải.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "m6_q4",
            "type": "SINGLE_CHOICE",
            "content": "Khi nền kinh tế đang suy thoái ($Y < Y_p$), giải pháp nào đẩy đường $AD$ dịch chuyển sang phải?",
            "options": [
              {
                "id": "d",
                "text": "Tăng lãi suất điều hành"
              },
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
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Giảm thuế và mở rộng cung tiền là chính sách kích cầu mở rộng, đẩy $AD$ sang phải.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "m6_q5",
            "type": "SINGLE_CHOICE",
            "content": "Khi nền kinh tế đang ở trạng thái tăng trưởng nóng ($Y > Y_p$) và lạm phát cao, chính sách phù hợp để ổn định giá là:",
            "options": [
              {
                "id": "d",
                "text": "Tăng mạnh trợ cấp tiêu dùng"
              },
              {
                "id": "c",
                "text": "Hạ lãi suất điều hành xuống mức 0%"
              },
              {
                "id": "a",
                "text": "Kéo đường $AD$ sang trái bằng chính sách tài khóa/tiền tệ thắt chặt"
              },
              {
                "id": "b",
                "text": "Đẩy đường $AD$ sang phải bằng cách tăng chi tiêu công"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi $Y > Y_p$, cần chính sách thắt chặt (giảm $G$, tăng $T$, tăng lãi suất) để kéo $AD$ sang trái hạ nhiệt lạm phát.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "m6_q6",
            "type": "SINGLE_CHOICE",
            "content": "Hiệu ứng nào sau đây KHÔNG nằm trong 3 hiệu ứng giải thích độ dốc xuống của đường Tổng cầu ($AD$)?",
            "options": [
              {
                "id": "c",
                "text": "Hiệu ứng tỷ giá"
              },
              {
                "id": "b",
                "text": "Hiệu ứng lãi suất"
              },
              {
                "id": "d",
                "text": "Hiệu ứng tiền lương cứng nhắc"
              },
              {
                "id": "a",
                "text": "Hiệu ứng của cải"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Tiền lương cứng nhắc giải thích độ dốc LÊN của đường Tổng cung ngắn hạn ($SAS$), không phải đường $AD$.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "m6_q7",
            "type": "SINGLE_CHOICE",
            "content": "Cho $AD: Y = 1\\,600 - 4P$, $SAS: Y = 400 + 4P$. Chi phí tăng làm SAS thành $Y = 240 + 4P$. Mức giá và sản lượng thay đổi thế nào?",
            "options": [
              {
                "id": "b",
                "text": "Giá từ 150 xuống 130, sản lượng từ 1.000 lên 1.080"
              },
              {
                "id": "d",
                "text": "Giá giữ 150, sản lượng từ 1.000 xuống 840"
              },
              {
                "id": "c",
                "text": "Giá từ 150 lên 170, sản lượng từ 1.000 lên 1.080"
              },
              {
                "id": "a",
                "text": "Giá từ 150 lên 170, sản lượng từ 1.000 xuống 920"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ban đầu 1.600 − 4P = 400 + 4P nên P = 150, Y = 1.000. Sau đó 1.600 − 4P = 240 + 4P nên P = 170, Y = 920. Đây là lạm phát đình đốn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "m6_q8",
            "type": "SINGLE_CHOICE",
            "content": "Nền kinh tế đang ở mức sản lượng tiềm năng, lạm phát 6%. Một ứng viên hứa sẽ tăng mạnh trợ cấp tiêu dùng để \"sản lượng tăng mãi\". Nhận xét nào đúng nhất theo mô hình AS–AD?",
            "options": [
              {
                "id": "d",
                "text": "Tổng cung dài hạn sẽ dịch sang phải nhờ trợ cấp tiêu dùng"
              },
              {
                "id": "a",
                "text": "Trong dài hạn sản lượng trở về tiềm năng, còn mức giá cao hơn"
              },
              {
                "id": "c",
                "text": "Lạm phát sẽ giảm vì người dân có thêm tiền"
              },
              {
                "id": "b",
                "text": "Sản lượng sẽ tăng vĩnh viễn vì tổng cầu tăng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trợ cấp tiêu dùng đẩy AD sang phải. Khi đã ở mức tiềm năng, chi phí tăng dần kéo SAS sang trái, sản lượng quay về tiềm năng với giá cao hơn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          }
        ],
        "shuffleQuestions": true
      },
      "estimatedMinutes": 14,
      "sortOrder": 4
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
      "title": "Bài 7.1: Ai được tính là thất nghiệp?",
      "summary": "Tính các chỉ tiêu lao động, phân loại thất nghiệp và phân tích tiền lương cứng nhắc.",
      "contentText": "> Câu hỏi của bài: **sinh viên năm cuối chưa có việc làm có phải là người thất nghiệp không?**\n\nHọc xong bài này, bạn tính đúng tỷ lệ thất nghiệp, xếp đúng loại thất nghiệp và dùng được cung cầu lao động để giải thích *(CLO1, CLO2)*.\n\n## 1. Đo lường thất nghiệp\n\nDân số trong độ tuổi lao động chia thành ba nhóm:\n\n- **Có việc làm** ($E$).\n- **Thất nghiệp** ($U$): không có việc, **đang tìm việc** và sẵn sàng làm.\n- **Ngoài lực lượng lao động:** sinh viên chưa tìm việc, người nội trợ, người nghỉ hưu, người đã thôi tìm việc.\n\n$$L = E + U \\qquad u = \\frac{U}{L} \\times 100\\%$$\n\nSinh viên chỉ học và chưa tìm việc thì không phải người thất nghiệp. Sinh viên đang nộp hồ sơ và sẵn sàng đi làm thì có.\n\n> [!EXAMPLE] Ví dụ 1: Tính và nhìn thấy điều con số không nói\n> Một tỉnh có 1 triệu người trong độ tuổi lao động: 760 nghìn có việc, 40 nghìn đang tìm việc, 200 nghìn ngoài lực lượng lao động.\n> **Lực lượng lao động:** $760 + 40 = 800$ nghìn. **Tỷ lệ thất nghiệp:** $40/800 = 5\\%$.\n> **Tỷ lệ tham gia lực lượng lao động:** $800/1\\,000 = 80\\%$.\n> **Tình huống:** 20 nghìn người nản lòng, ngừng tìm việc. Thất nghiệp còn 20 nghìn, lực lượng lao động 780 nghìn, tỷ lệ giảm còn khoảng 2,6%.\n> **Bài học:** tỷ lệ thất nghiệp giảm mà không ai có thêm việc làm. Luôn xem kèm tỷ lệ tham gia và số việc làm.\n\n## 2. Ba loại thất nghiệp\n\n| Loại | Nguyên nhân | Cách giảm |\n| :--- | :--- | :--- |\n| Cọ xát | Đang chuyển việc, mới ra trường | Thông tin việc làm tốt hơn |\n| Cơ cấu | Kỹ năng không khớp, công nghệ thay đổi | Đào tạo lại |\n| Chu kỳ | Suy thoái, thiếu cầu | Chính sách mở rộng |\n\n**Thất nghiệp tự nhiên** gồm cọ xát và cơ cấu. Khi nền kinh tế ở mức tiềm năng, thất nghiệp **không** bằng 0 mà bằng mức tự nhiên.\n\nTự động hóa và trí tuệ nhân tạo làm một số việc lặp lại biến mất, trong khi tạo ra việc mới đòi hỏi kỹ năng khác. Người mất việc không tự động phù hợp với việc mới. Đó là thất nghiệp cơ cấu, kích cầu không chữa được, đào tạo mới chữa được.\n\n## 3. Cung, cầu lao động và tiền lương\n\nDoanh nghiệp thuê ít hơn khi lương **thực** cao hơn, nên cầu lao động dốc xuống. Người lao động thường muốn làm nhiều hơn khi lương thực cao hơn, nên cung dốc lên.\n\nNếu lương **linh hoạt**, thị trường tự về cân bằng. Nhưng trong thực tế lương thường **cứng nhắc**, nhất là theo chiều giảm, do hợp đồng, lương tối thiểu, thương lượng tập thể, hoặc do doanh nghiệp chủ động trả cao để giữ người.\n\n> [!EXAMPLE] Ví dụ 2: Lương cao hơn cân bằng\n> Cầu lao động $L_d = 80 - 2W$, cung $L_s = 20 + 2W$ ($L$ tính bằng nghìn người, $W$ là triệu đồng/tháng).\n> **Cân bằng:** $W = 15$, $L = 50$ nghìn người.\n> **Lương giữ ở mức 17:** $L_d = 46$, $L_s = 54$. Thừa 8 nghìn người, tỷ lệ $8/54 \\approx 14{,}8\\%$.\n> **Đọc kết quả:** 8 nghìn gồm 4 nghìn mất việc và 4 nghìn mới muốn đi làm vì lương hấp dẫn hơn.\n> **Lưu ý:** 46 nghìn người còn việc có thu nhập cao hơn. Đánh giá chính sách lương cần xem cả hai phía, và kết quả thực tế còn phụ thuộc vào năng suất và sức mạnh thương lượng của doanh nghiệp.\n\n> [!TIP] Góc nhìn Việt Nam: thất nghiệp thấp, nhưng câu chuyện chưa hết\n> Theo Cục Thống kê, năm 2025 tỷ lệ thất nghiệp trong độ tuổi lao động là 2,22%, khu vực thành thị 2,51%, nông thôn 2,02%. Tỷ lệ thiếu việc làm là 1,65%. Năng suất lao động đạt 245,0 triệu đồng mỗi lao động.\n> Tỷ lệ thất nghiệp thấp một phần vì người thu nhập thấp không thể ở nhà chờ việc: họ nhận việc bấp bênh, bán hàng nhỏ hoặc chạy xe. Vì vậy khi đánh giá thị trường lao động Việt Nam, hãy xem thêm thu nhập, năng suất và chất lượng việc làm.\n> Nguồn: [Cục Thống kê, báo cáo năm 2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).\n\n## Tự kiểm tra trước khi sang bài sau\n\nMột kế toán nghỉ việc vì phần mềm thay thế công việc nhập liệu và chưa biết dùng công cụ phân tích dữ liệu. Đây là loại thất nghiệp nào?\n\n*Đáp án: thất nghiệp cơ cấu, vì kỹ năng không còn khớp với nhu cầu. Giải pháp phù hợp là đào tạo lại.*",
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
      "id": "pub_i07_art2",
      "moduleId": "pub_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Lạm phát và những người bị móc túi âm thầm",
      "summary": "Tính lạm phát, phân biệt nguyên nhân, tác hại và dùng phương trình Fisher.",
      "contentText": "> Câu hỏi của bài: **gửi tiết kiệm 5% một năm, lạm phát 6%. Sau một năm bạn giàu lên hay nghèo đi?**\n\nHọc xong bài này, bạn tính được lạm phát, lãi suất thực và chỉ ra ai được, ai mất khi giá tăng *(CLO1, CLO3, CLO4)*.\n\n## 1. Đo lường lạm phát\n\n**Lạm phát** là sự tăng lên của **mức giá chung**, kéo dài theo thời gian. Giá một món tăng chưa phải là lạm phát.\n\nThước đo phổ biến là **chỉ số giá tiêu dùng** (CPI), tính theo chi phí của một giỏ hàng cố định:\n\n$$\\pi = \\frac{CPI_t - CPI_{t-1}}{CPI_{t-1}} \\times 100\\%$$\n\n> [!EXAMPLE] Ví dụ 1: Lập CPI cho sinh viên\n> Giỏ hàng mỗi tháng: 60 bữa ăn và 40 lít xăng. Năm gốc: bữa ăn 35 nghìn, xăng 20 nghìn. Năm nay: bữa ăn 40 nghìn, xăng 21 nghìn.\n> **Chi phí năm gốc:** $60 \\times 35 + 40 \\times 20 = 2\\,100 + 800 = 2\\,900$ nghìn đồng.\n> **Chi phí năm nay:** $60 \\times 40 + 40 \\times 21 = 2\\,400 + 840 = 3\\,240$ nghìn đồng.\n> **CPI:** $3\\,240/2\\,900 \\times 100 \\approx 111{,}7$. Lạm phát của sinh viên này là 11,7%.\n> **Nếu báo chí nói lạm phát 4%:** không ai sai. Giỏ hàng của bạn khác giỏ hàng trung bình, bạn chi nhiều cho ăn uống hơn.\n\nCPI khác chỉ số giảm phát GDP: CPI tính hàng **tiêu dùng**, kể cả hàng nhập khẩu. Chỉ số giảm phát tính mọi thứ **sản xuất trong nước**.\n\n**Lạm phát cơ bản** loại bỏ các mặt hàng biến động mạnh như lương thực, năng lượng, để thấy xu hướng dài hơn.\n\n## 2. Nguyên nhân\n\n- **Cầu kéo:** AD tăng nhanh hơn khả năng sản xuất. Giá tăng, sản lượng tăng trong ngắn hạn.\n- **Chi phí đẩy:** SAS dịch trái. Giá tăng, sản lượng giảm.\n- **Kỳ vọng:** ai cũng nghĩ giá sẽ tăng nên tăng giá, tăng lương trước. Lạm phát tự nuôi chính nó.\n- **Tiền tăng quá nhanh** trong thời gian dài.\n\nMuốn đoán nguyên nhân, hãy nhìn sản lượng: giá tăng cùng sản lượng tăng thì nghiêng về cầu kéo, giá tăng cùng sản lượng giảm thì nghiêng về chi phí đẩy.\n\n## 3. Lãi suất thực và phương trình Fisher\n\n$$r \\approx i - \\pi$$\n\n$i$ là lãi suất danh nghĩa, $r$ là lãi suất thực. Gửi 5%, lạm phát 6% thì lãi suất thực là −1%: số tiền nhiều hơn nhưng mua được ít hơn.\n\n> [!EXAMPLE] Ví dụ 2: Lạm phát ngoài dự kiến chuyển tiền từ ai sang ai?\n> An cho Bình vay 100 triệu đồng, lãi 8% một năm, cả hai dự kiến lạm phát 3%.\n> **Lãi suất thực dự kiến:** $8\\% - 3\\% = 5\\%$.\n> **Lạm phát thực tế 7%:** lãi suất thực còn 1%. Bình được lợi, An thiệt so với dự kiến 4 điểm phần trăm, khoảng 4 triệu đồng.\n> **Lạm phát thực tế 1%:** lãi suất thực là 7%. Người đi vay thiệt.\n> **Nếu lạm phát 7% được đoán trước:** An sẽ đòi lãi 12%. Không ai bị bất ngờ. Phần gây xáo trộn là lạm phát **ngoài dự kiến**.\n\n## 4. Tác hại của lạm phát\n\n- **Phân phối lại thu nhập** một cách ngẫu nhiên: người đi vay lãi suất cố định được lợi, người gửi tiết kiệm và người hưởng lương cố định thiệt.\n- **Khó tính toán:** doanh nghiệp không biết giá tăng vì khách thích hay vì mọi giá đều tăng.\n- **Chi phí điều chỉnh:** in lại bảng giá, đàm phán lại hợp đồng.\n- **Người nghèo chịu nặng hơn**, vì chi phần lớn thu nhập cho lương thực, nhà ở và có ít tài sản để phòng vệ.\n\nLạm phát thấp, ổn định không đáng lo. **Giảm phát**, tức mức giá chung giảm kéo dài, còn có thể nguy hiểm: người ta hoãn mua sắm chờ giá rẻ hơn, doanh nghiệp giảm sản xuất, và gánh nặng nợ thực tăng lên.\n\n## Tự kiểm tra trước khi sang bài sau\n\nLương tăng từ 10 lên 10,6 triệu đồng, lạm phát 4,5%. Sức mua thay đổi thế nào?\n\n*Đáp án: lương danh nghĩa tăng 6%, trừ lạm phát 4,5% thì sức mua tăng khoảng 1,5% (tính chính xác 1,06/1,045 − 1 ≈ 1,4%).*",
      "config": {},
      "estimatedMinutes": 25,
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
      "id": "pub_i07_art3",
      "moduleId": "pub_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.3: Đường Phillips, chọn lạm phát hay thất nghiệp?",
      "summary": "Phân tích đánh đổi ngắn hạn, vai trò của kỳ vọng và bài học cho chính sách.",
      "contentText": "> Câu hỏi của bài: **có thể chấp nhận lạm phát cao hơn một chút để đổi lấy nhiều việc làm hơn mãi mãi không?**\n\nHọc xong bài này, bạn dùng được đường Phillips có kỳ vọng và giải thích được vì sao sự đánh đổi không kéo dài *(CLO1, CLO3, CLO4, CLO5)*.\n\n## 1. Đánh đổi trong ngắn hạn\n\nKhi AD tăng, doanh nghiệp thuê thêm người và giá tăng. Thất nghiệp giảm đi cùng lạm phát cao hơn. **Đường Phillips ngắn hạn** vì vậy dốc xuống:\n\n$$\\pi = \\pi^e - \\beta(u - u_n)$$\n\n$\\pi^e$ là lạm phát kỳ vọng, $u_n$ là thất nghiệp tự nhiên, $\\beta$ cho biết lạm phát nhạy thế nào với thất nghiệp.\n\n## 2. Vì sao dài hạn không còn đánh đổi?\n\n> [!EXAMPLE] Ví dụ 1: Ép thất nghiệp thấp hơn mức tự nhiên\n> Cho $\\pi = \\pi^e - 0{,}5(u - 4)$, kỳ vọng ban đầu 3%, thất nghiệp tự nhiên 4%. Chính phủ muốn giữ thất nghiệp ở 3%.\n> **Năm 1:** $\\pi = 3 - 0{,}5(3 - 4) = 3{,}5\\%$. Có vẻ rẻ.\n> **Năm 2:** người dân đã quen và kỳ vọng 3,5%. Lạm phát thành $3{,}5 + 0{,}5 = 4\\%$.\n> **Năm 3:** kỳ vọng 4%, lạm phát 4,5%.\n> **Kết luận:** muốn giữ thất nghiệp thấp hơn mức tự nhiên, lạm phát phải **tăng dần mỗi năm**. Khi dừng lại, thất nghiệp trở về 4% nhưng lạm phát đã cao hơn trước.\n\nĐó là lý do **đường Phillips dài hạn thẳng đứng** tại $u_n$. Nó là mặt kia của đường LAS thẳng đứng ở Chương 6.\n\n## 3. Chi phí giảm lạm phát\n\n> [!EXAMPLE] Ví dụ 2: Đưa lạm phát từ 8% về 4%\n> Dùng cùng phương trình, kỳ vọng hiện tại 8%.\n> **Nếu kỳ vọng không đổi:** $4 = 8 - 0{,}5(u - 4)$, suy ra $u = 12\\%$. Rất nhiều người mất việc.\n> **Nếu làm trong nhiều năm:** mỗi năm giảm 1 điểm, thất nghiệp cần ở mức 6% mỗi năm, kéo dài bốn năm.\n> **Nếu người dân tin cam kết và hạ kỳ vọng xuống 5%:** $4 = 5 - 0{,}5(u - 4)$, suy ra $u = 6\\%$ trong một năm.\n> **Bài học:** **uy tín** của cơ quan điều hành giúp giảm lạm phát với chi phí thấp hơn nhiều.\n\nVì vậy số liệu minh bạch và lời nói nhất quán cũng là một công cụ chính sách. Người làm truyền thông đưa tin sai về giá cả có thể góp phần tạo kỳ vọng sai, gây tích trữ và tăng giá thật.\n\n## 4. Làm sao giảm chính mức thất nghiệp tự nhiên?\n\nKích cầu không làm được điều này. Các biện pháp phía cung thì có thể:\n\n- Đào tạo gắn với nhu cầu, nhất là kỹ năng số.\n- Thông tin tuyển dụng minh bạch để người tìm việc và doanh nghiệp gặp nhau nhanh hơn.\n- Hỗ trợ di chuyển, nhà ở cho người lao động đến nơi có việc.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Vẽ đường Phillips dài hạn dốc xuống.** Nó thẳng đứng tại thất nghiệp tự nhiên.\n> **Lấy chênh lệch CPI làm lạm phát.** CPI từ 120 lên 126 là 5%, không phải 6%.\n> **Tính tỷ lệ thất nghiệp trên tổng dân số.** Mẫu số là **lực lượng lao động**.\n> **Cho rằng người đi vay luôn có lợi khi có lạm phát.** Chỉ đúng khi lạm phát **cao hơn dự kiến** và lãi suất cố định.\n\n## Tự kiểm tra cuối chương\n\nCho $\\pi = \\pi^e - 0{,}4(u - 5)$ với $\\pi^e = 4\\%$. Lạm phát là bao nhiêu khi $u = 5\\%$ và khi $u = 7{,}5\\%$?\n\n*Đáp án: khi u = 5%, lạm phát bằng kỳ vọng 4%. Khi u = 7,5%, lạm phát = 4 − 0,4 × 2,5 = 3%.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Macroeconomics 3e](https://openstax.org/details/books/principles-macroeconomics-3e), chương 8 và chương 9.",
      "config": {},
      "estimatedMinutes": 20,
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
      "sortOrder": 3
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
      "id": "pub_i07_quiz",
      "moduleId": "pub_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 7: Thất nghiệp và lạm phát (7 câu • 12 phút)",
      "summary": "Kiểm tra cách tính, phân loại và mối quan hệ giữa thất nghiệp với lạm phát.",
      "contentText": "",
      "config": {
        "questions": [
          {
            "id": "m7_q1",
            "type": "SINGLE_CHOICE",
            "content": "Ai được tính là người thất nghiệp?",
            "options": [
              {
                "id": "a",
                "text": "Người không có việc, đang tìm việc và sẵn sàng làm việc"
              },
              {
                "id": "b",
                "text": "Mọi người trong độ tuổi lao động không có việc"
              },
              {
                "id": "d",
                "text": "Người đã thôi tìm việc vì nản lòng"
              },
              {
                "id": "c",
                "text": "Sinh viên toàn thời gian chưa tìm việc"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Người không tìm việc nằm ngoài lực lượng lao động, nên không được tính là thất nghiệp dù không có việc làm.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "m7_q2",
            "type": "SINGLE_CHOICE",
            "content": "Một địa phương có 470 nghìn người có việc, 30 nghìn người đang tìm việc và 200 nghìn người ngoài lực lượng lao động. Tỷ lệ thất nghiệp là:",
            "options": [
              {
                "id": "b",
                "text": "4,3%"
              },
              {
                "id": "c",
                "text": "6,4%"
              },
              {
                "id": "a",
                "text": "6%"
              },
              {
                "id": "d",
                "text": "33%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lực lượng lao động là 500 nghìn, tỷ lệ là 30/500 = 6%. Đáp án 4,3% là do chia cho tổng 700 nghìn, 6,4% là do chia cho số người có việc.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "m7_q3",
            "type": "SINGLE_CHOICE",
            "content": "Giá tăng nhanh trong khi sản lượng giảm. Nguyên nhân phù hợp nhất là:",
            "options": [
              {
                "id": "a",
                "text": "Chi phí sản xuất tăng làm SAS dịch sang trái"
              },
              {
                "id": "b",
                "text": "Tổng cầu tăng mạnh"
              },
              {
                "id": "c",
                "text": "Chính phủ tăng đầu tư công"
              },
              {
                "id": "d",
                "text": "Năng suất lao động tăng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giá và sản lượng đi ngược chiều là dấu hiệu của cú sốc cung, gọi là lạm phát chi phí đẩy hay lạm phát đình đốn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "m7_q4",
            "type": "SINGLE_CHOICE",
            "content": "Một công ty vay lãi suất cố định 9%, dự kiến lạm phát 4%. Lạm phát thực tế là 7%. Kết luận nào đúng?",
            "options": [
              {
                "id": "d",
                "text": "Không ai được lợi vì hợp đồng đã cố định"
              },
              {
                "id": "a",
                "text": "Lãi suất thực công ty phải trả còn 2%, thấp hơn dự kiến 5%, nên công ty được lợi"
              },
              {
                "id": "b",
                "text": "Lãi suất thực là 16%, công ty bị thiệt"
              },
              {
                "id": "c",
                "text": "Ngân hàng được lợi vì lãi suất danh nghĩa không đổi"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lãi suất thực = 9% − 7% = 2%, trong khi dự kiến 9% − 4% = 5%. Lạm phát cao hơn dự kiến chuyển lợi ích từ người cho vay sang người đi vay.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "m7_q5",
            "type": "SINGLE_CHOICE",
            "content": "Nhân viên nhập liệu mất việc vì tự động hóa và chưa có kỹ năng cho vị trí mới. Biện pháp phù hợp nhất là:",
            "options": [
              {
                "id": "c",
                "text": "Không cần làm gì, vì đây là thất nghiệp cọ xát ngắn ngày"
              },
              {
                "id": "d",
                "text": "Giảm giá sản phẩm, vì đây là thất nghiệp mùa vụ"
              },
              {
                "id": "b",
                "text": "Tăng cung tiền, vì đây là thất nghiệp chu kỳ"
              },
              {
                "id": "a",
                "text": "Đào tạo lại kỹ năng, vì đây là thất nghiệp cơ cấu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kỹ năng không khớp với nhu cầu là thất nghiệp cơ cấu. Kích cầu không tạo ra kỹ năng mới.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "m7_q6",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao đường Phillips dài hạn thẳng đứng?",
            "options": [
              {
                "id": "d",
                "text": "Vì tiền lương không bao giờ thay đổi"
              },
              {
                "id": "b",
                "text": "Vì lạm phát trong dài hạn luôn bằng 0"
              },
              {
                "id": "c",
                "text": "Vì Chính phủ cố định tỷ lệ thất nghiệp"
              },
              {
                "id": "a",
                "text": "Kỳ vọng lạm phát điều chỉnh theo thực tế nên thất nghiệp trở về mức tự nhiên"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi mọi người đã quen với lạm phát mới, lương điều chỉnh theo và lợi ích tạm thời về việc làm biến mất.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "m7_q7",
            "type": "SINGLE_CHOICE",
            "content": "Bạn quản lý một trang tin và nhận được bài \"Ngày mai giá gạo tăng gấp đôi, mua ngay\" không có nguồn. Cách xử lý phù hợp là:",
            "options": [
              {
                "id": "a",
                "text": "Không đăng, kiểm chứng với nguồn chính thức, vì tin sai có thể gây tích trữ và tăng giá thật"
              },
              {
                "id": "b",
                "text": "Đăng ngay vì người đọc cần được cảnh báo sớm"
              },
              {
                "id": "c",
                "text": "Đăng kèm dòng \"chưa kiểm chứng\" để không phải chịu trách nhiệm"
              },
              {
                "id": "d",
                "text": "Sửa thành \"tăng gấp rưỡi\" cho đỡ gây hoang mang"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kỳ vọng ảnh hưởng đến hành vi mua và giá. Phát tán tin chưa kiểm chứng gây hại cho người khác và có thể vi phạm pháp luật, dòng ghi chú không miễn trách nhiệm.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          }
        ],
        "passPercent": 70,
        "timeLimitMinutes": 12,
        "shuffleQuestions": true
      },
      "estimatedMinutes": 15,
      "sortOrder": 4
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
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (15 câu bao phủ 7 Chương • 20 phút • 60%)",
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
                "id": "b",
                "text": "Chính sách tiền tệ mở rộng"
              },
              {
                "id": "c",
                "text": "Chính sách tài khóa thắt chặt"
              },
              {
                "id": "a",
                "text": "Chính sách tài khóa mở rộng"
              },
              {
                "id": "d",
                "text": "Chính sách tiền tệ thắt chặt"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tăng $G$ và giảm $T$ là công cụ của Chính sách Tài khóa mở rộng do Chính phủ điều hành.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mf_2",
            "type": "SINGLE_CHOICE",
            "content": "[C2] Một quốc gia có $GDP = 400$ tỷ USD và thu nhập yếu tố ròng từ nước ngoài $NIA = -25$ tỷ USD. $GNP$ của quốc gia này là:",
            "options": [
              {
                "id": "b",
                "text": "425 tỷ USD"
              },
              {
                "id": "a",
                "text": "375 tỷ USD"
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
            "explanation": "$GNP = GDP + NIA = 400 + (-25) = 375$ tỷ USD.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mf_3",
            "type": "SINGLE_CHOICE",
            "content": "[C3] Cho $C_m = 0{,}8$, thuế suất $t = 0{,}25$, khuynh hướng nhập khẩu biên $M_m = 0{,}2$. Số nhân chi tiêu $k$ trong nền kinh tế mở bằng:",
            "options": [
              {
                "id": "b",
                "text": "2,5"
              },
              {
                "id": "c",
                "text": "5,0"
              },
              {
                "id": "a",
                "text": "1,67"
              },
              {
                "id": "d",
                "text": "4,0"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$k = \\frac{1}{1 - 0{,}8(1 - 0{,}25) + 0{,}2} = \\frac{1}{1 - 0{,}6 + 0{,}2} = \\frac{1}{0{,}6} \\approx 1{,}67$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mf_4",
            "type": "SINGLE_CHOICE",
            "content": "[C4] Khi Ngân hàng Trung ương tăng tỷ lệ dự trữ bắt buộc, điều gì xảy ra?",
            "options": [
              {
                "id": "b",
                "text": "Số nhân tiền giảm, cung tiền giảm và lãi suất tăng"
              },
              {
                "id": "a",
                "text": "Số nhân tiền tăng và cung tiền tăng"
              },
              {
                "id": "d",
                "text": "Không ảnh hưởng đến thị trường tiền tệ"
              },
              {
                "id": "c",
                "text": "Lãi suất giảm và đầu tư tăng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tăng $r_b$ làm giảm $k_M$, thu hẹp cung tiền $M_s$ và đẩy lãi suất thị trường lên cao.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mf_5",
            "type": "SINGLE_CHOICE",
            "content": "[C5] Tỷ giá danh nghĩa $e = 25.000$ VND/USD, mức giá ở Mỹ $P^* = 100$, mức giá ở Việt Nam $P = 125$. Tỷ giá thực $e_r$ là:",
            "options": [
              {
                "id": "b",
                "text": "25.000"
              },
              {
                "id": "a",
                "text": "20.000"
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
            "explanation": "$e_r = e \\cdot \\frac{P^*}{P} = 25.000 \\times \\frac{100}{125} = 20.000$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mf_6",
            "type": "SINGLE_CHOICE",
            "content": "[C6] Chính sách tài khóa mở rộng (tăng $G$, giảm $T$) làm đường nào dịch chuyển?",
            "options": [
              {
                "id": "b",
                "text": "AD dịch chuyển sang trái"
              },
              {
                "id": "d",
                "text": "LAS dịch chuyển sang trái"
              },
              {
                "id": "c",
                "text": "SAS dịch chuyển sang trái"
              },
              {
                "id": "a",
                "text": "AD dịch chuyển sang phải"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tăng $G$ hoặc giảm $T$ làm tăng tổng cầu $AD$, đẩy đường $AD$ sang phải.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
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
                "id": "d",
                "text": "Giảm giá nguyên liệu đầu vào làm $SAS$ dịch phải"
              },
              {
                "id": "c",
                "text": "Tiến bộ công nghệ làm $LAS$ dịch phải"
              },
              {
                "id": "b",
                "text": "Cú sốc cầu tích cực làm $AD$ dịch phải"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$SAS$ dịch trái làm mức giá chung $P$ tăng đồng thời sản lượng $Y$ giảm và thất nghiệp tăng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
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
            "explanation": "Theo phương trình Fisher: $r = i - \\pi = 7\\% - 4\\% = 3\\%$/năm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mf_9",
            "type": "SINGLE_CHOICE",
            "content": "[C7] Công nhân ngành dệt may mất việc do doanh nghiệp tự động hóa dây chuyền và chưa kịp đào tạo kỹ năng số mới thuộc loại thất nghiệp nào?",
            "options": [
              {
                "id": "c",
                "text": "Thất nghiệp thời vụ"
              },
              {
                "id": "b",
                "text": "Thất nghiệp cọ xát"
              },
              {
                "id": "d",
                "text": "Ngoài lực lượng lao động"
              },
              {
                "id": "a",
                "text": "Thất nghiệp cơ cấu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sự không khớp về kỹ năng do chuyển dịch cơ cấu/công nghệ tạo ra thất nghiệp cơ cấu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mf_10",
            "type": "SINGLE_CHOICE",
            "content": "[C7] Chỉ số giá tiêu dùng $CPI$ năm trước là 120, năm nay là 126. Tỷ lệ lạm phát năm nay là:",
            "options": [
              {
                "id": "a",
                "text": "4,76%"
              },
              {
                "id": "c",
                "text": "6%"
              },
              {
                "id": "b",
                "text": "5%"
              },
              {
                "id": "d",
                "text": "26%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$\\pi = \\frac{126 - 120}{120} \\times 100\\% = 5\\%$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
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
                "id": "d",
                "text": "Người giữ nhiều tiền mặt"
              },
              {
                "id": "c",
                "text": "Người hưởng lương hưu cố định"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lạm phát cao làm giảm giá trị thực của khoản nợ phải trả, nên người đi vay lãi suất cố định được lợi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mf_12",
            "type": "SINGLE_CHOICE",
            "content": "[C7] Trong dài hạn, đường cong Phillips có hình dạng:",
            "options": [
              {
                "id": "b",
                "text": "Dốc lên"
              },
              {
                "id": "a",
                "text": "Dốc xuống"
              },
              {
                "id": "d",
                "text": "Nằm ngang tại lạm phát 0%"
              },
              {
                "id": "c",
                "text": "Thẳng đứng tại tỷ lệ thất nghiệp tự nhiên $u_n$"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Trong dài hạn, thất nghiệp luôn quay về mức tự nhiên $u_n$ bất kể tỷ lệ lạm phát.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mf_13",
            "type": "SINGLE_CHOICE",
            "content": "[C5] Một công ty phần mềm Việt Nam nhận 2 triệu USD từ khách hàng châu Âu và trả 0,5 triệu USD tiền thuê máy chủ nước ngoài. Tác động ròng lên cán cân dịch vụ là:",
            "options": [
              {
                "id": "c",
                "text": "Tăng 2,5 triệu USD"
              },
              {
                "id": "d",
                "text": "Không đổi vì đây là sản phẩm số"
              },
              {
                "id": "a",
                "text": "Tăng 1,5 triệu USD"
              },
              {
                "id": "b",
                "text": "Giảm 1,5 triệu USD"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bán phần mềm là xuất khẩu dịch vụ (+2), thuê máy chủ nước ngoài là nhập khẩu dịch vụ (−0,5). Dịch vụ số vẫn được ghi trong tài khoản vãng lai.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mf_14",
            "type": "SINGLE_CHOICE",
            "content": "[C1] Khi viết báo cáo, bạn dùng số GDP ước tính lần đầu. Cách trình bày nào đúng chuẩn nhất?",
            "options": [
              {
                "id": "c",
                "text": "Làm tròn lên cho dễ nhớ và không cần chú thích"
              },
              {
                "id": "a",
                "text": "Ghi rõ nguồn, ngày công bố và đây là số ước tính, có thể được điều chỉnh"
              },
              {
                "id": "d",
                "text": "Lấy trung bình của nhiều trang mạng rồi ghi \"theo thống kê\""
              },
              {
                "id": "b",
                "text": "Chỉ ghi con số để báo cáo gọn hơn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Số liệu vĩ mô thường được cập nhật. Ghi nguồn và thời điểm giúp người đọc kiểm chứng, đúng yêu cầu khách quan và trung thực.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mf_15",
            "type": "SINGLE_CHOICE",
            "content": "[C6] Bạn được giao viết đề xuất kích cầu và phát hiện chính sách sẽ làm giá thực phẩm tăng, ảnh hưởng nặng đến người thu nhập thấp. Cách làm phù hợp là:",
            "options": [
              {
                "id": "b",
                "text": "Bỏ qua vì đề bài chỉ yêu cầu nói về tăng trưởng"
              },
              {
                "id": "a",
                "text": "Nêu rõ tác động này trong báo cáo và đề xuất biện pháp giảm nhẹ"
              },
              {
                "id": "c",
                "text": "Chỉ báo miệng với người phụ trách để tránh rắc rối"
              },
              {
                "id": "d",
                "text": "Thay số liệu giá bằng số thấp hơn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phân tích có trách nhiệm phải trình bày cả lợi ích lẫn thiệt hại và người chịu thiệt. Giấu hoặc sửa số liệu là vi phạm đạo đức nghề nghiệp.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 5
    }
  ],
  "announcements": [
    {
      "id": "pub_ann_macro_1",
      "classId": "pub_macro_000841",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Kinh tế Vĩ mô (000841) — Chuẩn v2.2",
      "content": "Khóa học được biên soạn chuẩn VNEconomics LMS v2.2 (3 Tín chỉ • 7 Chương • Ngành Kinh tế số), tích hợp 7 video YouTube học thuật, ví dụ tính toán có lời giải, giáo trình Mở OpenStax/CORE Econ/MIT OCW, 42 Flashcards, 8 phòng thi Quiz tính giờ và 2 Bài tập Rubric 6 tiêu chí.\n• Điều kiện cấp Chứng nhận hoàn thành (PDF + QR): Hoàn thành tối thiểu 80% hoạt động và đạt điểm tổng kết ≥ 4.0/10.",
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
