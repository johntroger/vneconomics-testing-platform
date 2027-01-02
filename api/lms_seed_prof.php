<?php
declare(strict_types=1);

/**
 * Idempotent Seeder & v2.2 Upgrader for the Open Free Course:
 * "Xây dựng hình ảnh và tác phong chuyên nghiệp (079766)" — Ban biên tập VNEconomics (info.vneconomics@gmail.com)
 * Synced 1:1 with src/data/professionalEtiquetteLmsSeed.ts (7 modules, 41 published items).
 */

function ensureProfessionalEtiquetteFreeCourse(PDO $pdo): void
{
    static $seeded = false;
    if ($seeded) {
        return;
    }
    $seeded = true;

    $classId = 'public_lms_prof_079766';
    $now = gmdate('Y-m-d\TH:i:s\Z');

    try {
        $clsChk = $pdo->prepare('SELECT 1 FROM lms_classes WHERE id = ? LIMIT 1');
        $clsChk->execute([$classId]);
        $classExists = (bool) $clsChk->fetchColumn();
        if ($classExists) {
            // Học liệu chỉ có từ bản v2.2: thiếu nó nghĩa là khóa trên máy chủ còn là bản cũ
            $v2Chk = $pdo->prepare('SELECT 1 FROM lms_items WHERE id = ? LIMIT 1');
            $v2Chk->execute(['prf_i06_final_quiz']);
            if ($v2Chk->fetchColumn()) {
                return;
            }
        }
    } catch (Throwable) {
        return;
    }

    $rawJson = <<<'PROF_SEED_JSON'
{
  "lmsClass": {
    "id": "public_lms_prof_079766",
    "ownerId": "SYSTEM_VNE_OPEN",
    "courseId": "079766",
    "title": "Xây dựng hình ảnh và tác phong chuyên nghiệp (079766) — Khóa học Mở Miễn phí",
    "description": "Khóa học Mở Chuyên sâu chuẩn VNEconomics LMS v2.2 (Đề cương 079766 • 2 Tín chỉ • 100 giờ). Trang bị nền tảng nghi thức kinh doanh, tác phong công sở hiện đại, giao tiếp trực tiếp – giao tiếp số (Netiquette) & đa văn hóa toàn cầu, nghệ thuật trang phục công sở (Dress Codes), xây dựng hình ảnh & thương hiệu cá nhân (Personal Branding), nghi thức bàn tiệc kinh doanh và kỹ năng làm việc nhóm, tổ chức sự kiện, phỏng vấn sự nghiệp.",
    "semester": "2 Tín chỉ • 100 giờ • Miễn phí",
    "joinCode": "PROF01",
    "coverTheme": "royal-violet",
    "enrollmentMode": "OPEN_CATALOG",
    "status": "PUBLISHED",
    "allowQa": true,
    "syllabus": {
      "instructorName": "Ban biên tập VNEconomics",
      "instructorTitle": "Hệ thống Học tập Mở VNEconomics",
      "contactEmail": "info.vneconomics@gmail.com",
      "officeHours": "30 giờ lý thuyết có hướng dẫn + 70 giờ tự học & nghiên cứu (Tổng 100 giờ • 2 Tín chỉ)",
      "learningOutcomes": [
        "CLO1 (K1): Vận dụng kiến thức về các chuẩn mực văn hóa, nghi thức kinh doanh và phong tục để xử lý các tình huống ứng xử trong môi trường sống và làm việc đa dạng một cách tôn trọng và thấu hiểu.",
        "CLO2 (S1): Áp dụng kỹ năng giao tiếp, xây dựng hình ảnh cá nhân, diện mạo chuyên nghiệp và làm việc nhóm hiệu quả trong môi trường làm việc hiện đại.",
        "CLO3 (A2): Nuôi dưỡng thái độ tích cực, tự tin và chuyên nghiệp trong các mối quan hệ; tôn trọng, đồng cảm và hòa nhập vào môi trường đa văn hóa và kỷ nguyên số."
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
          "topic": "Chương 1: Nền tảng Tác phong Chuyên nghiệp, Phép lịch sự & Hành xử Công sở",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C1 (6 câu)"
        },
        {
          "week": "Tuần 2 (15g)",
          "topic": "Chương 2: Nghi thức Giao tiếp Trực tiếp, Giao tiếp Số (Netiquette) & Ứng xử Đa văn hóa",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C2 (6 câu)"
        },
        {
          "week": "Tuần 3 (15g)",
          "topic": "Chương 3: Nghệ thuật Trang phục Công sở (Dress Codes) & Diện mạo Chuyên nghiệp",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C3 (6 câu)"
        },
        {
          "week": "Tuần 4 (15g)",
          "topic": "Chương 4: Xây dựng Hình ảnh Cá nhân, Personal Branding & Ngôn ngữ Cơ thể",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C4 (6 câu)"
        },
        {
          "week": "Tuần 5 (20g)",
          "topic": "Chương 5: Nghi thức Bàn tiệc Kinh doanh & Văn hóa Ẩm thực Quốc tế",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Thuyết trình nhóm RUB018b (20%) + Quiz C5"
        },
        {
          "week": "Tuần 6 (20g)",
          "topic": "Chương 6: Làm việc Nhóm, Tổ chức Sự kiện Chuyên nghiệp & Phỏng vấn – Networking",
          "activity": "2 bài giảng + 2 video + 6 Flashcards + Quiz C6 + Tiểu luận RUB019b (50%) + Đề Tổng hợp (15 câu)"
        }
      ],
      "capstoneScenario": {
        "title": "Hồ sơ Định vị Hình ảnh Cá nhân & Cẩm nang Tác phong Chuyên nghiệp cho Sinh viên Kinh tế số",
        "description": "Xuyên suốt 6 tuần học, nhóm sinh viên đóng vai trò chuyên gia tư vấn phát triển nghề nghiệp và nghi thức doanh nghiệp. Nhóm thiết kế bộ hồ sơ định vị hình ảnh cá nhân (Personal Brand Profile trên LinkedIn, bộ quy tắc Dress Code & Grooming theo ngành nghề), xử lý chuỗi tình huống ứng xử đa văn hóa – bàn tiệc kinh doanh, thuyết trình mô phỏng tình huống giao tiếp chuyên nghiệp và hoàn thiện tiểu luận phân tích chuẩn mực ứng xử trong môi trường kinh doanh số.",
        "deliverables": [
          "Bài Thuyết trình Nhóm Giữa kỳ (RUB018b — 20%, 5 tiêu chí): Mô phỏng xử lý tình huống nghi thức giao tiếp đa văn hóa, trang phục công sở và bàn tiệc kinh doanh",
          "Tiểu luận Nhóm Cuối kỳ (RUB019b — 50%, 5 tiêu chí): Xây dựng bộ Cẩm nang Tác phong & Thương hiệu Cá nhân Chuyên nghiệp cho sinh viên ngành Kinh tế số",
          "Đề Ôn tập Tổng hợp Cuối kỳ 15 câu bao phủ toàn bộ 6 Chương & 3 CLOs"
        ]
      },
      "resourcePortals": [
        {
          "name": "Business Communication for Success (UMN OTL)",
          "url": "https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success",
          "category": "Giao tiếp Kinh doanh"
        },
        {
          "name": "Communication in the Real World (UMN OTL)",
          "url": "https://open.umn.edu/opentextbooks/textbooks/communication-in-the-real-world-an-introduction-to-communication-studies",
          "category": "Giao tiếp & Phi ngôn ngữ"
        },
        {
          "name": "OpenStax — Organizational Behavior (CC-BY 4.0)",
          "url": "https://openstax.org/details/books/organizational-behavior",
          "category": "Hành vi Tổ chức"
        },
        {
          "name": "OpenStax — Business Ethics (Đạo đức Công sở)",
          "url": "https://openstax.org/details/books/business-ethics",
          "category": "Đạo đức Nghề nghiệp"
        },
        {
          "name": "OpenStax — College Success (Phát triển Bản thân)",
          "url": "https://openstax.org/details/books/college-success",
          "category": "Phát triển Cá nhân"
        },
        {
          "name": "GCFGlobal — Job Success & Workplace Etiquette",
          "url": "https://edu.gcfglobal.org/en/jobsuccess/",
          "category": "Kỹ năng Công sở"
        }
      ]
    },
    "createdAt": "2026-01-01T00:00:00.000Z",
    "updatedAt": "2026-01-01T00:00:00.000Z"
  },
  "modules": [
    {
      "id": "prf_m00",
      "classId": "public_lms_prof_079766",
      "title": "Tổng quan & Định hướng học tập (079766)",
      "description": "Lộ trình 6 tuần (100 giờ), cấu trúc 6 chương chuẩn hóa, giáo trình Mở OER và quy chế đánh giá 30–20–50.",
      "sortOrder": 0,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "prf_m01",
      "classId": "public_lms_prof_079766",
      "title": "Chương 1: Nền tảng Tác phong Chuyên nghiệp, Phép lịch sự & Hành xử Công sở",
      "description": "Tuần 1 • 15 giờ • CLO1–CLO3 • Ấn tượng đầu tiên, tiêu chuẩn tối thiểu, phép lịch sự và giao thức công sở hiện đại",
      "sortOrder": 1,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "prf_m02",
      "classId": "public_lms_prof_079766",
      "title": "Chương 2: Nghi thức Giao tiếp Trực tiếp, Giao tiếp Số (Netiquette) & Ứng xử Đa văn hóa",
      "description": "Tuần 2 • 15 giờ • CLO1–CLO3 • Bắt tay, trao danh thiếp, Email/Zoom Netiquette và chuẩn mực ứng xử đa văn hóa toàn cầu",
      "sortOrder": 2,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "prf_m03",
      "classId": "public_lms_prof_079766",
      "title": "Chương 3: Nghệ thuật Trang phục Công sở (Dress Codes) & Diện mạo Chuyên nghiệp",
      "description": "Tuần 3 • 15 giờ • CLO1–CLO3 • 5 cấp độ Dress Code, quy tắc chải chuốt (Grooming) và chọn trang phục theo bối cảnh",
      "sortOrder": 3,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "prf_m04",
      "classId": "public_lms_prof_079766",
      "title": "Chương 4: Xây dựng Hình ảnh Cá nhân, Personal Branding & Ngôn ngữ Cơ thể",
      "description": "Tuần 4 • 15 giờ • CLO1–CLO3 • Tâm lý học hình ảnh, sức khỏe thể chất – tinh thần, tư thế – thần thái và LinkedIn Personal Brand",
      "sortOrder": 4,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "prf_m05",
      "classId": "public_lms_prof_079766",
      "title": "Chương 5: Nghi thức Bàn tiệc Kinh doanh & Văn hóa Ẩm thực Quốc tế",
      "description": "Tuần 5 • 20 giờ • CLO1–CLO3 • Bàn tiệc kiểu Âu (quy tắc BMW, dao nĩa), văn hóa bàn tiệc Á Đông & Thuyết trình nhóm (20%)",
      "sortOrder": 5,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    },
    {
      "id": "prf_m06",
      "classId": "public_lms_prof_079766",
      "title": "Chương 6: Làm việc Nhóm, Tổ chức Sự kiện Chuyên nghiệp & Phỏng vấn – Networking",
      "description": "Tuần 6 • 20 giờ • CLO1–CLO3 • Hợp tác nhóm, nghi thức sự kiện/showcase, phỏng vấn tuyển dụng, Networking & Tiểu luận (50%)",
      "sortOrder": 6,
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z"
    }
  ],
  "items": [
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i00_guide",
      "moduleId": "prf_m00",
      "itemType": "ARTICLE",
      "title": "Hướng dẫn lộ trình học 6 tuần (100 giờ) & Quy chế đánh giá 30–20–50 (079766)",
      "summary": "Cấu trúc 6 chương chuẩn hóa từ đề cương 079766, 3 CLOs, bộ Rubric RUB011 – RUB018b – RUB019b và chính sách AI-1.",
      "contentText": "## Chào mừng bạn đến với khóa học Xây dựng hình ảnh và tác phong chuyên nghiệp (079766)\n\nHọc phần **Xây dựng hình ảnh và tác phong chuyên nghiệp** (*Professional Development, Grooming and Business Etiquette*) thuộc khối kiến thức **Cơ sở ngành** (tự chọn) với quy mô **2 Tín chỉ** (**100 giờ học tập**: 30 giờ lý thuyết có hướng dẫn + 70 giờ tự học/nghiên cứu trong 6 tuần). Trong nền kinh tế số hội nhập toàn cầu, năng lực chuyên môn chỉ giúp bạn vượt qua vòng hồ sơ; chính **tác phong chuyên nghiệp, nghi thức giao tiếp tinh tế và hình ảnh cá nhân đáng tin cậy** mới là yếu tố quyết định giúp bạn chinh phục nhà tuyển dụng, đối tác và thăng tiến bền vững.\n\n> [!TIP]\n> **Chuẩn hóa cấu trúc 6 chương theo thực tiễn công sở hiện đại**\n> Khóa học giữ trọn khung chuẩn đầu ra (`CLO1–CLO3`), thời lượng 100 giờ và quy chế đánh giá `30–20–50` của Đề cương 079766, đồng thời biên tập lại các mục bị dịch thô trong bản gốc và bổ sung chiều sâu thiết yếu cho sinh viên Kinh tế số: **Email/Zoom Netiquette**, **Personal Branding trên LinkedIn**, **ngôn ngữ cơ thể & quản trị cảm xúc**, **nghi thức bàn tiệc Đông – Tây** và **tác phong phỏng vấn – Networking**.\n> Nguồn: Đề cương học phần 079766 & [OpenStax — Organizational Behavior](https://openstax.org/details/books/organizational-behavior).\n\n### 1. Lộ trình 6 tuần học tập\n\n| Tuần | Chương học | Thời lượng | Trọng tâm thực hành |\n| :--- | :--- | :---: | :--- |\n| **Tuần 1** | Chương 1: Nền tảng Tác phong Chuyên nghiệp & Hành xử Công sở | 15 giờ | Ấn tượng 7 giây, giao thức công sở, ứng xử tinh tế |\n| **Tuần 2** | Chương 2: Giao tiếp Trực tiếp, Netiquette & Ứng xử Đa văn hóa | 15 giờ | Bắt tay, trao danh thiếp, Email/Zoom, văn hóa Đông–Tây |\n| **Tuần 3** | Chương 3: Nghệ thuật Trang phục Công sở (Dress Codes) & Diện mạo | 15 giờ | 5 cấp độ Dress Code, Grooming, chọn trang phục sự kiện |\n| **Tuần 4** | Chương 4: Hình ảnh Cá nhân, Personal Branding & Ngôn ngữ Cơ thể | 15 giờ | Tư thế, thần thái, sức khỏe tâm–thân, hồ sơ LinkedIn |\n| **Tuần 5** | Chương 5: Nghi thức Bàn tiệc Kinh doanh & Văn hóa Ẩm thực Quốc tế | 20 giờ | Bàn tiệc Âu–Á, quy tắc BMW & Thuyết trình nhóm (20%) |\n| **Tuần 6** | Chương 6: Làm việc Nhóm, Sự kiện Chuyên nghiệp & Phỏng vấn | 20 giờ | Tổ chức sự kiện, phỏng vấn, Networking & Tiểu luận (50%) |\n\n### 2. Cơ cấu đánh giá (`QU_QC98_30-20-50_TL/BTL`)\n- **Quá trình / Làm việc nhóm (30% — RUB011):** 5 tiêu chí (Thời gian tham gia 15%, Thái độ 15%, Ý kiến đóng góp 20%, Đúng hạn 20%, Chất lượng sản phẩm 30%).\n- **Giữa kỳ / Thuyết trình nhóm (20% — RUB018b):** 5 tiêu chí (Hình thức 15%, Nội dung 35%, Hỗ trợ kỹ thuật 15%, Kỹ năng thuyết trình 25%, Thời gian 10%).\n- **Cuối kỳ / Tiểu luận nhóm (50% — RUB019b):** 5 tiêu chí (Cấu trúc 10%, Nội dung 40%, Lập luận 20%, Kết luận 20%, Hình thức 10%) kèm Đề tổng hợp 15 câu trên LMS.\n- **Điều kiện đạt:** Điểm tổng kết từ **4,0/10** trở lên; tham dự tối thiểu **80%** thời lượng học tập.\n\n> [!WARNING]\n> **Chính sách sử dụng AI (Mức AI-1)**\n> Sinh viên được dùng AI ở mức **AI-1** để gợi ý tình huống nhập vai, rà soát ngữ pháp và cấu trúc báo cáo; không sao chép nguyên văn bài viết hay hình ảnh minh họa thiếu trích dẫn nguồn hợp lệ.",
      "config": {},
      "estimatedMinutes": 15,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i00_oer",
      "moduleId": "prf_m00",
      "itemType": "DOCUMENT",
      "title": "Giáo trình Mở OER: Business Communication for Success (University of Minnesota)",
      "summary": "Giáo trình đại học miễn phí (CC-BY-NC-SA) về giao tiếp kinh doanh chuyên nghiệp, tác phong công sở và giao tiếp liên văn hóa.",
      "contentText": "Đọc trực tiếp giáo trình mở tại [Business Communication for Success — UMN OTL](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).",
      "config": {},
      "estimatedMinutes": 15,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i01_art1",
      "moduleId": "prf_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.1: Bản chất Tác phong Chuyên nghiệp, Ấn tượng Đầu tiên & Phép lịch sự Công sở",
      "summary": "Khái niệm Professionalism, quy tắc ấn tượng 7 giây đầu tiên, 4 tiêu chuẩn tối thiểu và sự khác biệt giữa phép lịch sự xã giao và nghi thức kinh doanh.",
      "contentText": "## 1. Vì sao Tác phong Chuyên nghiệp là \"Tấm hộ chiếu\" trong Kinh tế số?\n\nNhiều sinh viên tin rằng chỉ cần điểm số học thuật cao hoặc thành thạo công cụ kỹ thuật là đủ để thành công. Thực tế khảo sát từ các tập đoàn tuyển dụng toàn cầu cho thấy hơn **70% quyết định loại ứng viên** hoặc **trì hoãn thăng tiến** không xuất phát từ sự yếu kém chuyên môn, mà đến từ **tác phong thiếu chuyên nghiệp** (*lack of professionalism*): trễ hẹn không báo trước, giao tiếp thiếu tế nhị, ăn mặc không phù hợp hoàn cảnh hoặc đổ lỗi khi xảy ra sai sót.\n\n**Tác phong chuyên nghiệp** (*Professionalism*) không phải là sự cứng nhắc hay giả tạo; đó là tập hợp các **tiêu chuẩn hành vi, thái độ, diện mạo và tinh thần trách nhiệm** giúp đối tác, đồng nghiệp và khách hàng cảm thấy **được tôn trọng, an tâm và tin tưởng** khi hợp tác cùng bạn.\n\n### 2. Khoa học về \"Ấn tượng 7 giây đầu tiên\" (First Impressions)\n\nCác nghiên cứu tâm lý học xã hội (trong đó có nghiên cứu của Đại học Princeton về nhận thức khuôn mặt) chỉ ra rằng con người chỉ mất từ **0,1 đến 7 giây đầu tiên** để hình thành đánh giá sơ bộ về hai trục cốt lõi của một người mới gặp:\n- **Sự ấm áp & Đáng tin cậy (Warmth / Trustworthiness):** Được truyền tải qua ánh mắt thân thiện, nụ cười tự nhiên, tư thế cởi mở và giọng nói tôn trọng.\n- **Năng lực & Sự tự tin (Competence):** Được cảm nhận qua trang phục gọn gàng, sự đúng giờ, tác phong dứt khoát và cách giới thiệu bản thân mạch lạc.\n\nMột khi ấn tượng đầu tiên bị định hình tiêu cực (hiệu ứng **Halo / Horn Effect**), bạn cần rất nhiều lần tương tác tích cực về sau mới có thể đảo ngược nhận định ban đầu của đối phương.\n\n### 3. Bốn tiêu chuẩn tối thiểu của Phép lịch sự và Cách cư xử tốt\n\n1. **Tôn trọng thời gian (Punctuality):** Đúng giờ là biểu hiện rõ nhất của sự tôn trọng người khác. Quy tắc vàng trong kinh doanh: **đến sớm 10–15 phút** cho các cuộc hẹn trực tiếp và **đăng nhập trước 5 phút** cho cuộc họp trực tuyến để kiểm tra micro, camera. Nếu bất khả kháng bị trễ, phải chủ động nhắn tin báo trước kèm thời gian dự kiến đến và lời xin lỗi chân thành.\n2. **Lời chào, Lời cảm ơn và Lời xin lỗi đúng lúc:** Sử dụng ngôn từ nhã nhặn (*\"Xin chào Anh/Chị\"*, *\"Cảm ơn bạn đã hỗ trợ\"*, *\"Tôi xin lỗi vì sự chậm trễ này\"*), tuyệt đối không cắt ngang lời người đang phát biểu.\n3. **Giữ gìn không gian chung & Thiết bị cá nhân:** Luôn để điện thoại ở chế độ im lặng trong cuộc họp, lớp học hay bữa ăn công việc; không mở loa ngoài xem video hay nói chuyện điện thoại lớn tiếng ở văn phòng mở, thang máy hay quán cà phê.\n4. **Độ tin cậy trong lời hứa (Accountability):** Nói đi đôi với làm, chủ động cập nhật tiến độ trước hạn chót (deadline) và nhận trách nhiệm thẳng thắn kèm giải pháp khắc phục khi mắc lỗi thay vì ngụy biện.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Hai ứng viên cùng năng lực nhưng kết quả tuyển dụng trái ngược**\n> Hai sinh viên mới tốt nghiệp cùng ứng tuyển vị trí Chuyên viên Phân tích Dữ liệu tại một công ty Fintech. Ứng viên A đến sát giờ hẹn, vừa bước vào sảnh vừa cầm ly trà sữa, không chào nhân viên lễ tân và để chuông điện thoại reo giữa buổi phỏng vấn. Ứng viên B đến sớm 10 phút, mỉm cười chào lễ tân, cất gọn điện thoại ở chế độ im lặng và mang theo sổ tay ghi chép. Dù bài kiểm tra kỹ thuật của cả hai ngang nhau, hội đồng tuyển dụng chọn ứng viên B ngay vòng đầu vì tin tưởng tác phong làm việc với khách hàng của bạn.\n\n> [!TIP]\n> **Nghi thức đối xử với mọi cấp bậc như nhau (\"The Receptionist Test\")**\n> Nhiều doanh nghiệp hiện đại đánh giá ứng viên thông qua cách họ đối xử với bác bảo vệ, nhân viên lễ tân hay nhân viên phục vụ bàn. Phép lịch sự thực thụ không phụ thuộc vào chức danh của người đối diện.\n> Nguồn: [GCFGlobal — Job Success & Workplace Etiquette](https://edu.gcfglobal.org/en/jobsuccess/).\n\n> [!WARNING]\n> **Nhầm lẫn giữa \"Thân thiện\" và \"Suồng sã\"**\n> Môi trường khởi nghiệp hoặc công nghệ có thể cởi mở về trang phục, nhưng không đồng nghĩa cho phép gọi trống không, dùng tiếng lóng thô tục trong nhóm chat công việc hay hỏi các câu nhạy cảm về lương thưởng, đời tư cá nhân của đồng nghiệp.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i01_art2",
      "moduleId": "prf_m01",
      "itemType": "ARTICLE",
      "title": "Bài 1.2: Giao thức Công sở (Workplace Protocol), Ứng xử Nơi công cộng & Xử lý Tình huống Khó",
      "summary": "Hệ thống giao thức công sở hiện đại (thang máy, hành lang, phòng họp, văn phòng mở), cách xử lý tình huống tế nhị và tinh thần tôn trọng sự đa dạng.",
      "contentText": "## 1. Giao thức chuyên nghiệp (Workplace Protocol) trong không gian làm việc\n\nTrong bất kỳ tổ chức nào, **giao thức công sở** (*Workplace Protocol*) là bộ \"luật bất thành văn\" giúp tập thể hàng chục đến hàng nghìn con người phối hợp trơn tru, hạn chế ma sát không đáng có:\n\n- **Nghi thức thang máy & cửa ra vào:** Đứng sang hai bên nhường người bên trong bước ra trước rồi mới bước vào; người đứng gần bảng điều khiển chủ động giữ nút mở cửa cho người đi sau. Khi đẩy cửa mở, hãy ngoái nhìn và giữ cửa vài giây nếu có người bước theo ngay sau mình.\n- **Nghi thức văn phòng mở (Open-plan Office):** Tôn trọng \"ranh giới tập trung\" của đồng nghiệp — nếu đồng nghiệp đang đeo tai nghe và tập trung vào màn hình, hãy gửi tin nhắn hỏi trước khi gõ vai; giữ bàn làm việc gọn gàng, không mang thức ăn có mùi quá nồng vào khu vực làm việc chung; vệ sinh sạch khu vực pantry sau khi sử dụng.\n- **Nghi thức phòng họp:** Chuẩn bị tài liệu trước giờ họp; không làm việc riêng hay lướt mạng xã hội khi người khác đang trình bày; phát biểu ngắn gọn đúng trọng tâm và tôn trọng ý kiến trái chiều (*phản biện ý tưởng, không công kích cá nhân*).\n\n### 2. Ứng xử văn minh nơi công cộng và trong môi trường đa dạng\n\nHình ảnh chuyên nghiệp không chỉ dừng lại khi bạn bước ra khỏi cánh cửa công ty. Khi tham gia giao thông, xếp hàng tại sân bay, dự hội thảo hay ngồi tại quán cà phê cùng đối tác, cách bạn **xếp hàng trật tự**, **nói chuyện vừa đủ nghe**, **tôn trọng không gian riêng tư** và **cư xử điềm tĩnh trước sự cố** đều phản ánh trực tiếp bản lĩnh văn hóa cá nhân.\n\n| Bối cảnh giao tiếp | Hành vi chuẩn mực nên thực hiện | Lỗi phổ biến cần tránh tuyệt đối |\n| :--- | :--- | :--- |\n| **Phòng họp / Hội thảo** | Tắt chuông điện thoại, ghi chép, chờ diễn giả kết thúc câu mới đặt câu hỏi | Ngắt lời, bấm điện thoại liên tục, nói chuyện riêng với người bên cạnh |\n| **Văn phòng mở** | Đeo tai nghe khi nghe âm thanh, nhắn tin xin phép trước khi trao đổi dài | Nói chuyện điện thoại cá nhân lớn tiếng, để bàn làm việc bừa bộn kéo dài |\n| **Nơi công cộng / Thang máy** | Nhường người ra trước, giữ cửa cho người sau, xếp hàng văn minh | Chen lấn cửa thang máy, mở loa ngoài điện thoại, xả rác bừa bãi |\n| **Mâu thuẫn công việc** | Trao đổi riêng tư, dùng dữ liệu khách quan, tập trung tìm giải pháp | Chỉ trích đồng nghiệp công khai trước đám đông, nhắn tin cảm tính vào nhóm chung |\n\n### 3. Quy trình 4 bước xử lý tình huống giao tiếp khó xử (Vấn đề & Giải pháp)\n\nTrong công việc, không ai tránh khỏi những lúc lỡ quên tên đối tác, gửi nhầm tài liệu hoặc gặp khách hàng nóng giận. Nguyên tắc xử lý chuyên nghiệp gồm 4 bước **L–A–S–T**:\n1. **Listen (Lắng nghe không ngắt lời):** Giữ ánh mắt bình tĩnh, gật đầu ghi nhận để đối phương giải tỏa cảm xúc và nói hết vấn đề.\n2. **Apologize (Xin lỗi chân thành, không đổ lỗi):** Nhận phần trách nhiệm của bản thân hoặc tổ chức một cách lịch sự (*\"Tôi rất tiếc vì trải nghiệm chưa trọn vẹn này\"*).\n3. **Solve (Đề xuất giải pháp cụ thể):** Đưa ra phương án khắc phục rõ ràng kèm mốc thời gian thực hiện.\n4. **Thank (Cảm ơn sự góp ý):** Cảm ơn đối phương đã thẳng thắn phản hồi để giúp công việc được cải thiện tốt hơn.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Xử lý sự cố quên tên đối tác tinh tế**\n> Tại một hội thảo doanh nghiệp, bạn gặp lại một vị khách hàng từng trao đổi cách đây 3 tháng nhưng nhất thời không nhớ tên. Thay vì lảng tránh hoặc cố đoán bừa tên sai, bạn mỉm cười chủ động bắt tay và nói tự nhiên: *\"Chào anh, rất vui được gặp lại anh từ hội thảo thương mại số hồi tháng trước! Em là Minh từ VNEconomics — xin phép cho em xin lại danh thiếp mới nhất của anh để tiện kết nối ạ.\"* Cách xử lý trung thực, khéo léo giúp cả hai đều thoải mái mà không gây ngượng ngùng.\n\n> [!TIP]\n> **Quy tắc \"Khen công khai — Góp ý riêng tư\" (Praise in Public, Correct in Private)**\n> Trong môi trường nhóm hoặc công sở, lời khen chân thành trước tập thể tạo động lực gấp nhiều lần, còn mọi góp ý điều chỉnh sai sót nên được trao đổi riêng 1-1 trên tinh thần xây dựng để giữ thể diện cho đồng nghiệp.\n> Nguồn: [OpenStax — Organizational Behavior: Managing Communication & Workplace Culture](https://openstax.org/details/books/organizational-behavior).\n\n> [!WARNING]\n> **Tuyệt đối không \"Bàn tán sau lưng\" (Workplace Gossip)**\n> Tham gia nói xấu đồng nghiệp hay chia sẻ thông tin nội bộ chưa kiểm chứng có thể tạo cảm giác thân thiết nhất thời, nhưng về dài hạn sẽ phá hủy hoàn toàn uy tín cá nhân — vì người nghe sẽ hiểu rằng bạn cũng có thể nói xấu chính họ khi họ vắng mặt.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=qWbWL0l3ySk",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i01_vid1",
      "moduleId": "prf_m01",
      "itemType": "VIDEO",
      "title": "Video 1.1: Business Etiquette Basics (LearnFree)",
      "summary": "Tổng quan ngắn gọn, trực quan về các nguyên tắc cốt lõi của nghi thức kinh doanh và tác phong chuyên nghiệp tại nơi làm việc.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=eK0NzsGRceg",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i01_vid2",
      "moduleId": "prf_m01",
      "itemType": "VIDEO",
      "title": "Video 1.2: Should You Trust Your First Impression? (TED-Ed)",
      "summary": "Phân tích tâm lý học về cách não bộ hình thành ấn tượng đầu tiên chỉ trong vài giây và cách quản lý ấn tượng ban đầu hiệu quả.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i01_fc",
      "moduleId": "prf_m01",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 1: Tác phong Chuyên nghiệp & Giao thức Công sở (6 thẻ)",
      "summary": "Ôn tập ấn tượng 7 giây, Warmth–Competence, Punctuality, Workplace Protocol và quy trình L-A-S-T.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "prf_fc1_1",
            "front": "Hai trục đánh giá của ấn tượng 7 giây đầu tiên",
            "back": "Warmth (Sự ấm áp, đáng tin cậy qua ánh mắt/nụ cười) và Competence (Năng lực, tự tin qua diện mạo gọn gàng và tác phong dứt khoát)."
          },
          {
            "id": "prf_fc1_2",
            "front": "Quy tắc đúng giờ trong kinh doanh (Punctuality)",
            "back": "Đến sớm 10–15 phút cho cuộc hẹn trực tiếp và đăng nhập trước 5 phút cho cuộc họp trực tuyến; chủ động báo trước nếu có sự cố bất khả kháng."
          },
          {
            "id": "prf_fc1_3",
            "front": "Bài kiểm tra lễ tân (The Receptionist Test)",
            "back": "Cách đánh giá nhân cách và tác phong thực thụ qua việc ứng viên đối xử lịch sự, tôn trọng với mọi vị trí như bảo vệ, lễ tân, phục vụ."
          },
          {
            "id": "prf_fc1_4",
            "front": "Quy trình xử lý tình huống khó L-A-S-T",
            "back": "Listen (Lắng nghe) → Apologize (Xin lỗi chân thành) → Solve (Đề xuất giải pháp cụ thể) → Thank (Cảm ơn phản hồi)."
          },
          {
            "id": "prf_fc1_5",
            "front": "Quy tắc \"Praise in Public, Correct in Private\"",
            "back": "Khen ngợi công khai trước tập thể để tạo động lực, nhưng góp ý sửa sai riêng tư 1-1 để giữ thể diện và xây dựng niềm tin."
          },
          {
            "id": "prf_fc1_6",
            "front": "Nghi thức thang máy văn minh",
            "back": "Đứng sang hai bên nhường người bên trong bước ra hết trước khi vào; chủ động giữ nút mở cửa hỗ trợ người đi sau."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i01_quiz",
      "moduleId": "prf_m01",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 1: Nền tảng Tác phong Chuyên nghiệp (6 câu • 10 phút)",
      "summary": "Kiểm tra hiểu biết về ấn tượng đầu tiên, chuẩn mực công sở và kỹ năng xử lý tình huống tế nhị (CLO1, CLO2, CLO3).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "prf_q01_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1",
            "content": "Theo nghiên cứu tâm lý học xã hội, hai trục cốt lõi mà người đối diện đánh giá trong 7 giây đầu tiên gặp mặt là gì?",
            "options": [
              {
                "id": "a",
                "text": "Sự ấm áp – đáng tin cậy (Warmth) và Năng lực – sự tự tin (Competence)"
              },
              {
                "id": "b",
                "text": "Chiều cao cơ thể và giá tiền thương hiệu đồng hồ đeo tay"
              },
              {
                "id": "c",
                "text": "Điểm trung bình đại học và số lượng bạn bè trên mạng xã hội"
              },
              {
                "id": "d",
                "text": "Quê quán sinh sống và số năm kinh nghiệm lái xe"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Ấn tượng đầu tiên hình thành cực nhanh dựa trên cảm nhận về thiện chí/độ tin cậy và năng lực/sự chỉn chu của người đối diện."
          },
          {
            "id": "prf_q01_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1",
            "content": "Quy tắc chuẩn mực về thời gian khi tham gia một cuộc hẹn gặp đối tác trực tiếp hoặc phỏng vấn là gì?",
            "options": [
              {
                "id": "a",
                "text": "Có mặt sớm hơn giờ hẹn 10–15 phút để ổn định tác phong và chuẩn bị tinh thần"
              },
              {
                "id": "b",
                "text": "Đến muộn 10 phút để thể hiện mình là người bận rộn, quan trọng"
              },
              {
                "id": "c",
                "text": "Đến sớm trước hẳn 2 tiếng và ngồi chờ ngay trong phòng họp kín"
              },
              {
                "id": "d",
                "text": "Chỉ cần đến trong vòng 30 phút sau giờ hẹn mà không cần báo trước"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đến sớm 10–15 phút giúp bạn xử lý sự cố giao thông bất ngờ, giữ tâm thế bình tĩnh và thể hiện sự tôn trọng thời gian của đối tác."
          },
          {
            "id": "prf_q01_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1",
            "content": "Vì sao việc tham gia bàn tán, nói xấu đồng nghiệp sau lưng (Workplace Gossip) gây hại nghiêm trọng cho hình ảnh cá nhân?",
            "options": [
              {
                "id": "a",
                "text": "Làm xói mòn lòng tin trong tổ chức vì người nghe sẽ nghi ngờ bạn cũng có thể nói xấu họ khi họ vắng mặt"
              },
              {
                "id": "b",
                "text": "Giúp bạn được đề bạt lên vị trí quản lý nhanh hơn"
              },
              {
                "id": "c",
                "text": "Là cách tốt nhất để giải quyết mâu thuẫn chuyên môn một cách khách quan"
              },
              {
                "id": "d",
                "text": "Không ảnh hưởng gì đến uy tín nghề nghiệp nếu chỉ nói trong giờ nghỉ trưa"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Uy tín nghề nghiệp gắn liền với sự chính trực và bảo mật; bàn tán sau lưng khiến đồng nghiệp và cấp trên mất niềm tin vào bạn."
          },
          {
            "id": "prf_q01_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1",
            "content": "Nguyên tắc \"Khen công khai — Góp ý riêng tư\" (Praise in Public, Correct in Private) mang lại giá trị gì trong làm việc nhóm?",
            "options": [
              {
                "id": "a",
                "text": "Tạo động lực tích cực khi ghi nhận công lao và giữ thể diện, sự hợp tác khi cần điều chỉnh sai sót"
              },
              {
                "id": "b",
                "text": "Che giấu hoàn toàn mọi lỗi sai để không bao giờ phải sửa chữa"
              },
              {
                "id": "c",
                "text": "Khuyến khích chỉ trích cá nhân gay gắt trước toàn bộ phòng ban"
              },
              {
                "id": "d",
                "text": "Chỉ áp dụng cho giám đốc điều hành, không dùng giữa các thành viên nhóm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tôn trọng thể diện của đồng đội khi góp ý giúp họ sẵn sàng lắng nghe và sửa lỗi thay vì rơi vào tâm lý phòng thủ."
          },
          {
            "id": "prf_q01_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1",
            "content": "Bạn đang trên đường tới buổi họp với đối tác thì gặp kẹt xe nghiêm trọng và ước tính sẽ trễ khoảng 15 phút. Cách xử lý chuyên nghiệp nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chủ động nhắn tin hoặc gọi báo trước ngay khi biết khả năng trễ, xin lỗi ngắn gọn và thông báo chính xác giờ dự kiến có mặt"
              },
              {
                "id": "b",
                "text": "Im lặng không báo gì, đợi đến nơi rồi mới giải thích dài dòng đổ lỗi cho thời tiết"
              },
              {
                "id": "c",
                "text": "Tự ý hủy hẹn không thông báo và tắt nguồn điện thoại"
              },
              {
                "id": "d",
                "text": "Nhờ một người bạn không liên quan nhắn tin thay mà không nêu lý do"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chủ động thông báo sớm giúp đối tác chủ động sắp xếp thời gian và thể hiện tinh thần trách nhiệm cao của bạn."
          },
          {
            "id": "prf_q01_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 1",
            "content": "Trong văn phòng mở, đồng nghiệp bàn bên đang đeo tai nghe và tập trung xử lý báo cáo gấp, còn bạn cần hỏi một vấn đề chưa quá khẩn cấp. Bạn nên làm gì?",
            "options": [
              {
                "id": "a",
                "text": "Gửi một tin nhắn ngắn gọn trên kênh chat nội bộ nêu rõ câu hỏi để họ trả lời khi thuận tiện"
              },
              {
                "id": "b",
                "text": "Giật mạnh tai nghe của đồng nghiệp xuống và yêu cầu trả lời ngay lập tức"
              },
              {
                "id": "c",
                "text": "Gọi lớn tên đồng nghiệp từ đầu phòng bên kia cho cả văn phòng cùng nghe"
              },
              {
                "id": "d",
                "text": "Đứng sát sau lưng nhìn chằm chằm vào màn hình của họ đến khi họ quay lại"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tôn trọng khoảng thời gian tập trung sâu (deep work) bằng cách nhắn tin không đồng bộ là chuẩn mực văn minh của văn phòng hiện đại."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i02_art1",
      "moduleId": "prf_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.1: Nghi thức Giao tiếp Trực tiếp, Trao Danh thiếp & Giao tiếp Số (Email/Zoom Netiquette)",
      "summary": "Kỹ thuật giới thiệu bản thân, bắt tay chuẩn mực, nghi thức trao – nhận danh thiếp, quy chuẩn viết Email công việc và tác phong họp trực tuyến.",
      "contentText": "## 1. Nghi thức Giao tiếp Trực tiếp: Giới thiệu, Bắt tay & Danh thiếp\n\nBa khoảnh khắc mở đầu quyết định chất lượng một cuộc gặp gỡ kinh doanh:\n\n- **Thứ tự giới thiệu (Introduction Protocol):** Quy tắc quốc tế dựa trên sự **tôn trọng cấp bậc và vai trò** (không phân biệt giới tính): luôn **giới thiệu người có chức vụ thấp hơn với người có chức vụ cao hơn** (*\"Thưa Giám đốc Lan, em xin giới thiệu anh Nam — chuyên viên dự án mới của nhóm\"*), giới thiệu **nhân viên nội bộ với khách hàng/đối tác**, và luôn nhắc tên người quan trọng hơn trước. Khi tự giới thiệu, hãy đứng dậy, mỉm cười, nói rõ họ tên kèm vai trò trong 1 câu ngắn gọn.\n- **Nghi thức bắt tay (Handshake Etiquette):** Đứng dậy khi bắt tay, giữ ánh mắt trực diện và nụ cười tự nhiên; bắt tay bằng lực vừa phải (chắc chắn, không lỏng lẻo kiểu \"cá chết\" và cũng không bóp chặt gây đau), lắc nhẹ 2–3 nhịp trong 2–3 giây rồi buông ra. Người có cấp bậc cao hơn hoặc chủ nhà thường chủ động đưa tay trước.\n- **Nghi thức trao và nhận Danh thiếp (Business Card):** Tại Việt Nam và các nước Á Đông (Nhật Bản, Hàn Quốc), luôn **trao và nhận bằng hai tay**, xoay mặt chữ hướng về phía người nhận. Khi nhận danh thiếp, hãy dừng 3–5 giây đọc tên và chức danh của đối phương với thái độ trân trọng, đặt gọn gàng lên bàn trước mặt trong suốt cuộc họp hoặc cất vào hộp đựng danh thiếp — **tuyệt đối không** nhét vội vào túi quần sau hay ghi chú nguệch ngoạc lên mặt danh thiếp trước mặt họ.\n\n### 2. Nghi thức Giao tiếp Điện tử (Digital Netiquette): Email, Chat & Họp Trực tuyến\n\nTrong kỷ nguyên kinh tế số, 80% tương tác công việc diễn ra qua Email, tin nhắn nội bộ (Zalo, Slack, Teams) và họp trực tuyến (Zoom, Google Meet). **Netiquette** (*Internet Etiquette*) là chuẩn mực lịch sự trên không gian số:\n\n- **Cấu trúc một Email chuyên nghiệp gồm 6 phần:**\n  1. *Tiêu đề (Subject Line) rõ nghĩa:* Ghi ngắn gọn nội dung + mốc thời gian (ví dụ: `[Dự án MMED] Gửi báo cáo tiến độ Tuần 4 — Nhóm 03`), tuyệt đối không bỏ trống tiêu đề.\n  2. *Phân biệt To / CC / BCC:* `To` là người trực tiếp xử lý; `CC` là người cần nắm thông tin; `BCC` dùng khi gửi thông báo cho nhiều người ngoài tổ chức để bảo mật địa chỉ email lẫn nhau.\n  3. *Lời chào mở đầu lịch sự:* *\"Kính gửi Thầy/Cô...\"* hoặc *\"Thân chào Anh/Chị [Tên],\"*.\n  4. *Nội dung súc tích, tách đoạn rõ ràng:* Đi thẳng vào mục đích ở câu đầu tiên, dùng gạch đầu dòng nếu có nhiều yêu cầu, không viết IN HOA TOÀN BỘ (gây cảm giác quát mắng).\n  5. *Kiểm tra tệp đính kèm:* Đặt tên file chuẩn không dấu/dễ hiểu (ví dụ `BaoCao_Nhom03_v2.pdf`) và kiểm tra đã đính kèm trước khi nhấn Gửi.\n  6. *Lời kết & Chữ ký Email:* Kèm họ tên, chức danh/lớp, số điện thoại liên hệ.\n- **Tác phong họp trực tuyến (Video Call Etiquette):** Bật camera khi trao đổi với đối tác/giảng viên, đặt ống kính ngang tầm mắt, chọn hậu cảnh gọn gàng (hoặc làm mờ nền), **tắt micro (Mute)** khi không phát biểu để tránh tạp âm, và ăn mặc chỉn chu ít nhất phần thân trên như đi làm trực tiếp.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Sửa một Email xin thực tập thiếu chuyên nghiệp**\n> *Email lỗi:* Tiêu đề trống; nội dung: *\"chào cty e gửi cv xin thực tập ạ\"*; tệp đính kèm tên `CV_final_final_2.docx`.  \n> *Email chuẩn Netiquette:* Tiêu đề: `[Ứng tuyển Thực tập sinh Kinh tế số] Nguyễn Minh Anh — CV & Portfolio`; lời chào trang trọng; 3 câu ngắn nêu rõ vị trí ứng tuyển, 2 thế mạnh nổi bật (SQL, phân tích dữ liệu) và thiện chí trao đổi phỏng vấn; tệp PDF chuẩn tên `NguyenMinhAnh_CV_DigitalEconomics.pdf` kèm chữ ký đầy đủ thông tin liên hệ.\n\n> [!TIP]\n> **Quy tắc \"Chống gửi nhầm\" và phản hồi trong 24 giờ làm việc**\n> Hãy điền địa chỉ người nhận (`To`) ở **bước cuối cùng** sau khi bạn đã đọc soát lại nội dung và đính kèm đủ tệp để tránh bấm nhầm gửi bản nháp. Với mọi email công việc, hãy cố gắng phản hồi trong vòng **24 giờ làm việc** (ngay cả khi chỉ xác nhận *\"Em đã nhận được tài liệu và sẽ gửi phản hồi chi tiết trước 17h thứ Năm\"*).\n> Nguồn: [Business Communication for Success — UMN Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).\n\n> [!WARNING]\n> **Tránh nhắn tin công việc \"Cắt khúc từng chữ\" và ngoài giờ nghỉ ngơi**\n> Thay vì gửi 6 tin nhắn rời rạc kiểu *\"Anh ơi\" → \"Cho em hỏi\" → \"Cái file hôm qua\"...* làm rung điện thoại liên tục, hãy gói gọn lời chào, bối cảnh và câu hỏi trong **1 tin nhắn hoàn chỉnh**. Tránh gọi điện hoặc nhắn việc không khẩn cấp sau 21 giờ tối hoặc cuối tuần.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i02_art2",
      "moduleId": "prf_m02",
      "itemType": "ARTICLE",
      "title": "Bài 2.2: Ứng xử Đa văn hóa Toàn cầu (Cross-Cultural Etiquette) & Phép tắc trong Sự kiện Đặc biệt",
      "summary": "Phân biệt văn hóa ngữ cảnh cao và ngữ cảnh thấp (Edward Hall), chỉ số văn hóa Hofstede, nghi thức giao thương Đông – Tây và phép tắc sự kiện.",
      "contentText": "## 1. Hiểu bản đồ văn hóa toàn cầu: Ngữ cảnh Cao vs. Ngữ cảnh Thấp\n\nTrong kinh tế số, sinh viên Việt Nam có thể sáng họp với kỹ sư tại Nhật Bản, chiều thuyết trình với đối tác Hoa Kỳ và tối phối hợp cùng khách hàng Châu Âu. Nhà nhân học **Edward T. Hall** chia các nền văn hóa giao tiếp thành hai thái cực rất hữu ích cho người làm kinh doanh quốc tế:\n\n| Đặc điểm | Văn hóa Ngữ cảnh Cao (*High-Context*) | Văn hóa Ngữ cảnh Thấp (*Low-Context*) |\n| :--- | :--- | :--- |\n| **Quốc gia tiêu biểu** | Việt Nam, Nhật Bản, Hàn Quốc, Trung Quốc, các nước Ả Rập | Hoa Kỳ, Đức, Thụy Sĩ, Hà Lan, Bắc Âu |\n| **Cách diễn đạt** | Gián tiếp, tinh tế, chú trọng giữ thể diện (*Saving Face*) và ngữ cảnh ngầm | Trực tiếp, rõ ràng, minh bạch bằng ngôn từ cụ thể và văn bản hợp đồng |\n| **Xây dựng niềm tin** | Xây dựng mối quan hệ cá nhân trước khi ký kết giao dịch dài hạn | Tập trung vào hiệu suất công việc, số liệu và điều khoản cam kết trước |\n| **Cách nói \"Không\"** | Thường giảm nhẹ (*\"Để chúng tôi cân nhắc thêm\"*, *\"Sẽ hơi khó\"*) | Nói thẳng lý do không khả thi để hai bên tiết kiệm thời gian điều chỉnh |\n\n### 2. Lưu ý tác phong kinh doanh tại 4 khu vực văn hóa chủ chốt\n\n1. **Nhật Bản & Hàn Quốc:** Đề cao tuyệt đối sự đúng giờ, thứ bậc và nghi thức cúi chào (cúi nhẹ 15° khi chào xã giao, 30° khi gặp đối tác quan trọng). Trao nhận danh thiếp và quà tặng trang trọng bằng hai tay; không mở quà ngay trước mặt người tặng (trừ khi được mời).\n2. **Hoa Kỳ & Bắc Mỹ:** Đề cao tính bình đẳng, thẳng thắn, tốc độ và sự chủ động. Giao tiếp mắt trực diện, bắt tay chắc chắn, nhanh chóng đi vào trọng tâm lợi ích hợp tác (*\"Time is money\"*); chú trọng không gian cá nhân (*Personal Space* khoảng 1 cánh tay).\n3. **Châu Âu (Đức, Pháp, Anh):** Người Đức cực kỳ nguyên tắc về lịch hẹn, số liệu xác thực và ranh giới rõ giữa công việc – đời tư; người Pháp coi trọng phong thái lịch lãm, tranh luận trí tuệ và ẩm thực; người Anh tinh tế với sự hài hước nhẹ nhàng và cách nói lịch sự giảm nhẹ.\n4. **Trung Đông & Các quốc gia Hồi giáo:** Lưu ý lịch làm việc (cuối tuần ở nhiều nước rơi vào thứ Sáu – thứ Bảy), tuyệt đối dùng **tay phải** để bắt tay, trao đồ và ăn uống; tìm hiểu kỹ quy định trang phục kín đáo và kiêng kỵ thực phẩm (Halal, không dùng thịt heo hay rượu bia).\n\n### 3. Phép tắc trong các dịp và sự kiện đặc biệt\n\n- **Lễ ký kết, hội nghị & tiệc chúc mừng:** Nắm rõ quy định trang phục ghi trên thiệp mời, xác nhận tham dự (**RSVP**) đúng hạn, chuẩn bị sẵn 2–3 câu hỏi lịch sự để bắt chuyện (tránh các chủ đề nhạy cảm như chính trị, tôn giáo, thu nhập cá nhân hay ngoại hình).\n- **Nghệ thuật tặng quà doanh nghiệp:** Kiểm tra trước quy định chống hối lộ (*Compliance/Gift Policy*) của đối tác; chọn quà mang bản sắc văn hóa địa phương gọn nhẹ, gói bọc tinh tế và tránh các vật mang ý nghĩa kiêng kỵ theo văn hóa (ví dụ: không tặng đồng hồ treo tường hay bộ 4 món cho đối tác Trung Hoa/Nhật Bản).\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Hóa giải hiểu nhầm giữa nhóm dự án Việt Nam và đối tác Đức**\n> Trong buổi họp chốt tiến độ phần mềm, kỹ sư Đức nhận xét thẳng: *\"Phần giao diện giỏ hàng hiện tại còn chậm và thiếu bước xác nhận, cần sửa lại trước thứ Sáu.\"* Nhóm sinh viên Việt Nam (quen văn hóa ngữ cảnh cao) ban đầu cảm thấy bị xúc phạm nặng nề. Khi hiểu đặc trưng văn hóa ngữ cảnh thấp của Đức — phê bình trực diện **sản phẩm/quy trình** chứ hoàn toàn không nhắm vào **cá nhân** — nhóm đã phản hồi chuyên nghiệp bằng bảng kế hoạch chỉnh sửa chi tiết và nhận được đánh giá rất cao từ đối tác.\n\n> [!TIP]\n> **Nguyên tắc \"Bạch kim\" (The Platinum Rule) trong giao tiếp toàn cầu**\n> Quy tắc Vàng dạy *\"hãy đối xử với người khác theo cách bạn muốn được đối xử\"*, nhưng trong môi trường đa văn hóa, hãy áp dụng **Quy tắc Bạch kim**: *\"Hãy đối xử với người khác theo cách mà nền văn hóa của HỌ cảm thấy được tôn trọng.\"* Tìm hiểu trước 10 phút về văn hóa đối tác trước mỗi cuộc họp quốc tế luôn mang lại lợi thế lớn.\n> Nguồn: [Communication in the Real World — UMN Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/communication-in-the-real-world-an-introduction-to-communication-studies).\n\n> [!WARNING]\n> **Tránh \"Định kiến văn hóa\" (Stereotyping)**\n> Khung văn hóa giúp bạn chuẩn bị tinh tế hơn, nhưng không bao giờ được áp đặt cứng nhắc lên mọi cá nhân. Luôn giữ thái độ quan sát, lắng nghe cởi mở và sẵn sàng điều chỉnh linh hoạt theo phong cách thực tế của người đối diện.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=3eLzpJcst5Y",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i02_vid1",
      "moduleId": "prf_m02",
      "itemType": "VIDEO",
      "title": "Video 2.1: What You Need to Know About Email Etiquette in the Workplace (Indeed)",
      "summary": "Hướng dẫn thực chiến cách viết tiêu đề, cấu trúc email, dùng CC/BCC và giữ giọng văn chuyên nghiệp trong giao tiếp công việc.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 7,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=Ty76zN3VIKM",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i02_vid2",
      "moduleId": "prf_m02",
      "itemType": "VIDEO",
      "title": "Video 2.2: Effective Cross-Cultural Communication in Business (GetSmarter)",
      "summary": "Phân tích các khác biệt cốt lõi trong giao tiếp kinh doanh đa văn hóa và chiến lược hợp tác hiệu quả với đối tác quốc tế.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 6,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i02_fc",
      "moduleId": "prf_m02",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 2: Netiquette & Ứng xử Đa văn hóa (6 thẻ)",
      "summary": "Ôn tập thứ tự giới thiệu, trao danh thiếp, To/CC/BCC, High-Context vs. Low-Context và Quy tắc Bạch kim.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "prf_fc2_1",
            "front": "Thứ tự giới thiệu chuẩn quốc tế",
            "back": "Giới thiệu người có cấp bậc thấp hơn với người có cấp bậc cao hơn (nhắc tên người có vị trí cao hơn hoặc khách hàng trước)."
          },
          {
            "id": "prf_fc2_2",
            "front": "Nghi thức trao & nhận danh thiếp tại Á Đông",
            "back": "Trao và nhận bằng hai tay, xoay mặt chữ về phía người nhận; dừng 3–5 giây đọc tên và đặt trang trọng trên bàn hoặc hộp đựng."
          },
          {
            "id": "prf_fc2_3",
            "front": "Phân biệt To, CC và BCC trong Email",
            "back": "To: người chịu trách nhiệm xử lý chính; CC: người cần nắm thông tin; BCC: ẩn danh sách người nhận để bảo mật email lẫn nhau."
          },
          {
            "id": "prf_fc2_4",
            "front": "Văn hóa Ngữ cảnh Cao (High-Context)",
            "back": "Giao tiếp gián tiếp, tinh tế, coi trọng giữ thể diện và quan hệ cá nhân trước khi giao dịch (VD: Việt Nam, Nhật Bản, Hàn Quốc)."
          },
          {
            "id": "prf_fc2_5",
            "front": "Văn hóa Ngữ cảnh Thấp (Low-Context)",
            "back": "Giao tiếp trực tiếp, minh bạch bằng ngôn từ cụ thể, tách bạch phê bình công việc với cá nhân (VD: Hoa Kỳ, Đức, Thụy Sĩ)."
          },
          {
            "id": "prf_fc2_6",
            "front": "Quy tắc Bạch kim (The Platinum Rule)",
            "back": "Đối xử với người khác theo cách mà chính họ và nền văn hóa của họ mong muốn và cảm thấy được tôn trọng."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i02_quiz",
      "moduleId": "prf_m02",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 2: Giao tiếp Số & Đa văn hóa (6 câu • 10 phút)",
      "summary": "Đánh giá kỹ năng áp dụng nghi thức giới thiệu, Email/Zoom Netiquette và ứng xử liên văn hóa (CLO1, CLO2, CLO3).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "prf_q02_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2",
            "content": "Trong Email công việc, trường BCC (Blind Carbon Copy) được sử dụng hiệu quả và lịch sự nhất trong tình huống nào?",
            "options": [
              {
                "id": "a",
                "text": "Gửi cùng một email thông báo đến nhiều khách hàng bên ngoài để bảo mật địa chỉ email của nhau"
              },
              {
                "id": "b",
                "text": "Đặt địa chỉ của người chịu trách nhiệm xử lý trực tiếp công việc"
              },
              {
                "id": "c",
                "text": "Thay thế cho phần tiêu đề (Subject Line) của email"
              },
              {
                "id": "d",
                "text": "Đính kèm tệp PDF có dung lượng lớn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "BCC giúp ẩn danh sách các địa chỉ email khác, bảo vệ quyền riêng tư của khách hàng và tránh lộ dữ liệu liên hệ."
          },
          {
            "id": "prf_q02_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2",
            "content": "Khi tham gia giao tiếp kinh doanh với đối tác từ các quốc gia Trung Đông/Hồi giáo, nghi thức cơ bản nào cần đặc biệt lưu ý khi bắt tay và trao đồ?",
            "options": [
              {
                "id": "a",
                "text": "Luôn sử dụng tay phải để bắt tay, trao nhận vật phẩm và ăn uống"
              },
              {
                "id": "b",
                "text": "Luôn sử dụng tay trái để thể hiện sự thân mật"
              },
              {
                "id": "c",
                "text": "Bắt buộc tặng rượu vang trong mọi buổi gặp mặt đầu tiên"
              },
              {
                "id": "d",
                "text": "Gọi thẳng tên riêng ngay khi chưa được đối phương cho phép"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trong văn hóa Hồi giáo và Trung Đông, tay phải được coi là bàn tay trang trọng dùng cho chào hỏi, trao đồ và ẩm thực."
          },
          {
            "id": "prf_q02_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2",
            "content": "Sự khác biệt cơ bản giữa văn hóa Ngữ cảnh Cao (High-Context) và Ngữ cảnh Thấp (Low-Context) trong kinh doanh là gì?",
            "options": [
              {
                "id": "a",
                "text": "Ngữ cảnh cao giao tiếp gián tiếp và coi trọng giữ thể diện, còn ngữ cảnh thấp giao tiếp trực diện, rõ ràng bằng ngôn từ và văn bản"
              },
              {
                "id": "b",
                "text": "Ngữ cảnh cao chỉ giao tiếp qua email, còn ngữ cảnh thấp chỉ gặp trực tiếp"
              },
              {
                "id": "c",
                "text": "Ngữ cảnh thấp không bao giờ sử dụng hợp đồng kinh doanh"
              },
              {
                "id": "d",
                "text": "Hai nhóm văn hóa có phong cách từ chối và phản hồi hoàn toàn giống nhau"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hiểu đúng trục High-Context và Low-Context giúp tránh hiểu lầm giữa sự thẳng thắn công việc với thái độ thiếu tôn trọng."
          },
          {
            "id": "prf_q02_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2",
            "content": "Khi nhận danh thiếp từ một đối tác Nhật Bản trong buổi họp đầu tiên, hành động nào thể hiện đúng phép lịch sự?",
            "options": [
              {
                "id": "a",
                "text": "Nhận bằng hai tay, dừng vài giây đọc tên và chức danh rồi đặt ngay ngắn trên bàn trước mặt trong suốt buổi họp"
              },
              {
                "id": "b",
                "text": "Nhận bằng một tay rồi lập tức nhét vào túi quần sau"
              },
              {
                "id": "c",
                "text": "Ghi chú số điện thoại cá nhân lên mặt trước danh thiếp ngay trước mặt đối tác"
              },
              {
                "id": "d",
                "text": "Gấp đôi danh thiếp lại cho gọn trước khi cất vào ví"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tại Nhật Bản và nhiều nước Á Đông, danh thiếp đại diện cho chính cá nhân đối tác nên cần nâng niu bằng hai tay và giữ phẳng phiu."
          },
          {
            "id": "prf_q02_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2",
            "content": "Bạn cần giới thiệu sinh viên thực tập mới (Minh) với Giám đốc đối tác (bà Hương) tại hội thảo. Cách giới thiệu nào đúng chuẩn nghi thức kinh doanh?",
            "options": [
              {
                "id": "a",
                "text": "Kính thưa chị Hương, em xin phép giới thiệu bạn Minh — thực tập sinh phụ trách dự án dữ liệu của nhóm em ạ"
              },
              {
                "id": "b",
                "text": "Minh ơi, đây là chị Hương làm giám đốc bên đối tác nè"
              },
              {
                "id": "c",
                "text": "Ngồi nguyên tại ghế và chỉ tay về phía bà Hương cho Minh tự đến hỏi thăm"
              },
              {
                "id": "d",
                "text": "Chỉ nói tên Minh mà không giới thiệu vai trò hay bối cảnh hợp tác"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nghi thức chuẩn yêu cầu đứng dậy, gọi tên người có chức vị cao hơn/khách hàng trước rồi giới thiệu người có chức vị thấp hơn kèm vai trò."
          },
          {
            "id": "prf_q02_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2",
            "content": "Bạn tham gia buổi phỏng vấn trực tuyến qua Google Meet từ phòng trọ cá nhân. Phương án chuẩn bị nào đạt chuẩn Video Call Netiquette nhất?",
            "options": [
              {
                "id": "a",
                "text": "Đăng nhập sớm 5 phút kiểm tra micro/camera, đặt camera ngang tầm mắt hướng ra nguồn sáng, bật làm mờ nền và tắt micro khi không nói"
              },
              {
                "id": "b",
                "text": "Tắt hoàn toàn camera suốt buổi phỏng vấn để tiết kiệm dữ liệu mạng"
              },
              {
                "id": "c",
                "text": "Đặt điện thoại dưới thấp quay hất từ cằm lên trong khi mặc áo ngủ"
              },
              {
                "id": "d",
                "text": "Bật loa ngoài ở quán cà phê ồn ào và vừa ăn nhẹ vừa trả lời phỏng vấn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Góc máy ngang tầm mắt, ánh sáng sạch, nền gọn gàng và kiểm tra thiết bị sớm tạo cảm giác chuyên nghiệp tương đương gặp trực tiếp."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i03_art1",
      "moduleId": "prf_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.1: Nghệ thuật Trang phục Công sở & Hệ thống 5 Cấp độ Dress Code Quốc tế",
      "summary": "Các thuộc tính của trang phục chuyên nghiệp (Vừa vặn – Sạch phẳng – Phù hợp bối cảnh) và phân biệt rõ 5 cấp độ Dress Code từ Business Formal đến Smart Casual.",
      "contentText": "## 1. Tại sao Trang phục là \"Thông điệp phi ngôn ngữ\" mạnh nhất nơi Công sở?\n\nTrang phục không chỉ để che nắng mưa; trong môi trường kinh doanh, trang phục là **tín hiệu trực quan đầu tiên** cho thấy bạn hiểu rõ bối cảnh, tôn trọng đối tác và nghiêm túc với vai trò của mình. Một bộ trang phục chuyên nghiệp không cần đến từ thương hiệu xa xỉ đắt tiền — giá trị thực sự nằm ở **4 thuộc tính cốt lõi**:\n1. **Độ vừa vặn (Fit):** Quần áo không quá chật gây phản cảm và không quá rộng thùng thình gây cảm giác luộm thuộm. Vai áo vừa khớp bờ vai, chiều dài tay áo và ống quần gọn gàng.\n2. **Sự sạch sẽ và phẳng phiu (Neatness & Grooming):** Áo sơ mi được ủi phẳng, cổ áo không ố vàng, giày da sạch bóng, không bung chỉ hay sờn rách.\n3. **Chất liệu và màu sắc hài hòa:** Ưu tiên gam màu trung tính chuyên nghiệp (xanh navy, xám than, trắng, be, đen) làm nền và chỉ dùng 1 điểm nhấn tinh tế (cà vạt, khăn lụa, đồng hồ, cài áo).\n4. **Phù hợp hoàn cảnh và văn hóa ngành (Context Appropriateness):** Ngành tài chính – ngân hàng – luật đề cao sự chuẩn mực trang trọng; ngành công nghệ – truyền thông – sáng tạo linh hoạt hơn nhưng vẫn giữ nét chỉn chu, lịch sự.\n\n### 2. Phân biệt 5 cấp độ Dress Code phổ biến trong kinh doanh\n\n| Cấp độ Dress Code | Trang phục tiêu biểu (Nam / Nữ) | Bối cảnh áp dụng điển hình |\n| :--- | :--- | :--- |\n| **1. Business Formal** (*Trang trọng*) | Nam: Vest đồng bộ màu tối (navy/xám/đen), sơ mi trắng/xanh nhạt, cà vạt, giày da Oxford. Nữ: Bộ vest quần/váy ngang gối, sơ mi lịch sự, giày bít mũi 3–5 cm. | Phỏng vấn ngân hàng/tư vấn, lễ ký kết hợp đồng lớn, hội nghị cấp cao |\n| **2. Business Professional** (*Chuyên nghiệp chuẩn*) | Nam: Áo sơ mi dài tay, quần tây, thắt lưng cùng màu giày da (có thể thêm blazer). Nữ: Váy liền công sở kín đáo hoặc sơ mi + quần tây/chân váy chữ A + blazer. | Làm việc văn phòng hằng ngày, thuyết trình trước hội đồng, gặp khách hàng |\n| **3. Business Casual** (*Công sở thoải mái*) | Nam: Sơ mi hoặc áo polo có cổ, quần kaki/chinos hoặc quần tây, giày loafer/sneaker tối giản sạch. Nữ: Áo kiểu lịch sự/cardigan, quần âu/váy midi, giày búp bê hoặc cao gót thấp. | Môi trường công ty công nghệ, thương mại điện tử, ngày làm việc thứ Sáu |\n| **4. Smart Casual** (*Thanh lịch linh hoạt*) | Áo blazer phối áo thun trơn cổ tròn chất liệu dày dặn, quần jeans tối màu không rách, giày gọn sạch. | Hội thảo khởi nghiệp, networking cà phê, workshop ngành sáng tạo |\n| **5. Cocktail / Black Tie** (*Tiệc tối & Sự kiện*) | Nam: Tuxedo hoặc vest đen trang trọng kèm nơ/cà vạt lụa. Nữ: Đầm dạ hội thanh lịch dài ngang gối hoặc chấm gót, phụ kiện tinh tế. | Tiệc gala cuối năm, lễ trao giải doanh nghiệp, tiệc ngoại giao tối |\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Quy tắc \"Mặc trang trọng hơn một bậc\" khi đi phỏng vấn**\n> Khi đi phỏng vấn tại một công ty thương mại điện tử có văn hóa nhân viên mặc hàng ngày là **Smart Casual** (áo thun + quần jeans), ứng viên khôn ngoan sẽ không mặc áo thun phông rộng mà nâng lên một bậc thành **Business Casual / Business Professional** (sơ mi phẳng phiu hoặc áo polo phối quần tây/blazer). Cách lựa chọn này vừa cho thấy sự tôn trọng buổi phỏng vấn, vừa chứng tỏ bạn am hiểu văn hóa trẻ trung của doanh nghiệp.\n\n> [!TIP]\n> **Nguyên tắc phối phụ kiện \"Ít hơn là Nhiều hơn\" (Less is More)**\n> Trong môi trường công sở, hãy giới hạn tối đa **3 điểm nhấn phụ kiện** (ví dụ: đồng hồ cổ điển, hoa tai nhỏ gọn và thắt lưng đồng màu giày). Tránh đeo trang sức phát ra tiếng leng keng khi gõ bàn phím hoặc dùng nước hoa quá nồng trong phòng họp kín.\n> Nguồn: [GCFGlobal — Job Success: Dressing for Work & Interviews](https://edu.gcfglobal.org/en/jobsuccess/).\n\n> [!WARNING]\n> **Ba lỗi trang phục \"mất điểm ngay lập tức\" của sinh viên mới đi làm**\n> (1) Mặc áo sơ mi nhàu nhĩ chưa ủi hoặc lộ nội y dưới lớp vải mỏng; (2) Mang dép lê, giày thể thao bám bùn bẩn vào không gian phỏng vấn/hội thảo; (3) Mặc trang phục quá ngắn, xẻ sâu hoặc in khẩu hiệu phản cảm không phù hợp tính chất công việc.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i03_art2",
      "moduleId": "prf_m03",
      "itemType": "ARTICLE",
      "title": "Bài 3.2: Tiêu chuẩn Chải chuốt (Grooming) & Lựa chọn Trang phục cho Tiệc Công sở – Sự kiện Đặc biệt",
      "summary": "Checklist vệ sinh – chải chuốt cá nhân (Grooming) cho nam và nữ, nguyên tắc chọn trang phục dự tiệc doanh nghiệp, công tác và hội nghị quốc tế.",
      "contentText": "## 1. Chải chuốt cá nhân (Executive Grooming) — Chi tiết nhỏ tạo nên đẳng cấp\n\nNgay cả khi bạn mặc một bộ vest may đo đắt tiền, ấn tượng chuyên nghiệp vẫn có thể sụp đổ nếu thiếu sự chăm chút về **Grooming** (vệ sinh và chăm sóc diện mạo cá nhân). Một checklist Grooming chuẩn mực trước khi bước ra khỏi nhà gồm 5 điểm kiểm tra nhanh:\n\n1. **Tóc tai gọn gàng:** Tóc sạch, chải chuốt ngăn nắp không che khuất tầm mắt; nam giới cắt tỉa gọn gàng và cạo râu sạch sẽ (hoặc tỉa râu có khuôn rõ ràng); nữ giới buộc hoặc tạo kiểu thanh lịch phù hợp gương mặt.\n2. **Hơi thở & Vệ sinh răng miệng:** Luôn kiểm tra hơi thở sau bữa trưa hoặc sau khi uống cà phê; mang theo kẹo bạc hà không đường trước các cuộc gặp trực tiếp.\n3. **Bàn tay & Móng tay:** Bàn tay là nơi tiếp xúc trực tiếp khi bắt tay, trao danh thiếp và trình bày tài liệu. Móng tay cắt gọn sạch sẽ; nếu sơn móng, chọn tông màu trung tính nhẹ nhàng, không để sơn bong tróc.\n4. **Trang điểm tự nhiên & Mùi hương tinh tế:** Nữ giới nên ưu tiên phong cách trang điểm công sở tươi tắn, nhẹ nhàng (nhấn vào làn da đều màu, lông mày gọn và son môi tông nhã nhặn). Sử dụng lăn khử mùi hiệu quả và nếu dùng nước hoa, chỉ xịt 1–2 lần nhẹ nhàng đủ cảm nhận trong phạm vi cánh tay.\n5. **Túi xách & Vật dụng mang theo:** Ba lô/túi xách gọn gàng, sạch sẽ, không nhồi nhét giấy tờ lộn xộn; mang sẵn bút viết còn mực, sổ tay nhỏ và danh thiếp phẳng phiu.\n\n### 2. Trang phục cho Tiệc Công sở (Business Dining) & Sự kiện Đặc biệt\n\nNhiều sinh viên bối rối khi nhận thiệp mời có ghi *\"Smart Casual\"*, *\"Cocktail Attire\"* hay *\"Tiệc giao lưu sau hội thảo\"*. Dưới đây là quy tắc an toàn cho ba dịp đặc biệt thường gặp:\n\n- **Tiệc trưa / Tiệc tối công việc (Business Lunch / Dinner):** Nếu tiệc diễn ra ngay sau giờ làm, trang phục **Business Professional** là lựa chọn an toàn nhất (nữ có thể thêm một chiếc khăn lụa hoặc khuyên tai thanh lịch để chuyển sắc thái từ văn phòng sang tiệc tối; nam giữ blazer gọn gàng). Tránh mặc đồ quá bó gây khó chịu khi ngồi ăn lâu hoặc tay áo quá dài rộng dễ quệt vào đĩa thức ăn.\n- **Sự kiện ngoài trời / Team Building doanh nghiệp:** Ưu tiên chất liệu thoáng khí thấm hút mồ hôi (cotton, linen pha), áo đồng phục công ty hoặc polo gọn gàng, giày thể thao sạch có độ bám tốt — vẫn đảm bảo lịch sự để sẵn sàng chụp ảnh truyền thông nội bộ.\n- **Chuyến công tác & Hội nghị đa văn hóa:** Xây dựng **tủ đồ con nhộng (Capsule Wardrobe)** gồm 2–3 món nền trung tính dễ phối chéo nhau, chọn vải ít nhăn và luôn kiểm tra quy chuẩn văn hóa trang phục của quốc gia đến công tác (ví dụ: trang phục kín vai và đầu gối khi thăm cơ sở tôn giáo hoặc gặp đối tác truyền thống).\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Xây dựng tủ đồ công sở tối giản (Capsule Wardrobe) cho sinh viên mới ra trường**\n> Với ngân sách tiết kiệm, một sinh viên năm cuối ngành Kinh tế số không cần mua 20 bộ đồ giá rẻ nhanh hỏng. Thay vào đó, bạn đầu tư vào 7 món nền chất lượng tốt dễ phối: 1 áo blazer xanh navy, 2 áo sơ mi (trắng, xanh nhạt), 1 áo polo trơn, 2 quần tây/chân váy (đen, xám be) và 1 đôi giày da tối giản. Chỉ với 7 món này, bạn có thể phối thành hơn 12 bộ trang phục đạt chuẩn từ Business Casual đến Business Professional cho cả tuần đi thực tập và đi phỏng vấn.\n\n> [!TIP]\n> **Kiểm tra \"Bài test 3 động tác\" trước gương**\n> Trước khi mặc một bộ trang phục mới đi phỏng vấn hoặc thuyết trình, hãy đứng trước gương làm 3 động tác: **(1) Ngồi xuống ghế, (2) Đưa tay bắt tay hoặc viết bảng, (3) Cúi nhẹ nhặt vật rơi**. Nếu trang phục vẫn phẳng phiu, thoải mái và không bị hở hay bó chặt, đó chính là bộ trang phục đạt chuẩn.\n> Nguồn: [OpenStax — College Success: Professional Readiness & Career Preparation](https://openstax.org/details/books/college-success).\n\n> [!WARNING]\n> **Đừng để \"Quá lố\" tại tiệc doanh nghiệp cuối năm (Year-End Party)**\n> Tiệc công ty là dịp thư giãn nhưng **vẫn là môi trường nghề nghiệp** nơi có mặt lãnh đạo và khách hàng. Trang phục quá hở hang hoặc mất kiểm soát tác phong trong tiệc tối có thể để lại hình ảnh bất lợi kéo dài suốt nhiều năm sau đó.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=muwkauOZjEI",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i03_vid1",
      "moduleId": "prf_m03",
      "itemType": "VIDEO",
      "title": "Video 3.1: Business Formal vs. Business Casual — What to Wear to an Interview (Indeed)",
      "summary": "So sánh trực quan trang phục Business Formal và Business Casual cùng cách chọn trang phục ghi điểm trong buổi phỏng vấn.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 6,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=OSQ_Q8PI8Y4",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i03_vid2",
      "moduleId": "prf_m03",
      "itemType": "VIDEO",
      "title": "Video 3.2: The Ultimate Guide to Business Casual (Inspire Style)",
      "summary": "Hướng dẫn cách phối trang phục Business Casual tinh tế, vừa vặn và chuyên nghiệp cho môi trường công sở hiện đại.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i03_fc",
      "moduleId": "prf_m03",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 3: Dress Codes & Executive Grooming (6 thẻ)",
      "summary": "Ôn tập 4 thuộc tính trang phục, Business Formal, Business Casual, Grooming và Capsule Wardrobe.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "prf_fc3_1",
            "front": "4 thuộc tính cốt lõi của trang phục chuyên nghiệp",
            "back": "Vừa vặn (Fit), Sạch sẽ – phẳng phiu (Neatness), Màu sắc – chất liệu hài hòa và Phù hợp bối cảnh/ngành nghề."
          },
          {
            "id": "prf_fc3_2",
            "front": "Business Formal (Trang phục trang trọng)",
            "back": "Vest đồng bộ màu tối (navy, xám than, đen), sơ mi sáng màu, cà vạt/giày da kín mũi — dùng cho phỏng vấn tài chính, lễ ký kết cấp cao."
          },
          {
            "id": "prf_fc3_3",
            "front": "Business Casual (Công sở thoải mái)",
            "back": "Sơ mi hoặc áo polo có cổ, quần tây/kaki hoặc váy midi, giày sạch tối giản — phổ biến tại công ty công nghệ, TMĐT."
          },
          {
            "id": "prf_fc3_4",
            "front": "Quy tắc \"Mặc trang trọng hơn một bậc\"",
            "back": "Khi đi phỏng vấn hoặc gặp đối tác lần đầu, chọn trang phục lịch sự hơn 1 bậc so với chuẩn mặc hằng ngày của công ty đó."
          },
          {
            "id": "prf_fc3_5",
            "front": "Executive Grooming (Chải chuốt cá nhân)",
            "back": "Sự chỉn chu về tóc tai, hơi thở, móng tay sạch gọn, mùi hương tinh tế và phụ kiện gọn gàng."
          },
          {
            "id": "prf_fc3_6",
            "front": "Tủ đồ con nhộng (Capsule Wardrobe)",
            "back": "Bộ sưu tập tinh gọn gồm 6–8 món trang phục màu trung tính chất lượng tốt, dễ dàng phối chéo tạo nhiều bộ công sở thanh lịch."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i03_quiz",
      "moduleId": "prf_m03",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 3: Trang phục Công sở & Diện mạo Chuyên nghiệp (6 câu • 10 phút)",
      "summary": "Kiểm tra khả năng phân biệt Dress Codes và áp dụng chuẩn Grooming trong các bối cảnh kinh doanh (CLO1, CLO2, CLO3).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "prf_q03_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3",
            "content": "Thuộc tính nào quan trọng nhất giúp một bộ trang phục công sở trông chuyên nghiệp ngay cả khi không phải hàng hiệu đắt tiền?",
            "options": [
              {
                "id": "a",
                "text": "Độ vừa vặn cơ thể, sạch sẽ, phẳng phiu và phù hợp với bối cảnh giao tiếp"
              },
              {
                "id": "b",
                "text": "Có in logo thương hiệu thời trang cỡ lớn phủ kín toàn bộ mặt áo"
              },
              {
                "id": "c",
                "text": "Phối càng nhiều màu sắc neon chói mắt càng tốt"
              },
              {
                "id": "d",
                "text": "Mặc đồ rộng hơn cỡ cơ thể ít nhất 2 kích thước"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sự vừa vặn (Fit), phẳng phiu sạch sẽ và đúng hoàn cảnh tạo nên vẻ chỉn chu, đáng tin cậy vượt trội hơn giá tiền nhãn mác."
          },
          {
            "id": "prf_q03_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3",
            "content": "Trang phục gồm bộ vest đồng bộ màu xanh navy/xám than, áo sơ mi trắng, cà vạt và giày da bít mũi thuộc cấp độ Dress Code nào?",
            "options": [
              {
                "id": "a",
                "text": "Business Formal"
              },
              {
                "id": "b",
                "text": "Smart Casual"
              },
              {
                "id": "c",
                "text": "Trang phục thể thao ngoài trời"
              },
              {
                "id": "d",
                "text": "Trang phục mặc nhà"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Business Formal là chuẩn trang trọng nhất trong công việc, thường áp dụng trong ngân hàng, luật, hội nghị và lễ ký kết lớn."
          },
          {
            "id": "prf_q03_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3",
            "content": "Nguyên tắc sử dụng nước hoa và phụ kiện trong phòng họp kín của doanh nghiệp là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tinh giản phụ kiện (tối đa 2–3 điểm nhấn nhỏ) và dùng mùi hương thật nhẹ nhàng để tránh gây dị ứng hoặc khó chịu cho người xung quanh"
              },
              {
                "id": "b",
                "text": "Xịt nước hoa nồng đậm toàn thân để cả tầng văn phòng đều nhận ra bạn"
              },
              {
                "id": "c",
                "text": "Đeo nhiều vòng tay kim loại va chạm phát ra tiếng kêu lớn khi thuyết trình"
              },
              {
                "id": "d",
                "text": "Đeo kính râm tối màu suốt buổi họp trong nhà để trông cá tính hơn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Phòng họp kín có điều hòa dễ khuếch đại mùi hương mạnh; sự tinh giản về phụ kiện và mùi hương thể hiện sự tinh tế với tập thể."
          },
          {
            "id": "prf_q03_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3",
            "content": "Lợi ích thiết thực nhất của việc xây dựng Tủ đồ con nhộng (Capsule Wardrobe) cho sinh viên mới đi làm là gì?",
            "options": [
              {
                "id": "a",
                "text": "Tiết kiệm chi phí và thời gian chọn đồ mỗi sáng nhưng vẫn luôn có nhiều cách phối thanh lịch, đồng bộ"
              },
              {
                "id": "b",
                "text": "Phải mua sắm quần áo mới mỗi tuần theo xu hướng ngắn hạn"
              },
              {
                "id": "c",
                "text": "Chỉ được phép mặc duy nhất một bộ quần áo suốt cả tháng không giặt"
              },
              {
                "id": "d",
                "text": "Không thể áp dụng khi đi công tác xa"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Các món đồ cơ bản màu trung tính dễ phối chéo giúp tối ưu ngân sách sinh viên và duy trì hình ảnh chỉn chu ổn định."
          },
          {
            "id": "prf_q03_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3",
            "content": "Bạn sắp đi phỏng vấn tại một công ty công nghệ nơi nhân viên thường mặc áo thun và quần jeans (Smart Casual). Lựa chọn trang phục nào thông minh nhất?",
            "options": [
              {
                "id": "a",
                "text": "Mặc trang trọng hơn một bậc (Business Casual/Professional: áo sơ mi hoặc polo phẳng phiu phối quần tây/blazer nhẹ và giày sạch)"
              },
              {
                "id": "b",
                "text": "Mặc quần đùi, áo ba lỗ và mang dép lê để hòa nhập không khí thoải mái"
              },
              {
                "id": "c",
                "text": "Mặc lễ phục dạ hội Black Tie lấp lánh vào buổi sáng"
              },
              {
                "id": "d",
                "text": "Mặc áo sơ mi nhàu nhĩ vì cho rằng công ty công nghệ không quan tâm ngoại hình"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quy tắc nâng một bậc (Dress one level up) thể hiện sự nghiêm túc với cơ hội nghề nghiệp mà vẫn hòa hợp văn hóa doanh nghiệp."
          },
          {
            "id": "prf_q03_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 3",
            "content": "Bạn được mời dự tiệc tối giao lưu cuối năm của doanh nghiệp có sự tham dự của Ban Giám đốc và đối tác lớn. Cách chuẩn bị diện mạo nào phù hợp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Chọn trang phục thanh lịch đúng Dress Code ghi trên thiệp mời (Cocktail/Business Formal), kiểm tra độ thoải mái khi ngồi ăn và giữ tác phong lịch thiệp suốt buổi tiệc"
              },
              {
                "id": "b",
                "text": "Chọn trang phục quá ngắn hoặc quá hở hang vì đây là tiệc giải trí ngoài giờ làm việc"
              },
              {
                "id": "c",
                "text": "Mặc nguyên bộ đồ tập gym đi thẳng tới nhà hàng sang trọng"
              },
              {
                "id": "d",
                "text": "Không cần đọc quy định trang phục trên thiệp mời"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tiệc công ty vẫn là không gian mở rộng của môi trường nghề nghiệp; tuân thủ Dress Code và sự chừng mực giúp nâng tầm uy tín cá nhân."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i04_art1",
      "moduleId": "prf_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.1: Tâm lý học Hình ảnh Cá nhân, Sức khỏe Thể chất – Tinh thần & Ngôn ngữ Cơ thể",
      "summary": "Mối liên hệ giữa hình ảnh cá nhân và sự tự tin, quản trị sức khỏe thể chất – trí tuệ cảm xúc (EQ) và làm chủ tư thế, ánh mắt, giọng nói.",
      "contentText": "## 1. Tâm lý học của Hình ảnh Cá nhân (Self-Image & Enclothed Cognition)\n\n**Hình ảnh cá nhân** (*Personal Image*) được tạo nên từ sự hòa quyện giữa **nội lực bên trong** (tri thức, giá trị sống, trí tuệ cảm xúc) và **biểu hiện bên ngoài** (diện mạo, tư thế, giọng nói, cách ứng xử). Trong tâm lý học ứng dụng, hiện tượng **Nhận thức qua Trang phục** (*Enclothed Cognition* — nghiên cứu của Adam & Galinsky, 2012) chứng minh rằng cách bạn chăm chút diện mạo không chỉ thay đổi cách người khác nhìn nhận bạn, mà còn trực tiếp nâng cao mức độ tập trung, tư duy trừu tượng và sự tự tin của chính bạn.\n\n### 2. Nền tảng Sức khỏe Thể chất & Sức khỏe Tâm thần (Holistic Well-being)\n\nThần thái chuyên nghiệp không thể giả tạo bền vững nếu cơ thể kiệt sức hay tinh thần bất ổn. Một chuyên gia kinh tế số bền bỉ luôn chăm sóc đồng thời hai trụ cột:\n\n- **Sức khỏe thể chất (Physical Well-being):**\n  - *Giấc ngủ đủ 7–8 giờ:* Thiếu ngủ kéo dài làm giảm khả năng kiểm soát cảm xúc, suy giảm trí nhớ làm việc và tạo vẻ mệt mỏi thiếu sức sống trên gương mặt.\n  - *Vận động đều đặn & Dinh dưỡng cân bằng:* Duy trì ít nhất 30 phút vận động/ngày (đi bộ nhanh, bơi lội, tập gym hoặc yoga) giúp cải thiện cột sống, dáng đi thẳng và nguồn năng lượng ổn định suốt ngày dài làm việc.\n- **Sức khỏe tâm thần & Trí tuệ cảm xúc (Mental Well-being & EQ):**\n  - *Tự nhận thức (Self-awareness):* Nhận diện sớm các tác nhân gây căng thẳng (*stress triggers*) trước kỳ thi, bảo vệ đồ án hay áp lực KPI.\n  - *Tự điều chỉnh cảm xúc (Self-regulation):* Áp dụng kỹ thuật hít thở sâu `4–4–4–4` (*Box Breathing*) trước khi thuyết trình hoặc khi đối diện phản hồi gay gắt để giữ bình tĩnh và phản ứng có suy nghĩ thay vì bộc phát.\n  - *Thấu cảm (Empathy):* Đặt mình vào góc nhìn của đồng đội và khách hàng giúp giảm xung đột và xây dựng mối quan hệ tin cậy lâu dài.\n\n### 3. Làm chủ Tư thế, Thần thái & Ngôn ngữ Cơ thể (Body Language)\n\nNghiên cứu giao tiếp cho thấy khi thông điệp mang sắc thái cảm xúc hoặc thái độ, **ngôn ngữ phi ngôn ngữ** (nét mặt, ánh mắt, tư thế, tông giọng) tác động mạnh mẽ hơn cả ngôn từ đơn thuần:\n\n- **Tư thế đứng và ngồi chuẩn mực:** Giữ lưng thẳng tự nhiên, mở nhẹ hai vai (tránh gù lưng hay khoanh tay chặt trước ngực tạo cảm giác phòng thủ), hai chân đặt vững vàng. Khi ngồi ghế phỏng vấn, không ngả người quá sâu hay rung đùi liên tục.\n- **Giao tiếp bằng ánh mắt (Eye Contact):** Duy trì ánh mắt ấm áp khoảng **60–70%** thời gian trò chuyện (nhìn vào vùng tam giác giữa hai mắt và sống mũi), đảo mắt đều khắp phòng khi thuyết trình trước đám đông thay vì chỉ nhìn chằm chằm vào màn hình slide.\n- **Cử chỉ tay & Giọng nói:** Dùng lòng bàn tay mở (*open palms*) khi giải thích để truyền cảm giác chân thành, minh bạch; điều chỉnh tốc độ nói vừa phải, ngắt nghỉ đúng nhịp và hạ nhẹ giọng ở cuối câu khẳng định để tạo độ tin cậy.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Thay đổi tư thế và giọng nói trước buổi bảo vệ khóa luận**\n> Trước khi vào phòng bảo vệ đồ án, một sinh viên thường có thói quen cúi mặt nhìn điện thoại, co vai và nói rất nhanh vì hồi hộp khiến hội đồng khó nghe rõ lập luận. Sau khi luyện tập 2 phút giữ tư thế đứng thẳng mở vai, hít thở sâu theo nhịp `4–4–4–4`, giữ ánh mắt lần lượt với từng thành viên hội đồng và chủ động dừng 1 giây sau mỗi ý chính, bài trình bày của bạn trở nên đĩnh đạc, rõ ràng và đạt điểm xuất sắc.\n\n> [!TIP]\n> **Ghi hình 60 giây tự luyện ngôn ngữ cơ thể**\n> Hãy dùng điện thoại quay lại cảnh bạn tự giới thiệu bản thân trong 60 giây, sau đó xem lại một lần ở chế độ **tắt tiếng** để soi tư thế, ánh mắt, cử chỉ tay và một lần **chỉ nghe tiếng** để kiểm tra tốc độ nói và các từ đệm thừa (*\"ờ, à, kiểu như là\"*).\n> Nguồn: [Communication in the Real World — UMN Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/communication-in-the-real-world-an-introduction-to-communication-studies).\n\n> [!WARNING]\n> **Tránh \"Ngôn ngữ cơ thể mâu thuẫn với lời nói\"**\n> Nói *\"Tôi rất hào hứng với dự án này\"* nhưng gương mặt căng thẳng, mắt nhìn xuống đất và giọng đều đều thiếu sức sống sẽ khiến người nghe tin vào tín hiệu phi ngôn ngữ hơn là lời bạn nói.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i04_art2",
      "moduleId": "prf_m04",
      "itemType": "ARTICLE",
      "title": "Bài 4.2: Xây dựng Thương hiệu Cá nhân (Personal Branding) & Dấu chân Số trên LinkedIn",
      "summary": "Khung 3 bước định vị thương hiệu cá nhân, tối ưu hồ sơ LinkedIn chuẩn nhà tuyển dụng và quản trị dấu chân số (Digital Footprint) an toàn.",
      "contentText": "## 1. Thương hiệu Cá nhân (Personal Branding) trong Kỷ nguyên Kinh tế số\n\nNhà sáng lập Amazon Jeff Bezos từng định nghĩa ngắn gọn: **\"Thương hiệu của bạn là điều người khác nói về bạn khi bạn không có mặt trong phòng.\"** Trong nền kinh tế số, phòng họp đó mở rộng ra toàn bộ không gian Internet — hơn **85% nhà tuyển dụng** tìm kiếm tên ứng viên trên Google và LinkedIn trước khi gửi thư mời phỏng vấn.\n\n**Xây dựng thương hiệu cá nhân** không phải là khoe khoang hay xây dựng hình ảnh \"hoàn hảo giả tạo\", mà là quá trình **định vị rõ giá trị độc đáo, năng lực chuyên môn và phong cách làm việc nhất quán** của bạn trên cả đời thực lẫn nền tảng số.\n\n### 2. Khung 3 bước Định vị Thương hiệu Cá nhân cho Sinh viên\n\n1. **Bước 1 — Khám phá Giá trị Cốt lõi (Discover):** Trả lời 3 câu hỏi: *(a) Bạn làm tốt nhất điều gì (thế mạnh kỹ năng)? (b) Bạn quan tâm giải quyết bài toán nào trong ngành Kinh tế số (phân tích dữ liệu, TMĐT, truyền thông số, tài chính số)? (c) Ba tính từ nào bạn muốn đồng đội nhớ tới khi nhắc tên mình (VD: Chỉn chu – Đúng hẹn – Sáng tạo)?*\n2. **Bước 2 — Đóng gói Tuyên ngôn Giá trị (Elevator Pitch 30 giây):** Cấu trúc chuẩn gồm: **Bạn là ai + Thế mạnh/Dự án tiêu biểu + Giá trị bạn mang lại cho tổ chức**. Ví dụ: *\"Em là Minh Tuấn, sinh viên năm ba ngành Kinh tế số. Em có nền tảng phân tích dữ liệu SQL/Power BI và từng thực hiện dự án tối ưu tỷ lệ chuyển đổi cho cửa hàng TMĐT tăng 18%. Em mong muốn đóng góp tư duy dữ liệu vào đội ngũ tăng trưởng của anh/chị.\"*\n3. **Bước 3 — Chia sẻ Giá trị Đều đặn (Share & Prove):** Thay vì chỉ ghi *\"thành thạo phân tích dữ liệu\"* trên CV, hãy đăng tải bài phân tích ngắn, sản phẩm đồ án môn học, biểu đồ trực quan hoặc bài học rút ra sau hội thảo để **chứng minh bằng sản phẩm thật** (*Show, Don't Just Tell*).\n\n### 3. Tối ưu Hồ sơ LinkedIn & Quản trị Dấu chân Số (Digital Footprint)\n\n| Hạng mục LinkedIn | Tiêu chuẩn chuyên nghiệp nên đạt | Lỗi thường gặp của sinh viên |\n| :--- | :--- | :--- |\n| **Ảnh đại diện (Avatar)** | Ảnh chân dung rõ nét, ánh sáng tự nhiên, nền trung tính, trang phục công sở, nụ cười thân thiện | Dùng ảnh cắt từ nhóm bạn, ảnh selfie mờ, ảnh nhân vật hoạt hình |\n| **Dòng tiêu đề (Headline)** | Ghi rõ định hướng & kỹ năng cốt lõi (VD: `Digital Economics Student | Data Analytics (SQL, BI) & E-Commerce`) | Chỉ ghi chung chung *\"Student at University\"* không có từ khóa ngành |\n| **Mục Giới thiệu (About)** | 2–3 đoạn ngắn kể câu chuyện học tập, kỹ năng nổi bật, dự án thực tế và thông tin liên hệ | Bỏ trống hoàn toàn hoặc sao chép câu sáo rỗng thiếu dẫn chứng |\n| **Dự án & Chứng chỉ** | Đính kèm link Portfolio, sản phẩm đồ án, chứng chỉ khóa học Mở (LMS/HubSpot/Google) | Liệt kê tên môn học nhưng không có sản phẩm minh chứng đi kèm |\n\nSong song với LinkedIn, hãy thường xuyên **kiểm toán dấu chân số (Digital Footprint Audit)**: gõ tên đầy đủ của bạn trên Google ở chế độ ẩn danh, rà soát cài đặt quyền riêng tư trên Facebook/TikTok/Instagram và gỡ bỏ hoặc ẩn những bài đăng công khai thiếu chừng mực, ngôn từ tiêu cực hay bình luận tranh cãi cảm tính.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Sinh viên nhận lời mời thực tập trước khi tốt nghiệp nhờ hồ sơ LinkedIn & Portfolio**\n> Từ học kỳ năm ba, một sinh viên ngành Kinh tế số đều đặn mỗi 2 tuần đăng 1 bài phân tích ngắn trên LinkedIn tóm tắt bài tập lớn môn Cơ sở dữ liệu, Digital Marketing và Giao tiếp đa phương tiện kèm đường link Portfolio cá nhân. Sau 5 tháng, bài phân tích dữ liệu hành vi mua sắm dịp Tết của bạn được một trưởng phòng phân tích tại doanh nghiệp bán lẻ chia sẻ lại và trực tiếp nhắn tin mời tham gia phỏng vấn thực tập có lương.\n\n> [!TIP]\n> **Bắt đầu từ \"Chiến lược 1–2–3\" mỗi tuần trên LinkedIn**\n> Mỗi tuần chỉ cần dành 20 phút: kết nối với **1** chuyên gia hoặc cựu sinh viên trong ngành (kèm lời nhắn ngắn lịch sự), để lại **2** bình luận đóng góp góc nhìn giá trị dưới bài viết chuyên môn, và chia sẻ **1** bài học hoặc sản phẩm học tập mỗi 2–3 tuần.\n> Nguồn: [OpenStax — College Success: Building Your Professional Brand](https://openstax.org/details/books/college-success).\n\n> [!WARNING]\n> **Không phóng đại thành tích hay đạo văn bài viết chuyên môn**\n> Giới chuyên môn trong cùng ngành rất hẹp và dễ dàng kiểm chứng. Mọi thông tin trên CV, LinkedIn và Portfolio phải trung thực 100%; nếu trích dẫn ý tưởng hoặc số liệu từ báo cáo khác, luôn ghi rõ tên tác giả và nguồn gốc.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=1sfM-xx7tHI",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i04_vid1",
      "moduleId": "prf_m04",
      "itemType": "VIDEO",
      "title": "Video 4.1: Body Language (LearnFree)",
      "summary": "Hướng dẫn dễ hiểu về cách sử dụng tư thế, ánh mắt, nét mặt và cử chỉ tay để truyền tải sự tự tin và chuyên nghiệp.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 5,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=oJWsHnQElXo",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i04_vid2",
      "moduleId": "prf_m04",
      "itemType": "VIDEO",
      "title": "Video 4.2: How to Build Your Personal Brand on LinkedIn for Students & Graduates (careermapTV)",
      "summary": "Chiến lược thực tế giúp sinh viên và người mới tốt nghiệp xây dựng hồ sơ LinkedIn và thương hiệu cá nhân thu hút nhà tuyển dụng.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 9,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i04_fc",
      "moduleId": "prf_m04",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 4: Hình ảnh Cá nhân, EQ & Personal Branding (6 thẻ)",
      "summary": "Ôn tập Enclothed Cognition, Box Breathing, Eye Contact, Elevator Pitch, LinkedIn Headline và Digital Footprint.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "prf_fc4_1",
            "front": "Nhận thức qua Trang phục (Enclothed Cognition)",
            "back": "Hiện tượng tâm lý học chứng minh trang phục chỉn chu tác động tích cực lên sự tự tin, tập trung và hiệu suất tư duy của chính người mặc."
          },
          {
            "id": "prf_fc4_2",
            "front": "Kỹ thuật thở Box Breathing (4–4–4–4)",
            "back": "Hít vào 4 giây – Giữ 4 giây – Thở ra 4 giây – Giữ 4 giây để nhanh chóng ổn định nhịp tim và kiểm soát căng thẳng trước khi thuyết trình."
          },
          {
            "id": "prf_fc4_3",
            "front": "Tỷ lệ giao tiếp mắt chuẩn mực (Eye Contact)",
            "back": "Duy trì ánh mắt tự nhiên khoảng 60–70% thời gian trò chuyện; đảo mắt đều khắp khán phòng khi thuyết trình."
          },
          {
            "id": "prf_fc4_4",
            "front": "Bài giới thiệu thang máy (Elevator Pitch 30 giây)",
            "back": "Cấu trúc 3 phần ngắn gọn: Bạn là ai + Thế mạnh/dự án minh chứng + Giá trị cụ thể bạn có thể đóng góp."
          },
          {
            "id": "prf_fc4_5",
            "front": "Nguyên tắc \"Show, Don't Just Tell\"",
            "back": "Chứng minh năng lực bằng sản phẩm thật (Portfolio, đồ án, phân tích, chứng chỉ) thay vì chỉ liệt kê tính từ tự nhận xét trên CV."
          },
          {
            "id": "prf_fc4_6",
            "front": "Kiểm toán dấu chân số (Digital Footprint Audit)",
            "back": "Định kỳ tìm kiếm tên mình trên Google và rà soát quyền riêng tư mạng xã hội để đảm bảo hình ảnh công khai luôn chuyên nghiệp."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i04_quiz",
      "moduleId": "prf_m04",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 4: Hình ảnh Cá nhân & Personal Branding (6 câu • 10 phút)",
      "summary": "Kiểm tra kiến thức về tâm lý học hình ảnh, sức khỏe tâm–thân, ngôn ngữ cơ thể và thương hiệu cá nhân số (CLO1, CLO2, CLO3).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "prf_q04_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4",
            "content": "Cấu trúc chuẩn của một bài tự giới thiệu ngắn trong 30 giây (Elevator Pitch) bao gồm những thành phần nào?",
            "options": [
              {
                "id": "a",
                "text": "Bạn là ai + Thế mạnh/dự án tiêu biểu + Giá trị bạn mang lại cho đối tác hoặc tổ chức"
              },
              {
                "id": "b",
                "text": "Kể chi tiết toàn bộ quá trình học từ bậc tiểu học đến hiện tại"
              },
              {
                "id": "c",
                "text": "Liệt kê toàn bộ sở thích cá nhân không liên quan công việc"
              },
              {
                "id": "d",
                "text": "Đọc thuộc lòng mức lương mong muốn ngay ở câu mở đầu"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Elevator Pitch súc tích trong 30 giây giúp người nghe nắm ngay định vị chuyên môn và giá trị hợp tác của bạn."
          },
          {
            "id": "prf_q04_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4",
            "content": "Tỷ lệ thời gian duy trì giao tiếp bằng ánh mắt (Eye Contact) tự nhiên, thân thiện trong một cuộc trò chuyện công việc là khoảng bao nhiêu?",
            "options": [
              {
                "id": "a",
                "text": "Khoảng 60–70% thời gian trò chuyện"
              },
              {
                "id": "b",
                "text": "0% — luôn nhìn xuống sàn nhà để tỏ vẻ khiêm tốn"
              },
              {
                "id": "c",
                "text": "100% — nhìn chằm chằm không chớp mắt vào người đối diện"
              },
              {
                "id": "d",
                "text": "Chỉ nhìn vào màn hình điện thoại khi đối phương đang nói"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Giao tiếp mắt 60–70% thể hiện sự lắng nghe và tự tin mà không gây áp lực hay khó chịu cho người đối diện."
          },
          {
            "id": "prf_q04_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4",
            "content": "Nguyên tắc \"Show, Don't Just Tell\" trong xây dựng thương hiệu cá nhân trên LinkedIn có ý nghĩa gì?",
            "options": [
              {
                "id": "a",
                "text": "Chứng minh năng lực bằng sản phẩm dự án, bài phân tích và kết quả cụ thể thay vì chỉ tự nhận xét chung chung"
              },
              {
                "id": "b",
                "text": "Chỉ đăng ảnh du lịch cá nhân mà không viết nội dung chuyên môn"
              },
              {
                "id": "c",
                "text": "Sao chép nguyên văn bài đăng của người nổi tiếng không ghi nguồn"
              },
              {
                "id": "d",
                "text": "Ẩn toàn bộ kinh nghiệm học tập và dự án để tạo sự bí ẩn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Minh chứng thực tế (Portfolio, đồ án, số liệu) tạo độ tin cậy vượt trội cho nhà tuyển dụng so với các tính từ sáo rỗng."
          },
          {
            "id": "prf_q04_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 4",
            "content": "Vì sao kiểm toán dấu chân số (Digital Footprint Audit) là bước không thể thiếu của sinh viên trước khi ứng tuyển thực tập?",
            "options": [
              {
                "id": "a",
                "text": "Vì phần lớn nhà tuyển dụng tra cứu tên ứng viên trên mạng xã hội và Google để đánh giá sự phù hợp văn hóa trước khi tuyển"
              },
              {
                "id": "b",
                "text": "Vì mọi doanh nghiệp đều cấm nhân viên sử dụng Internet"
              },
              {
                "id": "c",
                "text": "Để xóa sạch hoàn toàn sự hiện diện chuyên môn trên LinkedIn"
              },
              {
                "id": "d",
                "text": "Vì dấu chân số chỉ ảnh hưởng đến người làm trong ngành báo chí"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quản trị dấu chân số giúp loại bỏ rủi ro từ các nội dung công khai thiếu chừng mực và củng cố hình ảnh chuyên nghiệp nhất quán."
          },
          {
            "id": "prf_q04_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4",
            "content": "Một sinh viên Kinh tế số muốn tối ưu dòng tiêu đề (Headline) trên LinkedIn để thu hút nhà tuyển dụng mảng phân tích dữ liệu thương mại điện tử. Dòng tiêu đề nào hiệu quả nhất?",
            "options": [
              {
                "id": "a",
                "text": "Sinh viên Kinh tế số | Phân tích Dữ liệu (SQL, Power BI) & Tối ưu Thương mại điện tử"
              },
              {
                "id": "b",
                "text": "Sinh viên đang tìm việc làm gấp mọi ngành nghề"
              },
              {
                "id": "c",
                "text": "Học sinh chăm ngoan và thích nghe nhạc cuối tuần"
              },
              {
                "id": "d",
                "text": "Bỏ trống dòng tiêu đề để nhà tuyển dụng tự đoán"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Headline chứa đúng từ khóa chuyên môn, công cụ thành thạo và lĩnh vực định hướng giúp hồ sơ dễ dàng xuất hiện trong bộ lọc tìm kiếm của HR."
          },
          {
            "id": "prf_q04_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4",
            "content": "Ngay trước lượt thuyết trình dự án trước hội đồng doanh nghiệp, bạn cảm thấy tim đập nhanh, tay run và có xu hướng nói lắp. Biện pháp điều tiết tâm–thân hiệu quả nhất trong 2 phút chờ đợi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Giữ tư thế đứng thẳng mở vai, thực hiện 4–5 nhịp thở sâu Box Breathing (4–4–4–4) và nhẩm lại câu mở đầu chậm rãi"
              },
              {
                "id": "b",
                "text": "Uống vội 2 lon nước tăng lực và chạy đi chạy lại liên tục ngoài hành lang"
              },
              {
                "id": "c",
                "text": "Cúi gập người đọc nhanh toàn bộ 40 trang báo cáo trong 2 phút cuối"
              },
              {
                "id": "d",
                "text": "Nói thật nhanh không ngắt nghỉ để mau chóng kết thúc bài thuyết trình"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Thở sâu điều hòa nhịp tim kết hợp tư thế mở giúp ổn định hệ thần kinh và lấy lại sự điềm tĩnh, tự tin ngay lập tức."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i05_art1",
      "moduleId": "prf_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.1: Nghi thức Bàn tiệc Kinh doanh Kiểu Âu — Sơ đồ Bàn tiệc, Quy tắc BMW & Dao Nĩa",
      "summary": "Mục đích thực sự của bữa ăn kinh doanh, sơ đồ dụng cụ bàn tiệc kiểu Âu, quy tắc ghi nhớ BMW, sử dụng dao nĩa từ ngoài vào trong và tín hiệu nghỉ/xong bữa.",
      "contentText": "## 1. Bữa ăn Kinh doanh (Business Dining) — \"Phòng họp thứ hai\" của Doanh nhân\n\nTrong kinh doanh, nhiều thỏa thuận hợp tác quan trọng và vòng phỏng vấn cấp quản lý được tổ chức ngay trên bàn tiệc. Hãy ghi nhớ nguyên tắc vàng: **mục đích chính của bữa ăn kinh doanh là xây dựng mối quan hệ và trò chuyện công việc, KHÔNG phải để ăn cho thật no**. Sự tinh tế trên bàn tiệc thể hiện khả năng tự chủ, phông nền văn hóa và sự tôn trọng đối tác của bạn.\n\n### 2. Sơ đồ Bàn tiệc Kiểu Âu & Quy tắc ghi nhớ \"B–M–W\"\n\nKhi ngồi vào một bàn tiệc trang trọng kiểu Âu với nhiều đĩa, ly và bộ dao nĩa xếp hàng, bạn chỉ cần nhớ quy tắc **B–M–W** theo thứ tự từ trái sang phải:\n- **B — Bread (Bánh mì):** Đĩa bánh mì và dao phết bơ luôn nằm ở **bên TRÁI** của bạn.\n- **M — Meal (Món ăn chính):** Đĩa ăn chính nằm ở **CHÍNH GIỮA**.\n- **W — Water / Wine (Đồ uống):** Các loại ly nước lọc và ly rượu vang luôn nằm ở **bên PHẢI** của bạn.\n\n### 3. Bốn quy tắc cốt lõi về Khăn ăn, Dao Nĩa và Tín hiệu trên Bàn tiệc\n\n1. **Khăn ăn (Napkin):** Ngay khi chủ tiệc đặt khăn ăn lên đùi (hoặc khi mọi người đã ổn định chỗ ngồi), bạn mở khăn gấp đôi và đặt gọn lên đùi. Nếu cần rời bàn tạm thời (đi vệ sinh), đặt khăn gọn lên **ghế ngồi** (tuyệt đối không đặt lên bàn). Khi kết thúc bữa ăn, gấp hờ khăn gọn gàng đặt sang **bên trái** đĩa ăn.\n2. **Quy tắc \"Từ ngoài vào trong\" (Outside-In):** Bộ dao nĩa được xếp theo trình tự món ăn: dùng cặp dụng cụ ở **ngoài cùng trước** (cho món khai vị/salad) và tiến dần vào trong (cho món chính). Dụng cụ tráng miệng (thìa/nĩa nhỏ) thường đặt nằm ngang phía trên đĩa chính.\n3. **Hai phong cách dùng dao nĩa quốc tế:**\n   - *Kiểu Châu Âu (Continental Style):* Tay trái giữ nĩa (úp răng nĩa xuống), tay phải giữ dao cắt từng miếng vừa ăn và đưa thẳng thức ăn lên miệng bằng tay trái mà không đổi tay.\n   - *Kiểu Mỹ (American Style):* Cắt 1–2 miếng thức ăn, sau đó đặt dao xuống mép trên đĩa và chuyển nĩa sang tay phải để ăn. Cả hai phong cách đều lịch sự — điều quan trọng là thao tác gọn nhẹ, không gây tiếng va chạm lách cách.\n4. **Ngôn ngữ tín hiệu đặt Dao Nĩa:**\n   - **Tín hiệu Tạm nghỉ (Resting):** Đặt dao và nĩa tạo hình **chữ V ngược** (hoặc vị trí `8 giờ 20 phút`) trên đĩa, lưỡi dao quay vào trong — báo cho nhân viên phục vụ biết bạn **chưa dùng xong**, đừng dọn đĩa.\n   - **Tín hiệu Đã dùng xong (Finished):** Đặt dao và nĩa **song song khép sát nhau** theo hướng chéo `4 giờ 20 phút` (lưỡi dao hướng vào trong, cán ở góc dưới phải) — báo hiệu nhân viên có thể thu dọn đĩa.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Xử lý tinh tế các tình huống bất ngờ trên bàn tiệc**\n> - *Làm rơi dao/nĩa xuống sàn:* Tuyệt đối không cúi xuống gầm bàn tự nhặt lên dùng tiếp; hãy ra hiệu nhẹ cho nhân viên phục vụ mang bộ dụng cụ mới sạch sẽ.\n> - *Bánh mì ăn kèm:* Dùng tay xé từng miếng nhỏ vừa ăn rồi mới phết bơ lên từng miếng, không dùng dao cắt đôi cả ổ bánh hay cắn trực tiếp nguyên ổ.\n> - *Món ăn khó ăn (tôm vỏ, mì sợi dài, xương):* Khi đi phỏng vấn ăn trưa hoặc tiếp đối tác quan trọng, hãy ưu tiên chọn những món gọn gàng dễ cắt (cá phi lê, ức gà, bò bít tết) để giữ phong thái tự tin khi trò chuyện.\n\n> [!TIP]\n> **Mẹo nhớ nhanh B–M–W bằng hai bàn tay**\n> Đặt nhẹ đầu ngón cái chạm ngón trỏ của cả hai bàn tay dưới mặt bàn: tay trái tạo thành hình chữ **b** (*Bread — bánh mì bên trái*), tay phải tạo thành hình chữ **d** (*Drink — đồ uống bên phải*). Bạn sẽ không bao giờ cầm nhầm ly nước hay lấy nhầm bánh mì của người ngồi cạnh!\n> Nguồn: [Business Communication for Success — UMN Open Textbook Library](https://open.umn.edu/opentextbooks/textbooks/business-communication-for-success).\n\n> [!WARNING]\n> **Không bao giờ đặt điện thoại, chìa khóa hay kính mát lên bàn tiệc**\n> Đặt điện thoại úp ngay cạnh đĩa ăn vẫn gửi đi tín hiệu ngầm rằng *\"màn hình này quan trọng hơn người đang ngồi trước mặt tôi\"*. Hãy cất điện thoại im lặng trong túi áo hoặc túi xách suốt bữa ăn kinh doanh.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i05_art2",
      "moduleId": "prf_m05",
      "itemType": "ARTICLE",
      "title": "Bài 5.2: Văn hóa Bàn tiệc Á Đông, Nghi thức Nâng ly, Phép lịch sự & Thanh toán Hóa đơn",
      "summary": "Văn hóa dùng đũa chuẩn mực tại Việt Nam – Nhật Bản – Trung Quốc, vị trí chỗ ngồi danh dự, nghệ thuật nâng ly – từ chối rượu tinh tế và quy tắc thanh toán.",
      "contentText": "## 1. Văn hóa Bàn tiệc Á Đông & Những điều Kiêng kỵ khi Dùng Đũa\n\nTại Việt Nam, Nhật Bản, Hàn Quốc và Trung Quốc, bàn tiệc không chỉ là nơi ăn uống mà còn là không gian thể hiện **lòng hiếu khách, thứ bậc kính trên nhường dưới và tinh thần gắn kết tập thể**. Bên cạnh lời mời trước bữa ăn (*\"Mời cả nhà dùng bữa\"* tại Việt Nam, *\"Itadakimasu\"* tại Nhật Bản), người chuyên nghiệp cần tuân thủ nghiêm ngặt **5 quy tắc dùng đũa quốc tế**:\n\n1. **Không cắm đũa thẳng đứng vào bát cơm:** Đây là điều kiêng kỵ lớn nhất tại Việt Nam, Nhật Bản và Trung Quốc vì gợi liên tưởng đến nén hương cúng người đã khuất.\n2. **Không chuyền thức ăn trực tiếp từ đũa sang đũa:** Tương tự nghi thức gắp cốt trong tang lễ tại Nhật Bản — luôn gắp thức ăn đặt vào bát hoặc đĩa của đối phương.\n3. **Không dùng đũa chỉ trỏ vào người khác, gõ lên thành bát hay bới lật tìm miếng ngon** trong đĩa thức ăn chung.\n4. **Dùng đũa/thìa gắp chung (Serving Chopsticks):** Khi gắp từ đĩa chung trên bàn tiệc tròn xoay (*Lazy Susan*), luôn dùng đôi đũa hoặc muỗng gắp chung đi kèm để đảm bảo vệ sinh.\n5. **Đặt đũa gọn trên gác đũa (Chopstick Rest):** Khi tạm nghỉ trò chuyện hoặc kết thúc bữa ăn, đặt hai chiếc đũa song song gọn gàng trên đồ gác đũa hoặc mép đĩa, tránh đặt chéo chữ X.\n\n### 2. Sơ đồ Vị trí Ngồi (Seating Protocol), Nâng ly & Từ chối Đồ uống Có cồn\n\n- **Vị trí danh dự (Seat of Honor):** Trong nhà hàng, **chủ tiệc (Host)** thường nhường vị trí đẹp nhất — quay mặt ra cửa chính hoặc nhìn ra khung cảnh đẹp nhất (không quay lưng ra cửa hay ngồi sát lối đi phục vụ) — cho **khách quý (Guest of Honor)**; chủ tiệc ngồi đối diện hoặc ngay bên cạnh để thuận tiện điều phối phục vụ.\n- **Nghi thức nâng ly (Toasting):** Khi cụng ly với người lớn tuổi hơn hoặc cấp trên theo văn hóa Á Đông, hãy **đặt miệng ly của mình thấp hơn nhẹ** so với miệng ly của họ để tỏ lòng kính trọng, duy trì ánh mắt và mỉm cười.\n- **Cách từ chối rượu bia tinh tế:** Nếu bạn không uống rượu bia (vì sức khỏe, lái xe hay nguyên tắc cá nhân), đừng giải thích dài dòng hay tỏ thái độ khó chịu. Hãy mỉm cười nâng ly trà hoặc nước lọc/nước ép và nói lịch sự: *\"Em xin phép nâng ly trà chúc mừng sự hợp tác thành công của hai bên ạ.\"*\n\n### 3. Quy tắc Mời ăn, Thanh toán Hóa đơn & Xử lý Văn hóa Khác biệt\n\n| Bối cảnh bàn tiệc | Quy tắc ứng xử chuẩn mực |\n| :--- | :--- |\n| **Ai là người thanh toán?** | Nguyên tắc bất di bất dịch: **Ai là người chủ động mời (Host) thì người đó thanh toán**. Để tránh cảnh giằng co hóa đơn kém duyên tại bàn, chủ tiệc nên thanh toán kín đáo trước với thu ngân hoặc trao thẻ thanh toán gọn nhẹ khi kết thúc bữa ăn. |\n| **Ăn tiệc Buffet doanh nghiệp** | Không lấy thức ăn chất cao ngất một đĩa; lấy từng lượng vừa ăn, dùng đĩa sạch mới cho mỗi lượt lấy đồ và giữ tay phải khô thoáng để sẵn sàng bắt tay giao lưu. |\n| **Khách có chế độ ăn riêng** | Chủ tiệc luôn hỏi trước về dị ứng thực phẩm hoặc chế độ ăn (chay, Halal, không hải sản) trước khi đặt thực đơn — sự chu đáo này ghi điểm tuyệt đối với đối tác quốc tế. |\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Chuẩn bị tiệc tiếp đón đối tác Malaysia và Nhật Bản tại TP.HCM**\n> Trước khi tiếp đoàn đối tác gồm 2 khách hàng Hồi giáo từ Malaysia và 2 kỹ sư Nhật Bản, chuyên viên phụ trách sự kiện chủ động gửi email hỏi trước chế độ ăn kiêng. Kết quả là nhóm đã chọn nhà hàng có chứng nhận **Halal** (không thịt heo, không dùng rượu nấu ăn) và chuẩn bị thêm lựa chọn trà xanh/nước ép cao cấp thay cho rượu vang. Sự tinh tế này giúp bầu không khí ký kết hợp đồng diễn ra cực kỳ cởi mở và tôn trọng lẫn nhau.\n\n> [!TIP]\n> **Đồng bộ nhịp độ ăn uống với Chủ tiệc (Pacing)**\n> Hãy bắt đầu ăn khi chủ tiệc cầm đũa/nĩa (hoặc khi mọi người cùng bàn đều đã được phục vụ món) và giữ tốc độ ăn tương đồng với người đối diện — không ăn quá nhanh khiến đối phương thấy bị thúc giục, cũng không ăn quá chậm để cả bàn phải chờ một mình bạn.\n> Nguồn: [OpenStax — Business Ethics: Respecting Cultural Diversity in Global Business](https://openstax.org/details/books/business-ethics).\n\n> [!WARNING]\n> **Tuyệt đối không ép đối tác hoặc đồng nghiệp uống rượu bia**\n> Ép uống rượu bia không chỉ vi phạm quy định an toàn giao thông mà trong chuẩn mực kinh doanh hiện đại còn bị xem là hành vi thiếu tôn trọng ranh giới cá nhân và thiếu chuyên nghiệp.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=K4wSWaRaRQ8",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i05_vid1",
      "moduleId": "prf_m05",
      "itemType": "VIDEO",
      "title": "Video 5.1: Business Dining Etiquette (Niagara University)",
      "summary": "Hướng dẫn trực quan từng bước nghi thức bàn tiệc kinh doanh chuyên nghiệp từ cách dùng khăn ăn, bộ dao nĩa đến giao tiếp trên bàn ăn.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 6,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=HDTB7jsc0UY",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i05_vid2",
      "moduleId": "prf_m05",
      "itemType": "VIDEO",
      "title": "Video 5.2: Dining Etiquette & Table Manners (Art of Manliness)",
      "summary": "Minh họa chi tiết sơ đồ bàn tiệc, quy tắc từ ngoài vào trong, phong cách Châu Âu vs. Mỹ và tín hiệu nghỉ/xong bữa.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 7,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i05_fc",
      "moduleId": "prf_m05",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 5: Nghi thức Bàn tiệc Đông – Tây (6 thẻ)",
      "summary": "Ôn tập quy tắc BMW, Outside-In, tín hiệu dao nĩa nghỉ/xong, 5 điều kiêng kỵ dùng đũa và quy tắc thanh toán.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "prf_fc5_1",
            "front": "Quy tắc B–M–W trên bàn tiệc kiểu Âu",
            "back": "Từ trái sang phải: Bread (đĩa bánh mì bên trái) – Meal (đĩa ăn chính ở giữa) – Water/Wine (ly đồ uống bên phải)."
          },
          {
            "id": "prf_fc5_2",
            "front": "Quy tắc dùng dao nĩa \"Từ ngoài vào trong\"",
            "back": "Sử dụng cặp dao nĩa ở phía ngoài cùng trước cho món khai vị và tiến dần vào bên trong cho món chính."
          },
          {
            "id": "prf_fc5_3",
            "front": "Tín hiệu dao nĩa: Tạm nghỉ vs. Đã dùng xong",
            "back": "Tạm nghỉ: đặt chữ V ngược (8g20) lưỡi dao quay vào trong. Xong bữa: đặt song song khép sát chéo góc 4g20."
          },
          {
            "id": "prf_fc5_4",
            "front": "Vị trí đặt khăn ăn khi rời bàn tạm thời",
            "back": "Đặt khăn ăn gọn gàng lên ghế ngồi của bạn (chỉ đặt sang bên trái đĩa khi đã kết thúc hoàn toàn bữa ăn)."
          },
          {
            "id": "prf_fc5_5",
            "front": "Kiêng kỵ lớn nhất khi dùng đũa tại Á Đông",
            "back": "Tuyệt đối không cắm đũa thẳng đứng vào bát cơm và không chuyền thức ăn trực tiếp từ đũa sang đũa."
          },
          {
            "id": "prf_fc5_6",
            "front": "Quy tắc thanh toán hóa đơn trong bữa ăn kinh doanh",
            "back": "Người chủ động mời (Host) là người thanh toán; nên thanh toán kín đáo để tránh giằng co hóa đơn kém duyên tại bàn."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i05_assign",
      "moduleId": "prf_m05",
      "itemType": "ASSIGNMENT",
      "title": "Bài tập Giữa kỳ (20%): Thuyết trình & Nhập vai Xử lý Tình huống Tác phong Chuyên nghiệp (RUB018b)",
      "summary": "Thuyết trình nhóm (10–12 phút) kết hợp đóng vai mô phỏng xử lý tình huống giao tiếp đa văn hóa, Dress Code và nghi thức bàn tiệc kinh doanh (CLO1, CLO2).",
      "contentText": "### Yêu cầu Bài tập Thuyết trình Nhóm Giữa kỳ (Trọng số 20% • RUB018b)\n\n**Chuẩn đầu ra đánh giá:** CLO1, CLO2.  \n**Mức dùng AI: AI-1** — Nhóm được phép dùng AI tạo sinh để gợi ý kịch bản tình huống nhập vai và rà soát diễn đạt; phần trình bày slide, phân tích chuẩn mực văn hóa, minh họa trang phục/nghi thức và phần nhập vai thực tế phải do các thành viên trong nhóm trực tiếp thực hiện và chịu trách nhiệm.\n\n#### Nội dung bắt buộc (Slide PDF/Canva + Video ngắn hoặc kịch bản nhập vai 3–4 phút)\n1. **Chọn 01 bối cảnh kinh doanh thực tế:** (a) Đón tiếp & họp bàn hợp đồng với đối tác quốc tế (Nhật Bản / Hoa Kỳ / Đức / Malaysia), (b) Tiệc trưa/tối kinh doanh kiểu Âu–Á, hoặc (c) Phỏng vấn tuyển dụng & giao tiếp công sở tại tập đoàn đa quốc gia.\n2. **Trình diễn \"Tình huống Lỗi vs. Tình huống Chuẩn mực\":** Chỉ rõ ít nhất 5 lỗi tác phong/nghi thức thường gặp (trang phục, ngôn ngữ cơ thể, trao danh thiếp, Netiquette hoặc bàn tiệc) và diễn lại phương án ứng xử chuẩn mực.\n3. **Phân tích cơ sở lý thuyết:** Liên hệ mô hình văn hóa (High-Context/Low-Context), quy tắc Dress Code, quy tắc BMW/dùng đũa và quy trình L-A-S-T.\n4. **Phân công đóng góp thành viên:** Bảng phân vai rõ ràng từng thành viên trong nhóm.\n\n#### Thang điểm đánh giá theo Rubric RUB018b (Tổng 100%)\n- **Hình thức trình bày thuyết trình (15%):** Font chữ, màu sắc rõ ràng; bố cục logic; hình ảnh, bảng biểu minh họa hợp lý và đẹp mắt.\n- **Nội dung trình bày (35%):** Đầy đủ chuẩn mực văn hóa – nghi thức, có minh họa thực tế cập nhật, phân tích sâu sắc và giải pháp chuẩn xác.\n- **Hỗ trợ kỹ thuật (15%):** Sử dụng hiệu quả PowerPoint/Canva và đạo cụ/video/hình ảnh mô phỏng tình huống.\n- **Kỹ năng thuyết trình (25%):** Trình bày lưu loát, tự tin, đúng trọng tâm; tương tác tốt với lớp; trả lời câu hỏi đầy đủ và phối hợp nhóm nhịp nhàng.\n- **Thời gian (10%):** Đúng khung 10–12 phút quy định.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Hình thức trình bày thuyết trình (Font chữ, màu sắc, bố cục logic, hình ảnh minh họa)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Hình thức trình bày thuyết trình (Font chữ, màu sắc, bố cục logic, hình ảnh minh họa)"
          },
          {
            "criterion": "Nội dung trình bày (Phân tích chuẩn mực văn hóa, minh họa tình huống cập nhật & sâu sắc)",
            "weightPercent": 35,
            "maxPoints": 3.5,
            "description": "Nội dung trình bày (Phân tích chuẩn mực văn hóa, minh họa tình huống cập nhật & sâu sắc)"
          },
          {
            "criterion": "Hỗ trợ kỹ thuật (Phối hợp hiệu quả Slide, video nhập vai, hình ảnh và đạo cụ minh họa)",
            "weightPercent": 15,
            "maxPoints": 1.5,
            "description": "Hỗ trợ kỹ thuật (Phối hợp hiệu quả Slide, video nhập vai, hình ảnh và đạo cụ minh họa)"
          },
          {
            "criterion": "Kỹ năng thuyết trình (Tự tin, lưu loát, tương tác lớp, phản biện & phối hợp nhóm)",
            "weightPercent": 25,
            "maxPoints": 2.5,
            "description": "Kỹ năng thuyết trình (Tự tin, lưu loát, tương tác lớp, phản biện & phối hợp nhóm)"
          },
          {
            "criterion": "Quản lý thời gian (Đúng khung 10–12 phút quy định)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Quản lý thời gian (Đúng khung 10–12 phút quy định)"
          }
        ]
      },
      "estimatedMinutes": 60,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i05_quiz",
      "moduleId": "prf_m05",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 5: Nghi thức Bàn tiệc Kinh doanh (6 câu • 10 phút)",
      "summary": "Kiểm tra hiểu biết về quy tắc BMW, dùng dao nĩa, tín hiệu nghỉ/xong, văn hóa đũa Á Đông và thanh toán (CLO1, CLO2, CLO3).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "prf_q05_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5",
            "content": "Theo quy tắc B–M–W trên bàn tiệc kiểu Âu, vị trí của đĩa bánh mì (Bread) và ly đồ uống (Water/Wine) của bạn nằm ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "Đĩa bánh mì ở bên trái và ly đồ uống ở bên phải đĩa ăn chính"
              },
              {
                "id": "b",
                "text": "Đĩa bánh mì ở bên phải và ly đồ uống ở bên trái đĩa ăn chính"
              },
              {
                "id": "c",
                "text": "Cả đĩa bánh mì và ly đồ uống đều đặt ngay phía dưới đĩa ăn chính"
              },
              {
                "id": "d",
                "text": "Tùy ý lấy của bất kỳ người nào ngồi gần nhất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quy tắc B–M–W từ trái sang phải giúp xác định chính xác: Bread (trái) – Meal (giữa) – Water/Wine (phải)."
          },
          {
            "id": "prf_q05_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5",
            "content": "Khi đã dùng xong món ăn trên bàn tiệc kiểu Âu, bạn nên đặt dao và nĩa như thế nào để báo hiệu nhân viên phục vụ thu dọn đĩa?",
            "options": [
              {
                "id": "a",
                "text": "Đặt dao và nĩa song song khép sát nhau theo hướng chéo góc 4 giờ 20 phút, lưỡi dao hướng vào trong"
              },
              {
                "id": "b",
                "text": "Đặt dao và nĩa bắt chéo hình chữ X rộng ra hai mép bàn"
              },
              {
                "id": "c",
                "text": "Đặt dao sang bên trái bàn và cầm nĩa trên tay vẫy gọi phục vụ"
              },
              {
                "id": "d",
                "text": "Đặt ngược cán dao nĩa cắm thẳng vào cốc nước lọc"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đặt song song khép sát theo vị trí 4 giờ 20 phút là tín hiệu quốc tế báo đã hoàn thành món ăn."
          },
          {
            "id": "prf_q05_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5",
            "content": "Trong bữa ăn kinh doanh, nếu bạn cần rời bàn tiệc tạm thời vài phút (đi vệ sinh hoặc nghe cuộc gọi khẩn), bạn nên đặt khăn ăn ở đâu?",
            "options": [
              {
                "id": "a",
                "text": "Đặt gọn gàng lên ghế ngồi của bạn"
              },
              {
                "id": "b",
                "text": "Vo tròn khăn ăn rồi ném lên giữa đĩa thức ăn đang ăn dở"
              },
              {
                "id": "c",
                "text": "Mang theo khăn ăn ra tận hành lang nhà hàng"
              },
              {
                "id": "d",
                "text": "Đặt khăn ăn sang đĩa của người ngồi bên cạnh"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đặt khăn ăn lên ghế báo hiệu bạn sẽ quay lại tiếp tục bữa ăn; chỉ đặt khăn lên bàn bên trái đĩa khi đã dùng bữa xong."
          },
          {
            "id": "prf_q05_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5",
            "content": "Vì sao trong văn hóa bàn tiệc Nhật Bản, Trung Quốc và Việt Nam tuyệt đối kiêng kỵ cắm đũa thẳng đứng vào bát cơm?",
            "options": [
              {
                "id": "a",
                "text": "Vì hình ảnh đó gợi liên tưởng đến nén hương cúng người đã khuất trong nghi lễ tang ma"
              },
              {
                "id": "b",
                "text": "Vì làm hỏng bát sứ của nhà hàng"
              },
              {
                "id": "c",
                "text": "Vì đũa gỗ không thể đứng vững trong bát cơm"
              },
              {
                "id": "d",
                "text": "Vì quy định đó chỉ áp dụng cho trẻ em dưới 10 tuổi"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tránh các hành động gợi liên tưởng tang lễ (cắm đũa vào cơm, chuyền thức ăn bằng đũa sang đũa) là phép lịch sự cơ bản tại Á Đông."
          },
          {
            "id": "prf_q05_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5",
            "content": "Giữa bữa tiệc trưa với đối tác quan trọng, bạn vô tình làm rơi chiếc nĩa xuống sàn nhà. Cách xử lý tinh tế nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Giữ bình tĩnh để nguyên nĩa dưới sàn và ra hiệu nhẹ cho nhân viên phục vụ mang giúp một chiếc nĩa mới sạch sẽ"
              },
              {
                "id": "b",
                "text": "Chui ngay xuống gầm bàn tự nhặt nĩa lên rồi lau vào khăn ăn dùng tiếp"
              },
              {
                "id": "c",
                "text": "Mượn tạm nĩa của người ngồi kế bên để dùng chung"
              },
              {
                "id": "d",
                "text": "Kêu toáng lên xin lỗi liên tục 5 phút khiến cả bàn mất tự nhiên"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Không cúi xuống gầm bàn và nhờ phục vụ thay dụng cụ mới là cách xử lý điềm tĩnh, vệ sinh và chuyên nghiệp nhất."
          },
          {
            "id": "prf_q05_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5",
            "content": "Bạn không uống được rượu bia vì phải lái xe, nhưng đối tác nâng ly rượu vang chúc mừng ký kết hợp đồng. Bạn nên ứng xử như thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Mỉm cười nâng ly trà hoặc nước lọc/nước ép với miệng ly thấp hơn nhẹ và gửi lời chúc mừng hợp tác chân thành"
              },
              {
                "id": "b",
                "text": "Ngồi im không cầm bất kỳ chiếc ly nào và quay mặt đi chỗ khác"
              },
              {
                "id": "c",
                "text": "Gắng uống hết ly rượu dù biết sẽ mất an toàn khi lái xe về"
              },
              {
                "id": "d",
                "text": "Phê phán gay gắt việc đối tác chọn rượu vang ngay tại bàn tiệc"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nâng ly đồ uống không cồn kèm thái độ nhiệt tình, lịch thiệp vừa tôn trọng nghi thức chúc mừng vừa giữ vững nguyên tắc an toàn cá nhân."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i06_art1",
      "moduleId": "prf_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.1: Tác phong Làm việc Nhóm Chuyên nghiệp & Tổ chức Sự kiện / Showcase Doanh nghiệp",
      "summary": "5 hành vi của thành viên nhóm đáng tin cậy (mô hình Tuckman & RACI), quy trình lập kế hoạch tổ chức sự kiện/showcase chuyên nghiệp và nghi thức đón tiếp khách mời.",
      "contentText": "## 1. Tác phong Làm việc Nhóm Chuyên nghiệp (CLO2 & CLO3)\n\nTrong doanh nghiệp số hiện đại, không một dự án lớn nào hoàn thành bởi một cá nhân đơn độc. Làm việc nhóm chuyên nghiệp không chỉ là chia đều đầu việc, mà đòi hỏi sự phối hợp kỷ luật qua **4 giai đoạn phát triển nhóm của Bruce Tuckman** (*Forming — Storming — Norming — Performing*) và ứng dụng **Ma trận phân trách nhiệm RACI**:\n- **R (Responsible):** Người trực tiếp thực thi đầu việc.\n- **A (Accountable):** Người chịu trách nhiệm phê duyệt và cam kết kết quả cuối cùng (mỗi hạng mục chỉ có 1 người A).\n- **C (Consulted):** Người được tham vấn chuyên môn trước khi chốt.\n- **I (Informed):** Người được cập nhật tiến độ sau khi hoàn thành.\n\n### Năm tác phong vàng của thành viên nhóm đáng tin cậy\n1. **Cam kết tiến độ & Minh bạch sớm:** Không để đến sát giờ nộp mới báo *\"em chưa làm xong\"*; nếu gặp vướng mắc, báo nhóm trước ít nhất 24–48 giờ để kịp hỗ trợ.\n2. **Ghi biên bản họp ngắn gọn (Meeting Minutes):** Mọi buổi họp nhóm cần kết thúc bằng 3 thông tin rõ ràng: *Việc gì — Ai làm — Hạn chót khi nào*.\n3. **Lắng nghe chủ động & Phản biện xây dựng:** Khi góp ý, áp dụng mô hình **SBI** (*Situation — Behavior — Impact*: nêu bối cảnh cụ thể, hành vi quan sát được và tác động đến mục tiêu chung, tránh phán xét tính cách).\n4. **Chia sẻ công lao & Hỗ trợ kịp thời:** Không độc chiếm thành tích của nhóm và sẵn sàng san sẻ khi đồng đội gặp sự cố bất khả kháng.\n5. **Tôn trọng sự đa dạng phong cách:** Kết hợp hài hòa giữa thành viên hướng ngoại giỏi trình bày và thành viên hướng nội sâu sắc về phân tích, chuẩn bị hậu cần.\n\n### 2. Tổ chức Sự kiện, Hội thảo & Buổi Trình diễn / Showcase Chuyên nghiệp\n\nDù là tổ chức một hội thảo chuyên đề, ngày hội việc làm hay buổi trình diễn thời trang công sở (*Professional Dress Code Showcase* như tinh thần đề cương 079766), một sự kiện thành công đòi hỏi sự chỉn chu trong cả **3 giai đoạn**:\n\n- **Trước sự kiện (Pre-Event):** Xác định mục tiêu và thông điệp, lập kịch bản chi tiết theo từng phút (*Run of Show / Cue Sheet*), gửi thư mời trang trọng kèm thông tin địa điểm – Dress Code – RSVP, phân công ban đón tiếp/kỹ thuật/MC và tổng duyệt (*Rehearsal*) ít nhất 1 lần toàn bộ âm thanh, ánh sáng, slide.\n- **Trong sự kiện (On-Site Protocol):** Ban tổ chức có mặt sớm tối thiểu 60 phút, mặc đồng phục hoặc trang phục đồng bộ chuyên nghiệp; đón tiếp khách mời/diễn giả ngay từ cửa sảnh, chuẩn bị sẵn bảng tên, nước uống và dẫn về hàng ghế danh dự; luôn có phương án dự phòng (*Plan B*) cho lỗi micro, máy chiếu hay diễn giả đến muộn.\n- **Sau sự kiện (Post-Event):** Trong vòng 24–48 giờ, gửi **Thư cảm ơn (Thank-you Email)** cá nhân hóa đến diễn giả, nhà tài trợ và khách mời kèm ảnh sự kiện chất lượng cao, đồng thời tổ chức họp rút kinh nghiệm (*Post-Mortem*) ghi nhận điểm mạnh và điểm cần cải thiện.\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Cứu nguy sự cố kỹ thuật trong buổi Showcase của sinh viên**\n> Trong buổi hội thảo giao lưu doanh nghiệp do câu lạc bộ Kinh tế số tổ chức, laptop trình chiếu chính bất ngờ không nhận tín hiệu HDMI ngay trước giờ khai mạc 10 phút. Nhờ ban tổ chức đã chuẩn bị sẵn **Plan B** gồm 1 laptop dự phòng đã tải sẵn toàn bộ slide ở định dạng PDF + USB sao lưu và MC chủ động khuấy động mini-game giao lưu 3 phút, chương trình vẫn khai mạc đúng giờ mà khách mời không hề nhận ra sự cố.\n\n> [!TIP]\n> **Quy tắc \"Luôn có một người điều phối thời gian (Timekeeper)\"**\n> Trong mọi buổi thuyết trình nhóm hay sự kiện chuyên nghiệp, hãy phân công 1 thành viên ngồi hàng ghế đầu giơ thẻ báo hiệu còn `3 phút — 1 phút — Hết giờ` một cách tinh tế để diễn giả chủ động kết thúc trọn vẹn mà không bị cắt ngang.\n> Nguồn: [OpenStax — Organizational Behavior: Groups and Teams](https://openstax.org/details/books/organizational-behavior).\n\n> [!WARNING]\n> **Đừng quên \"Thư cảm ơn sau sự kiện\" (Post-Event Follow-up)**\n> Nhiều nhóm tổ chức sự kiện rất sôi nổi nhưng kết thúc xong là im bặt, không gửi lời cảm ơn hay hình ảnh cho diễn giả và đối tác. Chỉ một email cảm ơn chân thành trong 24 giờ sẽ giữ kết nối mở rộng cho hàng loạt cơ hội thực tập và hợp tác về sau.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 0
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i06_art2",
      "moduleId": "prf_m06",
      "itemType": "ARTICLE",
      "title": "Bài 6.2: Tác phong Phỏng vấn Tuyển dụng & Nghệ thuật Networking Xây dựng Mạng lưới Nghề nghiệp",
      "summary": "Quy trình 3 giai đoạn phỏng vấn (Trước – Trong – Sau), trả lời câu hỏi hành vi theo mô hình STAR và nghệ thuật kết nối chuyên nghiệp (Networking) bền vững.",
      "contentText": "## 1. Tác phong Phỏng vấn Tuyển dụng Toàn diện (Trước – Trong – Sau)\n\nBuổi phỏng vấn tuyển dụng là nơi hội tụ toàn bộ những gì bạn đã rèn luyện suốt 6 tuần: diện mạo, ngôn ngữ cơ thể, phép lịch sự và tư duy trình bày.\n\n### Giai đoạn 1: Chuẩn bị trước phỏng vấn\n- Nghiên cứu kỹ sản phẩm, mô hình kinh doanh, văn hóa doanh nghiệp và đọc kỹ bản mô tả công việc (JD).\n- Chuẩn bị sẵn 2 bản CV in sắc nét trên giấy tốt (nếu phỏng vấn trực tiếp), sổ tay nhỏ, bút viết và 3 câu chuyện thành tích cá nhân theo **mô hình STAR**:\n  - **S (Situation):** Bối cảnh dự án hoặc thử thách gặp phải.\n  - **T (Task):** Nhiệm vụ và mục tiêu cụ thể bạn đảm nhận.\n  - **A (Action):** Các hành động chính **chính bạn** đã thực hiện (dùng ngôi *\"Em/Tôi\"* thay vì chỉ nói *\"Nhóm em\"*).\n  - **R (Result):** Kết quả đo lường được bằng con số cụ thể và bài học rút ra.\n\n### Giai đoạn 2: Tác phong trong buổi phỏng vấn\n- Chào hỏi lịch sự từ bác bảo vệ đến lễ tân; bước vào phòng khi được mời, giữ nụ cười thân thiện, bắt tay tự tin và chờ người phỏng vấn mời ngồi.\n- Ngồi thẳng lưng hơi nghiêng nhẹ về phía trước thể hiện sự chú tâm; lắng nghe hết câu hỏi mới trả lời, cấu trúc câu trả lời gọn gàng 1–2 phút/câu.\n- Khi nhà tuyển dụng hỏi *\"Bạn có câu hỏi nào dành cho chúng tôi không?\"*, **tuyệt đối không trả lời \"Em không có câu hỏi nào\"** — hãy chuẩn bị sẵn 2 câu hỏi thông minh thể hiện sự cầu thị (ví dụ: *\"Những tiêu chí nào giúp một thực tập sinh hoàn thành xuất sắc công việc trong 3 tháng đầu tại phòng ban mình ạ?\"*).\n\n### Giai đoạn 3: Nghi thức sau phỏng vấn\n- Trong vòng **24 giờ**, gửi một **Email cảm ơn ngắn gọn** (4–5 dòng) nhắc lại 1 chi tiết thú vị bạn ấn tượng trong buổi trao đổi và khẳng định lại thiện chí đồng hành cùng doanh nghiệp.\n\n### 2. Nghệ thuật Networking — Xây dựng Mạng lưới Quan hệ Bền vững\n\nNhiều sinh viên ngại **Networking** vì nghĩ đó là hành vi \"nhờ vả, xin việc\" gượng gạo. Thực chất, Networking chuyên nghiệp là quá trình **xây dựng mối quan hệ hai chiều dựa trên sự tò mò chân thành và tinh thần trao giá trị**:\n\n| Kỹ năng Networking | Thực hành chuẩn mực tại sự kiện / hội thảo |\n| :--- | :--- |\n| **Mở đầu cuộc trò chuyện (Icebreaker)** | Hỏi những câu mở liên quan đến bối cảnh chung (*\"Anh/chị ấn tượng nhất với phần chia sẻ nào trong phiên thảo luận vừa rồi?\"*) |\n| **Lắng nghe nhiều hơn nói (Quy tắc 70/30)** | Dành 70% thời gian đặt câu hỏi gợi mở và lắng nghe chân thành, 30% chia sẻ ngắn gọn về bản thân — mọi người đều yêu thích người biết lắng nghe |\n| **Kết thúc lịch sự (Graceful Exit)** | Khi muốn chuyển sang kết nối người khác: *\"Rất vui được trò chuyện và học hỏi từ anh về mảng TMĐT. Em xin phép kết nối LinkedIn để giữ liên lạc và không làm mất thêm thời gian giao lưu của anh nhé!\"* |\n| **Duy trì kết nối (Follow-up 48h)** | Nhắn tin kết nối LinkedIn/Email trong vòng 48 giờ, nhắc lại bối cảnh gặp mặt và gửi kèm 1 bài viết/tài liệu hữu ích liên quan đến chủ đề hai người vừa bàn |\n\n> [!EXAMPLE]\n> **Ví dụ thực tiễn: Trả lời câu hỏi phỏng vấn bằng mô hình STAR**\n> *Câu hỏi:* \"Hãy kể về một lần nhóm em xảy ra bất đồng ý kiến.\"  \n> *Trả lời chuẩn STAR:* \"(S) Trong học phần dự án truyền thông số kỳ trước, nhóm 5 bạn bất đồng giữa việc làm video dài 5 phút hay chuỗi 3 video ngắn. (T) Với vai trò trưởng nhóm, em cần giúp cả nhóm thống nhất phương án tối ưu trước hạn nộp 1 tuần. (A) Em đề xuất hai bên cùng đối chiếu lại chân dung khách hàng mục tiêu là sinh viên và thử chạy khảo sát nhanh 30 bạn cùng khoa trong 24 giờ. (R) 83% chọn video ngắn; cả nhóm vui vẻ thống nhất sản xuất chuỗi 3 video 45 giây và đạt 9,5 điểm cao nhất lớp.\"\n\n> [!TIP]\n> **Biến sự hướng nội thành lợi thế khi Networking**\n> Bạn không cần phải nói chuyện với 50 người trong một buổi hội thảo để Networking thành công. Chỉ cần có **2–3 cuộc trò chuyện sâu sắc, chân thành** và duy trì kết nối sau sự kiện đã đủ tạo nên những mối quan hệ nghề nghiệp quý giá suốt nhiều năm.\n> Nguồn: [GCFGlobal — Job Success: Interviewing & Networking Skills](https://edu.gcfglobal.org/en/jobsuccess/).\n\n> [!WARNING]\n> **Không biến buổi Networking đầu tiên thành màn \"Xin việc trực diện\"**\n> Ngay lần đầu gặp gỡ đã dúi CV vào tay đối phương và hỏi *\"Anh có tuyển em không?\"* dễ tạo cảm giác bị lợi dụng. Hãy bắt đầu bằng việc tìm hiểu công việc của họ, học hỏi góc nhìn chuyên môn và xây dựng thiện cảm tự nhiên trước.",
      "config": {},
      "estimatedMinutes": 25,
      "sortOrder": 1
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=M2NFhwHyNhc",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i06_vid1",
      "moduleId": "prf_m06",
      "itemType": "VIDEO",
      "title": "Video 6.1: Body Language Experts Break Down Job Interview Etiquette (WIRED)",
      "summary": "Chuyên gia phân tích chi tiết tác phong, tư thế, ánh mắt và cách ứng xử ghi điểm tuyệt đối trong buổi phỏng vấn tuyển dụng.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 12,
      "sortOrder": 2
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "https://www.youtube.com/watch?v=jh_dlIye2Ug",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i06_vid2",
      "moduleId": "prf_m06",
      "itemType": "VIDEO",
      "title": "Video 6.2: How to Network — Networking Etiquette Tips for Professionals (Kara Ronin)",
      "summary": "Bí quyết bắt chuyện tự nhiên, duy trì cuộc hội thoại, kết thúc lịch sự và giữ liên lạc hiệu quả tại các sự kiện nghề nghiệp.",
      "contentText": "",
      "config": {},
      "estimatedMinutes": 8,
      "sortOrder": 3
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i06_fc",
      "moduleId": "prf_m06",
      "itemType": "FLASHCARDS",
      "title": "Flashcards Chương 6: Làm việc Nhóm, Sự kiện & Phỏng vấn (6 thẻ)",
      "summary": "Ôn tập Ma trận RACI, mô hình góp ý SBI, Run of Show, mô hình STAR, quy tắc 70/30 và Follow-up 24–48h.",
      "contentText": "",
      "config": {
        "flashcards": [
          {
            "id": "prf_fc6_1",
            "front": "Ma trận trách nhiệm RACI",
            "back": "Responsible (Người thực hiện) – Accountable (Người chịu trách nhiệm cuối cùng) – Consulted (Người tham vấn) – Informed (Người nhận thông báo)."
          },
          {
            "id": "prf_fc6_2",
            "front": "Mô hình góp ý xây dựng SBI",
            "back": "Situation (Bối cảnh cụ thể) – Behavior (Hành vi quan sát được) – Impact (Tác động lên công việc), giúp góp ý khách quan không công kích cá nhân."
          },
          {
            "id": "prf_fc6_3",
            "front": "Run of Show (Cue Sheet)",
            "back": "Kịch bản điều phối chi tiết từng mốc phút của sự kiện (MC, diễn giả, âm thanh, ánh sáng, chuyển cảnh) kèm phương án dự phòng Plan B."
          },
          {
            "id": "prf_fc6_4",
            "front": "Mô hình trả lời phỏng vấn STAR",
            "back": "Situation (Bối cảnh) – Task (Nhiệm vụ) – Action (Hành động của chính bạn) – Result (Kết quả đo lường cụ thể)."
          },
          {
            "id": "prf_fc6_5",
            "front": "Quy tắc 70/30 trong Networking",
            "back": "Dành khoảng 70% thời gian đặt câu hỏi gợi mở và lắng nghe chân thành, 30% thời gian chia sẻ ngắn gọn về bản thân."
          },
          {
            "id": "prf_fc6_6",
            "front": "Nghi thức Follow-up sau phỏng vấn / sự kiện",
            "back": "Gửi Email cảm ơn ngắn gọn, cá nhân hóa trong vòng 24–48 giờ để củng cố ấn tượng chuyên nghiệp và duy trì kết nối bền vững."
          }
        ]
      },
      "estimatedMinutes": 8,
      "sortOrder": 4
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i06_assign",
      "moduleId": "prf_m06",
      "itemType": "ASSIGNMENT",
      "title": "Tiểu luận Nhóm Cuối kỳ (50%): Cẩm nang Xây dựng Hình ảnh & Tác phong Chuyên nghiệp (RUB019b)",
      "summary": "Báo cáo tiểu luận nhóm (2.500–3.500 từ) phân tích chuẩn mực văn hóa – nghi thức kinh doanh và thiết kế Cẩm nang Tác phong & Thương hiệu Cá nhân cho sinh viên Kinh tế số (CLO1–CLO3).",
      "contentText": "### Yêu cầu Tiểu luận Nhóm Cuối kỳ (Trọng số 50% • RUB019b)\n\n**Chuẩn đầu ra đánh giá:** CLO1, CLO2, CLO3.  \n**Mức dùng AI: AI-1** — Nhóm được phép dùng AI tạo sinh để gợi ý dàn ý, kiểm tra lỗi chính tả và định dạng; toàn bộ phân tích chuẩn mực văn hóa, nghiên cứu tình huống ứng xử, hồ sơ mẫu LinkedIn/CV, kế hoạch sự kiện và lập luận phải do nhóm tự biên soạn, trích dẫn nguồn minh bạch theo chuẩn APA 7 và đính kèm bảng phân công tỷ lệ đóng góp thành viên.\n\n#### Cấu trúc báo cáo Tiểu luận chuẩn (2.500–3.500 từ)\n1. **Chương 1 — Cơ sở Lý thuyết về Tác phong Chuyên nghiệp & Chuẩn mực Đa văn hóa:** Phân tích vai trò ấn tượng đầu tiên, phép lịch sự công sở, giao tiếp số (Netiquette) và khung văn hóa High-Context vs. Low-Context trong môi trường kinh tế số Việt Nam.\n2. **Chương 2 — Bộ Quy chuẩn Diện mạo, Trang phục (Dress Codes) & Hình ảnh Cá nhân:** Thiết kế hướng dẫn 5 cấp độ Dress Code, checklist Grooming, quản trị sức khỏe tâm–thân, ngôn ngữ cơ thể và mẫu tối ưu hồ sơ LinkedIn + bài giới thiệu 30 giây (Elevator Pitch) cho sinh viên ngành Kinh tế số.\n3. **Chương 3 — Sổ tay Xử lý Tình huống Nghi thức Bàn tiệc & Giao tiếp Kinh doanh:** Phân tích tối thiểu 04 tình huống ứng xử thực tiễn (bàn tiệc Âu–Á, giao tiếp đối tác nước ngoài, sự cố công sở theo L-A-S-T, phỏng vấn theo STAR).\n4. **Chương 4 — Kế hoạch Tổ chức 01 Sự kiện / Workshop & Networking Sinh viên:** Lập bảng phân công RACI, kịch bản Run of Show, quy trình đón tiếp khách mời, Plan B và mẫu Email cảm ơn sau sự kiện.\n5. **Kết luận & Khuyến nghị:** Rút ra bài học phát triển bản thân và đề xuất lộ trình rèn luyện tác phong chuyên nghiệp cho sinh viên đại học.\n\n#### Thang điểm đánh giá theo Rubric RUB019b (Tổng 100%)\n- **Cấu trúc hợp lý (10%):** Bố cục khoa học, cân đối, logic; các phần liên kết chặt chẽ.\n- **Nội dung thành phần (40%):** Đầy đủ nội dung theo yêu cầu; phân tích chuẩn mực văn hóa, phép ứng xử và vận dụng vào tình huống xã hội – kinh doanh có minh chứng thực tiễn.\n- **Lập luận (20%):** Chặt chẽ, logic; phân tích rõ nguyên nhân, tác động và cách ứng xử phù hợp.\n- **Kết luận (20%):** Khái quát đúng nội dung; rút ra bài học và đề xuất giải pháp ứng xử khả thi.\n- **Hình thức trình bày chuẩn mực (10%):** Trình bày đúng quy định, format thống nhất, không lỗi chính tả, trích dẫn chuẩn.",
      "config": {
        "maxPoints": 10,
        "rubric": [
          {
            "criterion": "Cấu trúc hợp lý (Bố cục khoa học, cân đối, liên kết chặt chẽ giữa các phần)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Cấu trúc hợp lý (Bố cục khoa học, cân đối, liên kết chặt chẽ giữa các phần)"
          },
          {
            "criterion": "Nội dung thành phần (Phân tích đầy đủ chuẩn mực văn hóa, nghi thức & vận dụng có minh chứng thực tiễn)",
            "weightPercent": 40,
            "maxPoints": 4,
            "description": "Nội dung thành phần (Phân tích đầy đủ chuẩn mực văn hóa, nghi thức & vận dụng có minh chứng thực tiễn)"
          },
          {
            "criterion": "Lập luận (Chặt chẽ, logic; làm rõ nguyên nhân, tác động và giải pháp ứng xử phù hợp)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Lập luận (Chặt chẽ, logic; làm rõ nguyên nhân, tác động và giải pháp ứng xử phù hợp)"
          },
          {
            "criterion": "Kết luận (Khái quát trọng tâm, rút ra bài học và đề xuất giải pháp ứng xử khả thi)",
            "weightPercent": 20,
            "maxPoints": 2,
            "description": "Kết luận (Khái quát trọng tâm, rút ra bài học và đề xuất giải pháp ứng xử khả thi)"
          },
          {
            "criterion": "Hình thức trình bày chuẩn mực (Format nhất quán, không lỗi chính tả, trích dẫn đầy đủ)",
            "weightPercent": 10,
            "maxPoints": 1,
            "description": "Hình thức trình bày chuẩn mực (Format nhất quán, không lỗi chính tả, trích dẫn đầy đủ)"
          }
        ]
      },
      "estimatedMinutes": 90,
      "sortOrder": 5
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i06_quiz",
      "moduleId": "prf_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Trắc nghiệm Chương 6: Làm việc Nhóm, Sự kiện & Phỏng vấn (6 câu • 10 phút)",
      "summary": "Kiểm tra kỹ năng áp dụng RACI, SBI, Run of Show, mô hình STAR và Networking nghề nghiệp (CLO1, CLO2, CLO3).",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 10,
        "questions": [
          {
            "id": "prf_q06_1",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6",
            "content": "Trong ma trận phân công công việc RACI, mỗi đầu việc chỉ nên có duy nhất bao nhiêu người giữ vai trò A (Accountable — chịu trách nhiệm phê duyệt cuối cùng)?",
            "options": [
              {
                "id": "a",
                "text": "Duy nhất 1 người để tránh đùn đẩy trách nhiệm"
              },
              {
                "id": "b",
                "text": "Tất cả mọi thành viên trong tổ chức đều giữ vai trò A"
              },
              {
                "id": "c",
                "text": "Không cần ai giữ vai trò A"
              },
              {
                "id": "d",
                "text": "Ít nhất 5 người cho mỗi đầu việc nhỏ"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quy định duy nhất 1 người chịu trách nhiệm cuối cùng (Accountable) giúp quyết định rõ ràng và loại bỏ tình trạng cha chung không ai khóc."
          },
          {
            "id": "prf_q06_2",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 6",
            "content": "Bốn chữ cái trong mô hình trả lời câu hỏi phỏng vấn hành vi STAR lần lượt đại diện cho điều gì?",
            "options": [
              {
                "id": "a",
                "text": "Situation (Bối cảnh) – Task (Nhiệm vụ) – Action (Hành động) – Result (Kết quả)"
              },
              {
                "id": "b",
                "text": "Style (Phong cách) – Time (Thời gian) – Attire (Trang phục) – Room (Phòng họp)"
              },
              {
                "id": "c",
                "text": "Salary (Lương) – Travel (Du lịch) – Age (Tuổi tác) – Rank (Cấp bậc)"
              },
              {
                "id": "d",
                "text": "Slide – Table – Audio – Report"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Mô hình STAR giúp ứng viên trình bày kinh nghiệm thực tế mạch lạc, nêu bật hành động cá nhân và kết quả đo lường được."
          },
          {
            "id": "prf_q06_3",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6",
            "content": "Vì sao mô hình góp ý SBI (Situation – Behavior – Impact) hiệu quả hơn lối phê bình cảm tính trong làm việc nhóm?",
            "options": [
              {
                "id": "a",
                "text": "Vì tập trung vào bối cảnh, hành vi cụ thể và tác động lên công việc chung thay vì phán xét hay công kích tính cách cá nhân"
              },
              {
                "id": "b",
                "text": "Vì giúp che giấu hoàn toàn mọi lỗi sai của thành viên"
              },
              {
                "id": "c",
                "text": "Vì chỉ dùng để khen ngợi mà không bao giờ đề cập vấn đề cần sửa"
              },
              {
                "id": "d",
                "text": "Vì không cần lắng nghe phản hồi của người được góp ý"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Góp ý dựa trên dữ kiện quan sát được giúp đồng đội dễ dàng tiếp thu và điều chỉnh mà không cảm thấy bị xúc phạm cá nhân."
          },
          {
            "id": "prf_q06_4",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6",
            "content": "Khi nhà tuyển dụng kết thúc phần hỏi đáp và hỏi \"Bạn có câu hỏi nào dành cho công ty không?\", phản ứng nào chuyên nghiệp nhất?",
            "options": [
              {
                "id": "a",
                "text": "Đặt 1–2 câu hỏi đã chuẩn bị trước về mục tiêu công việc, kỳ vọng trong 3 tháng đầu hoặc văn hóa đội ngũ"
              },
              {
                "id": "b",
                "text": "Trả lời \"Em không có câu hỏi gì\" để kết thúc nhanh buổi phỏng vấn"
              },
              {
                "id": "c",
                "text": "Hỏi những thông tin cơ bản nhất vốn đã ghi rõ trên trang chủ công ty"
              },
              {
                "id": "d",
                "text": "Chỉ hỏi duy nhất về số ngày nghỉ phép và giờ tan làm sớm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Đặt câu hỏi sâu sắc chứng tỏ bạn đã nghiên cứu nghiêm túc về doanh nghiệp và thực sự mong muốn đóng góp giá trị."
          },
          {
            "id": "prf_q06_5",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6",
            "content": "Sau khi tham dự một hội thảo ngành Kinh tế số và trò chuyện rất ăn ý với một anh trưởng phòng phân tích dữ liệu, bạn nên làm gì trong vòng 48 giờ sau đó?",
            "options": [
              {
                "id": "a",
                "text": "Gửi lời mời kết nối LinkedIn kèm tin nhắn ngắn nhắc lại bối cảnh gặp mặt, cảm ơn chia sẻ và đính kèm 1 tài liệu hữu ích liên quan chủ đề hai người đã trao đổi"
              },
              {
                "id": "b",
                "text": "Chờ 6 tháng sau khi cần xin việc mới nhắn tin lần đầu tiên"
              },
              {
                "id": "c",
                "text": "Gửi tin nhắn hàng loạt giống hệt nhau không ghi tên người nhận"
              },
              {
                "id": "d",
                "text": "Nhắn tin yêu cầu anh giới thiệu thẳng vào vị trí quản lý ngay trong tối hôm đó"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Follow-up cá nhân hóa trong 48 giờ khi ký ức cuộc trò chuyện còn mới là chìa khóa biến một lần gặp gỡ thành mối quan hệ bền vững."
          },
          {
            "id": "prf_q06_6",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6",
            "content": "Bạn làm trưởng ban tổ chức buổi hội thảo sinh viên với 200 khách mời và 3 diễn giả doanh nghiệp. Bước chuẩn bị nào giúp giảm thiểu rủi ro sự cố lớn nhất vào ngày diễn ra?",
            "options": [
              {
                "id": "a",
                "text": "Lập kịch bản Run of Show chi tiết từng phút, tổng duyệt âm thanh – máy chiếu trước và chuẩn bị sẵn laptop dự phòng + file PDF sao lưu (Plan B)"
              },
              {
                "id": "b",
                "text": "Đợi sát giờ khai mạc 5 phút mới mở máy tính tải bài trình bày từ mạng"
              },
              {
                "id": "c",
                "text": "Không cần phân công ban đón tiếp vì diễn giả có thể tự tìm chỗ ngồi"
              },
              {
                "id": "d",
                "text": "Bỏ qua bước gửi thư cảm ơn sau sự kiện để tiết kiệm thời gian"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tổng duyệt, điều phối theo Run of Show và luôn có Plan B kỹ thuật là tiêu chuẩn bắt buộc của quản trị sự kiện chuyên nghiệp."
          }
        ]
      },
      "estimatedMinutes": 10,
      "sortOrder": 6
    },
    {
      "classId": "public_lms_prof_079766",
      "fileUrl": "",
      "fileName": "",
      "fileSize": 0,
      "fileMime": "",
      "externalUrl": "",
      "isPublished": true,
      "createdAt": "2026-01-01T00:00:00.000Z",
      "updatedAt": "2026-01-01T00:00:00.000Z",
      "id": "prf_i06_final_quiz",
      "moduleId": "prf_m06",
      "itemType": "PRACTICE_QUIZ",
      "title": "Đề Ôn tập Tổng hợp Cuối kỳ (15 câu bao phủ 6 Chương & 3 CLOs • 20 phút)",
      "summary": "Đề tổng hợp toàn khóa Xây dựng hình ảnh và tác phong chuyên nghiệp (079766) kiểm tra đủ 3 mức nhận thức và 3 CLOs.",
      "contentText": "",
      "config": {
        "passPercent": 60,
        "shuffleQuestions": true,
        "timeLimitMinutes": 20,
        "questions": [
          {
            "id": "prf_qf_01",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 1",
            "content": "Bốn bước của quy trình xử lý tình huống khó xử hoặc phản hồi tiêu cực từ khách hàng/đối tác (L–A–S–T) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Listen (Lắng nghe) – Apologize (Xin lỗi) – Solve (Giải pháp) – Thank (Cảm ơn)"
              },
              {
                "id": "b",
                "text": "Leave (Rời đi) – Argue (Tranh cãi) – Stop (Dừng lại) – Talk (Nói tiếp)"
              },
              {
                "id": "c",
                "text": "Look (Nhìn) – Ask (Hỏi) – Sit (Ngồi) – Type (Gõ phím)"
              },
              {
                "id": "d",
                "text": "Lead (Dẫn dắt) – Act (Hành động) – Spend (Chi tiêu) – Test (Kiểm tra)"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quy trình L-A-S-T giúp hạ nhiệt cảm xúc, thể hiện tinh thần cầu thị và giải quyết vấn đề một cách chuyên nghiệp."
          },
          {
            "id": "prf_qf_02",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 2",
            "content": "Theo quy tắc Netiquette, viết toàn bộ nội dung Email công việc bằng CHỮ IN HOA thường gây cảm nhận gì cho người đọc?",
            "options": [
              {
                "id": "a",
                "text": "Gây cảm giác đang quát mắng, gay gắt và thiếu lịch sự"
              },
              {
                "id": "b",
                "text": "Thể hiện sự tôn trọng trang trọng cao nhất"
              },
              {
                "id": "c",
                "text": "Giúp email tự động được ưu tiên hiển thị đầu hộp thư"
              },
              {
                "id": "d",
                "text": "Là quy chuẩn bắt buộc khi gửi CV xin việc"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Trong giao tiếp văn bản số, toàn chữ in hoa (ALL CAPS) tương đương với việc lớn tiếng la hét, cần tránh tuyệt đối."
          },
          {
            "id": "prf_qf_03",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 3",
            "content": "Quy tắc kiểm tra độ phù hợp của trang phục trước khi đi phỏng vấn hay thuyết trình bao gồm 3 động tác nào trước gương?",
            "options": [
              {
                "id": "a",
                "text": "Ngồi xuống ghế, đưa tay bắt tay/viết bảng và cúi nhẹ nhặt vật rơi"
              },
              {
                "id": "b",
                "text": "Chạy bộ 500 mét, nhảy cao và hít đất"
              },
              {
                "id": "c",
                "text": "Chỉ đứng yên một tư thế thẳng cứng không cử động"
              },
              {
                "id": "d",
                "text": "Tắt đèn phòng để kiểm tra độ phản quang của vải"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kiểm tra 3 động tác sinh hoạt công sở giúp đảm bảo trang phục luôn kín đáo, phẳng phiu và thoải mái khi vận động thực tế."
          },
          {
            "id": "prf_qf_04",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 4",
            "content": "Hiện tượng tâm lý học cho thấy trang phục chỉn chu tác động tích cực đến sự tự tin và năng lực tập trung của chính người mặc được gọi là gì?",
            "options": [
              {
                "id": "a",
                "text": "Nhận thức qua Trang phục (Enclothed Cognition)"
              },
              {
                "id": "b",
                "text": "Hội tụ truyền thông (Media Convergence)"
              },
              {
                "id": "c",
                "text": "Nén dữ liệu có mất mát (Lossy Compression)"
              },
              {
                "id": "d",
                "text": "Bất cân xứng thông tin"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Enclothed Cognition khẳng định diện mạo chuyên nghiệp không chỉ tạo ấn tượng bên ngoài mà còn củng cố tâm thế làm việc bên trong."
          },
          {
            "id": "prf_qf_05",
            "type": "SINGLE_CHOICE",
            "difficulty": "Nhận biết",
            "chapterCategory": "Chương 5",
            "content": "Trên bàn tiệc kiểu Âu, khi bạn muốn tạm dừng ăn để trò chuyện hoặc uống nước (chưa muốn nhân viên dọn đĩa), bạn đặt dao và nĩa ở tư thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Tạo hình chữ V ngược (vị trí 8 giờ 20 phút) trên đĩa, lưỡi dao hướng vào trong"
              },
              {
                "id": "b",
                "text": "Đặt song song khép sát nhau ở vị trí 4 giờ 20 phút"
              },
              {
                "id": "c",
                "text": "Đặt thẳng xuống mặt khăn trải bàn bên ngoài đĩa"
              },
              {
                "id": "d",
                "text": "Cắm cả dao và nĩa vào đĩa bánh mì"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Tư thế chữ V ngược (8g20) là tín hiệu quốc tế báo tạm nghỉ, giúp nhân viên không thu dọn nhầm đĩa ăn của bạn."
          },
          {
            "id": "prf_qf_06",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 1",
            "content": "Ý nghĩa cốt lõi của \"Bài kiểm tra lễ tân\" (The Receptionist Test) trong tuyển dụng hiện đại là gì?",
            "options": [
              {
                "id": "a",
                "text": "Đánh giá văn hóa ứng xử thực chất của ứng viên thông qua cách họ đối xử tôn trọng với mọi vị trí, không chỉ người có quyền quyết định"
              },
              {
                "id": "b",
                "text": "Kiểm tra khả năng ghi nhớ số điện thoại bàn của công ty"
              },
              {
                "id": "c",
                "text": "Yêu cầu mọi ứng viên đều phải làm thử công việc lễ tân 1 tuần"
              },
              {
                "id": "d",
                "text": "Đo tốc độ đi bộ từ cửa sảnh vào phòng phỏng vấn"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sự lịch sự nhất quán với mọi con người phản ánh nhân cách và tác phong chuyên nghiệp bền vững hơn mọi màn trình diễn trước hội đồng."
          },
          {
            "id": "prf_qf_07",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 2",
            "content": "Quy tắc Bạch kim (The Platinum Rule) khác với Quy tắc Vàng ở điểm nào khi giao tiếp với đối tác quốc tế?",
            "options": [
              {
                "id": "a",
                "text": "Chủ động ứng xử theo chuẩn mực mà nền văn hóa của đối phương coi là tôn trọng, thay vì áp đặt thói quen cá nhân của mình"
              },
              {
                "id": "b",
                "text": "Yêu cầu đối tác nước ngoài phải làm theo 100% thói quen cá nhân của bạn"
              },
              {
                "id": "c",
                "text": "Chỉ giao tiếp bằng văn bản và tránh hoàn toàn gặp mặt trực tiếp"
              },
              {
                "id": "d",
                "text": "Không cần tìm hiểu văn hóa đối tác trước khi đàm phán"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Quy tắc Bạch kim đặt sự thấu hiểu văn hóa người nhận làm trung tâm, giúp xây dựng thiện cảm nhanh chóng trong môi trường toàn cầu."
          },
          {
            "id": "prf_qf_08",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 3",
            "content": "Trong môi trường làm việc chuyên nghiệp, mối quan hệ giữa Dress Code và Executive Grooming (chải chuốt cá nhân) là gì?",
            "options": [
              {
                "id": "a",
                "text": "Hai yếu tố bổ trợ không thể tách rời: trang phục đẹp vẫn mất điểm hoàn toàn nếu tóc tai, móng tay, hơi thở hay giày dép thiếu chỉn chu"
              },
              {
                "id": "b",
                "text": "Chỉ cần mặc đồ đắt tiền thì không cần quan tâm đến Grooming"
              },
              {
                "id": "c",
                "text": "Grooming chỉ dành riêng cho nhân viên ngành thẩm mỹ và khách sạn"
              },
              {
                "id": "d",
                "text": "Dress Code chỉ áp dụng cho nam giới, còn Grooming chỉ áp dụng cho nữ giới"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Diện mạo chuyên nghiệp là tổng thể hài hòa từ bộ trang phục vừa vặn đến những chi tiết nhỏ nhất về vệ sinh và sự chăm chút bản thân."
          },
          {
            "id": "prf_qf_09",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 5",
            "content": "Nguyên tắc chung về vị trí ngồi danh dự (Seat of Honor) khi đón tiếp đối tác tại nhà hàng là gì?",
            "options": [
              {
                "id": "a",
                "text": "Chủ tiệc nhường vị trí đẹp nhất hướng ra cửa chính hoặc khung cảnh đẹp cho khách quý và tránh xếp khách ngồi sát lối đi phục vụ"
              },
              {
                "id": "b",
                "text": "Chủ tiệc chọn vị trí đẹp nhất trước rồi để khách quý tự tìm ghế còn trống"
              },
              {
                "id": "c",
                "text": "Xếp khách quý ngồi quay lưng sát ngay cửa nhà vệ sinh"
              },
              {
                "id": "d",
                "text": "Không cần sắp xếp chỗ ngồi khi mời đối tác cấp cao"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Sắp xếp vị trí ngồi chu đáo thể hiện sự hiếu khách, đẳng cấp nghi thức và giúp khách quý có trải nghiệm thoải mái nhất."
          },
          {
            "id": "prf_qf_10",
            "type": "SINGLE_CHOICE",
            "difficulty": "Thông hiểu",
            "chapterCategory": "Chương 6",
            "content": "Quy tắc 70/30 trong giao tiếp Networking chuyên nghiệp khuyên bạn nên phân bổ cuộc trò chuyện như thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Dành 70% thời gian đặt câu hỏi gợi mở và lắng nghe chân thành, 30% thời gian chia sẻ ngắn gọn về bản thân"
              },
              {
                "id": "b",
                "text": "Dành 70% thời gian nói liên tục về bản thân để gây ấn tượng mạnh"
              },
              {
                "id": "c",
                "text": "Dành 70% thời gian nhìn điện thoại và 30% thời gian nói chuyện"
              },
              {
                "id": "d",
                "text": "Chỉ nói chuyện với đúng 30% khách mời có chức vụ cao nhất"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Lắng nghe chủ động và đặt câu hỏi thông minh giúp người đối diện cảm thấy được trân trọng và nhớ đến bạn tích cực hơn."
          },
          {
            "id": "prf_qf_11",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 2",
            "content": "Bạn làm việc trong dự án quốc tế với kỹ sư Đức (văn hóa ngữ cảnh thấp). Khi họ nhận xét trực diện rằng bảng dữ liệu của bạn còn thiếu 2 chỉ số quan trọng, cách phản hồi chuyên nghiệp nhất là gì?",
            "options": [
              {
                "id": "a",
                "text": "Hiểu đó là góp ý khách quan cho công việc chứ không công kích cá nhân, cảm ơn sự chỉ ra chính xác và cam kết mốc giờ bổ sung 2 chỉ số đó"
              },
              {
                "id": "b",
                "text": "Tỏ thái độ giận dỗi, im lặng thoát khỏi cuộc họp trực tuyến"
              },
              {
                "id": "c",
                "text": "Phản bác gay gắt chê ngược lại cách làm việc của kỹ sư Đức"
              },
              {
                "id": "d",
                "text": "Xóa toàn bộ bảng dữ liệu mà không thông báo cho trưởng nhóm"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Hiểu đặc trưng giao tiếp thẳng thắn của văn hóa ngữ cảnh thấp giúp bạn giữ bình tĩnh, chuyên nghiệp và nâng cao chất lượng công việc."
          },
          {
            "id": "prf_qf_12",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 4",
            "content": "Trước khi nộp hồ sơ thực tập vào một ngân hàng số, bạn tra tên mình trên Google thấy còn nhiều bài đăng công khai cũ từ năm nhất mang ngôn từ nóng nảy. Hành động nào cần làm ngay?",
            "options": [
              {
                "id": "a",
                "text": "Rà soát cài đặt quyền riêng tư, gỡ bỏ/ẩn các bài đăng công khai thiếu chừng mực và cập nhật hoàn chỉnh hồ sơ LinkedIn cùng Portfolio dự án"
              },
              {
                "id": "b",
                "text": "Giữ nguyên toàn bộ bài đăng công khai vì cho rằng nhà tuyển dụng sẽ không xem"
              },
              {
                "id": "c",
                "text": "Dùng tên giả trên CV để nhà tuyển dụng không tìm thấy mạng xã hội"
              },
              {
                "id": "d",
                "text": "Đăng thêm một bài viết tranh cãi giải thích rằng mình đã thay đổi"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Chủ động làm sạch dấu chân số và xây dựng hiện diện chuyên môn tích cực trên LinkedIn giúp bảo vệ uy tín ứng viên."
          },
          {
            "id": "prf_qf_13",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 5",
            "content": "Bạn là người chủ động mời một đối tác đi ăn trưa để bàn kế hoạch hợp tác. Khi kết thúc bữa ăn, cách thanh toán hóa đơn nào thể hiện sự tinh tế cao nhất?",
            "options": [
              {
                "id": "a",
                "text": "Chủ động thanh toán toàn bộ hóa đơn một cách kín đáo với thu ngân hoặc trao thẻ gọn nhẹ vì bạn là chủ tiệc (Host)"
              },
              {
                "id": "b",
                "text": "Ngồi im chờ đối tác tự rút ví trả tiền rồi mới giả vờ giành lại thật ồn ào"
              },
              {
                "id": "c",
                "text": "Mở máy tính điện thoại chia lẻ từng món ăn yêu cầu đối tác chuyển khoản ngay tại bàn"
              },
              {
                "id": "d",
                "text": "Nhờ đối tác trả trước rồi hứa sẽ mời lại vào năm sau"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Nguyên tắc Host pays — người mời là người thanh toán — kết hợp thao tác kín đáo thể hiện phong thái chuyên nghiệp và hiếu khách."
          },
          {
            "id": "prf_qf_14",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6",
            "content": "Trong nhóm dự án 5 người, một thành viên hai lần liên tiếp nộp bài trễ 1 ngày khiến cả nhóm bị chậm tiến độ. Áp dụng mô hình SBI và quy tắc công sở, bạn nên góp ý thế nào?",
            "options": [
              {
                "id": "a",
                "text": "Trao đổi riêng 1-1: nêu rõ bối cảnh 2 lần nộp trễ (S), hành vi chưa báo trước (B), tác động làm chậm tiến độ chung (I) và cùng thống nhất lịch nhắc sớm"
              },
              {
                "id": "b",
                "text": "Nhắn tin chỉ trích đích danh gay gắt trong nhóm chat chung có cả giảng viên"
              },
              {
                "id": "c",
                "text": "Im lặng làm thay toàn bộ phần việc của bạn đó nhưng đi nói xấu với các nhóm khác"
              },
              {
                "id": "d",
                "text": "Gạch thẳng tên bạn đó khỏi danh sách nhóm mà không hề trao đổi trước"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Kết hợp góp ý riêng tư và khung SBI giúp giải quyết tận gốc vấn đề tiến độ mà vẫn giữ tinh thần tôn trọng, hợp tác trong nhóm."
          },
          {
            "id": "prf_qf_15",
            "type": "SINGLE_CHOICE",
            "difficulty": "Vận dụng",
            "chapterCategory": "Chương 6",
            "content": "Bạn vừa kết thúc buổi phỏng vấn trực tiếp rất suôn sẻ tại một công ty thương mại điện tử. Bước hành động nào trong 24 giờ tới giúp bạn nổi bật hơn phần lớn ứng viên khác?",
            "options": [
              {
                "id": "a",
                "text": "Gửi một Email cảm ơn ngắn gọn, lịch sự đến hội đồng phỏng vấn, nhắc lại 1 điểm chuyên môn ấn tượng và khẳng định thiện chí đóng góp"
              },
              {
                "id": "b",
                "text": "Gọi điện thoại liên tục mỗi 2 tiếng để hỏi đã có kết quả trúng tuyển chưa"
              },
              {
                "id": "c",
                "text": "Đăng công khai toàn bộ câu hỏi phỏng vấn nội bộ của công ty lên mạng xã hội"
              },
              {
                "id": "d",
                "text": "Không cần bất kỳ phản hồi nào vì buổi phỏng vấn đã kết thúc"
              }
            ],
            "correctOptionIds": [
              "a"
            ],
            "explanation": "Email cảm ơn trong 24 giờ sau phỏng vấn là dấu ấn tinh tế thể hiện tác phong chu đáo, lịch thiệp và sự nghiêm túc với vị trí ứng tuyển."
          }
        ]
      },
      "estimatedMinutes": 20,
      "sortOrder": 7
    }
  ],
  "announcements": [
    {
      "id": "prf_ann_01",
      "classId": "public_lms_prof_079766",
      "authorName": "Ban biên tập VNEconomics",
      "title": "Chào mừng đến với Khóa học Mở Miễn phí: Xây dựng hình ảnh và tác phong chuyên nghiệp (079766)",
      "content": "Khóa học được biên soạn theo chuẩn VNEconomics LMS v2.2 (2 Tín chỉ • 100 giờ • 6 Chương chuẩn hóa). Bạn sẽ được tiếp cận 12 bài giảng thực chiến, 12 video học thuật YouTube, 6 cổng học liệu mở OER, 36 Flashcards, 57 câu Quiz tính giờ và 2 đề án thực hành theo Rubric RUB018b (20%) & RUB019b (50%). Hoàn thành từ 80% tiến độ và đạt điểm trung bình >= 4,0/10 để nhận chứng nhận hoàn thành khóa học!",
      "isPinned": true,
      "createdAt": "2026-01-01T00:00:00.000Z"
    }
  ]
}
PROF_SEED_JSON;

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
