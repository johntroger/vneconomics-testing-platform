<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Cơ sở dữ liệu trong kinh tế (079767)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/databasesEconomicsLmsSeed.ts (7 modules, 30 published items).
 */

function ensureDatabasesEconomicsFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_dbecon_079767';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['dbe_i06_final']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'DBECON_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_dbecon_079767",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "079767",
    "title": "Cơ sở dữ liệu trong kinh tế (079767) — Khóa học Mở Miễn phí",
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 079767 • 3 Tín chỉ • 6 Chương + Thực hành). Trang bị nền tảng thiết kế và khai thác cơ sở dữ liệu quan hệ phục vụ tài chính, marketing và thương mại điện tử: Kiến trúc DBMS 3 mức, Mô hình ER, Đại số quan hệ, lập trình SQL (DDL/DML/JOIN/Subquery), Phụ thuộc hàm – Armstrong và Chuẩn hóa 1NF–BCNF trên MySQL/SQL Server.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "DBEC01",
    "coverTheme": "royal-violet",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "60 giờ có hướng dẫn (30g lý thuyết + 30g thực hành) + 90 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1): Phân tích được mô hình cơ sở dữ liệu và vai trò của dữ liệu trong các hoạt động kinh tế số như tài chính, marketing.",
        "CLO2 (S2): Phối hợp làm việc hiệu quả trong nhóm để thiết kế, xây dựng và triển khai cơ sở dữ liệu phục vụ các yêu cầu kinh doanh.",
        "CLO3 (S3): Ứng dụng thành thạo công cụ và phần mềm như MySQL hoặc SQL Server để tổ chức, truy vấn và xử lý dữ liệu kinh tế.",
        "CLO4 (S4): Giải quyết các vấn đề thực tiễn trong lưu trữ và khai thác dữ liệu bằng kỹ năng lập trình truy vấn SQL và thiết kế CSDL.",
        "CLO5 (A2): Thích ứng linh hoạt với môi trường số, tuân thủ đạo đức và bảo mật dữ liệu, có tinh thần học tập suốt đời và đổi mới."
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
          "week": "Tuần 1 (15g)",
          "topic": "Chương 1: Tổng quan về Cơ sở dữ liệu",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C1 (6 câu)"
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Mô hình Thực thể Kết hợp (ER Model)",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C2 (6 câu)"
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Mô hình Dữ liệu Quan hệ & Đại số Quan hệ",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C3 (6 câu)"
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Ngôn ngữ SQL (DDL, DML, DQL & Truy vấn lồng)",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Thuyết trình Giữa kỳ (20%) + Quiz C4"
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Ràng buộc Toàn vẹn & Phụ thuộc Hàm",
          "activity": "2 bài giảng + video + 6 Flashcards + Quiz C5 (6 câu)"
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 6: Chuẩn hóa Dữ liệu (1NF, 2NF, 3NF, BCNF)",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C6 (6 câu)"
        },
        {
          "week": "Tuần 7 (60g)",
          "topic": "Thực hành ngoài: Thiết kế & Triển khai CSDL trên MySQL/SQL Server",
          "activity": "Hoàn thiện Dự án & Tiểu luận cuối kỳ (50%) + Đề Ôn tập Tổng hợp (15 câu)"
        }
      ],
      "capstoneScenario": {
        "title": "Thiết kế & Triển khai Cơ sở dữ liệu Quan hệ cho Doanh nghiệp Thương mại Điện tử / Tài chính số",
        "description": "Xuyên suốt 7 tuần học, nhóm sinh viên chọn một bài toán nghiệp vụ kinh tế thực tế (quản lý bán hàng đa kênh, quản lý chuỗi cung ứng, chấm điểm tín dụng hoặc phân tích chiến dịch marketing). Nhóm thực hiện trọn chu trình kỹ thuật: Vẽ sơ đồ thực thể kết hợp (ERD) → Chuyển sang lược đồ quan hệ → Chuẩn hóa đạt 3NF/BCNF → Cài đặt bảng, khóa ngoại, ràng buộc toàn vẹn và viết tối thiểu 10 truy vấn SQL báo cáo kinh doanh chạy thực tế trên MySQL hoặc SQL Server.",
        "deliverables": [
          "Slide Thuyết trình Giữa kỳ (Rubric 5 tiêu chí — 20%): Phân tích nghiệp vụ, Sơ đồ ER, Lược đồ quan hệ và Demo truy vấn SQL cơ bản",
          "Tiểu luận Dự án Cơ sở dữ liệu cuối kỳ (Rubric 5 tiêu chí — 50%): Hồ sơ chuẩn hóa 3NF/BCNF, tệp script SQL đầy đủ (DDL + DML + 10 truy vấn phân tích) và cam kết bảo mật dữ liệu",
          "Đề Ôn tập Tổng hợp Cuối kỳ 15 câu bao phủ 6 Chương & 5 CLOs"
        ]
      },
      "resourcePortals": [
        {
          "name": "Database Design — 2nd Edition (Open Textbook Library)",
          "url": "https://open.umn.edu/opentextbooks/textbooks/database-design-2nd-edition",
          "category": "Giáo trình OER"
        },
        {
          "name": "MySQL 8.4 Official Reference Manual",
          "url": "https://dev.mysql.com/doc/refman/8.4/en/",
          "category": "Tài liệu DBMS"
        },
        {
          "name": "PostgreSQL Official SQL Tutorial",
          "url": "https://www.postgresql.org/docs/current/tutorial.html",
          "category": "Tài liệu DBMS"
        },
        {
          "name": "SQLBolt — Interactive SQL Lessons",
          "url": "https://sqlbolt.com/",
          "category": "Thực hành SQL"
        },
        {
          "name": "W3Schools SQL Reference & Try-It",
          "url": "https://www.w3schools.com/sql/",
          "category": "Thực hành SQL"
        },
        {
          "name": "SQLite Official Documentation",
          "url": "https://www.sqlite.org/docs.html",
          "category": "Tài liệu DBMS"
        }
      ]
    },
    "createdAt": "2026-12-25T08:15:00Z",
    "updatedAt": "2026-12-25T08:15:00Z"
  },
  "modules": [
    {
      "id": "dbe_m00",
      "classId": "public_lms_dbecon_079767",
      "title": "Tổng quan & Định hướng học tập (079767)",
      "description": "Lộ trình 7 tuần (150 giờ), giáo trình Mở Database Design 2e, tài liệu MySQL/SQLBolt và quy chế đánh giá 30–20–50.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z"
    },
    {
      "id": "dbe_m01",
      "classId": "public_lms_dbecon_079767",
      "title": "Chương 1: Tổng quan về Cơ sở dữ liệu",
      "description": "Tuần 1 • 15 giờ • CLO1, CLO2, CLO4, CLO5 • Định nghĩa CSDL, đối tượng sử dụng, DBMS, kiến trúc 3 mức và độc lập dữ liệu",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z"
    },
    {
      "id": "dbe_m02",
      "classId": "public_lms_dbecon_079767",
      "title": "Chương 2: Mô hình Thực thể Kết hợp (ER Model)",
      "description": "Tuần 2 • 15 giờ • CLO1–CLO5 • Mô hình dữ liệu cấp cao, thực thể, thuộc tính, mối kết hợp 1:1/1:N/M:N và khóa",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z"
    },
    {
      "id": "dbe_m03",
      "classId": "public_lms_dbecon_079767",
      "title": "Chương 3: Mô hình Dữ liệu Quan hệ & Đại số Quan hệ",
      "description": "Tuần 3 • 15 giờ • CLO1–CLO5 • Lược đồ quan hệ, chuyển đổi ER sang quan hệ và các phép toán đại số quan hệ",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z"
    },
    {
      "id": "dbe_m04",
      "classId": "public_lms_dbecon_079767",
      "title": "Chương 4: Ngôn ngữ SQL (DDL, DML, DQL & Truy vấn lồng)",
      "description": "Tuần 4 • 15 giờ • CLO1, CLO4, CLO5 • Tạo bảng, thao tác dữ liệu, SELECT/JOIN/GROUP BY, Subquery & Thuyết trình (20%)",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z"
    },
    {
      "id": "dbe_m05",
      "classId": "public_lms_dbecon_079767",
      "title": "Chương 5: Ràng buộc Toàn vẹn & Phụ thuộc Hàm",
      "description": "Tuần 5 • 15 giờ • CLO1, CLO2, CLO5 • Ràng buộc toàn vẹn, hệ tiên đề Armstrong, bao đóng tập thuộc tính, tìm khóa & phủ tối thiểu",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z"
    },
    {
      "id": "dbe_m06",
      "classId": "public_lms_dbecon_079767",
      "title": "Chương 6: Chuẩn hóa Dữ liệu (1NF–BCNF) & Thực hành MySQL/SQL Server",
      "description": "Tuần 6 & Tuần 7 (75g) • CLO1–CLO5 • Dạng chuẩn 1NF/2NF/3NF/BCNF, phân rã lược đồ, Tiểu luận Dự án (50%) & Đề Tổng hợp",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i00_guide",
      "moduleId": "dbe_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn lộ trình 7 tuần & Quy chế đánh giá 30–20–50 (Đề cương 079767)",
      "summary": "Mục tiêu 5 CLOs, lộ trình 6 chương lý thuyết + 60 giờ thực hành MySQL/SQL Server và cấu trúc học liệu chuẩn v2.2.",
      "contentText": "> *\"Dữ liệu là nền móng của mọi quyết định kinh tế chính xác — một cơ sở dữ liệu được thiết kế chuẩn hóa là tài sản cạnh tranh dài hạn của doanh nghiệp số.\"* — **Ban biên tập VNEconomics**\n\n## 1. Tổng quan Học phần Cơ sở dữ liệu trong kinh tế (079767)\n\nHọc phần **Cơ sở dữ liệu trong kinh tế** (*Databases in Economics* — **3 Tín chỉ • 150 giờ**: 30 giờ lý thuyết + 30 giờ thực hành có hướng dẫn + 90 giờ tự học) trang bị tư duy thiết kế dữ liệu hệ thống và kỹ năng lập trình truy vấn **SQL** phục vụ trực tiếp cho kế toán, tài chính, marketing và thương mại điện tử. Nội dung bám sát giáo trình **Phạm Minh Chuẩn & cs. (2024)**, **Abraham Silberschatz & cs. (2020)**, **Mark L. Gillenson (2012)** và nguồn mở quốc tế [Database Design — 2nd Edition](https://open.umn.edu/opentextbooks/textbooks/database-design-2nd-edition).\n\n| Tuần | Chương học | Trọng tâm năng lực (CLOs) | Sản phẩm thực hành |\n| :--- | :--- | :--- | :--- |\n| **Tuần 1 – 2** | Chương 1 – 2 | Kiến trúc DBMS 3 mức, Độc lập dữ liệu & Thiết kế Sơ đồ ER (CLO1, CLO2) | Sơ đồ ERD bài toán kinh doanh |\n| **Tuần 3 – 4** | Chương 3 – 4 | Chuyển ER → Quan hệ, Đại số quan hệ & Lập trình SQL (CLO3, CLO4) | Script DDL/DML + Thuyết trình 20% |\n| **Tuần 5 – 6** | Chương 5 – 6 | Ràng buộc toàn vẹn, Armstrong, Tìm khóa & Chuẩn hóa 1NF–BCNF (CLO1–CLO4) | Lược đồ chuẩn hóa 3NF/BCNF |\n| **Tuần 7 (60g)** | Thực hành ngoài | Triển khai CSDL hoàn chỉnh trên MySQL/SQL Server & Bảo mật (CLO2–CLO5) | Tiểu luận Dự án 50% + Đề Tổng hợp |\n\n## 2. Quy chế Đánh giá (QU_QC98_30-20-50_TL/BTL)\n\n- **Quá trình / Làm việc nhóm (30%):** Hoàn thành học liệu, Quiz chương và phối hợp nhóm thiết kế CSDL (Rubric 3 tiêu chí).\n- **Giữa kỳ / Thuyết trình (20%):** Trình bày thiết kế ER, lược đồ quan hệ và demo SQL tại Chương 4 (Rubric 5 tiêu chí).\n- **Cuối kỳ / Tiểu luận Dự án (50%):** Nộp hồ sơ chuẩn hóa 3NF/BCNF, mã nguồn SQL đầy đủ tại Chương 6 (Rubric 5 tiêu chí) và tự kiểm tra với Đề Tổng hợp 15 câu.\n\n> [!NOTE] Điều kiện cấp Chứng nhận hoàn thành (PDF + QR)\n> Hoàn thành tối thiểu **80%** học liệu và đạt điểm tổng kết từ **4.0/10** trở lên.",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://open.umn.edu/opentextbooks/textbooks/database-design-2nd-edition",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i00_otb",
      "moduleId": "dbe_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình Mở Quốc tế: Database Design — 2nd Edition (Open Textbook Library)",
      "summary": "Giáo trình mở (CC-BY) trình bày trực quan từ mô hình ER, chuyển đổi lược đồ quan hệ, phụ thuộc hàm đến chuẩn hóa và SQL.",
      "contentText": "Đọc miễn phí giáo trình [Database Design — 2nd Edition (UMN Open Textbook Library)](https://open.umn.edu/opentextbooks/textbooks/database-design-2nd-edition) để đối chiếu song song với 6 chương học phần 079767.",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://sqlbolt.com/",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i00_sqlbolt",
      "moduleId": "dbe_m00",
      "itemType": "DOCUMENT",
      "title": "Phòng thực hành SQL Tương tác miễn phí: SQLBolt & MySQL 8.4 Docs",
      "summary": "Luyện gõ câu lệnh SELECT, JOIN, GROUP BY và Subquery trực tiếp trên trình duyệt không cần cài đặt.",
      "contentText": "Thực hành gõ lệnh trực tiếp trên [SQLBolt](https://sqlbolt.com/), tra cứu cú pháp nhanh tại [W3Schools SQL](https://www.w3schools.com/sql/) và tài liệu chính thức [MySQL 8.4 Reference Manual](https://dev.mysql.com/doc/refman/8.4/en/).",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=wR0jg0eQsZA",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i01_art1",
      "moduleId": "dbe_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Định nghĩa Cơ sở dữ liệu, Đối tượng sử dụng & Hệ quản trị CSDL (DBMS)",
      "summary": "Video Lucid Software + Bản chất CSDL, vai trò trong kinh tế số, 4 nhóm đối tượng sử dụng và chức năng cốt lõi của DBMS.",
      "contentText": "> **Câu hỏi trọng tâm:** *Vì sao doanh nghiệp kinh tế số không thể quản lý hàng triệu giao dịch bằng các tệp Excel rời rạc mà bắt buộc phải vận hành trên Hệ quản trị Cơ sở dữ liệu (DBMS)?*\n\n## 1. Định nghĩa Cơ sở dữ liệu (*Database — CSDL*) & Vai trò trong Kinh tế số\n\n**Cơ sở dữ liệu (CSDL)** là một tập hợp có cấu trúc các dữ liệu có liên quan logic với nhau, được lưu trữ lâu dài trên thiết bị điện tử nhằm phục vụ đồng thời nhiều người dùng và nhiều ứng dụng nghiệp vụ khác nhau. Trong hoạt động kinh tế số, dữ liệu không còn nằm rải rác ở các tệp tin cá nhân (*file-based system*) vốn dễ gây **dư thừa dữ liệu** (*data redundancy*) và **mâu thuẫn dữ liệu** (*data inconsistency*).\n\nHãy hình dung một chuỗi bán lẻ có 3 bộ phận: Bán hàng, Kho vận và Kế toán. Nếu mỗi bộ phận giữ một tệp Excel riêng về danh sách sản phẩm, khi phòng Kinh doanh cập nhật giá bán mới mà phòng Kế toán quên sửa, hóa đơn xuất ra sẽ sai lệch doanh thu. **CSDL tập trung** giải quyết triệt để vấn đề này bằng cách lưu trữ một nguồn sự thật duy nhất (*single source of truth*), phục vụ mượt mà cho **tài chính** (đối soát giao dịch, chấm điểm tín dụng), **marketing** (phân khúc khách hàng, tính CLV) và **thương mại điện tử** (cập nhật tồn kho thời gian thực).\n\n## 2. Các Đối tượng Sử dụng Cơ sở dữ liệu (Mục 1.2)\n\nTrong một tổ chức kinh tế, hệ thống CSDL phục vụ bốn nhóm đối tượng với quyền hạn và nhiệm vụ khác nhau:\n\n| Nhóm đối tượng | Vai trò chính | Công cụ & Thao tác tiêu biểu |\n| :--- | :--- | :--- |\n| **1. Quản trị viên CSDL (DBA — Database Administrator)** | Cài đặt, phân quyền truy cập, sao lưu định kỳ, giám sát hiệu năng và bảo mật dữ liệu | Cấu hình MySQL/SQL Server, quản lý tài khoản người dùng, phục hồi sau sự cố |\n| **2. Người thiết kế CSDL (Database Designer)** | Khảo sát yêu cầu nghiệp vụ, xây dựng mô hình ER, chuẩn hóa bảng và quy định ràng buộc toàn vẹn | Vẽ ERD, chuẩn hóa 3NF/BCNF, thiết kế khóa chính/khóa ngoại |\n| **3. Chuyên viên phát triển & Phân tích dữ liệu (Developers / Analysts)** | Xây dựng ứng dụng kết nối CSDL và viết câu lệnh truy vấn SQL tạo báo cáo kinh doanh | Viết mã SQL, API thương mại điện tử, dashboard Power BI/Tableau |\n| **4. Người dùng cuối (End Users)** | Nhân viên thu ngân, kế toán, chăm sóc khách hàng hoặc người mua hàng tương tác qua giao diện ứng dụng | Nhập đơn hàng, tra cứu số dư tài khoản, xem lịch sử mua hàng mà không cần biết SQL |\n\n## 3. Hệ quản trị Cơ sở dữ liệu (*DBMS — Database Management System*)\n\n**DBMS** là phần mềm trung gian nằm giữa người dùng/ứng dụng và kho dữ liệu vật lý (ví dụ: **MySQL**, **Microsoft SQL Server**, **PostgreSQL**, **Oracle Database**, **SQLite**). Một DBMS hiện đại đảm nhiệm năm chức năng sống còn:\n1. **Định nghĩa dữ liệu (*DDL*):** Cho phép tạo lập cấu trúc bảng, kiểu dữ liệu và quy tắc ràng buộc.\n2. **Thao tác & Truy vấn (*DML/DQL*):** Thêm, sửa, xóa và truy xuất hàng triệu bản ghi trong mili-giây thông qua chỉ mục (*indexing*).\n3. **Kiểm soát đồng thời (*Concurrency Control*):** Đảm bảo hai khách hàng đặt mua chiếc điện thoại cuối cùng trong kho cùng một giây không làm tồn kho bị âm (đảm bảo tính chất **ACID**: *Atomicity, Consistency, Isolation, Durability*).\n4. **Bảo mật & Phân quyền (*Security & Authorization*):** Kiểm soát ai được xem, sửa hoặc xóa từng bảng dữ liệu nhạy cảm.\n5. **Sao lưu & Phục hồi (*Backup & Recovery*):** Đưa CSDL về trạng thái nhất quán nếu mất điện đột ngột hoặc hỏng ổ cứng.\n\n> [!EXAMPLE] Ví dụ thực tế 1 — Tính chất ACID trong giao dịch chuyển khoản ngân hàng\n> Giả sử khách hàng A (số dư 10.000.000đ) chuyển 3.000.000đ sang khách hàng B (số dư 2.000.000đ). Giao dịch gồm 2 bước: (1) Trừ 3.000.000đ ở tài khoản A còn 7.000.000đ; (2) Cộng 3.000.000đ vào tài khoản B thành 5.000.000đ.\n> - Nếu sau bước (1) máy chủ bị mất điện trước khi thực hiện bước (2), nhờ tính **Nguyên tử (Atomicity)** của DBMS, toàn bộ giao dịch sẽ bị hủy bỏ (*ROLLBACK*) và tài khoản A được hoàn lại đúng 10.000.000đ — không bao giờ xảy ra cảnh \"tiền biến mất giữa đường\".\n> - Tổng số dư trước và sau giao dịch luôn bảo toàn: $10.000.000 + 2.000.000 = 7.000.000 + 5.000.000 = 12.000.000\\text{đ}$ (**Consistency**).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Chương 1–3 về CSDL & DBMS: [Database Design — 2nd Edition (OTL)](https://open.umn.edu/opentextbooks/textbooks/database-design-2nd-edition).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=Rl-FHAI-HIY",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i01_art2",
      "moduleId": "dbe_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Kiến trúc 3 Mức Biểu diễn CSDL & Tính Độc lập Dữ liệu",
      "summary": "Video Tech Pro Mode + Kiến trúc ANSI-SPARC 3 mức (Ngoài, Khái niệm, Trong) và hai cấp độ Độc lập dữ liệu (Vật lý & Logic).",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào kiến trúc 3 mức biểu diễn (ANSI-SPARC) giúp doanh nghiệp nâng cấp ổ cứng hoặc bổ sung cột dữ liệu mới mà không làm hỏng hàng chục phần mềm kế toán, bán hàng đang chạy?*\n\n## 1. Các Mức Biểu diễn Cơ sở dữ liệu (*Three-Schema Architecture — ANSI-SPARC*)\n\nĐể tách biệt hoàn toàn cách người dùng nhìn dữ liệu khỏi cách máy tính lưu trữ các bit trên đĩa cứng, chuẩn quốc tế **ANSI-SPARC** chia CSDL thành **3 mức biểu diễn**:\n\n| Mức biểu diễn | Tên tiếng Anh | Đối tượng quan tâm | Nội dung mô tả |\n| :--- | :--- | :--- | :--- |\n| **1. Mức Ngoài (Mức Khung nhìn)** | *External Level (View Level)* | Người dùng cuối, các phòng ban | Mỗi nhóm chỉ thấy **khung nhìn (View)** phù hợp quyền hạn. VD: Nhân viên bán hàng chỉ thấy tên & số điện thoại khách, không thấy bảng lương nội bộ |\n| **2. Mức Khái niệm (Mức Logic)** | *Conceptual Level (Logical Level)* | Nhà thiết kế CSDL, DBA, Lập trình viên | Mô tả toàn bộ cấu trúc logic của CSDL: có những bảng nào, các cột, kiểu dữ liệu, khóa chính/ngoại và ràng buộc toàn vẹn |\n| **3. Mức Trong (Mức Vật lý)** | *Internal Level (Physical Level)* | Quản trị viên CSDL (DBA) & Hệ quản trị DBMS | Mô tả cách lưu trữ thực sự trên ổ cứng: cấu trúc tệp, chỉ mục B-Tree, phân vùng dữ liệu (*partitioning*), nén và mã hóa đĩa |\n\nNhờ tách biệt ba lớp này, một thay đổi ở lớp dưới được ánh xạ (*mapping*) tự động qua DBMS để không gây xáo trộn cho các lớp phía trên.\n\n## 2. Tính Độc lập CSDL và Chương trình (*Data Independence*)\n\n**Độc lập dữ liệu** là ưu điểm vượt trội nhất của DBMS so với lưu trữ tệp tin truyền thống. Ta phân biệt rạch ròi hai mức độ:\n\n1. **Độc lập dữ liệu vật lý (*Physical Data Independence*):** Khả năng thay đổi **lược đồ mức Trong** (ví dụ: di chuyển dữ liệu từ ổ HDD sang SSD, thay đổi cấu trúc chỉ mục B-Tree sang Hash, hoặc nén dữ liệu) **mà không phải sửa lược đồ mức Khái niệm hay mã nguồn phần mềm ứng dụng**. Mức độ này dễ đạt được nhất và hầu hết các DBMS hiện đại đều hỗ trợ trọn vẹn.\n2. **Độc lập dữ liệu logic (*Logical Data Independence*):** Khả năng thay đổi **lược đồ mức Khái niệm** (ví dụ: thêm cột `tax_code` vào bảng Khách hàng, hoặc tách một bảng lớn thành hai bảng chuẩn hóa hơn) **mà không phải viết lại các khung nhìn (View) mức Ngoài và ứng dụng đang vận hành**. Đây là mức khó đạt hơn vì ứng dụng thường phụ thuộc chặt vào cấu trúc cột; giải pháp chuẩn là cho ứng dụng truy xuất qua **View** hoặc lớp API trung gian.\n\n> [!EXAMPLE] Ví dụ thực tế 2 — Phân biệt Độc lập Vật lý và Độc lập Logic tại ngân hàng thương mại\n> - **Tình huống A (Độc lập vật lý):** Ngân hàng nâng cấp máy chủ CSDL giao dịch từ hệ thống ổ đĩa cứng cục bộ lên cụm lưu trữ SSD phân tán và tạo thêm chỉ mục (*index*) trên cột `so_tai_khoan` để tra cứu sao kê nhanh gấp 10 lần. Ứng dụng Mobile Banking của khách hàng vẫn hoạt động bình thường, không cần sửa một dòng code nào.\n> - **Tình huống B (Độc lập logic):** Ngân hàng bổ sung thêm cột `diem_tin_dung_esg` vào bảng `KHACH_HANG` để phục vụ phòng Thẩm định tín dụng. Nhờ phòng Chăm sóc khách hàng truy cập qua khung nhìn `VIEW_CSKH_KHACH_HANG` (chỉ hiển thị mã, họ tên, hạng thẻ), giao diện tổng đài viên hoàn toàn không bị lỗi khi bảng gốc thêm cột mới.\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Trong quá trình chuyển đổi số quốc gia, hạ tầng cơ sở dữ liệu dùng chung là trụ cột hàng đầu. Theo **Bộ Công an và Báo cáo Chuyển đổi số Quốc gia (2024)**, **Cơ sở dữ liệu quốc gia về dân cư** của Việt Nam đã kết nối, chia sẻ dữ liệu với **18 bộ, ngành**, **63 địa phương** và hàng chục tổ chức tín dụng, giúp xác thực định danh điện tử (VNeID), rút ngắn thời gian mở tài khoản ngân hàng (eKYC) từ vài ngày xuống chỉ còn vài phút.\n> Nguồn: Bộ Thông tin và Truyền thông & Bộ Công an (2024), Báo cáo Tổng kết Chuyển đổi số Quốc gia năm 2024.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Sinh viên thường nhầm **mức Khái niệm (Conceptual)** với **mức Ngoài (External)**. Hãy nhớ: cả hệ thống chỉ có **duy nhất 1 lược đồ mức Khái niệm** (bức tranh tổng thể toàn bộ các bảng) và **1 lược đồ mức Trong** (cách lưu vật lý), nhưng có thể có **rất nhiều lược đồ mức Ngoài (Views)** tùy theo từng nhóm người dùng (Kế toán, Kho, Marketing, Khách hàng).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Tài liệu chính thức về kiến trúc & vận hành: [MySQL 8.4 Reference Manual](https://dev.mysql.com/doc/refman/8.4/en/).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i01_fc",
      "moduleId": "dbe_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Tổng quan về CSDL & DBMS (6 thẻ)",
      "summary": "Ôn nhanh DBMS, ACID, kiến trúc 3 mức ANSI-SPARC và độc lập dữ liệu.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dbe_fc1_1",
            "front": "Dư thừa và mâu thuẫn dữ liệu (Redundancy & Inconsistency)",
            "back": "Nhược điểm của lưu tệp rời rạc (Excel): cùng một thông tin lưu lặp lại ở nhiều nơi dẫn đến khi cập nhật một nơi thì nơi khác bị sai lệch."
          },
          {
            "id": "dbe_fc1_2",
            "front": "DBMS (Hệ quản trị CSDL) là gì?",
            "back": "Phần mềm trung gian (MySQL, SQL Server, PostgreSQL) giúp định nghĩa, lưu trữ, truy vấn, bảo mật và kiểm soát truy cập đồng thời vào CSDL."
          },
          {
            "id": "dbe_fc1_3",
            "front": "4 tính chất ACID của giao dịch CSDL",
            "back": "Atomicity (Nguyên tử — làm hết hoặc hủy hết), Consistency (Nhất quán), Isolation (Cô lập giữa các giao dịch đồng thời), Durability (Bền vững sau khi commit)."
          },
          {
            "id": "dbe_fc1_4",
            "front": "3 mức biểu diễn trong kiến trúc ANSI-SPARC",
            "back": "1. Mức Ngoài (External/View — góc nhìn từng người dùng); 2. Mức Khái niệm (Conceptual — cấu trúc logic toàn CSDL); 3. Mức Trong (Internal — lưu trữ vật lý, chỉ mục)."
          },
          {
            "id": "dbe_fc1_5",
            "front": "Độc lập dữ liệu vật lý (Physical Data Independence)",
            "back": "Thay đổi cách lưu trữ vật lý (ổ cứng, chỉ mục B-Tree) ở mức Trong mà không cần sửa lược đồ mức Khái niệm hay ứng dụng."
          },
          {
            "id": "dbe_fc1_6",
            "front": "Độc lập dữ liệu logic (Logical Data Independence)",
            "back": "Thay đổi cấu trúc bảng ở mức Khái niệm (thêm cột, tách bảng) mà không làm hỏng các khung nhìn (View) mức Ngoài và ứng dụng."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i01_quiz",
      "moduleId": "dbe_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 1: Tổng quan về Cơ sở dữ liệu (6 câu • 10 phút)",
      "summary": "Kiểm tra kiến thức về DBMS, đối tượng sử dụng, kiến trúc 3 mức và tính độc lập dữ liệu.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "dbe_q1_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Trong các nhóm đối tượng sử dụng CSDL, ai là người chịu trách nhiệm phân quyền truy cập, sao lưu định kỳ và tối ưu hiệu năng máy chủ CSDL?",
            "options": [
              {
                "id": "a",
                "text": "Quản trị viên CSDL (DBA — Database Administrator)"
              },
              {
                "id": "b",
                "text": "Người dùng cuối (End User)"
              },
              {
                "id": "c",
                "text": "Nhân viên giao hàng"
              },
              {
                "id": "d",
                "text": "Khách hàng vãng lai"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "DBA quản lý vận hành hệ thống CSDL, gồm phân quyền bảo mật, sao lưu – phục hồi và giám sát hiệu năng."
          },
          {
            "id": "dbe_q1_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Trong kiến trúc 3 mức ANSI-SPARC, mức nào mô tả cách dữ liệu thực sự được tổ chức thành tệp tin, khối đĩa và chỉ mục trên ổ cứng?",
            "options": [
              {
                "id": "a",
                "text": "Mức Trong (Internal Level)"
              },
              {
                "id": "b",
                "text": "Mức Ngoài (External Level)"
              },
              {
                "id": "c",
                "text": "Mức Khái niệm (Conceptual Level)"
              },
              {
                "id": "d",
                "text": "Mức Giao diện người dùng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mức Trong (vật lý) mô tả cấu trúc lưu trữ thực tế, phân vùng và chỉ mục trên thiết bị lưu trữ."
          },
          {
            "id": "dbe_q1_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Phòng Marketing chỉ được phép xem tên và email khách hàng, còn phòng Kế toán xem được lịch sử hóa đơn và mã số thuế. Cơ chế nào trong kiến trúc 3 mức đáp ứng yêu cầu này?",
            "options": [
              {
                "id": "a",
                "text": "Tạo các khung nhìn (Views) khác nhau ở Mức Ngoài (External Level)"
              },
              {
                "id": "b",
                "text": "Tạo hai ổ cứng vật lý hoàn toàn tách biệt rồi gõ tay lại dữ liệu"
              },
              {
                "id": "c",
                "text": "Xóa bỏ lược đồ Mức Khái niệm"
              },
              {
                "id": "d",
                "text": "Tắt tính năng phân quyền của DBMS"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mức Ngoài cho phép xây dựng nhiều khung nhìn (View) tùy biến theo quyền hạn từng phòng ban trên cùng một CSDL thống nhất."
          },
          {
            "id": "dbe_q1_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Khi ngân hàng chuyển kho dữ liệu từ ổ cứng HDD sang SSD và đánh thêm chỉ mục để tăng tốc truy vấn mà phần mềm giao dịch không cần viết lại mã nguồn, đó là biểu hiện của tính chất nào?",
            "options": [
              {
                "id": "a",
                "text": "Độc lập dữ liệu vật lý (Physical Data Independence)"
              },
              {
                "id": "b",
                "text": "Dư thừa dữ liệu"
              },
              {
                "id": "c",
                "text": "Mâu thuẫn dữ liệu"
              },
              {
                "id": "d",
                "text": "Phụ thuộc hàm bắc cầu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thay đổi lưu trữ và chỉ mục ở mức vật lý mà không ảnh hưởng lược đồ khái niệm và ứng dụng là Độc lập dữ liệu vật lý."
          },
          {
            "id": "dbe_q1_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Trong lúc hệ thống thanh toán đang trừ tiền ví của người mua để cộng cho người bán thì máy chủ sập nguồn đột ngột. Tính chất nào của giao dịch ACID buộc DBMS phải hủy toàn bộ giao dịch dở dang để không thất thoát tiền?",
            "options": [
              {
                "id": "a",
                "text": "Atomicity (Tính nguyên tử — toàn bộ thành công hoặc cùng hủy bỏ)"
              },
              {
                "id": "b",
                "text": "Redundancy (Tính dư thừa)"
              },
              {
                "id": "c",
                "text": "External View (Khung nhìn ngoài)"
              },
              {
                "id": "d",
                "text": "Data Silo (Ốc đảo dữ liệu)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Atomicity đảm bảo giao dịch là đơn vị không thể chia cắt: nếu một bước thất bại, toàn bộ giao dịch được ROLLBACK về trạng thái ban đầu."
          },
          {
            "id": "dbe_q1_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Một doanh nghiệp bán lẻ đang quản lý đơn hàng bằng 5 tệp Excel riêng lẻ ở 5 chi nhánh nên thường xuyên bán trùng hàng đã hết kho. Lợi ích lớn nhất khi chuyển sang một DBMS tập trung là gì?",
            "options": [
              {
                "id": "a",
                "text": "Loại bỏ dư thừa/mâu thuẫn dữ liệu và kiểm soát truy cập đồng thời theo thời gian thực"
              },
              {
                "id": "b",
                "text": "Không cần sao lưu dữ liệu bao giờ nữa"
              },
              {
                "id": "c",
                "text": "Cho phép mọi nhân viên tự do xóa lịch sử hóa đơn"
              },
              {
                "id": "d",
                "text": "Biến dữ liệu thành văn bản không có cấu trúc"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "DBMS tập trung đảm bảo một nguồn sự thật duy nhất (giảm dư thừa/mâu thuẫn) và kiểm soát cập nhật tồn kho đồng thời chính xác."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=xsg9BDiwiJE",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i02_art1",
      "moduleId": "dbe_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Mô hình Dữ liệu Cấp cao, Thực thể & Phân loại Thuộc tính",
      "summary": "Video Lucid Software + Bản chất mô hình thực thể kết hợp (ER), phân biệt thực thể mạnh/yếu và 5 loại thuộc tính cốt lõi.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để chuyển hóa các yêu cầu kinh doanh bằng lời nói của doanh nghiệp thành các Thực thể (Entities) và Thuộc tính (Attributes) chuẩn xác trong Mô hình ER?*\n\n## 1. Mô hình Dữ liệu Cấp cao (*High-Level Conceptual Data Model*)\n\nTrước khi gõ bất kỳ dòng lệnh `CREATE TABLE` nào trên MySQL hay SQL Server, người thiết kế phải xây dựng **Mô hình dữ liệu khái niệm (cấp cao)** — tiêu biểu nhất là **Mô hình Thực thể – Kết hợp (*Entity–Relationship Model — ER Model*)** do Peter Chen đề xuất năm 1976. Mô hình ER đóng vai trò \"bản thiết kế kiến trúc\" giúp cả chuyên viên CNTT lẫn lãnh đạo kinh doanh (kế toán, marketing, bán hàng) cùng thống nhất cách hiểu về dữ liệu mà không bị rối bởi chi tiết kỹ thuật máy tính.\n\n## 2. Thực thể (*Entity*) và Tập thực thể (*Entity Set*)\n\n- **Thực thể (*Entity*):** Là một đối tượng cụ thể (như *khách hàng Nguyễn Văn An*, *sản phẩm iPhone 16*) hoặc khái niệm trừu tượng (*đơn hàng #DH001*, *chiến dịch quảng cáo Tết 2026*) tồn tại độc lập trong thế giới thực mà doanh nghiệp cần lưu trữ thông tin.\n- **Tập thực thể (*Entity Set*):** Tập hợp các thực thể cùng kiểu có chung bộ thuộc tính (ký hiệu bằng **hình chữ nhật** trong ký pháp Chen), ví dụ: `KHACH_HANG`, `SAN_PHAM`, `DON_HANG`, `NHAN_VIEN`.\n- **Thực thể mạnh (*Strong Entity*) vs. Thực thể yếu (*Weak Entity*):**\n  - *Thực thể mạnh* tự có khóa chính định danh độc lập (ví dụ: `NHAN_VIEN` có `MaNV`).\n  - *Thực thể yếu* (ký hiệu **hình chữ nhật viền đôi**) không đủ thuộc tính để tự định danh duy nhất mà phải phụ thuộc sự tồn tại vào một thực thể chủ (*identifying entity*) — ví dụ: `NGUOI_PHU_THUOC` của nhân viên (chỉ định danh được khi kết hợp `MaNV` + `HoTenNguoiPhuThuoc`), hoặc `CHI_TIET_HOA_DON` phụ thuộc vào `HOA_DON`.\n\n## 3. Phân loại Thuộc tính (*Attributes* — Mục 2.3)\n\nThuộc tính (ký hiệu **hình elip**) là các đặc trưng mô tả một tập thực thể. Khi khảo sát nghiệp vụ kinh tế, cần phân biệt đúng **5 cặp/loại thuộc tính** để thiết kế chuẩn ngay từ đầu:\n\n| Loại thuộc tính | Giải thích & Ký hiệu | Ví dụ trong CSDL Kinh tế |\n| :--- | :--- | :--- |\n| **Thuộc tính đơn (*Simple*) vs. Phức hợp (*Composite*)** | *Đơn* không tách nhỏ được nữa (`GioiTinh`, `DonGia`); *Phức hợp* gồm nhiều thành phần con | `DiaChi` = (`SoNha`, `PhuongXa`, `TinhThanh`); `HoTen` = (`Ho`, `TenDem`, `Ten`) |\n| **Thuộc tính đơn trị (*Single-valued*) vs. Đa trị (*Multi-valued*)** | *Đơn trị* chỉ nhận 1 giá trị duy nhất; *Đa trị* (elip **viền đôi**) có thể chứa nhiều giá trị cùng lúc | `NgaySinh` là đơn trị; `SoDienThoai` hoặc `ChungChiNgheNghiep` của nhân viên có thể đa trị |\n| **Thuộc tính lưu trữ (*Stored*) vs. Suy diễn (*Derived*)** | *Suy diễn* (elip **nét đứt**) tính được từ thuộc tính khác nên thường không cần lưu cứng tránh lệch số | `Tuoi` suy ra từ `NgaySinh`; `ThanhTien` suy ra từ `SoLuong * DonGia` |\n| **Thuộc tính khóa (*Key Attribute*)** | Giá trị duy nhất định danh từng thực thể (**gạch chân** tên thuộc tính) | `MaKH`, `MaSP`, `SoHoaDon`, `MaSoThue` |\n| **Giá trị NULL** | Thể hiện dữ liệu chưa có hoặc không áp dụng cho bản ghi đó | `NgayHuyDon` mang giá trị `NULL` đối với các đơn hàng đang giao thành công |\n\n> [!EXAMPLE] Ví dụ thực tế 1 — Xác định Thực thể & Thuộc tính cho Hệ thống Bán lẻ Đa kênh\n> Khi khảo sát một công ty bán lẻ điện máy, nhóm thiết kế xác định tập thực thể `KHACH_HANG` gồm:\n> - Thuộc tính khóa: **`MaKH`** (gạch chân — duy nhất cho mỗi khách).\n> - Thuộc tính phức hợp: `DiaChiGiaoHang` tách thành `SoNha`, `QuanHuyen`, `TinhThanh` để dễ lọc báo cáo doanh thu theo tỉnh/thành.\n> - Thuộc tính đa trị: `SoDienThoai` (một khách doanh nghiệp có thể dùng nhiều số liên hệ).\n> - Thuộc tính suy diễn: `TongChiTieuTichLuy` (tính tổng từ bảng đơn hàng đã hoàn tất, không nhập tay để tránh sai lệch khi khách hoàn hàng).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Chương 8 về Mô hình Thực thể – Kết hợp (ER): [Database Design — 2nd Edition (OTL)](https://open.umn.edu/opentextbooks/textbooks/database-design-2nd-edition).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=rorft23glC0",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i02_art2",
      "moduleId": "dbe_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Mối kết hợp (1:1, 1:N, M:N), Ràng buộc Tham gia & Khóa của Tập thực thể",
      "summary": "Video Neso Academy + Bậc mối kết hợp, bản số (Cardinality 1:1, 1:N, M:N), ràng buộc tham gia toàn phần/bộ phận và hệ thống khóa.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để xác định đúng bản số mối kết hợp (1:1, 1:N, M:N) và lựa chọn khóa chính tối ưu cho từng tập thực thể trong bài toán quản trị kinh tế?*\n\n## 1. Mối kết hợp (*Relationship*) và Tập mối kết hợp (Mục 2.4)\n\n**Mối kết hợp** (ký hiệu **hình thoi** trong ký pháp Chen, hoặc đường nối chân chim trong **Crow's Foot**) biểu diễn sự liên kết nghiệp vụ giữa các tập thực thể. Trong thực tế kinh tế, ta phân loại theo **bản số (*Cardinality Ratio*)**:\n\n| Bản số | Ký hiệu | Ý nghĩa nghiệp vụ | Ví dụ kinh tế điển hình |\n| :--- | :---: | :--- | :--- |\n| **Một – Một** | **1 : 1** | Một thực thể A chỉ gắn tối đa 1 thực thể B và ngược lại | Một `NHAN_VIEN` chỉ quản lý tối đa 1 `PHONG_BAN` (vai trò Trưởng phòng) và mỗi phòng chỉ có 1 Trưởng phòng |\n| **Một – Nhiều** | **1 : N** | Một thực thể A liên kết với nhiều thực thể B, nhưng mỗi B chỉ thuộc về 1 A | Một `KHACH_HANG` đặt nhiều `DON_HANG`, nhưng mỗi `DON_HANG` chỉ thuộc về 1 `KHACH_HANG` |\n| **Nhiều – Nhiều** | **M : N** | Nhiều thực thể A liên kết với nhiều thực thể B (thường có thuộc tính riêng trên mối kết hợp) | Một `DON_HANG` chứa nhiều `SAN_PHAM`, và một `SAN_PHAM` xuất hiện trong nhiều `DON_HANG` (kèm thuộc tính `SoLuong`, `GiaBanTaiThoiDiemMua`) |\n\nNgoài bản số, cần xác định **Ràng buộc tham gia (*Participation Constraint*)**:\n- **Tham gia toàn phần (*Total Participation* — nét đôi):** Mọi thực thể bắt buộc phải tham gia mối kết hợp (ví dụ: mọi `DON_HANG` đều bắt buộc phải thuộc về ít nhất một `KHACH_HANG`).\n- **Tham gia bộ phận (*Partial Participation* — nét đơn):** Có thể tồn tại thực thể chưa tham gia mối kết hợp (ví dụ: một `KHACH_HANG` mới đăng ký tài khoản có thể chưa đặt `DON_HANG` nào).\n\n## 2. Hệ thống Khóa của Tập thực thể (*Keys* — Mục 2.5)\n\nĐể phân biệt từng dòng dữ liệu và liên kết giữa các bảng, cần phân biệt rõ bốn khái niệm khóa:\n1. **Siêu khóa (*Superkey*):** Tập một hoặc nhiều thuộc tính xác định duy nhất một thực thể (ví dụ: `{MaKH}`, `{MaKH, HoTen}`, `{CCCD}`).\n2. **Khóa ứng viên (*Candidate Key*):** Siêu khóa **tối thiểu** — không thể bỏ bớt bất kỳ thuộc tính nào mà vẫn giữ tính duy nhất (ví dụ: `{MaKH}`, `{CCCD}`, `{Email}`).\n3. **Khóa chính (*Primary Key — PK*):** Một khóa ứng viên được người thiết kế chọn làm định danh chính thức. **Tiêu chuẩn chọn PK tốt:** ngắn gọn, ổn định (không đổi theo thời gian), không mang giá trị `NULL` (nên chọn mã tự sinh `MaKH` thay vì `Email` hay `SoDienThoai` vì khách có thể đổi số).\n4. **Khóa phức hợp (*Composite Key*):** Khóa chính gồm từ hai thuộc tính trở lên ghép lại (ví dụ: `(MaDonHang, MaSanPham)` trong chi tiết đơn hàng).\n\n> [!EXAMPLE] Ví dụ thực tế 2 — Thiết kế Sơ đồ ER hoàn chỉnh cho Sàn Thương mại Điện tử\n> Xét nghiệp vụ đặt hàng trực tuyến:\n> - **`KHACH_HANG` (1) — *Đặt* — (N) `DON_HANG`:** Tham gia bộ phận phía Khách hàng (khách mới chưa mua), tham gia toàn phần phía Đơn hàng (mọi đơn phải có chủ).\n> - **`DON_HANG` (M) — *Gồm* — (N) `SAN_PHAM`:** Mối kết hợp M:N mang hai thuộc tính riêng cực kỳ quan trọng là `SoLuong` và `DonGiaBan`. Tại sao phải lưu `DonGiaBan` ngay trên mối kết hợp thay vì chỉ lấy `GiaHienTai` từ bảng `SAN_PHAM`? Vì tháng sau giá sản phẩm có thể tăng, nhưng hóa đơn tháng trước bắt buộc giữ nguyên giá tại thời điểm khách đã chốt đơn!\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Trong hệ thống hóa đơn điện tử tại Việt Nam theo **Nghị định 123/2020/NĐ-CP** và **Thông tư 78/2021/TT-BTC** của Bộ Tài chính (triển khai bắt buộc trên toàn quốc từ ngày 01/7/2022), mỗi hóa đơn điện tử là một thực thể có khóa định danh duy nhất gồm `KyHieuHoaDon` + `SoHoaDon` + `MaSoThueNguoiBan`, liên kết chặt 1:N với danh sách chi tiết hàng hóa – thuế suất GTGT nhằm chống gian lận thuế và đồng bộ trực tiếp với Tổng cục Thuế.\n> Nguồn: Bộ Tài chính Việt Nam (2021), Thông tư số 78/2021/TT-BTC hướng dẫn thực hiện Nghị định 123/2020/NĐ-CP về hóa đơn, chứng từ.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Rất nhiều sinh viên đặt thuộc tính `SoLuongMua` vào bảng `SAN_PHAM` hoặc `DON_HANG` thay vì đặt lên **mối kết hợp M:N** giữa chúng. Nếu đặt vào `SAN_PHAM`, sản phẩm chỉ lưu được 1 con số duy nhất cho mọi đơn hàng; nếu đặt vào `DON_HANG`, không biết số lượng đó thuộc sản phẩm nào trong đơn có nhiều món! Luôn đặt thuộc tính mô tả tương tác vào đúng **mối kết hợp M:N**.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Hướng dẫn ký pháp ER và Crow's Foot: [Database Design — 2nd Edition (OTL)](https://open.umn.edu/opentextbooks/textbooks/database-design-2nd-edition).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i02_fc",
      "moduleId": "dbe_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Mô hình Thực thể Kết hợp ER (6 thẻ)",
      "summary": "Ôn nhanh thực thể yếu, thuộc tính đa trị/suy diễn, bản số 1:1/1:N/M:N và phân loại khóa.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dbe_fc2_1",
            "front": "Thực thể yếu (Weak Entity) là gì?",
            "back": "Tập thực thể không có đủ thuộc tính để tự tạo khóa chính độc lập mà phải phụ thuộc vào một thực thể mạnh (ký hiệu hình chữ nhật viền đôi)."
          },
          {
            "id": "dbe_fc2_2",
            "front": "Thuộc tính suy diễn (Derived Attribute)",
            "back": "Thuộc tính có thể tính toán từ thuộc tính lưu trữ khác (VD: Tuổi từ Ngày sinh, Thành tiền từ Số lượng × Đơn giá), ký hiệu elip nét đứt."
          },
          {
            "id": "dbe_fc2_3",
            "front": "Thuộc tính phức hợp (Composite) vs. Đa trị (Multi-valued)",
            "back": "Phức hợp: chia nhỏ được thành các thành phần con (Địa chỉ -> Số nhà, Quận, Tỉnh); Đa trị: một thực thể có thể có nhiều giá trị cùng lúc (nhiều SĐT)."
          },
          {
            "id": "dbe_fc2_4",
            "front": "Ràng buộc tham gia toàn phần (Total) vs. Bộ phận (Partial)",
            "back": "Toàn phần (nét đôi): mọi thực thể bắt buộc phải tham gia mối kết hợp; Bộ phận (nét đơn): có thể có thực thể không tham gia."
          },
          {
            "id": "dbe_fc2_5",
            "front": "Phân biệt Siêu khóa (Superkey) và Khóa ứng viên (Candidate Key)",
            "back": "Siêu khóa có thể chứa thêm thuộc tính thừa; Khóa ứng viên là siêu khóa tối thiểu (bỏ bất kỳ thuộc tính nào sẽ mất tính định danh duy nhất)."
          },
          {
            "id": "dbe_fc2_6",
            "front": "Tại sao lưu DonGiaBan trên mối kết hợp DON_HANG – SAN_PHAM?",
            "back": "Để bảo toàn chính xác mức giá tại thời điểm giao dịch lịch sử, không bị thay đổi sai lệch khi bảng SAN_PHAM cập nhật giá niêm yết mới."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i02_quiz",
      "moduleId": "dbe_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 2: Mô hình Thực thể Kết hợp (6 câu • 10 phút)",
      "summary": "Kiểm tra nhận diện thực thể, thuộc tính, bản số mối kết hợp và lựa chọn khóa chính.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "dbe_q2_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Trong sơ đồ ER theo ký pháp Chen, thuộc tính \"Tuổi\" được tính từ thuộc tính \"Ngày sinh\" thuộc loại thuộc tính nào?",
            "options": [
              {
                "id": "a",
                "text": "Thuộc tính suy diễn (Derived Attribute)"
              },
              {
                "id": "b",
                "text": "Thuộc tính khóa chính"
              },
              {
                "id": "c",
                "text": "Thuộc tính đa trị"
              },
              {
                "id": "d",
                "text": "Thực thể yếu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thuộc tính tính toán được từ dữ liệu sẵn có khác (như Tuổi từ Ngày sinh) là thuộc tính suy diễn (Derived Attribute)."
          },
          {
            "id": "dbe_q2_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Một sinh viên có thể đăng ký nhiều học phần, và một học phần có nhiều sinh viên đăng ký. Bản số mối kết hợp giữa SINH_VIEN và HOC_PHAN là gì?",
            "options": [
              {
                "id": "a",
                "text": "Nhiều – Nhiều (M : N)"
              },
              {
                "id": "b",
                "text": "Một – Một (1 : 1)"
              },
              {
                "id": "c",
                "text": "Một – Nhiều (1 : N)"
              },
              {
                "id": "d",
                "text": "Không có mối kết hợp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cả hai chiều đều liên kết với nhiều thực thể của tập còn lại nên đây là mối kết hợp Nhiều – Nhiều (M:N)."
          },
          {
            "id": "dbe_q2_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Trong tập thực thể KHACH_HANG(MaKH, CCCD, HoTen, Email), biết mỗi MaKH và mỗi CCCD đều là duy nhất. Tập thuộc tính {MaKH, HoTen} được gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Siêu khóa (Superkey), nhưng KHÔNG phải khóa ứng viên vì còn dư thuộc tính HoTen"
              },
              {
                "id": "b",
                "text": "Khóa ứng viên tối thiểu"
              },
              {
                "id": "c",
                "text": "Thuộc tính suy diễn"
              },
              {
                "id": "d",
                "text": "Khóa ngoại"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vì {MaKH} đã đủ xác định duy nhất khách hàng, thêm HoTen tạo thành một siêu khóa không tối thiểu nên không phải khóa ứng viên."
          },
          {
            "id": "dbe_q2_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Khi thiết kế tập thực thể NHAN_VIEN, vì sao nên chọn thuộc tính MaNV làm khóa chính thay vì dùng SoDienThoai?",
            "options": [
              {
                "id": "a",
                "text": "Vì MaNV ngắn gọn, ổn định bất biến và không bị NULL, còn số điện thoại có thể thay đổi hoặc có nhân viên dùng nhiều số"
              },
              {
                "id": "b",
                "text": "Vì DBMS không cho phép lưu số điện thoại trong bảng"
              },
              {
                "id": "c",
                "text": "Vì SoDienThoai là thuộc tính suy diễn"
              },
              {
                "id": "d",
                "text": "Vì khóa chính bắt buộc phải chứa họ và tên"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khóa chính tốt cần đảm bảo tính duy nhất, không NULL và bất biến suốt vòng đời thực thể."
          },
          {
            "id": "dbe_q2_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Trong hệ thống quản lý bán hàng, mối kết hợp M:N giữa HOA_DON và SAN_PHAM cần ghi nhận số lượng mua và giá bán tại thời điểm xuất hóa đơn. Hai thuộc tính này phải đặt ở đâu trong mô hình ER?",
            "options": [
              {
                "id": "a",
                "text": "Đặt trực tiếp trên mối kết hợp M:N giữa HOA_DON và SAN_PHAM"
              },
              {
                "id": "b",
                "text": "Đặt vào tập thực thể SAN_PHAM"
              },
              {
                "id": "c",
                "text": "Đặt vào tập thực thể KHACH_HANG"
              },
              {
                "id": "d",
                "text": "Không cần lưu vì có thể đoán lại vào cuối năm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Số lượng mua và đơn giá giao dịch phụ thuộc đồng thời vào cả mã hóa đơn lẫn mã sản phẩm nên phải gắn vào mối kết hợp M:N."
          },
          {
            "id": "dbe_q2_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Quy tắc nghiệp vụ nêu rõ: \"Mỗi tài khoản ngân hàng bắt buộc phải thuộc về đúng 1 khách hàng, nhưng một khách hàng mới đăng ký hồ sơ có thể chưa mở tài khoản nào.\" Ràng buộc tham gia của mối kết hợp này là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tham gia toàn phần phía TAI_KHOAN và tham gia bộ phận phía KHACH_HANG"
              },
              {
                "id": "b",
                "text": "Tham gia toàn phần ở cả hai phía"
              },
              {
                "id": "c",
                "text": "Tham gia bộ phận ở cả hai phía"
              },
              {
                "id": "d",
                "text": "Mối kết hợp M:N bắt buộc"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mọi tài khoản đều bắt buộc gắn với 1 khách (toàn phần), còn khách hàng có thể chưa có tài khoản nào (bộ phận)."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=Givp56x6vbg",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i03_art1",
      "moduleId": "dbe_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Mô hình Dữ liệu Quan hệ & Quy tắc Chuyển đổi ER sang Quan hệ",
      "summary": "Video Neso Academy + Cấu trúc quan hệ (bảng, bộ, thuộc tính, miền giá trị) và 6 quy tắc chuyển đổi chuẩn từ sơ đồ ER sang lược đồ quan hệ.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để chuyển đổi chính xác một sơ đồ ER (gồm thực thể mạnh/yếu, thuộc tính đa trị và mối kết hợp 1:1, 1:N, M:N) thành các bảng dữ liệu trong Mô hình Quan hệ mà không làm mất thông tin?*\n\n## 1. Mô hình Dữ liệu Quan hệ (*Relational Data Model* — Mục 3.1)\n\nĐược E. F. Codd giới thiệu năm 1970, **Mô hình dữ liệu quan hệ** biểu diễn toàn bộ dữ liệu dưới dạng các **quan hệ (bảng hai chiều — Relations)** gồm các hàng và cột chặt chẽ về mặt toán học:\n- **Lược đồ quan hệ (*Relation Schema*):** Viết dạng $R(A_1, A_2, \\dots, A_n)$, ví dụ `KHACH_HANG(MaKH, HoTen, Email, TinhThanh)`.\n- **Thuộc tính (*Attribute* / Cột):** Mỗi cột có một **miền giá trị (*Domain*)** xác định (kiểu số nguyên, chuỗi ký tự, ngày tháng).\n- **Bộ (*Tuple* / Hàng):** Một bản ghi cụ thể trong bảng; thứ tự các bộ không quan trọng và không có hai bộ nào giống hệt nhau hoàn toàn.\n- **Bậc (*Degree*):** Số lượng thuộc tính (cột) của quan hệ; **Lực lượng (*Cardinality*):** Số lượng bộ (dòng) hiện có trong bảng.\n- **Khóa ngoại (*Foreign Key — FK*):** Tập thuộc tính trong bảng con tham chiếu đến **Khóa chính (PK)** của bảng cha để duy trì **toàn vẹn tham chiếu** (*Referential Integrity*).\n\n## 2. Sáu Quy tắc Vàng Chuyển đổi Mô hình ER sang Mô hình Quan hệ (Mục 3.2)\n\n| Thành phần trong Sơ đồ ER | Quy tắc chuyển đổi sang Lược đồ Quan hệ |\n| :--- | :--- |\n| **1. Tập thực thể mạnh** | Tạo 1 bảng cùng tên, chứa tất cả thuộc tính đơn (thuộc tính phức hợp tách thành các cột thành phần), giữ nguyên khóa chính (PK) |\n| **2. Tập thực thể yếu** | Tạo 1 bảng gồm các thuộc tính của thực thể yếu + **khóa chính của thực thể chủ** làm khóa ngoại; PK mới là tổ hợp *(PK thực thể chủ + khóa bộ phận)* |\n| **3. Mối kết hợp 1 : N** | **Không tạo bảng mới.** Đem khóa chính của bảng phía **1** sang làm **Khóa ngoại (FK)** ở bảng phía **N** (kèm thuộc tính của mối kết hợp nếu có) |\n| **4. Mối kết hợp 1 : 1** | Đem PK của một bảng sang làm FK (kèm ràng buộc `UNIQUE`) ở bảng phía tham gia toàn phần để tránh nhiều giá trị `NULL` |\n| **5. Mối kết hợp M : N** | **Bắt buộc tạo 1 bảng trung gian mới** chứa khóa chính của cả hai bảng (vừa làm FK vừa ghép thành **Khóa chính phức hợp**) + các thuộc tính riêng của mối kết hợp |\n| **6. Thuộc tính đa trị** | **Tạo 1 bảng riêng** gồm *(PK của thực thể chủ + giá trị thuộc tính đa trị)* ghép thành khóa chính phức hợp |\n\n> [!EXAMPLE] Ví dụ thực tế 1 — Chuyển đổi ER Quản lý Đơn hàng sang 4 Bảng Quan hệ\n> Từ sơ đồ ER gồm `KHACH_HANG`, `DON_HANG`, `SAN_PHAM` (trong đó `KHACH_HANG` 1:N `DON_HANG`, `DON_HANG` M:N `SAN_PHAM` có `SoLuong, DonGiaBan`, và `KHACH_HANG` có thuộc tính đa trị `SoDienThoai`):\n> 1. `KHACH_HANG(` **`MaKH`** `, HoTen, Email, TinhThanh)`\n> 2. `KHACH_HANG_SDT(` **`MaKH, SoDienThoai`** `)` — *FK `MaKH` tham chiếu `KHACH_HANG`* (xử lý thuộc tính đa trị).\n> 3. `DON_HANG(` **`MaDH`** `, NgayDat, TrangThai, MaKH)` — *FK `MaKH` mang từ phía 1 sang phía N*.\n> 4. `SAN_PHAM(` **`MaSP`** `, TenSP, GiaNiemYet, TonKho)`\n> 5. `CHI_TIET_DON_HANG(` **`MaDH, MaSP`** `, SoLuong, DonGiaBan)` — *Bảng trung gian tách mối kết hợp M:N*.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Quy trình ánh xạ ER sang bảng quan hệ: [Database Design — 2nd Edition (OTL)](https://open.umn.edu/opentextbooks/textbooks/database-design-2nd-edition).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=hIh5-Y1QwFw",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i03_art2",
      "moduleId": "dbe_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Đại số Quan hệ & Các Phép toán Truy vấn Nền tảng",
      "summary": "Video TutorialsPoint + Hệ thống phép toán Đại số quan hệ (Chọn σ, Chiếu π, Kết nối ⋈, Hợp/Giao/Hiệu/Chia) và quy đổi sang tư duy SQL.",
      "contentText": "> **Câu hỏi trọng tâm:** *Đại số quan hệ (Relational Algebra) vận hành như thế nào phía sau mỗi câu lệnh SQL và làm sao viết đúng biểu thức Chọn ($\\sigma$), Chiếu ($\\pi$), Kết nối ($\\bowtie$) cho bài toán kinh tế?*\n\n## 1. Đại số Quan hệ (*Relational Algebra* — Mục 3.3 & 3.4)\n\n**Đại số quan hệ** là ngôn ngữ truy vấn **thủ tục** (chỉ rõ trình tự các bước xử lý) dựa trên lý thuyết tập hợp. Đầu vào là một hoặc hai quan hệ, đầu ra **luôn là một quan hệ mới**, nhờ đó ta có thể lồng ghép nhiều phép toán liên tiếp nhau — chính là nền tảng toán học của trình tối ưu hóa truy vấn (*Query Optimizer*) trong MySQL và SQL Server.\n\n| Phép toán | Ký hiệu | Chức năng cốt lõi | Tương đương trong SQL |\n| :--- | :---: | :--- | :--- |\n| **Phép Chọn (*Selection*)** | $\\sigma_{\\text{điều kiện}}(R)$ | Lọc **theo hàng** thỏa mãn điều kiện logic | `WHERE` |\n| **Phép Chiếu (*Projection*)** | $\\pi_{\\text{ds_cột}}(R)$ | Lọc **theo cột** và tự động loại bỏ dòng trùng lặp | `SELECT DISTINCT` |\n| **Tích Đề-các (*Cartesian Product*)** | $R \\times S$ | Ghép mọi bộ của $R$ với mọi bộ của $S$ ($|R| \\times |S|$ dòng) | `CROSS JOIN` |\n| **Phép Kết nối (*Join*)** | $R \\bowtie_{\\theta} S$ | Kết hợp hai bảng theo điều kiện khớp khóa (chọn sau tích Đề-các) | `INNER JOIN ... ON` |\n| **Hợp / Giao / Hiệu** | $R \\cup S,\\ R \\cap S,\\ R - S$ | Thao tác tập hợp trên hai quan hệ **khả hợp** (cùng số cột & miền giá trị) | `UNION / INTERSECT / EXCEPT` |\n| **Phép Chia (*Division*)** | $R \\div S$ | Tìm các thực thể liên kết với **tất cả** phần tử trong tập $S$ | Truy vấn kiểm tra \"tất cả\" (`NOT EXISTS`) |\n\n## 2. Chiến lược Tối ưu Biểu thức Đại số Quan hệ & Phép Đổi tên ($\\rho$)\n\nNgoài 6 phép toán cốt lõi ở trên, Đại số quan hệ còn sử dụng **Phép Đổi tên ($\\rho_{S(B_1,\\dots,B_n)}(R)$)** khi cần tự kết nối một bảng với chính nó (ví dụ: tìm nhân viên có mức lương cao hơn quản lý trực tiếp trong cùng bảng `NHAN_VIEN`) và **Phép Kết nối Ngoài (*Outer Join* — $\\text{⟕}, \\text{⟖}, \\text{⟗}$)** để giữ lại các dòng không khớp thay vì bỏ qua như Kết nối trong (*Inner Join*).\n\nMột nguyên tắc cực kỳ quan trọng giúp CSDL chạy nhanh hơn hàng trăm lần là **Đẩy phép Chọn ($\\sigma$) và Phép Chiếu ($\\pi$) vào làm trước Phép Kết nối ($\\bowtie$)**. Nếu bảng `DON_HANG` có 1.000.000 dòng nhưng ta chỉ cần đơn hàng của tháng 12 (50.000 dòng), lọc $\\sigma_{\\text{Thang}=12}(\\text{DON\\_HANG})$ trước rồi mới kết nối với `KHACH_HANG` sẽ giảm 95% chi phí bộ nhớ so với kết nối toàn bộ rồi mới lọc! Tương tự, việc chỉ chiếu lấy 3 cột cần thiết bằng $\\pi$ trước khi truyền dữ liệu giữa các nút máy chủ giúp tiết kiệm băng thông đáng kể trong các hệ thống thương mại điện tử quy mô lớn.\n\n> [!EXAMPLE] Ví dụ thực tế 2 — Viết biểu thức Đại số Quan hệ cho Bài toán Kinh doanh\n> Cho hai lược đồ:\n> - `KHACH_HANG(MaKH, HoTen, TinhThanh, HangThe)`\n> - `DON_HANG(MaDH, NgayDat, TongTien, MaKH)`\n>\n> **Yêu cầu 1:** Lấy *Họ tên* và *Hạng thẻ* của tất cả khách hàng ở *TP.HCM* có đơn hàng trên *5.000.000đ*:\n> $$\\pi_{\\text{HoTen}, \\text{HangThe}}\\Big(\\sigma_{\\text{TinhThanh}='\\text{TP.HCM}'}(\\text{KHACH\\_HANG}) \\bowtie_{\\text{KHACH\\_HANG.MaKH} = \\text{DON\\_HANG.MaKH}} \\sigma_{\\text{TongTien} > 5000000}(\\text{DON\\_HANG})\\Big)$$\n> **Yêu cầu 2:** Tìm `MaKH` của những khách hàng **chưa từng đặt đơn hàng nào** (dùng Phép Hiệu):\n> $$\\pi_{\\text{MaKH}}(\\text{KHACH\\_HANG}) - \\pi_{\\text{MaKH}}(\\text{DON\\_HANG})$$\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Các sàn thương mại điện tử và ngân hàng số lớn tại Việt Nam (xử lý hàng triệu giao dịch mỗi ngày trong các dịp cao điểm 11/11, 12/12 hay thanh toán lương cuối tháng) đều dựa vào trình tối ưu hóa đại số quan hệ của hệ quản trị CSDL (PostgreSQL/MySQL/Oracle). Theo báo cáo của **NAPAS (2024)**, hệ thống chuyển mạch tài chính quốc gia xử lý trung bình trên **25 triệu giao dịch/ngày**; việc tổ chức khóa ngoại chuẩn xác và lọc dữ liệu sớm bằng chỉ mục quyết định tốc độ phản hồi dưới 1 giây của toàn hệ thống.\n> Nguồn: Công ty Cổ phần Thanh toán Quốc gia Việt Nam (NAPAS, 2024), Báo cáo Tổng kết Hoạt động năm 2024.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Sinh viên rất hay nhầm **Phép Chọn ($\\sigma$ — lọc hàng)** với **Phép Chiếu ($\\pi$ — lọc cột)**, hoặc thực hiện phép Hợp ($R \\cup S$) giữa hai bảng khác số lượng cột. Ngoài ra, nhớ rằng trong Đại số quan hệ chuẩn, phép Chiếu $\\pi$ **tự động loại bỏ các dòng trùng lặp**, còn trong SQL lệnh `SELECT` mặc định giữ lại dòng trùng trừ khi bạn ghi thêm `SELECT DISTINCT`.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Mô hình quan hệ và phép toán truy vấn: [PostgreSQL Official SQL Tutorial](https://www.postgresql.org/docs/current/tutorial.html).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i03_fc",
      "moduleId": "dbe_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Mô hình Quan hệ & Đại số Quan hệ (6 thẻ)",
      "summary": "Ôn nhanh quy tắc chuyển ER → Quan hệ, Khóa ngoại và các phép toán σ, π, ⋈, ÷.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dbe_fc3_1",
            "front": "Chuyển đổi mối kết hợp 1:N từ ER sang Mô hình Quan hệ",
            "back": "Không tạo bảng mới; mang Khóa chính (PK) của bảng phía 1 sang làm Khóa ngoại (FK) trong bảng phía N."
          },
          {
            "id": "dbe_fc3_2",
            "front": "Chuyển đổi mối kết hợp M:N từ ER sang Mô hình Quan hệ",
            "back": "Tạo một bảng trung gian mới chứa PK của cả hai bảng (làm FK và ghép thành PK phức hợp) cùng các thuộc tính riêng của mối kết hợp."
          },
          {
            "id": "dbe_fc3_3",
            "front": "Toàn vẹn tham chiếu (Referential Integrity) là gì?",
            "back": "Ràng buộc đảm bảo giá trị của Khóa ngoại (FK) ở bảng con phải khớp với một giá trị Khóa chính (PK) tồn tại ở bảng cha, hoặc mang giá trị NULL."
          },
          {
            "id": "dbe_fc3_4",
            "front": "Phân biệt Phép Chọn (σ) và Phép Chiếu (π)",
            "back": "Chọn (σ) lọc theo HÀNG thỏa mãn điều kiện (WHERE); Chiếu (π) lọc theo CỘT và loại bỏ dòng trùng (SELECT DISTINCT)."
          },
          {
            "id": "dbe_fc3_5",
            "front": "Điều kiện khả hợp cho Phép Hợp (∪), Giao (∩), Hiệu (−)",
            "back": "Hai quan hệ phải có cùng số lượng thuộc tính (bậc bằng nhau) và từng cặp cột tương ứng có cùng miền giá trị."
          },
          {
            "id": "dbe_fc3_6",
            "front": "Phép Chia (R ÷ S) trong Đại số quan hệ dùng cho câu hỏi nào?",
            "back": "Tìm các thực thể có liên kết với TẤT CẢ các phần tử trong tập S (VD: khách hàng đã mua TẤT CẢ sản phẩm thuộc danh mục VIP)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i03_quiz",
      "moduleId": "dbe_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 3: Mô hình Quan hệ & Đại số Quan hệ (6 câu • 10 phút)",
      "summary": "Kiểm tra chuyển đổi ER sang quan hệ, khóa ngoại và biểu thức đại số quan hệ.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "dbe_q3_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Trong Đại số quan hệ, ký hiệu $\\pi_{\\text{HoTen}, \\text{Email}}(\\text{KHACH\\_HANG})$ thực hiện phép toán nào?",
            "options": [
              {
                "id": "a",
                "text": "Phép Chiếu (Projection) — chỉ giữ lại hai cột HoTen và Email, loại bỏ dòng trùng"
              },
              {
                "id": "b",
                "text": "Phép Chọn (Selection) — lọc các hàng có điều kiện"
              },
              {
                "id": "c",
                "text": "Phép Kết nối tự nhiên"
              },
              {
                "id": "d",
                "text": "Phép Chia quan hệ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ký hiệu pi (π) là phép Chiếu dùng để trích xuất danh sách cột mong muốn và tự động loại bỏ các bộ trùng lặp."
          },
          {
            "id": "dbe_q3_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Khi chuyển đổi một mối kết hợp 1:N giữa PHONG_BAN (1) và NHAN_VIEN (N) sang Mô hình Quan hệ, khóa ngoại MaPB cần đặt ở bảng nào?",
            "options": [
              {
                "id": "a",
                "text": "Đặt MaPB làm khóa ngoại trong bảng NHAN_VIEN (phía N)"
              },
              {
                "id": "b",
                "text": "Đặt MaNV làm khóa ngoại trong bảng PHONG_BAN (phía 1)"
              },
              {
                "id": "c",
                "text": "Bắt buộc tạo thêm 2 bảng trung gian mới"
              },
              {
                "id": "d",
                "text": "Xóa bảng PHONG_BAN"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quy tắc chuẩn cho 1:N là đem khóa chính của phía 1 (MaPB) sang làm khóa ngoại ở bảng phía N (NHAN_VIEN)."
          },
          {
            "id": "dbe_q3_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Bảng R có 4 cột và 10 dòng; bảng S có 3 cột và 5 dòng. Tích Đề-các $R \\times S$ tạo ra kết quả có bao nhiêu cột và bao nhiêu dòng?",
            "options": [
              {
                "id": "a",
                "text": "7 cột (4 + 3) và 50 dòng (10 × 5)"
              },
              {
                "id": "b",
                "text": "12 cột (4 × 3) và 15 dòng (10 + 5)"
              },
              {
                "id": "c",
                "text": "4 cột và 10 dòng"
              },
              {
                "id": "d",
                "text": "3 cột và 5 dòng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tích Đề-các cộng số cột (4 + 3 = 7) và nhân số dòng (10 × 5 = 50)."
          },
          {
            "id": "dbe_q3_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Hành động nào sau đây VI PHẠM ràng buộc toàn vẹn tham chiếu (Referential Integrity)?",
            "options": [
              {
                "id": "a",
                "text": "Chèn một đơn hàng mới có MaKH = \"KH999\" trong khi bảng KHACH_HANG không tồn tại mã KH999"
              },
              {
                "id": "b",
                "text": "Chèn một khách hàng mới chưa có đơn hàng nào"
              },
              {
                "id": "c",
                "text": "Cập nhật địa chỉ email của một khách hàng đang tồn tại"
              },
              {
                "id": "d",
                "text": "Truy vấn danh sách sản phẩm có giá trên 1 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Toàn vẹn tham chiếu cấm khóa ngoại ở bảng con (DON_HANG) trỏ tới một mã khóa chính không tồn tại ở bảng cha (KHACH_HANG)."
          },
          {
            "id": "dbe_q3_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Cho sơ đồ ER có 3 tập thực thể mạnh (KHACH_HANG, DON_HANG, SAN_PHAM), 1 mối kết hợp 1:N (KHACH_HANG – DON_HANG), 1 mối kết hợp M:N (DON_HANG – SAN_PHAM) và 1 thuộc tính đa trị (SoDienThoai của KHACH_HANG). Chuyển sang Mô hình Quan hệ sẽ thu được bao nhiêu bảng?",
            "options": [
              {
                "id": "a",
                "text": "5 bảng (3 bảng thực thể + 1 bảng trung gian M:N + 1 bảng thuộc tính đa trị)"
              },
              {
                "id": "b",
                "text": "3 bảng"
              },
              {
                "id": "c",
                "text": "4 bảng"
              },
              {
                "id": "d",
                "text": "6 bảng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mối kết hợp 1:N không tạo bảng mới; 3 thực thể (3) + 1 M:N (1) + 1 thuộc tính đa trị (1) = 5 bảng."
          },
          {
            "id": "dbe_q3_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Để tìm mã sản phẩm (MaSP) có mặt trong bảng SAN_PHAM nhưng CHƯA TỪNG được bán trong bảng CHI_TIET_DON_HANG, biểu thức Đại số quan hệ nào đúng?",
            "options": [
              {
                "id": "a",
                "text": "$\\pi_{\\text{MaSP}}(\\text{SAN\\_PHAM}) - \\pi_{\\text{MaSP}}(\\text{CHI\\_TIET\\_DON\\_HANG})$"
              },
              {
                "id": "b",
                "text": "$\\pi_{\\text{MaSP}}(\\text{SAN\\_PHAM}) \\cup \\pi_{\\text{MaSP}}(\\text{CHI\\_TIET\\_DON\\_HANG})$"
              },
              {
                "id": "c",
                "text": "$\\pi_{\\text{MaSP}}(\\text{SAN\\_PHAM}) \\cap \\pi_{\\text{MaSP}}(\\text{CHI\\_TIET\\_DON\\_HANG})$"
              },
              {
                "id": "d",
                "text": "$\\sigma_{\\text{MaSP} = 0}(\\text{SAN\\_PHAM})$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phép Hiệu (−) giữa tập tất cả MaSP và tập MaSP đã xuất hiện trong chi tiết đơn hàng cho ra đúng các sản phẩm chưa bán được."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=Rm0xH2Vpfi0",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i04_art1",
      "moduleId": "dbe_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Ngôn ngữ Định nghĩa (DDL) & Thao tác Dữ liệu (DML) trong MySQL/SQL Server",
      "summary": "Video codebasics + Viết lệnh CREATE TABLE, khóa chính/khóa ngoại, ràng buộc CHECK/UNIQUE và thao tác INSERT, UPDATE, DELETE an toàn.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để khởi tạo bảng dữ liệu kinh tế chuẩn ràng buộc bằng DDL và thêm/sửa/xóa bản ghi an toàn bằng DML trên MySQL hoặc SQL Server?*\n\n## 1. Ngôn ngữ Mô tả / Định nghĩa Dữ liệu (*DDL — Data Definition Language*, Mục 4.1)\n\n**SQL** (*Structured Query Language*) là ngôn ngữ tiêu chuẩn quốc tế để làm việc với mọi hệ quản trị CSDL quan hệ (MySQL, SQL Server, PostgreSQL, Oracle). Nhóm lệnh **DDL** (`CREATE`, `ALTER`, `DROP`, `TRUNCATE`) chịu trách nhiệm xây dựng và chỉnh sửa \"bộ khung\" của CSDL.\n\nKhi tạo bảng cho bài toán kinh tế, việc chọn đúng **kiểu dữ liệu** (*data types*) cực kỳ quan trọng:\n- **Tiền tệ & Số thập phân chính xác:** Bắt buộc dùng `DECIMAL(12, 2)` (hoặc `NUMERIC`), **không dùng** `FLOAT/DOUBLE` vì số dấu phẩy động gây sai số làm tròn khi cộng sổ kế toán!\n- **Chuỗi ký tự:** `VARCHAR(n)` cho chuỗi độ dài thay đổi (họ tên, email); `CHAR(n)` cho mã cố định (mã tỉnh, mã tiền tệ `VND`, `USD`).\n- **Ngày giờ:** `DATE` (ngày sinh, ngày hóa đơn) và `DATETIME` / `TIMESTAMP` (thời điểm phát sinh giao dịch).\n- **Ràng buộc cột/bảng:** `PRIMARY KEY`, `FOREIGN KEY ... REFERENCES`, `NOT NULL`, `UNIQUE`, `CHECK (DonGia >= 0)`, `DEFAULT`.\n\n> [!EXAMPLE] Ví dụ thực tế 1 — Script DDL tạo CSDL Quản lý Đơn hàng chuẩn MySQL/SQL Server\n> Đoạn mã SQL dưới đây chạy được trực tiếp trên MySQL 8+ và dễ dàng điều chỉnh cho SQL Server:\n>\n> ```sql\n> CREATE TABLE KHACH_HANG (\n>     MaKH       VARCHAR(10)  PRIMARY KEY,\n>     HoTen      VARCHAR(100) NOT NULL,\n>     Email      VARCHAR(120) UNIQUE NOT NULL,\n>     TinhThanh  VARCHAR(60)  DEFAULT 'TP.HCM'\n> );\n>\n> CREATE TABLE DON_HANG (\n>     MaDH       VARCHAR(12)    PRIMARY KEY,\n>     NgayDat    DATE           NOT NULL,\n>     TongTien   DECIMAL(14, 2) NOT NULL CHECK (TongTien >= 0),\n>     MaKH       VARCHAR(10)    NOT NULL,\n>     CONSTRAINT fk_donhang_kh FOREIGN KEY (MaKH)\n>         REFERENCES KHACH_HANG(MaKH)\n> );\n> ```\n> - Lệnh `ALTER TABLE KHACH_HANG ADD COLUMN HangThe VARCHAR(20) DEFAULT 'STANDARD';` bổ sung cột mới mà không làm mất dữ liệu cũ.\n\n## 2. Ngôn ngữ Thao tác Dữ liệu (*DML — Data Manipulation Language*, Mục 4.2)\n\nNhóm lệnh **DML** (`INSERT`, `UPDATE`, `DELETE`) dùng để thêm mới, cập nhật và xóa các dòng dữ liệu bên trong bảng:\n- **Thêm bản ghi (`INSERT INTO`):**\n  `INSERT INTO KHACH_HANG (MaKH, HoTen, Email, TinhThanh) VALUES ('KH001', 'Nguyen Minh Anh', 'anh@vne.vn', 'Ha Noi');`\n- **Cập nhật bản ghi (`UPDATE ... SET ... WHERE`):**\n  `UPDATE DON_HANG SET TongTien = TongTien * 0.90 WHERE MaDH = 'DH202601';`\n- **Xóa bản ghi (`DELETE FROM ... WHERE`):**\n  `DELETE FROM DON_HANG WHERE TrangThai = 'DA_HUY' AND NgayDat < '2024-01-01';`\n\n**Nguyên tắc an toàn trước khi chạy `UPDATE` / `DELETE`:** Luôn chạy thử lệnh `SELECT * FROM ... WHERE ...` với đúng điều kiện `WHERE` đó trước để kiểm tra chính xác số dòng sẽ bị tác động, hoặc bọc trong `BEGIN TRANSACTION ... ROLLBACK / COMMIT`. Ngoài ra, cần phân biệt rạch ròi ba lệnh xóa hay ra thi: **`DELETE`** (DML — xóa từng dòng theo điều kiện `WHERE`, có thể `ROLLBACK`), **`TRUNCATE`** (DDL — xóa sạch toàn bộ dữ liệu trong bảng rất nhanh nhưng giữ nguyên cấu trúc bảng), và **`DROP TABLE`** (DDL — xóa sổ cả dữ liệu lẫn định nghĩa cấu trúc bảng khỏi CSDL).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Cú pháp SQL chuẩn & ví dụ tương tác: [W3Schools SQL Tutorial](https://www.w3schools.com/sql/) và [MySQL 8.4 Reference Manual](https://dev.mysql.com/doc/refman/8.4/en/).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=nJIEIzF7tDw",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i04_art2",
      "moduleId": "dbe_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Ngôn ngữ Truy vấn SQL (SELECT, JOIN, GROUP BY & Truy vấn lồng)",
      "summary": "Video techTFQ + Thứ tự thực thi SQL, các phép JOIN, gom nhóm GROUP BY/HAVING và Truy vấn lồng (Subqueries) cho báo cáo kinh tế.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để viết các câu truy vấn SQL tổng hợp doanh thu nhiều bảng bằng JOIN, GROUP BY/HAVING và Truy vấn lồng (Subquery) chính xác, không sai logic?*\n\n## 1. Truy vấn Cơ bản, Phép JOIN & Gom nhóm (*Basic DQL*, Mục 4.3.1)\n\nMột câu lệnh truy vấn phân tích kinh tế chuẩn tuân theo **thứ tự viết** `SELECT → FROM → JOIN → WHERE → GROUP BY → HAVING → ORDER BY → LIMIT`, nhưng bên trong DBMS lại chạy theo **thứ tự thực thi logic**:\n1. `FROM / JOIN` (nối các bảng nguồn) → 2. `WHERE` (lọc từng dòng thô) → 3. `GROUP BY` (gom nhóm theo chiều phân tích, ví dụ theo tỉnh thành/danh mục) → 4. `HAVING` (lọc **nhóm** sau khi đã tính `SUM, COUNT, AVG`) → 5. `SELECT` (chọn cột & tính toán) → 6. `ORDER BY / LIMIT` (sắp xếp & giới hạn top N).\n\n**Bốn phép JOIN thiết yếu:**\n- **`INNER JOIN`:** Chỉ giữ các dòng khớp khóa ở **cả hai bảng** (VD: khách hàng *đã từng* mua hàng).\n- **`LEFT JOIN`:** Giữ **toàn bộ** dòng của bảng bên trái; nếu bảng bên phải không khớp sẽ điền `NULL` (cực kỳ hữu ích để tìm khách hàng *chưa mua đơn nào* bằng `WHERE dh.MaDH IS NULL`).\n- **`RIGHT JOIN`** và **`FULL OUTER JOIN`:** Giữ toàn bộ bảng bên phải hoặc cả hai bảng.\n\n## 2. Truy vấn Lồng (*Subqueries / Nested Queries*, Mục 4.3.2) & Khung nhìn (*VIEW*)\n\n**Truy vấn lồng** là câu lệnh `SELECT` nằm bên trong ngoặc đơn của một câu lệnh SQL khác (ở mệnh đề `WHERE`, `FROM` hoặc `SELECT`), giúp giải các bài toán so sánh với giá trị tổng hợp mà không cần tính tay:\n- **Truy vấn lồng đơn trị (*Scalar Subquery*):** Trả về đúng 1 giá trị (dùng với `=`, `>`, `<`), ví dụ tìm đơn hàng có giá trị cao hơn mức trung bình toàn công ty.\n- **Truy vấn lồng đa dòng (*Multi-row Subquery*):** Trả về một danh sách giá trị, dùng với toán tử `IN`, `NOT IN`, `ANY`, `ALL` hoặc `EXISTS`. Lưu ý khi dùng `NOT IN`, nếu kết quả truy vấn con có chứa giá trị `NULL` thì toàn bộ phép so sánh sẽ không trả về dòng nào — vì vậy với bảng lớn có thể chứa `NULL`, chuyên gia thường ưu tiên dùng **`NOT EXISTS`** hoặc **`LEFT JOIN ... WHERE ... IS NULL`**.\n- **Truy vấn lồng tương quan (*Correlated Subquery*):** Truy vấn con tham chiếu ngược đến cột của truy vấn ngoài, chạy lặp theo từng dòng của bảng ngoài (ví dụ: tìm sản phẩm có đơn giá cao hơn mức trung bình *của chính danh mục sản phẩm đó*).\n- **Tạo Khung nhìn (`CREATE VIEW`) & Bảng tạm (`WITH CTE`):** Khi một báo cáo doanh thu phức tạp phải dùng đi dùng lại hàng tuần, ta đóng gói câu `SELECT` thành một **`VIEW`** (khung nhìn ảo ở Mức Ngoài) để phòng Kinh doanh chỉ cần gọi `SELECT * FROM v_doanh_thu_thang;` mà không cần viết lại phép `JOIN` nhiều bảng. Tương tự, cú pháp **CTE (`WITH ... AS (...)`)** giúp chia nhỏ truy vấn phân tích tài chính nhiều bước thành từng khối rõ ràng, dễ kiểm toán và bảo trì hơn nhiều so với việc lồng 3–4 tầng ngoặc đơn phức tạp.\n\n> [!EXAMPLE] Ví dụ thực tế 2 — Báo cáo Top Khách hàng & Truy vấn lồng trên MySQL\n> **Bài toán:** (a) Thống kê tổng doanh thu từng tỉnh thành trong năm 2026, chỉ lấy các tỉnh có tổng doanh thu trên 100.000.000đ; (b) Liệt kê các đơn hàng có giá trị lớn hơn mức đơn hàng trung bình của toàn hệ thống.\n>\n> ```sql\n> -- (a) JOIN + GROUP BY + HAVING\n> SELECT kh.TinhThanh,\n>        COUNT(dh.MaDH)   AS SoDonHang,\n>        SUM(dh.TongTien) AS TongDoanhThu\n> FROM KHACH_HANG kh\n> INNER JOIN DON_HANG dh ON kh.MaKH = dh.MaKH\n> WHERE dh.NgayDat >= '2026-01-01'\n> GROUP BY kh.TinhThanh\n> HAVING SUM(dh.TongTien) > 100000000\n> ORDER BY TongDoanhThu DESC;\n>\n> -- (b) Scalar Subquery trong WHERE\n> SELECT MaDH, NgayDat, TongTien\n> FROM DON_HANG\n> WHERE TongTien > (SELECT AVG(TongTien) FROM DON_HANG);\n> ```\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Trong thị trường tuyển dụng Data Analyst, Business Intelligence và Kinh tế số tại Việt Nam, SQL là kỹ năng kỹ thuật xuất hiện nhiều nhất trong mô tả công việc. Theo **Báo cáo Thị trường IT Việt Nam 2024–2025 của TopDev (2024)**, nhóm ngành Dữ liệu & Phân tích kinh doanh ghi nhận nhu cầu nhân sự thành thạo **SQL** (MySQL, PostgreSQL, SQL Server) nằm trong top kỹ năng bắt buộc cho cả vị trí sinh viên mới ra trường lẫn chuyên viên tài chính – thương mại điện tử.\n> Nguồn: TopDev (2024), Báo cáo Thị trường IT Việt Nam 2024–2025.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Ba lỗi SQL phổ biến nhất khiến mất điểm trắng trong bài thi và gây sự cố thực tế:\n> 1. Quên mệnh đề `WHERE` khi chạy `UPDATE` hoặc `DELETE` → làm sửa/xóa sạch toàn bộ dữ liệu của cả bảng!\n> 2. Dùng hàm tổng hợp `SUM()` / `COUNT()` trong mệnh đề `WHERE` (sai cú pháp) thay vì đặt ở mệnh đề `HAVING`.\n> 3. So sánh giá trị rỗng bằng `= NULL` (luôn trả về sai/không xác định) thay vì phải viết **`IS NULL`** hoặc **`IS NOT NULL`**.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Luyện viết JOIN, GROUP BY & Subquery trực tiếp: [SQLBolt](https://sqlbolt.com/) và [PostgreSQL SQL Tutorial](https://www.postgresql.org/docs/current/tutorial.html).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i04_fc",
      "moduleId": "dbe_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Ngôn ngữ SQL (6 thẻ)",
      "summary": "Ôn nhanh DDL/DML/DQL, WHERE vs HAVING, LEFT JOIN, Subquery và IS NULL.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dbe_fc4_1",
            "front": "Phân biệt DDL, DML và DQL trong SQL",
            "back": "DDL (CREATE, ALTER, DROP): định nghĩa cấu trúc bảng; DML (INSERT, UPDATE, DELETE): thao tác dữ liệu; DQL (SELECT): truy vấn dữ liệu."
          },
          {
            "id": "dbe_fc4_2",
            "front": "Tại sao lưu tiền tệ nên dùng DECIMAL thay vì FLOAT?",
            "back": "DECIMAL lưu số thập phân chính xác tuyệt đối, tránh sai số làm tròn nhị phân của FLOAT khi tính tổng hóa đơn và đối soát kế toán."
          },
          {
            "id": "dbe_fc4_3",
            "front": "Khác biệt giữa WHERE và HAVING trong SQL",
            "back": "WHERE lọc từng DÒNG dữ liệu trước khi gom nhóm (không dùng được SUM/COUNT); HAVING lọc các NHÓM sau GROUP BY (dùng được SUM/COUNT/AVG)."
          },
          {
            "id": "dbe_fc4_4",
            "front": "INNER JOIN vs. LEFT JOIN",
            "back": "INNER JOIN chỉ lấy bản ghi khớp ở cả 2 bảng; LEFT JOIN giữ toàn bộ bản ghi bảng trái và điền NULL nếu bảng phải không có bản ghi khớp."
          },
          {
            "id": "dbe_fc4_5",
            "front": "Cách kiểm tra giá trị rỗng (NULL) đúng chuẩn trong SQL",
            "back": "Dùng toán tử IS NULL hoặc IS NOT NULL (tuyệt đối không viết \"= NULL\" hay \"!= NULL\")."
          },
          {
            "id": "dbe_fc4_6",
            "front": "Truy vấn lồng (Subquery) là gì?",
            "back": "Câu lệnh SELECT đặt trong ngoặc đơn bên trong câu SQL khác (ở WHERE/FROM/SELECT) để lọc hoặc so sánh với kết quả tính toán động."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i04_quiz",
      "moduleId": "dbe_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 4: Ngôn ngữ SQL (6 câu • 10 phút)",
      "summary": "Kiểm tra lệnh DDL/DML, thứ tự thực thi SQL, JOIN, HAVING và Subquery.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "dbe_q4_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Câu lệnh SQL nào thuộc nhóm Ngôn ngữ Định nghĩa Dữ liệu (DDL)?",
            "options": [
              {
                "id": "a",
                "text": "CREATE TABLE, ALTER TABLE, DROP TABLE"
              },
              {
                "id": "b",
                "text": "INSERT INTO, UPDATE, DELETE"
              },
              {
                "id": "c",
                "text": "SELECT, GROUP BY, ORDER BY"
              },
              {
                "id": "d",
                "text": "GRANT, REVOKE"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "CREATE, ALTER, DROP dùng để tạo, sửa đổi và xóa cấu trúc đối tượng bảng nên thuộc nhóm DDL."
          },
          {
            "id": "dbe_q4_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Để kiểm tra các đơn hàng chưa có ngày giao hàng (giá trị rỗng NULL) trong SQL, điều kiện WHERE nào đúng cú pháp?",
            "options": [
              {
                "id": "a",
                "text": "WHERE NgayGiao IS NULL"
              },
              {
                "id": "b",
                "text": "WHERE NgayGiao = NULL"
              },
              {
                "id": "c",
                "text": "WHERE NgayGiao == \"NULL\""
              },
              {
                "id": "d",
                "text": "WHERE NULL(NgayGiao)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trong SQL chuẩn, bắt buộc dùng toán tử IS NULL / IS NOT NULL để kiểm tra giá trị NULL."
          },
          {
            "id": "dbe_q4_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Mệnh đề nào trong câu truy vấn SQL dùng để lọc ra những danh mục sản phẩm có tổng doanh thu SUM(ThanhTien) lớn hơn 50 triệu đồng sau khi đã gom nhóm?",
            "options": [
              {
                "id": "a",
                "text": "HAVING SUM(ThanhTien) > 50000000"
              },
              {
                "id": "b",
                "text": "WHERE SUM(ThanhTien) > 50000000"
              },
              {
                "id": "c",
                "text": "ORDER BY SUM(ThanhTien) > 50000000"
              },
              {
                "id": "d",
                "text": "FROM SUM(ThanhTien) > 50000000"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Điều kiện lọc trên hàm tổng hợp (SUM, COUNT, AVG) sau GROUP BY phải đặt trong mệnh đề HAVING."
          },
          {
            "id": "dbe_q4_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Khi muốn liệt kê TẤT CẢ khách hàng trong bảng KHACH_HANG cùng số đơn hàng của họ (kể cả khách có 0 đơn hàng), cần dùng phép nối nào giữa KHACH_HANG và DON_HANG?",
            "options": [
              {
                "id": "a",
                "text": "LEFT JOIN (với KHACH_HANG nằm bên trái)"
              },
              {
                "id": "b",
                "text": "INNER JOIN"
              },
              {
                "id": "c",
                "text": "CROSS JOIN"
              },
              {
                "id": "d",
                "text": "DELETE JOIN"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "LEFT JOIN giữ nguyên toàn bộ khách hàng ở bảng trái ngay cả khi họ chưa có bản ghi khớp nào trong bảng DON_HANG."
          },
          {
            "id": "dbe_q4_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Câu lệnh SQL nào tìm chính xác các sản phẩm có đơn giá cao hơn mức đơn giá trung bình của toàn bộ bảng SAN_PHAM?",
            "options": [
              {
                "id": "a",
                "text": "SELECT TenSP, DonGia FROM SAN_PHAM WHERE DonGia > (SELECT AVG(DonGia) FROM SAN_PHAM);"
              },
              {
                "id": "b",
                "text": "SELECT TenSP, DonGia FROM SAN_PHAM WHERE DonGia > AVG(DonGia);"
              },
              {
                "id": "c",
                "text": "SELECT TenSP, AVG(DonGia) FROM SAN_PHAM;"
              },
              {
                "id": "d",
                "text": "UPDATE SAN_PHAM SET DonGia = AVG(DonGia);"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dùng truy vấn lồng đơn trị (SELECT AVG(DonGia) FROM SAN_PHAM) trong mệnh đề WHERE là cách chuẩn và chính xác nhất."
          },
          {
            "id": "dbe_q4_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Một nhân viên chạy lệnh \"UPDATE SAN_PHAM SET DonGia = 100000;\" mà quên mệnh đề WHERE. Hậu quả gì sẽ xảy ra nếu không bật chế độ Safe Update?",
            "options": [
              {
                "id": "a",
                "text": "Toàn bộ mọi sản phẩm trong bảng SAN_PHAM đều bị sửa đơn giá thành 100.000đ"
              },
              {
                "id": "b",
                "text": "Chỉ sản phẩm đầu tiên trong bảng bị sửa giá"
              },
              {
                "id": "c",
                "text": "Chỉ sản phẩm cuối cùng bị sửa giá"
              },
              {
                "id": "d",
                "text": "Lệnh tự động tạo thêm một bảng mới"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "UPDATE không có WHERE sẽ áp dụng lên 100% số dòng hiện có trong bảng, gây sai lệch dữ liệu nghiêm trọng."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i04_assign",
      "moduleId": "dbe_m04",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Thuyết trình Giữa kỳ (20%): Thiết kế ER, Lược đồ Quan hệ & Demo SQL",
      "summary": "Trình bày bài toán quản lý kinh tế của nhóm, sơ đồ ERD, lược đồ quan hệ đã chuyển đổi và demo 5 truy vấn SQL trên MySQL/SQL Server (Rubric 5 tiêu chí).",
      "contentText": "> **Mức dùng AI: AI-1** — Nhóm được dùng AI để gợi ý kịch bản dữ liệu mẫu và kiểm tra cú pháp SQL; sơ đồ ERD, lập luận nghiệp vụ và phần demo chạy trực tiếp truy vấn phải do nhóm tự thiết kế, kiểm chứng và ghi mục **Khai báo sử dụng AI** ở slide cuối. Trích dẫn tài liệu theo chuẩn **APA 7**.\n\n## Yêu cầu Thuyết trình Giữa kỳ (Trọng số 20% — CLO2, CLO3, CLO4, CLO5)\n\nNhóm (4–5 sinh viên) chọn một bài toán thực tế trong kinh tế số (bán lẻ đa kênh, quản lý kho – chuỗi cung ứng, chấm điểm tín dụng ngân hàng hoặc chiến dịch marketing) và thuyết trình (8–10 phút) gồm 4 nội dung:\n1. **Mô tả bài toán & Quy tắc nghiệp vụ:** Nêu rõ ít nhất 5 thực thể và các ràng buộc thực tế.\n2. **Sơ đồ ER (ERD):** Vẽ rõ thực thể mạnh/yếu, thuộc tính, bản số (1:1, 1:N, M:N) và khóa chính.\n3. **Chuyển đổi sang Lược đồ Quan hệ:** Chỉ rõ các bảng, khóa chính (PK) và khóa ngoại (FK).\n4. **Demo thực thi trên MySQL / SQL Server:** Chạy trực tiếp script `CREATE TABLE`, `INSERT` dữ liệu mẫu và 5 câu lệnh `SELECT / JOIN / GROUP BY / Subquery`.\n\n*Nộp link Slide trình chiếu (Canva / Google Slides) kèm link file `.sql` công khai.*",
      "config": {
        "maxPoints": 10,
        "submissionHint": "Dán link Slide trình chiếu và thư mục chứa tệp script .sql (chế độ công khai xem)...",
        "rubric": [
          {
            "criterion": "Hình thức trình bày thuyết trình (Font, màu sắc, kết cấu logic, sơ đồ ERD rõ nét)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Slide trực quan, sơ đồ ERD dễ đọc, bố cục mạch lạc kết hợp bảng biểu và mã SQL gọn gàng."
          },
          {
            "criterion": "Nội dung trình bày chuyên môn (ERD, Lược đồ quan hệ & SQL — CLO3, CLO4)",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Mô hình hóa đúng nghiệp vụ kinh tế, chuyển đổi ER sang quan hệ chính xác, câu lệnh SQL chạy không lỗi và trả về kết quả đúng."
          },
          {
            "criterion": "Hỗ trợ kỹ thuật & Demo trực tiếp trên MySQL/SQL Server (CLO3)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Phối hợp ấn tượng giữa slide, phần mềm vẽ ERD và demo chạy truy vấn thực tế."
          },
          {
            "criterion": "Kỹ năng thuyết trình, tương tác Q&A & phối hợp nhóm (CLO2, CLO5)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Trình bày thuyết phục, hiểu rõ thiết kế khi trả lời phản biện, phân công đồng đều giữa các thành viên."
          },
          {
            "criterion": "Quản lý thời gian (CLO5)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Phân bổ hợp lý giữa lý thuyết và phần demo, hoàn thành đúng khung giờ quy định."
          }
        ]
      },
      "estimatedMinutes": 60,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=3fO1fI-50Ag",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i05_art1",
      "moduleId": "dbe_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Ràng buộc Toàn vẹn, Phụ thuộc Hàm & Hệ Tiên đề Armstrong",
      "summary": "Video Monalisa CS + Phân loại ràng buộc toàn vẹn (RBTV), định nghĩa phụ thuộc hàm X → Y và Hệ tiên đề Armstrong.",
      "contentText": "> **Câu hỏi trọng tâm:** *Ràng buộc toàn vẹn giúp ngăn dữ liệu rác xâm nhập CSDL như thế nào, và Hệ tiên đề Armstrong cho phép ta suy diễn logic các phụ thuộc hàm ra sao?*\n\n## 1. Ràng buộc Toàn vẹn (*Integrity Constraints* — Mục 5.1, 5.2, 5.3)\n\n**Ràng buộc toàn vẹn (RBTV)** là tập hợp các điều kiện bất biến mà mọi trạng thái dữ liệu trong CSDL phải luôn thỏa mãn để phản ánh đúng thực tế kinh doanh. Một RBTV đầy đủ gồm **3 yếu tố**:\n1. **Bối cảnh (*Context*):** Các quan hệ (bảng) mà ràng buộc tác động lên.\n2. **Nội dung (*Condition*):** Biểu thức logic hoặc mô tả điều kiện cần thỏa mãn (VD: *Ngày giao hàng phải lớn hơn hoặc bằng Ngày đặt hàng*).\n3. **Bảng tầm ảnh hưởng (*Scope / Trigger Table*):** Chỉ ra thao tác nào (`INSERT`, `UPDATE`, `DELETE`) có nguy cơ vi phạm ràng buộc để hệ thống kiểm tra tự động.\n\n**Phân loại RBTV theo phạm vi kiểm tra:**\n- **RBTV trên 1 quan hệ (Nội bảng):** Ràng buộc miền giá trị (*Domain*, VD: `Tuoi BETWEEN 18 AND 65`), ràng buộc liên thuộc tính (*Tuple-level*, VD: `NgayGiao >= NgayDat`), ràng buộc khóa chính (*Entity Integrity*: duy nhất & `NOT NULL`).\n- **RBTV trên nhiều quan hệ (Liên bảng):** Toàn vẹn tham chiếu (*Referential Integrity* qua Khóa ngoại), ràng buộc liên bộ – liên quan hệ (VD: *Tổng tiền trên bảng `HOA_DON` phải bằng tổng `SoLuong * DonGiaBan` trong bảng `CHI_TIET_HOA_DON`*).\n\n## 2. Định nghĩa Phụ thuộc Hàm & Hệ Tiên đề Armstrong (Mục 5.4, 5.5, 5.6)\n\nTrong lược đồ quan hệ $R(U)$, cho hai tập thuộc tính $X, Y \\subseteq U$. Ta nói **$Y$ phụ thuộc hàm vào $X$** (ký hiệu $X \\rightarrow Y$) nếu với bất kỳ hai bộ $t_1, t_2$ nào của $R$, hễ $t_1[X] = t_2[X]$ thì bắt buộc $t_1[Y] = t_2[Y]$. Nghĩa là **biết giá trị của $X$ sẽ xác định duy nhất giá trị của $Y$** (ví dụ: `MaKH → HoTen, Email`; `(MaDH, MaSP) → SoLuong`).\n\nĐể suy diễn tất cả các phụ thuộc hàm ẩn từ tập $F$ ban đầu, W. W. Armstrong (1974) thiết lập **Hệ tiên đề Armstrong (3 luật gốc — đúng và đầy đủ)**:\n1. **Luật Phản xạ (*Reflexivity*):** Nếu $Y \\subseteq X$ thì $X \\rightarrow Y$ (phụ thuộc hàm tầm thường).\n2. **Luật Tăng trưởng (*Augmentation*):** Nếu $X \\rightarrow Y$ thì $XZ \\rightarrow YZ$ với mọi tập thuộc tính $Z$.\n3. **Luật Bắc cầu (*Transitivity*):** Nếu $X \\rightarrow Y$ và $Y \\rightarrow Z$ thì $X \\rightarrow Z$.\n\nTừ 3 tiên đề gốc suy ra **3 luật dẫn xuất** rất tiện khi giải bài tập:\n- **Luật Hợp (*Union*):** $X \\rightarrow Y$ và $X \\rightarrow Z \\implies X \\rightarrow YZ$.\n- **Luật Tách (*Decomposition*):** $X \\rightarrow YZ \\implies X \\rightarrow Y$ và $X \\rightarrow Z$.\n- **Luật Bắc cầu giả (*Pseudo-transitivity*):** $X \\rightarrow Y$ và $WY \\rightarrow Z \\implies WX \\rightarrow Z$.\n\n> [!EXAMPLE] Ví dụ thực tế 1 — Chứng minh Phụ thuộc Hàm bằng Hệ Tiên đề Armstrong\n> Cho lược đồ $R(A, B, C, D, E)$ và tập phụ thuộc hàm $F = \\{A \\rightarrow B,\\ BC \\rightarrow D,\\ D \\rightarrow E\\}$. Chứng minh $AC \\rightarrow E$:\n> 1. Có $A \\rightarrow B$ (giả thiết). Áp dụng **Luật Tăng trưởng** với $C$: $AC \\rightarrow BC$.\n> 2. Có $AC \\rightarrow BC$ và $BC \\rightarrow D$ (giả thiết). Áp dụng **Luật Bắc cầu**: $AC \\rightarrow D$.\n> 3. Có $AC \\rightarrow D$ và $D \\rightarrow E$ (giả thiết). Áp dụng **Luật Bắc cầu** lần nữa: **$AC \\rightarrow E$** (điều phải chứng minh).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Lý thuyết phụ thuộc hàm & ràng buộc toàn vẹn: [Database Design — 2nd Edition (OTL)](https://open.umn.edu/opentextbooks/textbooks/database-design-2nd-edition).",
      "config": {},
      "estimatedMinutes": 20,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i05_art2",
      "moduleId": "dbe_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Bao đóng Tập thuộc tính, Thuật toán Tìm Khóa & Phủ Tối thiểu",
      "summary": "Thuật toán tính bao đóng X+, thuật toán tìm mọi khóa ứng viên của lược đồ quan hệ và rút gọn Phủ tối thiểu (Minimal Cover).",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để tính nhanh bao đóng tập thuộc tính ($X^+$), tìm đầy đủ tất cả các khóa ứng viên của một bảng dữ liệu và rút gọn tập phụ thuộc hàm về Phủ tối thiểu?*\n\n## 1. Bao đóng Tập Phụ thuộc Hàm ($F^+$) & Bao đóng Tập Thuộc tính ($X^+$) (Mục 5.7, 5.8)\n\n- **Bao đóng $F^+$:** Là toàn bộ các phụ thuộc hàm có thể suy diễn logic từ $F$ qua hệ tiên đề Armstrong (số lượng rất lớn theo hàm mũ nên ít tính trực tiếp).\n- **Bao đóng tập thuộc tính $X^+$ (đối với $F$):** Là tập tất cả các thuộc tính bị xác định hàm bởi $X$. **Thuật toán tính $X^+$ cực nhanh:**\n  1. Khởi tạo $X^+ = X$.\n  2. Lặp: duyệt từng phụ thuộc hàm $A \\rightarrow B \\in F$; nếu $A \\subseteq X^+$ thì thêm $B$ vào $X^+$ ($X^+ = X^+ \\cup B$).\n  3. Dừng khi không thêm được thuộc tính mới nào nữa.\n- **Ứng dụng:** $X \\rightarrow Y \\in F^+ \\iff Y \\subseteq X^+$; và $X$ là **Siêu khóa** của $R(U) \\iff X^+ = U$.\n\n## 2. Thuật toán Tìm Tất cả Các Khóa Ứng viên (Mục 5.9)\n\nCho lược đồ $R(U)$ và tập phụ thuộc hàm $F$. Để không bao giờ bỏ sót khóa khi làm bài thi, áp dụng thuật toán phân nhóm 3 tập thuộc tính:\n- **Tập Nguồn ($TN$):** Các thuộc tính **chỉ xuất hiện ở vế trái** hoặc **không xuất hiện ở vế nào** của $F$ → *chắc chắn phải có mặt trong MỌI khóa*.\n- **Tập Trung gian ($TG$):** Các thuộc tính xuất hiện ở **cả vế trái lẫn vế phải** của $F$.\n- **Tập Đích:** Các thuộc tính chỉ xuất hiện ở vế phải → *không bao giờ nằm trong khóa ứng viên*.\n\n**Các bước tìm khóa:**\n1. Tính $(TN)^+$. Nếu $(TN)^+ = U$ thì $TN$ là **khóa ứng viên duy nhất** → dừng!\n2. Ngược lại, lần lượt ghép $TN$ với từng tập con $X_i \\subseteq TG$ (từ nhỏ đến lớn) và kiểm tra $(TN \\cup X_i)^+ = U$. Loại bỏ mọi siêu khóa chứa khóa nhỏ hơn đã tìm thấy.\n\n## 3. Phủ Tối thiểu (*Minimal / Canonical Cover*, Mục 5.10)\n\n**Phủ tối thiểu $F_{\\min}$** là tập phụ thuộc hàm tương đương với $F$ nhưng gọn nhẹ nhất, chuẩn bị cho bước chuẩn hóa CSDL ở Chương 6, gồm **3 bước**:\n1. **Tách vế phải:** Đưa mọi phụ thuộc hàm về dạng vế phải chỉ có **1 thuộc tính đơn** ($X \\rightarrow A$).\n2. **Loại thuộc tính dư ở vế trái:** Với $XA \\rightarrow B$, kiểm tra xem $B \\in X^+$ không; nếu có thì bỏ $A$.\n3. **Loại phụ thuộc hàm dư thừa:** Thử bỏ từng phụ thuộc hàm $X \\rightarrow A$ ra khỏi $F$; nếu tính $X^+$ theo phần còn lại vẫn chứa $A$ thì phụ thuộc hàm đó dư thừa và bị loại bỏ.\n\n> [!EXAMPLE] Ví dụ thực tế 2 — Tìm Khóa Ứng viên & Tính Bao đóng\n> Cho lược đồ $R(A, B, C, D, E)$ với $F = \\{A \\rightarrow B,\\ BC \\rightarrow D,\\ D \\rightarrow E\\}$.\n> - Phân nhóm thuộc tính: Vế trái có $\\{A, B, C, D\\}$, vế phải có $\\{B, D, E\\}$.\n> - **Tập Nguồn ($TN$):** Các thuộc tính không nằm ở vế phải $= \\{A, C\\}$.\n> - Kiểm tra bao đóng của $TN = \\{A, C\\}$:\n>   - Bước 0: $(AC)^+ = \\{A, C\\}$\n>   - Dùng $A \\rightarrow B$: $(AC)^+ = \\{A, B, C\\}$\n>   - Dùng $BC \\rightarrow D$ (vì $BC \\subseteq \\{A, B, C\\}$): $(AC)^+ = \\{A, B, C, D\\}$\n>   - Dùng $D \\rightarrow E$: $(AC)^+ = \\{A, B, C, D, E\\} = U$.\n> - **Kết luận:** Vì $(AC)^+ = U$, tập **$AC$ là khóa ứng viên duy nhất** của lược đồ $R$.\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Ràng buộc toàn vẹn không chỉ là lý thuyết toán học mà là lá chắn chống thất thoát tài chính thực tế. Tại các tổ chức tín dụng và doanh nghiệp niêm yết Việt Nam triển khai chuẩn quản trị rủi ro và kiểm toán hệ thống CNTT (theo **Thông tư 09/2020/TT-NHNN** của Ngân hàng Nhà nước về an toàn hệ thống thông tin trong hoạt động ngân hàng), việc kiểm soát toàn vẹn dữ liệu giao dịch (*Data Integrity*) ngay tại tầng CSDL bằng khóa chính, khóa ngoại và ràng buộc kiểm tra là tiêu chí bắt buộc trong kiểm toán định kỳ.\n> Nguồn: Ngân hàng Nhà nước Việt Nam (2020), Thông tư số 09/2020/TT-NHNN quy định về an toàn hệ thống thông tin trong hoạt động ngân hàng.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Khi tách phụ thuộc hàm bằng **Luật Tách (Decomposition)**, sinh viên hay mắc sai lầm nghiêm trọng: tách **vế trái** (suy từ $AB \\rightarrow C$ ra $A \\rightarrow C$ — **SAI HOÀN TOÀN**!). Luật Tách chỉ áp dụng cho **vế phải** ($A \\rightarrow BC \\implies A \\rightarrow B$ và $A \\rightarrow C$). Nếu bỏ bớt thuộc tính vế trái mà không kiểm tra bao đóng, bạn sẽ làm hỏng ngữ nghĩa khóa của bảng!\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Bài tập tính bao đóng và tìm khóa ứng viên: [Database Design — 2nd Edition (OTL)](https://open.umn.edu/opentextbooks/textbooks/database-design-2nd-edition).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i05_fc",
      "moduleId": "dbe_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Ràng buộc Toàn vẹn & Phụ thuộc Hàm (6 thẻ)",
      "summary": "Ôn nhanh 3 yếu tố RBTV, Armstrong, Bao đóng X+, Tìm khóa TN/TG và Phủ tối thiểu.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dbe_fc5_1",
            "front": "3 yếu tố cấu thành một Ràng buộc toàn vẹn (RBTV)",
            "back": "1. Bối cảnh (các bảng liên quan); 2. Nội dung (điều kiện logic cần thỏa); 3. Bảng tầm ảnh hưởng (INSERT/UPDATE/DELETE có thể gây vi phạm)."
          },
          {
            "id": "dbe_fc5_2",
            "front": "3 luật gốc trong Hệ tiên đề Armstrong",
            "back": "1. Phản xạ (Y ⊆ X ⇒ X → Y); 2. Tăng trưởng (X → Y ⇒ XZ → YZ); 3. Bắc cầu (X → Y và Y → Z ⇒ X → Z)."
          },
          {
            "id": "dbe_fc5_3",
            "front": "Bao đóng tập thuộc tính X+ dùng để kiểm tra điều gì?",
            "back": "1. Kiểm tra X → Y có suy ra được không (Y ⊆ X+); 2. Kiểm tra X có phải Siêu khóa của R(U) không (X+ = U)."
          },
          {
            "id": "dbe_fc5_4",
            "front": "Tập Nguồn (TN) trong thuật toán tìm khóa là gì?",
            "back": "Các thuộc tính chỉ xuất hiện ở vế trái hoặc không xuất hiện trong tập F — chúng BẮT BUỘC phải có mặt trong mọi khóa ứng viên."
          },
          {
            "id": "dbe_fc5_5",
            "front": "Luật Tách (Decomposition) áp dụng cho vế nào của X → Y?",
            "back": "CHỈ áp dụng cho VẾ PHẢI (X → YZ ⇒ X → Y và X → Z). Tuyệt đối không được tự ý tách vế trái!"
          },
          {
            "id": "dbe_fc5_6",
            "front": "3 bước tìm Phủ tối thiểu (Minimal Cover)",
            "back": "1. Tách vế phải thành từng thuộc tính đơn; 2. Loại thuộc tính dư ở vế trái; 3. Loại phụ thuộc hàm dư thừa trong tập F."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i05_quiz",
      "moduleId": "dbe_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 5: Ràng buộc Toàn vẹn & Phụ thuộc Hàm (6 câu • 10 phút)",
      "summary": "Kiểm tra RBTV, Hệ tiên đề Armstrong, tính bao đóng X+ và tìm khóa ứng viên.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "dbe_q5_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Ba luật gốc (đúng và đầy đủ) trong Hệ tiên đề Armstrong gồm những luật nào?",
            "options": [
              {
                "id": "a",
                "text": "Phản xạ (Reflexivity), Tăng trưởng (Augmentation), Bắc cầu (Transitivity)"
              },
              {
                "id": "b",
                "text": "Chọn, Chiếu, Kết nối"
              },
              {
                "id": "c",
                "text": "Thêm, Sửa, Xóa"
              },
              {
                "id": "d",
                "text": "1NF, 2NF, 3NF"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hệ tiên đề Armstrong gồm 3 luật gốc: Phản xạ, Tăng trưởng và Bắc cầu; các luật Hợp/Tách/Bắc cầu giả được suy ra từ chúng."
          },
          {
            "id": "dbe_q5_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Ràng buộc \"Ngày giao hàng phải lớn hơn hoặc bằng Ngày đặt hàng\" trong cùng một bảng DON_HANG thuộc loại ràng buộc toàn vẹn nào?",
            "options": [
              {
                "id": "a",
                "text": "Ràng buộc toàn vẹn liên thuộc tính trên 1 quan hệ (Tuple-level)"
              },
              {
                "id": "b",
                "text": "Toàn vẹn tham chiếu liên bảng"
              },
              {
                "id": "c",
                "text": "Phụ thuộc hàm bắc cầu"
              },
              {
                "id": "d",
                "text": "Tích Đề-các"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ràng buộc so sánh giá trị giữa hai cột NgayGiao và NgayDat trong cùng một dòng là RBTV liên thuộc tính nội bảng."
          },
          {
            "id": "dbe_q5_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Phát biểu suy diễn phụ thuộc hàm nào sau đây là SAI về mặt logic?",
            "options": [
              {
                "id": "a",
                "text": "Từ AB → C suy ra A → C"
              },
              {
                "id": "b",
                "text": "Từ A → BC suy ra A → B và A → C"
              },
              {
                "id": "c",
                "text": "Từ A → B và B → C suy ra A → C"
              },
              {
                "id": "d",
                "text": "Từ A → B suy ra AC → BC"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Không được phép tự ý tách vế trái: việc cặp (MaDH, MaSP) xác định SoLuong không có nghĩa chỉ riêng MaDH xác định được SoLuong."
          },
          {
            "id": "dbe_q5_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Trong lược đồ $R(U)$, điều kiện cần và đủ để tập thuộc tính $X$ là một Siêu khóa (Superkey) của $R$ là gì?",
            "options": [
              {
                "id": "a",
                "text": "Bao đóng $X^+ = U$ (xác định được toàn bộ thuộc tính của bảng)"
              },
              {
                "id": "b",
                "text": "Bao đóng $X^+ = \\emptyset$"
              },
              {
                "id": "c",
                "text": "$X$ chỉ xuất hiện ở vế phải của mọi phụ thuộc hàm"
              },
              {
                "id": "d",
                "text": "$X$ có đúng 1 thuộc tính"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "X là siêu khóa khi và chỉ khi từ X có thể xác định hàm toàn bộ tập thuộc tính U của quan hệ (X+ = U)."
          },
          {
            "id": "dbe_q5_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Cho lược đồ $R(A, B, C, D)$ với $F = \\{A \\rightarrow B,\\ B \\rightarrow C,\\ C \\rightarrow D\\}$. Bao đóng $(A)^+$ bằng tập nào?",
            "options": [
              {
                "id": "a",
                "text": "{A, B, C, D}"
              },
              {
                "id": "b",
                "text": "{A, B}"
              },
              {
                "id": "c",
                "text": "{A, C}"
              },
              {
                "id": "d",
                "text": "{B, C, D}"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bắt đầu {A} → dùng A→B được {A,B} → dùng B→C được {A,B,C} → dùng C→D được {A,B,C,D}."
          },
          {
            "id": "dbe_q5_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Cho lược đồ $R(A, B, C, D)$ với $F = \\{AB \\rightarrow C,\\ C \\rightarrow D,\\ D \\rightarrow B\\}$. Tất cả các khóa ứng viên của $R$ là gì?",
            "options": [
              {
                "id": "a",
                "text": "AB, AC và AD"
              },
              {
                "id": "b",
                "text": "Chỉ duy nhất AB"
              },
              {
                "id": "c",
                "text": "Chỉ duy nhất A"
              },
              {
                "id": "d",
                "text": "BC và CD"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tập Nguồn TN = {A} (không nằm vế phải), A+ = {A} ≠ U. Ghép với TG = {B,C,D}: (AB)+ = U, (AC)+ = {A,C,D,B} = U, (AD)+ = {A,D,B,C} = U. Vậy có 3 khóa: AB, AC, AD."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=vGaqNljU60Y",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i06_art1",
      "moduleId": "dbe_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Các Dị thường Dữ liệu & Dạng chuẩn 1NF, 2NF, 3NF, BCNF",
      "summary": "Video CodeSnapX + Đặt vấn đề dị thường thêm/sửa/xóa và tiêu chuẩn nhận diện 1NF, 2NF, 3NF, Boyce-Codd (BCNF).",
      "contentText": "> **Câu hỏi trọng tâm:** *Vì sao một bảng dữ liệu gom quá nhiều thông tin lại gây ra dị thường thêm, sửa, xóa — và làm thế nào kiểm tra chính xác một bảng đang đạt dạng chuẩn 1NF, 2NF, 3NF hay BCNF?*\n\n## 1. Đặt vấn đề: Dư thừa & Ba Dị thường Dữ liệu (Mục 6.1)\n\nGiả sử một công ty gộp chung thông tin đơn hàng, khách hàng và sản phẩm vào một bảng duy nhất `BAN_HANG(MaDH, MaSP, TenSP, MaKH, TenKH, TinhThanh, SoLuong)`. Thiết kế \"dồn hết vào 1 bảng\" này gây ra **ba dị thường (*Anomalies*)** nghiêm trọng:\n- **Dị thường Thêm (*Insertion Anomaly*):** Không thể thêm một sản phẩm mới chưa có ai mua vì `MaDH` thuộc khóa chính không được để `NULL`.\n- **Dị thường Cập nhật (*Update Anomaly*):** Khách hàng A đã mua 50 đơn hàng; khi khách đổi `TinhThanh`, nếu chỉ sửa 49 dòng và sót 1 dòng, CSDL lập tức bị mâu thuẫn.\n- **Dị thường Xóa (*Deletion Anomaly*):** Khi hủy đơn hàng duy nhất có chứa một sản phẩm mới, thông tin về sản phẩm đó cũng bị xóa sổ hoàn toàn khỏi hệ thống!\n\n**Chuẩn hóa (*Normalization*)** là kỹ thuật phân rã lược đồ bảng lớn thành các bảng nhỏ gọn, sạch phụ thuộc dư thừa để triệt tiêu cả ba dị thường trên.\n\n## 2. Hệ thống 4 Dạng chuẩn Cốt lõi: 1NF → 2NF → 3NF → BCNF (Mục 6.2 – 6.5)\n\n*(Quy ước: thuộc tính nằm trong ít nhất 1 khóa ứng viên gọi là **thuộc tính khóa**; thuộc tính không nằm trong khóa ứng viên nào gọi là **thuộc tính không khóa**.)*\n\n| Dạng chuẩn | Điều kiện bắt buộc | Dạng vi phạm bị loại bỏ |\n| :--- | :--- | :--- |\n| **1NF (*Dạng chuẩn 1*)** | Mọi ô dữ liệu đều chứa giá trị **nguyên tố (*atomic*)** — không có mảng, danh sách phẩy hoặc nhóm lặp | Cột `DanhSachSP = 'Áo, Quần, Mũ'` trong 1 ô |\n| **2NF (*Dạng chuẩn 2*)** | Đạt **1NF** và mọi thuộc tính không khóa **phụ thuộc hàm đầy đủ** vào toàn bộ khóa chính (không phụ thuộc bộ phận) | **Phụ thuộc bộ phận (*Partial Dependency*):** chỉ xảy ra khi khóa chính là **khóa phức hợp** (VD: `(MaDH, MaSP)` mà `TenSP` chỉ phụ thuộc `MaSP`) |\n| **3NF (*Dạng chuẩn 3*)** | Đạt **2NF** và không có thuộc tính không khóa nào phụ thuộc **bắc cầu** vào khóa chính ($K \\rightarrow A \\rightarrow B$ với $A, B$ không khóa) | **Phụ thuộc bắc cầu (*Transitive Dependency*):** VD: `MaDH → MaKH → TenKH` trong bảng đơn hàng |\n| **BCNF (*Boyce-Codd*)** | Đạt **3NF** và với **mọi phụ thuộc hàm không tầm thường** $X \\rightarrow Y$, vế trái **$X$ bắt buộc phải là Siêu khóa** | Xử lý trường hợp chặt hơn 3NF khi có nhiều khóa ứng viên giao nhau mà thuộc tính khóa phụ thuộc vào tập không phải siêu khóa |\n\n> [!EXAMPLE] Ví dụ thực tế 1 — Kiểm tra Dạng chuẩn cho Bảng `CHI_TIET_BAN_HANG`\n> Xét lược đồ $R(\text{MaDH}, \text{MaSP}, \text{TenSP}, \text{MaKH}, \text{TenKH}, \text{SoLuong})$ với khóa chính $(\text{MaDH}, \text{MaSP})$ và $F = \\{\\text{MaSP} \\rightarrow \\text{TenSP},\\ \\text{MaDH} \\rightarrow \\text{MaKH},\\ \\text{MaKH} \\rightarrow \\text{TenKH},\\ (\\text{MaDH}, \\text{MaSP}) \\rightarrow \\text{SoLuong}\\}$:\n> - **Kiểm tra 1NF:** Giả sử mỗi ô chứa 1 giá trị đơn → Đạt **1NF**.\n> - **Kiểm tra 2NF:** Thấy $\\text{MaSP} \\rightarrow \\text{TenSP}$ và $\\text{MaDH} \\rightarrow \\text{MaKH}$ là **phụ thuộc bộ phận** (chỉ phụ thuộc 1 phần của khóa phức hợp $(\\text{MaDH}, \\text{MaSP})$) → **Vi phạm 2NF**!\n> - **Kết luận:** Dạng chuẩn cao nhất hiện tại của bảng chỉ là **1NF**; cần phân rã để loại bỏ phụ thuộc bộ phận và phụ thuộc bắc cầu $\\text{MaDH} \\rightarrow \\text{MaKH} \\rightarrow \\text{TenKH}$.\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Chương 12 về Chuẩn hóa 1NF–BCNF: [Database Design — 2nd Edition (OTL)](https://open.umn.edu/opentextbooks/textbooks/database-design-2nd-edition).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=ICZVYMUoNlE",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i06_art2",
      "moduleId": "dbe_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Thuật toán Phân rã Lược đồ & Thực hành Thiết kế CSDL trên MySQL/SQL Server",
      "summary": "Video Tech_World + Hai tiêu chuẩn phân rã (Kết nối không mất thông tin & Bảo toàn phụ thuộc hàm), cân bằng Chuẩn hóa vs Phi chuẩn hóa và triển khai dự án.",
      "contentText": "> **Câu hỏi trọng tâm:** *Làm thế nào để phân rã một lược đồ CSDL về chuẩn 3NF/BCNF đảm bảo kết nối không mất thông tin (Lossless Join), và khi nào trong thực tế kinh tế doanh nghiệp lại cân nhắc phi chuẩn hóa có kiểm soát?*\n\n## 1. Chuẩn hóa & Phân rã Lược đồ CSDL (Mục 6.6)\n\nKhi tách một bảng lớn $R$ thành các bảng nhỏ $R_1, R_2, \\dots, R_k$, phép phân rã chỉ đạt chuẩn kỹ thuật nếu thỏa mãn hai tiêu chí vàng:\n1. **Kết nối không mất thông tin (*Lossless-Join Decomposition*):** Khi nối tự nhiên các bảng con trở lại ($R_1 \\bowtie R_2 \\bowtie \\dots \\bowtie R_k = R$), ta thu lại **chính xác 100% các dòng ban đầu**, không sinh ra bộ giả (*spurious tuples*). Với phân rã 2 bảng $R_1, R_2$, điều kiện đủ là phần giao $R_1 \\cap R_2$ phải là khóa của ít nhất một trong hai bảng ($R_1 \\cap R_2 \\rightarrow R_1$ hoặc $R_1 \\cap R_2 \\rightarrow R_2$).\n2. **Bảo toàn phụ thuộc hàm (*Dependency Preservation*):** Mọi quy tắc nghiệp vụ trong tập $F$ ban đầu vẫn có thể kiểm tra trực tiếp trên từng bảng con mà không cần `JOIN` tốn kém.\n   - **Thuật toán tổng hợp 3NF** luôn đảm bảo đạt đồng thời **cả hai** tính chất (*Lossless Join* + *Bảo toàn phụ thuộc hàm*).\n   - **Phân rã BCNF** luôn đảm bảo *Lossless Join*, nhưng trong một số ít trường hợp có thể không bảo toàn được một phụ thuộc hàm nào đó — khi ấy kỹ sư thường dừng ở **3NF** trong hệ thống giao dịch OLTP.\n\n## 2. Quy trình 5 Bước Thực hành Thiết kế CSDL Kinh tế (Tuần 7 — 60 giờ)\n\n1. **Khảo sát & Chuẩn hóa:** Thu thập biểu mẫu thực tế (hóa đơn, phiếu nhập kho, hồ sơ khách hàng) → chuyển thành các bảng đạt tối thiểu **3NF**.\n2. **Cài đặt DDL & Ràng buộc:** Chạy script `CREATE TABLE` với `PRIMARY KEY`, `FOREIGN KEY`, `CHECK`, `UNIQUE` trên **MySQL Workbench** hoặc **SQL Server Management Studio (SSMS)**.\n3. **Đánh chỉ mục (*Indexing*) & Tối ưu truy vấn:** Tạo `INDEX` trên các cột thường xuyên dùng trong `JOIN`, `WHERE`, `ORDER BY` (ví dụ `NgayDat`, `MaKH`).\n4. **Cân nhắc Phi chuẩn hóa có kiểm soát (*Denormalization*):** Trong kho dữ liệu báo cáo (**OLAP / Data Warehouse**), người ta có thể lưu sẵn bảng tổng hợp doanh thu theo tháng để dashboard Power BI tải tức thì thay vì `JOIN` 8 bảng mỗi lần mở.\n5. **Phân quyền & Đạo đức Dữ liệu (CLO5):** Không cấp quyền `root/sa` cho ứng dụng; tạo tài khoản riêng theo nguyên tắc đặc quyền tối thiểu (`GRANT SELECT ON ...`), mã hóa mật khẩu người dùng và tuân thủ bảo vệ dữ liệu cá nhân.\n\n> [!EXAMPLE] Ví dụ thực tế 2 — Phân rã Bảng `CHI_TIET_BAN_HANG` từ 1NF lên chuẩn 3NF/BCNF\n> Tiếp nối Ví dụ 1 với $R(\\text{MaDH}, \\text{MaSP}, \\text{TenSP}, \\text{MaKH}, \\text{TenKH}, \\text{SoLuong})$:\n> - **Bước 1 (Tách lên 2NF — loại bỏ phụ thuộc bộ phận):**\n>   - $R_1(\\underline{\\text{MaSP}}, \\text{TenSP})$\n>   - $R_2(\\underline{\\text{MaDH}}, \\text{MaKH}, \\text{TenKH})$\n>   - $R_3(\\underline{\\text{MaDH}, \\text{MaSP}}, \\text{SoLuong})$\n> - **Bước 2 (Tách $R_2$ lên 3NF/BCNF — loại bỏ phụ thuộc bắc cầu $\\text{MaDH} \\rightarrow \\text{MaKH} \\rightarrow \\text{TenKH}$):**\n>   - $R_{2a}(\\underline{\\text{MaKH}}, \\text{TenKH})$\n>   - $R_{2b}(\\underline{\\text{MaDH}}, \\text{MaKH})$ *(FK `MaKH` tham chiếu $R_{2a}$)*\n> - **Kiểm tra:** Cả 4 bảng ($R_1, R_{2a}, R_{2b}, R_3$) đều có mọi vế trái của phụ thuộc hàm là khóa chính → **Đạt chuẩn BCNF**, kết nối không mất thông tin và bảo toàn toàn bộ phụ thuộc hàm!\n\n> [!TIP] Góc nhìn Việt Nam & Kinh tế số\n> Khi xây dựng CSDL chứa thông tin khách hàng, số điện thoại, CCCD hay lịch sử giao dịch tài chính tại Việt Nam, doanh nghiệp và sinh viên làm dự án phải tuân thủ **Nghị định số 13/2023/NĐ-CP của Chính phủ về Bảo vệ dữ liệu cá nhân** (hiệu lực từ 01/7/2023). Thiết kế chuẩn hóa tách riêng bảng định danh nhạy cảm (`KHACH_HANG_PII`) với bảng giao dịch phân tích (`GIAO_DICH`) giúp dễ dàng phân quyền, ẩn danh hóa dữ liệu (*data anonymization*) khi phân tích marketing và đáp ứng quyền yêu cầu xóa dữ liệu của khách hàng.\n> Nguồn: Chính phủ Việt Nam (2023), Nghị định số 13/2023/NĐ-CP về Bảo vệ dữ liệu cá nhân.\n\n> [!WARNING] Lỗi hay gặp khi đi thi\n> Rất nhiều sinh viên nghĩ rằng cứ **càng tách nhiều bảng càng tốt**. Thực tế, tách bảng tùy tiện không giữ lại khóa chung sẽ gây **mất thông tin khi kết nối (*lossy join*)** — nối lại sinh ra hàng loạt dòng dữ liệu sai sự thật! Ngoài ra, nếu một bảng đã đạt 1NF và **khóa chính chỉ gồm 1 thuộc tính đơn** thì bảng đó **tự động đạt 2NF** (vì không thể có phụ thuộc bộ phận vào 1 cột duy nhất).\n\n---\n### Nguồn học liệu mở đọc thêm (OER)\n- Thực hành thiết kế, chuẩn hóa và tối ưu hóa: [MySQL 8.4 Reference Manual](https://dev.mysql.com/doc/refman/8.4/en/) và [SQLite Documentation](https://www.sqlite.org/docs.html).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i06_fc",
      "moduleId": "dbe_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Chuẩn hóa Dữ liệu 1NF–BCNF (6 thẻ)",
      "summary": "Ôn nhanh 3 dị thường dữ liệu, 1NF/2NF/3NF/BCNF, Lossless Join và Denormalization.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "dbe_fc6_1",
            "front": "3 loại dị thường dữ liệu khi bảng chưa chuẩn hóa",
            "back": "Dị thường Thêm (Insertion), Dị thường Cập nhật (Update) và Dị thường Xóa (Deletion)."
          },
          {
            "id": "dbe_fc6_2",
            "front": "Điều kiện đạt Dạng chuẩn 1 (1NF)",
            "back": "Mọi ô trong bảng chỉ chứa giá trị nguyên tố (atomic), không chứa danh sách nhiều giá trị hay nhóm thuộc tính lặp."
          },
          {
            "id": "dbe_fc6_3",
            "front": "Điều kiện đạt Dạng chuẩn 2 (2NF)",
            "back": "Đạt 1NF và không có thuộc tính không khóa nào phụ thuộc bộ phận vào một phần của khóa chính phức hợp."
          },
          {
            "id": "dbe_fc6_4",
            "front": "Điều kiện đạt Dạng chuẩn 3 (3NF)",
            "back": "Đạt 2NF và không có thuộc tính không khóa nào phụ thuộc bắc cầu vào khóa chính (K → A → B)."
          },
          {
            "id": "dbe_fc6_5",
            "front": "Điều kiện đạt Dạng chuẩn Boyce-Codd (BCNF)",
            "back": "Với mọi phụ thuộc hàm không tầm thường X → Y, vế trái X bắt buộc phải là một Siêu khóa của bảng."
          },
          {
            "id": "dbe_fc6_6",
            "front": "Kết nối không mất thông tin (Lossless-Join Decomposition)",
            "back": "Phép phân rã đảm bảo khi nối tự nhiên các bảng con trở lại sẽ thu đúng 100% các dòng ban đầu, không sinh dòng giả (spurious tuples)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i06_quiz",
      "moduleId": "dbe_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Quiz Chương 6: Chuẩn hóa Dữ liệu (6 câu • 10 phút)",
      "summary": "Kiểm tra nhận diện dị thường dữ liệu, xác định dạng chuẩn 1NF–BCNF và phân rã không mất thông tin.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "dbe_q6_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Một bảng chứa cột SoDienThoai lưu giá trị \"0901234567, 0987654321\" trong cùng một ô. Bảng này vi phạm trực tiếp dạng chuẩn nào?",
            "options": [
              {
                "id": "a",
                "text": "Dạng chuẩn 1 (1NF) vì giá trị không nguyên tố"
              },
              {
                "id": "b",
                "text": "Chỉ vi phạm BCNF nhưng đã đạt 3NF"
              },
              {
                "id": "c",
                "text": "Không vi phạm dạng chuẩn nào"
              },
              {
                "id": "d",
                "text": "Vi phạm Luật Phản xạ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "1NF yêu cầu mỗi ô chỉ lưu đúng một giá trị nguyên tố (atomic), không chứa danh sách phân cách bằng dấu phẩy."
          },
          {
            "id": "dbe_q6_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "Phụ thuộc bắc cầu (Transitive Dependency: $K \\rightarrow A \\rightarrow B$ với $A, B$ không khóa) là dạng vi phạm bị loại bỏ ở dạng chuẩn nào?",
            "options": [
              {
                "id": "a",
                "text": "Dạng chuẩn 3 (3NF)"
              },
              {
                "id": "b",
                "text": "Dạng chuẩn 1 (1NF)"
              },
              {
                "id": "c",
                "text": "Mô hình ER"
              },
              {
                "id": "d",
                "text": "Phép Chiếu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "3NF yêu cầu đạt 2NF và loại bỏ hoàn toàn phụ thuộc hàm bắc cầu giữa các thuộc tính không khóa."
          },
          {
            "id": "dbe_q6_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Nếu một bảng đã đạt 1NF và có khóa chính chỉ gồm duy nhất 1 cột (ví dụ MaNV), ta có thể kết luận chắc chắn điều gì về 2NF?",
            "options": [
              {
                "id": "a",
                "text": "Bảng chắc chắn đã đạt 2NF vì không thể có phụ thuộc bộ phận vào khóa 1 cột"
              },
              {
                "id": "b",
                "text": "Bảng chắc chắn vi phạm 2NF"
              },
              {
                "id": "c",
                "text": "Bảng chắc chắn đạt luôn BCNF"
              },
              {
                "id": "d",
                "text": "Cần thêm 2 cột nữa vào khóa chính"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phụ thuộc bộ phận chỉ xuất hiện khi khóa chính gồm từ 2 cột trở lên; khóa 1 cột luôn tự động đạt 2NF (nhưng vẫn có thể vi phạm 3NF)."
          },
          {
            "id": "dbe_q6_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "Điều kiện cốt lõi để một bảng đạt Dạng chuẩn Boyce-Codd (BCNF) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Với mọi phụ thuộc hàm không tầm thường $X \\rightarrow Y$, vế trái $X$ phải là một Siêu khóa"
              },
              {
                "id": "b",
                "text": "Bảng chỉ được có tối đa 3 cột"
              },
              {
                "id": "c",
                "text": "Bảng không được có khóa ngoại"
              },
              {
                "id": "d",
                "text": "Mọi cột đều phải có kiểu dữ liệu số nguyên"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "BCNF siết chặt 3NF bằng quy tắc duy nhất: mọi vế trái của phụ thuộc hàm không tầm thường đều phải là siêu khóa."
          },
          {
            "id": "dbe_q6_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Bảng NHAN_VIEN(MaNV, HoTen, MaPhong, TenPhong, TruongPhong) có khóa chính MaNV và các phụ thuộc hàm: MaNV → HoTen, MaPhong; MaPhong → TenPhong, TruongPhong. Bảng này đang ở dạng chuẩn cao nhất nào và cần tách ra sao?",
            "options": [
              {
                "id": "a",
                "text": "Đạt 2NF (vi phạm 3NF do MaNV → MaPhong → TenPhong); cần tách thành NHAN_VIEN(MaNV, HoTen, MaPhong) và PHONG_BAN(MaPhong, TenPhong, TruongPhong)"
              },
              {
                "id": "b",
                "text": "Đã đạt BCNF nên không cần tách"
              },
              {
                "id": "c",
                "text": "Vi phạm 1NF vì có 5 cột"
              },
              {
                "id": "d",
                "text": "Xóa bỏ cột MaPhong khỏi cả hai bảng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khóa 1 cột nên đạt 2NF, nhưng MaPhong → TenPhong, TruongPhong là phụ thuộc bắc cầu nên vi phạm 3NF; tách bảng PHONG_BAN với khóa MaPhong đưa lược đồ lên BCNF."
          },
          {
            "id": "dbe_q6_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "Phân rã bảng $R(A, B, C)$ thành $R_1(A, B)$ và $R_2(B, C)$ với $F = \\{B \\rightarrow C\\}$ có đảm bảo kết nối không mất thông tin (Lossless Join) không?",
            "options": [
              {
                "id": "a",
                "text": "Có, vì phần giao $R_1 \\cap R_2 = \\{B\\}$ xác định được $R_2$ ($B \\rightarrow BC$)"
              },
              {
                "id": "b",
                "text": "Không, vì $A$ không nằm trong $R_2$"
              },
              {
                "id": "c",
                "text": "Không, vì mọi phép phân rã đều mất dữ liệu"
              },
              {
                "id": "d",
                "text": "Chỉ không mất thông tin khi xóa cột $B$"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Theo định lý Lossless Join cho 2 bảng con, vì R1 ∩ R2 = {B} và B → C (nên B → BC = R2), phép phân rã bảo toàn 100% thông tin."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i06_assign",
      "moduleId": "dbe_m06",
      "itemType": "ASSIGNMENT",
      "title": "Tiểu luận Dự án Cuối kỳ (50%): Xây dựng & Khai thác CSDL Kinh tế chuẩn 3NF/BCNF",
      "summary": "Nộp báo cáo tiểu luận nhóm kèm tệp SQL hoàn chỉnh (DDL, dữ liệu mẫu, 10 truy vấn kinh doanh, chứng minh chuẩn hóa 3NF/BCNF & bảo mật dữ liệu — Rubric 5 tiêu chí).",
      "contentText": "> **Mức dùng AI: AI-1** — Nhóm được sử dụng AI để gợi ý sinh dữ liệu mẫu kiểm thử, rà soát chính tả và kiểm tra cú pháp SQL; toàn bộ kiến trúc ER, chứng minh phụ thuộc hàm – chuẩn hóa 3NF/BCNF và kết quả chụp màn hình chạy thật trên MySQL/SQL Server phải do nhóm tự thực hiện và ghi rõ mục **Khai báo sử dụng AI** cuối tiểu luận. Trích dẫn tài liệu tham khảo theo chuẩn **APA 7**.\n\n## Yêu cầu Tiểu luận Dự án Cuối kỳ (Trọng số 50% — CLO1, CLO2, CLO3, CLO4, CLO5)\n\nHoàn thiện dự án thực hành ngoài (60 giờ) cho bài toán kinh tế số của nhóm, nộp báo cáo tiểu luận (15–20 trang) kèm tệp `.sql` chạy không lỗi gồm 5 phần:\n1. **Phân tích nghiệp vụ & Vai trò dữ liệu (CLO1):** Mô tả quy trình kinh doanh, người dùng cuối và bài toán ra quyết định cần dữ liệu hỗ trợ.\n2. **Thiết kế ER & Chuyển đổi Lược đồ Quan hệ (CLO2):** Sơ đồ ERD hoàn chỉnh và tập lược đồ quan hệ (tối thiểu 6 bảng có khóa chính, khóa ngoại).\n3. **Ràng buộc Toàn vẹn & Chứng minh Chuẩn hóa 3NF/BCNF (CLO1, CLO4):** Liệt kê phụ thuộc hàm, tính bao đóng/tìm khóa cho ít nhất 2 bảng phức tạp và chứng minh toàn bộ lược đồ đạt chuẩn 3NF/BCNF không mất thông tin.\n4. **Triển khai SQL & 10 Truy vấn Phân tích Kinh tế (CLO3, CLO4):** Tệp script DDL + DML (tối thiểu 15 dòng/bảng) + 10 truy vấn thực tế (gồm `INNER/LEFT JOIN`, `GROUP BY/HAVING`, `Subquery`, `VIEW`) kèm ảnh chụp kết quả chạy thật trên MySQL hoặc SQL Server.\n5. **Bảo mật & Đạo đức Dữ liệu (CLO5):** Đề xuất phân quyền tài khoản (`GRANT/REVOKE`), chính sách sao lưu và tuân thủ Nghị định 13/2023/NĐ-CP về bảo vệ dữ liệu cá nhân.\n\n*Nộp link PDF Tiểu luận + thư mục chứa tệp `.sql` trên Google Drive/GitHub (chế độ công khai xem).*",
      "config": {
        "maxPoints": 10,
        "submissionHint": "Dán link Google Drive / GitHub chứa Báo cáo Tiểu luận PDF và tệp script .sql...",
        "rubric": [
          {
            "criterion": "Cấu trúc hợp lý (Cân đối, mạch lạc giữa phân tích – thiết kế – thực thi)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Bố cục tiểu luận chuẩn học thuật, mục lục rõ ràng, liên kết chặt chẽ giữa các chương."
          },
          {
            "criterion": "Các nội dung thành phần đầy đủ (ERD, Chuẩn hóa 3NF/BCNF, Script SQL & 10 truy vấn — CLO1, CLO3, CLO4)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Đầy đủ 5 phần yêu cầu, script SQL chạy thực tế trên MySQL/SQL Server không lỗi, minh chứng kết quả rõ ràng."
          },
          {
            "criterion": "Lập luận chặt chẽ, logic (Chứng minh khóa, chuẩn hóa & tối ưu truy vấn — CLO1, CLO4)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Chứng minh phụ thuộc hàm, bao đóng và dạng chuẩn chính xác; truy vấn SQL giải đúng bài toán kinh tế."
          },
          {
            "criterion": "Kết luận, Đề xuất Bảo mật & Đạo đức Dữ liệu (CLO2, CLO5)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Tổng kết phù hợp, đề xuất phân quyền/sao lưu/bảo vệ dữ liệu cá nhân thực tế và có Khai báo AI minh bạch."
          },
          {
            "criterion": "Hình thức trình bày chuẩn mực (Font chữ, căn lề, trích dẫn APA 7, không lỗi chính tả)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Định dạng nhất quán, sơ đồ và ảnh chụp màn hình sắc nét, không lỗi chính tả."
          }
        ]
      },
      "estimatedMinutes": 90,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_dbecon_079767",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-12-25T08:15:00Z",
      "updatedAt": "2026-12-25T08:15:00Z",
      "id": "dbe_i06_final",
      "moduleId": "dbe_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (15 câu bao phủ 6 Chương • 20 phút)",
      "summary": "Bài kiểm tra tổng hợp tính giờ bao phủ toàn bộ 6 Chương và 5 CLOs của học phần Cơ sở dữ liệu trong kinh tế (079767).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "dbe_qf_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "[C1] Trong kiến trúc 3 mức ANSI-SPARC, một cơ sở dữ liệu chuẩn có bao nhiêu lược đồ Mức Khái niệm (Conceptual Schema)?",
            "options": [
              {
                "id": "a",
                "text": "Duy nhất 1 lược đồ Mức Khái niệm mô tả toàn bộ cấu trúc logic của CSDL"
              },
              {
                "id": "b",
                "text": "Mỗi nhân viên có 1 lược đồ Mức Khái niệm riêng"
              },
              {
                "id": "c",
                "text": "Không cần lược đồ Mức Khái niệm"
              },
              {
                "id": "d",
                "text": "Luôn có đúng 10 lược đồ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Một CSDL có 1 lược đồ mức Trong, 1 lược đồ mức Khái niệm và có thể có nhiều lược đồ mức Ngoài (Views)."
          },
          {
            "id": "dbe_qf_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "[C1] Khi doanh nghiệp thêm cột mới vào bảng ở Mức Khái niệm nhưng các ứng dụng đọc qua khung nhìn (View) Mức Ngoài vẫn chạy bình thường, đó là tính chất nào?",
            "options": [
              {
                "id": "a",
                "text": "Độc lập dữ liệu logic (Logical Data Independence)"
              },
              {
                "id": "b",
                "text": "Dị thường cập nhật"
              },
              {
                "id": "c",
                "text": "Phụ thuộc hàm bộ phận"
              },
              {
                "id": "d",
                "text": "Tích Đề-các"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thay đổi cấu trúc logic ở mức Khái niệm mà không làm hỏng các khung nhìn mức Ngoài là Độc lập dữ liệu logic."
          },
          {
            "id": "dbe_qf_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "[C2] Trong sơ đồ ER, tập thực thể không thể tự định danh duy nhất mà phải dựa vào khóa của một thực thể chủ (ví dụ NGUOI_PHU_THUOC của nhân viên) gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Thực thể yếu (Weak Entity)"
              },
              {
                "id": "b",
                "text": "Thực thể mạnh"
              },
              {
                "id": "c",
                "text": "Thuộc tính suy diễn"
              },
              {
                "id": "d",
                "text": "Phủ tối thiểu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thực thể yếu (ký hiệu hình chữ nhật viền đôi) phụ thuộc sự tồn tại và định danh vào thực thể mạnh tương ứng."
          },
          {
            "id": "dbe_qf_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "[C2] Một công ty bảo hiểm thiết kế bảng HOP_DONG. Giá trị \"Tổng phí đã đóng\" có thể cộng trực tiếp từ bảng PHIEU_THU. Trong sơ đồ ER, \"Tổng phí đã đóng\" nên biểu diễn là loại thuộc tính nào?",
            "options": [
              {
                "id": "a",
                "text": "Thuộc tính suy diễn (Derived Attribute — elip nét đứt)"
              },
              {
                "id": "b",
                "text": "Thuộc tính khóa chính"
              },
              {
                "id": "c",
                "text": "Thuộc tính phức hợp bắt buộc tách bảng"
              },
              {
                "id": "d",
                "text": "Khóa ngoại"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giá trị tính được từ dữ liệu giao dịch khác là thuộc tính suy diễn, tránh nhập tay gây sai lệch số liệu tài chính."
          },
          {
            "id": "dbe_qf_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "[C3] Khi chuyển đổi một mối kết hợp M:N giữa SINH_VIEN và KHOA_HOC (có thuộc tính DiemThi) sang Mô hình Quan hệ, kết quả là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tạo bảng trung gian DANG_KY(MaSV, MaKH, DiemThi) với khóa chính (MaSV, MaKH) và 2 khóa ngoại"
              },
              {
                "id": "b",
                "text": "Thêm cột MaKH vào bảng SINH_VIEN là đủ"
              },
              {
                "id": "c",
                "text": "Thêm cột DiemThi vào bảng KHOA_HOC"
              },
              {
                "id": "d",
                "text": "Gộp SINH_VIEN và KHOA_HOC thành 1 bảng duy nhất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mối kết hợp M:N luôn tách thành bảng trung gian chứa cặp khóa chính của hai bảng làm khóa chính phức hợp kèm thuộc tính riêng."
          },
          {
            "id": "dbe_qf_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "[C3] Trong Đại số quan hệ, để tối ưu tốc độ khi cần lấy tên khách hàng ở Hà Nội có đơn hàng trên 10 triệu đồng, trình tối ưu hóa nên làm gì trước?",
            "options": [
              {
                "id": "a",
                "text": "Đẩy phép Chọn (σ) lọc khách Hà Nội và đơn > 10 triệu thực hiện TRƯỚC phép Kết nối (⋈)"
              },
              {
                "id": "b",
                "text": "Tính Tích Đề-các toàn bộ 2 bảng rồi mới lọc sau cùng"
              },
              {
                "id": "c",
                "text": "Xóa toàn bộ chỉ mục của bảng"
              },
              {
                "id": "d",
                "text": "Thực hiện phép Hợp giữa hai bảng khác số cột"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lọc sớm bằng phép Chọn (σ) làm giảm mạnh số dòng tham gia phép Kết nối (⋈), tiết kiệm tối đa RAM và thời gian xử lý."
          },
          {
            "id": "dbe_qf_7",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "[C4] Kiểu dữ liệu SQL nào phù hợp NHẤT để lưu trữ giá bán sản phẩm và tổng doanh thu nhằm tránh sai số làm tròn kế toán?",
            "options": [
              {
                "id": "a",
                "text": "DECIMAL(14, 2) hoặc NUMERIC(14, 2)"
              },
              {
                "id": "b",
                "text": "VARCHAR(50)"
              },
              {
                "id": "c",
                "text": "BOOLEAN"
              },
              {
                "id": "d",
                "text": "DATE"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "DECIMAL/NUMERIC lưu số thập phân chính xác từng chữ số, không bị sai số nhị phân như FLOAT."
          },
          {
            "id": "dbe_qf_8",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "[C4] Thứ tự thực thi logic đúng bên trong hệ quản trị SQL đối với một câu lệnh truy vấn tổng hợp là gì?",
            "options": [
              {
                "id": "a",
                "text": "FROM/JOIN → WHERE → GROUP BY → HAVING → SELECT → ORDER BY"
              },
              {
                "id": "b",
                "text": "SELECT → ORDER BY → FROM → WHERE → GROUP BY"
              },
              {
                "id": "c",
                "text": "HAVING → WHERE → FROM → SELECT"
              },
              {
                "id": "d",
                "text": "ORDER BY → GROUP BY → WHERE → FROM"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "DBMS luôn lấy bảng nguồn (FROM/JOIN), lọc dòng (WHERE), gom nhóm (GROUP BY), lọc nhóm (HAVING), chiếu cột (SELECT) rồi mới sắp xếp (ORDER BY)."
          },
          {
            "id": "dbe_qf_9",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "[C4] Để tìm tất cả khách hàng CHƯA TỪNG đặt đơn hàng nào bằng SQL, câu truy vấn nào chính xác nhất?",
            "options": [
              {
                "id": "a",
                "text": "SELECT kh.MaKH, kh.HoTen FROM KHACH_HANG kh LEFT JOIN DON_HANG dh ON kh.MaKH = dh.MaKH WHERE dh.MaDH IS NULL;"
              },
              {
                "id": "b",
                "text": "SELECT kh.MaKH FROM KHACH_HANG kh INNER JOIN DON_HANG dh ON kh.MaKH = dh.MaKH WHERE dh.MaDH = NULL;"
              },
              {
                "id": "c",
                "text": "DELETE FROM KHACH_HANG WHERE MaKH IS NULL;"
              },
              {
                "id": "d",
                "text": "SELECT * FROM DON_HANG HAVING COUNT(*) = 0;"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "LEFT JOIN giữ toàn bộ khách hàng; những khách không có bản ghi khớp ở bảng DON_HANG sẽ có dh.MaDH IS NULL."
          },
          {
            "id": "dbe_qf_10",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "[C5] Theo Hệ tiên đề Armstrong, nếu có $X \\rightarrow Y$ và $Y \\rightarrow Z$ thì suy ra $X \\rightarrow Z$. Đây là tên của luật nào?",
            "options": [
              {
                "id": "a",
                "text": "Luật Bắc cầu (Transitivity)"
              },
              {
                "id": "b",
                "text": "Luật Phản xạ (Reflexivity)"
              },
              {
                "id": "c",
                "text": "Luật Tăng trưởng (Augmentation)"
              },
              {
                "id": "d",
                "text": "Luật Tách (Decomposition)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "X → Y và Y → Z suy ra X → Z là Luật Bắc cầu trong Hệ tiên đề Armstrong."
          },
          {
            "id": "dbe_qf_11",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "[C5] Cho lược đồ $R(A, B, C, D, E)$ với $F = \\{A \\rightarrow BC,\\ CD \\rightarrow E,\\ B \\rightarrow D\\}$. Bao đóng $(A)^+$ bằng tập nào?",
            "options": [
              {
                "id": "a",
                "text": "{A, B, C, D, E} — suy ra A là khóa ứng viên duy nhất"
              },
              {
                "id": "b",
                "text": "{A, B, C}"
              },
              {
                "id": "c",
                "text": "{A, B, D}"
              },
              {
                "id": "d",
                "text": "{C, D, E}"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "A+ bắt đầu {A} → dùng A→BC được {A,B,C} → dùng B→D được {A,B,C,D} → dùng CD→E được {A,B,C,D,E} = U."
          },
          {
            "id": "dbe_qf_12",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "content": "[C6] Khi xóa đơn hàng cuối cùng của một sản phẩm khiến toàn bộ thông tin về sản phẩm đó cũng biến mất khỏi CSDL, đây là dị thường nào?",
            "options": [
              {
                "id": "a",
                "text": "Dị thường Xóa (Deletion Anomaly)"
              },
              {
                "id": "b",
                "text": "Dị thường Thêm"
              },
              {
                "id": "c",
                "text": "Độc lập dữ liệu vật lý"
              },
              {
                "id": "d",
                "text": "Toàn vẹn thực thể"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dị thường Xóa xảy ra khi việc xóa một sự kiện làm mất oan thông tin của thực thể độc lập lưu gộp trong cùng bảng."
          },
          {
            "id": "dbe_qf_13",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "[C6] Lược đồ $R(MaSV, MaMH, TenMH, Diem)$ có khóa chính $(MaSV, MaMH)$ và phụ thuộc hàm $MaMH \\rightarrow TenMH$. Lược đồ này vi phạm dạng chuẩn nào đầu tiên?",
            "options": [
              {
                "id": "a",
                "text": "Vi phạm 2NF vì TenMH phụ thuộc bộ phận vào một phần khóa chính (MaMH)"
              },
              {
                "id": "b",
                "text": "Đã đạt chuẩn BCNF"
              },
              {
                "id": "c",
                "text": "Vi phạm 1NF vì có 4 cột"
              },
              {
                "id": "d",
                "text": "Đạt 3NF nhưng vi phạm BCNF"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "TenMH là thuộc tính không khóa nhưng chỉ phụ thuộc vào MaMH (tập con thực sự của khóa chính phức hợp) → vi phạm 2NF."
          },
          {
            "id": "dbe_qf_14",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "content": "[C6] Điểm mạnh của thuật toán tổng hợp 3NF so với phân rã BCNF là gì?",
            "options": [
              {
                "id": "a",
                "text": "3NF luôn đảm bảo đồng thời cả Kết nối không mất thông tin (Lossless Join) và Bảo toàn phụ thuộc hàm"
              },
              {
                "id": "b",
                "text": "3NF không cần dùng khóa chính"
              },
              {
                "id": "c",
                "text": "3NF cho phép lưu danh sách nhiều giá trị trong 1 ô"
              },
              {
                "id": "d",
                "text": "BCNF không bao giờ đảm bảo Lossless Join"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mọi lược đồ đều phân rã được về 3NF vừa không mất thông tin vừa bảo toàn phụ thuộc hàm, trong khi BCNF đôi khi phải hy sinh tính bảo toàn phụ thuộc hàm."
          },
          {
            "id": "dbe_qf_15",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "content": "[C6] Khi triển khai CSDL bán lẻ chứa thông tin cá nhân khách hàng tại Việt Nam (theo Nghị định 13/2023/NĐ-CP và đạo đức nghề nghiệp CLO5), thực hành nào là đúng chuẩn?",
            "options": [
              {
                "id": "a",
                "text": "Tách bảng thông tin định danh nhạy cảm, cấp quyền tối thiểu (GRANT SELECT tối thiểu cho phân tích), mã hóa và sao lưu định kỳ"
              },
              {
                "id": "b",
                "text": "Dùng chung tài khoản root không mật khẩu cho mọi nhân viên và thực tập sinh"
              },
              {
                "id": "c",
                "text": "Xuất file Excel chứa CCCD và SĐT khách hàng rồi chia sẻ công khai trên mạng xã hội"
              },
              {
                "id": "d",
                "text": "Tắt toàn bộ khóa ngoại và ràng buộc kiểm tra để nhập dữ liệu nhanh hơn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phân quyền tối thiểu, tách dữ liệu nhạy cảm, mã hóa và sao lưu định kỳ đảm bảo an toàn thông tin và tuân thủ pháp luật bảo vệ dữ liệu cá nhân."
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 5
    }
  ],
  "announcements": [
    {
      "id": "dbe_ann_01",
      "classId": "public_lms_dbecon_079767",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Cơ sở dữ liệu trong kinh tế (079767)",
      "content": "Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.2 (3 Tín chỉ • 6 Chương + 60 giờ Thực hành • Đề cương 079767), tích hợp 12 bài giảng chuyên sâu, 11 video YouTube thực hành ER/Đại số quan hệ/SQL/Chuẩn hóa, 36 Flashcards, 51 câu Quiz tính giờ phân mức nhận thức và 2 bài tập Rubric (Thuyết trình 20% & Tiểu luận Dự án CSDL 50%, AI-1). Chúc bạn học tập hiệu quả!",
      "isPinned": true,
      "createdAt": "2026-12-25T08:15:00Z"
    }
  ]
}
DBECON_SEED_JSON;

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
