<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Tư duy Phản biện (078515)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/criticalThinkingLmsSeed.ts (6 modules, 30 published items).
 */

function ensureCriticalThinkingFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_critical_078515';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['crt_i05_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'CRITICAL_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_critical_078515",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "078515",
    "title": "Tư duy Phản biện (078515) — Khóa học Mở Miễn phí",
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 078515 • 2 Tín chỉ • 5 Chương). Tích hợp bài giảng định dạng học thuật Rich Markdown, 5 video YouTube chuẩn quốc tế (TED-Ed, CrashCourse, Wireless Philosophy, HBR), giáo trình Mở Open Textbook Library & Stanford SEP, 30 Flashcards, 53 câu Quiz tính giờ và 2 bài tập Rubric.",
    "semester": "2 Tín chỉ • 100 giờ • Miễn phí",
    "joinCode": "CRIT01",
    "coverTheme": "rose-coral",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "15 giờ lý thuyết + 30 giờ thực hành + 55 giờ tự học (Tổng 100 giờ • 2 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1): Trình bày được phương pháp và thu thập được các thông tin, số liệu cơ bản liên quan đến môn học từ các nguồn tài liệu cho trước.",
        "CLO2 (K1): Giải thích được các vấn đề cơ bản và tóm tắt được nội dung chính của các tài liệu tham khảo liên quan.",
        "CLO3 (S1): Nêu được quan điểm cá nhân và diễn giải lý do lựa chọn hướng giải quyết cho một tình huống/bài tập cơ bản dựa trên kiến thức đã học.",
        "CLO4 (S1): Trình bày ý tưởng bằng ngôn ngữ rõ ràng, đúng quy chuẩn và có cấu trúc logic cơ bản trong bài nói và bài viết.",
        "CLO5 (A2): Tuân thủ các quy định về đạo đức học thuật, thể hiện tinh thần tự học và trách nhiệm cá nhân khi thực hiện các nhiệm vụ học tập."
      ],
      "gradingWeights": {
        "quizPercent": 50,
        "assignmentPercent": 20,
        "completionPercent": 30
      },
      "certificateEnabled": true,
      "certificateMinCompletion": 80,
      "certificateMinScore10": 4,
      "weeklySchedule": [
        {
          "week": "Tuần 1–2 (25g)",
          "topic": "Chương 1: Giới thiệu & Các phương pháp Tư duy Giải quyết Vấn đề",
          "activity": "Video TED-Ed + Đặt câu hỏi, Mind Map, Design Thinking + Flashcards + Quiz C1"
        },
        {
          "week": "Tuần 3 (10g)",
          "topic": "Chương 2: Lý thuyết Lập luận & Đánh giá Lập luận",
          "activity": "Video CrashCourse #2 + Cấu trúc Tiền đề–Kết luận + Flashcards + Quiz C2"
        },
        {
          "week": "Tuần 4–5 (20g)",
          "topic": "Chương 3: Lỗi Lập luận, Ngụy biện & Biện pháp Tu từ",
          "activity": "Video Wi-Phi + 12 lỗi ngụy biện & Tu từ + Flashcards + Quiz C3 + Bài tập Thuyết trình (20%)"
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 4: Chứng minh Lập luận — Diễn dịch, Quy nạp & Viết luận",
          "activity": "Video CrashCourse #3 + Diễn dịch/Quy nạp & 4 Quy luật logic + Flashcards + Quiz C4"
        },
        {
          "week": "Tuần 7–9 (30g)",
          "topic": "Chương 5: Vấn đề, Giải quyết Vấn đề & Ứng dụng Tư duy Phản biện",
          "activity": "Video 5 Whys + Quy trình giải quyết vấn đề + Quiz C5 + Tiểu luận (50%) + Đề Cuối kỳ (15 câu)"
        }
      ],
      "capstoneScenario": {
        "title": "Hồ sơ Phản biện & Giải quyết một Vấn đề Xã hội / Thương mại Điện tử Đa chiều",
        "description": "Xuyên suốt 5 chương, bạn chọn 1 chủ đề gây tranh cãi thực tiễn trong kinh doanh số hoặc đời sống sinh viên (VD: AI thay thế nhân sự trẻ, Livestream bán hàng giá siêu rẻ, Bảo mật dữ liệu người dùng TMĐT, Học đại học hay khởi nghiệp sớm) để phân tích đa chiều, nhận diện ngụy biện của 2 phe, xây dựng lập luận diễn dịch/quy nạp chặt chẽ và đề xuất giải pháp khả thi.",
        "deliverables": [
          "Slide Thuyết trình phản biện đa chiều & phân tích lỗi ngụy biện (Rubric Thuyết trình — 20%)",
          "Bài Tiểu luận phản biện & giải quyết vấn đề có cấu trúc logic chuẩn mực (Rubric Tiểu luận — 50%)",
          "Đề Ôn tập Tổng hợp Cuối kỳ 15 câu bao phủ 5 chương (≥ 60%)"
        ]
      },
      "resourcePortals": [
        {
          "name": "Introduction to Logic & Critical Thinking (OTL)",
          "url": "https://open.umn.edu/opentextbooks/textbooks/introduction-to-logic-and-critical-thinking",
          "category": "Giáo trình OER"
        },
        {
          "name": "A Concise Introduction to Logic (DeLancey)",
          "url": "https://open.umn.edu/opentextbooks/textbooks/a-concise-introduction-to-logic",
          "category": "Giáo trình OER"
        },
        {
          "name": "OpenStax Introduction to Philosophy",
          "url": "https://openstax.org/details/books/introduction-to-philosophy",
          "category": "Giáo trình OER"
        },
        {
          "name": "LibreTexts Philosophy & Logic",
          "url": "https://human.libretexts.org/Bookshelves/Philosophy",
          "category": "Kho học liệu"
        },
        {
          "name": "Stanford Encyclopedia — Critical Thinking",
          "url": "https://plato.stanford.edu/entries/critical-thinking/",
          "category": "Bách khoa học thuật"
        },
        {
          "name": "Your Logical Fallacy Is (Thẻ Ngụy biện)",
          "url": "https://yourlogicalfallacyis.com/",
          "category": "Thực hành tương tác"
        }
      ]
    },
    "createdAt": "2026-12-24T02:46:14.830Z",
    "updatedAt": "2026-12-24T02:46:14.830Z"
  },
  "modules": [
    {
      "id": "crt_m00",
      "classId": "public_lms_critical_078515",
      "title": "Tổng quan & Định hướng học tập (078515)",
      "description": "Lộ trình 9 tuần (100 giờ), giáo trình Mở Open Textbook Library / Stanford SEP và quy chế đánh giá 30–20–50.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z"
    },
    {
      "id": "crt_m01",
      "classId": "public_lms_critical_078515",
      "title": "Chương 1: Giới thiệu & Các phương pháp Tư duy Giải quyết Vấn đề",
      "description": "Tuần 1–2 • 25 giờ • CLO1, CLO2, CLO5 • Tư duy phản biện, Đặt câu hỏi, Mind Map, Design Thinking",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z"
    },
    {
      "id": "crt_m02",
      "classId": "public_lms_critical_078515",
      "title": "Chương 2: Lý thuyết Lập luận & Đánh giá Lập luận",
      "description": "Tuần 3 • 10 giờ • CLO1, CLO2, CLO5 • Tiền đề, Kết luận, Giả định ẩn, Chứng minh & Bác bỏ",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z"
    },
    {
      "id": "crt_m03",
      "classId": "public_lms_critical_078515",
      "title": "Chương 3: Lỗi Lập luận, Ngụy biện & Biện pháp Tu từ",
      "description": "Tuần 4–5 • 20 giờ • CLO2, CLO5 • Ngụy biện tương hợp/không tương hợp, Tu từ & Bài tập Thuyết trình (20%)",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z"
    },
    {
      "id": "crt_m04",
      "classId": "public_lms_critical_078515",
      "title": "Chương 4: Chứng minh Lập luận — Diễn dịch, Quy nạp & Viết luận",
      "description": "Tuần 6 • 15 giờ • CLO4, CLO5 • Diễn dịch (Valid/Sound), Quy nạp (Strong/Cogent), 4 Quy luật tư duy",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z"
    },
    {
      "id": "crt_m05",
      "classId": "public_lms_critical_078515",
      "title": "Chương 5: Vấn đề, Giải quyết Vấn đề & Ứng dụng Tư duy Phản biện",
      "description": "Tuần 7–9 • 30 giờ • CLO1–CLO5 • 5 Whys, Fishbone, Tiểu luận Cuối kỳ (50%) & Đề Tổng hợp",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i00_guide",
      "moduleId": "crt_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn lộ trình học 9 tuần & Quy chế đánh giá 30–20–50",
      "summary": "Phương pháp tự học 100 giờ theo chuẩn v2.2 và cấu trúc 5 chương Tư duy Phản biện 078515.",
      "contentText": "> *\"Giáo dục không phải là học thuộc lòng các sự kiện, mà là rèn luyện trí óc để biết cách tư duy.\"* — **Albert Einstein**\n\n## 1. Tổng quan Học phần Tư duy Phản biện (078515 — 2 Tín chỉ)\n- **Quy mô học phần**: 2 Tín chỉ — **100 giờ** (15 giờ lý thuyết + 30 giờ thực hành + 55 giờ tự học trong 9 tuần).\n- **Giáo trình tham khảo chính theo Đề cương**: Roy Van Den Brink-Budgen (Đinh Hồng Phúc dịch, 2020), *Tư duy phản biện dành cho sinh viên* (NXB ĐHQG TP.HCM); Tracy Bowell, Robert Cowan & Gary Kemp (2020), *Critical Thinking: A Concise Guide*; Brooke Noel Moore & Richard Parker (2016), *Critical Thinking*.\n- **Học liệu Mở quốc tế đối chiếu song song**: [Introduction to Logic and Critical Thinking (Open Textbook Library)](https://open.umn.edu/opentextbooks/textbooks/introduction-to-logic-and-critical-thinking), [Stanford Encyclopedia of Philosophy — Critical Thinking](https://plato.stanford.edu/entries/critical-thinking/) và bộ thẻ trực quan [Your Logical Fallacy Is](https://yourlogicalfallacyis.com/).\n\n## 2. Vòng lặp tự học 4 bước ở mỗi chương\n- **Bước 1**: Xem **Video YouTube học thuật** nhúng sẵn đầu mỗi chương và đọc Bài giảng Rich Markdown kèm tình huống thực tế.\n- **Bước 2**: Lật trọn bộ **6 Flashcards** để phản xạ nhanh khi nhận diện cấu trúc lập luận và lỗi ngụy biện.\n- **Bước 3**: Vào **Phòng thi tính giờ** làm Quiz cuối chương (câu sai tự động lưu vào *Sổ câu làm sai*).\n- **Bước 4**: Hoàn thiện **Bài tập Thuyết trình nhóm (20%)** và **Tiểu luận Phản biện (50%)** theo đúng bảng Rubric.\n\n> [!NOTE] Quy chế đánh giá & Chứng nhận\n> **Trọng số điểm theo Đề cương (`QU_QC98_30-20-50_TL/BTL`)**: Chuyên cần / Quá trình **30%** • Thuyết trình nhóm **20%** • Tiểu luận & Đánh giá cuối kỳ **50%**.\n> **Điều kiện cấp Chứng nhận (PDF + QR)**: Hoàn thành **≥ 80%** học liệu và điểm tổng kết **≥ 4.0/10**.",
      "config": {},
      "estimatedMinutes": 6,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://open.umn.edu/opentextbooks/textbooks/introduction-to-logic-and-critical-thinking",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i00_otl",
      "moduleId": "crt_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình Mở Quốc tế: Introduction to Logic and Critical Thinking (CC-BY)",
      "summary": "Giáo trình mở chuẩn đại học Hoa Kỳ về nhận diện lập luận, logic hình thức/phi hình thức và đánh giá bằng chứng.",
      "contentText": "Giáo trình [Introduction to Logic and Critical Thinking](https://open.umn.edu/opentextbooks/textbooks/introduction-to-logic-and-critical-thinking) (Open Textbook Library — CC-BY) cung cấp hệ thống bài tập nhận diện tiền đề, kết luận, ngụy biện và suy luận diễn dịch/quy nạp.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://yourlogicalfallacyis.com/",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i00_fallacies",
      "moduleId": "crt_m00",
      "itemType": "DOCUMENT",
      "title": "Thư viện Thẻ Tương tác: Your Logical Fallacy Is (24 Lỗi Ngụy biện)",
      "summary": "Trang web trực quan giải thích 24 lỗi ngụy biện phổ biến kèm ví dụ thực tế sinh động.",
      "contentText": "Khám phá [Your Logical Fallacy Is](https://yourlogicalfallacyis.com/) để nhận diện nhanh 24 lỗi ngụy biện thường gặp trên mạng xã hội, quảng cáo và tranh luận học thuật.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=dItUGF8GdTw",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i01_art",
      "moduleId": "crt_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Tư duy phản biện là gì, và không phải là gì?",
      "summary": "Hiểu bản chất tư duy phản biện, các tiêu chuẩn trí tuệ và thói quen tự phản biện.",
      "contentText": "> Câu hỏi của bài: **nếu bạn chỉ phản biện những ý kiến mình ghét, bạn có đang tư duy phản biện không?**\n\nHọc xong bài này, bạn giải thích được tư duy phản biện, dùng sáu tiêu chuẩn để soi một phát biểu và nhận ra thiên kiến của chính mình *(CLO1, CLO2, CLO5)*.\n\n## 1. Bản chất\n\n**Tư duy phản biện** là quá trình phân tích, đánh giá thông tin và lập luận một cách có hệ thống để quyết định nên **tin gì** hoặc **làm gì**.\n\nTừ \"phản biện\" dễ gây hiểu lầm. Trong tiếng Việt, nhiều người nghe thành \"phản đối\". Thật ra kết quả của tư duy phản biện có thể là đồng ý, bác bỏ, đồng ý một phần, hoặc **chưa kết luận** vì thiếu bằng chứng. Điều quan trọng là bạn đến đó bằng lý lẽ.\n\n| Người hay cãi | Người tư duy phản biện |\n| :--- | :--- |\n| Muốn thắng | Muốn hiểu đúng |\n| Tìm lỗi của người khác | Tìm lỗi của cả mình |\n| Giữ ý kiến đến cùng | Đổi ý khi có bằng chứng tốt hơn |\n| Nói về con người | Nói về lập luận |\n\n## 2. Sáu tiêu chuẩn để soi một phát biểu\n\n- **Rõ ràng:** ý đó nghĩa là gì? Cho ví dụ được không?\n- **Chính xác:** có đúng sự thật không? Kiểm tra ở đâu?\n- **Liên quan:** điều này có dính đến câu hỏi đang bàn không?\n- **Chiều sâu:** đã chạm đến điều phức tạp của vấn đề chưa?\n- **Đa chiều:** người ở vị trí khác nhìn thế nào?\n- **Công bằng:** ta có đang ưu tiên lợi ích của mình không?\n\n> [!EXAMPLE] Ví dụ 1: Soi câu \"Sinh viên bây giờ lười đọc sách\"\n> **Rõ ràng?** \"Lười\" là đọc bao nhiêu? \"Sách\" có gồm sách điện tử, giáo trình không?\n> **Chính xác?** Người nói dựa vào đâu: khảo sát hay ấn tượng từ một lớp?\n> **Đa chiều?** Sinh viên đi làm thêm 25 giờ mỗi tuần nhìn chuyện này ra sao?\n> **Công bằng?** Có đang so sánh sinh viên trung bình hôm nay với người đọc nhiều nhất của ngày xưa không?\n> **Phát biểu tốt hơn:** \"Trong 40 sinh viên lớp tôi, 26 bạn nói chưa đọc hết cuốn sách nào ngoài giáo trình trong học kỳ này.\"\n> **Khác biệt:** câu mới kiểm tra được, có phạm vi rõ ràng và mở ra câu hỏi tiếp theo: vì sao?\n\n## 3. Bộ não thích đi đường tắt\n\nPhần lớn thời gian ta suy nghĩ nhanh, dựa vào thói quen và cảm xúc. Điều đó cần thiết, vì không ai phân tích kỹ mọi việc nhỏ. Rắc rối xảy ra khi dùng cách nghĩ nhanh cho quyết định lớn.\n\nBa thiên kiến hay gặp:\n\n- **Thiên kiến xác nhận:** chỉ tìm bằng chứng ủng hộ điều mình đã tin.\n- **Hiệu ứng mỏ neo:** con số đầu tiên nghe được kéo lệch mọi đánh giá sau đó.\n- **Thiên kiến sẵn có:** điều dễ nhớ, gây sốc bị tưởng là phổ biến.\n\n> [!EXAMPLE] Ví dụ 2: Chọn ngành học dưới ảnh hưởng của thiên kiến\n> Lan tin rằng ngành X dễ xin việc. Lan đọc năm bài báo khen ngành X và nhớ mãi một người quen lương rất cao.\n> **Xác nhận:** Lan chưa đọc bài nào nói về khó khăn của ngành.\n> **Sẵn có:** một người quen thành công được nhớ lâu hơn hai mươi người bình thường.\n> **Cách sửa:** viết ra câu \"Điều gì sẽ khiến mình đổi ý?\". Rồi chủ động đi tìm điều đó.\n> **Việc cụ thể:** hỏi ba người đang làm và hai người đã bỏ ngành, xem 20 tin tuyển dụng thật.\n> **Kết quả có thể vẫn là chọn ngành X.** Nhưng lần này Lan biết vì sao.\n\n## 4. Tự phản biện\n\nCâu trả lời cho câu hỏi đầu bài là **không**. Chỉ soi điều mình ghét là dùng lý trí làm luật sư bào chữa cho cảm xúc. Phép thử đơn giản: gần đây nhất bạn đổi ý vì một bằng chứng là khi nào? Nếu không nhớ ra, đó là dấu hiệu cần để ý.\n\nBa thái độ giúp tự phản biện:\n\n- **Khiêm tốn trí tuệ:** nhận ra giới hạn hiểu biết của mình.\n- **Can đảm trí tuệ:** dám xem xét ý kiến khó nghe.\n- **Kiên trì:** không dừng ở câu trả lời đầu tiên.\n\n## Tự kiểm tra trước khi sang bài sau\n\nBạn đọc xong một bài báo và thấy \"đúng quá, mình vẫn nghĩ thế\". Nên làm gì tiếp theo?\n\n*Đáp án: đây là lúc dễ mắc thiên kiến xác nhận nhất. Hãy kiểm tra nguồn và tìm một ý kiến ngược lại có lập luận tốt.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i01_art2",
      "moduleId": "crt_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Đặt câu hỏi và kiểm chứng thông tin",
      "summary": "Dùng câu hỏi Socratic, 5W1H và quy trình bốn bước để kiểm tra một thông tin.",
      "contentText": "> Câu hỏi của bài: **một bài đăng 50 nghìn lượt chia sẻ có đáng tin hơn bài đăng 5 lượt chia sẻ không?**\n\nHọc xong bài này, bạn đặt được câu hỏi đúng loại và kiểm chứng được một thông tin trong vài phút *(CLO1, CLO3, CLO5)*.\n\n## 1. Câu hỏi quyết định câu trả lời\n\n- **Câu hỏi đóng** (\"Có đúng không?\") hợp để xác nhận.\n- **Câu hỏi mở** (\"Vì sao? Như thế nào?\") hợp để khám phá.\n- **Câu hỏi dẫn dắt** (\"Bạn cũng thấy dịch vụ quá tệ phải không?\") gài sẵn câu trả lời. Nên tránh.\n\n**5W1H** gồm cái gì, vì sao, ai, ở đâu, khi nào, như thế nào. Khung này giúp không bỏ sót khía cạnh khi bắt đầu tìm hiểu.\n\n## 2. Sáu loại câu hỏi Socratic\n\n| Loại | Câu hỏi mẫu |\n| :--- | :--- |\n| Làm rõ | \"Ý bạn là gì khi nói...?\" |\n| Hỏi giả định | \"Ta đang coi điều gì là hiển nhiên?\" |\n| Hỏi bằng chứng | \"Làm sao bạn biết?\" |\n| Hỏi góc nhìn | \"Người không đồng ý sẽ nói gì?\" |\n| Hỏi hệ quả | \"Nếu đúng vậy thì điều gì xảy ra?\" |\n| Hỏi về câu hỏi | \"Ta có đang hỏi đúng điều cần hỏi không?\" |\n\nGiọng điệu rất quan trọng. Cùng câu \"Làm sao bạn biết?\", hỏi bằng sự tò mò thì mở ra đối thoại, hỏi như thẩm vấn thì người kia phòng thủ.\n\n> [!EXAMPLE] Ví dụ 1: Hỏi để hiểu một đề xuất\n> Bạn cùng nhóm nói: \"Nhóm mình phải làm video, làm slide chán lắm.\"\n> **Làm rõ:** \"Chán là với người xem hay với người làm?\"\n> **Giả định:** \"Có phải cô chấm cao hơn khi có video không? Mình xem lại tiêu chí nhé.\"\n> **Bằng chứng:** \"Nhóm khóa trước làm video được nhận xét thế nào?\"\n> **Hệ quả:** \"Nếu quay mất 10 giờ thì phần phân tích còn bao nhiêu thời gian?\"\n> **Kết quả:** tiêu chí dành 40% cho phân tích, chỉ 10% cho hình thức. Nhóm chọn slide kèm một đoạn video 45 giây.\n> **Không ai bị \"đánh bại\".** Quyết định tốt hơn vì câu hỏi tốt hơn.\n\n## 3. Kiểm chứng thông tin trong bốn bước\n\n1. **Dừng lại.** Cảm xúc mạnh như giận, sợ, hả hê là tín hiệu cần chậm lại.\n2. **Xem nguồn.** Ai đăng? Họ có chuyên môn không, có lợi ích gì không?\n3. **Tìm nơi khác nói gì.** Mở trang mới và tìm, đừng chỉ đọc kỹ trong chính trang đó.\n4. **Lần về gốc.** Tìm báo cáo, ảnh, câu nói ban đầu và xem ngữ cảnh.\n\nBước 3 quan trọng nhất và hay bị bỏ qua. Một trang giả có thể trông rất chuyên nghiệp. Chỉ khi rời khỏi nó, bạn mới thấy người khác đánh giá nó ra sao.\n\n> [!EXAMPLE] Ví dụ 2: Kiểm tra một bài đăng\n> Bài đăng: \"Nghiên cứu chứng minh uống nước chanh buổi sáng giảm 5 kg một tuần.\" Có 50 nghìn lượt chia sẻ.\n> **Dừng lại:** lời hứa quá tốt, có đường dẫn bán hàng ở cuối.\n> **Nguồn:** trang bán sản phẩm giảm cân, không ghi tên tác giả.\n> **Nơi khác:** không tìm thấy cơ quan y tế nào xác nhận.\n> **Lần về gốc:** bài không nêu tên nghiên cứu, tạp chí hay năm.\n> **Kết luận:** không đủ cơ sở để tin, không chia sẻ.\n> **Lưu ý:** kết luận là \"chưa có bằng chứng\", không phải \"chắc chắn sai mọi điều về nước chanh\".\n\nVậy lượt chia sẻ cho biết điều gì? Cho biết bài **gây cảm xúc**, không cho biết bài **đúng**.\n\n> [!TIP] Góc nhìn Việt Nam: con số cũng cần được hỏi lại\n> Theo DataReportal (Digital 2027, tháng 10/2026), Việt Nam có 99,7 triệu tài khoản mạng xã hội và 89,1 triệu người dùng internet.\n> Nếu ai đó viết \"99,7 triệu người Việt dùng mạng xã hội\", hãy hỏi: làm sao số người dùng mạng xã hội lại nhiều hơn số người dùng internet? Câu trả lời là nguồn đếm **tài khoản**, không đếm người. Chỉ một câu hỏi đã phát hiện lỗi trích dẫn.\n> Nguồn: [DataReportal, Digital 2027 Vietnam](https://datareportal.com/reports/digital-2027-vietnam).\n\n## 4. Làm việc với AI cũng là đặt câu hỏi\n\nCông cụ AI trả lời trôi chảy kể cả khi sai. Sau mỗi câu trả lời quan trọng, hãy hỏi: thông tin này kiểm tra ở đâu, có góc nhìn nào bị bỏ sót, điều gì sẽ làm kết luận này sai? Rồi **tự tìm nguồn gốc**, đừng để AI tự xác nhận cho nó.\n\n## Tự kiểm tra trước khi sang bài sau\n\n\"Bạn có đồng ý rằng quy định vô lý này nên bị bỏ không?\" có vấn đề gì? Sửa lại thế nào?\n\n*Đáp án: đây là câu hỏi dẫn dắt vì đã gọi quy định là vô lý. Sửa thành: \"Quy định này có lợi và bất lợi gì với bạn?\"*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i01_art3",
      "moduleId": "crt_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.3: Bản đồ tư duy và tư duy thiết kế",
      "summary": "Dùng hai công cụ để tổ chức ý tưởng và giải quyết vấn đề lấy con người làm trung tâm.",
      "contentText": "> Câu hỏi của bài: **vì sao nhiều nhóm có rất nhiều ý tưởng mà vẫn làm ra thứ không ai cần?**\n\nHọc xong bài này, bạn vẽ được bản đồ tư duy có cấu trúc và đi qua được năm bước của tư duy thiết kế *(CLO1, CLO3, CLO4)*.\n\n## 1. Bản đồ tư duy\n\n**Bản đồ tư duy** đặt chủ đề ở giữa và tỏa ra các nhánh. Công cụ này hợp để động não, tóm tắt tài liệu, lập dàn ý.\n\nCách làm:\n\n1. Viết chủ đề ở giữa trang giấy ngang.\n2. Vẽ 4 đến 6 nhánh chính, mỗi nhánh một **từ khóa**.\n3. Thêm nhánh con. Không viết cả câu dài.\n4. Dùng màu để phân nhóm.\n5. Nối các nhánh liên quan với nhau bằng mũi tên. Đây là lúc ý mới xuất hiện.\n6. Đánh số thứ tự để biến bản đồ thành dàn ý.\n\n> [!EXAMPLE] Ví dụ 1: Từ bản đồ đến dàn ý thuyết trình\n> **Chủ đề:** \"Sinh viên và mua trước trả sau\".\n> **Nhánh chính:** lợi ích, rủi ro, nguyên nhân, đối tượng, giải pháp.\n> **Mũi tên phát hiện ý mới:** \"đăng ký chỉ mất 2 phút\" vừa nằm ở lợi ích, vừa dẫn đến rủi ro.\n> **Luận điểm rút ra:** \"Chính sự tiện lợi làm người dùng ít cân nhắc hơn.\"\n> **Dàn ý:** mở đầu bằng tình huống, sự tiện lợi, mặt trái, ai dễ bị ảnh hưởng, ba đề xuất.\n> **Nếu chỉ viết danh sách** thay vì vẽ, mối nối này rất dễ bị bỏ qua.\n\n## 2. Tư duy thiết kế\n\n**Tư duy thiết kế** giải quyết vấn đề bằng cách bắt đầu từ con người.\n\n| Bước | Việc làm | Sản phẩm |\n| :--- | :--- | :--- |\n| Thấu cảm | Quan sát, phỏng vấn | Ghi chép về người dùng |\n| Xác định | Chọn đúng vấn đề | Một câu phát biểu vấn đề |\n| Ý tưởng | Nghĩ nhiều phương án | Danh sách ý tưởng |\n| Mẫu thử | Làm bản thô, rẻ | Bản vẽ, mô hình giấy |\n| Thử nghiệm | Cho người dùng thật thử | Điều học được |\n\nQuy trình này **không chạy thẳng một chiều**. Thử nghiệm thường đưa bạn quay lại bước xác định vấn đề, và đó là thành công chứ không phải thất bại.\n\n> [!EXAMPLE] Ví dụ 2: Phòng tự học vắng người\n> **Phản xạ đầu tiên:** \"Mua thêm ghế đẹp và máy pha cà phê.\"\n> **Thấu cảm:** phỏng vấn 8 sinh viên. Năm bạn nói không biết phòng còn chỗ hay không, đi bộ lên tầng 6 rồi lại phải xuống.\n> **Xác định:** \"Sinh viên cần biết còn chỗ trống trước khi đi, vì họ chỉ có 45 phút giữa hai ca học.\"\n> **Ý tưởng:** bảng ở tầng trệt, nhóm chat, cảm biến, đặt chỗ trước.\n> **Mẫu thử:** một tấm bảng ghi tay ở tầng trệt, cập nhật mỗi giờ trong một tuần. Chi phí gần như bằng không.\n> **Thử nghiệm:** lượt dùng tăng. Phát hiện thêm: ổ cắm điện thiếu mới là lý do nhiều bạn về sớm.\n> **Kết luận:** mua ghế đẹp sẽ tốn tiền mà không chạm đến vấn đề nào trong hai vấn đề thật.\n\nĐó cũng là câu trả lời cho câu hỏi đầu bài: nhóm nhảy thẳng đến bước ý tưởng mà bỏ qua thấu cảm và xác định vấn đề.\n\n## 3. Khi nào dùng công cụ nào?\n\n- Chưa hiểu tình huống: **5W1H**.\n- Nghi ngờ một khẳng định: **câu hỏi Socratic**.\n- Có nhiều ý rời rạc: **bản đồ tư duy**.\n- Cần giải pháp cho người khác: **tư duy thiết kế**.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Coi tư duy phản biện là phản đối.** Đồng ý sau khi xem xét bằng chứng vẫn là tư duy phản biện.\n> **Đảo bước tư duy thiết kế.** Thấu cảm, xác định, ý tưởng, mẫu thử, thử nghiệm.\n> **Viết cả đoạn văn lên nhánh bản đồ tư duy.** Chỉ dùng từ khóa.\n\n## Tự kiểm tra cuối chương\n\nNhóm bạn định làm ứng dụng nhắc uống nước cho người lớn tuổi và đã vẽ xong giao diện. Bước nào đang bị bỏ qua?\n\n*Đáp án: thấu cảm và xác định vấn đề. Cần gặp người lớn tuổi để biết họ có quên uống nước không, có dùng điện thoại thông minh không.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Stanford Encyclopedia of Philosophy, Critical Thinking](https://plato.stanford.edu/entries/critical-thinking/).\n- [OpenStax Introduction to Philosophy](https://openstax.org/details/books/introduction-to-philosophy), chương về tư duy phản biện.",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i01_fc",
      "moduleId": "crt_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Tư duy Phản biện & Công cụ Tư duy (6 thẻ)",
      "summary": "Nắm chắc bản chất Tư duy phản biện, câu hỏi Socratic, Mind Mapping và 5 bước Design Thinking.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "crt_fc01_1",
            "front": "Tư duy phản biện (Critical Thinking) có đồng nghĩa với \"phản đối mọi thứ\" không?",
            "back": "Không. Tư duy phản biện là đánh giá khách quan dựa trên bằng chứng và logic — sẵn sàng chấp nhận ý kiến đúng và tự phản biện chính mình."
          },
          {
            "id": "crt_fc01_2",
            "front": "5 bước của Tư duy Thiết kế (Design Thinking) theo đúng thứ tự?",
            "back": "1. Empathize (Thấu cảm) → 2. Define (Xác định vấn đề) → 3. Ideate (Khởi tạo ý tưởng) → 4. Prototype (Làm mẫu thử) → 5. Test (Thử nghiệm)."
          },
          {
            "id": "crt_fc01_3",
            "front": "Phương pháp Đặt câu hỏi Socratic dùng để làm gì?",
            "back": "Khơi sâu bản chất vấn đề, bóc tách giả định ẩn, kiểm tra bằng chứng và khám phá các góc nhìn đối lập thông qua chuỗi câu hỏi mở."
          },
          {
            "id": "crt_fc01_4",
            "front": "Nguyên tắc cốt lõi khi vẽ Bản đồ Tư duy (Mind Map)?",
            "back": "Chủ đề trung tâm ở giữa, tỏa ra các nhánh chính–nhánh phụ, dùng từ khóa ngắn gọn (không viết cả đoạn văn dài) kết hợp màu sắc và hình ảnh."
          },
          {
            "id": "crt_fc01_5",
            "front": "Khung câu hỏi 5W1H gồm 6 yếu tố nào?",
            "back": "What (Cái gì), Why (Tại sao), Who (Ai), Where (Ở đâu), When (Khi nào) và How (Như thế nào)."
          },
          {
            "id": "crt_fc01_6",
            "front": "Tiêu chuẩn \"Đa chiều\" (Breadth) trong tư duy phản biện yêu cầu điều gì?",
            "back": "Xem xét vấn đề dưới nhiều góc độ khác nhau (kinh tế, xã hội, đạo đức, người dùng, doanh nghiệp...) thay vì chỉ nhìn từ một phía."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i01_quiz",
      "moduleId": "crt_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Nhập môn Tư duy Phản biện & Công cụ Tư duy (8 câu • 14 phút)",
      "summary": "Kiểm tra hiểu biết về tư duy phản biện, tiêu chuẩn trí tuệ, Socratic, Mind Map và Design Thinking.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "crt_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Phát biểu nào mô tả CHÍNH XÁC nhất bản chất của Tư duy Phản biện (Critical Thinking)?",
            "options": [
              {
                "id": "c",
                "text": "Ghi nhớ nhanh toàn bộ kiến thức trong giáo trình"
              },
              {
                "id": "a",
                "text": "Luôn tìm cách bác bỏ ý kiến của người khác trong tranh luận"
              },
              {
                "id": "d",
                "text": "Tin tưởng tuyệt đối vào quan điểm của số đông"
              },
              {
                "id": "b",
                "text": "Phân tích, đánh giá thông tin và lập luận một cách khách quan, logic, đa chiều để đưa ra phán đoán độc lập"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tư duy phản biện hướng đến sự khách quan, logic, đa chiều và tự chủ trong phán đoán dựa trên bằng chứng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "crt_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Bước ĐẦU TIÊN trong quy trình 5 bước của Tư duy Thiết kế (Design Thinking) là gì?",
            "options": [
              {
                "id": "b",
                "text": "Ideate (Động não ý tưởng)"
              },
              {
                "id": "d",
                "text": "Test (Thử nghiệm sản phẩm)"
              },
              {
                "id": "c",
                "text": "Empathize (Thấu cảm người dùng)"
              },
              {
                "id": "a",
                "text": "Prototype (Tạo mẫu thử)"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Design Thinking luôn bắt đầu bằng Empathize (Thấu cảm) để hiểu đúng nhu cầu và nỗi đau thực sự của người dùng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "crt_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Câu hỏi *\"Bằng chứng nào chứng minh nhận định này đúng, và có góc nhìn ngược lại nào đáng cân nhắc không?\"* thuộc nhóm câu hỏi nào?",
            "options": [
              {
                "id": "a",
                "text": "Câu hỏi đóng (Yes/No)"
              },
              {
                "id": "b",
                "text": "Câu hỏi Socratic kiểm chứng bằng chứng & góc nhìn"
              },
              {
                "id": "d",
                "text": "Câu hỏi tu từ"
              },
              {
                "id": "c",
                "text": "Câu hỏi dẫn dắt (Leading question)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đây là kiểu câu hỏi Socratic giúp kiểm tra độ tin cậy của bằng chứng và mở rộng góc nhìn đa chiều.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "crt_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Lỗi thường gặp làm giảm hiệu quả khi lập Bản đồ Tư duy (Mind Map) là gì?",
            "options": [
              {
                "id": "c",
                "text": "Chép nguyên các đoạn văn dài lê thê lên nhánh thay vì chắt lọc từ khóa"
              },
              {
                "id": "b",
                "text": "Dùng nhiều màu sắc phân biệt các nhánh chính"
              },
              {
                "id": "a",
                "text": "Sử dụng các từ khóa ngắn gọn trên mỗi nhánh"
              },
              {
                "id": "d",
                "text": "Đặt chủ đề trung tâm ở chính giữa trang"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mind Map phát huy sức mạnh liên kết não bộ nhờ từ khóa cô đọng, không phải chép nguyên đoạn văn dài.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "crt_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Khi đọc một bài viết viral trên mạng xã hội kêu gọi tẩy chay một thương hiệu, phản ứng thể hiện tư duy phản biện là gì?",
            "options": [
              {
                "id": "d",
                "text": "Tin ngay nếu người đăng là KOL nổi tiếng"
              },
              {
                "id": "c",
                "text": "Bình luận chỉ trích gay gắt thương hiệu đó"
              },
              {
                "id": "a",
                "text": "Chia sẻ ngay lập tức vì có hàng chục nghìn lượt thích"
              },
              {
                "id": "b",
                "text": "Kiểm chứng nguồn gốc bài đăng, tìm thông tin đa chiều từ các bên liên quan và đánh giá bằng chứng trước khi kết luận"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Người có tư duy phản biện luôn kiểm chứng nguồn tin và xem xét thông tin đa chiều thay vì hùa theo đám đông.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "crt_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Trong các tiêu chuẩn trí tuệ của tư duy phản biện, tiêu chuẩn **Tự phản biện (Self-reflection)** đòi hỏi điều gì?",
            "options": [
              {
                "id": "b",
                "text": "Chủ động soi chiếu lại định kiến, giả định và lỗ hổng trong chính suy luận của bản thân"
              },
              {
                "id": "c",
                "text": "Tránh tham gia mọi cuộc tranh luận"
              },
              {
                "id": "a",
                "text": "Bảo vệ quan điểm cá nhân đến cùng dù có bằng chứng trái ngược"
              },
              {
                "id": "d",
                "text": "Chỉ đọc các nguồn thông tin củng cố niềm tin sẵn có"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tự phản biện giúp nhận diện thiên kiến xác nhận của chính mình và nâng cao chất lượng tư duy.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "crt_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Lượng khách của quán giảm 30% trong tháng này. Chủ quán muốn giảm giá ngay. Câu hỏi nào nên hỏi trước tiên?",
            "options": [
              {
                "id": "d",
                "text": "Quán đối diện có đang phá mình không?"
              },
              {
                "id": "a",
                "text": "Khách giảm vào giờ nào, nhóm khách nào, và điều gì đã thay đổi trong tháng?"
              },
              {
                "id": "b",
                "text": "Nên giảm 20% hay 40%?"
              },
              {
                "id": "c",
                "text": "Vì sao khách bây giờ không còn trung thành?"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cần xác định vấn đề trước khi chọn giải pháp. Các câu còn lại đã gài sẵn giải pháp hoặc nguyên nhân chưa được kiểm chứng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "crt_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Bạn nhận được ảnh chụp màn hình một \"thông báo của Bộ\" lan truyền trong nhóm lớp. Cách kiểm chứng tốt nhất là:",
            "options": [
              {
                "id": "b",
                "text": "Đếm xem bao nhiêu người đã chia sẻ"
              },
              {
                "id": "d",
                "text": "Hỏi người gửi có chắc chắn không"
              },
              {
                "id": "a",
                "text": "Tìm văn bản đó trên cổng thông tin chính thức của Bộ và trên các báo lớn"
              },
              {
                "id": "c",
                "text": "Phóng to ảnh để xem chữ có rõ không"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cần rời khỏi bức ảnh để tìm nguồn gốc. Ảnh rõ, nhiều người chia sẻ hay người gửi tin tưởng đều không chứng minh nội dung là thật.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=NKEhdsnKKHs",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i02_art",
      "moduleId": "crt_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Bóc tách một lập luận",
      "summary": "Nhận diện tiền đề, kết luận, giả định ẩn và phân biệt lập luận với giải thích, mô tả.",
      "contentText": "> Câu hỏi của bài: **\"Vì trời mưa nên đường ướt\" có phải là lập luận không?**\n\nHọc xong bài này, bạn vẽ được sơ đồ lập luận và tìm được giả định ẩn trong một đoạn văn *(CLO1, CLO2)*.\n\n## 1. Lập luận gồm những gì?\n\n**Lập luận** là một tập hợp phát biểu, trong đó một số phát biểu (**tiền đề**) được đưa ra để ủng hộ một phát biểu khác (**kết luận**).\n\nTừ chỉ dấu giúp nhận ra nhanh:\n\n- **Tiền đề:** bởi vì, do, xét thấy, căn cứ vào, dựa trên.\n- **Kết luận:** do đó, vì vậy, suy ra, chứng tỏ, cho nên.\n\nTừ chỉ dấu chỉ là gợi ý. Nhiều lập luận không có từ nào cả. Cách chắc chắn hơn: hỏi \"**Tác giả muốn mình tin điều gì?**\" để tìm kết luận, rồi hỏi \"**Vì sao mình nên tin?**\" để tìm tiền đề.\n\n## 2. Lập luận khác với những thứ trông giống nó\n\n| Loại | Mục đích | Ví dụ |\n| :--- | :--- | :--- |\n| Lập luận | Thuyết phục tin điều chưa được chấp nhận | \"Nên mang ô vì mây đen đang kéo đến\" |\n| Giải thích | Nói nguyên nhân của điều đã biết | \"Đường ướt vì trời mưa\" |\n| Mô tả | Thuật lại | \"Hôm nay mưa, 25 độ\" |\n| Ý kiến suông | Nêu sở thích | \"Tôi thích trời mưa\" |\n\nCả lập luận và giải thích đều dùng \"vì\". Điểm phân biệt: người nghe **đã chấp nhận** kết luận chưa? Nếu ai cũng thấy đường ướt, câu ở đầu bài là **giải thích**. Nếu bạn ở trong phòng, chưa nhìn ra đường và người khác nói để thuyết phục bạn, nó trở thành lập luận.\n\n> [!EXAMPLE] Ví dụ 1: Vẽ sơ đồ một đoạn văn\n> \"Trường nên mở thư viện đến 22 giờ. Nhiều sinh viên đi làm đến 18 giờ. Vả lại, phòng trọ của các bạn thường ồn. Đại học Y bên cạnh đã làm và lượt dùng buổi tối rất cao.\"\n> **Kết luận:** trường nên mở thư viện đến 22 giờ (nằm ở câu đầu).\n> **Tiền đề 1:** nhiều sinh viên làm đến 18 giờ.\n> **Tiền đề 2:** phòng trọ thường ồn.\n> **Tiền đề 3:** trường bên cạnh đã làm và hiệu quả.\n> **Cấu trúc:** ba tiền đề **độc lập**. Nếu một tiền đề sai, hai tiền đề kia vẫn đứng được.\n> **So với:** \"Mọi ứng viên phải có bằng B2. An chưa có bằng B2. Vậy An không đủ điều kiện.\" Ở đây hai tiền đề **phụ thuộc nhau**, sai một là sập cả lập luận.\n\n## 3. Giả định ẩn\n\n**Giả định ẩn** là tiền đề không được nói ra nhưng phải đúng thì kết luận mới đứng được. Nó thường là chỗ yếu nhất, vì người nói cũng không nhận ra mình đang dựa vào nó.\n\nCách tìm: xem **khái niệm nào xuất hiện ở kết luận mà không có ở tiền đề**, rồi viết câu nối.\n\n> [!EXAMPLE] Ví dụ 2: Tìm câu nối bị giấu\n> **Lập luận:** \"Khóa học này có 20 nghìn học viên, vậy đây là khóa học chất lượng.\"\n> **Khái niệm mới ở kết luận:** \"chất lượng\". **Khái niệm ở tiền đề:** \"số học viên\".\n> **Giả định ẩn:** khóa học nhiều người đăng ký thì chất lượng.\n> **Kiểm tra:** khóa học có thể đông vì miễn phí, vì quảng cáo, vì bắt buộc.\n> **Dữ kiện cần thêm:** bao nhiêu người học hết, họ làm được gì sau khóa học.\n> **Chú ý công bằng:** viết giả định ẩn ở mức **vừa đủ** để nối, không phóng đại thành \"mọi thứ đông người đều hoàn hảo\".\n\n## 4. Lập luận nhiều tầng\n\nTrong bài viết dài, kết luận của lập luận này trở thành tiền đề của lập luận khác. Ví dụ: chi phí thuê tăng, **do đó** quán phải tăng giá, **do đó** quán cần làm khách thấy đáng tiền hơn. Câu giữa vừa là kết luận, vừa là tiền đề. Khi phản biện, tấn công một mắt xích ở tầng dưới có thể làm lung lay cả chuỗi.\n\n> [!TIP] Góc nhìn Việt Nam: cùng một số liệu, hai lập luận\n> Theo Metric, năm 2025 số shop có đơn hàng trên bốn sàn lớn giảm 7,43%, trong khi tổng doanh số tăng 34,75%.\n> Người A kết luận \"thương mại điện tử đang chết\". Người B kết luận \"đây là lúc tốt nhất để mở shop\". Cả hai dùng số liệu đúng và cả hai đều có giả định ẩn. A bỏ qua doanh số tăng. B cho rằng người mới được hưởng phần tăng đó, trong khi số shop giảm gợi ý điều ngược lại.\n> Nguồn: [Metric trên Brands Vietnam, 01/2026](https://www.brandsvietnam.com/congdong/topic/thi-truong-tmdt-viet-nam-nam-2025-nhung-chuyen-dich-dang-chu).\n\n## Tự kiểm tra trước khi sang bài sau\n\n\"Bạn ấy tốt nghiệp loại giỏi, chắc chắn sẽ là một nhân viên tốt.\" Giả định ẩn là gì?\n\n*Đáp án: người tốt nghiệp loại giỏi đều làm việc tốt. Điều này bỏ qua kỹ năng hợp tác, thái độ, sự phù hợp với công việc.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i02_art2",
      "moduleId": "crt_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Đánh giá, chứng minh và bác bỏ",
      "summary": "Dùng ba câu hỏi để đánh giá lập luận, đánh giá nguồn và phản biện lịch sự mà sắc.",
      "contentText": "> Câu hỏi của bài: **bác bỏ được lập luận của một người có nghĩa là kết luận của họ sai không?**\n\nHọc xong bài này, bạn đánh giá được lập luận theo ba tiêu chí, viết được đoạn C–E–R và bác bỏ đúng chỗ *(CLO2, CLO3, CLO4)*.\n\n## 1. Ba câu hỏi đánh giá\n\n1. **Chấp nhận được không?** Tiền đề có đúng, nguồn có tin được không?\n2. **Liên quan không?** Tiền đề có thật sự ủng hộ kết luận này không?\n3. **Đủ chưa?** Bằng chứng đã đủ mạnh so với độ mạnh của kết luận chưa?\n\nCâu hỏi thứ ba phụ thuộc vào **kết luận mạnh đến đâu**. Để nói \"một số sinh viên thích học tối\", ba người là đủ. Để nói \"hầu hết sinh viên thích học tối\", ba người là quá ít. Nhiều lập luận có thể cứu được chỉ bằng cách **hạ mức kết luận**.\n\n> [!EXAMPLE] Ví dụ 1: Chấm một lập luận trong cuộc họp\n> \"Khảo sát 25 khách ở chi nhánh quận 1 cho thấy 20 người thích món mới. Vậy nên đưa món này vào cả 30 chi nhánh toàn quốc.\"\n> **Chấp nhận được?** Tạm chấp nhận, nhưng cần biết ai hỏi và hỏi thế nào.\n> **Liên quan?** Có, sở thích khách liên quan đến việc bán món.\n> **Đủ?** Không. 25 người ở một nơi không đại diện cho khách 30 chi nhánh. \"Thích\" cũng chưa chắc là \"sẽ mua với giá đó\".\n> **Kết luận vừa sức:** \"Nên bán thử ở 4 chi nhánh thuộc các vùng khác nhau trong 4 tuần.\"\n> **Nhận xét:** ta không bác bỏ món ăn, chỉ chỉnh kết luận cho đúng với bằng chứng.\n\n## 2. Đánh giá nguồn\n\nHỏi bốn điều: người viết có **chuyên môn** đúng lĩnh vực không, có **lợi ích** liên quan không, thông tin có **mới** không, có **nguồn độc lập** nào xác nhận không. Một nguồn có lợi ích không tự động sai. Nó chỉ cần được kiểm tra kỹ hơn.\n\n## 3. Ba cách bác bỏ\n\n- **Bác bỏ tiền đề:** đưa ra bằng chứng rằng tiền đề sai.\n- **Bác bỏ liên kết:** tiền đề đúng, nhưng không dẫn đến kết luận. Thường nhắm vào giả định ẩn.\n- **Phản ví dụ:** một trường hợp cho thấy khẳng định \"mọi\", \"luôn luôn\" là sai.\n\nTrả lời câu hỏi đầu bài: **không**. Lập luận tồi vẫn có thể có kết luận đúng. \"Trái Đất hình cầu vì bà tôi nói thế\" là lập luận yếu, kết luận vẫn đúng. Khi bác bỏ được một lập luận, bạn chỉ chứng minh rằng lý do **đó** không đủ.\n\n> [!EXAMPLE] Ví dụ 2: Bác bỏ mà không gây thù\n> **Ý kiến:** \"Làm việc từ xa làm giảm năng suất, vì tuần trước hai bạn làm ở nhà nộp bài trễ.\"\n> **Bước 1, nhắc lại công bằng:** \"Anh lo năng suất giảm vì có hai trường hợp nộp trễ, đúng không ạ?\"\n> **Bước 2, ghi nhận phần đúng:** \"Hai trường hợp đó có thật và cần xử lý.\"\n> **Bước 3, chỉ ra chỗ yếu:** \"Nhưng tuần trước cũng có ba bạn làm ở văn phòng nộp trễ, nên có thể nguyên nhân là thời hạn.\"\n> **Bước 4, đề xuất cách biết:** \"Mình thử so số việc xong đúng hạn của hai nhóm trong một tháng nhé?\"\n> **Vì sao hiệu quả:** không ai bị gọi là sai, và cả nhóm có cách kiểm tra chung.\n\n## 4. Viết đoạn lập luận C–E–R\n\n- **Luận điểm** (*Claim*): điều bạn khẳng định.\n- **Bằng chứng** (*Evidence*): số liệu, ví dụ, nguồn.\n- **Lý giải** (*Reasoning*): vì sao bằng chứng ủng hộ luận điểm.\n\nPhần lý giải hay bị thiếu nhất. Sinh viên thường đặt số liệu cạnh luận điểm rồi cho rằng người đọc tự hiểu.\n\n**Đoạn mẫu:** \"Căng tin nên có suất ăn nửa phần *(luận điểm)*. Trong hai ngày đếm, nhóm thấy 63 trên 210 khay còn thừa hơn một phần ba cơm *(bằng chứng)*. Lượng cơm thừa cho thấy khẩu phần hiện tại lớn hơn nhu cầu của gần một phần ba người ăn. Suất nhỏ giúp họ trả đúng phần cần và giảm thức ăn bỏ đi *(lý giải)*.\"\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Cho rằng kết luận luôn ở cuối đoạn.** Kết luận có thể ở đầu, giữa hoặc được ngầm hiểu.\n> **Nhầm giải thích với lập luận.** Hãy hỏi: người nghe đã chấp nhận điều đó chưa?\n> **Dùng phản ví dụ sai chỗ.** Một ngoại lệ bác bỏ được \"mọi\", không bác bỏ được \"phần lớn\".\n\n## Tự kiểm tra cuối chương\n\nA nói: \"Đa số sinh viên đi làm thêm bị giảm điểm.\" B đáp: \"Sai, tôi đi làm mà điểm vẫn cao.\" B phản biện có tốt không?\n\n*Đáp án: không. Một trường hợp không bác bỏ được câu nói về \"đa số\". B nên hỏi A số liệu lấy từ đâu.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Introduction to Logic and Critical Thinking](https://open.umn.edu/opentextbooks/textbooks/introduction-to-logic-and-critical-thinking), chương về nhận diện và đánh giá lập luận.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i02_fc",
      "moduleId": "crt_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Cấu trúc & Đánh giá Lập luận (6 thẻ)",
      "summary": "Ghi nhớ Tiền đề, Kết luận, Giả định ẩn, Phản ví dụ và 3 tiêu chuẩn đánh giá lập luận ARG.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "crt_fc02_1",
            "front": "Hai thành phần bắt buộc cấu thành một Lập luận (Argument) là gì?",
            "back": "Tiền đề (Premises — lý lẽ/bằng chứng) và Kết luận (Conclusion — điều cần chứng minh)."
          },
          {
            "id": "crt_fc02_2",
            "front": "Từ \"Bởi vì\", \"Do\", \"Căn cứ vào\" là từ chỉ dấu của thành phần nào?",
            "back": "Từ chỉ dấu của Tiền đề (Premise indicators)."
          },
          {
            "id": "crt_fc02_3",
            "front": "Từ \"Do đó\", \"Vì vậy\", \"Suy ra\" là từ chỉ dấu của thành phần nào?",
            "back": "Từ chỉ dấu của Kết luận (Conclusion indicators)."
          },
          {
            "id": "crt_fc02_4",
            "front": "Giả định ẩn (Hidden Assumption) là gì?",
            "back": "Tiền đề không được phát biểu công khai nhưng đóng vai trò cầu nối bắt buộc để suy ra kết luận."
          },
          {
            "id": "crt_fc02_5",
            "front": "3 tiêu chuẩn ARG để đánh giá một lập luận mạnh là gì?",
            "back": "Acceptability (Tiền đề đáng tin cậy), Relevance (Liên quan đến kết luận), Good grounds / Sufficiency (Đủ sức thuyết phục)."
          },
          {
            "id": "crt_fc02_6",
            "front": "Phản ví dụ (Counterexample) có tác dụng gì trong bác bỏ lập luận?",
            "back": "Chỉ ra một trường hợp cụ thể mà tiền đề đúng nhưng kết luận sai, chứng minh lập luận không chặt chẽ."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i02_quiz",
      "moduleId": "crt_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Lý thuyết & Đánh giá Lập luận (8 câu • 14 phút)",
      "summary": "Kiểm tra nhận diện tiền đề, kết luận, giả định ẩn và cách đánh giá lập luận.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "crt_q02_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong đoạn sau: *\"Doanh nghiệp nên đầu tư mạnh vào chăm sóc khách hàng cũ, bởi vì chi phí tìm một khách hàng mới cao gấp 5 lần chi phí giữ chân khách hàng hiện tại\"*, đâu là **Kết luận**?",
            "options": [
              {
                "id": "a",
                "text": "Chi phí tìm khách hàng mới cao gấp 5 lần"
              },
              {
                "id": "b",
                "text": "Doanh nghiệp nên đầu tư mạnh vào chăm sóc khách hàng cũ"
              },
              {
                "id": "c",
                "text": "Khách hàng hiện tại rất trung thành"
              },
              {
                "id": "d",
                "text": "Đoạn trên không có kết luận"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Vế sau chữ \"bởi vì\" là tiền đề; vế đứng đầu (\"Doanh nghiệp nên đầu tư...\") là kết luận.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "crt_q02_2",
            "type": "SINGLE_CHOICE",
            "content": "Phát biểu nào sau đây **KHÔNG phải** là một lập luận (Argument)?",
            "options": [
              {
                "id": "a",
                "text": "Hôm nay trời mưa to, gió mạnh và nhiệt độ ngoài trời là 25 độ C."
              },
              {
                "id": "c",
                "text": "Mọi kim loại đều dẫn điện. Đồng là kim loại. Vậy đồng dẫn điện."
              },
              {
                "id": "b",
                "text": "Vì tỷ lệ thất nghiệp tăng cao, chính phủ cần kích cầu tiêu dùng."
              },
              {
                "id": "d",
                "text": "Sản phẩm này có 95% đánh giá 5 sao nên đáng để trải nghiệm."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Câu A chỉ là một bản tin mô tả thời tiết thuần túy, không có quan hệ suy luận Tiền đề → Kết luận.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "crt_q02_3",
            "type": "SINGLE_CHOICE",
            "content": "Xét lập luận: *\"Ứng dụng này có hơn 10 triệu lượt tải, vì thế nó chắc chắn an toàn tuyệt đối cho dữ liệu cá nhân.\"* **Giả định ẩn** yếu nhất trong lập luận này là gì?",
            "options": [
              {
                "id": "a",
                "text": "Ứng dụng có nhiều người dùng ở Việt Nam"
              },
              {
                "id": "c",
                "text": "Người dùng thích tải ứng dụng miễn phí"
              },
              {
                "id": "b",
                "text": "Mọi ứng dụng có nhiều lượt tải đều bảo mật tuyệt đối dữ liệu cá nhân"
              },
              {
                "id": "d",
                "text": "Điện thoại thông minh ngày càng phổ biến"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Độ phổ biến (lượt tải cao) không đồng nghĩa với độ an toàn bảo mật — đây chính là giả định ẩn dễ bị bác bỏ.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "crt_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Để bác bỏ một lập luận mang tính khoa học nhất, ta nên làm gì?",
            "options": [
              {
                "id": "d",
                "text": "Đánh lạc hướng sang một chủ đề khác"
              },
              {
                "id": "b",
                "text": "Nói to hơn để áp đảo đối phương"
              },
              {
                "id": "a",
                "text": "Chỉ trích động cơ cá nhân của người nói"
              },
              {
                "id": "c",
                "text": "Chứng minh tiền đề sai sự thật, không liên quan, hoặc chỉ ra lỗ hổng logic / phản ví dụ"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Bác bỏ khoa học tập trung vào tính đúng đắn của tiền đề và tính chặt chẽ của liên kết logic.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "crt_q02_5",
            "type": "SINGLE_CHOICE",
            "content": "Trong cấu trúc viết đoạn phản biện **C–E–R**, chữ **R (Reasoning)** có vai trò gì?",
            "options": [
              {
                "id": "a",
                "text": "Lặp lại nguyên văn luận điểm bằng từ khác"
              },
              {
                "id": "b",
                "text": "Giải thích rõ logic kết nối tại sao Bằng chứng (Evidence) lại chứng minh được Luận điểm (Claim)"
              },
              {
                "id": "c",
                "text": "Liệt kê danh mục tài liệu tham khảo"
              },
              {
                "id": "d",
                "text": "Đưa ra câu hỏi tu từ mở đầu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Reasoning là cầu nối logic giải thích ý nghĩa của bằng chứng đối với luận điểm.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "crt_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Trong lập luận, vị trí của Kết luận có thể nằm ở đâu?",
            "options": [
              {
                "id": "c",
                "text": "Có thể nằm ở đầu, giữa, cuối đoạn hoặc thậm chí được ngầm hiểu"
              },
              {
                "id": "b",
                "text": "Chỉ có thể nằm ở câu đầu tiên"
              },
              {
                "id": "d",
                "text": "Phải luôn đứng ngay sau chữ \"Bởi vì\""
              },
              {
                "id": "a",
                "text": "Chỉ có thể nằm ở câu cuối cùng"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Kết luận có thể xuất hiện ở bất kỳ vị trí nào trong đoạn văn tùy phong cách diễn đạt.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "crt_q02_7",
            "type": "SINGLE_CHOICE",
            "content": "\"Hầu hết quán cà phê mở trong hẻm đều đóng cửa trong năm đầu, vì ba quán trong hẻm nhà tôi đã đóng cửa.\" Phản biện nào chính xác nhất?",
            "options": [
              {
                "id": "b",
                "text": "Sai, vì có một quán trong hẻm khác vẫn đang mở"
              },
              {
                "id": "d",
                "text": "Đúng, vì ba quán là bằng chứng thật"
              },
              {
                "id": "a",
                "text": "Ba quán trong một hẻm chưa đủ để kết luận về hầu hết quán trong hẻm"
              },
              {
                "id": "c",
                "text": "Sai, vì người nói không kinh doanh cà phê"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vấn đề nằm ở tính đủ của bằng chứng. Một quán còn mở không bác bỏ được \"hầu hết\", còn việc người nói làm nghề gì không liên quan.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "crt_q02_8",
            "type": "SINGLE_CHOICE",
            "content": "Đoạn viết: \"Trường nên có thêm vòi nước uống. 70% sinh viên được hỏi mua nước đóng chai mỗi ngày.\" Đoạn này còn thiếu gì?",
            "options": [
              {
                "id": "d",
                "text": "Một câu cảm thán để thuyết phục"
              },
              {
                "id": "c",
                "text": "Bằng chứng bằng số liệu"
              },
              {
                "id": "b",
                "text": "Luận điểm chính của người viết"
              },
              {
                "id": "a",
                "text": "Phần lý giải nối việc mua nước đóng chai với nhu cầu có thêm vòi nước"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đoạn có luận điểm và bằng chứng nhưng chưa giải thích vì sao số liệu ủng hộ đề xuất, ví dụ vòi hiện tại quá ít hoặc quá xa.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=VDGp04CfM4M",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i03_art",
      "moduleId": "crt_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Ngụy biện và nhóm lỗi đánh lạc hướng",
      "summary": "Hiểu ngụy biện là gì và nhận diện các lỗi mà tiền đề không liên quan đến kết luận.",
      "contentText": "> Câu hỏi của bài: **một ngụy biện dở thì chẳng ai tin. Vậy vì sao ngụy biện hay lại nguy hiểm?**\n\nHọc xong bài này, bạn nhận diện được các ngụy biện về tính liên quan và trả lời được chúng một cách bình tĩnh *(CLO2, CLO3)*.\n\n## 1. Ngụy biện là gì?\n\n**Ngụy biện** là lập luận mắc lỗi nhưng **trông có vẻ thuyết phục**. Người dùng có thể cố ý, cũng có thể không biết mình sai. Vì vậy hãy chỉ ra **lỗi**, đừng vội kết tội người.\n\nNó nguy hiểm vì dựa vào những thứ bình thường vẫn có ích: tin chuyên gia, học theo số đông, quan tâm đến người nói. Ngụy biện là khi ta dùng những lối tắt đó **sai chỗ**.\n\nChương này chia lỗi thành hai nhóm:\n\n- **Lỗi về tính liên quan:** tiền đề không nói đúng chuyện cần nói.\n- **Lỗi về tính đầy đủ và giả định:** tiền đề có liên quan, nhưng quá yếu hoặc gài sẵn điều chưa chứng minh.\n\n## 2. Nhóm lỗi về tính liên quan\n\n| Ngụy biện | Cách hoạt động | Ví dụ |\n| :--- | :--- | :--- |\n| Công kích cá nhân | Đánh vào người nói | \"Bạn học kém thì biết gì mà góp ý\" |\n| Bù nhìn rơm | Bóp méo ý đối phương rồi đánh vào đó | \"Bớt họp\" thành \"bạn không muốn làm việc nhóm\" |\n| Đánh lạc hướng | Đổi sang chuyện khác | Hỏi về chất lượng, trả lời về từ thiện |\n| Dựa vào đám đông | Nhiều người tin nên đúng | \"Cả triệu người đã mua\" |\n| Dựa vào uy tín sai chỗ | Người nổi tiếng nói ngoài chuyên môn | Ca sĩ khuyên dùng thuốc |\n| Lôi kéo cảm xúc | Dùng thương hại, sợ hãi thay lý lẽ | \"Không mua là không thương con\" |\n| Anh cũng thế | Người khác cũng sai nên tôi không sai | \"Bạn cũng đi trễ mà\" |\n\n> [!EXAMPLE] Ví dụ 1: Một cuộc tranh luận trong nhóm\n> **Hà:** \"Nhóm mình nên chốt nội dung trước thứ Sáu để có thời gian tập.\"\n> **Quân:** \"Hà lúc nào cũng muốn kiểm soát người khác.\" Đây là **công kích cá nhân**.\n> **Quân:** \"Ý Hà là ai không xong trước thứ Sáu thì bị đuổi khỏi nhóm chứ gì?\" Đây là **bù nhìn rơm**.\n> **Quân:** \"Mà nhóm kia còn chưa chọn đề tài kìa.\" Đây là **đánh lạc hướng**.\n> **Hà trả lời:** \"Mình chỉ đề xuất hạn chót, chưa nói gì đến đuổi ai. Bạn thấy thứ Sáu khó ở điểm nào?\"\n> **Vì sao tốt:** Hà nói lại ý thật của mình, không cãi về tính cách và mời Quân nêu lý do thật.\n\n## 3. Khi nào không phải ngụy biện?\n\nĐây là chỗ hay sai nhất. Nhận diện ngụy biện quá tay cũng là một lỗi.\n\n- **Nói về con người có thể liên quan.** Nhân chứng từng khai gian nhiều lần thì độ tin cậy đáng bị nghi ngờ.\n- **Tin chuyên gia đúng lĩnh vực là hợp lý**, nhất là khi các chuyên gia đồng thuận.\n- **Số đông có thể là dữ kiện liên quan.** Muốn biết quán nào phổ biến thì số khách chính là bằng chứng.\n- **Cảm xúc có thể chính đáng**, nếu đi kèm sự thật.\n\n> [!EXAMPLE] Ví dụ 2: Ngụy biện hay không?\n> **Câu 1:** \"Đừng tin bài đánh giá này, tác giả được hãng trả tiền.\" **Không phải ngụy biện** nếu dùng để nghi ngờ mức khách quan. Trở thành ngụy biện nếu kết luận \"vậy mọi điều trong bài đều sai\".\n> **Câu 2:** \"Bác sĩ tim mạch khuyên tôi giảm muối.\" **Hợp lý**, đúng chuyên môn.\n> **Câu 3:** \"Bác sĩ tim mạch khuyên tôi mua cổ phiếu này.\" **Uy tín sai chỗ.**\n> **Câu 4:** \"Đa số lớp chọn thứ Tư, nên ta học bù thứ Tư.\" **Hợp lý**, vì câu hỏi chính là lớp muốn ngày nào.\n> **Phép thử chung:** điều được nêu ra có **liên quan đến câu hỏi đang bàn** không?\n\n## 4. Trả lời một ngụy biện\n\n1. Đừng hô tên ngụy biện như thổi còi. \"Bạn mắc lỗi *ad hominem*!\" thường chỉ làm cuộc nói chuyện gay gắt hơn.\n2. Nói bằng lời thường: \"Điều đó có thể đúng, nhưng chưa trả lời câu hỏi.\"\n3. Kéo về điểm chính.\n4. Hỏi một câu để người kia nêu lý do thật.\n\nVà nhớ: chỉ ra ngụy biện **không** chứng minh kết luận của họ sai. Cho rằng \"lập luận sai nên kết luận sai\" cũng là một ngụy biện, có tên riêng là **ngụy biện dựa vào ngụy biện**.\n\n## Tự kiểm tra trước khi sang bài sau\n\n\"Bạn bảo phải tiết kiệm điện, mà hôm qua bạn quên tắt đèn.\" Đây là lỗi gì? Nên đáp lại thế nào?\n\n*Đáp án: lỗi \"anh cũng thế\". Đáp: \"Đúng là mình quên và mình sẽ sửa. Còn việc tiết kiệm điện thì vẫn đáng làm chứ?\"*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i03_art2",
      "moduleId": "crt_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Lỗi quy nạp yếu và giả định gài sẵn",
      "summary": "Nhận diện khái quát vội, nhân quả sai, dốc trơn, song đề giả, vòng tròn và lỗi thống kê.",
      "contentText": "> Câu hỏi của bài: **doanh số tăng ngay sau khi đổi logo. Có phải nhờ logo mới?**\n\nHọc xong bài này, bạn phát hiện được các lỗi quy nạp yếu và đề xuất được cách kiểm tra *(CLO1, CLO2, CLO3)*.\n\n## 1. Bảng các lỗi thường gặp\n\n| Ngụy biện | Cách hoạt động | Câu hỏi để kiểm tra |\n| :--- | :--- | :--- |\n| Khái quát vội vã | Mẫu quá nhỏ hoặc lệch | Bao nhiêu trường hợp, chọn thế nào? |\n| Nhân quả sai | Xảy ra trước nên là nguyên nhân | Còn điều gì thay đổi cùng lúc? |\n| Dốc trơn trượt | Chuỗi hậu quả không có bằng chứng | Từng bước có khả năng bao nhiêu? |\n| Song đề giả | Chỉ đưa ra hai lựa chọn | Có phương án thứ ba không? |\n| Lập luận vòng tròn | Kết luận nằm sẵn trong tiền đề | Bỏ kết luận ra, còn lại lý do gì? |\n| So sánh khập khiễng | Hai thứ khác nhau ở điểm quan trọng | Chúng khác nhau chỗ nào? |\n| Dựa vào sự thiếu hiểu biết | Chưa ai chứng minh sai nên đúng | Ai có trách nhiệm chứng minh? |\n\n## 2. Tương quan và nhân quả\n\nKhi A và B cùng thay đổi, có bốn khả năng: A gây ra B, B gây ra A, một yếu tố thứ ba gây ra cả hai, hoặc chỉ là trùng hợp.\n\n> [!EXAMPLE] Ví dụ 1: Logo mới và doanh số\n> Tháng 11 hãng đổi logo. Tháng 12 doanh số tăng 35%.\n> **Yếu tố khác cùng lúc:** mùa mua sắm cuối năm, chương trình giảm giá 12/12, đối thủ hết hàng.\n> **So cùng kỳ:** tháng 12 năm trước cũng tăng 33% so với tháng 11.\n> **Phần còn lại để giải thích:** chỉ khoảng 2 điểm phần trăm, có thể là dao động ngẫu nhiên.\n> **Cách kiểm tra tốt hơn:** giữ logo cũ ở vài khu vực, đổi ở vài khu vực tương tự, rồi so sánh.\n> **Kết luận:** chưa có bằng chứng logo làm tăng doanh số.\n\n## 3. Dốc trơn trượt và phép nhân xác suất\n\nChuỗi \"A dẫn đến B, dẫn đến C, dẫn đến D\" nghe rất trơn tru, nhưng mỗi bước chỉ là **có thể**. Xác suất cả chuỗi là tích của từng bước.\n\n> [!EXAMPLE] Ví dụ 2: Cho làm việc từ xa một ngày thì phá sản?\n> \"Cho làm từ xa một ngày, nhân viên sẽ lười. Lười thì trễ dự án. Trễ dự án thì mất khách. Mất khách thì phá sản.\"\n> **Giả sử rộng rãi** mỗi bước có khả năng 30%.\n> **Cả bốn bước:** $0{,}3^4 = 0{,}0081$, chưa đến 1%.\n> **Chưa kể:** công ty có thể can thiệp ở bất kỳ bước nào.\n> **Khi nào chuỗi là lập luận tốt?** Khi từng bước có bằng chứng riêng, ví dụ chuỗi đứt gãy nguồn nước, mất điện, dừng máy.\n\n## 4. Những lỗi núp sau con số\n\n- **Phần trăm không có gốc.** \"Tăng 200%\" có thể là từ 1 lên 3.\n- **Trung bình che giấu chênh lệch.** Một người thu nhập rất cao kéo trung bình của cả nhóm lên.\n- **Biểu đồ cắt trục.** Trục bắt đầu từ 95 làm chênh lệch 1 điểm trông như gấp đôi.\n- **Chọn mốc có lợi.** So với tháng thấp nhất thì tháng nào cũng tăng.\n- **Chỉ thấy người thắng.** Phỏng vấn mười người bỏ học mà thành công, quên những người bỏ học không thành công.\n\n> [!TIP] Góc nhìn Việt Nam: \"người Việt thu nhập 6 triệu đồng\"\n> Khảo sát mức sống dân cư 2025 của Cục Thống kê ghi nhận thu nhập bình quân 6,0 triệu đồng một người một tháng. Nhóm 20% thu nhập cao nhất đạt 11,8 triệu, nhóm thấp nhất 2,1 triệu, chênh nhau khoảng 5,6 lần.\n> Nói \"người Việt kiếm 6 triệu một tháng\" gây hai hiểu lầm: con số này tính trên **mọi thành viên** hộ gia đình, kể cả trẻ em, và nó che đi khoảng cách rất lớn giữa các nhóm.\n> Nguồn: [Cục Thống kê, Khảo sát mức sống dân cư 2025](https://www.nso.gov.vn/wp-content/uploads/2026/07/Thong-cao-bao-chi-ksms2025.pdf).\n\n## 5. Ai có trách nhiệm chứng minh?\n\n**Người đưa ra khẳng định** phải đưa bằng chứng. \"Bạn chứng minh đi là sản phẩm này không hiệu quả\" là đảo ngược trách nhiệm. Khẳng định càng khác thường, bằng chứng cần càng mạnh.\n\n## Tự kiểm tra trước khi sang bài sau\n\n\"Hoặc cấm hẳn điện thoại, hoặc chấp nhận lớp học mất trật tự.\" Lỗi gì? Nêu hai phương án bị bỏ qua.\n\n*Đáp án: song đề giả. Có thể quy định giờ dùng, hoặc dùng điện thoại cho hoạt động học tập có hướng dẫn.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i03_art3",
      "moduleId": "crt_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Biện pháp tu từ, quảng cáo và ngôn từ dẫn dắt",
      "summary": "Nhận ra cách dùng từ định hướng cảm xúc và viết lại thông điệp trung thực.",
      "contentText": "> Câu hỏi của bài: **một quảng cáo có thể đúng từng chữ mà vẫn gây hiểu lầm không?**\n\nHọc xong bài này, bạn phân tích được ngôn từ trong quảng cáo, tin tức và viết lại chúng một cách trung thực *(CLO2, CLO4, CLO5)*.\n\n## 1. Tu từ không xấu, che giấu mới xấu\n\n**Biện pháp tu từ** là cách dùng ngôn ngữ để tạo ấn tượng. So sánh, câu hỏi, câu ngắn làm bài nói hay hơn. Vấn đề nảy sinh khi ngôn từ **thay thế** bằng chứng hoặc **che đi** sự thật quan trọng.\n\n| Biện pháp | Tác dụng | Ví dụ |\n| :--- | :--- | :--- |\n| Uyển ngữ | Làm nhẹ sự thật khó nghe | \"Tinh gọn nhân sự\" |\n| Ác ngữ | Làm nặng để gây ác cảm | \"Bè lũ\", \"chiêu trò\" |\n| Từ lấp lửng | Hứa mà không cam kết | \"Lên đến\", \"hỗ trợ\", \"có thể\" |\n| Phóng đại | Thổi phồng | \"Tốt nhất mọi thời đại\" |\n| Nói quá nhẹ | Hạ thấp mức độ | \"Chỉ là một sự cố nhỏ\" |\n| Câu hỏi gài sẵn | Buộc thừa nhận điều chưa bàn | \"Bạn đã thôi gian lận chưa?\" |\n| Khuôn mẫu | Gán đặc điểm cho cả nhóm | \"Dân tỉnh X thì...\" |\n\nUyển ngữ không phải lúc nào cũng thao túng. \"Bà đã mất\" là phép lịch sự. Hãy hỏi: từ này **giúp người nghe dễ chịu** hay **giúp người nói né trách nhiệm**?\n\n> [!EXAMPLE] Ví dụ 1: Bóc một quảng cáo\n> \"Được hàng nghìn phụ nữ tin dùng, viên uống X hỗ trợ giảm đến 5 kg. Đừng để tuổi 30 bỏ lại bạn!\"\n> **\"Hàng nghìn phụ nữ tin dùng\":** dựa vào đám đông, không có nguồn.\n> **\"Hỗ trợ\":** từ lấp lửng. Không giảm cân thì vẫn là \"đã hỗ trợ\".\n> **\"Đến 5 kg\":** giảm 0 kg cũng nằm trong \"đến 5 kg\".\n> **\"Đừng để tuổi 30...\":** lôi kéo bằng nỗi sợ.\n> **Trả lời câu hỏi đầu bài:** từng chữ khó bắt lỗi, nhưng cả câu khiến người đọc tin rằng sẽ giảm 5 kg.\n> **Bản trung thực:** \"Trong thử nghiệm 8 tuần với 60 người có ăn kiêng, nhóm dùng X giảm nhiều hơn nhóm không dùng trung bình 0,8 kg.\" Nếu không có số liệu như vậy thì không được viết.\n\n## 2. Cách đóng khung\n\nCùng một sự thật, cách trình bày khác nhau tạo cảm nhận khác nhau: \"tỷ lệ thành công 90%\" và \"cứ 10 người có 1 người thất bại\". Khi gặp thông tin quan trọng, hãy tự **đổi khung** rồi xem mình có còn quyết định như cũ không.\n\n> [!EXAMPLE] Ví dụ 2: Một sự việc, ba tiêu đề\n> **Sự việc:** công ty tăng giá vé từ 10.000 lên 11.000 đồng.\n> **Tiêu đề 1:** \"Người dân choáng váng vì giá vé tăng sốc 10%.\"\n> **Tiêu đề 2:** \"Điều chỉnh nhẹ giá vé nhằm nâng cao chất lượng phục vụ.\"\n> **Tiêu đề 3:** \"Giá vé tăng 1.000 đồng, lên 11.000 đồng từ tháng sau.\"\n> **Phân tích:** tiêu đề 1 dùng từ gây sốc và gán cảm xúc cho \"người dân\". Tiêu đề 2 dùng uyển ngữ và chép lý do của công ty.\n> **Tiêu đề 3** nêu đủ mức tăng, mức mới, thời điểm và để người đọc tự đánh giá.\n\n## 3. Danh sách kiểm tra khi đọc quảng cáo, tin tức\n\n1. Bỏ hết tính từ. Còn lại sự thật nào?\n2. \"Nhiều chuyên gia\" là ai?\n3. \"Lên đến\" thì mức thường gặp là bao nhiêu?\n4. Điều gì **không** được nói?\n5. Ai hưởng lợi nếu mình tin?\n\n## 4. Trách nhiệm của người viết\n\nKhi chính bạn làm quảng cáo hay thuyết trình, năm câu hỏi trên quay ngược lại. Thuyết phục là giúp người nghe thấy lý do tốt. Thao túng là khiến họ quyết định mà không thấy lý do thật. Phép thử: bạn có thoải mái nếu người nghe **biết chính xác** cách bạn đang thuyết phục họ không?\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm công kích cá nhân với bù nhìn rơm.** Một bên đánh vào **người**, một bên bóp méo **ý kiến**.\n> **Nhầm dốc trơn với nhân quả sai.** Dốc trơn nói về **tương lai**, nhân quả sai giải thích điều **đã xảy ra**.\n> **Gọi mọi lời khen là ngụy biện.** Phải chỉ ra được tiền đề, kết luận và lỗi nối giữa chúng.\n\n## Tự kiểm tra cuối chương\n\n\"Giảm giá lên đến 70%\" nhưng chỉ có một món phụ kiện giảm 70%. Biện pháp gì? Viết lại cho trung thực.\n\n*Đáp án: từ lấp lửng. Viết lại: \"Giảm 10% toàn cửa hàng, riêng một số phụ kiện giảm đến 70%.\"*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Introduction to Logic and Critical Thinking](https://open.umn.edu/opentextbooks/textbooks/introduction-to-logic-and-critical-thinking), chương về ngụy biện.\n- [Your Logical Fallacy Is](https://yourlogicalfallacyis.com/), bộ thẻ ngụy biện có minh họa.",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i03_fc",
      "moduleId": "crt_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Ngụy biện & Biện pháp Tu từ (6 thẻ)",
      "summary": "Phản xạ nhận diện nhanh Ad Hominem, Straw Man, False Dilemma, Post Hoc, Weasel Words và Confirmation Bias.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "crt_fc03_1",
            "front": "Ngụy biện Bù nhìn rơm (Straw Man) là gì?",
            "back": "Bóp méo hoặc phóng đại cực đoan quan điểm của đối phương thành một \"hình nộm\" dễ tấn công rồi phản bác hình nộm đó."
          },
          {
            "id": "crt_fc03_2",
            "front": "Ngụy biện Công kích cá nhân (Ad Hominem) là gì?",
            "back": "Tấn công vào nhân thân, tuổi tác, ngoại hình hoặc động cơ của người nói thay vì giải quyết nội dung lập luận."
          },
          {
            "id": "crt_fc03_3",
            "front": "Ngụy biện Song đề giả (False Dilemma / Black-or-White) là gì?",
            "back": "Ép người nghe chỉ được chọn giữa 2 cực đoan duy nhất trong khi thực tế còn nhiều phương án trung gian khả thi."
          },
          {
            "id": "crt_fc03_4",
            "front": "Ngụy biện Nhân quả sai (Post Hoc) mắc lỗi gì?",
            "back": "Nhầm lẫn giữa \"xảy ra trước–sau\" (tương quan thời gian) với quan hệ nguyên nhân–kết quả."
          },
          {
            "id": "crt_fc03_5",
            "front": "Từ ngữ lấp lửng (Weasel Words) trong quảng cáo là gì?",
            "back": "Các từ rào trước đón sau như \"lên đến...\", \"có thể giúp...\", \"nhiều người nói...\" tạo ấn tượng mạnh nhưng né tránh cam kết thực tế."
          },
          {
            "id": "crt_fc03_6",
            "front": "Thiên kiến Xác nhận (Confirmation Bias) là gì?",
            "back": "Xu hướng não bộ chỉ ưu tiên tìm kiếm, diễn giải và ghi nhớ thông tin ủng hộ niềm tin sẵn có, bỏ qua bằng chứng trái chiều."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i03_quiz",
      "moduleId": "crt_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Nhận diện Lỗi Ngụy biện & Tu từ (8 câu • 14 phút)",
      "summary": "Kiểm tra khả năng phát hiện các lỗi ngụy biện kinh điển trong tình huống kinh doanh và đời sống.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "crt_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong cuộc họp, An đề xuất tăng ngân sách chăm sóc khách hàng. Bình đáp: *\"An chưa từng làm sales bao giờ nên ý kiến của An chẳng có giá trị gì!\"* Bình mắc lỗi ngụy biện nào?",
            "options": [
              {
                "id": "c",
                "text": "Nhân quả sai (Post Hoc)"
              },
              {
                "id": "d",
                "text": "Lập luận vòng tròn"
              },
              {
                "id": "a",
                "text": "Công kích cá nhân (Ad Hominem)"
              },
              {
                "id": "b",
                "text": "Dốc trơn trượt (Slippery Slope)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bình bác bỏ đề xuất dựa trên xuất thân/kinh nghiệm cá nhân của An thay vì phân tích ưu–nhược điểm của đề xuất.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "crt_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Phát biểu: *\"Hoặc bạn thức khuya làm việc 14 tiếng mỗi ngày để thành công, hoặc bạn chấp nhận làm người thất bại cả đời\"* mắc lỗi ngụy biện nào?",
            "options": [
              {
                "id": "d",
                "text": "Khái quát hóa vội vã"
              },
              {
                "id": "b",
                "text": "Song đề giả / Trắng–Đen (False Dilemma)"
              },
              {
                "id": "c",
                "text": "Lợi dụng đám đông (Ad Populum)"
              },
              {
                "id": "a",
                "text": "Bù nhìn rơm (Straw Man)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu nói ép chỉ có 2 thái cực (làm 14 tiếng hoặc thất bại) mà bỏ qua làm việc thông minh, cân bằng hiệu suất.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "crt_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Một bạn mua áo ở 1 shop trên TikTok bị giao sai màu liền đăng bài: *\"Đừng bao giờ mua hàng trên TikTok, toàn shop lừa đảo!\"* Đây là lỗi nào?",
            "options": [
              {
                "id": "a",
                "text": "Khái quát hóa vội vã (Hasty Generalization)"
              },
              {
                "id": "c",
                "text": "Lập luận diễn dịch hợp lệ"
              },
              {
                "id": "d",
                "text": "Đánh lạc hướng (Red Herring)"
              },
              {
                "id": "b",
                "text": "Uyển ngữ (Euphemism)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Rút ra kết luận phủ định cả một nền tảng hàng trăm nghìn shop chỉ từ 1 trải nghiệm cá nhân là Khái quát hóa vội vã.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "crt_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "A nói: *\"Chúng ta nên kiểm soát chặt quảng cáo thực phẩm chức năng sai sự thật.\"* B phản bác: *\"Bạn muốn bóp nghẹt tự do kinh doanh và đóng cửa toàn bộ ngành quảng cáo sao?\"* B dùng ngụy biện nào?",
            "options": [
              {
                "id": "b",
                "text": "Nhân quả sai (Post Hoc)"
              },
              {
                "id": "c",
                "text": "Lợi dụng đám đông"
              },
              {
                "id": "d",
                "text": "Lập luận vòng tròn"
              },
              {
                "id": "a",
                "text": "Bù nhìn rơm (Straw Man)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "B bóp méo đề xuất hợp lý của A thành một quan điểm cực đoan (\"đóng cửa toàn bộ ngành\") để dễ công kích.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "crt_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Cụm từ quảng cáo *\"Giảm giá sốc LÊN ĐẾN 80%\"* (nhưng chỉ có 1 món phụ kiện giảm 80%, còn lại giảm 5%) sử dụng biện pháp tu từ nào?",
            "options": [
              {
                "id": "c",
                "text": "Công kích cá nhân"
              },
              {
                "id": "d",
                "text": "Phản ví dụ logic"
              },
              {
                "id": "b",
                "text": "Ác ngữ (Dysphemism)"
              },
              {
                "id": "a",
                "text": "Lối nói lấp lửng (Weasel Words)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "\"Lên đến\" (up to) là từ lấp lửng kinh điển tạo kỳ vọng cao nhưng không cam kết mức giảm chung.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "crt_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Một nhà đầu tư chỉ đọc các diễn đàn khen cổ phiếu mình đang giữ và phớt lờ toàn bộ báo cáo tài chính cảnh báo lỗ. Người này đang chịu ảnh hưởng của thiên kiến nào?",
            "options": [
              {
                "id": "b",
                "text": "Tư duy thiết kế"
              },
              {
                "id": "a",
                "text": "Thiên kiến Xác nhận (Confirmation Bias)"
              },
              {
                "id": "c",
                "text": "Lập luận quy nạp mạnh"
              },
              {
                "id": "d",
                "text": "Quy luật phi mâu thuẫn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chỉ tìm kiếm thông tin ủng hộ quan điểm sẵn có và bỏ qua bằng chứng ngược lại là Thiên kiến Xác nhận.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "crt_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Doanh số tăng 20% sau khi công ty đổi giám đốc. Bằng chứng nào giúp ích nhất để biết giám đốc mới có phải là nguyên nhân?",
            "options": [
              {
                "id": "b",
                "text": "Hỏi giám đốc mới có thấy mình giỏi không"
              },
              {
                "id": "c",
                "text": "Đếm số bài báo khen giám đốc mới"
              },
              {
                "id": "a",
                "text": "So sánh mức tăng của các công ty cùng ngành trong cùng thời gian"
              },
              {
                "id": "d",
                "text": "Xem doanh số có tăng tiếp vào ngày hôm sau"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nếu cả ngành cũng tăng khoảng 20% thì nguyên nhân có thể là thị trường. So sánh với nhóm đối chứng giúp tránh lỗi nhân quả sai.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "crt_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Trường hợp nào KHÔNG phải ngụy biện?",
            "options": [
              {
                "id": "a",
                "text": "Nghe theo khuyến cáo về vắc xin của hội đồng chuyên gia dịch tễ"
              },
              {
                "id": "b",
                "text": "Mua thuốc vì một ca sĩ nổi tiếng quảng cáo"
              },
              {
                "id": "d",
                "text": "Tin tin đồn vì chưa ai chứng minh nó sai"
              },
              {
                "id": "c",
                "text": "Bác bỏ đề xuất vì người nói còn trẻ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dựa vào chuyên gia đúng lĩnh vực và có đồng thuận là hợp lý. Ba câu còn lại là uy tín sai chỗ, công kích cá nhân, dựa vào sự thiếu hiểu biết.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i03_assign",
      "moduleId": "crt_m03",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Thuyết trình Nhóm (20%): Bóc tách Lập luận & Ngụy biện trong Thực tiễn",
      "summary": "Nộp link Slide thuyết trình phân tích lập luận đa chiều và lỗi ngụy biện (chấm theo đúng Rubric Thuyết trình của Đề cương 078515).",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung và lập luận phải do bạn viết. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu Bài tập Thuyết trình Nhóm (20% Tổng điểm • Đóng góp CLO1, CLO2, CLO3, CLO4, CLO5)\n- **Nhiệm vụ**: Chọn 1 chiến dịch quảng cáo, bài tranh luận xã hội hoặc chủ đề kinh doanh số đang được quan tâm tại Việt Nam.\n- **Nội dung bắt buộc**:\n  1. Tóm tắt bối cảnh và sơ đồ hóa lập luận (Tiền đề – Giả định ẩn – Kết luận) của ít nhất **2 luồng quan điểm trái chiều**.\n  2. Chỉ ra tối thiểu **4 lỗi ngụy biện / biện pháp tu từ** xuất hiện trong các phát ngôn thực tế và phân tích cách phản biện khoa học.\n  3. Đưa ra nhận định độc lập của nhóm kèm bằng chứng xác thực.\n- **Hình thức nộp**: Dán link Google Slides / Canva (chế độ công khai xem).",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Hình thức trình bày thuyết trình (Font chữ, màu sắc, kết cấu logic, bảng biểu)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Slide sáng rõ, bố cục trực quan, kết hợp sơ đồ lập luận hợp lý."
          },
          {
            "criterion": "Nội dung trình bày (Số liệu cập nhật, phân tích ngụy biện sâu, có nhận định riêng)",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Thông tin cập nhật, nhận diện đúng lỗi logic và đề xuất góc nhìn độc lập."
          },
          {
            "criterion": "Hỗ trợ kỹ thuật (PowerPoint/Canva, minh họa video/hình ảnh thực tế)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Phối hợp ấn tượng các công cụ trực quan minh họa lập luận."
          },
          {
            "criterion": "Kỹ năng thuyết trình & Tương tác (Rành mạch, trả lời phản biện, phối hợp nhóm)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Trình bày thuyết phục, lắng nghe và phản hồi câu hỏi phản biện thấu đáo."
          },
          {
            "criterion": "Thời gian trình bày",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Đảm bảo đúng thời lượng quy định."
          }
        ]
      },
      "estimatedMinutes": 45,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=-wrCpLJ1XAw",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i04_art",
      "moduleId": "crt_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Diễn dịch và quy nạp",
      "summary": "Phân biệt hai loại lập luận, kiểm tra tính hợp lệ, vững chắc, mạnh và thuyết phục.",
      "contentText": "> Câu hỏi của bài: **một lập luận có mọi câu đều đúng vẫn có thể là lập luận sai. Vì sao?**\n\nHọc xong bài này, bạn kiểm tra được một lập luận diễn dịch có hợp lệ không và đánh giá được độ mạnh của lập luận quy nạp *(CLO1, CLO2)*.\n\n## 1. Hai cách đi từ tiền đề đến kết luận\n\n| | Diễn dịch | Quy nạp |\n| :--- | :--- | :--- |\n| Tham vọng | Kết luận **chắc chắn** đúng nếu tiền đề đúng | Kết luận **có khả năng** đúng |\n| Cấu trúc tốt gọi là | Hợp lệ (*valid*) | Mạnh (*strong*) |\n| Tốt và tiền đề đúng | Vững chắc (*sound*) | Thuyết phục (*cogent*) |\n| Thông tin mới | Không vượt quá tiền đề | Vượt quá tiền đề |\n\nNhiều sách nói \"diễn dịch đi từ chung đến riêng, quy nạp đi từ riêng đến chung\". Cách nhớ này đúng trong phần lớn trường hợp nhưng không phải định nghĩa. Điểm phân biệt thật sự là **mức chắc chắn** mà lập luận hứa hẹn.\n\n## 2. Các dạng diễn dịch hợp lệ\n\n- **Khẳng định tiền kiện:** nếu P thì Q. P đúng. Vậy Q đúng.\n- **Phủ định hậu kiện:** nếu P thì Q. Q sai. Vậy P sai.\n- **Loại trừ:** P hoặc Q. P sai. Vậy Q đúng.\n- **Bắc cầu:** nếu P thì Q, nếu Q thì R. Vậy nếu P thì R.\n\nHai dạng **không hợp lệ** rất dễ nhầm:\n\n- **Khẳng định hậu kiện:** nếu P thì Q. Q đúng. Vậy P đúng.\n- **Phủ định tiền kiện:** nếu P thì Q. P sai. Vậy Q sai.\n\n> [!EXAMPLE] Ví dụ 1: Bốn suy luận từ một quy định\n> **Quy định:** \"Nếu đơn hàng trên 500 nghìn đồng thì được miễn phí giao.\"\n> **Đơn 600 nghìn, vậy được miễn phí:** hợp lệ (khẳng định tiền kiện).\n> **Đơn không được miễn phí, vậy không trên 500 nghìn:** hợp lệ (phủ định hậu kiện).\n> **Đơn được miễn phí, vậy trên 500 nghìn:** **không hợp lệ**. Khách có thể dùng mã miễn phí giao.\n> **Đơn 300 nghìn, vậy không được miễn phí:** **không hợp lệ**, cùng lý do.\n> **Mẹo:** \"nếu P thì Q\" không nói gì về trường hợp P sai.\n\n## 3. Phép thử phản ví dụ\n\nMột lập luận không hợp lệ nếu bạn tưởng tượng được một tình huống trong đó **mọi tiền đề đúng mà kết luận sai**.\n\nĐây là câu trả lời cho câu hỏi đầu bài. Xét: \"Mọi con mèo đều là động vật. Mọi con hổ đều là động vật. Vậy mọi con hổ đều thuộc họ mèo.\" Cả ba câu đều đúng, nhưng cấu trúc sai. Thay \"hổ\" bằng \"chó\" là thấy ngay: tiền đề vẫn đúng, kết luận sai. Hợp lệ là chuyện của **cấu trúc**, không phải của từng câu.\n\n## 4. Đánh giá quy nạp\n\nQuy nạp có nhiều dạng: khái quát từ mẫu, dự báo, suy luận tương tự, tìm nguyên nhân. Khi đánh giá khái quát từ mẫu, hỏi:\n\n1. Mẫu có **đủ lớn** không?\n2. Mẫu có **đại diện** không? Đây là điều quan trọng hơn.\n3. Kết luận có **vừa sức** với mẫu không?\n\n> [!EXAMPLE] Ví dụ 2: Mẫu lớn vẫn có thể yếu\n> **Khảo sát A:** 5.000 người trả lời trên trang của một ứng dụng giao đồ ăn, 92% nói gọi đồ ăn mỗi tuần. Kết luận: \"92% người dân gọi đồ ăn mỗi tuần.\"\n> **Khảo sát B:** 400 người chọn ngẫu nhiên từ danh sách dân cư thành phố, 38% nói gọi đồ ăn mỗi tuần.\n> **A lớn gấp 12 lần nhưng yếu hơn**, vì người trả lời vốn đã là người dùng ứng dụng.\n> **B dùng được** cho thành phố đó, kèm sai số. Không dùng được cho cả nước.\n> **Cách sửa A:** đổi kết luận thành \"92% người dùng ứng dụng tham gia khảo sát\".\n\n> [!TIP] Góc nhìn Việt Nam: mẫu lớn và được thiết kế\n> Khảo sát mức sống dân cư 2025 của Cục Thống kê thực hiện trên 46.995 hộ. Số hộ này chỉ là một phần rất nhỏ trong tổng số hộ cả nước, nhưng được **chọn theo thiết kế** để đại diện cho các vùng, thành thị và nông thôn.\n> Đó là lý do một cuộc bình chọn có hàng trăm nghìn lượt trên mạng không thay thế được khảo sát này.\n> Nguồn: [Cục Thống kê, Khảo sát mức sống dân cư 2025](https://www.nso.gov.vn/wp-content/uploads/2026/07/Thong-cao-bao-chi-ksms2025.pdf).\n\n## 5. Suy luận tương tự\n\n\"Cửa hàng ở Cần Thơ thành công, nên cửa hàng ở Vĩnh Long cũng sẽ thành công.\" Độ mạnh phụ thuộc vào số điểm giống nhau **có liên quan** (thu nhập, thói quen, mức cạnh tranh) và số điểm khác nhau quan trọng. Cùng ở miền Tây là một điểm giống, nhưng chưa đủ.\n\n## Tự kiểm tra trước khi sang bài sau\n\n\"Nếu học chăm thì đậu. Bình đậu. Vậy Bình học chăm.\" Có hợp lệ không?\n\n*Đáp án: không. Đây là khẳng định hậu kiện. Bình có thể đậu vì đã có nền tảng từ trước hoặc vì đề dễ.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i04_art2",
      "moduleId": "crt_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Bốn quy luật tư duy",
      "summary": "Áp dụng quy luật đồng nhất, phi mâu thuẫn, bài trung và lý do đầy đủ vào tranh luận thật.",
      "contentText": "> Câu hỏi của bài: **hai người cãi nhau cả buổi về \"thành công\" rồi nhận ra họ nói về hai thứ khác nhau. Họ đã vi phạm quy luật nào?**\n\nHọc xong bài này, bạn dùng được bốn quy luật để phát hiện chỗ rối trong lập luận của người khác và của mình *(CLO2, CLO3, CLO4)*.\n\n## 1. Quy luật đồng nhất\n\nTrong một lập luận, mỗi khái niệm phải giữ **một nghĩa**. Đổi nghĩa giữa chừng gọi là **đánh tráo khái niệm**. Trả lời câu hỏi đầu bài: họ vi phạm quy luật đồng nhất, vì cùng một từ mang hai nghĩa.\n\n**Cách áp dụng:** trước khi tranh luận, thống nhất định nghĩa. \"Khi nói 'thành công', ý bạn là thu nhập hay là sống được với điều mình thích?\"\n\n## 2. Quy luật phi mâu thuẫn\n\nMột phát biểu không thể vừa đúng vừa sai, **cùng một lúc và xét trên cùng một phương diện**. Hai điều kiện này rất quan trọng. \"Quán này vừa đông vừa vắng\" không mâu thuẫn nếu đông buổi sáng và vắng buổi chiều.\n\n## 3. Quy luật bài trung\n\nMột phát biểu rõ ràng hoặc đúng, hoặc sai, không có khả năng thứ ba. Dễ nhầm quy luật này với **song đề giả**. Cặp phải là **P và không phải P**:\n\n- \"Hôm nay mưa hoặc không mưa\": đúng quy luật.\n- \"Bạn là bạn hoặc là thù\": không phải, vì còn người chưa quen.\n\n\"Đúng hoặc sai\" cũng khác với \"biết chắc\". Một phát biểu có thể đúng mà ta **chưa biết**. Với khái niệm mờ như \"cao\", \"giàu\", cần định ra ngưỡng trước.\n\n## 4. Quy luật lý do đầy đủ\n\nMọi khẳng định cần có căn cứ đủ mạnh. Đây là quy luật dùng nhiều nhất trong đời sống. \"Vì tôi thấy thế\" là lý do, nhưng chưa đủ.\n\n| Quy luật | Câu hỏi để kiểm tra |\n| :--- | :--- |\n| Đồng nhất | Từ này có đổi nghĩa không? |\n| Phi mâu thuẫn | Hai câu này có cùng đúng được không? |\n| Bài trung | Đây là \"P và không P\" hay còn khả năng khác? |\n| Lý do đầy đủ | Căn cứ là gì, đã đủ chưa? |\n\n> [!EXAMPLE] Ví dụ 1: Bốn lỗi trong một bản kế hoạch\n> **Câu 1:** \"Khách hàng của ta là người trẻ. Người trẻ là tương lai. Vậy khách hàng của ta là tương lai của đất nước.\" Từ \"người trẻ\" đổi nghĩa. **Đồng nhất.**\n> **Câu 2:** \"Sản phẩm dành cho mọi người\" ở trang 2, \"sản phẩm cao cấp chỉ cho nhóm nhỏ\" ở trang 5. **Phi mâu thuẫn.**\n> **Câu 3:** \"Hoặc bán trên sàn, hoặc đóng cửa.\" Còn cửa hàng riêng, còn bán sỉ. Dùng **bài trung sai chỗ**.\n> **Câu 4:** \"Chắc chắn có lãi vì cả nhóm đều tin tưởng.\" **Lý do đầy đủ.**\n> **Cách sửa câu 4:** nêu lãi gộp mỗi sản phẩm, chi phí cố định và số lượng hòa vốn.\n\n> [!EXAMPLE] Ví dụ 2: Đánh tráo khái niệm trong tranh luận\n> **A:** \"Sinh viên có quyền tự do học thuật, nghĩa là được theo đuổi câu hỏi mình quan tâm.\"\n> **B:** \"Đã tự do thì không ai được bắt sinh viên nộp bài đúng hạn.\"\n> **Nghĩa 1 của \"tự do\":** tự do chọn vấn đề và nêu quan điểm.\n> **Nghĩa 2 của \"tự do\":** không có bất kỳ ràng buộc nào.\n> **Cách gỡ:** \"Mình đang nói về tự do chọn đề tài. Hạn nộp bài là chuyện khác, bạn muốn bàn riêng không?\"\n> **Bài học:** gọi tên hai nghĩa ra là cuộc tranh luận thường kết thúc trong hòa bình.\n\n## 5. Giới hạn của logic hình thức\n\nBốn quy luật giúp suy nghĩ **nhất quán**, nhưng không cho bạn biết tiền đề có đúng thực tế không. Một hệ thống niềm tin có thể rất nhất quán mà vẫn sai. Logic phải đi cùng bằng chứng.\n\n## Tự kiểm tra trước khi sang bài sau\n\n\"Bạn hoặc ủng hộ dự án này, hoặc không quan tâm đến môi trường.\" Có đúng quy luật bài trung không?\n\n*Đáp án: không. Phủ định của \"ủng hộ dự án\" là \"không ủng hộ dự án\". Người ta có thể không ủng hộ vì cách làm này kém hiệu quả.*",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i04_art3",
      "moduleId": "crt_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: Viết bài luận phản biện",
      "summary": "Đi từ câu hỏi đến luận đề, dàn ý, phản đề, bác bỏ và trích dẫn trung thực.",
      "contentText": "> Câu hỏi của bài: **vì sao nêu lý lẽ mạnh nhất của phe đối lập lại làm bài của bạn thuyết phục hơn?**\n\nHọc xong bài này, bạn viết được luận đề có thể tranh luận, dàn ý năm phần và đoạn phản đề công bằng *(CLO3, CLO4, CLO5)*.\n\n## 1. Luận đề\n\n**Luận đề** là câu trả lời của bạn cho câu hỏi của bài. Luận đề tốt có ba đặc điểm: có thể **tranh luận**, đủ **hẹp**, cho biết **lý do chính**.\n\n> [!EXAMPLE] Ví dụ 1: Bốn lần sửa một luận đề\n> **Bản 1:** \"Bài viết nói về mạng xã hội.\" Đây là chủ đề, không phải luận đề.\n> **Bản 2:** \"Mạng xã hội có cả lợi và hại.\" Không ai phản đối được, nên không có gì để tranh luận.\n> **Bản 3:** \"Mạng xã hội có hại cho mọi người.\" Tranh luận được nhưng quá rộng để chứng minh.\n> **Bản 4:** \"Trường nên dạy kỹ năng kiểm chứng thông tin ngay từ năm nhất thay vì cấm điện thoại trong lớp, vì sinh viên vẫn tiếp xúc với tin giả ngoài giờ học.\"\n> **Bản 4 dùng được:** có lập trường, có phạm vi, có lý do, có phương án đối lập.\n\n## 2. Dàn ý năm phần\n\n1. **Mở bài:** bối cảnh ngắn, vấn đề, luận đề.\n2. **Luận điểm 1 và 2:** mỗi đoạn theo C–E–R.\n3. **Phản đề:** lý lẽ mạnh nhất của phía bên kia.\n4. **Bác bỏ hoặc nhượng bộ:** vì sao luận đề vẫn đứng vững.\n5. **Kết bài:** ý nghĩa, giới hạn, đề xuất. Không đưa bằng chứng mới.\n\n## 3. Phản đề công bằng\n\n**Dựng người thép** là trình bày quan điểm đối lập ở dạng **mạnh nhất**, đến mức người phía bên kia đọc xong phải gật đầu: \"Đúng, đó là điều tôi nghĩ.\" Nó trái ngược với bù nhìn rơm.\n\nVì sao làm bài thuyết phục hơn? Người đọc không đồng ý vốn đã nghĩ đến lý lẽ đó. Nếu bạn lờ đi, họ cho rằng bạn không biết hoặc cố giấu. Nếu bạn nêu ra và trả lời được, họ tin phần còn lại của bài hơn.\n\n> [!EXAMPLE] Ví dụ 2: Phản đề và bác bỏ\n> **Luận đề:** trường nên cho nộp bài trễ có trừ điểm thay vì không nhận.\n> **Phản đề dạng rơm:** \"Có người muốn phạt sinh viên thật nặng.\"\n> **Phản đề dạng thép:** \"Không nhận bài trễ là công bằng với người nộp đúng hạn, những người có thể đã hy sinh chất lượng để kịp giờ. Nó cũng rèn thói quen mà công việc đòi hỏi.\"\n> **Nhượng bộ:** \"Lo ngại về công bằng là chính đáng.\"\n> **Bác bỏ:** \"Trừ 10% mỗi ngày vẫn giữ lợi thế cho người đúng hạn. Còn mức 0 điểm khiến sinh viên bỏ luôn bài, mất cơ hội học.\"\n> **Kết quả:** luận đề được làm rõ hơn: trừ điểm theo ngày, tối đa 5 ngày.\n\n## 4. Viết rõ ràng\n\n- Một đoạn, một ý. Câu đầu đoạn nêu ý chính.\n- Câu ngắn. Từ thông dụng thay từ hoa mỹ.\n- Mức chắc chắn khớp với bằng chứng: \"cho thấy\", \"gợi ý\", \"có thể\".\n- Đọc to trước khi nộp. Chỗ nào vấp thì sửa.\n\n## 5. Trích dẫn và trung thực\n\nPhải ghi nguồn khi dùng **số liệu, câu chữ, ý tưởng** của người khác, kể cả khi đã diễn đạt lại. Diễn đạt lại là hiểu rồi viết bằng câu của mình, không phải thay vài từ. Trích dẫn cắt xén làm đổi ý tác giả cũng là gian dối.\n\nTheo kiểu APA, trong bài ghi (Nguyễn, 2024), cuối bài ghi đầy đủ tác giả, năm, tên bài, nơi xuất bản. Nếu được phép dùng AI, hãy ghi rõ đã dùng ở bước nào và tự kiểm tra mọi nguồn mà AI đưa ra.\n\n> [!WARNING] Lỗi hay gặp khi đi thi và làm bài\n> **Nhầm hợp lệ với đúng sự thật.** Lập luận có tiền đề sai vẫn có thể hợp lệ. Chỉ khi tiền đề đúng nữa mới là vững chắc.\n> **Khẳng định hậu kiện.** \"Nếu P thì Q\" không cho phép suy từ Q ra P.\n> **Phản đề hình nộm.** Nêu ý kiến yếu của phe đối lập rồi bác bỏ dễ dàng không được điểm phần này.\n\n## Tự kiểm tra cuối chương\n\n\"Giáo dục rất quan trọng đối với xã hội\" có phải luận đề tốt không? Sửa lại.\n\n*Đáp án: không, vì không ai phản đối. Có thể sửa: \"Trường nên thay một phần ba bài thi trắc nghiệm bằng bài viết, vì bài viết đo được khả năng lập luận.\"*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [A Concise Introduction to Logic](https://open.umn.edu/opentextbooks/textbooks/a-concise-introduction-to-logic), Craig DeLancey.\n- [Introduction to Logic and Critical Thinking](https://open.umn.edu/opentextbooks/textbooks/introduction-to-logic-and-critical-thinking).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i04_fc",
      "moduleId": "crt_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Diễn dịch, Quy nạp & Quy luật Logic (6 thẻ)",
      "summary": "Khắc sâu Valid vs Sound, Strong vs Cogent, Modus Ponens/Tollens và 4 Quy luật tư duy.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "crt_fc04_1",
            "front": "Điều kiện để một lập luận Diễn dịch được gọi là Vững chắc (Sound)?",
            "back": "Thỏa mãn ĐỒNG THỜI 2 điều kiện: (1) Cấu trúc Hợp lệ (Valid) VÀ (2) Tất cả các tiền đề đều đúng sự thật."
          },
          {
            "id": "crt_fc04_2",
            "front": "Khác biệt giữa Lập luận Quy nạp Mạnh (Strong) và Thuyết phục (Cogent)?",
            "back": "Strong = nếu tiền đề đúng thì kết luận có xác suất đúng cao; Cogent = vừa Strong vừa có tất cả tiền đề đúng sự thật."
          },
          {
            "id": "crt_fc04_3",
            "front": "Quy tắc Modus Ponens có dạng logic nào?",
            "back": "Nếu P → Q; mà P đúng; suy ra Q đúng (Khẳng định tiền kiện)."
          },
          {
            "id": "crt_fc04_4",
            "front": "Quy tắc Modus Tollens có dạng logic nào?",
            "back": "Nếu P → Q; mà Q sai (¬Q); suy ra P sai (¬P) (Phủ định hậu kiện)."
          },
          {
            "id": "crt_fc04_5",
            "front": "Quy luật Đồng nhất (Law of Identity) yêu cầu điều gì khi tranh luận?",
            "back": "Mọi khái niệm/thuật ngữ phải giữ nguyên một nghĩa thống nhất xuyên suốt lập luận, không được đánh tráo khái niệm."
          },
          {
            "id": "crt_fc04_6",
            "front": "Tại sao bài luận phản biện tốt luôn cần đoạn Phản đề & Bác bỏ (Counterargument & Rebuttal)?",
            "back": "Chứng tỏ người viết đã nhìn vấn đề đa chiều, công bằng và đủ khả năng giải đáp các nghi vấn mạnh nhất từ phe đối lập."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i04_quiz",
      "moduleId": "crt_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Diễn dịch, Quy nạp & Quy luật Tư duy (8 câu • 14 phút)",
      "summary": "Kiểm tra phân biệt Valid/Sound, Modus Ponens/Tollens, 4 quy luật logic và viết bài luận phản biện.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "crt_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Xét lập luận: *\"Nếu đơn hàng vượt 500k thì được miễn phí giao hàng ($P \\to Q$). Đơn hàng của Nam không được miễn phí giao hàng ($\\neg Q$). Vậy đơn hàng của Nam không vượt 500k ($\\neg P$).\"* Đây là quy tắc suy luận nào?",
            "options": [
              {
                "id": "d",
                "text": "Lập luận quy nạp yếu"
              },
              {
                "id": "a",
                "text": "Modus Ponens"
              },
              {
                "id": "b",
                "text": "Modus Tollens (Phủ định hậu kiện — hợp lệ)"
              },
              {
                "id": "c",
                "text": "Ngụy biện khẳng định hậu kiện"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Từ $P \\to Q$ và $\\neg Q$ suy ra $\\neg P$ chính là quy tắc suy luận diễn dịch hợp lệ Modus Tollens.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "crt_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Một lập luận diễn dịch có cấu trúc đúng (Valid) nhưng chứa một tiền đề sai sự thật thì được đánh giá là gì?",
            "options": [
              {
                "id": "c",
                "text": "Quy nạp thuyết phục (Cogent)"
              },
              {
                "id": "b",
                "text": "Hợp lệ (Valid) nhưng KHÔNG vững chắc (Unsound)"
              },
              {
                "id": "d",
                "text": "Không thể phân loại"
              },
              {
                "id": "a",
                "text": "Vừa hợp lệ (Valid), vừa vững chắc (Sound)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Sound đòi hỏi vừa Valid vừa đúng tất cả tiền đề. Sai tiền đề → Valid nhưng Unsound.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "crt_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát ngẫu nhiên 1.000 sinh viên TP.HCM cho thấy 82% ưu tiên thanh toán không tiền mặt, từ đó dự báo phần lớn sinh viên TP.HCM thích thanh toán số. Đây là loại lập luận nào?",
            "options": [
              {
                "id": "b",
                "text": "Lập luận Quy nạp mạnh (Strong Inductive Argument)"
              },
              {
                "id": "c",
                "text": "Lập luận vòng tròn"
              },
              {
                "id": "d",
                "text": "Ngụy biện công kích cá nhân"
              },
              {
                "id": "a",
                "text": "Lập luận Diễn dịch tuyệt đối"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Suy rộng từ mẫu ngẫu nhiên lớn (1.000 người) ra tổng thể mang tính xác suất cao → Quy nạp mạnh.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "crt_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Hành vi dùng từ *\"tự do\"* ở tiền đề theo nghĩa *\"tự do học thuật\"* nhưng ở kết luận lại hiểu theo nghĩa *\"không cần tuân thủ nội quy\"* vi phạm quy luật tư duy nào?",
            "options": [
              {
                "id": "b",
                "text": "Quy luật Bài trung"
              },
              {
                "id": "d",
                "text": "Nguyên lý Thấu cảm"
              },
              {
                "id": "c",
                "text": "Quy tắc Modus Ponens"
              },
              {
                "id": "a",
                "text": "Quy luật Đồng nhất (Law of Identity)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đánh tráo ý nghĩa của cùng một từ trong lập luận vi phạm trực tiếp Quy luật Đồng nhất.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "crt_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Trong một bài tiểu luận phản biện (Argumentative Essay), phần nào giúp chứng minh người viết có góc nhìn đa chiều và công bằng nhất?",
            "options": [
              {
                "id": "c",
                "text": "Viết mở bài thật dài bằng các câu cảm thán"
              },
              {
                "id": "a",
                "text": "Chỉ trình bày các lý lẽ ủng hộ phe mình và lờ đi ý kiến trái chiều"
              },
              {
                "id": "b",
                "text": "Trình bày trung thực luận điểm phản đề mạnh nhất (Counterargument) rồi bác bỏ thuyết phục (Rebuttal)"
              },
              {
                "id": "d",
                "text": "Sao chép ý kiến trên mạng xã hội không ghi nguồn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nêu phản đề trung thực và bác bỏ bằng bằng chứng cho thấy chiều sâu và tính khách quan của tư duy phản biện.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "crt_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Quy luật Lý do Đầy đủ (Law of Sufficient Reason) trong tư duy logic nhấn mạnh điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Mọi khẳng định khoa học đều cần có cơ sở, bằng chứng đầy đủ mới được chấp nhận là chân thực"
              },
              {
                "id": "c",
                "text": "Mọi vấn đề đều chỉ có 2 mặt đúng hoặc sai"
              },
              {
                "id": "d",
                "text": "Tiền đề càng nhiều chữ thì lập luận càng đúng"
              },
              {
                "id": "b",
                "text": "Chỉ cần cảm thấy hợp lý là đủ kết luận"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quy luật Lý do Đầy đủ yêu cầu mọi mệnh đề khẳng định phải được nâng đỡ bởi lý lẽ và chứng cứ thích đáng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "crt_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát 3.000 thành viên nhóm \"Yêu chạy bộ\" cho thấy 80% tập thể dục hằng ngày. Kết luận nào vừa sức với bằng chứng?",
            "options": [
              {
                "id": "d",
                "text": "Chạy bộ là môn được yêu thích nhất"
              },
              {
                "id": "c",
                "text": "Tham gia nhóm khiến người ta tập thể dục"
              },
              {
                "id": "b",
                "text": "80% người Việt tập thể dục hằng ngày"
              },
              {
                "id": "a",
                "text": "Phần lớn thành viên nhóm này tham gia khảo sát nói rằng họ tập hằng ngày"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mẫu lớn nhưng chỉ gồm người vốn thích chạy bộ, nên không suy rộng ra dân số và cũng không chứng minh quan hệ nhân quả.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "crt_q04_8",
            "type": "SINGLE_CHOICE",
            "content": "Câu nào là luận đề tốt nhất cho bài luận 1.500 từ?",
            "options": [
              {
                "id": "b",
                "text": "Học trực tuyến có ưu điểm và nhược điểm"
              },
              {
                "id": "a",
                "text": "Trường nên bố trí lịch học bù trực tuyến vào buổi tối, vì nhiều sinh viên làm thêm ban ngày"
              },
              {
                "id": "d",
                "text": "Công nghệ sẽ thay đổi hoàn toàn nền giáo dục thế giới"
              },
              {
                "id": "c",
                "text": "Bài viết này bàn về học trực tuyến"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Luận đề tốt có lập trường tranh luận được, phạm vi vừa với bài và nêu lý do. Các câu còn lại quá hiển nhiên, chỉ nêu chủ đề hoặc quá rộng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=dkuNImX8Jdo",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i05_art",
      "moduleId": "crt_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Xác định đúng vấn đề và tìm nguyên nhân gốc",
      "summary": "Phân biệt vấn đề, triệu chứng, nguyên nhân; dùng 5 Whys và sơ đồ xương cá có kiểm chứng.",
      "contentText": "> Câu hỏi của bài: **nhân viên nghỉ việc nhiều, công ty tăng lương, rồi họ vẫn nghỉ. Sai ở đâu?**\n\nHọc xong bài này, bạn viết được phát biểu vấn đề đo được và truy được nguyên nhân gốc bằng bằng chứng *(CLO1, CLO2, CLO3)*.\n\n## 1. Vấn đề là gì?\n\n**Vấn đề** là khoảng cách giữa tình trạng **hiện tại** và tình trạng **mong muốn**, mà cách thu hẹp chưa rõ ràng.\n\n- **Triệu chứng:** thứ ta nhìn thấy, như khách phàn nàn.\n- **Nguyên nhân trực tiếp:** như giao hàng trễ.\n- **Nguyên nhân gốc:** điều mà nếu sửa thì vấn đề **không tái diễn**.\n\n## 2. Viết phát biểu vấn đề\n\nPhát biểu tốt nêu: chuyện gì, ở đâu, khi nào, mức độ, ảnh hưởng. Phát biểu tốt **không** chứa sẵn nguyên nhân hay giải pháp.\n\n> [!EXAMPLE] Ví dụ 1: Sửa phát biểu vấn đề\n> **Bản đầu:** \"Nhân viên lười nên cần lắp camera.\"\n> **Lỗi:** gài sẵn nguyên nhân (lười) và giải pháp (camera), không đo được.\n> **Hỏi thêm:** thấy điều gì mà bảo là lười? \"Đơn hàng xử lý chậm.\"\n> **Bản sửa:** \"Từ tháng 9 đến tháng 11, thời gian xử lý đơn ở kho Bình Tân tăng từ 6 lên 14 giờ, làm tỷ lệ hủy đơn tăng từ 3% lên 8%. Mục tiêu là đưa về dưới 8 giờ trong hai tháng.\"\n> **Khác biệt:** bản sửa mở ra nhiều hướng tìm hiểu, từ nhân sự, phần mềm đến cách xếp hàng.\n\n## 3. Kỹ thuật 5 Whys\n\nHỏi \"vì sao\" nhiều lần để đi từ triệu chứng đến gốc. Con số 5 chỉ là gợi ý. Dừng lại khi đến nguyên nhân **ta có thể tác động** và nếu sửa thì vấn đề không trở lại.\n\nBa quy tắc:\n\n- **Mỗi câu trả lời phải kiểm chứng được**, không đoán.\n- **Hỏi về quy trình, không đổ lỗi cho người.** \"Vì An bất cẩn\" thường là nơi dừng quá sớm.\n- **Kiểm tra ngược:** đọc từ dưới lên bằng \"cho nên\", xem có hợp lý không.\n\n> [!EXAMPLE] Ví dụ 2: Vì sao nhân viên vẫn nghỉ sau khi tăng lương?\n> **Triệu chứng:** 12 trên 40 nhân viên cửa hàng nghỉ trong 6 tháng.\n> **Vì sao nghỉ?** Phỏng vấn 10 người: 7 người nói lịch làm báo quá trễ. Chỉ 2 người nói về lương.\n> **Vì sao lịch báo trễ?** Quản lý xếp lịch vào tối Chủ nhật cho tuần bắt đầu thứ Hai.\n> **Vì sao đợi đến Chủ nhật?** Quản lý phải chờ số liệu bán hàng của tuần.\n> **Vì sao phải chờ?** Chưa có cách dự báo lượng khách trước hai tuần.\n> **Gốc vấn đề:** thiếu quy trình dự báo và xếp lịch sớm.\n> **Tăng lương chữa sai nguyên nhân.** Giải pháp là công bố lịch trước 10 ngày, cho đổi ca qua nhóm chung.\n\n## 4. Sơ đồ xương cá\n\n5 Whys đi theo **một** đường. Khi vấn đề có nhiều nguyên nhân, dùng **sơ đồ xương cá**: đầu cá là vấn đề, các xương là nhóm nguyên nhân.\n\n| Nhóm 6M | Ví dụ với kho xử lý chậm |\n| :--- | :--- |\n| Con người | Nhân viên mới chưa được đào tạo |\n| Phương pháp | Lấy hàng từng đơn một |\n| Máy móc | Máy in nhãn hay kẹt |\n| Nguyên liệu | Thùng thiếu cỡ nhỏ |\n| Đo lường | Không ghi giờ bắt đầu |\n| Môi trường | Lối đi hẹp, thiếu sáng |\n\nSơ đồ chỉ cho ra danh sách **nghi ngờ**. Bước tiếp theo là thu thập số liệu để biết nguyên nhân nào đóng góp nhiều nhất. Thường một vài nguyên nhân gây ra phần lớn vấn đề, gọi là **nguyên lý Pareto**.\n\n## Tự kiểm tra trước khi sang bài sau\n\n\"Vấn đề là chúng ta thiếu một ứng dụng di động.\" Phát biểu này sai ở đâu?\n\n*Đáp án: đó là một giải pháp. Hãy hỏi: thiếu ứng dụng thì khách gặp khó khăn gì, ở mức độ nào?*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i05_art2",
      "moduleId": "crt_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Tạo phương án, chọn và thử nghiệm",
      "summary": "Đi hết quy trình sáu bước với sáu chiếc mũ, ma trận quyết định, pre-mortem và chạy thử.",
      "contentText": "> Câu hỏi của bài: **cả nhóm đồng ý ngay với ý tưởng đầu tiên. Nên mừng hay nên lo?**\n\nHọc xong bài này, bạn dẫn dắt được một nhóm từ vấn đề đến quyết định có kiểm chứng *(CLO3, CLO4, CLO5)*.\n\n## 1. Quy trình sáu bước\n\n1. Xác định vấn đề.\n2. Tìm nguyên nhân gốc.\n3. Tạo nhiều phương án.\n4. Đánh giá, lựa chọn.\n5. Thử nghiệm, triển khai.\n6. Đánh giá, rút kinh nghiệm.\n\nĐây là vòng lặp. Bước 6 thường đưa ta về bước 1 với hiểu biết tốt hơn.\n\n## 2. Tạo phương án\n\nTách **nghĩ ra** và **phán xét** thành hai giai đoạn. Để tránh cả nhóm chạy theo người nói đầu tiên, hãy cho mỗi người **viết riêng** trong 5 phút rồi mới chia sẻ.\n\n**Sáu chiếc mũ tư duy** của Edward de Bono giúp cả nhóm cùng nhìn một hướng tại một thời điểm: **trắng** là dữ liệu, **đỏ** là cảm xúc, **đen** là rủi ro, **vàng** là lợi ích, **xanh lá** là ý tưởng mới, **xanh dương** là điều phối. Điểm hay nhất là người đề xuất ý tưởng cũng phải đội mũ đen, và người hay chê cũng phải đội mũ vàng.\n\nTrả lời câu hỏi đầu bài: **nên lo**. Đồng thuận quá nhanh có thể là **tư duy nhóm**, khi mọi người ngại nói khác. Hãy phân công một người chuyên phản biện, và để trưởng nhóm nói sau cùng.\n\n## 3. Ma trận quyết định\n\n> [!EXAMPLE] Ví dụ 1: Chọn cách giảm thời gian xử lý đơn\n> **Tiêu chí và trọng số:** hiệu quả 0,4; chi phí 0,3; thời gian triển khai 0,2; rủi ro 0,1. Điểm từ 1 đến 5, điểm cao là tốt.\n> **A, thuê thêm người** (3, 2, 4, 4): $1{,}2 + 0{,}6 + 0{,}8 + 0{,}4 = 3{,}0$.\n> **B, gom đơn cùng sản phẩm** (4, 5, 4, 3): $1{,}6 + 1{,}5 + 0{,}8 + 0{,}3 = 4{,}2$.\n> **C, mua phần mềm quản lý kho** (5, 2, 2, 2): $2{,}0 + 0{,}6 + 0{,}4 + 0{,}2 = 3{,}2$.\n> **Kết quả:** B dẫn đầu.\n> **Thử độ nhạy:** nếu hiệu quả nặng 0,6, chi phí 0,1, còn lại giữ nguyên thì B được 4,0 và C được 3,8. B vẫn đứng đầu, quyết định khá vững.\n> **Đừng gian lận với chính mình:** chốt trọng số **trước** khi chấm điểm.\n\n## 4. Pre-mortem\n\nTưởng tượng 6 tháng sau, dự án đã **thất bại hoàn toàn**. Mỗi người viết ra lý do. Cách này cho phép mọi người nói điều lo ngại mà không bị coi là phá đám. Sau đó chọn ba lý do nguy hiểm nhất và lên cách phòng.\n\n## 5. Chạy thử\n\n> [!EXAMPLE] Ví dụ 2: Thử nhỏ trước khi làm lớn\n> **Phương án B** được thử ở một dãy kệ trong hai tuần, dãy còn lại giữ cách cũ.\n> **Chỉ số chính:** thời gian xử lý. **Chỉ số canh chừng:** tỷ lệ đóng sai hàng.\n> **Kết quả:** thời gian giảm từ 14 còn 7,5 giờ. Đóng sai tăng từ 1% lên 3%.\n> **Nếu chỉ nhìn chỉ số chính,** nhóm sẽ mở rộng ngay và nhận thêm khiếu nại.\n> **Điều chỉnh:** thêm bước quét mã trước khi dán thùng. Thời gian lên 8 giờ, đóng sai còn 0,8%.\n> **Quyết định:** mở rộng cả kho. Ghi lại bài học để chi nhánh khác dùng.\n\n> [!TIP] Góc nhìn Việt Nam: giải pháp phải tính đến quyền của người khác\n> Khi giải quyết vấn đề, nhóm thường muốn thu thập thật nhiều dữ liệu, ví dụ quay video nhân viên hay xin danh sách khách hàng. Luật Bảo vệ dữ liệu cá nhân số 91/2025/QH15, hiệu lực từ 01/01/2026, yêu cầu sự đồng ý tự nguyện và rõ mục đích, im lặng không phải là đồng ý.\n> Vì vậy hãy thêm vào ma trận một câu hỏi trước khi chấm điểm: phương án này có hợp pháp và tôn trọng người liên quan không? Nếu không thì loại ngay.\n> Nguồn: [Thư viện Pháp luật, Luật 91/2025/QH15](https://thuvienphapluat.vn/van-ban/Bo-may-hanh-chinh/Luat-Bao-ve-du-lieu-ca-nhan-2025-so-91-2025-QH15-625628.aspx).\n\n## Tự kiểm tra trước khi sang bài sau\n\nNhóm chấm điểm xong, thấy phương án mình thích đứng thứ hai, liền đổi trọng số để nó lên đầu. Sai ở đâu?\n\n*Đáp án: đây là thiên kiến xác nhận. Trọng số phải phản ánh mục tiêu và được chốt trước. Nếu thấy trọng số thật sự sai, phải nêu lý do độc lập với kết quả.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i05_art3",
      "moduleId": "crt_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.3: Tư duy phản biện trong học tập và nghiên cứu",
      "summary": "Đọc tài liệu có phản biện, tổng hợp nguồn, dùng AI trung thực và chuẩn bị tiểu luận cuối kỳ.",
      "contentText": "> Câu hỏi của bài: **hai nghiên cứu đáng tin cậy cho kết quả trái ngược nhau. Bạn tin bên nào?**\n\nHọc xong bài này, bạn đọc được tài liệu theo ba lượt, so sánh được nguồn trái chiều và chuẩn bị được tiểu luận cuối kỳ *(CLO1, CLO2, CLO4, CLO5)*.\n\n## 1. Đọc theo ba lượt\n\n1. **Lượt 1, năm phút:** tựa đề, tóm tắt, tiêu đề mục, kết luận. Bài có đáng đọc kỹ không?\n2. **Lượt 2:** tìm câu hỏi, luận điểm chính, bằng chứng.\n3. **Lượt 3:** phản biện. Giả định gì, hạn chế gì, áp dụng cho ai?\n\nGhi chú theo bảng ba cột: **tác giả nói gì**, **dựa vào đâu**, **mình nghĩ gì**. Cột thứ ba phân biệt ghi chú với chép lại.\n\n> [!EXAMPLE] Ví dụ 1: Ghi chú phản biện một bài nghiên cứu\n> **Tác giả nói:** sinh viên ghi chép bằng tay nhớ bài tốt hơn ghi bằng máy tính.\n> **Dựa vào:** thí nghiệm với 65 sinh viên, kiểm tra sau 30 phút.\n> **Mình nghĩ:** kiểm tra sau 30 phút có nói được gì về kỳ thi sau 2 tháng? Môn học là gì? Người quen dùng máy tính có khác không?\n> **Dùng trong bài thế nào:** \"Một thí nghiệm nhỏ cho thấy lợi thế của ghi tay trong ngắn hạn\", không viết \"khoa học đã chứng minh ghi tay tốt hơn\".\n> **Lưu ý:** đây là ví dụ giả định để luyện cách ghi chú.\n\n## 2. Khi các nguồn trái ngược\n\nĐừng chọn bên mình thích. Hãy hỏi vì sao khác:\n\n- **Khác đối tượng:** sinh viên năm nhất và người đi làm.\n- **Khác cách đo:** tự báo cáo và đo thực tế.\n- **Khác thời gian, bối cảnh.**\n- **Khác chất lượng:** cỡ mẫu, nhóm đối chứng.\n- **Khác lợi ích:** ai tài trợ?\n\nCâu trả lời cho câu hỏi đầu bài thường là: **cả hai có thể đúng trong điều kiện khác nhau**. Tìm ra điều kiện đó chính là phần thú vị nhất của bài viết, và cũng là nơi **khoảng trống nghiên cứu** xuất hiện.\n\n> [!EXAMPLE] Ví dụ 2: Đặt hai nguồn cạnh nhau\n> **Nguồn 1:** làm thêm khiến điểm giảm. Mẫu gồm sinh viên làm trên 25 giờ mỗi tuần.\n> **Nguồn 2:** làm thêm không ảnh hưởng đến điểm. Mẫu gồm sinh viên làm dưới 15 giờ, đa số trong trường.\n> **Tổng hợp yếu:** \"Có người nói giảm, có người nói không.\"\n> **Tổng hợp tốt:** \"Ảnh hưởng có thể phụ thuộc vào số giờ và nơi làm. Dưới 15 giờ chưa thấy tác động rõ, trên 25 giờ thì điểm thấp hơn.\"\n> **Câu hỏi mới:** mức 15 đến 25 giờ thì sao? Đây là một đề tài khả thi.\n\n## 3. Các tầng của bằng chứng\n\nKinh nghiệm cá nhân gợi ý câu hỏi. Khảo sát cho biết mức độ phổ biến. Thí nghiệm có nhóm đối chứng cho biết quan hệ nhân quả. Tổng quan nhiều nghiên cứu cho bức tranh đáng tin nhất. Hãy chọn loại bằng chứng **phù hợp với câu hỏi**. Muốn hiểu cảm nhận của người trong cuộc, phỏng vấn sâu lại tốt hơn thí nghiệm.\n\n## 4. AI và liêm chính học thuật\n\nNên dùng AI để gợi câu hỏi phản biện, chỉ ra chỗ khó hiểu, tập tranh luận. Không nên để AI viết thay, vì bạn mất đúng phần rèn luyện quan trọng nhất. AI có thể bịa tài liệu, nên hãy mở từng nguồn trước khi trích.\n\nMột bài tập hay: yêu cầu AI đóng vai người phản đối luận đề của bạn, rồi bạn **tự viết** phần bác bỏ.\n\n## 5. Chuẩn bị tiểu luận cuối kỳ\n\nDanh sách kiểm tra:\n\n1. Phát biểu vấn đề đo được, không gài giải pháp.\n2. Nguyên nhân gốc có số liệu, không chỉ suy đoán.\n3. Luận đề tranh luận được.\n4. Mỗi đoạn đủ luận điểm, bằng chứng, lý giải.\n5. Có phản đề mạnh và phần trả lời.\n6. Ma trận chốt trọng số trước, có pre-mortem.\n7. Mọi nguồn đã mở và kiểm tra.\n8. Ghi rõ phần việc của từng thành viên và cách dùng AI.\n\n> [!WARNING] Lỗi hay gặp khi làm bài\n> **Nhảy đến giải pháp** khi chưa có bằng chứng về nguyên nhân.\n> **5 Whys dừng ở \"do ý thức kém\".** Hãy hỏi tiếp quy trình nào cho phép điều đó xảy ra.\n> **Liệt kê nguồn thay vì tổng hợp.** Phải nói các nguồn giống, khác nhau ở đâu.\n\n## Tự kiểm tra cuối chương\n\nBạn tìm được một bài báo hoàn toàn ủng hộ luận đề của mình. Trước khi trích, nên kiểm tra ba điều gì?\n\n*Đáp án: nguồn và lợi ích của tác giả, bằng chứng có đủ và đúng đối tượng không, có nghiên cứu nào cho kết quả ngược lại không.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Stanford Encyclopedia of Philosophy, Critical Thinking](https://plato.stanford.edu/entries/critical-thinking/).\n- [LibreTexts Philosophy](https://human.libretexts.org/Bookshelves/Philosophy), kho giáo trình mở về logic và tư duy phản biện.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i05_fc",
      "moduleId": "crt_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Giải quyết Vấn đề & Ứng dụng (6 thẻ)",
      "summary": "Ghi nhớ 5 Whys, Sơ đồ Xương cá 6M, 6 Chiếc mũ Tư duy, Pre-mortem và Ma trận Quyết định.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "crt_fc05_1",
            "front": "Kỹ thuật 5 Whys dùng để làm gì?",
            "back": "Đặt câu hỏi \"Tại sao?\" liên tiếp khoảng 5 lần để đào sâu từ triệu chứng bề mặt tới nguyên nhân gốc rễ (Root Cause)."
          },
          {
            "id": "crt_fc05_2",
            "front": "Sơ đồ Xương cá (Fishbone / Ishikawa) phân nhóm nguyên nhân theo 6M nào?",
            "back": "Man (Con người), Method (Quy trình), Machine (Công nghệ/Máy móc), Material (Nguyên liệu/Đầu vào), Measurement (Đo lường), Mother Nature (Môi trường)."
          },
          {
            "id": "crt_fc05_3",
            "front": "Trong \"6 Chiếc mũ Tư duy\" (De Bono), mũ Trắng và mũ Đen đại diện cho góc nhìn nào?",
            "back": "Mũ Trắng = Dữ liệu, sự thật khách quan; Mũ Đen = Phản biện, cảnh báo rủi ro và điểm yếu."
          },
          {
            "id": "crt_fc05_4",
            "front": "Kỹ thuật Pre-mortem (Phân tích trước thất bại) hoạt động như thế nào?",
            "back": "Giả định rằng dự án đã thất bại sau 6 tháng, sau đó yêu cầu cả nhóm liệt kê mọi nguyên nhân có thể gây thất bại để phòng ngừa ngay từ đầu."
          },
          {
            "id": "crt_fc05_5",
            "front": "Ma trận Quyết định có trọng số (Weighted Decision Matrix) giúp ích gì?",
            "back": "Chấm điểm khách quan nhiều phương án giải pháp dựa trên các tiêu chí quan trọng (Chi phí, Hiệu quả, Rủi ro...) có gắn trọng số %."
          },
          {
            "id": "crt_fc05_6",
            "front": "Đọc phản biện (Critical Reading) khác gì đọc thụ động?",
            "back": "Luôn đánh giá luận điểm, kiểm tra bằng chứng/nguồn gốc, phát hiện giả định ẩn và ghi nhận câu hỏi phản biện thay vì tin nguyên văn."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i05_quiz",
      "moduleId": "crt_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Giải quyết vấn đề & đọc phản biện (6 câu • 10 phút)",
      "summary": "Kiểm tra xác định vấn đề, nguyên nhân gốc, ma trận quyết định và đọc tài liệu.",
      "contentText": "",
      "config": {
        "questions": [
          {
            "id": "crt_q05_1",
            "type": "SINGLE_CHOICE",
            "content": "Vấn đề được hiểu đúng nhất là:",
            "options": [
              {
                "id": "c",
                "text": "Bất kỳ điều gì làm ta khó chịu"
              },
              {
                "id": "b",
                "text": "Lỗi do một người cụ thể gây ra"
              },
              {
                "id": "d",
                "text": "Giải pháp mà ta chưa có tiền thực hiện"
              },
              {
                "id": "a",
                "text": "Khoảng cách giữa tình trạng hiện tại và tình trạng mong muốn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vấn đề là khoảng cách cần thu hẹp mà cách làm chưa rõ. Đổ lỗi hoặc coi giải pháp là vấn đề sẽ khiến ta tìm sai hướng.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "crt_q05_2",
            "type": "SINGLE_CHOICE",
            "content": "Phát biểu vấn đề nào tốt nhất?",
            "options": [
              {
                "id": "a",
                "text": "Thời gian chờ ở quầy tăng từ 5 lên 12 phút trong tháng 11, làm 15% khách bỏ về"
              },
              {
                "id": "c",
                "text": "Cần mua thêm máy tính tiền"
              },
              {
                "id": "d",
                "text": "Khách hàng ngày càng thiếu kiên nhẫn"
              },
              {
                "id": "b",
                "text": "Nhân viên quầy quá chậm chạp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phát biểu tốt nêu hiện tượng, mức độ, thời gian và ảnh hưởng, không gài sẵn nguyên nhân hay giải pháp.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "crt_q05_3",
            "type": "SINGLE_CHOICE",
            "content": "Phương án A được điểm (hiệu quả 4, chi phí 2), phương án B được (3, 5). Trọng số hiệu quả 0,6, chi phí 0,4. Kết luận nào đúng?",
            "options": [
              {
                "id": "d",
                "text": "Hai phương án bằng điểm nhau"
              },
              {
                "id": "c",
                "text": "A được 3,8 điểm, cao hơn B được 3,2 điểm"
              },
              {
                "id": "a",
                "text": "B được 3,8 điểm, cao hơn A được 3,2 điểm"
              },
              {
                "id": "b",
                "text": "A được 6 điểm, thấp hơn B được 8 điểm nên chọn A"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "A = 4 × 0,6 + 2 × 0,4 = 3,2. B = 3 × 0,6 + 5 × 0,4 = 3,8. Cần nhân trọng số rồi mới cộng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "crt_q05_4",
            "type": "SINGLE_CHOICE",
            "content": "Hỏi \"vì sao\" ba lần, nhóm dừng ở câu \"vì An bất cẩn\". Bước tiếp theo nên là:",
            "options": [
              {
                "id": "b",
                "text": "Kết luận và kỷ luật An"
              },
              {
                "id": "a",
                "text": "Hỏi tiếp quy trình nào đã cho phép một sơ suất như vậy gây ra lỗi"
              },
              {
                "id": "d",
                "text": "Chuyển sang bàn vấn đề khác"
              },
              {
                "id": "c",
                "text": "Bỏ kỹ thuật này vì không hiệu quả"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dừng ở lỗi cá nhân thường không ngăn được tái diễn. Nguyên nhân gốc hay nằm ở quy trình, công cụ hoặc đào tạo.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "crt_q05_5",
            "type": "SINGLE_CHOICE",
            "content": "Khi hai nghiên cứu cho kết quả trái ngược, cách trình bày nào tốt nhất trong tiểu luận?",
            "options": [
              {
                "id": "b",
                "text": "Chỉ nêu nghiên cứu ủng hộ luận đề của mình"
              },
              {
                "id": "c",
                "text": "Kết luận rằng khoa học không đáng tin"
              },
              {
                "id": "d",
                "text": "Lấy trung bình hai kết quả"
              },
              {
                "id": "a",
                "text": "So sánh đối tượng, cách đo, bối cảnh để giải thích vì sao kết quả khác nhau"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tổng hợp tốt là tìm điều kiện khiến kết quả khác nhau. Giấu nguồn trái chiều là thiếu trung thực.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "crt_q05_6",
            "type": "SINGLE_CHOICE",
            "content": "AI gợi ý ba tài liệu rất hợp với bài của bạn, nhưng bạn không tìm thấy tài liệu thứ ba ở đâu cả. Bạn nên:",
            "options": [
              {
                "id": "a",
                "text": "Bỏ tài liệu đó và chỉ trích những nguồn đã mở đọc"
              },
              {
                "id": "c",
                "text": "Ghi nguồn là \"AI cung cấp\" rồi giữ nguyên thông tin"
              },
              {
                "id": "b",
                "text": "Vẫn trích vì hai tài liệu kia có thật"
              },
              {
                "id": "d",
                "text": "Đổi năm xuất bản cho hợp lý hơn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "AI có thể tạo ra tài liệu không tồn tại. Chỉ được trích nguồn mình đã kiểm tra, vì người viết chịu trách nhiệm về bài.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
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
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i05_assign",
      "moduleId": "crt_m05",
      "itemType": "ASSIGNMENT",
      "title": "Tiểu luận Nhóm Cuối kỳ (50%): Phân tích & Giải quyết Vấn đề bằng Tư duy Phản biện",
      "summary": "Nộp link Tiểu luận hoàn chỉnh áp dụng trọn bộ công cụ Tư duy Phản biện (chấm theo đúng Rubric Tiểu luận 5 tiêu chí của Đề cương 078515).",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung và lập luận phải do bạn viết. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu Tiểu luận Nhóm Cuối kỳ (50% Tổng điểm • Đóng góp CLO1, CLO2, CLO3, CLO4, CLO5)\nHoàn thiện bài **Tiểu luận Phản biện & Giải quyết Vấn đề** (1.500–2.500 từ) cho tình huống thực tiễn nhóm đã chọn:\n- **Cấu trúc bắt buộc**:\n  1. **Mở đầu**: Bối cảnh, phát biểu rõ vấn đề (*Problem Statement*) và Luận điểm trung tâm (*Thesis*).\n  2. **Phân tích nguyên nhân gốc rễ**: Trình bày kết quả phân tích bằng **5 Whys** hoặc **Sơ đồ Xương cá (Fishbone)** kèm số liệu trích dẫn đáng tin cậy.\n  3. **Tranh biện đa chiều**: Nêu ít nhất 2–3 luận điểm ủng hộ (cấu trúc **C–E–R**) + 1 đoạn **Phản đề mạnh nhất (*Steel Man*) & Bác bỏ**, đảm bảo không mắc lỗi ngụy biện.\n  4. **Đề xuất giải pháp & Ma trận đánh giá**: So sánh ít nhất 2–3 phương án giải pháp bằng Ma trận tiêu chí và kế hoạch phòng ngừa rủi ro (*Pre-mortem*).\n  5. **Kết luận & Tài liệu tham khảo**: Trích dẫn trung thực, trình bày sạch đẹp.\n- **Hình thức nộp**: Dán link Google Docs / PDF (chế độ công khai xem).",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Cấu trúc hợp lý (Cân đối các phần Mở bài – Phân tích – Phản biện – Giải pháp – Kết luận)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Bố cục mạch lạc, chuyển ý mượt mà."
          },
          {
            "criterion": "Các nội dung thành phần (Đầy đủ 5 Whys/Fishbone, C–E–R, Phản đề, Ma trận giải pháp)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Đầy đủ các thành phần kỹ thuật tư duy phản biện theo yêu cầu."
          },
          {
            "criterion": "Lập luận (Chặt chẽ, logic, không mắc ngụy biện, có bằng chứng tin cậy)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Lập luận sắc bén, liên kết logic vững chắc giữa tiền đề và kết luận."
          },
          {
            "criterion": "Kết luận & Giải pháp (Phù hợp, khả thi, có đánh giá rủi ro)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Kết luận nhất quán và giải pháp có tính ứng dụng thực tiễn cao."
          },
          {
            "criterion": "Format (Định dạng nhất quán, không lỗi chính tả, trích dẫn trung thực)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Trình bày chuyên nghiệp, tuân thủ đạo đức học thuật."
          }
        ]
      },
      "estimatedMinutes": 75,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_critical_078515",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T02:46:14.830Z",
      "updatedAt": "2026-12-24T02:46:14.830Z",
      "id": "crt_i05_final_quiz",
      "moduleId": "crt_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (15 câu bao phủ 5 Chương • 20 phút)",
      "summary": "Phòng thi tính giờ tổng hợp kiến thức toàn khóa Tư duy Phản biện 078515 (CLO1–CLO5).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "crt_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Đặc điểm cốt lõi phân biệt người có Tư duy Phản biện với người hay tranh cãi cảm tính là gì?",
            "options": [
              {
                "id": "c",
                "text": "Chỉ trích nhân thân đối phương để thắng thế"
              },
              {
                "id": "b",
                "text": "Đánh giá lập luận dựa trên bằng chứng, logic, tính đa chiều và sẵn sàng tự phản biện"
              },
              {
                "id": "a",
                "text": "Luôn bảo vệ ý kiến cá nhân bằng mọi giá"
              },
              {
                "id": "d",
                "text": "Tin theo ý kiến của số đông trên mạng xã hội"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tư duy phản biện dựa trên bằng chứng khách quan, logic và tinh thần cầu thị tự phản biện.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "crt_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong Tư duy Thiết kế (Design Thinking), bước **Empathize** (Thấu cảm) giúp ích điều gì?",
            "options": [
              {
                "id": "c",
                "text": "Cắt giảm toàn bộ chi phí marketing"
              },
              {
                "id": "d",
                "text": "Bỏ qua bước thử nghiệm mẫu thử"
              },
              {
                "id": "a",
                "text": "Hiểu sâu nhu cầu, hành vi và nỗi đau thực sự của người dùng trước khi định nghĩa vấn đề"
              },
              {
                "id": "b",
                "text": "Lập trình ngay sản phẩm hoàn chỉnh"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thấu cảm giúp đặt con người vào trung tâm để xác định đúng vấn đề cần giải quyết.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "crt_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Từ nối nào sau đây thường là dấu hiệu nhận biết **Kết luận** của một lập luận?",
            "options": [
              {
                "id": "b",
                "text": "Căn cứ vào"
              },
              {
                "id": "d",
                "text": "Xét thấy"
              },
              {
                "id": "a",
                "text": "Bởi vì"
              },
              {
                "id": "c",
                "text": "Do đó / Suy ra"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "\"Do đó\", \"Vì vậy\", \"Suy ra\" là các từ chỉ dấu Kết luận (Conclusion indicators).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "crt_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Lập luận: *\"Vì sản phẩm này có giá rất cao nên chất lượng chắc chắn tốt nhất thị trường\"* đang dựa trên **giả định ẩn** nào?",
            "options": [
              {
                "id": "d",
                "text": "Sản phẩm được quảng cáo trên TV"
              },
              {
                "id": "c",
                "text": "Thị trường có nhiều đối thủ cạnh tranh"
              },
              {
                "id": "a",
                "text": "Giá cả luôn tỷ lệ thuận tuyệt đối với chất lượng"
              },
              {
                "id": "b",
                "text": "Người tiêu dùng thích mua hàng rẻ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lập luận ngầm giả định \"cứ giá cao nhất thì chất lượng tốt nhất\" — một giả định không phải lúc nào cũng đúng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "crt_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Câu nói *\"Nếu cho phép sinh viên dùng laptop trong lớp, các em sẽ chỉ chơi game, dẫn đến rớt môn hàng loạt và trường mất uy tín\"* mắc lỗi ngụy biện nào?",
            "options": [
              {
                "id": "a",
                "text": "Dốc trơn trượt (Slippery Slope)"
              },
              {
                "id": "c",
                "text": "Lập luận vòng tròn"
              },
              {
                "id": "d",
                "text": "Uyển ngữ"
              },
              {
                "id": "b",
                "text": "Công kích cá nhân (Ad Hominem)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Suy diễn dây chuyền cực đoan tới kết cục thảm họa mà không chứng minh xác suất xảy ra từng bước là Slippery Slope.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "crt_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu nói *\"Mọi người xung quanh tôi đều dùng ví điện tử này nên chắc chắn nó bảo mật nhất\"* mắc lỗi ngụy biện nào?",
            "options": [
              {
                "id": "c",
                "text": "Song đề giả"
              },
              {
                "id": "a",
                "text": "Lợi dụng đám đông (Ad Populum / Bandwagon)"
              },
              {
                "id": "b",
                "text": "Bù nhìn rơm (Straw Man)"
              },
              {
                "id": "d",
                "text": "Nhân quả sai"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lấy độ phổ biến của đám đông để chứng minh tính đúng đắn/an toàn là ngụy biện Ad Populum.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "crt_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Thay cụm từ *\"cắt giảm nhân sự vì thua lỗ\"* bằng *\"tối ưu hóa tinh gọn tổ chức\"* là ví dụ của biện pháp tu từ nào?",
            "options": [
              {
                "id": "d",
                "text": "Modus Tollens"
              },
              {
                "id": "b",
                "text": "Ác ngữ (Dysphemism)"
              },
              {
                "id": "c",
                "text": "Phản ví dụ"
              },
              {
                "id": "a",
                "text": "Uyển ngữ (Euphemism)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Uyển ngữ dùng từ ngữ nhẹ nhàng, tích cực hóa để làm dịu tác động cảm xúc của sự thật khó nghe.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "crt_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Một lập luận diễn dịch được gọi là **Vững chắc (Sound)** khi nào?",
            "options": [
              {
                "id": "c",
                "text": "Có nhiều số liệu thống kê"
              },
              {
                "id": "b",
                "text": "Cấu trúc hợp lệ (Valid) VÀ tất cả các tiền đề đều đúng sự thật"
              },
              {
                "id": "a",
                "text": "Chỉ cần cấu trúc hợp lệ (Valid), không cần quan tâm tiền đề đúng hay sai"
              },
              {
                "id": "d",
                "text": "Được nhiều chuyên gia đồng tình"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Sound = Valid + All true premises.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "crt_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Quy luật **Phi mâu thuẫn (Law of Non-Contradiction)** trong logic khẳng định điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Một mệnh đề không thể vừa đúng vừa sai trong cùng một thời điểm và cùng một mối quan hệ"
              },
              {
                "id": "c",
                "text": "Khái niệm có thể đổi nghĩa linh hoạt trong bài viết"
              },
              {
                "id": "d",
                "text": "Quy nạp luôn chính xác hơn diễn dịch"
              },
              {
                "id": "b",
                "text": "Mọi ý kiến trái chiều đều phải bị loại bỏ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Không thể đồng thời khẳng định cả A và ¬A cùng đúng trong cùng một bối cảnh.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "crt_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Mục tiêu chính của kỹ thuật **5 Whys** trong giải quyết vấn đề là gì?",
            "options": [
              {
                "id": "d",
                "text": "Thay thế hoàn toàn việc thu thập dữ liệu"
              },
              {
                "id": "a",
                "text": "Tìm người để đổ lỗi nhanh nhất"
              },
              {
                "id": "b",
                "text": "Đào sâu vượt qua triệu chứng bề mặt để tìm ra nguyên nhân gốc rễ (Root Cause)"
              },
              {
                "id": "c",
                "text": "Viết tiêu đề quảng cáo thu hút"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "5 Whys giúp truy ngược chuỗi nhân–quả tới nguyên nhân gốc rễ để xử lý triệt để.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "crt_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Trong kỹ thuật **6 Chiếc mũ Tư duy (Edward de Bono)**, khi cả nhóm cùng đội **Mũ Đen**, mọi người tập trung vào điều gì?",
            "options": [
              {
                "id": "b",
                "text": "Phân tích rủi ro, điểm yếu và các trở ngại tiềm ẩn một cách thận trọng"
              },
              {
                "id": "d",
                "text": "Liệt kê số liệu thống kê thuần túy"
              },
              {
                "id": "a",
                "text": "Đưa ra thật nhiều ý tưởng sáng tạo không giới hạn"
              },
              {
                "id": "c",
                "text": "Chia sẻ cảm xúc cá nhân trực giác"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mũ Đen đại diện cho tư duy phản biện thận trọng, soi chiếu rủi ro và lỗ hổng của phương án.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "crt_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Hành vi nào sau đây thể hiện đúng tinh thần **đạo đức học thuật (CLO5)** khi viết bài luận phản biện?",
            "options": [
              {
                "id": "a",
                "text": "Cắt ghép bài viết của người khác và đổi vài từ mà không ghi nguồn"
              },
              {
                "id": "b",
                "text": "Trích dẫn trung thực mọi nguồn dữ liệu, tôn trọng quan điểm đối lập và tự chịu trách nhiệm với lập luận của mình"
              },
              {
                "id": "c",
                "text": "Bịa thêm số liệu khảo sát cho luận điểm thêm thuyết phục"
              },
              {
                "id": "d",
                "text": "Chỉ chọn trích dẫn một nửa câu nói của tác giả để làm sai lệch ý gốc"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đạo đức học thuật yêu cầu sự trung thực, trích dẫn đúng ngữ cảnh và tôn trọng quyền tác giả.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "crt_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Thư viện vắng người. Nhóm A đề nghị mua ghế mới, nhóm B đề nghị phỏng vấn 10 sinh viên trước. Đánh giá nào hợp lý nhất?",
            "options": [
              {
                "id": "b",
                "text": "Nhóm A đúng vì hành động nhanh luôn tốt hơn"
              },
              {
                "id": "c",
                "text": "Hai nhóm như nhau vì đều có ý tốt"
              },
              {
                "id": "a",
                "text": "Nhóm B đúng hướng vì chưa biết nguyên nhân thì chưa chọn được giải pháp"
              },
              {
                "id": "d",
                "text": "Nhóm B sai vì 10 người không đại diện cho toàn trường"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phỏng vấn ít người vẫn hữu ích để khám phá nguyên nhân, sau đó mới đo mức độ phổ biến. Mua ghế là nhảy thẳng đến giải pháp.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "crt_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Bạn viết luận ủng hộ học trực tuyến. Đoạn phản đề nào tốt nhất?",
            "options": [
              {
                "id": "d",
                "text": "\"Học trực tiếp hoàn toàn lỗi thời\""
              },
              {
                "id": "b",
                "text": "\"Những người chống học trực tuyến chỉ ngại công nghệ\""
              },
              {
                "id": "c",
                "text": "\"Có một số ý kiến trái chiều nhưng không đáng kể\""
              },
              {
                "id": "a",
                "text": "\"Học trực tiếp tạo thảo luận tức thời và giúp giảng viên nhận ra người đang gặp khó, điều khó làm qua màn hình\""
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phản đề công bằng nêu lý lẽ mạnh nhất của phía bên kia. Các câu còn lại công kích hoặc xem nhẹ người bất đồng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          },
          {
            "id": "crt_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Số liệu nhóm bạn khảo sát lại trái với luận đề đã viết. Cách xử lý đúng là:",
            "options": [
              {
                "id": "c",
                "text": "Khảo sát tiếp cho đến khi ra kết quả mong muốn"
              },
              {
                "id": "a",
                "text": "Trình bày số liệu thật và điều chỉnh luận đề hoặc giải thích giới hạn"
              },
              {
                "id": "d",
                "text": "Sửa vài phiếu cho phù hợp"
              },
              {
                "id": "b",
                "text": "Bỏ số liệu này ra khỏi bài"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đổi ý theo bằng chứng là cốt lõi của tư duy phản biện. Giấu, chọn lọc hoặc sửa số liệu là vi phạm liêm chính học thuật.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5"
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 6
    }
  ],
  "announcements": [
    {
      "id": "crt_ann_welcome",
      "classId": "public_lms_critical_078515",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Tư duy Phản biện (078515)!",
      "content": "Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.2 (2 Tín chỉ • 5 Chương • Đề cương 078515), tích hợp 5 video YouTube học thuật (TED-Ed, CrashCourse, Wi-Phi, HBR), giáo trình Mở Open Textbook Library & Stanford SEP, 30 Flashcards, 53 câu Quiz tính giờ và 2 Bài tập Rubric. Hãy bắt đầu từ Tổng quan & Chương 1!",
      "isPinned": true,
      "createdAt": "2026-12-24T02:46:14.830Z"
    }
  ]
}
CRITICAL_SEED_JSON;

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
