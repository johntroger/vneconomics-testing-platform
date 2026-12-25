<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Tiếng Anh ngành Kinh tế số (079774)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/englishDigitalEconomicsLmsSeed.ts (10 modules, 42 published items).
 */

function ensureEnglishDigitalEconomicsFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_engdig_079774';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['eng_i09_final']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'ENGDIG_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_engdig_079774",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "079774",
    "title": "Tiếng Anh ngành Kinh tế số (079774) — Khóa học Mở Miễn phí",
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 079774 • 3 Tín chỉ • 9 Chương). Trang bị từ vựng chuyên ngành, mẫu câu giao dịch, email thương mại và kỹ năng đọc – viết – trình bày bằng tiếng Anh trong 9 lĩnh vực cốt lõi của Kinh tế số: Digital Economy, AI & IoT, Network, E-Commerce, Digital Marketing, e-CRM, Data Analytics, IT Reports và Cyber Security.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "ENGD01",
    "coverTheme": "ocean-indigo",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "45 giờ lý thuyết + 105 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1): Mô tả được khái niệm của các thuật ngữ chuyên môn trong tiếng Anh về Kinh tế số.",
        "CLO2 (K1): Trình bày, giải thích những mẫu câu, mẫu giao dịch, đàm thoại bằng tiếng Anh trong các ngữ cảnh cụ thể trên các kênh online và offline.",
        "CLO3 (S1): Sử dụng những mẫu câu thoại, cấu trúc văn bản chuyên nghiệp để tiếp cận phù hợp, giải quyết vấn đề và giao tiếp đa phương tiện hiệu quả bằng tiếng Anh.",
        "CLO4 (S1): Vận dụng vào những ví dụ, tình huống giả định, mô phỏng từ thực tế sử dụng tiếng Anh.",
        "CLO5 (A2): Nâng cao được ý thức trách nhiệm cá nhân, nghiêm túc học tập, tăng cường phương pháp tự học có hiệu quả."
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
          "topic": "Chương 1: Introduction to Digital Economics",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C1 (6 câu)"
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Digital Technology (Websites, Apps, IoT & AI)",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C2 (6 câu)"
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Network and Computer",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C3 (6 câu)"
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: E-Commerce",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C4 (6 câu)"
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Digital Marketing",
          "activity": "2 bài giảng + video + 6 Flashcards + Quiz C5 (6 câu)"
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 6: e-Customer Relationship Management (e-CRM)",
          "activity": "2 bài giảng + video + 6 Flashcards + Quiz C6 (6 câu)"
        },
        {
          "week": "Tuần 7 (20g)",
          "topic": "Chương 7: Data Development",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C7 (6 câu)"
        },
        {
          "week": "Tuần 8 (20g)",
          "topic": "Chương 8: Information Technology & Business Reports",
          "activity": "2 bài giảng + video + 6 Flashcards + Bài tập Nhóm RUB011 (20%) + Quiz C8"
        },
        {
          "week": "Tuần 9 (20g)",
          "topic": "Chương 9: Cyber Security & Tổng ôn Cuối kỳ",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Thuyết trình RUB018b (20%) + Đề Tổng hợp (15 câu)"
        }
      ],
      "capstoneScenario": {
        "title": "Hồ sơ Giao tiếp Thương mại Quốc tế bằng Tiếng Anh cho Doanh nghiệp Kinh tế số",
        "description": "Xuyên suốt 9 tuần học, sinh viên đóng vai chuyên viên phát triển kinh doanh quốc tế (International Business Executive) tại một doanh nghiệp công nghệ/TMĐT Việt Nam mở rộng ra thị trường ASEAN. Bạn xây dựng bộ tài liệu giao tiếp tiếng Anh chuyên nghiệp gồm: Hồ sơ giới thiệu nền tảng số, chuỗi email giao dịch & xử lý khiếu nại e-CRM, báo cáo sự cố CNTT/bảo mật và bài thuyết trình chiến lược bằng tiếng Anh.",
        "deliverables": [
          "Hồ sơ Bài tập Làm việc nhóm (RUB011 — 20%): Bộ 3 văn bản tiếng Anh thương mại số (Chào hàng E-Commerce, Email xử lý khiếu nại e-CRM, Báo cáo sự cố IT/Thanh toán)",
          "Bài Thuyết trình Nhóm bằng Tiếng Anh (RUB018b — 20%): Trình bày dự án chuyển đổi số, phân tích dữ liệu và an toàn thông tin cho doanh nghiệp",
          "Đề Ôn tập Tổng hợp Cuối kỳ 15 câu bao phủ 9 Chương & 5 CLOs (60%)"
        ]
      },
      "resourcePortals": [
        {
          "name": "British Council — Business English",
          "url": "https://learnenglish.britishcouncil.org/business-english",
          "category": "Tiếng Anh Thương mại"
        },
        {
          "name": "Business Communication for Success (Open Textbook Library)",
          "url": "https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success",
          "category": "Giáo trình OER"
        },
        {
          "name": "OpenStax — Introduction to Business (CC-BY 4.0)",
          "url": "https://openstax.org/details/books/introduction-business",
          "category": "Giáo trình OER"
        },
        {
          "name": "OpenStax — Workplace Software and Skills (CC-BY 4.0)",
          "url": "https://openstax.org/details/books/workplace-software-skills",
          "category": "Kỹ năng Số"
        },
        {
          "name": "HubSpot Academy — Digital Marketing & Service",
          "url": "https://academy.hubspot.com/",
          "category": "Học viện Mở"
        },
        {
          "name": "NIST Cybersecurity Framework (CSF 2.0)",
          "url": "https://www.nist.gov/cyberframework",
          "category": "An ninh Mạng"
        }
      ]
    },
    "createdAt": "2026-12-25T08:00:00.000Z",
    "updatedAt": "2026-12-25T08:00:00.000Z"
  },
  "modules": [
    {
      "id": "eng_m00",
      "classId": "public_lms_engdig_079774",
      "title": "Tổng quan & Định hướng học tập (079774)",
      "description": "Lộ trình 9 tuần (150 giờ), nguồn học liệu mở tiếng Anh thương mại và quy chế đánh giá 20–20–60.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z"
    },
    {
      "id": "eng_m01",
      "classId": "public_lms_engdig_079774",
      "title": "Chương 1: Introduction to Digital Economics",
      "description": "Tuần 1 • 15 giờ • CLO1, CLO2, CLO5 • Khái niệm, hoạt động, tăng trưởng và vai trò của kinh tế số bằng tiếng Anh",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z"
    },
    {
      "id": "eng_m02",
      "classId": "public_lms_engdig_079774",
      "title": "Chương 2: Digital Technology",
      "description": "Tuần 2 • 15 giờ • CLO1, CLO2, CLO5 • Từ vựng & diễn đạt về Websites, Applications, IoT và Artificial Intelligence (AI)",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z"
    },
    {
      "id": "eng_m03",
      "classId": "public_lms_engdig_079774",
      "title": "Chương 3: Network and Computer",
      "description": "Tuần 3 • 15 giờ • CLO1, CLO2, CLO5 • Hiểu cách dùng mạng, máy tính và thảo luận quy hoạch năng lực mạng doanh nghiệp",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z"
    },
    {
      "id": "eng_m04",
      "classId": "public_lms_engdig_079774",
      "title": "Chương 4: E-Commerce",
      "description": "Tuần 4 • 15 giờ • CLO1, CLO2, CLO5 • Mô hình TMĐT, tính năng website bán hàng, bảo mật giao dịch và quy trình thanh toán",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z"
    },
    {
      "id": "eng_m05",
      "classId": "public_lms_engdig_079774",
      "title": "Chương 5: Digital Marketing",
      "description": "Tuần 5 • 15 giờ • CLO1–CLO5 • Thuật ngữ Digital Marketing, hành vi người tiêu dùng số, MarTech và quảng cáo trực tuyến",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z"
    },
    {
      "id": "eng_m06",
      "classId": "public_lms_engdig_079774",
      "title": "Chương 6: e-Customer Relationship Management (e-CRM)",
      "description": "Tuần 6 • 15 giờ • CLO1–CLO5 • Từ vựng ngành dịch vụ, dịch vụ trực tuyến và mẫu câu giải quyết khiếu nại khách hàng",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z"
    },
    {
      "id": "eng_m07",
      "classId": "public_lms_engdig_079774",
      "title": "Chương 7: Data Development",
      "description": "Tuần 7 • 20 giờ • CLO1–CLO5 • Cơ sở dữ liệu, các bước xử lý dữ liệu, thiết bị lưu trữ và phân tích dữ liệu kinh doanh",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z"
    },
    {
      "id": "eng_m08",
      "classId": "public_lms_engdig_079774",
      "title": "Chương 8: Information Technology",
      "description": "Tuần 8 • 20 giờ • CLO1–CLO5 • Mô tả lỗi kỹ thuật, biểu mẫu & báo cáo kinh doanh, công cụ số, thanh toán trực tuyến & RUB011",
      "sortOrder": 8,
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z"
    },
    {
      "id": "eng_m09",
      "classId": "public_lms_engdig_079774",
      "title": "Chương 9: Cyber Security",
      "description": "Tuần 9 • 20 giờ • CLO1–CLO5 • Mô tả sự cố bảo mật, đề xuất giải pháp, môi trường làm việc an toàn, RUB018b & Đề Cuối kỳ",
      "sortOrder": 9,
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i00_guide",
      "moduleId": "eng_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn lộ trình 9 tuần & Quy chế đánh giá 20–20–60 (Đề cương 079774)",
      "summary": "Mục tiêu 5 CLOs, cách học từ vựng & mẫu câu tiếng Anh Kinh tế số chuẩn v2.2 và hướng dẫn sử dụng 4 kỹ năng.",
      "contentText": "> *\"Language is the road map of a culture — and Business English is the operating system of the global digital economy.\"* — **Ban biên tập VNEconomics**\n\n## 1. Tổng quan Học phần Tiếng Anh ngành Kinh tế số (079774)\n\nHọc phần **Tiếng Anh ngành Kinh tế số** (*English for Digital Economics* — **3 Tín chỉ • 150 giờ**: 45 giờ lý thuyết + 105 giờ tự học trong 9 tuần) giúp sinh viên làm chủ vốn thuật ngữ chuyên ngành, cấu trúc ngữ pháp thương mại và mẫu câu giao tiếp trực tuyến lẫn trực tiếp. Nội dung bám sát giáo trình **John Taylor & Jeff Zeter (2011)**, **Ian Mackenzie (2010)**, **David Cotton & cs. (2020)** kết hợp nguồn mở chuẩn quốc tế như [British Council Business English](https://learnenglish.britishcouncil.org/business-english) và [Business Communication for Success](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).\n\n| Giai đoạn | Chương học | Trọng tâm tiếng Anh chuyên ngành | CLOs chính |\n| :--- | :--- | :--- | :--- |\n| **Nền tảng số & Hạ tầng** | Chương 1 – Chương 3 | Thuật ngữ Kinh tế số, Websites, Apps, IoT, AI, Mạng & Máy tính | CLO1, CLO2, CLO5 |\n| **Kinh doanh & Khách hàng** | Chương 4 – Chương 6 | Mô hình E-Commerce, Digital Marketing, e-CRM & Xử lý khiếu nại | CLO1–CLO5 |\n| **Dữ liệu, CNTT & Bảo mật** | Chương 7 – Chương 9 | Cơ sở dữ liệu, Phân tích dữ liệu, Báo cáo sự cố IT & An ninh mạng | CLO1–CLO5 |\n\n## 2. Phương pháp tự học 4 bước chuẩn VNEconomics LMS v2.2\n\n1. **Đọc 2 bài giảng ngắn & xem Video tiếng Anh mỗi chương:** Chú ý các cụm từ cố định (*collocations*), mẫu câu trang trọng (*formal register*) và hộp ví dụ hội thoại/email thực tế.\n2. **Ghi nhớ chủ động bằng 6 Flashcards/chương:** Luyện phản xạ dịch hai chiều Anh – Việt và nắm rõ ngữ cảnh dùng thuật ngữ.\n3. **Làm Quiz phòng thi tính giờ (6 câu/chương):** Mỗi bài kiểm tra đủ 3 mức nhận thức (*Nhận biết*, *Thông hiểu*, *Vận dụng*); cuối khóa làm Đề Tổng hợp 15 câu.\n4. **Hoàn thiện 2 bài tập Rubric (AI-1):** Nộp bộ văn bản thương mại tiếng Anh (Chương 8 — RUB011) và Thuyết trình nhóm bằng tiếng Anh (Chương 9 — RUB018b).\n\n> [!NOTE] Quy chế đánh giá & Điều kiện cấp Chứng nhận\n> - **Trọng số điểm (QU_QC98_20-20-60):** Đánh giá thường xuyên / Làm việc nhóm **20%** • Giữa kỳ / Thuyết trình **20%** • Cuối kỳ **60%**.\n> - **Điều kiện cấp Chứng nhận (PDF + QR):** Hoàn thành **≥ 80%** học liệu và điểm tổng kết **≥ 4.0/10**.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://learnenglish.britishcouncil.org/business-english",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i00_bc",
      "moduleId": "eng_m00",
      "itemType": "DOCUMENT",
      "title": "Cổng luyện Tiếng Anh Thương mại: British Council Business English",
      "summary": "Kho bài đọc, bài nghe podcast, email mẫu và bài tập ngữ cảnh công sở chuẩn quốc tế từ Hội đồng Anh.",
      "contentText": "Truy cập miễn phí [British Council — Business English](https://learnenglish.britishcouncil.org/business-english) để luyện thêm kỹ năng viết email, họp trực tuyến và thuyết trình thương mại song song với 9 chương học.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i00_bcs",
      "moduleId": "eng_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình Mở OER: Business Communication for Success (UMN)",
      "summary": "Giáo trình đại học mở về giao tiếp thương mại bằng tiếng Anh: cấu trúc báo cáo, email, thuyết trình và giao tiếp liên văn hóa.",
      "contentText": "Đọc trực tiếp [Business Communication for Success (Open Textbook Library)](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success) và giáo trình nền tảng [OpenStax Introduction to Business](https://openstax.org/details/books/introduction-business).",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=H2gsLyflPyM",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i01_art1",
      "moduleId": "eng_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Khái niệm & Hoạt động cốt lõi trong Kinh tế số (Concepts & Activities)",
      "summary": "Video từ vựng Digital Economy + Hệ thống thuật ngữ nền tảng và cách mô tả hoạt động kinh tế số bằng tiếng Anh.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để định nghĩa chính xác Kinh tế số (Digital Economics) và gọi tên đúng các hoạt động kinh doanh cốt lõi trên môi trường số bằng tiếng Anh chuyên ngành?*\n\n## 1. Khái niệm Kinh tế số (*Concepts of Digital Economics*)\n\nTrong tiếng Anh học thuật và thương mại, **Digital Economy** (*Kinh tế số*) được định nghĩa là hệ thống kinh tế mà mọi hoạt động sản xuất, phân phối, trao đổi và tiêu dùng hàng hóa — dịch vụ đều dựa trên nền tảng công nghệ tính toán số (*digital computing technologies*), mạng Internet và dữ liệu (*data-driven value creation*). Khi viết báo cáo hoặc trình bày bằng tiếng Anh, sinh viên cần phân biệt rõ ba thuật ngữ hay bị dùng lẫn:\n\n| Thuật ngữ tiếng Anh | Phiên âm / Loại từ | Nghĩa chính xác | Ví dụ câu chuyên ngành |\n| :--- | :--- | :--- | :--- |\n| **Digitization** | *noun* | **Số hóa dữ liệu**: chuyển thông tin vật lý (giấy, âm thanh) sang định dạng số (0 và 1) | *\"The company completed the **digitization** of all paper invoices last quarter.\"* |\n| **Digitalization** | *noun* | **Số hóa quy trình**: ứng dụng công nghệ số để thay đổi quy trình vận hành kinh doanh | *\"**Digitalization** enables our logistics team to track shipments in real time.\"* |\n| **Digital Transformation** | *noun phrase* | **Chuyển đổi số**: tái cấu trúc toàn diện mô hình kinh doanh, văn hóa và giá trị khách hàng | *\"Successful **digital transformation** requires both new tools and a customer-centric mindset.\"* |\n\nBên cạnh ba khái niệm trụ cột trên, người học cần nắm vững các thuật ngữ định danh cấu trúc thị trường số như **platform economy** (*kinh tế nền tảng*), **gig economy** (*kinh tế việc làm tự do qua ứng dụng*), **sharing economy** (*kinh tế chia sẻ*), **brick-and-mortar store** (*cửa hàng truyền thống vật lý*), **digital native** (*doanh nghiệp/thế hệ sinh ra trong kỷ nguyên số*) và **network effect** (*hiệu ứng mạng lưới* — giá trị của một nền tảng tăng lên khi số lượng người dùng tăng).\n\n## 2. Các Hoạt động Cốt lõi trong Kinh tế số (*Activities in Digital Economics*)\n\nMột nền kinh tế số vận hành thông qua bốn nhóm hoạt động liên kết chặt chẽ. Khi mô tả hoạt động của doanh nghiệp bằng tiếng Anh, ta sử dụng cấu trúc **động từ hành động + tân ngữ chuyên ngành** (*verb–noun collocations*):\n\n1. **Digital Infrastructure & Connectivity (*Hạ tầng số & Kết nối*):** Bao gồm *deploy broadband networks* (triển khai mạng băng rộng), *maintain cloud servers* (duy trì máy chủ đám mây) và *ensure seamless connectivity* (đảm bảo kết nối liền mạch).\n2. **Electronic Transactions & Commerce (*Giao dịch & Thương mại điện tử*):** Bao gồm *process online payments* (xử lý thanh toán trực tuyến), *fulfill digital orders* (hoàn tất đơn hàng số) và *streamline cross-border trade* (tinh gọn thương mại xuyên biên giới).\n3. **Data Monetization & Platform Services (*Tạo doanh thu từ dữ liệu & Dịch vụ nền tảng*):** Bao gồm *monetize user traffic* (kiếm tiền từ lưu lượng truy cập), *match supply with demand* (kết nối cung và cầu trên sàn) và *deliver subscription-based services* (cung cấp dịch vụ theo gói thuê bao SaaS).\n4. **Digital Work & Remote Collaboration (*Làm việc số & Cộng tác từ xa*):** Bao gồm *collaborate across time zones* (cộng tác xuyên múi giờ), *manage distributed teams* (quản lý đội ngũ phân tán) và *automate repetitive workflows* (tự động hóa quy trình lặp lại).\n\n> [!EXAMPLE] Tình huống mẫu 1 — Giới thiệu mô hình doanh nghiệp số trong cuộc họp quốc tế\n> **Bối cảnh:** Bạn là chuyên viên phát triển kinh doanh giới thiệu doanh nghiệp giao vận công nghệ Việt Nam với đối tác Singapore bằng tiếng Anh.\n> - **Mở đầu định vị:** *\"Good morning, everyone. Our company operates as a **digital-native logistics platform** connecting local merchants with on-demand couriers.\"*\n> - **Mô tả hoạt động cốt lõi:** *\"Rather than relying on manual paperwork, we focus on **process digitalization**: merchants can **schedule pickups**, **track parcels in real time**, and **settle invoices electronically** through a single dashboard.\"*\n> - **Nhấn mạnh lợi thế:** *\"Thanks to strong **network effects**, every new merchant joining our ecosystem reduces average delivery times and lowers unit shipping costs.\"*\n> - **Phân tích ngữ pháp:** Câu dùng thì hiện tại đơn (*operates, focus, reduces*) để mô tả mô hình vận hành ổn định, kết hợp cụm từ nối trang trọng (*Rather than relying on..., Thanks to...*).\n\n## 3. Cấu trúc Câu Chuẩn để Định nghĩa Thuật ngữ (CLO1)\n\nTrong các bài kiểm tra tự luận và thuyết trình tiếng Anh chuyên ngành, để định nghĩa một khái niệm rõ ràng và mạch lạc, hãy áp dụng công thức **Term + Verb of Definition + Category + Distinguishing Feature**:\n- *\"A **platform business model** **refers to** a digital marketplace **that** creates value by facilitating direct exchanges between producers and consumers.\"*\n- *\"The **gig economy** **can be defined as** a labor market **characterized by** short-term contracts and freelance work mediated through mobile apps.\"*\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Từ vựng & ngữ cảnh công sở: [British Council — Business English](https://learnenglish.britishcouncil.org/business-english).\n- Kiến thức nền tảng kinh doanh: [OpenStax — Introduction to Business](https://openstax.org/details/books/introduction-business).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=usloLbzktGk",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i01_art2",
      "moduleId": "eng_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Tăng trưởng & Vai trò của Kinh tế số (Growth & Role in Business)",
      "summary": "Video The Learning Studio + Ngôn ngữ mô tả xu hướng tăng trưởng (trends), số liệu biểu đồ và vai trò của kinh tế số.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để diễn đạt số liệu tăng trưởng của Kinh tế số và lập luận thuyết phục về vai trò của kinh tế số đối với doanh nghiệp lẫn nền kinh tế bằng tiếng Anh?*\n\n## 1. Ngôn ngữ Mô tả Tăng trưởng Kinh tế số (*The Growth of Digital Economics*)\n\nKhi đọc báo cáo kinh tế số (như báo cáo *e-Conomy SEA* hoặc báo cáo Bộ Thông tin và Truyền thông) và trình bày biểu đồ bằng tiếng Anh, người học phải thành thạo **ngôn ngữ mô tả xu hướng** (*Language of Trends*) kết hợp động từ, danh từ và trạng từ chỉ tốc độ:\n\n| Xu hướng | Động từ (Verbs) | Danh từ (Nouns) | Trạng từ / Tính từ chỉ mức độ |\n| :--- | :--- | :--- | :--- |\n| **Tăng mạnh** | *surge, skyrocket, soar, double* | *a sharp surge, rapid expansion* | *dramatically, exponentially, substantially* |\n| **Tăng đều** | *grow steadily, climb, expand* | *steady growth, upward trend* | *steadily, gradually, consistently* |\n| **Ổn định** | *stabilize, level off, remain steady* | *stability, a plateau* | *relatively stable, unchanged* |\n| **Giảm** | *decline, drop, dip, shrink* | *a slight dip, a sharp decline* | *marginally, noticeably, sharply* |\n\n**Hai cấu trúc câu \"ăn điểm\" khi báo cáo số liệu:**\n- **Cấu trúc 1 (Động từ + Trạng từ + Thời gian):** *\"Vietnam's e-commerce Gross Merchandise Value (GMV) **grew steadily by** 18% **between 2023 and 2024**.\"*\n- **Cấu trúc 2 (There was + Tính từ + Danh từ + in + Chủ thể):** *\"There was a **remarkable surge in** cashless payment volume across retail stores last year.\"*\n\nLưu ý phân biệt chính xác giới từ đi kèm số liệu:\n- Dùng **by** để chỉ *mức chênh lệch tăng/giảm*: *\"Revenue increased **by** 25%.\"* (tăng thêm 25%).\n- Dùng **to** để chỉ *mốc đạt tới*: *\"Digital economy share rose **to** 18.3% of GDP.\"* (tăng lên mức 18,3%).\n- Dùng **from ... to ...** để chỉ *biên độ thay đổi*: *\"Mobile banking users grew **from** 40 million **to** 65 million.\"*\n\n## 2. Vai trò của Kinh tế số (*The Role of Digital Economics*)\n\nTrong thảo luận nhóm (*Business Matters*), vai trò của kinh tế số thường được trình bày theo ba cấp độ: **Doanh nghiệp (Micro)**, **Người tiêu dùng (Consumer)** và **Nền kinh tế quốc gia (Macro)**:\n\n- **Đối với doanh nghiệp:** *Lower transaction costs* (giảm chi phí giao dịch), *expand market reach globally* (mở rộng phạm vi thị trường toàn cầu), *enable data-driven decision-making* (hỗ trợ ra quyết định dựa trên dữ liệu) và *boost operational efficiency* (tăng hiệu suất vận hành).\n- **Đối với người tiêu dùng:** *Enhance convenience and personalization* (tăng tiện lợi và cá nhân hóa), *improve price transparency* (minh bạch giá cả) và *provide 24/7 access to services* (tiếp cận dịch vụ 24/7).\n- **Đối với nền kinh tế:** *Drive productivity growth* (thúc đẩy tăng trưởng năng suất), *foster innovation and entrepreneurship* (khuyến khích đổi mới sáng tạo và khởi nghiệp), và *bridge the digital divide* (thu hẹp khoảng cách số giữa thành thị và nông thôn).\n\n> [!EXAMPLE] Tình huống mẫu 2 — Viết đoạn báo cáo tóm tắt xu hướng tăng trưởng (Executive Summary)\n> **Đề bài:** Dựa trên số liệu giả định: doanh thu kênh số của công ty tăng từ 1,2 triệu USD (2023) lên 1,8 triệu USD (2024), tức tăng 50%, chiếm 45% tổng doanh thu. Hãy viết đoạn báo cáo tiếng Anh 3 câu chuẩn mực.\n> - **Bản viết chuẩn:** *\"Over the past fiscal year, our digital channel revenue **surged by** 50%, rising **from** $1.2 million in 2023 **to** $1.8 million in 2024. As a result, online sales now **account for** 45% of total company revenue, reflecting a clear shift in customer purchasing habits. Moving forward, expanding our **digital capabilities** will play a **pivotal role in** sustaining long-term competitiveness.\"*\n> - **Từ khóa ăn điểm:** *surged by*, *rising from ... to ...*, *account for* (chiếm tỷ trọng), *play a pivotal role in + V-ing* (đóng vai trò then chốt trong).\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Việt Nam là một trong những nền kinh tế số tăng trưởng nhanh nhất Đông Nam Á. Theo ước tính của Bộ Thông tin và Truyền thông công bố cuối năm 2024, tỷ trọng kinh tế số trong GDP Việt Nam đạt khoảng **18,3% năm 2024**, với tốc độ tăng trưởng vượt **20%/năm** — cao gấp hơn 3 lần tốc độ tăng trưởng GDP chung. Khi viết báo cáo tiếng Anh về Việt Nam, sinh viên có thể diễn đạt: *\"Vietnam's digital economy accounted for approximately 18.3% of national GDP in 2024, outpacing overall GDP growth by more than threefold.\"*\n> Nguồn: Bộ Thông tin và Truyền thông Việt Nam (MIC), Báo cáo Tổng kết năm 2024.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Rất nhiều sinh viên nhầm giới từ **by** và **to** khi mô tả số liệu (viết *\"Sales increased **to** 20%\"* khi ý muốn nói *\"Doanh số tăng thêm 20%\"* — câu đúng phải là *\"Sales increased **by** 20%\"*). Ngoài ra, không nhầm **economics** (môn kinh tế học — danh từ không đếm được, chia động từ số ít: *\"Digital economics **is** growing\"*) với **economy** (nền kinh tế — danh từ đếm được: *\"Vietnam's digital **economy**\"*).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Kỹ năng viết báo cáo kinh doanh: [Business Communication for Success (UMN)](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i01_fc",
      "moduleId": "eng_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Introduction to Digital Economics (6 thẻ)",
      "summary": "Ghi nhớ 6 thuật ngữ và cụm từ cốt lõi về Kinh tế số.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "eng_fc1_1",
            "front": "Digitization vs. Digitalization vs. Digital Transformation",
            "back": "Digitization: số hóa tài liệu sang dạng bit; Digitalization: số hóa quy trình vận hành; Digital Transformation: tái cấu trúc toàn diện mô hình kinh doanh."
          },
          {
            "id": "eng_fc1_2",
            "front": "Network Effect (Hiệu ứng mạng lưới)",
            "back": "Hiện tượng giá trị của một sản phẩm hoặc nền tảng số tăng lên khi càng có nhiều người sử dụng tham gia."
          },
          {
            "id": "eng_fc1_3",
            "front": "Brick-and-mortar store",
            "back": "Cửa hàng vật lý truyền thống (đối lập với online-only / digital-native store)."
          },
          {
            "id": "eng_fc1_4",
            "front": "Account for (trong báo cáo số liệu)",
            "back": "Chiếm tỷ trọng (Ví dụ: \"E-commerce accounts for 60% of our digital revenue\")."
          },
          {
            "id": "eng_fc1_5",
            "front": "Phân biệt \"increase by 20%\" và \"increase to 20%\"",
            "back": "\"increase by 20%\": tăng thêm 20% so với mức cũ; \"increase to 20%\": tăng lên đến mốc 20%."
          },
          {
            "id": "eng_fc1_6",
            "front": "Gig Economy",
            "back": "Kinh tế việc làm tự do/ngắn hạn kết nối người lao động với khách hàng thông qua nền tảng số (như ứng dụng gọi xe, giao hàng, freelance)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i01_quiz",
      "moduleId": "eng_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Introduction to Digital Economics (6 câu • 10 phút)",
      "summary": "Kiểm tra thuật ngữ kinh tế số, phân biệt digitization/digitalization và ngôn ngữ mô tả tăng trưởng.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "eng_q1_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Thuật ngữ tiếng Anh nào dùng để chỉ quá trình chuyển đổi hồ sơ giấy sang định dạng tệp số (PDF, dữ liệu điện tử)?",
            "options": [
              {
                "id": "a",
                "text": "Digitization"
              },
              {
                "id": "b",
                "text": "Monetization"
              },
              {
                "id": "c",
                "text": "Brick-and-mortar"
              },
              {
                "id": "d",
                "text": "Outsourcing"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Digitization là bước chuyển đổi thông tin từ dạng vật lý/analog sang định dạng số hóa (0 và 1)."
          },
          {
            "id": "eng_q1_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Cụm từ \"brick-and-mortar business\" trong tiếng Anh Kinh tế số dùng để chỉ loại hình doanh nghiệp nào?",
            "options": [
              {
                "id": "a",
                "text": "Doanh nghiệp chỉ bán hàng trên ứng dụng di động"
              },
              {
                "id": "b",
                "text": "Doanh nghiệp kinh doanh tại cửa hàng vật lý truyền thống"
              },
              {
                "id": "c",
                "text": "Doanh nghiệp chuyên cung cấp dịch vụ điện toán đám mây"
              },
              {
                "id": "d",
                "text": "Doanh nghiệp sản xuất vật liệu xây dựng trực tuyến"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Brick-and-mortar (gạch và vữa) là thành ngữ thương mại chỉ mô hình cửa hàng truyền thống có mặt bằng vật lý."
          },
          {
            "id": "eng_q1_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Điền giới từ chính xác vào câu báo cáo số liệu: \"Last year, online revenue rose ___ 30%, reaching $2.6 million.\"",
            "options": [
              {
                "id": "a",
                "text": "by"
              },
              {
                "id": "b",
                "text": "to"
              },
              {
                "id": "c",
                "text": "at"
              },
              {
                "id": "d",
                "text": "on"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dùng giới từ \"by\" trước con số chỉ mức độ tăng/giảm chênh lệch (tăng thêm 30%)."
          },
          {
            "id": "eng_q1_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Câu nào sau đây sử dụng ĐÚNG sự hòa hợp chủ ngữ – động từ và phân biệt đúng \"economy\" với \"economics\"?",
            "options": [
              {
                "id": "a",
                "text": "Digital economics are expanding rapidly in Southeast Asia."
              },
              {
                "id": "b",
                "text": "Vietnam's digital economy accounts for over 18% of GDP."
              },
              {
                "id": "c",
                "text": "The digital economics of Vietnam grew by 20% last year."
              },
              {
                "id": "d",
                "text": "Digital economy is a university subject studying scarcity."
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "\"Economy\" chỉ nền kinh tế thực tế (chia động từ số ít \"accounts for\"); còn \"economics\" là ngành khoa học kinh tế học."
          },
          {
            "id": "eng_q1_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Một sàn thương mại điện tử muốn giải thích với nhà đầu tư rằng càng nhiều người mua tham gia thì càng thu hút nhiều nhà bán hàng, làm tăng giá trị nền tảng. Cụm từ chuyên ngành nào diễn đạt chính xác nhất?",
            "options": [
              {
                "id": "a",
                "text": "Digital divide"
              },
              {
                "id": "b",
                "text": "Strong two-sided network effects"
              },
              {
                "id": "c",
                "text": "Paper digitization"
              },
              {
                "id": "d",
                "text": "Manual order processing"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Hiệu ứng mạng lưới hai chiều (two-sided network effects) mô tả vòng xoáy tăng giá trị giữa nhóm người mua và nhóm người bán trên cùng nền tảng."
          },
          {
            "id": "eng_q1_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Bạn cần viết câu mở đầu báo cáo khi doanh thu kênh số tăng từ 500.000 USD (2023) lên 750.000 USD (2024). Câu nào chính xác nhất về cả số liệu lẫn ngữ pháp tiếng Anh thương mại?",
            "options": [
              {
                "id": "a",
                "text": "Digital revenue surged by 50%, rising from $500,000 in 2023 to $750,000 in 2024."
              },
              {
                "id": "b",
                "text": "Digital revenue surged to 50%, rising by $500,000 to $750,000 in 2024."
              },
              {
                "id": "c",
                "text": "Digital revenue dropped dramatically from $500,000 to $750,000."
              },
              {
                "id": "d",
                "text": "Digital revenue remained steady at $750,000 since 2023."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mức tăng là (750.000 - 500.000)/500.000 = 50% nên dùng \"surged by 50%\" kết hợp \"rising from ... to ...\"."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=u2ypkUBGEHI",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i02_art1",
      "moduleId": "eng_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Websites & Applications — Từ vựng và Mô tả Tính năng Số",
      "summary": "Video Business English Pod + Thuật ngữ chuyên ngành về cấu trúc Website, UX/UI, Mobile/Web Applications và mẫu câu giới thiệu sản phẩm.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để mô tả kiến trúc Website, trải nghiệm người dùng (UX/UI) và các loại ứng dụng phần mềm (Applications) bằng tiếng Anh chuyên nghiệp?*\n\n## 1. Từ vựng Chuyên ngành về Website (*Websites*)\n\nTrong môi trường kinh doanh số, website không chỉ là trang thông tin mà là kênh bán hàng và xây dựng thương hiệu trọng yếu. Khi trao đổi với đội kỹ thuật (*developers*) hoặc khách hàng quốc tế, sinh viên cần nắm chắc các nhóm từ sau:\n\n| Nhóm thuật ngữ | Thuật ngữ tiếng Anh | Giải thích & Ngữ cảnh sử dụng |\n| :--- | :--- | :--- |\n| **Cấu trúc & Hạ tầng** | *domain name, web hosting, landing page, navigation bar, sitemap* | Tên miền, máy chủ lưu trữ web, trang đích chuyển đổi, thanh điều hướng, sơ đồ trang |\n| **Giao diện & Trải nghiệm** | *user interface (UI), user experience (UX), responsive design, call-to-action (CTA)* | Giao diện trực quan, trải nghiệm người dùng, thiết kế tương thích mọi màn hình, nút kêu gọi hành động |\n| **Hiệu năng & Tương tác** | *loading speed, bounce rate, uptime, browser compatibility* | Tốc độ tải trang, tỷ lệ thoát ngay trang đầu, thời gian hoạt động liên tục, độ tương thích trình duyệt |\n\n**Cấu trúc câu mô tả chức năng website:**\n- *\"**The website features** a clean **responsive design** that adapts seamlessly to smartphones and tablets.\"*\n- *\"Visitors can **navigate effortlessly** through the product catalog using the top **navigation bar**.\"*\n- *\"We redesigned our **landing page** to **reduce the bounce rate** and **boost conversions**.\"*\n\n## 2. Phân loại & Mô tả Ứng dụng (*Applications / Apps*)\n\nThuật ngữ **application** (viết tắt thông dụng: *app*) chỉ chương trình phần mềm thực hiện tác vụ cụ thể cho người dùng cuối. Trong tiếng Anh công nghệ kinh doanh, cần phân biệt bốn nhóm ứng dụng phổ biến:\n\n1. **Native App (*Ứng dụng gốc*):** Được viết riêng cho một hệ điều hành (iOS hoặc Android), mang lại hiệu năng cao (*high performance*) và truy cập trực tiếp phần cứng thiết bị (camera, GPS).\n2. **Web App (*Ứng dụng web*):** Chạy trực tiếp trên trình duyệt (*web browser*) không cần tải từ kho ứng dụng, dễ cập nhật tức thời (*instant updates*).\n3. **Enterprise Application (*Ứng dụng doanh nghiệp*):** Các hệ thống quản trị quy mô lớn như **ERP** (*Enterprise Resource Planning*), **CRM** (*Customer Relationship Management*) hoặc **HRM** giúp đồng bộ dữ liệu giữa các phòng ban.\n4. **SaaS (*Software as a Service*):** Phần mềm cung cấp qua đám mây theo mô hình thuê bao định kỳ (*subscription model*) thay vì mua giấy phép cài đặt một lần.\n\n**Cụm động từ (*phrasal verbs*) hay dùng khi nói về phần mềm & ứng dụng:**\n- *log in / sign in* (đăng nhập), *sign up for* (đăng ký tài khoản), *set up* (thiết lập), *roll out* (triển khai phát hành rộng rãi), *back up* (sao lưu dữ liệu), *sync with* (đồng bộ với).\n\n> [!EXAMPLE] Tình huống mẫu 1 — Email phản hồi đề xuất nâng cấp Website & Ứng dụng di động\n> **Subject:** Feedback on the New Mobile App Prototype and Landing Page\n>\n> *Dear Product Team,*\n> *Thank you for sharing the latest prototype. Overall, the **user interface** looks modern and intuitive. However, I noticed two areas we should refine before we **roll out** the update next month:*\n> *1. On smaller smartphones, the main **call-to-action button** on the **landing page** is pushed below the fold; please check the **responsive layout**.*\n> *2. Checkout **loading speed** takes over five seconds on 4G networks, which could increase our **bounce rate**.*\n> *Could we schedule a brief review call tomorrow at 10:00 AM to prioritize these fixes?*\n> *Best regards, Minh Anh*\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Kỹ năng phần mềm & môi trường làm việc số: [OpenStax — Workplace Software and Skills](https://openstax.org/details/books/workplace-software-skills).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=3fTI7I8M6q0",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i02_art2",
      "moduleId": "eng_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Internet of Things (IoT), Artificial Intelligence (AI) & Thảo luận Kinh doanh",
      "summary": "Video Speak English with David & Alice + Thuật ngữ IoT, AI/Machine Learning, cấu trúc thảo luận lợi ích – rủi ro (Business Matters).",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để giải thích ứng dụng của Internet vạn vật (IoT) và Trí tuệ nhân tạo (AI), đồng thời thảo luận cân bằng giữa cơ hội và rủi ro công nghệ bằng tiếng Anh?*\n\n## 1. Internet vạn vật (*Internet of Things — IoT*) trong Doanh nghiệp\n\n**Internet of Things (IoT)** là mạng lưới các thiết bị vật lý (*physical devices*) được gắn cảm biến (*embedded sensors*), phần mềm và kết nối mạng để thu thập, trao đổi dữ liệu tự động mà không cần con người nhập tay. Các cụm từ trọng tâm:\n- **Smart sensors (*cảm biến thông minh*):** Theo dõi nhiệt độ, độ ẩm, vị trí hàng hóa trong kho lạnh và chuỗi cung ứng (*cold-chain logistics*).\n- **Real-time monitoring (*giám sát thời gian thực*):** Quan sát tình trạng máy móc liên tục trên bảng điều khiển trung tâm.\n- **Predictive maintenance (*bảo trì dự đoán*):** Dự báo thiết bị sắp hỏng dựa trên dữ liệu cảm biến để sửa chữa trước khi dây chuyền ngừng hoạt động (*prevent costly downtime*).\n- **Smart retail / Smart factory (*bán lẻ thông minh / nhà máy thông minh*):** Tích hợp thẻ **RFID** và kệ cảm biến tự động kiểm kê hàng tồn kho (*automated inventory tracking*).\n\n## 2. Trí tuệ Nhân tạo (*Artificial Intelligence — AI*) & Từ vựng Cốt lõi\n\nTrong bài học *Business Matters*, sinh viên cần phân biệt rõ các tầng khái niệm AI khi thuyết trình hoặc viết luận bằng tiếng Anh:\n\n| Thuật ngữ | Nghĩa & Vai trò trong kinh tế số | Cụm từ đi kèm chuẩn (Collocations) |\n| :--- | :--- | :--- |\n| **Artificial Intelligence (AI)** | Hệ thống mô phỏng năng lực nhận thức của con người | *deploy AI solutions, AI-powered chatbot* |\n| **Machine Learning (ML)** | Nhánh của AI giúp hệ thống tự học quy luật từ dữ liệu | *train a machine learning model, fraud detection* |\n| **Natural Language Processing (NLP)** | Xử lý ngôn ngữ tự nhiên giúp máy hiểu văn bản/giọng nói | *analyze customer sentiment, voice assistant* |\n| **Generative AI (GenAI)** | AI tạo sinh nội dung mới (văn bản, hình ảnh, mã nguồn) | *draft marketing copy, verify AI-generated outputs* |\n| **Algorithm (*Thuật toán*)** | Tập hợp quy tắc toán học xử lý dữ liệu và đưa ra dự báo | *recommendation algorithm, algorithmic bias* |\n\n## 3. Mẫu câu Thảo luận Cân bằng Cơ hội & Rủi ro (*Business Matters*)\n\nKhi thảo luận về ứng dụng AI và IoT trong doanh nghiệp, bài nói/viết chuyên nghiệp luôn trình bày cả hai chiều (*balanced argument*) bằng các cấu trúc tương phản trang trọng:\n- **Nêu lợi ích:** *\"One major advantage of deploying **predictive maintenance** is that it significantly **reduces operational downtime**.\"*\n- **Chuyển sang thách thức:** *\"**On the other hand**, implementing IoT sensors at scale **poses serious concerns regarding** data privacy and upfront investment costs.\"*\n- **Đề xuất giải pháp:** *\"**To mitigate these risks**, companies should start with a small **pilot project** and establish clear **AI governance guidelines**.\"*\n\n> [!EXAMPLE] Tình huống mẫu 2 — Trình bày đề xuất ứng dụng AI & IoT (Business Matters)\n> **Tình huống:** Nhóm của bạn thuyết phục ban giám đốc một chuỗi siêu thị đầu tư hệ thống cảm biến IoT tủ mát và AI dự báo nhu cầu đặt hàng.\n> - **Nêu vấn đề:** *\"Currently, our stores lose nearly 6% of perishable goods each month due to manual temperature checks and inaccurate demand forecasting.\"*\n> - **Đề xuất công nghệ:** *\"By integrating **IoT temperature sensors**, managers receive instant alerts whenever a cooler malfunctions. Meanwhile, a **machine learning forecasting model** can analyze past sales and weather patterns to optimize daily replenishment.\"*\n> - **Đánh giá rủi ro & hướng đi:** *\"**While** the initial setup cost is considerable, a three-month **pilot program** across five flagship stores will allow us to measure ROI before rolling it out nationwide.\"*\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Các tập đoàn công nghệ và bán lẻ tại Việt Nam đang đẩy mạnh ứng dụng AI và IoT vào nông nghiệp thông minh, nhà máy điện tử và tài chính số. Theo **Chiến lược Quốc gia về nghiên cứu, phát triển và ứng dụng Trí tuệ nhân tạo đến năm 2030** (Quyết định 127/QĐ-TTg, ban hành năm 2021), Việt Nam đặt mục tiêu nằm trong nhóm 4 nước dẫn đầu ASEAN về nghiên cứu và ứng dụng AI, khuyến khích doanh nghiệp số hóa dữ liệu và làm chủ hạ tầng tính toán.\n> Nguồn: Thủ tướng Chính phủ Việt Nam (2021), Quyết định số 127/QĐ-TTg về Chiến lược quốc gia về AI đến năm 2030.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Nhiều sinh viên viết sai ngữ pháp khi dùng **AI** hoặc **information** ở dạng số nhiều (*\"AIs are...\"*, *\"many informations\"*). Trong tiếng Anh học thuật, **Artificial Intelligence** và **information** là danh từ không đếm được (*uncountable nouns*); hãy viết *\"AI systems / AI tools\"* và *\"pieces of information\"* hoặc *\"useful data\"*. Đồng thời, đừng nhầm **algorithm** (thuật toán) với **automation** (tự động hóa).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Kỹ năng thảo luận và thuyết trình thương mại: [British Council — Business English](https://learnenglish.britishcouncil.org/business-english).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i02_fc",
      "moduleId": "eng_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Digital Technology (6 thẻ)",
      "summary": "Ôn nhanh từ vựng Websites, Apps, IoT và Artificial Intelligence.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "eng_fc2_1",
            "front": "Responsive design",
            "back": "Thiết kế web tự động co giãn và hiển thị tối ưu trên mọi kích cỡ màn hình (máy tính, máy tính bảng, điện thoại)."
          },
          {
            "id": "eng_fc2_2",
            "front": "Bounce rate",
            "back": "Tỷ lệ khách truy cập rời khỏi website ngay sau khi chỉ xem duy nhất trang đầu tiên mà không tương tác thêm."
          },
          {
            "id": "eng_fc2_3",
            "front": "Roll out (phrasal verb)",
            "back": "Triển khai, phát hành chính thức một sản phẩm, bản cập nhật phần mềm hoặc hệ thống mới ra thị trường/toàn công ty."
          },
          {
            "id": "eng_fc2_4",
            "front": "Predictive maintenance (IoT)",
            "back": "Bảo trì dự đoán: dùng dữ liệu cảm biến IoT để phát hiện sớm dấu hiệu hỏng hóc và sửa chữa trước khi máy dừng đột ngột."
          },
          {
            "id": "eng_fc2_5",
            "front": "Natural Language Processing (NLP)",
            "back": "Xử lý ngôn ngữ tự nhiên: nhánh của AI giúp máy tính hiểu, phân tích và tạo lập ngôn ngữ con người (chatbot, phân tích cảm xúc)."
          },
          {
            "id": "eng_fc2_6",
            "front": "SaaS (Software as a Service)",
            "back": "Mô hình cung cấp phần mềm qua đám mây theo gói thuê bao định kỳ, truy cập qua trình duyệt mà không cần cài đặt phức tạp."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i02_quiz",
      "moduleId": "eng_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Digital Technology (6 câu • 10 phút)",
      "summary": "Kiểm tra từ vựng về Websites, Applications, IoT, AI và mẫu câu thảo luận công nghệ.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "eng_q2_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Thuật ngữ nào mô tả thiết kế website tự động điều chỉnh bố cục để hiển thị đẹp trên cả điện thoại và máy tính?",
            "options": [
              {
                "id": "a",
                "text": "Responsive design"
              },
              {
                "id": "b",
                "text": "Predictive maintenance"
              },
              {
                "id": "c",
                "text": "Algorithmic bias"
              },
              {
                "id": "d",
                "text": "Cold-chain logistics"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Responsive design đảm bảo giao diện website tương thích linh hoạt với mọi kích thước màn hình thiết bị."
          },
          {
            "id": "eng_q2_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Trong công nghệ AI, viết tắt \"NLP\" có nghĩa đầy đủ là gì?",
            "options": [
              {
                "id": "a",
                "text": "Network Layer Protocol"
              },
              {
                "id": "b",
                "text": "Natural Language Processing"
              },
              {
                "id": "c",
                "text": "New Logistics Platform"
              },
              {
                "id": "d",
                "text": "National Licensing Policy"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "NLP (Natural Language Processing) là lĩnh vực xử lý ngôn ngữ tự nhiên giúp máy hiểu và tương tác bằng ngôn ngữ con người."
          },
          {
            "id": "eng_q2_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Cụm động từ nào điền vào chỗ trống phù hợp nhất trong câu: \"The IT team plans to ___ the new mobile banking app to all customers next Monday.\"?",
            "options": [
              {
                "id": "a",
                "text": "roll out"
              },
              {
                "id": "b",
                "text": "break down"
              },
              {
                "id": "c",
                "text": "run out of"
              },
              {
                "id": "d",
                "text": "turn down"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "\"Roll out\" mang nghĩa triển khai, phát hành chính thức một phần mềm hoặc dịch vụ mới trên diện rộng."
          },
          {
            "id": "eng_q2_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Vì sao việc trang web tải chậm trên mạng di động thường kéo theo chỉ số \"bounce rate\" tăng cao?",
            "options": [
              {
                "id": "a",
                "text": "Vì người dùng thiếu kiên nhẫn và thoát trang ngay trước khi xem nội dung khác"
              },
              {
                "id": "b",
                "text": "Vì máy chủ tự động tăng tốc độ băng thông"
              },
              {
                "id": "c",
                "text": "Vì khách hàng ở lại đọc nhiều trang hơn"
              },
              {
                "id": "d",
                "text": "Vì tên miền được gia hạn tự động"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bounce rate là tỷ lệ phiên truy cập rời đi ngay ở trang đầu tiên; tốc độ tải chậm là nguyên nhân hàng đầu khiến khách thoát ngay."
          },
          {
            "id": "eng_q2_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Một nhà máy muốn gắn cảm biến lên động cơ để nhận cảnh báo hỏng hóc trước khi dây chuyền ngừng hoạt động. Trong bài thuyết trình tiếng Anh, giải pháp này nên được gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "IoT-enabled predictive maintenance"
              },
              {
                "id": "b",
                "text": "Manual paper digitization"
              },
              {
                "id": "c",
                "text": "Generative copywriting"
              },
              {
                "id": "d",
                "text": "Social media advertising"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bảo trì dự đoán dựa trên cảm biến IoT (IoT-enabled predictive maintenance) giúp phát hiện sớm lỗi máy móc và tránh gián đoạn sản xuất."
          },
          {
            "id": "eng_q2_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Chọn câu viết ĐÚNG ngữ pháp và văn phong trang trọng nhất khi bàn về rủi ro của AI trong báo cáo gửi ban giám đốc:",
            "options": [
              {
                "id": "a",
                "text": "Although AI tools boost efficiency, organizations must address data privacy risks through clear governance."
              },
              {
                "id": "b",
                "text": "AIs give us many informations, so we do not need any rules."
              },
              {
                "id": "c",
                "text": "While AI is cool, it makes big troubles for informations."
              },
              {
                "id": "d",
                "text": "Because AI tools are fast, but it has many bias."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Câu sử dụng đúng danh từ đếm được \"AI tools\", danh từ không đếm được \"data privacy\", cấu trúc nhượng bộ \"Although...\" và văn phong báo cáo chuyên nghiệp."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=KpnNYwbNCbU",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i03_art1",
      "moduleId": "eng_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Hiểu về Sử dụng Mạng & Máy tính (Network & Computer Usage)",
      "summary": "Video Girlie Tech Hub + Thuật ngữ phần cứng, phần mềm, LAN/WAN/VPN/Cloud và cách giải thích hạ tầng CNTT cho đồng nghiệp.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để gọi tên chính xác các thành phần máy tính, loại hình mạng doanh nghiệp và giải thích cách chúng vận hành bằng tiếng Anh dễ hiểu?*\n\n## 1. Hiểu về Sử dụng Mạng (*Understanding Network Usage*)\n\nMạng máy tính (*computer network*) là nền tảng kết nối nhân viên, chi nhánh, kho hàng và khách hàng trong doanh nghiệp số. Khi đọc tài liệu hoặc trao đổi với bộ phận IT bằng tiếng Anh, sinh viên cần phân biệt rõ các thuật ngữ cốt lõi:\n\n| Thuật ngữ | Viết đầy đủ / Phân loại | Vai trò trong doanh nghiệp |\n| :--- | :--- | :--- |\n| **LAN** | *Local Area Network* | Mạng cục bộ kết nối máy tính, máy in trong cùng một văn phòng hoặc tòa nhà |\n| **WAN** | *Wide Area Network* | Mạng diện rộng kết nối nhiều chi nhánh ở các thành phố/quốc gia khác nhau (Internet là WAN lớn nhất) |\n| **VPN** | *Virtual Private Network* | Mạng riêng ảo tạo đường truyền mã hóa giúp nhân viên làm việc từ xa truy cập dữ liệu nội bộ an toàn |\n| **Intranet vs. Extranet** | Mạng nội bộ vs. Mạng mở rộng | *Intranet* chỉ dành cho nhân viên nội bộ; *Extranet* cấp quyền có kiểm soát cho nhà cung cấp và đối tác |\n| **Router & Switch** | Bộ định tuyến & Bộ chuyển mạch | *Switch* kết nối các thiết bị trong cùng LAN; *Router* định tuyến gói dữ liệu giữa các mạng khác nhau |\n\n**Ba thông số hiệu năng mạng hay xuất hiện trong báo cáo CNTT:**\n- **Bandwidth (*Băng thông*):** Dung lượng tối đa dữ liệu truyền tải được mỗi giây (đo bằng *Mbps* hoặc *Gbps*).\n- **Latency (*Độ trễ*):** Thời gian một gói dữ liệu di chuyển từ điểm gửi đến điểm nhận (đo bằng *milliseconds — ms*); độ trễ thấp (*low latency*) đặc biệt quan trọng với họp trực tuyến và giao dịch tài chính.\n- **Throughput (*Thông lượng thực tế*):** Lượng dữ liệu thực sự truyền thành công trong điều kiện mạng thực tế (thường thấp hơn băng thông lý thuyết do nghẽn mạng — *network congestion*).\n\n## 2. Hiểu về Sử dụng Máy tính (*Understanding Computer Usage*)\n\nĐể mô tả cấu hình làm việc (*workstation specifications*) hoặc yêu cầu mua sắm thiết bị (*procurement request*) bằng tiếng Anh, ta chia hệ thống máy tính thành ba lớp:\n1. **Hardware (*Phần cứng*):** *CPU / processor* (bộ vi xử lý), *RAM / memory* (bộ nhớ truy cập ngẫu nhiên quyết định khả năng đa nhiệm — *multitasking*), *SSD storage* (ổ cứng thể rắn tốc độ cao), và *peripherals* (thiết bị ngoại vi như màn hình, máy quét mã vạch, tai nghe).\n2. **Operating System (*Hệ điều hành — OS*):** Phần mềm nền quản lý tài nguyên phần cứng (Windows, macOS, Linux).\n3. **Client–Server & Cloud Architecture (*Kiến trúc Máy khách – Máy chủ & Đám mây*):** Máy cá nhân (*client*) gửi yêu cầu đến máy chủ trung tâm (*server*) hoặc dịch vụ đám mây (*cloud infrastructure*) để lưu trữ và xử lý dữ liệu tập trung.\n\n**Mẫu câu hỏi – đáp thực hành khi kiểm tra cấu hình máy tính & kết nối mạng:**\n- *\"What are the **minimum hardware requirements** to run our new ERP dashboard smoothly?\"*\n- *\"Could you verify whether the branch office **router** is properly configured to support **VPN** tunneling?\"*\n- *\"Our current workstations **run out of memory** whenever analysts open multiple cloud spreadsheets simultaneously; we should **upgrade RAM** from 8GB to 16GB.\"*\n\n> [!EXAMPLE] Tình huống mẫu 1 — Email đề xuất cấp máy tính & quyền truy cập mạng cho nhân sự mới\n> **Subject:** IT Onboarding Request — New Data Analyst (Starting May 5)\n>\n> *Hi IT Support Team,*\n> *We have a new Data Analyst joining our department next Monday. Could you please prepare the following setup before her arrival?*\n> *- **Workstation hardware:** A laptop with at least 16GB of **RAM** and a 512GB **SSD** to handle large datasets smoothly.*\n> *- **Network access:** An active corporate email, access to the internal **Intranet**, and a configured **VPN** account for hybrid working days.*\n> *Please let me know if you need any approval forms from HR.*\n> *Kind regards, Thanh Tung*\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Kiến thức phần cứng & hệ thống văn phòng: [OpenStax — Workplace Software and Skills](https://openstax.org/details/books/workplace-software-skills).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=FXb4ixIi3Fg",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i03_art2",
      "moduleId": "eng_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Thảo luận Quy hoạch Năng lực Mạng Doanh nghiệp (Network Capacity Planning)",
      "summary": "Video TurbineThree + Ngôn ngữ dự báo lưu lượng, quy hoạch băng thông, khả năng mở rộng (scalability) và đàm phán nâng cấp hạ tầng.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để thảo luận về quy hoạch năng lực mạng (Network Capacity Planning), mô tả nút thắt cổ chai và đề xuất nâng cấp hạ tầng bằng tiếng Anh trong cuộc họp kinh doanh?*\n\n## 1. Khái niệm & Quy trình Quy hoạch Năng lực Mạng (*Network Capacity Planning*)\n\n**Network Capacity Planning** là quá trình đo lường nhu cầu hiện tại, dự báo tăng trưởng lưu lượng (*traffic forecasting*) và đầu tư hạ tầng kịp thời để mạng doanh nghiệp không bị quá tải vào giờ cao điểm (*peak hours*) hoặc mùa khuyến mãi lớn (*mega-sale events*).\n\nKhi tham gia cuộc họp giữa khối Kinh doanh và khối CNTT bằng tiếng Anh, bốn khái niệm cốt lõi sau luôn xuất hiện:\n- **Peak load / Traffic spike (*Tải đỉnh / Đột biến lưu lượng*):** Thời điểm lượng truy cập tăng gấp nhiều lần bình thường (ví dụ: khung giờ Flash Sale 0h ngày 11/11).\n- **Bottleneck (*Nút thắt cổ chai*):** Điểm nghẽn trong hệ thống làm chậm toàn bộ luồng dữ liệu.\n- **Scalability (*Khả năng mở rộng*):** Khả năng hệ thống mở rộng thêm tài nguyên (*scale up* — nâng cấu hình máy chủ, hoặc *scale out* — thêm nhiều máy chủ song song) khi nhu cầu tăng.\n- **Redundancy & Failover (*Dự phòng & Chuyển đổi dự phòng*):** Có đường truyền hoặc máy chủ dự phòng tự động tiếp quản khi tuyến chính gặp sự cố để đảm bảo **SLA** (*Service Level Agreement* — cam kết mức dịch vụ, ví dụ *99.9% uptime*).\n\n## 2. Cấu trúc Câu Đề xuất & Dự báo trong Cuộc họp Hạ tầng\n\nĐể trình bày phương án quy hoạch mạng thuyết phục ban giám đốc (người thường quan tâm đến chi phí và rủi ro gián đoạn kinh doanh), hãy dùng cấu trúc **Điều kiện – Hệ quả** (*Conditionals*) và **Động từ khuyết thiếu đề xuất** (*Modal verbs for recommendations*):\n\n- **Cảnh báo rủi ro (First Conditional):** *\"If we **do not upgrade** our bandwidth before Q4, our checkout servers **will experience** severe **latency** during peak sales.\"*\n- **Đề xuất phương án (Should / Recommend + V-ing):** *\"We **recommend migrating** our storefront to a **cloud-based auto-scaling** environment so capacity adjusts automatically.\"*\n- **Cân đối chi phí (Cost–Benefit):** *\"Although adding a **redundant fiber line** increases monthly IT expenditure by 12%, it **eliminates the risk of** costly store **downtime**.\"*\n\n> [!EXAMPLE] Tình huống mẫu 2 — Hội thoại họp Quy hoạch Năng lực Mạng trước mùa Mega-Sale\n> **Operations Manager:** *\"Our marketing team expects website traffic to triple during the 11/11 campaign. Can our current **network infrastructure** handle that **traffic spike**?\"*\n> **IT Lead:** *\"At the moment, our primary server reaches 85% **utilization** during normal evening **peak hours**. Without **capacity expansion**, we will face a serious **bottleneck** at checkout.\"*\n> **Operations Manager:** *\"What is the most cost-effective way to **scale up** in time?\"*\n> **IT Lead:** *\"Instead of buying permanent **hardware**, I suggest enabling **cloud auto-scaling** and setting up a **load balancer** to distribute incoming requests evenly across multiple servers. That way, we only pay for extra capacity during the three-day sale.\"*\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Hạ tầng băng rộng và trung tâm dữ liệu là xương sống của nền kinh tế số Việt Nam. Theo **Quy hoạch hạ tầng thông tin và truyền thông thời kỳ 2021–2030, tầm nhìn đến năm 2050** (Quyết định 36/QĐ-TTg, ban hành tháng 1/2024), Việt Nam đặt mục tiêu đến năm 2025 đạt 100% hộ gia đình có khả năng tiếp cận cáp quang và mở rộng dung lượng kết nối cáp quang biển quốc tế nhằm đảm bảo dự phòng (*redundancy*) và độ trễ thấp (*low latency*) cho doanh nghiệp số.\n> Nguồn: Thủ tướng Chính phủ Việt Nam (2024), Quyết định số 36/QĐ-TTg phê duyệt Quy hoạch hạ tầng thông tin và truyền thông 2021–2030.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Sinh viên thường nhầm **bandwidth** (băng thông — độ rộng tối đa của đường ống truyền dữ liệu) với **latency** (độ trễ — thời gian dữ liệu đi từ đầu này sang đầu kia). Một đường truyền có thể có *high bandwidth* (tải file lớn nhanh) nhưng vẫn có *high latency* (gọi video bị giật/trễ tiếng). Hãy nhớ: doanh nghiệp luôn muốn **high bandwidth** và **low latency**!\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Kỹ năng trình bày giải pháp kỹ thuật trong doanh nghiệp: [Business Communication for Success (UMN)](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i03_fc",
      "moduleId": "eng_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Network and Computer (6 thẻ)",
      "summary": "Ôn nhanh LAN/WAN/VPN, Bandwidth vs Latency, Bottleneck và Scalability.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "eng_fc3_1",
            "front": "Intranet vs. Extranet",
            "back": "Intranet: mạng nội bộ chỉ dành cho nhân viên công ty; Extranet: mạng nội bộ mở rộng có phân quyền cho đối tác/nhà cung cấp bên ngoài."
          },
          {
            "id": "eng_fc3_2",
            "front": "Bandwidth vs. Latency",
            "back": "Bandwidth (băng thông): lượng dữ liệu tối đa truyền mỗi giây (Mbps/Gbps); Latency (độ trễ): thời gian gói dữ liệu di chuyển từ nguồn đến đích (ms)."
          },
          {
            "id": "eng_fc3_3",
            "front": "VPN (Virtual Private Network)",
            "back": "Mạng riêng ảo mã hóa kết nối Internet, cho phép nhân viên làm việc từ xa truy cập hệ thống nội bộ doanh nghiệp an toàn."
          },
          {
            "id": "eng_fc3_4",
            "front": "Bottleneck (Nút thắt cổ chai)",
            "back": "Điểm nghẽn trong mạng hoặc hệ thống máy tính giới hạn tốc độ xử lý của toàn bộ quy trình."
          },
          {
            "id": "eng_fc3_5",
            "front": "Scalability (Khả năng mở rộng)",
            "back": "Khả năng hệ thống mở rộng tài nguyên (nâng cấu hình hoặc thêm máy chủ) mượt mà khi lượng truy cập tăng đột biến."
          },
          {
            "id": "eng_fc3_6",
            "front": "Redundancy & Downtime",
            "back": "Redundancy: hệ thống/đường truyền dự phòng để tránh gián đoạn; Downtime: khoảng thời gian hệ thống ngừng hoạt động gây thiệt hại kinh doanh."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i03_quiz",
      "moduleId": "eng_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Network and Computer (6 câu • 10 phút)",
      "summary": "Kiểm tra từ vựng hạ tầng mạng, máy tính và quy hoạch năng lực mạng doanh nghiệp.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "eng_q3_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Mạng máy tính kết nối các thiết bị trong phạm vi một văn phòng hoặc một tòa nhà doanh nghiệp được gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "LAN (Local Area Network)"
              },
              {
                "id": "b",
                "text": "WAN (Wide Area Network)"
              },
              {
                "id": "c",
                "text": "Global Satellite Network"
              },
              {
                "id": "d",
                "text": "Extranet"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "LAN (Local Area Network) là mạng cục bộ trong phạm vi địa lý hẹp như văn phòng hoặc khuôn viên công ty."
          },
          {
            "id": "eng_q3_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Thuật ngữ tiếng Anh chỉ khoảng thời gian hệ thống mạng hoặc website ngừng hoạt động ngoài ý muốn là gì?",
            "options": [
              {
                "id": "a",
                "text": "Uptime"
              },
              {
                "id": "b",
                "text": "Downtime"
              },
              {
                "id": "c",
                "text": "Throughput"
              },
              {
                "id": "d",
                "text": "Bandwidth"
              }
            ],
            "correctOptionIds": [
              "b"
            ],
            "explanation": "Downtime là thời gian hệ thống ngưng hoạt động (đối lập với Uptime — thời gian vận hành ổn định)."
          },
          {
            "id": "eng_q3_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Khi nhân viên làm việc từ xa tại nhà cần truy cập vào hệ thống dữ liệu nội bộ của công ty một cách an toàn qua Internet công cộng, họ nên sử dụng công nghệ nào?",
            "options": [
              {
                "id": "a",
                "text": "VPN (Virtual Private Network)"
              },
              {
                "id": "b",
                "text": "Unencrypted public Wi-Fi"
              },
              {
                "id": "c",
                "text": "Printer peripheral"
              },
              {
                "id": "d",
                "text": "Local USB drive"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "VPN tạo đường hầm mã hóa giúp nhân viên từ xa kết nối vào mạng nội bộ doanh nghiệp an toàn."
          },
          {
            "id": "eng_q3_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Điểm khác biệt chính giữa \"Bandwidth\" và \"Latency\" trong quy hoạch mạng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Bandwidth là dung lượng truyền tối đa mỗi giây; Latency là độ trễ thời gian truyền gói tin"
              },
              {
                "id": "b",
                "text": "Bandwidth đo độ bảo mật; Latency đo dung lượng ổ cứng SSD"
              },
              {
                "id": "c",
                "text": "Hai thuật ngữ hoàn toàn đồng nghĩa trong mọi báo cáo IT"
              },
              {
                "id": "d",
                "text": "Doanh nghiệp luôn muốn Bandwidth thấp và Latency cao"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bandwidth đo lượng dữ liệu truyền mỗi giây (Mbps/Gbps), còn Latency đo thời gian trễ (ms); mạng tốt cần băng thông cao và độ trễ thấp."
          },
          {
            "id": "eng_q3_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Một sàn bán lẻ dự kiến lượng truy cập tăng gấp 5 lần chỉ trong 2 ngày Flash Sale cuối năm. Giải pháp quy hoạch năng lực nào hiệu quả chi phí nhất để đề xuất trong cuộc họp tiếng Anh?",
            "options": [
              {
                "id": "a",
                "text": "Enable cloud auto-scaling and load balancing so capacity expands temporarily during the traffic spike"
              },
              {
                "id": "b",
                "text": "Purchase five permanent physical server rooms that remain idle for 363 days"
              },
              {
                "id": "c",
                "text": "Shut down the website during peak hours to avoid latency"
              },
              {
                "id": "d",
                "text": "Ask customers to submit orders by handwritten mail"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tự động mở rộng trên đám mây (cloud auto-scaling) kết hợp cân bằng tải (load balancing) giúp đáp ứng đột biến lưu lượng ngắn ngày mà không lãng phí vốn mua phần cứng cố định."
          },
          {
            "id": "eng_q3_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Chọn câu điều kiện viết ĐÚNG để cảnh báo rủi ro nghẽn mạng với ban lãnh đạo:",
            "options": [
              {
                "id": "a",
                "text": "If we do not upgrade our network capacity before Q4, we will face severe bottlenecks during peak sales."
              },
              {
                "id": "b",
                "text": "If we will not upgrade our network capacity, we facing severe bottlenecks."
              },
              {
                "id": "c",
                "text": "If we not upgrading network capacity, severe bottlenecks happened tomorrow."
              },
              {
                "id": "d",
                "text": "Unless we do not upgrade capacity, our servers will work smoothly."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Câu điều kiện loại 1 chuẩn ngữ pháp: If + hiện tại đơn (do not upgrade), mệnh đề chính dùng will + động từ nguyên mẫu (will face)."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=Q1wI8elGSgo",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i04_art1",
      "moduleId": "eng_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Mô hình TMĐT & Tính năng Website Bán hàng (E-Commerce Types & Features)",
      "summary": "Video SPIKIZI + Giải thích các mô hình B2B, B2C, C2C, D2C và mô tả tính năng cốt lõi của website thương mại điện tử bằng tiếng Anh.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để phân biệt các mô hình thương mại điện tử (E-Commerce types) và mô tả đầy đủ tính năng của một website bán hàng trực tuyến bằng tiếng Anh thương mại?*\n\n## 1. Giải thích các Mô hình Thương mại Điện tử (*Explaining E-Commerce Types*)\n\n**E-Commerce** (*Electronic Commerce*) là hoạt động mua bán hàng hóa, dịch vụ và chuyển giao dữ liệu/thanh toán thông qua mạng Internet. Khi trình bày mô hình kinh doanh bằng tiếng Anh, sinh viên cần giải thích chính xác năm mô hình phổ biến nhất:\n\n| Mô hình | Viết đầy đủ | Định nghĩa tiếng Anh ngắn gọn | Ví dụ thực tiễn |\n| :--- | :--- | :--- | :--- |\n| **B2C** | *Business-to-Consumer* | Companies sell products or services directly to individual end-users online | Shopee Mall, Amazon Retail, Tiki Trading |\n| **B2B** | *Business-to-Business* | Commercial transactions conducted electronically between two enterprises (wholesalers, manufacturers) | Alibaba.com, SAP Ariba, sàn cung ứng vật tư |\n| **C2C** | *Consumer-to-Consumer* | Individuals trade goods with one another via a third-party marketplace | Chợ Tốt, eBay, Vinted |\n| **D2C** | *Direct-to-Consumer* | Manufacturers bypass retail intermediaries and sell straight to buyers via their own webstore | Website chính hãng Nike, Coolmate |\n| **B2G / G2C** | *Business/Government* | Digital procurement, tax filing, and public e-services between firms, citizens, and state agencies | Cổng Dịch vụ công Quốc gia, đấu thầu qua mạng |\n\n**Mẫu câu giải thích mô hình TMĐT:**\n- *\"Our platform operates on a **B2B marketplace model**, connecting local garment manufacturers directly with overseas wholesale buyers.\"*\n- *\"By adopting a **D2C strategy**, the brand retains full control over **pricing**, **customer data**, and **brand experience**.\"*\n\n## 2. Mô tả Tính năng của Website Thương mại Điện tử (*Features of an E-Commerce Website*)\n\nMột website TMĐT chuyên nghiệp phải dẫn dắt khách hàng mượt mà từ lúc tìm sản phẩm (*discovery*) đến lúc thanh toán (*checkout*). Các cụm từ mô tả tính năng thiết yếu gồm:\n- **Search & Filtering (*Tìm kiếm & Bộ lọc*):** *keyword search bar* (thanh tìm kiếm từ khóa), *faceted filters* (bộ lọc theo giá, kích cỡ, đánh giá), *sort by relevance/price* (sắp xếp theo độ liên quan/giá).\n- **Product Detail Page — PDP (*Trang chi tiết sản phẩm*):** *high-resolution product images* (ảnh độ phân giải cao), *stock availability / in stock / out of stock* (trạng thái tồn kho), *verified customer reviews* (đánh giá đã xác thực) và *size guide* (bảng kích cỡ).\n- **Shopping Cart & Conversion Tools (*Giỏ hàng & Công cụ chuyển đổi*):** *add to cart / shopping basket* (thêm vào giỏ), *wishlist* (danh sách yêu thích), *promo code / discount voucher* (mã giảm giá), *one-click checkout* (thanh toán một chạm) và *cart abandonment reminder* (nhắc nhở giỏ hàng bị bỏ quên).\n- **Order Management (*Quản lý đơn hàng*):** *order tracking number* (mã vận đơn), *estimated delivery date* (ngày giao dự kiến), *return and refund policy* (chính sách đổi trả & hoàn tiền).\n\n> [!EXAMPLE] Tình huống mẫu 1 — Mô tả tính năng website bán hàng cho khách hàng đối tác\n> **Bối cảnh:** Bạn thuyết trình bản nâng cấp trang web bán hàng quốc tế trước đối tác phân phối.\n> - **Giới thiệu giao diện:** *\"Our upgraded storefront includes an intuitive **search bar with multi-attribute filters**, allowing international shoppers to narrow down items by category, price range, and shipping destination within seconds.\"*\n> - **Nhấn mạnh trải nghiệm mua:** *\"On each **product detail page**, buyers can check real-time **stock availability**, read **verified customer reviews**, and apply a **promo code** directly inside the **shopping cart** before proceeding to **one-click checkout**.\"*\n> - **Ghi chú ngữ pháp:** Sử dụng cụm phân từ (*allowing international shoppers to...*) giúp câu mô tả tính năng vừa gọn vừa thể hiện trực tiếp lợi ích mang lại cho người dùng.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Tổng quan kinh doanh & bán lẻ số: [OpenStax — Introduction to Business](https://openstax.org/details/books/introduction-business).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=upJj2WXYsRE",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i04_art2",
      "moduleId": "eng_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Bảo mật Giao dịch & Quy trình Đặt hàng (Security & Transaction Process)",
      "summary": "Video JeN's Jyugyou + Trao đổi về bảo mật thanh toán (SSL, PCI-DSS, 3D Secure) và mô tả từng bước quy trình giao dịch trực tuyến.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để giải thích rõ ràng các lớp bảo mật thanh toán (Security) và mô tả mạch lạc quy trình giao dịch trực tuyến (Transaction Process) bằng tiếng Anh?*\n\n## 1. Trao đổi về Bảo mật Giao dịch TMĐT (*Talking about Security*)\n\nNiềm tin (*buyer trust*) quyết định tỷ lệ chuyển đổi trong thương mại điện tử. Khi trả lời câu hỏi của khách hàng quốc tế về độ an toàn của website, sinh viên cần dùng chính xác các thuật ngữ bảo mật thương mại sau:\n- **SSL/TLS Certificate (*Chứng chỉ mã hóa SSL/TLS*):** Hiển thị qua giao thức **HTTPS** và biểu tượng ổ khóa (*padlock icon*), giúp mã hóa dữ liệu nhạy cảm khi truyền từ trình duyệt đến máy chủ (*encrypts sensitive data in transit*).\n- **Payment Gateway (*Cổng thanh toán*):** Dịch vụ trung gian xác thực và truyền lệnh thanh toán an toàn giữa người mua, website bán hàng và ngân hàng (như Stripe, PayPal, VNPay, MoMo).\n- **Two-Factor Authentication (2FA) & 3D Secure (OTP):** Xác thực hai lớp yêu cầu mã dùng một lần (*One-Time Password — OTP*) gửi về điện thoại/ứng dụng ngân hàng để ngăn chặn gian lận thẻ (*prevent unauthorized card usage*).\n- **PCI-DSS Compliance (*Tuân thủ chuẩn bảo mật thẻ thanh toán*):** Tiêu chuẩn quốc tế đảm bảo website không lưu trữ trái phép mã CVV và số thẻ tín dụng của khách hàng.\n- **Chargeback & Fraud Detection (*Tra soát hoàn tiền & Phát hiện gian lận*):** Cơ chế bảo vệ chủ thẻ khi phát sinh giao dịch gian lận hoặc người bán không giao hàng.\n\n## 2. Mô tả Quy trình Giao dịch Trực tuyến (*Describing the Transaction Process*)\n\nĐể mô tả một quy trình nhiều bước rõ ràng bằng tiếng Anh, hãy dùng **từ nối trình tự** (*Sequencing connectors*: *First, Next, Once, After that, Subsequently, Finally*) kết hợp **thể bị động** (*Passive Voice*: *is verified, is dispatched*) khi nhấn mạnh hành động của hệ thống:\n\n1. **Bước 1 — Order Placement (*Đặt hàng*):** *\"First, the customer selects items, enters the **shipping address**, and chooses a preferred **payment method** at checkout.\"*\n2. **Bước 2 — Payment Authorization (*Xác thực thanh toán*):** *\"Next, the payment request **is encrypted** and routed through the **payment gateway** to the issuing bank for **authorization** (including **OTP verification**).\"*\n3. **Bước 3 — Order Confirmation (*Xác nhận đơn hàng*):** *\"Once payment **is approved**, an automated **confirmation email** and digital **receipt** are sent to the buyer.\"*\n4. **Bước 4 — Fulfillment & Dispatch (*Đóng gói & Giao vận*):** *\"Subsequently, the warehouse **picks, packs, and dispatches** the parcel, generating a **tracking number**.\"*\n5. **Bước 5 — Delivery & Settlement (*Giao nhận & Đối soát*):** *\"Finally, the courier delivers the order, and funds **are settled** into the merchant's bank account after the return window closes.\"*\n\n> [!EXAMPLE] Tình huống mẫu 2 — Email giải đáp lo ngại bảo mật thanh toán của khách hàng quốc tế\n> **Subject:** Re: Inquiry About Payment Security and Order Processing\n>\n> *Dear Ms. Clara,*\n> *Thank you for reaching out regarding payment safety on our webstore. Please rest assured that all transactions are protected by **256-bit SSL encryption** and processed exclusively via a **PCI-DSS compliant payment gateway**.*\n> *We never store your credit card details on our servers. During checkout, your bank will also prompt a **3D Secure OTP verification** for added protection. **Once** your payment is authorized, you will immediately receive an **order confirmation email** along with a live **tracking number** as soon as your parcel is dispatched.*\n> *Please feel free to contact us if you need any further assistance.*\n> *Warm regards, Customer Care Team*\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Thương mại điện tử bán lẻ Việt Nam duy trì tốc độ tăng trưởng thuộc nhóm cao nhất thế giới. Theo **Sách trắng Thương mại điện tử Việt Nam** và báo cáo của Cục Thương mại điện tử và Kinh tế số (Bộ Công Thương), quy mô thị trường TMĐT bán lẻ Việt Nam năm 2024 vượt mốc **25 tỷ USD**, tăng khoảng **20%** so với năm 2023 và chiếm khoảng **9%** tổng mức bán lẻ hàng hóa, doanh thu dịch vụ tiêu dùng cả nước; trong đó thanh toán không dùng tiền mặt qua mã **VietQR** và ví điện tử ngày càng phổ biến bên cạnh hình thức **COD** (*Cash on Delivery*).\n> Nguồn: Cục Thương mại điện tử và Kinh tế số — Bộ Công Thương (iDEA, 2024).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Khi mô tả quy trình giao dịch bằng tiếng Anh, nhiều sinh viên quên **thể bị động** (*Passive Voice*) và viết *\"The payment verifies by the bank\"* (sai ngữ pháp) thay vì *\"The payment **is verified** by the bank\"*. Ngoài ra, phân biệt rõ **refund** (người bán chủ động hoàn tiền cho khách) với **chargeback** (ngân hàng cưỡng chế thu hồi tiền từ tài khoản người bán do khách khiếu nại gian lận).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Kỹ năng viết email & giao tiếp khách hàng: [British Council — Business English](https://learnenglish.britishcouncil.org/business-english).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i04_fc",
      "moduleId": "eng_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: E-Commerce (6 thẻ)",
      "summary": "Ôn nhanh mô hình TMĐT, giỏ hàng, cổng thanh toán và bảo mật giao dịch.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "eng_fc4_1",
            "front": "D2C (Direct-to-Consumer)",
            "back": "Mô hình nhà sản xuất bán hàng trực tiếp đến người tiêu dùng cuối qua website/ứng dụng riêng mà không qua đại lý trung gian."
          },
          {
            "id": "eng_fc4_2",
            "front": "Cart abandonment",
            "back": "Tình trạng khách hàng đã thêm sản phẩm vào giỏ hàng trực tuyến nhưng thoát trang mà chưa hoàn tất thanh toán."
          },
          {
            "id": "eng_fc4_3",
            "front": "Payment gateway",
            "back": "Cổng thanh toán trung gian chịu trách nhiệm mã hóa, truyền tải và xác thực giao dịch thẻ/ví điện tử giữa website và ngân hàng."
          },
          {
            "id": "eng_fc4_4",
            "front": "SSL/TLS encryption",
            "back": "Giao thức mã hóa đường truyền (hiển thị HTTPS và biểu tượng ổ khóa) bảo vệ thông tin thẻ và mật khẩu của khách hàng."
          },
          {
            "id": "eng_fc4_5",
            "front": "Order fulfillment & dispatch",
            "back": "Quy trình hoàn tất đơn hàng (lấy hàng tại kho, đóng gói) và bàn giao cho đơn vị vận chuyển (dispatch)."
          },
          {
            "id": "eng_fc4_6",
            "front": "Refund vs. Chargeback",
            "back": "Refund: người bán tự nguyện hoàn tiền cho người mua; Chargeback: ngân hàng thu hồi tiền bắt buộc khi chủ thẻ khiếu nại giao dịch trái phép."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i04_quiz",
      "moduleId": "eng_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: E-Commerce (6 câu • 10 phút)",
      "summary": "Kiểm tra phân loại TMĐT, tính năng website, bảo mật thanh toán và quy trình đặt hàng.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "eng_q4_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Mô hình thương mại điện tử trong đó các cá nhân tự rao bán đồ cũ trực tiếp cho nhau thông qua một sàn trung gian được gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "C2C (Consumer-to-Consumer)"
              },
              {
                "id": "b",
                "text": "B2G (Business-to-Government)"
              },
              {
                "id": "c",
                "text": "B2B (Business-to-Business)"
              },
              {
                "id": "d",
                "text": "ERP"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "C2C (Consumer-to-Consumer) là mô hình giao dịch trực tiếp giữa người tiêu dùng với người tiêu dùng qua nền tảng trung gian."
          },
          {
            "id": "eng_q4_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Thành phần công nghệ nào đóng vai trò cầu nối mã hóa và xác thực lệnh thanh toán thẻ giữa website bán hàng và ngân hàng?",
            "options": [
              {
                "id": "a",
                "text": "Payment gateway"
              },
              {
                "id": "b",
                "text": "Size guide"
              },
              {
                "id": "c",
                "text": "Wishlist"
              },
              {
                "id": "d",
                "text": "Sitemap"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Payment gateway (cổng thanh toán) xử lý mã hóa và kết nối xác thực giao dịch giữa gian hàng trực tuyến với ngân hàng phát hành thẻ."
          },
          {
            "id": "eng_q4_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Điền đúng dạng bị động vào câu mô tả quy trình giao dịch: \"Once the payment ___ by the bank, a confirmation email is sent automatically.\"",
            "options": [
              {
                "id": "a",
                "text": "is authorized"
              },
              {
                "id": "b",
                "text": "authorizing"
              },
              {
                "id": "c",
                "text": "authorizes"
              },
              {
                "id": "d",
                "text": "to authorize"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chủ ngữ \"the payment\" chịu tác động của hành động xác thực bởi ngân hàng nên phải chia bị động hiện tại đơn \"is authorized\"."
          },
          {
            "id": "eng_q4_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Hiện tượng nhiều khách hàng bỏ sản phẩm vào giỏ nhưng rời khỏi trang ngay ở bước nhập thông tin giao hàng được gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Cart abandonment"
              },
              {
                "id": "b",
                "text": "Order fulfillment"
              },
              {
                "id": "c",
                "text": "Stock availability"
              },
              {
                "id": "d",
                "text": "Two-factor authentication"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cart abandonment (bỏ quên giỏ hàng) xảy ra khi khách chọn hàng xong nhưng thoát khỏi quy trình thanh toán trước khi hoàn tất đơn."
          },
          {
            "id": "eng_q4_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Khách hàng quốc tế lo ngại bị lộ số thẻ tín dụng khi mua hàng trên website của bạn. Câu trả lời tiếng Anh nào chính xác và tạo niềm tin nhất?",
            "options": [
              {
                "id": "a",
                "text": "All payments are encrypted via SSL and processed through a PCI-DSS compliant gateway; we never store your card details."
              },
              {
                "id": "b",
                "text": "Please email us your card number and CVV code so our staff can type it manually."
              },
              {
                "id": "c",
                "text": "Our website does not use HTTPS, so checkout is faster."
              },
              {
                "id": "d",
                "text": "You cannot get a refund once you click add to cart."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nêu rõ mã hóa SSL, cổng thanh toán đạt chuẩn PCI-DSS và cam kết không lưu trữ thông tin thẻ là chuẩn mực trả lời chuyên nghiệp về bảo mật TMĐT."
          },
          {
            "id": "eng_q4_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Một xưởng sản xuất cà phê đặc sản Việt Nam muốn tự xây website bán thẳng tới người tiêu dùng châu Âu mà không qua nhà nhập khẩu phân phối. Họ đang triển khai mô hình nào?",
            "options": [
              {
                "id": "a",
                "text": "Cross-border D2C (Direct-to-Consumer)"
              },
              {
                "id": "b",
                "text": "Local C2C marketplace"
              },
              {
                "id": "c",
                "text": "Government e-procurement (B2G)"
              },
              {
                "id": "d",
                "text": "Brick-and-mortar wholesale"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nhà sản xuất tự bán trực tiếp xuyên biên giới tới người tiêu dùng cuối không qua trung gian là mô hình Cross-border D2C."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=BZLUEKnMfIY",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i05_art1",
      "moduleId": "eng_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Thuật ngữ Digital Marketing & Hành vi Người tiêu dùng Số",
      "summary": "Video Simplilearn + Hệ thống thuật ngữ Digital Marketing (SEO, SEM, CTR, Conversion) và cách phân tích hành vi người tiêu dùng trực tuyến bằng tiếng Anh.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để sử dụng chuẩn xác các thuật ngữ Digital Marketing và mô tả hành trình hành vi người tiêu dùng trong môi trường số bằng tiếng Anh?*\n\n## 1. Từ vựng & Diễn đạt Chuyên ngành Digital Marketing (*Terms & Expressions*)\n\nTrong các buổi họp chiến dịch (*campaign briefing*) và báo cáo hiệu suất (*performance review*) bằng tiếng Anh, marketer sử dụng mật độ cao các thuật ngữ viết tắt và cụm từ chuyên môn. Nắm vững ý nghĩa chính xác giúp bạn đọc hiểu tài liệu quốc tế và giao tiếp trôi chảy với đối tác agency:\n\n| Thuật ngữ | Viết đầy đủ | Nghĩa chuyên ngành | Mẫu câu thực hành |\n| :--- | :--- | :--- | :--- |\n| **SEO / SEM** | *Search Engine Optimization / Marketing* | Tối ưu hóa tìm kiếm tự nhiên vs. Tiếp thị tìm kiếm (gồm cả quảng cáo trả phí) | *\"Strong **SEO** drives sustainable **organic traffic** without paying per click.\"* |\n| **Lead / Conversion** | Khách hàng tiềm năng / Chuyển đổi | Người để lại thông tin quan tâm / Hoàn tất hành động mục tiêu (mua hàng, đăng ký) | *\"Our new landing page improved the **conversion rate** from 2.1% to 3.4%.\"* |\n| **CTR / CPC / CPA** | *Click-Through Rate / Cost Per Click / Cost Per Acquisition* | Tỷ lệ nhấp / Chi phí mỗi nhấp / Chi phí thu về một khách hàng | *\"Testing two new headlines lifted **CTR** while cutting **CPC** by 15%.\"* |\n| **Brand Awareness & Engagement** | Nhận biết thương hiệu & Tương tác | Mức độ khách nhớ tới thương hiệu và tương tác (like, share, comment) | *\"Short-form videos are ideal for building **brand awareness** among Gen Z.\"* |\n| **Funnel (*Phễu*)** | *Marketing / Sales Funnel* | Hành trình từ Nhận biết (*Top of Funnel — TOFU*) đến Mua hàng (*BOFU*) | *\"We need educational blog posts to nurture prospects at the **top of the funnel**.\"* |\n\n## 2. Hành vi Người tiêu dùng trong Môi trường Số (*Consumer Behavior in Digital Environment*)\n\nKhác với mua sắm truyền thống, người tiêu dùng số (*digital consumers*) chủ động tra cứu, so sánh và chịu tác động mạnh từ cộng đồng trực tuyến. Khi phân tích hành vi khách hàng bằng tiếng Anh, hãy dùng bộ khái niệm chuẩn sau:\n- **Customer Journey & Touchpoints (*Hành trình khách hàng & Điểm chạm*):** Mọi nơi khách hàng tiếp xúc với thương hiệu (bài tìm kiếm Google, video TikTok, đánh giá Shopee, tin nhắn Zalo).\n- **Zero Moment of Truth (ZMOT):** Khoảnh khắc người mua tự tìm kiếm thông tin, đọc **peer reviews** (*đánh giá đồng đẳng*) và xem **unboxing videos** trước khi quyết định mua.\n- **Omnichannel Shopping (*Mua sắm đa kênh hợp nhất*):** Thói quen *research online, purchase offline* (**ROPO**) hoặc ngược lại (*showrooming* — xem hàng tại cửa hàng rồi đặt mua online giá tốt hơn).\n- **Personalization & Impulse Buying (*Cá nhân hóa & Mua hàng bốc đồng*):** Thuật toán đề xuất sản phẩm liên quan (*product recommendations*) và phiên bán hàng trực tiếp (*livestream commerce*) kích thích quyết định mua nhanh.\n\n**Cụm động từ và mẫu câu phân tích hành vi người tiêu dùng số:**\n- *\"Consumers increasingly **rely on peer reviews** and short-form video demonstrations before making a high-involvement purchase.\"*\n- *\"By mapping every digital **touchpoint**, our team identified where mobile shoppers **drop off** prior to checkout.\"*\n\n> [!EXAMPLE] Tình huống mẫu 1 — Trình bày phân tích hành vi khách hàng số trong cuộc họp chiến dịch\n> **Bối cảnh:** Bạn báo cáo kết quả khảo sát hành vi người tiêu dùng trẻ cho giám đốc marketing.\n> - **Phân tích hành trình:** *\"Our survey shows that 78% of young urban shoppers experience the **Zero Moment of Truth** on social platforms: they watch short **product reviews** and compare **user-generated content (UGC)** before visiting our official store.\"*\n> - **Đề xuất hành động:** *\"Therefore, instead of focusing solely on hard-sell banners, we should allocate 40% of our **top-of-funnel** budget to authentic creator partnerships and optimize our product pages for **organic search**.\"*\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Học viện Inbound & Digital Marketing miễn phí: [HubSpot Academy](https://academy.hubspot.com/).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i05_art2",
      "moduleId": "eng_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Công nghệ Marketing (MarTech), Quảng cáo Số & Thảo luận Kinh doanh",
      "summary": "Hệ sinh thái Marketing Technology (MarTech), định dạng quảng cáo số (PPC, Display, Retargeting) và mẫu câu thảo luận ngân sách (Business Matters).",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để giới thiệu các công cụ Công nghệ Marketing (MarTech), giải thích các hình thức Quảng cáo số (Digital Advertising) và bảo vệ đề xuất ngân sách bằng tiếng Anh?*\n\n## 1. Công nghệ Marketing (*Marketing Technology — MarTech*)\n\n**MarTech** là tập hợp các phần mềm và công cụ số giúp đội ngũ marketing tự động hóa, đo lường và tối ưu chiến dịch. Trong môi trường làm việc quốc tế, sinh viên cần gọi đúng tên và chức năng bốn trụ cột MarTech:\n1. **Analytics & Attribution Platforms (*Nền tảng phân tích & phân bổ*):** Ví dụ *Google Analytics 4 (GA4)* giúp *track user sessions*, *measure conversion paths* và *calculate Return on Ad Spend (ROAS)*.\n2. **Marketing Automation & Email Tools (*Tự động hóa tiếp thị*):** Ví dụ *HubSpot, Mailchimp* giúp *segment email lists* (phân khúc danh sách email), *trigger automated drip campaigns* (kích hoạt chuỗi email chăm sóc tự động) và *score leads* (chấm điểm mức độ sẵn sàng mua).\n3. **CMS & SEO Suites (*Quản trị nội dung & Tối ưu tìm kiếm*):** Giúp *publish SEO-friendly articles*, *audit site health* và *monitor keyword rankings*.\n4. **Social Listening & Ad Management (*Lắng nghe mạng xã hội & Quản trị quảng cáo*):** Theo dõi *brand mentions* (lượt nhắc thương hiệu), *customer sentiment* (sắc thái cảm xúc tích cực/tiêu cực) và *A/B test creatives* (thử nghiệm đối chiếu mẫu quảng cáo).\n\n## 2. Quảng cáo Số (*Digital Advertising*) & Ngôn ngữ So sánh Hiệu quả\n\nKhi lập kế hoạch truyền thông (*media plan*) bằng tiếng Anh, cần phân biệt chính xác năm định dạng quảng cáo trực tuyến chính:\n- **Search Ads / PPC (*Pay-Per-Click*):** Quảng cáo xuất hiện trên trang kết quả tìm kiếm khi người dùng gõ từ khóa có ý định mua cao (*high purchase intent*); doanh nghiệp chỉ trả tiền khi có lượt nhấp.\n- **Display & Banner Ads:** Quảng cáo hình ảnh hiển thị trên mạng lưới website tin tức; thường tính phí theo **CPM** (*Cost Per Mille* — chi phí cho 1.000 lượt hiển thị).\n- **Social Media & Native Ads:** Quảng cáo hòa trộn tự nhiên trong bảng tin Facebook, TikTok, LinkedIn, Instagram nhắm mục tiêu sâu theo nhân khẩu học và sở thích (*micro-targeting*).\n- **Retargeting / Remarketing:** Hiển thị lại quảng cáo tới những người *đã từng truy cập website hoặc bỏ quên giỏ hàng* nhằm kéo họ quay lại hoàn tất đơn hàng.\n- **Affiliate & Influencer Marketing:** Hợp tác với đối tác/KOLs trả hoa hồng theo đơn hàng chuyển đổi thực tế (*performance-based commission*).\n\nCông thức đánh giá hiệu quả chi tiêu quảng cáo hay xuất hiện trong báo cáo tiếng Anh:\n$$\\text{ROAS} = \\frac{\\text{Revenue Generated from Ads}}{\\text{Total Ad Spend}} \\qquad ; \\qquad \\text{CTR} = \\frac{\\text{Clicks}}{\\text{Impressions}} \\times 100\\%$$\n\n> [!EXAMPLE] Tình huống mẫu 2 — Đề xuất tái phân bổ ngân sách quảng cáo (Business Matters)\n> **Bối cảnh:** Chiến dịch Display Ads tháng trước có ROAS thấp (1.4x), trong khi Search Ads và Retargeting đạt ROAS 4.8x. Bạn viết đoạn đề xuất điều chỉnh ngân sách cho quý tới.\n> - **Đoạn viết chuẩn:** *\"Based on last month's **GA4 attribution report**, our **display campaigns** generated high **impressions** but delivered a **ROAS** of only 1.4x. Conversely, **paid search** and **cart-abandonment retargeting** achieved a 4.8x **ROAS** due to stronger **purchase intent**. For Q3, we propose reallocating 30% of the display budget toward **retargeting** and running **A/B tests** on our landing page copy to further lower **CPA**.\"*\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Thị trường quảng cáo số Việt Nam tăng trưởng mạnh nhờ mức độ sử dụng mạng xã hội và thương mại video ngắn thuộc nhóm cao nhất khu vực. Theo báo cáo **Digital 2024: Vietnam** của *DataReportal* (2024), Việt Nam ghi nhận khoảng **78,44 triệu người dùng Internet** (đạt tỷ lệ thâm nhập **79,1%** dân số) và **72,7 triệu tài khoản mạng xã hội** vào đầu năm 2024, tạo nền tảng rộng lớn cho các chiến dịch *Social Commerce*, *KOL/KOC Affiliate* và *Mobile-first Advertising*.\n> Nguồn: DataReportal (2024), Báo cáo Digital 2024: Vietnam.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Rất nhiều sinh viên đánh đồng **ROAS** (*Return on Ad Spend* — Doanh thu từ quảng cáo / Chi phí quảng cáo) với **ROI** (*Return on Investment* — Lợi nhuận ròng / Tổng chi phí đầu tư). Một chiến dịch có **ROAS = 3.0x** vẫn có thể bị **lỗ (ROI âm)** nếu biên lợi nhuận gộp của sản phẩm thấp hơn 33% và chưa trừ chi phí vận hành! Ngoài ra, không nhầm **impressions** (tổng số lần hiển thị, một người có thể thấy nhiều lần) với **reach** (số người dùng duy nhất nhìn thấy quảng cáo).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Khóa học mở về Digital Advertising & Inbound: [HubSpot Academy](https://academy.hubspot.com/).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i05_fc",
      "moduleId": "eng_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Digital Marketing (6 thẻ)",
      "summary": "Ôn nhanh SEO/SEM, ZMOT, MarTech, Retargeting, Impressions vs Reach và ROAS.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "eng_fc5_1",
            "front": "Organic traffic vs. Paid traffic",
            "back": "Organic traffic: lượng truy cập tự nhiên miễn phí (từ SEO, bài đăng tự nhiên); Paid traffic: lượng truy cập có được nhờ trả tiền chạy quảng cáo (PPC, Social Ads)."
          },
          {
            "id": "eng_fc5_2",
            "front": "Retargeting / Remarketing",
            "back": "Kỹ thuật hiển thị lại quảng cáo nhắm tới những người đã từng ghé thăm website hoặc bỏ quên giỏ hàng để thúc đẩy họ hoàn tất chuyển đổi."
          },
          {
            "id": "eng_fc5_3",
            "front": "Impressions vs. Reach",
            "back": "Impressions: tổng số lượt quảng cáo được hiển thị (có thể lặp lại trên cùng 1 người); Reach: số lượng người dùng duy nhất (unique users) đã thấy quảng cáo."
          },
          {
            "id": "eng_fc5_4",
            "front": "A/B Testing (Split Testing)",
            "back": "Phương pháp chạy thử nghiệm song song hai phiên bản A và B (tiêu đề, hình ảnh, nút CTA) trên hai nhóm khách tương đương để chọn phương án chuyển đổi cao hơn."
          },
          {
            "id": "eng_fc5_5",
            "front": "MarTech (Marketing Technology)",
            "back": "Hệ sinh thái các công cụ phần mềm (GA4, CRM, Email Automation, SEO tools) hỗ trợ lập kế hoạch, thực thi và đo lường hoạt động marketing."
          },
          {
            "id": "eng_fc5_6",
            "front": "ROAS (Return on Ad Spend)",
            "back": "Tỷ suất doanh thu tạo ra trên mỗi đồng chi phí quảng cáo (ROAS = Doanh thu từ Ads / Chi phí Ads); khác với ROI vốn tính trên lợi nhuận ròng."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i05_quiz",
      "moduleId": "eng_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Digital Marketing (6 câu • 10 phút)",
      "summary": "Kiểm tra thuật ngữ Digital Marketing, hành vi khách hàng số, MarTech và đo lường quảng cáo.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "eng_q5_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Thuật ngữ tiếng Anh nào chỉ lưu lượng truy cập tự nhiên vào website từ kết quả tìm kiếm không trả tiền?",
            "options": [
              {
                "id": "a",
                "text": "Organic traffic"
              },
              {
                "id": "b",
                "text": "Paid search traffic"
              },
              {
                "id": "c",
                "text": "Affiliate commission"
              },
              {
                "id": "d",
                "text": "Cart abandonment"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Organic traffic là lưu lượng truy cập tự nhiên đến từ kết quả tìm kiếm không trả phí nhờ tối ưu SEO."
          },
          {
            "id": "eng_q5_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Hình thức quảng cáo hiển thị lại sản phẩm tới những khách hàng đã từng xem trang sản phẩm nhưng chưa mua được gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Retargeting (Remarketing)"
              },
              {
                "id": "b",
                "text": "Cold calling"
              },
              {
                "id": "c",
                "text": "Print billboard"
              },
              {
                "id": "d",
                "text": "Digitization"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Retargeting nhắm lại nhóm người dùng đã tương tác với website/giỏ hàng nhằm kéo họ quay lại hoàn tất đơn."
          },
          {
            "id": "eng_q5_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Sự khác biệt chính giữa hai chỉ số \"Impressions\" và \"Reach\" trong báo cáo quảng cáo tiếng Anh là gì?",
            "options": [
              {
                "id": "a",
                "text": "Impressions đếm tổng số lần quảng cáo hiển thị; Reach đếm số người dùng duy nhất nhìn thấy quảng cáo"
              },
              {
                "id": "b",
                "text": "Impressions đo doanh thu; Reach đo chi phí quảng cáo"
              },
              {
                "id": "c",
                "text": "Impressions luôn nhỏ hơn Reach trong mọi chiến dịch"
              },
              {
                "id": "d",
                "text": "Reach chỉ dùng cho quảng cáo báo giấy, không dùng cho mạng xã hội"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Một người có thể thấy quảng cáo 3 lần (1 Reach nhưng tạo ra 3 Impressions), do đó Impressions luôn lớn hơn hoặc bằng Reach."
          },
          {
            "id": "eng_q5_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Khi một nhóm Marketing chạy song song 2 mẫu tiêu đề email khác nhau cho 2 nhóm khách ngẫu nhiên để xem mẫu nào có tỷ lệ mở cao hơn, họ đang thực hiện kỹ thuật gì?",
            "options": [
              {
                "id": "a",
                "text": "A/B testing (Split testing)"
              },
              {
                "id": "b",
                "text": "Network capacity planning"
              },
              {
                "id": "c",
                "text": "Chargeback verification"
              },
              {
                "id": "d",
                "text": "Manual data entry"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "A/B testing là kỹ thuật thử nghiệm đối chứng hai biến thể để chọn phương án có hiệu suất chuyển đổi tốt hơn dựa trên dữ liệu thực tế."
          },
          {
            "id": "eng_q5_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Một chiến dịch Google Ads chi $2.000 và tạo ra $8.000 doanh thu. Bạn nên viết nhận định nào vào báo cáo hiệu suất tiếng Anh?",
            "options": [
              {
                "id": "a",
                "text": "The campaign achieved a 4.0x ROAS, generating $4 in ad revenue for every $1 spent."
              },
              {
                "id": "b",
                "text": "The campaign achieved a 400% net profit margin regardless of product cost."
              },
              {
                "id": "c",
                "text": "The campaign failed because ROAS was lower than 1.0x."
              },
              {
                "id": "d",
                "text": "The campaign had zero impressions and zero clicks."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "ROAS = 8.000 / 2.000 = 4.0x (mỗi 1 USD chi quảng cáo tạo ra 4 USD doanh thu), không kết luận vội về lợi nhuận ròng khi chưa trừ giá vốn."
          },
          {
            "id": "eng_q5_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Thói quen khách hàng tìm kiếm thông tin và đọc đánh giá trên mạng xã hội trước khi bước vào cửa hàng vật lý mua sắm được gọi bằng thuật ngữ nào?",
            "options": [
              {
                "id": "a",
                "text": "ROPO (Research Online, Purchase Offline) gắn với Zero Moment of Truth"
              },
              {
                "id": "b",
                "text": "PCI-DSS compliance"
              },
              {
                "id": "c",
                "text": "Server failover"
              },
              {
                "id": "d",
                "text": "B2G e-tendering"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "ROPO kết hợp ZMOT mô tả hành vi nghiên cứu kỹ trên môi trường trực tuyến rồi ra quyết định mua tại điểm bán thực tế."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=l06871wSwbU",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i06_art1",
      "moduleId": "eng_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Từ vựng Ngành Dịch vụ & Dịch vụ Khách hàng Trực tuyến (Online Services)",
      "summary": "Video ESL Resource Bank + Thuật ngữ ngành dịch vụ (SLA, Retention, Churn, NPS) và kênh chăm sóc khách hàng trực tuyến e-CRM.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để sử dụng chuẩn xác từ vựng ngành dịch vụ và mô tả hệ thống chăm sóc khách hàng điện tử (e-CRM & Online Services) bằng tiếng Anh?*\n\n## 1. Từ vựng Cốt lõi trong Ngành Dịch vụ (*Vocabulary in Service Sector*)\n\n**e-CRM** (*Electronic Customer Relationship Management*) là việc ứng dụng công nghệ số (website, email, live chat, mạng xã hội, cơ sở dữ liệu khách hàng) để quản trị mọi tương tác với khách hàng trước, trong và sau bán hàng. Sinh viên ngành Kinh tế số cần làm chủ bộ chỉ số và thuật ngữ dịch vụ sau:\n\n| Thuật ngữ | Nghĩa tiếng Việt | Cách dùng trong ngữ cảnh công việc |\n| :--- | :--- | :--- |\n| **Customer Retention & Churn Rate** | Tỷ lệ giữ chân khách hàng & Tỷ lệ rời bỏ | *\"Improving onboarding support helped us **reduce monthly churn** by 4%.\"* |\n| **Customer Lifetime Value (CLV)** | Giá trị vòng đời khách hàng | *\"Loyal subscribers generate a much higher **CLV** than one-time buyers.\"* |\n| **Net Promoter Score (NPS)** | Chỉ số đo mức độ sẵn lòng giới thiệu thương hiệu | *\"Our post-support survey shows an **NPS** of 62, up from 48 last year.\"* |\n| **Service Level Agreement (SLA)** | Cam kết mức chất lượng dịch vụ (VD: phản hồi dưới 2 giờ) | *\"All priority tickets must be resolved within our 4-hour **SLA**.\"* |\n| **First Contact Resolution (FCR)** | Tỷ lệ giải quyết xong vấn đề ngay lần liên hệ đầu tiên | *\"Empowering agents with a unified **CRM dashboard** boosted our **FCR**.\"* |\n| **Customer Onboarding & Loyalty Program** | Hướng dẫn khách mới & Chương trình khách hàng thân thiết | *\"VIP members earn reward points through our tiered **loyalty program**.\"* |\n\n## 2. Các Kênh Dịch vụ Trực tuyến (*Online Services*) & Ngôn ngữ Hỗ trợ\n\nTrong môi trường e-CRM hiện đại, doanh nghiệp kết hợp nhiều kênh hỗ trợ (*omnichannel customer support*) để phục vụ khách hàng 24/7:\n- **Self-Service Portal & Knowledge Base (*Cổng tự phục vụ & Kho tri thức*):** Chứa mục **FAQ** (*Frequently Asked Questions*), hướng dẫn sử dụng từng bước và video khắc phục lỗi giúp khách tự giải quyết nhanh các thắc mắc phổ biến.\n- **Live Chat & AI Chatbot (*Trò chuyện trực tuyến & Trợ lý ảo*):** Xử lý tức thời các câu hỏi lặp lại (*tier-1 inquiries*) và chuyển tiếp mượt mà sang nhân viên thật (*escalate to a human agent*) khi vấn đề phức tạp.\n- **Helpdesk Ticketing System (*Hệ thống phiếu hỗ trợ*):** Mỗi yêu cầu của khách hàng được gắn một mã số duy nhất (*ticket ID*) để theo dõi tiến độ xử lý, phân công phòng ban và đo thời gian phản hồi (*response time*).\n\n**Mẫu câu mở đầu hội thoại Live Chat / Email hỗ trợ chuyên nghiệp:**\n- *\"Hello! Thank you for contacting VNE Support. My name is Lan. How may I assist you today?\"*\n- *\"Could you please share your **order ID** or **ticket reference number** so I can look into this right away?\"*\n- *\"I am **escalating** your request to our technical billing specialist, and you will receive an update within two business hours.\"*\n\n> [!EXAMPLE] Tình huống mẫu 1 — Hội thoại Live Chat hỗ trợ khách hàng kiểm tra đơn hàng quốc tế\n> **Customer:** *\"Hi, I placed order #VN-8842 four days ago, but the tracking link still says 'Processing'.\"*\n> **Agent:** *\"Hello Mr. David! Thank you for reaching out. Let me check **order #VN-8842** in our **e-CRM system** right away.\"*\n> **Agent:** *\"I see that your parcel passed customs inspection this morning and **has just been handed over** to DHL Express. I have updated your **ticket #TK-309** with the active **tracking number**, and the **estimated delivery date** is Friday, May 9.\"*\n> **Customer:** *\"Great, thanks for the quick update!\"*\n> **Agent:** *\"You are most welcome! Is there anything else I can assist you with today?\"*\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Kỹ năng chăm sóc khách hàng & giao tiếp dịch vụ: [HubSpot Academy](https://academy.hubspot.com/).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i06_art2",
      "moduleId": "eng_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Giải quyết Khiếu nại Khách hàng & Văn phong Đồng cảm (Solving Problems)",
      "summary": "Quy trình 5 bước LAST xử lý khiếu nại khách hàng, mẫu câu xin lỗi – đề xuất bồi hoàn trang trọng và thảo luận tình huống e-CRM.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để viết email và đối thoại giải quyết khiếu nại khách hàng bằng tiếng Anh vừa thể hiện sự đồng cảm chuyên nghiệp, vừa bảo vệ uy tín thương hiệu?*\n\n## 1. Quy trình 5 Bước Giải quyết Khiếu nại Khách hàng (*Solving Customer Service Problems*)\n\nKhi khách hàng gặp sự cố (giao sai hàng, lỗi thanh toán, hàng hư hỏng, dịch vụ chậm), phản ứng đúng cách có thể biến khách hàng giận dữ thành khách hàng trung thành (*service recovery paradox*). Trong tiếng Anh thương mại, ta áp dụng khung giao tiếp 5 bước chuẩn:\n\n1. **Acknowledge & Empathize (*Ghi nhận & Đồng cảm*):** Không tranh cãi hay đổ lỗi.\n   - *\"Thank you for bringing this matter to our attention.\"*\n   - *\"I completely understand how frustrating this delay must be for you.\"*\n2. **Apologize Sincerely (*Xin lỗi chân thành, rõ trách nhiệm*):**\n   - *\"Please accept our sincere apologies for the inconvenience caused.\"*\n   - *\"We take full responsibility for the packaging error on our end.\"*\n3. **Investigate & Explain Concisely (*Kiểm tra & Giải thích ngắn gọn, không biện minh dài dòng*):**\n   - *\"After reviewing our warehouse logs, we found that an incorrect SKU was scanned during dispatch.\"*\n4. **Offer a Concrete Solution & Compensation (*Đề xuất giải pháp cụ thể & Thiện chí*):**\n   - *\"We have already arranged a **free express replacement**, which will arrive by tomorrow afternoon.\"*\n   - *\"Alternatively, we can issue a **full refund** to your original payment method within 3 business days, along with a 15% **goodwill voucher** for your next order.\"*\n5. **Follow Up & Close Positively (*Theo dõi & Kết thúc tích cực*):**\n   - *\"I will personally monitor your replacement shipment until it reaches you safely. Please reply directly to this email if you need any further assistance.\"*\n\n## 2. Chuyển đổi từ Giọng điệu Phòng thủ sang Giọng điệu Tích cực (*Positive Phrasing*)\n\n| Cách nói tiêu cực / Nên tránh | Cách diễn đạt chuyên nghiệp (Positive Phrasing) |\n| :--- | :--- |\n| *\"You forgot to attach your receipt.\"* (Đổ lỗi khách) | *\"Could you kindly share a copy of your receipt so we can expedite your claim?\"* |\n| *\"Our policy doesn't allow refunds after 7 days.\"* (Cứng nhắc) | *\"While our standard refund window is 7 days, I would be happy to offer you a store credit or product exchange.\"* |\n| *\"That's not my department's fault.\"* (Đùn đẩy) | *\"Let me coordinate directly with our logistics team to resolve this for you as quickly as possible.\"* |\n\n> [!EXAMPLE] Tình huống mẫu 2 — Email phản hồi khiếu nại giao nhầm sản phẩm (Business Matters)\n> **Subject:** Urgent Resolution for Your Order #VN-9104 — Sincere Apologies\n>\n> *Dear Ms. Sophia,*\n> *Thank you for contacting us regarding **order #VN-9104**. Please accept our **sincere apologies** for sending the wrong color variant — we completely understand your disappointment, especially since this item was intended as a gift.*\n> *We have immediately dispatched the correct item via **complimentary express shipping** (tracking ID: EXP-44219), scheduled to arrive before 5:00 PM tomorrow. There is no need to return the incorrect item immediately; a courier will collect it at your convenience free of charge. As a token of our apology, we have also credited a **20% goodwill discount** to your account.*\n> *I will personally follow up once the replacement is delivered. Thank you for your patience and continued trust.*\n> *Warm regards, Huy Hoang — Customer Experience Lead*\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Doanh nghiệp bán lẻ và ngân hàng số tại Việt Nam (như các hệ thống dùng Zalo OA kết hợp CRM đa kênh) đang chuyển mạnh từ chăm sóc thụ động sang **e-CRM chủ động**. Theo báo cáo của **Bộ Thông tin và Truyền thông & Hiệp hội Thương mại điện tử Việt Nam (VECOM, 2024)**, tốc độ phản hồi và thái độ xử lý đổi trả trên sàn thương mại điện tử là một trong ba yếu tố quyết định điểm xếp hạng gian hàng (*shop rating*) và tỷ lệ khách quay lại (*repeat purchase rate*) tại Việt Nam.\n> Nguồn: Hiệp hội Thương mại điện tử Việt Nam (VECOM, 2024), Báo cáo Chỉ số Thương mại điện tử Việt Nam (EBI 2024).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Sinh viên thường nhầm động từ **apologize** với danh từ **apology**: cấu trúc đúng là *\"We **apologize for** the delay\"* (động từ + *for*) hoặc *\"Please accept our **apologies for** the delay\"* (danh từ + *for*) — **không viết** *\"We apologize you\"*! Ngoài ra, trong email khiếu nại, tuyệt đối tránh viết *\"I am sorry, but it is not our fault\"* vì cách dùng **but** làm triệt tiêu thiện chí xin lỗi.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Kỹ năng giao tiếp xử lý khủng hoảng & khách hàng: [Business Communication for Success (UMN)](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i06_fc",
      "moduleId": "eng_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: e-CRM & Customer Service (6 thẻ)",
      "summary": "Ôn nhanh Churn rate, SLA, FCR, Escalate và mẫu câu xử lý khiếu nại.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "eng_fc6_1",
            "front": "Churn Rate vs. Retention Rate",
            "back": "Churn rate: tỷ lệ khách hàng ngừng sử dụng dịch vụ trong một kỳ; Retention rate: tỷ lệ khách hàng tiếp tục ở lại với doanh nghiệp."
          },
          {
            "id": "eng_fc6_2",
            "front": "SLA (Service Level Agreement)",
            "back": "Thỏa thuận cam kết mức chất lượng dịch vụ giữa nhà cung cấp và khách hàng (ví dụ: thời gian phản hồi tối đa 2 giờ)."
          },
          {
            "id": "eng_fc6_3",
            "front": "First Contact Resolution (FCR)",
            "back": "Tỷ lệ yêu cầu/sự cố của khách hàng được giải quyết triệt để ngay trong lần liên hệ đầu tiên mà không cần chuyển nhiều bước."
          },
          {
            "id": "eng_fc6_4",
            "front": "Escalate a ticket",
            "back": "Chuyển tiếp một phiếu yêu cầu hỗ trợ phức tạp lên cấp chuyên viên cao hơn hoặc bộ phận chuyên trách để xử lý."
          },
          {
            "id": "eng_fc6_5",
            "front": "Goodwill gesture / Goodwill voucher",
            "back": "Hành động thiện chí (mã giảm giá, miễn phí vận chuyển) tặng khách sau sự cố để khôi phục niềm tin và giữ chân khách hàng."
          },
          {
            "id": "eng_fc6_6",
            "front": "Cấu trúc đúng với \"apologize\"",
            "back": "Apologize TO someone FOR something (Ví dụ: \"We sincerely apologize to you for the shipping delay\"). Không dùng \"apologize someone\"."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i06_quiz",
      "moduleId": "eng_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: e-CRM & Online Services (6 câu • 10 phút)",
      "summary": "Kiểm tra từ vựng dịch vụ khách hàng, hệ thống e-CRM và cách xử lý khiếu nại chuyên nghiệp.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "eng_q6_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Chỉ số nào đo lường tỷ lệ phần trăm khách hàng ngừng gia hạn hoặc rời bỏ dịch vụ trong một khoảng thời gian nhất định?",
            "options": [
              {
                "id": "a",
                "text": "Churn rate"
              },
              {
                "id": "b",
                "text": "First Contact Resolution (FCR)"
              },
              {
                "id": "c",
                "text": "Net Promoter Score (NPS)"
              },
              {
                "id": "d",
                "text": "Click-Through Rate (CTR)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Churn rate (tỷ lệ rời bỏ) đo phần trăm khách hàng chấm dứt sử dụng dịch vụ trong kỳ."
          },
          {
            "id": "eng_q6_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Trong hệ thống Helpdesk e-CRM, hành động chuyển một khiếu nại kỹ thuật phức tạp lên chuyên viên cấp cao hơn được gọi bằng động từ nào?",
            "options": [
              {
                "id": "a",
                "text": "Escalate"
              },
              {
                "id": "b",
                "text": "Abandon"
              },
              {
                "id": "c",
                "text": "Encrypt"
              },
              {
                "id": "d",
                "text": "Digitize"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "\"Escalate a ticket/issue\" nghĩa là chuyển tiếp yêu cầu vượt quá thẩm quyền tuyến 1 lên cấp xử lý chuyên sâu hơn."
          },
          {
            "id": "eng_q6_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Chọn câu xin lỗi ĐÚNG ngữ pháp và phù hợp văn phong email chăm sóc khách hàng quốc tế:",
            "options": [
              {
                "id": "a",
                "text": "Please accept our sincere apologies for the inconvenience caused by this delivery delay."
              },
              {
                "id": "b",
                "text": "We apologize you because the delivery was late."
              },
              {
                "id": "c",
                "text": "Sorry for late, but it is the courier fault, not ours."
              },
              {
                "id": "d",
                "text": "We are apologize about your inconvenience."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "\"Please accept our sincere apologies for + N\" là cấu trúc trang trọng chuẩn xác, không mắc lỗi sai giới từ hay đổ lỗi cho bên thứ ba."
          },
          {
            "id": "eng_q6_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Mục đích chính của việc xây dựng \"Self-service Knowledge Base & FAQ\" trong chiến lược e-CRM là gì?",
            "options": [
              {
                "id": "a",
                "text": "Giúp khách hàng tự tra cứu nhanh câu trả lời 24/7 và giảm tải các câu hỏi lặp lại cho đội hỗ trợ"
              },
              {
                "id": "b",
                "text": "Ngăn không cho khách hàng liên hệ với nhân viên công ty trong mọi trường hợp"
              },
              {
                "id": "c",
                "text": "Thay thế hoàn toàn cổng thanh toán trực tuyến"
              },
              {
                "id": "d",
                "text": "Tăng tỷ lệ rời bỏ khách hàng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cổng tự phục vụ giúp khách giải quyết tức thì các câu hỏi thường gặp 24/7, đồng thời để nhân viên tập trung vào các ca phức tạp."
          },
          {
            "id": "eng_q6_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Khách hàng gửi email khiếu nại sản phẩm bị lỗi nhưng quên đính kèm hóa đơn mua hàng. Câu phản hồi nào áp dụng đúng kỹ thuật \"Positive Phrasing\" (diễn đạt tích cực, không đổ lỗi)?",
            "options": [
              {
                "id": "a",
                "text": "Could you kindly share a photo of your receipt so we can expedite your replacement right away?"
              },
              {
                "id": "b",
                "text": "You forgot to attach your receipt, so we cannot help you."
              },
              {
                "id": "c",
                "text": "Why did you not read our return policy before emailing us?"
              },
              {
                "id": "d",
                "text": "No receipt means no support; please check your email again."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cách diễn đạt lịch sự, tập trung vào mục tiêu đẩy nhanh xử lý cho khách (\"so we can expedite your replacement\") tránh tạo cảm giác bị trách móc."
          },
          {
            "id": "eng_q6_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Một công ty phần mềm SaaS cam kết trong hợp đồng sẽ phản hồi mọi sự cố khẩn cấp của khách hàng doanh nghiệp trong vòng tối đa 1 giờ. Cam kết này thuộc tài liệu nào?",
            "options": [
              {
                "id": "a",
                "text": "Service Level Agreement (SLA)"
              },
              {
                "id": "b",
                "text": "Product Size Guide"
              },
              {
                "id": "c",
                "text": "Social Media Banner"
              },
              {
                "id": "d",
                "text": "Hardware Invoice"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "SLA (Thỏa thuận mức dịch vụ) quy định rõ chỉ tiêu thời gian phản hồi, thời gian khắc phục và tỷ lệ uptime cam kết với khách hàng."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=wR0jg0eQsZA",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i07_art1",
      "moduleId": "eng_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Cơ sở Dữ liệu, Các bước Xử lý & Thiết bị Lưu trữ (Databases, Processing & Storage)",
      "summary": "Video Lucid Software + Từ vựng về Database (RDBMS, NoSQL, SQL), quy trình xử lý dữ liệu ETL và giải pháp lưu trữ Cloud/On-premise.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để giải thích cấu trúc cơ sở dữ liệu, mô tả các bước xử lý dữ liệu và so sánh các phương án lưu trữ (On-premise vs. Cloud Storage) bằng tiếng Anh chuyên ngành?*\n\n## 1. Hiểu về Sản phẩm Cơ sở Dữ liệu (*Understanding Database Products*)\n\nTrong doanh nghiệp số, **Database** (*Cơ sở dữ liệu*) là kho lưu trữ thông tin có tổ chức giúp nhiều phòng ban truy xuất đồng thời, chính xác và an toàn. Khi trao đổi bằng tiếng Anh, cần nắm vững các thuật ngữ cốt lõi:\n\n| Thuật ngữ | Giải thích tiếng Anh & Tiếng Việt | Ví dụ câu chuyên ngành |\n| :--- | :--- | :--- |\n| **RDBMS / Relational Database** | Cơ sở dữ liệu quan hệ tổ chức dữ liệu theo bảng (*tables*), hàng (*records/rows*) và cột (*fields/columns*) — VD: MySQL, PostgreSQL | *\"Our e-commerce orders are stored in a **relational database** linked by unique customer IDs.\"* |\n| **SQL (*Structured Query Language*)** | Ngôn ngữ truy vấn có cấu trúc để lọc, nối bảng và tổng hợp dữ liệu | *\"Business analysts write **SQL queries** to extract weekly sales reports.\"* |\n| **Primary Key & Foreign Key** | Khóa chính (định danh duy nhất mỗi bản ghi) & Khóa ngoại (liên kết hai bảng) | *\"Every invoice record must contain a unique **primary key** to prevent duplication.\"* |\n| **NoSQL / Unstructured Data** | Dữ liệu phi cấu trúc (JSON, văn bản, ảnh, nhật ký hành vi) không ép theo bảng cứng | *\"Social media logs are captured as **unstructured data** in a **NoSQL** store.\"* |\n| **Data Warehouse vs. Data Lake** | *Data Warehouse*: kho dữ liệu đã làm sạch, có cấu trúc để làm báo cáo BI; *Data Lake*: hồ chứa dữ liệu thô đa định dạng quy mô lớn | *\"Finance pulls quarterly figures from the **data warehouse**.\"* |\n\n## 2. Mô tả Các bước Xử lý Dữ liệu (*Describing Data Processing Steps*) & Lưu trữ (*Storage*)\n\nQuy trình biến dữ liệu thô (*raw data*) thành thông tin có giá trị (*actionable insights*) thường được mô tả qua chu trình **6 bước** hoặc đường ống **ETL** (*Extract – Transform – Load*):\n1. **Data Collection / Ingestion (*Thu thập dữ liệu*):** Ghi nhận giao dịch từ website, máy POS, ứng dụng di động và khảo sát.\n2. **Data Cleaning / Scrubbing (*Làm sạch dữ liệu*):** Loại bỏ bản ghi trùng lặp (*remove duplicates*), sửa lỗi định dạng và xử lý ô bị thiếu (*handle missing values*).\n3. **Data Transformation & Integration (*Chuẩn hóa & Tích hợp*):** Đổi đơn vị tiền tệ, mã hóa danh mục và ghép dữ liệu từ nhiều nguồn (*merge datasets*).\n4. **Data Storage (*Lưu trữ*):** Lưu trên hệ thống **On-premise** (*máy chủ đặt tại công ty* — toàn quyền kiểm soát nhưng chi phí đầu tư ban đầu cao) hoặc **Cloud Storage** (*lưu trữ đám mây* như AWS, Google Cloud, Cloudflare R2 — linh hoạt mở rộng, trả theo dung lượng *pay-as-you-go*).\n5. **Data Retrieval & Analysis (*Truy xuất & Phân tích*):** Chạy truy vấn, xây dựng bảng điều khiển (*interactive dashboards*).\n6. **Data Archiving & Backup (*Lưu trữ dài hạn & Sao lưu*):** Tạo bản sao lưu định kỳ (*automated backups*) theo quy tắc **3-2-1** để phục hồi khi gặp sự cố (*disaster recovery*).\n\n> [!EXAMPLE] Tình huống mẫu 1 — Mô tả quy trình xử lý dữ liệu khách hàng cho đối tác kiểm toán\n> **Bối cảnh:** Bạn giải thích cách hệ thống tổng hợp dữ liệu bán hàng hằng đêm bằng tiếng Anh.\n> - **Diễn đạt chuẩn:** *\"Every midnight, our **ETL pipeline** automatically **extracts** raw transaction logs from the webstore and mobile app. Next, the data **is cleaned** to **remove duplicate entries** and standardize timestamps. Finally, the verified records **are loaded** into our **cloud data warehouse**, where department heads can access up-to-date dashboards by 7:00 AM.\"*\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Kỹ năng bảng tính & cơ sở dữ liệu công sở: [OpenStax — Workplace Software and Skills](https://openstax.org/details/books/workplace-software-skills).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=lgCNTuLBMK4",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i07_art2",
      "moduleId": "eng_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Phân tích Dữ liệu Kinh doanh & Ứng dụng Liên Phòng ban (Business Data Analytics)",
      "summary": "Video CareerFoundry + 4 loại hình phân tích dữ liệu (Descriptive, Diagnostic, Predictive, Prescriptive) và thảo luận ứng dụng dữ liệu trong các phòng ban.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để phân biệt bốn cấp độ phân tích dữ liệu kinh doanh (Business Data Analytics) và thảo luận cách các phòng ban sử dụng dữ liệu bằng tiếng Anh?*\n\n## 1. Bốn Loại hình Phân tích Dữ liệu Kinh doanh (*Types of Business Data Analytics*)\n\nKhi thuyết trình dự án dữ liệu bằng tiếng Anh, sinh viên cần phân biệt rõ 4 cấp độ phân tích từ cơ bản đến nâng cao:\n\n| Cấp độ phân tích | Câu hỏi cốt lõi | Ứng dụng thực tế trong doanh nghiệp |\n| :--- | :--- | :--- |\n| **1. Descriptive Analytics** (*Phân tích Mô tả*) | *What happened?* (Chuyện gì đã xảy ra?) | Báo cáo doanh thu tháng, biểu đồ lượt truy cập, tỷ lệ tồn kho trên dashboard |\n| **2. Diagnostic Analytics** (*Phân tích Chẩn đoán*) | *Why did it happen?* (Tại sao điều đó xảy ra?) | Phân tích nguyên nhân doanh số miền Bắc giảm 12% do hết hàng hoặc đối thủ giảm giá |\n| **3. Predictive Analytics** (*Phân tích Dự báo*) | *What is likely to happen?* (Điều gì có thể xảy ra tới đây?) | Mô hình dự báo nhu cầu mùa Tết, chấm điểm nguy cơ khách hàng rời bỏ (*churn prediction*) |\n| **4. Prescriptive Analytics** (*Phân tích Đề xuất / Tối ưu*) | *What should we do?* (Chúng ta nên làm gì tối ưu nhất?) | Hệ thống tự động gợi ý mức giá tối ưu (*dynamic pricing*) và lộ trình giao hàng tiết kiệm nhiên liệu nhất |\n\n## 2. Ứng dụng Dữ liệu trong các Phòng ban (*Using Data in Departments*)\n\nMột doanh nghiệp vận hành theo dữ liệu (*data-driven organization*) phá bỏ các \"ốc đảo dữ liệu\" (*data silos*) để mọi bộ phận cùng khai thác nguồn sự thật duy nhất (*single source of truth*):\n- **Marketing Department:** Phân khúc khách hàng (*customer segmentation*), đo hiệu quả chiến dịch (*campaign attribution*) và cá nhân hóa thông điệp.\n- **Finance & Accounting:** Dự báo dòng tiền (*cash flow forecasting*), phát hiện bất thường chi phí (*anomaly detection*) và tự động đối soát hóa đơn.\n- **Operations & Supply Chain:** Tối ưu mức tồn kho (*inventory optimization*), dự báo thời gian giao hàng và giảm tỷ lệ hàng lỗi.\n- **Human Resources (HR):** Theo dõi năng suất, phân tích nguyên nhân nghỉ việc (*employee attrition*) và hoạch định đào tạo.\n\n**Mẫu câu trình bày phát hiện từ dữ liệu (*Presenting Data Insights*):**\n- *\"As illustrated in the chart, there is a strong **positive correlation** between mobile load speed and checkout completion.\"*\n- *\"Our **diagnostic analysis** indicates that the Q2 revenue dip was primarily driven by stockouts in two flagship categories.\"*\n- *\"Based on these **predictive insights**, we recommend increasing safety stock by 15% ahead of the holiday season.\"*\n\n> [!EXAMPLE] Tình huống mẫu 2 — Thảo luận liên phòng ban về chia sẻ dữ liệu (Using Data in Departments)\n> **Marketing Lead:** *\"Our **descriptive dashboard** shows a 22% drop in repeat orders this month, but we don't know the root cause yet.\"*\n> **Data Analyst:** *\"I ran a **diagnostic query** combining CRM support tickets with warehouse logs. Customers who waited more than five days for delivery were three times more likely to stop ordering.\"*\n> **Operations Manager:** *\"That explains it! If we break down our **data silos** and share daily courier delay alerts with Customer Service, they can proactively message affected buyers before complaints arise.\"*\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Dữ liệu đang trở thành tài nguyên chiến lược trong chuyển đổi số quốc gia. Tại Việt Nam, **Nghị định số 13/2023/NĐ-CP của Chính phủ về Bảo vệ dữ liệu cá nhân** (có hiệu lực từ ngày 01/7/2023) đặt ra các nguyên tắc bắt buộc về sự đồng ý của chủ thể dữ liệu (*explicit consent*), giới hạn mục đích thu thập và trách nhiệm bảo vệ dữ liệu nhạy cảm. Khi làm việc với khách hàng quốc tế, việc hiểu và diễn đạt tuân thủ bảo vệ dữ liệu (*data privacy compliance*) bằng tiếng Anh là năng lực thiết yếu của nhân sự Kinh tế số.\n> Nguồn: Chính phủ Việt Nam (2023), Nghị định số 13/2023/NĐ-CP về Bảo vệ dữ liệu cá nhân.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Sinh viên hay nhầm **Descriptive Analytics** (chỉ mô tả *đã xảy ra điều gì*) với **Diagnostic Analytics** (đi sâu tìm *nguyên nhân tại sao xảy ra*), và nhầm **Predictive** (dự báo tương lai) với **Prescriptive** (đề xuất hành động tối ưu cụ thể). Ngoài ra, về ngữ pháp: **data** có thể dùng với động từ số ít trong tiếng Anh thương mại hiện đại (*\"The data shows...\"*), nhưng nhớ không bao giờ viết *\"datas\"* có chữ **s**!\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Kỹ năng trình bày báo cáo số liệu: [Business Communication for Success (UMN)](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i07_fc",
      "moduleId": "eng_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 7: Data Development (6 thẻ)",
      "summary": "Ôn nhanh RDBMS/SQL, ETL, Data Silos và 4 cấp độ Business Data Analytics.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "eng_fc7_1",
            "front": "ETL (Extract – Transform – Load)",
            "back": "Quy trình xử lý dữ liệu gồm 3 bước: Trích xuất dữ liệu thô từ nhiều nguồn (Extract), Làm sạch & chuẩn hóa (Transform), và Nạp vào kho dữ liệu (Load)."
          },
          {
            "id": "eng_fc7_2",
            "front": "Data Silos (Ốc đảo dữ liệu)",
            "back": "Tình trạng dữ liệu bị cô lập riêng rẽ ở từng phòng ban không chia sẻ với nhau, gây khó khăn cho phân tích tổng thể và ra quyết định."
          },
          {
            "id": "eng_fc7_3",
            "front": "Descriptive vs. Diagnostic Analytics",
            "back": "Descriptive: trả lời \"Chuyện gì đã xảy ra?\" (báo cáo, biểu đồ); Diagnostic: trả lời \"Tại sao xảy ra?\" (tìm nguyên nhân gốc rễ)."
          },
          {
            "id": "eng_fc7_4",
            "front": "Predictive vs. Prescriptive Analytics",
            "back": "Predictive: dự báo \"Điều gì sẽ xảy ra?\" (dự báo nhu cầu, churn); Prescriptive: đề xuất \"Nên làm gì tối ưu nhất?\" (định giá động, tối ưu lộ trình)."
          },
          {
            "id": "eng_fc7_5",
            "front": "On-premise vs. Cloud Storage",
            "back": "On-premise: lưu trữ trên máy chủ vật lý tại trụ sở doanh nghiệp; Cloud Storage: lưu trữ trên hạ tầng đám mây thuê ngoài, mở rộng linh hoạt theo nhu cầu."
          },
          {
            "id": "eng_fc7_6",
            "front": "Data Cleaning (Làm sạch dữ liệu)",
            "back": "Bước phát hiện và sửa lỗi dữ liệu thô: xóa bản ghi trùng lặp (duplicates), điền hoặc xử lý giá trị bị thiếu (missing values) và chuẩn hóa định dạng."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i07_quiz",
      "moduleId": "eng_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 7: Data Development (6 câu • 10 phút)",
      "summary": "Kiểm tra từ vựng cơ sở dữ liệu, quy trình xử lý ETL, lưu trữ và 4 cấp độ phân tích dữ liệu.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "eng_q7_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Trong quy trình xử lý dữ liệu \"ETL\", chữ cái \"T\" đại diện cho bước nào?",
            "options": [
              {
                "id": "a",
                "text": "Transform (Làm sạch, chuẩn hóa và chuyển đổi dữ liệu)"
              },
              {
                "id": "b",
                "text": "Track (Theo dõi bưu kiện)"
              },
              {
                "id": "c",
                "text": "Terminate (Chấm dứt hợp đồng)"
              },
              {
                "id": "d",
                "text": "Transfer (Chuyển khoản ngân hàng)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "ETL viết tắt của Extract (Trích xuất) – Transform (Chuyển đổi/làm sạch) – Load (Nạp vào kho lưu trữ)."
          },
          {
            "id": "eng_q7_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Tình trạng mỗi phòng ban lưu trữ dữ liệu khách hàng trên bảng tính riêng biệt và không đồng bộ với nhau được gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Data silos"
              },
              {
                "id": "b",
                "text": "Single source of truth"
              },
              {
                "id": "c",
                "text": "Cloud auto-scaling"
              },
              {
                "id": "d",
                "text": "Positive correlation"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Data silos (ốc đảo dữ liệu) mô tả dữ liệu bị chia cắt giữa các phòng ban, cản trở phối hợp và báo cáo nhất quán."
          },
          {
            "id": "eng_q7_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Một nhà phân tích dữ liệu điều tra lý do vì sao doanh thu quý II giảm mạnh ở nhóm khách hàng mới. Hoạt động này thuộc loại phân tích nào?",
            "options": [
              {
                "id": "a",
                "text": "Diagnostic Analytics (Phân tích chẩn đoán)"
              },
              {
                "id": "b",
                "text": "Prescriptive Analytics"
              },
              {
                "id": "c",
                "text": "Data Archiving"
              },
              {
                "id": "d",
                "text": "Hardware Procurement"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Diagnostic Analytics tập trung trả lời câu hỏi \"Why did it happen?\" — tìm nguyên nhân gốc rễ của sự biến động."
          },
          {
            "id": "eng_q7_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Chọn câu viết ĐÚNG ngữ pháp tiếng Anh chuyên ngành về dữ liệu:",
            "options": [
              {
                "id": "a",
                "text": "The cleaned data shows a clear seasonal increase in online orders."
              },
              {
                "id": "b",
                "text": "Our company collected many datas from customers last month."
              },
              {
                "id": "c",
                "text": "The datas is stored in an uncleaned relational keys."
              },
              {
                "id": "d",
                "text": "SQL are used to delivery physical parcels."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Không thêm \"s\" vào \"data\" (sai nếu viết \"datas\"); trong tiếng Anh kinh doanh hiện đại, \"The data shows...\" là chuẩn xác."
          },
          {
            "id": "eng_q7_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Một hãng giao hàng xây dựng hệ thống không chỉ dự báo tắc đường mà còn tự động đề xuất tuyến đường và khung giờ giao tối ưu cho tài xế. Đây là cấp độ phân tích nào?",
            "options": [
              {
                "id": "a",
                "text": "Prescriptive Analytics (Phân tích đề xuất tối ưu)"
              },
              {
                "id": "b",
                "text": "Descriptive Analytics"
              },
              {
                "id": "c",
                "text": "Manual data entry"
              },
              {
                "id": "d",
                "text": "Basic descriptive spreadsheet"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Prescriptive Analytics trả lời câu hỏi \"What should we do?\" bằng cách đề xuất phương án hành động tối ưu cụ thể."
          },
          {
            "id": "eng_q7_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Trong bảng dữ liệu khách hàng có hàng trăm dòng bị lặp tên và sai định dạng ngày tháng. Bước nào phải thực hiện TRƯỚC KHI chạy mô hình dự báo?",
            "options": [
              {
                "id": "a",
                "text": "Data cleaning to remove duplicates and standardize formats"
              },
              {
                "id": "b",
                "text": "Publishing raw spreadsheets directly to investors"
              },
              {
                "id": "c",
                "text": "Deleting the primary key column"
              },
              {
                "id": "d",
                "text": "Increasing ad spend immediately"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Làm sạch dữ liệu (data cleaning) để loại bỏ trùng lặp và chuẩn hóa định dạng là bước bắt buộc tránh nguyên lý \"Garbage In, Garbage Out\"."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=h1Eg7hnl60o",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i08_art1",
      "moduleId": "eng_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.1: Mô tả Lỗi Kỹ thuật, Biểu mẫu & Báo cáo Kinh doanh (Faults, Forms & Reports)",
      "summary": "Video Duarte Business English + Cách mô tả lỗi CNTT (Faults), điền biểu mẫu chuẩn và viết Báo cáo kinh doanh chuyên nghiệp bằng tiếng Anh.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để mô tả chính xác lỗi kỹ thuật CNTT (Faults), điền biểu mẫu hành chính số và viết một Báo cáo Kinh doanh (Business Report) mạch lạc bằng tiếng Anh?*\n\n## 1. Mô tả Lỗi Kỹ thuật CNTT (*Describing Technical Faults*)\n\nKhi hệ thống gặp trục trặc (*malfunction*), việc mô tả rõ triệu chứng (*symptoms*), mức độ ưu tiên (*severity*) và bước tái hiện lỗi (*steps to reproduce*) giúp đội kỹ thuật khắc phục nhanh gấp nhiều lần. Bộ động từ và danh từ chuyên dụng gồm:\n\n| Triệu chứng / Lỗi | Cách diễn đạt tiếng Anh chuẩn | Ngữ cảnh thường gặp |\n| :--- | :--- | :--- |\n| **Treo máy / Đơ ứng dụng** | *freeze / hang / become unresponsive* | *\"The checkout page **froze** right after I clicked Confirm.\"* |\n| **Sập đột ngột** | *crash / shut down unexpectedly* | *\"The accounting app **crashes** whenever we export a PDF.\"* |\n| **Lỗi phần mềm / Trục trặc nhỏ** | *software bug / technical glitch* | *\"A minor **glitch** prevented the discount code from applying.\"* |\n| **Mất kết nối / Hết thời gian chờ** | *connection timed out / dropped* | *\"The API request **timed out** during peak traffic.\"* |\n| **Lỗi thông báo / Không tương thích** | *error message / compatibility issue* | *\"Users on Safari see an **error message** when uploading forms.\"* |\n\n**Cấu trúc mô tả sự cố chuẩn IT Helpdesk (Past Continuous + Past Simple):**\n- *\"I **was exporting** the monthly sales sheet **when** the system suddenly **crashed** and displayed Error 504.\"*\n- *\"We have already tried **clearing the browser cache** and **restarting the device**, but the issue **persists**.\"*\n\n## 2. Điền Biểu mẫu & Cấu trúc Báo cáo Kinh doanh (*Filling Forms & Business Reports*)\n\nTrong môi trường doanh nghiệp số, nhân sự thường xuyên điền biểu mẫu điện tử (*e-forms*: *incident ticket, expense claim, purchase requisition, onboarding form*) với các trường thông tin quen thuộc: *Applicant/Requester, Department, Reference ID, Effective Date, Priority Level, Supporting Attachments, Authorized Signature*.\n\nMột **Báo cáo Kinh doanh (*Business Report*)** chuẩn quốc tế luôn tuân theo bố cục **5 phần rõ ràng**, văn phong khách quan (*objective tone*), dùng tiêu đề ngắn và gạch đầu dòng dễ quét mắt:\n1. **Title & Executive Summary (*Tiêu đề & Tóm tắt điều hành*):** Tóm gọn mục tiêu, phát hiện chính và kiến nghị chỉ trong 3–5 câu cho lãnh đạo bận rộn.\n2. **Introduction / Background (*Bối cảnh & Mục đích*):** *\"The purpose of this report is to evaluate...\"*\n3. **Findings / Data Analysis (*Kết quả & Số liệu*):** Trình bày sự thật khách quan kèm bảng/biểu đồ (*\"Data from Q2 reveals that...\"*).\n4. **Conclusions (*Kết luận*):** Tổng hợp nguyên nhân cốt lõi từ số liệu.\n5. **Recommendations (*Đề xuất hành động*):** Dùng cấu trúc rõ người – rõ việc – rõ hạn (*\"It is recommended that the IT team deploy a patch by June 15\"*).\n\n**Cụm từ nối chuyên nghiệp dùng trong Báo cáo Kinh doanh tiếng Anh:**\n- **Mở đầu mục đích:** *\"This report aims to examine...\"*, *\"Following our recent system audit, this document outlines...\"*\n- **Trình bày nguyên nhân & hệ quả:** *\"As a direct consequence of...\"*, *\"This recurring glitch resulted in a 14% drop in mobile checkout completion.\"*\n- **Đề xuất ưu tiên hành động:** *\"To prevent similar disruptions in Q4, we strongly advise implementing automated uptime alerts and conducting weekly load tests.\"*\n\n> [!EXAMPLE] Tình huống mẫu 1 — Báo cáo lỗi kỹ thuật chuẩn gửi bộ phận CNTT (Fault Report)\n> **Ticket Title:** Checkout Payment Button Unresponsive on Mobile Safari (High Priority)\n> - **Environment:** iOS 17, Safari browser, Production Storefront v3.4.\n> - **Description:** *\"At 09:15 AM today, multiple customers reported that the 'Pay Now' button **became unresponsive** after entering their shipping address. I reproduced the **glitch** on two test phones: the screen **froze** for 10 seconds before showing a **connection timeout error**.\"*\n> - **Business Impact:** *\"Approximately 35 mobile orders have been stalled in the past hour.\"*\n> - **Requested Action:** *\"Please treat this as a **high-priority fault** and advise on an estimated resolution time (ETA).\"*\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Chuẩn viết báo cáo & biểu mẫu doanh nghiệp: [Business Communication for Success (UMN)](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i08_art2",
      "moduleId": "eng_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.2: Công cụ Số Hữu ích, Thanh toán Trực tuyến & Giải quyết Sự cố Khách hàng",
      "summary": "Cách giới thiệu công cụ làm việc số (e-Tools), mô tả phương thức thanh toán trực tuyến (Online Payment) và xử lý sự cố thanh toán cho khách hàng.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để giới thiệu các công cụ số (e-Tools), giải thích quy trình thanh toán trực tuyến (Online Payment) và hướng dẫn khách hàng khắc phục sự cố giao dịch bằng tiếng Anh?*\n\n## 1. Sử dụng Công cụ Số Hữu ích (*Using Useful e-Tools*)\n\nNăng suất của doanh nghiệp kinh tế số phụ thuộc lớn vào khả năng phối hợp các công cụ cộng tác trực tuyến (*digital workplace e-tools*). Khi hướng dẫn đồng nghiệp hoặc đối tác bằng tiếng Anh, hãy dùng đúng tên nhóm công cụ và động từ thao tác:\n- **Cloud Collaboration & File Sharing (*Google Workspace, Microsoft 365*):** *co-edit documents in real time* (đồng chỉnh sửa thời gian thực), *grant view-only / editor permissions* (cấp quyền chỉ xem / chỉnh sửa), *track version history* (theo dõi lịch sử phiên bản).\n- **Project Management (*Trello, Asana, Jira, Notion*):** *assign tasks* (giao việc), *set milestones and deadlines* (đặt cột mốc & hạn chót), *monitor project progress* (theo dõi tiến độ).\n- **Video Conferencing (*Zoom, Google Meet, Microsoft Teams*):** *share your screen* (chia sẻ màn hình), *mute/unmute your microphone* (tắt/bật micro), *record the session* (ghi hình buổi họp) và *circulate meeting minutes* (gửi biên bản cuộc họp).\n\n## 2. Thanh toán Trực tuyến (*Online Payment*) & Giải quyết Sự cố Khách hàng (*Solving Customer Problems*)\n\nThanh toán số (*digital payment*) tại Việt Nam và quốc tế bao gồm: **Credit/Debit Cards**, **E-Wallets** (*ví điện tử*: MoMo, ZaloPay, Apple Pay), **QR Code Transfers** (*VietQR / Instant Bank Transfer*), **Direct Debit** (*ghi nợ tự động*) và **Buy Now, Pay Later (BNPL)**.\n\nKhi khách hàng gặp sự cố thanh toán (*payment failure / duplicate charge / pending transaction*), nhân viên hỗ trợ cần bình tĩnh hướng dẫn theo **3 bước rõ ràng**:\n1. **Verify Transaction Status (*Kiểm tra trạng thái giao dịch*):** *\"Could you please provide the **transaction reference ID**, the exact amount, and a screenshot of the **error message**?\"*\n2. **Explain Clearly (*Giải thích minh bạch nguyên nhân*):** *\"It appears the first attempt was **declined** due to a bank OTP timeout, while the temporary hold on your card is a **pending authorization**, not a completed charge.\"*\n3. **Guide & Reassure (*Hướng dẫn khắc phục & Trấn an*):** *\"The pending hold will automatically be **released** by your bank within 3 to 5 business days. In the meantime, you may retry using **QR bank transfer** or an **e-wallet** for instant confirmation.\"*\n\n> [!EXAMPLE] Tình huống mẫu 2 — Email xử lý sự cố khách hàng bị trừ tiền hai lần (Duplicate Charge)\n> **Subject:** Resolution for Duplicate Payment on Order #VN-9420\n>\n> *Dear Mr. Kenji,*\n> *Thank you for sending your bank statement screenshot so promptly. After checking our **payment gateway logs**, we confirmed that a temporary network **glitch** caused a **duplicate charge** of $85.00 on your credit card for **order #VN-9420**.*\n> *Please rest assured that your order is confirmed and scheduled for dispatch today. We have already initiated a **full refund** for the duplicate $85.00 transaction (Refund Reference: RF-77812). Depending on your issuing bank, the funds will appear back on your statement within **3 to 5 business days**.*\n> *We sincerely apologize for this inconvenience and remain at your disposal should you need any further assistance.*\n> *Best regards, Billing Support Team*\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Thanh toán không dùng tiền mặt tại Việt Nam bùng nổ mạnh mẽ trong những năm gần đây, đặc biệt qua phương thức quét mã **QR Code**. Theo số liệu tổng kết của **Ngân hàng Nhà nước Việt Nam (SBV, 2024)**, trong năm 2024 giao dịch thanh toán không dùng tiền mặt tăng hơn **56%** về số lượng, riêng giao dịch qua **kênh QR Code tăng trên 100%** so với cùng kỳ, đưa Việt Nam trở thành một trong những thị trường tăng trưởng thanh toán số nhanh nhất khu vực.\n> Nguồn: Ngân hàng Nhà nước Việt Nam (SBV, 2024), Báo cáo Tổng kết Hoạt động Thanh toán năm 2024.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Khi viết báo cáo hoặc email về sự cố thanh toán, sinh viên hay nhầm **pending authorization** (khoản tạm giữ chờ xác nhận của ngân hàng — chưa thực sự trừ tiền vào tài khoản người bán) với **completed charge** (đã hạch toán trừ tiền thành công). Ngoài ra, tránh viết thiếu chuyên nghiệp như *\"Your card didn't work\"*; hãy dùng câu trung tính lịch sự: *\"The payment **was declined** by the issuing bank\"* hoặc *\"We were unable to process the transaction\"*.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Công cụ phần mềm công sở & quy trình số: [OpenStax — Workplace Software and Skills](https://openstax.org/details/books/workplace-software-skills).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i08_fc",
      "moduleId": "eng_m08",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 8: Information Technology & Reports (6 thẻ)",
      "summary": "Ôn nhanh từ vựng mô tả lỗi IT, Executive Summary, e-Tools và xử lý sự cố thanh toán.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "eng_fc8_1",
            "front": "Glitch vs. Crash",
            "back": "Glitch: trục trặc kỹ thuật nhỏ, tạm thời (ví dụ nút bấm không ăn); Crash: ứng dụng hoặc hệ thống sập hoàn toàn, buộc phải khởi động lại."
          },
          {
            "id": "eng_fc8_2",
            "front": "The issue persists",
            "back": "Sự cố/lỗi vẫn tiếp tục xảy ra (dùng rất phổ biến trong email báo lỗi IT sau khi đã thử cách khắc phục cơ bản)."
          },
          {
            "id": "eng_fc8_3",
            "front": "Executive Summary (trong Business Report)",
            "back": "Phần tóm tắt ngắn gọn đặt đầu báo cáo kinh doanh, nêu bật mục tiêu, phát hiện chính và đề xuất hành động cho lãnh đạo."
          },
          {
            "id": "eng_fc8_4",
            "front": "Grant view-only / editor permissions",
            "back": "Cấp quyền chỉ xem hoặc quyền chỉnh sửa khi chia sẻ tài liệu cộng tác trực tuyến trên đám mây (Google Docs, OneDrive)."
          },
          {
            "id": "eng_fc8_5",
            "front": "Duplicate charge & Pending authorization",
            "back": "Duplicate charge: lỗi trừ tiền hai lần cho cùng một đơn hàng; Pending authorization: khoản tạm giữ chờ xác thực trên thẻ, chưa hạch toán cuối cùng."
          },
          {
            "id": "eng_fc8_6",
            "front": "Meeting minutes",
            "back": "Biên bản cuộc họp tóm tắt các quyết định đã thống nhất, người phụ trách và hạn hoàn thành (action items)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i08_quiz",
      "moduleId": "eng_m08",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 8: Information Technology & Business Reports (6 câu • 10 phút)",
      "summary": "Kiểm tra cách mô tả lỗi CNTT, cấu trúc báo cáo kinh doanh, e-Tools và thanh toán trực tuyến.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "eng_q8_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Trong cấu trúc một Báo cáo Kinh doanh (Business Report) chuẩn tiếng Anh, phần tóm tắt ngắn gọn mục tiêu, phát hiện chính và kiến nghị đặt ngay đầu báo cáo gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Executive Summary"
              },
              {
                "id": "b",
                "text": "Appendix"
              },
              {
                "id": "c",
                "text": "Wishlist"
              },
              {
                "id": "d",
                "text": "Bibliography"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Executive Summary giúp lãnh đạo nắm nhanh toàn bộ nội dung cốt lõi và kiến nghị trước khi đọc phần chi tiết."
          },
          {
            "id": "eng_q8_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Cụm từ tiếng Anh nào dùng để chỉ \"biên bản cuộc họp\" ghi nhận các quyết định và đầu việc cần thực hiện?",
            "options": [
              {
                "id": "a",
                "text": "Meeting minutes"
              },
              {
                "id": "b",
                "text": "Meeting hours"
              },
              {
                "id": "c",
                "text": "Meeting glitches"
              },
              {
                "id": "d",
                "text": "Meeting invoices"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Meeting minutes là thuật ngữ chuẩn chỉ biên bản ghi nhận nội dung, quyết định và phân công sau cuộc họp."
          },
          {
            "id": "eng_q8_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Chọn câu mô tả sự cố CNTT ĐÚNG ngữ pháp (kết hợp thì Quá khứ tiếp diễn và Quá khứ đơn):",
            "options": [
              {
                "id": "a",
                "text": "I was exporting the quarterly report when the software suddenly crashed."
              },
              {
                "id": "b",
                "text": "I exported the quarterly report when the software was suddenly crashing."
              },
              {
                "id": "c",
                "text": "I am exporting the report yesterday when the software crashes."
              },
              {
                "id": "d",
                "text": "The software was crash while I export the report."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hành động đang diễn ra dùng quá khứ tiếp diễn (was exporting), hành động xen ngang đột ngột dùng quá khứ đơn (crashed)."
          },
          {
            "id": "eng_q8_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Khi thẻ thanh toán của khách hàng không được ngân hàng chấp thuận tại bước checkout, cách diễn đạt tiếng Anh lịch sự và chuyên nghiệp nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "The payment was declined by your issuing bank; please check your card details or try an alternative method."
              },
              {
                "id": "b",
                "text": "Your card is broken and you have no money."
              },
              {
                "id": "c",
                "text": "Payment fail, do not buy here."
              },
              {
                "id": "d",
                "text": "Our website ate your money because of a virus."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dùng thể bị động trung tính \"was declined by your issuing bank\" kèm gợi ý giải pháp thể hiện tác phong hỗ trợ chuẩn mực."
          },
          {
            "id": "eng_q8_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Bạn đã thử xóa bộ nhớ đệm (clear cache) và khởi động lại trình duyệt nhưng lỗi màn hình thanh toán vẫn không hết. Câu nào nên ghi vào phiếu báo lỗi gửi IT?",
            "options": [
              {
                "id": "a",
                "text": "We have cleared the browser cache and restarted the device, but the timeout issue persists."
              },
              {
                "id": "b",
                "text": "Everything is fine now because we cleared the cache."
              },
              {
                "id": "c",
                "text": "We forgot what happened, please guess the bug."
              },
              {
                "id": "d",
                "text": "We deleted the whole database to fix the browser."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nêu rõ các bước đã tự kiểm tra (troubleshooting steps) và khẳng định \"the issue persists\" giúp đội IT không mất thời gian kiểm tra lại từ đầu."
          },
          {
            "id": "eng_q8_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Trong nhóm làm việc trực tuyến, bạn muốn chia sẻ file báo cáo trên Google Drive để khách hàng chỉ có thể đọc nhận xét chứ không sửa nhầm số liệu gốc. Bạn cần thao tác gì?",
            "options": [
              {
                "id": "a",
                "text": "Grant view-only or commenter permissions instead of editor permissions"
              },
              {
                "id": "b",
                "text": "Make the file public with full delete permissions for everyone on the Internet"
              },
              {
                "id": "c",
                "text": "Disable version history permanently"
              },
              {
                "id": "d",
                "text": "Email the raw database password to the client"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cấp quyền chỉ xem (view-only) hoặc nhận xét (commenter) bảo vệ toàn vẹn số liệu gốc trong khi vẫn thuận tiện cộng tác."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i08_assign",
      "moduleId": "eng_m08",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Làm việc nhóm (RUB011 — 20%): Bộ Hồ sơ Văn bản Tiếng Anh Kinh tế số",
      "summary": "Soạn thảo trọn bộ 3 văn bản tiếng Anh thương mại số (Chào hàng E-Commerce, Email giải quyết khiếu nại e-CRM và Báo cáo sự cố IT/Thanh toán).",
      "contentText": "> **Mức dùng AI: AI-1** — Sinh viên được dùng AI để gợi ý cấu trúc, kiểm tra ngữ pháp và sắc thái văn phong; toàn bộ nội dung tình huống, số liệu và lập luận phải do nhóm tự biên soạn, kiểm chứng và ghi mục **Khai báo sử dụng AI** cuối bài nộp. Mọi nguồn trích dẫn tuân thủ chuẩn **APA 7**.\n\n## Yêu cầu Bài tập Làm việc nhóm (Trọng số 20% — CLO1, CLO2, CLO3, CLO4, CLO5)\n\nNhóm (4–5 sinh viên) chọn một doanh nghiệp thương mại điện tử hoặc dịch vụ số tại Việt Nam đang mở rộng ra thị trường quốc tế và biên soạn **bằng tiếng Anh** bộ hồ sơ gồm **3 tài liệu chuẩn mực**:\n1. **E-Commerce Product & Security Brief (250–300 từ):** Mô tả mô hình TMĐT (B2C/B2B/D2C), tính năng nổi bật của website và các lớp bảo mật thanh toán (SSL, PCI-DSS, 3D Secure).\n2. **e-CRM Complaint Resolution Email (200–250 từ):** Viết email phản hồi một khiếu nại giao sai hàng hoặc lỗi trừ tiền hai lần (*duplicate charge*) áp dụng đầy đủ quy trình 5 bước và kỹ thuật *Positive Phrasing*.\n3. **IT Fault & Incident Business Report (250–300 từ):** Viết báo cáo ngắn gồm *Executive Summary, Description of Fault, Business Impact* và *Recommendations* cho một sự cố gián đoạn hệ thống thanh toán/mạng.\n\n*Nộp link Google Docs / Canva / PDF (chế độ Ai có đường dẫn đều xem được), kèm bảng phân công công việc và mục Khai báo AI ở cuối tài liệu.*",
      "config": {
        "maxPoints": 10,
        "submissionHint": "Dán link Google Docs / Canva / Google Drive (chế độ công khai xem)...",
        "rubric": [
          {
            "criterion": "Thái độ tham gia (RUB011 — Khơi gợi vấn đề, thảo luận, kỷ luật & CLO5)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Tham gia đầy đủ, chủ động dẫn dắt thảo luận nhóm, phân công minh bạch và hoàn thành đúng hạn."
          },
          {
            "criterion": "Kỹ năng thảo luận & Vận dụng cấu trúc tiếng Anh (RUB011 — CLO2, CLO3)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Phân tích, đánh giá tốt ngữ cảnh giao tiếp; dùng chính xác thuật ngữ chuyên ngành, ngữ pháp và văn phong trang trọng (Positive Phrasing)."
          },
          {
            "criterion": "Chất lượng đóng góp ý kiến & Tính thực tiễn hồ sơ (RUB011 — CLO1, CLO4)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Sáng tạo, phù hợp bối cảnh doanh nghiệp số; cả 3 văn bản đủ bố cục chuẩn, số liệu logic và có khai báo AI minh bạch."
          }
        ]
      },
      "estimatedMinutes": 60,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=JPIsQjHeqVo",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i09_art1",
      "moduleId": "eng_m09",
      "itemType": "ARTICLE",
      "title": "Bài 9.1: Mô tả Sự cố An ninh Mạng & Đề xuất Giải pháp (Security Problems & Solutions)",
      "summary": "Video ad4m Academy + Thuật ngữ đe dọa mạng (Phishing, Ransomware, DDoS, Data Breach), Bộ ba CIA Triad và cách đề xuất giải pháp bảo mật bằng tiếng Anh.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để gọi tên và mô tả chính xác các mối đe dọa an ninh mạng (Security Problems), đồng thời đề xuất giải pháp phòng vệ (Security Solutions) bằng tiếng Anh chuyên ngành?*\n\n## 1. Mô tả các Vấn đề & Mối đe dọa Bảo mật (*Describing Security Problems*)\n\nAn toàn thông tin (*Cyber Security*) bảo vệ tài sản số của doanh nghiệp dựa trên **Bộ ba CIA Triad**: **Confidentiality** (*Tính bảo mật — chỉ người có quyền mới được xem*), **Integrity** (*Tính toàn vẹn — dữ liệu không bị sửa đổi trái phép*) và **Availability** (*Tính sẵn sàng — hệ thống luôn hoạt động khi cần*).\n\nTrong môi trường doanh nghiệp số quốc tế, sinh viên cần nắm chắc sáu mối đe dọa phổ biến nhất:\n\n| Mối đe dọa | Bản chất kỹ thuật & Nghiệp vụ | Cách diễn đạt tiếng Anh chuẩn |\n| :--- | :--- | :--- |\n| **Phishing (*Lừa đảo giả mạo*)** | Email/tin nhắn giả danh ngân hàng hoặc lãnh đạo để đánh cắp mật khẩu, mã OTP | *\"An employee accidentally clicked a **phishing link** disguised as an urgent invoice.\"* |\n| **Ransomware (*Mã độc tống tiền*)** | Phần mềm độc hại mã hóa toàn bộ tệp dữ liệu và đòi tiền chuộc để giải mã | *\"The **ransomware attack** encrypted our file servers and halted order processing.\"* |\n| **Malware / Spyware / Trojan** | Phần mềm độc hại xâm nhập thiết bị để phá hoại hoặc theo dõi ngầm | *\"Downloading cracked software exposes corporate laptops to **malware infections**.\"* |\n| **DDoS (*Distributed Denial of Service*)** | Tấn công từ chối dịch vụ phân tán bằng hàng triệu yêu cầu giả làm sập website | *\"A massive **DDoS attack** overwhelmed our web servers during the product launch.\"* |\n| **Data Breach (*Rò rỉ dữ liệu*)** | Truy cập và đánh cắp trái phép cơ sở dữ liệu khách hàng hoặc bí mật kinh doanh | *\"A **data breach** can trigger heavy regulatory fines and severe reputational damage.\"* |\n| **Social Engineering (*Kỹ nghệ xã hội*)** | Thao túng tâm lý con người (sợ hãi, khẩn cấp) để vượt qua hàng rào kỹ thuật | *\"Regular training is the strongest defense against **social engineering** tactics.\"* |\n\n## 2. Đề xuất Giải pháp Bảo mật (*Raising Security Solutions*)\n\nTheo khung chuẩn quốc tế [NIST Cybersecurity Framework (CSF 2.0)](https://www.nist.gov/cyberframework), doanh nghiệp triển khai phòng thủ nhiều lớp (*defense in depth*). Khi đề xuất giải pháp trong cuộc họp tiếng Anh, kết hợp các biện pháp kỹ thuật và quản trị sau:\n- **Multi-Factor Authentication (MFA):** Yêu cầu xác thực từ hai yếu tố trở lên (mật khẩu + ứng dụng xác thực/sinh trắc học) cho mọi tài khoản doanh nghiệp.\n- **Firewall & Antivirus / Endpoint Protection (*Tường lửa & Bảo vệ thiết bị đầu cuối*):** Lọc lưu lượng độc hại và ngăn chặn mã độc chạy trên máy nhân viên.\n- **End-to-End Encryption (*Mã hóa đầu cuối*):** Bảo vệ dữ liệu khi lưu trữ (*data at rest*) và khi truyền tải (*data in transit*).\n- **Patch Management (*Quản lý bản vá lỗi*):** Cập nhật hệ điều hành và phần mềm định kỳ để đóng kín các lỗ hổng bảo mật (*close security vulnerabilities*).\n- **Least Privilege Access (*Nguyên tắc đặc quyền tối thiểu*):** Chỉ cấp cho nhân viên đúng quyền truy cập dữ liệu cần thiết cho công việc của họ.\n\n> [!EXAMPLE] Tình huống mẫu 1 — Thảo luận đề xuất nâng cấp giải pháp bảo mật sau thử nghiệm Phishing\n> **IT Security Officer:** *\"In last week's simulated **phishing test**, 18% of staff clicked the fake link and entered their login credentials.\"*\n> **Operations Director:** *\"That is a serious **vulnerability**. What **security solutions** should we implement immediately?\"*\n> **IT Security Officer:** *\"First, we should enforce **Multi-Factor Authentication (MFA)** across all corporate accounts so a stolen password alone cannot grant access. Second, we recommend deploying an **email security gateway** and scheduling quarterly **security awareness workshops** to counter **social engineering**.\"*\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Khung chuẩn An ninh mạng Hoa Kỳ: [NIST Cybersecurity Framework (CSF 2.0)](https://www.nist.gov/cyberframework).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=JajIG4buJRw",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i09_art2",
      "moduleId": "eng_m09",
      "itemType": "ARTICLE",
      "title": "Bài 9.2: Môi trường Làm việc An toàn & Báo cáo Sự cố Bảo mật (Safe Workplace & Incident Report)",
      "summary": "Video Learn Skills Daily + Nhận diện môi trường làm việc số an toàn và mẫu Báo cáo sự cố bảo mật (Security Incident Report) chuẩn tiếng Anh.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để xây dựng thói quen nhận diện môi trường làm việc an toàn (Safe Working Environment) và viết một Báo cáo Sự cố Bảo mật (Security Incident Report) kịp thời, chính xác bằng tiếng Anh?*\n\n## 1. Nhận diện Môi trường Làm việc An toàn (*Identifying a Safe Working Environment*)\n\nCon người thường là mắt xích dễ bị tấn công nhất trong an ninh mạng. Một **Safe Digital Working Environment** đòi hỏi mọi nhân sự (đặc biệt khi làm việc kết hợp *hybrid/remote work*) tuân thủ năm nguyên tắc vệ sinh số (*cyber hygiene*):\n\n1. **Strong Password Hygiene (*Quản lý mật khẩu mạnh*):** Sử dụng trình quản lý mật khẩu (*password manager*), không dùng lại một mật khẩu cho nhiều dịch vụ (*avoid password reuse*) và không ghi mật khẩu ra giấy dán màn hình.\n2. **Clean Desk & Lock Screen Policy (*Chính sách bàn làm việc sạch & Khóa màn hình*):** Luôn khóa máy tính (**Win+L** / **Ctrl+Cmd+Q**) mỗi khi rời bàn và không để lộ tài liệu mật hay thẻ khách hàng nơi công cộng.\n3. **Safe Remote Connectivity (*Kết nối từ xa an toàn*):** Tuyệt đối không truy cập hệ thống tài chính/CRM qua Wi-Fi công cộng không mã hóa nếu chưa bật **VPN** doanh nghiệp.\n4. **Verify Before You Trust (*Kiểm chứng trước khi tin cậy*):** Kiểm tra kỹ địa chỉ tên miền người gửi (*sender domain*), không cắm ổ USB không rõ nguồn gốc (*unknown removable media*) và xác nhận qua điện thoại với mọi yêu cầu chuyển khoản khẩn cấp.\n5. **Data Backup & Incident Readiness (*Sao lưu & Sẵn sàng ứng phó*):** Lưu tài liệu công việc lên đám mây được phê duyệt của công ty (*approved corporate cloud*) thay vì thiết bị cá nhân (*shadow IT*).\n\n## 2. Viết Báo cáo Sự cố Bảo mật (*Report a Security Incident*)\n\nKhi phát hiện dấu hiệu xâm nhập hoặc mất mát thiết bị, nhân viên phải lập **Security Incident Report** ngay lập tức (nguyên tắc *Report Early, Don't Hide*) theo cấu trúc **5W1H** (*Who, What, When, Where, Why/Impact, How contained*):\n- **Incident Summary (*Tóm tắt sự cố*):** Ngày giờ phát hiện, loại sự cố (*suspected phishing / lost laptop / unauthorized login*).\n- **Affected Systems & Data (*Hệ thống & Dữ liệu bị ảnh hưởng*):** Tài khoản, thiết bị hoặc tệp dữ liệu nào liên quan.\n- **Immediate Containment Actions (*Biện pháp khoanh vùng tức thời*):** *\"Immediately disconnected the laptop from Wi-Fi, revoked active sessions, and changed the account password.\"*\n- **Next Steps & Preventive Measures (*Bước tiếp theo & Phòng ngừa*):** Quét mã độc toàn diện, thông báo bộ phận pháp chế/bảo vệ dữ liệu nếu có dấu hiệu lộ dữ liệu khách hàng.\n\n> [!EXAMPLE] Tình huống mẫu 2 — Mẫu Báo cáo Sự cố Bảo mật chuẩn tiếng Anh (Security Incident Report)\n> **Subject:** URGENT — Security Incident Report #SEC-2026-04 (Suspected Phishing & Credential Exposure)\n> - **Reported By:** Tran Minh Khoa (Sales Executive) | **Time Detected:** 14:20 ICT, May 12.\n> - **Incident Description:** *\"At 14:15, I received an email claiming to be from our cloud payroll provider asking me to verify my account. After clicking the link and entering my password, I noticed the domain was misspelled and suspected a **phishing attack**.\"*\n> - **Immediate Containment:** *\"At 14:20, I immediately **disconnected from the corporate Wi-Fi**, **reset my password** from a clean device, and verified that **MFA** blocked an unauthorized login attempt from an unfamiliar IP address.\"*\n> - **Requested Follow-up:** *\"Requesting IT Security to **audit my email logs**, **scan my workstation for malware**, and **block the sender domain** across the company firewall.\"*\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> An toàn thông tin là điều kiện tiên quyết để phát triển kinh tế số bền vững tại Việt Nam. Bên cạnh **Luật An ninh mạng** và **Nghị định 13/2023/NĐ-CP** (yêu cầu doanh nghiệp thông báo vi phạm quy định bảo vệ dữ liệu cá nhân cho cơ quan chức năng trong vòng **72 giờ** kể từ khi xảy ra vi phạm), Cục An toàn thông tin (Bộ Thông tin và Truyền thông) thường xuyên cảnh báo tình trạng tấn công **phishing** và **ransomware** nhắm vào doanh nghiệp tài chính, chứng khoán và bán lẻ tại Việt Nam trong năm 2024.\n> Nguồn: Chính phủ Việt Nam (2023), Nghị định số 13/2023/NĐ-CP (Điều 23 về Thông báo vi phạm) & Cục An toàn thông tin (AIS, 2024).\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Sinh viên hay nhầm **Confidentiality** (chống lộ lọt dữ liệu cho người không có quyền) với **Integrity** (chống sửa đổi/làm sai lệch dữ liệu trái phép) và **Availability** (chống đánh sập làm gián đoạn truy cập, như tấn công **DDoS**). Khi gặp tấn công DDoS làm sập website bán hàng, chữ cái bị ảnh hưởng trực tiếp nhất trong bộ ba CIA Triad là **Availability**!\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Thực hành an toàn thông tin doanh nghiệp: [NIST Cybersecurity Framework (CSF 2.0)](https://www.nist.gov/cyberframework).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i09_fc",
      "moduleId": "eng_m09",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 9: Cyber Security (6 thẻ)",
      "summary": "Ôn nhanh CIA Triad, Phishing, Ransomware, DDoS, MFA và Least Privilege.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "eng_fc9_1",
            "front": "CIA Triad trong Cyber Security",
            "back": "Confidentiality (Bảo mật — chống lộ lọt), Integrity (Toàn vẹn — chống sửa đổi trái phép), Availability (Sẵn sàng — đảm bảo hệ thống hoạt động liên tục)."
          },
          {
            "id": "eng_fc9_2",
            "front": "Phishing vs. Ransomware",
            "back": "Phishing: lừa đảo giả mạo qua email/tin nhắn để đánh cắp mật khẩu/OTP; Ransomware: mã độc mã hóa dữ liệu nạn nhân và đòi tiền chuộc."
          },
          {
            "id": "eng_fc9_3",
            "front": "DDoS (Distributed Denial of Service)",
            "back": "Tấn công từ chối dịch vụ phân tán bằng lượng lớn yêu cầu giả làm quá tải và đánh sập website — xâm phạm trực tiếp tính Availability."
          },
          {
            "id": "eng_fc9_4",
            "front": "Multi-Factor Authentication (MFA)",
            "back": "Xác thực đa yếu tố yêu cầu từ hai bằng chứng trở lên (mật khẩu + mã OTP/sinh trắc học) để bảo vệ tài khoản ngay cả khi lộ mật khẩu."
          },
          {
            "id": "eng_fc9_5",
            "front": "Principle of Least Privilege",
            "back": "Nguyên tắc đặc quyền tối thiểu: chỉ cấp cho mỗi nhân viên đúng quyền truy cập dữ liệu cần thiết cho công việc nhằm hạn chế thiệt hại nếu tài khoản bị xâm nhập."
          },
          {
            "id": "eng_fc9_6",
            "front": "Containment (trong Incident Report)",
            "back": "Biện pháp khoanh vùng tức thời khi phát hiện sự cố bảo mật (ngắt mạng, đổi mật khẩu, thu hồi phiên đăng nhập) để ngăn sự cố lan rộng."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i09_quiz",
      "moduleId": "eng_m09",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 9: Cyber Security (6 câu • 10 phút)",
      "summary": "Kiểm tra từ vựng mối đe dọa mạng, giải pháp phòng vệ, vệ sinh số và báo cáo sự cố.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "eng_q9_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Loại mã độc mã hóa toàn bộ dữ liệu trên máy chủ doanh nghiệp và yêu cầu trả tiền chuộc để lấy khóa giải mã được gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Ransomware"
              },
              {
                "id": "b",
                "text": "Firewall"
              },
              {
                "id": "c",
                "text": "Encryption key"
              },
              {
                "id": "d",
                "text": "Bandwidth"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ransomware (ransom = tiền chuộc) là phần mềm độc hại khóa/mã hóa dữ liệu nạn nhân nhằm cưỡng đoạt tiền chuộc."
          },
          {
            "id": "eng_q9_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Trong bộ ba nguyên lý an toàn thông tin \"CIA Triad\", chữ cái \"I\" viết tắt của khái niệm nào?",
            "options": [
              {
                "id": "a",
                "text": "Integrity (Tính toàn vẹn của dữ liệu)"
              },
              {
                "id": "b",
                "text": "Internet"
              },
              {
                "id": "c",
                "text": "Invoice"
              },
              {
                "id": "d",
                "text": "Interface"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "CIA Triad gồm Confidentiality (Bảo mật), Integrity (Toàn vẹn) và Availability (Sẵn sàng)."
          },
          {
            "id": "eng_q9_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Một cuộc tấn công DDoS làm website thương mại điện tử bị quá tải và khách hàng không thể truy cập suốt 4 giờ đã xâm phạm trực tiếp trụ cột nào trong CIA Triad?",
            "options": [
              {
                "id": "a",
                "text": "Availability (Tính sẵn sàng)"
              },
              {
                "id": "b",
                "text": "Clean desk policy"
              },
              {
                "id": "c",
                "text": "Password manager"
              },
              {
                "id": "d",
                "text": "Social media engagement"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "DDoS làm gián đoạn khả năng truy cập hệ thống của người dùng hợp pháp, trực tiếp đánh vào tính Availability."
          },
          {
            "id": "eng_q9_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Vì sao việc bật \"Multi-Factor Authentication (MFA)\" được xem là giải pháp phòng vệ thiết yếu chống lại lừa đảo Phishing?",
            "options": [
              {
                "id": "a",
                "text": "Vì ngay cả khi kẻ tấn công đánh cắp được mật khẩu, chúng vẫn bị chặn nếu không có yếu tố xác thực thứ hai (OTP/ứng dụng)"
              },
              {
                "id": "b",
                "text": "Vì MFA giúp nhân viên không cần đặt mật khẩu nữa"
              },
              {
                "id": "c",
                "text": "Vì MFA làm tăng tốc độ đường truyền Internet lên gấp đôi"
              },
              {
                "id": "d",
                "text": "Vì MFA tự động xóa mọi email từ khách hàng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "MFA bổ sung lớp bảo vệ thứ hai độc lập với mật khẩu, giúp ngăn chặn đăng nhập trái phép khi mật khẩu bị lộ."
          },
          {
            "id": "eng_q9_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Một nhân viên kinh doanh vừa lỡ bấm vào đường link giả mạo và nhập mật khẩu công ty. Hành động khoanh vùng tức thời (Immediate Containment) nào đúng chuẩn nhất?",
            "options": [
              {
                "id": "a",
                "text": "Immediately disconnect from the network, reset the password from a clean device, and submit a Security Incident Report to IT"
              },
              {
                "id": "b",
                "text": "Hide the mistake and wait a week to see if anything happens"
              },
              {
                "id": "c",
                "text": "Forward the phishing link to all colleagues to ask their opinion"
              },
              {
                "id": "d",
                "text": "Keep using the same password on personal banking apps"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ngắt kết nối mạng để tránh mã độc lan rộng, đổi mật khẩu ngay trên thiết bị sạch và báo cáo sớm cho đội IT Security là quy trình ứng phó chuẩn."
          },
          {
            "id": "eng_q9_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Công ty áp dụng quy định chỉ cho thực tập sinh marketing xem báo cáo tổng hợp mà không cấp quyền tải danh sách số điện thoại toàn bộ khách hàng. Quy định này thể hiện nguyên tắc nào?",
            "options": [
              {
                "id": "a",
                "text": "Principle of Least Privilege (Nguyên tắc đặc quyền tối thiểu)"
              },
              {
                "id": "b",
                "text": "Shadow IT"
              },
              {
                "id": "c",
                "text": "Social engineering"
              },
              {
                "id": "d",
                "text": "Open public Wi-Fi access"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nguyên tắc đặc quyền tối thiểu chỉ cấp đúng quyền cần thiết cho từng vị trí công việc để giảm thiểu rủi ro lộ dữ liệu."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i09_assign",
      "moduleId": "eng_m09",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Thuyết trình Giữa kỳ (RUB018b — 20%): Dự án Chuyển đổi số & Bảo mật bằng Tiếng Anh",
      "summary": "Thuyết trình nhóm bằng tiếng Anh (8–10 phút) về chiến lược chuyển đổi số, phân tích dữ liệu và bảo mật cho một doanh nghiệp (Rubric 5 tiêu chí RUB018b).",
      "contentText": "> **Mức dùng AI: AI-1** — Nhóm được phép dùng AI hỗ trợ luyện phát âm, rà soát ngữ pháp slide và tinh chỉnh từ vựng chuyên ngành; kịch bản trình bày, số liệu dẫn chứng và phần hỏi đáp Q&A phải do các thành viên tự chuẩn bị và nắm vững. Mọi nguồn dẫn chiếu theo chuẩn **APA 7** kèm mục **Khai báo sử dụng AI** ở slide cuối.\n\n## Yêu cầu Thuyết trình Nhóm bằng Tiếng Anh (Trọng số 20% — CLO1, CLO2, CLO3, CLO4, CLO5)\n\nNhóm (4–5 sinh viên) xây dựng bộ slide và thuyết trình **bằng tiếng Anh (8–10 phút + 3 phút Q&A)** về chủ đề **\"Digital Transformation & Cyber Resilience Plan\"** cho một doanh nghiệp thực tế tại Việt Nam, gồm 4 phần bắt buộc:\n1. **Digital Context & Technology Stack (C1–C3):** Giới thiệu mô hình kinh tế số, ứng dụng AI/IoT và hạ tầng mạng/đám mây của doanh nghiệp.\n2. **E-Commerce, Digital Marketing & e-CRM (C4–C6):** Trình bày trải nghiệm khách hàng đa kênh, chỉ số đo lường hiệu suất (CTR, ROAS, NPS/FCR) và quy trình chăm sóc khách hàng số.\n3. **Data Analytics & Cyber Security (C7–C9):** Minh họa 1 biểu đồ số liệu (dùng ngôn ngữ mô tả xu hướng chuẩn), đề xuất ứng dụng phân tích dữ liệu và ít nhất 3 biện pháp bảo mật theo chuẩn NIST/CIA Triad.\n4. **Conclusion & Call-to-Action:** Tóm tắt kiến nghị và trả lời câu hỏi phản biện bằng tiếng Anh.\n\n*Nộp link Slide trình chiếu (Canva / Google Slides / PowerPoint) kèm link video thuyết trình nhóm (nếu học trực tuyến).*",
      "config": {
        "maxPoints": 10,
        "submissionHint": "Dán link Slide Canva / Google Slides và video thuyết trình (chế độ công khai xem)...",
        "rubric": [
          {
            "criterion": "Hình thức trình bày thuyết trình (RUB018b — Font, màu sắc, kết cấu logic, bảng biểu)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Font chữ và màu sắc sáng rõ; kết cấu nội dung logic; kết hợp hài hòa chữ, hình ảnh minh họa và bảng – biểu đồ hợp lý."
          },
          {
            "criterion": "Nội dung trình bày chuyên môn bằng tiếng Anh (RUB018b — CLO1, CLO2, CLO4)",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Thông tin, số liệu minh họa cập nhật; có nhận định riêng của nhóm; đề xuất kế hoạch số hóa & bảo mật khả thi, dùng chính xác thuật ngữ tiếng Anh Kinh tế số."
          },
          {
            "criterion": "Hỗ trợ kỹ thuật & Đa phương tiện (RUB018b — CLO3)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Phối hợp tốt và ấn tượng các công cụ hỗ trợ (PowerPoint/Canva, clip demo, mô hình, biểu đồ tương tác)."
          },
          {
            "criterion": "Kỹ năng thuyết trình tiếng Anh, tương tác & phối hợp nhóm (RUB018b — CLO3, CLO5)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Trình bày rõ ràng, mạch lạc, đúng trọng tâm; giao lưu tương tác tốt; lắng nghe và trả lời Q&A thấu đáo; phối hợp nhóm nhịp nhàng."
          },
          {
            "criterion": "Quản lý thời gian (RUB018b — CLO5)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Phân bổ thời lượng hợp lý cho từng thành viên và hoàn thành bài thuyết trình đúng thời gian quy định (8–10 phút)."
          }
        ]
      },
      "estimatedMinutes": 60,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_engdig_079774",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:00:00.000Z",
      "updatedAt": "2026-12-25T08:00:00.000Z",
      "id": "eng_i09_final",
      "moduleId": "eng_m09",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (15 câu bao phủ 9 Chương • 20 phút • 60%)",
      "summary": "Bài kiểm tra tổng hợp tính giờ bao phủ toàn bộ 9 Chương và 5 CLOs của học phần Tiếng Anh ngành Kinh tế số (079774).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "eng_qf_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "[C1] Thuật ngữ nào chỉ việc tái cấu trúc toàn diện mô hình kinh doanh, văn hóa vận hành và giá trị khách hàng dựa trên công nghệ số?",
            "options": [
              {
                "id": "a",
                "text": "Digital Transformation"
              },
              {
                "id": "b",
                "text": "Paper Digitization"
              },
              {
                "id": "c",
                "text": "Manual Filing"
              },
              {
                "id": "d",
                "text": "Brick-and-mortar retail"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Digital Transformation (Chuyển đổi số) là cấp độ cao nhất, thay đổi toàn diện mô hình tạo giá trị của doanh nghiệp."
          },
          {
            "id": "eng_qf_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "[C1] Hoàn thiện câu báo cáo tăng trưởng số liệu: \"Cashless payment transactions rose ___ 45% last year, reaching a record high.\"",
            "options": [
              {
                "id": "a",
                "text": "by"
              },
              {
                "id": "b",
                "text": "to"
              },
              {
                "id": "c",
                "text": "into"
              },
              {
                "id": "d",
                "text": "with"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dùng giới từ \"by\" trước tỷ lệ phần trăm biểu thị mức độ tăng thêm so với kỳ trước."
          },
          {
            "id": "eng_qf_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "[C2] Mô hình cung cấp phần mềm doanh nghiệp trên đám mây thu phí thuê bao định kỳ qua trình duyệt được viết tắt là gì?",
            "options": [
              {
                "id": "a",
                "text": "SaaS (Software as a Service)"
              },
              {
                "id": "b",
                "text": "COD (Cash on Delivery)"
              },
              {
                "id": "c",
                "text": "LAN (Local Area Network)"
              },
              {
                "id": "d",
                "text": "FAQ (Frequently Asked Questions)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "SaaS cung cấp ứng dụng phần mềm qua đám mây theo gói thuê bao định kỳ, không cần tự vận hành máy chủ cài đặt."
          },
          {
            "id": "eng_qf_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "[C2] Khi thảo luận về AI trong cuộc họp bằng tiếng Anh, câu nào thể hiện đúng lập luận cân bằng giữa cơ hội và rủi ro?",
            "options": [
              {
                "id": "a",
                "text": "While machine learning improves demand forecasting, companies must establish clear governance to prevent algorithmic bias."
              },
              {
                "id": "b",
                "text": "AIs give many informations so human oversight is completely unnecessary."
              },
              {
                "id": "c",
                "text": "IoT sensors only work when there is no Internet connection."
              },
              {
                "id": "d",
                "text": "Responsive design means deleting the mobile version of a website."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cấu trúc nhượng bộ \"While...\" kết hợp thuật ngữ chính xác (machine learning, demand forecasting, algorithmic bias) thể hiện tư duy phân tích cân bằng."
          },
          {
            "id": "eng_qf_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "[C3] Doanh nghiệp muốn cho phép đối tác cung ứng bên ngoài truy cập có phân quyền vào một phần hệ thống đặt hàng nội bộ. Mạng này gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Extranet"
              },
              {
                "id": "b",
                "text": "Local USB bus"
              },
              {
                "id": "c",
                "text": "Public anonymous forum"
              },
              {
                "id": "d",
                "text": "Offline archive"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Extranet là mạng nội bộ mở rộng có kiểm soát quyền truy cập cho nhà cung cấp, đại lý hoặc đối tác kinh doanh."
          },
          {
            "id": "eng_qf_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "[C3] Trong quy hoạch năng lực mạng (Network Capacity Planning), giải pháp nào giúp ngăn ngừa gián đoạn kinh doanh nếu tuyến cáp quang chính bị đứt?",
            "options": [
              {
                "id": "a",
                "text": "Implementing network redundancy and automatic failover to a backup line"
              },
              {
                "id": "b",
                "text": "Increasing network latency intentionally"
              },
              {
                "id": "c",
                "text": "Creating a bottleneck at the checkout server"
              },
              {
                "id": "d",
                "text": "Removing all routers from the office"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thiết lập đường truyền dự phòng (redundancy) và cơ chế chuyển đổi tự động (failover) giúp duy trì uptime khi tuyến chính gặp sự cố."
          },
          {
            "id": "eng_qf_7",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "[C4] Trong mô tả quy trình giao dịch TMĐT, cụm từ \"Once payment is authorized, the warehouse dispatches the parcel\" có nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Ngay khi thanh toán được xác thực, kho hàng tiến hành xuất gửi kiện hàng"
              },
              {
                "id": "b",
                "text": "Khách hàng phải hủy đơn trước khi kho đóng gói"
              },
              {
                "id": "c",
                "text": "Ngân hàng từ chối giao dịch nhưng kho vẫn giao hàng miễn phí"
              },
              {
                "id": "d",
                "text": "Trang web lưu giữ công khai mã CVV của khách hàng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "\"Be authorized\" nghĩa là được ngân hàng chấp thuận/xác thực thanh toán, và \"dispatch\" là xuất gửi hàng cho đơn vị vận chuyển."
          },
          {
            "id": "eng_qf_8",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "[C5] Một chiến dịch quảng cáo số đạt 50.000 lượt hiển thị (Impressions) và 1.500 lượt nhấp (Clicks). Tỷ lệ nhấp (CTR) cần báo cáo bằng tiếng Anh là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "3.0%"
              },
              {
                "id": "b",
                "text": "0.3%"
              },
              {
                "id": "c",
                "text": "30.0%"
              },
              {
                "id": "d",
                "text": "1.5%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "CTR = (1.500 / 50.000) × 100% = 3.0%."
          },
          {
            "id": "eng_qf_9",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "[C5] Điểm khác biệt giữa chiến dịch \"Paid Search (PPC)\" và \"SEO\" là gì?",
            "options": [
              {
                "id": "a",
                "text": "PPC trả phí theo từng lượt nhấp để hiển thị nhanh; SEO tối ưu nội dung và kỹ thuật để thu hút lưu lượng tự nhiên dài hạn"
              },
              {
                "id": "b",
                "text": "SEO luôn phải trả tiền cho mỗi lượt click giống PPC"
              },
              {
                "id": "c",
                "text": "PPC chỉ áp dụng cho biển quảng cáo ngoài trời"
              },
              {
                "id": "d",
                "text": "Hai khái niệm hoàn toàn giống nhau"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "PPC mua lưu lượng trả phí tức thời theo mỗi click, còn SEO xây dựng lưu lượng tự nhiên (organic traffic) bền vững."
          },
          {
            "id": "eng_qf_10",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "[C6] Một khách hàng bực bội gửi email phàn nàn đơn hàng giao trễ 3 ngày. Mở đầu email phản hồi nào thể hiện đúng chuẩn mực e-CRM chuyên nghiệp?",
            "options": [
              {
                "id": "a",
                "text": "Thank you for bringing this to our attention. Please accept our sincere apologies for the delay in delivering your order."
              },
              {
                "id": "b",
                "text": "We apologize you, but shipping delays are normal so please stop complaining."
              },
              {
                "id": "c",
                "text": "It is the courier company fault, please contact them yourself."
              },
              {
                "id": "d",
                "text": "No refunds will be given under any circumstances."
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ghi nhận phản hồi, xin lỗi chân thành đúng ngữ pháp và không đổ lỗi là nguyên tắc vàng trong chăm sóc khách hàng e-CRM."
          },
          {
            "id": "eng_qf_11",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "[C7] Ngôn ngữ tiêu chuẩn dùng để truy vấn, lọc và tổng hợp dữ liệu trong cơ sở dữ liệu quan hệ (RDBMS) là gì?",
            "options": [
              {
                "id": "a",
                "text": "SQL (Structured Query Language)"
              },
              {
                "id": "b",
                "text": "SLA (Service Level Agreement)"
              },
              {
                "id": "c",
                "text": "MFA (Multi-Factor Authentication)"
              },
              {
                "id": "d",
                "text": "ROPO"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "SQL là ngôn ngữ truy vấn tiêu chuẩn cho các hệ quản trị cơ sở dữ liệu quan hệ như MySQL, PostgreSQL, SQL Server."
          },
          {
            "id": "eng_qf_12",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "[C7] Bộ phận vận hành muốn dùng dữ liệu lịch sử để dự báo số lượng đơn hàng sẽ phát sinh vào tuần lễ Black Friday tới. Đây là loại hình phân tích nào?",
            "options": [
              {
                "id": "a",
                "text": "Predictive Analytics (Phân tích dự báo)"
              },
              {
                "id": "b",
                "text": "Data Silos"
              },
              {
                "id": "c",
                "text": "Hardware Crash"
              },
              {
                "id": "d",
                "text": "Descriptive Invoice Filing"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Predictive Analytics sử dụng dữ liệu quá khứ và mô hình thống kê/học máy để dự báo xu hướng hoặc sản lượng trong tương lai."
          },
          {
            "id": "eng_qf_13",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "[C8] Trong báo cáo sự cố IT gửi bộ phận kỹ thuật, thông tin nào giúp lập trình viên tìm và sửa lỗi nhanh nhất?",
            "options": [
              {
                "id": "a",
                "text": "Exact error message, device/browser environment, steps to reproduce, and business impact"
              },
              {
                "id": "b",
                "text": "Only writing \"The website is bad\" without screenshots"
              },
              {
                "id": "c",
                "text": "Waiting until the end of the quarter to mention the bug casually"
              },
              {
                "id": "d",
                "text": "Sharing the customer credit card CVV in a public chat"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cung cấp thông báo lỗi cụ thể, môi trường thiết bị, các bước tái hiện lỗi và mức độ ảnh hưởng giúp đội IT tái lập và xử lý nhanh."
          },
          {
            "id": "eng_qf_14",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "[C9] Hình thức tấn công giả mạo email ngân hàng hoặc quản lý cấp cao nhằm lừa nhân viên tiết lộ mật khẩu được gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Phishing"
              },
              {
                "id": "b",
                "text": "Cloud auto-scaling"
              },
              {
                "id": "c",
                "text": "Goodwill voucher"
              },
              {
                "id": "d",
                "text": "Omnichannel retail"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phishing là hình thức tấn công kỹ nghệ xã hội giả mạo nguồn tin cậy để đánh cắp thông tin đăng nhập hoặc tài chính."
          },
          {
            "id": "eng_qf_15",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "[C9] Theo quy trình ứng phó an ninh mạng và Nghị định 13/2023/NĐ-CP tại Việt Nam, thái độ chuyên nghiệp (CLO5) khi phát hiện nghi ngờ rò rỉ dữ liệu khách hàng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Contain the incident immediately, file a transparent Security Incident Report to IT/DPO, and follow legal notification timelines"
              },
              {
                "id": "b",
                "text": "Delete all server logs to conceal the breach from management"
              },
              {
                "id": "c",
                "text": "Ignore the alert because it happened outside office hours"
              },
              {
                "id": "d",
                "text": "Post the leaked customer list on social media for verification"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khoanh vùng sự cố tức thời, báo cáo minh bạch cho bộ phận bảo mật/bảo vệ dữ liệu và tuân thủ nghĩa vụ thông báo theo pháp luật là chuẩn mực đạo đức nghề nghiệp."
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 5
    }
  ],
  "announcements": [
    {
      "id": "eng_ann_01",
      "classId": "public_lms_engdig_079774",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Tiếng Anh ngành Kinh tế số (079774)",
      "content": "Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.2 (3 Tín chỉ • 9 Chương • Đề cương 079774), tích hợp 18 bài giảng chuyên sâu, 15 video YouTube tiếng Anh thương mại & công nghệ, 54 Flashcards, 69 câu Quiz tính giờ phân mức nhận thức và 2 bài tập Rubric (RUB011 & RUB018b) có quy định AI-1. Chúc bạn học tập hiệu quả!",
      "isPinned": true,
      "createdAt": "2026-12-25T08:00:00.000Z"
    }
  ]
}
ENGDIG_SEED_JSON;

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
