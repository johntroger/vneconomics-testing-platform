<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Kinh tế Vi mô (000840)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/microEconomicsLmsSeed.ts (10 modules, 42 published items).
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
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['mic_i09_art2']);
            if ($v2Chk->fetchColumn()) {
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
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 000840 • 3 Tín chỉ • 9 Chương). Tích hợp bài giảng chi tiết & ví dụ tính toán có lời giải KaTeX, 9 video YouTube học thuật (Crash Course, Jacob Clifford & Khan Academy), giáo trình mở OpenStax / CORE Econ / MIT OCW 14.01, 54 Flashcards, 10 bài Quiz phòng thi tính giờ và 2 Bài tập Rubric RUB002.",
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
          "activity": "Video + Bài giảng PPF + Flashcards + Quiz C1"
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Cung, Cầu và Giá thị trường",
          "activity": "Video + Cân bằng cung–cầu + Flashcards + Quiz C2"
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Sự co giãn & Can thiệp của Chính phủ",
          "activity": "Video + Co giãn & Thuế + Flashcards + Quiz C3 + Bài tập 1 (20%)"
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Lý thuyết Lựa chọn của Người tiêu dùng",
          "activity": "Video + Hữu dụng & Ngân sách + Flashcards + Quiz C4"
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Lý thuyết về Nhà sản xuất",
          "activity": "Video + Đẳng lượng/Đẳng phí + Flashcards + Quiz C5"
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 6: Chi phí sản xuất",
          "activity": "Video + Chi phí ngắn/dài hạn + Flashcards + Quiz C6"
        },
        {
          "week": "Tuần 7 (20g)",
          "topic": "Chương 7: Thị trường Cạnh tranh Hoàn toàn",
          "activity": "Video + Điểm hòa vốn/đóng cửa + Bài tập 2 (20%) + Quiz C7"
        },
        {
          "week": "Tuần 8 (20g)",
          "topic": "Chương 8: Thị trường Độc quyền",
          "activity": "Video + Phân biệt giá & DWL + Flashcards + Quiz C8"
        },
        {
          "week": "Tuần 9 (20g)",
          "topic": "Chương 9: Độc quyền nhóm & Cạnh tranh Độc quyền",
          "activity": "Video + Lý thuyết trò chơi + 6 Flashcards + Quiz C9 + Đề Cuối kỳ (14 câu • 60%)"
        }
      ],
      "capstoneScenario": {
        "title": "Hồ sơ Phân tích Thị trường & Chiến lược Định giá cho 1 Doanh nghiệp Việt Nam",
        "description": "Xuyên suốt 9 chương, bạn chọn 1 doanh nghiệp thực tế tại Việt Nam (VD: chuỗi cà phê, sàn TMĐT, hãng gọi xe công nghệ hoặc nhà bán lẻ) để phân tích cung–cầu, độ co giãn giá, cấu trúc chi phí và chiến lược định giá trong đúng cấu trúc thị trường của ngành đó.",
        "deliverables": [
          "Phân tích Cung – Cầu, Co giãn & Tác động Thuế/Giá trần (C2–C3)",
          "Phân tích Cấu trúc Chi phí & Chiến lược Cạnh tranh/Định giá (C6–C8)",
          "Đề tổng hợp Cuối kỳ 14 câu bao phủ 9 chương (≥ 60%)"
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
      "summary": "Phương pháp tự học 150 giờ theo chuẩn v2.2 và cấu trúc 9 chương Kinh tế Vi mô 000840.",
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
      "title": "Bài 1.1: Kinh tế học bắt đầu từ sự khan hiếm",
      "summary": "Hiểu chi phí cơ hội, tư duy cận biên, phân biệt phát biểu thực chứng và chuẩn tắc.",
      "contentText": "> Câu hỏi của bài: **đi học đại học thật sự tốn bao nhiêu tiền? Con số trên biên lai học phí đã đủ chưa?**\n\nHọc xong bài này, bạn tính được chi phí cơ hội của một quyết định, dùng được tư duy cận biên và phân biệt được phát biểu thực chứng với phát biểu chuẩn tắc *(CLO1, CLO4)*.\n\n## 1. Kinh tế học nghiên cứu điều gì\n\nNhu cầu của con người gần như không giới hạn, trong khi thời gian, tiền bạc, đất đai và lao động thì có hạn. Tình trạng đó gọi là **khan hiếm**. Vì khan hiếm nên phải lựa chọn, và **kinh tế học** nghiên cứu cách các cá nhân và xã hội lựa chọn để sử dụng nguồn lực có hạn.\n\n- **Kinh tế vi mô** nhìn vào từng người tiêu dùng, từng doanh nghiệp, từng thị trường. Ví dụ: vì sao giá cà phê tăng?\n- **Kinh tế vĩ mô** nhìn vào cả nền kinh tế. Ví dụ: vì sao lạm phát tăng?\n\n## 2. Chi phí cơ hội\n\n**Chi phí cơ hội** là giá trị của phương án **tốt nhất** bị bỏ qua khi ta chọn một phương án khác. Chú ý chữ \"tốt nhất\": ta không cộng tất cả các phương án bị bỏ qua lại.\n\n> [!EXAMPLE] Ví dụ 1: Chi phí thật của một tháng đi học\n> Minh nghỉ việc lương 6 triệu đồng mỗi tháng để học toàn thời gian. Học phí là 2 triệu mỗi tháng. Tiền ăn ở 4 triệu mỗi tháng, đi học hay đi làm đều phải chi như nhau.\n> **Chi phí bằng tiền do việc học gây ra:** 2 triệu đồng học phí.\n> **Thu nhập bị bỏ qua:** 6 triệu đồng.\n> **Chi phí cơ hội của một tháng học:** $2 + 6 = 8$ triệu đồng.\n> **Vì sao không tính 4 triệu ăn ở:** khoản này không thay đổi theo quyết định đi học, nên không liên quan.\n> **Hàm ý:** khi thị trường lao động sôi động và lương tăng, chi phí cơ hội của việc học cũng tăng, dù học phí không đổi.\n\n## 3. Tư duy cận biên\n\nPhần lớn quyết định không phải là \"làm hay không làm\" mà là \"làm thêm một chút nữa hay dừng\". So sánh **lợi ích biên** ($MB$, lợi ích của đơn vị tăng thêm) với **chi phí biên** ($MC$, chi phí của đơn vị tăng thêm):\n\n- Nếu $MB > MC$, làm thêm.\n- Nếu $MB < MC$, giảm bớt.\n- Dừng khi $MB = MC$.\n\nTiền đã chi và không lấy lại được gọi là **chi phí chìm**. Chi phí chìm không được phép ảnh hưởng đến quyết định hiện tại. Đã mua vé phim 100 nghìn đồng mà phim dở, câu hỏi đúng là \"hai tiếng tới tôi làm gì thì tốt hơn?\", không phải \"bỏ về thì phí tiền vé\".\n\n## 4. Thực chứng và chuẩn tắc\n\n| | Thực chứng (*positive*) | Chuẩn tắc (*normative*) |\n| :--- | :--- | :--- |\n| Trả lời câu hỏi | Điều gì xảy ra, vì sao? | Nên làm gì? |\n| Kiểm chứng bằng số liệu | Được | Không, vì có quan điểm giá trị |\n| Ví dụ | Tăng thuế thuốc lá làm giảm lượng tiêu thụ | Nhà nước nên tăng thuế thuốc lá |\n\nPhát biểu thực chứng không nhất thiết phải **đúng**. \"Giảm giá luôn làm doanh thu tăng\" là phát biểu thực chứng, kiểm chứng được, và bạn sẽ thấy ở Chương 3 rằng nó sai.\n\nKhi viết bài, hãy tách hai loại này ra. Trình bày dữ liệu trước, nêu quan điểm sau. Người đọc sẽ biết phần nào là sự thật, phần nào là ý kiến của bạn.\n\n## Tự kiểm tra trước khi sang bài sau\n\nBuổi tối bạn có thể làm thêm được 150 nghìn đồng, hoặc bán hàng online lời 200 nghìn đồng, hoặc xem phim. Bạn chọn xem phim, vé 90 nghìn đồng. Chi phí cơ hội là bao nhiêu?\n\n*Đáp án: 90 nghìn tiền vé cộng với 200 nghìn của phương án tốt nhất bị bỏ qua, tổng cộng 290 nghìn đồng. Không cộng thêm 150 nghìn, vì bạn chỉ làm được một việc trong buổi tối đó.*",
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
      "id": "mic_i01_art2",
      "moduleId": "mic_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Ba câu hỏi của doanh nghiệp và hai mô hình đầu tiên",
      "summary": "Đọc sơ đồ chu chuyển, vẽ và phân tích đường giới hạn khả năng sản xuất PPF.",
      "contentText": "> Câu hỏi của bài: **nền kinh tế có thể sản xuất nhiều hơn mọi thứ cùng lúc hay không?**\n\nHọc xong bài này, bạn giải thích được sơ đồ chu chuyển và dùng đường giới hạn khả năng sản xuất để phân tích sự đánh đổi *(CLO1, CLO3)*.\n\n## 1. Ba vấn đề kinh tế cơ bản\n\nVì nguồn lực có hạn, mọi doanh nghiệp và mọi nền kinh tế phải trả lời ba câu hỏi:\n\n1. **Sản xuất cái gì**, và bao nhiêu? Quán nên bán cà phê hay trà sữa?\n2. **Sản xuất như thế nào?** Thuê thêm người hay mua máy pha tự động?\n3. **Sản xuất cho ai?** Bán cho sinh viên với giá thấp hay cho dân văn phòng với giá cao?\n\nTrong kinh tế thị trường, giá cả dẫn dắt phần lớn câu trả lời. Trong kinh tế hỗn hợp như Việt Nam và hầu hết các nước, Nhà nước cũng tham gia bằng thuế, luật và dịch vụ công.\n\n## 2. Mô hình chu chuyển kinh tế\n\n**Mô hình** là bản đồ đơn giản hóa thực tế. Bản đồ bỏ bớt chi tiết để bạn thấy đường đi. Mô hình chu chuyển có hai chủ thể và hai thị trường:\n\n| | Thị trường hàng hóa, dịch vụ | Thị trường yếu tố sản xuất |\n| :--- | :--- | :--- |\n| Hộ gia đình | Người mua | Người bán lao động, vốn, đất đai |\n| Doanh nghiệp | Người bán | Người mua lao động, vốn, đất đai |\n| Dòng tiền | Chi tiêu của hộ thành doanh thu | Tiền lương, tiền lãi, tiền thuê thành thu nhập của hộ |\n\nHàng hóa và tiền chạy **ngược chiều** nhau. Chi tiêu của người này là thu nhập của người khác, ý này sẽ trở lại trong môn Kinh tế vĩ mô khi tính GDP.\n\n## 3. Đường giới hạn khả năng sản xuất\n\n**Đường PPF** (*Production Possibilities Frontier*) gồm các tổ hợp sản lượng tối đa đạt được khi dùng hết nguồn lực với công nghệ hiện có.\n\n- **Điểm nằm trên đường:** hiệu quả. Muốn thêm hàng này phải bớt hàng kia.\n- **Điểm nằm trong đường:** làm được nhưng lãng phí, ví dụ máy móc hoặc lao động đang nhàn rỗi.\n- **Điểm nằm ngoài đường:** chưa thể đạt được với nguồn lực hiện tại.\n\nĐộ dốc của đường PPF chính là chi phí cơ hội:\n\n$$\\text{Chi phí cơ hội của 1 đơn vị } X = \\frac{\\text{Lượng } Y \\text{ phải bỏ}}{\\text{Lượng } X \\text{ có thêm}}$$\n\n> [!EXAMPLE] Ví dụ 1: Xưởng may chọn áo hay quần\n> Khả năng sản xuất trong một ngày: A (100 áo, 0 quần), B (90 áo, 10 quần), C (70 áo, 20 quần), D (40 áo, 30 quần), E (0 áo, 40 quần).\n> **Từ A sang B:** bỏ 10 áo để có 10 quần, mỗi quần tốn 1 áo.\n> **Từ B sang C:** bỏ 20 áo để có 10 quần, mỗi quần tốn 2 áo.\n> **Từ C sang D:** mỗi quần tốn $30/10 = 3$ áo.\n> **Từ D sang E:** mỗi quần tốn $40/10 = 4$ áo.\n> **Nhận xét:** chi phí cơ hội tăng dần từ 1 đến 4 áo. Đây là **quy luật chi phí cơ hội tăng dần**.\n> **Phương án 60 áo và 20 quần:** làm được nhưng chưa hiệu quả, vì với 20 quần xưởng vẫn có thể làm tới 70 áo.\n\nVì sao chi phí tăng dần? Lúc đầu xưởng chuyển những thợ giỏi may quần nhất. Về sau phải chuyển cả những thợ vốn giỏi may áo, nên mất nhiều áo hơn cho mỗi chiếc quần. Vì thế đường PPF thường cong ra ngoài, tức lõm về phía gốc tọa độ. Nếu chi phí cơ hội không đổi, PPF là đường thẳng.\n\n## 4. Khi nào đường PPF dịch chuyển\n\n> [!EXAMPLE] Ví dụ 2: Phân biệt ba tình huống\n> **Xưởng gọi 5 thợ đang nghỉ chờ việc quay lại làm:** đường PPF không đổi, xưởng đi từ một điểm bên trong ra gần đường PPF hơn.\n> **Xưởng mua máy cắt tự động dùng cho cả áo và quần:** cả đường PPF dịch ra ngoài.\n> **Xưởng mua máy chỉ dùng để may quần:** đường PPF xoay ra ngoài ở phía trục quần, còn số áo tối đa vẫn là 100.\n\n> [!TIP] Góc nhìn Việt Nam: năng suất đẩy đường PPF ra ngoài\n> Theo Cục Thống kê, năng suất lao động năm 2025 của Việt Nam đạt 245,0 triệu đồng mỗi lao động, tăng 6,83% theo giá so sánh.\n> Mỗi lao động làm ra nhiều hơn nghĩa là cùng số người, nền kinh tế có thể sản xuất nhiều hơn cả hàng tiêu dùng lẫn máy móc. Đó là một cách nhìn thấy đường PPF dịch ra ngoài bằng số liệu thật.\n> Nguồn: [Cục Thống kê, Báo cáo kinh tế – xã hội quý IV và năm 2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Cho rằng điểm bên trong đường PPF là không thể đạt được.** Điểm bên trong đạt được nhưng lãng phí. Điểm bên ngoài mới không đạt được.\n> **Cho rằng giảm thất nghiệp làm PPF dịch ra ngoài.** Giảm thất nghiệp chỉ đưa nền kinh tế từ bên trong ra sát đường PPF.\n> **Lấy ngược tỷ số chi phí cơ hội.** Hỏi chi phí của một chiếc **quần** thì số quần nằm ở mẫu số.\n\n## Tự kiểm tra cuối chương\n\nTừ điểm (50 máy tính, 20 điện thoại) sang (40 máy tính, 40 điện thoại) trên đường PPF, chi phí cơ hội của một điện thoại là bao nhiêu?\n\n*Đáp án: bỏ 10 máy tính để có thêm 20 điện thoại, nên mỗi điện thoại tốn 0,5 máy tính.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e), chương 1 và 2.",
      "config": {},
      "estimatedMinutes": 25,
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
                "id": "b",
                "text": "Hoạt động chưa hiệu quả, còn nguồn lực nhàn rỗi"
              },
              {
                "id": "d",
                "text": "Đạt mức tăng trưởng công nghệ đột phá"
              },
              {
                "id": "a",
                "text": "Sử dụng hiệu quả toàn bộ nguồn lực"
              },
              {
                "id": "c",
                "text": "Ở trạng thái bất khả thi không thể đạt tới"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Các điểm bên trong PPF đều khả thi nhưng lãng phí nguồn lực (chưa hiệu quả).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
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
                "id": "d",
                "text": "4 triệu đồng"
              },
              {
                "id": "c",
                "text": "8 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Tổng chi phí cơ hội gồm chi phí hiện (2 triệu học phí) + thu nhập bị bỏ qua (6 triệu) = 8 triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mi1_q3",
            "type": "SINGLE_CHOICE",
            "content": "Sự kiện nào sau đây làm đường PPF dịch chuyển hẳn ra phía ngoài?",
            "options": [
              {
                "id": "c",
                "text": "Chuyển nguồn lực từ sản xuất lúa sang sản xuất cà phê"
              },
              {
                "id": "b",
                "text": "Ứng dụng công nghệ AI giúp nâng cao năng suất lao động toàn nền kinh tế"
              },
              {
                "id": "d",
                "text": "Mức giá chung của hàng hóa tăng lên"
              },
              {
                "id": "a",
                "text": "Giảm tỷ lệ thất nghiệp từ 6% xuống 3%"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giảm thất nghiệp chỉ đưa điểm từ trong ra biên PPF; tiến bộ công nghệ mới đẩy cả đường PPF ra ngoài.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mi1_q4",
            "type": "SINGLE_CHOICE",
            "content": "Từ điểm A (50 máy tính, 20 điện thoại) sang điểm B (40 máy tính, 40 điện thoại) trên đường PPF, chi phí cơ hội để sản xuất thêm 1 điện thoại là:",
            "options": [
              {
                "id": "b",
                "text": "2 máy tính"
              },
              {
                "id": "c",
                "text": "10 máy tính"
              },
              {
                "id": "a",
                "text": "0,5 máy tính"
              },
              {
                "id": "d",
                "text": "20 máy tính"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hy sinh 10 máy tính để có thêm 20 điện thoại → chi phí cơ hội = $10/20 = 0{,}5$ máy tính/điện thoại.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mi1_q5",
            "type": "SINGLE_CHOICE",
            "content": "Trong sơ đồ chu chuyển kinh tế, Doanh nghiệp đóng vai trò là người MUA trên thị trường nào?",
            "options": [
              {
                "id": "d",
                "text": "Không mua ở thị trường nào"
              },
              {
                "id": "a",
                "text": "Thị trường hàng hóa và dịch vụ"
              },
              {
                "id": "c",
                "text": "Cả hai thị trường"
              },
              {
                "id": "b",
                "text": "Thị trường các yếu tố sản xuất"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Doanh nghiệp mua lao động, vốn, đất đai từ hộ gia đình trên thị trường yếu tố sản xuất.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mi1_q6",
            "type": "FILL_IN_BLANK",
            "content": "Đường PPF cong lõm về gốc tọa độ phản ánh quy luật chi phí cơ hội ___ dần.",
            "sampleAnswer": "tăng",
            "explanation": "Khi sản xuất thêm càng nhiều một hàng hóa, chi phí cơ hội tính bằng hàng hóa kia càng tăng dần.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          }
        ],
        "shuffleQuestions": true
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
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
      "title": "Bài 2.1: Cầu và cung, trượt dọc hay dịch chuyển?",
      "summary": "Nắm quy luật cầu, quy luật cung và nhận ra yếu tố nào làm đường cầu, đường cung dịch chuyển.",
      "contentText": "> Câu hỏi của bài: **giá trà sữa tăng khiến người ta mua ít đi, còn giá cà phê tăng lại khiến trà sữa bán chạy hơn. Hai chuyện này khác nhau ở đâu?**\n\nHọc xong bài này, bạn viết được hàm cung, hàm cầu, phát biểu được hai quy luật và phân biệt được \"thay đổi lượng cầu\" với \"thay đổi cầu\" *(CLO1, CLO4)*.\n\n## 1. Cầu\n\n**Cầu** là lượng hàng mà người mua **muốn và có khả năng** mua ở mỗi mức giá, trong một thời gian nhất định, khi các yếu tố khác không đổi. Thích xe hơi mà không đủ tiền thì chưa phải là cầu.\n\nCó ba cách biểu diễn cùng một thông tin. Biểu cầu là bảng số, đường cầu là đồ thị, còn hàm cầu là công thức:\n\n$$Q_d = a - bP \\quad (b > 0)$$\n\n| Giá (nghìn đồng/ly) | Lượng cầu (nghìn ly) với $Q_d = 120 - 2P$ |\n| :---: | :---: |\n| 20 | 80 |\n| 30 | 60 |\n| 40 | 40 |\n\n**Quy luật cầu:** khi giá tăng, lượng cầu giảm, các yếu tố khác không đổi. Có hai lý do. Người mua chuyển sang hàng khác rẻ hơn tương đối, và sức mua của họ giảm đi.\n\n## 2. Cung\n\n**Cung** là lượng hàng mà người bán muốn và có khả năng bán ở mỗi mức giá. Hàm cung:\n\n$$Q_s = c + dP \\quad (d > 0)$$\n\n**Quy luật cung:** khi giá tăng, lượng cung tăng. Giá cao hơn bù được chi phí của những đơn vị sản xuất khó hơn, đắt hơn.\n\n## 3. Trượt dọc và dịch chuyển\n\nĐây là điểm dễ nhầm nhất của chương.\n\n- **Giá của chính hàng hóa đó** thay đổi: di chuyển **dọc theo** đường cầu. Ta nói \"lượng cầu thay đổi\".\n- **Yếu tố khác** thay đổi: **cả đường** cầu dịch sang vị trí mới. Ta nói \"cầu thay đổi\".\n\nCách kiểm tra: yếu tố đó có nằm trên trục tung hoặc trục hoành của đồ thị không? Nếu có là trượt dọc, nếu không là dịch chuyển.\n\n### Các yếu tố làm dịch chuyển đường cầu\n\n| Yếu tố | Cầu tăng khi | Ví dụ |\n| :--- | :--- | :--- |\n| Thu nhập, hàng thông thường | Thu nhập tăng | Du lịch, ăn nhà hàng |\n| Thu nhập, hàng thứ cấp | Thu nhập giảm | Mì gói, quần áo cũ |\n| Giá hàng thay thế | Giá hàng thay thế tăng | Thịt heo tăng giá, cầu thịt gà tăng |\n| Giá hàng bổ sung | Giá hàng bổ sung giảm | Máy in rẻ hơn, cầu mực in tăng |\n| Thị hiếu, kỳ vọng, số người mua | Tăng | Món mới gây sốt trên mạng xã hội |\n\n### Các yếu tố làm dịch chuyển đường cung\n\nGiá đầu vào, công nghệ, thuế và trợ cấp, kỳ vọng, số người bán và điều kiện tự nhiên. Chi phí giảm thì cung tăng, đường cung dịch **sang phải**.\n\n> [!EXAMPLE] Ví dụ 1: Bốn tin tức về thị trường trà sữa\n> **\"Quán tăng giá từ 30 lên 40 nghìn đồng một ly\":** trượt dọc đường cầu. Lượng cầu giảm từ 60 xuống 40 nghìn ly theo biểu cầu ở trên.\n> **\"Giá cà phê tăng mạnh\":** cà phê là hàng thay thế, cầu trà sữa tăng, đường cầu dịch sang phải.\n> **\"Giá sữa nguyên liệu tăng 20%\":** chi phí đầu vào tăng, cung giảm, đường cung dịch sang trái.\n> **\"Bài báo nói uống nhiều trà sữa hại sức khỏe\":** thị hiếu thay đổi, cầu giảm, đường cầu dịch sang trái.\n> **Mẹo:** mỗi tin tức thường chỉ tác động lên **một** đường trước tiên. Hãy hỏi tin đó liên quan đến người mua hay người bán.\n\n> [!TIP] Góc nhìn Việt Nam: khách quốc tế và cầu phòng khách sạn\n> Năm 2025, Việt Nam đón khoảng 21,2 triệu lượt khách quốc tế, tăng 20,4% so với năm trước. Số người mua tăng làm đường cầu phòng khách sạn dịch sang phải ở mọi mức giá.\n> Đây là \"cầu tăng\", không phải \"lượng cầu tăng\", vì nguyên nhân không phải là giá phòng thay đổi.\n> Nguồn: [Cục Thống kê, Báo cáo kinh tế – xã hội quý IV và năm 2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).\n\n## Tự kiểm tra trước khi sang bài sau\n\nGiá máy ảnh giảm mạnh. Điều gì xảy ra với (a) lượng cầu máy ảnh, (b) cầu ống kính máy ảnh, (c) cầu chụp ảnh thuê ngoài tiệm?\n\n*Đáp án: (a) lượng cầu tăng, trượt dọc đường cầu; (b) cầu tăng vì ống kính là hàng bổ sung; (c) cầu giảm vì đây là dịch vụ thay thế.*",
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
      "id": "mic_i02_art2",
      "moduleId": "mic_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Cân bằng thị trường và cách dự đoán giá",
      "summary": "Tính giá và lượng cân bằng, xác định dư thừa, thiếu hụt và dự đoán thay đổi khi thị trường biến động.",
      "contentText": "> Câu hỏi của bài: **không ai ra lệnh, vì sao thị trường vẫn tìm ra được một mức giá?**\n\nHọc xong bài này, bạn tính được cân bằng thị trường và dự đoán được giá, lượng thay đổi theo hướng nào khi có biến động *(CLO1, CLO3)*.\n\n## 1. Cân bằng là gì\n\n**Cân bằng thị trường** là mức giá mà tại đó lượng cầu bằng lượng cung:\n\n$$Q_d = Q_s$$\n\nTại mức giá này, ai muốn mua đều mua được, ai muốn bán đều bán được, nên không có áp lực thay đổi giá.\n\n- Giá **cao hơn** cân bằng: lượng cung lớn hơn lượng cầu, hàng **dư thừa**. Người bán giảm giá để xả hàng.\n- Giá **thấp hơn** cân bằng: lượng cầu lớn hơn lượng cung, hàng **thiếu hụt**. Người mua chấp nhận trả cao hơn, giá tăng.\n\n> [!EXAMPLE] Ví dụ 1: Tìm cân bằng của thị trường trà sữa\n> Cho $Q_d = 120 - 2P$ và $Q_s = -20 + 3P$, với $P$ tính bằng nghìn đồng một ly, $Q$ tính bằng nghìn ly.\n> **Bước 1, cho cung bằng cầu:** $120 - 2P = -20 + 3P$, suy ra $5P = 140$ và $P = 28$.\n> **Bước 2, thay vào hàm cầu:** $Q = 120 - 2 \\times 28 = 64$.\n> **Bước 3, kiểm tra bằng hàm cung:** $Q = -20 + 3 \\times 28 = 64$, khớp.\n> **Nếu giá đang là 32 nghìn đồng:** lượng cầu là 56, lượng cung là 76, dư thừa 20 nghìn ly. Giá chịu áp lực giảm.\n> **Nếu giá đang là 24 nghìn đồng:** lượng cầu là 72, lượng cung là 52, thiếu hụt 20 nghìn ly. Giá chịu áp lực tăng.\n\n## 2. Bốn trường hợp dịch chuyển\n\n| Biến động | Giá cân bằng | Lượng cân bằng |\n| :--- | :---: | :---: |\n| Cầu tăng | Tăng | Tăng |\n| Cầu giảm | Giảm | Giảm |\n| Cung tăng | Giảm | Tăng |\n| Cung giảm | Tăng | Giảm |\n\nCầu thay đổi làm giá và lượng đi **cùng chiều**. Cung thay đổi làm giá và lượng đi **ngược chiều**. Nhờ vậy, khi thấy giá tăng mà lượng bán giảm, bạn có thể đoán nguyên nhân nằm ở phía cung.\n\n### Khi cả hai cùng dịch chuyển\n\nKhi cung và cầu thay đổi cùng lúc, bạn luôn biết chắc **một** trong hai đại lượng, đại lượng còn lại tùy vào bên nào mạnh hơn. Ví dụ cung và cầu cùng tăng: lượng chắc chắn tăng, còn giá có thể tăng, giảm hoặc giữ nguyên.\n\n> [!EXAMPLE] Ví dụ 2: Quy trình ba bước khi có tin tức mới\n> Tin: \"Giá sữa tăng làm chi phí mỗi ly trà sữa tăng thêm 5 nghìn đồng.\"\n> **Bước 1, đường nào đổi:** chi phí của người bán, vậy là đường cung.\n> **Bước 2, hướng nào:** cung giảm, dịch sang trái. Người bán đòi thêm 5 nghìn đồng cho cùng một lượng, nên hàm cung mới là $Q_s = -20 + 3(P - 5) = -35 + 3P$.\n> **Bước 3, cân bằng mới:** $120 - 2P = -35 + 3P$, suy ra $P = 31$ và $Q = 58$.\n> **Đọc kết quả:** giá tăng từ 28 lên 31, lượng giảm từ 64 xuống 58.\n> **Điều thú vị:** chi phí tăng 5 nghìn nhưng giá chỉ tăng 3 nghìn. Người bán phải tự chịu 2 nghìn còn lại. Chương 3 sẽ giải thích vì sao tỷ lệ chia là như vậy.\n\n## 3. Giới hạn của mô hình\n\nMô hình cung cầu đúng nhất khi có nhiều người mua, nhiều người bán và hàng hóa giống nhau. Thị trường có vài doanh nghiệp lớn (Chương 8 và 9) hoạt động khác. Giá trong thực tế cũng không điều chỉnh tức thời: giá thuê nhà thường cố định theo hợp đồng cả năm.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Lý luận vòng tròn:** \"Cầu tăng làm giá tăng, giá tăng làm cầu giảm, nên giá trở về cũ.\" Sai, vì giá tăng chỉ làm **lượng cầu** giảm dọc theo đường cầu mới, không kéo đường cầu quay lại.\n> **Nhầm hướng dịch của đường cung.** Cung tăng là dịch **sang phải**, dù nhìn trên hình có vẻ như \"đi xuống\".\n> **Nhầm hàng thay thế với hàng bổ sung.** Giá cà phê tăng làm cầu trà **tăng**, nhưng làm cầu sữa đặc pha cà phê **giảm**.\n\n## Tự kiểm tra cuối chương\n\nCho $Q_d = 100 - 2P$ và $Q_s = 20 + 2P$. Tìm cân bằng. Nếu thu nhập tăng làm cầu thành $Q_d = 120 - 2P$ thì sao?\n\n*Đáp án: ban đầu P = 20, Q = 60. Sau khi cầu tăng: 120 − 2P = 20 + 2P nên P = 25, Q = 70. Cả giá và lượng đều tăng, đúng với bảng ở mục 2.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e), chương 3 về cung và cầu.",
      "config": {},
      "estimatedMinutes": 25,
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
                "id": "b",
                "text": "$P^* = 25, Q^* = 50$"
              },
              {
                "id": "c",
                "text": "$P^* = 30, Q^* = 40$"
              },
              {
                "id": "a",
                "text": "$P^* = 20, Q^* = 60$"
              },
              {
                "id": "d",
                "text": "$P^* = 15, Q^* = 70$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$100 - 2P = 20 + 2P \\Rightarrow 4P = 80 \\Rightarrow P^* = 20, Q^* = 60$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mi2_q2",
            "type": "SINGLE_CHOICE",
            "content": "Yếu tố nào sau đây gây ra sự TRƯỢT DỌC trên đường cầu của điện thoại thông minh?",
            "options": [
              {
                "id": "b",
                "text": "Giá bán chính điện thoại đó giảm 10%"
              },
              {
                "id": "a",
                "text": "Thu nhập người tiêu dùng tăng 15%"
              },
              {
                "id": "d",
                "text": "Giá gói cước 5G giảm mạnh"
              },
              {
                "id": "c",
                "text": "Thị hiếu người tiêu dùng chuyển sang dòng máy khác"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Chỉ thay đổi giá của chính hàng hóa đó mới gây trượt dọc trên đường cầu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mi2_q3",
            "type": "SINGLE_CHOICE",
            "content": "Nếu thịt heo và thịt gà là hai hàng hóa thay thế, khi giá thịt heo tăng mạnh sẽ làm thị trường thịt gà:",
            "options": [
              {
                "id": "d",
                "text": "Không thay đổi điểm cân bằng"
              },
              {
                "id": "a",
                "text": "Đường cầu thịt gà dịch phải → $P^*$ tăng, $Q^*$ tăng"
              },
              {
                "id": "c",
                "text": "Đường cung thịt gà dịch trái → $P^*$ tăng, $Q^*$ giảm"
              },
              {
                "id": "b",
                "text": "Đường cầu thịt gà dịch trái → $P^*$ giảm, $Q^*$ giảm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Người tiêu dùng chuyển sang mua thịt gà thay cho thịt heo nên cầu thịt gà tăng (dịch phải), làm cả $P^*$ và $Q^*$ tăng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mi2_q4",
            "type": "SINGLE_CHOICE",
            "content": "Khi giá thị trường đang cao hơn giá cân bằng ($P > P^*$), thị trường rơi vào trạng thái:",
            "options": [
              {
                "id": "b",
                "text": "Dư thừa hàng hóa, giá có xu hướng giảm"
              },
              {
                "id": "a",
                "text": "Thiếu hụt hàng hóa, giá có xu hướng tăng"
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
            "explanation": "Ở mức giá $P > P^*$, $Q_s > Q_d$ gây dư thừa (thặng dư cung), người bán phải hạ giá để bán hết hàng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mi2_q5",
            "type": "SINGLE_CHOICE",
            "content": "Công nghệ sản xuất chip bán dẫn tiến bộ giúp giảm mạnh chi phí sản xuất sẽ làm thị trường chip:",
            "options": [
              {
                "id": "d",
                "text": "Cầu dịch trái → $P^*$ giảm, $Q^*$ giảm"
              },
              {
                "id": "a",
                "text": "Cung dịch phải → $P^*$ giảm, $Q^*$ tăng"
              },
              {
                "id": "c",
                "text": "Cầu dịch phải → $P^*$ tăng, $Q^*$ tăng"
              },
              {
                "id": "b",
                "text": "Cung dịch trái → $P^*$ tăng, $Q^*$ giảm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giảm chi phí nhờ công nghệ đẩy đường cung sang phải, làm giá giảm và sản lượng cân bằng tăng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mi2_q6",
            "type": "SINGLE_CHOICE",
            "content": "Khi thu nhập tăng lên nhưng người tiêu dùng lại mua ÍT mì gói hơn, mì gói trong trường hợp này là:",
            "options": [
              {
                "id": "b",
                "text": "Hàng hóa xa xỉ"
              },
              {
                "id": "d",
                "text": "Hàng hóa bổ sung"
              },
              {
                "id": "c",
                "text": "Hàng hóa thông thường"
              },
              {
                "id": "a",
                "text": "Hàng hóa thứ cấp (Inferior good)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hàng hóa có cầu nghịch biến với thu nhập được gọi là hàng hóa thứ cấp.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          }
        ],
        "shuffleQuestions": true
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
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
      "title": "Bài 3.1: Độ co giãn và bài toán tăng hay giảm giá",
      "summary": "Tính độ co giãn của cầu, cung và dùng nó để dự đoán doanh thu.",
      "contentText": "> Câu hỏi của bài: **quán đang ế, có nên giảm giá không? Khi nào giảm giá làm doanh thu tăng, khi nào làm doanh thu giảm?**\n\nHọc xong bài này, bạn tính và diễn giải được các hệ số co giãn, từ đó tư vấn được chính sách giá *(CLO1, CLO3)*.\n\n## 1. Độ co giãn của cầu theo giá\n\n**Độ co giãn** đo mức phản ứng của lượng cầu khi giá thay đổi 1%:\n\n$$E_D = \\frac{\\%\\Delta Q_d}{\\%\\Delta P}$$\n\nVới hàm cầu $Q_d = a - bP$, độ co giãn tại một điểm là:\n\n$$E_D = -b \\times \\frac{P}{Q}$$\n\n$E_D$ gần như luôn âm vì giá và lượng cầu ngược chiều. Người ta thường nói về trị tuyệt đối.\n\n| Trị tuyệt đối của $E_D$ | Tên gọi | Giá tăng thì doanh thu |\n| :--- | :--- | :--- |\n| Lớn hơn 1 | Co giãn nhiều | Giảm |\n| Bằng 1 | Co giãn đơn vị | Không đổi, doanh thu đang cao nhất |\n| Nhỏ hơn 1 | Co giãn ít | Tăng |\n\nVì sao có quy tắc này? Doanh thu là $TR = P \\times Q$. Nếu giá giảm 10% mà lượng tăng 20%, phần tăng thắng phần giảm. Nếu lượng chỉ tăng 5%, phần giảm thắng.\n\n> [!EXAMPLE] Ví dụ 1: Quán trà sữa nên đặt giá bao nhiêu?\n> Hàm cầu của quán là $Q = 120 - 2P$ (ly mỗi ngày, giá tính bằng nghìn đồng).\n> **Tại giá 40:** $Q = 40$, $E_D = -2 \\times 40/40 = -2$. Cầu co giãn nhiều. Doanh thu là 1.600 nghìn đồng.\n> **Giảm giá còn 30:** $Q = 60$, $E_D = -2 \\times 30/60 = -1$. Doanh thu là 1.800 nghìn đồng, cao nhất.\n> **Giảm tiếp còn 20:** $Q = 80$, $E_D = -2 \\times 20/80 = -0{,}5$. Doanh thu còn 1.600 nghìn đồng.\n> **Kết luận:** giảm giá từ 40 xuống 30 là đúng, giảm tiếp xuống 20 là sai.\n> **Lưu ý:** doanh thu cao nhất chưa chắc là lợi nhuận cao nhất, vì bán 60 ly tốn nhiều nguyên liệu hơn bán 40 ly.\n\nVí dụ trên còn cho thấy một điều: trên **cùng một đường cầu thẳng**, độ co giãn thay đổi theo từng điểm. Đừng nhầm độ co giãn với độ dốc.\n\n## 2. Điều gì làm cầu co giãn nhiều hay ít\n\n- **Có nhiều hàng thay thế** thì co giãn nhiều. Một nhãn nước suối co giãn hơn nước uống nói chung.\n- **Hàng thiết yếu** co giãn ít, như thuốc chữa bệnh. Hàng xa xỉ co giãn nhiều.\n- **Tỷ trọng trong ngân sách** càng lớn càng co giãn. Muối tăng giá gấp đôi ít ai để ý.\n- **Thời gian** càng dài càng co giãn. Xăng tăng giá, ngày mai bạn vẫn đi xe, nhưng vài năm sau có thể chuyển sang xe điện.\n\n## 3. Hai độ co giãn khác của cầu\n\n**Theo thu nhập**, $E_I$: âm là hàng thứ cấp; từ 0 đến 1 là hàng thiết yếu; lớn hơn 1 là hàng xa xỉ.\n\n**Chéo**, $E_{XY}$, là phần trăm thay đổi của cầu X khi giá Y thay đổi 1%: dương là hàng thay thế, âm là hàng bổ sung, bằng 0 là hai hàng độc lập.\n\n## 4. Độ co giãn của cung\n\n$$E_S = \\frac{\\%\\Delta Q_s}{\\%\\Delta P}$$\n\nCung co giãn ít khi khó mở rộng sản xuất nhanh. Vào giờ cao điểm, số phòng khách sạn ở một khu du lịch gần như cố định, nên cầu tăng sẽ đẩy giá lên mạnh thay vì tăng số phòng. Trong dài hạn, khách sạn mới được xây, cung co giãn hơn.\n\n> [!EXAMPLE] Ví dụ 2: Hai ứng dụng gọi xe có cạnh tranh nhau không?\n> Ứng dụng A tăng giá 10%, số chuyến của ứng dụng B tăng 14%.\n> **Tính:** $E_{BA} = 14\\%/10\\% = 1{,}4$.\n> **Đọc kết quả:** số dương, vậy A và B thay thế nhau. Giá trị lớn hơn 1 cho thấy khách chuyển qua lại khá dễ.\n> **Hàm ý:** A khó tăng giá một mình. Muốn giữ khách, A cần tạo khác biệt về chất lượng hoặc chương trình tích điểm.\n\n## Tự kiểm tra trước khi sang bài sau\n\nGiá vé xem phim tăng từ 80 lên 88 nghìn đồng, lượng vé giảm từ 1.000 xuống 850. Cầu co giãn nhiều hay ít? Doanh thu thay đổi ra sao?\n\n*Đáp án: giá tăng 10%, lượng giảm 15%, trị tuyệt đối của độ co giãn là 1,5, co giãn nhiều. Doanh thu giảm từ 80 triệu xuống 74,8 triệu đồng.*",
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
      "id": "mic_i03_art2",
      "moduleId": "mic_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Thuế, giá trần và giá sàn",
      "summary": "Tính phân chia gánh nặng thuế, tổn thất vô ích và hệ quả của can thiệp giá.",
      "contentText": "> Câu hỏi của bài: **Nhà nước đánh thuế người bán, vì sao người mua vẫn phải trả nhiều hơn?**\n\nHọc xong bài này, bạn tính được gánh nặng thuế và phân tích được mặt được, mặt mất của các chính sách can thiệp giá *(CLO3, CLO4, CLO5)*.\n\n## 1. Ai thật sự trả thuế?\n\nKhi mỗi đơn vị hàng bị đánh thuế $t$, xuất hiện khoảng cách giữa giá người mua trả $P_b$ và giá người bán nhận $P_s$:\n\n$$P_b - P_s = t$$\n\n> [!EXAMPLE] Ví dụ 1: Đánh thuế 4 nghìn đồng mỗi đơn vị\n> Cho $Q_d = 100 - 2P$ và $Q_s = 20 + 2P$. Trước thuế: $P = 20$, $Q = 60$.\n> **Bước 1, hàm cung sau thuế:** người bán chỉ nhận $P - 4$, nên $Q_s = 20 + 2(P - 4) = 12 + 2P$.\n> **Bước 2, cân bằng mới:** $100 - 2P = 12 + 2P$, suy ra $P_b = 22$ và $Q = 56$.\n> **Bước 3, giá người bán nhận:** $P_s = 22 - 4 = 18$.\n> **Bước 4, chia gánh nặng:** người mua trả thêm 2, người bán nhận ít đi 2. Mỗi bên chịu một nửa.\n> **Bước 5, tiền thuế thu được:** $4 \\times 56 = 224$ nghìn đồng.\n> **Bước 6, tổn thất vô ích:** $\\frac{1}{2} \\times 4 \\times (60 - 56) = 8$ nghìn đồng.\n\nGánh nặng thuế **không phụ thuộc** vào việc luật ghi người mua hay người bán nộp thuế. Nó phụ thuộc vào độ co giãn: **bên nào co giãn ít hơn thì chịu nhiều hơn**. Bên co giãn ít là bên khó bỏ đi. Tỷ lệ người mua chịu bằng:\n\n$$\\frac{E_S}{E_S + |E_D|}$$\n\n**Tổn thất vô ích** (*deadweight loss*) là lợi ích mất hẳn, không ai nhận được, do những giao dịch có lợi không còn diễn ra. Cầu và cung càng co giãn, thuế càng làm giảm giao dịch, tổn thất càng lớn.\n\n> [!TIP] Góc nhìn Việt Nam: thuế tiêu thụ đặc biệt với nước giải khát có đường\n> Luật Thuế tiêu thụ đặc biệt số 66/2025/QH15 áp thuế 8% từ ngày 01/01/2027 và 10% từ ngày 01/01/2028 với nước giải khát có hàm lượng đường trên 5 gram/100 ml.\n> Hãy tự dự đoán: nước ngọt có nhiều hàng thay thế như nước suối, trà không đường, nên cầu có thể khá co giãn. Khi đó nhà sản xuất khó chuyển hết thuế vào giá, và có động lực giảm đường xuống dưới ngưỡng.\n> Nguồn: [LuatVietnam, Điểm mới của Luật Thuế tiêu thụ đặc biệt 2025](https://luatvietnam.vn/thue-phi-le-phi/diem-moi-cua-luat-thue-tieu-thu-dac-biet-565-98391-article.html).\n\n## 2. Giá trần\n\n**Giá trần** là mức giá cao nhất được phép. Giá trần chỉ có tác dụng khi đặt **thấp hơn** giá cân bằng.\n\n> [!EXAMPLE] Ví dụ 2: Giá trần cho phòng trọ\n> Thị trường phòng trọ có $Q_d = 100 - 10P$ và $Q_s = 20 + 10P$, giá tính bằng triệu đồng mỗi tháng, số phòng tính bằng nghìn.\n> **Cân bằng:** $100 - 10P = 20 + 10P$, suy ra $P = 4$ và $Q = 60$ nghìn phòng.\n> **Áp giá trần 3 triệu:** lượng cầu là 70, lượng cung là 50, thiếu 20 nghìn phòng.\n> **Ai được lợi:** 50 nghìn người thuê được phòng rẻ hơn 1 triệu đồng.\n> **Ai bị thiệt:** 10 nghìn người trước đây thuê được, nay không còn phòng. Chủ trọ cũng thiệt, và ít có động lực sửa chữa.\n> **Hệ quả ngầm:** đặt cọc cao, thu thêm phí lạ, xếp hàng, nhờ quen biết.\n\n## 3. Giá sàn\n\n**Giá sàn** là mức giá thấp nhất được phép, chỉ có tác dụng khi đặt **cao hơn** giá cân bằng. Hệ quả là dư thừa.\n\nVí dụ hay gặp là lương tối thiểu. Từ ngày 01/01/2026, lương tối thiểu vùng I là 5.310.000 đồng mỗi tháng theo Nghị định 293/2025/NĐ-CP. Mô hình cung cầu đơn giản dự đoán: nếu mức này cao hơn lương cân bằng của một nhóm lao động, sẽ có người muốn làm mà không có việc. Nếu lương thị trường vốn đã cao hơn mức tối thiểu, quy định không tạo ra dư thừa. Vì vậy, đừng kết luận \"lương tối thiểu luôn gây thất nghiệp\" khi chưa so sánh với lương thực tế.\n\n## 4. Đánh giá một chính sách cho khách quan\n\nHãy tách hai câu hỏi. **Thực chứng:** chính sách làm giá, lượng, lợi ích từng nhóm thay đổi ra sao? **Chuẩn tắc:** sự thay đổi đó có đáng không? Một chính sách có tổn thất vô ích vẫn có thể được chọn vì mục tiêu công bằng hoặc sức khỏe. Người phân tích có trách nhiệm nêu cả hai mặt.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Đặt giá trần cao hơn giá cân bằng rồi kết luận thiếu hụt.** Khi đó giá trần không có tác dụng.\n> **Kết luận người bán chịu hết thuế vì họ là người nộp.** Phải xem độ co giãn.\n> **Quên đổi hàm cung sau thuế.** Thay $P$ bằng $P - t$, không phải cộng $t$ vào lượng.\n\n## Tự kiểm tra cuối chương\n\nThuốc lá có cầu rất ít co giãn. Khi tăng thuế, ai chịu phần lớn? Vì sao thuế vẫn giúp giảm hút thuốc?\n\n*Đáp án: người mua chịu phần lớn. Lượng tiêu thụ giảm ít trong ngắn hạn, nhưng giá cao làm giảm số người bắt đầu hút, nhất là người trẻ, và cầu co giãn hơn trong dài hạn.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e), chương 5 về độ co giãn và mục 3.4 về giá trần, giá sàn.",
      "config": {},
      "estimatedMinutes": 30,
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
                "id": "c",
                "text": "1,0 (co giãn đơn vị)"
              },
              {
                "id": "b",
                "text": "2,0 (co giãn nhiều)"
              },
              {
                "id": "d",
                "text": "10,0"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$|E_D| = |-20\\% / 10\\%| = 2{,}0 > 1$ (cầu co giãn nhiều).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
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
                "id": "c",
                "text": "Không đổi"
              },
              {
                "id": "d",
                "text": "Giảm về 0"
              },
              {
                "id": "b",
                "text": "Giảm xuống"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi cầu ít co giãn ($|E_D| < 1$), giá tăng làm lượng mua giảm rất ít nên tổng doanh thu $TR$ tăng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mi3_q3",
            "type": "SINGLE_CHOICE",
            "content": "Khi Chính phủ đánh thuế tiêu thụ đặc biệt lên thuốc lá (mặt hàng có cầu rất ít co giãn so với cung), ai sẽ gánh phần lớn tiền thuế?",
            "options": [
              {
                "id": "d",
                "text": "Hai bên luôn chia 50/50"
              },
              {
                "id": "a",
                "text": "Người tiêu dùng (người mua)"
              },
              {
                "id": "c",
                "text": "Chính phủ tự gánh"
              },
              {
                "id": "b",
                "text": "Nhà sản xuất (người bán)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cầu ít co giãn hơn cung nên người mua gánh phần lớn thuế thông qua giá bán tăng gần bằng mức thuế.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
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
            "explanation": "Hàng xa xỉ có tốc độ tăng cầu nhanh hơn tốc độ tăng thu nhập nên $E_I > 1$.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mi3_q5",
            "type": "SINGLE_CHOICE",
            "content": "Nếu giá cân bằng thị trường thuê phòng trọ là 4 triệu/tháng và Chính phủ áp giá trần 3 triệu/tháng, thị trường sẽ xuất hiện:",
            "options": [
              {
                "id": "c",
                "text": "Không ảnh hưởng gì vì giá trần thấp hơn giá cân bằng"
              },
              {
                "id": "a",
                "text": "Dư thừa phòng trọ cho thuê"
              },
              {
                "id": "d",
                "text": "Cung phòng trọ tăng vọt"
              },
              {
                "id": "b",
                "text": "Thiếu hụt phòng trọ cho thuê"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Giá trần $P_c < P^*$ làm lượng cầu lớn hơn lượng cung → thiếu hụt.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mi3_q6",
            "type": "SINGLE_CHOICE",
            "content": "Độ co giãn chéo giữa ứng dụng gọi xe A và ứng dụng gọi xe B là $E_{AB} = +1{,}4$. Điều này cho thấy A và B là:",
            "options": [
              {
                "id": "c",
                "text": "Hai dịch vụ độc lập"
              },
              {
                "id": "a",
                "text": "Hai dịch vụ thay thế nhau"
              },
              {
                "id": "b",
                "text": "Hai dịch vụ bổ sung nhau"
              },
              {
                "id": "d",
                "text": "Hàng hóa thứ cấp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$E_{AB} > 0$ khẳng định A và B là hàng hóa/dịch vụ thay thế.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          }
        ],
        "shuffleQuestions": true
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
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i03_assign",
      "moduleId": "mic_m03",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 1 (20% — Tuần 1–9): Phân tích Cung–Cầu, Co giãn & Can thiệp Chính phủ",
      "summary": "Nộp link Google Docs / Canva phân tích 1 thị trường thực tế tại Việt Nam theo Rubric RUB002.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung và lập luận phải do bạn viết. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\nĐề bài (Đóng góp CLO1, CLO3, CLO4, CLO5):\n1. Chọn 1 thị trường thực tế tại Việt Nam (VD: xăng dầu, vé máy bay nội địa, thuê nhà sinh viên hoặc dịch vụ giao đồ ăn).\n2. Phân tích 3 yếu tố làm dịch chuyển đường Cầu và 2 yếu tố làm dịch chuyển đường Cung gần đây.\n3. Đánh giá độ co giãn cầu theo giá ($|E_D| > 1$ hay $< 1$) và tư vấn chiến lược điều chỉnh giá để tăng doanh thu $TR$.\n4. Nếu Chính phủ áp giá trần hoặc tăng thuế gián thu trên thị trường này, vẽ sơ đồ minh họa phần thiếu hụt / phân chia gánh nặng thuế.\n\n---\n📋 RUBRIC CHẤM ĐIỂM BÀI TẬP (RUB002 — 6 tiêu chí theo Đề cương 000840):\n• Format và trình bày (10%): Bố cục logic, font chữ nhất quán, không lỗi chính tả.\n• Hiểu và đáp ứng yêu cầu câu hỏi (15%): Trả lời toàn diện, đúng trọng tâm.\n• Áp dụng kiến thức đã học (20%): Vận dụng chính xác mô hình & công thức kinh tế vi mô.\n• Phân tích, lập luận và tư duy (20%): Lập luận chặt chẽ, có nhận định cá nhân.\n• Minh chứng và ví dụ (15%): Số liệu/ví dụ thực tế doanh nghiệp Việt Nam thuyết phục.\n• Tính sáng tạo, trung thực (20%): Không sao chép 100% từ AI hoặc nguồn khác.",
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
      "sortOrder": 4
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
      "title": "Bài 4.1: Hữu dụng và cách tiêu tiền khôn ngoan",
      "summary": "Hiểu hữu dụng biên giảm dần và quy tắc cân bằng hữu dụng biên trên mỗi đồng chi tiêu.",
      "contentText": "> Câu hỏi của bài: **có 120 nghìn đồng để mua cà phê và bánh, nên mua mỗi thứ bao nhiêu để thấy thỏa mãn nhất?**\n\nHọc xong bài này, bạn tính được hữu dụng biên và tìm được giỏ hàng tối ưu bằng phương pháp đại số *(CLO1, CLO4)*.\n\n## 1. Tổng hữu dụng và hữu dụng biên\n\n**Hữu dụng** là mức thỏa mãn khi tiêu dùng. **Tổng hữu dụng** $TU$ là thỏa mãn từ toàn bộ lượng tiêu dùng, **hữu dụng biên** $MU$ là phần tăng thêm từ đơn vị cuối cùng:\n\n$$MU = \\frac{\\Delta TU}{\\Delta Q}$$\n\n| Số ly trà sữa | $TU$ | $MU$ |\n| :---: | :---: | :---: |\n| 1 | 10 | 10 |\n| 2 | 17 | 7 |\n| 3 | 21 | 4 |\n| 4 | 22 | 1 |\n| 5 | 20 | −2 |\n\n**Quy luật hữu dụng biên giảm dần:** càng dùng thêm một món trong cùng khoảng thời gian, phần thỏa mãn tăng thêm càng nhỏ. Ở bảng trên, $TU$ vẫn tăng đến ly thứ 4 nhưng tăng chậm dần, và giảm từ ly thứ 5 khi $MU$ âm.\n\nĐừng nhầm \"$MU$ giảm\" với \"$TU$ giảm\". $TU$ chỉ giảm khi $MU$ nhỏ hơn 0.\n\n## 2. Quy tắc chọn giỏ hàng tối ưu\n\nGọi $I$ là số tiền có, giá hai món là $P_X$ và $P_Y$. Giỏ hàng tối ưu thỏa hai điều kiện:\n\n$$\\frac{MU_X}{P_X} = \\frac{MU_Y}{P_Y}$$\n\n$$P_X X + P_Y Y = I$$\n\nĐiều kiện thứ nhất nói rằng **đồng tiền cuối cùng** chi cho mỗi món phải đem lại thỏa mãn như nhau. Nếu chưa bằng nhau, bạn có thể chuyển tiền từ món kém sang món tốt hơn để tăng thỏa mãn mà không tốn thêm đồng nào.\n\n> [!EXAMPLE] Ví dụ 1: Chuyển tiền từ món này sang món kia\n> Ở giỏ hàng hiện tại, $MU_X = 30$, $P_X = 10$ và $MU_Y = 20$, $P_Y = 10$ (nghìn đồng).\n> **Thỏa mãn trên mỗi nghìn đồng:** món X là $30/10 = 3$, món Y là $20/10 = 2$.\n> **Điều chỉnh:** bớt một món Y, mất 20 đơn vị hữu dụng, được 10 nghìn đồng. Mua thêm một món X, được gần 30 đơn vị. Tổng hữu dụng tăng khoảng 10.\n> **Khi nào dừng:** mua thêm X làm $MU_X$ giảm, bớt Y làm $MU_Y$ tăng. Hai tỷ số tiến lại gần nhau và ta dừng khi chúng bằng nhau.\n\n> [!EXAMPLE] Ví dụ 2: Giải bằng đại số\n> Cho $I = 120$ nghìn đồng, $P_X = 10$, $P_Y = 20$, hàm hữu dụng $TU = X \\times Y$.\n> **Bước 1, hữu dụng biên:** lấy đạo hàm, $MU_X = Y$ và $MU_Y = X$.\n> **Bước 2, điều kiện tối ưu:** $\\frac{Y}{10} = \\frac{X}{20}$, suy ra $X = 2Y$.\n> **Bước 3, thay vào ngân sách:** $10 \\times 2Y + 20Y = 120$, suy ra $Y = 3$ và $X = 6$.\n> **Bước 4, kiểm tra:** chi tiêu $10 \\times 6 + 20 \\times 3 = 120$, đúng ngân sách. $TU = 6 \\times 3 = 18$.\n> **So với giỏ khác cùng số tiền:** $X = 4$, $Y = 4$ tốn $40 + 80 = 120$ nhưng $TU$ chỉ là 16.\n\n## 3. Hữu dụng có đo được không?\n\nKhông ai có máy đo thỏa mãn. Con số hữu dụng chỉ dùng để **so sánh thứ tự**: giỏ nào được thích hơn. Vì vậy, đừng nói \"tôi thỏa mãn gấp đôi bạn\". Bài sau trình bày cách tiếp cận bằng hình học, chỉ cần biết người tiêu dùng thích giỏ nào hơn.\n\nTrong kinh doanh, quy luật hữu dụng biên giảm dần giải thích vì sao \"mua 2 tặng 1\" hoặc \"ly thứ hai giảm 50%\" có hiệu quả: ly thứ hai đem lại ít thỏa mãn hơn, nên khách chỉ mua khi giá của nó thấp hơn.\n\n## Tự kiểm tra trước khi sang bài sau\n\nCho $I = 100$, $P_X = 5$, $P_Y = 10$ và $TU = X \\times Y$. Tìm giỏ hàng tối ưu.\n\n*Đáp án: Y/5 = X/10 nên X = 2Y. Thay vào ngân sách: 10Y + 10Y = 100, được Y = 5, X = 10.*",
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
      "id": "mic_i04_art2",
      "moduleId": "mic_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Đường bàng quan, đường ngân sách và nguồn gốc của đường cầu",
      "summary": "Tìm giỏ hàng tối ưu bằng hình học, suy ra đường cầu cá nhân và đường cầu thị trường.",
      "contentText": "> Câu hỏi của bài: **đường cầu dốc xuống ở Chương 2 thật ra đến từ đâu?**\n\nHọc xong bài này, bạn giải thích được lựa chọn tối ưu bằng đồ thị, cộng được đường cầu thị trường và tách được tác động thay thế, tác động thu nhập *(CLO1, CLO3)*.\n\n## 1. Đường ngân sách\n\n**Đường ngân sách** gồm các giỏ hàng tiêu hết đúng số tiền $I$. Độ dốc của nó là $-P_X/P_Y$.\n\n- Thu nhập tăng: đường ngân sách dịch **song song** ra ngoài.\n- Giá X giảm: đường ngân sách **xoay** ra ngoài trên trục X, điểm trên trục Y giữ nguyên.\n\n## 2. Đường bàng quan\n\n**Đường bàng quan** nối các giỏ hàng đem lại mức thỏa mãn như nhau. Bốn tính chất:\n\n1. Dốc xuống: bớt món này thì phải thêm món kia mới thỏa mãn như cũ.\n2. Càng xa gốc tọa độ càng thỏa mãn.\n3. Không cắt nhau.\n4. Thường lồi về phía gốc tọa độ: càng có ít Y, bạn càng tiếc phải bỏ thêm Y.\n\nĐộ dốc của đường bàng quan, lấy trị tuyệt đối, là **tỷ lệ thay thế biên**:\n\n$$MRS_{XY} = \\frac{MU_X}{MU_Y}$$\n\nCon số này cho biết bạn sẵn sàng bỏ bao nhiêu Y để có thêm một X.\n\n## 3. Điểm tối ưu\n\nGiỏ tối ưu là điểm mà đường ngân sách **tiếp xúc** với đường bàng quan cao nhất. Tại đó hai độ dốc bằng nhau:\n\n$$\\frac{MU_X}{MU_Y} = \\frac{P_X}{P_Y}$$\n\nVế trái là tỷ lệ bạn **muốn** đổi, vế phải là tỷ lệ thị trường **cho phép** đổi. Chỉ cần chuyển vế, bạn được đúng điều kiện ở Bài 4.1. Hai phương pháp cho cùng một đáp án.\n\n## 4. Từ lựa chọn cá nhân đến đường cầu\n\n> [!EXAMPLE] Ví dụ 1: Suy ra đường cầu cá nhân\n> Tiếp tục Ví dụ 2 của Bài 4.1: $I = 120$, $P_Y = 20$, $TU = X \\times Y$. Cho giá X thay đổi.\n> **Điều kiện tối ưu tổng quát:** $P_X X = P_Y Y$, tức là chi cho mỗi món một nửa ngân sách.\n> **Lượng cầu X:** $X = 60/P_X$.\n> **Khi giá X là 10:** mua 6. **Khi giá là 6:** mua 10. **Khi giá là 5:** mua 12.\n> **Kết luận:** giá giảm, lượng mua tăng. Nối các điểm này lại ta được đường cầu cá nhân dốc xuống, đúng với quy luật cầu.\n\n**Đường cầu thị trường** là tổng theo **chiều ngang**: ở mỗi mức giá, cộng lượng cầu của mọi người.\n\n> [!EXAMPLE] Ví dụ 2: Cộng đường cầu của hai khách\n> Khách 1 có $q_1 = 20 - P$, khách 2 có $q_2 = 30 - 2P$.\n> **Khi giá không quá 15:** cả hai cùng mua, $Q = (20 - P) + (30 - 2P) = 50 - 3P$.\n> **Khi giá từ trên 15 đến 20:** khách 2 không mua nữa, $Q = 20 - P$.\n> **Kiểm tra tại giá 10:** $q_1 = 10$, $q_2 = 10$, tổng là 20. Công thức cho $50 - 30 = 20$, khớp.\n> **Cảnh báo:** dùng $50 - 3P$ cho giá 18 sẽ ra số âm, trong khi thực tế khách 1 vẫn mua 2 đơn vị.\n\n## 5. Tác động thay thế và tác động thu nhập\n\nKhi giá X giảm, có hai việc xảy ra cùng lúc:\n\n- **Tác động thay thế:** X rẻ hơn tương đối so với Y, nên mua X nhiều hơn. Tác động này luôn làm tăng lượng X khi giá X giảm.\n- **Tác động thu nhập:** sức mua tăng như thể bạn giàu lên một chút. Với hàng thông thường, bạn mua thêm X. Với hàng thứ cấp, bạn mua bớt X.\n\n| Loại hàng, khi giá giảm | Thay thế | Thu nhập | Tổng cộng |\n| :--- | :---: | :---: | :---: |\n| Thông thường | Tăng | Tăng | Tăng |\n| Thứ cấp | Tăng | Giảm | Thường vẫn tăng |\n| Giffen (rất hiếm) | Tăng | Giảm rất mạnh | Giảm |\n\n> [!TIP] Góc nhìn Việt Nam: khách mua online tập trung ở mức giá nào\n> Theo Metric, năm 2025 nhóm sản phẩm giá 100.000 đến 200.000 đồng chiếm 25,3% doanh số trên bốn sàn Shopee, TikTok Shop, Lazada và Tiki; nhóm dưới 100.000 đồng chiếm 22,6%.\n> Như vậy gần một nửa doanh số đến từ sản phẩm dưới 200.000 đồng, phù hợp với hình ảnh người mua có ngân sách giới hạn. Người bán hàng giá cao hơn cần đem lại hữu dụng tăng thêm đủ lớn để xứng với phần tiền tăng thêm.\n> Nguồn: [Metric trên Brands Vietnam, 01/2026](https://www.brandsvietnam.com/congdong/topic/thi-truong-tmdt-viet-nam-nam-2025-nhung-chuyen-dich-dang-chu).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Dùng điều kiện** $MU_X = MU_Y$. Phải chia cho giá, vì hai món có giá khác nhau.\n> **Cộng đường cầu theo chiều dọc.** Đường cầu thị trường cộng **lượng**, không cộng giá.\n> **Vẽ đường ngân sách dịch song song khi chỉ một giá thay đổi.** Khi đó đường ngân sách xoay.\n\n## Tự kiểm tra cuối chương\n\nThu nhập và cả hai giá cùng tăng gấp đôi. Giỏ hàng tối ưu thay đổi thế nào?\n\n*Đáp án: không đổi. Đường ngân sách 2I = 2PxX + 2PyY chính là đường cũ. Người tiêu dùng chỉ quan tâm giá tương đối và sức mua thực.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e), chương 6 về lựa chọn của người tiêu dùng.",
      "config": {},
      "estimatedMinutes": 25,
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
                "id": "c",
                "text": "Tổng hữu dụng đạt cực đại"
              },
              {
                "id": "b",
                "text": "Tổng hữu dụng $TU$ đang tăng chậm lại"
              },
              {
                "id": "d",
                "text": "Hữu dụng biên đang tăng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi $MU < 0$, mỗi đơn vị tiêu dùng thêm làm tổng hữu dụng $TU$ sụt giảm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mi4_q2",
            "type": "SINGLE_CHOICE",
            "content": "Cho $I = 100$, $P_X = 5$, $P_Y = 10$ và $TU = X \\cdot Y$. Giỏ hàng tối ưu $(X^*, Y^*)$ là:",
            "options": [
              {
                "id": "b",
                "text": "$X^* = 5, Y^* = 10$"
              },
              {
                "id": "c",
                "text": "$X^* = 8, Y^* = 6$"
              },
              {
                "id": "a",
                "text": "$X^* = 10, Y^* = 5$"
              },
              {
                "id": "d",
                "text": "$X^* = 12, Y^* = 4$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$\\frac{Y}{5} = \\frac{X}{10} \\Rightarrow X = 2Y$; thay vào $5(2Y) + 10Y = 100 \\Rightarrow Y^* = 5, X^* = 10$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mi4_q3",
            "type": "SINGLE_CHOICE",
            "content": "Nếu thu nhập $I$ tăng gấp đôi trong khi giá $P_X, P_Y$ giữ nguyên, đường ngân sách sẽ:",
            "options": [
              {
                "id": "c",
                "text": "Dốc hơn trước"
              },
              {
                "id": "d",
                "text": "Không thay đổi vị trí"
              },
              {
                "id": "b",
                "text": "Xoay vào trong quanh trục tung"
              },
              {
                "id": "a",
                "text": "Dịch chuyển song song ra phía ngoài"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tỷ giá $-P_X/P_Y$ không đổi nên độ dốc giữ nguyên, đường ngân sách dịch song song ra ngoài.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mi4_q4",
            "type": "SINGLE_CHOICE",
            "content": "Tại giỏ hàng hiện tại, $MU_X = 30, P_X = 10$ và $MU_Y = 20, P_Y = 10$. Để tăng tổng hữu dụng với cùng ngân sách, người tiêu dùng nên:",
            "options": [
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
              },
              {
                "id": "a",
                "text": "Mua thêm $X$ và bớt $Y$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$MU_X/P_X = 3 > MU_Y/P_Y = 2$ → chuyển chi tiêu từ $Y$ sang $X$ để tăng tổng hữu dụng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mi4_q5",
            "type": "SINGLE_CHOICE",
            "content": "Hai đường bàng quan của cùng một người tiêu dùng lý trí có tính chất nào sau đây?",
            "options": [
              {
                "id": "b",
                "text": "Cắt nhau tại điểm tối ưu"
              },
              {
                "id": "c",
                "text": "Luôn dốc lên từ trái sang phải"
              },
              {
                "id": "a",
                "text": "Không bao giờ cắt nhau và đường càng xa gốc biểu thị hữu dụng càng cao"
              },
              {
                "id": "d",
                "text": "Đường càng gần gốc biểu thị hữu dụng càng cao"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đường bàng quan dốc xuống, lồi về gốc tọa độ, không cắt nhau và càng xa gốc thì mức thỏa mãn càng lớn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mi4_q6",
            "type": "SINGLE_CHOICE",
            "content": "Thị trường gồm 2 người tiêu dùng có hàm cầu $q_1 = 20 - P$ và $q_2 = 30 - 2P$. Hàm cầu thị trường là:",
            "options": [
              {
                "id": "b",
                "text": "$Q = 25 - 1{,}5P$"
              },
              {
                "id": "a",
                "text": "$Q = 50 - 3P$"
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
            "explanation": "Cộng theo chiều ngang: $Q = q_1 + q_2 = (20 - P) + (30 - 2P) = 50 - 3P$ (với $P \\le 15$).",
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
      "title": "Bài 5.1: Thêm một nhân viên thì làm ra thêm bao nhiêu?",
      "summary": "Tính năng suất trung bình, năng suất cận biên và hiểu quy luật năng suất cận biên giảm dần.",
      "contentText": "> Câu hỏi của bài: **quán đông khách nên thuê thêm người. Vì sao người thứ hai giúp rất nhiều, còn người thứ bảy lại chỉ làm vướng chân?**\n\nHọc xong bài này, bạn tính được năng suất của lao động và giải thích được quy luật năng suất cận biên giảm dần *(CLO1, CLO4)*.\n\n## 1. Hàm sản xuất\n\n**Hàm sản xuất** cho biết sản lượng tối đa từ một lượng đầu vào:\n\n$$Q = f(K, L)$$\n\nTrong đó $K$ là vốn (máy móc, mặt bằng), $L$ là lao động. Kinh tế học phân biệt hai khoảng thời gian:\n\n- **Ngắn hạn:** có ít nhất một yếu tố cố định. Bạn thuê thêm người được ngay, nhưng chưa thể mở rộng mặt bằng.\n- **Dài hạn:** mọi yếu tố đều thay đổi được.\n\nNgắn hạn không có nghĩa là \"dưới một năm\". Với xe bánh mì, dài hạn có thể là một tuần. Với nhà máy điện, dài hạn là nhiều năm.\n\n## 2. Năng suất trung bình và năng suất cận biên\n\n$$AP_L = \\frac{Q}{L} \\qquad MP_L = \\frac{\\Delta Q}{\\Delta L}$$\n\n**Năng suất trung bình** $AP_L$ là sản lượng tính trên mỗi lao động. **Năng suất cận biên** $MP_L$ là sản lượng tăng thêm khi thuê thêm một lao động.\n\n> [!EXAMPLE] Ví dụ 1: Quán cà phê có hai máy pha\n> Số ly mỗi giờ theo số nhân viên: 1 người được 10 ly, 2 người 24 ly, 3 người 39 ly, 4 người 52 ly, 5 người 60 ly, 6 người 63 ly, 7 người 61 ly.\n> **Năng suất cận biên:** lần lượt là 10, 14, 15, 13, 8, 3 và −2 ly.\n> **Năng suất trung bình:** 10; 12; 13; 13; 12; 10,5 và khoảng 8,7 ly.\n> **Từ 1 đến 3 người:** mỗi người thêm vào làm được nhiều hơn người trước, nhờ chia việc: người nhận đơn, người pha, người phục vụ.\n> **Từ người thứ 4:** phần tăng thêm giảm dần, vì chỉ có hai máy pha.\n> **Người thứ 7:** sản lượng giảm vì quá chật. Không bao giờ nên thuê đến mức này.\n\n## 3. Quy luật năng suất cận biên giảm dần\n\nKhi tăng dần một yếu tố biến đổi trong khi các yếu tố khác **cố định**, năng suất cận biên của yếu tố đó đến một lúc sẽ giảm dần.\n\nBa điểm cần nhớ:\n\n- Đây là quy luật của **ngắn hạn**, vì cần có yếu tố cố định.\n- Nguyên nhân không phải do người đến sau kém hơn. Người thứ bảy có thể giỏi nhất quán, nhưng không còn máy để dùng.\n- Muốn thoát ra, phải tăng yếu tố đang bị nghẽn, ví dụ mua thêm máy pha, hoặc cải tiến quy trình.\n\n### Quan hệ giữa hai đường năng suất\n\nĐiểm trung bình học tập giúp bạn nhớ quan hệ này. Nếu môn mới cao hơn điểm trung bình hiện tại, điểm trung bình tăng. Nếu môn mới thấp hơn, điểm trung bình giảm.\n\n- $MP_L > AP_L$: $AP_L$ đang tăng.\n- $MP_L < AP_L$: $AP_L$ đang giảm.\n- $MP_L = AP_L$: $AP_L$ đạt cao nhất.\n\nTrong ví dụ trên, ở người thứ 4 cả hai đều bằng 13 ly, và 13 cũng là mức năng suất trung bình cao nhất.\n\n## 4. Nên thuê bao nhiêu người?\n\nKhông phải thuê đến khi sản lượng cao nhất. Doanh nghiệp so sánh **giá trị** người đó làm ra với tiền lương. Nếu mỗi ly đem lại 10 nghìn đồng sau khi trừ nguyên liệu và lương là 40 nghìn đồng mỗi giờ, thì người thứ 5 làm ra $8 \\times 10 = 80$ nghìn đồng, nên thuê. Người thứ 6 chỉ làm ra $3 \\times 10 = 30$ nghìn đồng, nhỏ hơn lương, không nên thuê.\n\n> [!TIP] Góc nhìn Việt Nam: lương tối thiểu theo giờ và quyết định thuê người\n> Từ ngày 01/01/2026, lương tối thiểu giờ ở vùng I là 25.500 đồng (Nghị định 293/2025/NĐ-CP).\n> Với quán ở ví dụ trên, dù trả đúng mức tối thiểu vùng I, người thứ 6 làm ra 30 nghìn đồng một giờ chỉ vừa đủ bù lương, chưa tính bảo hiểm và ca nghỉ. Năng suất cận biên quyết định quy mô nhân sự nhiều hơn cảm giác \"quán đang đông\".\n> Nguồn: [LuatVietnam, lương tối thiểu vùng từ 01/01/2026](https://luatvietnam.vn/tin-van-ban-moi/chinh-thuc-tang-luong-toi-thieu-vung-cao-nhat-350000-dong-tu-01-01-2026-186-105235-article.html).\n\n## Tự kiểm tra trước khi sang bài sau\n\nBốn công nhân làm được 40 sản phẩm, năm công nhân làm được 48 sản phẩm. Tính $MP$ của người thứ 5 và cho biết $AP$ đang tăng hay giảm.\n\n*Đáp án: MP = 48 − 40 = 8. AP trước đó là 10, vì 8 nhỏ hơn 10 nên AP giảm, xuống còn 9,6.*",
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
      "id": "mic_i05_art2",
      "moduleId": "mic_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Phối hợp máy móc và lao động với chi phí thấp nhất",
      "summary": "Dùng đường đẳng lượng, đường đẳng phí để tìm phối hợp tối ưu và hiểu hiệu suất theo quy mô.",
      "contentText": "> Câu hỏi của bài: **lương tăng, có nên thay thu ngân bằng quầy tự thanh toán không?**\n\nHọc xong bài này, bạn tìm được phối hợp sản xuất tối ưu, hiểu đường mở rộng sản xuất và xác định được hiệu suất theo quy mô *(CLO1, CLO3)*.\n\n## 1. Đường đẳng lượng\n\n**Đường đẳng lượng** (*isoquant*) gồm các phối hợp vốn và lao động cùng tạo ra **một mức sản lượng**. Nó giống đường bàng quan ở Chương 4, chỉ khác là đo sản lượng thay vì thỏa mãn, nên con số có ý nghĩa thật.\n\nĐộ dốc, lấy trị tuyệt đối, là **tỷ lệ thay thế kỹ thuật biên**:\n\n$$MRTS_{LK} = \\frac{MP_L}{MP_K}$$\n\nCon số này cho biết khi thêm một lao động thì có thể bớt bao nhiêu máy mà sản lượng không đổi.\n\n## 2. Đường đẳng phí\n\n**Đường đẳng phí** (*isocost*) gồm các phối hợp có cùng tổng chi phí, với $w$ là tiền lương và $r$ là giá thuê vốn:\n\n$$TC = wL + rK$$\n\nĐộ dốc lấy trị tuyệt đối là $w/r$. Khi lương tăng, đường này dốc hơn.\n\n## 3. Phối hợp tối ưu\n\n$$\\frac{MP_L}{w} = \\frac{MP_K}{r}$$\n\nĐồng tiền cuối cùng chi cho lao động phải làm ra sản lượng bằng đồng tiền cuối cùng chi cho máy móc. Nếu vế trái lớn hơn, hãy tăng lao động và giảm vốn.\n\n> [!EXAMPLE] Ví dụ 1: Tìm phối hợp tối ưu với ngân sách cố định\n> Cho $Q = 2K^{0{,}5}L^{0{,}5}$, $w = 4$, $r = 16$, tổng chi phí $TC = 320$.\n> **Bước 1, tỷ số năng suất cận biên:** với hàm này, $MP_L/MP_K = K/L$.\n> **Bước 2, điều kiện tối ưu:** $K/L = w/r = 4/16$, suy ra $L = 4K$.\n> **Bước 3, thay vào chi phí:** $4 \\times 4K + 16K = 320$, suy ra $K = 10$ và $L = 40$.\n> **Bước 4, sản lượng:** $Q = 2\\sqrt{10 \\times 40} = 2 \\times 20 = 40$.\n> **So với phối hợp khác cùng chi phí:** $K = 15$, $L = 20$ cũng tốn 320 nhưng chỉ được $2\\sqrt{300} \\approx 34{,}6$.\n\n> [!EXAMPLE] Ví dụ 2: Lương tăng thì phối hợp đổi thế nào?\n> Vẫn doanh nghiệp trên, cần giữ sản lượng 40. Lương tăng từ 4 lên 16, giá vốn vẫn là 16.\n> **Điều kiện mới:** $K/L = 16/16 = 1$, suy ra $K = L$.\n> **Để được 40 sản phẩm:** $2\\sqrt{K \\times L} = 40$, suy ra $K = L = 20$.\n> **So sánh:** lao động giảm từ 40 xuống 20, vốn tăng từ 10 lên 20. Doanh nghiệp thay người bằng máy.\n> **Chi phí:** tăng từ 320 lên $16 \\times 20 + 16 \\times 20 = 640$. Nếu giữ nguyên phối hợp cũ, chi phí sẽ là $16 \\times 40 + 16 \\times 10 = 800$.\n> **Kết luận:** thay thế giúp tiết kiệm 160, nhưng không tránh được toàn bộ phần chi phí tăng.\n\nTrở lại câu hỏi đầu bài: quầy tự thanh toán đáng làm khi mỗi đồng chi cho máy giúp phục vụ nhiều khách hơn mỗi đồng chi cho người. Lương càng cao, máy càng rẻ và càng dễ dùng, câu trả lời càng nghiêng về máy.\n\n## 4. Đường mở rộng sản xuất\n\nKhi ngân sách tăng dần, mỗi mức chi phí có một điểm tối ưu. Nối các điểm đó lại ta được **đường mở rộng sản xuất**. Với ví dụ 1, đường này là $L = 4K$: dù quy mô nào, doanh nghiệp vẫn dùng 4 lao động cho mỗi đơn vị vốn, chừng nào giá đầu vào không đổi.\n\n## 5. Hiệu suất theo quy mô\n\nCâu hỏi trong dài hạn: tăng **mọi** đầu vào gấp đôi thì sản lượng tăng bao nhiêu? Với hàm Cobb–Douglas $Q = AK^{\\alpha}L^{\\beta}$:\n\n| Tổng $\\alpha + \\beta$ | Hiệu suất theo quy mô | Sản lượng khi gấp đôi đầu vào |\n| :---: | :--- | :--- |\n| Lớn hơn 1 | Tăng | Hơn gấp đôi |\n| Bằng 1 | Không đổi | Đúng gấp đôi |\n| Nhỏ hơn 1 | Giảm | Chưa đến gấp đôi |\n\nĐừng nhầm với năng suất cận biên giảm dần. Quy luật kia chỉ tăng **một** yếu tố, trong ngắn hạn. Ở đây ta tăng **mọi** yếu tố, trong dài hạn. Một doanh nghiệp có thể vừa có năng suất cận biên giảm dần, vừa có hiệu suất tăng theo quy mô.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Lấy ngược tỷ số giá.** Điều kiện là $MP_L/MP_K = w/r$: lao động ở trên thì tiền lương cũng ở trên.\n> **So sánh** $MP_L$ **với** $MP_K$ **mà quên chia cho giá.** Máy làm ra gấp đôi nhưng đắt gấp bốn thì vẫn kém hiệu quả hơn lao động.\n> **Kết luận hiệu suất giảm theo quy mô vì mỗi số mũ nhỏ hơn 1.** Phải xét **tổng** hai số mũ.\n\n## Tự kiểm tra cuối chương\n\nHiện tại $MP_L = 20$, $w = 5$, $MP_K = 40$, $r = 20$. Doanh nghiệp nên điều chỉnh thế nào?\n\n*Đáp án: mỗi đồng cho lao động làm ra 20/5 = 4, mỗi đồng cho vốn làm ra 40/20 = 2. Nên tăng lao động, giảm vốn.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e), chương 7 về sản xuất và chi phí.",
      "config": {},
      "estimatedMinutes": 30,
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
                "id": "d",
                "text": "Bằng 0"
              },
              {
                "id": "c",
                "text": "Đạt cực tiểu"
              },
              {
                "id": "b",
                "text": "Đang giảm xuống"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Năng suất của lao động tăng thêm cao hơn mức bình quân sẽ kéo năng suất trung bình $AP_L$ đi lên.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mi5_q2",
            "type": "SINGLE_CHOICE",
            "content": "Cho hàm sản xuất $Q = 5 K^{0{,}6} L^{0{,}7}$. Hàm sản xuất này có hiệu suất theo quy mô:",
            "options": [
              {
                "id": "d",
                "text": "Không xác định được"
              },
              {
                "id": "c",
                "text": "Giảm theo quy mô"
              },
              {
                "id": "a",
                "text": "Tăng theo quy mô"
              },
              {
                "id": "b",
                "text": "Không đổi theo quy mô"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$\\alpha + \\beta = 0{,}6 + 0{,}7 = 1{,}3 > 1$ → hiệu suất tăng theo quy mô.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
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
            "explanation": "Đường đẳng lượng tiếp xúc với đường đẳng phí thấp nhất khi $MP_L/w = MP_K/r$.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mi5_q4",
            "type": "SINGLE_CHOICE",
            "content": "Nếu thuê 4 công nhân tạo ra 40 sản phẩm và thuê 5 công nhân tạo ra 48 sản phẩm, năng suất cận biên của công nhân thứ 5 ($MP_5$) là:",
            "options": [
              {
                "id": "b",
                "text": "9,6 sản phẩm"
              },
              {
                "id": "a",
                "text": "8 sản phẩm"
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
            "explanation": "$MP_5 = Q_5 - Q_4 = 48 - 40 = 8$ sản phẩm.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mi5_q5",
            "type": "SINGLE_CHOICE",
            "content": "Tại phối hợp hiện tại, $MP_L = 20, w = 5$ và $MP_K = 40, r = 20$. Để sản xuất hiệu quả hơn, doanh nghiệp nên:",
            "options": [
              {
                "id": "d",
                "text": "Ngừng sản xuất"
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
                "id": "a",
                "text": "Tăng sử dụng lao động $L$ và giảm vốn $K$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$MP_L/w = 4 > MP_K/r = 2$ nên mỗi đồng chi cho $L$ sinh ra nhiều sản lượng hơn → tăng $L$, giảm $K$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mi5_q6",
            "type": "SINGLE_CHOICE",
            "content": "Trong ngắn hạn, tổng sản lượng $Q$ đạt cực đại khi năng suất cận biên $MP_L$:",
            "options": [
              {
                "id": "c",
                "text": "Bằng $AP_L$"
              },
              {
                "id": "d",
                "text": "Nhỏ hơn 0"
              },
              {
                "id": "b",
                "text": "Đạt cực đại"
              },
              {
                "id": "a",
                "text": "Bằng 0"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$Q$ đạt cực đại tại điểm $Q'(L) = MP_L = 0$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          }
        ],
        "shuffleQuestions": true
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
      "externalUrl": "https://www.youtube.com/watch?v=JdCgu1sOPDo",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i06_art",
      "moduleId": "mic_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Lãi trên sổ sách, lỗ trong thực tế",
      "summary": "Phân biệt chi phí kế toán, chi phí cơ hội, chi phí kinh tế và tính các chỉ tiêu chi phí ngắn hạn.",
      "contentText": "> Câu hỏi của bài: **quán cà phê lời 25 triệu mỗi tháng, vì sao chủ quán vẫn nên cân nhắc đóng cửa?**\n\nHọc xong bài này, bạn tính được lợi nhuận kinh tế và toàn bộ các chỉ tiêu chi phí ngắn hạn *(CLO1, CLO3)*.\n\n## 1. Ba khái niệm chi phí\n\n- **Chi phí kế toán** (chi phí hiện): các khoản thật sự trả bằng tiền, có chứng từ, như tiền thuê, lương, nguyên liệu.\n- **Chi phí ẩn:** chi phí cơ hội của nguồn lực tự có, như công sức của chủ quán, tiền vốn tự bỏ ra, mặt bằng của gia đình.\n- **Chi phí kinh tế** bằng chi phí kế toán cộng chi phí ẩn.\n\n$$\\text{Lợi nhuận kinh tế} = TR - \\text{Chi phí hiện} - \\text{Chi phí ẩn}$$\n\n> [!EXAMPLE] Ví dụ 1: Quán cà phê của Lan có thật sự lời?\n> Doanh thu mỗi tháng 80 triệu đồng. Chi phí hiện 55 triệu. Lan nghỉ công việc văn phòng lương 20 triệu để tự quản lý. Lan bỏ vốn 600 triệu, nếu gửi tiết kiệm 6% một năm thì được 3 triệu mỗi tháng.\n> **Lợi nhuận kế toán:** $80 - 55 = 25$ triệu đồng.\n> **Chi phí ẩn:** $20 + 3 = 23$ triệu đồng.\n> **Lợi nhuận kinh tế:** $25 - 23 = 2$ triệu đồng.\n> **Đọc kết quả:** quán chỉ tốt hơn phương án \"đi làm và gửi tiết kiệm\" 2 triệu mỗi tháng, trong khi rủi ro cao hơn nhiều.\n> **Nếu Lan được mời mức lương 25 triệu:** lợi nhuận kinh tế là âm 3 triệu. Sổ sách vẫn lời 25 triệu, nhưng xét về kinh tế thì nên cân nhắc lại.\n\n**Lợi nhuận kinh tế bằng 0 không phải là tệ.** Nó có nghĩa là bạn kiếm được đúng bằng phương án tốt nhất khác. Ý này rất quan trọng cho Chương 7.\n\n## 2. Chi phí cố định và chi phí biến đổi\n\n- **Chi phí cố định** $FC$: không đổi theo sản lượng, phải trả cả khi không bán gì. Ví dụ tiền thuê mặt bằng.\n- **Chi phí biến đổi** $VC$: tăng theo sản lượng. Ví dụ cà phê, sữa, ly giấy.\n\n$$TC = FC + VC$$\n\nChia cho sản lượng ta có chi phí **bình quân**:\n\n$$ATC = \\frac{TC}{Q} = AFC + AVC$$\n\nVà **chi phí biên**, chi phí của đơn vị tăng thêm:\n\n$$MC = \\frac{\\Delta TC}{\\Delta Q}$$\n\n| $Q$ | $FC$ | $VC$ | $TC$ | $AVC$ | $ATC$ | $MC$ |\n| :---: | :---: | :---: | :---: | :---: | :---: | :---: |\n| 0 | 60 | 0 | 60 | | | |\n| 1 | 60 | 30 | 90 | 30 | 90 | 30 |\n| 2 | 60 | 50 | 110 | 25 | 55 | 20 |\n| 3 | 60 | 66 | 126 | 22 | 42 | 16 |\n| 4 | 60 | 88 | 148 | 22 | 37 | 22 |\n| 5 | 60 | 120 | 180 | 24 | 36 | 32 |\n| 6 | 60 | 168 | 228 | 28 | 38 | 48 |\n\nHãy tự kiểm tra một dòng: ở $Q = 4$, $ATC = 148/4 = 37$ và $MC = 148 - 126 = 22$.\n\n## 3. Hình dạng của các đường chi phí\n\n- $AFC$ **luôn giảm** khi sản lượng tăng. Tiền thuê nhà chia cho càng nhiều ly thì càng nhẹ.\n- $MC$ thường giảm rồi tăng. Phần tăng là hệ quả của năng suất cận biên giảm dần ở Chương 5.\n- $MC$ cắt $AVC$ và $ATC$ tại **điểm thấp nhất** của chúng.\n\nLý do của điểm cuối giống như điểm trung bình học tập: chi phí của đơn vị mới thấp hơn trung bình thì kéo trung bình xuống, cao hơn thì đẩy trung bình lên. Trong bảng, $MC$ bằng 22 đúng bằng $AVC$ thấp nhất.\n\n> [!EXAMPLE] Ví dụ 2: Tìm mức sản lượng có chi phí bình quân thấp nhất\n> Cho $TC = 2Q^2 + 10Q + 50$.\n> **Bước 1, tách chi phí:** $FC = 50$, $VC = 2Q^2 + 10Q$.\n> **Bước 2, chi phí bình quân và chi phí biên:** $ATC = 2Q + 10 + \\frac{50}{Q}$ và $MC = 4Q + 10$.\n> **Bước 3, cho hai đại lượng bằng nhau:** $4Q + 10 = 2Q + 10 + \\frac{50}{Q}$, suy ra $2Q^2 = 50$, $Q = 5$.\n> **Bước 4, chi phí bình quân thấp nhất:** $ATC = 10 + 10 + 10 = 30$.\n> **Ý nghĩa:** giá bán phải từ 30 trở lên thì doanh nghiệp mới bù đủ mọi chi phí.\n\n## Tự kiểm tra trước khi sang bài sau\n\nCho $TC = Q^2 + 4Q + 100$. Tìm $FC$, $MC$ và $ATC$ tại $Q = 10$.\n\n*Đáp án: FC = 100; MC = 2Q + 4 = 24; TC = 100 + 40 + 100 = 240 nên ATC = 24. Hai số bằng nhau, vậy Q = 10 là mức có ATC thấp nhất.*",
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
      "id": "mic_i06_art2",
      "moduleId": "mic_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Chi phí dài hạn và lợi thế của quy mô",
      "summary": "Hiểu đường chi phí bình quân dài hạn, tính kinh tế theo quy mô và chi phí chìm.",
      "contentText": "> Câu hỏi của bài: **vì sao phần mềm phục vụ một triệu người dùng có thể rẻ hơn phục vụ một nghìn người, còn tiệm cắt tóc thì không?**\n\nHọc xong bài này, bạn đọc được đường chi phí dài hạn, nhận ra ngành nào có lợi thế quy mô và tránh được bẫy chi phí chìm *(CLO1, CLO3, CLO4)*.\n\n## 1. Trong dài hạn không có chi phí cố định\n\nDài hạn là khoảng thời gian đủ để thay đổi mọi thứ: đổi mặt bằng, mua thêm máy, xây nhà xưởng mới. Vì thế **mọi chi phí đều là chi phí biến đổi**.\n\nVới mỗi quy mô nhà xưởng, doanh nghiệp có một đường chi phí bình quân ngắn hạn. **Đường chi phí bình quân dài hạn** $LAC$ là đường bao phía dưới của tất cả các đường đó: ở mỗi mức sản lượng, nó cho biết chi phí thấp nhất nếu được tự do chọn quy mô.\n\n## 2. Ba đoạn của đường chi phí dài hạn\n\n| Đoạn | $LAC$ | Tên gọi | Nguyên nhân |\n| :--- | :--- | :--- | :--- |\n| Đầu | Giảm | Tính kinh tế theo quy mô | Chuyên môn hóa, mua sỉ, chia nhỏ chi phí ban đầu |\n| Giữa | Đi ngang | Không đổi theo quy mô | Các lợi thế đã dùng hết |\n| Cuối | Tăng | Tính phi kinh tế theo quy mô | Quản lý cồng kềnh, thông tin chậm |\n\nSản lượng nhỏ nhất đạt được chi phí bình quân thấp nhất gọi là **quy mô hiệu quả tối thiểu**. Nếu mức này rất lớn so với thị trường, ngành chỉ đủ chỗ cho vài doanh nghiệp. Nếu nhỏ, ngành có rất nhiều doanh nghiệp, như quán ăn hay tiệm cắt tóc.\n\n> [!EXAMPLE] Ví dụ 1: Chọn quy mô xưởng\n> Doanh nghiệp có hai phương án. Xưởng nhỏ: $TC = 100 + 10Q$. Xưởng lớn: $TC = 400 + 4Q$ (triệu đồng, $Q$ tính bằng tấn mỗi tháng).\n> **Tìm điểm hai phương án bằng nhau:** $100 + 10Q = 400 + 4Q$, suy ra $Q = 50$ tấn.\n> **Nếu bán 30 tấn:** xưởng nhỏ tốn 400, xưởng lớn tốn 520. Chọn xưởng nhỏ.\n> **Nếu bán 100 tấn:** xưởng nhỏ tốn 1.100, xưởng lớn tốn 800. Chọn xưởng lớn, chi phí mỗi tấn là 8 thay vì 11.\n> **Hàm ý:** câu hỏi quan trọng nhất không phải \"xưởng nào rẻ\" mà là \"ta bán được bao nhiêu\". Dự báo nhu cầu sai sẽ làm sai cả quyết định quy mô.\n\n## 3. Sản phẩm số và chi phí biên gần bằng 0\n\n> [!EXAMPLE] Ví dụ 2: Ứng dụng học trực tuyến và tiệm cắt tóc\n> Ứng dụng tốn 2 tỷ đồng để xây dựng, mỗi học viên thêm vào tốn 5 nghìn đồng chi phí máy chủ.\n> **Với 1.000 học viên:** chi phí bình quân là $2\\,000\\,000/1\\,000 + 5 = 2\\,005$ nghìn đồng mỗi người.\n> **Với 100.000 học viên:** $2\\,000\\,000/100\\,000 + 5 = 25$ nghìn đồng mỗi người.\n> **Tiệm cắt tóc:** muốn phục vụ gấp đôi khách thì phải gấp đôi thợ và ghế, chi phí mỗi lượt gần như không giảm.\n> **Kết luận:** sản phẩm số có chi phí ban đầu lớn và chi phí biên rất nhỏ. Vì vậy các nền tảng thường chấp nhận lỗ lúc đầu để đạt quy mô.\n\n> [!TIP] Góc nhìn Việt Nam: chi phí ban đầu của mạng 5G\n> Theo báo Tuổi Trẻ (12/2025), Viettel lắp mới 20.000 trạm 5G trong năm 2025, đưa tổng số dự kiến lên khoảng 30.000 trạm vào cuối năm và phủ sóng 90% diện tích ngoài trời.\n> Phần lớn chi phí phát sinh trước khi có thuê bao đầu tiên. Khi mạng đã xong, thêm một thuê bao tốn rất ít. Đây là lý do ngành viễn thông chỉ có vài nhà mạng lớn, sẽ gặp lại ở Chương 9.\n> Nguồn: [Tuổi Trẻ, 09/12/2025](https://tuoitre.vn/viettel-da-xay-them-20000-tram-5g-trong-nam-2025-20251209112430005.htm).\n\n## 4. Chi phí chìm trong quyết định kinh doanh\n\n**Chi phí chìm** là khoản đã chi và không thể thu hồi. Khi quyết định tiếp tục hay dừng, chỉ so sánh lợi ích và chi phí **từ nay về sau**.\n\nVí dụ: công ty đã chi 800 triệu đồng làm phần mềm. Cần thêm 300 triệu nữa để hoàn thành, dự kiến thu về 250 triệu. Nên dừng, vì 250 nhỏ hơn 300. Lập luận \"đã chi 800 triệu rồi, bỏ thì phí\" sẽ khiến công ty lỗ thêm 50 triệu. Nếu dự kiến thu về 400 triệu thì nên làm tiếp, dù tính cả dự án vẫn lỗ.\n\nChi phí cố định và chi phí chìm không giống nhau. Tiền thuê nhà tháng sau là chi phí cố định, nhưng chưa chìm nếu hợp đồng cho phép trả nhà trước hạn.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm \"năng suất cận biên giảm dần\" với \"phi kinh tế theo quy mô\".** Cái đầu là ngắn hạn, một yếu tố thay đổi. Cái sau là dài hạn, mọi yếu tố thay đổi.\n> **Cho rằng** $AFC$ **có lúc tăng.** $AFC = FC/Q$ luôn giảm khi $Q$ tăng.\n> **Quên chi phí ẩn** khi đề hỏi lợi nhuận **kinh tế**. Hãy tìm trong đề: vốn tự có, công sức chủ, mặt bằng nhà mình.\n\n## Tự kiểm tra cuối chương\n\nHai xưởng có $TC_1 = 60 + 8Q$ và $TC_2 = 200 + 3Q$. Với sản lượng dự kiến 20 đơn vị, nên chọn xưởng nào? Từ mức nào thì đổi lựa chọn?\n\n*Đáp án: xưởng 1 tốn 220, xưởng 2 tốn 260, chọn xưởng 1. Hai xưởng bằng nhau khi 60 + 8Q = 200 + 3Q, tức Q = 28. Trên 28 đơn vị thì chọn xưởng 2.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e), chương 7 về sản xuất, chi phí và cấu trúc ngành.",
      "config": {},
      "estimatedMinutes": 25,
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
                "id": "b",
                "text": "$Q = 6$"
              },
              {
                "id": "a",
                "text": "$Q = 4$"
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
            "explanation": "$MC = 2Q + 6$, $ATC = Q + 6 + 36/Q$. Đặt $MC = ATC \\Rightarrow Q = 36/Q \\Rightarrow Q = 6$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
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
                "id": "c",
                "text": "60 triệu đồng"
              },
              {
                "id": "b",
                "text": "5 triệu đồng"
              },
              {
                "id": "d",
                "text": "-15 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Lợi nhuận kinh tế = $80 - (55 + 20) = 5$ triệu đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mi6_q3",
            "type": "SINGLE_CHOICE",
            "content": "Khi đường chi phí biên $MC$ nằm DƯỚI đường chi phí bình quân $ATC$, thì $ATC$ đang:",
            "options": [
              {
                "id": "b",
                "text": "Tăng lên"
              },
              {
                "id": "a",
                "text": "Giảm xuống"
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
            "explanation": "Chi phí của đơn vị tăng thêm nhỏ hơn mức bình quân sẽ kéo $ATC$ giảm xuống.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mi6_q4",
            "type": "SINGLE_CHOICE",
            "content": "Khoản chi nào sau đây là Chi phí cố định ($FC$) trong ngắn hạn của một nhà hàng?",
            "options": [
              {
                "id": "c",
                "text": "Tiền bao bì hộp mang về"
              },
              {
                "id": "d",
                "text": "Tiền hoa hồng giao hàng tính theo từng đơn"
              },
              {
                "id": "b",
                "text": "Tiền mua thực phẩm tươi sống theo lượng khách"
              },
              {
                "id": "a",
                "text": "Tiền thuê mặt bằng ký hợp đồng cố định 1 năm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tiền thuê mặt bằng cố định không đổi theo lượng suất ăn bán ra trong ngắn hạn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mi6_q5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao các công ty phần mềm (SaaS) có chi phí trung bình giảm rất mạnh khi số lượng người dùng tăng lên hàng triệu?",
            "options": [
              {
                "id": "b",
                "text": "Do chi phí biến đổi tăng nhanh hơn sản lượng"
              },
              {
                "id": "c",
                "text": "Do năng suất cận biên giảm dần ngay từ người dùng thứ 2"
              },
              {
                "id": "a",
                "text": "Do chi phí cố định (R&D) lớn còn chi phí biên rất nhỏ, tạo tính kinh tế theo quy mô mạnh"
              },
              {
                "id": "d",
                "text": "Do không phải trả chi phí cơ hội"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sản phẩm số có chi phí cố định đầu tư ban đầu lớn nhưng chi phí nhân bản ($MC$) gần bằng 0 → tính kinh tế theo quy mô cực lớn.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          },
          {
            "id": "mi6_q6",
            "type": "SINGLE_CHOICE",
            "content": "Khoảng cách thẳng đứng giữa đường $ATC$ và đường $AVC$ tại mỗi mức sản lượng chính là:",
            "options": [
              {
                "id": "b",
                "text": "Chi phí biên ($MC$)"
              },
              {
                "id": "a",
                "text": "Chi phí cố định bình quân ($AFC$)"
              },
              {
                "id": "d",
                "text": "Lợi nhuận biên"
              },
              {
                "id": "c",
                "text": "Tổng chi phí cố định ($FC$)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vì $ATC = AVC + AFC \\Rightarrow ATC - AVC = AFC$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6"
          }
        ],
        "shuffleQuestions": true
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
      "externalUrl": "https://www.youtube.com/watch?v=Xx5-O8kDMvU",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i07_art",
      "moduleId": "mic_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Người chấp nhận giá và quyết định trong ngắn hạn",
      "summary": "Nhận diện thị trường cạnh tranh hoàn toàn, chọn sản lượng tối ưu, quyết định sản xuất hay đóng cửa.",
      "contentText": "> Câu hỏi của bài: **nông dân đang lỗ, vì sao vẫn tiếp tục thu hoạch thay vì bỏ ruộng?**\n\nHọc xong bài này, bạn tìm được sản lượng tối đa hóa lợi nhuận và quyết định được khi nào nên tạm ngừng sản xuất *(CLO1, CLO2, CLO3)*.\n\n## 1. Bốn đặc điểm của thị trường\n\n1. Rất nhiều người mua và người bán, ai cũng nhỏ so với thị trường.\n2. Sản phẩm giống hệt nhau.\n3. Thông tin đầy đủ về giá và chất lượng.\n4. Tự do gia nhập và rời khỏi ngành.\n\nÍt thị trường đáp ứng đủ cả bốn. Nông sản thô như lúa, cà phê nhân, rau củ ở chợ đầu mối là những ví dụ gần nhất. Mô hình vẫn hữu ích vì là **chuẩn so sánh** cho các thị trường khác.\n\n## 2. Doanh nghiệp là người chấp nhận giá\n\nBán cao hơn giá thị trường một chút thì mất hết khách, bán thấp hơn thì không cần thiết. Vì vậy đường cầu trước mắt **từng doanh nghiệp** là đường nằm ngang, và mỗi đơn vị bán thêm đem về đúng bằng giá:\n\n$$P = MR = AR$$\n\nLưu ý: đường cầu của **cả thị trường** vẫn dốc xuống.\n\n## 3. Chọn sản lượng\n\nQuy tắc chung cho mọi doanh nghiệp là sản xuất đến khi $MR = MC$. Trong cạnh tranh hoàn toàn, $MR = P$ nên:\n\n$$P = MC$$\n\nNếu $P > MC$, làm thêm một đơn vị còn có lời, hãy tăng sản lượng. Nếu $P < MC$, đơn vị cuối cùng gây lỗ, hãy giảm.\n\n> [!EXAMPLE] Ví dụ 1: Một trang trại rau\n> Cho $TC = Q^2 + 2Q + 64$ (triệu đồng, $Q$ tính bằng tấn), giá thị trường 22 triệu đồng một tấn.\n> **Bước 1, chi phí biên:** $MC = 2Q + 2$.\n> **Bước 2, sản lượng tối ưu:** $22 = 2Q + 2$, suy ra $Q = 10$ tấn.\n> **Bước 3, doanh thu và chi phí:** $TR = 22 \\times 10 = 220$; $TC = 100 + 20 + 64 = 184$.\n> **Bước 4, lợi nhuận:** $220 - 184 = 36$ triệu đồng.\n> **Kiểm tra bằng mức lân cận:** $Q = 9$ cho $198 - 163 = 35$; $Q = 11$ cho $242 - 207 = 35$. Đều thấp hơn 36.\n\n## 4. Lỗ thì có đóng cửa không?\n\nTrong ngắn hạn, đóng cửa vẫn phải trả chi phí cố định. Câu hỏi đúng là: **doanh thu có đủ bù chi phí biến đổi không?**\n\n| Giá thị trường | Quyết định ngắn hạn | Kết quả |\n| :--- | :--- | :--- |\n| Trên $ATC$ thấp nhất | Sản xuất | Có lợi nhuận kinh tế |\n| Bằng $ATC$ thấp nhất | Sản xuất | Hòa vốn |\n| Giữa $AVC$ và $ATC$ thấp nhất | Vẫn sản xuất | Lỗ ít hơn $FC$ |\n| Dưới $AVC$ thấp nhất | Tạm đóng cửa | Lỗ đúng bằng $FC$ |\n\n> [!EXAMPLE] Ví dụ 2: Giá rau giảm mạnh\n> Vẫn trang trại trên, $FC = 64$. Giá giảm còn 12 triệu đồng một tấn.\n> **Sản lượng nếu sản xuất:** $12 = 2Q + 2$, suy ra $Q = 5$ tấn.\n> **Lợi nhuận:** $12 \\times 5 - (25 + 10 + 64) = 60 - 99 = -39$ triệu đồng.\n> **Nếu đóng cửa:** lỗ 64 triệu đồng.\n> **Quyết định:** tiếp tục sản xuất, vì lỗ 39 ít hơn lỗ 64. Doanh thu 60 đã bù hết 35 triệu chi phí biến đổi và còn bù được 25 triệu chi phí cố định.\n> **Giá hòa vốn:** $ATC$ thấp nhất tại $Q = 8$, bằng $8 + 2 + 8 = 18$ triệu đồng.\n\nĐó là câu trả lời cho người nông dân ở đầu bài: khi lúa đã chín, tiền giống và phân bón đã chi. Chỉ cần giá bán bù được tiền gặt và vận chuyển, thu hoạch vẫn lỗ ít hơn bỏ ruộng.\n\n## 5. Đường cung của doanh nghiệp\n\nVới mỗi mức giá, doanh nghiệp chọn sản lượng trên đường $MC$, miễn là giá không thấp hơn $AVC$ nhỏ nhất. Vì vậy **đường cung ngắn hạn là phần đường** $MC$ **nằm từ điểm** $AVC$ **thấp nhất trở lên**. Đây là nguồn gốc của đường cung dốc lên ở Chương 2.\n\n## Tự kiểm tra trước khi sang bài sau\n\nGiá là 15, $ATC$ thấp nhất là 18, $AVC$ thấp nhất là 12. Doanh nghiệp nên làm gì trong ngắn hạn?\n\n*Đáp án: tiếp tục sản xuất dù lỗ. Giá cao hơn chi phí biến đổi bình quân nên doanh thu còn bù được một phần chi phí cố định.*",
      "config": {},
      "estimatedMinutes": 30,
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
      "id": "mic_i07_art2",
      "moduleId": "mic_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Vì sao trong dài hạn không ai lời mãi",
      "summary": "Phân tích gia nhập, rời ngành, cân bằng dài hạn và hiệu quả của cạnh tranh.",
      "contentText": "> Câu hỏi của bài: **mô hình kinh doanh nào vừa hot thì ai cũng nhảy vào. Chuyện gì xảy ra với lợi nhuận sau đó?**\n\nHọc xong bài này, bạn giải thích được cân bằng dài hạn và đánh giá được hiệu quả của thị trường cạnh tranh *(CLO2, CLO3, CLO4)*.\n\n## 1. Cơ chế gia nhập và rời ngành\n\n- Ngành có **lợi nhuận kinh tế dương**: người mới gia nhập, cung thị trường tăng, giá giảm.\n- Ngành có **lợi nhuận kinh tế âm**: một số doanh nghiệp rời đi, cung thị trường giảm, giá tăng.\n\nQuá trình chỉ dừng khi lợi nhuận kinh tế bằng 0:\n\n$$P = MC = LAC_{\\min}$$\n\nNhớ lại Bài 6.1: lợi nhuận kinh tế bằng 0 không có nghĩa là không có tiền. Chủ doanh nghiệp vẫn nhận được mức bằng phương án tốt nhất khác, nên không có lý do để vào thêm hay bỏ đi.\n\n> [!EXAMPLE] Ví dụ 1: Có bao nhiêu trang trại tồn tại trong dài hạn?\n> Mỗi trang trại có $TC = Q^2 + 2Q + 64$. Cầu thị trường là $Q_d = 1\\,160 - 20P$ (tấn). Giả sử mọi trang trại giống nhau.\n> **Bước 1, giá dài hạn:** bằng $ATC$ thấp nhất, tức 18 triệu đồng một tấn, đạt tại $Q = 8$ tấn mỗi trang trại.\n> **Bước 2, lượng cầu tại giá đó:** $1\\,160 - 20 \\times 18 = 800$ tấn.\n> **Bước 3, số trang trại:** $800/8 = 100$.\n> **Nếu cầu tăng thành** $1\\,320 - 20P$**:** lúc đầu giá tăng, 100 trang trại có lời. Người mới gia nhập cho đến khi giá quay về 18. Lượng cầu là 960 tấn, số trang trại là 120.\n> **Kết luận:** trong dài hạn, cầu tăng làm tăng **số doanh nghiệp**, không làm tăng giá, nếu chi phí của ngành không đổi.\n\nKhi ngành mở rộng làm giá đầu vào tăng, ví dụ ai cũng cần thuê đất, đường cung dài hạn sẽ dốc lên và giá dài hạn tăng một phần.\n\n## 2. Vì sao cạnh tranh được coi là hiệu quả\n\n- **Hiệu quả sản xuất:** hàng được làm ra ở mức chi phí bình quân thấp nhất.\n- **Hiệu quả phân bổ:** $P = MC$. Giá người mua sẵn lòng trả cho đơn vị cuối bằng đúng chi phí để làm ra nó.\n\nĐể đo lợi ích, ta dùng hai khái niệm:\n\n- **Thặng dư tiêu dùng:** phần chênh giữa mức sẵn lòng trả và giá thực trả.\n- **Thặng dư sản xuất:** phần chênh giữa giá nhận được và chi phí biên.\n\n> [!EXAMPLE] Ví dụ 2: Tính thặng dư trên đồ thị\n> Cho $Q_d = 100 - 2P$ và $Q_s = 20 + 2P$, cân bằng tại $P = 20$, $Q = 60$.\n> **Mức giá không ai mua:** $Q_d = 0$ khi $P = 50$.\n> **Thặng dư tiêu dùng:** tam giác dưới đường cầu, trên mức giá: $\\frac{1}{2} \\times (50 - 20) \\times 60 = 900$.\n> **Ý nghĩa:** người mua cả thị trường nhận được giá trị cao hơn số tiền họ trả là 900.\n> **Nếu thuế làm lượng giảm còn 56:** một phần thặng dư này mất đi, đó là tổn thất vô ích bạn đã tính ở Bài 3.2.\n\n## 3. Giới hạn của kết luận \"cạnh tranh là hiệu quả\"\n\nThị trường cạnh tranh vẫn có thể cho kết quả không mong muốn khi:\n\n- Sản xuất gây ô nhiễm mà giá không phản ánh (ngoại ứng).\n- Người mua không biết rõ chất lượng (thông tin bất cân xứng).\n- Sản phẩm là hàng hóa công, ai cũng dùng được dù không trả tiền.\n\nNgoài ra, hiệu quả không đồng nghĩa với công bằng. Người có thu nhập thấp có thể không mua được hàng dù thị trường vận hành hiệu quả.\n\n> [!TIP] Góc nhìn Việt Nam: hàng chục nghìn gian hàng rời sàn thương mại điện tử\n> Theo Metric, năm 2025 bốn sàn lớn có 601,8 nghìn gian hàng phát sinh đơn, giảm 7,43% so với năm 2024, dù tổng doanh số tăng 34,75%.\n> Rào cản mở gian hàng thấp và nhiều sản phẩm giống nhau, nên phần lời dễ bị cạnh tranh bào mòn. Gian hàng nào có chi phí cao hơn mặt bằng chung sẽ phải rời đi, dù cả thị trường đang lớn lên. Thị trường này chưa phải cạnh tranh hoàn toàn, nhưng cơ chế gia nhập và đào thải rất giống.\n> Nguồn: [Metric trên Brands Vietnam, 01/2026](https://www.brandsvietnam.com/congdong/topic/thi-truong-tmdt-viet-nam-nam-2025-nhung-chuyen-dich-dang-chu).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Cho rằng lợi nhuận kinh tế bằng 0 thì doanh nghiệp nên đóng cửa.** Chi phí cơ hội đã được tính đủ, nên doanh nghiệp vẫn hoạt động bình thường.\n> **Dùng điểm hòa vốn làm điểm đóng cửa.** Đóng cửa ngắn hạn xét theo $AVC$, rời ngành dài hạn xét theo $ATC$.\n> **Vẽ đường cầu của doanh nghiệp dốc xuống.** Đường đó nằm ngang, chỉ đường cầu thị trường dốc xuống.\n\n## Tự kiểm tra cuối chương\n\nMột ngành cạnh tranh hoàn toàn đang có lợi nhuận kinh tế dương. Trong dài hạn, giá, sản lượng thị trường và lợi nhuận mỗi doanh nghiệp thay đổi thế nào?\n\n*Đáp án: người mới gia nhập làm cung tăng, giá giảm về mức chi phí bình quân thấp nhất, sản lượng thị trường tăng, lợi nhuận kinh tế mỗi doanh nghiệp về 0.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e), chương 8 về cạnh tranh hoàn toàn.",
      "config": {},
      "estimatedMinutes": 25,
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
      "id": "mic_i07_assign",
      "moduleId": "mic_m07",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập 2 (20% — Tuần 5–9): Phân tích Chi phí & Chiến lược Thị trường của Doanh nghiệp",
      "summary": "Nộp link bài phân tích cấu trúc chi phí & quyết định giá/sản lượng theo Rubric RUB002.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung và lập luận phải do bạn viết. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\nĐề bài (Đóng góp CLO2, CLO3, CLO4, CLO5):\n1. Chọn 1 doanh nghiệp thực tế tại Việt Nam và xác định doanh nghiệp đó hoạt động trong cấu trúc thị trường nào (Cạnh tranh hoàn toàn, Độc quyền, Độc quyền nhóm hay Cạnh tranh độc quyền). Nêu rõ 3 đặc điểm chứng minh.\n2. Liệt kê các khoản Chi phí cố định ($FC$) và Chi phí biến đổi ($VC$) chủ yếu của doanh nghiệp đó.\n3. Phân tích chiến lược định giá (hoặc phân biệt giá / khác biệt hóa sản phẩm) mà doanh nghiệp đang áp dụng để tối đa hóa lợi nhuận và đề xuất 2 khuyến nghị nâng cao hiệu quả kinh doanh.\n\n---\n📋 RUBRIC CHẤM ĐIỂM BÀI TẬP (RUB002 — 6 tiêu chí theo Đề cương 000840):\n• Format và trình bày (10%): Bố cục logic, font chữ nhất quán, không lỗi chính tả.\n• Hiểu và đáp ứng yêu cầu câu hỏi (15%): Trả lời toàn diện, đúng trọng tâm.\n• Áp dụng kiến thức đã học (20%): Vận dụng chính xác mô hình & công thức kinh tế vi mô.\n• Phân tích, lập luận và tư duy (20%): Lập luận chặt chẽ, có nhận định cá nhân.\n• Minh chứng và ví dụ (15%): Số liệu/ví dụ thực tế doanh nghiệp Việt Nam thuyết phục.\n• Tính sáng tạo, trung thực (20%): Không sao chép 100% từ AI hoặc nguồn khác.",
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
      "sortOrder": 3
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
            "explanation": "$MC = 2Q + 2 = 22 \\Rightarrow Q^* = 10$. $TR = 220$, $TC = 100 + 20 + 64 = 184 \\Rightarrow \\Pi = 36$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mi7_q2",
            "type": "SINGLE_CHOICE",
            "content": "Tại mức giá thị trường $P = 15$, doanh nghiệp cạnh tranh hoàn toàn có $ATC_{\\min} = 18$ và $AVC_{\\min} = 12$. Trong ngắn hạn, doanh nghiệp nên:",
            "options": [
              {
                "id": "d",
                "text": "Mở rộng quy mô nhà xưởng"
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
                "id": "a",
                "text": "Tiếp tục sản xuất dù bị lỗ để tối thiểu hóa lỗ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vì $AVC_{\\min} = 12 < P = 15 < ATC_{\\min} = 18$, doanh nghiệp vẫn bù được toàn bộ $VC$ và 1 phần $FC$ nên tiếp tục sản xuất.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mi7_q3",
            "type": "SINGLE_CHOICE",
            "content": "Mức giá hòa vốn của doanh nghiệp có $TC = Q^2 + 2Q + 64$ là:",
            "options": [
              {
                "id": "b",
                "text": "$P = 16$"
              },
              {
                "id": "c",
                "text": "$P = 20$"
              },
              {
                "id": "a",
                "text": "$P = 18$"
              },
              {
                "id": "d",
                "text": "$P = 14$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$ATC = Q + 2 + 64/Q$ đạt cực tiểu tại $Q = 8 \\Rightarrow P_{\\text{hòa vốn}} = ATC_{\\min} = 8 + 2 + 8 = 18$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7"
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
                "id": "d",
                "text": "Luôn thu được lợi nhuận siêu ngạch trong dài hạn"
              },
              {
                "id": "c",
                "text": "Cần chi ngân sách quảng cáo rất lớn để khác biệt hóa sản phẩm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sản phẩm đồng nhất và quy mô nhỏ khiến doanh nghiệp chỉ có thể chấp nhận giá thị trường.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mi7_q5",
            "type": "SINGLE_CHOICE",
            "content": "Nếu các doanh nghiệp trong ngành cạnh tranh hoàn toàn đang thu lợi nhuận kinh tế dương trong ngắn hạn, điều gì xảy ra trong dài hạn?",
            "options": [
              {
                "id": "c",
                "text": "Giá giữ nguyên mãi mãi"
              },
              {
                "id": "a",
                "text": "Doanh nghiệp mới gia nhập ngành → cung tăng → giá giảm về $LAC_{\\min}$"
              },
              {
                "id": "b",
                "text": "Các doanh nghiệp rút lui khỏi ngành → giá tăng"
              },
              {
                "id": "d",
                "text": "Ngành chuyển thành độc quyền"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lợi nhuận dương thu hút doanh nghiệp mới gia nhập cho đến khi lợi nhuận kinh tế về 0.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mi7_q6",
            "type": "SINGLE_CHOICE",
            "content": "Đường cung ngắn hạn của doanh nghiệp cạnh tranh hoàn toàn trùng với:",
            "options": [
              {
                "id": "c",
                "text": "Phần đường $MC$ nằm phía trên điểm $ATC_{\\min}$"
              },
              {
                "id": "a",
                "text": "Phần đường $MC$ nằm phía trên điểm $AVC_{\\min}$"
              },
              {
                "id": "b",
                "text": "Toàn bộ đường $ATC$"
              },
              {
                "id": "d",
                "text": "Đường $AVC$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ở mọi mức giá $P \\ge AVC_{\\min}$, doanh nghiệp chọn $Q$ sao cho $P = MC$; dưới $AVC_{\\min}$ thì $Q = 0$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7"
          }
        ],
        "shuffleQuestions": true
      },
      "estimatedMinutes": 12,
      "sortOrder": 4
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
      "title": "Bài 8.1: Khi chỉ có một người bán",
      "summary": "Nguồn gốc độc quyền, cách chọn giá, sản lượng và chiến lược phân biệt giá.",
      "contentText": "> Câu hỏi của bài: **nhà độc quyền muốn bán giá nào cũng được, vậy sao họ không đặt giá cao vô hạn?**\n\nHọc xong bài này, bạn tính được giá và sản lượng của nhà độc quyền, đồng thời giải thích được các hình thức phân biệt giá *(CLO2, CLO3)*.\n\n## 1. Đặc điểm và nguồn gốc\n\n**Độc quyền** là thị trường có một người bán, sản phẩm không có hàng thay thế gần, và người khác rất khó gia nhập. Rào cản đến từ:\n\n- **Lợi thế quy mô rất lớn:** một mạng lưới phục vụ cả nước rẻ hơn hai mạng lưới song song. Đây là độc quyền tự nhiên, ví dụ truyền tải điện, cấp nước.\n- **Pháp luật:** bằng sáng chế, giấy phép.\n- **Kiểm soát nguồn lực** hoặc công nghệ then chốt.\n\n## 2. Doanh thu biên thấp hơn giá\n\nNhà độc quyền đối mặt với **đường cầu của cả thị trường**. Muốn bán thêm một đơn vị, họ phải giảm giá cho mọi đơn vị. Với đường cầu $P = a - bQ$:\n\n$$MR = a - 2bQ$$\n\nĐường doanh thu biên có cùng điểm cắt trục tung nhưng dốc gấp đôi đường cầu.\n\nĐó là lý do giá không thể cao vô hạn: đặt giá cao thì bán được ít. Nhà độc quyền chọn được giá **hoặc** lượng, không chọn được cả hai.\n\n## 3. Hai bước tìm giá độc quyền\n\n1. Cho $MR = MC$ để tìm **sản lượng**.\n2. Thay sản lượng đó vào **đường cầu** để tìm **giá**.\n\n> [!EXAMPLE] Ví dụ 1: Giá và lợi nhuận độc quyền\n> Cầu $P = 100 - Q$, chi phí biên không đổi là 20, chi phí cố định là 600.\n> **Bước 1, doanh thu biên:** $MR = 100 - 2Q$.\n> **Bước 2, sản lượng:** $100 - 2Q = 20$, suy ra $Q = 40$.\n> **Bước 3, giá:** $P = 100 - 40 = 60$.\n> **Bước 4, lợi nhuận:** $60 \\times 40 - (600 + 20 \\times 40) = 2\\,400 - 1\\,400 = 1\\,000$.\n> **So với cạnh tranh:** nếu $P = MC = 20$ thì $Q = 80$. Độc quyền bán ít hơn một nửa, giá gấp ba.\n\n### Đo sức mạnh độc quyền\n\n$$L = \\frac{P - MC}{P} = \\frac{1}{|E_D|}$$\n\n**Chỉ số Lerner** nằm từ 0 đến 1. Ở ví dụ trên, $L = 40/60 \\approx 0{,}67$. Chỉ số càng gần 1, khả năng đặt giá cao hơn chi phí càng lớn. Vế phải cho thấy: cầu càng ít co giãn, sức mạnh càng lớn. Nó cũng cho biết nhà độc quyền luôn hoạt động ở phần cầu **co giãn nhiều**.\n\nNhà độc quyền không có đường cung, vì cùng một mức giá có thể ứng với nhiều mức sản lượng tùy theo hình dạng của đường cầu.\n\n## 4. Phân biệt giá\n\n**Phân biệt giá** là bán cùng một sản phẩm với giá khác nhau, không do chi phí khác nhau. Cần ba điều kiện: có sức mạnh thị trường, chia được nhóm khách, và ngăn được việc mua đi bán lại.\n\n| Hình thức | Cách làm | Ví dụ |\n| :--- | :--- | :--- |\n| Cấp 1 | Mỗi khách trả đúng mức tối đa sẵn lòng trả | Mặc cả, đấu giá từng món |\n| Cấp 2 | Giá theo khối lượng hoặc gói | Mua combo, gói dữ liệu lớn rẻ hơn |\n| Cấp 3 | Giá theo nhóm khách | Vé sinh viên, vé người cao tuổi |\n\n> [!EXAMPLE] Ví dụ 2: Rạp phim bán vé cho hai nhóm\n> Người đi làm: $P_1 = 140 - Q_1$. Sinh viên: $P_2 = 80 - Q_2$. Chi phí biên mỗi vé là 20 (nghìn đồng).\n> **Người đi làm:** $140 - 2Q_1 = 20$, suy ra $Q_1 = 60$, $P_1 = 80$.\n> **Sinh viên:** $80 - 2Q_2 = 20$, suy ra $Q_2 = 30$, $P_2 = 50$.\n> **Lợi nhuận gộp:** $60 \\times 60 + 30 \\times 30 = 4\\,500$ nghìn đồng.\n> **Nếu chỉ một giá:** cầu chung là $Q = 220 - 2P$, tối ưu tại $Q = 90$, $P = 65$, lợi nhuận gộp $45 \\times 90 = 4\\,050$ nghìn đồng.\n> **Kết luận:** phân biệt giá tăng lợi nhuận thêm 450. Sinh viên được giá rẻ hơn, người đi làm trả đắt hơn. Thẻ sinh viên là công cụ ngăn việc nhóm này mua hộ nhóm kia.\n\nQuy tắc chung của cấp 3: nhóm **ít co giãn** hơn trả giá **cao** hơn.\n\n## Tự kiểm tra trước khi sang bài sau\n\nCầu $P = 80 - 2Q$, $MC = 20$. Tìm giá và sản lượng độc quyền.\n\n*Đáp án: MR = 80 − 4Q = 20 nên Q = 15; thay vào đường cầu được P = 50.*",
      "config": {},
      "estimatedMinutes": 30,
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
      "id": "mic_i08_art2",
      "moduleId": "mic_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.2: Cái giá xã hội phải trả và cách kiểm soát",
      "summary": "Tính tổn thất vô ích của độc quyền và so sánh ba công cụ kiểm soát của Nhà nước.",
      "contentText": "> Câu hỏi của bài: **độc quyền lời nhiều, nhưng tiền chỉ chuyển từ người mua sang người bán. Vậy xã hội mất gì?**\n\nHọc xong bài này, bạn tính được tổn thất do độc quyền và đánh giá được các biện pháp kiểm soát *(CLO2, CLO3, CLO5)*.\n\n## 1. Tổn thất vô ích\n\nPhần lợi nhuận độc quyền là **chuyển giao**: người mua mất, người bán được. Nhưng còn một phần không ai được, đó là những giao dịch đáng lẽ diễn ra mà không diễn ra.\n\n> [!EXAMPLE] Ví dụ 1: Tính tổn thất vô ích\n> Tiếp tục Ví dụ 1 của Bài 8.1: cầu $P = 100 - Q$, $MC = 20$. Độc quyền có $Q = 40$, $P = 60$. Mức hiệu quả là $Q = 80$.\n> **Tổn thất vô ích:** $\\frac{1}{2} \\times (60 - 20) \\times (80 - 40) = 800$.\n> **Hình dung:** người sẵn lòng trả 50 cho một sản phẩm chỉ tốn 20 để làm ra. Giao dịch này có lợi 30 cho xã hội, nhưng không xảy ra vì giá là 60.\n> **Thặng dư tiêu dùng:** còn $\\frac{1}{2} \\times 40 \\times 40 = 800$, so với $\\frac{1}{2} \\times 80 \\times 80 = 3\\,200$ nếu cạnh tranh.\n\nNgoài ra còn hai mất mát khó đo hơn: thiếu áp lực cải tiến, và nguồn lực bị tiêu vào việc bảo vệ vị trí độc quyền.\n\nĐộc quyền trong dài hạn vẫn có thể giữ lợi nhuận kinh tế dương, vì rào cản ngăn người mới gia nhập. Đây là khác biệt lớn nhất so với Chương 7.\n\n## 2. Độc quyền có luôn xấu không?\n\nKhông hẳn. Bằng sáng chế cho phép độc quyền có thời hạn để bù chi phí nghiên cứu. Độc quyền tự nhiên giúp tránh lãng phí do xây hai mạng lưới. Phân biệt giá có thể giúp người thu nhập thấp tiếp cận được sản phẩm. Vì vậy mục tiêu của chính sách thường là **kiểm soát hành vi**, không phải xóa bỏ mọi độc quyền.\n\n## 3. Ba công cụ kiểm soát\n\n### Định giá tối đa\n\nNhà nước quy định giá trần thấp hơn giá độc quyền. Trong mô hình này, giá trần có thể làm sản lượng **tăng**, khác hẳn thị trường cạnh tranh ở Chương 3, vì nhà độc quyền không còn lý do hạn chế sản lượng để giữ giá.\n\n- Đặt $P = MC$: hiệu quả nhất, nhưng với độc quyền tự nhiên, giá này thấp hơn chi phí bình quân nên doanh nghiệp lỗ, phải bù lỗ.\n- Đặt $P = ATC$: doanh nghiệp hòa vốn, tổn thất vô ích còn một phần. Đây là cách hay được dùng.\n\n### Can thiệp bằng thuế\n\n- **Thuế khoán** (một khoản cố định): không đổi $MC$, nên giá và sản lượng **không đổi**. Chỉ lấy bớt lợi nhuận.\n- **Thuế theo sản lượng:** làm $MC$ tăng, giá tăng thêm, sản lượng giảm thêm. Người mua chịu một phần.\n\n> [!EXAMPLE] Ví dụ 2: So sánh ba biện pháp\n> Vẫn nhà độc quyền trên, có chi phí cố định 600, lợi nhuận 1.000.\n> **Giá trần 40:** nhà độc quyền bán $Q = 60$, lợi nhuận là $20 \\times 60 - 600 = 600$. Tổn thất vô ích còn $\\frac{1}{2} \\times 20 \\times 20 = 200$.\n> **Thuế khoán 500:** giá vẫn 60, sản lượng vẫn 40, lợi nhuận còn 500. Tổn thất vô ích vẫn là 800.\n> **Thuế 10 mỗi đơn vị:** $MC$ thành 30, $Q = 35$, $P = 65$. Người mua chịu thêm 5, tổn thất vô ích tăng.\n> **Kết luận:** giá trần hợp lý cải thiện hiệu quả. Thuế khoán tạo nguồn thu mà không làm méo thêm thị trường. Thuế theo sản lượng làm vấn đề nặng hơn.\n\n### Luật cạnh tranh\n\nLuật ngăn doanh nghiệp lạm dụng vị trí và kiểm soát việc sáp nhập. Theo Luật Cạnh tranh 2018 của Việt Nam, một doanh nghiệp được coi là có vị trí thống lĩnh khi có sức mạnh thị trường đáng kể hoặc có thị phần từ 30% trở lên trên thị trường liên quan. Có vị trí thống lĩnh **không vi phạm luật**, lạm dụng nó mới là vi phạm.\n\n> [!TIP] Góc nhìn Việt Nam: giá điện sinh hoạt 5 bậc\n> Từ ngày 01/11/2026, giá bán lẻ điện sinh hoạt áp dụng biểu 5 bậc theo Quyết định 2892/QĐ-BCT, bậc thấp nhất 1.901 đồng/kWh và bậc cao nhất 3.844 đồng/kWh, chưa gồm thuế giá trị gia tăng.\n> Đây là giá do Nhà nước quy định, không phải giá tự doanh nghiệp đặt. Biểu giá tăng dần theo lượng dùng nhằm khuyến khích tiết kiệm và hỗ trợ hộ dùng ít, ngược với kiểu \"mua nhiều giảm giá\" của phân biệt giá cấp 2 thông thường.\n> Nguồn: [Sài Gòn Giải Phóng, 11/2026](https://www.sggp.org.vn/chi-tiet-gia-ban-le-dien-ap-dung-tu-ngay-1-11-2026-post880092.html).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Tìm được Q rồi thay vào MR để ra giá.** Phải thay vào **đường cầu**.\n> **Nói thuế khoán làm giá tăng.** Thuế khoán không ảnh hưởng đến chi phí biên.\n> **Viết \"độc quyền là bất hợp pháp\".** Luật cấm hành vi **lạm dụng** vị trí độc quyền, thống lĩnh.\n\n## Tự kiểm tra cuối chương\n\nCầu $P = 120 - Q$, $MC = 40$. Tính sản lượng, giá độc quyền và tổn thất vô ích.\n\n*Đáp án: MR = 120 − 2Q = 40 nên Q = 40, P = 80. Mức hiệu quả là Q = 80. Tổn thất vô ích = 1/2 × 40 × 40 = 800.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e), chương 9 về độc quyền và chương 11 về chính sách cạnh tranh.",
      "config": {},
      "estimatedMinutes": 25,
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
              },
              {
                "id": "a",
                "text": "$Q_M = 15, P_M = 50$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$MR = 80 - 4Q = 20 \\Rightarrow Q_M = 15$, $P_M = 80 - 2(15) = 50$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "mi8_q2",
            "type": "SINGLE_CHOICE",
            "content": "Rạp chiếu phim giảm giá vé 30% cho học sinh – sinh viên có thẻ và giữ nguyên giá cho người đi làm là ví dụ của:",
            "options": [
              {
                "id": "d",
                "text": "Cạnh tranh hoàn toàn"
              },
              {
                "id": "b",
                "text": "Phân biệt giá cấp 1"
              },
              {
                "id": "a",
                "text": "Phân biệt giá cấp 3"
              },
              {
                "id": "c",
                "text": "Phân biệt giá cấp 2"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chia thị trường thành các phân khúc khách hàng khác nhau với mức giá khác nhau là phân biệt giá cấp 3.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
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
            "explanation": "Vì đường cầu dốc xuống nằm trên $MR$, tại điểm $MR = MC$ ta luôn có $P_M > MR = MC$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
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
            "explanation": "$L = \\frac{P - MC}{P} = \\frac{50 - 30}{50} = 0{,}4$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "mi8_q5",
            "type": "SINGLE_CHOICE",
            "content": "Độc quyền tự nhiên (như truyền tải điện quốc gia, cấp nước sạch đô thị) xuất hiện chủ yếu do:",
            "options": [
              {
                "id": "c",
                "text": "Chi phí cố định bằng 0"
              },
              {
                "id": "b",
                "text": "Sản phẩm rất dễ làm giả"
              },
              {
                "id": "d",
                "text": "Không có rào cản gia nhập"
              },
              {
                "id": "a",
                "text": "Tính kinh tế theo quy mô lớn khiến 1 doanh nghiệp sản xuất có chi phí thấp hơn nhiều doanh nghiệp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đường $LAC$ dốc xuống trên toàn bộ quy mô cầu thị trường tạo nên độc quyền tự nhiên.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "mi8_q6",
            "type": "SINGLE_CHOICE",
            "content": "Phân biệt giá cấp 1 (hoàn hảo) có tác động như thế nào đến Tổn thất vô ích ($DWL$)?",
            "options": [
              {
                "id": "d",
                "text": "Làm giảm sản lượng xuống 0"
              },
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
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi bán được từng đơn vị đúng giá sẵn lòng trả đến khi $P = MC$, sản lượng đạt mức hiệu quả $Q_C$ nên $DWL = 0$.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          }
        ],
        "shuffleQuestions": true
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
      "externalUrl": "https://www.youtube.com/watch?v=PCcVODWm-oY",
      "isPublished": true,
      "createdAt": "2026-12-24T01:58:52.955Z",
      "updatedAt": "2026-12-24T01:58:52.955Z",
      "id": "mic_i09_art",
      "moduleId": "mic_m09",
      "itemType": "ARTICLE",
      "title": "Bài 9.1: Độc quyền nhóm, cuộc chơi của vài ông lớn",
      "summary": "Dùng lý thuyết trò chơi để giải thích cạnh tranh giá, hợp tác ngầm và cân bằng Nash.",
      "contentText": "> Câu hỏi của bài: **hai sàn thương mại điện tử đều mệt mỏi vì khuyến mãi, vì sao không ai dám dừng trước?**\n\nHọc xong bài này, bạn lập và giải được một trò chơi đơn giản, giải thích được vì sao hợp tác giữa các đối thủ khó bền *(CLO2, CLO3, CLO5)*.\n\n## 1. Đặc điểm của độc quyền nhóm\n\n- Vài doanh nghiệp lớn chiếm phần lớn thị trường.\n- Rào cản gia nhập cao.\n- Sản phẩm có thể giống nhau (xi măng, thép) hoặc khác nhau (xe máy, viễn thông).\n- **Phụ thuộc lẫn nhau:** quyết định của một hãng làm thay đổi lợi nhuận của hãng khác, nên ai cũng phải đoán phản ứng của đối thủ.\n\nĐặc điểm cuối là khác biệt cốt lõi. Nông dân trồng lúa không cần đoán hàng xóm nghĩ gì, nhưng một hãng hàng không thì cần.\n\n### Đo mức độ tập trung\n\n**Chỉ số HHI** là tổng bình phương thị phần (tính theo phần trăm) của các doanh nghiệp. HHI gần 0 là rất phân tán, 10.000 là độc quyền hoàn toàn.\n\n> [!TIP] Góc nhìn Việt Nam: thị trường sàn thương mại điện tử 2025\n> Theo Metric, thị phần doanh số năm 2025 của Shopee là 56,04%, TikTok Shop là 41,31%, các sàn còn lại gần 3%.\n> HHI xấp xỉ $56{,}04^2 + 41{,}31^2 \\approx 3\\,140 + 1\\,707 = 4\\,847$ (chưa kể phần rất nhỏ của các sàn còn lại). Con số này rất cao: hai sàn chiếm hơn 97% doanh số được thống kê, đúng hình ảnh của độc quyền nhóm.\n> Nguồn: [Metric trên Brands Vietnam, 01/2026](https://www.brandsvietnam.com/congdong/topic/thi-truong-tmdt-viet-nam-nam-2025-nhung-chuyen-dich-dang-chu). Lưu ý phạm vi chỉ gồm bốn sàn, chưa tính website riêng và mạng xã hội khác.\n\n## 2. Trường hợp không hợp tác\n\n**Lý thuyết trò chơi** phân tích các tình huống mà kết quả của tôi phụ thuộc vào lựa chọn của bạn. Một trò chơi gồm người chơi, chiến lược và kết quả.\n\n> [!EXAMPLE] Ví dụ 1: Hai sàn có nên giảm giá?\n> Hai sàn A và B cùng chọn \"giữ giá\" hoặc \"khuyến mãi\". Lợi nhuận (tỷ đồng), A viết trước: cùng giữ giá (50, 50); A khuyến mãi, B giữ giá (70, 20); A giữ giá, B khuyến mãi (20, 70); cùng khuyến mãi (30, 30).\n> **Nếu B giữ giá:** A được 50 khi giữ giá, 70 khi khuyến mãi. A chọn khuyến mãi.\n> **Nếu B khuyến mãi:** A được 20 khi giữ giá, 30 khi khuyến mãi. A chọn khuyến mãi.\n> **Kết luận về A:** dù B làm gì, khuyến mãi vẫn tốt hơn. Đây là **chiến lược thống trị**. B cũng vậy.\n> **Kết quả:** cả hai khuyến mãi, mỗi bên được 30, dù cùng giữ giá thì mỗi bên được 50.\n\n**Cân bằng Nash** là trạng thái không ai có lợi khi **một mình** đổi chiến lược. Ở ví dụ trên, đó là (khuyến mãi, khuyến mãi). Tình huống mà mỗi người chọn điều tốt nhất cho mình nhưng cả hai cùng thiệt gọi là **thế tiến thoái lưỡng nan của người tù**.\n\nĐể tìm cân bằng Nash trong bảng, hãy cố định lựa chọn của đối thủ rồi khoanh phương án tốt nhất của mình. Ô nào được khoanh cả hai phía là cân bằng Nash.\n\n## 3. Trường hợp có hợp tác\n\nNếu các hãng thỏa thuận hạn chế sản lượng hoặc giữ giá, họ hoạt động như một nhà độc quyền. Nhóm như vậy gọi là **cartel**.\n\n> [!EXAMPLE] Ví dụ 2: Vì sao cartel dễ đổ vỡ\n> Hai hãng cùng sản xuất nước khoáng, cầu thị trường $P = 100 - Q$, chi phí biên 20. Theo Bài 8.1, tối ưu chung là $Q = 40$, $P = 60$. Mỗi hãng sản xuất 20, lời $40 \\times 20 = 800$.\n> **Hãng 1 lén tăng lên 25:** tổng sản lượng là 45, giá còn 55. Hãng 1 lời $35 \\times 25 = 875$, nhiều hơn 75.\n> **Hãng 2 vẫn giữ 20:** lời $35 \\times 20 = 700$, mất 100.\n> **Kết luận:** mỗi hãng đều có động cơ gian lận. Khi cả hai cùng tăng sản lượng, giá giảm và liên minh tan vỡ.\n\nHợp tác dễ bền hơn khi ít hãng, sản phẩm giống nhau, giá công khai dễ kiểm tra và các hãng gặp nhau lâu dài, vì ai gian lận sẽ bị trả đũa.\n\n**Về pháp luật:** thỏa thuận ấn định giá hoặc phân chia thị trường giữa các đối thủ là hành vi bị cấm theo Luật Cạnh tranh 2018. Người làm kinh doanh cần biết điều này, kể cả khi thỏa thuận chỉ là \"nói miệng\" trong một buổi gặp mặt.\n\n## Tự kiểm tra trước khi sang bài sau\n\nHai quán đối diện nhau cân nhắc mở cửa đêm. Cùng mở: mỗi quán lời 5. Một quán mở: quán đó lời 9, quán kia lời 3. Cùng không mở: mỗi quán lời 6. Tìm cân bằng Nash.\n\n*Đáp án: nếu đối thủ mở, mở được 5 so với 3, nên mở. Nếu đối thủ không mở, mở được 9 so với 6, nên mở. Cân bằng Nash là cả hai cùng mở, mỗi quán lời 5, thấp hơn mức 6 khi cùng không mở.*",
      "config": {},
      "estimatedMinutes": 30,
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
      "id": "mic_i09_art2",
      "moduleId": "mic_m09",
      "itemType": "ARTICLE",
      "title": "Bài 9.2: Cạnh tranh độc quyền và bức tranh bốn thị trường",
      "summary": "Phân tích thị trường có sản phẩm khác biệt trong ngắn hạn, dài hạn và so sánh bốn cấu trúc thị trường.",
      "contentText": "> Câu hỏi của bài: **khu phố có 20 quán cà phê, quán nào cũng vắng một nửa. Vì sao chúng vẫn cùng tồn tại, và vẫn bán giá cao hơn chi phí?**\n\nHọc xong bài này, bạn phân tích được doanh nghiệp cạnh tranh độc quyền và xếp đúng một ngành thực tế vào cấu trúc thị trường phù hợp *(CLO2, CLO3, CLO4)*.\n\n## 1. Đặc điểm\n\n- Nhiều người bán, dễ gia nhập và rời ngành, giống cạnh tranh hoàn toàn.\n- **Sản phẩm khác biệt**, giống độc quyền: mỗi quán có hương vị, không gian, vị trí và khách quen riêng.\n\nNhờ khác biệt, quán tăng giá một chút vẫn giữ được một phần khách. Đường cầu của từng quán **dốc xuống**, nhưng khá co giãn vì có nhiều quán thay thế.\n\n## 2. Ngắn hạn\n\nDoanh nghiệp chọn sản lượng theo $MR = MC$ rồi lấy giá trên đường cầu, giống độc quyền. Có thể lời, hòa hoặc lỗ.\n\n> [!EXAMPLE] Ví dụ 1: Quán cà phê có món đặc trưng\n> Đường cầu của quán là $P = 60 - Q$ (nghìn đồng, $Q$ tính bằng chục ly mỗi ngày). $TC = 10Q + 400$, tính theo cùng đơn vị.\n> **Sản lượng:** $60 - 2Q = 10$, suy ra $Q = 25$.\n> **Giá:** $P = 60 - 25 = 35$.\n> **Lợi nhuận:** $35 \\times 25 - (250 + 400) = 875 - 650 = 225$.\n> **Đọc kết quả:** quán có lời kinh tế, và vì ai cũng mở quán được, người khác sẽ chú ý.\n\n## 3. Dài hạn\n\nLợi nhuận hấp dẫn người mới. Khách bị chia bớt, đường cầu của từng quán dịch sang trái và co giãn hơn. Quá trình dừng khi lợi nhuận kinh tế bằng 0, lúc đó đường cầu **tiếp xúc** với đường $ATC$:\n\n$$P = ATC > MC$$\n\n> [!EXAMPLE] Ví dụ 2: Quán đó sau khi có thêm đối thủ\n> Đối thủ mới làm đường cầu của quán giảm còn $P = 50 - Q$. Chi phí vẫn là $TC = 10Q + 400$.\n> **Sản lượng:** $50 - 2Q = 10$, suy ra $Q = 20$.\n> **Giá:** $P = 30$.\n> **Lợi nhuận:** $30 \\times 20 - (200 + 400) = 0$.\n> **Kiểm tra:** $ATC = 600/20 = 30$, đúng bằng giá. Trong khi $MC = 10$, thấp hơn giá nhiều.\n> **Quán phải làm gì để lời trở lại:** tạo khác biệt mới, ví dụ món mới hoặc không gian làm việc, để đẩy đường cầu của riêng mình sang phải. Lợi thế đó lại bị bắt chước sau một thời gian.\n\n## 4. Có hiệu quả không?\n\n- **Công suất dư thừa:** sản lượng dài hạn thấp hơn mức có chi phí bình quân thấp nhất. Đó là lý do quán nào cũng có vẻ vắng.\n- **Giá cao hơn chi phí biên:** vẫn có một phần tổn thất vô ích.\n- **Đổi lại là sự đa dạng:** khách được chọn quán hợp với mình. Nhiều người sẵn lòng trả cao hơn một chút cho điều đó.\n\nVì vậy không thể nói đơn giản là \"kém hiệu quả thì phải loại bỏ\". Quảng cáo cũng có hai mặt: giúp khách biết thông tin, nhưng có thể chỉ tạo cảm giác khác biệt giữa những sản phẩm gần như giống nhau. Quảng cáo sai sự thật là vi phạm pháp luật.\n\n## 5. So sánh bốn cấu trúc thị trường\n\n| | Cạnh tranh hoàn toàn | Cạnh tranh độc quyền | Độc quyền nhóm | Độc quyền |\n| :--- | :--- | :--- | :--- | :--- |\n| Số người bán | Rất nhiều | Nhiều | Vài hãng lớn | Một |\n| Sản phẩm | Giống nhau | Khác biệt | Giống hoặc khác | Không có thay thế gần |\n| Gia nhập | Tự do | Dễ | Khó | Rất khó |\n| Quan hệ giá và $MC$ | Bằng nhau | Giá cao hơn | Thường giá cao hơn | Giá cao hơn |\n| Lợi nhuận kinh tế dài hạn | Bằng 0 | Bằng 0 | Có thể dương | Có thể dương |\n| Ví dụ gần đúng | Lúa, rau chợ đầu mối | Quán ăn, thời trang | Viễn thông, sàn TMĐT | Truyền tải điện |\n\nKhi phân loại một ngành, hãy hỏi lần lượt: có bao nhiêu người bán đáng kể? Sản phẩm có khác nhau trong mắt khách không? Người mới có vào được không? Câu trả lời phụ thuộc vào **thị trường liên quan**: một quán cơm trong khuôn viên trường xa trung tâm có thể gần như độc quyền vào giờ trưa.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm \"cạnh tranh độc quyền\" với \"độc quyền nhóm\".** Cạnh tranh độc quyền có **nhiều** hãng nhỏ, độc quyền nhóm có **vài** hãng lớn.\n> **Cho rằng lợi nhuận bằng 0 thì giá bằng chi phí biên.** Trong cạnh tranh độc quyền dài hạn, giá bằng $ATC$ nhưng vẫn cao hơn $MC$.\n> **Cho rằng cân bằng Nash luôn là kết quả tốt nhất cho cả nhóm.** Ví dụ hai sàn khuyến mãi cho thấy điều ngược lại.\n\n## Tự kiểm tra cuối chương\n\nHãy xếp loại: (a) tiệm làm tóc trong thành phố, (b) hãng hàng không nội địa, (c) nông dân trồng cà phê.\n\n*Đáp án: (a) cạnh tranh độc quyền; (b) độc quyền nhóm; (c) gần với cạnh tranh hoàn toàn.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [OpenStax Principles of Microeconomics 3e](https://openstax.org/details/books/principles-microeconomics-3e), chương 10 về cạnh tranh độc quyền và độc quyền nhóm.",
      "config": {},
      "estimatedMinutes": 25,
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
      "id": "mic_i09_quiz",
      "moduleId": "mic_m09",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 9: Độc quyền nhóm và cạnh tranh độc quyền (6 câu • 10 phút)",
      "summary": "Kiểm tra lý thuyết trò chơi, cartel và cân bằng dài hạn của cạnh tranh độc quyền.",
      "contentText": "",
      "config": {
        "questions": [
          {
            "id": "mi9_q1",
            "type": "SINGLE_CHOICE",
            "content": "Đặc điểm nào phân biệt rõ nhất độc quyền nhóm với các thị trường còn lại?",
            "options": [
              {
                "id": "c",
                "text": "Sản phẩm hoàn toàn giống nhau"
              },
              {
                "id": "b",
                "text": "Có rất nhiều người bán nhỏ"
              },
              {
                "id": "a",
                "text": "Các hãng phụ thuộc lẫn nhau khi ra quyết định"
              },
              {
                "id": "d",
                "text": "Gia nhập ngành rất dễ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vì chỉ có vài hãng lớn, quyết định của một hãng ảnh hưởng trực tiếp đến lợi nhuận của hãng khác, nên ai cũng phải tính đến phản ứng của đối thủ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "mi9_q2",
            "type": "SINGLE_CHOICE",
            "content": "Trong dài hạn, doanh nghiệp cạnh tranh độc quyền có đặc điểm nào?",
            "options": [
              {
                "id": "c",
                "text": "Giá cao hơn chi phí bình quân nhờ rào cản gia nhập"
              },
              {
                "id": "a",
                "text": "Giá bằng chi phí bình quân và cao hơn chi phí biên"
              },
              {
                "id": "b",
                "text": "Giá bằng chi phí biên và bằng chi phí bình quân thấp nhất"
              },
              {
                "id": "d",
                "text": "Giá thấp hơn chi phí biên"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tự do gia nhập đưa lợi nhuận kinh tế về 0 nên giá bằng chi phí bình quân. Sản phẩm khác biệt khiến đường cầu dốc xuống, nên giá vẫn cao hơn chi phí biên.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "mi9_q3",
            "type": "SINGLE_CHOICE",
            "content": "Hai hãng cùng chọn quảng cáo hoặc không. Lợi nhuận (hãng 1, hãng 2): cùng quảng cáo (4, 4); chỉ hãng 1 quảng cáo (8, 2); chỉ hãng 2 quảng cáo (2, 8); cùng không quảng cáo (6, 6). Cân bằng Nash là:",
            "options": [
              {
                "id": "b",
                "text": "Cả hai cùng không quảng cáo"
              },
              {
                "id": "c",
                "text": "Chỉ hãng 1 quảng cáo"
              },
              {
                "id": "d",
                "text": "Không có cân bằng Nash"
              },
              {
                "id": "a",
                "text": "Cả hai cùng quảng cáo"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nếu đối thủ quảng cáo, quảng cáo được 4 so với 2. Nếu đối thủ không quảng cáo, quảng cáo được 8 so với 6. Quảng cáo luôn tốt hơn với cả hai hãng, dù cùng không quảng cáo sẽ có lợi hơn.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "mi9_q4",
            "type": "SINGLE_CHOICE",
            "content": "Một tiệm bánh có đường cầu $P = 40 - Q$ và $TC = 8Q + 150$. Giá bán và lợi nhuận tối ưu trong ngắn hạn là:",
            "options": [
              {
                "id": "a",
                "text": "Giá 24, lợi nhuận 106"
              },
              {
                "id": "d",
                "text": "Giá 8, lỗ 150"
              },
              {
                "id": "b",
                "text": "Giá 16, lợi nhuận 106"
              },
              {
                "id": "c",
                "text": "Giá 24, lợi nhuận 256"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "MR = 40 − 2Q = 8 nên Q = 16, thay vào đường cầu được P = 24. Lợi nhuận = 24 × 16 − (128 + 150) = 384 − 278 = 106. Đáp án 256 là do quên trừ chi phí cố định.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "mi9_q5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao các thỏa thuận giữ giá cao giữa vài hãng lớn thường khó bền?",
            "options": [
              {
                "id": "c",
                "text": "Vì chi phí cố định của mỗi hãng bằng 0"
              },
              {
                "id": "d",
                "text": "Vì các hãng không thể biết giá của nhau trong mọi trường hợp"
              },
              {
                "id": "a",
                "text": "Mỗi hãng đều có lợi khi lén tăng sản lượng hoặc giảm giá trong lúc các hãng khác giữ cam kết"
              },
              {
                "id": "b",
                "text": "Vì khách hàng luôn chuyển sang hàng hóa công"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giá cao nhờ thỏa thuận làm mỗi đơn vị bán thêm rất có lời, nên hãng nào cũng có động cơ gian lận. Đây là cấu trúc của thế tiến thoái lưỡng nan của người tù.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "mi9_q6",
            "type": "SINGLE_CHOICE",
            "content": "Tại một buổi gặp hiệp hội, đại diện một hãng đề nghị các hãng đối thủ cùng thống nhất mức giá sàn. Cách ứng xử phù hợp là gì?",
            "options": [
              {
                "id": "b",
                "text": "Đồng ý miệng, vì chỉ văn bản ký kết mới vi phạm"
              },
              {
                "id": "d",
                "text": "Im lặng rồi áp dụng mức giá đó"
              },
              {
                "id": "a",
                "text": "Từ chối tham gia và báo bộ phận pháp lý, vì thỏa thuận ấn định giá giữa đối thủ bị Luật Cạnh tranh cấm"
              },
              {
                "id": "c",
                "text": "Đồng ý, vì mức giá sàn có lợi cho cả ngành"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thỏa thuận ấn định giá có thể bị xử lý dù không lập thành văn bản. Im lặng rồi làm theo cũng tạo rủi ro pháp lý.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          }
        ],
        "passPercent": 70,
        "timeLimitMinutes": 10,
        "shuffleQuestions": true
      },
      "estimatedMinutes": 15,
      "sortOrder": 3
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
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (14 câu bao phủ 9 Chương • 20 phút • 60%)",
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
                "id": "d",
                "text": "Chính phủ áp đặt giá trần"
              },
              {
                "id": "c",
                "text": "Thị hiếu người tiêu dùng thay đổi"
              },
              {
                "id": "b",
                "text": "Tỷ lệ thất nghiệp tăng cao"
              },
              {
                "id": "a",
                "text": "Có tiến bộ công nghệ hoặc gia tăng nguồn lực sản xuất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mở rộng nguồn lực và công nghệ làm tăng năng lực sản xuất tối đa của nền kinh tế.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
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
            "explanation": "$150 - 3P = 30 + 2P \\Rightarrow 5P = 120 \\Rightarrow P^* = 24, Q^* = 150 - 72 = 78$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "mif_3",
            "type": "SINGLE_CHOICE",
            "content": "[C3] Một ứng dụng nghe nhạc có độ co giãn cầu theo giá $|E_D| = 1{,}5$. Để tăng tổng doanh thu $TR$, doanh nghiệp nên:",
            "options": [
              {
                "id": "d",
                "text": "Cắt giảm toàn bộ nội dung"
              },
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
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi $|E_D| > 1$ (cầu co giãn nhiều), giảm giá sẽ kéo lượng đăng ký tăng mạnh hơn tỷ lệ giảm giá → $TR$ tăng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "mif_4",
            "type": "SINGLE_CHOICE",
            "content": "[C3] Chính phủ áp dụng mức lương tối thiểu cao hơn mức lương cân bằng thị trường (giá sàn) có xu hướng tạo ra:",
            "options": [
              {
                "id": "d",
                "text": "Cân bằng tuyệt đối"
              },
              {
                "id": "a",
                "text": "Dư thừa lao động (thất nghiệp)"
              },
              {
                "id": "c",
                "text": "Giảm tiền lương của mọi lao động"
              },
              {
                "id": "b",
                "text": "Thiếu hụt lao động"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giá sàn cao hơn mức cân bằng làm cung lao động vượt cầu lao động → dư thừa lao động.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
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
            "explanation": "Mỗi đồng chi tiêu cuối cùng cho $X$ và $Y$ phải mang lại mức hữu dụng biên bằng nhau.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "mif_6",
            "type": "SINGLE_CHOICE",
            "content": "[C5] Trong ngắn hạn, quy luật năng suất cận biên giảm dần xảy ra bởi vì:",
            "options": [
              {
                "id": "d",
                "text": "Công nghệ lạc hậu dần theo thời gian"
              },
              {
                "id": "b",
                "text": "Tất cả các yếu tố đều tăng cùng tỷ lệ"
              },
              {
                "id": "a",
                "text": "Có ít nhất một yếu tố sản xuất bị cố định khi tăng dần yếu tố biến đổi"
              },
              {
                "id": "c",
                "text": "Giá sản phẩm giảm xuống"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi tăng thêm lao động trên một quy mô vốn/mặt bằng cố định, năng suất cận biên sẽ giảm dần sau một ngưỡng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "mif_7",
            "type": "SINGLE_CHOICE",
            "content": "[C6] Cho $TC = 2Q^2 + 8Q + 32$. Tại mức sản lượng $Q = 4$, giá trị của $MC$ và $ATC$ lần lượt là:",
            "options": [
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
              },
              {
                "id": "a",
                "text": "$MC = 24, ATC = 24$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$MC = 4Q + 8 = 24$; $ATC = 2Q + 8 + 32/Q = 8 + 8 + 8 = 24$ (đúng điểm $ATC_{\\min}$).",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6"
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
            "explanation": "Nếu $P < AVC_{\\min}$, doanh thu không đủ bù chi phí biến đổi nên doanh nghiệp đóng cửa để chỉ lỗ $FC$.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7"
          },
          {
            "id": "mif_9",
            "type": "SINGLE_CHOICE",
            "content": "[C8] Nhà độc quyền có đường cầu $P = 120 - Q$ và $MC = 40$. Mức sản lượng tối đa hóa lợi nhuận $Q_M$ là:",
            "options": [
              {
                "id": "b",
                "text": "$Q_M = 80$"
              },
              {
                "id": "c",
                "text": "$Q_M = 60$"
              },
              {
                "id": "a",
                "text": "$Q_M = 40$"
              },
              {
                "id": "d",
                "text": "$Q_M = 20$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$MR = 120 - 2Q = 40 \\Rightarrow 2Q = 80 \\Rightarrow Q_M = 40$ (và $P_M = 80$).",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "mif_10",
            "type": "SINGLE_CHOICE",
            "content": "[C8] So với thị trường cạnh tranh hoàn toàn có cùng đường cầu và chi phí, thị trường độc quyền có:",
            "options": [
              {
                "id": "b",
                "text": "Giá thấp hơn và sản lượng cao hơn"
              },
              {
                "id": "a",
                "text": "Giá cao hơn, sản lượng thấp hơn và tạo ra tổn thất vô ích ($DWL > 0$)"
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
            "explanation": "Độc quyền hạn chế sản lượng để đẩy giá lên trên $MC$, gây tổn thất vô ích cho xã hội.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8"
          },
          {
            "id": "mif_11",
            "type": "SINGLE_CHOICE",
            "content": "[C9] Đặc điểm dài hạn của doanh nghiệp trong thị trường Cạnh tranh Độc quyền là:",
            "options": [
              {
                "id": "b",
                "text": "Lợi nhuận kinh tế luôn dương lớn và $P = MC$"
              },
              {
                "id": "d",
                "text": "Sản xuất đúng tại mức $ATC_{\\min}$"
              },
              {
                "id": "c",
                "text": "Sản phẩm hoàn toàn đồng nhất không cần quảng cáo"
              },
              {
                "id": "a",
                "text": "Lợi nhuận kinh tế bằng 0, $P > MC$ và có công suất dư thừa"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tự do gia nhập đưa lợi nhuận dài hạn về 0 tại điểm tiếp xúc bên trái $ATC_{\\min}$ → $P > MC$ và có công suất dư thừa.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "mif_12",
            "type": "SINGLE_CHOICE",
            "content": "[C9] Trong Lý thuyết trò chơi (Độc quyền nhóm), Cân bằng Nash là trạng thái mà:",
            "options": [
              {
                "id": "c",
                "text": "Mọi doanh nghiệp đều rời khỏi thị trường"
              },
              {
                "id": "d",
                "text": "Các hãng luôn ký thỏa thuận Cartel thành công"
              },
              {
                "id": "b",
                "text": "Tổng lợi nhuận của cả ngành luôn đạt cực đại"
              },
              {
                "id": "a",
                "text": "Không doanh nghiệp nào có động cơ đơn phương thay đổi chiến lược khi đối thủ giữ nguyên"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đó chính là định nghĩa chuẩn của Cân bằng Nash trong tương tác chiến lược.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9"
          },
          {
            "id": "mif_13",
            "type": "SINGLE_CHOICE",
            "content": "[C1] Phát biểu nào là phát biểu thực chứng?",
            "options": [
              {
                "id": "c",
                "text": "Giá xăng hiện nay là bất công"
              },
              {
                "id": "d",
                "text": "Doanh nghiệp cần có trách nhiệm hơn với người nghèo"
              },
              {
                "id": "a",
                "text": "Tăng thuế xăng làm lượng xăng tiêu thụ giảm"
              },
              {
                "id": "b",
                "text": "Nhà nước nên giảm thuế xăng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phát biểu thực chứng mô tả quan hệ có thể kiểm chứng bằng số liệu. Ba phát biểu còn lại chứa đánh giá \"nên\", \"bất công\", \"cần\", thuộc loại chuẩn tắc.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "mif_14",
            "type": "SINGLE_CHOICE",
            "content": "[C2] Giá thịt gà tăng trong khi lượng bán ra giảm. Nguyên nhân nào phù hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Dịch bệnh làm nguồn cung gà giảm"
              },
              {
                "id": "b",
                "text": "Thu nhập người dân tăng"
              },
              {
                "id": "d",
                "text": "Kỹ thuật chăn nuôi được cải thiện"
              },
              {
                "id": "c",
                "text": "Giá thịt heo tăng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giá và lượng đi ngược chiều cho thấy cung thay đổi, giá tăng nên cung giảm. Thu nhập tăng hoặc thịt heo tăng giá làm cầu tăng, khi đó giá và lượng cùng tăng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 4
    }
  ],
  "announcements": [
    {
      "id": "pub_ann_micro_1",
      "classId": "pub_micro_000840",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Kinh tế Vi mô (000840) — Chuẩn v2.2",
      "content": "Khóa học được biên soạn chuẩn VNEconomics LMS v2.2 (3 Tín chỉ • 9 Chương • Đề cương 000840), tích hợp 9 video YouTube học thuật, ví dụ tính toán có lời giải KaTeX, giáo trình Mở OpenStax/CORE Econ/MIT OCW 14.01, 54 Flashcards, 10 phòng thi Quiz tính giờ và 2 Bài tập Rubric RUB002.\n• Điều kiện cấp Chứng nhận hoàn thành (PDF + QR): Hoàn thành tối thiểu 80% hoạt động và đạt điểm tổng kết ≥ 4.0/10.",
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
