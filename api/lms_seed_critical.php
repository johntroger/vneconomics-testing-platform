<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & Deep OER v2.0 Upgrader for the Open Free Course:
 * "Tư duy Phản biện (078515)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/criticalThinkingLmsSeed.ts (6 modules, 20 published items).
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
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['crt_i00_otl']);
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
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.1 (Đề cương 078515 • 2 Tín chỉ • 5 Chương). Tích hợp bài giảng định dạng học thuật Rich Markdown, 5 video YouTube chuẩn quốc tế (TED-Ed, CrashCourse, Wireless Philosophy, HBR), giáo trình Mở Open Textbook Library & Stanford SEP, 30 Flashcards, 36 câu Quiz tính giờ và 2 bài tập Rubric.",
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
          "activity": "Video TED-Ed + Đặt câu hỏi, Mind Map, Design Thinking + 6 Flashcards + Quiz C1"
        },
        {
          "week": "Tuần 3 (10g)",
          "topic": "Chương 2: Lý thuyết Lập luận & Đánh giá Lập luận",
          "activity": "Video CrashCourse #2 + Cấu trúc Tiền đề–Kết luận + 6 Flashcards + Quiz C2"
        },
        {
          "week": "Tuần 4–5 (20g)",
          "topic": "Chương 3: Lỗi Lập luận, Ngụy biện & Biện pháp Tu từ",
          "activity": "Video Wi-Phi + 12 lỗi ngụy biện & Tu từ + 6 Flashcards + Quiz C3 + Bài tập Thuyết trình (20%)"
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 4: Chứng minh Lập luận — Diễn dịch, Quy nạp & Viết luận",
          "activity": "Video CrashCourse #3 + Diễn dịch/Quy nạp & 4 Quy luật logic + 6 Flashcards + Quiz C4"
        },
        {
          "week": "Tuần 7–9 (30g)",
          "topic": "Chương 5: Vấn đề, Giải quyết Vấn đề & Ứng dụng Tư duy Phản biện",
          "activity": "Video 5 Whys + Quy trình giải quyết vấn đề + Tiểu luận (50%) + Đề Cuối kỳ (12 câu)"
        }
      ],
      "capstoneScenario": {
        "title": "Hồ sơ Phản biện & Giải quyết một Vấn đề Xã hội / Thương mại Điện tử Đa chiều",
        "description": "Xuyên suốt 5 chương, bạn chọn 1 chủ đề gây tranh cãi thực tiễn trong kinh doanh số hoặc đời sống sinh viên (VD: AI thay thế nhân sự trẻ, Livestream bán hàng giá siêu rẻ, Bảo mật dữ liệu người dùng TMĐT, Học đại học hay khởi nghiệp sớm) để phân tích đa chiều, nhận diện ngụy biện của 2 phe, xây dựng lập luận diễn dịch/quy nạp chặt chẽ và đề xuất giải pháp khả thi.",
        "deliverables": [
          "Slide Thuyết trình phản biện đa chiều & phân tích lỗi ngụy biện (Rubric Thuyết trình — 20%)",
          "Bài Tiểu luận phản biện & giải quyết vấn đề có cấu trúc logic chuẩn mực (Rubric Tiểu luận — 50%)",
          "Đề Ôn tập Tổng hợp Cuối kỳ 12 câu bao phủ 5 chương (≥ 60%)"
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
      "summary": "Phương pháp tự học 100 giờ theo chuẩn Deep OER v2.1 và cấu trúc 5 chương Tư duy Phản biện 078515.",
      "contentText": "> *\"Giáo dục không phải là học thuộc lòng các sự kiện, mà là rèn luyện trí óc để biết cách tư duy.\"* — **Albert Einstein**\n\n## 1. Tổng quan Học phần Tư duy Phản biện (078515 — 2 Tín chỉ)\n- **Quy mô học phần**: 2 Tín chỉ — **100 giờ** (15 giờ lý thuyết + 30 giờ thực hành + 55 giờ tự học trong 9 tuần).\n- **Giáo trình tham khảo chính theo Đề cương**: Roy Van Den Brink-Budgen (Đinh Hồng Phúc dịch, 2020), *Tư duy phản biện dành cho sinh viên* (NXB ĐHQG TP.HCM); Tracy Bowell, Robert Cowan & Gary Kemp (2020), *Critical Thinking: A Concise Guide*; Brooke Noel Moore & Richard Parker (2016), *Critical Thinking*.\n- **Học liệu Mở quốc tế đối chiếu song song**: [Introduction to Logic and Critical Thinking (Open Textbook Library)](https://open.umn.edu/opentextbooks/textbooks/introduction-to-logic-and-critical-thinking), [Stanford Encyclopedia of Philosophy — Critical Thinking](https://plato.stanford.edu/entries/critical-thinking/) và bộ thẻ trực quan [Your Logical Fallacy Is](https://yourlogicalfallacyis.com/).\n\n## 2. Vòng lặp tự học 4 bước ở mỗi chương\n- **Bước 1**: Xem **Video YouTube học thuật** nhúng sẵn đầu mỗi chương và đọc Bài giảng Rich Markdown kèm tình huống thực tế.\n- **Bước 2**: Lật trọn bộ **6 Flashcards** để phản xạ nhanh khi nhận diện cấu trúc lập luận và lỗi ngụy biện.\n- **Bước 3**: Vào **Phòng thi tính giờ** làm Quiz cuối chương (câu sai tự động lưu vào *Sổ câu làm sai*).\n- **Bước 4**: Hoàn thiện **Bài tập Thuyết trình nhóm (20%)** và **Tiểu luận Phản biện (50%)** theo đúng bảng Rubric.\n\n> [!NOTE] Quy chế đánh giá & Chứng nhận\n> - **Trọng số điểm theo Đề cương (`QU_QC98_30-20-50_TL/BTL`)**: Chuyên cần / Quá trình **30%** • Thuyết trình nhóm **20%** • Tiểu luận & Đánh giá cuối kỳ **50%**.\n> - **Điều kiện cấp Chứng nhận (PDF + QR)**: Hoàn thành **≥ 80%** học liệu và điểm tổng kết **≥ 4.0/10**.",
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
      "title": "Bài giảng Chương 1: Giới thiệu & Các phương pháp Tư duy Giải quyết Vấn đề",
      "summary": "Video TED-Ed + Khái niệm Tư duy phản biện, 9 tiêu chuẩn trí tuệ, Đặt câu hỏi Socratic/5W1H, Bản đồ tư duy (Mind Map) và Tư duy thiết kế (Design Thinking).",
      "contentText": "> *\"Tư duy phản biện không phải là chê bai hay cãi lại mọi thứ, mà là nghệ thuật suy nghĩ rõ ràng, khách quan và có bằng chứng trước khi tin hay quyết định.\"* — **Richard Paul & Linda Elder**\n\n## 1. Bản chất & Tiêu chuẩn của Tư duy Phản biện (*Critical Thinking*)\n- **Định nghĩa**: Khả năng phân tích, đánh giá thông tin và lập luận một cách **khách quan, có hệ thống, đa chiều** nhằm đưa ra phán đoán độc lập, tránh bị chi phối bởi cảm tính, đám đông hay định kiến.\n- **6 Tiêu chuẩn trí tuệ cốt lõi (*Universal Intellectual Standards*)**: **Rõ ràng** (*Clarity*), **Chính xác** (*Accuracy*), **Liên quan** (*Relevance*), **Chiều sâu** (*Depth*), **Chiều rộng/Đa chiều** (*Breadth*) và **Công bằng** (*Fairness*).\n- **Tự phản biện (*Self-reflection*)**: Dám đặt câu hỏi ngược lại với chính niềm tin và giả định của bản thân.\n\n## 2. Ba Công cụ Tư duy Bổ trợ Giải quyết Vấn đề\n| Phương pháp | Nguyên lý cốt lõi | Ứng dụng thực tế |\n| :--- | :--- | :--- |\n| **Đặt câu hỏi Socratic & 5W1H** | Liên tục hỏi *Cái gì? Tại sao? Bằng chứng nào? Góc nhìn ngược lại là gì?* | Bóc tách giả định ngầm, kiểm chứng tin tức và đề xuất kinh doanh |\n| **Bản đồ Tư duy** (*Mind Mapping* — Tony Buzan) | Tổ chức ý tưởng dạng nhánh tỏa tròn từ chủ đề trung tâm bằng từ khóa & màu sắc | Động não nhóm (*Brainstorming*), hệ thống hóa bài đọc, lập dàn ý tiểu luận |\n| **Tư duy Thiết kế** (*Design Thinking* — 5 bước) | **Empathize** (Thấu cảm) → **Define** (Xác định) → **Ideate** (Ý tưởng) → **Prototype** (Mẫu thử) → **Test** (Thử nghiệm) | Thiết kế sản phẩm/dịch vụ TMĐT lấy người dùng làm trung tâm |\n\n> [!EXAMPLE] Tình huống Ứng dụng 5W1H & Design Thinking trong Thương mại Điện tử\n> Một cửa hàng thời trang online bị giảm $30\\%$ tỷ lệ chuyển đổi trong tháng qua:\n> - **Phản ứng cảm tính**: *\"Do đối thủ chạy quảng cáo mạnh quá, giảm giá ngay 40%!\"*\n> - **Tư duy phản biện + 5W1H**: Đặt câu hỏi *Khách thoát ở bước nào (Where)? Nhóm sản phẩm nào giảm mạnh nhất (What)? Phản hồi đánh giá 1–2 sao nói gì (Why)?*\n> - **Phát hiện thật**: $68\\%$ khách rời bỏ ở trang thanh toán vì phí giao hàng tăng đột ngột và thiếu bảng quy đổi kích cỡ (*size chart*) — giải pháp là tối ưu bảng size và miễn phí vận chuyển theo ngưỡng đơn thay vì phá giá.\n\n> [!TIP] Góc nhìn Việt Nam & Kỷ nguyên AI\n> Khi AI tạo sinh (*ChatGPT, Gemini*) có thể viết câu trả lời rất trôi chảy nhưng đôi khi vẫn **ảo giác thông tin (*Hallucination*)**, năng lực **đặt câu hỏi sắc bén và kiểm chứng chéo nguồn gốc** chính là lợi thế cạnh tranh lớn nhất của sinh viên đại học. Xem thêm video [The Design Thinking Process (Sprouts)](https://www.youtube.com/watch?v=1ZCwh2vyeEY).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Rất nhiều sinh viên hiểu sai **Tư duy phản biện** là *\"phản đối, bác bỏ ý kiến người khác\"*. Thực chất, nếu lập luận của đối phương có bằng chứng vững chắc và logic chặt chẽ, người có tư duy phản biện sẵn sàng **đồng thuận và điều chỉnh quan điểm của mình**.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Bách khoa học thuật: [Stanford Encyclopedia of Philosophy — Critical Thinking](https://plato.stanford.edu/entries/critical-thinking/).\n- Giáo trình mở: [OpenStax Introduction to Philosophy](https://openstax.org/details/books/introduction-to-philosophy) — *Chapter 2 (Critical Thinking, Research, Reading, and Writing)*.\n- Video bổ trợ: [The Design Thinking Process (Animated Summary)](https://www.youtube.com/watch?v=1ZCwh2vyeEY).",
      "config": {},
      "estimatedMinutes": 20,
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
      "id": "crt_i01_quiz",
      "moduleId": "crt_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Nhập môn Tư duy Phản biện & Công cụ Tư duy (6 câu • 10 phút)",
      "summary": "Kiểm tra hiểu biết về tư duy phản biện, tiêu chuẩn trí tuệ, Socratic, Mind Map và Design Thinking.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "crt_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Phát biểu nào mô tả CHÍNH XÁC nhất bản chất của Tư duy Phản biện (Critical Thinking)?",
            "options": [
              {
                "id": "a",
                "text": "Luôn tìm cách bác bỏ ý kiến của người khác trong tranh luận"
              },
              {
                "id": "b",
                "text": "Phân tích, đánh giá thông tin và lập luận một cách khách quan, logic, đa chiều để đưa ra phán đoán độc lập"
              },
              {
                "id": "c",
                "text": "Ghi nhớ nhanh toàn bộ kiến thức trong giáo trình"
              },
              {
                "id": "d",
                "text": "Tin tưởng tuyệt đối vào quan điểm của số đông"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tư duy phản biện hướng đến sự khách quan, logic, đa chiều và tự chủ trong phán đoán dựa trên bằng chứng."
          },
          {
            "id": "crt_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Bước ĐẦU TIÊN trong quy trình 5 bước của Tư duy Thiết kế (Design Thinking) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Prototype (Tạo mẫu thử)"
              },
              {
                "id": "b",
                "text": "Ideate (Động não ý tưởng)"
              },
              {
                "id": "c",
                "text": "Empathize (Thấu cảm người dùng)"
              },
              {
                "id": "d",
                "text": "Test (Thử nghiệm sản phẩm)"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Design Thinking luôn bắt đầu bằng Empathize (Thấu cảm) để hiểu đúng nhu cầu và nỗi đau thực sự của người dùng."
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
                "id": "c",
                "text": "Câu hỏi dẫn dắt (Leading question)"
              },
              {
                "id": "d",
                "text": "Câu hỏi tu từ"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Đây là kiểu câu hỏi Socratic giúp kiểm tra độ tin cậy của bằng chứng và mở rộng góc nhìn đa chiều."
          },
          {
            "id": "crt_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Lỗi thường gặp làm giảm hiệu quả khi lập Bản đồ Tư duy (Mind Map) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Sử dụng các từ khóa ngắn gọn trên mỗi nhánh"
              },
              {
                "id": "b",
                "text": "Dùng nhiều màu sắc phân biệt các nhánh chính"
              },
              {
                "id": "c",
                "text": "Chép nguyên các đoạn văn dài lê thê lên nhánh thay vì chắt lọc từ khóa"
              },
              {
                "id": "d",
                "text": "Đặt chủ đề trung tâm ở chính giữa trang"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Mind Map phát huy sức mạnh liên kết não bộ nhờ từ khóa cô đọng, không phải chép nguyên đoạn văn dài."
          },
          {
            "id": "crt_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Khi đọc một bài viết viral trên mạng xã hội kêu gọi tẩy chay một thương hiệu, phản ứng thể hiện tư duy phản biện là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chia sẻ ngay lập tức vì có hàng chục nghìn lượt thích"
              },
              {
                "id": "b",
                "text": "Kiểm chứng nguồn gốc bài đăng, tìm thông tin đa chiều từ các bên liên quan và đánh giá bằng chứng trước khi kết luận"
              },
              {
                "id": "c",
                "text": "Bình luận chỉ trích gay gắt thương hiệu đó"
              },
              {
                "id": "d",
                "text": "Tin ngay nếu người đăng là KOL nổi tiếng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Người có tư duy phản biện luôn kiểm chứng nguồn tin và xem xét thông tin đa chiều thay vì hùa theo đám đông."
          },
          {
            "id": "crt_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Trong các tiêu chuẩn trí tuệ của tư duy phản biện, tiêu chuẩn **Tự phản biện (Self-reflection)** đòi hỏi điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Bảo vệ quan điểm cá nhân đến cùng dù có bằng chứng trái ngược"
              },
              {
                "id": "b",
                "text": "Chủ động soi chiếu lại định kiến, giả định và lỗ hổng trong chính suy luận của bản thân"
              },
              {
                "id": "c",
                "text": "Tránh tham gia mọi cuộc tranh luận"
              },
              {
                "id": "d",
                "text": "Chỉ đọc các nguồn thông tin củng cố niềm tin sẵn có"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tự phản biện giúp nhận diện thiên kiến xác nhận của chính mình và nâng cao chất lượng tư duy."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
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
      "title": "Bài giảng Chương 2: Lý thuyết Lập luận & Đánh giá Lập luận",
      "summary": "Video CrashCourse #2 + Cấu trúc Lập luận (Tiền đề & Kết luận), Từ chỉ dấu, Giả định ẩn, Mô hình Toulmin và Kỹ thuật Chứng minh / Bác bỏ.",
      "contentText": "> *\"Trong tư duy phản biện, một lập luận không phải là một cuộc cãi vã, mà là một tập hợp các lý lẽ nhằm chứng minh cho một kết luận.\"* — **Tracy Bowell & Gary Kemp**\n\n## 1. Cấu trúc Cốt lõi của một Lập luận (*Argument*)\nMột lập luận chuẩn gồm tối thiểu 2 thành phần:\n- **Tiền đề (*Premises*)**: Các mệnh đề đưa ra lý lẽ, dữ kiện, bằng chứng làm cơ sở.\n- **Kết luận (*Conclusion*)**: Mệnh đề khẳng định mà người nói/viết muốn thuyết phục người nghe chấp nhận dựa trên tiền đề.\n- **Phân biệt Lập luận vs Phi lập luận**: Mô tả sự kiện đơn thuần, báo cáo tin tức, câu hỏi, mệnh lệnh hay lời giải thích nguyên nhân (khi kết quả đã hiển nhiên) **không phải là lập luận**.\n\n## 2. Nhận diện nhanh qua Từ chỉ dấu (*Indicator Words*) & Giả định ẩn\n| Thành phần | Từ chỉ dấu thường gặp | Ví dụ |\n| :--- | :--- | :--- |\n| **Từ chỉ dấu Tiền đề** | *Bởi vì, do, xét thấy, căn cứ vào, dựa trên số liệu...* | **Bởi vì** tỷ lệ đọc sách giảm 20%... |\n| **Từ chỉ dấu Kết luận** | *Do đó, vì vậy, suy ra, chứng tỏ rằng, kết luận là...* | **Do đó**, trường cần đổi mới thư viện số. |\n| **Giả định ẩn** (*Hidden Assumption*) | Mệnh đề **không nói ra** nhưng bắt buộc phải đúng để nối tiền đề tới kết luận | Nối *\"Hàng này đắt\"* → *\"Hàng này tốt\"* dựa trên giả định ẩn *\"Cứ đắt là tốt\"*. |\n\n## 3. Đánh giá Lập luận: Chứng minh & Bác bỏ (Chuẩn hóa theo Mô hình Toulmin)\nĐể đánh giá hoặc bác bỏ một lập luận, ta kiểm tra **3 câu hỏi vàng (ARG)**:\n1. **Tính Chấp nhận được (*Acceptability*)**: Các tiền đề có đúng sự thật và nguồn dữ liệu có đáng tin cậy không?\n2. **Tính Liên quan (*Relevance*)**: Tiền đề có thực sự liên quan để hỗ trợ kết luận không?\n3. **Tính Đầy đủ (*Good Grounds / Sufficiency*)**: Bằng chứng đã đủ mạnh chưa, hay có **Phản ví dụ (*Counterexample*)** làm sụp đổ lập luận?\n\n> [!EXAMPLE] Ví dụ Bóc tách & Bác bỏ Lập luận qua Giả định ẩn\n> **Lập luận**: *\"Sinh viên Minh đạt điểm A môn Toán (Tiền đề), vì vậy Minh chắc chắn sẽ làm tốt công việc Quản lý dự án (Kết luận).\"*\n> - **Giả định ẩn**: *\"Ai giỏi Toán cũng giỏi Quản lý dự án.\"* (sai thực tế, vì quản lý dự án còn đòi hỏi kỹ năng giao tiếp, lãnh đạo và quản trị rủi ro).\n> - **Cách bác bỏ chuẩn phản biện**: Tấn công trực tiếp vào **giả định ẩn** bằng phản ví dụ thay vì công kích cá nhân Minh.\n\n> [!TIP] Góc nhìn Thực hành Học thuật\n> Khi viết tiểu luận hoặc thuyết trình nhóm, hãy áp dụng cấu trúc **C–E–R** (*Claim* [Luận điểm] – *Evidence* [Bằng chứng cụ thể] – *Reasoning* [Lập luận giải thích tại sao bằng chứng chứng minh được luận điểm]) cho từng đoạn văn.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Rất nhiều sinh viên tưởng **Kết luận luôn nằm ở câu cuối cùng**. Thực tế, kết luận có thể nằm ở **đầu đoạn** (diễn dịch), **giữa đoạn**, hoặc **cuối đoạn** — hãy luôn tìm từ chỉ dấu và hỏi *\"Tác giả đang muốn thuyết phục ta tin điều gì?\"*.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Giáo trình gốc: [Introduction to Logic and Critical Thinking (OTL)](https://open.umn.edu/opentextbooks/textbooks/introduction-to-logic-and-critical-thinking) — *Chapter 1 (Basic Concepts: Arguments, Premises, Conclusions)*.\n- Bổ trợ logic: [A Concise Introduction to Logic (DeLancey)](https://open.umn.edu/opentextbooks/textbooks/a-concise-introduction-to-logic).",
      "config": {},
      "estimatedMinutes": 20,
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
      "id": "crt_i02_quiz",
      "moduleId": "crt_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Lý thuyết & Đánh giá Lập luận (6 câu • 10 phút)",
      "summary": "Kiểm tra nhận diện tiền đề, kết luận, giả định ẩn và cách đánh giá lập luận.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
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
            "explanation": "Vế sau chữ \"bởi vì\" là tiền đề; vế đứng đầu (\"Doanh nghiệp nên đầu tư...\") là kết luận."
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
                "id": "b",
                "text": "Vì tỷ lệ thất nghiệp tăng cao, chính phủ cần kích cầu tiêu dùng."
              },
              {
                "id": "c",
                "text": "Mọi kim loại đều dẫn điện. Đồng là kim loại. Vậy đồng dẫn điện."
              },
              {
                "id": "d",
                "text": "Sản phẩm này có 95% đánh giá 5 sao nên đáng để trải nghiệm."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Câu A chỉ là một bản tin mô tả thời tiết thuần túy, không có quan hệ suy luận Tiền đề → Kết luận."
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
                "id": "b",
                "text": "Mọi ứng dụng có nhiều lượt tải đều bảo mật tuyệt đối dữ liệu cá nhân"
              },
              {
                "id": "c",
                "text": "Người dùng thích tải ứng dụng miễn phí"
              },
              {
                "id": "d",
                "text": "Điện thoại thông minh ngày càng phổ biến"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Độ phổ biến (lượt tải cao) không đồng nghĩa với độ an toàn bảo mật — đây chính là giả định ẩn dễ bị bác bỏ."
          },
          {
            "id": "crt_q02_4",
            "type": "SINGLE_CHOICE",
            "content": "Để bác bỏ một lập luận mang tính khoa học nhất, ta nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ trích động cơ cá nhân của người nói"
              },
              {
                "id": "b",
                "text": "Nói to hơn để áp đảo đối phương"
              },
              {
                "id": "c",
                "text": "Chứng minh tiền đề sai sự thật, không liên quan, hoặc chỉ ra lỗ hổng logic / phản ví dụ"
              },
              {
                "id": "d",
                "text": "Đánh lạc hướng sang một chủ đề khác"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Bác bỏ khoa học tập trung vào tính đúng đắn của tiền đề và tính chặt chẽ của liên kết logic."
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
            "explanation": "Reasoning là cầu nối logic giải thích ý nghĩa của bằng chứng đối với luận điểm."
          },
          {
            "id": "crt_q02_6",
            "type": "SINGLE_CHOICE",
            "content": "Trong lập luận, vị trí của Kết luận có thể nằm ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ có thể nằm ở câu cuối cùng"
              },
              {
                "id": "b",
                "text": "Chỉ có thể nằm ở câu đầu tiên"
              },
              {
                "id": "c",
                "text": "Có thể nằm ở đầu, giữa, cuối đoạn hoặc thậm chí được ngầm hiểu"
              },
              {
                "id": "d",
                "text": "Phải luôn đứng ngay sau chữ \"Bởi vì\""
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Kết luận có thể xuất hiện ở bất kỳ vị trí nào trong đoạn văn tùy phong cách diễn đạt."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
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
      "title": "Bài giảng Chương 3: Lỗi Lập luận, Ngụy biện & Biện pháp Tu từ",
      "summary": "Video Wi-Phi Fallacies + Phân loại Ngụy biện (Lỗi tương hợp & Lỗi không tương hợp/dữ liệu yếu), Biện pháp tu từ thao túng cảm xúc & Thiên kiến nhận thức.",
      "contentText": "> *\"Ngụy biện là những lập luận có vẻ ngoài thuyết phục nhưng chứa lỗ hổng logic bên trong — nhận diện được chúng là tấm khiên bảo vệ trí tuệ.\"* — **Brooke Noel Moore & Richard Parker**\n\n## 1. Phân loại các Nhóm Lỗi Ngụy biện (*Logical Fallacies*) phổ biến\n\n### 1.1. Nhóm Lỗi Liên quan / Tương hợp (*Fallacies of Relevance*) — Tiền đề đánh lạc hướng\n| Tên ngụy biện | Bản chất | Ví dụ thực tế |\n| :--- | :--- | :--- |\n| **Công kích cá nhân** (*Ad Hominem*) | Tấn công nhân thân/động cơ thay vì phản biện luận điểm | *\"Anh mới ra trường biết gì về kinh doanh mà góp ý chiến lược?\"* |\n| **Bù nhìn rơm** (*Straw Man*) | Bóp méo quan điểm đối phương thành bản cực đoan rồi tấn công | A: *\"Nên giảm giờ dùng mạng xã hội\"* → B: *\"Vậy anh muốn cấm internet luôn à?\"* |\n| **Lợi dụng đám đông** (*Ad Populum*) | Cho rằng điều gì nhiều người tin thì chắc chắn đúng | *\"Hàng triệu người đang đầu tư đồng tiền ảo này nên chắc chắn an toàn!\"* |\n| **Đánh lạc hướng** (*Red Herring*) | Đưa chủ đề khác vào để né tránh câu hỏi chính | Hỏi về lỗi giao hàng chậm → trả lời sang việc công ty làm từ thiện. |\n\n### 1.2. Nhóm Lỗi Giả định & Quy nạp yếu (*Fallacies of Presumption & Weak Induction*)\n| Tên ngụy biện | Bản chất | Ví dụ thực tế |\n| :--- | :--- | :--- |\n| **Khái quát hóa vội vã** (*Hasty Generalization*) | Kết luận cho cả tập thể từ mẫu quá nhỏ, thiếu đại diện | *\"Mua 1 lần trên sàn X bị hàng giả → Cả sàn X toàn lừa đảo.\"* |\n| **Song đề giả / Trắng–Đen** (*False Dilemma*) | Ép chỉ có 2 lựa chọn cực đoan dù thực tế có nhiều phương án | *\"Hoặc học đại học điểm tuyệt đối, hoặc cả đời thất bại.\"* |\n| **Dốc trơn trượt** (*Slippery Slope*) | Suy diễn dây chuyền thảm họa không có bằng chứng | *\"Cho nhân viên làm việc từ xa 1 ngày/tuần → công ty sớm phá sản.\"* |\n| **Nhân quả sai** (*Post Hoc*) | Thấy A xảy ra trước B liền kết luận A là nguyên nhân của B | *\"Hôm nay mặc áo đỏ nên chốt được hợp đồng lớn.\"* |\n| **Lập luận vòng tròn** (*Circular Reasoning*) | Lấy chính kết luận làm tiền đề để tự chứng minh | *\"Sản phẩm này tốt nhất vì không có sản phẩm nào tốt hơn nó.\"* |\n\n## 2. Biện pháp Tu từ Thao túng (*Rhetorical Devices*) & Thiên kiến Nhận thức\n- **Uyển ngữ (*Euphemism*) & Ác ngữ (*Dysphemism*)**: Dùng từ ngữ mềm hóa (*\"tái cơ cấu nhân sự\"* thay cho *\"sa thải hàng loạt\"*) hoặc từ mang sắc thái tiêu cực để định hướng cảm xúc người nghe.\n- **Lối nói lấp lửng (*Weasel Words*)**: *\"Lên đến 90%\"*, *\"Giúp hỗ trợ...\"*, *\"Theo nhiều chuyên gia...\"* — tạo cảm giác ấn tượng nhưng không cam kết cụ thể.\n- **Thiên kiến Xác nhận (*Confirmation Bias*)**: Chỉ tìm kiếm và tin vào thông tin củng cố niềm tin sẵn có của bản thân.\n\n> [!EXAMPLE] Phân tích Quảng cáo chứa Biện pháp Tu từ & Ngụy biện\n> *\"9/10 người nổi tiếng tin dùng viên uống X giúp hỗ trợ giảm cân thần tốc lên đến 5kg — đừng bỏ lỡ nếu bạn không muốn tụt hậu!\"*\n> - **Lợi dụng uy tín sai chỗ (*Appeal to False Authority*)**: Người nổi tiếng không phải chuyên gia y khoa.\n> - **Weasel Words**: *\"hỗ trợ\"*, *\"lên đến 5kg\"* (có thể giảm 0kg vẫn không sai câu chữ!).\n> - **Đánh vào nỗi sợ (*Appeal to Fear / FOMO*)**: *\"nếu không muốn tụt hậu\"*.\n\n> [!TIP] Thực hành nhận diện Ngụy biện trực quan\n> Hãy luyện tập với 24 thẻ minh họa tại [Your Logical Fallacy Is](https://yourlogicalfallacyis.com/) và xem video TED-Ed [Can you outsmart this logical fallacy?](https://www.youtube.com/watch?v=Ghbkv0MKV-w).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Hay nhầm giữa **Công kích cá nhân (*Ad Hominem*)** và **Bù nhìn rơm (*Straw Man*)**: *Ad Hominem* nhắm vào **con người** nói ra luận điểm; *Straw Man* bóp méo **nội dung luận điểm** thành một phiên bản sai lệch dễ đánh bại.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Thẻ ngụy biện tương tác: [Your Logical Fallacy Is](https://yourlogicalfallacyis.com/).\n- Giáo trình gốc: [Introduction to Logic and Critical Thinking (OTL)](https://open.umn.edu/opentextbooks/textbooks/introduction-to-logic-and-critical-thinking) — *Chapter 4 (Informal Fallacies)*.\n- Video bổ trợ: [Can you outsmart this logical fallacy? (TED-Ed)](https://www.youtube.com/watch?v=Ghbkv0MKV-w).",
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
      "id": "crt_i03_quiz",
      "moduleId": "crt_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Nhận diện Lỗi Ngụy biện & Tu từ (6 câu • 10 phút)",
      "summary": "Kiểm tra khả năng phát hiện các lỗi ngụy biện kinh điển trong tình huống kinh doanh và đời sống.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "crt_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Trong cuộc họp, An đề xuất tăng ngân sách chăm sóc khách hàng. Bình đáp: *\"An chưa từng làm sales bao giờ nên ý kiến của An chẳng có giá trị gì!\"* Bình mắc lỗi ngụy biện nào?",
            "options": [
              {
                "id": "a",
                "text": "Công kích cá nhân (Ad Hominem)"
              },
              {
                "id": "b",
                "text": "Dốc trơn trượt (Slippery Slope)"
              },
              {
                "id": "c",
                "text": "Nhân quả sai (Post Hoc)"
              },
              {
                "id": "d",
                "text": "Lập luận vòng tròn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bình bác bỏ đề xuất dựa trên xuất thân/kinh nghiệm cá nhân của An thay vì phân tích ưu–nhược điểm của đề xuất."
          },
          {
            "id": "crt_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Phát biểu: *\"Hoặc bạn thức khuya làm việc 14 tiếng mỗi ngày để thành công, hoặc bạn chấp nhận làm người thất bại cả đời\"* mắc lỗi ngụy biện nào?",
            "options": [
              {
                "id": "a",
                "text": "Bù nhìn rơm (Straw Man)"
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
                "id": "d",
                "text": "Khái quát hóa vội vã"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Câu nói ép chỉ có 2 thái cực (làm 14 tiếng hoặc thất bại) mà bỏ qua làm việc thông minh, cân bằng hiệu suất."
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
                "id": "b",
                "text": "Uyển ngữ (Euphemism)"
              },
              {
                "id": "c",
                "text": "Lập luận diễn dịch hợp lệ"
              },
              {
                "id": "d",
                "text": "Đánh lạc hướng (Red Herring)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Rút ra kết luận phủ định cả một nền tảng hàng trăm nghìn shop chỉ từ 1 trải nghiệm cá nhân là Khái quát hóa vội vã."
          },
          {
            "id": "crt_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "A nói: *\"Chúng ta nên kiểm soát chặt quảng cáo thực phẩm chức năng sai sự thật.\"* B phản bác: *\"Bạn muốn bóp nghẹt tự do kinh doanh và đóng cửa toàn bộ ngành quảng cáo sao?\"* B dùng ngụy biện nào?",
            "options": [
              {
                "id": "a",
                "text": "Bù nhìn rơm (Straw Man)"
              },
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
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "B bóp méo đề xuất hợp lý của A thành một quan điểm cực đoan (\"đóng cửa toàn bộ ngành\") để dễ công kích."
          },
          {
            "id": "crt_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Cụm từ quảng cáo *\"Giảm giá sốc LÊN ĐẾN 80%\"* (nhưng chỉ có 1 món phụ kiện giảm 80%, còn lại giảm 5%) sử dụng biện pháp tu từ nào?",
            "options": [
              {
                "id": "a",
                "text": "Lối nói lấp lửng (Weasel Words)"
              },
              {
                "id": "b",
                "text": "Ác ngữ (Dysphemism)"
              },
              {
                "id": "c",
                "text": "Công kích cá nhân"
              },
              {
                "id": "d",
                "text": "Phản ví dụ logic"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "\"Lên đến\" (up to) là từ lấp lửng kinh điển tạo kỳ vọng cao nhưng không cam kết mức giảm chung."
          },
          {
            "id": "crt_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Một nhà đầu tư chỉ đọc các diễn đàn khen cổ phiếu mình đang giữ và phớt lờ toàn bộ báo cáo tài chính cảnh báo lỗ. Người này đang chịu ảnh hưởng của thiên kiến nào?",
            "options": [
              {
                "id": "a",
                "text": "Thiên kiến Xác nhận (Confirmation Bias)"
              },
              {
                "id": "b",
                "text": "Tư duy thiết kế"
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
            "explanation": "Chỉ tìm kiếm thông tin ủng hộ quan điểm sẵn có và bỏ qua bằng chứng ngược lại là Thiên kiến Xác nhận."
          }
        ]
      },
      "estimatedMinutes": 10,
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
      "id": "crt_i03_assign",
      "moduleId": "crt_m03",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Thuyết trình Nhóm (20%): Bóc tách Lập luận & Ngụy biện trong Thực tiễn",
      "summary": "Nộp link Slide thuyết trình phân tích lập luận đa chiều và lỗi ngụy biện (chấm theo đúng Rubric Thuyết trình của Đề cương 078515).",
      "contentText": "## Yêu cầu Bài tập Thuyết trình Nhóm (20% Tổng điểm)\n- **Nhiệm vụ**: Chọn 1 chiến dịch quảng cáo, bài tranh luận xã hội hoặc chủ đề kinh doanh số đang được quan tâm tại Việt Nam.\n- **Nội dung bắt buộc**:\n  1. Tóm tắt bối cảnh và sơ đồ hóa lập luận (Tiền đề – Giả định ẩn – Kết luận) của ít nhất **2 luồng quan điểm trái chiều**.\n  2. Chỉ ra tối thiểu **4 lỗi ngụy biện / biện pháp tu từ** xuất hiện trong các phát ngôn thực tế và phân tích cách phản biện khoa học.\n  3. Đưa ra nhận định độc lập của nhóm kèm bằng chứng xác thực.\n- **Hình thức nộp**: Dán link Google Slides / Canva (chế độ công khai xem).",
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
      "sortOrder": 3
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
      "title": "Bài giảng Chương 4: Chứng minh Lập luận — Diễn dịch, Quy nạp & Viết luận",
      "summary": "Video CrashCourse #3 + Lập luận Diễn dịch (Valid vs Sound), Lập luận Quy nạp (Strong vs Cogent), 4 Quy luật Tư duy cơ bản & Cấu trúc Bài luận Phản biện.",
      "contentText": "> *\"Một lập luận diễn dịch có thể hợp lệ về mặt hình thức nhưng vẫn sai sự thật nếu tiền đề của nó sai.\"* — **Craig DeLancey**\n\n## 1. So sánh Lập luận Diễn dịch (*Deductive*) và Lập luận Quy nạp (*Inductive*)\n| Tiêu chí | Lập luận Diễn dịch (*Deductive*) | Lập luận Quy nạp (*Inductive*) |\n| :--- | :--- | :--- |\n| Chiều suy luận | Từ **nguyên lý chung** → **trường hợp cụ thể** | Từ **quan sát cụ thể / mẫu** → **khái quát / dự báo** |\n| Mức độ chắc chắn | Nếu tiền đề đúng và hình thức hợp lệ $\\Rightarrow$ kết luận **chắc chắn 100% đúng** | Kết luận chỉ đúng ở mức độ **xác suất cao/thấp** (không tuyệt đối 100%) |\n| Tiêu chuẩn đánh giá | **Hợp lệ (*Valid*)** (đúng cấu trúc) & **Vững chắc (*Sound*)** (*Valid* + mọi tiền đề đều đúng) | **Mạnh (*Strong*)** (tiền đề hỗ trợ xác suất cao) & **Thuyết phục (*Cogent*)** (*Strong* + tiền đề đúng) |\n\n- **2 Quy tắc Diễn dịch kinh điển**:\n  - **Modus Ponens (*Khẳng định tiền kiện*)**: Nếu $P \\to Q$ và $P$ đúng $\\Rightarrow$ suy ra $Q$ đúng.\n  - **Modus Tollens (*Phủ định hậu kiện*)**: Nếu $P \\to Q$ và $\\neg Q$ đúng $\\Rightarrow$ suy ra $\\neg P$ đúng.\n\n## 2. Bốn Quy luật Cơ bản của Tư duy Logic\n1. **Quy luật Đồng nhất (*Law of Identity*)**: $A$ là $A$ — một khái niệm phải giữ nguyên nghĩa thống nhất trong suốt lập luận (tránh đánh tráo khái niệm).\n2. **Quy luật Phi mâu thuẫn (*Law of Non-Contradiction*)**: Không thể đồng thời khẳng định cả $A$ và $\\neg A$ cùng đúng trong cùng một lúc, cùng một mối quan hệ.\n3. **Quy luật Bài trung (*Law of Excluded Middle*)**: Một mệnh đề chỉ có thể đúng ($A$) hoặc sai ($\\neg A$), không có trạng thái thứ ba mơ hồ về mặt logic hình thức.\n4. **Quy luật Lý do Đầy đủ (*Law of Sufficient Reason*)**: Mọi khẳng định đều phải có căn cứ, bằng chứng đầy đủ chứng minh.\n\n## 3. Cấu trúc 5 phần của một Bài luận Phản biện (*Argumentative Essay*)\n1. **Mở bài**: Dẫn dắt bối cảnh + **Luận điểm trung tâm (*Thesis Statement*)** rõ ràng.\n2. **Thân bài (2–3 luận điểm ủng hộ)**: Mỗi đoạn theo cấu trúc **C–E–R** có số liệu và trích dẫn tin cậy.\n3. **Đoạn Phản đề & Bác bỏ (*Counterargument & Rebuttal*)**: Chủ động nêu ý kiến đối lập mạnh nhất của phe ngược lại (*Steel-manning*) rồi phản biện thuyết phục — đây là điểm khác biệt lớn nhất của bài luận phản biện chuẩn đại học!\n4. **Kết bài**: Tổng hợp lại luận điểm và mở ra hàm ý hành động.\n5. **Tài liệu tham khảo**: Trích dẫn nguồn rõ ràng, trung thực (tránh đạo văn).\n\n> [!EXAMPLE] Phân biệt Hợp lệ (*Valid*) và Vững chắc (*Sound*) trong Diễn dịch\n> - **Lập luận A**: *Mọi cá voi đều biết bay (Sai). Moby là cá voi (Đúng). Suy ra Moby biết bay (Sai).* $\\Rightarrow$ **Hợp lệ (*Valid*)** về cấu trúc tam đoạn luận, nhưng **KHÔNG vững chắc (*Unsound*)** vì Tiền đề 1 sai sự thật!\n> - **Lập luận B**: *Mọi doanh nghiệp niêm yết trên HOSE đều phải công bố báo cáo tài chính kiểm toán (Đúng). Vinamilk niêm yết trên HOSE (Đúng). Suy ra Vinamilk phải công bố BCTC kiểm toán (Đúng).* $\\Rightarrow$ Vừa **Hợp lệ (*Valid*)**, vừa **Vững chắc (*Sound*)**.\n\n> [!TIP] Kỹ thuật Steel-manning khi Viết luận\n> Thay vì chọn lập luận yếu nhất của phe đối lập để dễ bác bỏ (*Straw Man*), hãy chọn **lập luận mạnh nhất** của họ (*Steel Man*) rồi giải đáp thấu đáo — bài viết của bạn sẽ đạt độ tin cậy và điểm số vượt trội.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Rất nhiều sinh viên nhầm **Hợp lệ (*Valid*)** với **Đúng sự thật (*True*)**. Một lập luận diễn dịch có thể *Valid* ngay cả khi tiền đề sai; muốn *Sound* (Vững chắc), nó phải thỏa mãn **cả 2 điều kiện**: cấu trúc *Valid* **VÀ** tất cả tiền đề đều đúng thực tế.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Giáo trình gốc: [A Concise Introduction to Logic (DeLancey, OTL)](https://open.umn.edu/opentextbooks/textbooks/a-concise-introduction-to-logic) — *Chapter 1 & 2*.\n- Giáo trình bổ trợ: [Introduction to Logic and Critical Thinking (OTL)](https://open.umn.edu/opentextbooks/textbooks/introduction-to-logic-and-critical-thinking) — *Chapter 2 & 3*.",
      "config": {},
      "estimatedMinutes": 22,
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
      "id": "crt_i04_quiz",
      "moduleId": "crt_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Diễn dịch, Quy nạp & Quy luật Tư duy (6 câu • 10 phút)",
      "summary": "Kiểm tra phân biệt Valid/Sound, Modus Ponens/Tollens, 4 quy luật logic và viết bài luận phản biện.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "crt_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Xét lập luận: *\"Nếu đơn hàng vượt 500k thì được miễn phí giao hàng ($P \\to Q$). Đơn hàng của Nam không được miễn phí giao hàng ($\\neg Q$). Vậy đơn hàng của Nam không vượt 500k ($\\neg P$).\"* Đây là quy tắc suy luận nào?",
            "options": [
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
              },
              {
                "id": "d",
                "text": "Lập luận quy nạp yếu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Từ $P \\to Q$ và $\\neg Q$ suy ra $\\neg P$ chính là quy tắc suy luận diễn dịch hợp lệ Modus Tollens."
          },
          {
            "id": "crt_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Một lập luận diễn dịch có cấu trúc đúng (Valid) nhưng chứa một tiền đề sai sự thật thì được đánh giá là gì?",
            "options": [
              {
                "id": "a",
                "text": "Vừa hợp lệ (Valid), vừa vững chắc (Sound)"
              },
              {
                "id": "b",
                "text": "Hợp lệ (Valid) nhưng KHÔNG vững chắc (Unsound)"
              },
              {
                "id": "c",
                "text": "Quy nạp thuyết phục (Cogent)"
              },
              {
                "id": "d",
                "text": "Không thể phân loại"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Sound đòi hỏi vừa Valid vừa đúng tất cả tiền đề. Sai tiền đề → Valid nhưng Unsound."
          },
          {
            "id": "crt_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Khảo sát ngẫu nhiên 1.000 sinh viên TP.HCM cho thấy 82% ưu tiên thanh toán không tiền mặt, từ đó dự báo phần lớn sinh viên TP.HCM thích thanh toán số. Đây là loại lập luận nào?",
            "options": [
              {
                "id": "a",
                "text": "Lập luận Diễn dịch tuyệt đối"
              },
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
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Suy rộng từ mẫu ngẫu nhiên lớn (1.000 người) ra tổng thể mang tính xác suất cao → Quy nạp mạnh."
          },
          {
            "id": "crt_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Hành vi dùng từ *\"tự do\"* ở tiền đề theo nghĩa *\"tự do học thuật\"* nhưng ở kết luận lại hiểu theo nghĩa *\"không cần tuân thủ nội quy\"* vi phạm quy luật tư duy nào?",
            "options": [
              {
                "id": "a",
                "text": "Quy luật Đồng nhất (Law of Identity)"
              },
              {
                "id": "b",
                "text": "Quy luật Bài trung"
              },
              {
                "id": "c",
                "text": "Quy tắc Modus Ponens"
              },
              {
                "id": "d",
                "text": "Nguyên lý Thấu cảm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đánh tráo ý nghĩa của cùng một từ trong lập luận vi phạm trực tiếp Quy luật Đồng nhất."
          },
          {
            "id": "crt_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Trong một bài tiểu luận phản biện (Argumentative Essay), phần nào giúp chứng minh người viết có góc nhìn đa chiều và công bằng nhất?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ trình bày các lý lẽ ủng hộ phe mình và lờ đi ý kiến trái chiều"
              },
              {
                "id": "b",
                "text": "Trình bày trung thực luận điểm phản đề mạnh nhất (Counterargument) rồi bác bỏ thuyết phục (Rebuttal)"
              },
              {
                "id": "c",
                "text": "Viết mở bài thật dài bằng các câu cảm thán"
              },
              {
                "id": "d",
                "text": "Sao chép ý kiến trên mạng xã hội không ghi nguồn"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nêu phản đề trung thực và bác bỏ bằng bằng chứng cho thấy chiều sâu và tính khách quan của tư duy phản biện."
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
                "id": "b",
                "text": "Chỉ cần cảm thấy hợp lý là đủ kết luận"
              },
              {
                "id": "c",
                "text": "Mọi vấn đề đều chỉ có 2 mặt đúng hoặc sai"
              },
              {
                "id": "d",
                "text": "Tiền đề càng nhiều chữ thì lập luận càng đúng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quy luật Lý do Đầy đủ yêu cầu mọi mệnh đề khẳng định phải được nâng đỡ bởi lý lẽ và chứng cứ thích đáng."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 2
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
      "title": "Bài giảng Chương 5: Vấn đề, Giải quyết Vấn đề & Ứng dụng Tư duy Phản biện",
      "summary": "Video HBR 5 Whys + Khái niệm vấn đề, Quy trình 6 bước giải quyết vấn đề, Sơ đồ Xương cá (Fishbone), Ma trận Quyết định & Ứng dụng trong học tập, nghiên cứu.",
      "contentText": "> *\"Nếu tôi có 1 giờ để cứu thế giới, tôi sẽ dành 55 phút để xác định đúng vấn đề và 5 phút để tìm giải pháp.\"* — **Albert Einstein**\n\n## 1. Khái niệm Vấn đề & Phân biệt Triệu chứng với Nguyên nhân Gốc rễ\n- **Vấn đề (*Problem*)**: Khoảng cách (*Gap*) giữa **trạng thái hiện tại** và **trạng thái mong muốn**, kèm theo rào cản chưa có lời giải hiển nhiên.\n- **Bẫy tư duy phổ biến**: Chữa **triệu chứng (*Symptom*)** thay vì xử lý **nguyên nhân gốc rễ (*Root Cause*)** khiến vấn đề tái diễn liên tục.\n- **2 Công cụ truy tìm Nguyên nhân Gốc rễ (*Root Cause Analysis*)**:\n  - **Kỹ thuật 5 Whys (Toyota)**: Hỏi *\"Tại sao?\"* liên tiếp 5 lần để đào sâu từ hiện tượng bề mặt xuống nguyên nhân hệ thống.\n  - **Sơ đồ Xương cá (*Fishbone / Ishikawa Diagram*)**: Phân loại nguyên nhân theo 6 nhóm (**6M**): *Man* (Con người), *Method* (Quy trình), *Machine* (Công nghệ), *Material* (Đầu vào), *Measurement* (Đo lường), *Mother Nature* (Môi trường).\n\n## 2. Quy trình 6 bước Giải quyết Vấn đề bằng Tư duy Phản biện\n1. **Nhận diện & Định nghĩa đúng vấn đề**: Thu thập dữ liệu khách quan, tách bạch sự thật (*Facts*) khỏi suy đoán (*Opinions*).\n2. **Phân tích nguyên nhân gốc rễ**: Dùng *5 Whys* và *Fishbone*.\n3. **Khởi tạo nhiều phương án giải pháp**: Động não đa chiều (*Mind Map*, *SCAMPER*, *6 Chiếc mũ Tư duy* của Edward de Bono).\n4. **Đánh giá & Chọn giải pháp tối ưu**: Lập **Ma trận Quyết định có trọng số (*Weighted Decision Matrix*)** theo tiêu chí (Chi phí, Hiệu quả, Thời gian, Rủi ro) + phản biện ngược (*Pre-mortem*: *\"Nếu giải pháp này thất bại sau 6 tháng thì lý do là gì?\"*).\n5. **Lập kế hoạch & Triển khai thử nghiệm (*Pilot*)**: Phân công rõ người chịu trách nhiệm và KPI đo lường.\n6. **Đánh giá hậu kiểm & Học hỏi (*Review & Iterate*)**: Điều chỉnh dựa trên dữ liệu thực tế.\n\n## 3. Ứng dụng Tư duy Phản biện trong Học tập & Nghiên cứu Khoa học\n- **Đọc tài liệu phản biện (*Critical Reading*)**: Không đọc thụ động; luôn ghi chú 3 cột: *Luận điểm chính của tác giả — Bằng chứng họ dùng — Điểm hạn chế / Câu hỏi phản biện của mình*.\n- **Nghiên cứu khoa học**: Chọn câu hỏi nghiên cứu có khoảng trống (*Research Gap*), kiểm định nguồn dữ liệu, kiểm soát thiên kiến và tuân thủ liêm chính học thuật (trích dẫn trung thực, không đạo văn).\n\n> [!EXAMPLE] Ví dụ Ứng dụng Kỹ thuật 5 Whys trong Thương mại Điện tử\n> - **Triệu chứng**: Tỷ lệ khách hủy đơn tăng đột biến $22\\%$ trong tuần lễ Flash Sale.\n> 1. *Tại sao khách hủy đơn?* → Vì thời gian giao hàng dự kiến kéo dài 7 ngày.\n> 2. *Tại sao giao hàng chậm?* → Vì kho đóng gói bị tồn 3.000 đơn.\n> 3. *Tại sao kho bị tồn đơn?* → Vì hệ thống không đồng bộ tồn kho giữa 3 sàn TMĐT dẫn đến phải tìm hàng thủ công.\n> 4. *Tại sao không đồng bộ tồn kho?* → Vì nhân viên cập nhật file Excel bằng tay mỗi cuối ngày.\n> 5. *Tại sao cập nhật thủ công?* → Vì doanh nghiệp chưa tích hợp phần mềm quản lý bán hàng đa kênh (OMS).\n> - **Giải pháp gốc rễ**: Tích hợp phần mềm đồng bộ tồn kho thời gian thực trước các đợt Mega Sale (thay vì chỉ mắng nhân viên kho!).\n\n> [!TIP] Kỹ thuật \"6 Chiếc mũ Tư duy\" (Edward de Bono) khi Làm việc Nhóm\n> Để tránh tranh cãi cảm tính trong nhóm, cả nhóm cùng đội lần lượt từng chiếc mũ: **Trắng** (Dữ liệu), **Đỏ** (Cảm xúc), **Đen** (Rủi ro/Phản biện), **Vàng** (Lợi ích), **Xanh lá** (Ý tưởng mới) và **Xanh dương** (Điều phối tiến trình).\n\n> [!WARNING] Lỗi hay gặp khi giải quyết vấn đề\n> Nhảy thẳng sang bước **chọn giải pháp đầu tiên nghĩ ra** mà bỏ qua bước phân tích nguyên nhân gốc rễ và đánh giá rủi ro (*Pre-mortem*) — dẫn đến tốn nguồn lực nhưng không giải quyết triệt để vấn đề.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Bách khoa học thuật: [Stanford Encyclopedia of Philosophy — Critical Thinking](https://plato.stanford.edu/entries/critical-thinking/).\n- Kho học liệu Mở: [LibreTexts Philosophy & Critical Thinking](https://human.libretexts.org/Bookshelves/Philosophy).",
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
      "id": "crt_i05_assign",
      "moduleId": "crt_m05",
      "itemType": "ASSIGNMENT",
      "title": "Tiểu luận Nhóm Cuối kỳ (50%): Phân tích & Giải quyết Vấn đề bằng Tư duy Phản biện",
      "summary": "Nộp link Tiểu luận hoàn chỉnh áp dụng trọn bộ công cụ Tư duy Phản biện (chấm theo đúng Rubric Tiểu luận 5 tiêu chí của Đề cương 078515).",
      "contentText": "## Yêu cầu Tiểu luận Nhóm Cuối kỳ (50% Tổng điểm)\nHoàn thiện bài **Tiểu luận Phản biện & Giải quyết Vấn đề** (1.500–2.500 từ) cho tình huống thực tiễn nhóm đã chọn:\n- **Cấu trúc bắt buộc**:\n  1. **Mở đầu**: Bối cảnh, phát biểu rõ vấn đề (*Problem Statement*) và Luận điểm trung tâm (*Thesis*).\n  2. **Phân tích nguyên nhân gốc rễ**: Trình bày kết quả phân tích bằng **5 Whys** hoặc **Sơ đồ Xương cá (Fishbone)** kèm số liệu trích dẫn đáng tin cậy.\n  3. **Tranh biện đa chiều**: Nêu ít nhất 2–3 luận điểm ủng hộ (cấu trúc **C–E–R**) + 1 đoạn **Phản đề mạnh nhất (*Steel Man*) & Bác bỏ**, đảm bảo không mắc lỗi ngụy biện.\n  4. **Đề xuất giải pháp & Ma trận đánh giá**: So sánh ít nhất 2–3 phương án giải pháp bằng Ma trận tiêu chí và kế hoạch phòng ngừa rủi ro (*Pre-mortem*).\n  5. **Kết luận & Tài liệu tham khảo**: Trích dẫn trung thực, trình bày sạch đẹp.\n- **Hình thức nộp**: Dán link Google Docs / PDF (chế độ công khai xem).",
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
      "id": "crt_i05_final_quiz",
      "moduleId": "crt_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (12 câu bao phủ 5 Chương • 20 phút)",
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
                "id": "a",
                "text": "Luôn bảo vệ ý kiến cá nhân bằng mọi giá"
              },
              {
                "id": "b",
                "text": "Đánh giá lập luận dựa trên bằng chứng, logic, tính đa chiều và sẵn sàng tự phản biện"
              },
              {
                "id": "c",
                "text": "Chỉ trích nhân thân đối phương để thắng thế"
              },
              {
                "id": "d",
                "text": "Tin theo ý kiến của số đông trên mạng xã hội"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tư duy phản biện dựa trên bằng chứng khách quan, logic và tinh thần cầu thị tự phản biện."
          },
          {
            "id": "crt_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong Tư duy Thiết kế (Design Thinking), bước **Empathize** (Thấu cảm) giúp ích điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Hiểu sâu nhu cầu, hành vi và nỗi đau thực sự của người dùng trước khi định nghĩa vấn đề"
              },
              {
                "id": "b",
                "text": "Lập trình ngay sản phẩm hoàn chỉnh"
              },
              {
                "id": "c",
                "text": "Cắt giảm toàn bộ chi phí marketing"
              },
              {
                "id": "d",
                "text": "Bỏ qua bước thử nghiệm mẫu thử"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thấu cảm giúp đặt con người vào trung tâm để xác định đúng vấn đề cần giải quyết."
          },
          {
            "id": "crt_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Từ nối nào sau đây thường là dấu hiệu nhận biết **Kết luận** của một lập luận?",
            "options": [
              {
                "id": "a",
                "text": "Bởi vì"
              },
              {
                "id": "b",
                "text": "Căn cứ vào"
              },
              {
                "id": "c",
                "text": "Do đó / Suy ra"
              },
              {
                "id": "d",
                "text": "Xét thấy"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "\"Do đó\", \"Vì vậy\", \"Suy ra\" là các từ chỉ dấu Kết luận (Conclusion indicators)."
          },
          {
            "id": "crt_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Lập luận: *\"Vì sản phẩm này có giá rất cao nên chất lượng chắc chắn tốt nhất thị trường\"* đang dựa trên **giả định ẩn** nào?",
            "options": [
              {
                "id": "a",
                "text": "Giá cả luôn tỷ lệ thuận tuyệt đối với chất lượng"
              },
              {
                "id": "b",
                "text": "Người tiêu dùng thích mua hàng rẻ"
              },
              {
                "id": "c",
                "text": "Thị trường có nhiều đối thủ cạnh tranh"
              },
              {
                "id": "d",
                "text": "Sản phẩm được quảng cáo trên TV"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lập luận ngầm giả định \"cứ giá cao nhất thì chất lượng tốt nhất\" — một giả định không phải lúc nào cũng đúng."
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
                "id": "b",
                "text": "Công kích cá nhân (Ad Hominem)"
              },
              {
                "id": "c",
                "text": "Lập luận vòng tròn"
              },
              {
                "id": "d",
                "text": "Uyển ngữ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Suy diễn dây chuyền cực đoan tới kết cục thảm họa mà không chứng minh xác suất xảy ra từng bước là Slippery Slope."
          },
          {
            "id": "crt_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Câu nói *\"Mọi người xung quanh tôi đều dùng ví điện tử này nên chắc chắn nó bảo mật nhất\"* mắc lỗi ngụy biện nào?",
            "options": [
              {
                "id": "a",
                "text": "Lợi dụng đám đông (Ad Populum / Bandwagon)"
              },
              {
                "id": "b",
                "text": "Bù nhìn rơm (Straw Man)"
              },
              {
                "id": "c",
                "text": "Song đề giả"
              },
              {
                "id": "d",
                "text": "Nhân quả sai"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lấy độ phổ biến của đám đông để chứng minh tính đúng đắn/an toàn là ngụy biện Ad Populum."
          },
          {
            "id": "crt_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Thay cụm từ *\"cắt giảm nhân sự vì thua lỗ\"* bằng *\"tối ưu hóa tinh gọn tổ chức\"* là ví dụ của biện pháp tu từ nào?",
            "options": [
              {
                "id": "a",
                "text": "Uyển ngữ (Euphemism)"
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
                "id": "d",
                "text": "Modus Tollens"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Uyển ngữ dùng từ ngữ nhẹ nhàng, tích cực hóa để làm dịu tác động cảm xúc của sự thật khó nghe."
          },
          {
            "id": "crt_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Một lập luận diễn dịch được gọi là **Vững chắc (Sound)** khi nào?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ cần cấu trúc hợp lệ (Valid), không cần quan tâm tiền đề đúng hay sai"
              },
              {
                "id": "b",
                "text": "Cấu trúc hợp lệ (Valid) VÀ tất cả các tiền đề đều đúng sự thật"
              },
              {
                "id": "c",
                "text": "Có nhiều số liệu thống kê"
              },
              {
                "id": "d",
                "text": "Được nhiều chuyên gia đồng tình"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Sound = Valid + All true premises."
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
                "id": "b",
                "text": "Mọi ý kiến trái chiều đều phải bị loại bỏ"
              },
              {
                "id": "c",
                "text": "Khái niệm có thể đổi nghĩa linh hoạt trong bài viết"
              },
              {
                "id": "d",
                "text": "Quy nạp luôn chính xác hơn diễn dịch"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Không thể đồng thời khẳng định cả A và ¬A cùng đúng trong cùng một bối cảnh."
          },
          {
            "id": "crt_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Mục tiêu chính của kỹ thuật **5 Whys** trong giải quyết vấn đề là gì?",
            "options": [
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
              },
              {
                "id": "d",
                "text": "Thay thế hoàn toàn việc thu thập dữ liệu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "5 Whys giúp truy ngược chuỗi nhân–quả tới nguyên nhân gốc rễ để xử lý triệt để."
          },
          {
            "id": "crt_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Trong kỹ thuật **6 Chiếc mũ Tư duy (Edward de Bono)**, khi cả nhóm cùng đội **Mũ Đen**, mọi người tập trung vào điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Đưa ra thật nhiều ý tưởng sáng tạo không giới hạn"
              },
              {
                "id": "b",
                "text": "Phân tích rủi ro, điểm yếu và các trở ngại tiềm ẩn một cách thận trọng"
              },
              {
                "id": "c",
                "text": "Chia sẻ cảm xúc cá nhân trực giác"
              },
              {
                "id": "d",
                "text": "Liệt kê số liệu thống kê thuần túy"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mũ Đen đại diện cho tư duy phản biện thận trọng, soi chiếu rủi ro và lỗ hổng của phương án."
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
            "explanation": "Đạo đức học thuật yêu cầu sự trung thực, trích dẫn đúng ngữ cảnh và tôn trọng quyền tác giả."
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 3
    }
  ],
  "announcements": [
    {
      "id": "crt_ann_welcome",
      "classId": "public_lms_critical_078515",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Tư duy Phản biện (078515)!",
      "content": "Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.1 (2 Tín chỉ • 5 Chương • Đề cương 078515), tích hợp 5 video YouTube học thuật (TED-Ed, CrashCourse, Wi-Phi, HBR), giáo trình Mở Open Textbook Library & Stanford SEP, 30 Flashcards, 36 câu Quiz tính giờ và 2 Bài tập Rubric. Hãy bắt đầu từ Tổng quan & Chương 1!",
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
