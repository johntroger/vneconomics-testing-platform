<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & Deep OER v2.0 Upgrader for the Open Free Course:
 * "Kinh tế Vi mô (000840)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/microEconomicsLmsSeed.ts (10 modules, 32 published items).
 */

function ensureMicroEconomicsFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'pub_micro_000840';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            $v2Chk = $pdo->prepare('SELECT external_url FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['mic_i00_core']);
            $curUrl = (string) ($v2Chk->fetchColumn() ?: '');
            if ($curUrl === 'https://books.core-econ.org/the-economy/microeconomics/') {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'MICRO_SEED_JSON'
{
  "lmsClass": {
    "id": "pub_micro_000840",
    "ownerId": "MASTER_ADMIN",
    "courseId": "000840",
    "title": "Kinh tế Vi mô (000840) — Khóa học Mở Miễn phí",
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.0 (Đề cương 000840 • 3 Tín chỉ • 9 Chương). Tích hợp bài giảng chi tiết & ví dụ tính toán có lời giải KaTeX, 9 video YouTube học thuật (Crash Course, Jacob Clifford & Khan Academy), giáo trình mở OpenStax / CORE Econ / MIT OCW 14.01, 54 Flashcards, 9 bài Quiz phòng thi tính giờ và 2 Bài tập Rubric RUB002.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "MICRO1",
    "coverTheme": "emerald-forest",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "officeHours": "45 giờ lý thuyết + 105 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "contactEmail": "info.vneconomics@gmail.com",
      "learningOutcomes": [
        "CLO1 (K1): Hiểu biết về nền kinh tế, các quy luật cung – cầu và cân bằng của thị trường, lý thuyết về hành vi người tiêu dùng và nhà sản xuất.",
        "CLO2 (K2): Hiểu được đặc điểm của từng loại thị trường trong nền kinh tế, tính toán được giá và sản lượng trong từng loại thị trường khác nhau.",
        "CLO3 (K3): Nhận định được các biến động của doanh nghiệp và thị trường, hiểu được các tác động của chính phủ nhằm can thiệp thị trường.",
        "CLO4 (S1): Xác định bản chất của hiện tượng kinh tế, tính quy luật; xu hướng vận động của các hiện tượng và quy luật của kinh tế thị trường.",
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
          "topic": "Chương 1: Nhập môn Kinh tế Vi mô",
          "activity": "Video + Bài giảng PPF + 6 Flashcards + Quiz C1"
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Cung, Cầu và Giá thị trường",
          "activity": "Video + Cân bằng cung–cầu + 6 Flashcards + Quiz C2"
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Sự co giãn & Can thiệp của Chính phủ",
          "activity": "Video + Co giãn & Thuế + 6 Flashcards + Quiz C3 + Bài tập 1 (20%)"
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Lý thuyết Lựa chọn của Người tiêu dùng",
          "activity": "Video + Hữu dụng & Ngân sách + 6 Flashcards + Quiz C4"
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Lý thuyết về Nhà sản xuất",
          "activity": "Video + Đẳng lượng/Đẳng phí + 6 Flashcards + Quiz C5"
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 6: Chi phí sản xuất",
          "activity": "Video + Chi phí ngắn/dài hạn + 6 Flashcards + Quiz C6"
        },
        {
          "week": "Tuần 7 (20g)",
          "topic": "Chương 7: Thị trường Cạnh tranh Hoàn toàn",
          "activity": "Video + Điểm hòa vốn/đóng cửa + Bài tập 2 (20%) + Quiz C7"
        },
        {
          "week": "Tuần 8 (20g)",
          "topic": "Chương 8: Thị trường Độc quyền",
          "activity": "Video + Phân biệt giá & DWL + 6 Flashcards + Quiz C8"
        },
        {
          "week": "Tuần 9 (20g)",
          "topic": "Chương 9: Độc quyền nhóm & Cạnh tranh Độc quyền",
          "activity": "Video + Lý thuyết trò chơi + 6 Flashcards + Đề Cuối kỳ (12 câu • 60%)"
        }
      ],
      "capstoneScenario": {
        "title": "Hồ sơ Phân tích Thị trường & Chiến lược Định giá cho 1 Doanh nghiệp Việt Nam",
        "description": "Xuyên suốt 9 chương, bạn chọn 1 doanh nghiệp thực tế tại Việt Nam (VD: chuỗi cà phê, sàn TMĐT, hãng gọi xe công nghệ hoặc nhà bán lẻ) để phân tích cung–cầu, độ co giãn giá, cấu trúc chi phí và chiến lược định giá trong đúng cấu trúc thị trường của ngành đó.",
        "deliverables": [
          "Phân tích Cung – Cầu, Co giãn & Tác động Thuế/Giá trần (C2–C3)",
          "Phân tích Cấu trúc Chi phí & Chiến lược Cạnh tranh/Định giá (C6–C8)",
          "Đề tổng hợp Cuối kỳ 12 câu bao phủ 9 chương (≥ 60%)"
        ]
      },
      "resourcePortals": [
        {
          "name": "OpenStax Microeconomics 3e",
          "url": "https://openstax.org/details/books/principles-microeconomics-3e",
          "category": "Giáo trình OER"
        },
        {
          "name": "CORE Econ 2.0 (Micro)",
          "url": "https://books.core-econ.org/the-economy/microeconomics/",
          "category": "Giáo trình OER"
        },
        {
          "name": "MIT OCW 14.01",
          "url": "https://ocw.mit.edu/courses/14-01-principles-of-microeconomics-fall-2023/",
          "category": "Bài giảng MIT"
        },
        {
          "name": "Khan Academy Micro",
          "url": "https://www.khanacademy.org/economics-finance-domain/microeconomics",
          "category": "Luyện tập"
        },
        {
          "name": "Tổng cục Thống kê (GSO)",
          "url": "https://www.gso.gov.vn/",
          "category": "Số liệu VN"
        },
        {
          "name": "Ủy ban Cạnh tranh QG (VCC)",
          "url": "https://vcc.gov.vn/",
          "category": "Chống độc quyền"
        }
      ]
    },
    "createdAt": "2026-12-24T01:58:52.955Z",
    "updatedAt": "2026-12-24T01:58:52.955Z"
  },
  "modules": [
    {
      "id": "mic_m00",
      "classId": "pub_micro_000840",
      "title": "Tổng quan & Định hướng học tập (000840)",
      "description": "Lộ trình 9 tuần (150 giờ), giáo trình Mở OpenStax / CORE Econ / MIT OCW 14.01 và quy chế đánh giá 20–20–60.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z"
    },
    {
      "id": "mic_m01",
      "classId": "pub_micro_000840",
      "title": "Chương 1: Nhập môn Kinh tế Vi mô",
      "description": "Tuần 1 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO4, CLO5",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z"
    },
    {
      "id": "mic_m02",
      "classId": "pub_micro_000840",
      "title": "Chương 2: Cung, Cầu và Giá thị trường",
      "description": "Tuần 2 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO3, CLO4",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z"
    },
    {
      "id": "mic_m03",
      "classId": "pub_micro_000840",
      "title": "Chương 3: Sự co giãn của Cung – Cầu & Can thiệp của Chính phủ",
      "description": "Tuần 3 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO3, CLO4",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z"
    },
    {
      "id": "mic_m04",
      "classId": "pub_micro_000840",
      "title": "Chương 4: Lý thuyết Lựa chọn của Người tiêu dùng",
      "description": "Tuần 4 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO5",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z"
    },
    {
      "id": "mic_m05",
      "classId": "pub_micro_000840",
      "title": "Chương 5: Lý thuyết về Nhà sản xuất",
      "description": "Tuần 5 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO3, CLO4",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z"
    },
    {
      "id": "mic_m06",
      "classId": "pub_micro_000840",
      "title": "Chương 6: Chi phí sản xuất",
      "description": "Tuần 6 • 15 giờ (5g lý thuyết, 10g tự học) • CLO1, CLO4, CLO5",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z"
    },
    {
      "id": "mic_m07",
      "classId": "pub_micro_000840",
      "title": "Chương 7: Thị trường Cạnh tranh Hoàn toàn",
      "description": "Tuần 7 • 20 giờ (5g lý thuyết, 15g tự học) • CLO2, CLO3, CLO5",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z"
    },
    {
      "id": "mic_m08",
      "classId": "pub_micro_000840",
      "title": "Chương 8: Thị trường Độc quyền",
      "description": "Tuần 8 • 20 giờ (5g lý thuyết, 15g tự học) • CLO2, CLO3, CLO5",
      "sortOrder": 8,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z"
    },
    {
      "id": "mic_m09",
      "classId": "pub_micro_000840",
      "title": "Chương 9: Thị trường Độc quyền nhóm & Cạnh tranh Độc quyền",
      "description": "Tuần 9 • 20 giờ (5g lý thuyết, 15g tự học) • CLO2, CLO3, CLO5",
      "sortOrder": 9,
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z"
    }
  ],
  "items": [
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i00_guide",
      "moduleId": "mic_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn lộ trình học 9 tuần & Quy chế đánh giá 20–20–60",
      "summary": "Phương pháp tự học 150 giờ theo chuẩn Deep OER v2.0 và cấu trúc 9 chương Kinh tế Vi mô 000840.",
      "contentText": "## 1. Tổng quan Học phần Kinh tế Vi mô (Mã HP: 000840 — 3 Tín chỉ)\n- 9 Chương đi từ nền tảng Cung – Cầu, Co giãn, Hành vi người tiêu dùng & nhà sản xuất, Chi phí sản xuất đến 4 cấu trúc thị trường (Cạnh tranh hoàn toàn, Độc quyền, Độc quyền nhóm, Cạnh tranh độc quyền).\n- **Giáo trình tham khảo chính theo Đề cương**: Lê Bảo Lâm, Nguyễn Như Ý & cs. (2024), Kinh tế vi mô (NXB Kinh tế TP.HCM); N. Gregory Mankiw (2022).\n- **Học liệu Mở quốc tế đối chiếu song song**: OpenStax Principles of Microeconomics 3e (CC-BY 4.0), CORE Econ 2.0 và MIT OCW 14.01.\n\n## 2. Vòng lặp tự học 4 bước ở mỗi chương\n- **Bước 1**: Xem Video YouTube học thuật nhúng sẵn đầu mỗi chương và đọc Bài giảng + Ví dụ giải bài tập KaTeX.\n- **Bước 2**: Lật trọn bộ 6 Flashcards để khắc sâu công thức & quy tắc tối ưu hóa.\n- **Bước 3**: Vào Phòng thi tính giờ làm Quiz cuối chương (chấm ngay, câu sai tự lưu vào Sổ câu sai).\n- **Bước 4**: Nộp 2 Bài tập vận dụng gắn với Dự án phân tích doanh nghiệp Việt Nam theo bảng Rubric RUB002.\n\n## 3. Quy chế đánh giá & Chứng nhận\n- **Quá trình (*Hoàn thành học liệu*)**: 20% | Bài tập vận dụng: 20% | Quiz & Thi cuối kỳ: 60%.\n- Đạt ≥ 80% tiến độ và điểm tổng kết ≥ 4.0/10 để nhận Chứng nhận hoàn thành (PDF + QR xác thực).",
      "config": {},
      "estimatedMinutes": 6,
      "sortOrder": 0
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://openstax.org/details/books/principles-microeconomics-3e",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i00_openstax",
      "moduleId": "mic_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình Mở Quốc tế: OpenStax Principles of Microeconomics 3e (CC-BY 4.0)",
      "summary": "Giáo trình đại học miễn phí hợp pháp của ĐH Rice (Hoa Kỳ), đọc trực tuyến hoặc tải PDF cho từng chương.",
      "contentText": "Giáo trình [OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e) (CC-BY 4.0) đối chiếu trực tiếp với 9 chương của học phần 000840 (Cung–Cầu, Co giãn, Tiêu dùng, Chi phí, Cạnh tranh hoàn toàn, Độc quyền, Cạnh tranh độc quyền & Độc quyền nhóm).",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 1
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://books.core-econ.org/the-economy/microeconomics/",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i00_core",
      "moduleId": "mic_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình Tương tác Mở: CORE Econ 2.0 — Microeconomics",
      "summary": "Sách điện tử tương tác chuẩn đại học top thế giới với biểu đồ động và tình huống thực tiễn.",
      "contentText": "CORE Econ 2.0 (Microeconomics) cung cấp các bài đọc tương tác về ra quyết định tối ưu, tương tác chiến lược (Lý thuyết trò chơi), doanh nghiệp & người tiêu dùng và thất bại thị trường.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=3ez10ADR_gM",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i01_art",
      "moduleId": "mic_m01",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 1: Nhập môn Kinh tế Vi mô",
      "summary": "Video Crash Course #1 + Chi phí cơ hội, Thực chứng/Chuẩn tắc, Sơ đồ chu chuyển & Đường giới hạn khả năng sản xuất (PPF).",
      "contentText": "## 1. Khái niệm Kinh tế học & Chi phí cơ hội\n- Kinh tế học nghiên cứu cách xã hội phân bổ nguồn lực khan hiếm cho các nhu cầu vô hạn.\n- **Chi phí cơ hội (*Opportunity Cost*)**: Giá trị của phương án tốt nhất bị bỏ qua khi đưa ra một lựa chọn.\n- **Nguyên lý tư duy cận biên**: Chủ thể lý trí hành động khi lợi ích biên lớn hơn hoặc bằng chi phí biên ($MB \\ge MC$).\n\n## 2. Kinh tế học Thực chứng & Chuẩn tắc\n- **Thực chứng (*Positive*)**: Mô tả khách quan \"là gì\", kiểm chứng được bằng số liệu.\n- **Chuẩn tắc (*Normative*)**: Đưa ra nhận định giá trị \"nên là gì\".\n\n## 3. Ba vấn đề kinh tế cơ bản của doanh nghiệp & Sơ đồ chu chuyển\n- Sản xuất cái gì? Sản xuất như thế nào? Sản xuất cho ai?\n- Sơ đồ chu chuyển kinh tế (Circular Flow Diagram) mô tả dòng chảy hàng hóa – dịch vụ và dòng tiền giữa Hộ gia đình và Doanh nghiệp qua 2 thị trường: Thị trường Hàng hóa/Dịch vụ và Thị trường Yếu tố sản xuất.\n\n## 4. Đường Giới hạn Khả năng Sản xuất (PPF — Production Possibilities Frontier)\n- **Các điểm NẰM TRÊN đường PPF**: Hiệu quả sản xuất (không thể tăng sản lượng hàng A mà không giảm hàng B).\n- **Các điểm NẰM TRONG đường PPF**: Phi hiệu quả (còn nguồn lực nhàn rỗi/thất nghiệp).\n- **Các điểm NẰM NGOÀI đường PPF**: Bất khả thi với công nghệ và nguồn lực hiện tại.\n- Đường PPF cong lõm về gốc tọa độ phản ánh Quy luật chi phí cơ hội tăng dần.\n\n> [!EXAMPLE] Ví dụ tính toán có lời giải (Worked Example)\n> Một xưởng may trong 1 ngày có thể chọn điểm A (100 áo, 0 quần) hoặc điểm B (70 áo, 15 quần).\n> - Để sản xuất thêm $15$ quần, xưởng phải hy sinh $100 - 70 = 30$ áo.\n> - Chi phí cơ hội của 1 chiếc quần là $\\frac{30}{15} = 2$ chiếc áo.\n\n> [!TIP] Góc nhìn Việt Nam & Thực tiễn Kinh tế số\n> - Tiến bộ AI và chuyển đổi số giúp mở rộng đường PPF ra bên ngoài (tăng năng lực sản xuất của cả hai nhóm hàng hóa).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Nhầm điểm nằm TRONG đường PPF là \"bất khả thi\" — đúng ra điểm trong là \"khả thi nhưng chưa hiệu quả\".\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e) — Chapter 1 & Chapter 2 (Choice in a World of Scarcity).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i01_fc",
      "moduleId": "mic_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Nhập môn & Đường PPF (6 thẻ)",
      "summary": "6 thẻ nhớ nhanh về chi phí cơ hội, nguyên lý cận biên, sơ đồ chu chuyển và đường PPF.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mi1_fc1",
            "front": "Chi phí cơ hội (Opportunity Cost) là gì?",
            "back": "Là giá trị của phương án tốt nhất bị bỏ qua khi lựa chọn một quyết định kinh tế."
          },
          {
            "id": "mi1_fc2",
            "front": "Điểm nằm TRÊN, TRONG và NGOÀI đường PPF có ý nghĩa gì?",
            "back": "Trên PPF: Hiệu quả; Trong PPF: Khả thi nhưng chưa hiệu quả; Ngoài PPF: Bất khả thi ở hiện tại."
          },
          {
            "id": "mi1_fc3",
            "front": "Vì sao đường PPF thường cong lõm về phía gốc tọa độ?",
            "back": "Do Quy luật chi phí cơ hội tăng dần (nguồn lực không hoàn toàn thích ứng như nhau cho mọi ngành)."
          },
          {
            "id": "mi1_fc4",
            "front": "Yếu tố nào làm dịch chuyển toàn bộ đường PPF ra phía ngoài?",
            "back": "Tăng số lượng/chất lượng nguồn lực (lao động, vốn) hoặc tiến bộ công nghệ / chuyển đổi số."
          },
          {
            "id": "mi1_fc5",
            "front": "Nguyên tắc ra quyết định tối ưu theo phân tích cận biên?",
            "back": "Tiếp tục thực hiện hoạt động cho đến khi Lợi ích biên bằng Chi phí biên ($MB = MC$)."
          },
          {
            "id": "mi1_fc6",
            "front": "Trong sơ đồ chu chuyển giản đơn, Hộ gia đình đóng vai trò gì trên 2 thị trường?",
            "back": "Người MUA trên thị trường hàng hóa/dịch vụ và người BÁN trên thị trường yếu tố sản xuất (lao động, vốn, đất đai)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i01_quiz",
      "moduleId": "mic_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Nhập môn Kinh tế Vi mô (6 câu • 10 phút)",
      "summary": "Phòng thi tính giờ kiểm tra chi phí cơ hội, PPF, sơ đồ chu chuyển và thực chứng/chuẩn tắc.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "mi1_q1",
            "type": "SINGLE_CHOICE",
            "content": "Điểm nằm BÊN TRONG đường giới hạn khả năng sản xuất (PPF) phản ánh nền kinh tế đang:",
            "options": [
              {
                "id": "a",
                "text": "Sử dụng hiệu quả toàn bộ nguồn lực"
              },
              {
                "id": "b",
                "text": "Hoạt động chưa hiệu quả, còn nguồn lực nhàn rỗi"
              },
              {
                "id": "c",
                "text": "Ở trạng thái bất khả thi không thể đạt tới"
              },
              {
                "id": "d",
                "text": "Đạt mức tăng trưởng công nghệ đột phá"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Các điểm bên trong PPF đều khả thi nhưng lãng phí nguồn lực (chưa hiệu quả)."
          },
          {
            "id": "mi1_q2",
            "type": "SINGLE_CHOICE",
            "content": "Một sinh viên bỏ việc làm thêm lương 6 triệu/tháng và đóng 2 triệu học phí để đi học toàn thời gian. Chi phí cơ hội trực tiếp của tháng học đó là:",
            "options": [
              {
                "id": "a",
                "text": "2 triệu đồng"
              },
              {
                "id": "b",
                "text": "6 triệu đồng"
              },
              {
                "id": "c",
                "text": "8 triệu đồng"
              },
              {
                "id": "d",
                "text": "4 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tổng chi phí cơ hội gồm chi phí hiện (2 triệu học phí) + thu nhập bị bỏ qua (6 triệu) = 8 triệu đồng."
          },
          {
            "id": "mi1_q3",
            "type": "SINGLE_CHOICE",
            "content": "Sự kiện nào sau đây làm đường PPF dịch chuyển hẳn ra phía ngoài?",
            "options": [
              {
                "id": "a",
                "text": "Giảm tỷ lệ thất nghiệp từ 6% xuống 3%"
              },
              {
                "id": "b",
                "text": "Ứng dụng công nghệ AI giúp nâng cao năng suất lao động toàn nền kinh tế"
              },
              {
                "id": "c",
                "text": "Chuyển nguồn lực từ sản xuất lúa sang sản xuất cà phê"
              },
              {
                "id": "d",
                "text": "Mức giá chung của hàng hóa tăng lên"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giảm thất nghiệp chỉ đưa điểm từ trong ra biên PPF; tiến bộ công nghệ mới đẩy cả đường PPF ra ngoài."
          },
          {
            "id": "mi1_q4",
            "type": "SINGLE_CHOICE",
            "content": "Từ điểm A (50 máy tính, 20 điện thoại) sang điểm B (40 máy tính, 40 điện thoại) trên đường PPF, chi phí cơ hội để sản xuất thêm 1 điện thoại là:",
            "options": [
              {
                "id": "a",
                "text": "0,5 máy tính"
              },
              {
                "id": "b",
                "text": "2 máy tính"
              },
              {
                "id": "c",
                "text": "10 máy tính"
              },
              {
                "id": "d",
                "text": "20 máy tính"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hy sinh 10 máy tính để có thêm 20 điện thoại → chi phí cơ hội = $10/20 = 0{,}5$ máy tính/điện thoại."
          },
          {
            "id": "mi1_q5",
            "type": "SINGLE_CHOICE",
            "content": "Trong sơ đồ chu chuyển kinh tế, Doanh nghiệp đóng vai trò là người MUA trên thị trường nào?",
            "options": [
              {
                "id": "a",
                "text": "Thị trường hàng hóa và dịch vụ"
              },
              {
                "id": "b",
                "text": "Thị trường các yếu tố sản xuất"
              },
              {
                "id": "c",
                "text": "Cả hai thị trường"
              },
              {
                "id": "d",
                "text": "Không mua ở thị trường nào"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Doanh nghiệp mua lao động, vốn, đất đai từ hộ gia đình trên thị trường yếu tố sản xuất."
          },
          {
            "id": "mi1_q6",
            "type": "FILL_IN_BLANK",
            "content": "Đường PPF cong lõm về gốc tọa độ phản ánh quy luật chi phí cơ hội ___ dần.",
            "sampleAnswer": "tăng",
            "explanation": "Khi sản xuất thêm càng nhiều một hàng hóa, chi phí cơ hội tính bằng hàng hóa kia càng tăng dần."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=g9aDizJpd_s",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i02_art",
      "moduleId": "mic_m02",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 2: Cung, Cầu và Giá thị trường",
      "summary": "Video Crash Course #4 + Quy luật Cung–Cầu, trượt dọc vs dịch chuyển, cân bằng thị trường & Ví dụ giải $P^*, Q^*$.",
      "contentText": "## 1. Cầu (Demand) & Quy luật Cầu\n- **Hàm cầu tuyến tính**: $$Q_d = a - bP \\quad (b > 0)$$\n- **Quy luật cầu**: Khi giá hàng hóa tăng ($P \\uparrow$), lượng cầu giảm ($Q_d \\downarrow$) trong điều kiện các yếu tố khác không đổi (*ceteris paribus*).\n- **Trượt dọc đường cầu**: Do GIÁ của chính hàng hóa đó thay đổi.\n- **Dịch chuyển đường cầu**: Do các yếu tố ngoài giá thay đổi (Thu nhập $I$ — hàng thông thường vs thứ cấp; Giá hàng liên quan — thay thế vs bổ sung; Thị hiếu; Kỳ vọng; Số lượng người mua).\n\n## 2. Cung (Supply) & Quy luật Cung\n- **Hàm cung tuyến tính**: $$Q_s = c + dP \\quad (d > 0)$$\n- **Quy luật cung**: Khi giá tăng ($P \\uparrow$), lượng cung tăng ($Q_s \\uparrow$).\n- **Dịch chuyển đường cung**: Do giá yếu tố đầu vào, công nghệ, thuế/trợ cấp, kỳ vọng, số lượng người bán.\n\n## 3. Cân bằng thị trường & Thặng dư/Thiếu hụt\n- **Điều kiện cân bằng**: $$Q_d = Q_s \\implies (P^*, Q^*)$$\n- Khi $P > P^*$: $Q_s > Q_d$ → Dư thừa (thặng dư cung), áp lực đẩy giá giảm về $P^*$.\n- Khi $P < P^*$: $Q_d > Q_s$ → Thiếu hụt (thặng dư cầu), áp lực đẩy giá tăng lên $P^*$.\n\n> [!EXAMPLE] Ví dụ tính toán có lời giải (Worked Example)\n> Cho thị trường trà sữa: $Q_d = 120 - 2P$ và $Q_s = -20 + 3P$ ($P$: nghìn đồng/ly, $Q$: nghìn ly).\n> - **Bước 1**: Đặt $Q_d = Q_s \\Rightarrow 120 - 2P = -20 + 3P \\Rightarrow 5P = 140 \\Rightarrow P^* = 28$ nghìn đồng/ly.\n> - **Bước 2**: Thay vào $Q_d$: $Q^* = 120 - 2(28) = 64$ nghìn ly.\n> - **Bước 3**: Nếu giá thị trường là $P = 32 > P^*$: $Q_d = 56$, $Q_s = 76$ → Dư thừa $20$ nghìn ly.\n\n## 5. Lỗi hay gặp khi đi thi\n- **Nhầm hàng THAY THẾ và BỔ SUNG**: Giá cà phê tăng làm CẦU trà (thay thế) TĂNG, nhưng làm CẦU đường/sữa đặc (bổ sung) GIẢM.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e) — Chapter 3 (Demand and Supply).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i02_fc",
      "moduleId": "mic_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Cung, Cầu & Cân bằng (6 thẻ)",
      "summary": "6 thẻ phân biệt trượt dọc/dịch chuyển, hàng thay thế/bổ sung, hàng thông thường/thứ cấp.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mi2_fc1",
            "front": "Phân biệt \"thay đổi lượng cầu\" và \"thay đổi cầu\"?",
            "back": "Thay đổi lượng cầu: trượt dọc trên đường cầu do GIÁ chính hàng hóa đó đổi. Thay đổi cầu: dịch chuyển cả đường cầu do yếu tố NGOÀI GIÁ đổi."
          },
          {
            "id": "mi2_fc2",
            "front": "Hàng hóa thông thường (Normal good) và Hàng hóa thứ cấp (Inferior good) khác nhau thế nào?",
            "back": "Thu nhập tăng → cầu hàng thông thường TĂNG (đường cầu dịch phải), còn cầu hàng thứ cấp GIẢM (dịch trái)."
          },
          {
            "id": "mi2_fc3",
            "front": "Khi giá hàng hóa X tăng làm cầu hàng hóa Y TĂNG, X và Y là cặp hàng gì?",
            "back": "Hàng hóa THAY THẾ (Substitutes) — VD: Coca-Cola và Pepsi, Grab và Be."
          },
          {
            "id": "mi2_fc4",
            "front": "Khi giá hàng hóa X tăng làm cầu hàng hóa Y GIẢM, X và Y là cặp hàng gì?",
            "back": "Hàng hóa BỔ SUNG (Complements) — VD: Xe máy và xăng, máy in và mực in."
          },
          {
            "id": "mi2_fc5",
            "front": "Khi giá nguyên liệu đầu vào tăng, đường cung dịch chuyển hướng nào và $P^*, Q^*$ đổi ra sao?",
            "back": "Đường cung dịch sang TRÁI → Giá cân bằng $P^*$ TĂNG và sản lượng cân bằng $Q^*$ GIẢM."
          },
          {
            "id": "mi2_fc6",
            "front": "Khi cả Cung và Cầu cùng dịch chuyển sang phải, biến số nào tăng chắc chắn, biến nào chưa xác định?",
            "back": "Sản lượng cân bằng $Q^*$ CHẮC CHẮN TĂNG; giá cân bằng $P^*$ chưa xác định (tùy mức dịch chuyển bên nào mạnh hơn)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i02_quiz",
      "moduleId": "mic_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Cung, Cầu & Giá thị trường (6 câu • 10 phút)",
      "summary": "Phòng thi tính giờ giải cân bằng $P^*, Q^*$ và phân tích dịch chuyển cung–cầu.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "mi2_q1",
            "type": "SINGLE_CHOICE",
            "content": "Cho hàm cầu $Q_d = 100 - 2P$ và hàm cung $Q_s = 20 + 2P$. Điểm cân bằng thị trường $(P^*, Q^*)$ là:",
            "options": [
              {
                "id": "a",
                "text": "$P^* = 20, Q^* = 60$"
              },
              {
                "id": "b",
                "text": "$P^* = 25, Q^* = 50$"
              },
              {
                "id": "c",
                "text": "$P^* = 30, Q^* = 40$"
              },
              {
                "id": "d",
                "text": "$P^* = 15, Q^* = 70$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$100 - 2P = 20 + 2P \\Rightarrow 4P = 80 \\Rightarrow P^* = 20, Q^* = 60$."
          },
          {
            "id": "mi2_q2",
            "type": "SINGLE_CHOICE",
            "content": "Yếu tố nào sau đây gây ra sự TRƯỢT DỌC trên đường cầu của điện thoại thông minh?",
            "options": [
              {
                "id": "a",
                "text": "Thu nhập người tiêu dùng tăng 15%"
              },
              {
                "id": "b",
                "text": "Giá bán chính điện thoại đó giảm 10%"
              },
              {
                "id": "c",
                "text": "Thị hiếu người tiêu dùng chuyển sang dòng máy khác"
              },
              {
                "id": "d",
                "text": "Giá gói cước 5G giảm mạnh"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chỉ thay đổi giá của chính hàng hóa đó mới gây trượt dọc trên đường cầu."
          },
          {
            "id": "mi2_q3",
            "type": "SINGLE_CHOICE",
            "content": "Nếu thịt heo và thịt gà là hai hàng hóa thay thế, khi giá thịt heo tăng mạnh sẽ làm thị trường thịt gà:",
            "options": [
              {
                "id": "a",
                "text": "Đường cầu thịt gà dịch phải → $P^*$ tăng, $Q^*$ tăng"
              },
              {
                "id": "b",
                "text": "Đường cầu thịt gà dịch trái → $P^*$ giảm, $Q^*$ giảm"
              },
              {
                "id": "c",
                "text": "Đường cung thịt gà dịch trái → $P^*$ tăng, $Q^*$ giảm"
              },
              {
                "id": "d",
                "text": "Không thay đổi điểm cân bằng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Người tiêu dùng chuyển sang mua thịt gà thay cho thịt heo nên cầu thịt gà tăng (dịch phải), làm cả $P^*$ và $Q^*$ tăng."
          },
          {
            "id": "mi2_q4",
            "type": "SINGLE_CHOICE",
            "content": "Khi giá thị trường đang cao hơn giá cân bằng ($P > P^*$), thị trường rơi vào trạng thái:",
            "options": [
              {
                "id": "a",
                "text": "Thiếu hụt hàng hóa, giá có xu hướng tăng"
              },
              {
                "id": "b",
                "text": "Dư thừa hàng hóa, giá có xu hướng giảm"
              },
              {
                "id": "c",
                "text": "Cân bằng bền vững"
              },
              {
                "id": "d",
                "text": "Lượng cầu lớn hơn lượng cung"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Ở mức giá $P > P^*$, $Q_s > Q_d$ gây dư thừa (thặng dư cung), người bán phải hạ giá để bán hết hàng."
          },
          {
            "id": "mi2_q5",
            "type": "SINGLE_CHOICE",
            "content": "Công nghệ sản xuất chip bán dẫn tiến bộ giúp giảm mạnh chi phí sản xuất sẽ làm thị trường chip:",
            "options": [
              {
                "id": "a",
                "text": "Cung dịch phải → $P^*$ giảm, $Q^*$ tăng"
              },
              {
                "id": "b",
                "text": "Cung dịch trái → $P^*$ tăng, $Q^*$ giảm"
              },
              {
                "id": "c",
                "text": "Cầu dịch phải → $P^*$ tăng, $Q^*$ tăng"
              },
              {
                "id": "d",
                "text": "Cầu dịch trái → $P^*$ giảm, $Q^*$ giảm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giảm chi phí nhờ công nghệ đẩy đường cung sang phải, làm giá giảm và sản lượng cân bằng tăng."
          },
          {
            "id": "mi2_q6",
            "type": "SINGLE_CHOICE",
            "content": "Khi thu nhập tăng lên nhưng người tiêu dùng lại mua ÍT mì gói hơn, mì gói trong trường hợp này là:",
            "options": [
              {
                "id": "a",
                "text": "Hàng hóa thứ cấp (Inferior good)"
              },
              {
                "id": "b",
                "text": "Hàng hóa xa xỉ"
              },
              {
                "id": "c",
                "text": "Hàng hóa thông thường"
              },
              {
                "id": "d",
                "text": "Hàng hóa bổ sung"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hàng hóa có cầu nghịch biến với thu nhập được gọi là hàng hóa thứ cấp."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=3midaQqm7NM",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i03_art",
      "moduleId": "mic_m03",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 3: Sự co giãn của Cung – Cầu & Can thiệp của Chính phủ",
      "summary": "Video Crash Course #18 + Co giãn giá/thu nhập/chéo, quan hệ $E_D$–Doanh thu $TR$, gánh nặng thuế & giá trần/giá sàn.",
      "contentText": "## 1. Độ co giãn của Cầu theo Giá ($E_D$)\n$$E_D = \\frac{\\%\\Delta Q_d}{\\%\\Delta P} = \\frac{dQ_d}{dP} \\cdot \\frac{P}{Q_d}$$\n- $|E_D| > 1$ (Cầu co giãn nhiều): Giảm giá làm TĂNG tổng doanh thu $TR = P \\cdot Q$.\n- $|E_D| < 1$ (Cầu ít co giãn): Tăng giá làm TĂNG tổng doanh thu $TR$.\n- $|E_D| = 1$ (Co giãn đơn vị): Tổng doanh thu $TR$ đạt cực đại.\n\n## 2. Các loại co giãn khác\n- Co giãn cầu theo thu nhập ($E_I$): $E_I < 0$ (thứ cấp); $0 < E_I < 1$ (thiết yếu); $E_I > 1$ (xa xỉ).\n- Co giãn chéo ($E_{XY}$): $E_{XY} > 0$ (thay thế); $E_{XY} < 0$ (bổ sung).\n- Co giãn của cung theo giá ($E_S = \\frac{\\%\\Delta Q_s}{\\%\\Delta P} \\ge 0$).\n\n## 3. Gánh nặng thuế & Can thiệp của Chính phủ\n- Phân chia gánh nặng thuế ($t$/đơn vị): Bên nào ÍT CO GIÃN hơn sẽ gánh phần thuế NHIỀU HƠN, không phụ thuộc việc luật đánh thuế lên người mua hay người bán.\n- Giá trần ($P_c < P^*$): Bảo vệ người mua nhưng gây THIẾU HỤT hàng hóa (VD: giá trần thuê nhà, giá trần vé máy bay).\n- Giá sàn ($P_f > P^*$): Bảo vệ người bán/lao động nhưng gây DƯ THỪA (VD: giá sàn nông sản, lương tối thiểu).\n\n> [!EXAMPLE] Ví dụ tính toán có lời giải (Worked Example)\n> Cho $Q_d = 100 - 2P$ và $Q_s = 20 + 2P$ ($P^* = 20, Q^* = 60$). Chính phủ đánh thuế $t = 4$/đơn vị lên người bán.\n> - Hàm cung sau thuế (người bán thực nhận $P - 4$): $Q_{s1} = 20 + 2(P - 4) = 12 + 2P$.\n> - **Cân bằng mới**: $100 - 2P_1 = 12 + 2P_1 \\Rightarrow 4P_1 = 88 \\Rightarrow P_1 = 22$, $Q_1 = 56$.\n> - Người mua trả thêm $22 - 20 = 2$/đơn vị; người bán thực nhận $22 - 4 = 18$ (chịu $2$/đơn vị). Do $|E_D| = E_S$ tại điểm cân bằng, hai bên chia đều gánh nặng thuế 50/50!\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e) — Chapter 5 (Elasticity) & Chapter 3.4 (Price Ceilings and Price Floors).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i03_fc",
      "moduleId": "mic_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Co giãn, Thuế & Giá trần/Giá sàn (6 thẻ)",
      "summary": "6 thẻ quy tắc vàng liên hệ $E_D$–$TR$, dấu của $E_I$/$E_{XY}$ và quy tắc chia gánh nặng thuế.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mi3_fc1",
            "front": "Khi cầu co giãn nhiều ($|E_D| > 1$), muốn TĂNG tổng doanh thu $TR$ doanh nghiệp nên tăng hay giảm giá?",
            "back": "GIẢM GIÁ (vì % tăng lượng bán lớn hơn % giảm giá)."
          },
          {
            "id": "mi3_fc2",
            "front": "Tổng doanh thu $TR$ đạt cực đại tại điểm có $|E_D|$ bằng bao nhiêu?",
            "back": "$|E_D| = 1$ (tương ứng $MR = 0$)."
          },
          {
            "id": "mi3_fc3",
            "front": "Dấu của độ co giãn chéo $E_{XY}$ cho biết điều gì?",
            "back": "$E_{XY} > 0$: hàng THAY THẾ; $E_{XY} < 0$: hàng BỔ SUNG; $E_{XY} = 0$: hàng độc lập."
          },
          {
            "id": "mi3_fc4",
            "front": "Quy tắc phân chia gánh nặng thuế giữa người mua và người bán?",
            "back": "Bên nào ÍT CO GIÃN hơn chịu phần thuế LỚN HƠN (bên nào dễ bỏ chạy khỏi thị trường hơn thì né được thuế nhiều hơn)."
          },
          {
            "id": "mi3_fc5",
            "front": "Giá trần có hiệu lực đặt ở đâu và gây hệ quả gì?",
            "back": "Đặt THẤP hơn giá cân bằng ($P_c < P^*$), gây THIẾU HỤT hàng hóa và nguy cơ chợ đen."
          },
          {
            "id": "mi3_fc6",
            "front": "Giá sàn có hiệu lực đặt ở đâu và gây hệ quả gì?",
            "back": "Đặt CAO hơn giá cân bằng ($P_f > P^*$), gây DƯ THỪA hàng hóa (hoặc thất nghiệp trên thị trường lao động)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i03_quiz",
      "moduleId": "mic_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Co giãn & Can thiệp Chính phủ (6 câu • 12 phút)",
      "summary": "Phòng thi tính giờ về $E_D, E_I, E_{XY}$, doanh thu $TR$, thuế và giá trần/giá sàn.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "mi3_q1",
            "type": "SINGLE_CHOICE",
            "content": "Nếu giá vé xem phim tăng 10% làm lượng vé bán ra giảm 20%, độ co giãn của cầu theo giá $|E_D|$ bằng:",
            "options": [
              {
                "id": "a",
                "text": "0,5 (ít co giãn)"
              },
              {
                "id": "b",
                "text": "2,0 (co giãn nhiều)"
              },
              {
                "id": "c",
                "text": "1,0 (co giãn đơn vị)"
              },
              {
                "id": "d",
                "text": "10,0"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$|E_D| = |-20\\% / 10\\%| = 2{,}0 > 1$ (cầu co giãn nhiều)."
          },
          {
            "id": "mi3_q2",
            "type": "SINGLE_CHOICE",
            "content": "Mặt hàng thuốc chữa bệnh thiết yếu có $|E_D| = 0{,}2$. Nếu nhà sản xuất tăng giá bán 10% thì tổng doanh thu $TR$ sẽ:",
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
                "text": "Giảm về 0"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi cầu ít co giãn ($|E_D| < 1$), giá tăng làm lượng mua giảm rất ít nên tổng doanh thu $TR$ tăng."
          },
          {
            "id": "mi3_q3",
            "type": "SINGLE_CHOICE",
            "content": "Khi Chính phủ đánh thuế tiêu thụ đặc biệt lên thuốc lá (mặt hàng có cầu rất ít co giãn so với cung), ai sẽ gánh phần lớn tiền thuế?",
            "options": [
              {
                "id": "a",
                "text": "Người tiêu dùng (người mua)"
              },
              {
                "id": "b",
                "text": "Nhà sản xuất (người bán)"
              },
              {
                "id": "c",
                "text": "Chính phủ tự gánh"
              },
              {
                "id": "d",
                "text": "Hai bên luôn chia 50/50"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cầu ít co giãn hơn cung nên người mua gánh phần lớn thuế thông qua giá bán tăng gần bằng mức thuế."
          },
          {
            "id": "mi3_q4",
            "type": "SINGLE_CHOICE",
            "content": "Hệ số co giãn cầu theo thu nhập của hàng hóa xa xỉ (như đồng hồ hiệu, du lịch cao cấp) có đặc điểm:",
            "options": [
              {
                "id": "a",
                "text": "$E_I < 0$"
              },
              {
                "id": "b",
                "text": "$0 < E_I < 1$"
              },
              {
                "id": "c",
                "text": "$E_I > 1$"
              },
              {
                "id": "d",
                "text": "$E_I = 0$"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hàng xa xỉ có tốc độ tăng cầu nhanh hơn tốc độ tăng thu nhập nên $E_I > 1$."
          },
          {
            "id": "mi3_q5",
            "type": "SINGLE_CHOICE",
            "content": "Nếu giá cân bằng thị trường thuê phòng trọ là 4 triệu/tháng và Chính phủ áp giá trần 3 triệu/tháng, thị trường sẽ xuất hiện:",
            "options": [
              {
                "id": "a",
                "text": "Dư thừa phòng trọ cho thuê"
              },
              {
                "id": "b",
                "text": "Thiếu hụt phòng trọ cho thuê"
              },
              {
                "id": "c",
                "text": "Không ảnh hưởng gì vì giá trần thấp hơn giá cân bằng"
              },
              {
                "id": "d",
                "text": "Cung phòng trọ tăng vọt"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giá trần $P_c < P^*$ làm lượng cầu lớn hơn lượng cung → thiếu hụt."
          },
          {
            "id": "mi3_q6",
            "type": "SINGLE_CHOICE",
            "content": "Độ co giãn chéo giữa ứng dụng gọi xe A và ứng dụng gọi xe B là $E_{AB} = +1{,}4$. Điều này cho thấy A và B là:",
            "options": [
              {
                "id": "a",
                "text": "Hai dịch vụ thay thế nhau"
              },
              {
                "id": "b",
                "text": "Hai dịch vụ bổ sung nhau"
              },
              {
                "id": "c",
                "text": "Hai dịch vụ độc lập"
              },
              {
                "id": "d",
                "text": "Hàng hóa thứ cấp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$E_{AB} > 0$ khẳng định A và B là hàng hóa/dịch vụ thay thế."
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 2
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i03_assign",
      "moduleId": "mic_m03",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1 (20% — Tuần 1–9): Phân tích Cung–Cầu, Co giãn & Can thiệp Chính phủ",
      "summary": "Nộp link Google Docs / Canva phân tích 1 thị trường thực tế tại Việt Nam theo Rubric RUB002.",
      "contentText": "Đề bài (Đóng góp CLO1, CLO3, CLO4, CLO5):\n1. Chọn 1 thị trường thực tế tại Việt Nam (VD: xăng dầu, vé máy bay nội địa, thuê nhà sinh viên hoặc dịch vụ giao đồ ăn).\n2. Phân tích 3 yếu tố làm dịch chuyển đường Cầu và 2 yếu tố làm dịch chuyển đường Cung gần đây.\n3. Đánh giá độ co giãn cầu theo giá ($|E_D| > 1$ hay $< 1$) và tư vấn chiến lược điều chỉnh giá để tăng doanh thu $TR$.\n4. Nếu Chính phủ áp giá trần hoặc tăng thuế gián thu trên thị trường này, vẽ sơ đồ minh họa phần thiếu hụt / phân chia gánh nặng thuế.\n\n---\n📋 RUBRIC CHẤM ĐIỂM BÀI TẬP (RUB002 — 6 tiêu chí theo Đề cương 000840):\n• Format và trình bày (10%): Bố cục logic, font chữ nhất quán, không lỗi chính tả.\n• Hiểu và đáp ứng yêu cầu câu hỏi (15%): Trả lời toàn diện, đúng trọng tâm.\n• Áp dụng kiến thức đã học (20%): Vận dụng chính xác mô hình & công thức kinh tế vi mô.\n• Phân tích, lập luận và tư duy (20%): Lập luận chặt chẽ, có nhận định cá nhân.\n• Minh chứng và ví dụ (15%): Số liệu/ví dụ thực tế doanh nghiệp Việt Nam thuyết phục.\n• Tính sáng tạo, trung thực (20%): Không sao chép 100% từ AI hoặc nguồn khác.",
      "config": {
        "maxPoints": 10,
        "submissionHint": "Dán link Google Docs / Google Drive / Canva (bật quyền Ai có liên kết đều xem được)...",
        "rubric": [
          {
            "criterion": "Format và trình bày",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Thứ tự các ý trả lời sắp xếp hợp lý, font chữ, cỡ chữ, căn lề nhất quán, không lỗi chính tả."
          },
          {
            "criterion": "Hiểu và đáp ứng yêu cầu câu hỏi",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Hiểu đầy đủ yêu cầu, trả lời toàn diện, đúng trọng tâm từng ý hỏi."
          },
          {
            "criterion": "Áp dụng kiến thức đã học",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Kiến thức chính xác, đầy đủ, có chiều sâu; vận dụng tốt công thức và lý thuyết kinh tế vi mô."
          },
          {
            "criterion": "Phân tích, lập luận và tư duy",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Phân tích logic, lập luận chặt chẽ, có nhận định và đánh giá cá nhân."
          },
          {
            "criterion": "Minh chứng và ví dụ",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Ví dụ phù hợp, thực tế tại Việt Nam hoặc doanh nghiệp kinh tế số, minh chứng thuyết phục và cập nhật."
          },
          {
            "criterion": "Tính sáng tạo, trung thực",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Không sao chép câu trả lời từ AI hoặc từ người khác; có trích dẫn nguồn rõ ràng."
          }
        ]
      },
      "estimatedMinutes": 30,
      "sortOrder": 3
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=dqxQ3E1bubI",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i04_art",
      "moduleId": "mic_m04",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 4: Lý thuyết Lựa chọn của Người tiêu dùng",
      "summary": "Video Crash Course #27 + Hữu dụng biên giảm dần, đường bàng quan & ngân sách, điều kiện tối ưu & tác động thay thế/thu nhập.",
      "contentText": "## 1. Lý thuyết Hữu dụng (Utility)\n- Tổng hữu dụng ($TU$) và Hữu dụng biên ($MU = \\frac{\\Delta TU}{\\Delta Q} = TU'(Q)$).\n- **Quy luật hữu dụng biên giảm dần**: Tiêu dùng thêm từng đơn vị hàng hóa làm mức thỏa mãn tăng thêm ($MU$) ngày càng giảm. $TU$ đạt cực đại khi $MU = 0$.\n\n## 2. Đường Ngân sách & Đường Bàng quan\n- **Phương trình đường ngân sách**: $$I = P_X \\cdot X + P_Y \\cdot Y \\quad \\text{(độ dốc } -\\frac{P_X}{P_Y}\\text{)}$$\n- **Đường bàng quan (*Indifference Curve*)**: Tập hợp các giỏ hàng $(X, Y)$ mang lại cùng mức hữu dụng $TU$. Độ dốc là Tỷ lệ thay thế biên $MRS_{XY} = -\\frac{MU_X}{MU_Y}$.\n\n## 3. Nguyên tắc Tối đa hóa Hữu dụng của Người tiêu dùng\n$$\\begin{cases} \\dfrac{MU_X}{P_X} = \\dfrac{MU_Y}{P_Y} \\\\[6pt] P_X \\cdot X + P_Y \\cdot Y = I \\end{cases}$$\n(Về hình học: Đường ngân sách tiếp xúc với đường bàng quan cao nhất có thể).\n\n> [!EXAMPLE] Ví dụ tính toán có lời giải (Worked Example)\n> Người tiêu dùng có thu nhập $I = 120$, giá $P_X = 10$, $P_Y = 20$, hàm hữu dụng $TU = X \\cdot Y$.\n> - $MU_X = Y$, $MU_Y = X$.\n> - **Điều kiện tối ưu**: $\\frac{Y}{10} = \\frac{X}{20} \\Rightarrow X = 2Y$.\n> - **Thay vào ngân sách**: $10(2Y) + 20Y = 120 \\Rightarrow 40Y = 120 \\Rightarrow Y^* = 3, X^* = 6$.\n\n## 5. Đường cầu cá nhân, thị trường & Tác động Thay thế – Thu nhập\n- Đường cầu thị trường là tổng cộng theo chiều NGANG các đường cầu cá nhân.\n- Khi $P_X$ giảm, tổng tác động = Tác động thay thế (luôn tăng $X$) + Tác động thu nhập (tăng $X$ với hàng thông thường, giảm $X$ với hàng thứ cấp).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e) — Chapter 6 (Consumer Choices).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i04_fc",
      "moduleId": "mic_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Lựa chọn Người tiêu dùng (6 thẻ)",
      "summary": "6 thẻ nhớ nhanh công thức $MU_X/P_X = MU_Y/P_Y$, đường bàng quan, ngân sách và tác động thay thế.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mi4_fc1",
            "front": "Tổng hữu dụng $TU$ đạt cực đại khi $MU$ bằng bao nhiêu?",
            "back": "$MU = 0$ (nếu $MU < 0$ thì tiêu dùng thêm làm tổng hữu dụng giảm)."
          },
          {
            "id": "mi4_fc2",
            "front": "Điều kiện đại số tối đa hóa hữu dụng với 2 hàng hóa $X, Y$?",
            "back": "$\\frac{MU_X}{P_X} = \\frac{MU_Y}{P_Y}$ và $P_X X + P_Y Y = I$."
          },
          {
            "id": "mi4_fc3",
            "front": "Nếu hiện tại $\\frac{MU_X}{P_X} > \\frac{MU_Y}{P_Y}$, người tiêu dùng nên điều chỉnh thế nào?",
            "back": "Mua THÊM hàng $X$ và GIẢM hàng $Y$ vì mỗi đồng chi cho $X$ đang mang lại hữu dụng cao hơn."
          },
          {
            "id": "mi4_fc4",
            "front": "Độ dốc của đường ngân sách $I = P_X X + P_Y Y$ là gì?",
            "back": "$-\\frac{P_X}{P_Y}$ (tỷ giá tương đối giữa hàng $X$ và hàng $Y$)."
          },
          {
            "id": "mi4_fc5",
            "front": "Cách tổng hợp đường cầu thị trường từ các đường cầu cá nhân?",
            "back": "Cộng theo chiều NGANG (cộng lượng cầu $Q_i$ của tất cả người mua tại mỗi mức giá $P$)."
          },
          {
            "id": "mi4_fc6",
            "front": "Phân biệt tác động thay thế và tác động thu nhập khi $P_X$ giảm?",
            "back": "Tác động thay thế: mua nhiều $X$ hơn vì $X$ rẻ tương đối so với $Y$. Tác động thu nhập: sức mua thực tăng lên."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i04_quiz",
      "moduleId": "mic_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Lựa chọn Người tiêu dùng (6 câu • 12 phút)",
      "summary": "Phòng thi tính giờ về hữu dụng biên, đường ngân sách và bài toán tối ưu tiêu dùng.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "mi4_q1",
            "type": "SINGLE_CHOICE",
            "content": "Khi người tiêu dùng ăn chiếc bánh thứ 5 và thấy hữu dụng biên $MU_5 < 0$, điều này có nghĩa là:",
            "options": [
              {
                "id": "a",
                "text": "Tổng hữu dụng $TU$ đang giảm xuống"
              },
              {
                "id": "b",
                "text": "Tổng hữu dụng $TU$ đang tăng chậm lại"
              },
              {
                "id": "c",
                "text": "Tổng hữu dụng đạt cực đại"
              },
              {
                "id": "d",
                "text": "Hữu dụng biên đang tăng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi $MU < 0$, mỗi đơn vị tiêu dùng thêm làm tổng hữu dụng $TU$ sụt giảm."
          },
          {
            "id": "mi4_q2",
            "type": "SINGLE_CHOICE",
            "content": "Cho $I = 100$, $P_X = 5$, $P_Y = 10$ và $TU = X \\cdot Y$. Giỏ hàng tối ưu $(X^*, Y^*)$ là:",
            "options": [
              {
                "id": "a",
                "text": "$X^* = 10, Y^* = 5$"
              },
              {
                "id": "b",
                "text": "$X^* = 5, Y^* = 10$"
              },
              {
                "id": "c",
                "text": "$X^* = 8, Y^* = 6$"
              },
              {
                "id": "d",
                "text": "$X^* = 12, Y^* = 4$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$\\frac{Y}{5} = \\frac{X}{10} \\Rightarrow X = 2Y$; thay vào $5(2Y) + 10Y = 100 \\Rightarrow Y^* = 5, X^* = 10$."
          },
          {
            "id": "mi4_q3",
            "type": "SINGLE_CHOICE",
            "content": "Nếu thu nhập $I$ tăng gấp đôi trong khi giá $P_X, P_Y$ giữ nguyên, đường ngân sách sẽ:",
            "options": [
              {
                "id": "a",
                "text": "Dịch chuyển song song ra phía ngoài"
              },
              {
                "id": "b",
                "text": "Xoay vào trong quanh trục tung"
              },
              {
                "id": "c",
                "text": "Dốc hơn trước"
              },
              {
                "id": "d",
                "text": "Không thay đổi vị trí"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tỷ giá $-P_X/P_Y$ không đổi nên độ dốc giữ nguyên, đường ngân sách dịch song song ra ngoài."
          },
          {
            "id": "mi4_q4",
            "type": "SINGLE_CHOICE",
            "content": "Tại giỏ hàng hiện tại, $MU_X = 30, P_X = 10$ và $MU_Y = 20, P_Y = 10$. Để tăng tổng hữu dụng với cùng ngân sách, người tiêu dùng nên:",
            "options": [
              {
                "id": "a",
                "text": "Mua thêm $X$ và bớt $Y$"
              },
              {
                "id": "b",
                "text": "Mua thêm $Y$ và bớt $X$"
              },
              {
                "id": "c",
                "text": "Giữ nguyên vì đã tối ưu"
              },
              {
                "id": "d",
                "text": "Giảm cả $X$ và $Y$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$MU_X/P_X = 3 > MU_Y/P_Y = 2$ → chuyển chi tiêu từ $Y$ sang $X$ để tăng tổng hữu dụng."
          },
          {
            "id": "mi4_q5",
            "type": "SINGLE_CHOICE",
            "content": "Hai đường bàng quan của cùng một người tiêu dùng lý trí có tính chất nào sau đây?",
            "options": [
              {
                "id": "a",
                "text": "Không bao giờ cắt nhau và đường càng xa gốc biểu thị hữu dụng càng cao"
              },
              {
                "id": "b",
                "text": "Cắt nhau tại điểm tối ưu"
              },
              {
                "id": "c",
                "text": "Luôn dốc lên từ trái sang phải"
              },
              {
                "id": "d",
                "text": "Đường càng gần gốc biểu thị hữu dụng càng cao"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đường bàng quan dốc xuống, lồi về gốc tọa độ, không cắt nhau và càng xa gốc thì mức thỏa mãn càng lớn."
          },
          {
            "id": "mi4_q6",
            "type": "SINGLE_CHOICE",
            "content": "Thị trường gồm 2 người tiêu dùng có hàm cầu $q_1 = 20 - P$ và $q_2 = 30 - 2P$. Hàm cầu thị trường là:",
            "options": [
              {
                "id": "a",
                "text": "$Q = 50 - 3P$"
              },
              {
                "id": "b",
                "text": "$Q = 25 - 1{,}5P$"
              },
              {
                "id": "c",
                "text": "$Q = 50 - 2P$"
              },
              {
                "id": "d",
                "text": "$Q = 10 - P$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cộng theo chiều ngang: $Q = q_1 + q_2 = (20 - P) + (30 - 2P) = 50 - 3P$ (với $P \\le 15$)."
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 2
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=xLSRMt-wWAM",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i05_art",
      "moduleId": "mic_m05",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 5: Lý thuyết về Nhà sản xuất",
      "summary": "Video Jacob Clifford + Năng suất cận biên giảm dần, đường đẳng lượng/đẳng phí, phối hợp tối ưu & đường mở rộng sản xuất.",
      "contentText": "## 1. Hàm sản xuất & Quy luật Năng suất cận biên giảm dần (Ngắn hạn)\n- **Hàm sản xuất**: $Q = f(K, L)$. Trong ngắn hạn, vốn $K$ cố định và lao động $L$ biến đổi.\n- **Năng suất trung bình**: $AP_L = \\frac{Q}{L}$. Năng suất cận biên: $MP_L = \\frac{\\Delta Q}{\\Delta L} = Q'(L)$.\n- **Quy luật năng suất cận biên giảm dần**: Khi tăng dần đầu vào biến đổi ($L$) kết hợp với đầu vào cố định ($K$), từ một ngưỡng nhất định, $MP_L$ sẽ giảm dần.\n- **Quan hệ hình học**: Đường $MP_L$ luôn cắt đường $AP_L$ tại điểm cực đại của $AP_L$.\n\n## 2. Đường Đẳng lượng & Đường Đẳng phí (Dài hạn)\n- **Đường đẳng lượng (*Isoquant*)**: Tập hợp các phối hợp $(K, L)$ tạo ra cùng 1 mức sản lượng $Q$. Độ dốc là Tỷ lệ thay thế kỹ thuật biên $MRTS_{LK} = -\\frac{MP_L}{MP_K}$.\n- **Đường đẳng phí (*Isocost*)**: $TC = wL + rK$ (với $w$ là tiền lương, $r$ là giá thuê vốn).\n\n## 3. Nguyên tắc Phối hợp Sản xuất Tối ưu & Đường Mở rộng Sản xuất\n$$\\frac{MP_L}{w} = \\frac{MP_K}{r} \\quad \\text{và} \\quad wL + rK = TC$$\n- Đường nối tất cả các điểm phối hợp đầu vào tối ưu khi doanh nghiệp tăng quy mô ngân sách gọi là Đường mở rộng sản xuất (Expansion Path).\n- **Hiệu suất theo quy mô**: Cho $Q = A K^\\alpha L^\\beta$: $\\alpha + \\beta > 1$ (tăng theo quy mô), $= 1$ (không đổi), $< 1$ (giảm theo quy mô).\n\n> [!EXAMPLE] Ví dụ tính toán có lời giải (Worked Example)\n> Doanh nghiệp có hàm sản xuất $Q = 2 K^{0{,}5} L^{0{,}5}$, giá lao động $w = 4$, giá vốn $r = 16$, tổng chi phí $TC = 320$.\n> - $MP_L = K^{0{,}5} L^{-0{,}5}$, $MP_K = K^{-0{,}5} L^{0{,}5} \\implies \\frac{MP_L}{MP_K} = \\frac{K}{L}$.\n> - **Tối ưu**: $\\frac{K}{L} = \\frac{w}{r} = \\frac{4}{16} = \\frac{1}{4} \\Rightarrow L = 4K$.\n> - Thay vào $TC$: $4(4K) + 16K = 320 \\Rightarrow 32K = 320 \\Rightarrow K^* = 10, L^* = 40$, sản lượng tối đa $Q^* = 2\\sqrt{400} = 40$.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e) — Chapter 7.2 (Production in the Short Run).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i05_fc",
      "moduleId": "mic_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Lý thuyết Nhà sản xuất (6 thẻ)",
      "summary": "6 thẻ nhớ nhanh $MP_L$, $AP_L$, đẳng lượng/đẳng phí và hiệu suất theo quy mô.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mi5_fc1",
            "front": "Đường năng suất cận biên ($MP_L$) cắt đường năng suất trung bình ($AP_L$) tại đâu?",
            "back": "Tại điểm CỰC ĐẠI của $AP_L$ (khi $MP_L > AP_L$ thì $AP_L$ tăng; khi $MP_L < AP_L$ thì $AP_L$ giảm)."
          },
          {
            "id": "mi5_fc2",
            "front": "Điều kiện phối hợp các yếu tố sản xuất tối ưu ($K, L$)?",
            "back": "$\\frac{MP_L}{w} = \\frac{MP_K}{r}$ (sản lượng tăng thêm trên mỗi đồng chi cho lao động và vốn bằng nhau)."
          },
          {
            "id": "mi5_fc3",
            "front": "Quy luật năng suất cận biên giảm dần chỉ áp dụng trong ngắn hạn hay dài hạn?",
            "back": "Trong NGẮN HẠN (khi có ít nhất một yếu tố đầu vào bị cố định như nhà xưởng, máy móc)."
          },
          {
            "id": "mi5_fc4",
            "front": "Với hàm Cobb-Douglas $Q = A K^\\alpha L^\\beta$, điều kiện hiệu suất TĂNG theo quy mô là gì?",
            "back": "$\\alpha + \\beta > 1$ (tăng cả $K$ và $L$ gấp đôi thì sản lượng tăng hơn gấp đôi)."
          },
          {
            "id": "mi5_fc5",
            "front": "Đường mở rộng sản xuất (Expansion Path) là gì?",
            "back": "Đường nối các điểm tiếp xúc tối ưu giữa đường đẳng lượng và đường đẳng phí khi tổng chi phí sản xuất thay đổi."
          },
          {
            "id": "mi5_fc6",
            "front": "Tỷ lệ thay thế kỹ thuật biên $MRTS_{LK}$ bằng tỷ số nào?",
            "back": "$MRTS_{LK} = -\\frac{\\Delta K}{\\Delta L} = \\frac{MP_L}{MP_K}$."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i05_quiz",
      "moduleId": "mic_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Lý thuyết Nhà sản xuất (6 câu • 12 phút)",
      "summary": "Phòng thi tính giờ về $MP, AP$, tối ưu hóa đầu vào và hiệu suất theo quy mô.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "mi5_q1",
            "type": "SINGLE_CHOICE",
            "content": "Khi $MP_L$ lớn hơn $AP_L$, đường năng suất trung bình $AP_L$ sẽ:",
            "options": [
              {
                "id": "a",
                "text": "Đang tăng lên"
              },
              {
                "id": "b",
                "text": "Đang giảm xuống"
              },
              {
                "id": "c",
                "text": "Đạt cực tiểu"
              },
              {
                "id": "d",
                "text": "Bằng 0"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Năng suất của lao động tăng thêm cao hơn mức bình quân sẽ kéo năng suất trung bình $AP_L$ đi lên."
          },
          {
            "id": "mi5_q2",
            "type": "SINGLE_CHOICE",
            "content": "Cho hàm sản xuất $Q = 5 K^{0{,}6} L^{0{,}7}$. Hàm sản xuất này có hiệu suất theo quy mô:",
            "options": [
              {
                "id": "a",
                "text": "Tăng theo quy mô"
              },
              {
                "id": "b",
                "text": "Không đổi theo quy mô"
              },
              {
                "id": "c",
                "text": "Giảm theo quy mô"
              },
              {
                "id": "d",
                "text": "Không xác định được"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$\\alpha + \\beta = 0{,}6 + 0{,}7 = 1{,}3 > 1$ → hiệu suất tăng theo quy mô."
          },
          {
            "id": "mi5_q3",
            "type": "SINGLE_CHOICE",
            "content": "Điều kiện để doanh nghiệp tối thiểu hóa chi phí cho một mức sản lượng cho trước là:",
            "options": [
              {
                "id": "a",
                "text": "$MP_L / w = MP_K / r$"
              },
              {
                "id": "b",
                "text": "$MP_L = MP_K$"
              },
              {
                "id": "c",
                "text": "$w = r$"
              },
              {
                "id": "d",
                "text": "$AP_L = AP_K$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đường đẳng lượng tiếp xúc với đường đẳng phí thấp nhất khi $MP_L/w = MP_K/r$."
          },
          {
            "id": "mi5_q4",
            "type": "SINGLE_CHOICE",
            "content": "Nếu thuê 4 công nhân tạo ra 40 sản phẩm và thuê 5 công nhân tạo ra 48 sản phẩm, năng suất cận biên của công nhân thứ 5 ($MP_5$) là:",
            "options": [
              {
                "id": "a",
                "text": "8 sản phẩm"
              },
              {
                "id": "b",
                "text": "9,6 sản phẩm"
              },
              {
                "id": "c",
                "text": "10 sản phẩm"
              },
              {
                "id": "d",
                "text": "48 sản phẩm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$MP_5 = Q_5 - Q_4 = 48 - 40 = 8$ sản phẩm."
          },
          {
            "id": "mi5_q5",
            "type": "SINGLE_CHOICE",
            "content": "Tại phối hợp hiện tại, $MP_L = 20, w = 5$ và $MP_K = 40, r = 20$. Để sản xuất hiệu quả hơn, doanh nghiệp nên:",
            "options": [
              {
                "id": "a",
                "text": "Tăng sử dụng lao động $L$ và giảm vốn $K$"
              },
              {
                "id": "b",
                "text": "Tăng sử dụng vốn $K$ và giảm lao động $L$"
              },
              {
                "id": "c",
                "text": "Giữ nguyên phối hợp hiện tại"
              },
              {
                "id": "d",
                "text": "Ngừng sản xuất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$MP_L/w = 4 > MP_K/r = 2$ nên mỗi đồng chi cho $L$ sinh ra nhiều sản lượng hơn → tăng $L$, giảm $K$."
          },
          {
            "id": "mi5_q6",
            "type": "SINGLE_CHOICE",
            "content": "Trong ngắn hạn, tổng sản lượng $Q$ đạt cực đại khi năng suất cận biên $MP_L$:",
            "options": [
              {
                "id": "a",
                "text": "Bằng 0"
              },
              {
                "id": "b",
                "text": "Đạt cực đại"
              },
              {
                "id": "c",
                "text": "Bằng $AP_L$"
              },
              {
                "id": "d",
                "text": "Nhỏ hơn 0"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$Q$ đạt cực đại tại điểm $Q'(L) = MP_L = 0$."
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 2
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=JdCgu1sOPDo",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i06_art",
      "moduleId": "mic_m06",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 6: Chi phí sản xuất",
      "summary": "Video Jacob Clifford + Chi phí kinh tế vs kế toán, hệ thống $TC, FC, VC, ATC, AVC, MC$ ngắn hạn & đường $LAC$ dài hạn.",
      "contentText": "## 1. Chi phí Kế toán, Chi phí Cơ hội & Chi phí Kinh tế\n- **Chi phí kế toán (*chi phí hiện*)**: Các khoản chi trả thực tế bằng tiền có hóa đơn chứng từ (tiền thuê mặt bằng, lương nhân viên, nguyên liệu).\n- **Chi phí ẩn**: Chi phí cơ hội của nguồn lực tự có (lương chủ doanh nghiệp bỏ qua, tiền lãi vốn tự có).\n- Chi phí kinh tế = Chi phí hiện + Chi phí ẩn.\n- Lợi nhuận kinh tế = Tổng doanh thu ($TR$) − Chi phí kinh tế (luôn nhỏ hơn hoặc bằng lợi nhuận kế toán).\n\n## 2. Hệ thống Chi phí Ngắn hạn\n- **Tổng chi phí**: $$TC = FC + VC$$\n- **Chi phí bình quân**: $$ATC = AFC + AVC = \\frac{TC}{Q} = \\frac{FC}{Q} + \\frac{VC}{Q}$$\n- **Chi phí biên**: $$MC = \\frac{\\Delta TC}{\\Delta Q} = \\frac{\\Delta VC}{\\Delta Q} = TC'(Q)$$\n- **Quy tắc hình học cực quan trọng**: Đường $MC$ luôn cắt cả $AVC$ và $ATC$ tại điểm CỰC TIỂU của chúng.\n\n## 3. Chi phí Dài hạn & Tính kinh tế theo quy mô\n- Đường chi phí bình quân dài hạn ($LAC$) là đường bao phía dưới của tất cả các đường $SAC$.\n- Nhánh đi xuống của $LAC$: Tính kinh tế theo quy mô (Economies of Scale — càng sản xuất lớn chi phí đơn vị càng giảm, rất rõ ở các nền tảng số như SaaS, TMĐT).\n- Nhánh đi lên của $LAC$: Tính phi kinh tế theo quy mô (do bộ máy quản lý cồng kềnh).\n\n> [!EXAMPLE] Ví dụ tính toán có lời giải (Worked Example)\n> Doanh nghiệp có hàm tổng chi phí ngắn hạn $TC = 2Q^2 + 10Q + 50$.\n> - $FC = 50$, $VC = 2Q^2 + 10Q$.\n> - $ATC = 2Q + 10 + \\frac{50}{Q}$, $AVC = 2Q + 10$, $MC = 4Q + 10$.\n> - Tìm $ATC_{\\min}$: Đặt $MC = ATC \\Rightarrow 4Q + 10 = 2Q + 10 + \\frac{50}{Q} \\Rightarrow 2Q^2 = 50 \\Rightarrow Q = 5$, và $ATC_{\\min} = 4(5) + 10 = 30$.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e) — Chapter 7 (Production, Costs, and Industry Structure).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i06_fc",
      "moduleId": "mic_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Chi phí sản xuất (6 thẻ)",
      "summary": "6 thẻ phân biệt lợi nhuận kinh tế/kế toán, $FC/VC/MC$ và tính kinh tế theo quy mô.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mi6_fc1",
            "front": "Lợi nhuận kinh tế khác Lợi nhuận kế toán ở điểm nào?",
            "back": "Lợi nhuận kinh tế trừ đi CẢ chi phí hiện lẫn chi phí ẩn (chi phí cơ hội của nguồn lực tự có)."
          },
          {
            "id": "mi6_fc2",
            "front": "Chi phí cố định bình quân ($AFC = FC/Q$) biến đổi thế nào khi sản lượng $Q$ tăng?",
            "back": "Luôn GIẢM DẦN liên tục và tiệm cận về 0 khi $Q$ càng lớn."
          },
          {
            "id": "mi6_fc3",
            "front": "Đường chi phí biên ($MC$) cắt đường $ATC$ và $AVC$ tại điểm nào?",
            "back": "Cắt tại điểm CỰC TIỂU ($ATC_{\\min}$ và $AVC_{\\min}$) của mỗi đường."
          },
          {
            "id": "mi6_fc4",
            "front": "Nếu $TC = Q^2 + 4Q + 100$ thì chi phí cố định $FC$ và chi phí biên $MC$ là gì?",
            "back": "$FC = 100$ (hằng số không chứa $Q$), và $MC = TC'(Q) = 2Q + 4$."
          },
          {
            "id": "mi6_fc5",
            "front": "Tính kinh tế theo quy mô (Economies of Scale) thể hiện như thế nào trên đường $LAC$?",
            "back": "Đường $LAC$ dốc xuống khi sản lượng tăng (chi phí trung bình dài hạn giảm dần)."
          },
          {
            "id": "mi6_fc6",
            "front": "Chi phí chìm (Sunk Cost) có nên ảnh hưởng đến quyết định sản xuất hiện tại không?",
            "back": "KHÔNG. Chi phí chìm đã phát sinh và không thể thu hồi nên không ảnh hưởng đến quyết định cận biên ở hiện tại."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i06_quiz",
      "moduleId": "mic_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Chi phí sản xuất (6 câu • 12 phút)",
      "summary": "Phòng thi tính giờ luyện tính $FC, VC, ATC, MC$, điểm $ATC_{\\min}$ và lợi nhuận kinh tế.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "mi6_q1",
            "type": "SINGLE_CHOICE",
            "content": "Cho hàm tổng chi phí $TC = Q^2 + 6Q + 36$. Mức sản lượng làm $ATC$ đạt cực tiểu là:",
            "options": [
              {
                "id": "a",
                "text": "$Q = 4$"
              },
              {
                "id": "b",
                "text": "$Q = 6$"
              },
              {
                "id": "c",
                "text": "$Q = 9$"
              },
              {
                "id": "d",
                "text": "$Q = 12$"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$MC = 2Q + 6$, $ATC = Q + 6 + 36/Q$. Đặt $MC = ATC \\Rightarrow Q = 36/Q \\Rightarrow Q = 6$."
          },
          {
            "id": "mi6_q2",
            "type": "SINGLE_CHOICE",
            "content": "Chủ quán cà phê có doanh thu 80 triệu/tháng, chi phí hiện 55 triệu/tháng và từ bỏ công việc văn phòng lương 20 triệu/tháng để tự quản lý. Lợi nhuận KINH TẾ của quán là:",
            "options": [
              {
                "id": "a",
                "text": "25 triệu đồng"
              },
              {
                "id": "b",
                "text": "5 triệu đồng"
              },
              {
                "id": "c",
                "text": "60 triệu đồng"
              },
              {
                "id": "d",
                "text": "-15 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Lợi nhuận kinh tế = $80 - (55 + 20) = 5$ triệu đồng."
          },
          {
            "id": "mi6_q3",
            "type": "SINGLE_CHOICE",
            "content": "Khi đường chi phí biên $MC$ nằm DƯỚI đường chi phí bình quân $ATC$, thì $ATC$ đang:",
            "options": [
              {
                "id": "a",
                "text": "Giảm xuống"
              },
              {
                "id": "b",
                "text": "Tăng lên"
              },
              {
                "id": "c",
                "text": "Đạt cực đại"
              },
              {
                "id": "d",
                "text": "Không đổi"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chi phí của đơn vị tăng thêm nhỏ hơn mức bình quân sẽ kéo $ATC$ giảm xuống."
          },
          {
            "id": "mi6_q4",
            "type": "SINGLE_CHOICE",
            "content": "Khoản chi nào sau đây là Chi phí cố định ($FC$) trong ngắn hạn của một nhà hàng?",
            "options": [
              {
                "id": "a",
                "text": "Tiền thuê mặt bằng ký hợp đồng cố định 1 năm"
              },
              {
                "id": "b",
                "text": "Tiền mua thực phẩm tươi sống theo lượng khách"
              },
              {
                "id": "c",
                "text": "Tiền bao bì hộp mang về"
              },
              {
                "id": "d",
                "text": "Tiền hoa hồng giao hàng tính theo từng đơn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tiền thuê mặt bằng cố định không đổi theo lượng suất ăn bán ra trong ngắn hạn."
          },
          {
            "id": "mi6_q5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao các công ty phần mềm (SaaS) có chi phí trung bình giảm rất mạnh khi số lượng người dùng tăng lên hàng triệu?",
            "options": [
              {
                "id": "a",
                "text": "Do chi phí cố định (R&D) lớn còn chi phí biên rất nhỏ, tạo tính kinh tế theo quy mô mạnh"
              },
              {
                "id": "b",
                "text": "Do chi phí biến đổi tăng nhanh hơn sản lượng"
              },
              {
                "id": "c",
                "text": "Do năng suất cận biên giảm dần ngay từ người dùng thứ 2"
              },
              {
                "id": "d",
                "text": "Do không phải trả chi phí cơ hội"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sản phẩm số có chi phí cố định đầu tư ban đầu lớn nhưng chi phí nhân bản ($MC$) gần bằng 0 → tính kinh tế theo quy mô cực lớn."
          },
          {
            "id": "mi6_q6",
            "type": "SINGLE_CHOICE",
            "content": "Khoảng cách thẳng đứng giữa đường $ATC$ và đường $AVC$ tại mỗi mức sản lượng chính là:",
            "options": [
              {
                "id": "a",
                "text": "Chi phí cố định bình quân ($AFC$)"
              },
              {
                "id": "b",
                "text": "Chi phí biên ($MC$)"
              },
              {
                "id": "c",
                "text": "Tổng chi phí cố định ($FC$)"
              },
              {
                "id": "d",
                "text": "Lợi nhuận biên"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vì $ATC = AVC + AFC \\Rightarrow ATC - AVC = AFC$."
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 2
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=Xx5-O8kDMvU",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i07_art",
      "moduleId": "mic_m07",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 7: Thị trường Cạnh tranh Hoàn toàn",
      "summary": "Video Khan Academy + Quy tắc $P = MR = MC$, điểm hòa vốn/đóng cửa, đường cung ngắn hạn & cân bằng dài hạn $\\Pi = 0$.",
      "contentText": "## 1. Đặc điểm Thị trường Cạnh tranh Hoàn toàn (Perfect Competition)\n- Vô số người mua và người bán quy mô nhỏ → Doanh nghiệp là NGƯỜI CHẤP NHẬN GIÁ (Price Taker).\n- Sản phẩm đồng nhất hoàn toàn; thông tin hoàn hảo; tự do gia nhập và rút lui khỏi ngành.\n- Đường cầu đối với từng doanh nghiệp là đường nằm ngang tại mức giá thị trường: $$P = AR = MR$$\n\n## 2. Tối đa hóa Lợi nhuận trong Ngắn hạn\n- **Nguyên tắc vàng**: $$P = MR = MC$$\n- **Điểm hòa vốn (*Break-even Point*)**: $P = ATC_{\\min}$ (lợi nhuận kinh tế $\\Pi = 0$).\n- **Điểm đóng cửa (*Shut-down Point*)**: $P = AVC_{\\min}$. Nếu $P < AVC_{\\min}$, doanh nghiệp nên ĐÓNG CỬA tạm thời trong ngắn hạn (chỉ lỗ $FC$, nhỏ hơn lỗ khi tiếp tục sản xuất). Nếu $AVC_{\\min} < P < ATC_{\\min}$, doanh nghiệp tiếp tục sản xuất để tối thiểu hóa lỗ.\n- Đường cung ngắn hạn của doanh nghiệp chính là phần đường $MC$ nằm phía trên $AVC_{\\min}$.\n\n## 3. Cân bằng Dài hạn\n- Nếu ngắn hạn có lợi nhuận kinh tế dương ($\\Pi > 0$) → doanh nghiệp mới gia nhập → cung thị trường tăng → giá giảm đến khi $P = LAC_{\\min}$ và **lợi nhuận kinh tế dài hạn bằng 0 ($\\Pi = 0$)**.\n\n> [!EXAMPLE] Ví dụ tính toán có lời giải (Worked Example)\n> Doanh nghiệp cạnh tranh hoàn toàn có $TC = Q^2 + 4Q + 100$, giá thị trường $P = 24$.\n> - $MC = 2Q + 4$. Đặt $P = MC \\Rightarrow 24 = 2Q + 4 \\Rightarrow Q^* = 10$.\n> - Tổng doanh thu $TR = 24 \\times 10 = 240$; Tổng chi phí $TC = 100 + 40 + 100 = 240$.\n> - Lợi nhuận $\\Pi = 240 - 240 = 0$ (đang ở đúng điểm hòa vốn $P = ATC_{\\min} = 24$!).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e) — Chapter 8 (Perfect Competition).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i07_fc",
      "moduleId": "mic_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 7: Cạnh tranh Hoàn toàn (6 thẻ)",
      "summary": "6 thẻ nhớ nhanh $P = MR = MC$, điểm hòa vốn, điểm đóng cửa và cân bằng dài hạn.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mi7_fc1",
            "front": "Đường cầu của 1 doanh nghiệp cạnh tranh hoàn toàn có hình dạng gì?",
            "back": "Đường thẳng NẰM NGANG tại mức giá thị trường ($P = AR = MR$), co giãn hoàn toàn."
          },
          {
            "id": "mi7_fc2",
            "front": "Điều kiện tối đa hóa lợi nhuận của doanh nghiệp cạnh tranh hoàn toàn?",
            "back": "$P = MC$ (với $P \\ge AVC_{\\min}$)."
          },
          {
            "id": "mi7_fc3",
            "front": "Khi nào doanh nghiệp cạnh tranh hoàn toàn phải ĐÓNG CỬA trong ngắn hạn?",
            "back": "Khi giá thị trường thấp hơn chi phí biến đổi bình quân tối thiểu ($P < AVC_{\\min}$)."
          },
          {
            "id": "mi7_fc4",
            "front": "Khi $AVC_{\\min} < P < ATC_{\\min}$, doanh nghiệp nên đóng cửa hay tiếp tục sản xuất?",
            "back": "TIẾP TỤC SẢN XUẤT để tối thiểu hóa lỗ (vì doanh thu đã bù hết $VC$ và bù được một phần $FC$)."
          },
          {
            "id": "mi7_fc5",
            "front": "Đường cung ngắn hạn của doanh nghiệp cạnh tranh hoàn toàn là đường nào?",
            "back": "Là phần nhánh đi lên của đường $MC$ kể từ điểm $AVC_{\\min}$ trở lên."
          },
          {
            "id": "mi7_fc6",
            "front": "Trong cân bằng dài hạn của thị trường cạnh tranh hoàn toàn, lợi nhuận kinh tế bằng bao nhiêu?",
            "back": "Bằng 0 ($P = LMC = LAC_{\\min}$) do tự do gia nhập và rút lui khỏi ngành."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i07_assign",
      "moduleId": "mic_m07",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2 (20% — Tuần 5–9): Phân tích Chi phí & Chiến lược Thị trường của Doanh nghiệp",
      "summary": "Nộp link bài phân tích cấu trúc chi phí & quyết định giá/sản lượng theo Rubric RUB002.",
      "contentText": "Đề bài (Đóng góp CLO2, CLO3, CLO4, CLO5):\n1. Chọn 1 doanh nghiệp thực tế tại Việt Nam và xác định doanh nghiệp đó hoạt động trong cấu trúc thị trường nào (Cạnh tranh hoàn toàn, Độc quyền, Độc quyền nhóm hay Cạnh tranh độc quyền). Nêu rõ 3 đặc điểm chứng minh.\n2. Liệt kê các khoản Chi phí cố định ($FC$) và Chi phí biến đổi ($VC$) chủ yếu của doanh nghiệp đó.\n3. Phân tích chiến lược định giá (hoặc phân biệt giá / khác biệt hóa sản phẩm) mà doanh nghiệp đang áp dụng để tối đa hóa lợi nhuận và đề xuất 2 khuyến nghị nâng cao hiệu quả kinh doanh.\n\n---\n📋 RUBRIC CHẤM ĐIỂM BÀI TẬP (RUB002 — 6 tiêu chí theo Đề cương 000840):\n• Format và trình bày (10%): Bố cục logic, font chữ nhất quán, không lỗi chính tả.\n• Hiểu và đáp ứng yêu cầu câu hỏi (15%): Trả lời toàn diện, đúng trọng tâm.\n• Áp dụng kiến thức đã học (20%): Vận dụng chính xác mô hình & công thức kinh tế vi mô.\n• Phân tích, lập luận và tư duy (20%): Lập luận chặt chẽ, có nhận định cá nhân.\n• Minh chứng và ví dụ (15%): Số liệu/ví dụ thực tế doanh nghiệp Việt Nam thuyết phục.\n• Tính sáng tạo, trung thực (20%): Không sao chép 100% từ AI hoặc nguồn khác.",
      "config": {
        "maxPoints": 10,
        "submissionHint": "Dán link Google Docs / Canva Slides / Google Drive (chế độ công khai xem)...",
        "rubric": [
          {
            "criterion": "Format và trình bày",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Thứ tự các ý trả lời sắp xếp hợp lý, font chữ, cỡ chữ, căn lề nhất quán, không lỗi chính tả."
          },
          {
            "criterion": "Hiểu và đáp ứng yêu cầu câu hỏi",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Hiểu đầy đủ yêu cầu, trả lời toàn diện, đúng trọng tâm từng ý hỏi."
          },
          {
            "criterion": "Áp dụng kiến thức đã học",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Kiến thức chính xác, đầy đủ, có chiều sâu; vận dụng tốt công thức và lý thuyết kinh tế vi mô."
          },
          {
            "criterion": "Phân tích, lập luận và tư duy",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Phân tích logic, lập luận chặt chẽ, có nhận định và đánh giá cá nhân."
          },
          {
            "criterion": "Minh chứng và ví dụ",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Ví dụ phù hợp, thực tế tại Việt Nam hoặc doanh nghiệp kinh tế số, minh chứng thuyết phục và cập nhật."
          },
          {
            "criterion": "Tính sáng tạo, trung thực",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Không sao chép câu trả lời từ AI hoặc từ người khác; có trích dẫn nguồn rõ ràng."
          }
        ]
      },
      "estimatedMinutes": 35,
      "sortOrder": 2
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i07_quiz",
      "moduleId": "mic_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 7: Cạnh tranh Hoàn toàn (6 câu • 12 phút)",
      "summary": "Phòng thi tính giờ luyện tính $Q^*$, lợi nhuận, điểm hòa vốn và điểm đóng cửa.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "mi7_q1",
            "type": "SINGLE_CHOICE",
            "content": "Doanh nghiệp cạnh tranh hoàn toàn có $TC = Q^2 + 2Q + 64$ và giá thị trường $P = 22$. Sản lượng tối đa hóa lợi nhuận $Q^*$ và lợi nhuận $\\Pi$ là:",
            "options": [
              {
                "id": "a",
                "text": "$Q^* = 10, \\Pi = 36$"
              },
              {
                "id": "b",
                "text": "$Q^* = 11, \\Pi = 40$"
              },
              {
                "id": "c",
                "text": "$Q^* = 10, \\Pi = 100$"
              },
              {
                "id": "d",
                "text": "$Q^* = 8, \\Pi = 0$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$MC = 2Q + 2 = 22 \\Rightarrow Q^* = 10$. $TR = 220$, $TC = 100 + 20 + 64 = 184 \\Rightarrow \\Pi = 36$."
          },
          {
            "id": "mi7_q2",
            "type": "SINGLE_CHOICE",
            "content": "Tại mức giá thị trường $P = 15$, doanh nghiệp cạnh tranh hoàn toàn có $ATC_{\\min} = 18$ và $AVC_{\\min} = 12$. Trong ngắn hạn, doanh nghiệp nên:",
            "options": [
              {
                "id": "a",
                "text": "Tiếp tục sản xuất dù bị lỗ để tối thiểu hóa lỗ"
              },
              {
                "id": "b",
                "text": "Đóng cửa ngay lập tức"
              },
              {
                "id": "c",
                "text": "Tăng giá bán lên 18"
              },
              {
                "id": "d",
                "text": "Mở rộng quy mô nhà xưởng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vì $AVC_{\\min} = 12 < P = 15 < ATC_{\\min} = 18$, doanh nghiệp vẫn bù được toàn bộ $VC$ và 1 phần $FC$ nên tiếp tục sản xuất."
          },
          {
            "id": "mi7_q3",
            "type": "SINGLE_CHOICE",
            "content": "Mức giá hòa vốn của doanh nghiệp có $TC = Q^2 + 2Q + 64$ là:",
            "options": [
              {
                "id": "a",
                "text": "$P = 18$"
              },
              {
                "id": "b",
                "text": "$P = 16$"
              },
              {
                "id": "c",
                "text": "$P = 20$"
              },
              {
                "id": "d",
                "text": "$P = 14$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$ATC = Q + 2 + 64/Q$ đạt cực tiểu tại $Q = 8 \\Rightarrow P_{\\text{hòa vốn}} = ATC_{\\min} = 8 + 2 + 8 = 18$."
          },
          {
            "id": "mi7_q4",
            "type": "SINGLE_CHOICE",
            "content": "Trong thị trường cạnh tranh hoàn toàn, câu nào sau đây ĐÚNG về doanh nghiệp?",
            "options": [
              {
                "id": "a",
                "text": "Là người chấp nhận giá (Price Taker)"
              },
              {
                "id": "b",
                "text": "Có toàn quyền quyết định giá thị trường"
              },
              {
                "id": "c",
                "text": "Cần chi ngân sách quảng cáo rất lớn để khác biệt hóa sản phẩm"
              },
              {
                "id": "d",
                "text": "Luôn thu được lợi nhuận siêu ngạch trong dài hạn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sản phẩm đồng nhất và quy mô nhỏ khiến doanh nghiệp chỉ có thể chấp nhận giá thị trường."
          },
          {
            "id": "mi7_q5",
            "type": "SINGLE_CHOICE",
            "content": "Nếu các doanh nghiệp trong ngành cạnh tranh hoàn toàn đang thu lợi nhuận kinh tế dương trong ngắn hạn, điều gì xảy ra trong dài hạn?",
            "options": [
              {
                "id": "a",
                "text": "Doanh nghiệp mới gia nhập ngành → cung tăng → giá giảm về $LAC_{\\min}$"
              },
              {
                "id": "b",
                "text": "Các doanh nghiệp rút lui khỏi ngành → giá tăng"
              },
              {
                "id": "c",
                "text": "Giá giữ nguyên mãi mãi"
              },
              {
                "id": "d",
                "text": "Ngành chuyển thành độc quyền"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lợi nhuận dương thu hút doanh nghiệp mới gia nhập cho đến khi lợi nhuận kinh tế về 0."
          },
          {
            "id": "mi7_q6",
            "type": "SINGLE_CHOICE",
            "content": "Đường cung ngắn hạn của doanh nghiệp cạnh tranh hoàn toàn trùng với:",
            "options": [
              {
                "id": "a",
                "text": "Phần đường $MC$ nằm phía trên điểm $AVC_{\\min}$"
              },
              {
                "id": "b",
                "text": "Toàn bộ đường $ATC$"
              },
              {
                "id": "c",
                "text": "Phần đường $MC$ nằm phía trên điểm $ATC_{\\min}$"
              },
              {
                "id": "d",
                "text": "Đường $AVC$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ở mọi mức giá $P \\ge AVC_{\\min}$, doanh nghiệp chọn $Q$ sao cho $P = MC$; dưới $AVC_{\\min}$ thì $Q = 0$."
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 3
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=Sb_-wfmJnHA",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i08_art",
      "moduleId": "mic_m08",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 8: Thị trường Độc quyền",
      "summary": "Video Crash Course #25 + $MR = MC$, phân biệt giá cấp 1/2/3, tổn thất vô ích ($DWL$) & biện pháp kiểm soát độc quyền.",
      "contentText": "## 1. Đặc điểm & Nguyên nhân Độc quyền (Monopoly)\n- Chỉ có duy nhất 1 người bán, sản phẩm không có hàng thay thế gần, rào cản gia nhập rất cao (độc quyền tự nhiên do tính kinh tế theo quy mô như lưới điện/nước sạch, bằng sáng chế, độc quyền tài nguyên hoặc luật định).\n- Doanh nghiệp độc quyền là NGƯỜI ĐỊNH GIÁ (Price Maker), đối mặt đường cầu thị trường dốc xuống $P = a - bQ$ và đường doanh thu biên nằm dưới đường cầu: $$MR = a - 2bQ$$\n\n## 2. Tối đa hóa Lợi nhuận & Chỉ số Lerner\n- **Nguyên tắc tối ưu**: $$MR = MC \\implies Q_M, \\text{ sau đó chiếu lên đường cầu để tìm } P_M > MC$$\n- **Sức mạnh độc quyền (*Chỉ số Lerner*)**: $$L = \\frac{P - MC}{P} = -\\frac{1}{E_D}$$\n\n## 3. Chiến lược Phân biệt giá (Price Discrimination)\n- **Cấp 1 (*Hoàn hảo*)**: Bán mỗi đơn vị ở đúng mức giá tối đa khách sẵn lòng trả (chiếm trọn thặng dư tiêu dùng, $DWL = 0$).\n- **Cấp 2 (*Theo khối lượng*)**: Giá bậc thang điện/nước, mua sỉ rẻ hơn mua lẻ.\n- **Cấp 3 (*Theo nhóm khách hàng*)**: Vé sinh viên/người cao tuổi, đặt giá cao hơn cho nhóm ít co giãn hơn.\n\n## 4. Tổn thất xã hội ($DWL$) & Kiểm soát Độc quyền\n- Độc quyền định giá cao hơn và sản xuất ít hơn mức hiệu quả xã hội ($P_M > P_C, Q_M < Q_C$), gây Tổn thất vô ích ($DWL$).\n- **3 biện pháp của Chính phủ**: (1) Định giá trần $P = MC$ (hoặc $P = ATC$ với độc quyền tự nhiên); (2) Đánh thuế (thuế khoán không làm đổi $Q_M$); (3) Luật Cạnh tranh / Chống độc quyền.\n\n> [!EXAMPLE] Ví dụ tính toán có lời giải (Worked Example)\n> Nhà độc quyền có đường cầu $P = 100 - Q$ và $MC = 20$ (không đổi).\n> - $MR = 100 - 2Q$. Đặt $MR = MC \\Rightarrow 100 - 2Q = 20 \\Rightarrow Q_M = 40$, $P_M = 100 - 40 = 60$.\n> - **Mức cạnh tranh hoàn toàn**: $P_C = MC = 20 \\Rightarrow Q_C = 80$.\n> - **Tổn thất vô ích**: $DWL = \\frac{1}{2}(P_M - MC)(Q_C - Q_M) = \\frac{1}{2}(60 - 20)(80 - 40) = 800$.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e) — Chapter 9 (Monopoly).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i08_fc",
      "moduleId": "mic_m08",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 8: Thị trường Độc quyền (6 thẻ)",
      "summary": "6 thẻ về $MR = MC$, chỉ số Lerner, 3 cấp phân biệt giá và kiểm soát độc quyền.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mi8_fc1",
            "front": "Nếu đường cầu của nhà độc quyền là $P = a - bQ$ thì đường $MR$ là gì?",
            "back": "$MR = a - 2bQ$ (cùng tung độ gốc $a$ nhưng có độ dốc gấp ĐÔI đường cầu)."
          },
          {
            "id": "mi8_fc2",
            "front": "Nhà độc quyền có đường cung riêng không?",
            "back": "KHÔNG. Vì không có mối quan hệ 1–1 duy nhất giữa giá và sản lượng cung ứng của nhà độc quyền."
          },
          {
            "id": "mi8_fc3",
            "front": "Công thức chỉ số Lerner đo sức mạnh độc quyền?",
            "back": "$L = \\frac{P - MC}{P} = -\\frac{1}{E_D}$ ($0 \\le L < 1$; càng gần 1 sức mạnh độc quyền càng lớn)."
          },
          {
            "id": "mi8_fc4",
            "front": "Phân biệt giá cấp 3 đặt giá CAO HƠN cho nhóm khách hàng nào?",
            "back": "Đặt giá cao hơn cho nhóm có cầu ÍT CO GIÃN hơn (như khách công tác bay giờ cao điểm so với khách du lịch)."
          },
          {
            "id": "mi8_fc5",
            "front": "Thuế khoán (thuế cố định một cục) đánh vào nhà độc quyền làm thay đổi giá $P_M$ và sản lượng $Q_M$ thế nào?",
            "back": "KHÔNG làm thay đổi $P_M$ và $Q_M$ (vì thuế khoán không ảnh hưởng đến $MC$), chỉ làm giảm lợi nhuận độc quyền."
          },
          {
            "id": "mi8_fc6",
            "front": "Công thức tính Tổn thất vô ích ($DWL$) của độc quyền tuyến tính?",
            "back": "$DWL = \\frac{1}{2}(P_M - MC)(Q_C - Q_M)$."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i08_quiz",
      "moduleId": "mic_m08",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 8: Thị trường Độc quyền (6 câu • 12 phút)",
      "summary": "Phòng thi tính giờ về $Q_M, P_M$, $DWL$, phân biệt giá và chính sách chống độc quyền.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "timeLimitMinutes": 12,
        "questions": [
          {
            "id": "mi8_q1",
            "type": "SINGLE_CHOICE",
            "content": "Nhà độc quyền đối mặt đường cầu $P = 80 - 2Q$ và có $MC = 20$. Sản lượng và giá tối đa hóa lợi nhuận $(Q_M, P_M)$ là:",
            "options": [
              {
                "id": "a",
                "text": "$Q_M = 15, P_M = 50$"
              },
              {
                "id": "b",
                "text": "$Q_M = 30, P_M = 20$"
              },
              {
                "id": "c",
                "text": "$Q_M = 20, P_M = 40$"
              },
              {
                "id": "d",
                "text": "$Q_M = 10, P_M = 60$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$MR = 80 - 4Q = 20 \\Rightarrow Q_M = 15$, $P_M = 80 - 2(15) = 50$."
          },
          {
            "id": "mi8_q2",
            "type": "SINGLE_CHOICE",
            "content": "Rạp chiếu phim giảm giá vé 30% cho học sinh – sinh viên có thẻ và giữ nguyên giá cho người đi làm là ví dụ của:",
            "options": [
              {
                "id": "a",
                "text": "Phân biệt giá cấp 3"
              },
              {
                "id": "b",
                "text": "Phân biệt giá cấp 1"
              },
              {
                "id": "c",
                "text": "Phân biệt giá cấp 2"
              },
              {
                "id": "d",
                "text": "Cạnh tranh hoàn toàn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chia thị trường thành các phân khúc khách hàng khác nhau với mức giá khác nhau là phân biệt giá cấp 3."
          },
          {
            "id": "mi8_q3",
            "type": "SINGLE_CHOICE",
            "content": "Tại mức sản lượng tối ưu của nhà độc quyền không phân biệt giá, mối quan hệ giữa giá $P_M$, doanh thu biên $MR$ và chi phí biên $MC$ là:",
            "options": [
              {
                "id": "a",
                "text": "$P_M > MR = MC$"
              },
              {
                "id": "b",
                "text": "$P_M = MR = MC$"
              },
              {
                "id": "c",
                "text": "$P_M < MR = MC$"
              },
              {
                "id": "d",
                "text": "$P_M = MC > MR$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vì đường cầu dốc xuống nằm trên $MR$, tại điểm $MR = MC$ ta luôn có $P_M > MR = MC$."
          },
          {
            "id": "mi8_q4",
            "type": "SINGLE_CHOICE",
            "content": "Nếu nhà độc quyền định giá $P = 50$ khi $MC = 30$, chỉ số sức mạnh độc quyền Lerner ($L$) bằng:",
            "options": [
              {
                "id": "a",
                "text": "0,4"
              },
              {
                "id": "b",
                "text": "0,6"
              },
              {
                "id": "c",
                "text": "0,67"
              },
              {
                "id": "d",
                "text": "1,67"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$L = \\frac{P - MC}{P} = \\frac{50 - 30}{50} = 0{,}4$."
          },
          {
            "id": "mi8_q5",
            "type": "SINGLE_CHOICE",
            "content": "Độc quyền tự nhiên (như truyền tải điện quốc gia, cấp nước sạch đô thị) xuất hiện chủ yếu do:",
            "options": [
              {
                "id": "a",
                "text": "Tính kinh tế theo quy mô lớn khiến 1 doanh nghiệp sản xuất có chi phí thấp hơn nhiều doanh nghiệp"
              },
              {
                "id": "b",
                "text": "Sản phẩm rất dễ làm giả"
              },
              {
                "id": "c",
                "text": "Chi phí cố định bằng 0"
              },
              {
                "id": "d",
                "text": "Không có rào cản gia nhập"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đường $LAC$ dốc xuống trên toàn bộ quy mô cầu thị trường tạo nên độc quyền tự nhiên."
          },
          {
            "id": "mi8_q6",
            "type": "SINGLE_CHOICE",
            "content": "Phân biệt giá cấp 1 (hoàn hảo) có tác động như thế nào đến Tổn thất vô ích ($DWL$)?",
            "options": [
              {
                "id": "a",
                "text": "Triệt tiêu hoàn toàn tổn thất vô ích ($DWL = 0$), nhưng toàn bộ thặng dư thuộc về người bán"
              },
              {
                "id": "b",
                "text": "Làm $DWL$ tăng gấp đôi"
              },
              {
                "id": "c",
                "text": "Chuyển toàn bộ thặng dư sang người tiêu dùng"
              },
              {
                "id": "d",
                "text": "Làm giảm sản lượng xuống 0"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi bán được từng đơn vị đúng giá sẵn lòng trả đến khi $P = MC$, sản lượng đạt mức hiệu quả $Q_C$ nên $DWL = 0$."
          }
        ]
      },
      "estimatedMinutes": 12,
      "sortOrder": 2
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=PCcVODWm-oY",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i09_art",
      "moduleId": "mic_m09",
      "itemType": "ARTICLE",
      "title": "Bài giảng Chương 9: Thị trường Độc quyền nhóm & Cạnh tranh Độc quyền",
      "summary": "Video Crash Course #26 + Lý thuyết trò chơi, Thế tiến thoái lưỡng nan người tù, Cartel & Cân bằng Cạnh tranh Độc quyền.",
      "contentText": "## 1. Thị trường Độc quyền nhóm (Oligopoly)\n- **Đặc điểm**: Chỉ có một vài doanh nghiệp lớn chi phối thị trường (VD: viễn thông Viettel/VNPT/MobiFone, hàng không, sàn thương mại điện tử), sản phẩm đồng nhất hoặc khác biệt, và có **tính phụ thuộc chiến lược lẫn nhau**.\n- **Trường hợp Hợp tác (*Cartel*)**: Các doanh nghiệp cấu kết hạn chế sản lượng để giữ giá cao như nhà độc quyền (VD: OPEC), nhưng liên minh rất dễ tan vỡ vì mỗi thành viên đều có động cơ gian lận sản xuất thêm.\n- **Trường hợp Không hợp tác (*Lý thuyết trò chơi — Game Theory*)**: Mỗi doanh nghiệp chọn chiến lược tối ưu khi biết chiến lược của đối thủ → **Cân bằng Nash**.\n- **Thế tiến thoái lưỡng nan của người tù (*Prisoner's Dilemma*)**: Giải thích vì sao 2 đối thủ dù biết hợp tác giữ giá sẽ cùng có lợi, nhưng vì lợi ích riêng vẫn chọn giảm giá / tung khuyến mãi mạnh.\n\n## 2. Thị trường Cạnh tranh Độc quyền (Monopolistic Competition)\n- **Đặc điểm**: Rất nhiều doanh nghiệp, tự do gia nhập/rút lui, nhưng **sản phẩm có sự khác biệt** (thương hiệu, hương vị, bao bì, dịch vụ — VD: quán cà phê, thời trang, nhà hàng).\n- **Ngắn hạn**: Định giá theo $MR = MC$ (giống độc quyền), có thể có lợi nhuận dương hoặc lỗ.\n- **Dài hạn**: Do tự do gia nhập, lợi nhuận kinh tế tiến về **0** ($P = ATC$), nhưng điểm tiếp xúc nằm ở nhánh ĐI XUỐNG của $ATC$ → xuất hiện **Công suất dư thừa** ($Q < Q_{ATC\\min}$) và giá cao hơn chi phí biên ($P > MC$).\n\n## 3. So sánh nhanh 4 Cấu trúc Thị trường\n- **Cạnh tranh hoàn toàn**: $P = MC$, dài hạn $\\Pi = 0$, hiệu quả tối đa.\n- **Cạnh tranh độc quyền**: $P > MC$, dài hạn $\\Pi = 0$, có công suất dư thừa nhưng đa dạng sản phẩm.\n- **Độc quyền nhóm**: Vài hãng lớn, tương tác chiến lược (Nash / Cartel).\n- **Độc quyền**: 1 hãng duy nhất, $P > MC$, có thể duy trì $\\Pi > 0$ dài hạn, có $DWL$.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- [OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e) — Chapter 10 (Monopolistic Competition and Oligopoly).\n- CORE Econ 2.0 (Microeconomics) — Unit 4: Strategic interactions and social dilemmas.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i09_fc",
      "moduleId": "mic_m09",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 9: Độc quyền nhóm & Cạnh tranh Độc quyền (6 thẻ)",
      "summary": "6 thẻ về Cân bằng Nash, Thế lưỡng nan người tù, Cartel và công suất dư thừa.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "mi9_fc1",
            "front": "Đặc trưng quan trọng nhất của thị trường Độc quyền nhóm (Oligopoly) là gì?",
            "back": "Tính phụ thuộc chiến lược lẫn nhau: quyết định giá/sản lượng của một hãng ảnh hưởng trực tiếp tới lợi nhuận của đối thủ."
          },
          {
            "id": "mi9_fc2",
            "front": "Cân bằng Nash (Nash Equilibrium) là gì?",
            "back": "Trạng thái mà không người chơi nào có thể cải thiện kết quả của mình bằng cách đơn phương thay đổi chiến lược khi đối thủ giữ nguyên."
          },
          {
            "id": "mi9_fc3",
            "front": "Chiến lược thống trị (Dominant Strategy) là gì?",
            "back": "Chiến lược luôn mang lại kết quả tốt nhất cho một người chơi bất kể đối thủ chọn chiến lược nào."
          },
          {
            "id": "mi9_fc4",
            "front": "Vì sao các liên minh Cartel (như OPEC) thường khó bền vững?",
            "back": "Vì mỗi thành viên đều có động cơ ngầm gian lận tăng sản lượng vượt hạn ngạch để thu thêm lợi nhuận ngắn hạn."
          },
          {
            "id": "mi9_fc5",
            "front": "Trong cân bằng dài hạn của Cạnh tranh Độc quyền, lợi nhuận kinh tế và công suất có đặc điểm gì?",
            "back": "Lợi nhuận kinh tế bằng 0 ($P = ATC$), nhưng vẫn có $P > MC$ và tồn tại CÔNG SUẤT DƯ THỪA ($Q < Q_{ATC\\min}$)."
          },
          {
            "id": "mi9_fc6",
            "front": "Công cụ cạnh tranh chủ yếu của doanh nghiệp Cạnh tranh Độc quyền là gì?",
            "back": "Khác biệt hóa sản phẩm, xây dựng thương hiệu, chất lượng dịch vụ và quảng cáo."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 1
    },
    {
      "classId": "pub_micro_000840",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i09_final",
      "moduleId": "mic_m09",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (12 câu bao phủ 9 Chương • 20 phút • 60%)",
      "summary": "Phòng thi tính giờ tổng hợp chuẩn cấu trúc thi kết thúc học phần Kinh tế Vi mô 000840.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "timeLimitMinutes": 20,
        "shuffleQuestions": true,
        "questions": [
          {
            "id": "mif_1",
            "type": "SINGLE_CHOICE",
            "content": "[C1] Đường giới hạn khả năng sản xuất (PPF) dịch chuyển ra phía ngoài khi:",
            "options": [
              {
                "id": "a",
                "text": "Có tiến bộ công nghệ hoặc gia tăng nguồn lực sản xuất"
              },
              {
                "id": "b",
                "text": "Tỷ lệ thất nghiệp tăng cao"
              },
              {
                "id": "c",
                "text": "Thị hiếu người tiêu dùng thay đổi"
              },
              {
                "id": "d",
                "text": "Chính phủ áp đặt giá trần"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mở rộng nguồn lực và công nghệ làm tăng năng lực sản xuất tối đa của nền kinh tế."
          },
          {
            "id": "mif_2",
            "type": "SINGLE_CHOICE",
            "content": "[C2] Cho $Q_d = 150 - 3P$ và $Q_s = 30 + 2P$. Giá cân bằng $P^*$ và lượng cân bằng $Q^*$ là:",
            "options": [
              {
                "id": "a",
                "text": "$P^* = 24, Q^* = 78$"
              },
              {
                "id": "b",
                "text": "$P^* = 30, Q^* = 60$"
              },
              {
                "id": "c",
                "text": "$P^* = 20, Q^* = 90$"
              },
              {
                "id": "d",
                "text": "$P^* = 25, Q^* = 75$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$150 - 3P = 30 + 2P \\Rightarrow 5P = 120 \\Rightarrow P^* = 24, Q^* = 150 - 72 = 78$."
          },
          {
            "id": "mif_3",
            "type": "SINGLE_CHOICE",
            "content": "[C3] Một ứng dụng nghe nhạc có độ co giãn cầu theo giá $|E_D| = 1{,}5$. Để tăng tổng doanh thu $TR$, doanh nghiệp nên:",
            "options": [
              {
                "id": "a",
                "text": "Giảm giá gói cước"
              },
              {
                "id": "b",
                "text": "Tăng giá gói cước"
              },
              {
                "id": "c",
                "text": "Giữ nguyên giá gói cước"
              },
              {
                "id": "d",
                "text": "Cắt giảm toàn bộ nội dung"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi $|E_D| > 1$ (cầu co giãn nhiều), giảm giá sẽ kéo lượng đăng ký tăng mạnh hơn tỷ lệ giảm giá → $TR$ tăng."
          },
          {
            "id": "mif_4",
            "type": "SINGLE_CHOICE",
            "content": "[C3] Chính phủ áp dụng mức lương tối thiểu cao hơn mức lương cân bằng thị trường (giá sàn) có xu hướng tạo ra:",
            "options": [
              {
                "id": "a",
                "text": "Dư thừa lao động (thất nghiệp)"
              },
              {
                "id": "b",
                "text": "Thiếu hụt lao động"
              },
              {
                "id": "c",
                "text": "Giảm tiền lương của mọi lao động"
              },
              {
                "id": "d",
                "text": "Cân bằng tuyệt đối"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giá sàn cao hơn mức cân bằng làm cung lao động vượt cầu lao động → dư thừa lao động."
          },
          {
            "id": "mif_5",
            "type": "SINGLE_CHOICE",
            "content": "[C4] Điều kiện tối ưu của người tiêu dùng khi phân bổ ngân sách $I$ cho 2 hàng hóa $X$ và $Y$ là:",
            "options": [
              {
                "id": "a",
                "text": "$MU_X / P_X = MU_Y / P_Y$ và $P_X X + P_Y Y = I$"
              },
              {
                "id": "b",
                "text": "$MU_X = MU_Y = 0$"
              },
              {
                "id": "c",
                "text": "$P_X = P_Y$"
              },
              {
                "id": "d",
                "text": "$TU_X = TU_Y$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mỗi đồng chi tiêu cuối cùng cho $X$ và $Y$ phải mang lại mức hữu dụng biên bằng nhau."
          },
          {
            "id": "mif_6",
            "type": "SINGLE_CHOICE",
            "content": "[C5] Trong ngắn hạn, quy luật năng suất cận biên giảm dần xảy ra bởi vì:",
            "options": [
              {
                "id": "a",
                "text": "Có ít nhất một yếu tố sản xuất bị cố định khi tăng dần yếu tố biến đổi"
              },
              {
                "id": "b",
                "text": "Tất cả các yếu tố đều tăng cùng tỷ lệ"
              },
              {
                "id": "c",
                "text": "Giá sản phẩm giảm xuống"
              },
              {
                "id": "d",
                "text": "Công nghệ lạc hậu dần theo thời gian"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi tăng thêm lao động trên một quy mô vốn/mặt bằng cố định, năng suất cận biên sẽ giảm dần sau một ngưỡng."
          },
          {
            "id": "mif_7",
            "type": "SINGLE_CHOICE",
            "content": "[C6] Cho $TC = 2Q^2 + 8Q + 32$. Tại mức sản lượng $Q = 4$, giá trị của $MC$ và $ATC$ lần lượt là:",
            "options": [
              {
                "id": "a",
                "text": "$MC = 24, ATC = 24$"
              },
              {
                "id": "b",
                "text": "$MC = 16, ATC = 24$"
              },
              {
                "id": "c",
                "text": "$MC = 24, ATC = 16$"
              },
              {
                "id": "d",
                "text": "$MC = 20, ATC = 20$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$MC = 4Q + 8 = 24$; $ATC = 2Q + 8 + 32/Q = 8 + 8 + 8 = 24$ (đúng điểm $ATC_{\\min}$)."
          },
          {
            "id": "mif_8",
            "type": "SINGLE_CHOICE",
            "content": "[C7] Điểm đóng cửa ngắn hạn của doanh nghiệp cạnh tranh hoàn toàn là điểm có giá thị trường bằng:",
            "options": [
              {
                "id": "a",
                "text": "$AVC_{\\min}$"
              },
              {
                "id": "b",
                "text": "$ATC_{\\min}$"
              },
              {
                "id": "c",
                "text": "$AFC$"
              },
              {
                "id": "d",
                "text": "0"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nếu $P < AVC_{\\min}$, doanh thu không đủ bù chi phí biến đổi nên doanh nghiệp đóng cửa để chỉ lỗ $FC$."
          },
          {
            "id": "mif_9",
            "type": "SINGLE_CHOICE",
            "content": "[C8] Nhà độc quyền có đường cầu $P = 120 - Q$ và $MC = 40$. Mức sản lượng tối đa hóa lợi nhuận $Q_M$ là:",
            "options": [
              {
                "id": "a",
                "text": "$Q_M = 40$"
              },
              {
                "id": "b",
                "text": "$Q_M = 80$"
              },
              {
                "id": "c",
                "text": "$Q_M = 60$"
              },
              {
                "id": "d",
                "text": "$Q_M = 20$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$MR = 120 - 2Q = 40 \\Rightarrow 2Q = 80 \\Rightarrow Q_M = 40$ (và $P_M = 80$)."
          },
          {
            "id": "mif_10",
            "type": "SINGLE_CHOICE",
            "content": "[C8] So với thị trường cạnh tranh hoàn toàn có cùng đường cầu và chi phí, thị trường độc quyền có:",
            "options": [
              {
                "id": "a",
                "text": "Giá cao hơn, sản lượng thấp hơn và tạo ra tổn thất vô ích ($DWL > 0$)"
              },
              {
                "id": "b",
                "text": "Giá thấp hơn và sản lượng cao hơn"
              },
              {
                "id": "c",
                "text": "Cùng mức giá và sản lượng"
              },
              {
                "id": "d",
                "text": "Không gây tổn thất phúc lợi xã hội"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Độc quyền hạn chế sản lượng để đẩy giá lên trên $MC$, gây tổn thất vô ích cho xã hội."
          },
          {
            "id": "mif_11",
            "type": "SINGLE_CHOICE",
            "content": "[C9] Đặc điểm dài hạn của doanh nghiệp trong thị trường Cạnh tranh Độc quyền là:",
            "options": [
              {
                "id": "a",
                "text": "Lợi nhuận kinh tế bằng 0, $P > MC$ và có công suất dư thừa"
              },
              {
                "id": "b",
                "text": "Lợi nhuận kinh tế luôn dương lớn và $P = MC$"
              },
              {
                "id": "c",
                "text": "Sản phẩm hoàn toàn đồng nhất không cần quảng cáo"
              },
              {
                "id": "d",
                "text": "Sản xuất đúng tại mức $ATC_{\\min}$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tự do gia nhập đưa lợi nhuận dài hạn về 0 tại điểm tiếp xúc bên trái $ATC_{\\min}$ → $P > MC$ và có công suất dư thừa."
          },
          {
            "id": "mif_12",
            "type": "SINGLE_CHOICE",
            "content": "[C9] Trong Lý thuyết trò chơi (Độc quyền nhóm), Cân bằng Nash là trạng thái mà:",
            "options": [
              {
                "id": "a",
                "text": "Không doanh nghiệp nào có động cơ đơn phương thay đổi chiến lược khi đối thủ giữ nguyên"
              },
              {
                "id": "b",
                "text": "Tổng lợi nhuận của cả ngành luôn đạt cực đại"
              },
              {
                "id": "c",
                "text": "Mọi doanh nghiệp đều rời khỏi thị trường"
              },
              {
                "id": "d",
                "text": "Các hãng luôn ký thỏa thuận Cartel thành công"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đó chính là định nghĩa chuẩn của Cân bằng Nash trong tương tác chiến lược."
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 2
    }
  ],
  "announcements": [
    {
      "id": "pub_ann_micro_1",
      "classId": "pub_micro_000840",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Kinh tế Vi mô (000840) — Chuẩn Deep OER v2.0",
      "content": "Khóa học được biên soạn chuẩn VNEconomics LMS v2.0 (3 Tín chỉ • 9 Chương • Đề cương 000840), tích hợp 9 video YouTube học thuật, ví dụ tính toán có lời giải KaTeX, giáo trình Mở OpenStax/CORE Econ/MIT OCW 14.01, 54 Flashcards, 9 phòng thi Quiz tính giờ và 2 Bài tập Rubric RUB002.\n• Điều kiện cấp Chứng nhận hoàn thành (PDF + QR): Hoàn thành tối thiểu 80% hoạt động và đạt điểm tổng kết ≥ 4.0/10.",
      "isPinned": true,
      "createdAt": "2026-12-24T01:58:52.955Z"
    }
  ]
}
MICRO_SEED_JSON;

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
