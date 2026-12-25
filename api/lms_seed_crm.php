<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Quản trị quan hệ khách hàng (079430)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/crmLmsSeed.ts (8 modules, 40 published items).
 */

function ensureCrmFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_crm_079430';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['crm_i07_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'CRM_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_crm_079430",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "079430",
    "title": "Quản trị quan hệ khách hàng (079430) — Khóa học Mở Miễn phí",
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 079430 • 3 Tín chỉ • 150 giờ • 12 Tuần). Trang bị tư duy và công cụ quản trị quan hệ khách hàng toàn diện: nền tảng CRM & sự hài lòng, phân tích giá trị vòng đời khách hàng (CLV) & phân khúc RFM, hoạch định chiến lược & chỉ số NPS/CSAT/CES, quản trị CSDL & đạo đức dữ liệu, tự động hóa SFA/MA/Dịch vụ & e-CRM, quản trị xung đột và thực hành mô hình IDIC – Buyer Persona – Customer Journey Map.",
    "semester": "3 Tín chỉ • 150 giờ • Miễn phí",
    "joinCode": "CRMM01",
    "coverTheme": "ocean-indigo",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "60 giờ có hướng dẫn (30g lý thuyết + 30g thực hành) + 90 giờ tự học (Tổng 150 giờ • 3 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1, K2): Vận dụng các khái niệm cơ bản, tư tưởng về quan hệ khách hàng, các thuyết quan hệ và phát triển mối quan hệ khách hàng, chia sẻ dữ liệu và chiến lược CRM.",
        "CLO2 (K3, K4): Phân loại các cấp độ khách hàng và đặc điểm của từng nhóm khách hàng cụ thể theo giá trị hiện tại và tiềm năng.",
        "CLO3 (S1, S2, S3): Vận dụng các bước trong Mô hình IDIC về chân dung khách hàng (Persona), sơ đồ hành trình khách hàng (CJM) và xây dựng chiến lược tương tác phù hợp.",
        "CLO4 (S1, S2, S4): Giải quyết xung đột tại điểm chạm, tổ chức dịch vụ và duy trì sự hài lòng, trung thành của khách hàng.",
        "CLO5 (A1): Nhận thức trách nhiệm xã hội, tuân thủ pháp lý – đạo đức dữ liệu, thái độ tích cực và tinh thần trách nhiệm trong công việc.",
        "CLO6 (A2): Hình thành ý thức tự học, chủ động quan sát thực tiễn doanh nghiệp và nghiên cứu cải tiến hoạt động CRM."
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
          "topic": "Chương 1: Tổng quan về Quản trị Quan hệ Khách hàng (CRM)",
          "activity": "2 bài giảng + video + 6 Flashcards + Quiz C1 (6 câu)"
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Giá trị Khách hàng (CLV) & Phân biệt Khách hàng theo Giá trị (RFM)",
          "activity": "2 bài giảng + video + 6 Flashcards + Quiz C2 (6 câu)"
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Hoạch định Chiến lược & Đo lường Hiệu quả trong CRM",
          "activity": "2 bài giảng + video + 6 Flashcards + Quiz C3 (6 câu)"
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Quản trị Cơ sở Dữ liệu Khách hàng, Pháp lý & Đạo đức Dữ liệu",
          "activity": "2 bài giảng + video + 6 Flashcards + Quiz C4 (6 câu)"
        },
        {
          "week": "Tuần 5 (15g)",
          "topic": "Chương 5: CRM cho Bán hàng (SFA), Marketing (MA), Dịch vụ & e-CRM",
          "activity": "2 bài giảng + video + 6 Flashcards + Quiz C5 (6 câu)"
        },
        {
          "week": "Tuần 6 (15g)",
          "topic": "Chương 6: Quản trị Xung đột, Văn hóa Dịch vụ & Duy trì Sự hài lòng",
          "activity": "2 bài giảng + video + 6 Flashcards + Bài tập Thực hành RUB002 (20%) + Quiz C6"
        },
        {
          "week": "Tuần 7–12 (60g)",
          "topic": "Chương 7: Thực hành CRM — Mô hình IDIC, Buyer Persona & Customer Journey Map",
          "activity": "2 bài giảng + video + 6 Flashcards + Quiz C7 + Tiểu luận RUB019b (50%) + Đề Tổng hợp (15 câu)"
        }
      ],
      "capstoneScenario": {
        "title": "Dự án Quan sát Thực tế & Thiết kế Chiến lược CRM (IDIC – Persona – CJM) cho Doanh nghiệp Việt Nam",
        "description": "Xuyên suốt 12 tuần học, nhóm sinh viên chọn một doanh nghiệp/thương hiệu đang hoạt động tại Việt Nam (bán lẻ, chuỗi F&B, thẩm mỹ/y tế, giáo dục, ngân hàng số hoặc TMĐT) để quan sát trực tiếp cả kênh Online và Offline. Nhóm phân loại khách hàng theo giá trị (CLV/RFM), áp dụng mô hình IDIC xây dựng Buyer Persona, vẽ trọn vẹn Sơ đồ Hành trình Khách hàng (CJM) từ Trước mua – Trong mua – Sau mua, đánh giá phương thức thu thập dữ liệu – quy trình xử lý xung đột và hoàn thiện báo cáo đề xuất chiến lược CRM toàn diện.",
        "deliverables": [
          "Bài tập Thực hành Giữa kỳ (RUB002 — 20%, 5 tiêu chí): Tổng hợp 3 hoạt động thực hành Tuần 7–12 (Phân khúc IDIC & Persona, Sơ đồ CJM Online/Offline & CTA, Đánh giá thu thập dữ liệu & giải quyết xung đột)",
          "Tiểu luận Nhóm Cuối kỳ (RUB019b — 50%, 5 tiêu chí): Báo cáo chiến lược Quản trị Quan hệ Khách hàng toàn diện cho doanh nghiệp đã chọn",
          "Đề Ôn tập Tổng hợp Cuối kỳ 15 câu bao phủ toàn bộ 7 Chương & 6 CLOs"
        ]
      },
      "resourcePortals": [
        {
          "name": "OpenStax — Principles of Marketing (CC-BY 4.0)",
          "url": "https://openstax.org/details/books/principles-marketing",
          "category": "Giáo trình OER"
        },
        {
          "name": "Principles of Marketing — UMN Open Textbook Library",
          "url": "https://open.umn.edu/opentextbooks/textbooks/principles-of-marketing",
          "category": "Marketing & CRM"
        },
        {
          "name": "OpenStax — Introduction to Business",
          "url": "https://openstax.org/details/books/introduction-business",
          "category": "Quản trị Doanh nghiệp"
        },
        {
          "name": "OpenStax — Business Ethics (Đạo đức Dữ liệu)",
          "url": "https://openstax.org/details/books/business-ethics",
          "category": "Pháp lý & Đạo đức"
        },
        {
          "name": "Business Communication for Success (UMN OTL)",
          "url": "https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success",
          "category": "Chăm sóc Khách hàng"
        },
        {
          "name": "HubSpot Academy — CRM, Inbound & Service Hub",
          "url": "https://academy.hubspot.com/",
          "category": "Thực hành CRM"
        }
      ]
    },
    "createdAt": "2026-01-01T00:00:00.000Z",
    "updatedAt": "2026-01-01T00:00:00.000Z"
  },
  "modules": [
    {
      "id": "crm_m00",
      "classId": "public_lms_crm_079430",
      "title": "Tổng quan & Định hướng học tập (079430)",
      "description": "Lộ trình 12 tuần (150 giờ: 6 chương lý thuyết + 6 tuần thực hành), 6 CLOs và quy chế đánh giá 30–20–50.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "crm_m01",
      "classId": "public_lms_crm_079430",
      "title": "Chương 1: Tổng quan về Quản trị Quan hệ Khách hàng (CRM)",
      "description": "Tuần 1 • 15 giờ • CLO1, CLO2 • Khái niệm, vai trò, nền tảng mối quan hệ, sự hài lòng và 4 loại hình CRM",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "crm_m02",
      "classId": "public_lms_crm_079430",
      "title": "Chương 2: Giá trị của Khách hàng & Phân biệt Khách hàng theo Giá trị",
      "description": "Tuần 2 • 15 giờ • CLO1–CLO6 • Công thức CLV, phân tích RFM, phân tầng giá trị hiện tại – tiềm năng và Up-sell/Cross-sell",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "crm_m03",
      "classId": "public_lms_crm_079430",
      "title": "Chương 3: Hoạch định Chiến lược & Đo lường Hiệu quả trong CRM",
      "description": "Tuần 3 • 15 giờ • CLO1–CLO6 • Phát triển chiến lược CRM, chuỗi giá trị Payne & Frow, chỉ số NPS/CSAT/CES/Churn và quản trị thông tin",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "crm_m04",
      "classId": "public_lms_crm_079430",
      "title": "Chương 4: Quản trị Cơ sở Dữ liệu Khách hàng, Pháp lý & Đạo đức Dữ liệu",
      "description": "Tuần 4 • 15 giờ • CLO1–CLO6 • Kiến trúc CSDL khách hàng, Single Customer View, CDP, Nghị định 13/2023/NĐ-CP & GDPR",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "crm_m05",
      "classId": "public_lms_crm_079430",
      "title": "Chương 5: CRM cho Bán hàng (SFA), Marketing (MA), Dịch vụ & e-CRM",
      "description": "Tuần 5 • 15 giờ • CLO1–CLO6 • Tự động hóa bán hàng SFA, Marketing Automation, Service Automation, e-CRM và Social CRM/AI",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "crm_m06",
      "classId": "public_lms_crm_079430",
      "title": "Chương 6: Quản trị Xung đột, Văn hóa Dịch vụ & Duy trì Sự hài lòng Khách hàng",
      "description": "Tuần 6 • 15 giờ • CLO1–CLO6 • Tổ chức CSKH, Nghịch lý phục hồi dịch vụ, 9 nguyên tắc văn hóa dịch vụ & Bài tập RUB002 (20%)",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "crm_m07",
      "classId": "public_lms_crm_079430",
      "title": "Chương 7: Thực hành CRM — Mô hình IDIC, Chân dung Khách hàng (Persona) & Hành trình Khách hàng (CJM)",
      "description": "Tuần 7–12 • 60 giờ • CLO3–CLO6 • Thực hành IDIC, Buyer Persona, CJM Trước – Trong – Sau mua, CTA & Tiểu luận cuối kỳ (50%)",
      "sortOrder": 7,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i00_guide",
      "moduleId": "crm_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn lộ trình 12 tuần (150 giờ) & Quy chế đánh giá 30–20–50 (079430)",
      "summary": "Tổng quan học phần Quản trị quan hệ khách hàng (3 Tín chỉ • 6 Chương lý thuyết + 6 Tuần thực hành), 6 CLOs, 3 Rubric (RUB011, RUB002, RUB019b) và AI-1.",
      "contentText": "## Chào mừng bạn đến với khóa học Quản trị quan hệ khách hàng (079430)\n\nHọc phần **Quản trị quan hệ khách hàng** (*Customer Relationship Management — CRM*, Mã HP: **079430**) thuộc khối kiến thức **Cốt lõi ngành (bắt buộc)** với quy mô **3 Tín chỉ** (**150 giờ học tập**: 30 giờ lý thuyết + 30 giờ thực hành tại doanh nghiệp/cơ sở + 90 giờ tự học trong 12 tuần). Khóa học bám sát giáo trình **Trương Minh Chiến & Nguyễn Hoài Long (2023)**, **Alt & Reinhold (2021)**, **Gentsch (2019)** và **Newman & McDonald (2018)**, giúp sinh viên chuyển từ tư duy bán hàng giao dịch ngắn hạn sang **xây dựng, đo lường và tối ưu hóa giá trị vòng đời khách hàng (CLV)** trong kỷ nguyên số.\n\n> [!TIP]\n> **Cấu trúc gắn kết Lý thuyết (Tuần 1–6) với Thực hành Doanh nghiệp (Tuần 7–12)**\n> Trong 6 tuần đầu, bạn làm chủ 6 chương lý thuyết cốt lõi (từ CLV, RFM, hoạch định CRM, CSDL khách hàng, tự động hóa SFA/MA đến quản trị xung đột). Từ Tuần 7 đến Tuần 12 (tổng hợp trong **Chương 7**), bạn vận dụng trực tiếp **Mô hình IDIC**, **Buyer Persona** và **Customer Journey Map (CJM)** để khảo sát một doanh nghiệp thực tế.\n> Nguồn: Đề cương học phần 079430 & [OpenStax — Principles of Marketing](https://openstax.org/details/books/principles-marketing).\n\n### Cơ cấu đánh giá học phần (QU_QC98_30-20-50_TL/BTL)\n\n- **Quá trình / Làm việc nhóm (30% — RUB011):** 4 tiêu chí đánh giá thảo luận, bài tập Chương 1–6 và hoạt động thực hành (30% + 30% + 25% + 15%).\n- **Giữa kỳ / Bài tập Thực hành (20% — RUB002):** 5 tiêu chí đánh giá chuỗi 3 hoạt động thực hành Tuần 7–12 (IDIC & Persona 25%, CJM & CTA 20%, Thu thập dữ liệu & Xử lý xung đột 25%, Khách quan – Đạo đức 15%, Chủ động – Đúng hạn 15%).\n- **Cuối kỳ / Tiểu luận Nhóm (50% — RUB019b):** 5 tiêu chí tương ứng kết hợp Đề ôn tập tổng hợp 15 câu trên LMS.\n- **Điều kiện đạt môn:** Điểm tổng kết từ **4,0/10** trở lên; tham dự tối thiểu **80%** thời lượng học tập.\n\n> [!WARNING]\n> **Chính sách sử dụng AI (Mức AI-1) & Đạo đức quan sát thực tế (CLO5)**\n> Sinh viên được dùng AI ở mức **AI-1** để gợi ý bảng câu hỏi khảo sát, kiểm tra công thức CLV/RFM và rà soát trình bày; toàn bộ dữ liệu quan sát thực tế tại doanh nghiệp (kênh Online & Offline), sơ đồ hành trình khách hàng và trích dẫn nguồn phải trung thực 100%, tôn trọng quyền riêng tư của khách hàng và nhân viên doanh nghiệp.",
      "config": {},
      "estimatedMinutes": 15,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://openstax.org/details/books/principles-marketing",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i00_oer",
      "moduleId": "crm_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình Mở OER: OpenStax Principles of Marketing (CC-BY 4.0)",
      "summary": "Giáo trình mở chuẩn quốc tế của Đại học Rice (Hoa Kỳ) về giá trị khách hàng, hành vi người tiêu dùng, phân khúc và quản trị quan hệ khách hàng.",
      "contentText": "Đọc trực tiếp giáo trình mở tại [OpenStax — Principles of Marketing](https://openstax.org/details/books/principles-marketing).",
      "config": {},
      "estimatedMinutes": 15,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i01_art1",
      "moduleId": "crm_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Bản chất, Vai trò của CRM & Các Khái niệm Cốt lõi (Mối quan hệ, Sự hài lòng, Trung thành)",
      "summary": "Định nghĩa CRM theo góc độ chiến lược – quy trình – công nghệ, so sánh Marketing Giao dịch và Marketing Quan hệ, sự hài lòng (Expectancy–Disconfirmation) và thang trung thành.",
      "contentText": "## 1. CRM là gì? Ba góc nhìn cốt lõi về Quản trị Quan hệ Khách hàng\n\nMột sai lầm rất phổ biến là đánh đồng **CRM (Customer Relationship Management)** chỉ với một phần mềm lưu số điện thoại khách hàng. Theo các học giả kinh điển (Buttle, Payne & Frow; Trương Minh Chiến & Nguyễn Hoài Long, 2023), CRM là một **chiến lược kinh doanh tổng thể** tích hợp các quy trình nội bộ, văn hóa lấy khách hàng làm trung tâm và hạ tầng công nghệ dữ liệu nhằm **thu hút, giữ chân và phát triển lợi nhuận bền vững** từ các nhóm khách hàng mục tiêu.\n\nSự chuyển dịch từ **Marketing Giao dịch (Transactional Marketing)** sang **Marketing Quan hệ (Relationship Marketing)** diễn ra do chi phí tìm kiếm một khách hàng mới (*CAC*) ngày càng đắt đỏ (thường cao gấp **5 đến 7 lần** chi phí giữ chân một khách hàng hiện hữu). Nghiên cứu nổi tiếng của Bain & Company chỉ ra rằng **tăng tỷ lệ giữ chân khách hàng thêm 5% có thể giúp tăng lợi nhuận từ 25% đến 95%**.\n\n### 2. Các khái niệm nền tảng: Mối quan hệ, Sự hài lòng và Lòng trung thành\n\n1. **Mối quan hệ khách hàng (Customer Relationship):** Không chỉ là chuỗi các lần mua hàng lặp lại ngẫu nhiên, mà là sự gắn kết hai chiều dài hạn dựa trên **niềm tin (Trust)**, **sự cam kết (Commitment)** và **giá trị tương hỗ** giữa doanh nghiệp với khách hàng.\n2. **Sự hài lòng của khách hàng (Customer Satisfaction):** Theo **Mô hình Kỳ vọng – Xác nhận (Expectancy–Disconfirmation Model)** của Richard Oliver, sự hài lòng là kết quả so sánh giữa **Cảm nhận thực tế ($P$)** và **Kỳ vọng ban đầu ($E$)**:\n   - $P < E$: *Không hài lòng* (nguy cơ rời bỏ và truyền miệng tiêu cực cao).\n   - $P = E$: *Hài lòng cơ bản* (khách hàng vẫn dễ chuyển sang đối thủ nếu có giá tốt hơn).\n   - $P > E$: *Rất hài lòng / Vượt kỳ vọng (Customer Delight)* — nền tảng hình thành lòng trung thành.\n3. **Thang phát triển Lòng trung thành (Customer Loyalty Ladder):** Khách hàng tiến hóa qua 5 nấc thang: *Khách hàng tiềm năng (Prospect) → Người mua lần đầu (Buyer) → Khách hàng mua lặp lại (Client) → Người ủng hộ (Supporter) → Người truyền bá thương hiệu (Advocate)*.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Chuyển đổi từ bán hàng giao dịch sang CRM tại chuỗi nhà thuốc hiện đại**\n> Trước đây, một nhà thuốc truyền thống chỉ bán xong đơn thuốc rồi quên luôn khách hàng (Marketing Giao dịch). Các chuỗi nhà thuốc hiện đại tại Việt Nam áp dụng CRM: lưu lịch sử mua thuốc (khi khách đồng ý qua số điện thoại), tự động nhắc lịch uống thuốc hoặc tái khám đối với khách hàng bệnh mạn tính, tích điểm đổi quà và cung cấp dược sĩ tư vấn trực tuyến qua Zalo OA. Kết quả là tỷ lệ khách hàng quay lại mua định kỳ hàng tháng tăng gấp 2,8 lần và chi phí quảng cáo tìm khách mới giảm mạnh.\n\n> [!TIP]\n> **Hài lòng chưa chắc đã Trung thành — hãy đo cả Hành vi lẫn Thái độ**\n> Một khách hàng có thể chấm điểm hài lòng 4/5 nhưng vẫn bỏ sang đối thủ nếu thấy chương trình khuyến mãi rẻ hơn (trung thành giả tạo — *Spurious Loyalty*). **Lòng trung thành đích thực (True Loyalty)** đòi hỏi cả **tần suất mua lại cao** (hành vi) lẫn **sự gắn bó cảm xúc, sẵn sàng giới thiệu bạn bè** (thái độ).\n> Nguồn: [OpenStax — Principles of Marketing: Customer Value & Relationship Building](https://openstax.org/details/books/principles-marketing).\n\n> [!WARNING]\n> **Cạm bẫy \"Mua phần mềm CRM đắt tiền nhưng thiếu tư duy hướng khách hàng\"**\n> Hơn 50% dự án triển khai phần mềm CRM thất bại không phải do lỗi phần mềm mà do doanh nghiệp không chuẩn hóa quy trình phục vụ, nhân viên ngại nhập dữ liệu và lãnh đạo không thay đổi văn hóa quản trị.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i01_art2",
      "moduleId": "crm_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Bốn Loại hình CRM & Cơ sở Chiến lược Quản trị Quan hệ Khách hàng",
      "summary": "Phân biệt 4 loại hình CRM (Chiến lược, Vận hành, Phân tích, Cộng tác), các thuyết phát triển quan hệ (Trust–Commitment, Social Exchange) và nền tảng chiến lược CRM.",
      "contentText": "## 1. Bốn Loại hình CRM phổ biến trong Doanh nghiệp Hiện đại\n\nĐể triển khai CRM đúng mục tiêu, nhà quản trị cần phân biệt rõ **4 loại hình CRM** bổ trợ lẫn nhau (theo Francis Buttle):\n\n| Loại hình CRM | Trọng tâm cốt lõi | Ví dụ ứng dụng thực tế |\n| :--- | :--- | :--- |\n| **1. CRM Chiến lược (*Strategic CRM*)** | Xây dựng văn hóa kinh doanh lấy khách hàng làm trung tâm nhằm tạo và chuyển giao giá trị vượt trội hơn đối thủ | Thiết kế lại toàn bộ chính sách đổi trả, chương trình hội viên và KPI thưởng nhân viên theo mức độ hài lòng khách hàng |\n| **2. CRM Vận hành (*Operational CRM*)** | Tự động hóa các quy trình tiếp xúc khách hàng hàng ngày gồm Bán hàng (SFA), Marketing (MA) và Dịch vụ (Service) | Hệ thống quản lý phễu bán hàng, gửi email tự động theo hành vi, tổng đài quản lý phiếu khiếu nại (Ticketing) |\n| **3. CRM Phân tích (*Analytical CRM*)** | Khai thác dữ liệu khách hàng (Data Mining, BI, AI) để phân khúc, tính CLV, dự báo rời bỏ (Churn) và cá nhân hóa ưu đãi | Phân tích giỏ hàng để gợi ý sản phẩm mua kèm, mô hình dự đoán khách hàng sắp ngừng sử dụng dịch vụ |\n| **4. CRM Cộng tác (*Collaborative CRM*)** | Đồng bộ và chia sẻ thông tin khách hàng liền mạch giữa các phòng ban nội bộ và đối tác kênh phân phối | Nhân viên CSKH nhìn thấy ngay lịch sử mua hàng tại cửa hàng lẫn đơn hàng trên Website mà không buộc khách kể lại từ đầu |\n\n### 2. Các Lý thuyết Nền tảng Giải thích sự Phát triển Quan hệ Khách hàng\n\n- **Thuyết Trao đổi Xã hội (Social Exchange Theory):** Khách hàng chỉ duy trì mối quan hệ khi họ cảm thấy **tổng lợi ích nhận được** (sản phẩm tốt, sự tôn trọng, tiện lợi, cảm xúc tích cực) lớn hơn **tổng chi phí bỏ ra** (tiền bạc, thời gian chờ đợi, công sức tìm hiểu, rủi ro tâm lý).\n- **Thuyết Niềm tin – Cam kết (Trust–Commitment Theory — Morgan & Hunt, 1994):** Niềm tin (*Trust*: tin vào năng lực và sự trung thực của thương hiệu) và Sự cam kết (*Commitment*: mong muốn gắn bó lâu dài) là hai biến trung gian quan trọng nhất thúc đẩy hành vi hợp tác và ngăn chặn khách hàng rời bỏ sang đối thủ.\n- **Vòng đời Quan hệ Khách hàng (Customer Lifecycle):** Gồm 4 giai đoạn: *Thu hút (Acquisition) → Gắn kết & Chuyển đổi (Onboarding/Conversion) → Giữ chân & Phát triển giá trị (Retention & Expansion) → Tái kích hoạt / Giành lại (Win-back)*.\n\n### 3. Cơ sở của Chiến lược CRM Bền vững\n\nChiến lược CRM hiệu quả không đối xử **cào bằng** mọi khách hàng giống hệt nhau. Nó đứng trên 3 nguyên tắc nền tảng: *(1) Không phải mọi khách hàng đều có giá trị kinh tế như nhau → cần phân bổ nguồn lực chăm sóc ưu tiên đúng nhóm*, *(2) Dữ liệu khách hàng là tài sản chiến lược phải được chia sẻ đồng bộ giữa Marketing – Sales – Service*, và *(3) Giá trị phải được đồng sáng tạo hai chiều (Customer Co-creation)*.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Phối hợp 4 loại hình CRM tại một ngân hàng số Việt Nam**\n> Ngân hàng định hướng **CRM Chiến lược** lấy trải nghiệm không giấy tờ làm trọng tâm; triển khai **CRM Vận hành** qua chatbot và quy trình mở thẻ tự động trong 3 phút; dùng **CRM Phân tích** để phát hiện khách hàng có số dư giảm đột ngột (dấu hiệu sắp rời bỏ) và tự động kích hoạt ưu đãi hoàn tiền phù hợp; đồng thời dùng **CRM Cộng tác** đồng bộ dữ liệu giữa ứng dụng di động, tổng đài và nhân viên chi nhánh để khách hàng không bao giờ phải cung cấp lại hồ sơ hai lần.\n\n> [!TIP]\n> **Quy tắc \"Góc nhìn 360 độ về khách hàng\" (360-Degree Customer View)**\n> Hãy đánh giá mức độ trưởng thành CRM của một doanh nghiệp bằng một câu hỏi đơn giản: *Khi khách hàng gọi lên tổng đài, nhân viên có thấy ngay trong vòng 5 giây họ đã mua gì ở cửa hàng, vừa chat gì trên Fanpage và từng khiếu nại vấn đề gì hay không?*\n> Nguồn: [HubSpot Academy — CRM Strategy & Customer Lifecycle](https://academy.hubspot.com/).\n\n> [!WARNING]\n> **Tránh \"Định kiến nội bộ chia cắt\" (Data Silos)**\n> Khi phòng Marketing giữ riêng danh sách chạy quảng cáo, phòng Kinh doanh lưu khách hàng trong file Excel cá nhân và phòng CSKH dùng một phần mềm khác không kết nối, doanh nghiệp sẽ rơi vào cảnh gửi quảng cáo giảm giá cho chính khách hàng đang bực tức chờ giải quyết khiếu nại.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=NwPgXbG-nug",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i01_vid1",
      "moduleId": "crm_m01",
      "itemType": "VIDEO",
      "title": "Video 1.1: What is CRM (Customer Relationship Management)? (Salesforce)",
      "summary": "Tổng quan sinh động về khái niệm CRM, cách doanh nghiệp hợp nhất dữ liệu khách hàng và tạo trải nghiệm xuyên suốt giữa Marketing, Bán hàng và Dịch vụ.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i01_fc",
      "moduleId": "crm_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Nền tảng & 4 Loại hình CRM (6 thẻ)",
      "summary": "Ôn nhanh Marketing Quan hệ, Mô hình Kỳ vọng – Xác nhận, 4 loại hình CRM, Trust–Commitment và Data Silos.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "crm_fc1_1",
            "front": "CRM Chiến lược (Strategic CRM)",
            "back": "Xây dựng văn hóa doanh nghiệp lấy khách hàng làm trung tâm nhằm kiến tạo và chuyển giao giá trị vượt trội hơn đối thủ."
          },
          {
            "id": "crm_fc1_2",
            "front": "CRM Vận hành (Operational CRM)",
            "back": "Tự động hóa các quy trình tương tác hàng ngày với khách hàng gồm Bán hàng (SFA), Marketing (MA) và Chăm sóc khách hàng."
          },
          {
            "id": "crm_fc1_3",
            "front": "CRM Phân tích (Analytical CRM)",
            "back": "Khai thác dữ liệu khách hàng (BI, Data Mining, AI) để phân khúc, tính CLV, dự báo rời bỏ (Churn) và cá nhân hóa đề xuất."
          },
          {
            "id": "crm_fc1_4",
            "front": "CRM Cộng tác (Collaborative CRM)",
            "back": "Chia sẻ và đồng bộ thông tin khách hàng xuyên suốt giữa các bộ phận nội bộ (Marketing, Sales, Service) và đối tác kênh."
          },
          {
            "id": "crm_fc1_5",
            "front": "Mô hình Kỳ vọng – Xác nhận (Expectancy–Disconfirmation)",
            "back": "Sự hài lòng được quyết định bởi chênh lệch giữa cảm nhận thực tế (P) và kỳ vọng ban đầu (E); P > E tạo ra sự hài lòng vượt kỳ vọng."
          },
          {
            "id": "crm_fc1_6",
            "front": "Ốc đảo dữ liệu (Data Silos)",
            "back": "Tình trạng các phòng ban lưu giữ dữ liệu khách hàng rời rạc, không kết nối với nhau, gây trải nghiệm đứt gãy cho khách hàng."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i01_quiz",
      "moduleId": "crm_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 1: Tổng quan về CRM (6 câu • 10 phút)",
      "summary": "Kiểm tra hiểu biết về bản chất CRM, 4 loại hình CRM, sự hài lòng và lòng trung thành khách hàng (CLO1, CLO2).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "crm_q01_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1",
            "content": "Loại hình CRM nào tập trung vào việc khai thác dữ liệu khách hàng bằng công cụ phân tích, BI hoặc AI để tính giá trị vòng đời (CLV) và dự báo nguy cơ rời bỏ?",
            "options": [
              {
                "id": "a",
                "text": "CRM Phân tích (Analytical CRM)"
              },
              {
                "id": "b",
                "text": "CRM Vận hành (Operational CRM)"
              },
              {
                "id": "c",
                "text": "CRM Cộng tác (Collaborative CRM)"
              },
              {
                "id": "d",
                "text": "Marketing giao dịch truyền thống"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Analytical CRM phân tích dữ liệu lịch sử và hành vi để tạo ra tri thức khách hàng (insights) phục vụ phân khúc và dự báo."
          },
          {
            "id": "crm_q01_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1",
            "content": "Theo Thuyết Niềm tin – Cam kết (Morgan & Hunt, 1994), hai yếu tố trung gian cốt lõi nhất giúp duy trì mối quan hệ dài hạn giữa doanh nghiệp và khách hàng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Niềm tin (Trust) và Sự cam kết (Commitment)"
              },
              {
                "id": "b",
                "text": "Giảm giá sâu liên tục và quảng cáo ngoài trời"
              },
              {
                "id": "c",
                "text": "Số lượng cửa hàng và diện tích kho bãi"
              },
              {
                "id": "d",
                "text": "Tần suất gọi điện thoại làm phiền khách hàng mỗi ngày"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Niềm tin vào uy tín/năng lực và sự cam kết gắn bó lâu dài là hai nền tảng tâm lý giữ chân khách hàng bền vững."
          },
          {
            "id": "crm_q01_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1",
            "content": "Theo mô hình Kỳ vọng – Xác nhận (Expectancy–Disconfirmation), vì sao quảng cáo phóng đại quá mức chất lượng sản phẩm lại gây hại cho sự hài lòng của khách hàng?",
            "options": [
              {
                "id": "a",
                "text": "Vì đẩy kỳ vọng ban đầu (E) lên quá cao so với trải nghiệm thực tế (P), dẫn tới P < E và khiến khách hàng thất vọng, rời bỏ"
              },
              {
                "id": "b",
                "text": "Vì khách hàng không bao giờ có kỳ vọng trước khi mua hàng"
              },
              {
                "id": "c",
                "text": "Vì đẩy cảm nhận thực tế (P) tự động tăng lên bằng mọi giá"
              },
              {
                "id": "d",
                "text": "Vì quảng cáo không ảnh hưởng gì tới kỳ vọng khách hàng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quảng cáo thổi phồng làm khoảng cách giữa kỳ vọng (E) và cảm nhận thực tế (P) bị âm, phá hủy niềm tin ngay từ lần mua đầu tiên."
          },
          {
            "id": "crm_q01_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1",
            "content": "Vì sao chiến lược CRM hiện đại không đối xử cào bằng tất cả mọi khách hàng giống hệt nhau?",
            "options": [
              {
                "id": "a",
                "text": "Vì các nhóm khách hàng có mức đóng góp lợi nhuận và tiềm năng khác nhau; phân bổ nguồn lực hợp lý giúp tối ưu lợi nhuận và trải nghiệm"
              },
              {
                "id": "b",
                "text": "Vì doanh nghiệp chỉ cần phục vụ 1 khách hàng duy nhất"
              },
              {
                "id": "c",
                "text": "Vì pháp luật cấm doanh nghiệp chăm sóc khách hàng mới"
              },
              {
                "id": "d",
                "text": "Vì chi phí tìm khách hàng mới luôn rẻ hơn chi phí giữ khách cũ 10 lần"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "CRM phân bổ nguồn lực chăm sóc theo giá trị hiện tại và tiềm năng của từng phân khúc thay vì dàn trải thiếu hiệu quả."
          },
          {
            "id": "crm_q01_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1",
            "content": "Một khách hàng vừa gọi lên tổng đài khiếu nại giao hàng lỗi, nhưng chỉ 2 giờ sau hệ thống Marketing vẫn tự động gửi email mời họ mua chính sản phẩm đó vì hai bộ phận không chia sẻ dữ liệu. Doanh nghiệp đang yếu ở loại hình CRM nào?",
            "options": [
              {
                "id": "a",
                "text": "CRM Cộng tác (Collaborative CRM) — thiếu đồng bộ dữ liệu xuyên phòng ban (Data Silos)"
              },
              {
                "id": "b",
                "text": "Thiếu ngân sách chạy quảng cáo truyền hình"
              },
              {
                "id": "c",
                "text": "Thiếu màu sắc nhận diện thương hiệu trên bao bì"
              },
              {
                "id": "d",
                "text": "Quá thừa nhân viên trực tổng đài"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Data Silos khiến các bộ phận vận hành tách rời nhau; cần triển khai Collaborative CRM để tạo góc nhìn 360 độ thống nhất về khách hàng."
          },
          {
            "id": "crm_q01_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1",
            "content": "Một chuỗi quán cà phê ghi nhận khách hàng A mua mỗi tuần 3 lần suốt 1 năm nhưng lập tức chuyển sang quán đối diện ngay khi quán đối diện giảm giá 5.000đ. Trạng thái trung thành của khách hàng A thuộc dạng nào?",
            "options": [
              {
                "id": "a",
                "text": "Trung thành giả tạo / theo thói quen (Spurious Loyalty) — mua lặp lại cao nhưng thiếu sự gắn bó cảm xúc và giá trị khác biệt"
              },
              {
                "id": "b",
                "text": "Người truyền bá thương hiệu đích thực (True Advocate)"
              },
              {
                "id": "c",
                "text": "Khách hàng chưa từng mua hàng lần nào (Prospect)"
              },
              {
                "id": "d",
                "text": "Khách hàng có mức độ cam kết cảm xúc cao nhất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Spurious Loyalty xảy ra khi hành vi mua lặp lại chỉ do tiện đường hoặc giá rẻ, dễ dàng bị phá vỡ khi đối thủ tung khuyến mãi."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i02_art1",
      "moduleId": "crm_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Giá trị của Khách hàng — Phân tích CLV (Customer Lifetime Value) & Quy luật Pareto",
      "summary": "Khái niệm giá trị khách hàng theo hai góc nhìn, công thức tính Giá trị vòng đời khách hàng (CLV) có chiết khấu và tỷ lệ CLV/CAC chuẩn kinh doanh.",
      "contentText": "## 1. Hai Góc nhìn về \"Giá trị Khách hàng\" trong CRM\n\nThuật ngữ **giá trị khách hàng** luôn mang hai chiều song hành:\n- **Giá trị dành cho khách hàng (*Customer-Perceived Value*):** Tổng lợi ích (sản phẩm, dịch vụ, hình ảnh, cảm xúc) trừ đi tổng chi phí (tiền, thời gian, công sức) mà khách hàng cảm nhận khi mua từ doanh nghiệp.\n- **Giá trị của khách hàng đối với doanh nghiệp (*Customer Lifetime Value — CLV / LTV*):** Tổng giá trị hiện tại ròng của toàn bộ dòng lợi nhuận mà một khách hàng (hoặc một phân khúc khách hàng) mang lại cho doanh nghiệp trong suốt vòng đời gắn bó.\n\nTheo **Quy luật Pareto (80/20)** trong kinh doanh, khoảng **20% khách hàng giá trị nhất thường tạo ra tới 70–80% tổng lợi nhuận** của doanh nghiệp, trong khi 20–30% khách hàng ở nhóm đáy đôi khi tạo ra **lợi nhuận âm** (mua ít nhưng tốn rất nhiều chi phí chăm sóc, đổi trả hoặc chỉ săn hàng khuyến mãi lỗ vốn).\n\n### 2. Công thức Tính Giá trị Vòng đời Khách hàng (CLV — KaTeX)\n\n1. **Công thức CLV giản đơn (dùng nhanh cho doanh nghiệp SME/bán lẻ):**\n$$CLV = (\\text{Giá trị đơn hàng TB} \\times \\text{Tần suất mua/năm} \\times \\text{Biên lợi nhuận gộp} \\times \\text{Số năm gắn bó}) - CAC$$\n2. **Công thức CLV theo tỷ lệ giữ chân $r$ và suất chiết khấu $d$ (chuẩn học thuật vô hạn):**\n$$CLV = m \\cdot \\frac{r}{1 + d - r} - CAC$$\ntrong đó $m$ là biên lợi nhuận ròng trung bình mỗi năm từ 1 khách hàng, $r$ là tỷ lệ giữ chân khách hàng hằng năm (*Retention Rate*, $0 < r < 1$), $d$ là suất chiết khấu chi phí vốn, và $CAC$ là chi phí thu hút 1 khách hàng mới.\n\n### 3. Chỉ số Vàng đo lường Sức khỏe Mô hình Kinh doanh: Tỷ số $CLV / CAC$\n\n- **$CLV / CAC < 1$:** Doanh nghiệp đang **lỗ trên từng khách hàng mới** — càng mở rộng quy mô càng nhanh cạn vốn.\n- **$CLV / CAC \\approx 3 : 1$:** Ngưỡng **lành mạnh chuẩn quốc tế** — mô hình kinh doanh bền vững và có dư địa tái đầu tư.\n- **$CLV / CAC > 5 : 1$:** Có thể doanh nghiệp đang đầu tư quá dè dặt cho Marketing/Tăng trưởng và bỏ lỡ thị phần vào tay đối thủ.\n\n> [!EXAMPLE]\n> **Ví dụ tính toán CLV có lời giải: Đánh giá khách hàng hội viên phòng tập thể hình**\n> Một chuỗi phòng tập thu biên lợi nhuận ròng mỗi năm trên 1 hội viên là $m = 4$ triệu đồng, tỷ lệ giữ chân hằng năm $r = 80\\%$ ($0{,}8$), suất chiết khấu $d = 10\\%$ ($0{,}1$) và chi phí thu hút 1 hội viên mới $CAC = 2{,}5$ triệu đồng.\n> - **Tính CLV hiện tại:**\n> $$CLV = 4 \\times \\frac{0{,}8}{1 + 0{,}1 - 0{,}8} - 2{,}5 = 4 \\times \\frac{0{,}8}{0{,}3} - 2{,}5 = 10{,}67 - 2{,}5 = 8{,}17 \\text{ triệu đồng}$$\n> - **Tỷ số $CLV / CAC$:** $\\frac{10{,}67}{2{,}5} \\approx 4{,}27 : 1$ (rất lành mạnh).\n> - **Tác động của CRM:** Nếu nhờ cải thiện trải nghiệm chăm sóc hội viên mà tỷ lệ giữ chân tăng nhẹ từ $80\\%$ lên $85\\%$, giá trị dòng tiền gộp nhảy vọt lên $4 \\times \\frac{0{,}85}{0{,}25} = 13{,}6$ triệu đồng (+27,5% giá trị!).\n\n> [!TIP]\n> **Bốn đòn bẩy trực tiếp để tăng CLV**\n> Nhìn vào công thức CLV, doanh nghiệp có đúng 4 đòn bẩy chiến lược: *(1) Tăng giá trị đơn hàng trung bình (AOV) qua Up-sell/Cross-sell*, *(2) Tăng tần suất mua lại*, *(3) Tăng tỷ lệ giữ chân $r$ (giảm Churn)* và *(4) Tối ưu chi phí tìm khách mới $CAC$ qua giới thiệu truyền miệng (Referral)*.\n> Nguồn: [OpenStax — Principles of Marketing: Customer Lifetime Value](https://openstax.org/details/books/principles-marketing).\n\n> [!WARNING]\n> **Nhầm lẫn \"Doanh thu\" với \"Biên lợi nhuận\" khi tính CLV**\n> Nếu bạn lấy thẳng tổng doanh thu (thay vì biên lợi nhuận gộp/ròng) để tính CLV, bạn sẽ đánh giá quá cao giá trị khách hàng và sẵn sàng chi $CAC$ quá đắt dẫn tới thua lỗ dòng tiền thực tế.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i02_art2",
      "moduleId": "crm_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Phân biệt Khách hàng theo Giá trị (RFM & Ma trận Hiện tại – Tiềm năng) & Khai thác Giá trị Tiềm năng",
      "summary": "Phân loại khách hàng bằng mô hình RFM (Recency – Frequency – Monetary), Ma trận 4 nhóm giá trị (MVC, MGC, BZs, Migrators) và chiến lược Up-selling, Cross-selling, Referral.",
      "contentText": "## 1. Phân loại Khách hàng bằng Mô hình RFM\n\n**RFM** là kỹ thuật phân khúc hành vi kinh điển, cực kỳ hiệu quả cho bán lẻ, thương mại điện tử và dịch vụ số, chấm điểm từng khách hàng (thang 1–5) theo 3 chỉ số:\n- **R (Recency — Độ mới gần đây):** Lần mua hàng gần nhất cách đây bao lâu? *(Khách mới mua tuần trước có khả năng mua lại cao hơn nhiều so với khách 1 năm chưa quay lại).*\n- **F (Frequency — Tần suất mua):** Khách hàng mua bao nhiêu lần trong 12 tháng qua?\n- **M (Monetary — Giá trị chi tiêu):** Tổng số tiền khách hàng đã chi tiêu là bao nhiêu?\n\nKết hợp điểm R–F–M giúp chia khách hàng thành các nhóm hành động ngay: **Champions (5–5–5)** (ưu đãi VIP & mời giới thiệu bạn bè), **Loyal Customers** (bán chéo sản phẩm mới), **At Risk (R thấp nhưng F, M từng cao)** (chiến dịch tái kích hoạt Win-back khẩn cấp), và **Hibernating** (tối ưu chi phí chăm sóc tự động).\n\n### 2. Phân biệt Khách hàng theo Giá trị Hiện tại & Giá trị Tiềm năng (Peppers & Rogers — CLO2)\n\nKhông chỉ nhìn vào quá khứ (RFM), nhà quản trị CRM chiến lược phân loại danh mục khách hàng trên **Ma trận 2 chiều: Giá trị Hiện tại (Actual Value) × Giá trị Tiềm năng Tăng trưởng (Potential Value)**:\n\n| Nhóm khách hàng | Giá trị Hiện tại | Giá trị Tiềm năng | Chiến lược CRM chuẩn mực |\n| :--- | :---: | :---: | :--- |\n| **1. Khách hàng Giá trị nhất (*MVC — Most Valuable Customers*)** | Cao | Cao / Ổn định | **Giữ chân tuyệt đối (Retain):** Đặc quyền VIP, quản lý tài khoản riêng (Key Account), lắng nghe phản hồi sớm |\n| **2. Khách hàng Tiềm năng Tăng trưởng nhất (*MGC — Most Growable Customers*)** | Trung bình / Thấp | **Rất cao** | **Phát triển (Grow):** Đẩy mạnh **Up-sell** (nâng hạng gói), **Cross-sell** (bán chéo) để tăng Thị phần ví tiền (*Share of Wallet*) |\n| **3. Khách hàng Di chuyển (*Migrators*)** | Trung bình | Trung bình | **Nuôi dưỡng tự động:** Chăm sóc bằng hệ thống tự động hóa (Email/Zalo OA) để dịch chuyển dần lên nhóm MGC/MVC |\n| **4. Khách hàng Dưới ngưỡng sinh lời (*BZs — Below-Zeros*)** | Âm / Rất thấp | Rất thấp | **Tối ưu chi phí hoặc Chuyển hướng:** Chuyển sang kênh tự phục vụ chi phí thấp (Self-service/Chatbot), không trợ giá lỗ kéo dài |\n\n### 3. Bốn Chiến lược Khai thác Giá trị Tiềm năng của Khách hàng\n\n1. **Bán gia tăng (Up-selling):** Khuyến khích khách hàng nâng cấp lên phiên bản cao cấp hơn hoặc gói dịch vụ dài hạn hơn (ví dụ: nâng từ gói phần mềm cơ bản lên gói doanh nghiệp).\n2. **Bán chéo (Cross-selling):** Gợi ý các sản phẩm/dịch vụ bổ trợ tự nhiên cho món hàng khách vừa mua (ví dụ: mua laptop gợi ý gói bảo hành mở rộng, túi chống sốc và chuột không dây).\n3. **Tăng Thị phần ví tiền (Share of Wallet — SOW):** Chiếm tỷ trọng chi tiêu lớn hơn trong tổng ngân sách mà khách hàng dành cho ngành hàng đó.\n4. **Khai thác Giá trị Lan tỏa (CRV — Customer Referral Value):** Khuyến khích khách hàng hài lòng giới thiệu bạn bè, viết đánh giá thật (UGC) để giảm chi phí $CAC$.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Tăng 24% doanh thu nhờ phân khúc RFM & Chiến lược MGC tại thương hiệu mỹ phẩm**\n> Một thương hiệu mỹ phẩm trực tuyến phân tích 50.000 khách hàng theo RFM và phát hiện hai cơ hội vàng: (1) nhóm **At Risk** (1.800 khách hàng từng mua > 5 triệu đồng nhưng 4 tháng chưa quay lại) được gửi tin nhắn Zalo OA kèm voucher cá nhân hóa theo đúng dòng dưỡng da cũ — tỷ lệ quay lại đạt 31%; (2) nhóm **MGC** (khách hàng mới mua duy nhất sữa rửa mặt) được chạy chuỗi Cross-sell giới thiệu kem chống nắng cùng dòng — giúp tăng giá trị đơn hàng trung bình thêm 24%.\n\n> [!TIP]\n> **Coi trọng \"Khách hàng MGC\" không kém \"Khách hàng MVC\"**\n> MVC là \"gà đẻ trứng vàng\" hiện tại nhưng dư địa tăng trưởng thường đã gần bão hòa; chính nhóm **MGC (Most Growable Customers)** — những khách hàng hiện mới chi một phần nhỏ ngân sách tại bạn nhưng có nhu cầu lớn — mới là động cơ tăng trưởng doanh thu lớn nhất trong 2–3 năm tới.\n> Nguồn: [Principles of Marketing — UMN Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/principles-of-marketing).\n\n> [!WARNING]\n> **Cẩn trọng khi xử lý nhóm khách hàng \"Dưới ngưỡng sinh lời\" (Below-Zeros)**\n> Tuyệt đối không đối xử thô lỗ hay \"đuổi\" khách hàng BZs vì họ vẫn có thể tạo hiệu ứng truyền miệng tiêu cực lớn trên mạng xã hội. Thay vào đó, hãy phục vụ họ lịch sự qua kênh tự phục vụ tự động (FAQ, Chatbot, đặt hàng online) để hạ chi phí phục vụ xuống mức sinh lời.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=x0L75CV5eSI",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i02_vid1",
      "moduleId": "crm_m02",
      "itemType": "VIDEO",
      "title": "Video 2.1: What is Customer Lifetime Value (CLV)? (Data Science Dojo)",
      "summary": "Giải thích trực quan khái niệm CLV, cách tính giá trị vòng đời khách hàng và ứng dụng trong phân bổ ngân sách marketing.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 6,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i02_fc",
      "moduleId": "crm_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: CLV, RFM & Phân tầng Giá trị (6 thẻ)",
      "summary": "Ôn tập công thức CLV, tỷ số CLV/CAC, mô hình RFM, MVC/MGC/BZs và Up-sell vs. Cross-sell.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "crm_fc2_1",
            "front": "Giá trị Vòng đời Khách hàng (CLV)",
            "back": "Tổng giá trị hiện tại ròng của dòng lợi nhuận mà khách hàng mang lại trong suốt thời gian gắn bó trừ chi phí thu hút CAC."
          },
          {
            "id": "crm_fc2_2",
            "front": "Ngưỡng tỷ số CLV / CAC lành mạnh",
            "back": "Tỷ số CLV / CAC tối thiểu quanh mức 3:1 chứng tỏ mô hình kinh doanh sinh lời bền vững."
          },
          {
            "id": "crm_fc2_3",
            "front": "Mô hình phân khúc RFM",
            "back": "Recency (Độ mới gần nhất) – Frequency (Tần suất mua) – Monetary (Tổng giá trị chi tiêu)."
          },
          {
            "id": "crm_fc2_4",
            "front": "MVC vs. MGC trong quản trị danh mục khách hàng",
            "back": "MVC (Most Valuable): giá trị hiện tại cao nhất, ưu tiên giữ chân; MGC (Most Growable): tiềm năng tăng trưởng cao nhất, ưu tiên Up-sell/Cross-sell."
          },
          {
            "id": "crm_fc2_5",
            "front": "Thị phần ví tiền (Share of Wallet — SOW)",
            "back": "Tỷ lệ phần trăm chi tiêu mà khách hàng dành cho thương hiệu của bạn trên tổng ngân sách họ chi cho ngành hàng đó."
          },
          {
            "id": "crm_fc2_6",
            "front": "Up-selling vs. Cross-selling",
            "back": "Up-selling: nâng cấp lên phiên bản/gói cao hơn; Cross-selling: bán thêm sản phẩm/dịch vụ bổ trợ đi kèm."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i02_quiz",
      "moduleId": "crm_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 2: Giá trị Khách hàng & Phân khúc RFM (6 câu • 10 phút)",
      "summary": "Kiểm tra kỹ năng tính CLV, phân tích RFM và hoạch định chiến lược theo nhóm giá trị (CLO1, CLO2, CLO3).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "crm_q02_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2",
            "content": "Ba chữ cái R – F – M trong mô hình phân khúc hành vi khách hàng RFM lần lượt đại diện cho các chỉ số nào?",
            "options": [
              {
                "id": "a",
                "text": "Recency (Độ mới gần đây) – Frequency (Tần suất mua) – Monetary (Giá trị chi tiêu)"
              },
              {
                "id": "b",
                "text": "Reach (Độ phủ) – Funnel (Phễu) – Media (Truyền thông)"
              },
              {
                "id": "c",
                "text": "Risk (Rủi ro) – Finance (Tài chính) – Management (Quản trị)"
              },
              {
                "id": "d",
                "text": "Return (Hoàn trả) – Feedback (Phản hồi) – Margin (Biên lãi)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "RFM chấm điểm khách hàng dựa trên thời điểm mua gần nhất (R), số lần mua (F) và tổng số tiền chi tiêu (M)."
          },
          {
            "id": "crm_q02_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2",
            "content": "Trong ma trận phân loại khách hàng theo giá trị hiện tại và tiềm năng, nhóm MGC (Most Growable Customers) có đặc điểm gì?",
            "options": [
              {
                "id": "a",
                "text": "Giá trị hiện tại chưa cao nhưng có giá trị tiềm năng tăng trưởng rất lớn"
              },
              {
                "id": "b",
                "text": "Giá trị hiện tại âm và không có tiềm năng tăng trưởng"
              },
              {
                "id": "c",
                "text": "Đã ngừng sử dụng sản phẩm vĩnh viễn và không thể liên lạc"
              },
              {
                "id": "d",
                "text": "Là các nhà cung cấp nguyên vật liệu đầu vào của công ty"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "MGC là nhóm khách hàng có dư địa mở rộng Thị phần ví tiền (Share of Wallet) lớn nhất thông qua Up-selling và Cross-selling."
          },
          {
            "id": "crm_q02_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2",
            "content": "Sự khác biệt giữa chiến lược Up-selling và Cross-selling trong khai thác giá trị tiềm năng khách hàng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Up-selling thuyết phục khách nâng cấp lên phiên bản/gói cao hơn, còn Cross-selling gợi ý mua thêm sản phẩm/dịch vụ bổ trợ đi kèm"
              },
              {
                "id": "b",
                "text": "Up-selling chỉ bán cho khách hàng mới, còn Cross-selling chỉ bán cho nhân viên nội bộ"
              },
              {
                "id": "c",
                "text": "Cross-selling là giảm giá 50% toàn bộ sản phẩm tồn kho"
              },
              {
                "id": "d",
                "text": "Hai khái niệm này hoàn toàn giống hệt nhau"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ví dụ: chọn cỡ ly lớn hơn là Up-selling, còn mua thêm bánh ngọt ăn kèm với ly cà phê là Cross-selling."
          },
          {
            "id": "crm_q02_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2",
            "content": "Cách ứng xử chuyên nghiệp và tối ưu chi phí nhất đối với nhóm khách hàng dưới ngưỡng sinh lời (Below-Zeros — BZs) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chuyển hướng phục vụ sang các kênh tự phục vụ chi phí thấp (Self-service, Chatbot, đặt hàng trực tuyến) thay vì cắt đứt thô lỗ hay trợ giá lỗ kéo dài"
              },
              {
                "id": "b",
                "text": "Bố trí nhân viên chăm sóc riêng 1-1 và tặng quà VIP đắt tiền nhất cho nhóm này"
              },
              {
                "id": "c",
                "text": "Công khai danh sách khách hàng mua ít lên mạng xã hội"
              },
              {
                "id": "d",
                "text": "Từ chối bán hàng một cách gay gắt ngay tại quầy lễ tân"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tự động hóa kênh phục vụ giúp giảm chi phí phục vụ (Cost-to-Serve) để biến nhóm BZs về điểm hòa vốn mà vẫn giữ hình ảnh thương hiệu văn minh."
          },
          {
            "id": "crm_q02_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2",
            "content": "Một dịch vụ phần mềm SaaS có biên lợi nhuận ròng mỗi năm từ 1 khách hàng m = 3 triệu đồng, tỷ lệ giữ chân r = 75% (0,75), suất chiết khấu d = 15% (0,15) và CAC = 1,5 triệu đồng. Giá trị vòng đời CLV ròng của 1 khách hàng là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "4,125 triệu đồng"
              },
              {
                "id": "b",
                "text": "5,625 triệu đồng"
              },
              {
                "id": "c",
                "text": "1,500 triệu đồng"
              },
              {
                "id": "d",
                "text": "7,500 triệu đồng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "CLV = 3 × (0,75 / (1 + 0,15 - 0,75)) - 1,5 = 3 × (0,75 / 0,40) - 1,5 = 5,625 - 1,5 = 4,125 triệu đồng."
          },
          {
            "id": "crm_q02_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2",
            "content": "Trong bảng phân tích RFM của một sàn TMĐT, nhóm khách hàng X có điểm R = 1 (đã 8 tháng chưa quay lại) nhưng F = 5 và M = 5 (trước đây mua rất thường xuyên và chi tiêu lớn). Hành động CRM ưu tiên nhất cho nhóm X là gì?",
            "options": [
              {
                "id": "a",
                "text": "Kích hoạt ngay chiến dịch Giành lại khách hàng (Win-back): khảo sát lý do ngưng mua và gửi ưu đãi cá nhân hóa theo danh mục yêu thích cũ"
              },
              {
                "id": "b",
                "text": "Xóa vĩnh viễn dữ liệu nhóm X khỏi hệ thống vì họ không còn mua nữa"
              },
              {
                "id": "c",
                "text": "Xếp nhóm X vào nhóm khách hàng tiềm năng chưa từng mua bao giờ"
              },
              {
                "id": "d",
                "text": "Tăng giá bán riêng cho nhóm X lên 20%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khách hàng có F và M cao nhưng R tụt thấp là nhóm \"At Risk\" có giá trị rất lớn; cần can thiệp Win-back kịp thời trước khi họ rời bỏ vĩnh viễn."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i03_art1",
      "moduleId": "crm_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Phát triển Chiến lược CRM & Chuỗi Giá trị 5 Quy trình của Payne & Frow",
      "summary": "Khung hoạch định chiến lược CRM 5 quy trình (Payne & Frow), liên kết chiến lược kinh doanh – chiến lược khách hàng và lộ trình xây dựng kế hoạch triển khai chi tiết.",
      "contentText": "## 1. Hoạch định Chiến lược CRM theo Khung 5 Quy trình của Payne & Frow\n\nĐể CRM không trở thành một dự án công nghệ rời rạc, Adrian Payne và Pennie Frow (2005) xây dựng **Khung Chiến lược CRM 5 Quy trình Liên chức năng** được công nhận rộng rãi trên toàn cầu:\n\n1. **Quy trình Phát triển Chiến lược (Strategy Development):** Phối hợp giữa *Chiến lược kinh doanh* (tầm nhìn, lợi thế cạnh tranh) và *Chiến lược khách hàng* (phân khúc trọng tâm, định vị giá trị theo từng cấp độ khách hàng).\n2. **Quy trình Đồng sáng tạo Giá trị (Value Creation):** Xác định rõ *Khách hàng nhận được giá trị gì từ doanh nghiệp* và *Doanh nghiệp thu được giá trị kinh tế gì (CLV) từ khách hàng* để tối ưu hóa lợi ích hai chiều.\n3. **Quy trình Tích hợp Đa kênh (Multichannel / Omnichannel Integration):** Bảo đảm trải nghiệm liền mạch giữa tất cả các điểm chạm: cửa hàng vật lý, đội ngũ bán hàng, website, ứng dụng di động, mạng xã hội, tổng đài và email.\n4. **Quy trình Quản trị Thông tin (Information Management):** Thu thập, làm sạch, hợp nhất và phân tích dữ liệu khách hàng từ mọi điểm chạm vào kho dữ liệu tập trung để chuyển hóa thành quyết định hành động.\n5. **Quy trình Đánh giá Hiệu suất (Performance Assessment):** Theo dõi liên tục bộ chỉ số tài chính và trải nghiệm khách hàng để đảm bảo CRM đạt mục tiêu chiến lược và tạo ROI rõ ràng.\n\n### 2. Xây dựng Kế hoạch Triển khai CRM Chi tiết (5 Giai đoạn)\n\nTriển khai CRM ở doanh nghiệp Việt Nam nên đi theo lộ trình cuốn chiếu **5 bước** thay vì \"ôm đồm tất cả trong một lần\":\n- **Giai đoạn 1 — Khảo sát & Đánh giá mức độ sẵn sàng (Readiness Audit):** Đánh giá quy trình hiện tại, chất lượng dữ liệu, sự cam kết của ban lãnh đạo và năng lực nhân sự.\n- **Giai đoạn 2 — Xác định Mục tiêu SMART & Lập Hồ sơ Kinh doanh (Business Case):** Đặt mục tiêu định lượng rõ ràng (ví dụ: *tăng tỷ lệ giữ chân khách hàng thêm 8% và giảm thời gian phản hồi khiếu nại xuống dưới 2 giờ trong 6 tháng*).\n- **Giai đoạn 3 — Chuẩn hóa Quy trình & Lựa chọn Giải pháp Công nghệ:** Thiết kế quy trình trước rồi mới chọn phần mềm phù hợp quy mô (HubSpot, Salesforce, Zoho CRM, Base, Getfly...).\n- **Giai đoạn 4 — Triển khai Thí điểm (Pilot) & Quản trị Thay đổi (Change Management):** Chạy thử ở 1 chi nhánh hoặc 1 nhóm kinh doanh, đào tạo kỹ năng sử dụng và lắng nghe góp ý để tinh chỉnh trước khi nhân rộng.\n- **Giai đoạn 5 — Vận hành Chính thức & Cải tiến Liên tục:** Gắn việc cập nhật dữ liệu CRM vào quy trình thưởng – đánh giá hiệu suất hằng tháng của nhân viên.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Thành công nhờ triển khai thí điểm (Pilot) CRM tại doanh nghiệp B2B**\n> Một công ty phân phối thiết bị điện công nghiệp tại TP.HCM muốn số hóa quy trình quản lý 1.200 đại lý. Thay vì ép toàn bộ 80 nhân viên kinh doanh chuyển sang phần mềm mới trong 1 tuần, Giám đốc chọn thí điểm với **10 nhân viên nhóm khu vực miền Đông** trong 6 tuần, tinh gọn biểu mẫu nhập liệu từ 18 trường xuống còn 6 trường thiết yếu trên điện thoại di động. Khi nhóm thí điểm chốt đơn nhanh hơn 22% nhờ hệ thống nhắc lịch chăm sóc tự động, 70 nhân viên còn lại đã hào hứng đón nhận mà không hề chống đối.\n\n> [!TIP]\n> **Nguyên tắc \"Con người & Quy trình đi trước Công nghệ\" (People → Process → Technology)**\n> Nếu quy trình bán hàng và chăm sóc khách hàng đang lộn xộn, đưa phần mềm CRM vào chỉ làm sự lộn xộn đó diễn ra nhanh hơn mà thôi. Luôn chuẩn hóa quy trình đơn giản trước khi cấu hình công cụ.\n> Nguồn: [OpenStax — Introduction to Business: Strategic Planning & Customer Focus](https://openstax.org/details/books/introduction-business).\n\n> [!WARNING]\n> **Bỏ qua Quản trị Thay đổi (Change Management) khiến nhân viên tẩy chay CRM**\n> Nhân viên kinh doanh thường sợ CRM là công cụ \"giám sát, cướp danh sách khách hàng của mình\". Lãnh đạo cần truyền thông rõ CRM giúp họ bán được nhiều hàng hơn (tự động nhắc lịch, giảm báo cáo thủ công) và bảo vệ quyền lợi hoa hồng minh bạch.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i03_art2",
      "moduleId": "crm_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Triển khai, Đo lường Hiệu quả CRM (NPS, CSAT, CES, Churn) & Quản trị Thông tin",
      "summary": "Hệ thống 5 chỉ số đo lường hiệu quả CRM cốt lõi kèm công thức KaTeX (CSAT, NPS, CES, Retention/Churn Rate, CRM ROI) và quản trị vòng đời thông tin khách hàng.",
      "contentText": "## 1. Hệ thống Chỉ số Đo lường Hiệu quả CRM (CRM Metrics & KPIs)\n\nPeter Drucker từng nói: *\"Bạn không thể quản trị những gì bạn không đo lường được.\"* Trong CRM hiện đại, doanh nghiệp kết hợp **nhóm chỉ số trải nghiệm (Voice of Customer)** và **nhóm chỉ số hành vi – tài chính**:\n\n1. **CSAT (Customer Satisfaction Score — Điểm hài lòng giao dịch):** Đo mức độ hài lòng ngay sau một tương tác cụ thể (mua hàng, gọi tổng đài) trên thang 1–5:\n$$CSAT = \\frac{\\text{Số phản hồi hài lòng (4 và 5 điểm)}}{\\text{Tổng số phản hồi}} \\times 100\\%$$\n2. **NPS (Net Promoter Score — Chỉ số Thiện cảm / Sẵn sàng Giới thiệu):** Hỏi khách hàng: *\"Khả năng bạn giới thiệu thương hiệu cho bạn bè trên thang 0–10?\"* Chia thành 3 nhóm: **Promoters (9–10 điểm)**, **Passives (7–8 điểm)** và **Detractors (0–6 điểm)**:\n$$NPS = \\%\\text{Promoters} - \\%\\text{Detractors} \\quad (\\text{dao động từ } -100 \\text{ đến } +100)$$\n3. **CES (Customer Effort Score — Chỉ số Nỗ lực Khách hàng):** Đo xem khách hàng có thấy *dễ dàng* khi giải quyết vấn đề hay mua hàng không (thang 1–7). Nghiên cứu của Gartner cho thấy **giảm nỗ lực/ma sát cho khách hàng (CES thấp)** là yếu tố dự báo lòng trung thành mạnh mẽ nhất trong dịch vụ khách hàng!\n4. **Tỷ lệ Giữ chân (CRR — Customer Retention Rate) & Tỷ lệ Rời bỏ (Churn Rate):**\n$$CRR = \\frac{E - N}{S} \\times 100\\%, \\qquad \\text{Churn Rate} = 100\\% - CRR$$\ntrong đó $S$ là số khách hàng đầu kỳ, $E$ là số khách hàng cuối kỳ và $N$ là số khách hàng mới thu hút thêm trong kỳ.\n5. **Tỷ suất Hoàn vốn CRM (CRM ROI):**\n$$\\text{CRM ROI} = \\frac{\\text{Lợi ích tài chính ròng từ CRM} - \\text{Tổng chi phí triển khai CRM}}{\\text{Tổng chi phí triển khai CRM}} \\times 100\\%$$\n\n| Chỉ số | Đo lường khía cạnh nào? | Thời điểm đo phù hợp nhất |\n| :--- | :--- | :--- |\n| **CSAT** | Mức độ hài lòng tức thì ở một điểm chạm | Ngay sau khi nhận hàng, hoàn tất hỗ trợ hoặc kết thúc chat |\n| **NPS** | Lòng trung thành và khả năng truyền miệng tổng thể | Định kỳ mỗi quý / 6 tháng hoặc sau khi khách trải nghiệm trọn vẹn |\n| **CES** | Mức độ dễ dàng, ít rào cản khi giao dịch | Ngay sau khi khách đổi trả hàng, đăng ký tài khoản hoặc yêu cầu hỗ trợ |\n| **CRR / Churn** | Hành vi gắn bó hay rời bỏ thực tế theo thời gian | Hằng tháng / hằng quý / hằng năm |\n\n### 2. Quản trị Thông tin trong CRM (Information Management)\n\nThông tin khách hàng chỉ tạo ra giá trị khi được quản trị theo 4 chuẩn mực: **Đúng người** (phân quyền truy cập theo vai trò), **Đúng lúc** (cập nhật thời gian thực ngay tại quầy hoặc tổng đài), **Đúng ngữ cảnh** (hiển thị lịch sử tương tác gần nhất) và **Đóng vòng phản hồi (Closed-Loop Feedback)** — mọi phản hồi điểm thấp (Detractors 0–6 điểm NPS) phải tự động tạo phiếu cảnh báo để quản lý liên hệ xử lý trong vòng 24 giờ.\n\n> [!EXAMPLE]\n> **Ví dụ tính toán NPS và CRR có lời giải**\n> Một trung tâm tiếng Anh khảo sát 200 học viên cuối khóa: có **120 người** chấm 9–10 điểm (Promoters = 60%), **50 người** chấm 7–8 điểm (Passives = 25%) và **30 người** chấm 0–6 điểm (Detractors = 15%).\n> - **Điểm NPS:** $NPS = 60\\% - 15\\% = +45$ (rất tốt so với chuẩn ngành giáo dục).\n> - **Tính CRR trong quý:** Đầu quý có $S = 500$ học viên, trong quý tuyển mới $N = 150$ học viên, cuối quý còn tổng cộng $E = 550$ học viên:\n> $$CRR = \\frac{550 - 150}{500} \\times 100\\% = 80\\% \\implies \\text{Churn Rate} = 20\\%$$\n> Trung tâm đặt mục tiêu quý sau giảm Churn từ 20% xuống 12% bằng cách gọi chăm sóc 100% nhóm 30 Detractors.\n\n> [!TIP]\n> **Luôn kèm 1 câu hỏi mở sau điểm NPS (\"Vì sao bạn chấm điểm này?\")**\n> Con số NPS `+45` hay `-10` chỉ cho biết triệu chứng; chính câu trả lời mở ngắn gọn của nhóm Detractors (0–6 điểm) mới chỉ ra chính xác điểm nghẽn sản phẩm hay thái độ nhân viên cần sửa ngay lập tức.\n> Nguồn: [HubSpot Academy — Customer Experience Metrics (NPS, CSAT, CES)](https://academy.hubspot.com/).\n\n> [!WARNING]\n> **Tránh \"Khảo sát quá tải\" (Survey Fatigue)**\n> Gửi bảng khảo sát dài 25 câu hỏi sau mỗi đơn hàng nhỏ sẽ khiến khách hàng bực mình và bỏ qua. Giữ khảo sát ngắn gọn **1–2 câu** ngay tại điểm chạm và chỉ gửi khảo sát chuyên sâu định kỳ 1–2 lần/năm.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=FiEqtWlv-J4",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i03_vid1",
      "moduleId": "crm_m03",
      "itemType": "VIDEO",
      "title": "Video 3.1: Customer Metrics — NPS, CLV & More (IBM)",
      "summary": "Giải thích rõ ràng cách đo lường và diễn giải các chỉ số khách hàng trọng yếu (NPS, CSAT, CLV, Churn) trong hoạch định chiến lược CRM.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 6,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i03_fc",
      "moduleId": "crm_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Hoạch định & Chỉ số Đo lường CRM (6 thẻ)",
      "summary": "Ôn nhanh Khung 5 quy trình Payne & Frow, CSAT, NPS, CES, CRR/Churn và Closed-Loop Feedback.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "crm_fc3_1",
            "front": "5 quy trình trong Khung Chiến lược CRM của Payne & Frow",
            "back": "Phát triển chiến lược – Đồng sáng tạo giá trị – Tích hợp đa kênh – Quản trị thông tin – Đánh giá hiệu suất."
          },
          {
            "id": "crm_fc3_2",
            "front": "Công thức tính NPS (Net Promoter Score)",
            "back": "NPS = % Promoters (9–10 điểm) - % Detractors (0–6 điểm), dao động từ -100 đến +100; bỏ qua nhóm Passives (7–8 điểm)."
          },
          {
            "id": "crm_fc3_3",
            "front": "CSAT (Customer Satisfaction Score)",
            "back": "Tỷ lệ phần trăm khách hàng đánh giá hài lòng (4–5/5 điểm) ngay sau một giao dịch hoặc tương tác cụ thể."
          },
          {
            "id": "crm_fc3_4",
            "front": "CES (Customer Effort Score)",
            "back": "Đo mức độ dễ dàng và ít công sức khi khách hàng giải quyết vấn đề hay mua hàng; giảm ma sát giúp tăng mạnh lòng trung thành."
          },
          {
            "id": "crm_fc3_5",
            "front": "Công thức Tỷ lệ Giữ chân Khách hàng (CRR)",
            "back": "CRR = ((E - N) / S) × 100%, với S: khách đầu kỳ, E: khách cuối kỳ, N: khách mới trong kỳ."
          },
          {
            "id": "crm_fc3_6",
            "front": "Closed-Loop Feedback (Phản hồi khép kín)",
            "back": "Quy trình tự động cảnh báo và liên hệ xử lý trực tiếp mọi phản hồi tiêu cực (nhóm Detractors) trong vòng 24 giờ thay vì chỉ lưu báo cáo."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i03_quiz",
      "moduleId": "crm_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 3: Hoạch định & Đo lường Hiệu quả CRM (6 câu • 10 phút)",
      "summary": "Kiểm tra khung Payne & Frow, quản trị thay đổi và bài tập tính NPS, CRR, CSAT (CLO1, CLO3, CLO6).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "crm_q03_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3",
            "content": "Trong công thức tính Net Promoter Score (NPS), nhóm khách hàng chấm điểm từ 0 đến 6 trên thang 10 được gọi là nhóm nào?",
            "options": [
              {
                "id": "a",
                "text": "Detractors (Nhóm không hài lòng / có nguy cơ nói xấu thương hiệu)"
              },
              {
                "id": "b",
                "text": "Promoters (Nhóm ủng hộ nhiệt thành)"
              },
              {
                "id": "c",
                "text": "Passives (Nhóm trung lập)"
              },
              {
                "id": "d",
                "text": "Most Valuable Customers (MVC)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thang NPS chia thành Detractors (0–6), Passives (7–8) và Promoters (9–10)."
          },
          {
            "id": "crm_q03_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3",
            "content": "Chỉ số nào đo lường trực tiếp mức độ dễ dàng (ít tốn công sức, ít rào cản) khi khách hàng thực hiện giao dịch hoặc yêu cầu hỗ trợ bảo hành?",
            "options": [
              {
                "id": "a",
                "text": "CES (Customer Effort Score)"
              },
              {
                "id": "b",
                "text": "NPV (Net Present Value)"
              },
              {
                "id": "c",
                "text": "WBS (Work Breakdown Structure)"
              },
              {
                "id": "d",
                "text": "ROAS (Return on Ad Spend)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "CES đo nỗ lực mà khách hàng phải bỏ ra; trải nghiệm càng mượt mà ít ma sát thì tỷ lệ trung thành càng cao."
          },
          {
            "id": "crm_q03_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3",
            "content": "Theo nguyên tắc triển khai CRM \"People → Process → Technology\", vì sao doanh nghiệp cần chuẩn hóa quy trình và chạy thí điểm (Pilot) trước khi áp dụng phần mềm toàn công ty?",
            "options": [
              {
                "id": "a",
                "text": "Để phát hiện lỗi quy trình sớm, tinh gọn thao tác cho nhân viên và tạo minh chứng thành công giúp giảm sức ì chống đối thay đổi"
              },
              {
                "id": "b",
                "text": "Để kéo dài dự án thêm nhiều năm nhằm tăng chi phí phần mềm"
              },
              {
                "id": "c",
                "text": "Vì phần mềm CRM không thể cài đặt cho trên 10 người dùng"
              },
              {
                "id": "d",
                "text": "Để bỏ qua hoàn toàn bước đào tạo nhân viên kinh doanh"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Pilot giúp kiểm chứng thực tế trên quy mô nhỏ, tối ưu quy trình thân thiện người dùng và tạo động lực lan tỏa khi nhân rộng."
          },
          {
            "id": "crm_q03_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3",
            "content": "Bản chất của quy trình \"Phản hồi khép kín\" (Closed-Loop Feedback) sau khi khảo sát NPS là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chủ động liên hệ lại với khách hàng đánh giá thấp (Detractors) để lắng nghe, khắc phục vấn đề cụ thể và cải tiến quy trình gốc"
              },
              {
                "id": "b",
                "text": "Xóa bỏ các phiếu chấm điểm dưới 7 để báo cáo NPS trông đẹp hơn"
              },
              {
                "id": "c",
                "text": "Lưu kết quả khảo sát vào kho lưu trữ và không bao giờ mở ra xem lại"
              },
              {
                "id": "d",
                "text": "Chỉ cảm ơn khách hàng chấm 10 điểm và bỏ mặc khách hàng gặp sự cố"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Closed-Loop Feedback biến dữ liệu khảo sát thành hành động cứu vãn khách hàng kịp thời và nâng chất lượng dịch vụ hệ thống."
          },
          {
            "id": "crm_q03_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3",
            "content": "Một ứng dụng giao đồ ăn khảo sát 500 khách hàng: 250 người chấm 9–10 điểm, 150 người chấm 7–8 điểm và 100 người chấm 0–6 điểm. Điểm NPS của ứng dụng là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "+30"
              },
              {
                "id": "b",
                "text": "+50"
              },
              {
                "id": "c",
                "text": "+20"
              },
              {
                "id": "d",
                "text": "-30"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "%Promoters = 250/500 = 50%; %Detractors = 100/500 = 20%; suy ra NPS = 50% - 20% = +30."
          },
          {
            "id": "crm_q03_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3",
            "content": "Đầu năm, một doanh nghiệp dịch vụ có 400 khách hàng. Trong năm, họ thu hút thêm 100 khách hàng mới và kết thúc năm với tổng cộng 420 khách hàng. Tỷ lệ giữ chân (CRR) và tỷ lệ rời bỏ (Churn Rate) trong năm là bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "CRR = 80% và Churn Rate = 20%"
              },
              {
                "id": "b",
                "text": "CRR = 105% và Churn Rate = 0%"
              },
              {
                "id": "c",
                "text": "CRR = 75% và Churn Rate = 25%"
              },
              {
                "id": "d",
                "text": "CRR = 84% và Churn Rate = 16%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "CRR = ((420 - 100) / 400) × 100% = (320 / 400) × 100% = 80%; suy ra Churn Rate = 100% - 80% = 20%."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i04_art1",
      "moduleId": "crm_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Quản trị Cơ sở Dữ liệu Khách hàng — Phân loại Dữ liệu, CDP & Làm sạch Dữ liệu",
      "summary": "4 nhóm dữ liệu khách hàng (Zero-party đến Third-party), kiến trúc Single Customer View & CDP, quy trình chuẩn hóa làm sạch dữ liệu (Data Hygiene).",
      "contentText": "## 1. Cơ sở Dữ liệu Khách hàng — Trái tim của Hệ thống CRM\n\n**Cơ sở dữ liệu khách hàng (Customer Database)** là tập hợp có tổ chức, toàn diện và cập nhật về từng khách hàng hiện tại và tiềm năng, dùng để hỗ trợ ra quyết định Marketing, Bán hàng và Dịch vụ. Một hồ sơ khách hàng chuẩn thường bao gồm 4 nhóm thông tin:\n- **Dữ liệu định danh & nhân khẩu học:** Họ tên, số điện thoại, email, độ tuổi, khu vực sinh sống (hoặc ngành nghề, quy mô đối với B2B).\n- **Dữ liệu giao dịch (Transactional):** Lịch sử đơn hàng, giá trị chi tiêu, sản phẩm đã mua, phương thức thanh toán, tần suất đổi trả.\n- **Dữ liệu tương tác hành vi (Behavioral):** Lịch sử xem trang web, mở email, nhấp quảng cáo, lịch sử chat/gọi tổng đài, điểm khảo sát NPS/CSAT.\n- **Dữ liệu sở thích & tâm lý (Psychographic):** Nhu cầu quan tâm, khung giờ thích nhận tin, sở thích cá nhân hóa.\n\n### 2. Bốn Nguồn Dữ liệu Khách hàng trong Kỷ nguyên Quyền riêng tư\n\n| Loại dữ liệu | Cách thu thập | Mức độ tin cậy & Chiến lược |\n| :--- | :--- | :--- |\n| **Zero-Party Data** | Khách hàng **chủ động tự nguyện chia sẻ** qua khảo sát sở thích, trắc nghiệm chọn sản phẩm, thiết lập tài khoản | **Cao nhất** — chính xác, minh bạch và hoàn toàn tuân thủ pháp lý |\n| **First-Party Data** | Doanh nghiệp **tự thu thập trực tiếp** từ kênh sở hữu (Website, App, POS cửa hàng, Zalo OA, CRM) | **Rất cao** — tài sản chiến lược cốt lõi không phụ thuộc bên thứ ba |\n| **Second-Party Data** | Dữ liệu First-Party của đối tác chiến lược được chia sẻ hợp pháp (có sự đồng ý của khách hàng) | Cao — mở rộng tệp khách hàng bổ trợ (VD: hãng bay & khách sạn) |\n| **Third-Party Data** | Mua từ các bên tổng hợp dữ liệu hoặc cookie theo dõi chéo bên thứ ba | Đang bị siết chặt pháp lý và trình duyệt chặn dần — **không nên phụ thuộc** |\n\n### 3. Hợp nhất Dữ liệu (Single Customer View / CDP) & Làm sạch Dữ liệu (Data Hygiene)\n\nCác doanh nghiệp quy mô vừa và lớn sử dụng **Nền tảng Dữ liệu Khách hàng (CDP — Customer Data Platform)** để hợp nhất dữ liệu từ nhiều kênh (Web, App, POS, Facebook, Zalo) thành một **Hồ sơ Khách hàng Hợp nhất (Single Customer View — SCV)** duy nhất cho mỗi cá nhân.\n\nTuy nhiên, theo nguyên tắc **\"Rác vào — Rác ra\" (*Garbage In, Garbage Out*)**, dữ liệu khách hàng bị phân rã trung bình **20–30% mỗi năm** (đổi số điện thoại, đổi email, trùng lặp hồ sơ). Quy trình **Vệ sinh dữ liệu (Data Hygiene)** bắt buộc gồm 4 bước: *(1) Chuẩn hóa định dạng (Standardization)*, *(2) Khử trùng lặp (Deduplication)*, *(3) Xác thực và cập nhật (Validation & Enrichment)* và *(4) Xóa dữ liệu hết mục đích lưu trữ*.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Chuẩn hóa dữ liệu loại bỏ hồ sơ trùng lặp tại chuỗi bán lẻ**\n> Một hệ thống bán lẻ điện máy phát hiện 1 khách hàng tên \"Nguyễn Văn Hùng\" tồn tại tới **4 hồ sơ khác nhau** trên hệ thống (1 hồ sơ mua tại cửa hàng bằng số điện thoại cũ, 1 hồ sơ mua trên Website bằng email cá nhân, 1 hồ sơ đặt qua Shopee và 1 hồ sơ chat Zalo). Do không hợp nhất, hệ thống xếp anh Hùng vào nhóm \"Khách mới mua 1 lần\" dù thực tế anh đã chi hơn 85 triệu đồng! Sau khi triển khai định danh hợp nhất (Identity Resolution) theo số điện thoại chuẩn hóa và OTP, công ty phát hiện hơn 12.000 khách hàng VIP bị ẩn và tăng tỷ lệ mua lại thêm 19%.\n\n> [!TIP]\n> **Chiến lược thu thập Zero-Party & First-Party Data tự nhiên (Value Exchange)**\n> Đừng ép khách hàng điền biểu mẫu dài 15 ô ngay lần đầu gặp mặt. Hãy áp dụng **Trao đổi giá trị (Value Exchange)**: tặng mã giảm giá lần đầu, công cụ tư vấn chọn size/loại da miễn phí, Wi-Fi Marketing tinh gọn hoặc thẻ tích điểm điện tử để khách hàng vui vẻ chia sẻ thông tin chính xác.\n> Nguồn: [HubSpot Academy — CRM Data Hygiene & Customer Data Management](https://academy.hubspot.com/).\n\n> [!WARNING]\n> **Tuyệt đối không mua bán \"Danh sách số điện thoại/Email trôi nổi\"**\n> Mua dữ liệu khách hàng không rõ nguồn gốc từ các nhóm chợ đen không chỉ có tỷ lệ chuyển đổi cực thấp và phá hỏng uy tín thương hiệu, mà còn là hành vi **vi phạm pháp luật nghiêm trọng** về bảo vệ dữ liệu cá nhân.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i04_art2",
      "moduleId": "crm_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Vấn đề Pháp lý & Đạo đức trong Sử dụng Dữ liệu Khách hàng (Nghị định 13/2023 & GDPR)",
      "summary": "Khung pháp lý bảo vệ dữ liệu cá nhân tại Việt Nam (Nghị định 13/2023/NĐ-CP) và quốc tế (GDPR), nguyên tắc Opt-in/Opt-out và chuẩn mực đạo đức AI/dữ liệu (CLO5).",
      "contentText": "## 1. Khung Pháp lý Bảo vệ Dữ liệu Khách hàng tại Việt Nam và Quốc tế\n\nTrong nền kinh tế số, dữ liệu khách hàng không thuộc quyền sở hữu tùy tiện của doanh nghiệp — doanh nghiệp chỉ là **bên được ủy thác bảo quản và xử lý dữ liệu có điều kiện**. Hai văn bản pháp lý quan trọng nhất mà mọi chuyên viên Marketing & CRM phải nắm vững là:\n\n- **Nghị định 13/2023/NĐ-CP của Chính phủ Việt Nam về Bảo vệ Dữ liệu Cá nhân** (hiệu lực từ 01/07/2023): Phân biệt rõ *Dữ liệu cá nhân cơ bản* (họ tên, ngày sinh, số điện thoại, lịch sử hoạt động trên không gian mạng) và *Dữ liệu cá nhân nhạy cảm* (sức khỏe, tài chính/tài khoản ngân hàng, vị trí địa lý). Doanh nghiệp chỉ được thu thập và xử lý khi có **sự đồng ý rõ ràng, cụ thể của chủ thể dữ liệu** (sự im lặng hoặc đánh dấu sẵn không được coi là đồng ý!).\n- **Quy định Chung về Bảo vệ Dữ liệu của Liên minh Châu Âu (GDPR):** Tiêu chuẩn vàng toàn cầu áp dụng cho mọi doanh nghiệp phục vụ công dân EU, nổi bật với quyền được biết, quyền chỉnh sửa, **quyền được lãng quên (Right to be Forgotten — yêu cầu xóa dữ liệu)** và mức phạt rất nặng nếu vi phạm.\n\n### 2. Năm Nguyên tắc Vàng về Đạo đức Dữ liệu Khách hàng (Data Ethics — CLO5)\n\n1. **Minh bạch và Sự đồng ý tự nguyện (Transparency & Explicit Opt-in):** Thông báo rõ bằng ngôn ngữ dễ hiểu bạn thu thập dữ liệu gì, dùng vào mục đích nào và ai sẽ tiếp cận.\n2. **Tối thiểu hóa dữ liệu (Data Minimization):** Chỉ thu thập đúng những trường thông tin thực sự cần thiết cho mục đích dịch vụ (ví dụ: bán sách trực tuyến không cần yêu cầu số CCCD hay tình trạng hôn nhân).\n3. **Quyền từ chối dễ dàng (Easy Opt-out / Unsubscribe):** Mọi email quảng cáo hay tin nhắn Broadcast bắt buộc phải có nút *\"Hủy đăng ký\"* hoạt động ngay lập tức, không giấu giếm hay gây khó dễ.\n4. **An toàn và Bảo mật dữ liệu (Data Security):** Mã hóa dữ liệu nhạy cảm, phân quyền truy cập theo nguyên tắc *tối thiểu cần thiết (Least Privilege)*, ghi nhật ký truy cập để ngăn nhân viên tải trộm danh sách khách hàng mang đi khi nghỉ việc.\n5. **Sử dụng AI có trách nhiệm (Responsible AI in CRM):** Khi dùng AI chấm điểm khách hàng (*Lead Scoring*) hoặc định giá cá nhân hóa, phải kiểm soát thiên kiến thuật toán (*Algorithmic Bias*), không phân biệt đối xử bất công và không sử dụng các thiết kế gài bẫy tâm lý (*Dark Patterns*).\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Chuyển đổi từ \"Đánh dấu sẵn\" sang Opt-in minh bạch theo Nghị định 13/2023**\n> Trước năm 2023, một nền tảng đặt vé du lịch mặc định đánh dấu sẵn ô *\"Tôi đồng ý nhận tin quảng cáo và chia sẻ dữ liệu với đối tác thứ ba\"*. Khi rà soát tuân thủ Nghị định 13/2023/NĐ-CP, doanh nghiệp đã tách riêng ô đồng ý điều khoản dịch vụ với ô đồng ý nhận bản tin ưu đãi (để trống cho khách tự chọn) và bổ sung trung tâm quản lý quyền riêng tư một chạm. Dù danh sách email giảm 18% lượng người không quan tâm, nhưng **tỷ lệ mở email tăng từ 11% lên 34%** và tỷ lệ báo cáo thư rác giảm về gần 0%.\n\n> [!TIP]\n> **Bảo vệ quyền riêng tư là Lợi thế Cạnh tranh (Privacy as a Trust Driver)**\n> Khách hàng ngày càng cảnh giác với các cuộc gọi rác và lừa đảo lộ lọt thông tin. Doanh nghiệp minh bạch trong chính sách bảo mật và tôn trọng quyền từ chối của khách hàng sẽ xây dựng được **tài sản niềm tin** cực kỳ bền vững.\n> Nguồn: [OpenStax — Business Ethics: Consumer Privacy & Data Protection](https://openstax.org/details/books/business-ethics).\n\n> [!WARNING]\n> **Cảnh báo rủi ro \"Nhân viên xuất file Excel danh sách khách hàng mang sang đối thủ\"**\n> Rò rỉ dữ liệu khách hàng phổ biến nhất tại các SME Việt Nam đến từ nội bộ. Hệ thống CRM bắt buộc phải tắt quyền Export hàng loạt đối với tài khoản nhân viên thường, che một phần số điện thoại (Data Masking) khi không cần thiết và thu hồi tài khoản ngay khi nhân sự nghỉ việc.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=NqWSdnhSycY",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i04_vid1",
      "moduleId": "crm_m04",
      "itemType": "VIDEO",
      "title": "Video 4.1: Audit Your CRM Data in 3 Steps (International Marketing Consulting)",
      "summary": "Hướng dẫn thực hành kiểm toán chất lượng dữ liệu CRM, phát hiện bản ghi trùng lặp, làm sạch dữ liệu và nâng cao độ tin cậy của CSDL khách hàng.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 6,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i04_fc",
      "moduleId": "crm_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: CSDL Khách hàng, CDP & Đạo đức Dữ liệu (6 thẻ)",
      "summary": "Ôn nhanh Zero/First-Party Data, CDP, Single Customer View, Data Hygiene, Nghị định 13/2023 và Data Minimization.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "crm_fc4_1",
            "front": "Zero-Party Data vs. First-Party Data",
            "back": "Zero-Party: khách chủ động tự nguyện chia sẻ sở thích/nhu cầu; First-Party: doanh nghiệp tự ghi nhận từ kênh sở hữu (Web, App, POS)."
          },
          {
            "id": "crm_fc4_2",
            "front": "CDP (Customer Data Platform)",
            "back": "Nền tảng hợp nhất dữ liệu khách hàng từ mọi kênh (Web, App, POS, Social) thành một Hồ sơ Khách hàng Hợp nhất (Single Customer View)."
          },
          {
            "id": "crm_fc4_3",
            "front": "Vệ sinh dữ liệu (Data Hygiene)",
            "back": "Quy trình chuẩn hóa định dạng, khử trùng lặp (Deduplication), xác thực cập nhật để tránh tình trạng \"Rác vào – Rác ra\"."
          },
          {
            "id": "crm_fc4_4",
            "front": "Nguyên tắc đồng ý theo Nghị định 13/2023/NĐ-CP",
            "back": "Phải có sự đồng ý rõ ràng, tự nguyện và cụ thể của chủ thể dữ liệu; sự im lặng hoặc ô đánh dấu sẵn KHÔNG được coi là đồng ý."
          },
          {
            "id": "crm_fc4_5",
            "front": "Tối thiểu hóa dữ liệu (Data Minimization)",
            "back": "Chỉ thu thập đúng và đủ các trường thông tin thực sự cần thiết cho mục đích cung cấp sản phẩm/dịch vụ đã thông báo."
          },
          {
            "id": "crm_fc4_6",
            "front": "Quyền được lãng quên (Right to be Forgotten)",
            "back": "Quyền hợp pháp của khách hàng yêu cầu doanh nghiệp xóa bỏ dữ liệu cá nhân khi không còn sử dụng dịch vụ hoặc rút lại sự đồng ý."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i04_quiz",
      "moduleId": "crm_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 4: Quản trị CSDL & Đạo đức Dữ liệu (6 câu • 10 phút)",
      "summary": "Kiểm tra phân loại nguồn dữ liệu, CDP, Data Hygiene và tuân thủ Nghị định 13/2023/NĐ-CP & GDPR (CLO1, CLO5).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "crm_q04_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4",
            "content": "Thông tin mà khách hàng chủ động và tự nguyện chia sẻ cho doanh nghiệp thông qua bài trắc nghiệm tư vấn loại da hoặc bảng chọn sở thích cá nhân thuộc loại dữ liệu nào?",
            "options": [
              {
                "id": "a",
                "text": "Zero-Party Data"
              },
              {
                "id": "b",
                "text": "Third-Party Data mua từ bên môi giới"
              },
              {
                "id": "c",
                "text": "Dữ liệu rác chưa xác thực"
              },
              {
                "id": "d",
                "text": "Dữ liệu kế toán nội bộ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Zero-Party Data là dữ liệu có độ chính xác và minh bạch cao nhất vì chính khách hàng chủ động cung cấp để đổi lấy trải nghiệm cá nhân hóa."
          },
          {
            "id": "crm_q04_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4",
            "content": "Theo Nghị định 13/2023/NĐ-CP của Việt Nam về Bảo vệ Dữ liệu Cá nhân, hành động nào sau đây KHÔNG được coi là sự đồng ý hợp pháp của khách hàng?",
            "options": [
              {
                "id": "a",
                "text": "Sự im lặng của khách hàng hoặc ô đánh dấu chọn sẵn (pre-ticked box) trên biểu mẫu đăng ký"
              },
              {
                "id": "b",
                "text": "Khách hàng chủ động tích chọn ô đồng ý sau khi đọc thông báo rõ ràng về mục đích xử lý dữ liệu"
              },
              {
                "id": "c",
                "text": "Khách hàng ký xác nhận văn bản đồng ý tham gia chương trình hội viên"
              },
              {
                "id": "d",
                "text": "Khách hàng chủ động xác nhận qua mã OTP đồng ý nhận thông báo ưu đãi"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Pháp luật bảo vệ dữ liệu cá nhân quy định sự đồng ý phải được thể hiện rõ ràng, cụ thể; im lặng hay đánh dấu sẵn là không hợp lệ."
          },
          {
            "id": "crm_q04_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4",
            "content": "Vai trò cốt lõi của Nền tảng Dữ liệu Khách hàng (CDP — Customer Data Platform) trong doanh nghiệp đa kênh là gì?",
            "options": [
              {
                "id": "a",
                "text": "Thu thập và hợp nhất dữ liệu từ nhiều kênh khác nhau (Web, App, POS, Social) thành một Hồ sơ Khách hàng Hợp nhất (Single Customer View)"
              },
              {
                "id": "b",
                "text": "Thay thế hoàn toàn đội ngũ nhân viên bán hàng và chăm sóc khách hàng"
              },
              {
                "id": "c",
                "text": "Chuyên dùng để thiết kế ảnh banner và chỉnh sửa video quảng cáo"
              },
              {
                "id": "d",
                "text": "Mua bán dữ liệu khách hàng sang cho các bên thứ ba không cần xin phép"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "CDP giải quyết bài toán phân mảnh dữ liệu, giúp mọi kênh nhận diện chính xác cùng một khách hàng theo thời gian thực."
          },
          {
            "id": "crm_q04_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4",
            "content": "Nguyên tắc \"Tối thiểu hóa dữ liệu\" (Data Minimization) trong đạo đức CRM đòi hỏi doanh nghiệp làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Chỉ thu thập đúng và đủ các trường thông tin thực sự cần thiết cho mục đích phục vụ khách hàng đã công bố"
              },
              {
                "id": "b",
                "text": "Thu thập càng nhiều thông tin nhạy cảm càng tốt dù chưa biết dùng làm gì"
              },
              {
                "id": "c",
                "text": "Không lưu trữ bất kỳ thông tin giao dịch hay bảo hành nào của khách hàng"
              },
              {
                "id": "d",
                "text": "Chia sẻ công khai toàn bộ dữ liệu khách hàng lên trang chủ website"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thu thập vừa đủ vừa tăng tỷ lệ khách hàng sẵn lòng đăng ký, vừa giảm rủi ro pháp lý khi xảy ra sự cố bảo mật."
          },
          {
            "id": "crm_q04_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4",
            "content": "Một nhân viên kinh doanh sắp nghỉ việc có ý định tải toàn bộ file Excel chứa 15.000 số điện thoại khách hàng từ hệ thống CRM của công ty mang sang đối thủ. Giải pháp quản trị hệ thống nào giúp ngăn chặn triệt để rủi ro này?",
            "options": [
              {
                "id": "a",
                "text": "Áp dụng phân quyền tối thiểu (tắt quyền Export hàng loạt đối với nhân viên thường), che một phần số điện thoại, ghi nhật ký truy cập và thu hồi tài khoản ngay khi nghỉ việc"
              },
              {
                "id": "b",
                "text": "Cho tất cả nhân viên dùng chung một mật khẩu quản trị viên cao nhất"
              },
              {
                "id": "c",
                "text": "Lưu toàn bộ danh sách khách hàng trong một file Google Sheet mở công khai"
              },
              {
                "id": "d",
                "text": "Ngừng sử dụng phần mềm CRM và quay lại ghi sổ giấy cá nhân"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kiểm soát phân quyền (RBAC), chặn xuất file hàng loạt và giám sát nhật ký là lá chắn bảo mật nội bộ bắt buộc của mọi hệ thống CRM."
          },
          {
            "id": "crm_q04_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4",
            "content": "Một cửa hàng bán lẻ trực tuyến muốn khuyến khích khách hàng tự nguyện cung cấp thông tin ngày sinh và phong cách thời trang yêu thích mà vẫn tuân thủ pháp lý dữ liệu. Cách làm nào tối ưu nhất?",
            "options": [
              {
                "id": "a",
                "text": "Thiết kế bài trắc nghiệm ngắn chọn phong cách đổi lấy voucher sinh nhật kèm thông báo mục đích sử dụng rõ ràng và ô Opt-in tự chọn"
              },
              {
                "id": "b",
                "text": "Mua danh sách thông tin cá nhân trôi nổi trên mạng xã hội rồi tự ý nhắn tin quảng cáo"
              },
              {
                "id": "c",
                "text": "Bắt buộc khách hàng cung cấp số tài khoản ngân hàng và thu nhập gia đình mới cho xem giá sản phẩm"
              },
              {
                "id": "d",
                "text": "Gài ô đánh dấu đồng ý nhận quảng cáo ẩn dưới chữ cỡ siêu nhỏ không cho hủy đăng ký"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kết hợp Value Exchange minh bạch với Zero-Party Data và cơ chế Opt-in tự nguyện tạo ra dữ liệu chất lượng cao và tuân thủ tuyệt đối Nghị định 13/2023."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i05_art1",
      "moduleId": "crm_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Tự động hóa Lực lượng Bán hàng (SFA) & Tự động hóa Marketing (Marketing Automation)",
      "summary": "Chức năng cốt lõi của Sales Force Automation (quản lý Pipeline, Lead Scoring, dự báo doanh thu) và Marketing Automation (nuôi dưỡng Lead, phân khúc động, kịch bản Trigger).",
      "contentText": "## 1. CRM Vận hành: Gắn kết Bán hàng (Sales), Marketing và Dịch vụ (Service)\n\nTrong doanh nghiệp hiện đại, ba bộ phận tiếp xúc trực tiếp với khách hàng (*Front-office*) là **Marketing** (thu hút & nuôi dưỡng nhu cầu), **Bán hàng** (tư vấn & chốt hợp đồng) và **Dịch vụ** (triển khai & chăm sóc sau mua) phải vận hành trên cùng một trục dữ liệu thống nhất. **Tự động hóa CRM** giải phóng nhân sự khỏi các thao tác nhập liệu lặp lại để họ tập trung vào việc lắng nghe và sáng tạo giá trị cho khách hàng.\n\n### 2. Tự động hóa Lực lượng Bán hàng (SFA — Sales Force Automation)\n\n**SFA** là tập hợp các công cụ số hóa và tự động hóa toàn bộ quy trình bán hàng từ khi tiếp nhận khách hàng tiềm năng (*Lead*) đến khi ký hợp đồng (*Closed-Won*). Năm tính năng trụ cột của SFA gồm:\n1. **Quản lý Đầu mối & Chấm điểm Tiềm năng (Lead Management & Lead Scoring):** Tự động thu thập Lead từ website, Facebook Lead Ads, Zalo và chấm điểm mức độ sẵn sàng mua (dựa trên chức danh, quy mô, hành vi tải tài liệu/xem bảng giá) để nhân viên kinh doanh ưu tiên gọi nhóm \"nóng\" nhất trước.\n2. **Quản lý Đường ống Bán hàng (Sales Pipeline / Deal Stages):** Trực quan hóa mọi cơ hội kinh doanh theo từng giai đoạn (*Tiếp cận → Khảo sát nhu cầu → Gửi báo giá → Đàm phán → Chốt đơn*) giúp dự báo doanh thu tháng/quý chính xác.\n3. **Tự động nhắc lịch & Chuỗi chăm sóc (Sales Sequences):** Tự động nhắc nhân viên gọi lại sau 3 ngày gửi báo giá, gửi mẫu email theo dõi chuẩn hóa để không bao giờ bỏ sót khách hàng tiềm năng.\n4. **Cấu hình Báo giá & Đơn hàng (CPQ — Configure, Price, Quote):** Tự động tính chiết khấu, thuế và xuất báo giá PDF chuẩn hóa chỉ trong 1 phút.\n5. **Báo cáo Hiệu suất & Dự báo (Sales Forecasting):** Đo tỷ lệ chuyển đổi qua từng bước phễu (*Win Rate*), độ dài chu kỳ bán hàng (*Sales Cycle*) và doanh thu kỳ vọng.\n\n### 3. Tự động hóa Marketing (MA — Marketing Automation)\n\n**Marketing Automation** cho phép doanh nghiệp gửi **đúng thông điệp, đến đúng người, vào đúng thời điểm hành vi** ở quy mô hàng trăm nghìn khách hàng:\n- **Kịch bản kích hoạt theo hành vi (Behavioral Triggers):** Ví dụ: khách hàng bỏ sản phẩm vào giỏ nhưng chưa thanh toán (*Abandoned Cart*) → 1 giờ sau tự động gửi tin nhắn nhắc nhẹ; 24 giờ sau gửi đánh giá thực tế của khách đã mua; 48 giờ sau tặng mã miễn phí vận chuyển.\n- **Nuôi dưỡng khách hàng tiềm năng (Lead Nurturing):** Tự động gửi chuỗi nội dung giáo dục giá trị (ebook, case study, webinar) cho nhóm khách hàng chưa sẵn sàng mua ngay cho tới khi họ đủ niềm tin chuyển sang đội ngũ Bán hàng (MQL → SQL).\n- **Thử nghiệm A/B tự động & Phân bổ đa kênh:** Kiểm thử tiêu đề, khung giờ gửi và tối ưu tự động trên Email, SMS, Zalo ZNS và thông báo đẩy ứng dụng (App Push).\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Phối hợp Marketing Automation và SFA tại doanh nghiệp giáo dục trực tuyến**\n> Trước khi áp dụng MA và SFA, 20 tư vấn viên của một học viện đào tạo dữ liệu phải gọi điện thủ công cho 3.000 người để lại số điện thoại mỗi tháng — tỷ lệ bắt máy chỉ 25% và chốt đơn 3%. Sau khi triển khai hệ thống **Lead Scoring + Marketing Automation**: hệ thống tự động gửi bài kiểm tra năng lực miễn phí qua Zalo/Email và cộng điểm cho người hoàn thành bài test hoặc xem trang học phí trên 2 lần. Nhờ vậy, tư vấn viên chỉ tập trung gọi cho top 600 **SQL (Sales Qualified Leads)** có điểm cao nhất — **tỷ lệ chốt đơn vọt từ 3% lên 14%** mà không cần tuyển thêm nhân sự.\n\n> [!TIP]\n> **Thống nhất định nghĩa MQL và SQL giữa Marketing & Sales (Smarketing SLA)**\n> Mâu thuẫn kinh điển nhất trong doanh nghiệp là Marketing than *\"Sales không chịu gọi khách\"* còn Sales than *\"Marketing mang về toàn khách rác\"*. Hãy ký **Thỏa thuận SLA (Service Level Agreement)** rõ ràng: định nghĩa tiêu chuẩn điểm số của một **SQL**, và cam kết Sales phải liên hệ lại trong vòng **15–30 phút** kể từ khi nhận SQL.\n> Nguồn: [HubSpot Academy — Sales Force Automation & Marketing Automation](https://academy.hubspot.com/).\n\n> [!WARNING]\n> **Tự động hóa KHÔNG đồng nghĩa với \"Gửi thư rác tự động hàng loạt\"**\n> Cài đặt chuỗi tự động gửi 5 tin nhắn quảng cáo mỗi tuần cho người không mở tin sẽ nhanh chóng khiến thương hiệu bị chặn tài khoản (Block/Spam). Luôn thiết lập **giới hạn tần suất (Frequency Cap)** và điều kiện dừng ngay khi khách đã mua hàng hoặc không tương tác.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i05_art2",
      "moduleId": "crm_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Tự động hóa Dịch vụ (Service Automation), e-CRM, Social CRM & Ứng dụng AI trong CRM",
      "summary": "Hệ thống Service Automation (Ticketing, SLA, Self-service), sự chuyển dịch sang e-CRM và Social CRM (Alt & Reinhold, 2021) cùng ứng dụng AI/Chatbot trong CRM (Gentsch, 2019).",
      "contentText": "## 1. Tự động hóa Dịch vụ Khách hàng (Service Automation)\n\nNếu SFA giúp mang khách hàng về thì **Service Automation** giữ khách hàng ở lại và biến họ thành người ủng hộ thương hiệu. Bốn thành phần cốt lõi của hệ thống dịch vụ tự động gồm:\n- **Hệ thống Quản lý Phiếu yêu cầu (Omnichannel Ticketing):** Mọi tin nhắn từ Facebook, Zalo, Email, Hotline hay sàn TMĐT tự động đổ về một màn hình duy nhất, gắn mã phiếu (*Ticket ID*) và tự động định tuyến (*Auto-routing*) tới đúng chuyên viên phụ trách.\n- **Cổng Tự phục vụ & Kho Tri thức (Self-Service Portal / Knowledge Base):** Khách hàng có thể tự tra cứu tình trạng đơn hàng, hướng dẫn bảo hành và câu hỏi thường gặp (FAQ) 24/7 mà không cần chờ tổng đài — giúp giảm 30–50% khối lượng phiếu lặp lại và hạ thấp chỉ số nỗ lực (CES).\n- **Theo dõi Cam kết Chất lượng Dịch vụ (SLA Monitoring):** Tự động đếm ngược thời gian phản hồi đầu tiên (*First Response Time*) và cảnh báo cấp quản lý nếu phiếu khiếu nại sắp quá hạn xử lý.\n\n### 2. e-CRM, Social CRM và Ứng dụng AI trong CRM Hiện đại\n\n| Giai đoạn tiến hóa | Đặc trưng cốt lõi | Công cụ & Trải nghiệm tiêu biểu |\n| :--- | :--- | :--- |\n| **CRM truyền thống** | Quản lý nội bộ, giao tiếp một chiều qua điện thoại, thư giấy, trực tiếp tại quầy | Cơ sở dữ liệu cài đặt cục bộ (*On-premise*), cập nhật chậm |\n| **e-CRM (Electronic CRM)** | Vận hành trên nền tảng Internet/Web/Di động, tích hợp đa điểm chạm trực tuyến 24/7 | Cổng khách hàng trực tuyến, Email tự động, App thành viên, tích điểm mã QR |\n| **Social CRM** (*Alt & Reinhold, 2021*) | Tích hợp mạng xã hội, lắng nghe cộng đồng (*Social Listening*) và đồng sáng tạo hai chiều với khách hàng | Quản trị tương tác đa kênh (Facebook, TikTok, Zalo), xử lý phản hồi công khai, cộng đồng thương hiệu |\n| **AI-Powered CRM** (*Gentsch, 2019*) | Ứng dụng Học máy (ML) và AI tạo sinh để dự đoán hành vi, cá nhân hóa quy mô lớn và trợ lý ảo thông minh | Trợ lý ảo Chatbot/Voicebot 24/7, dự đoán tỷ lệ rời bỏ (*Churn Prediction*), gợi ý sản phẩm tiếp theo (*Next Best Action*) |\n\n### 3. Ba Ứng dụng AI Tạo giá trị Thực tiễn nhất trong CRM (Gentsch, 2019)\n\n1. **Chatbot & Trợ lý ảo đa ngôn ngữ (Conversational AI):** Trả lời ngay lập tức 70–80% câu hỏi phổ biến (giá, tồn kho, tình trạng vận chuyển) trong vòng 3 giây và **chuyển giao mượt mà kèm toàn bộ ngữ cảnh lịch sử chat cho nhân viên thật** khi gặp tình huống phức tạp hoặc khách hàng bức xúc.\n2. **Phân tích Cảm xúc Khách hàng (Sentiment Analysis):** AI tự động đọc hàng nghìn bình luận trên mạng xã hội, đánh giá sàn TMĐT và bản ghi âm tổng đài để phát hiện sớm làn sóng bất mãn về một lô sản phẩm lỗi trước khi bùng phát thành khủng hoảng.\n3. **Gợi ý Hành động Tối ưu Tiếp theo (Next Best Action / Recommendation Engine):** Gợi ý chính xác sản phẩm, thời điểm và mức ưu đãi tối ưu cho từng cá nhân dựa trên hành vi thời gian thực.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Social CRM & AI phân tích cảm xúc cứu vãn uy tín thương hiệu bán lẻ**\n> Một chuỗi bán lẻ thời trang ứng dụng công cụ **Social Listening + AI Sentiment Analysis** theo dõi các từ khóa thương hiệu trên TikTok và Facebook. Chỉ 3 giờ sau khi mở bán bộ sưu tập mới, hệ thống phát hiện cụm từ *\"khóa kéo bị kẹt\"* tăng đột biến với sắc thái tiêu cực 82%. Nhờ cảnh báo sớm, bộ phận dịch vụ ngay lập tức kiểm tra lô hàng, chủ động nhắn tin Zalo xin lỗi và đổi mới miễn phí tận nhà cho toàn bộ 140 khách đã mua lô đó — biến nguy cơ khủng hoảng thành cơn mưa lời khen về sự tận tâm.\n\n> [!TIP]\n> **Quy tắc \"AI hỗ trợ tốc độ — Con người giữ sự thấu cảm\" (Human-in-the-Loop)**\n> Chatbot AI cực kỳ xuất sắc cho các yêu cầu tra cứu nhanh 24/7, nhưng **tuyệt đối không** để Chatbot trả lời máy móc lặp đi lặp lại khi khách hàng đang tức giận vì mất tiền hoặc sản phẩm lỗi. Luôn bố trí nút *\"Gặp nhân viên tư vấn ngay\"* dễ thấy trong mọi luồng hội thoại tự động.\n> Nguồn: [HubSpot Academy — Service Hub, e-CRM & AI in Customer Service](https://academy.hubspot.com/).\n\n> [!WARNING]\n> **Tránh lệ thuộc hoàn toàn vào công cụ mà quên trải nghiệm thực tế**\n> Tự động hóa kém tinh tế (như gửi tin nhắn chúc mừng sinh nhật sai tên hoặc chatbot hiểu nhầm câu hỏi 3 lần liên tiếp) sẽ khiến khách hàng cảm thấy mình bị đối xử như một con số vô hồn thay vì một con người được trân trọng.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=T9tnDlEvlQg",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i05_vid1",
      "moduleId": "crm_m05",
      "itemType": "VIDEO",
      "title": "Video 5.1: HubSpot CRM Full Beginners Tutorial (Drew Brockbank)",
      "summary": "Hướng dẫn trực quan giao diện thực tế của hệ thống CRM đám mây: quản lý danh bạ, phễu bán hàng (Pipeline), tự động hóa marketing và theo dõi tương tác.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 14,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i05_fc",
      "moduleId": "crm_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: SFA, Marketing Automation & e-CRM/AI (6 thẻ)",
      "summary": "Ôn nhanh SFA, Lead Scoring, MQL/SQL, Behavioral Triggers, Social CRM và Sentiment Analysis.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "crm_fc5_1",
            "front": "Tự động hóa Lực lượng Bán hàng (SFA)",
            "back": "Hệ thống số hóa quản lý Lead, Pipeline bán hàng, nhắc lịch chăm sóc, báo giá CPQ và dự báo doanh thu cho đội ngũ Sales."
          },
          {
            "id": "crm_fc5_2",
            "front": "Lead Scoring (Chấm điểm khách hàng tiềm năng)",
            "back": "Gán điểm dựa trên mức độ phù hợp chân dung và hành vi tương tác để ưu tiên chuyển nhóm khách sẵn sàng mua (SQL) cho đội Sales."
          },
          {
            "id": "crm_fc5_3",
            "front": "Behavioral Triggers trong Marketing Automation",
            "back": "Kịch bản tự động gửi thông điệp cá nhân hóa ngay khi khách thực hiện một hành vi cụ thể (VD: bỏ quên giỏ hàng, vừa hoàn tất đơn đầu)."
          },
          {
            "id": "crm_fc5_4",
            "front": "Omnichannel Ticketing (Quản lý phiếu đa kênh)",
            "back": "Gom toàn bộ yêu cầu hỗ trợ từ Facebook, Zalo, Email, Hotline về một hệ thống phiếu thống nhất có mã theo dõi và cam kết thời gian SLA."
          },
          {
            "id": "crm_fc5_5",
            "front": "Social CRM",
            "back": "Kết hợp CRM với mạng xã hội và Social Listening để lắng nghe cộng đồng, xử lý phản hồi thời gian thực và đồng sáng tạo giá trị hai chiều."
          },
          {
            "id": "crm_fc5_6",
            "front": "AI Sentiment Analysis (Phân tích cảm xúc)",
            "back": "Ứng dụng AI tự động đọc bình luận, đánh giá và hội thoại để nhận diện sắc thái tích cực/tiêu cực và cảnh báo sớm sự cố dịch vụ."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i05_quiz",
      "moduleId": "crm_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 5: SFA, Marketing Automation & e-CRM (6 câu • 10 phút)",
      "summary": "Kiểm tra ứng dụng SFA, Marketing Automation, Service Automation, Social CRM và AI trong CRM (CLO1, CLO3, CLO6).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "crm_q05_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5",
            "content": "Chức năng \"Quản lý đường ống bán hàng (Sales Pipeline)\" và \"Chấm điểm khách hàng tiềm năng (Lead Scoring)\" thuộc phân hệ tự động hóa nào của CRM?",
            "options": [
              {
                "id": "a",
                "text": "Tự động hóa Lực lượng Bán hàng (SFA — Sales Force Automation)"
              },
              {
                "id": "b",
                "text": "Quản trị kho bãi và vận chuyển hàng hóa"
              },
              {
                "id": "c",
                "text": "Hạch toán lương kế toán nội bộ"
              },
              {
                "id": "d",
                "text": "Thiết kế bao bì in ấn công nghiệp"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "SFA tập trung hỗ trợ đội ngũ kinh doanh quản lý Lead, Pipeline, báo giá CPQ và dự báo doanh số."
          },
          {
            "id": "crm_q05_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5",
            "content": "Việc hệ thống tự động gửi tin nhắn nhắc nhẹ sau 2 giờ khi khách hàng cho sản phẩm vào giỏ hàng trên website nhưng chưa thanh toán là ví dụ của kỹ thuật nào?",
            "options": [
              {
                "id": "a",
                "text": "Kịch bản kích hoạt theo hành vi (Behavioral Trigger) trong Marketing Automation"
              },
              {
                "id": "b",
                "text": "Phân tích độ nhạy tài chính NPV"
              },
              {
                "id": "c",
                "text": "Kiểm toán báo cáo thuế cuối năm"
              },
              {
                "id": "d",
                "text": "Phân bổ nguồn lực dự án xây dựng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kịch bản Abandoned Cart là ứng dụng Behavioral Trigger mang lại tỷ lệ chuyển đổi thu hồi đơn hàng rất cao trong Marketing Automation."
          },
          {
            "id": "crm_q05_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5",
            "content": "Cổng Tự phục vụ (Self-Service Portal / FAQ) mang lại lợi ích kép nào cho cả khách hàng lẫn doanh nghiệp trong Service Automation?",
            "options": [
              {
                "id": "a",
                "text": "Khách hàng tự giải quyết nhanh các câu hỏi cơ bản 24/7 (giảm CES), còn doanh nghiệp giảm mạnh tải lượng phiếu lặp lại cho nhân viên tổng đài"
              },
              {
                "id": "b",
                "text": "Cho phép doanh nghiệp sa thải 100% nhân viên chăm sóc khách hàng"
              },
              {
                "id": "c",
                "text": "Ngăn khách hàng không bao giờ có thể liên hệ được với nhân viên thật"
              },
              {
                "id": "d",
                "text": "Tăng thời gian chờ đợi trung bình của khách hàng lên gấp đôi"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Self-service giúp xử lý tức thì các truy vấn đơn giản để nhân viên thật dành trọn tâm huyết cho các ca hỗ trợ phức tạp."
          },
          {
            "id": "crm_q05_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5",
            "content": "Điểm khác biệt quan trọng nhất giữa Social CRM và CRM truyền thống là gì?",
            "options": [
              {
                "id": "a",
                "text": "Social CRM mở rộng sang lắng nghe cộng đồng mạng xã hội (Social Listening), tương tác hai chiều công khai và đồng sáng tạo giá trị với khách hàng"
              },
              {
                "id": "b",
                "text": "Social CRM chỉ lưu trữ số điện thoại bàn và địa chỉ gửi thư giấy"
              },
              {
                "id": "c",
                "text": "Social CRM không sử dụng bất kỳ dữ liệu khách hàng nào"
              },
              {
                "id": "d",
                "text": "CRM truyền thống luôn hoạt động nhanh hơn trên mạng xã hội"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trong kỷ nguyên Social CRM, khách hàng chủ động thảo luận công khai trên mạng xã hội nên doanh nghiệp cần lắng nghe và tương tác đa chiều."
          },
          {
            "id": "crm_q05_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5",
            "content": "Đội ngũ tư vấn bán hàng bị quá tải vì mỗi tuần nhận 1.500 đăng ký từ quảng cáo nhưng 80% chỉ hỏi cho vui, khiến những khách có nhu cầu thực sự phải chờ 2 ngày mới được gọi lại. Giải pháp CRM nào xử lý triệt để nhất?",
            "options": [
              {
                "id": "a",
                "text": "Thiết lập Lead Scoring kết hợp Marketing Automation nuôi dưỡng nhóm chưa sẵn sàng và tự động chuyển ngay nhóm SQL điểm cao cho Sales gọi trong vòng 15 phút"
              },
              {
                "id": "b",
                "text": "Tắt hoàn toàn quảng cáo để không nhận thêm bất kỳ đăng ký nào nữa"
              },
              {
                "id": "c",
                "text": "Gọi điện ngẫu nhiên theo thứ tự bảng chữ cái tên khách hàng"
              },
              {
                "id": "d",
                "text": "In toàn bộ 1.500 số điện thoại ra giấy chia đều mỗi ngày gọi dần"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lead Scoring + SLA tốc độ phản hồi đảm bảo nguồn lực Sales tập trung vào đúng khách hàng có khả năng chuyển đổi cao nhất ngay khi nhu cầu đang nóng."
          },
          {
            "id": "crm_q05_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5",
            "content": "Một khách hàng bị trừ tiền thẻ hai lần trên ứng dụng đang rất bức xúc nhắn vào khung chat, nhưng Chatbot AI cứ lặp đi lặp lại câu trả lời tự động không đúng trọng tâm. Nguyên tắc thiết kế AI trong CRM nào đang bị vi phạm?",
            "options": [
              {
                "id": "a",
                "text": "Nguyên tắc Human-in-the-Loop: phải nhận diện cảm xúc tiêu cực/ca phức tạp và chuyển giao ngay kèm ngữ cảnh lịch sử chat cho nhân viên thật xử lý"
              },
              {
                "id": "b",
                "text": "Nguyên tắc tăng số lượng câu hỏi trắc nghiệm bắt khách chọn thêm 10 bước nữa"
              },
              {
                "id": "c",
                "text": "Nguyên tắc khóa khung chat để khách không nhắn tin được nữa"
              },
              {
                "id": "d",
                "text": "Nguyên tắc chỉ dùng Chatbot trả lời cho các vấn đề mất tiền"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi khách gặp sự cố tài chính hoặc cảm xúc bức xúc, sự thấu cảm và quyền xử lý linh hoạt của con người là không thể thay thế."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i06_art1",
      "moduleId": "crm_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Tổ chức Chăm sóc Khách hàng & Quản trị Xung đột (Service Recovery Paradox)",
      "summary": "Các nguyên nhân gây xung đột khách hàng, Nghịch lý Phục hồi Dịch vụ (Service Recovery Paradox), quy trình xử lý khiếu nại 5 bước HEARD và kỹ thuật hạ nhiệt cảm xúc.",
      "contentText": "## 1. Tổ chức Hoạt động Chăm sóc Khách hàng & Bản chất của Xung đột\n\nNgay cả những thương hiệu đẳng cấp thế giới cũng không thể tránh khỏi sai sót 100% (giao hàng trễ do bão, lỗi phần mềm, nhân viên mới tư vấn nhầm). Điều tạo nên sự khác biệt giữa một thương hiệu tầm thường và một thương hiệu vĩ đại nằm ở **cách tổ chức ứng xử khi sự cố xảy ra**.\n\nTheo nghiên cứu kinh điển của TARP, **96% khách hàng không hài lòng sẽ KHÔNG bao giờ phàn nàn** với doanh nghiệp — họ chỉ lặng lẽ bỏ đi và kể trải nghiệm xấu cho 9–15 người khác. Vì vậy, **mỗi lời khiếu nại của khách hàng là một \"món quà dữ liệu quý giá\"** cho doanh nghiệp cơ hội sửa sai và giữ chân họ.\n\n### 2. Nghịch lý Phục hồi Dịch vụ (Service Recovery Paradox)\n\n**Nghịch lý Phục hồi Dịch vụ** (*Service Recovery Paradox*) là hiện tượng đã được kiểm chứng trong nhiều nghiên cứu dịch vụ: **khi doanh nghiệp gặp sự cố nhưng xử lý phục hồi cực kỳ nhanh chóng, chân thành và vượt kỳ vọng, mức độ hài lòng và lòng trung thành của khách hàng sau đó thậm chí còn CAO HƠN cả những khách hàng chưa từng gặp sự cố nào!**\n\n### 3. Quy trình 5 Bước Giải quyết Xung đột Khách hàng Chuẩn Disney (H–E–A–R–D — CLO4)\n\n| Bước | Ý nghĩa | Thực hành chuẩn mực tại điểm chạm |\n| :---: | :--- | :--- |\n| **H — Hear** | **Lắng nghe trọn vẹn** | Để khách nói hết bức xúc mà không cắt ngang hay ngụy biện; duy trì thái độ điềm tĩnh, ghi chép chi tiết sự cố |\n| **E — Empathize** | **Thấu cảm chân thành** | Đặt mình vào vị trí khách hàng: *\"Em rất hiểu sự bất tiện của anh/chị khi đơn hàng đến trễ đúng dịp quan trọng...\"* |\n| **A — Apologize** | **Xin lỗi đại diện tổ chức** | Xin lỗi trực diện, không đổ lỗi sang bộ phận vận chuyển hay hệ thống (*\"Thay mặt công ty, em chân thành xin lỗi anh/chị\"*) |\n| **R — Resolve** | **Giải quyết nhanh & trao quyền** | Đưa phương án khắc phục cụ thể (đổi mới ngay, hoàn tiền, bù đắp hợp lý) đúng thẩm quyền mà không đẩy khách lòng vòng qua 4 phòng ban |\n| **D — Diagnose** | **Chẩn đoán sửa lỗi gốc** | Ghi nhận nguyên nhân vào hệ thống CRM để phòng vận hành sửa tận gốc, đảm bảo sự cố tương tự không lặp lại với khách khác |\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Kích hoạt Nghịch lý Phục hồi Dịch vụ tại chuỗi nhà hàng**\n> Một nhóm khách đặt tiệc sinh nhật nhưng bếp làm nhầm món chính khiến bàn tiệc phải chờ thêm 25 phút. Thay vì nhân viên phục vụ né tránh hoặc đổ lỗi cho bếp, quản lý cửa hàng lập tức bước tới bàn theo quy trình **HEARD**: lắng nghe, xin lỗi chân thành, miễn phí ngay món khai vị cùng một chiếc bánh sinh nhật nhỏ kèm lời chúc viết tay và ưu tiên lên món nóng trong 10 phút. Kết quả: nhóm khách không những không chấm 1 sao mà còn đăng bài khen ngợi sự chuyên nghiệp trên Facebook và quay lại đặt tiệc tất niên công ty 2 tháng sau đó.\n\n> [!TIP]\n> **Trao quyền xử lý tại chỗ (Frontline Empowerment)**\n> Tập đoàn khách sạn Ritz-Carlton nổi tiếng với quy tắc cho phép **mọi nhân viên tuyến đầu được tự quyết chi tối đa 2.000 USD** để giải quyết ngay sự cố cho khách mà không cần chờ xin chữ ký giám đốc. Tại SME Việt Nam, hãy trao khung quyền hạn rõ ràng (VD: nhân viên CSKH được tự duyệt miễn phí ship hoặc tặng voucher 100.000đ ngay tại điểm chạm) để tốc độ xử lý đạt mức tối đa.\n> Nguồn: [Business Communication for Success — UMN Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).\n\n> [!WARNING]\n> **Không bao giờ tranh cãi \"Thắng lý — Thua khách\"**\n> Ngay cả khi khách hàng có phần nóng nảy hoặc hiểu nhầm quy định, tranh cãi to tiếng để chứng minh *\"công ty đúng, khách hàng sai\"* sẽ phá hủy hoàn toàn mối quan hệ. Mục tiêu của xử lý xung đột là **giữ khách hàng và giải quyết vấn đề**, không phải thắng một cuộc tranh biện.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i06_art2",
      "moduleId": "crm_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Xây dựng Văn hóa Dịch vụ Khách hàng (9 Nguyên tắc Tự quản) & Mô hình SERVQUAL",
      "summary": "5 chiều chất lượng dịch vụ SERVQUAL, 9 nguyên tắc tự quản công việc hướng về khách hàng theo đề cương 079430 và chuỗi Lợi nhuận Dịch vụ (Service-Profit Chain).",
      "contentText": "## 1. Năm Chiều Chất lượng Dịch vụ theo Mô hình SERVQUAL\n\nKhách hàng không đánh giá chất lượng dịch vụ một cách mơ hồ; nghiên cứu kinh điển của Parasuraman, Zeithaml & Berry xác định **5 tiêu chuẩn cốt lõi (R–A–T–E–R / SERVQUAL)**:\n1. **Độ tin cậy (Reliability):** Thực hiện đúng, chính xác và nhất quán lời hứa dịch vụ ngay từ lần đầu tiên *(tiêu chí quan trọng nhất)*.\n2. **Sự đảm bảo (Assurance):** Kiến thức chuyên môn vững vàng, sự lịch thiệp và khả năng tạo cảm giác an tâm, tin cậy của nhân viên.\n3. **Phương tiện hữu hình (Tangibles):** Không gian cửa hàng, giao diện website/ứng dụng, bao bì, đồng phục nhân viên sạch đẹp, chuyên nghiệp.\n4. **Sự thấu cảm (Empathy):** Sự quan tâm chân thành, cá nhân hóa và thấu hiểu hoàn cảnh riêng của từng khách hàng.\n5. **Khả năng đáp ứng (Responsiveness):** Tinh thần sẵn sàng hỗ trợ và tốc độ phản hồi nhanh chóng khi khách cần.\n\n### 2. Chín Nguyên tắc Tự quản Công việc Hướng về Khách hàng (Văn hóa Dịch vụ)\n\nBám sát nội dung Hoạt động thực hành 3 của Đề cương 079430, một doanh nghiệp xây dựng **Văn hóa Dịch vụ Xuất sắc (Customer-Centric Culture)** khi mọi nhân viên (từ tuyến đầu đến hậu cần) thấm nhuần **9 nguyên tắc tự quản hướng về khách hàng**:\n1. **Nhìn mọi quy trình qua đôi mắt khách hàng (*Outside-in*):** Tự hỏi *\"Nếu mình là khách hàng, bước này có gây phiền toái không?\"*\n2. **Làm chủ hoàn toàn vấn đề đến khi kết thúc (*End-to-End Ownership*):** Không đẩy khách lòng vòng bằng câu *\"Việc này không thuộc bộ phận em\"*.\n3. **Chủ động phòng ngừa thay vì chỉ chữa cháy (*Proactive Service*):** Thông báo trước cho khách nếu đơn hàng có nguy cơ giao chậm vì thời tiết.\n4. **Giữ vững lời hứa thương hiệu (*Under-promise, Over-deliver*):** Cam kết mốc thời gian khả thi và hoàn thành sớm hơn kỳ vọng.\n5. **Lắng nghe bằng thái độ tôn trọng và không phán xét:** Ghi nhận mọi góp ý dù nhỏ nhất.\n6. **Cá nhân hóa chân thành trong từng tương tác:** Ghi nhớ tên, lịch sử và sở thích chính đáng của khách hàng.\n7. **Tôn trọng thời gian của khách hàng:** Tối giản thủ tục giấy tờ, giảm số lần chuyển máy và trả lời thẳng vào giải pháp.\n8. **Hợp tác nội bộ vì khách hàng (*Internal Customer Mindset*):** Bộ phận hậu cần phục vụ tốt nhân viên tuyến đầu thì nhân viên tuyến đầu mới phục vụ tốt khách hàng bên ngoài.\n9. **Cải tiến liên tục dựa trên dữ liệu phản hồi:** Mỗi tuần chọn ít nhất 1 điểm nghẽn khách hàng phàn nàn nhiều nhất để loại bỏ vĩnh viễn.\n\n### 3. Chuỗi Lợi nhuận Dịch vụ (The Service-Profit Chain — Heskett et al., Harvard)\n\nMối quan hệ nhân quả kinh điển của kinh tế dịch vụ khẳng định: **Chất lượng môi trường làm việc nội bộ → Sự hài lòng & gắn bó của nhân viên → Chất lượng dịch vụ vượt trội → Sự hài lòng & lòng trung thành của khách hàng → Tăng trưởng doanh thu & Lợi nhuận bền vững**. Không một doanh nghiệp nào có thể tạo ra trải nghiệm khách hàng hạnh phúc từ một đội ngũ nhân viên bị đối xử bất công và kiệt sức!\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Áp dụng Chuỗi Lợi nhuận Dịch vụ & SERVQUAL tại doanh nghiệp logistics**\n> Một công ty chuyển phát nhanh cải thiện tỷ lệ giao hàng đúng hẹn (**Reliability**) từ 88% lên 97% nhờ đầu tư ứng dụng định tuyến thông minh giúp giảm áp lực giờ làm cho tài xế (**nhân viên hài lòng hơn**), đồng thời chủ động nhắn tin Zalo báo trước khung giờ giao hàng 30 phút (**Proactive Service**). Sau 2 quý, tỷ lệ khiếu nại giảm 62% và doanh thu từ khách hàng shop TMĐT tái ký tăng 38%.\n\n> [!TIP]\n> **Dùng \"Khách hàng bí mật\" (Mystery Shopping) để kiểm tra văn hóa dịch vụ thực tế**\n> Báo cáo nội bộ thường đẹp hơn thực tế. Các thương hiệu dịch vụ hàng đầu định kỳ cử nhóm đánh giá ẩn danh trải nghiệm toàn bộ quy trình mua hàng, hỏi tư vấn và đổi trả tại cả kênh Online lẫn cửa hàng để đo chính xác 5 tiêu chí SERVQUAL.\n> Nguồn: [OpenStax — Principles of Marketing: Service Quality & Customer Satisfaction](https://openstax.org/details/books/principles-marketing).\n\n> [!WARNING]\n> **Văn hóa dịch vụ không thể xây dựng chỉ bằng khẩu hiệu treo tường**\n> Nếu lãnh đạo chỉ dán khẩu hiệu *\"Khách hàng là thượng đế\"* nhưng vẫn đánh giá KPI nhân viên CSKH dựa duy nhất vào việc \"kết thúc cuộc gọi thật nhanh dưới 2 phút\" thì nhân viên sẽ luôn vội vàng gác máy thay vì giải quyết thấu đáo cho khách.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=N0g8Vq3hFmo",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i06_vid1",
      "moduleId": "crm_m06",
      "itemType": "VIDEO",
      "title": "Video 6.1: Turn Complaints into Loyalty — The Customer Recovery Paradox (Shep Hyken)",
      "summary": "Chuyên gia trải nghiệm khách hàng Shep Hyken giải thích Nghịch lý Phục hồi Dịch vụ và cách biến tình huống khiếu nại thành cơ hội xây dựng lòng trung thành.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 4,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i06_fc",
      "moduleId": "crm_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Xung đột, SERVQUAL & Văn hóa Dịch vụ (6 thẻ)",
      "summary": "Ôn nhanh Service Recovery Paradox, quy trình HEARD, Frontline Empowerment, 5 chiều SERVQUAL và Service-Profit Chain.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "crm_fc6_1",
            "front": "Nghịch lý Phục hồi Dịch vụ (Service Recovery Paradox)",
            "back": "Khi doanh nghiệp xử lý sự cố cực kỳ nhanh chóng, chân thành và vượt kỳ vọng, khách hàng có thể trở nên trung thành hơn cả người chưa từng gặp lỗi."
          },
          {
            "id": "crm_fc6_2",
            "front": "Quy trình xử lý khiếu nại 5 bước HEARD",
            "back": "Hear (Lắng nghe) – Empathize (Thấu cảm) – Apologize (Xin lỗi) – Resolve (Giải quyết nhanh) – Diagnose (Sửa nguyên nhân gốc)."
          },
          {
            "id": "crm_fc6_3",
            "front": "Trao quyền tuyến đầu (Frontline Empowerment)",
            "back": "Cấp khung thẩm quyền rõ ràng giúp nhân viên tiếp xúc khách hàng giải quyết sự cố ngay tại chỗ mà không bắt khách chờ duyệt qua nhiều cấp."
          },
          {
            "id": "crm_fc6_4",
            "front": "5 chiều chất lượng dịch vụ SERVQUAL (RATER)",
            "back": "Reliability (Độ tin cậy) – Assurance (Đảm bảo) – Tangibles (Hữu hình) – Empathy (Thấu cảm) – Responsiveness (Đáp ứng)."
          },
          {
            "id": "crm_fc6_5",
            "front": "Chuỗi Lợi nhuận Dịch vụ (Service-Profit Chain)",
            "back": "Môi trường nội bộ tốt → Nhân viên hài lòng → Dịch vụ chất lượng cao → Khách hàng trung thành → Tăng trưởng lợi nhuận."
          },
          {
            "id": "crm_fc6_6",
            "front": "Tư duy \"End-to-End Ownership\"",
            "back": "Nhân viên nhận trách nhiệm theo dõi vấn đề của khách hàng đến khi hoàn tất, tuyệt đối không đùn đẩy sang phòng ban khác."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i06_assign",
      "moduleId": "crm_m06",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Thực hành Giữa kỳ (20%): Chuỗi 3 Hoạt động Thực hành CRM tại Doanh nghiệp (RUB002)",
      "summary": "Báo cáo thực hành nhóm tổng hợp 3 hoạt động Tuần 7–12 (Phân khúc IDIC & Buyer Persona, Sơ đồ CJM Online/Offline & CTA, Đánh giá thu thập dữ liệu & giải quyết xung đột — CLO3–CLO6).",
      "contentText": "### Yêu cầu Bài tập Thực hành Giữa kỳ (Trọng số 20% • RUB002)\n\n**Chuẩn đầu ra đánh giá:** CLO3, CLO4, CLO5, CLO6.  \n**Mức dùng AI: AI-1** — Nhóm được phép dùng AI tạo sinh để gợi ý khung phỏng vấn/quan sát và kiểm tra lỗi chính tả; toàn bộ dữ liệu quan sát thực tế tại doanh nghiệp (kênh Online như Facebook/Website/App và Offline tại cửa hàng), ảnh chụp minh chứng hợp lệ, chân dung Buyer Persona và Sơ đồ Hành trình Khách hàng (CJM) phải do nhóm tự khảo sát trung thực và chịu trách nhiệm.\n\n#### Ba Hoạt động Thực hành Bắt buộc (theo Đề cương 079430 Tuần 7–12)\n1. **Hoạt động 1 (Tuần 7–8) — Phân khúc IDIC & Xây dựng Chân dung Khách hàng Mục tiêu (Buyer Persona):** Chọn 01 doanh nghiệp/thương hiệu thực tế tại Việt Nam; phân khúc khách hàng theo nhân khẩu học – hành vi – giá trị (Identify & Differentiate) và khắc họa chi tiết 01 khách hàng điển hình (tuổi, nghề nghiệp, sở thích, động lực, nỗi đau/vấn đề gặp phải).\n2. **Hoạt động 2 (Tuần 9–10) — Vẽ Sơ đồ Hành trình Khách hàng (Customer Journey Map — CJM) & Đề xuất CTA:** Quan sát trải nghiệm thực tế trên kênh Online (Facebook, Website, Zalo/App) và Offline (cửa hàng) qua đủ 2 phần: *(P1) Giai đoạn Trước mua (Nhận biết & Cân nhắc)* và *(P2) Giai đoạn Trong & Sau mua (Chuyển đổi, Giữ chân & Chia sẻ)*; đề xuất chiến lược tương tác và các nút kêu gọi hành động (CTA) phù hợp từng nhóm.\n3. **Hoạt động 3 (Tuần 11–12) — Phương thức Thu thập Dữ liệu & Quy trình Giải quyết Mâu thuẫn:** Khảo sát cách doanh nghiệp thu thập thông tin khách (Wi-Fi Marketing, khảo sát, app, TMĐT), đối chiếu pháp lý/đạo đức dữ liệu, đánh giá thái độ nhân viên theo 9 nguyên tắc văn hóa dịch vụ và đề xuất quy trình xử lý xung đột HEARD tại điểm chạm.\n\n#### Thang điểm đánh giá theo Rubric RUB002 (5 tiêu chí — Tổng 100%)\n- **Xác định phân khúc và chân dung khách hàng theo IDIC (25% — CLO3).**\n- **Xây dựng CJM, các điểm chạm và đề xuất chiến lược tương tác, CTA (20% — CLO3).**\n- **Đánh giá thu thập dữ liệu, quy trình giải quyết xung đột và duy trì sự hài lòng (25% — CLO4).**\n- **Thu thập thông tin thực tế khách quan, trung thực, tôn trọng quy định (15% — CLO5).**\n- **Chủ động tự học, nộp đúng hạn và hoàn thiện theo góp ý (15% — CLO6).**",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "1. Xác định phân khúc và chân dung khách hàng mục tiêu theo mô hình IDIC (CLO3)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "1. Xác định phân khúc và chân dung khách hàng mục tiêu theo mô hình IDIC (CLO3)"
          },
          {
            "criterion": "2. Xây dựng hành trình khách hàng (CJM), điểm chạm & đề xuất chiến lược tương tác, CTA (CLO3)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "2. Xây dựng hành trình khách hàng (CJM), điểm chạm & đề xuất chiến lược tương tác, CTA (CLO3)"
          },
          {
            "criterion": "3. Đánh giá phương thức thu thập dữ liệu, quy trình giải quyết xung đột & duy trì hài lòng (CLO4)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "3. Đánh giá phương thức thu thập dữ liệu, quy trình giải quyết xung đột & duy trì hài lòng (CLO4)"
          },
          {
            "criterion": "4. Thu thập thông tin thực tế khách quan, trung thực; tôn trọng khách hàng & doanh nghiệp (CLO5)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "4. Thu thập thông tin thực tế khách quan, trung thực; tôn trọng khách hàng & doanh nghiệp (CLO5)"
          },
          {
            "criterion": "5. Chủ động tự học, nộp đúng hạn 100% phần thực hành và hoàn thiện theo góp ý (CLO6)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "5. Chủ động tự học, nộp đúng hạn 100% phần thực hành và hoàn thiện theo góp ý (CLO6)"
          }
        ]
      },
      "estimatedMinutes": 60,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i06_quiz",
      "moduleId": "crm_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 6: Quản trị Xung đột & Văn hóa Dịch vụ (6 câu • 10 phút)",
      "summary": "Kiểm tra Service Recovery Paradox, quy trình HEARD, mô hình SERVQUAL và văn hóa dịch vụ khách hàng (CLO4, CLO5, CLO6).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "crm_q06_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6",
            "content": "Năm bước trong quy trình xử lý khiếu nại và xung đột khách hàng H–E–A–R–D lần lượt là gì?",
            "options": [
              {
                "id": "a",
                "text": "Hear (Lắng nghe) – Empathize (Thấu cảm) – Apologize (Xin lỗi) – Resolve (Giải quyết) – Diagnose (Chẩn đoán sửa lỗi gốc)"
              },
              {
                "id": "b",
                "text": "Hide (Ẩn đi) – Excuse (Bào chữa) – Argue (Tranh cãi) – Reject (Từ chối) – Delay (Trì hoãn)"
              },
              {
                "id": "c",
                "text": "Help – Email – Ask – Report – Delete"
              },
              {
                "id": "d",
                "text": "Hold – Explain – Agree – Refund – Drop"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "HEARD vừa hạ nhiệt cảm xúc khách hàng (Hear–Empathize–Apologize), vừa khắc phục thực chất (Resolve) và ngăn lỗi tái diễn (Diagnose)."
          },
          {
            "id": "crm_q06_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6",
            "content": "Trong 5 chiều chất lượng dịch vụ SERVQUAL, tiêu chí \"Độ tin cậy (Reliability)\" phản ánh điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Khả năng thực hiện đúng, chính xác và nhất quán lời hứa dịch vụ ngay từ lần đầu tiên"
              },
              {
                "id": "b",
                "text": "Màu sắc đồng phục và cách trang trí biển hiệu cửa hàng"
              },
              {
                "id": "c",
                "text": "Mức giá sản phẩm luôn rẻ nhất thị trường"
              },
              {
                "id": "d",
                "text": "Số lượng chi nhánh mở mới trong năm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Reliability là chiều cốt lõi nhất trong SERVQUAL: giao đúng hẹn, tính đúng hóa đơn và làm đúng những gì đã cam kết."
          },
          {
            "id": "crm_q06_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6",
            "content": "Nghịch lý Phục hồi Dịch vụ (Service Recovery Paradox) chứng minh điều gì trong quản trị quan hệ khách hàng?",
            "options": [
              {
                "id": "a",
                "text": "Nếu sự cố được xử lý cực kỳ nhanh chóng, chân thành và vượt kỳ vọng, khách hàng có thể trở nên trung thành hơn cả khi chưa từng gặp lỗi"
              },
              {
                "id": "b",
                "text": "Doanh nghiệp nên cố tình tạo ra thật nhiều lỗi giao hàng để tăng lòng trung thành"
              },
              {
                "id": "c",
                "text": "Khách hàng đã gặp sự cố thì chắc chắn 100% không bao giờ quay lại dù xử lý tốt đến đâu"
              },
              {
                "id": "d",
                "text": "Không cần xin lỗi khách hàng khi xảy ra lỗi giao hàng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Cách ứng xử tận tâm khi khủng hoảng nhỏ xảy ra tạo ra ấn tượng sâu sắc về độ đáng tin cậy và sự tử tế của thương hiệu."
          },
          {
            "id": "crm_q06_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6",
            "content": "Theo Chuỗi Lợi nhuận Dịch vụ (Service-Profit Chain), muốn nâng cao bền vững sự hài lòng và lòng trung thành của khách hàng bên ngoài, doanh nghiệp cần đầu tư bắt đầu từ đâu?",
            "options": [
              {
                "id": "a",
                "text": "Chất lượng môi trường làm việc nội bộ, công cụ hỗ trợ và sự hài lòng, gắn bó của đội ngũ nhân viên"
              },
              {
                "id": "b",
                "text": "Cắt giảm toàn bộ phúc lợi nhân viên để dồn tiền khuyến mãi"
              },
              {
                "id": "c",
                "text": "Chỉ treo thật nhiều khẩu hiệu phục vụ trong văn phòng"
              },
              {
                "id": "d",
                "text": "Phạt nặng nhân viên mỗi khi cuộc gọi hỗ trợ kéo dài trên 90 giây"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nhân viên được hỗ trợ và tôn trọng sẽ tạo ra chất lượng dịch vụ xuất sắc, từ đó thúc đẩy lòng trung thành khách hàng và lợi nhuận."
          },
          {
            "id": "crm_q06_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6",
            "content": "Một khách hàng gọi điện phản ánh nhận nhầm cỡ giày đặt trực tuyến và đang rất nóng giận vì cần mang đi dự tiệc tối nay. Nhân viên CSKH nên xử lý theo trình tự nào?",
            "options": [
              {
                "id": "a",
                "text": "Lắng nghe không ngắt lời, thấu cảm sự gấp gáp, xin lỗi đại diện công ty, lập tức điều xe giao hỏa tốc đúng cỡ miễn phí trong 2 giờ và báo bộ phận kho kiểm tra lỗi đóng gói"
              },
              {
                "id": "b",
                "text": "Ngắt lời giải thích rằng lỗi do bên kho chứ không phải lỗi của bộ phận CSKH"
              },
              {
                "id": "c",
                "text": "Yêu cầu khách tự đóng gói gửi bưu điện chờ 7 ngày làm việc mới xem xét đổi"
              },
              {
                "id": "d",
                "text": "Tranh cãi khẳng định khách tự đặt nhầm cỡ trên website"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Áp dụng trọn vẹn quy trình HEARD kết hợp giải pháp nhanh giải tỏa đúng nỗi đau cấp bách sẽ biến sự cố thành trải nghiệm đáng nhớ."
          },
          {
            "id": "crm_q06_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6",
            "content": "Tại một chuỗi cửa hàng bán lẻ, khách hàng thường phàn nàn rằng mỗi khi cần đổi sản phẩm lỗi trị giá 150.000đ, nhân viên quầy phải chờ quản lý vùng duyệt mất 3 ngày. Giải pháp tổ chức nào cải thiện trải nghiệm nhanh nhất?",
            "options": [
              {
                "id": "a",
                "text": "Áp dụng Trao quyền tuyến đầu (Frontline Empowerment): cho phép nhân viên/cửa hàng trưởng tự duyệt đổi trả ngay tại chỗ cho đơn lỗi dưới ngưỡng 500.000đ kèm quy trình hậu kiểm minh bạch"
              },
              {
                "id": "b",
                "text": "Tăng thêm 2 cấp phê duyệt nữa để kiểm soát chặt hơn"
              },
              {
                "id": "c",
                "text": "Bỏ hẳn chính sách đổi trả sản phẩm lỗi"
              },
              {
                "id": "d",
                "text": "Yêu cầu khách hàng viết đơn tay nộp tại trụ sở chính"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trao quyền trong khung hạn mức rõ ràng giúp giảm mạnh thời gian chờ đợi (giảm CES) và tăng mạnh sự hài lòng của khách hàng."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i07_art1",
      "moduleId": "crm_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.1: Thực hành Mô hình IDIC & Xây dựng Chân dung Khách hàng Mục tiêu (Buyer Persona)",
      "summary": "Hướng dẫn thực chiến 4 bước Mô hình IDIC (Peppers & Rogers) và phương pháp xây dựng Buyer Persona chi tiết gắn với nỗi đau (Pain Points) và động lực mua hàng (CLO3).",
      "contentText": "## 1. Mô hình IDIC — Khung Triển khai CRM Thực tiễn (Peppers & Rogers — CLO3)\n\n**Mô hình IDIC** là công cụ trung tâm trong 6 tuần thực hành của Đề cương 079430, chia quá trình xây dựng quan hệ 1-1 bền vững với khách hàng thành **4 bước logic** gồm 2 bước *Phân tích nội bộ* và 2 bước *Hành động tương tác*:\n\n1. **Identify (Nhận diện khách hàng):** Thu thập thông tin để nhận diện chính xác từng khách hàng (tên, thông tin liên hệ, lịch sử giao dịch, thói quen kênh) trên mọi điểm chạm Online lẫn Offline.\n2. **Differentiate (Phân biệt khách hàng):** Phân loại khách hàng theo hai trục cốt lõi: **Giá trị đối với doanh nghiệp** (MVC, MGC, BZs — Chương 2) và **Nhu cầu khác biệt** (khách nhạy cảm giá, khách ưu tiên tốc độ, khách ưu tiên chất lượng cao cấp).\n3. **Interact (Tương tác thông minh):** Thiết kế cuộc đối thoại hai chiều tiết kiệm thời gian và tạo giá trị (hỏi đúng câu hỏi, ghi nhớ lịch sử tương tác trước đó để mỗi lần tiếp xúc đều sâu sắc hơn lần trước).\n4. **Customize (Cá nhân hóa sản phẩm & trải nghiệm):** Điều chỉnh sản phẩm, gói dịch vụ, nội dung truyền thông, ưu đãi và nút kêu gọi hành động (**CTA**) sát với nhu cầu riêng của từng phân khúc hoặc cá nhân.\n\n### 2. Phương pháp Xây dựng Chân dung Khách hàng Mục tiêu (Buyer Persona)\n\nTrong Hoạt động thực hành 1.2 (Tuần 8), **Buyer Persona** là bản phác họa bán hư cấu nhưng **dựa trên dữ liệu quan sát và phỏng vấn thực tế** về một khách hàng điển hình đại diện cho phân khúc mục tiêu. Một hồ sơ Buyer Persona đạt chuẩn gồm **6 khối thông tin**:\n\n| Khối thông tin Persona | Nội dung cần khắc họa cụ thể |\n| :--- | :--- |\n| **1. Nhân khẩu học** | Tên đại diện, độ tuổi, giới tính, nghề nghiệp, mức thu nhập, khu vực sinh sống, trình độ học vấn |\n| **2. Bối cảnh & Lối sống** | Thói quen hằng ngày, mạng xã hội hay dùng (TikTok, Facebook, Zalo, YouTube), khung giờ online |\n| **3. Mục tiêu & Động lực (Goals)** | Họ thực sự muốn đạt được điều gì khi tìm mua sản phẩm/dịch vụ của ngành hàng này? |\n| **4. Nỗi đau & Rào cản (Pain Points)** | Khó khăn, sự bực bội hay nỗi sợ lớn nhất của họ (sợ hàng giả, ngại chờ lâu, giá không minh bạch...)? |\n| **5. Tiêu chí ra quyết định** | Yếu tố nào khiến họ chốt mua (đánh giá 5 sao, bạn bè giới thiệu, chính sách đổi trả, tư vấn tận tâm)? |\n| **6. Thông điệp & Kênh tiếp cận** | Tông giọng giao tiếp phù hợp và lời kêu gọi hành động (CTA) đánh trúng động lực của họ |\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Hồ sơ Buyer Persona cho chuỗi quán ăn lành mạnh (Healthy Food)**\n> - **Tên đại diện:** *Chị Minh Thư — 27 tuổi, Chuyên viên Marketing tại Quận 1, TP.HCM, thu nhập 18 triệu/tháng*.\n> - **Mục tiêu:** Ăn trưa lành mạnh giữ vóc dáng, đủ năng lượng làm việc buổi chiều mà không phải tự nấu nướng.\n> - **Nỗi đau (Pain Points):** Đồ ăn văn phòng nhiều dầu mỡ; các quán healthy khác giao hàng trễ giờ nghỉ trưa (12h30 mới tới) và thực đơn nhàm chán lặp đi lặp lại.\n> - **Ứng dụng IDIC — Customize:** Thiết kế gói *Combo Tuần 5 Bữa không trùng lặp*, cam kết giao trước 11h45 qua Zalo Mini App, ghi rõ lượng Calo trên nắp hộp và gửi tin nhắn chọn thực đơn tuần sau vào sáng thứ Sáu.\n\n> [!TIP]\n> **Đừng \"tưởng tượng\" Buyer Persona trong phòng kín — hãy phỏng vấn ít nhất 5 khách hàng thật**\n> Giá trị của Buyer Persona nằm ở những **câu nói nguyên văn (Quotes)** và nỗi đau thực sự thu được từ quan sát cửa hàng, đọc bình luận 1–3 sao của đối thủ và trò chuyện trực tiếp với khách hàng.\n> Nguồn: [HubSpot Academy — Creating Buyer Personas](https://academy.hubspot.com/).\n\n> [!WARNING]\n> **Tránh xây dựng Persona quá chung chung kiểu \"Tất cả mọi người từ 18–55 tuổi\"**\n> Một chân dung đại diện cho \"tất cả mọi người\" thực chất không thuyết phục được ai cả. Hãy chọn **1–2 phân khúc cốt lõi có giá trị cao nhất (MVC/MGC)** và mô tả thật sắc nét, cụ thể.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i07_art2",
      "moduleId": "crm_m07",
      "itemType": "ARTICLE",
      "title": "Bài 7.2: Thiết kế Sơ đồ Hành trình Khách hàng (Customer Journey Map — CJM) & Chiến lược CTA",
      "summary": "Cấu trúc 5 giai đoạn của Customer Journey Map (Trước mua – Trong mua – Sau mua), nhận diện Điểm chạm (Touchpoints) & Khoảnh khắc Sự thật (Moments of Truth) và thiết kế CTA.",
      "contentText": "## 1. Sơ đồ Hành trình Khách hàng (Customer Journey Map — CJM)\n\n**Sơ đồ Hành trình Khách hàng (CJM)** là bản đồ trực quan mô tả toàn bộ trải nghiệm, hành động, suy nghĩ và **đường cong cảm xúc** của khách hàng từ khi chưa biết đến thương hiệu cho đến khi trở thành người ủng hộ trung thành. Theo Hoạt động thực hành 2.1 & 2.2 (Tuần 9–10 của Đề cương 079430), CJM được chia làm **2 chặng lớn gồm 5 giai đoạn**:\n\n- **Chặng 1 — Giai đoạn Trước mua (Pre-Purchase):**\n  1. *Nhận biết (Awareness):* Khách hàng gặp vấn đề và lần đầu thấy thương hiệu qua TikTok, Facebook, Google Search, bảng hiệu hay lời giới thiệu bạn bè.\n  2. *Cân nhắc (Consideration):* Khách hàng vào Website, đọc bình luận đánh giá, nhắn tin hỏi tư vấn hoặc ghé cửa hàng xem thử sản phẩm.\n- **Chặng 2 — Giai đoạn Trong & Sau mua (Purchase & Post-Purchase):**\n  3. *Chuyển đổi / Mua hàng (Purchase/Conversion):* Đặt hàng, thanh toán, nhận hàng hoặc trải nghiệm dịch vụ trực tiếp.\n  4. *Giữ chân & Chăm sóc (Retention/Service):* Sử dụng sản phẩm, nhận hướng dẫn sử dụng, hỗ trợ bảo hành, tích điểm thành viên.\n  5. *Chia sẻ & Lan tỏa (Advocacy):* Viết đánh giá 5 sao, chia sẻ trải nghiệm lên mạng xã hội và giới thiệu bạn bè.\n\n### 2. Ma trận Thiết kế CJM, Khoảnh khắc Sự thật (Moments of Truth) & Nút Kêu gọi Hành động (CTA)\n\nTrên mỗi giai đoạn, nhóm thực hành phân tích **5 lớp thông tin** (*Hành động khách hàng → Điểm chạm Online/Offline → Cảm xúc & Nỗi đau → Cơ hội cải tiến CRM → CTA phù hợp*):\n\n| Giai đoạn CJM | Điểm chạm tiêu biểu (Online / Offline) | Điểm đau thường gặp (Pain Point) | Nút Kêu gọi Hành động (CTA) hiệu quả |\n| :--- | :--- | :--- | :--- |\n| **1. Nhận biết** | Video ngắn TikTok/Reels, bài chia sẻ cộng đồng, mặt tiền cửa hàng | Thông điệp mờ nhạt, không thấy lợi ích khác biệt | *\"Khám phá ngay\"*, *\"Làm bài test 60 giây miễn phí\"* |\n| **2. Cân nhắc** | Website, Fanpage Inbox, Review Google Maps, nhân viên tư vấn | Trả lời tin nhắn chậm (> 2 giờ), giá không minh bạch | *\"Nhận báo giá chi tiết\"*, *\"Đặt lịch trải nghiệm thử\"* |\n| **3. Chuyển đổi** | Giỏ hàng Web/App, quầy thu ngân POS, đơn vị giao hàng | Quy trình thanh toán rườm rà nhiều bước, phí ship ẩn | *\"Đặt ngay — Miễn phí đổi trả 7 ngày\"*, *\"Thanh toán 1 chạm\"* |\n| **4. Giữ chân** | Tin nhắn Zalo ZNS, Email hướng dẫn, tổng đài CSKH, thẻ hội viên | Bỏ quên khách sau khi thu tiền, khó liên hệ bảo hành | *\"Kích hoạt bảo hành QR\"*, *\"Đổi điểm nhận ưu đãi VIP\"* |\n| **5. Chia sẻ** | Đánh giá sàn TMĐT, Google Review, chương trình Referral | Không có động lực hay hướng dẫn rõ để chia sẻ | *\"Giới thiệu bạn bè — Cùng nhận ngay 100.000đ\"* |\n\n**Khoảnh khắc Sự thật (Moments of Truth — MOT)** là những điểm chạm mang tính bước ngoặt quyết định khách hàng sẽ yêu mến hay rời bỏ thương hiệu (ví dụ: 30 giây đầu bước vào cửa hàng, giây phút mở hộp hàng giao tới, hay cách xử lý khi có khiếu nại).\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Tối ưu Khoảnh khắc Sự thật nhờ vẽ CJM tại phòng khám nha khoa**\n> Khi vẽ CJM đầy đủ 5 giai đoạn, nhóm sinh viên phát hiện cảm xúc khách hàng tụt sâu nhất ở **hai điểm chạm**: (1) *Giai đoạn Cân nhắc* — Fanpage trả lời bảng giá chung chung *\"Inbox ạ\"* khiến 40% khách bỏ đi; (2) *Giai đoạn Sau mua* — khách niềng răng thường quên lịch tái khám định kỳ. Nhóm đề xuất công khai bảng giá minh bạch kèm nút CTA *\"Đặt lịch chụp phim tư vấn miễn phí\"* và kích hoạt tin nhắn nhắc lịch tái khám tự động qua Zalo ZNS kèm video hướng dẫn chăm sóc răng. Tỷ lệ đặt hẹn tăng 35% và tỷ lệ tái khám đúng hẹn đạt 92%.\n\n> [!TIP]\n> **Nguyên tắc \"Một điểm chạm — Một CTA rõ ràng nhất\"**\n> Đừng đặt cùng lúc 5 nút kêu gọi hành động cạnh tranh nhau trên cùng một màn hình hay tin nhắn. Mỗi điểm chạm chỉ nên dẫn dắt khách hàng thực hiện **1 bước tiếp theo dễ dàng nhất** phù hợp với đúng giai đoạn tâm lý của họ trong CJM.\n> Nguồn: [OpenStax — Principles of Marketing: Mapping the Customer Journey](https://openstax.org/details/books/principles-marketing).\n\n> [!WARNING]\n> **Đừng dừng CJM ở thời điểm khách hàng \"Trả tiền xong\"**\n> Rất nhiều bản CJM của sinh viên chỉ vẽ đến bước thanh toán là kết thúc. Trong CRM, **giai đoạn Sau mua (Retention & Advocacy)** mới là nơi tạo ra 70% giá trị vòng đời khách hàng (CLV) và nguồn giới thiệu miễn phí bền vững nhất.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=v6EWN4EjHM0",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i07_vid1",
      "moduleId": "crm_m07",
      "itemType": "VIDEO",
      "title": "Video 7.1: How To Create a Buyer Persona (HubSpot Marketing)",
      "summary": "Hướng dẫn từng bước nghiên cứu dữ liệu thật, phỏng vấn khách hàng và xây dựng hồ sơ Buyer Persona ứng dụng vào hành trình khách hàng.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 7,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i07_fc",
      "moduleId": "crm_m07",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 7: IDIC, Buyer Persona & Customer Journey Map (6 thẻ)",
      "summary": "Ôn nhanh 4 bước IDIC, Buyer Persona, Pain Points, CJM 5 giai đoạn, Moments of Truth và thiết kế CTA.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "crm_fc7_1",
            "front": "4 bước của Mô hình IDIC (Peppers & Rogers)",
            "back": "Identify (Nhận diện) – Differentiate (Phân biệt) – Interact (Tương tác) – Customize (Cá nhân hóa)."
          },
          {
            "id": "crm_fc7_2",
            "front": "Chân dung Khách hàng (Buyer Persona)",
            "back": "Hồ sơ mô tả chi tiết khách hàng điển hình dựa trên dữ liệu thực tế (nhân khẩu học, mục tiêu, nỗi đau, tiêu chí chọn mua)."
          },
          {
            "id": "crm_fc7_3",
            "front": "5 giai đoạn chuẩn của Sơ đồ Hành trình Khách hàng (CJM)",
            "back": "Nhận biết (Awareness) → Cân nhắc (Consideration) → Mua hàng (Purchase) → Giữ chân (Retention) → Chia sẻ (Advocacy)."
          },
          {
            "id": "crm_fc7_4",
            "front": "Điểm chạm Khách hàng (Touchpoints)",
            "back": "Mọi điểm tiếp xúc trực tiếp (cửa hàng, nhân viên, sản phẩm) hoặc trực tuyến (Web, App, Facebook, Zalo, Email) giữa khách và thương hiệu."
          },
          {
            "id": "crm_fc7_5",
            "front": "Khoảnh khắc Sự thật (Moments of Truth — MOT)",
            "back": "Những điểm chạm then chốt có tác động mạnh nhất lên cảm xúc, quyết định liệu khách hàng sẽ gắn bó hay rời bỏ thương hiệu."
          },
          {
            "id": "crm_fc7_6",
            "front": "Nguyên tắc thiết kế CTA theo giai đoạn CJM",
            "back": "Mỗi điểm chạm chọn 1 lời kêu gọi hành động (CTA) rõ ràng, ít rào cản, khớp đúng mức độ sẵn sàng của khách hàng ở giai đoạn đó."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i07_assign",
      "moduleId": "crm_m07",
      "itemType": "ASSIGNMENT",
      "title": "Tiểu luận Nhóm Cuối kỳ (50%): Chiến lược Quản trị Quan hệ Khách hàng (CRM) cho Doanh nghiệp Thực tế (RUB019b)",
      "summary": "Báo cáo tiểu luận nhóm (3.000–4.500 từ) tổng hợp hoàn chỉnh chiến lược CRM từ phân khúc IDIC – Buyer Persona – CJM đến quản trị dữ liệu và giải quyết xung đột (CLO1–CLO6).",
      "contentText": "### Yêu cầu Tiểu luận Nhóm Cuối kỳ (Trọng số 50% • RUB019b)\n\n**Chuẩn đầu ra đánh giá:** CLO1, CLO2, CLO3, CLO4, CLO5, CLO6.  \n**Mức dùng AI: AI-1** — Nhóm được phép dùng AI tạo sinh ở mức gợi ý dàn ý, kiểm tra công thức CLV/RFM/NPS và rà soát lỗi chính tả; toàn bộ dữ liệu quan sát doanh nghiệp thực tế, chân dung Buyer Persona, sơ đồ CJM đa kênh, phân tích dữ liệu – xung đột và kiến nghị chiến lược phải do nhóm tự biên soạn trung thực, trích dẫn nguồn minh bạch theo chuẩn APA 7 và đính kèm bảng phân công tỷ lệ đóng góp thành viên.\n\n#### Cấu trúc Báo cáo Tiểu luận chuẩn (3.000–4.500 từ)\n1. **Chương 1 — Tổng quan Doanh nghiệp & Hiện trạng CRM (CLO1, CLO2):** Hồ sơ thương hiệu mục tiêu, đánh giá 4 loại hình CRM hiện có và phân loại nhóm khách hàng theo giá trị hiện tại – tiềm năng (CLV/RFM).\n2. **Chương 2 — Phân khúc Khách hàng theo Mô hình IDIC & Chân dung Buyer Persona (CLO3):** Áp dụng bước Identify & Differentiate, trình bày chi tiết ít nhất 01–02 Buyer Persona có dẫn chứng quan sát thực tế.\n3. **Chương 3 — Sơ đồ Hành trình Khách hàng (CJM) & Chiến lược Tương tác – CTA (CLO3):** Vẽ hoàn chỉnh CJM Online & Offline đủ 5 giai đoạn (Trước mua – Trong mua – Sau mua), chỉ rõ Moments of Truth, đường cong cảm xúc và đề xuất chiến lược tương tác – cá nhân hóa – CTA cho từng nhóm.\n4. **Chương 4 — Quản trị Dữ liệu, Tự động hóa (e-CRM/AI) & Giải quyết Xung đột (CLO4, CLO5):** Đánh giá phương thức thu thập dữ liệu (đối chiếu Nghị định 13/2023/NĐ-CP), đề xuất giải pháp SFA/MA/Zalo OA, thiết lập quy trình xử lý xung đột HEARD và 9 nguyên tắc văn hóa dịch vụ.\n5. **Kết luận & Kiến nghị Triển khai (CLO6):** Bộ KPI đo lường hiệu quả (CSAT, NPS, CES, CRR, CLV/CAC) và lộ trình triển khai thí điểm 6 tháng.\n\n#### Thang điểm đánh giá theo Rubric RUB019b (5 tiêu chí — Tổng 100%)\n- **Xác định phân khúc và chân dung khách hàng mục tiêu theo mô hình IDIC (25% — CLO3).**\n- **Xây dựng hành trình khách hàng (CJM), các điểm chạm và đề xuất chiến lược tương tác, CTA (20% — CLO3).**\n- **Đánh giá phương thức thu thập dữ liệu, quy trình giải quyết xung đột và duy trì sự hài lòng (25% — CLO4).**\n- **Thu thập thông tin thực tế khách quan, trung thực; tôn trọng khách hàng, nhân viên & doanh nghiệp (15% — CLO5).**\n- **Chủ động tự học, nộp đúng hạn và hoàn thiện báo cáo theo góp ý (15% — CLO6).**",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "1. Xác định phân khúc và chân dung khách hàng mục tiêu theo mô hình IDIC (CLO3)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "1. Xác định phân khúc và chân dung khách hàng mục tiêu theo mô hình IDIC (CLO3)"
          },
          {
            "criterion": "2. Xây dựng hành trình khách hàng (CJM), các điểm chạm & chiến lược tương tác, CTA (CLO3)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "2. Xây dựng hành trình khách hàng (CJM), các điểm chạm & chiến lược tương tác, CTA (CLO3)"
          },
          {
            "criterion": "3. Đánh giá phương thức thu thập dữ liệu, quy trình giải quyết xung đột & duy trì hài lòng (CLO4)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "3. Đánh giá phương thức thu thập dữ liệu, quy trình giải quyết xung đột & duy trì hài lòng (CLO4)"
          },
          {
            "criterion": "4. Thu thập thông tin thực tế khách quan, trung thực; tuân thủ đạo đức quan sát (CLO5)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "4. Thu thập thông tin thực tế khách quan, trung thực; tuân thủ đạo đức quan sát (CLO5)"
          },
          {
            "criterion": "5. Chủ động tự học, nộp đúng hạn và hoàn thiện báo cáo theo góp ý (CLO6)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "5. Chủ động tự học, nộp đúng hạn và hoàn thiện báo cáo theo góp ý (CLO6)"
          }
        ]
      },
      "estimatedMinutes": 90,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i07_quiz",
      "moduleId": "crm_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 7: Thực hành IDIC, Persona & CJM (6 câu • 10 phút)",
      "summary": "Kiểm tra kỹ năng vận dụng Mô hình IDIC, thiết kế Buyer Persona và Sơ đồ Hành trình Khách hàng (CLO3, CLO4, CLO5, CLO6).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "crm_q07_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7",
            "content": "Bốn chữ cái trong Mô hình triển khai CRM nổi tiếng IDIC (Peppers & Rogers) lần lượt đại diện cho 4 bước nào?",
            "options": [
              {
                "id": "a",
                "text": "Identify (Nhận diện) – Differentiate (Phân biệt) – Interact (Tương tác) – Customize (Cá nhân hóa)"
              },
              {
                "id": "b",
                "text": "Input – Design – Invest – Control"
              },
              {
                "id": "c",
                "text": "Inspect – Deliver – Invoice – Close"
              },
              {
                "id": "d",
                "text": "Initiate – Develop – Implement – Check"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "IDIC gồm 2 bước phân tích (Identify, Differentiate) và 2 bước hành động tạo giá trị 1-1 (Interact, Customize)."
          },
          {
            "id": "crm_q07_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7",
            "content": "Những điểm chạm mang tính bước ngoặt có tác động mạnh nhất lên cảm xúc, quyết định khách hàng sẽ yêu mến hay rời bỏ thương hiệu được gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Khoảnh khắc Sự thật (Moments of Truth — MOT)"
              },
              {
                "id": "b",
                "text": "Ốc đảo dữ liệu (Data Silos)"
              },
              {
                "id": "c",
                "text": "Chi phí cố định gián tiếp"
              },
              {
                "id": "d",
                "text": "Thỏa thuận SLA nội bộ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Moments of Truth là các điểm chạm quyết định ấn tượng cốt lõi (lần đầu trải nghiệm, nhận hàng, xử lý khiếu nại)."
          },
          {
            "id": "crm_q07_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7",
            "content": "Tại sao hồ sơ Chân dung Khách hàng (Buyer Persona) cần được xây dựng dựa trên quan sát và phỏng vấn khách hàng thật thay vì ngồi tưởng tượng trong văn phòng?",
            "options": [
              {
                "id": "a",
                "text": "Vì giúp nắm bắt chính xác nỗi đau thực tế (Pain Points), động lực và ngôn ngữ thật của khách hàng thay vì suy đoán chủ quan"
              },
              {
                "id": "b",
                "text": "Vì chỉ cần biết tuổi tác là đủ thiết kế toàn bộ chiến lược CRM"
              },
              {
                "id": "c",
                "text": "Để mô tả chung chung áp dụng cho tất cả mọi người từ 18 đến 65 tuổi"
              },
              {
                "id": "d",
                "text": "Vì khách hàng thật không bao giờ có nỗi đau khi mua hàng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Dữ liệu thực tế từ phỏng vấn và quan sát đảm bảo chiến lược tương tác và thông điệp đánh trúng nhu cầu thật."
          },
          {
            "id": "crm_q07_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 7",
            "content": "Vì sao một Sơ đồ Hành trình Khách hàng (CJM) chuẩn CRM không được dừng lại ở bước khách hàng thanh toán xong?",
            "options": [
              {
                "id": "a",
                "text": "Vì giai đoạn Sau mua (Sử dụng, Giữ chân, Hỗ trợ & Chia sẻ) mới là nơi tạo ra phần lớn giá trị vòng đời (CLV) và khách hàng mới qua truyền miệng"
              },
              {
                "id": "b",
                "text": "Vì giai đoạn Trước mua không có bất kỳ điểm chạm trực tuyến nào"
              },
              {
                "id": "c",
                "text": "Vì khách hàng không bao giờ gặp sự cố sau khi đã nhận hàng"
              },
              {
                "id": "d",
                "text": "Vì nút kêu gọi hành động (CTA) chỉ dùng được trước khi thanh toán"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "CRM đặt trọng tâm vào mối quan hệ dài hạn; trải nghiệm sau mua quyết định tỷ lệ giữ chân (CRR) và chỉ số NPS."
          },
          {
            "id": "crm_q07_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7",
            "content": "Một trung tâm yoga đang ở giai đoạn \"Cân nhắc\" (Consideration) trên CJM, nơi khách hàng lần đầu ghé website còn băn khoăn lớp học có phù hợp thể lực của mình hay không. Nút CTA nào hiệu quả nhất tại điểm chạm này?",
            "options": [
              {
                "id": "a",
                "text": "Đăng ký 01 buổi tập thử miễn phí kèm đánh giá thể lực cá nhân"
              },
              {
                "id": "b",
                "text": "Đóng ngay học phí gói trọn năm 24 triệu không hoàn lại"
              },
              {
                "id": "c",
                "text": "Đọc điều lệ thành lập doanh nghiệp dài 30 trang"
              },
              {
                "id": "d",
                "text": "Không đặt bất kỳ nút hành động hay thông tin liên hệ nào"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ở giai đoạn Cân nhắc, CTA rủi ro thấp giải quyết trực tiếp nỗi băn khoăn của khách hàng giúp chuyển đổi mượt mà nhất."
          },
          {
            "id": "crm_q07_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7",
            "content": "Khi thực hiện bài tập quan sát thực tế tại cửa hàng bán lẻ cho môn CRM, nhóm sinh viên cần tuân thủ nguyên tắc đạo đức nào (CLO5)?",
            "options": [
              {
                "id": "a",
                "text": "Quan sát khách quan, trung thực số liệu, xin phép trước khi quay phim/chụp ảnh nhân viên hoặc khách hàng và không làm ảnh hưởng hoạt động kinh doanh"
              },
              {
                "id": "b",
                "text": "Tự bịa số liệu khảo sát 200 khách hàng tại nhà mà không cần đi thực tế"
              },
              {
                "id": "c",
                "text": "Quay lén khuôn mặt khách hàng đang bức xúc rồi đăng công khai lên mạng xã hội"
              },
              {
                "id": "d",
                "text": "Cố tình gây sự với nhân viên bán hàng để thử phản ứng của họ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tính trung thực khoa học và tôn trọng quyền riêng tư của khách hàng, nhân viên doanh nghiệp là chuẩn mực đạo đức bắt buộc (CLO5)."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_crm_079430",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "crm_i07_final_quiz",
      "moduleId": "crm_m07",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (15 câu bao phủ 7 Chương & 6 CLOs • 20 phút)",
      "summary": "Đề tổng hợp toàn khóa Quản trị quan hệ khách hàng (079430) kiểm tra đủ 3 mức nhận thức và 6 CLOs.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "crm_qf_01",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1",
            "content": "Loại hình CRM nào chịu trách nhiệm tự động hóa các quy trình tương tác hàng ngày như Bán hàng (SFA), Marketing (MA) và Dịch vụ khách hàng?",
            "options": [
              {
                "id": "a",
                "text": "CRM Vận hành (Operational CRM)"
              },
              {
                "id": "b",
                "text": "CRM Phân tích (Analytical CRM)"
              },
              {
                "id": "c",
                "text": "Quản trị tồn kho nhà máy"
              },
              {
                "id": "d",
                "text": "Kế toán kiểm toán nội bộ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Operational CRM số hóa và tự động hóa các quy trình tiếp xúc khách hàng trực tiếp của Sales, Marketing và Service."
          },
          {
            "id": "crm_qf_02",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2",
            "content": "Theo Quy luật Pareto (80/20) trong quản trị danh mục khách hàng, nhận định nào sau đây phản ánh đúng bản chất?",
            "options": [
              {
                "id": "a",
                "text": "Khoảng 20% khách hàng giá trị nhất thường đóng góp tới 70–80% tổng lợi nhuận của doanh nghiệp"
              },
              {
                "id": "b",
                "text": "100% khách hàng đều đóng góp mức lợi nhuận bằng nhau tuyệt đối"
              },
              {
                "id": "c",
                "text": "80% doanh thu luôn đến từ khách hàng chưa từng mua lần nào"
              },
              {
                "id": "d",
                "text": "Doanh nghiệp chỉ nên giữ lại 20% nhân viên chăm sóc khách hàng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quy luật Pareto giải thích vì sao doanh nghiệp cần phân tầng giá trị (MVC, MGC) để tập trung nguồn lực chăm sóc hiệu quả."
          },
          {
            "id": "crm_qf_03",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3",
            "content": "Trong 5 quy trình của Khung Chiến lược CRM (Payne & Frow), quy trình nào bảo đảm trải nghiệm thống nhất giữa cửa hàng vật lý, website, ứng dụng và tổng đài?",
            "options": [
              {
                "id": "a",
                "text": "Quy trình Tích hợp Đa kênh (Multichannel / Omnichannel Integration)"
              },
              {
                "id": "b",
                "text": "Quy trình sản xuất nguyên vật liệu"
              },
              {
                "id": "c",
                "text": "Quy trình tuyển dụng nhân sự kế toán"
              },
              {
                "id": "d",
                "text": "Quy trình thanh lý tài sản cố định"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tích hợp đa kênh đảm bảo khách hàng chuyển đổi mượt mà giữa các kênh Online và Offline mà không bị đứt gãy dữ liệu."
          },
          {
            "id": "crm_qf_04",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4",
            "content": "Dữ liệu khách hàng do chính doanh nghiệp tự thu thập trực tiếp từ các kênh sở hữu của mình (Website, App, POS, Zalo OA) được gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "First-Party Data"
              },
              {
                "id": "b",
                "text": "Third-Party Data"
              },
              {
                "id": "c",
                "text": "Dữ liệu ẩn danh bên ngoài"
              },
              {
                "id": "d",
                "text": "Dữ liệu sao chép trái phép"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "First-Party Data là tài sản dữ liệu trực tiếp do doanh nghiệp sở hữu và kiểm soát hợp pháp trên các kênh của mình."
          },
          {
            "id": "crm_qf_05",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 7",
            "content": "Trong Mô hình IDIC, hai bước đầu tiên (Identify & Differentiate) thuộc nhóm hoạt động nào?",
            "options": [
              {
                "id": "a",
                "text": "Nhóm hoạt động Phân tích & Thấu hiểu khách hàng nội bộ trước khi triển khai tương tác cá nhân hóa"
              },
              {
                "id": "b",
                "text": "Nhóm hoạt động đóng dự án và thanh lý hợp đồng"
              },
              {
                "id": "c",
                "text": "Nhóm hoạt động sản xuất bao bì sản phẩm"
              },
              {
                "id": "d",
                "text": "Nhóm hoạt động chỉ áp dụng cho công ty không có khách hàng"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Identify và Differentiate là nền tảng phân tích dữ liệu giúp hai bước hành động (Interact, Customize) đạt hiệu quả chính xác."
          },
          {
            "id": "crm_qf_06",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1",
            "content": "Vì sao việc tăng tỷ lệ giữ chân khách hàng thêm 5% lại có thể giúp doanh nghiệp tăng lợi nhuận mạnh mẽ (25%–95% theo Bain & Company)?",
            "options": [
              {
                "id": "a",
                "text": "Vì khách hàng cũ có chi phí phục vụ thấp hơn, chi tiêu tăng dần theo thời gian, ít nhạy cảm giá hơn và thường giới thiệu thêm khách mới miễn phí"
              },
              {
                "id": "b",
                "text": "Vì giữ chân khách hàng cũ không cần tốn bất kỳ chi phí chất lượng sản phẩm nào"
              },
              {
                "id": "c",
                "text": "Vì doanh nghiệp có thể tăng giá gấp 5 lần đối với khách hàng trung thành"
              },
              {
                "id": "d",
                "text": "Vì khách hàng mới không bao giờ tạo ra doanh thu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hiệu ứng cộng gộp từ tiết kiệm CAC, tăng tần suất/giá trị đơn hàng và giá trị giới thiệu (Referral) tạo ra biên lợi nhuận vượt trội từ khách trung thành."
          },
          {
            "id": "crm_qf_07",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2",
            "content": "Tỷ số CLV / CAC nhỏ hơn 1 (CLV / CAC < 1) cảnh báo điều gì về mô hình kinh doanh của doanh nghiệp?",
            "options": [
              {
                "id": "a",
                "text": "Doanh nghiệp đang chi quá nhiều tiền để thu hút mỗi khách hàng mới so với tổng lợi nhuận khách hàng đó mang lại — càng mở rộng càng lỗ"
              },
              {
                "id": "b",
                "text": "Doanh nghiệp đang đạt hiệu quả sinh lời vượt chuẩn quốc tế"
              },
              {
                "id": "c",
                "text": "Doanh nghiệp cần tiếp tục tăng mạnh ngân sách quảng cáo đại trà mà không sửa tỷ lệ giữ chân"
              },
              {
                "id": "d",
                "text": "Khách hàng đang ở mức trung thành tuyệt đối"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Khi CLV < CAC, mỗi khách hàng mới mang lại giá trị ròng âm; doanh nghiệp cần tối ưu CAC hoặc cải thiện tỷ lệ giữ chân và biên lợi nhuận."
          },
          {
            "id": "crm_qf_08",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4",
            "content": "Vì sao \"Vệ sinh dữ liệu\" (Data Hygiene) phải là hoạt động định kỳ bắt buộc trong quản trị CSDL CRM?",
            "options": [
              {
                "id": "a",
                "text": "Vì dữ liệu khách hàng suy giảm tự nhiên 20–30% mỗi năm do đổi thông tin và trùng lặp hồ sơ; dữ liệu rác dẫn đến cá nhân hóa sai lệch và lãng phí ngân sách"
              },
              {
                "id": "b",
                "text": "Vì phần mềm CRM tự động xóa toàn bộ dữ liệu sau mỗi 30 ngày"
              },
              {
                "id": "c",
                "text": "Để tăng thêm số lượng bản ghi trùng lặp cho kho dữ liệu trông lớn hơn"
              },
              {
                "id": "d",
                "text": "Vì dữ liệu khách hàng một khi đã nhập thì không bao giờ thay đổi"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nguyên tắc Garbage In, Garbage Out: giữ dữ liệu sạch, chuẩn hóa và không trùng lặp là điều kiện tiên quyết để phân tích RFM/CLV và tự động hóa chính xác."
          },
          {
            "id": "crm_qf_09",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5",
            "content": "Thỏa thuận SLA giữa phòng Marketing và phòng Bán hàng (Smarketing SLA) giúp giải quyết điểm nghẽn nào trong vận hành CRM?",
            "options": [
              {
                "id": "a",
                "text": "Thống nhất tiêu chuẩn chất lượng Lead (SQL) và cam kết thời gian Sales phải phản hồi, xóa bỏ tình trạng đùn đẩy trách nhiệm giữa hai phòng ban"
              },
              {
                "id": "b",
                "text": "Tách biệt hoàn toàn dữ liệu giữa Marketing và Sales để hai bên không liên hệ nhau"
              },
              {
                "id": "c",
                "text": "Thay thế hoàn toàn nhu cầu lập kế hoạch ngân sách"
              },
              {
                "id": "d",
                "text": "Bắt buộc phòng Marketing phải tự đi giao hàng cho khách"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "SLA minh bạch biến Marketing và Sales thành một đội ngũ doanh thu thống nhất cùng chịu trách nhiệm trên tỷ lệ chuyển đổi cuối cùng."
          },
          {
            "id": "crm_qf_10",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6",
            "content": "Tại sao phần lớn khách hàng không hài lòng (khoảng 96%) lại chọn im lặng rời đi thay vì khiếu nại trực tiếp với doanh nghiệp?",
            "options": [
              {
                "id": "a",
                "text": "Vì họ ngại mất thời gian, thấy thủ tục phản ánh rườm rà hoặc không tin doanh nghiệp sẽ thực sự lắng nghe và khắc phục"
              },
              {
                "id": "b",
                "text": "Vì họ thực ra rất hài lòng với sản phẩm lỗi"
              },
              {
                "id": "c",
                "text": "Vì pháp luật không cho phép khách hàng gửi phản hồi"
              },
              {
                "id": "d",
                "text": "Vì họ không có bạn bè nào để chia sẻ trải nghiệm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hạ thấp rào cản góp ý và phản hồi nhanh chóng giúp doanh nghiệp lắng nghe sớm tiếng nói khách hàng trước khi họ rời bỏ trong im lặng."
          },
          {
            "id": "crm_qf_11",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2",
            "content": "Một chuỗi cửa hàng thú cưng nhận thấy nhóm khách hàng B hiện mới chỉ mua cát vệ sinh (giá trị hiện tại trung bình) nhưng nhà họ nuôi tới 3 chú mèo và đang mua thức ăn hạt, dịch vụ spa tại đối thủ. Nhóm B thuộc loại nào và chiến lược CRM nào phù hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Nhóm MGC (Most Growable Customers) — triển khai Cross-selling gói thức ăn hạt & thẻ spa để mở rộng Thị phần ví tiền (Share of Wallet)"
              },
              {
                "id": "b",
                "text": "Nhóm Below-Zeros (BZs) — cần cắt giảm tương tác ngay lập tức"
              },
              {
                "id": "c",
                "text": "Nhóm khách đã rời bỏ vĩnh viễn không có tiềm năng"
              },
              {
                "id": "d",
                "text": "Nhóm không cần cá nhân hóa bất kỳ ưu đãi nào"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nhóm B có nhu cầu chi tiêu lớn cho ngành hàng nhưng mới chi một phần nhỏ tại cửa hàng — đây là nhóm MGC có tiềm năng Cross-sell cực cao."
          },
          {
            "id": "crm_qf_12",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3",
            "content": "Một ứng dụng đặt vé xe khảo sát 400 khách hàng: 240 người chấm 9–10 điểm, 100 người chấm 7–8 điểm và 60 người chấm 0–6 điểm. Điểm NPS và hành động Closed-Loop ưu tiên nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "NPS = +45; chủ động liên hệ xử lý sự cố cho nhóm 60 Detractors (0–6 điểm) trong vòng 24 giờ và mời nhóm 240 Promoters tham gia chương trình giới thiệu bạn bè"
              },
              {
                "id": "b",
                "text": "NPS = +60; xóa bỏ phiếu của 60 người chấm điểm thấp"
              },
              {
                "id": "c",
                "text": "NPS = +15; ngừng toàn bộ hoạt động khảo sát khách hàng"
              },
              {
                "id": "d",
                "text": "NPS = -45; tăng giá vé thêm 20%"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "NPS = (240/400) - (60/400) = 60% - 15% = +45; Closed-Loop tập trung cứu nhóm Detractors và kích hoạt sức lan tỏa của Promoters."
          },
          {
            "id": "crm_qf_13",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4",
            "content": "Một công ty bảo hiểm thiết kế form đăng ký nhận cẩm nang tài chính miễn phí có sẵn ô tích chọn mặc định \"Tôi đồng ý nhận cuộc gọi tư vấn mỗi ngày\" và không có nút hủy đăng ký. Thiết kế này vi phạm chuẩn mực nào?",
            "options": [
              {
                "id": "a",
                "text": "Vi phạm nguyên tắc đồng ý tự nguyện (Explicit Opt-in) của Nghị định 13/2023/NĐ-CP và nguyên tắc Easy Opt-out trong đạo đức dữ liệu"
              },
              {
                "id": "b",
                "text": "Hoàn toàn chuẩn mực vì giúp công ty có thêm nhiều số điện thoại"
              },
              {
                "id": "c",
                "text": "Chỉ vi phạm nếu công ty đặt trụ sở ngoài Việt Nam"
              },
              {
                "id": "d",
                "text": "Là ví dụ tiêu biểu của chiến lược Zero-Party Data minh bạch"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ô tích sẵn (pre-ticked) không được coi là sự đồng ý hợp pháp; mọi hoạt động tiếp thị phải minh bạch Opt-in và cho phép hủy đăng ký dễ dàng."
          },
          {
            "id": "crm_qf_14",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6",
            "content": "Một khách hàng đăng bài phàn nàn trên hội nhóm cộng đồng vì đơn hàng mua làm quà tặng bị giao thiếu phụ kiện. Theo tinh thần Social CRM và quy trình HEARD, doanh nghiệp nên phản hồi thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Phản hồi công khai lịch sự ngay dưới bài đăng: xin lỗi chân thành, chủ động nhắn tin riêng lấy thông tin gửi bù hỏa tốc miễn phí kèm quà xin lỗi và rà soát lại khâu đóng gói"
              },
              {
                "id": "b",
                "text": "Báo cáo xóa bài đăng của khách hàng và chặn tài khoản của họ"
              },
              {
                "id": "c",
                "text": "Đưa nhiều tài khoản ảo vào bình luận khẳng định khách hàng cố tình dựng chuyện"
              },
              {
                "id": "d",
                "text": "Im lặng hoàn toàn chờ bài đăng tự trôi sau vài tuần"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Xử lý công khai minh bạch, tận tâm và nhanh chóng không chỉ giữ lại khách hàng đó mà còn chứng minh uy tín thương hiệu trước hàng nghìn người đang theo dõi."
          },
          {
            "id": "crm_qf_15",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 7",
            "content": "Khi vẽ Sơ đồ Hành trình Khách hàng (CJM) cho một thương hiệu thời trang đa kênh, nhóm phát hiện khách xem sản phẩm trên TikTok rất thích nhưng khi bấm vào Website đặt hàng trên điện thoại phải đăng ký tài khoản qua 6 bước rườm rà nên 65% thoát ngang. Đây là lỗi ở giai đoạn nào và giải pháp CRM ưu tiên nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Điểm nghẽn ở giai đoạn Chuyển đổi (Purchase); giải pháp là rút gọn thanh toán 1 chạm / cho phép mua không cần tạo tài khoản (Guest Checkout) kết hợp kịch bản nhắc giỏ hàng bỏ quên"
              },
              {
                "id": "b",
                "text": "Lỗi ở giai đoạn Chia sẻ sau mua; chỉ cần tăng thêm số bước đăng ký tài khoản lên 10 bước"
              },
              {
                "id": "c",
                "text": "Không phải lỗi trải nghiệm vì khách hàng thực sự có nhu cầu sẽ kiên nhẫn điền 6 bước"
              },
              {
                "id": "d",
                "text": "Gỡ bỏ hoàn toàn kênh TikTok để khách không bấm vào Website nữa"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giảm ma sát (CES) tại điểm chạm chuyển đổi bằng Guest Checkout / thanh toán 1 chạm là cách trực tiếp nhất để giải phóng doanh thu bị rò rỉ."
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 6
    }
  ],
  "announcements": [
    {
      "id": "crm_ann_01",
      "classId": "public_lms_crm_079430",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Quản trị quan hệ khách hàng (079430)",
      "content": "Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.2 (3 Tín chỉ • 150 giờ • 12 Tuần • Đề cương 079430). Bạn sẽ được tiếp cận 14 bài giảng chuyên sâu (CLV, RFM, NPS/CSAT/CES, CDP, SFA/MA/e-CRM, IDIC, Persona & Customer Journey Map), 7 video YouTube học thuật, 6 cổng OER, 42 Flashcards, 57 câu Quiz tính giờ và 2 đề án thực hành theo Rubric RUB002 (20%) & RUB019b (50%). Hoàn thành từ 80% tiến độ và đạt điểm trung bình >= 4,0/10 để nhận chứng nhận hoàn thành khóa học!",
      "isPinned": true,
      "createdAt": "2026-01-01T00:00:00.000Z"
    }
  ]
}
CRM_SEED_JSON;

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
