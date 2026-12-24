<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Kinh tế Quốc tế (000838)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/internationalEconomicsLmsSeed.ts (5 modules, 28 published items).
 */

function ensureInternationalEconomicsFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_intecon_000838';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['int_i04_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'INTECON_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_intecon_000838",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "000838",
    "title": "Kinh tế Quốc tế (000838) — Khóa học Mở Miễn phí",
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 000838 • 3 Tín chỉ • 4 Chương). Tích hợp bài giảng định dạng học thuật Rich Markdown + KaTeX, 5 video YouTube học thuật (CrashCourse, MRU, Jacob Clifford, Revision Village), giáo trình Mở Open Textbook Library & Cổng WTO/VCCI, 26 Flashcards, 55 câu Quiz tính giờ và 2 bài tập Rubric (RUB018b & RUB011).",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "INTE01",
    "coverTheme": "slate-midnight",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "45 giờ lý thuyết + 105 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1, K2): Trình bày được các khái niệm Kinh tế quốc tế, thương mại quốc tế, đầu tư quốc tế, kinh tế đối ngoại và liên kết kinh tế quốc tế.",
        "CLO2 (K3): Phân tích được giá trị, đóng góp, nguyên nhân, lợi ích và thách thức của thương mại quốc tế, đầu tư quốc tế và kinh tế đối ngoại.",
        "CLO3 (K4): Giới thiệu được các liên kết kinh tế quốc tế điển hình (WTO, ASEAN, EU, CPTPP) và thuyết trình bài học hội nhập kinh tế quốc tế.",
        "CLO4 (S1): Hoàn thiện kỹ năng làm việc cá nhân, nhóm chuyên nghiệp, hiệu quả trong quá trình tìm hiểu các liên kết quốc tế.",
        "CLO5 (S1): Thực hành kỹ năng giải quyết vấn đề nhằm đưa ra các giải pháp hiệu quả trong thương mại và hội nhập.",
        "CLO6 (A1): Ý thức về vai trò và trách nhiệm của nhà quản trị đối với doanh nghiệp và Đất nước trong thời kỳ hội nhập KTQT."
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
          "week": "Tuần 1 (20g)",
          "topic": "Chương 1: Những Vấn đề Chung về Kinh tế Quốc tế",
          "activity": "Video CrashCourse #15 + Toàn cầu hóa & TMQT + Flashcards + Quiz C1"
        },
        {
          "week": "Tuần 2–3 (35g)",
          "topic": "Chương 2 (Phần A): Lý thuyết TMQT & Chính sách Tự do hóa",
          "activity": "Video MRU + Lợi thế tuyệt đối, So sánh (Ricardo), H–O & Krugman + Quiz C2A"
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 2 (Phần B): Chính sách Bảo hộ — Thuế quan & Phi thuế quan",
          "activity": "Video Jacob Clifford + Thuế quan, Hạn ngạch, TBT/SPS + 8 Flashcards + Quiz C2B"
        },
        {
          "week": "Tuần 5–7 (45g)",
          "topic": "Chương 3: Đầu tư Quốc tế (FDI/FPI/ODA) & Di chuyển Lao động",
          "activity": "Video FDI + Mô hình OLI + Flashcards + Quiz C3 + Bài tập Thuyết trình (RUB018b)"
        },
        {
          "week": "Tuần 8–9 (35g)",
          "topic": "Chương 4: Liên kết Kinh tế Quốc tế (WTO, ASEAN, EU, CPTPP)",
          "activity": "Video Economic Integration + Flashcards + Quiz C4 + Bài tập Nhóm FTA (RUB011) + Đề Cuối kỳ (16 câu)"
        }
      ],
      "capstoneScenario": {
        "title": "Chiến lược Xuất khẩu & Tận dụng Ưu đãi FTA (EVFTA / CPTPP / RCEP) cho một Ngành hàng Việt Nam",
        "description": "Xuyên suốt 4 chương, bạn chọn 1 ngành hàng xuất khẩu chủ lực của Việt Nam (VD: Dệt may, Thủy sản, Gỗ & Nội thất, Điện tử hoặc Nông sản chế biến) để phân tích lợi thế so sánh, rào cản thuế quan/phi thuế quan (CBAM, TBT/SPS), dòng vốn FDI vào chuỗi cung ứng và đề xuất chiến lược tận dụng quy tắc xuất xứ (C/O) trong các FTA thế hệ mới.",
        "deliverables": [
          "Slide Thuyết trình phân tích dòng vốn FDI hoặc chuỗi giá trị xuất khẩu ngành hàng (Rubric RUB018b — 20%)",
          "Hồ sơ nhóm so sánh WTO, ASEAN, EU & CPTPP cho doanh nghiệp Việt Nam (Rubric RUB011)",
          "Đề Ôn tập Tổng hợp Cuối kỳ 16 câu bao phủ 4 chương & 6 CLOs (≥ 60%)"
        ]
      },
      "resourcePortals": [
        {
          "name": "International Economics: Theory & Policy (OTL)",
          "url": "https://open.umn.edu/opentextbooks/textbooks/international-economics-theory-and-policy",
          "category": "Giáo trình OER"
        },
        {
          "name": "OpenStax Macroeconomics 3e (Trade)",
          "url": "https://openstax.org/details/books/principles-macroeconomics-3e",
          "category": "Giáo trình OER"
        },
        {
          "name": "LibreTexts Economics Bookshelf",
          "url": "https://socialsci.libretexts.org/Bookshelves/Economics",
          "category": "Giáo trình OER"
        },
        {
          "name": "World Trade Organization (WTO)",
          "url": "https://www.wto.org/",
          "category": "Tổ chức Quốc tế"
        },
        {
          "name": "Trung tâm WTO & Hội nhập (VCCI)",
          "url": "https://trungtamwto.vn/",
          "category": "Hội nhập VN"
        },
        {
          "name": "European Union Official Portal",
          "url": "https://european-union.europa.eu/index_en",
          "category": "Liên kết Khu vực"
        },
        {
          "name": "FRED Economic Data (St. Louis Fed)",
          "url": "https://fred.stlouisfed.org/",
          "category": "Số liệu Quốc tế"
        }
      ]
    },
    "createdAt": "2026-12-24T03:27:32.229Z",
    "updatedAt": "2026-12-24T03:27:32.229Z"
  },
  "modules": [
    {
      "id": "int_m00",
      "classId": "public_lms_intecon_000838",
      "title": "Tổng quan & Định hướng học tập (000838)",
      "description": "Lộ trình 9 tuần (150 giờ), giáo trình Mở Open Textbook Library, Cổng WTO/VCCI và quy chế đánh giá 20–20–60.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z"
    },
    {
      "id": "int_m01",
      "classId": "public_lms_intecon_000838",
      "title": "Chương 1: Những Vấn đề Chung về Kinh tế Quốc tế",
      "description": "Tuần 1 • 20 giờ • CLO1–CLO6 • Khái quát KTQT, Xu hướng toàn cầu hóa & Mậu dịch quốc tế",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z"
    },
    {
      "id": "int_m02",
      "classId": "public_lms_intecon_000838",
      "title": "Chương 2: Thương mại Quốc tế — Lý thuyết, Tự do hóa & Bảo hộ",
      "description": "Tuần 2–4 • 50 giờ • CLO1, CLO2, CLO3, CLO6 • Ricardo, H–O, Krugman, Thuế quan & Hàng rào phi thuế quan",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z"
    },
    {
      "id": "int_m03",
      "classId": "public_lms_intecon_000838",
      "title": "Chương 3: Đầu tư Quốc tế & Di chuyển Lao động Quốc tế",
      "description": "Tuần 5–7 • 45 giờ • CLO1, CLO2, CLO3, CLO6 • OLI, FDI/FPI/ODA, Lao động quốc tế & Thuyết trình (RUB018b)",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z"
    },
    {
      "id": "int_m04",
      "classId": "public_lms_intecon_000838",
      "title": "Chương 4: Liên kết Kinh tế Quốc tế (WTO, ASEAN, EU, CPTPP)",
      "description": "Tuần 8–9 • 35 giờ • CLO1–CLO6 • 5 cấp độ liên kết, Bài tập nhóm FTA (RUB011) & Đề Tổng hợp Cuối kỳ",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i00_guide",
      "moduleId": "int_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn lộ trình học 9 tuần & Quy chế đánh giá 20–20–60",
      "summary": "Cách tự học 150 giờ theo đề cương 000838 với 4 chương và 13 bài giảng ngắn.",
      "contentText": "> Câu hỏi của khóa học: **vì sao các nước vừa muốn buôn bán với nhau, vừa dựng rào cản với nhau?**\n\n## 1. Học phần này có gì?\n\nHọc phần Kinh tế quốc tế (000838) có 3 tín chỉ, tổng **150 giờ** trong 9 tuần: 45 giờ trên lớp và 105 giờ tự học.\n\n| Tuần | Nội dung | Bài giảng |\n| :--- | :--- | :--- |\n| 1 | Chương 1: Những vấn đề chung | 1.1, 1.2 |\n| 2 đến 4 | Chương 2: Thương mại quốc tế | 2.1 đến 2.5 |\n| 5 đến 7 | Chương 3: Đầu tư quốc tế và di chuyển lao động | 3.1 đến 3.3 |\n| 8 đến 9 | Chương 4: Liên kết kinh tế quốc tế | 4.1 đến 4.3 |\n\n## 2. Mỗi tuần học thế nào?\n\n1. **Đọc câu hỏi đầu bài** và thử trả lời trước khi đọc tiếp.\n2. **Xem video**, đọc bài, tự làm lại các ví dụ bằng tay.\n3. **Lật flashcard** sau một ngày để nhớ lâu hơn.\n4. **Làm quiz.** Câu sai nằm trong *Sổ câu làm sai* để ôn lại.\n5. **Tra số liệu mới.** Thuế quan và hiệp định thay đổi nhanh. Các số trong bài đều ghi thời điểm.\n\n## 3. Dự án xuyên suốt\n\nChọn **một ngành hàng xuất khẩu** ngay từ tuần 1 và dùng cho cả khóa: chương 1 mô tả ngành, chương 2 phân tích lợi thế và rào cản, chương 3 xem dòng vốn FDI, chương 4 tìm cách tận dụng hiệp định.\n\n> [!NOTE] Đánh giá theo đề cương\n> **Đánh giá thường xuyên 20%:** chuyên cần và làm việc nhóm.\n> **Giữa kỳ 20%:** thuyết trình nhóm.\n> **Cuối kỳ 60%:** bài thi kết thúc học phần.\n> **Chứng nhận trên hệ thống:** hoàn thành từ 80% học liệu và điểm tổng kết từ 4,0.\n\n## 4. Tài liệu\n\n- Giáo trình theo đề cương: Đỗ Đức Bình và Ngô Thị Tuyết Mai, *Giáo trình Kinh tế quốc tế*; Salvatore; Carbaugh; Krugman, Obstfeld và Melitz.\n- Học liệu mở: [International Economics: Theory and Policy](https://open.umn.edu/opentextbooks/textbooks/international-economics-theory-and-policy), [Trung tâm WTO và Hội nhập, VCCI](https://trungtamwto.vn/).",
      "config": {},
      "estimatedMinutes": 15,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://open.umn.edu/opentextbooks/textbooks/international-economics-theory-and-policy",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i00_oer_book",
      "moduleId": "int_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình Mở Quốc tế: International Economics — Theory and Policy (CC-BY)",
      "summary": "Giáo trình Kinh tế Quốc tế chuẩn đại học miễn phí hợp pháp trên Open Textbook Library.",
      "contentText": "Giáo trình [International Economics: Theory and Policy](https://open.umn.edu/opentextbooks/textbooks/international-economics-theory-and-policy) (Open Textbook Library) bao phủ đầy đủ mô hình Ricardo, Heckscher–Ohlin, thuế quan, hạn ngạch, đầu tư trực tiếp nước ngoài và liên kết kinh tế khu vực.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://trungtamwto.vn/",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i00_vcci",
      "moduleId": "int_m00",
      "itemType": "DOCUMENT",
      "title": "Cổng Tra cứu Hiệp định Thương mại Tự do: Trung tâm WTO & Hội nhập (VCCI)",
      "summary": "Kho dữ liệu tiếng Việt chính thức về WTO, CPTPP, EVFTA, RCEP, thuế suất ưu đãi và quy tắc xuất xứ cho doanh nghiệp Việt Nam.",
      "contentText": "Truy cập [Trung tâm WTO & Hội nhập VCCI](https://trungtamwto.vn/) kết hợp trang chính thức [World Trade Organization (WTO)](https://www.wto.org/) để tra cứu biểu thuế FTA và các vụ kiện phòng vệ thương mại thực tế.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=geoe-6NBy10",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i01_art",
      "moduleId": "int_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Kinh tế quốc tế nghiên cứu điều gì?",
      "summary": "Bốn dòng chảy nối các nền kinh tế, kinh tế đối ngoại và những xu hướng đang đổi luật chơi.",
      "contentText": "> Câu hỏi của bài: **chiếc điện thoại ghi \"Made in Vietnam\" có thật sự là hàng Việt Nam?**\n\nHọc xong bài này, bạn giải thích được kinh tế quốc tế nghiên cứu gì, phân biệt với kinh tế đối ngoại và nêu được các xu hướng chính *(CLO1, CLO2)*.\n\n## 1. Kinh tế quốc tế và kinh tế đối ngoại\n\n**Kinh tế quốc tế** nghiên cứu sự phụ thuộc lẫn nhau giữa các nền kinh tế. Nó nhìn từ **trên cao**, xem cả hệ thống.\n\n**Kinh tế đối ngoại** là các quan hệ kinh tế của **một nước** với bên ngoài. Nó đứng từ phía nước đó. Khi nói \"kinh tế đối ngoại của Việt Nam\", ta nói về xuất nhập khẩu, thu hút đầu tư, vay và viện trợ, hợp tác lao động của Việt Nam.\n\nKhác với buôn bán trong nước, giao dịch quốc tế có thêm **biên giới**: hai đồng tiền, hai hệ thống luật, thuế quan và hàng rào kỹ thuật.\n\n## 2. Bốn dòng chảy\n\n| Dòng chảy | Ví dụ | Học ở |\n| :--- | :--- | :--- |\n| Hàng hóa và dịch vụ | Xuất khẩu tôm, bán phần mềm cho khách Nhật | Chương 2 |\n| Vốn | Tập đoàn nước ngoài xây nhà máy ở Bắc Ninh | Chương 3 |\n| Lao động | Điều dưỡng viên sang Đức làm việc | Chương 3 |\n| Công nghệ và tiền tệ | Mua bản quyền, thanh toán bằng USD | Xen kẽ |\n\nCác dòng chảy này nối với nhau. Vốn FDI vào kéo theo nhập khẩu máy móc, rồi tạo ra xuất khẩu.\n\n> [!EXAMPLE] Ví dụ 1: Ai kiếm được bao nhiêu từ một chiếc điện thoại?\n> Một điện thoại xuất xưởng tại Việt Nam với giá 200 USD. Các con số là giả định để học.\n> **Chip và bộ nhớ nhập từ Hàn Quốc, Đài Loan:** 90 USD. **Màn hình nhập khẩu:** 40 USD. **Linh kiện khác nhập khẩu:** 30 USD.\n> **Phần làm tại Việt Nam:** lương, điện, bao bì, lợi nhuận nhà máy là 40 USD.\n> **Thống kê xuất khẩu của Việt Nam ghi:** 200 USD.\n> **Giá trị gia tăng trong nước:** $40/200 = 20\\%$.\n> **Kết luận:** \"Made in Vietnam\" cho biết nơi hoàn thiện, không cho biết nơi tạo ra phần lớn giá trị.\n\nĐó là **chuỗi giá trị toàn cầu**: mỗi công đoạn đặt ở nơi làm hiệu quả nhất. Câu hỏi quan trọng cho Việt Nam không chỉ là xuất khẩu bao nhiêu, mà là **giữ lại được bao nhiêu**.\n\n## 3. Năm xu hướng đang đổi luật chơi\n\n1. **Toàn cầu hóa chậm lại và chọn lọc hơn.** Doanh nghiệp vẫn sản xuất xuyên biên giới nhưng cân nhắc rủi ro chính trị.\n2. **Dịch chuyển chuỗi cung ứng.** Nhiều hãng giữ nhà máy ở Trung Quốc và mở thêm ở nước khác, gọi là \"Trung Quốc cộng một\".\n3. **Khu vực hóa.** Các nước ký hiệp định theo nhóm vì đàm phán toàn cầu rất khó.\n4. **Bảo hộ quay lại.** Thuế quan được dùng cho cả mục tiêu công nghiệp và an ninh.\n5. **Xanh hóa và số hóa.** Carbon và dữ liệu trở thành điều kiện buôn bán.\n\n> [!EXAMPLE] Ví dụ 2: Một tin tức, bốn dòng chảy\n> **Tin giả định:** \"Hãng đồ chơi châu Âu xây nhà máy 1 tỷ USD tại phía Nam, dùng điện mặt trời, bán sang các nước châu Á.\"\n> **Vốn:** FDI đi vào.\n> **Công nghệ:** dây chuyền tự động, quy trình quản lý.\n> **Lao động:** chuyên gia nước ngoài sang, kỹ sư Việt đi đào tạo.\n> **Hàng hóa:** nhập máy và hạt nhựa, xuất đồ chơi.\n> **Xu hướng liên quan:** dịch chuyển chuỗi cung ứng, xanh hóa, khu vực hóa.\n> **Câu hỏi của nhà quản trị Việt Nam:** nhà máy này cần khuôn mẫu, bao bì, vận tải gì mà doanh nghiệp trong nước làm được?\n\n## 4. Vì sao sinh viên kinh tế cần quan tâm?\n\nBạn có thể làm ở một công ty chưa từng xuất khẩu, nhưng giá xăng, lãi suất, đơn hàng của khách và cả đối thủ trên sàn thương mại điện tử đều chịu tác động từ bên ngoài. Hiểu kinh tế quốc tế giúp bạn chuẩn bị thay vì chỉ phản ứng.\n\n## Tự kiểm tra trước khi sang bài sau\n\nMột nhà máy xuất khẩu áo trị giá 10 triệu USD, trong đó vải và phụ liệu nhập khẩu là 6,5 triệu. Giá trị gia tăng trong nước chiếm bao nhiêu phần trăm?\n\n*Đáp án: 3,5/10 = 35%, nếu các yếu tố còn lại đều ở trong nước.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i01_art2",
      "moduleId": "int_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Đọc số liệu thương mại quốc tế",
      "summary": "Tính cán cân thương mại, độ mở, tỷ lệ trao đổi và hiểu đúng giới hạn của từng chỉ tiêu.",
      "contentText": "> Câu hỏi của bài: **một nước xuất siêu có phải là đang \"thắng\", nhập siêu là đang \"thua\"?**\n\nHọc xong bài này, bạn tính được ba chỉ tiêu cơ bản và đọc số liệu của Việt Nam mà không vội kết luận *(CLO1, CLO2, CLO5)*.\n\n## 1. Cán cân thương mại\n\n$$NX = X - M$$\n\n$NX$ dương là **xuất siêu**, âm là **nhập siêu**. Cần nói rõ đang tính hàng hóa hay cả dịch vụ.\n\nXuất siêu không tự động là tốt. Một nước nhập siêu vì **nhập máy móc** để mở rộng sản xuất có thể đang lớn mạnh. Một nước xuất siêu vì kinh tế trong nước suy yếu, dân không mua hàng nhập, thì không có gì để mừng. Vậy câu trả lời cho câu hỏi đầu bài là: chưa biết, phải xem **lý do**.\n\n## 2. Độ mở thương mại\n\n$$\\text{Độ mở} = \\frac{X + M}{GDP} \\times 100\\%$$\n\nĐộ mở có thể vượt 100% vì X và M là **doanh thu**, có tính trùng linh kiện nhập khẩu, còn GDP là **giá trị gia tăng**. Độ mở 180% không có nghĩa là nước đó bán ra ngoài nhiều hơn những gì mình làm ra.\n\n> [!TIP] Góc nhìn Việt Nam: độ mở khoảng 181% và ai đang xuất khẩu\n> Năm 2025, xuất khẩu hàng hóa đạt 475,04 tỷ USD, nhập khẩu 455,01 tỷ USD, GDP khoảng 514 tỷ USD.\n> **Độ mở:** $(475{,}04 + 455{,}01)/514 \\approx 181\\%$. **Xuất siêu hàng hóa:** 20,03 tỷ USD. Riêng **dịch vụ** nhập siêu 10,23 tỷ USD.\n> Khu vực có vốn đầu tư nước ngoài chiếm 77,3% kim ngạch xuất khẩu. Điều này cho thấy sức hút của Việt Nam, đồng thời cho thấy doanh nghiệp trong nước còn nhiều chỗ để vươn lên.\n> Nguồn: [Cục Thống kê, báo cáo năm 2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).\n\nSang 9 tháng năm 2026, cán cân đã đổi chiều: xuất khẩu 434,30 tỷ USD, nhập khẩu 453,72 tỷ USD, tức nhập siêu 19,42 tỷ USD ([Cục Thống kê](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/10/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iii-va-9-thang-nam-2026/)). Trước khi lo lắng, hãy hỏi: nhập thêm thứ gì, để làm gì?\n\n## 3. Tỷ lệ trao đổi\n\n$$TOT = \\frac{P_X}{P_M} \\times 100$$\n\n$P_X$ và $P_M$ là **chỉ số giá** xuất khẩu và nhập khẩu. TOT tăng nghĩa là một đơn vị hàng xuất đổi được nhiều hàng nhập hơn.\n\n> [!EXAMPLE] Ví dụ 1: Nước bán gạo, mua điện thoại\n> **Năm gốc:** gạo 500 USD một tấn, điện thoại 250 USD một chiếc. Một tấn gạo đổi 2 điện thoại.\n> **Năm nay:** gạo 550 USD, điện thoại 220 USD.\n> **Chỉ số giá:** $P_X = 110$, $P_M = 88$.\n> **TOT:** $110/88 \\times 100 = 125$. Tỷ lệ trao đổi cải thiện 25%.\n> **Kiểm tra bằng hiện vật:** $550/220 = 2{,}5$ điện thoại cho một tấn gạo, tăng đúng 25%.\n> **Cẩn thận:** nếu gạo tăng giá vì mất mùa thì TOT đẹp lên nhưng thu nhập nông dân có thể vẫn giảm do bán được ít hơn.\n\n## 4. Cơ cấu và mức tập trung\n\nHai nước cùng xuất 100 tỷ USD có thể chịu rủi ro rất khác nhau. Hãy xem ba tỷ trọng: theo **mặt hàng**, theo **thị trường** và theo **thành phần doanh nghiệp**.\n\n> [!EXAMPLE] Ví dụ 2: Đo rủi ro thị trường\n> **Dữ liệu 2025:** xuất khẩu sang Hoa Kỳ 153,2 tỷ USD trong tổng 475,04 tỷ.\n> **Tỷ trọng:** $153{,}2/475{,}04 \\approx 32{,}3\\%$.\n> **Tình huống giả định:** một cú sốc làm xuất khẩu sang Hoa Kỳ giảm 15%, các thị trường khác không đổi.\n> **Tổng xuất khẩu giảm:** $15\\% \\times 32{,}3\\% \\approx 4{,}8\\%$, tương đương 23 tỷ USD.\n> **Mức này lớn hơn** toàn bộ thặng dư hàng hóa của năm.\n> **Bài học quản trị:** đa dạng hóa thị trường là một dạng bảo hiểm. Nó tốn chi phí lúc bình thường và quý giá lúc có biến động.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Tính độ mở bằng X trừ M.** Độ mở dùng tổng hai chiều.\n> **So sánh X/GDP rồi nói \"95% GDP là xuất khẩu\".** X không phải là một phần của GDP theo cách đó, vì có giá trị nhập khẩu bên trong.\n> **Nhầm TOT với cán cân thương mại.** TOT là tỷ lệ giá, không phải chênh lệch kim ngạch.\n\n## Tự kiểm tra cuối chương\n\nGDP 300 tỷ USD, X = 210, M = 225. Giá xuất khẩu tăng 4%, giá nhập khẩu tăng 10%. Tính cán cân, độ mở và TOT.\n\n*Đáp án: nhập siêu 15 tỷ USD; độ mở 145%; TOT = 104/110 × 100 ≈ 94,5, xấu đi.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [International Economics: Theory and Policy](https://open.umn.edu/opentextbooks/textbooks/international-economics-theory-and-policy), chương mở đầu.\n- [Globalization explained](https://www.youtube.com/watch?v=JJ0nFD19eT8), video ngắn.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i01_fc",
      "moduleId": "int_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Tổng quan Kinh tế Quốc tế (6 thẻ)",
      "summary": "Ghi nhớ 4 dòng chảy KTQT, Độ mở thương mại, Cán cân thương mại, Terms of Trade và GVC.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "int_fc01_1",
            "front": "Công thức tính Độ mở thương mại (Trade Openness) của một quốc gia?",
            "back": "Độ mở thương mại = [(Xuất khẩu X + Nhập khẩu M) / GDP] × 100%. Giá trị này có thể lớn hơn 100%."
          },
          {
            "id": "int_fc01_2",
            "front": "Tỷ lệ trao đổi (Terms of Trade — TOT) được tính như thế nào?",
            "back": "TOT = (Chỉ số giá xuất khẩu P_X / Chỉ số giá nhập khẩu P_M) × 100. TOT tăng có nghĩa là điều kiện thương mại được cải thiện."
          },
          {
            "id": "int_fc01_3",
            "front": "Chuỗi giá trị toàn cầu (Global Value Chain — GVC) là gì?",
            "back": "Sự phân tách các công đoạn sản xuất một sản phẩm (R&D, linh kiện, lắp ráp, phân phối) sang nhiều quốc gia khác nhau nhằm tối ưu chi phí và lợi thế."
          },
          {
            "id": "int_fc01_4",
            "front": "Cơ chế điều chỉnh biên giới carbon (CBAM) của EU tác động gì đến xuất khẩu?",
            "back": "Đánh thuế/phí carbon lên hàng nhập khẩu phát thải cao (thép, xi măng, nhôm, phân bón...), buộc doanh nghiệp xuất khẩu phải xanh hóa sản xuất."
          },
          {
            "id": "int_fc01_5",
            "front": "Xuất siêu (Trade Surplus) và Nhập siêu (Trade Deficit) khác nhau thế nào?",
            "back": "Xuất siêu khi X > M (cán cân thương mại dương); Nhập siêu khi X < M (cán cân thương mại âm)."
          },
          {
            "id": "int_fc01_6",
            "front": "Xu hướng \"China+1\" trong chuỗi cung ứng toàn cầu mang lại cơ hội gì cho Việt Nam?",
            "back": "Các tập đoàn đa quốc gia đa dạng hóa nhà máy ngoài Trung Quốc sang Đông Nam Á, giúp Việt Nam thu hút mạnh FDI công nghệ và mở rộng xuất khẩu."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i01_quiz",
      "moduleId": "int_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Tổng quan Kinh tế Quốc tế (8 câu • 14 phút)",
      "summary": "Kiểm tra khái niệm KTQT, độ mở thương mại, tỷ lệ trao đổi (TOT) và xu hướng toàn cầu hóa.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "int_q01_1",
            "type": "SINGLE_CHOICE",
            "content": "Một quốc gia có $\\text{GDP} = 400$ tỷ USD, xuất khẩu $X = 320$ tỷ USD và nhập khẩu $M = 280$ tỷ USD. Độ mở thương mại của quốc gia đó là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "10%"
              },
              {
                "id": "b",
                "text": "70%"
              },
              {
                "id": "d",
                "text": "150%"
              },
              {
                "id": "c",
                "text": "80%"
              }
            ],
            "correctOptionIds": [
              "d"
            ],
            "explanation": "Độ mở thương mại $= \\frac{320 + 280}{400} \\times 100\\% = 150\\%$.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "int_q01_2",
            "type": "SINGLE_CHOICE",
            "content": "Nếu chỉ số giá xuất khẩu của một nước tăng từ 100 lên 120 trong khi chỉ số giá nhập khẩu giữ nguyên ở 100, thì **Tỷ lệ trao đổi (Terms of Trade — TOT)** thay đổi thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Cải thiện (tăng lên 120): nước này đổi được nhiều hàng nhập khẩu hơn cho mỗi đơn vị xuất khẩu"
              },
              {
                "id": "d",
                "text": "Gây thâm hụt cán cân thương mại ngay lập tức"
              },
              {
                "id": "b",
                "text": "Xấu đi (giảm xuống 83.3)"
              },
              {
                "id": "c",
                "text": "Không thay đổi"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "$\\text{TOT} = (120 / 100) \\times 100 = 120$, tỷ lệ trao đổi cải thiện 20%.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "int_q01_3",
            "type": "SINGLE_CHOICE",
            "content": "Thách thức lớn nhất đối với một nền kinh tế có độ mở thương mại rất cao (như Việt Nam $> 160\\%$ GDP) là gì?",
            "options": [
              {
                "id": "d",
                "text": "Bắt buộc phải nhập siêu liên tục"
              },
              {
                "id": "b",
                "text": "Dễ chịu tác động lan truyền nhanh khi kinh tế thế giới suy giảm hoặc chuỗi cung ứng đứt gãy"
              },
              {
                "id": "a",
                "text": "Không thể thu hút vốn FDI"
              },
              {
                "id": "c",
                "text": "Không được tham gia các hiệp định FTA"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Độ mở cao giúp tận dụng tăng trưởng toàn cầu nhưng cũng làm tăng mức độ nhạy cảm với cú sốc bên ngoài.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "int_q01_4",
            "type": "SINGLE_CHOICE",
            "content": "Cơ chế **CBAM** do Liên minh châu Âu (EU) áp dụng liên quan trực tiếp đến xu hướng nào của kinh tế quốc tế?",
            "options": [
              {
                "id": "d",
                "text": "Cấm thương mại điện tử xuyên biên giới"
              },
              {
                "id": "a",
                "text": "Miễn hoàn toàn thuế cho hàng công nghiệp nặng"
              },
              {
                "id": "c",
                "text": "Cố định tỷ giá hối đoái toàn cầu theo bản vị vàng"
              },
              {
                "id": "b",
                "text": "Chuyển đổi xanh & định giá phát thải carbon đối với hàng nhập khẩu"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "CBAM (Carbon Border Adjustment Mechanism) là cơ chế điều chỉnh biên giới carbon nhằm thúc đẩy giảm phát thải.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "int_q01_5",
            "type": "SINGLE_CHOICE",
            "content": "Hoạt động nào sau đây minh họa rõ nhất cho **Chuỗi giá trị toàn cầu (Global Value Chain — GVC)**?",
            "options": [
              {
                "id": "b",
                "text": "Một hãng điện thoại thiết kế ở Mỹ, sản xuất màn hình ở Hàn Quốc, lắp ráp ở Việt Nam và phân phối toàn cầu"
              },
              {
                "id": "a",
                "text": "Một nông trại tự trồng và bán rau tại chợ địa phương"
              },
              {
                "id": "c",
                "text": "Một quốc gia tự cung tự cấp 100% lương thực và đóng cửa biên giới"
              },
              {
                "id": "d",
                "text": "Chính phủ tăng thuế thu nhập cá nhân trong nước"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Phân công từng công đoạn từ R&D đến sản xuất linh kiện và lắp ráp ở nhiều quốc gia là đặc trưng của GVC.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "int_q01_6",
            "type": "SINGLE_CHOICE",
            "content": "Một nền kinh tế ghi nhận xuất khẩu $X = 180$ tỷ USD và nhập khẩu $M = 205$ tỷ USD trong năm. Trạng thái cán cân thương mại là gì?",
            "options": [
              {
                "id": "a",
                "text": "Xuất siêu 25 tỷ USD"
              },
              {
                "id": "c",
                "text": "Cân bằng thương mại"
              },
              {
                "id": "b",
                "text": "Nhập siêu (thâm hụt thương mại) 25 tỷ USD"
              },
              {
                "id": "d",
                "text": "Thặng dư ngân sách 25 tỷ USD"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$NX = X - M = 180 - 205 = -25$ tỷ USD → Nhập siêu (thâm hụt thương mại) 25 tỷ USD.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "int_q01_7",
            "type": "SINGLE_CHOICE",
            "content": "Nước A nhập siêu 8 tỷ USD, trong đó phần tăng thêm chủ yếu là máy móc cho nhà máy mới. Nhận định nào hợp lý nhất?",
            "options": [
              {
                "id": "b",
                "text": "Chắc chắn là khủng hoảng vì nhập siêu luôn xấu"
              },
              {
                "id": "d",
                "text": "GDP của nước A phải âm"
              },
              {
                "id": "c",
                "text": "Nên cấm nhập khẩu máy móc"
              },
              {
                "id": "a",
                "text": "Có thể là dấu hiệu mở rộng sản xuất, cần theo dõi xuất khẩu các năm sau"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cần xem nhập khẩu để làm gì. Nhập tư liệu sản xuất có thể tạo ra năng lực xuất khẩu về sau.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          },
          {
            "id": "int_q01_8",
            "type": "SINGLE_CHOICE",
            "content": "Doanh nghiệp bán 70% sản lượng sang một thị trường duy nhất. Nếu đơn hàng từ thị trường này giảm 20% và nơi khác không đổi, tổng sản lượng bán ra giảm bao nhiêu?",
            "options": [
              {
                "id": "b",
                "text": "20%"
              },
              {
                "id": "a",
                "text": "14%"
              },
              {
                "id": "c",
                "text": "50%"
              },
              {
                "id": "d",
                "text": "90%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tổng giảm = 70% × 20% = 14%. Tính thử như vậy giúp nhà quản trị quyết định mức đa dạng hóa thị trường.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=4rUfoU04QJM",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i02a_art",
      "moduleId": "int_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Từ vàng bạc đến lợi thế so sánh",
      "summary": "Chủ nghĩa trọng thương, lợi thế tuyệt đối của Smith và lợi thế so sánh của Ricardo qua ví dụ bằng số.",
      "contentText": "> Câu hỏi của bài: **một nước làm thứ gì cũng kém hơn nước khác thì còn gì để bán?**\n\nHọc xong bài này, bạn tính được chi phí cơ hội, xác định lợi thế so sánh và khoảng tỷ lệ trao đổi có lợi *(CLO1, CLO2)*.\n\n## 1. Chủ nghĩa trọng thương\n\nThế kỷ 16 đến 18, nhiều nhà cầm quyền châu Âu cho rằng của cải là vàng bạc. Muốn giàu thì phải xuất nhiều, nhập ít. Theo cách nhìn này, thương mại là trò chơi **có tổng bằng không**: tôi được thì anh mất.\n\nĐiểm yếu: vàng không ăn được. Mức sống phụ thuộc vào hàng hóa và dịch vụ mà người dân dùng. Dù vậy, lối nghĩ này vẫn còn trong nhiều phát biểu thời nay.\n\n## 2. Lợi thế tuyệt đối (Adam Smith, 1776)\n\nMỗi nước nên làm mặt hàng mà mình làm **năng suất hơn**, rồi trao đổi. Cả hai cùng có nhiều hàng hơn. Lý thuyết này rất hợp lý nhưng để lại câu hỏi ở đầu bài: nếu một nước kém ở **mọi** mặt hàng thì sao?\n\n## 3. Lợi thế so sánh (David Ricardo, 1817)\n\nCâu trả lời nằm ở **chi phí cơ hội**. Để làm thêm một đơn vị hàng này, bạn phải bỏ bao nhiêu hàng kia? Nước có chi phí cơ hội **thấp hơn** thì có lợi thế so sánh.\n\nHình dung một luật sư giỏi đánh máy nhanh hơn thư ký. Luật sư vẫn nên thuê thư ký, vì mỗi giờ tự đánh máy là mất một giờ tư vấn đắt tiền.\n\n> [!EXAMPLE] Ví dụ 1: Việt Nam và Nhật Bản, áo và linh kiện\n> Một ngày lao động làm được (số giả định): **Việt Nam** 40 áo hoặc 10 linh kiện. **Nhật Bản** 60 áo hoặc 30 linh kiện.\n> **Lợi thế tuyệt đối:** Nhật Bản ở cả hai.\n> **Chi phí cơ hội của 1 linh kiện:** Việt Nam $40/10 = 4$ áo; Nhật Bản $60/30 = 2$ áo.\n> **Chi phí cơ hội của 1 áo:** Việt Nam 0,25 linh kiện; Nhật Bản 0,5 linh kiện.\n> **Lợi thế so sánh:** Việt Nam ở áo, Nhật Bản ở linh kiện.\n> **Khoảng trao đổi cùng có lợi:** 1 linh kiện đổi được từ 2 đến 4 áo.\n\n## 4. Lợi ích đến từ đâu?\n\n> [!EXAMPLE] Ví dụ 2: Đếm lợi ích khi trao đổi\n> Mỗi nước có 100 ngày lao động, ban đầu chia đôi.\n> **Trước thương mại:** Việt Nam 2.000 áo và 500 linh kiện. Nhật Bản 3.000 áo và 1.500 linh kiện. **Tổng:** 5.000 áo, 2.000 linh kiện.\n> **Chuyên môn hóa:** Việt Nam dồn 100 ngày làm 4.000 áo. Nhật Bản dành 75 ngày làm 2.250 linh kiện và 25 ngày làm 1.500 áo.\n> **Tổng mới:** 5.500 áo, 2.250 linh kiện. **Cả hai mặt hàng đều tăng** dù không ai làm thêm giờ nào.\n> **Trao đổi 600 linh kiện lấy 1.800 áo** (tỷ lệ 1 đổi 3).\n> **Việt Nam có:** 2.200 áo, 600 linh kiện, nhiều hơn trước ở cả hai. **Nhật Bản có:** 3.300 áo, 1.650 linh kiện, cũng nhiều hơn ở cả hai.\n\nVậy câu trả lời cho đầu bài: nước kém hơn ở mọi thứ **vẫn có lợi thế so sánh**, chỉ cần chi phí cơ hội khác nhau. Lương thấp hơn chính là cơ chế giúp hàng của nước đó cạnh tranh được dù năng suất thấp hơn.\n\n## 5. Giới hạn của mô hình\n\nRicardo giả định chỉ có lao động, lao động chuyển ngành dễ dàng, không có phí vận chuyển. Thực tế, người thợ may 50 tuổi không thể tuần sau chuyển sang lập trình. Lợi ích chung của quốc gia **không có nghĩa** ai cũng được lợi. Bài sau sẽ bàn kỹ ai được, ai mất.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Chọn nước có số lớn hơn.** Đó là lợi thế tuyệt đối.\n> **Đảo ngược phân số.** Đề cho \"sản lượng một ngày\" thì chi phí cơ hội của A bằng số B chia số A. Đề cho \"số giờ để làm một đơn vị\" thì làm ngược lại: giờ của A chia giờ của B.\n> **Nói một nước có lợi thế so sánh ở cả hai mặt hàng.** Với hai mặt hàng và chi phí cơ hội khác nhau, điều đó không thể xảy ra.\n\n## Tự kiểm tra trước khi sang bài sau\n\nNước A cần 2 giờ làm 1 tấn gạo, 4 giờ làm 1 máy bơm. Nước B cần 5 giờ và 5 giờ. Ai có lợi thế so sánh ở máy bơm?\n\n*Đáp án: chi phí cơ hội của 1 máy bơm là 2 tấn gạo ở A và 1 tấn ở B, nên nước B.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i02a_art2",
      "moduleId": "int_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Lý thuyết hiện đại và ai được, ai mất",
      "summary": "Heckscher–Ohlin, phân phối thu nhập, thương mại nội ngành, vòng đời sản phẩm và mô hình kim cương.",
      "contentText": "> Câu hỏi của bài: **vì sao Đức vừa bán ô tô cho Pháp, vừa mua ô tô của Pháp?**\n\nHọc xong bài này, bạn giải thích được thương mại bằng các lý thuyết hiện đại và phân tích được nhóm nào được lợi, nhóm nào chịu thiệt *(CLO1, CLO2)*.\n\n## 1. Heckscher–Ohlin: bán thứ mình dồi dào\n\nRicardo nói chi phí cơ hội khác nhau nhưng chưa nói **vì sao**. Heckscher và Ohlin trả lời: do **nguồn lực** khác nhau.\n\n- Nước dồi dào lao động xuất khẩu hàng **thâm dụng lao động**.\n- Nước dồi dào vốn xuất khẩu hàng **thâm dụng vốn**.\n\n\"Dồi dào\" là **tương đối**, so bằng tỷ lệ vốn trên lao động, không so tổng số.\n\n> [!EXAMPLE] Ví dụ 1: Ai dồi dào vốn?\n> **Nước P:** 5.000 tỷ USD vốn, 100 triệu lao động. **Nước Q:** 800 tỷ USD vốn, 8 triệu lao động.\n> **Vốn trên lao động:** P là 50.000 USD, Q là 100.000 USD.\n> **Kết luận:** Q dồi dào vốn hơn, dù tổng vốn của P gấp hơn sáu lần.\n> **Dự đoán theo H–O:** Q xuất máy móc, P xuất hàng may mặc.\n\n## 2. Ai được, ai mất?\n\nKhi mở cửa, giá của mặt hàng xuất khẩu tăng. Yếu tố được dùng nhiều trong ngành đó được trả cao hơn. Ở nước dồi dào lao động, **người lao động phổ thông** có xu hướng được lợi, còn chủ vốn trong ngành cạnh tranh với hàng nhập chịu thiệt. Ở nước dồi dào vốn thì ngược lại. Đó là định lý **Stolper–Samuelson**.\n\nĐiều này giải thích vì sao thương mại tự do có lợi cho quốc gia mà vẫn bị phản đối: lợi ích **chia mỏng** cho hàng triệu người mua, thiệt hại **dồn vào** vài ngành và vài vùng.\n\n**Nghịch lý Leontief** (1953): nước Mỹ giàu vốn lại xuất khẩu hàng tương đối thâm dụng lao động. Một cách giải thích là lao động Mỹ có kỹ năng cao, nên kỹ năng phải được coi là một loại vốn.\n\n## 3. Thương mại nội ngành\n\nTrả lời câu hỏi đầu bài: Đức và Pháp có nguồn lực tương tự, H–O không giải thích được. **Lý thuyết thương mại mới** của Paul Krugman đưa ra hai lý do:\n\n- **Lợi thế theo quy mô:** mỗi hãng làm ít mẫu nhưng số lượng lớn thì rẻ hơn.\n- **Người mua thích đa dạng:** có người thích xe Đức, có người thích xe Pháp.\n\nMức độ được đo bằng chỉ số Grubel–Lloyd:\n\n$$GL = 1 - \\frac{|X - M|}{X + M}$$\n\n$GL$ gần 1 là thương mại nội ngành mạnh, gần 0 là chỉ bán hoặc chỉ mua.\n\n> [!EXAMPLE] Ví dụ 2: Tính chỉ số Grubel–Lloyd\n> **Ngành ô tô của nước D:** xuất 60, nhập 40 tỷ USD. $GL = 1 - 20/100 = 0{,}8$.\n> **Ngành dầu thô:** xuất 0, nhập 50 tỷ USD. $GL = 1 - 50/50 = 0$.\n> **Diễn giải:** ô tô là thương mại nội ngành, dầu thô là thương mại liên ngành.\n> **Lưu ý cho Việt Nam:** nhập linh kiện điện tử và xuất hàng điện tử cũng cho GL cao, nhưng đó chủ yếu là **các công đoạn khác nhau của một chuỗi**, không phải trao đổi các thương hiệu khác nhau.\n\n## 4. Hai góc nhìn bổ sung\n\n**Vòng đời sản phẩm** (Vernon): sản phẩm mới ra đời ở nước phát triển, khi đã chuẩn hóa thì chuyển sang nơi chi phí thấp, rồi nước phát minh lại nhập về. TV là ví dụ quen thuộc.\n\n**Mô hình kim cương** (Porter): lợi thế của một ngành đến từ bốn yếu tố: điều kiện sản xuất, nhu cầu trong nước, ngành hỗ trợ, và cạnh tranh giữa các doanh nghiệp. Lợi thế có thể được **xây dựng**, không chỉ do trời cho.\n\n## 5. Dùng lý thuyết nào?\n\n| Hiện tượng | Lý thuyết hợp nhất |\n| :--- | :--- |\n| Nước đang phát triển xuất áo, nhập máy | Heckscher–Ohlin |\n| Hai nước giàu trao đổi ô tô | Thương mại mới |\n| TV chuyển từ Mỹ sang châu Á | Vòng đời sản phẩm |\n| Cụm doanh nghiệp giày da mạnh lên | Kim cương Porter |\n\nKhông lý thuyết nào đúng cho mọi trường hợp. Người phân tích giỏi chọn công cụ theo hiện tượng.\n\n## Tự kiểm tra trước khi sang bài sau\n\nMột nước xuất 30 và nhập 90 tỷ USD hàng điện tử. Tính GL và nhận xét.\n\n*Đáp án: 1 − 60/120 = 0,5, mức trung bình.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i02a_art3",
      "moduleId": "int_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.3: Chính sách thương mại tự do",
      "summary": "Đo lợi ích khi mở cửa, hai nguyên tắc không phân biệt đối xử và cách hỗ trợ người chịu thiệt.",
      "contentText": "> Câu hỏi của bài: **mở cửa làm vài nghìn người mất việc. Có còn nên mở cửa?**\n\nHọc xong bài này, bạn đo được thặng dư thay đổi khi mở cửa và nêu được các công cụ của chính sách tự do hóa *(CLO1, CLO2, CLO6)*.\n\n## 1. Nội dung của tự do hóa\n\nNhà nước giảm dần sự can thiệp vào thương mại: **cắt thuế quan**, bỏ hạn ngạch, đơn giản thủ tục, mở cửa dịch vụ. Có ba con đường: **đơn phương** (tự mình làm), **song phương** hoặc khu vực (ký với một số nước), và **đa phương** (qua WTO).\n\n## 2. Đo lợi ích\n\n> [!EXAMPLE] Ví dụ 1: Mở cửa thị trường đường\n> **Trước mở cửa:** giá trong nước 900 USD một tấn, sản xuất và tiêu dùng cùng 100 nghìn tấn.\n> **Giá thế giới:** 700 USD. Sau mở cửa, tiêu dùng tăng lên 130, sản xuất trong nước còn 60 nghìn tấn, nhập khẩu 70.\n> **Người mua được:** $200 \\times (100 + 130)/2 = 23\\,000$ nghìn USD, tức 23 triệu.\n> **Người trồng mía và nhà máy mất:** $200 \\times (100 + 60)/2 = 16\\,000$ nghìn USD, tức 16 triệu.\n> **Xã hội được ròng:** 7 triệu USD.\n> **Nhưng hãy nhìn phân phối:** nếu có 20 triệu người mua, mỗi người được hơn 1 USD một năm. Nếu có 10 nghìn hộ trồng mía, mỗi hộ mất tới 1.600 USD.\n\nCon số này cho thấy vì sao người chịu thiệt lên tiếng mạnh hơn người được lợi. Nó cũng gợi ý lời giải: vì tổng được lớn hơn tổng mất, xã hội **có đủ nguồn lực** để hỗ trợ người bị ảnh hưởng.\n\n## 3. Các lợi ích khác\n\n- **Đầu vào rẻ và tốt hơn** cho doanh nghiệp trong nước.\n- **Cạnh tranh** buộc doanh nghiệp đổi mới.\n- **Quy mô:** thị trường lớn hơn giúp giảm chi phí.\n- **Lan tỏa** công nghệ và quản trị.\n\n## 4. Hai nguyên tắc không phân biệt đối xử\n\n**Tối huệ quốc (MFN):** ưu đãi dành cho một thành viên WTO phải dành cho mọi thành viên khác. Đây là sự bình đẳng **giữa các đối tác**.\n\n**Đối xử quốc gia (NT):** hàng nhập khẩu đã qua biên giới được đối xử không kém hơn hàng trong nước. Đây là bình đẳng giữa **trong và ngoài**.\n\n> [!EXAMPLE] Ví dụ 2: Vi phạm nguyên tắc nào?\n> **Tình huống A:** nước X giảm thuế cam cho nước Y từ 20% xuống 5%, giữ 20% với các thành viên WTO khác, giữa X và Y không có hiệp định. **Vi phạm MFN.**\n> **Tình huống B:** bia nhập khẩu và bia trong nước cùng loại, nhưng bia nhập chịu thuế tiêu thụ đặc biệt cao hơn. **Vi phạm NT.**\n> **Tình huống C:** X và Y có hiệp định thương mại tự do đã thông báo cho WTO, X miễn thuế cam cho Y. **Không vi phạm**, vì đây là ngoại lệ được phép.\n> **Tình huống D:** hàng nhập chịu thuế nhập khẩu tại biên giới, hàng trong nước thì không. **Không vi phạm NT**, vì NT áp dụng sau khi hàng đã vào thị trường.\n\n## 5. Mở cửa có trách nhiệm\n\nTrả lời câu hỏi đầu bài: phần lớn các nhà kinh tế ủng hộ mở cửa, **kèm theo** ba điều kiện. Một, có lộ trình để doanh nghiệp chuẩn bị. Hai, có đào tạo lại và trợ cấp cho người mất việc. Ba, giữ tiêu chuẩn an toàn và môi trường. Nhà quản trị cũng có vai trò: chuẩn bị trước lộ trình cắt thuế thay vì đợi đến khi hàng nhập tràn vào.\n\n## Tự kiểm tra trước khi sang bài sau\n\nGiá trong nước giảm 50 USD một tấn khi mở cửa. Tiêu dùng tăng từ 200 lên 240 nghìn tấn, sản xuất giảm từ 200 xuống 150. Xã hội được ròng bao nhiêu?\n\n*Đáp án: người mua được 11 triệu USD, người bán mất 8,75 triệu, được ròng 2,25 triệu USD.*",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i02a_quiz",
      "moduleId": "int_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2A: Lý thuyết Thương mại Quốc tế (8 câu • 14 phút)",
      "summary": "Kiểm tra tính toán chi phí cơ hội, lợi thế so sánh (Ricardo), Heckscher–Ohlin, Krugman và nguyên tắc MFN/NT.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "int_q02a_1",
            "type": "SINGLE_CHOICE",
            "content": "Theo học thuyết **Lợi thế so sánh** của David Ricardo, một quốc gia nên chuyên môn hóa sản xuất và xuất khẩu mặt hàng mà nước đó có:",
            "options": [
              {
                "id": "c",
                "text": "Năng suất tuyệt đối cao nhất thế giới ở mọi ngành"
              },
              {
                "id": "d",
                "text": "Thuế nhập khẩu cao nhất"
              },
              {
                "id": "a",
                "text": "Chi phí cơ hội sản xuất thấp hơn so với đối tác thương mại"
              },
              {
                "id": "b",
                "text": "Giá bán bằng nội tệ cao nhất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lợi thế so sánh được xác định bằng chi phí cơ hội tương đối thấp hơn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "int_q02a_2",
            "type": "SINGLE_CHOICE",
            "content": "Nước A sản xuất được 10 máy tính hoặc 40 tấn gạo; Nước B sản xuất được 6 máy tính hoặc 12 tấn gạo. **Chi phí cơ hội của 1 máy tính** ở nước A và nước B lần lượt là:",
            "options": [
              {
                "id": "b",
                "text": "0.25 tấn gạo và 0.5 tấn gạo (A có lợi thế so sánh về máy tính)"
              },
              {
                "id": "d",
                "text": "Không nước nào có lợi thế so sánh"
              },
              {
                "id": "c",
                "text": "40 tấn gạo và 12 tấn gạo"
              },
              {
                "id": "a",
                "text": "4 tấn gạo và 2 tấn gạo (B có lợi thế so sánh về máy tính)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nước A: $40/10 = 4$ tấn gạo/máy tính; Nước B: $12/6 = 2$ tấn gạo/máy tính → B rẻ hơn về máy tính, A rẻ hơn về gạo.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "int_q02a_3",
            "type": "SINGLE_CHOICE",
            "content": "Từ câu trên (chi phí cơ hội 1 máy tính là 4 tấn gạo ở A và 2 tấn gạo ở B), **tỷ lệ trao đổi nào giúp cả hai nước cùng có lợi**?",
            "options": [
              {
                "id": "b",
                "text": "1 máy tính đổi 3 tấn gạo"
              },
              {
                "id": "a",
                "text": "1 máy tính đổi 1.5 tấn gạo"
              },
              {
                "id": "c",
                "text": "1 máy tính đổi 5 tấn gạo"
              },
              {
                "id": "d",
                "text": "1 máy tính đổi 6 tấn gạo"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Tỷ lệ trao đổi phải nằm giữa 2 chi phí cơ hội: $2 < 3 < 4$ tấn gạo cho 1 máy tính.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "int_q02a_4",
            "type": "SINGLE_CHOICE",
            "content": "Theo mô hình **Heckscher–Ohlin**, một quốc gia dồi dào lao động tương đối và khan hiếm vốn sẽ có xu hướng:",
            "options": [
              {
                "id": "d",
                "text": "Chỉ trao đổi với các nước có cùng mức độ dồi dào lao động"
              },
              {
                "id": "b",
                "text": "Xuất khẩu hàng thâm dụng lao động và nhập khẩu hàng thâm dụng vốn"
              },
              {
                "id": "a",
                "text": "Xuất khẩu hàng thâm dụng vốn và nhập khẩu hàng thâm dụng lao động"
              },
              {
                "id": "c",
                "text": "Không tham gia thương mại quốc tế"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Định lý H–O khẳng định mỗi nước xuất khẩu hàng sử dụng nhiều yếu tố sản xuất dồi dào tương đối của mình.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "int_q02a_5",
            "type": "SINGLE_CHOICE",
            "content": "Lý thuyết Thương mại Mới của **Paul Krugman** giải thích hiện tượng **Thương mại nội ngành** (VD: Đức vừa xuất khẩu ô tô sang Pháp vừa nhập khẩu ô tô từ Pháp) chủ yếu nhờ yếu tố nào?",
            "options": [
              {
                "id": "a",
                "text": "Sự khác biệt khí hậu giữa Đức và Pháp"
              },
              {
                "id": "d",
                "text": "Hạn ngạch nhập khẩu"
              },
              {
                "id": "b",
                "text": "Lợi thế kinh tế theo quy mô (Economies of Scale) và nhu cầu đa dạng sản phẩm của người tiêu dùng"
              },
              {
                "id": "c",
                "text": "Chủ nghĩa trọng thương tích trữ vàng"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Krugman chỉ ra rằng quy mô sản xuất lớn và sản phẩm dị biệt tạo ra thương mại nội ngành ngay cả giữa các nước tương đồng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "int_q02a_6",
            "type": "SINGLE_CHOICE",
            "content": "Nguyên tắc **Tối huệ quốc (MFN — Most-Favoured-Nation)** trong thương mại quốc tế yêu cầu điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Mọi ưu đãi thuế quan dành cho một nước thành viên WTO phải được mở rộng ngay lập tức và vô điều kiện cho các nước thành viên khác (trừ ngoại lệ FTA)"
              },
              {
                "id": "b",
                "text": "Đánh thuế cao nhất lên hàng hóa từ các nước phát triển"
              },
              {
                "id": "c",
                "text": "Bắt buộc mọi nước dùng chung một đồng tiền"
              },
              {
                "id": "d",
                "text": "Ưu tiên tuyệt đối hàng sản xuất trong nước hơn hàng nhập khẩu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "MFN là nguyên tắc không phân biệt đối xử giữa các đối tác thương mại thành viên WTO.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "int_q02a_7",
            "type": "SINGLE_CHOICE",
            "content": "Ngành đồ gỗ của nước K xuất khẩu 45 và nhập khẩu 15 tỷ USD. Chỉ số thương mại nội ngành Grubel–Lloyd là bao nhiêu?",
            "options": [
              {
                "id": "b",
                "text": "0,75"
              },
              {
                "id": "c",
                "text": "0,25"
              },
              {
                "id": "d",
                "text": "3"
              },
              {
                "id": "a",
                "text": "0,5"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "GL = 1 − (45 − 15) / (45 + 15) = 1 − 30/60 = 0,5.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "int_q02a_8",
            "type": "SINGLE_CHOICE",
            "content": "Hai năm nữa thuế nhập khẩu sản phẩm của công ty bạn sẽ về 0% theo lộ trình đã công bố. Nhà quản trị có trách nhiệm nên làm gì ngay?",
            "options": [
              {
                "id": "c",
                "text": "Khai sai xuất xứ hàng của đối thủ"
              },
              {
                "id": "a",
                "text": "So giá thành với đối thủ nước ngoài, chọn phân khúc mạnh và lên kế hoạch đào tạo lại lao động"
              },
              {
                "id": "b",
                "text": "Đợi đến khi thuế về 0% rồi mới xem xét"
              },
              {
                "id": "d",
                "text": "Sa thải toàn bộ lao động trước để cắt chi phí"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lộ trình cắt thuế là thời gian để chuẩn bị. Chủ động giúp doanh nghiệp giữ được thị trường và người lao động.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=XGrKx2chuI4",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i02b_art",
      "moduleId": "int_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.4: Thuế quan và cái giá của bảo hộ",
      "summary": "Các loại thuế quan, bốn thay đổi về phúc lợi, tỷ lệ bảo hộ thực tế và diễn biến thuế của Hoa Kỳ.",
      "contentText": "> Câu hỏi của bài: **khi một nước đánh thuế hàng nhập khẩu, ai là người trả tiền?**\n\nHọc xong bài này, bạn tính được tác động phúc lợi của thuế quan và phân tích được một tình huống thuế quan có thật *(CLO1, CLO2, CLO5)*.\n\n## 1. Các loại thuế quan\n\n- **Theo giá trị:** 10% giá trị lô hàng.\n- **Tuyệt đối:** 150 USD mỗi tấn.\n- **Hỗn hợp:** 5% cộng 100 USD mỗi tấn.\n\nMục đích có thể là thu ngân sách, bảo hộ sản xuất, hoặc gây sức ép đàm phán.\n\n## 2. Bốn thay đổi về phúc lợi\n\nXét **nước nhỏ**, tức nước không ảnh hưởng được đến giá thế giới. Thuế $t$ đẩy giá trong nước từ $P_W$ lên $P_W + t$.\n\n> [!EXAMPLE] Ví dụ 1: Thuế 100 USD mỗi tấn thép\n> **Giá thế giới:** 500 USD. **Giá trong nước sau thuế:** 600 USD.\n> **Sản xuất trong nước:** tăng từ 20 lên 30 nghìn tấn. **Tiêu dùng:** giảm từ 80 xuống 60 nghìn tấn. **Nhập khẩu:** từ 60 còn 30 nghìn tấn.\n> **Người mua mất:** $100 \\times (80 + 60)/2 = 7\\,000$ nghìn USD.\n> **Nhà máy thép được:** $100 \\times (20 + 30)/2 = 2\\,500$ nghìn USD.\n> **Ngân sách thu:** $100 \\times 30 = 3\\,000$ nghìn USD.\n> **Tổn thất vô ích:** $7\\,000 - 2\\,500 - 3\\,000 = 1\\,500$ nghìn USD.\n> **Kiểm tra:** hai tam giác $\\frac{1}{2} \\times 100 \\times 10 + \\frac{1}{2} \\times 100 \\times 20 = 500 + 1\\,000 = 1\\,500$. Khớp.\n\nTrả lời câu hỏi đầu bài: về giấy tờ, **nhà nhập khẩu** nộp thuế. Về kinh tế, ở nước nhỏ thì **người mua trong nước** chịu. Ở nước lớn, người bán nước ngoài có thể phải giảm giá để giữ khách, nên chịu một phần. Vì vậy nước lớn **có thể** lợi ròng nếu đối tác không trả đũa.\n\n## 3. Tỷ lệ bảo hộ thực tế\n\nThuế trên **đầu vào** cũng quan trọng. Tỷ lệ bảo hộ thực tế đo mức tăng của **giá trị gia tăng**:\n\n$$ERP = \\frac{t_f - a \\, t_i}{1 - a}$$\n\n$t_f$ là thuế thành phẩm, $t_i$ là thuế đầu vào, $a$ là tỷ trọng đầu vào nhập khẩu trong giá thành phẩm khi chưa có thuế.\n\n> [!EXAMPLE] Ví dụ 2: Thuế 20% nhưng bảo hộ 50%\n> Xe đạp giá thế giới 100 USD, linh kiện nhập khẩu 60 USD, vậy $a = 0{,}6$.\n> **Trường hợp 1:** xe chịu thuế 20%, linh kiện 0%. $ERP = 0{,}20/0{,}4 = 50\\%$.\n> **Trường hợp 2:** linh kiện cũng chịu 20%. $ERP = (0{,}20 - 0{,}12)/0{,}4 = 20\\%$.\n> **Trường hợp 3:** linh kiện chịu 40%. $ERP = (0{,}20 - 0{,}24)/0{,}4 = -10\\%$. Nhà máy trong nước bị **phạt** dù thành phẩm có thuế bảo vệ.\n> **Bài học:** đánh thuế cao vào nguyên liệu có thể làm hại chính ngành muốn bảo hộ.\n\n## 4. Lý do người ta vẫn bảo hộ\n\n- **Ngành non trẻ:** cần thời gian để lớn. Hợp lý khi có **thời hạn** rõ ràng.\n- **An ninh:** lương thực, năng lượng, quốc phòng.\n- **Chống cạnh tranh không lành mạnh:** đáp lại bán phá giá, trợ cấp.\n- **Giữ việc làm:** dễ thuyết phục, nhưng thường có cách rẻ hơn như đào tạo lại.\n\n> [!TIP] Góc nhìn Việt Nam: một năm rưỡi biến động của thuế Hoa Kỳ\n> **Tháng 4/2025:** Hoa Kỳ công bố thuế đối ứng 46% với hàng Việt Nam rồi hoãn. **Từ 07/8/2025:** áp mức 20%. **Tháng 2/2026:** Tòa án Tối cao Hoa Kỳ phán quyết luật được dùng làm căn cứ không cho phép áp thuế, mức này dừng. **Đến tháng 7/2026:** phụ thu tạm thời 10% theo Mục 122.\n> **Từ 24/7/2026:** thuế bổ sung 12,5% theo Mục 301. Theo Bộ Công Thương, sau các miễn trừ, mức này áp dụng với khoảng 37% kim ngạch xuất khẩu sang Hoa Kỳ.\n> Đây là tình hình đến đầu tháng 12/2026, khi Hoa Kỳ còn đang xem xét các mức thuế khác. Hãy tra lại trước khi dùng.\n> Nguồn: [Tuổi Trẻ, 09/8/2026](https://tuoitre.vn/hiep-dinh-thuong-mai-doi-ung-voi-my-sau-muc-thue-la-nhung-luat-choi-dai-han-100260809135806479.htm); [Airlift USA, cập nhật 01/12/2026](https://airliftusa.com/tariff-updates/vietnam).\n\nTình huống này cho nhà quản trị thấy: **sự bất định** cũng là một chi phí. Doanh nghiệp nên ghi rõ trong hợp đồng ai chịu thuế phát sinh.\n\n## Tự kiểm tra trước khi sang bài sau\n\nThuế 30 USD làm sản xuất trong nước tăng 20, tiêu dùng giảm 40, nhập khẩu còn 100 nghìn đơn vị. Ngân sách thu bao nhiêu, tổn thất vô ích bao nhiêu?\n\n*Đáp án: thu 3 triệu USD; tổn thất 0,5 × 30 × 20 + 0,5 × 30 × 40 = 900 nghìn USD.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i02b_art2",
      "moduleId": "int_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.5: Hàng rào phi thuế quan",
      "summary": "Hạn ngạch, trợ cấp, phòng vệ thương mại, TBT, SPS và hàng rào carbon.",
      "contentText": "> Câu hỏi của bài: **thuế đã về 0% rồi, vì sao container xoài vẫn bị trả lại?**\n\nHọc xong bài này, bạn phân loại được các hàng rào phi thuế quan và lập được kế hoạch vượt rào cho một mặt hàng *(CLO1, CLO2, CLO5)*.\n\n## 1. Hạn ngạch\n\n**Hạn ngạch** giới hạn số lượng được nhập. Giá trong nước tăng như khi có thuế. Khác biệt là **tiền chênh lệch** không vào ngân sách mà vào tay người có giấy phép, gọi là **tô hạn ngạch**. Nếu nhà nước đấu giá giấy phép thì thu lại được khoản này.\n\n**Hạn ngạch thuế quan** là dạng lai: trong hạn ngạch chịu thuế thấp, vượt thì chịu thuế cao.\n\n> [!EXAMPLE] Ví dụ 1: Cùng 30 nghìn tấn, ai cầm tiền?\n> Trở lại thị trường thép ở Bài 2.4: giá thế giới 500, giá trong nước 600 USD, nhập khẩu 30 nghìn tấn.\n> **Dùng thuế 100 USD:** ngân sách thu 3 triệu USD.\n> **Dùng hạn ngạch 30 nghìn tấn, cấp miễn phí:** doanh nghiệp có giấy phép mua 500, bán 600, lãi 3 triệu USD. Ngân sách thu 0.\n> **Khi nhu cầu tăng:** với thuế, nhập khẩu tăng, giá vẫn 600. Với hạn ngạch, nhập khẩu cố định nên giá tăng tiếp.\n> **Kết luận:** hạn ngạch thường gây hại hơn khi thị trường lớn lên, và dễ sinh ra chạy giấy phép.\n\n## 2. Trợ cấp xuất khẩu và phòng vệ thương mại\n\n| Biện pháp | Dùng khi | Điều phải chứng minh |\n| :--- | :--- | :--- |\n| Chống bán phá giá | Hàng bán sang thấp hơn **giá trị thông thường** | Phá giá, thiệt hại, quan hệ nhân quả |\n| Chống trợ cấp | Nhà nước xuất khẩu trợ cấp trái quy định | Trợ cấp, thiệt hại, quan hệ nhân quả |\n| Tự vệ | Nhập khẩu tăng đột biến dù cạnh tranh lành mạnh | Tăng đột biến, thiệt hại nghiêm trọng |\n\n$$\\text{Biên độ phá giá} = \\frac{\\text{Giá trị thông thường} - \\text{Giá xuất khẩu}}{\\text{Giá xuất khẩu}} \\times 100\\%$$\n\nVí dụ: giá trị thông thường 5,5 USD một kg, giá xuất khẩu 5 USD, biên độ là 10%.\n\n**Bán rẻ không phải lúc nào cũng là phá giá.** Nếu bạn bán ở nước ngoài rẻ như bán trong nước thì không phá giá. Vì vậy, sổ sách chi phí rõ ràng là lá chắn của doanh nghiệp.\n\n## 3. TBT và SPS\n\n- **TBT:** tiêu chuẩn kỹ thuật, nhãn mác, bao bì, thử nghiệm.\n- **SPS:** an toàn thực phẩm, dư lượng thuốc, dịch bệnh động thực vật.\n\nTrả lời câu hỏi đầu bài: thuế 0% chỉ mở cửa biên giới. Xoài còn phải đạt dư lượng thuốc bảo vệ thực vật, mã số vùng trồng và nhãn đúng quy định. Các tiêu chuẩn này **hợp pháp** nếu có căn cứ khoa học và áp dụng như nhau.\n\n## 4. Hàng rào carbon\n\n> [!TIP] Góc nhìn Việt Nam: thép và cơ chế CBAM của EU\n> Từ 01/01/2026, Cơ chế điều chỉnh biên giới carbon của EU bước vào giai đoạn tính phí. Nhà nhập khẩu phải mua chứng chỉ cho lượng phát thải trong hàng hóa, tỷ lệ tăng dần: khoảng 2,5% năm 2026, 5% năm 2027, 10% năm 2028 và 100% vào năm 2034.\n> Giá chứng chỉ quý II/2026 là 75,28 euro mỗi tấn CO2. Doanh nghiệp không có số liệu phát thải được kiểm chứng sẽ bị áp mức mặc định, thường bất lợi hơn.\n> Nguồn: [Bộ Công Thương, 05/8/2026](https://moit.gov.vn/bao-ve-moi-truong/cbam-doanh-nghiep-viet-can-chuan-bi-gi-truoc-yeu-cau-moi-cua-thi-truong-eu-.html).\n\n> [!EXAMPLE] Ví dụ 2: Chi phí carbon của một tấn thép\n> **Giả định:** 2 tấn CO2 mỗi tấn thép, giá chứng chỉ giữ 75 euro, giá bán 650 euro.\n> **Nếu trả đủ 100%:** $2 \\times 75 = 150$ euro, bằng khoảng 23% giá bán.\n> **Năm 2026, tỷ lệ 2,5%:** 3,75 euro. **Năm 2028, tỷ lệ 10%:** 15 euro.\n> **Cách tính này được đơn giản hóa.** Thực tế còn có mức chuẩn theo ngành và khấu trừ giá carbon đã trả.\n> **Nếu giảm phát thải còn 1,2 tấn:** chi phí đầy đủ còn 90 euro.\n> **Quyết định:** chi phí hôm nay nhỏ, nhưng đầu tư lò mới mất nhiều năm. Bắt đầu **đo phát thải** ngay là bước rẻ nhất.\n\n## 5. Kế hoạch vượt rào bốn bước\n\n1. Xác định **mã HS** của sản phẩm.\n2. Tra thuế và điều kiện hưởng ưu đãi.\n3. Liệt kê TBT, SPS, yêu cầu môi trường, lao động của thị trường.\n4. Lập bảng: yêu cầu, hiện trạng, chi phí để đạt, người phụ trách, hạn chót.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Coi thuế chống bán phá giá là thuế quan thông thường.** Đây là biện pháp phòng vệ, chỉ áp sau điều tra.\n> **Nhầm TBT với SPS.** Liên quan đến sức khỏe người, động vật, thực vật qua thực phẩm và dịch bệnh là SPS.\n> **Nói hạn ngạch tạo nguồn thu cho ngân sách.** Chỉ khi có đấu giá giấy phép.\n\n## Tự kiểm tra cuối chương\n\nGiá bán trong nước 12 USD, giá xuất khẩu 10 USD, cùng điều kiện giao hàng. Biên độ phá giá bao nhiêu? Đã đủ để bị áp thuế chưa?\n\n*Đáp án: 20%. Chưa đủ, còn phải chứng minh thiệt hại và quan hệ nhân quả.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [International Economics: Theory and Policy](https://open.umn.edu/opentextbooks/textbooks/international-economics-theory-and-policy), phần chính sách thương mại.\n- [OpenStax Principles of Macroeconomics 3e](https://openstax.org/details/books/principles-macroeconomics-3e), chương về toàn cầu hóa và bảo hộ.\n- [Comparative Advantage and Trade](https://www.youtube.com/watch?v=XTEb98PY0XA), video luyện bài tập.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i02_fc",
      "moduleId": "int_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Lý thuyết & Chính sách Thương mại (8 thẻ)",
      "summary": "Tổng hợp 8 thẻ cốt lõi của toàn Chương 2: Ricardo, H–O, Krugman, MFN, Thuế quan, Hạn ngạch, Chống bán phá giá và TBT/SPS.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "int_fc02_1",
            "front": "Lợi thế tuyệt đối (Adam Smith) khác Lợi thế so sánh (David Ricardo) ở điểm nào?",
            "back": "Lợi thế tuyệt đối so sánh năng suất trực tiếp (ai làm nhiều hơn); Lợi thế so sánh so sánh chi phí cơ hội (ai hy sinh ít hàng kia hơn)."
          },
          {
            "id": "int_fc02_2",
            "front": "Mô hình Heckscher–Ohlin giải thích thương mại dựa trên yếu tố nào?",
            "back": "Sự khác biệt về mức độ dồi dào tương đối các yếu tố sản xuất (Vốn K, Lao động L) giữa các quốc gia."
          },
          {
            "id": "int_fc02_3",
            "front": "Thuế quan tính theo % giá trị hàng nhập khẩu gọi là gì?",
            "back": "Thuế quan theo giá trị (Ad Valorem Tariff), phân biệt với Thuế tuyệt đối (Specific Tariff — tiền cố định/đơn vị)."
          },
          {
            "id": "int_fc02_4",
            "front": "Ai là người chịu thiệt hại chính khi Chính phủ đánh thuế nhập khẩu?",
            "back": "Người tiêu dùng trong nước (phải mua giá cao hơn, tiêu dùng ít đi) và toàn xã hội (phát sinh Tổn thất vô ích — DWL)."
          },
          {
            "id": "int_fc02_5",
            "front": "Khác biệt lớn nhất giữa Thuế quan và Hạn ngạch nhập khẩu (không đấu giá)?",
            "back": "Thuế quan tạo doanh thu cho ngân sách Chính phủ; Hạn ngạch chuyển phần lợi nhuận chênh lệch (Quota Rent) cho người giữ giấy phép nhập khẩu."
          },
          {
            "id": "int_fc02_6",
            "front": "Bán phá giá (Dumping) trong thương mại quốc tế là gì?",
            "back": "Xuất khẩu hàng hóa với giá thấp hơn giá bán tại thị trường nội địa nước xuất khẩu (hoặc thấp hơn giá thành), gây thiệt hại đáng kể cho ngành sản xuất nước nhập khẩu."
          },
          {
            "id": "int_fc02_7",
            "front": "TBT và SPS là viết tắt của 2 nhóm hàng rào phi thuế quan nào?",
            "back": "TBT = Hàng rào kỹ thuật trong thương mại (Technical Barriers to Trade); SPS = Biện pháp kiểm dịch động thực vật & an toàn thực phẩm (Sanitary and Phytosanitary)."
          },
          {
            "id": "int_fc02_8",
            "front": "Lập luận \"Ngành công nghiệp non trẻ\" (Infant Industry Argument) biện hộ cho điều gì?",
            "back": "Bảo hộ tạm thời một ngành công nghiệp mới ở nước đang phát triển cho đến khi đủ quy mô và năng lực cạnh tranh quốc tế."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i02b_quiz",
      "moduleId": "int_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2B: Thuế quan & Hàng rào Phi thuế quan (8 câu • 14 phút)",
      "summary": "Kiểm tra tính toán doanh thu thuế, tổn thất vô ích (DWL), hạn ngạch và các biện pháp phòng vệ thương mại.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "int_q02b_1",
            "type": "SINGLE_CHOICE",
            "content": "Thuế nhập khẩu quy định mức thu cố định **150 USD cho mỗi tấn đường** thuộc loại thuế quan nào?",
            "options": [
              {
                "id": "b",
                "text": "Thuế tuyệt đối (Specific Tariff)"
              },
              {
                "id": "a",
                "text": "Thuế theo giá trị (Ad Valorem)"
              },
              {
                "id": "d",
                "text": "Hạn ngạch nhập khẩu"
              },
              {
                "id": "c",
                "text": "Thuế hỗn hợp"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Thu số tiền cố định trên mỗi đơn vị khối lượng/số lượng là Thuế tuyệt đối (Specific Tariff).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "int_q02b_2",
            "type": "SINGLE_CHOICE",
            "content": "Khi một quốc gia nhỏ đánh thuế nhập khẩu $t = 20$ USD/đơn vị, sản lượng nội địa tăng thêm 50 đơn vị và lượng cầu nội địa giảm đi 70 đơn vị. **Tổn thất vô ích (DWL)** của xã hội là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "600 USD"
              },
              {
                "id": "b",
                "text": "1.200 USD"
              },
              {
                "id": "c",
                "text": "2.400 USD"
              },
              {
                "id": "d",
                "text": "1.000 USD"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "$\\text{DWL} = \\frac{1}{2}(20 \\times 50) + \\frac{1}{2}(20 \\times 70) = 500 + 700 = 1{,}200$ USD.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "int_q02b_3",
            "type": "SINGLE_CHOICE",
            "content": "Biện pháp bảo hộ nào **KHÔNG** tạo ra nguồn thu thuế cho ngân sách Chính phủ (trừ khi tổ chức đấu giá giấy phép)?",
            "options": [
              {
                "id": "a",
                "text": "Thuế nhập khẩu theo giá trị"
              },
              {
                "id": "b",
                "text": "Thuế chống bán phá giá"
              },
              {
                "id": "d",
                "text": "Thuế tuyệt đối"
              },
              {
                "id": "c",
                "text": "Hạn ngạch nhập khẩu (Import Quota) cấp phát miễn phí"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hạn ngạch cấp phát miễn phí chuyển phần tô hạn ngạch (Quota Rent) cho doanh nghiệp giữ giấy phép nhập khẩu.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "int_q02b_4",
            "type": "SINGLE_CHOICE",
            "content": "Quy định khắt khe của EU về dư lượng thuốc bảo vệ thực vật tối đa đối với trái cây tươi nhập khẩu từ Việt Nam thuộc nhóm rào cản nào?",
            "options": [
              {
                "id": "d",
                "text": "Phá giá tiền tệ"
              },
              {
                "id": "a",
                "text": "Thuế quan tuyệt đối"
              },
              {
                "id": "b",
                "text": "Biện pháp kiểm dịch động thực vật & an toàn thực phẩm (SPS)"
              },
              {
                "id": "c",
                "text": "Thuế chống trợ cấp"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Quy định về dư lượng thuốc BVTV, kiểm dịch thực phẩm thuộc nhóm hàng rào phi thuế quan SPS.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "int_q02b_5",
            "type": "SINGLE_CHOICE",
            "content": "Khi một quốc gia bị chứng minh là đã trợ cấp trái quy định cho hàng xuất khẩu gây thiệt hại cho ngành nội địa nước nhập khẩu, nước nhập khẩu có thể áp dụng biện pháp nào theo WTO?",
            "options": [
              {
                "id": "c",
                "text": "Giảm tỷ lệ dự trữ bắt buộc"
              },
              {
                "id": "b",
                "text": "Miễn thuế MFN"
              },
              {
                "id": "a",
                "text": "Thuế đối kháng / Chống trợ cấp (Countervailing Duty)"
              },
              {
                "id": "d",
                "text": "Hủy bỏ nguyên tắc Đối xử quốc gia"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thuế đối kháng (Countervailing Duty) được áp dụng để triệt tiêu lợi thế không công bằng từ trợ cấp xuất khẩu.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "int_q02b_6",
            "type": "SINGLE_CHOICE",
            "content": "Khi Chính phủ áp thuế nhập khẩu lên mặt hàng thép, nhóm đối tượng nào trong nước **được hưởng lợi trực tiếp**?",
            "options": [
              {
                "id": "a",
                "text": "Người tiêu dùng mua nhà và ô tô"
              },
              {
                "id": "c",
                "text": "Các doanh nghiệp xây dựng sử dụng thép làm đầu vào"
              },
              {
                "id": "d",
                "text": "Các nhà xuất khẩu thép nước ngoài"
              },
              {
                "id": "b",
                "text": "Các nhà sản xuất thép nội địa và ngân sách nhà nước"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Nhà sản xuất thép nội địa bán được giá cao hơn và tăng sản lượng; Chính phủ có thêm nguồn thu thuế.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "int_q02b_7",
            "type": "SINGLE_CHOICE",
            "content": "Thành phẩm chịu thuế 15%, đầu vào nhập khẩu chiếm 50% giá trị và chịu thuế 5%. Tỷ lệ bảo hộ thực tế là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "25%"
              },
              {
                "id": "b",
                "text": "15%"
              },
              {
                "id": "c",
                "text": "10%"
              },
              {
                "id": "d",
                "text": "30%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "ERP = (15% − 0,5 × 5%) / (1 − 0,5) = 12,5% / 0,5 = 25%.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          },
          {
            "id": "int_q02b_8",
            "type": "SINGLE_CHOICE",
            "content": "Công ty xuất khẩu tôm bị điều tra chống bán phá giá. Việc nào giúp bảo vệ mình tốt nhất?",
            "options": [
              {
                "id": "c",
                "text": "Xuất hàng qua nước thứ ba và đổi nhãn xuất xứ"
              },
              {
                "id": "a",
                "text": "Hợp tác đầy đủ và cung cấp sổ sách chi phí, giá bán rõ ràng"
              },
              {
                "id": "b",
                "text": "Không trả lời bảng câu hỏi điều tra"
              },
              {
                "id": "d",
                "text": "Hạ giá thêm để giữ khách"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Không hợp tác thường dẫn đến mức thuế cao dựa trên thông tin bất lợi có sẵn. Đổi nhãn xuất xứ là gian lận.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 7
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=QI8zEyplFn4",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i03_art",
      "moduleId": "int_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Vì sao doanh nghiệp đầu tư ra nước ngoài?",
      "summary": "Lý thuyết lợi nhuận cận biên, mô hình OLI và tác động hai chiều của đầu tư quốc tế.",
      "contentText": "> Câu hỏi của bài: **bán hàng sang là được, vì sao phải mất công xây nhà máy ở nước khác?**\n\nHọc xong bài này, bạn giải thích được động cơ đầu tư bằng mô hình OLI và đánh giá được lợi, hại của đầu tư với nước nhận *(CLO1, CLO2)*.\n\n## 1. Đầu tư quốc tế là gì?\n\nĐầu tư quốc tế là việc đưa vốn, tài sản hoặc công nghệ từ nước này sang nước khác để tìm lợi ích. Bên đưa vốn là **nước đi đầu tư**, bên nhận là **nước chủ nhà**.\n\n## 2. Vốn chảy về nơi lợi nhuận cao\n\nNước giàu có nhiều vốn, đồng vốn tăng thêm sinh lời ít. Nước nghèo thiếu vốn, đồng vốn tăng thêm sinh lời cao. Vốn chảy từ nơi thừa sang nơi thiếu, tổng sản lượng hai nước tăng. Lý thuyết này đúng về hướng, nhưng không giải thích được vì sao các nước giàu cũng đầu tư nhiều vào nhau, và vì sao vốn lại đi kèm quyền kiểm soát.\n\n## 3. Mô hình OLI của John Dunning\n\n| Lợi thế | Câu hỏi | Thiếu thì sao |\n| :--- | :--- | :--- |\n| **O**: sở hữu | Ta có gì mà đối thủ bản địa không có? | Không nên ra nước ngoài |\n| **L**: địa điểm | Vì sao làm ở nước đó tốt hơn? | Sản xuất trong nước rồi **xuất khẩu** |\n| **I**: nội bộ hóa | Vì sao tự làm tốt hơn cho người khác làm? | **Bán giấy phép** hoặc thuê gia công |\n\nĐủ cả ba thì chọn **FDI**. Đó là câu trả lời cho đầu bài: xây nhà máy đáng công khi địa điểm có lợi và việc giao cho người ngoài có rủi ro.\n\n> [!EXAMPLE] Ví dụ 1: Ba công ty, ba quyết định\n> **Hãng điện tử lớn:** có công nghệ (O), Việt Nam có lao động và hiệp định thương mại (L), sợ lộ bí quyết (I). Chọn **FDI**.\n> **Chuỗi thức ăn nhanh:** có thương hiệu và quy trình (O), thị trường hấp dẫn (L), quy trình dễ viết thành cẩm nang và kiểm tra. Chọn **nhượng quyền**.\n> **Hãng rượu vang Pháp:** có thương hiệu (O), nhưng giá trị gắn với vùng đất Pháp nên không có L ở nước khác. Chọn **xuất khẩu**.\n\n## 4. Bốn động cơ\n\n- **Tìm thị trường:** bán cho người dân nước chủ nhà, tránh thuế nhập khẩu.\n- **Tìm nguồn lực:** khoáng sản, lao động.\n- **Tìm hiệu quả:** đặt từng công đoạn ở nơi tốt nhất.\n- **Tìm tài sản chiến lược:** mua công nghệ, thương hiệu.\n\nĐộng cơ quyết định **độ bền**. Công ty tìm lao động rẻ sẽ rời đi khi lương tăng. Công ty đã xây trung tâm nghiên cứu thì ở lại lâu hơn.\n\n## 5. Tác động đến nước chủ nhà\n\n| Mặt lợi | Mặt cần quản lý |\n| :--- | :--- |\n| Thêm vốn, việc làm, xuất khẩu | Phụ thuộc vào ít doanh nghiệp lớn |\n| Công nghệ, quản trị lan tỏa | Lan tỏa yếu nếu doanh nghiệp nội không đủ sức hấp thụ |\n| Thu thuế | Chuyển giá, ưu đãi quá mức |\n| Nâng tiêu chuẩn | Rủi ro môi trường |\n\n**Nước đi đầu tư** cũng có hai mặt: mở rộng thị trường và lợi nhuận chuyển về, đổi lại một số việc làm trong nước mất đi.\n\n> [!EXAMPLE] Ví dụ 2: Chuyển giá bằng con số\n> Công ty mẹ ở nước có thuế suất 5%, công ty con ở nước có thuế suất 20%. Số giả định, đơn vị triệu USD.\n> **Doanh thu công ty con:** 100. **Nguyên liệu mua của công ty mẹ theo giá thị trường:** 60. **Chi phí khác:** 20.\n> **Lãi thật:** 20, thuế 4.\n> **Khai giá nguyên liệu lên 78:** lãi còn 2, thuế 0,4. Nước chủ nhà mất 3,6.\n> **Công ty mẹ lãi thêm 18,** nộp thuế 0,9. **Cả tập đoàn lợi:** $3{,}6 - 0{,}9 = 2{,}7$ triệu USD.\n> **Dấu hiệu nhận biết:** lỗ nhiều năm nhưng vẫn mở rộng nhà máy.\n> **Cách xử lý:** so với giá giao dịch giữa các bên độc lập.\n\n## Tự kiểm tra trước khi sang bài sau\n\nMột hãng phần mềm có sản phẩm độc quyền, dễ bị sao chép, cần đội kỹ sư gần khách hàng. Hãng nên chọn FDI hay bán giấy phép?\n\n*Đáp án: FDI, vì cần kiểm soát bí quyết (I) và có lợi thế khi ở gần khách (L).*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i03_art2",
      "moduleId": "int_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: FDI, FPI và ODA",
      "summary": "Phân biệt các hình thức đầu tư, đọc số liệu FDI và hiểu thuế tối thiểu toàn cầu.",
      "contentText": "> Câu hỏi của bài: **vốn đăng ký 50 tỷ USD có nghĩa là 50 tỷ USD đã vào Việt Nam?**\n\nHọc xong bài này, bạn phân biệt được các hình thức đầu tư, đọc đúng số liệu FDI và đánh giá được chính sách ưu đãi *(CLO1, CLO2, CLO5)*.\n\n## 1. Đầu tư trực tiếp (FDI)\n\nNhà đầu tư nước ngoài **tham gia quản lý** doanh nghiệp. Thống kê quốc tế thường lấy mốc từ **10%** quyền biểu quyết. Các dạng:\n\n- **Đầu tư mới:** xây nhà máy từ đầu, tạo thêm năng lực sản xuất.\n- **Mua bán và sáp nhập:** mua doanh nghiệp có sẵn, nhanh nhưng ban đầu chỉ là đổi chủ.\n- **Liên doanh:** góp vốn với đối tác trong nước, chia rủi ro và hiểu biết địa phương.\n\n## 2. Đầu tư gián tiếp (FPI)\n\nMua cổ phiếu, trái phiếu để hưởng lợi tức, **không điều hành**. Dòng vốn này giúp thị trường chứng khoán sôi động, nhưng có thể rút nhanh khi tâm lý xấu đi. Rút đồng loạt gây áp lực lên tỷ giá.\n\n## 3. Hỗ trợ phát triển chính thức (ODA)\n\nDo chính phủ và tổ chức quốc tế cung cấp, gồm viện trợ không hoàn lại và vay ưu đãi. Khi thu nhập của nước nhận tăng lên, điều kiện vay thường kém ưu đãi hơn. ODA vay vẫn là **nợ**.\n\n> [!EXAMPLE] Ví dụ 1: Xếp loại năm dòng vốn\n> **Quỹ nước ngoài mua 3% cổ phiếu một ngân hàng trên sàn:** FPI.\n> **Tập đoàn Hàn Quốc xây nhà máy pin 100% vốn:** FDI, đầu tư mới.\n> **Tập đoàn Thái Lan mua 54% một công ty bia và cử tổng giám đốc:** FDI, mua bán và sáp nhập.\n> **Chính phủ nước ngoài cho vay lãi suất thấp làm đường sắt đô thị:** ODA.\n> **Quỹ nước ngoài mua 12% và có ghế trong hội đồng quản trị:** FDI theo mốc thống kê 10%.\n\n## 4. Đọc số liệu FDI\n\n**Vốn đăng ký** là cam kết trên giấy. **Vốn thực hiện** là tiền đã giải ngân. Vốn đăng ký cho thấy **niềm tin**, vốn thực hiện cho thấy **hoạt động thật**.\n\n> [!TIP] Góc nhìn Việt Nam: đăng ký tăng vọt, thực hiện tăng đều\n> Năm 2025, FDI đăng ký 38,42 tỷ USD, thực hiện 27,62 tỷ USD. Trong 9 tháng năm 2026, vốn đăng ký đạt 50,36 tỷ USD, tăng 76,4% so với cùng kỳ, còn vốn thực hiện là 21,07 tỷ USD, tăng 12,1%.\n> Trả lời câu hỏi đầu bài: không. Chênh lệch này là bình thường vì dự án lớn giải ngân trong nhiều năm. Điều cần theo dõi là hai, ba năm nữa vốn thực hiện có tăng theo không.\n> Nguồn: Cục Thống kê, [năm 2025](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/) và [9 tháng 2026](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/10/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iii-va-9-thang-nam-2026/).\n\n## 5. Ưu đãi thuế trong thời thuế tối thiểu toàn cầu\n\nNhiều nước từng cạnh tranh bằng cách giảm thuế. **Thuế tối thiểu toàn cầu** quy định tập đoàn có doanh thu từ 750 triệu euro phải chịu thuế suất thực tế ít nhất **15%**. Nếu nước chủ nhà thu thấp hơn, nước khác có quyền thu phần chênh.\n\n> [!EXAMPLE] Ví dụ 2: Ưu đãi thuế rơi vào tay ai?\n> Công ty con của một tập đoàn lớn có lợi nhuận 200 triệu USD, được ưu đãi thuế suất 5%.\n> **Trước đây:** nộp 10 triệu, tiết kiệm được 20 triệu so với thuế suất phổ thông 15%.\n> **Có thuế tối thiểu toàn cầu:** phần thiếu là $(15\\% - 5\\%) \\times 200 = 20$ triệu USD.\n> **Nếu nước chủ nhà không thu:** nước của công ty mẹ thu 20 triệu này.\n> **Nếu nước chủ nhà áp thuế bổ sung nội địa:** giữ lại được 20 triệu cho ngân sách.\n> **Cách tính được đơn giản hóa,** chưa trừ phần giảm trừ theo tài sản và tiền lương.\n\nTheo cơ quan thuế, Việt Nam thu khoảng 16.500 tỷ đồng từ thuế này trong năm 2025, với chưa đến 200 doanh nghiệp thực sự phải nộp ([VCCI, 29/9/2026](https://vcci.com.vn/tin-tuc/chua-den-200-doanh-nghiep-fdi-tai-viet-nam-nop-thue-toi-thieu-toan-cau)). Cạnh tranh thu hút đầu tư vì vậy chuyển sang **hạ tầng, nhân lực, thủ tục** và hỗ trợ dựa trên chi phí thật như nghiên cứu, đào tạo.\n\n## Tự kiểm tra trước khi sang bài sau\n\nMột tập đoàn doanh thu 300 triệu euro có công ty con hưởng thuế suất 10%. Có phải nộp thêm theo thuế tối thiểu toàn cầu không?\n\n*Đáp án: không, vì doanh thu tập đoàn dưới ngưỡng 750 triệu euro.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i03_art3",
      "moduleId": "int_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.3: Di chuyển lao động quốc tế",
      "summary": "Nguyên nhân, tác động đến hai nước, kiều hối và chảy máu chất xám.",
      "contentText": "> Câu hỏi của bài: **một kỹ sư giỏi ra nước ngoài làm việc. Việt Nam mất hay được?**\n\nHọc xong bài này, bạn phân tích được tác động của di chuyển lao động đến từng nhóm và nêu được trách nhiệm của doanh nghiệp *(CLO1, CLO2, CLO6)*.\n\n## 1. Vì sao người ta đi?\n\n**Lực đẩy** ở quê nhà: lương thấp, ít việc, ít cơ hội phát triển. **Lực hút** ở nơi đến: lương cao, thiếu lao động do dân số già, môi trường nghiên cứu tốt. Ngoài ra còn mạng lưới: nơi nào đã có đồng hương thì người sau đi dễ hơn.\n\nHình thức gồm lao động theo hợp đồng, chuyên gia, du học rồi ở lại, và người làm từ xa cho công ty nước ngoài. Trường hợp cuối thực chất gần với **xuất khẩu dịch vụ**, vì người lao động không rời nước mình.\n\n## 2. Ai được, ai mất?\n\n| | Được | Mất |\n| :--- | :--- | :--- |\n| Nước đi | Kiều hối, kỹ năng, bớt áp lực việc làm | Thiếu người giỏi, gia đình xa cách |\n| Nước đến | Đủ lao động, chi phí hợp lý | Lao động phổ thông tại chỗ chịu cạnh tranh, chi phí hội nhập |\n| Người đi | Thu nhập, trải nghiệm | Chi phí ban đầu, rủi ro bị lừa, cô đơn |\n\nTính gộp hai nước, tổng sản lượng thường **tăng**, vì lao động chuyển từ nơi năng suất thấp sang nơi năng suất cao.\n\n> [!EXAMPLE] Ví dụ 1: Bài toán của một người đi làm ở nước ngoài\n> **Chi phí trước khi đi:** 120 triệu đồng, vay với lãi 10% một năm.\n> **Lương:** 30 triệu một tháng. **Sinh hoạt và thuế tại nơi đến:** 14 triệu. **Để dành:** 16 triệu.\n> **Lương nếu ở nhà:** 9 triệu, để dành được 3 triệu.\n> **Lợi thêm mỗi tháng:** 13 triệu.\n> **Thời gian hoàn vốn:** $120/13 \\approx 9{,}2$ tháng, tính cả lãi vay là gần 10 tháng.\n> **Rủi ro quyết định:** nếu phí tăng lên 250 triệu do qua nhiều môi giới, thời gian hoàn vốn hơn 20 tháng. Người đi dễ bỏ hợp đồng, ra ngoài làm chui. **Giảm phí môi giới** là chính sách quan trọng nhất.\n\n## 3. Kiều hối\n\nKiều hối là tiền người ở nước ngoài gửi về. Khác FDI, tiền này **không phải trả lại** và thường ổn định hơn FPI. Phần lớn dùng cho tiêu dùng, nhà ở, học hành. Với nền kinh tế, kiều hối tăng nguồn cung ngoại tệ và hỗ trợ cán cân thanh toán.\n\n> [!TIP] Góc nhìn Việt Nam: 860 nghìn lao động ở nước ngoài\n> Theo số liệu công bố tháng 10/2025, khoảng 860 nghìn lao động Việt Nam đang làm việc ở nước ngoài, mỗi năm gửi về 6,5 đến 7 tỷ USD. Trong 10 tháng đầu năm 2025 có hơn 120 nghìn người đi, nhiều nhất là Nhật Bản, Đài Loan và Hàn Quốc.\n> Chia đơn giản, mỗi người gửi về khoảng 7.600 đến 8.100 USD một năm. Số này chỉ tính người lao động đi làm việc, không phải toàn bộ kiều hối của người Việt ở nước ngoài.\n> Nguồn: [VnEconomy, 31/10/2025](https://vneconomy.vn/860000-lao-dong-viet-xuat-ngoai-gui-ve-nuoc-gan-7-ty-usd-moi-nam.htm).\n\n## 4. Chảy máu hay tuần hoàn chất xám?\n\n**Chảy máu chất xám** là khi người giỏi đi và không đóng góp trở lại. **Tuần hoàn chất xám** là khi họ quay về, hợp tác từ xa, đầu tư hoặc kết nối thị trường.\n\n> [!EXAMPLE] Ví dụ 2: Cùng một kỹ sư, hai kết cục\n> **Kết cục 1:** kỹ sư đi, cắt liên lạc với ngành trong nước. Nhà nước và gia đình đã đầu tư cho giáo dục, nước ngoài hưởng.\n> **Kết cục 2:** sau 6 năm, người này cùng đồng nghiệp mở trung tâm thiết kế 40 người ở Đà Nẵng, bán dịch vụ cho công ty cũ.\n> **Điều tạo ra khác biệt:** thủ tục mở công ty, mức lương trong nước, môi trường làm việc, sự kết nối với cộng đồng nghề nghiệp.\n> **Vai trò của doanh nghiệp Việt:** giữ liên lạc, mời tư vấn ngắn hạn, tạo vị trí xứng đáng khi họ muốn về.\n\nVậy câu trả lời cho đầu bài là: **tùy vào mối nối còn lại**. Chính sách tốt không cấm người đi mà làm cho việc quay về hấp dẫn.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm FDI với FPI chỉ dựa vào số tiền.** Tiêu chí là quyền tham gia quản lý.\n> **Coi kiều hối là vốn FDI.** Kiều hối là chuyển tiền cá nhân.\n> **Cho rằng ODA là cho không.** Phần lớn là vay ưu đãi.\n\n## Tự kiểm tra cuối chương\n\nChi phí đi làm là 90 triệu, để dành nhiều hơn ở nhà 12 triệu mỗi tháng. Sau bao lâu hoàn vốn, chưa tính lãi?\n\n*Đáp án: 7,5 tháng.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [International Economics: Theory and Policy](https://open.umn.edu/opentextbooks/textbooks/international-economics-theory-and-policy).\n- [Shifting Shores: FDI Relocations and Political Risk](https://www.youtube.com/watch?v=VLSW9Ihs_ok), video của World Bank.",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i03_fc",
      "moduleId": "int_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Đầu tư & Lao động Quốc tế (6 thẻ)",
      "summary": "Khắc sâu mô hình OLI, phân biệt FDI/FPI/ODA, Chuyển giá, Kiều hối và Chảy máu chất xám.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "int_fc03_1",
            "front": "3 yếu tố O–L–I trong Lý thuyết chiết trung của John Dunning là gì?",
            "back": "O = Ownership (Lợi thế sở hữu công nghệ/thương hiệu), L = Location (Lợi thế địa điểm nước tiếp nhận), I = Internalization (Lợi thế tự vận hành nội bộ)."
          },
          {
            "id": "int_fc03_2",
            "front": "Điểm khác biệt cốt lõi giữa FDI và FPI?",
            "back": "Nhà đầu tư FDI tham gia trực tiếp quản lý, điều hành doanh nghiệp (thường ≥ 10% vốn biểu quyết, dài hạn); nhà đầu tư FPI chỉ mua chứng khoán tìm lợi nhuận tài chính, không trực tiếp quản trị."
          },
          {
            "id": "int_fc03_3",
            "front": "FDI \"Đầu tư mới\" (Greenfield) khác FDI \"Mua bán & Sáp nhập\" (M&A) ở đâu?",
            "back": "Greenfield là xây dựng nhà máy, cơ sở sản xuất mới hoàn toàn từ đầu; M&A là mua lại hoặc sáp nhập doanh nghiệp đã có sẵn tại nước tiếp nhận."
          },
          {
            "id": "int_fc03_4",
            "front": "Hành vi \"Chuyển giá\" (Transfer Pricing) của một số doanh nghiệp FDI gây tác hại gì?",
            "back": "Nâng khống giá nguyên liệu mua từ công ty mẹ/hạ giá xuất khẩu để báo lỗ giả tại nước tiếp nhận, làm thất thu thuế thu nhập doanh nghiệp."
          },
          {
            "id": "int_fc03_5",
            "front": "ODA (Official Development Assistance) có đặc trưng gì?",
            "back": "Nguồn vốn hỗ trợ phát triển chính thức từ chính phủ/tổ chức quốc tế dành cho nước đang phát triển, gồm viện trợ không hoàn lại hoặc vay ưu đãi lãi suất thấp, thời hạn dài."
          },
          {
            "id": "int_fc03_6",
            "front": "Hiện tượng \"Chảy máu chất xám\" (Brain Drain) là gì?",
            "back": "Sự di cư của nguồn nhân lực trình độ cao (kỹ sư, bác sĩ, nhà khoa học) từ nước đang phát triển sang nước phát triển tìm thu nhập và môi trường tốt hơn."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i03_quiz",
      "moduleId": "int_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Đầu tư Quốc tế & Di chuyển Lao động (8 câu • 14 phút)",
      "summary": "Kiểm tra mô hình OLI, phân biệt FDI/FPI/ODA, chuyển giá và tác động di chuyển lao động quốc tế.",
      "contentText": "",
      "config": {
        "passPercent": 70,
        "shuffleQuestions": true,
        "timeLimitMinutes": 14,
        "questions": [
          {
            "id": "int_q03_1",
            "type": "SINGLE_CHOICE",
            "content": "Một quỹ đầu tư của Mỹ mua 2% cổ phiếu của một ngân hàng Việt Nam trên sàn chứng khoán HOSE mà không tham gia hội đồng quản trị. Đây là hình thức đầu tư nào?",
            "options": [
              {
                "id": "d",
                "text": "Tín dụng thương mại"
              },
              {
                "id": "c",
                "text": "Hỗ trợ phát triển chính thức (ODA)"
              },
              {
                "id": "a",
                "text": "Đầu tư trực tiếp nước ngoài (FDI)"
              },
              {
                "id": "b",
                "text": "Đầu tư gián tiếp nước ngoài (FPI)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Mua tỷ lệ nhỏ cổ phiếu trên sàn chứng khoán không tham gia điều hành là Đầu tư gián tiếp (FPI).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "int_q03_2",
            "type": "SINGLE_CHOICE",
            "content": "Trong mô hình **OLI** của Dunning, việc Việt Nam có chi phí nhân công cạnh tranh, vị trí cửa ngõ ASEAN và nhiều hiệp định FTA thuộc lợi thế nào?",
            "options": [
              {
                "id": "c",
                "text": "Lợi thế nội bộ hóa (Internalization — I)"
              },
              {
                "id": "b",
                "text": "Lợi thế địa điểm (Location — L)"
              },
              {
                "id": "a",
                "text": "Lợi thế sở hữu (Ownership — O)"
              },
              {
                "id": "d",
                "text": "Lợi thế tuyệt đối tuyệt đối"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Các đặc điểm hấp dẫn của quốc gia tiếp nhận vốn thuộc Lợi thế địa điểm (Location).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "int_q03_3",
            "type": "SINGLE_CHOICE",
            "content": "Tập đoàn Intel xây dựng mới hoàn toàn nhà máy lắp ráp và kiểm định chip tại Khu Công nghệ cao TP.HCM. Đây là hình thức FDI nào?",
            "options": [
              {
                "id": "a",
                "text": "FDI theo hình thức Đầu tư mới (Greenfield Investment)"
              },
              {
                "id": "d",
                "text": "Viện trợ không hoàn lại ODA"
              },
              {
                "id": "c",
                "text": "Đầu tư gián tiếp FPI"
              },
              {
                "id": "b",
                "text": "FDI theo hình thức Mua bán & Sáp nhập (M&A)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Xây dựng mới cơ sở vật chất, nhà máy từ đầu là Greenfield Investment.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "int_q03_4",
            "type": "SINGLE_CHOICE",
            "content": "Rủi ro vĩ mô nào thường gắn với dòng vốn **FPI** nhiều hơn so với **FDI**?",
            "options": [
              {
                "id": "b",
                "text": "Gây ô nhiễm môi trường từ nhà máy sản xuất"
              },
              {
                "id": "d",
                "text": "Không thể giao dịch trên sàn chứng khoán"
              },
              {
                "id": "a",
                "text": "Tính thanh khoản cao nên dễ rút vốn ồ ạt (đảo chiều dòng vốn nóng) khi thị trường tài chính biến động"
              },
              {
                "id": "c",
                "text": "Mất nhiều năm xây dựng cơ sở hạ tầng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "FPI đầu tư vào cổ phiếu/trái phiếu nên có thể bán tháo rút vốn rất nhanh gây bất ổn tỷ giá và thị trường chứng khoán.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "int_q03_5",
            "type": "SINGLE_CHOICE",
            "content": "Khoản tiền mà người lao động Việt Nam làm việc ở Nhật Bản, Hàn Quốc, Mỹ gửi về cho gia đình trong nước gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Vốn ODA"
              },
              {
                "id": "c",
                "text": "Thuế quan đối kháng"
              },
              {
                "id": "d",
                "text": "Tô hạn ngạch"
              },
              {
                "id": "b",
                "text": "Kiều hối (Remittances)"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Kiều hối (Remittances) là nguồn ngoại tệ quan trọng đóng góp vào cán cân thanh toán và tiêu dùng nội địa.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "int_q03_6",
            "type": "SINGLE_CHOICE",
            "content": "Hành vi một công ty con FDI tại Việt Nam liên tục báo lỗ nhiều năm dù doanh thu tăng mạnh nhờ mua nguyên liệu giá cao bất thường từ công ty mẹ ở nước thuế suất thấp là dấu hiệu của:",
            "options": [
              {
                "id": "c",
                "text": "Lợi thế kinh tế theo quy mô"
              },
              {
                "id": "b",
                "text": "Chuyển giá (Transfer Pricing) nhằm né thuế thu nhập doanh nghiệp"
              },
              {
                "id": "a",
                "text": "Chuyển giao công nghệ"
              },
              {
                "id": "d",
                "text": "Bán phá giá ngược"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Định giá giao dịch nội bộ bất thường để dịch chuyển lợi nhuận sang thiên đường thuế là hành vi Chuyển giá.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "int_q03_7",
            "type": "SINGLE_CHOICE",
            "content": "Công ty con có lợi nhuận 80 triệu USD, thuế suất thực tế 7%, thuộc tập đoàn doanh thu 2 tỷ euro. Theo thuế tối thiểu toàn cầu 15%, phần thuế bổ sung (tính đơn giản) là bao nhiêu?",
            "options": [
              {
                "id": "b",
                "text": "12 triệu USD"
              },
              {
                "id": "d",
                "text": "Không phải nộp"
              },
              {
                "id": "a",
                "text": "6,4 triệu USD"
              },
              {
                "id": "c",
                "text": "5,6 triệu USD"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "(15% − 7%) × 80 = 6,4 triệu USD. Tập đoàn vượt ngưỡng 750 triệu euro nên thuộc diện áp dụng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          },
          {
            "id": "int_q03_8",
            "type": "SINGLE_CHOICE",
            "content": "Hãng đồ uống có công thức bí mật và thương hiệu mạnh. Thị trường nước ngoài rất lớn nhưng đối tác địa phương từng làm lộ bí quyết của hãng khác. Theo OLI, cách thâm nhập phù hợp là:",
            "options": [
              {
                "id": "a",
                "text": "Đầu tư trực tiếp, tự kiểm soát khâu pha chế"
              },
              {
                "id": "b",
                "text": "Bán giấy phép kèm toàn bộ công thức"
              },
              {
                "id": "c",
                "text": "Chỉ mua cổ phiếu công ty địa phương trên sàn"
              },
              {
                "id": "d",
                "text": "Không vào thị trường vì thiếu lợi thế sở hữu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hãng có O, có L và rủi ro khi giao cho bên ngoài cao nên I mạnh. Đủ cả ba thì chọn FDI.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3"
          }
        ]
      },
      "estimatedMinutes": 14,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i03_assign",
      "moduleId": "int_m03",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Giữa kỳ — Thuyết trình Nhóm (20%): Phân tích FDI hoặc Xuất khẩu Ngành hàng Việt Nam",
      "summary": "Nộp link Slide thuyết trình (Google Slides / Canva) chấm theo đúng Rubric RUB018b của Đề cương 000838.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung và lập luận phải do bạn viết. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu Bài tập Thuyết trình Giữa kỳ (20% Tổng điểm • Đóng góp CLO1, CLO2, CLO3, CLO4, CLO5, CLO6)\n- **Chủ đề**: Chọn 1 tập đoàn FDI lớn tại Việt Nam (VD: Samsung, Intel, Lego, Foxconn, Toyota...) **HOẶC** 1 ngành hàng xuất khẩu chủ lực của Việt Nam.\n- **Nội dung bắt buộc**:\n  1. Phân tích động cơ và lợi thế theo khung **OLI** (nếu là FDI) hoặc **Lợi thế so sánh & Rào cản TBT/SPS** (nếu là xuất khẩu).\n  2. Số liệu cập nhật (kim ngạch, vốn đăng ký/thực hiện, tỷ lệ nội địa hóa, tác động việc làm).\n  3. Đánh giá thách thức và đề xuất giải pháp nâng cao giá trị gia tăng cho doanh nghiệp Việt Nam.\n- **Hình thức nộp**: Dán link Google Slides / Canva (chế độ công khai xem).",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Hình thức trình bày thuyết trình (Font chữ, màu sắc, kết cấu logic, bảng biểu)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Slide rõ ràng, biểu đồ số liệu thương mại/FDI trực quan."
          },
          {
            "criterion": "Nội dung trình bày (Số liệu cập nhật, nhận định riêng, đề xuất giải pháp)",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Vận dụng chuẩn lý thuyết KTQT và số liệu thực tế cập nhật."
          },
          {
            "criterion": "Hỗ trợ kỹ thuật (PowerPoint/Canva, bản đồ chuỗi cung ứng, hình ảnh)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Phối hợp hiệu quả các công cụ trực quan minh họa."
          },
          {
            "criterion": "Kỹ năng thuyết trình & Tương tác (Rành mạch, trả lời phản biện, phối hợp nhóm)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Trình bày thuyết phục, phân bổ thời gian tốt, trả lời phản biện sắc bén."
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
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=kMZaveUc2I0",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i04_art",
      "moduleId": "int_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Năm nấc thang liên kết kinh tế",
      "summary": "Từ khu vực mậu dịch tự do đến liên minh kinh tế, tạo lập và chuyển hướng thương mại.",
      "contentText": "> Câu hỏi của bài: **ký hiệp định rồi mua hàng của nước bạn. Có khi nào ta lại thiệt?**\n\nHọc xong bài này, bạn phân biệt được các cấp độ liên kết và tính được lợi, hại khi tham gia một khối *(CLO1, CLO2, CLO3)*.\n\n## 1. Liên kết kinh tế quốc tế là gì?\n\nĐó là quá trình các nước giảm rào cản và phối hợp chính sách để nền kinh tế gắn với nhau hơn. Lên mỗi nấc, các nước được thêm lợi ích và **nhường thêm một phần quyền tự quyết**.\n\n| Nấc | Tên | Có thêm gì | Ví dụ |\n| :---: | :--- | :--- | :--- |\n| 1 | Khu vực mậu dịch tự do | Bỏ thuế trong khối | CPTPP, EVFTA |\n| 2 | Liên minh thuế quan | Biểu thuế chung với bên ngoài | EU với Thổ Nhĩ Kỳ (hàng công nghiệp) |\n| 3 | Thị trường chung | Vốn và lao động tự do đi lại | Thị trường chung châu Âu |\n| 4 | Liên minh kinh tế và tiền tệ | Phối hợp chính sách, đồng tiền chung | Khu vực đồng euro |\n| 5 | Liên minh toàn diện | Thống nhất cả tài khóa, thể chế | Chưa có ví dụ trọn vẹn giữa các quốc gia |\n\n## 2. Vì sao FTA cần quy tắc xuất xứ?\n\nTrong FTA, mỗi nước giữ **biểu thuế riêng** với bên ngoài. Hàng từ nước thứ ba có thể vào nước thuế thấp rồi đi vòng sang nước thuế cao. **Quy tắc xuất xứ** ngăn việc này. Liên minh thuế quan có biểu thuế chung nên không cần kiểm tra xuất xứ cho hàng đã vào khối.\n\n> [!EXAMPLE] Ví dụ 1: Đi vòng để tránh thuế\n> Hai nước A và B có FTA. Thuế ô tô từ nước ngoài khối: A thu 5%, B thu 40%.\n> **Xe giá 20.000 USD từ nước C vào thẳng B:** thuế 8.000 USD.\n> **Đi qua A rồi sang B, không có quy tắc xuất xứ:** thuế 1.000 USD. Tiết kiệm 7.000 USD mỗi xe.\n> **Kết quả nếu không ngăn:** thuế 40% của B mất tác dụng.\n> **Quy tắc xuất xứ:** xe phải có, ví dụ, 45% giá trị tạo ra trong khối mới được miễn thuế.\n\n## 3. Tạo lập và chuyển hướng thương mại\n\nJacob Viner (1950) chỉ ra hai tác động ngược chiều:\n\n- **Tạo lập thương mại:** hàng trong nước đắt được thay bằng hàng của nước thành viên **rẻ hơn**. Tăng phúc lợi.\n- **Chuyển hướng thương mại:** hàng từ nước ngoài khối rẻ được thay bằng hàng của thành viên **đắt hơn**, chỉ vì được miễn thuế. Giảm hiệu quả.\n\n> [!EXAMPLE] Ví dụ 2: Khi nào ký hiệp định lại thiệt?\n> Nước H mua nồi cơm điện. Giá: trong nước 60, nước M 45, nước N 40 USD. Thuế nhập khẩu 30%.\n> **Trước hiệp định:** từ M là 58,5; từ N là 52. H mua của **N**, trả cho N 40, ngân sách thu 12.\n> **Ký hiệp định với M:** từ M còn 45, từ N vẫn 52. H chuyển sang mua của **M**.\n> **Người mua lợi:** 7 USD mỗi chiếc. **Ngân sách mất:** 12 USD mỗi chiếc.\n> **Tính trên lượng mua cũ, quốc gia thiệt:** 5 USD, đúng bằng phần giá M đắt hơn N. Đây là **chuyển hướng**.\n> **Nếu thuế ban đầu là 100%:** từ N là 80, từ M là 90, H tự sản xuất với giá 60. Ký với M rồi mua ở giá 45, tiết kiệm 15 mỗi chiếc. Đây là **tạo lập**.\n\nVậy câu trả lời cho đầu bài: có, khi hiệp định làm ta bỏ nguồn rẻ nhất. Khối càng **lớn**, đối tác càng **hiệu quả** và thuế với bên ngoài càng **thấp** thì nguy cơ này càng nhỏ.\n\n## 4. Tác động dài hạn\n\nNgoài hai tác động trên, liên kết còn tạo ra lợi ích theo quy mô, tăng cạnh tranh, thu hút đầu tư và thúc đẩy cải cách trong nước. Nhiều nghiên cứu cho rằng phần dài hạn này quan trọng hơn phần ngắn hạn.\n\n## Tự kiểm tra trước khi sang bài sau\n\nTrước FTA, một nước nhập thép của nước ngoài khối giá 500 với thuế 20%. Nước thành viên bán giá 560. Sau FTA, nước này mua của ai? Là tạo lập hay chuyển hướng?\n\n*Đáp án: của thành viên, vì 560 thấp hơn 600. Đây là chuyển hướng thương mại.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i04_art2",
      "moduleId": "int_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: WTO và ASEAN",
      "summary": "Hệ thống thương mại đa phương, cách giải quyết tranh chấp và cộng đồng kinh tế ASEAN.",
      "contentText": "> Câu hỏi của bài: **đã có WTO với hơn 160 thành viên, vì sao các nước vẫn đua nhau ký hiệp định riêng?**\n\nHọc xong bài này, bạn trình bày được vai trò, nguyên tắc và khó khăn của WTO, so sánh được với cách liên kết của ASEAN *(CLO1, CLO3)*.\n\n## 1. Từ GATT đến WTO\n\nSau Thế chiến thứ hai, 23 nước ký **GATT** (1947) để cắt giảm thuế quan. Qua nhiều vòng đàm phán, vòng Uruguay lập ra **WTO**, hoạt động từ 01/01/1995. WTO quản lý ba mảng lớn: hàng hóa (GATT), dịch vụ (GATS) và sở hữu trí tuệ (TRIPS).\n\n## 2. WTO làm gì?\n\n1. Quản lý các hiệp định.\n2. Làm diễn đàn đàm phán.\n3. Giải quyết tranh chấp.\n4. Rà soát chính sách của thành viên.\n5. Hỗ trợ kỹ thuật cho nước đang phát triển.\n\n**Các nguyên tắc:** không phân biệt đối xử (MFN và NT), mở cửa dần, dễ dự đoán nhờ **cam kết trần**, cạnh tranh công bằng, và ưu tiên cho nước đang phát triển.\n\n**Thuế suất cam kết** là mức trần, **thuế suất áp dụng** có thể thấp hơn. Một nước cam kết trần 25%, đang áp 15%, có thể tăng lên 25% mà không vi phạm. Tăng lên 30% thì vi phạm.\n\n## 3. Giải quyết tranh chấp\n\nThành viên khiếu nại phải **tham vấn** trước. Nếu không xong, một **ban hội thẩm** xem xét và ra báo cáo. Bên thua phải sửa chính sách, nếu không bên thắng có thể được phép trả đũa.\n\nTừ cuối năm 2019, **Cơ quan Phúc thẩm** ngừng hoạt động vì không bổ nhiệm được thành viên mới. Bên thua có thể kháng cáo vào \"khoảng không\" để trì hoãn. Đây là điểm yếu lớn nhất của hệ thống.\n\n> [!EXAMPLE] Ví dụ 1: Đi hết một vụ tranh chấp giả định\n> **Tình huống:** nước E cấm nhập tôm từ mọi nước nuôi ở vùng nhiệt đới, nói là vì an toàn. Tôm nuôi trong nước E không bị kiểm tra.\n> **Lập luận của nước xuất khẩu:** vi phạm NT vì hàng nội không chịu cùng quy định; vi phạm quy định SPS vì thiếu đánh giá khoa học.\n> **Bước 1:** tham vấn trong 60 ngày.\n> **Bước 2:** lập ban hội thẩm.\n> **Kết quả hợp lý:** E được giữ kiểm tra an toàn, nhưng phải dựa trên khoa học và áp dụng như nhau.\n> **Bài học:** WTO không cấm bảo vệ sức khỏe. WTO cấm **lấy cớ** bảo vệ sức khỏe.\n\n## 4. Vì sao vẫn ký hiệp định riêng?\n\nWTO quyết định bằng **đồng thuận**. Với hơn 160 thành viên có lợi ích khác nhau, vòng Doha khởi động năm 2001 đến nay chưa hoàn tất. Các nước muốn đi nhanh hơn và bàn các chủ đề mới như thương mại số, môi trường thì tìm đến nhóm nhỏ hơn. Đó là câu trả lời cho đầu bài. Dù vậy, WTO vẫn là **nền chung**: mọi hiệp định riêng đều xây trên các nguyên tắc của WTO.\n\nViệt Nam gia nhập WTO ngày **11/01/2007**, là thành viên thứ 150.\n\n## 5. ASEAN và Cộng đồng Kinh tế ASEAN\n\nASEAN thành lập ngày 08/8/1967 với 5 nước. Việt Nam gia nhập năm 1995. Tháng 10/2025, Timor-Leste trở thành thành viên thứ **11** ([ASEAN Magazine](https://theaseanmagazine.asean.org/?p=7588)).\n\n**Các mốc kinh tế:** khu vực mậu dịch tự do AFTA (1992), Cộng đồng Kinh tế ASEAN, viết tắt AEC (cuối năm 2015), và RCEP cùng năm đối tác (có hiệu lực từ năm 2022).\n\nAEC hướng tới một thị trường và cơ sở sản xuất chung. Tên gọi là \"cộng đồng\", nhưng mức liên kết thực tế **thấp hơn thị trường chung**: thuế trong khối đã gần như bằng 0, còn lao động chỉ được tạo thuận lợi trong một số ngành nghề có thỏa thuận công nhận tay nghề.\n\n> [!EXAMPLE] Ví dụ 2: Cộng gộp xuất xứ trong ASEAN\n> Hiệp định yêu cầu 40% giá trị trong khu vực. Sản phẩm bán giá 100 USD.\n> **Nguyên liệu từ ngoài khối:** 65 USD. **Từ Thái Lan:** 15 USD. **Chi phí tại Việt Nam:** 20 USD.\n> **Chỉ tính Việt Nam:** 20%, không đạt.\n> **Cộng gộp với nguyên liệu có xuất xứ Thái Lan:** 35%, vẫn chưa đạt.\n> **Đổi 8 USD nguyên liệu ngoài khối sang nhà cung cấp Malaysia:** 43%, đạt.\n> **Lợi ích:** thuế ở nước nhập khẩu từ 10% về 0%, tiết kiệm 10 USD mỗi sản phẩm. Nếu nguyên liệu Malaysia đắt hơn 3 USD thì vẫn lời.\n\n**Cách làm việc của ASEAN** dựa trên đồng thuận và không can thiệp. Cách này giữ được sự đoàn kết giữa các nước rất khác nhau, đổi lại quyết định chậm và khó buộc thực thi.\n\n## Tự kiểm tra trước khi sang bài sau\n\nMột thành viên WTO cam kết trần 40%, đang áp 10%, nay tăng lên 35% cho mọi thành viên. Có vi phạm không?\n\n*Đáp án: không, vì vẫn dưới mức trần và áp dụng như nhau.*",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i04_art3",
      "moduleId": "int_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.3: EU, CPTPP và cách doanh nghiệp tận dụng FTA",
      "summary": "Quá trình hình thành EU, các hiệp định thế hệ mới, quy tắc xuất xứ và bài học cho Việt Nam.",
      "contentText": "> Câu hỏi của bài: **hiệp định cho thuế 0%, vì sao nhiều doanh nghiệp vẫn chọn nộp thuế?**\n\nHọc xong bài này, bạn so sánh được các liên kết tiêu biểu và lập được kế hoạch tận dụng ưu đãi cho một doanh nghiệp *(CLO3, CLO4, CLO5, CLO6)*.\n\n## 1. Liên minh châu Âu\n\nEU là ví dụ rõ nhất về việc **leo từng nấc thang**:\n\n- **1951:** Cộng đồng Than Thép, 6 nước.\n- **1957:** Hiệp ước Rome, Cộng đồng Kinh tế châu Âu.\n- **1968:** liên minh thuế quan.\n- **1993:** thị trường chung và Liên minh châu Âu.\n- **1999:** đồng euro.\n- **2020:** Vương quốc Anh rời khối.\n\nHiện EU có 27 nước. Từ 01/01/2026, Bulgaria dùng đồng euro, đưa số nước trong khu vực đồng euro lên **21** ([Báo Thế giới và Việt Nam](https://baoquocte.vn/eurozone-chinh-thuc-ket-nap-thanh-vien-thu-21-341965.html)).\n\n**Bài học từ khủng hoảng nợ 2010:** các nước chung đồng tiền nhưng ngân sách riêng. Nước gặp khó không thể tự phá giá tiền để tăng xuất khẩu. Mỗi nấc thang đều có giá của nó.\n\n## 2. CPTPP và hiệp định thế hệ mới\n\nCPTPP có hiệu lực với Việt Nam từ 14/01/2019, gồm 11 nước sáng lập, sau đó có thêm Vương quốc Anh. EVFTA có hiệu lực từ 01/8/2020.\n\n\"Thế hệ mới\" nghĩa là ngoài thuế còn có cam kết về lao động, môi trường, sở hữu trí tuệ, mua sắm công, doanh nghiệp nhà nước và thương mại số. Vì vậy, chúng thay đổi cả **luật trong nước**.\n\n| | WTO | ASEAN | EU | CPTPP |\n| :--- | :--- | :--- | :--- | :--- |\n| Phạm vi | Toàn cầu | Khu vực | Khu vực | Xuyên châu lục |\n| Mức liên kết | Quy tắc chung | FTA và hợp tác | Rất sâu | FTA tiêu chuẩn cao |\n| Quyết định | Đồng thuận | Đồng thuận | Có cơ quan siêu quốc gia | Hội đồng các bên |\n| Đồng tiền chung | Không | Không | Có, 21 nước | Không |\n\n> [!TIP] Góc nhìn Việt Nam: 17 hiệp định và 1/5 kim ngạch được hưởng ưu đãi\n> Theo Trung tâm WTO và Hội nhập, đến tháng 10/2026 Việt Nam có 17 FTA đang có hiệu lực. Mới nhất là hiệp định với UAE, hiệu lực từ 03/02/2026. Hiệp định với khối EFTA được ký ngày 18/10/2026, đang chờ phê chuẩn.\n> Năm 2025, hàng xuất khẩu dùng giấy chứng nhận xuất xứ ưu đãi đạt khoảng 95,06 tỷ USD, bằng khoảng 20% tổng xuất khẩu. Với CPTPP, tỷ lệ tận dụng chỉ khoảng 10%.\n> Lưu ý khi đọc số này: hàng vào thị trường vốn đã có thuế thường bằng 0 thì không cần chứng nhận ưu đãi, nên không phải toàn bộ 80% còn lại là bị bỏ lỡ.\n> Nguồn: [Trung tâm WTO](https://trungtamwto.vn/thong-ke/12065-tong-hop-cac-fta-cua-viet-nam-tinh-den-thang-10-2024); [VCCI, 18/11/2026](https://vcci.com.vn/tin-tuc/xuat-khau-dung-c-o-uu-dai-dat-95-06-ty-usd); [VCCI, 25/11/2026](https://vcci.com.vn/tin-tuc/ty-le-tan-dung-c-o-uu-dai-cptpp-tang-gan-4-lan-sau-7-nam).\n\n## 3. Quy tắc xuất xứ trong thực tế\n\nCó ba cách chứng minh hàng \"đủ Việt Nam\":\n\n- **Xuất xứ thuần túy:** nuôi trồng, khai thác hoàn toàn trong nước.\n- **Chuyển đổi mã HS:** nguyên liệu và thành phẩm thuộc nhóm hàng khác nhau.\n- **Hàm lượng giá trị khu vực (RVC):**\n\n$$RVC = \\frac{\\text{Giá FOB} - \\text{Nguyên liệu không xuất xứ}}{\\text{Giá FOB}} \\times 100\\%$$\n\nDệt may có quy tắc riêng: EVFTA yêu cầu **từ vải trở đi**, CPTPP yêu cầu **từ sợi trở đi**, chặt hơn.\n\n> [!EXAMPLE] Ví dụ 1: Có đáng xin ưu đãi không?\n> Lô hàng 100.000 USD FOB, thuế thông thường 8%, thuế ưu đãi 0%.\n> **Nguyên liệu không xuất xứ:** 52.000 USD. **RVC:** 48%, đạt yêu cầu 40%.\n> **Thuế tiết kiệm:** 8.000 USD, người mua hưởng trước, hai bên thương lượng chia nhau.\n> **Chi phí hồ sơ, lưu trữ, nhân sự:** 900 USD.\n> **Lợi ích ròng:** 7.100 USD. Nên làm.\n> **Nếu thuế thông thường chỉ 1%:** tiết kiệm 1.000 USD, lợi ròng 100 USD. Nhiều doanh nghiệp sẽ bỏ qua.\n\nĐây là câu trả lời cho đầu bài: doanh nghiệp nộp thuế khi **không đạt xuất xứ**, khi **mức chênh quá nhỏ** so với chi phí, hoặc đơn giản là **không biết**. Hai lý do đầu là tính toán, lý do thứ ba là thiệt hại có thể tránh.\n\n## 4. Kế hoạch cho một doanh nghiệp nhỏ\n\n> [!EXAMPLE] Ví dụ 2: Xưởng túi vải 60 người muốn vào châu Âu\n> **Tuần 1, tra cứu:** mã HS, thuế thường, thuế EVFTA, quy tắc xuất xứ.\n> **Tuần 2, soi nguyên liệu:** vải nhập từ nước ngoài hiệp định, có thể không đạt.\n> **Tuần 3, tìm giải pháp:** vải trong nước đắt hơn 4%, thuế tiết kiệm được 6%. Chuyển đổi vẫn lời.\n> **Tuần 4, chuẩn bị hồ sơ:** hóa đơn mua vải, bảng định mức, sơ đồ sản xuất, lưu theo thời hạn quy định.\n> **Phân công nhóm:** một người lo mã HS và thuế, một người lo nguyên liệu, một người lo tiêu chuẩn, một người tổng hợp. Cả nhóm kiểm tra chéo.\n> **Các tỷ lệ trên là giả định** để minh họa cách tính.\n\n## 5. Bài học hội nhập cho Việt Nam\n\n1. Cải cách trong nước đi trước, hiệp định đi sau thì mới tận dụng được.\n2. Phát triển **nguyên liệu và công nghiệp hỗ trợ** để đạt xuất xứ.\n3. Đa dạng hóa thị trường.\n4. Giữ chữ tín: gian lận xuất xứ của một công ty có thể khiến **cả ngành** bị điều tra. Đây là trách nhiệm của mỗi nhà quản trị với đất nước.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> **Nhầm liên minh thuế quan với thị trường chung.** Thị trường chung có thêm tự do vốn và lao động.\n> **Nói mọi nước EU đều dùng euro.** Chỉ 21 trong 27 nước.\n> **Tin rằng có FTA thì tự động được thuế 0%.** Phải đạt xuất xứ, có chứng từ và đúng lộ trình.\n\n## Tự kiểm tra cuối chương\n\nGiá FOB 50 USD, nguyên liệu không xuất xứ 32 USD, yêu cầu RVC 40%. Có đạt không? Cần giảm nguyên liệu không xuất xứ xuống mức nào?\n\n*Đáp án: RVC = 36%, chưa đạt. Cần giảm xuống tối đa 30 USD.*\n\n---\n\n### Nguồn học liệu mở đọc thêm\n- [Trung tâm WTO và Hội nhập, VCCI](https://trungtamwto.vn/), văn bản và biểu thuế các hiệp định.\n- [WTO](https://www.wto.org/) và [cổng thông tin EU](https://european-union.europa.eu/index_en).\n- [Free Trade Areas vs. Customs Unions](https://www.youtube.com/watch?v=K_zJ2henMhI), video ngắn.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i04_fc",
      "moduleId": "int_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Liên kết Kinh tế Quốc tế (6 thẻ)",
      "summary": "Ghi nhớ 5 cấp độ liên kết, Trade Creation vs Trade Diversion, WTO, AEC, EU và CPTPP.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "int_fc04_1",
            "front": "Thứ tự 5 cấp độ Liên kết kinh tế quốc tế từ thấp đến cao?",
            "back": "1. Khu vực Mậu dịch Tự do (FTA) → 2. Liên minh Thuế quan → 3. Thị trường Chung → 4. Liên minh Kinh tế & Tiền tệ → 5. Liên minh Toàn diện."
          },
          {
            "id": "int_fc04_2",
            "front": "Khác biệt giữa Khu vực Mậu dịch Tự do (FTA) và Liên minh Thuế quan (Customs Union)?",
            "back": "Liên minh Thuế quan có thêm Biểu thuế quan chung (CET) với các nước ngoài khối; FTA thì mỗi thành viên tự giữ biểu thuế riêng với nước ngoài khối."
          },
          {
            "id": "int_fc04_3",
            "front": "Tại sao FTA bắt buộc phải có Quy tắc Xuất xứ (Rules of Origin — C/O)?",
            "back": "Để ngăn hàng hóa từ nước ngoài khối nhập qua nước thành viên có thuế thấp rồi trung chuyển hưởng thuế 0% sang nước thành viên khác (chệch hướng thương mại)."
          },
          {
            "id": "int_fc04_4",
            "front": "Phân biệt Tạo lập thương mại (Trade Creation) và Chuyển hướng thương mại (Trade Diversion)?",
            "back": "Trade Creation: thay hàng nội địa đắt bằng hàng trong khối rẻ hơn (tăng phúc lợi). Trade Diversion: thay hàng ngoài khối rẻ bằng hàng trong khối đắt hơn do ưu đãi thuế."
          },
          {
            "id": "int_fc04_5",
            "front": "Việt Nam chính thức trở thành thành viên thứ 150 của WTO vào năm nào?",
            "back": "Năm 2007 (chính thức từ ngày 11/01/2007)."
          },
          {
            "id": "int_fc04_6",
            "front": "Điểm mới của các FTA thế hệ mới (CPTPP, EVFTA) so với FTA truyền thống?",
            "back": "Không chỉ cắt giảm thuế hàng hóa mà còn mở cửa dịch vụ, đầu tư, mua sắm công, sở hữu trí tuệ, thương mại số, lao động và phát triển bền vững."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i04_quiz",
      "moduleId": "int_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Liên kết kinh tế quốc tế (7 câu • 12 phút)",
      "summary": "Kiểm tra các cấp độ liên kết, WTO, ASEAN, EU, CPTPP và quy tắc xuất xứ.",
      "contentText": "",
      "config": {
        "questions": [
          {
            "id": "int_q04_1",
            "type": "SINGLE_CHOICE",
            "content": "Liên minh thuế quan khác khu vực mậu dịch tự do ở điểm nào?",
            "options": [
              {
                "id": "d",
                "text": "Giữ nguyên thuế giữa các thành viên"
              },
              {
                "id": "b",
                "text": "Có đồng tiền chung"
              },
              {
                "id": "a",
                "text": "Có biểu thuế chung đối với nước ngoài khối"
              },
              {
                "id": "c",
                "text": "Cho lao động tự do di chuyển"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cả hai đều bỏ thuế trong khối. Liên minh thuế quan thêm biểu thuế chung với bên ngoài.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_q04_2",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao Cộng đồng Kinh tế ASEAN chưa phải là một thị trường chung đầy đủ?",
            "options": [
              {
                "id": "a",
                "text": "Vốn và lao động chưa được tự do di chuyển hoàn toàn trong khối"
              },
              {
                "id": "d",
                "text": "ASEAN có đồng tiền chung nhưng không có ngân hàng trung ương"
              },
              {
                "id": "c",
                "text": "Các nước ASEAN không có FTA với bên ngoài"
              },
              {
                "id": "b",
                "text": "Thuế quan trong khối còn rất cao"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thuế trong khối đã gần bằng 0, nhưng di chuyển lao động mới được tạo thuận lợi ở một số ngành nghề.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_q04_3",
            "type": "SINGLE_CHOICE",
            "content": "Trước hiệp định, nước K mua hàng của nước ngoài khối với giá 80 USD, thuế 25%. Sau khi ký với nước L bán giá 92 USD, thuế 0%, K chuyển sang mua của L. Đây là hiện tượng gì?",
            "options": [
              {
                "id": "b",
                "text": "Tạo lập thương mại, vì giá người mua trả giảm"
              },
              {
                "id": "c",
                "text": "Bán phá giá, vì L bán rẻ hơn 100"
              },
              {
                "id": "d",
                "text": "Tô hạn ngạch"
              },
              {
                "id": "a",
                "text": "Chuyển hướng thương mại, vì nguồn mới có giá gốc cao hơn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Người mua trả 92 thay vì 100, nhưng giá gốc tăng từ 80 lên 92. Nguồn hiệu quả hơn bị thay thế.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_q04_4",
            "type": "SINGLE_CHOICE",
            "content": "Sản phẩm giá FOB 200 USD, nguyên liệu không xuất xứ 130 USD. Hiệp định yêu cầu RVC từ 40%. Doanh nghiệp cần thay tối thiểu bao nhiêu USD nguyên liệu bằng nguồn có xuất xứ?",
            "options": [
              {
                "id": "d",
                "text": "Không cần thay"
              },
              {
                "id": "a",
                "text": "10 USD"
              },
              {
                "id": "b",
                "text": "50 USD"
              },
              {
                "id": "c",
                "text": "80 USD"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "RVC hiện tại là 70/200 = 35%. Để đạt 40%, nguyên liệu không xuất xứ tối đa là 120 USD, tức giảm 10 USD.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_q04_5",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao nhiều nước ký hiệp định riêng dù đã là thành viên WTO?",
            "options": [
              {
                "id": "c",
                "text": "Hiệp định riêng thay thế hoàn toàn quy tắc của WTO"
              },
              {
                "id": "a",
                "text": "Đàm phán trong WTO cần đồng thuận của rất nhiều nước nên chậm, nhóm nhỏ đi nhanh và sâu hơn"
              },
              {
                "id": "b",
                "text": "WTO cấm giảm thuế"
              },
              {
                "id": "d",
                "text": "WTO chỉ dành cho nước phát triển"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vòng Doha chưa hoàn tất sau hơn hai thập kỷ. WTO vẫn là nền chung cho các hiệp định riêng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_q04_6",
            "type": "SINGLE_CHOICE",
            "content": "Từ năm 2026, có bao nhiêu nước EU sử dụng đồng euro?",
            "options": [
              {
                "id": "b",
                "text": "27"
              },
              {
                "id": "c",
                "text": "19"
              },
              {
                "id": "a",
                "text": "21"
              },
              {
                "id": "d",
                "text": "12"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bulgaria dùng euro từ 01/01/2026, trở thành nước thứ 21. EU có 27 thành viên.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_q04_7",
            "type": "SINGLE_CHOICE",
            "content": "Đối tác nước ngoài đề nghị công ty bạn dán nhãn \"Made in Vietnam\" cho hàng nhập nguyên chiếc để hưởng thuế thấp. Quyết định đúng là:",
            "options": [
              {
                "id": "c",
                "text": "Đồng ý nhưng chỉ làm một lô"
              },
              {
                "id": "b",
                "text": "Đồng ý nếu lợi nhuận trên 20%"
              },
              {
                "id": "d",
                "text": "Đồng ý nếu đối tác chịu trách nhiệm bằng miệng"
              },
              {
                "id": "a",
                "text": "Từ chối, vì là gian lận xuất xứ và có thể khiến cả ngành bị điều tra"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Gian lận xuất xứ vi phạm pháp luật. Hậu quả có thể là thuế trừng phạt lên toàn ngành, ảnh hưởng nhiều doanh nghiệp làm ăn đúng.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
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
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i04_assign",
      "moduleId": "int_m04",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Nhóm 2 (Làm việc nhóm 10%): Hồ sơ So sánh WTO, ASEAN, EU & CPTPP cho Doanh nghiệp Việt Nam",
      "summary": "Nộp link Báo cáo nhóm (Google Docs / PDF) chấm theo đúng Rubric Làm việc nhóm RUB011 của Đề cương 000838.",
      "contentText": "> **Mức dùng AI: AI-1 (AI hỗ trợ).** Bạn được dùng AI để gợi ý, sửa văn phong và tìm lỗi. Nội dung và lập luận phải do bạn viết. Cuối bài nộp, hãy ghi rõ: công cụ đã dùng, dùng vào việc gì, đã kiểm chứng và sửa những gì.\n\n## Yêu cầu Bài tập Nhóm 2 (10% Tổng điểm • Đóng góp CLO3, CLO4, CLO5, CLO6)\n- **Nhiệm vụ**: Lập bảng so sánh hệ thống 4 cơ chế hội nhập **WTO**, **ASEAN (AEC)**, **EU (EVFTA)** và **CPTPP** theo các tiêu chí: *Cấp độ liên kết, Quy mô thị trường, Cam kết cắt giảm thuế, Quy tắc xuất xứ (C/O) và Khuyến nghị hành động cho 1 doanh nghiệp SME Việt Nam*.\n- **Yêu cầu minh chứng làm việc nhóm**: Đính kèm bảng phân công nhiệm vụ và đóng góp của từng thành viên.\n- **Hình thức nộp**: Dán link Google Docs / PDF (chế độ công khai xem).",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Thái độ tham gia (Chủ động khơi gợi vấn đề và dẫn dắt thảo luận nhóm)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Tham gia đầy đủ, tích cực phối hợp đúng tiến độ."
          },
          {
            "criterion": "Kỹ năng thảo luận (Phân tích, đánh giá sắc bén các cơ chế hội nhập)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "So sánh rõ ràng, có chiều sâu học thuật và dẫn chứng thực tế."
          },
          {
            "criterion": "Chất lượng đóng góp ý kiến (Sáng tạo, đề xuất giải pháp phù hợp cho DN Việt Nam)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Đề xuất thiết thực giúp doanh nghiệp tận dụng ưu đãi C/O và vượt rào cản."
          }
        ]
      },
      "estimatedMinutes": 40,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_intecon_000838",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-24T03:27:32.229Z",
      "updatedAt": "2026-12-24T03:27:32.229Z",
      "id": "int_i04_final_quiz",
      "moduleId": "int_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (16 câu bao phủ 4 Chương • 20 phút • 60%)",
      "summary": "Phòng thi tính giờ tổng hợp kiến thức toàn khóa Kinh tế Quốc tế 000838 (CLO1–CLO6).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "int_qf_1",
            "type": "SINGLE_CHOICE",
            "content": "Chỉ tiêu **Độ mở thương mại** được xác định bằng công thức nào?",
            "options": [
              {
                "id": "b",
                "text": "$(X + M) / \\text{GDP} \\times 100\\%$"
              },
              {
                "id": "a",
                "text": "$(X - M) / \\text{GDP} \\times 100\\%$"
              },
              {
                "id": "c",
                "text": "$P_X / P_M \\times 100$"
              },
              {
                "id": "d",
                "text": "$\\text{FDI} / \\text{GDP} \\times 100\\%$"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Độ mở thương mại đo tổng kim ngạch xuất nhập khẩu trên GDP: $(X + M) / \\text{GDP} \\times 100\\%$.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_qf_2",
            "type": "SINGLE_CHOICE",
            "content": "Theo lý thuyết **Lợi thế so sánh (David Ricardo)**, ngay cả khi nước A kém hiệu quả hơn nước B ở cả 2 sản phẩm, hai nước vẫn có lợi khi giao thương nếu:",
            "options": [
              {
                "id": "b",
                "text": "Hai nước có chi phí cơ hội hoàn toàn giống hệt nhau"
              },
              {
                "id": "c",
                "text": "Hai nước áp dụng thuế quan 100%"
              },
              {
                "id": "d",
                "text": "Cả hai nước cùng xuất khẩu một mặt hàng duy nhất"
              },
              {
                "id": "a",
                "text": "Chi phí cơ hội sản xuất giữa hai nước là khác nhau"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chỉ cần tồn tại sự khác biệt về chi phí cơ hội, mỗi nước đều có lợi thế so sánh ở một mặt hàng.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_qf_3",
            "type": "SINGLE_CHOICE",
            "content": "Lý thuyết **Heckscher–Ohlin** dự đoán nước dồi dào vốn (K) và khan hiếm lao động (L) sẽ xuất khẩu nhóm hàng nào?",
            "options": [
              {
                "id": "b",
                "text": "Hàng thâm dụng vốn (máy móc, thiết bị công nghệ cao)"
              },
              {
                "id": "d",
                "text": "Không có lợi thế xuất khẩu"
              },
              {
                "id": "c",
                "text": "Chỉ xuất khẩu nông sản thô"
              },
              {
                "id": "a",
                "text": "Hàng thâm dụng lao động phổ thông"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Theo H–O, quốc gia xuất khẩu mặt hàng sử dụng nhiều yếu tố sản xuất dồi dào tương đối của mình.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_qf_4",
            "type": "SINGLE_CHOICE",
            "content": "Nguyên tắc **Đối xử Quốc gia (NT — National Treatment)** của WTO có nghĩa là gì?",
            "options": [
              {
                "id": "c",
                "text": "Ưu tiên trợ cấp riêng cho doanh nghiệp nhà nước"
              },
              {
                "id": "d",
                "text": "Cấm doanh nghiệp nước ngoài đầu tư vào trong nước"
              },
              {
                "id": "a",
                "text": "Hàng nhập khẩu sau khi hoàn thành thủ tục hải quan/nộp thuế phải được đối xử bình đẳng với hàng nội địa về thuế nội địa và quy định phân phối"
              },
              {
                "id": "b",
                "text": "Miễn 100% thuế nhập khẩu cho mọi quốc gia"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "NT cấm phân biệt đối xử giữa hàng nhập khẩu (đã qua biên giới) và hàng sản xuất trong nước.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_qf_5",
            "type": "SINGLE_CHOICE",
            "content": "Khi một quốc gia nhỏ đánh thuế nhập khẩu $t = 50$ USD/tấn làm lượng nhập khẩu còn lại là $40{,}000$ tấn, doanh thu thuế quan của Chính phủ là:",
            "options": [
              {
                "id": "a",
                "text": "500.000 USD"
              },
              {
                "id": "c",
                "text": "2.000.000 USD"
              },
              {
                "id": "b",
                "text": "1.000.000 USD"
              },
              {
                "id": "d",
                "text": "4.000.000 USD"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Doanh thu thuế $= t \\times Q_{\\text{nhập khẩu}} = 50 \\times 40{,}000 = 2{,}000{,}000$ USD.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_qf_6",
            "type": "SINGLE_CHOICE",
            "content": "Hàng rào nào sau đây thuộc nhóm **Hàng rào phi thuế quan (NTBs)**?",
            "options": [
              {
                "id": "a",
                "text": "Thuế nhập khẩu theo giá trị 10%"
              },
              {
                "id": "c",
                "text": "Hạn ngạch nhập khẩu, tiêu chuẩn kỹ thuật (TBT) và kiểm dịch (SPS)"
              },
              {
                "id": "b",
                "text": "Thuế tuyệt đối 100 USD/tấn"
              },
              {
                "id": "d",
                "text": "Thuế xuất khẩu tài nguyên"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Hạn ngạch, TBT và SPS đều là các rào cản phi thuế quan.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_qf_7",
            "type": "SINGLE_CHOICE",
            "content": "Trong mô hình **OLI** của Dunning, yếu tố **I (Internalization)** giải thích tại sao doanh nghiệp chọn:",
            "options": [
              {
                "id": "a",
                "text": "Tự mở công ty con ở nước ngoài để trực tiếp kiểm soát công nghệ và vận hành thay vì bán bản quyền (Licensing)"
              },
              {
                "id": "c",
                "text": "Ngừng xuất khẩu ra thị trường quốc tế"
              },
              {
                "id": "b",
                "text": "Chỉ mua trái phiếu chính phủ nước ngoài"
              },
              {
                "id": "d",
                "text": "Chỉ vay vốn ODA"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Internalization lý giải lợi ích của việc nội bộ hóa hoạt động qua FDI nhằm bảo vệ bí quyết và giảm chi phí giao dịch.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_qf_8",
            "type": "SINGLE_CHOICE",
            "content": "Đặc trưng phân biệt **FDI** với **FPI** là gì?",
            "options": [
              {
                "id": "b",
                "text": "FDI chỉ do Chính phủ tài trợ không hoàn lại"
              },
              {
                "id": "c",
                "text": "FPI luôn đi kèm xây dựng nhà máy sản xuất"
              },
              {
                "id": "a",
                "text": "FDI có quyền tham gia trực tiếp quản lý, điều hành doanh nghiệp và gắn bó dài hạn"
              },
              {
                "id": "d",
                "text": "FPI không thể mua bán trên thị trường chứng khoán"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "FDI gắn với quyền kiểm soát/quản trị trực tiếp và đầu tư dài hạn.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_qf_9",
            "type": "SINGLE_CHOICE",
            "content": "Cấp độ liên kết kinh tế nào có **tự do di chuyển hàng hóa, biểu thuế quan chung với bên ngoài VÀ tự do di chuyển Vốn, Lao động** (nhưng chưa nhất thiết dùng chung đồng tiền)?",
            "options": [
              {
                "id": "a",
                "text": "Khu vực Mậu dịch Tự do (FTA)"
              },
              {
                "id": "d",
                "text": "Liên minh Toàn diện"
              },
              {
                "id": "b",
                "text": "Liên minh Thuế quan (Customs Union)"
              },
              {
                "id": "c",
                "text": "Thị trường Chung (Common Market)"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Thị trường Chung (Common Market) mở rộng từ Liên minh Thuế quan bằng cách cho tự do di chuyển yếu tố sản xuất (Vốn & Lao động).",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_qf_10",
            "type": "SINGLE_CHOICE",
            "content": "Khu vực đồng Euro (**Eurozone**) thuộc cấp độ liên kết kinh tế nào?",
            "options": [
              {
                "id": "b",
                "text": "Liên minh Thuế quan"
              },
              {
                "id": "d",
                "text": "Thỏa thuận thương mại ưu đãi (PTA)"
              },
              {
                "id": "a",
                "text": "Khu vực Mậu dịch Tự do (FTA)"
              },
              {
                "id": "c",
                "text": "Liên minh Kinh tế và Tiền tệ (Economic & Monetary Union)"
              }
            ],
            "correctOptionIds": [
              "c"
            ],
            "explanation": "Eurozone có thị trường chung, đồng tiền chung Euro và Ngân hàng Trung ương châu Âu (ECB) → Liên minh Kinh tế & Tiền tệ.",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_qf_11",
            "type": "SINGLE_CHOICE",
            "content": "Khi Việt Nam tham gia một FTA làm thay thế hàng nhập khẩu giá rẻ từ nước ngoài khối bằng hàng đắt hơn từ nước thành viên trong khối (chỉ vì nước thành viên được miễn thuế), hiện tượng đó gọi là:",
            "options": [
              {
                "id": "c",
                "text": "Lợi thế kinh tế theo quy mô"
              },
              {
                "id": "b",
                "text": "Chuyển hướng thương mại (Trade Diversion)"
              },
              {
                "id": "a",
                "text": "Tạo lập thương mại (Trade Creation)"
              },
              {
                "id": "d",
                "text": "Tuần hoàn chất xám"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Trade Diversion xảy ra khi ưu đãi thuế làm chuyển nguồn nhập khẩu từ nước hiệu quả hơn (ngoài khối) sang nước kém hiệu quả hơn (trong khối).",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_qf_12",
            "type": "SINGLE_CHOICE",
            "content": "Điều kiện cốt lõi để hàng xuất khẩu của doanh nghiệp Việt Nam được hưởng thuế suất ưu đãi $0\\%$ trong **EVFTA** hoặc **CPTPP** là gì?",
            "options": [
              {
                "id": "a",
                "text": "Đáp ứng Quy tắc Xuất xứ (Rules of Origin) và có Chứng nhận xuất xứ (C/O) hợp lệ theo hiệp định"
              },
              {
                "id": "c",
                "text": "Bán hàng với giá thấp hơn giá thành"
              },
              {
                "id": "b",
                "text": "Chỉ cần có trụ sở đặt tại Việt Nam, nguyên liệu nhập từ đâu cũng được"
              },
              {
                "id": "d",
                "text": "Không cần tuân thủ tiêu chuẩn TBT/SPS của thị trường nhập khẩu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mọi FTA đều yêu cầu hàng hóa thỏa mãn Quy tắc xuất xứ (C/O) để được hưởng thuế suất ưu đãi.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_qf_13",
            "type": "SINGLE_CHOICE",
            "content": "Lô hàng 80.000 USD có thể giảm thuế từ 6% xuống 0% nếu đạt xuất xứ. Muốn đạt, công ty phải đổi nguyên liệu, tốn thêm 2.500 USD, và 600 USD hồ sơ. Nên làm thế nào?",
            "options": [
              {
                "id": "d",
                "text": "Tăng giá bán 6% để bù thuế"
              },
              {
                "id": "b",
                "text": "Không đổi, vì chi phí lớn hơn lợi ích"
              },
              {
                "id": "a",
                "text": "Đổi nguyên liệu, vì tiết kiệm 4.800 USD lớn hơn chi phí 3.100 USD"
              },
              {
                "id": "c",
                "text": "Không đổi và khai sai xuất xứ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thuế tiết kiệm = 6% × 80.000 = 4.800 USD. Trừ chi phí 3.100 USD còn lợi 1.700 USD, sau đó thương lượng chia lợi ích với người mua.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_qf_14",
            "type": "SINGLE_CHOICE",
            "content": "Thị trường chiếm 60% doanh thu của công ty vừa áp thuế bổ sung. Bộ giải pháp nào hợp lý nhất?",
            "options": [
              {
                "id": "c",
                "text": "Bán lỗ vô thời hạn để giữ thị phần"
              },
              {
                "id": "b",
                "text": "Chuyển hàng qua nước thứ ba để đổi xuất xứ"
              },
              {
                "id": "d",
                "text": "Đóng cửa công ty ngay"
              },
              {
                "id": "a",
                "text": "Đàm phán chia sẻ thuế, tăng giá trị sản phẩm và mở thêm thị trường có FTA"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cần kết hợp giải pháp ngắn hạn (chia sẻ chi phí) và dài hạn (đa dạng thị trường, nâng giá trị), tuân thủ pháp luật.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_qf_15",
            "type": "SINGLE_CHOICE",
            "content": "Vì sao mỗi doanh nghiệp xuất khẩu có trách nhiệm giữ đúng tiêu chuẩn an toàn thực phẩm?",
            "options": [
              {
                "id": "d",
                "text": "Vì người tiêu dùng nước ngoài không quan tâm đến giá"
              },
              {
                "id": "a",
                "text": "Vi phạm của một đơn vị có thể khiến thị trường tăng kiểm tra hoặc cấm cả ngành hàng của nước đó"
              },
              {
                "id": "c",
                "text": "Vì thuế quan sẽ tự động về 0%"
              },
              {
                "id": "b",
                "text": "Vì tiêu chuẩn chỉ áp dụng cho doanh nghiệp nhà nước"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Uy tín ngành hàng là tài sản chung. Đó là lý do nhà quản trị cần có trách nhiệm vượt ra ngoài công ty mình.",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4"
          },
          {
            "id": "int_qf_16",
            "type": "SINGLE_CHOICE",
            "content": "Công ty dự định thuê lao động qua môi giới thu phí rất cao của người lao động. Lãnh đạo có trách nhiệm nên:",
            "options": [
              {
                "id": "c",
                "text": "Yêu cầu người lao động giữ kín mức phí"
              },
              {
                "id": "b",
                "text": "Chấp nhận vì người lao động tự nguyện"
              },
              {
                "id": "a",
                "text": "Chọn kênh tuyển dụng hợp pháp, công khai chi phí và chịu phần phí hợp lý"
              },
              {
                "id": "d",
                "text": "Giữ hộ chiếu của lao động để tránh bỏ việc"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phí môi giới quá cao đẩy người lao động vào nợ nần và là dấu hiệu cưỡng bức lao động, có thể khiến hàng hóa bị cấm ở nhiều thị trường.",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4"
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 6
    }
  ],
  "announcements": [
    {
      "id": "int_ann_welcome",
      "classId": "public_lms_intecon_000838",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Kinh tế Quốc tế (000838)!",
      "content": "Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.2 (3 Tín chỉ • 4 Chương • Đề cương 000838), tích hợp 5 video YouTube học thuật (CrashCourse, MRU, Jacob Clifford, GlobalHub, Revision Village), giáo trình Mở Open Textbook Library & Cổng WTO/VCCI, 26 Flashcards, 55 câu Quiz tính giờ và 2 Bài tập Rubric (RUB018b & RUB011). Hãy bắt đầu từ Tổng quan & Chương 1!",
      "isPinned": true,
      "createdAt": "2026-12-24T03:27:32.229Z"
    }
  ]
}
INTECON_SEED_JSON;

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
