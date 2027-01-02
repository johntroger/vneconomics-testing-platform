<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Quản trị dự án (032000)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/projectManagementLmsSeed.ts (10 modules, 50 published items).
 */

function ensureProjectManagementFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_proj_032000';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['prj_i09_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'PROJ_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_proj_032000",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "032000",
    "title": "Quản trị dự án (032000) — Khóa học Mở Miễn phí",
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 032000 • 3 Tín chỉ • 150 giờ • 9 Chương). Trang bị trọn vẹn quy trình quản trị dự án đầu tư và kinh doanh theo chuẩn hiện đại: phân tích các bên liên quan, thẩm định & lựa chọn dự án (NPV, IRR, PP, BCR), thiết kế tổ chức & xây dựng đội ngũ, lập kế hoạch WBS – ngân sách, lập tiến độ CPM/PERT, điều hòa & phân bổ nguồn lực (Crashing), kiểm soát dự án bằng EVM, quản trị rủi ro – hợp đồng và đánh giá kết thúc dự án.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "PROJ01",
    "coverTheme": "sunset-amber",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "45 giờ lý thuyết có hướng dẫn + 105 giờ tự học & nghiên cứu (Tổng 150 giờ • 3 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K2): Vận dụng các công cụ quản trị dự án để nhận diện, phân tích và xây dựng phương án quản lý các bên liên quan trong một dự án cụ thể.",
        "CLO2 (K2, K3, K4): Vận dụng các nguyên tắc và công cụ quản trị dự án để tổ chức, điều phối và kiểm soát các hoạt động thực hiện dự án.",
        "CLO3 (S2): Áp dụng được các chỉ tiêu định tính và định lượng để tính toán lựa chọn dự án.",
        "CLO4 (S2, S3, S4): Ứng dụng được cơ cấu phân chia công việc (WBS) vào việc thiết lập kế hoạch tiến độ dự án công việc.",
        "CLO5 (A2): Tuân thủ các quy định, quy trình và nguyên tắc đạo đức, đồng thời thể hiện tinh thần trách nhiệm trong quản lý và sử dụng các nguồn lực của dự án."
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
          "topic": "Chương 1: Tổng quan về Dự án và Quản trị Dự án",
          "activity": "2 bài giảng + video + 6 Flashcards + Quiz C1 (6 câu)"
        },
        {
          "week": "Tuần 2 (25g)",
          "topic": "Chương 2: Lựa chọn Dự án & Phân tích Rủi ro Đầu tư",
          "activity": "2 bài giảng + video + 6 Flashcards + Quiz C2 (6 câu)"
        },
        {
          "week": "Tuần 3 (25g)",
          "topic": "Chương 3: Thiết kế Tổ chức và Xây dựng Đội ngũ Dự án",
          "activity": "2 bài giảng + video + 6 Flashcards + Quiz C3 (6 câu)"
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Lập Kế hoạch, WBS, Ma trận Trách nhiệm & Ngân sách Dự án",
          "activity": "2 bài giảng + video + 6 Flashcards + Quiz C4 (6 câu)"
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: Lập Tiến độ Dự án (Gantt, AOA/AON, CPM & PERT)",
          "activity": "2 bài giảng + video + 6 Flashcards + Quiz C5 (6 câu)"
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 6: Phân bổ Nguồn lực & Đánh đổi Thời gian – Chi phí (Crashing)",
          "activity": "2 bài giảng + video + 6 Flashcards + Quiz C6 (6 câu)"
        },
        {
          "week": "Tuần 7 (15g)",
          "topic": "Chương 7: Kiểm soát Dự án & Quản trị Giá trị Thu được (EVM)",
          "activity": "2 bài giảng + video + 6 Flashcards + Quiz C7 (6 câu)"
        },
        {
          "week": "Tuần 8 (15g)",
          "topic": "Chương 8: Quản trị Rủi ro và Hợp đồng Dự án",
          "activity": "2 bài giảng + video + 6 Flashcards + Thuyết trình nhóm RUB018b (20%) + Quiz C8"
        },
        {
          "week": "Tuần 9 (10g)",
          "topic": "Chương 9: Đánh giá và Kết thúc Dự án",
          "activity": "2 bài giảng + video + 6 Flashcards + Quiz C9 + Tiểu luận RUB019b (50%) + Đề Tổng hợp (15 câu)"
        }
      ],
      "capstoneScenario": {
        "title": "Đề án Lập Kế hoạch, Tiến độ, Ngân sách & Kiểm soát một Dự án Đầu tư – Kinh doanh Thực tế",
        "description": "Xuyên suốt 9 tuần học, nhóm sinh viên đóng vai trò Ban Quản trị Dự án cho một dự án thực tế tại Việt Nam (mở rộng chuỗi cửa hàng bán lẻ, triển khai hệ thống ERP/TMĐT doanh nghiệp, ra mắt sản phẩm mới hoặc đầu tư trạm sạc/logistics xanh). Nhóm lần lượt thực hiện thẩm định lựa chọn dự án (NPV/IRR/Scoring), thiết kế sơ đồ tổ chức, xây dựng WBS & ma trận RACI, lập sơ đồ mạng CPM/PERT, tối ưu nguồn lực – chi phí, thiết lập hệ thống kiểm soát EVM – ma trận rủi ro – hợp đồng và trình bày báo cáo tổng kết dự án.",
        "deliverables": [
          "Bài Thuyết trình Nhóm Giữa kỳ (RUB018b — 20%, 9 tiêu chí): Trình bày kết quả thẩm định lựa chọn dự án, cơ cấu WBS, tiến độ CPM/PERT và phương án quản trị rủi ro",
          "Tiểu luận Nhóm Cuối kỳ (RUB019b — 50%, 5 tiêu chí): Hồ sơ Kế hoạch Quản trị Dự án toàn diện từ khởi tạo đến đánh giá kết thúc dự án",
          "Đề Ôn tập Tổng hợp Cuối kỳ 15 câu bao phủ toàn bộ 9 Chương & 5 CLOs"
        ]
      },
      "resourcePortals": [
        {
          "name": "Project Management — UMN Open Textbook Library",
          "url": "https://open.umn.edu/opentextbooks/textbooks/project-management",
          "category": "Giáo trình OER"
        },
        {
          "name": "Project Management from Simple to Complex (UMN OTL)",
          "url": "https://open.umn.edu/opentextbooks/textbooks/project-management-from-simple-to-complex",
          "category": "Giáo trình Chuyên sâu"
        },
        {
          "name": "OpenStax — Principles of Management (CC-BY 4.0)",
          "url": "https://openstax.org/details/books/principles-management",
          "category": "Quản trị & Tổ chức"
        },
        {
          "name": "OpenStax — Principles of Finance (NPV, IRR, Capital Budgeting)",
          "url": "https://openstax.org/details/books/principles-finance",
          "category": "Thẩm định Tài chính"
        },
        {
          "name": "OpenStax — Organizational Behavior (Đội ngũ & Lãnh đạo)",
          "url": "https://openstax.org/details/books/organizational-behavior",
          "category": "Đội ngũ Dự án"
        },
        {
          "name": "OpenStax — Business Ethics (Đạo đức & Tuân thủ)",
          "url": "https://openstax.org/details/books/business-ethics",
          "category": "Đạo đức & Hợp đồng"
        }
      ]
    },
    "createdAt": "2026-01-01T00:00:00.000Z",
    "updatedAt": "2026-01-01T00:00:00.000Z"
  },
  "modules": [
    {
      "id": "prj_m00",
      "classId": "public_lms_proj_032000",
      "title": "Tổng quan & Định hướng học tập (032000)",
      "description": "Lộ trình 9 tuần (150 giờ), 5 CLOs, giáo trình Mở OER và quy chế đánh giá 30–20–50.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "prj_m01",
      "classId": "public_lms_proj_032000",
      "title": "Chương 1: Tổng quan về Dự án và Quản trị Dự án",
      "description": "Tuần 1 • 15 giờ • CLO1, CLO5 • Đặc trưng dự án, chu kỳ dự án, các bên liên quan và bộ ba ràng buộc",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "prj_m02",
      "classId": "public_lms_proj_032000",
      "title": "Chương 2: Lựa chọn Dự án & Phân tích Rủi ro Đầu tư",
      "description": "Tuần 2 • 25 giờ • CLO3, CLO5 • Chỉ tiêu định lượng (NPV, IRR, PP, BCR), mô hình định tính và phân tích rủi ro",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "prj_m03",
      "classId": "public_lms_proj_032000",
      "title": "Chương 3: Thiết kế Tổ chức và Xây dựng Đội ngũ Dự án",
      "description": "Tuần 3 • 25 giờ • CLO1, CLO2, CLO4, CLO5 • Mô hình chức năng – dự án thuần – ma trận, Giám đốc dự án và lãnh đạo đội ngũ",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "prj_m04",
      "classId": "public_lms_proj_032000",
      "title": "Chương 4: Lập Kế hoạch, WBS và Ngân sách Dự án",
      "description": "Tuần 4 • 15 giờ • CLO4, CLO5 • Quy trình lập kế hoạch, cơ cấu phân chia công việc WBS, ma trận RACI và ước lượng ngân sách",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "prj_m05",
      "classId": "public_lms_proj_032000",
      "title": "Chương 5: Lập Tiến độ Dự án (Gantt, AOA/AON, CPM & PERT)",
      "description": "Tuần 5 • 15 giờ • CLO4, CLO5 • Sơ đồ mạng AOA/AON, đường găng CPM, thời gian dự trữ (Slack) và tính xác suất PERT",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "prj_m06",
      "classId": "public_lms_proj_032000",
      "title": "Chương 6: Phân bổ Nguồn lực & Đánh đổi Thời gian – Chi phí",
      "description": "Tuần 6 • 15 giờ • CLO1, CLO5 • Biểu đồ chất tải, điều hòa nguồn lực, phân bổ nguồn lực hạn chế và mô hình Crashing",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "prj_m07",
      "classId": "public_lms_proj_032000",
      "title": "Chương 7: Kiểm soát Dự án & Quản trị Giá trị Thu được (EVM)",
      "description": "Tuần 7 • 15 giờ • CLO1, CLO5 • Hệ thống kiểm soát, đường cong chữ S, chỉ số PV/EV/AC/CPI/SPI/EAC và báo cáo kiểm soát",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "prj_m08",
      "classId": "public_lms_proj_032000",
      "title": "Chương 8: Quản trị Rủi ro và Hợp đồng Dự án",
      "description": "Tuần 8 • 15 giờ • CLO1, CLO5 • Nhận diện – đánh giá – ứng phó rủi ro, các loại hợp đồng dự án & Thuyết trình nhóm (20%)",
      "sortOrder": 8,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "prj_m09",
      "classId": "public_lms_proj_032000",
      "title": "Chương 9: Đánh giá và Kết thúc Dự án",
      "description": "Tuần 9 • 10 giờ • CLO1, CLO5 • Đánh giá dự án, các hình thức kết thúc, bàn giao – Lessons Learned & Tiểu luận cuối kỳ (50%)",
      "sortOrder": 9,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i00_guide",
      "moduleId": "prj_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn lộ trình 9 tuần (150 giờ) & Quy chế đánh giá 30–20–50 (032000)",
      "summary": "Tổng quan học phần Quản trị dự án (3 Tín chỉ • 9 Chương), ma trận 5 CLOs, 3 bộ Rubric (RUB015, RUB018b, RUB019b) và chính sách AI-1.",
      "contentText": "## Chào mừng bạn đến với khóa học Quản trị dự án (032000)\n\nHọc phần **Quản trị dự án** (*Project Management* — Mã HP: **032000**) thuộc khối kiến thức **Cốt lõi ngành (bắt buộc)** với quy mô **3 Tín chỉ** (**150 giờ học tập**: 45 giờ lý thuyết có hướng dẫn + 105 giờ tự học và thực hành trong 9 tuần). Học phần trang bị đầy đủ kiến thức và công cụ định lượng – định tính giúp sinh viên làm chủ toàn bộ vòng đời dự án từ thẩm định lựa chọn, thiết kế tổ chức, lập kế hoạch WBS – ngân sách – tiến độ CPM/PERT, điều hòa nguồn lực, kiểm soát EVM cho tới quản trị rủi ro, hợp đồng và kết thúc dự án.\n\n> [!TIP]\n> **Tài liệu học tập tham khảo chính & Giáo trình Mở OER**\n> Nội dung bám sát Đề cương 032000 (Đinh Bá Hùng Anh 2022; Zwikael & Smyrk 2019; Trịnh Thùy Anh 2013) kết hợp hệ thống giáo trình mở quốc tế [Project Management — UMN Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/project-management) và [OpenStax Principles of Finance](https://openstax.org/details/books/principles-finance).\n> Nguồn: Đề cương học phần 032000 & UMN Open Textbook Library.\n\n### 1. Cơ cấu đánh giá học phần (QU_QC98_30-20-50_TL/BTL)\n\n- **Quá trình / Thảo luận nhóm (30% — RUB015):** 4 tiêu chí (Chuyên cần 40%, Thái độ tham gia 10%, Kỹ năng thảo luận 30%, Chất lượng đóng góp 20%).\n- **Giữa kỳ / Thuyết trình nhóm (20% — RUB018b):** 9 tiêu chí (Nội dung 10%, Sự chính xác 45%, Cấu trúc 5%, Tính trực quan 5%, Kỹ năng trình bày 5%, Tương tác cử chỉ 5%, Quản lý thời gian 5%, Trả lời câu hỏi 10%, Phối hợp nhóm 10%).\n- **Cuối kỳ / Tiểu luận nhóm (50% — RUB019b):** 5 tiêu chí (Cấu trúc 10%, Diễn giải – phân tích 50%, Lập luận 20%, Kết luận 10%, Hình thức chuẩn mực 10%) kết hợp Đề ôn tập tổng hợp 15 câu trên LMS.\n- **Điều kiện đạt môn:** Điểm tổng kết từ **4,0/10** trở lên; tham dự tối thiểu **80%** thời lượng học tập.\n\n> [!WARNING]\n> **Chính sách sử dụng AI (Mức AI-1)**\n> Sinh viên được dùng AI ở mức **AI-1** để kiểm tra công thức, gợi ý phân rã WBS sơ bộ và rà soát lỗi chính tả; toàn bộ bảng tính NPV/IRR, sơ đồ mạng CPM/PERT, tính toán EVM và phân tích dự án thực tế phải do nhóm tự tính toán, kiểm chứng và giải trình rõ ràng.",
      "config": {},
      "estimatedMinutes": 15,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://open.umn.edu/opentextbooks/textbooks/project-management",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i00_oer",
      "moduleId": "prj_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình Mở OER: Project Management (University of Minnesota Open Textbook Library)",
      "summary": "Giáo trình đại học mở miễn phí (CC-BY) trình bày hệ thống kiến thức quản trị dự án theo chuẩn PMBOK từ khởi tạo đến đóng dự án.",
      "contentText": "Đọc trực tiếp giáo trình mở tại [Project Management — UMN OTL](https://open.umn.edu/opentextbooks/textbooks/project-management).",
      "config": {},
      "estimatedMinutes": 15,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i01_art1",
      "moduleId": "prj_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Tổng quan về Dự án — Đặc trưng, Chu kỳ sống & Quản trị Các bên Liên quan",
      "summary": "Định nghĩa dự án, phân biệt dự án với vận hành thường xuyên, 4 giai đoạn chu kỳ dự án và ma trận Quyền lực – Mức độ quan tâm phân tích các bên liên quan.",
      "contentText": "## 1. Dự án là gì và 5 đặc trưng cốt lõi của Dự án\n\nTheo Viện Quản trị Dự án Hoa Kỳ (PMI — *PMBOK Guide*), **dự án** (*Project*) là một nỗ lực **tạm thời** được tiến hành nhằm tạo ra một sản phẩm, dịch vụ hoặc kết quả **duy nhất**. Khác với hoạt động vận hành thường xuyên (*Operations* — lặp đi lặp lại hằng ngày như dây chuyền sản xuất nước giải khát hay kế toán định kỳ), mọi dự án đều mang 5 đặc trưng rõ rệt:\n\n1. **Tính tạm thời (Temporary):** Có thời điểm bắt đầu và thời điểm kết thúc xác định rõ ràng (dù sản phẩm do dự án tạo ra như cây cầu hay phần mềm ERP có thể tồn tại hàng chục năm).\n2. **Tính duy nhất (Unique):** Không có hai dự án nào giống hệt nhau 100% về bối cảnh, địa điểm, đội ngũ, nguồn lực và yêu cầu của khách hàng.\n3. **Tính mục tiêu rõ ràng & Định lượng được:** Hướng tới một bộ sản phẩm bàn giao (*Deliverables*) cụ thể phục vụ chiến lược tổ chức.\n4. **Tính phụ thuộc liên chức năng & Giới hạn nguồn lực:** Đòi hỏi huy động nhân sự từ nhiều phòng ban (tài chính, kỹ thuật, marketing, pháp lý) dưới sự ràng buộc chặt chẽ về ngân sách, thời gian và chất lượng.\n5. **Tính không chắc chắn (Uncertainty):** Vì là nỗ lực mới chưa lặp lại nguyên xi, mọi dự án đều tiềm ẩn rủi ro cần chủ động nhận diện và quản trị.\n\n### 2. Chu kỳ sống của Dự án (Project Life Cycle)\n\nMột dự án điển hình trải qua **4 giai đoạn** tạo nên đường cong phân bổ nguồn lực hình chữ S (hoặc hình chuông):\n- **Giai đoạn 1 — Khởi tạo (Initiating):** Xác định nhu cầu kinh doanh, nghiên cứu khả thi, ban hành Tôn chỉ Dự án (*Project Charter*) và bổ nhiệm Giám đốc dự án. Mức tiêu hao nguồn lực thấp nhất nhưng **khả năng tác động đến giá trị dự án cao nhất**.\n- **Giai đoạn 2 — Lập kế hoạch (Planning):** Xác định phạm vi (WBS), tiến độ (CPM/PERT), ngân sách, kế hoạch chất lượng, truyền thông và rủi ro.\n- **Giai đoạn 3 — Thực thi & Kiểm soát (Executing & Monitoring):** Huy động tối đa nhân lực, vật lực để tạo ra sản phẩm bàn giao; đồng thời theo dõi tiến độ – chi phí và xử lý thay đổi. Đây là giai đoạn **tiêu tốn 60–80% tổng chi phí dự án**.\n- **Giai đoạn 4 — Đánh giá & Kết thúc (Closing):** Nghiệm thu bàn giao sản phẩm, thanh lý hợp đồng, giải phóng nguồn lực và lưu trữ bài học kinh nghiệm (*Lessons Learned*).\n\n### 3. Phân tích Các bên Liên quan (Stakeholder Analysis — CLO1)\n\n**Các bên liên quan** (*Stakeholders*) là mọi cá nhân, nhóm hoặc tổ chức có thể ảnh hưởng đến, hoặc chịu ảnh hưởng từ quá trình thực hiện và kết quả của dự án (nhà tài trợ, khách hàng, ban giám đốc, đội ngũ dự án, nhà cung cấp, cơ quan quản lý nhà nước, cộng đồng dân cư). Công cụ phổ biến nhất để phân loại họ là **Ma trận Quyền lực – Mức độ quan tâm (Power–Interest Grid)**:\n\n| Nhóm trong Ma trận | Đặc điểm | Chiến lược quản trị chuẩn |\n| :--- | :--- | :--- |\n| **Quyền lực cao – Quan tâm cao** | Nhà tài trợ, khách hàng chính, lãnh đạo cấp cao | **Quản lý chặt chẽ (Manage Closely):** Tham vấn thường xuyên, báo cáo tiến độ định kỳ và đồng thuận mọi thay đổi lớn |\n| **Quyền lực cao – Quan tâm thấp** | Cơ quan cấp phép, giám đốc tài chính | **Giữ sự hài lòng (Keep Satisfied):** Báo cáo ngắn gọn đúng quy định pháp lý/ngân sách, không làm phiền bằng chi tiết vụn vặt |\n| **Quyền lực thấp – Quan tâm cao** | Người dùng cuối, nhóm nhân viên vận hành | **Cập nhật thông tin (Keep Informed):** Thông báo lộ trình, tổ chức đào tạo sớm và lắng nghe phản hồi sử dụng |\n| **Quyền lực thấp – Quan tâm thấp** | Công chúng nói chung, đơn vị gián tiếp | **Theo dõi định kỳ (Monitor):** Duy trì kênh thông tin cơ bản, tránh tốn quá nhiều nguồn lực quản trị |\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Quản trị các bên liên quan trong dự án triển khai hệ thống ERP tại doanh nghiệp sản xuất**\n> Một công ty thực phẩm tại Bình Dương triển khai dự án phần mềm ERP trong 9 tháng. Ban đầu nhóm dự án chỉ tập trung làm việc với Tổng Giám đốc và phòng CNTT (Quyền lực cao – Quan tâm cao) mà bỏ quên đội ngũ thủ kho và nhân viên kế toán xưởng (Quyền lực thấp – Quan tâm cao). Đến ngày vận hành chính thức, nhân viên kho phản ứng mạnh và tiếp tục ghi sổ giấy vì lo sợ bị mất việc. Sau khi bổ sung chiến lược *Keep Informed* (mời đại diện kho tham gia góp ý giao diện và tổ chức 3 buổi đào tạo thực hành), tỷ lệ nhập liệu đúng hạn tăng từ 35% lên 96% chỉ sau 1 tháng.\n\n> [!TIP]\n> **Chi phí sửa lỗi tăng theo cấp số nhân qua các giai đoạn chu kỳ dự án**\n> Sửa một sai sót thiết kế ở giai đoạn Lập kế hoạch có thể tốn 1 đồng, nhưng để đến giai đoạn Thực thi có thể tốn 10 đồng, và đến khi đã bàn giao cho khách hàng có thể tốn tới 100 đồng. Đầu tư kỹ cho giai đoạn Khởi tạo và Lập kế hoạch luôn là khoản tiết kiệm lớn nhất.\n> Nguồn: [Project Management — UMN Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/project-management).\n\n> [!WARNING]\n> **Nhầm lẫn giữa \"Dự án\" và \"Công việc vận hành hằng ngày\"**\n> Áp dụng bộ máy quản trị dự án cồng kềnh cho công việc lặp lại hằng ngày gây lãng phí thủ tục; ngược lại, quản lý một dự án đầu tư mới theo thói quen hành chính thường xuyên sẽ khiến dự án trượt tiến độ và vượt ngân sách trầm trọng.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i01_art2",
      "moduleId": "prj_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Tổng quan về Quản trị Dự án — Vai trò, Bộ ba Ràng buộc & 10 Lĩnh vực Tri thức",
      "summary": "Khái niệm quản trị dự án, Tam giác ràng buộc (Phạm vi – Thời gian – Chi phí – Chất lượng), 5 nhóm quy trình và 10 lĩnh vực tri thức cốt lõi theo chuẩn quốc tế.",
      "contentText": "## 1. Quản trị Dự án là gì và Vai trò chiến lược đối với Doanh nghiệp?\n\n**Quản trị dự án** (*Project Management*) là việc áp dụng có hệ thống các **kiến thức, kỹ năng, công cụ và kỹ thuật** vào các hoạt động dự án nhằm đáp ứng hoặc vượt qua các yêu cầu và kỳ vọng của các bên liên quan. Trong bối cảnh kinh tế biến động nhanh và chuyển đổi số mạnh mẽ, quản trị dự án giữ 4 vai trò cốt lõi:\n- **Hiện thực hóa chiến lược doanh nghiệp:** Mọi chiến lược tăng trưởng (mở rộng thị trường, xây nhà máy mới, chuyển đổi số) đều phải được cụ thể hóa thành các dự án có ngân sách và mốc thời gian rõ ràng.\n- **Tối ưu hóa sử dụng nguồn lực khan hiếm:** Cân đối nhân sự, vốn và thiết bị giữa nhiều dự án cạnh tranh nhau trong cùng tổ chức.\n- **Kiểm soát rủi ro và ngăn ngừa thất bại:** Phát hiện sớm dấu hiệu lệch tiến độ hoặc vượt chi phí trước khi dự án mất kiểm soát.\n- **Chuẩn hóa minh bạch và trách nhiệm giải trình (CLO5):** Xác lập rõ ai chịu trách nhiệm cho từng hạng mục bàn giao, góp phần phòng ngừa lãng phí và tiêu cực.\n\n### 2. Mục tiêu của Quản trị Dự án: Bộ ba Ràng buộc (The Iron Triangle)\n\nMọi quyết định của Giám đốc dự án đều xoay quanh việc cân bằng **Tam giác Ràng buộc** (*Triple Constraint / Iron Triangle*):\n1. **Phạm vi (Scope):** Dự án phải làm những công việc nào và bàn giao sản phẩm gì? (Tránh hiện tượng *Scope Creep* — phình phạm vi không kiểm soát).\n2. **Thời gian (Time / Schedule):** Khi nào từng mốc quan trọng (*Milestone*) và toàn bộ dự án phải hoàn thành?\n3. **Chi phí (Cost / Budget):** Tổng ngân sách được duyệt là bao nhiêu?\n4. **Chất lượng (Quality):** Nằm ở trung tâm tam giác — nếu cắt giảm thời gian đột ngột mà không tăng ngân sách hoặc thu hẹp phạm vi, **chất lượng sản phẩm chắc chắn sẽ sụt giảm**.\n\n### 3. Quá trình và Nội dung Quản trị Dự án (5 Nhóm Quy trình × 10 Lĩnh vực Tri thức)\n\nChuẩn quốc tế PMBOK hệ thống hóa toàn bộ nội dung quản trị dự án thành **5 nhóm quy trình** (*Khởi tạo – Lập kế hoạch – Thực thi – Giám sát & Kiểm soát – Kết thúc*) trải rộng trên **10 lĩnh vực tri thức**:\n\n| STT | Lĩnh vực tri thức quản trị dự án | Câu hỏi trọng tâm cần trả lời |\n| :---: | :--- | :--- |\n| 1 | **Quản trị Tích hợp (Integration)** | Làm sao điều phối đồng bộ tất cả kế hoạch thành phần và kiểm soát thay đổi? |\n| 2 | **Quản trị Phạm vi (Scope)** | Công việc nào nằm trong và công việc nào nằm ngoài ranh giới dự án (WBS)? |\n| 3 | **Quản trị Tiến độ (Schedule)** | Trình tự công việc và đường găng thời gian (CPM/PERT) là gì? |\n| 4 | **Quản trị Chi phí (Cost)** | Ước lượng ngân sách và kiểm soát dòng tiền (EVM) ra sao? |\n| 5 | **Quản trị Chất lượng (Quality)** | Tiêu chuẩn nghiệm thu và quy trình đảm bảo chất lượng nào được áp dụng? |\n| 6 | **Quản trị Nguồn lực (Resource)** | Cần bao nhiêu nhân sự, thiết bị và cách điều phối đội ngũ thế nào? |\n| 7 | **Quản trị Truyền thông (Communications)** | Ai cần nhận báo cáo gì, vào thời điểm nào và qua kênh nào? |\n| 8 | **Quản trị Rủi ro (Risk)** | Rủi ro nào có thể đe dọa dự án và kế hoạch ứng phó là gì? |\n| 9 | **Quản trị Mua sắm & Hợp đồng (Procurement)** | Hạng mục nào tự làm, hạng mục nào thuê ngoài và chọn loại hợp đồng nào? |\n| 10 | **Quản trị Các bên Liên quan (Stakeholder)** | Làm sao thu hút sự ủng hộ và hóa giải phản đối từ các bên ảnh hưởng? |\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Hiệu ứng domino của Tam giác Ràng buộc trong dự án ra mắt ứng dụng bán lẻ**\n> Một chuỗi siêu thị đặt mục tiêu ra mắt ứng dụng đặt hàng trực tuyến trong 4 tháng với ngân sách 1,2 tỷ đồng. Đến tháng thứ 2, bộ phận Kinh doanh đề xuất bổ sung thêm tính năng livestream tích hợp và ví điểm thưởng liên kết ngân hàng (**mở rộng Phạm vi**) nhưng vẫn giữ nguyên ngày khai trương và ngân sách cũ. Giám đốc dự án đã trình bày phân tích Tam giác Ràng buộc cho Ban Giám đốc thấy 3 lựa chọn minh bạch: *(1) tăng thêm 350 triệu thuê thêm lập trình viên, (2) dời ngày ra mắt thêm 6 tuần, hoặc (3) tách hai tính năng mới sang Phiên bản 2.0 sau ngày ra mắt*. Ban Giám đốc chọn phương án 3, giúp Phiên bản 1.0 ra mắt đúng hạn và vận hành ổn định.\n\n> [!TIP]\n> **Phân biệt phương pháp Quản trị Dự án Truyền thống (Waterfall) và Linh hoạt (Agile)**\n> Các dự án có yêu cầu rõ ràng, ít thay đổi và chi phí thay đổi rất lớn (xây dựng nhà máy, hạ tầng giao thông) phù hợp phương pháp **Tuần tự (Waterfall)**. Ngược lại, các dự án phần mềm, sản phẩm số có yêu cầu thay đổi liên tục theo thị trường phù hợp phương pháp **Linh hoạt (Agile/Scrum)** chia nhỏ thành từng chu kỳ lặp 2–4 tuần (*Sprint*).\n> Nguồn: [Project Management from Simple to Complex — UMN Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/project-management-from-simple-to-complex).\n\n> [!WARNING]\n> **Cạm bẫy \"Phình phạm vi\" (Scope Creep)**\n> Tiếp nhận các yêu cầu bổ sung nhỏ lẻ qua tin nhắn hay lời nói mà không thông qua quy trình đánh giá tác động lên thời gian – chi phí (*Change Control*) là nguyên nhân hàng đầu khiến hơn 50% dự án bị trễ tiến độ và đội vốn.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=rck3MnC7OXA",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i01_vid1",
      "moduleId": "prj_m01",
      "itemType": "VIDEO",
      "title": "Video 1.1: Intro to Project Management (Grow with Google)",
      "summary": "Giới thiệu bản chất dự án, vai trò Giám đốc dự án và 4 giai đoạn cốt lõi của vòng đời quản trị dự án hiện đại.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 6,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i01_fc",
      "moduleId": "prj_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Tổng quan Dự án & Các bên Liên quan (6 thẻ)",
      "summary": "Ôn nhanh đặc trưng dự án, 4 giai đoạn chu kỳ, Tam giác ràng buộc, Scope Creep và Ma trận Power–Interest.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "prj_fc1_1",
            "front": "Hai đặc trưng cốt lõi phân biệt Dự án với Vận hành thường xuyên",
            "back": "Tính tạm thời (có điểm bắt đầu và kết thúc rõ ràng) và Tính duy nhất (tạo ra sản phẩm/dịch vụ/kết quả riêng biệt)."
          },
          {
            "id": "prj_fc1_2",
            "front": "4 giai đoạn chính của Chu kỳ sống Dự án",
            "back": "Khởi tạo (Initiating) → Lập kế hoạch (Planning) → Thực thi & Kiểm soát (Executing & Monitoring) → Đánh giá & Kết thúc (Closing)."
          },
          {
            "id": "prj_fc1_3",
            "front": "Bộ ba Ràng buộc (The Iron Triangle)",
            "back": "Phạm vi (Scope) – Thời gian (Time) – Chi phí (Cost), xoay quanh trung tâm là Chất lượng (Quality); thay đổi một cạnh sẽ tác động các cạnh còn lại."
          },
          {
            "id": "prj_fc1_4",
            "front": "Phình phạm vi (Scope Creep)",
            "back": "Hiện tượng các yêu cầu công việc phát sinh thêm liên tục ngoài kế hoạch ban đầu mà không điều chỉnh tương ứng ngân sách hay tiến độ."
          },
          {
            "id": "prj_fc1_5",
            "front": "Chiến lược với bên liên quan \"Quyền lực cao – Quan tâm cao\"",
            "back": "Manage Closely (Quản lý chặt chẽ): tham vấn trực tiếp, báo cáo định kỳ và thống nhất sớm mọi thay đổi trọng yếu."
          },
          {
            "id": "prj_fc1_6",
            "front": "Waterfall vs. Agile trong Quản trị Dự án",
            "back": "Waterfall lập kế hoạch tuần tự cho dự án ổn định (xây dựng); Agile phát triển lặp ngắn (Sprint) cho dự án công nghệ/sản phẩm số thay đổi nhanh."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i01_quiz",
      "moduleId": "prj_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 1: Tổng quan về Dự án và Quản trị Dự án (6 câu • 10 phút)",
      "summary": "Kiểm tra khái niệm dự án, chu kỳ sống, bộ ba ràng buộc và ma trận các bên liên quan (CLO1, CLO5).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "prj_q01_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1",
            "content": "Hoạt động nào sau đây là một \"Dự án\" theo định nghĩa chuẩn của PMI?",
            "options": [
              {
                "id": "a",
                "text": "Thiết kế và triển khai hệ thống phần mềm ERP mới cho doanh nghiệp trong 8 tháng"
              },
              {
                "id": "b",
                "text": "Hạch toán lương hằng tháng cho nhân viên công ty"
              },
              {
                "id": "c",
                "text": "Vận hành dây chuyền đóng chai nước giải khát lặp lại mỗi ngày"
              },
              {
                "id": "d",
                "text": "Trực tổng đài chăm sóc khách hàng thường xuyên theo ca"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Triển khai hệ thống ERP mới có thời điểm bắt đầu/kết thúc rõ ràng (tạm thời) và tạo ra một hệ thống cấu hình riêng biệt (duy nhất)."
          },
          {
            "id": "prj_q01_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1",
            "content": "Giai đoạn nào trong chu kỳ sống dự án thường tiêu tốn tỷ trọng chi phí và nhân lực cao nhất (khoảng 60–80%)?",
            "options": [
              {
                "id": "a",
                "text": "Giai đoạn Thực thi & Kiểm soát (Executing & Monitoring)"
              },
              {
                "id": "b",
                "text": "Giai đoạn Khởi tạo (Initiating)"
              },
              {
                "id": "c",
                "text": "Giai đoạn Kết thúc & Bàn giao (Closing)"
              },
              {
                "id": "d",
                "text": "Giai đoạn hình thành ý tưởng ban đầu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giai đoạn thực thi huy động tối đa đội ngũ, nguyên vật liệu và nhà thầu để trực tiếp tạo ra sản phẩm bàn giao."
          },
          {
            "id": "prj_q01_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1",
            "content": "Trong Ma trận Quyền lực – Mức độ quan tâm (Power–Interest Grid), chiến lược phù hợp nhất với nhóm bên liên quan có \"Quyền lực thấp nhưng Mức độ quan tâm cao\" (như người dùng cuối) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Cập nhật thông tin thường xuyên (Keep Informed), lắng nghe phản hồi và đào tạo sớm"
              },
              {
                "id": "b",
                "text": "Bỏ qua hoàn toàn vì họ không có quyền ký duyệt ngân sách"
              },
              {
                "id": "c",
                "text": "Chuyển giao toàn quyền quyết định ngân sách dự án cho họ"
              },
              {
                "id": "d",
                "text": "Giữ kín mọi thông tin cho tới ngày bàn giao cuối cùng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Người dùng cuối tuy không có quyền phê duyệt nhưng có thể làm dự án thất bại nếu không đón nhận sản phẩm; cần thông tin và thu hút họ sớm."
          },
          {
            "id": "prj_q01_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1",
            "content": "Theo nguyên lý Tam giác Ràng buộc (Iron Triangle), điều gì thường xảy ra nếu Ban Giám đốc ép rút ngắn một nửa thời gian thực hiện nhưng không tăng ngân sách và không giảm phạm vi?",
            "options": [
              {
                "id": "a",
                "text": "Chất lượng sản phẩm bàn giao có nguy cơ sụt giảm nghiêm trọng và rủi ro dự án tăng vọt"
              },
              {
                "id": "b",
                "text": "Chất lượng sản phẩm tự động tăng gấp đôi"
              },
              {
                "id": "c",
                "text": "Chi phí dự án tự động giảm về bằng không"
              },
              {
                "id": "d",
                "text": "Không gây ra bất kỳ tác động nào lên dự án"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ba cạnh Phạm vi – Thời gian – Chi phí ràng buộc chặt chẽ; ép giảm Thời gian mà giữ nguyên Phạm vi và Chi phí sẽ trực tiếp hy sinh Chất lượng."
          },
          {
            "id": "prj_q01_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1",
            "content": "Trong dự án xây dựng website thương mại điện tử, trưởng phòng kinh doanh liên tục nhắn tin riêng cho lập trình viên nhờ thêm tính năng mới ngoài hợp đồng mà không báo Giám đốc dự án. Hiện tượng này là gì và cần xử lý thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Hiện tượng Phình phạm vi (Scope Creep); cần đưa mọi yêu cầu mới qua quy trình kiểm soát thay đổi để đánh giá lại chi phí và tiến độ trước khi duyệt"
              },
              {
                "id": "b",
                "text": "Hoạt động tối ưu hóa nguồn lực; nên âm thầm làm thêm hết mọi yêu cầu miễn phí"
              },
              {
                "id": "c",
                "text": "Giai đoạn kết thúc dự án; nên hủy ngay dự án hiện tại"
              },
              {
                "id": "d",
                "text": "Phương pháp Waterfall chuẩn mực không cần điều chỉnh gì"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mọi yêu cầu bổ sung ngoài phạm vi đã ký kết phải đi qua quy trình kiểm soát thay đổi chính thức để bảo vệ tiến độ, ngân sách và chất lượng."
          },
          {
            "id": "prj_q01_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1",
            "content": "Một doanh nghiệp muốn phát triển ứng dụng đặt đồ ăn công nghệ mới nơi thị hiếu người dùng thay đổi rất nhanh và cần tung bản thử nghiệm sớm để lấy phản hồi thị trường. Phương pháp quản trị dự án nào phù hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Phương pháp Linh hoạt (Agile/Scrum) chia thành các chu kỳ lặp ngắn 2–4 tuần để liên tục kiểm thử và cải tiến"
              },
              {
                "id": "b",
                "text": "Khóa cứng mọi yêu cầu trong 2 năm không cho phép thay đổi bất kỳ chi tiết nào cho tới khi bàn giao"
              },
              {
                "id": "c",
                "text": "Không cần lập kế hoạch hay xác định phạm vi ban đầu"
              },
              {
                "id": "d",
                "text": "Chỉ sử dụng giấy viết tay mà không cần nhóm kỹ thuật phối hợp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Agile/Scrum tối ưu cho các dự án sản phẩm số có mức độ bất định cao, giúp đưa giá trị ra thị trường sớm và thích ứng nhanh với phản hồi khách hàng."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i02_art1",
      "moduleId": "prj_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Lựa chọn Dự án — Các Chỉ tiêu Định lượng (NPV, IRR, PP, BCR) & Khung Công – Tư",
      "summary": "Khung thẩm định dự án đầu tư khu vực tư nhân vs. khu vực công, công thức KaTeX và bài tập mẫu tính NPV, IRR, Thời gian hoàn vốn (PP) và Tỷ số Lợi ích/Chi phí (BCR).",
      "contentText": "## 1. Lựa chọn Dự án trong Khu vực Tư nhân và Khu vực Công\n\nNguồn lực vốn, nhân sự và thời gian của mọi tổ chức đều hữu hạn. **Lựa chọn dự án** (*Project Selection*) là quá trình đánh giá và sàng lọc các đề xuất đầu tư nhằm chọn ra những dự án mang lại giá trị phù hợp nhất với chiến lược.\n- **Dự án khu vực tư nhân:** Lấy **hiệu quả tài chính** (tối đa hóa giá trị cổ đông, lợi nhuận ròng, dòng tiền) và lợi thế cạnh tranh làm trọng tâm đánh giá theo quan điểm Chủ đầu tư (*TIPV/EPV*).\n- **Dự án khu vực công (hạ tầng, y tế, giáo dục):** Lấy **hiệu quả kinh tế – xã hội** (giảm ùn tắc, bảo vệ môi trường, phúc lợi cộng đồng) làm trọng tâm thông qua phân tích **Lợi ích – Chi phí Kinh tế (CBA)**.\n\n### 2. Bốn chỉ tiêu Định lượng cốt lõi thẩm định Dự án (CLO3)\n\n1. **Giá trị hiện tại ròng (NPV — Net Present Value):** Đo lường giá trị tuyệt đối mà dự án tạo thêm tính về thời điểm hiện tại ($t = 0$) với suất chiết khấu $r$:\n$$NPV = \\sum_{t=0}^{n} \\frac{CF_t}{(1 + r)^t} = \\sum_{t=1}^{n} \\frac{CF_t}{(1 + r)^t} - I_0$$\n   - *Nguyên tắc quyết định:* Dự án độc lập được chấp nhận khi $NPV > 0$. Với các dự án loại trừ nhau (*mutually exclusive*), chọn dự án có **NPV lớn nhất** (trên cùng chân trời thời gian).\n2. **Tỷ suất sinh lời nội bộ (IRR — Internal Rate of Return):** Là mức lãi suất chiết khấu làm cho $NPV = 0$:\n$$\\sum_{t=1}^{n} \\frac{CF_t}{(1 + IRR)^t} - I_0 = 0$$\n   - *Nguyên tắc quyết định:* Chấp nhận dự án khi $IRR > r$ (suất sinh lời đòi hỏi / WACC).\n3. **Thời gian hoàn vốn (PP — Payback Period & DPP — Discounted Payback Period):** Số năm cần thiết để tổng dòng tiền thu về bù đắp đủ vốn đầu tư ban đầu $I_0$. *Ưu điểm:* phản ánh nhanh tính thanh khoản và rủi ro thu hồi vốn; *nhược điểm:* PP giản đơn bỏ qua giá trị thời gian của tiền và dòng tiền phát sinh sau mốc hoàn vốn.\n4. **Tỷ số Lợi ích / Chi phí (BCR — Benefit-Cost Ratio / PI — Profitability Index):**\n$$BCR = \\frac{PV(\\text{Lợi ích})}{PV(\\text{Chi phí})} = \\frac{\\sum_{t=1}^{n} \\frac{B_t}{(1+r)^t}}{\\sum_{t=0}^{n} \\frac{C_t}{(1+r)^t}}$$\n   - *Nguyên tắc quyết định:* Chấp nhận khi $BCR > 1$. Rất hữu ích khi xếp hạng dự án công hoặc khi ngân sách đầu tư bị giới hạn (*Capital Rationing*).\n\n> [!EXAMPLE]\n> **Ví dụ tính toán có lời giải: Thẩm định dự án đầu tư dây chuyền đóng gói tự động**\n> Một doanh nghiệp xem xét đầu tư dây chuyền với vốn ban đầu $I_0 = 500$ triệu đồng, vòng đời 3 năm, dòng tiền ròng hằng năm lần lượt là $CF_1 = 220$, $CF_2 = 240$, $CF_3 = 260$ triệu đồng; suất chiết khấu $r = 10\\%/\\text{năm}$.\n> - **Bước 1 (Tính NPV):**\n> $$NPV = \\frac{220}{1{,}1} + \\frac{240}{1{,}1^2} + \\frac{260}{1{,}1^3} - 500 = 200 + 198{,}35 + 195{,}34 - 500 = +93{,}69 \\text{ triệu đồng}$$\n> - **Bước 2 (Tính BCR / PI):** $PI = \\frac{593{,}69}{500} = 1{,}187 > 1$.\n> - **Bước 3 (Tính thời gian hoàn vốn giản đơn PP):** Sau năm 2 thu về $220 + 240 = 460$ triệu, còn thiếu $40$ triệu $\\Rightarrow PP = 2 + \\frac{40}{260} \\approx 2{,}15$ năm.\n> - **Kết luận:** Vì $NPV = +93{,}69 > 0$ và $PI = 1{,}187 > 1$, dự án **đáng giá đầu tư**.\n\n> [!TIP]\n> **Khi NPV và IRR mâu thuẫn nhau ở các dự án loại trừ nhau, hãy tin vào NPV!**\n> Khi so sánh hai dự án loại trừ nhau có quy mô vốn hoặc cấu trúc dòng tiền khác nhau (ví dụ dự án nhỏ 1 tỷ IRR 35% vs. dự án lớn 10 tỷ IRR 22%), chỉ tiêu **NPV** luôn phản ánh chính xác mức gia tăng tài sản tuyệt đối cho doanh nghiệp hơn IRR.\n> Nguồn: [OpenStax — Principles of Finance: Capital Budgeting (NPV & IRR)](https://openstax.org/details/books/principles-finance).\n\n> [!WARNING]\n> **Đừng chỉ dựa vào Thời gian hoàn vốn giản đơn (Simple Payback)**\n> Một dự án hoàn vốn sau 2 năm nhưng sang năm 3 không còn dòng tiền nào có thể tạo ra NPV âm, trong khi dự án công nghệ hoàn vốn ở năm 3 nhưng sinh lời bền vững 7 năm tiếp theo lại tạo ra NPV rất lớn.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i02_art2",
      "moduleId": "prj_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Mô hình Định tính (Weighted Scoring) & Phân tích Rủi ro khi Lựa chọn Dự án",
      "summary": "Mô hình chấm điểm có trọng số (Weighted Scoring Model), phân tích rủi ro định tính và phân tích định lượng (Độ nhạy Sensitivity, Kịch bản Scenario, Cây quyết định EMV).",
      "contentText": "## 1. Các chỉ tiêu Định tính & Mô hình Chấm điểm có Trọng số (Weighted Scoring Model)\n\nNhiều dự án chiến lược (chuyển đổi số, nâng cấp thương hiệu, tuân thủ quy định ESG) mang lại những lợi ích phi tài chính khó quy đổi ngay thành dòng tiền. Doanh nghiệp kết hợp thẩm định tài chính với **Mô hình Chấm điểm có Trọng số (Weighted Scoring Model)**:\n$$S_j = \\sum_{i=1}^{k} w_i \\cdot x_{ij}, \\quad \\text{với } \\sum_{i=1}^{k} w_i = 1$$\ntrong đó $w_i$ là trọng số tầm quan trọng của tiêu chí $i$ (phù hợp chiến lược, tác động khách hàng, tính khả thi kỹ thuật, hiệu quả tài chính, mức độ rủi ro) và $x_{ij}$ là điểm số của dự án $j$ ở tiêu chí $i$ (thang 1–10).\n\n| Tiêu chí đánh giá | Trọng số ($w_i$) | Dự án A: Mở 3 cửa hàng mới | Dự án B: Nền tảng TMĐT & App |\n| :--- | :---: | :---: | :---: |\n| Phù hợp chiến lược chuyển đổi số | 0,30 | 5 điểm (1,50) | 9 điểm (2,70) |\n| Hiệu quả tài chính (NPV/IRR) | 0,30 | 8 điểm (2,40) | 7 điểm (2,10) |\n| Tính khả thi kỹ thuật & vận hành | 0,20 | 8 điểm (1,60) | 6 điểm (1,20) |\n| Mức độ an toàn rủi ro | 0,20 | 7 điểm (1,40) | 7 điểm (1,40) |\n| **Tổng điểm trọng số ($S_j$)** | **1,00** | **6,90 điểm** | **7,40 điểm (Chọn)** |\n\n### 2. Lựa chọn Dự án trong Điều kiện Bất trắc — Phân tích Rủi ro\n\nMọi dự báo dòng tiền trong tương lai đều mang tính bất trắc. Thẩm định dự án bài bản luôn đi kèm hai lớp phân tích rủi ro:\n\n1. **Phân tích định tính rủi ro:** Sử dụng ý kiến chuyên gia (kỹ thuật Delphi), danh mục kiểm tra (*Checklist*) và **Ma trận Xác suất – Tác động (Probability–Impact Matrix)** để xếp hạng rủi ro theo mức Cao – Trung bình – Thấp.\n2. **Phân tích định lượng rủi ro:**\n   - **Phân tích Độ nhạy (Sensitivity Analysis):** Cho lần lượt từng biến đầu vào nhạy cảm (giá bán, sản lượng, chi phí nguyên liệu, lãi suất) biến động $\\pm 10\\%, \\pm 20\\%$ để xem biến nào làm NPV thay đổi mạnh nhất (biểu đồ lốc xoáy *Tornado Chart*).\n   - **Phân tích Kịch bản (Scenario Analysis):** Xây dựng đồng thời 3 kịch bản tổng hợp: *Lạc quan (Best Case)*, *Cơ sở (Base Case)* và *Bi quan (Worst Case)* kèm xác suất xảy ra để tính **NPV kỳ vọng**:\n$$E(NPV) = \\sum_{s} P_s \\cdot NPV_s$$\n   - **Cây Quyết định & Giá trị Tiền tệ Kỳ vọng (EMV — Expected Monetary Value):** Tính giá trị kỳ vọng của từng nhánh quyết định đầu tư khi có các nút cơ hội nối tiếp nhau.\n   - **Mô phỏng Monte Carlo:** Dùng phần mềm chạy hàng nghìn vòng lặp ngẫu nhiên theo phân phối xác suất của các biến đầu vào để xác định chính xác xác suất dự án có $NPV > 0$.\n\n> [!EXAMPLE]\n> **Ví dụ tính toán: Tính NPV kỳ vọng bằng Phân tích Kịch bản**\n> Dự án đầu tư kho vận thông minh có 3 kịch bản thị trường:\n> - *Kịch bản Lạc quan* (xác suất $P_1 = 0{,}25$): $NPV_1 = +400$ triệu đồng.\n> - *Kịch bản Cơ sở* (xác suất $P_2 = 0{,}50$): $NPV_2 = +180$ triệu đồng.\n> - *Kịch bản Bi quan* (xác suất $P_3 = 0{,}25$): $NPV_3 = -120$ triệu đồng.\n> $$E(NPV) = 0{,}25(400) + 0{,}50(180) + 0{,}25(-120) = 100 + 90 - 30 = +160 \\text{ triệu đồng}$$\n> Kết quả cho thấy $E(NPV) = +160$ triệu đồng, nhưng dự án có 25% xác suất thua lỗ 120 triệu — Ban Giám đốc cần chuẩn bị phương án dự phòng dòng tiền trước khi phê duyệt.\n\n> [!TIP]\n> **Bắt đầu bằng Phân tích Độ nhạy để tìm \"Điểm hòa vốn NPV\"**\n> Thay vì tốn thời gian ước lượng mọi chi phí nhỏ lẻ, hãy kiểm tra xem sản lượng tiêu thụ giảm bao nhiêu phần trăm thì $NPV = 0$. Nếu chỉ cần sản lượng giảm 5% đã làm dự án lỗ, dự án đó có biên độ an toàn quá mỏng!\n> Nguồn: [OpenStax — Principles of Finance: Risk Analysis in Capital Budgeting](https://openstax.org/details/books/principles-finance).\n\n> [!WARNING]\n> **Tránh \"Thiên kiến lạc quan\" (Optimism Bias) khi chấm điểm dự án**\n> Trong thực tế, các phòng ban đề xuất dự án thường nâng cao doanh thu dự kiến và đánh giá thấp chi phí để dễ được duyệt. Hội đồng thẩm định cần mời chuyên gia độc lập phản biện giả định đầu vào và kiểm tra bằng kịch bản bi quan.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=1ZTIwmn1Cm0",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i02_vid1",
      "moduleId": "prj_m02",
      "itemType": "VIDEO",
      "title": "Video 2.1: NPV, IRR & Payback Period Scenarios (The Finance Storyteller)",
      "summary": "Minh họa trực quan cách tính và so sánh NPV, IRR và Thời gian hoàn vốn (Payback Period) khi lựa chọn giữa các dự án đầu tư.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 9,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i02_fc",
      "moduleId": "prj_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Lựa chọn Dự án & Phân tích Rủi ro (6 thẻ)",
      "summary": "Ôn nhanh NPV, IRR, PP, BCR, Weighted Scoring Model và Phân tích độ nhạy / Kịch bản.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "prj_fc2_1",
            "front": "Giá trị hiện tại ròng (NPV)",
            "back": "Tổng giá trị hiện tại của các dòng tiền ròng tương lai trừ vốn đầu tư ban đầu; dự án độc lập khả thi khi NPV > 0."
          },
          {
            "id": "prj_fc2_2",
            "front": "Tỷ suất sinh lời nội bộ (IRR)",
            "back": "Mức lãi suất chiết khấu làm cho NPV của dự án bằng 0; dự án khả thi khi IRR > suất chiết khấu đòi hỏi (WACC)."
          },
          {
            "id": "prj_fc2_3",
            "front": "Tỷ số Lợi ích / Chi phí (BCR / PI)",
            "back": "Tỷ số giữa giá trị hiện tại của dòng lợi ích và giá trị hiện tại của dòng chi phí; dự án đáng đầu tư khi BCR > 1."
          },
          {
            "id": "prj_fc2_4",
            "front": "Mô hình chấm điểm có trọng số (Weighted Scoring)",
            "back": "Kết hợp cả tiêu chí tài chính và phi tài chính (chiến lược, kỹ thuật, ESG) theo trọng số có tổng bằng 1 để xếp hạng dự án."
          },
          {
            "id": "prj_fc2_5",
            "front": "Phân tích Độ nhạy (Sensitivity Analysis)",
            "back": "Thay đổi từng biến đầu vào riêng lẻ (giá bán, sản lượng, chi phí) để đo mức tác động lên NPV và tìm biến nhạy cảm nhất."
          },
          {
            "id": "prj_fc2_6",
            "front": "Phân tích Kịch bản (Scenario Analysis)",
            "back": "Thay đổi đồng thời nhiều biến theo 3 bối cảnh Lạc quan – Cơ sở – Bi quan kèm xác suất để tính NPV kỳ vọng E(NPV)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i02_quiz",
      "moduleId": "prj_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 2: Lựa chọn Dự án & Phân tích Rủi ro (6 câu • 10 phút)",
      "summary": "Kiểm tra kỹ năng tính toán NPV, IRR, PP, Weighted Scoring và phân tích kịch bản (CLO3, CLO5).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "prj_q02_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2",
            "content": "Với một dự án đầu tư độc lập, điều kiện để dự án được chấp nhận về mặt tài chính theo chỉ tiêu NPV và BCR là gì?",
            "options": [
              {
                "id": "a",
                "text": "NPV > 0 và BCR > 1"
              },
              {
                "id": "b",
                "text": "NPV < 0 và BCR < 1"
              },
              {
                "id": "c",
                "text": "NPV = -100 và BCR = 0,5"
              },
              {
                "id": "d",
                "text": "Chỉ cần doanh thu năm 1 lớn hơn 0"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "NPV > 0 tương đương PV(Lợi ích) > PV(Chi phí), tức BCR > 1 — dự án tạo ra giá trị ròng dương vượt qua chi phí vốn."
          },
          {
            "id": "prj_q02_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2",
            "content": "Điểm khác biệt cốt lõi khi thẩm định lựa chọn dự án trong khu vực công so với khu vực tư nhân là gì?",
            "options": [
              {
                "id": "a",
                "text": "Dự án khu vực công lấy hiệu quả kinh tế – xã hội và phúc lợi cộng đồng làm trọng tâm thay vì chỉ tối đa hóa lợi nhuận tài chính"
              },
              {
                "id": "b",
                "text": "Dự án khu vực công không cần ước lượng chi phí đầu tư"
              },
              {
                "id": "c",
                "text": "Dự án khu vực tư nhân không bao giờ sử dụng chỉ tiêu NPV"
              },
              {
                "id": "d",
                "text": "Dự án khu vực công không chịu bất kỳ ràng buộc pháp lý nào"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dự án công đánh giá cả các ngoại ứng tích cực/tiêu cực đối với xã hội và môi trường thông qua phân tích Lợi ích – Chi phí kinh tế (CBA)."
          },
          {
            "id": "prj_q02_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2",
            "content": "Khi so sánh hai dự án loại trừ nhau (chỉ được chọn một) có cùng vòng đời nhưng quy mô vốn khác nhau, nếu NPV và IRR cho kết quả xếp hạng trái ngược nhau thì nên ưu tiên chọn theo chỉ tiêu nào?",
            "options": [
              {
                "id": "a",
                "text": "Ưu tiên chọn dự án có NPV cao hơn vì NPV đo trực tiếp mức gia tăng giá trị tuyệt đối cho doanh nghiệp"
              },
              {
                "id": "b",
                "text": "Luôn chọn dự án có IRR cao hơn bất kể quy mô lợi nhuận tuyệt đối rất nhỏ"
              },
              {
                "id": "c",
                "text": "Bỏ cả hai dự án vì không thể so sánh"
              },
              {
                "id": "d",
                "text": "Chỉ chọn theo thời gian hoàn vốn giản đơn ngắn nhất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "IRR là tỷ lệ phần trăm nên dễ thiên lệch về dự án quy mô nhỏ; NPV đo đúng lượng tài sản ròng tăng thêm tính về hiện tại."
          },
          {
            "id": "prj_q02_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2",
            "content": "Phân tích Độ nhạy (Sensitivity Analysis) khác với Phân tích Kịch bản (Scenario Analysis) ở điểm nào?",
            "options": [
              {
                "id": "a",
                "text": "Phân tích Độ nhạy thay đổi từng biến đầu vào riêng lẻ (giữ các biến khác cố định), còn Phân tích Kịch bản thay đổi đồng thời nhiều biến theo từng bối cảnh kèm xác suất"
              },
              {
                "id": "b",
                "text": "Phân tích Độ nhạy chỉ dùng cho dự án nông nghiệp"
              },
              {
                "id": "c",
                "text": "Phân tích Kịch bản không bao giờ tính đến kịch bản bi quan"
              },
              {
                "id": "d",
                "text": "Hai phương pháp hoàn toàn giống nhau về cách tính"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Độ nhạy giúp nhận diện yếu tố rủi ro lớn nhất từng biến một; Kịch bản phản ánh thực tế hơn khi nhiều biến biến động cùng chiều theo chu kỳ thị trường."
          },
          {
            "id": "prj_q02_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2",
            "content": "Một dự án có vốn đầu tư ban đầu I_0 = 400 triệu đồng, dòng tiền ròng đều mỗi năm trong 2 năm là CF_1 = 220 triệu và CF_2 = 242 triệu đồng, suất chiết khấu r = 10%/năm. Giá trị NPV của dự án bằng bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "NPV = 0 triệu đồng (dự án đạt đúng mức sinh lời đòi hỏi 10%/năm)"
              },
              {
                "id": "b",
                "text": "NPV = +62 triệu đồng"
              },
              {
                "id": "c",
                "text": "NPV = -100 triệu đồng"
              },
              {
                "id": "d",
                "text": "NPV = +462 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "PV = 220 / 1,1 + 242 / 1,21 = 200 + 200 = 400 triệu đồng; suy ra NPV = 400 - 400 = 0 triệu đồng."
          },
          {
            "id": "prj_q02_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2",
            "content": "Một dự án có 3 kịch bản: Lạc quan (xác suất 30%, NPV = +300 triệu), Cơ sở (50%, NPV = +100 triệu), Bi quan (20%, NPV = -100 triệu). NPV kỳ vọng E(NPV) của dự án là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "+120 triệu đồng"
              },
              {
                "id": "b",
                "text": "+100 triệu đồng"
              },
              {
                "id": "c",
                "text": "+300 triệu đồng"
              },
              {
                "id": "d",
                "text": "+160 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "E(NPV) = 0,3 × 300 + 0,5 × 100 + 0,2 × (-100) = 90 + 50 - 20 = +120 triệu đồng."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i03_art1",
      "moduleId": "prj_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Thiết kế Cơ cấu Tổ chức Dự án — Chức năng, Dự án Thuần túy & Mô hình Ma trận",
      "summary": "So sánh chuyên sâu 3 mô hình tổ chức dự án (Functional, Projectized, Matrix Yếu/Cân bằng/Mạnh) và tiêu chí lựa chọn cơ cấu phù hợp quy mô doanh nghiệp.",
      "contentText": "## 1. Tại sao Cơ cấu Tổ chức quyết định tốc độ và quyền hạn của Dự án?\n\nMột dự án dù có bản kế hoạch hoàn hảo đến đâu vẫn có thể bị tê liệt nếu đặt vào một **cơ cấu tổ chức** không phù hợp — nơi Giám đốc dự án không có quyền điều động nhân sự hoặc nhân viên không biết phải nghe lệnh ai. Trong quản trị dự án, có **3 mô hình tổ chức kinh điển** (cùng 3 biến thể của mô hình Ma trận):\n\n### 2. So sánh 3 Mô hình Tổ chức Dự án\n\n| Tiêu chí so sánh | 1. Tổ chức theo Chức năng (*Functional*) | 2. Tổ chức theo Dự án Thuần túy (*Projectized*) | 3. Tổ chức dạng Ma trận (*Matrix*: Yếu / Cân bằng / Mạnh) |\n| :--- | :--- | :--- | :--- |\n| **Quyền hạn của Giám đốc dự án (PM)** | Rất thấp (chỉ điều phối thông tin) | Rất cao đến toàn quyền (nhân sự, ngân sách) | Từ thấp (Ma trận yếu) đến cao (Ma trận mạnh) |\n| **Tỷ lệ nhân sự làm toàn thời gian cho dự án** | Gần như 0% (kiêm nhiệm tại phòng ban) | 85–100% (chuyên trách trọn thời gian) | 15–95% tùy cấp độ ma trận |\n| **Ưu điểm nổi bật** | Chuyên môn sâu trong từng phòng ban; nhân viên có lộ trình nghề nghiệp ổn định | Phản ứng cực nhanh, mệnh lệnh thống nhất, tinh thần đội ngũ gắn kết cao | Tận dụng hiệu quả chuyên gia từ nhiều phòng ban, tối ưu chi phí nhân sự |\n| **Hạn chế cốt lõi** | Phản hồi chậm, cục bộ phòng ban, khách hàng khó biết ai chịu trách nhiệm chính | Tốn kém do trùng lặp nhân sự; nhân viên lo lắng mất việc khi dự án kết thúc | **Mâu thuẫn hai sếp (Two-boss conflict)** giữa Trưởng phòng chức năng và Giám đốc dự án |\n| **Phù hợp với** | Dự án nhỏ, nâng cấp cục bộ trong 1 phòng ban | Dự án lớn, phức tạp, chiến lược, đòi hỏi tốc độ cao (xây dựng, quốc phòng, R&D lớn) | Doanh nghiệp đa dự án quy mô vừa và lớn (công nghệ, tư vấn, ngân hàng, FMCG) |\n\n### 3. Phân tích 3 cấp độ của Mô hình Ma trận (Matrix Organization)\n\n- **Ma trận yếu (Weak Matrix):** Quyền lực vẫn nghiêng về Trưởng phòng chức năng; vai trò PM gần giống Điều phối viên (*Project Coordinator / Expediter*).\n- **Ma trận cân bằng (Balanced Matrix):** PM và Trưởng phòng chức năng chia sẻ quyền lực ngang nhau; PM phụ trách tiến độ – ngân sách, Trưởng phòng phụ trách chuyên môn – nhân sự.\n- **Ma trận mạnh (Strong Matrix):** PM làm toàn thời gian, nắm quyền quyết định ngân sách và đánh giá hiệu suất dự án cao hơn Trưởng phòng chức năng — thường được hỗ trợ bởi **Văn phòng Quản trị Dự án (PMO)**.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Lựa chọn cơ cấu tổ chức khi doanh nghiệp bán lẻ chuyển đổi số**\n> Một tập đoàn bán lẻ có 150 cửa hàng triển khai dự án **Xây dựng hệ thống Thương mại điện tử Omnichannel** trong 12 tháng. Nếu dùng mô hình Chức năng, phòng CNTT, phòng Marketing và phòng Kho vận sẽ đổ lỗi lẫn nhau khi chậm tiến độ. Nếu dùng Dự án Thuần túy tách hẳn 40 nhân sự riêng, chi phí tuyển mới quá lớn. Ban Giám đốc chọn mô hình **Ma trận mạnh (Strong Matrix)**: bổ nhiệm một Giám đốc dự án toàn thời gian có ngân sách riêng, biệt phái 70% thời gian của các chuyên gia chủ chốt từ 4 phòng ban và thành lập ban chỉ đạo giải quyết xung đột ưu tiên hằng tuần.\n\n> [!TIP]\n> **Hóa giải xung đột \"Hai sếp\" trong Mô hình Ma trận**\n> Để nhân viên không bị kẹt giữa lệnh của Trưởng phòng chức năng và Giám đốc dự án, doanh nghiệp cần thiết lập rõ ràng ngay từ đầu: **Giám đốc dự án quyết định \"Làm cái gì & Khi nào\" (What & When)**, còn **Trưởng phòng chức năng quyết định \"Ai làm & Làm theo chuẩn chuyên môn nào\" (Who & How)**.\n> Nguồn: [OpenStax — Principles of Management: Organizational Structures & Design](https://openstax.org/details/books/principles-management).\n\n> [!WARNING]\n> **Nỗi lo \"Hội chứng kết thúc dự án\" ở mô hình Dự án Thuần túy**\n> Khi dự án gần hoàn tất, nhân sự chuyên trách thường lo lắng không biết sẽ đi đâu tiếp theo nên vô thức kéo dài tiến độ công việc. Lãnh đạo cần thông báo sớm kế hoạch luân chuyển sang dự án mới trước khi dự án hiện tại đóng lại 1–2 tháng.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i03_art2",
      "moduleId": "prj_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Giám đốc Dự án (Project Manager) & Xây dựng, Lãnh đạo Đội ngũ Dự án Hiệu quả",
      "summary": "Vị trí – trách nhiệm – Tam giác Tài năng của Giám đốc dự án, 5 giai đoạn phát triển đội ngũ Tuckman và 5 chiến lược giải quyết xung đột nhóm.",
      "contentText": "## 1. Vị trí, Trách nhiệm và Tố chất của Giám đốc Dự án (Project Manager)\n\n**Giám đốc dự án (PM)** là nhạc trưởng chịu trách nhiệm tổng thể trước nhà tài trợ và khách hàng về việc đưa dự án về đích đúng phạm vi, tiến độ, ngân sách và chất lượng. Khác với Trưởng phòng chức năng (người chuyên sâu về một lĩnh vực kỹ thuật), Giám đốc dự án là **nhà tổng hợp (Generalist)** kết nối kỹ thuật với kinh doanh và con người.\n\nTheo **Tam giác Tài năng PMI (PMI Talent Triangle)**, một Giám đốc dự án xuất sắc hội tụ 3 nhóm tố chất:\n1. **Cách thức làm việc (Ways of Working):** Thành thạo công cụ WBS, CPM/PERT, EVM, quản trị rủi ro và linh hoạt chuyển đổi giữa Waterfall – Agile.\n2. **Kỹ năng Quyền lực mềm (Power Skills):** Lãnh đạo truyền cảm hứng, giao tiếp đa chiều, đàm phán, lắng nghe chủ động, trí tuệ cảm xúc (EQ) và đạo đức nghề nghiệp (CLO5).\n3. **Nhạy bén Kinh doanh (Business Acumen):** Hiểu rõ mục tiêu chiến lược, dòng tiền, thị trường và giá trị thực sự mà dự án mang lại cho doanh nghiệp.\n\n### 2. Xây dựng và Phát triển Đội ngũ Dự án theo Mô hình 5 Giai đoạn Tuckman\n\nMột tập hợp các chuyên gia giỏi không tự động trở thành một đội ngũ xuất sắc; họ phải đi qua **5 giai đoạn phát triển của Bruce Tuckman**:\n1. **Hình thành (Forming):** Thành viên còn dè dặt, thăm dò mục tiêu và vai trò. *PM cần:* Định hướng rõ tầm nhìn, mục tiêu và quy tắc làm việc.\n2. **Sóng gió (Storming):** Xuất hiện bất đồng về phương pháp làm việc, phân bổ nguồn lực và cái tôi cá nhân. *PM cần:* Dẫn dắt thảo luận cởi mở, giải quyết xung đột công bằng và xây dựng niềm tin.\n3. **Chuẩn hóa (Norming):** Các thành viên thống nhất quy chuẩn phối hợp, tôn trọng thế mạnh của nhau. *PM cần:* Khuyến khích chủ động và trao quyền từng phần.\n4. **Hiệu suất cao (Performing):** Đội ngũ vận hành ăn ý, tự giải quyết vấn đề và đạt năng suất tối đa. *PM cần:* Gỡ bỏ rào cản bên ngoài và ghi nhận thành tích.\n5. **Giải tán (Adjourning):** Hoàn thành bàn giao, tổng kết bài học và chia tay đội ngũ. *PM cần:* Tổ chức vinh danh và hỗ trợ chuyển tiếp nghề nghiệp.\n\n### 3. Năm Chiến lược Giải quyết Xung đột trong Đội ngũ Dự án\n\nXung đột trong dự án là điều tất yếu (chủ yếu do tranh chấp **tiến độ, mức độ ưu tiên và nguồn lực**, chứ không phải do tính cách). Năm cách xử lý theo Thomas–Kilmann gồm:\n- **Hợp tác / Giải quyết vấn đề (Collaborate / Problem Solve):** Tìm giải pháp *Thắng – Thắng (Win–Win)* thỏa mãn căn bản cả hai bên — **hiệu quả và bền vững nhất**.\n- **Thỏa hiệp (Compromise):** Mỗi bên nhượng bộ một phần (*Lose–Lose nhẹ*) để nhanh chóng đi tiếp khi thời gian gấp.\n- **Xoa dịu (Smooth / Accommodate):** Nhấn mạnh điểm chung, tạm bỏ qua bất đồng nhỏ để giữ hòa khí.\n- **Ép buộc (Force / Direct):** Dùng quyền lực áp đặt quyết định nhanh (*Win–Lose*) — chỉ dùng trong tình huống khẩn cấp liên quan an toàn/pháp lý.\n- **Né tránh (Withdraw / Avoid):** Tạm lùi lại khi cảm xúc đang quá căng thẳng hoặc vấn đề không đáng kể.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Giải quyết xung đột tiến độ bằng chiến lược Hợp tác (Collaborate)**\n> Trong giai đoạn Storming của dự án mở chi nhánh mới, nhóm Kỹ thuật muốn thêm 10 ngày để kiểm thử hệ thống điện lạnh an toàn, trong khi nhóm Marketing đã ấn định ngày khai trương quảng cáo. Thay vì áp đặt một bên thua cuộc, Giám đốc dự án tổ chức phiên họp giải quyết vấn đề: hai nhóm thống nhất phương án **khai trương mềm (Soft Opening)** đúng lịch tại khu vực sảnh chính đã hoàn thiện, đồng thời nhóm Kỹ thuật có thêm 7 ngày hoàn tất kiểm thử khu vực kho lạnh phía sau trước ngày lễ khai trương chính thức. Cả hai mục tiêu an toàn và truyền thông đều đạt trọn vẹn.\n\n> [!TIP]\n> **Lãnh đạo bằng Ảnh hưởng thay vì Chức danh (Servant Leadership)**\n> Trong mô hình Ma trận, Giám đốc dự án thường không có quyền tăng lương hay sa thải nhân sự phòng ban khác. Vũ khí mạnh nhất của PM là **quyền lực chuyên môn (Expert Power)** và **quyền lực uy tín cá nhân (Referent Power)** — làm gương về sự minh bạch, bảo vệ đội ngũ trước áp lực vô lý và giúp mọi thành viên gỡ khó.\n> Nguồn: [OpenStax — Organizational Behavior: Leadership & Team Dynamics](https://openstax.org/details/books/organizational-behavior).\n\n> [!WARNING]\n> **Không sử dụng chiến lược \"Né tránh\" cho xung đột kéo dài**\n> Lờ đi mâu thuẫn về phân công trách nhiệm hay tiến độ không khiến vấn đề tự biến mất; nó sẽ tích tụ ngầm và bùng nổ ngay sát mốc bàn giao quan trọng nhất của dự án.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=hiujObSks84",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i03_vid1",
      "moduleId": "prj_m03",
      "itemType": "VIDEO",
      "title": "Video 3.1: Organization Structures in Projects — Functional, Projectized & Matrix (Academic Engineering)",
      "summary": "Phân tích trực quan ưu nhược điểm và quyền hạn của Giám đốc dự án trong 3 mô hình tổ chức Chức năng, Dự án thuần túy và Ma trận.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i03_fc",
      "moduleId": "prj_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Tổ chức & Đội ngũ Dự án (6 thẻ)",
      "summary": "Ôn tập 3 mô hình tổ chức, Ma trận mạnh/yếu, Tam giác Tài năng PMI, 5 giai đoạn Tuckman và giải quyết xung đột.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "prj_fc3_1",
            "front": "Tổ chức Dự án Thuần túy (Projectized)",
            "back": "Nhân sự làm toàn thời gian trực tiếp dưới quyền Giám đốc dự án; phản ứng nhanh, mệnh lệnh thống nhất nhưng tốn kém nguồn lực."
          },
          {
            "id": "prj_fc3_2",
            "front": "Xung đột \"Hai sếp\" trong Mô hình Ma trận",
            "back": "Nhân viên vừa báo cáo Trưởng phòng chức năng (chuyên môn) vừa báo cáo Giám đốc dự án (tiến độ, ngân sách)."
          },
          {
            "id": "prj_fc3_3",
            "front": "Tam giác Tài năng PMI của Giám đốc dự án",
            "back": "Ways of Working (Công cụ/kỹ thuật) – Power Skills (Lãnh đạo, giao tiếp, EQ) – Business Acumen (Nhạy bén kinh doanh)."
          },
          {
            "id": "prj_fc3_4",
            "front": "5 giai đoạn phát triển đội ngũ Tuckman",
            "back": "Forming (Hình thành) → Storming (Sóng gió) → Norming (Chuẩn hóa) → Performing (Hiệu suất cao) → Adjourning (Giải tán)."
          },
          {
            "id": "prj_fc3_5",
            "front": "Chiến lược giải quyết xung đột bền vững nhất",
            "back": "Collaborate / Problem Solve (Hợp tác giải quyết vấn đề): tìm giải pháp Win–Win dựa trên dữ liệu và mục tiêu chung."
          },
          {
            "id": "prj_fc3_6",
            "front": "Quyền lực hiệu quả nhất của PM trong mô hình Ma trận",
            "back": "Expert Power (uy tín năng lực chuyên môn) và Referent Power (sự tín nhiệm cá nhân, lãnh đạo phụng sự)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i03_quiz",
      "moduleId": "prj_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 3: Tổ chức & Đội ngũ Dự án (6 câu • 10 phút)",
      "summary": "Kiểm tra hiểu biết về cơ cấu tổ chức dự án, vai trò PM, mô hình Tuckman và quản trị xung đột (CLO1, CLO2, CLO4, CLO5).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "prj_q03_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3",
            "content": "Trong mô hình tổ chức dự án nào, Giám đốc dự án nắm quyền hạn cao nhất đối với nhân sự toàn thời gian và ngân sách dự án?",
            "options": [
              {
                "id": "a",
                "text": "Mô hình tổ chức theo Dự án Thuần túy (Projectized)"
              },
              {
                "id": "b",
                "text": "Mô hình tổ chức theo Chức năng (Functional)"
              },
              {
                "id": "c",
                "text": "Mô hình Ma trận yếu (Weak Matrix)"
              },
              {
                "id": "d",
                "text": "Nhóm làm việc tự phát không có trưởng nhóm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trong tổ chức Projectized, đội ngũ dự án được tách riêng làm việc chuyên trách và báo cáo trực tiếp cho Giám đốc dự án."
          },
          {
            "id": "prj_q03_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3",
            "content": "Trong mô hình phát triển đội ngũ của Bruce Tuckman, giai đoạn nào thường nảy sinh nhiều bất đồng nhất về phương pháp làm việc và vai trò cá nhân?",
            "options": [
              {
                "id": "a",
                "text": "Giai đoạn Sóng gió (Storming)"
              },
              {
                "id": "b",
                "text": "Giai đoạn Hiệu suất cao (Performing)"
              },
              {
                "id": "c",
                "text": "Giai đoạn Giải tán (Adjourning)"
              },
              {
                "id": "d",
                "text": "Giai đoạn Chuẩn hóa (Norming)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Storming là giai đoạn các thành viên bắt đầu va chạm quan điểm và thử thách giới hạn trước khi đạt sự đồng thuận ở giai đoạn Norming."
          },
          {
            "id": "prj_q03_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3",
            "content": "Thách thức quản trị lớn nhất thường gặp khi doanh nghiệp vận hành theo Mô hình tổ chức Ma trận (Matrix) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Xung đột \"hai sếp\" khi nhân sự phải đồng thời báo cáo cho Trưởng phòng chức năng và Giám đốc dự án"
              },
              {
                "id": "b",
                "text": "Không thể huy động chuyên gia từ các phòng ban khác nhau"
              },
              {
                "id": "c",
                "text": "Bắt buộc phải sa thải toàn bộ nhân sự khi dự án kết thúc"
              },
              {
                "id": "d",
                "text": "Không cho phép triển khai nhiều hơn một dự án cùng lúc"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cấu trúc báo cáo song song trong mô hình Ma trận dễ gây quá tải hoặc mâu thuẫn ưu tiên nếu không phân định rõ quyền hạn What/When và Who/How."
          },
          {
            "id": "prj_q03_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3",
            "content": "Trong 5 chiến lược giải quyết xung đột dự án, chiến lược nào tạo ra kết quả bền vững nhất (Win–Win) bằng cách cùng phân tích gốc rễ vấn đề?",
            "options": [
              {
                "id": "a",
                "text": "Hợp tác / Giải quyết vấn đề (Collaborate / Problem Solve)"
              },
              {
                "id": "b",
                "text": "Ép buộc bằng mệnh lệnh (Force)"
              },
              {
                "id": "c",
                "text": "Né tránh hoàn toàn (Withdraw)"
              },
              {
                "id": "d",
                "text": "Chỉ trích công khai trước toàn công ty"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Collaborate hướng tới sự đồng thuận thực chất bằng cách tìm phương án sáng tạo đáp ứng mục tiêu cốt lõi của cả hai bên."
          },
          {
            "id": "prj_q03_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3",
            "content": "Bạn làm Giám đốc dự án trong mô hình Ma trận cân bằng và một chuyên viên phân tích dữ liệu bị Trưởng phòng CNTT giao thêm việc nội bộ khiến tiến độ dự án có nguy cơ trễ 1 tuần. Hành động phù hợp nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chủ động trao đổi trực tiếp với Trưởng phòng CNTT dựa trên mức độ ưu tiên chung của công ty để thống nhất tỷ lệ phân bổ thời gian cho chuyên viên đó"
              },
              {
                "id": "b",
                "text": "Quát mắng chuyên viên dữ liệu và yêu cầu bỏ mặc công việc của Trưởng phòng CNTT"
              },
              {
                "id": "c",
                "text": "Im lặng chấp nhận để dự án trễ hạn rồi đổ lỗi cho phòng CNTT vào ngày báo cáo"
              },
              {
                "id": "d",
                "text": "Tự ý ra quyết định kỷ luật cắt thưởng của nhân sự phòng CNTT"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trong mô hình Ma trận, xung đột phân bổ nguồn lực phải được giải quyết qua thương lượng trực tiếp giữa PM và Trưởng phòng chức năng vì lợi ích tổ chức."
          },
          {
            "id": "prj_q03_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3",
            "content": "Một dự án xây dựng nhà máy theo mô hình Dự án Thuần túy còn 2 tháng nữa là hoàn thành, nhưng năng suất của nhóm kỹ sư đột ngột giảm rõ rệt do lo ngại công việc tiếp theo. Giám đốc dự án nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Phối hợp sớm với phòng Nhân sự và Ban Giám đốc để công bố rõ lộ trình phân công sang các dự án kế tiếp cùng chế độ thưởng hoàn thành đúng hạn"
              },
              {
                "id": "b",
                "text": "Kéo dài dự án thêm 6 tháng để đội ngũ yên tâm hơn"
              },
              {
                "id": "c",
                "text": "Giữ bí mật mọi thông tin nhân sự cho tới ngày cuối cùng mới thông báo"
              },
              {
                "id": "d",
                "text": "Bỏ qua tâm lý đội ngũ và chỉ tăng cường kiểm tra chấm công"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chủ động giải tỏa \"hội chứng kết thúc dự án\" bằng lộ trình chuyển tiếp minh bạch giúp duy trì hiệu suất cao đến ngày bàn giao."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i04_art1",
      "moduleId": "prj_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Lập Kế hoạch Dự án, Cơ cấu Phân chia Công việc (WBS) & Ma trận Trách nhiệm RACI",
      "summary": "Trình tự lập kế hoạch dự án, phương pháp xây dựng WBS theo nguyên tắc 100% (Work Package) và tích hợp Ma trận trách nhiệm RACI (CLO4).",
      "contentText": "## 1. Ý nghĩa và Trình tự Lập Kế hoạch Dự án\n\nTrong quản trị dự án có câu châm ngôn kinh điển: **\"Thất bại trong lập kế hoạch chính là lập kế hoạch cho sự thất bại.\"** **Kế hoạch dự án** (*Project Management Plan*) là văn bản chuẩn gốc (*Baseline*) tích hợp phạm vi, tiến độ, ngân sách, chất lượng và rủi ro, dùng làm cơ sở để điều phối thực thi và đo lường sai lệch về sau.\n\nTrình tự 6 bước lập kế hoạch dự án chuẩn: *(1) Xác định rõ mục tiêu & phạm vi bàn giao → (2) Phân rã công việc bằng WBS → (3) Gán trách nhiệm bằng ma trận RACI → (4) Ước lượng thời gian & lập tiến độ CPM/PERT → (5) Ước lượng chi phí & lập ngân sách → (6) Tích hợp kế hoạch rủi ro, chất lượng và trình phê duyệt đường cơ sở (Baseline)*.\n\n### 2. Cơ cấu Phân chia Công việc (WBS — Work Breakdown Structure — CLO4)\n\n**WBS** là sơ đồ phân cấp hướng theo **sản phẩm bàn giao** (*Deliverable-oriented*) nhằm chia nhỏ toàn bộ phạm vi dự án thành các phần việc ngày càng nhỏ hơn, dễ quản lý, ước lượng và kiểm soát hơn. Đơn vị nhỏ nhất ở tầng đáy của WBS được gọi là **Gói công việc (Work Package)**.\n\n#### Bốn nguyên tắc vàng khi lập WBS\n1. **Quy tắc 100% (The 100% Rule):** Tổng toàn bộ các hạng mục con ở mỗi cấp phải bằng đúng **100%** phạm vi của hạng mục cha — không bỏ sót công việc cần làm và không đưa vào công việc nằm ngoài phạm vi dự án.\n2. **Độc lập và không chồng chéo (Mutually Exclusive):** Mỗi gói công việc chỉ xuất hiện ở đúng một nhánh WBS để tránh tính trùng chi phí hoặc hai nhóm làm cùng một việc.\n3. **Hướng sản phẩm bàn giao (Deliverables, không chỉ động từ rời rạc):** Dùng danh từ chỉ đầu ra rõ ràng (ví dụ: *1.2 Hệ thống thanh toán trực tuyến* thay vì ghi chung chung *Làm việc với ngân hàng*).\n4. **Quy tắc 8/80 (cho dự án vừa và lớn):** Mỗi gói công việc nên có quy mô đủ nhỏ để kiểm soát sát (thường từ 8 đến 80 giờ lao động, hoặc hoàn thành trong 1–2 tuần) và phải gắn với **1 người chịu trách nhiệm duy nhất**.\n\n### 3. Ma trận Trách nhiệm (RAM / RACI Matrix)\n\nSau khi có WBS, Giám đốc dự án kết nối từng Gói công việc với cơ cấu nhân sự (OBS) bằng **Ma trận RACI**:\n- **R (Responsible):** Người trực tiếp thực hiện gói công việc.\n- **A (Accountable):** Người chịu trách nhiệm phê duyệt cuối cùng (**bắt buộc mỗi hàng chỉ có duy nhất 1 chữ A**).\n- **C (Consulted):** Chuyên gia/bên liên quan được tham vấn hai chiều trước khi chốt.\n- **I (Informed):** Bên được cập nhật kết quả một chiều sau khi hoàn thành.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Cấu trúc WBS 3 cấp & RACI cho Dự án Ra mắt Website Thương mại Điện tử**\n> - **Cấp 1 (Dự án):** `1.0` Website Thương mại điện tử VNE Shop\n>   - **Cấp 2 (Hạng mục lớn):** `1.1` Nghiên cứu & Thiết kế UX/UI; `1.2` Phát triển Kỹ thuật; `1.3` Nội dung & Kiểm thử; `1.4` Ra mắt & Đào tạo.\n>   - **Cấp 3 (Gói công việc — Work Packages):** `1.1.1` Bản đặc tả yêu cầu (SRS); `1.1.2` Bộ Wireframe & Prototype; `1.2.1` CSDL & Giỏ hàng; `1.2.2` Tích hợp cổng thanh toán QR; `1.3.1` Nhập 200 SKU sản phẩm; `1.3.2` Báo cáo kiểm thử UAT.\n> - Với gói `1.2.2 Tích hợp cổng thanh toán QR`: Kỹ sư Backend (**R**), Giám đốc Dự án (**A**), Phòng Kế toán & Pháp chế (**C**), Ban Giám đốc (**I**).\n\n> [!TIP]\n> **Dùng quy tắc \"Từ điển WBS\" (WBS Dictionary) để khóa phạm vi**\n> Đi kèm sơ đồ cây WBS, hãy lập bảng **WBS Dictionary** ngắn gọn mô tả mã số, tiêu chí nghiệm thu, người phụ trách và ước lượng chi phí của từng Work Package — giúp mọi thành viên hiểu cùng một chuẩn nghiệm thu ngay từ ngày đầu.\n> Nguồn: [Project Management — UMN Open Textbook Library: Scope Planning & WBS](https://open.umn.edu/opentextbooks/textbooks/project-management).\n\n> [!WARNING]\n> **Lỗi WBS phổ biến: Có hai chữ \"A\" hoặc không có chữ \"R\" trên cùng một dòng RACI**\n> Nếu một gói công việc có 2 người cùng là Accountable (A), sẽ xảy ra tranh chấp hoặc đùn đẩy quyền quyết định; nếu thiếu Responsible (R), công việc đó chắc chắn sẽ bị bỏ quên trên giấy.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i04_art2",
      "moduleId": "prj_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Lập Ngân sách Dự án, Phương pháp Ước lượng Chi phí & Quỹ Dự phòng",
      "summary": "Phân biệt chi phí trực tiếp – gián tiếp, 4 phương pháp ước lượng chi phí (Analogous, Parametric, Bottom-up, 3-Point), đường cơ sở chi phí và quỹ dự phòng rủi ro.",
      "contentText": "## 1. Vai trò và Đặc điểm của Ngân sách Dự án (Project Budget)\n\n**Ngân sách dự án** không chỉ là một con số tổng chi phí mà là **kế hoạch phân bổ chi phí theo thời gian** (*Time-phased Budget*), cho biết từng tuần/tháng dự án cần giải ngân bao nhiêu tiền để đảm bảo dòng tiền không bị đứt gãy. Đường lũy kế ngân sách theo thời gian tạo nên **Đường cơ sở Chi phí (Cost Baseline — đường cong chữ S)** dùng để kiểm soát EVM ở Chương 7.\n\nCác yếu tố cấu thành chi phí dự án bao gồm:\n- **Chi phí trực tiếp (Direct Costs):** Gắn trực tiếp với gói công việc của dự án (tiền lương đội ngũ dự án, nguyên vật liệu, thuê máy móc chuyên dụng, thuê nhà thầu phụ).\n- **Chi phí gián tiếp (Indirect / Overhead Costs):** Chi phí quản lý chung phân bổ từ doanh nghiệp (điện nước văn phòng, khấu hao trụ sở, bộ phận kế toán – nhân sự hỗ trợ).\n\n### 2. Bốn Phương pháp Ước lượng Chi phí Dự án\n\n| Phương pháp ước lượng | Nguyên lý thực hiện | Độ chính xác & Thời điểm dùng |\n| :--- | :--- | :--- |\n| **1. Ước lượng Tương tự (*Analogous / Top-down*)** | Dựa vào số liệu lịch sử của dự án tương tự trước đó và điều chỉnh theo quy mô | Nhanh, rẻ nhưng sai số lớn ($-25\\%$ đến $+75\\%$); dùng ở giai đoạn **Khởi tạo** |\n| **2. Ước lượng Tham số (*Parametric*)** | Dùng đơn giá thống kê nhân với khối lượng (VD: $12 \\text{ triệu/m}^2 \\times 500 \\text{ m}^2$) | Khá chính xác nếu bộ đơn giá chuẩn và cập nhật |\n| **3. Ước lượng Từ dưới lên (*Bottom-up*)** | Ước lượng chi tiết từng **Work Package** ở tầng đáy WBS rồi cộng dồn lên tổng dự án | **Chính xác nhất** ($-5\\%$ đến $+10\\%$); tốn thời gian hơn, dùng để chốt **Cost Baseline** |\n| **4. Ước lượng 3 điểm (*Three-Point / PERT Cost*)** | Kết hợp 3 mức: Lạc quan ($C_O$), Khả dĩ nhất ($C_M$) và Bi quan ($C_P$): $C_E = \\frac{C_O + 4C_M + C_P}{6}$ | Giảm thiên kiến chủ quan khi hạng mục có độ bất định cao |\n\n### 3. Phân biệt Dự phòng Rủi ro (Contingency Reserve) và Dự phòng Quản lý (Management Reserve)\n\nĐể ngân sách không bị vỡ ngay khi giá vật tư biến động, cấu trúc tổng ngân sách dự án luôn có hai lớp đệm:\n- **Dự phòng rủi ro (Contingency Reserve):** Dành cho các rủi ro **đã nhận diện được** (*Known–Unknowns*, ví dụ: biến động tỷ giá 5%, mưa bão làm chậm thi công). Khoản này **nằm trong Đường cơ sở Chi phí (Cost Baseline)** và thuộc quyền điều hành của Giám đốc dự án.\n- **Dự phòng quản lý (Management Reserve):** Dành cho các biến cố **bất ngờ chưa lường trước** (*Unknown–Unknowns*, ví dụ: thay đổi luật thuế đột ngột, đứt gãy chuỗi cung ứng toàn cầu). Khoản này nằm **ngoài Cost Baseline** (cộng với Cost Baseline tạo thành Tổng ngân sách dự án) và phải xin phê duyệt của Ban Giám đốc/Nhà tài trợ khi sử dụng.\n\n> [!EXAMPLE]\n> **Ví dụ tính toán: Ước lượng chi phí 3 điểm (Three-Point) & Tổng ngân sách dự án**\n> Gói công việc phát triển ứng dụng di động có 3 mức ước lượng chi phí: Lạc quan $C_O = 180$ triệu, Khả dĩ nhất $C_M = 210$ triệu, Bi quan $C_P = 300$ triệu đồng.\n> - Chi phí kỳ vọng theo phân phối Beta (PERT):\n> $$C_E = \\frac{180 + 4(210) + 300}{6} = \\frac{1320}{6} = 220 \\text{ triệu đồng}$$\n> - Nếu tổng chi phí trực tiếp và gián tiếp của toàn dự án là 1.000 triệu, Quỹ dự phòng rủi ro 10% (100 triệu) $\\Rightarrow$ **Cost Baseline = 1.100 triệu đồng**. Cộng thêm Quỹ dự phòng quản lý 5% (55 triệu) $\\Rightarrow$ **Tổng ngân sách dự án = 1.155 triệu đồng**.\n\n> [!TIP]\n> **Kết hợp Top-down ở vòng sơ tuyển và Bottom-up khi lập kế hoạch chi tiết**\n> Đừng mất 3 tuần ước lượng Bottom-up cho một ý tưởng dự án chưa chắc được duyệt. Hãy dùng **Analogous / Parametric** ở giai đoạn Khởi tạo để Ban Giám đốc chốt chủ trương, sau đó mới triển khai **Bottom-up từ WBS** để khóa ngân sách chính thức.\n> Nguồn: [Project Management from Simple to Complex — UMN Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/project-management-from-simple-to-complex).\n\n> [!WARNING]\n> **Tránh hành vi \"Độn chi phí cảm tính\" (Budget Padding)**\n> Việc mỗi thành viên tự ý cộng thêm 20–30% \"phòng hờ\" ẩn vào ước lượng của mình làm ngân sách phình to mất tính cạnh tranh và dễ dẫn tới định luật Parkinson (*công việc tự nở ra để tiêu hết toàn bộ tiền và thời gian được cấp*). Hãy ước lượng trung thực và tách minh bạch Quỹ dự phòng rủi ro riêng.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=wEWhnodF6ig",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i04_vid1",
      "moduleId": "prj_m04",
      "itemType": "VIDEO",
      "title": "Video 4.1: What is a Work Breakdown Structure (WBS)? (ProjectManager)",
      "summary": "Hướng dẫn trực quan cách phân rã phạm vi dự án thành sơ đồ WBS, gói công việc (Work Packages) và liên kết với ngân sách – tiến độ.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i04_fc",
      "moduleId": "prj_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: WBS, RACI & Ngân sách Dự án (6 thẻ)",
      "summary": "Ôn nhanh Quy tắc 100% của WBS, Work Package, RACI, ước lượng Bottom-up, 3-Point và 2 loại quỹ dự phòng.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "prj_fc4_1",
            "front": "Quy tắc 100% trong WBS",
            "back": "Tổng tất cả các hạng mục con ở mỗi cấp phân rã phải bao phủ đúng 100% phạm vi của hạng mục cha — không thiếu và không thừa."
          },
          {
            "id": "prj_fc4_2",
            "front": "Gói công việc (Work Package)",
            "back": "Đơn vị nhỏ nhất ở tầng đáy của WBS có thể ước lượng chính xác chi phí, thời gian và giao cho 1 người chịu trách nhiệm cụ thể."
          },
          {
            "id": "prj_fc4_3",
            "front": "Nguyên tắc chữ A trong Ma trận RACI",
            "back": "Mỗi gói công việc bắt buộc chỉ có duy nhất 1 người giữ vai trò Accountable (A) để đảm bảo rõ ràng quyền phê duyệt cuối cùng."
          },
          {
            "id": "prj_fc4_4",
            "front": "Ước lượng Từ dưới lên (Bottom-up Estimating)",
            "back": "Ước lượng chi phí chi tiết cho từng Work Package rồi cộng dồn lên tổng dự án — tốn thời gian hơn nhưng chính xác nhất."
          },
          {
            "id": "prj_fc4_5",
            "front": "Công thức Ước lượng 3 điểm (Beta/PERT)",
            "back": "C_E = (C_O + 4×C_M + C_P) / 6 — cân bằng giữa mức lạc quan, khả dĩ nhất và bi quan."
          },
          {
            "id": "prj_fc4_6",
            "front": "Contingency Reserve vs. Management Reserve",
            "back": "Contingency Reserve (rủi ro đã biết) nằm TRONG Cost Baseline do PM quản lý; Management Reserve (rủi ro chưa biết) nằm NGOÀI Cost Baseline do Lãnh đạo duyệt."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i04_quiz",
      "moduleId": "prj_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 4: Lập Kế hoạch, WBS & Ngân sách (6 câu • 10 phút)",
      "summary": "Kiểm tra kỹ năng xây dựng WBS, áp dụng RACI và ước lượng ngân sách dự án (CLO4, CLO5).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "prj_q04_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4",
            "content": "Đơn vị công việc nhỏ nhất ở tầng đáy của Cơ cấu Phân chia Công việc (WBS) được gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Gói công việc (Work Package)"
              },
              {
                "id": "b",
                "text": "Tôn chỉ dự án (Project Charter)"
              },
              {
                "id": "c",
                "text": "Đường găng dự án (Critical Path)"
              },
              {
                "id": "d",
                "text": "Quỹ dự phòng quản lý (Management Reserve)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Work Package là cấp thấp nhất trong WBS giúp ước lượng chi phí, thời gian và gán trách nhiệm thực thi rõ ràng."
          },
          {
            "id": "prj_q04_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4",
            "content": "Phương pháp ước lượng chi phí nào cho độ chính xác cao nhất khi đã có sơ đồ WBS chi tiết?",
            "options": [
              {
                "id": "a",
                "text": "Ước lượng từ dưới lên (Bottom-up Estimating)"
              },
              {
                "id": "b",
                "text": "Ước lượng tương tự sơ bộ (Analogous)"
              },
              {
                "id": "c",
                "text": "Ước lượng theo cảm tính cá nhân không dựa trên WBS"
              },
              {
                "id": "d",
                "text": "Chỉ lấy ngân sách năm ngoái chia đôi"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Bottom-up cộng dồn chi phí từ từng gói công việc cụ thể ở tầng đáy WBS nên có biên độ sai số nhỏ nhất (-5% đến +10%)."
          },
          {
            "id": "prj_q04_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4",
            "content": "Điểm khác biệt quan trọng giữa Quỹ dự phòng rủi ro (Contingency Reserve) và Quỹ dự phòng quản lý (Management Reserve) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Contingency Reserve nằm trong Cost Baseline dành cho rủi ro đã nhận diện (do PM quản lý), còn Management Reserve nằm ngoài Cost Baseline cho biến cố bất ngờ (do Lãnh đạo duyệt)"
              },
              {
                "id": "b",
                "text": "Management Reserve dùng để chi trả lương cố định hằng tháng của nhân viên"
              },
              {
                "id": "c",
                "text": "Contingency Reserve chỉ áp dụng cho dự án đã hoàn thành"
              },
              {
                "id": "d",
                "text": "Hai quỹ này hoàn toàn giống nhau và không cần tách biệt"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tách rõ hai quỹ giúp đảm bảo tính minh bạch ngân sách và phân quyền phê duyệt rõ ràng khi phát sinh rủi ro."
          },
          {
            "id": "prj_q04_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4",
            "content": "Quy tắc 100% trong lập WBS đòi hỏi điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Tổng tất cả các nhánh con ở mỗi cấp phải bao phủ trọn vẹn 100% phạm vi dự án, không bỏ sót và không đưa thêm việc ngoài phạm vi"
              },
              {
                "id": "b",
                "text": "Mọi dự án bắt buộc phải có đúng 100 gói công việc"
              },
              {
                "id": "c",
                "text": "100% nhân sự công ty đều phải tham gia mọi gói công việc"
              },
              {
                "id": "d",
                "text": "Chi phí dự phòng phải bằng 100% chi phí trực tiếp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quy tắc 100% đảm bảo WBS phản ánh đầy đủ và chính xác toàn bộ phạm vi bàn giao đã cam kết của dự án."
          },
          {
            "id": "prj_q04_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4",
            "content": "Một gói công việc thiết kế nội thất có 3 mức ước lượng chi phí: Lạc quan = 90 triệu, Khả dĩ nhất = 120 triệu, Bi quan = 210 triệu đồng. Theo công thức 3 điểm (Beta/PERT), chi phí kỳ vọng bằng bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "130 triệu đồng"
              },
              {
                "id": "b",
                "text": "140 triệu đồng"
              },
              {
                "id": "c",
                "text": "120 triệu đồng"
              },
              {
                "id": "d",
                "text": "150 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "C_E = (90 + 4 × 120 + 210) / 6 = (90 + 480 + 210) / 6 = 780 / 6 = 130 triệu đồng."
          },
          {
            "id": "prj_q04_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4",
            "content": "Khi kiểm tra bảng RACI của nhóm dự án, bạn thấy ở dòng \"1.2.3 Kiểm thử bảo mật hệ thống\" có 2 người cùng ghi chữ A và không có ai ghi chữ R. Nhận định nào chính xác?",
            "options": [
              {
                "id": "a",
                "text": "Bảng RACI sai quy chuẩn: cần chọn duy nhất 1 người giữ vai trò A và phân công rõ ít nhất 1 người giữ vai trò R trực tiếp thực hiện"
              },
              {
                "id": "b",
                "text": "Bảng RACI rất tốt vì có nhiều người cùng chịu trách nhiệm phê duyệt sẽ an toàn hơn"
              },
              {
                "id": "c",
                "text": "Không cần vai trò R vì người giữ vai trò I sẽ tự làm công việc kiểm thử"
              },
              {
                "id": "d",
                "text": "Chỉ cần xóa hẳn gói công việc kiểm thử bảo mật khỏi WBS"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mỗi dòng RACI bắt buộc phải có đúng 1 Accountable (A) và ít nhất 1 Responsible (R) để công việc thực sự có người làm và có đầu mối chịu trách nhiệm."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i05_art1",
      "moduleId": "prj_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Lập Tiến độ Dự án — Biểu đồ Gantt, Sơ đồ Mạng AOA/AON & Phương pháp Đường găng (CPM)",
      "summary": "Mối quan hệ phụ thuộc công việc (FS, SS, FF, SF), vẽ sơ đồ mạng AOA và AON, tính toán ES/EF/LS/LF, thời gian dự trữ (Slack/Float) và xác định Đường găng CPM.",
      "contentText": "## 1. Tiến độ Dự án, Biểu đồ Gantt và Bốn Mối quan hệ Phụ thuộc\n\nTừ các gói công việc (Work Packages) của WBS, bước tiếp theo là sắp xếp trình tự và thời gian thực hiện để lập **Tiến độ Dự án (Project Schedule — CLO4)**. **Biểu đồ Gantt** (do Henry Gantt sáng tạo) biểu diễn các công việc bằng thanh ngang theo trục thời gian — rất trực quan để báo cáo lãnh đạo, nhưng khó thể hiện rõ quan hệ logic phức tạp và tác động dây chuyền khi một công việc bị trễ. Do đó, các dự án chuyên nghiệp sử dụng **Sơ đồ mạng (Network Diagram)** với 4 loại quan hệ phụ thuộc:\n- **FS (Finish-to-Start — Kết thúc → Bắt đầu):** Công việc B chỉ bắt đầu khi A đã kết thúc (phổ biến nhất, chiếm hơn 90%).\n- **SS (Start-to-Start — Bắt đầu → Bắt đầu):** B có thể bắt đầu ngay khi A bắt đầu (ví dụ: viết tài liệu hướng dẫn song song với lập trình).\n- **FF (Finish-to-Finish — Kết thúc → Kết thúc):** B không thể kết thúc trước khi A kết thúc.\n- **SF (Start-to-Finish — Bắt đầu → Kết thúc):** Hiếm gặp (ví dụ: ca trực cũ chỉ kết thúc khi ca trực mới bắt đầu).\n\n### 2. Sơ đồ Mạng AOA vs. AON và Phương pháp Đường găng (CPM)\n\n- **AOA (Activity-on-Arrow):** Công việc biểu diễn bằng mũi tên, sự kiện là các nút tròn; đôi khi cần thêm **công việc giả (Dummy Activity)** có thời gian bằng 0 để giữ đúng quan hệ logic.\n- **AON (Activity-on-Node):** Công việc nằm ngay trong ô hình chữ nhật, mũi tên chỉ mối quan hệ trước – sau. AON không cần công việc giả và là chuẩn mặc định của MS Project, Primavera.\n\n**Phương pháp Đường găng (CPM — Critical Path Method)** sử dụng hai lượt quét để tính 4 thông số thời gian cho mỗi công việc $i$ có thời lượng $D_i$:\n1. **Lượt đi thuận (Forward Pass — từ đầu đến cuối):**\n$$ES_i = \\max(EF_{\\text{trước}}), \\quad EF_i = ES_i + D_i$$\n2. **Lượt đi ngược (Backward Pass — từ cuối về đầu):**\n$$LF_i = \\min(LS_{\\text{sau}}), \\quad LS_i = LF_i - D_i$$\n3. **Thời gian dự trữ toàn phần (Total Slack / Float):**\n$$S_i = LS_i - ES_i = LF_i - EF_i$$\n\n**Đường găng (Critical Path)** là **con đường dài nhất** xuyên qua sơ đồ mạng nối các công việc có **thời gian dự trữ $S_i = 0$**. Tổng thời gian trên đường găng chính là **thời gian hoàn thành sớm nhất của toàn dự án**. Mọi sự chậm trễ dù chỉ 1 ngày của một công việc găng sẽ làm **trễ toàn bộ dự án 1 ngày**.\n\n> [!EXAMPLE]\n> **Ví dụ tính toán CPM có lời giải: Xác định Đường găng dự án mở chi nhánh**\n> Xét 5 công việc: **A** (3 tuần, không có việc trước), **B** (4 tuần, sau A), **C** (2 tuần, sau A), **D** (5 tuần, sau B), **E** (3 tuần, sau C và D).\n> - **Lượt thuận:** $A(0,3)$; $B(3,7)$; $C(3,5)$; $D(7,12)$; $E(\\max(5,12)=12, 15)$. Tổng thời gian dự án là **15 tuần**.\n> - **Lượt ngược:** $E(12,15)$; $D(7,12)$; $B(3,7)$; $C(10,12)$; $A(0,3)$.\n> - **Thời gian dự trữ:** $S_A = S_B = S_D = S_E = 0$; $S_C = 10 - 3 = 7$ tuần.\n> - **Kết luận:** Đường găng là **A → B → D → E (15 tuần)**. Công việc C có 7 tuần dự trữ nên có thể linh hoạt điều chuyển nhân lực sang hỗ trợ nhánh găng nếu cần.\n\n> [!TIP]\n> **Nhớ nhanh nguyên tắc \"Thuận lấy MAX — Ngược lấy MIN\"**\n> Khi một công việc có nhiều công việc đi trước, ở lượt đi thuận luôn chọn **giá trị lớn nhất (MAX)** của các $EF$ đi trước. Ngược lại, ở lượt đi ngược khi một công việc đi tới nhiều công việc sau, luôn chọn **giá trị nhỏ nhất (MIN)** của các $LS$ đi sau.\n> Nguồn: [Project Management — UMN Open Textbook Library: Project Scheduling & CPM](https://open.umn.edu/opentextbooks/textbooks/project-management).\n\n> [!WARNING]\n> **Dự án có thể tồn tại nhiều hơn một Đường găng cùng lúc**\n> Nhiều sinh viên lầm tưởng mỗi dự án chỉ có duy nhất 1 đường găng. Thực tế, một mạng lưới có thể có 2 hoặc 3 đường găng song song có cùng tổng thời lượng lớn nhất — khi đó mức độ rủi ro trễ tiến độ của dự án tăng lên gấp bội.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i05_art2",
      "moduleId": "prj_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Sơ đồ Mạng PERT — Ước lượng Thời gian 3 Điểm & Tính Xác suất Hoàn thành Dự án",
      "summary": "Sự khác biệt giữa CPM và PERT, công thức tính thời gian kỳ vọng, phương sai, độ lệch chuẩn đường găng và tính xác suất hoàn thành dự án bằng phân phối chuẩn Z.",
      "contentText": "## 1. Khi nào dùng PERT thay cho CPM?\n\nCPM giả định thời gian thực hiện mỗi công việc là một con số **xác định chắc chắn** (*Deterministic*), phù hợp cho các dự án quen thuộc đã làm nhiều lần. Ngược lại, với các dự án nghiên cứu phát triển (R&D), phần mềm mới hay công trình phức tạp có nhiều bất định, ta sử dụng **PERT (Program Evaluation and Review Technique)** — phương pháp xác suất (*Probabilistic*) dùng **3 mức ước lượng thời gian** cho mỗi công việc:\n- **$a$ (Optimistic — Lạc quan):** Thời gian ngắn nhất trong điều kiện thuận lợi nhất.\n- **$m$ (Most Likely — Khả dĩ nhất):** Thời gian có khả năng xảy ra cao nhất trong điều kiện bình thường.\n- **$b$ (Pessimistic — Bi quan):** Thời gian dài nhất khi gặp trục trặc lớn.\n\n### 2. Bộ Công thức Vàng của Sơ đồ Mạng PERT\n\nTheo phân phối Beta, thời gian kỳ vọng $t_e$ và phương sai $\\sigma^2$ của từng công việc được tính bằng:\n$$t_e = \\frac{a + 4m + b}{6}, \\qquad \\sigma^2 = \\left(\\frac{b - a}{6}\\right)^2$$\n\nSau khi dùng $t_e$ để tìm đường găng như trong CPM, theo Định lý Giới hạn Trung tâm, tổng thời gian hoàn thành dự án $T$ xấp xỉ tuân theo phân phối chuẩn với:\n- **Thời gian kỳ vọng dự án ($T_E$):** Tổng $t_e$ của các công việc nằm **trên đường găng**: $T_E = \\sum_{i \\in CP} t_{e,i}$.\n- **Phương sai & Độ lệch chuẩn dự án ($\\sigma_P$):** Tổng phương sai của các công việc **chỉ trên đường găng**:\n$$\\sigma_P^2 = \\sum_{i \\in CP} \\sigma_i^2 \\implies \\sigma_P = \\sqrt{\\sum_{i \\in CP} \\sigma_i^2}$$\n- **Xác suất hoàn thành dự án trong thời hạn mục tiêu $T_S$:** Quy đổi sang trị số chuẩn hóa $Z$ rồi tra bảng phân phối chuẩn tắc (hoặc hàm Excel NORM.S.DIST):\n$$Z = \\frac{T_S - T_E}{\\sigma_P}$$\n\n| Giá trị $Z$ chuẩn hóa | Xác suất hoàn thành đúng hạn $P(T \\le T_S)$ | Ý nghĩa quản trị |\n| :---: | :---: | :--- |\n| $Z = 0{,}00$ | **50,0%** | Thời hạn mục tiêu đúng bằng $T_E$ (rủi ro trễ 50%) |\n| $Z = +1{,}00$ | **84,1%** | Khá an toàn cho các dự án thông thường |\n| $Z = +1{,}65$ | **95,0%** | Mức cam kết tin cậy cao với khách hàng quan trọng |\n| $Z = +2{,}00$ | **97,7%** | Mức an toàn rất cao cho dự án chiến lược |\n| $Z = -1{,}00$ | **15,9%** | Rất rủi ro — cần đẩy nhanh tiến độ (Crashing/Fast-tracking) |\n\n> [!EXAMPLE]\n> **Ví dụ tính toán PERT có lời giải: Tính xác suất hoàn thành dự án trong 22 tuần**\n> Giả sử đường găng của dự án gồm 3 công việc A, B, C với thông số $(a, m, b)$ tính theo tuần:\n> - **A:** $(4, 6, 8) \\Rightarrow t_{e,A} = \\frac{4+24+8}{6} = 6$; $\\sigma_A^2 = \\left(\\frac{8-4}{6}\\right)^2 = \\frac{16}{36} \\approx 0{,}44$.\n> - **B:** $(5, 7, 15) \\Rightarrow t_{e,B} = \\frac{5+28+15}{6} = 8$; $\\sigma_B^2 = \\left(\\frac{15-5}{6}\\right)^2 = \\frac{100}{36} \\approx 2{,}78$.\n> - **C:** $(4, 6, 8) \\Rightarrow t_{e,C} = 6$; $\\sigma_C^2 = \\frac{16}{36} \\approx 0{,}44$.\n> - **Tổng trên đường găng:** $T_E = 6 + 8 + 6 = 20$ tuần; $\\sigma_P^2 = 0{,}44 + 2{,}78 + 0{,}44 = 3{,}66 \\Rightarrow \\sigma_P = \\sqrt{3{,}66} \\approx 1{,}91$ tuần.\n> - **Xác suất hoàn thành trong $T_S = 22$ tuần:** $Z = \\frac{22 - 20}{1{,}91} \\approx +1{,}05 \\Rightarrow P(Z \\le 1{,}05) \\approx 85{,}3\\%$. Dự án có hơn 85% khả năng về đích trong 22 tuần.\n\n> [!TIP]\n> **Cộng PHƯƠNG SAI trước, lấy CĂN BẬC HAI sau cùng!**\n> Công thức chuẩn là $\\sigma_P = \\sqrt{\\sigma_1^2 + \\sigma_2^2 + \\dots + \\sigma_k^2}$ (chỉ lấy các công việc **trên đường găng**), tuyệt đối KHÔNG cộng thẳng các độ lệch chuẩn $\\sigma_1 + \\sigma_2$ vì sẽ làm sai lệch hoàn toàn kết quả xác suất $Z$.\n> Nguồn: [Project Management from Simple to Complex — UMN Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/project-management-from-simple-to-complex).\n\n> [!WARNING]\n> **Bẫy \"Hội tụ đường nhánh\" (Merge Bias) trong PERT**\n> Nếu dự án có một đường không găng có tổng thời gian gần sát đường găng nhưng độ lệch chuẩn rất lớn, xác suất thực tế hoàn thành đúng hạn của toàn dự án có thể thấp hơn kết quả tính riêng từ một đường găng. Khi gặp trường hợp này, cần kiểm tra xác suất của cả hai nhánh.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=-TDh-5n90vk",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i05_vid1",
      "moduleId": "prj_m05",
      "itemType": "VIDEO",
      "title": "Video 5.1: Project Scheduling — PERT/CPM & Finding Critical Path (Joshua Emmanuel)",
      "summary": "Hướng dẫn giải bài tập sơ đồ mạng AON, lượt đi thuận – lượt đi ngược, tính Slack và xác định Đường găng từng bước cực kỳ dễ hiểu.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 11,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i05_fc",
      "moduleId": "prj_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Sơ đồ Mạng CPM & PERT (6 thẻ)",
      "summary": "Ôn nhanh AOA/AON, Đường găng, Thời gian dự trữ (Slack), Công thức PERT 3 điểm và chỉ số Z.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "prj_fc5_1",
            "front": "Đường găng (Critical Path)",
            "back": "Con đường dài nhất xuyên qua sơ đồ mạng nối các công việc có thời gian dự trữ bằng 0; quyết định thời gian hoàn thành sớm nhất của dự án."
          },
          {
            "id": "prj_fc5_2",
            "front": "Thời gian dự trữ toàn phần (Total Slack / Float)",
            "back": "S = LS - ES = LF - EF: khoảng thời gian tối đa một công việc có thể trễ mà không làm trễ ngày kết thúc toàn dự án."
          },
          {
            "id": "prj_fc5_3",
            "front": "Sơ đồ mạng AOA vs. AON",
            "back": "AOA đặt công việc trên mũi tên (có thể cần công việc giả); AON đặt công việc trong nút hộp chữ nhật (không cần công việc giả)."
          },
          {
            "id": "prj_fc5_4",
            "front": "Công thức thời gian kỳ vọng PERT",
            "back": "t_e = (a + 4m + b) / 6, với a là lạc quan, m là khả dĩ nhất, b là bi quan."
          },
          {
            "id": "prj_fc5_5",
            "front": "Công thức phương sai công việc trong PERT",
            "back": "sigma^2 = ((b - a) / 6)^2; phương sai toàn dự án bằng tổng phương sai các công việc nằm trên đường găng."
          },
          {
            "id": "prj_fc5_6",
            "front": "Trị số chuẩn hóa Z trong PERT",
            "back": "Z = (T_S - T_E) / sigma_P; khi T_S = T_E thì Z = 0, xác suất hoàn thành đúng hạn là 50%."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i05_quiz",
      "moduleId": "prj_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 5: Lập Tiến độ Dự án CPM & PERT (6 câu • 10 phút)",
      "summary": "Kiểm tra kỹ năng tính ES/EF/LS/LF, xác định Đường găng CPM và tính xác suất PERT (CLO4, CLO5).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "prj_q05_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5",
            "content": "Đặc điểm cốt lõi của mọi công việc nằm trên Đường găng (Critical Path) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Có thời gian dự trữ toàn phần (Total Slack) bằng 0"
              },
              {
                "id": "b",
                "text": "Là công việc có chi phí thấp nhất trong dự án"
              },
              {
                "id": "c",
                "text": "Có thể trì hoãn tùy ý mà không ảnh hưởng ngày kết thúc dự án"
              },
              {
                "id": "d",
                "text": "Luôn có thời lượng ngắn nhất trong sơ đồ mạng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mọi công việc trên đường găng đều có Slack = 0 nên bất kỳ sự chậm trễ nào cũng trực tiếp kéo dài thời gian toàn dự án."
          },
          {
            "id": "prj_q05_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5",
            "content": "Mối quan hệ phụ thuộc FS (Finish-to-Start) giữa công việc A và công việc B có nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Công việc B chỉ được bắt đầu sau khi công việc A đã hoàn thành"
              },
              {
                "id": "b",
                "text": "Công việc A và B phải bắt đầu trong cùng một ngày"
              },
              {
                "id": "c",
                "text": "Công việc B phải hoàn thành trước khi công việc A bắt đầu"
              },
              {
                "id": "d",
                "text": "Hai công việc hoàn toàn độc lập không liên quan nhau"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Finish-to-Start là quan hệ tuần tự phổ biến nhất trong sơ đồ mạng dự án: A kết thúc thì B mới bắt đầu."
          },
          {
            "id": "prj_q05_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5",
            "content": "Ưu điểm nổi bật của sơ đồ mạng AON (Activity-on-Node) so với sơ đồ mạng AOA (Activity-on-Arrow) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Không cần sử dụng công việc giả (Dummy Activity) và dễ dàng thể hiện đủ 4 mối quan hệ FS, SS, FF, SF"
              },
              {
                "id": "b",
                "text": "Không cần biết thời gian thực hiện của từng công việc"
              },
              {
                "id": "c",
                "text": "Tự động rút ngắn thời gian dự án đi một nửa"
              },
              {
                "id": "d",
                "text": "Chỉ dùng cho dự án có dưới 3 công việc"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "AON biểu diễn trực tiếp công việc trong các ô nút nên tránh được rắc rối vẽ mũi tên nét đứt của công việc giả trong AOA."
          },
          {
            "id": "prj_q05_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5",
            "content": "Trong phương pháp PERT, nếu thời hạn cam kết với khách hàng đúng bằng thời gian kỳ vọng trên đường găng (T_S = T_E), thì xác suất hoàn thành dự án đúng hạn là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "50%"
              },
              {
                "id": "b",
                "text": "100%"
              },
              {
                "id": "c",
                "text": "95%"
              },
              {
                "id": "d",
                "text": "10%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi T_S = T_E thì Z = (T_S - T_E)/sigma_P = 0, ứng với xác suất 50% trên đường cong phân phối chuẩn đối xứng."
          },
          {
            "id": "prj_q05_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5",
            "content": "Một công việc trong sơ đồ mạng PERT có thời gian lạc quan a = 4 ngày, khả dĩ nhất m = 7 ngày và bi quan b = 16 ngày. Thời gian kỳ vọng t_e và phương sai sigma^2 của công việc này là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "t_e = 8 ngày và phương sai sigma^2 = 4"
              },
              {
                "id": "b",
                "text": "t_e = 9 ngày và phương sai sigma^2 = 2"
              },
              {
                "id": "c",
                "text": "t_e = 7 ngày và phương sai sigma^2 = 12"
              },
              {
                "id": "d",
                "text": "t_e = 10 ngày và phương sai sigma^2 = 16"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "t_e = (4 + 4×7 + 16)/6 = 48/6 = 8 ngày; sigma = (16 - 4)/6 = 2 nên phương sai sigma^2 = 2^2 = 4."
          },
          {
            "id": "prj_q05_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5",
            "content": "Một dự án có thời gian kỳ vọng trên đường găng T_E = 30 tuần và tổng phương sai đường găng bằng 9. Hỏi trị số chuẩn hóa Z để hoàn thành dự án trong T_S = 33 tuần bằng bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "Z = +1,0 (xác suất hoàn thành khoảng 84,1%)"
              },
              {
                "id": "b",
                "text": "Z = +0,33 (xác suất khoảng 63%)"
              },
              {
                "id": "c",
                "text": "Z = -1,0 (xác suất khoảng 15,9%)"
              },
              {
                "id": "d",
                "text": "Z = +3,0 (xác suất khoảng 99,8%)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Độ lệch chuẩn sigma_P = căn bậc hai của 9 = 3 tuần; suy ra Z = (33 - 30) / 3 = +1,0 (ứng với xác suất 84,1%)."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i06_art1",
      "moduleId": "prj_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Phân bổ Nguồn lực — Biểu đồ Chất tải, Điều hòa Nguồn lực & Nguồn lực Hạn chế",
      "summary": "Phân loại nguồn lực dự án, lập Biểu đồ chất tải (Resource Histogram), kỹ thuật Điều hòa nguồn lực (Resource Smoothing/Leveling) và quy tắc ưu tiên phân bổ nguồn lực có hạn.",
      "contentText": "## 1. Nguồn lực Dự án và Bài toán Phân bổ Nguồn lực\n\nSau khi lập sơ đồ mạng CPM/PERT, Giám đốc dự án thường đối mặt với một thực tế khắc nghiệt: sơ đồ tiến độ giả định **nguồn lực là vô hạn**, nhưng ngoài đời thực doanh nghiệp chỉ có số lượng kỹ sư, máy móc và vốn hữu hạn. Nguồn lực dự án chia thành 2 nhóm chính:\n- **Nguồn lực tái tạo (Renewable Resources):** Nhân sự, máy móc, thiết bị, mặt bằng — có giới hạn công suất tối đa trong mỗi kỳ (ngày/tuần).\n- **Nguồn lực tiêu hao (Consumable Resources):** Nguyên vật liệu, nhiên liệu, ngân sách tiền mặt — dùng xong là hết.\n\n**Biểu đồ chất tải nguồn lực (Resource Loading Histogram)** cộng tổng nhu cầu nguồn lực của tất cả các công việc diễn ra đồng thời trong từng tuần. Biểu đồ này nhanh chóng phát hiện các **\"đỉnh quá tải\" (Over-allocation)** — nơi nhu cầu nhân sự vọt lên vượt quá năng lực hiện có của doanh nghiệp.\n\n### 2. Điều hòa Nguồn lực (Resource Smoothing) vs. Phân bổ Nguồn lực Hạn chế (Resource Leveling)\n\n| Tiêu chí | Điều hòa Nguồn lực (*Resource Smoothing*) | Cân bằng / Phân bổ Nguồn lực Hạn chế (*Resource Leveling*) |\n| :--- | :--- | :--- |\n| **Ràng buộc cứng** | **Thời gian dự án cố định** (không làm thay đổi đường găng) | **Giới hạn nguồn lực cố định** (không vượt trần nhân sự/máy móc) |\n| **Cách thực hiện** | Chỉ dịch chuyển các công việc **không găng** trong phạm vi thời gian dự trữ (**Slack**) | Dịch chuyển công việc (kể cả làm thay đổi đường găng) khi nguồn lực không đủ |\n| **Tác động lên ngày kết thúc** | Không làm kéo dài ngày kết thúc dự án | **Có thể làm kéo dài** thời gian hoàn thành dự án |\n| **Mục tiêu** | Làm \"phẳng\" biểu đồ nhân lực, tránh cảnh tuần này quá tải tuần sau nhàn rỗi | Đảm bảo lịch trình khả thi thực tế trong giới hạn nhân sự/thiết bị hiện có |\n\n### 3. Các Quy tắc Ưu tiên (Heuristics) khi Phân bổ Nguồn lực có Hạn\n\nKhi nhiều công việc cùng cạnh tranh một nhóm chuyên gia có hạn trong cùng một tuần, phần mềm quản trị dự án áp dụng các quy tắc ưu tiên (Heuristic Rules) theo thứ tự phổ biến sau:\n1. **Thời gian dự trữ nhỏ nhất trước (Minimum Slack First):** Ưu tiên tuyệt đối các công việc găng ($Slack = 0$) và gần găng để ít gây trễ dự án nhất.\n2. **Thời lượng ngắn nhất trước (Shortest Task First):** Giải phóng nhanh nhiều gói công việc nhỏ để tạo đà tiến độ.\n3. **Bắt đầu muộn nhất sớm nhất (Earliest Late Start — Min LS):** Ngăn các công việc sắp chạm ngưỡng trễ đẩy lùi toàn bộ lịch trình.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Điều hòa nhân lực trong dự án kiểm thử phần mềm**\n> Công ty chỉ có đúng **6 kỹ sư kiểm thử**. Theo lịch khởi công sớm (Early Start), Tuần 3 cần tới 9 kỹ sư (quá tải 3 người) trong khi Tuần 4 chỉ cần 3 kỹ sư. Kiểm tra sơ đồ mạng thấy công việc **K** (cần 3 kỹ sư trong 1 tuần) nằm ở nhánh không găng và có thời gian dự trữ $Slack = 2$ tuần. Giám đốc dự án áp dụng **Điều hòa nguồn lực (Resource Smoothing)**: dời công việc K từ Tuần 3 sang Tuần 4. Kết quả: cả Tuần 3 và Tuần 4 đều sử dụng ổn định đúng **6 kỹ sư** mà không cần thuê ngoài và không trễ ngày bàn giao.\n\n> [!TIP]\n> **Luôn ưu tiên chạy Resource Smoothing trước khi chấp nhận kéo dài tiến độ**\n> Trước khi xin thêm ngân sách thuê ngoài hoặc xin gia hạn hợp đồng, hãy tận dụng triệt để thời gian dự trữ (Slack) của các công việc không găng để làm phẳng đỉnh quá tải nhân lực.\n> Nguồn: [Project Management — UMN Open Textbook Library: Resource Planning & Leveling](https://open.umn.edu/opentextbooks/textbooks/project-management).\n\n> [!WARNING]\n> **Không bỏ qua \"Hiệu ứng đa nhiệm\" (Multitasking Penalty)**\n> Chia 1 kỹ sư làm đồng thời 4 công việc (mỗi việc 25% thời gian) không mang lại 100% hiệu suất; thời gian chuyển đổi ngữ cảnh (*context switching*) làm mất đi 20–40% năng suất thực và tăng mạnh tỷ lệ lỗi kỹ thuật.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i06_art2",
      "moduleId": "prj_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Mối quan hệ Thời gian – Chi phí: Mô hình Đẩy nhanh Tiến độ (Crashing) & Chi phí Cực tiểu",
      "summary": "Kỹ thuật nén tiến độ Crashing và Fast-tracking, công thức tính Chi phí rút ngắn đơn vị (Crash Slope), quy trình tìm tổng chi phí cực tiểu (Trực tiếp + Gián tiếp).",
      "contentText": "## 1. Hai Kỹ thuật Nén Tiến độ Dự án (Schedule Compression)\n\nKhi khách hàng yêu cầu rút ngắn ngày bàn giao hoặc dự án bị chậm tiến độ cần lấy lại mốc thời gian, Giám đốc dự án có hai công cụ nén tiến độ kinh điển:\n1. **Làm song song (Fast-Tracking):** Chuyển các công việc vốn dự kiến làm tuần tự (FS) sang làm song song hoặc gối đầu một phần (ví dụ: vừa hoàn thiện thiết kế chi tiết phần thân vừa khởi công đào móng). *Ưu điểm:* ít tăng chi phí trực tiếp ngay lập tức; *rủi ro:* dễ phải làm lại (*Rework*) nếu thiết kế thay đổi.\n2. **Đẩy nhanh tiến độ (Crashing):** Bổ sung thêm nguồn lực (tăng ca, thêm nhân công, thuê thiết bị công suất cao hơn) để rút ngắn thời gian thực hiện của các công việc **trên đường găng** với mức tăng chi phí trực tiếp thấp nhất.\n\n### 2. Công thức Tính Chi phí Rút ngắn Đơn vị (Crash Cost per Period / Slope)\n\nMỗi công việc $i$ có hai trạng thái:\n- **Bình thường (Normal):** Thời gian $T_N$, Chi phí trực tiếp $C_N$.\n- **Rút ngắn tối đa (Crash):** Thời gian $T_C$, Chi phí trực tiếp $C_C$.\n\nSố đơn vị thời gian tối đa có thể rút ngắn là $\\Delta T_{max} = T_N - T_C$, và **Chi phí rút ngắn trên 1 đơn vị thời gian (Crash Slope $K_i$)** bằng:\n$$K_i = \\frac{C_C - C_N}{T_N - T_C}$$\n\n### 3. Quy trình 4 Bước Đẩy nhanh Tiến độ & Tìm Điểm Chi phí Cực tiểu\n\n1. **Bước 1:** Xác định Đường găng hiện tại và liệt kê tất cả các công việc **nằm trên đường găng** còn khả năng rút ngắn.\n2. **Bước 2:** Chọn công việc trên đường găng có **Crash Slope $K_i$ NHỎ NHẤT** để rút ngắn trước từng đơn vị thời gian (1 tuần/1 ngày). *(Lưu ý: Nếu xuất hiện 2 đường găng song song cùng lúc, bắt buộc phải rút ngắn đồng thời cả hai đường găng — chọn công việc chung hoặc cặp công việc có tổng $K_i$ nhỏ nhất).*\n3. **Bước 3:** Cập nhật lại độ dài các nhánh sau mỗi bước rút ngắn để kiểm tra xem có xuất hiện thêm đường găng mới không.\n4. **Bước 4 (Mô hình Chi phí Cực tiểu):** So sánh giữa **Chi phí trực tiếp tăng thêm** ($K_i$) với **Chi phí gián tiếp tiết kiệm được** (chi phí quản lý, thuê mặt bằng, tiền phạt chậm tiến độ mỗi tuần). Tiếp tục rút ngắn chừng nào **chi phí trực tiếp tăng thêm < chi phí gián tiếp tiết kiệm được** để tìm tổng chi phí nhỏ nhất:\n$$TC = \\text{Tổng chi phí trực tiếp} + \\text{Tổng chi phí gián tiếp}$$\n\n> [!EXAMPLE]\n> **Ví dụ tính toán Crashing có lời giải: Tìm phương án rút ngắn 2 tuần với chi phí thấp nhất**\n> Đường găng của dự án gồm 2 công việc nối tiếp A và B (các nhánh khác ngắn hơn nhiều), chi phí gián tiếp là **30 triệu đồng/tuần**:\n> - **Công việc A:** $T_N = 6$ tuần ($C_N = 100$ triệu), $T_C = 4$ tuần ($C_C = 140$ triệu) $\\Rightarrow K_A = \\frac{140 - 100}{6 - 4} = 20$ triệu/tuần.\n> - **Công việc B:** $T_N = 5$ tuần ($C_N = 150$ triệu), $T_C = 3$ tuần ($C_C = 230$ triệu) $\\Rightarrow K_B = \\frac{230 - 150}{5 - 3} = 40$ triệu/tuần.\n> - **Phân tích tối ưu:** Vì $K_A = 20 < K_B = 40$, ta ưu tiên rút ngắn **công việc A đi 2 tuần** (từ 6 xuống 4 tuần).\n> - **Hiệu quả chi phí:** Chi phí trực tiếp tăng thêm $2 \\times 20 = +40$ triệu, nhưng chi phí gián tiếp giảm được $2 \\times 30 = -60$ triệu $\\Rightarrow$ **Tổng chi phí dự án giảm ròng 20 triệu đồng** đồng thời về đích sớm hơn 2 tuần! Nếu tiếp tục rút ngắn B ($K_B = 40 > 30$) thì tổng chi phí sẽ tăng trở lại nên dừng tại đây để đạt **Chi phí cực tiểu**.\n\n> [!TIP]\n> **Chỉ Crashing các công việc NẰM TRÊN ĐƯỜNG GĂNG!**\n> Bỏ thêm tiền rút ngắn một công việc không găng (đang có Slack > 0) sẽ **không giúp dự án xong sớm hơn dù chỉ 1 ngày** — đó là sự lãng phí ngân sách thuần túy.\n> Nguồn: [Project Management from Simple to Complex — UMN Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/project-management-from-simple-to-complex).\n\n> [!WARNING]\n> **Định luật Brooks trong dự án phần mềm**\n> Trong các dự án công nghệ phức tạp, bổ sung ồ ạt lập trình viên mới vào giai đoạn cuối khi dự án đã trễ tiến độ thậm chí có thể làm dự án **trễ thêm** do tốn thời gian đào tạo và tăng gánh nặng giao tiếp. Cần cân nhắc kỹ tính chất công việc trước khi quyết định Crashing.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=mW4iF-458j0",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i06_vid1",
      "moduleId": "prj_m06",
      "itemType": "VIDEO",
      "title": "Video 6.1: Project Management — Crashing a Project (The Business Doctor)",
      "summary": "Minh họa từng bước tính Crash Slope, chọn công việc găng có chi phí rút ngắn nhỏ nhất và kiểm tra xuất hiện đường găng song song.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 9,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i06_fc",
      "moduleId": "prj_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Nguồn lực & Mô hình Crashing (6 thẻ)",
      "summary": "Ôn nhanh Resource Histogram, Smoothing vs. Leveling, Fast-Tracking, Crashing và Crash Slope.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "prj_fc6_1",
            "front": "Điều hòa nguồn lực (Resource Smoothing)",
            "back": "Dịch chuyển các công việc không găng trong phạm vi thời gian dự trữ (Slack) để làm phẳng biểu đồ nhân lực mà KHÔNG làm kéo dài tiến độ dự án."
          },
          {
            "id": "prj_fc6_2",
            "front": "Phân bổ nguồn lực hạn chế (Resource Leveling)",
            "back": "Điều chỉnh lịch trình để không vượt quá giới hạn nguồn lực hiện có — có thể làm thay đổi đường găng và kéo dài ngày kết thúc dự án."
          },
          {
            "id": "prj_fc6_3",
            "front": "Fast-Tracking (Làm song song)",
            "back": "Nén tiến độ bằng cách cho các công việc vốn tuần tự chạy song song hoặc gối đầu; ít tăng chi phí ngay nhưng tăng rủi ro phải làm lại (Rework)."
          },
          {
            "id": "prj_fc6_4",
            "front": "Crashing (Đẩy nhanh tiến độ)",
            "back": "Nén tiến độ bằng cách bổ sung nguồn lực/chi phí vào các công việc trên đường găng có chi phí rút ngắn đơn vị (Crash Slope) nhỏ nhất."
          },
          {
            "id": "prj_fc6_5",
            "front": "Công thức Crash Slope (Chi phí rút ngắn đơn vị)",
            "back": "K = (C_C - C_N) / (T_N - T_C): số tiền trực tiếp tăng thêm để rút ngắn công việc đi 1 đơn vị thời gian."
          },
          {
            "id": "prj_fc6_6",
            "front": "Điểm Chi phí Cực tiểu của Dự án",
            "back": "Điểm đạt tổng chi phí (Trực tiếp + Gián tiếp) thấp nhất khi dừng Crashing ngay trước lúc chi phí trực tiếp tăng thêm vượt quá chi phí gián tiếp tiết kiệm được."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i06_quiz",
      "moduleId": "prj_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 6: Phân bổ Nguồn lực & Crashing (6 câu • 10 phút)",
      "summary": "Kiểm tra kỹ năng điều hòa nguồn lực, Fast-tracking và bài toán tính Crash Slope / Chi phí cực tiểu (CLO1, CLO2, CLO5).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "prj_q06_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6",
            "content": "Kỹ thuật nén tiến độ nào thực hiện bằng cách cho các công việc vốn dự kiến làm tuần tự chuyển sang làm song song hoặc gối đầu nhau?",
            "options": [
              {
                "id": "a",
                "text": "Fast-Tracking (Làm song song)"
              },
              {
                "id": "b",
                "text": "Resource Smoothing (Điều hòa nguồn lực)"
              },
              {
                "id": "c",
                "text": "Bottom-up Estimating (Ước lượng từ dưới lên)"
              },
              {
                "id": "d",
                "text": "Lessons Learned (Tổng kết bài học)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Fast-Tracking rút ngắn lịch trình bằng cách gối đầu các công việc có thể làm song song, đổi lại tăng rủi ro chỉnh sửa lại (Rework)."
          },
          {
            "id": "prj_q06_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6",
            "content": "Khi thực hiện kỹ thuật Crashing (đẩy nhanh tiến độ bằng cách tăng nguồn lực), Giám đốc dự án phải chọn công việc nào trước tiên?",
            "options": [
              {
                "id": "a",
                "text": "Công việc nằm trên Đường găng có chi phí rút ngắn đơn vị (Crash Slope) nhỏ nhất"
              },
              {
                "id": "b",
                "text": "Công việc không găng có thời gian dự trữ lớn nhất"
              },
              {
                "id": "c",
                "text": "Công việc có chi phí rút ngắn đắt nhất dự án"
              },
              {
                "id": "d",
                "text": "Bất kỳ công việc nào nằm ở đầu dự án kể cả không nằm trên đường găng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chỉ rút ngắn công việc trên đường găng mới giảm được thời gian dự án, và chọn Crash Slope nhỏ nhất giúp tối ưu ngân sách."
          },
          {
            "id": "prj_q06_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6",
            "content": "Sự khác biệt cơ bản giữa Điều hòa nguồn lực (Resource Smoothing) và Phân bổ nguồn lực hạn chế (Resource Leveling) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Resource Smoothing chỉ dịch chuyển công việc trong phạm vi Slack nên không kéo dài ngày kết thúc, còn Resource Leveling ưu tiên giới hạn nguồn lực nên có thể kéo dài tiến độ"
              },
              {
                "id": "b",
                "text": "Resource Smoothing luôn làm kéo dài thời gian dự án gấp đôi"
              },
              {
                "id": "c",
                "text": "Resource Leveling chỉ dùng để cắt giảm ngân sách mua sắm nguyên liệu"
              },
              {
                "id": "d",
                "text": "Hai kỹ thuật này hoàn toàn không liên quan đến biểu đồ chất tải"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Smoothing giữ cứng hạn chót dự án (Time-constrained), còn Leveling giữ cứng trần nguồn lực (Resource-constrained)."
          },
          {
            "id": "prj_q06_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6",
            "content": "Vì sao khi đẩy nhanh tiến độ (Crashing), tổng chi phí toàn dự án đôi khi lại GIẢM xuống thay vì tăng lên?",
            "options": [
              {
                "id": "a",
                "text": "Khi chi phí trực tiếp tăng thêm để rút ngắn 1 tuần nhỏ hơn chi phí gián tiếp (quản lý, thuê mặt bằng, phạt trễ) tiết kiệm được trong tuần đó"
              },
              {
                "id": "b",
                "text": "Vì tăng ca luôn được miễn phí 100% chi phí nhân công"
              },
              {
                "id": "c",
                "text": "Vì chi phí gián tiếp luôn tăng vọt khi dự án hoàn thành sớm hơn"
              },
              {
                "id": "d",
                "text": "Vì tổng chi phí không bao gồm chi phí trực tiếp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tổng chi phí = Chi phí trực tiếp + Chi phí gián tiếp; nếu tiết kiệm gián tiếp lớn hơn phần tăng trực tiếp thì tổng chi phí ròng giảm."
          },
          {
            "id": "prj_q06_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6",
            "content": "Một công việc găng có thời gian bình thường 8 tuần (chi phí 200 triệu đồng) và có thể rút ngắn tối đa xuống 5 tuần (chi phí 275 triệu đồng). Chi phí rút ngắn đơn vị (Crash Slope) bằng bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "25 triệu đồng / tuần"
              },
              {
                "id": "b",
                "text": "75 triệu đồng / tuần"
              },
              {
                "id": "c",
                "text": "15 triệu đồng / tuần"
              },
              {
                "id": "d",
                "text": "55 triệu đồng / tuần"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Crash Slope K = (275 - 200) / (8 - 5) = 75 / 3 = 25 triệu đồng mỗi tuần rút ngắn."
          },
          {
            "id": "prj_q06_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6",
            "content": "Dự án đang có 2 đường găng song song độc lập: Đường 1 gồm việc X (Crash Slope = 15 triệu/tuần) và Đường 2 gồm việc Y (Crash Slope = 20 triệu/tuần). Để rút ngắn toàn dự án đi 1 tuần, chi phí trực tiếp tối thiểu cần bỏ thêm là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "35 triệu đồng (phải rút ngắn đồng thời cả X và Y mỗi việc 1 tuần)"
              },
              {
                "id": "b",
                "text": "15 triệu đồng (chỉ cần rút ngắn việc X là đủ)"
              },
              {
                "id": "c",
                "text": "20 triệu đồng (chỉ cần rút ngắn việc Y là đủ)"
              },
              {
                "id": "d",
                "text": "5 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi có 2 đường găng song song độc lập, chỉ rút ngắn 1 đường sẽ không giảm được tổng thời gian dự án; bắt buộc phải rút đồng thời cả hai (15 + 20 = 35 triệu)."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i07_art1",
      "moduleId": "prj_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Hệ thống Kiểm soát Dự án & Kỹ thuật Quản trị Giá trị Thu được (EVM)",
      "summary": "Mục đích hệ thống kiểm soát dự án, 3 biến cơ sở EVM (PV, EV, AC) và công thức tính sai lệch CV, SV, chỉ số hiệu suất CPI, SPI.",
      "contentText": "## 1. Vai trò của Hệ thống Kiểm soát Dự án (Project Control)\n\nKhông có dự án nào diễn ra đúng 100% như kế hoạch trên giấy. **Kiểm soát dự án** (*Project Control*) là quá trình đo lường hiệu suất thực tế so với Đường cơ sở (Baseline), phát hiện sớm các sai lệch về phạm vi – tiến độ – chi phí và thực hiện hành động điều chỉnh kịp thời. Một hệ thống kiểm soát tốt không nhằm mục đích \"bắt lỗi để trừng phạt\" mà là **hệ thống cảnh báo sớm** giúp Giám đốc dự án lái dự án về đích an toàn.\n\n### 2. Quản trị Giá trị Thu được (EVM — Earned Value Management)\n\nNếu chỉ so sánh chi phí thực chi với ngân sách kế hoạch, bạn rất dễ bị đánh lừa: chi ít tiền hơn kế hoạch có thể là do **tiết kiệm tốt**, nhưng cũng có thể là do **dự án đang làm quá chậm chưa giải ngân kịp**! **EVM** giải quyết triệt để vấn đề này bằng cách tích hợp đồng thời **Phạm vi – Tiến độ – Chi phí** thông qua 3 biến cốt lõi tại thời điểm kiểm tra:\n\n- **PV (Planned Value — Giá trị Kế hoạch):** Ngân sách dự kiến cho khối lượng công việc *đáng lẽ phải hoàn thành* tính đến hôm nay.\n- **EV (Earned Value — Giá trị Thu được):** Giá trị ngân sách kế hoạch tương ứng với khối lượng công việc *thực tế đã hoàn thành* ($EV = \\% \\text{ hoàn thành thực tế} \\times BAC$).\n- **AC (Actual Cost — Chi phí Thực tế):** Tổng số tiền *thực sự đã chi trả* để hoàn thành khối lượng công việc đó.\n\n### 3. Bốn Chỉ số Chẩn đoán Sức khỏe Dự án (CV, SV, CPI, SPI)\n\n| Chỉ số EVM | Công thức tính | Ngưỡng TỐT (Thuận lợi) | Ngưỡng XẤU (Cảnh báo) |\n| :--- | :--- | :---: | :---: |\n| **Sai lệch Chi phí (CV)** | $CV = EV - AC$ | $CV > 0$ (Tiết kiệm ngân sách) | $CV < 0$ (Vượt chi phí / Đội vốn) |\n| **Sai lệch Tiến độ (SV)** | $SV = EV - PV$ | $SV > 0$ (Vượt tiến độ) | $SV < 0$ (Chậm tiến độ) |\n| **Chỉ số Hiệu suất Chi phí (CPI)** | $CPI = \\frac{EV}{AC}$ | $CPI > 1$ (Mỗi đồng chi ra tạo hơn 1 đồng giá trị) | $CPI < 1$ (Hiệu suất chi phí kém, đội vốn) |\n| **Chỉ số Hiệu suất Tiến độ (SPI)** | $SPI = \\frac{EV}{PV}$ | $SPI > 1$ (Nhanh hơn kế hoạch) | $SPI < 1$ (Chậm hơn kế hoạch) |\n\n> [!EXAMPLE]\n> **Ví dụ tính toán EVM có lời giải: Chẩn đoán dự án xây dựng hệ thống kho vận**\n> Một dự án có tổng ngân sách phê duyệt $BAC = 1.000$ triệu đồng, thời gian 10 tháng. Cuối tháng thứ 4, theo kế hoạch dự án phải hoàn thành 40% khối lượng ($PV = 400$ triệu). Thực tế kiểm tra cho thấy dự án mới hoàn thành 35% khối lượng ($EV = 350$ triệu) nhưng đã chi thực tế $AC = 420$ triệu đồng.\n> - **Sai lệch chi phí:** $CV = 350 - 420 = -70$ triệu đồng (đang **vượt chi 70 triệu**).\n> - **Sai lệch tiến độ:** $SV = 350 - 400 = -50$ triệu đồng (đang **chậm tiến độ**).\n> - **Chỉ số hiệu suất chi phí:** $CPI = \\frac{350}{420} \\approx 0{,}833 < 1$ (mỗi 1 đồng chi ra chỉ tạo được 0,833 đồng giá trị).\n> - **Chỉ số hiệu suất tiến độ:** $SPI = \\frac{350}{400} = 0{,}875 < 1$ (mới đạt 87,5% tốc độ kế hoạch).\n> - **Kết luận chẩn đoán:** Dự án đang trong tình trạng **báo động đỏ kép** (vừa chậm tiến độ vừa đội vốn) — cần lập tức rà soát nguyên nhân gốc rễ.\n\n> [!TIP]\n> **Mẹo nhớ công thức EVM không bao giờ nhầm**\n> Mọi công thức CV, SV, CPI, SPI đều bắt đầu bằng **EV đứng trước**! Với sai lệch (Variance) thì dùng **phép trừ**, với chỉ số (Index) thì dùng **phép chia**; chữ **C** (Cost) ghép với **AC**, chữ **S** (Schedule) ghép với **PV**.\n> Nguồn: [Project Management — UMN Open Textbook Library: Project Monitoring & Earned Value](https://open.umn.edu/opentextbooks/textbooks/project-management).\n\n> [!WARNING]\n> **Nhầm lẫn \"Chi ít hơn kế hoạch\" với \"Tiết kiệm chi phí\"**\n> Nếu $PV = 500$ triệu, $AC = 400$ triệu nhưng $EV$ chỉ đạt $300$ triệu thì tuy $AC < PV$, dự án thực chất đang **đội vốn tới 100 triệu** ($CV = 300 - 400 = -100$) và **chậm tiến độ nghiêm trọng** ($SV = -200$).",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i07_art2",
      "moduleId": "prj_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Dự báo Chi phí Hoàn thành (EAC/ETC), Kiểm soát Thay đổi & Báo cáo Dự án",
      "summary": "Công thức dự báo chi phí EAC, ETC, VAC, chỉ số TCPI, quy trình Kiểm soát Thay đổi Tích hợp (CCB) và thiết kế Báo cáo Trạng thái Dự án (RAG Dashboard).",
      "contentText": "## 1. Dự báo Chi phí Cuối kỳ bằng EVM (Forecasting: EAC, ETC, VAC & TCPI)\n\nGiá trị lớn nhất của EVM không chỉ là nhìn lại quá khứ mà là **dự báo tương lai** từ rất sớm (thường ngay khi dự án mới đi qua 20% tiến độ, chỉ số CPI đã rất ổn định để dự báo kết cục):\n\n- **BAC (Budget at Completion):** Tổng ngân sách ban đầu được duyệt (Cost Baseline).\n- **EAC (Estimate at Completion — Dự báo tổng chi phí khi hoàn thành):** Trường hợp phổ biến nhất (nếu hiệu suất chi phí hiện tại tiếp diễn):\n$$EAC = \\frac{BAC}{CPI}$$\n- **ETC (Estimate to Complete — Số tiền còn cần chi thêm từ hôm nay đến lúc xong):**\n$$ETC = EAC - AC$$\n- **VAC (Variance at Completion — Dự báo mức dư hoặc vượt ngân sách cuối cùng):**\n$$VAC = BAC - EAC$$\n- **TCPI (To-Complete Performance Index — Hiệu suất chi phí phải đạt được cho phần việc còn lại để không vượt BAC):**\n$$TCPI = \\frac{BAC - EV}{BAC - AC}$$\nNếu $TCPI > 1{,}15$, gần như không thể kéo dự án về lại ngân sách cũ mà không cắt giảm phạm vi hoặc xin bổ sung ngân sách.\n\n### 2. Điều chỉnh trong Quá trình Kiểm soát & Quy trình Kiểm soát Thay đổi (Change Control)\n\nKhi phát hiện sai lệch vượt ngưỡng cho phép, mọi yêu cầu thay đổi phạm vi, ngân sách hoặc tiến độ phải đi qua **Quy trình Kiểm soát Thay đổi Tích hợp (Integrated Change Control)** 5 bước: *(1) Lập phiếu yêu cầu thay đổi (Change Request) bằng văn bản → (2) Đánh giá toàn diện tác động lên Phạm vi, Tiến độ, Chi phí, Chất lượng và Rủi ro → (3) Trình Ban Kiểm soát Thay đổi (CCB — Change Control Board) phê duyệt hoặc từ chối → (4) Cập nhật Baseline & kế hoạch liên quan → (5) Thông báo chính thức tới toàn bộ bên liên quan*.\n\n### 3. Lập Báo cáo Kiểm soát Dự án Chuyên nghiệp (Project Status Report)\n\nMột báo cáo trạng thái dự án hằng tuần/tháng gửi Ban Giám đốc không nên dài lê thê 20 trang chữ mà cần cô đọng trên 1–2 trang theo cấu trúc **Dashboard Đèn giao thông (RAG — Red / Amber / Green)**:\n- **Tóm tắt trạng thái tổng quan (RAG):** Xanh (Đúng kế hoạch), Vàng (Có nguy cơ lệch nhẹ, đang xử lý), Đỏ (Lệch nghiêm trọng, cần lãnh đạo can thiệp).\n- **Thành tựu kỳ vừa qua & Kế hoạch kỳ tới:** Các mốc Milestone đã đạt và sắp tới.\n- **Bảng chỉ số EVM:** PV, EV, AC, CPI, SPI, EAC.\n- **Danh sách Vấn đề nóng & Rủi ro trọng yếu (Issues & Risks Log):** Kèm người phụ trách và hạn xử lý.\n\n> [!EXAMPLE]\n> **Ví dụ tính toán dự báo EAC/ETC/TCPI (tiếp nối ví dụ Bài 7.1)**\n> Với $BAC = 1.000$ triệu, $EV = 350$ triệu, $AC = 420$ triệu và $CPI = 0{,}8333$:\n> - **Dự báo tổng chi phí hoàn thành:** $EAC = \\frac{1.000}{0{,}8333} = 1.200$ triệu đồng.\n> - **Số tiền cần chi thêm từ tháng 5 đến hết dự án:** $ETC = 1.200 - 420 = 780$ triệu đồng.\n> - **Dự báo mức đội vốn cuối cùng:** $VAC = 1.000 - 1.200 = -200$ triệu đồng (dự kiến vượt ngân sách 200 triệu).\n> - **Hiệu suất cần đạt để giữ đúng BAC cũ:** $TCPI = \\frac{1.000 - 350}{1.000 - 420} = \\frac{650}{580} \\approx 1{,}12$ — đòi hỏi phần việc còn lại phải tối ưu hiệu suất chi phí thêm 12% so với định mức chuẩn, nếu không phải xin duyệt bổ sung ngân sách.\n\n> [!TIP]\n> **Nguyên tắc \"Không có tin bất ngờ\" (No Surprises Rule) trong báo cáo dự án**\n> Lãnh đạo có thể tha thứ cho một dự án gặp khó khăn khách quan nếu được cảnh báo sớm ở trạng thái **Vàng (Amber)** kèm phương án giải quyết, nhưng sẽ mất hoàn toàn niềm tin nếu PM che giấu báo cáo **Xanh (Green)** cho đến sát ngày bàn giao mới bật **Đỏ (Red)** (\"Hội chứng dưa hấu — ngoài xanh trong đỏ\").\n> Nguồn: [Project Management from Simple to Complex — UMN Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/project-management-from-simple-to-complex).\n\n> [!WARNING]\n> **Đừng rơi vào \"Hội chứng Dưa hấu\" (Watermelon Reporting)**\n> Làm đẹp số liệu báo cáo để làm vừa lòng cấp trên trong ngắn hạn vi phạm nghiêm trọng chuẩn mực đạo đức nghề nghiệp (CLO5) và tước đi cơ hội cứu dự án khi vẫn còn thời gian điều chỉnh.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=sAZZ5av9kk0",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i07_vid1",
      "moduleId": "prj_m07",
      "itemType": "VIDEO",
      "title": "Video 7.1: What is Earned Value Management (EVM)? (Online PM Courses — Mike Clayton)",
      "summary": "Giải thích trực quan, cô đọng bản chất EVM cùng các chỉ số PV, EV, AC, CPI, SPI và EAC trong chưa đầy 5 phút.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i07_fc",
      "moduleId": "prj_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 7: Kiểm soát Dự án & EVM (6 thẻ)",
      "summary": "Ôn nhanh PV/EV/AC, CPI/SPI, EAC/ETC, TCPI, CCB và Hội chứng Dưa hấu.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "prj_fc7_1",
            "front": "3 biến cơ sở của EVM (PV, EV, AC)",
            "back": "PV: giá trị kế hoạch; EV: giá trị thu được của khối lượng thực làm; AC: chi phí thực tế đã chi."
          },
          {
            "id": "prj_fc7_2",
            "front": "Chỉ số Hiệu suất Chi phí (CPI)",
            "back": "CPI = EV / AC. CPI > 1 là tiết kiệm chi phí; CPI < 1 là vượt chi phí (đội vốn)."
          },
          {
            "id": "prj_fc7_3",
            "front": "Chỉ số Hiệu suất Tiến độ (SPI)",
            "back": "SPI = EV / PV. SPI > 1 là vượt tiến độ; SPI < 1 là chậm tiến độ."
          },
          {
            "id": "prj_fc7_4",
            "front": "Dự báo tổng chi phí hoàn thành (EAC)",
            "back": "EAC = BAC / CPI (nếu hiệu suất chi phí hiện tại tiếp diễn); ETC = EAC - AC là số tiền còn phải chi thêm."
          },
          {
            "id": "prj_fc7_5",
            "front": "Ban Kiểm soát Thay đổi (CCB)",
            "back": "Hội đồng chính thức có thẩm quyền đánh giá tác động và phê duyệt/từ chối các yêu cầu thay đổi làm ảnh hưởng đến Baseline."
          },
          {
            "id": "prj_fc7_6",
            "front": "Hội chứng Dưa hấu (Watermelon Status)",
            "back": "Báo cáo dự án cố tình tô màu Xanh bên ngoài để đẹp lòng lãnh đạo nhưng bên trong đang Đỏ rực về tiến độ và chi phí."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i07_quiz",
      "moduleId": "prj_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 7: Kiểm soát Dự án & EVM (6 câu • 10 phút)",
      "summary": "Kiểm tra kỹ năng tính toán EVM (CV, SV, CPI, SPI, EAC) và quy trình kiểm soát thay đổi (CLO1, CLO2, CLO5).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "prj_q07_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7",
            "content": "Trong Quản trị Giá trị Thu được (EVM), công thức tính Chỉ số Hiệu suất Chi phí (CPI) và Chỉ số Hiệu suất Tiến độ (SPI) là gì?",
            "options": [
              {
                "id": "a",
                "text": "CPI = EV / AC và SPI = EV / PV"
              },
              {
                "id": "b",
                "text": "CPI = AC / EV và SPI = PV / EV"
              },
              {
                "id": "c",
                "text": "CPI = EV - PV và SPI = EV - AC"
              },
              {
                "id": "d",
                "text": "CPI = BAC / PV và SPI = AC / BAC"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "EV luôn nằm ở tử số: CPI so sánh giá trị thu được trên chi phí thực tế (EV/AC), SPI so sánh giá trị thu được trên kế hoạch (EV/PV)."
          },
          {
            "id": "prj_q07_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7",
            "content": "Nếu một dự án có CPI = 1,15 và SPI = 0,85 thì tình trạng hiện tại của dự án là gì?",
            "options": [
              {
                "id": "a",
                "text": "Đang tiết kiệm chi phí hơn ngân sách nhưng đang bị chậm tiến độ"
              },
              {
                "id": "b",
                "text": "Đang vượt ngân sách và vượt tiến độ"
              },
              {
                "id": "c",
                "text": "Đang hoàn hảo cả về chi phí lẫn tiến độ"
              },
              {
                "id": "d",
                "text": "Đang vừa đội vốn vừa chậm tiến độ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "CPI > 1 chứng tỏ chi phí hiệu quả (tiết kiệm), còn SPI < 1 chứng tỏ tốc độ hoàn thành công việc chậm hơn kế hoạch."
          },
          {
            "id": "prj_q07_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7",
            "content": "Tại sao việc chỉ so sánh Chi phí thực tế (AC) với Ngân sách kế hoạch (PV) là chưa đủ để kết luận dự án đang tiết kiệm tiền?",
            "options": [
              {
                "id": "a",
                "text": "Vì AC < PV có thể xảy ra đơn giản do dự án làm quá chậm (khối lượng thực tế EV rất thấp), thực chất vẫn có thể đang đội vốn trên từng đơn vị công việc"
              },
              {
                "id": "b",
                "text": "Vì AC và PV luôn bằng nhau trong mọi dự án"
              },
              {
                "id": "c",
                "text": "Vì chi phí thực tế không ảnh hưởng đến ngân sách dự án"
              },
              {
                "id": "d",
                "text": "Vì PV chỉ được tính sau khi dự án đã kết thúc"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thiếu biến EV (khối lượng công việc thực sự làm ra), nhà quản trị không thể phân biệt giữa tiết kiệm thật và chậm giải ngân do trễ tiến độ."
          },
          {
            "id": "prj_q07_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7",
            "content": "Hiện tượng \"Hội chứng Dưa hấu\" (Watermelon Reporting) trong kiểm soát dự án gây ra hậu quả nghiêm trọng nào?",
            "options": [
              {
                "id": "a",
                "text": "Che giấu các sai lệch thực tế bằng báo cáo màu Xanh giả tạo, làm mất thời điểm vàng để lãnh đạo can thiệp cứu dự án"
              },
              {
                "id": "b",
                "text": "Giúp dự án tự động quay về đúng tiến độ mà không cần giải pháp"
              },
              {
                "id": "c",
                "text": "Làm giảm chi phí thuê phần mềm quản trị dự án"
              },
              {
                "id": "d",
                "text": "Là tiêu chuẩn báo cáo được khuyến nghị trong chuẩn mực đạo đức nghề nghiệp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Báo cáo trung thực, cảnh báo sớm là nguyên tắc cốt lõi của kiểm soát dự án và đạo đức nghề nghiệp (CLO5)."
          },
          {
            "id": "prj_q07_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7",
            "content": "Một dự án có BAC = 800 triệu đồng. Tại thời điểm kiểm tra, PV = 400 triệu, EV = 320 triệu và AC = 400 triệu đồng. Nếu hiệu suất chi phí hiện tại tiếp diễn, Dự báo tổng chi phí hoàn thành (EAC) bằng bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "1.000 triệu đồng (dự kiến vượt ngân sách 200 triệu)"
              },
              {
                "id": "b",
                "text": "800 triệu đồng (đúng ngân sách)"
              },
              {
                "id": "c",
                "text": "640 triệu đồng (tiết kiệm 160 triệu)"
              },
              {
                "id": "d",
                "text": "1.200 triệu đồng (vượt 400 triệu)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "CPI = EV / AC = 320 / 400 = 0,80. Do đó EAC = BAC / CPI = 800 / 0,80 = 1.000 triệu đồng (VAC = -200 triệu)."
          },
          {
            "id": "prj_q07_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7",
            "content": "Khách hàng gửi email yêu cầu thay đổi vật liệu mặt tiền của dự án làm tăng chi phí thêm 180 triệu và kéo dài tiến độ 2 tuần. Quy trình xử lý chuẩn của Giám đốc dự án là gì?",
            "options": [
              {
                "id": "a",
                "text": "Ghi nhận Change Request bằng văn bản, đánh giá toàn diện tác động chi phí – tiến độ – rủi ro và trình Ban Kiểm soát Thay đổi (CCB) phê duyệt trước khi thực hiện"
              },
              {
                "id": "b",
                "text": "Lập tức chỉ đạo đội thi công đổi vật liệu ngay trong ngày mà không cần văn bản hay phê duyệt"
              },
              {
                "id": "c",
                "text": "Tự ý cắt giảm chất lượng hạng mục khác để bù tiền mà không báo khách hàng"
              },
              {
                "id": "d",
                "text": "Bỏ qua email của khách hàng để giữ nguyên kế hoạch cũ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mọi thay đổi tác động tới Baseline phải qua quy trình kiểm soát thay đổi tích hợp và được CCB phê duyệt chính thức."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i08_art1",
      "moduleId": "prj_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.1: Quản trị Rủi ro Dự án — Nhận diện, Đánh giá, Ma trận Rủi ro & 4 Chiến lược Ứng phó",
      "summary": "Khái niệm rủi ro (mối đe dọa và cơ hội), phân loại rủi ro dự án, quy trình 5 bước quản trị rủi ro (Risk Register) và 4 chiến lược ứng phó rủi ro tiêu cực.",
      "contentText": "## 1. Rủi ro Dự án là gì và Phân loại Rủi ro\n\n**Rủi ro dự án** (*Project Risk*) là một sự kiện hoặc điều kiện không chắc chắn mà nếu xảy ra sẽ tạo ra tác động **tiêu cực (Mối đe dọa — Threat)** hoặc **tích cực (Cơ hội — Opportunity)** đến ít nhất một mục tiêu của dự án (phạm vi, tiến độ, chi phí, chất lượng). Một điểm cần phân biệt rõ: **Rủi ro (Risk)** là điều *có thể xảy ra trong tương lai*, còn **Vấn đề (Issue)** là điều *đã thực sự xảy ra rồi*.\n\nCác nhóm rủi ro dự án phổ biến (Cấu trúc phân rã rủi ro — **RBS**):\n- **Rủi ro kỹ thuật & công nghệ:** Công nghệ mới chưa ổn định, lỗi tích hợp phần mềm, thay đổi yêu cầu kỹ thuật.\n- **Rủi ro bên ngoài:** Biến động tỷ giá/lạm phát, thay đổi chính sách pháp luật, đứt gãy chuỗi cung ứng, thiên tai.\n- **Rủi ro tổ chức & nhân sự:** Nhân sự chủ chốt nghỉ việc, thiếu ngân sách giải ngân, xung đột ưu tiên phòng ban.\n- **Rủi ro quản trị dự án:** Ước lượng thời gian/chi phí sai lệch, truyền thông kém, quản lý nhà thầu lỏng lẻo.\n\n### 2. Quá trình 5 Bước Quản trị Rủi ro Dự án\n\n1. **Nhận diện rủi ro (Identify Risks):** Sử dụng Brainstorming, kỹ thuật Delphi, phỏng vấn chuyên gia, Checklist lịch sử và phân tích nguyên nhân gốc (*Fishbone Diagram*) để lập **Sổ đăng ký Rủi ro (Risk Register)**.\n2. **Phân tích định tính (Qualitative Analysis):** Chấm điểm Xác suất ($P$: 1–5) và Mức độ tác động ($I$: 1–5) để tính **Điểm rủi ro ($R = P \\times I$)** và xếp hạng ưu tiên trên Ma trận Đỏ – Vàng – Xanh.\n3. **Phân tích định lượng (Quantitative Analysis):** Tính Giá trị Tiền tệ Kỳ vọng $EMV = P \\times \\text{Tác động tài chính}$ cho các rủi ro lớn nhằm định lượng chính xác **Quỹ dự phòng rủi ro (Contingency Reserve)**.\n4. **Lập kế hoạch ứng phó rủi ro (Plan Risk Responses):** Chọn chiến lược phù hợp cho từng rủi ro trọng yếu và gán đích danh **Chủ sở hữu rủi ro (Risk Owner)**.\n5. **Theo dõi & Kiểm soát rủi ro (Monitor Risks):** Rà soát Risk Register hằng tuần, theo dõi dấu hiệu cảnh báo sớm (*Risk Triggers*) và kích hoạt kế hoạch dự phòng khi cần.\n\n### 3. Bốn Chiến lược Ứng phó Rủi ro Tiêu cực (Threats)\n\n| Chiến lược ứng phó | Bản chất hành động | Ví dụ thực tiễn trong dự án |\n| :--- | :--- | :--- |\n| **1. Né tránh (*Avoid*)** | Thay đổi kế hoạch để loại bỏ hoàn toàn nguyên nhân rủi ro (đưa xác suất về 0) | Bỏ công nghệ mới chưa được kiểm chứng, chuyển sang dùng nền tảng đã ổn định |\n| **2. Chuyển giao (*Transfer*)** | Đẩy trách nhiệm tài chính của rủi ro sang bên thứ ba có năng lực xử lý hơn | Mua bảo hiểm công trình, ký hợp đồng trọn gói (Fixed-Price) với nhà thầu uy tín |\n| **3. Giảm thiểu (*Mitigate*)** | Chủ động hành động sớm nhằm hạ thấp xác suất xảy ra hoặc mức độ thiệt hại | Đào tạo nhân sự dự bị, kiểm thử tự động sớm, chọn 2 nhà cung cấp song song |\n| **4. Chấp nhận (*Accept*)** | Không thay đổi kế hoạch (với rủi ro nhỏ) — chủ động trích quỹ dự phòng (*Active*) hoặc xử lý khi xảy ra (*Passive*) | Chấp nhận rủi ro biến động nhỏ giá văn phòng phẩm bằng quỹ dự phòng chung |\n\n> [!EXAMPLE]\n> **Ví dụ tính toán: Định lượng Quỹ dự phòng rủi ro bằng EMV**\n> Dự án tổ chức chuỗi sự kiện triển lãm nhận diện 2 rủi ro chính:\n> - *Rủi ro 1:* Nhà cung cấp thiết bị âm thanh giao trễ (xác suất 20%, thiệt hại thuê khẩn cấp 100 triệu) $\\Rightarrow EMV_1 = 0{,}20 \\times 100 = 20$ triệu đồng.\n> - *Rủi ro 2:* Mưa lớn ngoài trời phải dựng thêm mái che (xác suất 30%, chi phí 50 triệu) $\\Rightarrow EMV_2 = 0{,}30 \\times 50 = 15$ triệu đồng.\n> - **Tổng Quỹ dự phòng rủi ro (Contingency Reserve) tối thiểu:** $20 + 15 = 35$ triệu đồng. Đồng thời nhóm áp dụng chiến lược **Giảm thiểu** (đặt cọc trước 2 nhà cung cấp âm thanh) và **Chuyển giao** (mua bảo hiểm sự kiện).\n\n> [!TIP]\n> **Mỗi rủi ro trọng yếu phải có duy nhất 1 \"Risk Owner\"**\n> Một Risk Register ghi đầy 50 rủi ro nhưng cột \"Người phụ trách\" để trống sẽ nhanh chóng trở thành tài liệu chết. Giao rõ tên từng Risk Owner giúp dấu hiệu rủi ro (*Risk Trigger*) luôn được giám sát sát sao.\n> Nguồn: [Project Management — UMN Open Textbook Library: Risk Management Planning](https://open.umn.edu/opentextbooks/textbooks/project-management).\n\n> [!WARNING]\n> **Nhầm lẫn \"Chuyển giao rủi ro\" với \"Loại bỏ hoàn toàn rủi ro\"**\n> Ký hợp đồng trọn gói hoặc mua bảo hiểm chỉ chuyển gánh nặng **tài chính** sang bên thứ ba; nếu nhà thầu phá sản hoặc giao trễ, **uy tín và tiến độ dự án của bạn vẫn chịu ảnh hưởng trực tiếp**.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i08_art2",
      "moduleId": "prj_m08",
      "itemType": "ARTICLE",
      "title": "Bài 8.2: Quản trị Hợp đồng Dự án — Các Loại Hợp đồng, Ký kết, Thay đổi & Giải quyết Tranh chấp",
      "summary": "Phân biệt 3 nhóm hợp đồng dự án (Fixed-Price, Cost-Reimbursable, Time & Materials), phân bổ rủi ro Bên mua – Bên bán, quản trị thay đổi hợp đồng và giải quyết tranh chấp.",
      "contentText": "## 1. Hợp đồng Dự án và Phân bổ Rủi ro giữa Bên Mua – Bên Bán\n\nTrong các dự án hiện đại, hiếm có doanh nghiệp nào tự làm 100% mọi hạng mục. **Hợp đồng dự án** (*Project Contract*) là thỏa thuận có giá trị pháp lý ràng buộc giữa **Bên mua (Buyer / Chủ đầu tư)** và **Bên bán (Seller / Nhà thầu)** về phạm vi công việc (*Statement of Work — SOW*), tiến độ bàn giao, tiêu chuẩn nghiệm thu và cơ chế thanh toán.\n\nViệc lựa chọn loại hợp đồng quyết định trực tiếp **bên nào chịu rủi ro chi phí cao hơn**:\n\n| Nhóm Hợp đồng | Đặc điểm thanh toán | Bên chịu rủi ro chi phí chính | Khi nào nên sử dụng? |\n| :--- | :--- | :---: | :--- |\n| **1. Hợp đồng Giá cố định / Trọn gói (*Fixed-Price — FFP, FPIF*)** | Tổng giá cố định ngay từ đầu (có thể kèm thưởng/phạt tiến độ) | **Bên bán (Nhà thầu)** | Phạm vi công việc (SOW) cực kỳ rõ ràng, ít thay đổi |\n| **2. Hợp đồng Bồi hoàn Chi phí (*Cost-Reimbursable — CPFF, CPIF, CPPC*)** | Bên mua trả toàn bộ chi phí thực tế hợp lệ + khoản phí/lợi nhuận | **Bên mua (Chủ đầu tư)** | Dự án R&D, công nghệ mới chưa xác định hết phạm vi ngay từ đầu |\n| **3. Hợp đồng Thời gian & Vật liệu (*Time & Materials — T&M*)** | Thanh toán theo đơn giá giờ công chuyên gia và vật tư thực dùng (nên có trần *NTE — Not-to-Exceed*) | **Chia sẻ giữa hai bên** | Thuê chuyên gia tư vấn ngắn hạn, bảo trì hoặc giai đoạn khảo sát gấp |\n\n### 2. Quy trình Ký kết, Quản trị Thay đổi & Chấm dứt Hợp đồng\n\n1. **Ký kết và thực hiện hợp đồng:** Xây dựng hồ sơ mời thầu minh bạch (RFP/RFQ), đánh giá công bằng năng lực kỹ thuật – tài chính – đạo đức của nhà thầu (CLO5), chốt rõ điều khoản bảo mật (NDA), quyền sở hữu trí tuệ, nghiệm thu theo mốc (*Milestone Payment*) và bảo hành.\n2. **Thay đổi, hủy bỏ và chấm dứt hợp đồng:** Mọi điều chỉnh phạm vi hợp đồng bắt buộc phải lập **Phụ lục hợp đồng (Contract Amendment)** bằng văn bản có chữ ký người đại diện hợp pháp. Hợp đồng có thể chấm dứt khi: *(a) hoàn thành nghiệm thu trọn vẹn*, *(b) hai bên thỏa thuận chấm dứt*, *(c) chấm dứt do vi phạm nghiêm trọng (Termination for Cause/Default)* hoặc *(d) bất khả kháng (Force Majeure)*.\n\n### 3. Thang 4 Cấp độ Giải quyết Tranh chấp Hợp đồng Dự án\n\nKhi phát sinh khiếu nại (*Claims*) về khối lượng phát sinh, chậm thanh toán hoặc lỗi chất lượng, chuẩn mực quốc tế ưu tiên giải quyết theo thang chi phí từ thấp đến cao:\n1. **Thương lượng trực tiếp (Negotiation):** Hai bên ngồi lại đối chiếu hợp đồng và tìm giải pháp đôi bên cùng có lợi — **ưu tiên hàng đầu**, nhanh, rẻ và giữ được quan hệ đối tác.\n2. **Hòa giải (Mediation):** Mời bên trung gian độc lập hỗ trợ hai bên tìm tiếng nói chung (kết quả hòa giải dựa trên tự nguyện).\n3. **Trọng tài thương mại (Arbitration — như VIAC):** Hội đồng trọng tài xem xét hồ sơ và ra phán quyết có giá trị bắt buộc thi hành; nhanh và bảo mật hơn tòa án.\n4. **Khởi kiện ra Tòa án (Litigation):** Biện pháp cuối cùng — tốn kém thời gian, chi phí pháp lý lớn và công khai thông tin gây ảnh hưởng hình ảnh doanh nghiệp.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Chọn sai loại hợp đồng gây tranh chấp đội vốn**\n> Một doanh nghiệp bán lẻ ký hợp đồng **Bồi hoàn chi phí + Tỷ lệ phần trăm chi phí (CPPC)** với nhà thầu cải tạo chuỗi cửa hàng (trả chi phí thực tế + 15% lợi nhuận). Vì chi phí càng cao thì khoản 15% lợi nhuận của nhà thầu càng lớn, nhà thầu không có động lực tiết kiệm vật tư, khiến dự án đội vốn 45%. Bài học: **tránh dùng CPPC**; khi phạm vi đã rõ hãy dùng **Fixed-Price (FFP)**, hoặc nếu còn bất định hãy dùng **CPIF** (thưởng chia sẻ phần tiết kiệm chi phí) kèm mức trần ngân sách.\n\n> [!TIP]\n> **Gắn điều khoản \"Trần chi phí tối đa\" (Not-to-Exceed — NTE) cho hợp đồng T&M**\n> Khi thuê chuyên gia công nghệ hoặc đơn vị thiết kế theo giờ (Time & Materials), luôn ghi rõ mức trần ngân sách tối đa (NTE) và yêu cầu báo cáo bảng chấm công (Timesheet) hàng tuần để kiểm soát dòng tiền chặt chẽ.\n> Nguồn: [OpenStax — Business Ethics: Contracts, Fairness & Procurement Integrity](https://openstax.org/details/books/business-ethics).\n\n> [!WARNING]\n> **Tuân thủ tuyệt đối đạo đức mua sắm và phòng chống xung đột lợi ích (CLO5)**\n> Nhận hoa hồng ngầm, tiết lộ giá gói thầu của đối thủ cho nhà thầu thân quen hay nghiệm thu khống khối lượng là hành vi vi phạm pháp luật và đạo đức nghiêm trọng, có thể dẫn tới truy cứu trách nhiệm hình sự.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=JWI_wZeebO8",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i08_vid1",
      "moduleId": "prj_m08",
      "itemType": "VIDEO",
      "title": "Video 8.1: Types of Contracts — Key Concepts in Project Management (David McLachlan)",
      "summary": "Phân tích rõ ràng 3 loại hợp đồng Fixed-Price, Cost-Reimbursable, Time & Materials và cách phân bổ rủi ro giữa Bên mua – Bên bán.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 9,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i08_fc",
      "moduleId": "prj_m08",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 8: Quản trị Rủi ro & Hợp đồng Dự án (6 thẻ)",
      "summary": "Ôn nhanh Risk Register, EMV, 4 chiến lược ứng phó rủi ro, Fixed-Price vs. Cost-Reimbursable và thang giải quyết tranh chấp.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "prj_fc8_1",
            "front": "Rủi ro (Risk) vs. Vấn đề (Issue)",
            "back": "Rủi ro là sự kiện chưa chắc chắn có thể xảy ra trong tương lai; Vấn đề là sự cố đã thực sự xảy ra ở hiện tại."
          },
          {
            "id": "prj_fc8_2",
            "front": "Giá trị Tiền tệ Kỳ vọng (EMV)",
            "back": "EMV = Xác suất xảy ra (P) × Mức tác động tài chính (I); dùng để định lượng Quỹ dự phòng rủi ro."
          },
          {
            "id": "prj_fc8_3",
            "front": "4 chiến lược ứng phó rủi ro tiêu cực",
            "back": "Avoid (Né tránh) – Transfer (Chuyển giao) – Mitigate (Giảm thiểu) – Accept (Chấp nhận)."
          },
          {
            "id": "prj_fc8_4",
            "front": "Hợp đồng Giá cố định (Fixed-Price)",
            "back": "Giá trọn gói chốt từ đầu; rủi ro chi phí chủ yếu thuộc về Bên bán (nhà thầu); phù hợp khi phạm vi SOW rất rõ ràng."
          },
          {
            "id": "prj_fc8_5",
            "front": "Hợp đồng Bồi hoàn Chi phí (Cost-Reimbursable)",
            "back": "Bên mua trả chi phí thực tế cộng phí lợi nhuận; rủi ro chi phí thuộc về Bên mua; phù hợp dự án R&D có phạm vi chưa rõ."
          },
          {
            "id": "prj_fc8_6",
            "front": "Thang 4 cấp giải quyết tranh chấp hợp đồng",
            "back": "Thương lượng trực tiếp (ưu tiên nhất) → Hòa giải (Mediation) → Trọng tài thương mại (Arbitration) → Tòa án (Litigation)."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i08_assign",
      "moduleId": "prj_m08",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Giữa kỳ (20%): Thuyết trình Nhóm — Thẩm định, WBS, Tiến độ CPM/PERT & Rủi ro Dự án (RUB018b)",
      "summary": "Thuyết trình nhóm (12–15 phút) báo cáo kết quả thẩm định lựa chọn dự án, sơ đồ WBS, mạng CPM/PERT, EVM và Risk Register cho 1 dự án thực tế (CLO1–CLO5).",
      "contentText": "### Yêu cầu Bài tập Thuyết trình Nhóm Giữa kỳ (Trọng số 20% • RUB018b)\n\n**Chuẩn đầu ra đánh giá:** CLO1, CLO2, CLO3, CLO4, CLO5.  \n**Mức dùng AI: AI-1** — Nhóm được phép dùng AI tạo sinh để gợi ý phân rã WBS sơ bộ và kiểm tra lỗi diễn đạt; toàn bộ bảng tính NPV/IRR/Scoring, sơ đồ mạng CPM/PERT, tính toán Crashing/EVM và phần vấn đáp phản biện phải do chính các thành viên trong nhóm thực hiện và giải trình.\n\n#### Nội dung bắt buộc (Slide PDF/Canva + File Excel bảng tính dự án)\n1. **Tổng quan Dự án & Phân tích Các bên Liên quan (CLO1):** Tôn chỉ dự án (Project Charter tóm tắt) và Ma trận Power–Interest.\n2. **Thẩm định & Lựa chọn Dự án (CLO3):** Tính toán NPV, IRR, PP/BCR hoặc Mô hình Chấm điểm có trọng số so sánh ít nhất 2 phương án.\n3. **Cơ cấu Tổ chức, WBS & Tiến độ (CLO2, CLO4):** Chọn mô hình tổ chức, xây dựng WBS tối thiểu 3 cấp + Ma trận RACI và sơ đồ mạng CPM/PERT xác định đường găng.\n4. **Quản trị Rủi ro & Đạo đức Nguồn lực (CLO5):** Lập Risk Register tối thiểu 5 rủi ro trọng yếu kèm chiến lược ứng phó và loại hợp đồng đề xuất.\n\n#### Thang điểm đánh giá theo Rubric RUB018b (9 tiêu chí — Tổng 100%)\n- **Nội dung đầy đủ (10%)** & **Sự chính xác, khoa học (45%)** — trọng số lớn nhất của bài thuyết trình!\n- **Cấu trúc bài & slides (5%)**, **Tính trực quan & thẩm mỹ (5%)**, **Kỹ năng trình bày (5%)**, **Tương tác mắt & cử chỉ (5%)**, **Quản lý thời gian (5%)**.\n- **Trả lời câu hỏi phản biện (10%)** & **Sự phối hợp trong nhóm (10%)**.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "1. Nội dung đầy đủ theo yêu cầu (RUB018b)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "1. Nội dung đầy đủ theo yêu cầu (RUB018b)"
          },
          {
            "criterion": "2. Sự chính xác, khoa học của số liệu NPV/WBS/CPM/Rủi ro (RUB018b)",
            "weightPercent": 45,
            "maxPoints": 4.5,
            "description": "2. Sự chính xác, khoa học của số liệu NPV/WBS/CPM/Rủi ro (RUB018b)"
          },
          {
            "criterion": "3. Cấu trúc bài và slides hợp lý (RUB018b)",
            "weightPercent": 5,
            "maxPoints": 0.5,
            "description": "3. Cấu trúc bài và slides hợp lý (RUB018b)"
          },
          {
            "criterion": "4. Tính trực quan và thẩm mỹ (RUB018b)",
            "weightPercent": 5,
            "maxPoints": 0.5,
            "description": "4. Tính trực quan và thẩm mỹ (RUB018b)"
          },
          {
            "criterion": "5. Kỹ năng trình bày & lập luận thuyết phục (RUB018b)",
            "weightPercent": 5,
            "maxPoints": 0.5,
            "description": "5. Kỹ năng trình bày & lập luận thuyết phục (RUB018b)"
          },
          {
            "criterion": "6. Tương tác bằng mắt và cử chỉ (RUB018b)",
            "weightPercent": 5,
            "maxPoints": 0.5,
            "description": "6. Tương tác bằng mắt và cử chỉ (RUB018b)"
          },
          {
            "criterion": "7. Quản lý thời gian linh hoạt (RUB018b)",
            "weightPercent": 5,
            "maxPoints": 0.5,
            "description": "7. Quản lý thời gian linh hoạt (RUB018b)"
          },
          {
            "criterion": "8. Trả lời câu hỏi phản biện đầy đủ, thỏa đáng (RUB018b)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "8. Trả lời câu hỏi phản biện đầy đủ, thỏa đáng (RUB018b)"
          },
          {
            "criterion": "9. Sự phối hợp và hỗ trợ trong nhóm (RUB018b)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "9. Sự phối hợp và hỗ trợ trong nhóm (RUB018b)"
          }
        ]
      },
      "estimatedMinutes": 60,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i08_quiz",
      "moduleId": "prj_m08",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 8: Quản trị Rủi ro & Hợp đồng Dự án (6 câu • 10 phút)",
      "summary": "Kiểm tra kỹ năng ứng phó rủi ro, tính EMV, chọn loại hợp đồng và giải quyết tranh chấp (CLO1, CLO2, CLO5).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "prj_q08_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 8",
            "content": "Việc doanh nghiệp mua bảo hiểm xây dựng công trình để giảm gánh nặng tài chính khi xảy ra hỏa hoạn thuộc chiến lược ứng phó rủi ro nào?",
            "options": [
              {
                "id": "a",
                "text": "Chuyển giao rủi ro (Transfer)"
              },
              {
                "id": "b",
                "text": "Né tránh rủi ro (Avoid)"
              },
              {
                "id": "c",
                "text": "Chấp nhận thụ động (Passive Accept)"
              },
              {
                "id": "d",
                "text": "Phình phạm vi (Scope Creep)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mua bảo hiểm hoặc ký hợp đồng trọn gói chuyển gánh nặng tài chính của rủi ro sang bên thứ ba là hình thức Chuyển giao (Transfer)."
          },
          {
            "id": "prj_q08_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 8",
            "content": "Trong các hình thức giải quyết tranh chấp hợp đồng dự án, phương thức nào nên được ưu tiên áp dụng đầu tiên vì nhanh nhất, ít tốn kém nhất và giữ được quan hệ đối tác?",
            "options": [
              {
                "id": "a",
                "text": "Thương lượng trực tiếp (Negotiation)"
              },
              {
                "id": "b",
                "text": "Khởi kiện ra Tòa án (Litigation)"
              },
              {
                "id": "c",
                "text": "Đơn phương chấm dứt hợp đồng không báo trước"
              },
              {
                "id": "d",
                "text": "Đăng bài công kích đối tác trên mạng xã hội"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thương lượng trực tiếp trên cơ sở hợp đồng luôn là bước ưu tiên số một trước khi nhờ tới Hòa giải, Trọng tài hay Tòa án."
          },
          {
            "id": "prj_q08_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8",
            "content": "Loại hợp đồng nào khiến Bên mua (Chủ đầu tư) phải gánh chịu rủi ro chi phí cao nhất nếu phạm vi công việc chưa được kiểm soát chặt?",
            "options": [
              {
                "id": "a",
                "text": "Hợp đồng Bồi hoàn chi phí (Cost-Reimbursable), đặc biệt là dạng CPPC"
              },
              {
                "id": "b",
                "text": "Hợp đồng Giá cố định trọn gói (Firm Fixed Price — FFP)"
              },
              {
                "id": "c",
                "text": "Hợp đồng mua bán hàng hóa niêm yết sẵn giá"
              },
              {
                "id": "d",
                "text": "Hợp đồng trọn gói có điều khoản phạt trễ tiến độ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Với Cost-Reimbursable, Bên mua phải thanh toán toàn bộ chi phí phát sinh thực tế, nên rủi ro đội vốn nghiêng mạnh về phía Bên mua."
          },
          {
            "id": "prj_q08_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 8",
            "content": "Sự khác biệt giữa chiến lược \"Né tránh\" (Avoid) và chiến lược \"Giảm thiểu\" (Mitigate) đối với rủi ro tiêu cực là gì?",
            "options": [
              {
                "id": "a",
                "text": "Né tránh thay đổi kế hoạch để loại bỏ hoàn toàn nguyên nhân rủi ro (xác suất về 0), còn Giảm thiểu hạ thấp xác suất hoặc mức độ thiệt hại xuống ngưỡng chấp nhận được"
              },
              {
                "id": "b",
                "text": "Né tránh là không làm gì cả, còn Giảm thiểu là mua bảo hiểm"
              },
              {
                "id": "c",
                "text": "Giảm thiểu chỉ áp dụng sau khi rủi ro đã gây thiệt hại xong"
              },
              {
                "id": "d",
                "text": "Hai chiến lược hoàn toàn giống hệt nhau"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Avoid triệt tiêu tận gốc nguồn rủi ro (VD: đổi sang công nghệ đã ổn định), còn Mitigate giảm bớt xác suất hoặc tác động (VD: đào tạo dự bị)."
          },
          {
            "id": "prj_q08_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8",
            "content": "Một rủi ro kỹ thuật có xác suất xảy ra 25% và nếu xảy ra sẽ gây thiệt hại chi phí 240 triệu đồng. Giá trị Tiền tệ Kỳ vọng (EMV) cần trích vào Quỹ dự phòng rủi ro cho hạng mục này là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "60 triệu đồng"
              },
              {
                "id": "b",
                "text": "240 triệu đồng"
              },
              {
                "id": "c",
                "text": "25 triệu đồng"
              },
              {
                "id": "d",
                "text": "120 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "EMV = P × I = 0,25 × 240 = 60 triệu đồng."
          },
          {
            "id": "prj_q08_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8",
            "content": "Doanh nghiệp của bạn có bản vẽ thiết kế và bảng khối lượng công việc (SOW) cực kỳ chi tiết, rõ ràng và không dự kiến thay đổi cho dự án xây dựng nhà kho tiêu chuẩn. Loại hợp đồng nào tối ưu nhất cho Chủ đầu tư?",
            "options": [
              {
                "id": "a",
                "text": "Hợp đồng Giá cố định trọn gói (Firm Fixed Price — FFP)"
              },
              {
                "id": "b",
                "text": "Hợp đồng Bồi hoàn chi phí cộng tỷ lệ phần trăm chi phí (CPPC)"
              },
              {
                "id": "c",
                "text": "Hợp đồng trả theo giờ không giới hạn ngân sách trần"
              },
              {
                "id": "d",
                "text": "Thỏa thuận miệng không ký kết văn bản"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi phạm vi công việc đã xác định rõ ràng 100%, hợp đồng trọn gói FFP giúp Chủ đầu tư khóa chặt ngân sách và chuyển rủi ro đội vốn sang nhà thầu."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i09_art1",
      "moduleId": "prj_m09",
      "itemType": "ARTICLE",
      "title": "Bài 9.1: Đánh giá Dự án — Phân loại, Quy trình, Thu thập Số liệu & Báo cáo Đánh giá",
      "summary": "Mục tiêu và phân loại đánh giá dự án (Đánh giá giữa kỳ, cuối kỳ, sau dự án), khung 5 tiêu chí OECD-DAC, phương pháp thu thập số liệu và cấu trúc báo cáo đánh giá.",
      "contentText": "## 1. Khái niệm, Mục tiêu và Phân loại Đánh giá Dự án\n\n**Đánh giá dự án** (*Project Evaluation / Audit*) là quá trình xem xét có hệ thống, khách quan và độc lập về thiết kế, quá trình thực hiện và kết quả đạt được của dự án so với mục tiêu đề ra ban đầu. Đánh giá dự án khác với kiểm soát định kỳ hằng tuần ở chiều sâu chiến lược: kiểm soát hỏi *\"Chúng ta có đang làm đúng tiến độ không?\"*, còn đánh giá hỏi *\"Dự án có thực sự tạo ra giá trị và lợi ích kinh doanh bền vững như kỳ vọng không?\"* (Zwikael & Smyrk, 2019).\n\nPhân loại theo thời điểm thực hiện:\n1. **Đánh giá tiền dự án (*Ex-ante Evaluation*):** Thực hiện trước khi đầu tư để sàng lọc tính khả thi.\n2. **Đánh giá giữa kỳ (*Mid-term / Formative Evaluation*):** Thực hiện khi dự án đi được nửa chặng đường nhằm điều chỉnh chiến lược kịp thời nếu môi trường thay đổi.\n3. **Đánh giá kết thúc (*Terminal / Summative Evaluation*):** Thực hiện ngay khi dự án hoàn thành bàn giao để xác nhận mức độ đạt mục tiêu phạm vi, tiến độ, ngân sách, chất lượng.\n4. **Đánh giá tác động sau dự án (*Ex-post / Impact Evaluation*):** Thực hiện sau khi sản phẩm đã vận hành 6–24 tháng để đo lường lợi ích thực tế (*Benefit Realisation*) như tăng trưởng doanh thu, ROI thực tế hay tác động xã hội.\n\n### 2. Khung 5 Tiêu chí Đánh giá Quốc tế (OECD–DAC) & Thu thập Số liệu\n\nCác tổ chức quốc tế và tập đoàn lớn thường đánh giá dự án trên 5 trục tiêu chuẩn:\n- **Tính phù hợp (Relevance):** Mục tiêu dự án có còn khớp với chiến lược tổ chức và nhu cầu khách hàng không?\n- **Tính hiệu quả (Effectiveness):** Dự án có đạt được các sản phẩm bàn giao và mục tiêu đầu ra đã cam kết không?\n- **Tính hiệu suất (Efficiency):** Dự án sử dụng nguồn lực (chi phí, thời gian) có tối ưu không (CPI, SPI)?\n- **Tác động (Impact):** Dự án mang lại lợi ích kinh tế – xã hội thực sự nào cho doanh nghiệp và cộng đồng?\n- **Tính bền vững (Sustainability):** Lợi ích của dự án có tiếp tục duy trì sau khi nhóm dự án giải tán không?\n\nĐể báo cáo đánh giá khách quan, cần kết hợp **số liệu định lượng** (hồ sơ EVM, hóa đơn kế toán, số liệu vận hành hệ thống, khảo sát thang đo Likert) với **số liệu định tính** (phỏng vấn sâu khách hàng/người dùng cuối, thảo luận nhóm tập trung và quan sát thực địa).\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Đánh giá sau dự án (Ex-post) phát hiện khoảng cách giữa \"Đầu ra\" và \"Lợi ích\"**\n> Một ngân hàng hoàn thành dự án xây dựng ứng dụng ngân hàng số đúng tiến độ (SPI = 1,0) và đúng ngân sách (CPI = 1,02) — đạt điểm tuyệt đối ở đánh giá kết thúc kỹ thuật. Tuy nhiên, sau 6 tháng vận hành, **Đánh giá sau dự án (Ex-post Evaluation)** cho thấy chỉ có 18% khách hàng cũ chuyển sang giao dịch trên ứng dụng (mục tiêu là 60%) do quy trình xác thực eKYC quá rườm rà. Nhờ đánh giá Ex-post, ngân hàng lập tức triển khai gói cải tiến UX rút gọn eKYC còn 60 giây và đạt tỷ lệ chuyển đổi 65% trong quý tiếp theo.\n\n> [!TIP]\n> **Phân biệt \"Thành công Quản trị Dự án\" và \"Thành công Sản phẩm/Lợi ích Dự án\"**\n> Hoàn thành đúng thời gian và ngân sách chỉ mới là **thành công về mặt quản trị** (*Outputs*). Dự án chỉ thực sự thành công trọn vẹn khi khách hàng đón nhận sản phẩm và mang lại **lợi ích kinh doanh thực chất** (*Outcomes & Benefits*).\n> Nguồn: [Project Management — UMN Open Textbook Library: Project Closure & Evaluation](https://open.umn.edu/opentextbooks/textbooks/project-management).\n\n> [!WARNING]\n> **Đảm bảo tính độc lập và khách quan của đoàn đánh giá (CLO5)**\n> Nếu để chính người trực tiếp chi tiêu và điều hành tự chấm điểm dự án của mình mà không có kiểm chứng độc lập (từ PMO, kiểm toán nội bộ hoặc khách hàng), báo cáo đánh giá rất dễ bị thiên lệch và bỏ qua các sai sót hệ thống.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i09_art2",
      "moduleId": "prj_m09",
      "itemType": "ARTICLE",
      "title": "Bài 9.2: Kết thúc Dự án — Các Hình thức Đóng Dự án, Tổ chức Bàn giao & Bài học Kinh nghiệm",
      "summary": "4 hình thức kết thúc dự án (Extinction, Addition, Integration, Starvation), quy trình 5 bước đóng dự án hành chính – hợp đồng và lưu trữ Bài học kinh nghiệm (Lessons Learned).",
      "contentText": "## 1. Bốn Hình thức Kết thúc Dự án (Project Termination)\n\nKhông phải mọi dự án đều kết thúc vì hoàn thành trọn vẹn. Trong học thuật quản trị dự án (Meredith & Mantel), có **4 hình thức kết thúc dự án** phổ biến:\n\n| Hình thức kết thúc | Bản chất thực tế | Ví dụ minh họa |\n| :--- | :--- | :--- |\n| **1. Chấm dứt hoàn toàn (*Extinction*)** | Dự án kết thúc hẳn — hoặc vì **đã hoàn thành xuất sắc 100% mục tiêu**, hoặc vì **bị hủy bỏ** do không còn khả thi/thất bại | Hoàn thành xây dựng tòa nhà bàn giao xong; hoặc hủy dự án phát triển thuốc không đạt kiểm nghiệm |\n| **2. Bổ sung thành đơn vị mới (*Addition*)** | Dự án thành công lớn và được chuyển hóa thành một **phòng ban/công ty con chính thức** vận hành lâu dài | Dự án thử nghiệm ví điện tử thành công được tách thành Công ty Fintech trực thuộc tập đoàn |\n| **3. Tích hợp vào tổ chức (*Integration*)** | Sản phẩm, nhân sự và thiết bị dự án được **hòa nhập** vào các phòng ban vận hành hiện có của doanh nghiệp | Hệ thống CRM sau khi triển khai xong được bàn giao cho phòng CNTT & Kinh doanh vận hành thường xuyên |\n| **4. Cắt giảm dần nguồn lực (*Starvation*)** | Doanh nghiệp không tuyên bố hủy dự án công khai (vì ngại mất thể diện) mà cắt giảm dần ngân sách/nhân sự cho đến khi dự án tự dừng | Một dự án nội bộ không còn ưu tiên bị cắt 80% ngân sách mỗi quý và dần đóng băng |\n\n### 2. Quy trình 5 Bước Tổ chức Kết thúc Dự án (Formal Project Closure)\n\nGiai đoạn kết thúc thường bị xem nhẹ nhất vì đội ngũ đã kiệt sức hoặc vội chạy sang dự án mới, nhưng thiếu bước đóng dự án chính thức sẽ khiến dự án kéo dài lê thê vô tận (*zombie project*) và gây tranh chấp thanh toán về sau:\n\n1. **Nghiệm thu và Ký biên bản Bàn giao chính thức (Formal Sign-off):** Khách hàng/Nhà tài trợ xác nhận bằng văn bản rằng mọi sản phẩm bàn giao đều đáp ứng đúng tiêu chuẩn chất lượng đã cam kết.\n2. **Đóng hợp đồng và Quyết toán tài chính (Contract & Financial Closure):** Hoàn tất thanh toán đợt cuối cho nhà thầu, thanh lý hợp đồng, giải phóng bảo lãnh thực hiện hợp đồng và đóng mã ngân sách dự án.\n3. **Bàn giao tài liệu vận hành & Đào tạo chuyển giao:** Chuyển toàn bộ tài liệu kỹ thuật, hướng dẫn sử dụng, quyền quản trị hệ thống và lịch bảo trì cho đội ngũ vận hành thường xuyên.\n4. **Tổng kết Bài học Kinh nghiệm (Lessons Learned) & Báo cáo Tổng kết Dự án:** Tổ chức buổi họp rút kinh nghiệm cởi mở (không đổ lỗi cá nhân): *Điều gì đã làm rất tốt cần nhân rộng? Điều gì chưa tốt cần tránh ở dự án sau?* Lưu trữ toàn bộ hồ sơ vào Kho tri thức tổ chức (*OPA — Organizational Process Assets*).\n5. **Giải phóng nguồn lực & Vinh danh đội ngũ:** Đánh giá ghi nhận đóng góp của từng thành viên, tổ chức buổi tổng kết tri ân và bàn giao nhân sự về phòng ban chức năng hoặc dự án mới.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Giá trị triệu đô của Kho Bài học Kinh nghiệm (Lessons Learned)**\n> Một chuỗi bán lẻ mất 4 tháng và vượt 18% ngân sách khi mở cửa hàng flagship đầu tiên do chậm thủ tục phòng cháy chữa cháy và thiếu đồng bộ giữa nhà thầu nội thất với nhà thầu điện lạnh. Thay vì đóng hồ sơ cất tủ, Giám đốc dự án tổ chức buổi **Lessons Learned** và chuẩn hóa thành bộ Checklist 42 bước cùng bảng tiêu chuẩn nghiệm thu mẫu. Khi mở 15 cửa hàng tiếp theo trong năm sau, thời gian triển khai trung bình giảm từ 4 tháng xuống còn 6 tuần và 100% cửa hàng đạt đúng ngân sách.\n\n> [!TIP]\n> **Ghi nhận Bài học Kinh nghiệm XUYÊN SUỐT dự án, đừng đợi đến ngày cuối!**\n> Nếu đợi đến tuần cuối cùng mới hỏi cả nhóm *\"6 tháng trước chúng ta gặp sự cố gì?\"*, mọi người đã quên gần hết chi tiết quan trọng. Hãy dành 15 phút ghi nhận Lessons Learned ngay sau mỗi giai đoạn (Phase Gate) hoặc mỗi tháng.\n> Nguồn: [Project Management from Simple to Complex — UMN Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/project-management-from-simple-to-complex).\n\n> [!WARNING]\n> **Tuyệt đối không bỏ qua \"Biên bản Nghiệm thu Ký xác nhận\" (Formal Sign-off)**\n> Nếu bàn giao sản phẩm mà không có biên bản nghiệm thu chính thức từ khách hàng, nhóm dự án có thể liên tục bị yêu cầu chỉnh sửa miễn phí vô thời hạn và gặp rủi ro pháp lý khi quyết toán thanh lý hợp đồng.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=3_pfOgbXwoM",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i09_vid1",
      "moduleId": "prj_m09",
      "itemType": "VIDEO",
      "title": "Video 9.1: What is Project Closure and Lessons Learned? (Institute of Project Management)",
      "summary": "Hướng dẫn quy trình đóng dự án chuẩn mực, ký nghiệm thu bàn giao, đóng hợp đồng và khai thác giá trị của Lessons Learned.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 6,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i09_fc",
      "moduleId": "prj_m09",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 9: Đánh giá & Kết thúc Dự án (6 thẻ)",
      "summary": "Ôn nhanh Đánh giá Ex-post, 5 tiêu chí OECD-DAC, 4 hình thức kết thúc dự án, Formal Sign-off và Lessons Learned.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "prj_fc9_1",
            "front": "Đánh giá sau dự án (Ex-post Evaluation)",
            "back": "Thực hiện sau khi sản phẩm vận hành 6–24 tháng để đo lường lợi ích kinh doanh thực tế (Benefit Realisation) và tác động bền vững."
          },
          {
            "id": "prj_fc9_2",
            "front": "5 tiêu chí đánh giá dự án chuẩn OECD-DAC",
            "back": "Relevance (Phù hợp) – Effectiveness (Hiệu quả) – Efficiency (Hiệu suất) – Impact (Tác động) – Sustainability (Bền vững)."
          },
          {
            "id": "prj_fc9_3",
            "front": "Kết thúc theo hình thức Extinction vs. Integration",
            "back": "Extinction: đóng hẳn dự án (khi xong hoặc bị hủy); Integration: hòa nhập sản phẩm và nhân sự dự án vào bộ máy vận hành thường xuyên."
          },
          {
            "id": "prj_fc9_4",
            "front": "Kết thúc theo hình thức Starvation",
            "back": "Không tuyên bố hủy công khai nhưng cắt giảm dần ngân sách/nhân sự khiến dự án tự đóng băng và dừng lại."
          },
          {
            "id": "prj_fc9_5",
            "front": "Biên bản Nghiệm thu Chính thức (Formal Sign-off)",
            "back": "Văn bản xác nhận của khách hàng/nhà tài trợ rằng sản phẩm bàn giao đạt chuẩn cam kết — cơ sở pháp lý để thanh lý hợp đồng và đóng dự án."
          },
          {
            "id": "prj_fc9_6",
            "front": "Bài học kinh nghiệm (Lessons Learned)",
            "back": "Tri thức tổng hợp về thành công và sai sót được ghi nhận xuyên suốt dự án để lưu vào Kho tài sản quy trình tổ chức (OPA) cho các dự án tương lai."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i09_assign",
      "moduleId": "prj_m09",
      "itemType": "ASSIGNMENT",
      "title": "Tiểu luận Nhóm Cuối kỳ (50%): Hồ sơ Kế hoạch Quản trị Dự án Toàn diện (RUB019b)",
      "summary": "Báo cáo tiểu luận nhóm (3.000–4.500 từ + phụ lục Excel) lập hồ sơ quản trị trọn vòng đời cho một dự án đầu tư – kinh doanh thực tế tại Việt Nam (CLO1–CLO5).",
      "contentText": "### Yêu cầu Tiểu luận Nhóm Cuối kỳ (Trọng số 50% • RUB019b)\n\n**Chuẩn đầu ra đánh giá:** CLO1, CLO2, CLO3, CLO4, CLO5.  \n**Mức dùng AI: AI-1** — Nhóm được phép dùng AI tạo sinh ở mức hỗ trợ cấu trúc dàn ý, kiểm tra công thức và rà soát lỗi chính tả; toàn bộ số liệu tài chính (NPV/IRR/BCR), sơ đồ WBS, mạng CPM/PERT, bài toán Crashing, chỉ số kiểm soát EVM, ma trận rủi ro và cam kết đạo đức nguồn lực phải do nhóm tự tính toán, lập luận và trích dẫn nguồn minh bạch theo chuẩn APA 7 kèm bảng phân công tỷ lệ đóng góp thành viên.\n\n#### Cấu trúc Hồ sơ Tiểu luận chuẩn (3.000–4.500 từ)\n1. **Chương 1 — Tổng quan Dự án & Phân tích Các bên Liên quan (CLO1):** Lý do hình thành, Tôn chỉ dự án (Project Charter), mục tiêu SMART và Ma trận Power–Interest quản trị các bên liên quan.\n2. **Chương 2 — Thẩm định Lựa chọn Dự án & Thiết kế Tổ chức (CLO2, CLO3):** Bảng tính dòng tiền, NPV, IRR, PP, BCR, mô hình Weighted Scoring, phân tích độ nhạy/kịch bản và lựa chọn cơ cấu tổ chức dự án phù hợp.\n3. **Chương 3 — Lập Kế hoạch WBS, Ngân sách, Tiến độ CPM/PERT & Tối ưu Nguồn lực (CLO4):** Sơ đồ WBS 3 cấp, bảng RACI, ước lượng ngân sách + quỹ dự phòng, sơ đồ mạng AON (ES/EF/LS/LF, đường găng, xác suất PERT), điều hòa nguồn lực và phương án Crashing.\n4. **Chương 4 — Hệ thống Kiểm soát EVM, Quản trị Rủi ro, Hợp đồng & Kết thúc Dự án (CLO2, CLO5):** Thiết lập bộ chỉ số theo dõi EVM (kèm 1 tình huống giả lập kiểm tra giữa kỳ tính CPI/SPI/EAC), Risk Register + EMV, lựa chọn hợp đồng, quy trình nghiệm thu bàn giao và khung Lessons Learned.\n5. **Kết luận & Kiến nghị:** Đánh giá tính khả thi tổng thể và bài học quản trị dự án thực tiễn.\n\n#### Thang điểm đánh giá theo Rubric RUB019b (Tổng 100%)\n- **Cấu trúc hợp lý (10%):** Cân đối, hợp lý giữa các chương mục.\n- **Diễn giải, phân tích (50%):** Phù hợp và rất chặt chẽ — trọng số cao nhất của tiểu luận!\n- **Lập luận (20%):** Hoàn toàn chặt chẽ, logic dựa trên số liệu và công cụ quản trị dự án.\n- **Kết luận (10%):** Cô đọng, phù hợp và có giá trị ứng dụng.\n- **Hình thức trình bày chuẩn mực (10%):** Định dạng nhất quán, biểu đồ/bảng tính rõ nét, không lỗi chính tả.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "1. Cấu trúc hợp lý, cân đối giữa các chương mục (RUB019b)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "1. Cấu trúc hợp lý, cân đối giữa các chương mục (RUB019b)"
          },
          {
            "criterion": "2. Diễn giải, phân tích chuyên sâu và tính toán chính xác (RUB019b)",
            "weightPercent": 50,
            "maxPoints": 5,
            "description": "2. Diễn giải, phân tích chuyên sâu và tính toán chính xác (RUB019b)"
          },
          {
            "criterion": "3. Lập luận hoàn toàn chặt chẽ, logic (RUB019b)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "3. Lập luận hoàn toàn chặt chẽ, logic (RUB019b)"
          },
          {
            "criterion": "4. Kết luận và kiến nghị phù hợp (RUB019b)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "4. Kết luận và kiến nghị phù hợp (RUB019b)"
          },
          {
            "criterion": "5. Hình thức trình bày chuẩn mực, định dạng nhất quán (RUB019b)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "5. Hình thức trình bày chuẩn mực, định dạng nhất quán (RUB019b)"
          }
        ]
      },
      "estimatedMinutes": 90,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i09_quiz",
      "moduleId": "prj_m09",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 9: Đánh giá & Kết thúc Dự án (6 câu • 10 phút)",
      "summary": "Kiểm tra hiểu biết về phân loại đánh giá, 5 tiêu chí OECD-DAC, 4 hình thức kết thúc và quy trình đóng dự án (CLO1, CLO2, CLO5).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "prj_q09_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9",
            "content": "Loại hình đánh giá nào được thực hiện sau khi sản phẩm dự án đã đi vào vận hành 6–24 tháng để đo lường lợi ích kinh doanh thực tế (Benefit Realisation)?",
            "options": [
              {
                "id": "a",
                "text": "Đánh giá tác động sau dự án (Ex-post Evaluation)"
              },
              {
                "id": "b",
                "text": "Đánh giá tiền dự án (Ex-ante Evaluation)"
              },
              {
                "id": "c",
                "text": "Lập sơ đồ mạng CPM ban đầu"
              },
              {
                "id": "d",
                "text": "Giai đoạn Khởi tạo ý tưởng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đánh giá Ex-post đo lường xem sản phẩm bàn giao sau một thời gian vận hành có thực sự tạo ra doanh thu, ROI và tác động xã hội như cam kết hay không."
          },
          {
            "id": "prj_q09_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 9",
            "content": "Khi một dự án thử nghiệm công nghệ thành công lớn và được doanh nghiệp chuyển hóa thành một phòng ban hoặc công ty con chính thức hoạt động lâu dài, đó là hình thức kết thúc dự án nào?",
            "options": [
              {
                "id": "a",
                "text": "Bổ sung thành đơn vị mới (Addition)"
              },
              {
                "id": "b",
                "text": "Cắt giảm dần nguồn lực (Starvation)"
              },
              {
                "id": "c",
                "text": "Hủy bỏ do thất bại (Extinction by Failure)"
              },
              {
                "id": "d",
                "text": "Tranh chấp tòa án (Litigation)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Addition là hình thức kết thúc tích cực khi dự án lớn mạnh thành một bộ phận hoặc pháp nhân vận hành chính thức của tổ chức."
          },
          {
            "id": "prj_q09_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9",
            "content": "Vì sao việc ghi nhận Bài học kinh nghiệm (Lessons Learned) nên được thực hiện định kỳ xuyên suốt vòng đời dự án thay vì chỉ đợi tới tuần cuối cùng?",
            "options": [
              {
                "id": "a",
                "text": "Vì đội ngũ sẽ nhớ chính xác nguyên nhân và chi tiết sự cố ngay lúc mới xảy ra, đồng thời áp dụng cải thiện ngay cho các giai đoạn tiếp theo"
              },
              {
                "id": "b",
                "text": "Vì tuần cuối cùng không được phép họp nhóm"
              },
              {
                "id": "c",
                "text": "Để tăng thêm số trang giấy in cho báo cáo tổng kết"
              },
              {
                "id": "d",
                "text": "Vì bài học kinh nghiệm không cần lưu trữ cho các dự án tương lai"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ghi nhận liên tục tránh mất trí nhớ tổ chức và giúp cải tiến hiệu suất ngay trong chính dự án đang chạy."
          },
          {
            "id": "prj_q09_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9",
            "content": "Điều gì có thể xảy ra nếu Giám đốc dự án bàn giao sản phẩm xong nhưng bỏ qua bước ký Biên bản Nghiệm thu Chính thức (Formal Sign-off)?",
            "options": [
              {
                "id": "a",
                "text": "Dự án không có cơ sở pháp lý để thanh lý hợp đồng, dễ bị khách hàng yêu cầu chỉnh sửa miễn phí kéo dài và khó giải phóng nguồn lực"
              },
              {
                "id": "b",
                "text": "Khách hàng sẽ tự động thưởng thêm 20% giá trị hợp đồng"
              },
              {
                "id": "c",
                "text": "Nhà thầu không cần thực hiện nghĩa vụ bảo hành sản phẩm"
              },
              {
                "id": "d",
                "text": "Không ảnh hưởng gì đến quyết toán tài chính của dự án"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Formal Sign-off là cột mốc pháp lý xác nhận hoàn thành phạm vi cam kết, mở đường cho quyết toán và đóng dự án."
          },
          {
            "id": "prj_q09_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9",
            "content": "Một dự án phần mềm nội bộ hoàn thành sớm hơn 1 tuần và tiết kiệm 5% ngân sách, nhưng sau 6 tháng hầu như không nhân viên nào sử dụng vì giao diện quá khó dùng. Theo khung đánh giá OECD–DAC, dự án đạt cao ở tiêu chí nào nhưng thất bại ở tiêu chí nào?",
            "options": [
              {
                "id": "a",
                "text": "Đạt cao về Hiệu suất sử dụng nguồn lực (Efficiency), nhưng thất bại về Tác động thực tế (Impact) và Tính bền vững (Sustainability)"
              },
              {
                "id": "b",
                "text": "Thất bại về Hiệu suất chi phí nhưng đạt xuất sắc về Tác động"
              },
              {
                "id": "c",
                "text": "Đạt tuyệt đối cả 5 tiêu chí OECD–DAC"
              },
              {
                "id": "d",
                "text": "Không thể áp dụng khung OECD–DAC cho dự án phần mềm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Làm nhanh và rẻ là đạt Efficiency, nhưng sản phẩm không được sử dụng nghĩa là không tạo ra giá trị/tác động thực chất cho tổ chức."
          },
          {
            "id": "prj_q09_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 9",
            "content": "Một dự án nghiên cứu sản phẩm mới đã không còn phù hợp thị trường nhưng lãnh đạo ngại tuyên bố hủy bỏ công khai mà chỉ cắt giảm 70% ngân sách mỗi quý khiến dự án tồn tại lay lắt. Đây là hình thức kết thúc nào và nhược điểm lớn nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Kết thúc bằng cắt giảm nguồn lực (Starvation); nhược điểm là gây lãng phí âm ỉ nguồn lực và làm suy giảm tinh thần đội ngũ nhân sự"
              },
              {
                "id": "b",
                "text": "Kết thúc bằng Tích hợp (Integration); giúp tăng năng suất đội ngũ"
              },
              {
                "id": "c",
                "text": "Kết thúc bằng Bổ sung đơn vị mới (Addition); giúp mở rộng thị phần"
              },
              {
                "id": "d",
                "text": "Hoàn thành xuất sắc mục tiêu (Extinction by Success)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Starvation tuy tránh tuyên bố thất bại công khai nhưng chôn chân nhân sự giỏi trong một dự án không tương lai và gây lãng phí kéo dài."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_proj_032000",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prj_i09_final_quiz",
      "moduleId": "prj_m09",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (15 câu bao phủ 9 Chương & 5 CLOs • 20 phút)",
      "summary": "Đề tổng hợp toàn khóa Quản trị dự án (032000) kiểm tra đầy đủ 3 mức nhận thức (Nhận biết – Thông hiểu – Vận dụng) và 5 CLOs.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "prj_qf_01",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1",
            "content": "Văn bản chính thức công nhận sự tồn tại của dự án và trao quyền sử dụng nguồn lực cho Giám đốc dự án ở giai đoạn Khởi tạo được gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tôn chỉ dự án (Project Charter)"
              },
              {
                "id": "b",
                "text": "Biểu đồ chất tải nguồn lực"
              },
              {
                "id": "c",
                "text": "Biên bản thanh lý hợp đồng"
              },
              {
                "id": "d",
                "text": "Báo cáo bài học kinh nghiệm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Project Charter chính thức khai sinh dự án và xác lập thẩm quyền ban đầu của Giám đốc dự án."
          },
          {
            "id": "prj_qf_02",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2",
            "content": "Tỷ suất sinh lời nội bộ (IRR) của một dự án đầu tư được định nghĩa là gì?",
            "options": [
              {
                "id": "a",
                "text": "Mức lãi suất chiết khấu làm cho Giá trị hiện tại ròng (NPV) của dự án bằng 0"
              },
              {
                "id": "b",
                "text": "Tổng doanh thu chưa chiết khấu của dự án trong năm đầu tiên"
              },
              {
                "id": "c",
                "text": "Tỷ lệ phần trăm chi phí quản lý trên tổng chi phí trực tiếp"
              },
              {
                "id": "d",
                "text": "Số năm cần thiết để thu hồi một nửa vốn đầu tư ban đầu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "IRR là suất chiết khấu cân bằng hiện giá dòng tiền vào với vốn đầu tư ban đầu (tại đó NPV = 0)."
          },
          {
            "id": "prj_qf_03",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4",
            "content": "Trong ma trận trách nhiệm RACI, bốn chữ cái R – A – C – I lần lượt mang ý nghĩa gì?",
            "options": [
              {
                "id": "a",
                "text": "Responsible (Thực hiện) – Accountable (Chịu trách nhiệm cuối cùng) – Consulted (Tham vấn) – Informed (Được thông báo)"
              },
              {
                "id": "b",
                "text": "Risk – Action – Cost – Income"
              },
              {
                "id": "c",
                "text": "Resource – Audit – Contract – Integration"
              },
              {
                "id": "d",
                "text": "Report – Analysis – Control – Implementation"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "RACI giúp phân định rành mạch ai làm, ai phê duyệt, ai được hỏi ý kiến và ai cần cập nhật thông tin cho từng gói công việc WBS."
          },
          {
            "id": "prj_qf_04",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7",
            "content": "Chỉ số hiệu suất tiến độ SPI trong Quản trị Giá trị Thu được (EVM) được tính bằng công thức nào?",
            "options": [
              {
                "id": "a",
                "text": "SPI = EV / PV"
              },
              {
                "id": "b",
                "text": "SPI = EV / AC"
              },
              {
                "id": "c",
                "text": "SPI = PV / AC"
              },
              {
                "id": "d",
                "text": "SPI = AC - EV"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "SPI = EV / PV đo lường tốc độ hoàn thành khối lượng thực tế so với kế hoạch; SPI < 1 nghĩa là đang chậm tiến độ."
          },
          {
            "id": "prj_qf_05",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 8",
            "content": "Trong hợp đồng Giá cố định trọn gói (Firm Fixed Price — FFP), bên nào chịu rủi ro chi phí cao hơn nếu giá vật tư tăng ngoài dự kiến?",
            "options": [
              {
                "id": "a",
                "text": "Bên bán (Nhà thầu)"
              },
              {
                "id": "b",
                "text": "Bên mua (Chủ đầu tư)"
              },
              {
                "id": "c",
                "text": "Cơ quan thuế địa phương"
              },
              {
                "id": "d",
                "text": "Không bên nào chịu rủi ro chi phí"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Vì tổng giá hợp đồng FFP đã khóa cứng từ đầu, nhà thầu phải tự hấp thụ phần chi phí phát sinh vượt dự toán."
          },
          {
            "id": "prj_qf_06",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1",
            "content": "Tại sao khả năng tác động đến giá trị dự án cao nhất nhưng chi phí thay đổi lại thấp nhất ở giai đoạn Khởi tạo và Lập kế hoạch?",
            "options": [
              {
                "id": "a",
                "text": "Vì ở giai đoạn đầu các quyết định mới nằm trên bản vẽ và kế hoạch, chưa giải ngân lớn cho thi công hay mua sắm vật tư"
              },
              {
                "id": "b",
                "text": "Vì giai đoạn Thực thi không bao giờ phát sinh chi phí sửa lỗi"
              },
              {
                "id": "c",
                "text": "Vì khách hàng không quan tâm tới dự án ở giai đoạn Khởi tạo"
              },
              {
                "id": "d",
                "text": "Vì giai đoạn Kết thúc mới là lúc bắt đầu thiết kế sản phẩm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sửa một sai sót trên giấy tốn rất ít chi phí, còn sửa khi đã xây dựng hoặc lập trình xong đòi hỏi đập bỏ và làm lại tốn kém gấp hàng chục lần."
          },
          {
            "id": "prj_qf_07",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3",
            "content": "Trong mô hình tổ chức Ma trận, cách phân định quyền hạn chuẩn mực nào giúp giảm thiểu xung đột giữa Giám đốc dự án và Trưởng phòng chức năng?",
            "options": [
              {
                "id": "a",
                "text": "Giám đốc dự án quyết định Làm gì và Khi nào (What & When), còn Trưởng phòng chức năng quyết định Ai làm và Chuẩn chuyên môn nào (Who & How)"
              },
              {
                "id": "b",
                "text": "Cả hai người cùng thay đổi yêu cầu ngược nhau mỗi ngày để kiểm tra khả năng chịu áp lực của nhân viên"
              },
              {
                "id": "c",
                "text": "Giao toàn bộ quyền quản trị dự án cho phòng kế toán"
              },
              {
                "id": "d",
                "text": "Cấm Giám đốc dự án liên lạc với Trưởng phòng chức năng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phân tách rõ ranh giới What/When và Who/How giúp hai trục quyền lực trong mô hình ma trận bổ trợ thay vì giẫm chân nhau."
          },
          {
            "id": "prj_qf_08",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5",
            "content": "Khi kiểm tra sơ đồ mạng dự án, việc một công việc không găng có thời gian dự trữ Total Slack = 4 ngày mang lại ý nghĩa quản trị nào?",
            "options": [
              {
                "id": "a",
                "text": "Công việc này có thể bắt đầu muộn tối đa 4 ngày (hoặc kéo dài thêm 4 ngày) mà không làm trễ ngày kết thúc toàn dự án"
              },
              {
                "id": "b",
                "text": "Công việc này có thể bỏ hẳn không cần làm nữa"
              },
              {
                "id": "c",
                "text": "Công việc này chắc chắn nằm trên đường găng"
              },
              {
                "id": "d",
                "text": "Toàn bộ dự án chắc chắn hoàn thành sớm hơn 4 ngày"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Total Slack là vùng đệm linh hoạt giúp PM điều hòa nguồn lực (Resource Smoothing) mà không ảnh hưởng mốc bàn giao cuối cùng."
          },
          {
            "id": "prj_qf_09",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6",
            "content": "Sự khác biệt rủi ro lớn nhất giữa Fast-Tracking và Crashing khi cần nén tiến độ dự án là gì?",
            "options": [
              {
                "id": "a",
                "text": "Fast-Tracking chủ yếu làm tăng rủi ro phải làm lại (Rework) do chạy song song, còn Crashing chắc chắn làm tăng chi phí trực tiếp do bổ sung nguồn lực"
              },
              {
                "id": "b",
                "text": "Crashing không bao giờ tốn thêm chi phí trực tiếp"
              },
              {
                "id": "c",
                "text": "Fast-Tracking luôn làm giảm rủi ro kỹ thuật về bằng 0"
              },
              {
                "id": "d",
                "text": "Cả hai kỹ thuật đều chỉ áp dụng cho công việc không găng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Fast-Tracking đánh đổi rủi ro kỹ thuật/Rework, còn Crashing đánh đổi chi phí trực tiếp lấy thời gian."
          },
          {
            "id": "prj_qf_10",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 9",
            "content": "Sự khác biệt cốt lõi giữa \"Đánh giá kết thúc dự án\" (Terminal Evaluation) và \"Đánh giá sau dự án\" (Ex-post Evaluation) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Đánh giá kết thúc kiểm tra mức độ hoàn thành đầu ra (Outputs) ngay khi bàn giao, còn Đánh giá sau dự án đo lợi ích kinh doanh thực tế (Benefits) sau 6–24 tháng vận hành"
              },
              {
                "id": "b",
                "text": "Đánh giá sau dự án được thực hiện trước khi khởi công"
              },
              {
                "id": "c",
                "text": "Đánh giá kết thúc không quan tâm đến ngân sách và tiến độ"
              },
              {
                "id": "d",
                "text": "Hai loại đánh giá này thực hiện cùng một ngày nên hoàn toàn giống nhau"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đánh giá Ex-post cần độ trễ thời gian vận hành để kiểm chứng xem sản phẩm có thực sự tạo ra doanh thu, tiết kiệm hay tác động xã hội như kỳ vọng không."
          },
          {
            "id": "prj_qf_11",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2",
            "content": "Doanh nghiệp chỉ được chọn 1 trong 2 dự án loại trừ nhau có cùng vòng đời 4 năm và suất chiết khấu 10%: Dự án X (I_0 = 500 triệu, NPV = +120 triệu, IRR = 24%) và Dự án Y (I_0 = 1.500 triệu, NPV = +260 triệu, IRR = 19%). Nếu đủ vốn, nên chọn dự án nào?",
            "options": [
              {
                "id": "a",
                "text": "Chọn Dự án Y vì tạo ra mức gia tăng giá trị ròng tuyệt đối lớn hơn (+260 triệu > +120 triệu)"
              },
              {
                "id": "b",
                "text": "Chọn Dự án X chỉ vì IRR cao hơn 5%"
              },
              {
                "id": "c",
                "text": "Loại cả hai dự án vì NPV và IRR xếp hạng ngược nhau"
              },
              {
                "id": "d",
                "text": "Chọn ngẫu nhiên một trong hai vì cả hai đều có lãi"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Với các dự án loại trừ nhau khi không bị hạn chế vốn, NPV luôn là tiêu chuẩn quyết định tối ưu để tối đa hóa giá trị doanh nghiệp."
          },
          {
            "id": "prj_qf_12",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5",
            "content": "Một dự án có 2 nhánh song song từ điểm bắt đầu đến kết thúc: Nhánh 1 gồm A (4 tuần) → B (6 tuần); Nhánh 2 gồm C (5 tuần) → D (3 tuần). Thời gian hoàn thành dự án và thời gian dự trữ (Slack) của công việc C là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "Thời gian dự án là 10 tuần; Slack của C là 2 tuần"
              },
              {
                "id": "b",
                "text": "Thời gian dự án là 18 tuần; Slack của C là 0 tuần"
              },
              {
                "id": "c",
                "text": "Thời gian dự án là 8 tuần; Slack của C là 2 tuần"
              },
              {
                "id": "d",
                "text": "Thời gian dự án là 10 tuần; Slack của C là 5 tuần"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nhánh 1 dài 4 + 6 = 10 tuần (Đường găng); Nhánh 2 dài 5 + 3 = 8 tuần nên các công việc trên Nhánh 2 có thời gian dự trữ 10 - 8 = 2 tuần."
          },
          {
            "id": "prj_qf_13",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7",
            "content": "Tại tháng thứ 5 của dự án có BAC = 1.200 triệu đồng, bạn đo được PV = 600 triệu, EV = 600 triệu và AC = 500 triệu đồng. Nhận định và dự báo EAC (nếu hiệu suất tiếp diễn) nào chính xác nhất?",
            "options": [
              {
                "id": "a",
                "text": "Dự án đúng tiến độ (SPI = 1,0) và đang tiết kiệm chi phí tốt (CPI = 1,2); dự báo tổng chi phí hoàn thành EAC = 1.000 triệu đồng"
              },
              {
                "id": "b",
                "text": "Dự án đang chậm tiến độ và dự kiến đội vốn lên 1.440 triệu đồng"
              },
              {
                "id": "c",
                "text": "Dự án vượt tiến độ 20% nhưng bị vượt ngân sách 100 triệu đồng"
              },
              {
                "id": "d",
                "text": "Không đủ dữ liệu để tính CPI và EAC"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "SPI = 600/600 = 1,0 (đúng tiến độ); CPI = 600/500 = 1,2 (tiết kiệm); EAC = 1.200 / 1,2 = 1.000 triệu đồng."
          },
          {
            "id": "prj_qf_14",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 8",
            "content": "Trong giai đoạn chọn nhà thầu cung cấp phần mềm cho dự án, một nhà thầu đề nghị gửi riêng cho Giám đốc dự án khoản \"quà cảm ơn 3%\" nếu được cung cấp trước mức giá dự toán của các đối thủ. Theo chuẩn mực đạo đức nghề nghiệp (CLO5), Giám đốc dự án phải làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Từ chối thẳng thắn, tuyệt đối bảo mật hồ sơ thầu và báo cáo sự việc cho Hội đồng đấu thầu / Bộ phận tuân thủ để đảm bảo công bằng minh bạch"
              },
              {
                "id": "b",
                "text": "Nhận quà nhưng hứa sẽ chấm điểm công bằng cho các nhà thầu"
              },
              {
                "id": "c",
                "text": "Tiết lộ mức giá đối thủ nếu nhà thầu đó cam kết làm nhanh hơn 1 tuần"
              },
              {
                "id": "d",
                "text": "Im lặng nhận quà và tự ý loại các nhà thầu còn lại"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tính chính trực, minh bạch và chống xung đột lợi ích trong đấu thầu mua sắm là yêu cầu bắt buộc về đạo đức nghề nghiệp của người quản trị dự án (CLO5)."
          },
          {
            "id": "prj_qf_15",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6",
            "content": "Một dự án đang bị chậm 1 tuần so với cam kết hợp đồng (phạt chậm tiến độ 50 triệu/tuần, chi phí gián tiếp 20 triệu/tuần). Trên đường găng duy nhất hiện có công việc M có thể rút ngắn 1 tuần với chi phí trực tiếp tăng thêm 45 triệu đồng. Quyết định nào tối ưu về kinh tế?",
            "options": [
              {
                "id": "a",
                "text": "Thực hiện Crashing công việc M 1 tuần vì chi phí tăng thêm (45 triệu) nhỏ hơn tổng chi phí tránh được (50 triệu phạt + 20 triệu gián tiếp = 70 triệu), tiết kiệm ròng 25 triệu"
              },
              {
                "id": "b",
                "text": "Không rút ngắn vì 45 triệu lớn hơn chi phí gián tiếp 20 triệu"
              },
              {
                "id": "c",
                "text": "Rút ngắn một công việc không găng có chi phí 10 triệu để thay thế"
              },
              {
                "id": "d",
                "text": "Hủy ngang hợp đồng để không phải chịu phạt"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tổng lợi ích kinh tế của việc rút ngắn 1 tuần là 70 triệu (tránh phạt 50 triệu + tiết kiệm gián tiếp 20 triệu), lớn hơn chi phí Crashing 45 triệu nên mang lại lợi ích ròng +25 triệu đồng."
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 6
    }
  ],
  "announcements": [
    {
      "id": "prj_ann_01",
      "classId": "public_lms_proj_032000",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Quản trị dự án (032000)",
      "content": "Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.2 (3 Tín chỉ • 150 giờ • 9 Chương • Đề cương 032000). Bạn sẽ được tiếp cận 18 bài giảng chuyên sâu có bài tập mẫu KaTeX (NPV, IRR, CPM/PERT, Crashing, EVM), 9 video YouTube học thuật, 6 cổng OER, 54 Flashcards, 69 câu Quiz tính giờ và 2 đề án thực hành theo Rubric RUB018b (20%) & RUB019b (50%). Hoàn thành từ 80% tiến độ và đạt điểm trung bình >= 4,0/10 để nhận chứng nhận hoàn thành khóa học!",
      "isPinned": true,
      "createdAt": "2026-01-01T00:00:00.000Z"
    }
  ]
}
PROJ_SEED_JSON;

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
